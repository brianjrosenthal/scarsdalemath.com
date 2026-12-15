<?php
declare(strict_types=1);

/**
 * Unit 7 of "Honors Geometry: Hardest Parts" (GeometryPuzzles): solid
 * geometry. Prisms and cylinders; pyramids and cones; where the formulas for
 * a pyramid and a sphere come from; the frustum; and similar solids. Each
 * problem with numbers carries 'given', from which GeometryPuzzlesTest
 * measures the solid again (a volume by adding up thin slices), so a wrong
 * formula here would be found.
 */
trait GeometrySolids {

    /** A multiple of π to be found: typed half the time, else five choices made by the usual slips. $slips: other multiples as [num, den]. */
    private static function piAnswer(string $kind, string $prompt, int $num, int $den, array $slips, ?array $given = null): ?array {
        if (self::r(1, 2) === 1) {
            return self::value($kind, $prompt, M_PI * $num / $den, self::piText($num, $den), $given, 'like 12π or 9π/2');
        }
        $candidates = [];
        foreach ([...$slips, [$num * 2, $den], [$num, $den * 2], [$num * 3, $den], [$num, $den * 3], [$num * 4, $den], [$num * 3, $den * 2], [$num * 2, $den * 3], [$num * 3, $den * 4], [$num * 4, $den * 3]] as [$n, $d]) {
            if ($n > 0) {
                $candidates[] = [self::piText((int)$n, (int)$d), round($n / $d, 6) + 0.0];
            }
        }
        // The slips given are offered first.
        $wrong = [];
        $taken = [(string)(round($num / $den, 6) + 0.0) => true];
        foreach ([array_slice($candidates, 0, count($slips)), self::shuffled(array_slice($candidates, count($slips)))] as $part) {
            foreach ($part as [$text, $key]) {
                if (!isset($taken[(string)$key]) && count($wrong) < 4) {
                    $taken[(string)$key] = true;
                    $wrong[] = [$text, $key];
                }
            }
        }
        return self::choices($kind, $prompt, self::piText($num, $den), round($num / $den, 6) + 0.0, $wrong, null, $given);
    }

