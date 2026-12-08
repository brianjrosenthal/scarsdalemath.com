<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';

/**
 * Algebra: the levels, and the problems made for them.
 *
 * Algebra is a game like the Lightning Skills Game: one level per skill,
 * played in the order of SKILLS, a round of ten timed problems each. It runs
 * on the lightning engine: LightningManagement deals and times the rounds and
 * files them in lightning_rounds under the skill's key, so every key here
 * starts with PREFIX and is never a key of LightningSkills. An algebra round
 * is always one skill; there is no practice page that mixes them.
 *
 * TO ADD A LEVEL: add an entry to SKILLS (with its 'unit', one of UNITS), a
 * private static method gen_{key without the prefix}() and an AlgebraLessons
 * entry. Never rename or reuse a key: recorded times are filed under it.
 *
 * A problem is an array, like a lightning one:
 *   ['skill', 'type' => 'number', 'prompt', 'answer' => '-5', 'input' => 'text', 'typed' => '-5']
 *   ['skill', 'type' => 'value',  'prompt', 'answer' => '3732', 'input' => 'sqrt', 'typed' => '2+sqrt(3)']
 * 'number' is a whole number (it may be negative) read by LightningSkills::normalizeNumber().
 * 'value' is anything that works out to the right number, a fraction or an
 * expression with a square root, read by LightningSkills::normalizeValue().
 * 'typed' is one way of typing the right answer (never sent to the browser).
 * A prompt may have more than one line.
 */
final class AlgebraSkills {

    /** Every algebra key starts with this, which no lightning skill does. */
    public const PREFIX = 'alg_';

    /** The units, in order. Every skill names one as its 'unit'. */
    public const UNITS = [
        'expressions' => 'Expressions',
        'one_step' => 'One-step equations',
        'two_step' => 'Two-step equations',
        'negatives' => 'Negative numbers',
        'harder' => 'Harder equations',
        'rules' => 'Rules and lines',
        'exponents' => 'Exponents',
        'systems' => 'Two unknowns',
        'quad_factor' => 'Quadratics: multiplying and factoring',
        'grouping' => 'Factoring by grouping',
        'solving' => 'Quadratics: solving',
        'formula' => 'The quadratic formula',
    ];

