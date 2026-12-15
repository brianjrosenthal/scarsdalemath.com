<?php
declare(strict_types=1);

/**
 * Unit 8 of "Honors Geometry: Hardest Parts" (GeometryPuzzles): coordinate
 * geometry. The equation of a perpendicular bisector, an altitude or a
 * median; proofs with numbers (what kind of quadrilateral or triangle, and
 * area); proofs with variables; and the proof, with coordinates, that an
 * angle inscribed in a semicircle is a right angle. Problems with numbers
 * carry 'given' (the points), from which the tests check the answer by
 * measuring.
 */
trait GeometryCoordinates {

    /** A fraction as it is printed: "3/4", "−5/2", "2". */
    private static function fracText(int $num, int $den): string {
        $text = self::frac($num, $den);
        return str_replace('-', '−', $text);
    }

    /**
     * The line through ($px/$pd, $py/$pd) with slope $sn/$sd ($sd 0: vertical), as it is written and as a key:
     * "y = −(2/3)x + 5", "y = 4", "x = −2". @return array{0:string,1:array}
     */
    private static function lineOf(int $px, int $py, int $pd, int $sn, int $sd): array {
        if ($sd === 0) {
            return ['x = ' . self::fracText($px, $pd), ['v', round($px / $pd, 6) + 0.0]];
        }
        // b = y − m·x = (py·sd − sn·px) / (pd·sd)
        [$bn, $bd] = [$py * $sd - $sn * $px, $pd * $sd];
        if ($bd < 0) {
            [$bn, $bd] = [-$bn, -$bd];
        }
        $key = ['l', round($sn / $sd, 6) + 0.0, round($bn / $bd, 6) + 0.0];
        if ($sn === 0) {
            return ['y = ' . self::fracText($bn, $bd), $key];
        }
        $m = self::frac($sn, $sd);
        $slope = $m === '1' ? 'x' : ($m === '-1' ? '−x' : (strpos($m, '/') === false ? str_replace('-', '−', $m) . 'x' : (str_starts_with($m, '-') ? '−(' . substr($m, 1) . ')x' : '(' . $m . ')x')));
        $b = self::frac($bn, $bd);
        return ['y = ' . $slope . ($bn === 0 ? '' : (str_starts_with($b, '-') ? ' − ' . substr($b, 1) : ' + ' . $b)), $key];
    }

    private static function pt(int $x, int $y): string {
        return '(' . ($x < 0 ? '−' . abs($x) : $x) . ', ' . ($y < 0 ? '−' . abs($y) : $y) . ')';
    }

    private static function gen_coord_lines(): ?array {
        $a = [self::r(-6, 6), self::r(-6, 6)];
        [$dx, $dy] = [2 * self::r(-3, 3), 2 * self::r(-3, 3)];
        if ($dx === 0 && $dy === 0) {
            return null;
        }
        $b = [$a[0] + $dx, $a[1] + $dy];
        $c = [self::r(-6, 8), self::r(-6, 8)];
        $m = [intdiv($a[0] + $b[0], 2), intdiv($a[1] + $b[1], 2)];
        // C must be off the line AB, and not straight above the midpoint in a way that makes two of the lines the same.
        if (($c[0] - $a[0]) * $dy === ($c[1] - $a[1]) * $dx) {
            return null;
        }
        $lines = [
            'perpendicular bisector' => self::lineOf($m[0], $m[1], 1, -$dx, $dy),
            'altitude' => self::lineOf($c[0], $c[1], 1, -$dx, $dy),
            'median' => self::lineOf($c[0], $c[1], 1, $m[1] - $c[1], $m[0] - $c[0]),
        ];
        $others = [self::lineOf($a[0], $a[1], 1, $dy, $dx), self::lineOf($m[0], $m[1], 1, $dy, $dx), self::lineOf($c[0], $c[1], 1, $dy, $dx), self::lineOf($m[0], $m[1], 1, $dx, $dy), self::lineOf($c[0], $c[1], 1, $dx, $dy),
                   self::lineOf($a[0], $a[1], 1, -$dx, $dy), self::lineOf($b[0], $b[1], 1, -$dx, $dy), self::lineOf($c[0], $c[1], 1, $b[1] - $c[1], $b[0] - $c[0])];
        $which = self::pick(array_keys($lines));
        foreach ([...array_values($lines), ...$others] as [$text]) {
            if (strlen($text) > 26) {
                return null;                // an equation with unwieldy fractions: another problem
            }
        }
        $what = ['perpendicular bisector' => 'the perpendicular bisector of AB', 'altitude' => 'the altitude from C (the line through C perpendicular to AB)', 'median' => 'the median from C (the line through C and the midpoint of AB)'][$which];
        $prompt = 'A' . self::pt(...$a) . ', B' . self::pt(...$b) . ' and C' . self::pt(...$c) . " are the vertices of a triangle.\nWhich is an equation of $what?";
        $wrong = [];
        foreach ([...array_values(array_diff_key($lines, [$which => 1])), ...self::shuffled($others)] as $line) {
            $wrong[] = $line;
        }
        // The other two special lines first, then lines with the usual slips.
        $taken = [json_encode($lines[$which][1]) => true];
        $four = [];
        foreach ($wrong as [$text, $key]) {
            if (!isset($taken[json_encode($key)]) && count($four) < 4) {
                $taken[json_encode($key)] = true;
                $four[] = [$text, $key];
            }
        }
        return self::choices($which, $prompt, $lines[$which][0], $lines[$which][1], $four, null, ['coord' => 'line', 'a' => $a, 'b' => $b, 'c' => $c, 'which' => $which]);
    }

