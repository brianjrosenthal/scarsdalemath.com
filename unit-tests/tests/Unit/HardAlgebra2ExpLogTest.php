<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * Unit 7 of "Hard Algebra II" (HardAlgebra2ExpLog). The test has a reader of
 * its own for the mathematics on the page (value(): powers, roots, and
 * logarithms of any base, which ev() does not read), and with it every
 * expression is worked out as a number, every equation is tried at every
 * point of a grid and at every answer offered, and every word problem is
 * played out step by step.
 */
final class HardAlgebra2ExpLogTest extends TestCase
{
    use HardAlgebra2Checks;

    // ---- reading what is on the page ---------------------------------------------------

    /** @var array<string,array> */
    private static array $read = [];

    private const LOW = ['₀' => '0', '₁' => '1', '₂' => '2', '₃' => '3', '₄' => '4', '₅' => '5', '₆' => '6', '₇' => '7', '₈' => '8', '₉' => '9'];
    private const HIGH = ['⁻' => '-', '⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9'];

    /** The expression cut into tokens: ['num', 3.0], ['sup', 2.0] (a raised number), ['root', 3], ['log', base or 'x'], ['var', 'x'], ['op', '+']. */
    private function tokens(string $source): array
    {
        if (isset(self::$read[$source])) {
            return self::$read[$source];
        }
        $c = preg_split('//u', $source, -1, PREG_SPLIT_NO_EMPTY);
        $n = count($c);
        $out = [];
        for ($i = 0; $i < $n;) {
            $ch = $c[$i];
            if ($ch === ' ') {
                $i++;
            } elseif (ctype_digit($ch)) {
                $text = '';
                while ($i < $n && (ctype_digit($c[$i]) || ($c[$i] === '.' && $i + 1 < $n && ctype_digit($c[$i + 1])))) {
                    $text .= $c[$i++];
                }
                $out[] = ['num', (float)$text];
            } elseif (isset(self::HIGH[$ch])) {
                $text = '';
                while ($i < $n && isset(self::HIGH[$c[$i]])) {
                    $text .= self::HIGH[$c[$i++]];
                }
                if ($i < $n && $c[$i] === '√') {
                    $out[] = ['root', (int)$text];
                    $i++;
                } else {
                    $out[] = ['sup', (float)$text];
                }
            } elseif ($ch === '√' || $ch === '∛') {
                $out[] = ['root', $ch === '√' ? 2 : 3];
                $i++;
            } elseif ($ch === 'l' && implode('', array_slice($c, $i, 3)) === 'log') {
                $i += 3;
                if ($i < $n && $c[$i] === 'ₓ') {
                    $out[] = ['log', 'x'];
                    $i++;
                } else {
                    $text = '';
                    while ($i < $n && (isset(self::LOW[$c[$i]]) || ($c[$i] === '.' && $text !== '' && $i + 1 < $n && isset(self::LOW[$c[$i + 1]])))) {
                        $text .= self::LOW[$c[$i]] ?? '.';
                        $i++;
                    }
                    $out[] = ['log', $text === '' ? 10.0 : (float)$text];
                }
            } elseif ($ch === 'l' && ($c[$i + 1] ?? '') === 'n') {
                $out[] = ['log', M_E];
                $i += 2;
            } elseif (preg_match('/^[a-zA-Z]$/', $ch) === 1) {
                $out[] = ['var', $ch];
                $i++;
            } elseif (in_array($ch, ['+', '−', '·', '/', '^', '(', ')'], true)) {
                $out[] = ['op', $ch];
                $i++;
            } else {
                $this->fail("cannot read '$ch' in '$source'");
            }
        }
        return self::$read[$source] = $out;
    }