    /**
     * key => what it is, in the order the levels are played (a unit's skills together, units in the order of UNITS).
     * 'trick' is the one thing to know, shown on the level's page.
     * @var array<string,array{unit:string,title:string,trick:string}>
     */
    public const SKILLS = [
        // ---- Expressions ----
        'alg_plug_in' => ['unit' => 'expressions', 'title' => 'Plug in',
            'trick' => 'A letter stands for a number. Put the number where the letter is, then do the sum.'],
        'alg_coefficient' => ['unit' => 'expressions', 'title' => '3x means 3 times x',
            'trick' => 'A number written right next to a letter means multiply: 3x is 3 times x.'],
        'alg_two_step_plug' => ['unit' => 'expressions', 'title' => 'Two-step plug in',
            'trick' => 'Multiply first, then add or subtract.'],
        'alg_square_plug' => ['unit' => 'expressions', 'title' => 'Plug in with squares',
            'trick' => 'x² means x times x. Square first, then do the rest.'],
        'alg_like_terms' => ['unit' => 'expressions', 'title' => 'Combine like terms',
            'trick' => '3 of something plus 4 of the same thing is 7 of it: 3x + 4x = 7x. A plain x is 1x.'],

        // ---- One-step equations ----
        'alg_undo_add' => ['unit' => 'one_step', 'title' => 'Undo adding',
            'trick' => 'To undo adding, subtract. Take the same number away from both sides.'],
        'alg_undo_subtract' => ['unit' => 'one_step', 'title' => 'Undo subtracting',
            'trick' => 'To undo subtracting, add. Add the same number to both sides.'],
        'alg_undo_multiply' => ['unit' => 'one_step', 'title' => 'Undo multiplying',
            'trick' => 'To undo multiplying, divide. Divide both sides by the number in front of x.'],
        'alg_undo_divide' => ['unit' => 'one_step', 'title' => 'Undo dividing',
            'trick' => 'x/3 means x divided by 3. To undo dividing, multiply both sides.'],
        'alg_one_step_mix' => ['unit' => 'one_step', 'title' => 'One-step mix',
            'trick' => 'Look at what is being done to x, and do the opposite to both sides.'],

        // ---- Two-step equations ----
        'alg_times_plus' => ['unit' => 'two_step', 'title' => 'Times, then plus',
            'trick' => 'Undo in reverse order: first take away what was added, then divide.'],
        'alg_times_minus' => ['unit' => 'two_step', 'title' => 'Times, then minus',
            'trick' => 'Undo in reverse order: first add back what was subtracted, then divide.'],
        'alg_divide_plus' => ['unit' => 'two_step', 'title' => 'Divide, then plus or minus',
            'trick' => 'Undo the adding or subtracting first, then multiply to undo the dividing.'],
        'alg_brackets' => ['unit' => 'two_step', 'title' => 'Brackets',
            'trick' => 'Divide both sides by the number outside the brackets first. Then it is a one-step equation.'],
        'alg_think_number' => ['unit' => 'two_step', 'title' => 'Think of a number',
            'trick' => 'Work backwards from the end: undo the last thing that was done first.'],

        // ---- Negative numbers ----
        'alg_below_zero' => ['unit' => 'negatives', 'title' => 'Below zero',
            'trick' => 'Taking away more than you have goes below zero. Find the difference and put a minus sign in front.'],
        'alg_add_negatives' => ['unit' => 'negatives', 'title' => 'Adding and subtracting negatives',
            'trick' => 'Adding a negative is subtracting. Subtracting a negative is adding.'],
        'alg_multiply_negatives' => ['unit' => 'negatives', 'title' => 'Multiplying and dividing negatives',
            'trick' => 'Different signs give a negative. The same signs give a positive.'],
        'alg_negative_answers' => ['unit' => 'negatives', 'title' => 'Equations with negative answers',
            'trick' => 'Solve it the same way as before. The answer is allowed to be below zero.'],

        // ---- Harder equations ----
        'alg_distribute' => ['unit' => 'harder', 'title' => 'Distribute',
            'trick' => 'The number outside multiplies everything inside the brackets.'],
        'alg_combine_solve' => ['unit' => 'harder', 'title' => 'Combine, then solve',
            'trick' => 'Add up the x\'s first. Then it is an equation you already know.'],
        'alg_both_sides' => ['unit' => 'harder', 'title' => 'x on both sides',
            'trick' => 'Take the smaller number of x\'s away from both sides, so x is left on one side only.'],
        'alg_both_sides_two' => ['unit' => 'harder', 'title' => 'x on both sides, two steps',
            'trick' => 'Get the x\'s on one side and the plain numbers on the other, then divide.'],

        // ---- Rules and lines ----
        'alg_machine' => ['unit' => 'rules', 'title' => 'Function machine',
            'trick' => 'The rule says what to do with x to get y. Put x in and work it out.'],
        'alg_table' => ['unit' => 'rules', 'title' => 'Continue the table',
            'trick' => 'See how much the output goes up each time. That is what x is multiplied by.'],
        'alg_machine_back' => ['unit' => 'rules', 'title' => 'Machine backwards',
            'trick' => 'You know y and want x: put y in and solve the equation.'],
        'alg_slope' => ['unit' => 'rules', 'title' => 'Slope',
            'trick' => 'Slope is how far up divided by how far across: the change in y over the change in x.'],
        'alg_inequality' => ['unit' => 'rules', 'title' => 'Inequalities',
            'trick' => 'Solve it like an equation to find the edge. Then decide which whole number is just on the right side of it.'],

        // ---- Exponents ----
        'alg_powers' => ['unit' => 'exponents', 'title' => 'Powers',
            'trick' => 'The little number says how many times to multiply the big number by itself: 2⁵ is 2 × 2 × 2 × 2 × 2.'],
        'alg_zero_one' => ['unit' => 'exponents', 'title' => 'Zero and one',
            'trick' => 'Anything to the power 1 is itself. Anything (except 0) to the power 0 is 1.'],
        'alg_multiply_powers' => ['unit' => 'exponents', 'title' => 'Multiply powers',
            'trick' => 'When you multiply powers of the same thing, add the exponents. A plain x is x¹.'],
        'alg_divide_powers' => ['unit' => 'exponents', 'title' => 'Divide powers',
            'trick' => 'When you divide powers of the same thing, subtract the exponents.'],
        'alg_power_power' => ['unit' => 'exponents', 'title' => 'Power of a power',
            'trick' => 'For a power of a power, multiply the exponents.'],
        'alg_negative_exponents' => ['unit' => 'exponents', 'title' => 'Negative exponents',
            'trick' => 'A negative exponent means one over: 2⁻³ is 1 over 2³.'],
        'alg_find_exponent' => ['unit' => 'exponents', 'title' => 'Find the exponent',
            'trick' => 'Keep multiplying by the base and count how many it takes to reach the number.'],

        // ---- Two unknowns ----
        'alg_sum_difference' => ['unit' => 'systems', 'title' => 'Sum and difference',
            'trick' => 'Add the two equations: the y\'s cancel and you get 2x. Subtract them and you get 2y.'],
        'alg_substitution' => ['unit' => 'systems', 'title' => 'Substitution',
            'trick' => 'One equation says what y is. Put that in place of y in the other equation.'],
        'alg_substitution_two' => ['unit' => 'systems', 'title' => 'Substitution, two steps',
            'trick' => 'Replace y with what it equals, combine the x\'s, and solve. Then go back for y.'],
        'alg_elimination_add' => ['unit' => 'systems', 'title' => 'Elimination by adding',
            'trick' => 'When one equation has + y and the other − y, add the equations and y disappears.'],
        'alg_elimination_subtract' => ['unit' => 'systems', 'title' => 'Elimination by subtracting',
            'trick' => 'When both equations have the same + y, subtract one from the other and y disappears.'],
        'alg_two_numbers' => ['unit' => 'systems', 'title' => 'Two-number riddles',
            'trick' => 'Call the numbers x and y, write the two facts as equations, and solve.'],

        // ---- Quadratics: multiplying and factoring ----
        'alg_square_equations' => ['unit' => 'quad_factor', 'title' => 'Square equations',
            'trick' => 'To undo squaring, take the square root.'],
        'alg_foil' => ['unit' => 'quad_factor', 'title' => 'Multiply two brackets',
            'trick' => '(x + a)(x + b) = x² + (a + b)x + ab: add for the middle, multiply for the end.'],
        'alg_square_bracket' => ['unit' => 'quad_factor', 'title' => 'Square a bracket',
            'trick' => '(x + a)² = x² + 2ax + a²: double for the middle, square for the end.'],
        'alg_diff_squares_expand' => ['unit' => 'quad_factor', 'title' => 'Difference of squares',
            'trick' => '(x + a)(x − a) = x² − a². The middle terms cancel.'],
        'alg_factor' => ['unit' => 'quad_factor', 'title' => 'Factor',
            'trick' => 'Find two numbers that multiply to the last number and add to the middle one.'],
        'alg_factor_signs' => ['unit' => 'quad_factor', 'title' => 'Factor with minus signs',
            'trick' => 'Still two numbers that multiply to the last and add to the middle. A negative last number means one of each sign.'],
        'alg_factor_diff_squares' => ['unit' => 'quad_factor', 'title' => 'Factor a difference of squares',
            'trick' => 'A square minus a square factors as (sum)(difference): x² − a² = (x + a)(x − a).'],

        // ---- Factoring by grouping ----
        'alg_common_factor' => ['unit' => 'grouping', 'title' => 'Common factor',
            'trick' => 'Find the biggest number that divides every term, and pull it out in front.'],
        'alg_factor_x' => ['unit' => 'grouping', 'title' => 'Factor out x',
            'trick' => 'When every term has an x, pull an x out in front.'],
        'alg_group_four' => ['unit' => 'grouping', 'title' => 'Group four terms',
            'trick' => 'Split the four terms into two pairs, factor each pair, and the same bracket appears twice.'],
        'alg_group_two_letters' => ['unit' => 'grouping', 'title' => 'Group with two letters',
            'trick' => 'Pair the terms, factor each pair, then pull out the bracket they share.'],
        'alg_split_middle' => ['unit' => 'grouping', 'title' => 'Split the middle term',
            'trick' => 'To factor ax² + bx + c, look for two numbers that multiply to a × c and add to b.'],
        'alg_factor_leading' => ['unit' => 'grouping', 'title' => 'Factor when x² has a number',
            'trick' => 'Split the middle term with the two numbers that multiply to a × c and add to b, then group.'],
        'alg_factor_harder' => ['unit' => 'grouping', 'title' => 'Harder factoring',
            'trick' => 'The first terms multiply to the x² term and the last terms multiply to the plain number. Check the middle.'],

        // ---- Quadratics: solving ----
        'alg_zero_product' => ['unit' => 'solving', 'title' => 'Zero product',
            'trick' => 'If two things multiply to 0, one of them is 0. Set each bracket equal to 0.'],
        'alg_solve_factoring' => ['unit' => 'solving', 'title' => 'Solve by factoring',
            'trick' => 'Factor it, then set each bracket equal to 0.'],
        'alg_solve_negative' => ['unit' => 'solving', 'title' => 'Solve with negative solutions',
            'trick' => 'Factor, then set each bracket to 0. (x + 3) = 0 gives x = −3.'],
        'alg_no_constant' => ['unit' => 'solving', 'title' => 'No constant term',
            'trick' => 'Pull out x. One solution is 0 and the other comes from the bracket.'],
        'alg_sum_product' => ['unit' => 'solving', 'title' => 'Sum and product of solutions',
            'trick' => 'For x² + bx + c = 0 the solutions add up to −b and multiply to c.'],
        'alg_complete_square' => ['unit' => 'solving', 'title' => 'Complete the square',
            'trick' => 'Halve the number in front of x, then square it.'],

        // ---- The quadratic formula ----
        'alg_abc' => ['unit' => 'formula', 'title' => 'Name a, b and c',
            'trick' => 'In ax² + bx + c = 0, a is the number with x², b the number with x, and c the plain number. Signs come along.'],
        'alg_discriminant' => ['unit' => 'formula', 'title' => 'The discriminant',
            'trick' => 'The discriminant is b² − 4ac, the part under the square root in the formula.'],
        'alg_how_many' => ['unit' => 'formula', 'title' => 'How many solutions',
            'trick' => 'Work out b² − 4ac. Positive: two solutions. Zero: one. Negative: none.'],
        'alg_simplify_roots' => ['unit' => 'formula', 'title' => 'Simplify square roots',
            'trick' => 'Find a square number that divides what is inside, and bring its square root out in front.'],
        'alg_formula_whole' => ['unit' => 'formula', 'title' => 'Formula, whole answers',
            'trick' => 'x = (−b ± √(b² − 4ac)) / 2a. Use + for one solution and − for the other.'],
        'alg_formula_fractions' => ['unit' => 'formula', 'title' => 'Formula, fraction answers',
            'trick' => 'x = (−b ± √(b² − 4ac)) / 2a. When 2a does not divide the top, the answer is a fraction.'],
        'alg_formula_roots' => ['unit' => 'formula', 'title' => 'Formula, square-root answers',
            'trick' => 'x = (−b ± √(b² − 4ac)) / 2a. When the discriminant is not a square, the root stays in the answer. Type it as sqrt(3).'],
        'alg_formula_full' => ['unit' => 'formula', 'title' => 'Formula, the full thing',
            'trick' => 'x = (−b ± √(b² − 4ac)) / 2a. Type the answer like (-3+sqrt(5))/2.'],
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

    /**
     * The algebra level a request asked to play: the key, when $raw (an array
     * or 'a,b') names exactly one algebra skill and nothing else that is
     * real; else null.
     * @param array|string|null $raw
     */
    public static function only($raw): ?string {
        $asked = is_array($raw) ? $raw : explode(',', (string)$raw);
        $keys = [];
        foreach ($asked as $key) {
            $key = is_string($key) ? trim($key) : '';
            if (self::isSkill($key)) {
                $keys[$key] = true;
            } elseif (LightningSkills::isSkill($key)) {
                return null;
            }
        }
        return count($keys) === 1 ? (string)array_key_first($keys) : null;
    }

    /** The levels in order: level 1 is $levels[0]. @return string[] skill keys */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    /** Which level a skill is, from 1; 0 if it is not one. */
    public static function levelOf(string $skill): int {
        $at = array_search($skill, self::levels(), true);
        return $at === false ? 0 : $at + 1;
    }

    /** The levels under their units: unit key => [level number => skill key]. */
    public static function byUnit(): array {
        $units = array_fill_keys(array_keys(self::UNITS), []);
        foreach (self::levels() as $i => $key) {
            $units[self::SKILLS[$key]['unit']][$i + 1] = $key;
        }
        return array_filter($units);
    }

    /** A unit's place in the list, from 1. */
    public static function unitNumber(string $unit): int {
        return (int)array_search($unit, array_keys(self::UNITS), true) + 1;
    }

    // ---- making problems --------------------------------------------------------

    /** One new problem for a skill. */
    public static function problem(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no algebra level called ' . $skill . '.');
        }
        $problem = self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
        $problem['skill'] = $skill;
        return $problem;
    }

