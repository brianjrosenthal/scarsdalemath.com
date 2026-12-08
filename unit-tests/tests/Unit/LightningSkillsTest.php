<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** Lightning arithmetic: the skills, the problems made for them, and reading answers (LightningSkills). */
final class LightningSkillsTest extends TestCase
{
    protected function setUp(): void
    {
        // The same "dice" every run, so a failure can be found again.
        mt_srand(20261205);
        LightningSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        LightningSkills::useRandom(null);
    }

    /** "2,600.5" -> [26005, 1]: the digits, and how many of them come after the point. */
    private function scaled(string $number): array
    {
        $plain = str_replace(',', '', $number);
        $this->assertMatchesRegularExpression('/^\d+(\.\d+)?$/', $plain, "'$number' is not a number");
        $parts = explode('.', $plain);
        return [(int)($parts[0] . ($parts[1] ?? '')), strlen($parts[1] ?? '')];
    }

    /**
     * Is $answer really the answer to $prompt? Worked out here, not by the
     * generator. Knows every way a problem is written: "a × b", "a ÷ b",
     * "a + b", "a − b", "n²", "p% of n", "Digit root of n", "Last digit of a × b".
     */
    private function assertSumIsRight(string $prompt, string $answer): void
    {
        if (preg_match('/^(\d+)²$/u', $prompt, $m) === 1) {
            $this->assertSame((string)((int)$m[1] ** 2), $answer, "$prompt = $answer");
            return;
        }
        if (preg_match('/^(\d+) \+ \? = (\d+)$/', $prompt, $m) === 1) {                 // a + answer = b
            $this->assertSame((string)((int)$m[2] - (int)$m[1]), $answer, "$prompt, ? = $answer");
            return;
        }
        if (preg_match('/^(\d+)² − (\d+)²$/u', $prompt, $m) === 1) {
            $this->assertSame((string)((int)$m[1] ** 2 - (int)$m[2] ** 2), $answer, "$prompt = $answer");
            return;
        }
        if (preg_match('/^1 \+ 2 \+ 3 \+ … \+ (\d+)$/u', $prompt, $m) === 1) {
            $this->assertGreaterThan(4, (int)$m[1]);
            $this->assertSame((string)array_sum(range(1, (int)$m[1])), $answer, "$prompt = $answer");
            return;
        }
        if (preg_match('/^(\d+)% of ([\d,]+)$/', $prompt, $m) === 1) {
            $of = (int)str_replace(',', '', $m[2]);
            $this->assertSame(0, ((int)$m[1] * $of) % 100, "$prompt is not a whole number");
            $this->assertSame((int)$m[1] * $of, (int)$answer * 100, "$prompt = $answer");
            return;
        }
        if (preg_match('/^(\d+)\/(\d+) as a decimal$/', $prompt, $m) === 1) {      // n/d = answer
            [$c, $cPlaces] = $this->scaled($answer);
            $this->assertSame((int)$m[1] * 10 ** $cPlaces, $c * (int)$m[2], "$prompt = $answer");
            $this->assertLessThan((int)$m[2], (int)$m[1], 'a proper fraction');
            return;
        }
        if (preg_match('/^([\d.]+) as a fraction$/', $prompt, $m) === 1) {          // answer n/d = the decimal, in lowest terms
            $this->assertSame(1, preg_match('/^(\d+)\/(\d+)$/', $answer, $f), "'$answer' is not a fraction");
            [$c, $cPlaces] = $this->scaled($m[1]);
            $this->assertSame((int)$f[1] * 10 ** $cPlaces, $c * (int)$f[2], "$prompt = $answer");
            for ($k = 2; $k <= (int)$f[1]; $k++) {
                $this->assertFalse((int)$f[1] % $k === 0 && (int)$f[2] % $k === 0, "$answer is not in lowest terms");
            }
            return;
        }
        if (preg_match('/^Digit root of ([\d,]+)$/', $prompt, $m) === 1) {
            $sum = (int)str_replace(',', '', $m[1]);
            while ($sum > 9) {
                $sum = array_sum(str_split((string)$sum));
            }
            $this->assertSame((string)($sum === 9 ? 0 : $sum), $answer, "$prompt = $answer");
            return;
        }
        if (preg_match('/^Last digit of (\d+) (×|\+) (\d+)$/u', $prompt, $m) === 1) {
            $whole = (string)($m[2] === '×' ? (int)$m[1] * (int)$m[3] : (int)$m[1] + (int)$m[3]);
            $this->assertSame(substr($whole, -1), $answer, "$prompt = $answer");
            return;
        }
        $this->assertSame(1, preg_match('/^([\d,.]+) (×|÷|\+|−) ([\d,.]+)$/u', $prompt, $m), "'$prompt' is not a sum");
        [$a, $aPlaces] = $this->scaled($m[1]);
        [$b, $bPlaces] = $this->scaled($m[3]);
        [$c, $cPlaces] = $this->scaled($answer);
        if ($m[2] === '×') {             // a × b = c
            $this->assertSame($a * $b * 10 ** $cPlaces, $c * 10 ** ($aPlaces + $bPlaces), "$prompt = $answer");
        } elseif ($m[2] === '÷') {       // c × b = a
            $this->assertSame($c * $b * 10 ** $aPlaces, $a * 10 ** ($cPlaces + $bPlaces), "$prompt = $answer");
        } else {                         // whole numbers only
            $this->assertSame([0, 0, 0], [$aPlaces, $bPlaces, $cPlaces], "$prompt = $answer");
            $this->assertSame($m[2] === '+' ? $a + $b : $a - $b, $c, "$prompt = $answer");
        }
    }

