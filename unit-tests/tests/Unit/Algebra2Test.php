<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Algebra II: the levels and their problems (Algebra2Skills, Algebra2Lessons),
 * the two courses side by side (AlgebraCourses), and playing its levels on the
 * lightning engine (LightningManagement, AlgebraUI).
 *
 * Most of this file works every kind of problem out a second time, from the
 * words on the page alone and by a different road than the generator took
 * (trying every number, measuring distances, PHP's own sin and log), and
 * compares that with the answer the generator filed.
 */
final class Algebra2Test extends TestCase
{
    private const TRIES = 120;
    private const SUP = ['⁻' => '-', '⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9'];
    private const SUB = ['₀' => '0', '₁' => '1', '₂' => '2', '₃' => '3', '₄' => '4', '₅' => '5', '₆' => '6', '₇' => '7', '₈' => '8', '₉' => '9'];

    private UserContext $eve;
    private UserContext $dean;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        mt_srand(20261209);
        Algebra2Skills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        Algebra2Skills::useRandom(null);
    }

    // ---- reading a problem ------------------------------------------------------

    /**
     * What a piece of algebra is worth with numbers put in for its letters,
     * worked out by PHP itself and not by the code under test.
     * @param array<string,int|float> $vars 'x' => 3, '?' => 5, ...
     */
    private function v(string $expr, array $vars = []): float
    {
        $e = strtr($expr, ['−' => '-', '×' => '*', '÷' => '/', '^' => '**', 'xy' => 'x*y']);
        $e = (string)preg_replace_callback('/[⁻⁰¹²³⁴⁵⁶⁷⁸⁹]+/u', static fn(array $m): string => '**(' . strtr($m[0], self::SUP) . ')', $e);
        $e = str_replace('√', 'sqrt', (string)preg_replace('/√(\d+|[a-z])/u', 'sqrt($1)', $e));
        $e = (string)preg_replace('/\|([^|]*)\|/u', 'abs($1)', $e);
        foreach ($vars as $name => $value) {
            $e = $name === '?' ? str_replace('?', '(' . $value . ')', $e)
                : (string)preg_replace('/(?<![a-z])' . preg_quote((string)$name, '/') . '(?![a-z])/', '(' . $value . ')', $e);
        }
        $e = (string)preg_replace('/(?<=[0-9)])(?=\(|sqrt|abs)/', '*', $e);
        $this->assertMatchesRegularExpression('/^[0-9+\-*\/(). E]+$/', str_replace(['sqrt', 'abs'], '', $e), "cannot read '$expr' (it became '$e')");
        return (float)eval('return ' . $e . ';');
    }

    /** The answer filed for a problem, as a number. */
    private function answer(array $problem): float
    {
        return $problem['type'] === 'value' ? (int)$problem['answer'] / 1000 : (float)$problem['answer'];
    }

    private function near(float $expected, array $problem, string $why = ''): void
    {
        $this->assertEqualsWithDelta($expected, $this->answer($problem), 0.00051, $problem['prompt'] . ' -> ' . $problem['typed'] . ' ' . $why);
    }

    /** Every whole or decimal number in a piece of text, signs and all. @return float[] */
    private function numbers(string $text): array
    {
        preg_match_all('/−?\d+(?:\.\d+)?/u', str_replace(',', '', $text), $m);
        return array_map(static fn(string $n): float => (float)str_replace('−', '-', $n), $m[0]);
    }

    /** The points "(a, b)" in a piece of text. @return array<int,array{0:float,1:float}> */
    private function points(string $text): array
    {
        preg_match_all('/\((−?\d+), (−?\d+)\)/u', $text, $m, PREG_SET_ORDER);
        return array_map(fn(array $p): array => [$this->v($p[1]), $this->v($p[2])], $m);
    }

    /** TRIES problems of a level, each handed to $check with its lines. */
    private function each(string $skill, callable $check): void
    {
        for ($i = 0; $i < self::TRIES; $i++) {
            $problem = Algebra2Skills::problem('alg2_' . $skill);
            $check($problem, explode("\n", $problem['prompt']));
        }
    }

    /** The side after "= " of a line like "f(x) = 3x − 4". */
    private function rule(string $line): string
    {
        return explode(' = ', $line, 2)[1];
    }

    /** Whether "left < right" (any of < > ≤ ≥ =) holds with the letters given. */
    private function holds(string $statement, array $vars): bool
    {
        $this->assertSame(1, preg_match('/^(.*) (<|>|≤|≥|=) (.*)$/u', $statement, $m), $statement);
        $l = $this->v($m[1], $vars);
        $r = $this->v($m[3], $vars);
        return ['<' => $l < $r, '>' => $l > $r, '≤' => $l <= $r, '≥' => $l >= $r, '=' => abs($l - $r) < 1e-9][$m[2]];
    }

    /** The whole numbers from $from to $to that make every statement true. @return int[] */
    private function integersWhere(array $statements, int $from = -60, int $to = 60, string $letter = 'x'): array
    {
        $found = [];
        for ($x = $from; $x <= $to; $x++) {
            foreach ($statements as $statement) {
                if (!$this->holds($statement, [$letter => $x])) {
                    continue 2;
                }
            }
            $found[] = $x;
        }
        return $found;
    }

    private function larger(string $ask, array $two): float
    {
        return str_starts_with($ask, 'Smaller') || str_contains($ask, 'smaller') ? min($two) : max($two);
    }

    // ---- the levels ---------------------------------------------------------------

    public function testEveryLevelHasAUnitALessonAndProblemsThatCanBeTyped(): void
    {
        $this->assertCount(101, Algebra2Skills::SKILLS);
        $this->assertCount(16, Algebra2Skills::UNITS);
        $this->assertSame(array_keys(Algebra2Skills::SKILLS), array_keys(Algebra2Lessons::LESSONS), 'a lesson for every level, in the same order');
        $unitOrder = [];
        foreach (Algebra2Skills::SKILLS as $key => $skill) {
            $this->assertStringStartsWith(Algebra2Skills::PREFIX, $key);
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraSkills::isSkill($key) || PuzzleGameSkills::isSkill($key), $key);
            $this->assertArrayHasKey($skill['unit'], Algebra2Skills::UNITS);
            $this->assertNotSame('', $skill['trick']);
            $this->assertNotSame([], Algebra2Lessons::examplesFor($key));
            $unitOrder[] = $skill['unit'];
            $different = [];
            for ($i = 0; $i < self::TRIES; $i++) {
                $problem = Algebra2Skills::problem($key);
                $different[$problem['prompt']] = true;
                $this->assertSame($key, $problem['skill']);
                $this->assertNotSame('', $problem['answer'], $problem['prompt']);
                $this->assertTrue(LightningSkills::isRight($problem, $problem['typed']), $problem['prompt'] . ' -> ' . $problem['typed']);
                $this->assertFalse(LightningSkills::isRight($problem, '987654'), $problem['prompt']);
                $this->assertFalse(LightningSkills::isRight($problem, ''), $problem['prompt']);
                $this->assertContains($problem['input'], ['text', 'fraction', 'sqrt']);
                // A whole answer is asked for as a number, and a fraction is in lowest terms.
                if ($problem['type'] === 'value' && preg_match('/^(-?\d+)\/(\d+)$/', $problem['typed'], $f) === 1) {
                    $this->assertSame($problem['typed'], LightningSkills::normalizeNumber($problem['typed']), $problem['prompt']);
                    $this->assertNotSame('1', $f[2]);
                }
                $this->assertDoesNotMatchRegularExpression('/NAN|INF|\$|  /', $problem['prompt']);
            }
            $this->assertGreaterThanOrEqual(LightningSkills::ROUND_LENGTH, count($different), "$key has too few different problems for a round");
            $this->assertCount(LightningSkills::ROUND_LENGTH, array_unique(array_column(AlgebraCourses::dealRound($key), 'prompt')), $key);
        }
        // A unit's levels are together, and the units come in the order of UNITS.
        $this->assertSame(array_keys(Algebra2Skills::UNITS), array_values(array_unique($unitOrder)));
        $this->assertSame(count(Algebra2Skills::UNITS), count(array_filter($unitOrder, static fn($u, $i) => $i === 0 || $unitOrder[$i - 1] !== $u, ARRAY_FILTER_USE_BOTH)));
    }

    public function testTheTwoCoursesAreFoundThroughAlgebraCourses(): void
    {
        $this->assertSame(['algebra', 'algebra2', 'lightning1', 'lightning2', 'lightning3'], array_keys(AlgebraCourses::COURSES));
        $this->assertSame('algebra', AlgebraCourses::of('alg_plug_in'));
        $this->assertSame('algebra2', AlgebraCourses::of('alg2_fx_notation'));
        $this->assertNull(AlgebraCourses::of('times_11'));
        $this->assertSame(AlgebraSkills::levels(), AlgebraCourses::levels('algebra'));
        $this->assertSame(1, AlgebraCourses::levelOf('alg2_fx_notation'));
        $this->assertSame(101, AlgebraCourses::levelOf('alg2_ct_coefficients'));
        $this->assertSame(69, AlgebraCourses::levelOf('alg_formula_full'));
        $this->assertSame(0, AlgebraCourses::levelOf('times_11'));
        $this->assertSame('Algebra II level 1: Function notation', AlgebraCourses::label('alg2_fx_notation'));
        $this->assertSame('Algebra level 1: Plug in', AlgebraCourses::label('alg_plug_in'));
        $this->assertSame(16, AlgebraCourses::unitNumber('algebra2', 'contest'));
        $this->assertSame('alg2_fx_notation', AlgebraCourses::only(['alg2_fx_notation', 'bogus']));
        $this->assertNull(AlgebraCourses::only(['alg2_fx_notation', 'alg_plug_in']));
        $this->assertNull(AlgebraCourses::only(['alg2_fx_notation', 'times_11']));
        $this->assertFalse(AlgebraCourses::allOpen('algebra'));
        $this->assertTrue(AlgebraCourses::allOpen('algebra2'));
        // No key of one course could be taken for a key of the other by its start.
        foreach (array_keys(AlgebraSkills::SKILLS) as $key) {
            $this->assertStringStartsNotWith(Algebra2Skills::PREFIX, $key);
        }
        foreach (array_keys(Algebra2Skills::SKILLS) as $key) {
            $this->assertStringStartsNotWith(AlgebraSkills::PREFIX, $key);
        }
    }

    // ---- worked out a second time -------------------------------------------------

    public function testFunctionsAndLines(): void
    {
        $this->each('fx_notation', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/^f\((.+)\) = \?$/u', $l[1], $m));
            $this->near($this->v($this->rule($l[0]), ['x' => $this->v($m[1])]), $p);
        });
        $this->each('fx_negative', function (array $p, array $l): void {
            preg_match('/^f\((.+)\) = \?$/u', $l[1], $m);
            $x = $this->v($m[1]);
            $this->assertLessThan(0, $x);
            $this->near($this->v($this->rule($l[0]), ['x' => $x]), $p);
        });
        $this->each('fx_compose', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/^([fg])\(([fg])\((.+)\)\) = \?$/u', $l[2], $m));
            $rules = ['f' => $this->rule($l[0]), 'g' => $this->rule($l[1])];
            $this->assertNotSame($m[1], $m[2]);
            $this->near($this->v($rules[$m[1]], ['x' => $this->v($rules[$m[2]], ['x' => $this->v($m[3])])]), $p);
        });
        $this->each('fx_solve', function (array $p, array $l): void {
            $this->assertEqualsWithDelta($this->v($this->rule($l[1])), $this->v($this->rule($l[0]), ['x' => $this->answer($p)]), 1e-9, $p['prompt']);
        });
        $this->each('fx_inverse', function (array $p, array $l): void {
            preg_match('/^f⁻¹\((.+)\) = \?$/u', $l[1], $m);
            $this->assertEqualsWithDelta($this->v($m[1]), $this->v($this->rule($l[0]), ['x' => $this->answer($p)]), 1e-9, $p['prompt']);
        });

        $this->each('line_slope', function (array $p, array $l): void {
            [[$x1, $y1], [$x2, $y2]] = $this->points($l[0]);
            $this->near(($y2 - $y1) / ($x2 - $x1), $p);
        });
        $this->each('line_intercept', function (array $p, array $l): void {
            [$m] = $this->numbers($l[0]);
            [[$x, $y]] = $this->points($l[0]);
            $this->near($y - $m * $x, $p);
        });
        $this->each('line_two_points', function (array $p, array $l): void {
            [[$x1, $y1], [$x2, $y2]] = $this->points($l[0]);
            $m = ($y2 - $y1) / ($x2 - $x1);
            $this->near($l[2] === 'm = ?' ? $m : $y1 - $m * $x1, $p);
        });
        $this->each('line_perpendicular', function (array $p, array $l): void {
            if (preg_match('/slope (−?\d+(?:\/\d+)?)\./u', $l[0], $m) === 1) {
                $slope = $this->v($m[1]);
            } else {
                $this->assertSame(1, preg_match('/y = (.+)\.$/u', $l[0], $m), $p['prompt']);
                $slope = $this->v($m[1], ['x' => 1]) - $this->v($m[1], ['x' => 0]);
            }
            str_contains($p['prompt'], 'parallel') ? $this->near($slope, $p) : $this->assertEqualsWithDelta(-1.0, $slope * $this->v(str_replace('-', '−', $p['typed'])), 1e-9, $p['prompt']);
        });
        $this->each('line_midpoint', function (array $p, array $l): void {
            [[$x1, $y1], [$x2, $y2]] = $this->points($l[0]);
            $this->near($l[1] === 'x = ?' ? ($x1 + $x2) / 2 : ($y1 + $y2) / 2, $p);
        });
        $this->each('line_distance', function (array $p, array $l): void {
            [[$x1, $y1], [$x2, $y2]] = $this->points($l[1]);
            $this->near(hypot($x2 - $x1, $y2 - $y1), $p);
        });
    }

    public function testAbsoluteValueInequalitiesAndSystems(): void
    {
        $this->each('abs_value', fn(array $p, array $l) => $this->near($this->v(substr($l[0], 0, -strlen(' = ?'))), $p));
        $this->each('abs_equation', function (array $p, array $l): void {
            $solutions = $this->integersWhere([$l[0]]);
            $this->assertCount(2, $solutions, $p['prompt']);
            $this->near($this->larger($l[1], $solutions), $p);
        });
        $this->each('abs_count', fn(array $p, array $l) => $this->near(count($this->integersWhere([$l[0]])), $p));
        $this->each('ineq_quadratic', fn(array $p, array $l) => $this->near(count($this->integersWhere([$l[0]])), $p));
        $this->each('ineq_flip', function (array $p, array $l): void {
            // Every x either fits both the inequality and the answer, or neither.
            for ($x = -40; $x <= 40; $x++) {
                $this->assertSame($this->holds($l[0], ['x' => $x]), $this->holds(str_replace('?', $p['typed'], $l[1]), ['x' => $x]), $p['prompt'] . " at x = $x");
            }
        });

        $this->each('sys_multiply', function (array $p, array $l): void {
            $found = [];
            for ($x = -8; $x <= 8; $x++) {
                for ($y = -8; $y <= 8; $y++) {
                    if ($this->holds($l[0], ['x' => $x, 'y' => $y]) && $this->holds($l[1], ['x' => $x, 'y' => $y])) {
                        $found[] = ['x' => $x, 'y' => $y];
                    }
                }
            }
            $this->assertCount(1, $found, $p['prompt']);
            $this->near($found[0][$l[2][0]], $p);
        });
        for ($i = 0; $i < 25; $i++) {
            $p = Algebra2Skills::problem('alg2_sys_three');
            $l = explode("\n", $p['prompt']);
            $found = [];
            for ($x = -5; $x <= 13; $x++) {
                for ($y = -5; $y <= 13; $y++) {
                    if (!str_contains($l[0], 'z') && !$this->holds($l[0], ['x' => $x, 'y' => $y])) {
                        continue;
                    }
                    for ($z = -5; $z <= 13; $z++) {
                        $at = ['x' => $x, 'y' => $y, 'z' => $z];
                        if ($this->holds($l[0], $at) && $this->holds($l[1], $at) && $this->holds($l[2], $at)) {
                            $found[] = $at;
                        }
                    }
                }
            }
            $this->assertCount(1, $found, $p['prompt']);
            $this->near($found[0][$l[3][0]], $p);
        }
        $this->each('sys_line_parabola', function (array $p, array $l): void {
            $meet = $this->integersWhere(['x² = ' . $this->rule($l[1])]);
            $this->assertCount(2, $meet, $p['prompt']);
            $this->near($this->larger($l[3], $meet), $p);
        });
        $this->each('sys_sum_product', function (array $p, array $l): void {
            [$sum, $product] = $this->numbers($l[0]);
            $pairs = [];
            for ($a = -60; $a <= 60; $a++) {
                if ($a * ($sum - $a) == $product && $a <= $sum - $a) {
                    $pairs[] = [$a, $sum - $a];
                }
            }
            $this->assertCount(1, $pairs, $p['prompt']);
            $this->assertNotSame($pairs[0][0], $pairs[0][1]);
            $this->near($this->larger($l[1], $pairs[0]), $p);
        });
    }

    public function testParabolasAndPolynomials(): void
    {
        /** The x from −30 to 30 where y is smallest or largest, and that y. */
        $vertex = function (string $rule): array {
            $ys = [];
            for ($x = -30; $x <= 30; $x++) {
                $ys[$x] = $this->v($rule, ['x' => $x]);
            }
            $y = $ys[30] > $ys[0] ? min($ys) : max($ys);
            return [array_search($y, $ys, true), $y, $ys[30] > $ys[0]];
        };
        $this->each('par_vertex_form', function (array $p, array $l) use ($vertex): void {
            [$h, $k] = $vertex($this->rule($l[0]));
            $this->near($l[2] === 'h = ?' ? $h : $k, $p);
        });
        $this->each('par_axis', fn(array $p, array $l) => $this->near($vertex($this->rule($l[0]))[0], $p));
        $this->each('par_extreme', function (array $p, array $l) use ($vertex): void {
            [, $y, $opensUp] = $vertex($this->rule($l[0]));
            $this->assertSame($opensUp ? 'Smallest value of y?' : 'Largest value of y?', $l[1]);
            $this->near($y, $p);
        });
        $this->each('par_complete', function (array $p, array $l): void {
            foreach ([-3, 0, 2, 7] as $x) {
                $this->assertTrue($this->holds($l[0], ['x' => $x, '?' => $p['typed']]), $p['prompt']);
            }
        });
        $this->each('par_symmetry', function (array $p, array $l): void {
            [$axis] = $this->numbers($l[0]);
            [$one] = $this->numbers($l[1]);
            $this->assertEqualsWithDelta($axis, ($one + $this->answer($p)) / 2, 1e-9);
            $this->assertNotEquals($one, $this->answer($p));
        });

        $this->each('poly_add', function (array $p, array $l): void {
            $at = fn(int $x): float => $this->v($l[0], ['x' => $x]);
            $this->near(['Constant term = ?' => $at(0), 'Coefficient of x = ?' => ($at(1) - $at(-1)) / 2, 'Coefficient of x² = ?' => ($at(1) + $at(-1)) / 2 - $at(0)][$l[1]], $p);
        });
        $this->each('poly_multiply', function (array $p, array $l): void {
            $at = fn(int $x): float => $this->v($l[0], ['x' => $x]);
            // x³ + ax² + bx + c
            $c = $at(0);
            $this->near($l[1] === 'Coefficient of x² = ?' ? ($at(1) + $at(-1)) / 2 - $c : ($at(1) - $at(-1)) / 2 - 1, $p);
        });
        $this->each('poly_divide', function (array $p, array $l): void {
            // The quotient at 5, 6 and 7 fits x² + bx + c only for one b and c.
            $q = fn(int $x): float => $this->v($l[0], ['x' => $x]);
            $b = ($q(6) - $q(5)) - 11;
            $c = $q(5) - 25 - 5 * $b;
            $this->assertEqualsWithDelta(49 + 7 * $b + $c, $q(7), 1e-6, $p['prompt']);
            $this->near($l[2] === 'b = ?' ? $b : $c, $p);
        });
        $this->each('poly_remainder', function (array $p, array $l): void {
            // What is left when the remainder is taken away divides exactly by the divisor, wherever it is tried.
            $divisor = rtrim(substr($l[2], strlen('is divided by ')), '?');
            foreach ([7, 11, 13, 30] as $x) {
                $left = ($this->v($l[1], ['x' => $x]) - $this->answer($p)) / $this->v($divisor, ['x' => $x]);
                $this->assertEqualsWithDelta(round($left), $left, 1e-9, $p['prompt']);
            }
        });
        $this->each('poly_factor_k', function (array $p, array $l): void {
            $root = $this->integersWhere([explode(' is', $l[0])[0] . ' = 0']);
            $this->assertCount(1, $root);
            $this->assertEqualsWithDelta(0.0, $this->v(str_replace('kx', 'k×x', $l[1]), ['x' => $root[0], 'k' => $p['typed']]), 1e-9, $p['prompt']);
        });
        $this->each('poly_cubes', function (array $p, array $l): void {
            foreach ([-2, 1, 3, 6] as $x) {
                $this->assertTrue($this->holds($l[0], ['x' => $x, '?' => $p['typed']]), $p['prompt']);
            }
        });
        $checked = 0;
        $this->each('poly_vieta', function (array $p, array $l) use (&$checked): void {
            $roots = $this->integersWhere([$l[0]]);
            if (count($roots) === 3) {      // three different roots: they can simply be found
                $checked++;
                $this->near(str_starts_with($l[1], 'Sum') ? array_sum($roots) : array_product($roots), $p);
            }
        });
        $this->assertGreaterThan(40, $checked);
    }

    public function testRationalExpressionsAndRoots(): void
    {
        $this->each('rat_simplify', function (array $p, array $l): void {
            [$x] = $this->numbers($l[0]);
            $this->near($this->v(substr($l[1], 0, -strlen(' = ?')), ['x' => $x]), $p);
        });
        $this->each('rat_excluded', function (array $p, array $l): void {
            $bottom = substr($l[0], strrpos($l[0], '/(') + 1);
            $zeros = $this->integersWhere([$bottom . ' = 0']);
            $this->assertCount(count($l) === 2 ? 1 : 2, $zeros, $p['prompt']);
            $this->near($this->larger(end($l), $zeros), $p);
        });
        $this->each('rat_add', function (array $p, array $l): void {
            foreach ([3, 7] as $x) {
                $this->assertTrue($this->holds($l[0], ['x' => $x, '?' => $p['typed']]), $p['prompt']);
            }
        });
        foreach (['rat_cross', 'rat_solve', 'rad_equation'] as $skill) {
            $this->each($skill, function (array $p, array $l): void {
                $this->assertTrue($this->holds($l[0], ['x' => $p['typed']]), $p['prompt'] . ' -> ' . $p['typed']);
            });
        }
        $this->each('rad_extraneous', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/^√\((.+)\) = x$/u', $l[0], $m));
            $fit = [];
            for ($x = -40; $x <= 40; $x++) {
                $inside = $this->v($m[1], ['x' => $x]);
                if ($inside >= 0 && abs(sqrt($inside) - $x) < 1e-9) {
                    $fit[] = $x;
                }
            }
            $this->assertSame([(int)$p['answer']], $fit, $p['prompt']);
            // ... and squaring both sides really does offer a second, false answer.
            $this->assertCount(2, $this->integersWhere([$m[1] . ' = x²']), $p['prompt']);
        });
        $this->each('rad_cube_roots', function (array $p, array $l): void {
            $times = ['Cube' => 3, 'Fourth' => 4, 'Fifth' => 5][explode(' ', $l[0])[0]];
            $this->assertEqualsWithDelta($this->numbers($l[0])[0], $this->answer($p) ** $times, 1e-9, $p['prompt']);
        });
        foreach (['rad_half', 'rad_two_thirds', 'rad_negative'] as $skill) {
            $this->each($skill, fn(array $p, array $l) => $this->near($this->v(substr($l[0], 0, -strlen(' = ?'))), $p));
        }
        $this->each('rad_rationalize', fn(array $p, array $l) => $this->assertTrue($this->holds($l[0], ['?' => $p['typed']]), $p['prompt']));
    }

    /** "3 − 2i", "−i", "4": [3, −2], [0, −1], [4, 0]. @return array{0:float,1:float} */
    private function complex(string $text): array
    {
        if (preg_match('/^(−?)(\d*)i$/u', $text, $m) === 1) {
            return [0.0, (float)($m[2] === '' ? 1 : $m[2]) * ($m[1] === '−' ? -1 : 1)];
        }
        $this->assertSame(1, preg_match('/^(?:(−?\d+))?(?: ?([+−]) ?)?(?:(\d*)i)?$/u', $text, $m, PREG_UNMATCHED_AS_NULL), "cannot read '$text'");
        $re = $m[1] !== null ? $this->v($m[1]) : 0.0;
        $im = ($m[3] ?? null) !== null ? (float)($m[3] === '' ? 1 : $m[3]) * (($m[2] ?? '+') === '−' ? -1 : 1) : 0.0;
        return [$re, $im];
    }

    private function times(array $a, array $b): array
    {
        return [$a[0] * $b[0] - $a[1] * $b[1], $a[0] * $b[1] + $a[1] * $b[0]];
    }

    public function testComplexNumbers(): void
    {
        $this->assertSame([3.0, -2.0], $this->complex('3 − 2i'));
        $this->assertSame([0.0, -1.0], $this->complex('−i'));
        $this->assertSame([-4.0, 1.0], $this->complex('−4 + i'));
        $this->assertSame([4.0, 0.0], $this->complex('4'));
        $this->assertSame([0.0, 12.0], $this->complex('12i'));

        $this->each('cx_sqrt_negative', function (array $p, array $l): void {
            $n = array_map('abs', $this->numbers($l[0]));
            $this->near(count($n) === 2 ? -sqrt($n[0]) * sqrt($n[1]) : sqrt($n[0]), $p);
        });
        $this->each('cx_powers_i', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/^i([⁰¹²³⁴⁵⁶⁷⁸⁹]+) = \?(i?)$/u', $l[0], $m));
            $power = [1.0, 0.0];
            for ($i = 0; $i < (int)strtr($m[1], self::SUP); $i++) {
                $power = $this->times($power, [0.0, 1.0]);
            }
            $this->assertEquals($m[2] === 'i' ? [0.0, $this->answer($p)] : [$this->answer($p), 0.0], $power, $p['prompt']);
        });
        $part = fn(array $p, array $l, array $z) => $this->near(end($l) === 'a = ?' ? $z[0] : $z[1], $p);
        $this->each('cx_add', function (array $p, array $l) use ($part): void {
            $this->assertSame(1, preg_match('/^\((.+)\) ([+−]) \((.+)\)$/u', $l[0], $m));
            [$a, $b] = [$this->complex($m[1]), $this->complex($m[3])];
            $part($p, $l, $m[2] === '+' ? [$a[0] + $b[0], $a[1] + $b[1]] : [$a[0] - $b[0], $a[1] - $b[1]]);
        });
        $this->each('cx_multiply', function (array $p, array $l) use ($part): void {
            $this->assertSame(1, preg_match('/^\((.+)\)\((.+)\)$/u', $l[0], $m));
            $part($p, $l, $this->times($this->complex($m[1]), $this->complex($m[2])));
        });
        $bothParts = [];
        $this->each('cx_divide', function (array $p, array $l) use (&$bothParts): void {
            // Whatever the quotient is, the divisor times it gives the first number back: find it by trying every a + bi.
            $this->assertSame(1, preg_match('/^\((.+)\) ÷ \((.+)\)$/u', $l[0], $m));
            $found = [];
            for ($a = -6; $a <= 6; $a++) {
                for ($b = -6; $b <= 6; $b++) {
                    if ($this->times($this->complex($m[2]), [(float)$a, (float)$b]) == $this->complex($m[1])) {
                        $found[] = [$a, $b];
                    }
                }
            }
            $this->assertCount(1, $found, $p['prompt']);
            $this->near(end($l) === 'a = ?' ? $found[0][0] : $found[0][1], $p);
            $bothParts[end($l)] = true;
        });
        $this->assertCount(2, $bothParts);
        $this->each('cx_conjugate', function (array $p, array $l): void {
            if (preg_match('/^\|(.+)\| = \?$/u', $l[0], $m) === 1) {
                $this->near(hypot(...$this->complex($m[1])), $p);
                return;
            }
            $this->assertSame(1, preg_match('/^\((.+)\)\((.+)\) = \?$/u', $l[0], $m));
            $product = $this->times($this->complex($m[1]), $this->complex($m[2]));
            $this->assertSame(0.0, $product[1]);
            $this->near($product[0], $p);
        });
        $this->each('cx_quadratic', function (array $p, array $l): void {
            // Put a ± bi into the quadratic, with every b (or a) that might go with the answer: exactly one pair gives 0.
            preg_match('/^x² ([+−]) (\d+)x \+ (\d+)$/u', explode(' = ', $l[0])[0], $m);
            $b = (float)$m[2] * ($m[1] === '−' ? -1 : 1);
            $c = (float)$m[3];
            $fits = [];
            for ($other = -8; $other <= 8; $other++) {
                $z = $l[2] === 'a = ?' ? [$this->answer($p), (float)$other] : [(float)$other, $this->answer($p)];
                $square = $this->times($z, $z);
                if ($z[1] > 0 && $square[0] + $b * $z[0] + $c == 0.0 && $square[1] + $b * $z[1] == 0.0) {
                    $fits[] = $z;
                }
            }
            $this->assertCount(1, $fits, $p['prompt']);
        });
    }

    /** "log₂ 8", "log₁₀ (1/8)", "log₅ √5", "log₂ 8⁵": its value by PHP's log. */
    private function logValue(string $text): float
    {
        $this->assertSame(1, preg_match('/^log([₀-₉]+) (.+)$/u', $text, $m), "cannot read '$text'");
        return log($this->v($m[2])) / log((float)strtr($m[1], self::SUB));
    }

    public function testExponentialsAndLogarithms(): void
    {
        foreach (['exp_same_base', 'exp_match_bases', 'exp_both'] as $skill) {
            $this->each($skill, function (array $p, array $l): void {
                [$left, $right] = explode(' = ', str_replace(',', '', $l[0]));
                $x = $this->answer($p) === (float)(int)$this->answer($p) ? $this->answer($p) : $this->v(str_replace('-', '−', $p['typed']));
                $this->assertEqualsWithDelta(1.0, $this->v($left, ['x' => $x]) / $this->v($right, ['x' => $x]), 1e-9, $p['prompt'] . ' -> ' . $p['typed']);
            });
        }
        $this->each('exp_growth', function (array $p, array $l): void {
            [$start, $every] = $this->numbers($l[0]);
            [$after] = $this->numbers($l[1]);
            $amount = $start;
            for ($t = $every; $t <= $after; $t += $every) {
                $amount = str_contains($l[0], 'doubles') ? $amount * 2 : (str_contains($l[0], 'triples') ? $amount * 3 : $amount / 2);
            }
            $this->assertGreaterThan($every, $after);
            $this->near($amount, $p);
        });

        foreach (['log_meaning', 'log_fractions'] as $skill) {
            $this->each($skill, fn(array $p, array $l) => $this->near($this->logValue(str_replace(',', '', substr($l[0], 0, -strlen(' = ?')))), $p));
        }
        $this->each('log_add', function (array $p, array $l): void {
            [$a, $b] = explode(' + ', substr($l[0], 0, -strlen(' = ?')));
            $this->near($this->logValue($a) + $this->logValue($b), $p);
        });
        $this->each('log_subtract', function (array $p, array $l): void {
            [$a, $b] = explode(' − ', str_replace(',', '', substr($l[0], 0, -strlen(' = ?'))));
            $this->near($this->logValue($a) - $this->logValue($b), $p);
        });
        $this->each('log_power', function (array $p, array $l): void {
            if (count($l) === 1) {
                $this->near($this->logValue(substr($l[0], 0, -strlen(' = ?'))), $p);
                return;
            }
            // log x is given: make an x that has that log, and take the log asked for.
            $this->assertSame(1, preg_match('/^log([₀-₉]+) x = (\d+)$/u', $l[0], $m));
            $x = (float)strtr($m[1], self::SUB) ** (int)$m[2];
            $asked = substr($l[1], 0, -strlen(' = ?'));
            $this->near($this->logValue(str_contains($asked, '√x') ? str_replace('√x', '√(' . $x . ')', $asked) : (string)preg_replace('/x(?=[⁰¹²³⁴⁵⁶⁷⁸⁹])/u', '(' . $x . ')', $asked)), $p);
        });
        $this->each('log_solve', function (array $p, array $l): void {
            [$left, $right] = explode(' = ', $l[0]);
            $left = str_starts_with($left, 'logₓ') ? 'log' . strtr($p['typed'], array_flip(self::SUB)) . substr($left, strlen('logₓ')) : str_replace('x', '(' . $p['typed'] . ')', $left);
            $this->assertEqualsWithDelta((float)$right, $this->logValue($left), 1e-9, $p['prompt']);
        });
        $this->each('log_change_base', function (array $p, array $l): void {
            $logs = explode(' × ', substr($l[0], 0, -strlen(' = ?')));
            $this->near(array_product(array_map([$this, 'logValue'], $logs)), $p);
        });
    }

    public function testSequencesAndSeries(): void
    {
        /** The terms of a sequence written "3, 7, 11, ...", continued to $count terms. */
        $continued = function (string $listed, int $count): array {
            $terms = $this->numbers($listed);
            $arithmetic = abs(($terms[2] - $terms[1]) - ($terms[1] - $terms[0])) < 1e-9;
            if (!$arithmetic) {
                $this->assertEqualsWithDelta($terms[1] * $terms[1], $terms[0] * $terms[2], 1e-9, $listed);
            }
            for ($i = count($terms); $i < $count; $i++) {
                $terms[] = $arithmetic ? $terms[$i - 1] + ($terms[1] - $terms[0]) : $terms[$i - 1] * ($terms[1] / $terms[0]);
            }
            return array_slice($terms, 0, $count);
        };
        foreach (['seq_arith_nth', 'seq_geo_nth'] as $skill) {
            $this->each($skill, function (array $p, array $l) use ($continued): void {
                $n = (int)$this->numbers($l[1])[0];
                $this->near($continued($l[0], $n)[$n - 1], $p);
            });
        }
        foreach (['seq_arith_sum', 'seq_geo_sum'] as $skill) {
            $this->each($skill, function (array $p, array $l) use ($continued): void {
                if (count($l) === 2) {
                    $this->near(array_sum($continued($l[0], (int)$this->numbers($l[1])[0])), $p);
                    return;
                }
                // "a + b + c + ... + last = ?": carry on until the last term is reached.
                [$shown, $last] = explode(' + ... + ', substr(str_replace(',', '', $l[0]), 0, -strlen(' = ?')));
                $terms = $continued(str_replace(' + ', ', ', $shown), 400);
                $at = array_search((float)$last, $terms, false);
                $this->assertNotFalse($at, $p['prompt']);
                $this->near(array_sum(array_slice($terms, 0, $at + 1)), $p);
            });
        }
        $this->each('seq_infinite', function (array $p, array $l) use ($continued): void {
            if (count($l) === 1) {
                $this->near(array_sum($continued(str_replace(' + ', ', ', explode(' + ...', $l[0])[0]), 200)), $p);
                return;
            }
            $this->assertSame(1, preg_match('/first term (\d+) and ratio (−?\d+\/\d+)\./u', $l[0], $m));
            $ratio = $this->v($m[2]);
            $this->assertLessThan(1, abs($ratio));
            $sum = 0.0;
            for ($i = 0, $term = (float)$m[1]; $i < 400; $i++, $term *= $ratio) {
                $sum += $term;
            }
            $this->near($sum, $p);
        });
        $this->each('seq_sigma', function (array $p, array $l): void {
            [$from, $to] = $this->numbers($l[1]);
            $sum = 0.0;
            for ($k = (int)$from; $k <= (int)$to; $k++) {
                $sum += $this->v(substr($l[0], strlen('Σ ')), ['k' => $k]);
            }
            $this->near($sum, $p);
        });
    }

    public function testTrigonometry(): void
    {
        $this->each('trig_sohcahtoa', function (array $p, array $l): void {
            [$o, $a, $h] = $this->numbers($l[1]);
            $this->assertEqualsWithDelta($h * $h, $o * $o + $a * $a, 1e-9, $p['prompt']);
            $angle = atan2($o, $a);
            $this->near(['sin A = ?' => sin($angle), 'cos A = ?' => cos($angle), 'tan A = ?' => tan($angle)][$l[2]], $p);
        });
        $this->each('trig_find_side', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/(sin|cos|tan) A = (\d+)\/(\d+) and the (hypotenuse|side next to A|side opposite A) is (\d+)\./', $l[0], $m));
            $angle = ['sin' => 'asin', 'cos' => 'acos', 'tan' => 'atan'][$m[1]]($m[2] / $m[3]);
            // A triangle with hypotenuse 1 has these sides; scale it to fit the side that is given.
            $sides = ['hypotenuse' => 1.0, 'side next to A' => cos($angle), 'side opposite A' => sin($angle)];
            $asked = trim(substr($l[1], strlen('The ')), ' =?');
            $this->near($sides[$asked] * (int)$m[5] / $sides[$m[4]], $p);
        });
        foreach (['trig_special', 'trig_unit_circle'] as $skill) {
            $this->each($skill, function (array $p, array $l): void {
                $this->assertSame(1, preg_match('/^(sin|cos|tan) (\d+)° = \?$/u', $l[0], $m));
                $this->near($m[1](deg2rad((float)$m[2])), $p);
                $this->assertSame('sqrt', $p['input']);
            });
        }
        foreach (Algebra2Skills::EXACT as $degrees => $values) {
            foreach (['sin', 'cos', 'tan'] as $i => $f) {
                if ($values[$i] !== null) {
                    $this->assertEqualsWithDelta($f(deg2rad($degrees)), (int)LightningSkills::normalizeValue($values[$i]) / 1000, 0.00051, "$f $degrees");
                } else {
                    $this->assertContains($degrees, [90, 270]);
                }
            }
        }
        $this->each('trig_radians', function (array $p, array $l): void {
            if (preg_match('/^(\d*)π(?:\/(\d+))? radians = \?°$/u', $l[0], $m) === 1) {
                $this->near(rad2deg(($m[1] === '' ? 1 : (int)$m[1]) * M_PI / (int)($m[2] ?? 1 ?: 1)), $p);
            } else {
                $this->near(deg2rad($this->numbers($l[0])[0]) / M_PI, $p);
            }
        });
        $this->each('trig_pythagorean', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/(sin|cos) A = (\d+)\/(\d+)\.$/', $l[0], $m));
            $angle = $m[1] === 'sin' ? asin($m[2] / $m[3]) : acos($m[2] / $m[3]);
            if (str_contains($l[0], 'between 90° and 180°')) {
                $angle = M_PI - $angle;
            }
            $this->near(substr($l[1], 0, 3)($angle), $p);
        });
        $this->each('trig_waves', function (array $p, array $l): void {
            $y = function (float $degrees) use ($l): float {
                $rule = (string)preg_replace('/(sin|cos) x/', '$1(x)', $this->rule($l[0]));
                $this->assertSame(1, preg_match('/^(?:(\d+) )?(sin|cos)\((.+)\)(.*)$/u', $rule, $m), $rule);
                return ($m[1] === '' ? 1 : (int)$m[1]) * $m[2](deg2rad($this->v(str_replace('x', '(' . $degrees . ')', (string)preg_replace('/(\d)x/', '$1*x', $m[3])))))
                     + ($m[4] === '' ? 0 : $this->v('0' . $m[4]));
            };
            if (str_starts_with($l[1], 'Period')) {
                $period = $this->answer($p);
                foreach ([0, 35, 100, 250] as $x) {
                    $this->assertEqualsWithDelta($y($x), $y($x + $period), 1e-9, $p['prompt']);
                }
                // ... and it does not already repeat in half or a third of that.
                $this->assertNotEqualsWithDelta($y(13), $y(13 + $period / 2), 1e-6, $p['prompt']);
                $this->assertNotEqualsWithDelta($y(13), $y(13 + $period / 3), 1e-6, $p['prompt']);
                return;
            }
            $ys = array_map($y, range(0, 360, 0.5));
            $this->near(['Largest value of y?' => max($ys), 'Smallest value of y?' => min($ys), 'Amplitude?' => (max($ys) - min($ys)) / 2][$l[1]], $p);
        });
        $this->each('trig_cosine_law', function (array $p, array $l): void {
            [$a, $b, $angle] = $this->numbers($l[0]);
            // Put the triangle on a grid and measure the third side.
            $this->near(hypot($b * cos(deg2rad($angle)) - $a, $b * sin(deg2rad($angle))), $p);
        });
        $this->each('trig_area', function (array $p, array $l): void {
            [$a, $b, $angle] = $this->numbers($l[0]);
            // Half the base times the height.
            $this->near($a * ($b * sin(deg2rad($angle))) / 2, $p);
        });
    }

    /** The matrices written in a prompt, a row to a line. @return array<int,array<int,array<int,float>>> */
    private function matrices(array $lines): array
    {
        $all = [];
        $current = [];
        foreach ($lines as $line) {
            if (preg_match('/^\[ (.+) \]$/u', $line, $m) === 1) {
                $current[] = array_map(fn(string $n): float => $n === 'k' ? NAN : $this->v($n), preg_split('/[ \x{00A0}]+/u', $m[1]));
            } elseif ($current !== []) {
                $all[] = $current;
                $current = [];
            }
        }
        return $current === [] ? $all : [...$all, $current];
    }

    /** "Row 2, column 1 of ..." or "... row 2, column 1?": [1, 0]. @return array{0:int,1:int} */
    private function place(string $line): array
    {
        $this->assertSame(1, preg_match('/row (\d), column (\d)/i', $line, $m), $line);
        return [(int)$m[1] - 1, (int)$m[2] - 1];
    }

    private function product(array $a, array $b): array
    {
        $out = [];
        foreach ($a as $i => $row) {
            foreach (array_keys($b[0]) as $j) {
                $out[$i][$j] = array_sum(array_map(static fn(float $x, array $bRow): float => $x * $bRow[$j], $row, $b));
            }
        }
        return $out;
    }

    public function testMatrices(): void
    {
        $this->assertEquals([[19, 22], [43, 50]], $this->product([[1, 2], [3, 4]], [[5, 6], [7, 8]]));
        $this->each('mat_entry', function (array $p, array $l): void {
            [$i, $j] = $this->place(end($l));
            $this->near($this->matrices($l)[0][$i][$j], $p);
        });
        $this->each('mat_add', function (array $p, array $l): void {
            [$a, $b] = $this->matrices($l);
            [$i, $j] = $this->place(end($l));
            $this->assertContains($l[2], ['+', '−']);
            $this->near($l[2] === '+' ? $a[$i][$j] + $b[$i][$j] : $a[$i][$j] - $b[$i][$j], $p);
        });
        $this->each('mat_scalar', function (array $p, array $l): void {
            $m = $this->matrices($l);
            [$i, $j] = $this->place(end($l));
            if (count($m) === 2) {
                $this->assertSame(1, preg_match('/of (\d+)A − B\?$/u', end($l), $k));
                $this->near((int)$k[1] * $m[0][$i][$j] - $m[1][$i][$j], $p);
            } else {
                $this->near($this->numbers($l[0])[0] * $m[0][$i][$j], $p);
            }
        });
        $this->each('mat_det', function (array $p, array $l): void {
            [[[$a, $b], [$c, $d]]] = $this->matrices($l);
            $this->near($a * $d - $b * $c, $p);
        });
        $this->each('mat_vector', function (array $p, array $l): void {
            [$m, $column] = $this->matrices($l);
            $this->near($this->product($m, $column)[str_starts_with(end($l), 'Top') ? 0 : 1][0], $p);
        });
        $this->each('mat_multiply', function (array $p, array $l): void {
            [$a, $b] = $this->matrices($l);
            [$i, $j] = $this->place(end($l));
            $this->near($this->product($a, $b)[$i][$j], $p);
        });
        $this->each('mat_inverse', function (array $p, array $l): void {
            // Find the inverse by trying: the matrix of whole numbers that multiplies with this one to give the identity.
            [$m] = $this->matrices($l);
            [$i, $j] = $this->place(end($l));
            $this->assertEquals(1, $m[0][0] * $m[1][1] - $m[0][1] * $m[1][0], $p['prompt']);
            $columns = [];
            foreach ([[1.0, 0.0], [0.0, 1.0]] as $n => $unit) {
                for ($x = -40; $x <= 40; $x++) {
                    for ($y = -40; $y <= 40; $y++) {
                        if ($m[0][0] * $x + $m[0][1] * $y == $unit[0] && $m[1][0] * $x + $m[1][1] * $y == $unit[1]) {
                            $columns[$n][] = [$x, $y];
                        }
                    }
                }
                $this->assertCount(1, $columns[$n] ?? [], $p['prompt']);
            }
            $this->near($columns[$j][0][$i], $p);
        });
        $this->each('mat_singular', function (array $p, array $l): void {
            [[[$a, $b], [$c, $d]]] = $this->matrices($l);
            $k = $this->answer($p);
            [$a, $d] = [is_nan($a) ? $k : $a, is_nan($d) ? $k : $d];
            $this->assertEqualsWithDelta(0.0, $a * $d - $b * $c, 1e-9, $p['prompt']);
            $this->assertStringContainsString('k', $p['prompt']);
        });
    }

    public function testConicSections(): void
    {
        foreach (['con_circle_center', 'con_circle_complete'] as $skill) {
            $this->each($skill, function (array $p, array $l): void {
                // The centre is where the left side less the right is smallest, and there it is −r².
                [$left, $right] = explode(' = ', $l[0]);
                $least = INF;
                $center = [0, 0];
                for ($x = -12; $x <= 12; $x++) {
                    for ($y = -12; $y <= 12; $y++) {
                        $value = $this->v($left, ['x' => $x, 'y' => $y]) - (float)$right;
                        if ($value < $least) {
                            [$least, $center] = [$value, [$x, $y]];
                        }
                    }
                }
                $this->near(['h = ?' => $center[0], 'k = ?' => $center[1], 'Radius?' => sqrt(-$least)][end($l)], $p);
            });
        }

        /**
         * For a parabola (side² = 4p × other side), a focus and a directrix are right when a point of the curve is
         * as far from one as from the other. $curve gives a point of the curve; the answer is the focus's or the
         * directrix's place along the axis, and the vertex is half way between the two.
         */
        $equidistant = function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/^(.+)² = (−?\d+)(.+)$/u', $l[0], $m), $p['prompt']);
            $upward = str_contains($m[1], 'x');                    // x is squared: the axis is vertical
            $across = $this->integersWhere([trim($m[1], '()') . ' = 0'], -60, 60, $upward ? 'x' : 'y')[0];
            $along = $this->integersWhere([trim($m[3], '()') . ' = 0'], -60, 60, $upward ? 'y' : 'x')[0];
            $fourP = $this->v($m[2]);
            // A point of the curve: 4p across from the axis, 4p along from the vertex.
            $point = [$across + $fourP, $along + $fourP];
            $focusAsked = str_starts_with($l[1], 'Focus');
            $focus = $focusAsked ? $this->answer($p) : 2 * $along - $this->answer($p);
            $directrix = 2 * $along - $focus;
            $this->assertEqualsWithDelta(hypot($point[0] - $across, $point[1] - $focus), abs($point[1] - $directrix), 1e-9, $p['prompt'] . ' -> ' . $p['typed']);
            $this->assertNotEquals($focus, $directrix);
            // The line it asks about is named for the right axis.
            $this->assertStringContainsString($focusAsked ? ($upward ? '(' . ($across < 0 ? '−' : '') . abs($across) . ', ?)' : '(?, ' . ($across < 0 ? '−' : '') . abs($across) . ')') : ($upward ? 'y = ?' : 'x = ?'), $l[1]);
        };
        $this->each('con_focus', $equidistant);
        $this->each('con_directrix', $equidistant);
        $this->each('con_parabola_moved', $equidistant);
        $this->each('con_focus_fraction', function (array $p, array $l): void {
            // The point of y = ax² above x = 1 is as far from the focus (0, f) as from the directrix y = −f.
            $height = $this->v($this->rule($l[0]), ['x' => 1]);
            $f = str_starts_with($l[1], 'Focus') ? $this->v(str_replace('-', '−', $p['typed'])) : -$this->v(str_replace('-', '−', $p['typed']));
            $this->assertGreaterThan(0, $f);
            $this->assertEqualsWithDelta(hypot(1, $height - $f), $height + $f, 1e-9, $p['prompt'] . ' -> ' . $p['typed']);
        });

        $this->each('con_ellipse_axes', function (array $p, array $l): void {
            [$underX, $underY] = $this->numbers($l[0]);
            $this->assertNotEquals($underX, $underY);
            if (str_starts_with($l[1], 'It crosses')) {
                $on = str_contains($l[1], 'x-axis') ? ['x' => $this->answer($p), 'y' => 0] : ['x' => 0, 'y' => $this->answer($p)];
                $this->assertTrue($this->holds($l[0], $on), $p['prompt']);
                return;
            }
            // The widest and the narrowest the curve gets.
            $across = [2 * sqrt($underX), 2 * sqrt($underY)];
            $this->near(str_contains($l[1], 'major') ? max($across) : min($across), $p);
        });
        $this->each('con_ellipse_foci', function (array $p, array $l): void {
            [$underX, $underY] = $this->numbers($l[0]);
            $long = sqrt(max($underX, $underY));
            $short = sqrt(min($underX, $underY));
            $asked = $this->answer($p);
            $c = str_contains($l[1], 'each focus') ? $asked : (str_contains($l[1], 'between') ? $asked / 2 : null);
            if ($c === null) {
                $this->near(2 * $long, $p);
                return;
            }
            // From the end of the short axis and from the end of the long one, the two distances to the foci add to the same.
            $this->assertEqualsWithDelta(2 * hypot($short, $c), ($long - $c) + ($long + $c), 1e-9, $p['prompt']);
            $this->assertLessThan($long, $c);
        });
        $this->each('con_hyperbola', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/^([xy])²\/(\d+) − [xy]²\/(\d+) = 1$/u', $l[0], $m));
            $a = sqrt((float)$m[2]);
            $b = sqrt((float)$m[3]);
            $first = $m[1];
            $second = $first === 'x' ? 'y' : 'x';
            // A point of the curve, twice as far out as where it crosses its axis.
            $point = [$first => 2 * $a, $second => $b * sqrt(3)];
            $this->assertTrue(abs($this->v(explode(' = ', $l[0])[0], $point) - 1) < 1e-9);
            if (str_contains($l[1], 'each focus')) {
                $c = $this->answer($p);
                $this->assertEqualsWithDelta(2 * $a, abs(hypot($point[$first] - $c, $point[$second]) - hypot($point[$first] + $c, $point[$second])), 1e-9, $p['prompt']);
            } elseif (str_starts_with($l[1], 'It crosses')) {
                $this->assertStringContainsString($first . '-axis', $l[1]);
                $this->assertTrue($this->holds($l[0], [$first => $this->answer($p), $second => 0]), $p['prompt']);
            } else {
                // Far away the curve runs along its asymptote.
                $far = 1e7;
                $y = $first === 'x' ? $b * sqrt($far * $far / ($a * $a) - 1) : $a * sqrt($far * $far / ($b * $b) + 1);
                $this->assertEqualsWithDelta($y / $far, $this->v(str_replace('-', '−', $p['typed'])), 1e-6, $p['prompt']);
            }
        });
    }

    public function testContestAlgebra(): void
    {
        $this->each('ct_reciprocal', function (array $p, array $l): void {
            // Solve for x itself, and work the question out with it.
            [$k] = array_slice($this->numbers($l[0]), -1);
            $x = str_starts_with($l[0], 'x +') ? ($k + sqrt($k * $k - 4)) / 2 : ($k + sqrt($k * $k + 4)) / 2;
            $this->assertTrue($this->holds($l[0], ['x' => $x]));
            $this->near($this->v(substr($l[1], 0, -strlen(' = ?')), ['x' => $x]), $p);
        });
        $this->each('ct_sum_product', function (array $p, array $l): void {
            [$sum] = $this->numbers($l[0]);
            [$product] = $this->numbers($l[1]);
            $x = ($sum + sqrt($sum * $sum - 4 * $product)) / 2;
            $this->near($this->v(substr($l[2], 0, -strlen(' = ?')), ['x' => $x, 'y' => $sum - $x]), $p);
        });
        $this->each('ct_rectangle', function (array $p, array $l): void {
            $found = [];
            for ($x = 1; $x <= 150; $x++) {
                for ($y = 1; $y <= 150; $y++) {
                    if ($this->v(explode(' = ', $l[1])[0], ['x' => $x, 'y' => $y]) == (float)explode(' = ', $l[1])[1]) {
                        $found[] = ['x' => $x, 'y' => $y];
                    }
                }
            }
            $this->assertCount(1, $found, $p['prompt']);
            $this->near($found[0][$l[2][0]], $p);
        });
        $this->each('ct_vieta', function (array $p, array $l): void {
            // The two solutions themselves, by the quadratic formula.
            $at = fn(int $x): float => $this->v(explode(' = ', $l[1])[0], ['x' => $x]);
            $c = $at(0);
            $b = $at(1) - 1 - $c;
            $r = (-$b + sqrt($b * $b - 4 * $c)) / 2;
            $s = (-$b - sqrt($b * $b - 4 * $c)) / 2;
            $asked = strtr(substr($l[2], 0, -strlen(' = ?')), ['rs' => 'r×s', 'r²s' => 'r²×s']);
            $this->near($this->v($asked, ['r' => $r, 's' => $s]), $p);
        });
        $factorial = static fn(int $n): float => (float)array_product(range(1, max(1, $n)));
        $this->each('ct_factorial', function (array $p, array $l) use ($factorial): void {
            if (preg_match('/choose (\d+) things from (\d+)/', $l[0], $m) === 1) {
                // Count them: every way of ticking $m[1] of $m[2] boxes.
                $ways = 0;
                for ($mask = 0; $mask < 2 ** (int)$m[2]; $mask++) {
                    $ways += (int)(substr_count(decbin($mask), '1') === (int)$m[1]);
                }
                $this->near($ways, $p);
                return;
            }
            $this->near($this->v((string)preg_replace_callback('/(\d+)!/', static fn(array $f): string => (string)$factorial((int)$f[1]), substr($l[0], 0, -strlen(' = ?')))), $p);
        });
        /** A power of (ax + b) multiplied out: its coefficients, constant first. */
        $expanded = function (string $text): array {
            $this->assertSame(1, preg_match('/^\((.+)\)([²³⁴⁵⁶])/u', $text, $m), $text);
            $b = $this->v($m[1], ['x' => 0]);
            $a = $this->v($m[1], ['x' => 1]) - $b;
            $coefficients = [1.0];
            for ($i = 0; $i < (int)strtr($m[2], self::SUP); $i++) {
                $next = array_fill(0, count($coefficients) + 1, 0.0);
                foreach ($coefficients as $power => $c) {
                    $next[$power] += $c * $b;
                    $next[$power + 1] += $c * $a;
                }
                $coefficients = $next;
            }
            return $coefficients;
        };
        $this->each('ct_binomial', function (array $p, array $l) use ($expanded): void {
            $this->assertSame(1, preg_match('/^Coefficient of x([²³⁴⁵⁶]?) = \?$/u', $l[1], $m));
            $this->near($expanded($l[0])[$m[1] === '' ? 1 : (int)strtr($m[1], self::SUP)], $p);
        });
        $this->each('ct_coefficients', function (array $p, array $l) use ($expanded): void {
            $this->near(str_contains($l[1], 'constant') ? $expanded($l[0])[0] : array_sum($expanded($l[0])), $p);
        });
    }

    // ---- playing ------------------------------------------------------------------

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

    public function testEveryLevelIsOpenFromTheStartAndARoundIsSavedUnderItsKey(): void
    {
        $levels = Algebra2Skills::levels();
        $progress = LightningManagement::algebraProgress($this->eve->id, 'algebra2');
        $this->assertSame([1, 0, 101], [$progress['current'], $progress['done'], count($progress['levels'])]);
        $this->assertSame([true], array_values(array_unique(array_column($progress['levels'], 'open'))));

        // The browser is told what to type with, and never the answer or a way of typing it.
        $store = [];
        $round = LightningManagement::startRound($this->eve, ['alg2_trig_special'], $store, 1000.0);
        $this->assertSame('alg2_trig_special', $round['skills']);
        foreach ($round['problems'] as $shown) {
            $this->assertSame(['type', 'prompt', 'hash', 'input'], array_keys($shown));
        }

        // The last level, without having played any other.
        $result = $this->play($this->eve, $levels[100], 50.0, 1);
        $this->assertSame([55000, true], [$result['time_ms'], $result['saved']]);
        $this->assertSame($levels[100], pdo()->query('SELECT skills FROM lightning_rounds')->fetchColumn());
        $progress = LightningManagement::algebraProgress($this->eve->id, 'algebra2');
        $this->assertSame([1, 1], [$progress['current'], $progress['done']]);
        $this->assertSame(55000, $progress['levels'][100]['best_ms']);

        // Algebra itself still opens in order, and neither course's rounds count for the other or for lightning.
        $this->assertSame([1, 0], [LightningManagement::algebraProgress($this->eve->id)['current'], LightningManagement::algebraProgress($this->eve->id)['done']]);
        $this->assertFalse(LightningManagement::algebraProgress($this->eve->id)['levels'][1]['open']);
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([1, 101, 0, 0, 0], [$counts['algebra2_levels'], $counts['algebra2_levels_of'], $counts['algebra_levels'], $counts['lightning_rounds'], $counts['game_levels']]);
        $this->assertSame(1, $counts['algebra2_unit_contest']);
        $this->assertSame(7, $counts['algebra2_unit_contest_of']);
        $this->assertArrayHasKey('algebra2_first', TrophyManagement::wonBy($this->eve->id));
        $this->assertArrayNotHasKey('algebra_first', TrophyManagement::wonBy($this->eve->id));
        $this->assertArrayNotHasKey('algebra2_10', TrophyManagement::wonBy($this->eve->id));
        $this->play($this->dean, 'alg_plug_in', 30.0);
        $this->assertSame([0, 1], [TrophyManagement::countsFor($this->dean->id)['algebra2_levels'], TrophyManagement::countsFor($this->dean->id)['algebra_levels']]);

        $this->assertStringContainsString('Algebra II level 101: Sum of the coefficients', LightningUI::historyHtml('/eve', (array)UserManagement::findById($this->eve->id), $this->eve->id));
        $this->assertStringContainsString('href="/eve/algebra2/?level=101">Play</a>', LightningUI::historyHtml('/eve', (array)UserManagement::findById($this->eve->id), $this->eve->id));
    }

    public function testThePagesAreAtAlgebra2AndLeadToAlgebraAndBack(): void
    {
        $map = AlgebraUI::gameHtml('/eve', $this->eve->id, 0, 'algebra2');
        $this->assertStringContainsString('<h1>Algebra II</h1>', $map);
        $this->assertStringContainsString('Level 1 of 101', $map);
        $this->assertStringContainsString('href="/eve/algebra2/?level=1">Start Algebra II</a>', $map);
        $this->assertStringContainsString('href="/eve/algebra2/learn/?skill=alg2_fx_notation">Learn this skill</a>', $map);
        $this->assertStringContainsString('Unit 16: Contest algebra', $map);
        $this->assertStringNotContainsString('Not open yet', $map);
        $this->assertSame(101, substr_count($map, '>Play</a>'));
        $this->assertStringContainsString('href="/eve/algebra/">Go to Algebra</a>', $map);
        $this->assertStringContainsString('href="/eve/algebra2/levels/"', $map);
        $this->assertStringContainsString('href="/eve/algebra2/">Go on to Algebra II</a>', AlgebraUI::gameHtml('/eve', $this->eve->id));
        $this->assertStringContainsString('There is no level 102', AlgebraUI::gameHtml('/eve', $this->eve->id, 102, 'algebra2'));

        // Both courses lead to Honors Geometry, for whoever may open it: a guest and 7th grade up, not a fourth grader.
        $geometry = 'href="/eve/puzzle-game/?set=geo">Go to Honors Geometry: Hardest Parts</a>';
        $this->assertStringContainsString($geometry, AlgebraUI::gameHtml('/eve', 0));
        $this->assertStringContainsString($geometry, AlgebraUI::gameHtml('/eve', 0, 0, 'algebra2'));
        foreach ([4 => false, 6 => false, 7 => true, 9 => true, 12 => true] as $grade => $linked) {
            pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?')->execute([$grade, $this->dean->id]);
            foreach (['algebra', 'algebra2'] as $course) {
                $this->assertSame($linked, str_contains(AlgebraUI::gameHtml('/eve', $this->dean->id, 0, $course), $geometry), "grade $grade, $course");
            }
        }

        $cosines = AlgebraCourses::levelOf('alg2_trig_cosine_law');
        $level = AlgebraUI::gameHtml('/eve', $this->eve->id, $cosines, 'algebra2');
        $this->assertStringContainsString('<h1>Level ' . $cosines . ': The law of cosines</h1>', $level);
        $this->assertStringContainsString('name="skills[]" value="alg2_trig_cosine_law" checked', $level);
        $this->assertStringContainsString('href="/eve/algebra2/">All levels</a>', $level);
        $this->assertStringNotContainsString('open the next level', $level);

        $html = AlgebraUI::resultHtml('/eve', $this->play($this->eve, 'alg2_fx_notation', 40.0), $this->eve->id);
        $this->assertStringContainsString('Level 1 complete!', $html);
        $this->assertStringContainsString('href="/eve/algebra2/?level=2">Next level: Plug in a negative</a>', $html);
        $this->assertStringContainsString('You finished Algebra II!', AlgebraUI::resultHtml('/eve', $this->play($this->eve, 'alg2_ct_coefficients', 40.0), $this->eve->id));

        $lesson = AlgebraUI::learnHtml('/eve', 'alg2_con_directrix', $this->eve->id, 'algebra2');
        $this->assertStringContainsString('<h1>Parabola: directrix</h1>', $lesson);
        $this->assertStringContainsString('Algebra II · Level', $lesson);
        $this->assertStringContainsString('Unit 15: Conic sections', $lesson);
        $this->assertStringContainsString('Directrix: y = −3', $lesson);
        $this->assertStringContainsString('href="/eve/algebra2/worksheet/?skill=alg2_con_directrix">Print a worksheet</a>', $lesson);
        $this->assertStringContainsString('<h1>Algebra II</h1><p class="empty">There is no level by that name.', AlgebraUI::learnHtml('/eve', 'nope', $this->eve->id, 'algebra2'));
        $this->assertStringContainsString('name="skill" value="alg2_log_solve"', AlgebraUI::worksheetFormHtml('/eve', 'alg2_log_solve', 'algebra2'));

        $board = AlgebraUI::boardHtml('/eve', $this->dean->id, SiteUI::leaderboardTabsHtml('/eve', 'algebra2'), 0, 'algebra2');
        $this->assertStringContainsString('<h1>Algebra II Levels</h1>', $board);
        $this->assertStringContainsString('href="/eve/algebra2/levels/" aria-current="page">Algebra II Levels</a>', $board);
        $this->assertStringContainsString('Eve', $board);
        $one = AlgebraUI::boardHtml('/eve', $this->dean->id, '', 101, 'algebra2');
        $this->assertStringContainsString('<h2>Level 101: Sum of the coefficients</h2>', $one);
        $this->assertStringContainsString('href="/eve/algebra2/?level=101">Play this level</a>', $one);

        $this->assertSame(['page' => 'algebra2'], SiteResolver::parseSitePath('algebra2/'));
        $this->assertSame(['page' => 'algebra2_learn'], SiteResolver::parseSitePath('algebra2/learn'));
        $this->assertSame(['page' => 'algebra2_levels'], SiteResolver::parseSitePath('algebra2/levels/'));
        $this->assertSame(['page' => 'algebra2_worksheet'], SiteResolver::parseSitePath('algebra2/worksheet'));
        $this->assertNull(SiteResolver::parseSitePath('algebra2/history'));
        $this->assertSame('/eve/algebra2/?level=3', SiteResolver::algebraUrl('/eve', 3, 'algebra2'));
        $this->assertSame('/eve/algebra/learn/?skill=alg_abc', SiteResolver::algebraLearnUrl('/eve', 'alg_abc'));
        $this->assertTrue(Slugger::isReserved('algebra2'));
    }

    public function testAGuestPlaysAnyLevelAndNothingIsSaved(): void
    {
        $this->assertTrue(LightningManagement::guestMayPlay(['alg2_mat_inverse']));
        $this->assertFalse(LightningManagement::guestMayPlay(['alg2_mat_inverse', 'alg2_mat_det']));
        $map = AlgebraUI::gameHtml('', 0, 0, 'algebra2');
        $this->assertStringContainsString('href="/login.php?next=%2Falgebra2%2F"', $map);
        $this->assertSame(101, substr_count($map, '>Play</a>'));
        $this->assertStringContainsString('Play this level', AlgebraUI::learnHtml('', 'alg2_mat_inverse', 0, 'algebra2'));
        $result = $this->play(null, 'alg2_mat_inverse', 90.0);
        $this->assertSame([false, true], [$result['saved'], $result['guest']]);
        $this->assertSame(0, (int)pdo()->query('SELECT COUNT(*) FROM lightning_rounds')->fetchColumn());
        $this->assertStringContainsString('Next level: When there is no inverse', AlgebraUI::resultHtml('', $result, 0));
    }

    public function testTheHeaderLeadsToAlgebraBelowEighthGradeAndToAlgebraTwoFromThere(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertSame('algebra', SiteUI::algebraCourseFor(null), 'a guest');
        foreach ([0 => null, 3 => null, 4 => 'algebra', 7 => 'algebra', 8 => 'algebra2', 9 => 'algebra2', 10 => 'algebra2', 11 => 'algebra2', 12 => 'algebra2'] as $grade => $course) {
            pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?')->execute([$grade, $this->dean->id]);
            $this->assertSame($course, SiteUI::algebraCourseFor($user($this->dean)), "grade $grade");
            $this->assertSame($course === 'algebra', SiteUI::algebraOfferedTo($user($this->dean)));
        }
        // An AMC class is sent to Algebra II whatever the grades on its accounts.
        pdo()->prepare('UPDATE users SET grade = 4 WHERE id = ?')->execute([$this->dean->id]);
        $this->assertSame('algebra', SiteUI::algebraCourseFor($user($this->dean)));
        $admin = new UserContext((int)pdo()->query('SELECT id FROM users WHERE is_admin = 1')->fetchColumn(), true);
        $class = ClassManagement::create($admin, 'Grade 8 Math', 'GRADE8');
        ClassManagement::move($admin, $this->dean->id, $class);
        $this->assertSame('algebra', SiteUI::algebraCourseFor($user($this->dean)));
        ClassManagement::update($admin, $class, 'Grade 8 Math', 'GRADE8', 'amc');
        $this->assertSame('algebra2', SiteUI::algebraCourseFor($user($this->dean)));
    }

    public function testEveryLevelHasAWorksheetThatIsARealPdfAndEverySignCanBePrinted(): void
    {
        $special = '⁰¹²³⁴⁵⁶⁷⁸⁹ⁿ⁻₀₁₂₃₄₅₆₇₈₉ₓ√→≥≤πΣ−';
        foreach (Algebra2Skills::SKILLS as $key => $skill) {
            $pdf = LightningWorksheet::pdf($key, 12, true);
            $this->assertStringStartsWith('%PDF-', $pdf, $key);
            $this->assertGreaterThan(1500, strlen($pdf), $key);
            $text = $skill['trick'];
            foreach (Algebra2Skills::problems($key, 30) as $problem) {
                $text .= $problem['prompt'];
                [$printed, $answerLine] = LightningWorksheet::algebraPrinted($problem['prompt']);
                $this->assertSame(!str_contains($printed, '____'), $answerLine, $problem['prompt']);
                // The only "?" left is the one that ends a question, after a word or a number.
                $this->assertDoesNotMatchRegularExpression('/[^A-Za-z0-9]\?/u', $printed, $problem['prompt']);
                $this->assertNotSame('', LightningWorksheet::algebraAnswer($problem));
            }
            // Every sign is one the PDF's font has, or one the worksheet raises, lowers or draws.
            foreach (preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) as $char) {
                $this->assertTrue(str_contains($special, $char) || @iconv('UTF-8', 'windows-1252', $char) !== false, "$key: the worksheet cannot print '$char'");
            }
        }
        $this->assertSame(['log₂ x = 5' . "\n" . 'x = ____', false], LightningWorksheet::algebraPrinted("log₂ x = 5\nx = ?"));
        $this->assertSame('−√3/2', LightningWorksheet::algebraAnswer(['prompt' => 'cos 150° = ?', 'typed' => '-sqrt(3)/2']));
        $this->assertSame('k = −4', LightningWorksheet::algebraAnswer(['prompt' => "has no inverse.\nk = ?", 'typed' => '-4']));
    }
}
