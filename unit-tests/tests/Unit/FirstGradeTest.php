<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * First Grade Lightning: the levels and their problems (FirstGradeSkills,
 * FirstGradeLessons), and playing them as the course 'lightning1' on the
 * lightning engine (AlgebraCourses, LightningManagement, AlgebraUI): rounds of
 * six, no time added for a wrong answer, and a first grader's own header link
 * and leaderboard.
 */
final class FirstGradeTest extends TestCase
{
    private const TRIES = 200;

    private UserContext $eve;
    private UserContext $dean;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        mt_srand(20261210);
        FirstGradeSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        FirstGradeSkills::useRandom(null);
    }

    /**
     * The answer to a first grade problem, worked out from its words alone:
     * by counting on fingers, more or less, and not the way the generator did.
     */
    private function workedOut(string $prompt): int
    {
        // "37, 38, 39, ?": the steps are all the same, so take one more.
        if (preg_match('/^(\d+), (\d+), (\d+), \?$/', $prompt, $m) === 1) {
            $this->assertSame($m[2] - $m[1], $m[3] - $m[2], $prompt);
            return $m[3] + ($m[3] - $m[2]);
        }
        if (preg_match('/^(One|10) (more|less) than (\d+)\?$/', $prompt, $m) === 1) {
            return (int)$m[3] + ($m[1] === 'One' ? 1 : 10) * ($m[2] === 'more' ? 1 : -1);
        }
        if (preg_match('/^Double (\d+)\?$/', $prompt, $m) === 1) {
            return 2 * (int)$m[1];
        }
        if (preg_match('/^(\d+) tens? and (\d+) ones?$/', $prompt, $m) === 1) {
            return (int)($m[1] . $m[2]);
        }
        if (preg_match('/^How many tens in (\d\d)\?$/', $prompt, $m) === 1) {
            return (int)$m[1][0];
        }
        // A sum with a hole in it: try every number until one fits.
        if (preg_match('/^(\d+|\?) ([+−]) (\d+|\?) = (\d+)$/u', $prompt, $m) === 1) {
            $fits = [];
            for ($n = 0; $n <= 120; $n++) {
                $a = $m[1] === '?' ? $n : (int)$m[1];
                $b = $m[3] === '?' ? $n : (int)$m[3];
                if (($m[2] === '+' ? $a + $b : $a - $b) === (int)$m[4]) {
                    $fits[] = $n;
                }
            }
            $this->assertCount(1, $fits, $prompt);
            return $fits[0];
        }
        $this->assertSame(1, preg_match('/^(\d+) ([+−]) (\d+)$/u', $prompt, $m), "cannot read '$prompt'");
        // Count on, or count back, one at a time.
        $n = (int)$m[1];
        for ($i = 0; $i < (int)$m[3]; $i++) {
            $n += $m[2] === '+' ? 1 : -1;
        }
        return $n;
    }

    public function testEveryLevelHasAUnitALessonAndProblemsWithTheRightAnswer(): void
    {
        $this->assertCount(24, FirstGradeSkills::SKILLS);
        $this->assertSame(array_keys(FirstGradeSkills::SKILLS), array_keys(FirstGradeLessons::LESSONS), 'a lesson for every level, in the same order');
        $this->assertSame('lightning1', AlgebraCourses::of('g1_one_more'));
        $this->assertSame(24, AlgebraCourses::levelOf('g1_add_tens'));
        $this->assertSame('First Grade Lightning level 1: One more', AlgebraCourses::label('g1_one_more'));
        $unitOrder = [];
        foreach (FirstGradeSkills::SKILLS as $key => $skill) {
            $this->assertStringStartsWith(FirstGradeSkills::PREFIX, $key);
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraSkills::isSkill($key) || Algebra2Skills::isSkill($key) || PuzzleGameSkills::isSkill($key), $key);
            $this->assertArrayHasKey($skill['unit'], FirstGradeSkills::UNITS);
            $this->assertNotSame([], FirstGradeLessons::examplesFor($key));
            $unitOrder[] = $skill['unit'];
            $different = [];
            for ($i = 0; $i < self::TRIES; $i++) {
                $problem = FirstGradeSkills::problem($key);
                $different[$problem['prompt']] = true;
                $this->assertSame(['type', 'prompt', 'answer', 'typed', 'skill'], array_keys($problem), 'no "input": the number pad');
                $this->assertSame('number', $problem['type']);
                $this->assertSame((string)$this->workedOut($problem['prompt']), $problem['answer'], $problem['prompt']);
                $this->assertTrue(LightningSkills::isRight($problem, $problem['typed']));
                // First grade numbers: nothing below zero, nothing past 120.
                preg_match_all('/\d+/', $problem['prompt'] . ' ' . $problem['answer'], $numbers);
                $this->assertLessThanOrEqual(120, max(array_map('intval', $numbers[0])), $problem['prompt']);
                $this->assertGreaterThanOrEqual(0, (int)$problem['answer'], $problem['prompt']);
                $this->assertLessThanOrEqual(20, mb_strlen($problem['prompt']), $problem['prompt']);
            }
            $this->assertGreaterThanOrEqual(FirstGradeSkills::ROUND, count($different), "$key has too few different problems for a round");
            $round = AlgebraCourses::dealRound($key);
            $this->assertCount(6, $round);
            $this->assertCount(6, array_unique(array_column($round, 'prompt')), $key);
        }
        $this->assertSame(array_keys(FirstGradeSkills::UNITS), array_values(array_unique($unitOrder)));
        $this->assertSame(count(FirstGradeSkills::UNITS), count(array_filter($unitOrder, static fn($u, $i) => $i === 0 || $unitOrder[$i - 1] !== $u, ARRAY_FILTER_USE_BOTH)));

        // The levels stay in their lanes.
        foreach (['g1_add_10' => 10, 'g1_subtract_10' => 10, 'g1_make_a_ten' => 18, 'g1_subtract_20' => 18, 'g1_near_doubles' => 19] as $key => $most) {
            for ($i = 0; $i < self::TRIES; $i++) {
                preg_match_all('/\d+/', FirstGradeSkills::problem($key)['prompt'] . ' ' . FirstGradeSkills::problem($key)['answer'], $numbers);
                $this->assertLessThanOrEqual($most, max(array_map('intval', $numbers[0])), $key);
            }
        }
        for ($i = 0; $i < self::TRIES; $i++) {
            $this->assertGreaterThan(10, (int)FirstGradeSkills::problem('g1_make_a_ten')['answer']);
        }
    }

    /** Play a level through with $wrong wrong answers, taking $seconds. */
    private function play(?UserContext $who, string $skill, float $seconds, int $wrong = 0): array
    {
        $store = [];
        $round = LightningManagement::startRound($who, [$skill], $store, 1000.0);
        $attempts = array_fill(0, $wrong, ['i' => 0, 'a' => '987654']);
        foreach ($store['lightning_rounds'][$round['token']]['problems'] as $i => $problem) {
            $attempts[] = ['i' => $i, 'a' => $problem['typed']];
        }
        return LightningManagement::finishRound($who, $round['token'], $attempts, $store, 1000.0 + $seconds);
    }

    public function testARoundIsSixProblemsAWrongAnswerAddsNoTimeAndLevelsOpenInOrder(): void
    {
        $this->assertSame([6, 0, false], [AlgebraCourses::roundLength('lightning1'), AlgebraCourses::penaltyMs('lightning1'), AlgebraCourses::allOpen('lightning1')]);
        $this->assertSame([10, 5000], [AlgebraCourses::roundLength('algebra'), AlgebraCourses::penaltyMs('algebra2')]);
        $this->assertSame(LightningManagement::WRONG_PENALTY_MS, AlgebraCourses::penaltyMs('algebra'));

        $store = [];
        $round = LightningManagement::startRound($this->eve, ['g1_one_more'], $store, 1000.0);
        $this->assertCount(6, $round['problems']);
        foreach ($round['problems'] as $shown) {
            $this->assertSame(['type', 'prompt', 'hash'], array_keys($shown));
        }
        try {
            LightningManagement::startRound($this->eve, ['g1_one_less'], $store, 1000.0);
            $this->fail('level 2 was open before level 1 was done');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not open yet', $e->getMessage());
        }

        // Three wrong answers on the way: the time is the clock's and nothing more.
        $result = $this->play($this->eve, 'g1_one_more', 30.0, 3);
        $this->assertSame([30000, 3, true], [$result['time_ms'], $result['wrong'], $result['saved']]);
        $this->assertSame(55000, $this->play($this->dean, 'alg_plug_in', 40.0, 3)['time_ms'], 'algebra keeps its 5 seconds');
        $progress = LightningManagement::algebraProgress($this->eve->id, 'lightning1');
        $this->assertSame([2, 1], [$progress['current'], $progress['done']]);
        $this->assertTrue($progress['levels'][1]['open']);
        $this->assertFalse($progress['levels'][2]['open']);

        // Its rounds are its own: not lightning rounds, not algebra levels.
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([1, 24, 0, 0, 0, 0], [$counts['lightning1_levels'], $counts['lightning1_levels_of'], $counts['algebra_levels'], $counts['algebra2_levels'], $counts['lightning_rounds'], $counts['game_levels']]);
        $this->assertArrayHasKey('lightning1_first', TrophyManagement::wonBy($this->eve->id));
        $this->assertSame(1, LightningManagement::gameProgress($this->eve->id)['current']);
        $this->assertTrue(LightningManagement::guestMayPlay(['g1_add_tens']));
        $this->assertSame([false, true], [$this->play(null, 'g1_add_tens', 20.0)['saved'], $this->play(null, 'g1_add_tens', 20.0)['guest']]);
    }

    public function testThePagesSayWhatAFirstGraderNeedsAndNothingAboutAPenalty(): void
    {
        $map = AlgebraUI::gameHtml('/eve', $this->eve->id, 0, 'lightning1');
        $this->assertStringContainsString('<h1>First Grade Lightning</h1>', $map);
        $this->assertStringContainsString('Level 1 of 24', $map);
        $this->assertStringContainsString('Each level is 6 problems against the clock.', $map);
        $this->assertStringContainsString('href="/eve/lightning1/?level=1">Start First Grade Lightning</a>', $map);
        $this->assertStringContainsString('Unit 5: Tens and ones', $map);
        $this->assertSame(23, substr_count($map, 'Not open yet'));
        $this->assertStringContainsString('href="/eve/lightning2/">Go on to Second Grade Lightning</a>', $map);

        $level = AlgebraUI::gameHtml('/eve', $this->eve->id, 1, 'lightning1');
        $this->assertStringContainsString('<h1>Level 1: One more</h1>', $level);
        $this->assertStringContainsString('data-penalty="0"', $level);
        $this->assertStringContainsString('6 problems, as fast as you can. If you get one wrong, just try again.', $level);
        $this->assertStringNotContainsString('seconds', $level);
        $this->assertStringContainsString('data-penalty="5"', AlgebraUI::gameHtml('/eve', $this->eve->id, 1));
        $this->assertStringContainsString('Every wrong answer adds 5 seconds', AlgebraUI::gameHtml('/eve', $this->eve->id, 1));

        $html = AlgebraUI::resultHtml('/eve', $this->play($this->eve, 'g1_one_more', 30.0, 2), $this->eve->id);
        $this->assertStringContainsString('30.0 s', $html);
        $this->assertStringContainsString('2 wrong answers on the way.', $html);
        $this->assertStringNotContainsString('+', $html);
        $this->assertStringContainsString('href="/eve/lightning1/?level=2">Next level: One less</a>', $html);

        $lesson = AlgebraUI::learnHtml('/eve', 'g1_make_a_ten', $this->eve->id, 'lightning1');
        $this->assertStringContainsString('<h1>Make a ten</h1>', $lesson);
        $this->assertStringContainsString('Example 1: 8 + 5', $lesson);
        $board = AlgebraUI::boardHtml('/eve', $this->eve->id, '', 0, 'lightning1');
        $this->assertStringContainsString('<h1>First Grade Lightning Levels</h1>', $board);
        $this->assertStringNotContainsString('wrong answer adds', $board);

        $this->assertSame(['page' => 'lightning1'], SiteResolver::parseSitePath('lightning1/'));
        $this->assertSame(['page' => 'lightning1_levels'], SiteResolver::parseSitePath('lightning1/levels'));
        $this->assertSame('/eve/lightning1/learn/?skill=g1_doubles', SiteResolver::algebraLearnUrl('/eve', 'g1_doubles'));
        $this->assertSame('/eve/lightning1/worksheet/?skill=g1_doubles', SiteResolver::algebraWorksheetUrl('/eve', 'g1_doubles'));
        $this->assertTrue(Slugger::isReserved('lightning1'));

        foreach (array_keys(FirstGradeSkills::SKILLS) as $key) {
            $this->assertStringStartsWith('%PDF-', LightningWorksheet::pdf($key, 12, true), $key);
            foreach (FirstGradeSkills::problems($key, 20) as $problem) {
                [$printed, $answerLine] = LightningWorksheet::algebraPrinted($problem['prompt']);
                $this->assertSame(!str_contains($printed, '____'), $answerLine, $problem['prompt']);
                $this->assertDoesNotMatchRegularExpression('/[^A-Za-z0-9]\?/u', $printed, $problem['prompt']);
            }
        }
    }

    public function testOnlyAFirstGradersLightningLinkAndBoardLeadHere(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertNull(SiteUI::lightningCourseFor(null), 'a guest');
        foreach ([0 => null, 1 => 'lightning1', 2 => 'lightning2', 3 => 'lightning3', 4 => null, 8 => null] as $grade => $course) {
            pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?')->execute([$grade, $this->dean->id]);
            $this->assertSame($course, SiteUI::lightningCourseFor($user($this->dean)), "grade $grade");
        }
        // Nobody signed in here, so the tabs are a guest's: the Lightning Skills Game's levels, and never both.
        $tabs = SiteUI::leaderboardTabsHtml('/eve', 'levels');
        $this->assertStringContainsString('href="/eve/lightning/levels/" aria-current="page">Lightning Levels</a>', $tabs);
        $this->assertStringNotContainsString('lightning1', $tabs);
        $tabs = SiteUI::leaderboardTabsHtml('/eve', 'lightning1');
        $this->assertStringContainsString('href="/eve/lightning1/levels/" aria-current="page">Lightning Levels</a>', $tabs);
        $this->assertSame(1, substr_count($tabs, 'Lightning Levels'));
    }

    public function testYourOwnFrontPageWelcomesYouWithYourGamesAndWhatYouHaveDone(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        // Dean, a fourth grader: the Lightning Skills Game, his grade's puzzles, Algebra.
        $html = SiteUI::welcomeHtml($user($this->dean), '/dean');
        $this->assertStringContainsString('<h1>Welcome, Dean!</h1>', $html);
        $this->assertStringContainsString('href="/dean/lightning/game/"', $html);
        $this->assertStringContainsString('href="/dean/puzzle-game/"', $html);
        $this->assertStringContainsString('href="/dean/algebra/"', $html);
        $this->assertStringContainsString('<span>0 of ' . count(LightningSkills::gameLevels()) . ' levels done</span>', $html);
        $this->assertStringContainsString('<span>0 of 43 levels done</span>', $html);
        $this->assertStringContainsString('<span>0 of 69 levels done</span>', $html);
        $this->assertStringContainsString('<li><b>0</b> lightning rounds finished</li>', $html);
        $this->assertStringNotContainsString('My puzzles', $html, 'there are no puzzle sites any more');

        LightningManagement::recordRound($this->dean, LightningSkills::gameLevels()[0], 30000, 0);
        LightningManagement::recordRound($this->dean, LightningSkills::gameLevels()[0], 31000, 1);
        $this->play($this->dean, 'alg_plug_in', 30.0);
        LightningManagement::recordRound($this->dean, 'pz_fractions', 60000, 0);
        $html = SiteUI::welcomeHtml($user($this->dean), '/dean');
        $this->assertStringContainsString('<li><b>2</b> lightning rounds finished</li>', $html);
        $this->assertStringContainsString('<li><b>1</b> lightning level done</li>', $html);
        $this->assertStringContainsString('<li><b>1</b> puzzle level done</li>', $html);
        $this->assertStringContainsString('<li><b>1</b> algebra level done</li>', $html);
        $this->assertStringContainsString('<span>1 of 43 levels done</span>', $html);
        $this->assertDoesNotMatchRegularExpression('/<li><b>0<\/b> trophies won/', $html);

        // Eve in first grade gets her own lightning game and puzzles; in eighth, Algebra II.
        pdo()->prepare('UPDATE users SET grade = 1 WHERE id = ?')->execute([$this->eve->id]);
        $this->play($this->eve, 'g1_one_more', 20.0);
        $html = SiteUI::welcomeHtml($user($this->eve), '/eve');
        $this->assertStringContainsString('href="/eve/lightning1/"', $html);
        $this->assertStringContainsString('<span>1 of 24 levels done</span>', $html);
        $this->assertStringContainsString('<span>0 of 19 levels done</span>', $html);
        $this->assertStringContainsString('<li><b>1</b> lightning round finished</li>', $html);
        pdo()->prepare('UPDATE users SET grade = 8 WHERE id = ?')->execute([$this->eve->id]);
        $html = SiteUI::welcomeHtml($user($this->eve), '/eve');
        $this->assertStringContainsString('href="/eve/algebra2/"', $html);
        $this->assertStringContainsString('<b>Algebra II</b><span>0 of 101 levels done</span>', $html);
        $this->assertStringContainsString('<li><b>0</b> lightning rounds finished</li>', $html, 'her first grade rounds are not rounds of the Lightning Skills Game');

        $this->assertSame(['page' => 'my_puzzles'], SiteResolver::parseSitePath('my_puzzles/'));
        $this->assertSame('/eve/my_puzzles/', SiteResolver::myPuzzlesUrl('/eve'));
    }

    public function testFromSixthGradeUpAlgebrasLevelsCanBePlayedInAnyOrder(): void
    {
        $open = fn(UserContext $who): int => count(array_filter(LightningManagement::algebraProgress($who->id)['levels'], static fn(array $l): bool => $l['open']));
        foreach ([0 => 1, 4 => 1, 5 => 1, 6 => 69, 7 => 69, 10 => 69] as $grade => $levels) {
            pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?')->execute([$grade, $this->dean->id]);
            $this->assertSame($levels, $open($this->dean), "grade $grade");
        }
        // A sixth grader plays the last level first; a fifth grader may not.
        $this->assertTrue($this->play($this->dean, 'alg_formula_full', 60.0)['saved']);
        $this->assertSame(1, LightningManagement::algebraProgress($this->dean->id)['current'], 'where to go next is still the first level not done');
        $map = AlgebraUI::gameHtml('/dean', $this->dean->id);
        $this->assertStringNotContainsString('Not open yet', $map);
        $this->assertStringContainsString('Every level is open', $map);
        $this->assertStringNotContainsString('New levels have been added', $map);
        $this->assertStringNotContainsString('open the next level', AlgebraUI::gameHtml('/dean', $this->dean->id, 30));
        pdo()->prepare('UPDATE users SET grade = 5 WHERE id = ?')->execute([$this->eve->id]);
        try {
            $this->play($this->eve, 'alg_formula_full', 60.0);
            $this->fail('a fifth grader skipped to the last level');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not open yet', $e->getMessage());
        }
        $this->assertStringContainsString('Finish a level to open the next one.', AlgebraUI::gameHtml('/eve', $this->eve->id));
        // An admin may skip too, whatever grade is on the account. First Grade Lightning stays in order for everyone.
        $admin = (int)pdo()->query('SELECT id FROM users WHERE is_admin = 1')->fetchColumn();
        $this->assertTrue(LightningManagement::courseAllOpenFor($admin, 'algebra'));
        $this->assertFalse(LightningManagement::courseAllOpenFor($this->dean->id, 'lightning1'));
        $this->assertTrue(LightningManagement::courseAllOpenFor($this->eve->id, 'algebra2'));
    }
}