    public function testEverySkillIsDescribedAndHasALesson(): void
    {
        $this->assertGreaterThanOrEqual(53, count(LightningSkills::SKILLS));
        foreach (LightningSkills::SKILLS as $key => $skill) {
            $this->assertMatchesRegularExpression('/^[a-z0-9_]+$/', $key);
            $this->assertNotSame('', $skill['title']);
            $this->assertNotSame('', $skill['trick']);
            $this->assertContains($skill['type'], ['number', 'pick']);
            $this->assertArrayHasKey($skill['category'], LightningSkills::CATEGORIES, "$key is in no category");
            $this->assertArrayHasKey($skill['level'], LightningSkills::LEVELS, "$key has no level");
            if ($skill['type'] === 'pick') {
                $this->assertGreaterThan(1, $skill['divisor']);
            }
            $lesson = LightningLessons::lessonFor($key);
            if (($skill['lesson'] ?? true) === false) {     // plain facts: nothing to teach
                $this->assertNull($lesson, "$key should have no lesson");
                $this->assertFalse(LightningLessons::hasLesson($key));
                continue;
            }
            $this->assertNotNull($lesson, "$key has no lesson");
            $this->assertGreaterThanOrEqual(2, count($lesson['examples']));
            $this->assertNotSame([], $lesson['tip']['lines']);
            $this->assertNotSame('', $lesson['why']);
        }
        $grouped = LightningSkills::byCategory();
        $this->assertSame(array_keys(LightningSkills::CATEGORIES), array_keys($grouped));
        $this->assertSame(count(LightningSkills::SKILLS), array_sum(array_map('count', $grouped)), 'every skill is listed once');
        $this->assertSame(['divisible_3', 'divisible_9', 'divisible_6', 'divisible_4', 'divisible_11', 'divisible_8', 'divisible_12', 'divisible_15'], array_keys($grouped['divisibility']));
        $this->assertSame([], array_diff(array_keys(LightningLessons::LESSONS), array_keys(LightningSkills::SKILLS)), 'a lesson for a skill that is not there');
    }

