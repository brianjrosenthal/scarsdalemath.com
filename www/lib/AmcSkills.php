<?php
declare(strict_types=1);

require_once __DIR__ . '/PuzzleGameSkills.php';
require_once __DIR__ . '/AmcBanks.php';
require_once __DIR__ . '/AmcFigures.php';
require_once __DIR__ . '/AmcMixedPuzzles.php';

/**
 * The Puzzle Game's "AMC 8–10" curriculum: levels in the style of the AMC 8
 * and AMC 10 contests, for the older grades (PuzzleGameSkills::CURRICULA).
 * Every problem is our own; none is taken from a contest.
 *
 * The levels are in STAGES, each pitched like a stretch of the tests
 * (Foundations = AMC 8 questions 1-10, Core = 11-20, ...). A stage ends with
 * a "mixed set": problems drawn from all the stage's levels, with five
 * answers to choose from as on the real test and one try at each. Every
 * level of every stage is open from the start (applyStages()): the stages
 * are an order to work in, not a lock.
 *
 * Problems are made by gen_{key without the prefix}() from patterns, as in
 * PuzzleGameSkills, whose helpers and dice these use. A puzzle is the same
 * array as there: ['skill', 'prompt', 'answer', 'show'], and a mixed set's
 * also has 'choices' (five answers as they are shown), with 'answer' then
 * the letter of the right one, and 'tries' => 1.
 *
 * TO ADD A LEVEL: add it to SKILLS among its stage's levels (before the
 * stage's mixed set), write its gen_...() and give it an AmcLessons entry.
 * Never rename or reuse a key: recorded times are filed under it.
 */
final class AmcSkills {

    /** Every key starts with this, which no other game's skill does. */
    public const PREFIX = 'amc_';

    /** The stages, in order: number => [name, what it is pitched like]. */
    public const STAGES = [
        1 => ['Foundations', 'like AMC 8 questions 1 to 10'],
        2 => ['Core', 'like AMC 8 questions 11 to 20'],
        3 => ['Challenge', 'like AMC 8 questions 21 to 25 and AMC 10 questions 1 to 10'],
        // The multi-skill levels (AmcMixedPuzzles): they end the AMC 8 part, so they come before Stages 4 and 5,
        // and are headed by their names alone, without a stage number (stageLabel()).
        6 => ['Multi-skill problems: Easy', 'two AMC 8 topics in one problem, like AMC 8 questions 6 to 12'],
        7 => ['Multi-skill problems: Medium', 'like AMC 8 questions 13 to 20'],
        8 => ['Multi-skill problems: Hard', 'like AMC 8 questions 21 to 25'],
        4 => ['Advanced', 'like AMC 10 questions 11 to 20'],
        5 => ['Expert', 'like AMC 10 questions 21 to 25'],
    ];

    /**
     * key => what it is, in the order the levels are played. 'cat' is the
     * heading it is listed under (CATEGORIES); 'mixed' marks a stage's mixed
     * set, which comes last in its stage; 'bank' marks a level whose
     * questions are written out in AmcBanks, not made by a gen_...();
     * 'trick' is the one thing to know.
     * @var array<string,array{stage:int,cat:string,title:string,trick:string,mixed?:bool,bank?:bool}>
     */
    private const AMC_8_SKILLS = [
        // ---- Stage 1: Foundations ----
        'amc_compute' => ['stage' => 1, 'cat' => 'arithmetic', 'title' => 'Clever computation',
            'trick' => 'Look for a shortcut before you multiply: a common factor to pull out, or a number that is nearly 100.'],
        'amc_fractions' => ['stage' => 1, 'cat' => 'arithmetic', 'title' => 'Fractions',
            'trick' => '"Of" means multiply. After part is taken away, the next fraction is of what is LEFT, not of the original.'],
        'amc_percents' => ['stage' => 1, 'cat' => 'arithmetic', 'title' => 'Percents',
            'trick' => 'A percent is a multiplier: 25% off means × 0.75, and 10% tax means × 1.10. Do them one after the other.'],
        'amc_ratios' => ['stage' => 1, 'cat' => 'arithmetic', 'title' => 'Ratios and proportions',
            'trick' => 'A ratio of 3 : 5 means 3 parts and 5 parts, 8 parts in all. Find the size of one part first.'],
        'amc_averages' => ['stage' => 1, 'cat' => 'arithmetic', 'title' => 'Averages',
            'trick' => 'Average × how many = total. Most average questions are really questions about the total.'],
        'amc_prime_factors' => ['stage' => 1, 'cat' => 'numbers', 'title' => 'Prime factorization',
            'trick' => 'Break the number down with small primes first: 2, 3, 5, 7, 11. Every whole number breaks into primes in exactly one way.'],
        'amc_divisibility' => ['stage' => 1, 'cat' => 'numbers', 'title' => 'Divisibility',
            'trick' => 'By 3 or 9: the digit sum. By 4: the last two digits. By 8: the last three. By 11: the alternating digit sum. By 6: both 2 and 3.'],
        'amc_word_equations' => ['stage' => 1, 'cat' => 'algebra', 'title' => 'Word equations',
            'trick' => 'Call the unknown x, turn each sentence into an equation, and solve.'],
        'amc_backwards' => ['stage' => 1, 'cat' => 'algebra', 'title' => 'Working backwards',
            'trick' => 'Start from the end and undo each step in reverse order.'],
        'amc_angles' => ['stage' => 1, 'cat' => 'geometry', 'title' => 'Angles',
            'trick' => 'A triangle\'s angles add to 180°. A straight line is 180°. An exterior angle equals the two far interior angles added.'],
        'amc_perimeter_area' => ['stage' => 1, 'cat' => 'geometry', 'title' => 'Perimeter and area',
            'trick' => 'Write the sides in terms of one unknown, use the perimeter to find it, then find the area.'],
        'amc_multiply_choices' => ['stage' => 1, 'cat' => 'counting', 'title' => 'Multiplication principle',
            'trick' => 'When you make one choice AND then another, multiply. When it is one thing OR another, add.'],
        'amc_single_events' => ['stage' => 1, 'cat' => 'probability', 'title' => 'Single events',
            'trick' => 'Probability = the outcomes you want ÷ all the outcomes, when each is equally likely.'],
        'amc_mixed_1' => ['stage' => 1, 'cat' => 'mixed', 'title' => 'Mixed set: Foundations', 'mixed' => true,
            'trick' => 'Five answers to choose from, as on the real test, and one try at each. If you are stuck, rule out the answers that cannot be right.'],

        // ---- Stage 2: Core ----
        'amc_percent_change' => ['stage' => 2, 'cat' => 'arithmetic', 'title' => 'Percent change',
            'trick' => 'Changes multiply; they do not add. Up 20% then down 20% is × 1.2 × 0.8 = 0.96, not back where you started.'],
        'amc_reverse_percents' => ['stage' => 2, 'cat' => 'arithmetic', 'title' => 'Reverse percents',
            'trick' => 'If a price after 20% off is $48, then $48 is 80% of the original. Divide by 0.80; do not add 20% of 48.'],
        'amc_rates' => ['stage' => 2, 'cat' => 'arithmetic', 'title' => 'Rates and unit conversion',
            'trick' => 'Carry the units along and cancel them. More workers means fewer days: workers × days stays the same.'],
        'amc_changing_averages' => ['stage' => 2, 'cat' => 'arithmetic', 'title' => 'Averages that change',
            'trick' => 'Find the total before and the total after. The difference is the number that was added or removed.'],
        'amc_divisors' => ['stage' => 2, 'cat' => 'numbers', 'title' => 'Counting divisors',
            'trick' => 'Write the prime factorization, add 1 to each exponent, and multiply: 360 = 2³ × 3² × 5 has 4 × 3 × 2 = 24 divisors.'],
        'amc_gcd_lcm' => ['stage' => 2, 'cat' => 'numbers', 'title' => 'GCD and LCM',
            'trick' => '"Biggest that fits both" is the GCD. "First time they line up again" is the LCM. And GCD × LCM = the product of the two numbers.'],
        'amc_units_digits' => ['stage' => 2, 'cat' => 'numbers', 'title' => 'Units digits',
            'trick' => 'Only the last digits matter, and powers repeat in a cycle of length 1, 2 or 4. Find the cycle and where the exponent lands in it.'],
        'amc_digits' => ['stage' => 2, 'cat' => 'numbers', 'title' => 'Digits and place value',
            'trick' => 'A two-digit number with digits t and u is 10t + u. Reversing it gives 10u + t, and the difference is 9 × (t − u).'],
        'amc_consecutive' => ['stage' => 2, 'cat' => 'numbers', 'title' => 'Even, odd and consecutive',
            'trick' => 'For an odd count of evenly spaced numbers, the middle one is the average: divide the sum by how many.'],
        'amc_two_unknowns' => ['stage' => 2, 'cat' => 'algebra', 'title' => 'Two unknowns',
            'trick' => 'Pretend every item is the cheaper kind. The money left over tells you how many are the dearer kind.'],
        'amc_ages_mixtures' => ['stage' => 2, 'cat' => 'algebra', 'title' => 'Ages and mixtures',
            'trick' => 'Ages: everyone gets older by the same amount. Mixtures: keep track of the amount of the pure stuff, which does not change when water is added.'],
        'amc_distance' => ['stage' => 2, 'cat' => 'algebra', 'title' => 'Distance, speed and time',
            'trick' => 'Average speed is total distance ÷ total time, never the average of the two speeds.'],
        'amc_work' => ['stage' => 2, 'cat' => 'algebra', 'title' => 'Work',
            'trick' => 'Add the rates, not the times: a job in 6 hours is 1/6 of the job each hour.'],
        'amc_sequences' => ['stage' => 2, 'cat' => 'algebra', 'title' => 'Sequences and patterns',
            'trick' => 'From one term to another there are (difference in position) steps. Find the size of a step first.'],
        'amc_exponents' => ['stage' => 2, 'cat' => 'algebra', 'title' => 'Exponents and roots',
            'trick' => 'Write everything as powers of the same base. A square root halves every exponent.'],
        'amc_inequalities' => ['stage' => 2, 'cat' => 'algebra', 'title' => 'Inequalities',
            'trick' => 'Solve each inequality for the edge, then count the whole numbers between the edges. Check whether each edge is included.'],
        'amc_polygons' => ['stage' => 2, 'cat' => 'geometry', 'title' => 'Polygons',
            'trick' => 'The exterior angles of any polygon add to 360°. For a regular one, each is 360° ÷ the number of sides, and the interior angle is 180° minus that.'],
        'amc_triangles' => ['stage' => 2, 'cat' => 'geometry', 'title' => 'Triangles and composite shapes',
            'trick' => 'Area = ½ × base × height, and any side can be the base. A triangle that spans a rectangle is half of it.'],
        'amc_pythagoras' => ['stage' => 2, 'cat' => 'geometry', 'title' => 'Pythagorean theorem',
            'trick' => 'Know the common triples and their multiples: 3-4-5, 5-12-13, 8-15-17, 7-24-25.'],
        'amc_circles' => ['stage' => 2, 'cat' => 'geometry', 'title' => 'Circles',
            'trick' => 'Circumference = 2πr and area = πr². Get the radius first; leave π as π.'],
        'amc_volume' => ['stage' => 2, 'cat' => 'geometry', 'title' => 'Volume and surface area',
            'trick' => 'A box has 6 faces in 3 matching pairs. Volume = length × width × height; a cylinder is πr² × height.'],
        'amc_coordinates' => ['stage' => 2, 'cat' => 'geometry', 'title' => 'Coordinate geometry',
            'trick' => 'Distance is Pythagoras on the change in x and the change in y. Slope is the change in y over the change in x.'],
        'amc_permutations' => ['stage' => 2, 'cat' => 'counting', 'title' => 'Permutations',
            'trick' => 'When order matters, the choices shrink by one each time: 5 × 4 × 3 ways to fill 1st, 2nd and 3rd from 5.'],
        'amc_combinations' => ['stage' => 2, 'cat' => 'counting', 'title' => 'Combinations',
            'trick' => 'When order does not matter, count with order and divide by the number of orders: choosing 3 from 8 is 8 × 7 × 6 ÷ 6.'],
        'amc_two_step_counting' => ['stage' => 2, 'cat' => 'counting', 'title' => 'Two-step counting',
            'trick' => 'Break it into two counts: choose and then arrange, or count everything and subtract what you do not want.'],
        'amc_sets' => ['stage' => 2, 'cat' => 'counting', 'title' => 'Overlapping sets',
            'trick' => 'In either group = first + second − both. The ones in both were counted twice.'],
        'amc_two_events' => ['stage' => 2, 'cat' => 'probability', 'title' => 'Two events',
            'trick' => 'List or count all the equally likely outcomes: two dice have 36, three coins have 8.'],
        'amc_at_least_one' => ['stage' => 2, 'cat' => 'probability', 'title' => 'At least one',
            'trick' => '"At least one" is 1 minus the chance of none. None is usually much easier to work out.'],
        'amc_clocks_calendars' => ['stage' => 2, 'cat' => 'logic', 'title' => 'Clocks and calendars',
            'trick' => 'Days of the week repeat every 7, so only the remainder matters. On a clock the hour hand moves 30° an hour and the minute hand 6° a minute.'],
        'amc_mixed_2' => ['stage' => 2, 'cat' => 'mixed', 'title' => 'Mixed set: Core', 'mixed' => true,
            'trick' => 'Five answers to choose from, as on the real test, and one try at each. Estimating can rule out most of the wrong answers.'],

        // ---- Stage 3: Challenge ----
        'amc_multi_step' => ['stage' => 3, 'cat' => 'arithmetic', 'title' => 'Multi-step percents and rates',
            'trick' => 'Do one step at a time and write down what each number means. A percent is always a percent OF something: check of what.'],
        'amc_power_remainders' => ['stage' => 3, 'cat' => 'numbers', 'title' => 'Remainders of large powers',
            'trick' => 'The remainders of the powers of a number repeat in a cycle. Find the cycle, then see where the exponent lands in it.'],
        'amc_modular' => ['stage' => 3, 'cat' => 'numbers', 'title' => 'Modular arithmetic',
            'trick' => 'To find a remainder, you may replace every number by its own remainder first, then add or multiply those.'],
        'amc_numbers_bank' => ['stage' => 3, 'cat' => 'numbers', 'title' => 'Number theory challenge', 'bank' => true,
            'trick' => 'Try small cases, look for a pattern, and ask what the prime factorization tells you.'],
        'amc_systems' => ['stage' => 3, 'cat' => 'algebra', 'title' => 'Systems of equations',
            'trick' => 'Before solving for each letter, try adding or subtracting the equations: often that gives what is asked for directly.'],
        'amc_radicals' => ['stage' => 3, 'cat' => 'algebra', 'title' => 'Exponents and radicals',
            'trick' => 'Pull square factors out of a root: √50 = √25 × √2 = 5√2. Roots of the same number add like x\'s.'],
        'amc_extremes' => ['stage' => 3, 'cat' => 'algebra', 'title' => 'Largest and smallest possible',
            'trick' => 'To make one thing as large as possible, make the others as small as the rules allow. For a fixed sum, a product is largest when the numbers are closest together.'],
        'amc_algebra_bank' => ['stage' => 3, 'cat' => 'algebra', 'title' => 'Algebra challenge', 'bank' => true,
            'trick' => 'Look for the expression that is asked for; you often do not need each unknown by itself. (x + y)² = x² + 2xy + y² is worth knowing.'],
        'amc_angle_chasing' => ['stage' => 3, 'cat' => 'geometry', 'title' => 'Angle chasing',
            'trick' => 'Mark every angle you can find: equal base angles in an isosceles triangle, 180° in a triangle and on a line, equal angles where a line crosses parallels.'],
        'amc_special_triangles' => ['stage' => 3, 'cat' => 'geometry', 'title' => 'Special right triangles',
            'trick' => 'Half a square: sides 1, 1, √2. Half an equilateral triangle: sides 1, √3, 2, with the 1 opposite the 30° angle.'],
        'amc_similar' => ['stage' => 3, 'cat' => 'geometry', 'title' => 'Similar figures',
            'trick' => 'If lengths are multiplied by k, areas are multiplied by k² and volumes by k³.'],
        'amc_painted_cubes' => ['stage' => 3, 'cat' => 'geometry', 'title' => 'Painted cubes',
            'trick' => 'Corners have 3 painted faces (always 8 of them), edge cubes 2, face centers 1, and the hidden inside is a cube 2 smaller each way.'],
        'amc_geometry_bank' => ['stage' => 3, 'cat' => 'geometry', 'title' => 'Geometry challenge', 'bank' => true,
            'trick' => 'Draw the figure large. Add a helpful line: a radius to a point on the circle, an altitude, a diagonal.'],
        'amc_casework' => ['stage' => 3, 'cat' => 'counting', 'title' => 'Careful casework',
            'trick' => 'Split into cases that do not overlap and together cover everything. Count each and add.'],
        'amc_complementary' => ['stage' => 3, 'cat' => 'counting', 'title' => 'Complementary counting',
            'trick' => 'When "at least one" or "not" appears, count everything and subtract the ones you do not want.'],
        'amc_arrangements' => ['stage' => 3, 'cat' => 'counting', 'title' => 'Arrangements with conditions',
            'trick' => 'Things that must stay together act as one block. Repeated letters: divide by the number of ways to shuffle the copies.'],
        'amc_grid_paths' => ['stage' => 3, 'cat' => 'counting', 'title' => 'Grid paths',
            'trick' => 'A shortest path is a string of rights and ups: choose which of the steps are the rights.'],
        'amc_counting_bank' => ['stage' => 3, 'cat' => 'counting', 'title' => 'Counting challenge', 'bank' => true,
            'trick' => 'Decide what you are really choosing. A hard count is often an easy count of something else.'],
        'amc_without_replacement' => ['stage' => 3, 'cat' => 'probability', 'title' => 'Without replacement',
            'trick' => 'After the first draw there is one fewer in the bag. Multiply the chance of the first by the chance of the second given the first.'],
        'amc_probability_counting' => ['stage' => 3, 'cat' => 'probability', 'title' => 'Probability by counting',
            'trick' => 'Count all the equally likely outcomes, count the ones you want, and divide.'],
        'amc_logic_bank' => ['stage' => 3, 'cat' => 'logic', 'title' => 'Logic challenge', 'bank' => true,
            'trick' => 'Start with the statement that pins something down for certain. For "be sure" questions, think about the worst luck possible.'],
        'amc_percent_geometry' => ['stage' => 3, 'cat' => 'two', 'title' => 'Percents meet geometry', 'bank' => true,
            'trick' => 'A length changed by a factor k changes an area by k² and a volume by k³. Turn each percent into its multiplier first.'],
        'amc_numbers_counting' => ['stage' => 3, 'cat' => 'two', 'title' => 'Numbers meet counting', 'bank' => true,
            'trick' => 'Use a divisibility rule to say which digits are allowed where, then count the ways.'],
        'amc_algebra_geometry' => ['stage' => 3, 'cat' => 'two', 'title' => 'Algebra meets geometry', 'bank' => true,
            'trick' => 'Name the unknown length x, write the geometry fact as an equation, and solve.'],
        'amc_rates_ratios' => ['stage' => 3, 'cat' => 'two', 'title' => 'Rates meet ratios', 'bank' => true,
            'trick' => 'Find how much is done in one unit of time. When part of a job is done, work out what fraction is left.'],
        'amc_stats_algebra' => ['stage' => 3, 'cat' => 'two', 'title' => 'Statistics meet algebra', 'bank' => true,
            'trick' => 'Turn the mean into a total. For a median, put the numbers in order and ask what is allowed on each side of the middle.'],
        'amc_mixed_3' => ['stage' => 3, 'cat' => 'mixed', 'title' => 'Mixed set: Challenge', 'mixed' => true,
            'trick' => 'Five answers to choose from, as on the real test, and one try at each. These take longer: read each one twice before you start.'],

    ];

