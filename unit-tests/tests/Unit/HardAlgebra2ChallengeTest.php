<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * The challenge unit of "Hard Algebra II" (HardAlgebra2Challenge): each
 * answer is worked out again from the words on the page: equations by
 * trying every sixtieth and counting changes of sign, powers by logarithms
 * and by multiplying out, the new roots of a quadratic from the old roots
 * themselves (as complex numbers), remainders by long division.
 */
final class HardAlgebra2ChallengeTest extends TestCase
{
    use HardAlgebra2Checks;

    /** The solutions of left = right that are sixtieths between −30 and 30, and how many more times the two sides cross. */
    private function solve(string $left, string $right): array
    {
        $exact = [];
        $crossings = 0;
        $before = null;
        for ($i = -1800; $i <= 1800; $i++) {
            $value = (float)$this->ev($left, ['x' => $i / 60]) - (float)$this->ev($right, ['x' => $i / 60]);
            if (abs($value) < 1e-9) {
                $exact[] = $i / 60;
                $before = null;
                continue;
            }
            if ($before !== null && ($before < 0) !== ($value < 0)) {
                $crossings++;
            }
            $before = $value;
        }
        return [$exact, $crossings];
    }

    public function testAbsoluteValueEquations(): void
    {
        $kinds = $this->each('ch_abs', function (array $p, array $l): void {
            $g = $p['given'];
            [$left, $right] = $g['equation'];
            // What is on the page is the equation meant: bars for the roots of squares that stand in for them.
            $page = "$left = $right";
            do {
                $page = preg_replace('/√\(\(*([^√()]*(?:\([^√()]*\))?[^√()]*?)\)*\^2\)/u', '|$1|', $before = $page);
            } while ($page !== $before);
            $this->assertStringContainsString($g['page'] ?? "$left = $right", $p['prompt']);
            if (isset($g['page'])) {
                $this->assertSame(substr_count($g['page'], '|'), 2 * substr_count($left, '√'), 'as many pairs of bars as roots of squares');
                foreach ([-7.3, -1.25, 0.4, 2.0, 9.6] as $x) {
                    // the page read from the inside out, a pair of bars at a time
                    $text = explode(' = ', $g['page'])[0];
                    while (preg_match('/\|([^|]+)\|/u', $text, $m) === 1) {
                        $text = str_replace($m[0], '(' . abs((float)$this->ev($m[1], ['x' => $x])) . ')', $text);
                    }
                    $this->assertEqualsWithDelta((float)$this->ev($left, ['x' => $x]), (float)$this->ev($text), 1e-9, $g['page']);
                }
            }
            [$exact, $crossings] = $this->solve($left, $right);
            if (!empty($g['count'])) {
                $this->typedIs($p, (float)(count($exact) + $crossings));
                return;
            }
            $this->assertSame(0, $crossings, 'every solution is a simple fraction: ' . $p['prompt']);
            $this->onlyTheMarkedOne($p, function (string $c) use ($exact): bool {
                $said = $this->listed($c);
                return count($said) === count($exact) && array_sum(array_map(static fn(float $a, float $b): float => abs($a - $b), $said, $exact)) < 1e-9;
            });
        });
        $this->assertGreaterThanOrEqual(9, count($kinds), implode(', ', $kinds));
    }

    /** "5²⁶", "x³²", "2⁸⁹⁶": the raised number after $base in $text. */
    private function raised(string $text, string $base): int
    {
        $this->assertSame(1, preg_match('/(?<![0-9])' . preg_quote($base, '/') . '([⁰¹²³⁴⁵⁶⁷⁸⁹]+)/u', $text, $m), "no power of $base in '$text'");
        return (int)strtr($m[1], ['⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9']);
    }

