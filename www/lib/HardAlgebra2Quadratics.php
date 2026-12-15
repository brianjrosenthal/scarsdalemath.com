<?php
declare(strict_types=1);

/**
 * Unit 3 of "Hard Algebra II" (HardAlgebra2Puzzles): quadratics that do not
 * factor (completing the square, the quadratic formula, the discriminant,
 * the sum and product of the roots), parabolas, maximum and minimum
 * problems, equations in quadratic form, and higher-degree equations
 * (long and synthetic division, the remainder and factor theorems, solving
 * cubics and quartics).
 *
 * Roots are written "x = 3 ± √5", "x = (−1 ± i√7)/2", "x = 2 or x = −1 ± 2i",
 * "x = ±2 or x = ±3i" (pieces(), xs()), always in simplest form, so that two
 * answers written differently are different numbers.
 *
 * 'given' holds, for the tests: 'eq' ([left, right], as on the page) and 'c'
 * (the coefficients of left − right, highest power first) for an equation
 * whose roots are asked for; otherwise the numbers a problem was made from,
 * under a key of its own that says what kind of check it needs.
 */
final class HardAlgebra2Quadratics {
    use HardAlgebra2Core;

    public const UNIT = 'quadratics';

    public const SKILLS = [
        'ha2_complete_square' => ['title' => 'Completing the square',
            'trick' => 'x² + bx becomes a perfect square when you add (b/2)²: half of b, squared. With a number in front of x², take it out of the x terms first, and remember that what you add inside the bracket is multiplied by it. To solve: move the constant, add (b/2)² to BOTH sides, take square roots with ±. The square root of a negative number gives complex roots.'],
        'ha2_quad_formula' => ['title' => 'The quadratic formula',
            'trick' => 'x = (−b ± √(b² − 4ac))/(2a), with the equation in the form ax² + bx + c = 0 first. Watch the signs of −b and of −4ac. Simplify the root, then divide EVERY term by any common factor: (6 ± 2√5)/4 is (3 ± √5)/2. √(−n) is i√n. The formula comes from completing the square on ax² + bx + c = 0.'],
        'ha2_discriminant' => ['title' => 'The discriminant',
            'trick' => 'D = b² − 4ac. D > 0: two different real roots (rational when D is a perfect square, irrational when it is not). D = 0: one double root. D < 0: two complex conjugate roots, and the parabola never meets the x-axis. For "which k" questions, write D in terms of k and solve D = 0, D > 0 or D < 0.'],
        'ha2_sum_product' => ['title' => 'Sum and product of the roots',
            'trick' => 'For ax² + bx + c = 0 the roots add to −b/a and multiply to c/a. An equation with given roots is x² − (sum)x + (product) = 0. Conjugates make this easy: (h + √d)(h − √d) = h² − d and (h + ki)(h − ki) = h² + k². r₁² + r₂² = (r₁ + r₂)² − 2r₁r₂.'],
        'ha2_parabolas' => ['title' => 'Graphing parabolas',
            'trick' => 'y = a(x − h)² + k has vertex (h, k): the sign of h is the opposite of what you see. From y = ax² + bx + c the axis of symmetry is x = −b/(2a); from the x-intercepts it is halfway between them. a > 0 opens up (k is the least value), a < 0 opens down. The real roots of f(x) = 0 are the x-intercepts of the graph.'],
        'ha2_maxmin' => ['title' => 'Maximum and minimum problems',
            'trick' => 'Write the quantity as a quadratic in one variable. Its greatest or least value is at the vertex, x = −b/(2a), or halfway between its two zeros. Then answer the question that was asked: the x, the other dimension, or the value itself.'],
        'ha2_quad_form' => ['title' => 'Equations in quadratic form',
            'trick' => 'If one power is the square of the other, call the smaller one u: x⁴ and x², x and √x, x^(2/3) and x^(1/3), x⁻² and x⁻¹. Solve the quadratic for u, then go BACK to x. x² = u gives two values, or none when u is negative. √x = u has no solution when u is negative. A cube root can be negative.'],
        'ha2_poly_division' => ['title' => 'Long division and synthetic division',
            'trick' => 'Dividend = divisor × quotient + remainder, and the remainder has lower degree than the divisor. Synthetic division by x − c puts c in the corner (dividing by x + 3 puts −3) and needs a 0 for every missing power. The last number of the bottom row is the remainder; the others are the quotient, one degree lower. Dividing by 2x − 1: use 1/2, then halve the quotient.'],
        'ha2_remainder_factor' => ['title' => 'The remainder and factor theorems',
            'trick' => 'The remainder when P(x) is divided by x − c is P(c). Dividing by x + c gives P(−c); by 2x − 1, P(1/2). So x − c is a factor exactly when P(c) = 0. An unknown coefficient: write the condition P(c) = remainder and solve.'],
        'ha2_poly_solve' => ['title' => 'Solving cubic and quartic equations',
            'trick' => 'Given a root c, divide by x − c and solve what is left. Possible rational roots: factors of the constant over factors of the leading coefficient. x³ = a³ has three roots, one real and two complex, from x³ − a³ = (x − a)(x² + ax + a²). With real coefficients complex roots come in conjugate pairs; with rational coefficients so do roots like 1 + √2.'],
    ];

    public const LESSONS = [
        'ha2_complete_square' => [
            ['Solve x² − 6x + 4 = 0 by completing the square', ['Move the constant: x² − 6x = −4.', 'Half of −6 is −3, and (−3)² = 9. Add 9 to BOTH sides: x² − 6x + 9 = 5.', '(x − 3)² = 5, so x − 3 = ±√5.'], 'x = 3 ± √5'],
            ['Write 2x² − 12x + 7 in the form a(x − h)² + k', ['Take 2 out of the x terms only: 2(x² − 6x) + 7.', 'Complete the square inside: 2(x² − 6x + 9) + 7 − 18. The 9 is inside a bracket multiplied by 2, so 18 was added and 18 must be taken away.'], '2(x − 3)² − 11'],
            ['What number completes the square x² + 5x + ?', ['Half of 5 is 5/2. Square it.'], '25/4, which gives (x + 5/2)²'],
            ['Solve x² + 4x + 13 = 0', ['x² + 4x = −13. Add 4 to both sides: (x + 2)² = −9.', 'x + 2 = ±√(−9) = ±3i.'], 'x = −2 ± 3i'],
        ],
        'ha2_quad_formula' => [
            ['Solve 2x² − 6x + 1 = 0', ['a = 2, b = −6, c = 1. b² − 4ac = 36 − 8 = 28.', 'x = (6 ± √28)/4 = (6 ± 2√7)/4.', 'Divide EVERY term by 2: the 6, the 2√7 and the 4.'], 'x = (3 ± √7)/2'],
            ['Solve x² + 2x + 6 = 0', ['b² − 4ac = 4 − 24 = −20, and √(−20) = 2i√5.', 'x = (−2 ± 2i√5)/2.'], 'x = −1 ± i√5'],
            ['Solve 3x² = 4x + 2', ['Standard form first: 3x² − 4x − 2 = 0, so a = 3, b = −4, c = −2.', 'b² − 4ac = 16 + 24 = 40, and √40 = 2√10.', 'x = (4 ± 2√10)/6.'], 'x = (2 ± √10)/3'],
            ['Derive the formula from ax² + bx + c = 0', ['Divide by a and move the constant: x² + (b/a)x = −c/a.', 'Add (b/(2a))² = b²/(4a²) to both sides: (x + b/(2a))² = (b² − 4ac)/(4a²).', 'Take square roots: x + b/(2a) = ±√(b² − 4ac)/(2a). Subtract b/(2a).'], 'x = (−b ± √(b² − 4ac))/(2a)'],
        ],
        'ha2_discriminant' => [
            ['Describe the roots of 2x² − 5x − 3 = 0', ['b² − 4ac = 25 + 24 = 49.', 'Positive, and a perfect square.'], 'two different rational roots'],
            ['Describe the roots of x² − 6x + 7 = 0', ['36 − 28 = 8: positive, but not a perfect square.'], 'two different irrational roots'],
            ['For which k does x² + kx + 9 = 0 have two different real roots?', ['Need b² − 4ac > 0: k² − 36 > 0.', 'k² > 36 means k is beyond 6 on either side.'], 'k < −6 or k > 6'],
            ['For which k does kx² − 6x + 3 = 0 have no real roots?', ['Need 36 − 12k < 0.', '12k > 36.'], 'k > 3'],
        ],
        'ha2_sum_product' => [
            ['Sum and product of the roots of 3x² − 5x − 2 = 0', ['Sum = −b/a = −(−5)/3. Product = c/a = −2/3.'], 'sum 5/3, product −2/3'],
            ['Write an equation with roots 2 + √3 and 2 − √3', ['Sum = 4. Product = 4 − 3 = 1.', 'x² − (sum)x + (product) = 0.'], 'x² − 4x + 1 = 0'],
            ['Write an equation with roots 3 ± 2i', ['Sum = 6. Product = 9 − (2i)² = 9 + 4 = 13.'], 'x² − 6x + 13 = 0'],
            ['r₁ and r₂ are the roots of x² − 5x + 3 = 0. Find r₁² + r₂².', ['r₁ + r₂ = 5 and r₁r₂ = 3.', 'r₁² + r₂² = (r₁ + r₂)² − 2r₁r₂ = 25 − 6.'], '19'],
        ],
        'ha2_parabolas' => [
            ['Vertex and axis of y = 2x² − 12x + 7', ['x = −b/(2a) = 12/4 = 3. That line is the axis of symmetry.', 'y = 2(9) − 36 + 7 = −11.'], 'vertex (3, −11), axis x = 3'],
            ['Vertex, range and y-intercept of y = −2(x + 3)² + 5', ['Vertex (−3, 5): the sign of h is the opposite of what you see.', 'a = −2 opens down, so 5 is the greatest value.', 'At x = 0: −2(9) + 5 = −13, not 5.'], 'vertex (−3, 5), range y ≤ 5, y-intercept −13'],
            ['A parabola has vertex (1, −3) and passes through (3, 5). Find its equation.', ['y = a(x − 1)² − 3. Put in (3, 5): 5 = 4a − 3, so a = 2.'], 'y = 2(x − 1)² − 3'],
            ['A parabola opens upward and crosses the x-axis at −2 and 5. Solve f(x) < 0.', ['f(x) = 0 at the x-intercepts, −2 and 5.', 'Opening upward, the graph is below the axis between them.'], '−2 < x < 5'],
        ],
        'ha2_maxmin' => [
            ['100 feet of fence make three sides of a pen against a wall. Largest area?', ['Sides out from the wall x, side along it 100 − 2x. Area = x(100 − 2x) = −2x² + 100x.', 'Greatest at x = −b/(2a) = 100/4 = 25. The other side is 50.'], '1250 square feet'],
            ['h = −16t² + 96t + 5. When is the ball highest, and how high?', ['t = −b/(2a) = 96/32 = 3 seconds.', 'h = −16(9) + 288 + 5.'], '149 feet, at t = 3'],
            ['A shop sells 50 shirts a week at 20 dollars. Each dollar off sells 5 more. Best price?', ['After x cuts the revenue is (20 − x)(50 + 5x).', 'Its zeros are x = 20 and x = −10; the maximum is halfway between, at x = 5.'], '15 dollars (revenue 15 × 75 = 1125)'],
            ['Two numbers differ by 10. What is the smallest their product can be?', ['x(x + 10) = x² + 10x, least at x = −5.', 'The numbers are −5 and 5.'], '−25'],
        ],
        'ha2_quad_form' => [
            ['Solve x⁴ − 5x² + 4 = 0', ['Let u = x²: u² − 5u + 4 = 0, so u = 1 or u = 4.', 'Go back to x: x² = 1 or x² = 4. Each gives two values.'], 'x = ±1 or x = ±2'],
            ['Solve x − √x − 6 = 0', ['Let u = √x: u² − u − 6 = 0, so u = 3 or u = −2.', '√x is never negative, so u = −2 is thrown out.', '√x = 3.'], 'x = 9'],
            ['Solve x^(2/3) − x^(1/3) − 6 = 0', ['Let u = x^(1/3): u = 3 or u = −2.', 'A cube root CAN be negative, so both stay. Cube them.'], 'x = 27 or x = −8'],
            ['Solve x⁻² − x⁻¹ − 6 = 0', ['Let u = x⁻¹ = 1/x: u = 3 or u = −2.', 'x = 1/u.'], 'x = 1/3 or x = −1/2'],
        ],
        'ha2_poly_division' => [
            ['Divide x³ − 2x² − 5x + 9 by x − 3', ['Corner 3 (the zero of x − 3). Top row: 1, −2, −5, 9.', 'Bring down 1. 1·3 = 3 and −2 + 3 = 1. 1·3 = 3 and −5 + 3 = −2. −2·3 = −6 and 9 − 6 = 3.', 'Bottom row 1, 1, −2, 3: the last number is the remainder.'], 'x² + x − 2, remainder 3'],
            ['Divide x³ − 7x + 6 by x + 2', ['Corner −2. There is no x² term: the top row is 1, 0, −7, 6.', 'Bottom row: 1; 0 − 2 = −2; −7 + 4 = −3; 6 + 6 = 12.'], 'x² − 2x − 3, remainder 12'],
            ['Divide 2x³ + x² − 5x + 5 by 2x − 1', ['Synthetic division with corner 1/2 gives the bottom row 2, 2, −4, 3.', 'That divided by x − 1/2. Dividing by 2x − 1 instead halves the quotient; the remainder stays.'], 'x² + x − 2, remainder 3'],
            ['Divide x³ + 2x² − x + 4 by x² + 1', ['x³ ÷ x² = x. Subtract x(x² + 1): 2x² − 2x + 4 is left.', '2x² ÷ x² = 2. Subtract 2(x² + 1): −2x + 2 is left, of lower degree than the divisor, so stop.'], 'x + 2, remainder −2x + 2'],
        ],
        'ha2_remainder_factor' => [
            ['Remainder when x³ − 4x² + x + 7 is divided by x + 2', ['x + 2 = x − (−2), so the remainder is P(−2).', '−8 − 16 − 2 + 7.'], '−19'],
            ['For what k is x − 2 a factor of x³ + kx² − 5x + 6?', ['Need P(2) = 0: 8 + 4k − 10 + 6 = 0.', '4k = −4.'], 'k = −1'],
            ['x³ + ax² + bx − 6 is divisible by x − 1 and by x + 2. Find a and b.', ['P(1) = 0: 1 + a + b − 6 = 0, so a + b = 5.', 'P(−2) = 0: −8 + 4a − 2b − 6 = 0, so 2a − b = 7.', 'Add the two: 3a = 12.'], 'a = 4, b = 1'],
            ['A cubic has zeros −1, 2 and 3, and P(0) = 12. Find it.', ['P(x) = a(x + 1)(x − 2)(x − 3).', 'P(0) = a(1)(−2)(−3) = 6a = 12, so a = 2.'], '2(x + 1)(x − 2)(x − 3)'],
        ],
        'ha2_poly_solve' => [
            ['x = 2 is a root of x³ − 4x² + 3x + 2 = 0. Find all the roots.', ['Divide by x − 2 (corner 2): bottom row 1, −2, −1, 0.', 'So the equation is (x − 2)(x² − 2x − 1) = 0.', 'Quadratic formula: x = (2 ± √8)/2.'], 'x = 2 or x = 1 ± √2'],
            ['Solve x³ = 8', ['x³ − 8 = (x − 2)(x² + 2x + 4) = 0.', 'x² + 2x + 4 = 0 gives x = (−2 ± √(−12))/2.'], 'x = 2 or x = −1 ± i√3'],
            ['Solve x³ − 3x² − 4x + 12 = 0', ['Group: x²(x − 3) − 4(x − 3) = (x − 3)(x² − 4).'], 'x = 3 or x = ±2'],
            ['The polynomial of least degree with real coefficients and roots 2 and 3i', ['Complex roots of a real polynomial come in conjugate pairs: −3i is a root too.', '(x − 2)(x − 3i)(x + 3i) = (x − 2)(x² + 9).'], 'x³ − 2x² + 9x − 18'],
        ],
    ];

