<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * Unit 4 of "Hard Algebra II" (HardAlgebra2Functions): relations and
 * functions. Nothing here uses the generator's own formulas: a domain is
 * found by trying every point of a grid in the expression on the page, a
 * range by looking at which heights the function passes through, an inverse
 * by putting it back into the function, a composition and a difference
 * quotient by putting numbers in, and "is it a function" by counting.
 */
final class HardAlgebra2FunctionsTest extends TestCase
{
    use HardAlgebra2Checks;

    private const POINTS = [-7.31, -2.83, -0.37, 0.59, 1.73, 3.19, 6.47, 11.3];

    // ---- tools --------------------------------------------------------------------------

    /** What an expression is worth at x; null where it has no value (or runs off to infinity). */
    private function val(string $expr, float $x, array $more = []): ?float
    {
        $v = $this->ev($expr, ['x' => $x] + $more);
        return $v === null || is_nan($v) || abs($v) > 1e7 ? null : $v;
    }

    /** $outer at the value of $inner at x. */
    private function compose(string $outer, string $inner, float $x): ?float
    {
        $v = $this->val($inner, $x);
        return $v === null ? null : $this->val($outer, $v);
    }

    /** An expression with cube roots in it, at x. */
    private function valWithCubeRoots(string $expr, float $x): ?float
    {
        $root = static fn(float $v): string => '(' . sprintf('%.14F', $v < 0 ? -((-$v) ** (1 / 3)) : $v ** (1 / 3)) . ')';
        $expr = preg_replace_callback('/∛\(([^()]*)\)/u', fn(array $m): string => $root((float)$this->ev($m[1], ['x' => $x])), $expr);
        return $this->val(str_replace('∛x', $root($x), (string)$expr), $x);
    }

    /** Of the answers offered, only the marked one comes to $truth at every one of $points. $read turns an answer and a point into a number. */
    private function onlyTheMarkedMatches(array $p, callable $truth, ?array $points = null, ?callable $read = null): void
    {
        $read ??= fn(string $c, float $x): ?float => $this->val($c, $x);
        $points ??= self::POINTS;
        $this->onlyTheMarkedOne($p, function (string $c) use ($truth, $points, $read): bool {
            foreach ($points as $x) {
                [$said, $is] = [$read($c, $x), $truth($x)];
                $this->assertNotNull($is, 'the right answer has a value at ' . $x);
                if ($said === null || abs($said - $is) > 1e-7 * max(1.0, abs($is))) {
                    return false;
                }
            }
            return true;
        });
    }

    /**
     * Whether a height y is reached by a function given in pieces [[rule, where or null], ...]: some point of a fine
     * grid gives exactly y, or two neighbours on an unbroken stretch of the graph lie on either side of it.
     */
    private function attainer(array $pieces, array $near): callable
    {
        $xs = [];
        for ($i = -160; $i <= 160; $i++) {
            $xs[] = $i / 4;
        }
        foreach ($near as $s) {
            for ($j = 0; $j <= 200; $j++) {
                array_push($xs, $s + ($j / 8) ** 2, $s - ($j / 8) ** 2);
            }
        }
        $xs = array_values(array_unique($xs));
        sort($xs);
        $chains = [];
        foreach ($pieces as [$rule, $where]) {
            $chain = [];
            foreach ($xs as $x) {
                $v = $where === null || $this->inSet($where, $x) ? $this->val($rule, $x) : null;
                if ($v !== null) {
                    $chain[] = $v;
                } elseif ($chain !== []) {
                    [$chains[], $chain] = [$chain, []];
                }
            }
            if ($chain !== []) {
                $chains[] = $chain;
            }
        }
        return static function (float $y) use ($chains): bool {
            foreach ($chains as $chain) {
                $before = null;
                foreach ($chain as $v) {
                    if (abs($v - $y) < 1e-9 || ($before !== null && ($before - $y) * ($v - $y) < 0)) {
                        return true;
                    }
                    $before = $v;
                }
            }
            return false;
        };
    }

    /** How many times $f is 0 between −$reach and $reach (its zeros are well apart, or fall on quarters). */
    private function countZeros(callable $f, int $reach = 25): int
    {
        [$count, $before] = [0, null];
        for ($i = -4 * $reach; $i <= 4 * $reach; $i++) {
            $v = $f($i / 4);
            if ($v === null) {
                $before = null;
            } elseif (abs($v) < 1e-9) {
                $count++;
                $before = null;
            } else {
                $count += $before !== null && $before * $v < 0 ? 1 : 0;
                $before = $v;
            }
        }
        return $count;
    }

    /** The x at which a function that only rises, or only falls, is $target. */
    private function solve(callable $f, float $target): float
    {
        [$lo, $hi] = [-60.0, 60.0];
        $rises = $f($hi) > $f($lo);
        for ($i = 0; $i < 200; $i++) {
            $mid = ($lo + $hi) / 2;
            if (($f($mid) < $target) === $rises) {
                $lo = $mid;
            } else {
                $hi = $mid;
            }
        }
        return ($lo + $hi) / 2;
    }

