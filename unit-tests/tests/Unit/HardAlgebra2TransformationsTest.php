<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * The transformations unit of "Hard Algebra II" (HardAlgebra2Transformations).
 * The unit works with rules ((x, y) → (−y, x), "x + 3 is 3 to the left");
 * here nothing does: a reflection is made with the formula for the foot of a
 * perpendicular, a rotation with sines and cosines, and a transformed graph
 * y = 2f(x − 3) is made from a real function f and looked at point by point.
 */
final class HardAlgebra2TransformationsTest extends TestCase
{
    use HardAlgebra2Checks;

    private function n($v): string
    {
        return str_replace('-', '−', (string)$v);
    }

    private function pt(array $p): string
    {
        return '(' . $this->n($p[0]) . ', ' . $this->n($p[1]) . ')';
    }

    private function near(array $a, array $b): bool
    {
        return abs($a[0] - $b[0]) < 1e-7 && abs($a[1] - $b[1]) < 1e-7;
    }

    /** Every point written in a text, in the order they come. */
    private function points(string $text): array
    {
        preg_match_all('/\(([^(),→]+), ([^(),→]+)\)/u', $text, $m, PREG_SET_ORDER);
        $out = [];
        foreach ($m as $one) {
            [$x, $y] = [$this->ev($one[1]), $this->ev($one[2])];
            if ($x !== null && $y !== null) {
                $out[] = [$x, $y];
            }
        }
        return $out;
    }

    /** A mirror from its name: ['line', a, b, c] for ax + by = c, or ['point', x, y]. */
    private function mirror(string $name): array
    {
        $fixed = ['the x-axis' => ['line', 0, 1, 0], 'the y-axis' => ['line', 1, 0, 0], 'the line y = x' => ['line', 1, -1, 0], 'the line y = −x' => ['line', 1, 1, 0], 'the origin' => ['point', 0, 0]];
        if (isset($fixed[$name])) {
            return $fixed[$name];
        }
        if (preg_match('/^the line (x|y) = (−?\d+)$/u', $name, $m) === 1) {
            return $m[1] === 'x' ? ['line', 1, 0, (float)$this->ev($m[2])] : ['line', 0, 1, (float)$this->ev($m[2])];
        }
        $this->assertSame(1, preg_match('/^the point (\(.+\))$/u', $name, $m), "what mirror is '$name'?");
        return ['point', ...$this->points($m[1])[0]];
    }

    /** The mirror image of a point: twice the foot of the perpendicular (or twice the center), less the point. */
    private function reflectIn(array $mirror, array $p): array
    {
        if ($mirror[0] === 'point') {
            return [2 * $mirror[1] - $p[0], 2 * $mirror[2] - $p[1]];
        }
        [, $a, $b, $c] = $mirror;
        $t = ($a * $p[0] + $b * $p[1] - $c) / ($a * $a + $b * $b);
        return [$p[0] - 2 * $t * $a, $p[1] - 2 * $t * $b];
    }

    /** A point turned through an angle (counterclockwise when positive) about a center. */
    private function turn(array $p, float $degrees, array $c = [0, 0]): array
    {
        [$cos, $sin] = [cos(deg2rad($degrees)), sin(deg2rad($degrees))];
        [$dx, $dy] = [$p[0] - $c[0], $p[1] - $c[1]];
        return [$c[0] + $dx * $cos - $dy * $sin, $c[1] + $dx * $sin + $dy * $cos];
    }

