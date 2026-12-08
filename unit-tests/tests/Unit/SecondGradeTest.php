<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Second Grade Lightning: the levels and their problems (SecondGradeSkills,
 * SecondGradeLessons), and playing them as the course 'lightning2': rounds of
 * six, two seconds for a wrong answer, levels in order, and a second
 * grader's own header link and leaderboard.
 */
final class SecondGradeTest extends TestCase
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
        pdo()->prepare('UPDATE users SET grade = 2 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261213);
        SecondGradeSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        SecondGradeSkills::useRandom(null);
    }

    /** The answer to a second grade problem, worked out from its words alone and not the way the generator did. */
    private function workedOut(string $prompt): int
    {
        $coins = ['quarter' => 25, 'dime' => 10, 'nickel' => 5, 'penny' => 1, 'pennie' => 1];
        if (preg_match('/^(\d+), (\d+), (\d+), \?$/', $prompt, $m) === 1) {
            $this->assertSame($m[2] - $m[1], $m[3] - $m[2], $prompt);
            return $m[3] + ($m[3] - $m[2]);
        }
        if (preg_match('/^(10|100) (more|less) than (\d+)\?$/', $prompt, $m) === 1) {
            return (int)$m[3] + (int)$m[1] * ($m[2] === 'more' ? 1 : -1);
        }
        if (preg_match('/^(Bigger|Smaller): (\d+) or (\d+)\?$/', $prompt, $m) === 1) {
            $this->assertNotSame($m[2], $m[3]);
            // Compare them as words of digits, hundreds first.
            $first = strcmp(str_pad($m[2], 4, '0', STR_PAD_LEFT), str_pad($m[3], 4, '0', STR_PAD_LEFT)) > 0;
            return (int)(($m[1] === 'Bigger') === $first ? $m[2] : $m[3]);
        }
        if (preg_match('/^Double (\d+)\?$/', $prompt, $m) === 1) {
            return (int)$m[1] + (int)$m[1];
        }
        if (preg_match('/^Half of (\d+)\?$/', $prompt, $m) === 1) {
            for ($half = 0; $half + $half < (int)$m[1]; $half++);
            $this->assertSame((int)$m[1], $half + $half, 'an even number');
            return $half;
        }
        if (preg_match('/^(\d+) groups of (\d+)\?$/', $prompt, $m) === 1) {
            return array_sum(array_fill(0, (int)$m[1], (int)$m[2]));
        }
        if (preg_match('/^(\d+) (twos|fives|tens)\?$/', $prompt, $m) === 1) {
            return array_sum(array_fill(0, (int)$m[1], ['twos' => 2, 'fives' => 5, 'tens' => 10][$m[2]]));
        }
        if (preg_match('/^(\d+) (quarter|dime|nickel|penn)\w* and (\d+) (dime|nickel|penn)\w*\?$/', $prompt, $m) === 1) {
            $worth = ['quarter' => 25, 'dime' => 10, 'nickel' => 5, 'penn' => 1];
            $this->assertGreaterThan($worth[$m[4]], $worth[$m[2]], 'the bigger coin is named first');
            $this->assertSame((int)$m[1] === 1, !str_ends_with(explode(' and ', $prompt)[0], 's'), 'one coin, or several');
            return (int)$m[1] * $worth[$m[2]] + (int)$m[3] * $worth[$m[4]];
        }
        if (preg_match('/^Pay (\d+)¢ for (\d+)¢\. Change\?$/u', $prompt, $m) === 1) {
            for ($change = 0; (int)$m[2] + $change < (int)$m[1]; $change++);
            return $change;
        }
        if (preg_match('/^(\d+) hundreds?(?:, (\d+) tens?)?(?:, (\d+) ones?)?$/', $prompt, $m) === 1) {
            return (int)($m[1] . ($m[2] ?? '0' ?: '0') . ($m[3] ?? '0'));
        }
        if (preg_match('/^How many hundreds in (\d{3})\?$/', $prompt, $m) === 1) {
            return (int)$m[1][0];
        }
        if (preg_match('/^Tens digit of (\d{3})\?$/', $prompt, $m) === 1) {
            return (int)$m[1][1];
        }
        // A sum with a hole in it: try every number until one fits.
        if (preg_match('/^(\d+|\?) ([+−]) (\d+|\?) = (\d+)$/u', $prompt, $m) === 1) {
            $fits = [];
            for ($n = 0; $n <= 1000; $n++) {
                $a = $m[1] === '?' ? $n : (int)$m[1];
                $b = $m[3] === '?' ? $n : (int)$m[3];
                if (($m[2] === '+' ? $a + $b : $a - $b) === (int)$m[4]) {
                    $fits[] = $n;
                }
            }
            $this->assertCount(1, $fits, $prompt);
            return $fits[0];
        }
        // Numbers added, or one taken from another.
        $this->assertSame(1, preg_match('/^\d+(?: [+−] \d+)+$/u', $prompt), "cannot read '$prompt'");
        $parts = explode(' ', $prompt);
        $total = (int)$parts[0];
        for ($i = 1; $i < count($parts); $i += 2) {
            $total += $parts[$i] === '+' ? (int)$parts[$i + 1] : -(int)$parts[$i + 1];
        }
        return $total;
    }

    /** The ones digits of the two numbers of "a + b" or "a − b". @return array{0:int,1:int,2:int,3:int} a, b, ones of a, ones of b */
    private function twoNumbers(string $prompt): array
    {
        $this->assertSame(1, preg_match('/^(\d+) [+−] (\d+)$/u', $prompt, $m), $prompt);
        return [(int)$m[1], (int)$m[2], (int)$m[1] % 10, (int)$m[2] % 10];
    }

    public function testEveryLevelHasAUnitALessonAndProblemsWithTheRightAnswer(): void
    {
        $this->assertCount(28, SecondGradeSkills::SKILLS);
        $this->assertSame(array_keys(SecondGradeSkills::SKILLS), array_keys(SecondGradeLessons::LESSONS), 'a lesson for every level, in the same order');
        $this->assertSame('lightning2', AlgebraCourses::of('g2_add_20'));
        $this->assertSame('Second Grade Lightning level 28: Change', AlgebraCourses::label('g2_change'));
        $unitOrder = [];
        foreach (SecondGradeSkills::SKILLS as $key => $skill) {
            $this->assertStringStartsWith(SecondGradeSkills::PREFIX, $key);
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraSkills::isSkill($key) || FirstGradeSkills::isSkill($key) || PuzzleGameSkills::isSkill($key), $key);
            $this->assertArrayHasKey($skill['unit'], SecondGradeSkills::UNITS);
            $unitOrder[] = $skill['unit'];
            $different = [];
            for ($i = 0; $i < self::TRIES; $i++) {
                $problem = SecondGradeSkills::problem($key);
                $different[$problem['prompt']] = true;
                $this->assertSame(['type', 'prompt', 'answer', 'typed', 'skill'], array_keys($problem), 'no "input": the number pad');
                $this->assertSame((string)$this->workedOut($problem['prompt']), $problem['answer'], $problem['prompt']);
                $this->assertTrue(LightningSkills::isRight($problem, $problem['typed']));
                preg_match_all('/\d+/', $problem['prompt'] . ' ' . $problem['answer'], $numbers);
                $this->assertLessThanOrEqual(1000, max(array_map('intval', $numbers[0])), $problem['prompt']);
                $this->assertGreaterThanOrEqual(0, (int)$problem['answer'], $problem['prompt']);
                $this->assertLessThanOrEqual(36, mb_strlen($problem['prompt']), $problem['prompt']);
                // Every sign can be printed on a worksheet.
                $this->assertNotFalse(@iconv('UTF-8', 'windows-1252', str_replace('−', '-', $problem['prompt'])), $problem['prompt']);
            }
            $this->assertGreaterThanOrEqual(12, count($different), "$key has too few different problems");
            $this->assertCount(6, array_unique(array_column(AlgebraCourses::dealRound($key), 'prompt')), $key);
        }
        $this->assertSame(array_keys(SecondGradeSkills::UNITS), array_values(array_unique($unitOrder)));
        $this->assertSame(count(SecondGradeSkills::UNITS), count(array_filter($unitOrder, static fn($u, $i) => $i === 0 || $unitOrder[$i - 1] !== $u, ARRAY_FILTER_USE_BOTH)));
    }

    public function testTheTwoDigitLevelsRegroupOnlyWhereTheyAreMeantTo(): void
    {
        for ($i = 0; $i < self::TRIES; $i++) {
            [$a, $b, $x, $y] = $this->twoNumbers(SecondGradeSkills::problem('g2_add_easy')['prompt']);
            $this->assertTrue($a >= 11 && $b >= 11 && $x + $y <= 9 && $a + $b <= 99, "$a + $b");
            [$a, $b, $x, $y] = $this->twoNumbers(SecondGradeSkills::problem('g2_add_regroup')['prompt']);
            $this->assertTrue($a >= 11 && $b >= 11 && $x + $y > 9 && $a + $b <= 99, "$a + $b");
            [$a, $b, $x, $y] = $this->twoNumbers(SecondGradeSkills::problem('g2_add_cross')['prompt']);
            $this->assertTrue(min($a, $b) <= 9 && $x + $y > 9 && $a + $b <= 99, "$a + $b");
            [$a, $b, $x, $y] = $this->twoNumbers(SecondGradeSkills::problem('g2_add_ones')['prompt']);
            $this->assertTrue(min($a, $b) <= 9 && $x + $y <= 9, "$a + $b");
            [$a, $b, $x, $y] = $this->twoNumbers(SecondGradeSkills::problem('g2_sub_easy')['prompt']);
            $this->assertTrue($b >= 11 && $x >= $y && $a > $b, "$a − $b");
            [$a, $b, $x, $y] = $this->twoNumbers(SecondGradeSkills::problem('g2_sub_regroup')['prompt']);
            $this->assertTrue($b >= 11 && $x < $y && $a > $b, "$a − $b");
            [$a, $b, $x, $y] = $this->twoNumbers(SecondGradeSkills::problem('g2_sub_cross')['prompt']);
            $this->assertTrue($b <= 9 && $x < $y && $a >= 20, "$a − $b");
            [$a, $b] = $this->twoNumbers(SecondGradeSkills::problem('g2_sub_tens')['prompt']);
            $this->assertTrue($b % 10 === 0 && $b > 0 && $a >= $b, "$a − $b");
            $this->assertGreaterThan(10, (int)SecondGradeSkills::problem('g2_add_20')['answer']);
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

    public function testARoundIsSixProblemsAndAWrongAnswerAddsTwoSeconds(): void
    {
        $this->assertSame([6, 2000, false], [AlgebraCourses::roundLength('lightning2'), AlgebraCourses::penaltyMs('lightning2'), AlgebraCourses::allOpen('lightning2')]);
        $result = $this->play($this->eve, 'g2_add_20', 30.0, 3);
        $this->assertSame([36000, 3, true], [$result['time_ms'], $result['wrong'], $result['saved']]);
        $store = [];
        try {
            LightningManagement::startRound($this->eve, ['g2_missing_20'], $store, 1000.0);
            $this->fail('level 3 was open before level 2 was done');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not open yet', $e->getMessage());
        }
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([1, 28, 0, 0, 0], [$counts['lightning2_levels'], $counts['lightning2_levels_of'], $counts['lightning1_levels'], $counts['lightning_rounds'], $counts['game_levels']]);
        $this->assertArrayHasKey('lightning2_first', TrophyManagement::wonBy($this->eve->id));
        $this->assertTrue(LightningManagement::guestMayPlay(['g2_change']));

        $map = AlgebraUI::gameHtml('/eve', $this->eve->id, 0, 'lightning2');
        $this->assertStringContainsString('<h1>Second Grade Lightning</h1>', $map);
        $this->assertStringContainsString('Level 2 of 28', $map);
        $this->assertStringContainsString('Unit 6: Coins', $map);
        $this->assertStringContainsString('href="/eve/lightning/game/">Go on to the Lightning Skills Game</a>', $map);
        $level = AlgebraUI::gameHtml('/eve', $this->eve->id, 2, 'lightning2');
        $this->assertStringContainsString('data-penalty="2"', $level);
        $this->assertStringContainsString('6 problems, as fast as you can. Every wrong answer adds 2 seconds.', $level);
        $this->assertStringContainsString('That includes 3 wrong answers: +6 seconds.', AlgebraUI::resultHtml('/eve', $result, $this->eve->id));
        $this->assertStringContainsString('Example 1: 47 + 28', AlgebraUI::learnHtml('/eve', 'g2_add_regroup', $this->eve->id, 'lightning2'));

        $this->assertSame(['page' => 'lightning2_levels'], SiteResolver::parseSitePath('lightning2/levels'));
        $this->assertSame('/eve/lightning2/worksheet/?skill=g2_coins', SiteResolver::algebraWorksheetUrl('/eve', 'g2_coins'));
        $this->assertTrue(Slugger::isReserved('lightning2'));
        foreach (array_keys(SecondGradeSkills::SKILLS) as $key) {
            $this->assertStringStartsWith('%PDF-', LightningWorksheet::pdf($key, 12, true), $key);
            foreach (SecondGradeSkills::problems($key, 20) as $problem) {
                [$printed, $answerLine] = LightningWorksheet::algebraPrinted($problem['prompt']);
                $this->assertSame(!str_contains($printed, '____'), $answerLine, $problem['prompt']);
                $this->assertDoesNotMatchRegularExpression('/[^A-Za-z0-9]\?/u', $printed, $problem['prompt']);
            }
        }

        // Her welcome page and her leaderboard tab lead to her own game.
        $html = SiteUI::welcomeHtml((array)UserManagement::findById($this->eve->id), '/eve');
        $this->assertStringContainsString('href="/eve/lightning2/"', $html);
        $this->assertStringContainsString('<span>1 of 28 levels done</span>', $html);
        $this->assertStringNotContainsString('algebra', $html, 'no algebra below fourth grade');
        $tabs = SiteUI::leaderboardTabsHtml('/eve', 'lightning2');
        $this->assertStringContainsString('href="/eve/lightning2/levels/" aria-current="page">Lightning Levels</a>', $tabs);
        $this->assertSame(1, substr_count($tabs, 'Lightning Levels'));
    }
}