    public function testSkillsComeInLevelsAndCategoriesThatCanBeChosenWhole(): void
    {
        $groups = LightningSkills::groups();
        $this->assertSame(array_merge(['all', 'level_0', 'level_1', 'level_2'], array_keys(LightningSkills::CATEGORIES)), array_keys($groups));
        $this->assertSame(['all', 'level_0', 'level_1', 'level_2'], array_keys(array_filter($groups, static fn(array $g): bool => $g['board'])), 'only these have a leaderboard');
        $this->assertSame(count(LightningSkills::SKILLS), count($groups['level_0']['skills']) + count($groups['level_1']['skills']) + count($groups['level_2']['skills']), 'every skill is in one level');
        $this->assertSame(['add_facts', 'subtract_facts', 'make_10', 'add_9', 'subtract_9', 'make_100', 'times_tables', 'divide_facts', 'squares_12'], $groups['level_0']['skills']);
        $this->assertSame('Beginning', LightningSkills::label($groups['facts']['key']), 'the basic facts are Beginning, and that is the name they go by');
        $this->assertSame('level_0', LightningSkills::boardOf($groups['facts']['key']));
        $this->assertSame([], array_intersect($groups['level_1']['skills'], $groups['level_2']['skills']));
        $this->assertGreaterThanOrEqual(LightningSkills::ROUND_LENGTH, count($groups['level_1']['skills']));
        $this->assertGreaterThanOrEqual(LightningSkills::ROUND_LENGTH, count($groups['level_2']['skills']));
        $this->assertSame([], array_intersect(array_keys($groups), array_keys(LightningSkills::SKILLS)), 'a group id is never a skill key');
        $this->assertSame(LightningSkills::allKey(), $groups['all']['key']);

        $this->assertSame('Medium', LightningSkills::label($groups['level_1']['key']));
        $this->assertSame('Hard', LightningSkills::label($groups['level_2']['key']));

        // The game: every skill is a level, Beginning first, then Medium, then Hard.
        $game = LightningSkills::gameLevels();
        $this->assertCount(count(LightningSkills::SKILLS), $game);
        $this->assertSame(array_merge($groups['level_0']['skills'], $groups['level_1']['skills'], $groups['level_2']['skills']), $game);
        $this->assertSame(1, LightningSkills::gameLevelOf('add_facts'));
        $this->assertSame(count($game), LightningSkills::gameLevelOf($game[count($game) - 1]));
        $this->assertSame(0, LightningSkills::gameLevelOf('bogus'));
        $this->assertSame('All Divisibility Rules', LightningSkills::label($groups['divisibility']['key']));
        $this->assertSame('level_2', LightningSkills::boardOf($groups['level_2']['key']));
        $this->assertSame('all', LightningSkills::boardOf(LightningSkills::allKey()));
        $this->assertNull(LightningSkills::boardOf($groups['squaring']['key']), 'a category is practice');
        $this->assertNull(LightningSkills::boardOf('times_11'));
        $this->assertSame('squaring', LightningSkills::groupOf($groups['squaring']['key']));

        $this->assertSame(LightningSkills::selection($groups['level_1']['skills']), LightningSkills::chosen('level_1'));
        $this->assertSame(['square_5', 'times_11'], LightningSkills::chosen('times_11,square_5'));
        $this->assertSame([], LightningSkills::chosen(null));
    }

    public function testEveryProblemMadeHasTheRightAnswer(): void
    {
        foreach (LightningSkills::SKILLS as $key => $skill) {
            for ($i = 0; $i < 400; $i++) {
                $problem = LightningSkills::problem($key);
                $this->assertSame($key, $problem['skill']);
                $this->assertSame($skill['type'], $problem['type']);
                if ($skill['type'] === 'number') {
                    $this->assertSumIsRight($problem['prompt'], $problem['answer']);
                    $this->assertSame($problem['answer'], LightningSkills::normalizeNumber($problem['answer']), 'answers are kept in the agreed form');
                    $this->assertTrue(LightningSkills::isRight($problem, LightningSkills::formatNumber($problem['answer'])), 'with commas is right too');
                    continue;
                }
                // A grid: four different numbers, one to three of them divisible, and the answer says which.
                $this->assertCount(LightningSkills::GRID_SIZE, $problem['numbers']);
                $this->assertCount(LightningSkills::GRID_SIZE, array_unique($problem['numbers']));
                $right = [];
                foreach ($problem['numbers'] as $place => $n) {
                    $this->assertGreaterThanOrEqual(10, $n);
                    $this->assertSame(LightningSkills::formatNumber($n), $problem['choices'][$place]);
                    if ($n % $skill['divisor'] === 0) {
                        $right[] = $place + 1;
                    }
                }
                $this->assertSame(implode(',', $right), $problem['answer']);
                $this->assertSame(4, LightningSkills::GRID_SIZE);
                $this->assertGreaterThanOrEqual(1, count($right));
                $this->assertLessThanOrEqual(3, count($right));
                $this->assertStringContainsString((string)$skill['divisor'], $problem['prompt']);
            }
        }
    }