    /** Only the marked answer is that point. */
    private function pointIs(array $p, array $expected): void
    {
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->points($c)[0], $expected));
    }

    public function testReflections(): void
    {
        $kinds = $this->each('reflections', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (str_starts_with($kind, 'point in') || $kind === 'symmetry gives another point') {
                $this->assertStringContainsString($this->pt($g['P']), $p['prompt']);
                $this->assertMatchesRegularExpression('/(reflected in|with respect to) ' . preg_quote($g['mirror'], '/') . '( and|\.)/u', $p['prompt']);
                $this->pointIs($p, $this->reflectIn($this->mirror($g['mirror']), $g['P']));
            } elseif (str_starts_with($kind, 'find the mirror line')) {
                $this->assertStringContainsString('P' . $this->pt($g['P']) . ' to P′' . $this->pt($g['Q']), $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->reflectIn($this->mirror($c), $g['P']), $g['Q']));
            } elseif ($kind === 'find the center') {
                $this->assertStringContainsString('P' . $this->pt($g['P']) . ' to P′' . $this->pt($g['Q']), $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->reflectIn(['point', ...$this->points($c)[0]], $g['P']), $g['Q']));
            } else {
                $this->assertStringStartsWith('image of a line', $kind);
                $this->assertStringContainsString("The line y = {$g['line']} is reflected in {$g['mirror']}.", $p['prompt']);
                $images = [];
                foreach ([-2.0, 0.5, 3.0] as $x) {
                    $images[] = $this->reflectIn($this->mirror($g['mirror']), [$x, (float)$this->ev($g['line'], ['x' => $x])]);
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($images): bool {
                    $this->assertStringStartsWith('y = ', $c);
                    foreach ($images as [$x, $y]) {
                        if (abs((float)$this->ev(substr($c, 4), ['x' => $x]) - $y) > 1e-7) {
                            return false;
                        }
                    }
                    return true;
                });
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    /** A rule "(x, y) → (x + 3, −y)" done to a point. */
    private function byRule(string $rule, array $p): array
    {
        $this->assertSame(1, preg_match('/→ \((.+), (.+)\)$/u', $rule, $m), $rule);
        return [(float)$this->ev($m[1], ['x' => $p[0], 'y' => $p[1]]), (float)$this->ev($m[2], ['x' => $p[0], 'y' => $p[1]])];
    }

    /** A point dilated about a center. */
    private function dilate(array $p, float $k, array $c): array
    {
        return [$c[0] + $k * ($p[0] - $c[0]), $c[1] + $k * ($p[1] - $c[1])];
    }

    /** The area of a triangle, by the shoelace formula. */
    private function area(array $a, array $b, array $c): float
    {
        return abs(($b[0] - $a[0]) * ($c[1] - $a[1]) - ($c[0] - $a[0]) * ($b[1] - $a[1])) / 2;
    }

    /** Whether a turn of that many degrees takes the regular polygon with n sides onto itself. */
    private function turnsOntoItself(int $n, float $degrees): bool
    {
        $vertices = [];
        for ($i = 0; $i < $n; $i++) {
            $vertices[] = [cos(2 * M_PI * $i / $n + 0.2), sin(2 * M_PI * $i / $n + 0.2)];
        }
        foreach ($vertices as $at => $v) {
            $image = $this->turn($v, $degrees);
            $lands = false;
            foreach ($vertices as $w) {
                $lands = $lands || $this->near($image, $w);
            }
            if (!$lands) {
                return false;
            }
        }
        return true;
    }

    /** The smallest turn that takes a regular polygon with n sides onto itself: from one vertex to the nearest other one (and it does take all of them to vertices). */
    private function smallestTurn(int $n): float
    {
        $smallest = 360.0;
        for ($i = 1; $i < $n; $i++) {
            $angle = rad2deg(atan2(sin(2 * M_PI * $i / $n), cos(2 * M_PI * $i / $n)));
            $smallest = min($smallest, $angle <= 1e-9 ? $angle + 360 : $angle);
        }
        $this->assertTrue($this->turnsOntoItself($n, $smallest));
        $this->assertFalse($this->turnsOntoItself($n, $smallest / 2));
        return $smallest;
    }

    public function testRotationsTranslationsDilations(): void
    {
        $kinds = $this->each('rotations', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            $turnOf = function (array $turn) use ($p): float {
                $this->assertStringContainsString($turn[0] . '°' . ($turn[1] === '' ? '' : ' ' . $turn[1]) . ' about', $p['prompt']);
                return $turn[1] === 'clockwise' ? -$turn[0] : $turn[0];
            };
            if (str_starts_with($kind, 'rotate') || str_starts_with($kind, 'half-turn')) {
                $this->assertStringContainsString('P' . $this->pt($g['P']), $p['prompt']);
                $this->assertStringContainsString($g['center'] === [0, 0] ? 'about the origin' : 'about the point ' . $this->pt($g['center']), $p['prompt']);
                $this->pointIs($p, $this->turn($g['P'], $turnOf($g['turn']), $g['center']));
            } elseif ($kind === 'the rule of a rotation') {
                $degrees = $turnOf($g['turn']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->byRule($c, [2, 5]), $this->turn([2, 5], $degrees)) && $this->near($this->byRule($c, [-3, 1]), $this->turn([-3, 1], $degrees)));
            } elseif ($kind === 'translation: the image of another point') {
                $this->assertStringContainsString('A' . $this->pt($g['A']) . ' to A′' . $this->pt($g['A2']) . '. What is the image of B' . $this->pt($g['B']), $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [[$x, $y]] = $this->points($c);
                    return $this->near([$x - $g['B'][0], $y - $g['B'][1]], [$g['A2'][0] - $g['A'][0], $g['A2'][1] - $g['A'][1]]);
                });
            } elseif ($kind === 'translation: which point goes there') {
                $rule = "(x, y) → ({$g['rule'][0]}, {$g['rule'][1]})";
                $this->assertStringContainsString("$rule take to " . $this->pt($g['Q']), $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->byRule($rule, $this->points($c)[0]), $g['Q']));
            } elseif ($kind === 'translation: its rule') {
                $this->assertStringContainsString('A' . $this->pt($g['A']) . ' to A′' . $this->pt($g['A2']), $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->byRule($c, $g['A']), $g['A2']) && $this->near($this->byRule($c, [0, 0]), [$g['A2'][0] - $g['A'][0], $g['A2'][1] - $g['A'][1]]));
            } elseif (str_starts_with($kind, 'dilation about')) {
                $this->assertStringContainsString('P' . $this->pt($g['P']), $p['prompt']);
                $this->assertStringContainsString('center ' . ($g['center'] === [0, 0] ? 'the origin' : $this->pt($g['center'])) . ' and scale factor ', $p['prompt']);
                $this->assertSame(1, preg_match('/scale factor (\S+)\?$/u', $p['prompt'], $m));
                $k = (float)$this->ev($m[1]);
                $this->assertEqualsWithDelta($g['k'][0] / $g['k'][1], $k, 1e-12);
                // The image is on the line through the center and P, |k| times as far, and on the other side when k < 0.
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $k): bool {
                    [$image] = $this->points($c);
                    [$dx, $dy, $ex, $ey] = [$g['P'][0] - $g['center'][0], $g['P'][1] - $g['center'][1], $image[0] - $g['center'][0], $image[1] - $g['center'][1]];
                    return abs($dx * $ey - $dy * $ex) < 1e-9 && abs(hypot($ex, $ey) - abs($k) * hypot($dx, $dy)) < 1e-9 && ($dx * $ex + $dy * $ey) * $k > 0;
                });
            } elseif ($kind === 'find the scale factor') {
                $this->assertStringContainsString('P' . $this->pt($g['P']) . ' to P′' . $this->pt($g['Q']), $p['prompt']);
                $this->assertStringContainsString('center ' . ($g['center'] === [0, 0] ? 'the origin' : $this->pt($g['center'])) . ' takes', $p['prompt']);
                $this->assertTrue($this->near($this->dilate($g['P'], $p['expect']['value'], $g['center']), $g['Q']), $p['prompt']);
                $this->typedIs($p, ($g['Q'][0] - $g['center'][0]) / ($g['P'][0] - $g['center'][0]));
            } elseif ($kind === 'area after a dilation') {
                $k = $g['k'][0] / $g['k'][1];
                $this->assertStringContainsString("area {$g['area']} is dilated with scale factor " . $this->n($g['k'][1] === 1 ? $g['k'][0] : "{$g['k'][0]}/{$g['k'][1]}") . '.', $p['prompt']);
                $corners = [[1, 1], [1 + $g['area'], 1], [1, 3]];
                $this->assertEqualsWithDelta($g['area'], $this->area(...$corners), 1e-12);
                $this->typedIs($p, $this->area(...array_map(fn(array $c): array => $this->dilate($c, $k, [-2, 5]), $corners)));
            } elseif ($kind === 'length after a dilation') {
                $k = $g['k'][0] / $g['k'][1];
                $this->assertStringContainsString("{$g['length']} units long is dilated with scale factor " . $this->n($g['k'][1] === 1 ? $g['k'][0] : "{$g['k'][0]}/{$g['k'][1]}") . '.', $p['prompt']);
                [$a, $b] = [$this->dilate([1, 1], $k, [-2, 5]), $this->dilate([1 + $g['length'], 1], $k, [-2, 5])];
                $this->typedIs($p, hypot($b[0] - $a[0], $b[1] - $a[1]));
            } elseif ($kind === 'scale factor from the areas') {
                $this->assertStringContainsString("area {$g['areas'][0]} to a figure with area {$g['areas'][1]}.", $p['prompt']);
                $corners = [[1, 1], [1 + $g['areas'][0], 1], [1, 3]];
                $found = [];
                for ($k = 1; $k <= 30; $k++) {
                    if (abs($this->area(...array_map(fn(array $c): array => $this->dilate($c, $k, [-2, 5]), $corners)) - $g['areas'][1]) < 1e-9) {
                        $found[] = $k;
                    }
                }
                $this->assertCount(1, $found);
                $this->typedIs($p, (float)$found[0]);
            } elseif ($kind === 'smallest rotation of a regular polygon') {
                $this->assertStringContainsString("with {$g['sides']} sides", $p['prompt']);
                $this->typedIs($p, $this->smallestTurn($g['sides']), 1e-7);
            } elseif ($kind === 'sides from the smallest rotation') {
                $this->assertStringContainsString("is {$g['angle']}°.", $p['prompt']);
                $found = [];
                for ($n = 3; $n <= 72; $n++) {
                    // the turn takes it onto itself, and no smaller turn does
                    if ($this->turnsOntoItself($n, $g['angle']) && abs($this->smallestTurn($n) - $g['angle']) < 1e-7) {
                        $found[] = $n;
                    }
                }
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, (float)$found[0]);
            } else {
                $this->assertSame('point symmetry of a regular polygon', $kind);
                $this->onlyTheMarkedOne($p, function (string $c): bool {
                    $this->assertSame(1, preg_match('/with (\d+) sides$/', $c, $m));
                    return $this->turnsOntoItself((int)$m[1], 180);
                });
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }

    /** A step of 'steps' done to a point. */
    private function apply(array $step, array $p): array
    {
        return match ($step[0]) {
            'reflect' => $this->reflectIn(['line', $step[1], $step[2], $step[3]], $p),
            'translate' => [$p[0] + $step[1], $p[1] + $step[2]],
            'rotate' => $this->turn($p, $step[1], [$step[2], $step[3]]),
            'dilate' => $this->dilate($p, $step[1], [$step[2], $step[3]]),
        };
    }

    /** The words by which a step must be on the page. */
    private function token(array $step): string
    {
        if ($step[0] === 'reflect') {
            [, $a, $b, $c] = $step;
            if ($a !== 0 && $b !== 0) {
                return $b === -1 ? 'the line y = x' : 'the line y = −x';
            }
            return $c === 0 ? ($a === 0 ? 'the x-axis' : 'the y-axis') : 'the line ' . ($a === 0 ? 'y' : 'x') . ' = ' . $this->n($c);
        }
        return match ($step[0]) {
            'translate' => 'by ' . $this->pt([$step[1], $step[2]]),
            'rotate' => [90 => '90° counterclockwise', 180 => '180°', 270 => '90° clockwise'][$step[1]] . ' about the origin',
            'dilate' => 'factor of ' . $this->n($step[1]) . ' with center the origin',
        };
    }

    /** Where a step is named on the page (−1 if nowhere), from $from on. */
    private function where(array $step, string $prompt, int $from = 0): int
    {
        return preg_match('/' . preg_quote($this->token($step), '/') . '(?!\d)/u', $prompt, $m, PREG_OFFSET_CAPTURE, $from) === 1 ? $m[0][1] : -1;
    }

    /** A single transformation from its name, as something done to a point; null when it is not one this test knows. */
    private function single(string $name): ?callable
    {
        $center = fn(string $text): array => $text === 'the origin' ? [0, 0] : $this->points($text)[0];
        if (str_contains($name, ' followed by ')) {
            return null;
        }
        if ($name === 'the identity: no point moves') {
            return static fn(array $p): array => $p;
        }
        if (preg_match('/^a translation (\d+) units? (to the right|to the left|up|down)$/', $name, $m) === 1) {
            $v = ['to the right' => [1, 0], 'to the left' => [-1, 0], 'up' => [0, 1], 'down' => [0, -1]][$m[2]];
            return static fn(array $p): array => [$p[0] + $m[1] * $v[0], $p[1] + $m[1] * $v[1]];
        }
        if (preg_match('/^a translation by (\(.+\))$/u', $name, $m) === 1) {
            [$v] = $this->points($m[1]);
            return static fn(array $p): array => [$p[0] + $v[0], $p[1] + $v[1]];
        }
        if (preg_match('/^a reflection in (.+)$/u', $name, $m) === 1) {
            return fn(array $p): array => $this->reflectIn($this->mirror($m[1]), $p);
        }
        if (preg_match('/^a half-turn about (the origin|the point \(.+\))$/u', $name, $m) === 1) {
            return fn(array $p): array => $this->turn($p, 180, $center($m[1]));
        }
        if (preg_match('/^a rotation of (\d+)° (counterclockwise|clockwise) about (the origin|the point \(.+\))$/u', $name, $m) === 1) {
            return fn(array $p): array => $this->turn($p, $m[2] === 'clockwise' ? -(float)$m[1] : (float)$m[1], $center($m[3]));
        }
        return null;
    }

    public function testCompositionsAndIsometries(): void
    {
        $samples = [[2, 5], [-3, 1], [4, -7], [0, 0]];
        $kinds = $this->each('compositions', function (array $p) use ($samples): void {
            $g = $p['given'];
            $kind = $p['kind'];
            $both = fn(array $steps, array $from): array => $this->apply($steps[1], $this->apply($steps[0], $from));
            if (isset($g['P'])) {
                // The image of a point under two steps, which are on the page in the order they are done.
                $this->assertStringContainsString('P' . $this->pt($g['P']), $p['prompt']);
                [$first, $second] = [$this->where($g['steps'][0], $p['prompt']), $this->where($g['steps'][1], $p['prompt'])];
                $this->assertNotSame(-1, $first, $p['prompt']);
                $this->assertNotSame(-1, $second, $p['prompt']);
                if ($kind === 'composition notation') {
                    // "F is … and G is …"; (G ∘ F) does F first.
                    $this->assertSame($g['notation'] === 'G ∘ F' ? [$g['F'], $g['G']] : [$g['G'], $g['F']], $g['steps']);
                    $this->assertStringContainsString("what is ({$g['notation']})(P)?", $p['prompt']);
                    $this->assertSame(1, preg_match('/^F is (.+) and G is (.+)\. For P/u', $p['prompt'], $m));
                    $this->assertStringContainsString($this->token($g['F']), $m[1]);
                    $this->assertStringContainsString($this->token($g['G']), $m[2]);
                } elseif (!isset($g['glide'])) {
                    $this->assertNotSame(-1, $this->where($g['steps'][1], $p['prompt'], $first + 1), 'the second step is named after the first: ' . $p['prompt']);
                } else {
                    $this->assertTrue($this->near($both($g['steps'], $g['P']), $both(array_reverse($g['steps']), $g['P'])), 'the two parts of a glide reflection commute');
                }
                $this->pointIs($p, $both($g['steps'], $g['P']));
            } elseif (str_contains($kind, 'the single transformation')) {
                $first = $this->where($g['steps'][0], $p['prompt']);
                $this->assertNotSame(-1, $first);
                $this->assertNotSame(-1, $this->where($g['steps'][1], $p['prompt'], $first + 1), $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $both, $samples): bool {
                    $move = $this->single($c);
                    $this->assertNotNull($move, "what is '$c'?");
                    foreach ($samples as $s) {
                        if (!$this->near($move($s), $both($g['steps'], $s))) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif ($kind === 'two parallel mirrors: find the second line') {
                $this->assertNotSame(-1, $this->where($g['first'], $p['prompt']));
                [$dx, $dy] = $g['shift'];
                $this->assertStringContainsString('moves every point ' . abs($dx + $dy) . ' units ' . ($dx > 0 ? 'to the right' : ($dx < 0 ? 'to the left' : ($dy > 0 ? 'up' : 'down'))) . '.', $p['prompt']);
                $this->assertStringContainsString('the line ' . ($dy === 0 ? 'x' : 'y') . ' = k', $p['prompt']);
                $found = [];
                for ($k = -40; $k <= 40; $k++) {
                    $second = ['reflect', $g['first'][1], $g['first'][2], $k];
                    $fits = true;
                    foreach ($samples as $s) {
                        $fits = $fits && $this->near($both([$g['first'], $second], $s), [$s[0] + $dx, $s[1] + $dy]);
                    }
                    if ($fits) {
                        $found[] = $k;
                    }
                }
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, (float)$found[0]);
            } else {
                // Direct, opposite or no isometry: by what the six numbers do to a triangle.
                $this->assertStringStartsWith('which is: ', $kind);
                $this->assertStringContainsString(['direct' => 'a DIRECT isometry', 'opposite' => 'an OPPOSITE isometry', 'none' => 'NOT an isometry'][$g['want']], $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [$a, $b, $cc, $d, $e, $f] = $g['moves'][$c];
                    $map = static fn(array $q): array => [$a * $q[0] + $b * $q[1] + $e, $cc * $q[0] + $d * $q[1] + $f];
                    $triangle = [[0, 0], [3, 0], [1, 2]];
                    $image = array_map($map, $triangle);
                    $same = true;
                    foreach ([[0, 1], [1, 2], [0, 2]] as [$i, $j]) {
                        $same = $same && abs(hypot($triangle[$i][0] - $triangle[$j][0], $triangle[$i][1] - $triangle[$j][1]) - hypot($image[$i][0] - $image[$j][0], $image[$i][1] - $image[$j][1])) < 1e-9;
                    }
                    $signed = static fn(array $t): float => ($t[1][0] - $t[0][0]) * ($t[2][1] - $t[0][1]) - ($t[2][0] - $t[0][0]) * ($t[1][1] - $t[0][1]);
                    return (!$same ? 'none' : ($signed($triangle) * $signed($image) > 0 ? 'direct' : 'opposite')) === $g['want'];
                });
                // and what each is called says the same as its six numbers, for those this test can read
                foreach ($g['moves'] as $name => [$a, $b, $cc, $d, $e, $f]) {
                    $move = $this->single($name);
                    if ($move !== null) {
                        $this->assertTrue($this->near($move([2, 5]), [$a * 2 + $b * 5 + $e, $cc * 2 + $d * 5 + $f]), $name);
                    }
                }
            }
        });
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }

    /**
     * The function written "f(x + 3) − 2", "−2f(x)", "f(|x|)", "|f(x)|", "(1/2)f(x)", "f(x/2)", "2(f(x) + 3)", made from f:
     * what it is at x, or null where it has no value.
     */
    private function gOf(string $form, callable $f): callable
    {
        $number = fn(string $s): float => $s === '' ? 1.0 : ($s === '−' ? -1.0 : (float)$this->ev($s));
        $signed = static fn(array $m, int $at): float => isset($m[$at + 1]) && $m[$at + 1] !== '' ? ($m[$at] === '−' ? -1 : 1) * (float)$m[$at + 1] : 0.0;
        if (preg_match('/^(−?\d*)\(f\(x\)(?: ([+−]) (\d+))?\)$/u', $form, $m) === 1) {
            [$a, $c] = [$number($m[1]), $signed($m, 2)];
            return static fn(float $x): ?float => ($v = $f($x)) === null ? null : $a * ($v + $c);
        }
        if ($form === '|f(x)|') {
            return static fn(float $x): ?float => ($v = $f($x)) === null ? null : abs($v);
        }
        $this->assertSame(1, preg_match('/^(−?(?:\d+|\(\d+\/\d+\))?)f\((.+?)\)(?: ([+−]) (\d+))?$/u', $form, $m), "cannot read '$form'");
        [$a, $c] = [$number($m[1]), $signed($m, 3)];
        // what is inside the brackets is px + q, or p|x| + q
        $q = (float)$this->ev($m[2], ['x' => 0.0]);
        [$right, $left] = [(float)$this->ev($m[2], ['x' => 1.0]) - $q, (float)$this->ev($m[2], ['x' => -1.0]) - $q];
        $this->assertTrue(abs(abs($right) - abs($left)) < 1e-12 && $right != 0.0, $form);
        $inner = $right === $left ? static fn(float $x): float => $right * abs($x) + $q : static fn(float $x): float => $right * $x + $q;
        return static fn(float $x): ?float => ($v = $f($inner($x))) === null ? null : $a * $v + $c;
    }

    /** A function through (a, b) that takes no value twice and has no symmetry. */
    private function through(array $at): callable
    {
        return static fn(float $x): float => 0.731 * ($x - $at[0]) ** 3 + 0.377 * ($x - $at[0]) + $at[1];
    }

    /** Whether "y = expr" is the function g, wherever either has a value, at many points. */
    private function isFunction(string $equation, callable $g): bool
    {
        $this->assertStringStartsWith('y = ', $equation);
        $compared = 0;
        foreach ([-33.3, -20.3, -12.7, -7.31, -2.83, -0.37, 0.59, 1.73, 3.19, 6.47, 11.3, 15.2, 20.3, 27.9, 40.1] as $x) {
            [$a, $b] = [$g($x), $this->ev(substr($equation, 4), ['x' => $x])];
            if ($a === null || $b === null) {
                if ($a !== $b) {
                    return false;
                }
                continue;
            }
            if (abs($a - $b) > 1e-7 * max(1.0, abs($a))) {
                return false;
            }
            $compared++;
        }
        $this->assertGreaterThanOrEqual(3, $compared, $equation);
        return true;
    }

    /** "3 units right and 2 units down" as [3, −2]. */
    private function moved(string $words): array
    {
        $this->assertSame(1, preg_match('/^\d+ units? (right|left|up|down)( and \d+ units? (up|down))?$/', $words), $words);
        preg_match_all('/(\d+) units? (right|left|up|down)/', $words, $m, PREG_SET_ORDER);
        [$h, $k] = [0, 0];
        foreach ($m as [, $n, $way]) {
            $h += ['right' => 1, 'left' => -1, 'up' => 0, 'down' => 0][$way] * (int)$n;
            $k += ['right' => 0, 'left' => 0, 'up' => 1, 'down' => -1][$way] * (int)$n;
        }
        return [$h, $k];
    }

    private function parent(string $key): array
    {
        return ['sq' => ['x²', static fn(float $x): ?float => $x * $x], 'abs' => ['|x|', static fn(float $x): ?float => abs($x)], 'sqrt' => ['√x', static fn(float $x): ?float => $x < 0 ? null : sqrt($x)],
                'rec' => ['1/x', static fn(float $x): ?float => $x == 0.0 ? null : 1 / $x], 'cube' => ['x³', static fn(float $x): ?float => $x ** 3]][$key];
    }

    /** The domain or the range of y = form, for an f with that domain and that range: f is taken to be the straight line from one corner to the other. */
    private function checkDomainOrRange(array $p): void
    {
        $g = $p['given'];
        [[$d1, $d2], [$lo, $hi]] = [$g['domain'], $g['range']];
        $this->assertStringContainsString('domain ' . $this->n($d1) . ' ≤ x ≤ ' . $this->n($d2) . ' and range ' . $this->n($lo) . ' ≤ y ≤ ' . $this->n($hi) . ". What is the {$g['which']} of\ny = {$g['form']}?", $p['prompt']);
        $h = $this->gOf($g['form'], static fn(float $x): ?float => $x < $d1 - 1e-9 || $x > $d2 + 1e-9 ? null : $lo + ($hi - $lo) * ($x - $d1) / ($d2 - $d1));
        if ($g['which'] === 'domain') {
            $this->setIs($p, static fn(float $x): bool => $h($x) !== null, $this->grid(range(-50, 50), 50), 'x');
            return;
        }
        [$min, $max] = [INF, -INF];
        for ($i = -50 * 512; $i <= 50 * 512; $i++) {
            $v = $h($i / 512);
            if ($v !== null) {
                [$min, $max] = [min($min, $v), max($max, $v)];
            }
        }
        $grid = [];
        for ($i = -260; $i <= 260; $i++) {
            array_push($grid, $i / 4, $i / 4 - 0.06, $i / 4 + 0.06);
        }
        $this->setIs($p, static fn(float $y): bool => $y >= $min - 0.03 && $y <= $max + 0.03, $grid, 'y');
    }

    public function testShiftingGraphs(): void
    {
        $kinds = $this->each('graph_shifts', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (isset($g['form'])) {
                $this->assertStringContainsString("= {$g['form']}", $p['prompt']);
            }
            if (isset($g['func'])) {
                $this->assertStringContainsString("y = {$g['func']}", $p['prompt']);
                $func = fn(float $x): ?float => $this->ev($g['func'], ['x' => $x]);
            }
            if ($kind === 'image of a point') {
                $this->assertStringContainsString('The point ' . $this->pt($g['P']) . ' is on', $p['prompt']);
                $h = $this->gOf($g['form'], $this->through($g['P']));
                $this->onlyTheMarkedOne($p, function (string $c) use ($h): bool {
                    [[$x, $y]] = $this->points($c);
                    return abs($h($x) - $y) < 1e-7;
                });
            } elseif (str_starts_with($kind, 'vertex of')) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($func): bool {
                    [[$x, $y]] = $this->points($c);
                    if (abs($func($x) - $y) > 1e-9) {
                        return false;
                    }
                    // everywhere else the graph is above it, or everywhere else below
                    $sides = [];
                    for ($i = -160; $i <= 160; $i++) {
                        if (abs($i / 4 - $x) > 1e-9) {
                            $sides[$func($i / 4) > $y ? 'above' : 'below'] = true;
                        }
                    }
                    return count($sides) === 1;
                });
            } elseif (str_starts_with($kind, 'starting point of')) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($func): bool {
                    [[$x, $y]] = $this->points($c);
                    return $func($x) !== null && abs($func($x) - $y) < 1e-9 && $func($x - 0.01) === null && $func($x + 0.01) !== null;
                });
            } elseif ($kind === 'asymptotes of a shifted 1/x') {
                $this->onlyTheMarkedOne($p, function (string $c) use ($func): bool {
                    $this->assertSame(1, preg_match('/^x = (−?\d+) and y = (−?\d+)$/u', $c, $m), $c);
                    [$x, $y] = [(float)$this->ev($m[1]), (float)$this->ev($m[2])];
                    return $func($x) === null && abs($func(1e8) - $y) < 1e-6 && abs($func(-1e8) - $y) < 1e-6 && abs($func($x + 1e-6)) > 1e5;
                });
            } elseif ($kind === 'equation after a described shift') {
                [$name, $parent] = $this->parent($g['parent']);
                $this->assertStringContainsString("The graph of y = $name is moved {$g['moved']}.", $p['prompt']);
                [$h, $k] = $this->moved($g['moved']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isFunction($c, static fn(float $x): ?float => ($v = $parent($x - $h)) === null ? null : $v + $k));
            } elseif ($kind === 'describe the shift') {
                [$name, $parent] = $this->parent($g['parent']);
                $this->assertStringContainsString("is the graph of y = $name moved:", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $parent): bool {
                    [$h, $k] = $this->moved($c);
                    return $this->isFunction('y = ' . $g['func'], static fn(float $x): ?float => ($v = $parent($x - $h)) === null ? null : $v + $k);
                });
            } elseif ($kind === 'shift a parabola in standard form') {
                $this->assertStringContainsString("is moved {$g['moved']}.", $p['prompt']);
                [$h, $k] = $this->moved($g['moved']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isFunction($c, static fn(float $x): ?float => $func($x - $h) + $k));
            } elseif ($kind === 'domain after a shift' || $kind === 'range after a shift') {
                $this->checkDomainOrRange($p);
            } elseif (str_starts_with($kind, 'domain of a shifted root')) {
                $this->assertStringContainsString('the domain of', $p['prompt']);
                $this->setIs($p, static fn(float $x): bool => $func($x) !== null, $this->grid($g['special']), 'x');
            } elseif (str_starts_with($kind, 'range of a shifted root')) {
                $this->assertStringContainsString('the range of', $p['prompt']);
                [$min, $max] = [INF, -INF];
                for ($i = -120; $i <= 20000; $i += $i < 120 ? 1 : 40) {
                    $v = $func($i / 4);
                    if ($v !== null) {
                        [$min, $max] = [min($min, $v), max($max, $v)];
                    }
                }
                $this->setIs($p, static fn(float $y): bool => $y >= $min - 1e-9 && $y <= $max + 1e-9, $this->grid($g['special']), 'y');
            } elseif ($kind === 'a value of the shifted function') {
                $this->assertStringContainsString('f(' . $this->n($g['P'][0]) . ') = ' . $this->n($g['P'][1]) . ' and', $p['prompt']);
                $this->assertStringContainsString('What is g(' . $this->n($g['at']) . ')?', $p['prompt']);
                $this->typedIs($p, $this->gOf($g['form'], $this->through($g['P']))($g['at']), 1e-7);
            } elseif ($kind === 'zero after a horizontal shift') {
                $this->assertStringContainsString('only at x = ' . $this->n($g['zero']) . '.', $p['prompt']);
                $h = $this->gOf($g['form'], $this->through([$g['zero'], 0]));
                $found = array_values(array_filter(range(-60, 60), static fn(int $x): bool => abs($h($x)) < 1e-9));
                $this->assertCount(1, $found);
                $this->typedIs($p, (float)$found[0]);
            } else {
                $this->assertSame('from one shifted graph to another', $kind);
                $this->assertStringContainsString("y = {$g['from']}\nmoved to get the graph of\ny = {$g['to']}?", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [$h, $k] = $this->moved($c);
                    return $this->isFunction('y = ' . $g['to'], fn(float $x): ?float => ($v = $this->ev($g['from'], ['x' => $x - $h])) === null ? null : $v + $k);
                });
            }
        });
        $this->assertGreaterThanOrEqual(15, count($kinds), implode(', ', $kinds));
    }

    /** A step done to a whole graph, as what it makes of the function: the point of view of the equation. */
    private function stepOnFunction(array $step, callable $f): callable
    {
        $n = $step[1] ?? 0;
        return match ($step[0]) {
            'reflect_x' => static fn(float $x): ?float => ($v = $f($x)) === null ? null : -$v,
            'reflect_y' => static fn(float $x): ?float => $f(-$x),
            'vstretch' => static fn(float $x): ?float => ($v = $f($x)) === null ? null : $n * $v,
            'up' => static fn(float $x): ?float => ($v = $f($x)) === null ? null : $v + $n,
            'right' => static fn(float $x): ?float => $f($x - $n),
        };
    }

    /** The same step, as what it does to a point: the point of view of the picture. */
    private function stepOnPoint(array $step, array $p): array
    {
        $n = $step[1] ?? 0;
        return match ($step[0]) {
            'reflect_x' => $this->reflectIn(['line', 0, 1, 0], $p),
            'reflect_y' => $this->reflectIn(['line', 1, 0, 0], $p),
            'vstretch' => [$p[0], $n * $p[1]],
            'up' => [$p[0], $p[1] + $n],
            'right' => [$p[0] + $n, $p[1]],
        };
    }

    /** The steps are on the page, in their order. */
    private function stepsShown(array $p, array $steps): void
    {
        $from = 0;
        foreach ($steps as $step) {
            $n = abs($step[1] ?? 0);
            $words = match ($step[0]) {
                'reflect_x' => 'reflected in the x-axis',
                'reflect_y' => 'reflected in the y-axis',
                'vstretch' => "stretched vertically by a factor of $n",
                'up' => 'moved ' . ($step[1] > 0 ? 'up' : 'down') . " $n unit",
                'right' => 'moved ' . ($step[1] > 0 ? 'right' : 'left') . " $n unit",
            };
            $at = strpos($p['prompt'], $words, $from);
            $this->assertNotFalse($at, "$words: " . $p['prompt']);
            $from = $at + 1;
        }
    }

    public function testReflectingAndStretchingGraphs(): void
    {
        $kinds = $this->each('graph_reflect_stretch', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (isset($g['form'])) {
                $this->assertStringContainsString("y = {$g['form']}", $p['prompt']);
            }
            if (str_starts_with($kind, 'a point')) {
                $this->assertStringContainsString('The point ' . $this->pt($g['P']) . ' is on', $p['prompt']);
                $h = $this->gOf($g['form'], $this->through($g['P']));
                $this->onlyTheMarkedOne($p, function (string $c) use ($h): bool {
                    [[$x, $y]] = $this->points($c);
                    return abs($h($x) - $y) < 1e-7;
                });
            } elseif (str_starts_with($kind, 'zeros')) {
                [$z1, $z2] = $g['zeros'];
                $this->assertStringContainsString('The zeros of f are ' . $this->n($z1) . ' and ' . $this->n($z2) . ',', $p['prompt']);
                $h = $this->gOf($g['form'], static fn(float $x): float => ($x - $z1) * ($x - $z2));
                $found = [];
                for ($i = -400; $i <= 400; $i++) {
                    if (abs($h($i / 4)) < 1e-9) {
                        $found[] = (float)($i / 4);
                    }
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($found): bool {
                    $this->assertSame(1, preg_match('/^(−?\d+) and (−?\d+)$/u', $c, $m), $c);
                    return [(float)$this->ev($m[1]), (float)$this->ev($m[2])] === $found;
                });
            } elseif ($kind === 'y-intercept') {
                $this->assertStringContainsString('crosses the y-axis at ' . $this->pt([0, $g['intercept']]) . '.', $p['prompt']);
                $this->typedIs($p, $this->gOf($g['form'], $this->through([0, $g['intercept']]))(0.0), 1e-7);
            } elseif (str_starts_with($kind, 'range:') || str_starts_with($kind, 'domain:')) {
                $this->checkDomainOrRange($p);
            } elseif (str_starts_with($kind, 'which transformation')) {
                $this->assertStringContainsString("y = {$g['from']}\nto the graph of\ny = {$g['to']}?", $p['prompt']);
                $f = fn(float $x): ?float => $this->ev($g['from'], ['x' => $x]);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $f): bool {
                    if ($c === 'a reflection in the x-axis' || $c === 'a reflection in the y-axis') {
                        $h = $this->stepOnFunction([str_contains($c, 'x-axis') ? 'reflect_x' : 'reflect_y'], $f);
                    } else {
                        $this->assertSame(1, preg_match('/^a (vertical|horizontal) (stretch|shrink): every point (\d+ times|1\/\d+) as far from the (x|y)-axis$/', $c, $m), $c);
                        $this->assertSame($m[1] === 'vertical' ? 'x' : 'y', $m[4]);
                        $factor = (float)$this->ev(str_replace(' times', '', $m[3]));
                        $this->assertSame($factor > 1 ? 'stretch' : 'shrink', $m[2]);
                        // every point that many times as far from the axis: the point (x, y) goes to (x, ky), or to (kx, y)
                        $h = $m[1] === 'vertical' ? static fn(float $x): ?float => $factor * $f($x) : static fn(float $x): ?float => $f($x / $factor);
                    }
                    return $this->isFunction('y = ' . $g['to'], $h);
                });
            } elseif ($kind === 'two steps: where a point goes') {
                $this->assertStringContainsString('Where does its point ' . $this->pt($g['P']) . ' go?', $p['prompt']);
                $this->stepsShown($p, $g['graph steps']);
                // the equation's point of view: the new function has the right value there (and f takes no value twice)
                $h = $this->through($g['P']);
                foreach ($g['graph steps'] as $step) {
                    $h = $this->stepOnFunction($step, $h);
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($h): bool {
                    [[$x, $y]] = $this->points($c);
                    return abs($h($x) - $y) < 1e-7;
                });
            } elseif (str_contains($kind, 'the new equation')) {
                $this->assertStringContainsString("The graph of y = {$g['func']} is ", $p['prompt']);
                $this->stepsShown($p, $g['graph steps']);
                // the picture's point of view: move points of the old graph, and see that they fit the new equation
                $moved = [];
                foreach ([-6.5, -3.1, -1.4, 0.0, 0.8, 2.3, 4.9, 7.7] as $x) {
                    $y = $this->ev($g['func'], ['x' => $x]);
                    if ($y !== null) {
                        $moved[] = array_reduce($g['graph steps'], fn(array $at, array $step): array => $this->stepOnPoint($step, $at), [$x, $y]);
                    }
                }
                $this->assertGreaterThanOrEqual(4, count($moved));
                $this->onlyTheMarkedOne($p, function (string $c) use ($moved): bool {
                    foreach ($moved as [$x, $y]) {
                        $v = $this->ev(substr($c, 4), ['x' => $x]);
                        if ($v === null || abs($v - $y) > 1e-7) {
                            return false;
                        }
                    }
                    return true;
                });
            } else {
                $this->assertMatchesRegularExpression('/^(the|where the) (greatest|least) value/', $kind);
                $this->assertStringContainsString("The greatest value of f(x) is {$g['top']}, and f reaches it only at x = " . $this->n($g['at']) . '.', $p['prompt']);
                $this->assertStringContainsString($g['ask'] === 'value' ? "What is the {$g['extreme']} value of" : 'At what value of x does', $p['prompt']);
                $this->assertStringContainsString("{$g['extreme']} value", $p['prompt']);
                $h = $this->gOf($g['form'], static fn(float $x): float => $g['top'] - ($x - $g['at']) ** 2);
                [$best, $where, $ties] = [null, null, 0];
                for ($i = -800; $i <= 800; $i++) {
                    $v = $h($i / 8);
                    $better = $best === null || ($g['extreme'] === 'greatest' ? $v > $best + 1e-12 : $v < $best - 1e-12);
                    $ties = $better ? 1 : ($ties + (abs($v - $best) < 1e-12 ? 1 : 0));
                    if ($better) {
                        [$best, $where] = [$v, $i / 8];
                    }
                }
                $this->assertSame(1, $ties, $p['prompt']);
                $this->typedIs($p, $g['ask'] === 'value' ? $best : $where);
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }
}
