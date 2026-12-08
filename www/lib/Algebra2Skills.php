<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/AlgebraSkills.php';

/**
 * Algebra II: the levels, and the problems made for them.
 *
 * The second algebra course (AlgebraCourses), built exactly like the first
 * (AlgebraSkills): one level per skill, in the order of SKILLS, a round of ten
 * timed problems each, dealt and timed by LightningManagement and filed in
 * lightning_rounds under the skill's key. Every key here starts with PREFIX,
 * which no other skill's key does. Unlike Algebra, every level is open from
 * the start.
 *
 * TO ADD A LEVEL: add an entry to SKILLS (with its 'unit', one of UNITS), a
 * private static method gen_{key without the prefix}() and an Algebra2Lessons
 * entry. Never rename or reuse a key: recorded times are filed under it.
 *
 * A problem is the same array as an AlgebraSkills one: 'number' (a whole
 * number, maybe negative) or 'value' (a fraction or an expression with a
 * square root, read by LightningSkills::normalizeValue()). Every answer is one
 * thing to type, so a question with two answers asks for one of them.
 *
 * How things are written: an exponent that is a plain number is raised (x²);
 * any other is written with ^ and brackets (2^(x + 1), 8^(2/3)). A log's base
 * is lowered (log₂ 8). A matrix is written a row to a line: [ 2 −3 ].
 */
final class Algebra2Skills {

    /** Every Algebra II key starts with this, which no lightning, algebra or puzzle game skill does. */
    public const PREFIX = 'alg2_';

    /** The units, in order. Every skill names one as its 'unit'. */
    public const UNITS = [
        'functions' => 'Functions',
        'lines' => 'Lines',
        'absolute' => 'Absolute value and inequalities',
        'systems' => 'Systems',
        'parabolas' => 'Parabolas',
        'polynomials' => 'Polynomials',
        'rational' => 'Rational expressions',
        'radicals' => 'Roots and fraction exponents',
        'complex' => 'Complex numbers',
        'exponential' => 'Exponential equations',
        'logs' => 'Logarithms',
        'sequences' => 'Sequences and series',
        'trig' => 'Trigonometry',
        'matrices' => 'Matrices',
        'conics' => 'Conic sections',
        'contest' => 'Contest algebra',
    ];

