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

    /** Does left × right (or left ÷ right) really come to answer? Worked out here, not by the generator. */
    private function assertSumIsRight(string $prompt, string $answer): void
    {
        $this->assertSame(1, preg_match('/^([\d,.]+) (×|÷) ([\d,.]+)$/u', $prompt, $m), "'$prompt' is not a sum");
        [$a, $aPlaces] = $this->scaled($m[1]);
        [$b, $bPlaces] = $this->scaled($m[3]);
        [$c, $cPlaces] = $this->scaled($answer);
        if ($m[2] === '×') {             // a × b = c
            $this->assertSame($a * $b * 10 ** $cPlaces, $c * 10 ** ($aPlaces + $bPlaces), "$prompt = $answer");
        } else {                         // c × b = a
            $this->assertSame($c * $b * 10 ** $aPlaces, $a * 10 ** ($cPlaces + $bPlaces), "$prompt = $answer");
        }
    }

    public function testEverySkillIsDescribedAndHasALesson(): void
    {
        $this->assertGreaterThanOrEqual(12, count(LightningSkills::SKILLS));
        foreach (LightningSkills::SKILLS as $key => $skill) {
            $this->assertMatchesRegularExpression('/^[a-z0-9_]+$/', $key);
            $this->assertNotSame('', $skill['title']);
            $this->assertNotSame('', $skill['trick']);
            $this->assertContains($skill['type'], ['number', 'pick']);
            if ($skill['type'] === 'pick') {
                $this->assertGreaterThan(1, $skill['divisor']);
            }
            $lesson = LightningLessons::lessonFor($key);
            $this->assertNotNull($lesson, "$key has no lesson");
            $this->assertGreaterThanOrEqual(2, count($lesson['examples']));
            $this->assertNotSame([], $lesson['tip']['lines']);
            $this->assertNotSame('', $lesson['why']);
        }
        $this->assertSame([], array_diff(array_keys(LightningLessons::LESSONS), array_keys(LightningSkills::SKILLS)), 'a lesson for a skill that is not there');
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
                // A grid: six different numbers, two to four of them divisible, and the answer says which.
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
                $this->assertGreaterThanOrEqual(2, count($right));
                $this->assertLessThanOrEqual(4, count($right));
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
        }
    }

    public function testTheWrongNumbersInAGridAreNearMisses(): void
    {
        $evenButNotBy4 = $by3NotBy9 = $oddBy3 = $evenNotBy3 = 0;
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
        }
        foreach ([$evenButNotBy4, $by3NotBy9, $oddBy3, $evenNotBy3] as $count) {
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
                  '' => '', '.' => '', '12a' => '', '1.2.3' => '', '-5' => ''] as $typed => $means) {
            $this->assertSame($means, LightningSkills::normalizeNumber((string)$typed), "'$typed'");
        }
        $this->assertSame('1,3', LightningSkills::normalizePick('3,1,1,9,0'));
        $this->assertSame('', LightningSkills::normalizePick('nothing'));

        $sum = ['type' => 'number', 'prompt' => '26 ÷ 100', 'answer' => '0.26'];
        $this->assertTrue(LightningSkills::isRight($sum, '.26'));
        $this->assertFalse(LightningSkills::isRight($sum, '2.6'));
        $this->assertFalse(LightningSkills::isRight($sum, ''));
        $grid = ['type' => 'pick', 'answer' => '2,5'];
        $this->assertTrue(LightningSkills::isRight($grid, '5,2'));
        $this->assertFalse(LightningSkills::isRight($grid, '2'));
        $this->assertFalse(LightningSkills::isRight($grid, '2,5,6'));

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
