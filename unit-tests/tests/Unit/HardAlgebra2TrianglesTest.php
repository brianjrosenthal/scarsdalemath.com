<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * Unit 9 of "Hard Algebra II" (HardAlgebra2Triangles). No law of
 * trigonometry is used here: a triangle is PLACED on the plane from what the
 * page says of it (a vertex at the origin, a side along the x-axis, a ray at
 * the angle, a point turned or slid until a distance is right) and then
 * measured with distances, atan2 and the shoelace formula. Vectors are added
 * by components. A sinusoid is read off the page and sampled, and a story's
 * sinusoid is built again here from its high and low and when they happen.
 */
final class HardAlgebra2TrianglesTest extends TestCase
{
    use HardAlgebra2Checks;

    // ---- reading -------------------------------------------------------------------------

    /** A number of 'given': a whole number, or mathematics as on the page ("6√2", "3/5"). */
    private function num($v): float
    {
        if (is_int($v) || is_float($v)) {
            return (float)$v;
        }
        $value = $this->ev((string)$v);
        $this->assertNotNull($value, "cannot read '$v'");
        return $value;
    }

    /** A whole number as the page writes it. */
    private function n($v): string
    {
        return is_string($v) ? $v : str_replace('-', '−', (string)$v);
    }

    /** The page says what 'tri' says. */
    private function pageSays(array $tri, string $prompt): void
    {
        foreach ($tri as $key => $value) {
            $key = (string)$key;
            $text = strlen($key) === 4 ? substr($key, 0, 3) . ' ' . $key[3] . ' = ' . $value : "$key = " . $this->n($value) . (ctype_upper($key) ? '°' : '');
            $this->assertMatchesRegularExpression('/\b' . preg_quote($text, '/') . '(?![\d√\/°])/u', $prompt, "the page should say $text");
        }
    }

    /** The whole numbers of degrees in an answer: "45° or 135°" is [45, 135], "no such triangle" is []. @return int[] */
    private function degreesIn(string $choice): array
    {
        preg_match_all('/(\d+)°/u', $choice, $m);
        $found = array_map('intval', $m[1]);
        sort($found);
        return $found;
    }

    /** The answer is this number: typed, or the only one of the answers offered that comes to it. */
    private function numeric(array $p, float $value, float $within = 1e-7): void
    {
        if (!isset($p['choices'])) {
            $this->typedIs($p, $value, $within);
            return;
        }
        $this->onlyTheMarkedOne($p, function (string $c) use ($value): bool {
            $said = $this->ev(str_replace('°', '', $c));
            return $said !== null && abs($said - $value) < 1e-6;
        });
    }

    // ---- triangles on the plane ---------------------------------------------------------------

    /**
     * Every triangle that fits the data ('a' => 5, 'b' => '6√2', 'C' => 60, 'cosC' => '1/8', 'sinC' => '3/5': a sine
     * means the acute angle), each as its vertices ['A' => [x, y], 'B' => ..., 'C' => ...].
     */
    private function place(array $tri): array
    {
        [$sides, $angles] = [[], []];
        foreach ($tri as $key => $value) {
            $key = (string)$key;
            if (strlen($key) === 1 && ctype_lower($key)) {
                $sides[$key] = $this->num($value);
            } elseif (strlen($key) === 1) {
                $angles[$key] = (float)$value;
            } else {
                $angles[$key[3]] = rad2deg(str_starts_with($key, 'cos') ? acos($this->num($value)) : asin($this->num($value)));
            }
        }
        if (count($sides) === 3) {
            ['a' => $a, 'b' => $b, 'c' => $c] = $sides;
            if ($a + $b <= $c + 1e-12 || $a + $c <= $b + 1e-12 || $b + $c <= $a + 1e-12) {
                return [];
            }
            // B at the origin, C along the x-axis, and A turned round B on its circle until it is b from C.
            [$lo, $hi] = [0.0, M_PI];
            for ($i = 0; $i < 80; $i++) {
                $t = ($lo + $hi) / 2;
                if (hypot($c * cos($t) - $a, $c * sin($t)) < $b) {
                    $lo = $t;
                } else {
                    $hi = $t;
                }
            }
            return [['A' => [$c * cos($lo), $c * sin($lo)], 'B' => [0.0, 0.0], 'C' => [$a, 0.0]]];
        }
        if (count($sides) === 2 && count($angles) === 1) {
            $L = (string)array_key_first($angles);
            $g = deg2rad($angles[$L]);
            $l = strtolower($L);
            if (!isset($sides[$l])) {
                // The angle between the two sides: its vertex at the origin, one side along the x-axis, the other at the angle.
                [$P, $Q] = array_values(array_diff(['A', 'B', 'C'], [$L]));
                [$p, $q] = [$sides[strtolower($P)], $sides[strtolower($Q)]];       // side p joins L and Q; side q joins L and P
                return [[$L => [0.0, 0.0], $Q => [$p, 0.0], $P => [$q * cos($g), $q * sin($g)]]];
            }
            // An angle, the side opposite it and one more side: the third vertex slides along the x-axis.
            $p = (string)array_key_first(array_diff_key($sides, [$l => 1]));
            $P = strtoupper($p);
            $Q = array_values(array_diff(['A', 'B', 'C'], [$L, $P]))[0];
            $at = [$sides[$p] * cos($g), $sides[$p] * sin($g)];                    // Q: side p joins L and Q
            $under = $sides[$l] ** 2 - $at[1] ** 2;
            if ($under < -1e-9) {
                return [];
            }
            $root = sqrt(max(0.0, $under));
            $found = [];
            foreach ($root < 1e-6 ? [$at[0]] : [$at[0] - $root, $at[0] + $root] as $t) {
                if ($t > 1e-9) {
                    $found[] = [$L => [0.0, 0.0], $P => [$t, 0.0], $Q => $at];
                }
            }
            return $found;
        }
        $this->assertSame([1, 2], [count($sides), count($angles)], 'data that can be placed');
        $missing = array_values(array_diff(['A', 'B', 'C'], array_keys($angles)))[0];
        $angles[$missing] = 180.0 - array_sum($angles);
        if ($angles[$missing] <= 1e-9) {
            return [];
        }
        // A side along the x-axis and a ray from each end of it: where the rays meet.
        $l = (string)array_key_first($sides);
        $L = strtoupper($l);
        [$P, $Q] = array_values(array_diff(['A', 'B', 'C'], [$L]));
        $s = $sides[$l];
        [$d1, $d2] = [[cos(deg2rad($angles[$P])), sin(deg2rad($angles[$P]))], [-cos(deg2rad($angles[$Q])), sin(deg2rad($angles[$Q]))]];
        $u = ($s * $d2[1]) / ($d1[0] * $d2[1] - $d1[1] * $d2[0]);
        return [[$P => [0.0, 0.0], $Q => [$s, 0.0], $L => [$u * $d1[0], $u * $d1[1]]]];
    }