    /**
     * key => what it is, in the order the levels are listed (a unit's skills together, units in the order of UNITS).
     * 'trick' is the one thing to know, shown on the level's page.
     * @var array<string,array{unit:string,title:string,trick:string}>
     */
    public const SKILLS = [
        // ---- Functions ----
        'alg2_fx_notation' => ['unit' => 'functions', 'title' => 'Function notation',
            'trick' => 'f(5) means: put 5 wherever the rule for f has an x.'],
        'alg2_fx_negative' => ['unit' => 'functions', 'title' => 'Plug in a negative',
            'trick' => 'Put the negative number in brackets before you square it: (−3)² is 9, not −9.'],
        'alg2_fx_compose' => ['unit' => 'functions', 'title' => 'A function of a function',
            'trick' => 'Work from the inside out: for f(g(3)), find g(3) first, then put that number into f.'],
        'alg2_fx_solve' => ['unit' => 'functions', 'title' => 'Find x from f(x)',
            'trick' => 'When you are told what f(x) equals, write the rule equal to that number and solve for x.'],
        'alg2_fx_inverse' => ['unit' => 'functions', 'title' => 'Inverse functions',
            'trick' => 'f⁻¹(10) asks: which x does f send to 10? Set f(x) = 10 and solve.'],

        // ---- Lines ----
        'alg2_line_slope' => ['unit' => 'lines', 'title' => 'Slope from two points',
            'trick' => 'Slope is the change in y over the change in x: (y₂ − y₁)/(x₂ − x₁). Subtract in the same order top and bottom.'],
        'alg2_line_intercept' => ['unit' => 'lines', 'title' => 'The y-intercept',
            'trick' => 'In y = mx + b, put in the slope and the point, then solve for b.'],
        'alg2_line_two_points' => ['unit' => 'lines', 'title' => 'Line through two points',
            'trick' => 'Find the slope m from the two points first. Then use either point to find b.'],
        'alg2_line_perpendicular' => ['unit' => 'lines', 'title' => 'Parallel and perpendicular',
            'trick' => 'Parallel lines have the same slope. For a perpendicular line, flip the slope over and change its sign.'],
        'alg2_line_midpoint' => ['unit' => 'lines', 'title' => 'Midpoint',
            'trick' => 'The midpoint is the average of the two points: average the x\'s, and average the y\'s.'],
        'alg2_line_distance' => ['unit' => 'lines', 'title' => 'Distance',
            'trick' => 'The distance is √(across² + up²): the two changes are the legs of a right triangle.'],

        // ---- Absolute value and inequalities ----
        'alg2_abs_value' => ['unit' => 'absolute', 'title' => 'Absolute value',
            'trick' => '|a| is how far a is from 0, so it is never negative. Work out what is inside the bars first.'],
        'alg2_abs_equation' => ['unit' => 'absolute', 'title' => 'Absolute value equations',
            'trick' => '|x − 3| = 5 says x is 5 away from 3. So x − 3 is 5 or −5: two answers.'],
        'alg2_abs_count' => ['unit' => 'absolute', 'title' => 'Absolute value inequalities',
            'trick' => '|x − 3| < 5 says x is less than 5 away from 3: it is between 3 − 5 and 3 + 5.'],
        'alg2_ineq_flip' => ['unit' => 'absolute', 'title' => 'Flip the sign',
            'trick' => 'When you multiply or divide both sides of an inequality by a negative number, the sign turns around.'],
        'alg2_ineq_quadratic' => ['unit' => 'absolute', 'title' => 'Quadratic inequalities',
            'trick' => 'Factor to find where it is 0. An x² that opens upward is below 0 only between its two roots.'],

        // ---- Systems ----
        'alg2_sys_multiply' => ['unit' => 'systems', 'title' => 'Elimination: multiply first',
            'trick' => 'Multiply one or both equations so that one letter has matching numbers, then add or subtract to remove it.'],
        'alg2_sys_three' => ['unit' => 'systems', 'title' => 'Three unknowns',
            'trick' => 'Add all the equations together to find x + y + z. Then take away the equation that is missing the letter you want.'],
        'alg2_sys_line_parabola' => ['unit' => 'systems', 'title' => 'A line meets a parabola',
            'trick' => 'Where they meet, the two y\'s are equal. Set the rules equal, move everything to one side, and factor.'],
        'alg2_sys_sum_product' => ['unit' => 'systems', 'title' => 'Sum and product',
            'trick' => 'Two numbers with sum S and product P are the solutions of x² − Sx + P = 0.'],

        // ---- Parabolas ----
        'alg2_par_vertex_form' => ['unit' => 'parabolas', 'title' => 'Vertex form',
            'trick' => 'y = a(x − h)² + k has its vertex at (h, k). Watch the sign: (x + 3) means h = −3.'],
        'alg2_par_axis' => ['unit' => 'parabolas', 'title' => 'Axis of symmetry',
            'trick' => 'The parabola y = ax² + bx + c is symmetric about the line x = −b/(2a).'],
        'alg2_par_extreme' => ['unit' => 'parabolas', 'title' => 'Smallest and largest value',
            'trick' => 'The smallest or largest y is at the vertex. Find x = −b/(2a), then plug it in.'],
        'alg2_par_complete' => ['unit' => 'parabolas', 'title' => 'Complete the square',
            'trick' => 'x² + 6x is (x + 3)² − 9: halve the middle number for the bracket, and subtract its square.'],
        'alg2_par_symmetry' => ['unit' => 'parabolas', 'title' => 'Roots by symmetry',
            'trick' => 'The two places a parabola crosses the x-axis are the same distance from its axis of symmetry.'],

        // ---- Polynomials ----
        'alg2_poly_add' => ['unit' => 'polynomials', 'title' => 'Add and subtract polynomials',
            'trick' => 'Combine like terms: x² with x², x with x, numbers with numbers. When subtracting, change every sign in the second bracket.'],
        'alg2_poly_multiply' => ['unit' => 'polynomials', 'title' => 'Multiply polynomials',
            'trick' => 'Every term of the first bracket multiplies every term of the second. Collect the ones with the same power of x.'],
        'alg2_poly_divide' => ['unit' => 'polynomials', 'title' => 'Divide by x − a',
            'trick' => 'Find the quotient one term at a time: what must multiply x to give the leading term? Multiply back, subtract, repeat.'],
        'alg2_poly_remainder' => ['unit' => 'polynomials', 'title' => 'The remainder theorem',
            'trick' => 'The remainder when p(x) is divided by x − a is just p(a). Careful: dividing by x + 2 means a = −2.'],
        'alg2_poly_factor_k' => ['unit' => 'polynomials', 'title' => 'The factor theorem',
            'trick' => 'If x − a is a factor of p(x), then p(a) = 0. Plug a in, set it equal to 0, and solve for k.'],
        'alg2_poly_cubes' => ['unit' => 'polynomials', 'title' => 'Sum and difference of cubes',
            'trick' => 'a³ − b³ = (a − b)(a² + ab + b²) and a³ + b³ = (a + b)(a² − ab + b²).'],
        'alg2_poly_vieta' => ['unit' => 'polynomials', 'title' => 'Roots of a cubic',
            'trick' => 'For x³ + bx² + cx + d = 0, the three roots add up to −b and multiply to −d.'],

        // ---- Rational expressions ----
        'alg2_rat_simplify' => ['unit' => 'rational', 'title' => 'Simplify, then plug in',
            'trick' => 'Factor the top. If a bracket matches the bottom, cancel it before you put the number in.'],
        'alg2_rat_excluded' => ['unit' => 'rational', 'title' => 'What x is not allowed',
            'trick' => 'You cannot divide by 0. Set the bottom equal to 0 and solve: those values of x are not allowed.'],
        'alg2_rat_add' => ['unit' => 'rational', 'title' => 'Add fractions with x',
            'trick' => 'Give both fractions the same bottom, just as with numbers, then add the tops.'],
        'alg2_rat_cross' => ['unit' => 'rational', 'title' => 'Cross-multiply',
            'trick' => 'If a/b = c/d then a × d = b × c.'],
        'alg2_rat_solve' => ['unit' => 'rational', 'title' => 'Equations with x underneath',
            'trick' => 'Get the fraction alone, then multiply both sides by whatever is underneath.'],

        // ---- Roots and fraction exponents ----
        'alg2_rad_cube_roots' => ['unit' => 'radicals', 'title' => 'Cube roots and beyond',
            'trick' => 'The cube root of 64 is the number that, used 3 times in a product, makes 64. A negative number has a negative cube root.'],
        'alg2_rad_half' => ['unit' => 'radicals', 'title' => 'Fraction exponents',
            'trick' => 'The power 1/2 is the square root, 1/3 the cube root, 1/4 the fourth root.'],
        'alg2_rad_two_thirds' => ['unit' => 'radicals', 'title' => 'Powers and roots together',
            'trick' => 'In 8^(2/3) the bottom of the fraction is the root and the top is the power. Take the root first: it keeps the numbers small.'],
        'alg2_rad_negative' => ['unit' => 'radicals', 'title' => 'Negative fraction exponents',
            'trick' => 'A negative exponent means one over. Work out the positive power, then put 1 over it.'],
        'alg2_rad_rationalize' => ['unit' => 'radicals', 'title' => 'Rationalize the denominator',
            'trick' => 'To clear √3 from the bottom, multiply top and bottom by √3. To clear √5 − 2, multiply by √5 + 2.'],
        'alg2_rad_equation' => ['unit' => 'radicals', 'title' => 'Equations with a square root',
            'trick' => 'Get the square root alone, then square both sides.'],
        'alg2_rad_extraneous' => ['unit' => 'radicals', 'title' => 'Check your answer',
            'trick' => 'Squaring both sides can add a false answer. A square root is never negative, so throw out any answer that makes it so.'],

        // ---- Complex numbers ----
        'alg2_cx_sqrt_negative' => ['unit' => 'complex', 'title' => 'Square roots of negatives',
            'trick' => 'i is the square root of −1, so i² = −1. That makes √(−9) = 3i.'],
        'alg2_cx_powers_i' => ['unit' => 'complex', 'title' => 'Powers of i',
            'trick' => 'The powers of i repeat every four: i, −1, −i, 1. Divide the exponent by 4 and use the remainder.'],
        'alg2_cx_add' => ['unit' => 'complex', 'title' => 'Add and subtract',
            'trick' => 'Treat i like a letter: add the plain numbers together and the i\'s together.'],
        'alg2_cx_multiply' => ['unit' => 'complex', 'title' => 'Multiply',
            'trick' => 'Multiply the brackets as usual, then replace i² with −1.'],
        'alg2_cx_conjugate' => ['unit' => 'complex', 'title' => 'Conjugates and size',
            'trick' => '(a + bi)(a − bi) = a² + b², with no i left. The size |a + bi| is √(a² + b²).'],
        'alg2_cx_divide' => ['unit' => 'complex', 'title' => 'Divide',
            'trick' => 'Multiply top and bottom by the conjugate of the bottom. The bottom becomes a plain number.'],
        'alg2_cx_quadratic' => ['unit' => 'complex', 'title' => 'Quadratics with no real solutions',
            'trick' => 'When b² − 4ac is negative, the quadratic formula still works: the square root gives an i.'],

        // ---- Exponential equations ----
        'alg2_exp_same_base' => ['unit' => 'exponential', 'title' => 'Same base',
            'trick' => 'Write both sides as powers of the same number. Then the exponents must be equal.'],
        'alg2_exp_match_bases' => ['unit' => 'exponential', 'title' => 'Make the bases match',
            'trick' => '4 and 8 are both powers of 2. Write each side as a power of 2 and set the exponents equal.'],
        'alg2_exp_both' => ['unit' => 'exponential', 'title' => 'x in both exponents',
            'trick' => 'Rewrite the bigger base as a power of the smaller one, multiply the exponents, then set the exponents equal.'],
        'alg2_exp_growth' => ['unit' => 'exponential', 'title' => 'Doubling and halving',
            'trick' => 'Count how many times it doubles (or halves), then multiply (or divide) by 2 that many times.'],

        // ---- Logarithms ----
        'alg2_log_meaning' => ['unit' => 'logs', 'title' => 'What a log is',
            'trick' => 'log₂ 8 asks: 2 to what power is 8? A log is an exponent.'],
        'alg2_log_fractions' => ['unit' => 'logs', 'title' => 'Logs of fractions and roots',
            'trick' => 'A log can be negative (for a number below 1) or a fraction (for a root). Ask what power does the job.'],
        'alg2_log_add' => ['unit' => 'logs', 'title' => 'Adding logs',
            'trick' => 'Logs with the same base add by multiplying what is inside: log a + log b = log (ab).'],
        'alg2_log_subtract' => ['unit' => 'logs', 'title' => 'Subtracting logs',
            'trick' => 'Logs with the same base subtract by dividing what is inside: log a − log b = log (a/b).'],
        'alg2_log_power' => ['unit' => 'logs', 'title' => 'The power rule',
            'trick' => 'An exponent inside a log comes out in front as a multiplier: log (a⁵) = 5 log a.'],
        'alg2_log_solve' => ['unit' => 'logs', 'title' => 'Solve a log equation',
            'trick' => 'Rewrite the log as a power: log₂ x = 5 means x = 2⁵.'],
        'alg2_log_change_base' => ['unit' => 'logs', 'title' => 'Change of base',
            'trick' => 'log₈ 32 = (log₂ 32)/(log₂ 8): take both logs in a base that works. And log₂ 3 × log₃ 8 = log₂ 8: the middle number cancels.'],

        // ---- Sequences and series ----
        'alg2_seq_arith_nth' => ['unit' => 'sequences', 'title' => 'Arithmetic sequences',
            'trick' => 'To reach term n you take n − 1 steps from the first term: first + (n − 1) × step.'],
        'alg2_seq_arith_sum' => ['unit' => 'sequences', 'title' => 'Arithmetic series',
            'trick' => 'The sum is the number of terms times the average of the first and last terms.'],
        'alg2_seq_geo_nth' => ['unit' => 'sequences', 'title' => 'Geometric sequences',
            'trick' => 'To reach term n you multiply by the ratio n − 1 times: first × ratio^(n − 1).'],
        'alg2_seq_geo_sum' => ['unit' => 'sequences', 'title' => 'Geometric series',
            'trick' => 'The sum of n terms is first × (ratioⁿ − 1)/(ratio − 1). For 1 + 2 + 4 + ... it is one less than the next power of 2.'],
        'alg2_seq_infinite' => ['unit' => 'sequences', 'title' => 'Infinite geometric series',
            'trick' => 'When the ratio is between −1 and 1, the whole series adds up to first/(1 − ratio).'],
        'alg2_seq_sigma' => ['unit' => 'sequences', 'title' => 'Sigma notation',
            'trick' => 'Σ means add up: put in each whole number for k, from the first to the last, and add the results.'],

        // ---- Trigonometry ----
        'alg2_trig_sohcahtoa' => ['unit' => 'trig', 'title' => 'Sine, cosine and tangent',
            'trick' => 'SOH-CAH-TOA: sine is opposite over hypotenuse, cosine is adjacent over hypotenuse, tangent is opposite over adjacent.'],
        'alg2_trig_find_side' => ['unit' => 'trig', 'title' => 'Find a side',
            'trick' => 'Write the ratio as a fraction with the unknown side in it, and solve.'],
        'alg2_trig_special' => ['unit' => 'trig', 'title' => 'Special angles',
            'trick' => 'From the 30-60-90 triangle (1, √3, 2) and the 45-45-90 triangle (1, 1, √2): sin 30° = 1/2, sin 45° = √2/2, sin 60° = √3/2. Cosine runs the other way.'],
        'alg2_trig_radians' => ['unit' => 'trig', 'title' => 'Radians',
            'trick' => 'π radians is 180°. To change radians to degrees, put 180° in place of π.'],
        'alg2_trig_unit_circle' => ['unit' => 'trig', 'title' => 'Around the circle',
            'trick' => 'Find the angle to the nearest part of the x-axis and use its value. Then fix the sign: sine is positive on top, cosine on the right.'],
        'alg2_trig_pythagorean' => ['unit' => 'trig', 'title' => 'sin² + cos² = 1',
            'trick' => 'sin²A + cos²A = 1 always. Given one of them, draw the right triangle and find the missing side.'],
        'alg2_trig_waves' => ['unit' => 'trig', 'title' => 'Waves',
            'trick' => 'In y = a sin(kx) + d: the amplitude is a, the wave is centered on y = d, and the period is 360°/k.'],
        'alg2_trig_cosine_law' => ['unit' => 'trig', 'title' => 'The law of cosines',
            'trick' => 'c² = a² + b² − 2ab cos C, where C is the angle between sides a and b.'],
        'alg2_trig_area' => ['unit' => 'trig', 'title' => 'Area from two sides and an angle',
            'trick' => 'The area of a triangle is ½ab sin C, where C is the angle between sides a and b.'],

        // ---- Matrices ----
        'alg2_mat_entry' => ['unit' => 'matrices', 'title' => 'Rows and columns',
            'trick' => 'Rows go across and columns go down. Row 2, column 3 means: second row, third number along.'],
        'alg2_mat_add' => ['unit' => 'matrices', 'title' => 'Add and subtract',
            'trick' => 'Add or subtract the numbers that are in the same place.'],
        'alg2_mat_scalar' => ['unit' => 'matrices', 'title' => 'Multiply by a number',
            'trick' => 'A number in front of a matrix multiplies every entry.'],
        'alg2_mat_det' => ['unit' => 'matrices', 'title' => 'Determinant',
            'trick' => 'For a 2 by 2 matrix with rows [ a b ] and [ c d ], the determinant is ad − bc.'],
        'alg2_mat_vector' => ['unit' => 'matrices', 'title' => 'Matrix times a column',
            'trick' => 'Each entry of the answer is a row of the matrix times the column: multiply in pairs and add.'],
        'alg2_mat_multiply' => ['unit' => 'matrices', 'title' => 'Multiply two matrices',
            'trick' => 'The entry in row i, column j of the answer is row i of the first matrix times column j of the second.'],
        'alg2_mat_inverse' => ['unit' => 'matrices', 'title' => 'Inverse',
            'trick' => 'To invert a 2 by 2 matrix: swap a and d, change the signs of b and c, and divide by the determinant.'],
        'alg2_mat_singular' => ['unit' => 'matrices', 'title' => 'When there is no inverse',
            'trick' => 'A matrix has no inverse exactly when its determinant is 0: ad = bc.'],

        // ---- Conic sections ----
        'alg2_con_circle_center' => ['unit' => 'conics', 'title' => 'Circle: center and radius',
            'trick' => '(x − h)² + (y − k)² = r² is the circle with center (h, k) and radius r.'],
        'alg2_con_circle_complete' => ['unit' => 'conics', 'title' => 'Circle: complete the square',
            'trick' => 'Complete the square for the x\'s and for the y\'s. The center and the radius can then be read off.'],
        'alg2_con_focus' => ['unit' => 'conics', 'title' => 'Parabola: focus',
            'trick' => 'x² = 4py opens up or down and has its focus at (0, p). y² = 4px opens sideways, with its focus at (p, 0).'],
        'alg2_con_directrix' => ['unit' => 'conics', 'title' => 'Parabola: directrix',
            'trick' => 'The directrix is the line as far behind the vertex as the focus is in front: y = −p for x² = 4py.'],
        'alg2_con_focus_fraction' => ['unit' => 'conics', 'title' => 'Focus of y = ax²',
            'trick' => 'y = ax² is x² = (1/a)y, so 4p = 1/a and p = 1/(4a).'],
        'alg2_con_parabola_moved' => ['unit' => 'conics', 'title' => 'A parabola that has moved',
            'trick' => '(x − h)² = 4p(y − k) has its vertex at (h, k). The focus is p from the vertex, and the directrix p the other way.'],
        'alg2_con_ellipse_axes' => ['unit' => 'conics', 'title' => 'Ellipse: axes',
            'trick' => 'x²/a² + y²/b² = 1 crosses the x-axis at ±a and the y-axis at ±b. The longer way across is the major axis.'],
        'alg2_con_ellipse_foci' => ['unit' => 'conics', 'title' => 'Ellipse: foci',
            'trick' => 'The foci are c from the center, where c² = a² − b² (the larger minus the smaller). The distances to the two foci add to the major axis.'],
        'alg2_con_hyperbola' => ['unit' => 'conics', 'title' => 'Hyperbola',
            'trick' => 'x²/a² − y²/b² = 1 crosses the x-axis at ±a, has foci c from the center with c² = a² + b², and asymptotes of slope ±b/a.'],

        // ---- Contest algebra ----
        'alg2_ct_reciprocal' => ['unit' => 'contest', 'title' => 'x + 1/x',
            'trick' => 'Square it: (x + 1/x)² = x² + 2 + 1/x². So x² + 1/x² is the square minus 2.'],
        'alg2_ct_sum_product' => ['unit' => 'contest', 'title' => 'From the sum and the product',
            'trick' => 'x² + y² = (x + y)² − 2xy. You do not need to find x and y.'],
        'alg2_ct_rectangle' => ['unit' => 'contest', 'title' => 'Complete the rectangle',
            'trick' => 'xy + 2x + 3y is almost (x + 3)(y + 2): add 6 to both sides, then look for factor pairs.'],
        'alg2_ct_vieta' => ['unit' => 'contest', 'title' => 'Vieta\'s formulas',
            'trick' => 'The solutions of x² − Sx + P = 0 add to S and multiply to P. Write what you want using the sum and the product.'],
        'alg2_ct_factorial' => ['unit' => 'contest', 'title' => 'Factorials and choosing',
            'trick' => 'n! = n × (n − 1) × ... × 1. Most of a fraction of factorials cancels. Choosing k from n: n!/(k!(n − k)!).'],
        'alg2_ct_binomial' => ['unit' => 'contest', 'title' => 'The binomial theorem',
            'trick' => 'In (x + a)ⁿ, the x^k term is (n choose k) × x^k × a^(n − k).'],
        'alg2_ct_coefficients' => ['unit' => 'contest', 'title' => 'Sum of the coefficients',
            'trick' => 'Put x = 1 to add up all the coefficients. Put x = 0 to get the constant term.'],
    ];