    public function testExponents(): void
    {
        $kinds = $this->each('ch_powers', function (array $p, array $l): void {
            $g = $p['given'];
            $why = $p['prompt'];
            if (isset($g['xx'])) {
                $this->assertSame($g['xx'], $this->raised($why, '2'));
                $x = $p['expect']['value'];
                $this->assertEqualsWithDelta((float)$g['xx'], $x * log($x, 2), 1e-9, 'x^x is 2^N when x·log₂x = N');
                $this->typedIs($p, $x);
            } elseif (isset($g['x2xx'])) {
                $this->assertSame($g['x2xx'], $this->raised($why, 'x² = 2'));
                $h = $g['x2xx'] / 2;                                // x = 2^h, so y = x·log₂x = 2^h · h
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs(log((float)$this->ev($c), 2) - ($h + log($h, 2))) < 1e-9);
            } elseif (isset($g['same'])) {
                $this->assertStringContainsString($g['same'], $why);
                $value = (float)$this->ev($g['same']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)$this->ev($c) - $value) < 1e-9 * abs($value));
            } elseif (isset($g['digit'])) {
                $last = [];
                foreach ($g['digit'] as [$base, $power]) {
                    $this->assertSame($power, $this->raised($why, (string)$base));
                    $d = 1;
                    for ($i = 0; $i < $power; $i++) {
                        $d = $d * $base % 10;
                    }
                    $last[] = $d;
                }
                $this->assertSame($g['how'] !== 'one', str_contains($why, $g['how'] === 'sum' ? ' + ' : ' · '));
                $this->typedIs($p, (float)($g['how'] === 'one' ? $last[0] : ($g['how'] === 'sum' ? ($last[0] + $last[1]) % 10 : $last[0] * $last[1] % 10)));
            } elseif (isset($g['rank'])) {
                $logs = [];
                foreach ($g['rank'] as $i => [$base, $power]) {
                    $this->assertSame($power, $this->raised($l[$i + 1], (string)$base), $why);
                    $logs[['I', 'II', 'III'][$i]] = $power * log($base);
                }
                asort($logs);
                $this->assertSame(implode(', ', array_keys($logs)), $this->marked($p), $why);
                $this->assertGreaterThan(1e-6, min(array_map(static fn(float $a, float $b): float => abs($a - $b), array_values($logs), [...array_slice(array_values($logs), 1), 1e9])));
            } elseif (isset($g['linear'])) {
                [$b, $m, $k, $sign] = $g['linear'];
                $this->assertStringContainsString(" = $k,", $why);
                // any x, with y from the equation
                foreach ([0.7, 2.0, -1.3] as $x) {
                    $value = $sign < 0 ? ($b ** $m) ** $x / $b ** ($m * $x - $k) : $b ** ($k - $m * $x) * ($b ** $m) ** $x;
                    $this->assertEqualsWithDelta($p['expect']['value'], $value, 1e-6, $why);
                }
                $this->assertStringContainsString($sign < 0 ? ($b ** $m) . "ˣ ÷ {$b}ʸ" : "{$b}ˣ · " . ($b ** $m) . 'ʸ', $why);
                $this->assertStringContainsString($sign < 0 ? "{$m}x − y" : "x + {$m}y", $why);
                $this->typedIs($p, (float)$b ** $k);
            } elseif (isset($g['subst'])) {
                [$b, $s, $sign] = $g['subst'];
                $this->assertStringContainsString(($b * $b) . 'ˣ ' . ($sign > 0 ? '+' : '−') . " $b^(x + $s)", $why);
                $this->onlyTheMarkedOne($p, function (string $c) use ($b, $s, $sign): bool {
                    foreach ([0.3, 1.0, 1.7, -0.8] as $x) {
                        $value = ($b * $b) ** $x + $sign * $b ** ($x + $s);
                        if (abs((float)$this->ev($c, ['y' => $b ** $x]) - $value) > 1e-9 * max(1.0, abs($value))) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['letters'])) {
                [$n, $pp, $r, $target] = $g['letters'];
                $this->assertStringContainsString("{$n}ᴬ = $pp, {$n}ᴮ = $r and {$n}ᶜ = $target", $why);
                [$A, $B, $C] = [log($pp, $n), log($r, $n), log($target, $n)];
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)$this->ev(strtr($c, ['A' => "($A)", 'B' => "($B)"])) - $C) < 1e-9);
            } elseif (isset($g['expq'])) {
                [$b, $middle, $constant] = $g['expq'];
                $f = static fn(float $x): float => $b ** (2 * $x + 1) + $middle * $b ** $x + $constant;
                $this->assertEqualsWithDelta(0.0, $f($p['expect']['value']), 1e-9, $why);
                $crossings = 0;
                for ($x = -10.005; $x < 10; $x += 0.01) {
                    $crossings += (int)(($f($x) < 0) !== ($f($x + 0.01) < 0));
                }
                $this->assertSame(1, $crossings, 'one real solution: ' . $why);
                $this->assertStringContainsString("$b^(2x + 1) " . ($middle < 0 ? '−' : '+'), $why);
                $this->assertStringContainsString('− ' . abs($constant) . ' = 0', $why);
                $this->typedIs($p, $p['expect']['value']);
            } else {
                [$b, [$a1, $c1], [$a2, $c2], $m] = $g['expprod'];
                $x = $p['expect']['value'];
                $this->assertEqualsWithDelta(1 / $b ** $m, $b ** ($a1 * $x + $c1) * $b ** ($a2 * $x + $c2), 1e-12, $why);
                $this->assertStringContainsString('= 1/' . $b ** $m, $why);
                $this->typedIs($p, $x);
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    public function testRadicals(): void
    {
        $kinds = $this->each('ch_radicals', function (array $p, array $l): void {
            $g = $p['given'];
            $why = $p['prompt'];
            if (isset($g['forever'])) {
                [$n, $sign] = $g['forever'];
                $this->assertStringContainsString("√($n " . ($sign > 0 ? '+' : '−') . " √($n", $why);
                $x = 1.0;                               // the pattern, a hundred roots deep
                for ($i = 0; $i < 200; $i++) {
                    $x = sqrt($n + $sign * $x);
                }
                $this->typedIs($p, round($x, 6), 1e-6);
            } elseif (isset($g['tower'])) {
                $value = 0.0;
                foreach ($g['tower'] as $c) {
                    $this->assertStringContainsString((string)$c, $why);
                    $value = sqrt($c + $value);
                }
                $this->assertEqualsWithDelta($value, (float)$this->ev($l[1]), 1e-9, 'the tower on the page');
                $this->typedIs($p, $value);
            } elseif (isset($g['oneroot'])) {
                [$a, $b, $sign] = $g['oneroot'];
                $this->assertStringContainsString("√$a " . ($sign > 0 ? '+' : '−') . " √$b = √N", $why);
                $this->typedIs($p, (sqrt($a) + $sign * sqrt($b)) ** 2, 1e-7);
                $this->assertGreaterThan(0, sqrt($a) + $sign * sqrt($b));
            } elseif (isset($g['cleared'])) {
                $value = 1.0;
                foreach ($g['cleared'] as [$base, $root, $power]) {
                    $value *= $base ** ($power / $root);
                    $this->assertStringContainsString(($root === 3 ? '∛' : '√') . "$base)^$power", $why);
                }
                $this->typedIs($p, round($value), 1e-6);
                $this->assertEqualsWithDelta(round($value), $value, 1e-6);
            } else {
                $this->assertStringContainsString(str_replace('^2', '²', $g['same']), $why);
                $value = (float)$this->ev($g['same']);
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)$this->ev($c) - $value) < 1e-7 * max(1.0, abs($value)));
                } else {
                    $this->typedIs($p, round($value), 1e-6);
                }
            }
        });
        $this->assertGreaterThanOrEqual(9, count($kinds), implode(', ', $kinds));
    }

    /** The coefficients of "12x² − 8x − 21 = 0", highest power first. @return float[] */
    private function quadratic(string $equation): array
    {
        $this->assertSame(1, preg_match('/^(.+) = 0$/u', $equation, $m), $equation);
        $f = fn(float $x): float => (float)$this->ev($m[1], ['x' => $x]);
        return [($f(1) + $f(-1)) / 2 - $f(0), ($f(1) - $f(-1)) / 2, $f(0)];
    }

    /** The two roots of ax² + bx + c = 0 as complex numbers [re, im]. */
    private function complexRoots(float $a, float $b, float $c): array
    {
        $disc = $b * $b - 4 * $a * $c;
        if ($disc >= 0) {
            return [[(-$b + sqrt($disc)) / (2 * $a), 0.0], [(-$b - sqrt($disc)) / (2 * $a), 0.0]];
        }
        return [[-$b / (2 * $a), sqrt(-$disc) / (2 * $a)], [-$b / (2 * $a), -sqrt(-$disc) / (2 * $a)]];
    }

    private function cmul(array $x, array $y): array
    {
        return [$x[0] * $y[0] - $x[1] * $y[1], $x[0] * $y[1] + $x[1] * $y[0]];
    }

    private function cdiv(array $x, array $y): array
    {
        $d = $y[0] * $y[0] + $y[1] * $y[1];
        return [($x[0] * $y[0] + $x[1] * $y[1]) / $d, ($x[1] * $y[0] - $x[0] * $y[1]) / $d];
    }

    private function cadd(array $x, array $y, float $times = 1.0): array
    {
        return [$x[0] + $times * $y[0], $x[1] + $times * $y[1]];
    }

    public function testNewEquationsFromTheRootsOfOldOnes(): void
    {
        $kinds = $this->each('ch_roots', function (array $p, array $l): void {
            $g = $p['given'];
            $why = $p['prompt'];
            $one = [1.0, 0.0];
            if (isset($g['newroots'])) {
                [[$a, $b, $c], $kind, $k] = $g['newroots'];
                $this->assertSame([(float)$a, (float)$b, (float)$c], $this->quadratic(explode(' are α', substr($why, strlen('The roots of ')))[0]));
                [$alpha, $beta] = $this->complexRoots($a, $b, $c);
                $n = abs($k) + 1;
                // the new roots, from the old ones themselves
                $new = fn(array $x, array $y): array => match ($kind) {
                    1 => $this->cmul($x, $x),
                    2 => $this->cadd($this->cmul($x, $x), [$k, 0.0]),
                    3 => $this->cdiv($one, $x),
                    4 => $this->cadd($x, $this->cdiv($one, $x)),
                    5 => $this->cdiv($this->cmul($x, $x), $y),
                    6 => $this->cdiv($this->cadd($x, $y), $x),
                    default => $this->cadd($this->cmul([$n, 0.0], $x), $one),
                };
                $said = ['α² and β²', 'α² ' . ($k < 0 ? '−' : '+') . ' ' . abs($k) . ' and', '1/α and 1/β', 'α + 1/α and β + 1/β', 'α²/β and β²/α', '(α + β)/α and (α + β)/β', "{$n}α + 1 and {$n}β + 1"][$kind - 1];
                $this->assertStringContainsString('the roots ' . $said, $why);
                $roots = [$new($alpha, $beta), $new($beta, $alpha)];
                $this->onlyTheMarkedOne($p, function (string $choice) use ($roots): bool {
                    [$qa, $qb, $qc] = $this->quadratic($choice);
                    foreach ($roots as $r) {
                        $value = $this->cadd($this->cadd($this->cmul([$qa, 0.0], $this->cmul($r, $r)), $this->cmul([$qb, 0.0], $r)), [$qc, 0.0]);
                        if (hypot($value[0], $value[1]) > 1e-6 * max(1.0, abs($qc))) {
                            return false;
                        }
                    }
                    return true;
                });
                [$qa, $qb, $qc] = $this->quadratic($this->marked($p));
                $this->assertGreaterThan(0, $qa, 'the first coefficient is positive');
                $this->assertSame(1, (int)array_reduce([(int)round($qa), (int)round($qb), (int)round($qc)], static function (int $carry, int $v): int {
                    for ($v = abs($v); $v !== 0; [$carry, $v] = [$v, $carry % $v]);
                    return $carry;
                }, 0), 'and the coefficients have no common factor: ' . $this->marked($p));
            } elseif (isset($g['differ'])) {
                [$a, $b, $d] = $g['differ'];
                [$r1, $r2] = $this->complexRoots($a, $b, $p['expect']['value']);
                $this->assertEqualsWithDelta((float)$d, abs($r1[0] - $r2[0]), 1e-9, $why);
                $this->assertSame(0.0, $r1[1]);
                $this->assertStringContainsString(str_replace(' = 0', '', $this->equationText($a, $b)) . ' + c = 0', $why);
                $this->typedIs($p, $p['expect']['value']);
            } elseif (isset($g['multiple'])) {
                [$a, $b, $k] = $g['multiple'];
                [$r1, $r2] = $this->complexRoots($a, $b, $p['expect']['value']);
                $this->assertSame(0.0, $r1[1]);
                $this->assertTrue(abs($r1[0] - $k * $r2[0]) < 1e-9 || abs($r2[0] - $k * $r1[0]) < 1e-9, $why);
                $this->assertStringContainsString(str_replace(' = 0', '', $this->equationText($a, $b)) . ' + c = 0', $why);
                $this->assertStringContainsString([2 => 'double', 3 => 'three times', 4 => 'four times'][$k], $why);
                $this->typedIs($p, $p['expect']['value']);
            } elseif (isset($g['cubic'])) {
                [$a, $b, $c, $d] = $g['cubic'];
                // Its three roots, found numerically (Durand–Kerner), then added and multiplied.
                $roots = [[0.4, 0.9], [-0.65, 0.72], [-0.92, -0.4]];
                $f = fn(array $x): array => $this->cadd($this->cmul($this->cadd($this->cmul($this->cadd($this->cmul([$a, 0.0], $x), [$b, 0.0]), $x), [$c, 0.0]), $x), [$d, 0.0]);
                for ($step = 0; $step < 400; $step++) {
                    foreach ($roots as $i => $r) {
                        $den = [$a, 0.0];
                        foreach ($roots as $j => $other) {
                            if ($j !== $i) {
                                $den = $this->cmul($den, $this->cadd($r, $other, -1.0));
                            }
                        }
                        $roots[$i] = $this->cadd($r, $this->cdiv($f($r), $den), -1.0);
                    }
                }
                foreach ($roots as $r) {
                    $this->assertEqualsWithDelta(0.0, hypot(...$f($r)), 1e-6, 'a root: ' . $why);
                }
                [$r1, $r2, $r3] = $roots;
                $value = match ($g['ask']) {
                    'sum' => $this->cadd($this->cadd($r1, $r2), $r3),
                    'product' => $this->cmul($this->cmul($r1, $r2), $r3),
                    default => $this->cadd($this->cadd($this->cmul($r1, $r2), $this->cmul($r1, $r3)), $this->cmul($r2, $r3)),
                };
                $this->assertEqualsWithDelta(0.0, $value[1], 1e-6);
                $this->assertStringContainsString('What is the ' . $g['ask'], $why);
                $this->assertSame([(float)$a, (float)$b, (float)$c, (float)$d], [(float)$this->ev(explode(' = 0', substr($why, strlen('The equation ')))[0], ['x' => 1.0]) - $b - $c - $d, (float)$b, (float)$c, (float)$d]);
                $this->typedIs($p, round($value[0], 7), 1e-6);
            } else {
                [$s, $pr] = $g['sumproduct'];
                $this->onlyTheMarkedOne($p, function (string $choice) use ($s, $pr): bool {
                    [$qa, $qb, $qc] = $this->quadratic($choice);
                    return abs(-$qb / $qa - $s[0] / $s[1]) < 1e-9 && abs($qc / $qa - $pr[0] / $pr[1]) < 1e-9;
                });
                $this->assertStringContainsString('sum is ' . str_replace('-', '−', $s[0] . ($s[1] === 1 ? '' : '/' . $s[1])) . ' and whose product is ' . str_replace('-', '−', $pr[0] . ($pr[1] === 1 ? '' : '/' . $pr[1])), $why);
            }
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    /** "2x² + 5x = 0" as the page writes ax² + bx. */
    private function equationText(int $a, int $b): string
    {
        $first = ($a === 1 ? '' : (string)$a) . 'x²';
        return $first . ($b < 0 ? ' − ' : ' + ') . (abs($b) === 1 ? '' : abs($b)) . 'x = 0';
    }

    /** The remainder of one polynomial divided by another (coefficients, highest power first), by long division. @return float[] */
    private function remainderOf(array $top, array $bottom): array
    {
        $top = array_map('floatval', array_values($top));
        while (count($top) >= count($bottom)) {
            $factor = $top[0] / $bottom[0];
            foreach ($bottom as $i => $c) {
                $top[$i] -= $factor * $c;
            }
            array_shift($top);
        }
        return $top;
    }

    public function testRemaindersAndIdentities(): void
    {
        $kinds = $this->each('ch_polynomials', function (array $p, array $l): void {
            $g = $p['given'];
            $why = $p['prompt'];
            if (isset($g['remainder'])) {
                // The polynomial as a list of coefficients, then long division.
                $degree = $g['remainder'][0][0];
                $top = array_fill(0, $degree + 1, 0);
                foreach ($g['remainder'] as [$power, $c]) {
                    $top[$degree - $power] += $c;
                }
                $this->assertSame($degree, $this->raised($why, 'x'));
                $bottom = isset($g['at']) ? [1, -$g['at']] : [1, -$g['roots'][0] - $g['roots'][1], $g['roots'][0] * $g['roots'][1]];
                $rest = $this->remainderOf($top, $bottom);
                $divisor = explode(' is divided by ', rtrim($why, '?'))[1];
                foreach ([0.3, 1.7] as $x) {
                    $this->assertEqualsWithDelta(count($bottom) === 2 ? $x + $bottom[1] : $x * $x + $bottom[1] * $x + $bottom[2], (float)$this->ev($divisor, ['x' => $x]), 1e-9, 'the divisor on the page');
                    $shown = explode(' is divided by ', substr($why, strlen('What is the remainder when ')))[0];
                    $value = 0.0;
                    foreach ($top as $c) {
                        $value = $value * $x + $c;
                    }
                    $this->assertEqualsWithDelta($value, (float)$this->ev($shown, ['x' => $x]), 1e-6 * max(1.0, abs($value)), 'the polynomial on the page');
                }
                if (isset($g['at'])) {
                    $this->typedIs($p, $rest[0]);
                } else {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)$this->ev($c, ['x' => 0.0]) - $rest[1]) < 1e-6 && abs((float)$this->ev($c, ['x' => 1.0]) - $rest[0] - $rest[1]) < 1e-6);
                }
            } elseif (isset($g['divisible'])) {
                [$a3, $a2, $a0] = $g['divisible'];
                $at = $g['at'];
                $k = -($a3 * $at ** 3 + $a2 * $at ** 2 + $a0) / $at;         // so that the value at the root is 0
                $this->assertStringContainsString('is divisible by ' . ($at < 0 ? 'x + ' . abs($at) : "x − $at"), $why);
                $shown = explode(' is divisible by ', substr($why, 3))[0];
                $this->assertEqualsWithDelta($a3 * 8 + $a2 * 4 + $a0, (float)$this->ev(str_replace('kx', '0', $shown), ['x' => 2.0]), 1e-9, $why);
                $this->onlyTheMarkedOne($p, function (string $c) use ($a3, $a2, $a0, $k): bool {
                    $f = fn(float $x): float => (float)$this->ev($c, ['x' => $x]);
                    $bottom = [($f(1) + $f(-1)) / 2 - $f(0), ($f(1) - $f(-1)) / 2, $f(0)];
                    while ($bottom[0] == 0.0) {
                        array_shift($bottom);
                    }
                    return max(array_map('abs', $this->remainderOf([$a3, $a2, $k, $a0], $bottom))) < 1e-9;
                });
            } elseif (isset($g['identity'])) {
                [$pp, $q, $r, $m] = $g['identity'];
                // a makes the x² terms cancel; then the expression over x is b, whatever x is.
                $a = $m / $pp;
                $b = $p['expect']['value'];
                foreach ([0.7, -2.3, 4.1] as $x) {
                    $this->assertEqualsWithDelta($b * $x, (float)$this->ev(str_replace('ax', '(' . $a . 'x)', $l[1]), ['x' => $x]), 1e-9, $why);
                }
                $this->typedIs($p, $b);
            } elseif (isset($g['division'])) {
                $a = $p['expect']['value'];
                [$left, $right] = explode(' = ', str_replace('ax', '(' . $a . 'x)', $l[1]));
                foreach ([0.7, -2.3, 4.1] as $x) {
                    $this->assertEqualsWithDelta((float)$this->ev($left, ['x' => $x]), (float)$this->ev($right, ['x' => $x]), 1e-9, $why);
                }
                // and no other whole number does
                foreach (range(-6, 6) as $other) {
                    if ($other !== (int)$a && $other !== 0) {
                        [$ol, $or] = explode(' = ', str_replace('ax', '(' . $other . 'x)', $l[1]));
                        $this->assertGreaterThan(1e-9, abs((float)$this->ev($ol, ['x' => 0.7]) - (float)$this->ev($or, ['x' => 0.7])) + abs((float)$this->ev($ol, ['x' => 4.1]) - (float)$this->ev($or, ['x' => 4.1])));
                    }
                }
                $this->typedIs($p, $a);
            } elseif (isset($g['system'])) {
                [$parabola, $line] = [substr($l[1], 4), substr($l[2], 4)];
                // Where the two meet: the quadratic that is their difference, from three of its values.
                $f = fn(float $x): float => (float)$this->ev($parabola, ['x' => $x]) - (float)$this->ev($line, ['x' => $x]);
                [$qa, $qb, $qc] = [($f(1) + $f(-1)) / 2 - $f(0), ($f(1) - $f(-1)) / 2, $f(0)];
                $disc = $qb * $qb - 4 * $qa * $qc;
                $this->typedIs($p, abs($disc) < 1e-9 ? 1.0 : ($disc > 0 ? 2.0 : 0.0));
            } elseif (isset($g['square'])) {
                $a = $p['expect']['value'];
                $this->assertEqualsWithDelta($a * $a, (float)$this->ev(explode('g(x) = ', explode('. If', $why)[0])[1], ['x' => $a]), 1e-9, $why);
                $this->typedIs($p, $a);
            } else {
                [$exact, $crossings] = $this->solve(...$g['fifth']);
                $this->assertStringContainsString($g['fifth'][0] . ' = ' . $g['fifth'][1], $why);
                if ($g['ask'] === 'count') {
                    $this->typedIs($p, (float)(count($exact) + $crossings));
                } else {
                    // the largest of the solutions that are whole, with nothing beyond it
                    $largest = max($exact);
                    $beyond = array_map(fn(int $i): bool => (float)$this->ev($g['fifth'][0], ['x' => $largest + $i / 50]) - (float)$this->ev($g['fifth'][1], ['x' => $largest + $i / 50]) > 0, range(1, 1500));
                    $this->assertCount(1, array_unique($beyond), $why);
                    $this->typedIs($p, $largest);
                }
            }
        });
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }
}