    /** Questions on how the quadratic formula is derived. Each answer worked out twice by hand. */
    public const BANKS = [
        'ha2_quad_formula' => [
            ['To derive the quadratic formula from ax² + bx + c = 0, you divide by a and move the constant: x² + (b/a)x = −c/a. What is added to both sides next, to complete the square?',
                'b²/(4a²)', ['b²/4', 'b/(2a)', 'b²/(2a)', 'b²/a²', 'b/2']],
            ['In the derivation of the quadratic formula, x² + (b/a)x + b²/(4a²) is written as the square of what?',
                'x + b/(2a)', ['x + b/a', 'x + b/2', 'x − b/(2a)', 'x + b²/(2a)', 'x + b/(4a)']],
            ['In the derivation of the quadratic formula, after completing the square you have (x + b/(2a))² equal to what?',
                '(b² − 4ac)/(4a²)', ['(b² − 4ac)/(2a)', '(b² + 4ac)/(4a²)', '(b² − 4ac)/(4a)', '(b² − c)/(4a²)', 'b² − 4ac']],
            ["Put the steps of deriving the quadratic formula from ax² + bx + c = 0 in order.\nA. Divide every term by a and move the constant to the right side.\nB. Take the square root of both sides, with ±.\nC. Add (b/(2a))² to both sides and write the left side as a square.\nD. Subtract b/(2a) from both sides.",
                'A, C, B, D', ['A, B, C, D', 'C, A, B, D', 'A, C, D, B', 'A, D, C, B', 'C, B, A, D']],
            ['In the derivation of the quadratic formula, taking the square root of both sides of (x + b/(2a))² = (b² − 4ac)/(4a²) gives x + b/(2a) equal to what?',
                '±√(b² − 4ac)/(2a)', ['±√(b² − 4ac)/(4a²)', '√(b² − 4ac)/(2a)', '±√(b² − 4ac)/2', '±(b − 2√(ac))/(2a)', '±√(b² + 4ac)/(2a)']],
            ['The quadratic formula gives the two roots (−b + √(b² − 4ac))/(2a) and (−b − √(b² − 4ac))/(2a). What is the average of the two roots?',
                '−b/(2a)', ['b/(2a)', '−b/a', '√(b² − 4ac)/(2a)', 'c/a', '0']],
        ],
    ];

    // ---- helpers of this unit ---------------------------------------------------------

    private static function isSquare(int $n): bool {
        if ($n < 0) {
            return false;
        }
        $s = (int)round(sqrt($n));
        return $s * $s === $n;
    }

    /** $count different whole numbers from $min to $max. @return int[] */
    private static function distinct(int $count, int $min, int $max, bool $noZero = false): array {
        $all = array_values(array_filter(range($min, $max), static fn(int $n): bool => !$noZero || $n !== 0));
        return array_slice(self::shuffled($all), 0, $count);
    }

    /**
     * The numbers ($a ± $b√$d)/$den in simplest form, as one or two pieces: ["3 ± √5"], ["(−1 ± i√7)/2"] (a negative
     * $d is the root of a negative number), ["±2i"], ["±3/2"], ["1/2", "3"] when the root comes out whole, ["4"] when
     * there is only one.
     * @return string[]
     */
    private static function pieces(int $a, int $b, int $d, int $den = 1): array {
        $imag = $d < 0;
        [$b, $d] = [abs($b), abs($d)];
        for ($p = 2; $p * $p <= $d; $p++) {
            while ($d % ($p * $p) === 0) {
                $d = intdiv($d, $p * $p);
                $b *= $p;
            }
        }
        if ($den < 0) {
            [$a, $den] = [-$a, -$den];
        }
        if ($d === 0 || $b === 0) {
            return [self::frac($a, $den)];
        }
        if ($d === 1 && !$imag) {
            return $a === 0 ? ['±' . self::frac($b, $den)] : [self::frac($a - $b, $den), self::frac($a + $b, $den)];
        }
        $g = self::gcd(self::gcd($a, $b), $den);
        [$a, $b, $den] = [intdiv($a, $g), intdiv($b, $g), intdiv($den, $g)];
        $s = ($b === 1 ? '' : (string)$b) . ($imag ? 'i' : '') . ($d === 1 ? '' : '√' . $d);
        if ($a === 0) {
            return ['±' . $s . ($den === 1 ? '' : '/' . $den)];
        }
        $body = self::m($a) . ' ± ' . $s;
        return [$den === 1 ? $body : "($body)/$den"];
    }

    /** "x = 2 or x = 1 ± √2" from pieces. @param string[] $pieces */
    private static function xs(array $pieces): string {
        return 'x = ' . implode(' or x = ', $pieces);
    }

    /** "x = (3 ± √5)/2": the numbers ($a ± $b√$d)/$den as roots. */
    private static function rt(int $a, int $b, int $d, int $den = 1): string {
        return self::xs(self::pieces($a, $b, $d, $den));
    }

    /** The roots of ax² + bx + c = 0, written out. */
    private static function qroots(int $a, int $b, int $c): string {
        return self::rt(-$b, 1, $b * $b - 4 * $a * $c, 2 * $a);
    }

    /** "x = −3 or x = 5" for whole solutions, smallest first; $none for none. @param int[] $values */
    private static function ints(array $values, string $none = 'no solution'): string {
        $values = array_values(array_unique($values));
        sort($values);
        return $values === [] ? $none : self::xs(array_map(static fn(int $v): string => self::m($v), $values));
    }

    /** "x = −1/2 or x = 1/3" for fractions [num, den], smallest first. */
    private static function fracs(array $values): string {
        usort($values, static fn(array $p, array $q): int => $p[0] / $p[1] <=> $q[0] / $q[1]);
        return self::xs(array_values(array_unique(array_map(static fn(array $v): string => self::frac($v[0], $v[1]), $values))));
    }

    /** a(x − h)² + k with h = $hn/$hd and k = $kn/$kd: "2(x − 3)² − 11", "(x + 3/2)² − 5/4". */
    private static function vf(int $a, int $hn, int $hd, int $kn, int $kd): string {
        $square = $hn === 0 ? 'x²' : '(x ' . ($hn * $hd > 0 ? '− ' : '+ ') . self::frac(abs($hn), abs($hd)) . ')²';
        $text = self::coef($a) . $square;
        if ($kn !== 0) {
            $text .= ($kn * $kd > 0 ? ' + ' : ' − ') . self::frac(abs($kn), abs($kd));
        }
        return $text;
    }

    /** The point "(3, −4)". */
    private static function pt(int $x, int $y): string {
        return '(' . self::m($x) . ', ' . self::m($y) . ')';
    }

    /** A polynomial with a letter in place of some coefficients: polyWith([1, 0, −5, 6], [1 => 'k']) is "x³ + kx² − 5x + 6". */
    private static function polyWith(array $coefficients, array $letters): string {
        $text = '';
        $degree = count($coefficients) - 1;
        foreach (array_values($coefficients) as $i => $c) {
            $power = $degree - $i;
            if (isset($letters[$i])) {
                [$body, $negative] = [$letters[$i] . self::pw('x', $power), false];
            } elseif ($c === 0) {
                continue;
            } else {
                [$body, $negative] = [(abs($c) === 1 && $power > 0 ? '' : (string)abs($c)) . self::pw('x', $power), $c < 0];
            }
            $text .= $text === '' ? ($negative ? '−' : '') . $body : ($negative ? ' − ' : ' + ') . $body;
        }
        return $text;
    }

    /** $A·$t1 + $B·$t2 + $C written out: "x − 5√x + 6", "2x⁻² + x⁻¹ − 3". */
    private static function inForm(int $A, string $t1, int $B, string $t2, int $C): string {
        $text = self::coef($A) . $t1;
        if ($B !== 0) {
            $text .= ($B < 0 ? ' − ' : ' + ') . (abs($B) === 1 ? '' : (string)abs($B)) . $t2;
        }
        if ($C !== 0) {
            $text .= ($C < 0 ? ' − ' : ' + ') . abs($C);
        }
        return $text;
    }

    /** Synthetic division of $p by x − $c: the bottom row (the quotient's coefficients, then the remainder). @return int[] */
    private static function syn(array $p, int $c): array {
        $row = [];
        $carry = 0;
        foreach ($p as $v) {
            $carry = $v + $carry * $c;
            $row[] = $carry;
        }
        return $row;
    }

    /** "x² + x − 2, remainder 3". @param int[] $q @param int[] $r */
    private static function qrem(array $q, array $r): string {
        return self::poly($q) . ', remainder ' . self::poly($r);
    }

    /** "1, 0, −7, 6". @param int[] $numbers */
    private static function row(array $numbers): string {
        return implode(', ', array_map(static fn(int $n): string => self::m($n), $numbers));
    }

    /** "−1, 2 and 3". @param int[] $numbers */
    private static function listed(array $numbers): string {
        $texts = array_map(static fn(int $n): string => self::m($n), $numbers);
        $last = array_pop($texts);
        return $texts === [] ? $last : implode(', ', $texts) . ' and ' . $last;
    }

    /**
     * A quadratic with whole coefficients whose roots are: 0 two different rational, 1 two different irrational,
     * 2 one double, 3 not real. @return int[]
     */
    private static function quadOfNature(int $nature): array {
        for (;;) {
            if ($nature === 0 || $nature === 2) {
                [$q, $p, $s, $r] = [self::pick([1, 1, 2, 3]), self::nz(-5, 5), self::pick([1, 1, 2]), self::nz(-5, 5)];
                if (self::gcd($p, $q) !== 1 || self::gcd($r, $s) !== 1) {
                    continue;
                }
                if ($nature === 2) {
                    return [$q * $q, -2 * $p * $q, $p * $p];
                }
                if ($p * $s !== $r * $q) {
                    return [$q * $s, -($q * $r + $p * $s), $p * $r];
                }
                continue;
            }
            [$a, $b, $c] = [self::pick([1, 1, 2, 3, -1]), self::r(-8, 8), self::nz(-8, 8)];
            $d = $b * $b - 4 * $a * $c;
            if ($nature === 1 ? ($d > 0 && !self::isSquare($d)) : $d < 0) {
                return [$a, $b, $c];
            }
        }
    }

    private const NATURES = ['two different rational roots', 'two different irrational roots', 'one double rational root', 'two complex conjugate roots that are not real', 'one rational root and one irrational root'];

    // ---- completing the square ----------------------------------------------------------

    private static function gen_complete_square(): ?array {
        $kind = self::r(1, 10);
        if ($kind === 1) {
            $b = self::nz(-15, 15);
            $expr = self::poly([1, $b, 0]);
            return self::typed('the number that completes x² + bx, ' . ($b % 2 === 0 ? 'even b' : 'odd b'), "What number must be added to $expr to make it a perfect square trinomial?",
                $b * $b / 4, self::frac($b * $b, 4), ['completes' => $expr], ['/'], 'like 49/4');
        }
        if ($kind === 2) {
            [$a, $m] = [self::pick([2, 3, 4, 5]), self::nz(-7, 7)];
            $expr = self::poly([$a, $a * $m, 0]);
            return self::typed('the number that completes ax² + bx', "What number c makes $expr + c equal to $a times a perfect square, {$a}(x " . ($m > 0 ? '+' : '−') . ' h)²?',
                $a * $m * $m / 4, self::frac($a * $m * $m, 4), ['completes' => $expr], ['/'], 'like 27/4');
        }
        if ($kind === 3) {
            // x² + bx + c = (x + b/2)² + c − b²/4
            [$b, $c] = [self::nz(-9, 9), self::r(-9, 12)];
            $expr = self::poly([1, $b, $c]);
            $k4 = 4 * $c - $b * $b;
            return self::mc('vertex form, ' . ($b % 2 === 0 ? 'even b' : 'odd b'), "Write $expr in the form (x − h)² + k.", self::vf(1, -$b, 2, $k4, 4), [
                self::vf(1, $b, 2, $k4, 4), self::vf(1, -$b, 2, $c, 1), self::vf(1, -$b, 2, 4 * $c + $b * $b, 4), self::vf(1, -$b, 1, $c - $b * $b, 1), self::vf(1, $b, 2, 4 * $c + $b * $b, 4), self::vf(1, $b, 2, $c, 1),
            ], ['expr' => $expr]);
        }
        if ($kind === 4) {
            // a(x − h)² + k with h = hn/hd: ax² − 2ahx + ah² + k
            $a = self::pick([2, 3, -1, -2, 4, -3]);
            $hd = $a % 2 === 0 && self::r(1, 3) === 1 ? 2 : 1;
            $hn = self::nz(-5, 5);
            if ($hd === 2 && $hn % 2 === 0) {
                return null;
            }
            $c = self::r(-9, 12);
            $expr = self::poly([$a, intdiv(-2 * $a * $hn, $hd), $c]);
            $d2 = $hd * $hd;
            return self::mc('vertex form, a not 1' . ($hd === 2 ? ', h a fraction' : ''), "Write $expr in the form a(x − h)² + k.", self::vf($a, $hn, $hd, $c * $d2 - $a * $hn * $hn, $d2), [
                self::vf($a, -$hn, $hd, $c * $d2 - $a * $hn * $hn, $d2), self::vf($a, $hn, $hd, $c * $d2 - $hn * $hn, $d2), self::vf($a, $hn, $hd, $c, 1), self::vf($a, $hn, $hd, $c * $d2 + $a * $hn * $hn, $d2),
                self::vf($a, $a * $hn, $hd, $c * $d2 - $a * $a * $hn * $hn, $d2), self::vf($a, -$hn, $hd, $c * $d2 - $hn * $hn, $d2), self::vf($a, -$hn, $hd, $c, 1),
            ], ['expr' => $expr]);
        }
        if ($kind === 7) {
            [$b, $c] = [self::nz(-9, 9), self::nz(-9, 9)];
            $expr = self::poly([1, $b, $c]);
            $square = '(x ' . ($b > 0 ? '+ ' : '− ') . self::frac(abs($b), 2) . ')²';
            return self::typed('what the equation becomes', "Completing the square turns $expr = 0 into $square = n. What is n?", ($b * $b - 4 * $c) / 4, self::frac($b * $b - 4 * $c, 4),
                ['expr' => $expr, 'square' => $square], ['/'], 'like 13/4');
        }
        if ($kind === 8 || $kind === 9) {
            // An odd b: halves.
            [$b, $c] = [2 * self::r(-4, 4) + 1, self::r(-6, 9)];
            $d = $b * $b - 4 * $c;
            if (self::isSquare($d)) {
                return null;
            }
            $coefs = [1, $b, $c];
            return self::mc('solve, odd b, ' . ($d < 0 ? 'complex roots' : 'irrational roots'), 'Solve by completing the square: ' . self::poly($coefs) . ' = 0', self::rt(-$b, 1, $d, 2), [
                self::rt($b, 1, $d, 2), self::rt(-$b, 1, $d, 1), self::rt(-$b, 1, $b * $b + 4 * $c, 2), self::rt(-$b, 1, -$d, 2), self::rt(-$b, 1, $b * $b - $c, 2), self::rt($b, 1, -$d, 2), self::rt($b, 1, $b * $b + 4 * $c, 2),
            ], ['eq' => [self::poly($coefs), '0'], 'c' => $coefs]);
        }
        // (x − h)² = d: irrational roots, or complex ones.
        $complex = self::r(1, 2) === 1;
        $h = self::nz(-6, 6);
        $d = $complex ? -self::pick([1, 4, 9, 2, 3, 5, 6, 7]) : self::pick([2, 3, 5, 6, 7, 10, 11, 13]);
        $c = $h * $h - $d;
        $a = self::pick([1, 1, 1, 2, 3]);
        $coefs = [$a, -2 * $a * $h, $a * $c];
        [$left, $right] = [self::poly($coefs), '0'];
        if ($a === 1 && self::r(1, 3) === 1) {
            [$left, $right] = [self::poly([1, -2 * $h, 0]), self::m(-$c)];
        }
        return self::mc('solve, ' . ($complex ? 'complex roots' : 'irrational roots') . ($a > 1 ? ', a not 1' : ''), "Solve by completing the square: $left = $right", self::rt($h, 1, $d), [
            self::rt(-$h, 1, $d), self::rt($h, 1, -$d), self::rt($h, 1, $h * $h + $c), self::rt(2 * $h, 1, $d), self::rt($h, abs($d), $complex ? -1 : 1), self::rt(-$h, 1, -$d), self::rt(-$h, 1, $h * $h + $c), self::rt(2 * $h, 1, -$d),
        ], ['eq' => [$left, $right], 'c' => $coefs]);
    }

