<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * The parabola levels of "Hard Algebra II" (HardAlgebra2Parabolas), checked
 * by DISTANCE and not by the formulas that made them: a focus and a directrix
 * belong to an equation when the points of the equation (found by solving it)
 * are equally far from both; an equation belongs to a focus and a directrix
 * when the points equally far from both satisfy it and others do not; the
 * vertex is the point nearest the directrix; the focal width is the length
 * of the chord through the focus. Points ("(3, −2)"), lines ("y = −6") and
 * equations are read off the page.
 */
final class HardAlgebra2ParabolasTest extends TestCase
{
    use HardAlgebra2Checks;

    // ---- reading the page ------------------------------------------------------------------

    private function num(string $text): float
    {
        $value = $this->ev(trim($text));
        $this->assertNotNull($value, "cannot read the number '$text'");
        return $value;
    }

    /** "(3, −5/2)" as [3, −2.5]. */
    private function point(string $text): array
    {
        $this->assertSame(1, preg_match('/^\((.+), (.+)\)$/u', trim($text), $m), "cannot read the point '$text'");
        return [$this->num($m[1]), $this->num($m[2])];
    }

    /** "y = −6" as ['y', −6]. */
    private function line(string $text): array
    {
        $this->assertSame(1, preg_match('/^([xy]) = (.+)$/u', trim($text), $m), "cannot read the line '$text'");
        return [$m[1], $this->num($m[2])];
    }

    private function near($a, $b, float $within = 1e-6): bool
    {
        if (is_array($a)) {
            return $this->near($a[0], $b[0], $within) && $this->near($a[1], $b[1], $within);
        }
        return abs($a - $b) <= $within * max(1.0, abs($a), abs($b));
    }

    private function sameLine(array $a, array $b): bool
    {
        return $a[0] === $b[0] && $this->near($a[1], $b[1]);
    }

    // ---- an equation, and its points ----------------------------------------------------------

    /** The two sides of an equation at a point. */
    private function sides(string $eq, float $x, float $y): array
    {
        $parts = explode(' = ', $eq);
        $this->assertCount(2, $parts, "not an equation: $eq");
        [$l, $r] = [$this->ev($parts[0], ['x' => $x, 'y' => $y]), $this->ev($parts[1], ['x' => $x, 'y' => $y])];
        $this->assertNotNull($l, "cannot read '{$parts[0]}'");
        $this->assertNotNull($r, "cannot read '{$parts[1]}'");
        return [$l, $r];
    }

    /** Whether the point satisfies the equation. */
    private function on(string $eq, array $P): bool
    {
        [$l, $r] = $this->sides($eq, $P[0], $P[1]);
        return abs($l - $r) < 1e-7 * max(1.0, abs($l), abs($r));
    }

    /** The equation, with the other letter set to $other, as a quadratic a·v² + b·v + c = 0 in the letter $var (it has no higher power). */
    private function quad(string $eq, string $var, float $other): array
    {
        $f = function (float $t) use ($eq, $var, $other): float {
            [$l, $r] = $var === 'x' ? $this->sides($eq, $t, $other) : $this->sides($eq, $other, $t);
            return $l - $r;
        };
        [$f0, $f1, $fm] = [$f(0.0), $f(1.0), $f(-1.0)];
        return [($f1 + $fm) / 2 - $f0, ($f1 - $fm) / 2, $f0];
    }

    /** The equation solved for the letter $var, the other letter being $other. @return float[] */
    private function roots(string $eq, string $var, float $other): array
    {
        [$a, $b, $c] = $this->quad($eq, $var, $other);
        if (abs($a) < 1e-9) {
            return abs($b) < 1e-9 ? [] : [-$c / $b];
        }
        $disc = $b * $b - 4 * $a * $c;
        if ($disc < 0) {
            return [];
        }
        return [(-$b - sqrt($disc)) / (2 * $a), (-$b + sqrt($disc)) / (2 * $a)];
    }

