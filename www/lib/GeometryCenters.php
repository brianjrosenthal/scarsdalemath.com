<?php
declare(strict_types=1);

/**
 * Unit 10 of "Honors Geometry: Hardest Parts" (GeometryPuzzles): the four
 * centers of a triangle, a level each (circumcenter, incenter, centroid,
 * orthocenter) and one of all four together. The facts (which lines meet
 * there, what it is equidistant from, where it lies) are in GeometryBanks;
 * made here are the problems with numbers. Each carries 'given' (under
 * 'center', what kind of problem it is), from which the tests find the
 * center again from its definition and measure.
 */
trait GeometryCenters {

    /** The points with whole coordinates at distance √$r2 from the origin. @return array<int,array{0:int,1:int}> */
    private static function latticeCircle(int $r2): array {
        $points = [];
        $max = (int)floor(sqrt($r2));
        for ($x = -$max; $x <= $max; $x++) {
            for ($y = -$max; $y <= $max; $y++) {
                if ($x * $x + $y * $y === $r2) {
                    $points[] = [$x, $y];
                }
            }
        }
        return $points;
    }

    /** "(1, 2), (3, 4) and (5, 6)". @param array<int,array{0:int,1:int}> $points */
    private static function vertices(array $points): string {
        $text = array_map(static fn(array $p): string => self::pt($p[0], $p[1]), $points);
        return $text[0] . ', ' . $text[1] . ' and ' . $text[2];
    }

    /** Wrong answers for a point: [how it is written, the point]. @param array<int,array{0:int,1:int}> $points */
    private static function wrongPoints(array $points): array {
        return array_map(static fn(array $p): array => [self::pt($p[0], $p[1]), [$p[0], $p[1]]], $points);
    }

    /** Three angles of a triangle of the kind asked for ('acute', 'right', 'obtuse'), in no order. @return int[] */
    private static function anglesOf(string $type): array {
        if ($type === 'acute') {
            $a = self::r(50, 80);
            $b = self::r(50, 80);
        } elseif ($type === 'right') {
            $a = 90;
            $b = self::r(20, 70);
        } else {
            $a = self::r(95, 140);
            $b = self::r(15, 180 - $a - 15);
        }
        return self::shuffled([$a, $b, 180 - $a - $b]);
    }

    /** Where a center is, from the angles of the triangle: inside, on it, or outside. */
    private static function whereQuestion(string $center): array {
        $type = self::pick(['acute', 'right', 'obtuse']);
        [$a, $b, $c] = self::anglesOf($type);
        $options = ['Inside the triangle', 'At the midpoint of the longest side', 'Outside the triangle', 'At the vertex of the largest angle', 'At the midpoint of the shortest side'];
        $right = $type === 'acute' ? 0 : ($type === 'obtuse' ? 2 : ($center === 'circumcenter' ? 1 : 3));
        return self::fixed("where is the $center, $type", "A triangle has angles of {$a}°, {$b}° and {$c}°. Where is its $center?", $options, $right, false)
             + ['given' => ['center' => 'where', 'which' => $center, 'angles' => [$a, $b, $c]]];
    }

    // ---- the circumcenter ---------------------------------------------------------

