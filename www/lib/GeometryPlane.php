<?php
declare(strict_types=1);

/**
 * Units 3 to 5 of "Honors Geometry: Hardest Parts" (GeometryPuzzles): the
 * first theorems (angles, parallel lines, polygons) with the algebra the
 * course asks for, congruent triangles, quadrilaterals and similarity. What
 * these units are about in words (what an axiom is, which reason justifies a
 * step) is in GeometryBanks; the problems with numbers are made here.
 */
trait GeometryPlane {

    /** "3x + 5", "x − 4", "2x": $a·x + $b. */
    private static function linear(int $a, int $b): string {
        return ($a === 1 ? '' : (string)$a) . 'x' . ($b === 0 ? '' : ($b < 0 ? ' − ' : ' + ') . abs($b));
    }

    /** "3x + y", "x + 4y". */
    private static function twoTerms(int $a, int $b): string {
        return ($a === 1 ? '' : (string)$a) . 'x + ' . ($b === 1 ? '' : (string)$b) . 'y';
    }

    private static function gen_ax_angles(): ?array {
        switch (self::r(1, 6)) {
            case 1:
                // The supplement is k times the complement, and c more.
                $x = self::r(10, 80);
                $k = self::r(2, 5);
                $c = 180 - $x - $k * (90 - $x);
                if (abs($c) > 60 || $c === 0) {
                    return null;
                }
                return self::typed('supplement and complement', 'The supplement of an angle is ' . abs($c) . ($c > 0 ? ' more' : ' less') . " than $k times its complement. How many degrees is the angle?", $x, null,
                    ['check' => 'supplement', 'k' => $k, 'c' => $c]);
            case 2:
                // Vertical angles x² + px and qx + s: the positive root is the only one that gives an angle.
                $x0 = self::r(4, 9);
                $m = self::r(1, 6);
                $q = $x0 + self::r(0, 5);
                $p = $q + $m - $x0;
                $s = $m * $x0;
                $angle = $q * $x0 + $s;
                if ($angle >= 180) {
                    return null;
                }
                return self::typed('vertical quadratic', 'Two vertical angles measure x² + ' . ($p === 1 ? '' : $p) . "x and {$q}x + $s degrees. How many degrees is each of them?", $angle, null,
                    ['check' => 'vertical', 'p' => $p, 'q' => $q, 's' => $s]);
            case 3:
                $k = self::r(2, 5);
                $small = self::r(10, 40);
                $c = 180 - $small - $k * $small;
                if ($c <= 0 || $c > 60) {
                    return null;
                }
                return self::typed('linear pair', "Two angles form a linear pair. One is $c more than $k times the other. How many degrees is the larger angle?", 180 - $small, null,
                    ['check' => 'linear pair', 'k' => $k, 'c' => $c]);
            case 4:
                // A bisector: the two halves are equal.
                $x = self::r(3, 12);
                [$a, $c] = [self::r(2, 6), self::r(1, 5)];
                if ($a === $c) {
                    return null;
                }
                $half = self::r(20, 80);
                $b = $half - $a * $x;
                $d = $half - $c * $x;
                return self::typed('bisector', 'Ray BD bisects ∠ABC. ∠ABD = (' . self::linear($a, $b) . ')° and ∠DBC = (' . self::linear($c, $d) . ')°. How many degrees is ∠ABC?', 2 * $half, null,
                    ['check' => 'bisector', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d]);
            case 5:
                // Complementary angles in a ratio.
                [$m, $n] = self::pick([[1, 2], [1, 4], [2, 3], [1, 5], [2, 7], [4, 5], [1, 8], [7, 8]]);
                $total = self::pick([90, 180]);
                if ($total % ($m + $n) !== 0) {
                    return null;
                }
                return self::typed('ratio', 'Two ' . ($total === 90 ? 'complementary' : 'supplementary') . " angles are in the ratio $m : $n. How many degrees is the larger one?", intdiv($total, $m + $n) * $n, null,
                    ['check' => 'ratio', 'm' => $m, 'n' => $n, 'total' => $total]);
            default:
                // Two equations: the angles of a linear pair, and vertical angles.
                [$x, $y] = [self::r(5, 30), self::r(5, 30)];
                [$a, $b] = [self::r(1, 4), self::r(1, 4)];
                $first = $a * $x + $b * $y;
                if ($first >= 170 || $first <= 10) {
                    return null;
                }
                $other = 180 - $first;
                // The second angle (the other of the linear pair) is written c·x + d·y with small c, d that fit.
                foreach (self::shuffled([[1, 1], [2, 1], [1, 2], [3, 1], [1, 3], [2, 3], [3, 2], [4, 1], [1, 4], [5, 1], [1, 5], [5, 2], [2, 5]]) as [$c, $d]) {
                    if ($c * $x + $d * $y === $other && $a * $d !== $b * $c) {
                        return self::typed('system', "Two lines cross. One of the four angles is (" . self::twoTerms($a, $b) . ')°; the angle next to it is (' . self::twoTerms($c, $d) . ")°, and the angle opposite it (its vertical angle) is {$first}°. What is x?", $x, null,
                            ['check' => 'system', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d, 'first' => $first]);
                    }
                }
                return null;
        }
    }