    // ---- the quadratic formula ------------------------------------------------------------

    private static function gen_quad_formula(): ?array {
        $kind = self::r(1, 11);
        if ($kind >= 10) {
            return self::bank('ha2_quad_formula');
        }
        if ($kind <= 4) {
            // Irrational roots (1, 2) or complex ones (3, 4).
            [$a, $b, $c] = [self::pick([1, 2, 2, 3, 3, 4, 5]), self::nz(-9, 9), self::nz(-9, 9)];
            $d = $b * $b - 4 * $a * $c;
            if (($kind <= 2) !== ($d > 0) || self::isSquare($d)) {
                return null;
            }
            $g = self::gcd($b, 2 * $a);
            $coefs = [$a, $b, $c];
            return self::mc($d > 0 ? 'irrational roots' : 'complex roots', "Solve with the quadratic formula, and give the roots in simplest form:\n" . self::poly($coefs) . ' = 0', self::qroots($a, $b, $c), [
                self::rt($b, 1, $d, 2 * $a), self::rt(-$b, 1, $d, $a), self::rt(-$b, 1, $b * $b + 4 * $a * $c, 2 * $a), self::rt(-$b, 1, -$d, 2 * $a), self::rt(-$b, 1, $d, 2), self::rt(-$b, 2, $d, 2 * $a),
                self::rt(intdiv(-$b, $g), 1, $d, intdiv(2 * $a, $g)), self::rt($b, 1, -$d, 2 * $a),
            ], ['eq' => [self::poly($coefs), '0'], 'c' => $coefs]);
        }
        if ($kind === 5) {
            // To be put in standard form first.
            [$a, $p, $q] = [self::pick([1, 2, 3, 4]), self::nz(-8, 8), self::nz(-8, 8)];
            $form = self::pick(['ax² = px + q', 'x(x + p) = q', 'ax² + px = q']);
            if ($form === 'ax² = px + q') {
                [$left, $right, $coefs] = [self::poly([$a, 0, 0]), self::poly([$p, $q]), [$a, -$p, -$q]];
            } elseif ($form === 'x(x + p) = q') {
                [$left, $right, $coefs] = ['x(' . self::poly([1, $p]) . ')', self::m($q), [1, $p, -$q]];
            } else {
                [$left, $right, $coefs] = [self::poly([$a, $p, 0]), self::m($q), [$a, $p, -$q]];
            }
            [$A, $B, $C] = $coefs;
            $d = $B * $B - 4 * $A * $C;
            if ($d === 0 || self::isSquare($d)) {
                return null;
            }
            return self::mc("standard form first, $form", "Solve, and give the roots in simplest form:\n$left = $right", self::qroots($A, $B, $C), [
                self::qroots($A, -$B, $C), self::qroots($A, $B, -$C), self::qroots($A, -$B, -$C), self::rt(-$B, 1, $d, $A), self::rt(-$B, 1, -$d, 2 * $A), self::rt($B, 1, -$d, 2 * $A), self::rt(-$B, 1, $d, 2),
            ], ['eq' => [$left, $right], 'c' => $coefs]);
        }
        if ($kind === 6) {
            // Rational roots, a not 1: (qx − p)(sx − r).
            [$q, $p, $s, $r] = [self::pick([2, 3, 4, 5]), self::nz(-5, 5), self::pick([1, 2, 3]), self::nz(-5, 5)];
            if (self::gcd($p, $q) !== 1 || self::gcd($r, $s) !== 1 || $p * $s === $r * $q) {
                return null;
            }
            $coefs = [$q * $s, -($q * $r + $p * $s), $p * $r];
            [$a, $b, $c] = $coefs;
            $d = $b * $b - 4 * $a * $c;
            return self::mc('rational roots, a not 1', 'Solve with the quadratic formula: ' . self::poly($coefs) . ' = 0', self::qroots($a, $b, $c), [
                self::qroots($a, -$b, $c), self::rt(-$b, 1, $d, $a), self::qroots($c, $b, $a), self::xs([self::frac($p, $q)]), self::xs([self::frac($r, $s)]), self::rt($b, 1, $d, $a), self::qroots($c, -$b, $a),
            ], ['eq' => [self::poly($coefs), '0'], 'c' => $coefs]);
        }
        if ($kind === 7) {
            // Setting the formula up: the signs of −b and of −4ac.
            [$a, $b, $c] = [self::pick([1, 2, 3, 4, 5]), self::nz(-9, 9), self::nz(-9, 9)];
            if ($b * $b - 4 * $a * $c <= 0) {
                return null;
            }
            [$bb, $fac, $two] = [$b * $b, 4 * $a * $c, 2 * $a];
            $in = "$bb " . ($fac > 0 ? '−' : '+') . ' ' . abs($fac);
            $out = "$bb " . ($fac > 0 ? '+' : '−') . ' ' . abs($fac);
            [$nb, $pb] = [self::m(-$b), self::m($b)];
            $other = $a > 1 ? $a : 4;
            $coefs = [$a, $b, $c];
            return self::mc('setting up the formula', 'Which expression gives the two roots of ' . self::poly($coefs) . ' = 0?', "($nb ± √($in))/$two", [
                "($pb ± √($in))/$two", "($nb ± √($out))/$two", "($nb ± √($in))/$other", "$nb ± √($in)/$two", "($pb ± √($out))/$two", "($pb ± √($in))/$other",
            ], ['eq' => [self::poly($coefs), '0'], 'c' => $coefs, 'setup' => true]);
        }
        // What the formula gives, to be put in simplest form.
        [$s, $d, $den] = [self::pick([2, 3, 4]), self::pick([2, 3, 5, 6, 7]), self::pick([2, 4, 6])];
        $A = 2 * self::nz(-6, 6);
        $complex = self::r(1, 2) === 1;
        $R = $s * $s * $d;
        $sign = $complex ? -1 : 1;
        $g = self::gcd($A, $den);
        $raw = '(' . self::m($A) . ' ± √' . ($complex ? '(−' . $R . ')' : $R) . ")/$den";
        return self::mc('simplify what the formula gives, ' . ($complex ? 'complex' : 'real'), "The quadratic formula gives x = $raw. Write the roots in simplest form.", self::rt($A, 1, $sign * $R, $den), [
            self::rt(intdiv($A, $g), $s, $sign * $d, intdiv($den, $g)), self::rt($A, 1, $sign * $d, $den), self::rt($A, $s * $s, $sign * $d, $den), self::rt($A, 1, -$sign * $R, $den), self::rt(intdiv($A, $g), 1, $sign * $d, intdiv($den, $g)),
            self::rt($A, 1, $sign * $R, 1), self::rt(-$A, 1, $sign * $R, $den),
        ], ['raw' => [$A, $sign * $R, $den]]);
    }

    // ---- the discriminant -----------------------------------------------------------------