    private static function gen_center_circum(): ?array {
        $kind = self::r(1, 10);
        if ($kind <= 3) {
            return self::bank('geo_center_circum');
        }
        [$h, $k] = [self::r(-4, 4), self::r(-4, 4)];
        if ($kind === 4) {
            // The circumcenter of a right triangle is the midpoint of its hypotenuse.
            [$u, $v] = [2 * self::r(1, 5) * self::pick([1, -1]), 2 * self::r(1, 5) * self::pick([1, -1])];
            $points = self::shuffled([[$h, $k], [$h + $u, $k], [$h, $k + $v]]);
            [$mx, $my] = [$h + intdiv($u, 2), $k + intdiv($v, 2)];
            return self::choices('circumcenter of a right triangle', 'A triangle has vertices ' . self::vertices($points) . '. Where is its circumcenter?', self::pt($mx, $my), [$mx, $my],
                self::wrongPoints([[$h, $k], [$h + $u, $k + $v], [$mx, $k], [$h, $my], [$mx + 1, $my], [$my, $mx], [$mx, $my - 1]]), null, ['center' => 'circumcenter', 'points' => $points]);
        }
        if ($kind === 5 || $kind === 6) {
            // Any triangle: three points with whole coordinates on a circle about (h, k), no two of them opposite (that would be a right triangle).
            $r2 = self::pick($kind === 5 ? [25, 50, 65, 85, 100, 125] : [25, 100, 169]);
            $on = self::shuffled(self::latticeCircle($r2));
            [$p, $q, $s] = [$on[0], $on[1], $on[2]];
            foreach ([[$p, $q], [$p, $s], [$q, $s]] as [$one, $other]) {
                if ($one[0] === -$other[0] && $one[1] === -$other[1]) {
                    return null;
                }
            }
            $points = array_map(static fn(array $t): array => [$h + $t[0], $k + $t[1]], [$p, $q, $s]);
            if ($kind === 6) {
                return self::typed('circumradius from points', 'The circumcenter of the triangle with vertices ' . self::vertices($points) . ' is ' . self::pt($h, $k) . '. What is the radius of its circumscribed circle?',
                    (int)round(sqrt($r2)), null, ['center' => 'circumradius points', 'points' => $points]);
            }
            [$a, $b, $c] = $points;
            $third = [intdiv($a[0] + $b[0] + $c[0], 3), intdiv($a[1] + $b[1] + $c[1], 3)];
            return self::choices('circumcenter', 'A triangle has vertices ' . self::vertices($points) . '. Where is its circumcenter? (It is the point equally far from all three.)', self::pt($h, $k), [$h, $k],
                self::wrongPoints([$third, [intdiv($a[0] + $b[0], 2), intdiv($a[1] + $b[1], 2)], [intdiv($b[0] + $c[0], 2), intdiv($b[1] + $c[1], 2)], [$k, $h], [$h + 1, $k], [$h, $k - 1], [-$h, -$k], [$h - 1, $k + 1], [0, 0]]),
                null, ['center' => 'circumcenter', 'points' => $points]);
        }
        if ($kind === 7) {
            [$p, $q, $c] = self::pick([[6, 8, 10], [5, 12, 13], [9, 12, 15], [8, 15, 17], [7, 24, 25], [12, 16, 20], [3, 4, 5], [20, 21, 29]]);
            return self::typed('circumradius', "A right triangle has legs $p and $q. What is the radius of its circumscribed circle?", $c % 2 === 1 ? (string)($c / 2) : intdiv($c, 2), null, ['center' => 'circumradius', 'legs' => [$p, $q]]);
        }
        if ($kind === 8) {
            // The angle at the circumcenter is a central angle: twice the inscribed angle on the same arc.
            $alpha = self::r(35, 85);
            if (self::r(1, 2) === 1) {
                return self::typed('angle at the circumcenter', "O is the circumcenter of acute triangle ABC, and ∠BAC = {$alpha}°. How many degrees is ∠BOC?", 2 * $alpha, null, ['center' => 'circum angle', 'alpha' => $alpha, 'ask' => 'BOC']);
            }
            return self::typed('base angle at the circumcenter', "O is the circumcenter of acute triangle ABC, and ∠BAC = {$alpha}°. How many degrees is ∠OBC?", 90 - $alpha, null, ['center' => 'circum angle', 'alpha' => $alpha, 'ask' => 'OBC']);
        }
        if ($kind === 9) {
            return self::whereQuestion('circumcenter');
        }
        $n = self::r(1, 8);
        return self::value('circumradius of an equilateral triangle', 'An equilateral triangle has sides of length ' . 3 * $n . '. What is the radius of its circumscribed circle?', $n * sqrt(3), self::surdText($n, 1, 3),
            ['center' => 'equilateral', 'side' => 3 * $n, 'ask' => 'R'], 'like 5√3');
    }

    // ---- the incenter -------------------------------------------------------------

    /** Triangles with whole sides and a whole area: [a, b, c, area]. */
    private static function heronian(): array {
        return [[13, 14, 15, 84], [10, 10, 12, 48], [5, 5, 6, 12], [5, 5, 8, 12], [13, 13, 10, 60], [7, 15, 20, 42], [9, 10, 17, 36], [13, 20, 21, 126], [10, 17, 21, 84], [11, 13, 20, 66],
                [12, 17, 25, 90], [8, 15, 17, 60], [4, 13, 15, 24], [13, 13, 24, 60], [25, 25, 14, 168], [15, 15, 18, 108]];
    }

