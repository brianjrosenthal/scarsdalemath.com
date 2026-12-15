<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * Unit 2 of "Hard Algebra II" (HardAlgebra2Radicals): every radical answer is
 * compared, as a number, with the expression on the page (at negative and at
 * positive x where there is a letter); every equation is tried at every point
 * of a grid; and the complex arithmetic is done again here, on pairs of
 * numbers.
 */
final class HardAlgebra2RadicalsTest extends TestCase
{
    use HardAlgebra2Checks;

    private const RAISED = ['-' => '⁻', '0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹'];

    /** A whole number in raised digits. */
    private function sup(int $n): string
    {
        return strtr((string)$n, self::RAISED);
    }

    /** What ev() gives, for an expression that may also have cube roots (∛) and roots with a raised index (⁴√ … ⁹√) in it. */
    private function val(string $expr, array $vars = []): ?float
    {
        $index = ['⁴' => 4, '⁵' => 5, '⁶' => 6, '⁷' => 7, '⁸' => 8, '⁹' => 9];
        $pattern = '/(∛|[⁴⁵⁶⁷⁸⁹]√)(\((?:[^()]|\((?:[^()]|\([^()]*\))*\))*\)|\d+|[xy])/u';
        while (preg_match($pattern, $expr, $m, PREG_OFFSET_CAPTURE) === 1) {
            $n = $m[1][0] === '∛' ? 3 : $index[mb_substr($m[1][0], 0, 1)];
            $inner = $this->val($m[2][0], $vars);
            if ($inner === null || ($inner < 0 && $n % 2 === 0)) {
                return null;
            }
            $root = ($inner < 0 ? -1 : 1) * abs($inner) ** (1 / $n);
            $expr = substr($expr, 0, $m[0][1]) . '(' . sprintf('%.14F', $root) . ')' . substr($expr, $m[0][1] + strlen($m[0][0]));
        }
        return $this->ev($expr, $vars);
    }

    private function near(?float $a, ?float $b): bool
    {
        return $a !== null && $b !== null && abs($a - $b) < 1e-7 * max(1.0, abs($a), abs($b));
    }

    /** Every square root left in an answer is of a number with no square factor, and every cube root of one with no cube factor. */
    private function assertSimplest(string $text): void
    {
        preg_match_all('/(√|∛)(\d+)/u', $text, $found, PREG_SET_ORDER);
        foreach ($found as [, $sign, $n]) {
            $power = $sign === '√' ? 2 : 3;
            $this->assertGreaterThan(1, (int)$n, $text);
            for ($p = 2; $p ** $power <= (int)$n; $p++) {
                $this->assertNotSame(0, (int)$n % $p ** $power, "not in simplest radical form: $text");
            }
        }
    }

    /** a + bi as it is written on the page. */
    private function ct(int $re, int $im): string
    {
        $minus = static fn(int $n): string => str_replace('-', '−', (string)$n);
        $i = (abs($im) === 1 ? '' : (string)abs($im)) . 'i';
        if ($im === 0) {
            return $minus($re);
        }
        return $re === 0 ? ($im < 0 ? '−' : '') . $i : $minus($re) . ($im < 0 ? ' − ' : ' + ') . $i;
    }

    /** A number on the page as [real, imaginary]: what cxOf() reads, and "6i√2", "−i√5", "−2√3" too. */
    private function zOf(string $text): array
    {
        if (!str_contains($text, '√')) {
            return $this->cxOf($text);
        }
        if (!str_contains($text, 'i')) {
            return [(float)$this->ev($text), 0.0];
        }
        $rest = str_replace('i', '', $text);
        $value = $this->ev($rest);
        $this->assertNotNull($value, "cannot read '$text'");
        return [0.0, $value];
    }

    private function mul(array $z, array $w): array
    {
        return [$z[0] * $w[0] - $z[1] * $w[1], $z[0] * $w[1] + $z[1] * $w[0]];
    }

    private function sameZ(array $z, array $w): bool
    {
        return abs($z[0] - $w[0]) < 1e-9 && abs($z[1] - $w[1]) < 1e-9;
    }