    /** Stages 4 and 5: the AMC 10 part. */
    private const AMC_10_SKILLS = [
        // ---- Stage 4: Advanced ----
        'amc_quadratics' => ['stage' => 4, 'cat' => 'algebra', 'title' => 'Quadratics: factoring and roots',
            'trick' => 'Factor: find two numbers that multiply to the last number and add to the middle one. For x² + bx + c = 0 the solutions add to −b and multiply to c.'],
        'amc_quadratic_words' => ['stage' => 4, 'cat' => 'algebra', 'title' => 'Quadratic word problems',
            'trick' => 'Write the equation, move everything to one side, and factor. Throw away any solution that makes no sense, like a negative length.'],
        'amc_absolute_value' => ['stage' => 4, 'cat' => 'algebra', 'title' => 'Absolute value',
            'trick' => '|x − a| is the distance from x to a on the number line. |x − a| = b means x is b away from a, on either side.'],
        'amc_geometric_series' => ['stage' => 4, 'cat' => 'algebra', 'title' => 'Geometric sequences and series',
            'trick' => 'Each term is the one before times the ratio r. The sum of 1 + r + r² + … + rⁿ is (rⁿ⁺¹ − 1) ÷ (r − 1).'],
        'amc_functions' => ['stage' => 4, 'cat' => 'algebra', 'title' => 'Functions',
            'trick' => 'f(3) means put 3 wherever x is. For f(g(x)), work from the inside out.'],
        'amc_three_unknowns' => ['stage' => 4, 'cat' => 'algebra', 'title' => 'Three unknowns',
            'trick' => 'Add all the equations together first. The total often gives what is asked, or makes each unknown one subtraction away.'],
        'amc_factorizations' => ['stage' => 4, 'cat' => 'algebra', 'title' => 'Special factorizations',
            'trick' => 'a² − b² = (a + b)(a − b), and (a + b)² = a² + 2ab + b². Both run in either direction.'],
        'amc_advanced_algebra_bank' => ['stage' => 4, 'cat' => 'algebra', 'title' => 'Advanced algebra challenge', 'bank' => true,
            'trick' => 'Ask what the question really wants. Symmetric expressions like a³ + b³ can be built from a + b and ab without finding a and b.'],
        'amc_circle_parts' => ['stage' => 4, 'cat' => 'geometry', 'title' => 'Arcs, sectors and inscribed angles',
            'trick' => 'An arc or a sector is the same fraction of the circle as its angle is of 360°. An inscribed angle is half the arc it cuts off.'],
        'amc_lines' => ['stage' => 4, 'cat' => 'geometry', 'title' => 'Lines in the coordinate plane',
            'trick' => 'y = mx + b has slope m and crosses the y-axis at b. Two lines cross where their y\'s are equal: set the two expressions equal.'],
        'amc_triangle_area' => ['stage' => 4, 'cat' => 'geometry', 'title' => 'Triangle area formulas',
            'trick' => 'Heron: with s half the perimeter, area = √(s(s − a)(s − b)(s − c)). Also area = inradius × s.'],
        'amc_hexagons' => ['stage' => 4, 'cat' => 'geometry', 'title' => 'Regular hexagons',
            'trick' => 'A regular hexagon is six equilateral triangles meeting at its center, so its side equals the radius of the circle around it.'],
        'amc_solids' => ['stage' => 4, 'cat' => 'geometry', 'title' => 'Cones, spheres and pyramids',
            'trick' => 'A cone or pyramid is ⅓ × base area × height. A sphere has volume (4/3)πr³ and surface area 4πr².'],
        'amc_advanced_geometry_bank' => ['stage' => 4, 'cat' => 'geometry', 'title' => 'Advanced geometry challenge', 'bank' => true,
            'trick' => 'Two chords crossing inside a circle: the products of their pieces are equal. A tangent meets the radius at a right angle.'],
        'amc_bases' => ['stage' => 4, 'cat' => 'numbers', 'title' => 'Number bases',
            'trick' => 'In base b the places are worth 1, b, b², b³, … reading from the right, and the digits run from 0 to b − 1.'],
        'amc_divisor_sums' => ['stage' => 4, 'cat' => 'numbers', 'title' => 'Sums of divisors',
            'trick' => 'For n = 2ᵃ × 3ᵇ × …, the sum of the divisors is (1 + 2 + … + 2ᵃ)(1 + 3 + … + 3ᵇ)…'],
        'amc_factorials' => ['stage' => 4, 'cat' => 'numbers', 'title' => 'Factorials',
            'trick' => 'To count how many times a prime p divides n!, add n ÷ p, n ÷ p², n ÷ p³, … (whole-number parts only). Zeros at the end count the 5s.'],
        'amc_pascal' => ['stage' => 4, 'cat' => 'counting', 'title' => 'Pascal\'s triangle',
            'trick' => 'Row n holds the numbers of ways to choose 0, 1, 2, … from n things, and the row adds up to 2ⁿ.'],
        'amc_dependent_events' => ['stage' => 4, 'cat' => 'probability', 'title' => 'Dependent events',
            'trick' => '"Given that" shrinks the list of possible outcomes. Count only within the outcomes that are still possible.'],
        'amc_expected_value' => ['stage' => 4, 'cat' => 'probability', 'title' => 'Expected value',
            'trick' => 'The expected value is the long-run average: multiply each outcome by its probability and add.'],
        'amc_advanced_counting_bank' => ['stage' => 4, 'cat' => 'counting', 'title' => 'Advanced counting challenge', 'bank' => true,
            'trick' => 'Use symmetry: if two things are equally likely, each happens half the time. For identical objects into boxes, count the ways to place dividers.'],
        'amc_mixed_4' => ['stage' => 4, 'cat' => 'mixed', 'title' => 'Mixed set: Advanced', 'mixed' => true,
            'trick' => 'Five answers to choose from, as on the real test, and one try at each. On the AMC 10 a blank is worth more than a wrong answer, so learn which ones to leave.'],

        // ---- Stage 5: Expert ----
        'amc_vieta' => ['stage' => 5, 'cat' => 'algebra', 'title' => 'Vieta\'s formulas',
            'trick' => 'For x² − Sx + P = 0 the two solutions add to S and multiply to P. Anything symmetric in the solutions can be built from S and P without solving.'],
        'amc_polynomials' => ['stage' => 5, 'cat' => 'algebra', 'title' => 'Polynomials: remainders and roots',
            'trick' => 'The remainder when p(x) is divided by x − k is p(k). The sum of the coefficients is p(1).'],
        'amc_substitutions_bank' => ['stage' => 5, 'cat' => 'algebra', 'title' => 'Clever substitutions', 'bank' => true,
            'trick' => 'Give the awkward part a name. If a pattern repeats forever, the whole thing appears inside itself: call it x and write an equation for x.'],
        'amc_power_of_point' => ['stage' => 5, 'cat' => 'geometry', 'title' => 'Chords, tangents and power of a point',
            'trick' => 'Through any point P, the two distances along a line to the circle multiply to the same number. For a tangent, that number is the tangent length squared.'],
        'amc_triangle_centers' => ['stage' => 5, 'cat' => 'geometry', 'title' => 'Angle bisectors and triangle centers',
            'trick' => 'An angle bisector cuts the opposite side in the ratio of the two sides next to the angle. The medians meet two-thirds of the way along each.'],
        'amc_space_geometry' => ['stage' => 5, 'cat' => 'geometry', 'title' => 'Diagonals and cross-sections',
            'trick' => 'The diagonal through a box is √(a² + b² + c²): Pythagoras twice. Cut a solid with a plane and work in the flat slice.'],
        'amc_area_ratios_bank' => ['stage' => 5, 'cat' => 'geometry', 'title' => 'Areas by ratios', 'bank' => true,
            'trick' => 'Triangles with the same height have areas in the ratio of their bases. Similar figures have areas in the ratio of the squares of their sides.'],
        'amc_diophantine' => ['stage' => 5, 'cat' => 'numbers', 'title' => 'Whole-number equations',
            'trick' => 'In ax + by = c, find one solution, then step: x goes up by b while y goes down by a. With stamps worth a and b (no common factor), the largest amount you cannot make is ab − a − b.'],
        'amc_crt' => ['stage' => 5, 'cat' => 'numbers', 'title' => 'Two remainders at once',
            'trick' => 'List the numbers that fit the condition with the bigger divisor, and check each against the other. The answers then repeat every (product of the divisors).'],
        'amc_stars_bars' => ['stage' => 5, 'cat' => 'counting', 'title' => 'Stars and bars',
            'trick' => 'Sharing n identical things among k people is the same as placing k − 1 dividers among them: choose k − 1 places from n + k − 1.'],
        'amc_three_sets' => ['stage' => 5, 'cat' => 'counting', 'title' => 'Three overlapping sets',
            'trick' => 'Add the three sets, subtract the three overlaps of two, add back the overlap of all three.'],
        'amc_recursion' => ['stage' => 5, 'cat' => 'counting', 'title' => 'Counting by recursion',
            'trick' => 'Ask what the last step can be. The count for n is then the sum of the counts for the smaller cases that are left.'],
        'amc_geometric_probability' => ['stage' => 5, 'cat' => 'probability', 'title' => 'Geometric probability',
            'trick' => 'When a point is chosen at random in a region, probability is a ratio of lengths or areas. For two random numbers, draw a square and shade.'],
        'amc_expert_algebra_geometry' => ['stage' => 5, 'cat' => 'two', 'title' => 'Algebra meets geometry: expert', 'bank' => true,
            'trick' => 'Put the figure on coordinates, or turn the geometry into an equation in whole numbers and factor it.'],
        'amc_expert_numbers_counting' => ['stage' => 5, 'cat' => 'two', 'title' => 'Numbers meet counting: expert', 'bank' => true,
            'trick' => 'Write the prime factorization and count choices of exponents, or count the opposite and subtract.'],
        'amc_expert_probability' => ['stage' => 5, 'cat' => 'two', 'title' => 'Probability: expert', 'bank' => true,
            'trick' => 'For a game that can go on forever, call the probability p and write p in terms of itself. For random real numbers, find an area.'],
        'amc_mixed_5' => ['stage' => 5, 'cat' => 'mixed', 'title' => 'Mixed set: Expert', 'mixed' => true,
            'trick' => 'Five answers to choose from, as on the real test, and one try at each. These are the last five questions of the AMC 10: getting two of them is a fine result.'],
    ];

    /** Every level, in the order they are played: the AMC 8 stages, the multi-skill levels, then the AMC 10 stages. */
    public const SKILLS = self::AMC_8_SKILLS + AmcMixedPuzzles::SKILLS + self::AMC_10_SKILLS;

    /** The stages that are the multi-skill levels: no stage number in their heading, no mixed set, no lessons. */
    public const MULTI_SKILL_STAGES = [6, 7, 8];

    /** "Stage 2: Core", or for the multi-skill levels the name alone ("Multi-skill problems: Easy"). */
    public static function stageLabel(int $stage): string {
        return (in_array($stage, self::MULTI_SKILL_STAGES, true) ? '' : 'Stage ' . $stage . ': ') . self::STAGES[$stage][0];
    }

    /** The headings a stage's levels are listed under. */
    public const CATEGORIES = [
        'arithmetic' => 'Arithmetic and number sense', 'numbers' => 'Number theory', 'algebra' => 'Algebra', 'geometry' => 'Geometry',
        'counting' => 'Counting', 'probability' => 'Probability', 'logic' => 'Logic', 'two' => 'Two topics at once', 'mixed' => 'Mixed set',
    ];

    // ---- dice and helpers (PuzzleGameSkills's) ------------------------------------

    private static function r(int $min, int $max): int {
        return PuzzleGameSkills::r($min, $max);
    }

    private static function pick(array $items) {
        return PuzzleGameSkills::pick($items);
    }

    private static function name(): string {
        return PuzzleGameSkills::names(1)[0];
    }

    private static function w(string $prompt, int $answer): array {
        return PuzzleGameSkills::whole($prompt, $answer);
    }

    /** A problem whose answer is $top/$bottom: a fraction in lowest terms, or the whole number when it comes out whole. */
    private static function f(string $prompt, int $top, int $bottom): array {
        return $top % $bottom === 0 ? self::w($prompt, intdiv($top, $bottom)) : PuzzleGameSkills::fraction($prompt, $top, $bottom);
    }

    /**
     * A problem whose answer is a row of digits that is not an ordinary
     * number (a numeral in another base): shown as it is, with no commas, and
     * never offered among five choices, whose near misses would not be numerals of that base.
     */
    private static function numeral(string $prompt, string $digits): array {
        return ['prompt' => $prompt, 'answer' => LightningSkills::normalizeNumber($digits), 'show' => $digits, 'nochoice' => true];
    }

    private static function gcd(int $a, int $b): int {
        return PuzzleGameSkills::gcd($a, $b);
    }

    private static function lcm(int $a, int $b): int {
        return PuzzleGameSkills::lcm($a, $b);
    }

    private static function choose(int $n, int $k): int {
        $c = 1;
        for ($i = 1; $i <= $k; $i++) {
            $c = intdiv($c * ($n - $k + $i), $i);
        }
        return $c;
    }

    private static function fact(int $n): int {
        return $n < 2 ? 1 : (int)array_product(range(1, $n));
    }

    /** "1st", "2nd", "3rd", "20th". */
    private static function ord(int $n): string {
        $ends = ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'];
        return $n . (($n % 100 >= 11 && $n % 100 <= 13) ? 'th' : $ends[$n % 10]);
    }

    /** An exponent written small. */
    private static function sup(int $e): string {
        return strtr((string)$e, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    // ---- which levels -----------------------------------------------------------

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** The levels in order: level 1 is $levels[0]. @return string[] skill keys */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    /** The key of a stage's mixed set. */
    public static function mixedSetOf(int $stage): ?string {
        foreach (self::SKILLS as $key => $skill) {
            if ($skill['stage'] === $stage && !empty($skill['mixed'])) {
                return $key;
            }
        }
        return null;
    }

    /**
     * Which levels a person may play, and where they are. $progress is
     * LightningManagement::progressThrough() over levels(): this rewrites
     * each level's 'open' and the 'current' level for this curriculum.
     * Every level of every stage is open: the stages are an order to work
     * in and a measure of difficulty, not a lock. 'current' is where to go
     * next: the first level not done (one past the last when all are).
     */
    public static function applyStages(array $progress): array {
        $current = 0;
        foreach ($progress['levels'] as $i => $level) {
            $progress['levels'][$i]['open'] = true;
            if (!$level['done'] && $current === 0) {
                $current = $i + 1;
            }
        }
        $progress['current'] = $current > 0 ? $current : count($progress['levels']) + 1;
        return $progress;
    }

    // ---- making puzzles ---------------------------------------------------------

    /** One new puzzle for a level. */
    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no level called ' . $skill . '.');
        }
        $puzzle = !empty(self::SKILLS[$skill]['mixed']) ? self::mixedPuzzle(self::SKILLS[$skill]['stage']) : self::make($skill);
        $puzzle['skill'] = $skill;
        return $puzzle;
    }

    /** A problem of a level that is not a mixed set: one of its bank's questions, or one from its gen_...(). */
    private static function make(string $skill): array {
        if (AmcMixedPuzzles::isSkill($skill)) {
            $puzzle = AmcMixedPuzzles::puzzle($skill);
            unset($puzzle['skill']);
            return $puzzle;
        }
        if (!empty(self::SKILLS[$skill]['bank'])) {
            [$prompt, $answer] = self::pick(AmcBanks::BANKS[$skill]);
            return ['prompt' => $prompt, 'answer' => $answer, 'show' => $answer];
        }
        return self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
    }

    /**
     * A problem for a stage's mixed set: one from any of the stage's levels,
     * given five answers to choose from. (One whose answer is neither a whole
     * number nor a fraction cannot be given choices: another is made.)
     */
    private static function mixedPuzzle(int $stage): array {
        $from = array_keys(array_filter(self::SKILLS, static fn(array $s): bool => $s['stage'] === $stage && empty($s['mixed'])));
        for ($try = 0; ; $try++) {
            $key = self::pick($from);
            $puzzle = self::make($key);
            $choices = empty($puzzle['nochoice']) ? self::choicesFor((string)$puzzle['answer']) : null;
            if ($choices !== null || $try > 50) {
                break;
            }
        }
        if ($choices === null) {
            return $puzzle;             // cannot happen with the levels there are; a typed answer if it ever does
        }
        $letter = chr(65 + (int)array_search((string)$puzzle['answer'], $choices['answers'], true));
        return [
            'prompt' => $puzzle['prompt'], 'choices' => $choices['shown'], 'answer' => $letter,
            'show' => $letter . ' (' . $choices['shown'][ord($letter) - 65] . ')', 'tries' => 1, 'from' => $key,
        ] + (isset($puzzle['figure']) ? ['figure' => $puzzle['figure']] : []);
    }

