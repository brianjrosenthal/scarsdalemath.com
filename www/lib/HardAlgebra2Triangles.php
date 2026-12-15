<?php
declare(strict_types=1);

/**
 * Unit 9 of "Hard Algebra II" (HardAlgebra2Puzzles): trigonometric
 * coordinates, the Law of Cosines, the area ½ab sin C, the Law of Sines, the
 * ambiguous case, solving triangles, vectors and navigation, sinusoidal
 * graphs, and word problems with sinusoids. No calculator: every angle is a
 * special one (or its sine or cosine is given as a fraction) and every answer
 * is exact.
 *
 * There are no pictures. A triangle is said in words, "In △ABC, a = 5, b = 8
 * and C = 60°", side a being opposite angle A.
 *
 * 'given' holds, for the tests, either
 *   'tri' (the triangle's data as on the page: 'a' => 5, 'b' => '6√2', 'C' => 60, 'cosC' => '1/8', 'sinC' => '3/5')
 *         and 'ask' (what is wanted: a side, an angle, 'area', 'perimeter', 'cosA', 'sinB', 'altA', 'count', 'angleSet'), or
 *   'q' (which kind of question) and its numbers, or
 *   'f' (a sinusoid written as on the page) and 'ask', or
 *   'story' with 'hi', 'lo', 'tHi', 'tLo' (a sinusoid's high and low values and when it first has them).
 */
final class HardAlgebra2Triangles {
    use HardAlgebra2Core;

    public const UNIT = 'triangles';

    public const SKILLS = [
        'ha2_trig_coordinates' => ['title' => 'Trigonometric coordinates',
            'trick' => 'The point r units from the origin on the terminal side of θ is (r cos θ, r sin θ): x goes with COSINE, y with SINE. Going the other way, from a point (x, y): r = √(x² + y²), cos θ = x/r, sin θ = y/r, tan θ = y/x. The signs of x and y tell you the quadrant; find the reference angle and then place it there.'],
        'ha2_law_of_cosines' => ['title' => 'The Law of Cosines',
            'trick' => 'In △ABC side a is opposite angle A, b opposite B, c opposite C. c² = a² + b² − 2ab cos C: the angle is the one BETWEEN the two sides and opposite the side you find. When C is obtuse its cosine is negative, so the last term is ADDED. From three sides: cos C = (a² + b² − c²)/(2ab). If c is the longest side, the triangle is acute, right or obtuse as c² is less than, equal to or more than a² + b².'],
        'ha2_triangle_area' => ['title' => 'The area of a triangle: ½ab sin C',
            'trick' => 'Area = ½ab sin C, with C the angle BETWEEN sides a and b. sin(180° − C) = sin C, so an angle and its supplement give the same area: sin 150° = sin 30° = 1/2, sin 120° = sin 60° = √3/2, sin 135° = sin 45° = √2/2. A parallelogram is two such triangles: ab sin C. An equilateral triangle with side s has area s²√3/4, and a regular hexagon is six of them.'],
        'ha2_law_of_sines' => ['title' => 'The Law of Sines',
            'trick' => 'a/sin A = b/sin B = c/sin C, and each of these is the diameter of the circumscribed circle. You need a side and the angle OPPOSITE it: so it serves for AAS, ASA (find the third angle first: the angles add to 180°) and SSA. For SAS and SSS there is no such pair, and you need the Law of Cosines. Sides are in the ratio of the SINES of their opposite angles, not of the angles.'],
        'ha2_ambiguous_case' => ['title' => 'The ambiguous case (SSA)',
            'trick' => 'Given A, the side a opposite it and another side b. The height is h = b sin A. If A is acute: a < h gives no triangle; a = h gives one (a right triangle); h < a < b gives TWO; a ≥ b gives one. If A is right or obtuse: one triangle when a > b, otherwise none. With the Law of Sines: sin B gives two angles, B and 180° − B; keep each one for which A + B is less than 180°.'],
        'ha2_solving_triangles' => ['title' => 'Solving triangles',
            'trick' => 'SSS and SAS: start with the Law of Cosines. ASA and AAS: find the third angle, then the Law of Sines. SSA: the Law of Sines, and look for two triangles, one or none. The largest angle is opposite the longest side. There is no triangle when one side is as long as the other two together, when two angles add to 180° or more, or when a sine comes out greater than 1.'],
        'ha2_vectors' => ['title' => 'Vectors and navigation',
            'trick' => 'A vector has a magnitude and a direction; a scalar has only a size. A vector of magnitude r at angle θ has components (r cos θ, r sin θ). Add two vectors head to tail: if the angle between their directions is θ, the angle INSIDE the triangle is 180° − θ, so R² = a² + b² + 2ab cos θ. Perpendicular ones: R² = a² + b². Bearings are measured clockwise from north.'],
        'ha2_sinusoids' => ['title' => 'Sinusoidal graphs',
            'trick' => 'For y = a sin(b(x − c)) + d or y = a cos(b(x − c)) + d: the amplitude is |a|, the sinusoidal axis is y = d (a vertical shift of d), the upper bound is d + |a| and the lower bound d − |a|, the period is 2π/b, and the graph is shifted c to the right (to the left when it is x + c). In the form sin(bx − c), FACTOR first: the shift is c/b. From a maximum M and a minimum m: the axis is their average and the amplitude half their difference.'],
        'ha2_sinusoid_problems' => ['title' => 'Word problems with sinusoids',
            'trick' => 'Find the high and the low: the axis d is their average, the amplitude a half their difference. The time from a high to the next low is HALF a period; b = 2π/period. Starting at a high use d + a cos(bt), at a low d − a cos(bt), at the middle going up d + a sin(bt). Then use the special angles: cos 60° = 1/2, cos 90° = 0, cos 120° = −1/2, cos 180° = −1.'],
    ];

    public const LESSONS = [
        'ha2_trig_coordinates' => [
            ['Find the coordinates of the point 6 units from the origin on the terminal side of 150°', ['x = 6 cos 150° = 6 · (−√3/2) = −3√3.', 'y = 6 sin 150° = 6 · (1/2) = 3.'], '(−3√3, 3)'],
            ['The point (−5, 12) is on the terminal side of θ. Find sin θ, cos θ and tan θ', ['r = √(25 + 144) = 13.', 'sin θ = y/r, cos θ = x/r, tan θ = y/x. The signs come with x and y.'], 'sin θ = 12/13, cos θ = −5/13, tan θ = −12/5'],
            ['The point (−1, −√3) is on the terminal side of θ, with 0° ≤ θ < 360°. Find θ', ['r = √(1 + 3) = 2, so cos θ = −1/2 and sin θ = −√3/2: the reference angle is 60°.', 'x and y are both negative: the third quadrant. θ = 180° + 60°.'], '240°'],
        ],
        'ha2_law_of_cosines' => [
            ['In △ABC, a = 5, b = 8 and C = 60°. Find c', ['c² = a² + b² − 2ab cos C = 25 + 64 − 2 · 5 · 8 · (1/2).', 'c² = 89 − 40 = 49.'], 'c = 7'],
            ['In △ABC, a = 3, b = 5 and C = 120°. Find c', ['cos 120° = −1/2, so the last term is added: c² = 9 + 25 − 2 · 3 · 5 · (−1/2).', 'c² = 34 + 15 = 49.'], 'c = 7'],
            ['A triangle has sides 4, 5 and 6. Find the cosine of its largest angle', ['The largest angle is opposite the longest side, 6.', 'cos C = (4² + 5² − 6²)/(2 · 4 · 5) = (16 + 25 − 36)/40 = 5/40.'], '1/8'],
            ['Is a triangle with sides 5, 6 and 8 acute, right or obtuse?', ['Compare the square of the longest side with the sum of the other two squares.', '64 is more than 25 + 36 = 61, so the cosine of the largest angle is negative.'], 'obtuse'],
        ],
        'ha2_triangle_area' => [
            ['In △ABC, a = 6, b = 10 and C = 150°. Find the area', ['Area = ½ab sin C = ½ · 6 · 10 · sin 150°.', 'sin 150° = sin 30° = 1/2, so the area is 30 · 1/2.'], '15'],
            ['A triangle has area 12 and two sides 6 and 8. What can the angle between them be?', ['½ · 6 · 8 · sin C = 12, so sin C = 12/24 = 1/2.', 'Two angles of a triangle have that sine: 30° and its supplement.'], '30° or 150°'],
            ['Find the area of a regular hexagon with side 4', ['It is six equilateral triangles with side 4.', 'Each is 4²√3/4 = 4√3.'], '24√3'],
        ],
        'ha2_law_of_sines' => [
            ['In △ABC, A = 45°, B = 60° and a = 6. Find b', ['b/sin B = a/sin A, so b = 6 sin 60°/sin 45° = 6 · (√3/2)/(√2/2) = 6√3/√2.', 'Rationalize: 6√3 · √2/2 = 3√6.'], 'b = 3√6'],
            ['In △ABC, A = 30°, C = 105° and a = 4. Find b', ['You need angle B, the one opposite b: B = 180° − 30° − 105° = 45°.', 'b = 4 sin 45°/sin 30° = 4 · (√2/2)/(1/2).'], 'b = 4√2'],
            ['In △ABC, a = 6 and A = 30°. Find the diameter of the circumscribed circle', ['a/sin A is that diameter.', '6 ÷ (1/2) = 12.'], '12'],
            ['You know a = 5, b = 7 and C = 40° and want c. Which law?', ['This is SAS: you do not know any side together with the angle opposite it, so the Law of Sines cannot start.'], 'the Law of Cosines'],
        ],
        'ha2_ambiguous_case' => [
            ['In △ABC, A = 30°, b = 10 and a = 7. How many triangles?', ['The height is h = b sin A = 10 · 1/2 = 5.', 'a is between the height and b: 5 < 7 < 10. The side a can swing to either side of the height.'], '2'],
            ['In △ABC, A = 30°, b = 10 and a = 4. How many triangles?', ['The height is 5, and a = 4 is shorter than that: it cannot reach the opposite side.'], '0'],
            ['In △ABC, A = 30°, a = 5 and b = 5√2. Find angle B', ['sin B = b sin A/a = 5√2 · (1/2)/5 = √2/2, so B = 45° or 135°.', 'Check each: 30° + 45° and 30° + 135° are both less than 180°.'], '45° or 135°'],
            ['In △ABC, A = 60°, a = 2√3 and b = 2√2. Find angle B', ['sin B = 2√2 · (√3/2)/(2√3) = √2/2, so B = 45° or 135°.', '60° + 135° is more than 180°, so 135° is thrown out.'], '45° only'],
        ],
        'ha2_solving_triangles' => [
            ['In △ABC, a = 7, b = 8 and c = 13. Find the area', ['SSS: the Law of Cosines first. cos C = (49 + 64 − 169)/(2 · 7 · 8) = −56/112 = −1/2, so C = 120°.', 'Area = ½ab sin C = ½ · 7 · 8 · (√3/2).'], '14√3'],
            ['In △ABC, A = 45°, a = 6√2 and b = 6. Find angle C', ['SSA: sin B = 6 · (√2/2)/(6√2) = 1/2, so B = 30° or 150°.', '45° + 150° is more than 180°, so B = 30°.', 'C = 180° − 45° − 30°.'], '105°'],
            ['Is there a triangle with a = 3, b = 4 and c = 8?', ['3 + 4 = 7 is less than 8: the two short sides cannot reach each other.'], 'no'],
        ],
        'ha2_vectors' => [
            ['Forces of 3 N and 5 N act on a point, with 60° between them. Find the resultant', ['Head to tail, the angle inside the triangle is 180° − 60° = 120°.', 'R² = 9 + 25 − 2 · 3 · 5 · cos 120° = 34 + 15 = 49.'], '7 N'],
            ['A ship sails 6 km due east and then 8 km due north. How far is it from the start, and in what direction?', ['The legs are perpendicular: √(36 + 64) = 10.', 'The angle θ north of east has tan θ = 8/6.'], '10 km, with tan θ = 4/3'],
            ['A boat that does 5 m/s in still water must go straight across a river whose current is 3 m/s. How fast does it cross?', ['It must point upstream, so 5 is the hypotenuse, not a leg.', '√(25 − 9) = 4.'], '4 m/s'],
            ['A vector has magnitude 10 and direction angle 150°. Find its components', ['(10 cos 150°, 10 sin 150°) = (10 · (−√3/2), 10 · 1/2).'], '(−5√3, 5)'],
        ],
        'ha2_sinusoids' => [
            ['Describe y = −3 sin(2(x − π/4)) + 1', ['Amplitude |−3| = 3. Sinusoidal axis y = 1.', 'Upper bound 1 + 3 = 4, lower bound 1 − 3 = −2.', 'Period 2π/2 = π. Shifted π/4 to the right.'], 'amplitude 3, axis y = 1, from −2 to 4, period π, π/4 to the right'],
            ['What is the horizontal shift of y = 2 cos(3x − π) + 5?', ['Factor the 3 out: 3x − π = 3(x − π/3).', 'The shift is π/3, not π.'], 'π/3 to the right'],
            ['A sinusoid has maximum 7, minimum 1 and period π, with a maximum at x = 0. Find its equation', ['Axis: (7 + 1)/2 = 4. Amplitude: (7 − 1)/2 = 3.', 'b = 2π/π = 2. A maximum at x = 0 is what a cosine has.'], 'y = 3 cos(2x) + 4'],
        ],
        'ha2_sinusoid_problems' => [
            ['A Ferris wheel has a diameter of 40 m and its lowest point is 3 m above the ground. It turns once every 60 seconds. A rider gets on at the bottom. How high is the rider after 20 seconds?', ['Amplitude 20 (the radius), axis 3 + 20 = 23 (the axle), period 60. It starts at the bottom: h = 23 − 20 cos(πt/30).', 'At t = 20 the angle is 2π/3 (120°), whose cosine is −1/2.', 'h = 23 + 10.'], '33 m'],
            ['High tide, 11 m deep, is at t = 0 hours and the next low tide, 3 m deep, at t = 6. How deep is the water at t = 2, and when is it first 5 m deep?', ['Axis 7, amplitude 4. From high to low is half a period, so the period is 12: d = 7 + 4 cos(πt/6).', 'At t = 2: cos 60° = 1/2, so d = 7 + 2 = 9.', '5 = 7 + 4 cos(πt/6) needs the cosine to be −1/2: πt/6 = 2π/3, so t = 4.'], '9 m; at t = 4'],
            ['Tarzan swings on a vine. At t = 0 he is 23 m from the river bank on the land side, as far as he gets; 6 seconds later he is as far as he gets over the water, 17 m (call it −17). Where is he at t = 4?', ['Axis (23 − 17)/2 = 3, amplitude (23 + 17)/2 = 20, period 12: y = 3 + 20 cos(πt/6).', 'At t = 4 the cosine is cos 120° = −1/2: y = 3 − 10.'], '−7: he is 7 m out over the water'],
        ],
    ];

