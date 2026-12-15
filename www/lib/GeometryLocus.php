<?php
declare(strict_types=1);

/**
 * Units 9 and 10 of "Honors Geometry: Hardest Parts" (GeometryPuzzles):
 * locus and construction, and a little probability. The basic loci and the
 * constructions (what the steps make, and why they work) are in
 * GeometryBanks. Made here: loci and circles on the coordinate plane,
 * compound loci (how many points satisfy two conditions at once), the
 * parabola as a locus, the four centers of a triangle with numbers, and
 * "or" in probability. Each carries 'given', from which the tests count or
 * measure the answer again.
 */
trait GeometryLocus {

    private static function signed(int $v): string {
        return $v < 0 ? '−' . abs($v) : (string)$v;
    }

    /** "(x − 3)² + (y + 2)² = 25": the circle with center (h, k) and radius² $r2. */
    private static function circleEquation(int $h, int $k, int $r2): string {
        $part = static fn(string $v, int $c): string => $c === 0 ? $v . '²' : '(' . $v . ($c > 0 ? ' − ' : ' + ') . abs($c) . ')²';
        return $part('x', $h) . ' + ' . $part('y', $k) . ' = ' . $r2;
    }

    private static function gen_locus_coordinate(): ?array {
        [$h, $k] = [self::r(-6, 6), self::r(-6, 6)];
        $r = self::r(2, 9);
        switch (self::r(1, 10)) {
            case 1:
                // A fixed distance from a vertical or a horizontal line: two lines.
                $d = self::r(1, 6);
                $v = self::pick(['x', 'y']);
                $w = $v === 'x' ? 'y' : 'x';
                // Each answer is a set of lines, told apart as a set: "x = −5 or x = 5" is the same locus whichever is written first.
                $lines = static function (string $var, array $values): array {
                    $values = array_values(array_unique($values));
                    sort($values);
                    return [implode(' or ', array_map(static fn(int $c): string => "$var = " . self::signed($c), $values)), [$var, $values]];
                };
                [$right, $rightKey] = $lines($v, [$h - $d, $h + $d]);
                return self::choices('distance from a line', "What is the locus of points " . self::units($d) . " from the line $v = " . self::signed($h) . '?', $right, $rightKey,
                    [$lines($v, [$h + $d]), $lines($w, [$h - $d, $h + $d]), $lines($v, [$d, -$d]), ['x² + y² = ' . $d * $d, 'circle'], $lines($v, [$h - $d]), $lines($v, [$h * $d]), $lines($v, [$h - 2 * $d, $h + 2 * $d])],
                    null, ['locus' => 'distance from a line', 'v' => $v, 'c' => $h, 'd' => $d]);
            case 2:
                // Equidistant from two points on a horizontal or a vertical line: the perpendicular bisector.
                $half = self::r(1, 5);
                $v = self::pick(['x', 'y']);
                $a = $v === 'x' ? self::pt($h - $half, $k) : self::pt($k, $h - $half);
                $b = $v === 'x' ? self::pt($h + $half, $k) : self::pt($k, $h + $half);
                $w = $v === 'x' ? 'y' : 'x';
                return self::mc('equidistant from two points', "What is the locus of points equidistant from $a and $b?", "$v = " . self::signed($h),
                    ["$w = " . self::signed($k), "$w = " . self::signed($h), "$v = " . self::signed($k), "$v = " . self::signed($h - $half) . " or $v = " . self::signed($h + $half), 'A circle with diameter between the two points',
                     "$v = " . self::signed(2 * $h)], null, ['locus' => 'equidistant from two points', 'v' => $v, 'mid' => $h, 'other' => $k, 'half' => $half]);
            case 3:
                // Equidistant from two parallel lines: the line midway.
                $half = self::r(1, 5);
                $v = self::pick(['x', 'y']);
                return self::mc('equidistant from parallel lines', "What is the locus of points equidistant from the lines $v = " . self::signed($h - $half) . " and $v = " . self::signed($h + $half) . '?', "$v = " . self::signed($h),
                    ["$v = " . self::signed($half), ($v === 'x' ? 'y' : 'x') . ' = ' . self::signed($h), "$v = " . self::signed(2 * $h), "$v = " . self::signed($h - 2 * $half) . " or $v = " . self::signed($h + 2 * $half),
                     "$v = " . self::signed($h + 1), "$v = " . self::signed(-$h)], null, ['locus' => 'midline', 'v' => $v, 'lo' => $h - $half, 'hi' => $h + $half]);
            case 4:
                return self::mc('equidistant from the axes', 'What is the locus of points equidistant from the x-axis and the y-axis?', 'y = x or y = −x', ['y = x', 'x = 0 or y = 0', 'x² + y² = 1', 'y = −x', 'The origin only'],
                    null, ['locus' => 'axes']);
            case 5:
                // A fixed distance from a point: a circle.
                return self::mc('circle equation', "What is the locus of points $r units from the point " . self::pt($h, $k) . '?', self::circleEquation($h, $k, $r * $r),
                    [self::circleEquation(-$h, -$k, $r * $r), self::circleEquation($h, $k, $r), self::circleEquation($h, $k, 2 * $r), self::circleEquation($k, $h, $r * $r), self::circleEquation(-$h, -$k, $r),
                     self::circleEquation($h, -$k, $r * $r)], null, ['locus' => 'circle', 'h' => $h, 'k' => $k, 'r' => $r]);
            case 6:
                return self::typed('radius', 'What is the radius of the circle ' . self::circleEquation($h, $k, $r * $r) . '?', $r, null, ['locus' => 'circle', 'h' => $h, 'k' => $k, 'r' => $r, 'ask' => 'radius']);
            case 7:
                if ($h === 0 && $k === 0) {
                    return null;
                }
                return self::mc('center', 'What is the center of the circle ' . self::circleEquation($h, $k, $r * $r) . '?', self::pt($h, $k),
                    [self::pt(-$h, -$k), self::pt($k, $h), self::pt($h, -$k), self::pt(-$h, $k), self::pt(-$k, -$h), self::pt(0, 0)], null, ['locus' => 'circle', 'h' => $h, 'k' => $k, 'r' => $r, 'ask' => 'center']);
            case 8:
            case 9:
                // Completing the square: x² + y² + Dx + Ey + F = 0, with D and E even.
                $term = static fn(int $c, string $v): string => $c === 0 ? '' : ($c < 0 ? ' − ' : ' + ') . (abs($c) === 1 ? '' : abs($c)) . $v;
                $f = $h * $h + $k * $k - $r * $r;
                $equation = 'x² + y²' . $term(-2 * $h, 'x') . $term(-2 * $k, 'y') . ($f === 0 ? '' : ($f < 0 ? ' − ' : ' + ') . abs($f)) . ' = 0';
                if ($h === 0 && $k === 0) {
                    return null;
                }
                $given = ['locus' => 'general circle', 'D' => -2 * $h, 'E' => -2 * $k, 'F' => $f];
                if (self::r(1, 2) === 1) {
                    return self::typed('complete the square, radius', "What is the radius of the circle $equation? (Complete the square.)", $r, null, $given + ['ask' => 'radius']);
                }
                return self::mc('complete the square, center', "What is the center of the circle $equation? (Complete the square.)", self::pt($h, $k),
                    [self::pt(-$h, -$k), self::pt(2 * $h, 2 * $k), self::pt(-2 * $h, -2 * $k), self::pt($k, $h), self::pt($h, -$k), self::pt(-$h, $k)], null, $given + ['ask' => 'center']);
            default:
                // A tangent is perpendicular to the radius at the point of tangency.
                [$p, $q, $c] = self::pick([[3, 4, 5], [4, 3, 5], [6, 8, 10], [8, 6, 10], [5, 12, 13], [12, 5, 13]]);
                [$sx, $sy] = [self::pick([1, -1]), self::pick([1, -1])];
                [$x, $y] = [$h + $sx * $p, $k + $sy * $q];
                return self::typed('tangent slope', 'A circle has center ' . self::pt($h, $k) . ' and passes through ' . self::pt($x, $y) . '. What is the slope of the line tangent to the circle at that point?',
                    self::frac(-$sx * $p, $sy * $q), null, ['locus' => 'tangent slope', 'h' => $h, 'k' => $k, 'x' => $x, 'y' => $y]);
        }
    }