    private static function gen_center_in(): ?array {
        $kind = self::r(1, 11);
        if ($kind <= 3) {
            return self::bank('geo_center_in');
        }
        if ($kind === 4) {
            // The inscribed circle of a right triangle: r = (a + b − c)/2.
            [$p, $q, $c] = self::pick([[6, 8, 10], [5, 12, 13], [9, 12, 15], [8, 15, 17], [7, 24, 25], [12, 16, 20], [3, 4, 5], [20, 21, 29]]);
            return self::typed('inradius', "A right triangle has legs $p and $q. What is the radius of its inscribed circle?", intdiv($p + $q - $c, 2), null, ['center' => 'inradius', 'legs' => [$p, $q]]);
        }
        if ($kind === 5 || $kind === 6) {
            // Area = ½ · r · perimeter.
            [$a, $b, $c, $area] = self::pick(self::heronian());
            $perimeter = $a + $b + $c;
            if ($kind === 5) {
                return self::typed('inradius from the area', "A triangle has sides $a, $b and $c, and its area is $area. What is the radius of its inscribed circle? (Type a whole number or a fraction.)", self::frac(2 * $area, $perimeter), null,
                    ['center' => 'inradius area', 'sides' => [$a, $b, $c], 'area' => $area]);
            }
            if (2 * $area % $perimeter !== 0) {
                return null;
            }
            return self::typed('area from the inradius', "A triangle has perimeter $perimeter, and the radius of its inscribed circle is " . intdiv(2 * $area, $perimeter) . '. What is its area?', $area, null,
                ['center' => 'area inradius', 'sides' => [$a, $b, $c]]);
        }
        if ($kind === 7) {
            // ∠BIC = 90° + ½∠A: half of ∠B and half of ∠C are in triangle BIC.
            $b = 2 * self::r(10, 40);
            $c = 2 * self::r(10, 40);
            $a = 180 - $b - $c;
            $given = ['center' => 'in angle', 'angles' => [$a, $b, $c]];
            if (self::r(1, 2) === 1) {
                return self::typed('angle at the incenter, from two angles', "I is the incenter of △ABC. ∠ABC = {$b}° and ∠ACB = {$c}°. How many degrees is ∠BIC?", 180 - intdiv($b + $c, 2), null, $given);
            }
            return self::typed('angle at the incenter, from one angle', "I is the incenter of △ABC, and ∠BAC = {$a}°. How many degrees is ∠BIC?", 90 + intdiv($a, 2), null, $given);
        }
        if ($kind === 8) {
            // The two tangent segments from a vertex are congruent: AD = (AB + AC − BC)/2.
            [$x, $y, $z] = [self::r(2, 9), self::r(2, 9), self::r(2, 9)];
            return self::typed('tangent segment', 'The circle inscribed in △ABC touches side AB at D. AB = ' . ($x + $y) . ', BC = ' . ($y + $z) . ' and CA = ' . ($z + $x) . '. How long is AD?', $x, null,
                ['center' => 'tangent length', 'sides' => [$x + $y, $y + $z, $z + $x]]);
        }
        if ($kind === 9) {
            // A right triangle with its legs along a horizontal and a vertical line: the incenter is r in from each leg.
            [$p, $q, $c] = self::pick([[3, 4, 5], [4, 3, 5], [5, 12, 13], [12, 5, 13], [8, 15, 17], [6, 8, 10], [8, 6, 10]]);
            [$sx, $sy] = [self::pick([1, -1]), self::pick([1, -1])];
            [$h, $k] = [self::r(-4, 4), self::r(-4, 4)];
            $r = intdiv($p + $q - $c, 2);
            $points = [[$h, $k], [$h + $sx * $p, $k], [$h, $k + $sy * $q]];
            $at = [$h + $sx * $r, $k + $sy * $r];
            return self::choices('incenter of a right triangle', 'A triangle has vertices ' . self::vertices($points) . '. Where is its incenter? (Find the radius of the inscribed circle first.)', self::pt(...$at), $at,
                self::wrongPoints([[$h + $sx * $r, $k], [$h, $k + $sy * $r], [$h + $sx * ($r + 1), $k + $sy * ($r + 1)], [$h + $sx * 2 * $r, $k + $sy * 2 * $r], [$k + $sy * $r, $h + $sx * $r], [$h - $sx * $r, $k - $sy * $r], [$h, $k],
                                   [$h + $sx * $r, $k + $sy * ($r + 1)]]), null, ['center' => 'incenter', 'points' => $points]);
        }
        if ($kind === 10) {
            $n = self::r(1, 8);
            return self::value('inradius of an equilateral triangle', 'An equilateral triangle has sides of length ' . 6 * $n . '. What is the radius of its inscribed circle?', $n * sqrt(3), self::surdText($n, 1, 3),
                ['center' => 'equilateral', 'side' => 6 * $n, 'ask' => 'r'], 'like 5√3');
        }
        // The area again, from the pieces: three triangles with the inradius as height.
        [$a, $b, $c, $area] = self::pick(self::heronian());
        if (2 * $area % ($a + $b + $c) !== 0) {
            return null;
        }
        $r = intdiv(2 * $area, $a + $b + $c);
        return self::typed('three triangles', "I is the incenter of △ABC, whose sides are AB = $a, BC = $b and CA = $c. The distance from I to side AB is $r. What is the area of △ABC?", $area, null,
            ['center' => 'area inradius', 'sides' => [$a, $b, $c]]);
    }

