<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * Unit 1 of "Hard Algebra II" (HardAlgebra2Algebraic): every inequality and
 * equation is tried at every point of a grid, and every simplified
 * expression is compared with the one it came from by putting numbers in.
 */
final class HardAlgebra2AlgebraicTest extends TestCase
{
    use HardAlgebra2Checks;

    /** The inequalities in 'ineq' all hold at x. */
    private function allHold(array $g, float $x): bool
    {
        foreach ($g['ineq'] as [$left, $sign, $right]) {
            if (!$this->holds($left, $sign, $right, $x)) {
                return false;
            }
        }
        return true;
    }

    /** What 'ineq' says is what the page says, and the marked set is its solutions. */
    private function checkInequality(array $p): void
    {
        $g = $p['given'];
        foreach ($g['ineq'] as [$left, $sign, $right]) {
            $this->assertStringContainsString($left, $p['prompt']);
            $this->assertStringContainsString($right, $p['prompt']);
            $this->assertStringContainsString(" $sign ", $p['prompt']);
        }
        $this->setIs($p, fn(float $x): bool => $this->allHold($g, $x), $this->grid($g['special'] ?? []));
    }

    /** The solutions of 'equation' among the whole numbers, halves and thirds near 0. @return float[] */
    private function solutionsOf(array $equation): array
    {
        $found = [];
        for ($i = -180; $i <= 180; $i++) {
            foreach (array_unique([$i / 6]) as $x) {
                if ($this->holds($equation[0], '=', $equation[1], $x)) {
                    $found[] = $x;
                }
            }
        }
        return $found;
    }

    private function checkEquation(array $p): void
    {
        [$left, $right] = $p['given']['equation'];
        $this->assertStringContainsString("$left = $right", $p['prompt']);
        $found = $this->solutionsOf($p['given']['equation']);
        if (isset($p['choices'])) {
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) == $found);
        } else {
            $this->assertCount(1, $found, $p['prompt']);
            $this->typedIs($p, $found[0]);
        }
    }

    public function testQuadraticInequalities(): void
    {
        $kinds = $this->each('quad_ineq', fn(array $p) => $this->checkInequality($p));
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testAbsoluteValueEquationsAndItsMeaning(): void
    {
        $kinds = $this->each('abs_equations', function (array $p): void {
            $g = $p['given'];
            if (isset($g['equation'])) {
                $this->checkEquation($p);
            } elseif (isset($g['distance'])) {
                // The equation that holds exactly at the two points that far from the number.
                [$a, $d] = $g['distance'];
                $this->onlyTheMarkedOne($p, function (string $c) use ($a, $d): bool {
                    [$left, $right] = explode(' = ', $c);
                    return $this->solutionsOf([$left, $right]) == [(float)($a - $d), (float)($a + $d)];
                });
            } else {
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedIsSameAs($p, $g['expr'], 'x', $g['where']);
                } else {
                    foreach ($g['where'] as $x) {
                        $this->typedIs($p, (float)$this->ev($g['expr'], ['x' => $x]));
                    }
                }
            }
        });
        $this->assertGreaterThanOrEqual(11, count($kinds), implode(', ', $kinds));
    }

    public function testAbsoluteValueInequalities(): void
    {
        $kinds = $this->each('abs_ineq', function (array $p): void {
            $g = $p['given'];
            if (isset($g['ineq'])) {
                $this->checkInequality($p);
                return;
            }
            // From a set (or words) to the inequality: only the marked inequality has exactly those solutions.
            $grid = $this->grid($g['special']);
            $this->onlyTheMarkedOne($p, function (string $c) use ($g, $grid): bool {
                $this->assertSame(1, preg_match('/^(.+) (<|≤|>|≥) (.+)$/u', $c, $m), $c);
                foreach ($grid as $x) {
                    if ($this->holds($m[1], $m[2], $m[3], $x) !== $this->inSet($g['set'], $x)) {
                        return false;
                    }
                }
                return true;
            });
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));

        $kinds = $this->each('abs_compound', fn(array $p) => $this->checkInequality($p));
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testRationalExpressions(): void
    {
        foreach (['rat_simplify' => 9, 'rat_add' => 9, 'complex_fractions' => 8] as $level => $atLeast) {
            $kinds = $this->each($level, function (array $p): void {
                $g = $p['given'];
                if (isset($g['denominator'])) {
                    // Undefined exactly where the denominator on the page is 0.
                    $zeros = array_values(array_filter(range(-12, 12), fn(int $x): bool => abs((float)$this->ev($g['denominator'], ['x' => (float)$x])) < 1e-9));
                    $this->assertStringContainsString('/(' . $g['denominator'] . ')', $p['prompt']);
                    $this->onlyTheMarkedOne($p, function (string $c) use ($zeros): bool {
                        preg_match_all('/−?\d+/u', $c, $m);
                        $said = array_map(static fn(string $n): int => (int)str_replace('−', '-', $n), $m[0]);
                        sort($said);
                        return $said === $zeros;
                    });
                    return;
                }
                if (isset($g['lcd'])) {
                    // Each root as many times as the denominator that has it most.
                    $times = [];
                    foreach ($g['lcd'] as $roots) {
                        foreach (array_count_values($roots) as $root => $count) {
                            $times[$root] = max($times[$root] ?? 0, $count);
                        }
                    }
                    $lcd = static function (float $x) use ($times): float {
                        $value = 1.0;
                        foreach ($times as $root => $count) {
                            $value *= ($x - $root) ** $count;
                        }
                        return $value;
                    };
                    $this->onlyTheMarkedOne($p, function (string $c) use ($lcd): bool {
                        foreach ([-3.7, 0.4, 2.9, 8.3] as $x) {
                            if (abs((float)$this->ev($c, ['x' => $x]) - $lcd($x)) > 1e-6) {
                                return false;
                            }
                        }
                        return true;
                    });
                    return;
                }
                // What is on the page is what 'expr' says (its brackets apart), and the answer is equal to it.
                $plain = static fn(string $s): string => str_replace(['(', ')', '[', ']', ' ', '÷', '/'], '', $s);
                $this->assertStringContainsString($plain($g['expr']), $plain($p['prompt']));
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedIsSameAs($p, $g['expr']);
                } else {
                    $this->typedIs($p, (float)$this->ev($g['expr']));
                }
            });
            $this->assertGreaterThanOrEqual($atLeast, count($kinds), $level . ': ' . implode(', ', $kinds));
        }
    }

    public function testEquationsWithFractions(): void
    {
        $kinds = $this->each('rat_equations', function (array $p): void {
            $g = $p['given'];
            if (isset($g['equation'])) {
                $this->checkEquation($p);
                return;
            }
            // Work: in the time found, the two together do exactly one job.
            [$a, $b] = $g['work'];
            $this->assertStringContainsString("in $a hours", $p['prompt']);
            if (isset($g['together'])) {
                $this->assertEqualsWithDelta(1.0, $g['together'] / $a + $g['together'] / $p['expect']['value'], 1e-12, $p['prompt']);
                $this->typedIs($p, (float)$b);
                $this->assertStringContainsString("in {$g['together']} hours", $p['prompt']);
            } else {
                $t = $p['expect']['value'];
                $this->assertEqualsWithDelta(1.0, $t / $a + $t / $b, 1e-12, $p['prompt']);
                $this->typedIs($p, $t);
            }
        });
        $this->assertGreaterThanOrEqual(6, count($kinds), implode(', ', $kinds));
    }
}