    /** How many points a circle of radius $d has in common with a line at distance $k from its center. */
    private static function circleMeetsLine(int $d, int $k): int {
        return $k < $d ? 2 : ($k === $d ? 1 : 0);
    }

    /** "1 unit", "5 units". */
    private static function units(int $n): string {
        return $n . ($n === 1 ? ' unit' : ' units');
    }

    private static function gen_locus_compound(): ?array {
        $ask = 'How many points are ';
        switch (self::r(1, 9)) {
            case 1:
                // d from a point, and e from a line that is k from the point: a circle and two parallel lines.
                [$d, $e, $k] = [self::r(2, 8), self::r(1, 6), self::r(1, 9)];
                $count = self::circleMeetsLine($d, abs($k - $e)) + self::circleMeetsLine($d, $k + $e);
                return self::typed('point and line ' . $count, "Point P is " . self::units($k) . " from line m. {$ask}" . self::units($d) . " from P and also " . self::units($e) . " from m?", $count, null, ['locus' => 'point and line', 'd' => $d, 'e' => $e, 'k' => $k]);
            case 2:
                // Equidistant from two parallel lines 2m apart, and d from a point on one of them: the midline and a circle.
                [$m, $d] = [self::r(1, 6), self::r(1, 8)];
                $count = self::circleMeetsLine($d, $m);
                return self::typed('parallel lines and a point ' . $count, 'Two parallel lines are ' . self::units(2 * $m) . " apart, and point P is on one of them. {$ask}equidistant from the two lines and also " . self::units($d) . " from P?", $count, null,
                    ['locus' => 'parallel lines and a point', 'm' => $m, 'd' => $d]);
            case 3:
                // Equidistant from A and B, and d from A: the perpendicular bisector and a circle.
                [$m, $d] = [self::r(1, 6), self::r(1, 8)];
                $count = self::circleMeetsLine($d, $m);
                return self::typed('two points ' . $count, 'Points A and B are ' . self::units(2 * $m) . " apart. {$ask}equidistant from A and B and also " . self::units($d) . " from A?", $count, null, ['locus' => 'two points', 'm' => $m, 'd' => $d]);
            case 4:
                // d from A and e from B: two circles.
                [$d, $e, $k] = [self::r(2, 8), self::r(1, 7), self::r(1, 12)];
                $count = $k > $d + $e || $k < abs($d - $e) ? 0 : ($k === $d + $e || $k === abs($d - $e) ? 1 : 2);
                if ($d === $e && $k === 0) {
                    return null;
                }
                return self::typed('two circles ' . $count, "Points A and B are " . self::units($k) . " apart. {$ask}" . self::units($d) . " from A and also " . self::units($e) . " from B?", $count, null, ['locus' => 'two circles', 'd' => $d, 'e' => $e, 'k' => $k]);
            case 5:
                $d = self::r(2, 9);
                return self::typed('intersecting lines', "Two lines intersect at point P. {$ask}equidistant from the two lines and also " . self::units($d) . " from P?", 4, null, ['locus' => 'intersecting lines', 'd' => $d]);
            case 6:
                $d = self::r(1, 9);
                return self::typed('line and two points', "Points A and B are on line m. {$ask}" . self::units($d) . " from m and also equidistant from A and B?", 2, null, ['locus' => 'line and two points', 'd' => $d]);
            case 7:
                // On the coordinate plane: d from the origin and e from an axis.
                [$d, $e] = [self::r(2, 9), self::r(1, 9)];
                $axis = self::pick(['x', 'y']);
                $count = 2 * self::circleMeetsLine($d, $e);
                return self::typed('origin and axis ' . $count, "{$ask}" . self::units($d) . " from the origin and also " . self::units($e) . " from the $axis-axis?", $count, null, ['locus' => 'origin and axis', 'd' => $d, 'e' => $e]);
            case 8:
                // d from the origin and on a given line x = c.
                [$d, $c] = [self::r(2, 9), self::r(-9, 9)];
                $count = self::circleMeetsLine($d, abs($c));
                return self::typed('origin and line ' . $count, "{$ask}" . self::units($d) . " from the origin and also on the line x = " . self::signed($c) . '?', $count, null, ['locus' => 'origin and line', 'd' => $d, 'c' => $c]);
            default:
                // Equidistant from two parallel lines, and from two points on one of them: one point.
                return self::typed('midline and bisector', "Points A and B lie on one of two parallel lines. {$ask}equidistant from the two lines and also equidistant from A and B?", 1, null, ['locus' => 'midline and bisector']);
        }
    }