    /** A placed triangle, measured: its sides 'a', 'b', 'c', its angles 'A', 'B', 'C' in degrees, its 'area' and 'perimeter'. */
    private function measure(array $t): array
    {
        $far = static fn(array $u, array $v): float => hypot($u[0] - $v[0], $u[1] - $v[1]);
        $angle = static function (array $at, array $u, array $v): float {
            [$ux, $uy, $vx, $vy] = [$u[0] - $at[0], $u[1] - $at[1], $v[0] - $at[0], $v[1] - $at[1]];
            return rad2deg(atan2(abs($ux * $vy - $uy * $vx), $ux * $vx + $uy * $vy));
        };
        [$A, $B, $C] = [$t['A'], $t['B'], $t['C']];
        $m = ['a' => $far($B, $C), 'b' => $far($C, $A), 'c' => $far($A, $B), 'A' => $angle($A, $B, $C), 'B' => $angle($B, $A, $C), 'C' => $angle($C, $A, $B)];
        $m['area'] = abs(($B[0] - $A[0]) * ($C[1] - $A[1]) - ($B[1] - $A[1]) * ($C[0] - $A[0])) / 2;
        $m['perimeter'] = $m['a'] + $m['b'] + $m['c'];
        return $m;
    }

    /** What is asked of a measured triangle: a side, an angle, 'area', 'perimeter', 'cosA', 'sinB', 'altC'. */
    private function asked(array $m, string $ask): float
    {
        if (isset($m[$ask])) {
            return $m[$ask];
        }
        $X = $ask[3];
        return ['cos' => cos(deg2rad($m[$X])), 'sin' => sin(deg2rad($m[$X])), 'alt' => 2 * $m['area'] / $m[strtolower($X)]][substr($ask, 0, 3)];
    }

    // ---- sinusoids, sampled ---------------------------------------------------------------------

    /** The greatest and least values of an expression in x, each rounded to a whole number (they are whole on every page). */
    private function extremes(string $expr, int $points = 600): array
    {
        [$max, $min] = [-INF, INF];
        for ($i = 0; $i <= $points; $i++) {
            $y = $this->ev($expr, ['x' => 13.0 * $i / $points]);
            $this->assertNotNull($y, "cannot read '$expr'");
            [$max, $min] = [max($max, $y), min($min, $y)];
        }
        $this->assertEqualsWithDelta(round($max), $max, 0.02, $expr);
        $this->assertEqualsWithDelta(round($min), $min, 0.02, $expr);
        return [round($max), round($min)];
    }

    private function repeatsEvery(string $expr, float $period): bool
    {
        foreach ([0.3, 1.7, 2.9, 4.1, 5.3] as $x) {
            if (abs($this->ev($expr, ['x' => $x]) - $this->ev($expr, ['x' => $x + $period])) > 1e-7) {
                return false;
            }
        }
        return true;
    }