    private static function gen_solid_prisms(): ?array {
        switch (self::r(1, 9)) {
            case 1:
                [$l, $w, $h, $d] = self::pick([[1, 2, 2, 3], [2, 3, 6, 7], [1, 4, 8, 9], [2, 6, 9, 11], [4, 4, 7, 9], [3, 4, 12, 13], [2, 10, 11, 15], [6, 6, 7, 11], [2, 4, 4, 6], [4, 6, 12, 14]]);
                return self::typed('box diagonal', "A rectangular box is $l by $w by $h. How long is its diagonal (from one corner to the opposite corner, through the inside)?", $d, null, ['solid' => 'box diagonal', 'dims' => [$l, $w, $h]]);
            case 2:
                [$l, $w, $h] = [self::r(2, 9), self::r(2, 9), self::r(2, 9)];
                return self::typed('box area', "A rectangular box is $l by $w by $h. What is its total surface area?", 2 * ($l * $w + $w * $h + $l * $h), null, ['solid' => 'box area', 'dims' => [$l, $w, $h]]);
            case 3:
                // A right prism on a right triangle: lateral area is the perimeter of the base times the height.
                [$p, $q, $c] = self::triple();
                $h = self::r(2, 12);
                $ask = self::pick(['lateral area', 'total area', 'volume']);
                $answer = ['lateral area' => ($p + $q + $c) * $h, 'total area' => ($p + $q + $c) * $h + $p * $q, 'volume' => intdiv($p * $q, 2) * $h][$ask];
                if ($p * $q % 2 === 1) {
                    return null;
                }
                return self::typed('triangular prism ' . $ask, "A right prism is $h high, and its bases are right triangles with legs $p and $q. What is its $ask?", $answer, null,
                    ['solid' => 'triangular prism', 'legs' => [$p, $q], 'h' => $h, 'ask' => $ask]);
            case 4:
                $s = self::r(2, 12);
                return self::surdChoices('cube diagonal', "A cube has edges of length $s. How long is its diagonal (through the inside, corner to opposite corner)?", [$s, 1, 3], [[$s, 1, 2], [3 * $s, 1, 1], [2 * $s, 1, 1], [$s, 2, 3], [$s, 1, 6], [2 * $s, 1, 3]],
                    ['solid' => 'cube diagonal', 's' => $s]);
            case 5:
                $s = self::r(2, 9);
                return self::typed('cube from volume', 'A cube has volume ' . $s ** 3 . '. What is its total surface area?', 6 * $s * $s, null, ['solid' => 'cube from volume', 'volume' => $s ** 3]);
            case 6:
                [$r, $h] = [self::r(2, 9), self::r(2, 12)];
                return self::piAnswer('cylinder volume', "A cylinder has radius $r and height $h. What is its volume?", $r * $r * $h, 1, [[2 * $r * $h, 1], [$r * $r * $h, 3], [$r * $h, 1]], ['solid' => 'cylinder', 'r' => $r, 'h' => $h, 'ask' => 'volume']);
            case 7:
                [$r, $h] = [self::r(2, 9), self::r(2, 12)];
                return self::piAnswer('cylinder lateral area', "A cylinder has radius $r and height $h. What is its lateral area (the curved surface only)?", 2 * $r * $h, 1, [[$r * $r * $h, 1], [2 * $r * ($r + $h), 1], [$r * $h, 1]],
                    ['solid' => 'cylinder', 'r' => $r, 'h' => $h, 'ask' => 'lateral area']);
            case 8:
                [$r, $h] = [self::r(2, 9), self::r(2, 12)];
                return self::piAnswer('cylinder total area', "A cylinder has radius $r and height $h. What is its total surface area?", 2 * $r * ($r + $h), 1, [[2 * $r * $h, 1], [$r * (2 * $h + $r), 1], [$r * $r * $h, 1]],
                    ['solid' => 'cylinder', 'r' => $r, 'h' => $h, 'ask' => 'total area']);
            default:
                // A right prism on a regular hexagon: six equilateral triangles in the base.
                $s = 2 * self::r(1, 5);
                $h = self::r(2, 9);
                return self::surdChoices('hexagonal prism', "A right prism is $h high, and its bases are regular hexagons with sides of length $s. What is its volume?", [3 * $s * $s * $h, 2, 3],
                    [[3 * $s * $s * $h, 4, 3], [$s * $s * $h, 4, 3], [6 * $s * $s * $h, 1, 3], [3 * $s * $s * $h, 2, 1], [6 * $s * $h, 1, 1], [$s * $s * $h, 2, 3]], ['solid' => 'hexagonal prism', 's' => $s, 'h' => $h]);
        }
    }