    private static function gen_locus_parabola(): ?array {
        $kind = self::r(1, 8);
        if ($kind <= 2) {
            return self::bank('geo_locus_parabola');
        }
        $p = self::pick([1, 2, 3, 4, 5, -1, -2, -3]);
        $up = self::r(1, 3) !== 1;         // opens up or down (x² = 4py); else right or left (y² = 4px)
        $equation = static fn(int $c): string => ($up ? 'x²' : 'y²') . ' = ' . self::signed($c) . ($up ? 'y' : 'x');
        $focus = $up ? self::pt(0, $p) : self::pt($p, 0);
        $directrix = ($up ? 'y' : 'x') . ' = ' . self::signed(-$p);
        $given = ['locus' => 'parabola', 'p' => $p, 'up' => $up];
        if ($kind === 3) {
            return self::mc('equation', "A parabola is the locus of points equidistant from the point $focus and the line $directrix. What is its equation?", $equation(4 * $p),
                [$equation($p), $equation(2 * $p), $equation(-4 * $p), ($up ? 'y²' : 'x²') . ' = ' . self::signed(4 * $p) . ($up ? 'x' : 'y'), $equation(8 * $p), ($up ? 'y²' : 'x²') . ' = ' . self::signed($p) . ($up ? 'x' : 'y')],
                null, $given + ['ask' => 'equation']);
        }
        if ($kind === 4) {
            $wrong = $up ? [self::pt($p, 0), self::pt(0, -$p), self::pt(0, 4 * $p), self::pt(0, 2 * $p), self::pt(4 * $p, 0), self::pt(0, 0)] : [self::pt(0, $p), self::pt(-$p, 0), self::pt(4 * $p, 0), self::pt(2 * $p, 0), self::pt(0, 4 * $p), self::pt(0, 0)];
            return self::mc('focus', 'What is the focus of the parabola ' . $equation(4 * $p) . '?', $focus, $wrong, null, $given + ['ask' => 'focus']);
        }
        if ($kind === 5) {
            $v = $up ? 'y' : 'x';
            $w = $up ? 'x' : 'y';
            return self::mc('directrix', 'What is the directrix of the parabola ' . $equation(4 * $p) . '?', $directrix,
                ["$v = " . self::signed($p), "$w = " . self::signed(-$p), "$v = " . self::signed(-4 * $p), "$v = " . self::signed(4 * $p), "$w = " . self::signed($p), "$v = 0"], null, $given + ['ask' => 'directrix']);
        }
        if ($kind === 6) {
            // The vertex is halfway between the focus and the directrix.
            [$h, $k] = [self::r(-5, 5), self::r(-5, 5)];
            $q = self::r(1, 4);
            return self::mc('vertex', 'A parabola has focus ' . self::pt($h, $k + $q) . ' and directrix y = ' . self::signed($k - $q) . '. Where is its vertex?', self::pt($h, $k),
                [self::pt($h, $k + $q), self::pt($h, $k - $q), self::pt($k, $h), self::pt(0, $k), self::pt($h, 0), self::pt($h, $k + 2 * $q)], null, ['locus' => 'vertex', 'h' => $h, 'k' => $k, 'q' => $q]);
        }
        if ($kind === 7) {
            // A point of the parabola is as far from the focus as from the directrix.
            $q = self::r(1, 4);
            $x = 2 * $q * self::r(1, 3);
            $y = intdiv($x * $x, 4 * $q);
            return self::typed('distance to focus', 'A parabola has focus ' . self::pt(0, $q) . ' and directrix y = ' . self::signed(-$q) . ". The point ($x, $y) is on it. How far is that point from the focus?", $y + $q, null,
                ['locus' => 'focal distance', 'q' => $q, 'x' => $x, 'y' => $y]);
        }
        $q = self::r(1, 4);
        $x = 2 * $q * self::r(1, 3);
        return self::typed('point on the parabola', 'A parabola has focus ' . self::pt(0, $q) . ' and directrix y = ' . self::signed(-$q) . ". A point on it has x-coordinate $x. What is its y-coordinate?", intdiv($x * $x, 4 * $q), null,
            ['locus' => 'parabola point', 'q' => $q, 'x' => $x]);
    }

