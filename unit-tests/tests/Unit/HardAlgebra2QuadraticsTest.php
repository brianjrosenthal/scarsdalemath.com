<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * Unit 3 of "Hard Algebra II" (HardAlgebra2Quadratics). Roots are found again
 * numerically (every root of the polynomial at once, in complex numbers) and
 * each answer offered is put into the equation; sets of k are tried at every
 * point of a grid; maxima and minima are found by trying every value; the
 * division problems are multiplied back; and so on, each from 'given' and the
 * words on the page.
 */
final class HardAlgebra2QuadraticsTest extends TestCase
{
    use HardAlgebra2Checks;

    // ---- complex numbers, as [real part, imaginary part] ---------------------------------

    private function cmul(array $a, array $b): array
    {
        return [$a[0] * $b[0] - $a[1] * $b[1], $a[0] * $b[1] + $a[1] * $b[0]];
    }

    private function cdiv(array $a, array $b): array
    {
        $n = $b[0] * $b[0] + $b[1] * $b[1];
        return [($a[0] * $b[0] + $a[1] * $b[1]) / $n, ($a[1] * $b[0] - $a[0] * $b[1]) / $n];
    }

    /** A polynomial (coefficients, highest power first) at a complex number. */
    private function cpoly(array $c, array $z): array
    {
        $v = [0.0, 0.0];
        foreach ($c as $k) {
            $v = $this->cmul($v, $z);
            $v[0] += $k;
        }
        return $v;
    }

    private function cabs(array $z): float
    {
        return hypot($z[0], $z[1]);
    }

    /** Every root of a polynomial, each as often as it is one, found all at once (Durand and Kerner's way). */
    private function numRoots(array $c): array
    {
        while (count($c) > 1 && abs($c[0]) < 1e-12) {
            array_shift($c);
        }
        $n = count($c) - 1;
        $c = array_map(static fn($v): float => $v / $c[0], $c);
        $z = [];
        for ($k = 0, $w = [1.0, 0.0]; $k < $n; $k++, $w = $this->cmul($w, [0.4, 0.9])) {
            $z[] = $w;
        }
        for ($round = 0; $round < 3000; $round++) {
            foreach ($z as $k => $zk) {
                $den = [1.0, 0.0];
                foreach ($z as $j => $zj) {
                    if ($j !== $k) {
                        $den = $this->cmul($den, [$zk[0] - $zj[0], $zk[1] - $zj[1]]);
                    }
                }
                if ($this->cabs($den) > 1e-300) {
                    $step = $this->cdiv($this->cpoly($c, $zk), $den);
                    $z[$k] = [$zk[0] - $step[0], $zk[1] - $step[1]];
                }
            }
        }
        return $z;
    }

    /** What an expression with i in it is worth ("(−1 + i√7)/2", "−2i"); null when it cannot be read. It must be of the first degree in i. */
    private function cval(string $expr): ?array
    {
        $t = str_replace('i', 'y', $expr);
        [$at0, $at1] = [$this->ev($t, ['y' => 0.0]), $this->ev($t, ['y' => 1.0])];
        return $at0 === null || $at1 === null ? null : [$at0, $at1 - $at0];
    }

    /** The numbers in "x = 2 or x = 1 ± √2", "x = ±3i", "(5 ± √(25 + 8))/4" (no "x ="), "no solution": each as a complex number. Null when unreadable. */
    private function rootsIn(string $text, bool $bare = false): ?array
    {
        if (in_array($text, ['no solution', 'no real solutions', 'none'], true)) {
            return [];
        }
        $roots = [];
        foreach (explode(' or ', $text) as $part) {
            if (!$bare) {
                if (preg_match('/^x = (.+)$/u', $part, $m) !== 1) {
                    return null;
                }
                $part = $m[1];
            }
            foreach (str_contains($part, '±') ? [str_replace('±', '+', $part), str_replace('±', '−', $part)] : [$part] as $one) {
                $value = $this->cval($one);
                if ($value === null) {
                    return null;
                }
                $roots[] = $value;
            }
        }
        return $roots;
    }

    /** Whether $listed (and $known) are exactly the different roots of the polynomial (only its real ones when $realOnly). */
    private function rootsAre(?array $listed, array $coefs, bool $realOnly = false, array $known = []): bool
    {
        if ($listed === null) {
            return false;
        }
        foreach ($known as $k) {
            $listed[] = [(float)$k, 0.0];
        }
        $true = $this->numRoots($coefs);
        if ($realOnly) {
            $true = array_values(array_filter($true, static fn(array $z): bool => abs($z[1]) < 1e-6));
        }
        $scale = max(array_map('abs', $coefs));
        foreach ($listed as $i => $z) {
            if ($realOnly && abs($z[1]) > 1e-9) {
                return false;
            }
            if ($this->cabs($this->cpoly($coefs, $z)) > 1e-7 * $scale * (1 + $this->cabs($z)) ** (count($coefs) - 1)) {
                return false;               // not a root
            }
            foreach ($listed as $j => $other) {
                if ($j < $i && $this->cabs([$z[0] - $other[0], $z[1] - $other[1]]) < 1e-6) {
                    return false;           // the same root twice
                }
            }
        }
        foreach ($true as $z) {
            $near = false;
            foreach ($listed as $l) {
                $near = $near || $this->cabs([$z[0] - $l[0], $z[1] - $l[1]]) < 1e-3;
            }
            if (!$near) {
                return false;               // a root left out
            }
        }
        return true;
    }