    /**
     * What an expression written as on the page is worth; null where it has no value (the log of a number that is
     * not positive, a base that is not allowed, an even root of a negative number, division by 0). A function takes
     * only what directly follows it: "log 7/log 3" is (log 7)/(log 3).
     * @param array<string,float> $vars
     */
    private function value(string $expr, array $vars = []): ?float
    {
        $t = $this->tokens($expr);
        $at = 0;
        try {
            $v = $this->sum($t, $at, $vars);
            $this->assertSame(count($t), $at, "cannot read all of '$expr'");
            return is_finite($v) ? $v : null;
        } catch (DomainException $e) {
            return null;
        }
    }

    private function isOp(array $t, int $at, string $op): bool
    {
        return isset($t[$at]) && $t[$at][0] === 'op' && $t[$at][1] === $op;
    }

    private function sum(array $t, int &$at, array $vars): float
    {
        $v = $this->product($t, $at, $vars);
        while ($this->isOp($t, $at, '+') || $this->isOp($t, $at, '−')) {
            $minus = $t[$at++][1] === '−';
            $w = $this->product($t, $at, $vars);
            $v = $minus ? $v - $w : $v + $w;
        }
        return $v;
    }

    private function product(array $t, int &$at, array $vars): float
    {
        $v = $this->signed($t, $at, $vars);
        while (isset($t[$at])) {
            if ($this->isOp($t, $at, '·')) {
                $at++;
                $v *= $this->signed($t, $at, $vars);
            } elseif ($this->isOp($t, $at, '/')) {
                $at++;
                $w = $this->signed($t, $at, $vars);
                if (abs($w) < 1e-300) {
                    throw new DomainException('division by 0');
                }
                $v /= $w;
            } elseif (in_array($t[$at][0], ['num', 'var', 'root', 'log'], true) || $this->isOp($t, $at, '(')) {
                $v *= $this->power($t, $at, $vars);          // written side by side
            } else {
                break;
            }
        }
        return $v;
    }

    private function signed(array $t, int &$at, array $vars): float
    {
        if ($this->isOp($t, $at, '−')) {
            $at++;
            return -$this->signed($t, $at, $vars);
        }
        return $this->power($t, $at, $vars);
    }

    private function raise(float $base, float $exp): float
    {
        if (($base < 0 && floor($exp) !== $exp) || ($base == 0 && $exp <= 0)) {
            throw new DomainException('no such power');
        }
        $v = $base ** $exp;
        if (!is_finite($v)) {
            throw new DomainException('too large');
        }
        return $v;
    }

    private function power(array $t, int &$at, array $vars): float
    {
        $v = $this->primary($t, $at, $vars);
        while (isset($t[$at]) && $t[$at][0] === 'sup') {
            $v = $this->raise($v, $t[$at++][1]);
        }
        if ($this->isOp($t, $at, '^')) {
            $at++;
            $v = $this->raise($v, $this->signed($t, $at, $vars));
        }
        return $v;
    }

    private function primary(array $t, int &$at, array $vars): float
    {
        $this->assertArrayHasKey($at, $t, 'the expression ends too soon');
        [$type, $what] = $t[$at++];
        if ($type === 'num') {
            return $what;
        }
        if ($type === 'var') {
            if (isset($vars[$what])) {
                return (float)$vars[$what];
            }
            $this->assertSame('e', $what, "no number for the letter $what");
            return M_E;
        }
        if ($type === 'op' && $what === '(') {
            $v = $this->sum($t, $at, $vars);
            $this->assertTrue($this->isOp($t, $at, ')'), 'a bracket is not closed');
            $at++;
            return $v;
        }
        if ($type === 'root') {
            $v = $this->power($t, $at, $vars);
            if ($v < 0 && $what % 2 === 0) {
                throw new DomainException('an even root of a negative number');
            }
            return $v < 0 ? -(abs($v) ** (1 / $what)) : $v ** (1 / $what);
        }
        if ($type === 'log') {
            $base = $what === 'x' ? (float)($vars['x'] ?? NAN) : $what;
            $v = $this->power($t, $at, $vars);
            if (!($v > 0) || !($base > 0) || abs($base - 1) < 1e-12) {
                throw new DomainException('no such logarithm');
            }
            return log($v) / log($base);
        }
        $this->fail("cannot read '$what' here");
    }