    /** Points of the equation, found by solving it at several values of x and of y. */
    private function curve(string $eq): array
    {
        $points = [];
        foreach ([-6.3, -3.4, -1.1, 0.6, 2.2, 4.7, 8.9] as $t) {
            foreach ($this->roots($eq, 'y', $t) as $y) {
                $points[] = [$t, $y];
            }
            foreach ($this->roots($eq, 'x', $t) as $x) {
                $points[] = [$x, $t];
            }
        }
        $this->assertGreaterThanOrEqual(7, count($points), "too few points of $eq");
        return $points;
    }

    // ---- distances -------------------------------------------------------------------------------

    private function toPoint(array $P, array $F): float
    {
        return hypot($P[0] - $F[0], $P[1] - $F[1]);
    }

    private function toLine(array $P, array $line): float
    {
        return abs(($line[0] === 'y' ? $P[1] : $P[0]) - $line[1]);
    }

    private function equallyFar(array $P, array $F, array $line): bool
    {
        return $this->near($this->toPoint($P, $F), $this->toLine($P, $line), 1e-7);
    }

    /** The point equally far from the focus and the line that is $t across from the focus (from the distance formula alone). */
    private function equidistant(array $F, array $line, float $t): array
    {
        // across² + (s − f)² = (s − d)², s being how far along the axis it is
        [$f, $d] = [$line[0] === 'y' ? $F[1] : $F[0], $line[1]];
        $s = ($t * $t + $f * $f - $d * $d) / (2 * ($f - $d));
        return $line[0] === 'y' ? [$F[0] + $t, $s] : [$s, $F[1] + $t];
    }

    /** Every point found on the equation is equally far from the focus and from the line. */
    private function fits(string $eq, array $F, array $line): bool
    {
        foreach ($this->curve($eq) as $P) {
            if (!$this->equallyFar($P, $F, $line)) {
                return false;
            }
        }
        return true;
    }

    /** The points equally far from the focus and the line satisfy the equation, and points that are not do not. */
    private function isParabola(string $eq, array $F, array $line): bool
    {
        if ($this->toLine($F, $line) < 1e-9) {
            return false;
        }
        foreach ([-5.3, -2.2, -0.9, 0.8, 2.6, 4.1, 7.7] as $t) {
            $P = $this->equidistant($F, $line, $t);
            $this->assertTrue($this->equallyFar($P, $F, $line));
            if (!$this->on($eq, $P) || $this->on($eq, [$P[0] + 0.75, $P[1] + 0.75]) || $this->on($eq, [$P[0] - 1.25, $P[1] + 0.5])) {
                return false;
            }
        }
        return true;
    }

    /** The point of the parabola of a focus and a line that is nearest the line: its vertex. */
    private function nearest(array $F, array $line): array
    {
        [$lo, $hi] = [-60.0, 60.0];
        for ($i = 0; $i < 200; $i++) {
            [$a, $b] = [$lo + ($hi - $lo) / 3, $hi - ($hi - $lo) / 3];
            if ($this->toLine($this->equidistant($F, $line, $a), $line) < $this->toLine($this->equidistant($F, $line, $b), $line)) {
                $hi = $b;
            } else {
                $lo = $a;
            }
        }
        return $this->equidistant($F, $line, ($lo + $hi) / 2);
    }

    /** The length of the chord through the focus, across the axis, of the parabola of a focus and a line. */
    private function chord(array $F, array $line): float
    {
        $level = $line[0] === 'y' ? $F[1] : $F[0];
        $side = $level > $line[1] ? 1 : -1;
        [$lo, $hi] = [0.0, 1000.0];
        for ($i = 0; $i < 200; $i++) {
            $mid = ($lo + $hi) / 2;
            $P = $this->equidistant($F, $line, $mid);
            if ((($line[0] === 'y' ? $P[1] : $P[0]) - $level) * $side < 0) {
                $lo = $mid;
            } else {
                $hi = $mid;
            }
        }
        return 2 * $lo;
    }