    public const BANKS = [
        'ha2_vectors' => [
            ['Which of these is a vector quantity?', 'a velocity of 20 m/s due north', ['a speed of 20 m/s', 'a mass of 5 kg', 'a temperature of 20°', 'a distance of 3 km', 'a time of 10 seconds']],
            ['What does a vector have?', 'a magnitude and a direction', ['a magnitude only', 'a direction only', 'a starting point and a magnitude', 'a length and a width', 'a slope and an intercept']],
            ['Two vectors are equal exactly when they have:', 'the same magnitude and the same direction', ['the same magnitude', 'the same direction', 'the same starting point', 'magnitudes that add to zero', 'perpendicular directions']],
            ['A scalar is a quantity that has:', 'a magnitude only', ['a magnitude and a direction', 'a direction only', 'two components', 'a direction and a starting point']],
            ['Three forces of 10 N act on one point, each at 120° to the other two. What is the magnitude of their resultant?', '0 N', ['30 N', '10 N', '10√3 N', '20 N', '15 N']],
            ['Forces of 5 N and 12 N act on a point, at an angle you are not told. Which of these can NOT be the magnitude of their resultant?', '5 N', ['7 N', '13 N', '17 N', '10 N', '15 N']],
            ['The resultant of two vectors is:', 'their sum: the one vector that does what the two do together', ['their difference', 'the larger of the two', 'the angle between them', 'the product of their magnitudes']],
            ['A plane heads due north, and a wind blows from the west. Compared with its airspeed, its speed over the ground is:', 'greater', ['smaller', 'the same', 'zero', 'greater or smaller, depending on how strong the wind is']],
        ],
    ];

    private const CONV = ' (Side a is opposite angle A, b opposite B and c opposite C.)';