    /** The ordered pairs written in a text, in order: [[x, y], ...]. */
    private function pairsIn(string $text): array
    {
        preg_match_all('/\((−?\d+), (−?\d+)\)/u', $text, $m, PREG_SET_ORDER);
        return array_map(static fn(array $pair): array => [(int)str_replace('−', '-', $pair[1]), (int)str_replace('−', '-', $pair[2])], $m);
    }

    /** The whole numbers written in a text. @return int[] */
    private function numbersIn(string $text): array
    {
        preg_match_all('/−?\d+/u', $text, $m);
        return array_map(static fn(string $n): int => (int)str_replace('−', '-', $n), $m[0]);
    }

    private function isFunction(array $pairs): bool
    {
        $seen = [];
        foreach ($pairs as [$x, $y]) {
            if (isset($seen[$x]) && $seen[$x] !== $y) {
                return false;
            }
            $seen[$x] = $y;
        }
        return true;
    }

    private function isOneToOne(array $pairs): bool
    {
        return $this->isFunction($pairs) && $this->isFunction(array_map(static fn(array $pair): array => [$pair[1], $pair[0]], $pairs));
    }

    /** Whether "f(x) = rule" or "f(x) = rule for x ≥ 0" never takes a value twice, on the halves from −12 to 12. */
    private function namedIsOneToOne(string $text): bool
    {
        $this->assertSame(1, preg_match('/^f\(x\) = (.+?)(?: for (.+))?$/u', $text, $m), $text);
        $values = [];
        for ($i = -24; $i <= 24; $i++) {
            $x = $i / 2;
            $v = !isset($m[2]) || $this->inSet($m[2], $x) ? $this->val($m[1], $x) : null;
            if ($v !== null) {
                $values[] = $v;
            }
        }
        $this->assertGreaterThan(5, count($values), $text);
        sort($values);
        for ($i = 1; $i < count($values); $i++) {
            if (abs($values[$i] - $values[$i - 1]) < 1e-9) {
                return false;
            }
        }
        return true;
    }