    // ---- the centroid -------------------------------------------------------------

    private static function gen_center_centroid(): ?array {
        $kind = self::r(1, 10);
        if ($kind <= 3) {
            return self::bank('geo_center_centroid');
        }
        if ($kind === 4 || $kind === 5) {
            // The centroid is the average of the vertices.
            $g = [self::r(-4, 5), self::r(-4, 5)];
            $a = [self::r(-8, 8), self::r(-8, 8)];
            $b = [self::r(-8, 8), self::r(-8, 8)];
            $c = [3 * $g[0] - $a[0] - $b[0], 3 * $g[1] - $a[1] - $b[1]];
            if (max(abs($c[0]), abs($c[1])) > 12 || ($b[0] - $a[0]) * ($c[1] - $a[1]) === ($b[1] - $a[1]) * ($c[0] - $a[0])) {
                return null;
            }
            $mid = [intdiv($a[0] + $b[0], 2), intdiv($a[1] + $b[1], 2)];
            if ($kind === 4) {
                return self::choices('centroid', 'A triangle has vertices ' . self::vertices([$a, $b, $c]) . '. Where is its centroid?', self::pt(...$g), $g,
                    self::wrongPoints([[$a[0] + $b[0] + $c[0], $a[1] + $b[1] + $c[1]], $mid, [$g[1], $g[0]], [$g[0] + 1, $g[1]], [$g[0], $g[1] - 1], [-$g[0], -$g[1]], [0, 0]]), null,
                    ['center' => 'centroid', 'points' => [$a, $b, $c]]);
            }
            // The third vertex, from two vertices and the centroid.
            return self::choices('third vertex', 'Two vertices of a triangle are ' . self::pt(...$a) . ' and ' . self::pt(...$b) . ', and its centroid is ' . self::pt(...$g) . '. Where is the third vertex?', self::pt(...$c), $c,
                self::wrongPoints([[$g[0] - $a[0] - $b[0], $g[1] - $a[1] - $b[1]], [2 * $g[0] - $a[0] - $b[0], 2 * $g[1] - $a[1] - $b[1]], [3 * $g[0] - $a[0], 3 * $g[1] - $a[1]], [$a[0] + $b[0] - $g[0], $a[1] + $b[1] - $g[1]],
                                   [$c[1], $c[0]], [$c[0] + 1, $c[1]], [$c[0], $c[1] - 3], [-$c[0], -$c[1]]]), null, ['center' => 'third vertex', 'a' => $a, 'b' => $b, 'g' => $g]);
        }
        if ($kind === 6) {
            $third = self::r(2, 9);
            [$text, $answer] = self::pick([
                ['A median of a triangle is ' . 3 * $third . ' long. How far is the centroid from the VERTEX at the end of that median?', 2 * $third],
                ['A median of a triangle is ' . 3 * $third . ' long. How far is the centroid from the MIDPOINT of the side at the end of that median?', $third],
                ['The centroid of a triangle is ' . 2 * $third . ' from a vertex, measured along the median from that vertex. How long is that median?', 3 * $third],
                ['The centroid of a triangle is ' . $third . ' from the MIDPOINT of a side, measured along the median to that side. How far is it from the VERTEX at the other end of that median?', 2 * $third],
            ]);
            return self::typed('two to one', $text, $answer, null, ['center' => 'two to one', 'third' => $third]);
        }
        if ($kind === 7) {
            // The median from A is three times a segment of whole length, so the centroid is a whole distance from A.
            $n = self::r(1, 4);
            [$u, $v] = self::pick([[3, 4], [4, 3], [0, $n], [$n, 0], [-3, 4], [4, -3]]);
            $a = [self::r(-6, 6), self::r(-6, 6)];
            $m = [$a[0] + 3 * $u, $a[1] + 3 * $v];
            [$s, $t] = [self::r(-5, 5), self::r(-5, 5)];
            if ($s * $v === $t * $u) {
                return null;                // B and C on the median itself: no triangle
            }
            $points = [$a, [$m[0] + $s, $m[1] + $t], [$m[0] - $s, $m[1] - $t]];
            return self::typed('distance to the centroid', 'Triangle ABC has vertices A' . self::pt(...$points[0]) . ', B' . self::pt(...$points[1]) . ' and C' . self::pt(...$points[2]) . '. How far is its centroid from vertex A?',
                2 * (int)round(hypot($u, $v)), null, ['center' => 'centroid distance', 'points' => $points]);
        }
        if ($kind === 8) {
            // The medians cut a triangle into six triangles of equal area.
            $n = self::r(2, 12);
            [$what, $part, $answer] = self::pick([['△GBC', 'third', 2 * $n], ['△GAB', 'third', 2 * $n], ['the triangle whose vertices are G, B and the midpoint of BC', 'sixth', $n],
                                                  ['the triangle whose vertices are A, B and the midpoint of BC', 'half', 3 * $n]]);
            return self::typed("areas, a $part", 'G is the centroid of △ABC, and the area of △ABC is ' . 6 * $n . ". What is the area of $what?", $answer, null, ['center' => 'centroid area', 'area' => 6 * $n, 'part' => $part]);
        }
        if ($kind === 9) {
            // AG = 2 · GM, with both written in x.
            [$a, $b] = [self::r(1, 6), self::r(1, 5)];
            return self::typed('algebra on a median', "G is the centroid of △ABC, and M is the midpoint of BC. AG = 3x − $a and GM = x + $b. How long is the median AM?", 3 * ($a + 3 * $b), null,
                ['center' => 'centroid algebra', 'a' => $a, 'b' => $b]);
        }
        // The median to the hypotenuse is half of it, and the centroid is two thirds of the way along.
        [$p, $q, $c] = self::pick([[9, 12, 15], [18, 24, 30], [15, 36, 39], [24, 45, 51], [27, 36, 45]]);
        return self::typed('centroid of a right triangle', "A right triangle has legs $p and $q. How far is its centroid from the vertex of the right angle?", intdiv($c, 3), null, ['center' => 'centroid right', 'legs' => [$p, $q]]);
    }