    /**
     * Five answers in order of size, the right one among them, for an answer
     * that is a whole number ("42") or a fraction ("3/8"). The wrong ones are
     * near misses: one off, doubled, halved, the fraction upside down or a
     * neighbour. Null for any other kind of answer.
     * @return ?array{answers:string[],shown:string[]} answers as PuzzleGameSkills keeps them, and as they are shown
     */
    public static function choicesFor(string $answer): ?array {
        $wrong = [];
        if (preg_match('/^\d+$/', $answer) === 1) {
            $v = (int)$answer;
            $step = $v >= 200 ? 10 : ($v >= 40 ? 2 : 1);
            $candidates = [$v + $step, $v - $step, $v * 2, $v % 2 === 0 ? intdiv($v, 2) : $v + 2 * $step, $v + 3 * $step, $v - 2 * $step,
                           $v + 5 * $step, $v - 3 * $step, $v + 4 * $step, $v * 3, $v + 10, $v + 6 * $step, $v + 7 * $step];
            $order = [];
            foreach ($candidates as $c) {
                $order[] = $c;
            }
            // which near misses, by the dice, so the right answer is not always in the same place
            for ($i = count($order) - 1; $i > 0; $i--) {
                $j = self::r(0, $i);
                [$order[$i], $order[$j]] = [$order[$j], $order[$i]];
            }
            foreach (array_merge($order, range($v + 1, $v + 8)) as $c) {
                if ($c >= 0 && $c !== $v && !in_array((string)$c, $wrong, true) && count($wrong) < 4) {
                    $wrong[] = (string)$c;
                }
            }
            $all = array_merge($wrong, [$answer]);
            usort($all, static fn(string $a, string $b): int => (int)$a <=> (int)$b);
            return ['answers' => $all, 'shown' => array_map(static fn(string $n): string => number_format((int)$n), $all)];
        }
        if (preg_match('/^(\d+)\/(\d+)$/', $answer, $m) === 1) {
            [$n, $d] = [(int)$m[1], (int)$m[2]];
            $candidates = [[$d - $n, $d], [$n + 1, $d], [$n - 1, $d], [$n, $d + 1], [$n, $d - 1], [$n + 1, $d + 1], [1, $d], [$n, 2 * $d], [2 * $n, $d],
                           [$n + 2, $d], [1, $d + 1], [$n, $d + 2], [1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [1, 5]];
            for ($i = count($candidates) - 1; $i > 6; $i--) {       // the first few are the best near misses: keep them first
                $j = self::r(7, $i);
                [$candidates[$i], $candidates[$j]] = [$candidates[$j], $candidates[$i]];
            }
            foreach ($candidates as [$a, $b]) {
                if ($a <= 0 || $b <= 0 || $a >= $b) {
                    continue;
                }
                $norm = LightningSkills::normalizeNumber($a . '/' . $b);
                if ($norm !== $answer && !in_array($norm, $wrong, true) && count($wrong) < 4) {
                    $wrong[] = $norm;
                }
            }
            if (count($wrong) < 4) {
                return null;
            }
            $all = array_merge($wrong, [$answer]);
            $value = static function (string $fr): float {
                [$a, $b] = explode('/', $fr);
                return (int)$a / (int)$b;
            };
            usort($all, static fn(string $a, string $b): int => $value($a) <=> $value($b));
            return ['answers' => $all, 'shown' => $all];
        }
        return null;
    }

    // ==== Stage 1: Foundations ======================================================

    /**
     * Twelve different shortcuts, so that a round is not the same trick five
     * times. Each problem says which it is ('kind'), and a round takes a kind
     * it has not had yet while there is one (PuzzleGameSkills::unseenPuzzle()).
     */
    private static function gen_compute(): array {
        $kind = self::r(1, 12);
        $puzzle = self::computeOfKind($kind);
        $puzzle['kind'] = 'compute' . $kind;
        return $puzzle;
    }

    private static function computeOfKind(int $kind): array {
        switch ($kind) {
            case 1:         // a common factor, subtracted: n × (q + 10) − n × q
                $n = self::r(125, 999);
                $q = self::r(2, 9);
                $gap = self::pick([10, 100]);
                return self::w(number_format($n) . ' × ' . ($q + $gap) . ' − ' . number_format($n) . " × $q = ?", $n * $gap);
            case 2:         // one away from 100
                $k = self::r(12, 89);
                return self::r(1, 2) === 1 ? self::w("99 × $k = ?", 99 * $k) : self::w("101 × $k = ?", 101 * $k);
            case 3:         // a difference of two squares
                $a = self::r(11, 30);
                $b = self::r(2, 9);
                return self::w("($a + $b)² − ($a − $b)² = ?", 4 * $a * $b);
            case 4:         // a common factor, added, to make 10 or 100 of it
                $n = self::r(13, 49);
                if (self::r(1, 2) === 1) {
                    $a = self::r(2, 8);
                    return self::w("$a × $n + " . (10 - $a) . " × $n = ?", 10 * $n);
                }
                $a = self::r(11, 89);
                return self::w("$n × $a + $n × " . (100 - $a) . ' = ?', 100 * $n);
            case 5:         // 25 × 4 = 100 and 125 × 8 = 1,000, hidden in a bigger number
                $k = self::r(3, 24);
                return self::r(1, 3) === 1 ? self::w('125 × ' . (8 * $k) . ' = ?', 1000 * $k) : self::w('25 × ' . (4 * $k) . ' = ?', 100 * $k);
            case 6:         // multiply in a better order
                $n = self::r(7, 39);
                [$x, $y] = self::pick([[4, 25], [2, 50], [5, 20], [8, 125], [25, 4], [5, 2]]);
                return self::w("$x × $n × $y = ?", $x * $y * $n);
            case 7:         // numbers bunched around a middle one
                $mid = 10 * self::r(5, 90);
                $count = self::pick([5, 7]);
                $terms = range($mid - intdiv($count, 2), $mid + intdiv($count, 2));
                return self::w(implode(' + ', $terms) . ' = ?', $count * $mid);
            case 8:         // the odd numbers add up to a square
                $n = self::r(6, 30);
                return self::w('1 + 3 + 5 + 7 + … + ' . (2 * $n - 1) . ' = ?', $n * $n);
            case 9:         // each is one short of a round number
                $extra = self::r(3, 9);
                return self::r(1, 2) === 1
                    ? self::w("9 + 99 + 999 + $extra = ?", 1107 + $extra)
                    : self::w("99 + 999 + 9,999 + $extra = ?", 11097 + $extra);
            case 10:        // cancel before multiplying
                $k = self::r(2, 5);
                $len = self::r(3, 4);
                $top = implode(' × ', array_map(static fn(int $i): int => $k * $i, range(1, $len)));
                return self::w("($top) ÷ (" . implode(' × ', range(1, $len)) . ') = ?', $k ** $len);
            case 11:        // pair up an alternating sum
                $n = 2 * self::r(10, 100) + 1;
                return self::w("1 − 2 + 3 − 4 + 5 − … − " . ($n - 1) . " + $n = ?", intdiv($n + 1, 2));
            default:        // neighbours: n × (n + 1) − (n − 1) × n = 2n
                $n = self::r(15, 99);
                return self::w("$n × " . ($n + 1) . ' − ' . ($n - 1) . " × $n = ?", 2 * $n);
        }
    }

    private static function gen_fractions(): array {
        $who = self::name();
        switch (self::r(1, 4)) {
            case 1:
                $d = self::r(3, 8);
                $k = self::r(1, $d - 1);
                $a = self::r(2, 20);
                $step = self::r(2, 9);
                return self::w("What number is $k/$d of the way from $a to " . ($a + $d * $step) . '?', $a + $k * $step);
            case 2:
                $a = self::r(2, 5);
                $b = self::r(2, 5);
                $k = self::r(2, 9);
                return self::w("$who spent 1/$a of their money on a book, then 1/$b of what was left on lunch. Then $who had \$" . ($k * ($a - 1) * ($b - 1)) . ' left. How many dollars did ' . $who . ' start with?', $k * $a * $b);
            case 3:
                do {
                    $a = self::r(2, 9);
                    $b = self::r(2, 9);
                } while ($a === $b);
                return self::f("1/$a + 1/$b = ? (Give a fraction.)", $a + $b, $a * $b);
            default:
                [$p, $q, $r, $s] = self::pick([[1, 4, 2, 3], [1, 3, 3, 4], [1, 5, 4, 5], [2, 5, 3, 4], [1, 6, 5, 6], [3, 8, 7, 8], [1, 4, 5, 6], [1, 2, 3, 4]]);
                $cap = self::lcm($q, $s) * self::r(1, 5);
                return self::w("A tank is $p/$q full. After " . (intdiv($cap * $r, $s) - intdiv($cap * $p, $q)) . " gallons are added it is $r/$s full. How many gallons does the tank hold?", $cap);
        }
    }

    private static function gen_percents(): array {
        switch (self::r(1, 4)) {
            case 1:
                $price = 20 * self::r(1, 10);
                $off = self::pick([10, 20, 25, 50]);
                $tax = self::pick([5, 10]);
                return PuzzleGameSkills::dollars("A jacket priced at \$$price is $off% off. Then $tax% sales tax is added to the sale price. What is the final cost?",
                    intdiv($price * (100 - $off) * (100 + $tax), 100));
            case 2:
                $whole = self::pick([20, 25, 40, 50, 80, 200]);
                do {
                    $p = 5 * self::r(1, 19);
                } while (($whole * $p) % 100 !== 0);
                return self::w(intdiv($whole * $p, 100) . " is what percent of $whole?", $p);
            case 3:
                $n = 20 * self::r(2, 20);
                $p = self::pick([15, 20, 25, 30, 40, 60, 75]);
                return self::w("$p% of a number is " . intdiv($n * $p, 100) . '. What is the number?', $n);
            default:
                $n = self::pick([20, 25, 30, 40]);
                do {
                    $p = 10 * self::r(2, 8);
                } while (($n * $p) % 100 !== 0);
                return self::w("In a club of $n students, $p% are girls. How many are boys?", $n - intdiv($n * $p, 100));
        }
    }

    private static function gen_ratios(): array {
        do {
            $a = self::r(1, 7);
            $b = self::r(2, 9);
        } while ($a >= $b || self::gcd($a, $b) !== 1);
        $k = self::r(2, 9);
        switch (self::r(1, 4)) {
            case 1:
                return self::w("The ratio of red marbles to blue marbles in a bag is $a : $b, and there are " . (($a + $b) * $k) . ' marbles in all. How many are blue?', $b * $k);
            case 2:
                $c = $b + self::r(1, 4);
                return self::w("Three friends share \$" . (($a + $b + $c) * $k) . " in the ratio $a : $b : $c. How many dollars more does the largest share have than the smallest?", ($c - $a) * $k);
            case 3:
                return self::w("A recipe uses $a " . ($a === 1 ? 'cup' : 'cups') . " of sugar for every $b cups of flour. How many cups of flour go with " . ($a * $k) . ' cups of sugar?', $b * $k);
            default:
                return self::w("The ratio of boys to girls in a choir is $a : $b. There are " . (($b - $a) * $k) . ' more girls than boys. How many singers are in the choir?', ($a + $b) * $k);
        }
    }

    private static function gen_averages(): array {
        $who = self::name();
        switch (self::r(1, 3)) {
            case 1:
                $n = self::r(3, 5);
                $avg = self::r(78, 90);
                $target = $avg + self::r(1, 3);
                $need = ($n + 1) * $target - $n * $avg;
                if ($need > 100) {
                    $target = $avg + 1;
                    $need = ($n + 1) * $target - $n * $avg;
                }
                return self::w("$who's average on $n tests is $avg. What score on the next test will raise the average to $target?", $need);
            case 2:
                do {
                    $nums = [self::r(3, 30), self::r(3, 30), self::r(3, 30), self::r(3, 30), self::r(3, 30)];
                } while (array_sum($nums) % 5 !== 0);
                return self::w('What is the mean of ' . implode(', ', $nums) . '?', intdiv(array_sum($nums), 5));
            default:
                $mean = self::r(10, 30);
                $a = $mean - self::r(1, 8);
                $b = $mean + self::r(1, 8);
                return self::w("The mean of $a, $b and x is $mean. What is x?", 3 * $mean - $a - $b);
        }
    }

    /** A number with a few small prime factors, and those factors: [n, [prime => exponent]]. */
    private static function composite(int $max = 5000): array {
        do {
            $n = 1;
            $factors = [];
            foreach ([2, 3, 5, 7, 11, 13] as $p) {
                $e = self::r(0, $p <= 3 ? 3 : ($p <= 5 ? 2 : 1));
                if ($e > 0) {
                    $factors[$p] = $e;
                    $n *= $p ** $e;
                }
            }
        } while (count($factors) < 2 || $n > $max || $n < 30);
        return [$n, $factors];
    }

    private static function gen_prime_factors(): array {
        switch (self::r(1, 4)) {
            case 1:
                [$n, $factors] = self::composite();
                return self::w('What is the sum of the different prime factors of ' . number_format($n) . '?', array_sum(array_keys($factors)));
            case 2:
                [$n, $factors] = self::composite();
                return self::w('What is the largest prime factor of ' . number_format($n) . '?', max(array_keys($factors)));
            case 3:
                $p = self::pick([7, 11, 13, 17]);
                do {
                    $q = self::pick([11, 13, 17, 19, 23]);
                } while ($q <= $p);
                return self::w(($p * $q) . ' is the product of two primes. What is their sum?', $p + $q);
            default:
                [$n, $factors] = self::composite();
                return self::w('When ' . number_format($n) . ' is written as a product of primes, how many primes are multiplied (counting repeats)?', array_sum($factors));
        }
    }

    private static function gen_divisibility(): array {
        for (;;) {
            $by = self::pick([3, 4, 6, 8, 9, 11]);
            $length = self::r(4, 6);
            $at = $by === 4 ? $length - self::r(1, 2) : ($by === 8 ? $length - self::r(1, 3) : self::r(0, $length - 1));
            $digits = [];
            for ($i = 0; $i < $length; $i++) {
                $digits[] = self::r($i === 0 ? 1 : 0, 9);
            }
            $works = [];
            for ($d = ($at === 0 ? 1 : 0); $d <= 9; $d++) {
                $digits[$at] = $d;
                if ((int)implode('', $digits) % $by === 0) {
                    $works[] = $d;
                }
            }
            if ($works === []) {
                continue;
            }
            $digits[$at] = '_';
            $shown = implode('', $digits);
            if (count($works) === 1) {
                return self::w("The number $shown is divisible by $by. What is the missing digit?", $works[0]);
            }
            switch (self::r(1, 3)) {
                case 1:
                    return self::w("What is the largest digit that makes $shown divisible by $by?", max($works));
                case 2:
                    return self::w("How many different digits make $shown divisible by $by?", count($works));
                default:
                    return self::w("What is the sum of all the digits that make $shown divisible by $by?", array_sum($works));
            }
        }
    }

    private static function gen_word_equations(): array {
        [$a, $b] = PuzzleGameSkills::names(2);
        switch (self::r(1, 4)) {
            case 1:
                $m = self::r(3, 7);
                $x = self::r(4, 25);
                return self::w("$m times a number is " . (($m - 1) * $x) . ' more than the number. What is the number?', $x);
            case 2:
                $mid = self::r(15, 60);
                return self::w('The sum of three consecutive whole numbers is ' . (3 * $mid) . '. What is the largest of them?', $mid + 1);
            case 3:
                $x = self::r(5, 30);
                $extra = self::r(2, 12);
                return self::w("$a has \$$extra more than twice as much money as $b. Together they have \$" . (3 * $x + $extra) . ". How many dollars does $b have?", $x);
            default:
                $x = self::r(3, 12);
                $n = self::r(3, 6);
                $fee = self::r(5, 20);
                return self::w("A gym charges a \$$fee sign-up fee and the same amount each month. After $n months $a has paid \$" . ($fee + $n * $x * 5) . ' in all. How many dollars is the monthly charge?', 5 * $x);
        }
    }

    private static function gen_backwards(): array {
        $who = self::name();
        switch (self::r(1, 3)) {
            case 1:
                $left = self::r(3, 20);
                $spent = self::r(2, 12);
                return self::w("$who spent half of their money, and then \$$spent more. Now $who has \$$left. How many dollars did $who start with?", 2 * ($left + $spent));
            case 2:
                $x = self::r(3, 15);
                $add = self::r(2, 9);
                $times = self::r(2, 5);
                $sub = self::r(1, 9);
                return self::w("$who picks a number, adds $add, multiplies the result by $times, then subtracts $sub. The answer is " . (($x + $add) * $times - $sub) . ". What number did $who pick?", $x);
            default:
                $start = self::r(2, 9);
                $from = self::r(2, 4);
                $to = $from + self::r(2, 4);
                return self::w("A plant doubles in height every week. In week $to it is " . ($start * 2 ** $to) . " cm tall. How many centimeters tall was it in week $from?", $start * 2 ** $from);
        }
    }

    private static function gen_angles(): array {
        switch (self::r(1, 4)) {
            case 1:
                $a = self::r(25, 80);
                $b = self::r(25, 80);
                return self::w("Two angles of a triangle are {$a}° and {$b}°. How many degrees is the exterior angle at the third corner?", $a + $b) + ['figure' => AmcFigures::exteriorAngle($a, $b)];
            case 2:
                [$x, $y, $z] = self::pick([[1, 2, 3], [2, 3, 4], [1, 1, 2], [3, 4, 5], [2, 3, 5], [1, 4, 5], [1, 2, 6], [2, 2, 5], [1, 3, 5], [2, 5, 5]]);
                return self::w("The angles of a triangle are in the ratio $x : $y : $z. How many degrees is the largest angle?", intdiv(180 * $z, $x + $y + $z));
            case 3:
                $vertex = 2 * self::r(10, 70);
                return self::r(1, 2) === 1
                    ? self::w("An isosceles triangle has a {$vertex}° angle between its two equal sides. How many degrees is each of the other angles?", intdiv(180 - $vertex, 2))
                    : self::w('Each of the two equal angles of an isosceles triangle is ' . intdiv(180 - $vertex, 2) . '°. How many degrees is the third angle?', $vertex);
            default:
                if (self::r(1, 2) === 1) {
                    $k = self::pick([2, 3, 4, 5, 8, 9, 11, 14, 17, 19]);
                    return self::w("Two angles add up to 180°, and one is $k times the other. How many degrees is the smaller angle?", intdiv(180, $k + 1));
                }
                $k = self::pick([2, 4, 5, 8, 9, 14, 17]);
                return self::w("Two angles add up to 90°, and one is $k times the other. How many degrees is the larger angle?", $k * intdiv(90, $k + 1));
        }
    }

    private static function gen_perimeter_area(): array {
        switch (self::r(1, 4)) {
            case 1:
                $k = self::r(2, 4);
                $w = self::r(2, 9);
                return self::w('A rectangle has a perimeter of ' . (2 * ($k + 1) * $w) . ' and is ' . ($k === 2 ? 'twice' : "$k times") . ' as long as it is wide. What is its area?', $k * $w * $w);
            case 2:
                $s = self::r(3, 15);
                return self::r(1, 2) === 1
                    ? self::w('A square has an area of ' . ($s * $s) . '. What is its perimeter?', 4 * $s)
                    : self::w('A square has a perimeter of ' . (4 * $s) . '. What is its area?', $s * $s);
            case 3:
                $l = self::r(6, 15);
                $w = self::r(2, $l - 1);
                return self::w('A rectangle has an area of ' . ($l * $w) . " and a length of $l. What is its perimeter?", 2 * ($l + $w));
            default:
                $p = 12 * self::r(1, 6);
                return self::w("A square and an equilateral triangle each have a perimeter of $p. How much longer is a side of the triangle than a side of the square?", intdiv($p, 3) - intdiv($p, 4));
        }
    }

    private static function gen_multiply_choices(): array {
        $who = self::name();
        switch (self::r(1, 4)) {
            case 1:
                $a = self::r(3, 6);
                $b = self::r(2, 5);
                $c = self::r(2, 4);
                return self::w("$who has $a shirts, $b pairs of pants and $c pairs of shoes. How many different outfits of one shirt, one pair of pants and one pair of shoes are there?", $a * $b * $c);
            case 2:
                $k = self::r(2, 4);
                return self::r(1, 2) === 1
                    ? self::w("How many $k-digit numbers have only odd digits?", 5 ** $k)
                    : self::w("How many $k-digit numbers have only even digits? (A number cannot start with 0.)", 4 * 5 ** ($k - 1));
            case 3:
                $letters = self::r(3, 6);
                $digits = self::r(1, 2);
                return self::w("A code is 2 letters, each one of the first $letters letters of the alphabet, followed by $digits " . ($digits === 1 ? 'digit' : 'digits') . '. Letters and digits may repeat. How many codes are there?', $letters ** 2 * 10 ** $digits);
            default:
                $a = self::r(2, 5);
                $b = self::r(3, 6);
                $c = self::r(2, 5);
                return self::w("A lunch special is one of $b main dishes with either one of $a soups or one of $c salads (not both). How many different lunches are there?", $b * ($a + $c));
        }
    }

    private static function gen_single_events(): array {
        switch (self::r(1, 4)) {
            case 1:
                $red = self::r(2, 8);
                $blue = self::r(2, 8);
                $green = self::r(1, 6);
                return self::f("A bag holds $red red, $blue blue and $green green marbles. One is drawn at random. What is the probability that it is not red? (Give a fraction.)", $blue + $green, $red + $blue + $green);
            case 2:
                [$what, $count] = self::pick([['a prime number', 3], ['a multiple of 3', 2], ['greater than 4', 2], ['a factor of 6', 4], ['an even number greater than 2', 2], ['less than 6', 5]]);
                return self::f("A fair six-sided die is rolled. What is the probability that the result is $what? (Give a fraction.)", $count, 6);
            case 3:
                $n = self::pick([20, 30, 40, 50, 60]);
                $k = self::r(3, 9);
                return self::f("A whole number from 1 to $n is chosen at random. What is the probability that it is a multiple of $k? (Give a fraction.)", intdiv($n, $k), $n);
            default:
                $n = self::pick([8, 10, 12]);
                $win = self::r(2, $n - 3);
                $lose = self::r(1, $n - $win - 1);
                return self::f("A spinner has $n equal sections: $win say WIN, $lose say LOSE and the rest say SPIN AGAIN. What is the probability that one spin lands on SPIN AGAIN? (Give a fraction.)", $n - $win - $lose, $n);
        }
    }

    // ==== Stage 2: Core ============================================================

    private static function gen_percent_change(): array {
        switch (self::r(1, 3)) {
            case 1:
                do {
                    $up = self::pick([10, 20, 25, 40, 50, 60]);
                    $down = self::pick([10, 20, 25, 40, 50]);
                } while (((100 + $up) * (100 - $down)) % 100 !== 0);
                return self::w("A price goes up by $up% and then down by $down%. The final price is what percent of the original price?", intdiv((100 + $up) * (100 - $down), 100));
            case 2:
                $p = self::pick([10, 20, 25, 40, 50, 60, 75, 150]);
                do {
                    $from = 4 * self::r(5, 50);
                } while (($from * $p) % 100 !== 0);
                return self::w("A town's population grew from " . number_format($from * 100) . ' to ' . number_format($from * (100 + $p)) . '. By what percent did it grow?', $p);
            default:
                $p = self::pick([10, 20, 30, 40, 50]);
                return self::w("A store raises a price by $p%, then puts the item on sale for $p% off the new price. The final price is what percent less than the original price?", intdiv($p * $p, 100));
        }
    }

    private static function gen_reverse_percents(): array {
        switch (self::r(1, 3)) {
            case 1:
                $off = self::pick([10, 20, 25, 30, 40, 50, 60, 75]);
                $orig = 20 * self::r(1, 15);
                return self::w("After a $off% discount, a bike costs \$" . intdiv($orig * (100 - $off), 100) . '. How many dollars did it cost before the discount?', $orig);
            case 2:
                $up = self::pick([10, 20, 25, 50]);
                $orig = 20 * self::r(2, 20);
                return self::w("After a $up% raise, a worker earns \$" . intdiv($orig * (100 + $up), 100) . ' a day. How many dollars a day did the worker earn before?', $orig);
            default:
                $tax = self::pick([5, 10, 20, 25]);
                $orig = 20 * self::r(1, 12);
                return self::w("A meal costs \$" . intdiv($orig * (100 + $tax), 100) . " including a $tax% tip. How many dollars was the meal before the tip?", $orig);
        }
    }

    private static function gen_rates(): array {
        switch (self::r(1, 4)) {
            case 1:
                $k = self::r(1, 6);
                return self::w((15 * $k) . ' miles per hour is how many feet per second? (A mile is 5,280 feet.)', 22 * $k);
            case 2:
                do {
                    $a = self::r(2, 8);
                    $d = self::r(3, 12);
                    $b = self::r(2, 12);
                } while ($b === $a || ($a * $d) % $b !== 0);
                return self::w("$a workers can build a wall in $d days. Working at the same rate, how many days would $b workers take?", intdiv($a * $d, $b));
            case 3:
                $per = self::r(18, 40);
                $g = self::r(2, 9);
                $more = self::r(3, 12);
                return self::w('A car travels ' . ($per * $g) . " miles on $g gallons of gas. How many miles can it travel on $more gallons?", $per * $more);
            default:
                $p = self::r(8, 25);
                $q = self::r(8, 25);
                $t = self::r(4, 15);
                return self::w("One printer prints $p pages a minute and another prints $q pages a minute. Working together, how many minutes do they take to print " . number_format(($p + $q) * $t) . ' pages?', $t);
        }
    }

    private static function gen_changing_averages(): array {
        switch (self::r(1, 3)) {
            case 1:
                $n = self::r(4, 8);
                $after = self::r(20, 60);
                // n numbers average A; remove x; the other n − 1 average $after:  x = nA − (n − 1) × after
                do {
                    $before = self::r(20, 60);
                    $x = $n * $before - ($n - 1) * $after;
                } while ($x <= 0 || $x === $before);
                return self::w("The average of $n numbers is $before. When one of the numbers is removed, the average of the rest is $after. What number was removed?", $x);
            case 2:
                do {
                    $b = self::r(8, 16);
                    $g = self::r(8, 16);
                    $x = self::r(70, 90);
                    $y = self::r(70, 90);
                } while ($x === $y || ($b * $x + $g * $y) % ($b + $g) !== 0);
                return self::w("In a class, the $b boys averaged $x on a test and the $g girls averaged $y. What was the average for the whole class?", intdiv($b * $x + $g * $y, $b + $g));
            default:
                $n = self::r(4, 12);
                $avg = self::r(10, 50);
                return self::w("The average of $n numbers is $avg. One more number is added, and the average rises by 1. What number was added?", $avg + $n + 1);
        }
    }

    private static function gen_divisors(): array {
        [$n, $factors] = self::composite(3000);
        switch (self::r(1, 4)) {
            case 1:
                return self::w('How many positive divisors does ' . number_format($n) . ' have?', (int)array_product(array_map(static fn(int $e): int => $e + 1, $factors)));
            case 2:
                return self::w('How many of the positive divisors of ' . number_format($n) . ' are perfect squares?', (int)array_product(array_map(static fn(int $e): int => intdiv($e, 2) + 1, $factors)));
            case 3:
                $odd = $factors;
                unset($odd[2]);
                return self::w('How many of the positive divisors of ' . number_format($n) . ' are odd?', (int)array_product(array_map(static fn(int $e): int => $e + 1, $odd)));
            default:
                [$k, $smallest] = self::pick([[3, 4], [4, 6], [5, 16], [6, 12], [8, 24], [9, 36], [10, 48], [12, 60]]);
                return self::w("What is the smallest positive whole number that has exactly $k positive divisors?", $smallest);
        }
    }

    private static function gen_gcd_lcm(): array {
        do {
            $a = self::r(6, 40);
            $b = self::r(6, 40);
            $g = self::gcd($a, $b);
        } while ($a === $b || $g === 1 || $g === min($a, $b));
        switch (self::r(1, 4)) {
            case 1:
                return self::w("Two gears mesh. One has $a teeth and the other has $b. How many full turns must the $a-tooth gear make before both gears are back where they started?", intdiv(self::lcm($a, $b), $a));
            case 2:
                return self::w("A floor $a feet by $b feet is to be covered with identical square tiles, as large as possible, with no cutting. How many tiles are needed?", intdiv($a * $b, $g * $g));
            case 3:
                return self::w("Two numbers have a greatest common divisor of $g and a least common multiple of " . self::lcm($a, $b) . ". One of the numbers is $a. What is the other?", $b);
            default:
                return self::w("One bus leaves every $a minutes and another every $b minutes. Both leave at noon. How many minutes later do they next leave together?", self::lcm($a, $b));
        }
    }

    private static function gen_units_digits(): array {
        $a = self::pick([2, 3, 4, 7, 8, 9, 12, 13, 17, 18, 19]);
        $n = self::r(15, 2026);
        $unit = static function (int $base, int $exp): int {
            $u = 1;
            for ($i = 0, $e = ($exp - 1) % 4 + 1; $i < $e; $i++) {
                $u = ($u * $base) % 10;
            }
            return $u;
        };
        switch (self::r(1, 3)) {
            case 1:
                return self::w("What is the units digit of $a" . self::sup($n) . '?', $unit($a, $n));
            case 2:
                $b = self::pick([2, 3, 7, 8, 9]);
                $m = self::r(15, 500);
                return self::w("What is the units digit of $a" . self::sup($n) . " + $b" . self::sup($m) . '?', ($unit($a, $n) + $unit($b, $m)) % 10);
            default:
                $b = self::pick([3, 7, 9]);
                $m = self::r(15, 500);
                return self::w("What is the units digit of $a" . self::sup($n) . " × $b" . self::sup($m) . '?', ($unit($a, $n) * $unit($b, $m)) % 10);
        }
    }

    private static function gen_digits(): array {
        switch (self::r(1, 3)) {
            case 1:
                $t = self::r(1, 7);
                $d = self::r(1, 9 - $t);
                return self::w('The digits of a two-digit number add up to ' . (2 * $t + $d) . '. Reversing its digits makes the number ' . (9 * $d) . ' larger. What is the number?', 10 * $t + ($t + $d));
            case 2:
                $k = self::pick([2, 3, 4, 5, 6, 7, 8]);
                $count = 0;
                for ($n = 10; $n <= 99; $n++) {
                    $count += (int)($n === $k * (intdiv($n, 10) + $n % 10));
                }
                return self::w("How many two-digit numbers are exactly $k times the sum of their digits?", $count);
            default:
                $n = self::r(4, 12);
                $k = self::r(1, 9);
                return self::w('What is the sum of the digits of 10' . self::sup($n) . " − $k?", 9 * ($n - 1) + (10 - $k));
        }
    }

    private static function gen_consecutive(): array {
        switch (self::r(1, 4)) {
            case 1:
                $count = self::pick([3, 5, 7]);
                $mid = 2 * self::r(8, 40) + 1;
                return self::w("The sum of $count consecutive odd numbers is " . ($count * $mid) . '. What is the largest of them?', $mid + ($count - 1));
            case 2:
                $a = self::r(5, 40);
                $b = $a + self::r(8, 30);
                return self::w("What is the sum of all the whole numbers from $a to $b?", intdiv(($a + $b) * ($b - $a + 1), 2));
            case 3:
                $n = self::r(9, 40);
                return self::w('The product of two consecutive whole numbers is ' . number_format($n * ($n + 1)) . '. What is the larger number?', $n + 1);
            default:
                $count = self::pick([5, 7, 9]);
                $mid = self::r(12, 60);
                return self::w("The sum of $count consecutive whole numbers is " . ($count * $mid) . '. What is the smallest of them?', $mid - intdiv($count, 2));
        }
    }

    private static function gen_two_unknowns(): array {
        $x = self::r(3, 15);
        $y = self::r(3, 15);
        switch (self::r(1, 4)) {
            case 1:
                $p = self::r(3, 6);
                $q = $p + self::r(2, 5);
                return self::w("Tickets to a show cost \$$p for students and \$$q for adults. " . ($x + $y) . ' tickets were sold for $' . ($p * $x + $q * $y) . ' in all. How many adult tickets were sold?', $y);
            case 2:
                return self::w('A shop has only bicycles and tricycles: ' . ($x + $y) . ' of them in all, with ' . (2 * $x + 3 * $y) . ' wheels. How many are tricycles?', $y);
            case 3:
                return self::w('A jar holds ' . ($x + $y) . ' coins, all nickels and quarters, worth ' . PuzzleGameSkills::money(5 * $x + 25 * $y) . '. How many are quarters?', $y);
            default:
                $p = self::r(2, 9);
                $q = self::r(2, 9);
                return self::w('2 pens and 3 notebooks cost $' . (2 * $p + 3 * $q) . '. 3 pens and 2 notebooks cost $' . (3 * $p + 2 * $q) . '. How many dollars do 1 pen and 1 notebook cost together?', $p + $q);
        }
    }

    private static function gen_ages_mixtures(): array {
        $who = self::name();
        switch (self::r(1, 4)) {
            case 1:
                $a = self::r(2, 9);
                $b = self::r(2, 9);
                return self::w("In $a years $who will be twice as old as $who was $b years ago. How old is $who now?", $a + 2 * $b);
            case 2:
                do {
                    $son = self::r(4, 14);
                    $k = self::r(3, 6);
                    $m = self::r(2, $k - 1);
                } while (($son * ($k - $m)) % ($m - 1) !== 0);
                $y = intdiv($son * ($k - $m), $m - 1);
                return self::w("A mother is $k times as old as her son. In $y years she will be $m times as old as he is. How old is the son now?", $son);
            case 3:
                do {
                    $x = self::r(1, 6);
                    $y = self::r(1, 6);
                    $p = 10 * self::r(1, 4);
                    $q = 10 * self::r(5, 9);
                } while (($x * $p + $y * $q) % ($x + $y) !== 0);
                return self::w("$x liters of a $p% salt solution are mixed with $y liters of a $q% salt solution. What percent salt is the mixture?", intdiv($x * $p + $y * $q, $x + $y));
            default:
                do {
                    $liters = self::r(2, 12);
                    $p = 10 * self::r(3, 9);
                    $q = 10 * self::r(1, 6);
                } while ($q >= $p || ($liters * $p) % $q !== 0);
                return self::w("How many liters of water must be added to $liters liters of a drink that is $p% juice to make a drink that is $q% juice?", intdiv($liters * $p, $q) - $liters);
        }
    }

    private static function gen_distance(): array {
        [$a, $b] = PuzzleGameSkills::names(2);
        switch (self::r(1, 4)) {
            case 1:
                [$out, $back, $avg] = self::pick([[30, 60, 40], [20, 30, 24], [40, 60, 48], [10, 15, 12], [30, 45, 36], [60, 120, 80], [12, 24, 16], [20, 60, 30], [15, 30, 20], [40, 120, 60]]);
                return self::w("$a drives to a town at $out miles per hour and returns by the same road at $back miles per hour. What is the average speed, in miles per hour, for the whole trip?", $avg);
            case 2:
                $r1 = self::r(20, 60);
                $r2 = self::r(20, 60);
                $t = self::r(2, 6);
                return self::w('Two trains start ' . number_format(($r1 + $r2) * $t) . " miles apart and travel toward each other at $r1 and $r2 miles per hour. After how many hours do they meet?", $t);
            case 3:
                $slow = self::r(3, 8);
                $gap = self::r(1, 4);
                $head = $gap * self::r(1, 3);
                return self::w("$a leaves home walking at $slow miles per hour. $head " . ($head === 1 ? 'hour' : 'hours') . " later $b follows by bike at " . ($slow + $gap) . " miles per hour. How many hours does $b ride before catching up?", intdiv($slow * $head, $gap));
            default:
                [$x, $y, $lap] = self::pick([[2, 3, 6], [3, 4, 12], [4, 6, 12], [4, 5, 20], [6, 8, 24], [5, 6, 30], [6, 9, 18], [4, 12, 6]]);
                return self::w("$a runs a lap of a track in $x minutes and $b in $y minutes. They start together, running the same way. After how many minutes does $a first pass $b?", $lap);
        }
    }

    private static function gen_work(): array {
        [$a, $b] = PuzzleGameSkills::names(2);
        [$x, $y, $together] = self::pick([[3, 6, 2], [4, 12, 3], [6, 12, 4], [10, 15, 6], [12, 24, 8], [20, 30, 12], [10, 40, 8], [15, 30, 10], [9, 18, 6], [20, 5, 4], [30, 6, 5], [24, 8, 6], [30, 20, 12], [12, 6, 4], [14, 35, 10], [18, 9, 6]]);
        switch (self::r(1, 3)) {
            case 1:
                return self::w("$a can paint a room in $x hours and $b can paint it in $y hours. How many hours do they take working together?", $together);
            case 2:
                return self::w("Working together, $a and $b can weed a garden in $together hours. Working alone, $a takes $x hours. How many hours does $b take alone?", $y);
            default:
                [$fill, $drain, $net] = self::pick([[3, 6, 6], [4, 12, 6], [6, 12, 12], [10, 15, 30], [2, 6, 3], [4, 6, 12], [6, 10, 15], [6, 18, 9]]);
                return self::w("A hose fills a pool in $fill hours. A drain empties the full pool in $drain hours. With the hose on and the drain open, how many hours does the empty pool take to fill?", $net);
        }
    }

    private static function gen_sequences(): array {
        switch (self::r(1, 4)) {
            case 1:
                $first = self::r(-5, 12);
                $step = self::r(2, 9);
                $p = self::r(2, 5);
                $q = $p + self::r(2, 5);
                $n = self::pick([15, 20, 25, 30, 50]);
                $term = static fn(int $k): int => $first + ($k - 1) * $step;
                return self::w('In an arithmetic sequence the ' . self::ord($p) . ' term is ' . $term($p) . ' and the ' . self::ord($q) . ' term is ' . $term($q) . '. What is the ' . self::ord($n) . ' term?', $term($n));
            case 2:
                $first = self::r(2, 5);
                $ratio = self::pick([2, 3]);
                $limit = self::pick([100, 500, 1000, 2000]);
                for ($k = 1, $v = $first; $v <= $limit; $k++, $v *= $ratio);
                return self::w("$first, " . ($first * $ratio) . ', ' . ($first * $ratio ** 2) . ", … Each number is $ratio times the one before. Which term is the first to be greater than " . number_format($limit) . '? (The first term is term 1.)', $k);
            case 3:
                $first = self::r(1, 9);
                $step = self::r(2, 7);
                $n = self::pick([10, 12, 15, 20]);
                return self::w("$first, " . ($first + $step) . ', ' . ($first + 2 * $step) . ", … What is the sum of the first $n terms of this arithmetic sequence?", intdiv($n * (2 * $first + ($n - 1) * $step), 2));
            default:
                $per = self::r(2, 5);
                $extra = self::r(1, 4);
                $n = self::r(12, 40);
                return self::w("Figure 1 of a pattern uses " . ($per + $extra) . ' toothpicks, figure 2 uses ' . (2 * $per + $extra) . ' and figure 3 uses ' . (3 * $per + $extra) . ', and it goes on the same way. Which figure uses ' . ($n * $per + $extra) . ' toothpicks?', $n);
        }
    }

    private static function gen_exponents(): array {
        switch (self::r(1, 4)) {
            case 1:
                $m = self::r(1, 3);
                $n = self::r(1, 2);
                [$p, $q] = self::pick([[2, 3], [2, 5], [3, 5], [3, 2]]);
                return self::w('√(' . $p . self::sup(2 * $m) . ' × ' . $q . self::sup(2 * $n) . ') = ?', $p ** $m * $q ** $n);
            case 2:
                $a = self::r(1, 6);
                $b = self::r(1, 5);
                $c = self::r(1, 4);
                return self::w('2' . self::sup($a) . ' × 4' . self::sup($b) . ' × 8' . self::sup($c) . ' = 2ⁿ. What is n?', $a + 2 * $b + 3 * $c);
            case 3:
                $a = self::r(2, 6);
                $b = self::r(2, 5);
                $c = self::r(1, $a * $b - 1);
                return self::w('(3' . self::sup($a) . ')' . self::sup($b) . ' ÷ 3' . self::sup($c) . ' = 3ⁿ. What is n?', $a * $b - $c);
            default:
                [$base, $add] = self::pick([[2, 1], [3, 1], [4, 1], [5, 1]]);
                $n = self::r(3, 20);
                $terms = implode(' + ', array_fill(0, $base, $base . self::sup($n)));
                return self::w("$terms = $base" . 'ᵏ. What is k?', $n + $add);
        }
    }

    private static function gen_inequalities(): array {
        switch (self::r(1, 3)) {
            case 1:
                $c = self::r(2, 5);
                $d = self::r(1, 9);
                $lo = self::r(5, 30);
                $hi = $lo + self::r(15, 50);
                $count = 0;
                for ($n = -50; $n <= 200; $n++) {
                    $count += (int)($lo < $c * $n + $d && $c * $n + $d < $hi);
                }
                return self::w("How many whole numbers n satisfy $lo < {$c}n + $d < $hi?", $count);
            case 2:
                $a = self::r(2, 4);
                $b = self::r(1, 9);
                $c = self::r(3, 6);
                $mid = self::r(30, 80);
                $count = 0;
                for ($n = 0; $n <= 200; $n++) {
                    $count += (int)($a * $n + $b < $mid && $mid < $c * $n);
                }
                if ($count === 0) {
                    return self::gen_inequalities();
                }
                return self::w("How many whole numbers n satisfy {$a}n + $b < $mid < {$c}n?", $count);
            default:
                $a = self::r(3, 9);
                $b = self::r(2, 20);
                $c = self::r(40, 150);
                return self::w("What is the largest whole number x for which {$a}x + $b < $c?", intdiv($c - $b - 1, $a));
        }
    }

    private static function gen_polygons(): array {
        [$angle, $sides] = self::pick([[108, 5], [120, 6], [135, 8], [140, 9], [144, 10], [150, 12], [156, 15], [160, 18], [162, 20]]);
        switch (self::r(1, 4)) {
            case 1:
                return self::w("Each interior angle of a regular polygon is {$angle}°. How many sides does it have?", $sides);
            case 2:
                $n = self::r(5, 20);
                return self::w("What is the sum, in degrees, of the interior angles of a polygon with $n sides?", 180 * ($n - 2));
            case 3:
                $n = self::r(5, 24);
                return self::w("How many diagonals does a polygon with $n sides have?", intdiv($n * ($n - 3), 2));
            default:
                return self::w("How many degrees is each exterior angle of a regular polygon with $sides sides?", intdiv(360, $sides));
        }
    }

    private static function gen_triangles(): array {
        switch (self::r(1, 4)) {
            case 1:
                $base = 2 * self::r(2, 9);
                $x = self::r(1, $base - 1);
                $h = self::r(3, 12);
                return self::w("What is the area of the triangle with corners at (0, 0), ($base, 0) and ($x, $h)?", intdiv($base * $h, 2));
            case 2:
                [$p, $q, $r] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [6, 8, 10], [9, 12, 15], [7, 24, 25]]);
                return self::w("A right triangle has legs of length $p and $q. What is its perimeter?", $p + $q + $r);
            case 3:
                $base = self::r(4, 16);
                $h = 2 * self::r(2, 10);
                return self::w('A triangle has an area of ' . intdiv($base * $h, 2) . " and a base of length $base. What is the height to that base?", $h);
            default:
                $l = 2 * self::r(3, 10);
                $w = self::r(3, 12);
                return self::w("A rectangle is $l by $w. A triangle is drawn with two corners at the ends of one long side and its third corner somewhere on the opposite side. What is the triangle's area?", intdiv($l * $w, 2)) + ['figure' => AmcFigures::triangleInRectangle(max($l, $w), min($l, $w))];
        }
    }

    private static function gen_pythagoras(): array {
        [$p, $q, $r] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [20, 21, 29], [9, 40, 41]]);
        $k = self::r(1, $r <= 13 ? 4 : 2);
        [$p, $q, $r] = [$p * $k, $q * $k, $r * $k];
        switch (self::r(1, 4)) {
            case 1:
                return self::w("A $r-foot ladder leans against a wall and reaches $q feet up it. How many feet from the wall is the foot of the ladder?", $p);
            case 2:
                return self::w("A rectangle is $p by $q. How long is its diagonal?", $r);
            case 3:
                return self::w("A hiker walks $p km north and then $q km east. How many kilometers is the hiker from the starting point?", $r);
            default:
                return self::w('The diagonals of a rhombus have lengths ' . (2 * $p) . ' and ' . (2 * $q) . '. What is its perimeter?', 4 * $r);
        }
    }

    private static function gen_circles(): array {
        $r = self::r(2, 12);
        switch (self::r(1, 4)) {
            case 1:
                return self::w('A circle has a circumference of ' . (2 * $r) . 'π. Its area is kπ. What is k?', $r * $r);
            case 2:
                $big = $r + self::r(1, 6);
                return self::w("A ring is the region between two circles with the same center, of radius $r and $big. Its area is kπ. What is k?", $big * $big - $r * $r);
            case 3:
                return self::w('A circle is drawn inside a square of side ' . (2 * $r) . ' so that it touches all four sides. The area of the circle is kπ. What is k?', $r * $r);
            default:
                $turns = self::r(5, 30);
                return self::w("A wheel of radius $r inches rolls $turns full turns along the ground. The distance it travels is kπ inches. What is k?", 2 * $r * $turns);
        }
    }

    private static function gen_volume(): array {
        $a = self::r(2, 9);
        $b = self::r(2, 9);
        $c = self::r(2, 9);
        switch (self::r(1, 5)) {
            case 1:
                return self::w("What is the surface area of a box that is $a by $b by $c?", 2 * ($a * $b + $b * $c + $a * $c));
            case 2:
                return self::w('A box has a volume of ' . ($a * $b * $c) . " and a base that is $a by $b. What is its height?", $c);
            case 3:
                return self::w('A cube has a surface area of ' . (6 * $a * $a) . '. What is its volume?', $a ** 3);
            case 4:
                return self::w("A cylinder has a radius of $a and a height of $b. Its volume is kπ. What is k?", $a * $a * $b);
            default:
                $s = self::r(2, 4);
                return self::w('How many cubes with edges of length ' . $s . ' fit in a box that is ' . ($a * $s) . ' by ' . ($b * $s) . ' by ' . ($c * $s) . '?', $a * $b * $c);
        }
    }

    private static function gen_coordinates(): array {
        $x = self::r(-6, 6);
        $y = self::r(-6, 6);
        $sx = self::pick([1, -1]);
        $sy = self::pick([1, -1]);
        $pt = static fn(int $a, int $b): string => '(' . ($a < 0 ? '−' . abs($a) : $a) . ', ' . ($b < 0 ? '−' . abs($b) : $b) . ')';
        switch (self::r(1, 4)) {
            case 1:
                [$p, $q, $r] = self::pick([[3, 4, 5], [6, 8, 10], [5, 12, 13], [8, 15, 17], [9, 12, 15]]);
                return self::w('What is the distance between the points ' . $pt($x, $y) . ' and ' . $pt($x + $sx * $p, $y + $sy * $q) . '?', $r);
            case 2:
                $dx = 2 * self::r(1, 6);
                $dy = 2 * self::r(1, 6);
                $mx = $x + intdiv($dx, 2);
                $my = $y + intdiv($dy, 2);
                if ($mx + $my < 0) {
                    return self::gen_coordinates();
                }
                return self::w('M is the midpoint of the segment from ' . $pt($x, $y) . ' to ' . $pt($x + $dx, $y + $dy) . '. What is the sum of the coordinates of M?', $mx + $my);
            case 3:
                $run = self::r(1, 5);
                $slope = self::r(1, 6);
                return self::w('What is the slope of the line through ' . $pt($x, $y) . ' and ' . $pt($x + $run, $y + $slope * $run) . '?', $slope);
            default:
                $w = self::r(2, 12);
                $h = self::r(2, 12);
                return self::w('A rectangle with sides parallel to the axes has opposite corners at ' . $pt($x, $y) . ' and ' . $pt($x + $w, $y + $h) . '. What is its area?', $w * $h);
        }
    }

    private static function gen_permutations(): array {
        $n = self::r(5, 12);
        switch (self::r(1, 4)) {
            case 1:
                [$who, $prizes] = self::pick([['runners are in a race', 'first, second and third place be awarded'], ['dogs are in a show', 'the gold, silver and bronze ribbons be given'],
                                              ['students enter a spelling bee', 'first, second and third prize be won']]);
                return self::w("$n $who. In how many ways can $prizes?", $n * ($n - 1) * ($n - 2));
            case 2:
                $m = self::r(4, 7);
                $things = self::pick(['books be placed on a shelf', 'photos be hung in a row', 'flags be flown on a pole, one above another', 'cars be parked in a row']);
                return self::w("In how many different orders can $m different $things?", self::fact($m));
            case 3:
                [$group, $jobs] = self::pick([['club', 'a president and a vice-president'], ['team', 'a captain and a co-captain'], ['class', 'a line leader and a door holder']]);
                return self::w("A $group of $n members chooses $jobs, who must be different people. In how many ways can it be done?", $n * ($n - 1));
            default:
                $letters = self::r(5, 9);
                $k = self::r(2, 4);
                return self::w("How many $k-letter codes can be made from $letters different letters if no letter is used twice?", (int)array_product(range($letters - $k + 1, $letters)));
        }
    }

    private static function gen_combinations(): array {
        $n = self::r(5, 12);
        switch (self::r(1, 5)) {
            case 1:
                $k = self::r(2, 3);
                return self::w("How many different committees of $k can be chosen from $n people?", self::choose($n, $k));
            case 2:
                return self::w("A pizza can have any 2 of $n toppings. How many different 2-topping pizzas are there?", self::choose($n, 2));
            case 3:
                $g = self::r(3, 7);
                $b = self::r(3, 7);
                return self::w("A team of 2 girls and 1 boy is chosen from $g girls and $b boys. How many different teams are possible?", self::choose($g, 2) * $b);
            case 4:
                return self::w("$n points lie on a circle. How many triangles have all three corners among these points?", self::choose($n, 3));
            default:
                return self::w("$n teams are in a league. Every team plays every other team once. How many games are played?", self::choose($n, 2));
        }
    }

    private static function gen_two_step_counting(): array {
        switch (self::r(1, 5)) {
            case 1:
                $n = self::r(5, 9);
                $k = self::r(2, 4);
                return self::w("From $n students, $k are chosen and lined up for a photo. How many different line-ups are possible?", self::choose($n, $k) * self::fact($k));
            case 2:
                $n = self::r(4, 7);
                [$x, $y] = PuzzleGameSkills::names(2);
                return self::w("$n friends stand in a line, but two of them, $x and $y, refuse to stand next to each other. How many line-ups are possible?", self::fact($n) - 2 * self::fact($n - 1));
            case 3:
                $d = self::r(1, 9);
                // 3-digit numbers that contain the digit d at least once: all − none (8 × 9 × 9 have none)
                return self::r(1, 2) === 1
                    ? self::w("How many three-digit numbers contain the digit $d at least once?", 900 - 8 * 9 * 9)
                    : self::w("How many two-digit numbers contain the digit $d at least once?", 90 - 8 * 9);
            case 4:
                $g = self::r(3, 6);
                $b = self::r(3, 6);
                return self::w("A committee of 3 is chosen from $g girls and $b boys. How many committees have at least one girl?", self::choose($g + $b, 3) - self::choose($b, 3));
            default:
                $n = self::r(4, 7);
                [$x, $y] = PuzzleGameSkills::names(2);
                return self::w("$n friends stand in a line, and two of them, $x and $y, insist on standing next to each other. How many line-ups are possible?", 2 * self::fact($n - 1));
        }
    }

    private static function gen_sets(): array {
        [$x, $y] = self::pick([['art', 'music'], ['French', 'Spanish'], ['chess club', 'band'], ['soccer', 'swimming']]);
        $onlyX = self::r(3, 15);
        $onlyY = self::r(3, 15);
        $both = self::r(2, 10);
        $neither = self::r(1, 9);
        $total = $onlyX + $onlyY + $both + $neither;
        switch (self::r(1, 4)) {
            case 1:
                return self::w("Of $total students, " . ($onlyX + $both) . " take $x, " . ($onlyY + $both) . " take $y and $both take both. How many take neither?", $neither);
            case 2:
                return self::w("Of $total students, " . ($onlyX + $both) . " take $x and " . ($onlyY + $both) . " take $y. $neither take neither. How many take both?", $both);
            case 3:
                return self::w("Of $total students, " . ($onlyX + $both) . " take $x, " . ($onlyY + $both) . " take $y and $neither take neither. How many take exactly one of the two?", $onlyX + $onlyY);
            default:
                return self::w(($onlyX + $both) . " students take $x and " . ($onlyY + $both) . " take $y. " . ($onlyX + $onlyY + $both) . " take at least one of the two. How many take $x but not $y?", $onlyX);
        }
    }

    /** How many of the 36 rolls of two dice pass $test(first, second). */
    private static function diceWays(callable $test): int {
        $ways = 0;
        for ($i = 1; $i <= 6; $i++) {
            for ($j = 1; $j <= 6; $j++) {
                $ways += (int)$test($i, $j);
            }
        }
        return $ways;
    }

    private static function gen_two_events(): array {
        switch (self::r(1, 5)) {
            case 1:
                $sum = self::r(3, 11);
                return self::f("Two fair dice are rolled. What is the probability that the numbers add up to $sum? (Give a fraction.)", 6 - abs(7 - $sum), 36);
            case 2:
                $n = self::r(3, 6);
                $k = self::r(1, $n - 1);
                return self::f("A fair coin is flipped $n times. What is the probability of exactly $k " . ($k === 1 ? 'head' : 'heads') . '? (Give a fraction.)', self::choose($n, $k), 2 ** $n);
            case 3:
                [$what, $test] = self::pick([
                    ['the product of the two numbers is odd', static fn(int $i, int $j): bool => ($i * $j) % 2 === 1],
                    ['both show the same number', static fn(int $i, int $j): bool => $i === $j],
                    ['the two numbers differ by exactly 1', static fn(int $i, int $j): bool => abs($i - $j) === 1],
                    ['the two numbers differ by exactly 2', static fn(int $i, int $j): bool => abs($i - $j) === 2],
                    ['the product of the two numbers is a multiple of 3', static fn(int $i, int $j): bool => ($i * $j) % 3 === 0],
                    ['the first number is greater than the second', static fn(int $i, int $j): bool => $i > $j],
                    ['at least one of the numbers is a 6', static fn(int $i, int $j): bool => $i === 6 || $j === 6],
                    ['the larger of the two numbers is 4 (or both are 4)', static fn(int $i, int $j): bool => max($i, $j) === 4],
                ]);
                return self::f("Two fair dice are rolled. What is the probability that $what? (Give a fraction.)", self::diceWays($test), 36);
            case 4:
                $more = self::r(8, 11);
                return self::f("Two fair dice are rolled. What is the probability that the numbers add up to $more or more? (Give a fraction.)",
                    self::diceWays(static fn(int $i, int $j): bool => $i + $j >= $more), 36);
            default:
                $less = self::r(4, 6);
                return self::f("Two fair dice are rolled. What is the probability that the numbers add up to $less or less? (Give a fraction.)",
                    self::diceWays(static fn(int $i, int $j): bool => $i + $j <= $less), 36);
        }
    }

    private static function gen_at_least_one(): array {
        switch (self::r(1, 5)) {
            case 1:
                $n = self::r(2, 7);
                return self::f("A fair coin is flipped $n times. What is the probability of at least one " . self::pick(['head', 'tail']) . '? (Give a fraction.)', 2 ** $n - 1, 2 ** $n);
            case 2:
                $n = self::r(2, 3);
                $face = self::r(1, 6);
                return self::f("A fair die is rolled $n times. What is the probability of at least one $face? (Give a fraction.)", 6 ** $n - 5 ** $n, 6 ** $n);
            case 3:
                $d = self::r(3, 8);
                $n = self::r(2, 3);
                $color = self::pick(['red', 'blue', 'green', 'gold']);
                return self::f("A spinner has $d equal sections, one of them $color. It is spun " . ($n === 2 ? 'twice' : 'three times') . ". What is the probability that it lands on $color at least once? (Give a fraction.)", $d ** $n - ($d - 1) ** $n, $d ** $n);
            case 4:
                // a test with n true-false questions, guessed: at least one right
                $n = self::r(3, 6);
                return self::f("A quiz has $n true-or-false questions, and " . self::name() . ' guesses every answer. What is the probability of getting at least one wrong? (Give a fraction.)', 2 ** $n - 1, 2 ** $n);
            default:
                $p = self::pick([2, 3, 4, 5]);
                $n = self::r(2, 3);
                return self::f("Each time a machine is used, the probability that it jams is 1/$p. It is used $n times. What is the probability that it jams at least once? (Give a fraction.)", $p ** $n - ($p - 1) ** $n, $p ** $n);
        }
    }

    private static function gen_clocks_calendars(): array {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        switch (self::r(1, 4)) {
            case 1:
                $h = self::r(1, 11);
                $angle = 30 * $h;
                return self::w("How many degrees is the smaller angle between the hands of a clock at exactly $h:00?", min($angle, 360 - $angle));
            case 2:
                $h = self::r(1, 12);
                $angle = abs(30 * ($h % 12) + 15 - 180);
                return self::w("How many degrees is the smaller angle between the hands of a clock at exactly $h:30?", min($angle, 360 - $angle));
            case 3:
                $length = self::pick([28, 30, 31]);
                $start = self::r(0, 6);
                $ask = self::r(0, 6);
                $count = 0;
                for ($d = 0; $d < $length; $d++) {
                    $count += (int)(($start + $d) % 7 === $ask);
                }
                return self::w("A month has $length days and begins on a {$days[$start]}. How many {$days[$ask]}s does it have?", $count);
            default:
                $start = self::r(0, 6);
                $n = self::r(40, 400);
                return self::w("Today is {$days[$start]}. Counting Monday as day 1 of the week and Sunday as day 7, which day of the week (1 to 7) will it be $n days from today?", ($start + $n) % 7 + 1);
        }
    }

    // ==== Stage 3: Challenge =======================================================

    private static function powmod(int $base, int $exp, int $mod): int {
        $result = 1;
        for ($base %= $mod; $exp > 0; $exp >>= 1, $base = ($base * $base) % $mod) {
            if ($exp & 1) {
                $result = ($result * $base) % $mod;
            }
        }
        return $result;
    }

    private static function gen_multi_step(): array {
        switch (self::r(1, 4)) {
            case 1:
                [$up, $off, $gain] = self::pick([[50, 20, 20], [60, 25, 20], [100, 25, 50], [100, 40, 20], [50, 10, 35], [40, 25, 5], [80, 25, 35], [25, 4, 20]]);
                $cost = 20 * self::r(1, 12);
                return self::w("A store buys a lamp for \$$cost, marks the price up by $up%, and then sells it at $off% off the marked price. How many dollars of profit does the store make?", intdiv($cost * $gain, 100));
            case 2:
                $girls = self::pick([40, 50, 60, 70]);
                $g = 10 * self::r(2, 8);
                $b = 10 * self::r(2, 8);
                return self::w("$girls% of the students in a school are girls. $g% of the girls and $b% of the boys play a sport. What percent of all the students play a sport?", intdiv($girls * $g + (100 - $girls) * $b, 100));
            case 3:
                $in = self::r(6, 15);
                $out = self::r(2, $in - 2);
                $minutes = 3 * self::r(2, 12);
                $capacity = intdiv(4 * ($in - $out) * $minutes, 3);
                return self::w("A tank holds $capacity liters and is one-quarter full. Water flows in at $in liters a minute while it drains at $out liters a minute. How many minutes until the tank is full?", $minutes);
            default:
                do {
                    $p = self::pick([10, 20, 25, 50]);
                    $q = self::pick([10, 20, 40, 50, 60]);
                } while (((100 + $p) * (100 + $q)) % 100 !== 0);
                return self::w("A town's population grew by $p% one year and by $q% the next. By what percent did it grow over the two years?", intdiv((100 + $p) * (100 + $q), 100) - 100);
        }
    }

    private static function gen_power_remainders(): array {
        $m = self::pick([3, 4, 5, 6, 7, 9, 11, 13]);
        do {
            $a = self::r(2, 15);
        } while ($a % $m <= 1);
        $n = self::r(20, 2026);
        if (self::r(1, 3) === 1) {
            do {
                $b = self::r(2, 15);
            } while ($b % $m <= 1 || $b === $a);
            return self::w("What is the remainder when $a" . self::sup($n) . " + $b" . self::sup($n) . " is divided by $m?", (self::powmod($a, $n, $m) + self::powmod($b, $n, $m)) % $m);
        }
        return self::w("What is the remainder when $a" . self::sup($n) . " is divided by $m?", self::powmod($a, $n, $m));
    }

    private static function gen_modular(): array {
        $m = self::pick([7, 9, 11, 13]);
        switch (self::r(1, 4)) {
            case 1:
                $a = self::r(101, 999);
                $b = self::r(101, 999);
                $c = self::r(101, 999);
                return self::w("What is the remainder when $a × $b + $c is divided by $m?", ($a * $b + $c) % $m);
            case 2:
                do {
                    $k = self::r(2, $m - 1);
                } while (self::gcd($k, $m) !== 1);
                $rem = self::r(1, $m - 1);
                for ($n = 1; ($k * $n) % $m !== $rem; $n++);
                return self::w("What is the smallest positive whole number n for which $k × n leaves a remainder of $rem when divided by $m?", $n);
            case 3:
                $a = self::pick([3, 7, 9, 11, 13, 49, 51, 99]);
                $n = self::r(10, 400);
                return self::w("What is the remainder when $a" . self::sup($n) . ' is divided by 100? (That is its last two digits.)', self::powmod($a, $n, 100));
            default:
                $top = self::pick([100, 200, 300, 500, 1000]);
                $rem = self::r(0, $m - 1);
                $count = 0;
                for ($n = 1; $n <= $top; $n++) {
                    $count += (int)($n % $m === $rem);
                }
                return self::w('How many whole numbers from 1 to ' . number_format($top) . " leave a remainder of $rem when divided by $m?", $count);
        }
    }

    private static function gen_systems(): array {
        $x = self::r(2, 15);
        $y = self::r(2, 15);
        $z = self::r(2, 15);
        switch (self::r(1, 4)) {
            case 1:
                [$ask, $answer] = self::pick([['x', $x], ['y', $y], ['z', $z]]);
                return self::w('x + y = ' . ($x + $y) . ', y + z = ' . ($y + $z) . ' and x + z = ' . ($x + $z) . ". What is $ask?", $answer);
            case 2:
                $a = self::r(2, 5);
                $b = $a + self::r(1, 3);
                return self::r(1, 2) === 1
                    ? self::w("{$a}x + {$b}y = " . ($a * $x + $b * $y) . " and {$b}x + {$a}y = " . ($b * $x + $a * $y) . '. What is x + y?', $x + $y)
                    : self::w("{$b}x + {$a}y = " . ($b * $x + $a * $y) . " and {$a}x + {$b}y = " . ($a * $x + $b * $y) . '. What is ' . ($x >= $y ? 'x − y' : 'y − x') . '?', abs($x - $y));
            case 3:
                do {
                    $a = self::r(2, 6);
                    $b = self::r(2, 6);
                    $c = self::r(2, 6);
                    $d = self::r(2, 6);
                } while ($a * $d === $b * $c);
                return self::w("$a apples and $b pears cost " . ($a * $x + $b * $y) . " cents. $c apples and $d pears cost " . ($c * $x + $d * $y) . ' cents. How many cents does one apple cost?', $x);
            default:
                return self::w('x + y + z = ' . ($x + $y + $z) . ', x − y = ' . ($x - $y < 0 ? '−' . abs($x - $y) : $x - $y) . ' and y − z = ' . ($y - $z < 0 ? '−' . abs($y - $z) : $y - $z) . '. What is y?', $y);
        }
    }

    private static function gen_radicals(): array {
        $m = self::pick([2, 3, 5, 6, 7]);
        switch (self::r(1, 4)) {
            case 1:
                $k = self::r(2, 7);
                do {
                    $j = self::r(1, 7);
                } while ($j === $k);
                return self::w('√' . ($k * $k * $m) . ' + √' . ($j * $j * $m) . " = n√$m. What is n?", $k + $j);
            case 2:
                $p = self::r(1, 6);
                do {
                    $q = self::r(2, 6);
                } while ($q === $p);
                return self::w('√' . ($m * $p * $p) . ' × √' . ($m * $q * $q) . ' = ?', $m * $p * $q);
            case 3:
                $k = 2 * self::r(1, 8);
                return self::r(1, 2) === 1
                    ? self::w("If 4ˣ = 8" . self::sup($k) . ', what is x?', intdiv(3 * $k, 2))
                    : self::w("If 9ˣ = 27" . self::sup($k) . ', what is x?', intdiv(3 * $k, 2));
            default:
                do {
                    $n = self::r(20, 600);
                    $root = (int)round(sqrt($n));
                } while ($root * $root === $n);
                return self::w("Which whole number is closest to √$n?", $root);
        }
    }

    private static function gen_extremes(): array {
        switch (self::r(1, 5)) {
            case 1:
                $s = self::r(11, 60);
                return self::w("Two positive whole numbers add up to $s. What is the largest their product can be?", intdiv($s, 2) * ($s - intdiv($s, 2)));
            case 2:
                $half = self::r(9, 40);
                return self::w('A rectangle with whole-number sides has a perimeter of ' . (2 * $half) . '. What is the largest its area can be?', intdiv($half, 2) * ($half - intdiv($half, 2)));
            case 3:
                $area = self::pick([24, 30, 36, 40, 48, 60, 72, 84, 90, 96, 100, 120, 144, 150, 180, 200]);
                $best = PHP_INT_MAX;
                for ($w = 1; $w * $w <= $area; $w++) {
                    if ($area % $w === 0) {
                        $best = min($best, 2 * ($w + intdiv($area, $w)));
                    }
                }
                return self::w("A rectangle with whole-number sides has an area of $area. What is the smallest its perimeter can be?", $best);
            case 4:
                do {
                    $k = self::r(12, 500);
                    $free = $k;
                    for ($d = 2; $d * $d <= $free; $d++) {
                        while ($free % ($d * $d) === 0) {
                            $free = intdiv($free, $d * $d);
                        }
                    }
                } while ($free === 1 || $free === $k || $free > 40);
                return self::w("What is the smallest positive whole number n for which $k × n is a perfect square?", $free);
            default:
                $p = self::pick([24, 30, 36, 40, 48, 60, 72, 84, 90, 96, 120]);
                $best = 0;
                for ($a = 1; $a < $p; $a++) {
                    for ($b = $a + 1; $a * $b < $p; $b++) {
                        if ($p % ($a * $b) === 0 && intdiv($p, $a * $b) > $b) {
                            $best = max($best, $a + $b + intdiv($p, $a * $b));
                        }
                    }
                }
                return self::w("Three different positive whole numbers multiply to $p. What is the largest their sum can be?", $best);
        }
    }

    private static function gen_angle_chasing(): array {
        switch (self::r(1, 4)) {
            case 1:
                $a = 4 * self::r(5, 30);
                return self::w("In triangle ABC, AB = AC and angle A is {$a}°. The bisector of angle B meets side AC at D. How many degrees is angle BDC?", $a + intdiv(180 - $a, 4)) + ['figure' => AmcFigures::isoscelesBisector($a)];
            case 2:
                $a = 2 * self::r(10, 70);
                return self::w("In triangle ABC, angle A is {$a}°. The bisectors of angles B and C meet at point I. How many degrees is angle BIC?", 90 + intdiv($a, 2)) + ['figure' => AmcFigures::incenter($a)];
            case 3:
                $a = self::r(20, 70);
                $b = self::r(20, 70);
                return self::w("Two parallel lines are drawn, with a point P between them. From P, one segment goes to the upper line and makes an angle of {$a}° with it; another goes to the lower line and makes an angle of {$b}° with it, both leaning the same way. How many degrees is the angle at P between the two segments?", $a + $b) + ['figure' => AmcFigures::zigzag($a, $b)];
            default:
                [$n, $name] = self::pick([[5, 'pentagon'], [6, 'hexagon'], [9, 'nonagon (9 sides)'], [10, 'decagon (10 sides)'], [12, 'dodecagon (12 sides)'], [15, '15-sided polygon'], [18, '18-sided polygon'], [20, '20-sided polygon']]);
                return self::w("A, B and C are three corners in a row of a regular $name. How many degrees is angle ACB (between the side CB and the diagonal CA)?", intdiv(180, $n)) + ['figure' => AmcFigures::polygonDiagonal($n)];
        }
    }

    private static function gen_special_triangles(): array {
        $s = 2 * self::r(1, 12);
        switch (self::r(1, 6)) {
            case 1:
                return self::w("A square has a diagonal of length $s. What is its area?", intdiv($s * $s, 2));
            case 2:
                return self::w("An equilateral triangle has sides of length $s. Its area is k√3. What is k?", intdiv($s * $s, 4));
            case 3:
                return self::w("A right triangle has angles of 30°, 60° and 90°, and its hypotenuse is $s. The longer leg is k√3. What is k?", intdiv($s, 2));
            case 4:
                return self::w("A right triangle has two 45° angles and a hypotenuse of length $s. What is its area?", intdiv($s * $s, 4));
            case 5:
                return self::w("A regular hexagon has sides of length $s. Its area is k√3. What is k?", intdiv(3 * $s * $s, 2));
            default:
                return self::w("An equilateral triangle has sides of length $s. Its height is k√3. What is k?", intdiv($s, 2));
        }
    }

    private static function gen_similar(): array {
        do {
            $a = self::r(1, 5);
            $b = self::r(2, 7);
        } while ($a >= $b || self::gcd($a, $b) !== 1);
        $k = self::r(1, 6);
        switch (self::r(1, 5)) {
            case 1:
                return self::w("Two similar triangles have matching sides in the ratio $a : $b. The smaller triangle has an area of " . ($a * $a * $k) . '. What is the area of the larger one?', $b * $b * $k);
            case 2:
                $post = self::r(3, 8);
                $shadow = self::r(2, 9);
                $times = self::r(2, 7);
                return self::w("A $post-foot post casts a $shadow-foot shadow. At the same moment a tree casts a " . ($shadow * $times) . '-foot shadow. How many feet tall is the tree?', $post * $times);
            case 3:
                return self::w("Two jars have the same shape, and their heights are in the ratio $a : $b. The smaller jar holds " . ($a ** 3 * $k) . ' mL. How many mL does the larger jar hold?', $b ** 3 * $k);
            case 4:
                $p = self::r(2, 6);
                $q = self::r(1, 6);
                $de = $p * self::r(1, 5);
                return self::w("In triangle ABC, D is on side AB and E is on side AC, with DE parallel to BC. AD = $p, DB = $q and DE = $de. How long is BC?", intdiv($de * ($p + $q), $p)) + ['figure' => AmcFigures::parallelInTriangle($p, $q, $de)];
            default:
                return self::w("A model of a statue is built to a scale of $a : $b (model to statue). The model's base has an area of " . ($a * $a * $k) . ' square inches. How many square inches is the base of the statue?', $b * $b * $k);
        }
    }

    private static function gen_painted_cubes(): array {
        $n = self::r(3, 9);
        $start = "A $n by $n by $n cube is painted on all six faces and then cut into " . ($n ** 3) . ' unit cubes. How many of the unit cubes have ';
        switch (self::r(1, 5)) {
            case 1:
                return self::w($start . 'paint on exactly two faces?', 12 * ($n - 2));
            case 2:
                return self::w($start . 'paint on exactly one face?', 6 * ($n - 2) ** 2);
            case 3:
                return self::w($start . 'no paint at all?', ($n - 2) ** 3);
            case 4:
                return self::w($start . 'paint on at least one face?', $n ** 3 - ($n - 2) ** 3);
            default:
                return self::w($start . 'paint on at least two faces?', 12 * ($n - 2) + 8);
        }
    }

    private static function gen_casework(): array {
        switch (self::r(1, 4)) {
            case 1:
                $sum = self::r(3, 25);
                $count = 0;
                for ($n = 100; $n <= 999; $n++) {
                    $count += (int)(intdiv($n, 100) + intdiv($n, 10) % 10 + $n % 10 === $sum);
                }
                return self::w("How many three-digit numbers have digits that add up to $sum?", $count);
            case 2:
                $top = self::pick([100, 200, 300, 500, 1000]);
                do {
                    $a = self::r(2, 9);
                    $b = self::r(3, 12);
                } while ($a >= $b || $b % $a === 0);
                return self::w('How many whole numbers from 1 to ' . number_format($top) . " are divisible by $a or by $b (or both)?", intdiv($top, $a) + intdiv($top, $b) - intdiv($top, self::lcm($a, $b)));
            case 3:
                [$what, $count] = self::pick([
                    ['three-digit numbers have exactly two digits the same (like 337 or 808)', 243], ['three-digit numbers have three different digits', 648],
                    ['four-digit numbers have their digits in strictly decreasing order (like 8,530)', 210], ['four-digit numbers have their digits in strictly increasing order (like 2,579)', 126],
                    ['three-digit numbers have their digits in strictly decreasing order (like 741)', 120], ['two-digit numbers have a tens digit greater than the ones digit', 45],
                    ['three-digit numbers have a middle digit that is the sum of the other two', 45], ['three-digit numbers read the same forwards and backwards', 90],
                ]);
                return self::w("How many $what?", $count);
            default:
                $n = 2 * self::r(5, 50);
                $count = 0;
                for ($p = 2; 2 * $p <= $n; $p++) {
                    $count += (int)(PuzzleGameSkills::isPrime($p) && PuzzleGameSkills::isPrime($n - $p));
                }
                if ($count === 0) {
                    return self::gen_casework();
                }
                return self::w("In how many ways can $n be written as the sum of two primes? (The order does not matter: 3 + 7 and 7 + 3 are the same.)", $count);
        }
    }

    private static function gen_complementary(): array {
        switch (self::r(1, 5)) {
            case 1:
                $n = self::r(3, 7);
                $k = self::r(2, min(4, $n));
                return self::w("How many $k-letter codes can be made from $n different letters, with repeats allowed, in which at least one letter is used more than once?", $n ** $k - (int)array_product(range($n - $k + 1, $n)));
            case 2:
                $n = self::r(4, 9);
                return self::r(1, 2) === 1
                    ? self::w("A coin is flipped $n times and the results are written down in order. How many of the possible lists have at least two heads?", 2 ** $n - 1 - $n)
                    : self::w("A coin is flipped $n times and the results are written down in order. How many of the possible lists have at least one head and at least one tail?", 2 ** $n - 2);
            case 3:
                $g = self::r(3, 6);
                $b = self::r(3, 6);
                $k = self::r(3, 4);
                return self::w("A committee of $k is chosen from $g girls and $b boys. How many committees have at least one girl and at least one boy?", self::choose($g + $b, $k) - self::choose($g, $k) - self::choose($b, $k));
            case 4:
                $top = self::pick([100, 200, 300, 500, 1000]);
                do {
                    $a = self::r(2, 7);
                    $b = self::r(3, 11);
                } while ($a >= $b || self::gcd($a, $b) !== 1);
                return self::w('How many whole numbers from 1 to ' . number_format($top) . " are divisible by neither $a nor $b?", $top - intdiv($top, $a) - intdiv($top, $b) + intdiv($top, $a * $b));
            default:
                $n = self::r(4, 7);
                $who = self::name();
                return self::w("$n friends stand in a line. $who will not stand at either end. How many line-ups are possible?", self::fact($n) - 2 * self::fact($n - 1));
        }
    }

    private static function gen_arrangements(): array {
        switch (self::r(1, 5)) {
            case 1:
                [$word, $ways] = self::pick([['LETTER', 180], ['PEPPER', 60], ['COFFEE', 180], ['BALLOON', 1260], ['SUCCESS', 420], ['BANANA', 60], ['COOKBOOK', 840], ['LEVEL', 30],
                                             ['POTATO', 180], ['PUZZLE', 360], ['TOMATO', 180], ['PEOPLE', 180], ['MAMMAL', 60], ['ELEVEN', 120]]);
                return self::w("In how many different orders can the letters of $word be written?", $ways);
            case 2:
                $n = self::r(4, 7);
                return self::w("In how many ways can $n people sit around a round table, if two seatings that are rotations of each other count as the same?", self::fact($n - 1));
            case 3:
                $n = self::r(2, 4);
                return self::r(1, 2) === 1
                    ? self::w("$n boys and $n girls stand in a row so that boys and girls alternate. How many line-ups are possible?", 2 * self::fact($n) ** 2)
                    : self::w(($n + 1) . " boys and $n girls stand in a row so that no two boys are next to each other. How many line-ups are possible?", self::fact($n + 1) * self::fact($n));
            case 4:
                $a = self::r(2, 4);
                $b = self::r(2, 4);
                return self::w("$a different math books and $b different history books are placed in a row on a shelf, with all the math books next to one another. In how many ways can it be done?", self::fact($b + 1) * self::fact($a));
            default:
                $n = self::r(4, 7);
                return self::w("$n children stand in a row for a photo. The two tallest must stand at the two ends. How many line-ups are possible?", 2 * self::fact($n - 2));
        }
    }

    private static function gen_grid_paths(): array {
        $m = self::r(2, 6);
        $n = self::r(2, 5);
        $start = "On a grid of streets, the library is $m blocks east and $n blocks north of home. Walking only east or north, ";
        switch (self::r(1, 3)) {
            case 1:
                return self::w($start . 'how many different shortest routes are there from home to the library?', self::choose($m + $n, $m));
            case 2:
                $a = self::r(1, $m - 1);
                $b = self::r(1, $n - 1);
                return self::w($start . "how many shortest routes from home to the library pass through the bakery, which is $a " . ($a === 1 ? 'block' : 'blocks') . " east and $b " . ($b === 1 ? 'block' : 'blocks') . ' north of home?',
                    self::choose($a + $b, $a) * self::choose($m - $a + $n - $b, $m - $a));
            default:
                $a = self::r(1, $m - 1);
                $b = self::r(1, $n - 1);
                return self::w($start . "how many shortest routes from home to the library avoid the corner that is $a " . ($a === 1 ? 'block' : 'blocks') . " east and $b " . ($b === 1 ? 'block' : 'blocks') . ' north of home?',
                    self::choose($m + $n, $m) - self::choose($a + $b, $a) * self::choose($m - $a + $n - $b, $m - $a));
        }
    }

    private static function gen_without_replacement(): array {
        $r = self::r(2, 7);
        $b = self::r(2, 7);
        $n = $r + $b;
        $start = "A bag holds $r red marbles and $b blue marbles. Two are drawn without putting the first one back. What is the probability that ";
        switch (self::r(1, 4)) {
            case 1:
                return self::f($start . 'both are red? (Give a fraction.)', $r * ($r - 1), $n * ($n - 1));
            case 2:
                return self::f($start . 'they are different colors? (Give a fraction.)', 2 * $r * $b, $n * ($n - 1));
            case 3:
                return self::f($start . 'at least one is red? (Give a fraction.)', $n * ($n - 1) - $b * ($b - 1), $n * ($n - 1));
            default:
                $cards = self::r(5, 12);
                $odd = intdiv($cards + 1, 2);
                $even = intdiv($cards, 2);
                return self::f("Cards numbered 1 to $cards are shuffled and two are drawn. What is the probability that the two numbers add up to an even number? (Give a fraction.)",
                    $odd * ($odd - 1) + $even * ($even - 1), $cards * ($cards - 1));
        }
    }

    private static function gen_probability_counting(): array {
        switch (self::r(1, 5)) {
            case 1:
                $n = self::r(4, 12);
                [$x, $y] = PuzzleGameSkills::names(2);
                return self::f("$n people, $x and $y among them, line up in a random order. What is the probability that $x and $y are next to each other? (Give a fraction.)", 2, $n);
            case 2:
                [$what, $ways] = self::pick([['all three show different numbers', 120], ['all three show the same number', 6], ['exactly two of them show the same number', 90],
                                             ['the three numbers add up to 5', 6], ['all three numbers are odd', 27], ['the three numbers add up to 17 or more', 4], ['none of them shows a 6', 125]]);
                return self::f("Three fair dice are rolled. What is the probability that $what? (Give a fraction.)", $ways, 216);
            case 3:
                $g = self::r(2, 8);
                $b = self::r(2, 8);
                return self::f("Two students are picked at random from a group of $g girls and $b boys. What is the probability that one is a girl and one is a boy? (Give a fraction.)", 2 * $g * $b, ($g + $b) * ($g + $b - 1));
            case 4:
                $top = self::pick([50, 100, 200, 500, 1000]);
                $count = 0;
                for ($n = 1; $n <= $top; $n++) {
                    $sq = (int)round(sqrt($n));
                    $cb = (int)round($n ** (1 / 3));
                    $count += (int)($sq * $sq === $n || $cb ** 3 === $n);
                }
                return self::f('A whole number from 1 to ' . number_format($top) . ' is chosen at random. What is the probability that it is a perfect square or a perfect cube? (Give a fraction.)', $count, $top);
            default:
                $n = self::r(5, 12);
                $odd = intdiv($n + 1, 2);
                return self::f("Two different numbers are chosen at random from 1 to $n. What is the probability that their product is even? (Give a fraction.)", $n * ($n - 1) - $odd * ($odd - 1), $n * ($n - 1));
        }
    }

    // ==== Stage 4: Advanced ========================================================

    /** "x² − 5x + 6", "2x² + x − 3": a quadratic as it is written. */
    private static function quad(int $a, int $b, int $c): string {
        $out = ($a === 1 ? '' : (string)$a) . 'x²';
        if ($b !== 0) {
            $out .= ($b < 0 ? ' − ' : ' + ') . (abs($b) === 1 ? '' : abs($b)) . 'x';
        }
        if ($c !== 0) {
            $out .= ($c < 0 ? ' − ' : ' + ') . abs($c);
        }
        return $out;
    }

    private static function gen_quadratics(): array {
        switch (self::r(1, 4)) {
            case 1:
                $r = self::r(1, 12);
                $s = -self::r(1, 12);
                return self::w('What is the positive solution of ' . self::quad(1, -($r + $s), $r * $s) . ' = 0?', $r);
            case 2:
                $r = self::r(-9, 9);
                do {
                    $s = self::r(-9, 9);
                } while ($s === $r);
                return self::w('What is the sum of the squares of the two solutions of ' . self::quad(1, -($r + $s), $r * $s) . ' = 0?', $r * $r + $s * $s);
            case 3:
                $r = self::r(-12, 12);
                $d = self::r(1, 15);
                return self::w('How far apart are the two solutions of ' . self::quad(1, -(2 * $r + $d), $r * ($r + $d)) . ' = 0 on the number line?', $d);
            default:
                $m = self::r(2, 15);
                return self::w("For what positive number k does x² − kx + " . ($m * $m) . ' = 0 have exactly one solution?', 2 * $m);
        }
    }

    private static function gen_quadratic_words(): array {
        switch (self::r(1, 5)) {
            case 1:
                $small = self::r(2, 20);
                $d = self::r(1, 9);
                return self::w("Two positive numbers differ by $d and multiply to " . ($small * ($small + $d)) . '. What is the larger number?', $small + $d);
            case 2:
                $w = self::r(3, 15);
                $d = self::r(1, 9);
                return self::w("A rectangle is $d longer than it is wide, and its area is " . ($w * ($w + $d)) . '. What is its perimeter?', 2 * (2 * $w + $d));
            case 3:
                $n = self::r(5, 30);
                return self::w('A positive number plus its square equals ' . ($n * $n + $n) . '. What is the number?', $n);
            case 4:
                $s = self::r(3, 20);
                $a = self::r(1, 6);
                return self::w("When each side of a square is made $a longer, its area grows by " . (2 * $a * $s + $a * $a) . '. How long was a side of the original square?', $s);
            default:
                [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [20, 21, 29], [6, 8, 10], [9, 12, 15], [10, 24, 26]]);
                return self::w('One leg of a right triangle is ' . ($q - $p) . " longer than the other, and the hypotenuse is $h. What is the area of the triangle?", intdiv($p * $q, 2));
        }
    }

    private static function gen_absolute_value(): array {
        $b = self::r(2, 15);
        $a = $b + self::r(1, 15);
        switch (self::r(1, 4)) {
            case 1:
                return self::w("What is the sum of the two solutions of |x − $a| = $b?", 2 * $a);
            case 2:
                return self::r(1, 2) === 1
                    ? self::w("How many whole numbers x satisfy |x − $a| < $b?", 2 * $b - 1)
                    : self::w("How many whole numbers x satisfy |x − $a| ≤ $b?", 2 * $b + 1);
            case 3:
                return self::w("What is the product of the two solutions of |x − $a| = $b?", $a * $a - $b * $b);
            default:
                $k = self::r(2, 5);
                $x = self::r(1, 12);
                $c = self::r(1, 9);
                return self::w("What is the larger solution of |{$k}x − " . ($k * $x - $c) . "| = $c?", $x);
        }
    }

    private static function gen_geometric_series(): array {
        $a = self::r(1, 6);
        $ratio = self::pick([2, 2, 3]);
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(5, $ratio === 2 ? 10 : 7);
                return self::w("$a + " . ($a * $ratio) . ' + ' . ($a * $ratio ** 2) . ' + … + ' . number_format($a * $ratio ** ($n - 1)) . ". Each term is $ratio times the one before. What is the sum?", $a * intdiv($ratio ** $n - 1, $ratio - 1));
            case 2:
                $n = self::r(6, $ratio === 2 ? 12 : 8);
                return self::w("A geometric sequence starts $a, " . ($a * $ratio) . ', ' . ($a * $ratio ** 2) . ', … What is its ' . self::ord($n) . ' term?', $a * $ratio ** ($n - 1));
            case 3:
                $p = self::r(2, 3);
                $q = $p + 2;
                return self::w('A geometric sequence of positive numbers has ' . self::ord($p) . ' term ' . ($a * $ratio ** ($p - 1)) . ' and ' . self::ord($q) . ' term ' . ($a * $ratio ** ($q - 1)) . '. What is its first term?', $a);
            default:
                $h = 8 * self::r(1, 12);
                return self::w("A ball is dropped from a height of $h feet. Each bounce reaches half the height of the one before. How many feet has the ball traveled when it hits the ground for the 4th time?", intdiv(11 * $h, 4));
        }
    }

    private static function gen_functions(): array {
        $a = self::r(2, 5);
        $b = self::r(1, 9);
        $c = self::r(1, 6);
        switch (self::r(1, 5)) {
            case 1:
                return self::w("If f(x) = {$a}x + $b, what is f(f($c))?", $a * ($a * $c + $b) + $b);
            case 2:
                return self::w("If f(x) = x² + {$b}x, what is f($c) + f(" . ($c + 1) . ')?', $c * $c + $b * $c + ($c + 1) ** 2 + $b * ($c + 1));
            case 3:
                $k = self::r(2, 12);
                return self::w("If f(x) = {$a}x + $b and f(k) = " . ($a * $k + $b) . ', what is k?', $k);
            case 4:
                $d = self::r(2, 4);
                $e = self::r(1, 7);
                return self::w("If f(x) = {$a}x + $b and g(x) = {$d}x + $e, what is f(g($c))?", $a * ($d * $c + $e) + $b);
            default:
                $p = self::r(1, 4);
                $q = $p + self::r(1, 3);
                $n = $q + self::r(2, 8);
                return self::w("f is a function of the form f(x) = mx + b. f($p) = " . ($a * $p + $b) . " and f($q) = " . ($a * $q + $b) . ". What is f($n)?", $a * $n + $b);
        }
    }

    private static function gen_three_unknowns(): array {
        $x = self::r(1, 12);
        $y = self::r(1, 12);
        $z = self::r(1, 12);
        switch (self::r(1, 4)) {
            case 1:
                return self::w('x + 2y + 3z = ' . ($x + 2 * $y + 3 * $z) . ' and 3x + 2y + z = ' . (3 * $x + 2 * $y + $z) . '. What is x + y + z?', $x + $y + $z);
            case 2:
                return self::w('x + y = ' . ($x + $y) . ', y + z = ' . ($y + $z) . ' and z + x = ' . ($z + $x) . '. What is the product xyz?', $x * $y * $z);
            case 3:
                [$p, $q, $r] = self::pick([[1, 2, 3], [2, 3, 5], [1, 3, 4], [2, 3, 4], [3, 4, 5], [1, 2, 4], [2, 5, 6]]);
                $k = self::r(2, 12);
                return self::w("x : y : z = $p : $q : $r and x + y + z = " . (($p + $q + $r) * $k) . '. What is z − x?', ($r - $p) * $k);
            default:
                $m = self::r(2, 4);
                $n = self::r(2, 4);
                $k = self::r(1, 8);
                return self::w("x is $m times y, y is $n times z, and x + y + z = " . (($m * $n + $n + 1) * $k) . '. What is x?', $m * $n * $k);
        }
    }

    private static function gen_factorizations(): array {
        switch (self::r(1, 5)) {
            case 1:
                $b = self::r(11, 99);
                $a = $b + self::pick([1, 2, 3, 4]);
                return self::w("{$a}² − {$b}² = ?", $a * $a - $b * $b);
            case 2:
                $s = self::r(5, 40);
                $d = self::r(1, 12);
                return self::w("If x + y = $s and x − y = $d, what is x² − y²?", $s * $d);
            case 3:
                $x = self::r(1, 12);
                $y = self::r(1, 12);
                return self::w('If x + y = ' . ($x + $y) . ' and x² + y² = ' . ($x * $x + $y * $y) . ', what is xy?', $x * $y);
            case 4:
                $k = self::r(3, 15);
                return self::w("If x + 1/x = $k, what is x² + 1/x²?", $k * $k - 2);
            default:
                $n = self::r(10, 500);
                return self::w('(n + 1)² − n² = ' . (2 * $n + 1) . '. What is n?', $n);
        }
    }

    private static function gen_circle_parts(): array {
        switch (self::r(1, 4)) {
            case 1:
                [$angle, $div] = self::pick([[30, 12], [45, 8], [60, 6], [90, 4], [120, 3], [40, 9], [72, 5], [36, 10]]);
                $r = intdiv($div, self::gcd($div, 2)) * self::r(1, 4);       // so that 2r ÷ div is whole
                return self::w("A circle has radius $r. The arc cut off by a central angle of {$angle}° has length kπ. What is k?", intdiv(2 * $r, $div));
            case 2:
                [$angle, $div] = self::pick([[30, 12], [45, 8], [60, 6], [90, 4], [120, 3], [40, 9], [72, 5], [36, 10]]);
                $r = self::pick([6, 12, 30, 60]);
                if (($r * $r) % $div !== 0) {
                    $r = 60;
                }
                return self::w("A circle has radius $r. The sector with a central angle of {$angle}° has area kπ. What is k?", intdiv($r * $r, $div));
            case 3:
                $half = self::r(10, 85);
                return self::r(1, 2) === 1
                    ? self::w('An angle with its corner on a circle cuts off an arc of ' . (2 * $half) . '°. How many degrees is the angle?', $half) + ['figure' => AmcFigures::inscribedAngle($half, 'angle')]
                    : self::w("An angle with its corner on a circle measures {$half}°. How many degrees is the central angle that cuts off the same arc?", 2 * $half) + ['figure' => AmcFigures::inscribedAngle($half, 'central')];
            default:
                [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [6, 8, 10], [9, 12, 15]]);
                return self::w("A triangle is drawn inside a circle with one side along a diameter of length $h and its third corner on the circle. One of its other sides is $p. How long is the last side?", $q) + ['figure' => AmcFigures::triangleOnDiameter($h, $p)];
        }
    }

    private static function gen_lines(): array {
        $m = self::r(2, 6);
        $b = self::r(1, 12);
        switch (self::r(1, 4)) {
            case 1:
                $x = self::r(2, 9);
                return self::w("A line has slope $m and crosses the y-axis at $b. What is y on this line when x = $x?", $m * $x + $b);
            case 2:
                $x = self::r(2, 12);
                return self::w("Where does the line y = −{$m}x + " . ($m * $x) . ' cross the x-axis? Give the x-coordinate.', $x);
            case 3:
                $p = self::r(2, 12);
                $q = 2 * self::r(1, 8);
                return self::w("The line {$q}x + {$p}y = " . ($p * $q) . ' and the two axes form a triangle. What is its area?', intdiv($p * $q, 2));
            default:
                $x = self::r(1, 9);
                $y = self::r(1, 20);
                $m2 = self::r(1, 5);
                // y = m x + (y − m x)  and  y = −m2 x + (y + m2 x) cross at (x, y)
                $c1 = $y - $m * $x;
                return self::w("The lines y = {$m}x " . ($c1 < 0 ? '− ' . abs($c1) : '+ ' . $c1) . ' and y = −' . ($m2 === 1 ? '' : $m2) . 'x + ' . ($y + $m2 * $x) . ' cross at a point. What is the sum of its two coordinates?', $x + $y);
        }
    }

    /** Triangles with whole-number sides and whole-number area: [a, b, c, area]. */
    private const HERON = [[13, 14, 15, 84], [5, 5, 6, 12], [5, 5, 8, 12], [10, 10, 12, 48], [13, 13, 10, 60], [7, 15, 20, 42], [9, 10, 17, 36], [4, 13, 15, 24],
                           [13, 20, 21, 126], [17, 25, 26, 204], [11, 13, 20, 66], [6, 25, 29, 60], [12, 17, 25, 90], [10, 17, 21, 84], [15, 15, 18, 108]];

    private static function gen_triangle_area(): array {
        switch (self::r(1, 4)) {
            case 1:
                [$a, $b, $c, $area] = self::pick(self::HERON);
                return self::w("What is the area of a triangle with sides of length $a, $b and $c?", $area);
            case 2:
                [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [6, 8, 10], [9, 12, 15], [20, 21, 29], [9, 40, 41], [12, 16, 20]]);
                return self::w("A right triangle has sides of length $p, $q and $h. What is the radius of the circle inscribed in it?", intdiv($p + $q - $h, 2));
            case 3:
                [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [6, 8, 10], [9, 12, 15], [20, 21, 29]]);
                return self::f("A right triangle has legs of length $p and $q. How long is the altitude drawn to its hypotenuse? (Give a fraction.)", $p * $q, $h);
            default:
                [$a, $b, $c, $area] = self::pick(self::HERON);
                return self::f("A triangle has sides of length $a, $b and $c, and its area is $area. What is the radius of the circle inscribed in it? (Give a fraction if it is not a whole number.)", 2 * $area, $a + $b + $c);
        }
    }

    private static function gen_hexagons(): array {
        $s = 2 * self::r(1, 12);
        switch (self::r(1, 5)) {
            case 1:
                return self::w("A regular hexagon is drawn inside a circle of radius $s, with all six corners on the circle. What is the perimeter of the hexagon?", 6 * $s);
            case 2:
                return self::w('A regular hexagon has a perimeter of ' . (6 * $s) . '. Its area is k√3. What is k?', intdiv(3 * $s * $s, 2));
            case 3:
                return self::w("A regular hexagon has sides of length $s. Three of its corners, every other one, are joined to make an equilateral triangle. The triangle's area is k√3. What is k?", intdiv(3 * $s * $s, 4));
            case 4:
                return self::w("A regular hexagon has sides of length $s. How long is its longest diagonal?", 2 * $s);
            default:
                return self::w("A regular hexagon has sides of length $s. The distance between two opposite sides is k√3. What is k?", $s);
        }
    }

    private static function gen_solids(): array {
        switch (self::r(1, 5)) {
            case 1:
                $r = self::r(2, 9);
                $h = 3 * self::r(1, 6);
                return self::w("A cone has a base of radius $r and a height of $h. Its volume is kπ. What is k?", intdiv($r * $r * $h, 3));
            case 2:
                $r = 3 * self::r(1, 5);
                return self::r(1, 2) === 1
                    ? self::w("A sphere has radius $r. Its volume is kπ. What is k?", intdiv(4 * $r ** 3, 3))
                    : self::w("A sphere has radius $r. Its surface area is kπ. What is k?", 4 * $r * $r);
            case 3:
                $s = self::r(2, 12);
                $h = 3 * self::r(1, 6);
                return self::w("A pyramid has a square base with sides of length $s and a height of $h. What is its volume?", intdiv($s * $s * $h, 3));
            case 4:
                $r = self::r(2, 9);
                $h = self::r(2, 12);
                return self::w("A closed cylinder has radius $r and height $h. Its total surface area (top, bottom and side) is kπ. What is k?", 2 * $r * ($r + $h));
            default:
                $v = 3 * self::r(4, 60);
                return self::w("A cone and a cylinder have the same base and the same height. The cylinder holds $v cubic inches. How many cubic inches does the cone hold?", intdiv($v, 3));
        }
    }

    private static function gen_bases(): array {
        $base = self::pick([2, 2, 3, 4, 5, 6, 7]);
        $names = [2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven'];
        $n = self::r($base ** 2, min(500, $base ** 5 - 1));
        $inBase = base_convert((string)$n, 10, $base);
        switch (self::r(1, 4)) {
            case 1:
                return self::w("The number written $inBase in base {$names[$base]} is what number in ordinary base ten?", $n);
            case 2:
                return self::numeral("Write the base-ten number $n in base {$names[$base]}.", $inBase);
            case 3:
                $m = self::r($base, $base ** 3);
                return self::numeral("In base {$names[$base]}, what is $inBase + " . base_convert((string)$m, 10, $base) . '? (Give the answer in base ' . $names[$base] . '.)', base_convert((string)($n + $m), 10, $base));
            default:
                $big = self::r(20, 5000);
                return self::w("How many digits does the base-ten number " . number_format($big) . " have when it is written in base {$names[$base]}?", strlen(base_convert((string)$big, 10, $base)));
        }
    }

    private static function gen_divisor_sums(): array {
        [$n, $factors] = self::composite(1500);
        $sum = static function (array $f): int {
            $total = 1;
            foreach ($f as $p => $e) {
                $total *= intdiv($p ** ($e + 1) - 1, $p - 1);
            }
            return $total;
        };
        switch (self::r(1, 4)) {
            case 1:
                return self::w('What is the sum of all the positive divisors of ' . number_format($n) . '?', $sum($factors));
            case 2:
                $odd = $factors;
                unset($odd[2]);
                return self::w('What is the sum of all the odd positive divisors of ' . number_format($n) . '?', $sum($odd));
            case 3:
                return self::w('How many positive divisors does the square of ' . number_format($n) . ' have?', (int)array_product(array_map(static fn(int $e): int => 2 * $e + 1, $factors)));
            default:
                $count = (int)array_product(array_map(static fn(int $e): int => $e + 1, $factors));
                return self::f('When all the positive divisors of ' . number_format($n) . ' are multiplied together, the result is ' . number_format($n) . ' raised to the power k. What is k? (Give a fraction if it is not a whole number.)', $count, 2);
        }
    }

    /** How many times the prime $p divides $n!. */
    private static function powerInFactorial(int $n, int $p): int {
        $count = 0;
        for ($q = $p; $q <= $n; $q *= $p) {
            $count += intdiv($n, $q);
        }
        return $count;
    }

    private static function gen_factorials(): array {
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(20, 300);
                return self::w("How many zeros are at the end of $n! (the product of the whole numbers from 1 to $n)?", self::powerInFactorial($n, 5));
            case 2:
                $n = self::r(10, 100);
                $p = self::pick([2, 3, 7]);
                return self::w("What is the largest whole number k for which $p" . 'ᵏ' . " divides $n! evenly? ($n! is the product of the whole numbers from 1 to $n.)", self::powerInFactorial($n, $p));
            case 3:
                $n = self::r(6, 60);
                return self::w('n! ÷ (n − 2)! = ' . number_format($n * ($n - 1)) . '. What is n?', $n);
            default:
                $n = self::r(5, 30);
                // n! + (n + 1)! = n! × (n + 2): the largest prime factor is that of n + 2 or the largest prime up to n
                $largest = 2;
                for ($p = 2; $p <= $n + 2; $p++) {
                    if (PuzzleGameSkills::isPrime($p) && ($p <= $n || ($n + 2) % $p === 0)) {
                        $largest = $p;
                    }
                }
                return self::w("What is the largest prime factor of $n! + " . ($n + 1) . '!?', $largest);
        }
    }

    private static function gen_pascal(): array {
        $n = self::r(5, 12);
        $k = self::r(2, intdiv($n, 2));
        switch (self::r(1, 4)) {
            case 1:
                return self::w("Row $n of Pascal's triangle begins 1, $n, … (The top row, which is just 1, is row 0.) What is the next number in row $n after $n?", self::choose($n, 2));
            case 2:
                return self::w("What is the sum of all the numbers in row $n of Pascal's triangle? (The top row, which is just 1, is row 0.)", 2 ** $n);
            case 3:
                return self::r(1, 2) === 1
                    ? self::w("How many subsets of a set of $n things have exactly $k things in them?", self::choose($n, $k))
                    : self::w("How many subsets of a set of $n things have an even number of things in them? (The empty set counts.)", 2 ** ($n - 1));
            default:
                return self::w("When (x + 1)" . self::sup($n) . " is multiplied out, what number is in front of x" . self::sup($k) . '?', self::choose($n, $k));
        }
    }

    private static function gen_dependent_events(): array {
        switch (self::r(1, 4)) {
            case 1:
                $a = self::r(1, 5);
                $b = self::r(1, 5);
                $c = self::r(1, 5);
                $d = self::r(1, 5);
                return self::f("Box A holds $a red and $b blue marbles. Box B holds $c red and $d blue. A fair coin is flipped to choose a box, and one marble is drawn from it. What is the probability that the marble is red? (Give a fraction.)",
                    $a * ($c + $d) + $c * ($a + $b), 2 * ($a + $b) * ($c + $d));
            case 2:
                $sum = self::r(6, 10);
                $face = self::r(max(1, $sum - 6), min(6, $sum - 1));
                $all = self::diceWays(static fn(int $i, int $j): bool => $i + $j === $sum);
                return self::f("Two fair dice are rolled, and the numbers add up to $sum. Given that, what is the probability that at least one die shows a $face? (Give a fraction.)",
                    self::diceWays(static fn(int $i, int $j): bool => $i + $j === $sum && ($i === $face || $j === $face)), $all);
            case 3:
                $r = self::r(2, 8);
                $b = self::r(2, 8);
                return self::f("A bag holds $r red and $b blue marbles. Two are drawn without replacement. Given that the first one is red, what is the probability that the second is red too? (Give a fraction.)", $r - 1, $r + $b - 1);
            default:
                $top = self::pick([20, 30, 40, 50, 60, 100]);
                $k = self::pick([3, 5, 7]);
                $even = intdiv($top, 2);
                return self::f("A whole number from 1 to $top is chosen at random. Given that it is even, what is the probability that it is a multiple of $k? (Give a fraction.)", intdiv($top, 2 * $k), $even);
        }
    }

    private static function gen_expected_value(): array {
        switch (self::r(1, 4)) {
            case 1:
                $min = self::r(2, 5);
                $total = array_sum(range($min, 6));
                return self::f("A fair die is rolled. If it shows $min or more you win that many dollars; otherwise you win nothing. What is the expected value of your winnings, in dollars? (Give a fraction if it is not a whole number.)", $total, 6);
            case 2:
                $n = self::pick([4, 5, 8]);
                $values = [];
                for ($i = 0; $i < $n; $i++) {
                    $values[] = self::r(0, 12);
                }
                return self::f("A spinner has $n equal sections marked " . implode(', ', $values) . '. What is the expected value of one spin? (Give a fraction if it is not a whole number.)', array_sum($values), $n);
            case 3:
                [$what, $value] = self::pick([
                    ['the sum of the two numbers', static fn(int $i, int $j): int => $i + $j], ['the larger of the two numbers (or the number itself, if they match)', static fn(int $i, int $j): int => max($i, $j)],
                    ['the smaller of the two numbers (or the number itself, if they match)', static fn(int $i, int $j): int => min($i, $j)], ['the product of the two numbers', static fn(int $i, int $j): int => $i * $j],
                    ['the difference between the two numbers (larger minus smaller)', static fn(int $i, int $j): int => abs($i - $j)],
                ]);
                $total = 0;
                for ($i = 1; $i <= 6; $i++) {
                    for ($j = 1; $j <= 6; $j++) {
                        $total += $value($i, $j);
                    }
                }
                return self::f("Two fair dice are rolled. What is the expected value of $what? (Give a fraction if it is not a whole number.)", $total, 36);
            default:
                $r = self::r(1, 6);
                $b = self::r(1, 6);
                $pr = self::r(2, 10);
                $pb = self::r(0, 5);
                return self::f("A bag holds $r red and $b blue marbles. Drawing a red one scores $pr points and a blue one scores $pb. What is the expected score of one draw? (Give a fraction if it is not a whole number.)", $r * $pr + $b * $pb, $r + $b);
        }
    }

    // ==== Stage 5: Expert ==========================================================

    private static function gen_vieta(): array {
        do {
            $r = self::r(1, 9);
            $t = self::r(1, 9);
        } while ($r === $t);
        $sum = $r + $t;
        $product = $r * $t;
        $start = 'The equation ' . self::quad(1, -$sum, $product) . ' = 0 has two solutions, r and s. Without needing to find them, what is ';
        switch (self::r(1, 5)) {
            case 1:
                return self::w($start . 'r² + s²?', $sum * $sum - 2 * $product);
            case 2:
                return self::w($start . '(r + 1)(s + 1)?', $product + $sum + 1);
            case 3:
                return self::f($start . '1/r + 1/s? (Give a fraction if it is not a whole number.)', $sum, $product);
            case 4:
                return self::w($start . 'r³ + s³?', $sum ** 3 - 3 * $sum * $product);
            default:
                do {
                    $u = self::r(1, 7);
                } while ($u === $r || $u === $t);
                $a = $r + $t + $u;
                $b = $r * $t + $r * $u + $t * $u;
                return self::w("The equation x³ − {$a}x² + {$b}x − " . ($r * $t * $u) . ' = 0 has three solutions. What is the sum of their squares?', $a * $a - 2 * $b);
        }
    }

    private static function gen_polynomials(): array {
        switch (self::r(1, 4)) {
            case 1:
                $a = self::r(1, 5);
                $b = self::r(1, 9);
                $c = self::r(1, 9);
                $k = self::r(2, 4);
                return self::w("What is the remainder when x³ + {$a}x² + {$b}x + $c is divided by x − $k?", $k ** 3 + $a * $k * $k + $b * $k + $c);
            case 2:
                $a = self::r(1, 3);
                $b = self::r(1, 3);
                $n = self::r(2, 5);
                return self::w('When (' . ($a === 1 ? '' : $a) . "x + $b)" . self::sup($n) . ' is multiplied out, what is the sum of all its coefficients (including the constant term)?', ($a + $b) ** $n);
            case 3:
                $b = self::r(-6, 6);
                $c = self::r(1, 12);
                $p = static fn(int $x): int => $x * $x + $b * $x + $c;
                if ($p(1) < 0 || $p(2) < 0 || $p(3) < 0) {
                    return self::gen_polynomials();
                }
                return self::w('p(x) = x² + bx + c for some numbers b and c. p(1) = ' . $p(1) . ' and p(2) = ' . $p(2) . '. What is p(3)?', $p(3));
            default:
                $k = self::r(1, 4);
                do {
                    $q = self::r(1, 6);
                    $t = self::r(1, 6);
                } while ($q === $k || $t === $k);
                $a = $k + $q + $t;
                $b = $k * $q + $k * $t + $q * $t;
                return self::w("x − $k is a factor of x³ − {$a}x² + {$b}x − m. What is m?", $k * $q * $t);
        }
    }

    private static function gen_power_of_point(): array {
        switch (self::r(1, 4)) {
            case 1:
                do {
                    $ap = self::r(2, 9);
                    $pb = self::r(2, 12);
                    $cp = self::r(2, 9);
                } while (($ap * $pb) % $cp !== 0 || $cp === $ap || $cp === $pb);
                return self::w("Chords AB and CD of a circle cross at a point P inside it. AP = $ap, PB = $pb and CP = $cp. How long is PD?", intdiv($ap * $pb, $cp)) + ['figure' => AmcFigures::crossingChords($ap, $pb, $cp)];
            case 2:
                $near = self::r(1, 6);
                $k = self::r(2, 4);
                return self::w('From a point P outside a circle, a tangent of length ' . ($near * $k) . " is drawn. A second line from P cuts the circle at A and then at B, with PA = $near. How long is PB?", $near * $k * $k) + ['figure' => AmcFigures::tangentSecant($near * $k, $near)];
            case 3:
                [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [6, 8, 10], [9, 12, 15], [20, 21, 29], [9, 40, 41]]);
                return self::r(1, 2) === 1
                    ? self::w("A point is $h from the center of a circle of radius $p. How long is a tangent drawn from the point to the circle?", $q) + ['figure' => AmcFigures::tangentAndRadius((string)$p, '?', (string)$h)]
                    : self::w("A tangent of length $q is drawn to a circle from a point that is $h from its center. What is the radius of the circle?", $p) + ['figure' => AmcFigures::tangentAndRadius('?', (string)$q, (string)$h)];
            default:
                do {
                    $pa = self::r(2, 8);
                    $pb = $pa + self::r(2, 12);
                    $pc = self::r(2, 9);
                } while (($pa * $pb) % $pc !== 0 || intdiv($pa * $pb, $pc) <= $pc || $pc === $pa);
                return self::w("Two lines from a point P outside a circle each cut the circle twice: one at A and then B, the other at C and then D. PA = $pa, PB = $pb and PC = $pc. How long is PD?", intdiv($pa * $pb, $pc)) + ['figure' => AmcFigures::twoSecants($pa, $pc)];
        }
    }

    private static function gen_triangle_centers(): array {
        switch (self::r(1, 5)) {
            case 1:
                // AB = c(k + 1), AC = b(k + 1), BC = (b + c)k: the bisector cuts BC in the ratio c : b, so BD = ck
                do {
                    $c = self::r(2, 9);
                    $b = self::r(2, 9);
                    $k = self::r(1, 4);
                } while ($b === $c || abs($c - $b) * ($k + 1) >= ($b + $c) * $k);
                return self::w('In triangle ABC, AB = ' . ($c * ($k + 1)) . ', AC = ' . ($b * ($k + 1)) . ' and BC = ' . (($b + $c) * $k) . '. The bisector of angle A meets side BC at D. How long is BD?', $c * $k) + ['figure' => AmcFigures::angleBisector($c * ($k + 1), $b * ($k + 1), ($b + $c) * $k)];
            case 2:
                $m = 3 * self::r(2, 15);
                return self::r(1, 2) === 1
                    ? self::w("A median of a triangle is $m long. How far is it from the corner at one end of the median to the point where the three medians meet?", intdiv(2 * $m, 3)) + ['figure' => AmcFigures::medians()]
                    : self::w("A median of a triangle is $m long. How far is it from the point where the three medians meet to the midpoint of the side at the other end of the median?", intdiv($m, 3)) + ['figure' => AmcFigures::medians()];
            case 3:
                [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [6, 8, 10], [9, 12, 15], [20, 21, 29], [12, 16, 20]]);
                return self::f("A right triangle has legs of length $p and $q. What is the radius of the circle that passes through all three of its corners? (Give a fraction if it is not a whole number.)", $h, 2);
            case 4:
                $s = 6 * self::r(1, 10);
                return self::r(1, 2) === 1
                    ? self::w("An equilateral triangle has sides of length $s. The radius of the circle inscribed in it is k√3. What is k?", intdiv($s, 6))
                    : self::w("An equilateral triangle has sides of length $s. The radius of the circle through its three corners is k√3. What is k?", intdiv($s, 3));
            default:
                $area = 6 * self::r(2, 30);
                return self::w("The three medians of a triangle of area $area cut it into six small triangles. What is the area of each one?", intdiv($area, 6)) + ['figure' => AmcFigures::medians()];
        }
    }

    private static function gen_space_geometry(): array {
        switch (self::r(1, 5)) {
            case 1:
                [$a, $b, $c, $d] = self::pick([[1, 2, 2, 3], [2, 3, 6, 7], [1, 4, 8, 9], [4, 4, 7, 9], [2, 6, 9, 11], [6, 6, 7, 11], [3, 4, 12, 13], [2, 10, 11, 15], [2, 5, 14, 15], [8, 9, 12, 17]]);
                $k = self::r(1, $d <= 9 ? 3 : 1);
                return self::w('A box is ' . ($a * $k) . ' by ' . ($b * $k) . ' by ' . ($c * $k) . '. How long is the diagonal from one corner to the opposite corner, through the inside of the box?', $d * $k);
            case 2:
                $e = 2 * self::r(1, 10);
                return self::w("A cube has edges of length $e. A plane cuts through the three corners that are next to one corner of the cube, making a triangular slice. The area of the slice is k√3. What is k?", intdiv($e * $e, 2));
            case 3:
                $a = self::r(2, 7);
                $b = self::r(2, 7);
                $c = self::r(2, 7);
                return self::w('Three faces of a box that meet at one corner have areas ' . ($a * $b) . ', ' . ($b * $c) . ' and ' . ($a * $c) . '. What is the volume of the box?', $a * $b * $c);
            case 4:
                [$p, $q, $h] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [6, 8, 10], [7, 24, 25]]);
                if ($p % 2 === 1 && $q % 2 === 1) {
                    return self::gen_space_geometry();
                }
                [$diameter, $height] = $p % 2 === 0 ? [$p, $q] : [$q, $p];
                return self::w('A can is a cylinder of radius ' . intdiv($diameter, 2) . " and height $height. What is the length of the longest straight rod that fits inside it?", $h);
            default:
                $e = 2 * self::r(1, 12);
                return self::w("A cube with edges of length $e fits exactly inside a sphere, with all eight corners on the sphere. The radius of the sphere is k√3. What is k?", intdiv($e, 2));
        }
    }

    private static function gen_diophantine(): array {
        do {
            $a = self::r(2, 9);
            $b = self::r(3, 11);
        } while ($a >= $b || self::gcd($a, $b) !== 1);
        switch (self::r(1, 4)) {
            case 1:
                $c = $a * $b * self::r(1, 4) + $a * self::r(1, 4) + $b * self::r(1, 4);
                $count = 0;
                for ($x = 1; $a * $x < $c; $x++) {
                    $count += (int)(($c - $a * $x) % $b === 0);
                }
                return self::w("How many pairs of positive whole numbers (x, y) satisfy {$a}x + {$b}y = $c?", $count);
            case 2:
                return self::w("Stamps come in only two values, $a cents and $b cents. What is the largest number of cents that cannot be made exactly with these stamps?", $a * $b - $a - $b);
            case 3:
                $c = self::r(20, 100);
                $count = 0;
                for ($x = 0; $a * $x <= $c; $x++) {
                    $count += (int)(($c - $a * $x) % $b === 0);
                }
                if ($count === 0) {
                    return self::gen_diophantine();
                }
                return self::w("In how many ways can exactly $c cents be made using only $a-cent and $b-cent coins? (Using none of one kind is allowed.)", $count);
            default:
                $c = $a * self::r(3, 12) + $b * self::r(1, 6);
                $best = 0;
                for ($x = 1; $a * $x < $c; $x++) {
                    if (($c - $a * $x) % $b === 0) {
                        $best = $x;
                    }
                }
                return self::w("x and y are positive whole numbers with {$a}x + {$b}y = $c. What is the largest that x can be?", $best);
        }
    }

    private static function gen_crt(): array {
        do {
            $m = self::pick([3, 4, 5, 7, 8, 9, 11]);
            $n = self::pick([3, 4, 5, 7, 8, 9, 11]);
        } while ($m >= $n || self::gcd($m, $n) !== 1);
        $a = self::r(1, $m - 1);
        do {
            $b = self::r(1, $n - 1);
        } while ($b === $a);
        $fits = static fn(int $x): bool => $x % $m === $a && $x % $n === $b;
        for ($first = 1; !$fits($first); $first++);
        switch (self::r(1, 4)) {
            case 1:
                return self::w("What is the smallest positive whole number that leaves a remainder of $a when divided by $m and a remainder of $b when divided by $n?", $first);
            case 2:
                $top = self::pick([200, 300, 500, 1000]);
                $count = 0;
                for ($x = 1; $x <= $top; $x++) {
                    $count += (int)$fits($x);
                }
                return self::w('How many whole numbers from 1 to ' . number_format($top) . " leave a remainder of $a when divided by $m and a remainder of $b when divided by $n?", $count);
            case 3:
                $top = self::pick([100, 200, 300]);
                for ($last = $top - 1; !$fits($last); $last--);
                return self::w("A basket holds fewer than $top eggs. Counted out in groups of $m there are $a left over, and in groups of $n there are $b left over. What is the largest number of eggs that could be in the basket?", $last);
            default:
                $c = self::r(1, 4);
                for ($x = 1; !($x % 3 === $c % 3 && $x % 5 === $c && $x % 7 === ($c + 1) % 7); $x++);
                return self::w('What is the smallest positive whole number that leaves a remainder of ' . ($c % 3) . ' when divided by 3, ' . $c . ' when divided by 5, and ' . (($c + 1) % 7) . ' when divided by 7?', $x);
        }
    }

    private static function gen_stars_bars(): array {
        $n = self::r(5, 14);
        $k = self::r(3, 4);
        switch (self::r(1, 5)) {
            case 1:
                return self::w("In how many ways can $n identical candies be shared among $k children, if a child may get none?", self::choose($n + $k - 1, $k - 1));
            case 2:
                return self::w("In how many ways can $n identical candies be shared among $k children, if every child must get at least one?", self::choose($n - 1, $k - 1));
            case 3:
                return self::r(1, 2) === 1
                    ? self::w("How many ways are there to choose whole numbers x, y and z, each 0 or more, with x + y + z = $n? (The order matters: x = 1, y = 2 is different from x = 2, y = 1.)", self::choose($n + 2, 2))
                    : self::w("How many ways are there to choose positive whole numbers x, y and z with x + y + z = $n? (The order matters: x = 1, y = 2 is different from x = 2, y = 1.)", self::choose($n - 1, 2));
            case 4:
                $kinds = self::r(3, 5);
                $dozen = self::r(4, 8);
                return self::w("A bakery sells $kinds kinds of donut. In how many ways can a box of $dozen donuts be chosen? (Only how many of each kind matters.)", self::choose($dozen + $kinds - 1, $kinds - 1));
            default:
                $n = self::r(8, 16);
                return self::w("In how many ways can $n identical stickers be shared among 3 children, if every child must get at least 2?", self::choose($n - 6 + 2, 2));
        }
    }

    private static function gen_three_sets(): array {
        [$a, $b, $c] = self::pick([[2, 3, 5], [2, 3, 7], [3, 4, 5], [2, 5, 7], [3, 5, 7], [2, 3, 11]]);
        $top = self::pick([100, 200, 300, 500, 1000]);
        switch (self::r(1, 4)) {
            case 1:
                $count = 0;
                for ($n = 1; $n <= $top; $n++) {
                    $count += (int)($n % $a === 0 || $n % $b === 0 || $n % $c === 0);
                }
                return self::w('How many whole numbers from 1 to ' . number_format($top) . " are divisible by at least one of $a, $b and $c?", $count);
            case 2:
                $count = 0;
                for ($n = 1; $n <= $top; $n++) {
                    $count += (int)((int)($n % $a === 0) + (int)($n % $b === 0) + (int)($n % $c === 0) === 1);
                }
                return self::w('How many whole numbers from 1 to ' . number_format($top) . " are divisible by exactly one of $a, $b and $c?", $count);
            case 3:
                $count = 0;
                for ($n = 1; $n <= $top; $n++) {
                    $count += (int)($n % $a !== 0 && $n % $b !== 0 && $n % $c !== 0);
                }
                return self::w('How many whole numbers from 1 to ' . number_format($top) . " are divisible by none of $a, $b and $c?", $count);
            default:
                $all = self::r(1, 5);
                [$ab, $bc, $ac] = [$all + self::r(1, 6), $all + self::r(1, 6), $all + self::r(1, 6)];
                [$x, $y, $z] = [$ab + $ac - $all + self::r(2, 10), $ab + $bc - $all + self::r(2, 10), $bc + $ac - $all + self::r(2, 10)];
                $union = $x + $y + $z - $ab - $bc - $ac + $all;
                $none = self::r(1, 9);
                return self::w("In a school of " . ($union + $none) . " students, $x play soccer, $y play tennis and $z swim. $ab play both soccer and tennis, $bc play tennis and swim, $ac play soccer and swim, and $all do all three. How many students do none of the three?", $none);
        }
    }

    private static function gen_recursion(): array {
        $n = self::r(6, 13);
        $fib = [1, 1];
        for ($i = 2; $i <= 20; $i++) {
            $fib[$i] = $fib[$i - 1] + $fib[$i - 2];          // fib[n] = ways to climb n steps taking 1 or 2
        }
        switch (self::r(1, 5)) {
            case 1:
                return self::w("A staircase has $n steps. Going up, you take 1 or 2 steps at a time. In how many different ways can you climb it?", $fib[$n]);
            case 2:
                return self::w("A 2-by-$n rectangle is to be covered with 1-by-2 dominoes, with no gaps or overlaps. In how many ways can it be done?", $fib[$n]);
            case 3:
                return self::w("How many strings of $n letters, each A or B, have no two Bs next to each other?", $fib[$n + 1]);
            case 4:
                $m = self::r(5, 10);
                $t = [1, 1, 2];
                for ($i = 3; $i <= $m; $i++) {
                    $t[$i] = $t[$i - 1] + $t[$i - 2] + $t[$i - 3];
                }
                return self::w("A staircase has $m steps. Going up, you take 1, 2 or 3 steps at a time. In how many different ways can you climb it?", $t[$m]);
            default:
                $a = self::r(1, 5);
                $b = self::r(1, 5);
                $k = self::r(7, 10);
                $seq = [1 => $a, 2 => $b];
                for ($i = 3; $i <= $k; $i++) {
                    $seq[$i] = $seq[$i - 1] + $seq[$i - 2];
                }
                return self::w("A sequence starts $a, $b, and after that every term is the sum of the two terms before it. What is the " . self::ord($k) . ' term?', $seq[$k]);
        }
    }

    private static function gen_geometric_probability(): array {
        switch (self::r(1, 5)) {
            case 1:
                $length = self::r(6, 20);
                $d = self::r(1, intdiv($length, 2) - 1);
                return self::f("A point is chosen at random on a segment of length $length. What is the probability that it is within $d of the midpoint of the segment? (Give a fraction.)", 2 * $d, $length);
            case 2:
                $n = self::r(4, 12);
                $c = self::r(2, $n);
                return self::f("Two numbers x and y are each chosen at random between 0 and $n. What is the probability that x + y is less than $c? (Give a fraction.)", $c * $c, 2 * $n * $n);
            case 3:
                $w = self::r(6, 15);
                $h = self::r(4, 10);
                $a = self::r(2, $w - 2);
                $b = self::r(1, $h - 2);
                return self::f("A dart lands at a random point of a board that is $w by $h. A $a by $b rectangle is painted on the board. What is the probability that the dart misses the painted rectangle? (Give a fraction.)", $w * $h - $a * $b, $w * $h);
            case 4:
                $n = self::r(4, 12);
                $d = self::r(1, $n - 1);
                return self::f("Two numbers are each chosen at random between 0 and $n. What is the probability that they are less than $d apart? (Give a fraction.)", $n * $n - ($n - $d) ** 2, $n * $n);
            default:
                $root = self::r(2, 9);
                $top = $root + self::r(1, 9);
                return self::f("A number x is chosen at random between 0 and $top. What is the probability that x² is less than " . ($root * $root) . '? (Give a fraction.)', $root, $top);
        }
    }
}