    private static function gen_solid_pyramids(): ?array {
        // Half the base edge (or the radius), the height, and the slant height: a right triangle.
        [$a, $h, $l] = self::triple();
        switch (self::r(1, 9)) {
            case 1:
                return self::typed('pyramid slant', 'A regular square pyramid has base edges of length ' . 2 * $a . " and height $h. What is its slant height?", $l, null, ['solid' => 'square pyramid', 'edge' => 2 * $a, 'h' => $h, 'ask' => 'slant']);
            case 2:
                return self::typed('pyramid height', 'A regular square pyramid has base edges of length ' . 2 * $a . " and slant height $l. What is its height?", $h, null, ['solid' => 'square pyramid', 'edge' => 2 * $a, 'h' => $h, 'ask' => 'height']);
            case 3:
                return self::typed('pyramid lateral area', 'A regular square pyramid has base edges of length ' . 2 * $a . " and height $h. What is its lateral area?", 4 * $a * $l, null,
                    ['solid' => 'square pyramid', 'edge' => 2 * $a, 'h' => $h, 'ask' => 'lateral area']);
            case 4:
                return self::typed('pyramid total area', 'A regular square pyramid has base edges of length ' . 2 * $a . " and slant height $l. What is its total surface area?", 4 * $a * $l + 4 * $a * $a, null,
                    ['solid' => 'square pyramid', 'edge' => 2 * $a, 'h' => $h, 'ask' => 'total area']);
            case 5:
                if ((4 * $a * $a * $h) % 3 !== 0) {
                    return null;
                }
                return self::typed('pyramid volume', 'A regular square pyramid has base edges of length ' . 2 * $a . " and slant height $l. What is its volume?", intdiv(4 * $a * $a * $h, 3), null,
                    ['solid' => 'square pyramid', 'edge' => 2 * $a, 'h' => $h, 'ask' => 'volume']);
            case 6:
                return self::piAnswer('cone volume', "A cone has radius $a and slant height $l. What is its volume?", $a * $a * $h, 3, [[$a * $a * $l, 3], [$a * $a * $h, 1], [$a * $l, 1]], ['solid' => 'cone', 'r' => $a, 'h' => $h, 'ask' => 'volume']);
            case 7:
                return self::piAnswer('cone lateral area', "A cone has radius $a and height $h. What is its lateral area (the curved surface only)?", $a * $l, 1, [[$a * $h, 1], [$a * ($a + $l), 1], [2 * $a * $l, 1]],
                    ['solid' => 'cone', 'r' => $a, 'h' => $h, 'ask' => 'lateral area']);
            case 8:
                return self::piAnswer('cone total area', "A cone has radius $a and height $h. What is its total surface area?", $a * ($a + $l), 1, [[$a * $l, 1], [$a * ($a + $h), 1], [$a * $a * $h, 3]],
                    ['solid' => 'cone', 'r' => $a, 'h' => $h, 'ask' => 'total area']);
            default:
                // A cone and a cylinder (or a pyramid and a prism) on the same base and of the same height.
                $volume = 3 * self::r(4, 30);
                [$big, $small] = self::pick([['cylinder', 'cone'], ['prism', 'pyramid']]);
                if (self::r(1, 2) === 1) {
                    return self::typed('a third', "A $small and a $big have congruent bases and the same height. The volume of the $big is $volume. What is the volume of the $small?", intdiv($volume, 3), null,
                        ['solid' => 'a third', 'volume' => $volume, 'ask' => 'small']);
                }
                return self::typed('three times', "A $small and a $big have congruent bases and the same height. The volume of the $small is $volume. What is the volume of the $big?", 3 * $volume, null,
                    ['solid' => 'a third', 'volume' => $volume, 'ask' => 'big']);
        }
    }

    private static function gen_solid_derive(): ?array {
        if (self::r(1, 2) === 1) {
            return self::bank('geo_solid_derive');
        }
        $r = self::pick([1, 2, 3, 4, 5, 6, 9]);
        switch (self::r(1, 5)) {
            case 1:
                return self::piAnswer('sphere volume', "What is the volume of a sphere of radius $r?", 4 * $r ** 3, 3, [[4 * $r * $r, 1], [$r ** 3, 3], [4 * $r ** 3, 1]], ['solid' => 'sphere', 'r' => $r, 'ask' => 'volume']);
            case 2:
                return self::piAnswer('sphere area', "What is the surface area of a sphere of radius $r?", 4 * $r * $r, 1, [[4 * $r ** 3, 3], [$r * $r, 1], [2 * $r * $r, 1]], ['solid' => 'sphere', 'r' => $r, 'ask' => 'area']);
            case 3:
                return self::piAnswer('hemisphere volume', "What is the volume of a hemisphere (half a sphere) of radius $r?", 2 * $r ** 3, 3, [[4 * $r ** 3, 3], [2 * $r * $r, 1], [$r ** 3, 3]], ['solid' => 'sphere', 'r' => $r, 'ask' => 'hemisphere']);
            case 4:
                // The slice of a hemisphere at height k is a circle of radius √(r² − k²): the same area as the ring between the cylinder and the cone.
                [$k, $q, $c] = self::triple();
                return self::piAnswer('slice of a sphere', "A sphere of radius $c is cut by a plane $k from its center. What is the area of the circle where they meet?", $q * $q, 1, [[$c * $c, 1], [$k * $k, 1], [2 * $q, 1]],
                    ['solid' => 'slice', 'r' => $c, 'k' => $k]);
            default:
                return self::piAnswer('sphere from area', 'The surface area of a sphere is ' . self::piText(4 * $r * $r) . '. What is its volume?', 4 * $r ** 3, 3, [[4 * $r ** 3, 1], [$r ** 3, 3], [2 * $r ** 3, 3]],
                    ['solid' => 'sphere', 'r' => $r, 'ask' => 'volume']);
        }
    }

