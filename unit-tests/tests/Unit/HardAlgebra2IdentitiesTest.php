<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * Unit 10 of "Hard Algebra II" (HardAlgebra2Identities). Every identity is
 * checked by putting numbers in: the expression on the page and each answer
 * offered are worked out at several angles, and only the marked answer may
 * agree everywhere. Exact values are compared with PHP's own sin and cos;
 * angles are found again from their quadrants; equations are tried at every
 * half degree; and complex numbers are read off the page ("2 cis 150°",
 * "−3√3 + 3i") and multiplied out here, roots being found by iteration
 * (Durand-Kerner), not by the formula the page teaches.
 */
final class HardAlgebra2IdentitiesTest extends TestCase
{
    use HardAlgebra2Checks;

    /** Angles (radians) that are no one's special case, in every quadrant. */
    private const POINTS = [0.37, 1.13, 2.41, 3.9, 5.2, -0.83];

    // ---- reading the page ---------------------------------------------------------------

    /** What an expression written as on the page is worth: "sin²x", "cos 2θ", "sin(180° − x)", "|x|", "x⁴". x and θ are in radians. */
    private function tv(string $e, array $vars = []): ?float
    {
        $e = strtr($e, ['⁴' => '^4', '⁶' => '^6']);
        $e = (string)preg_replace('/\|([^|]+)\|/u', '√((($1))^2)', $e);
        $e = (string)preg_replace('/(−?\d+(?:\.\d+)?)°/u', '($1*π/180)', $e);
        return MathAnswer::value($e, $vars);
    }

    /** Whether two expressions agree at every point (where both have a value; one having a value where the other has none is a difference). */
    private function same(string $a, string $b, ?array $points = null): bool
    {
        $compared = 0;
        foreach ($points ?? self::POINTS as $x) {
            $vars = ['x' => $x, 'theta' => $x, 'y' => 0.71 * $x + 0.4];
            [$va, $vb] = [$this->tv($a, $vars), $this->tv($b, $vars)];
            if ($va === null || $vb === null) {
                if (($va === null) !== ($vb === null)) {
                    return false;
                }
                continue;
            }
            if (abs($va - $vb) > 1e-7 * max(1.0, abs($va))) {
                return false;
            }
            $compared++;
        }
        $this->assertGreaterThanOrEqual(3, $compared, "too few points to compare '$a' and '$b'");
        return true;
    }

