<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * The conic sections unit of "Hard Algebra II" (HardAlgebra2Conics). Nothing
 * here knows the rules the unit teaches: a conic is told from what its
 * equation comes to at a few points, and every center, radius, intercept,
 * vertex, asymptote, domain and range is found by putting points into the
 * equation that is on the page.
 */
final class HardAlgebra2ConicsTest extends TestCase
{
    use HardAlgebra2Checks;

    private const NAMES = ['circle' => 'a circle', 'ellipse' => 'an ellipse that is not a circle', 'hyperbola' => 'a hyperbola', 'parabola' => 'a parabola',
                           'point' => 'a single point', 'none' => 'nothing: no point fits it', 'lines' => 'two lines that cross'];

    /** Left side minus right side at (x, y); null where a side has no value. */
    private function f(array $eq, float $x, float $y): ?float
    {
        [$l, $r] = [$this->ev($eq[0], ['x' => $x, 'y' => $y]), $this->ev($eq[1], ['x' => $x, 'y' => $y])];
        return $l === null || $r === null ? null : $l - $r;
    }

    private function on(array $eq, float $x, float $y): bool
    {
        $v = $this->f($eq, $x, $y);
        return $v !== null && abs($v) < 1e-7 * max(1.0, $x * $x + $y * $y);
    }

    /** "left = right" as [left, right]. */
    private function eq(string $text): array
    {
        $parts = explode(' = ', $text);
        $this->assertCount(2, $parts, "not an equation: $text");
        return $parts;
    }

    /** Every point written in a text: "(−3, 0) and (3, 0)" is [[−3, 0], [3, 0]]. */
    private function points(string $text): array
    {
        preg_match_all('/\(([^(),]+), ([^(),]+)\)/u', $text, $m, PREG_SET_ORDER);
        $out = [];
        foreach ($m as $one) {
            [$x, $y] = [$this->ev($one[1]), $this->ev($one[2])];
            $this->assertNotNull($x, $text);
            $this->assertNotNull($y, $text);
            $out[] = [$x, $y];
        }
        sort($out);
        return $out;
    }

    /** What the graph of a second-degree equation is, from the six numbers that its two sides come to at a few points. */
    private function classify(array $eq): string
    {
        $f0 = $this->f($eq, 0, 0);
        $a = ($this->f($eq, 1, 0) + $this->f($eq, -1, 0)) / 2 - $f0;
        $b = ($this->f($eq, 0, 1) + $this->f($eq, 0, -1)) / 2 - $f0;
        $d = ($this->f($eq, 1, 0) - $this->f($eq, -1, 0)) / 2;
        $e = ($this->f($eq, 0, 1) - $this->f($eq, 0, -1)) / 2;
        $c = $this->f($eq, 1, 1) - $a - $b - $d - $e - $f0;
        $zero = static fn(float $v): bool => abs($v) < 1e-9;
        if (!$zero($c)) {
            $this->assertTrue($zero($a) && $zero($b) && $zero($d) && $zero($e) && !$zero($f0), 'only xy = k is known here');
            return 'hyperbola';
        }
        if ($zero($a) || $zero($b)) {
            $this->assertTrue($zero($a) ? !$zero($b) && !$zero($d) : !$zero($e), 'one letter squared, the other not: ' . implode(' = ', $eq));
            return 'parabola';
        }
        // a(x + d/2a)² + b(y + e/2b)² = d²/4a + e²/4b − f0
        $k = $d * $d / (4 * $a) + $e * $e / (4 * $b) - $f0;
        if ($a * $b > 0) {
            return $zero($k) ? 'point' : ($k * $a < 0 ? 'none' : ($zero($a - $b) ? 'circle' : 'ellipse'));
        }
        return $zero($k) ? 'lines' : 'hyperbola';
    }

    /** Whether eight points of the circle with that center and radius all fit the equation. */
    private function circleIs(array $eq, float $h, float $k, float $r): bool
    {
        for ($i = 0; $i < 8; $i++) {
            if (!$this->on($eq, $h + $r * cos(0.3 + $i * M_PI / 4), $k + $r * sin(0.3 + $i * M_PI / 4))) {
                return false;
            }
        }
        return true;
    }