    /** The solutions of an equation among the whole numbers and the halves from $from to $to. @return float[] */
    private function solutionsOf(array $equation, int $from = -40, int $to = 70): array
    {
        $found = [];
        for ($i = 2 * $from; $i <= 2 * $to; $i++) {
            if ($this->holds($equation[0], '=', $equation[1], $i / 2)) {
                $found[] = (float)($i / 2);
            }
        }
        return $found;
    }

    /** The equation in 'equation' is on the page, and the answer is exactly its solutions. */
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

    /** The expression in 'expr' is on the page, and the answer is what it is worth. */
    private function checkValue(array $p): void
    {
        $expr = $p['given']['expr'];
        $this->assertStringContainsString($expr, $p['prompt']);
        $value = $this->val($expr);
        $this->assertNotNull($value, $expr);
        if (isset($p['choices'])) {
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->val($c), $value));
            $this->assertSimplest($this->marked($p));
            $this->assertSame(0, preg_match('#/[^ ]*[√∛]#u', $this->marked($p)), 'a root is left in a denominator: ' . $this->marked($p));
        } else {
            $this->typedIs($p, $value);
        }
    }

    public function testSimplestRadicalForm(): void
    {
        $kinds = $this->each('rad_simplest', function (array $p): void {
            $g = $p['given'];
            if (isset($g['law'])) {
                // A law is true when its two sides agree for every a and b tried, and only the marked one is (or is not).
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [$left, $right] = explode(' = ', strtr($c, ['a' => 'x', 'b' => 'y']));
                    $true = true;
                    foreach ([[2.3, 0.7], [5.1, 1.9], [0.8, 0.3]] as [$x, $y]) {
                        [$l, $r] = [$this->ev($left, ['x' => $x, 'y' => $y]), $this->ev($right, ['x' => $x, 'y' => $y])];
                        $this->assertNotNull($l, $c);
                        $this->assertNotNull($r, $c);
                        $true = $true && abs($l - $r) < 1e-9;
                    }
                    return $true === $g['law'];
                });
                return;
            }
            if (isset($g['index'])) {
                $this->assertStringContainsString($this->sup($g['index']) . '√' . $g['radicand'] . ' ', $p['prompt']);
                $value = $g['radicand'] ** (1 / $g['index']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->val($c), $value));
                $this->assertSimplest($this->marked($p));
                $this->assertSame(0, preg_match('/[⁴⁵⁶⁷⁸⁹]√/u', $this->marked($p)), 'the index is reduced');
                return;
            }
            $this->checkValue($p);
        });
        $this->assertGreaterThanOrEqual(15, count($kinds), implode(', ', $kinds));
    }

    public function testRadicalsWithVariables(): void
    {
        $kinds = $this->each('rad_variables', function (array $p): void {
            $g = $p['given'];
            $unreadable = static fn(string $c): bool => str_contains($c, '±') || $c === 'not a real number';
            $this->assertFalse($unreadable($this->marked($p)));
            if (isset($g['target'])) {
                // Equal to x (or to |x|) at negative numbers and at positive ones, and with a value at each.
                $this->assertStringContainsString('equal to ' . $g['target'] . ' for', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    foreach ([-2.5, -0.7, 0.9, 3.1] as $x) {
                        if (!$this->near($this->val($c, ['x' => $x]), $g['target'] === 'x' ? $x : abs($x))) {
                            return false;
                        }
                    }
                    return true;
                });
                return;
            }
            if (isset($g['domain'])) {
                $this->assertStringContainsString($g['domain'], $p['prompt']);
                $this->setIs($p, fn(float $x): bool => $this->val($g['domain'], ['x' => $x]) !== null, $this->grid([0], 6));
                return;
            }
            $this->assertStringContainsString($g['expr'], $p['prompt']);
            if (isset($g['two'])) {
                $points = [];
                foreach ([-2.3, 1.9] as $x) {
                    foreach ([-1.7, 0.6] as $y) {
                        $points[] = ['x' => $x, 'y' => $y];
                    }
                }
            } else {
                $where = ['all' => [-7.31, -2.83, -0.37, 0.59, 1.73, 3.19], 'positive' => [0.59, 1.73, 3.19, 6.47], 'negative' => [-7.31, -2.83, -0.37]];
                $points = array_map(static fn(float $x): array => ['x' => $x], is_array($g['where']) ? $g['where'] : $where[$g['where']]);
            }
            $this->onlyTheMarkedOne($p, function (string $c) use ($g, $points, $unreadable): bool {
                if ($unreadable($c)) {
                    return false;
                }
                foreach ($points as $vars) {
                    $value = $this->val($g['expr'], $vars);
                    $this->assertNotNull($value, $g['expr']);
                    if (!$this->near($this->val($c, $vars), $value)) {
                        return false;
                    }
                }
                return true;
            });
        });
        $this->assertGreaterThanOrEqual(15, count($kinds), implode(', ', $kinds));
    }

    public function testRationalizing(): void
    {
        $kinds = $this->each('rad_rationalize', function (array $p): void {
            $g = $p['given'];
            if (isset($g['den'])) {
                // The right thing to multiply by is the one that makes a whole number of the denominator.
                $this->assertStringContainsString($g['den'], $p['prompt']);
                $den = $this->val($g['den']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($den): bool {
                    $product = $den * (float)$this->val($c);
                    return abs($product - round($product)) < 1e-9 && abs($product) > 0.5;
                });
                return;
            }
            $this->checkValue($p);
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    public function testRadicalEquations(): void
    {
        $kinds = $this->each('rad_equations', function (array $p): void {
            $g = $p['given'];
            if (isset($g['equation'])) {
                $this->checkEquation($p);
                return;
            }
            if (isset($g['cube'])) {
                // ∛(ax + b) = c: the answer, put in, gives c cubed under the root.
                [$a, $b, $c] = $g['cube'];
                $x = $p['expect']['value'];
                $this->assertEqualsWithDelta($c ** 3, $a * $x + $b, 1e-9, $p['prompt']);
                $inside = str_replace('-', '−', ($a === 1 ? '' : ($a === -1 ? '-' : (string)$a)) . 'x' . ($b === 0 ? '' : ($b < 0 ? ' - ' : ' + ') . abs($b)));
                $this->assertStringContainsString("∛($inside) = " . str_replace('-', '−', (string)$c), $p['prompt']);
                $this->typedIs($p, ($c ** 3 - $b) / $a);
                return;
            }
            // (x − h)^(top/bottom) = value, with an odd bottom: the real root first, then the power.
            [$top, $bottom, $h, $value] = $g['power'];
            $this->assertSame(1, $bottom % 2);
            $this->assertStringContainsString("^($top/$bottom) = $value", $p['prompt']);
            $this->assertStringContainsString($h === 0 ? 'x^' : '(x ' . ($h > 0 ? '− ' : '+ ') . abs($h) . ')^', $p['prompt']);
            $found = [];
            for ($x = -150; $x <= 150; $x++) {
                $root = ($x - $h < 0 ? -1 : 1) * abs($x - $h) ** (1 / $bottom);
                if (abs($root ** $top - $value) < 1e-7) {
                    $found[] = (float)$x;
                }
            }
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) == $found);
        });
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }

    public function testGainingAndLosingRoots(): void
    {
        $kinds = $this->each('gain_lose', function (array $p): void {
            $g = $p['given'];
            if (isset($g['old'])) {
                // The one solution of the squared equation that the first equation does not have.
                $this->assertStringContainsString($g['old'][0] . ' = ' . $g['old'][1], $p['prompt']);
                $this->assertStringContainsString($g['new'][0] . ' = ' . $g['new'][1], $p['prompt']);
                $gained = array_values(array_diff($this->solutionsOf($g['new']), $this->solutionsOf($g['old'])));
                $this->assertCount(1, $this->solutionsOf($g['old']));
                $this->assertCount(1, $gained, $p['prompt']);
                $this->typedIs($p, $gained[0]);
                return;
            }
            if (isset($g['kept'])) {
                // The solutions, less the one the student found.
                $this->assertStringContainsString($g['equation'][0] . ' = ' . $g['equation'][1], $p['prompt']);
                $this->assertStringContainsString('only x = ' . str_replace('-', '−', (string)$g['kept']) . '.', $p['prompt']);
                $found = $this->solutionsOf($g['equation']);
                $this->assertContains((float)$g['kept'], $found, $p['prompt'] . json_encode($found));
                $lost = array_values(array_diff($found, [(float)$g['kept']]));
                $this->assertCount(1, $lost, $p['prompt']);
                $this->typedIs($p, $lost[0]);
                return;
            }
            if (isset($g['candidates'])) {
                // Of the two candidates on the page, the one that is not a solution.
                $this->assertStringContainsString($g['equation'][0] . ' = ' . $g['equation'][1], $p['prompt']);
                $found = $this->solutionsOf($g['equation']);
                $bad = [];
                foreach ($g['candidates'] as $x) {
                    $this->assertStringContainsString('x = ' . str_replace('-', '−', (string)$x) . ' ', str_replace('.', ' ', $p['prompt']));
                    if (!in_array((float)$x, $found, true)) {
                        $bad[] = $x;
                    }
                }
                $this->assertCount(1, $bad, $p['prompt']);
                $this->typedIs($p, (float)$bad[0]);
                return;
            }
            $this->checkEquation($p);
        });
        $this->assertGreaterThanOrEqual(9, count($kinds), implode(', ', $kinds));
    }

    public function testImaginaryNumbers(): void
    {
        $kinds = $this->each('imaginary', function (array $p): void {
            $g = $p['given'];
            $answerIs = function (array $z) use ($p): void {
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->sameZ($this->zOf($c), $z));
                } else {
                    $this->assertEqualsWithDelta(0.0, $z[1], 1e-9);
                    $this->typedIs($p, $z[0]);
                }
            };
            // i to a power, by multiplying (or dividing) by i that many times.
            $power = function (int $n): array {
                $z = [1.0, 0.0];
                for ($k = 0; $k < abs($n); $k++) {
                    $z = $this->mul($z, $n > 0 ? [0.0, 1.0] : [0.0, -1.0]);
                }
                return $z;
            };
            if (isset($g['power'])) {
                $this->assertStringContainsString($g['shown'], $p['prompt']);
                $this->assertContains($g['shown'], ['i' . $this->sup($g['power']), '1/i' . ($g['power'] === -1 ? '' : $this->sup(-$g['power']))]);
                $answerIs($power($g['power']));
            } elseif (isset($g['sum'])) {
                $z = [0.0, 0.0];
                foreach ($g['sum'] as [$c, $e]) {
                    $term = $power($e);
                    $z = [$z[0] + $c * $term[0], $z[1] + $c * $term[1]];
                    if (!isset($g['last'])) {
                        $this->assertStringContainsString((abs($c) === 1 ? '' : abs($c)) . 'i' . $this->sup($e), $p['prompt']);
                    }
                }
                if (isset($g['last'])) {
                    $this->assertSame('i' . $this->sup(count($g['sum'])), $g['last']);
                    $this->assertStringContainsString('… + ' . $g['last'], $p['prompt']);
                    $this->assertSame(range(1, count($g['sum'])), array_column($g['sum'], 1));
                }
                $answerIs($z);
            } elseif (isset($g['root'])) {
                // √(−n) is the number on the upper half of the imaginary axis whose square is −n.
                $this->assertStringContainsString('√(−' . -$g['root'] . ')', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $z = $this->zOf($c);
                    return abs($z[0]) < 1e-9 && $z[1] > 0 && $this->sameZ($this->mul($z, $z), [(float)$g['root'], 0.0]);
                });
                $this->assertSimplest($this->marked($p));
            } elseif (isset($g['roots'])) {
                $root = static fn(int $v): array => $v < 0 ? [0.0, sqrt(-$v)] : [sqrt($v), 0.0];
                $written = static fn(int $v): string => $v < 0 ? '√(−' . -$v . ')' : "√$v";
                [$z, $w] = [$root($g['roots'][0]), $root($g['roots'][1])];
                $this->assertStringContainsString($written($g['roots'][0]) . ($g['op'] === '/' ? '/' : ' ' . $g['op'] . ' ') . $written($g['roots'][1]), $p['prompt']);
                if ($g['op'] === '/') {
                    // The quotient is the number that, times the bottom, gives the top.
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->sameZ($this->mul($this->zOf($c), $w), $z));
                } else {
                    $answerIs(['·' => $this->mul($z, $w), '+' => [$z[0] + $w[0], $z[1] + $w[1]], '−' => [$z[0] - $w[0], $z[1] - $w[1]]][$g['op']]);
                    $this->assertSimplest($this->marked($p));
                }
            } elseif (isset($g['factors'])) {
                $z = [1.0, 0.0];
                foreach ($g['factors'] as $c) {
                    $z = $this->mul($z, [0.0, (float)$c]);
                }
                if (isset($g['shown'])) {
                    $this->assertSame('(' . $this->ct(0, $g['factors'][0]) . ')' . $this->sup(count($g['factors'])), $g['shown']);
                    $this->assertStringContainsString($g['shown'], $p['prompt']);
                } else {
                    $this->assertStringContainsString(implode('', array_map(fn(int $c): string => '(' . $this->ct(0, $c) . ')', $g['factors'])), $p['prompt']);
                }
                $answerIs($z);
            } else {
                // x² = −n: the equation on the page says so, and the answer is ± a number whose square is −n.
                $this->assertStringContainsString($g['equation'], $p['prompt']);
                [$left, $right] = explode(' = ', str_replace('x²', '(' . $g['square'] . ')', $g['equation']));
                $this->assertEqualsWithDelta($this->ev($right), $this->ev($left), 1e-9, $g['equation']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    if (preg_match('/^x = ±(.+)$/u', $c, $m) !== 1) {
                        return false;
                    }
                    $z = $this->zOf($m[1]);
                    return $this->sameZ($this->mul($z, $z), [(float)$g['square'], 0.0]);
                });
                $this->assertSimplest($this->marked($p));
            }
        });
        $this->assertGreaterThanOrEqual(15, count($kinds), implode(', ', $kinds));
    }

    public function testComplexArithmeticAndThePlane(): void
    {
        $kinds = $this->each('complex_ops', function (array $p): void {
            $g = $p['given'];
            $z = array_map('floatval', $g['z'] ?? [0, 0]);
            $w = array_map('floatval', $g['w'] ?? [0, 0]);
            $answerIs = function (array $v) use ($p): void {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->sameZ($this->cxOf($c), $v));
            };
            if ($g['op'] !== 'equal') {
                $this->assertStringContainsString($this->ct(...$g['z']), $p['prompt']);
            }
            switch ($g['op']) {
                case 'combine':
                    [$m, $n] = $g['times'];
                    $this->assertStringContainsString(($m === 1 ? '' : $m) . '(' . $this->ct(...$g['z']) . ') ' . ($n > 0 ? '+' : '−') . ' ' . (abs($n) === 1 ? '' : abs($n)) . '(' . $this->ct(...$g['w']) . ')', $p['prompt']);
                    $answerIs([$m * $z[0] + $n * $w[0], $m * $z[1] + $n * $w[1]]);
                    break;
                case 'multiply':
                    $this->assertStringContainsString($g['z'] === $g['w'] ? '(' . $this->ct(...$g['z']) . ')²' : '(' . $this->ct(...$g['z']) . ')(' . $this->ct(...$g['w']) . ')', $p['prompt']);
                    $product = $this->mul($z, $w);
                    if (isset($p['choices'])) {
                        $answerIs($product);
                    } else {
                        $this->assertEqualsWithDelta(0.0, $product[1], 1e-9);
                        $this->typedIs($p, $product[0]);
                    }
                    break;
                case 'real part':
                case 'imaginary part':
                    $this->assertStringContainsString($g['z'] === $g['w'] ? '(' . $this->ct(...$g['z']) . ')²' : '(' . $this->ct(...$g['z']) . ')(' . $this->ct(...$g['w']) . ')', $p['prompt']);
                    $this->assertStringContainsString('the ' . ($g['op'] === 'real part' ? 'real' : 'imaginary') . ' part of', $p['prompt']);
                    $this->typedIs($p, $this->mul($z, $w)[$g['op'] === 'real part' ? 0 : 1]);
                    break;
                case 'conjugate':
                    // The conjugate of a number that is not real is the one whose sum and whose product with it are both real.
                    $this->assertNotSame(0, $g['z'][1]);
                    $this->onlyTheMarkedOne($p, function (string $c) use ($z): bool {
                        $v = $this->cxOf($c);
                        return abs($z[1] + $v[1]) < 1e-9 && abs($this->mul($z, $v)[1]) < 1e-9;
                    });
                    break;
                case 'equal':
                    // Put the x and y of each answer into the two sides as they are on the page.
                    $this->assertStringContainsString($g['left'] . ' = ' . $this->ct(...$g['right']), $p['prompt']);
                    $this->assertSame(1, preg_match('/^\((.+)\) \+ \((.+)\)i$/u', $g['left'], $parts), $g['left']);
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g, $parts): bool {
                        $this->assertSame(1, preg_match('/^x = (−?\d+) and y = (−?\d+)$/u', $c, $m), $c);
                        $vars = ['x' => (float)str_replace('−', '-', $m[1]), 'y' => (float)str_replace('−', '-', $m[2])];
                        return $this->near($this->ev($parts[1], $vars), (float)$g['right'][0]) && $this->near($this->ev($parts[2], $vars), (float)$g['right'][1]);
                    });
                    break;
                case 'quadrant':
                    $this->assertStringContainsString(['a number' => 'is ' . $this->ct(...$g['z']) . '?', 'the conjugate' => 'the conjugate of z', 'the opposite' => 'is −z', 'i times a number' => 'is i times z'][$g['of']], $p['prompt']);
                    $v = ['a number' => $z, 'the conjugate' => [$z[0], -$z[1]], 'the opposite' => $this->mul([-1.0, 0.0], $z), 'i times a number' => $this->mul([0.0, 1.0], $z)][$g['of']];
                    $angle = fmod(rad2deg(atan2($v[1], $v[0])) + 360, 360);
                    $this->assertGreaterThan(1e-6, abs(fmod($angle, 90)), 'not on an axis');
                    $name = 'Quadrant ' . ['I', 'II', 'III', 'IV'][(int)floor($angle / 90)];
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $name);
                    break;
                case 'point':
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                        $this->assertSame(1, preg_match('/^\((−?\d+), (−?\d+)\)$/u', $c, $m), $c);
                        return [(int)str_replace('−', '-', $m[1]), (int)str_replace('−', '-', $m[2])] === $g['z'];
                    });
                    break;
                case 'move':
                    // A reflection: the midpoint is on the mirror and the two points are level across it. A half turn: by cos and sin.
                    $this->assertStringContainsString('is ' . $g['how'] . '.', $p['prompt']);
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g, $z): bool {
                        $v = $this->cxOf($c);
                        return match ($g['how']) {
                            'reflected in the real axis' => abs($z[1] + $v[1]) < 1e-9 && abs($z[0] - $v[0]) < 1e-9,
                            'reflected in the imaginary axis' => abs($z[0] + $v[0]) < 1e-9 && abs($z[1] - $v[1]) < 1e-9,
                            'turned a half turn about the origin' => $this->sameZ($v, [$z[0] * cos(M_PI) - $z[1] * sin(M_PI), $z[0] * sin(M_PI) + $z[1] * cos(M_PI)]),
                        };
                    });
                    break;
                default:
                    $this->fail('an op the test does not know: ' . $g['op']);
            }
        });
        $this->assertGreaterThanOrEqual(19, count($kinds), implode(', ', $kinds));
    }

    public function testDividingAndAbsoluteValue(): void
    {
        $kinds = $this->each('complex_divide', function (array $p): void {
            $g = $p['given'];
            $z = array_map('floatval', $g['z'] ?? [0, 0]);
            $w = array_map('floatval', $g['w'] ?? [0, 0]);
            if (isset($g['z']) && !($g['op'] === 'divide' && $g['z'] === [1, 0])) {
                $this->assertStringContainsString($this->ct(...$g['z']), $p['prompt']);
            }
            if (isset($g['w'])) {
                $this->assertStringContainsString($this->ct(...$g['w']), $p['prompt']);
            }
            // z/w by solving (x + yi)w = z as two equations in x and y (Cramer's rule).
            $quotient = static function (array $z, array $w): array {
                $det = $w[0] * $w[0] + $w[1] * $w[1];
                return [($z[0] * $w[0] + $z[1] * $w[1]) / $det, ($z[1] * $w[0] - $z[0] * $w[1]) / $det];
            };
            switch ($g['op']) {
                case 'divide':
                    // The quotient is the number that, times the bottom, gives the top.
                    $this->assertStringContainsString('/', $p['prompt'] . (str_contains($p['prompt'], 'reciprocal') ? '/' : ''));
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->sameZ($this->mul($this->cxOf($c), $w), $z));
                    break;
                case 'modulus':
                    $this->assertStringContainsString('|' . $this->ct(...$g['z']) . '|', $p['prompt']);
                    $this->typedIs($p, hypot($z[0], $z[1]));
                    break;
                case 'modulus of a product':
                    $this->assertStringContainsString('|(' . $this->ct(...$g['z']) . ')(' . $this->ct(...$g['w']) . ')|', $p['prompt']);
                    $this->typedIs($p, hypot(...$this->mul($z, $w)));
                    break;
                case 'modulus of a power':
                    $this->assertStringContainsString('|(' . $this->ct(...$g['z']) . ')' . $this->sup($g['power']) . '|', $p['prompt']);
                    $v = [1.0, 0.0];
                    for ($k = 0; $k < $g['power']; $k++) {
                        $v = $this->mul($v, $z);
                    }
                    $this->typedIs($p, hypot(...$v));
                    break;
                case 'modulus of a quotient':
                    $this->assertStringContainsString(')/(' . $this->ct(...$g['w']) . ')|', $p['prompt']);
                    $this->typedIs($p, hypot(...$quotient($z, $w)));
                    break;
                case 'distance':
                    $this->assertStringContainsString('the points ' . $this->ct(...$g['z']) . ' and ' . $this->ct(...$g['w']) . '?', $p['prompt']);
                    $this->typedIs($p, hypot($z[0] - $w[0], $z[1] - $w[1]));
                    break;
                case 'norm':
                    if (isset($g['modulus'])) {
                        // A number of that size, times its conjugate.
                        $this->assertStringContainsString('|z| = ' . $g['modulus'] . '.', $p['prompt']);
                        $size = (float)$this->ev($g['modulus']);
                        $v = [0.6 * $size, -0.8 * $size];
                        $this->typedIs($p, $this->mul($v, [$v[0], -$v[1]])[0], 1e-7);
                    } else {
                        $this->assertStringContainsString('is ' . $g['product'] . '.', $p['prompt']);
                        $size = $p['expect']['value'];
                        $this->assertGreaterThan(0, $size);
                        $v = [-0.28 * $size, 0.96 * $size];
                        $this->assertEqualsWithDelta((float)$g['product'], $this->mul($v, [$v[0], -$v[1]])[0], 1e-7, $p['prompt']);
                        $this->typedIs($p, sqrt($g['product']));
                    }
                    break;
                case 'missing part':
                    $this->assertStringContainsString('|' . str_replace('-', '−', (string)$g['real']) . ' + bi| = ' . $g['modulus'] . '.', $p['prompt']);
                    $b = $p['expect']['value'];
                    $this->assertGreaterThan(0, $b);
                    $this->assertEqualsWithDelta((float)$g['modulus'], hypot($g['real'], $b), 1e-9, $p['prompt']);
                    $this->typedIs($p, $b);
                    break;
                default:
                    $this->fail('an op the test does not know: ' . $g['op']);
            }
            if (isset($p['expect'])) {
                $this->assertSimplest((string)$p['show']);
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }
}