    /** $period is the period of the expression: the shortest stretch after which it repeats. */
    private function hasPeriod(string $expr, float $period): bool
    {
        return $this->repeatsEvery($expr, $period) && !$this->repeatsEvery($expr, $period / 2) && !$this->repeatsEvery($expr, $period / 3) && !$this->repeatsEvery($expr, $period / 5);
    }

    private function checkGraph(array $p): void
    {
        $g = $p['given'];
        $f = $g['f'];
        $this->assertStringContainsString("y = $f", $p['prompt']);
        [$hi, $lo] = $this->extremes($f);
        $at = fn(string $expr, float $x): float => (float)$this->ev($expr, ['x' => $x]);
        $points = [-2.3, -0.7, 0.4, 1.9, 3.3, 5.1];
        switch ($g['ask']) {
            case 'amplitude':
                $this->typedIs($p, ($hi - $lo) / 2);
                break;
            case 'upper':
                $this->typedIs($p, $hi);
                break;
            case 'lower':
                $this->typedIs($p, $lo);
                break;
            case 'axis':
                $this->onlyTheMarkedOne($p, fn(string $c): bool => str_starts_with($c, 'y = ') && abs($this->num(substr($c, 4)) - ($hi + $lo) / 2) < 1e-9);
                break;
            case 'range':
                $this->onlyTheMarkedOne($p, function (string $c) use ($hi, $lo): bool {
                    for ($i = -100; $i <= 100; $i++) {
                        if ($this->inSet($c, $i / 4, 'y') !== ($i / 4 >= $lo && $i / 4 <= $hi)) {
                            return false;
                        }
                    }
                    return true;
                });
                break;
            case 'period':
                $this->assertTrue($this->hasPeriod($f, $p['expect']['value']), $p['prompt'] . ' -> ' . $p['show']);
                $this->typedIs($p, $p['expect']['value']);
                break;
            case 'shift':
                // The marked shift, and no other offered, turns the graph of 'base' (which has none) into this one.
                $this->assertStringContainsString("y = {$g['base']},", $p['prompt']);
                $this->assertDoesNotMatchRegularExpression('/x [+−]/u', $g['base']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $f, $at, $points): bool {
                    $this->assertSame(1, preg_match('/^(.+) units? to the (right|left)$/u', $c, $m), $c);
                    $shift = $this->num($m[1]) * ($m[2] === 'right' ? 1 : -1);
                    foreach ($points as $x) {
                        if (abs($at($f, $x) - $at($g['base'], $x - $shift)) > 1e-7) {
                            return false;
                        }
                    }
                    return true;
                });
                break;
            case 'vshift':
                $this->assertStringContainsString("y = {$g['base']},", $p['prompt']);
                $this->assertStringEndsWith(')', $g['base']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $f, $at, $points): bool {
                    if (preg_match('/^(\d+) units? (up|down)$/', $c, $m) !== 1) {
                        return false;       // a shift to the side
                    }
                    foreach ($points as $x) {
                        if (abs($at($f, $x) - $at($g['base'], $x) - ($m[2] === 'up' ? 1 : -1) * (int)$m[1]) > 1e-7) {
                            return false;
                        }
                    }
                    return true;
                });
                break;
            default:
                $this->assertContains($g['ask'], ['maximum', 'minimum']);
                $this->assertStringContainsString("at its {$g['ask']}?", $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs($at($f, $this->num(substr($c, 4))) - ($g['ask'] === 'maximum' ? $hi : $lo)) < 1e-7);
        }
    }

    // ---- stories ----------------------------------------------------------------------------------

    private function checkStory(array $p): void
    {
        $g = $p['given'];
        ['hi' => $hi, 'lo' => $lo, 'tHi' => $tHi, 'tLo' => $tLo] = $g;
        $T = 2 * abs($tHi - $tLo);
        [$A, $D] = [($hi - $lo) / 2, ($hi + $lo) / 2];
        $f = static fn(float $t): float => $D + $A * cos(2 * M_PI * ($t - $tHi) / $T);
        $this->assertEqualsWithDelta($lo, $f($tLo), 1e-9);
        $says = [
            'Ferris wheel' => ['diameter of ' . ($hi - $lo) . ' m,', "lowest point is {$lo} m above", "once every {$T} seconds", 'at the lowest point at t = ' . $tLo],
            'tide' => ["High tide, with a depth of {$hi} m, is at t = {$tHi} hours", "low tide, with a depth of {$lo} m, is at t = {$tLo} hours"],
            'swing' => ["At t = {$tHi} seconds he is as far as he gets on the land side, at {$hi} m", 'over the water, at ' . $this->n($lo) . " m, when t = {$tLo} seconds"],
            'spring' => ["between {$lo} cm and {$hi} cm", "one full cycle every {$T} seconds", 'At t = ' . ($tHi - $T / 4) . ' it is at the middle height and moving up'],
            'daylight' => ["longest day has {$hi} hours", 'shortest, ' . ($tLo - $tHi) . " months later, has {$lo} hours", 'months after the longest day'],
            'temperature' => ['lowest temperature, ' . $this->n($lo) . "°, is at t = {$tLo} hours", 'highest, ' . $this->n($hi) . '°, is ' . ($tHi - $tLo) . ' hours later'],
        ][$g['story']];
        foreach ($says as $text) {
            $this->assertStringContainsString($text, $p['prompt']);
        }
        switch ($g['ask']) {
            case 'value':
                $this->assertStringContainsString("at t = {$g['t']}?", $p['prompt']);
                $this->typedIs($p, $f((float)$g['t']), 1e-7);
                break;
            case 'amplitude':
                $this->typedIs($p, $A);
                break;
            case 'axis':
                $this->typedIs($p, $D);
                break;
            case 'period':
                $this->typedIs($p, (float)$T);
                break;
            case 'equation':
                $this->onlyTheMarkedOne($p, function (string $c) use ($f, $T): bool {
                    $this->assertSame(1, preg_match('/^[a-z] = (.+)$/u', $c, $m), $c);
                    foreach ([0.0, 0.7, $T / 5, $T / 3 + 0.11, 0.83 * $T] as $t) {
                        $y = $this->ev($m[1], ['theta' => $t]);
                        $this->assertNotNull($y, $c);
                        if (abs($y - $f($t)) > 1e-7) {
                            return false;
                        }
                    }
                    return true;
                });
                break;
            case 'first':
                // Walk forward from t = 0 in small steps until it is there; it must not have crossed the value on the way.
                $this->assertStringContainsString('first equal to ' . $this->n($g['target']), $p['prompt']);
                $side = null;
                for ($i = 1; $i <= 4800; $i++) {
                    $gap = $f($i * $T / 4800) - $g['target'];
                    if (abs($gap) < 1e-9) {
                        break;
                    }
                    $this->assertTrue($side === null || $side === ($gap > 0), 'it crossed the value between two steps: ' . $p['prompt']);
                    $side = $gap > 0;
                }
                $this->assertLessThanOrEqual(4800, $i, $p['prompt']);
                $this->typedIs($p, $i * $T / 4800);
                break;
            default:
                $this->assertSame('above', $g['ask']);
                $this->assertStringContainsString(($g['more'] ? 'more' : 'less') . ' than ' . $this->n($g['level']), $p['prompt']);
                $count = 0;
                for ($i = 0; $i < 24000; $i++) {
                    $y = $f(($i + 0.5) * $T / 24000);
                    $count += ($g['more'] ? $y > $g['level'] : $y < $g['level']) ? 1 : 0;
                }
                $this->assertEqualsWithDelta(round($count * $T / 24000), $count * $T / 24000, 0.01, $p['prompt']);
                $this->typedIs($p, round($count * $T / 24000));
        }
    }

    // ---- every kind of question -------------------------------------------------------------------

    private function checkTriangle(array $p): void
    {
        $g = $p['given'];
        $this->pageSays($g['tri'], $p['prompt']);
        $found = $this->place($g['tri']);
        if ($g['ask'] === 'count') {
            $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === (string)count($found));
            return;
        }
        if ($g['ask'] === 'angleSet') {
            $angles = array_map(fn(array $t): int => (int)round($this->measure($t)[$g['find']]), $found);
            sort($angles);
            $this->assertStringContainsString("Find angle {$g['find']}.", $p['prompt']);
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->degreesIn($c) === $angles && (count($angles) === 1) === str_contains($c, 'only'));
            return;
        }
        $this->assertNotSame([], $found, $p['prompt']);
        $values = array_map(fn(array $t): float => $this->asked($this->measure($t), $g['ask']), $found);
        foreach ($values as $value) {
            $this->assertEqualsWithDelta($values[0], $value, 1e-7, 'one answer, whichever triangle: ' . $p['prompt']);
        }
        $this->numeric($p, $values[0]);
    }

    private function check(array $p): void
    {
        $g = $p['given'];
        $prompt = $p['prompt'];
        if (isset($g['story'])) {
            $this->checkStory($p);
            return;
        }
        if (isset($g['f'])) {
            $this->checkGraph($p);
            return;
        }
        if (isset($g['ask'], $g['tri']) && !isset($g['q'])) {
            $this->checkTriangle($p);
            return;
        }
        $rad = static fn($deg): float => deg2rad((float)$deg);
        switch ($g['q']) {
            case 'point':
                $this->assertStringContainsString(" {$g['r']} ", $prompt);
                $this->assertStringContainsString(" {$g['deg']}°", $prompt);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $rad): bool {
                    $this->assertSame(1, preg_match('/^\((.+), (.+)\)$/u', $c, $m), $c);
                    return abs($this->num($m[1]) - $g['r'] * cos($rad($g['deg']))) < 1e-7 && abs($this->num($m[2]) - $g['r'] * sin($rad($g['deg']))) < 1e-7;
                });
                break;
            case 'coord':
                $this->assertStringContainsString(" {$g['r']} ", $prompt);
                $this->assertStringContainsString(" {$g['deg']}°", $prompt);
                $this->assertMatchesRegularExpression($g['which'] === 'x' ? '/x-coordinate|horizontal component/' : '/y-coordinate|vertical component/', $prompt);
                $this->numeric($p, $g['r'] * ($g['which'] === 'x' ? cos($rad($g['deg'])) : sin($rad($g['deg']))));
                break;
            case 'trigpoint':
            case 'angle':
                $this->assertTrue(str_contains($prompt, "({$g['x']}, {$g['y']})") || str_contains($prompt, "horizontal component {$g['x']} and vertical component {$g['y']}."), $prompt);
                [$x, $y] = [$this->num($g['x']), $this->num($g['y'])];
                $theta = atan2($y, $x);
                if ($g['q'] === 'angle') {
                    $this->numeric($p, fmod(rad2deg($theta) + 360, 360));
                    break;
                }
                if ($g['ask'] !== 'r') {
                    $this->assertStringContainsString("Find {$g['ask']} θ.", $prompt);
                }
                $this->numeric($p, ['sin' => sin($theta), 'cos' => cos($theta), 'tan' => tan($theta), 'r' => hypot($x, $y)][$g['ask']]);
                break;
            case 'dist':
                $this->assertStringContainsString("P is {$g['r1']} units from the origin on the terminal side of {$g['d1']}°, and Q is {$g['r2']} units from the origin on the terminal side of {$g['d2']}°", $prompt);
                $this->numeric($p, hypot($g['r1'] * cos($rad($g['d1'])) - $g['r2'] * cos($rad($g['d2'])), $g['r1'] * sin($rad($g['d1'])) - $g['r2'] * sin($rad($g['d2']))));
                break;
            case 'rfrom':
                $this->assertStringContainsString("angle of {$g['deg']}° in standard position has {$g['which']}-coordinate {$g['val']}.", $prompt);
                $this->numeric($p, $this->num($g['val']) / ($g['which'] === 'x' ? cos($rad($g['deg'])) : sin($rad($g['deg']))));
                break;
            case 'angleOpp':
                [$a, $b, $c] = $g['sides'];
                $this->assertStringContainsString("sides $a, $b and $c.", $prompt);
                if (str_contains($prompt, 'largest angle')) {
                    $this->assertSame(max($g['sides']), $g['opp']);
                } else {
                    $this->assertStringContainsString("opposite the side of length {$g['opp']}.", $prompt);
                }
                $this->assertCount(1, array_keys($g['sides'], $g['opp'], true));
                $m = $this->measure($this->place(['a' => $a, 'b' => $b, 'c' => $c])[0]);
                $this->numeric($p, $m[['A', 'B', 'C'][array_search($g['opp'], $g['sides'], true)]]);
                break;
            case 'classify':
                [$a, $b, $c] = $g['sides'];
                $this->assertStringContainsString("to be $a, $b and $c.", $prompt);
                $found = $this->place(['a' => $a, 'b' => $b, 'c' => $c]);
                $largest = $found === [] ? null : max(array_intersect_key($this->measure($found[0]), ['A' => 1, 'B' => 1, 'C' => 1]));
                $kind = $largest === null ? 'no triangle has these sides' : (abs($largest - 90) < 1e-6 ? 'right' : ($largest < 90 ? 'acute' : 'obtuse'));
                $this->assertContains('acute', $p['choices']);
                $this->assertContains('obtuse', $p['choices']);
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $kind);
                break;
            case 'pgram':
                $this->assertStringContainsString("sides {$g['a']} and {$g['b']}, and one of its angles is {$g['deg']}°. How long is its {$g['which']} diagonal?", $prompt);
                [$vx, $vy] = [$g['b'] * cos($rad($g['deg'])), $g['b'] * sin($rad($g['deg']))];
                $diagonals = [hypot($g['a'] + $vx, $vy), hypot($g['a'] - $vx, $vy)];
                $this->numeric($p, $g['which'] === 'longer' ? max($diagonals) : min($diagonals));
                break;
            case 'lawform':
                // True of a triangle with sides 4, 5 and 6 (placed and measured), which has no two sides or angles alike.
                $m = $this->measure($this->place(['a' => 4, 'b' => 5, 'c' => 6])[0]);
                $this->onlyTheMarkedOne($p, function (string $c) use ($m): bool {
                    $c = preg_replace_callback('/(cos|sin) ([ABC])/', static fn(array $f): string => sprintf('(%.12f)', $f[1] === 'cos' ? cos(deg2rad($m[$f[2]])) : sin(deg2rad($m[$f[2]]))), $c);
                    [$left, $right] = array_map(fn(string $side): ?float => $this->ev(strtr($side, ['a' => '(4)', 'b' => '(5)', 'c' => '(6)'])), explode(' = ', (string)$c));
                    $this->assertNotNull($left, $c);
                    $this->assertNotNull($right, $c);
                    return abs($left - $right) < 1e-8;
                });
                break;
            case 'pgramArea':
                $this->assertStringContainsString($g['a'] === $g['b'] && str_contains($prompt, 'rhombus') ? "sides of length {$g['a']}, and one of its angles is {$g['deg']}°" : "sides {$g['a']} and {$g['b']}, and one of its angles is {$g['deg']}°", $prompt);
                [$u, $v] = [[(float)$g['a'], 0.0], [$g['b'] * cos($rad($g['deg'])), $g['b'] * sin($rad($g['deg']))]];
                $this->numeric($p, abs($u[0] * $v[1] - $u[1] * $v[0]));
                break;
            case 'sideFromArea':
                // The side typed, with the side and the angle given, makes a triangle of that area.
                [[$x, $a], [$Z, $C]] = [$g['side'], $g['angle']];
                $this->assertStringContainsString("The area of △ABC is {$g['area']}, $x = $a and $Z = {$C}°. Find {$g['find']}.", $prompt);
                $this->assertNotContains($g['find'], [$x, strtolower($Z)]);
                $m = $this->measure($this->place([$x => $a, $g['find'] => $p['expect']['value'], $Z => $C])[0]);
                $this->assertEqualsWithDelta($this->num($g['area']), $m['area'], 1e-9, $prompt);
                $this->typedIs($p, $p['expect']['value']);
                break;
            case 'sinFromArea':
                $this->pageSays($g['sides'], $prompt);
                $this->assertStringContainsString("The area of △ABC is {$g['area']},", $prompt);
                $this->assertStringContainsString("Find sin {$g['find']}.", $prompt);
                $this->assertNotContains(strtolower($g['find']), array_keys($g['sides']));
                $m = $this->measure($this->place($g['sides'] + [$g['find'] => rad2deg(asin($p['expect']['value']))])[0]);
                $this->assertEqualsWithDelta((float)$g['area'], $m['area'], 1e-9, $prompt);
                $this->typedIs($p, $p['expect']['value']);
                break;
            case 'anglesFromArea':
                $this->assertStringContainsString("lengths {$g['a']} and {$g['b']}, and its area is {$g['area']}.", $prompt);
                $fit = [];
                for ($deg = 1; $deg < 180; $deg++) {
                    if (abs($this->measure($this->place(['a' => $g['a'], 'b' => $g['b'], 'C' => $deg])[0])['area'] - $this->num($g['area'])) < 1e-9) {
                        $fit[] = $deg;
                    }
                }
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->degreesIn($c) === $fit && (count($fit) === 1) === str_contains($c, 'only'));
                break;
            case 'regular':
                // The corners of the regular polygon on its circle, and the shoelace formula.
                $this->assertStringContainsString(($g['n'] === 3 ? 'an equilateral triangle' : 'a regular hexagon') . " with side {$g['s']}.", $prompt);
                $R = $g['s'] / (2 * sin(M_PI / $g['n']));
                $corner = static fn(int $i): array => [$R * cos(2 * M_PI * $i / $g['n']), $R * sin(2 * M_PI * $i / $g['n'])];
                $this->assertEqualsWithDelta((float)$g['s'], hypot($corner(1)[0] - $corner(0)[0], $corner(1)[1] - $corner(0)[1]), 1e-9);
                $twice = 0.0;
                for ($i = 0; $i < $g['n']; $i++) {
                    $twice += $corner($i)[0] * $corner($i + 1)[1] - $corner($i + 1)[0] * $corner($i)[1];
                }
                $this->numeric($p, abs($twice) / 2);
                break;
            case 'areaScale':
                // Two sides that do give the first area, and then the second triangle measured.
                $this->assertStringContainsString("angle of {$g['d1']}° between them, and its area is {$g['k']}.", $prompt);
                $this->assertStringContainsString("with an angle of {$g['d2']}° between them", $prompt);
                $other = $g['k'] / sin($rad($g['d1']));
                $this->assertEqualsWithDelta((float)$g['k'], $this->measure($this->place(['a' => 2, 'b' => $other, 'C' => $g['d1']])[0])['area'], 1e-9);
                $this->numeric($p, $this->measure($this->place(['a' => 2, 'b' => $other, 'C' => $g['d2']])[0])['area']);
                break;
            case 'circum':
                // An angle of A on a circle stands on an arc of 2A: the chord between two points of the circle 2A apart.
                $chord = hypot(cos(2 * $rad($g['deg'])) - 1, sin(2 * $rad($g['deg'])));
                $this->assertStringContainsString("{$g['deg']}°.", $prompt);
                if ($g['ask'] === 'side') {
                    $this->assertStringContainsString("a circle of radius {$g['R']}.", $prompt);
                    $this->numeric($p, $g['R'] * $chord);
                } else {
                    $this->assertStringContainsString(" = {$g['a']} and", $prompt);
                    $this->assertStringContainsString("Find the {$g['ask']} of the circle", $prompt);
                    $this->numeric($p, ($g['ask'] === 'diameter' ? 2 : 1) * $g['a'] / $chord);
                }
                break;
            case 'ratio':
                [$A, $B, $C] = $g['angles'];
                $this->assertStringContainsString("A = {$A}°, B = {$B}° and C = {$C}°.", $prompt);
                $m = $this->measure($this->place(['A' => $A, 'B' => $B, 'c' => 1])[0]);
                $this->assertEqualsWithDelta((float)$C, $m['C'], 1e-9);
                $this->onlyTheMarkedOne($p, function (string $c) use ($m): bool {
                    $parts = array_map(fn(string $t): float => $this->num($t), explode(' : ', $c));
                    $this->assertCount(3, $parts, $c);
                    return abs($parts[1] / $parts[0] - $m['b'] / $m['a']) < 1e-7 && abs($parts[2] / $parts[0] - $m['c'] / $m['a']) < 1e-7;
                });
                break;
            case 'whichLaw':
                // The Law of Sines needs a side and the angle opposite it (or two angles and any side); the Law of Cosines does the rest.
                $this->pageSays($g['tri'], $prompt);
                $keys = array_map('strval', array_keys($g['tri']));
                $sides = array_values(array_filter($keys, 'ctype_lower'));
                $angles = array_values(array_filter($keys, 'ctype_upper'));
                $this->assertCount(3, $keys);
                $pair = array_intersect($sides, array_map('strtolower', $angles)) !== [];
                $right = count($sides) === 0 ? 4 : (count($sides) === 3 || (count($sides) === 2 && !$pair) ? 1 : 0);
                $this->assertStringContainsString('Sines', $p['choices'][0]);
                $this->assertStringContainsString('Cosines', $p['choices'][1]);
                $this->assertStringContainsString('not enough', $p['choices'][4]);
                $this->assertSame(chr(65 + $right), $p['answer'], $prompt);
                break;
            case 'rangeA':
                $this->pageSays($g['tri'], $prompt);
                $this->assertStringContainsString(['is there no triangle', 'is there exactly one triangle', 'are there two different triangles'][$g['want']], $prompt);
                $b = $this->num($g['tri']['b']);
                $height = $b * sin(isset($g['tri']['A']) ? $rad($g['tri']['A']) : asin($this->num($g['tri']['sinA'])));
                $tries = [$height, $height - 1e-4, $height + 1e-4, $b, $b - 1e-4, $b + 1e-4];
                for ($i = 1; $i <= 120; $i++) {
                    $tries[] = $i * $b / 40 + 0.0123;
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $tries): bool {
                    foreach ($tries as $a) {
                        if ($this->inSet(str_replace('a', 'x', $c), $a) !== (count($this->place($g['tri'] + ['a' => $a])) === $g['want'])) {
                            return false;
                        }
                    }
                    return true;
                });
                break;
            case 'minA':
                // C is b from A along the ray at the angle; the nearest point of the other ray (the x-axis) to it, found by narrowing in.
                $this->assertStringContainsString("A = {$g['deg']}° and b = {$g['b']}.", $prompt);
                [$cx, $cy] = [$g['b'] * cos($rad($g['deg'])), $g['b'] * sin($rad($g['deg']))];
                [$lo, $hi] = [0.0, 2.0 * $g['b']];
                for ($i = 0; $i < 200; $i++) {
                    [$m1, $m2] = [$lo + ($hi - $lo) / 3, $hi - ($hi - $lo) / 3];
                    if (hypot($m1 - $cx, $cy) < hypot($m2 - $cx, $cy)) {
                        $hi = $m2;
                    } else {
                        $lo = $m1;
                    }
                }
                $this->numeric($p, hypot($lo - $cx, $cy), 1e-6);
                break;
            case 'extreme':
                $this->pageSays($g['tri'], $prompt);
                $this->assertStringContainsString("is the " . explode(' ', $g['want'])[0] . '?', $prompt);
                $tri = $g['tri'];
                if (count(array_filter(array_map('strval', array_keys($tri)), 'ctype_upper')) === 2) {
                    $tri['a'] = 1;          // any size will do
                }
                $m = $this->measure($this->place($tri)[0]);
                $among = array_intersect_key($m, str_ends_with($g['want'], 'angle') ? ['A' => 1, 'B' => 1, 'C' => 1] : ['a' => 1, 'b' => 1, 'c' => 1]);
                asort($among);
                $name = in_array(explode(' ', $g['want'])[0], ['largest', 'longest'], true) ? array_key_last($among) : array_key_first($among);
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $name);
                break;
            case 'impossible':
                // Each answer is read back and placed: only the marked one cannot be.
                $this->onlyTheMarkedOne($p, function (string $c): bool {
                    $this->assertSame(3, preg_match_all('/([abcABC]) = (\d+)/u', $c, $m), $c);
                    return $this->place(array_combine($m[1], array_map('intval', $m[2]))) === [];
                });
                break;
            case 'resultant':
                $this->assertStringContainsString("Forces of {$g['f1']} N and {$g['f2']} N", $prompt);
                $this->assertStringContainsString($g['deg'] === 90 ? 'at right angles' : "the angle between them is {$g['deg']}°", $prompt);
                $this->numeric($p, hypot($g['f1'] + $g['f2'] * cos($rad($g['deg'])), $g['f2'] * sin($rad($g['deg']))));
                break;
            case 'legs':
                // A bearing is clockwise from north: east is its sine, north its cosine.
                [$east, $north] = [0.0, 0.0];
                foreach ($g['legs'] as [$far, $bearing]) {
                    $this->assertStringContainsString(sprintf('%d km on a bearing of %03d°', $far, $bearing), $prompt);
                    $east += $far * sin($rad($bearing));
                    $north += $far * cos($rad($bearing));
                }
                $this->numeric($p, hypot($east, $north));
                break;
            case 'disp':
                $this->assertStringContainsString("{$g['e']} km due east and then {$g['n']} km due north", $prompt);
                $this->numeric($p, $g['ask'] === 'dist' ? hypot($g['e'], $g['n']) : tan(atan2($g['n'], $g['e'])));
                break;
            case 'cross':
                $this->assertMatchesRegularExpression("/ {$g['v']} (m\\/s|km\\/h)/", $prompt);
                $this->assertMatchesRegularExpression("/at {$g['c']} (m\\/s|km\\/h)/", $prompt);
                if ($g['ask'] === 'speed') {
                    $this->numeric($p, hypot($g['v'], $g['c']));
                } elseif ($g['ask'] === 'across') {
                    // Its velocity through the water has length v and cancels the current: what is left goes across.
                    $across = $p['expect']['value'];
                    $this->assertStringContainsString('in still water has to go straight across', $prompt);
                    $this->assertEqualsWithDelta((float)$g['v'], hypot($across, -$g['c']), 1e-9, $prompt);
                    $this->numeric($p, $across);
                } else {
                    $this->assertStringContainsString("A river is {$g['w']} m wide.", $prompt);
                    $this->numeric($p, $g['c'] * ($g['w'] / $g['v']));
                }
                break;
            case 'describe':
                $this->assertStringContainsString("maximum value of {$g['max']}, a minimum value of {$g['min']} and a period of {$g['period']}.", $prompt);
                $this->assertStringContainsString(['max' => 'at its maximum', 'min' => 'at its minimum', 'up' => 'on its axis and rising'][$g['at0']], $prompt);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $f = substr($c, 4);
                    [$y0, $y1] = [$this->ev($f, ['x' => 0.0]), $this->ev($f, ['x' => 0.001])];
                    $start = ['max' => abs($y0 - $g['max']) < 1e-9, 'min' => abs($y0 - $g['min']) < 1e-9, 'up' => abs($y0 - ($g['max'] + $g['min']) / 2) < 1e-9 && $y1 > $y0][$g['at0']];
                    return $start && $this->extremes($f, 4000) == [$g['max'], $g['min']] && $this->hasPeriod($f, $this->num($g['period']));
                });
                break;
            case 'maxmin':
                $this->assertStringContainsString('maximum value of ' . $this->n($g['max']) . ' and a minimum value of ' . $this->n($g['min']) . '.', $prompt);
                $this->assertStringContainsString($g['ask'] === 'amplitude' ? 'amplitude' : 'axis', $prompt);
                $v = $p['expect']['value'];
                // The amplitude is as far from the axis to the top as to the bottom; the axis is as far from the top as from the bottom.
                $this->assertEqualsWithDelta($g['max'] - $v, $g['ask'] === 'amplitude' ? $g['min'] + $v : $v - $g['min'], 1e-9, $prompt);
                $this->typedIs($p, $v);
                break;
            case 'same':
                $this->assertStringContainsString("y = {$g['target']}?", $prompt);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->sameExpr(substr($c, 4), $g['target']));
                break;
            default:
                $this->fail('a kind of question with no check: ' . $g['q']);
        }
    }

    // ---- the levels ---------------------------------------------------------------------------------

    public function testTrigonometricCoordinates(): void
    {
        $kinds = $this->each('trig_coordinates', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    public function testTheLawOfCosinesAndTheArea(): void
    {
        $kinds = $this->each('law_of_cosines', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(11, count($kinds), implode(', ', $kinds));
        $kinds = $this->each('triangle_area', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(11, count($kinds), implode(', ', $kinds));
    }

    public function testTheLawOfSinesAndTheAmbiguousCase(): void
    {
        $kinds = $this->each('law_of_sines', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(9, count($kinds), implode(', ', $kinds));
        $kinds = $this->each('ambiguous_case', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }

    public function testSolvingTriangles(): void
    {
        $kinds = $this->each('solving_triangles', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testVectors(): void
    {
        $kinds = $this->each('vectors', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(15, count($kinds), implode(', ', $kinds));
    }

    public function testSinusoidsAndTheirStories(): void
    {
        $kinds = $this->each('sinusoids', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(15, count($kinds), implode(', ', $kinds));
        $kinds = $this->each('sinusoid_problems', fn(array $p) => $this->check($p));
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }
}
