<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Third Grade Lightning: the levels and their problems (ThirdGradeSkills,
 * ThirdGradeLessons), and playing them as the course 'lightning3': rounds of
 * eight, ten seconds for a wrong answer, levels in order.
 */
final class ThirdGradeTest extends TestCase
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
        pdo()->prepare('UPDATE users SET grade = 3 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261215);
        ThirdGradeSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        ThirdGradeSkills::useRandom(null);
    }

    /** a × b by adding, a ÷ b by counting how many b's make a. */
    private function apply(int $a, string $op, int $b): int
    {
        switch ($op) {
            case '+':
                return $a + $b;
            case '−':
                return $a - $b;
            case '×':
                return array_sum(array_fill(0, $b, $a));
            default:
                $this->assertGreaterThan(0, $b);
                for ($q = 0, $left = $a; $left >= $b; $left -= $b) {
                    $q++;
                }
                $this->assertSame(0, $left, "$a ÷ $b leaves a remainder");
                return $q;
        }
    }

    /** What a line of numbers and signs comes to, multiplying and dividing before adding and taking away. */
    private function value(string $sum): int
    {
        $parts = explode(' ', str_replace(',', '', $sum));
        $this->assertMatchesRegularExpression('/^\d+(?: [+−×÷] \d+)*$/u', implode(' ', $parts), "cannot read '$sum'");
        // First the × and ÷, left to right ...
        $terms = [(int)$parts[0]];
        $signs = [];
        for ($i = 1; $i < count($parts); $i += 2) {
            if ($parts[$i] === '×' || $parts[$i] === '÷') {
                $terms[count($terms) - 1] = $this->apply($terms[count($terms) - 1], $parts[$i], (int)$parts[$i + 1]);
            } else {
                $signs[] = $parts[$i];
                $terms[] = (int)$parts[$i + 1];
            }
        }
        // ... then the + and −.
        $total = $terms[0];
        foreach ($signs as $k => $sign) {
            $total = $this->apply($total, $sign, $terms[$k + 1]);
        }
        return $total;
    }

    /** The answer to a third grade problem, worked out from its words alone and not the way the generator did. */
    private function workedOut(string $prompt): string
    {
        $lines = explode("\n", $prompt);
        if (count($lines) === 2) {
            // A fact, and another of its family to finish.
            [$left, $right] = explode(' = ', $lines[0]);
            $this->assertSame((int)$right, $this->value($left), 'the fact given is true');
            $this->assertStringEndsWith(' = ?', $lines[1]);
            return (string)$this->value(substr($lines[1], 0, -strlen(' = ?')));
        }
        if (preg_match('/^(.+) = (\d+)$/u', $prompt, $m) === 1 && str_contains($m[1], '?')) {
            $fits = array_values(array_filter(range(0, 1000), fn(int $n): bool => $this->fits($m[1], $n, (int)$m[2])));
            $this->assertCount(1, $fits, $prompt);
            return (string)$fits[0];
        }
        if (preg_match('/^Double (\d+)\?$/', $prompt, $m) === 1) {
            return (string)((int)$m[1] + (int)$m[1]);
        }
        if (preg_match('/^Half of (\d+)\?$/', $prompt, $m) === 1) {
            return (string)$this->apply((int)$m[1], '÷', 2);
        }
        if (preg_match('/^(\d+) to the nearest (10|100)\?$/', $prompt, $m) === 1) {
            // The multiple just below and the one just above: whichever is nearer, and the upper one when they are as near.
            $below = (int)$m[1] - (int)$m[1] % (int)$m[2];
            $above = $below + (int)$m[2];
            return (string)((int)$m[1] - $below < $above - (int)$m[1] ? $below : $above);
        }
        if (preg_match('/^([\d,]+) (more|less) than ([\d,]+)\?$/', $prompt, $m) === 1) {
            return (string)((int)str_replace(',', '', $m[3]) + (int)str_replace(',', '', $m[1]) * ($m[2] === 'more' ? 1 : -1));
        }
        if (preg_match('/^1\/(\d+) of (\d+)\?$/', $prompt, $m) === 1) {
            return (string)$this->apply((int)$m[2], '÷', (int)$m[1]);
        }
        if (preg_match('/^(Bigger|Smaller): (\d+)\/(\d+) or (\d+)\/(\d+)\?$/', $prompt, $m) === 1) {
            // Give both the same bottom, and compare the tops.
            [$one, $two] = [(int)$m[2] * (int)$m[5], (int)$m[4] * (int)$m[3]];
            $this->assertNotSame($one, $two, 'one of them is bigger');
            $first = ($one > $two) === ($m[1] === 'Bigger');
            return LightningSkills::normalizeNumber($first ? "$m[2]/$m[3]" : "$m[4]/$m[5]");
        }
        if (preg_match('/^Minutes from (\d+):(\d\d) to (\d+):(\d\d)\?$/', $prompt, $m) === 1) {
            // Watch the clock go round, a minute at a time.
            [$hour, $minute, $count] = [(int)$m[1], (int)$m[2], 0];
            while ($hour !== (int)$m[3] || $minute !== (int)$m[4]) {
                $minute++;
                if ($minute === 60) {
                    $minute = 0;
                    $hour = $hour % 12 + 1;
                }
                $count++;
                $this->assertLessThan(720, $count);
            }
            return (string)$count;
        }
        $each = ['Minutes in (\d+) hours' => 60, 'Seconds in (\d+) minutes' => 60, 'Days in (\d+) weeks' => 7, 'Hours in (\d+) days' => 24, 'Months in (\d+) years' => 12];
        foreach ($each as $pattern => $in) {
            if (preg_match('/^' . $pattern . '\?$/', $prompt, $m) === 1) {
                return (string)array_sum(array_fill(0, (int)$m[1], $in));
            }
        }
        $said = ['Minutes in half an hour?' => 60 / 2, 'Minutes in a quarter of an hour?' => 60 / 4, 'Minutes in an hour and a half?' => 60 + 60 / 2];
        if (isset($said[$prompt])) {
            return (string)$said[$prompt];
        }
        return (string)$this->value($prompt);
    }

    /** Whether "$sum" with $n in place of its "?" comes to $total (a division that leaves a remainder does not). */
    private function fits(string $sum, int $n, int $total): bool
    {
        $filled = str_replace('?', (string)$n, $sum);
        if (preg_match('/^(\d+) ÷ (\d+)$/u', $filled, $m) === 1) {
            return (int)$m[2] > 0 && (int)$m[1] % (int)$m[2] === 0 && intdiv((int)$m[1], (int)$m[2]) === $total;
        }
        return $this->value($filled) === $total;
    }

    public function testEveryLevelHasAUnitALessonAndProblemsWithTheRightAnswer(): void
    {
        $this->assertCount(34, ThirdGradeSkills::SKILLS);
        $this->assertSame(array_keys(ThirdGradeSkills::SKILLS), array_keys(ThirdGradeLessons::LESSONS), 'a lesson for every level, in the same order');
        $this->assertSame('lightning3', AlgebraCourses::of('g3_times_7'));
        $unitOrder = [];
        foreach (ThirdGradeSkills::SKILLS as $key => $skill) {
            $this->assertStringStartsWith(ThirdGradeSkills::PREFIX, $key);
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraSkills::isSkill($key) || FirstGradeSkills::isSkill($key) || SecondGradeSkills::isSkill($key) || PuzzleGameSkills::isSkill($key), $key);
            $this->assertArrayHasKey($skill['unit'], ThirdGradeSkills::UNITS);
            $unitOrder[] = $skill['unit'];
            $different = [];
            for ($i = 0; $i < self::TRIES; $i++) {
                $problem = ThirdGradeSkills::problem($key);
                $different[$problem['prompt']] = true;
                $this->assertSame($this->workedOut($problem['prompt']), $problem['answer'], $problem['prompt']);
                $this->assertTrue(LightningSkills::isRight($problem, $problem['typed']), $problem['prompt']);
                $this->assertSame($key === 'g3_fraction_bigger', isset($problem['input']), 'only the fraction level needs the "/" key');
                if ($key !== 'g3_fraction_bigger') {
                    $this->assertMatchesRegularExpression('/^\d{1,5}$/', $problem['answer'], $problem['prompt']);
                }
                $this->assertNotFalse(@iconv('UTF-8', 'windows-1252', str_replace('−', '-', $problem['prompt'])), $problem['prompt']);
            }
            $this->assertGreaterThanOrEqual(ThirdGradeSkills::ROUND, count($different), "$key has too few different problems for a round");
            $this->assertCount(8, array_unique(array_column(AlgebraCourses::dealRound($key), 'prompt')), $key);
        }
        $this->assertSame(array_keys(ThirdGradeSkills::UNITS), array_values(array_unique($unitOrder)));
        $this->assertSame(count(ThirdGradeSkills::UNITS), count(array_filter($unitOrder, static fn($u, $i) => $i === 0 || $unitOrder[$i - 1] !== $u, ARRAY_FILTER_USE_BOTH)));
    }

    public function testATableLevelAsksOnlyItsOwnTableUpToTenTimesTen(): void
    {
        foreach ([2, 3, 4, 5, 6, 7, 8, 9, 10] as $table) {
            for ($i = 0; $i < 60; $i++) {
                $this->assertSame(1, preg_match('/^(\d+) × (\d+)$/u', ThirdGradeSkills::problem('g3_times_' . $table)['prompt'], $m));
                $this->assertContains((string)$table, [$m[1], $m[2]]);
                $this->assertLessThanOrEqual(10, max((int)$m[1], (int)$m[2]));
                $this->assertGreaterThanOrEqual(1, min((int)$m[1], (int)$m[2]));
            }
        }
        for ($i = 0; $i < self::TRIES; $i++) {
            foreach (['g3_times_all', 'g3_squares', 'g3_times_easy_mix'] as $key) {
                preg_match('/^(\d+) × (\d+)$/u', ThirdGradeSkills::problem($key)['prompt'], $m);
                $this->assertLessThanOrEqual(10, max((int)$m[1], (int)$m[2]), $key);
            }
            foreach (['g3_divide_easy', 'g3_divide_3_4', 'g3_divide_hard'] as $key) {
                $p = ThirdGradeSkills::problem($key);
                $this->assertLessThanOrEqual(10, (int)$p['answer'], $p['prompt']);
            }
            // Regrouping only where it is meant to be.
            foreach (['g3_add_easy' => false, 'g3_add_regroup' => true] as $key => $carry) {
                preg_match('/^(\d+) \+ (\d+)$/', ThirdGradeSkills::problem($key)['prompt'], $m);
                $carries = ($m[1] % 10 + $m[2] % 10 > 9) || (intdiv((int)$m[1], 10) % 10 + intdiv((int)$m[2], 10) % 10 + (int)($m[1] % 10 + $m[2] % 10 > 9) > 9);
                $this->assertSame($carry, $carries, "$m[1] + $m[2]");
                $this->assertLessThan(1000, $m[1] + $m[2]);
            }
            foreach (['g3_sub_easy' => false, 'g3_sub_regroup' => true] as $key => $borrow) {
                preg_match('/^(\d+) − (\d+)$/u', ThirdGradeSkills::problem($key)['prompt'], $m);
                $this->assertSame($borrow, ($m[1] % 10 < $m[2] % 10) || (intdiv((int)$m[1], 10) % 10 < intdiv((int)$m[2], 10) % 10), "$m[1] − $m[2]");
            }
        }
    }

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

    public function testARoundIsEightProblemsAndAWrongAnswerAddsTenSeconds(): void
    {
        $this->assertSame([8, 10000, false], [AlgebraCourses::roundLength('lightning3'), AlgebraCourses::penaltyMs('lightning3'), AlgebraCourses::allOpen('lightning3')]);
        $store = [];
        $this->assertCount(8, LightningManagement::startRound($this->eve, ['g3_add_round'], $store, 1000.0)['problems']);
        $result = $this->play($this->eve, 'g3_add_round', 40.0, 2);
        $this->assertSame([60000, 2, true], [$result['time_ms'], $result['wrong'], $result['saved']]);
        // The fraction level's answers are fractions, typed with the full keyboard.
        $round = LightningManagement::startRound(null, ['g3_fraction_bigger'], $store, 1000.0);
        $this->assertSame('fraction', $round['problems'][0]['input']);

        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([1, 34, 0, 8, 0], [$counts['lightning3_levels'], $counts['lightning3_levels_of'], $counts['lightning3_unit_tables'], $counts['lightning3_unit_tables_of'], $counts['lightning_rounds']]);
        $this->assertArrayHasKey('lightning3_first', TrophyManagement::wonBy($this->eve->id));

        $map = AlgebraUI::gameHtml('/eve', $this->eve->id, 0, 'lightning3');
        $this->assertStringContainsString('<h1>Third Grade Lightning</h1>', $map);
        $this->assertStringContainsString('Level 2 of 34', $map);
        $this->assertStringContainsString('Each level is 8 problems against the clock.', $map);
        $this->assertStringContainsString('Unit 3: Times tables: the rest', $map);
        $this->assertStringContainsString('href="/eve/lightning/game/">Go on to the Lightning Skills Game</a>', $map);
        $level = AlgebraUI::gameHtml('/eve', $this->eve->id, 2, 'lightning3');
        $this->assertStringContainsString('data-penalty="10"', $level);
        $this->assertStringContainsString('8 problems, as fast as you can. Every wrong answer adds 10 seconds.', $level);
        $this->assertStringContainsString('That includes 2 wrong answers: +20 seconds.', AlgebraUI::resultHtml('/eve', $result, $this->eve->id));

        $this->assertSame(['page' => 'lightning3'], SiteResolver::parseSitePath('lightning3/'));
        $this->assertSame('/eve/lightning3/learn/?skill=g3_times_7', SiteResolver::algebraLearnUrl('/eve', 'g3_times_7'));
        $this->assertTrue(Slugger::isReserved('lightning3'));
        foreach (array_keys(ThirdGradeSkills::SKILLS) as $key) {
            $this->assertStringStartsWith('%PDF-', LightningWorksheet::pdf($key, 12, true), $key);
            foreach (ThirdGradeSkills::problems($key, 20) as $problem) {
                [$printed, $answerLine] = LightningWorksheet::algebraPrinted($problem['prompt']);
                $this->assertSame(!str_contains($printed, '____'), $answerLine, $problem['prompt']);
                $this->assertDoesNotMatchRegularExpression('/[^A-Za-z0-9]\?/u', $printed, $problem['prompt']);
            }
        }

        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertSame('lightning3', SiteUI::lightningCourseFor($user($this->eve)));
        $this->assertNull(SiteUI::lightningCourseFor($user($this->dean)));
        $html = SiteUI::welcomeHtml($user($this->eve), '/eve');
        $this->assertStringContainsString('href="/eve/lightning3/"', $html);
        $this->assertStringContainsString('<span>1 of 34 levels done</span>', $html);
        $this->assertSame(1, substr_count(SiteUI::leaderboardTabsHtml('/eve', 'lightning3'), 'Lightning Levels'));
    }
}
