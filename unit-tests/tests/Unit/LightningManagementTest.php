<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** Lightning arithmetic: playing a round, the boards, history, resets and trophies (LightningManagement). */
final class LightningManagementTest extends TestCase
{
    private UserContext $admin;
    private UserContext $eve;
    private UserContext $dean;
    private UserContext $nia;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = [];
        $this->admin = test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        $this->nia = test_seed_user('nia@example.com', 'Nia');
    }

    /** Every problem of the round under way answered correctly, as finishRound() is sent them. */
    private function rightAnswers(array $store, string $token): array
    {
        $attempts = [];
        foreach ($store['lightning_rounds'][$token]['problems'] as $i => $problem) {
            $attempts[] = ['i' => $i, 'a' => $problem['answer']];
        }
        return $attempts;
    }

    /** Play a whole round that took $seconds, with $wrong wrong answers on the way. Returns finishRound()'s result. */
    private function play(UserContext $who, array $skills, float $seconds, int $wrong = 0): array
    {
        $store = [];
        $round = LightningManagement::startRound($who, $skills, $store, 1000.0);
        $attempts = array_merge(array_fill(0, $wrong, ['i' => 0, 'a' => '999999999']), $this->rightAnswers($store, $round['token']));
        return LightningManagement::finishRound($who, $round['token'], $attempts, $store, 1000.0 + $seconds);
    }

    /** A finished round put straight into the table, for when it must have happened at a certain moment. */
    private function recorded(UserContext $who, string $setKey, int $timeMs, string $when): void
    {
        $st = pdo()->prepare('INSERT INTO lightning_rounds (user_id, skills, skill_count, is_all, time_ms, wrong_count, created_at) VALUES (?, ?, ?, ?, ?, 0, ?)');
        $st->execute([$who->id, $setKey, count(explode(',', $setKey)), $setKey === LightningSkills::allKey() ? 1 : 0, $timeMs, $when]);
    }

    public function testStartingARoundHandsOutProblemsButNoAnswers(): void
    {
        $store = [];
        $round = LightningManagement::startRound($this->eve, ['times_11', 'divisible_3', 'bogus'], $store);
        $this->assertSame('divisible_3,times_11', $round['skills']);
        $this->assertCount(LightningSkills::ROUND_LENGTH, $round['problems']);
        $kept = $store['lightning_rounds'][$round['token']];
        foreach ($round['problems'] as $i => $shown) {
            $this->assertArrayNotHasKey('answer', $shown);
            $this->assertArrayNotHasKey('numbers', $shown);
            $this->assertSame(LightningManagement::answerHash($round['salt'], $i, $kept['problems'][$i]['answer']), $shown['hash']);
            $this->assertSame($shown['type'] === 'pick', isset($shown['choices']));
        }
        $this->assertStringNotContainsString('"answer"', (string)json_encode($round));

        // Only a few rounds are kept under way; the oldest goes.
        for ($i = 0; $i < 5; $i++) {
            LightningManagement::startRound($this->eve, ['times_11'], $store);
        }
        $this->assertCount(3, $store['lightning_rounds']);
        $this->assertArrayNotHasKey($round['token'], $store['lightning_rounds']);

        $this->expectException(InvalidArgumentException::class);
        LightningManagement::startRound($this->eve, ['bogus'], $store);
    }

    public function testTheTimeIsTheServersClockPlusFiveSecondsForEachWrongAnswer(): void
    {
        $result = $this->play($this->eve, ['times_11', 'divisible_9'], 30.0, 2);
        $this->assertSame(30000, $result['elapsed_ms']);
        $this->assertSame(2, $result['wrong']);
        $this->assertSame(40000, $result['time_ms']);
        $this->assertTrue($result['saved']);
        $this->assertTrue($result['is_best']);
        $this->assertNull($result['previous_best_ms']);
        $this->assertSame(1, $result['place']);
        $this->assertSame(['lightning_1', 'lightning_quick'], array_column($result['trophies'], 'key'));

        $row = LightningManagement::findRound($result['round_id']);
        $this->assertSame('divisible_9,times_11', $row['skills']);
        $this->assertSame(2, (int)$row['skill_count']);
        $this->assertSame(0, (int)$row['is_all']);
        $this->assertSame(40000, (int)$row['time_ms']);
        $this->assertSame(1, ActivityLog::count(['action_type' => 'lightning.round']));

        $slower = $this->play($this->eve, ['divisible_9', 'times_11'], 50.0);
        $this->assertFalse($slower['is_best']);
        $this->assertSame(40000, $slower['previous_best_ms']);
        $this->assertSame(['lightning_clean'], array_column($slower['trophies'], 'key'));
        $faster = $this->play($this->eve, ['times_11', 'divisible_9'], 20.0);
        $this->assertTrue($faster['is_best']);
        $this->assertSame(['lightning_very_quick'], array_column($faster['trophies'], 'key'));
        $this->assertSame(20000, LightningManagement::bestOf($this->eve->id, 'divisible_9,times_11'));
    }

    public function testARoundThatCannotBeTrustedIsRefused(): void
    {
        $refused = function (callable $finish, string $why): void {
            try {
                $finish();
                $this->fail($why);
            } catch (InvalidArgumentException $e) {
                $this->assertNotSame('', $e->getMessage());
            }
        };
        $store = [];
        $round = LightningManagement::startRound($this->eve, ['times_11'], $store, 1000.0);
        $right = $this->rightAnswers($store, $round['token']);

        $refused(fn() => LightningManagement::finishRound($this->eve, 'no-such-token', $right, $store, 1030.0), 'an unknown token');
        $refused(fn() => LightningManagement::finishRound($this->dean, $round['token'], $right, $store, 1030.0), 'somebody else\'s round');
        $refused(fn() => LightningManagement::finishRound($this->eve, $round['token'], array_slice($right, 0, 9), $store, 1030.0), 'one problem not answered');
        $wrongLast = $right;
        $wrongLast[9]['a'] = '1';
        $refused(fn() => LightningManagement::finishRound($this->eve, $round['token'], $wrongLast, $store, 1030.0), 'a wrong answer never put right');
        $refused(fn() => LightningManagement::finishRound($this->eve, $round['token'], $right, $store, 1001.0), 'ten answers in a second');
        $refused(fn() => LightningManagement::finishRound($this->eve, $round['token'], array_fill(0, 500, ['i' => 0, 'a' => '1']), $store, 1030.0), 'hundreds of guesses');
        $refused(fn() => LightningManagement::finishRound($this->eve, $round['token'], ['junk', ['i' => 'x'], 7], $store, 1030.0), 'nonsense for answers');

        // None of that used the round up: it can still be finished honestly, once.
        $ok = LightningManagement::finishRound($this->eve, $round['token'], $right, $store, 1030.0);
        $this->assertSame(30000, $ok['time_ms']);
        $refused(fn() => LightningManagement::finishRound($this->eve, $round['token'], $right, $store, 1031.0), 'the same round twice');

        $late = LightningManagement::startRound($this->eve, ['times_11'], $store, 1000.0);
        $refused(fn() => LightningManagement::finishRound($this->eve, $late['token'], $this->rightAnswers($store, $late['token']), $store,
            1000.0 + LightningManagement::ROUND_EXPIRES_SECONDS + 1), 'a round left open for ages');
        $this->assertSame(1, (int)pdo()->query('SELECT COUNT(*) FROM lightning_rounds')->fetchColumn());
    }

    public function testAnswersOnceRightAreNotCountedAgainAndTypedFormsAreForgiven(): void
    {
        $store = [];
        $round = LightningManagement::startRound($this->eve, ['times_10s', 'divisible_4'], $store, 1000.0);
        $attempts = [];
        foreach ($store['lightning_rounds'][$round['token']]['problems'] as $i => $problem) {
            $attempts[] = ['i' => $i, 'a' => $problem['type'] === 'pick'
                ? implode(' , ', array_reverse(explode(',', $problem['answer'])))      // ticked in another order
                : ' ' . LightningSkills::formatNumber($problem['answer']) . '.0'];      // with commas and a .0
            $attempts[] = ['i' => $i, 'a' => 'wrong after it was right: ignored'];
        }
        $result = LightningManagement::finishRound($this->eve, $round['token'], $attempts, $store, 1020.0);
        $this->assertSame(0, $result['wrong']);
        $this->assertSame(20000, $result['time_ms']);
    }

    public function testABoardIsEachPersonsBestTimeFastestFirst(): void
    {
        $key = 'times_11';
        $this->recorded($this->eve, $key, 30000, '2026-01-01 10:00:00');
        $this->recorded($this->eve, $key, 25000, '2026-01-02 10:00:00');
        $this->recorded($this->eve, $key, 25000, '2026-01-03 10:00:00');     // her best again: still one row
        $this->recorded($this->dean, $key, 25000, '2026-01-01 09:00:00');    // the same time, set earlier: ahead of her
        $this->recorded($this->nia, $key, 41000, '2026-01-01 10:00:00');
        $this->recorded($this->nia, 'square_5', 9000, '2026-01-01 10:00:00');
        $this->recorded($this->nia, 'square_5,times_11', 8000, '2026-01-01 10:00:00');   // a mix is its own board

        $board = LightningManagement::board($key);
        $this->assertSame(['Dean', 'Eve', 'Nia'], array_column($board, 'first_name'));
        $this->assertSame([25000, 25000, 41000], array_column($board, 'time_ms'));
        $this->assertSame([1, 2, 3], array_column($board, 'place'));
        $this->assertSame('2026-01-02 10:00:00', $board[1]['created_at'], 'the first time she set her best');

        $this->assertSame(['Dean', 'Eve'], array_column(LightningManagement::board($key, 2), 'first_name'));
        $boards = LightningManagement::boards([$key, 'square_5', LightningSkills::allKey()], 10);
        $this->assertSame(['Nia'], array_column($boards['square_5'], 'first_name'));
        $this->assertSame([], $boards[LightningSkills::allKey()]);

        $this->assertSame(['best_ms' => 41000, 'place' => 3, 'of' => 3], LightningManagement::standingOf($this->nia->id, $key));
        $this->assertSame(['best_ms' => null, 'place' => null, 'of' => 1], LightningManagement::standingOf($this->eve->id, 'square_5'));
        $this->assertSame(['square_5' => 9000, 'square_5,times_11' => 8000, 'times_11' => 41000], LightningManagement::personalBests($this->nia->id));
    }

    public function testTheAllSkillsBoardIsTheBoardOfEverySkillThereIsToday(): void
    {
        $result = $this->play($this->eve, array_reverse(array_keys(LightningSkills::SKILLS)), 100.0);
        $this->assertSame(LightningSkills::allKey(), $result['skills']);
        $this->assertSame(1, (int)LightningManagement::findRound($result['round_id'])['is_all']);
        $this->assertSame(['Eve'], array_column(LightningManagement::board(LightningSkills::allKey()), 'first_name'));
        $this->assertContains('lightning_all_quick', array_column($result['trophies'], 'key'));
    }

    public function testAHistoryKeepsEveryRoundAndSumsThemUp(): void
    {
        $this->recorded($this->eve, 'times_11', 30000, '2026-01-01 10:00:00');
        $this->recorded($this->eve, 'times_11', 25000, '2026-01-02 10:00:00');
        $this->recorded($this->eve, 'times_11', 28000, '2026-01-03 10:00:00');
        $this->recorded($this->eve, 'square_5', 12000, '2026-01-02 12:00:00');
        pdo()->exec('UPDATE lightning_rounds SET wrong_count = 2 WHERE time_ms = 30000');

        $history = LightningManagement::history($this->eve->id);
        $this->assertSame([28000, 12000, 25000, 30000], array_column($history, 'time_ms'), 'newest first');
        $this->assertCount(2, LightningManagement::history($this->eve->id, 2));

        $summary = LightningManagement::summaryOf($this->eve->id);
        $this->assertSame(4, $summary['rounds']);
        $this->assertSame(3, $summary['clean']);
        $this->assertSame(['skills' => 'times_11', 'rounds' => 3, 'best_ms' => 25000, 'latest_ms' => 28000], $summary['sets'][0]);
        $this->assertSame(['rounds' => 0, 'clean' => 0, 'sets' => []], LightningManagement::summaryOf($this->dean->id));
    }

    public function testAnAdminCanEmptyTheBoardsWithoutLosingHistoryOrTrophies(): void
    {
        $this->recorded($this->eve, 'times_11', 25000, '2020-01-01 10:00:00');
        $this->recorded($this->dean, 'times_11', 26000, '2020-01-01 10:00:00');
        TrophyManagement::award($this->eve, $this->eve->id);
        $this->assertSame('', LightningManagement::timesResetAt());

        try {
            LightningManagement::resetTimes($this->eve);
            $this->fail('only an admin empties the boards');
        } catch (RuntimeException $e) {
            $this->assertCount(2, LightningManagement::board('times_11'));
        }
        LightningManagement::resetTimes($this->admin);
        $this->assertNotSame('', LightningManagement::timesResetAt());
        $this->assertSame(1, ActivityLog::count(['action_type' => 'lightning.reset_times']));

        $this->assertSame([], LightningManagement::board('times_11'));
        $this->assertNull(LightningManagement::bestOf($this->eve->id, 'times_11'));
        $this->assertSame([], LightningManagement::personalBests($this->eve->id));
        $this->assertCount(1, LightningManagement::history($this->eve->id), 'her history is still there');
        $this->assertArrayHasKey('lightning_very_quick', TrophyManagement::wonBy($this->eve->id), 'and so are her trophies');
        $this->assertSame(1, LightningManagement::trophyCounts($this->eve->id)['lightning_rounds']);

        // A slower round after the reset is a new best, and tops the empty board.
        $after = $this->play($this->eve, ['times_11'], 40.0);
        $this->assertTrue($after['is_best']);
        $this->assertNull($after['previous_best_ms']);
        $this->assertSame(1, $after['place']);
        $this->assertSame(['Eve'], array_column(LightningManagement::board('times_11'), 'first_name'));
    }

    public function testAnAdminCanTakeOneTimeAway(): void
    {
        $result = $this->play($this->eve, ['times_11'], 6.0);
        try {
            LightningManagement::deleteRound($this->eve, $result['round_id']);
            $this->fail('only an admin takes a time away');
        } catch (RuntimeException $e) {
            $this->assertNotNull(LightningManagement::findRound($result['round_id']));
        }
        LightningManagement::deleteRound($this->admin, $result['round_id']);
        $this->assertNull(LightningManagement::findRound($result['round_id']));
        $this->assertSame([], LightningManagement::board('times_11'));
        $this->assertSame(1, ActivityLog::count(['action_type' => 'lightning.delete_round']));

        $this->expectException(InvalidArgumentException::class);
        LightningManagement::deleteRound($this->admin, $result['round_id']);
    }

    public function testLightningTrophiesAreOnTheShelfAndWonByCounts(): void
    {
        $this->assertSame(
            ['lightning_rounds' => 0, 'lightning_clean' => 0, 'lightning_quick' => 0, 'lightning_very_quick' => 0, 'lightning_all_quick' => 0],
            LightningManagement::trophyCounts($this->eve->id)
        );
        for ($i = 0; $i < 10; $i++) {
            $this->recorded($this->eve, 'times_11', 70000, '2026-01-01 10:00:00');
        }
        $this->recorded($this->eve, LightningSkills::allKey(), 119000, '2026-01-01 10:00:00');
        $this->assertSame(
            ['lightning_rounds' => 11, 'lightning_clean' => 11, 'lightning_quick' => 0, 'lightning_very_quick' => 0, 'lightning_all_quick' => 1],
            LightningManagement::trophyCounts($this->eve->id)
        );
        $won = array_column(TrophyManagement::award($this->eve, $this->eve->id), 'key');
        $this->assertSame(['lightning_1', 'lightning_10', 'lightning_clean', 'lightning_all_quick', 'game_first', 'game_podium', 'game_record', 'lightning_kid'], $won);

        $shelf = array_column(TrophyManagement::shelfFor($this->eve->id), null, 'key');
        $this->assertTrue($shelf['lightning_10']['won']);
        $this->assertFalse($shelf['lightning_50']['won']);
        $this->assertSame(11, $shelf['lightning_50']['progress']);
        $this->assertSame(0, TrophyManagement::recalculateAll($this->admin), 'nothing won is taken back');
    }

    public function testLightningKidIsWonAgainEveryFiveRoundsWithItsNumber(): void
    {
        $kid = fn(): array => array_column(TrophyManagement::shelfFor($this->eve->id), null, 'key')['lightning_kid'];
        $newKid = fn(): array => array_values(array_filter(TrophyManagement::award($this->eve, $this->eve->id), static fn(array $t): bool => $t['key'] === 'lightning_kid'));
        $rounds = function (int $n): void {
            for ($i = 0; $i < $n; $i++) {
                $this->recorded($this->eve, 'times_11', 70000, '2026-01-01 10:00:00');
            }
        };

        $rounds(4);
        $this->assertSame([], $newKid());
        $this->assertSame([false, 0, 4, 5], [$kid()['won'], $kid()['number'], $kid()['progress'], $kid()['needs']]);

        $rounds(1);                                         // the 5th
        $new = $newKid();
        $this->assertCount(1, $new);
        $this->assertSame(['Lightning Kid', 5, '5 lightning rounds!', 'bolt'], [$new[0]['title'], $new[0]['number'], $new[0]['how'], $new[0]['icon']]);
        $this->assertSame([], $newKid(), 'only once');
        $this->assertArrayHasKey('lightning_kid_5', TrophyManagement::wonBy($this->eve->id));

        $rounds(4);                                         // 9: still the 5
        $this->assertSame([], $newKid());
        $this->assertSame([5, 4, '9 lightning rounds so far'], [$kid()['number'], $kid()['progress'], $kid()['how']]);
        $before = TrophyManagement::countsWonByUsers([$this->eve->id])[$this->eve->id];

        $rounds(1);                                         // 10: the 10 takes the 5's place
        $this->assertSame(10, $newKid()[0]['number']);
        $won = TrophyManagement::wonBy($this->eve->id);
        $this->assertArrayHasKey('lightning_kid_10', $won);
        $this->assertArrayNotHasKey('lightning_kid_5', $won);
        $this->assertSame($before + 1, TrophyManagement::countsWonByUsers([$this->eve->id])[$this->eve->id], 'it is still one trophy (the other new one is Warmed Up)');

        $rounds(13);                                        // 23, all at once: only the top number
        $new = $newKid();
        $this->assertSame([20], array_column($new, 'number'));
        $this->assertSame(['lightning_kid_20'], array_values(array_filter(array_keys(TrophyManagement::wonBy($this->eve->id)), static fn(string $k): bool => str_starts_with($k, 'lightning_kid'))));
        $this->assertSame(0, TrophyManagement::recalculateAll($this->admin), 'still earned');

        $svg = SiteUI::trophyIconSvg('bolt', 20);
        $this->assertStringContainsString('>20</text>', $svg);
        $this->assertStringNotContainsString('<text', SiteUI::trophyIconSvg('bolt'));
        $this->assertStringContainsString('>20</text>', SiteUI::trophyShelfHtml(TrophyManagement::shelfFor($this->eve->id), 'Trophies'));

        // Rounds taken away: the number no longer reached is taken back by a recalculation.
        pdo()->exec('DELETE FROM lightning_rounds ORDER BY id DESC LIMIT 10');      // 13 left
        $this->assertGreaterThanOrEqual(1, TrophyManagement::recalculateAll($this->admin));
        $this->assertSame(10, $newKid()[0]['number']);
    }

    public function testTheGameIsALevelPerSkillOpenedInOrder(): void
    {
        $_SESSION['csrf_token'] = 'token';
        $levels = LightningSkills::gameLevels();
        $total = count($levels);
        $progress = LightningManagement::gameProgress($this->eve->id);
        $this->assertSame([1, 0, $total], [$progress['current'], $progress['done'], count($progress['levels'])]);

        $map = LightningUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('Level 1 of ' . $total, $map);
        $this->assertStringContainsString('/eve/lightning/game/?level=1', $map);
        $this->assertStringContainsString('No levels finished yet', $map);
        $this->assertStringContainsString('Still to come', $map);

        // Level 1 can be played; level 2 not yet.
        $one = LightningUI::gameHtml('/eve', $this->eve->id, 1);
        $this->assertStringContainsString('<h1>Level 1: Addition facts to 12</h1>', $one);
        $this->assertStringContainsString('data-mode="game"', $one);
        $this->assertStringContainsString('name="skills[]" value="add_facts" checked', $one);
        $this->assertSame(1, substr_count($one, 'name="skills[]"'));
        $this->assertStringNotContainsString('lightning/learn/', $one, 'plain facts have no lesson to link to');
        $this->assertStringNotContainsString('>Practice</a>', $one, 'no Practice tab on a level');
        $this->assertStringNotContainsString('Learn this skill', $one);
        $locked = LightningUI::gameHtml('/eve', $this->eve->id, 2);
        $this->assertStringContainsString('Level 2 opens when you have finished level 1', $locked);
        $this->assertStringNotContainsString('data-lightning', $locked);
        $this->assertStringContainsString('There is no level ' . ($total + 5), LightningUI::gameHtml('/eve', $this->eve->id, $total + 5));

        // Finishing level 1 opens level 2, and the result offers both ways on.
        $result = $this->play($this->eve, [$levels[0]], 40.0, 1);
        $html = LightningUI::gameResultHtml('/eve', $result, $this->eve->id);
        $this->assertStringContainsString('Level 1 complete!', $html);
        $this->assertStringContainsString('Repeat level', $html);
        $this->assertStringContainsString('href="/eve/lightning/game/?level=2">Next level: ' . LightningSkills::SKILLS[$levels[1]]['title'], $html);
        $this->assertSame(2, LightningManagement::gameProgress($this->eve->id)['current']);
        $this->assertStringContainsString('data-lightning', LightningUI::gameHtml('/eve', $this->eve->id, 2));

        // A later level done early (in practice, or before a new level was put in ahead of it) does not open
        // the ones before it, and offers no way past them; but it stays open itself, and is among "my times".
        $ahead = $this->play($this->eve, [$levels[4]], 30.0);
        $progress = LightningManagement::gameProgress($this->eve->id);
        $this->assertSame(2, $progress['current']);
        $this->assertSame([true, true, false, false, true], array_column(array_slice($progress['levels'], 0, 5), 'open'));
        $this->assertStringNotContainsString('Next level', LightningUI::gameResultHtml('/eve', $ahead, $this->eve->id));
        $this->assertStringContainsString('data-lightning', LightningUI::gameHtml('/eve', $this->eve->id, 5));
        $this->assertStringContainsString('Level 4 opens when you have finished level 2', LightningUI::gameHtml('/eve', $this->eve->id, 4));
        $map = LightningUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('New levels have been added. Level 2 is the first one you have not done', $map);
        $this->assertStringContainsString('href="/eve/lightning/game/?level=5">Play again', $map);
        $this->assertStringNotContainsString('<li value="5">', $map);
        $this->assertStringContainsString('<li value="4">', $map);

        // Going back: an old level can be repeated, and its best time improves.
        $again = LightningUI::gameResultHtml('/eve', $this->play($this->eve, [$levels[0]], 30.0), $this->eve->id);
        $this->assertStringContainsString('A new best! Your old best was 45.0 s', $again);
        $this->assertStringContainsString('Next level', $again);
        $map = LightningUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('My lightning times', $map);
        $this->assertStringContainsString('<td>1</td><td>Addition facts to 12</td><td><b>30.0 s</b> <span class="lt-place lt-place-1">🥇 1st place</span></td><td>2</td>', $map);
        $this->assertStringContainsString('href="/eve/lightning/game/?level=1">Play again', $map);
        $this->assertStringContainsString('Play level 2', $map);

        // "Lightning Levels": each level's fastest times, and one level's whole board.
        $this->recorded($this->dean, $levels[0], 21000, '2026-01-01 10:00:00');
        $board = LightningUI::levelsBoardHtml('/eve', $this->eve->id);
        $this->assertSame($total, substr_count($board, '<small>Level '));
        foreach (['<h2>Beginning</h2>', '<h2>Medium</h2>', '<h2>Hard</h2>', 'Dean', '21.0 s', '30.0 s', '/eve/lightning/levels/?level=1'] as $shown) {
            $this->assertStringContainsString($shown, $board);
        }
        $this->assertLessThan(strpos($board, '30.0 s'), strpos($board, '21.0 s'), 'fastest first');
        $one = LightningUI::levelsBoardHtml('/eve', $this->eve->id, '', 1);
        $this->assertStringContainsString('<h2>Level 1: Addition facts to 12</h2>', $one);
        $this->assertStringContainsString('Play this level', $one);
        $this->assertStringNotContainsString('Play this level', LightningUI::levelsBoardHtml('/eve', $this->eve->id, '', 9), 'not a level she has reached');
        $this->assertStringContainsString('Lightning Levels', SiteUI::leaderboardTabsHtml('/eve', 'levels'));

        // Emptying the boards does not send anyone back a level.
        pdo()->exec("UPDATE lightning_rounds SET created_at = '2020-01-01 10:00:00'");      // played before the reset
        LightningManagement::resetTimes($this->admin);
        $after = LightningManagement::gameProgress($this->eve->id);
        $this->assertSame(2, $after['current']);
        $this->assertNull($after['levels'][0]['best_ms']);
        $this->assertTrue($after['levels'][0]['done']);

        // The last level: nothing comes after it. With every level done, the game says so.
        foreach ($levels as $skill) {
            $this->recorded($this->dean, $skill, 50000, '2026-01-01 10:00:00');
        }
        $this->assertSame($total + 1, LightningManagement::gameProgress($this->dean->id)['current']);
        $this->assertStringContainsString('You finished the game', LightningUI::gameHtml('', $this->dean->id));
        $last = LightningUI::gameResultHtml('', $this->play($this->dean, [$levels[$total - 1]], 20.0), $this->dean->id);
        $this->assertStringNotContainsString('Next level', $last);

        // A round that is not one skill is shown the ordinary way.
        $mix = $this->play($this->eve, [$levels[0], $levels[1]], 30.0);
        $this->assertStringContainsString('Go again', LightningUI::gameResultHtml('/eve', $mix, $this->eve->id));
    }

    public function testSigningInLandsOnThePageThatWasAskedFor(): void
    {
        $eve = UserManagement::findById($this->eve->id);
        $eve['avatar'] = 'fox';     // has chosen a picture
        $home = after_sign_in_url($eve);
        $this->assertNotSame('/lightning/', $home);
        $this->assertSame('/lightning/', after_sign_in_url($eve, '/lightning/'));
        $this->assertSame('/lightning/?skills=level_1', after_sign_in_url($eve, '/lightning/?skills=level_1'));
        $this->assertSame('/dean/puzzles/a-puzzle/', after_sign_in_url($eve, '/dean/puzzles/a-puzzle/'));
        foreach (['', '/', 'lightning/', '//evil.example/', '/\\evil.example/', 'https://evil.example/', '/login.php?next=/x', "/a\nb"] as $no) {
            $this->assertSame($home, after_sign_in_url($eve, $no), "'$no' is not somewhere to go");
        }
        $eve['avatar'] = '';
        $this->assertSame('/profile/look.php?welcome=1', after_sign_in_url($eve, '/lightning/'), 'choosing a picture comes first');
    }

    public function testThePagesShowTimesAndNeverAnAnswer(): void
    {
        $this->assertSame('23.4 s', LightningUI::timeLabel(23449));
        $this->assertSame('1:05.2', LightningUI::timeLabel(65234));

        $result = $this->play($this->eve, ['times_11'], 23.4, 1);
        $html = LightningUI::resultHtml('/eve', $result, $this->eve->id);
        $this->assertStringContainsString('28.4 s', $html);
        $this->assertStringContainsString('1 wrong answer', $html);
        $this->assertStringContainsString('/eve/lightning/learn/?skill=times_11', $html);

        $this->assertStringNotContainsString('leaderboard.</p>', $html, 'one skill is practice: it has no board');
        $this->assertStringContainsString('This one is practice', $html);

        $_SESSION['csrf_token'] = 'token';
        $play = LightningUI::playHtml('/eve', ['times_11'], $this->eve->id);
        $this->assertSame(1, substr_count($play, ' checked'));
        $this->assertStringContainsString('Best 28.4 s', $play);
        $this->assertSame(count(LightningSkills::SKILLS), substr_count($play, 'name="skills[]"'));
        $this->assertSame(count(LightningSkills::groups()) - 1, substr_count($play, 'data-lt-group='), 'a button for everything, each level and each category (but one, not two, for Level 0 = the basic facts)');
        $this->assertSame(4, substr_count($play, 'data-board='));
        $this->assertSame(0, substr_count(LightningUI::playHtml('/eve', [], $this->eve->id), ' checked'), 'nothing is chosen to begin with');

        // Only all skills, Level 1 and Level 2 have a board.
        $levelOne = LightningSkills::groups()['level_1'];
        $onTheBoard = $this->play($this->eve, $levelOne['skills'], 61.0);
        $this->assertSame($levelOne['key'], $onTheBoard['skills']);
        $levelHtml = LightningUI::resultHtml('/eve', $onTheBoard, $this->eve->id);
        $this->assertStringContainsString('<b>1st</b> on the Medium leaderboard', $levelHtml);
        $this->assertStringContainsString('/eve/lightning/?skills=level_1', $levelHtml);
        $this->recorded($this->dean, 'times_11', 9000, '2026-01-01 10:00:00');

        $board = LightningUI::leaderboardHtml('/eve', $this->dean->id);
        foreach (['<h2>Overall</h2>', '<h2>Beginning</h2>', '<h2>Medium</h2>', '<h2>Hard</h2>', 'Eve', '1:01.0'] as $shown) {
            $this->assertStringContainsString($shown, $board);
        }
        $this->assertStringNotContainsString('9.0 s', $board, 'a time for one skill is on no board');
        $this->assertSame(3, substr_count($board, 'Nobody has a time here yet'));
        $this->assertStringContainsString('All Squaring Tricks', LightningUI::historyHtml('', UserManagement::findById($this->eve->id), $this->eve->id)
            . LightningSkills::label(LightningSkills::groups()['squaring']['key']));
        $this->assertStringContainsString('Lightning history', LightningUI::historyHtml('', UserManagement::findById($this->eve->id), $this->dean->id) . 'Lightning history');
        foreach (array_keys(LightningSkills::SKILLS) as $key) {
            if (LightningLessons::hasLesson($key)) {
                $this->assertStringContainsString('Why does it work?', LightningUI::learnHtml('', $key));
                $this->assertStringContainsString('/lightning/learn/?skill=' . $key . '"', $play);
            } else {
                $this->assertStringNotContainsString('/lightning/learn/?skill=' . $key . '"', $play, 'plain facts have no page that teaches them');
                $this->assertStringNotContainsString('Learn the trick', LightningUI::worksheetFormHtml('', $key));
            }
            $this->assertStringContainsString('lightning_worksheet_pdf.php', LightningUI::worksheetFormHtml('', $key));
        }
        $this->assertStringContainsString('no skill by that name', LightningUI::learnHtml('', 'bogus'));
    }

    public function testAGuestPlaysAnyLevelOfTheGameAndNothingIsSaved(): void
    {
        $_SESSION['csrf_token'] = 'token';
        $levels = LightningSkills::gameLevels();
        $total = count($levels);

        // Only one level of the game: one skill.
        $this->assertTrue(LightningManagement::guestMayPlay([$levels[10]]));
        $this->assertFalse(LightningManagement::guestMayPlay([$levels[0], $levels[1]]));
        $this->assertFalse(LightningManagement::guestMayPlay([]));
        $this->assertFalse(LightningManagement::guestMayPlay(['bogus']));

        // Every level is open, and nothing points at a page that needs an account.
        $map = LightningUI::gameHtml('', 0);
        $this->assertStringContainsString('without signing in', $map);
        $this->assertStringContainsString('href="/login.php?next=%2Flightning%2Fgame%2F"', $map);
        $this->assertSame($total, substr_count($map, '>Play</a>'));
        $this->assertStringNotContainsString('lightning/history', $map);
        $last = LightningUI::gameHtml('', 0, $total);
        $this->assertStringContainsString('<h1>Level ' . $total . ': ', $last);
        $this->assertStringContainsString('data-lightning', $last);
        $this->assertStringContainsString('name="skills[]" value="' . $levels[$total - 1] . '" checked', $last);
        $this->assertStringNotContainsString('lightning/learn/', $last);
        $this->assertStringNotContainsString('lightning/leaderboard/', $last);
        $this->assertStringContainsString('There is no level ' . ($total + 1), LightningUI::gameHtml('', 0, $total + 1));

        // A guest's round is checked and timed like any other, and kept nowhere.
        $store = [];
        $round = LightningManagement::startRound(null, [$levels[2]], $store, 1000.0);
        $attempts = array_merge([['i' => 0, 'a' => '999999999']], $this->rightAnswers($store, $round['token']));
        try {
            LightningManagement::finishRound($this->eve, $round['token'], $attempts, $store, 1030.0);
            $this->fail('a guest\'s round is not somebody else\'s to finish');
        } catch (InvalidArgumentException $e) {
        }
        $result = LightningManagement::finishRound(null, $round['token'], $attempts, $store, 1030.0);
        $this->assertSame([35000, 1, false, true], [$result['time_ms'], $result['wrong'], $result['saved'], $result['guest']]);
        $this->assertSame(0, (int)pdo()->query('SELECT COUNT(*) FROM lightning_rounds')->fetchColumn());

        $html = LightningUI::gameResultHtml('', $result, 0);
        $this->assertStringContainsString('35.0 s', $html);
        $this->assertStringContainsString('not saved', $html);
        $this->assertStringContainsString('href="/lightning/game/?level=4">Next level: ' . LightningSkills::SKILLS[$levels[3]]['title'], $html);
        $this->assertStringContainsString('Repeat level', $html);
        $this->assertStringContainsString('>All levels</a>', $html);
        $this->assertStringNotContainsString('My lightning times', $html);

        // And a signed-in person's round cannot be finished by a guest.
        $mine = LightningManagement::startRound($this->eve, [$levels[0]], $store, 1000.0);
        $this->expectException(InvalidArgumentException::class);
        LightningManagement::finishRound(null, $mine['token'], $this->rightAnswers($store, $mine['token']), $store, 1030.0);
    }

    public function testALevelOffersItsLessonWherePracticeIsOnOtherPages(): void
    {
        $_SESSION['csrf_token'] = 'token';
        $levels = LightningSkills::gameLevels();
        // A level with a lesson: "Learn this skill" stands where Practice does on the other pages.
        $withLesson = LightningSkills::gameLevelOf('times_11');
        foreach (array_slice($levels, 0, $withLesson - 1) as $before) {
            $this->play($this->eve, [$before], 30.0);
        }
        $lessonLevel = LightningUI::gameHtml('/eve', $this->eve->id, $withLesson);
        $this->assertStringContainsString('href="/eve/lightning/learn/?skill=times_11">Learn this skill</a>', $lessonLevel);
        $this->assertStringNotContainsString('>Practice</a>', $lessonLevel);
        // The lesson leads on to its level of the game once that level is open, and to practice until then.
        $this->assertStringContainsString('href="/eve/lightning/game/?level=' . $withLesson . '">Play this skill in the Lightning Game</a>', LightningUI::learnHtml('/eve', 'times_11', $this->eve->id));
        $this->assertStringContainsString('>Practice this</a>', LightningUI::learnHtml('/eve', 'times_11', $this->dean->id));
        $this->assertStringNotContainsString('Lightning Game', LightningUI::learnHtml('/eve', 'times_11', $this->dean->id));
        $this->assertStringNotContainsString('>Practice</a>', LightningUI::learnHtml('/eve', 'times_11', $this->dean->id), 'no Practice tab on a lesson');

        // The game's own page: no Practice tab either, and the lesson of the level to play is in its card.
        $map = LightningUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringNotContainsString('>Practice</a>', $map);
        $this->assertStringContainsString('<a class="big-button plain" href="/eve/lightning/learn/?skill=times_11">Learn this skill</a></p></div>', $map);
    }

    public function testTheGameHasItsOwnTrophies(): void
    {
        $levels = LightningSkills::gameLevels();
        $none = LightningManagement::gameTrophyCounts($this->eve->id);
        $this->assertSame([0, count($levels), 0, 0, 0], [$none['game_levels'], $none['game_levels_of'], $none['game_streak'], $none['game_podiums'], $none['game_firsts']]);
        $this->assertSame(count($levels), $none['game_level_0_of'] + $none['game_level_1_of'] + $none['game_level_2_of']);
        $this->assertSame(9, $none['game_level_0_of']);
        $this->assertSame(8, $none['game_cat_divisibility_of']);

        // Eve: the first Beginning level on three days running (the third before 8 in the morning), each time
        // faster, the last by more than 10 seconds; a wrong answer only on the first day.
        $this->recorded($this->eve, $levels[0], 60000, '2026-03-01 16:00:00');
        pdo()->exec('UPDATE lightning_rounds SET wrong_count = 2');
        $this->recorded($this->eve, $levels[0], 55000, '2026-03-02 16:00:00');
        $this->recorded($this->eve, $levels[0], 29000, '2026-03-03 07:15:00');
        // A day missed, then a Hard level slowly; and a round of two skills, which is no level.
        $hard = LightningSkills::groups()['level_2']['skills'][0];
        $this->recorded($this->eve, $hard, 90000, '2026-03-05 16:00:00');
        $this->recorded($this->eve, LightningSkills::setKey([$levels[0], $levels[1]]), 20000, '2026-03-06 06:00:00');
        // Dean is faster on the Hard level, so Eve is second there and first on the other.
        $this->recorded($this->dean, $hard, 40000, '2026-03-05 17:00:00');

        $eve = LightningManagement::gameTrophyCounts($this->eve->id);
        $this->assertSame(
            ['game_levels' => 2, 'game_level_0' => 1, 'game_level_2' => 1, 'game_clean_levels' => 2, 'game_fast_levels' => 1, 'game_hard_fast' => 0,
             'game_bests' => 2, 'game_comebacks' => 1, 'game_streak' => 3, 'game_early' => 1, 'game_podiums' => 2, 'game_firsts' => 1],
            array_intersect_key($eve, array_flip(['game_levels', 'game_level_0', 'game_level_2', 'game_clean_levels', 'game_fast_levels', 'game_hard_fast',
                'game_bests', 'game_comebacks', 'game_streak', 'game_early', 'game_podiums', 'game_firsts']))
        );
        $won = array_column(TrophyManagement::award($this->eve, $this->eve->id), 'key');
        foreach (['game_first', 'game_comeback', 'game_streak_3', 'game_early', 'game_podium', 'game_record'] as $key) {
            $this->assertContains($key, $won);
        }
        foreach (['game_beginning', 'game_all', 'game_hard_fast', 'game_streak_7', 'game_records_5', 'game_clean_10', 'level_climber'] as $key) {
            $this->assertNotContains($key, $won);
        }
        $shelf = array_column(TrophyManagement::shelfFor($this->eve->id), null, 'key');
        $this->assertSame([1, 9, false], [$shelf['game_beginning']['progress'], $shelf['game_beginning']['needs'], $shelf['game_beginning']['won']]);
        $this->assertSame([2, count($levels)], [$shelf['game_all']['progress'], $shelf['game_all']['needs']]);
        $this->assertSame(2, $shelf['level_climber']['progress']);

        // Every Beginning level done: Fact Master, and a 5 on Level Climber.
        foreach (LightningSkills::groups()['level_0']['skills'] as $key) {
            $this->recorded($this->eve, $key, 50000, '2026-03-07 16:00:00');
        }
        $won = array_column(TrophyManagement::award($this->eve, $this->eve->id), null, 'key');
        $this->assertArrayHasKey('game_beginning', $won);
        $this->assertSame(10, $won['level_climber']['number']);
        $this->assertArrayHasKey('game_records_5', $won, 'first on nine boards now');

        // Dean takes every one of those boards: Eve's record trophies are hers to keep, even after a recount.
        foreach (LightningSkills::groups()['level_0']['skills'] as $key) {
            $this->recorded($this->dean, $key, 10000, '2026-03-08 16:00:00');
        }
        $this->assertSame(0, LightningManagement::gameTrophyCounts($this->eve->id)['game_firsts']);
        $this->assertSame(0, TrophyManagement::recalculateAll($this->admin));
        $this->assertTrue(array_column(TrophyManagement::shelfFor($this->eve->id), null, 'key')['game_records_5']['won']);

        // The strip in the game's header, and the page it links to.
        $strip = SiteUI::trophyStripHtml(TrophyManagement::shelfFor($this->eve->id), '/eve/lightning/trophies/');
        $this->assertStringContainsString('data-tip="Fact Master: Finish every Beginning level"', $strip);
        $this->assertStringNotContainsString('Game Champion', $strip);
        $this->assertStringContainsString('<a class="trophy-strip-all" href="/eve/lightning/trophies/">View All Trophies</a>', $strip);
        $this->assertStringContainsString('None yet', SiteUI::trophyStripHtml(TrophyManagement::shelfFor($this->nia->id), '/x'));
        $all = LightningUI::trophiesHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('Game Champion', $all);
        $this->assertStringContainsString('Finish every level of the game', $all);
    }

    public function testASixthGraderMayPlayAnyLevelOfTheGamesAFifthGraderOnlyTheNext(): void
    {
        $_SESSION['csrf_token'] = 'token';
        $open = fn(array $p): int => count(array_filter($p['levels'], static fn(array $l): bool => $l['open']));
        foreach ([5 => false, 6 => true] as $grade => $all) {
            pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?')->execute([$grade, $this->eve->id]);
            $lightning = LightningManagement::gameProgress($this->eve->id);
            $puzzles = LightningManagement::puzzleGameProgress($this->eve->id, 'g4');
            $this->assertSame($all ? count($lightning['levels']) : 1, $open($lightning), "lightning, grade $grade");
            $this->assertSame($all ? count($puzzles['levels']) : 1, $open($puzzles), "puzzles, grade $grade");
            $this->assertSame(1, $lightning['current']);
            $map = LightningUI::gameHtml('/eve', $this->eve->id);
            $this->assertSame($all, str_contains($map, 'Levels to play'));
            $this->assertSame($all, str_contains($map, '/eve/lightning/game/?level=7'));
            $this->assertSame(!$all, str_contains($map, 'Still to come'));
            $this->assertSame($all, str_contains(LightningUI::gameHtml('/eve', $this->eve->id, 7), 'data-lt-pick'));
        }
    }

    public function testAFinishedLevelSaysWhenItPutsYouInTheTopThreeOfYourClass(): void
    {
        $key = LightningSkills::gameLevels()[0];
        $says = fn(UserContext $who, int $ms): string => LightningUI::placeHtml(LightningManagement::recordRound($who, $key, $ms, 0));
        $this->assertStringContainsString('That puts you in first place.', $says($this->eve, 20000));
        $this->assertSame('', $says($this->eve, 19000));                 // already first
        $this->assertStringContainsString('That puts you in second place.', $says($this->dean, 30000));
        $this->assertSame('', $says($this->dean, 25000));                // still second
        $this->assertSame('', $says($this->dean, 40000));                // a slower round changes nothing
        $this->assertStringContainsString('That puts you in first place.', $says($this->dean, 18900));
        $this->assertSame('', $says($this->eve, 19500));                 // now second, but it did not move her up
        // My lightning times: Dean is first, Eve second.
        $this->assertSame([$key => 1], LightningManagement::placesOf($this->dean->id, [$key, LightningSkills::gameLevels()[1]]));
        $this->assertStringContainsString('1st place', LightningUI::gameHtml('/dean', $this->dean->id));
        $this->assertStringContainsString('<tr class="lt-table-heading"><th colspan="5" scope="colgroup">Beginning <span>1 of ', LightningUI::gameHtml('/dean', $this->dean->id));
        $this->assertStringContainsString('2nd place', LightningUI::gameHtml('/eve', $this->eve->id));
        $this->assertStringNotContainsString('1st place', LightningUI::gameHtml('/eve', $this->eve->id));
        $this->assertSame('', LightningUI::placeHtml(['place' => 4, 'previous_place' => null]));
        $this->assertSame('', LightningUI::placeHtml(['place' => null, 'previous_place' => null]));   // a teacher
        $this->assertStringContainsString('third place', LightningUI::placeHtml(['place' => 3, 'previous_place' => 5]));
    }

    public function testTheTeacherGradeOpensEverySectionAndEveryLevelAndIsOnNoBoard(): void
    {
        $_SESSION['csrf_token'] = 'token';
        $this->assertSame('Teacher', UserManagement::gradeLabel(UserManagement::TEACHER_GRADE));
        $key = LightningSkills::gameLevels()[0];
        LightningManagement::recordRound($this->eve, $key, 20000, 0);
        $this->assertSame(1, LightningManagement::standingOf($this->eve->id, $key)['place']);
        $this->assertFalse(LightningManagement::courseAllOpenFor($this->eve->id, 'lightning2'));
        $this->assertNotContains('bc', PuzzleGameManagement::curriculaFor(UserManagement::findById($this->eve->id)));

        pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?')->execute([UserManagement::TEACHER_GRADE, $this->eve->id]);
        $eve = UserManagement::findById($this->eve->id);
        $this->assertSame(UserManagement::TEACHER_GRADE, UserManagement::gradeOf($eve));
        $this->assertTrue(UserManagement::isTeacherGrade($eve));
        $this->assertFalse(UserManagement::isTeacherGrade(UserManagement::findById($this->dean->id)));
        // Every level of every game on the lightning engine, and of every set of puzzles.
        $this->assertTrue(LightningManagement::maySkipLevels($this->eve->id));
        foreach (array_keys(AlgebraCourses::COURSES) as $course) {
            $this->assertTrue(LightningManagement::courseAllOpenFor($this->eve->id, $course), $course);
            $this->assertNotContains(false, array_column(LightningManagement::algebraProgress($this->eve->id, $course)['levels'], 'open'), $course);
        }
        $sets = PuzzleGameManagement::curriculaFor($eve);
        sort($sets);
        $all = array_keys(PuzzleGameSkills::CURRICULA);
        sort($all);
        $this->assertSame($all, $sets);
        foreach ($all as $set) {
            $this->assertNotContains(false, array_column(LightningManagement::puzzleGameProgress($this->eve->id, $set)['levels'], 'open'), $set);
        }
        // And on no board.
        $this->assertNull(LightningManagement::standingOf($this->eve->id, $key)['place']);
        $this->assertSame([], LightningManagement::board($key, 0, $this->dean->id));
    }
}