    private static function gen_const_centers(): ?array {
        $kind = self::r(1, 9);
        if ($kind <= 4) {
            return self::bank('geo_const_centers');
        }
        if ($kind === 5) {
            // The centroid is the average of the vertices.
            $g = [self::r(-4, 5), self::r(-4, 5)];
            $a = [self::r(-8, 8), self::r(-8, 8)];
            $b = [self::r(-8, 8), self::r(-8, 8)];
            $c = [3 * $g[0] - $a[0] - $b[0], 3 * $g[1] - $a[1] - $b[1]];
            if (max(abs($c[0]), abs($c[1])) > 12 || ($b[0] - $a[0]) * ($c[1] - $a[1]) === ($b[1] - $a[1]) * ($c[0] - $a[0])) {
                return null;
            }
            $mid = [intdiv($a[0] + $b[0], 2), intdiv($a[1] + $b[1], 2)];
            return self::mc('centroid', 'A triangle has vertices ' . self::pt(...$a) . ', ' . self::pt(...$b) . ' and ' . self::pt(...$c) . '. Where is its centroid?', self::pt(...$g),
                [self::pt($a[0] + $b[0] + $c[0], $a[1] + $b[1] + $c[1]), self::pt(...$mid), self::pt($g[1], $g[0]), self::pt($g[0] + 1, $g[1]), self::pt($g[0], $g[1] - 1), self::pt(-$g[0], -$g[1]), self::pt(0, 0)], null,
                ['center' => 'centroid', 'points' => [$a, $b, $c]]);
        }
        if ($kind === 6) {
            $third = self::r(2, 9);
            [$text, $answer] = self::pick([
                ['A median of a triangle is ' . 3 * $third . ' long. How far is the centroid from the VERTEX at the end of that median?', 2 * $third],
                ['A median of a triangle is ' . 3 * $third . ' long. How far is the centroid from the MIDPOINT of the side at the end of that median?', $third],
                ['The centroid of a triangle is ' . 2 * $third . ' from a vertex, measured along the median from that vertex. How long is that median?', 3 * $third],
            ]);
            return self::typed('two to one', $text, $answer, null, ['center' => 'two to one', 'third' => $third]);
        }
        [$p, $q, $c] = self::pick([[6, 8, 10], [5, 12, 13], [9, 12, 15], [8, 15, 17], [7, 24, 25], [12, 16, 20], [3, 4, 5], [20, 21, 29]]);
        if ($kind === 7) {
            if ($c % 2 === 1) {
                return self::typed('circumradius', "A right triangle has legs $p and $q. What is the radius of its circumscribed circle?", (string)($c / 2), null, ['center' => 'circumradius', 'legs' => [$p, $q]]);
            }
            return self::typed('circumradius', "A right triangle has legs $p and $q. What is the radius of its circumscribed circle?", intdiv($c, 2), null, ['center' => 'circumradius', 'legs' => [$p, $q]]);
        }
        if ($kind === 8) {
            // The inscribed circle of a right triangle: r = (a + b − c)/2.
            return self::typed('inradius', "A right triangle has legs $p and $q. What is the radius of its inscribed circle?", intdiv($p + $q - $c, 2), null, ['center' => 'inradius', 'legs' => [$p, $q]]);
        }
        // The circumcenter of a right triangle is the midpoint of its hypotenuse.
        [$u, $v] = [2 * self::r(1, 5), 2 * self::r(1, 5)];
        [$h, $k] = [self::r(-4, 4), self::r(-4, 4)];
        return self::mc('circumcenter of a right triangle', 'A triangle has vertices ' . self::pt($h, $k) . ', ' . self::pt($h + $u, $k) . ' and ' . self::pt($h, $k + $v) . '. Where is its circumcenter?',
            self::pt($h + intdiv($u, 2), $k + intdiv($v, 2)),
            [self::pt($h, $k), self::pt($h + $u, $k + $v), self::pt($h + intdiv($u, 2), $k), self::pt($h, $k + intdiv($v, 2)), self::pt($h + intdiv($u, 2) + 1, $k + intdiv($v, 2)), self::pt($k + intdiv($v, 2), $h + intdiv($u, 2))], null,
            ['center' => 'circumcenter', 'points' => [[$h, $k], [$h + $u, $k], [$h, $k + $v]]]);
    }