    private function close(?float $a, ?float $b): bool
    {
        return $a !== null && $b !== null && abs($a - $b) <= 1e-9 * max(1.0, abs($a), abs($b));
    }

    private const POINTS = [['x' => 2.3, 'y' => 1.7, 'z' => 3.1], ['x' => 5.1, 'y' => 0.6, 'z' => 1.3], ['x' => 0.7, 'y' => 2.9, 'z' => 4.4]];

    /** Whether two expressions come to the same at every point (a = log 2 and b = log 3 throughout); the second has a value at each. */
    private function same(string $choice, string $expr, array $points = self::POINTS): bool
    {
        foreach ($points as $point) {
            $point += ['a' => log10(2), 'b' => log10(3)];
            $truth = $this->value($expr, $point);
            $this->assertNotNull($truth, "'$expr' has a value");
            if (!$this->close($this->value($choice, $point), $truth)) {
                return false;
            }
        }
        return true;
    }

    /** The answer is the expression in 'expr', which is on the page: its value (typed), or the choice identical to it. */
    private function checkExpr(array $p): void
    {
        $expr = $p['given']['expr'];
        $this->assertStringContainsString($expr, $p['prompt']);
        if (isset($p['choices'])) {
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($c, $expr));
        } else {
            $value = $this->value($expr);
            $this->assertNotNull($value, $p['prompt']);
            $this->typedIs($p, $value);
        }
    }

    private function solves(array $equation, float $x): bool
    {
        [$l, $r] = [$this->value($equation[0], ['x' => $x]), $this->value($equation[1], ['x' => $x])];
        if ($l === null || $r === null) {
            return false;
        }
        // Two tiny powers are not equal for being tiny: compared with their own size, unless one side is 0 itself.
        return $l == 0 || $r == 0 ? abs($l - $r) < 1e-9 : abs($l - $r) <= 1e-9 * max(abs($l), abs($r));
    }

    /** The answer is the solutions of 'equation': those on a grid of twelfths, and among every number any answer names. */
    private function checkEquation(array $p): void
    {
        $equation = $p['given']['equation'];
        $this->assertStringContainsString($equation[0] . ' = ' . $equation[1], $p['prompt']);
        if (isset($p['given']['values'])) {
            // The answers are expressions: only the marked one, put in for x, makes the equation true.
            $this->onlyTheMarkedOne($p, function (string $c) use ($equation): bool {
                $x = $this->value($c);
                return $x !== null && $this->solves($equation, $x);
            });
            return;
        }
        $try = [];
        for ($i = -144; $i <= 144; $i++) {
            $try[] = $i / 12;
        }
        foreach ($p['choices'] ?? [$p['show']] as $c) {
            foreach (isset($p['choices']) ? $this->listed($c) : [(float)$this->ev($c)] as $x) {
                array_push($try, $x, -$x);
            }
        }
        $found = [];
        foreach ($try as $x) {
            if ($this->solves($equation, $x)) {
                $found[sprintf('%.9f', $x + 0.0)] = $x;
            }
        }
        $found = array_values($found);
        sort($found);
        if (isset($p['choices'])) {
            $this->onlyTheMarkedOne($p, function (string $c) use ($found): bool {
                $said = $this->listed($c);
                return count($said) === count($found) && array_sum(array_map(fn(float $a, float $b): int => $this->close($a, $b) ? 0 : 1, $said, $found)) === 0;
            });
        } else {
            $this->assertCount(1, $found, $p['prompt']);
            $this->typedIs($p, $found[0]);
        }
    }

    /** A point written "(2, −3/4)". @return float[] */
    private function point(string $text): array
    {
        $this->assertSame(1, preg_match('/^\((.+), (.+)\)$/u', $text, $m), $text);
        return [(float)$this->ev($m[1]), (float)$this->ev($m[2])];
    }

    private function after(string $text, string $start): string
    {
        $this->assertStringStartsWith($start, $text);
        return substr($text, strlen($start));
    }

    // ---- the levels ----------------------------------------------------------------------

    public function testRationalExponents(): void
    {
        $kinds = $this->each('rational_exponents', function (array $p): void {
            $g = $p['given'];
            if (isset($g['negative base'])) {
                // The odd root of a negative number is minus the root of its opposite.
                [$base, $num, $den] = $g['negative base'];
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                $this->assertStringContainsString('(' . str_replace('-', '−', (string)$base) . ")^($num/$den)", $g['expr']);
                $this->assertSame(1, $den % 2);
                $this->typedIs($p, (-round(abs($base) ** (1 / $den))) ** $num);
            } elseif (isset($g['minus'])) {
                // [the sign in front, the base, the root, the sign of the exponent]
                [$outer, $base, $root, $sign] = $g['minus'];
                $inner = str_replace('-', '−', (string)$base);
                $this->assertSame(($outer < 0 ? '−' : '') . ($base < 0 ? "($inner)" : $inner) . '^(' . ($sign < 0 ? '−' : '') . "1/$root)", $g['expr']);
                $this->assertStringContainsString($g['expr'], $p['prompt']);
                $value = $base < 0 && $root % 2 === 0 ? null : $outer * (($base < 0 ? -1 : 1) * round(abs($base) ** (1 / $root))) ** $sign;
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $c === 'not a real number' ? $value === null : $this->close($this->ev($c), $value));
            } else {
                $this->checkExpr($p);
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }

    public function testExponentialEquations(): void
    {
        $kinds = $this->each('exp_equations', fn(array $p) => $this->checkEquation($p));
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    public function testExponentialGraphs(): void
    {
        $kinds = $this->each('exp_graphs', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (isset($g['map'])) {
                // Each point (t, b^t) of the old graph is moved; the new equation must hold at every moved point.
                [$sx, $sy, $h, $k] = $g['map'];
                $b = $g['base'];
                $this->assertStringContainsString("y = $b^x", $p['prompt']);
                $this->assertStringContainsString($sx < 0 ? 'reflected in the y-axis' : ($sy < 0 ? 'reflected in the x-axis' : 'is shifted'), $p['prompt']);
                $this->assertStringContainsString(abs($k) . (abs($k) === 1 ? ' unit ' : ' units ') . ($k > 0 ? 'up' : 'down'), $p['prompt']);
                if ($h !== 0) {
                    $this->assertStringContainsString(abs($h) . (abs($h) === 1 ? ' unit ' : ' units ') . ($h > 0 ? 'to the right' : 'to the left'), $p['prompt']);
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($sx, $sy, $h, $k, $b): bool {
                    foreach ([-1.5, 0.5, 2.0] as $t) {
                        if (!$this->close($this->value($this->after($c, 'y = '), ['x' => $sx * $t + $h]), $sy * $b ** $t + $k)) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['percent'])) {
                // Year by year.
                $this->assertStringContainsString("town of {$g['start']} people " . ($g['percent'] > 0 ? 'grows' : 'shrinks') . ' by ' . abs($g['percent']) . '%', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $people = (float)$g['start'];
                    for ($t = 1; $t <= 3; $t++) {
                        $people += $people * $g['percent'] / 100;
                        if (!$this->close($this->value($c, ['t' => (float)$t]), $people)) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['points'])) {
                foreach ($g['points'] as [$x, $y]) {
                    $this->assertStringContainsString("($x, $y)", $p['prompt']);
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    foreach ($g['points'] as [$x, $y]) {
                        if (!$this->close($this->value($this->after($c, 'y = '), ['x' => (float)$x]), (float)$y)) {
                            return false;
                        }
                    }
                    return true;
                });
            } else {
                $expr = $g['expr'];
                $this->assertStringContainsString("y = $expr", $p['prompt']);
                $f = fn(float $x): float => (float)$this->value($expr, ['x' => $x, 't' => $x]);
                $far = array_values(array_filter([$f(-40.0), $f(40.0)], static fn(float $v): bool => abs($v) < 1e6));
                if (str_starts_with($kind, 'growth or decay')) {
                    $this->assertEqualsWithDelta($f(1.0) / $f(0.0), $f(2.0) / $f(1.0), 1e-9);
                    $this->assertSame(abs($f(1.0)) > abs($f(0.0)) ? 'Exponential growth' : 'Exponential decay', $this->marked($p), $p['prompt']);
                } elseif ($kind === 'the y-intercept') {
                    $this->typedIs($p, $f(0.0));
                } elseif ($kind === 'the horizontal asymptote') {
                    $this->assertCount(1, $far, $p['prompt']);
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => str_starts_with($c, 'y = ') && $this->close($this->ev(substr($c, 4)), round($far[0], 6)));
                } elseif (str_starts_with($kind, 'the range')) {
                    // Every value the function takes is in the range; the asymptote, and what is beyond it, is not.
                    $this->assertCount(1, $far, $p['prompt']);
                    $limit = round($far[0], 6);
                    $values = [];
                    for ($x = -10.0; $x <= 10.0; $x += 0.5) {
                        $values[] = $f($x);
                    }
                    $beyond = $limit - ($values[0] > $limit ? 1 : -1) * 0.5;
                    $this->onlyTheMarkedOne($p, function (string $c) use ($values, $limit, $beyond): bool {
                        foreach ($values as $y) {
                            if (!$this->inSet($c, $y, 'y')) {
                                return false;
                            }
                        }
                        return !$this->inSet($c, $limit, 'y') && !$this->inSet($c, $beyond, 'y') && !$this->inSet($c, $beyond * 3 - 2 * $limit, 'y');
                    });
                } elseif ($kind === 'which point is on the graph') {
                    $this->onlyTheMarkedOne($p, function (string $c) use ($f): bool {
                        [$x, $y] = $this->point($c);
                        return $this->close($f($x), $y);
                    });
                } else {
                    $this->assertStringStartsWith('from the factor to the percent', $kind);
                    $factor = $f(1.0) / $f(0.0);
                    $this->onlyTheMarkedOne($p, function (string $c) use ($factor): bool {
                        $this->assertSame(1, preg_match('/^It (grows|decays) by ([\d.]+)%$/', $c, $m), $c);
                        return $this->close(1 + ($m[1] === 'grows' ? 1 : -1) * (float)$m[2] / 100, $factor);
                    });
                }
            }
        });
        $this->assertGreaterThanOrEqual(17, count($kinds), implode(', ', $kinds));
    }

    public function testWhatALogarithmIs(): void
    {
        $true = function (string $statement): bool {
            [$left, $right] = explode(' = ', $statement);
            return $this->close($this->value($left), $this->value($right));
        };
        $kinds = $this->each('log_meaning', function (array $p) use ($true): void {
            $g = $p['given'];
            if (isset($g['statement'])) {
                // The statement on the page is true, and of the answers only the marked one is.
                $this->assertStringContainsString($g['statement'], $p['prompt']);
                $this->assertTrue($true($g['statement']), $p['prompt']);
                $this->onlyTheMarkedOne($p, $true);
            } elseif (isset($g['base'])) {
                [$base, $of] = [$g['base'][0] / $g['base'][1], $g['of'][0] / $g['of'][1]];
                $this->assertStringContainsString('logarithm of ' . ($g['of'][1] === 1 ? $g['of'][0] : '1/' . $g['of'][1]) . ' to the base 1/' . $g['base'][1] . '?', $p['prompt']);
                $this->typedIs($p, log($of) / log($base));
                $this->assertEqualsWithDelta($of, $base ** $p['expect']['value'], 1e-9);
            } elseif (isset($g['defined'])) {
                $this->assertStringContainsString($g['defined'] ? 'Only one of these is defined' : 'NOT defined', $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => ($this->value($c) !== null) === $g['defined']);
            } elseif (isset($g['equation'])) {
                $this->checkEquation($p);
            } else {
                $this->checkExpr($p);
            }
        });
        $this->assertGreaterThanOrEqual(22, count($kinds), implode(', ', $kinds));
    }

    public function testTheLawsOfLogarithms(): void
    {
        $kinds = $this->each('log_laws', function (array $p): void {
            $g = $p['given'];
            if (isset($g['true'])) {
                // A law is true when its two sides agree wherever they are tried.
                $this->assertStringContainsString($g['true'] ? 'is true' : 'NOT true', $p['prompt']);
                $law = function (string $c): bool {
                    [$left, $right] = explode(' = ', $c);
                    foreach ([[5.7, 2.3], [3.1, 1.6], [7.2, 1.9], [40.5, 1.1]] as [$x, $y]) {
                        if (!$this->close($this->value($left, ['x' => $x, 'y' => $y]), $this->value($right, ['x' => $x, 'y' => $y]))) {
                            return false;
                        }
                    }
                    return true;
                };
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $law($c) === $g['true']);
            } else {
                $this->checkExpr($p);
            }
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    public function testLogarithmicEquations(): void
    {
        $kinds = $this->each('log_equations', fn(array $p) => $this->checkEquation($p));
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }

    public function testLogarithmicGraphs(): void
    {
        $kinds = $this->each('log_graphs', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (isset($g['special'])) {
                // The domain: exactly where the expression has a value.
                $this->assertStringContainsString('y = ' . $g['expr'], $p['prompt']);
                $this->setIs($p, fn(float $x): bool => $this->value($g['expr'], ['x' => $x]) !== null, $this->grid($g['special']));
            } elseif ($kind === 'the vertical asymptote') {
                // The edge of where the function has a value.
                $this->assertStringContainsString('y = ' . $g['expr'], $p['prompt']);
                $has = array_values(array_filter($this->grid(), fn(float $x): bool => $this->value($g['expr'], ['x' => $x]) !== null));
                $this->assertNotSame([], $has);
                $edge = min($has) > -25 ? min($has) - 0.25 : max($has) + 0.25;
                $this->assertNull($this->value($g['expr'], ['x' => $edge]));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => str_starts_with($c, 'x = ') && $this->close($this->ev(substr($c, 4)), $edge));
            } elseif (isset($g['zero'])) {
                $this->assertStringContainsString('y = ' . $g['expr'], $p['prompt']);
                $this->assertEqualsWithDelta(0.0, $this->value($g['expr'], ['x' => $p['expect']['value']]), 1e-9, $p['prompt']);
                $this->typedIs($p, $p['expect']['value']);
            } elseif (isset($g['on'])) {
                $this->assertStringContainsString('Which point must be on the graph of y = ' . $g['on'] . '?', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [$x, $y] = $this->point($c);
                    return $this->close($this->value($g['on'], ['x' => $x]), $y);
                });
            } elseif (isset($g['inverse of'])) {
                // The inverse undoes the function.
                $this->assertStringContainsString('f(x) = ' . $g['inverse of'] . '.', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    foreach ($g['at'] as $x) {
                        $y = $this->value($g['inverse of'], ['x' => $x]);
                        $this->assertNotNull($y);
                        if (!$this->close($this->value($c, ['x' => $y]), $x)) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['decreasing'])) {
                $this->assertStringContainsString($g['decreasing'] ? 'DECREASING' : 'INCREASING', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $values = [];
                    for ($i = -40; $i <= 40; $i++) {
                        $v = $this->value($this->after($c, 'y = '), ['x' => $i / 4 + 0.1]);
                        if ($v !== null) {
                            $values[] = $v;
                        }
                    }
                    $this->assertGreaterThan(5, count($values), $c);
                    $falls = $values[1] < $values[0];
                    for ($i = 1; $i < count($values); $i++) {
                        $this->assertSame($falls, $values[$i] < $values[$i - 1], "$c goes one way only");
                    }
                    return $falls === $g['decreasing'];
                });
            } elseif (isset($g['number'])) {
                $this->assertStringContainsString('is log ' . str_replace('-', '−', rtrim(rtrim(sprintf('%.6f', $g['number']), '0'), '.')) . '?', $p['prompt']);
                $log = log10($g['number']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($log): bool {
                    [$lo, $hi] = array_map(fn(string $n): float => (float)$this->ev($n), explode(' and ', $c));
                    $this->assertSame($lo + 1, $hi);
                    return $lo < $log && $log < $hi;
                });
            } elseif (isset($g['log'])) {
                $this->assertStringContainsString('log N = ' . $g['log'] . ' ', $p['prompt']);
                $this->typedIs($p, (float)strlen((string)(int)floor(10 ** $g['log'])));
            } elseif (isset($g['digits'])) {
                // The smallest number with that many digits, and one near the largest.
                $this->assertStringContainsString("with {$g['digits']} digits", $p['prompt']);
                $this->assertSame(floor(log10((float)('1' . str_repeat('0', $g['digits'] - 1)))), floor(log10((float)('98' . str_repeat('0', $g['digits'] - 2)))));
                $this->typedIs($p, floor(log10((float)('1' . str_repeat('0', $g['digits'] - 1)))));
            } elseif (isset($g['power of 2'])) {
                // 2 to that power written out, by doubling.
                $digits = [1];
                for ($i = 0; $i < $g['power of 2']; $i++) {
                    $carry = 0;
                    foreach ($digits as $at => $d) {
                        $carry += 2 * $d;
                        $digits[$at] = $carry % 10;
                        $carry = intdiv($carry, 10);
                    }
                    if ($carry > 0) {
                        $digits[] = $carry;
                    }
                }
                $this->assertStringContainsString(' 2' . strtr((string)$g['power of 2'], array_flip(self::HIGH)) . ' have?', $p['prompt']);
                $this->typedIs($p, (float)count($digits));
            } else {
                $this->checkExpr($p);
            }
        });
        $this->assertGreaterThanOrEqual(24, count($kinds), implode(', ', $kinds));
    }

    public function testChangeOfBase(): void
    {
        $kinds = $this->each('change_of_base', fn(array $p) => isset($p['given']['equation']) ? $this->checkEquation($p) : $this->checkExpr($p));
        $this->assertGreaterThanOrEqual(21, count($kinds), implode(', ', $kinds));
    }

    public function testGrowthAndDecay(): void
    {
        $kinds = $this->each('growth_decay', function (array $p): void {
            $g = $p['given'];
            if (isset($g['compound'])) {
                // Period by period.
                [$P, $r, $n, $t] = $g['compound'];
                $this->assertStringContainsString("$P dollars is invested at $r% a year, compounded " . [1 => 'once a year', 2 => 'twice a year', 4 => 'quarterly', 12 => 'monthly'][$n], $p['prompt']);
                $this->assertStringContainsString("after $t year", $p['prompt']);
                $worth = (float)$P;
                for ($i = 0; $i < $n * $t; $i++) {
                    $worth += $worth * $r / 100 / $n;
                }
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->close($this->value($c), $worth));
                } else {
                    $this->typedIs($p, round($worth, 6), 1e-6);
                }
            } elseif (isset($g['continuous'])) {
                [$P, $r, $t] = $g['continuous'];
                $this->assertStringContainsString("$P dollars is invested at $r% a year, compounded continuously", $p['prompt']);
                $this->assertStringContainsString("after $t years", $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->close($this->value($c), $P * exp($r / 100 * $t)));
            } elseif (isset($g['rate'])) {
                // The time offered, put into e^(rt), gives the multiple asked for.
                $this->assertStringContainsString("at {$g['rate']}% a year, compounded continuously", $p['prompt']);
                if (preg_match('/^(\d+) dollars .* worth (\d+) dollars\?$/', $p['prompt'], $m) === 1) {
                    $this->assertEqualsWithDelta($g['times'], $m[2] / $m[1], 1e-12);
                } else {
                    $this->assertStringContainsString([2 => 'to double', 3 => 'to triple', 5 => 'to become 5 times as large'][$g['times']], $p['prompt']);
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $t = $this->value($c);
                    return $t !== null && $this->close(exp($g['rate'] / 100 * $t), (float)$g['times']);
                });
            } elseif (isset($g['ask'], $g['half-life']) || isset($g['doubling'])) {
                // Halving, or doubling, one period at a time.
                $period = $g['half-life'] ?? $g['doubling'];
                $amount = (float)$g['start'];
                for ($years = 0; $years < $g['time']; $years += $period) {
                    $amount = isset($g['doubling']) ? $amount * 2 : $amount / 2;
                }
                $this->assertSame($g['time'], $years);
                $this->assertEqualsWithDelta((float)($g['left'] ?? $g['end']), $amount, 1e-9);
                $numbers = array_map('intval', preg_split('/\D+/', preg_replace('/\d+(\.\d+)?%|1\/\d+/', '', $p['prompt']), -1, PREG_SPLIT_NO_EMPTY));
                if (isset($g['part'])) {
                    $this->assertEqualsWithDelta($g['part'], $amount / $g['start'], 1e-12);
                    $this->assertTrue(str_contains($p['prompt'], '1/' . round(1 / $g['part']) . ' of') || str_contains($p['prompt'], ' ' . str_replace('-', '−', (string)(100 * $g['part'])) . '% of'), $p['prompt']);
                }
                $told = ['left' => ['start', 'half-life', 'time'], 'half-life' => ['time'], 'time' => isset($g['part']) ? ['half-life'] : (isset($g['doubling']) ? ['doubling', 'start', 'end'] : ['half-life', 'left', 'start']),
                         'end' => ['start', 'doubling', 'time'], 'doubling' => ['start', 'end', 'time']][$g['ask']];
                $expected = array_map(static fn(string $name): int => $g[$name], $told);
                sort($expected);
                sort($numbers);
                $this->assertSame($expected, $numbers, $p['prompt']);
                $this->typedIs($p, (float)$g[$g['ask'] === 'half-life' ? 'half-life' : $g['ask']]);
            } elseif (isset($g['half-life'])) {
                // Which expression: half at one half-life, a quarter at two, and so on.
                $this->assertStringContainsString("{$g['start']} grams has a half-life of {$g['half-life']} years", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    foreach ([0.5, 1, 2, 3] as $lives) {
                        if (!$this->close($this->value($c, ['t' => $lives * $g['half-life']]), $g['start'] / 2 ** $lives)) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['periods'])) {
                $this->assertStringContainsString(" {$g['start']} ", $p['prompt']);
                $this->assertStringContainsString(' ' . abs($g['percent']) . '% ', $p['prompt']);
                $this->assertStringContainsString($g['percent'] > 0 ? 'grows by' : 'loses', $p['prompt']);
                $this->assertStringContainsString("after {$g['periods']} years", $p['prompt']);
                $amount = (float)$g['start'];
                for ($i = 0; $i < $g['periods']; $i++) {
                    $amount += $amount * $g['percent'] / 100;
                }
                $this->typedIs($p, round($amount, 6), 1e-6);
            } elseif (isset($g['percent'])) {
                // How many periods until it is that many times as large.
                $this->assertStringContainsString("grows by {$g['percent']}% every", $p['prompt']);
                $this->assertStringContainsString("is it {$g['times']} times its original size", $p['prompt']);
                $size = 1.0;
                for ($periods = 0; $size < $g['times'] - 1e-9; $periods++) {
                    $size += $size * $g['percent'] / 100;
                }
                $this->assertEqualsWithDelta((float)$g['times'], $size, 1e-9);
                $this->typedIs($p, (float)$periods);
            } else {
                // The formula solved for t: put the t offered back into the formula.
                [$letter, $formula] = $g['formula'];
                $this->assertStringContainsString("Solve $letter = $formula for t.", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $letter, $formula): bool {
                    $t = $this->value($this->after($c, 't = '), $g['vars']);
                    return $t !== null && $this->close($this->value($formula, $g['vars'] + ['t' => $t]), $g['vars'][$letter]);
                });
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }
}