    /** 'eq' is on the page and 'c' is its coefficients; the marked answer lists its roots, and no other answer does. */
    private function checkRoots(array $p): void
    {
        $g = $p['given'];
        [$left, $right] = $g['eq'];
        $this->assertStringContainsString("$left = $right", $p['prompt']);
        foreach ([-2.3, -0.6, 0.7, 1.9, 3.1] as $x) {
            $this->assertEqualsWithDelta($this->polyAt($g['c'], $x), $this->ev($left, ['x' => $x]) - $this->ev($right, ['x' => $x]), 1e-6, $p['prompt']);
        }
        foreach ($g['known'] ?? [] as $k) {
            $this->assertStringContainsString('x = ' . str_replace('-', '−', (string)$k), $p['prompt']);
            $this->assertEqualsWithDelta(0.0, $this->polyAt($g['c'], (float)$k), 1e-9, $p['prompt']);
        }
        $bare = isset($g['setup']);
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->rootsAre($this->rootsIn($c, $bare), $g['c'], !empty($g['real']), $g['known'] ?? []));
    }

    private function polyAt(array $c, float $x): float
    {
        $v = 0.0;
        foreach ($c as $k) {
            $v = $v * $x + $k;
        }
        return $v;
    }

    /** The a, b, c of an expression that is a quadratic in x (or of lower degree), read off its values. */
    private function quadOf(string $expr, array $vars = []): array
    {
        $f = fn(float $x): float => (float)$this->ev($expr, $vars + ['x' => $x]);
        $c = $f(0.0);
        $a = ($f(1.0) + $f(-1.0)) / 2 - $c;
        $b = ($f(1.0) - $f(-1.0)) / 2;
        $this->assertEqualsWithDelta(4 * $a + 2 * $b + $c, $f(2.0), 1e-7, "not a quadratic: $expr");
        $this->assertEqualsWithDelta(9 * $a - 3 * $b + $c, $f(-3.0), 1e-7, "not a quadratic: $expr");
        return [$a, $b, $c];
    }

    /** The two roots of ax² + bx + c, as complex numbers. */
    private function quadRoots(float $a, float $b, float $c): array
    {
        $d = $b * $b - 4 * $a * $c;
        return $d >= 0
            ? [[(-$b + sqrt($d)) / (2 * $a), 0.0], [(-$b - sqrt($d)) / (2 * $a), 0.0]]
            : [[-$b / (2 * $a), sqrt(-$d) / (2 * $a)], [-$b / (2 * $a), -sqrt(-$d) / (2 * $a)]];
    }

    /** 0 two different rational roots, 1 two different irrational, 2 one double, 3 not real: by looking for the rational roots one by one. */
    private function natureOf(float $a, float $b, float $c): int
    {
        $found = [];
        for ($d = 1; $d <= abs($a) + 0.5; $d++) {
            for ($n = -400; $n <= 400; $n++) {
                $x = $n / $d;
                if (abs($a * $x * $x + $b * $x + $c) < 1e-9) {
                    $found[(string)round($x, 9)] = true;
                }
            }
        }
        if ($found !== []) {
            return count($found) === 2 ? 0 : 2;
        }
        $xv = -$b / (2 * $a);
        return $a * ($a * $xv * $xv + $b * $xv + $c) < 0 ? 1 : 3;
    }

    /** How many different real numbers make $f zero: zeros on a fine grid, and changes of sign between its points. */
    private function realRootCount(callable $f): int
    {
        $count = 0;
        $before = null;
        for ($i = -12 * 64; $i <= 12 * 64; $i++) {
            $v = $f($i / 64);
            if (abs($v) < 1e-9) {
                $count++;
                $before = null;
                continue;
            }
            if ($before !== null && ($before < 0) !== ($v < 0)) {
                $count++;
            }
            $before = $v;
        }
        return $count;
    }

    /** The zero of an expression of the first degree in x. */
    private function zeroOf(string $linear): float
    {
        [$at0, $at1] = [(float)$this->ev($linear, ['x' => 0.0]), (float)$this->ev($linear, ['x' => 1.0])];
        $this->assertEqualsWithDelta(2 * $at1 - $at0, (float)$this->ev($linear, ['x' => 2.0]), 1e-9, "not of the first degree: $linear");
        return -$at0 / ($at1 - $at0);
    }

    /** The coefficients (highest power first) of a polynomial of degree 6 or less, from its values. */
    private function coefsOf(string $expr): array
    {
        $rows = [];
        for ($x = -3; $x <= 3; $x++) {
            $row = [];
            for ($k = 6; $k >= 0; $k--) {
                $row[] = (float)$x ** $k;
            }
            $value = $this->ev($expr, ['x' => (float)$x]);
            $this->assertNotNull($value, "cannot read $expr");
            $row[] = $value;
            $rows[] = $row;
        }
        for ($col = 0; $col < 7; $col++) {
            $pivot = $col;
            for ($r = $col + 1; $r < 7; $r++) {
                if (abs($rows[$r][$col]) > abs($rows[$pivot][$col])) {
                    $pivot = $r;
                }
            }
            [$rows[$col], $rows[$pivot]] = [$rows[$pivot], $rows[$col]];
            for ($r = 0; $r < 7; $r++) {
                if ($r !== $col) {
                    $f = $rows[$r][$col] / $rows[$col][$col];
                    for ($k = $col; $k <= 7; $k++) {
                        $rows[$r][$k] -= $f * $rows[$col][$k];
                    }
                }
            }
        }
        $c = [];
        for ($i = 0; $i < 7; $i++) {
            $c[] = round($rows[$i][7] / $rows[$i][$i], 6);
        }
        while (count($c) > 1 && abs($c[0]) < 1e-6) {
            array_shift($c);
        }
        $this->assertEqualsWithDelta($this->ev($expr, ['x' => 4.5]), $this->polyAt($c, 4.5), 1e-3, "not a polynomial of degree 6 or less: $expr");
        return $c;
    }

    /** The whole numbers in a text, in order. @return int[] */
    private function numbersIn(string $text): array
    {
        preg_match_all('/−?\d+/u', $text, $m);
        return array_map(static fn(string $n): int => (int)str_replace('−', '-', $n), $m[0]);
    }

    private function minus($n): string
    {
        return str_replace('-', '−', (string)$n);
    }

    /** The greatest value of $f at $from, $from + $step, ..., $to, and where. */
    private function best(callable $f, float $from, float $to, float $step, bool $least = false): array
    {
        $best = null;
        $where = null;
        for ($x = $from; $x <= $to + 1e-9; $x += $step) {
            $v = $f($x);
            if ($best === null || ($least ? $v < $best : $v > $best)) {
                [$best, $where] = [$v, $x];
            }
        }
        return [$best, $where];
    }

    // ---- the levels ----------------------------------------------------------------------------

    public function testCompletingTheSquare(): void
    {
        $kinds = $this->each('complete_square', function (array $p): void {
            $g = $p['given'];
            if (isset($g['completes'])) {
                // The number that makes the least value of the expression exactly 0.
                $this->assertStringContainsString($g['completes'], $p['prompt']);
                [$least] = $this->best(fn(float $x): float => (float)$this->ev($g['completes'], ['x' => $x]), -30, 30, 0.25, true);
                $this->typedIs($p, -$least);
            } elseif (isset($g['square'])) {
                $this->assertStringContainsString($g['expr'] . ' = 0 into ' . $g['square'] . ' = n', $p['prompt']);
                $n = $this->ev($g['square'], ['x' => 1.7]) - $this->ev($g['expr'], ['x' => 1.7]);
                $this->assertEqualsWithDelta($n, $this->ev($g['square'], ['x' => -4.1]) - $this->ev($g['expr'], ['x' => -4.1]), 1e-9);
                $this->typedIs($p, $n);
            } elseif (isset($g['expr'])) {
                $this->assertStringContainsString("Write {$g['expr']} in", $p['prompt']);
                $this->onlyTheMarkedIsSameAs($p, $g['expr']);
            } else {
                $this->checkRoots($p);
            }
        });
        $this->assertGreaterThanOrEqual(11, count($kinds), implode(', ', $kinds));
    }

    public function testTheQuadraticFormula(): void
    {
        $kinds = $this->each('quad_formula', function (array $p): void {
            $g = $p['given'];
            if (isset($g['eq'])) {
                $this->checkRoots($p);
                return;
            }
            // (A ± √R)/den, to be simplified.
            [$A, $R, $den] = $g['raw'];
            $this->assertStringContainsString('x = (' . $this->minus($A) . ' ± √' . ($R < 0 ? '(' . $this->minus($R) . ')' : $R) . ")/$den.", $p['prompt']);
            $s = sqrt(abs($R));
            $true = $R < 0 ? [[$A / $den, $s / $den], [$A / $den, -$s / $den]] : [[($A + $s) / $den, 0.0], [($A - $s) / $den, 0.0]];
            $this->onlyTheMarkedOne($p, function (string $c) use ($true): bool {
                $said = $this->rootsIn($c);
                if ($said === null || count($said) !== 2) {
                    return false;
                }
                $same = fn(array $u, array $v): bool => $this->cabs([$u[0] - $v[0], $u[1] - $v[1]]) < 1e-9;
                return ($same($said[0], $true[0]) && $same($said[1], $true[1])) || ($same($said[0], $true[1]) && $same($said[1], $true[0]));
            });
        });
        $this->assertGreaterThanOrEqual(9, count($kinds), implode(', ', $kinds));
        $this->assertContains('bank', $kinds);
    }

    public function testTheDiscriminant(): void
    {
        $phrases = ['two different rational roots', 'two different irrational roots', 'exactly one real root (a double root)', 'no real roots'];
        $kinds = $this->each('discriminant', function (array $p) use ($phrases): void {
            $g = $p['given'];
            if (isset($g['eq'])) {
                [$left, $right] = $g['eq'];
                $this->assertStringContainsString($g['ask'] === 'count' ? "y = $left" : "$left = $right", $p['prompt']);
                $expr = "($left) − ($right)";
                [$a, $b, $c] = $this->quadOf($expr);
                if ($g['ask'] === 'discriminant') {
                    // −4a times the value at the vertex.
                    $this->typedIs($p, -4 * $a * (float)$this->ev($expr, ['x' => -$b / (2 * $a)]), 1e-7);
                    return;
                }
                $nature = $this->natureOf($a, $b, $c);
                if ($g['ask'] === 'nature') {
                    $this->assertSame($nature, ord($p['answer']) - 65, $p['prompt']);
                    $this->assertStringContainsString(['different rational', 'different irrational', 'double', 'complex', 'one rational root and one'][$nature], $this->marked($p));
                    $this->assertCount(5, array_unique($p['choices']));
                } else {
                    $this->assertSame((string)[2, 2, 1, 0][$nature], $this->marked($p), $p['prompt']);
                    $this->assertSame(['0', '1', '2', '3', 'infinitely many'], $p['choices']);
                }
            } elseif (isset($g['D'])) {
                // A quadratic that has this discriminant: x² + bx + c with b = 0 or 1.
                $D = $g['D'];
                $this->assertStringContainsString('discriminant ' . $this->minus($D) . '.', $p['prompt']);
                $b = (($D % 2) + 2) % 2;
                $this->assertSame(0, ($b * $b - $D) % 4);
                $this->assertSame($this->natureOf(1.0, (float)$b, ($b * $b - $D) / 4), ord($p['answer']) - 65, $p['prompt']);
                $this->assertStringContainsString(['different rational', 'different irrational', 'double', 'complex'][ord($p['answer']) - 65], $this->marked($p));
            } elseif (isset($g['nature'])) {
                $this->assertStringContainsString('has ' . $phrases[$g['nature']] . '?', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $this->assertStringEndsWith(' = 0', $c);
                    return $this->natureOf(...$this->quadOf(substr($c, 0, -strlen(' = 0')))) === $g['nature'];
                });
            } else {
                $eq = $g['eqk'];
                $this->assertStringContainsString("does $eq = 0 have", $p['prompt']);
                $disc = function (float $k) use ($eq): array {
                    [$a, $b, $c] = $this->quadOf($eq, ['k' => $k]);
                    return [$b * $b - 4 * $a * $c, $a];
                };
                if (!isset($p['choices'])) {
                    // Here the discriminant is of the first degree in k: where it is 0.
                    [$d0, $d1, $d2] = [$disc(0.0)[0], $disc(1.0)[0], $disc(2.0)[0]];
                    $this->assertEqualsWithDelta(2 * $d1 - $d0, $d2, 1e-9);
                    $this->typedIs($p, -$d0 / ($d1 - $d0));
                    return;
                }
                if ($g['want'] === '=') {
                    $found = [];
                    for ($k = -300; $k <= 300; $k++) {
                        if (abs($disc((float)$k)[0]) < 1e-9) {
                            $found[] = (float)$k;
                        }
                    }
                    $this->assertNotSame([], $found);
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c, 'k') == $found);
                    return;
                }
                $this->assertStringContainsString(['>' => 'two different real roots', '≥' => 'real roots (equal or different)', '<' => 'no real roots'][$g['want']], $p['prompt']);
                $this->setIs($p, function (float $k) use ($disc, $g): bool {
                    [$d, $a] = $disc($k);
                    if (abs($a) < 1e-12) {
                        return $g['want'] !== '<';          // not a quadratic any more: one real root
                    }
                    $near = abs($d) < 1e-7;
                    return ['>' => !$near && $d > 0, '≥' => $near || $d > 0, '<' => !$near && $d < 0][$g['want']];
                }, $this->grid($g['special'], 130), 'k');
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }

    public function testSumAndProductOfTheRoots(): void
    {
        $kinds = $this->each('sum_product', function (array $p): void {
            $g = $p['given'];
            if (isset($g['eq'])) {
                [$left, $right] = $g['eq'];
                $this->assertStringContainsString("$left = $right", $p['prompt']);
                [$a, $b, $c] = $this->quadOf("($left) − ($right)");
                [$r1, $r2] = $this->quadRoots($a, $b, $c);
                $sq = fn(array $z): array => $this->cmul($z, $z);
                $what = $g['sym'] ?? $g['ask'];
                $this->assertStringContainsString(' ' . $what, $p['prompt']);
                $value = match ($what) {
                    'sum' => [$r1[0] + $r2[0], $r1[1] + $r2[1]],
                    'product' => $this->cmul($r1, $r2),
                    'r₁² + r₂²' => [$sq($r1)[0] + $sq($r2)[0], $sq($r1)[1] + $sq($r2)[1]],
                    '1/r₁ + 1/r₂' => [$this->cdiv([1.0, 0.0], $r1)[0] + $this->cdiv([1.0, 0.0], $r2)[0], $this->cdiv([1.0, 0.0], $r1)[1] + $this->cdiv([1.0, 0.0], $r2)[1]],
                    '(r₁ − r₂)²' => $sq([$r1[0] - $r2[0], $r1[1] - $r2[1]]),
                    'r₁²r₂ + r₁r₂²' => [$this->cmul($sq($r1), $r2)[0] + $this->cmul($r1, $sq($r2))[0], $this->cmul($sq($r1), $r2)[1] + $this->cmul($r1, $sq($r2))[1]],
                    'r₁³ + r₂³' => [$this->cmul($sq($r1), $r1)[0] + $this->cmul($sq($r2), $r2)[0], $this->cmul($sq($r1), $r1)[1] + $this->cmul($sq($r2), $r2)[1]],
                    '(r₁ + 1)(r₂ + 1)' => $this->cmul([$r1[0] + 1, $r1[1]], [$r2[0] + 1, $r2[1]]),
                };
                $this->assertEqualsWithDelta(0.0, $value[1], 1e-9, $p['prompt']);
                $this->typedIs($p, $value[0], 1e-8);
            } elseif (isset($g['roots'])) {
                // The equation whose left side is 0 at both roots.
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $this->assertStringEndsWith(' = 0', $c);
                    $abc = $this->quadOf(substr($c, 0, -strlen(' = 0')));
                    $this->assertNotEqualsWithDelta(0.0, $abc[0], 1e-9);
                    foreach ($g['roots'] as $z) {
                        if ($this->cabs($this->cpoly($abc, $z)) > 1e-7) {
                            return false;
                        }
                    }
                    return true;
                });
                // The roots on the page are those: "2/3 and −1", or "1 ± √5".
                $this->assertSame(1, preg_match('/has the roots (.+)\?$/u', $p['prompt'], $m));
                $said = $this->rootsIn(str_replace(' and ', ' or ', $m[1]), true);
                $this->assertCount(2, $said);
                foreach ($g['roots'] as $z) {
                    $this->assertTrue($this->cabs([$z[0] - $said[0][0], $z[1] - $said[0][1]]) < 1e-9 || $this->cabs([$z[0] - $said[1][0], $z[1] - $said[1][1]]) < 1e-9, $p['prompt']);
                }
            } elseif (isset($g['eqk'])) {
                // The k for which the given number is a root, and then the other root.
                $eq = $g['eqk'];
                $root = (float)$g['root'];
                $this->assertStringContainsString("One root of $eq = 0 is " . $this->minus($g['root']) . '.', $p['prompt']);
                [$f0, $f1] = [(float)$this->ev($eq, ['x' => $root, 'k' => 0.0]), (float)$this->ev($eq, ['x' => $root, 'k' => 1.0])];
                $k = -$f0 / ($f1 - $f0);
                if ($g['ask'] === 'k') {
                    $this->typedIs($p, $k);
                    return;
                }
                [$a, $b, $c] = $this->quadOf($eq, ['k' => $k]);
                $roots = $this->quadRoots($a, $b, $c);
                $other = abs($roots[0][0] - $root) < 1e-9 ? $roots[1][0] : $roots[0][0];
                $this->assertEqualsWithDelta(0.0, $roots[0][1], 1e-12);
                $this->typedIs($p, $other, 1e-8);
            } else {
                $this->assertSame(1, preg_match('/have sum (\S+) and product (\S+)\. /u', $p['prompt'], $m));
                $this->assertEqualsWithDelta($g['sum'], $this->ev($m[1]), 1e-12);
                $this->assertEqualsWithDelta($g['product'], $this->ev($m[2]), 1e-12);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [$a, $b, $c2] = $this->quadOf(substr($c, 0, -strlen(' = 0')));
                    [$r1, $r2] = $this->quadRoots($a, $b, $c2);
                    return abs($r1[0] + $r2[0] - $g['sum']) < 1e-9 && abs($this->cmul($r1, $r2)[0] - $g['product']) < 1e-9;
                });
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    public function testParabolas(): void
    {
        $kinds = $this->each('parabolas', function (array $p): void {
            $g = $p['given'];
            $symmetricAbout = function (callable $f, float $h): bool {
                return abs($f($h + 1) - $f($h - 1)) < 1e-9 && abs($f($h + 2.5) - $f($h - 2.5)) < 1e-9 && abs($f($h + 1) - $f($h)) > 1e-9;
            };
            if (isset($g['graph'])) {
                // A parabola like the one described, tried at every point.
                [$opens, $shape, $u] = $g['graph'];
                $v = $g['graph'][3] ?? 0;
                $this->assertStringContainsString($opens > 0 ? 'opens upward' : 'opens downward', $p['prompt']);
                $this->assertStringContainsString('x = ' . $this->minus($u), $p['prompt']);
                $this->assertStringContainsString(['two' => 'crosses the x-axis at', 'touches' => 'touches the x-axis at its vertex', 'none' => 'never meets the x-axis'][$shape], $p['prompt']);
                $this->assertStringEndsWith('f(x) ' . $g['rel'], $p['prompt']);
                $f = static fn(float $x): float => $opens * ['two' => ($x - $u) * ($x - $v), 'touches' => ($x - $u) ** 2, 'none' => ($x - $u) ** 2 + 1][$shape];
                $sign = explode(' ', $g['rel'])[0];
                $this->setIs($p, function (float $x) use ($f, $sign): bool {
                    $y = $f($x);
                    $near = abs($y) < 1e-12;
                    return ['=' => $near, '<' => !$near && $y < 0, '>' => !$near && $y > 0, '≤' => $near || $y < 0, '≥' => $near || $y > 0][$sign];
                }, $this->grid($shape === 'two' ? [$u, $v] : [$u]));
                return;
            }
            if (isset($g['eq'])) {
                $this->checkRoots($p);
                return;
            }
            if (isset($g['vertex']) || isset($g['zeros'])) {
                [$x0, $y0] = $g['point'];
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $x0, $y0, $symmetricAbout): bool {
                    $this->assertStringStartsWith('y = ', $c);
                    $expr = substr($c, strlen('y = '));
                    $this->quadOf($expr);
                    $f = fn(float $x): float => (float)$this->ev($expr, ['x' => $x]);
                    if (abs($f((float)$x0) - $y0) > 1e-9) {
                        return false;
                    }
                    if (isset($g['vertex'])) {
                        return abs($f((float)$g['vertex'][0]) - $g['vertex'][1]) < 1e-9 && $symmetricAbout($f, (float)$g['vertex'][0]);
                    }
                    return abs($f((float)$g['zeros'][0])) < 1e-9 && abs($f((float)$g['zeros'][1])) < 1e-9;
                });
                if (isset($g['vertex'])) {
                    $this->assertStringContainsString('vertex (' . $this->minus($g['vertex'][0]) . ', ' . $this->minus($g['vertex'][1]) . ') and passes through (' . $this->minus($x0) . ', ' . $this->minus($y0) . ')', $p['prompt']);
                } else {
                    $this->assertStringContainsString('x-axis at ' . $this->minus(min($g['zeros'])) . ' and ' . $this->minus(max($g['zeros'])) . ', and crosses the y-axis at ' . $this->minus($y0) . '.', $p['prompt']);
                }
                return;
            }
            $this->assertStringContainsString('y = ' . $g['f'], $p['prompt']);
            [$a] = $this->quadOf($g['f']);
            $f = fn(float $x): float => (float)$this->ev($g['f'], ['x' => $x]);
            [$extreme] = $this->best($f, -40, 40, 0.25, $a > 0);
            switch ($g['ask'] ?? 'vertex') {
                case 'vertex':
                    $this->onlyTheMarkedOne($p, function (string $c) use ($f, $symmetricAbout): bool {
                        [$h, $k] = $this->numbersIn($c);
                        return abs($f((float)$h) - $k) < 1e-9 && $symmetricAbout($f, (float)$h);
                    });
                    break;
                case 'axis':
                    $this->assertTrue($symmetricAbout($f, $p['expect']['value']), $p['prompt']);
                    $this->typedIs($p, $p['expect']['value']);
                    break;
                case 'y-intercept':
                    $this->typedIs($p, $f(0.0));
                    break;
                case 'crossings':
                    $zeros = array_values(array_filter(range(-80, 80), static fn(int $x): bool => abs($f((float)$x)) < 1e-9));
                    $this->assertSame($zeros === [] ? 0 : 2, $this->realRootCount(static fn(float $x): float => $f($x + 0.003)), 'it crosses only at whole numbers');
                    $this->onlyTheMarkedOne($p, function (string $c) use ($zeros): bool {
                        $said = $this->numbersIn($c);
                        sort($said);
                        return $said === $zeros;
                    });
                    break;
                case 'range':
                    $this->setIs($p, static fn(float $y): bool => $a > 0 ? $y >= $extreme - 1e-9 : $y <= $extreme + 1e-9, $this->grid([$extreme], 130), 'y');
                    break;
                case 'extreme':
                    $this->onlyTheMarkedOne($p, function (string $c) use ($a, $extreme): bool {
                        $this->assertSame(1, preg_match('/^a (maximum|minimum) value of (.+)$/u', $c, $m), $c);
                        return ($m[1] === 'maximum') === ($a < 0) && abs($this->ev($m[2]) - $extreme) < 1e-9;
                    });
                    break;
                default:
                    $this->fail('an unknown question: ' . $g['ask']);
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }

    public function testMaximumAndMinimumProblems(): void
    {
        $kinds = $this->each('maxmin', function (array $p): void {
            $g = $p['given'];
            if (isset($g['wall'])) {
                $L = $g['wall'];
                $this->assertStringContainsString("has $L feet of fence", $p['prompt']);
                [$area] = $this->best(static fn(float $x): float => $x * ($L - 2 * $x), 0, $L / 2, 0.125);
                if ($g['ask'] === 'area') {
                    $this->typedIs($p, $area);
                    return;
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($L, $area): bool {
                    $this->assertSame(1, preg_match('/^(\d+) feet out from the wall, (\d+) feet along it$/', $c, $m), $c);
                    return 2 * $m[1] + $m[2] <= $L && abs($m[1] * $m[2] - $area) < 1e-9;
                });
            } elseif (isset($g['perimeter'])) {
                $L = $g['perimeter'];
                $this->assertStringContainsString("perimeter is $L feet", $p['prompt']);
                $this->typedIs($p, $this->best(static fn(float $x): float => $x * ($L / 2 - $x), 0, $L / 2, 0.125)[0]);
            } elseif (isset($g['split'])) {
                // Three fences one way (the two sides and the one across), two the other way.
                $L = $g['split'];
                $this->assertStringContainsString("uses $L feet of fence", $p['prompt']);
                $this->typedIs($p, $this->best(static fn(float $x): float => $x * ($L - 3 * $x) / 2, 0, $L / 3, 0.125)[0]);
            } elseif (isset($g['sum'])) {
                [$S, $w] = [$g['sum'], $g['weights'][1]];
                $this->assertStringContainsString($w === 1 ? "add up to $S." : "plus twice another number is $S.", $p['prompt']);
                $this->typedIs($p, $this->best(static fn(float $y): float => ($S - $w * $y) * $y, -$S, $S, 0.125)[0]);
            } elseif (isset($g['squares'])) {
                $S = $g['squares'];
                $this->assertStringContainsString("add up to $S.", $p['prompt']);
                $this->typedIs($p, $this->best(static fn(float $x): float => $x * $x + ($S - $x) ** 2, -$S, 2 * $S, 0.125, true)[0]);
            } elseif (isset($g['difference'])) {
                $D = $g['difference'];
                $this->assertStringContainsString("differ by $D.", $p['prompt']);
                $this->typedIs($p, $this->best(static fn(float $x): float => $x * ($x + $D), -2 * $D, 2 * $D, 0.125, true)[0]);
            } elseif (isset($g['revenue'])) {
                [$N, $P, $m] = $g['revenue'];
                $this->assertMatchesRegularExpression("/sells $N \\S+ a week at $P dollars each\\. For every dollar it takes off the price, it sells $m more a week\\./", $p['prompt']);
                [$money, $cut] = $this->best(static fn(float $x): float => ($P - $x) * ($N + $m * $x), 0, $P, 0.25);
                $this->typedIs($p, $g['ask'] === 'price' ? $P - $cut : $money);
            } elseif (isset($g['height'])) {
                $this->assertStringContainsString('h = ' . $g['height'] . '.', $p['prompt']);
                $h = fn(float $t): float => (float)$this->ev($g['height'], ['theta' => $t])   /* MathAnswer reads t as θ */;
                [$top, $when] = $this->best($h, 0, 12, 1 / 32);
                if ($g['ask'] === 'lands') {
                    $lands = null;
                    for ($i = 1; $i <= 32 * 14 && $lands === null; $i++) {
                        $lands = abs($h($i / 32)) < 1e-9 ? $i / 32 : null;
                    }
                    $this->assertNotNull($lands, $p['prompt']);
                    $this->assertGreaterThan(0, $h($lands / 2), 'it is in the air until then');
                    $this->typedIs($p, $lands);
                } else {
                    $this->typedIs($p, $g['ask'] === 'when' ? $when : $top);
                }
            } else {
                $this->assertStringContainsString($g['f'], $p['prompt']);
                [$a] = $this->quadOf($g['f']);
                $this->assertStringContainsString($a > 0 ? 'least' : 'greatest', $p['prompt']);
                [$value, $where] = $this->best(fn(float $x): float => (float)$this->ev($g['f'], ['x' => $x]), -40, 40, 0.125, $a > 0);
                $this->typedIs($p, $g['ask'] === 'value' ? $value : $where);
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    /** Whether x makes the left side 0; a cube root is taken of negative numbers too. */
    private function isZeroAt(string $left, float $x): bool
    {
        if (str_contains($left, '^(')) {
            $t = ($x < 0 ? -1 : 1) * abs($x) ** (1 / 3);
            $v = $this->ev(str_replace(['x^(2/3)', 'x^(1/3)'], ['t²', 't'], $left), ['theta' => $t]);        // MathAnswer reads t as θ
        } else {
            $v = $this->ev($left, ['x' => $x]);
        }
        return $v !== null && abs($v) < 1e-7;
    }

    /** How many different real roots: the marked answer says so. */
    private function checkCount(array $p): void
    {
        [$left, $right] = $p['given']['eq'];
        $this->assertStringContainsString("$left = $right", $p['prompt']);
        $count = $this->realRootCount(fn(float $x): float => (float)$this->ev($left, ['x' => $x]) - (float)$this->ev($right, ['x' => $x]));
        $this->assertSame(['0', '1', '2', '3', '4'], $p['choices']);
        $this->assertSame((string)$count, $this->marked($p), $p['prompt']);
    }

    public function testEquationsInQuadraticForm(): void
    {
        $kinds = $this->each('quad_form', function (array $p): void {
            $g = $p['given'];
            if (isset($g['count'])) {
                $this->checkCount($p);
            } elseif (isset($g['c'])) {
                $this->checkRoots($p);
            } elseif (isset($g['grid'])) {
                // Every whole number (or every simple fraction) is tried in the equation.
                [$left] = $g['eq'];
                $this->assertStringContainsString("$left = 0", $p['prompt']);
                $found = [];
                if ($g['grid'] === 'whole') {
                    for ($x = -1200; $x <= 1200; $x++) {
                        if ($this->isZeroAt($left, (float)$x)) {
                            $found[(string)round($x, 9)] = (float)$x;
                        }
                    }
                } else {
                    for ($d = 1; $d <= 30; $d++) {
                        for ($n = -90; $n <= 90; $n++) {
                            if ($n !== 0 && $this->isZeroAt($left, $n / $d)) {
                                $found[(string)round($n / $d, 9)] = $n / $d;
                            }
                        }
                    }
                }
                $found = array_values($found);
                sort($found);
                $this->onlyTheMarkedOne($p, function (string $c) use ($found): bool {
                    $said = array_map(static fn(array $z): float => $z[0], (array)$this->rootsIn($c));
                    sort($said);
                    if (count($said) !== count($found)) {
                        return false;
                    }
                    foreach ($said as $i => $x) {
                        if (abs($x - $found[$i]) > 1e-9) {
                            return false;
                        }
                    }
                    return true;
                });
            } else {
                // With the right u the left side is a quadratic in u: three points fix the quadratic, and the others must lie on it.
                $form = $g['form'];
                $this->assertStringContainsString("$form = 0", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($form): bool {
                    $this->assertStringStartsWith('u = ', $c);
                    $pts = [];
                    foreach ([5.3, 6.1, 7.7, 8.9, 10.3, 11.9] as $x) {
                        [$u, $f] = [$this->ev(substr($c, strlen('u = ')), ['x' => $x]), $this->ev($form, ['x' => $x])];
                        $this->assertNotNull($u, $c);
                        $this->assertNotNull($f, $form);
                        $pts[] = [$u, $f];
                    }
                    [[$u0, $f0], [$u1, $f1], [$u2, $f2]] = $pts;
                    $d01 = ($f1 - $f0) / ($u1 - $u0);
                    $d12 = ($f2 - $f1) / ($u2 - $u1);
                    $a = ($d12 - $d01) / ($u2 - $u0);
                    foreach (array_slice($pts, 3) as [$u, $f]) {
                        $fit = $f0 + $d01 * ($u - $u0) + $a * ($u - $u0) * ($u - $u1);
                        if (abs($fit - $f) > 1e-8 * max(1.0, abs($f))) {
                            return false;
                        }
                    }
                    return abs($a) > 1e-9;
                });
            }
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    /** "Q, remainder R" is what dividing $P by $D gives: D·Q + R is P, and R is of lower degree than D. */
    private function isDivision(string $answer, callable $P, callable $D, bool $byQuadratic): bool
    {
        $this->assertSame(1, preg_match('/^(.+), remainder (.+)$/u', $answer, $m), $answer);
        $R = fn(float $x): float => (float)$this->ev($m[2], ['x' => $x]);
        foreach ([-2.7, -0.9, 0.4, 1.6, 3.3] as $x) {
            if (abs($D($x) * (float)$this->ev($m[1], ['x' => $x]) + $R($x) - $P($x)) > 1e-7) {
                return false;
            }
        }
        return $byQuadratic ? abs($R(0.0) - 2 * $R(1.0) + $R(2.0)) < 1e-9 : abs($R(0.0) - $R(1.0)) < 1e-9;
    }

    /** The remainder when P is divided by a divisor of the first degree, by dividing (and it is P at the divisor's zero). */
    private function remainderOf(string $P, string $D): float
    {
        $c = $this->coefsOf($P);
        [$d0, $d1] = [(float)$this->ev($D, ['x' => 0.0]), (float)$this->ev($D, ['x' => 1.0]) - (float)$this->ev($D, ['x' => 0.0])];
        for ($i = 0; $i + 1 < count($c); $i++) {
            $q = $c[$i] / $d1;
            $c[$i + 1] -= $q * $d0;
        }
        $remainder = $c[count($c) - 1];
        $this->assertEqualsWithDelta((float)$this->ev($P, ['x' => $this->zeroOf($D)]), $remainder, 1e-6, "$P by $D");
        return $remainder;
    }

    public function testLongAndSyntheticDivision(): void
    {
        $kinds = $this->each('poly_division', function (array $p, array $lines): void {
            $g = $p['given'];
            if (isset($g['corner'])) {
                // The rows are on the page, and the bottom row is what the division gives.
                $this->assertSame('Number in the corner: ' . $this->minus($g['corner']), $lines[1]);
                $this->assertSame($g['top'], $this->numbersIn($lines[2]));
                $this->assertSame($g['bottom'], $this->numbersIn($lines[3]));
                $top = fn(float $x): float => $this->polyAt($g['top'], $x);
                $divisor = static fn(float $x): float => $x - $g['corner'];
                $n = count($g['bottom']) - 1;
                foreach ([-1.3, 0.8, 2.6] as $x) {
                    $this->assertEqualsWithDelta($top($x), $divisor($x) * $this->polyAt(array_slice($g['bottom'], 0, $n), $x) + $g['bottom'][$n], 1e-7, $p['prompt']);
                }
                if ($g['ask'] === 'result') {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isDivision($c, $top, $divisor, false));
                } else {
                    $this->onlyTheMarkedOne($p, function (string $c) use ($top, $divisor): bool {
                        $this->assertSame(1, preg_match('/^\((.+)\) ÷ \((.+)\)$/u', $c, $m), $c);
                        foreach ([-1.3, 0.8, 2.6] as $x) {
                            if (abs($this->ev($m[1], ['x' => $x]) - $top($x)) > 1e-7 || abs($this->ev($m[2], ['x' => $x]) - $divisor($x)) > 1e-7) {
                                return false;
                            }
                        }
                        return true;
                    });
                }
            } elseif (isset($g['Q'])) {
                $this->assertStringContainsString("divided by {$g['D']}, the quotient is {$g['Q']} and the remainder is {$g['R']}.", $p['prompt']);
                $this->onlyTheMarkedIsSameAs($p, "({$g['D']})·({$g['Q']}) + ({$g['R']})");
            } elseif (($g['ask'] ?? '') === 'remainder') {
                $this->assertStringContainsString("when {$g['P']} is divided by {$g['D']}?", $p['prompt']);
                $this->typedIs($p, $this->remainderOf($g['P'], $g['D']), 1e-6);
            } elseif (($g['ask'] ?? '') === 'corner') {
                $this->assertStringContainsString(" by {$g['D']} with synthetic division", $p['prompt']);
                $this->typedIs($p, $this->zeroOf($g['D']));
            } elseif (($g['ask'] ?? '') === 'top row') {
                $this->assertStringContainsString("To divide {$g['P']} by ", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $row = $this->numbersIn($c);
                    foreach ([-1.7, 0.6, 2.2, 3.1] as $x) {
                        if (abs($this->polyAt($row, $x) - $this->ev($g['P'], ['x' => $x])) > 1e-7) {
                            return false;
                        }
                    }
                    return $row[0] !== 0;
                });
            } else {
                $this->assertStringContainsString("Divide ({$g['P']}) by ({$g['D']}).", $p['prompt']);
                $P = fn(float $x): float => (float)$this->ev($g['P'], ['x' => $x]);
                $D = fn(float $x): float => (float)$this->ev($g['D'], ['x' => $x]);
                $byQuadratic = abs($D(0.0) - 2 * $D(1.0) + $D(2.0)) > 1e-9;
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isDivision($c, $P, $D, $byQuadratic));
            }
        });
        $this->assertGreaterThanOrEqual(11, count($kinds), implode(', ', $kinds));
    }

    public function testTheRemainderAndFactorTheorems(): void
    {
        $kinds = $this->each('remainder_factor', function (array $p): void {
            $g = $p['given'];
            if (($g['ask'] ?? '') === 'remainder') {
                $this->assertStringContainsString("when {$g['P']} is divided by {$g['D']}", $p['prompt']);
                $this->typedIs($p, $this->remainderOf($g['P'], $g['D']), 1e-6);
            } elseif (isset($g['Pk'])) {
                // The remainder is of the first degree in k: solve for the k that makes it what is wanted.
                $this->assertStringContainsString($g['Pk'], $p['prompt']);
                $this->assertStringContainsString($g['D'], $p['prompt']);
                $this->assertStringContainsString($g['rem'] === 0 ? 'a factor of' : 'a remainder of ' . $this->minus($g['rem']) . ' when', $p['prompt']);
                $at = $this->zeroOf($g['D']);
                [$f0, $f1] = [(float)$this->ev($g['Pk'], ['x' => $at, 'k' => 0.0]), (float)$this->ev($g['Pk'], ['x' => $at, 'k' => 1.0])];
                $this->typedIs($p, ($g['rem'] - $f0) / ($f1 - $f0));
            } elseif (isset($g['Pab'])) {
                $this->assertStringContainsString("The polynomial {$g['Pab']} is divisible by", $p['prompt']);
                foreach ($g['conds'] as $i => [$at, $rem]) {
                    $this->assertStringContainsString(' by x ' . ($at > 0 ? '− ' : '+ ') . abs($at), $p['prompt']);
                    if ($i === 1 && $rem !== 0) {
                        $this->assertStringContainsString('a remainder of ' . $this->minus($rem) . ' when', $p['prompt']);
                    }
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $this->assertSame(1, preg_match('/^a = (.+), b = (.+)$/u', $c, $m), $c);
                    $expr = strtr($g['Pab'], ['a' => "($m[1])", 'b' => "($m[2])"]);
                    foreach ($g['conds'] as [$at, $rem]) {
                        $value = $this->ev($expr, ['x' => (float)$at]);
                        $this->assertNotNull($value, $expr);
                        if (abs($value - $rem) > 1e-9) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['r'])) {
                // Right: it names the zero of the divisor, gives the true value there, and says yes exactly when that is 0.
                $r = $g['r'];
                $this->assertStringContainsString('Is x ' . ($r > 0 ? '− ' : '+ ') . abs($r) . " a factor of P(x) = {$g['P']}?", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $r): bool {
                    $this->assertSame(1, preg_match('/^(Yes|No), because P\((−?\d+)\) = (−?\d+)$/u', $c, $m), $c);
                    [$at, $said] = [(float)$this->ev($m[2]), (float)$this->ev($m[3])];
                    $value = (float)$this->ev($g['P'], ['x' => $at]);
                    return abs($at - $r) < 1e-9 && abs($value - $said) < 1e-9 && ($m[1] === 'Yes') === (abs($value) < 1e-9);
                });
            } elseif (isset($g['zeros'])) {
                [$x0, $y0] = $g['point'];
                $zeros = $g['zeros'];
                $this->assertStringContainsString('has zeros ' . implode(', ', array_map(fn(int $z): string => $this->minus($z), array_slice($zeros, 0, -1))) . ' and ' . $this->minus($zeros[count($zeros) - 1]) . ', and P(' . $this->minus($x0) . ') = ' . $this->minus($y0) . '.', $p['prompt']);
                $this->assertStringContainsString(count($zeros) === 2 ? 'A quadratic' : 'A cubic', $p['prompt']);
                $product = static function (float $x) use ($zeros): float {
                    $v = 1.0;
                    foreach ($zeros as $z) {
                        $v *= $x - $z;
                    }
                    return $v;
                };
                $lead = $y0 / $product((float)$x0);
                if ($g['ask'] === 'lead') {
                    $this->typedIs($p, $lead);
                } elseif ($g['ask'] === 'value') {
                    $this->assertStringContainsString('What is P(' . $this->minus($g['at']) . ')?', $p['prompt']);
                    $this->typedIs($p, $lead * $product((float)$g['at']));
                } else {
                    $this->onlyTheMarkedOne($p, function (string $c) use ($product, $lead): bool {
                        foreach ([-5.3, -0.4, 0.7, 5.9] as $x) {
                            if (abs($this->ev($c, ['x' => $x]) - $lead * $product($x)) > 1e-7) {
                                return false;
                            }
                        }
                        return true;
                    });
                }
            } else {
                [[$c1, $v1], [$c2, $v2]] = $g['pts'];
                $this->assertStringContainsString('P(' . $this->minus($c1) . ') = ' . $this->minus($v1) . ' and P(' . $this->minus($c2) . ') = ' . $this->minus($v2) . '.', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($c1, $v1, $c2, $v2): bool {
                    $R = fn(float $x): float => (float)$this->ev($c, ['x' => $x]);
                    return abs($R((float)$c1) - $v1) < 1e-9 && abs($R((float)$c2) - $v2) < 1e-9 && abs($R(0.0) - 2 * $R(1.0) + $R(2.0)) < 1e-9;
                });
            }
        });
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }

    /** A root [re, co, d] (re + co·√d, where d = −1 makes it re + co·i) as a complex number. */
    private function rootValue(array $root): array
    {
        [$re, $co, $d] = $root;
        return $d === -1 ? [(float)$re, (float)$co] : [$re + $co * sqrt($d), 0.0];
    }

    /** The roots given, and with them the conjugate of each one that is not rational: how many there are. */
    private function closure(array $roots): array
    {
        $all = [];
        foreach ($roots as [$re, $co, $d]) {
            $all["$re|$co|" . ($co === 0 ? 1 : $d)] = [$re, $co, $d];
            if ($co !== 0) {
                $all["$re|" . -$co . "|$d"] = [$re, -$co, $d];
            }
        }
        return array_values($all);
    }

    /** The roots named on the page ("has the roots 2, 3i and 1 − i") are the ones in 'given'. */
    private function rootsOnThePage(array $p): void
    {
        $this->assertSame(1, preg_match('/has the roots (.+?)[?.]/u', $p['prompt'], $m), $p['prompt']);
        $said = $this->rootsIn(str_replace([', ', ' and '], ' or ', $m[1]), true);
        $this->assertNotNull($said, $m[1]);
        $this->assertCount(count($p['given']['roots']), $said, $p['prompt']);
        foreach ($p['given']['roots'] as $i => $root) {
            $z = $this->rootValue($root);
            $this->assertEqualsWithDelta($z[0], $said[$i][0], 1e-9, $p['prompt']);
            $this->assertEqualsWithDelta($z[1], $said[$i][1], 1e-9, $p['prompt']);
        }
    }

    public function testSolvingCubicAndQuarticEquations(): void
    {
        $kinds = $this->each('poly_solve', function (array $p): void {
            $g = $p['given'];
            if (isset($g['count'])) {
                $this->checkCount($p);
            } elseif (isset($g['eq'])) {
                $this->checkRoots($p);
                if (isset($g['factors'])) {
                    $this->assertStringContainsString($g['eq'][0] . ' = ' . $g['factors'] . '.', $p['prompt']);
                    $this->assertTrue($this->sameExpr($g['factors'], $g['eq'][0]), $p['prompt']);
                }
            } elseif (isset($g['roots'])) {
                $this->rootsOnThePage($p);
                $all = $this->closure($g['roots']);
                if (($g['ask'] ?? '') === 'degree') {
                    $this->typedIs($p, (float)count($all));
                    return;
                }
                // Of the degree there are roots (conjugates counted), and 0 at each of them.
                $this->onlyTheMarkedOne($p, function (string $c) use ($all): bool {
                    $coefs = $this->coefsOf($c);
                    if (count($coefs) - 1 !== count($all)) {
                        return false;
                    }
                    foreach ($all as $root) {
                        if ($this->cabs($this->cpoly($coefs, $this->rootValue($root))) > 1e-6) {
                            return false;
                        }
                    }
                    return true;
                });
            } else {
                // The rational root theorem: every p/q with p a factor of the constant and q of the leading coefficient.
                $this->assertStringContainsString($g['P'] . ' = 0', $p['prompt']);
                $coefs = $this->coefsOf($g['P']);
                $this->assertEqualsWithDelta($g['c'], $coefs, 1e-6);
                [$lead, $const] = [(int)abs($g['c'][0]), (int)abs($g['c'][count($g['c']) - 1])];
                $possible = [];
                for ($q = 1; $q <= $lead; $q++) {
                    for ($n = 1; $n <= $const; $n++) {
                        if ($lead % $q === 0 && $const % $n === 0) {
                            $possible[(string)round($n / $q, 9)] = true;
                            $possible[(string)round(-$n / $q, 9)] = true;
                        }
                    }
                }
                if ($g['ask'] === 'count') {
                    $this->typedIs($p, (float)count($possible));
                } elseif ($g['ask'] === 'cannot') {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => !isset($possible[(string)round((float)$this->ev($c), 9)]));
                } else {
                    $this->onlyTheMarkedOne($p, function (string $c) use ($possible): bool {
                        $said = [];
                        foreach (explode(', ', $c) as $piece) {
                            $both = str_starts_with($piece, '±');
                            $value = (float)$this->ev($both ? substr($piece, strlen('±')) : $piece);
                            $said[(string)round($value, 9)] = true;
                            if ($both) {
                                $said[(string)round(-$value, 9)] = true;
                            }
                        }
                        ksort($said);
                        ksort($possible);
                        return array_keys($said) === array_keys($possible);
                    });
                }
            }
        });
        $this->assertGreaterThanOrEqual(18, count($kinds), implode(', ', $kinds));
    }

    /** The worked examples of the lessons that are equations with their roots: the roots are roots. */
    public function testTheLessonsThatSolveAnEquation(): void
    {
        foreach ([
            ['x² − 6x + 4', 'x = 3 ± √5'], ['x² + 4x + 13', 'x = −2 ± 3i'], ['2x² − 6x + 1', 'x = (3 ± √7)/2'], ['x² + 2x + 6', 'x = −1 ± i√5'], ['3x² − 4x − 2', 'x = (2 ± √10)/3'],
            ['x⁴ − 5x² + 4', 'x = ±1 or x = ±2'], ['x³ − 4x² + 3x + 2', 'x = 2 or x = 1 ± √2'], ['x³ − 8', 'x = 2 or x = −1 ± i√3'], ['x³ − 3x² − 4x + 12', 'x = 3 or x = ±2'], ['x³ − 2x² + 9x − 18', 'x = 2 or x = ±3i'],
        ] as [$poly, $roots]) {
            $this->assertTrue($this->rootsAre($this->rootsIn($roots), $this->coefsOf($poly)), "$poly: $roots");
        }
        $this->assertFalse($this->rootsAre($this->rootsIn('x = 3 ± √6'), $this->coefsOf('x² − 6x + 4')));
        $this->assertFalse($this->rootsAre($this->rootsIn('x = 2'), $this->coefsOf('x³ − 8')));
        $this->assertTrue($this->sameExpr('2(x − 3)² − 11', '2x² − 12x + 7'));
        $this->assertTrue($this->sameExpr('(x − 3)(x² + x − 2) + 3', 'x³ − 2x² − 5x + 9'));
        $this->assertTrue($this->sameExpr('(x + 2)(x² − 2x − 3) + 12', 'x³ − 7x + 6'));
        $this->assertTrue($this->sameExpr('(2x − 1)(x² + x − 2) + 3', '2x³ + x² − 5x + 5'));
        $this->assertTrue($this->sameExpr('(x² + 1)(x + 2) − 2x + 2', 'x³ + 2x² − x + 4'));
        $this->assertTrue($this->sameExpr('2(x + 1)(x − 2)(x − 3)', '2x³ − 8x² + 2x + 12'));
    }
}