    // ---- probability --------------------------------------------------------------

    private static function gen_prob_or(): ?array {
        switch (self::r(1, 7)) {
            case 1:
            case 2:
                // A number from 1 to n: a multiple of a, or of b.
                $n = self::pick([20, 24, 30, 36, 40, 50, 60]);
                [$a, $b] = self::pick([[2, 3], [2, 5], [3, 4], [3, 5], [4, 6], [2, 7], [4, 5], [6, 9]]);
                $count = count(array_filter(range(1, $n), static fn(int $i): bool => $i % $a === 0 || $i % $b === 0));
                return self::typed('multiples', "A whole number from 1 to $n is chosen at random. What is the probability that it is a multiple of $a or a multiple of $b? (Type a fraction.)", self::frac($count, $n), null,
                    ['prob' => 'multiples', 'n' => $n, 'a' => $a, 'b' => $b]);
            case 3:
                // Two dice: a sum, or a double.
                $s = self::pick([4, 6, 8, 10, 7, 9]);
                $count = 0;
                for ($i = 1; $i <= 6; $i++) {
                    for ($j = 1; $j <= 6; $j++) {
                        $count += (int)($i + $j === $s || $i === $j);
                    }
                }
                return self::typed('dice', "Two dice are rolled. What is the probability that the sum is $s or the two dice show the same number? (Type a fraction.)", self::frac($count, 36), null, ['prob' => 'dice', 's' => $s]);
            case 4:
                [$what, $count] = self::pick([['a king or a heart', 16], ['a red card or a face card (jack, queen or king)', 32], ['a spade or an ace', 16], ['a face card (jack, queen or king) or a club', 22], ['a 7 or a red card', 28],
                                              ['a king or a queen', 8], ['a heart or a diamond', 26], ['a black card or a 10', 28]]);
                return self::typed('cards', "One card is drawn from a standard deck of 52. What is the probability that it is $what? (Type a fraction.)", self::frac($count, 52), null, ['prob' => 'cards', 'what' => $what]);
            case 5:
                // P(A or B) from P(A), P(B) and P(A and B), in hundredths.
                [$a, $b] = [self::r(20, 60), self::r(20, 60)];
                $both = self::r(5, min($a, $b) - 5);
                if ($a + $b - $both > 100) {
                    return null;
                }
                return self::typed('formula', "P(A) = 0.$a, P(B) = 0.$b and P(A and B) = " . sprintf('%.2f', $both / 100) . '. What is P(A or B)? (Type a decimal.)', rtrim(rtrim(sprintf('%.2f', ($a + $b - $both) / 100), '0'), '.'), null,
                    ['prob' => 'formula', 'a' => $a, 'b' => $b, 'both' => $both]);
            case 6:
                [$a, $b] = [self::r(20, 50), self::r(20, 45)];
                return self::typed('mutually exclusive', "Events A and B are mutually exclusive (they cannot both happen). P(A) = 0.$a and P(B) = 0.$b. What is P(A or B)? (Type a decimal.)", rtrim(rtrim(sprintf('%.2f', ($a + $b) / 100), '0'), '.'), null,
                    ['prob' => 'formula', 'a' => $a, 'b' => $b, 'both' => 0]);
            default:
                // The counting principle.
                [$a, $b, $c] = [self::r(2, 6), self::r(2, 6), self::r(2, 5)];
                return self::typed('counting principle', "A lunch is one of $a sandwiches, one of $b drinks and one of $c desserts. How many different lunches are possible?", $a * $b * $c, null, ['prob' => 'counting', 'counts' => [$a, $b, $c]]);
        }
    }
}