    /** What kind of quadrilateral four points (in order) make: 'square', 'rectangle', 'rhombus', 'parallelogram', 'trapezoid' or 'other'. */
    public static function quadKind(array $p): string {
        $side = static fn(int $i): array => [$p[($i + 1) % 4][0] - $p[$i][0], $p[($i + 1) % 4][1] - $p[$i][1]];
        $cross = static fn(array $u, array $v): int => $u[0] * $v[1] - $u[1] * $v[0];
        $dot = static fn(array $u, array $v): int => $u[0] * $v[0] + $u[1] * $v[1];
        [$s0, $s1, $s2, $s3] = [$side(0), $side(1), $side(2), $side(3)];
        $parallel02 = $cross($s0, $s2) === 0;
        $parallel13 = $cross($s1, $s3) === 0;
        if ($parallel02 && $parallel13) {
            $right = $dot($s0, $s1) === 0;
            $equal = $dot($s0, $s0) === $dot($s1, $s1);
            return $right && $equal ? 'square' : ($right ? 'rectangle' : ($equal ? 'rhombus' : 'parallelogram'));
        }
        return $parallel02 || $parallel13 ? 'trapezoid' : 'other';
    }

    /** Twice the area of a polygon from its vertices in order (the shoelace formula). */
    private static function twiceArea(array $p): int {
        $sum = 0;
        foreach ($p as $i => $point) {
            $next = $p[($i + 1) % count($p)];
            $sum += $point[0] * $next[1] - $next[0] * $point[1];
        }
        return abs($sum);
    }

    /** Four points that make a quadrilateral of a kind, in order. */
    private static function someQuad(string $kind): array {
        $a = [self::r(-5, 3), self::r(-5, 3)];
        do {
            $u = [self::r(-4, 4), self::r(-4, 4)];
        } while ($u[0] === 0 && $u[1] === 0);
        $rot = [-$u[1], $u[0]];
        switch ($kind) {
            case 'square':
                $v = $rot;
                break;
            case 'rectangle':
                $k = self::pick([2, 3, -2]);
                $v = [$k * $rot[0], $k * $rot[1]];
                break;
            case 'rhombus':
                $v = self::pick([[$u[1], $u[0]], [-$u[0], $u[1]], [$u[0], -$u[1]]]);
                break;
            case 'parallelogram':
                $v = [self::r(-5, 5), self::r(-5, 5)];
                break;
            default:
                // A trapezoid: the side opposite AB is parallel to it and twice as long.
                $v = [self::r(-4, 4), self::r(1, 5)];
                $d = [$a[0] + $v[0], $a[1] + $v[1]];
                return [$a, [$a[0] + $u[0], $a[1] + $u[1]], [$d[0] + 2 * $u[0], $d[1] + 2 * $u[1]], $d];
        }
        return [$a, [$a[0] + $u[0], $a[1] + $u[1]], [$a[0] + $u[0] + $v[0], $a[1] + $u[1] + $v[1]], [$a[0] + $v[0], $a[1] + $v[1]]];
    }

