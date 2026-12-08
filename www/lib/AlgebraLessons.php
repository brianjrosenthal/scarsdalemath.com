<?php
declare(strict_types=1);

require_once __DIR__ . '/AlgebraSkills.php';

/**
 * Algebra: what the "Learn this skill" page of each level says, under the
 * skill's own 'trick' (AlgebraSkills::SKILLS). Every level has an entry.
 *
 * key => worked examples, each [the question, the steps one line each, the answer].
 */
final class AlgebraLessons {

    public const LESSONS = [
        // ---- Expressions ----
        'alg_plug_in' => [
            ['If x = 4, what is x + 9?', ['Write the sum again with 4 where the x was: 4 + 9.', 'Now it is ordinary arithmetic.'], 'x + 9 = 13'],
            ['If x = 5, what is 12 − x?', ['Put 5 where the x is: 12 − 5.'], '12 − x = 7'],
        ],
        'alg_coefficient' => [
            ['If x = 5, what is 3x?', ['3x is short for 3 × x. The × sign is left out because it looks too much like the letter x.', 'Put 5 in for x: 3 × 5.'], '3x = 15'],
            ['If x = 7, what is 6x?', ['6 × 7.', 'Careful: it is not 67. The number and the letter are multiplied, not written side by side.'], '6x = 42'],
        ],
        'alg_two_step_plug' => [
            ['If x = 4, what is 2x + 3?', ['Multiply first: 2 × 4 = 8.', 'Then add: 8 + 3.'], '2x + 3 = 11'],
            ['If x = 6, what is 5x − 4?', ['Multiply first: 5 × 6 = 30.', 'Then subtract: 30 − 4.'], '5x − 4 = 26'],
        ],
        'alg_square_plug' => [
            ['If x = 3, what is x² + 1?', ['x² is x times x: 3 × 3 = 9.', 'Then add 1.'], 'x² + 1 = 10'],
            ['If x = 5, what is 2x²?', ['Square first: 5 × 5 = 25.', 'Then multiply by 2. (Only the x is squared, not the 2.)'], '2x² = 50'],
        ],
        'alg_like_terms' => [
            ['3x + 4x = ?x', ['Think of x as a bag of marbles. 3 bags and 4 more bags make 7 bags.'], '3x + 4x = 7x'],
            ['7x − x = ?x', ['A plain x is 1x.', '7 bags take away 1 bag is 6 bags.'], '7x − x = 6x'],
        ],

        // ---- One-step equations ----
        'alg_undo_add' => [
            ['x + 8 = 15', ['Something plus 8 makes 15. To get x alone, take 8 away from both sides.', 'x + 8 − 8 = 15 − 8.'], 'x = 7'],
            ['Check it', ['Put 7 back in: 7 + 8 = 15. It works, so the answer is right. You can always check an equation this way.'], '7 + 8 = 15'],
        ],
        'alg_undo_subtract' => [
            ['x − 6 = 9', ['Something had 6 taken away and 9 is left. Add 6 back to both sides.', 'x − 6 + 6 = 9 + 6.'], 'x = 15'],
            ['12 − x = 7', ['Here x is the amount taken away. 12 take away what leaves 7?', '12 − 7 = 5.'], 'x = 5'],
        ],
        'alg_undo_multiply' => [
            ['4x = 28', ['4 times something is 28. Divide both sides by 4.', '28 ÷ 4 = 7.'], 'x = 7'],
        ],
        'alg_undo_divide' => [
            ['x/3 = 7', ['Something divided by 3 is 7. Multiply both sides by 3.', '7 × 3 = 21.'], 'x = 21'],
        ],
        'alg_one_step_mix' => [
            ['x − 9 = 4, then 5x = 45', ['First one: 9 was subtracted, so add 9. x = 13.', 'Second one: x was multiplied by 5, so divide by 5. x = 9.', 'Each time, ask "what was done to x?" and do the opposite.'], 'x = 13, and x = 9'],
        ],

        // ---- Two-step equations ----
        'alg_times_plus' => [
            ['2x + 3 = 11', ['x was multiplied by 2, and then 3 was added. Undo the last thing first.', 'Take away 3 from both sides: 2x = 8.', 'Divide both sides by 2.'], 'x = 4'],
        ],
        'alg_times_minus' => [
            ['3x − 4 = 11', ['x was multiplied by 3, and then 4 was taken away. Undo the last thing first.', 'Add 4 to both sides: 3x = 15.', 'Divide both sides by 3.'], 'x = 5'],
        ],
        'alg_divide_plus' => [
            ['x/2 + 3 = 7', ['Take away 3 from both sides: x/2 = 4.', 'Multiply both sides by 2.'], 'x = 8'],
            ['x/4 − 1 = 2', ['Add 1 to both sides: x/4 = 3.', 'Multiply both sides by 4.'], 'x = 12'],
        ],
        'alg_brackets' => [
            ['2(x + 3) = 14', ['2 times the bracket is 14, so the bracket is 14 ÷ 2 = 7.', 'x + 3 = 7.', 'Take away 3.'], 'x = 4'],
        ],
        'alg_think_number' => [
            ['I double a number and add 3. I get 11.', ['The last thing done was "add 3", so undo that first: 11 − 3 = 8.', 'Before that the number was doubled, so halve: 8 ÷ 2.'], 'The number is 4'],
            ['I add 3 to a number, then double it. I get 14.', ['The last thing done was doubling, so halve first: 14 ÷ 2 = 7.', 'Before that 3 was added: 7 − 3.'], 'The number is 4'],
        ],

        // ---- Negative numbers ----
        'alg_below_zero' => [
            ['3 − 7', ['Start at 3 on the number line and go back 7. Three steps reach 0, and there are 4 more to go.', 'A quick way: 7 − 3 = 4, and the answer is below zero.'], '3 − 7 = −4'],
        ],
        'alg_add_negatives' => [
            ['−4 + 9', ['Start at −4 and go up 9. Four steps reach 0, and 5 more are left.'], '−4 + 9 = 5'],
            ['5 − (−2)', ['Taking away a debt of 2 makes you 2 richer. Two minus signs together make a plus.', '5 + 2.'], '5 − (−2) = 7'],
            ['4 + (−7)', ['Adding a negative is the same as subtracting: 4 − 7.'], '4 + (−7) = −3'],
        ],
        'alg_multiply_negatives' => [
            ['−3 × 4', ['Multiply the numbers: 3 × 4 = 12.', 'One negative and one positive: the signs are different, so the answer is negative.'], '−3 × 4 = −12'],
            ['−5 × (−2)', ['5 × 2 = 10.', 'Both are negative: the signs are the same, so the answer is positive.'], '−5 × (−2) = 10'],
            ['−12 ÷ 3', ['Dividing follows the same rule. 12 ÷ 3 = 4, and the signs are different.'], '−12 ÷ 3 = −4'],
        ],
        'alg_negative_answers' => [
            ['x + 9 = 4', ['Take 9 away from both sides, as always: x = 4 − 9.'], 'x = −5'],
            ['3x = −12', ['Divide both sides by 3: −12 ÷ 3.'], 'x = −4'],
        ],

        // ---- Harder equations ----
        'alg_distribute' => [
            ['3(x + 4) = 3x + ?', ['3 lots of (x + 4) is 3 lots of x and 3 lots of 4.', '3 × x = 3x, and 3 × 4 = 12.'], '3(x + 4) = 3x + 12'],
            ['2(5x + 3) = ?x + 6', ['2 × 5x = 10x, and 2 × 3 = 6.'], '2(5x + 3) = 10x + 6'],
        ],
        'alg_combine_solve' => [
            ['2x + 3x = 20', ['Add up the x\'s: 2x + 3x = 5x.', '5x = 20. Divide by 5.'], 'x = 4'],
            ['4x + 5 + 2x = 23', ['The x\'s together: 4x + 2x = 6x. So 6x + 5 = 23.', 'Take away 5: 6x = 18. Divide by 6.'], 'x = 3'],
        ],
        'alg_both_sides' => [
            ['5x = 3x + 8', ['There are x\'s on both sides. Take 3x away from both sides.', '5x − 3x = 2x, so 2x = 8.', 'Divide by 2.'], 'x = 4'],
        ],
        'alg_both_sides_two' => [
            ['4x + 1 = 2x + 9', ['Take 2x away from both sides: 2x + 1 = 9.', 'Take 1 away from both sides: 2x = 8.', 'Divide by 2.'], 'x = 4'],
        ],

        // ---- Rules and lines ----
        'alg_machine' => [
            ['y = 2x + 1. When x = 4, y = ?', ['The rule is "double it and add 1". Put 4 in.', '2 × 4 + 1 = 9.'], 'y = 9'],
        ],
        'alg_table' => [
            ['1 → 3, 2 → 5, 3 → 7, 4 → ?', ['The outputs go up by 2 each time, so the next one is 7 + 2.'], '4 → 9'],
            ['The same table: 10 → ?', ['Up by 2 each time means the rule has 2x in it. 2 × 1 = 2, but the table says 3, so the rule is 2x + 1.', '2 × 10 + 1.'], '10 → 21'],
        ],
        'alg_machine_back' => [
            ['y = 2x + 1. When y = 9, x = ?', ['Put 9 in for y: 9 = 2x + 1.', 'This is a two-step equation. Take away 1: 2x = 8. Divide by 2.'], 'x = 4'],
        ],
        'alg_slope' => [
            ['From (1, 2) to (3, 8)', ['How far up? y goes from 2 to 8: up 6.', 'How far across? x goes from 1 to 3: across 2.', 'Up divided by across: 6 ÷ 2.'], 'slope = 3'],
            ['From (0, 5) to (2, 1)', ['y goes from 5 to 1: that is down 4, so −4.', 'x goes across 2. −4 ÷ 2.', 'A line going downhill has a negative slope.'], 'slope = −2'],
        ],
        'alg_inequality' => [
            ['x + 3 > 7. Smallest whole number x?', ['Solve it like an equation: x > 4.', 'x must be more than 4. 4 itself does not count, so the smallest whole number is 5.'], 'x = 5'],
            ['3x < 14. Largest whole number x?', ['3 × 4 = 12 is less than 14. 3 × 5 = 15 is too big.'], 'x = 4'],
            ['x + 3 ≥ 7. Smallest whole number x?', ['≥ means "more than or equal to". x ≥ 4, and this time 4 does count.'], 'x = 4'],
        ],

        // ---- Exponents ----
        'alg_powers' => [
            ['2⁵', ['Five 2s multiplied together: 2 × 2 × 2 × 2 × 2.', 'Double as you go: 2, 4, 8, 16, 32.', 'It is not 2 × 5.'], '2⁵ = 32'],
            ['10⁴', ['Four 10s multiplied: a 1 with four zeros.'], '10⁴ = 10,000'],
        ],
        'alg_zero_one' => [
            ['9¹', ['One 9, multiplied by nothing else.'], '9¹ = 9'],
            ['7⁰', ['Look at the pattern going down: 7³ = 343, 7² = 49, 7¹ = 7. Each step divides by 7.', 'One more step: 7 ÷ 7 = 1.'], '7⁰ = 1'],
        ],
        'alg_multiply_powers' => [
            ['x² · x³ = xⁿ', ['x² is x · x. x³ is x · x · x.', 'Together that is five x\'s multiplied: 2 + 3 = 5.'], 'x² · x³ = x⁵, so n = 5'],
            ['x · x⁴ = xⁿ', ['A plain x is x¹. 1 + 4 = 5.'], 'n = 5'],
        ],
        'alg_divide_powers' => [
            ['x⁷ ÷ x³ = xⁿ', ['Seven x\'s on top and three underneath. Three of them cancel, leaving 7 − 3 = 4.'], 'x⁷ ÷ x³ = x⁴, so n = 4'],
        ],
        'alg_power_power' => [
            ['(x²)³ = xⁿ', ['Three lots of x²: x² · x² · x².', 'Add the exponents: 2 + 2 + 2, which is 2 × 3.'], '(x²)³ = x⁶, so n = 6'],
        ],
        'alg_negative_exponents' => [
            ['2⁻³ = 1/n', ['Follow the pattern down: 2² = 4, 2¹ = 2, 2⁰ = 1. Each step divides by 2.', 'Keep going: 2⁻¹ = 1/2, 2⁻² = 1/4, 2⁻³ = 1/8.', 'So 2⁻³ is 1 over 2³.'], '2⁻³ = 1/8, so n = 8'],
        ],
        'alg_find_exponent' => [
            ['2ⁿ = 32', ['Count the doublings: 2, 4, 8, 16, 32.', 'That took five 2s.'], 'n = 5'],
            ['10ⁿ = 1,000', ['Count the zeros.'], 'n = 3'],
        ],

        // ---- Two unknowns ----
        'alg_sum_difference' => [
            ['x + y = 10 and x − y = 2', ['Add the two equations. On the left, + y and − y cancel: 2x. On the right, 10 + 2 = 12.', '2x = 12, so x = 6.', 'Then y is what is left: 6 + y = 10.'], 'x = 6 and y = 4'],
        ],
        'alg_substitution' => [
            ['y = 2x and x + y = 12', ['The first equation says y is the same as 2x. Swap it in: x + 2x = 12.', '3x = 12, so x = 4.', 'y = 2 × 4.'], 'x = 4 and y = 8'],
        ],
        'alg_substitution_two' => [
            ['y = x + 3 and 2x + y = 12', ['Swap x + 3 in for y: 2x + x + 3 = 12.', '3x + 3 = 12, so 3x = 9 and x = 3.', 'Go back for y: y = 3 + 3.'], 'x = 3 and y = 6'],
        ],
        'alg_elimination_add' => [
            ['2x + y = 11 and x − y = 1', ['Add the equations. + y and − y cancel.', '2x + x = 3x, and 11 + 1 = 12. So 3x = 12 and x = 4.', 'Put x = 4 in the second one: 4 − y = 1.'], 'x = 4 and y = 3'],
        ],
        'alg_elimination_subtract' => [
            ['3x + y = 14 and x + y = 6', ['Both have + y. Subtract the second equation from the first and the y\'s cancel.', '3x − x = 2x, and 14 − 6 = 8. So 2x = 8 and x = 4.', 'Put x = 4 in the second one: 4 + y = 6.'], 'x = 4 and y = 2'],
        ],
        'alg_two_numbers' => [
            ['Two numbers add to 20. One is 4 more than the other.', ['Take the extra 4 away: 20 − 4 = 16. Now the two numbers would be equal.', 'Half of 16 is 8. That is the smaller one.', 'The larger is 8 + 4.'], 'The numbers are 8 and 12'],
            ['Two numbers add to 15. One is twice the other.', ['Call the smaller one x. The other is 2x.', 'x + 2x = 15, so 3x = 15.'], 'The numbers are 5 and 10'],
        ],

        // ---- Quadratics: multiplying and factoring ----
        'alg_square_equations' => [
            ['x² = 49', ['What number times itself is 49?', '7 × 7 = 49. (−7 works too, because −7 × −7 = 49. Here you are asked for the positive one.)'], 'x = 7'],
            ['2x² = 50', ['Divide by 2 first: x² = 25.'], 'x = 5'],
        ],
        'alg_foil' => [
            ['(x + 2)(x + 3)', ['Each part of the first bracket multiplies each part of the second.', 'x · x = x². x · 3 = 3x. 2 · x = 2x. 2 · 3 = 6.', 'Put the x\'s together: 3x + 2x = 5x.'], '(x + 2)(x + 3) = x² + 5x + 6'],
            ['The shortcut', ['The middle number is the two numbers added: 2 + 3 = 5.', 'The last number is the two numbers multiplied: 2 × 3 = 6.'], 'x² + 5x + 6'],
        ],
        'alg_square_bracket' => [
            ['(x + 4)²', ['It means (x + 4)(x + 4).', 'Middle: 4 + 4 = 8, which is double 4. End: 4 × 4 = 16.', 'It is not just x² + 16. Do not forget the middle.'], '(x + 4)² = x² + 8x + 16'],
        ],
        'alg_diff_squares_expand' => [
            ['(x + 5)(x − 5)', ['x · x = x². x · (−5) = −5x. 5 · x = 5x. 5 · (−5) = −25.', 'The −5x and the 5x cancel.'], '(x + 5)(x − 5) = x² − 25'],
        ],
        'alg_factor' => [
            ['x² + 5x + 6 = (x + 2)(x + ?)', ['Factoring is multiplying brackets, backwards.', 'You need two numbers that multiply to 6 and add to 5.', '2 and 3: 2 × 3 = 6 and 2 + 3 = 5.'], 'x² + 5x + 6 = (x + 2)(x + 3)'],
        ],
        'alg_factor_signs' => [
            ['x² − x − 6 = (x − 3)(x + ?)', ['Two numbers that multiply to −6 and add to −1.', 'A negative product means one is negative and one positive: −3 and 2.', '−3 × 2 = −6 and −3 + 2 = −1.'], 'x² − x − 6 = (x − 3)(x + 2)'],
            ['x² − 7x + 10 = (x − 2)(x − ?)', ['Multiply to +10 and add to −7: both must be negative. −2 and −5.'], 'x² − 7x + 10 = (x − 2)(x − 5)'],
        ],
        'alg_factor_diff_squares' => [
            ['x² − 49', ['49 is 7². So this is a square minus a square.', 'One bracket with +, one with −.'], 'x² − 49 = (x + 7)(x − 7)'],
            ['4x² − 9', ['4x² is (2x)² and 9 is 3².'], '4x² − 9 = (2x + 3)(2x − 3)'],
        ],

        // ---- Factoring by grouping ----
        'alg_common_factor' => [
            ['6x + 9', ['What is the biggest number that divides both 6 and 9? It is 3.', '6x = 3 · 2x, and 9 = 3 · 3.', 'Pull the 3 out in front.'], '6x + 9 = 3(2x + 3)'],
        ],
        'alg_factor_x' => [
            ['x² + 5x', ['x² is x · x, and 5x is 5 · x. Both have an x.', 'Pull one x out in front.'], 'x² + 5x = x(x + 5)'],
            ['3x² + 6x', ['Both terms have a 3 and an x: 3x · x and 3x · 2.'], '3x² + 6x = 3x(x + 2)'],
        ],
        'alg_group_four' => [
            ['x³ + 2x² + 3x + 6', ['Make two pairs: (x³ + 2x²) and (3x + 6).', 'Factor each pair: x²(x + 2) and 3(x + 2).', 'Both have (x + 2). Pull it out: (x + 2) times what is left, x² + 3.'], 'x³ + 2x² + 3x + 6 = (x + 2)(x² + 3)'],
        ],
        'alg_group_two_letters' => [
            ['xy + 2x + 3y + 6', ['Make two pairs: (xy + 2x) and (3y + 6).', 'Factor each pair: x(y + 2) and 3(y + 2).', 'Both have (y + 2). Pull it out.'], 'xy + 2x + 3y + 6 = (x + 3)(y + 2)'],
        ],
        'alg_split_middle' => [
            ['Two numbers multiply to 6 and add to 7.', ['List pairs that multiply to 6: 1 and 6, 2 and 3.', 'Which pair adds to 7? 1 and 6.'], 'The numbers are 1 and 6'],
            ['Why this matters: 2x² + 7x + 3', ['a × c is 2 × 3 = 6, and b is 7. The numbers are 6 and 1.', 'Split the middle term with them: 2x² + 6x + x + 3.', 'Now group: 2x(x + 3) + 1(x + 3).'], '2x² + 7x + 3 = (2x + 1)(x + 3)'],
            ['Two numbers multiply to −12 and add to 1.', ['A negative product: one of each sign. 4 and −3 work: 4 × −3 = −12 and 4 − 3 = 1.'], 'The numbers are 4 and −3'],
        ],
        'alg_factor_leading' => [
            ['2x² + 7x + 3 = (2x + 1)(x + ?)', ['a × c = 6 and b = 7: the numbers are 6 and 1.', 'Split: 2x² + 6x + x + 3. Group: 2x(x + 3) + 1(x + 3).'], '2x² + 7x + 3 = (2x + 1)(x + 3)'],
            ['A quick check', ['The last numbers of the brackets must multiply to the plain number: 1 × 3 = 3.'], '? = 3'],
        ],
        'alg_factor_harder' => [
            ['6x² + 7x + 2 = (2x + 1)(3x + ?)', ['The first terms give 2x · 3x = 6x². Good.', 'The last terms must multiply to 2: 1 × ? = 2, so ? = 2.', 'Check the middle: 2x · 2 + 1 · 3x = 4x + 3x = 7x.'], '6x² + 7x + 2 = (2x + 1)(3x + 2)'],
        ],

        // ---- Quadratics: solving ----
        'alg_zero_product' => [
            ['(x − 3)(x − 5) = 0', ['Two things multiply to 0 only when one of them is 0.', 'x − 3 = 0 gives x = 3. x − 5 = 0 gives x = 5.'], 'x = 3 or x = 5'],
            ['(x + 2)(x − 4) = 0', ['x + 2 = 0 gives x = −2. x − 4 = 0 gives x = 4.', 'The sign flips: (x + 2) gives −2.'], 'x = −2 or x = 4'],
        ],
        'alg_solve_factoring' => [
            ['x² − 7x + 10 = 0', ['Factor: two numbers that multiply to 10 and add to −7 are −2 and −5.', '(x − 2)(x − 5) = 0.', 'So x = 2 or x = 5.'], 'x = 2 or x = 5'],
        ],
        'alg_solve_negative' => [
            ['x² + x − 6 = 0', ['Multiply to −6 and add to 1: 3 and −2.', '(x + 3)(x − 2) = 0.', 'x + 3 = 0 gives x = −3. x − 2 = 0 gives x = 2.'], 'x = −3 or x = 2'],
        ],
        'alg_no_constant' => [
            ['x² − 6x = 0', ['Both terms have an x. Pull it out: x(x − 6) = 0.', 'Either x = 0, or x − 6 = 0.'], 'x = 0 or x = 6'],
            ['A warning', ['Do not divide both sides by x. That throws away the solution x = 0.'], 'Factor instead'],
        ],
        'alg_sum_product' => [
            ['x² − 7x + 10 = 0', ['The solutions are 2 and 5.', 'They add to 7, the middle number with its sign flipped. They multiply to 10, the last number.', 'So you can read the sum and the product straight from the equation, without solving it.'], 'Sum = 7, product = 10'],
        ],
        'alg_complete_square' => [
            ['x² + 6x + ? is a perfect square', ['(x + 3)² = x² + 6x + 9. The 6 is double the 3, and the 9 is 3 squared.', 'So halve the 6 to get 3, then square it.'], 'x² + 6x + 9 = (x + 3)²'],
        ],

        // ---- The quadratic formula ----
        'alg_abc' => [
            ['2x² − 5x + 3 = 0', ['a is the number with x²: 2.', 'b is the number with x, and its sign comes too: −5.', 'c is the plain number: 3.'], 'a = 2, b = −5, c = 3'],
            ['x² − x − 6 = 0', ['No number in front means 1. So a = 1 and b = −1.'], 'a = 1, b = −1, c = −6'],
        ],
        'alg_discriminant' => [
            ['x² + 5x + 6 = 0', ['a = 1, b = 5, c = 6.', 'b² = 25. 4ac = 4 × 1 × 6 = 24.', '25 − 24.'], 'b² − 4ac = 1'],
            ['2x² + 3x − 2 = 0', ['b² = 9. 4ac = 4 × 2 × (−2) = −16.', '9 − (−16) = 9 + 16. Watch the signs.'], 'b² − 4ac = 25'],
        ],
        'alg_how_many' => [
            ['x² + 2x + 5 = 0', ['b² − 4ac = 4 − 20 = −16.', 'It is negative, and no real number has a negative square, so the square root in the formula cannot be taken.'], 'No solutions'],
            ['x² + 6x + 9 = 0', ['b² − 4ac = 36 − 36 = 0.', '± 0 changes nothing, so both answers are the same one.'], 'One solution'],
            ['x² + 5x + 6 = 0', ['b² − 4ac = 25 − 24 = 1, which is positive.'], 'Two solutions'],
        ],
        'alg_simplify_roots' => [
            ['√12', ['12 = 4 × 3, and 4 is a square.', '√12 = √4 × √3 = 2√3.'], '√12 = 2√3'],
            ['√50', ['50 = 25 × 2.'], '√50 = 5√2'],
        ],
        'alg_formula_whole' => [
            ['x² − 5x + 6 = 0', ['a = 1, b = −5, c = 6. So −b = 5.', 'b² − 4ac = 25 − 24 = 1, and √1 = 1.', 'x = (5 + 1)/2 = 3, or x = (5 − 1)/2 = 2.'], 'x = 3 or x = 2'],
        ],
        'alg_formula_fractions' => [
            ['2x² − 5x + 2 = 0', ['a = 2, b = −5, c = 2. So −b = 5 and 2a = 4.', 'b² − 4ac = 25 − 16 = 9, and √9 = 3.', 'x = (5 + 3)/4 = 2, or x = (5 − 3)/4 = 2/4 = 1/2.'], 'x = 2 or x = 1/2'],
        ],
        'alg_formula_roots' => [
            ['x² − 4x + 1 = 0', ['a = 1, b = −4, c = 1. So −b = 4 and 2a = 2.', 'b² − 4ac = 16 − 4 = 12. That is not a square, so the root stays: √12 = 2√3.', 'x = (4 ± 2√3)/2 = 2 ± √3.', 'The larger one uses +. Type it as 2+sqrt(3).'], 'x = 2 + √3 or x = 2 − √3'],
        ],
        'alg_formula_full' => [
            ['x² + 3x + 1 = 0', ['a = 1, b = 3, c = 1. So −b = −3 and 2a = 2.', 'b² − 4ac = 9 − 4 = 5.', 'x = (−3 ± √5)/2. Nothing simplifies.', 'The larger one uses +. Type it as (-3+sqrt(5))/2.'], 'x = (−3 + √5)/2 or x = (−3 − √5)/2'],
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