    public function testEachSkillMakesTheKindOfProblemItsTrickIsFor(): void
    {
        $shapes = [
            'times_10s' => static fn(int $a, int $b): bool => in_array($b, [10, 100, 1000], true) || ($a % 10 === 0 || $b % 10 === 0),
            'square_5' => static fn(int $a, int $b): bool => $a === $b && $a % 10 === 5 && $a >= 15,
            'even_times_5' => static fn(int $a, int $b): bool => $b === 5 && $a % 2 === 0,
            'tens_same_ones_10' => static fn(int $a, int $b): bool => intdiv($a, 10) === intdiv($b, 10) && $a % 10 + $b % 10 === 10 && $a < 100,
            'times_11' => static fn(int $a, int $b): bool => $b === 11 && $a >= 12 && $a % 10 !== 0,
            'chunk_division' => static fn(int $a, int $b): bool => $b >= 2 && $b <= 9 && $a % $b === 0 && $a >= 100 && $a <= 999999,
            // Set 2
            'double_halve' => static fn(int $a, int $b): bool => $a % 2 === 0 && $b % 10 === 5,
            'times_9_99' => static fn(int $a, int $b): bool => in_array($a, [9, 99, 999], true) || in_array($b, [9, 99, 999], true),
            'times_15' => static fn(int $a, int $b): bool => $b === 15,
            'times_12' => static fn(int $a, int $b): bool => $a === 12,
            'ones_same_tens_10' => static fn(int $a, int $b): bool => $a % 10 === $b % 10 && intdiv($a, 10) + intdiv($b, 10) === 10 && $a < 100 && $b < 100,
            'middle_number' => static fn(int $a, int $b): bool => $b > $a && ($b - $a) % 2 === 0 && $b - $a <= 10 && intdiv($a + $b, 2) % 5 === 0,
            'near_100' => static fn(int $a, int $b): bool => $a !== $b && abs($a - 100) <= 12 && abs($b - 100) <= 12
                && ($a - 100) * ($b - 100) > 0 && ($a - 100) * ($b - 100) < 100,
            'teens' => static fn(int $a, int $b): bool => $a >= 12 && $a <= 19 && $b >= 12 && $b <= 19,
            'times_11_3digit' => static fn(int $a, int $b): bool => $b === 11 && $a >= 100 && $a <= 999,
        ];
        foreach ($shapes as $key => $fits) {
            for ($i = 0; $i < 300; $i++) {
                $prompt = LightningSkills::problem($key)['prompt'];
                [$a, , $b] = explode(' ', str_replace(',', '', $prompt));
                $this->assertTrue($fits((int)$a, (int)$b), "$key made '$prompt'");
            }
        }
        for ($i = 0; $i < 300; $i++) {
            $this->assertMatchesRegularExpression('/^[\d,]+\.\d{1,3} × 10{1,3}$/u', LightningSkills::problem('decimal_times_10s')['prompt']);
            $this->assertMatchesRegularExpression('/^[\d,]+(\.\d)? ÷ 10{1,3}$/u', LightningSkills::problem('divide_10s')['prompt']);

            // Level 0: every number in a fact is 1 to 12.
            foreach (['add_facts' => '/^(\d+) \+ (\d+)$/', 'times_tables' => '/^(\d+) × (\d+)$/u'] as $key => $shape) {
                $this->assertSame(1, preg_match($shape, LightningSkills::problem($key)['prompt'], $m));
                $this->assertTrue(min((int)$m[1], (int)$m[2]) >= 1 && max((int)$m[1], (int)$m[2]) <= 12, "$key made '$m[0]'");
            }
            foreach (['subtract_facts' => '/^\d+ − (\d+)$/u', 'divide_facts' => '/^\d+ ÷ (\d+)$/u', 'squares_12' => '/^(\d+)²$/u'] as $key => $shape) {
                $problem = LightningSkills::problem($key);
                $this->assertSame(1, preg_match($shape, $problem['prompt'], $m));
                $this->assertTrue((int)$m[1] >= 1 && (int)$m[1] <= 12, "$key made '$m[0]'");
                if ($key !== 'squares_12') {
                    $this->assertTrue((int)$problem['answer'] >= 1 && (int)$problem['answer'] <= 12, "$key made '$m[0]'");
                }
            }

            $this->assertMatchesRegularExpression('/^([2-9]|1\d|20)²$/u', LightningSkills::problem('squares_20')['prompt']);

            // Set 2: the ones that are not "a × b".
            $prompt = LightningSkills::problem('round_fix')['prompt'];
            $this->assertSame(1, preg_match('/^([\d,]+) (\+|−) ([\d,]+)$/u', $prompt, $m), $prompt);
            $nearRound = static function (string $n): bool {
                $n = (int)str_replace(',', '', $n);
                $step = $n < 100 ? 10 : ($n < 1000 ? 100 : 1000);
                return $n % $step >= $step - 5;
            };
            $this->assertTrue($nearRound($m[1]) || $nearRound($m[3]), "round_fix made '$prompt'");

            $this->assertMatchesRegularExpression('/^(100|1,000|10,000|100,000) − [\d,]+$/u', LightningSkills::problem('subtract_1000')['prompt']);
            $this->assertMatchesRegularExpression('/^[\d,]+ (×|÷) (4|8)$/u', LightningSkills::problem('times_4_8')['prompt']);
            $this->assertMatchesRegularExpression('/^[\d,]+ (×|÷) (25|50)$/u', LightningSkills::problem('times_25_50')['prompt']);
            $this->assertMatchesRegularExpression('/^(100|1[01]\d|[3-9]\d)²$/u', LightningSkills::problem('squares_near_100')['prompt']);
            $this->assertSame(1, preg_match('/^(\d+)²$/u', LightningSkills::problem('squares_near_50')['prompt'], $m));
            $this->assertTrue((int)$m[1] !== 50 && abs((int)$m[1] - 50) <= 14, $m[0]);
            $this->assertSame(1, preg_match('/^(\d+)²$/u', LightningSkills::problem('next_square')['prompt'], $m));
            $this->assertContains((int)$m[1] % 10, [1, 9, 4, 6], $m[0]);
            $this->assertGreaterThanOrEqual(11, (int)$m[1]);
            $this->assertMatchesRegularExpression('/^Digit root of [\d,]+$/', LightningSkills::problem('digit_root')['prompt']);
            $this->assertMatchesRegularExpression('/^Last digit of \d+ (×|\+) \d+$/u', LightningSkills::problem('last_digit')['prompt']);
            $this->assertMatchesRegularExpression('/^\d+% of (50|25|75|20)$/', LightningSkills::problem('percent_swap')['prompt']);
            $this->assertMatchesRegularExpression('/^(1|5|10|11|15|20|30|40|60|70)% of [\d,]+$/', LightningSkills::problem('percent_10')['prompt']);
        }
    }