    private static function gen_ax_parallel(): ?array {
        if (self::r(1, 3) === 1) {
            return self::bank('geo_ax_parallel');
        }
        // Parallel lines and a transversal: a pair of angles that are equal, or that add to 180.
        [$pair, $equal] = self::pick([['alternate interior angles', true], ['corresponding angles', true], ['alternate exterior angles', true], ['interior angles on the same side of the transversal', false],
                                      ['interior angles on the same side of the transversal', false]]);
        $x = self::r(4, 20);
        [$a, $c] = [self::r(2, 7), self::r(1, 6)];
        $first = self::r(35, 145);
        $second = $equal ? $first : 180 - $first;
        if ($a === $c && $equal) {
            return null;
        }
        $b = $first - $a * $x;
        $d = $second - $c * $x;
        $given = ['check' => 'parallel', 'equal' => $equal, 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d];
        $angles = '(' . self::linear($a, $b) . ')° and (' . self::linear($c, $d) . ')°';
        if (self::r(1, 3) === 1) {
            return self::typed('converse', "Lines m and n are cut by a transversal. Two $pair measure $angles. For what value of x are m and n parallel?", $x, null, $given + ['ask' => 'x']);
        }
        return self::typed($equal ? 'equal' : 'same side', "Parallel lines m and n are cut by a transversal. Two $pair measure $angles. How many degrees is the first of them?", $first, null, $given + ['ask' => 'first']);
    }

    private static function gen_ax_polygons(): ?array {
        $n = self::pick([5, 6, 8, 9, 10, 12, 15, 18, 20, 24, 30, 36]);
        switch (self::r(1, 9)) {
            case 1:
                return self::typed('sum', "What is the sum of the measures of the interior angles of a polygon with $n sides, in degrees?", ($n - 2) * 180, null, ['check' => 'sum', 'n' => $n]);
            case 2:
                return self::typed('each interior', "How many degrees is each interior angle of a regular polygon with $n sides?", intdiv(($n - 2) * 180, $n), null, ['check' => 'interior', 'n' => $n]);
            case 3:
                return self::typed('each exterior', "How many degrees is each exterior angle of a regular polygon with $n sides?", intdiv(360, $n), null, ['check' => 'exterior', 'n' => $n]);
            case 4:
                return self::typed('sides from interior', 'Each interior angle of a regular polygon measures ' . intdiv(($n - 2) * 180, $n) . '°. How many sides does it have?', $n, null, ['check' => 'sides from interior', 'n' => $n]);
            case 5:
                return self::typed('sides from sum', 'The interior angles of a polygon add up to ' . ($n - 2) * 180 . '°. How many sides does it have?', $n, null, ['check' => 'sides from sum', 'n' => $n]);
            case 6:
                $n = self::r(5, 20);
                return self::typed('diagonals', "How many diagonals does a polygon with $n sides have?", intdiv($n * ($n - 3), 2), null, ['check' => 'diagonals', 'n' => $n]);
            case 7:
                $n = self::r(5, 14);
                return self::typed('segments', "$n points lie on a circle. How many segments can be drawn joining two of them?", intdiv($n * ($n - 1), 2), null, ['check' => 'segments', 'n' => $n]);
            case 8:
                $n = self::r(6, 15);
                return self::typed('sides from diagonals', 'A polygon has ' . intdiv($n * ($n - 3), 2) . ' diagonals. How many sides does it have?', $n, null, ['check' => 'sides from diagonals', 'n' => $n]);
            default:
                // An exterior angle of a triangle is the sum of the two remote interior angles.
                $x = self::r(4, 15);
                [$a, $c, $e] = [self::r(2, 5), self::r(1, 4), self::r(4, 9)];
                [$p, $q] = [self::r(25, 70), self::r(25, 70)];
                if ($e === $a + $c) {
                    return null;
                }
                [$b, $d, $f] = [$p - $a * $x, $q - $c * $x, $p + $q - $e * $x];
                return self::typed('exterior angle', 'An exterior angle of a triangle measures (' . self::linear($e, $f) . ')°. The two remote interior angles measure (' . self::linear($a, $b) . ')° and (' . self::linear($c, $d)
                    . ')°. How many degrees is the exterior angle?', $p + $q, null, ['check' => 'exterior angle', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d, 'e' => $e, 'f' => $f]);
        }
    }