    private static function gen_discriminant(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 2) {
            [$a, $b, $c] = [self::nz(-5, 6), self::r(-9, 9), self::r(-9, 9)];
            [$left, $right, $how] = [self::poly([$a, $b, $c]), '0', 'standard form'];
            if ($kind === 2) {
                if ($b === 0 && $c === 0) {
                    return null;
                }
                [$left, $right, $how] = self::r(1, 2) === 1 && $c !== 0 ? [self::poly([$a, $b, 0]), self::m(-$c), 'the constant on the right'] : [self::poly([$a, 0, 0]), self::poly([-$b, -$c]), 'x on both sides'];
            }
            return self::whole("value, $how", "Find the discriminant of the equation $left = $right.", $b * $b - 4 * $a * $c, ['eq' => [$left, $right], 'ask' => 'discriminant']);
        }
        if ($kind <= 4) {
            $nature = self::r(0, 3);
            $left = self::poly(self::quadOfNature($nature));
            return self::fixed('nature of the roots: ' . ['rational', 'irrational', 'double', 'complex'][$nature], "Without solving, describe the roots of $left = 0.", self::NATURES, $nature, ['eq' => [$left, '0'], 'ask' => 'nature']);
        }
        if ($kind === 5) {
            $d = self::pick([-15, -11, -8, -7, -4, -3, 0, 0, 1, 9, 16, 25, 36, 49, 5, 8, 12, 13, 17, 20, 21, 24, 28, 33]);
            return self::fixed('nature of the roots, from the discriminant', 'A quadratic equation with whole-number coefficients has discriminant ' . self::m($d) . '. Its roots are:', self::NATURES,
                $d < 0 ? 3 : ($d === 0 ? 2 : (self::isSquare($d) ? 0 : 1)), ['D' => $d]);
        }
        if ($kind === 6) {
            $nature = self::r(0, 3);
            $others = array_values(array_diff([0, 1, 2, 3], [$nature]));
            $eq = static fn(int $n): string => self::poly(self::quadOfNature($n)) . ' = 0';
            $phrase = ['two different rational roots', 'two different irrational roots', 'exactly one real root (a double root)', 'no real roots'][$nature];
            return self::mcFirst('which equation has roots of a given nature', "Which equation has $phrase?", $eq($nature), array_map($eq, $others), array_map($eq, [...$others, $others[self::r(0, 2)]]), ['nature' => $nature]);
        }
        if ($kind === 7) {
            // Equal roots, k at the end or at the front: one value.
            $b = self::nz(-12, 12);
            if (self::r(1, 2) === 1) {
                $a = self::pick([1, 1, 2, 3, 4]);
                [$eq, $num, $den, $how] = [self::polyWith([$a, $b, 0], [2 => 'k']), $b * $b, 4 * $a, 'k last'];
            } else {
                $c = self::nz(-9, 9);
                [$eq, $num, $den, $how] = [self::polyWith([0, $b, $c], [0 => 'k']), $b * $b, 4 * $c, 'k first'];
            }
            return self::typed("equal roots, $how", "For what value of k does $eq = 0 have equal roots (a double root)?", $num / $den, self::frac($num, $den), ['eqk' => $eq, 'want' => '='], ['/'], 'like 9/4');
        }
        $ksol = static fn(array $v): string => implode(' or ', array_map(static fn(int $n): string => 'k = ' . self::m($n), $v));
        if ($kind === 8 || $kind === 9) {
            // k in the middle: p²x² + kx + q², where D = k² − (2pq)².
            [$p, $q] = [self::pick([1, 1, 2, 3]), self::r(1, 6)];
            $M = 2 * $p * $q;
            $eq = self::polyWith([$p * $p, 0, $q * $q], [1 => 'k']);
            if ($kind === 8) {
                $sets = [[$M], [-$M], [-$p * $q, $p * $q], [-2 * $M, 2 * $M], [-$p * $p * $q * $q, $p * $p * $q * $q], [-$p * $p - $q * $q, $p * $p + $q * $q]];
                return self::choices('equal roots, k in the middle', "For which values of k does $eq = 0 have equal roots (a double root)?", $ksol([-$M, $M]), [-$M, $M],
                    array_map(static fn(array $set): array => [$ksol($set), $set], $sets), ['eqk' => $eq, 'want' => '=']);
            }
            $want = self::pick(['>', '≥', '<']);
            [$lo, $hi, $half] = [self::m(-$M), self::m($M), (string)($p * $q)];
            $answer = $want === '<' ? self::between($lo, $hi, true, 'k') : self::outside($lo, $hi, $want === '>', 'k');
            return self::mc('which k, k in the middle, ' . ['>' => 'different real roots', '≥' => 'real roots', '<' => 'no real roots'][$want],
                "For which values of k does $eq = 0 have " . ['>' => 'two different real roots', '≥' => 'real roots (equal or different)', '<' => 'no real roots'][$want] . '?', $answer, [
                    self::between($lo, $hi, true, 'k'), self::between($lo, $hi, false, 'k'), self::outside($lo, $hi, true, 'k'), self::outside($lo, $hi, false, 'k'), "k > $hi", "k < $hi", "k > $lo",
                    self::between("−$half", $half, true, 'k'), self::outside("−$half", $half, true, 'k'),
                ], ['eqk' => $eq, 'want' => $want, 'special' => [-$M, $M]]);
        }
        if ($kind === 10) {
            // k at the end: D = b² − 4ak.
            [$a, $b] = [self::pick([1, 1, 2]), self::nz(-10, 10)];
            $eq = self::polyWith([$a, $b, 0], [2 => 'k']);
            $want = self::pick(['>', '≥', '<']);
            [$t, $neg, $forgot] = [self::frac($b * $b, 4 * $a), self::frac(-$b * $b, 4 * $a), self::frac($b * $b, $a)];
            return self::mc('which k, k last, ' . ['>' => 'different real roots', '≥' => 'real roots', '<' => 'no real roots'][$want],
                "For which values of k does $eq = 0 have " . ['>' => 'two different real roots', '≥' => 'real roots (equal or different)', '<' => 'no real roots'][$want] . '?', ['>' => "k < $t", '≥' => "k ≤ $t", '<' => "k > $t"][$want],
                ["k < $t", "k ≤ $t", "k > $t", "k ≥ $t", "k = $t", "k > $neg", "k < $neg", "k < $forgot", "k > $forgot"], ['eqk' => $eq, 'want' => $want, 'special' => [$b * $b / (4 * $a)]]);
        }
        if ($kind === 11) {
            // k at the front, no real roots: D = b² − 4kc, and which way it goes depends on the sign of c.
            [$b, $c] = [self::nz(-10, 10), self::nz(-6, 6)];
            $eq = self::polyWith([0, $b, $c], [0 => 'k']);
            [$t, $neg, $forgot] = [self::frac($b * $b, 4 * $c), self::frac(-$b * $b, 4 * $c), self::frac($b * $b, $c)];
            return self::mc('which k, k first, no real roots, ' . ($c > 0 ? 'c positive' : 'c negative'), "For which values of k does $eq = 0 have no real roots?", $c > 0 ? "k > $t" : "k < $t",
                ["k < $t", "k > $t", "k ≤ $t", "k ≥ $t", "k > $neg", "k < $neg", "k > $forgot", "k < $forgot"], ['eqk' => $eq, 'want' => '<', 'special' => [$b * $b / (4 * $c)]]);
        }
        $nature = self::pick([0, 1, 2, 2, 3, 3]);
        $left = self::poly(self::quadOfNature($nature));
        return self::fixed('a parabola and the x-axis', "How many points does the graph of y = $left have in common with the x-axis?", ['0', '1', '2', '3', 'infinitely many'], $nature === 3 ? 0 : ($nature === 2 ? 1 : 2),
            ['eq' => [$left, '0'], 'ask' => 'count']);
    }

    // ---- sum and product of the roots -------------------------------------------------------

    /** Wrong equations for choices(): [text, the coefficients with no common factor and a positive first one]. */
    private static function equations(array $list): array {
        return array_map(static fn(array $c): array => [self::equation($c), self::primitive($c)], $list);
    }

    private static function primitive(array $c): array {
        $g = 0;
        foreach ($c as $v) {
            $g = self::gcd($g, $v);
        }
        $g = ($g ?: 1) * ($c[0] < 0 ? -1 : 1);
        return array_map(static fn(int $v): int => intdiv($v, $g), $c);
    }

    private static function equation(array $c): string {
        return self::poly(self::primitive($c)) . ' = 0';
    }

    private static function gen_sum_product(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 2) {
            [$a, $b, $c] = [self::pick([1, 2, 3, 4, 5, 6, -1, -2, -3]), self::r(-9, 9), self::r(-12, 12)];
            $missing = self::r(1, 5);
            if ($missing === 1) {
                $b = 0;
            } elseif ($missing === 2) {
                $c = 0;
            }
            if ($b === 0 && $c === 0) {
                return null;
            }
            [$left, $right, $how] = [self::poly([$a, $b, $c]), '0', ''];
            if ($b !== 0 && $c !== 0 && self::r(1, 3) === 1) {
                [$left, $right, $how] = [self::poly([$a, 0, 0]), self::poly([-$b, -$c]), ', x on both sides'];
            }
            $sum = $kind === 1;
            return self::typed(($sum ? 'sum of the roots' : 'product of the roots') . $how, 'Without solving, find the ' . ($sum ? 'sum' : 'product') . " of the roots of $left = $right.",
                $sum ? -$b / $a : $c / $a, $sum ? self::frac(-$b, $a) : self::frac($c, $a), ['eq' => [$left, $right], 'ask' => $sum ? 'sum' : 'product'], ['/'], 'like −5/3');
        }
        if ($kind === 3) {
            // Roots p/q and r.
            [$q, $p, $r] = [self::pick([2, 3, 4]), self::nz(-5, 5), self::nz(-5, 5)];
            if (self::gcd($p, $q) !== 1) {
                return null;
            }
            return self::choices('equation from rational roots', 'Which equation has the roots ' . self::frac($p, $q) . ' and ' . self::m($r) . '?', self::equation([$q, -($p + $q * $r), $p * $r]), self::primitive([$q, -($p + $q * $r), $p * $r]),
                self::equations([[$q, $p + $q * $r, $p * $r], [$q, -($p + $q * $r), -$p * $r], [$q, $p + $q * $r, -$p * $r], [$p, -($q + $p * $r), $q * $r], [$q, -($p - $q * $r), -$p * $r], [1, -($p + $q * $r), $p * $r], [$q, $p - $q * $r, -$p * $r]]),
                ['roots' => [[$p / $q, 0.0], [(float)$r, 0.0]]]);
        }
        if ($kind === 4) {
            // Roots h ± s√d.
            [$h, $s, $d] = [self::nz(-6, 6), self::pick([1, 1, 1, 2]), self::pick([2, 3, 5, 6, 7])];
            $n = $s * $s * $d;
            return self::choices('equation from irrational conjugates', 'Which equation has the roots ' . self::pieces($h, $s, $d)[0] . '?', self::equation([1, -2 * $h, $h * $h - $n]), [1, -2 * $h, $h * $h - $n],
                self::equations([[1, 2 * $h, $h * $h - $n], [1, -2 * $h, $h * $h + $n], [1, 2 * $h, $h * $h + $n], [1, -2 * $h, $n - $h * $h], [1, -$h, $h * $h - $n], [1, -2 * $h, -$n], [1, -2 * $h, $h * $h - $s * $d]]),
                ['roots' => [[$h + sqrt($n), 0.0], [$h - sqrt($n), 0.0]]]);
        }
        if ($kind === 5) {
            // Roots h ± ki.
            [$h, $k] = [self::nz(-6, 6), self::r(1, 5)];
            return self::choices('equation from complex conjugates', 'Which equation has the roots ' . self::pieces($h, $k, -1)[0] . '?', self::equation([1, -2 * $h, $h * $h + $k * $k]), [1, -2 * $h, $h * $h + $k * $k],
                self::equations([[1, 2 * $h, $h * $h + $k * $k], [1, -2 * $h, $h * $h - $k * $k], [1, 2 * $h, $h * $h - $k * $k], [1, -2 * $h, $k * $k], [1, -$h, $h * $h + $k * $k], [1, -2 * $h, -$h * $h - $k * $k], [1, -2 * $h, $h * $h + $k]]),
                ['roots' => [[(float)$h, (float)$k], [(float)$h, (float)-$k]]]);
        }
        if ($kind === 6 || $kind === 7) {
            // One root given: the other root, or k. (x − r1)(ax − t).
            [$a, $r1, $t] = [self::pick([1, 1, 2, 3]), self::nz(-6, 6), self::nz(-9, 9)];
            if ($t === $a * $r1 || self::gcd($t, $a) !== 1 && $a > 1 && self::r(1, 2) === 1) {
                return null;
            }
            $coefs = [$a, -($t + $a * $r1), $t * $r1];
            $at = self::pick([1, 2]);
            if ($coefs[1] === 0) {
                return null;
            }
            $eq = self::polyWith($coefs, [$at => 'k']);
            $start = "One root of $eq = 0 is " . self::m($r1) . '. ';
            $given = ['eqk' => $eq, 'root' => $r1];
            if ($kind === 6) {
                return self::typed('the other root, ' . ($at === 1 ? 'k in the middle' : 'k last'), $start . 'What is the other root?', $t / $a, self::frac($t, $a), $given + ['ask' => 'other'], ['/'], 'like −3/2');
            }
            return self::whole('k from one root, ' . ($at === 1 ? 'k in the middle' : 'k last'), $start . 'What is k?', $coefs[$at], $given + ['ask' => 'k']);
        }
        if ($kind <= 10) {
            [$a, $b, $c] = [self::pick([1, 1, 1, 2, 3]), self::nz(-8, 8), self::nz(-8, 8)];
            $what = self::pick(['r₁² + r₂²', '1/r₁ + 1/r₂', '(r₁ − r₂)²', 'r₁²r₂ + r₁r₂²', 'r₁³ + r₂³', '(r₁ + 1)(r₂ + 1)']);
            [$num, $den] = [
                'r₁² + r₂²' => [$b * $b - 2 * $a * $c, $a * $a],
                '1/r₁ + 1/r₂' => [-$b, $c],
                '(r₁ − r₂)²' => [$b * $b - 4 * $a * $c, $a * $a],
                'r₁²r₂ + r₁r₂²' => [-$b * $c, $a * $a],
                'r₁³ + r₂³' => [-$b * $b * $b + 3 * $a * $b * $c, $a * $a * $a],
                '(r₁ + 1)(r₂ + 1)' => [$c - $b + $a, $a],
            ][$what];
            $left = self::poly([$a, $b, $c]);
            return self::typed("symmetric: $what", "The roots of $left = 0 are r₁ and r₂. Without solving, find $what.", $num / $den, self::frac($num, $den), ['eq' => [$left, '0'], 'sym' => $what], ['/'], 'like −7/4');
        }
        // From the sum and the product.
        [$q, $sn, $pn] = [self::pick([1, 2, 3]), self::nz(-9, 9), self::nz(-9, 9)];
        if (self::gcd(self::gcd($sn, $pn), $q) !== 1 || abs($sn) === abs($pn)) {
            return null;
        }
        return self::choices('equation from the sum and the product', 'The roots of a quadratic equation have sum ' . self::frac($sn, $q) . ' and product ' . self::frac($pn, $q) . '. Which equation could it be?',
            self::equation([$q, -$sn, $pn]), self::primitive([$q, -$sn, $pn]), self::equations([[$q, $sn, $pn], [$q, -$sn, -$pn], [$q, $sn, -$pn], [$q, -$pn, $sn], [$q, $pn, $sn], [$q, $pn, -$sn], [$pn, -$sn, $q]]),
            ['sum' => $sn / $q, 'product' => $pn / $q]);
    }

    // ---- parabolas ------------------------------------------------------------------------------

    /** "x = 1 and x = 5", "x = 3", "none": where a graph meets the x-axis. @param int[] $values */
    private static function crossings(array $values): string {
        $values = array_values(array_unique($values));
        sort($values);
        return $values === [] ? 'none' : implode(' and ', array_map(static fn(int $v): string => 'x = ' . self::m($v), $values));
    }

    private static function gen_parabolas(): ?array {
        $kind = self::r(1, 13);
        [$a, $h, $k] = [self::pick([1, 1, 2, -1, -2, 3, -3]), self::r(-5, 5), self::r(-9, 9)];
        $c = $a * $h * $h + $k;
        $standard = self::poly([$a, -2 * $a * $h, $c]);
        $vertexForm = self::vf($a, $h, 1, $k, 1);
        $points = static fn(array $list): array => array_map(static fn(array $p): array => [self::pt($p[0], $p[1]), $p], $list);
        if ($kind === 1) {
            if ($h === 0) {
                return null;
            }
            return self::choices('vertex from standard form', "Find the vertex of the parabola y = $standard.", self::pt($h, $k), [$h, $k],
                $points([[-$h, $k], [$h, $c], [-$h, $c], [$h, -$k], [-$h, -$k], [2 * $h, $k], [-2 * $a * $h, $c]]), ['f' => $standard]);
        }
        if ($kind === 2) {
            if ($h === 0 || $k === 0) {
                return null;
            }
            return self::choices('vertex from vertex form', "Find the vertex of the parabola y = $vertexForm.", self::pt($h, $k), [$h, $k],
                $points([[-$h, $k], [$h, -$k], [-$h, -$k], [$k, $h], [$k, -$h], [$a * $h, $k], [-$h, $a * $k]]), ['f' => $vertexForm]);
        }
        if ($kind === 3) {
            [$p, $q] = self::distinct(2, -8, 8);
            $f = self::factored([$p, $q], $a);
            return self::typed('axis of symmetry from factored form', "The axis of symmetry of the parabola y = $f is the line x = c. What is c?", ($p + $q) / 2, self::frac($p + $q, 2), ['f' => $f, 'ask' => 'axis'], ['/'], 'like −3/2');
        }
        if ($kind === 4) {
            [$a2, $b2, $c2] = [self::pick([1, 2, 3, -1, -2, 4]), self::nz(-12, 12), self::r(-9, 9)];
            $f = self::poly([$a2, $b2, $c2]);
            return self::typed('axis of symmetry from standard form', "The axis of symmetry of the parabola y = $f is the line x = c. What is c?", -$b2 / (2 * $a2), self::frac(-$b2, 2 * $a2), ['f' => $f, 'ask' => 'axis'], ['/'], 'like −3/2');
        }
        if ($kind === 5) {
            if (self::r(1, 2) === 1) {
                if ($h === 0) {
                    return null;
                }
                return self::whole('y-intercept from vertex form', "What is the y-intercept of the parabola y = $vertexForm? (Give the y-value.)", $c, ['f' => $vertexForm, 'ask' => 'y-intercept']);
            }
            [$p, $q] = self::distinct(2, -7, 7, true);
            $f = self::factored([$p, $q], $a);
            return self::whole('y-intercept from factored form', "What is the y-intercept of the parabola y = $f? (Give the y-value.)", $a * $p * $q, ['f' => $f, 'ask' => 'y-intercept']);
        }
        if ($kind === 6) {
            // y = a(x − h)² ∓ am²: crosses at h ± m, or not at all.
            $m = self::r(1, 4);
            $crosses = self::r(1, 4) > 1;
            $f = self::vf($a, $h, 1, $crosses ? -$a * $m * $m : $a * $m * $m, 1);
            $sets = static fn(array $list): array => array_map(static function (array $set): array {
                $set = array_values(array_unique($set));
                sort($set);
                return [self::crossings($set), $set];
            }, $list);
            if ($h === 0) {
                return null;
            }
            return self::choices('x-intercepts from vertex form, ' . ($crosses ? 'two' : 'none'), "Where does the parabola y = $f cross the x-axis?", $crosses ? self::crossings([$h - $m, $h + $m]) : 'none', $crosses ? [$h - $m, $h + $m] : [],
                $sets([[$h - $m, $h + $m], [-$h - $m, -$h + $m], [$h - $m * $m, $h + $m * $m], [$h], [], [-$m, $m], [-$h], [$h - $a * $m * $m, $h + $a * $m * $m]]), ['f' => $f, 'ask' => 'crossings']);
        }
        if ($kind === 7) {
            $f = self::pick([$standard, $vertexForm]);
            [$tk, $th, $tc] = [self::m($k), self::m($h), self::m($c)];
            return self::mc('range, opens ' . ($a > 0 ? 'up' : 'down'), "What is the range of y = $f?", $a > 0 ? "y ≥ $tk" : "y ≤ $tk",
                ["y ≥ $tk", "y ≤ $tk", "y ≥ $th", "y ≤ $th", "y ≥ $tc", "y ≤ $tc", 'all real numbers', 'y ≥ ' . self::m(-$k), 'y ≤ ' . self::m(-$k)], ['f' => $f, 'ask' => 'range']);
        }
        if ($kind === 8) {
            if ($h === 0) {
                return null;
            }
            $say = static fn(bool $max, int $v): array => ['a ' . ($max ? 'maximum' : 'minimum') . ' value of ' . self::m($v), [$max, $v]];
            return self::choices('maximum or minimum, and its value', "The function y = $standard has:", $say($a < 0, $k)[0], [$a < 0, $k],
                [$say($a > 0, $k), $say(true, $c), $say(false, $c), $say(true, $h), $say(false, $h), $say(true, -$k), $say(false, -$k)], ['f' => $standard, 'ask' => 'extreme']);
        }
        if ($kind === 9) {
            // From the vertex and one more point.
            $dx = self::pick([1, 2, 3, -1, -2]);
            [$x0, $y0] = [$h + $dx, $k + $a * $dx * $dx];
            if ($h === 0 || $k === 0) {
                return null;
            }
            $y = static fn(int $a, int $h, int $k): array => ['y = ' . self::vf($a, $h, 1, $k, 1), [$a, $h, $k]];
            $wrong = [$y($a === 1 ? 2 : 1, $h, $k), $y($a, -$h, $k), $y(-$a, $h, $k), $y($a, $k, $h), $y($a, $h, -$k), $y($a, -$h, -$k), $y($a * $dx, $h, $k), $y($a * $dx * $dx, $h, $k)];
            return self::choices('equation from the vertex and a point', 'A parabola has vertex ' . self::pt($h, $k) . ' and passes through ' . self::pt($x0, $y0) . '. Which is its equation?', $y($a, $h, $k)[0], [$a, $h, $k],
                array_values(array_filter($wrong, static fn(array $w): bool => $w[1][0] !== 0)), ['vertex' => [$h, $k], 'point' => [$x0, $y0]]);
        }
        if ($kind === 10) {
            // From the x-intercepts and the y-intercept.
            [$p, $q] = self::distinct(2, -6, 6, true);
            if ($p === -$q) {
                return null;
            }
            $y0 = $a * $p * $q;
            $y = static fn(array $roots, int $lead): array => ['y = ' . self::factored($roots, $lead), [$lead, min($roots), max($roots)]];
            return self::choices('equation from the intercepts', 'A parabola crosses the x-axis at ' . self::m(min($p, $q)) . ' and ' . self::m(max($p, $q)) . ', and crosses the y-axis at ' . self::m($y0) . '. Which is its equation?',
                $y([$p, $q], $a)[0], [$a, min($p, $q), max($p, $q)], [$y([-$p, -$q], $a), $y([$p, $q], $a === 1 ? 2 : 1), $y([$p, $q], -$a), $y([$p, $q], $y0), $y([-$p, -$q], -$a), $y([$p, $q], 2 * $a), $y([-$p, -$q], $y0)],
                ['zeros' => [$p, $q], 'point' => [0, $y0]]);
        }
        $up = self::r(1, 2) === 1;
        $opens = $up ? 'upward' : 'downward';
        if ($kind === 11 || $kind === 12) {
            // Solving by graphing: a described graph.
            $rel = self::pick(['= 0', '< 0', '> 0', '≤ 0', '≥ 0']);
            $shape = self::pick(['two', 'two', 'two', 'touches', 'none']);
            $below = ($rel === '< 0' || $rel === '≤ 0') === $up;             // asking where a parabola that opens UP is below the axis
            $strict = $rel === '< 0' || $rel === '> 0';
            if ($shape === 'two') {
                [$p, $q] = self::distinct(2, -8, 8);
                [$p, $q] = [min($p, $q), max($p, $q)];
                [$tp, $tq] = [self::m($p), self::m($q)];
                $answer = $rel === '= 0' ? "x = $tp or x = $tq" : ($below ? self::between($tp, $tq, $strict) : self::outside($tp, $tq, $strict));
                return self::mc("solve by graphing, two crossings, $rel", "The graph of y = f(x) is a parabola that opens $opens and crosses the x-axis at x = $tp and x = $tq. Solve: f(x) $rel", $answer,
                    [self::between($tp, $tq), self::between($tp, $tq, false), self::outside($tp, $tq), self::outside($tp, $tq, false), "x = $tp or x = $tq", "x < $tp", "x > $tq", 'all real numbers', 'no solution'],
                    ['graph' => [$up ? 1 : -1, 'two', $p, $q], 'rel' => $rel]);
            }
            if ($shape === 'touches') {
                $t = self::m($h);
                $answer = $rel === '= 0' ? "x = $t" : ($below ? ($strict ? 'no solution' : "x = $t") : ($strict ? "x ≠ $t" : 'all real numbers'));
                return self::mc("solve by graphing, touches the axis, $rel", "The graph of y = f(x) is a parabola that opens $opens and touches the x-axis at its vertex, where x = $t, and nowhere else. Solve: f(x) $rel", $answer,
                    ['no solution', "x = $t", "x ≠ $t", 'all real numbers', "x < $t", "x > $t", "x ≤ $t", "x ≥ $t"], ['graph' => [$up ? 1 : -1, 'touches', $h], 'rel' => $rel]);
            }
            $t = self::m($h);
            $answer = $rel === '= 0' || $below ? 'no solution' : 'all real numbers';
            return self::mc("solve by graphing, never meets the axis, $rel", "The graph of y = f(x) is a parabola that opens $opens, has its vertex where x = $t, and never meets the x-axis. Solve: f(x) $rel", $answer,
                ['no solution', 'all real numbers', "x = $t", "x ≠ $t", "x > $t", "x < $t", "x ≥ $t", "x ≤ $t"], ['graph' => [$up ? 1 : -1, 'none', $h], 'rel' => $rel]);
        }
        // The roots of an equation are the x-intercepts of a graph.
        [$p, $q] = self::distinct(2, -7, 7, true);
        if ($p === -$q) {
            return null;
        }
        $coefs = self::fromRoots([$p, $q]);
        [$left, $right] = [self::poly([1, $coefs[1], 0]), self::m(-$coefs[2])];
        return self::choices('the roots are the x-intercepts', 'The graph of y = ' . self::poly($coefs) . ' crosses the x-axis at ' . self::pt(min($p, $q), 0) . ' and ' . self::pt(max($p, $q), 0) . ". What are the solutions of $left = $right?",
            self::ints([$p, $q]), (static function (array $v): array { sort($v); return $v; })([$p, $q]),
            array_map(static function (array $set): array {
                $set = array_values(array_unique($set));
                sort($set);
                return [self::ints($set), $set];
            }, [[-$p, -$q], [0, $p + $q], [$p], [$q], [-$p, $q], [$p, -$q], [0, -$coefs[2]]]), ['eq' => [$left, $right], 'c' => $coefs]);
    }

    // ---- maximum and minimum ------------------------------------------------------------------------

    private static function gen_maxmin(): ?array {
        $kind = self::r(1, 15);
        if ($kind === 1) {
            $L = 4 * self::r(5, 30);
            return self::whole('fence against a wall: the area', "A farmer has $L feet of fence to make a rectangular pen against a long barn wall, so only three sides need fence. What is the largest area the pen can have, in square feet?",
                intdiv($L * $L, 8), ['wall' => $L, 'ask' => 'area']);
        }
        if ($kind === 2) {
            $L = 12 * self::r(2, 10);
            $by = static fn(int $out, int $along): string => "$out feet out from the wall, $along feet along it";
            return self::mc('fence against a wall: the dimensions', "A farmer has $L feet of fence to make a rectangular pen against a long barn wall, so only three sides need fence. Which pen has the largest area?",
                $by(intdiv($L, 4), intdiv($L, 2)), [$by(intdiv($L, 3), intdiv($L, 3)), $by(intdiv($L, 4), intdiv($L, 4)), $by(intdiv($L, 2), intdiv($L, 4)), $by(intdiv($L, 6), 2 * intdiv($L, 3)), $by(intdiv($L, 3), intdiv($L, 6)),
                 $by(intdiv($L, 12) * 5, intdiv($L, 6))], ['wall' => $L, 'ask' => 'dimensions']);
        }
        if ($kind === 3) {
            $L = 4 * self::r(3, 25);
            return self::whole('fence all the way round', "What is the largest area, in square feet, of a rectangle whose perimeter is $L feet?", intdiv($L, 4) ** 2, ['perimeter' => $L]);
        }
        if ($kind === 4) {
            $L = 12 * self::r(2, 10);
            return self::whole('a pen in two parts', "A farmer uses $L feet of fence for a rectangular pen and for one more fence across the middle, parallel to two of the sides, which splits it into two parts. What is the largest total area, in square feet?",
                intdiv($L * $L, 24), ['split' => $L]);
        }
        if ($kind === 5) {
            $S = self::r(5, 40);
            return self::typed('largest product, fixed sum', "Two numbers add up to $S. What is the largest that their product can be?", $S * $S / 4, self::frac($S * $S, 4), ['sum' => $S, 'weights' => [1, 1]], ['/'], 'like 81/4');
        }
        if ($kind === 6) {
            $S = 4 * self::r(2, 12);
            return self::whole('largest product, one number counted twice', "One number plus twice another number is $S. What is the largest that the product of the two numbers can be?", intdiv($S * $S, 8), ['sum' => $S, 'weights' => [1, 2]]);
        }
        if ($kind === 7) {
            $S = 2 * self::r(2, 15);
            return self::whole('smallest sum of squares', "Two numbers add up to $S. What is the smallest that the sum of their squares can be?", intdiv($S * $S, 2), ['squares' => $S]);
        }
        if ($kind === 8) {
            $D = 2 * self::r(2, 12);
            return self::whole('smallest product, fixed difference', "Two numbers differ by $D. What is the smallest that their product can be?", -intdiv($D * $D, 4), ['difference' => $D]);
        }
        if ($kind === 9 || $kind === 10) {
            // n·m sold at P; each 1 off sells m more: revenue m(P − x)(n + x), greatest at x = (P − n)/2.
            [$n, $m] = [self::r(5, 30), self::pick([2, 3, 4, 5, 10])];
            $P = $n + 2 * self::r(1, 8);
            $N = $n * $m;
            $thing = self::pick(['T-shirts', 'mugs', 'posters', 'caps']);
            $start = "A shop sells $N $thing a week at $P dollars each. For every dollar it takes off the price, it sells $m more a week. ";
            $best = intdiv($P + $n, 2);
            return $kind === 9
                ? self::whole('revenue: the best price', $start . 'What price, in dollars, brings in the most money in a week?', $best, ['revenue' => [$N, $P, $m], 'ask' => 'price'])
                : self::whole('revenue: the most money', $start . 'What is the most money, in dollars, that it can take in a week?', $m * $best * $best, ['revenue' => [$N, $P, $m], 'ask' => 'money']);
        }
        if ($kind === 11 || $kind === 12) {
            [$m, $h0] = [self::r(1, 10), self::pick([0, 5, 6, 20, 32, 48, 80, 100])];
            $f = self::poly([-16, 16 * $m, $h0], 't');
            $start = "A ball is thrown straight up. After t seconds its height in feet is h = $f. ";
            return $kind === 11
                ? self::typed('projectile: when it is highest', $start . 'After how many seconds is it highest?', $m / 2, self::frac($m, 2), ['height' => $f, 'ask' => 'when'], ['/'], 'like 5/2')
                : self::whole('projectile: how high', $start . 'What is its greatest height, in feet?', $h0 + 4 * $m * $m, ['height' => $f, 'ask' => 'height']);
        }
        if ($kind === 13) {
            // −16(t − n/2)(t + j/4): lands at n/2.
            [$n, $j] = [self::r(1, 12), self::pick([0, 0, 1, 2, 4, 8])];
            $v = 8 * $n - 4 * $j;
            if ($v <= 0) {
                return null;
            }
            $f = self::poly([-16, $v, 2 * $j * $n], 't');
            return self::typed('projectile: when it lands' . ($j === 0 ? ', from the ground' : ''), "A ball is thrown straight up. After t seconds its height in feet is h = $f. After how many seconds does it hit the ground?", $n / 2, self::frac($n, 2),
                ['height' => $f, 'ask' => 'lands'], ['/'], 'like 5/2');
        }
        // The least or greatest value of a quadratic expression, and where.
        $a = self::pick([1, 1, -1, 2, -2, 3]);
        $b = ['1' => 1, '2' => 2, '3' => 6][(string)abs($a)] * self::nz(-6, 6);
        $c = self::r(-9, 20);
        $f = self::poly([$a, $b, $c]);
        $word = $a > 0 ? 'least' : 'greatest';
        return $kind === 14
            ? self::typed("the $word value of an expression", "What is the $word value of $f?", (4 * $a * $c - $b * $b) / (4 * $a), self::frac(4 * $a * $c - $b * $b, 4 * $a), ['f' => $f, 'ask' => 'value'], ['/'], 'like −7/4')
            : self::typed("where an expression is $word", "For what value of x is $f $word?", -$b / (2 * $a), self::frac(-$b, 2 * $a), ['f' => $f, 'ask' => 'where'], ['/'], 'like −3/2');
    }

    // ---- equations in quadratic form -------------------------------------------------------------------

    private static function gen_quad_form(): ?array {
        $kind = self::r(1, 13);
        $sets = static fn(array $list, string $none = 'no solution'): array => array_map(static fn(array $set): string => self::ints($set, $none), $list);
        if ($kind === 1) {
            [$p, $q] = self::distinct(2, 1, 6);
            [$p, $q] = [min($p, $q), max($p, $q)];
            $coefs = [1, 0, -($p * $p + $q * $q), 0, $p * $p * $q * $q];
            return self::mc('x⁴ and x², four real roots', 'Solve: ' . self::poly($coefs) . ' = 0', self::xs(["±$p", "±$q"]),
                [self::ints([$p * $p, $q * $q]), self::ints([$p, $q]), self::xs(['±' . $p * $p, '±' . $q * $q]), self::xs(["±$p"]), self::xs(["±$q"]), self::xs(['±' . $p * $q]), self::ints([-$p * $p, -$q * $q])],
                ['eq' => [self::poly($coefs), '0'], 'c' => $coefs]);
        }
        if ($kind === 2 || $kind === 3) {
            // (x² − p²)(x² + m): only one factor has real roots.
            [$p, $m] = [self::r(1, 5), self::r(1, 9)];
            $coefs = [1, 0, $m - $p * $p, 0, -$p * $p * $m];
            if ($m === $p * $p) {
                return null;
            }
            $left = self::poly($coefs);
            $other = self::pieces(0, 1, $m)[0];                 // what x² = +m would give
            $complex = self::pieces(0, 1, -$m)[0];
            if ($kind === 2) {
                return self::mc('x⁴ and x², one factor has no real roots', "Find all REAL solutions: $left = 0", self::xs(["±$p"]),
                    [self::xs(["±$p", $other]), self::ints([$p]), self::ints([$p * $p]), 'no real solutions', self::xs(['±' . $p * $p]), self::xs([$other]), self::ints([$p * $p, -$m]), self::xs([self::pieces(0, 1, $p * $p + $m)[0]])],
                    ['eq' => [$left, '0'], 'c' => $coefs, 'real' => true]);
            }
            return self::mc('x⁴ and x², real and complex roots', "Find all solutions, real and complex: $left = 0", self::xs(["±$p", $complex]),
                [self::xs(["±$p"]), self::xs(["±$p", $other]), self::xs([self::pieces(0, 1, -$p * $p)[0], $other]), self::ints([$p * $p, -$m]), self::xs([self::pieces(0, 1, -$p * $p)[0], $complex]), self::xs([$complex]),
                 self::xs(["±$p", self::pieces(0, $m, -1)[0]])], ['eq' => [$left, '0'], 'c' => $coefs]);
        }
        if ($kind === 4) {
            // How many real solutions: x² = u1 or x² = u2.
            [$u1, $u2] = self::distinct(2, -9, 9);
            $coefs = [1, 0, -($u1 + $u2), 0, $u1 * $u2];
            $count = array_sum(array_map(static fn(int $u): int => $u > 0 ? 2 : ($u === 0 ? 1 : 0), [$u1, $u2]));
            return self::fixed("how many real solutions: $count", 'How many different real solutions does ' . self::poly($coefs) . ' = 0 have?', ['0', '1', '2', '3', '4'], $count, ['eq' => [self::poly($coefs), '0'], 'count' => true]);
        }
        if ($kind === 5 || $kind === 6) {
            // x and √x: (√x − u1)(√x − u2), where a negative u gives nothing.
            [$p, $q] = self::distinct(2, 1, 9);
            [$u1, $u2] = $kind === 5 ? [$p, $q] : self::pick([[$p, -$q], [$p, -$q], [-$p, -$q]]);
            if ($u1 + $u2 === 0) {
                return null;
            }
            $left = self::inForm(1, 'x', -($u1 + $u2), '√x', $u1 * $u2);
            $good = array_map(static fn(int $u): int => $u * $u, array_values(array_filter([$u1, $u2], static fn(int $u): bool => $u >= 0)));
            return self::mc('x and √x, ' . count($good) . ' of 2 values of √x work', "Solve: $left = 0", self::ints($good),
                $sets([[$p * $p, $q * $q], [$p * $p], [$q * $q], [], [$p, $q], [$u1, $u2], [$p * $p, -$q * $q], [-$p * $p, -$q * $q]]), ['eq' => [$left, '0'], 'grid' => 'whole']);
        }
        if ($kind === 7) {
            // x^(2/3) and x^(1/3): a cube root can be negative.
            [$u1, $u2] = self::distinct(2, -4, 4, true);
            if ($u1 + $u2 === 0) {
                return null;
            }
            $left = self::inForm(1, 'x^(2/3)', -($u1 + $u2), 'x^(1/3)', $u1 * $u2);
            $cube = static fn(int $u): int => $u * $u * $u;
            return self::mc('x^(2/3) and x^(1/3)', "Solve: $left = 0", self::ints([$cube($u1), $cube($u2)]),
                $sets([[$u1, $u2], array_map($cube, array_filter([$u1, $u2], static fn(int $u): bool => $u > 0)), [abs($cube($u1)), abs($cube($u2))], [$u1 * $u1, $u2 * $u2], [-$cube($u1), -$cube($u2)], [$cube($u1)], [$cube($u2)], [-$u1, -$u2]]),
                ['eq' => [$left, '0'], 'grid' => 'whole']);
        }
        if ($kind === 8 || $kind === 9) {
            // (x² + bx)² − (u1 + u2)(x² + bx) + u1u2: x² + bx = u1 has the roots r and −b − r.
            [$b, $r, $s] = [self::nz(-4, 4), self::r(-5, 5), self::r(-5, 5)];
            $u1 = $r * ($b + $r);
            $u2 = $kind === 8 ? $s * ($b + $s) : -self::r(intdiv($b * $b, 4) + 1, intdiv($b * $b, 4) + 6);
            if ($u1 === $u2 || $u1 + $u2 === 0 || $u1 * $u2 === 0) {
                return null;
            }
            $inner = '(' . self::poly([1, $b, 0]) . ')';
            $left = self::inForm(1, $inner . '²', -($u1 + $u2), $inner, $u1 * $u2);
            $first = [$r, -$b - $r];
            $second = [$s, -$b - $s];
            if ($kind === 8) {
                return self::mc('a bracket squared, both values give roots', "Find all real solutions: $left = 0", self::ints([...$first, ...$second]),
                    $sets([[$u1, $u2], $first, $second, array_map(static fn(int $v): int => -$v, [...$first, ...$second]), [$r, $s], [-$r, $b + $r], [$u1], [...$first, $u2]]), ['eq' => [$left, '0'], 'grid' => 'whole']);
            }
            return self::mc('a bracket squared, one value gives no real roots', "Find all real solutions: $left = 0", self::ints($first),
                $sets([[$u1, $u2], [-$r, $b + $r], [$r], [-$b - $r], [], [$u1], [...$first, $u2], [...$first, -$u2]], 'no real solutions'), ['eq' => [$left, '0'], 'grid' => 'whole']);
        }
        if ($kind === 10) {
            // x⁻² and x⁻¹.
            [$u1, $u2] = self::distinct(2, -5, 5, true);
            if ($u1 + $u2 === 0) {
                return null;
            }
            $left = self::inForm(1, 'x⁻²', -($u1 + $u2), 'x⁻¹', $u1 * $u2);
            return self::mc('x⁻² and x⁻¹', "Solve: $left = 0", self::fracs([[1, $u1], [1, $u2]]),
                [self::ints([$u1, $u2]), self::fracs([[-1, $u1], [-1, $u2]]), self::fracs([[1, $u1]]), self::fracs([[1, $u2]]), self::fracs([[1, $u1 * $u1], [1, $u2 * $u2]]), self::ints([-$u1, -$u2]), self::fracs([[1, $u1], [-1, $u2]])],
                ['eq' => [$left, '0'], 'grid' => 'fractions']);
        }
        if ($kind === 11) {
            // x⁶ and x³.
            [$p, $q] = self::distinct(2, -3, 3, true);
            if ($p === -$q) {
                return null;
            }
            [$P, $Q] = [$p ** 3, $q ** 3];
            $coefs = [1, 0, 0, -($P + $Q), 0, 0, $P * $Q];
            return self::mc('x⁶ and x³', 'Find all real solutions: ' . self::poly($coefs) . ' = 0', self::ints([$p, $q]),
                [self::ints([$P, $Q]), self::ints([-$p, -$q]), self::xs(['±' . min(abs($p), abs($q)), '±' . max(abs($p), abs($q))]), self::ints([$p]), self::ints([$q]), self::ints([abs($p), abs($q)]), self::ints([-$P, -$Q])],
                ['eq' => [self::poly($coefs), '0'], 'c' => $coefs, 'real' => true]);
        }
        // Which substitution makes it quadratic.
        $b = self::nz(-4, 4);
        $inner = self::poly([1, $b, 0]);
        [$t1, $t2, $right] = self::pick([
            ['x⁴', 'x²', 'u = x²'], ['x⁶', 'x³', 'u = x³'], ['x', '√x', 'u = √x'], ['x^(2/3)', 'x^(1/3)', 'u = x^(1/3)'], ['x⁻²', 'x⁻¹', 'u = x⁻¹'], ['√x', 'x^(1/4)', 'u = x^(1/4)'], ['x⁸', 'x⁴', 'u = x⁴'],
            ["($inner)²", "($inner)", "u = $inner"],
        ]);
        $left = self::inForm(self::pick([1, 1, 2, 3]), $t1, self::nz(-9, 9), $t2, self::nz(-9, 9));
        return self::mcFirst('which substitution', "Which substitution turns this into a quadratic equation in u?\n$left = 0", $right, ["u = $t1"],
            ['u = x²', 'u = x³', 'u = √x', 'u = x^(1/3)', 'u = x⁻¹', 'u = x^(1/4)', 'u = x⁴', 'u = x⁶', 'u = x^(2/3)', 'u = x⁸'], ['form' => $left]);
    }

    // ---- long division and synthetic division ------------------------------------------------------------

    /** $p divided by the monic $d: [quotient, remainder], each a list of coefficients. */
    private static function divide(array $p, array $d): array {
        $q = [];
        $steps = count($p) - count($d) + 1;
        for ($i = 0; $i < $steps; $i++) {
            $f = $p[$i];
            $q[] = $f;
            foreach ($d as $j => $v) {
                $p[$i + $j] -= $f * $v;
            }
        }
        $r = array_slice($p, $steps);
        while (count($r) > 1 && $r[0] === 0) {
            array_shift($r);
        }
        return [$q, $r];
    }

    private static function gen_poly_division(): ?array {
        $kind = self::r(1, 12);
        $flipLast = static function (array $q): array {
            $q[count($q) - 1] = -$q[count($q) - 1];
            return $q;
        };
        $flipMiddle = static function (array $q): array {
            $q[1] = -$q[1];
            return $q;
        };
        if ($kind === 1) {
            // A cubic by x − c.
            [$q, $c, $R] = [[self::pick([1, 1, 2]), self::nz(-5, 5), self::nz(-6, 6)], self::nz(-4, 4), self::pick([0, self::nz(-6, 6), self::nz(-6, 6)])];
            $p = self::pmul($q, [1, -$c]);
            $p[3] += $R;
            $other = self::syn($p, -$c);
            [$P, $D] = [self::poly($p), self::poly([1, -$c])];
            return self::mc('a cubic by x − c', "Divide ($P) by ($D). What are the quotient and the remainder?", self::qrem($q, [$R]), [
                self::qrem(array_slice($other, 0, 3), [$other[3]]), self::qrem($q, [-$R]), self::qrem(array_slice($p, 0, 3), [$p[3]]), self::qrem($flipLast($q), [$R]), self::qrem($flipMiddle($q), [$R]), self::qrem($flipLast($q), [-$R]),
                self::qrem($q, [$R + $c]),
            ], ['P' => $P, 'D' => $D]);
        }
        if ($kind === 2) {
            // A missing term: the 0 that holds its place.
            $p = self::pick([[self::pick([1, 2]), 0, self::nz(-9, 9), self::nz(-9, 9)], [self::pick([1, 2]), self::nz(-5, 5), 0, self::nz(-9, 9)], [1, 0, 0, self::nz(-9, 9)], [1, 0, self::nz(-6, 6), 0, self::nz(-9, 9)]]);
            $c = self::nz(-3, 3);
            $row = self::syn($p, $c);
            $short = self::syn(array_values(array_filter($p, static fn(int $v): bool => $v !== 0)), $c);
            $other = self::syn($p, -$c);
            $n = count($p) - 1;
            $text = static fn(array $r): string => self::qrem(array_slice($r, 0, count($r) - 1), [$r[count($r) - 1]]);
            [$P, $D] = [self::poly($p), self::poly([1, -$c])];
            return self::mc('a missing term', "Divide ($P) by ($D). What are the quotient and the remainder?", $text($row), [
                $text($short), $text($other), self::qrem(array_slice($row, 0, $n), [-$row[$n]]), self::qrem($flipLast(array_slice($row, 0, $n)), [$row[$n]]), self::qrem([...array_slice($row, 0, $n), 0], [$row[$n]]),
                self::qrem($flipMiddle(array_slice($row, 0, $n)), [$row[$n]]), self::qrem(array_slice($row, 0, $n), [$row[$n] + $c]),
            ], ['P' => $P, 'D' => $D]);
        }
        if ($kind === 3) {
            $p = self::pick([[self::pick([1, 2, 3]), self::r(-5, 5), self::r(-6, 6), self::r(-9, 9)], [1, self::r(-3, 3), self::r(-4, 4), self::r(-5, 5), self::r(-9, 9)]]);
            $c = count($p) === 5 ? self::nz(-2, 2) : self::nz(-3, 3);
            $row = self::syn($p, $c);
            [$P, $D] = [self::poly($p), self::poly([1, -$c])];
            return self::whole('the remainder, by synthetic division', "Use synthetic division: what is the remainder when $P is divided by $D?", $row[count($row) - 1], ['P' => $P, 'D' => $D, 'ask' => 'remainder']);
        }
        if ($kind === 4 || $kind === 5) {
            // By a quadratic.
            $d = [1, self::r(-3, 3), self::nz(-4, 4)];
            $q = self::r(1, 2) === 1 ? [self::pick([1, 2]), self::nz(-4, 4)] : [1, self::nz(-3, 3), self::nz(-4, 4)];
            $r = [self::r(-5, 5), self::r(-6, 6)];
            $p = self::padd(self::pmul($d, $q), $r);
            [$q2, $r2] = self::divide($p, [1, -$d[1], $d[2]]);
            [$P, $D] = [self::poly($p), self::poly($d)];
            $neg = [-$r[0], -$r[1]];
            return self::mc('by a quadratic, quotient of degree ' . (count($q) - 1), "Divide ($P) by ($D). What are the quotient and the remainder?", self::qrem($q, $r), [
                self::qrem($q, $neg), self::qrem($flipLast($q), $r), self::qrem($q, [$r[1], $r[0]]), self::qrem($flipLast($q), $neg), self::qrem($q, [$r[0], -$r[1]]), self::qrem($q2, $r2), self::qrem($q, [-$r[0], $r[1]]),
                self::qrem($flipMiddle($q), $r),
            ], ['P' => $P, 'D' => $D]);
        }
        if ($kind === 6) {
            // By ax + b: synthetic division with −b/a leaves a quotient a times too big.
            [$a, $b] = [self::pick([2, 3]), self::nz(-5, 5)];
            if (self::gcd($a, $b) !== 1) {
                return null;
            }
            [$q, $R] = [[self::pick([1, 2]), self::nz(-4, 4), self::nz(-5, 5)], self::r(-5, 5)];
            $p = self::pmul($q, [$a, $b]);
            $p[3] += $R;
            $big = array_map(static fn(int $v): int => $a * $v, $q);
            [$P, $D] = [self::poly($p), self::poly([$a, $b])];
            return self::mc('by ax + b', "Divide ($P) by ($D). What are the quotient and the remainder?", self::qrem($q, [$R]), [
                self::qrem($big, [$R]), self::qrem($flipLast($q), [$R]), self::qrem($flipMiddle($q), [$R]), self::qrem($flipLast($big), [$R]), self::qrem($flipMiddle($big), [$R]), self::qrem($q, [-$R]), self::qrem($q, [$a * $R]),
            ], ['P' => $P, 'D' => $D]);
        }
        if ($kind === 7) {
            // Dividend = divisor × quotient + remainder.
            [$c, $q, $R] = [self::nz(-4, 4), [1, self::nz(-4, 4), self::nz(-5, 5)], self::nz(-7, 7)];
            $dq = self::pmul([1, -$c], $q);
            $other = self::pmul([1, $c], $q);
            [$D, $Q] = [self::poly([1, -$c]), self::poly($q)];
            return self::mc('divisor × quotient + remainder', "When a polynomial P(x) is divided by $D, the quotient is $Q and the remainder is " . self::m($R) . '. What is P(x)?', self::poly(self::padd($dq, [$R])), [
                self::poly($dq), self::poly(self::padd($dq, [-$R])), self::poly(self::padd($other, [$R])), self::poly(self::padd($other, [-$R])), self::poly(self::padd($dq, [$R, -$R * $c])), self::poly(self::padd($q, [$R])),
            ], ['D' => $D, 'Q' => $Q, 'R' => self::m($R)]);
        }
        if ($kind === 8 || $kind === 9) {
            // A finished synthetic division, as rows of numbers.
            $p = [self::pick([1, 1, 2]), self::r(-5, 5), self::r(-6, 6), self::r(-9, 9)];
            $c = self::nz(-4, 4);
            $row = self::syn($p, $c);
            $R = $row[3];
            $q = array_slice($row, 0, 3);
            $table = "A synthetic division has been done.\nNumber in the corner: " . self::m($c) . "\nTop row: " . self::row($p) . "\nBottom row: " . self::row($row) . "\n";
            $given = ['corner' => $c, 'top' => $p, 'bottom' => $row];
            if ($kind === 8) {
                return self::mc('read a synthetic division: quotient and remainder', $table . 'What are the quotient and the remainder?', self::qrem($q, [$R]), [
                    self::qrem([...$q, 0], [$R]), self::qrem(array_slice($p, 0, 3), [$p[3]]), self::qrem($q, [$c]), self::qrem($row, [0]), self::qrem(array_slice($row, 1), [$row[0]]), self::qrem($q, [-$R]), self::qrem(array_slice($p, 1), [$p[0]]),
                ], $given + ['ask' => 'result']);
            }
            $div = static fn(array $top, int $corner): string => '(' . self::poly($top) . ') ÷ (' . self::poly([1, -$corner]) . ')';
            if (self::poly($q) === '0' || self::poly($row) === '0') {
                return null;
            }
            return self::mc('read a synthetic division: which division', $table . 'Which division is it?', $div($p, $c), [
                $div($p, -$c), $div($row, $c), $div($row, -$c), $div($q, $c), $div($q, -$c), '(' . self::poly([1, -$c]) . ') ÷ (' . self::poly($p) . ')',
            ], $given + ['ask' => 'division']);
        }
        if ($kind === 10) {
            // The number in the corner.
            $P = self::poly([self::pick([1, 2, 3]), self::r(-5, 5), self::r(-6, 6), self::nz(-9, 9)]);
            if (self::r(1, 3) === 1) {
                [$a, $b] = [self::pick([2, 3, 4]), self::nz(-5, 5)];
                if (self::gcd($a, $b) !== 1) {
                    return null;
                }
                $D = self::poly([$a, $b]);
                return self::typed('the number in the corner, dividing by ax + b', "To divide $P by $D with synthetic division (and then adjust the quotient), what number goes in the corner?", -$b / $a, self::frac(-$b, $a),
                    ['D' => $D, 'ask' => 'corner'], ['/'], 'like −3/2');
            }
            $c = self::nz(-9, 9);
            $D = self::poly([1, $c]);
            return self::whole('the number in the corner, dividing by x ' . ($c > 0 ? '+' : '−') . ' c', "To divide $P by $D with synthetic division, what number goes in the corner?", -$c, ['D' => $D, 'ask' => 'corner']);
        }
        // The top row, with a 0 for each missing power.
        $n = self::pick([3, 4]);
        $p = [self::pick([1, 2, 3])];
        for ($i = 1; $i <= $n; $i++) {
            $p[] = self::nz(-9, 9);
        }
        $at = self::r(1, $n - 1);
        $p[$at] = 0;
        if ($n === 4 && self::r(1, 3) === 1) {
            $p[$at === 1 ? 2 : 1] = 0;
        }
        $nonzero = array_values(array_filter($p, static fn(int $v): bool => $v !== 0));
        $moved = $p;
        [$moved[$at], $moved[$at + 1]] = [$moved[$at + 1], $moved[$at]];
        $flipped = $p;
        $flipped[$n] = -$flipped[$n];
        $c = self::nz(-4, 4);
        $P = self::poly($p);
        return self::mc('the top row, with a 0 for a missing power', "To divide $P by " . self::poly([1, -$c]) . ' with synthetic division, what is the top row of numbers?', self::row($p), [
            self::row($nonzero), self::row($moved), self::row(array_map('abs', $p)), self::row([...$nonzero, 0]), self::row([0, ...$nonzero]), self::row($flipped), self::row(array_map('abs', $nonzero)),
        ], ['P' => $P, 'ask' => 'top row']);
    }

    // ---- the remainder and factor theorems --------------------------------------------------------------------

    private static function gen_remainder_factor(): ?array {
        $kind = self::r(1, 13);
        if ($kind <= 2) {
            // The remainder is P(c).
            $p = self::pick([[self::pick([1, 2, -1]), self::r(-4, 4), self::r(-5, 5), self::r(-9, 9)], [1, self::r(-3, 3), self::r(-3, 3), self::r(-5, 5), self::r(-9, 9)]]);
            $P = self::poly($p);
            if ($kind === 2 && self::r(1, 2) === 1) {
                // Dividing by 2x − b: P(b/2).
                $b = self::pick([1, -1, 3, -3]);
                $n = count($p) - 1;
                $num = 0;
                foreach ($p as $i => $v) {
                    $num += $v * $b ** ($n - $i) * 2 ** $i;
                }
                $D = self::poly([2, -$b]);
                return self::typed('remainder, dividing by 2x − b', "What is the remainder when $P is divided by $D?", $num / 2 ** $n, self::frac($num, 2 ** $n), ['P' => $P, 'D' => $D, 'ask' => 'remainder'], ['/'], 'like −7/8');
            }
            $c = count($p) === 5 ? self::nz(-2, 2) : self::nz(-3, 3);
            $D = self::poly([1, -$c]);
            return self::whole('remainder, dividing by x ' . ($c > 0 ? '− c' : '+ c'), "Without dividing, find the remainder when $P is divided by $D.", (int)round(self::peval($p, $c)), ['P' => $P, 'D' => $D, 'ask' => 'remainder']);
        }
        if ($kind <= 4) {
            // The k that makes x − c a factor, or gives a stated remainder.
            [$c, $q] = [self::nz(-3, 3), [self::pick([1, 1, 2]), self::r(-4, 4), self::nz(-5, 5)]];
            $R = $kind === 3 ? 0 : self::nz(-9, 9);
            $p = self::pmul([1, -$c], $q);
            $p[3] += $R;
            $at = self::pick([1, 2]);
            [$text, $D] = [self::polyWith($p, [$at => 'k']), self::poly([1, -$c])];
            return $kind === 3
                ? self::whole('the k that makes x − c a factor', "For what value of k is $D a factor of $text?", $p[$at], ['Pk' => $text, 'D' => $D, 'rem' => 0])
                : self::whole('the k that gives a stated remainder', "For what value of k does $text leave a remainder of " . self::m($R) . " when it is divided by $D?", $p[$at], ['Pk' => $text, 'D' => $D, 'rem' => $R]);
        }
        if ($kind <= 6) {
            // Two unknown coefficients from two conditions.
            [$c1, $c2] = self::distinct(2, -3, 3, true);
            $both = $kind === 5;
            $p = $both ? self::fromRoots([$c1, $c2, self::nz(-4, 4)]) : self::pmul([1, -$c1], [1, self::r(-4, 4), self::nz(-5, 5)]);
            [, $a, $b, $d] = $p;
            $R2 = (int)round(self::peval($p, $c2));
            if ($a === 0 || $b === 0 || abs($a) === abs($b) || $d === 0 || ($both ? false : $R2 === 0)) {
                return null;
            }
            $text = self::polyWith($p, [1 => 'a', 2 => 'b']);
            [$D1, $D2] = [self::poly([1, -$c1]), self::poly([1, -$c2])];
            $say = static fn(int $a, int $b): array => ['a = ' . self::m($a) . ', b = ' . self::m($b), [$a, $b]];
            $wrong = [$say($b, $a), $say(-$a, -$b), $say($a, -$b), $say(-$a, $b), $say(-$b, -$a)];
            // What comes of putting +c where −c belongs (and the other way round).
            [$rhs1, $rhs2, $det] = [$c1 ** 3 - $d, $R2 + $c2 ** 3 - $d, $c1 * $c2 * ($c2 - $c1)];
            [$an, $bn] = [-$rhs1 * $c2 + $c1 * $rhs2, $c1 * $c1 * $rhs2 - $c2 * $c2 * $rhs1];
            if ($an % $det === 0 && $bn % $det === 0) {
                $wrong[] = $say(intdiv($an, $det), intdiv($bn, $det));
            }
            return self::choices($both ? 'two coefficients, two factors' : 'two coefficients, a factor and a remainder',
                "The polynomial $text is divisible by $D1 and " . ($both ? "by $D2" : 'leaves a remainder of ' . self::m($R2) . " when it is divided by $D2") . '. Find a and b.', $say($a, $b)[0], [$a, $b], $wrong,
                ['Pab' => $text, 'conds' => [[$c1, 0], [$c2, $R2]]]);
        }
        if ($kind <= 8) {
            // Is x − r a factor, and why.
            [$r, $q] = [self::nz(-3, 3), [1, self::r(-4, 4), self::nz(-5, 5)]];
            $v = $kind === 7 ? 0 : self::nz(-8, 8);
            $p = self::pmul([1, -$r], $q);
            $p[3] += $v;
            $other = (int)round(self::peval($p, -$r));
            [$P, $D] = [self::poly($p), self::poly([1, -$r])];
            [$at, $notAt] = ['P(' . self::m($r) . ')', 'P(' . self::m(-$r) . ')'];
            if ($other === 0 || $other === $v) {
                return null;
            }
            if ($v === 0) {
                $wrong = ["No, because $at = " . self::m($other), "Yes, because $notAt = 0", "No, because $notAt = " . self::m($other), "No, because $at = " . self::m(-$other), "No, because $at = " . self::m($p[3] !== 0 ? $p[3] : 1)];
                return self::mcFirst('is it a factor: yes', "Is $D a factor of P(x) = $P? Why?", "Yes, because $at = 0", array_slice($wrong, 0, 3), array_slice($wrong, 3), ['P' => $P, 'r' => $r]);
            }
            $slip = $v - 2 * $r ** 3;
            $wrong = ["Yes, because $at = 0", "Yes, because $notAt = 0", "No, because $at = " . self::m($other)];
            $rest = array_map(static fn(int $n): string => "No, because $at = " . self::m($n), array_values(array_filter([-$v, $slip, $v + $r], static fn(int $n): bool => $n !== 0 && $n !== $v)));
            return self::mcFirst('is it a factor: no', "Is $D a factor of P(x) = $P? Why?", "No, because $at = " . self::m($v), $wrong, $rest, ['P' => $P, 'r' => $r]);
        }
        if ($kind <= 11) {
            // A polynomial from its zeros and one more point.
            $zeros = self::distinct(self::pick([2, 3]), -4, 4, true);
            sort($zeros);
            $a = self::pick([2, 3, -1, -2, -3, 4]);
            $x0 = self::pick([0, 0, 0, 1, -1]);
            if (in_array($x0, $zeros, true)) {
                return null;
            }
            $value = static function (int $lead, array $roots, int $x): int {
                foreach ($roots as $root) {
                    $lead *= $x - $root;
                }
                return $lead;
            };
            $y0 = $value($a, $zeros, $x0);
            $name = count($zeros) === 2 ? 'quadratic' : 'cubic';
            $start = "A $name polynomial P(x) has zeros " . self::listed($zeros) . ', and P(' . self::m($x0) . ') = ' . self::m($y0) . '. ';
            $given = ['zeros' => $zeros, 'point' => [$x0, $y0]];
            if ($kind === 9) {
                $neg = array_map(static fn(int $z): int => -$z, $zeros);
                $P = static fn(array $roots, int $lead): array => [self::factored($roots, $lead), [$lead, ...(static function (array $v): array { sort($v); return $v; })($roots)]];
                $wrong = [$P($zeros, 1), $P($neg, $a), $P($zeros, -$a), $P($zeros, $y0), $P($neg, -$a), $P($zeros, 2 * $a)];
                $fit = $value(1, $neg, $x0);
                if ($fit !== 0 && $y0 % $fit === 0) {
                    $wrong[] = $P($neg, intdiv($y0, $fit));
                }
                return self::choices("from zeros and a point: which $name", $start . 'Which is P(x)?', $P($zeros, $a)[0], $P($zeros, $a)[1], $wrong, $given + ['ask' => 'polynomial']);
            }
            if ($kind === 10) {
                return self::whole('from zeros and a point: the leading coefficient', $start . 'What is its leading coefficient?', $a, $given + ['ask' => 'lead']);
            }
            $x1 = self::pick(array_values(array_diff([-2, -1, 0, 1, 2, 3], $zeros, [$x0])));
            return self::whole('from zeros and a point: another value', $start . 'What is P(' . self::m($x1) . ')?', $value($a, $zeros, $x1), $given + ['ask' => 'value', 'at' => $x1]);
        }
        // The remainder on division by (x − c1)(x − c2), from P(c1) and P(c2).
        [$c1, $c2] = self::distinct(2, -3, 3);
        [$m, $n] = [self::nz(-4, 4), self::nz(-6, 6)];
        [$v1, $v2] = [$m * $c1 + $n, $m * $c2 + $n];
        if ($m === $n || $v1 === $v2 || $v1 === 0 || $v2 === 0) {
            return null;
        }
        return self::mc('the remainder on division by a quadratic', 'For a polynomial P(x), P(' . self::m($c1) . ') = ' . self::m($v1) . ' and P(' . self::m($c2) . ') = ' . self::m($v2) . '. What is the remainder when P(x) is divided by ' . self::factored([$c1, $c2]) . '?',
            self::poly([$m, $n]), [self::poly([$n, $m]), self::poly([-$m, $n]), self::poly([$m, -$n]), self::m($v1 + $v2), self::m($v1 * $v2), '0', self::poly([$v1, $v2]), self::m($v1)], ['pts' => [[$c1, $v1], [$c2, $v2]]]);
    }

    // ---- solving cubic and quartic equations -----------------------------------------------------------------

    /** The positive possible rational roots, as [num, den]: whole numbers first. */
    private static function candidates(int $const, int $lead): array {
        $seen = [];
        for ($q = 1; $q <= abs($lead); $q++) {
            for ($p = 1; $p <= abs($const); $p++) {
                if ($lead % $q === 0 && $const % $p === 0) {
                    $g = self::gcd($p, $q);
                    $seen[intdiv($p, $g) . '/' . intdiv($q, $g)] = [intdiv($p, $g), intdiv($q, $g)];
                }
            }
        }
        $list = array_values($seen);
        usort($list, static fn(array $x, array $y): int => [$x[1], $x[0]] <=> [$y[1], $y[0]]);
        return $list;
    }

    /** "±1, ±3, ±1/2, ±3/2" (or without the signs), and what tells two lists apart. */
    private static function plusMinus(array $list, bool $signs = true): array {
        usort($list, static fn(array $x, array $y): int => [$x[1], $x[0]] <=> [$y[1], $y[0]]);
        $texts = array_values(array_unique(array_map(static fn(array $v): string => ($signs ? '±' : '') . self::frac($v[0], $v[1]), $list)));
        return [implode(', ', $texts), $texts];
    }

    /** A root re + co·√d written out: "2", "3i", "1 − 2i", "2 + √3" (d is −1 for an imaginary part). */
    private static function rootText(int $re, int $co, int $d): string {
        if ($co === 0 || $d === -1) {
            return self::cx($re, $co);
        }
        $s = (abs($co) === 1 ? '' : (string)abs($co)) . '√' . $d;
        return $re === 0 ? ($co < 0 ? '−' : '') . $s : self::m($re) . ($co < 0 ? ' − ' : ' + ') . $s;
    }

    private static function gen_poly_solve(): ?array {
        $kind = self::r(1, 16);
        if ($kind <= 3) {
            // One root given; what is left is a quadratic.
            $c = self::nz(-4, 4);
            $h = self::r(-3, 3);
            if ($kind === 1) {
                [$p, $q] = self::distinct(2, -5, 5);
                if ($p === $c || $q === $c) {
                    return null;
                }
                $coefs = self::fromRoots([$c, $p, $q], self::pick([1, 1, 2]));
                [$right, $how] = [self::ints([$c, $p, $q]), 'the others rational'];
                $wrong = [self::ints([-$c, -$p, -$q]), self::ints([$c, -$p, -$q]), self::ints([$c, $p]), self::ints([$c, $q]), self::ints([-$c, $p, $q]), self::ints([$c, -$p, $q]), self::ints([$c, $p + $q, $p * $q])];
            } elseif ($kind === 2) {
                $d = self::pick([2, 3, 5, 6, 7]);
                $coefs = self::pmul([1, -$c], [1, -2 * $h, $h * $h - $d]);
                $tc = self::m($c);
                [$right, $how] = [self::xs([$tc, ...self::pieces($h, 1, $d)]), 'the others irrational'];
                $wrong = [self::xs([$tc, ...self::pieces(-$h, 1, $d)]), self::xs([self::m(-$c), ...self::pieces($h, 1, $d)]), self::xs([$tc, ...self::pieces($h, 1, -$d)]), self::xs([$tc, ...self::pieces($h, $d, 1)]),
                          self::xs([$tc, ...self::pieces(2 * $h, 2, $d)]), self::xs(self::pieces($h, 1, $d)), self::xs([$tc, ...self::pieces($h, 1, $h * $h + $d)]), self::xs([$tc])];
            } else {
                $k = self::r(1, 3);
                $coefs = self::pmul([1, -$c], [1, -2 * $h, $h * $h + $k * $k]);
                $tc = self::m($c);
                [$right, $how] = [self::xs([$tc, ...self::pieces($h, $k, -1)]), 'the others complex'];
                $wrong = [self::xs([$tc, ...self::pieces(-$h, $k, -1)]), self::xs([self::m(-$c), ...self::pieces($h, $k, -1)]), self::xs([$tc, ...self::pieces($h, $k, 1)]), self::xs([$tc]), self::xs([$tc, ...self::pieces($h, $k * $k, -1)]),
                          self::xs([$tc, ...self::pieces(2 * $h, 2 * $k, -1)]), self::xs([$tc, ...self::pieces($k, $h, -1)]), self::xs(self::pieces($h, $k, -1))];
            }
            $left = self::poly($coefs);
            return self::mc("one root given, $how", 'x = ' . self::m($c) . " is a root of $left = 0. Find all the roots, real and complex.", $right, $wrong, ['eq' => [$left, '0'], 'c' => $coefs]);
        }
        if ($kind <= 5) {
            // Grouping: (x − c)(x² ∓ n).
            [$c, $n] = [self::nz(-5, 5), self::pick([1, 4, 9, 16, 2, 3, 5, 7])];
            $sign = $kind === 4 ? -1 : 1;
            if ($sign < 0 && $c * $c === $n) {
                return null;
            }
            $coefs = self::pmul([1, -$c], [1, 0, $sign * $n]);
            $left = self::poly($coefs);
            $tc = self::m($c);
            $real = self::pieces(0, 1, $n)[0];
            $complex = self::pieces(0, 1, -$n)[0];
            [$mine, $other] = $sign < 0 ? [$real, $complex] : [$complex, $real];
            return self::mc('factor by grouping, ' . ($sign < 0 ? 'three real roots' : 'one real root'), "Factor by grouping, and find all the roots, real and complex:\n$left = 0", self::xs([$tc, $mine]), [
                self::xs([self::m(-$c), $mine]), self::xs([$tc, $other]), self::xs([$tc]), self::xs([self::m(-$c), $other]), self::xs([$tc, substr($mine, strlen('±'))]), self::xs([$tc, self::pieces(0, $n, $sign < 0 ? 1 : -1)[0]]), self::xs([$tc, self::m(-$sign * $n)]),
            ], ['eq' => [$left, '0'], 'c' => $coefs]);
        }
        if ($kind === 6) {
            // x³ = ±n³: one real root and two complex ones.
            [$n, $s] = [self::r(1, 4), self::pick([1, -1])];
            $coefs = [1, 0, 0, -$s * $n ** 3];
            [$left, $right] = self::r(1, 2) === 1 ? ['x³', self::m($s * $n ** 3)] : [self::poly($coefs), '0'];
            $t = self::m($s * $n);
            return self::mc($s > 0 ? 'a difference of cubes' : 'a sum of cubes', "Find all the roots, real and complex: $left = $right", self::xs([$t, ...self::pieces(-$s * $n, $n, -3, 2)]), [
                self::xs([$t]), self::xs(["±$n"]), self::xs([$t, ...self::pieces($s * $n, $n, -3, 2)]), self::xs([$t, ...self::pieces(-$s * $n, $n, 3, 2)]), self::xs([$t, ...self::pieces(-$s * $n, $n, -3, 1)]),
                self::xs([self::m(-$s * $n), ...self::pieces(-$s * $n, $n, -3, 2)]), self::xs([$t, self::pieces(0, $n, -1)[0]]), self::xs([$t, ...self::pieces(-$s * $n, 1, -3, 2)]),
            ], ['eq' => [$left, $right], 'c' => $coefs]);
        }
        if ($kind <= 9) {
            // The rational root theorem.
            [$lead, $const] = [self::pick([1, 2, 2, 3, 4, 6]), self::pick([1, 2, 3, 4, 5, 6, 8, 9, 10, 12]) * self::pick([1, -1])];
            $coefs = [$lead, self::r(-9, 9), self::r(-9, 9), $const];
            $list = self::candidates($const, $lead);
            if (count($list) > 9 || count($list) < 2) {
                return null;
            }
            $left = self::poly($coefs);
            $given = ['c' => $coefs, 'P' => $left];
            if ($kind === 7) {
                $wholes = self::candidates($const, 1);
                $upside = self::candidates($lead, $const);
                $ends = array_values(array_filter($list, static fn(array $v): bool => $v[0] === 1 || $v[0] === abs($const)));
                $wrong = [self::plusMinus($list, false), self::plusMinus($upside), self::plusMinus($wholes), self::plusMinus(array_slice($list, 1)), self::plusMinus($ends), self::plusMinus(array_slice($list, 0, count($list) - 1)),
                          self::plusMinus(self::candidates($const * $lead, 1)), self::plusMinus([...$wholes, ...$upside])];
                return self::choices('the list of possible rational roots', "By the rational root theorem, which list has exactly the possible rational roots of $left = 0?", self::plusMinus($list)[0], self::plusMinus($list)[1], $wrong, $given + ['ask' => 'list']);
            }
            if ($kind === 8) {
                return self::whole('how many possible rational roots', "By the rational root theorem, how many numbers are possible rational roots of $left = 0? (Count the positive and the negative ones.)", 2 * count($list), $given + ['ask' => 'count']);
            }
            // The one that cannot be a root.
            $in = static fn(array $v): bool => in_array($v, $list, true);
            $out = array_values(array_filter([...self::candidates($lead, $const), ...self::candidates($const * $lead, 1), [abs($const) + 1, 1], [1, abs($lead) + 1]], static fn(array $v): bool => !$in($v)));
            if ($out === [] || count($list) < 4) {
                return null;
            }
            $signed = static fn(array $v): string => self::frac(self::pick([1, -1]) * $v[0], $v[1]);
            $right = $signed(self::pick($out));
            return self::mcFirst('which cannot be a rational root', "By the rational root theorem, which of these CANNOT be a root of $left = 0?", $right, [], array_map($signed, $list), $given + ['ask' => 'cannot']);
        }
        if ($kind === 10 || $kind === 11) {
            // How many different real roots.
            $form = self::r(1, 8);
            [$c, $n] = [self::nz(-4, 4), self::r(1, 9)];
            if ($form <= 2) {
                [$p, $q] = [self::r(-5, 5), self::r(-6, 6)];
                $d = $p * $p - 4 * $q;
                if ($d === 0 || self::isSquare($d)) {
                    return null;
                }
                [$left, $right, $count, $how] = [self::factor($c) . '(' . self::poly([1, $p, $q]) . ')', '0', $d > 0 ? 3 : 1, 'a linear and a quadratic factor'];
            } elseif ($form <= 4) {
                [$s1, $s2] = [self::pick([1, -1]), self::pick([1, -1])];
                $m = self::r(1, 9);
                if ($s1 === $s2 && $m === $n) {
                    return null;
                }
                [$left, $right, $count, $how] = ['(' . self::poly([1, 0, $s1 * $n]) . ')(' . self::poly([1, 0, $s2 * $m]) . ')', '0', ($s1 < 0 ? 2 : 0) + ($s2 < 0 ? 2 : 0), 'two quadratic factors'];
            } elseif ($form === 5) {
                $v = self::nz(-30, 30);
                [$left, $right, $count, $how] = ['x³', self::m($v), 1, 'x³ = n'];
            } elseif ($form === 6) {
                $v = self::nz(-30, 30);
                [$left, $right, $count, $how] = ['x⁴', self::m($v), $v > 0 ? 2 : 0, 'x⁴ = n'];
            } elseif ($form === 7) {
                $d = self::nz(-4, 4);
                if ($d === $c) {
                    return null;
                }
                [$left, $right, $count, $how] = [self::factor($c) . '²' . self::factor($d), '0', 2, 'a repeated factor'];
            } else {
                $s = self::pick([1, -1]);
                [$left, $right, $count, $how] = [self::poly([1, 0, $s * $n, 0]), '0', $s < 0 ? 3 : 1, 'x³ ± nx'];
            }
            return self::fixed("how many real roots, $how", "How many different REAL roots does this equation have?\n$left = $right", ['0', '1', '2', '3', '4'], $count, ['eq' => [$left, $right], 'count' => true]);
        }
        if ($kind === 12 || $kind === 13) {
            // A quartic: a product of two quadratics.
            $h = self::nz(-3, 3);
            $second = self::r(1, 2) === 1 ? ['d' => self::pick([2, 3, 5, 6])] : ['d' => -self::pick([1, 4, 9, 2, 3])];
            $d = $second['d'];
            $quad = [1, -2 * $h, $h * $h - $d];
            $mine = self::pieces($h, 1, $d)[0];
            $wrongMine = [self::pieces(-$h, 1, $d)[0], self::pieces($h, 1, -$d)[0], self::pieces(2 * $h, 2, $d)[0], self::pieces(-$h, 1, -$d)[0]];
            if ($kind === 12) {
                // The factors are given.
                $n = self::pick([1, 4, 9, 2, 3]) * self::pick([1, 1, -1]);
                $first = [1, 0, $n];
                $coefs = self::pmul($first, $quad);
                $left = self::poly($coefs);
                $a = self::pieces(0, 1, -$n)[0];
                $b = self::pieces(0, 1, $n)[0];
                return self::mc('a quartic, its two quadratic factors given', "$left = (" . self::poly($first) . ')(' . self::poly($quad) . ").\nFind all the roots of $left = 0, real and complex.", self::xs([$a, $mine]), [
                    self::xs([$b, $mine]), self::xs([$a, $wrongMine[0]]), self::xs([$a, $wrongMine[1]]), self::xs([$mine]), self::xs([$a]), self::xs([$b, $wrongMine[1]]), self::xs([$b, $wrongMine[0]]), self::xs([$a, $wrongMine[2]]),
                ], ['eq' => [$left, '0'], 'c' => $coefs, 'factors' => '(' . self::poly($first) . ')(' . self::poly($quad) . ')']);
            }
            // Two roots are given.
            [$p, $q] = self::distinct(2, -4, 4);
            $coefs = self::pmul(self::fromRoots([$p, $q]), $quad);
            $left = self::poly($coefs);
            return self::mc('a quartic, two roots given', 'x = ' . self::m($p) . ' and x = ' . self::m($q) . " are roots of $left = 0. Find the other two roots.", self::xs([$mine]), [
                self::xs([$wrongMine[0]]), self::xs([$wrongMine[1]]), self::xs([$wrongMine[2]]), self::xs([$wrongMine[3]]), self::xs(self::pieces($h, abs($d), $d > 0 ? 1 : -1)), self::xs(self::pieces(2 * $h, 2, -$d)),
            ], ['eq' => [$left, '0'], 'c' => $coefs, 'known' => [$p, $q]]);
        }
        if ($kind === 14 || $kind === 15) {
            // The polynomial of least degree: the conjugate is a root too.
            $c = self::nz(-4, 4);
            $type = self::pick(['ki', 'h + ki', 'h + √d']);
            [$h, $k, $d] = [$type === 'ki' ? 0 : self::nz(-3, 3), self::r(1, 4) * self::pick([1, -1]), self::pick([2, 3, 5])];
            if ($type === 'h + √d') {
                [$root, $const, $alt, $co] = [[$h, self::pick([1, -1]), $d], $h * $h - $d, $h * $h + $d, 'whole-number'];
            } else {
                [$root, $const, $alt, $co] = [[$h, $k, -1], $h * $h + $k * $k, $h * $h - $k * $k, 'real'];
            }
            $times = static fn(array $x, array $y): array => [self::poly(self::pmul($x, $y)), self::pmul($x, $y)];
            $quad = [1, -2 * $h, $const];
            $plain = $type === 'ki' ? abs($k) : $h;
            $wrong = [$times([1, -$c], [1, 2 * $h, $const]), $times([1, -$c], [1, -2 * $h, $alt]), $times([1, $c], $quad), $times([1, $c], [1, -2 * $h, $alt]), $times([1, -$c], [1, -$plain]), $times([1, -$c], [1, -2 * $h, $type === 'h + √d' ? $h * $h - $d * $d : $h * $h + abs($k)]),
                      $times([1, -$c], [1, -$h, $const])];
            return self::choices("the polynomial of least degree, a root $type", "Which is a polynomial of least degree with $co coefficients that has the roots " . self::m($c) . ' and ' . self::rootText(...$root) . '?',
                $times([1, -$c], $quad)[0], $times([1, -$c], $quad)[1], $wrong, ['roots' => [[$c, 0, 1], $root]]);
        }
        // The least degree possible.
        $roots = [];
        $degree = 0;
        $surd = self::r(1, 3) === 1;
        foreach (self::shuffled(self::pick([['real', 'imag'], ['real', 'cplx'], ['imag', 'cplx'], ['real', 'cplx', 'conj'], ['real', 'imag', 'cplx'], ['real', 'real', 'cplx'], ['cplx', 'conj'], ['imag', 'cplx', 'conj']])) as $type) {
            if ($type === 'real') {
                $roots[] = [count($roots) + self::r(1, 2) * 3 - 6, 0, 1];
                $degree += 1;
            } elseif ($type === 'imag') {
                $roots[] = [0, self::r(1, 5) * self::pick([1, -1]), -1];
                $degree += 2;
            } elseif ($type === 'cplx') {
                $roots[] = $surd ? [self::nz(-4, 4), self::pick([1, -1]), self::pick([2, 3, 5])] : [self::nz(-4, 4), self::r(1, 4) * self::pick([1, -1]), -1];
                $degree += 2;
            }
        }
        $all = self::pick([['real', 'cplx', 'conj'], ['cplx', 'conj'], ['imag', 'cplx', 'conj'], []]);
        if ($all !== [] && self::r(1, 3) === 1) {
            // The conjugate of a root already listed adds nothing.
            foreach ($roots as $root) {
                if ($root[1] !== 0 && $root[0] !== 0) {
                    $roots[] = [$root[0], -$root[1], $root[2]];
                    break;
                }
            }
        }
        $reals = array_column(array_filter($roots, static fn(array $root): bool => $root[1] === 0), 0);
        if (count($roots) < 2 || count($reals) !== count(array_unique($reals))) {
            return null;
        }
        $texts = array_map(static fn(array $root): string => self::rootText(...$root), $roots);
        $last = array_pop($texts);
        return self::whole('the least degree possible' . ($surd ? ', rational coefficients' : ', real coefficients'), 'A polynomial with ' . ($surd ? 'rational' : 'real') . ' coefficients has the roots ' . implode(', ', $texts) . " and $last. What is the least degree it can have?",
            $degree, ['roots' => $roots, 'ask' => 'degree']);
    }
}