    public function testTheWrongNumbersInAGridAreNearMisses(): void
    {
        $evenButNotBy4 = $by3NotBy9 = $oddBy3 = $evenNotBy3 = 0;
        $by4NotBy8 = $by3NotBy12 = $by4NotBy12 = $by5NotBy15 = $by3NotBy15 = 0;
        for ($i = 0; $i < 300; $i++) {
            foreach (LightningSkills::problem('divisible_4')['numbers'] as $n) {
                $evenButNotBy4 += (int)($n % 2 === 0 && $n % 4 !== 0);
            }
            foreach (LightningSkills::problem('divisible_9')['numbers'] as $n) {
                $by3NotBy9 += (int)($n % 3 === 0 && $n % 9 !== 0);
            }
            foreach (LightningSkills::problem('divisible_6')['numbers'] as $n) {
                $oddBy3 += (int)($n % 3 === 0 && $n % 2 === 1);
                $evenNotBy3 += (int)($n % 2 === 0 && $n % 3 !== 0);
            }
            foreach (LightningSkills::problem('divisible_8')['numbers'] as $n) {
                $by4NotBy8 += (int)($n % 4 === 0 && $n % 8 !== 0);
            }
            foreach (LightningSkills::problem('divisible_12')['numbers'] as $n) {
                $by3NotBy12 += (int)($n % 3 === 0 && $n % 12 !== 0);
                $by4NotBy12 += (int)($n % 4 === 0 && $n % 12 !== 0);
            }
            foreach (LightningSkills::problem('divisible_15')['numbers'] as $n) {
                $by5NotBy15 += (int)($n % 5 === 0 && $n % 15 !== 0);
                $by3NotBy15 += (int)($n % 3 === 0 && $n % 15 !== 0);
            }
        }
        foreach ([$evenButNotBy4, $by3NotBy9, $oddBy3, $evenNotBy3, $by4NotBy8, $by3NotBy12, $by4NotBy12, $by5NotBy15, $by3NotBy15] as $count) {
            $this->assertGreaterThan(200, $count);
        }
    }