    // ---- congruent triangles ------------------------------------------------------

    /**
     * Three pairs of congruent parts of two triangles, and what they prove. The parts of a triangle are its sides
     * 0-1, 1-2, 2-0 and its angles 0, 1, 2 (vertices in order). @return array{0:string,1:string[],2:string[]} the
     * criterion ('SSS', 'SAS', 'ASA', 'AAS', 'HL', 'none'), the sides ("01"...) and the angles ("0"...) given
     */
    public static function criterionOf(array $sides, array $angles, ?int $right = null): string {
        sort($sides);
        sort($angles);
        if (count($sides) === 3) {
            return 'SSS';
        }
        if (count($angles) === 3) {
            return 'none';
        }
        if (count($sides) === 2) {
            // The vertex the two sides share is where the included angle is.
            $shared = (int)array_values(array_intersect(str_split($sides[0]), str_split($sides[1])))[0];
            if ((int)$angles[0] === $shared) {
                return 'SAS';
            }
            // Side-side-angle proves nothing, unless the angle is a right angle: then the side across from it is the hypotenuse.
            return $right !== null && (int)$angles[0] === $right ? 'HL' : 'none';
        }
        // Two angles and a side: the side between them, or not.
        $ends = str_split($sides[0]);
        return in_array((string)$angles[0], $ends, true) && in_array((string)$angles[1], $ends, true) ? 'ASA' : 'AAS';
    }

    /** A problem of naming what proves two triangles congruent; $only: just these criteria (others are thrown back). */
    private static function congruenceProblem(?array $only = null): ?array {
        [$one, $two] = self::pick([['ABC', 'DEF'], ['PQR', 'XYZ'], ['JKL', 'MNO'], ['RST', 'UVW'], ['ABC', 'XYZ'], ['DEF', 'GHJ']]);
        $allSides = ['01', '12', '02'];
        $allAngles = ['0', '1', '2'];
        $shape = self::r(1, 12);
        $right = null;
        if ($shape <= 1) {
            [$sides, $angles] = [$allSides, []];
        } elseif ($shape <= 2) {
            [$sides, $angles] = [[], $allAngles];
        } elseif ($shape <= 6) {
            [$sides, $angles] = [array_slice(self::shuffled($allSides), 0, 2), [self::pick($allAngles)]];
            if (self::r(1, 3) === 1) {
                $right = (int)$angles[0];        // the angle given is a right angle
            }
        } else {
            [$sides, $angles] = [[self::pick($allSides)], array_slice(self::shuffled($allAngles), 0, 2)];
        }
        $criterion = self::criterionOf($sides, $angles, $right);
        if ($only !== null && !in_array($criterion, $only, true)) {
            return null;
        }
        $side = static fn(string $t, string $s): string => $t[(int)$s[0]] . $t[(int)$s[1]];
        $facts = [];
        foreach ($sides as $s) {
            $facts[] = $side($one, $s) . ' ≅ ' . $side($two, $s);
        }
        foreach ($angles as $a) {
            $facts[] = $right === (int)$a ? '∠' . $one[(int)$a] . ' and ∠' . $two[(int)$a] . ' are right angles' : '∠' . $one[(int)$a] . ' ≅ ∠' . $two[(int)$a];
        }
        $facts = self::shuffled($facts);
        $none = 'Not enough to prove them congruent';
        $options = $right !== null ? ['SAS', 'ASA', 'AAS', 'HL', $none] : ['SSS', 'SAS', 'ASA', 'AAS', $none];
        $answer = $criterion === 'none' ? $none : $criterion;
        return ['given' => ['one' => $one, 'two' => $two]]
             + self::fixed('criterion ' . $criterion . ($right !== null ? ' right' : ''), "In △$one and △$two: " . implode(', ', $facts) . ".\nWhich proves that △$one ≅ △$two?", $options, (int)array_search($answer, $options, true), false);
    }