    /** Whether four points in order go round a convex quadrilateral (no three in line, no crossing). */
    private static function convex(array $p): bool {
        $sign = 0;
        for ($i = 0; $i < 4; $i++) {
            [$a, $b, $c] = [$p[$i], $p[($i + 1) % 4], $p[($i + 2) % 4]];
            $cross = ($b[0] - $a[0]) * ($c[1] - $b[1]) - ($b[1] - $a[1]) * ($c[0] - $b[0]);
            if ($cross === 0 || ($sign !== 0 && ($cross > 0) !== ($sign > 0))) {
                return false;
            }
            $sign = $cross;
        }
        return true;
    }

    private static function gen_coord_proofs(): ?array {
        $kind = self::r(1, 8);
        if ($kind === 1) {
            return self::bank('geo_coord_proofs');
        }
        $names = ['A', 'B', 'C', 'D'];
        if ($kind <= 4) {
            $want = self::pick(['square', 'rectangle', 'rhombus', 'parallelogram', 'trapezoid']);
            $p = self::someQuad($want);
            if (!self::convex($p) || self::quadKind($p) !== $want || max(array_map(static fn(array $q): int => max(abs($q[0]), abs($q[1])), $p)) > 12) {
                return null;
            }
            $options = ['A parallelogram that is not a rectangle or a rhombus', 'A rectangle that is not a square', 'A rhombus that is not a square', 'A square', 'A trapezoid'];
            $listed = implode(', ', array_map(static fn(int $i): string => $names[$i] . self::pt(...$p[$i]), range(0, 3)));
            return ['given' => ['coord' => 'quad', 'points' => $p]]
                 + self::fixed('quadrilateral ' . $want, "Quadrilateral ABCD has vertices $listed.\nWhat kind of quadrilateral is it? (Use slopes and distances.)", $options,
                     ['parallelogram' => 0, 'rectangle' => 1, 'rhombus' => 2, 'square' => 3, 'trapezoid' => 4][$want], false);
        }
        if ($kind <= 6) {
            // A triangle: right or not, isosceles or not.
            $a = [self::r(-5, 4), self::r(-5, 4)];
            do {
                $u = [self::r(-4, 4), self::r(-4, 4)];
            } while ($u[0] === 0 && $u[1] === 0);
            $rot = [-$u[1], $u[0]];
            $want = self::pick(['right', 'right isosceles', 'isosceles', 'neither']);
            switch ($want) {
                case 'right':
                    $k = self::pick([2, 3, -2]);
                    [$b, $c] = [[$a[0] + $u[0], $a[1] + $u[1]], [$a[0] + $k * $rot[0], $a[1] + $k * $rot[1]]];
                    break;
                case 'right isosceles':
                    [$b, $c] = [[$a[0] + $u[0], $a[1] + $u[1]], [$a[0] + $rot[0], $a[1] + $rot[1]]];
                    break;
                case 'isosceles':
                    $k = self::pick([2, 3, -2]);
                    [$b, $c] = [[$a[0] + 2 * $u[0], $a[1] + 2 * $u[1]], [$a[0] + $u[0] + $k * $rot[0], $a[1] + $u[1] + $k * $rot[1]]];
                    break;
                default:
                    [$b, $c] = [[$a[0] + $u[0], $a[1] + $u[1]], [$a[0] + self::r(-5, 5), $a[1] + self::r(-5, 5)]];
            }
            $p = [$a, $b, $c];
            $sq = static fn(array $s, array $t): int => ($s[0] - $t[0]) ** 2 + ($s[1] - $t[1]) ** 2;
            $sides = [$sq($a, $b), $sq($b, $c), $sq($c, $a)];
            sort($sides);
            if (self::twiceArea($p) === 0 || max(array_map(static fn(array $q): int => max(abs($q[0]), abs($q[1])), $p)) > 12) {
                return null;
            }
            $isRight = $sides[0] + $sides[1] === $sides[2];
            $isIsosceles = $sides[0] === $sides[1] || $sides[1] === $sides[2];
            $options = ['A right triangle that is not isosceles', 'An isosceles triangle that is not a right triangle', 'An isosceles right triangle', 'Neither a right triangle nor isosceles', 'An equilateral triangle'];
            $right = $isRight ? ($isIsosceles ? 2 : 0) : ($isIsosceles ? 1 : 3);
            $listed = implode(', ', array_map(static fn(int $i): string => $names[$i] . self::pt(...$p[$i]), range(0, 2)));
            return ['given' => ['coord' => 'triangle', 'points' => $p]]
                 + self::fixed('triangle ' . $right, "△ABC has vertices $listed.\nWhat kind of triangle is it? (Use slopes and distances.)", $options, $right, false);
        }
        // Area from coordinates.
        if ($kind === 7) {
            $p = [[self::r(-5, 5), self::r(-5, 5)], [self::r(-5, 5), self::r(-5, 5)], [self::r(-5, 5), self::r(-5, 5)]];
            if (self::twiceArea($p) === 0) {
                return null;
            }
            $listed = implode(', ', array_map(static fn(int $i): string => $names[$i] . self::pt(...$p[$i]), range(0, 2)));
            return self::typed('triangle area', "What is the area of the triangle with vertices $listed?", (string)(self::twiceArea($p) / 2), null, ['coord' => 'area', 'points' => $p]);
        }
        $p = self::someQuad(self::pick(['parallelogram', 'trapezoid', 'rectangle', 'rhombus']));
        if (!self::convex($p) || max(array_map(static fn(array $q): int => max(abs($q[0]), abs($q[1])), $p)) > 12) {
            return null;
        }
        $listed = implode(', ', array_map(static fn(int $i): string => $names[$i] . self::pt(...$p[$i]), range(0, 3)));
        return self::typed('quadrilateral area', "What is the area of quadrilateral ABCD, with vertices (in order) $listed?", (string)(self::twiceArea($p) / 2), null, ['coord' => 'area', 'points' => $p]);
    }