    private function checkNamedFunctions(array $p): void
    {
        $wantOne = $p['given']['functions'] === 'one-to-one';
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->namedIsOneToOne($c) === $wantOne);
    }

    /** "formula, for set": [formula, set]. */
    private function formulaAndSet(string $choice): array
    {
        $this->assertSame(1, preg_match('/^(.+), for (.+)$/u', $choice, $m), $choice);
        return [$m[1], $m[2]];
    }

    /** A function in pieces [[rule, where], ...] at x: exactly one piece must own x. */
    private function piecewise(array $pieces, float $x, array $more = []): ?float
    {
        $values = [];
        foreach ($pieces as [$rule, $where]) {
            if ($this->inSet($where, $x)) {
                $values[] = $this->val($rule, $x, $more);
            }
        }
        $this->assertCount(1, $values, 'exactly one piece owns ' . $x);
        return $values[0];
    }

    private function assertPiecesOnPage(array $p): void
    {
        foreach ($p['given']['pieces'] as [$rule, $where]) {
            $this->assertStringContainsString("f(x) = $rule if $where\n", $p['prompt']);
        }
    }

    // ---- domain and range ---------------------------------------------------------------

    public function testDomainAndRange(): void
    {
        $kinds = $this->each('domain_range', function (array $p): void {
            $g = $p['given'];
            if (isset($g['domain'])) {
                $this->assertStringContainsString('domain of f(x) = ' . $g['domain'] . '?', $p['prompt']);
                $this->setIs($p, fn(float $x): bool => $this->val($g['domain'], $x) !== null, $this->grid($g['special']));
            } elseif (isset($g['range'])) {
                $this->assertStringContainsString('range of f(x) = ' . $g['range'] . '?', $p['prompt']);
                $this->setIs($p, $this->attainer([[$g['range'], null]], $g['near']), $this->grid([], 12), 'y');
            } elseif (isset($g['pairs'])) {
                $pairs = $this->pairsIn($p['prompt']);
                $this->assertCount(5, $pairs);
                $this->assertStringContainsString('What is the ' . $g['pairs'] . ' of', $p['prompt']);
                $truth = array_values(array_unique(array_column($pairs, $g['pairs'] === 'domain' ? 0 : 1)));
                sort($truth);
                $this->onlyTheMarkedOne($p, function (string $c) use ($truth): bool {
                    $said = $this->numbersIn($c);
                    sort($said);
                    return str_starts_with($c, '{') && $said === $truth;
                });
            } elseif (isset($g['segment'])) {
                [$x1, $y1, $x2, $y2, $left, $right] = $g['segment'];
                $pairs = $this->pairsIn($p['prompt']);
                $this->assertSame([[$x1, $y1], [$x2, $y2]], array_slice($pairs, 0, 2));
                $this->assertStringContainsString('What is the ' . $g['ask'] . ' of f?', $p['prompt']);
                // Which ends count, read from the words.
                [$first, $ends] = explode('. ', explode("\n", $p['prompt'])[0], 2);
                $saidLeft = str_starts_with($ends, 'Both') || (bool)preg_match('/^\([^)]*\) is included/u', $ends);
                $saidRight = str_starts_with($ends, 'Both') || str_contains($ends, 'is not included (an open dot) and');
                $this->assertSame([$left, $right], [$saidLeft, $saidRight], $p['prompt']);
                [$from, $to, $v] = $g['ask'] === 'domain' ? [$x1, $x2, 'x'] : [$y1, $y2, 'y'];
                $this->setIs($p, static function (float $value) use ($from, $to, $left, $right): bool {
                    $t = ($value - $from) / ($to - $from);          // how far along the segment that value is
                    return ($t > 1e-12 && $t < 1 - 1e-12) || (abs($t) <= 1e-12 && $left) || (abs($t - 1) <= 1e-12 && $right);
                }, $this->grid([$from, $to]), $v);
            } else {
                [$h, $k, $r] = $g['circle'];
                $this->assertSame([[$h, $k]], $this->pairsIn($p['prompt']));
                $this->assertStringContainsString("radius $r. What is the {$g['ask']} of", $p['prompt']);
                // A value is taken when the line through it meets the circle.
                $eq = $g['ask'] === 'domain' ? static fn(float $v, float $w): float => ($v - $h) ** 2 + ($w - $k) ** 2 - $r * $r : static fn(float $v, float $w): float => ($w - $h) ** 2 + ($v - $k) ** 2 - $r * $r;
                $c = $g['ask'] === 'domain' ? $h : $k;
                $o = $g['ask'] === 'domain' ? $k : $h;
                $this->setIs($p, static fn(float $v): bool => $eq($v, (float)$o) <= 1e-9, $this->grid([$c - $r, $c + $r]), $g['ask'] === 'domain' ? 'x' : 'y');
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }

    // ---- what a function is ---------------------------------------------------------------

    /** Whether an equation in x and y gives no x more than one y (tried at a few x's). */
    private function equationIsFunction(string $equation): bool
    {
        [$left, $right] = explode(' = ', $equation);
        foreach ([0.5, 2.0, 3.0] as $x) {
            $zeros = $this->countZeros(function (float $y) use ($left, $right, $x): ?float {
                [$l, $r] = [$this->ev($left, ['x' => $x, 'y' => $y]), $this->ev($right, ['x' => $x, 'y' => $y])];
                return $l === null || $r === null ? null : $l - $r;
            }, 15);
            if ($zeros > 1) {
                return false;
            }
        }
        return true;
    }

    public function testWhatAFunctionIs(): void
    {
        $kinds = $this->each('function_def', function (array $p): void {
            $g = $p['given'];
            if (isset($g['pairs'])) {
                $this->assertStringContainsString(['function' => 'is a function?', 'not' => 'is NOT a function?', 'one-to-one' => 'is a one-to-one function?'][$g['pairs']], $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $pairs = $this->pairsIn($c);
                    $this->assertCount(4, $pairs);
                    return ['function' => $this->isFunction($pairs), 'not' => !$this->isFunction($pairs), 'one-to-one' => $this->isOneToOne($pairs)][$g['pairs']];
                });
            } elseif (isset($g['relation with k'])) {
                // Try every k: only one leaves a function.
                preg_match_all('/\((−?\d+), (−?\d+|k)\)/u', $p['prompt'], $m, PREG_SET_ORDER);
                $this->assertCount(4, $m);
                $good = [];
                for ($k = -30; $k <= 30; $k++) {
                    $pairs = array_map(static fn(array $pair): array => [(int)str_replace('−', '-', $pair[1]), $pair[2] === 'k' ? $k : (int)str_replace('−', '-', $pair[2])], $m);
                    if ($this->isFunction($pairs)) {
                        $good[] = $k;
                    }
                }
                $this->assertCount(1, $good, $p['prompt']);
                $this->typedIs($p, (float)$good[0]);
            } elseif (isset($g['count'])) {
                // Every way of giving each number of the domain a value, counted.
                preg_match_all('/\{([^}]*)\}/u', $p['prompt'], $m);
                [$domain, $values] = [$this->numbersIn($m[1][0]), $this->numbersIn($m[1][1])];
                $this->assertSame($g['count'] === 'one-to-one', str_contains($p['prompt'], 'one-to-one'));
                $count = 0;
                for ($code = 0; $code < count($values) ** count($domain); $code++) {
                    $images = [];
                    for ($i = 0, $c = $code; $i < count($domain); $i++, $c = intdiv($c, count($values))) {
                        $images[] = $values[$c % count($values)];
                    }
                    $count += $g['count'] === 'all' || count(array_unique($images)) === count($images) ? 1 : 0;
                }
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['equations'])) {
                $want = $g['equations'] === 'function';
                $this->assertSame(!$want, str_contains($p['prompt'], 'NOT'));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->equationIsFunction($c) === $want);
            } elseif (isset($g['functions'])) {
                $this->assertSame($g['functions'] === 'many', str_contains($p['prompt'], 'NOT'));
                $this->checkNamedFunctions($p);
            } elseif (isset($g['p'])) {
                $this->assertStringContainsString("f(x) = {$g['f']} is not", $p['prompt']);
                $this->assertStringContainsString('f(' . str_replace('-', '−', (string)$g['p']) . ') = f(a)', $p['prompt']);
                $others = array_values(array_filter(range(-60, 60), fn(int $a): bool => $a !== $g['p'] && abs($this->val($g['f'], (float)$a) - $this->val($g['f'], (float)$g['p'])) < 1e-9));
                $this->assertCount(1, $others, $p['prompt']);
                $this->typedIs($p, (float)$others[0]);
            } else {
                // A line and a graph: the points they share, counted.
                [$left, $right] = $g['equation'];
                [$fixed, $c] = $g['line'];
                $this->assertStringContainsString("graph of $left = $right?", $p['prompt']);
                $this->assertStringContainsString(($fixed === 'x' ? 'vertical' : 'horizontal') . " line $fixed = " . str_replace('-', '−', (string)$c) . ' meet', $p['prompt']);
                $free = $fixed === 'x' ? 'y' : 'x';
                $this->typedIs($p, (float)$this->countZeros(function (float $t) use ($left, $right, $fixed, $free, $c): ?float {
                    $at = [$fixed => (float)$c, $free => $t];
                    return $this->ev($left, $at) - $this->ev($right, $at);
                }));
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    // ---- function notation -----------------------------------------------------------------

    public function testFunctionNotationAndTheDifferenceQuotient(): void
    {
        $kinds = $this->each('function_notation', function (array $p): void {
            $g = $p['given'];
            $f = $g['f'];
            $this->assertStringContainsString("f(x) = $f", $p['prompt']);
            $steps = [1.3, -0.7, 2.9];
            // An answer with h in it, with a number put in for h.
            $withH = fn(float $h): callable => fn(string $c, float $x): ?float => $this->val(str_replace('h', '(' . $h . ')', $c), $x);
            if (isset($g['at'])) {
                $this->assertStringContainsString('f(' . str_replace('-', '−', (string)$g['at']) . ')?', $p['prompt']);
                $this->typedIs($p, (float)$this->val($f, (float)$g['at']));
            } elseif (isset($g['input'])) {
                $this->assertStringContainsString("then f({$g['input']}) = ?", $p['prompt']);
                if ($g['input'] === 'x + h') {
                    foreach ($steps as $h) {
                        $this->onlyTheMarkedMatches($p, fn(float $x): ?float => $this->val($f, $x + $h), null, $withH($h));
                    }
                } else {
                    $this->onlyTheMarkedMatches($p, fn(float $x): ?float => $this->compose($f, $g['input'], $x));
                }
            } elseif (isset($g['quotient'])) {
                $this->assertStringContainsString('(f(x + h) − f(x))/h', $p['prompt']);
                foreach ($steps as $h) {
                    $quotient = fn(float $x): ?float => ($this->val($f, $x + $h) - $this->val($f, $x)) / $h;
                    if (isset($p['choices'])) {
                        $this->onlyTheMarkedMatches($p, $quotient, null, $withH($h));
                    } else {
                        foreach ([-2.83, 0.59, 6.47] as $x) {
                            $this->typedIs($p, (float)$quotient($x), 1e-8);
                        }
                    }
                }
            } elseif (isset($g['quotient at'])) {
                $at = (float)$g['quotient at'];
                $t = str_replace('-', '−', (string)$g['quotient at']);
                $this->assertStringContainsString("(f($t + h) − f($t))/h", $p['prompt']);
                $this->onlyTheMarkedMatches($p, fn(float $h): ?float => ($this->val($f, $at + $h) - $this->val($f, $at)) / $h, $steps, fn(string $c, float $h): ?float => $this->val(str_replace('h', '(' . $h . ')', $c), 0.0));
            } else {
                $this->assertStringContainsString('from x = ' . str_replace('-', '−', (string)$g['from']) . ' to x = ' . str_replace('-', '−', (string)$g['to']) . '?', $p['prompt']);
                $this->typedIs($p, ($this->val($f, (float)$g['to']) - $this->val($f, (float)$g['from'])) / ($g['to'] - $g['from']));
            }
        });
        $this->assertGreaterThanOrEqual(11, count($kinds), implode(', ', $kinds));
    }

    // ---- piecewise functions ------------------------------------------------------------------

    public function testPiecewiseFunctions(): void
    {
        $kinds = $this->each('piecewise', function (array $p): void {
            $g = $p['given'];
            if (isset($g['floor'])) {
                $this->assertSame(1, preg_match('/What is \[(−?[\d.]+)\] ([+−]) \[(−?[\d.]+)\]\?$/u', $p['prompt'], $m), $p['prompt']);
                $this->assertSame($g['floor'], $m[2]);
                [$a, $b] = [floor((float)str_replace('−', '-', $m[1])), floor((float)str_replace('−', '-', $m[3]))];
                $this->typedIs($p, $m[2] === '+' ? $a + $b : $a - $b);
                return;
            }
            if (isset($g['abs'])) {
                $this->assertStringContainsString("the same as {$g['abs']}?", $p['prompt']);
                $grid = $this->grid($g['special']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $grid): bool {
                    $pieces = array_map(static fn(string $piece): array => explode(' if ', $piece), explode(', ', $c));
                    $this->assertCount(2, $pieces, $c);
                    foreach ($grid as $x) {
                        $said = [];
                        foreach ($pieces as [$rule, $where]) {
                            if ($this->inSet($where, $x)) {
                                $said[] = $this->val($rule, $x);
                            }
                        }
                        if (count($said) !== 1 || abs($said[0] - $this->val($g['abs'], $x)) > 1e-9) {
                            return false;
                        }
                    }
                    return true;
                });
                return;
            }
            $this->assertPiecesOnPage($p);
            $pieces = $g['pieces'];
            if (isset($g['at'])) {
                $asked = implode(' + ', array_map(static fn(int $x): string => 'f(' . str_replace('-', '−', (string)$x) . ')', $g['at']));
                $this->assertStringContainsString("What is $asked?", $p['prompt']);
                $this->typedIs($p, (float)array_sum(array_map(fn(int $x): float => (float)$this->piecewise($pieces, (float)$x), $g['at'])));
            } elseif (isset($g['value'])) {
                $this->assertStringContainsString('Solve f(x) = ' . str_replace('-', '−', (string)$g['value']) . '.', $p['prompt']);
                $found = [];
                for ($i = -270; $i <= 270; $i++) {
                    if (abs($this->piecewise($pieces, $i / 6) - $g['value']) < 1e-9) {
                        $found[] = $i / 6;
                    }
                }
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) == $found);
            } elseif (isset($g['meet at'])) {
                $c = (float)$g['meet at'];
                $this->assertStringContainsString('meet at x = ' . str_replace('-', '−', (string)$g['meet at']) . ' ', $p['prompt']);
                $good = array_values(array_filter(range(-300, 300), fn(int $k): bool => abs($this->val($pieces[0][0], $c, ['k' => (float)$k]) - $this->val($pieces[1][0], $c)) < 1e-9));
                $this->assertCount(1, $good, $p['prompt']);
                $this->typedIs($p, (float)$good[0]);
            } else {
                $this->assertTrue($g['range']);
                $this->assertStringContainsString('What is the range of f?', $p['prompt']);
                $this->setIs($p, $this->attainer($pieces, $g['near']), $this->grid([], 12), 'y');
            }
        });
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }

    // ---- variation ---------------------------------------------------------------------------------

    /** What the words say, as a formula without its constant. */
    private function law(string $words): callable
    {
        return match ($words) {
            'y varies directly as x' => static fn(float $x, float $y): float => $x,
            'y varies inversely as x' => static fn(float $x, float $y): float => 1 / $x,
            'y varies directly as the square of x' => static fn(float $x, float $y): float => $x * $x,
            'y varies directly as the square root of x' => static fn(float $x, float $y): float => sqrt($x),
            'y varies inversely as the square of x' => static fn(float $x, float $y): float => 1 / ($x * $x),
            'z varies jointly as x and y' => static fn(float $x, float $y): float => $x * $y,
            'z varies directly as x and inversely as y' => static fn(float $x, float $y): float => $x / $y,
            'z varies directly as x and inversely as the square of y' => static fn(float $x, float $y): float => $x / ($y * $y),
        };
    }

    /** Whether an equation says y = kx ($direct) or y = k/x for one constant k. */
    private function isVariation(string $equation, bool $direct): bool
    {
        [$left, $right] = explode(' = ', $equation);
        $holds = fn(float $x, float $y): bool => $this->holds($left, '=', $right, $x, 'x') !== null && abs((float)$this->ev($left, ['x' => $x, 'y' => $y]) - (float)$this->ev($right, ['x' => $x, 'y' => $y])) < 1e-9;
        // The y that goes with x = 1 is k (a fraction with small numbers, if the equation is one of these at all).
        $ks = [];
        for ($num = -120; $num <= 120; $num++) {
            foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9] as $den) {
                if ($num !== 0 && $holds(1.0, $num / $den)) {
                    $ks[(string)round($num / $den, 9)] = $num / $den;
                }
            }
        }
        foreach ($ks as $k) {
            $all = true;
            foreach ([2.0, 3.7, -1.3, 0.4] as $x) {
                $all = $all && $holds($x, $direct ? $k * $x : $k / $x);
            }
            if ($all) {
                return true;
            }
        }
        return false;
    }

    public function testVariation(): void
    {
        $kinds = $this->each('variation', function (array $p): void {
            $g = $p['given'];
            if (isset($g['first'])) {
                $law = $this->law($g['words']);
                [$x1, $y1, $v1] = $g['first'];
                $two = str_starts_with($g['words'], 'z');
                $this->assertStringContainsString($g['words'] . ', and ' . ($two ? 'z' : 'y') . " = $v1 when x = $x1" . ($two ? " and y = $y1" : '') . '. What is', $p['prompt']);
                $k = $v1 / $law((float)$x1, (float)$y1);
                if (isset($g['constant'])) {
                    $this->assertStringContainsString('constant of variation k?', $p['prompt']);
                    $this->typedIs($p, $k);
                } else {
                    [$x2, $y2] = $g['then'];
                    $this->assertStringContainsString("when x = $x2" . ($two ? " and y = $y2" : '') . '?', $p['prompt']);
                    $this->typedIs($p, $k * $law((float)$x2, (float)$y2));
                }
            } elseif (isset($g['scale'])) {
                $law = $this->law($g['words']);
                $this->assertStringContainsString($g['words'] . '. ' . $g['if'] . ', then ', $p['prompt']);
                // What is said about each letter is what 'scale' says.
                $said = ['doubled' => 2.0, 'tripled' => 3.0, 'multiplied by 4' => 4.0, 'multiplied by 9' => 9.0, 'halved' => 0.5];
                foreach (['x', 'y'] as $letter) {
                    $factor = (float)($g['scale'][$letter][0] / $g['scale'][$letter][1]);
                    $found = preg_match('/' . $letter . ' is (doubled|tripled|multiplied by \d|halved)/', $g['if'], $m) === 1 ? $said[$m[1]] : 1.0;
                    $this->assertSame($factor, $found, $p['prompt']);
                }
                [$sx, $sy] = [$g['scale']['x'][0] / $g['scale']['x'][1], $g['scale']['y'][0] / $g['scale']['y'][1]];
                $ratio = $law(2.3 * $sx, 1.7 * $sy) / $law(2.3, 1.7);
                $this->onlyTheMarkedOne($p, function (string $c) use ($ratio): bool {
                    $said = $c === 'unchanged' ? 1.0 : (str_starts_with($c, 'multiplied by ') ? (float)$this->ev(substr($c, 14)) : 1 / (float)$this->ev(substr($c, 11)));
                    return abs($said - $ratio) < 1e-9;
                });
            } elseif (isset($g['equations'])) {
                $direct = $g['equations'] === 'direct';
                $this->assertStringContainsString($direct ? 'directly as x?' : 'inversely as x?', $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isVariation($c, $direct));
            } else {
                [, $xLine, $yLine] = explode("\n", $p['prompt']);
                [$xs, $ys] = [$this->numbersIn($xLine), $this->numbersIn($yLine)];
                $this->assertCount(4, $xs);
                $this->assertCount(4, $ys);
                $constant = static function (callable $of) use ($xs, $ys): bool {
                    $values = array_map($of, $xs, $ys);
                    return max($values) - min($values) < 1e-9;
                };
                $is = [$constant(static fn(int $x, int $y): float => $y / $x), $constant(static fn(int $x, int $y): float => $x * $y), $constant(static fn(int $x, int $y): float => $y / ($x * $x)), $constant(static fn(int $x, int $y): float => $x * $x * $y)];
                $this->assertLessThanOrEqual(1, count(array_filter($is)));
                $this->assertSame(['y varies directly as x', 'y varies inversely as x', 'y varies directly as the square of x', 'y varies inversely as the square of x', 'none of these'], $p['choices']);
                $this->assertSame(chr(65 + (in_array(true, $is, true) ? (int)array_search(true, $is, true) : 4)), $p['answer'], $p['prompt']);
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }

    // ---- algebra with functions ----------------------------------------------------------------------

    public function testAlgebraWithFunctions(): void
    {
        $kinds = $this->each('func_algebra', function (array $p): void {
            $g = $p['given'];
            [$f, $gg, $op] = [$g['f'], $g['g'], $g['op']];
            $this->assertStringContainsString("f(x) = $f and g(x) = $gg.", $p['prompt']);
            $names = ['+' => ['(f + g)', '(f − g)'], '−' => ['(f − g)'], '·' => ['(f·g)'], '/' => ['(f/g)'], 'g/f' => ['(g/f)']][$op];
            $this->assertTrue((bool)array_filter($names, static fn(string $n): bool => str_contains($p['prompt'], " $n(")), $p['prompt']);
            // The combination at x: null where either function has no value, or where the one underneath is 0.
            $combined = function (float $x) use ($f, $gg, $op): ?float {
                [$a, $b] = [$this->val($f, $x), $this->val($gg, $x)];
                if ($a === null || $b === null) {
                    return null;
                }
                if ($op === 'g/f') {
                    [$a, $b] = [$b, $a];
                }
                return match ($op) {
                    '+' => $a + $b,
                    '−' => $a - $b,
                    '·' => $a * $b,
                    default => abs($b) < 1e-9 ? null : $a / $b,
                };
            };
            if (isset($g['at'])) {
                $this->assertStringContainsString('(' . str_replace('-', '−', (string)$g['at']) . ')?', $p['prompt']);
                $this->typedIs($p, (float)$combined((float)$g['at']));
            } elseif (isset($g['with formula'])) {
                $grid = $this->grid($g['special']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($combined, $grid): bool {
                    [$formula, $set] = $this->formulaAndSet($c);
                    foreach ($grid as $x) {
                        $is = $combined($x);
                        if ($this->inSet($set, $x) !== ($is !== null) || ($is !== null && abs($this->val($formula, $x) - $is) > 1e-6)) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['special'])) {
                $this->assertStringContainsString('What is the domain of', $p['prompt']);
                $this->setIs($p, fn(float $x): bool => $combined($x) !== null, $this->grid($g['special']));
            } else {
                $this->onlyTheMarkedMatches($p, $combined);
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    // ---- composition ---------------------------------------------------------------------------------------

    public function testComposition(): void
    {
        $kinds = $this->each('composition', function (array $p): void {
            $g = $p['given'];
            if (isset($g['tables'])) {
                $pairs = $this->pairsIn($p['prompt']);
                $this->assertCount(8, $pairs);
                [$f, $gg] = [array_column(array_slice($pairs, 0, 4), 1, 0), array_column(array_slice($pairs, 4), 1, 0)];
                $this->assertStringContainsString(($g['tables'] === 'fg' ? 'f(g(' : 'g(f(') . $g['at'] . '))?', $p['prompt']);
                $this->typedIs($p, (float)($g['tables'] === 'fg' ? $f[$gg[$g['at']]] : $gg[$f[$g['at']]]));
                return;
            }
            if (isset($g['h'])) {
                $this->assertStringContainsString("h(x) = {$g['h']}. For", $p['prompt']);
                $this->onlyTheMarkedMatches($p, fn(float $x): ?float => $this->val($g['h'], $x), $g['points'], function (string $c, float $x): ?float {
                    $this->assertSame(1, preg_match('/^f\(x\) = (.+), g\(x\) = (.+)$/u', $c, $m), $c);
                    return $this->compose($m[1], $m[2], $x);
                });
                return;
            }
            [$f, $gg] = [$g['f'], $g['g']];
            $this->assertStringContainsString($f, $p['prompt']);
            $this->assertStringContainsString($gg, $p['prompt']);
            if (isset($g['value'])) {
                $this->assertStringContainsString("f(x) = $f and g(x) = $gg. Solve f(g(x)) = " . str_replace('-', '−', (string)$g['value']), $p['prompt']);
                $found = [];
                for ($i = -240; $i <= 240; $i++) {
                    if (abs($this->compose($f, $gg, $i / 6) - $g['value']) < 1e-9) {
                        $found[] = $i / 6;
                    }
                }
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) == $found);
                } else {
                    $this->assertCount(1, $found, $p['prompt']);
                    $this->typedIs($p, $found[0]);
                }
            } elseif (isset($g['at'])) {
                $this->assertStringContainsString("f(x) = $f and g(x) = $gg.", $p['prompt']);
                $at = (float)$g['at'];
                $t = str_replace('-', '−', (string)$g['at']);
                [$fg, $gf] = [$this->compose($f, $gg, $at), $this->compose($gg, $f, $at)];
                $this->assertStringContainsString(['fg' => "What is f(g($t))?", 'gf' => "What is g(f($t))?", 'difference' => "What is f(g($t)) − g(f($t))?"][$g['ask']], $p['prompt']);
                $this->typedIs($p, (float)['fg' => $fg, 'gf' => $gf, 'difference' => $fg - $gf][$g['ask']]);
            } elseif (isset($g['with formula'])) {
                $this->assertStringContainsString("f(x) = $f and g(x) = $gg. Which is f(g(x)), with its domain?", $p['prompt']);
                $grid = $this->grid($g['special']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($f, $gg, $grid): bool {
                    [$formula, $set] = $this->formulaAndSet($c);
                    foreach ($grid as $x) {
                        $is = $this->compose($f, $gg, $x);
                        if ($this->inSet($set, $x) !== ($is !== null) || ($is !== null && ($this->val($formula, $x) === null || abs($this->val($formula, $x) - $is) > 1e-6))) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['special'])) {
                // 'f' is the outside function, whichever letter it has on the page.
                $this->assertTrue(str_contains($p['prompt'], "f(x) = $f and g(x) = $gg. What is the domain of f(g(x))?") || str_contains($p['prompt'], "f(x) = $gg and g(x) = $f. What is the domain of g(f(x))?"), $p['prompt']);
                $this->setIs($p, fn(float $x): bool => $this->compose($f, $gg, $x) !== null, $this->grid($g['special']));
            } else {
                $this->assertTrue(str_contains($p['prompt'], "f(x) = $f and g(x) = $gg. Which is " . ($g['ask'] === 'fg' ? 'f(g(x))' : 'g(f(x))') . '?') || ($f === $gg && str_contains($p['prompt'], "f(x) = $f. Which is (f ∘ f)(x)")), $p['prompt']);
                $this->onlyTheMarkedMatches($p, fn(float $x): ?float => $g['ask'] === 'fg' ? $this->compose($f, $gg, $x) : $this->compose($gg, $f, $x), $g['points'] ?? null);
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }

    // ---- inverses ----------------------------------------------------------------------------------------------

    public function testInverses(): void
    {
        $kinds = $this->each('inverses', function (array $p): void {
            $g = $p['given'];
            if (isset($g['functions'])) {
                $this->assertSame($g['functions'] === 'many', str_contains($p['prompt'], 'NOT'));
                $this->checkNamedFunctions($p);
                return;
            }
            if (isset($g['table'])) {
                preg_match_all('/f\((−?\d+)\) = (−?\d+)/u', $p['prompt'], $m, PREG_SET_ORDER);
                $this->assertCount(4, $m);
                $back = [];
                foreach ($m as $fact) {
                    $back[(int)str_replace('−', '-', $fact[2])] = (int)str_replace('−', '-', $fact[1]);
                }
                $this->assertCount(4, $back, 'one-to-one');
                $t = str_replace('-', '−', (string)$g['of']);
                $this->assertStringContainsString($g['table'] === 2 ? "What is f⁻¹(f⁻¹($t))?" : "What is f⁻¹($t)?", $p['prompt']);
                $this->typedIs($p, (float)($g['table'] === 2 ? $back[$back[$g['of']]] : $back[$g['of']]));
                return;
            }
            if (isset($g['point'])) {
                [$a, $b] = $g['point'];
                $this->assertSame([[$a, $b]], $this->pairsIn(explode('Which', $p['prompt'])[0]));
                // Two different one-to-one functions through (a, b): lines of slope 2 and of slope 5. A point that MUST be on the inverse is on both inverses.
                $this->onlyTheMarkedOne($p, function (string $c) use ($a, $b): bool {
                    $this->assertSame(1, preg_match('/^\((.+), (.+)\)$/u', $c, $m), $c);
                    [$x, $y] = [(float)$this->ev($m[1]), (float)$this->ev($m[2])];
                    foreach ([2, 5] as $slope) {
                        if (abs(($slope * ($y - $a) + $b) - $x) > 1e-9) {       // the inverse holds (x, y) when f(y) = x
                            return false;
                        }
                    }
                    return true;
                });
                return;
            }
            if (isset($g['intercepts'])) {
                [$a, $b] = $g['intercepts'];
                $this->assertSame([[$a, 0], [0, $b]], $this->pairsIn(explode('The graph of f⁻¹', $p['prompt'])[0]));
                $line = static fn(float $x): float => $b - $b / $a * $x;        // one such function
                $this->assertStringContainsString($g['ask'] === 'x' ? 'crosses the x-axis at (a, 0)' : 'crosses the y-axis at (0, a)', $p['prompt']);
                // The inverse is 0 at f(0); and at 0 it is the x with f(x) = 0.
                $this->typedIs($p, $g['ask'] === 'x' ? $line(0.0) : $this->solve($line, 0.0), 1e-7);
                return;
            }
            $f = $g['f'];
            $this->assertStringContainsString("f(x) = $f", $p['prompt']);
            $of = fn(float $x): ?float => $this->val($f, $x);
            $raw = fn(float $x): float => (float)$this->ev($f, ['x' => $x]);      // however large
            if (isset($g['inverse'])) {
                // Put each answer into f: only the inverse gives x back.
                $this->onlyTheMarkedOne($p, function (string $c) use ($of): bool {
                    foreach ([-7.31, -2.83, 0.59, 1.73, 3.19, 6.47] as $x) {
                        $v = $this->valWithCubeRoots($c, $x);
                        $back = $v === null ? null : $of($v);
                        if ($back === null || abs($back - $x) > 1e-7) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['inverse with domain'])) {
                // The set must be exactly where putting the formula into f gives x back.
                $grid = $this->grid($g['special']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($of, $grid): bool {
                    [$formula, $set] = $this->formulaAndSet($c);
                    foreach ($grid as $x) {
                        $v = $this->val($formula, $x);
                        $back = $v === null ? null : $of($v);
                        if ($this->inSet($set, $x) !== ($back !== null && abs($back - $x) < 1e-7)) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['inverse of half'])) {
                $this->assertStringContainsString("with the domain {$g['domain']}.", $p['prompt']);
                $points = array_values(array_filter(array_map(static fn(int $i): float => $i * 0.83 + 0.07, range(-15, 15)), fn(float $t): bool => $this->inSet($g['domain'], $t)));
                $this->assertGreaterThan(4, count($points));
                // f, then the answer, must give back every point of f's domain.
                $this->onlyTheMarkedOne($p, function (string $c) use ($of, $points): bool {
                    foreach ($points as $t) {
                        $back = $this->val($c, (float)$of($t));
                        if ($back === null || abs($back - $t) > 1e-7) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (isset($g['inverse at'])) {
                $this->assertStringContainsString('What is f⁻¹(' . str_replace('-', '−', (string)$g['inverse at']) . ')?', $p['prompt']);
                $this->typedIs($p, $this->solve($raw, (float)$g['inverse at']), 1e-4);       // a cube is flat at 0, so no closer than this
            } else {
                $t = str_replace('-', '−', (string)$g['at']);
                $outside = $g['round trip'] === 'f of inverse';
                $this->assertStringContainsString($outside ? "What is f(f⁻¹($t))?" : "What is f⁻¹(f($t))?", $p['prompt']);
                $this->typedIs($p, $outside ? $raw($this->solve($raw, (float)$g['at'])) : $this->solve($raw, $raw((float)$g['at'])), 1e-4);
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }
}