    /** [p, q, r]: sides p and q with 60° between them have r opposite. */
    private const SIXTY = [[3, 8, 7], [5, 8, 7], [7, 15, 13], [8, 15, 13], [5, 21, 19], [16, 21, 19]];
    /** [p, q, r]: sides p and q with 120° between them have r opposite. */
    private const ONETWENTY = [[3, 5, 7], [7, 8, 13], [5, 16, 19]];
    private const TRIPLES = [[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [6, 8, 10]];

    /**
     * SSA with exact angles: [A, a as [n, rad] (n√rad), b the same way, the acute angle whose sine sin B comes to].
     * 'one': only that angle fits; 'two': it and its supplement; 'right': B = 90°; 'none': no triangle.
     */
    private const SSA = [
        'one' => [[45, [1, 2], [1, 1], 30], [60, [1, 3], [1, 1], 30], [120, [1, 3], [1, 1], 30], [135, [1, 2], [1, 1], 30], [60, [1, 6], [2, 1], 45],
                  [45, [2, 1], [1, 2], 30], [60, [1, 3], [1, 2], 45], [120, [1, 6], [2, 1], 45], [135, [2, 1], [1, 2], 30]],
        'two' => [[30, [1, 1], [1, 2], 45], [30, [1, 1], [1, 3], 60], [45, [1, 2], [1, 3], 60], [30, [1, 2], [2, 1], 45], [45, [2, 1], [1, 6], 60]],
        'right' => [[30, [1, 1], [2, 1], 90], [45, [1, 1], [1, 2], 90], [60, [1, 3], [2, 1], 90], [45, [1, 2], [2, 1], 90]],
        'none' => [[30, [1, 1], [3, 1], 30], [45, [1, 1], [2, 1], 45], [60, [1, 1], [2, 1], 60], [120, [1, 1], [1, 3], 60], [150, [1, 1], [1, 3], 60], [135, [1, 1], [1, 2], 90]],
    ];

    // ---- helpers of this unit ---------------------------------------------------------

    /** [n, d, rad]: the cosine of a special angle (in degrees) is n√rad/d. */
    private static function cosOf(int $deg): array {
        $deg = (($deg % 360) + 360) % 360;
        $ref = min($deg % 180, 180 - $deg % 180);
        [$n, $d, $rad] = [0 => [1, 1, 1], 30 => [1, 2, 3], 45 => [1, 2, 2], 60 => [1, 2, 1], 90 => [0, 1, 1]][$ref];
        return [$deg > 90 && $deg < 270 ? -$n : $n, $d, $rad];
    }

    /** The sine of a special angle, the same way. */
    private static function sinOf(int $deg): array {
        return self::cosOf($deg - 90);
    }

    /** $num/$den times a sine or cosine from cosOf(), written. */
    private static function st(int $num, int $den, array $t): string {
        return self::surd($num * $t[0], $den * $t[1], $t[2]);
    }

    /** The same, as a number. */
    private static function sv(int $num, int $den, array $t): float {
        return $num * $t[0] * sqrt($t[2]) / ($den * $t[1]);
    }

    /** $whole + $num√$rad/$den, written: "33", "23 + 10√3", "−5√3". */
    private static function plusSurd(int $whole, int $num, int $den, int $rad): string {
        if ($rad === 1 || $num === 0) {
            return self::frac($whole * $den + $num, $den);
        }
        return $whole === 0 ? self::surd($num, $den, $rad) : self::m($whole) . ($num < 0 ? ' − ' : ' + ') . self::surd(abs($num), $den, $rad);
    }

    /** The names of a triangle's sides in a random order, and of the angles opposite them: ['b', 'c', 'a', 'B', 'C', 'A']. */
    private static function abc(): array {
        [$x, $y, $z] = self::shuffled(['a', 'b', 'c']);
        return [$x, $y, $z, strtoupper($x), strtoupper($y), strtoupper($z)];
    }

    /** A triangle's data in words: ['a' => 5, 'b' => '6√2', 'C' => 60] is "a = 5, b = 6√2 and C = 60°"; 'cosC' => '1/8' is "cos C = 1/8". */
    private static function says(array $tri): string {
        // Sides are said in the order a, b, c and angles in the order A, B, C, each kind keeping its places.
        $kindOf = static fn($key): int => strlen((string)$key) === 1 && ctype_lower((string)$key) ? 0 : 1;
        $sorted = [[], []];
        foreach ($tri as $key => $value) {
            $sorted[$kindOf($key)][substr((string)$key, -1)] = [(string)$key, $value];
        }
        ksort($sorted[0]);
        ksort($sorted[1]);
        $ordered = [];
        foreach ($tri as $key => $value) {
            $ordered[] = array_shift($sorted[$kindOf($key)]);
        }
        $bits = [];
        foreach ($ordered as [$key, $value]) {
            $key = (string)$key;
            $name = strlen($key) === 4 ? substr($key, 0, 3) . ' ' . $key[3] : $key;
            $bits[] = $name . ' = ' . (is_int($value) ? self::m($value) : $value) . (strlen($key) === 1 && ctype_upper($key) ? '°' : '');
        }
        $last = array_pop($bits);
        return ($bits === [] ? '' : implode(', ', $bits) . ' and ') . $last;
    }

    /** The five answers to "what are the coordinates (or components)" of r at an angle. */
    private static function pointChoices(string $kind, string $prompt, int $r, int $deg): ?array {
        [$c, $s] = [self::cosOf($deg), self::sinOf($deg)];
        $pt = static fn(string $x, string $y): string => "($x, $y)";
        [$x, $y, $nx, $ny] = [self::st($r, 1, $c), self::st($r, 1, $s), self::st(-$r, 1, $c), self::st(-$r, 1, $s)];
        return self::mc($kind, $prompt, $pt($x, $y),
            [$pt($y, $x), $pt($nx, $y), $pt($x, $ny), $pt($nx, $ny), $pt(self::st(1, 1, $c), self::st(1, 1, $s)), $pt($ny, $x), $pt($ny, $nx), $pt(self::st(1, 1, $s), self::st(1, 1, $c))],
            ['q' => 'point', 'r' => $r, 'deg' => $deg]);
    }

    /** How far a point (or how long a vector) is: $prompt makes the question from x and y as written. */
    private static function rFromPoint(string $kind, callable $prompt): array {
        [$xn, $yn] = [self::r(1, 4), self::r(1, 4)];
        [$xr, $yr] = [self::pick([1, 1, 2, 3, 5]), self::pick([1, 1, 3])];
        $r2 = $xn * $xn * $xr + $yn * $yn * $yr;
        [$x, $y] = [self::surd($xn * self::pick([1, -1]), 1, $xr), self::surd($yn * self::pick([1, -1]), 1, $yr)];
        return self::typed($kind, $prompt($x, $y), sqrt($r2), self::surd(1, 1, $r2), ['q' => 'trigpoint', 'x' => $x, 'y' => $y, 'ask' => 'r'], ['√'], 'like 2√5');
    }

    /** The angle of a point (or the direction of a vector) from its coordinates: $prompt makes the question from x and y as written. */
    private static function angleFromPoint(string $kind, callable $prompt): ?array {
        $deg = self::pick([30, 45, 60, 120, 135, 150, 210, 225, 240, 300, 315, 330, 135, 225, 315, 90, 180, 270]);
        $k = self::r(1, 5);
        [$c, $s] = [self::cosOf($deg), self::sinOf($deg)];
        // (±k, ±k) for the 45° family (r = k√2); r = 2k for the others.
        [$x, $y] = $deg % 90 === 45 ? [self::m($c[0] * $k), self::m($s[0] * $k)] : [self::st(2 * $k, 1, $c), self::st(2 * $k, 1, $s)];
        $ref = min($deg % 180, 180 - $deg % 180);
        $wrong = [];
        foreach ([$ref, 90 - $ref] as $a) {
            array_push($wrong, $a, 180 - $a, 180 + $a, (360 - $a) % 360);
        }
        if ($deg % 45 === 0) {
            array_push($wrong, ($deg + 45) % 360, ($deg + 315) % 360);
        }
        return self::mc($kind, $prompt($x, $y), "{$deg}°", array_map(static fn(int $a): string => ($a % 360) . '°', $wrong), ['q' => 'angle', 'x' => $x, 'y' => $y]);
    }

    /** "Which law first": the data of one of the six cases, and what is wanted. */
    private static function whichLaw(string $kind): ?array {
        [$x, $y, $z, $X, $Y, $Z] = self::abc();
        $case = self::pick(['SSS', 'SAS', 'ASA', 'AAS', 'SSA', 'AAA']);
        $angle = static fn(): int => 5 * self::r(5, 14);
        switch ($case) {
            case 'SSS':
                [$p, $q] = [self::r(4, 9), self::r(4, 9)];
                $t = self::r(abs($p - $q) + 2, $p + $q - 2);
                if ($p * $p + $q * $q === $t * $t || $p * $p + $t * $t === $q * $q || $q * $q + $t * $t === $p * $p) {
                    return null;        // a right triangle: Pythagoras would do
                }
                [$tri, $want, $right] = [['a' => $p, 'b' => $q, 'c' => $t], "angle $X", 1];
                break;
            case 'SAS':
                [$tri, $want, $right] = [[$x => self::r(3, 12), $y => self::r(3, 12), $Z => self::pick([35, 40, 50, 65, 70, 100, 110, 125, 140])], "side $z", 1];
                break;
            case 'ASA':
                [$tri, $want, $right] = [[$X => $angle(), $Y => $angle(), $z => self::r(3, 12)], "side $x", 0];
                break;
            case 'AAS':
                [$tri, $want, $right] = [[$X => $angle(), $Y => $angle(), $x => self::r(3, 12)], "side $y", 0];
                break;
            case 'SSA':
                $q = self::r(3, 9);
                [$tri, $want, $right] = [[$x => $q + self::r(1, 5), $y => $q, $X => 5 * self::r(5, 16)], "angle $Y", 0];
                break;
            default:
                [$p, $q] = [$angle(), $angle()];
                [$tri, $want, $right] = [['A' => $p, 'B' => $q, 'C' => 180 - $p - $q], "side $x", 4];
        }
        return self::fixed($kind, 'In △ABC you know ' . self::says($tri) . ", and you want $want. Which do you use first?" . self::CONV,
            ['the Law of Sines', 'the Law of Cosines', 'the Pythagorean theorem', 'the area formula ½ab sin C', 'none of these: there is not enough information'], $right, ['q' => 'whichLaw', 'tri' => $tri]);
    }

    /** A side by the Law of Sines from two special angles and a side; with $thirdFirst the angle opposite the side wanted is the one not given. */
    private static function sineSide(string $kind, bool $thirdFirst): ?array {
        [$A, $B] = [self::pick([30, 45, 60, 90, 120, 135]), self::pick([30, 45, 60, 90, 120, 135])];
        if ($A === $B || $A + $B >= 180) {
            return null;
        }
        $a = self::r(2, 12);
        [$sa, $sb] = [self::sinOf($A), self::sinOf($B)];
        [$num, $den, $rad] = [$a * $sb[0] * $sa[1], $sb[1] * $sa[0] * $sa[2], $sb[2] * $sa[2]];
        [$x, $y, $z, $X, $Y, $Z] = self::abc();
        $tri = $thirdFirst ? [$X => $A, $Z => 180 - $A - $B, $x => $a] : [$X => $A, $Y => $B, $x => $a];
        return self::typed($kind, 'In △ABC, ' . self::says($tri) . ". Find $y." . self::CONV, $num * sqrt($rad) / $den, self::surd($num, $den, $rad), ['tri' => $tri, 'ask' => $y], ['√', '/'], 'like 3√6');
    }

    /** An angle of 60°, 90° or 120° from three whole sides. */
    private static function angleFromSides(string $kind): ?array {
        $angle = self::pick([60, 60, 120, 120, 90]);
        $k = self::pick([1, 1, 2]);
        [$p, $q, $o] = self::pick([60 => self::SIXTY, 120 => self::ONETWENTY, 90 => self::TRIPLES][$angle]);
        $sides = self::shuffled([$k * $p, $k * $q, $k * $o]);
        $prompt = "A triangle has sides {$sides[0]}, {$sides[1]} and {$sides[2]}. " . ($angle === 60 ? 'Find the angle opposite the side of length ' . ($k * $o) . '.' : 'Find its largest angle.');
        return self::mc($kind, $prompt, "{$angle}°", ['30°', '45°', '60°', '90°', '120°', '135°', '150°'], ['q' => 'angleOpp', 'sides' => $sides, 'opp' => $k * $o]);
    }

    /** Angle B from A, a and b (SSA) with exact angles: $type is a key of SSA. */
    private static function ssaAngle(string $kind, string $type): ?array {
        [$A, $ta, $tb, $f] = self::pick(self::SSA[$type]);
        $k = self::r(1, 6);
        $tri = ['A' => $A, 'a' => self::surd($k * $ta[0], 1, $ta[1]), 'b' => self::surd($k * $tb[0], 1, $tb[1])];
        $right = ['one' => "{$f}° only", 'two' => "{$f}° or " . (180 - $f) . '°', 'right' => '90° only', 'none' => 'no such triangle'][$type];
        $g = $f === 90 ? 45 : ($f === 60 ? 30 : 60);
        $family = $f === 90 ? ['90° only', 'no such triangle', '30° or 150°', '45° or 135°'] : ["{$f}° only", (180 - $f) . '° only', "{$f}° or " . (180 - $f) . '°', 'no such triangle'];
        return self::mcFirst($kind, 'In △ABC, ' . self::says($tri) . '. Find angle B.' . self::CONV, $right, $family,
            ['90° only', "{$g}° only", "{$g}° or " . (180 - $g) . '°', '60° or 120°', '30° only'], ['tri' => $tri, 'ask' => 'angleSet', 'find' => 'B']);
    }

    /** An acute angle A and a side b for which the height b sin A is a whole number: [what is said of A, b as on the page, b, the height]. */
    private static function ssaSetup(): array {
        switch (self::r(1, 5)) {
            case 1:
                $h = self::r(2, 8);
                return [['A' => 30], 2 * $h, 2.0 * $h, $h];
            case 2:
                $h = self::r(3, 8);
                return [['A' => 45], self::surd($h, 1, 2), $h * sqrt(2), $h];
            case 3:
                $k = self::r(1, 3);
                return [['A' => 60], self::surd(2 * $k, 1, 3), 2 * $k * sqrt(3), 3 * $k];
            case 4:
                $k = self::r(1, 3);
                return [['sinA' => '3/5'], 5 * $k, 5.0 * $k, 3 * $k];
            default:
                $k = self::r(1, 3);
                return [['sinA' => '4/5'], 5 * $k, 5.0 * $k, 4 * $k];
        }
    }

    /** The magnitude of the sum of two vectors of magnitudes p and q whose directions are 60°, 90° or 120° apart, with the answers the usual mistakes give. */
    private static function resultant(string $kind, string $prompt, int $p, int $q, int $deg, array $given): ?array {
        $with = static fn(int $sign): string => self::surd(1, 1, $p * $p + $q * $q + $sign * $p * $q);
        return self::mc($kind, $prompt, $with([60 => 1, 90 => 0, 120 => -1][$deg]), [$with(1), $with(0), $with(-1), (string)($p + $q), (string)abs($p - $q), (string)max($p, $q)], $given);
    }

    /** Two magnitudes for resultant(): often a pair that gives a whole answer. */
    private static function pairFor(int $deg): array {
        if (self::r(1, 3) === 1) {
            return [self::r(2, 9), self::r(2, 9)];
        }
        [$p, $q] = self::pick([60 => self::ONETWENTY, 120 => self::SIXTY, 90 => self::TRIPLES][$deg]);       // 60° apart is 120° inside the triangle
        $k = max($p, $q) <= 8 ? self::pick([1, 1, 2]) : 1;
        return self::r(0, 1) === 1 ? [$k * $p, $k * $q] : [$k * $q, $k * $p];
    }

    /**
     * A sinusoid written: a fn(b(v − c)) + d. $b is [numerator, denominator, whether × π] and $c the same; not $factored,
     * it is a fn(bv − bc) + d. "−3 sin(2(x − π/4)) + 1", "4 cos(π(t − 2)/6) − 1", "sin(x/2)", "2 cos(3x − π) + 5".
     */
    private static function wave(int $a, string $fn, array $b, array $c, int $d, string $v = 'x', bool $factored = true): string {
        [$bn, $bd, $bpi] = $b;
        $g = self::gcd($bn, $bd);
        [$bn, $bd] = [intdiv($bn, $g), intdiv($bd, $g)];
        [$cn, $cd, $cpi] = $c;
        $front = ($bn === 1 ? '' : (string)$bn) . ($bpi ? 'π' : '');
        $back = $bd === 1 ? '' : '/' . $bd;
        if ($cn === 0) {
            $arg = $front . $v . $back;
        } elseif ($factored) {
            $shift = $v . ($cn > 0 ? ' − ' : ' + ') . ($cpi ? self::pi(abs($cn), $cd) : self::frac(abs($cn), $cd));
            $arg = $front === '' && $back === '' ? $shift : $front . '(' . $shift . ')' . $back;
        } else {
            $arg = $front . $v . $back . ($cn > 0 ? ' − ' : ' + ') . self::pi(abs($bn * $cn), $bd * $cd);
        }
        return ($a === 1 ? '' : ($a === -1 ? '−' : self::m($a) . ' ')) . "$fn($arg)" . ($d === 0 ? '' : ($d > 0 ? ' + ' : ' − ') . abs($d));
    }

    /** A sinusoid for the graph questions: [a, fn, b, c, d], b a whole number with c a part of π, or b a part of π with c a whole number. */
    private static function someWave(bool $shifted = true): array {
        $a = self::pick([2, 3, 4, 5, -2, -3, -4, -1, 1]);
        $fn = self::pick(['sin', 'cos']);
        if (self::r(1, 3) <= 2) {
            $b = [self::pick([1, 2, 2, 3, 4]), 1, false];
            [$cn, $cd] = self::pick([[1, 6], [1, 4], [1, 3], [1, 2], [1, 1], [2, 3], [3, 4]]);
            $c = [$cn * self::pick([1, -1]), $cd, true];
        } else {
            $b = [1, self::pick([1, 2, 3, 4, 6]), true];
            $c = [self::nz(-4, 4), 1, false];
        }
        return [$a, $fn, $b, $shifted ? $c : [0, 1, $c[2]], self::nz(-6, 6)];
    }

    /** A horizontal shift written: "π/4 units to the right", "2 units to the left". */
    private static function shiftText(int $num, int $den, bool $pi): string {
        if ($den < 0) {
            [$num, $den] = [-$num, -$den];
        }
        $amount = $pi ? self::pi(abs($num), $den) : self::frac(abs($num), $den);
        return $amount . ($amount === '1' ? ' unit' : ' units') . ' to the ' . ($num > 0 ? 'right' : 'left');
    }

    // ---- trigonometric coordinates ---------------------------------------------------------

    private static function gen_trig_coordinates(): ?array {
        $kind = self::r(1, 11);
        $deg = self::pick([30, 45, 60, 120, 135, 150, 210, 225, 240, 300, 315, 330]);
        $r = 2 * self::r(1, 6);
        if ($kind === 1) {
            $deg = self::pick([$deg, $deg, $deg, 90, 180, 270]);
            return self::pointChoices('coordinates from r and the angle', "A point is {$r} units from the origin, on the terminal side of an angle of {$deg}° in standard position. What are its coordinates?", $r, $deg);
        }
        if ($kind <= 3) {
            $which = self::pick(['x', 'y']);
            $t = $which === 'x' ? self::cosOf($deg) : self::sinOf($deg);
            return self::typed("one coordinate, $which", "A point is {$r} units from the origin, on the terminal side of an angle of {$deg}° in standard position. What is its {$which}-coordinate?",
                self::sv($r, 1, $t), self::st($r, 1, $t), ['q' => 'coord', 'r' => $r, 'deg' => $deg, 'which' => $which], ['√', '/'], 'like −3√2');
        }
        if ($kind <= 5) {
            [$p, $q, $h] = self::pick(self::TRIPLES);
            if (self::r(0, 1) === 1) {
                [$p, $q] = [$q, $p];
            }
            [$x, $y] = [$p * self::pick([1, -1]), $q * self::pick([1, -1])];
            $ask = self::pick(['sin', 'cos', 'tan']);
            [$num, $den] = ['sin' => [$y, $h], 'cos' => [$x, $h], 'tan' => [$y, $x]][$ask];
            return self::typed("$ask from a point", 'The point (' . self::m($x) . ', ' . self::m($y) . ") is on the terminal side of an angle θ in standard position. Find $ask θ.", $num / $den, self::frac($num, $den),
                ['q' => 'trigpoint', 'x' => self::m($x), 'y' => self::m($y), 'ask' => $ask], ['/'], 'like −3/5');
        }
        if ($kind === 6) {
            // r is not a whole number: the answer has a root, rationalized.
            [$x, $y] = [self::nz(-3, 3), self::nz(-3, 3)];
            $r2 = $x * $x + $y * $y;
            $ask = self::pick(['sin', 'cos']);
            [$u, $v] = $ask === 'sin' ? [$y, $x] : [$x, $y];
            return self::mc("$ask from a point, r not whole", 'The point (' . self::m($x) . ', ' . self::m($y) . ") is on the terminal side of an angle θ in standard position. Find $ask θ.", self::surd($u, $r2, $r2),
                [self::surd(-$u, $r2, $r2), self::surd($v, $r2, $r2), self::surd(-$v, $r2, $r2), self::frac($u, $r2), self::frac($u, $v), self::frac($v, $u), self::frac($v, $r2)],
                ['q' => 'trigpoint', 'x' => self::m($x), 'y' => self::m($y), 'ask' => $ask]);
        }
        if ($kind === 7) {
            return self::rFromPoint('r from a point', static fn(string $x, string $y): string => "The point ($x, $y) is on the terminal side of an angle θ in standard position. How far is the point from the origin?");
        }
        if ($kind <= 9) {
            return self::angleFromPoint('the angle from a point', static fn(string $x, string $y): string => "The point ($x, $y) is on the terminal side of an angle θ in standard position, with 0° ≤ θ < 360°. Find θ.");
        }
        if ($kind === 10) {
            // The distance between two such points, when the angle between them makes it easy.
            $apart = self::pick([180, 90, 60, 120]);
            [$r1, $r2] = [self::r(2, 9), self::r(2, 9)];
            if ($apart === 90 && self::r(0, 1) === 1) {
                [$r1, $r2] = self::pick(self::TRIPLES);
            }
            if ($apart === 60 || $apart === 120) {
                $r2 = $r1;
            }
            $d1 = 30 * self::r(0, 11);
            $d2 = ($d1 + $apart) % 360;
            $square = ['180' => ($r1 + $r2) ** 2, '90' => $r1 * $r1 + $r2 * $r2, '60' => $r1 * $r1, '120' => 3 * $r1 * $r1][(string)$apart];
            return self::typed("distance between two points, {$apart}° apart", "P is {$r1} units from the origin on the terminal side of {$d1}°, and Q is {$r2} units from the origin on the terminal side of {$d2}°. How far is P from Q?",
                sqrt($square), self::surd(1, 1, $square), ['q' => 'dist', 'r1' => $r1, 'd1' => $d1, 'r2' => $r2, 'd2' => $d2], ['√'], 'like 4√3');
        }
        // From one coordinate and the angle back to r.
        $k = self::r(1, 6);
        $which = self::pick(['x', 'y']);
        $t = $which === 'x' ? self::cosOf($deg) : self::sinOf($deg);
        [$value, $far, $show] = $deg % 90 === 45 ? [self::m($t[0] * $k), $k * sqrt(2), self::surd($k, 1, 2)] : [self::st(2 * $k, 1, $t), 2.0 * $k, (string)(2 * $k)];
        return self::typed('r from one coordinate and the angle', "A point on the terminal side of an angle of {$deg}° in standard position has {$which}-coordinate $value. How far is the point from the origin?", $far, $show,
            ['q' => 'rfrom', 'deg' => $deg, 'which' => $which, 'val' => $value], ['√'], 'like 4√2');
    }

    // ---- the Law of Cosines -----------------------------------------------------------------

    private static function gen_law_of_cosines(): ?array {
        $kind = self::r(1, 13);
        [$x, $y, $z, $X, $Y, $Z] = self::abc();
        if ($kind <= 3) {
            $C = $kind === 3 && self::r(0, 1) === 1 ? 90 : self::pick([60, 120]);
            [$p, $q] = self::r(1, 2) === 1 ? [self::r(2, 9), self::r(2, 9)] : self::pick([60 => self::SIXTY, 120 => self::ONETWENTY, 90 => self::TRIPLES][$C]);
            $square = $p * $p + $q * $q + [60 => -1, 90 => 0, 120 => 1][$C] * $p * $q;
            $tri = [$x => $p, $y => $q, $Z => $C];
            return self::typed("third side, included angle {$C}°", 'In △ABC, ' . self::says($tri) . ". Find $z." . self::CONV, sqrt($square), self::surd(1, 1, $square), ['tri' => $tri, 'ask' => $z], ['√'], 'like 2√7');
        }
        if ($kind <= 5) {
            [$p, $q] = [self::r(2, 8), self::r(2, 8)];
            [$n, $d] = self::pick([[1, 3], [1, 4], [1, 5], [1, 8], [2, 3], [3, 4], [3, 5], [7, 8], [1, 6], [-1, 3], [-1, 4], [-1, 5], [-1, 8], [-1, 6], [-2, 3], [-3, 4]]);
            if (2 * $p * $q * $n % $d !== 0) {
                return null;
            }
            $square = $p * $p + $q * $q - intdiv(2 * $p * $q * $n, $d);
            $tri = [$x => $p, $y => $q, 'cos' . $Z => self::frac($n, $d)];
            return self::typed('third side, the cosine given' . ($n < 0 ? ' and negative' : ''), 'In △ABC, ' . self::says($tri) . ". Find $z." . self::CONV, sqrt($square), self::surd(1, 1, $square), ['tri' => $tri, 'ask' => $z], ['√'], 'like 2√7');
        }
        if ($kind <= 7) {
            [$a, $b, $c] = [self::r(2, 9), self::r(2, 9), self::r(2, 9)];
            if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
                return null;
            }
            $tri = ['a' => $a, 'b' => $b, 'c' => $c];
            [$o, $s, $t] = [$tri[$x], $tri[$y], $tri[$z]];            // the cosine of X, opposite side x
            $num = $s * $s + $t * $t - $o * $o;
            return self::typed('the cosine of an angle from three sides' . ($num < 0 ? ', obtuse' : ''), 'In △ABC, ' . self::says($tri) . ". Find cos $X." . self::CONV, $num / (2 * $s * $t), self::frac($num, 2 * $s * $t),
                ['tri' => $tri, 'ask' => 'cos' . $X], ['/'], 'like −1/8');
        }
        if ($kind === 8) {
            return self::angleFromSides('an angle from three sides');
        }
        if ($kind <= 10) {
            // Acute, right or obtuse, or no triangle at all.
            $type = self::r(1, 6);
            if ($type === 1) {
                $k = self::r(1, 3);
                $sides = array_map(static fn(int $s): int => $k * $s, self::pick(self::TRIPLES));
            } elseif ($type === 2) {
                [$a, $b] = [self::r(2, 9), self::r(2, 9)];
                $sides = [$a, $b, $a + $b + self::r(1, 4)];
            } else {
                $a = self::r(2, 10);
                $b = self::r($a, 12);
                $sides = [$a, $b, self::r($b, $a + $b - 1)];
            }
            [$a, $b, $c] = $sides;
            $right = $a + $b <= $c ? 3 : ($a * $a + $b * $b > $c * $c ? 0 : ($a * $a + $b * $b === $c * $c ? 1 : 2));
            $sides = self::shuffled($sides);
            return self::fixed('acute, right or obtuse', "The sides of a triangle are to be {$sides[0]}, {$sides[1]} and {$sides[2]}. What kind of triangle is it?",
                ['acute', 'right', 'obtuse', 'no triangle has these sides', 'it cannot be told from the sides alone'], $right, ['q' => 'classify', 'sides' => $sides]);
        }
        if ($kind === 11) {
            $deg = self::pick([60, 120]);
            $which = self::pick(['longer', 'shorter']);
            [$p, $q] = self::r(1, 2) === 1 ? [self::r(2, 9), self::r(2, 9)] : self::pick($which === 'longer' ? self::ONETWENTY : self::SIXTY);
            if ($p === $q && $which === 'shorter') {
                return null;                // a rhombus with a 60° angle: too easy
            }
            $square = $p * $p + $q * $q + ($which === 'longer' ? 1 : -1) * $p * $q;
            return self::typed("the $which diagonal of a parallelogram", "A parallelogram has sides {$p} and {$q}, and one of its angles is {$deg}°. How long is its $which diagonal?", sqrt($square), self::surd(1, 1, $square),
                ['q' => 'pgram', 'a' => $p, 'b' => $q, 'deg' => $deg, 'which' => $which], ['√'], 'like 2√7');
        }
        // The law itself: which side goes with which angle, and the sign.
        [$s, $t] = $x < $y ? [$x, $y] : [$y, $x];
        if ($kind === 12) {
            $law = static fn(string $sign, string $two, string $fn, string $angle, string $left = '', string $mid = '+'): string => ($left === '' ? "{$z}²" : $left) . " = {$s}² $mid {$t}² $sign {$two} $fn $angle";
            return self::mc('the form of the law', "In △ABC, which is the Law of Cosines for side $z?" . self::CONV, $law('−', "2{$s}{$t}", 'cos', $Z),
                [$law('+', "2{$s}{$t}", 'cos', $Z), $law('−', "2{$s}{$t}", 'cos', strtoupper($s)), $law('−', "{$s}{$t}", 'cos', $Z), $law('−', "2{$s}{$t}", 'sin', $Z),
                 $law('−', "2{$s}{$z}", 'cos', $Z), $law('−', "2{$s}{$t}", 'cos', $Z, "{$z}²", '−'), $law('−', "2{$s}{$t}", 'cos', strtoupper($t))], ['q' => 'lawform']);
        }
        return self::mc('the law solved for the cosine', "In △ABC, which is cos $Z in terms of the sides?" . self::CONV, "cos $Z = ({$s}² + {$t}² − {$z}²)/(2{$s}{$t})",
            ["cos $Z = ({$z}² − {$s}² − {$t}²)/(2{$s}{$t})", "cos $Z = ({$s}² + {$t}² + {$z}²)/(2{$s}{$t})", "cos $Z = ({$s}² + {$t}² − {$z}²)/({$s}{$t})", "cos $Z = ({$s}² + {$z}² − {$t}²)/(2{$s}{$z})",
             "cos $Z = ({$s}² + {$t}² − {$z}²)/(2{$z}²)", "cos $Z = ({$t}² + {$z}² − {$s}²)/(2{$t}{$z})"], ['q' => 'lawform']);
    }