    /** Whether there is a point of the curve with that x (or, for 'y', that y): the other letter appears only squared. */
    private function exists(array $eq, string $v, float $t): bool
    {
        [$g0, $g1] = $v === 'x' ? [$this->f($eq, $t, 0), $this->f($eq, $t, 1000)] : [$this->f($eq, 0, $t), $this->f($eq, 1000, $t)];
        return abs($g0) < 1e-9 || ($g0 < 0) !== ($g1 < 0);
    }

    /** The whole numbers at which the curve meets an axis, as points. */
    private function meets(array $eq, string $axis): array
    {
        $found = [];
        for ($t = -70; $t <= 70; $t++) {
            if ($axis === 'x' ? $this->on($eq, $t, 0) : $this->on($eq, 0, $t)) {
                $found[] = $axis === 'x' ? [(float)$t, 0.0] : [0.0, (float)$t];
            }
        }
        return $found;
    }

    /** The slope written in "y = ±(2/3)x". */
    private function slope(string $text): float
    {
        $this->assertSame(1, preg_match('/y = ±(\S*x)/u', $text, $m), $text);
        return (float)$this->ev($m[1], ['x' => 1.0]);
    }

    /** Whether the lines y = ±sx are the asymptotes of a hyperbola centered at the origin: along them its squares cancel. */
    private function asymptote(array $eq, float $s): bool
    {
        return abs($this->f($eq, 7, 7 * $s) - $this->f($eq, 0, 0)) < 1e-7 && abs($this->f($eq, 7, -7 * $s) - $this->f($eq, 0, 0)) < 1e-7;
    }

    private function shown(array $p, array $eq): void
    {
        $this->assertStringContainsString("$eq[0] = $eq[1]", $p['prompt']);
    }

