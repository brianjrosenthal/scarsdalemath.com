<?php
declare(strict_types=1);

require_once __DIR__ . '/Algebra2Skills.php';

/**
 * Algebra II: what the "Learn this skill" page of each level says, under the
 * skill's own 'trick' (Algebra2Skills::SKILLS). Every level has an entry.
 *
 * key => worked examples, each [the question, the steps one line each, the answer].
 */
final class Algebra2Lessons {

    public const LESSONS = [
        // ---- Functions ----
        'alg2_fx_notation' => [
            ['f(x) = 3x − 4. What is f(5)?', ['f is a rule: take a number, multiply by 3, subtract 4.', 'f(5) puts 5 in for x: 3 × 5 − 4.'], 'f(5) = 11'],
            ['f(x) = −2x + 7. What is f(−3)?', ['−2 × (−3) = 6.', '6 + 7.'], 'f(−3) = 13'],
        ],
        'alg2_fx_negative' => [
            ['f(x) = x² − 3x + 2. What is f(−2)?', ['Write −2 in brackets everywhere: (−2)² − 3(−2) + 2.', '(−2)² = 4, and −3 × (−2) = 6.', '4 + 6 + 2.'], 'f(−2) = 12'],
            ['f(x) = −x² + 1. What is f(−3)?', ['Square first: (−3)² = 9. The minus in front is applied afterwards: −9.', '−9 + 1.'], 'f(−3) = −8'],
        ],
        'alg2_fx_compose' => [
            ['f(x) = 2x + 1 and g(x) = x². What is f(g(3))?', ['Inside first: g(3) = 3² = 9.', 'Then f(9) = 2 × 9 + 1.'], 'f(g(3)) = 19'],
            ['The same f and g. What is g(f(3))?', ['Inside first: f(3) = 7.', 'Then g(7) = 49. The order matters: this is not the same as f(g(3)).'], 'g(f(3)) = 49'],
        ],
        'alg2_fx_solve' => [
            ['f(x) = 3x − 5, and f(x) = 16. What is x?', ['Write the rule equal to 16: 3x − 5 = 16.', 'Add 5: 3x = 21.', 'Divide by 3.'], 'x = 7'],
        ],
        'alg2_fx_inverse' => [
            ['f(x) = 2x + 6. What is f⁻¹(10)?', ['f⁻¹ undoes f. It asks: what goes in, if 10 comes out?', '2x + 6 = 10, so 2x = 4.'], 'f⁻¹(10) = 2'],
            ['f(x) = (x + 3)/2. What is f⁻¹(5)?', ['(x + 3)/2 = 5.', 'Multiply by 2: x + 3 = 10.'], 'f⁻¹(5) = 7'],
        ],

        // ---- Lines ----
        'alg2_line_slope' => [
            ['The line through (1, 2) and (4, 8)', ['Change in y: 8 − 2 = 6.', 'Change in x: 4 − 1 = 3.', 'Slope = 6/3.'], 'Slope = 2'],
            ['The line through (−2, 5) and (4, 1)', ['Change in y: 1 − 5 = −4.', 'Change in x: 4 − (−2) = 6.', 'Slope = −4/6. Reduce it. A line that goes down to the right has a negative slope.'], 'Slope = −2/3'],
        ],
        'alg2_line_intercept' => [
            ['A line has slope 2 and goes through (3, 10).', ['y = mx + b with m = 2: y = 2x + b.', 'Put the point in: 10 = 2 × 3 + b.', '10 = 6 + b.'], 'y-intercept b = 4'],
        ],
        'alg2_line_two_points' => [
            ['A line goes through (1, 5) and (3, 11).', ['Slope: (11 − 5)/(3 − 1) = 6/2 = 3. So y = 3x + b.', 'Use the point (1, 5): 5 = 3 + b.'], 'm = 3 and b = 2'],
        ],
        'alg2_line_perpendicular' => [
            ['A line has slope 2/3. What is the slope of a perpendicular line?', ['Flip it over: 3/2.', 'Change the sign.', 'Check: 2/3 × (−3/2) = −1. Perpendicular slopes always multiply to −1.'], '−3/2'],
            ['A line is perpendicular to y = 4x − 1.', ['Its slope is 4, which is 4/1.', 'Flip and change the sign.'], '−1/4'],
        ],
        'alg2_line_midpoint' => [
            ['The midpoint of (2, 7) and (8, −1)', ['Average the x\'s: (2 + 8)/2 = 5.', 'Average the y\'s: (7 + (−1))/2 = 3.'], '(5, 3)'],
        ],
        'alg2_line_distance' => [
            ['The distance from (1, 2) to (4, 6)', ['Across: 4 − 1 = 3. Up: 6 − 2 = 4.', '3² + 4² = 9 + 16 = 25.', '√25.'], 'Distance = 5'],
        ],

        // ---- Absolute value and inequalities ----
        'alg2_abs_value' => [
            ['|3 − 8| + |−2|', ['Inside the first bars: 3 − 8 = −5, and |−5| = 5.', '|−2| = 2.', '5 + 2.'], '7'],
            ['−|−7|', ['|−7| = 7.', 'The minus sign outside the bars is still there.'], '−7'],
        ],
        'alg2_abs_equation' => [
            ['|x − 3| = 5', ['What is inside the bars is 5 or −5.', 'x − 3 = 5 gives x = 8.', 'x − 3 = −5 gives x = −2.'], 'x = 8 or x = −2'],
        ],
        'alg2_abs_count' => [
            ['|x − 2| < 5. How many integers x?', ['x is less than 5 away from 2: between −3 and 7, not counting the ends.', 'The integers are −2, −1, 0, ..., 6.', 'That is 4 on each side of 2, and 2 itself.'], '9 integers'],
            ['|x − 2| ≤ 5', ['Now the ends, −3 and 7, count as well.'], '11 integers'],
        ],
        'alg2_ineq_flip' => [
            ['−3x + 4 < 19', ['Subtract 4: −3x < 15.', 'Divide by −3, and turn the sign around.', 'Check with a number: x = 0 gives 4 < 19, which is true, and 0 is greater than −5.'], 'x > −5'],
        ],
        'alg2_ineq_quadratic' => [
            ['x² − 5x + 4 < 0. How many integers x?', ['Factor: (x − 1)(x − 4) < 0.', 'It is 0 at x = 1 and x = 4, and negative only between them.', 'The integers strictly between 1 and 4 are 2 and 3.'], '2 integers'],
            ['x² − 5x + 4 ≤ 0', ['Now 1 and 4 count as well: 1, 2, 3, 4.'], '4 integers'],
        ],

        // ---- Systems ----
        'alg2_sys_multiply' => [
            ['2x + 3y = 12 and 3x − y = 7', ['Multiply the second equation by 3: 9x − 3y = 21.', 'Add it to the first. The y\'s cancel: 11x = 33, so x = 3.', 'Put x = 3 into 3x − y = 7: 9 − y = 7.'], 'x = 3, y = 2'],
        ],
        'alg2_sys_three' => [
            ['x + y = 7, y + z = 9, x + z = 8', ['Add all three: 2x + 2y + 2z = 24, so x + y + z = 12.', 'Take away y + z = 9 to leave x: 12 − 9 = 3.', 'In the same way y = 12 − 8 = 4 and z = 12 − 7 = 5.'], 'x = 3, y = 4, z = 5'],
        ],
        'alg2_sys_line_parabola' => [
            ['y = x² and y = x + 6', ['Set them equal: x² = x + 6.', 'Move everything over: x² − x − 6 = 0.', 'Factor: (x − 3)(x + 2) = 0.'], 'They meet where x = 3 and where x = −2'],
        ],
        'alg2_sys_sum_product' => [
            ['Two numbers add to 12 and multiply to 35.', ['They are the solutions of x² − 12x + 35 = 0.', 'Or just look for a factor pair of 35 that adds to 12: 5 and 7.'], '5 and 7'],
            ['Two numbers add to −2 and multiply to −15.', ['A negative product means one of each sign.', '3 and −5: they add to −2 and multiply to −15.'], '3 and −5'],
        ],

        // ---- Parabolas ----
        'alg2_par_vertex_form' => [
            ['y = 2(x − 3)² + 5', ['The square is never negative, and it is 0 when x = 3.', 'So the lowest point is at x = 3, where y = 5.'], 'Vertex (3, 5)'],
            ['y = −(x + 4)² − 1', ['x + 4 is x − (−4), so h = −4.', 'k = −1.'], 'Vertex (−4, −1)'],
        ],
        'alg2_par_axis' => [
            ['y = x² − 6x + 1', ['a = 1 and b = −6.', 'x = −b/(2a) = 6/2.'], 'Axis of symmetry: x = 3'],
            ['y = −2x² − 8x + 3', ['a = −2 and b = −8.', 'x = 8/(−4).'], 'Axis of symmetry: x = −2'],
        ],
        'alg2_par_extreme' => [
            ['y = x² − 6x + 11. What is the smallest value of y?', ['The vertex is at x = 6/2 = 3.', 'Plug in: 9 − 18 + 11.', 'x² has a positive number in front, so the parabola opens upward and this is the smallest value.'], 'Smallest y = 2'],
            ['y = −x² + 4x + 1. What is the largest value of y?', ['The vertex is at x = −4/(−2) = 2.', 'Plug in: −4 + 8 + 1.'], 'Largest y = 5'],
        ],
        'alg2_par_complete' => [
            ['x² + 6x + 2 = (x + 3)² + ?', ['(x + 3)² = x² + 6x + 9.', 'We want + 2 at the end, not + 9: that is 7 less.'], 'x² + 6x + 2 = (x + 3)² − 7'],
        ],
        'alg2_par_symmetry' => [
            ['The axis is x = 3, and one crossing is at x = −1.', ['From −1 to 3 is 4.', 'The other crossing is 4 on the other side of 3.'], 'x = 7'],
        ],

        // ---- Polynomials ----
        'alg2_poly_add' => [
            ['(3x² + 2x − 1) − (x² − 4x + 5)', ['Change every sign in the second bracket: 3x² + 2x − 1 − x² + 4x − 5.', 'x² terms: 3 − 1 = 2. x terms: 2 + 4 = 6. Numbers: −1 − 5 = −6.'], '2x² + 6x − 6'],
        ],
        'alg2_poly_multiply' => [
            ['(x + 2)(x² − 3x + 1)', ['x times the second bracket: x³ − 3x² + x.', '2 times the second bracket: 2x² − 6x + 2.', 'Add: the x² terms are −3 + 2 = −1, and the x terms are 1 − 6 = −5.'], 'x³ − x² − 5x + 2'],
        ],
        'alg2_poly_divide' => [
            ['(x³ + x² − 4x − 4) ÷ (x + 1)', ['x times x² gives x³, so the quotient starts x². x²(x + 1) = x³ + x². Subtract: −4x − 4 is left.', 'x times −4 gives −4x, so next comes −4. −4(x + 1) = −4x − 4. Nothing is left.', 'There is no x term in the quotient, so b = 0.'], 'x² − 4, so b = 0 and c = −4'],
        ],
        'alg2_poly_remainder' => [
            ['The remainder when x³ − 2x² + 3x − 1 is divided by x − 2', ['Plug in x = 2.', '8 − 8 + 6 − 1.'], 'Remainder 5'],
            ['The same polynomial divided by x + 1', ['x + 1 is x − (−1), so plug in −1.', '−1 − 2 − 3 − 1.'], 'Remainder −7'],
        ],
        'alg2_poly_factor_k' => [
            ['x − 2 is a factor of x³ + kx − 6', ['Then plugging in 2 gives 0.', '8 + 2k − 6 = 0.', '2k = −2.'], 'k = −1'],
        ],
        'alg2_poly_cubes' => [
            ['x³ − 8', ['8 is 2³, so this is a difference of cubes with a = x and b = 2.', '(x − 2)(x² + 2x + 4).', 'The signs: the first bracket matches the original, the middle of the second is the opposite, and the last is always plus.'], 'x³ − 8 = (x − 2)(x² + 2x + 4)'],
            ['x³ + 27', ['27 is 3³.'], 'x³ + 27 = (x + 3)(x² − 3x + 9)'],
        ],
        'alg2_poly_vieta' => [
            ['x³ − 6x² + 11x − 6 = 0', ['The roots add to the opposite of the x² number: 6.', 'They multiply to the opposite of the last number: 6.', 'Check: the roots are 1, 2 and 3.'], 'Sum 6, product 6'],
        ],

        // ---- Rational expressions ----
        'alg2_rat_simplify' => [
            ['If x = 47, what is (x² − 9)/(x − 3)?', ['Do not square 47. Factor the top: (x − 3)(x + 3).', 'Cancel the x − 3. What is left is x + 3.'], '50'],
        ],
        'alg2_rat_excluded' => [
            ['5/(x − 3)', ['The bottom is 0 when x = 3.'], 'x = 3 is not allowed'],
            ['1/(x² − 5x + 6)', ['Factor the bottom: (x − 2)(x − 3).', 'It is 0 when x = 2 or x = 3.'], 'x = 2 and x = 3 are not allowed'],
        ],
        'alg2_rat_add' => [
            ['x/3 + x/4', ['The common bottom is 12.', 'x/3 = 4x/12 and x/4 = 3x/12.'], '7x/12'],
            ['3/x + 5/(2x)', ['The common bottom is 2x.', '3/x = 6/(2x).'], '11/(2x)'],
        ],
        'alg2_rat_cross' => [
            ['3/x = 6/10', ['Cross-multiply: 3 × 10 = 6 × x.', '30 = 6x.'], 'x = 5'],
            ['(x + 1)/6 = 5/3', ['Cross-multiply: 3(x + 1) = 30.', 'x + 1 = 10.'], 'x = 9'],
        ],
        'alg2_rat_solve' => [
            ['12/x + 2 = 5', ['Subtract 2: 12/x = 3.', 'Multiply by x: 12 = 3x.'], 'x = 4'],
            ['1/x + 1/(2x) = 1/4', ['Add the left side: 2/(2x) + 1/(2x) = 3/(2x).', '3/(2x) = 1/4. Cross-multiply: 12 = 2x.'], 'x = 6'],
        ],

        // ---- Roots and fraction exponents ----
        'alg2_rad_cube_roots' => [
            ['The cube root of 64', ['4 × 4 × 4 = 64.'], '4'],
            ['The cube root of −27', ['(−3) × (−3) × (−3) = −27. Three negatives multiply to a negative.'], '−3'],
            ['The fourth root of 81', ['3 × 3 × 3 × 3 = 81.'], '3'],
        ],
        'alg2_rad_half' => [
            ['25^(1/2)', ['The power 1/2 is the square root. Why? 25^(1/2) × 25^(1/2) = 25¹, since the exponents add.'], '5'],
            ['27^(1/3)', ['The cube root of 27.'], '3'],
        ],
        'alg2_rad_two_thirds' => [
            ['8^(2/3)', ['The 3 underneath says cube root: the cube root of 8 is 2.', 'The 2 on top says square: 2² = 4.'], '4'],
            ['16^(3/4)', ['Fourth root of 16 is 2.', '2³.'], '8'],
        ],
        'alg2_rad_negative' => [
            ['8^(−2/3)', ['First 8^(2/3): cube root is 2, squared is 4.', 'The minus sign means one over.'], '1/4'],
            ['25^(−1/2)', ['25^(1/2) = 5.'], '1/5'],
        ],
        'alg2_rad_rationalize' => [
            ['6/√3 = ?√3', ['Multiply top and bottom by √3: 6√3/3.', '6/3 = 2.'], '2√3'],
            ['1/(√5 − 2) = √5 + ?', ['Multiply top and bottom by √5 + 2.', 'The bottom is (√5 − 2)(√5 + 2) = 5 − 4 = 1.', 'The top is √5 + 2.'], '√5 + 2'],
        ],
        'alg2_rad_equation' => [
            ['√(x + 3) = 4', ['Square both sides: x + 3 = 16.'], 'x = 13'],
            ['√x + 2 = 7', ['Get the root alone first: √x = 5.', 'Square both sides.'], 'x = 25'],
        ],
        'alg2_rad_extraneous' => [
            ['√(x + 6) = x', ['Square both sides: x + 6 = x².', 'x² − x − 6 = 0, so (x − 3)(x + 2) = 0: x = 3 or x = −2.', 'Check x = 3: √9 = 3. Yes.', 'Check x = −2: √4 = 2, which is not −2. Throw it out.'], 'x = 3'],
        ],

        // ---- Complex numbers ----
        'alg2_cx_sqrt_negative' => [
            ['√(−49)', ['−49 = 49 × (−1).', '√49 × √(−1) = 7i.'], '7i'],
            ['√(−4) × √(−9)', ['Change to i first: 2i × 3i = 6i².', 'i² = −1. (Multiplying under the root first would give √36 = 6, which is wrong.)'], '−6'],
        ],
        'alg2_cx_powers_i' => [
            ['i²⁷', ['i¹ = i, i² = −1, i³ = −i, i⁴ = 1, and then it repeats.', '27 ÷ 4 leaves remainder 3.', 'So i²⁷ = i³.'], '−i'],
            ['i⁴⁶', ['46 ÷ 4 leaves remainder 2, so i⁴⁶ = i².'], '−1'],
        ],
        'alg2_cx_add' => [
            ['(3 + 2i) + (1 − 5i)', ['Plain numbers: 3 + 1 = 4.', 'i\'s: 2 − 5 = −3.'], '4 − 3i'],
            ['(3 + 2i) − (1 − 5i)', ['3 − 1 = 2.', '2 − (−5) = 7.'], '2 + 7i'],
        ],
        'alg2_cx_multiply' => [
            ['(2 + 3i)(1 − i)', ['Multiply out: 2 − 2i + 3i − 3i².', '−3i² = +3.', 'Plain numbers: 2 + 3 = 5. i\'s: −2 + 3 = 1.'], '5 + i'],
        ],
        'alg2_cx_conjugate' => [
            ['(3 + 4i)(3 − 4i)', ['The middle terms cancel: 9 − 16i².', '9 + 16.'], '25'],
            ['|3 + 4i|', ['√(3² + 4²) = √25.'], '5'],
        ],
        'alg2_cx_divide' => [
            ['(5 + 5i) ÷ (1 + 2i)', ['Multiply top and bottom by 1 − 2i.', 'Bottom: 1 + 4 = 5.', 'Top: (5 + 5i)(1 − 2i) = 5 − 10i + 5i − 10i² = 15 − 5i.', 'Divide by 5.'], '3 − i'],
        ],
        'alg2_cx_quadratic' => [
            ['x² + 4x + 13 = 0', ['b² − 4ac = 16 − 52 = −36, and √(−36) = 6i.', 'x = (−4 ± 6i)/2.'], 'x = −2 ± 3i'],
        ],

        // ---- Exponential equations ----
        'alg2_exp_same_base' => [
            ['2^(x + 1) = 32', ['32 = 2⁵.', 'So x + 1 = 5.'], 'x = 4'],
            ['3^(2x) = 81', ['81 = 3⁴.', '2x = 4.'], 'x = 2'],
        ],
        'alg2_exp_match_bases' => [
            ['4^x = 8', ['4 = 2² and 8 = 2³.', '(2²)^x = 2^(2x). So 2x = 3.'], 'x = 3/2'],
            ['9^x = 1/3', ['9 = 3² and 1/3 = 3⁻¹.', '2x = −1.'], 'x = −1/2'],
        ],
        'alg2_exp_both' => [
            ['2^(3x) = 4^(x + 2)', ['4 = 2², so the right side is 2^(2(x + 2)) = 2^(2x + 4).', '3x = 2x + 4.'], 'x = 4'],
        ],
        'alg2_exp_growth' => [
            ['50 bacteria double every 3 hours. How many after 12 hours?', ['12 hours is 4 doublings.', '50 → 100 → 200 → 400 → 800. Or 50 × 2⁴.'], '800'],
            ['80 grams halve every 5 years. How many grams after 15 years?', ['15 years is 3 halvings.', '80 → 40 → 20 → 10.'], '10 grams'],
        ],

        // ---- Logarithms ----
        'alg2_log_meaning' => [
            ['log₂ 8', ['2 to what power is 8?', '2³ = 8.'], 'log₂ 8 = 3'],
            ['log₅ 1', ['Anything to the power 0 is 1.'], 'log₅ 1 = 0'],
        ],
        'alg2_log_fractions' => [
            ['log₂ (1/8)', ['2³ = 8, so 2⁻³ = 1/8.'], '−3'],
            ['log₄ 2', ['2 is the square root of 4, and a square root is the power 1/2.'], '1/2'],
            ['log₄ 8', ['4 = 2² and 8 = 2³. (2²)^x = 2³ means 2x = 3.'], '3/2'],
        ],
        'alg2_log_add' => [
            ['log₆ 4 + log₆ 9', ['Multiply the insides: log₆ 36.', '6² = 36.'], '2'],
        ],
        'alg2_log_subtract' => [
            ['log₂ 48 − log₂ 3', ['Divide the insides: log₂ 16.', '2⁴ = 16.'], '4'],
        ],
        'alg2_log_power' => [
            ['log₂ 8⁵', ['The 5 comes out in front: 5 × log₂ 8.', 'log₂ 8 = 3.'], '15'],
            ['log₅ x = 3. What is log₅ x⁴?', ['4 × log₅ x = 4 × 3.'], '12'],
            ['log₅ x = 8. What is log₅ √x?', ['√x is x^(1/2), so it is half of log₅ x.'], '4'],
        ],
        'alg2_log_solve' => [
            ['log₂ x = 5', ['x = 2⁵.'], 'x = 32'],
            ['log₃ (x + 1) = 2', ['x + 1 = 3² = 9.'], 'x = 8'],
            ['logₓ 64 = 3', ['x³ = 64.'], 'x = 4'],
        ],
        'alg2_log_change_base' => [
            ['log₈ 32', ['8 and 32 are both powers of 2, so use base 2.', 'log₂ 32 = 5 and log₂ 8 = 3.'], '5/3'],
            ['log₂ 3 × log₃ 8', ['The 3\'s cancel, like fractions: what is left is log₂ 8.'], '3'],
        ],

        // ---- Sequences and series ----
        'alg2_seq_arith_nth' => [
            ['3, 7, 11, 15, ... What is term 20?', ['The step is 4.', 'From term 1 to term 20 is 19 steps: 3 + 19 × 4.'], '79'],
        ],
        'alg2_seq_arith_sum' => [
            ['1 + 2 + 3 + ... + 100', ['100 terms. The average of the first and last is (1 + 100)/2 = 50.5.', '100 × 50.5.'], '5050'],
            ['2 + 5 + 8 + ... + 29', ['How many terms? (29 − 2)/3 = 9 steps, so 10 terms.', 'Average of first and last: (2 + 29)/2 = 15.5.', '10 × 15.5.'], '155'],
        ],
        'alg2_seq_geo_nth' => [
            ['3, 6, 12, ... What is term 8?', ['The ratio is 2.', 'Multiply by 2 seven times: 3 × 2⁷ = 3 × 128.'], '384'],
        ],
        'alg2_seq_geo_sum' => [
            ['1 + 2 + 4 + 8 + ... + 512', ['Add 1 more and everything collapses: 1 + 1 = 2, 2 + 2 = 4, ... up to 512 + 512 = 1024.', 'So the sum is 1 less than 1024.'], '1023'],
            ['The first 5 terms of 2, 6, 18, ...', ['First 2, ratio 3: 2 × (3⁵ − 1)/(3 − 1).', '2 × 242/2.'], '242'],
        ],
        'alg2_seq_infinite' => [
            ['8 + 4 + 2 + 1 + ...', ['First term 8, ratio 1/2.', '8/(1 − 1/2) = 8 ÷ 1/2.'], '16'],
            ['First term 12, ratio −1/3', ['12/(1 − (−1/3)) = 12 ÷ 4/3.', '12 × 3/4.'], '9'],
        ],
        'alg2_seq_sigma' => [
            ['Σ (2k + 1) for k = 1 to 4', ['k = 1 gives 3, k = 2 gives 5, k = 3 gives 7, k = 4 gives 9.', '3 + 5 + 7 + 9.'], '24'],
            ['A quicker way for long ones', ['The terms 3, 5, 7, ... are an arithmetic series.', 'Number of terms × the average of the first and last: 4 × (3 + 9)/2.'], '24'],
        ],

        // ---- Trigonometry ----
        'alg2_trig_sohcahtoa' => [
            ['Opposite 3, next to the angle 4, hypotenuse 5', ['sin A = opposite/hypotenuse = 3/5.', 'cos A = adjacent/hypotenuse = 4/5. (Adjacent is the side next to the angle that is not the hypotenuse.)', 'tan A = opposite/adjacent = 3/4.'], 'sin A = 3/5, cos A = 4/5, tan A = 3/4'],
        ],
        'alg2_trig_find_side' => [
            ['sin A = 3/5 and the hypotenuse is 20. Find the opposite side.', ['sin A = opposite/hypotenuse, so opposite/20 = 3/5.', 'opposite = 20 × 3/5.'], '12'],
        ],
        'alg2_trig_special' => [
            ['sin 30° and cos 30°', ['Cut an equilateral triangle of side 2 in half: the sides are 1, √3 and 2, and the 30° angle is opposite the 1.', 'sin 30° = 1/2. cos 30° = √3/2.'], 'sin 30° = 1/2, cos 30° = √3/2'],
            ['tan 60°', ['In the same triangle, the 60° angle is opposite the √3 and next to the 1.', 'Type it as sqrt(3).'], 'tan 60° = √3'],
            ['sin 45°', ['Half a square: sides 1, 1 and √2.', '1/√2, which is √2/2. Type it as sqrt(2)/2.'], 'sin 45° = √2/2'],
        ],
        'alg2_trig_radians' => [
            ['π/6 radians', ['π is 180°.', '180°/6.'], '30°'],
            ['150° in radians', ['150/180 = 5/6 of a half turn.'], '5π/6'],
        ],
        'alg2_trig_unit_circle' => [
            ['sin 150°', ['150° is 30° short of 180°, so it acts like 30°.', 'It is in the top half, where sine is positive.'], 'sin 150° = 1/2'],
            ['cos 240°', ['240° is 60° past 180°, so it acts like 60°: 1/2.', 'It is on the left side, where cosine is negative.'], 'cos 240° = −1/2'],
            ['tan 135°', ['It acts like 45°: 1.', 'Sine is positive there and cosine negative, so tangent (sine over cosine) is negative.'], 'tan 135° = −1'],
        ],
        'alg2_trig_pythagorean' => [
            ['A is acute and sin A = 3/5. What is cos A?', ['Draw a right triangle with opposite 3 and hypotenuse 5.', 'The missing side is √(25 − 9) = 4.'], 'cos A = 4/5'],
            ['A is between 90° and 180° and sin A = 3/5.', ['The triangle is the same, so the size is 4/5.', 'Between 90° and 180° cosine is negative.'], 'cos A = −4/5'],
        ],
        'alg2_trig_waves' => [
            ['y = 3 sin x + 2', ['sin x swings between −1 and 1, so 3 sin x swings between −3 and 3.', 'Adding 2 moves it all up.'], 'Largest y = 5, smallest y = −1'],
            ['y = sin(4x)', ['A plain sine wave repeats every 360°.', 'This one goes 4 times as fast: 360°/4.'], 'Period 90°'],
        ],
        'alg2_trig_cosine_law' => [
            ['Sides 5 and 8 with a 60° angle between them', ['c² = 25 + 64 − 2 × 5 × 8 × cos 60°.', 'cos 60° = 1/2, so that is 89 − 40 = 49.'], 'Third side = 7'],
            ['Sides 3 and 5 with a 120° angle between them', ['cos 120° = −1/2, so the last term is added: 9 + 25 + 15 = 49.'], 'Third side = 7'],
        ],
        'alg2_trig_area' => [
            ['Sides 6 and 10 with a 30° angle between them', ['½ × 6 × 10 × sin 30°.', '30 × 1/2.'], 'Area = 15'],
            ['Sides 4 and 6 with a 60° angle between them', ['½ × 4 × 6 × sin 60° = 12 × √3/2.', 'Type it as 6sqrt(3).'], 'Area = 6√3'],
        ],

        // ---- Matrices ----
        'alg2_mat_entry' => [
            ['Rows [ 4 7 1 ] and [ 0 5 9 ]: row 2, column 3', ['Row 2 is [ 0 5 9 ].', 'Its third number is 9.'], '9'],
        ],
        'alg2_mat_add' => [
            ['[ 2 3 ] [ 1 4 ] plus [ 1 0 ] [ 5 2 ]', ['Top row: 2 + 1 = 3 and 3 + 0 = 3.', 'Bottom row: 1 + 5 = 6 and 4 + 2 = 6.'], 'Rows [ 3 3 ] and [ 6 6 ]'],
        ],
        'alg2_mat_scalar' => [
            ['3 times the matrix with rows [ 2 −1 ] and [ 0 4 ]', ['Multiply every entry by 3.'], 'Rows [ 6 −3 ] and [ 0 12 ]'],
        ],
        'alg2_mat_det' => [
            ['Rows [ 2 3 ] and [ 1 4 ]', ['Multiply down the diagonal: 2 × 4 = 8.', 'Multiply up the other diagonal: 3 × 1 = 3.', '8 − 3.'], 'Determinant = 5'],
        ],
        'alg2_mat_vector' => [
            ['Rows [ 2 3 ] and [ 1 4 ], times the column 5, 2', ['Top: 2 × 5 + 3 × 2 = 16.', 'Bottom: 1 × 5 + 4 × 2 = 13.'], 'The column 16, 13'],
        ],
        'alg2_mat_multiply' => [
            ['Rows [ 1 2 ] [ 3 4 ] times rows [ 5 6 ] [ 7 8 ]', ['Row 1, column 1: row [ 1 2 ] times column 5, 7: 5 + 14 = 19.', 'Row 1, column 2: row [ 1 2 ] times column 6, 8: 6 + 16 = 22.', 'Row 2, column 1: 15 + 28 = 43. Row 2, column 2: 18 + 32 = 50.'], 'Rows [ 19 22 ] and [ 43 50 ]'],
        ],
        'alg2_mat_inverse' => [
            ['Rows [ 3 2 ] and [ 1 1 ]', ['Determinant: 3 × 1 − 2 × 1 = 1.', 'Swap the 3 and the 1 on the diagonal. Change the signs of the other two.', 'Divide by the determinant, which is 1.'], 'Rows [ 1 −2 ] and [ −1 3 ]'],
        ],
        'alg2_mat_singular' => [
            ['Rows [ k 6 ] and [ 2 3 ] have no inverse', ['The determinant is 3k − 12.', 'Set it to 0: 3k = 12.'], 'k = 4'],
        ],

        // ---- Conic sections ----
        'alg2_con_circle_center' => [
            ['(x − 2)² + (y + 3)² = 25', ['x − 2 gives h = 2. y + 3 is y − (−3), so k = −3.', 'r² = 25.'], 'Center (2, −3), radius 5'],
        ],
        'alg2_con_circle_complete' => [
            ['x² + y² − 4x + 6y − 12 = 0', ['x² − 4x = (x − 2)² − 4, and y² + 6y = (y + 3)² − 9.', '(x − 2)² + (y + 3)² − 13 − 12 = 0.', '(x − 2)² + (y + 3)² = 25.'], 'Center (2, −3), radius 5'],
        ],
        'alg2_con_focus' => [
            ['x² = 12y', ['4p = 12, so p = 3.', 'The parabola opens upward and the focus is 3 above the vertex.'], 'Focus (0, 3)'],
            ['y² = −8x', ['4p = −8, so p = −2.', 'The y is squared, so it opens sideways: to the left, since p is negative.'], 'Focus (−2, 0)'],
        ],
        'alg2_con_directrix' => [
            ['x² = 12y', ['p = 3, so the focus is at (0, 3).', 'The directrix is the same distance on the other side of the vertex.', 'Every point of a parabola is as far from the focus as from the directrix.'], 'Directrix: y = −3'],
        ],
        'alg2_con_focus_fraction' => [
            ['y = x²/8', ['That is x² = 8y, so 4p = 8.'], 'Focus (0, 2), directrix y = −2'],
            ['y = 2x²', ['That is x² = (1/2)y, so 4p = 1/2.', 'p = 1/8.'], 'Focus (0, 1/8), directrix y = −1/8'],
        ],
        'alg2_con_parabola_moved' => [
            ['(x − 2)² = 8(y − 1)', ['The vertex is (2, 1), and 4p = 8, so p = 2.', 'x is squared, so it opens upward: the focus is 2 above the vertex.', 'The directrix is 2 below the vertex.'], 'Focus (2, 3), directrix y = −1'],
        ],
        'alg2_con_ellipse_axes' => [
            ['x²/25 + y²/9 = 1', ['Put y = 0: x² = 25, so it crosses the x-axis at ±5.', 'Put x = 0: y² = 9, so it crosses the y-axis at ±3.', 'The long way across is 10 and the short way is 6.'], 'Major axis 10, minor axis 6'],
        ],
        'alg2_con_ellipse_foci' => [
            ['x²/25 + y²/9 = 1', ['c² = 25 − 9 = 16, so c = 4.', 'The foci are on the longer axis, at (4, 0) and (−4, 0): 8 apart.', 'From any point on the ellipse the two distances to the foci add up to the major axis, 10.'], 'Foci 4 from the center'],
        ],
        'alg2_con_hyperbola' => [
            ['x²/9 − y²/16 = 1', ['Put y = 0: x² = 9, so it crosses the x-axis at ±3. (It never crosses the y-axis.)', 'c² = 9 + 16 = 25, so the foci are 5 from the center.', 'Far away it follows the lines y = ±(4/3)x.'], 'Crosses at ±3, foci at ±5, asymptote slopes ±4/3'],
        ],

        // ---- Contest algebra ----
        'alg2_ct_reciprocal' => [
            ['x + 1/x = 5. What is x² + 1/x²?', ['Square both sides: x² + 2 + 1/x² = 25. (The middle term is 2 × x × 1/x = 2.)', 'Subtract 2.'], '23'],
            ['x − 1/x = 3', ['Squaring gives x² − 2 + 1/x² = 9, so here you add 2.'], 'x² + 1/x² = 11'],
        ],
        'alg2_ct_sum_product' => [
            ['x + y = 7 and xy = 10. What is x² + y²?', ['(x + y)² = x² + 2xy + y², so 49 = x² + y² + 20.'], 'x² + y² = 29'],
            ['The same x and y. What is (x − y)²?', ['(x − y)² = (x + y)² − 4xy = 49 − 40.'], '(x − y)² = 9'],
            ['And x³ + y³?', ['x³ + y³ = (x + y)³ − 3xy(x + y) = 343 − 210.'], 'x³ + y³ = 133'],
        ],
        'alg2_ct_rectangle' => [
            ['xy + 2x + 3y = 15, with x and y positive whole numbers', ['(x + 3)(y + 2) = xy + 2x + 3y + 6. So add 6 to both sides: (x + 3)(y + 2) = 21.', 'x + 3 is at least 4 and y + 2 is at least 3. The only way to make 21 is 7 × 3.', 'x + 3 = 7 and y + 2 = 3.'], 'x = 4, y = 1'],
        ],
        'alg2_ct_vieta' => [
            ['r and s are the solutions of x² − 5x + 3 = 0. What is r² + s²?', ['r + s = 5 and rs = 3. There is no need to solve.', 'r² + s² = (r + s)² − 2rs = 25 − 6.'], '19'],
            ['The same r and s. What is 1/r + 1/s?', ['Add the fractions: (r + s)/(rs).'], '5/3'],
        ],
        'alg2_ct_factorial' => [
            ['12!/10!', ['12! = 12 × 11 × 10!, so the 10! cancels.', '12 × 11.'], '132'],
            ['How many ways to choose 3 things from 7?', ['7!/(3! × 4!) = (7 × 6 × 5)/(3 × 2 × 1).', '210/6.'], '35'],
        ],
        'alg2_ct_binomial' => [
            ['The coefficient of x² in (x + 1)⁵', ['Choose which 2 of the 5 brackets give an x: 5 choose 2 = 10.', 'The other brackets give 1 each.'], '10'],
            ['The coefficient of x³ in (x + 2)⁴', ['4 choose 3 = 4.', 'The one bracket left gives a 2: 4 × 2.'], '8'],
        ],
        'alg2_ct_coefficients' => [
            ['The sum of the coefficients of (2x + 1)⁴', ['Putting x = 1 into any polynomial adds up its coefficients.', '(2 + 1)⁴ = 3⁴.'], '81'],
            ['Its constant term', ['Put x = 0: 1⁴.'], '1'],
        ],
    ];

    /** @return array<int,array{question:string,steps:string[],answer:string}> none for a key that is not a level */
    public static function examplesFor(string $skill): array {
        return array_map(
            static fn(array $example): array => ['question' => $example[0], 'steps' => $example[1], 'answer' => $example[2]],
            self::LESSONS[$skill] ?? []
        );
    }
}