    private function direction(array $F, array $line): string
    {
        return $line[0] === 'y' ? ($F[1] > $line[1] ? 'up' : 'down') : ($F[0] > $line[1] ? 'right' : 'left');
    }

    /** What is known of a parabola from its focus and its directrix, each part by distances. */
    private function parts(array $F, array $line): array
    {
        $this->assertGreaterThan(1e-9, $this->toLine($F, $line));
        $V = $this->nearest($F, $line);
        $vertical = $line[0] === 'y';
        return ['F' => $F, 'L' => $line, 'V' => $V, 'p' => $vertical ? $F[1] - $V[1] : $F[0] - $V[0], 'opens' => $this->direction($F, $line),
                'axis' => $vertical ? ['x', $F[0]] : ['y', $F[1]], 'width' => $this->chord($F, $line)];
    }

    /**
     * The parabola of an equation in x and y (in any form), from the equation alone: which letter is not squared, where
     * the curve turns, and the focus and directrix that every point found on it is equally far from.
     */
    private function model(string $eq): array
    {
        [$ya, $xa] = [abs($this->quad($eq, 'y', 0.37)[0]) < 1e-9, abs($this->quad($eq, 'x', 0.37)[0]) < 1e-9];
        $this->assertTrue($ya !== $xa, "exactly one letter is squared in $eq");
        $lin = $ya ? 'y' : 'x';                                             // the axis runs along this letter
        $g = function (float $t) use ($eq, $lin): float {
            $r = $this->roots($eq, $lin, $t);
            $this->assertCount(1, $r, $eq);
            return $r[0];
        };
        // Where it turns: the curve is a quadratic in the squared letter.
        [$gm, $g0, $g1] = [$g(-1.0), $g(0.0), $g(1.0)];
        $t0 = -(($g1 - $gm) / 2) / (2 * (($g1 + $gm) / 2 - $g0));
        $v = $g($t0);
        // p from ONE point of the curve, 2 across from the turn and w along from it: 2² + (w − p)² = (w + p)².
        $w = $g($t0 + 2.0) - $v;
        $p = 1 / $w;
        [$F, $V] = $lin === 'y' ? [[$t0, $v + $p], [$t0, $v]] : [[$v + $p, $t0], [$v, $t0]];
        $line = [$lin, $v - $p];
        $this->assertTrue($this->fits($eq, $F, $line), "every point of $eq is equally far from its focus and directrix");
        $parts = $this->parts($F, $line);
        $this->assertTrue($this->near($parts['V'], $V, 1e-5), "the vertex of $eq is its point nearest the directrix");
        // The focal width: the chord of the EQUATION through the focus.
        $ends = $this->roots($eq, $lin === 'y' ? 'x' : 'y', $v + $p);
        $this->assertCount(2, $ends, $eq);
        $this->assertEqualsWithDelta($parts['width'], abs($ends[1] - $ends[0]), 1e-6, $eq);
        return ['V' => $V, 'lin' => $lin] + $parts;
    }

    /** The parabola of a problem that gives two of: focus, directrix, vertex. */
    private function geometry(array $g, ?callable $read = null): array
    {
        $read ??= static fn(string $text): string => $text;
        if (isset($g['focus'], $g['directrix'])) {
            return $this->parts($this->point($read($g['focus'])), $this->line($read($g['directrix'])));
        }
        $V = $this->point($read($g['vertex']));
        if (isset($g['focus'])) {
            // The directrix is as far from the vertex as the focus is, on the other side, and across the line through them.
            $F = $this->point($read($g['focus']));
            $this->assertTrue($this->near($F[0], $V[0]) !== $this->near($F[1], $V[1]), 'the focus is straight up, down, left or right of the vertex');
            $line = $this->near($F[0], $V[0]) ? ['y', 2 * $V[1] - $F[1]] : ['x', 2 * $V[0] - $F[0]];
        } else {
            $line = $this->line($read($g['directrix']));
            $F = $line[0] === 'y' ? [$V[0], 2 * $V[1] - $line[1]] : [2 * $V[0] - $line[1], $V[1]];
        }
        $parts = $this->parts($F, $line);
        $this->assertTrue($this->near($parts['V'], $V, 1e-5), 'the vertex given is the point nearest the directrix');
        return $parts;
    }