    public function testARoundIsTenProblemsSpreadOverTheSkillsPicked(): void
    {
        $one = LightningSkills::dealRound(['times_11']);
        $this->assertCount(LightningSkills::ROUND_LENGTH, $one);
        $this->assertSame(['times_11'], array_values(array_unique(array_column($one, 'skill'))));
        $this->assertCount(10, array_unique(array_column($one, 'prompt')), 'no problem twice');

        $three = array_count_values(array_column(LightningSkills::dealRound(['times_11', 'square_5', 'divisible_3']), 'skill'));
        ksort($three);
        $this->assertSame(['divisible_3', 'square_5', 'times_11'], array_keys($three));
        $counts = array_values($three);
        sort($counts);
        $this->assertSame([3, 3, 4], $counts);

        $all = array_column(LightningSkills::dealRound(array_keys(LightningSkills::SKILLS)), 'skill');
        $this->assertCount(10, array_unique($all), 'with more skills than problems, each problem is a different skill');

        $this->expectException(InvalidArgumentException::class);
        LightningSkills::dealRound(['not_a_skill']);
    }

    public function testASetOfSkillsIsTheSameWhateverOrderItWasTickedIn(): void
    {
        $this->assertSame(['square_5', 'times_11'], LightningSkills::selection(['times_11', 'nonsense', 'square_5', 'times_11', ['x']]));
        $this->assertSame(['square_5', 'times_11'], LightningSkills::selection(' times_11 ,square_5'));
        $this->assertSame([], LightningSkills::selection(null));
        $this->assertSame('square_5,times_11', LightningSkills::setKey(['times_11', 'square_5']));
        $this->assertSame(count(LightningSkills::SKILLS), count(explode(',', LightningSkills::allKey())));

        $this->assertSame('All skills', LightningSkills::label(LightningSkills::allKey()));
        $this->assertSame('Multiply by 11', LightningSkills::label('times_11'));
        $this->assertSame('Mix: Squaring numbers that end in 5 + Multiply by 11', LightningSkills::label('square_5,times_11'));
        $this->assertSame('Mix of 4 skills', LightningSkills::label('divisible_3,divisible_4,square_5,times_11'));
        $this->assertSame('Mix of 2 skills', LightningSkills::label('retired_skill,times_11'), 'a skill that has since been taken away still counts');
        $this->assertSame('Skills no longer here', LightningSkills::label('retired_skill'));
    }