    /** Of the answers offered, only the marked one is identically equal to $expr; and every answer can be read. */
    private function identical(array $p, string $expr): void
    {
        foreach ($p['choices'] as $c) {
            $this->assertNotNull($this->tv($c, ['x' => 0.37, 'theta' => 0.37, 'y' => 0.66]), "cannot read '$c'");
        }
        $this->assertNotNull($this->tv($expr, ['x' => 0.37, 'theta' => 0.37, 'y' => 0.66]), "cannot read '$expr'");
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($c, $expr));
    }

    /** Of the answers offered, only the marked one is the number $value. */
    private function numberIs(array $p, float $value, array $vars = []): void
    {
        if (!isset($p['choices'])) {
            $this->typedIs($p, $value, 1e-9);
            return;
        }
        $this->onlyTheMarkedOne($p, function (string $c) use ($value, $vars): bool {
            $v = $this->tv($c, $vars);
            $this->assertNotNull($v, "cannot read '$c'");
            return abs($v - $value) < 1e-9;
        });
    }

    /** The angle (radians, from 0 to 2π) in a quadrant whose sin, cos or tan is $value. */
    private function angleIn(string $f, float $value, int $quadrant): float
    {
        $candidates = ['sin' => [asin($value), M_PI - asin($value)], 'cos' => [acos($value), -acos($value)], 'tan' => [atan($value), atan($value) + M_PI]][$f];
        $found = [];
        foreach ($candidates as $a) {
            $a = fmod($a + 4 * M_PI, 2 * M_PI);
            if ((int)floor($a / (M_PI / 2)) + 1 === $quadrant) {
                $found[] = $a;
            }
        }
        $this->assertCount(1, $found, "no angle in quadrant $quadrant with $f = $value");
        return $found[0];
    }

    private function fn(string $f, float $x): float
    {
        return match ($f) {
            'sin' => sin($x), 'cos' => cos($x), 'tan' => tan($x), 'cot' => cos($x) / sin($x), 'sec' => 1 / cos($x), 'csc' => 1 / sin($x),
        };
    }

    // ---- complex numbers ------------------------------------------------------------------

    /** A complex number as on the page, as [real, imaginary]: "2 cis 150°", "(1/8) cis 60°", "cis(−30°)", "−3√3 + 3i", "1/2 + (√3/2)i", "2(cos 60° + i sin 60°)". */
    private function cz(string $text): array
    {
        $text = trim($text);
        if (preg_match('/^(.*?)\s*cis\s*\(?(−?[\d.]+)°\)?$/u', $text, $m) === 1) {
            $r = $m[1] === '' ? 1.0 : $this->tv($m[1]);
            $this->assertNotNull($r, "cannot read the modulus in '$text'");
            $a = deg2rad((float)str_replace('−', '-', $m[2]));
            return [$r * cos($a), $r * sin($a)];
        }
        $e = (string)preg_replace('/(?<![a-z])i(?![a-z])/u', 'y', $text);
        [$re, $both] = [$this->tv($e, ['y' => 0.0]), $this->tv($e, ['y' => 1.0])];
        $this->assertNotNull($re, "cannot read the complex number '$text'");
        $this->assertNotNull($both, "cannot read the complex number '$text'");
        $this->assertEqualsWithDelta($re + 2 * ($both - $re), (float)$this->tv($e, ['y' => 2.0]), 1e-9, "'$text' is not a + bi");
        return [$re, $both - $re];
    }

    private function mul(array $a, array $b): array
    {
        return [$a[0] * $b[0] - $a[1] * $b[1], $a[0] * $b[1] + $a[1] * $b[0]];
    }

    private function div(array $a, array $b): array
    {
        $d = $b[0] * $b[0] + $b[1] * $b[1];
        return [($a[0] * $b[0] + $a[1] * $b[1]) / $d, ($a[1] * $b[0] - $a[0] * $b[1]) / $d];
    }

    /** z to a whole power, by multiplying it out. */
    private function cpow(array $z, int $n): array
    {
        $w = [1.0, 0.0];
        for ($i = 0; $i < abs($n); $i++) {
            $w = $this->mul($w, $z);
        }
        return $n < 0 ? $this->div([1.0, 0.0], $w) : $w;
    }

    private function near(array $a, array $b, float $within = 1e-7): bool
    {
        return hypot($a[0] - $b[0], $a[1] - $b[1]) < $within * max(1.0, hypot($b[0], $b[1]));
    }

    /** The argument in degrees, from 0 up to 360. */
    private function arg(array $z): float
    {
        $a = fmod(rad2deg(atan2($z[1], $z[0])) + 360, 360);
        return $a > 360 - 1e-7 ? 0.0 : (abs($a) < 1e-7 ? 0.0 : $a);
    }

    /** The n solutions of zⁿ = c, found by iteration (Durand-Kerner). @return array<int,array{0:float,1:float}> */
    private function roots(int $n, array $c): array
    {
        $size = hypot($c[0], $c[1]) ** (1 / $n);
        $z = [];
        for ($k = 0; $k < $n; $k++) {
            $z[] = [$size * 1.1 * cos(0.4 + 2.3 * $k), $size * 0.9 * sin(0.4 + 2.3 * $k)];
        }
        for ($round = 0; $round < 400; $round++) {
            foreach ($z as $k => $zk) {
                $top = $this->cpow($zk, $n);
                $top = [$top[0] - $c[0], $top[1] - $c[1]];
                $bottom = [1.0, 0.0];
                foreach ($z as $j => $zj) {
                    if ($j !== $k) {
                        $bottom = $this->mul($bottom, [$zk[0] - $zj[0], $zk[1] - $zj[1]]);
                    }
                }
                $step = $this->div($top, $bottom);
                $z[$k] = [$zk[0] - $step[0], $zk[1] - $step[1]];
            }
        }
        foreach ($z as $k => $zk) {
            $this->assertTrue($this->near($this->cpow($zk, $n), $c, 1e-8), 'the iteration found a root');
            foreach ($z as $j => $zj) {
                $this->assertTrue($j === $k || !$this->near($zk, $zj, 1e-6), 'the roots are different');
            }
        }
        return $z;
    }

    /** Whether a list of numbers is exactly a set of roots. */
    private function isTheSet(array $numbers, array $roots): bool
    {
        if (count($numbers) !== count($roots)) {
            return false;
        }
        foreach ($roots as $root) {
            $hits = count(array_filter($numbers, fn(array $z): bool => $this->near($z, $root, 1e-6)));
            if ($hits !== 1) {
                return false;
            }
        }
        return true;
    }

    private function raised(string $base, int $n): string
    {
        return $base . strtr((string)$n, ['-' => '⁻', '0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    // ---- the identities ---------------------------------------------------------------------

    public function testFundamentalIdentities(): void
    {
        $kinds = $this->each('fundamental_identities', function (array $p): void {
            $g = $p['given'];
            $this->assertStringContainsString($g['expr'], $p['prompt']);
            if (isset($p['choices'])) {
                $this->identical($p, $g['expr']);
                return;
            }
            foreach (self::POINTS as $x) {
                $this->typedIs($p, (float)$this->tv($g['expr'], ['x' => $x, 'theta' => $x]));
            }
        });
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }

    public function testProvingIdentities(): void
    {
        $kinds = $this->each('identity_proofs', function (array $p): void {
            $g = $p['given'];
            if (isset($g['identity'])) {
                // Each answer is an equation: the marked one is the only identity, or the only one that is not.
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $sides = explode(' = ', $c);
                    $this->assertCount(2, $sides, $c);
                    return $this->same($sides[0], $sides[1]) === $g['identity'];
                });
            } elseif (isset($g['den'])) {
                // The conjugate: the only multiplier that turns the denominator into one term.
                $this->assertStringContainsString($g['den'], $p['prompt']);
                $v = $g['var'];
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $v): bool {
                    foreach (["sin²$v", "cos²$v", "tan²$v", "cot²$v", '1'] as $term) {
                        if ($this->same("({$g['den']})($c)", $term)) {
                            return true;
                        }
                    }
                    return false;
                });
            } elseif (isset($g['equation'])) {
                // A counterexample: the only angle offered at which the two sides differ.
                [$left, $right] = $g['equation'];
                $this->assertStringContainsString("$left = $right", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($left, $right): bool {
                    $this->assertSame(1, preg_match('/^x = (−?\d+)°$/u', $c, $m), $c);
                    $x = deg2rad((float)str_replace('−', '-', $m[1]));
                    [$l, $r] = [$this->tv($left, ['x' => $x]), $this->tv($right, ['x' => $x])];
                    $this->assertNotNull($l, "$left at $c");
                    $this->assertNotNull($r, "$right at $c");
                    return abs($l - $r) > 1e-6;
                });
            } else {
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                $this->identical($p, $g['expr']);
                if ($p['kind'] === 'missing line of a proof') {
                    // Every line that is shown is equal to the first one too.
                    foreach (array_slice(explode("\n", $p['prompt']), 2) as $line) {
                        $line = (string)preg_replace('/^\d+\. = /', '', $line);
                        $this->assertTrue($line === '?' || $this->same($line, $g['expr']), $line);
                    }
                }
            }
        });
        $this->assertGreaterThanOrEqual(7, count($kinds), implode(', ', $kinds));
    }

    public function testCofunctionsEvenAndOdd(): void
    {
        $kinds = $this->each('cofunction_even_odd', function (array $p): void {
            $g = $p['given'];
            if (isset($g['want'])) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $this->assertStringStartsWith('f(x) = ', $c);
                    $f = substr($c, strlen('f(x) = '));
                    [$even, $odd] = [true, true];
                    foreach ([0.37, 1.13, 2.41, 0.9] as $x) {
                        [$a, $b] = [$this->tv($f, ['x' => $x]), $this->tv($f, ['x' => -$x])];
                        $this->assertNotNull($a, $f);
                        $this->assertNotNull($b, $f);
                        $even = $even && abs($a - $b) < 1e-9;
                        $odd = $odd && abs($a + $b) < 1e-9;
                    }
                    return ($even ? 'even' : ($odd ? 'odd' : 'neither')) === $g['want'];
                });
            } elseif (isset($g['a'])) {
                $this->assertStringContainsString("{$g['f']} {$g['a']}° = k", $p['prompt']);
                $this->assertStringContainsString($g['g'], $p['prompt']);
                $this->assertStringContainsString(str_replace('-', '−', (string)$g['b']) . '°', $p['prompt']);
                $k = $this->fn($g['f'], deg2rad($g['a']));
                $this->numberIs($p, $this->fn($g['g'], deg2rad($g['b'])), ['k' => $k]);
            } elseif (isset($g['equation'])) {
                // Every quarter of a degree at which both angles are acute and the two sides, as written on the page, are equal.
                $this->assertStringContainsString($g['equation'], $p['prompt']);
                [$left, $right] = explode(' = ', $g['equation']);
                $found = [];
                for ($i = 1; $i < 360; $i++) {
                    $x = $i / 4;
                    [$a, $b] = [$g['p'] * $x + $g['b'], $g['q'] * $x + $g['d']];
                    if ($a > 0 && $a < 90 && $b > 0 && $b < 90) {
                        [$l, $r] = [$this->tv($left, ['x' => deg2rad($x)]), $this->tv($right, ['x' => deg2rad($x)])];
                        if ($l !== null && $r !== null && abs($l - $r) < 1e-9 * max(1.0, abs($l))) {
                            $found[] = $x;
                        }
                    }
                }
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, $found[0]);
            } else {
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                if (isset($g['var'])) {
                    $this->identical($p, $g['expr']);
                } else {
                    $this->numberIs($p, (float)$this->tv($g['expr']));
                }
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testSumAndDifferenceFormulas(): void
    {
        $kinds = $this->each('sum_difference', function (array $p): void {
            $g = $p['given'];
            $sign = ($g['plus'] ?? true) ? 1 : -1;
            if (isset($g['sinA'])) {
                $this->assertStringContainsString("sin A = {$g['sinA']} with A in quadrant " . ['I', 'II', 'III', 'IV'][$g['qa'] - 1] . ',', $p['prompt']);
                $this->assertStringContainsString("cos B = {$g['cosB']} with B in quadrant " . ['I', 'II', 'III', 'IV'][$g['qb'] - 1] . '.', $p['prompt']);
                $this->assertStringContainsString("Find {$g['f']}(A " . ($sign > 0 ? '+' : '−') . ' B)', $p['prompt']);
                $a = $this->angleIn('sin', (float)$this->tv($g['sinA']), $g['qa']);
                $b = $this->angleIn('cos', (float)$this->tv($g['cosB']), $g['qb']);
                $this->typedIs($p, $this->fn($g['f'], $a + $sign * $b));
            } elseif (isset($g['tanA'])) {
                $this->assertStringContainsString("tan A = {$g['tanA']} and tan B = {$g['tanB']}.", $p['prompt']);
                $this->assertStringContainsString('Find tan(A ' . ($sign > 0 ? '+' : '−') . ' B)', $p['prompt']);
                $this->typedIs($p, tan(atan((float)$this->tv($g['tanA'])) + $sign * atan((float)$this->tv($g['tanB']))));
            } elseif (str_contains($g['expr'], 'A')) {
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                $xy = static fn(string $t): string => strtr($t, ['A' => 'x', 'B' => 'y']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($xy($c), $xy($g['expr'])));
            } else {
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                if (isset($g['var'])) {
                    $this->identical($p, $g['expr']);
                } else {
                    $this->numberIs($p, (float)$this->tv($g['expr']));
                }
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }

    /** The whole and half degrees from 0° up to 360° at which the two sides, as written, are equal. @return float[] */
    private function solutionsInATurn(string $left, string $right): array
    {
        $found = [];
        for ($i = 0; $i < 720; $i++) {
            $t = deg2rad($i / 2);
            [$l, $r] = [$this->tv($left, ['theta' => $t]), $this->tv($right, ['theta' => $t])];
            if ($l !== null && $r !== null && abs($l - $r) < 1e-9) {
                $found[] = $i / 2;
            }
        }
        return $found;
    }

    public function testDoubleAngles(): void
    {
        $kinds = $this->each('double_angle', function (array $p): void {
            $g = $p['given'];
            if (isset($g['from'])) {
                $this->assertStringContainsString("{$g['from']} θ = {$g['value']}", $p['prompt']);
                $value = (float)$this->tv($g['value']);
                if (!isset($g['q'])) {
                    $this->typedIs($p, cos(2 * ($g['from'] === 'sin' ? asin($value) : acos($value))));
                    return;
                }
                $roman = ['I', 'II', 'III', 'IV'];
                $this->assertStringContainsString('θ is in quadrant ' . $roman[$g['q'] - 1] . '.', $p['prompt']);
                $theta = $this->angleIn($g['from'], $value, $g['q']);
                if (isset($g['ask'])) {
                    $this->assertStringContainsString("Find {$g['ask']} 2θ", $p['prompt']);
                    $this->typedIs($p, $this->fn($g['ask'], 2 * $theta));
                } else {
                    $double = fmod(2 * $theta, 2 * M_PI);
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === 'Quadrant ' . $roman[(int)floor($double / (M_PI / 2))]);
                }
            } elseif (isset($g['equation'])) {
                [$left, $right] = $g['equation'];
                $this->assertStringContainsString("$left = $right", $p['prompt']);
                $found = $this->solutionsInATurn($left, $right);
                if (!isset($p['choices'])) {
                    $this->typedIs($p, (float)count($found));
                    return;
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($found): bool {
                    $this->assertSame(1, preg_match('/^θ = ((\d+°)(, \d+°)*)$/u', $c, $m), $c);
                    return array_map('floatval', explode(', ', str_replace('°', '', $m[1]))) == $found;
                });
            } else {
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                if (!empty($g['not'])) {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => !$this->same($c, $g['expr']));
                } elseif (isset($g['var'])) {
                    $this->identical($p, $g['expr']);
                } else {
                    $this->numberIs($p, (float)$this->tv($g['expr']));
                }
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }

    public function testHalfAngles(): void
    {
        $kinds = $this->each('half_angle', function (array $p): void {
            $g = $p['given'];
            if (isset($g['from'])) {
                $this->assertStringContainsString("{$g['from']} θ = {$g['value']} and " . str_replace('-', '−', "{$g['lo']}° < θ < {$g['hi']}°"), $p['prompt']);
                $this->assertStringContainsString("Find {$g['ask']}(θ/2)", $p['prompt']);
                $value = (float)$this->tv($g['value']);
                $base = $g['from'] === 'cos' ? [rad2deg(acos($value)), -rad2deg(acos($value))] : [rad2deg(asin($value)), 180 - rad2deg(asin($value))];
                $found = [];
                foreach ($base as $angle) {
                    for ($k = -2; $k <= 2; $k++) {
                        if ($angle + 360 * $k > $g['lo'] && $angle + 360 * $k < $g['hi']) {
                            $found[] = $angle + 360 * $k;
                        }
                    }
                }
                $this->assertCount(1, $found, $p['prompt']);
                $this->numberIs($p, $this->fn($g['ask'], deg2rad($found[0] / 2)));
            } elseif (isset($g['lo'])) {
                $this->assertStringContainsString("{$g['lo']}° < θ < {$g['hi']}°", $p['prompt']);
                $expected = [];
                foreach ([$g['lo'] + 3, $g['lo'] + 45, $g['hi'] - 3] as $theta) {
                    $expected['sin(θ/2) ' . (sin(deg2rad($theta / 2)) > 0 ? '>' : '<') . ' 0 and cos(θ/2) ' . (cos(deg2rad($theta / 2)) > 0 ? '>' : '<') . ' 0'] = true;
                }
                $this->assertCount(1, $expected, 'the signs do not change inside the range');
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => isset($expected[$c]));
            } else {
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                if (isset($g['var'])) {
                    $this->identical($p, $g['expr']);
                } else {
                    $this->numberIs($p, (float)$this->tv($g['expr']));
                }
            }
        });
        $this->assertGreaterThanOrEqual(11, count($kinds), implode(', ', $kinds));
    }

    // ---- complex numbers in trig form ---------------------------------------------------------

    /** An answer in trig form is written with a positive modulus and an argument from 0° up to 360°. */
    private function assertTrigForm(string $marked): void
    {
        $this->assertSame(1, preg_match('/^(.*?)\s*cis (\d+)°$/u', $marked, $m), $marked);
        $this->assertLessThan(360, (int)$m[2], $marked);
        $this->assertGreaterThan(0, $m[1] === '' ? 1.0 : (float)$this->tv($m[1]), $marked);
    }

    public function testTrigForm(): void
    {
        $kinds = $this->each('cis_form', function (array $p): void {
            $g = $p['given'];
            $this->assertStringContainsString($g['z'], $p['prompt']);
            $z = $this->cz($g['z']);
            if (!isset($p['choices'])) {
                $this->typedIs($p, $p['kind'] === 'modulus' ? hypot($z[0], $z[1]) : $this->arg($z), 1e-7);
                return;
            }
            if (isset($g['ask'])) {
                $z = $g['ask'] === 'conjugate' ? [$z[0], -$z[1]] : [-$z[0], -$z[1]];
            }
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->cz($c), $z));
            if (str_contains($p['prompt'], 'in trig form') || $p['kind'] === 'coterminal argument') {
                $this->assertTrigForm($this->marked($p));
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testProductsAndQuotientsInTrigForm(): void
    {
        $kinds = $this->each('cis_multiply', function (array $p): void {
            $g = $p['given'];
            $z = [];
            foreach ($g['z'] as $text) {
                $this->assertStringContainsString($text, $p['prompt']);
                $z[] = $this->cz($text);
            }
            $i = [0.0, 1.0];
            switch ($g['op']) {
                case '×':
                    $this->assertStringContainsString("({$g['z'][0]})({$g['z'][1]})", $p['prompt']);
                    $w = $this->mul($z[0], $z[1]);
                    break;
                case '÷':
                    $this->assertStringContainsString("({$g['z'][0]}) ÷ ({$g['z'][1]})", $p['prompt']);
                    $w = $this->div($z[0], $z[1]);
                    break;
                case 'reciprocal':
                    $this->assertStringContainsString("1/({$g['z'][0]})", $p['prompt']);
                    $w = $this->div([1.0, 0.0], $z[0]);
                    break;
                case 'square':
                    $this->assertStringContainsString("({$g['z'][0]})²", $p['prompt']);
                    $w = $this->mul($z[0], $z[0]);
                    break;
                default:
                    $this->assertStringContainsString("Write {$g['op']} in trig form", $p['prompt']);
                    $by = ['iz' => $i, '−iz' => [0.0, -1.0], 'z/i' => $this->div([1.0, 0.0], $i), 'i²z' => $this->mul($i, $i), 'i³z' => $this->mul($i, $this->mul($i, $i))][$g['op']];
                    $w = $this->mul($by, $z[0]);
            }
            if (!isset($p['choices'])) {
                $this->typedIs($p, round($this->arg($w), 6), 1e-6);
                return;
            }
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->cz($c), $w));
            if (str_contains($p['prompt'], 'Give the answer as r cis θ')) {
                $this->assertTrigForm($this->marked($p));
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testDeMoivre(): void
    {
        $kinds = $this->each('demoivre', function (array $p): void {
            $g = $p['given'];
            $z = $this->cz($g['z']);
            if (isset($g['want'])) {
                $this->assertStringContainsString("z = {$g['z']}\n", $p['prompt']);
                $this->assertStringContainsString("zⁿ is {$g['want']}?", $p['prompt']);
                $size = hypot($z[0], $z[1]);
                $unit = [$z[0] / $size, $z[1] / $size];
                $w = [1.0, 0.0];
                $first = 0;
                for ($n = 1; $n <= 400 && $first === 0; $n++) {
                    $w = $this->mul($w, $unit);
                    $real = abs($w[1]) < 1e-9;
                    $hit = str_starts_with($g['want'], 'a real') ? $real : (str_starts_with($g['want'], 'a positive') ? $real && $w[0] > 0 : abs($w[0]) < 1e-9);
                    $first = $hit ? $n : 0;
                }
                $this->typedIs($p, (float)$first);
                return;
            }
            $this->assertStringContainsString($this->raised("({$g['z']})", $g['n']), $p['prompt']);
            $w = $this->cpow($z, $g['n']);
            if (!isset($p['choices'])) {
                $this->typedIs($p, $p['kind'] === 'modulus of a power' ? hypot($w[0], $w[1]) : round($this->arg($w), 6), 1e-6);
                return;
            }
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->cz($c), $w));
            if (str_contains($p['prompt'], 'in trig form')) {
                $this->assertTrigForm($this->marked($p));
            }
        });
        $this->assertGreaterThanOrEqual(9, count($kinds), implode(', ', $kinds));
    }

    public function testAllTheRoots(): void
    {
        $kinds = $this->each('complex_roots', function (array $p): void {
            $g = $p['given'];
            $this->assertStringContainsString($g['c'], $p['prompt']);
            $n = $g['n'];
            $c = $this->cz($g['c']);
            $roots = $this->roots($n, $c);
            $sizes = array_map(static fn(array $z): float => hypot($z[0], $z[1]), $roots);
            $args = array_map(fn(array $z): float => $this->arg($z), $roots);
            sort($args);
            if (isset($g['ask'])) {
                $notReal = array_values(array_filter($roots, static fn(array $z): bool => abs($z[1]) > 1e-7));
                switch ($g['ask']) {
                    case 'count':
                        $this->assertStringContainsString($this->raised('z', $n) . ' = ', $p['prompt']);
                        $value = count($roots);
                        break;
                    case 'modulus':
                        $this->assertEqualsWithDelta(min($sizes), max($sizes), 1e-7);
                        $value = $sizes[0];
                        break;
                    case 'spacing':
                        $gaps = [];
                        foreach ($args as $k => $a) {
                            $gaps[] = $k === 0 ? $a + 360 - $args[$n - 1] : $a - $args[$k - 1];
                        }
                        $this->assertEqualsWithDelta(min($gaps), max($gaps), 1e-6);
                        $value = $gaps[0];
                        break;
                    case 'quadrant':
                        $this->assertStringContainsString('quadrant ' . ['I', 'II', 'III', 'IV'][$g['quadrant'] - 1] . '.', $p['prompt']);
                        $inside = array_values(array_filter($args, static fn(float $a): bool => $a > 90 * ($g['quadrant'] - 1) + 1e-6 && $a < 90 * $g['quadrant'] - 1e-6));
                        $this->assertCount(1, $inside, $p['prompt']);
                        $value = $inside[0];
                        break;
                    case 'sum of all':
                        $value = array_sum(array_column($roots, 0));
                        $this->assertEqualsWithDelta(0.0, array_sum(array_column($roots, 1)), 1e-7);
                        break;
                    case 'product of all':
                        $product = array_reduce($roots, fn(array $w, array $z): array => $this->mul($w, $z), [1.0, 0.0]);
                        $this->assertEqualsWithDelta(0.0, $product[1], 1e-6);
                        $value = $product[0];
                        break;
                    case 'sum of the two that are not real':
                        $this->assertCount(2, $notReal);
                        $value = $notReal[0][0] + $notReal[1][0];
                        break;
                    default:
                        $this->assertSame('product of the two that are not real', $g['ask']);
                        $this->assertCount(2, $notReal);
                        $value = $this->mul($notReal[0], $notReal[1])[0];
                }
                $this->typedIs($p, round((float)$value, 6), 1e-6);
                return;
            }
            switch ($p['kind']) {
                case 'arguments of the roots':
                    $this->assertStringContainsString("are {$g['modulus']} cis θ", $p['prompt']);
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g, $roots): bool {
                        $this->assertSame(1, preg_match('/^\d+°(, \d+°)*$/u', $c), $c);
                        return $this->isTheSet(array_map(fn(string $a): array => $this->cz("{$g['modulus']} cis $a"), explode(', ', $c)), $roots);
                    });
                    break;
                case 'which is a root':
                    $this->onlyTheMarkedOne($p, fn(string $choice): bool => $this->near($this->cpow($this->cz($choice), $n), $c, 1e-6));
                    break;
                case 'the polygon of the roots':
                    $this->assertEqualsWithDelta(min($sizes), max($sizes), 1e-7);
                    $this->onlyTheMarkedOne($p, function (string $choice) use ($roots, $sizes): bool {
                        $this->assertSame(1, preg_match('/^(an equilateral triangle|a square|a regular pentagon|a regular hexagon|a regular octagon) with its corners on the circle of radius (\d+) centred at 0$/', $choice, $m), $choice);
                        $sides = ['an equilateral triangle' => 3, 'a square' => 4, 'a regular pentagon' => 5, 'a regular hexagon' => 6, 'a regular octagon' => 8][$m[1]];
                        return $sides === count($roots) && abs((float)$m[2] - $sizes[0]) < 1e-7;
                    });
                    break;
                default:
                    $this->assertStringStartsWith('all the roots', $p['kind']);
                    $this->onlyTheMarkedOne($p, fn(string $choice): bool => $this->isTheSet(array_map(fn(string $z): array => $this->cz($z), explode(', ', $choice)), $roots));
            }
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }
}
