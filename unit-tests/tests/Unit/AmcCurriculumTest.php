<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * The Puzzle Game's curricula by grade, and its AMC 8–10 curriculum: the
 * levels and their problems (AmcSkills, AmcLessons), stages and skipping
 * ahead, mixed sets with five choices, and who may open which curriculum.
 */
final class AmcCurriculumTest extends TestCase
{
    private const TRIES = 250;

    private UserContext $admin;
    private UserContext $eve;       // 8th grade
    private UserContext $dean;      // 4th grade

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        $this->admin = test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        pdo()->exec('UPDATE users SET grade = 8 WHERE id = ' . $this->eve->id);
        mt_srand(20261210);
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
        UserContext::set($this->admin);
    }

    /** @return array<int,array> TRIES problems of a level */
    private function many(string $name): array
    {
        $puzzles = [];
        for ($i = 0; $i < self::TRIES; $i++) {
            $puzzles[] = PuzzleGameSkills::puzzle('amc_' . $name);
        }
        return $puzzles;
    }

    public function testACurriculumGoesWithAGradeAndEveryLevelHasProblemsAndALesson(): void
    {
        foreach ([0 => 'g4', 4 => 'g4', 5 => 'g4', 6 => 'g4', 7 => 'amc', 8 => 'amc', 9 => 'amc', 10 => 'amc', 99 => 'g4'] as $grade => $curriculum) {
            $this->assertSame($curriculum, PuzzleGameSkills::curriculumForGrade($grade), "grade $grade");
        }
        $this->assertSame('g4', PuzzleGameSkills::curriculumOf('pz_venn'));
        $this->assertSame('amc', PuzzleGameSkills::curriculumOf('amc_divisors'));
        $this->assertNull(PuzzleGameSkills::curriculumOf('times_11'));
        $this->assertSame(array_keys(PuzzleGameSkills::SKILLS), PuzzleGameSkills::levels());
        $this->assertSame(array_keys(AmcSkills::SKILLS), PuzzleGameSkills::levels('amc'));
        $this->assertSame([1, 15, 2], [PuzzleGameSkills::levelOf('amc_compute'), PuzzleGameSkills::levelOf('amc_percent_change'), PuzzleGameSkills::levelOf('pz_decimals')]);

        // Stages in order, each ending with its one mixed set; a lesson for every other level, in the same order.
        // (The multi-skill levels, AmcMixedPuzzles, are three stages of their own after Stage 3, where the AMC 8 part
        // ends: stages 6, 7 and 8, with no mixed set and no lessons. They are checked in AmcMixedTest.)
        $stages = array_column(AmcSkills::SKILLS, 'stage');
        $this->assertSame([1, 2, 3, 6, 7, 8, 4, 5], array_keys(AmcSkills::STAGES));
        $this->assertSame(array_keys(AmcSkills::STAGES), array_values(array_unique($stages)), 'the levels are stage by stage, in the order of STAGES');
        $runs = 1;
        for ($i = 1; $i < count($stages); $i++) {
            $runs += (int)($stages[$i] !== $stages[$i - 1]);
        }
        $this->assertSame(count(AmcSkills::STAGES), $runs, 'and no stage is in two pieces');
        foreach (array_keys(AmcSkills::STAGES) as $stage) {
            $inStage = array_keys(array_filter(AmcSkills::SKILLS, static fn(array $s): bool => $s['stage'] === $stage));
            if (in_array($stage, AmcSkills::MULTI_SKILL_STAGES, true)) {
                $this->assertNull(AmcSkills::mixedSetOf($stage));
                continue;
            }
            $this->assertSame(end($inStage), AmcSkills::mixedSetOf($stage));
            $this->assertCount(1, array_filter($inStage, static fn(string $k): bool => !empty(AmcSkills::SKILLS[$k]['mixed'])));
        }
        $this->assertSame(array_keys(array_filter(AmcSkills::SKILLS, static fn(array $s): bool => empty($s['mixed']) && !in_array($s['stage'], AmcSkills::MULTI_SKILL_STAGES, true))), array_keys(AmcLessons::LESSONS));

        foreach (AmcSkills::SKILLS as $key => $skill) {
            $this->assertStringStartsWith(AmcSkills::PREFIX, $key);
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraSkills::isSkill($key) || isset(PuzzleGameSkills::SKILLS[$key]));
            $this->assertArrayHasKey($skill['cat'], AmcSkills::CATEGORIES);
            $this->assertNotSame('', $skill['trick']);
            $prompts = [];
            foreach ($this->many(substr($key, 4)) as $puzzle) {
                $this->assertSame($key, $puzzle['skill']);
                $prompts[$puzzle['prompt']] = true;
                if (!empty($skill['mixed'])) {
                    // Five different answers in order of size, the right one among them, one try.
                    $this->assertCount(5, $puzzle['choices'], $puzzle['prompt']);
                    $this->assertCount(5, array_unique($puzzle['choices']), $puzzle['prompt']);
                    $this->assertMatchesRegularExpression('/^[A-E]$/', $puzzle['answer']);
                    $this->assertSame(1, $puzzle['tries']);
                    $this->assertTrue(PuzzleGameSkills::isRight($puzzle, strtolower($puzzle['answer'])));
                    $this->assertFalse(PuzzleGameSkills::isRight($puzzle, $puzzle['answer'] === 'A' ? 'B' : 'A'));
                    $this->assertSame('', PuzzleGameSkills::read($puzzle, 'F'));
                    $this->assertSame('', PuzzleGameSkills::read($puzzle, '42'));
                    $this->assertSame(AmcSkills::SKILLS[$puzzle['from']]['stage'], $skill['stage'], 'drawn from its own stage');
                    $values = array_map(static function (string $c): float {
                        $c = str_replace(',', '', $c);
                        return str_contains($c, '/') ? (int)explode('/', $c)[0] / (int)explode('/', $c)[1] : (float)$c;
                    }, $puzzle['choices']);
                    $ordered = $values;
                    sort($ordered);
                    $this->assertSame($ordered, $values, $puzzle['prompt']);
                    continue;
                }
                $this->assertNotSame('', $puzzle['answer'], $puzzle['prompt']);
                $this->assertSame($puzzle['answer'], PuzzleGameSkills::normalize($puzzle['show']), $puzzle['prompt']);
                $this->assertTrue(PuzzleGameSkills::isRight($puzzle, $puzzle['show']), $puzzle['prompt']);
                $this->assertFalse(PuzzleGameSkills::isRight($puzzle, '987654321'), $puzzle['prompt']);
                $this->assertStringNotContainsString('-', $puzzle['answer'], $puzzle['prompt']);
            }
            // A level made by a pattern has plenty of different problems; a bank has its questions, at least 12.
            if (!empty($skill['bank'])) {
                $this->assertGreaterThanOrEqual(12, count(AmcBanks::BANKS[$key]), "$key");
                $this->assertSame(count(AmcBanks::BANKS[$key]), count(array_unique(array_column(AmcBanks::BANKS[$key], 0))), "$key has a question twice");
            } else {
                $this->assertGreaterThanOrEqual(25, count($prompts), "$key has enough different problems for a round");
            }
        }
    }

    public function testTheProblemsAreSolvedByTheirAnswers(): void
    {
        $checked = [];
        $check = function (string $level, string $pattern, callable $expected) use (&$checked): void {
            foreach ($this->many($level) as $puzzle) {
                if (preg_match($pattern, $puzzle['prompt'], $m) === 1) {
                    $numbers = array_map(static fn(string $s): int => (int)str_replace([',', '−'], ['', '-'], $s), array_slice($m, 1));
                    $this->assertSame((string)$expected(...$numbers), $puzzle['answer'], $puzzle['prompt']);
                    $checked[$level . $pattern] = true;
                }
            }
            $this->assertArrayHasKey($level . $pattern, $checked, "no $level problem matched $pattern");
        };
        $gcd = static function (int $a, int $b) use (&$gcd): int {
            return $b === 0 ? $a : $gcd($b, $a % $b);
        };
        $lcm = static fn(int $a, int $b): int => intdiv($a * $b, $gcd($a, $b));
        $fraction = static fn(int $n, int $d): string => intdiv($n, $gcd($n, $d)) . '/' . intdiv($d, $gcd($n, $d));
        $divisors = static fn(int $n): array => array_values(array_filter(range(1, $n), static fn(int $d): bool => $n % $d === 0));
        $choose = static function (int $n, int $k): int {
            $c = 1;
            for ($i = 1; $i <= $k; $i++) {
                $c = intdiv($c * ($n - $k + $i), $i);
            }
            return $c;
        };

        // Arithmetic.
        $check('compute', '/^([\d,]+) × (\d+) − ([\d,]+) × (\d+) = \?$/u', fn($a, $b, $c, $d) => $a * $b - $c * $d);
        $check('compute', '/^\((\d+) \+ (\d+)\)² − \((\d+) − (\d+)\)² = \?$/u', fn($a, $b, $c, $d) => ($a + $b) ** 2 - ($c - $d) ** 2);
        // Every clever computation is plain arithmetic underneath: work it out the long way.
        $kinds = [];
        foreach ($this->many('compute') as $puzzle) {
            $kinds[$puzzle['kind']] = true;
            $sum = str_replace([',', ' = ?', '×', '÷', '−'], ['', '', '*', '/', '-'], $puzzle['prompt']);
            if (preg_match('/^1 \+ 3 \+ 5 \+ 7 \+ … \+ (\d+)$/u', $sum, $m) === 1) {
                $value = array_sum(range(1, (int)$m[1], 2));
            } elseif (preg_match('/^1 - 2 \+ 3 - 4 \+ 5 - … - (\d+) \+ (\d+)$/u', $sum, $m) === 1) {
                $this->assertSame((int)$m[1] + 1, (int)$m[2]);
                $value = 0;
                for ($i = 1; $i <= (int)$m[2]; $i++) {
                    $value += $i % 2 === 1 ? $i : -$i;
                }
            } else {
                $sum = (string)preg_replace('/\(([^()]+)\)²/u', '(($1)**2)', $sum);
                $this->assertMatchesRegularExpression('/^[0-9+\-*\/() ]+$/', $sum, $puzzle['prompt']);
                $value = eval('return ' . $sum . ';');
            }
            $this->assertSame($puzzle['answer'], (string)$value, $puzzle['prompt']);
        }
        $this->assertCount(12, $kinds, 'twelve different shortcuts');
        // ... and a round goes through different ones before any comes round again.
        $seen = [];
        $inRound = [];
        for ($i = 0; $i < 10; $i++) {
            $inRound[] = PuzzleGameSkills::unseenPuzzle('amc_compute', $seen)['kind'];
        }
        $this->assertCount(10, array_unique($inRound));
        // The same holds for a level that does not name its kinds: the shape of the wording tells them apart.
        $this->assertSame(PuzzleGameSkills::shapeOf('Ava has 12 apples and 3/4 of a pie.'), PuzzleGameSkills::shapeOf('Ben has 1,250 apples and 5/8 of a pie.'));
        $this->assertNotSame(PuzzleGameSkills::shapeOf('Ava has 12 apples.'), PuzzleGameSkills::shapeOf('Ava has 12 pears.'));
        foreach (['amc_ratios', 'amc_percents', 'amc_gcd_lcm', 'pz_venn'] as $level) {
            $seen = [];
            $shapes = [];
            for ($i = 0; $i < 4; $i++) {
                $shapes[] = PuzzleGameSkills::shapeOf(PuzzleGameSkills::unseenPuzzle($level, $seen)['prompt']);
            }
            $this->assertCount(4, array_unique($shapes), "$level: four different kinds of problem before one repeats");
        }
        $check('fractions', '/^What number is (\d+)\/(\d+) of the way from (\d+) to (\d+)\?$/', fn($k, $d, $a, $b) => $a + intdiv($k * ($b - $a), $d));
        $check('fractions', '/spent 1\/(\d+) of their money on a book, then 1\/(\d+) of what was left on lunch\. Then \w+ had \$(\d+) left/', function ($a, $b, $left) {
            for ($start = 1; $start < 2000; $start++) {
                if ($start % $a === 0 && ($start - intdiv($start, $a)) % $b === 0 && ($start - intdiv($start, $a)) * ($b - 1) === $left * $b) {
                    return $start;
                }
            }
            return -1;
        });
        $check('fractions', '/^A tank is (\d+)\/(\d+) full\. After (\d+) gallons are added it is (\d+)\/(\d+) full/', function ($p, $q, $g, $r, $s) {
            $cap = intdiv($g * $q * $s, $r * $q - $p * $s);
            $this->assertSame($g * $q * $s, $cap * ($r * $q - $p * $s));
            return $cap;
        });
        $check('percents', '/^(\d+)% of a number is (\d+)\./', fn($p, $v) => intdiv($v * 100, $p));
        $check('ratios', '/is (\d+) : (\d+), and there are (\d+) marbles in all\. How many are blue/', fn($a, $b, $n) => intdiv($n, $a + $b) * $b);
        $check('ratios', '/ratio of boys to girls in a choir is (\d+) : (\d+)\. There are (\d+) more girls/', fn($a, $b, $d) => intdiv($d, $b - $a) * ($a + $b));
        $check('averages', '/average on (\d+) tests is (\d+)\. What score on the next test will raise the average to (\d+)\?$/', fn($n, $a, $t) => ($n + 1) * $t - $n * $a);
        $check('percent_change', '/goes up by (\d+)% and then down by (\d+)%/', function ($up, $down) {
            $this->assertSame(0, ((100 + $up) * (100 - $down)) % 100);
            return intdiv((100 + $up) * (100 - $down), 100);
        });
        $check('percent_change', '/grew from ([\d,]+) to ([\d,]+)\./', fn($a, $b) => intdiv(($b - $a) * 100, $a));
        $check('reverse_percents', '/^After a (\d+)% discount, a bike costs \$(\d+)\./', fn($off, $now) => intdiv($now * 100, 100 - $off));
        $check('rates', '/^(\d+) workers can build a wall in (\d+) days\. .+ would (\d+) workers take\?$/', fn($a, $d, $b) => intdiv($a * $d, $b));
        $check('changing_averages', '/^The average of (\d+) numbers is (\d+)\. When one of the numbers is removed, the average of the rest is (\d+)\./', fn($n, $before, $after) => $n * $before - ($n - 1) * $after);
        $check('changing_averages', '/the (\d+) boys averaged (\d+) on a test and the (\d+) girls averaged (\d+)\./', function ($b, $x, $g, $y) {
            $this->assertSame(0, ($b * $x + $g * $y) % ($b + $g));
            return intdiv($b * $x + $g * $y, $b + $g);
        });

        // Number theory.
        $isPrime = [PuzzleGameSkills::class, 'isPrime'];
        $check('prime_factors', '/^What is the sum of the different prime factors of ([\d,]+)\?$/', fn($n) => array_sum(array_filter($divisors($n), $isPrime)));
        $check('prime_factors', '/^What is the largest prime factor of ([\d,]+)\?$/', fn($n) => max(array_filter($divisors($n), $isPrime)));
        $check('prime_factors', '/^(\d+) is the product of two primes/', function ($n) use ($divisors, $isPrime) {
            $primes = array_values(array_filter($divisors($n), $isPrime));
            $this->assertCount(2, $primes);
            return array_sum($primes);
        });
        $check('divisors', '/^How many positive divisors does ([\d,]+) have\?$/', fn($n) => count($divisors($n)));
        $check('divisors', '/^How many of the positive divisors of ([\d,]+) are perfect squares\?$/', fn($n) => count(array_filter($divisors($n), fn($d) => (int)round(sqrt($d)) ** 2 === $d)));
        $check('divisors', '/^How many of the positive divisors of ([\d,]+) are odd\?$/', fn($n) => count(array_filter($divisors($n), fn($d) => $d % 2 === 1)));
        $check('divisors', '/smallest positive whole number that has exactly (\d+) positive divisors/', function ($k) use ($divisors) {
            for ($n = 1; count($divisors($n)) !== $k; $n++);
            return $n;
        });
        $check('gcd_lcm', '/One has (\d+) teeth and the other has (\d+)\./', fn($a, $b) => intdiv($lcm($a, $b), $a));
        $check('gcd_lcm', '/^A floor (\d+) feet by (\d+) feet/', fn($a, $b) => intdiv($a * $b, $gcd($a, $b) ** 2));
        $check('gcd_lcm', '/greatest common divisor of (\d+) and a least common multiple of (\d+)\. One of the numbers is (\d+)\./', fn($g, $l, $a) => intdiv($g * $l, $a));
        $power = static fn(string $s): int => (int)strtr($s, ['⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9']);
        $unit = static function (int $base, int $exp): int {
            $u = 1;
            for ($i = 0; $i < $exp; $i++) {
                $u = ($u * $base) % 10;
            }
            return $u;
        };
        $seenUnits = 0;
        foreach ($this->many('units_digits') as $puzzle) {
            if (preg_match('/^What is the units digit of (\d+)([⁰¹²³⁴⁵⁶⁷⁸⁹]+)(?: ([+×]) (\d+)([⁰¹²³⁴⁵⁶⁷⁸⁹]+))?\?$/u', $puzzle['prompt'], $m) !== 1) {
                $this->fail('unread: ' . $puzzle['prompt']);
            }
            $u = $unit((int)$m[1], $power($m[2]));
            if (isset($m[3])) {
                $v = $unit((int)$m[4], $power($m[5]));
                $u = ($m[3] === '+' ? $u + $v : $u * $v) % 10;
            }
            $this->assertSame((string)$u, $puzzle['answer'], $puzzle['prompt']);
            $seenUnits++;
        }
        $this->assertSame(self::TRIES, $seenUnits);
        $check('digits', '/add up to (\d+)\. Reversing its digits makes the number (\d+) larger/', function ($sum, $more) {
            $found = array_values(array_filter(range(10, 99), fn($n) => intdiv($n, 10) + $n % 10 === $sum && ($n % 10) * 10 + intdiv($n, 10) - $n === $more));
            $this->assertCount(1, $found);
            return $found[0];
        });
        $check('digits', '/^How many two-digit numbers are exactly (\d+) times the sum of their digits\?$/', fn($k) => count(array_filter(range(10, 99), fn($n) => $n === $k * (intdiv($n, 10) + $n % 10))));
        $check('consecutive', '/^What is the sum of all the whole numbers from (\d+) to (\d+)\?$/', fn($a, $b) => array_sum(range($a, $b)));
        $check('consecutive', '/^The sum of (\d+) consecutive odd numbers is (\d+)\./', fn($count, $sum) => intdiv($sum, $count) + $count - 1);

        // Algebra.
        $check('word_equations', '/^(\d+) times a number is (\d+) more than the number/', fn($m, $k) => intdiv($k, $m - 1));
        $check('backwards', '/spent half of their money, and then \$(\d+) more\. Now \w+ has \$(\d+)\./', fn($spent, $left) => 2 * ($left + $spent));
        $check('backwards', '/adds (\d+), multiplies the result by (\d+), then subtracts (\d+)\. The answer is (\d+)\./', fn($add, $times, $sub, $r) => intdiv($r + $sub, $times) - $add);
        $check('two_unknowns', '/cost \$(\d+) for students and \$(\d+) for adults\. (\d+) tickets were sold for \$(\d+) in all/', fn($p, $q, $n, $total) => intdiv($total - $p * $n, $q - $p));
        $check('two_unknowns', '/bicycles and tricycles: (\d+) of them in all, with (\d+) wheels/', fn($n, $wheels) => $wheels - 2 * $n);
        $check('ages_mixtures', '/^In (\d+) years \w+ will be twice as old as \w+ was (\d+) years ago/', fn($a, $b) => $a + 2 * $b);
        $check('ages_mixtures', '/^A mother is (\d+) times as old as her son\. In (\d+) years she will be (\d+) times as old/', function ($k, $y, $m) {
            $found = array_values(array_filter(range(1, 60), fn($s) => $k * $s + $y === $m * ($s + $y)));
            $this->assertCount(1, $found);
            return $found[0];
        });
        $check('ages_mixtures', '/^(\d+) liters of a (\d+)% salt solution are mixed with (\d+) liters of a (\d+)% salt solution/', function ($x, $p, $y, $q) {
            $this->assertSame(0, ($x * $p + $y * $q) % ($x + $y));
            return intdiv($x * $p + $y * $q, $x + $y);
        });
        $check('distance', '/at (\d+) miles per hour and returns by the same road at (\d+) miles per hour/', function ($out, $back) {
            $this->assertSame(0, (2 * $out * $back) % ($out + $back));
            return intdiv(2 * $out * $back, $out + $back);
        });
        $check('distance', '/in (\d+) minutes and \w+ in (\d+) minutes\. They start together/', function ($x, $y) {
            $this->assertSame(0, ($x * $y) % ($y - $x));
            return intdiv($x * $y, $y - $x);
        });
        $check('work', '/can paint a room in (\d+) hours and \w+ can paint it in (\d+) hours/', function ($x, $y) {
            $this->assertSame(0, ($x * $y) % ($x + $y));
            return intdiv($x * $y, $x + $y);
        });
        $check('sequences', '/the (\d+)\w\w term is (−?\d+) and the (\d+)\w\w term is (−?\d+)\. What is the (\d+)\w\w term\?$/u', function ($p, $P, $q, $Q, $n) {
            $step = intdiv($Q - $P, $q - $p);
            return $P + ($n - $p) * $step;
        });
        $check('sequences', '/^(\d+), (\d+), (\d+), … What is the sum of the first (\d+) terms/u', fn($a, $b, $c, $n) => array_sum(range($a, $a + ($n - 1) * ($b - $a), $b - $a)));
        $check('inequalities', '/^How many whole numbers n satisfy (\d+) < (\d+)n \+ (\d+) < (\d+)\?$/', fn($lo, $c, $d, $hi) => count(array_filter(range(-100, 300), fn($n) => $lo < $c * $n + $d && $c * $n + $d < $hi)));
        $check('inequalities', '/^How many whole numbers n satisfy (\d+)n \+ (\d+) < (\d+) < (\d+)n\?$/', fn($a, $b, $mid, $c) => count(array_filter(range(0, 300), fn($n) => $a * $n + $b < $mid && $mid < $c * $n)));
        $check('inequalities', '/largest whole number x for which (\d+)x \+ (\d+) < (\d+)\?$/', fn($a, $b, $c) => max(array_filter(range(0, 300), fn($x) => $a * $x + $b < $c)));

        // Geometry.
        $check('angles', '/^Two angles of a triangle are (\d+)° and (\d+)°/u', fn($a, $b) => $a + $b);
        $check('angles', '/in the ratio (\d+) : (\d+) : (\d+)\. How many degrees is the largest/', function ($x, $y, $z) {
            $this->assertSame(0, 180 % ($x + $y + $z));
            return intdiv(180 * max($x, $y, $z), $x + $y + $z);
        });
        $check('polygons', '/^Each interior angle of a regular polygon is (\d+)°/u', function ($angle) {
            $this->assertSame(0, 360 % (180 - $angle));
            return intdiv(360, 180 - $angle);
        });
        $check('polygons', '/^How many diagonals does a polygon with (\d+) sides have\?$/', fn($n) => intdiv($n * ($n - 3), 2));
        $check('pythagoras', '/^A rectangle is (\d+) by (\d+)\. How long is its diagonal\?$/', function ($p, $q) {
            $r = (int)round(sqrt($p * $p + $q * $q));
            $this->assertSame($p * $p + $q * $q, $r * $r);
            return $r;
        });
        $check('volume', '/^What is the surface area of a box that is (\d+) by (\d+) by (\d+)\?$/', fn($a, $b, $c) => 2 * ($a * $b + $b * $c + $a * $c));
        $check('coordinates', '/^What is the distance between the points \((−?\d+), (−?\d+)\) and \((−?\d+), (−?\d+)\)\?$/u', function ($x1, $y1, $x2, $y2) {
            $d2 = ($x2 - $x1) ** 2 + ($y2 - $y1) ** 2;
            $d = (int)round(sqrt($d2));
            $this->assertSame($d2, $d * $d);
            return $d;
        });
        $check('circles', '/^A ring is the region .+ of radius (\d+) and (\d+)\./', fn($r, $big) => $big * $big - $r * $r);

        // Counting and probability.
        $check('combinations', '/^How many different committees of (\d+) can be chosen from (\d+) people\?$/', fn($k, $n) => $choose($n, $k));
        $check('two_step_counting', '/^How many three-digit numbers contain the digit (\d) at least once\?$/', fn($d) => count(array_filter(range(100, 999), fn($n) => str_contains((string)$n, (string)$d))));
        $check('two_step_counting', '/^(\d+) friends stand in a line, but two of them/', function ($n) {
            // every order of 1..n in which 1 and 2 are not neighbours
            $count = 0;
            $permute = function (array $rest, array $done) use (&$permute, &$count): void {
                if ($rest === []) {
                    $count += (int)(abs(array_search(1, $done, true) - array_search(2, $done, true)) !== 1);
                    return;
                }
                foreach ($rest as $i => $x) {
                    $next = $rest;
                    unset($next[$i]);
                    $permute($next, array_merge($done, [$x]));
                }
            };
            $permute(range(1, $n), []);
            return $count;
        });
        $check('two_step_counting', '/^A committee of 3 is chosen from (\d+) girls and (\d+) boys\. How many committees have at least one girl/', fn($g, $b) => $choose($g + $b, 3) - $choose($b, 3));
        $check('sets', '/^Of (\d+) students, (\d+) take \w+(?: club)?, (\d+) take \w+ and (\d+) take both\. How many take neither/', fn($t, $a, $b, $both) => $t - ($a + $b - $both));
        foreach ($this->many('two_events') as $puzzle) {
            if (preg_match('/add up to (\d+)\? /', $puzzle['prompt'], $m) === 1) {
                $ways = 0;
                for ($i = 1; $i <= 6; $i++) {
                    for ($j = 1; $j <= 6; $j++) {
                        $ways += (int)($i + $j === (int)$m[1]);
                    }
                }
                $this->assertSame($fraction($ways, 36), $puzzle['answer'], $puzzle['prompt']);
            }
        }
        foreach ($this->many('at_least_one') as $puzzle) {
            if (preg_match('/^A fair coin is flipped (\d+) times/', $puzzle['prompt'], $m) === 1) {
                $this->assertSame($fraction(2 ** (int)$m[1] - 1, 2 ** (int)$m[1]), $puzzle['answer'], $puzzle['prompt']);
            }
            if (preg_match('/has (\d+) equal sections, one of them \w+\. It is spun (twice|three times)/', $puzzle['prompt'], $m) === 1) {
                $d = (int)$m[1];
                $n = $m[2] === 'twice' ? 2 : 3;
                $this->assertSame($fraction($d ** $n - ($d - 1) ** $n, $d ** $n), $puzzle['answer'], $puzzle['prompt']);
            }
        }
        $check('clocks_calendars', '/the hands of a clock at exactly (\d+):00\?$/', fn($h) => min(30 * $h, 360 - 30 * $h));

        // Stage 3.
        $powmod = static function (int $base, int $exp, int $mod): int {
            $r = 1;
            for ($i = 0; $i < $exp; $i++) {
                $r = ($r * $base) % $mod;
            }
            return $r;
        };
        foreach ($this->many('power_remainders') as $puzzle) {
            $this->assertSame(1, preg_match('/^What is the remainder when (\d+)([⁰¹²³⁴⁵⁶⁷⁸⁹]+)(?: \+ (\d+)([⁰¹²³⁴⁵⁶⁷⁸⁹]+))? is divided by (\d+)\?$/u', $puzzle['prompt'], $m), $puzzle['prompt']);
            $mod = (int)$m[5];
            $value = $powmod((int)$m[1], $power($m[2]), $mod) + ($m[3] !== '' ? $powmod((int)$m[3], $power($m[4]), $mod) : 0);
            $this->assertSame((string)($value % $mod), $puzzle['answer'], $puzzle['prompt']);
        }
        $check('modular', '/^What is the remainder when (\d+) × (\d+) \+ (\d+) is divided by (\d+)\?$/u', fn($a, $b, $c, $m) => ($a * $b + $c) % $m);
        $check('modular', '/for which (\d+) × n leaves a remainder of (\d+) when divided by (\d+)\?$/u', function ($k, $rem, $m) {
            for ($n = 1; ($k * $n) % $m !== $rem; $n++);
            return $n;
        });
        $check('systems', '/^x \+ y = (\d+), y \+ z = (\d+) and x \+ z = (\d+)\. What is x\?$/', fn($a, $b, $c) => intdiv($a + $b + $c, 2) - $b);
        $check('systems', '/^(\d+) apples and (\d+) pears cost (\d+) cents\. (\d+) apples and (\d+) pears cost (\d+) cents/', function ($a, $b, $p, $c, $d, $q) {
            $found = [];
            for ($x = 1; $x <= 40; $x++) {
                for ($y = 1; $y <= 40; $y++) {
                    if ($a * $x + $b * $y === $p && $c * $x + $d * $y === $q) {
                        $found[] = $x;
                    }
                }
            }
            $this->assertCount(1, $found);
            return $found[0];
        });
        $check('radicals', '/^√(\d+) \+ √(\d+) = n√(\d+)\./u', function ($a, $b, $m) {
            $n = (int)round((sqrt($a) + sqrt($b)) / sqrt($m));
            $this->assertEqualsWithDelta(sqrt($a) + sqrt($b), $n * sqrt($m), 1e-9);
            return $n;
        });
        $check('radicals', '/^√(\d+) × √(\d+) = \?$/u', fn($a, $b) => (int)round(sqrt($a * $b)));
        $check('extremes', '/^Two positive whole numbers add up to (\d+)\./', fn($s) => max(array_map(fn($a) => $a * ($s - $a), range(1, $s - 1))));
        $check('extremes', '/area of (\d+)\. What is the smallest its perimeter can be/', fn($area) => min(array_map(fn($w) => 2 * ($w + intdiv($area, $w)), array_filter(range(1, $area), fn($w) => $area % $w === 0))));
        $check('extremes', '/for which (\d+) × n is a perfect square\?$/u', function ($k) {
            for ($n = 1; (int)round(sqrt($k * $n)) ** 2 !== $k * $n; $n++);
            return $n;
        });
        $check('extremes', '/^Three different positive whole numbers multiply to (\d+)\./', function ($p) {
            $best = 0;
            for ($a = 1; $a <= $p; $a++) {
                for ($b = $a + 1; $a * $b <= $p; $b++) {
                    if ($p % ($a * $b) === 0 && intdiv($p, $a * $b) > $b) {
                        $best = max($best, $a + $b + intdiv($p, $a * $b));
                    }
                }
            }
            return $best;
        });
        $check('painted_cubes', '/^A (\d+) by \d+ by \d+ cube .+ exactly two faces\?$/', function ($n) {
            // count the unit cubes by where they sit
            $count = 0;
            for ($x = 1; $x <= $n; $x++) {
                for ($y = 1; $y <= $n; $y++) {
                    for ($z = 1; $z <= $n; $z++) {
                        $count += (int)((int)in_array($x, [1, $n], true) + (int)in_array($y, [1, $n], true) + (int)in_array($z, [1, $n], true) === 2);
                    }
                }
            }
            return $count;
        });
        $check('painted_cubes', '/^A (\d+) by \d+ by \d+ cube .+ no paint at all\?$/', fn($n) => ($n - 2) ** 3);
        $check('casework', '/^How many three-digit numbers have digits that add up to (\d+)\?$/', fn($s) => count(array_filter(range(100, 999), fn($n) => array_sum(str_split((string)$n)) === $s)));
        $check('casework', '/^How many whole numbers from 1 to ([\d,]+) are divisible by (\d+) or by (\d+)/', fn($top, $a, $b) => count(array_filter(range(1, $top), fn($n) => $n % $a === 0 || $n % $b === 0)));
        $check('complementary', '/^How many whole numbers from 1 to ([\d,]+) are divisible by neither (\d+) nor (\d+)\?$/', fn($top, $a, $b) => count(array_filter(range(1, $top), fn($n) => $n % $a !== 0 && $n % $b !== 0)));
        $check('grid_paths', '/library is (\d+) blocks east and (\d+) blocks north of home\. .+ how many different shortest routes/', fn($m, $n) => $choose($m + $n, $m));
        foreach ($this->many('arrangements') as $puzzle) {
            if (preg_match('/letters of ([A-Z]+) be written/', $puzzle['prompt'], $m) === 1) {
                $ways = array_product(range(1, strlen($m[1])));
                foreach (array_count_values(str_split($m[1])) as $copies) {
                    $ways = intdiv((int)$ways, (int)array_product(range(1, $copies)));
                }
                $this->assertSame((string)$ways, $puzzle['answer'], $puzzle['prompt']);
            }
        }
        foreach ($this->many('without_replacement') as $puzzle) {
            if (preg_match('/holds (\d+) red marbles and (\d+) blue marbles\. .+ that (both are red|they are different colors|at least one is red)\?/', $puzzle['prompt'], $m) === 1) {
                [$r, $b] = [(int)$m[1], (int)$m[2]];
                $n = $r + $b;
                $top = ['both are red' => $r * ($r - 1), 'they are different colors' => 2 * $r * $b, 'at least one is red' => $n * ($n - 1) - $b * ($b - 1)][$m[3]];
                $this->assertSame($fraction($top, $n * ($n - 1)), $puzzle['answer'], $puzzle['prompt']);
            }
        }
        // Stage 4.
        foreach (AmcSkills::class === '' ? [] : (new ReflectionClassConstant(AmcSkills::class, 'HERON'))->getValue() as [$a, $b, $c, $area]) {
            $half = ($a + $b + $c) / 2;
            $this->assertEqualsWithDelta($area, sqrt($half * ($half - $a) * ($half - $b) * ($half - $c)), 1e-9, "$a, $b, $c");
        }
        $quadratic = static function (string $text): array {            // "x² − 5x + 6" -> [1, -5, 6]
            preg_match('/^(\d*)x²(?: ([+−]) (\d*)x)?(?: ([+−]) (\d+))?$/u', $text, $m);
            return [(int)($m[1] === '' ? 1 : $m[1]),
                    isset($m[2]) && $m[2] !== '' ? ($m[2] === '−' ? -1 : 1) * (int)($m[3] === '' ? 1 : $m[3]) : 0,
                    isset($m[4]) && $m[4] !== '' ? ($m[4] === '−' ? -1 : 1) * (int)$m[5] : 0];
        };
        $roots = static function (array $abc): array {
            [$a, $b, $c] = $abc;
            return array_values(array_filter(range(-40, 40), static fn(int $x): bool => $a * $x * $x + $b * $x + $c === 0));
        };
        foreach ($this->many('quadratics') as $puzzle) {
            if (preg_match('/^What is the positive solution of (.+) = 0\?$/u', $puzzle['prompt'], $m) === 1) {
                $this->assertSame([(int)$puzzle['answer']], array_values(array_filter($roots($quadratic($m[1])), static fn(int $x): bool => $x > 0)), $puzzle['prompt']);
            } elseif (preg_match('/^What is the sum of the squares of the two solutions of (.+) = 0\?$/u', $puzzle['prompt'], $m) === 1) {
                $found = $roots($quadratic($m[1]));
                $this->assertCount(2, $found, $puzzle['prompt']);
                $this->assertSame((string)($found[0] ** 2 + $found[1] ** 2), $puzzle['answer'], $puzzle['prompt']);
            } elseif (preg_match('/^How far apart are the two solutions of (.+) = 0/u', $puzzle['prompt'], $m) === 1) {
                $found = $roots($quadratic($m[1]));
                $this->assertCount(2, $found, $puzzle['prompt']);
                $this->assertSame((string)abs($found[0] - $found[1]), $puzzle['answer'], $puzzle['prompt']);
            }
        }
        $check('absolute_value', '/^How many whole numbers x satisfy \|x − (\d+)\| < (\d+)\?$/u', fn($a, $b) => count(array_filter(range(-100, 200), fn($x) => abs($x - $a) < $b)));
        $check('absolute_value', '/^How many whole numbers x satisfy \|x − (\d+)\| ≤ (\d+)\?$/u', fn($a, $b) => count(array_filter(range(-100, 200), fn($x) => abs($x - $a) <= $b)));
        $check('absolute_value', '/^What is the product of the two solutions of \|x − (\d+)\| = (\d+)\?$/u', fn($a, $b) => ($a - $b) * ($a + $b));
        $check('quadratic_words', '/^Two positive numbers differ by (\d+) and multiply to (\d+)\./', function ($d, $p) {
            $found = array_values(array_filter(range(1, 200), fn($x) => $x * ($x - $d) === $p && $x > $d));
            $this->assertCount(1, $found);
            return $found[0];
        });
        $check('functions', '/^If f\(x\) = (\d+)x \+ (\d+), what is f\(f\((\d+)\)\)\?$/', fn($a, $b, $c) => $a * ($a * $c + $b) + $b);
        $check('functions', '/form f\(x\) = mx \+ b\. f\((\d+)\) = (\d+) and f\((\d+)\) = (\d+)\. What is f\((\d+)\)\?$/', function ($p, $fp, $q, $fq, $n) {
            $slope = intdiv($fq - $fp, $q - $p);
            return $fp + $slope * ($n - $p);
        });
        $check('factorizations', '/^(\d+)² − (\d+)² = \?$/u', fn($a, $b) => $a * $a - $b * $b);
        $check('geometric_series', '/^(\d+) \+ (\d+) \+ (\d+) \+ … \+ ([\d,]+)\./u', function ($a, $b, $c, $last) {
            $sum = 0;
            for ($t = $a; $t <= $last; $t *= intdiv($b, $a)) {
                $sum += $t;
            }
            return $sum;
        });
        foreach ($this->many('bases') as $puzzle) {
            $names = ['two' => 2, 'three' => 3, 'four' => 4, 'five' => 5, 'six' => 6, 'seven' => 7];
            if (preg_match('/^The number written (\d+) in base (\w+) is what number/', $puzzle['prompt'], $m) === 1) {
                $this->assertSame((string)base_convert($m[1], $names[$m[2]], 10), $puzzle['answer'], $puzzle['prompt']);
            } elseif (preg_match('/^Write the base-ten number (\d+) in base (\w+)\.$/', $puzzle['prompt'], $m) === 1) {
                $this->assertSame((int)$m[1], (int)base_convert($puzzle['answer'], $names[$m[2]], 10), $puzzle['prompt']);
                $this->assertSame($puzzle['answer'], PuzzleGameSkills::normalize($puzzle['show']));
                $this->assertStringNotContainsString(',', $puzzle['show']);
            } elseif (preg_match('/^In base (\w+), what is (\d+) \+ (\d+)\?/', $puzzle['prompt'], $m) === 1) {
                $base = $names[$m[1]];
                $this->assertSame((int)base_convert($m[2], $base, 10) + (int)base_convert($m[3], $base, 10), (int)base_convert($puzzle['answer'], $base, 10), $puzzle['prompt']);
            }
        }
        $check('divisor_sums', '/^What is the sum of all the positive divisors of ([\d,]+)\?$/', fn($n) => array_sum($divisors($n)));
        $check('divisor_sums', '/^What is the sum of all the odd positive divisors of ([\d,]+)\?$/', fn($n) => array_sum(array_filter($divisors($n), fn($d) => $d % 2 === 1)));
        $check('factorials', '/^How many zeros are at the end of (\d+)!/', function ($n) {
            $fives = 0;
            for ($k = 5; $k <= $n; $k += 5) {
                for ($m = $k; $m % 5 === 0; $m = intdiv($m, 5)) {
                    $fives++;
                }
            }
            return $fives;
        });
        $check('pascal', '/^How many subsets of a set of (\d+) things have exactly (\d+) things/', fn($n, $k) => $choose($n, $k));
        $check('solids', '/^A cone has a base of radius (\d+) and a height of (\d+)\./', function ($r, $h) {
            $this->assertSame(0, ($r * $r * $h) % 3);
            return intdiv($r * $r * $h, 3);
        });
        $check('lines', '/^The line (\d+)x \+ (\d+)y = (\d+) and the two axes form a triangle/', function ($q, $p, $c) {
            $this->assertSame(0, $c % $q + $c % $p);
            return intdiv(intdiv($c, $q) * intdiv($c, $p), 2);
        });
        foreach ($this->many('expected_value') as $puzzle) {
            if (preg_match('/^A spinner has (\d+) equal sections marked ([\d, ]+)\./', $puzzle['prompt'], $m) === 1) {
                $values = array_map('intval', explode(', ', $m[2]));
                $this->assertCount((int)$m[1], $values);
                $sum = array_sum($values);
                $expected = $sum % count($values) === 0 ? (string)intdiv($sum, count($values)) : $fraction($sum, count($values));
                $this->assertSame($expected, $puzzle['answer'], $puzzle['prompt']);
            }
        }

        // Stage 5.
        foreach ($this->many('vieta') as $puzzle) {
            if (preg_match('/^The equation (.+) = 0 has two solutions, r and s\. .+ what is (.+)\?/u', $puzzle['prompt'], $m) === 1) {
                $found = $roots($quadratic($m[1]));
                $this->assertCount(2, $found, $puzzle['prompt']);
                [$r, $t] = $found;
                $what = trim((string)preg_replace('/\? \(Give.*$/', '', $m[2]));
                $values = ['r² + s²' => [$r * $r + $t * $t, 1], '(r + 1)(s + 1)' => [($r + 1) * ($t + 1), 1], '1/r + 1/s' => [$r + $t, $r * $t], 'r³ + s³' => [$r ** 3 + $t ** 3, 1]];
                $this->assertArrayHasKey($what, $values, $puzzle['prompt']);
                [$top, $bottom] = $values[$what];
                $this->assertSame($top % $bottom === 0 ? (string)intdiv($top, $bottom) : $fraction($top, $bottom), $puzzle['answer'], $puzzle['prompt']);
            }
        }
        $check('polynomials', '/^What is the remainder when x³ \+ (\d+)x² \+ (\d+)x \+ (\d+) is divided by x − (\d+)\?$/u', fn($a, $b, $c, $k) => $k ** 3 + $a * $k * $k + $b * $k + $c);
        $check('power_of_point', '/^Chords AB and CD .+ AP = (\d+), PB = (\d+) and CP = (\d+)\./', function ($ap, $pb, $cp) {
            $this->assertSame(0, ($ap * $pb) % $cp);
            return intdiv($ap * $pb, $cp);
        });
        $check('power_of_point', '/tangent of length (\d+) is drawn\. .+ with PA = (\d+)\./', fn($t, $pa) => intdiv($t * $t, $pa));
        $check('triangle_centers', '/^In triangle ABC, AB = (\d+), AC = (\d+) and BC = (\d+)\./', function ($ab, $ac, $bc) {
            $this->assertTrue($ab + $ac > $bc && $ab + $bc > $ac && $ac + $bc > $ab, "a real triangle: $ab, $ac, $bc");
            $this->assertSame(0, ($bc * $ab) % ($ab + $ac));
            return intdiv($bc * $ab, $ab + $ac);
        });
        $check('space_geometry', '/^A box is (\d+) by (\d+) by (\d+)\. How long is the diagonal/', function ($a, $b, $c) {
            $d = (int)round(sqrt($a * $a + $b * $b + $c * $c));
            $this->assertSame($a * $a + $b * $b + $c * $c, $d * $d);
            return $d;
        });
        $check('space_geometry', '/have areas (\d+), (\d+) and (\d+)\. What is the volume/', fn($x, $y, $z) => (int)round(sqrt($x * $y * $z)));
        $check('diophantine', '/^How many pairs of positive whole numbers \(x, y\) satisfy (\d+)x \+ (\d+)y = (\d+)\?$/', function ($a, $b, $c) {
            $count = 0;
            for ($x = 1; $x <= $c; $x++) {
                for ($y = 1; $y <= $c; $y++) {
                    $count += (int)($a * $x + $b * $y === $c);
                }
            }
            return $count;
        });
        $check('diophantine', '/only two values, (\d+) cents and (\d+) cents\./', function ($a, $b) {
            $can = [0 => true];
            $largest = 0;
            for ($n = 1; $n <= $a * $b; $n++) {
                $can[$n] = !empty($can[$n - $a]) || !empty($can[$n - $b]);
                if (!$can[$n]) {
                    $largest = $n;
                }
            }
            return $largest;
        });
        $check('crt', '/^What is the smallest positive whole number that leaves a remainder of (\d+) when divided by (\d+) and a remainder of (\d+) when divided by (\d+)\?$/', function ($a, $m, $b, $n) {
            for ($x = 1; $x % $m !== $a || $x % $n !== $b; $x++);
            return $x;
        });
        $check('stars_bars', '/^In how many ways can (\d+) identical candies be shared among (\d+) children, if a child may get none\?$/', function ($n, $k) {
            // count the ways outright
            $count = function (int $left, int $children) use (&$count): int {
                return $children === 1 ? 1 : array_sum(array_map(fn(int $give): int => $count($left - $give, $children - 1), range(0, $left)));
            };
            return $count($n, $k);
        });
        $check('three_sets', '/^How many whole numbers from 1 to ([\d,]+) are divisible by at least one of (\d+), (\d+) and (\d+)\?$/', fn($top, $a, $b, $c) => count(array_filter(range(1, $top), fn($n) => $n % $a === 0 || $n % $b === 0 || $n % $c === 0)));
        $check('recursion', '/^How many strings of (\d+) letters, each A or B, have no two Bs next to each other\?$/', function ($n) {
            $count = 0;
            for ($mask = 0; $mask < 2 ** $n; $mask++) {
                $count += (int)(($mask & ($mask >> 1)) === 0);
            }
            return $count;
        });
        $check('recursion', '/^A staircase has (\d+) steps\. Going up, you take 1 or 2 steps/', function ($n) {
            $ways = function (int $left) use (&$ways): int {
                return $left < 0 ? 0 : ($left === 0 ? 1 : $ways($left - 1) + $ways($left - 2));
            };
            return $ways($n);
        });

        $dice = [];
        foreach (range(1, 6) as $i) {
            foreach (range(1, 6) as $j) {
                foreach (range(1, 6) as $k) {
                    $dice[] = [$i, $j, $k];
                }
            }
        }
        $tests = [
            'all three show different numbers' => fn(array $d): bool => count(array_unique($d)) === 3, 'all three show the same number' => fn(array $d): bool => count(array_unique($d)) === 1,
            'exactly two of them show the same number' => fn(array $d): bool => count(array_unique($d)) === 2, 'the three numbers add up to 5' => fn(array $d): bool => array_sum($d) === 5,
            'all three numbers are odd' => fn(array $d): bool => $d[0] % 2 + $d[1] % 2 + $d[2] % 2 === 3, 'the three numbers add up to 17 or more' => fn(array $d): bool => array_sum($d) >= 17,
            'none of them shows a 6' => fn(array $d): bool => !in_array(6, $d, true),
        ];
        foreach ($this->many('probability_counting') as $puzzle) {
            if (preg_match('/^Three fair dice are rolled\. What is the probability that (.+)\? \(Give/', $puzzle['prompt'], $m) === 1) {
                $this->assertArrayHasKey($m[1], $tests);
                $this->assertSame($fraction(count(array_filter($dice, $tests[$m[1]])), 216), $puzzle['answer'], $puzzle['prompt']);
            }
        }
        $check('clocks_calendars', '/the hands of a clock at exactly (\d+):30\?$/', function ($h) {
            $angle = abs(($h % 12) * 30 + 15 - 180);
            return min($angle, 360 - $angle);
        });
    }

    public function testChoicesAreFiveDifferentAnswersInOrderWithTheRightOneAmongThem(): void
    {
        foreach (['42', '0', '1', '7', '250', '1008', '3/8', '1/2', '5/36', '35/36', '1/36'] as $answer) {
            for ($i = 0; $i < 30; $i++) {
                $choices = AmcSkills::choicesFor($answer);
                $this->assertNotNull($choices, $answer);
                $this->assertCount(5, $choices['answers']);
                $this->assertCount(5, array_unique($choices['answers']), $answer);
                $this->assertContains($answer, $choices['answers']);
            }
        }
        $this->assertNull(AmcSkills::choicesFor('4.75'));
        $this->assertNull(AmcSkills::choicesFor('-3'));
    }

    /** Play a whole level with no wrong answers, taking $seconds. Returns the result. */
    private function play(?UserContext $who, string $skill, float $seconds = 120.0): array
    {
        $store = [];
        $round = PuzzleGameManagement::start($who, $skill, $store, 1000.0);
        for ($i = 1; $i <= 50; $i++) {
            $puzzle = $store['puzzle_game_round']['puzzle'];
            $reply = PuzzleGameManagement::answer($who, $round['token'], isset($puzzle['choices']) ? $puzzle['answer'] : $puzzle['show'], $store, 1000.0 + $seconds);
            if ($reply['status'] === 'done') {
                return $reply['result'];
            }
        }
        $this->fail('the level did not finish');
    }

    public function testEveryLevelIsOpenAndAMixedSetIsOneTryAProblem(): void
    {
        $levels = AmcSkills::levels();
        $stage2First = array_search('amc_percent_change', $levels, true);
        // Every level of every stage is open from the start: the stages are an order, not a lock.
        $progress = LightningManagement::puzzleGameProgress($this->eve->id, 'amc');
        $this->assertSame(count($levels), count(array_filter($progress['levels'], static fn(array $l): bool => $l['open'])));
        $this->assertSame(1, $progress['current']);
        $this->assertSame(['amc_first'], array_column($this->play($this->eve, 'amc_angles')['trophies'], 'key'));
        $this->assertSame(1, LightningManagement::puzzleGameProgress($this->eve->id, 'amc')['current'], 'the first one not done, whatever was played');
        $this->play($this->eve, 'amc_compute');
        $this->assertSame(2, LightningManagement::puzzleGameProgress($this->eve->id, 'amc')['current']);
        $this->play($this->eve, 'amc_mixed_1');
        $this->play($this->eve, 'amc_percent_change');                              // a level of a later stage, straight away
        $this->play($this->eve, 'amc_quadratics');
        $this->assertSame(2, LightningManagement::puzzleGameProgress($this->eve->id, 'amc')['current']);

        // A mixed set is one try a problem: a wrong pick shows the answer and moves on.
        $store = [];
        $round = PuzzleGameManagement::start($this->eve, 'amc_mixed_2', $store, 1000.0);
        $this->assertSame(['token', 'skill', 'prompt', 'tries', 'choices', 'right', 'goal'], array_keys($round));
        $this->assertSame([1, 5], [$round['tries'], count($round['choices'])]);
        $right = $store['puzzle_game_round']['puzzle']['answer'];
        $this->assertSame('unread', PuzzleGameManagement::answer($this->eve, $round['token'], '17', $store, 1010.0)['status']);
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], $right === 'A' ? 'B' : 'A', $store, 1010.0);
        $this->assertSame(['out', 1, 0], [$reply['status'], $reply['wrong'], $reply['right']]);
        $this->assertStringStartsWith($right . ' (', $reply['answer']);
        $this->assertCount(5, $reply['choices']);

        // Its counts and trophies are its own. The grade 4 game's are untouched but for Clever computation,
        // which is a level of both sets (PuzzleGameSkills::SAME_LEVEL) and so is finished in both.
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([5, count(AmcSkills::SKILLS), 3, 14, 1, 1, 0, 0], [
            $counts['amc_levels'], $counts['amc_levels_of'], $counts['amc_stage_1'], $counts['amc_stage_1_of'], $counts['amc_stage_2'],
            $counts['pzgame_levels'], $counts['lightning_rounds'], $counts['algebra_levels'],
        ]);
        $this->assertStringContainsString('AMC 8–10 level 1: Clever computation', LightningUI::historyHtml('', (array)UserManagement::findById($this->eve->id), $this->eve->id));
    }

    public function testAStudentPlaysTheirOwnGradesCurriculumAndATeacherAnyOfThem(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertSame(['amc', 'geo', 'ha2', 'g6'], PuzzleGameManagement::curriculaFor($user($this->eve)));
        $this->assertSame(['g4'], PuzzleGameManagement::curriculaFor($user($this->dean)));
        $this->assertSame(['g4', 'g6', 'bc', 'geo', 'ha2', 'amc', 'g1', 'g2', 'g3'], PuzzleGameManagement::curriculaFor($user($this->admin)));
        $this->assertSame(['g4', 'g6', 'bc', 'geo', 'ha2', 'amc', 'g1', 'g2', 'g3'], PuzzleGameManagement::curriculaFor(null), 'a guest may open either');

        $store = [];
        foreach ([[$this->eve, 'pz_measurement'], [$this->dean, 'amc_compute']] as [$who, $skill]) {
            try {
                PuzzleGameManagement::start($who, $skill, $store, 1000.0);
                $this->fail('not their grade\'s curriculum');
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('your grade', $e->getMessage());
            }
        }
        PuzzleGameManagement::start($this->admin, 'amc_compute', $store, 1000.0);
        PuzzleGameManagement::start($this->admin, 'pz_measurement', $store, 1000.0);
        PuzzleGameManagement::start(null, 'amc_two_events', $store, 1000.0);

        // A teacher of a class is not a student: any curriculum.
        $class = ClassManagement::create($this->admin, 'Harbor School');
        ClassManagement::move($this->admin, $this->dean->id, $class, true);
        $this->assertSame(['g4', 'g6', 'bc', 'geo', 'ha2', 'amc', 'g1', 'g2', 'g3'], PuzzleGameManagement::curriculaFor($user($this->dean)));
        PuzzleGameManagement::start($this->dean, 'amc_compute', $store, 1000.0);
    }

    public function testAClassCanBeGivenACurriculumWhateverGradeIsOnEachAccount(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $class = ClassManagement::create($this->admin, 'Grade 8 Math', 'GRADE8');
        ClassManagement::move($this->admin, $this->dean->id, $class);                // Dean's account says 4th grade
        $this->assertSame('', ClassManagement::curriculumOf($class));
        $this->assertSame(['g4'], PuzzleGameManagement::curriculaFor($user($this->dean)));

        ClassManagement::update($this->admin, $class, 'Grade 8 Math', 'GRADE8', 'amc');
        $this->assertSame('amc', ClassManagement::curriculumOf($class));
        $this->assertSame(['amc'], PuzzleGameManagement::curriculaFor($user($this->dean)), 'the class decides');
        $this->assertStringContainsString('<b>AMC 8–10.</b>', PuzzleGameUI::gameHtml('', $this->dean->id));
        $store = [];
        PuzzleGameManagement::start($this->dean, 'amc_compute', $store, 1000.0);
        // Eve is an 8th grader in no class: still by her grade. A teacher of the class starts on its curriculum.
        $this->assertSame(['amc', 'geo', 'ha2', 'g6'], PuzzleGameManagement::curriculaFor($user($this->eve)));
        $teacher = test_seed_user('kim@example.com', 'Kim');
        ClassManagement::move($this->admin, $teacher->id, $class, true);
        $this->assertSame(['amc', 'g4', 'g6', 'bc', 'geo', 'ha2', 'g1', 'g2', 'g3'], PuzzleGameManagement::curriculaFor($user($teacher)));

        // Back to "by each student's grade"; not a made-up curriculum; and only an admin.
        ClassManagement::update($this->admin, $class, 'Grade 8 Math', 'GRADE8', '');
        $this->assertSame(['g4'], PuzzleGameManagement::curriculaFor($user($this->dean)));
        ClassManagement::update($this->admin, $class, 'Grade 8 Maths', 'GRADE8');
        $this->assertSame('', ClassManagement::curriculumOf($class), 'left alone when it is not given');
        foreach ([[$this->admin, 'calculus'], [$teacher, 'amc']] as [$who, $curriculum]) {
            try {
                ClassManagement::update($who, $class, 'Grade 8 Math', 'GRADE8', $curriculum);
                $this->fail('that should have been refused');
            } catch (InvalidArgumentException | RuntimeException $e) {
            }
        }
        $this->assertSame('', ClassManagement::curriculumOf($class));
        $this->assertSame('Grade 8 Maths', ClassManagement::findById($class)['name'], 'nothing was changed by the refused tries');
    }

    public function testALevelOfTheTwoHardestStagesIsThreeProblems(): void
    {
        $this->assertSame(5, PuzzleGameSkills::goalFor('pz_venn'));
        foreach (AmcSkills::SKILLS as $key => $skill) {
            // Stages 4 and 5, the AMC 10 part, are three; the multi-skill stages (6 to 8) are AMC 8 problems, and five.
            $this->assertSame(in_array($skill['stage'], [4, 5], true) ? 3 : 5, PuzzleGameSkills::goalFor($key), $key);
        }
        foreach (['amc_compute' => 5, 'amc_power_of_point' => 3, 'amc_mixed_5' => 3] as $key => $goal) {
            $store = [];
            $round = PuzzleGameManagement::start($this->eve, $key, $store, 1000.0);
            $this->assertSame($goal, $round['goal'], $key);
            for ($solved = 1; ; $solved++) {
                $puzzle = $store['puzzle_game_round']['puzzle'];
                $reply = PuzzleGameManagement::answer($this->eve, $round['token'], isset($puzzle['choices']) ? $puzzle['answer'] : $puzzle['show'], $store, 1100.0);
                if ($reply['status'] === 'done') {
                    break;
                }
                $this->assertLessThan($goal, $solved, $key);
            }
            $this->assertSame($goal, $solved, $key);
            $page = PuzzleGameUI::gameHtml('/eve', $this->eve->id, PuzzleGameSkills::levelOf($key));
            $this->assertStringContainsString('data-goal="' . $goal . '"', $page);
            $this->assertStringContainsString("Solve $goal p", $page);
        }
    }

    public function testGeometryProblemsComeWithADrawingThatReachesTheBrowserWithoutTheAnswer(): void
    {
        // Every drawing is well-formed SVG, with words for someone who cannot see it, and no number gone wrong.
        $seen = [];
        foreach (['angles', 'angle_chasing', 'similar', 'circle_parts', 'power_of_point', 'triangle_centers', 'triangles'] as $level) {
            foreach ($this->many($level) as $puzzle) {
                if (!isset($puzzle['figure'])) {
                    continue;
                }
                $seen[$level] = ($seen[$level] ?? 0) + 1;
                $svg = simplexml_load_string($puzzle['figure']);
                $this->assertNotFalse($svg, $puzzle['prompt']);
                $this->assertSame('svg', $svg->getName());
                $this->assertNotSame('', (string)$svg['aria-label']);
                $this->assertDoesNotMatchRegularExpression('/NAN|INF|<script|\son[a-z]+=/', $puzzle['figure'], $puzzle['prompt']);
            }
        }
        $this->assertCount(7, $seen, 'each of these levels draws some of its problems');
        $this->assertGreaterThan(self::TRIES / 2, $seen['angle_chasing']);
        $this->assertSame(self::TRIES, $seen['power_of_point'], 'every chord and tangent problem is drawn');

        // The drawing goes to the browser with the puzzle; the answer does not.
        for ($i = 0; $i < 20; $i++) {
            $store = [];
            $round = PuzzleGameManagement::start($this->eve, 'amc_power_of_point', $store, 1000.0);
            $this->assertStringStartsWith('<svg ', $round['figure']);
            $this->assertSame($store['puzzle_game_round']['puzzle']['figure'], $round['figure']);
            $keys = array_keys($round);
            sort($keys);
            $this->assertSame(['figure', 'goal', 'prompt', 'right', 'skill', 'token', 'tries'], $keys, 'and nothing else: no answer');
        }
        // A mixed set keeps the drawing of the problem it borrowed.
        $drawn = 0;
        for ($i = 0; $i < 300 && $drawn === 0; $i++) {
            $puzzle = PuzzleGameSkills::puzzle('amc_mixed_5');
            $drawn += isset($puzzle['figure']) ? 1 : 0;
        }
        $this->assertSame(1, $drawn);
        $this->assertStringContainsString('data-pg-figure', PuzzleGameUI::gameHtml('/eve', $this->eve->id, 1));
    }

    public function testTheWayToAlgebraIsShownBeforeEighthGradeAndNotToAnAmcClass(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertTrue(SiteUI::algebraOfferedTo(null), 'a guest');
        $this->assertTrue(SiteUI::algebraOfferedTo($user($this->admin)));
        $this->assertTrue(SiteUI::algebraOfferedTo($user($this->dean)), 'a 4th grader');
        $this->assertFalse(SiteUI::algebraOfferedTo($user($this->eve)), 'an 8th grader');
        foreach ([0 => false, 3 => false, 4 => true, 5 => true, 6 => true, 7 => true, 8 => false, 9 => false, 10 => false] as $grade => $offered) {
            UserManagement::setGrade($this->admin, $this->dean->id, $grade);
            $this->assertSame($offered, SiteUI::algebraOfferedTo($user($this->dean)), "grade $grade");
        }
        UserManagement::setGrade($this->admin, $this->dean->id, 4);
        // The grade on the account decides for a teacher and an admin too.
        UserManagement::setGrade($this->admin, $this->admin->id, 8);
        $this->assertFalse(SiteUI::algebraOfferedTo($user($this->admin)));
        UserManagement::setGrade($this->admin, $this->admin->id, 4);

        // A class given the AMC curriculum: not its students whatever their grade says, and not its teacher.
        $class = ClassManagement::create($this->admin, 'Grade 8 Math', 'GRADE8');
        ClassManagement::move($this->admin, $this->dean->id, $class);
        $teacher = test_seed_user('kim@example.com', 'Kim');
        ClassManagement::move($this->admin, $teacher->id, $class, true);
        $this->assertTrue(SiteUI::algebraOfferedTo($user($this->dean)));
        $this->assertTrue(SiteUI::algebraOfferedTo($user($teacher)));
        ClassManagement::update($this->admin, $class, 'Grade 8 Math', 'GRADE8', 'amc');
        $this->assertFalse(SiteUI::algebraOfferedTo($user($this->dean)));
        $this->assertFalse(SiteUI::algebraOfferedTo($user($teacher)));
    }

    public function testThePagesAreOfTheViewersCurriculum(): void
    {
        // An 8th grader: AMC 8–10, in stages, with lessons; nothing of the grade 4 game, and no way to switch.
        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<b>AMC 8–10.</b>', $map);
        $this->assertStringContainsString('Stage 1: Foundations', $map);
        $this->assertStringContainsString('Stage 2: Core', $map);
        $this->assertStringContainsString('href="/eve/puzzle-game/?level=1">Start</a>', $map);
        $this->assertStringContainsString('href="/eve/puzzle-game/learn/?skill=amc_compute">Learn this skill</a>', $map);
        $this->assertStringContainsString('Mixed set: Foundations', $map);
        $this->assertStringNotContainsString('Venn diagrams', $map);
        // An eighth grader's own set comes first; the bridge before it is there to go back to.
        $this->assertStringContainsString('<p class="pg-sets"><a href="/eve/puzzle-game/" aria-current="page">AMC 8–10</a><a href="/eve/puzzle-game/?set=geo">Honors Geometry: Hardest Parts</a><a href="/eve/puzzle-game/?set=ha2">Hard Algebra II</a><a href="/eve/puzzle-game/?set=g6">Pre-AMC8 Puzzles</a></p>', $map);
        $this->assertStringNotContainsString('Not open yet', $map);
        $this->assertStringContainsString('Stage 4: Advanced', $map);
        $this->assertStringContainsString('<b>AMC 8–10.</b>', PuzzleGameUI::gameHtml('/eve', $this->eve->id, 0, 'g4'), 'asking for another grade\'s changes nothing');
        $this->assertStringContainsString('<b>4th–6th Grade Puzzles.</b>', PuzzleGameUI::gameHtml('/dean', $this->dean->id, 0, 'amc'));

        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 1);
        $this->assertStringContainsString('<h1>Level 1: Clever computation</h1>', $level);
        $this->assertStringContainsString('data-skill="amc_compute"', $level);
        $this->assertStringContainsString('Learn this skill first', $level);
        $this->assertStringContainsString('data-pg-choices hidden', $level);
        $mixed = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 14);
        $this->assertStringContainsString('<h1>Level 14: Mixed set: Foundations</h1>', $mixed);
        $this->assertStringContainsString('five answers to choose from', $mixed);
        $this->assertStringNotContainsString('Learn this skill', $mixed);
        $this->assertStringContainsString('<h1>Level 3: Percents</h1>', PuzzleGameUI::gameHtml('/eve', $this->eve->id, 3), 'any level of an open stage');
        $this->assertStringContainsString('<h1>Level 20: ', PuzzleGameUI::gameHtml('/eve', $this->eve->id, 20), 'and of a later one');

        $lesson = PuzzleGameUI::learnHtml('/eve', 'amc_divisors', $this->eve->id);
        $this->assertStringContainsString('<h1>Counting divisors</h1>', $lesson);
        $this->assertStringContainsString('Example 1: How many positive divisors does 360 have?', $lesson);
        $this->assertStringContainsString('Play this level', $lesson);
        $this->assertStringContainsString('Play this level', PuzzleGameUI::learnHtml('/eve', 'amc_compute', $this->eve->id));
        $this->assertStringContainsString('no lesson by that name', PuzzleGameUI::learnHtml('/dean', 'amc_compute', $this->dean->id), 'not a 4th grader\'s');
        $this->assertStringContainsString('no lesson by that name', PuzzleGameUI::learnHtml('/eve', 'amc_mixed_1', $this->eve->id));

        $result = $this->play($this->eve, 'amc_compute', 200.0);
        $html = PuzzleGameUI::resultHtml('/eve', $result, $this->eve->id);
        $this->assertStringContainsString('Level 1: Clever computation', $html);
        $this->assertStringContainsString('href="/eve/puzzle-game/?level=2">Next level: Fractions</a>', $html);
        $this->assertStringContainsString('<h1>Puzzle Levels</h1>', PuzzleGameUI::boardHtml('/eve', $this->eve->id));
        $this->assertStringContainsString('Prime factorization', PuzzleGameUI::boardHtml('/eve', $this->eve->id));
        $this->assertStringNotContainsString('Prime factorization', PuzzleGameUI::boardHtml('/dean', $this->dean->id));
        $this->assertStringContainsString('Clever computation', PuzzleGameUI::boardHtml('/dean', $this->dean->id), 'that AMC level is in the 4th–6th grade set too');

        // An admin (grade 4 by default) sees their own, with no buttons to switch (PuzzleGameUI::CURRICULUM_BUTTONS is off),
        // but can open the other by its address, and links then carry the curriculum.
        $own = PuzzleGameUI::gameHtml('', $this->admin->id);
        $this->assertStringContainsString('<b>4th–6th Grade Puzzles.</b>', $own);
        $this->assertStringNotContainsString('pg-sets', $own);
        $other = PuzzleGameUI::gameHtml('', $this->admin->id, 0, 'amc');
        $this->assertStringContainsString('<b>AMC 8–10.</b>', $other);
        $this->assertStringNotContainsString('pg-sets', $other);
        $this->assertStringContainsString('href="/puzzle-game/?set=amc&amp;level=1">Start</a>', $other);

        // A guest chooses, and every level is open.
        $guest = PuzzleGameUI::gameHtml('', 0, 0, 'amc');
        $this->assertStringContainsString('without signing in', $guest);
        $this->assertStringContainsString('href="/puzzle-game/">4th–6th Grade Puzzles</a>', $guest);
        $this->assertSame(count(AmcSkills::SKILLS), substr_count($guest, '>Play</a>'));
        $this->assertStringContainsString('<h1>Level 30: ', PuzzleGameUI::gameHtml('', 0, 30, 'amc'));
        $this->assertStringContainsString('Play this level', PuzzleGameUI::learnHtml('', 'amc_divisors', 0));

        $this->assertSame('/eve/puzzle-game/?set=amc&level=3', SiteResolver::puzzleGameUrl('/eve', 3, 'amc'));
        $this->assertSame('/eve/puzzle-game/levels/?set=amc', SiteResolver::puzzleGameLevelsUrl('/eve', 0, 'amc'));
        $this->assertSame('/eve/puzzle-game/learn/?skill=amc_compute', SiteResolver::puzzleGameLearnUrl('/eve', 'amc_compute'));
    }
}