    // ---- the area of a triangle -------------------------------------------------------------

    private static function gen_triangle_area(): ?array {
        $kind = self::r(1, 13);
        [$x, $y, $z, $X, $Y, $Z] = self::abc();
        [$p, $q] = [self::r(2, 12), self::r(2, 12)];
        $C = self::pick([30, 45, 60, 90, 120, 135, 150, 150, 120, 135]);
        $s = self::sinOf($C);
        $area = self::surd($p * $q * $s[0], 2 * $s[1], $s[2]);
        if ($kind <= 3) {
            $tri = [$x => $p, $y => $q, $Z => $C];
            return self::typed('area, ' . ($C > 90 ? 'an obtuse angle' : ($C === 90 ? 'a right angle' : 'an acute angle')), 'In △ABC, ' . self::says($tri) . '. Find the area of the triangle.' . self::CONV,
                $p * $q * self::sv(1, 2, $s), $area, ['tri' => $tri, 'ask' => 'area'], ['√', '/'], 'like 15√3/2');
        }
        if ($kind === 4) {
            [$n, $d] = self::pick([[3, 5], [4, 5], [5, 13], [12, 13], [1, 3], [2, 3], [1, 4], [3, 4], [2, 5]]);
            $tri = [$x => $p, $y => $q, 'sin' . $Z => self::frac($n, $d)];
            return self::typed('area, the sine given', 'In △ABC, ' . self::says($tri) . '. Find the area of the triangle.' . self::CONV, $p * $q * $n / (2 * $d), self::frac($p * $q * $n, 2 * $d), ['tri' => $tri, 'ask' => 'area'], ['/'], 'like 15/2');
        }
        if ($kind === 5) {
            return self::typed('area of a parallelogram', "A parallelogram has sides {$p} and {$q}, and one of its angles is {$C}°. Find its area.", $p * $q * self::sv(1, 1, $s), self::st($p * $q, 1, $s),
                ['q' => 'pgramArea', 'a' => $p, 'b' => $q, 'deg' => $C], ['√', '/'], 'like 15√3');
        }
        if ($kind === 6) {
            if ($C === 90) {
                return null;
            }
            return self::typed('area of a rhombus', "A rhombus has sides of length {$p}, and one of its angles is {$C}°. Find its area.", $p * $p * self::sv(1, 1, $s), self::st($p * $p, 1, $s),
                ['q' => 'pgramArea', 'a' => $p, 'b' => $p, 'deg' => $C], ['√', '/'], 'like 15√3');
        }
        if ($kind === 7) {
            return self::whole('a side from the area', "The area of △ABC is $area, $x = {$p} and $Z = {$C}°. Find $y." . self::CONV, $q,
                ['q' => 'sideFromArea', 'area' => $area, 'side' => [$x, $p], 'angle' => [$Z, $C], 'find' => $y]);
        }
        if ($kind === 8) {
            [$n, $d] = self::pick([[1, 2], [3, 5], [4, 5], [2, 3], [3, 4], [1, 3], [1, 4], [5, 13], [12, 13]]);
            if ($p * $q * $n % (2 * $d) !== 0) {
                return null;
            }
            $k = intdiv($p * $q * $n, 2 * $d);
            return self::typed('the sine of the angle from the area', "The area of △ABC is {$k}, $x = {$p} and $y = {$q}. Find sin $Z." . self::CONV, $n / $d, self::frac($n, $d),
                ['q' => 'sinFromArea', 'area' => $k, 'sides' => [$x => $p, $y => $q], 'find' => $Z], ['/'], 'like 3/5');
        }
        if ($kind <= 10) {
            // The angle from the area: an angle and its supplement have the same sine.
            $ref = min($C, 180 - $C);
            $pair = static fn(int $a): string => "{$a}° or " . (180 - $a) . '°';
            $right = $ref === 90 ? '90° only' : $pair($ref);
            $other = $ref === 60 ? 30 : 60;
            return self::mcFirst('the two possible angles from the area', "A triangle has two sides of lengths {$p} and {$q}, and its area is $area. What can the angle between those two sides be?", $right,
                $ref === 90 ? ['30° or 150°', '45° or 135°', '60° or 120°', '45° only'] : ["{$ref}° only", (180 - $ref) . '° only', $pair($other), '90° only'], ['45° or 135°', "{$other}° only", '30° or 60°'],
                ['q' => 'anglesFromArea', 'a' => $p, 'b' => $q, 'area' => $area]);
        }
        if ($kind === 11) {
            return self::typed('area of an equilateral triangle', "Find the area of an equilateral triangle with side {$p}.", $p * $p * sqrt(3) / 4, self::surd($p * $p, 4, 3), ['q' => 'regular', 'n' => 3, 's' => $p], ['√', '/'], 'like 9√3/4');
        }
        if ($kind === 12) {
            return self::typed('area of a regular hexagon', "Find the area of a regular hexagon with side {$p}.", 3 * $p * $p * sqrt(3) / 2, self::surd(3 * $p * $p, 2, 3), ['q' => 'regular', 'n' => 6, 's' => $p], ['√', '/'], 'like 27√3/2');
        }
        // The same two sides with another angle between them.
        [$d1, $d2, $times] = self::pick([[30, 150, 2], [150, 30, 2], [45, 135, 2], [135, 45, 2], [60, 120, 2], [120, 60, 2], [30, 90, 4], [150, 90, 4], [90, 30, 1], [90, 150, 1]]);
        $k = 2 * self::r(2, 15);
        return self::whole('the same sides and another angle', "Two sides of a triangle have an angle of {$d1}° between them, and its area is {$k}. A second triangle has the same two sides with an angle of {$d2}° between them. What is the area of the second triangle?",
            intdiv($k * $times, 2), ['q' => 'areaScale', 'k' => $k, 'd1' => $d1, 'd2' => $d2]);
    }