    public function testAnswersAreReadForgivingly(): void
    {
        foreach (['4,700' => '4700', ' 04700.0 ' => '4700', '.5' => '0.5', '0.50' => '0.5', '0' => '0', '000' => '0', '0.035' => '0.035', '7.' => '7',
                  '' => '', '.' => '', '12a' => '', '1.2.3' => '', '-5' => '-5', '−5' => '-5', '-0' => '0', '5-' => '', '-' => ''] as $typed => $means) {
            $this->assertSame($means, LightningSkills::normalizeNumber((string)$typed), "'$typed'");
        }
        foreach (['3/4' => '3/4', ' 3 / 4 ' => '3/4', '03/04' => '3/4', '6/8' => '3/4', '75/100' => '3/4', '32/100' => '8/25', '0/5' => '0/1', '3/0' => '', '3/' => '', '/4' => '', '3/4/5' => '', '1.5/2' => ''] as $typed => $means) {
            $this->assertSame($means, LightningSkills::normalizeNumber((string)$typed), "'$typed'");
        }
        $asFraction = ['type' => 'number', 'prompt' => '0.75 as a fraction', 'answer' => '3/4'];
        $this->assertTrue(LightningSkills::isRight($asFraction, '3 / 4'));
        $this->assertTrue(LightningSkills::isRight($asFraction, '6/8'), 'an unsimplified fraction is right too');
        $this->assertTrue(LightningSkills::isRight($asFraction, '75/100'));
        $this->assertFalse(LightningSkills::isRight($asFraction, '7/8'));
        $this->assertFalse(LightningSkills::isRight($asFraction, '0.75'));
        $this->assertSame('fraction', LightningSkills::problem('decimal_to_fraction')['input']);
        $this->assertArrayNotHasKey('input', LightningSkills::problem('fraction_to_decimal'));
        $this->assertSame('1,3', LightningSkills::normalizePick('3,1,1,9,0'));
        $this->assertSame('', LightningSkills::normalizePick('nothing'));

        $sum = ['type' => 'number', 'prompt' => '26 ÷ 100', 'answer' => '0.26'];
        $this->assertTrue(LightningSkills::isRight($sum, '.26'));
        $this->assertFalse(LightningSkills::isRight($sum, '2.6'));
        $this->assertFalse(LightningSkills::isRight($sum, ''));
        $grid = ['type' => 'pick', 'answer' => '2,4'];
        $this->assertTrue(LightningSkills::isRight($grid, '4,2'));
        $this->assertFalse(LightningSkills::isRight($grid, '2'));
        $this->assertFalse(LightningSkills::isRight($grid, '2,3,4'));

        $this->assertSame('0.035', LightningSkills::decimalString(35, 3));
        $this->assertSame('4700', LightningSkills::decimalString(47, -2));
        $this->assertSame('47', LightningSkills::decimalString(4700, 2));
        $this->assertSame('2,600.5', LightningSkills::formatNumber('2600.5'));
    }

    public function testAWorksheetIsARealPdfForEverySkill(): void
    {
        foreach (array_keys(LightningSkills::SKILLS) as $key) {
            $pdf = LightningWorksheet::pdf($key, 24, true);
            $this->assertStringStartsWith('%PDF-', $pdf);
            $this->assertGreaterThan(1500, strlen($pdf));
        }
        $this->assertStringStartsWith('%PDF-', LightningWorksheet::pdf('times_11', 100000, false), 'a silly count is brought back within bounds');

        $numbers = LightningSkills::divisibilityNumbers('divisible_6', 24);
        $this->assertCount(24, $numbers);
        $this->assertCount(12, array_filter($numbers, static fn(array $n): bool => $n['divisible']));
        foreach ($numbers as $n) {
            $this->assertSame($n['number'] % 6 === 0, $n['divisible']);
        }
        $this->assertCount(24, LightningSkills::problems('square_5', 24), 'a skill with few possible problems repeats some');
    }
}