    /** One feature asked of a parabola whose parts are known. */
    private function feature(array $p, array $M, string $ask): void
    {
        switch ($ask) {
            case 'p':
                $this->typedIs($p, $M['p'], 1e-7);
                return;
            case 'width':
                $this->typedIs($p, $M['width'], 1e-6);
                return;
            case 'vertex':
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->point($c), $M['V'], 1e-5));
                return;
            case 'focus':
                // the focus: the directrix that goes with it being the mirror image of it in the vertex
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->near($this->point($c), $M['F']) && $this->equallyFar($M['V'], $this->point($c), $M['L']));
                return;
            case 'directrix':
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->sameLine($this->line($c), $M['L']));
                return;
            case 'axis':
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->sameLine($this->line($c), $M['axis']));
                return;
            case 'opens':
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $c === $M['opens']);
                return;
            case 'opening and width':
                $this->onlyTheMarkedOne($p, function (string $c) use ($M): bool {
                    $this->assertSame(1, preg_match('/^opens (\w+); focal width (.+)$/u', $c, $m), $c);
                    return $m[1] === $M['opens'] && $this->near($this->num($m[2]), $M['width']);
                });
                return;
            case 'opening and axis':
                $this->onlyTheMarkedOne($p, function (string $c) use ($M): bool {
                    $this->assertSame(1, preg_match('/^opens (\w+); axis (.+)$/u', $c, $m), $c);
                    return $m[1] === $M['opens'] && $this->sameLine($this->line($m[2]), $M['axis']);
                });
                return;
            case 'ends':
                // two different points of the parabola, with the focus halfway between them
                $this->onlyTheMarkedOne($p, function (string $c) use ($M): bool {
                    [$A, $B] = array_map(fn(string $t): array => $this->point($t), explode(' and ', $c));
                    return !$this->near($A, $B) && $this->equallyFar($A, $M['F'], $M['L']) && $this->equallyFar($B, $M['F'], $M['L'])
                        && $this->near([($A[0] + $B[0]) / 2, ($A[1] + $B[1]) / 2], $M['F']);
                });
                return;
            case 'both':
                $this->onlyTheMarkedOne($p, function (string $c) use ($M): bool {
                    $this->assertSame(1, preg_match('/^focus (\(.+\)), directrix (.+)$/u', $c, $m), $c);
                    return $this->near($this->point($m[1]), $M['F']) && $this->sameLine($this->line($m[2]), $M['L']);
                });
                return;
        }
        $this->fail("nothing checks '$ask'");
    }

    /** The words of the page that 'given' repeats are on the page. */
    private function onThePage(array $p, array $keys): void
    {
        foreach ($keys as $key) {
            foreach ((array)($p['given'][$key] ?? []) as $text) {
                $this->assertStringContainsString((string)$text, $p['prompt']);
            }
        }
    }

    /** Where a quantity that grows with t passes 0: by halving. */
    private function crossing(callable $f, float $lo = 0.0, float $hi = 10000.0): float
    {
        $rising = $f($hi) > 0;
        for ($i = 0; $i < 200; $i++) {
            $mid = ($lo + $hi) / 2;
            if (($f($mid) > 0) === $rising) {
                $hi = $mid;
            } else {
                $lo = $mid;
            }
        }
        return ($lo + $hi) / 2;
    }

    // ---- the levels ----------------------------------------------------------------------------------

    public function testFromAnEquationOrAFocusAndDirectrixToTheFeatures(): void
    {
        $kinds = $this->each('parabola_features', function (array $p): void {
            $g = $p['given'];
            $this->onThePage($p, ['eq', 'focus', 'directrix', 'vertex']);
            if ($g['t'] === 'feature') {
                $this->feature($p, $this->model($g['eq']), $g['ask']);
            } elseif ($g['t'] === 'geometry') {
                $this->feature($p, $this->geometry($g), $g['ask']);
            } elseif ($g['t'] === 'two foci') {
                $V = $this->point($g['vertex']);
                $this->assertStringContainsString("a {$g['axis']} axis", $p['prompt']);
                $this->assertStringContainsString("focal width {$g['width']}.", $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($V, $g): bool {
                    $foci = array_map(fn(string $t): array => $this->point($t), explode(' or ', $c));
                    $this->assertCount(2, $foci);
                    foreach ($foci as $F) {
                        // on the axis, and the parabola it makes with this vertex has that focal width
                        $onAxis = $g['axis'] === 'vertical' ? $this->near($F[0], $V[0]) : $this->near($F[1], $V[1]);
                        if (!$onAxis || $this->near($F, $V)) {
                            return false;
                        }
                        $line = $g['axis'] === 'vertical' ? ['y', 2 * $V[1] - $F[1]] : ['x', 2 * $V[0] - $F[0]];
                        if (!$this->near($this->nearest($F, $line), $V, 1e-5) || !$this->near($this->chord($F, $line), (float)$g['width'])) {
                            return false;
                        }
                    }
                    return !$this->near($foci[0], $foci[1]);
                });
            } else {
                // The definition, in numbers: a parabola with that far from its focus to its directrix.
                $this->assertSame('definition', $g['t']);
                [$F, $line] = [[0.0, (float)$g['gap']], ['y', 0.0]];
                $V = $this->nearest($F, $line);
                if ($g['ask'] === 'point') {
                    $this->assertStringContainsString("is {$g['gap']} units from its directrix", $p['prompt']);
                    $this->assertStringContainsString("is {$g['n']} units from the focus", $p['prompt']);
                    $t = $this->crossing(fn(float $t): float => $this->toPoint($this->equidistant($F, $line, $t), $F) - $g['n']);
                    $this->assertGreaterThan(1e-6, $t, 'there is such a point');
                    $this->typedIs($p, $this->toLine($this->equidistant($F, $line, $t), $line), 1e-6);
                } elseif ($g['ask'] === 'vertex') {
                    $this->assertStringContainsString("is {$g['gap']} units from its directrix", $p['prompt']);
                    $this->typedIs($p, $this->toPoint($V, $F), 1e-6);
                } else {
                    $this->assertStringContainsString("is {$g['n']} units from its focus", $p['prompt']);
                    $this->assertEqualsWithDelta($g['n'], $this->toPoint($V, $F), 1e-6);
                    $this->typedIs($p, $this->toLine($F, $line), 1e-6);
                }
            }
        });
        $this->assertGreaterThanOrEqual(18, count($kinds), implode(', ', $kinds));
    }

    public function testWritingTheEquationAndCompletingTheSquare(): void
    {
        $kinds = $this->each('parabola_equations', function (array $p): void {
            $g = $p['given'];
            $this->onThePage($p, ['general', 'focus', 'directrix', 'vertex', 'point']);
            if ($g['t'] === 'equation') {
                // h and k, if the vertex is in letters, are given numbers
                $read = empty($g['letters']) ? static fn(string $t): string => $t : static fn(string $t): string => strtr($t, ['h' => '(5)', 'k' => '(−3)']);
                $M = $this->geometry($g, $read);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isParabola($read($c), $M['F'], $M['L']) && $this->fits($read($c), $M['F'], $M['L']));
            } elseif ($g['t'] === 'width') {
                $this->assertStringContainsString("opens {$g['opens']}, and has focal width {$g['width']}.", $p['prompt']);
                $V = $this->point($g['vertex']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $V): bool {
                    $M = $this->model($c);
                    return $this->near($M['V'], $V, 1e-5) && $M['opens'] === $g['opens'] && $this->near($M['width'], (float)$g['width']);
                });
            } elseif ($g['t'] === 'through') {
                $this->assertStringContainsString("the {$g['axis']}-axis as its axis of symmetry", $p['prompt']);
                $Q = $this->point($g['point']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($g, $Q): bool {
                    $M = $this->model($c);
                    return $this->near($M['V'], [0.0, 0.0], 1e-5) && $M['lin'] === $g['axis'] && $this->on($c, $Q) && $this->equallyFar($Q, $M['F'], $M['L']);
                });
            } else {
                $this->assertSame('general', $g['t']);
                $M = $this->model($g['general']);
                if ($g['ask'] === 'standard') {
                    $points = $this->curve($g['general']);
                    $this->onlyTheMarkedOne($p, function (string $c) use ($M, $points): bool {
                        foreach ($points as $P) {
                            if (!$this->on($c, $P)) {
                                return false;
                            }
                        }
                        return $this->isParabola($c, $M['F'], $M['L']);
                    });
                    $this->assertMatchesRegularExpression('/^\(?[xy][^²]*\)?² = /u', $this->marked($p), 'standard form');
                } else {
                    $this->feature($p, $M, $g['ask']);
                }
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }

    public function testConnectionsAndApplications(): void
    {
        $kinds = $this->each('parabola_applications', function (array $p): void {
            $g = $p['given'];
            $this->onThePage($p, ['eq', 'eqs', 'form', 'point', 'distance']);
            switch ($g['t']) {
                case 'feature':
                    $this->feature($p, $this->model($g['eq']), $g['ask']);
                    return;
                case 'find a':
                    // With the a that is typed, the parabola has the focus (or the directrix) of the page.
                    $a = (float)$p['expect']['value'];
                    $M = $this->model((string)preg_replace('/a/', '(' . sprintf('%.14F', $a) . ')', $g['form'], 1));
                    $this->onThePage($p, ['focus', 'directrix']);
                    $this->assertTrue(isset($g['focus']) ? $this->near($M['F'], $this->point($g['focus']), 1e-6) : $this->sameLine($M['L'], $this->line($g['directrix'])), $p['prompt']);
                    $this->typedIs($p, $a);
                    return;
                case 'wider':
                    [$A, $B] = [$this->model($g['eqs'][0]), $this->model($g['eqs'][1])];
                    // how wide each is, 1 beyond its vertex
                    $wide = function (string $eq, array $M): float {
                        $ends = $this->roots($eq, $M['lin'] === 'y' ? 'x' : 'y', ($M['lin'] === 'y' ? $M['V'][1] : $M['V'][0]) + ($M['p'] <=> 0));
                        $this->assertCount(2, $ends);
                        return abs($ends[1] - $ends[0]);
                    };
                    [$wa, $wb] = [$wide($g['eqs'][0], $A), $wide($g['eqs'][1], $B)];
                    $this->assertGreaterThan(1e-6, abs($wa - $wb));
                    $this->onlyTheMarkedOne($p, function (string $c) use ($A, $B, $wa, $wb): bool {
                        $this->assertSame(1, preg_match('/^The (first|second): p = (.+) and p = (.+)$/u', $c, $m), $c);
                        return ($m[1] === 'second') === ($wb > $wa) && $this->near($this->num($m[2]), $A['p']) && $this->near($this->num($m[3]), $B['p']);
                    });
                    return;
                case 'two':
                    // Two parabolas with the vertex at the origin: p is how far the focus is from the vertex.
                    [$p1, $p2] = $g['p'];
                    $this->assertStringContainsString('p = ' . str_replace('-', '−', (string)$p1), $p['prompt']);
                    $this->assertStringContainsString('p = ' . str_replace('-', '−', (string)$p2), $p['prompt']);
                    $made = [];
                    foreach ([$p1, $p2] as $q) {
                        [$F, $line] = [[0.0, (float)$q], ['y', (float)-$q]];
                        $this->assertTrue($this->near($this->nearest($F, $line), [0.0, 0.0], 1e-5));
                        $made[] = [$F, $line];
                    }
                    if ($g['ask'] === 'ratio') {
                        $this->assertStringContainsString('latus rectum', $p['prompt']);
                        $this->typedIs($p, $this->chord(...$made[1]) / $this->chord(...$made[0]), 1e-6);
                    } else {
                        $this->assertStringContainsString("their {$g['ask']}?", $p['prompt']);
                        $this->typedIs($p, $g['ask'] === 'foci' ? $this->toPoint($made[0][0], $made[1][0]) : abs($made[0][1][1] - $made[1][1][1]));
                    }
                    return;
                case 'on':
                    $this->onThePage($p, ['focus', 'directrix']);
                    [$F, $line, $Q] = [$this->point($g['focus']), $this->line($g['directrix']), $this->point($g['point'])];
                    $this->assertGreaterThan(0.5, $this->toLine($F, $line));
                    [$toFocus, $toLine] = [$this->toPoint($Q, $F), $this->toLine($Q, $line)];
                    $this->onlyTheMarkedOne($p, function (string $c) use ($toFocus, $toLine): bool {
                        if (preg_match('/^Yes: both distances are (\d+)$/', $c, $m) === 1) {
                            return $this->near($toFocus, $toLine) && $this->near((float)$m[1], $toFocus);
                        }
                        $this->assertSame(1, preg_match('/^No: it is (\d+) from the focus and (\d+) from the directrix$/', $c, $m), $c);
                        return !$this->near($toFocus, $toLine) && $this->near((float)$m[1], $toFocus) && $this->near((float)$m[2], $toLine);
                    });
                    return;
                case 'at distance':
                    $M = $this->model($g['eq']);
                    $this->assertStringContainsString("is {$g['n']} units from the focus. What is its {$g['var']}-coordinate?", $p['prompt']);
                    $this->assertSame($M['lin'], $g['var']);
                    // out along the parabola from the vertex until the focus is that far away
                    $t = $this->crossing(fn(float $t): float => $this->toPoint($this->equidistant($M['F'], $M['L'], $t), $M['F']) - $g['n']);
                    $this->assertGreaterThan(1e-6, $t);
                    $P = $this->equidistant($M['F'], $M['L'], $t);
                    $this->assertTrue($this->on($g['eq'], $P));
                    $this->typedIs($p, $g['var'] === 'y' ? $P[1] : $P[0], 1e-6);
                    return;
                case 'derive':
                    // The distance equation of the page is that of a focus and a directrix; the answer is the same parabola.
                    [$F, $line] = [$this->point($g['focus']), $this->line($g['directrix'])];
                    $this->assertTrue($this->isParabola($g['distance'], $F, $line), $g['distance']);
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isParabola($c, $F, $line) && $this->fits($c, $F, $line));
                    return;
                case 'distance equation':
                    $this->onThePage($p, ['focus', 'directrix']);
                    [$F, $line] = [$this->point($g['focus']), $this->line($g['directrix'])];
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isParabola($c, $F, $line));
                    return;
                case 'dish':
                    // Vertex at the origin, opening up: the rim, half the width across and the depth up, is as far from the focus as from the directrix.
                    $this->assertStringContainsString("{$g['width']} ", $p['prompt']);
                    $this->assertSame(2 * $g['half'], $g['width']);
                    $this->assertMatchesRegularExpression("/ wide and {$g['depth']} \\w+ deep\\./", $p['prompt']);
                    $rim = [(float)$g['half'], (float)$g['depth']];
                    if ($g['ask'] === 'point') {
                        $this->onlyTheMarkedOne($p, function (string $c) use ($rim): bool {
                            $F = $this->point($c);
                            return $this->near($F[0], 0.0) && $F[1] > 0 && $this->equallyFar($rim, $F, ['y', -$F[1]]);
                        });
                    } else {
                        $this->typedIs($p, $this->crossing(fn(float $q): float => $this->toPoint($rim, [0.0, $q]) - $this->toLine($rim, ['y', -$q])), 1e-6);
                    }
                    return;
                case 'arch':
                    // Vertex at the top, the origin: the foot of the arch, half the width across and the height down, is on it.
                    $this->assertSame(2 * $g['half'], $g['width']);
                    $this->assertMatchesRegularExpression("/is {$g['width']} \\w+ wide at ground level and {$g['height']} \\w+ high at its center\\./", $p['prompt']);
                    $foot = [(float)$g['half'], (float)-$g['height']];
                    if ($g['ask'] === 'equation') {
                        $this->onlyTheMarkedOne($p, function (string $c) use ($foot): bool {
                            $M = $this->model($c);
                            return $this->near($M['V'], [0.0, 0.0], 1e-5) && $M['opens'] === 'down' && $this->on($c, $foot) && $this->on($c, [-$foot[0], $foot[1]]) && $this->equallyFar($foot, $M['F'], $M['L']);
                        });
                        return;
                    }
                    // its focus, q below the top
                    $q = $this->crossing(fn(float $q): float => $this->toPoint($foot, [0.0, -$q]) - $this->toLine($foot, ['y', $q]));
                    if ($g['ask'] === 'focus') {
                        $this->typedIs($p, $q, 1e-6);
                    } else {
                        $this->assertMatchesRegularExpression("/How high is the arch {$g['at']} \\w+ from its center/", $p['prompt']);
                        $this->assertLessThan($g['half'], $g['at']);
                        $this->typedIs($p, $g['height'] + $this->equidistant([0.0, -$q], ['y', $q], (float)$g['at'])[1], 1e-6);
                    }
                    return;
                case 'reflector':
                    $this->assertStringContainsString("its focus {$g['far']} cm from the vertex", $p['prompt']);
                    $this->assertEqualsWithDelta($g['p'], $this->num($g['far']), 1e-12);
                    $this->assertStringContainsString(['up' => 'opens upward', 'down' => 'opens downward', 'left' => 'opens to the left', 'right' => 'opens to the right'][$g['opens']], $p['prompt']);
                    $q = (float)$g['p'];
                    [$F, $line] = ['up' => [[0.0, $q], ['y', -$q]], 'down' => [[0.0, -$q], ['y', $q]], 'right' => [[$q, 0.0], ['x', -$q]], 'left' => [[-$q, 0.0], ['x', $q]]][$g['opens']];
                    $this->assertSame($g['opens'], $this->direction($F, $line));
                    $this->assertTrue($this->near($this->nearest($F, $line), [0.0, 0.0], 1e-5));
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isParabola($c, $F, $line) && $this->fits($c, $F, $line));
                    return;
                case 'through':
                    // A focus and a directrix: the axis is the one named, the vertex is the origin, and the point is equally far from both.
                    $this->assertStringContainsString('with a ' . ($g['axis'] === 'y' ? 'vertical' : 'horizontal') . ' axis', $p['prompt']);
                    $Q = $this->point($g['point']);
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g, $Q): bool {
                        $this->assertSame(1, preg_match('/^focus (\(.+\)), directrix (.+)$/u', $c, $m), $c);
                        [$F, $line] = [$this->point($m[1]), $this->line($m[2])];
                        return $line[0] === $g['axis'] && $this->near($this->nearest($F, $line), [0.0, 0.0], 1e-5) && $this->equallyFar($Q, $F, $line);
                    });
                    return;
            }
            $this->fail("nothing checks '{$g['t']}'");
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }
}