    /** @var ?callable(int,int):int the dice; tests swap in a seeded one */
    private static $random = null;

    /** Use $random(min, max) for every choice from now on; null goes back to real dice. For tests. */
    public static function useRandom(?callable $random): void {
        self::$random = $random;
    }

    private static function r(int $min, int $max): int {
        return self::$random !== null ? (int)(self::$random)($min, $max) : random_int($min, $max);
    }

    /** @template T @param T[] $items @return T */
    private static function pick(array $items) {
        return $items[self::r(0, count($items) - 1)];
    }

    /** A whole number from $min to $max that is not 0. */
    private static function nonZero(int $min, int $max): int {
        do {
            $n = self::r($min, $max);
        } while ($n === 0);
        return $n;
    }

    private static function gcd(int $a, int $b): int {
        for ($a = abs($a), $b = abs($b); $b !== 0; [$a, $b] = [$b, $a % $b]);
        return $a;
    }

    // ---- which levels -----------------------------------------------------------

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** The levels in order: level 1 is $levels[0]. @return string[] skill keys */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    // ---- making problems --------------------------------------------------------

    /** One new problem for a skill. */
    public static function problem(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no Algebra II level called ' . $skill . '.');
        }
        $problem = self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
        $problem['skill'] = $skill;
        return $problem;
    }

    /** $count problems of one skill (for a round, or a worksheet), no two the same where the skill has enough different ones. */
    public static function problems(string $skill, int $count): array {
        $problems = [];
        $seen = [];
        for ($i = 0; $i < $count; $i++) {
            for ($try = 0; ; $try++) {
                $problem = self::problem($skill);
                if (!isset($seen[$problem['prompt']]) || $try >= 40) {
                    break;
                }
            }
            $seen[$problem['prompt']] = true;
            $problems[] = $problem;
        }
        return $problems;
    }

    // ---- writing algebra --------------------------------------------------------

    /** −4 with a real minus sign, as it is printed in a problem. */
    private static function n(int $v): string {
        return ($v < 0 ? '−' : '') . abs($v);
    }

    /** A large number with commas: 1,000,000. */
    private static function big(int $v): string {
        return ($v < 0 ? '−' : '') . (abs($v) >= 10000 ? number_format(abs($v)) : (string)abs($v));
    }

    private static function sup(int $e): string {
        return AlgebraSkills::sup($e);
    }

    /** A log's base written small and low: 10 -> "₁₀". */
    public static function sub(int $b): string {
        return strtr((string)$b, ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '4' => '₄', '5' => '₅', '6' => '₆', '7' => '₇', '8' => '₈', '9' => '₉']);
    }

    /** "log₂ 8" */
    private static function log(int $base, string $of): string {
        return 'log' . self::sub($base) . ' ' . $of;
    }

    /** $base to the power $e, a power of 1 written as nothing: "x", "x³". */
    private static function pow(string $base, int $e): string {
        return $base . ($e === 1 ? '' : self::sup($e));
    }

    /**
     * Terms written as a sum: [[2, 'x²'], [-5, 'x'], [3, '']] -> "2x² − 5x + 3".
     * A coefficient of 0 leaves its term out, and 1 is not written in front of a letter.
     * @param array<int,array{0:int,1:string}> $terms
     */
    private static function poly(array $terms): string {
        $out = '';
        foreach ($terms as [$c, $v]) {
            if ($c === 0) {
                continue;
            }
            $body = (abs($c) === 1 && $v !== '' ? '' : (string)abs($c)) . $v;
            $out .= $out === '' ? ($c < 0 ? '−' : '') . $body : ($c < 0 ? ' − ' : ' + ') . $body;
        }
        return $out === '' ? '0' : $out;
    }

    private static function quad(int $a, int $b, int $c): string {
        return self::poly([[$a, 'x²'], [$b, 'x'], [$c, '']]);
    }

    private static function cubic(int $a, int $b, int $c, int $d): string {
        return self::poly([[$a, 'x³'], [$b, 'x²'], [$c, 'x'], [$d, '']]);
    }

    /** "3x + 4", "x − 2", "5x". */
    private static function lin(int $a, int $b, string $v = 'x'): string {
        return self::poly([[$a, $v], [$b, '']]);
    }

    /** A complex number: "3 + 2i", "−1 − i", "4i". */
    private static function cx(int $a, int $b): string {
        return self::poly([[$a, ''], [$b, 'i']]);
    }

    /** A point: "(−2, 5)". */
    private static function pt(int $x, int $y): string {
        return '(' . self::n($x) . ', ' . self::n($y) . ')';
    }

    /** A fraction as it is typed, in lowest terms: "3/4", "-3/2", "5". */
    private static function fr(int $n, int $d): string {
        if ($d < 0) {
            $n = -$n;
            $d = -$d;
        }
        $g = max(1, self::gcd($n, $d));
        $n = intdiv($n, $g);
        $d = intdiv($d, $g);
        return $d === 1 ? (string)$n : $n . '/' . $d;
    }

    /** A typed answer as it is printed: a real minus sign. */
    private static function shown(string $typed): string {
        return str_replace('-', '−', $typed);
    }

    /** What stands between two numbers of a matrix row: a space and a space that is not squeezed out, so the numbers stay apart. */
    public const MATRIX_GAP = " \u{00A0}";

    /** A matrix, a row to a line: "[ 2  −3 ]\n[ 1  4 ]". @param int[][] $rows */
    private static function mat(array $rows): string {
        return implode("\n", array_map(static fn(array $row): string => '[ ' . implode(self::MATRIX_GAP, array_map([self::class, 'n'], $row)) . ' ]', $rows));
    }

    /** A 2 by 2 matrix of numbers from $min to $max. @return int[][] */
    private static function mat2(int $min, int $max): array {
        return [[self::r($min, $max), self::r($min, $max)], [self::r($min, $max), self::r($min, $max)]];
    }

    /** A whole-number problem. */
    private static function num(string $prompt, int $answer): array {
        return ['type' => 'number', 'prompt' => $prompt, 'answer' => (string)$answer, 'input' => 'text', 'typed' => (string)$answer];
    }

    /** A problem whose answer is any way of writing a value: $typed is one way ('1/2', '2+sqrt(3)'). */
    private static function val(string $prompt, string $typed, string $input): array {
        return ['type' => 'value', 'prompt' => $prompt, 'answer' => LightningSkills::normalizeValue($typed), 'input' => $input, 'typed' => $typed];
    }

    /** A problem whose answer is $n/$d: a whole-number problem when that is whole, else a fraction to type. */
    private static function fv(string $prompt, int $n, int $d): array {
        return $n % $d === 0 ? self::num($prompt, intdiv($n, $d)) : self::val($prompt, self::fr($n, $d), 'fraction');
    }

    /** n choose k. */
    private static function choose(int $n, int $k): int {
        $c = 1;
        for ($i = 1; $i <= $k; $i++) {
            $c = intdiv($c * ($n - $k + $i), $i);
        }
        return $c;
    }

    /** Two different whole numbers from $min to $max, neither 0. @return array{0:int,1:int} */
    private static function twoRoots(int $min, int $max): array {
        do {
            $r = self::nonZero($min, $max);
            $s = self::nonZero($min, $max);
        } while ($r === $s);
        return [$r, $s];
    }

    /** "Larger ...?" or "Smaller ...?", with the one of $r and $s it asks for. @return array{0:string,1:int} */
    private static function which(int $r, int $s, string $what = 'solution'): array {
        return self::r(1, 3) === 1 ? ["Smaller $what?", min($r, $s)] : ["Larger $what?", max($r, $s)];
    }

    /** Right triangles with whole sides: [leg, leg, hypotenuse]. */
    private const TRIPLES = [[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [6, 8, 10], [20, 21, 29], [9, 12, 15]];

    // ---- Functions --------------------------------------------------------------

    private static function gen_fx_notation(): array {
        $m = self::nonZero(-5, 9);
        $b = self::r(-9, 9);
        $x = self::r(-5, 9);
        return self::num('f(x) = ' . self::lin($m, $b) . "\nf(" . self::n($x) . ') = ?', $m * $x + $b);
    }

    private static function gen_fx_negative(): array {
        $a = self::pick([1, 1, 2, -1]);
        $b = self::r(-5, 5);
        $c = self::r(-9, 9);
        $x = -self::r(1, 6);
        return self::num('f(x) = ' . self::quad($a, $b, $c) . "\nf(" . self::n($x) . ') = ?', $a * $x * $x + $b * $x + $c);
    }

    private static function gen_fx_compose(): array {
        $m = self::nonZero(-4, 5);
        $b = self::r(-6, 6);
        $x = self::r(-3, 5);
        if (self::r(1, 2) === 1) {
            $c = self::r(-5, 5);
            $gRule = self::poly([[1, 'x²'], [$c, '']]);
            $g = static fn(int $v): int => $v * $v + $c;
        } else {
            $p = self::nonZero(-3, 4);
            $q = self::nonZero(-5, 5);
            $gRule = self::lin($p, $q);
            $g = static fn(int $v): int => $p * $v + $q;
        }
        $f = static fn(int $v): int => $m * $v + $b;
        $rules = 'f(x) = ' . self::lin($m, $b) . "\ng(x) = " . $gRule . "\n";
        return self::r(1, 2) === 1
            ? self::num($rules . 'f(g(' . self::n($x) . ')) = ?', $f($g($x)))
            : self::num($rules . 'g(f(' . self::n($x) . ')) = ?', $g($f($x)));
    }

    private static function gen_fx_solve(): array {
        $m = self::nonZero(-6, 9);
        $b = self::r(-9, 9);
        $x = self::r(-9, 12);
        return self::num('f(x) = ' . self::lin($m, $b) . "\nf(x) = " . self::n($m * $x + $b) . "\nx = ?", $x);
    }

    private static function gen_fx_inverse(): array {
        if (self::r(1, 3) === 1) {
            // f(x) = (x + b)/m
            $m = self::r(2, 6);
            $b = self::nonZero(-9, 9);
            $v = self::r(-6, 9);
            return self::num('f(x) = (' . self::lin(1, $b) . ")/$m\nf⁻¹(" . self::n($v) . ') = ?', $m * $v - $b);
        }
        $m = self::nonZero(-5, 6);
        $b = self::r(-9, 9);
        $x = self::r(-8, 9);
        return self::num('f(x) = ' . self::lin($m, $b) . "\nf⁻¹(" . self::n($m * $x + $b) . ') = ?', $x);
    }

    // ---- Lines ------------------------------------------------------------------

    private static function gen_line_slope(): array {
        $x1 = self::r(-6, 6);
        do {
            $x2 = self::r(-6, 9);
        } while ($x2 === $x1);
        $y1 = self::r(-8, 8);
        $y2 = self::r(-8, 9);
        return self::fv('A line goes through ' . self::pt($x1, $y1) . ' and ' . self::pt($x2, $y2) . ".\nIts slope = ?", $y2 - $y1, $x2 - $x1);
    }

    private static function gen_line_intercept(): array {
        $m = self::nonZero(-5, 5);
        $b = self::r(-9, 9);
        $x = self::nonZero(-5, 6);
        return self::num('A line has slope ' . self::n($m) . ' and goes through ' . self::pt($x, $m * $x + $b) . ".\nIts y-intercept = ?", $b);
    }

    private static function gen_line_two_points(): array {
        $m = self::nonZero(-4, 5);
        $b = self::r(-9, 9);
        [$x1, $x2] = self::twoRoots(-5, 6);
        $start = 'A line goes through ' . self::pt($x1, $m * $x1 + $b) . ' and ' . self::pt($x2, $m * $x2 + $b) . ".\ny = mx + b\n";
        return self::r(1, 3) === 1 ? self::num($start . 'm = ?', $m) : self::num($start . 'b = ?', $b);
    }

    private static function gen_line_perpendicular(): array {
        if (self::r(1, 4) === 1) {
            $m = self::nonZero(-6, 7);
            return self::num('A line is parallel to y = ' . self::lin($m, self::nonZero(-9, 9)) . ".\nIts slope = ?", $m);
        }
        do {
            $p = self::nonZero(-7, 7);
            $q = self::r(1, 5);
        } while (self::gcd($p, $q) !== 1);
        $slope = self::shown(self::fr($p, $q));
        if (self::r(1, 2) === 1) {
            return self::fv("A line has slope $slope.\nSlope of a perpendicular line?", -$q, $p);
        }
        return self::fv('A line is perpendicular to y = ' . ($q === 1 ? self::lin($p, self::nonZero(-6, 6)) : "($slope)x") . ".\nIts slope = ?", -$q, $p);
    }

    private static function gen_line_midpoint(): array {
        $mx = self::r(-6, 8);
        $my = self::r(-6, 8);
        $dx = self::nonZero(-6, 6);
        $dy = self::nonZero(-6, 6);
        $start = 'The midpoint of ' . self::pt($mx - $dx, $my - $dy) . ' and ' . self::pt($mx + $dx, $my + $dy) . " is (x, y).\n";
        return self::r(1, 2) === 1 ? self::num($start . 'x = ?', $mx) : self::num($start . 'y = ?', $my);
    }

    private static function gen_line_distance(): array {
        [$a, $b, $c] = self::pick(self::TRIPLES);
        if (self::r(1, 2) === 1) {
            [$a, $b] = [$b, $a];
        }
        $x = self::r(-5, 5);
        $y = self::r(-5, 5);
        return self::num("The distance from\n" . self::pt($x, $y) . ' to ' . self::pt($x + self::pick([1, -1]) * $a, $y + self::pick([1, -1]) * $b) . ' = ?', $c);
    }

    // ---- Absolute value and inequalities ----------------------------------------

    private static function gen_abs_value(): array {
        $a = self::r(1, 9);
        $b = self::r(1, 15);
        $c = self::nonZero(-9, 9);
        $d = self::nonZero(-9, 9);
        switch (self::r(1, 4)) {
            case 1:
                return self::num("|$a − $b| + |" . self::n($c) . '| = ?', abs($a - $b) + abs($c));
            case 2:
                return self::num('|' . self::n($c) . '| − |' . self::n($d) . '| = ?', abs($c) - abs($d));
            case 3:
                return self::num('−|' . self::n($c) . '| = ?', -abs($c));
            default:
                return self::num("$a − |" . self::n($d) . " − $b| = ?", $a - abs($d - $b));
        }
    }

    private static function gen_abs_equation(): array {
        $a = self::nonZero(-9, 9);
        $b = self::r(1, 12);
        [$ask, $answer] = self::which($a - $b, $a + $b);
        return self::num('|' . self::lin(1, -$a) . "| = $b\n$ask", $answer);
    }

    private static function gen_abs_count(): array {
        $a = self::nonZero(-9, 9);
        $b = self::r(2, 9);
        return self::r(1, 2) === 1
            ? self::num('|' . self::lin(1, -$a) . "| < $b\nHow many integers x?", 2 * $b - 1)
            : self::num('|' . self::lin(1, -$a) . "| ≤ $b\nHow many integers x?", 2 * $b + 1);
    }

    private static function gen_ineq_flip(): array {
        $m = self::r(2, 6);
        $edge = self::nonZero(-8, 8);
        $c = self::r(-9, 9);
        [$sign, $flipped] = self::pick([['<', '>'], ['>', '<'], ['≤', '≥'], ['≥', '≤']]);
        return self::num(self::lin(-$m, $c) . " $sign " . self::n(-$m * $edge + $c) . "\nx $flipped ?", $edge);
    }

    private static function gen_ineq_quadratic(): array {
        do {
            [$r, $s] = self::twoRoots(-7, 9);
        } while (abs($r - $s) < 2);
        $between = abs($r - $s) - 1;
        return self::r(1, 2) === 1
            ? self::num(self::quad(1, -($r + $s), $r * $s) . " < 0\nHow many integers x?", $between)
            : self::num(self::quad(1, -($r + $s), $r * $s) . " ≤ 0\nHow many integers x?", $between + 2);
    }

    // ---- Systems ----------------------------------------------------------------

    private static function gen_sys_multiply(): array {
        $x = self::nonZero(-5, 6);
        $y = self::nonZero(-5, 6);
        do {
            $a1 = self::nonZero(-5, 5);
            $b1 = self::nonZero(-5, 5);
            $a2 = self::nonZero(-5, 5);
            $b2 = self::nonZero(-5, 5);
        } while ($a1 * $b2 - $a2 * $b1 === 0 || abs($a1) === abs($a2) || abs($b1) === abs($b2));
        $start = self::poly([[$a1, 'x'], [$b1, 'y']]) . ' = ' . self::n($a1 * $x + $b1 * $y) . "\n"
               . self::poly([[$a2, 'x'], [$b2, 'y']]) . ' = ' . self::n($a2 * $x + $b2 * $y) . "\n";
        return self::r(1, 2) === 1 ? self::num($start . 'x = ?', $x) : self::num($start . 'y = ?', $y);
    }

    private static function gen_sys_three(): array {
        $x = self::r(-4, 12);
        $y = self::r(-4, 12);
        $z = self::r(-4, 12);
        $start = self::r(1, 3) === 1
            ? 'x + y + z = ' . self::n($x + $y + $z) . "\nx − y = " . self::n($x - $y) . "\ny − z = " . self::n($y - $z) . "\n"
            : 'x + y = ' . self::n($x + $y) . "\ny + z = " . self::n($y + $z) . "\nx + z = " . self::n($x + $z) . "\n";
        [$letter, $answer] = self::pick([['x', $x], ['y', $y], ['z', $z]]);
        return self::num($start . $letter . ' = ?', $answer);
    }

    private static function gen_sys_line_parabola(): array {
        [$r, $s] = self::twoRoots(-5, 6);
        [$ask, $answer] = self::which($r, $s, 'x');
        return self::num("y = x²\ny = " . self::lin($r + $s, -$r * $s) . "\nThey meet at two points.\n$ask", $answer);
    }

    private static function gen_sys_sum_product(): array {
        [$r, $s] = self::twoRoots(-9, 12);
        [$ask, $answer] = self::which($r, $s, 'number');
        return self::num('Two numbers add to ' . self::n($r + $s) . ' and multiply to ' . self::n($r * $s) . ".\n$ask", $answer);
    }

    // ---- Parabolas --------------------------------------------------------------

    /** A number in front of a bracket: nothing for 1, "−" for −1. */
    private static function front(int $a): string {
        return $a === 1 ? '' : ($a === -1 ? '−' : self::n($a));
    }

    /** " + 4", " − 4" or nothing: a number that follows. */
    private static function tail(int $k): string {
        return $k === 0 ? '' : ($k < 0 ? ' − ' : ' + ') . abs($k);
    }

    private static function gen_par_vertex_form(): array {
        $a = self::pick([1, 2, 3, -1, -2]);
        $h = self::nonZero(-8, 8);
        $k = self::nonZero(-9, 9);
        $start = 'y = ' . self::front($a) . '(' . self::lin(1, -$h) . ')²' . self::tail($k) . "\nVertex: (h, k)\n";
        return self::r(1, 3) === 1 ? self::num($start . 'k = ?', $k) : self::num($start . 'h = ?', $h);
    }

    private static function gen_par_axis(): array {
        $a = self::pick([1, 1, 2, -1, 3, -2]);
        $h = self::nonZero(-6, 6);
        return self::num('y = ' . self::quad($a, -2 * $a * $h, self::r(-9, 9)) . "\nAxis of symmetry: x = ?", $h);
    }

    private static function gen_par_extreme(): array {
        $a = self::pick([1, 1, -1, 2, -2]);
        $h = self::nonZero(-5, 5);
        $k = self::r(-9, 12);
        return self::num('y = ' . self::quad($a, -2 * $a * $h, $a * $h * $h + $k) . "\n" . ($a > 0 ? 'Smallest' : 'Largest') . ' value of y?', $k);
    }

    private static function gen_par_complete(): array {
        $h = self::nonZero(-8, 8);
        $c = self::r(-9, 20);
        return self::num(self::quad(1, 2 * $h, $c) . ' = (' . self::lin(1, $h) . ')² + ?', $c - $h * $h);
    }

    private static function gen_par_symmetry(): array {
        $h = self::r(-5, 6);
        $d = self::r(1, 7) * self::pick([1, -1]);
        return self::num('A parabola\'s axis of symmetry is x = ' . self::n($h) . ".\nIt crosses the x-axis at x = " . self::n($h + $d) . ".\nThe other crossing: x = ?", $h - $d);
    }

    // ---- Polynomials ------------------------------------------------------------

    private static function gen_poly_add(): array {
        $p = [self::nonZero(-5, 6), self::r(-7, 7), self::r(-9, 9)];
        $q = [self::nonZero(-5, 6), self::r(-7, 7), self::r(-9, 9)];
        $minus = self::r(1, 2) === 1;
        $i = self::r(0, 2);
        return self::num('(' . self::quad(...$p) . ')' . ($minus ? ' − ' : ' + ') . '(' . self::quad(...$q) . ")\n"
            . ['Coefficient of x² = ?', 'Coefficient of x = ?', 'Constant term = ?'][$i], $minus ? $p[$i] - $q[$i] : $p[$i] + $q[$i]);
    }

    private static function gen_poly_multiply(): array {
        $a = self::nonZero(-4, 5);
        $b = self::nonZero(-5, 5);
        $c = self::nonZero(-5, 6);
        $start = '(' . self::lin(1, $a) . ')(' . self::quad(1, $b, $c) . ")\n";
        return self::r(1, 2) === 1 ? self::num($start . 'Coefficient of x² = ?', $a + $b) : self::num($start . 'Coefficient of x = ?', $a * $b + $c);
    }

    private static function gen_poly_divide(): array {
        $r = self::nonZero(-4, 4);
        $b = self::nonZero(-5, 5);
        $c = self::nonZero(-6, 6);
        // (x − r)(x² + bx + c)
        $start = '(' . self::cubic(1, $b - $r, $c - $r * $b, -$r * $c) . ') ÷ (' . self::lin(1, -$r) . ")\n= x² + bx + c\n";
        return self::r(1, 2) === 1 ? self::num($start . 'b = ?', $b) : self::num($start . 'c = ?', $c);
    }

    private static function gen_poly_remainder(): array {
        $r = self::pick([1, 2, -1, -2, 3]);
        $a = self::r(-4, 4);
        $b = self::r(-5, 5);
        $c = self::r(-9, 9);
        return self::num("Remainder when\n" . self::cubic(1, $a, $b, $c) . "\nis divided by " . self::lin(1, -$r) . '?', $r ** 3 + $a * $r * $r + $b * $r + $c);
    }

    private static function gen_poly_factor_k(): array {
        do {
            $r = self::pick([1, 2, -1, -2, 3, -3]);
            $a = self::r(-3, 3);
            $k = self::nonZero(-6, 6);
            $c = -($r ** 3 + $a * $r * $r + $k * $r);
        } while ($c === 0);
        return self::num(self::lin(1, -$r) . " is a factor of\n" . self::poly([[1, 'x³'], [$a, 'x²']]) . ' + kx' . self::tail($c) . "\nk = ?", $k);
    }

    private static function gen_poly_cubes(): array {
        $a = self::r(2, 5);
        $cube = $a ** 3;
        $sq = $a * $a;
        switch (self::r(1, 4)) {
            case 1:
                return self::num("x³ − $cube = (x − $a)(x² + ?x + $sq)", $a);
            case 2:
                return self::num("x³ + $cube = (x + $a)(x² − ?x + $sq)", $a);
            case 3:
                return self::num("x³ − $cube = (x − $a)(x² + {$a}x + ?)", $sq);
            default:
                return self::num("x³ + $cube = (x + ?)(x² − {$a}x + $sq)", $a);
        }
    }

    private static function gen_poly_vieta(): array {
        $r = self::nonZero(-4, 5);
        $s = self::nonZero(-4, 5);
        $t = self::nonZero(-4, 5);
        $start = self::cubic(1, -($r + $s + $t), $r * $s + $s * $t + $r * $t, -$r * $s * $t) . " = 0\n";
        return self::r(1, 2) === 1 ? self::num($start . 'Sum of the three roots?', $r + $s + $t) : self::num($start . 'Product of the three roots?', $r * $s * $t);
    }

    // ---- Rational expressions ---------------------------------------------------

    private static function gen_rat_simplify(): array {
        $x = self::r(11, 99);
        $a = self::r(2, 9);
        switch (self::r(1, 3)) {
            case 1:
                return self::num("If x = $x,\n(x² − " . $a * $a . ")/(x − $a) = ?", $x + $a);
            case 2:
                return self::num("If x = $x,\n(x² − " . $a * $a . ")/(x + $a) = ?", $x - $a);
            default:
                $b = self::r(1, 9);
                return self::num("If x = $x,\n(" . self::quad(1, $a + $b, $a * $b) . ")/(x + $a) = ?", $x + $b);
        }
    }

    private static function gen_rat_excluded(): array {
        switch (self::r(1, 3)) {
            case 1:
                $a = self::nonZero(-9, 9);
                return self::num(self::r(1, 9) . '/(' . self::lin(1, -$a) . ")\nWhich x is not allowed?", $a);
            case 2:
                $a = self::nonZero(-8, 8);
                $m = self::r(2, 5);
                return self::num('(' . self::lin(1, self::nonZero(-6, 6)) . ')/(' . self::lin($m, -$m * $a) . ")\nWhich x is not allowed?", $a);
            default:
                [$r, $s] = self::twoRoots(-7, 8);
                [$ask, $answer] = self::r(1, 3) === 1 ? ['The smaller one?', min($r, $s)] : ['The larger one?', max($r, $s)];
                return self::num('1/(' . self::quad(1, -($r + $s), $r * $s) . ")\nTwo values of x are not allowed.\n$ask", $answer);
        }
    }

    private static function gen_rat_add(): array {
        if (self::r(1, 3) === 1) {
            $m = self::r(2, 5);
            $p = self::r(1, 7);
            $q = self::r(1, 7);
            return self::num("$p/x + $q/({$m}x) = ?/({$m}x)", $p * $m + $q);
        }
        do {
            $a = self::r(2, 7);
            $b = self::r(2, 9);
        } while ($a >= $b || self::gcd($a, $b) !== 1);
        return self::r(1, 2) === 1
            ? self::num("x/$a + x/$b = ?x/" . $a * $b, $a + $b)
            : self::num("x/$a − x/$b = ?x/" . $a * $b, $b - $a);
    }

    private static function gen_rat_cross(): array {
        if (self::r(1, 2) === 1) {
            $a = self::r(2, 9);
            $x = self::r(2, 12);
            $m = self::r(2, 5);
            return self::num("$a/x = " . $a * $m . '/' . $x * $m . "\nx = ?", $x);
        }
        $b = self::r(2, 6);
        $u = self::r(2, 4);
        do {
            $n = self::r(1, 9);
        } while (self::gcd($n, $b) !== 1);
        $d = self::nonZero(-6, 6);
        return self::num('(' . self::lin(1, $d) . ')/' . $b * $u . " = $n/$b\nx = ?", $n * $u - $d);
    }

    private static function gen_rat_solve(): array {
        switch (self::r(1, 3)) {
            case 1:
                // a/x + b = c
                do {
                    $x = self::nonZero(-6, 9);
                } while (abs($x) === 1);
                $q = self::nonZero(-5, 6);
                $b = self::nonZero(-9, 9);
                return self::num(self::n($q * $x) . '/x' . self::tail($b) . ' = ' . self::n($q + $b) . "\nx = ?", $x);
            case 2:
                // a/(x − d) = q
                $t = self::nonZero(-6, 8);
                $q = self::nonZero(-5, 6);
                $d = self::nonZero(-7, 7);
                return self::num(self::n($q * $t) . '/(' . self::lin(1, -$d) . ') = ' . self::n($q) . "\nx = ?", $t + $d);
            default:
                // 1/x + 1/(kx) = 1/(kj), so x = j(k + 1)
                $k = self::r(2, 4);
                $j = self::r(1, 5);
                return self::num("1/x + 1/({$k}x) = 1/" . $k * $j . "\nx = ?", $j * ($k + 1));
        }
    }

    // ---- Roots and fraction exponents -------------------------------------------

    private static function gen_rad_cube_roots(): array {
        switch (self::r(1, 4)) {
            case 1:
                $t = self::r(2, 5);
                return self::num('Fourth root of ' . $t ** 4 . ' = ?', $t);
            case 2:
                $t = self::r(2, 3);
                return self::num('Fifth root of ' . $t ** 5 . ' = ?', $t);
            default:
                $t = self::nonZero(-5, 6);
                return self::num('Cube root of ' . self::n($t ** 3) . ' = ?', $t);
        }
    }

    private static function gen_rad_half(): array {
        switch (self::r(1, 3)) {
            case 1:
                $t = self::r(2, 12);
                return self::num($t * $t . '^(1/2) = ?', $t);
            case 2:
                $t = self::r(2, 6);
                return self::num($t ** 3 . '^(1/3) = ?', $t);
            default:
                $q = self::pick([4, 4, 5, 6]);
                $t = $q === 4 ? self::r(2, 5) : 2 + (int)($q === 5 && self::r(1, 2) === 1);
                return self::num($t ** $q . "^(1/$q) = ?", $t);
        }
    }

    /** A root $t, which root ($q) and which power ($p): the base is $t^$q, the answer $t^$p. @return array{0:int,1:int,2:int} */
    private static function rootAndPower(): array {
        return self::pick([
            [2, 2, 3], [3, 2, 3], [4, 2, 3], [5, 2, 3], [2, 2, 5], [3, 2, 5],
            [2, 3, 2], [3, 3, 2], [4, 3, 2], [5, 3, 2], [2, 3, 4], [3, 3, 4], [2, 3, 5],
            [2, 4, 3], [3, 4, 3], [2, 5, 2], [2, 5, 3], [2, 5, 4], [10, 3, 2], [10, 2, 3],
        ]);
    }

    private static function gen_rad_two_thirds(): array {
        [$t, $q, $p] = self::rootAndPower();
        return self::num(self::big($t ** $q) . "^($p/$q) = ?", $t ** $p);
    }

    private static function gen_rad_negative(): array {
        if (self::r(1, 3) === 1) {
            $q = self::pick([2, 2, 3]);
            $t = $q === 2 ? self::r(2, 10) : self::r(2, 5);
            return self::val($t ** $q . "^(−1/$q) = ?", '1/' . $t, 'fraction');
        }
        [$t, $q, $p] = self::rootAndPower();
        return self::val(self::big($t ** $q) . "^(−$p/$q) = ?", '1/' . $t ** $p, 'fraction');
    }

    private static function gen_rad_rationalize(): array {
        if (self::r(1, 2) === 1) {
            $n = self::pick([2, 3, 5, 6, 7]);
            $k = self::r(2, 7);
            return self::num($n * $k . "/√$n = ?√$n", $k);
        }
        // (n − m²)/(√n − m) = √n + m
        [$n, $m] = self::pick([[2, 1], [3, 1], [5, 2], [5, 1], [6, 2], [7, 2], [10, 3], [11, 3], [17, 4], [6, 1], [7, 1]]);
        $d = $n - $m * $m;
        return self::r(1, 2) === 1
            ? self::num("$d/(√$n − $m) = √$n + ?", $m)
            : self::num("$d/(√$n + $m) = √$n − ?", $m);
    }

    private static function gen_rad_equation(): array {
        $k = self::r(2, 9);
        switch (self::r(1, 3)) {
            case 1:
                $a = self::nonZero(-9, 9);
                return self::num('√(' . self::lin(1, $a) . ") = $k\nx = ?", $k * $k - $a);
            case 2:
                $x = self::r(1, 12);
                $m = self::r(2, 4);
                return self::num('√(' . self::lin($m, $k * $k - $m * $x) . ") = $k\nx = ?", $x);
            default:
                $a = self::nonZero(-6, 9);
                return self::num('√x' . self::tail($a) . ' = ' . self::n($k + $a) . "\nx = ?", $k * $k);
        }
    }

    private static function gen_rad_extraneous(): array {
        // x² = bx + c with solutions s (positive) and −t (negative, and so not a solution of the equation with the root).
        do {
            $s = self::r(2, 9);
            $t = self::r(1, 7);
        } while ($s <= $t);
        return self::num('√(' . self::lin($s - $t, $s * $t) . ") = x\nx = ?", $s);
    }

    // ---- Complex numbers --------------------------------------------------------

    private static function gen_cx_sqrt_negative(): array {
        if (self::r(1, 4) === 1) {
            $a = self::r(2, 6);
            $b = self::r(2, 6);
            return self::num('√(−' . $a * $a . ') × √(−' . $b * $b . ') = ?', -$a * $b);
        }
        $t = self::r(2, 12);
        return self::num('√(−' . $t * $t . ') = ?i', $t);
    }

    private static function gen_cx_powers_i(): array {
        $e = self::r(2, 60);
        return $e % 2 === 0
            ? self::num('i' . self::sup($e) . ' = ?', $e % 4 === 0 ? 1 : -1)
            : self::num('i' . self::sup($e) . ' = ?i', $e % 4 === 1 ? 1 : -1);
    }

    /** "= a + bi", then which of the two is asked for. */
    private static function partOf(string $start, int $real, int $imaginary): array {
        return self::r(1, 2) === 1 ? self::num($start . "\n= a + bi\na = ?", $real) : self::num($start . "\n= a + bi\nb = ?", $imaginary);
    }

    private static function gen_cx_add(): array {
        [$a, $b, $c, $d] = [self::nonZero(-9, 9), self::nonZero(-9, 9), self::nonZero(-9, 9), self::nonZero(-9, 9)];
        return self::r(1, 2) === 1
            ? self::partOf('(' . self::cx($a, $b) . ') + (' . self::cx($c, $d) . ')', $a + $c, $b + $d)
            : self::partOf('(' . self::cx($a, $b) . ') − (' . self::cx($c, $d) . ')', $a - $c, $b - $d);
    }

    private static function gen_cx_multiply(): array {
        [$a, $b, $c, $d] = [self::nonZero(-5, 6), self::nonZero(-5, 6), self::nonZero(-5, 6), self::nonZero(-5, 6)];
        return self::partOf('(' . self::cx($a, $b) . ')(' . self::cx($c, $d) . ')', $a * $c - $b * $d, $a * $d + $b * $c);
    }

    private static function gen_cx_conjugate(): array {
        if (self::r(1, 2) === 1) {
            $a = self::nonZero(-7, 8);
            $b = self::r(1, 8);
            return self::num('(' . self::cx($a, $b) . ')(' . self::cx($a, -$b) . ') = ?', $a * $a + $b * $b);
        }
        [$a, $b, $c] = self::pick(self::TRIPLES);
        if (self::r(1, 2) === 1) {
            [$a, $b] = [$b, $a];
        }
        return self::num('|' . self::cx($a * self::pick([1, -1]), $b * self::pick([1, -1])) . '| = ?', $c);
    }

    private static function gen_cx_divide(): array {
        [$p, $q, $c, $d] = [self::nonZero(-4, 4), self::nonZero(-4, 4), self::nonZero(-3, 3), self::nonZero(-3, 3)];
        return self::partOf('(' . self::cx($p * $c - $q * $d, $p * $d + $q * $c) . ') ÷ (' . self::cx($c, $d) . ')', $p, $q);
    }

    private static function gen_cx_quadratic(): array {
        $a = self::nonZero(-6, 6);
        $b = self::r(1, 6);
        $start = self::quad(1, -2 * $a, $a * $a + $b * $b) . " = 0\nx = a ± bi, with b positive\n";
        return self::r(1, 2) === 1 ? self::num($start . 'a = ?', $a) : self::num($start . 'b = ?', $b);
    }

    // ---- Exponential equations --------------------------------------------------

    private static function gen_exp_same_base(): array {
        $p = self::pick([2, 2, 3, 5, 10]);
        $n = self::r(2, [2 => 9, 3 => 5, 5 => 4, 10 => 6][$p]);
        $power = self::big($p ** $n);
        switch (self::r(1, 3)) {
            case 1:
                return self::num("$p^x = $power\nx = ?", $n);
            case 2:
                $a = self::nonZero(-4, 5);
                return self::num("$p^(" . self::lin(1, $a) . ") = $power\nx = ?", $n - $a);
            default:
                $m = self::pick([2, 3]);
                $x = self::r(1, $p === 2 ? 4 : 2);
                return self::num("$p^({$m}x) = " . self::big($p ** ($m * $x)) . "\nx = ?", $x);
        }
    }

    /** base^x = target, and x as a fraction: [base, target, numerator, denominator]. */
    public const MATCHING_BASES = [
        ['4', '8', 3, 2], ['4', '32', 5, 2], ['8', '4', 2, 3], ['8', '16', 4, 3], ['8', '32', 5, 3], ['9', '27', 3, 2], ['9', '243', 5, 2],
        ['27', '9', 2, 3], ['27', '81', 4, 3], ['16', '8', 3, 4], ['16', '32', 5, 4], ['25', '125', 3, 2], ['4', '2', 1, 2], ['8', '2', 1, 3],
        ['27', '3', 1, 3], ['2', '1/8', -3, 1], ['3', '1/9', -2, 1], ['4', '1/2', -1, 2], ['4', '1/8', -3, 2], ['9', '1/3', -1, 2],
        ['1/2', '8', -3, 1], ['1/3', '9', -2, 1], ['8', '1/4', -2, 3], ['5', '1/25', -2, 1], ['32', '8', 3, 5], ['16', '2', 1, 4],
        ['1/2', '1/16', 4, 1], ['1/4', '8', -3, 2], ['9', '1/27', -3, 2], ['100', '1000', 3, 2],
    ];

    private static function gen_exp_match_bases(): array {
        [$base, $target, $n, $d] = self::pick(self::MATCHING_BASES);
        return self::fv((str_contains($base, '/') ? "($base)" : $base) . "^x = $target\nx = ?", $n, $d);
    }

    private static function gen_exp_both(): array {
        $p = self::pick([2, 3, 5]);
        $sq = $p * $p;
        $c = self::nonZero(-3, 5);
        switch (self::r(1, 4)) {
            case 1:     // 3x = 2(x + c)
                return self::num("$p^(3x) = $sq^(" . self::lin(1, $c) . ")\nx = ?", 2 * $c);
            case 2:     // x + c = 2x
                return self::num("$p^(" . self::lin(1, $c) . ") = $sq^x\nx = ?", $c);
            case 3:     // 4x = 2(x + c)
                return self::num("$p^(4x) = $sq^(" . self::lin(1, $c) . ")\nx = ?", $c);
            default:    // 3x = x + 2c
                return self::num($p ** 3 . "^x = $p^(" . self::lin(1, 2 * $c) . ")\nx = ?", $c);
        }
    }

    private static function gen_exp_growth(): array {
        $period = self::pick([2, 3, 5, 10]);
        switch (self::r(1, 3)) {
            case 1:
                $start = self::pick([3, 5, 10, 20, 50, 100]);
                $k = self::r(2, 6);
                return self::num("A colony of $start bacteria doubles every $period hours.\nHow many are there after " . $period * $k . ' hours?', $start * 2 ** $k);
            case 2:
                $start = self::pick([1, 2, 5, 10]);
                $k = self::r(2, 4);
                return self::num("A rumor starts with $start people and the number who know triples every $period days.\nHow many know after " . $period * $k . ' days?', $start * 3 ** $k);
            default:
                $end = self::pick([1, 3, 5, 10, 25]);
                $k = self::r(2, 5);
                return self::num($end * 2 ** $k . " grams of a substance halve every $period years.\nHow many grams are left after " . $period * $k . ' years?', $end);
        }
    }

    // ---- Logarithms -------------------------------------------------------------

    private static function gen_log_meaning(): array {
        $b = self::pick([2, 2, 3, 4, 5, 10]);
        $n = self::r(0, [2 => 10, 3 => 5, 4 => 5, 5 => 4, 10 => 6][$b]);
        return self::num(self::log($b, self::big($b ** $n)) . ' = ?', $n);
    }

    /** log base b of a number, as a fraction: [base, the number, numerator, denominator]. */
    public const FRACTION_LOGS = [
        [2, '(1/8)', -3, 1], [2, '(1/4)', -2, 1], [2, '(1/2)', -1, 1], [2, '(1/32)', -5, 1], [3, '(1/9)', -2, 1], [3, '(1/27)', -3, 1],
        [10, '0.01', -2, 1], [10, '0.001', -3, 1], [10, '0.1', -1, 1], [5, '(1/25)', -2, 1], [4, '2', 1, 2], [9, '3', 1, 2], [8, '2', 1, 3],
        [27, '3', 1, 3], [4, '8', 3, 2], [8, '4', 2, 3], [9, '27', 3, 2], [2, '√2', 1, 2], [3, '√3', 1, 2], [16, '8', 3, 4], [25, '5', 1, 2],
        [4, '(1/2)', -1, 2], [10, '√10', 1, 2], [8, '16', 4, 3], [5, '√5', 1, 2], [4, '(1/8)', -3, 2], [16, '2', 1, 4], [25, '125', 3, 2],
    ];

    private static function gen_log_fractions(): array {
        [$b, $of, $n, $d] = self::pick(self::FRACTION_LOGS);
        return self::fv(self::log($b, $of) . ' = ?', $n, $d);
    }

    private static function gen_log_add(): array {
        // [base, one number, the other, the answer]: the two numbers multiply to base^answer
        [$b, $u, $v, $n] = self::pick([
            [6, 4, 9, 2], [6, 2, 3, 1], [6, 12, 3, 2], [6, 8, 27, 3], [6, 2, 18, 2], [10, 4, 25, 2], [10, 2, 5, 1], [10, 20, 5, 2], [10, 8, 125, 3],
            [10, 50, 2, 2], [10, 40, 25, 3], [12, 3, 4, 1], [12, 9, 16, 2], [12, 2, 72, 2], [15, 3, 5, 1], [15, 9, 25, 2], [14, 2, 7, 1],
            [4, 2, 8, 2], [4, 32, 2, 3], [9, 3, 27, 2], [8, 2, 4, 1], [8, 16, 4, 2], [20, 4, 5, 1], [20, 16, 25, 2], [10, 250, 4, 3],
        ]);
        if (self::r(1, 2) === 1) {
            [$u, $v] = [$v, $u];
        }
        return self::num(self::log($b, (string)$u) . ' + ' . self::log($b, (string)$v) . ' = ?', $n);
    }

    private static function gen_log_subtract(): array {
        $b = self::pick([2, 3, 5, 10]);
        $m = self::pick([2 => [3, 5, 7, 11], 3 => [2, 4, 5, 7], 5 => [2, 3, 4, 6], 10 => [2, 3, 4, 7]][$b]);
        $n = self::r(1, [2 => 6, 3 => 4, 5 => 3, 10 => 4][$b]);
        return self::num(self::log($b, self::big($m * $b ** $n)) . ' − ' . self::log($b, (string)$m) . ' = ?', $n);
    }

    private static function gen_log_power(): array {
        if (self::r(1, 3) === 1) {
            $b = self::pick([2, 3, 5, 7]);
            $a = self::r(2, 9);
            if (self::r(1, 3) === 1) {
                return self::num(self::log($b, 'x') . ' = ' . 2 * $a . "\n" . self::log($b, '√x') . ' = ?', $a);
            }
            $k = self::r(2, 6);
            return self::num(self::log($b, 'x') . " = $a\n" . self::log($b, 'x' . self::sup($k)) . ' = ?', $a * $k);
        }
        [$b, $j] = self::pick([[2, 2], [2, 3], [3, 2], [2, 4], [5, 2], [3, 3], [10, 2], [10, 3]]);
        $k = self::r(3, 12);
        return self::num(self::log($b, $b ** $j . self::sup($k)) . ' = ?', $j * $k);
    }

    private static function gen_log_solve(): array {
        switch (self::r(1, 3)) {
            case 1:
                $b = self::pick([2, 3, 4, 5, 10]);
                $n = self::r(2, [2 => 8, 3 => 4, 4 => 4, 5 => 3, 10 => 5][$b]);
                return self::num(self::log($b, 'x') . " = $n\nx = ?", $b ** $n);
            case 2:
                $b = self::pick([2, 3, 5, 10]);
                $n = self::r(2, [2 => 6, 3 => 4, 5 => 3, 10 => 3][$b]);
                $a = self::nonZero(-9, 9);
                return self::num(self::log($b, '(' . self::lin(1, $a) . ')') . " = $n\nx = ?", $b ** $n - $a);
            default:
                $n = self::pick([2, 3]);
                $x = self::r(2, $n === 2 ? 12 : 6);
                return self::num('logₓ ' . $x ** $n . " = $n\nx = ?", $x);
        }
    }

    /** log base b of a number that is another power of the same root: [base, the number, numerator, denominator]. */
    public const CHANGE_OF_BASE = [
        [8, 32, 5, 3], [4, 32, 5, 2], [9, 243, 5, 2], [16, 64, 3, 2], [27, 81, 4, 3], [32, 4, 2, 5], [8, 128, 7, 3], [4, 128, 7, 2],
        [16, 32, 5, 4], [25, 125, 3, 2], [27, 243, 5, 3], [32, 8, 3, 5], [64, 16, 2, 3], [81, 27, 3, 4],
    ];

    private static function gen_log_change_base(): array {
        if (self::r(1, 2) === 1) {
            [$b, $of, $n, $d] = self::pick(self::CHANGE_OF_BASE);
            return self::fv(self::log($b, (string)$of) . ' = ?', $n, $d);
        }
        $a = self::pick([2, 3, 5]);
        $mid = self::pick([2 => [3, 5, 6, 7, 10], 3 => [2, 5, 7, 10], 5 => [2, 3, 7]][$a]);
        $n = self::r(2, [2 => 6, 3 => 4, 5 => 3][$a]);
        return self::num(self::log($a, (string)$mid) . ' × ' . self::log($mid, (string)$a ** $n) . ' = ?', $n);
    }

    // ---- Sequences and series ---------------------------------------------------

    /** "3, 7, 11, 15, ..." @param int[] $terms */
    private static function listed(array $terms): string {
        return implode(', ', array_map([self::class, 'big'], $terms)) . ', ...';
    }

    private static function gen_seq_arith_nth(): array {
        $a = self::r(-9, 20);
        $d = self::nonZero(-6, 9);
        $n = self::r(10, 50);
        return self::num(self::listed([$a, $a + $d, $a + 2 * $d, $a + 3 * $d]) . "\nWhat is term $n?", $a + ($n - 1) * $d);
    }

    private static function gen_seq_arith_sum(): array {
        switch (self::r(1, 3)) {
            case 1:
                $n = self::r(20, 100);
                return self::num("1 + 2 + 3 + ... + $n = ?", intdiv($n * ($n + 1), 2));
            case 2:
                $a = self::r(1, 9);
                $d = self::r(2, 5);
                $n = self::r(8, 20);
                $last = $a + ($n - 1) * $d;
                return self::num("$a + " . ($a + $d) . ' + ' . ($a + 2 * $d) . " + ... + $last = ?", intdiv($n * ($a + $last), 2));
            default:
                $a = self::r(-5, 12);
                $d = self::nonZero(-3, 6);
                $n = self::r(8, 30);
                return self::num(self::listed([$a, $a + $d, $a + 2 * $d]) . "\nSum of the first $n terms?", intdiv($n * (2 * $a + ($n - 1) * $d), 2));
        }
    }

    private static function gen_seq_geo_nth(): array {
        if (self::r(1, 4) === 1) {
            // halving
            $k = self::r(6, 9);
            $a = 2 ** $k * self::pick([1, 3, 5]);
            $n = self::r(5, $k + 1);
            return self::num(self::listed([$a, intdiv($a, 2), intdiv($a, 4)]) . "\nWhat is term $n?", intdiv($a, 2 ** ($n - 1)));
        }
        $ratio = self::pick([2, 2, 3, -2, 10]);
        $a = self::pick([1, 2, 3, 5]);
        $n = self::r(5, [2 => 10, 3 => 7, -2 => 9, 10 => 7][$ratio]);
        return self::num(self::listed([$a, $a * $ratio, $a * $ratio ** 2]) . "\nWhat is term $n?", $a * $ratio ** ($n - 1));
    }

    private static function gen_seq_geo_sum(): array {
        if (self::r(1, 3) === 1) {
            $k = self::r(5, 10);
            return self::num('1 + 2 + 4 + 8 + ... + ' . 2 ** $k . ' = ?', 2 ** ($k + 1) - 1);
        }
        $ratio = self::pick([2, 3]);
        $a = self::pick([1, 2, 3, 5]);
        $n = $ratio === 2 ? self::r(5, 9) : self::r(4, 6);
        return self::num(self::listed([$a, $a * $ratio, $a * $ratio ** 2]) . "\nSum of the first $n terms?", intdiv($a * ($ratio ** $n - 1), $ratio - 1));
    }

    private static function gen_seq_infinite(): array {
        $k = self::r(1, 6);
        if (self::r(1, 3) === 1) {
            // the terms written out
            if (self::r(1, 2) === 1) {
                return self::num(4 * $k . ' + ' . 2 * $k . " + $k + ... = ?", 8 * $k);
            }
            return self::num(18 * $k . ' + ' . 6 * $k . ' + ' . 2 * $k . ' + ... = ?', 27 * $k);
        }
        [$num, $den] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [-1, 2], [-1, 3], [1, 5], [2, 5], [-2, 3]]);
        $a = self::r(1, 12);
        return self::fv("An infinite geometric series has first term $a and ratio " . self::shown(self::fr($num, $den)) . ".\nIts sum = ?", $a * $den, $den - $num);
    }

    private static function gen_seq_sigma(): array {
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(3, 6);
                return self::num("Σ k²\nfor k = 1 to $n\n= ?", intdiv($n * ($n + 1) * (2 * $n + 1), 6));
            case 2:
                $n = self::r(3, 7);
                return self::num("Σ 2^k\nfor k = 1 to $n\n= ?", 2 ** ($n + 1) - 2);
            default:
                $m = self::r(1, 5);
                $b = self::nonZero(-5, 9);
                $n = self::r(4, 12);
                return self::num('Σ (' . self::lin($m, $b, 'k') . ")\nfor k = 1 to $n\n= ?", $m * intdiv($n * ($n + 1), 2) + $b * $n);
        }
    }

    // ---- Trigonometry -----------------------------------------------------------

    /** A right triangle seen from angle A: [opposite, adjacent, hypotenuse]. @return array{0:int,1:int,2:int} */
    private static function rightTriangle(): array {
        [$o, $a, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [20, 21, 29]]);
        return self::r(1, 2) === 1 ? [$a, $o, $h] : [$o, $a, $h];
    }

    private static function gen_trig_sohcahtoa(): array {
        $k = self::r(1, 3);
        [$o, $a, $h] = array_map(static fn(int $side): int => $side * $k, self::rightTriangle());
        $start = "A right triangle has angle A.\nOpposite A: $o. Next to A: $a. Hypotenuse: $h.\n";
        switch (self::r(1, 3)) {
            case 1:
                return self::fv($start . 'sin A = ?', $o, $h);
            case 2:
                return self::fv($start . 'cos A = ?', $a, $h);
            default:
                return self::fv($start . 'tan A = ?', $o, $a);
        }
    }

    private static function gen_trig_find_side(): array {
        [$o, $a, $h] = self::rightTriangle();
        $k = self::r(2, 6);
        $start = 'In a right triangle, ';
        switch (self::r(1, 4)) {
            case 1:
                return self::num($start . "sin A = $o/$h and the hypotenuse is " . $h * $k . ".\nThe side opposite A = ?", $o * $k);
            case 2:
                return self::num($start . "cos A = $a/$h and the hypotenuse is " . $h * $k . ".\nThe side next to A = ?", $a * $k);
            case 3:
                return self::num($start . "tan A = $o/$a and the side next to A is " . $a * $k . ".\nThe side opposite A = ?", $o * $k);
            default:
                return self::num($start . "sin A = $o/$h and the side opposite A is " . $o * $k . ".\nThe hypotenuse = ?", $h * $k);
        }
    }

    /** sin, cos and tan of the angles with exact values, as they are typed: degrees => [sin, cos, tan] (tan null where there is none). */
    public const EXACT = [
        0 => ['0', '1', '0'], 30 => ['1/2', 'sqrt(3)/2', 'sqrt(3)/3'], 45 => ['sqrt(2)/2', 'sqrt(2)/2', '1'], 60 => ['sqrt(3)/2', '1/2', 'sqrt(3)'],
        90 => ['1', '0', null], 120 => ['sqrt(3)/2', '-1/2', '-sqrt(3)'], 135 => ['sqrt(2)/2', '-sqrt(2)/2', '-1'], 150 => ['1/2', '-sqrt(3)/2', '-sqrt(3)/3'],
        180 => ['0', '-1', '0'], 210 => ['-1/2', '-sqrt(3)/2', 'sqrt(3)/3'], 225 => ['-sqrt(2)/2', '-sqrt(2)/2', '1'], 240 => ['-sqrt(3)/2', '-1/2', 'sqrt(3)'],
        270 => ['-1', '0', null], 300 => ['-sqrt(3)/2', '1/2', '-sqrt(3)'], 315 => ['-sqrt(2)/2', 'sqrt(2)/2', '-1'], 330 => ['-1/2', 'sqrt(3)/2', '-sqrt(3)/3'],
        360 => ['0', '1', '0'],
    ];

    /** One of sin, cos, tan of one of $angles (degrees), exactly. */
    private static function exactValue(array $angles): array {
        do {
            $angle = self::pick($angles);
            $f = self::r(0, 2);
        } while (self::EXACT[$angle][$f] === null);
        return self::val(['sin', 'cos', 'tan'][$f] . " {$angle}° = ?", self::EXACT[$angle][$f], 'sqrt');
    }

    private static function gen_trig_special(): array {
        return self::exactValue([0, 30, 30, 45, 45, 60, 60, 90]);
    }

    private static function gen_trig_radians(): array {
        $degrees = self::pick([30, 45, 60, 90, 120, 135, 150, 180, 210, 225, 240, 270, 300, 315, 330, 360]);
        $g = self::gcd($degrees, 180);
        $num = intdiv($degrees, $g);
        $den = intdiv(180, $g);
        if (self::r(1, 2) === 1) {
            return self::num(($num === 1 ? '' : $num) . 'π' . ($den === 1 ? '' : '/' . $den) . ' radians = ?°', $degrees);
        }
        return self::fv("{$degrees}° = ?π radians", $num, $den);
    }

    private static function gen_trig_unit_circle(): array {
        return self::exactValue([120, 135, 150, 180, 210, 225, 240, 270, 300, 315, 330, 360]);
    }

    private static function gen_trig_pythagorean(): array {
        [$o, $a, $h] = self::rightTriangle();
        switch (self::r(1, 4)) {
            case 1:
                return self::fv("A is an acute angle and sin A = $o/$h.\ncos A = ?", $a, $h);
            case 2:
                return self::fv("A is an acute angle and cos A = $a/$h.\ntan A = ?", $o, $a);
            case 3:
                return self::fv("A is between 90° and 180° and sin A = $o/$h.\ncos A = ?", -$a, $h);
            default:
                return self::fv("A is between 90° and 180° and sin A = $o/$h.\ntan A = ?", -$o, $a);
        }
    }

    private static function gen_trig_waves(): array {
        $a = self::r(2, 9);
        $d = self::nonZero(-6, 6);
        $f = self::pick(['sin', 'cos']);
        switch (self::r(1, 5)) {
            case 1:
                return self::num("y = $a $f x" . self::tail($d) . "\nLargest value of y?", $a + $d);
            case 2:
                return self::num("y = $a $f x" . self::tail($d) . "\nSmallest value of y?", $d - $a);
            case 3:
                return self::num("y = $a $f(" . self::r(2, 6) . "x)\nAmplitude?", $a);
            case 4:
                $k = self::pick([2, 3, 4, 5, 6, 8, 9, 10, 12]);
                return self::num("y = $f({$k}x)\nPeriod, in degrees?", intdiv(360, $k));
            default:
                $k = self::pick([2, 3, 4]);
                return self::num("y = $f(x/$k)\nPeriod, in degrees?", 360 * $k);
        }
    }

    private static function gen_trig_cosine_law(): array {
        $k = self::r(1, 3);
        switch (self::r(1, 3)) {
            case 1:     // c² = a² + b² − ab
                [$a, $b, $c] = self::pick([[3, 8, 7], [5, 8, 7], [7, 15, 13], [8, 15, 13], [5, 21, 19], [16, 21, 19]]);
                $angle = 60;
                break;
            case 2:     // c² = a² + b² + ab
                [$a, $b, $c] = self::pick([[3, 5, 7], [7, 8, 13], [5, 16, 19]]);
                $angle = 120;
                break;
            default:
                [$a, $b, $c] = self::pick(self::TRIPLES);
                $angle = 90;
        }
        return self::num('A triangle has sides ' . $a * $k . ' and ' . $b * $k . " with a {$angle}° angle between them.\nThe third side = ?", $c * $k);
    }

    private static function gen_trig_area(): array {
        $a = self::r(3, 12);
        $b = self::r(2, 10) * 2;
        $angle = self::pick([30, 150, 90, 60, 30]);
        $start = "A triangle has sides $a and $b with a {$angle}° angle between them.\nIts area = ?";
        if ($angle === 90) {
            return self::num($start, intdiv($a * $b, 2));
        }
        if ($a * $b % 4 !== 0) {
            $a *= 2;
            $start = "A triangle has sides $a and $b with a {$angle}° angle between them.\nIts area = ?";
        }
        $quarter = intdiv($a * $b, 4);
        return $angle === 60 ? self::val($start, $quarter . 'sqrt(3)', 'sqrt') : self::num($start, $quarter);
    }

    // ---- Matrices ---------------------------------------------------------------

    /** "Row 1, column 2", with the place it means in a 2 by 2. @return array{0:string,1:int,2:int} */
    private static function place(): array {
        $i = self::r(0, 1);
        $j = self::r(0, 1);
        return ['Row ' . ($i + 1) . ', column ' . ($j + 1), $i, $j];
    }

    private static function gen_mat_entry(): array {
        [$rows, $columns] = self::pick([[2, 3], [3, 2], [3, 3]]);
        $numbers = range(-9, 9);
        $m = [];
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $columns; $j++) {
                $at = self::r(0, count($numbers) - 1);
                $m[$i][$j] = $numbers[$at];
                array_splice($numbers, $at, 1);
            }
        }
        $i = self::r(0, $rows - 1);
        $j = self::r(0, $columns - 1);
        return self::num(self::mat($m) . "\nThe entry in row " . ($i + 1) . ', column ' . ($j + 1) . '?', $m[$i][$j]);
    }

    private static function gen_mat_add(): array {
        $a = self::mat2(-9, 9);
        $b = self::mat2(-9, 9);
        [$where, $i, $j] = self::place();
        $minus = self::r(1, 2) === 1;
        return self::num(self::mat($a) . "\n" . ($minus ? '−' : '+') . "\n" . self::mat($b) . "\n$where of the answer?", $minus ? $a[$i][$j] - $b[$i][$j] : $a[$i][$j] + $b[$i][$j]);
    }

    private static function gen_mat_scalar(): array {
        $a = self::mat2(-7, 9);
        [$where, $i, $j] = self::place();
        do {
            $k = self::nonZero(-5, 7);
        } while ($k === 1);
        if (self::r(1, 3) === 1) {
            $b = self::mat2(-7, 9);
            $k = abs($k) + (int)(abs($k) === 1);
            return self::num("A is\n" . self::mat($a) . "\nB is\n" . self::mat($b) . "\n$where of {$k}A − B?", $k * $a[$i][$j] - $b[$i][$j]);
        }
        return self::num(self::n($k) . " ×\n" . self::mat($a) . "\n$where of the answer?", $k * $a[$i][$j]);
    }

    private static function gen_mat_det(): array {
        $m = self::mat2(-6, 9);
        return self::num(self::mat($m) . "\nDeterminant?", $m[0][0] * $m[1][1] - $m[0][1] * $m[1][0]);
    }

    private static function gen_mat_vector(): array {
        $m = self::mat2(-5, 7);
        $x = self::nonZero(-5, 6);
        $y = self::nonZero(-5, 6);
        $i = self::r(0, 1);
        return self::num(self::mat($m) . "\n×\n" . self::mat([[$x], [$y]]) . "\n" . ['Top', 'Bottom'][$i] . ' entry of the answer?', $m[$i][0] * $x + $m[$i][1] * $y);
    }

    private static function gen_mat_multiply(): array {
        $a = self::mat2(-3, 5);
        $b = self::mat2(-3, 5);
        [$where, $i, $j] = self::place();
        return self::num(self::mat($a) . "\n×\n" . self::mat($b) . "\n$where of the answer?", $a[$i][0] * $b[0][$j] + $a[$i][1] * $b[1][$j]);
    }

    private static function gen_mat_inverse(): array {
        // Two shears multiplied together, so the determinant is 1 and the inverse has whole entries.
        $p = self::nonZero(-3, 4);
        $q = self::nonZero(-3, 4);
        $s = self::r(0, 2);
        $m = [[1 + $p * $q, (1 + $p * $q) * $s + $p], [$q, $q * $s + 1]];
        $inverse = [[$m[1][1], -$m[0][1]], [-$m[1][0], $m[0][0]]];
        [$where, $i, $j] = self::place();
        return self::num(self::mat($m) . "\nIts determinant is 1.\n$where of its inverse?", $inverse[$i][$j]);
    }

    private static function gen_mat_singular(): array {
        // [ k b ] [ c d ] with kd = bc
        $k = self::nonZero(-6, 8);
        $d = self::nonZero(-6, 8);
        $divisors = array_values(array_filter(range(1, abs($k * $d)), static fn(int $t): bool => ($k * $d) % $t === 0));
        $b = self::pick($divisors) * self::pick([1, -1]);
        $c = intdiv($k * $d, $b);
        $rows = self::r(1, 2) === 1
            ? '[ k' . self::MATRIX_GAP . self::n($b) . " ]\n[ " . self::n($c) . self::MATRIX_GAP . self::n($d) . ' ]'
            : '[ ' . self::n($d) . self::MATRIX_GAP . self::n($b) . " ]\n[ " . self::n($c) . self::MATRIX_GAP . 'k ]';
        return self::num($rows . "\nhas no inverse.\nk = ?", $k);
    }

    // ---- Conic sections ---------------------------------------------------------

    private static function gen_con_circle_center(): array {
        $h = self::nonZero(-9, 9);
        $k = self::nonZero(-9, 9);
        $radius = self::r(2, 12);
        $start = '(' . self::lin(1, -$h) . ')² + (' . self::lin(1, -$k, 'y') . ')² = ' . $radius * $radius . "\n";
        switch (self::r(1, 3)) {
            case 1:
                return self::num($start . "Center: (h, k)\nh = ?", $h);
            case 2:
                return self::num($start . "Center: (h, k)\nk = ?", $k);
            default:
                return self::num($start . 'Radius?', $radius);
        }
    }

    private static function gen_con_circle_complete(): array {
        $h = self::nonZero(-6, 6);
        $k = self::nonZero(-6, 6);
        $radius = self::r(2, 9);
        $start = self::poly([[1, 'x²'], [1, 'y²'], [-2 * $h, 'x'], [-2 * $k, 'y'], [$h * $h + $k * $k - $radius * $radius, '']]) . " = 0\n";
        switch (self::r(1, 4)) {
            case 1:
                return self::num($start . "Center: (h, k)\nh = ?", $h);
            case 2:
                return self::num($start . "Center: (h, k)\nk = ?", $k);
            default:
                return self::num($start . 'Radius?', $radius);
        }
    }

    private static function gen_con_focus(): array {
        $p = self::nonZero(-6, 6);
        return self::r(1, 2) === 1
            ? self::num('x² = ' . self::n(4 * $p) . "y\nFocus: (0, ?)", $p)
            : self::num('y² = ' . self::n(4 * $p) . "x\nFocus: (?, 0)", $p);
    }

    private static function gen_con_directrix(): array {
        $p = self::nonZero(-6, 6);
        return self::r(1, 2) === 1
            ? self::num('x² = ' . self::n(4 * $p) . "y\nDirectrix: y = ?", -$p)
            : self::num('y² = ' . self::n(4 * $p) . "x\nDirectrix: x = ?", -$p);
    }

    private static function gen_con_focus_fraction(): array {
        $focus = self::r(1, 3) !== 1;
        $ask = $focus ? 'Focus: (0, ?)' : 'Directrix: y = ?';
        $sign = $focus ? 1 : -1;
        if (self::r(1, 2) === 1) {
            $a = self::r(1, 6);
            return self::fv('y = ' . ($a === 1 ? '' : $a) . "x²\n$ask", $sign, 4 * $a);
        }
        $m = self::pick([2, 4, 6, 8, 10, 12, 16, 20]);
        return self::fv("y = x²/$m\n$ask", $sign * $m, 4);
    }

    private static function gen_con_parabola_moved(): array {
        $h = self::nonZero(-6, 6);
        $k = self::nonZero(-6, 6);
        $p = self::nonZero(-4, 5);
        if (self::r(1, 2) === 1) {
            $start = '(' . self::lin(1, -$h) . ')² = ' . self::n(4 * $p) . '(' . self::lin(1, -$k, 'y') . ")\n";
            return self::r(1, 2) === 1
                ? self::num($start . 'Focus: (' . self::n($h) . ', ?)', $k + $p)
                : self::num($start . 'Directrix: y = ?', $k - $p);
        }
        $start = '(' . self::lin(1, -$k, 'y') . ')² = ' . self::n(4 * $p) . '(' . self::lin(1, -$h) . ")\n";
        return self::r(1, 2) === 1
            ? self::num($start . 'Focus: (?, ' . self::n($k) . ')', $h + $p)
            : self::num($start . 'Directrix: x = ?', $h - $p);
    }

    private static function gen_con_ellipse_axes(): array {
        do {
            $long = self::r(3, 12);
            $short = self::r(2, 11);
        } while ($short >= $long);
        [$underX, $underY] = self::r(1, 2) === 1 ? [$long, $short] : [$short, $long];
        $start = 'x²/' . $underX * $underX . ' + y²/' . $underY * $underY . " = 1\n";
        switch (self::r(1, 4)) {
            case 1:
                return self::num($start . 'Length of the major axis?', 2 * $long);
            case 2:
                return self::num($start . 'Length of the minor axis?', 2 * $short);
            case 3:
                return self::num($start . 'It crosses the x-axis at x = ±?', $underX);
            default:
                return self::num($start . 'It crosses the y-axis at y = ±?', $underY);
        }
    }

    private static function gen_con_ellipse_foci(): array {
        [$leg, $other, $long] = self::pick(self::TRIPLES);
        $short = self::r(1, 2) === 1 ? $leg : $other;
        $c = $short === $leg ? $other : $leg;
        [$underX, $underY] = self::r(1, 2) === 1 ? [$long, $short] : [$short, $long];
        $start = 'x²/' . $underX * $underX . ' + y²/' . $underY * $underY . " = 1\n";
        switch (self::r(1, 3)) {
            case 1:
                return self::num($start . 'Distance from the center to each focus?', $c);
            case 2:
                return self::num($start . 'Distance between the two foci?', 2 * $c);
            default:
                return self::num($start . "From any point on the ellipse, the distances to the two foci add up to?", 2 * $long);
        }
    }

    private static function gen_con_hyperbola(): array {
        [$a, $b, $c] = self::pick(self::TRIPLES);
        if (self::r(1, 2) === 1) {
            [$a, $b] = [$b, $a];
        }
        $sideways = self::r(1, 2) === 1;
        $start = ($sideways ? 'x²/' . $a * $a . ' − y²/' . $b * $b : 'y²/' . $a * $a . ' − x²/' . $b * $b) . " = 1\n";
        switch (self::r(1, 3)) {
            case 1:
                return self::num($start . 'Distance from the center to each focus?', $c);
            case 2:
                return self::num($start . ($sideways ? 'It crosses the x-axis at x = ±?' : 'It crosses the y-axis at y = ±?'), $a);
            default:
                return $sideways
                    ? self::fv($start . 'Slope of the asymptote that goes up to the right?', $b, $a)
                    : self::fv($start . 'Slope of the asymptote that goes up to the right?', $a, $b);
        }
    }

    // ---- Contest algebra --------------------------------------------------------

    private static function gen_ct_reciprocal(): array {
        $k = self::r(3, 9);
        switch (self::r(1, 4)) {
            case 1:
                return self::num("x − 1/x = $k\nx² + 1/x² = ?", $k * $k + 2);
            case 2:
                $k = self::r(3, 5);
                return self::num("x + 1/x = $k\nx³ + 1/x³ = ?", $k ** 3 - 3 * $k);
            default:
                return self::num("x + 1/x = $k\nx² + 1/x² = ?", $k * $k - 2);
        }
    }

    private static function gen_ct_sum_product(): array {
        $case = self::r(1, 4);
        do {    // real x and y, so that every answer makes sense
            $s = $case === 2 ? self::nonZero(-5, 6) : self::nonZero(-9, 12);
            $p = self::nonZero(-12, 20);
        } while ($s * $s - 4 * $p < 0);
        $start = 'x + y = ' . self::n($s) . "\nxy = " . self::n($p) . "\n";
        switch ($case) {
            case 1:
                return self::num($start . '(x − y)² = ?', $s * $s - 4 * $p);
            case 2:
                return self::num($start . 'x³ + y³ = ?', $s ** 3 - 3 * $p * $s);
            default:
                return self::num($start . 'x² + y² = ?', $s * $s - 2 * $p);
        }
    }

    private static function gen_ct_rectangle(): array {
        // xy + ax + by = c is (x + b)(y + a) = c + ab; kept only when one pair of positive whole numbers fits.
        do {
            $x = self::r(1, 9);
            $y = self::r(1, 9);
            $a = self::r(1, 6);
            $b = self::r(1, 6);
            $product = ($x + $b) * ($y + $a);
            $fits = 0;
            for ($u = $b + 1; $u <= $product; $u++) {
                $fits += (int)($product % $u === 0 && intdiv($product, $u) > $a);
            }
        } while ($fits !== 1);
        [$letter, $answer] = self::r(1, 2) === 1 ? ['x', $x] : ['y', $y];
        return self::num("x and y are positive whole numbers.\n" . self::poly([[1, 'xy'], [$a, 'x'], [$b, 'y']]) . ' = ' . ($product - $a * $b) . "\n$letter = ?", $answer);
    }

    private static function gen_ct_vieta(): array {
        do {
            $s = self::nonZero(-9, 9);
            $p = self::nonZero(-9, 12);
        } while ($s * $s - 4 * $p <= 0);
        $start = "r and s are the solutions of\n" . self::quad(1, -$s, $p) . " = 0\n";
        switch (self::r(1, 4)) {
            case 1:
                return self::fv($start . '1/r + 1/s = ?', $s, $p);
            case 2:
                return self::num($start . '(r + 1)(s + 1) = ?', $p + $s + 1);
            case 3:
                return self::num($start . 'r²s + rs² = ?', $p * $s);
            default:
                return self::num($start . 'r² + s² = ?', $s * $s - 2 * $p);
        }
    }

    private static function gen_ct_factorial(): array {
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(5, 20);
                return self::num("$n!/" . ($n - 2) . '! = ?', $n * ($n - 1));
            case 2:
                $n = self::r(3, 7);
                return self::num("$n! = ?", (int)array_product(range(1, $n)));
            case 3:
                $n = self::r(5, 12);
                return self::num("$n!/(" . ($n - 2) . '! × 2!) = ?', self::choose($n, 2));
            default:
                $n = self::r(5, 10);
                $k = self::pick([2, 3, $n - 2, $n - 3]);
                return self::num("How many ways are there to choose $k things from $n?", self::choose($n, $k));
        }
    }

    private static function gen_ct_binomial(): array {
        $n = self::r(3, 6);
        $k = self::r(1, $n - 1);
        $a = self::pick([1, 1, 2, 3, -1, -2]);
        return self::num('(' . self::lin(1, $a) . ')' . self::sup($n) . "\nCoefficient of " . self::pow('x', $k) . ' = ?', self::choose($n, $k) * $a ** ($n - $k));
    }

    private static function gen_ct_coefficients(): array {
        do {
            $a = self::nonZero(-3, 4);
            $b = self::nonZero(-4, 5);
        } while ($a + $b === 0);
        $n = self::r(2, 5);
        $start = '(' . self::lin($a, $b) . ')' . self::sup($n) . " is multiplied out.\n";
        return self::r(1, 3) === 1
            ? self::num($start . 'Its constant term?', $b ** $n)
            : self::num($start . 'Sum of all its coefficients?', ($a + $b) ** $n);
    }
}