    /** The ten problems of a round of one skill, no two the same where the skill has enough different ones. */
    public static function dealRound(string $skill): array {
        return self::problems($skill, LightningSkills::ROUND_LENGTH);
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

    /** −4 in brackets, 4 as it is: for the second number of a sum. */
    private static function b(int $v): string {
        return $v < 0 ? '(' . self::n($v) . ')' : (string)$v;
    }

    /** An exponent written small: 12 -> "¹²", -3 -> "⁻³". */
    public static function sup(int $e): string {
        return ($e < 0 ? '⁻' : '') . strtr((string)abs($e), ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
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

    /** "3x + 4", "x − 2", "5x". */
    private static function lin(int $a, int $b, string $v = 'x'): string {
        return self::poly([[$a, $v], [$b, '']]);
    }

    /** A whole-number problem. */
    private static function num(string $prompt, int $answer): array {
        return ['type' => 'number', 'prompt' => $prompt, 'answer' => (string)$answer, 'input' => 'text', 'typed' => (string)$answer];
    }

    /** A problem whose answer is any way of writing a value: $typed is one way ('1/2', '2+sqrt(3)'). */
    private static function val(string $prompt, string $typed, string $input): array {
        return ['type' => 'value', 'prompt' => $prompt, 'answer' => LightningSkills::normalizeValue($typed), 'input' => $input, 'typed' => $typed];
    }

    /** "Larger solution?" or "Smaller solution?", with the one of $r and $s it asks for. @return array{0:string,1:int} */
    private static function whichSolution(int $r, int $s): array {
        return self::r(1, 3) === 1 ? ['Smaller solution?', min($r, $s)] : ['Larger solution?', max($r, $s)];
    }

    /** Two different whole numbers from $min to $max, neither 0. @return array{0:int,1:int} */
    private static function twoRoots(int $min, int $max): array {
        do {
            $r = self::nonZero($min, $max);
            $s = self::nonZero($min, $max);
        } while ($r === $s);
        return [$r, $s];
    }

    // ---- Expressions ------------------------------------------------------------

    private static function gen_plug_in(): array {
        $x = self::r(2, 12);
        $a = self::r(2, 12);
        switch (self::r(1, 3)) {
            case 1:
                return self::num("If x = $x,\nx + $a = ?", $x + $a);
            case 2:
                return self::num("If x = $x,\n$a + x = ?", $x + $a);
            default:
                return $x >= $a ? self::num("If x = $x,\nx − $a = ?", $x - $a) : self::num("If x = $x,\n$a − x = ?", $a - $x);
        }
    }

    private static function gen_coefficient(): array {
        $x = self::r(2, 12);
        $c = self::r(2, 9);
        return self::num("If x = $x,\n{$c}x = ?", $c * $x);
    }

    private static function gen_two_step_plug(): array {
        $x = self::r(2, 9);
        $c = self::r(2, 6);
        $a = self::r(1, 9);
        return self::r(1, 2) === 1 || $c * $x <= $a
            ? self::num("If x = $x,\n{$c}x + $a = ?", $c * $x + $a)
            : self::num("If x = $x,\n{$c}x − $a = ?", $c * $x - $a);
    }

    private static function gen_square_plug(): array {
        $x = self::r(2, 10);
        $a = self::r(1, 9);
        switch (self::r(1, 4)) {
            case 1:
                $c = self::r(2, 3);
                return self::num("If x = $x,\n{$c}x² = ?", $c * $x * $x);
            case 2:
                return self::num("If x = $x,\nx² − " . min($a, $x * $x - 1) . ' = ?', $x * $x - min($a, $x * $x - 1));
            default:
                return self::num("If x = $x,\nx² + $a = ?", $x * $x + $a);
        }
    }

    private static function gen_like_terms(): array {
        $a = self::r(1, 9);
        $b = self::r(1, 9);
        if (self::r(1, 3) === 1 && abs($a - $b) >= 2) {
            return self::num(self::poly([[max($a, $b), 'x'], [-min($a, $b), 'x']]) . ' = ?x', abs($a - $b));
        }
        return self::num(self::poly([[$a, 'x'], [$b, 'x']]) . ' = ?x', $a + $b);
    }

    // ---- One-step equations -----------------------------------------------------

    private static function gen_undo_add(): array {
        $x = self::r(1, 20);
        $a = self::r(2, 20);
        return self::num((self::r(1, 3) === 1 ? "$a + x" : "x + $a") . ' = ' . ($x + $a) . "\nx = ?", $x);
    }

    private static function gen_undo_subtract(): array {
        $a = self::r(2, 15);
        $b = self::r(1, 15);
        return self::r(1, 4) === 1
            ? self::num(($a + $b) . " − x = $b\nx = ?", $a)
            : self::num("x − $a = $b\nx = ?", $a + $b);
    }

    private static function gen_undo_multiply(): array {
        $c = self::r(2, 12);
        $x = self::r(2, 12);
        return self::num("{$c}x = " . ($c * $x) . "\nx = ?", $x);
    }

    private static function gen_undo_divide(): array {
        $d = self::r(2, 10);
        $q = self::r(2, 12);
        return self::num("x/$d = $q\nx = ?", $d * $q);
    }

    private static function gen_one_step_mix(): array {
        return self::{'gen_' . self::pick(['undo_add', 'undo_subtract', 'undo_multiply', 'undo_divide'])}();
    }

    // ---- Two-step equations -----------------------------------------------------

    private static function gen_times_plus(): array {
        $c = self::r(2, 9);
        $x = self::r(1, 10);
        $a = self::r(1, 12);
        return self::num("{$c}x + $a = " . ($c * $x + $a) . "\nx = ?", $x);
    }

    private static function gen_times_minus(): array {
        $c = self::r(2, 9);
        $x = self::r(2, 10);
        $a = self::r(1, min(12, $c * $x - 1));
        return self::num("{$c}x − $a = " . ($c * $x - $a) . "\nx = ?", $x);
    }

    private static function gen_divide_plus(): array {
        $d = self::r(2, 6);
        $q = self::r(2, 9);
        $a = self::r(1, 9);
        return self::r(1, 3) === 1 && $q > $a
            ? self::num("x/$d − $a = " . ($q - $a) . "\nx = ?", $d * $q)
            : self::num("x/$d + $a = " . ($q + $a) . "\nx = ?", $d * $q);
    }

    private static function gen_brackets(): array {
        $c = self::r(2, 6);
        $x = self::r(1, 9);
        $a = self::r(1, 9);
        return self::r(1, 3) === 1 && $x > $a
            ? self::num("$c(x − $a) = " . ($c * ($x - $a)) . "\nx = ?", $x)
            : self::num("$c(x + $a) = " . ($c * ($x + $a)) . "\nx = ?", $x);
    }

    private static function gen_think_number(): array {
        $x = self::r(2, 12);
        $a = self::r(1, 9);
        $c = self::r(2, 5);
        $times = $c === 2 ? 'double a number' : ($c === 3 ? 'triple a number' : "multiply a number by $c");
        switch (self::r(1, 4)) {
            case 1:
                $story = "I $times and add $a. I get " . ($c * $x + $a) . '.';
                break;
            case 2:
                $a = min($a, $c * $x - 1);
                $story = "I $times and subtract $a. I get " . ($c * $x - $a) . '.';
                break;
            case 3:
                $story = "I add $a to a number, then double it. I get " . (2 * ($x + $a)) . '.';
                break;
            default:
                $x *= 2;
                $story = "I halve a number and add $a. I get " . (intdiv($x, 2) + $a) . '.';
        }
        return self::num($story . "\nWhat is the number?", $x);
    }

    // ---- Negative numbers -------------------------------------------------------

    private static function gen_below_zero(): array {
        $a = self::r(1, 12);
        $b = $a + self::r(1, 12);
        return self::num("$a − $b", $a - $b);
    }

    private static function gen_add_negatives(): array {
        $a = self::r(1, 12);
        $b = self::r(1, 12);
        switch (self::r(1, 6)) {
            case 1:
                return self::num("−$a + $b", $b - $a);
            case 2:
                return self::num("$a − (−$b)", $a + $b);
            case 3:
                return self::num("−$a − $b", -$a - $b);
            case 4:
                return self::num("$a + (−$b)", $a - $b);
            case 5:
                return self::num("−$a + (−$b)", -$a - $b);
            default:
                return self::num("−$a − (−$b)", $b - $a);
        }
    }

    private static function gen_multiply_negatives(): array {
        $a = self::r(2, 9);
        $b = self::r(2, 9);
        $p = $a * $b;
        switch (self::r(1, 6)) {
            case 1:
                return self::num("−$a × $b", -$p);
            case 2:
                return self::num("$a × (−$b)", -$p);
            case 3:
                return self::num("−$a × (−$b)", $p);
            case 4:
                return self::num("−$p ÷ $b", -$a);
            case 5:
                return self::num("$p ÷ (−$b)", -$a);
            default:
                return self::num("−$p ÷ (−$b)", $a);
        }
    }

    private static function gen_negative_answers(): array {
        $x = -self::r(1, 9);
        $a = self::r(1, 12);
        $c = self::r(2, 6);
        switch (self::r(1, 4)) {
            case 1:
                return self::num("x + $a = " . self::n($x + $a) . "\nx = ?", $x);
            case 2:
                return self::num("{$c}x = " . self::n($c * $x) . "\nx = ?", $x);
            case 3:
                return self::num("x − $a = " . self::n($x - $a) . "\nx = ?", $x);
            default:
                return self::num("{$c}x + $a = " . self::n($c * $x + $a) . "\nx = ?", $x);
        }
    }

    // ---- Harder equations -------------------------------------------------------

    private static function gen_distribute(): array {
        $c = self::r(2, 9);
        $a = self::r(1, 9);
        switch (self::r(1, 3)) {
            case 1:
                return self::num("$c(x + $a) = {$c}x + ?", $c * $a);
            case 2:
                return self::num("$c(x − $a) = {$c}x − ?", $c * $a);
            default:
                $b = self::r(2, 5);
                return self::num("$c({$b}x + $a) = ?x + " . ($c * $a), $c * $b);
        }
    }

    private static function gen_combine_solve(): array {
        $a = self::r(1, 6);
        $b = self::r(1, 6);
        $x = self::r(1, 10);
        switch (self::r(1, 4)) {
            case 1:
                if ($a !== $b) {
                    return self::num(self::poly([[max($a, $b), 'x'], [-min($a, $b), 'x']]) . ' = ' . (abs($a - $b) * $x) . "\nx = ?", $x);
                }
                // no break: the same number of x's on both would leave nothing to solve
            case 2:
                $k = self::r(1, 9);
                return self::num(self::poly([[$a, 'x'], [$k, ''], [$b, 'x']]) . ' = ' . (($a + $b) * $x + $k) . "\nx = ?", $x);
            default:
                return self::num(self::poly([[$a, 'x'], [$b, 'x']]) . ' = ' . (($a + $b) * $x) . "\nx = ?", $x);
        }
    }

    private static function gen_both_sides(): array {
        $b = self::r(1, 6);
        $d = self::r(1, 6);
        $x = self::r(1, 10);
        $a = $b + $d;
        return self::r(1, 4) === 1
            ? self::num(self::lin($b, 0) . ' = ' . self::lin($a, -$d * $x) . "\nx = ?", $x)
            : self::num(self::lin($a, 0) . ' = ' . self::lin($b, $d * $x) . "\nx = ?", $x);
    }

    private static function gen_both_sides_two(): array {
        $b = self::r(1, 5);
        $d = self::r(1, 5);
        $x = self::r(1, 9);
        $m = self::r(1, 9);
        $a = $b + $d;
        if (self::r(1, 3) === 1 && $d * $x > $m) {
            return self::num(self::lin($a, -$m) . ' = ' . self::lin($b, $d * $x - $m) . "\nx = ?", $x);
        }
        return self::num(self::lin($a, $m) . ' = ' . self::lin($b, $d * $x + $m) . "\nx = ?", $x);
    }

    // ---- Rules and lines --------------------------------------------------------

    private static function gen_machine(): array {
        $c = self::r(2, 6);
        $k = self::nonZero(-5, 9);
        $x = self::r(1, 9);
        return self::num('y = ' . self::lin($c, $k) . "\nWhen x = $x, y = ?", $c * $x + $k);
    }

    private static function gen_table(): array {
        $c = self::r(2, 6);
        $k = self::r(-$c + 1, 6);
        $ask = self::r(1, 4) === 1 ? 10 : 4;
        $out = static fn(int $n): string => self::n($c * $n + $k);
        return self::num('1 → ' . $out(1) . ',  2 → ' . $out(2) . ',  3 → ' . $out(3) . ",  $ask → ?", $c * $ask + $k);
    }

    private static function gen_machine_back(): array {
        $c = self::r(2, 6);
        $k = self::nonZero(-5, 9);
        $x = self::r(1, 9);
        return self::num('y = ' . self::lin($c, $k) . "\nWhen y = " . self::n($c * $x + $k) . ', x = ?', $x);
    }

    private static function gen_slope(): array {
        $x1 = self::r(0, 5);
        $y1 = self::r(0, 9);
        $dx = self::r(1, 4);
        $m = self::nonZero(-4, 5);
        return self::num("From ($x1, $y1) to (" . ($x1 + $dx) . ', ' . self::n($y1 + $m * $dx) . ")\nslope = ?", $m);
    }

    private static function gen_inequality(): array {
        $c = self::r(2, 6);
        $a = self::r(1, 9);
        $b = $a + self::r(2, 9);
        $n = $c * self::r(1, 8) + self::r(0, $c - 1) + 1;       // more than c
        switch (self::r(1, 6)) {
            case 1:
                return self::num("x + $a > $b\nSmallest whole number x?", $b - $a + 1);
            case 2:
                return self::num("{$c}x > $n\nSmallest whole number x?", intdiv($n, $c) + 1);
            case 3:
                return self::num("x − $a < $b\nLargest whole number x?", $a + $b - 1);
            case 4:
                return self::num("{$c}x < $n\nLargest whole number x?", intdiv($n - 1, $c));
            case 5:
                return self::num("x + $a ≥ $b\nSmallest whole number x?", $b - $a);
            default:
                return self::num("{$c}x ≤ $n\nLargest whole number x?", intdiv($n, $c));
        }
    }

    // ---- Exponents --------------------------------------------------------------

    /** Powers worth knowing: [base, exponent], exponent from 2, the value at most $limit (base 10 goes to a million). */
    private static function knownPower(int $limit = 1024): array {
        $powers = [];
        foreach ([2, 3, 4, 5, 6, 7, 10] as $base) {
            for ($e = 2; $base ** $e <= ($base === 10 ? 1000000 : $limit); $e++) {
                $powers[] = [$base, $e];
            }
        }
        return self::pick($powers);
    }

    private static function gen_powers(): array {
        [$base, $e] = self::knownPower();
        return self::num($base . self::sup($e), $base ** $e);
    }

    private static function gen_zero_one(): array {
        $n = self::r(2, 99);
        switch (self::r(1, 7)) {
            case 1:
            case 2:
                return self::num($n . '⁰', 1);
            case 3:
            case 4:
                return self::num($n . '¹', $n);
            case 5:
                return self::num('1' . self::sup($n), 1);
            case 6:
                return self::num('0' . self::sup($n), 0);
            default:
                return self::num("(−$n)⁰", 1);
        }
    }

    private static function gen_multiply_powers(): array {
        $a = self::r(1, 9);
        $b = self::r(1 + (int)($a === 1), 9);
        $base = self::r(1, 4) === 1 ? (string)self::r(2, 9) : self::pick(['x', 'x', 'y', 'a']);
        return self::num(self::pow($base, $a) . ' · ' . self::pow($base, $b) . " = {$base}ⁿ\nn = ?", $a + $b);
    }

    private static function gen_divide_powers(): array {
        $b = self::r(1, 8);
        $n = self::r(1, 8);
        $base = self::r(1, 4) === 1 ? (string)self::r(2, 9) : self::pick(['x', 'x', 'y', 'a']);
        return self::num(self::pow($base, $b + $n) . ' ÷ ' . self::pow($base, $b) . " = {$base}ⁿ\nn = ?", $n);
    }

    private static function gen_power_power(): array {
        $a = self::r(2, 6);
        $b = self::r(2, 6);
        $base = self::pick(['x', 'x', 'y', 'a']);
        return self::num('(' . self::pow($base, $a) . ')' . self::sup($b) . " = {$base}ⁿ\nn = ?", $a * $b);
    }

    private static function gen_negative_exponents(): array {
        [$base, $e] = self::r(1, 4) === 1 ? [self::r(2, 12), 1] : self::knownPower(1000);
        return self::num($base . self::sup(-$e) . " = 1/n\nn = ?", $base ** $e);
    }

    private static function gen_find_exponent(): array {
        [$base, $e] = self::knownPower();
        return self::num("{$base}ⁿ = " . number_format($base ** $e) . "\nn = ?", $e);
    }

    // ---- Two unknowns -----------------------------------------------------------

    /** "x = ?" or "y = ?" with the value asked for. @return array{0:string,1:int} */
    private static function whichUnknown(int $x, int $y): array {
        return self::r(1, 2) === 1 ? ['x = ?', $x] : ['y = ?', $y];
    }

    private static function gen_sum_difference(): array {
        $x = self::r(2, 15);
        $y = self::r(1, $x - 1);
        [$ask, $answer] = self::whichUnknown($x, $y);
        return self::num('x + y = ' . ($x + $y) . "\nx − y = " . ($x - $y) . "\n$ask", $answer);
    }

    private static function gen_substitution(): array {
        $k = self::r(2, 5);
        $x = self::r(1, 8);
        [$ask, $answer] = self::whichUnknown($x, $k * $x);
        return self::num("y = {$k}x\nx + y = " . ($x + $k * $x) . "\n$ask", $answer);
    }

    private static function gen_substitution_two(): array {
        $x = self::r(1, 8);
        $k = self::r(1, 6);
        $c = self::r(2, 4);
        $y = self::r(1, 3) === 1 && $x > $k ? $x - $k : $x + $k;
        [$ask, $answer] = self::whichUnknown($x, $y);
        return self::num('y = ' . self::lin(1, $y - $x) . "\n{$c}x + y = " . ($c * $x + $y) . "\n$ask", $answer);
    }

    private static function gen_elimination_add(): array {
        $x = self::r(1, 9);
        $y = self::r(1, 9);
        $a = self::r(1, 4);
        $c = self::r(1, 4);
        [$ask, $answer] = self::whichUnknown($x, $y);
        return self::num(self::poly([[$a, 'x'], [1, 'y']]) . ' = ' . ($a * $x + $y) . "\n"
            . self::poly([[$c, 'x'], [-1, 'y']]) . ' = ' . self::n($c * $x - $y) . "\n$ask", $answer);
    }

    private static function gen_elimination_subtract(): array {
        $x = self::r(1, 9);
        $y = self::r(1, 9);
        $c = self::r(1, 3);
        $a = $c + self::r(1, 3);
        [$ask, $answer] = self::whichUnknown($x, $y);
        return self::num(self::poly([[$a, 'x'], [1, 'y']]) . ' = ' . ($a * $x + $y) . "\n"
            . self::poly([[$c, 'x'], [1, 'y']]) . ' = ' . ($c * $x + $y) . "\n$ask", $answer);
    }

    private static function gen_two_numbers(): array {
        $small = self::r(1, 12);
        $d = self::r(1, 10);
        $k = self::r(2, 3);
        switch (self::r(1, 3)) {
            case 1:
                $large = $small + $d;
                $story = 'Two numbers add to ' . ($small + $large) . ". One is $d more than the other.";
                break;
            case 2:
                $large = $k * $small;
                $story = 'Two numbers add to ' . ($small + $large) . '. One is ' . ($k === 2 ? 'twice' : 'three times') . ' the other.';
                break;
            default:
                $large = $small + $d;
                $story = 'Two numbers add to ' . ($small + $large) . " and differ by $d.";
        }
        return self::r(1, 3) === 1
            ? self::num($story . "\nWhat is the smaller one?", $small)
            : self::num($story . "\nWhat is the larger one?", $large);
    }

    // ---- Quadratics: multiplying and factoring ----------------------------------

    private static function gen_square_equations(): array {
        $x = self::r(1, 15);
        switch (self::r(1, 5)) {
            case 1:
                $a = self::r(1, 9);
                return self::num("x² + $a = " . ($x * $x + $a) . "\nPositive x = ?", $x);
            case 2:
                $x = self::r(1, 10);
                $c = self::r(2, 3);
                return self::num("{$c}x² = " . ($c * $x * $x) . "\nPositive x = ?", $x);
            default:
                return self::num('x² = ' . ($x * $x) . "\nPositive x = ?", $x);
        }
    }

    private static function gen_foil(): array {
        $a = self::r(1, 9);
        $b = self::r(1, 9);
        switch (self::r(1, 4)) {
            case 1:
                return self::num("(x − $a)(x − $b) = x² − ?x + " . ($a * $b), $a + $b);
            case 2:
                return self::num("(x + $a)(x + $b) = x² + " . ($a + $b) . 'x + ?', $a * $b);
            default:
                return self::num("(x + $a)(x + $b) = x² + ?x + " . ($a * $b), $a + $b);
        }
    }

    private static function gen_square_bracket(): array {
        $a = self::r(1, 12);
        switch (self::r(1, 4)) {
            case 1:
                return self::num("(x − $a)² = x² − ?x + " . ($a * $a), 2 * $a);
            case 2:
                return self::num("(x + $a)² = x² + " . (2 * $a) . 'x + ?', $a * $a);
            default:
                return self::num("(x + $a)² = x² + ?x + " . ($a * $a), 2 * $a);
        }
    }

    private static function gen_diff_squares_expand(): array {
        $a = self::r(1, 12);
        if (self::r(1, 4) === 1) {
            $p = self::r(2, 5);
            return self::r(1, 2) === 1
                ? self::num("({$p}x + $a)({$p}x − $a) = " . ($p * $p) . 'x² − ?', $a * $a)
                : self::num("({$p}x + $a)({$p}x − $a) = ?x² − " . ($a * $a), $p * $p);
        }
        return self::num("(x + $a)(x − $a) = x² − ?", $a * $a);
    }

    private static function gen_factor(): array {
        $a = self::r(1, 9);
        $b = self::r(1, 9);
        return self::num(self::quad(1, $a + $b, $a * $b) . " = (x + $a)(x + ?)", $b);
    }

    private static function gen_factor_signs(): array {
        do {
            $a = self::r(1, 9);
            $b = self::r(1, 9);
        } while ($a === $b);
        switch (self::r(1, 3)) {
            case 1:
                return self::num(self::quad(1, -($a + $b), $a * $b) . " = (x − $a)(x − ?)", $b);
            case 2:
                return self::num(self::quad(1, $b - $a, -$a * $b) . " = (x + $b)(x − ?)", $a);
            default:
                return self::num(self::quad(1, $b - $a, -$a * $b) . " = (x − $a)(x + ?)", $b);
        }
    }

    private static function gen_factor_diff_squares(): array {
        $a = self::r(1, 12);
        if (self::r(1, 4) === 1) {
            $p = self::r(2, 5);
            return self::num(($p * $p) . 'x² − ' . ($a * $a) . " = ({$p}x + ?)({$p}x − ?)", $a);
        }
        return self::num('x² − ' . ($a * $a) . ' = (x + ?)(x − ?)', $a);
    }

    // ---- Factoring by grouping --------------------------------------------------

    private static function gen_common_factor(): array {
        $g = self::r(2, 9);
        do {
            $a = self::r(1, 6);
            $b = self::r(1, 9);
        } while (self::gcd($a, $b) !== 1);
        return self::r(1, 3) === 1
            ? self::num(self::lin($g * $a, $g * $b) . ' = ?(' . self::lin($a, $b) . ')', $g)
            : self::num(self::lin($g * $a, $g * $b) . " = $g(" . self::lin($a, 0) . ' + ?)', $b);
    }

    private static function gen_factor_x(): array {
        $b = self::r(2, 12);
        switch (self::r(1, 4)) {
            case 1:
                return self::num("x² − {$b}x = x(x − ?)", $b);
            case 2:
                $c = self::r(2, 6);
                return self::num("{$c}x² + " . ($c * $b) . "x = {$c}x(x + ?)", $b);
            case 3:
                return self::num("x³ + {$b}x² = x²(x + ?)", $b);
            default:
                return self::num("x² + {$b}x = x(x + ?)", $b);
        }
    }

    private static function gen_group_four(): array {
        $a = self::r(1, 9);
        $b = self::r(1, 9);
        $left = self::poly([[1, 'x³'], [$a, 'x²'], [$b, 'x'], [$a * $b, '']]);
        return self::r(1, 3) === 1
            ? self::num("$left = (x + ?)(x² + $b)", $a)
            : self::num("$left = (x + $a)(x² + ?)", $b);
    }

    private static function gen_group_two_letters(): array {
        $a = self::r(1, 9);
        $b = self::r(1, 9);
        $left = self::poly([[1, 'xy'], [$b, 'x'], [$a, 'y'], [$a * $b, '']]);
        return self::r(1, 3) === 1
            ? self::num("$left = (x + ?)(y + $b)", $a)
            : self::num("$left = (x + $a)(y + ?)", $b);
    }

    private static function gen_split_middle(): array {
        $m = self::r(2, 12);
        do {
            $n = self::r(1, 3) === 1 ? -self::r(1, 9) : self::r(1, 9);
        } while ($n === $m || $n === -$m);
        $story = 'Two numbers multiply to ' . self::n($m * $n) . ' and add to ' . self::n($m + $n) . '.';
        return self::r(1, 3) === 1
            ? self::num($story . "\nWhat is the smaller one?", min($m, $n))
            : self::num($story . "\nWhat is the larger one?", max($m, $n));
    }

    private static function gen_factor_leading(): array {
        $p = self::pick([2, 3, 5]);
        do {
            $r = self::r(1, 5);
        } while (self::gcd($p, $r) !== 1);
        $s = self::r(1, 6);
        $left = self::quad($p, $p * $s + $r, $r * $s);
        return self::r(1, 3) === 1
            ? self::num("$left = ({$p}x + ?)(x + $s)", $r)
            : self::num("$left = ({$p}x + $r)(x + ?)", $s);
    }

    private static function gen_factor_harder(): array {
        $p = self::r(2, 5);
        $q = self::r(2, 5);
        do {
            $r = self::r(1, 5);
        } while (self::gcd($p, $r) !== 1);
        do {
            $s = self::r(1, 5);
        } while (self::gcd($q, $s) !== 1);
        if (self::r(1, 3) === 1) {
            return self::num(self::quad($p * $q, $q * $r - $p * $s, -$r * $s) . " = ({$p}x + $r)({$q}x − ?)", $s);
        }
        return self::num(self::quad($p * $q, $p * $s + $q * $r, $r * $s) . " = ({$p}x + $r)({$q}x + ?)", $s);
    }

    // ---- Quadratics: solving ----------------------------------------------------

    private static function gen_zero_product(): array {
        [$r, $s] = self::twoRoots(-9, 9);
        [$ask, $answer] = self::whichSolution($r, $s);
        return self::num('(' . self::lin(1, -$r) . ')(' . self::lin(1, -$s) . ") = 0\n$ask", $answer);
    }

    private static function gen_solve_factoring(): array {
        [$r, $s] = self::twoRoots(1, 9);
        [$ask, $answer] = self::whichSolution($r, $s);
        return self::num(self::quad(1, -($r + $s), $r * $s) . " = 0\n$ask", $answer);
    }

    private static function gen_solve_negative(): array {
        do {
            [$r, $s] = self::twoRoots(-9, 9);
        } while ($r > 0 && $s > 0);
        [$ask, $answer] = self::whichSolution($r, $s);
        return self::num(self::quad(1, -($r + $s), $r * $s) . " = 0\n$ask", $answer);
    }

    private static function gen_no_constant(): array {
        $b = self::r(1, 12);
        switch (self::r(1, 4)) {
            case 1:
                return self::num(self::quad(1, $b, 0) . " = 0\nThe solution that is not 0?", -$b);
            case 2:
                $c = self::r(2, 5);
                return self::num(self::quad($c, -$c * $b, 0) . " = 0\nThe solution that is not 0?", $b);
            default:
                return self::num(self::quad(1, -$b, 0) . " = 0\nThe solution that is not 0?", $b);
        }
    }

    private static function gen_sum_product(): array {
        [$r, $s] = self::twoRoots(-9, 9);
        $equation = self::quad(1, -($r + $s), $r * $s) . ' = 0';
        return self::r(1, 2) === 1
            ? self::num("$equation\nSum of the solutions?", $r + $s)
            : self::num("$equation\nProduct of the solutions?", $r * $s);
    }

    private static function gen_complete_square(): array {
        $h = self::r(1, 12);
        return self::num('x² ' . (self::r(1, 3) === 1 ? '−' : '+') . ' ' . (2 * $h) . "x + ?\nis a perfect square", $h * $h);
    }

    // ---- The quadratic formula --------------------------------------------------

    private static function gen_abc(): array {
        $a = self::r(1, 5);
        $b = self::nonZero(-9, 9);
        $c = self::nonZero(-9, 9);
        $which = self::pick(['a', 'b', 'b', 'c', 'c']);
        return self::num(self::quad($a, $b, $c) . " = 0\n$which = ?", ['a' => $a, 'b' => $b, 'c' => $c][$which]);
    }

    private static function gen_discriminant(): array {
        $a = self::r(1, 3);
        $b = self::r(-7, 7);
        $c = self::nonZero(-6, 6);
        return self::num(self::quad($a, $b, $c) . " = 0\nb² − 4ac = ?", $b * $b - 4 * $a * $c);
    }

    private static function gen_how_many(): array {
        $want = self::r(0, 2);
        if ($want === 1) {
            $h = self::nonZero(-6, 6);
            return self::num(self::quad(1, 2 * $h, $h * $h) . " = 0\nHow many solutions?", 1);
        }
        do {
            $a = self::r(1, 3);
            $b = self::r(-7, 7);
            $c = self::nonZero(-6, 6);
            $d = $b * $b - 4 * $a * $c;
        } while ($d === 0 || ($d > 0) !== ($want === 2));
        return self::num(self::quad($a, $b, $c) . " = 0\nHow many solutions?", $want);
    }

    private static function gen_simplify_roots(): array {
        $k = self::r(2, 6);
        $m = self::pick([2, 3, 5, 6, 7, 10]);
        return self::r(1, 4) === 1
            ? self::num('√' . ($k * $k * $m) . " = {$k}√?", $m)
            : self::num('√' . ($k * $k * $m) . " = ?√$m", $k);
    }

    private static function gen_formula_whole(): array {
        $a = self::r(1, 3);
        [$r, $s] = self::twoRoots(-6, 9);
        [$ask, $answer] = self::whichSolution($r, $s);
        return self::num(self::quad($a, -$a * ($r + $s), $a * $r * $s) . " = 0\n$ask", $answer);
    }

    private static function gen_formula_fractions(): array {
        $p = self::r(2, 5);
        do {
            $r = self::nonZero(-7, 7);
        } while (self::gcd($p, $r) !== 1);
        $s = self::nonZero(-5, 5);
        // (px − r)(x − s) = 0: the solutions are r/p and s
        return self::val(self::quad($p, -($p * $s + $r), $r * $s) . " = 0\nThe solution that is a fraction?", "$r/$p", 'fraction');
    }

    private static function gen_formula_roots(): array {
        $h = self::nonZero(-6, 6);
        $m = self::pick([2, 3, 5, 6, 7, 10, 11, 13]);
        $larger = self::r(1, 3) !== 1;
        // x = h ± √m
        return self::val(self::quad(1, -2 * $h, $h * $h - $m) . " = 0\n" . ($larger ? 'Larger' : 'Smaller') . ' solution?',
            $h . ($larger ? '+' : '-') . "sqrt($m)", 'sqrt');
    }

    private static function gen_formula_full(): array {
        do {
            $a = self::r(1, 3);
            $b = self::nonZero(-9, 9);
            $c = self::nonZero(-6, 6);
            $d = $b * $b - 4 * $a * $c;
            // a discriminant with no square in it, so the root cannot be simplified
        } while ($d < 2 || $d % 4 === 0 || $d % 9 === 0 || $d % 25 === 0 || $d % 49 === 0 || $d % 121 === 0);
        $larger = self::r(1, 3) !== 1;
        return self::val(self::quad($a, $b, $c) . " = 0\n" . ($larger ? 'Larger' : 'Smaller') . ' solution?',
            '(' . (-$b) . ($larger ? '+' : '-') . "sqrt($d))/" . (2 * $a), 'sqrt');
    }
}
