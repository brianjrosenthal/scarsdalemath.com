<?php
declare(strict_types=1);

/**
 * Unit 6 of "Honors Geometry: Hardest Parts" (GeometryPuzzles): circles.
 * Tangents; arcs, central angles and chords; inscribed angles; angles made
 * by chords, secants and tangents; the lengths of their segments; and a
 * review that draws on all five. Each problem carries 'given' (its numbers),
 * and GeometryPuzzlesTest builds the figure with coordinates and measures
 * the answer, so that a wrong formula here would be found.
 */
trait GeometryCircles {

    /** Right triangles with whole sides: [leg, leg, hypotenuse]. */
    private static function triple(): array {
        return self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [6, 8, 10], [9, 12, 15], [7, 24, 25], [20, 21, 29], [12, 16, 20], [15, 20, 25], [10, 24, 26], [9, 40, 41], [12, 35, 37]]);
    }

    private static function gen_circ_tangents(): ?array {
        [$p, $q, $h] = self::triple();
        switch (self::r(1, 9)) {
            case 1:
                return self::typed('tangent length', "A circle has radius $p. Point P is $h from its center. How long is a tangent segment from P to the circle?", $q, null, ['circle' => 'tangent length', 'r' => $p, 'd' => $h]);
            case 2:
                return self::typed('distance to center', "A tangent segment from point P to a circle of radius $p is $q long. How far is P from the center of the circle?", $h, null,
                    ['circle' => 'distance to center', 'r' => $p, 't' => $q]);
            case 3:
                // The two tangents from a point are congruent.
                $x = self::r(3, 12);
                [$a, $c] = [self::r(3, 7), self::r(1, 2)];
                $length = self::r(10, 40);
                [$b, $d] = [$length - $a * $x, $length - $c * $x];
                return self::typed('two tangents', 'PA and PB are tangent to a circle at A and B. PA = ' . self::linear($a, $b) . ' and PB = ' . self::linear($c, $d) . '. How long is PA?', $length, null,
                    ['circle' => 'two tangents', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d]);
            case 4:
                // Radii to the points of tangency are perpendicular to the tangents: the quadrilateral PAOB has two right angles.
                $angle = self::r(20, 140);
                return self::typed('angle between tangents', "PA and PB are tangent to circle O at A and B, and ∠APB = {$angle}°. How many degrees is ∠AOB?", 180 - $angle, null, ['circle' => 'angle between tangents', 'angle' => $angle]);
            case 5:
                // A triangle around a circle: the tangent segments from each vertex are equal, so from A it is (b + c − a)/2.
                [$x, $y, $z] = [self::r(2, 9), self::r(2, 9), self::r(2, 9)];
                return self::typed('triangle around a circle', 'A circle is inscribed in △ABC, touching AB at D. AB = ' . ($x + $y) . ', BC = ' . ($y + $z) . ' and CA = ' . ($z + $x) . '. How long is AD?', $x, null,
                    ['circle' => 'incircle', 'ab' => $x + $y, 'bc' => $y + $z, 'ca' => $z + $x]);
            case 6:
                // A quadrilateral around a circle: the two pairs of opposite sides have the same sum.
                [$w, $x, $y, $z] = [self::r(2, 9), self::r(2, 9), self::r(2, 9), self::r(2, 9)];
                return self::typed('quadrilateral around a circle', 'Quadrilateral ABCD is circumscribed about a circle (each side is tangent to it). AB = ' . ($w + $x) . ', BC = ' . ($x + $y) . ' and CD = ' . ($y + $z)
                    . '. How long is DA?', $z + $w, null, ['circle' => 'tangential quadrilateral', 'ab' => $w + $x, 'bc' => $x + $y, 'cd' => $y + $z]);
            case 7:
                // How many common tangents two circles have, from how far apart their centers are.
                [$r1, $r2] = [self::r(2, 9), self::r(1, 6)];
                if ($r1 <= $r2) {
                    return null;
                }
                $d = self::pick([$r1 + $r2 + self::r(1, 5), $r1 + $r2, self::r($r1 - $r2 + 1, $r1 + $r2 - 1), $r1 - $r2, self::r(0, $r1 - $r2 - 1 < 0 ? 0 : $r1 - $r2 - 1)]);
                if ($d < 0 || ($d === $r1 - $r2 && $d === 0)) {
                    return null;
                }
                $count = $d > $r1 + $r2 ? 4 : ($d === $r1 + $r2 ? 3 : ($d > $r1 - $r2 ? 2 : ($d === $r1 - $r2 ? 1 : 0)));
                return self::typed('common tangents ' . $count, "Two circles have radii $r1 and $r2, and their centers are $d apart. How many common tangent lines do they have?", $count, null,
                    ['circle' => 'common tangents', 'r1' => $r1, 'r2' => $r2, 'd' => $d]);
            case 8:
                // A common external tangent: shift it to the smaller center, and a right triangle appears with leg r1 − r2.
                $r2 = self::r(1, 6);
                return self::typed('external tangent', 'Two circles have radii ' . ($r2 + $p) . " and $r2, and their centers are $h apart. How long is a common EXTERNAL tangent segment (between its two points of tangency)?", $q, null,
                    ['circle' => 'external tangent', 'r1' => $r2 + $p, 'r2' => $r2, 'd' => $h]);
            default:
                // A common internal tangent: the leg is r1 + r2.
                if ($p < 2) {
                    return null;
                }
                $r1 = self::r(1, $p - 1);
                return self::typed('internal tangent', "Two circles have radii $r1 and " . ($p - $r1) . ", and their centers are $h apart. How long is a common INTERNAL tangent segment (between its two points of tangency)?", $q, null,
                    ['circle' => 'internal tangent', 'r1' => $r1, 'r2' => $p - $r1, 'd' => $h]);
        }
    }

    private static function gen_circ_arcs(): ?array {
        [$p, $q, $h] = self::triple();
        switch (self::r(1, 9)) {
            case 1:
                return self::typed('chord length', "A chord of a circle of radius $h is $p from the center. How long is the chord?", 2 * $q, null, ['circle' => 'chord length', 'r' => $h, 'd' => $p]);
            case 2:
                return self::typed('distance to chord', "A chord " . 2 * $q . " long is drawn in a circle of radius $h. How far is the chord from the center?", $p, null, ['circle' => 'distance to chord', 'r' => $h, 'chord' => 2 * $q]);
            case 3:
                return self::typed('radius from chord', 'A chord ' . 2 * $q . " long is $p from the center of a circle. What is the radius of the circle?", $h, null, ['circle' => 'radius from chord', 'chord' => 2 * $q, 'd' => $p]);
            case 4:
                // Two parallel chords: on the same side of the center, or on opposite sides.
                [$r, $c1, $d1, $c2, $d2] = self::pick([[5, 6, 4, 8, 3], [13, 10, 12, 24, 5], [25, 14, 24, 48, 7], [25, 30, 20, 40, 15], [10, 12, 8, 16, 6], [17, 16, 15, 30, 8], [25, 14, 24, 40, 15], [25, 48, 7, 30, 20]]);
                $same = self::r(1, 2) === 1;
                return self::typed('parallel chords ' . ($same ? 'same side' : 'opposite sides'), "Two parallel chords of a circle of radius $r are $c1 and $c2 long, and they are on " . ($same ? 'the SAME side' : 'OPPOSITE sides')
                    . ' of the center. How far apart are the chords?', $same ? abs($d1 - $d2) : $d1 + $d2, null, ['circle' => 'parallel chords', 'r' => $r, 'c1' => $c1, 'c2' => $c2, 'same' => $same]);
            case 5:
                $arc = self::r(20, 170);
                return self::typed('major arc', "A central angle of a circle measures {$arc}°. How many degrees is the MAJOR arc with the same endpoints as the arc it intercepts?", 360 - $arc, null, ['circle' => 'major arc', 'arc' => $arc]);
            case 6:
                // A chord as long as the radius makes an equilateral triangle with the two radii.
                return self::fixed('chord equal to radius', 'A chord of a circle is exactly as long as the radius. How many degrees is the minor arc of the chord?', ['30', '45', '60', '90', '120'], 2, false)
                     + ['given' => ['circle' => 'chord equal to radius']];
            case 7:
                // Arcs in a ratio.
                $parts = self::pick([[1, 2, 3], [2, 3, 4], [1, 3, 5], [3, 4, 5], [1, 1, 2], [2, 3, 5], [1, 2, 2, 4], [1, 2, 3, 4], [2, 3, 3, 4]]);
                $unit = intdiv(360, array_sum($parts));
                if ($unit * array_sum($parts) !== 360) {
                    return null;
                }
                return self::typed('arcs in a ratio', 'Points divide a circle into ' . count($parts) . ' arcs whose measures are in the ratio ' . implode(' : ', $parts) . '. How many degrees is the largest arc?', $unit * max($parts), null,
                    ['circle' => 'arcs in a ratio', 'parts' => $parts]);
            case 8:
                $r = self::pick([3, 4, 6, 8, 9, 10, 12]);
                $angle = self::pick([30, 45, 60, 90, 120, 135, 150, 240, 270]);
                $g = self::gcd($angle * 2 * $r, 360);
                return self::value('arc length', "In a circle of radius $r, how long is an arc of {$angle}°?", M_PI * $angle * 2 * $r / 360, self::piText(intdiv($angle * 2 * $r, $g), intdiv(360, $g)),
                    ['circle' => 'arc length', 'r' => $r, 'angle' => $angle]);
            default:
                $r = self::pick([2, 3, 4, 6, 8, 9, 10, 12]);
                $angle = self::pick([30, 45, 60, 90, 120, 135, 150, 240, 270]);
                $g = self::gcd($angle * $r * $r, 360);
                return self::value('sector area', "In a circle of radius $r, what is the area of a sector with a central angle of {$angle}°?", M_PI * $angle * $r * $r / 360, self::piText(intdiv($angle * $r * $r, $g), intdiv(360, $g)),
                    ['circle' => 'sector area', 'r' => $r, 'angle' => $angle]);
        }
    }

    private static function gen_circ_inscribed(): ?array {
        switch (self::r(1, 9)) {
            case 1:
                $arc = 2 * self::r(10, 85);
                return self::typed('angle from arc', "An inscribed angle intercepts an arc of {$arc}°. How many degrees is the angle?", intdiv($arc, 2), null, ['circle' => 'inscribed', 'arc' => $arc, 'ask' => 'angle']);
            case 2:
                $angle = self::r(10, 85);
                return self::typed('arc from angle', "An inscribed angle measures {$angle}°. How many degrees is the arc it intercepts?", 2 * $angle, null, ['circle' => 'inscribed', 'arc' => 2 * $angle, 'ask' => 'arc']);
            case 3:
                $central = 2 * self::r(15, 85);
                return self::typed('central and inscribed', "A central angle and an inscribed angle intercept the same arc. The central angle measures {$central}°. How many degrees is the inscribed angle?", intdiv($central, 2), null,
                    ['circle' => 'inscribed', 'arc' => $central, 'ask' => 'angle']);
            case 4:
                // An angle inscribed in a semicircle is a right angle.
                $a = self::r(15, 75);
                return self::typed('semicircle', "AB is a diameter of a circle and C is another point on the circle. ∠CAB = {$a}°. How many degrees is ∠CBA?", 90 - $a, null, ['circle' => 'semicircle', 'a' => $a]);
            case 5:
                // Opposite angles of an inscribed quadrilateral are supplementary.
                $x = self::r(4, 15);
                [$a, $c] = [self::r(2, 6), self::r(1, 5)];
                $first = self::r(50, 130);
                [$b, $d] = [$first - $a * $x, 180 - $first - $c * $x];
                return self::typed('inscribed quadrilateral', 'Quadrilateral ABCD is inscribed in a circle. ∠A = (' . self::linear($a, $b) . ')° and ∠C = (' . self::linear($c, $d) . ')°. How many degrees is ∠A?', $first, null,
                    ['circle' => 'cyclic', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d]);
            case 6:
                $arc = 2 * self::r(15, 85);
                return self::typed('tangent and chord', "A tangent and a chord meet at a point of a circle, and the arc cut off between them is {$arc}°. How many degrees is the angle between the tangent and the chord?", intdiv($arc, 2),
                    null, ['circle' => 'tangent chord', 'arc' => $arc]);
            case 7:
                // A triangle inscribed in a circle: each angle is half the arc opposite it.
                $parts = self::pick([[1, 2, 3], [2, 3, 4], [3, 4, 5], [1, 1, 2], [2, 3, 5], [1, 3, 5], [4, 5, 6], [2, 2, 5]]);
                $unit = intdiv(360, array_sum($parts));
                return self::typed('inscribed triangle', 'The vertices of a triangle divide its circumscribed circle into three arcs in the ratio ' . implode(' : ', $parts) . '. How many degrees is the largest angle of the triangle?',
                    intdiv($unit * max($parts), 2), null, ['circle' => 'inscribed triangle', 'parts' => $parts]);
            case 8:
                // Two inscribed angles on the same arc are equal.
                $x = self::r(3, 12);
                [$a, $c] = [self::r(3, 7), self::r(1, 2)];
                $angle = self::r(20, 80);
                [$b, $d] = [$angle - $a * $x, $angle - $c * $x];
                return self::typed('same arc', 'Inscribed angles ∠ACB and ∠ADB intercept the same arc AB. ∠ACB = (' . self::linear($a, $b) . ')° and ∠ADB = (' . self::linear($c, $d) . ')°. How many degrees is arc AB?', 2 * $angle, null,
                    ['circle' => 'same arc', 'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d]);
            default:
                // An inscribed angle and the arcs of a quadrilateral.
                $arcs = [2 * self::r(20, 50), 2 * self::r(20, 50), 2 * self::r(20, 50)];
                $last = 360 - array_sum($arcs);
                if ($last < 20) {
                    return null;
                }
                return self::typed('quadrilateral from arcs', "Quadrilateral ABCD is inscribed in a circle. Arc AB = {$arcs[0]}°, arc BC = {$arcs[1]}° and arc CD = {$arcs[2]}°. How many degrees is ∠B?",
                    intdiv($arcs[2] + $last, 2), null, ['circle' => 'quadrilateral from arcs', 'arcs' => [...$arcs, $last]]);
        }
    }

    private static function gen_circ_other(): ?array {
        // Two arcs: the far one and the near one for an angle outside; the two intercepted ones for an angle inside.
        $near = 2 * self::r(10, 50);
        $far = $near + 2 * self::r(10, 60);
        if ($near + $far >= 340) {
            return null;
        }
        switch (self::r(1, 8)) {
            case 1:
                return self::typed('inside', "Two chords intersect inside a circle. One of the angles they form intercepts an arc of {$near}°, and its vertical angle intercepts an arc of {$far}°. How many degrees is that angle?",
                    intdiv($near + $far, 2), null, ['circle' => 'inside', 'near' => $near, 'far' => $far, 'ask' => 'angle']);
            case 2:
                return self::typed('inside, find arc', 'Two chords intersect inside a circle, forming an angle of ' . intdiv($near + $far, 2) . "°. The arc that this angle intercepts is {$near}°. How many degrees is the arc intercepted by its vertical angle?",
                    $far, null, ['circle' => 'inside', 'near' => $near, 'far' => $far, 'ask' => 'arc']);
            case 3:
                return self::typed('two secants', "Two secants from a point outside a circle intercept arcs of {$far}° and {$near}°. How many degrees is the angle between the secants?", intdiv($far - $near, 2), null,
                    ['circle' => 'outside', 'near' => $near, 'far' => $far, 'ask' => 'angle']);
            case 4:
                return self::typed('secant and tangent', "A secant and a tangent from a point outside a circle intercept arcs of {$far}° and {$near}°. How many degrees is the angle between them?", intdiv($far - $near, 2), null,
                    ['circle' => 'outside', 'near' => $near, 'far' => $far, 'ask' => 'angle']);
            case 5:
                return self::typed('outside, find arc', 'Two secants from a point outside a circle form an angle of ' . intdiv($far - $near, 2) . "°. The nearer of the two arcs they intercept is {$near}°. How many degrees is the farther arc?",
                    $far, null, ['circle' => 'outside', 'near' => $near, 'far' => $far, 'ask' => 'far']);
            case 6:
                // Two tangents: the two arcs make the whole circle.
                $minor = 2 * self::r(30, 85);
                return self::typed('two tangents', "Two tangents to a circle from an outside point touch it at A and B. The minor arc AB is {$minor}°. How many degrees is the angle between the tangents?", 180 - $minor, null,
                    ['circle' => 'two tangents angle', 'minor' => $minor]);
            case 7:
                $angle = 2 * self::r(10, 60);
                return self::typed('two tangents, find arc', "Two tangents to a circle from an outside point form an angle of {$angle}°. How many degrees is the MAJOR arc between the points of tangency?", 180 + $angle, null,
                    ['circle' => 'two tangents major', 'angle' => $angle]);
            default:
                $where = self::pick(['inside', 'outside', 'on', 'center']);
                $text = ['inside' => 'inside the circle (but not at the center), where two chords cross', 'outside' => 'outside the circle, where two secants meet', 'on' => 'on the circle (an inscribed angle)', 'center' => 'at the center'][$where];
                $options = ['The measure of its intercepted arc', 'Half the measure of its intercepted arc', 'Half the SUM of the two intercepted arcs', 'Half the DIFFERENCE of the two intercepted arcs', 'Twice the measure of its intercepted arc'];
                return self::fixed('rule ' . $where, "An angle has its vertex $text. Its measure is:", $options, ['center' => 0, 'on' => 1, 'inside' => 2, 'outside' => 3][$where], false);
        }
    }

    private static function gen_circ_segments(): ?array {
        switch (self::r(1, 8)) {
            case 1:
                // Two chords: the products of the pieces are equal.
                [$a, $b, $c] = [self::r(2, 12), self::r(2, 12), self::r(2, 12)];
                if (($a * $b) % $c !== 0 || $a === $c || $b === $c) {
                    return null;
                }
                return self::typed('chords', "Chords AB and CD intersect at E inside a circle. AE = $a, EB = $b and CE = $c. How long is ED?", intdiv($a * $b, $c), null, ['circle' => 'chords', 'a' => $a, 'b' => $b, 'c' => $c]);
            case 2:
                // Two chords with a quadratic: x(x + k) = c·d.
                [$x, $k] = [self::r(2, 9), self::r(1, 8)];
                $product = $x * ($x + $k);
                $pairs = array_values(array_filter(range(2, 20), static fn(int $c): bool => $product % $c === 0 && intdiv($product, $c) >= 2 && $c <= intdiv($product, $c)));
                if ($pairs === []) {
                    return null;
                }
                $c = self::pick($pairs);
                return self::typed('chords quadratic', "Chords AB and CD intersect at E inside a circle. CE = $c and ED = " . intdiv($product, $c) . ". AE = x and EB = x + $k. How long is chord AB?", 2 * $x + $k, null,
                    ['circle' => 'chords quadratic', 'c' => $c, 'd' => intdiv($product, $c), 'k' => $k]);
            case 3:
            case 4:
                // Two secants from P: outside part times whole secant is the same for both.
                [$pa, $ab, $pc] = [self::r(2, 9), self::r(2, 14), self::r(2, 9)];
                $whole = $pa * ($pa + $ab);
                if ($whole % $pc !== 0 || intdiv($whole, $pc) <= $pc || $pc === $pa) {
                    return null;
                }
                $cd = intdiv($whole, $pc) - $pc;
                return self::typed('two secants', "From point P outside a circle, one secant meets the circle at A and then B, and another at C and then D. PA = $pa, AB = $ab and PC = $pc. How long is the chord CD?", $cd, null,
                    ['circle' => 'secants', 'pa' => $pa, 'ab' => $ab, 'pc' => $pc]);
            case 5:
                // A tangent and a secant: tangent squared is outside part times whole.
                [$pa, $t] = [self::r(2, 9), self::r(4, 16)];
                if (($t * $t) % $pa !== 0 || intdiv($t * $t, $pa) <= $pa) {
                    return null;
                }
                return self::typed('tangent and secant', "From point P outside a circle, a tangent PT is $t long, and a secant meets the circle at A and then B, with PA = $pa. How long is the chord AB?", intdiv($t * $t, $pa) - $pa, null,
                    ['circle' => 'tangent secant', 'pa' => $pa, 't' => $t, 'ask' => 'chord']);
            case 6:
                [$pa, $ab] = self::pick([[4, 5], [2, 6], [3, 9], [9, 7], [1, 8], [4, 12], [5, 15], [2, 16], [8, 10], [3, 24], [1, 3], [9, 16], [4, 21]]);
                return self::typed('tangent from secant', "From point P outside a circle, a secant meets the circle at A and then B, with PA = $pa and AB = $ab. How long is the tangent segment from P to the circle?",
                    (int)round(sqrt($pa * ($pa + $ab))), null, ['circle' => 'tangent secant', 'pa' => $pa, 'ab' => $ab, 'ask' => 'tangent']);
            case 7:
                // A diameter perpendicular to a chord bisects it: (half chord)² = the product of the two pieces of the diameter.
                [$m, $n] = self::pick([[1, 4], [2, 8], [4, 9], [1, 9], [3, 12], [4, 16], [2, 18], [9, 16], [1, 16], [4, 25]]);
                return self::typed('diameter and chord', "A diameter of a circle is perpendicular to a chord and divides the diameter into segments $m and $n long. How long is the chord?", 2 * (int)round(sqrt($m * $n)), null,
                    ['circle' => 'diameter and chord', 'm' => $m, 'n' => $n]);
            default:
                $where = self::pick(['chords', 'secants', 'tangent']);
                $text = ['chords' => 'Two chords AB and CD intersect at E inside a circle', 'secants' => 'From P outside a circle, one secant meets the circle at A then B, and another at C then D',
                         'tangent' => 'From P outside a circle, PT is a tangent segment and a secant meets the circle at A then B'][$where];
                $options = ['AE · EB = CE · ED', 'PA · PB = PC · PD', 'PT² = PA · PB', 'PA · AB = PC · CD', 'PT² = PA · AB'];
                return self::fixed('rule ' . $where, "$text. Which equation is true?", $options, ['chords' => 0, 'secants' => 1, 'tangent' => 2][$where], false);
        }
    }

    private static function gen_circ_review(): ?array {
        $from = self::pick(['tangents', 'arcs', 'inscribed', 'other', 'segments', 'bank', 'bank']);
        if ($from === 'bank') {
            return self::bank('geo_circ_review');
        }
        $puzzle = self::{'gen_circ_' . $from}();
        if ($puzzle !== null) {
            $puzzle['kind'] = $from . ' ' . $puzzle['kind'];
        }
        return $puzzle;
    }
}