    // ---- the Law of Sines -------------------------------------------------------------------

    private static function gen_law_of_sines(): ?array {
        $kind = self::r(1, 13);
        if ($kind <= 2) {
            return self::sineSide('a side from two angles and a side', false);
        }
        if ($kind <= 4) {
            return self::sineSide('a side: the third angle first', true);
        }
        [$x, $y, $z, $X, $Y, $Z] = self::abc();
        $A = self::pick([30, 150, 45, 135, 60, 120, 90]);
        $s = self::sinOf($A);
        if ($kind <= 6) {
            [$a, $b] = [self::r(2, 12), self::r(2, 12)];
            if ($A === 90 || $b * self::sv(1, 1, $s) >= $a - 1e-9 || ($A > 90 && $a <= $b)) {
                return null;                // no triangle, or a right angle at B
            }
            $tri = [$x => $a, $y => $b, $X => $A];
            return self::typed('the sine of an angle from two sides and an angle', 'In △ABC, ' . self::says($tri) . ". Find sin $Y." . self::CONV, $b * self::sv(1, 1, $s) / $a, self::st($b, $a, $s),
                ['tri' => $tri, 'ask' => 'sin' . $Y], ['√', '/'], 'like 3√2/8');
        }
        if ($kind === 7) {
            // a/sin A is the diameter of the circle round the triangle.
            $a = self::r(2, 12);
            $ask = self::pick(['diameter', 'radius']);
            [$num, $den] = [$a * $s[1], ($ask === 'radius' ? 2 : 1) * $s[0] * $s[2]];
            return self::typed("the circumscribed circle: its $ask", "In △ABC, $x = {$a} and $X = {$A}°. Find the $ask of the circle through A, B and C (the circumscribed circle)." . self::CONV, $num * sqrt($s[2]) / $den,
                self::surd($num, $den, $s[2]), ['q' => 'circum', 'a' => $a, 'deg' => $A, 'ask' => $ask], ['√', '/'], 'like 4√3');
        }
        if ($kind === 8) {
            $R = self::r(2, 12);
            return self::typed('a side from the circumscribed circle', "A triangle is inscribed in a circle of radius {$R}. One of its angles is {$A}°. How long is the side opposite that angle?", self::sv(2 * $R, 1, $s), self::st(2 * $R, 1, $s),
                ['q' => 'circum', 'R' => $R, 'deg' => $A, 'ask' => 'side'], ['√', '/'], 'like 4√3');
        }
        if ($kind === 9) {
            // Sides are as the sines of the angles, not as the angles.
            $set = self::pick([[30 => '1', 60 => '√3', 90 => '2'], [45 => '1', 90 => '√2'], [30 => '1', 120 => '√3']]);
            $angles = count($set) === 3 ? array_keys($set) : [array_key_first($set), array_key_first($set), array_key_last($set)];
            $angles = self::shuffled($angles);
            $text = static fn(array $parts): string => implode(' : ', $parts);
            $value = static fn(string $t): float => $t === '√3' ? sqrt(3) : ($t === '√2' ? sqrt(2) : (float)$t);
            $key = static fn(array $parts): string => implode(',', array_map(static fn(string $t): string => (string)round($value($t) / $value($parts[0]), 4), $parts));
            $right = array_map(static fn(int $a): string => $set[$a], $angles);
            $g = self::gcd(self::gcd($angles[0], $angles[1]), $angles[2]);
            $candidates = [array_map(static fn(int $a): string => (string)intdiv($a, $g), $angles)];
            $swapRoot = static fn(string $t): string => $t === '√3' ? '√2' : ($t === '√2' ? '√3' : $t);
            foreach ([[0, 1, 2], [0, 2, 1], [1, 0, 2], [1, 2, 0], [2, 0, 1], [2, 1, 0]] as $order) {
                $candidates[] = [$right[$order[0]], $right[$order[1]], $right[$order[2]]];
                $candidates[] = array_map($swapRoot, [$right[$order[0]], $right[$order[1]], $right[$order[2]]]);
            }
            $candidates[] = array_map(static fn(string $t): string => $t === '√3' ? '3' : ($t === '√2' ? '2' : $t), $right);
            return self::choices('the ratio of the sides from the angles', "The angles of △ABC are A = {$angles[0]}°, B = {$angles[1]}° and C = {$angles[2]}°. What is the ratio a : b : c of its sides?" . self::CONV, $text($right), $key($right),
                array_map(static fn(array $c): array => [$text($c), $key($c)], $candidates), ['q' => 'ratio', 'angles' => $angles]);
        }
        if ($kind === 10) {
            return self::whichLaw('which law');
        }
        if ($kind === 11) {
            // Sines given as fractions.
            [$n1, $d1] = self::pick([[3, 5], [4, 5], [1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [5, 13]]);
            [$n2, $d2] = self::pick([[3, 5], [4, 5], [1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [12, 13]]);
            $a = self::r(2, 12);
            if ($n1 * $d2 === $n2 * $d1 || intdiv($d2 * $n1, self::gcd($a * $n2 * $d1, $d2 * $n1)) > 6) {
                return null;                // the same sine twice, or an answer with too big a denominator
            }
            $tri = ['sin' . $X => self::frac($n1, $d1), 'sin' . $Y => self::frac($n2, $d2), $x => $a];
            return self::typed('a side, the sines given', 'In △ABC, ' . self::says($tri) . ". Find $y." . self::CONV, $a * $n2 * $d1 / ($d2 * $n1), self::frac($a * $n2 * $d1, $d2 * $n1), ['tri' => $tri, 'ask' => $y], ['/'], 'like 15/2');
        }
        return self::ssaAngle('an angle from two sides and an angle', self::pick(['one', 'one', 'right']));
    }

    // ---- the ambiguous case -----------------------------------------------------------------

    private static function gen_ambiguous_case(): ?array {
        $kind = self::r(1, 14);
        [$said, $bText, $b, $h] = self::ssaSetup();
        $acute = isset($said['A']) ? '' : ' Angle A is acute.';
        if ($kind <= 5) {
            $case = self::pick(['too short', 'the height exactly', 'between the height and b', 'at least b']);
            switch ($case) {
                case 'too short':
                    $a = self::r(1, $h - 1);
                    break;
                case 'the height exactly':
                    $a = $h;
                    break;
                case 'between the height and b':
                    $top = (int)ceil($b - 1e-9) - 1;
                    if ($top < $h + 1) {
                        return null;
                    }
                    $a = self::r($h + 1, $top);
                    break;
                default:
                    $a = (int)ceil($b - 1e-9) + self::r(0, 4);
            }
            $tri = $said + ['b' => $bText, 'a' => $a];
            return self::fixed("how many triangles: a $case", 'In △ABC, ' . self::says($tri) . ".$acute How many different triangles fit?" . self::CONV, ['0', '1', '2', '3', 'infinitely many'],
                ['too short' => 0, 'the height exactly' => 1, 'between the height and b' => 2, 'at least b' => 1][$case], ['tri' => $tri, 'ask' => 'count']);
        }
        if ($kind === 6) {
            $A = self::pick([90, 120, 135, 150]);
            [$a, $b] = [self::r(2, 12), self::r(2, 12)];
            $tri = ['A' => $A, 'b' => $b, 'a' => $a];
            return self::fixed('how many triangles: A right or obtuse', 'In △ABC, ' . self::says($tri) . '. How many different triangles fit?' . self::CONV, ['0', '1', '2', '3', 'infinitely many'], $a > $b ? 1 : 0, ['tri' => $tri, 'ask' => 'count']);
        }
        if ($kind <= 10) {
            $type = self::pick(['two', 'two', 'one', 'one', 'right', 'none']);
            return self::ssaAngle(['two' => 'angle B: both answers fit', 'one' => 'angle B: only one fits', 'right' => 'angle B: a right angle', 'none' => 'angle B: no triangle'][$type], $type);
        }
        if ($kind <= 13) {
            // For which a are there two triangles, one, none?
            $want = self::pick([2, 2, 1, 0]);
            $v = 'a';
            [$th, $tb] = [(string)$h, (string)$bText];
            [$right, $wrong] = [
                2 => [self::between($th, $tb, true, $v), ["a > $tb", "0 < a < $th", self::between($th, $tb, false, $v), "a > $th", "a = $th", "0 < a < $tb", "a ≥ $tb"]],
                1 => ["a = $th or a ≥ $tb", ["a ≥ $tb", "a = $th", "a > $th", self::between($th, $tb, true, $v), "0 < a ≤ $th", "0 < a < $th", "a = $th or a = $tb"]],
                0 => ["0 < a < $th", ["a > $tb", self::between($th, $tb, true, $v), "a = $th", "0 < a ≤ $th", "0 < a < $tb", "a ≥ $tb"]],
            ][$want];
            $tri = $said + ['b' => $bText];
            return self::mc('the values of a for ' . ['no triangle', 'exactly one triangle', 'two triangles'][$want], 'In △ABC, ' . self::says($tri) . ".$acute For which values of a " . ['is there no triangle', 'is there exactly one triangle', 'are there two different triangles'][$want] . '?' . self::CONV,
                $right, $wrong, ['q' => 'rangeA', 'tri' => $tri, 'want' => $want]);
        }
        $A = self::pick([30, 45, 60]);
        $b = self::r(2, 14);
        return self::typed('the shortest side that reaches', "In △ABC, A = {$A}° and b = {$b}. What is the smallest value of a for which there is a triangle?" . self::CONV, self::sv($b, 1, self::sinOf($A)), self::st($b, 1, self::sinOf($A)),
            ['q' => 'minA', 'deg' => $A, 'b' => $b], ['√', '/'], 'like 5√3/2');
    }

    // ---- solving triangles ------------------------------------------------------------------

    private static function gen_solving_triangles(): ?array {
        $kind = self::r(1, 13);
        [$x, $y, $z, $X, $Y, $Z] = self::abc();
        if ($kind <= 2) {
            return self::whichLaw('which law first');
        }
        if ($kind <= 5) {
            // Three sides, or two sides and the angle between: the Law of Cosines, and then the area or the perimeter.
            $angle = self::pick([60, 120, 60, 120, 90]);
            $k = self::pick([1, 1, 2]);
            [$p, $q, $o] = array_map(static fn(int $s): int => $k * $s, self::pick([60 => self::SIXTY, 120 => self::ONETWENTY, 90 => self::TRIPLES][$angle]));
            if ($kind === 3) {
                $tri = [$x => $p, $y => $q, $z => $o];
                ksort($tri);
                return self::typed('three sides: the area', 'In △ABC, ' . self::says($tri) . '. Find the area of the triangle. (Find an angle first.)' . self::CONV, $p * $q * self::sv(1, 2, self::sinOf($angle)), self::st($p * $q, 2, self::sinOf($angle)),
                    ['tri' => $tri, 'ask' => 'area'], ['√', '/'], 'like 15√3/2');
            }
            if ($kind === 4) {
                $tri = [$x => $p, $y => $q, $Z => $angle];
                return self::whole('two sides and the angle between: the perimeter', 'In △ABC, ' . self::says($tri) . '. Find the perimeter of the triangle.' . self::CONV, $p + $q + $o, ['tri' => $tri, 'ask' => 'perimeter']);
            }
            return self::angleFromSides('three sides: an angle');
        }
        if ($kind === 6) {
            // SSA with one answer, and then the third angle.
            [$A, $ta, $tb, $B] = self::pick(self::SSA['one']);
            $k = self::r(1, 6);
            $tri = ['A' => $A, 'a' => self::surd($k * $ta[0], 1, $ta[1]), 'b' => self::surd($k * $tb[0], 1, $tb[1])];
            return self::whole('two sides and an angle: the third angle', 'In △ABC, ' . self::says($tri) . '. How many degrees is angle C?' . self::CONV, 180 - $A - $B, ['tri' => $tri, 'ask' => 'C']);
        }
        if ($kind === 7) {
            return self::sineSide('two angles and a side: a side', self::r(0, 1) === 1);
        }
        if ($kind <= 9) {
            // The largest angle is opposite the longest side.
            if (self::r(0, 1) === 1) {
                [$a, $b, $c] = self::shuffled(array_slice(self::shuffled(range(4, 12)), 0, 3));
                if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
                    return null;
                }
                $tri = ['a' => $a, 'b' => $b, 'c' => $c];
                $want = self::pick(['largest', 'smallest']);
                $side = array_search($want === 'largest' ? max($tri) : min($tri), $tri, true);
                return self::fixed('the largest or smallest angle from the sides', 'In △ABC, ' . self::says($tri) . ". Which angle is the $want?" . self::CONV, ['A', 'B', 'C', 'they are all equal', 'it cannot be told without knowing an angle'],
                    ['a' => 0, 'b' => 1, 'c' => 2][$side], ['q' => 'extreme', 'tri' => $tri, 'want' => "$want angle"]);
            }
            [$p, $q] = [self::r(20, 100), self::r(20, 100)];
            $t = 180 - $p - $q;
            if ($t < 15 || count(array_unique([$p, $q, $t])) < 3) {
                return null;
            }
            $tri = [$X => $p, $Y => $q];
            $all = [$x => $p, $y => $q, $z => $t];
            $want = self::pick(['longest', 'shortest']);
            $side = array_search($want === 'longest' ? max($all) : min($all), $all, true);
            return self::fixed('the longest or shortest side from the angles', 'In △ABC, ' . self::says($tri) . ". Which side is the $want?" . self::CONV, ['a', 'b', 'c', 'they are all equal', 'it cannot be told without knowing a side'],
                ['a' => 0, 'b' => 1, 'c' => 2][$side], ['q' => 'extreme', 'tri' => $tri, 'want' => "$want side"]);
        }
        if ($kind <= 11) {
            // Data that no triangle fits, among data that some triangle does.
            [$p, $q] = [self::r(2, 6), self::r(2, 6)];
            $bad = self::pick([
                ['a' => $p, 'b' => $q, 'c' => $p + $q + self::r(1, 3)],
                ['A' => 30, 'a' => $p, 'b' => 2 * $p + self::r(1, 4)],
                ['A' => 5 * self::r(18, 22), 'B' => 5 * self::r(18, 22), 'c' => $p],
                ['A' => self::pick([100, 120, 135, 150]), 'a' => $p, 'b' => $p + self::r(1, 5)],
            ]);
            [$s, $t] = [self::r(5, 9), self::r(5, 9)];
            $good = self::shuffled([
                ['a' => $s, 'b' => $t, 'c' => $s + $t - self::r(1, 3)],
                ['a' => $p, 'b' => $s + 4, 'C' => self::pick([120, 135, 150, 160])],
                ['A' => 5 * self::r(10, 17), 'B' => 5 * self::r(10, 17), 'c' => $q],
                ['A' => 30, 'a' => $s, 'b' => 2 * $s - self::r(1, 3)],
                ['A' => self::pick([100, 120, 135, 150]), 'a' => $t + self::r(1, 5), 'b' => $t],
            ]);
            return self::mc('data that fits no triangle', 'Which of these describes a triangle that cannot exist?' . self::CONV, self::says($bad), array_map(static fn(array $tri): string => self::says($tri), array_slice($good, 0, 4)), ['q' => 'impossible']);
        }
        // An altitude: the side next to the angle times its sine.
        [$p, $q] = [self::r(2, 12), self::r(2, 12)];
        $C = self::pick([30, 45, 60, 120, 135, 150]);
        $tri = [$x => $p, $y => $q, $Z => $C];
        return self::typed('an altitude', 'In △ABC, ' . self::says($tri) . ". How long is the altitude from $X (the one drawn to side $x)?" . self::CONV, self::sv($q, 1, self::sinOf($C)), self::st($q, 1, self::sinOf($C)),
            ['tri' => $tri, 'ask' => 'alt' . $X], ['√', '/'], 'like 5√3/2');
    }

    // ---- vectors and navigation -------------------------------------------------------------

    private static function gen_vectors(): ?array {
        $kind = self::r(1, 16);
        if ($kind <= 3) {
            return self::bank('ha2_vectors');
        }
        $deg = self::pick([30, 45, 60, 120, 135, 150, 210, 225, 240, 300, 315, 330]);
        $r = 2 * self::r(1, 10);
        if ($kind === 4) {
            $which = self::pick(['horizontal', 'vertical']);
            $t = $which === 'horizontal' ? self::cosOf($deg) : self::sinOf($deg);
            return self::typed("one component, $which", "A vector has magnitude {$r} and direction angle {$deg}° (measured counterclockwise from the positive x-axis). What is its $which component?", self::sv($r, 1, $t), self::st($r, 1, $t),
                ['q' => 'coord', 'r' => $r, 'deg' => $deg, 'which' => $which === 'horizontal' ? 'x' : 'y'], ['√', '/'], 'like −3√2');
        }
        if ($kind === 5) {
            return self::pointChoices('both components', "A force of {$r} N acts at an angle of {$deg}° (measured counterclockwise from the positive x-axis). What are its components (horizontal, vertical)?", $r, $deg);
        }
        if ($kind === 6) {
            return self::rFromPoint('magnitude from the components', static fn(string $x, string $y): string => "A vector has horizontal component $x and vertical component $y. What is its magnitude?");
        }
        if ($kind === 7) {
            return self::angleFromPoint('direction from the components', static fn(string $x, string $y): string => "A vector has horizontal component $x and vertical component $y. What is its direction angle θ (counterclockwise from the positive x-axis, 0° ≤ θ < 360°)?");
        }
        if ($kind <= 9) {
            $apart = self::pick([60, 120, 60, 120, 120]);
            [$p, $q] = self::pairFor($apart);
            if ($apart === 120 && self::r(1, 4) === 1) {
                $q = $p;
            }
            return self::resultant($p === $q && $apart === 120 ? 'equal forces 120° apart' : "the resultant of two forces {$apart}° apart", "Forces of {$p} N and {$q} N act on a point, and the angle between them is {$apart}°. What is the magnitude of the resultant, in newtons?",
                $p, $q, $apart, ['q' => 'resultant', 'f1' => $p, 'f2' => $q, 'deg' => $apart]);
        }
        if ($kind === 10) {
            [$p, $q] = self::pairFor(90);
            return self::typed('the resultant of two perpendicular forces', "Forces of {$p} N and {$q} N act on a point at right angles to each other. What is the magnitude of the resultant, in newtons?", sqrt($p * $p + $q * $q), self::surd(1, 1, $p * $p + $q * $q),
                ['q' => 'resultant', 'f1' => $p, 'f2' => $q, 'deg' => 90], ['√'], 'like 2√5');
        }
        if ($kind <= 12) {
            $k = self::r(1, 4);
            [$e, $n] = self::r(0, 1) === 1 ? [$k * 3, $k * 4] : self::pick([[5, 12], [12, 5], [8, 15], [15, 8], [4 * $k, 3 * $k], [8, 6]]);
            if ($kind === 11) {
                return self::whole('two perpendicular legs: how far', "A hiker walks {$e} km due east and then {$n} km due north. How far is the hiker from the starting point, in km?", (int)round(hypot($e, $n)), ['q' => 'disp', 'e' => $e, 'n' => $n, 'ask' => 'dist']);
            }
            return self::typed('two perpendicular legs: the direction', "A hiker walks {$e} km due east and then {$n} km due north. The straight line from the start to the finish makes an angle θ with due east. Find tan θ.", $n / $e, self::frac($n, $e),
                ['q' => 'disp', 'e' => $e, 'n' => $n, 'ask' => 'tan'], ['/'], 'like 3/4');
        }
        if ($kind === 13) {
            // Two legs on bearings 60°, 90° or 120° apart.
            $apart = self::pick([60, 120, 60, 120, 90]);
            [$p, $q] = self::pairFor($apart);
            $b1 = 30 * self::r(0, 11);
            $b2 = ($b1 + self::pick([1, -1]) * $apart + 360) % 360;
            $bearing = static fn(int $b): string => sprintf('%03d°', $b) . ([0 => ' (due north)', 90 => ' (due east)', 180 => ' (due south)', 270 => ' (due west)'][$b] ?? '');
            return self::resultant("two legs on bearings {$apart}° apart", "A ship sails {$p} km on a bearing of " . $bearing($b1) . ", and then {$q} km on a bearing of " . $bearing($b2) . '. How far is it from where it started, in km? (A bearing is measured clockwise from north.)',
                $p, $q, $apart, ['q' => 'legs', 'legs' => [[$p, $b1], [$q, $b2]]]);
        }
        // Across a current or a wind: two perpendicular velocities.
        [$a, $b, $h] = self::pick([[3, 4, 5], [4, 3, 5], [5, 12, 13], [12, 5, 13], [8, 15, 17], [15, 8, 17]]);
        if ($kind === 14) {
            if (self::r(0, 1) === 1) {
                $k = self::pick([10, 20, 30]);
                return self::whole('the speed over the ground', 'A plane heads due north at ' . ($k * $a) . ' km/h through the air, and a wind blows from the west at ' . ($k * $b) . ' km/h. What is the plane\'s speed over the ground, in km/h?', $k * $h,
                    ['q' => 'cross', 'v' => $k * $a, 'c' => $k * $b, 'ask' => 'speed']);
            }
            return self::whole('the speed over the ground', "A boat is steered straight across a river at {$a} m/s (its speed in still water), and the current flows at {$b} m/s. What is the boat's actual speed, in m/s?", $h,
                ['q' => 'cross', 'v' => $a, 'c' => $b, 'ask' => 'speed']);
        }
        if ($kind === 15) {
            return self::whole('heading upstream to go straight across', "A boat that does {$h} m/s in still water has to go straight across a river to the point directly opposite. The current flows at {$b} m/s. How fast does the boat move across the river, in m/s?", $a,
                ['q' => 'cross', 'v' => $h, 'c' => $b, 'ask' => 'across']);
        }
        $t = 10 * self::r(1, 6);
        return self::whole('carried downstream', 'A river is ' . ($a * $t) . " m wide. A boat is steered straight across at {$a} m/s (its speed in still water), and the current flows at {$b} m/s. How far downstream of the point directly opposite does it land, in metres?", $b * $t,
            ['q' => 'cross', 'v' => $a, 'c' => $b, 'w' => $a * $t, 'ask' => 'drift']);
    }

    // ---- sinusoidal graphs ------------------------------------------------------------------

    private static function gen_sinusoids(): ?array {
        $kind = self::r(1, 16);
        [$a, $fn, $b, $c, $d] = self::someWave();
        $f = self::wave($a, $fn, $b, $c, $d);
        $A = abs($a);
        [$hi, $lo] = [$d + $A, $d - $A];
        $isPi = !$b[2];             // the period and the shift are parts of π
        if ($kind === 1) {
            return self::whole('amplitude' . ($a < 0 ? ', a negative' : ''), "What is the amplitude of y = $f?", $A, ['f' => $f, 'ask' => 'amplitude']);
        }
        if ($kind === 2) {
            return self::mc('the sinusoidal axis', "What is the sinusoidal axis of y = $f?", 'y = ' . self::m($d),
                ['y = ' . self::m($a), 'y = ' . self::m(-$d), 'x = ' . self::m($d), 'y = ' . self::m($hi), 'y = ' . self::m($lo), 'y = 0', 'y = ' . $A], ['f' => $f, 'ask' => 'axis']);
        }
        if ($kind <= 4) {
            $upper = $kind === 3;
            return self::whole($upper ? 'upper bound' : 'lower bound', 'What is the ' . ($upper ? 'upper bound (the greatest value)' : 'lower bound (the least value)') . " of y = $f?", $upper ? $hi : $lo, ['f' => $f, 'ask' => $upper ? 'upper' : 'lower']);
        }
        if ($kind === 5) {
            $range = static fn(int $from, int $to): array => [self::between(self::m($from), self::m($to), false, 'y'), "$from,$to"];
            return self::choices('the range', "What is the range of y = $f?", $range($lo, $hi)[0], "$lo,$hi",
                [$range(-$A, $A), $range($d, $hi), $range(-1, 1), $range($d - 1, $d + 1), $range(-$d - $A, -$d + $A), $range(min($a, $d), max($a, $d)), $range($lo, $d), ['all real numbers', 'all']], ['f' => $f, 'ask' => 'range']);
        }
        if ($kind <= 7) {
            if ($isPi) {
                return self::typed('period, a part of π', "What is the period of y = $f?", 2 * M_PI / $b[0], self::pi(2, $b[0]), ['f' => $f, 'ask' => 'period'], ['π', '/'], 'like 2π/3');
            }
            return self::whole('period, a number', "What is the period of y = $f?", 2 * $b[1], ['f' => $f, 'ask' => 'period']);
        }
        if ($kind <= 10) {
            // The horizontal shift: c, when it is written b(x − c); c/b when it is written bx − c.
            $factored = $kind === 8 || $isPi === false || $b[0] === 1;
            $f = self::wave($a, $fn, $b, $c, $d, 'x', $factored);
            $base = self::wave($a, $fn, $b, [0, 1, $c[2]], $d);
            $period = $isPi ? 2 / $b[0] : 2 * $b[1];                   // in units of π when the shift is
            $wrong = [];
            foreach ([[-1, 1], [$b[0], $b[1]], [-$b[0], $b[1]], [$b[1], $b[0]], [-$b[1], $b[0]], [2, 1], [-2, 1], [1, 2], [-1, 2]] as [$mn, $md]) {
                $turns = ($c[0] * $mn / ($c[1] * $md) - $c[0] / $c[1]) / $period;
                if (abs($turns - round($turns)) > 1e-9) {              // not the same graph again
                    $wrong[] = self::shiftText($c[0] * $mn, $c[1] * $md, $c[2]);
                }
            }
            return self::mc($factored ? 'the horizontal shift' : 'the horizontal shift, from bx − c', "Compared with y = $base, the graph of y = $f is shifted:", self::shiftText($c[0], $c[1], $c[2]), $wrong, ['f' => $f, 'base' => $base, 'ask' => 'shift']);
        }
        if ($kind === 11) {
            $base = self::wave($a, $fn, $b, $c, 0);
            $units = static fn(int $n): string => abs($n) . (abs($n) === 1 ? ' unit' : ' units');
            $up = static fn(int $n): string => $units($n) . ($n > 0 ? ' up' : ' down');
            return self::mc('the vertical shift', "Compared with y = $base, the graph of y = $f is shifted:", $up($d),
                [$up(-$d), $units($d) . ' to the right', $units($d) . ' to the left', $up($A), $up(-$A), $up($d + ($d > 0 ? $A : -$A))], ['f' => $f, 'base' => $base, 'ask' => 'vshift']);
        }
        if ($kind === 12) {
            // Where it is at its maximum or minimum: the quarter points of a period, counted from the shift.
            $want = self::pick(['maximum', 'minimum']);
            $at = static function (int $eighths) use ($b, $c, $isPi): string {
                // c + (eighths/8) of a period
                return 'x = ' . ($isPi ? self::pi($c[0] * 4 * $b[0] + $eighths * $c[1], $c[1] * 4 * $b[0]) : self::frac(4 * $c[0] + $eighths * $b[1], 4));
            };
            $quarter = ($fn === 'sin' ? 1 : 0) + (($a > 0) === ($want === 'maximum') ? 0 : 2);
            return self::fixed("where it is at its $want", "At which of these is y = $f at its $want?", [$at(0), $at(2), $at(4), $at(6), $at(1)], $quarter, ['f' => $f, 'ask' => $want], true);
        }
        if ($kind === 13) {
            // The equation from a description.
            $A = self::r(1, 5);
            $D = $A + self::r(1, 6);
            $at0 = self::pick(['max', 'min', 'up']);
            [$b, $period, $slip] = self::r(1, 2) === 1 ? (static function (): array {
                $n = self::pick([1, 2, 3, 4]);
                return [[$n, 1, false], self::pi(2, $n), [2, $n, true]];
            })() : (static function (): array {
                $k = self::pick([1, 2, 3, 4, 6]);
                return [[1, $k, true], (string)(2 * $k), [2 * $k, 1, false]];
            })();
            $none = [0, 1, false];
            $w = static fn(int $amp, string $fn, array $b, int $mid): string => 'y = ' . self::wave($amp, $fn, $b, $none, $mid);
            [$sign, $fn] = ['max' => [1, 'cos'], 'min' => [-1, 'cos'], 'up' => [1, 'sin']][$at0];
            $others = ['max' => [[-1, 'cos'], [1, 'sin']], 'min' => [[1, 'cos'], [-1, 'sin']], 'up' => [[1, 'cos'], [-1, 'sin']]][$at0];
            return self::mc('the equation from a description', 'A sinusoid has a maximum value of ' . ($D + $A) . ', a minimum value of ' . ($D - $A) . " and a period of $period. At x = 0 it is "
                . ['max' => 'at its maximum', 'min' => 'at its minimum', 'up' => 'on its axis and rising'][$at0] . '. Which is its equation?', $w($sign * $A, $fn, $b, $D),
                [$w($others[0][0] * $A, $others[0][1], $b, $D), $w($others[1][0] * $A, $others[1][1], $b, $D), $w($sign * ($D + $A), $fn, $b, $D - $A), $w($sign * $D, $fn, $b, $A), $w($sign * 2 * $A, $fn, $b, $D), $w($sign * $A, $fn, $slip, $D)],
                ['q' => 'describe', 'max' => $D + $A, 'min' => $D - $A, 'period' => $period, 'at0' => $at0]);
        }
        if ($kind === 14) {
            $A = self::r(1, 9);
            $D = self::r(-9, 12);
            $ask = self::pick(['amplitude', 'axis']);
            return self::whole("$ask from the maximum and the minimum", 'A sinusoid has a maximum value of ' . self::m($D + $A) . ' and a minimum value of ' . self::m($D - $A) . '. ' . ($ask === 'amplitude' ? 'What is its amplitude?' : 'Its sinusoidal axis is the line y = what number?'),
                $ask === 'amplitude' ? $A : $D, ['q' => 'maxmin', 'max' => $D + $A, 'min' => $D - $A, 'ask' => $ask]);
        }
        // The cosine is the sine, shifted.
        $same = ['cos x' => ['sin(x + π/2)'], '−cos x' => ['sin(x − π/2)', 'cos(x + π)', 'cos(x − π)'], 'sin x' => ['cos(x − π/2)'], '−sin x' => ['cos(x + π/2)', 'sin(x + π)', 'sin(x − π)']];
        $target = self::pick(array_keys($same));
        $wrong = ['sin(x + π/4)', 'cos(x + π/4)'];
        foreach ($same as $other => $forms) {
            if ($other !== $target) {
                $wrong[] = self::pick($forms);
            }
        }
        return self::mc('a sine as a shifted cosine', "Which of these is the same function as y = $target?", 'y = ' . self::pick($same[$target]), array_map(static fn(string $w): string => 'y = ' . $w, $wrong), ['q' => 'same', 'target' => $target]);
    }

    // ---- word problems with sinusoids ---------------------------------------------------------

    /**
     * A story of something that varies sinusoidally: its words, what varies ('thing', measured 'in', written with 'u'
     * after a value), the unit of time, where it starts ('max', 'min', or 'up': at the middle and rising), its
     * amplitude A, axis D and period T (a multiple of 12), and its letter.
     */
    private static function story(): array {
        switch (self::r(1, 6)) {
            case 1:
                [$A, $low, $T] = [2 * self::r(3, 12), self::r(1, 5), 12 * self::pick([1, 2, 3, 4, 5, 10])];
                return ['name' => 'Ferris wheel', 'text' => 'A Ferris wheel has a diameter of ' . (2 * $A) . " m, and its lowest point is {$low} m above the ground. It turns once every {$T} seconds, and a rider gets on at the lowest point at t = 0.",
                        'thing' => "the rider's height above the ground", 'in' => ', in metres,', 'u' => ' m', 'unit' => 'seconds', 'var' => 'h', 'start' => 'min', 'A' => $A, 'D' => $A + $low, 'T' => $T];
            case 2:
                [$A, $T] = [2 * self::r(1, 3), 12];
                $D = $A + self::r(2, 6);
                return ['name' => 'tide', 'text' => 'At a dock the depth of the water varies sinusoidally with time. High tide, with a depth of ' . ($D + $A) . ' m, is at t = 0 hours, and the next low tide, with a depth of ' . ($D - $A) . ' m, is at t = 6 hours.',
                        'thing' => 'the depth of the water', 'in' => ', in metres,', 'u' => ' m', 'unit' => 'hours', 'var' => 'd', 'start' => 'max', 'A' => $A, 'D' => $D, 'T' => $T];
            case 3:
                [$A, $D, $T] = [2 * self::r(5, 10), self::r(1, 6), 12 * self::pick([1, 1, 2])];
                return ['name' => 'swing', 'text' => 'Tarzan swings on a vine, and his distance from a river bank varies sinusoidally with time (positive on the land side, negative over the water). At t = 0 seconds he is as far as he gets on the land side, at ' . ($D + $A)
                        . ' m. He is next as far as he gets over the water, at ' . self::m($D - $A) . ' m, when t = ' . intdiv($T, 2) . ' seconds.',
                        'thing' => 'his distance from the bank', 'in' => ', in metres,', 'u' => ' m', 'unit' => 'seconds', 'var' => 'y', 'start' => 'max', 'A' => $A, 'D' => $D, 'T' => $T];
            case 4:
                [$A, $T] = [2 * self::r(2, 8), 12 * self::pick([1, 2])];
                $D = $A + 2 * self::r(3, 15);
                return ['name' => 'spring', 'text' => 'A weight hangs on a long spring and bobs up and down, so that its height above the floor varies sinusoidally between ' . ($D - $A) . ' cm and ' . ($D + $A)
                        . " cm. At t = 0 it is at the middle height and moving up, and it makes one full cycle every {$T} seconds.",
                        'thing' => 'the height of the weight above the floor', 'in' => ', in cm,', 'u' => ' cm', 'unit' => 'seconds', 'var' => 'h', 'start' => 'up', 'A' => $A, 'D' => $D, 'T' => $T];
            case 5:
                $A = 2 * self::r(1, 3);
                return ['name' => 'daylight', 'text' => 'In a certain town the number of hours of daylight varies sinusoidally over the year. The longest day has ' . (12 + $A) . ' hours of daylight, and the shortest, 6 months later, has ' . (12 - $A)
                        . ' hours. Let t be the number of months after the longest day.',
                        'thing' => 'the length of the day', 'in' => ', in hours,', 'u' => ' hours', 'unit' => 'months', 'var' => 'y', 'start' => 'max', 'A' => $A, 'D' => 12, 'T' => 12];
            default:
                $A = 2 * self::r(2, 6);
                $D = self::r(-4, 20);
                return ['name' => 'temperature', 'text' => 'One day the temperature varies sinusoidally with time. The lowest temperature, ' . self::m($D - $A) . '°, is at t = 0 hours, and the highest, ' . self::m($D + $A) . '°, is 12 hours later.',
                        'thing' => 'the temperature', 'in' => ', in degrees,', 'u' => '°', 'unit' => 'hours', 'var' => 'y', 'start' => 'min', 'A' => $A, 'D' => $D, 'T' => 24];
        }
    }

    private static function gen_sinusoid_problems(): ?array {
        $s = self::story();
        ['A' => $A, 'D' => $D, 'T' => $T, 'start' => $start, 'thing' => $thing, 'u' => $u] = $s;
        [$tHi, $tLo] = ['max' => [0, intdiv($T, 2)], 'min' => [intdiv($T, 2), 0], 'up' => [intdiv($T, 4), intdiv(3 * $T, 4)]][$start];
        $given = ['story' => $s['name'], 'hi' => $D + $A, 'lo' => $D - $A, 'tHi' => $tHi, 'tLo' => $tLo];
        $kind = self::r(1, 13);
        if ($kind <= 4) {
            // Its value a whole number of twelfths of a period after the start.
            $k = self::pick([1, 2, 2, 3, 4, 4, 5, 6, 7, 8, 8, 9, 10, 10, 11]);
            $t = $start === 'up' ? self::sinOf(30 * $k) : self::cosOf(30 * $k);
            $num = ($start === 'min' ? -1 : 1) * $A * $t[0];
            $time = intdiv($k * $T, 12);
            return self::typed("{$s['name']}: its value at a time", $s['text'] . "\nWhat is $thing{$s['in']} at t = {$time}?", $D + $num * sqrt($t[2]) / $t[1], self::plusSurd($D, $num, $t[1], $t[2]),
                $given + ['ask' => 'value', 't' => $time], ['√', '/'], 'like 12 + 5√3');
        }
        if ($kind === 5) {
            return self::whole('the amplitude from the story', $s['text'] . "\nWhat is the amplitude of this sinusoid?", $A, $given + ['ask' => 'amplitude']);
        }
        if ($kind === 6) {
            return self::whole('the axis from the story', $s['text'] . "\nThe sinusoidal axis of this sinusoid is at what value?", $D, $given + ['ask' => 'axis']);
        }
        if ($kind === 7) {
            if (!in_array($s['name'], ['tide', 'swing', 'daylight', 'temperature'], true)) {
                return null;            // the story says the period outright
            }
            return self::whole('the period from the story', $s['text'] . "\nWhat is the period of this sinusoid, in {$s['unit']}?", $T, $given + ['ask' => 'period']);
        }
        if ($kind <= 9) {
            $b = [2, $T, true];
            $none = [0, 1, false];
            [$sign, $fn] = ['max' => [1, 'cos'], 'min' => [-1, 'cos'], 'up' => [1, 'sin']][$start];
            $other = $fn === 'cos' ? 'sin' : 'cos';
            $w = static fn(int $amp, string $fn, array $b, int $mid): string => $s['var'] . ' = ' . self::wave($amp, $fn, $b, $none, $mid, 't');
            return self::mc('the equation of the story', $s['text'] . "\nWhich equation gives $thing{$s['in']} at time t?", $w($sign * $A, $fn, $b, $D),
                [$w(-$sign * $A, $fn, $b, $D), $w($sign * $A, $other, $b, $D), $w($sign * 2 * $A, $fn, $b, $D), $w($sign * $A, $fn, [1, $T, true], $D), $w($sign * $A, $fn, [$T, 1, false], $D), $w($sign * ($D === 0 ? 3 * $A : $D), $fn, $b, $A), $w(-$sign * $A, $other, $b, $D)],
                $given + ['ask' => 'equation']);
        }
        if ($kind <= 11) {
            // When it first has a value: twelfths of a period again.
            [$offset, $twelfths] = self::pick([
                'max' => [[1, 2], [0, 3], [-1, 4], [-2, 6]],
                'min' => [[-1, 2], [0, 3], [1, 4], [2, 6]],
                'up' => [[1, 1], [2, 3], [0, 6], [-1, 7], [-2, 9]],
            ][$start]);
            $target = $D + intdiv($offset * $A, 2);
            return self::whole('when it first has a value', $s['text'] . "\nAfter t = 0, when is $thing first equal to " . self::m($target) . "$u? Give the value of t.", intdiv($twelfths * $T, 12),
                $given + ['ask' => 'first', 'target' => $target]);
        }
        // How long in each cycle it is above (or below) a level half-way between the axis and an extreme.
        [$more, $offset, $thirds] = self::pick([[true, 1, 1], [true, -1, 2], [false, -1, 1], [false, 1, 2], [true, 0, 0]]);
        $level = $D + intdiv($offset * $A, 2);
        return self::whole('how long above or below a level', $s['text'] . "\nFor how many {$s['unit']} of each full cycle is $thing " . ($more ? 'more' : 'less') . ' than ' . self::m($level) . "$u?", $thirds === 0 ? intdiv($T, 2) : intdiv($thirds * $T, 3),
            $given + ['ask' => 'above', 'level' => $level, 'more' => $more]);
    }
}