    // ---- the orthocenter ----------------------------------------------------------

    private static function gen_center_ortho(): ?array {
        $kind = self::r(1, 10);
        if ($kind <= 3) {
            return self::bank('geo_center_ortho');
        }
        if ($kind === 4) {
            // The orthocenter of a right triangle is the vertex of its right angle.
            [$h, $k] = [self::r(-5, 5), self::r(-5, 5)];
            [$u, $v] = [2 * self::r(1, 5) * self::pick([1, -1]), 2 * self::r(1, 5) * self::pick([1, -1])];
            $points = self::shuffled([[$h, $k], [$h + $u, $k], [$h, $k + $v]]);
            return self::choices('orthocenter of a right triangle', 'A triangle has vertices ' . self::vertices($points) . '. Where is its orthocenter?', self::pt($h, $k), [$h, $k],
                self::wrongPoints([[$h + intdiv($u, 2), $k + intdiv($v, 2)], [$h + $u, $k], [$h, $k + $v], [$h + $u, $k + $v], [$h + intdiv($u, 2), $k], [$h, $k + intdiv($v, 2)]]), null,
                ['center' => 'orthocenter', 'points' => $points]);
        }
        if ($kind === 5 || $kind === 6) {
            // A(a, 0), B(b, 0), C(c, h): the altitude from C is x = c, and it meets the others at (c, (c − a)(b − c)/h).
            [$a, $b, $c] = [self::r(-6, -1), self::r(1, 6), self::r(-8, 8)];
            $h = self::r(1, 8) * self::pick([1, -1]);
            $product = ($c - $a) * ($b - $c);
            if ($product === 0 || $product % $h !== 0 || $product === $h * $h || abs(intdiv($product, $h)) > 12) {
                return null;                // a right triangle (kind 4 asks those), or an orthocenter off the page
            }
            $y = intdiv($product, $h);
            [$ox, $oy] = [self::r(-3, 3), self::r(-3, 3)];
            $points = [[$a + $ox, $oy], [$b + $ox, $oy], [$c + $ox, $h + $oy]];
            $at = [$c + $ox, $y + $oy];
            return self::choices('orthocenter', 'A triangle has vertices ' . self::vertices($points) . '. Where is its orthocenter? (One altitude is a vertical line.)', self::pt(...$at), $at,
                self::wrongPoints([[$c + $ox, $oy], [$c + $ox, $h + $oy], [intdiv($a + $b, 2) + $ox, $y + $oy], [$c + $ox, -$y + $oy], [$y + $oy, $c + $ox], [$c + $ox + 1, $y + $oy], [$c + $ox, $y + $oy + 1],
                                   [intdiv($a + $b + $c, 3) + $ox, intdiv($h, 3) + $oy]]), null, ['center' => 'orthocenter', 'points' => $points]);
        }
        if ($kind === 7) {
            $alpha = self::r(40, 85);
            return self::typed('angle at the orthocenter', "H is the orthocenter of acute triangle ABC, and ∠BAC = {$alpha}°. How many degrees is ∠BHC?", 180 - $alpha, null, ['center' => 'ortho angle', 'alpha' => $alpha]);
        }
        if ($kind === 8) {
            return self::whereQuestion('orthocenter');
        }
        if ($kind === 9) {
            // Side × altitude is twice the area, whichever side is the base.
            [$a, $b, $h] = [self::r(4, 20), self::r(4, 20), self::r(2, 12)];
            if ($a === $b || $h >= $b || $a * $h % $b !== 0) {
                return null;                // an altitude is never longer than a side it does not go to
            }
            return self::typed('altitudes and sides', "In a triangle, the altitude to a side of length $a is $h long. How long is the altitude to a side of length $b?", intdiv($a * $h, $b), null,
                ['center' => 'altitudes', 'a' => $a, 'b' => $b, 'h' => $h]);
        }
        $alpha = self::r(25, 80);
        return self::typed('angle an altitude makes', "In acute triangle ABC, BE is the altitude to side AC, and ∠BAC = {$alpha}°. How many degrees is ∠ABE?", 90 - $alpha, null, ['center' => 'altitude angle', 'alpha' => $alpha]);
    }