    private static function gen_tri_criteria(): ?array {
        return self::congruenceProblem();
    }

    private static function gen_tri_aas(): ?array {
        return self::r(1, 2) === 1 ? self::bank('geo_tri_aas') : self::congruenceProblem(['ASA', 'AAS', 'none', 'HL']);
    }

    private static function gen_tri_isosceles(): ?array {
        $kind = self::r(1, 8);
        if ($kind <= 2) {
            return self::bank('geo_tri_isosceles');
        }
        $x = self::r(3, 15);
        if ($kind === 3) {
            $base = self::r(25, 80);
            return self::typed('vertex', "In an isosceles triangle, each base angle measures {$base}°. How many degrees is the vertex angle?", 180 - 2 * $base, null, ['check' => 'vertex', 'base' => $base]);
        }
        if ($kind === 4) {
            $vertex = 2 * self::r(10, 70);
            return self::typed('exterior at base', "The vertex angle of an isosceles triangle measures {$vertex}°. How many degrees is an exterior angle at one of the base angles?", 180 - intdiv(180 - $vertex, 2), null,
                ['check' => 'exterior at base', 'vertex' => $vertex]);
        }
        if ($kind === 5) {
            // AB = AC: angles B and C are equal, and the three add to 180.
            $base = self::r(30, 75);
            [$a, $c] = [self::r(2, 6), self::r(1, 5)];
            [$b, $d] = [180 - 2 * $base - $a * $x, $base - $c * $x];
            return self::typed('angles with algebra', 'In △ABC, AB = AC. ∠A = (' . self::linear($a, $b) . ')° and ∠B = (' . self::linear($c, $d) . ')°. How many degrees is ∠C?', $base, null,
                ['check' => 'vertex algebra', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d]);
        }
        if ($kind === 6) {
            // The angles opposite the equal sides, found from two expressions.
            [$a, $c] = [self::r(3, 7), self::r(1, 2)];
            $base = self::r(30, 75);
            [$b, $d] = [$base - $a * $x, $base - $c * $x];
            return self::typed('equal angles', 'In △PQR, PQ = PR. ∠Q = (' . self::linear($a, $b) . ')° and ∠R = (' . self::linear($c, $d) . ')°. How many degrees is ∠P?', 180 - 2 * $base, null,
                ['check' => 'equal angles', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d]);
        }
        if ($kind === 7) {
            // The converse: equal angles mean equal sides.
            [$a, $c] = [self::r(3, 6), self::r(1, 2)];
            $leg = self::r(8, 30);
            [$b, $d] = [$leg - $a * $x, $leg - $c * $x];
            $third = self::r(5, 2 * $leg - 1);
            return self::typed('converse', 'In △DEF, ∠E ≅ ∠F. DE = ' . self::linear($a, $b) . ', DF = ' . self::linear($c, $d) . " and EF = $third. What is the perimeter of the triangle?", 2 * $leg + $third, null,
                ['check' => 'converse', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d, 'third' => $third]);
        }
        // The altitude to the base of an isosceles triangle is also the median: a right triangle with half the base.
        [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [6, 8, 10], [9, 12, 15], [7, 24, 25], [20, 21, 29], [12, 16, 20]]);
        return self::typed('altitude', "An isosceles triangle has legs of length $h and a base of length " . 2 * $p . '. How long is the altitude to the base?', $q, null, ['check' => 'altitude', 'leg' => $h, 'base' => 2 * $p]);
    }

    private static function gen_tri_inequalities(): ?array {
        $kind = self::r(1, 8);
        if ($kind <= 2) {
            return self::bank('geo_tri_inequalities');
        }
        [$a, $b] = [self::r(3, 15), self::r(3, 15)];
        if ($kind === 3) {
            return self::typed('how many third sides', "Two sides of a triangle are $a and $b long. How many whole-number lengths are possible for the third side?", 2 * min($a, $b) - 1, null, ['check' => 'count', 'a' => $a, 'b' => $b]);
        }
        if ($kind === 4) {
            $longest = self::r(1, 2) === 1;
            return self::typed($longest ? 'longest third side' : 'shortest third side', "Two sides of a triangle are $a and $b long. What is the " . ($longest ? 'greatest' : 'least') . ' whole-number length the third side can have?',
                $longest ? $a + $b - 1 : abs($a - $b) + 1, null, ['check' => $longest ? 'longest' : 'shortest', 'a' => $a, 'b' => $b]);
        }
        if ($kind === 5) {
            // Which three lengths make a triangle: exactly one set does.
            $good = null;
            $bad = [];
            for ($try = 0; $try < 60; $try++) {
                $s = [self::r(2, 12), self::r(2, 12), self::r(2, 14)];
                sort($s);
                $text = implode(', ', $s);
                if ($s[0] + $s[1] > $s[2]) {
                    $good = $good ?? $text;
                } elseif (!in_array($text, $bad, true)) {
                    $bad[] = $text;
                }
            }
            return $good === null ? null : self::mc('which lengths', 'Which of these can be the lengths of the three sides of a triangle?', $good, $bad);
        }
        // The longest side is opposite the largest angle.
        $angles = self::shuffled([self::r(20, 55), self::r(56, 64), 0]);
        $angles[(int)array_search(0, $angles, true)] = 180 - array_sum($angles);
        if (count(array_unique($angles)) < 3) {
            return null;
        }
        $names = ['A', 'B', 'C'];
        $opposite = ['A' => 'BC', 'B' => 'AC', 'C' => 'AB'];
        $by = array_combine($names, $angles);
        if ($kind === 6) {
            asort($by);
            $order = array_map(static fn(string $v): string => $opposite[$v], array_keys($by));
            $all = [];
            foreach ([[0, 1, 2], [0, 2, 1], [1, 0, 2], [1, 2, 0], [2, 0, 1], [2, 1, 0]] as $perm) {
                $all[] = implode(', ', [$order[$perm[0]], $order[$perm[1]], $order[$perm[2]]]);
            }
            return self::mc('order the sides', "In △ABC, ∠A = {$angles[0]}°, ∠B = {$angles[1]}° and ∠C = {$angles[2]}°. List the sides from shortest to longest.", $all[0], array_slice($all, 1), null,
                ['check' => 'order', 'angles' => $angles]);
        }
        $longest = $kind === 7;
        arsort($by);
        $vertex = $longest ? array_key_first($by) : array_key_last($by);
        $options = ['AB', 'BC', 'AC', 'AB and BC are tied', 'It cannot be told from the angles'];
        return ['given' => ['check' => $longest ? 'longest side' : 'shortest side', 'angles' => $angles]]
             + self::fixed($longest ? 'longest side' : 'shortest side', "In △ABC, ∠A = {$angles[0]}° and ∠B = {$angles[1]}°. Which side is the " . ($longest ? 'longest' : 'shortest') . '?', $options,
                 (int)array_search($opposite[$vertex], $options, true), false);
    }

    // ---- quadrilaterals and similarity -----------------------------------------------

    private static function gen_quad_calc(): ?array {
        [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [6, 8, 10], [9, 12, 15], [7, 24, 25], [20, 21, 29], [12, 16, 20]]);
        switch (self::r(1, 9)) {
            case 1:
                [$d1, $d2] = [2 * self::r(2, 12), self::r(3, 15)];
                return self::typed('rhombus area', "The diagonals of a rhombus are $d1 and $d2 long. What is its area?", intdiv($d1 * $d2, 2), null, ['check' => 'rhombus area', 'd1' => $d1, 'd2' => $d2]);
            case 2:
                return self::typed('rhombus side', 'The diagonals of a rhombus are ' . 2 * $p . ' and ' . 2 * $q . ' long. What is its perimeter?', 4 * $h, null, ['check' => 'rhombus perimeter', 'd1' => 2 * $p, 'd2' => 2 * $q]);
            case 3:
                return self::typed('rhombus from side', "A rhombus has sides of length $h, and one diagonal is " . 2 * $p . ' long. What is its area?', 2 * $p * $q, null, ['check' => 'rhombus from side', 'side' => $h, 'd1' => 2 * $p]);
            case 4:
                [$b1, $b2] = [self::r(3, 20), self::r(3, 20)];
                if (($b1 + $b2) % 2 === 1 || $b1 === $b2) {
                    return null;
                }
                return self::typed('trapezoid median', "The bases of a trapezoid are $b1 and $b2 long. How long is its median (the segment joining the midpoints of the legs)?", intdiv($b1 + $b2, 2), null,
                    ['check' => 'median', 'b1' => $b1, 'b2' => $b2]);
            case 5:
                [$b1, $m] = [self::r(3, 15), self::r(8, 20)];
                if (2 * $m - $b1 <= 0 || 2 * $m - $b1 === $b1) {
                    return null;
                }
                return self::typed('base from median', "The median of a trapezoid is $m long and one base is $b1 long. How long is the other base?", 2 * $m - $b1, null, ['check' => 'base from median', 'b1' => $b1, 'm' => $m]);
            case 6:
                // An isosceles trapezoid: drop the altitudes, and a right triangle appears at each end.
                $short = self::r(3, 12);
                return self::typed('isosceles trapezoid', "An isosceles trapezoid has bases $short and " . ($short + 2 * $p) . " long, and legs $h long. What is its area?", ($short + $p) * $q, null,
                    ['check' => 'isosceles trapezoid', 'short' => $short, 'long' => $short + 2 * $p, 'leg' => $h]);
            case 7:
                $third = 2 * self::r(3, 20);
                return self::typed('midsegment', "In △ABC, M is the midpoint of AB and N is the midpoint of AC. BC = $third. How long is MN?", intdiv($third, 2), null, ['check' => 'midsegment', 'third' => $third]);
            case 8:
                // The midpoints of the sides of any triangle: the triangle they make has half the perimeter.
                $sides = [2 * self::r(3, 9), 2 * self::r(3, 9), 2 * self::r(4, 8)];
                return self::typed('midpoint triangle', "The sides of a triangle are {$sides[0]}, {$sides[1]} and {$sides[2]} long. What is the perimeter of the triangle formed by joining the midpoints of its sides?",
                    intdiv(array_sum($sides), 2), null, ['check' => 'midpoint triangle', 'sides' => $sides]);
            default:
                // Consecutive angles of a parallelogram are supplementary.
                $x = self::r(4, 15);
                [$a, $c] = [self::r(2, 6), self::r(1, 5)];
                $first = self::r(40, 140);
                [$b, $d] = [$first - $a * $x, 180 - $first - $c * $x];
                return self::typed('parallelogram angles', 'In parallelogram ABCD, ∠A = (' . self::linear($a, $b) . ')° and ∠B = (' . self::linear($c, $d) . ')°. How many degrees is ∠C?', $first, null,
                    ['check' => 'parallelogram', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d]);
        }
    }

    private static function gen_sim_proportions(): ?array {
        $kind = self::r(1, 8);
        if ($kind <= 2) {
            return self::bank('geo_sim_proportions');
        }
        if ($kind === 3) {
            // A line parallel to one side divides the other two proportionally.
            [$ad, $db] = [self::r(2, 9), self::r(2, 9)];
            $k = self::r(2, 4);
            if ($ad === $db) {
                return null;
            }
            return self::typed('side splitter', "In △ABC, D is on AB and E is on AC, with DE parallel to BC. AD = $ad, DB = $db and AE = " . $ad * $k . '. How long is EC?', $db * $k, null,
                ['check' => 'side splitter', 'ad' => $ad, 'db' => $db, 'ae' => $ad * $k]);
        }
        if ($kind === 4) {
            // The same picture, but the parallel segment itself: it goes with the WHOLE side, not with DB.
            [$ad, $db] = [self::r(2, 8), self::r(2, 8)];
            $k = self::r(2, 5);
            return self::typed('parallel segment', "In △ABC, D is on AB and E is on AC, with DE parallel to BC. AD = $ad, DB = $db and DE = " . $ad * $k . '. How long is BC?', ($ad + $db) * $k, null,
                ['check' => 'parallel segment', 'ad' => $ad, 'db' => $db, 'de' => $ad * $k]);
        }
        if ($kind === 5) {
            // The bisector of an angle of a triangle divides the opposite side in the ratio of the other two sides.
            [$ab, $ac] = [self::r(2, 9), self::r(2, 9)];
            $k = self::r(2, 4);
            if ($ab === $ac) {
                return null;
            }
            $j = $k - 1;
            if (($ab + $ac) * $j <= abs($ab - $ac) * $k) {
                return null;            // the three lengths must make a triangle
            }
            return self::typed('angle bisector', 'In △ABC, AD bisects ∠A, with D on BC. AB = ' . $ab * $k . ', AC = ' . $ac * $k . ' and BC = ' . ($ab + $ac) * $j . '. How long is BD?', $ab * $j, null,
                ['check' => 'angle bisector', 'ab' => $ab * $k, 'ac' => $ac * $k, 'bc' => ($ab + $ac) * $j]);
        }
        if ($kind === 6) {
            [$m, $n] = self::pick([[2, 3], [3, 4], [1, 2], [2, 5], [3, 5], [1, 3], [4, 5]]);
            $area = $m * $m * self::r(2, 6);
            return self::typed('areas', "Two similar triangles have corresponding sides in the ratio $m : $n. The area of the smaller is $area. What is the area of the larger?", intdiv($area * $n * $n, $m * $m), null,
                ['check' => 'areas', 'm' => $m, 'n' => $n, 'area' => $area]);
        }
        if ($kind === 7) {
            [$m, $n] = self::pick([[2, 3], [3, 4], [1, 2], [2, 5], [3, 5], [1, 3], [4, 5]]);
            $unit = self::r(2, 9);
            return self::typed('sides from areas', 'Two similar polygons have areas ' . $m * $m * $unit . ' and ' . $n * $n * $unit . '. A side of the smaller is ' . $m * 3 . ' long. How long is the corresponding side of the larger?',
                $n * 3, null, ['check' => 'sides from areas', 'a1' => $m * $m * $unit, 'a2' => $n * $n * $unit, 'side' => $m * 3]);
        }
        [$m, $n] = self::pick([[2, 3], [3, 4], [1, 2], [2, 5], [3, 5], [1, 3], [4, 5]]);
        $perimeter = $m * self::r(3, 9);
        return self::typed('perimeters', "Two similar triangles have corresponding sides in the ratio $m : $n. The perimeter of the smaller is $perimeter. What is the perimeter of the larger?", intdiv($perimeter * $n, $m), null,
            ['check' => 'perimeters', 'm' => $m, 'n' => $n, 'perimeter' => $perimeter]);
    }

    /** Five choices among numbers with square roots in them: each [num, den, rad] is num/den × √rad. */
    private static function surdChoices(string $kind, string $prompt, array $right, array $wrong, ?array $given = null): ?array {
        $value = static fn(array $s): float => round($s[0] / $s[1] * sqrt($s[2]), 6) + 0.0;
        $text = static fn(array $s): string => self::surdText($s[0], $s[1], $s[2]);
        return self::choices($kind, $prompt, $text($right), $value($right), array_map(static fn(array $s): array => [$text($s), $value($s)], $wrong), null, $given);
    }

    private static function gen_sim_right(): ?array {
        switch (self::r(1, 9)) {
            case 1:
                // The altitude to the hypotenuse is the geometric mean of the two pieces of the hypotenuse.
                [$p, $q] = self::pick([[4, 9], [2, 8], [3, 12], [9, 16], [1, 4], [4, 16], [5, 20], [1, 9], [2, 18], [3, 27], [8, 18], [4, 25]]);
                return self::typed('altitude', "The altitude to the hypotenuse of a right triangle divides the hypotenuse into segments $p and $q long. How long is the altitude?", (int)round(sqrt($p * $q)), null,
                    ['check' => 'altitude to hypotenuse', 'p' => $p, 'q' => $q]);
            case 2:
                // A leg is the geometric mean of the hypotenuse and the piece of it next to that leg.
                [$p, $c] = self::pick([[4, 9], [2, 8], [3, 12], [9, 16], [1, 4], [4, 16], [5, 20], [9, 25], [16, 25], [1, 9], [4, 25]]);
                return self::typed('leg', "The altitude to the hypotenuse of a right triangle divides the hypotenuse into segments $p and " . ($c - $p) . " long. How long is the leg next to the segment of length $p?",
                    (int)round(sqrt($p * $c)), null, ['check' => 'leg', 'p' => $p, 'q' => $c - $p]);
            case 3:
                [$p, $h] = self::pick([[4, 6], [2, 4], [3, 6], [9, 12], [1, 2], [4, 8], [5, 10], [1, 3], [8, 12], [4, 10]]);
                return self::typed('other segment', "The altitude to the hypotenuse of a right triangle is $h long, and it divides the hypotenuse into two segments, one of them $p long. How long is the whole hypotenuse?",
                    $p + intdiv($h * $h, $p), null, ['check' => 'hypotenuse', 'p' => $p, 'h' => $h]);
            case 4:
                $s = self::r(2, 12);
                return self::surdChoices('square diagonal', "A square has sides of length $s. How long is its diagonal?", [$s, 1, 2], [[$s, 1, 3], [$s, 2, 2], [2 * $s, 1, 1], [$s, 1, 1], [$s, 2, 3], [2 * $s, 1, 2]],
                    ['check' => 'square diagonal', 's' => $s]);
            case 5:
                $d = 2 * self::r(2, 9);
                return self::surdChoices('square side', "The diagonal of a square is $d long. How long is each side?", [$d, 2, 2], [[$d, 1, 2], [$d, 2, 1], [$d, 2, 3], [$d, 4, 2], [$d, 1, 1], [$d, 3, 3]],
                    ['check' => 'square side', 'd' => $d]);
            case 6:
                $s = 2 * self::r(1, 9);
                return self::surdChoices('equilateral altitude', "An equilateral triangle has sides of length $s. How long is its altitude?", [$s, 2, 3], [[$s, 1, 3], [$s, 2, 2], [$s, 2, 1], [$s, 3, 3], [$s, 1, 2], [$s, 4, 3]],
                    ['check' => 'equilateral altitude', 's' => $s]);
            case 7:
                $s = 2 * self::r(1, 8);
                return self::surdChoices('equilateral area', "An equilateral triangle has sides of length $s. What is its area?", [$s * $s, 4, 3], [[$s * $s, 2, 3], [$s * $s, 4, 2], [$s * $s, 2, 1], [$s * $s, 1, 3], [$s, 2, 3], [$s * $s, 3, 3], [$s * $s, 4, 1]],
                    ['check' => 'equilateral area', 's' => $s]);
            case 8:
                // 30-60-90: short leg, long leg √3 times it, hypotenuse twice it.
                $short = self::r(2, 12);
                [$kind, $prompt, $right] = self::pick([
                    ['30-60-90 long leg', "In a 30°-60°-90° triangle the hypotenuse is " . 2 * $short . ' long. How long is the longer leg?', [$short, 1, 3]],
                    ['30-60-90 long leg', "In a 30°-60°-90° triangle the shorter leg is $short long. How long is the longer leg?", [$short, 1, 3]],
                    ['30-60-90 short leg', 'In a 30°-60°-90° triangle the longer leg is ' . 3 * $short . ' long. How long is the shorter leg?', [3 * $short, 3, 3]],
                    ['30-60-90 hypotenuse', 'In a 30°-60°-90° triangle the longer leg is ' . 3 * $short . ' long. How long is the hypotenuse?', [6 * $short, 3, 3]],
                ]);
                [$n, $d, $rad] = $right;
                return self::surdChoices($kind, $prompt, $right, [[$n, $d, 2], [2 * $n, $d, $rad], [$n, 2 * $d, $rad], [$n, $d, 1], [2 * $n, $d, 1], [$n * 3, $d, 1], [$n, $d * 3, 1], [3 * $n, $d, $rad], [$n, 3 * $d, $rad]],
                    ['check' => $kind, 'short' => $short]);
            default:
                // 45-45-90.
                $leg = self::r(2, 12);
                [$kind, $prompt, $right] = self::pick([
                    ['45-45-90 hypotenuse', "An isosceles right triangle has legs of length $leg. How long is its hypotenuse?", [$leg, 1, 2]],
                    ['45-45-90 leg', 'The hypotenuse of an isosceles right triangle is ' . 2 * $leg . ' long. How long is each leg?', [$leg, 1, 2]],
                    ['45-45-90 area', 'The hypotenuse of an isosceles right triangle is ' . 2 * $leg . ' long. What is its area?', [$leg * $leg, 1, 1]],
                ]);
                [$n, $d, $rad] = $right;
                return self::surdChoices($kind, $prompt, $right, [[$n, $d, 3], [2 * $n, $d, $rad], [$n, 2 * $d, $rad], [$n, $d, $rad === 1 ? 2 : 1], [2 * $n, $d, $rad === 1 ? 2 : 1], [$n, 2, 3], [4 * $n, $d, $rad], [$n, 4 * $d, $rad]],
                    ['check' => $kind, 'leg' => $leg]);
        }
    }
}