    public function testWhichConic(): void
    {
        $kinds = $this->each('conic_identify', function (array $p): void {
            $g = $p['given'];
            if (isset($g['eq'])) {
                $this->shown($p, $g['eq']);
                $name = self::NAMES[$this->classify($g['eq'])];
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $name);
                return;
            }
            $this->assertStringContainsString(['circle' => 'is a circle', 'ellipse' => 'an ellipse', 'hyperbola' => 'a hyperbola', 'parabola' => 'a parabola', 'point' => 'a single point', 'none' => 'no points'][$g['what']], $p['prompt']);
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->classify($this->eq($c)) === $g['what']);
        });
        $this->assertGreaterThanOrEqual(18, count($kinds), implode(', ', $kinds));
    }

    public function testCircles(): void
    {
        $kinds = $this->each('circles', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (isset($g['eq'])) {
                $this->shown($p, $g['eq']);
            }
            if (str_starts_with($kind, 'center')) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [[$h, $k]] = $this->points($c);
                    $r2 = -$this->f($g['eq'], $h, $k);
                    return $r2 > 0 && $this->circleIs($g['eq'], $h, $k, sqrt($r2));
                });
            } elseif (str_starts_with($kind, 'radius')) {
                $this->assertTrue($this->circleIs($g['eq'], $g['center'][0], $g['center'][1], $p['expect']['value']), $p['prompt']);
                $this->typedIs($p, sqrt(-$this->f($g['eq'], $g['center'][0], $g['center'][1])));
            } elseif ($kind === 'equation from center and radius') {
                $this->assertSame(1, preg_match('/radius (.+)\?$/u', $p['prompt'], $m));
                $this->assertEqualsWithDelta($g['radius'], $this->ev($m[1]), 1e-9);
                $this->assertSame([array_map('floatval', $g['center'])], $this->points($p['prompt']));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->circleIs($this->eq($c), $g['center'][0], $g['center'][1], $g['radius']));
            } elseif ($kind === 'equation from center and a point') {
                $this->assertSame(1, preg_match('/center (\(.+?\)) and passes through (\(.+?\))\./u', $p['prompt'], $m));
                [[$h, $k]] = $this->points($m[1]);
                [[$x, $y]] = $this->points($m[2]);
                $this->assertEquals([$g['center'], $g['through']], [[$h, $k], [$x, $y]]);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->circleIs($this->eq($c), $h, $k, hypot($x - $h, $y - $k)) && $this->on($this->eq($c), $x, $y));
            } elseif ($kind === 'equation from a diameter') {
                $this->assertSame(1, preg_match('/from (\(.+?\)) to (\(.+?\)) is/u', $p['prompt'], $m));
                [[$x1, $y1]] = $this->points($m[1]);
                [[$x2, $y2]] = $this->points($m[2]);
                $this->assertEquals($g['ends'], [[$x1, $y1], [$x2, $y2]]);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->circleIs($this->eq($c), ($x1 + $x2) / 2, ($y1 + $y2) / 2, hypot($x2 - $x1, $y2 - $y1) / 2)
                    && $this->on($this->eq($c), $x1, $y1) && $this->on($this->eq($c), $x2, $y2));
            } elseif (str_starts_with($kind, 'which point is')) {
                $this->assertStringContainsString(strtoupper($g['want']) . ' the circle', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [[$x, $y]] = $this->points($c);
                    $v = $this->f($g['eq'], $x, $y);
                    return (abs($v) < 1e-9 ? 'on' : ($v < 0 ? 'inside' : 'outside')) === $g['want'];
                });
            } else {
                $this->assertStringStartsWith('meets an axis', $kind);
                $this->assertStringContainsString("meet the {$g['axis']}-axis", $p['prompt']);
                $found = $this->meets($g['eq'], $g['axis']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->points($c) == $found);
            }
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    /** Whether the equation is that of the ellipse with intercepts ±p and ±q: points all round it fit. */
    private function ellipseIs(array $eq, float $p, float $q): bool
    {
        foreach ([0, 0.4, 1.1, M_PI / 2, 2.3, 3.9, 5.2] as $t) {
            if (!$this->on($eq, $p * cos($t), $q * sin($t))) {
                return false;
            }
        }
        return true;
    }

    public function testEllipses(): void
    {
        $kinds = $this->each('ellipses', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (isset($g['eq'])) {
                $this->shown($p, $g['eq']);
                [$xs, $ys] = [$this->meets($g['eq'], 'x'), $this->meets($g['eq'], 'y')];
            }
            if (str_contains($kind, '-intercepts')) {
                $this->assertStringContainsString("the {$g['axis']}-intercepts", $p['prompt']);
                $found = $this->meets($g['eq'], $g['axis']);
                $this->assertCount(2, $found);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->points($c) == $found);
            } elseif (str_starts_with($kind, 'length of the')) {
                $this->assertStringContainsString("the {$g['which']} axis", $p['prompt']);
                [$width, $height] = [2 * $xs[1][0], 2 * $ys[1][1]];
                $this->typedIs($p, $g['which'] === 'major' ? max($width, $height) : min($width, $height));
            } elseif (str_starts_with($kind, 'where the major axis is')) {
                [$width, $height] = [2 * $xs[1][0], 2 * $ys[1][1]];
                $this->onlyTheMarkedOne($p, function (string $c) use ($width, $height): bool {
                    $this->assertSame(1, preg_match('/^along the (x|y)-axis, (\d+) long$/', $c, $m), $c);
                    return $m[1] === ($width > $height ? 'x' : 'y') && (float)$m[2] === max($width, $height);
                });
            } elseif (str_starts_with($kind, 'equation from the intercepts')) {
                [$a, $b] = $g['intercepts'];
                $this->assertStringContainsString("x-intercepts ±$a and y-intercepts ±$b", $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->ellipseIs($this->eq($c), $a, $b));
            } elseif (str_starts_with($kind, 'domain') || str_starts_with($kind, 'range')) {
                $this->assertStringContainsString("the {$g['which']} of", $p['prompt']);
                $v = $g['which'] === 'domain' ? 'x' : 'y';
                $this->setIs($p, fn(float $t): bool => $this->exists($g['eq'], $v, $t), $this->grid($g['special'], 55), $v);
            } elseif ($kind === 'to standard form') {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->ellipseIs($this->eq($c), $xs[1][0], $ys[1][1]));
            } elseif ($kind === 'which point is on it') {
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    [[$x, $y]] = $this->points($c);
                    return $this->on($g['eq'], $x, $y);
                });
            } else {
                $this->assertSame('missing coordinate', $kind);
                [$letter, $at] = $g['at'];
                $this->assertStringContainsString($letter === 'x' ? '(' . str_replace('-', '−', (string)$at) . ', y)' : '(x, ' . str_replace('-', '−', (string)$at) . ')', $p['prompt']);
                $this->assertStringContainsString(($letter === 'x' ? 'y' : 'x') . ' is ' . ($g['sign'] > 0 ? 'positive' : 'negative'), $p['prompt']);
                $found = [];
                for ($t = -80; $t <= 80; $t++) {
                    if ($t * $g['sign'] > 0 && ($letter === 'x' ? $this->on($g['eq'], $at, $t) : $this->on($g['eq'], $t, $at))) {
                        $found[] = $t;
                    }
                }
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, (float)$found[0]);
            }
        });
        $this->assertGreaterThanOrEqual(15, count($kinds), implode(', ', $kinds));
    }

    public function testHyperbolas(): void
    {
        $kinds = $this->each('hyperbolas', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (isset($g['eq'])) {
                $this->shown($p, $g['eq']);
            }
            if (str_starts_with($kind, 'vertices')) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $points = $this->points($c);
                    $this->assertCount(2, $points);
                    return $points[0] != $points[1] && $this->on($g['eq'], ...$points[0]) && $this->on($g['eq'], ...$points[1]);
                });
            } elseif (str_starts_with($kind, 'which axes')) {
                $x = $this->on($g['eq'], 0.001, 0) ? [] : $this->meets($g['eq'], 'x');
                $y = $this->on($g['eq'], 0, 0.001) ? [] : $this->meets($g['eq'], 'y');
                $say = $x !== [] && $y !== [] ? 'both axes' : ($x !== [] ? 'the x-axis only' : ($y !== [] ? 'the y-axis only' : 'neither axis'));
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $say);
            } elseif (str_starts_with($kind, 'asymptotes')) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->asymptote($g['eq'], $this->slope($c)));
            } elseif (str_starts_with($kind, 'domain') || str_starts_with($kind, 'range')) {
                $this->assertStringContainsString("the {$g['which']} of", $p['prompt']);
                $v = $g['which'] === 'domain' ? 'x' : 'y';
                $this->setIs($p, fn(float $t): bool => $this->exists($g['eq'], $v, $t), $this->grid($g['special'], 40), $v);
            } elseif ($kind === 'xy = k: which quadrants') {
                $in = [];
                foreach ([['I', 1, 1], ['II', -1, 1], ['III', -1, -1], ['IV', 1, -1]] as [$name, $sx, $sy]) {
                    for ($t = 1; $t <= 60; $t++) {
                        if ($this->on($g['eq'], $sx, $sy * $t)) {
                            $in[] = $name;
                        }
                    }
                }
                $this->assertCount(2, $in);
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === "quadrants $in[0] and $in[1]");
            } elseif ($kind === 'xy = k: missing coordinate') {
                $this->assertStringContainsString('(' . str_replace('-', '−', (string)$g['x']) . ', y)', $p['prompt']);
                $this->assertTrue($this->on($g['eq'], $g['x'], $p['expect']['value']), $p['prompt']);
                $this->assertFalse($this->on($g['eq'], $g['x'], $p['expect']['value'] + 0.01));
                $this->typedIs($p, $p['expect']['value']);
            } elseif ($kind === 'inverse variation') {
                [$x1, $y1, $x2] = $g['inverse'];
                $this->assertStringContainsString("y = $y1 when x = $x1. What is y when x = $x2?", $p['prompt']);
                // the product of x and y is the same both times
                $this->assertEqualsWithDelta($x1 * $y1, $x2 * $p['expect']['value'], 1e-9);
                $this->typedIs($p, $p['expect']['value']);
            } elseif ($kind === 'equation from vertices and asymptotes') {
                $this->assertEquals($g['vertices'], array_slice($this->points($p['prompt']), 0, 2));
                $this->assertEqualsWithDelta($g['slope'][0] / $g['slope'][1], $this->slope($p['prompt']), 1e-12);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g): bool {
                    $eq = $this->eq($c);
                    return $this->on($eq, ...$g['vertices'][0]) && $this->on($eq, ...$g['vertices'][1]) && $this->asymptote($eq, $g['slope'][0] / $g['slope'][1]);
                });
            } else {
                $this->assertSame('to standard form', $kind);
                $vertices = [...$this->meets($g['eq'], 'x'), ...$this->meets($g['eq'], 'y')];
                $this->assertCount(2, $vertices);
                $a = $this->f($g['eq'], 1, 0) - $this->f($g['eq'], 0, 0);
                $b = $this->f($g['eq'], 0, 1) - $this->f($g['eq'], 0, 0);
                $this->onlyTheMarkedOne($p, function (string $c) use ($vertices, $a, $b): bool {
                    $eq = $this->eq($c);
                    return $this->on($eq, ...$vertices[0]) && $this->on($eq, ...$vertices[1]) && $this->asymptote($eq, sqrt(-$a / $b));
                });
            }
        });
        $this->assertGreaterThanOrEqual(15, count($kinds), implode(', ', $kinds));
    }

    /** The half-conic 'func' ([the letter on the left, the expression]) at t; null where it has no value. */
    private function half(array $func, float $t): ?float
    {
        return $this->ev($func[1], [$func[0] === 'y' ? 'x' : 'y' => $t]);
    }

    /** [the numbers where the half-conic has a value, the least and the greatest value it takes]. */
    private function reach(array $func): array
    {
        $ts = [];
        for ($i = -240; $i <= 240; $i++) {
            $ts[] = $i / 8;
        }
        for ($i = 40; $i <= 4000; $i += 20) {
            array_push($ts, (float)$i, (float)-$i);
        }
        [$min, $max] = [INF, -INF];
        foreach ($ts as $t) {
            $v = $this->half($func, $t);
            if ($v !== null) {
                [$min, $max] = [min($min, $v), max($max, $v)];
            }
        }
        return [$min, $max];
    }

    public function testHalfConics(): void
    {
        $kinds = $this->each('half_conics', function (array $p): void {
            $g = $p['given'];
            $kind = $p['kind'];
            if (isset($g['func'])) {
                $this->assertStringContainsString("{$g['func'][0]} = {$g['func'][1]}", $p['prompt']);
                $dep = $g['func'][0];
            }
            if (str_starts_with($kind, 'which half of which conic')) {
                // Three points of it: the square of its value is αt² + βt + γ, and α tells the conic.
                $at = [];
                for ($t = -29.3; $t < 30 && count($at) < 3; $t += 0.37) {
                    if (($this->half($g['func'], $t) ?? 0.0) != 0.0 && ($at === [] || $t - end($at) > 0.5)) {
                        $at[] = $t;
                    }
                }
                $this->assertCount(3, $at);
                $sq = array_map(fn(float $t): float => $this->half($g['func'], $t) ** 2, $at);
                $alpha = (($sq[2] - $sq[1]) / ($at[2] - $at[1]) - ($sq[1] - $sq[0]) / ($at[1] - $at[0])) / ($at[2] - $at[0]);
                $conic = abs($alpha) < 1e-7 ? 'a parabola' : ($alpha > 0 ? 'a hyperbola' : (abs($alpha + 1) < 1e-7 ? 'a circle' : 'an ellipse'));
                $positive = $this->half($g['func'], $at[0]) > 0;
                $half = $dep === 'y' ? ($positive ? 'upper' : 'lower') : ($positive ? 'right' : 'left');
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === "the $half half of $conic");
            } elseif (str_starts_with($kind, 'domain of') || str_starts_with($kind, 'range of')) {
                $this->assertStringContainsString("the {$g['which']} of", $p['prompt']);
                $v = $g['which'] === 'domain' ? 'x' : 'y';
                [$min, $max] = $this->reach($g['func']);
                $truth = $v === $dep
                    ? static fn(float $t): bool => $t >= $min - 1e-9 && $t <= $max + 1e-9
                    : fn(float $t): bool => $this->half($g['func'], $t) !== null;
                $this->setIs($p, $truth, $this->grid($g['special'], 30), $v);
            } elseif (str_starts_with($kind, 'equation of a described half')) {
                $this->shown($p, $g['eq']);
                $this->assertStringContainsString("the {$g['half']} half", $p['prompt']);
                $letter = in_array($g['half'], ['upper', 'lower'], true) ? 'y' : 'x';
                $sign = in_array($g['half'], ['upper', 'right'], true) ? 1 : -1;
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $letter, $sign): bool {
                    $func = $this->eq($c);
                    if ($func[0] !== $letter) {
                        return false;
                    }
                    $with = 0;
                    for ($i = -80; $i <= 80; $i++) {
                        $t = $i / 4;
                        $v = $this->half($func, $t);
                        // it has a value exactly where the conic has a point, and that point is of the conic and on the right side
                        if (($v !== null) !== $this->exists($g['eq'], $letter === 'y' ? 'x' : 'y', $t)) {
                            return false;
                        }
                        if ($v !== null) {
                            $with++;
                            if ($v * $sign < 0 || !($letter === 'y' ? $this->on($g['eq'], $t, $v) : $this->on($g['eq'], $v, $t))) {
                                return false;
                            }
                        }
                    }
                    $this->assertGreaterThanOrEqual(3, $with);
                    return true;
                });
            } elseif (str_starts_with($kind, 'square both sides')) {
                $points = [];
                for ($i = -120; $i <= 120; $i++) {
                    $v = $this->half($g['func'], $i / 4);
                    if ($v !== null && abs($v) > 1e-6) {
                        $points[] = $dep === 'y' ? [$i / 4, $v] : [$v, $i / 4];
                    }
                }
                $this->assertGreaterThanOrEqual(6, count($points));
                $this->onlyTheMarkedOne($p, function (string $c) use ($points, $dep): bool {
                    $this->assertSame(1, preg_match('/^(.+), with (x|y) (≥|≤) 0$/u', $c, $m), $c);
                    $eq = $this->eq($m[1]);
                    $fits = fn(float $x, float $y): bool => $this->on($eq, $x, $y) && ($m[3] === '≥' ? ($m[2] === 'x' ? $x : $y) >= 0 : ($m[2] === 'x' ? $x : $y) <= 0);
                    foreach ($points as [$x, $y]) {
                        // every point of the graph is in the part named, and its mirror image (the other half) is not
                        if (!$fits($x, $y) || ($dep === 'y' ? $fits($x, -$y) : $fits(-$x, $y))) {
                            return false;
                        }
                    }
                    return true;
                });
            } elseif (str_starts_with($kind, 'which point is on the half')) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $dep): bool {
                    [[$x, $y]] = $this->points($c);
                    $v = $this->half($g['func'], $dep === 'y' ? $x : $y);
                    return $v !== null && abs($v - ($dep === 'y' ? $y : $x)) < 1e-9;
                });
            } elseif (str_starts_with($kind, 'a value')) {
                $this->assertStringContainsString(($dep === 'y' ? 'x' : 'y') . ' = ' . str_replace('-', '−', (string)$g['at']) . '?', $p['prompt']);
                $this->typedIs($p, (float)$this->half($g['func'], $g['at']));
            } else {
                $this->assertStringStartsWith('how often it meets a horizontal line', $kind);
                $this->assertStringContainsString('the line y = ' . str_replace('-', '−', (string)$g['line']) . '?', $p['prompt']);
                // Its crossings are at whole numbers, so count them there; between them it must not cross.
                [$count, $before] = [0, null];
                for ($i = -160; $i <= 160; $i++) {
                    $v = $this->half($g['func'], $i / 4);
                    $side = $v === null ? null : (abs($v - $g['line']) < 1e-9 ? 0 : ($v > $g['line'] ? 1 : -1));
                    $count += $side === 0 ? 1 : 0;
                    $this->assertFalse($side !== null && $before !== null && $side * $before === -1, 'a crossing between two points of the grid: ' . $p['prompt']);
                    $before = $side;
                }
                $this->typedIs($p, (float)$count);
            }
        });
        $this->assertGreaterThanOrEqual(22, count($kinds), implode(', ', $kinds));
    }
}