    private static function gen_solid_frustum(): ?array {
        $kind = self::r(1, 9);
        if ($kind <= 2) {
            return self::bank('geo_solid_frustum');
        }
        // The radii (or half-edges) of the two bases differ by one leg of a right triangle; the height is the other leg, the slant height the hypotenuse.
        [$p, $q, $c] = self::triple();
        if ($kind === 3) {
            [$R, $r, $h] = [self::r(3, 9), self::r(1, 5), self::r(2, 9)];
            if ($r >= $R || ($h * ($R * $R + $R * $r + $r * $r)) % 3 !== 0) {
                return null;
            }
            return self::piAnswer('cone frustum volume', "A frustum of a cone has bases of radius $R and $r and is $h high. What is its volume?", $h * ($R * $R + $R * $r + $r * $r), 3,
                [[$h * ($R * $R + $r * $r), 2], [$h * ($R * $R + $r * $r), 3], [$h * ($R * $R - $r * $r), 3]], ['solid' => 'cone frustum', 'R' => $R, 'r' => $r, 'h' => $h, 'ask' => 'volume']);
        }
        if ($kind === 4) {
            [$a, $b, $h] = [self::r(3, 10), self::r(1, 6), self::r(2, 9)];
            if ($b >= $a || ($h * ($a * $a + $a * $b + $b * $b)) % 3 !== 0) {
                return null;
            }
            return self::typed('pyramid frustum volume', "A frustum of a square pyramid has square bases with sides $a and $b, and is $h high. What is its volume?", intdiv($h * ($a * $a + $a * $b + $b * $b), 3), null,
                ['solid' => 'pyramid frustum', 'a' => $a, 'b' => $b, 'h' => $h]);
        }
        if ($kind === 5) {
            $r = self::r(1, 6);
            return self::typed('frustum slant', 'A frustum of a cone has bases of radius ' . ($r + $p) . " and $r and is $q high. What is its slant height?", $c, null, ['solid' => 'cone frustum', 'R' => $r + $p, 'r' => $r, 'h' => $q, 'ask' => 'slant']);
        }
        if ($kind === 6) {
            $r = self::r(1, 6);
            return self::piAnswer('frustum lateral area', 'A frustum of a cone has bases of radius ' . ($r + $p) . " and $r and is $q high. What is its lateral area (the curved surface only)?", (2 * $r + $p) * $c, 1,
                [[(2 * $r + $p) * $q, 1], [($r + $p) * $c, 1], [2 * (2 * $r + $p) * $c, 1]], ['solid' => 'cone frustum', 'R' => $r + $p, 'r' => $r, 'h' => $q, 'ask' => 'lateral area']);
        }
        if ($kind === 7) {
            // The whole cone the frustum was cut from: similar triangles.
            [$R, $r] = self::pick([[6, 2], [6, 3], [6, 4], [8, 2], [8, 4], [8, 6], [9, 3], [9, 6], [10, 5], [10, 2], [12, 4], [12, 8], [12, 9], [4, 2], [4, 3], [5, 3], [10, 4]]);
            $h = ($R - $r) * self::r(1, 4);
            return self::typed('whole cone', "A frustum with bases of radius $R and $r and height $h was made by cutting the top off a cone. How high was the whole cone?", intdiv($h * $R, $R - $r), null,
                ['solid' => 'whole cone', 'R' => $R, 'r' => $r, 'h' => $h]);
        }
        if ($kind === 8) {
            // A cone cut parallel to its base at a fraction of its height: the top is a similar cone.
            [$m, $n] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4]]);
            $volume = $n ** 3 * self::r(1, 6);
            return self::typed('cut cone', "A cone has volume $volume. It is cut by a plane parallel to its base, $m/$n of the way from the vertex to the base. What is the volume of the frustum (the bottom part)?",
                $volume - intdiv($volume * $m ** 3, $n ** 3), null, ['solid' => 'cut cone', 'volume' => $volume, 'm' => $m, 'n' => $n]);
        }
        // The same in terms of π: the small cone is taken away from the big one.
        [$R, $H] = self::pick([[6, 8], [6, 12], [9, 12], [4, 6], [8, 12], [10, 12], [3, 4], [12, 9], [6, 4]]);
        [$m, $n] = $H % 2 === 0 && $R % 2 === 0 ? [1, 2] : [1, 3];
        if ($R % $n !== 0 || $H % $n !== 0) {
            return null;
        }
        [$r, $top] = [intdiv($R * $m, $n), intdiv($H * $m, $n)];
        return self::piAnswer('big cone minus small cone', "A cone of radius $R and height $H is cut by a plane parallel to its base, $top below the vertex. What is the volume of the frustum that is left when the top is removed?",
            $R * $R * $H - $r * $r * $top, 3, [[$R * $R * $H, 3], [$r * $r * $top, 3], [($R * $R - $r * $r) * ($H - $top), 3]], ['solid' => 'cone frustum', 'R' => $R, 'r' => $r, 'h' => $H - $top, 'ask' => 'volume']);
    }

    private static function gen_solid_similar(): ?array {
        $kind = self::r(1, 8);
        if ($kind === 1) {
            return self::bank('geo_solid_similar');
        }
        [$m, $n] = self::pick([[1, 2], [2, 3], [3, 4], [1, 3], [2, 5], [3, 5], [4, 5], [1, 4]]);
        $shape = self::pick(['cones', 'pyramids', 'cylinders', 'prisms', 'spheres']);
        $part = $shape === 'spheres' ? 'radii' : 'heights';
        switch ($kind) {
            case 2:
                $volume = $m ** 3 * self::r(1, 5);
                return self::typed('volume from scale', "Two similar $shape have $part in the ratio $m : $n. The volume of the smaller is $volume. What is the volume of the larger?", intdiv($volume * $n ** 3, $m ** 3), null,
                    ['solid' => 'similar', 'm' => $m, 'n' => $n, 'value' => $volume, 'from' => 3, 'to' => 3]);
            case 3:
                $area = $m * $m * self::r(2, 9);
                return self::typed('area from scale', "Two similar $shape have $part in the ratio $m : $n. The surface area of the smaller is $area. What is the surface area of the larger?", intdiv($area * $n * $n, $m * $m), null,
                    ['solid' => 'similar', 'm' => $m, 'n' => $n, 'value' => $area, 'from' => 2, 'to' => 2]);
            case 4:
                $unit = self::r(1, 4);
                $area = $m * $m * self::r(2, 8);
                return self::typed('area from volumes', "Two similar $shape have volumes " . $m ** 3 * $unit . ' and ' . $n ** 3 * $unit . ". The surface area of the smaller is $area. What is the surface area of the larger?",
                    intdiv($area * $n * $n, $m * $m), null, ['solid' => 'similar volumes', 'v1' => $m ** 3 * $unit, 'v2' => $n ** 3 * $unit, 'value' => $area, 'to' => 2]);
            case 5:
                $unit = self::r(1, 5);
                $volume = $m ** 3 * self::r(1, 4);
                return self::typed('volume from areas', "Two similar $shape have surface areas " . $m * $m * $unit . ' and ' . $n * $n * $unit . ". The volume of the smaller is $volume. What is the volume of the larger?",
                    intdiv($volume * $n ** 3, $m ** 3), null, ['solid' => 'similar areas', 'a1' => $m * $m * $unit, 'a2' => $n * $n * $unit, 'value' => $volume, 'to' => 3]);
            case 6:
                $unit = self::r(1, 4);
                $edge = $m * self::r(1, 5);
                return self::typed('length from volumes', "Two similar $shape have volumes " . $m ** 3 * $unit . ' and ' . $n ** 3 * $unit . '. ' . ($shape === 'spheres' ? 'The radius' : 'The height') . " of the smaller is $edge. What is it for the larger?",
                    intdiv($edge * $n, $m), null, ['solid' => 'similar volumes', 'v1' => $m ** 3 * $unit, 'v2' => $n ** 3 * $unit, 'value' => $edge, 'to' => 1]);
            case 7:
                $k = self::r(2, 5);
                return self::typed('every length times k', "Every length of a solid is multiplied by $k. By what number is its volume multiplied?", $k ** 3, null, ['solid' => 'scale', 'k' => $k, 'to' => 3]);
            default:
                $k = self::r(2, 6);
                return self::typed('every length times k, area', "Every length of a solid is multiplied by $k. By what number is its surface area multiplied?", $k * $k, null, ['solid' => 'scale', 'k' => $k, 'to' => 2]);
        }
    }
}