    // ---- all four -----------------------------------------------------------------

    /** $num/$den as a decimal ("4.75", "−1.5"), or null when it does not end. */
    private static function endingDecimal(int $num, int $den): ?string {
        $g = self::gcd($num, $den);
        $rest = intdiv(abs($den), $g);
        foreach ([2, 5] as $p) {
            while ($rest % $p === 0) {
                $rest = intdiv($rest, $p);
            }
        }
        if ($rest !== 1) {
            return null;
        }
        $text = rtrim(rtrim(sprintf('%.4f', $num / $den), '0'), '.');
        return str_replace('-', '−', $text === '-0' ? '0' : $text);
    }

    private static function gen_center_mix(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 3) {
            return self::bank('geo_center_mix');
        }
        if ($kind <= 7) {
            // A problem of one of the four levels (with numbers: the mixed level has facts of its own).
            $from = self::pick(['gen_center_circum', 'gen_center_in', 'gen_center_centroid', 'gen_center_ortho']);
            $puzzle = self::$from();
            return $puzzle === null || str_starts_with($puzzle['kind'], 'bank ') ? null : $puzzle;
        }
        if ($kind === 8) {
            // In an equilateral triangle all four are one point, a third of the way up each altitude.
            $n = self::r(2, 12);
            [$what, $ask, $answer] = self::pick([['the radius of its circumscribed circle', 'R', 2 * $n], ['the radius of its inscribed circle', 'r', $n], ['the distance from its centroid to a vertex', 'R', 2 * $n],
                                                 ['the distance from its orthocenter to a side', 'r', $n]]);
            return self::typed("equilateral, $what", 'An equilateral triangle has an altitude of length ' . 3 * $n . ". What is $what?", $answer, null, ['center' => 'equilateral altitude', 'altitude' => 3 * $n, 'ask' => $ask]);
        }
        if ($kind === 9) {
            // A right triangle: orthocenter at the right angle, circumcenter at the midpoint of the hypotenuse, centroid between them.
            [$p, $q, $c] = self::pick([[18, 24, 30], [9, 12, 15], [36, 48, 60], [27, 36, 45], [30, 72, 78]]);
            [$what, $ask, $answer] = self::pick([['its orthocenter and its circumcenter', 'OH', $c / 2], ['its orthocenter and its centroid', 'GH', $c / 3], ['its centroid and its circumcenter', 'OG', $c / 6]]);
            return self::typed("right triangle, $ask", "A right triangle has legs $p and $q. How far apart are $what?", (string)$answer, null, ['center' => 'euler right', 'legs' => [$p, $q], 'ask' => $ask]);
        }
        if ($kind === 10) {
            // Which center, from what is known about the point.
            [$what, $right] = self::pick([
                ['P is inside △ABC, and PA = PB = PC', 0], ['P is inside △ABC, and P is the same distance from line AB, line BC and line CA', 1],
                ['P is on the segment from A to the midpoint of BC, and on the segment from B to the midpoint of AC', 2], ['Line AP is perpendicular to BC, and line BP is perpendicular to AC', 3],
                ['∠PAB = ∠PAC and ∠PBA = ∠PBC, with P inside △ABC', 1], ['P is on the perpendicular bisector of AB and on the perpendicular bisector of BC', 0],
                ['P is inside △ABC, and the triangles PAB, PBC and PCA have equal areas', 2], ['P is the midpoint of the hypotenuse AB of right triangle ABC', 0],
                ['P is the vertex of the right angle of right triangle ABC', 3], ['P is the center of the circle that touches all three sides of △ABC from inside', 1],
            ]);
            return self::fixed('which center, ' . $what, "$what. Which center of △ABC is P?", ['The circumcenter', 'The incenter', 'The centroid', 'The orthocenter', 'None of these'], $right, false);
        }
        // An isosceles triangle with its base horizontal: all four centers are on its line of symmetry. Which one is this?
        [$a, $h, $c] = self::pick([[3, 4, 5], [4, 3, 5], [6, 8, 10], [8, 6, 10], [5, 12, 13], [12, 5, 13], [9, 12, 15], [12, 9, 15], [8, 15, 17], [15, 8, 17]]);
        [$x, $y] = [self::r(-4, 4), self::r(-4, 4)];
        $names = ['circumcenter', 'incenter', 'centroid', 'orthocenter'];
        $heights = [[$h * $h - $a * $a, 2 * $h], [$a * $h, $a + $c], [$h, 3], [$a * $a, $h]];      // above the base, as fractions
        $at = self::r(0, 3);
        $text = self::endingDecimal($heights[$at][0] + $y * $heights[$at][1], $heights[$at][1]);
        if ($text === null) {
            return null;
        }
        $points = [[$x - $a, $y], [$x + $a, $y], [$x, $y + $h]];
        return self::fixed('which center is it, ' . $names[$at], 'A triangle has vertices ' . self::vertices($points) . '. One of its centers is the point (' . str_replace('-', '−', (string)$x) . ", $text). Which one?",
            ['The circumcenter', 'The incenter', 'The centroid', 'The orthocenter', 'None of these'], $at, false)
            + ['given' => ['center' => 'which', 'points' => $points, 'point' => [$x, $y + $heights[$at][0] / $heights[$at][1]]]];
    }
}