    private static function gen_coord_inscribed(): ?array {
        if (self::r(1, 2) === 1) {
            return self::bank('geo_coord_inscribed');
        }
        // A point P on the circle x² + y² = c², with A and B the ends of the diameter along the x-axis.
        [$p, $q, $c] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [6, 8, 10], [7, 24, 25], [12, 16, 20], [9, 12, 15]]);
        [$x, $y] = self::pick([[$p, $q], [$q, $p], [-$p, $q], [-$q, $p], [$p, -$q], [-$p, -$q], [$q, -$p]]);
        $setting = 'The circle x² + y² = ' . $c * $c . ' has diameter AB, with A' . self::pt(-$c, 0) . ' and B' . self::pt($c, 0) . '. P' . self::pt($x, $y) . " is on the circle.\n";
        $given = ['coord' => 'semicircle', 'c' => $c, 'x' => $x, 'y' => $y];
        switch (self::r(1, 5)) {
            case 1:
                return self::typed('slope of PA', $setting . 'What is the slope of PA?', self::frac($y, $x + $c), null, $given + ['ask' => 'slope PA']);
            case 2:
                return self::typed('slope of PB', $setting . 'What is the slope of PB?', self::frac($y, $x - $c), null, $given + ['ask' => 'slope PB']);
            case 3:
                return self::typed('product of slopes', $setting . 'What is the product of the slopes of PA and PB?', -1, null, $given + ['ask' => 'product']);
            case 4:
                return self::typed('PA squared', $setting . 'What is PA² (the square of the distance from P to A)?', ($x + $c) ** 2 + $y * $y, null, $given + ['ask' => 'PA2']);
            default:
                return self::typed('sum of squares', $setting . 'What is PA² + PB²?', 4 * $c * $c, null, $given + ['ask' => 'sum']);
        }
    }
}
