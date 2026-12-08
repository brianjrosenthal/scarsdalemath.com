<?php
declare(strict_types=1);

/**
 * Lightning arithmetic: the skills, and the problems made for them.
 *
 * Problems are made here from patterns, with no AI and no stored bank. This
 * class knows nothing about people, times or the database (that is
 * LightningManagement); it only makes problems and says what a typed answer
 * means.
 *
 * TO ADD A SKILL: add an entry to SKILLS (with its 'category', one of
 * CATEGORIES, and its 'level', 0, 1 or 2) and a private static method named
 * gen_{key}() that returns one problem (see numberProblem()). Nothing else
 * needs to change: the pick page, the boards, the worksheet and the tests all
 * read SKILLS. Never rename or reuse a key: recorded times are filed under it.
 *
 * A problem is an array:
 *   number: ['skill', 'type' => 'number', 'prompt' => '47 × 100', 'answer' => '4700']
 *           (a prompt is whatever is asked: '503 − 198', '53²', '8% of 50', 'Digit root of 468';
 *           an answer that is a fraction, '3/4', also sets 'input' => 'fraction')
 *   pick:   ['skill', 'type' => 'pick', 'prompt' => 'Which of these are divisible by 3?',
 *            'numbers' => [int, ...], 'choices' => ['1,236', ...], 'answer' => '1,4']
 * 'answer' is in the form normalizeAnswer() gives: digits with no commas for
 * a number, the 1-based places of the right tiles for a pick.
 */
final class LightningSkills {

    /** Problems in a round. */
    public const ROUND_LENGTH = 10;
    /** Numbers shown in one divisibility problem. */
    public const GRID_SIZE = 4;

    /** The headings the skills are listed under, in the order they are shown. Every skill names one as its 'category'. */
    public const CATEGORIES = [
        'facts' => 'Basic Facts',
        'divisibility' => 'Divisibility Rules',
        'multiplication' => 'Multiplication Tricks',
        'division' => 'Division Tricks',
        'squaring' => 'Squaring Tricks',
        'other' => 'Other',
    ];

    /**
     * Every skill has a 'level', its difficulty: 0 (the basic facts to 12),
     * 1 (the easier tricks) or 2 (the harder ones). People see the names;
     * "level" by itself, on a page, means a level of the game (gameLevels()).
     */
    public const LEVELS = [0 => 'Beginning', 1 => 'Medium', 2 => 'Hard'];

    /** The sets of skills that have a leaderboard: group id (see groups()) => the board's name. */
    public const BOARDS = ['all' => 'Overall', 'level_0' => 'Beginning', 'level_1' => 'Medium', 'level_2' => 'Hard'];

    /**
     * key => what it is, in the order they are listed (within its category) on the page. 'type' is
     * 'number' (type the answer) or 'pick' (tick the numbers 'divisor' divides).
     * 'lesson' => false marks plain facts to know by heart: no page teaches them
     * (no LightningLessons entry, no "Learn it" link), but they have a worksheet.
     * @var array<string,array{category:string,level:int,lesson?:bool,title:string,trick:string,type:string,divisor?:int}>
     */
    public const SKILLS = [
        // ---- Level 0: the facts to 12 ----
        'add_facts' => [
            'category' => 'facts',
            'level' => 0,
            'lesson' => false,
            'title' => 'Addition facts to 12',
            'trick' => 'Make a ten: take what the bigger number needs to reach 10, then add what is left.',
            'type' => 'number',
        ],
        'subtract_facts' => [
            'category' => 'facts',
            'level' => 0,
            'lesson' => false,
            'title' => 'Subtraction facts to 12',
            'trick' => 'Think addition: what do I add to the smaller number to get the bigger one?',
            'type' => 'number',
        ],
        'make_10' => [
            'category' => 'facts',
            'level' => 0,
            'lesson' => false,
            'title' => 'Make 10',
            'trick' => 'The pairs that make 10: 1 and 9, 2 and 8, 3 and 7, 4 and 6, 5 and 5. Know them by heart.',
            'type' => 'number',
        ],
        'add_9' => [
            'category' => 'facts',
            'level' => 0,
            'title' => 'Add 9',
            'trick' => 'Add 10, then take 1 away.',
            'type' => 'number',
        ],
        'subtract_9' => [
            'category' => 'facts',
            'level' => 0,
            'title' => 'Subtract 9',
            'trick' => 'Take away 10, then add 1 back.',
            'type' => 'number',
        ],
        'make_100' => [
            'category' => 'facts',
            'level' => 0,
            'title' => 'Make 100',
            'trick' => 'Take the tens digit from 9 and the ones digit from 10.',
            'type' => 'number',
        ],
        'times_tables' => [
            'category' => 'facts',
            'level' => 0,
            'lesson' => false,
            'title' => 'Times tables to 12',
            'trick' => 'Know them by heart. Stuck on one? Turn it around, or build it from a fact you do know.',
            'type' => 'number',
        ],
        'divide_facts' => [
            'category' => 'facts',
            'level' => 0,
            'lesson' => false,
            'title' => 'Division facts to 12',
            'trick' => 'Think multiplication: what times the second number makes the first?',
            'type' => 'number',
        ],
        'squares_12' => [
            'category' => 'facts',
            'level' => 0,
            'lesson' => false,
            'title' => 'Squares to 12',
            'trick' => 'A number times itself. Know all twelve by heart: 1, 4, 9, 16, 25, 36, 49, 64, 81, 100, 121, 144.',
            'type' => 'number',
        ],
        'times_10s' => [
            'category' => 'multiplication',
            'level' => 1,
            'title' => 'Multiply by 10, 100 or 1000',
            'trick' => 'Count the zeros, then attach them to the end. Zeros on both sides? Multiply the front numbers, then attach every zero.',
            'type' => 'number',
        ],
        'decimal_times_10s' => [
            'category' => 'multiplication',
            'level' => 1,
            'title' => 'Decimals × 10, 100 or 1000',
            'trick' => 'Count the zeros, then hop the decimal point that many places to the right.',
            'type' => 'number',
        ],
        'divide_10s' => [
            'category' => 'division',
            'level' => 1,
            'title' => 'Divide by 10, 100 or 1000',
            'trick' => 'Count the zeros, then hop the decimal point that many places to the left. Zeros fill in at the front.',
            'type' => 'number',
        ],
        'divisible_3' => [
            'category' => 'divisibility',
            'level' => 1,
            'title' => 'Divisible by 3',
            'trick' => 'Add up the digits. If the sum is divisible by 3, so is the number.',
            'type' => 'pick', 'divisor' => 3,
        ],
        'divisible_9' => [
            'category' => 'divisibility',
            'level' => 1,
            'title' => 'Divisible by 9',
            'trick' => 'Add up the digits. If the sum is divisible by 9, so is the number.',
            'type' => 'pick', 'divisor' => 9,
        ],
        'divisible_6' => [
            'category' => 'divisibility',
            'level' => 1,
            'title' => 'Divisible by 6',
            'trick' => 'Two checks: it is even, and its digits add to a multiple of 3.',
            'type' => 'pick', 'divisor' => 6,
        ],
        'divisible_4' => [
            'category' => 'divisibility',
            'level' => 1,
            'title' => 'Divisible by 4',
            'trick' => 'Look at only the last two digits. If they make a number divisible by 4, so is the whole number.',
            'type' => 'pick', 'divisor' => 4,
        ],
        'divisible_11' => [
            'category' => 'divisibility',
            'level' => 1,
            'title' => 'Divisible by 11',
            'trick' => 'Add and subtract the digits in turn: + − + −. If the result is 0 or a multiple of 11, so is the number.',
            'type' => 'pick', 'divisor' => 11,
        ],
        'square_5' => [
            'category' => 'squaring',
            'level' => 1,
            'title' => 'Squaring numbers that end in 5',
            'trick' => 'Multiply the tens digit by the next number up, then write 25 at the end.',
            'type' => 'number',
        ],
        'squares_20' => [
            'category' => 'squaring',
            'level' => 1,
            'lesson' => false,
            'title' => 'Squares to 20',
            'trick' => 'A number times itself. Know them by heart up to 20: 121, 144, 169, 196, 225, 256, 289, 324, 361, 400.',
            'type' => 'number',
        ],
        'even_times_5' => [
            'category' => 'multiplication',
            'level' => 1,
            'title' => 'Even number × 5',
            'trick' => 'Cut the number in half, then attach a zero.',
            'type' => 'number',
        ],
        'divide_5' => [
            'category' => 'division',
            'level' => 1,
            'title' => 'Divide by 5',
            'trick' => 'Double the number, then divide by 10.',
            'type' => 'number',
        ],
        'tens_same_ones_10' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => 'Same tens, ones add to 10',
            'trick' => 'Front: tens × the next number up. Back: ones × ones, written as two digits.',
            'type' => 'number',
        ],
        'chunk_division' => [
            'category' => 'division',
            'level' => 1,
            'title' => 'Chunk division',
            'trick' => 'Split the number into chunks that each divide evenly. After the first chunk, each answer is as wide as its chunk.',
            'type' => 'number',
        ],
        'times_11' => [
            'category' => 'multiplication',
            'level' => 1,
            'title' => 'Multiply by 11',
            'trick' => 'Pull the two digits apart and drop their sum in the middle. Carry if the sum is 10 or more.',
            'type' => 'number',
        ],

        // ---- Set 2 ----
        'fraction_to_decimal' => [
            'category' => 'other',
            'level' => 1,
            'title' => 'Fractions to decimals',
            'trick' => 'Know the families by heart: halves (0.5), quarters (0.25), fifths (0.2), eighths (0.125) and tenths (0.1). Then count up: 3 quarters is 3 × 0.25.',
            'type' => 'number',
        ],
        'decimal_to_fraction' => [
            'category' => 'other',
            'level' => 1,
            'title' => 'Decimals to fractions',
            'trick' => 'Read the decimal as tenths or hundredths, then simplify: 0.75 is 75/100, which is 3/4. Type it like 3/4.',
            'type' => 'number',
        ],
        'round_fix' => [
            'category' => 'other',
            'level' => 1,
            'title' => 'Round and Fix',
            'trick' => 'When a number is almost round, pretend it is round, do the easy problem, then fix the answer.',
            'type' => 'number',
        ],
        'subtract_1000' => [
            'category' => 'other',
            'level' => 1,
            'title' => 'Subtract from 1,000',
            'trick' => 'Take every digit from 9, but take the last digit from 10. No borrowing!',
            'type' => 'number',
        ],
        'double_halve' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => 'Double and Halve',
            'trick' => 'Cut one number in half and double the other. The answer stays the same, but the problem gets easier.',
            'type' => 'number',
        ],
        'times_4_8' => [
            'category' => 'multiplication',
            'level' => 1,
            'title' => '× 4 and × 8 by Doubling',
            'trick' => '× 4: double, then double again. × 8: double three times. ÷ 4: halve twice. ÷ 8: halve three times.',
            'type' => 'number',
        ],
        'times_9_99' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => '× 9 and × 99',
            'trick' => 'Multiply by the round number (10, 100 or 1,000), then subtract the number once.',
            'type' => 'number',
        ],
        'times_25_50' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => '× 25 and × 50',
            'trick' => '× 25: divide by 4, then multiply by 100. × 50: divide by 2, then multiply by 100. ÷ 25: multiply by 4, then divide by 100.',
            'type' => 'number',
        ],
        'times_15' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => '× 15: Ten Times Plus Half',
            'trick' => 'Multiply by 10, then add half as much again.',
            'type' => 'number',
        ],
        'times_12' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => '× 12: Ten Times Plus Double',
            'trick' => 'Multiply by 10, then add double the number.',
            'type' => 'number',
        ],
        'ones_same_tens_10' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => 'Same ones, tens add to 10',
            'trick' => 'Front: tens × tens, plus the ones digit. Back: the ones digit squared, written as two digits.',
            'type' => 'number',
        ],
        'middle_number' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => 'The Middle Number Trick',
            'trick' => 'Two numbers the same distance above and below a friendly number: square the middle, then subtract the square of the distance.',
            'type' => 'number',
        ],
        'squares_near_50' => [
            'category' => 'squaring',
            'level' => 2,
            'title' => 'Squares Near 50',
            'trick' => 'Front: 25 plus how far the number is above 50 (minus, if it is below). Back: the distance squared, written as two digits.',
            'type' => 'number',
        ],
        'squares_near_100' => [
            'category' => 'squaring',
            'level' => 2,
            'title' => 'Squares Near 100',
            'trick' => 'Front: move the number the same distance again, away from 100. Back: the distance squared, written as two digits.',
            'type' => 'number',
        ],
        'near_100' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => 'Two Numbers Near 100',
            'trick' => 'Front: either number minus how far the other is below 100 (both above 100? add instead). Back: the two distances multiplied, written as two digits.',
            'type' => 'number',
        ],
        'next_square' => [
            'category' => 'squaring',
            'level' => 2,
            'title' => 'The Next Square',
            'trick' => 'Start from a square you know. Going up one: add the number and the next number. Going down one: subtract the number and the one below it.',
            'type' => 'number',
        ],
        'difference_squares' => [
            'category' => 'squaring',
            'level' => 2,
            'title' => 'Difference of Two Squares',
            'trick' => 'Do not square anything! Add the two numbers, subtract the two numbers, and multiply those answers.',
            'type' => 'number',
        ],
        'teens' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => 'Teens Times Teens',
            'trick' => 'Take one number and add the ones digit of the other. Put a zero on the end. Then add ones × ones.',
            'type' => 'number',
        ],
        'times_11_3digit' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => '× 11 for Three-Digit Numbers',
            'trick' => 'Keep the two end digits and fill the middle with the sums of neighbors. Work right to left, carrying when a sum is 10 or more.',
            'type' => 'number',
        ],
        'times_101' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => '× 101',
            'trick' => 'A two-digit number times 101 is the number written twice: 47 × 101 = 4,747.',
            'type' => 'number',
        ],
        'times_1001' => [
            'category' => 'multiplication',
            'level' => 2,
            'title' => '× 1,001',
            'trick' => 'A three-digit number times 1,001 is the number written twice: 347 × 1,001 = 347,347.',
            'type' => 'number',
        ],
        'digit_root' => [
            'category' => 'other',
            'level' => 1,
            'title' => 'Casting Out Nines: Digit Roots',
            'trick' => 'Add the digits, and keep adding until you have one digit. If you get 9, call it 0.',
            'type' => 'number',
        ],
        'last_digit' => [
            'category' => 'other',
            'level' => 1,
            'title' => 'Last-Digit Check',
            'trick' => 'Multiply (or add) only the ones digits. The answer must end in the same digit.',
            'type' => 'number',
        ],
        'divisible_8' => [
            'category' => 'divisibility',
            'level' => 2,
            'title' => 'Divisible by 8',
            'trick' => 'Look at only the last three digits. You must be able to cut that number in half three times.',
            'type' => 'pick', 'divisor' => 8,
        ],
        'divisible_12' => [
            'category' => 'divisibility',
            'level' => 2,
            'title' => 'Divisible by 12',
            'trick' => 'Two checks: it passes the test for 3 (digits add to a multiple of 3) and the test for 4 (last two digits).',
            'type' => 'pick', 'divisor' => 12,
        ],
        'divisible_15' => [
            'category' => 'divisibility',
            'level' => 2,
            'title' => 'Divisible by 15',
            'trick' => 'Two checks: it passes the test for 3 (digits add to a multiple of 3) and the test for 5 (ends in 0 or 5).',
            'type' => 'pick', 'divisor' => 15,
        ],
        'percent_swap' => [
            'category' => 'other',
            'level' => 2,
            'title' => 'The Percent Swap',
            'trick' => '8% of 50 is the same as 50% of 8. Swap the two numbers when that makes an easy percent (50, 25, 75 or 20).',
            'type' => 'number',
        ],
        'triangular' => [
            'category' => 'other',
            'level' => 2,
            'title' => 'Triangular Numbers',
            'trick' => 'To add all the numbers from 1 to n, multiply n by the next number and halve it.',
            'type' => 'number',
        ],
        'percent_10' => [
            'category' => 'other',
            'level' => 1,
            'title' => '10% Building Blocks',
            'trick' => 'Find 10% first (divide by 10). 5% is half of that, 20% is double, 15% is 10% plus 5%, and 1% is dividing by 100.',
            'type' => 'number',
        ],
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

    private static function shuffled(array $items): array {
        $items = array_values($items);
        for ($i = count($items) - 1; $i > 0; $i--) {
            $j = self::r(0, $i);
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]];
        }
        return $items;
    }

    // ---- which skills ---------------------------------------------------------

    /**
     * The skills under their headings: category key => [skill key => skill],
     * in the order of CATEGORIES. A category with no skills is left out.
     * @return array<string,array<string,array>>
     */
    public static function byCategory(): array {
        $groups = array_fill_keys(array_keys(self::CATEGORIES), []);
        foreach (self::SKILLS as $key => $skill) {
            $groups[isset($groups[$skill['category']]) ? $skill['category'] : 'other'][$key] = $skill;
        }
        return array_filter($groups);
    }

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /**
     * The skills a request asked for: the real keys among $raw (an array, or
     * 'a,b,c'), each once, sorted by name so the same choice always gives the
     * same list whatever order it was ticked in.
     * @param array|string|null $raw
     * @return string[]
     */
    public static function selection($raw): array {
        $asked = is_array($raw) ? $raw : explode(',', (string)$raw);
        $keys = [];
        foreach ($asked as $key) {
            $key = is_string($key) ? trim($key) : '';
            if (self::isSkill($key)) {
                $keys[$key] = true;
            }
        }
        $keys = array_keys($keys);
        sort($keys, SORT_STRING);
        return $keys;
    }

    /** What a set of skills is filed under: its keys, sorted, joined by commas. */
    public static function setKey(array $skills): string {
        return implode(',', self::selection($skills));
    }

    /** The set key of a round with every skill there is today. */
    public static function allKey(): string {
        return self::setKey(array_keys(self::SKILLS));
    }

    /**
     * The named sets of skills someone can choose in one go: everything, each
     * level, each category. id => ['title', 'skills' => keys, 'key' => set key,
     * 'board' => whether it has a leaderboard]. An id is never a skill's key.
     * @return array<string,array{title:string,skills:string[],key:string,board:bool}>
     */
    public static function groups(): array {
        static $groups = null;
        if ($groups !== null) {
            return $groups;
        }
        $sets = ['all' => ['All skills', array_keys(self::SKILLS)]];
        foreach (self::LEVELS as $level => $title) {
            $sets['level_' . $level] = [$title, array_keys(array_filter(self::SKILLS, static fn(array $skill): bool => $skill['level'] === $level))];
        }
        foreach (self::byCategory() as $category => $skills) {
            $sets[$category] = ['All ' . self::CATEGORIES[$category], array_keys($skills)];
        }
        $groups = [];
        foreach ($sets as $id => [$title, $skills]) {
            if ($skills !== []) {
                $groups[$id] = ['title' => $title, 'skills' => $skills, 'key' => self::setKey($skills), 'board' => isset(self::BOARDS[$id])];
            }
        }
        return $groups;
    }

    /**
     * The Lightning Skills Game: one level per skill, played in this order,
     * the Beginning skills first, then Medium, then Hard (each in the order
     * of SKILLS). Level 1 is $levels[0].
     * @return string[] skill keys
     */
    public static function gameLevels(): array {
        $keys = [];
        foreach (array_keys(self::LEVELS) as $level) {
            foreach (self::SKILLS as $key => $skill) {
                if ($skill['level'] === $level) {
                    $keys[] = $key;
                }
            }
        }
        return $keys;
    }

    /** Which level of the game a skill is, from 1; 0 if it is not a skill. */
    public static function gameLevelOf(string $skill): int {
        $at = array_search($skill, self::gameLevels(), true);
        return $at === false ? 0 : $at + 1;
    }

    /** The id of the group that is exactly this set of skills, or null. (Two groups the same, as Level 0 and the basic facts are? The first: all, levels, categories.) */
    public static function groupOf(string $setKey): ?string {
        foreach (self::groups() as $id => $group) {
            if ($group['key'] === $setKey) {
                return $id;
            }
        }
        return null;
    }

    /** The id of the leaderboard a round with this set of skills goes on (a key of BOARDS), or null: most sets have none. */
    public static function boardOf(string $setKey): ?string {
        $id = self::groupOf($setKey);
        return $id !== null && isset(self::BOARDS[$id]) ? $id : null;
    }

    /**
     * What a page was asked to tick: a group's id ('level_1', 'squaring'), or
     * skills as selection() reads them.
     * @param array|string|null $raw
     * @return string[]
     */
    public static function chosen($raw): array {
        if (is_string($raw) && isset(self::groups()[trim($raw)])) {
            return self::selection(self::groups()[trim($raw)]['skills']);
        }
        return self::selection($raw);
    }

    /** A set of skills in words: a group's name ("All skills", "Level 1", "All Squaring Tricks"), one skill's title, or which ones are mixed. */
    public static function label(string $setKey): string {
        $group = self::groupOf($setKey);
        if ($group !== null) {
            return self::groups()[$group]['title'];
        }
        $skills = self::selection($setKey);
        $unknown = count(array_filter(explode(',', $setKey), static fn($k) => $k !== '')) - count($skills);
        if ($skills === []) {
            return 'Skills no longer here';
        }
        if (count($skills) === 1 && $unknown === 0) {
            return self::SKILLS[$skills[0]]['title'];
        }
        if ($unknown > 0 || count($skills) > 3) {
            return 'Mix of ' . (count($skills) + $unknown) . ' skills';
        }
        return 'Mix: ' . implode(' + ', array_map(static fn($k) => self::SKILLS[$k]['title'], $skills));
    }

    // ---- answers --------------------------------------------------------------

    /**
     * A typed number in one agreed form, so "4,700", "4700" and "04700.0" are
     * the same answer, and so are ".5", "0.5" and "0.50". A fraction is kept
     * as "3/4". A minus sign in front (typed "-" or "−") is kept: "-5". '' when it is not a number at all.
     * lightning.js does exactly the same (normalizeNumber).
     */
    public static function normalizeNumber(string $raw): string {
        $s = str_replace('−', '-', (string)preg_replace('/[\s,]/u', '', $raw));
        // A number below zero (algebra asks for them): the sign is set aside and put back, except on a zero.
        $sign = '';
        if (strncmp($s, '-', 1) === 0) {
            $sign = '-';
            $s = substr($s, 1);
        }
        // A fraction, for the skills that ask for one: "3 / 4" -> "3/4". It is
        // put in lowest terms, so 6/8 and 75/100 are right when 3/4 is the answer.
        if (preg_match('/^(\d{1,9})\/(\d{1,9})$/', $s, $f) === 1) {
            $n = (int)$f[1];
            $d = (int)$f[2];
            if ($d === 0) {
                return '';
            }
            for ($a = $n, $b = $d; $b !== 0; [$a, $b] = [$b, $a % $b]);
            return ($n === 0 ? '' : $sign) . intdiv($n, $a) . '/' . intdiv($d, $a);
        }
        if (strlen($s) > 30 || preg_match('/^(\d*)(?:\.(\d*))?$/', $s, $m) !== 1) {
            return '';
        }
        $int = $m[1];
        $frac = $m[2] ?? '';
        if ($int === '' && $frac === '') {
            return '';
        }
        $int = ltrim($int, '0');
        $frac = rtrim($frac, '0');
        $number = ($int === '' ? '0' : $int) . ($frac === '' ? '' : '.' . $frac);
        return ($number === '0' ? '' : $sign) . $number;
    }

    /**
     * What a typed expression is worth, for answers that can be written many
     * ways (algebra's fractions and square roots): "2+sqrt(3)", "√3 + 2",
     * "(4+sqrt(12))/2" and "3.732" all give "3732", the value in thousandths,
     * rounded. It reads numbers, + − × ÷ (also * and /), brackets, sqrt(...) or
     * √, and a number written against a bracket or a root as multiplying
     * ("2sqrt(3)"). '' when it cannot be read. lightning.js does exactly the
     * same (lightningNormalizeValue), step for step, so both get the same number.
     */
    public static function normalizeValue(string $raw): string {
        $s = strtolower((string)preg_replace('/[\s,]/u', '', $raw));
        $s = str_replace(['−', '×', '÷', '·', 'sqrt', '√'], ['-', '*', '/', '*', 'r', 'r'], $s);
        if ($s === '' || strlen($s) > 40 || preg_match('/^[0-9.+\-*\/()r]+$/', $s) !== 1) {
            return '';
        }
        $at = 0;
        $value = self::valueSum($s, $at, 0);
        if ($value === null || $at !== strlen($s) || !is_finite($value) || abs($value) > 1e9) {
            return '';
        }
        $thousandths = (int)floor($value * 1000 + 0.5);
        return (string)$thousandths;
    }

    /** term (('+' | '-') term)* . Null when it cannot be read. */
    private static function valueSum(string $s, int &$at, int $depth): ?float {
        $value = self::valueProduct($s, $at, $depth);
        while ($value !== null && $at < strlen($s) && ($s[$at] === '+' || $s[$at] === '-')) {
            $minus = $s[$at] === '-';
            $at++;
            $next = self::valueProduct($s, $at, $depth);
            if ($next === null) {
                return null;
            }
            $value = $minus ? $value - $next : $value + $next;
        }
        return $value;
    }

    /** factor (('*' | '/') factor | a bracket, a root or a number straight after)* */
    private static function valueProduct(string $s, int &$at, int $depth): ?float {
        $value = self::valueFactor($s, $at, $depth);
        while ($value !== null && $at < strlen($s)) {
            $c = $s[$at];
            if ($c === '*' || $c === '/') {
                $at++;
                $next = self::valueFactor($s, $at, $depth);
                if ($next === null || ($c === '/' && $next == 0.0)) {
                    return null;
                }
                $value = $c === '/' ? $value / $next : $value * $next;
            } elseif ($c === '(' || $c === 'r') {
                $next = self::valueFactor($s, $at, $depth);
                if ($next === null) {
                    return null;
                }
                $value *= $next;
            } else {
                break;
            }
        }
        return $value;
    }

    /** A number, a bracket, a root (of a bracket or of the number after it), or one of those with a sign in front. */
    private static function valueFactor(string $s, int &$at, int $depth): ?float {
        if ($depth > 12 || $at >= strlen($s)) {
            return null;
        }
        $c = $s[$at];
        if ($c === '-' || $c === '+') {
            $at++;
            $value = self::valueFactor($s, $at, $depth + 1);
            return $value === null ? null : ($c === '-' ? -$value : $value);
        }
        if ($c === '(') {
            $at++;
            $value = self::valueSum($s, $at, $depth + 1);
            if ($value === null || $at >= strlen($s) || $s[$at] !== ')') {
                return null;
            }
            $at++;
            return $value;
        }
        if ($c === 'r') {
            $at++;
            $value = self::valueFactor($s, $at, $depth + 1);
            return $value === null || $value < 0 ? null : sqrt($value);
        }
        if (preg_match('/\G(?:\d+(?:\.\d*)?|\.\d+)/', $s, $m, 0, $at) !== 1) {
            return null;
        }
        $at += strlen($m[0]);
        return (float)$m[0];
    }

    /** Ticked tiles in one agreed form: their places, 1 to GRID_SIZE, each once, in order. '' for none. */
    public static function normalizePick(string $raw): string {
        $places = [];
        foreach (preg_split('/[^0-9]+/', $raw) ?: [] as $place) {
            $n = (int)$place;
            if ($place !== '' && $n >= 1 && $n <= self::GRID_SIZE) {
                $places[$n] = true;
            }
        }
        ksort($places);
        return implode(',', array_keys($places));
    }

    /** What someone answered to $problem, in the form its 'answer' is kept in. */
    public static function normalizeAnswer(array $problem, string $raw): string {
        switch ($problem['type'] ?? '') {
            case 'pick':
                return self::normalizePick($raw);
            case 'value':
                return self::normalizeValue($raw);
            default:
                return self::normalizeNumber($raw);
        }
    }

    public static function isRight(array $problem, string $raw): bool {
        $given = self::normalizeAnswer($problem, $raw);
        return $given !== '' && $given === (string)$problem['answer'];
    }

    // ---- making problems --------------------------------------------------------

    /** One new problem for a skill. */
    public static function problem(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no skill called ' . $skill . '.');
        }
        if (self::SKILLS[$skill]['type'] === 'pick') {
            return self::gridProblem($skill);
        }
        $problem = self::{'gen_' . $skill}();
        $problem['skill'] = $skill;
        return $problem;
    }

    /** What makes two problems the same problem. */
    private static function identity(array $problem): string {
        return $problem['type'] === 'pick' ? implode(' ', $problem['numbers']) : (string)$problem['prompt'];
    }

    /**
     * $count different problems for one skill (a skill with fewer than $count
     * possible problems repeats some).
     * @return array<int,array>
     */
    public static function problems(string $skill, int $count): array {
        $problems = [];
        $seen = [];
        for ($i = 0; $i < $count; $i++) {
            $problems[] = self::unseenProblem($skill, $seen);
        }
        return $problems;
    }

    private static function unseenProblem(string $skill, array &$seen): array {
        for ($try = 0; ; $try++) {
            $problem = self::problem($skill);
            $id = $skill . '|' . self::identity($problem);
            if (!isset($seen[$id]) || $try >= 40) {
                $seen[$id] = true;
                return $problem;
            }
        }
    }

    /**
     * The problems of one round: ROUND_LENGTH of them, spread over the chosen
     * skills as evenly as it can be (with more skills than problems, each
     * problem is a different skill), in a random order, none twice.
     * @param string[] $skills
     * @return array<int,array>
     */
    public static function dealRound(array $skills): array {
        $skills = self::selection($skills);
        if ($skills === []) {
            throw new InvalidArgumentException('Pick at least one skill.');
        }
        $order = self::shuffled($skills);
        $problems = [];
        $seen = [];
        for ($i = 0; $i < self::ROUND_LENGTH; $i++) {
            $problems[] = self::unseenProblem($order[$i % count($order)], $seen);
        }
        return self::shuffled($problems);
    }

    /**
     * Numbers for a divisibility worksheet: $count different ones, about half
     * of them divisible, shuffled.
     * @return array<int,array{number:int,divisible:bool}>
     */
    public static function divisibilityNumbers(string $skill, int $count): array {
        $divisor = (int)(self::SKILLS[$skill]['divisor'] ?? 0);
        if ($divisor < 2) {
            throw new InvalidArgumentException($skill . ' is not a divisibility skill.');
        }
        $yes = intdiv($count, 2) + ($count % 2 === 1 ? self::r(0, 1) : 0);
        return self::divisibilityMix($divisor, $count, $yes);
    }

    private static function divisibilityMix(int $divisor, int $count, int $yesCount): array {
        $numbers = [];
        for ($i = 0; $i < $count; $i++) {
            for ($try = 0; ; $try++) {
                $n = self::divisibilityNumber($divisor, $i < $yesCount);
                if (!isset($numbers[$n]) || $try >= 40) {
                    break;
                }
            }
            $numbers[$n] = ['number' => $n, 'divisible' => $n % $divisor === 0];
        }
        return self::shuffled($numbers);
    }

    /**
     * A number of 2 to 5 digits that $divisor does or does not divide. The
     * ones it does not divide are near misses, the kind the trick is for:
     * multiples of 3 that are not multiples of 9, even numbers 4 does not
     * divide, for 6 both odd multiples of 3 and even non-multiples, and the
     * like for 8, 12 and 15.
     */
    private static function divisibilityNumber(int $divisor, bool $divisible): int {
        $roll = self::r(1, 20);
        $digits = $roll <= 4 ? 2 : ($roll <= 13 ? 3 : ($roll <= 18 ? 4 : 5));
        $low = 10 ** ($digits - 1);
        $high = 10 ** $digits - 1;
        $n = $divisor * self::r(intdiv($low, $divisor) + 1, intdiv($high, $divisor) - 1);
        if ($divisible) {
            return $n;
        }
        switch ($divisor) {
            case 9:
                return self::r(1, 2) === 1 ? $n + 3 * self::r(1, 2) : $n + [1, 2, 4, 5, 7, 8][self::r(0, 5)];
            case 6:
                return self::r(1, 2) === 1 ? $n + 3 : $n + 2 * self::r(1, 2);
            case 4:
                return self::r(1, 4) === 1 ? $n + 1 + 2 * self::r(0, 1) : $n + 2;
            case 8:         // mostly multiples of 4 that 8 does not divide
                return self::r(1, 4) === 1 ? $n + 2 + 4 * self::r(0, 1) : $n + 4;
            case 12:        // passes the test for 3 but not for 4, or the other way round
                return self::r(1, 2) === 1 ? $n + 3 * self::r(1, 3) : $n + 4 * self::r(1, 2);
            case 15:        // ends in 0 or 5 but fails the test for 3, or the other way round
                return self::r(1, 2) === 1 ? $n + 5 * self::r(1, 2) : $n + 3 * self::r(1, 4);
            default:
                return $n + self::r(1, $divisor - 1);
        }
    }

    /** A divisibility problem: GRID_SIZE numbers of which one, two or three are divisible. */
    private static function gridProblem(string $skill): array {
        $divisor = (int)self::SKILLS[$skill]['divisor'];
        $mix = self::divisibilityMix($divisor, self::GRID_SIZE, self::r(1, self::GRID_SIZE - 1));
        $right = [];
        foreach ($mix as $i => $entry) {
            if ($entry['divisible']) {
                $right[] = $i + 1;
            }
        }
        $numbers = array_column($mix, 'number');
        return [
            'skill' => $skill,
            'type' => 'pick',
            'prompt' => 'Which of these are divisible by ' . $divisor . '?',
            'numbers' => $numbers,
            'choices' => array_map([self::class, 'formatNumber'], $numbers),
            'answer' => implode(',', $right),
        ];
    }

    // ---- writing numbers ------------------------------------------------------

    /** 12048 -> "12,048"; "2600.5" -> "2,600.5". How numbers are printed in a problem. */
    public static function formatNumber($number): string {
        if (str_contains((string)$number, '/')) {      // a fraction is printed as it is
            return (string)$number;
        }
        $parts = explode('.', (string)$number, 2);
        return number_format((int)$parts[0]) . (isset($parts[1]) ? '.' . $parts[1] : '');
    }

    /** $digits with the decimal point $places from the right, exactly: (35, 3) -> "0.035", (47, -2) -> "4700". */
    public static function decimalString(int $digits, int $places): string {
        if ($places <= 0) {
            return (string)($digits * 10 ** -$places);
        }
        $s = str_pad((string)$digits, $places + 1, '0', STR_PAD_LEFT);
        $frac = rtrim(substr($s, -$places), '0');
        return substr($s, 0, -$places) . ($frac === '' ? '' : '.' . $frac);
    }

    /** A type-the-answer problem. $answer is a whole number or a decimalString(). */
    private static function numberProblem(string $prompt, $answer): array {
        $problem = ['type' => 'number', 'prompt' => $prompt, 'answer' => (string)$answer];
        if (str_contains((string)$answer, '/')) {
            $problem['input'] = 'fraction';        // the page gives a keyboard with a "/" on it
        }
        return $problem;
    }

    // ---- one generator per skill ----------------------------------------------
    // Each makes what its trick page's practice grid holds; the page's "super
    // speed tip" variant turns up as a minority.

    // ---- Level 0: the facts to 12 ----

    // ---- make 10, make 100, add and subtract 9 ----

    /** 7 + ? = 10. */
    private static function gen_make_10(): array {
        $a = self::r(1, 9);
        return self::numberProblem($a . ' + ? = 10', 10 - $a);
    }

    /** 64 + ? = 100; about one in four a multiple of 5. */
    private static function gen_make_100(): array {
        $a = self::r(1, 4) === 1 ? 5 * self::r(1, 19) : self::r(11, 99);
        return self::numberProblem($a . ' + ? = 100', 100 - $a);
    }

    /** 47 + 9. */
    private static function gen_add_9(): array {
        $n = self::r(3, 99);
        return self::numberProblem($n . ' + 9', $n + 9);
    }

    /** 53 − 9. */
    private static function gen_subtract_9(): array {
        $n = self::r(11, 100);
        return self::numberProblem($n . ' − 9', $n - 9);
    }

    /** 130 ÷ 5 = 26, and about one in five that does not come out whole: 43 ÷ 5 = 8.6. */
    private static function gen_divide_5(): array {
        if (self::r(1, 5) === 1) {
            do {
                $n = self::r(11, 99);
            } while ($n % 5 === 0);
            return self::numberProblem($n . ' ÷ 5', intdiv(2 * $n, 10) . '.' . ((2 * $n) % 10));
        }
        $n = 5 * (self::r(1, 3) === 1 ? self::r(101, 399) : self::r(13, 99));
        return self::numberProblem(self::formatNumber($n) . ' ÷ 5', intdiv($n, 5));
    }

    /** 47 × 101 = 4,747; about one in five three digits: 123 × 101 = 12,423. */
    private static function gen_times_101(): array {
        $n = self::r(1, 5) === 1 ? self::r(101, 999) : self::r(11, 99);
        return self::numberProblem($n . ' × 101', $n * 101);
    }

    /** 347 × 1,001 = 347,347; about one in three two digits: 47 × 1,001 = 47,047. */
    private static function gen_times_1001(): array {
        $n = self::r(1, 3) === 1 ? self::r(11, 99) : self::r(101, 999);
        return self::numberProblem($n . ' × 1,001', $n * 1001);
    }

    /** 31² − 30², 31² − 29², and about three in ten whose sum is a round number: 55² − 45². */
    private static function gen_difference_squares(): array {
        $roll = self::r(1, 10);
        if ($roll <= 4) {
            $b = self::r(11, 60);
            $a = $b + 1;
        } elseif ($roll <= 7) {
            $b = self::r(9, 59);
            $a = $b + 2;
        } else {
            $sum = [40, 50, 60, 80, 100][self::r(0, 4)];
            $gap = [2, 4, 6, 10][self::r(0, 3)];
            $a = intdiv($sum + $gap, 2);
            $b = intdiv($sum - $gap, 2);
        }
        return self::numberProblem($a . '² − ' . $b . '²', ($a - $b) * ($a + $b));
    }

    /** 1 + 2 + 3 + … + 20 = 210; about one in five to a round number up to 100. */
    private static function gen_triangular(): array {
        $n = self::r(1, 5) === 1 ? 10 * self::r(4, 10) : self::r(6, 30);
        return self::numberProblem('1 + 2 + 3 + … + ' . $n, intdiv($n * ($n + 1), 2));
    }

    /** One of the numbers of a fact, 1 to 12; mostly 2 and up, since anything with a 1 is no work. */
    private static function factNumber(): int {
        return self::r(1, 12) === 1 ? 1 : self::r(2, 12);
    }

    /** 7 + 8, both from 1 to 12. */
    private static function gen_add_facts(): array {
        $a = self::factNumber();
        $b = self::factNumber();
        return self::numberProblem($a . ' + ' . $b, $a + $b);
    }

    /** 15 − 8: an addition fact undone, so the number taken away and the answer are both 1 to 12. */
    private static function gen_subtract_facts(): array {
        $a = self::factNumber();
        $b = self::factNumber();
        return self::numberProblem(($a + $b) . ' − ' . $b, $a);
    }

    /** 7 × 8, both from 1 to 12. */
    private static function gen_times_tables(): array {
        $a = self::factNumber();
        $b = self::factNumber();
        return self::numberProblem($a . ' × ' . $b, $a * $b);
    }

    /** 56 ÷ 8: a times-table fact undone, so the divisor and the answer are both 1 to 12. */
    private static function gen_divide_facts(): array {
        $a = self::factNumber();
        $b = self::factNumber();
        return self::numberProblem(($a * $b) . ' ÷ ' . $b, $a);
    }

    /** 7², from 1² to 12². */
    private static function gen_squares_12(): array {
        $n = self::factNumber();
        return self::numberProblem($n . '²', $n * $n);
    }

    /** 14², from 2² to 20²; two times in three one of 11² to 20². */
    private static function gen_squares_20(): array {
        $n = self::r(1, 3) === 1 ? self::r(2, 10) : self::r(11, 20);
        return self::numberProblem($n . '²', $n * $n);
    }

    /** 47 × 100, and about one time in three zeros on both sides: 40 × 300. */
    private static function gen_times_10s(): array {
        if (self::r(1, 3) === 1) {
            $zerosA = self::r(1, 3);
            $a = self::r(2, 9) * 10 ** $zerosA;
            $b = self::r(2, 9) * 10 ** self::r(0, min(2, 4 - $zerosA));
            if (self::r(1, 2) === 1) {
                [$a, $b] = [$b, $a];
            }
            return self::numberProblem(self::formatNumber($a) . ' × ' . self::formatNumber($b), $a * $b);
        }
        $power = 10 ** self::r(1, 3);
        $a = self::r(1, 5) === 1 ? self::r(1, 9) * 10 ** self::r(1, 2) : self::r(2, 99);
        return self::numberProblem(self::formatNumber($a) . ' × ' . $power, $a * $power);
    }

    /** 3.47 × 10, 0.07 × 100, 2.6 × 1000. */
    private static function gen_decimal_times_10s(): array {
        $places = self::r(1, 3);
        do {
            $digits = self::r(1, $places === 3 ? 9999 : 999);
        } while ($digits % 10 === 0);
        $hops = self::r(1, 3);
        return self::numberProblem(
            self::formatNumber(self::decimalString($digits, $places)) . ' × ' . 10 ** $hops,
            self::decimalString($digits, $places - $hops)
        );
    }

    /** 470 ÷ 10, 26 ÷ 100, 3.6 ÷ 10: the answer is often a decimal. */
    private static function gen_divide_10s(): array {
        $roll = self::r(1, 20);
        if ($roll <= 5) {                       // a decimal to start with
            do {
                $digits = self::r(1, 999);
            } while ($digits % 10 === 0);
            $hops = self::r(1, 2);
            return self::numberProblem(
                self::formatNumber(self::decimalString($digits, 1)) . ' ÷ ' . 10 ** $hops,
                self::decimalString($digits, 1 + $hops)
            );
        }
        $dividend = $roll <= 12 ? self::r(1, 99) * 10 ** self::r(1, 3) : self::r(1, 999);
        $hops = self::r(1, 3);
        return self::numberProblem(self::formatNumber($dividend) . ' ÷ ' . 10 ** $hops, self::decimalString($dividend, $hops));
    }

    /** 45 × 45, from 15 to 125. */
    private static function gen_square_5(): array {
        $n = 10 * self::r(1, 12) + 5;
        return self::numberProblem($n . ' × ' . $n, $n * $n);
    }

    /** 48 × 5; about one time in three a three- or four-digit number. */
    private static function gen_even_times_5(): array {
        $roll = self::r(1, 15);
        $n = 2 * ($roll <= 10 ? self::r(6, 49) : ($roll <= 14 ? self::r(51, 499) : self::r(501, 2499)));
        return self::numberProblem(self::formatNumber($n) . ' × 5', $n * 5);
    }

    /** 43 × 47, 91 × 99. */
    private static function gen_tens_same_ones_10(): array {
        $tens = 10 * self::r(1, 9);
        $ones = self::r(1, 9);
        $a = $tens + $ones;
        $b = $tens + 10 - $ones;
        return self::numberProblem($a . ' × ' . $b, $a * $b);
    }

    /**
     * 2,412 ÷ 4: a dividend put together from chunks that each divide evenly
     * (24 | 12), so the quotient is the chunks' answers side by side, each
     * after the first as wide as its chunk (6 | 03).
     */
    private static function gen_chunk_division(): array {
        $divisor = self::r(2, 9);
        $dividend = '';
        $quotient = '';
        do {
            $first = $dividend === '';
            $q = (!$first && !str_contains($dividend, '0') && self::r(1, 8) === 1) ? 0 : self::r(1, 9);
            $chunk = (string)($q * $divisor);
            $dividend .= $chunk;
            $quotient .= $first ? (string)$q : str_pad((string)$q, strlen($chunk), '0', STR_PAD_LEFT);
            $length = strlen($dividend);
        } while ($length < 3 || ($length < 4 && self::r(1, 2) === 1));
        return self::numberProblem(self::formatNumber($dividend) . ' ÷ ' . $divisor, $quotient);
    }

    /** 43 × 11, with and without a carry; about one time in five three digits: 132 × 11. */
    private static function gen_times_11(): array {
        $threeDigits = self::r(1, 5) === 1;
        do {
            $n = $threeDigits ? self::r(101, 999) : self::r(12, 99);
        } while ($n % 10 === 0);
        return self::numberProblem($n . ' × 11', $n * 11);
    }

    // ---- fractions and decimals ----

    /**
     * A proper fraction in lowest terms whose decimal ends: [numerator, denominator].
     * Mostly halves, quarters, fifths, eighths and tenths; one time in $rare
     * twentieths or twenty-fifths.
     */
    private static function endingFraction(int $rare): array {
        $denominator = self::r(1, $rare) === 1 ? [20, 25][self::r(0, 1)] : [2, 4, 4, 5, 5, 8, 8, 10, 10][self::r(0, 8)];
        do {
            $numerator = self::r(1, $denominator - 1);
            $a = $numerator;
            $b = $denominator;
            while ($b !== 0) {
                [$a, $b] = [$b, $a % $b];
            }
        } while ($a !== 1);
        return [$numerator, $denominator];
    }

    /** The decimal of a fraction endingFraction() made: (3, 8) -> "0.375". */
    private static function decimalOf(int $numerator, int $denominator): string {
        return self::decimalString(intdiv($numerator * 1000, $denominator), 3);
    }

    /** "3/4 as a decimal" -> 0.75. */
    private static function gen_fraction_to_decimal(): array {
        [$n, $d] = self::endingFraction(6);
        return self::numberProblem($n . '/' . $d . ' as a decimal', self::decimalOf($n, $d));
    }

    /** "0.75 as a fraction" -> 3/4, in lowest terms. */
    private static function gen_decimal_to_fraction(): array {
        [$n, $d] = self::endingFraction(8);
        return self::numberProblem(self::decimalOf($n, $d) . ' as a fraction', $n . '/' . $d);
    }

    // ---- Set 2 ----

    /** 298 + 457, 503 − 198: one number is just under a round one. */
    private static function gen_round_fix(): array {
        $roll = self::r(1, 20);
        if ($roll <= 8) {                       // 39, 48
            $round = 10 * self::r(2, 9);
            $other = self::r(21, 160);
        } elseif ($roll <= 18) {                // 98, 199, 297
            $round = 100 * self::r(1, 9);
            $other = self::r(120, 899);
        } else {                                // 998, 1,998
            $round = 1000 * self::r(1, 3);
            $other = self::r(1100, 4999);
        }
        $near = $round - (($round >= 100 && self::r(1, 6) === 1) ? self::r(4, 5) : self::r(1, 3));
        if (self::r(1, 2) === 1) {
            [$a, $b] = self::r(1, 3) === 1 ? [$near, $other] : [$other, $near];
            return self::numberProblem(self::formatNumber($a) . ' + ' . self::formatNumber($b), $a + $b);
        }
        if ($other <= $near) {
            $other += $round;
        }
        return self::numberProblem(self::formatNumber($other) . ' − ' . self::formatNumber($near), $other - $near);
    }

    /** 1,000 − 637; sometimes from 100, 10,000 or 100,000, sometimes a number ending in zero. */
    private static function gen_subtract_1000(): array {
        $roll = self::r(1, 20);
        if ($roll <= 11) {
            [$from, $n] = [1000, self::r(11, 989)];
        } elseif ($roll <= 13) {
            [$from, $n] = [100, self::r(11, 89)];
        } elseif ($roll <= 15) {
            [$from, $n] = [1000, 10 * self::r(11, 98)];
        } elseif ($roll <= 19) {
            [$from, $n] = [10000, self::r(101, 9899)];
        } else {
            [$from, $n] = [100000, self::r(10001, 98999)];
        }
        return self::numberProblem(self::formatNumber($from) . ' − ' . self::formatNumber($n), $from - $n);
    }

    /** 16 × 35: an even number times one that ends in 5. */
    private static function gen_double_halve(): array {
        $b = [15, 25, 35, 45, 15, 25, 35, 45, 55, 75][self::r(0, 9)];
        do {
            $a = 2 * (self::r(1, 4) === 1 ? self::r(15, 24) : self::r(3, 14));
        } while ($a % 10 === 0);
        return self::numberProblem($a . ' × ' . $b, $a * $b);
    }

    /** 37 × 4, 26 × 8, 364 ÷ 4, 600 ÷ 8. */
    private static function gen_times_4_8(): array {
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(1, 5) === 1 ? 5 * self::r(21, 50) : self::r(13, 99);
                return self::numberProblem($n . ' × 4', $n * 4);
            case 2:
                $n = self::r(1, 6) === 1 ? 125 : self::r(12, 65);
                return self::numberProblem($n . ' × 8', $n * 8);
            case 3:
                $q = self::r(1, 4) === 1 ? 5 * self::r(21, 70) : self::r(13, 99);
                return self::numberProblem(self::formatNumber($q * 4) . ' ÷ 4', $q);
            default:
                $q = self::r(1, 4) === 1 ? 5 * self::r(11, 60) : self::r(11, 60);
                return self::numberProblem(self::formatNumber($q * 8) . ' ÷ 8', $q);
        }
    }

    /** 9 × 37, 99 × 7, 46 × 99, 999 × 8. */
    private static function gen_times_9_99(): array {
        $roll = self::r(1, 10);
        if ($roll <= 4) {
            [$nines, $n] = [9, self::r(1, 6) === 1 ? self::r(101, 150) : self::r(12, 99)];
        } elseif ($roll <= 8) {
            [$nines, $n] = [99, self::r(1, 3) === 1 ? self::r(3, 9) : self::r(11, 65)];
        } else {
            [$nines, $n] = [999, self::r(3, 30)];
        }
        $prompt = self::r(1, 3) === 1 ? $n . ' × ' . $nines : $nines . ' × ' . $n;
        return self::numberProblem($prompt, $nines * $n);
    }

    /** 36 × 25, 13 × 25 (a leftover), 14 × 50, 300 ÷ 25, 1,200 ÷ 50. */
    private static function gen_times_25_50(): array {
        $roll = self::r(1, 20);
        if ($roll <= 8) {
            $n = 4 * self::r(2, 22);
            return self::numberProblem($n . ' × 25', $n * 25);
        }
        if ($roll <= 11) {
            do {
                $n = self::r(9, 39);
            } while ($n % 4 === 0);
            return self::numberProblem($n . ' × 25', $n * 25);
        }
        if ($roll <= 15) {
            $n = self::r(12, 68);
            return self::numberProblem($n . ' × 50', $n * 50);
        }
        $divisor = $roll <= 18 ? 25 : 50;
        $q = self::r(6, 48);
        return self::numberProblem(self::formatNumber($q * $divisor) . ' ÷ ' . $divisor, $q);
    }

    /** 18 × 15; mostly even numbers, now and then an odd or a big one. */
    private static function gen_times_15(): array {
        $roll = self::r(1, 12);
        $n = $roll <= 7 ? 2 * self::r(3, 24) : ($roll <= 10 ? self::r(7, 25) : (self::r(1, 2) === 1 ? 2 * self::r(26, 60) : 10 * self::r(12, 24)));
        return self::numberProblem($n . ' × 15', $n * 15);
    }

    /** 12 × 14; now and then 12 × 75, 125 or 250. */
    private static function gen_times_12(): array {
        if (self::r(1, 8) === 1) {
            $n = [75, 125, 250][self::r(0, 2)];
        } else {
            do {
                $n = self::r(13, 65);
            } while ($n % 10 === 0);
        }
        return self::numberProblem('12 × ' . $n, 12 * $n);
    }

    /** 37 × 77, 82 × 22: the mirror image of tens_same_ones_10. */
    private static function gen_ones_same_tens_10(): array {
        $ones = self::r(1, 9);
        $tens = self::r(1, 9);
        $a = 10 * $tens + $ones;
        $b = 10 * (10 - $tens) + $ones;
        return self::numberProblem($a . ' × ' . $b, $a * $b);
    }

    /** 19 × 21, 48 × 52, 24 × 26: the same distance either side of a number that is easy to square. */
    private static function gen_middle_number(): array {
        $roll = self::r(1, 12);
        if ($roll <= 2) {                       // around a number that ends in 5
            $middle = 10 * self::r(1, 4) + 5;
            $distance = 1;
        } else {
            $middle = $roll === 3 ? 200 : 10 * self::r(2, 10);
            $distance = self::r(1, 4) === 1 ? self::r(4, 5) : self::r(1, 3);
        }
        return self::numberProblem(($middle - $distance) . ' × ' . ($middle + $distance), $middle * $middle - $distance * $distance);
    }

    /** 53², 46²; about one time in five more than 9 away (a carry). */
    private static function gen_squares_near_50(): array {
        $distance = self::r(1, 5) === 1 ? self::r(11, 14) : self::r(1, 9);
        $n = self::r(1, 2) === 1 ? 50 + $distance : 50 - $distance;
        return self::numberProblem($n . '²', $n * $n);
    }

    /** 97², 108²; about one time in five more than 9 away (a carry). */
    private static function gen_squares_near_100(): array {
        $distance = self::r(1, 5) === 1 ? self::r(11, 13) : self::r(1, 9);
        $n = self::r(1, 2) === 1 ? 100 + $distance : 100 - $distance;
        return self::numberProblem($n . '²', $n * $n);
    }

    /** 96 × 97, 99 × 88; about one time in three both above 100: 103 × 104. */
    private static function gen_near_100(): array {
        do {
            $da = self::r(1, 8) === 1 ? self::r(10, 12) : self::r(1, 9);
            $db = self::r(1, min(9, intdiv(99, $da)));
        } while ($da === $db);
        if (self::r(1, 2) === 1) {
            [$da, $db] = [$db, $da];
        }
        $sign = (self::r(1, 3) === 1 && $da < 10 && $db < 10) ? 1 : -1;
        $a = 100 + $sign * $da;
        $b = 100 + $sign * $db;
        return self::numberProblem($a . ' × ' . $b, $a * $b);
    }

    /** 31², 29²: one step from a square that ends in 0; about one time in three from one that ends in 5 (26²). */
    private static function gen_next_square(): array {
        if (self::r(1, 3) === 1) {
            $n = 10 * self::r(1, 4) + 5 + (self::r(1, 2) === 1 ? 1 : -1);
        } else {
            $n = 10 * self::r(1, 10) + (self::r(1, 2) === 1 ? 1 : -1);
            if ($n < 11) {
                $n = 11;
            }
        }
        return self::numberProblem($n . '²', $n * $n);
    }

    /** 13 × 14, 19 × 19. */
    private static function gen_teens(): array {
        $a = self::r(12, 19);
        $b = self::r(12, 19);
        return self::numberProblem($a . ' × ' . $b, $a * $b);
    }

    /** 234 × 11; about half need a carry. */
    private static function gen_times_11_3digit(): array {
        $wantCarry = self::r(1, 2) === 1;
        do {
            $n = self::r(112, 999);
            $h = intdiv($n, 100);
            $t = intdiv($n, 10) % 10;
            $o = $n % 10;
            $carries = $h + $t >= 10 || $t + $o >= 10;
        } while ($carries !== $wantCarry);
        return self::numberProblem($n . ' × 11', $n * 11);
    }

    /** "Digit root of 2,574": the answer is one digit, 0 to 8 (a 9 counts as 0). */
    private static function gen_digit_root(): array {
        $roll = self::r(1, 20);
        $digits = $roll <= 5 ? 2 : ($roll <= 12 ? 3 : ($roll <= 17 ? 4 : 5));
        $n = self::r(10 ** ($digits - 1) + 1, 10 ** $digits - 1);
        return self::numberProblem('Digit root of ' . self::formatNumber($n), $n % 9);
    }

    /** "Last digit of 37 × 48"; about one time in five a sum: "Last digit of 219 + 384". */
    private static function gen_last_digit(): array {
        if (self::r(1, 5) === 1) {
            $a = self::r(101, 999);
            $b = self::r(101, 999);
            return self::numberProblem('Last digit of ' . $a . ' + ' . $b, ($a + $b) % 10);
        }
        do {
            $a = self::r(1, 6) === 1 ? self::r(101, 250) : self::r(12, 99);
            $b = self::r(12, 99);
        } while ($a % 10 === 0 || $b % 10 === 0);
        return self::numberProblem('Last digit of ' . $a . ' × ' . $b, ($a * $b) % 10);
    }

    /** 8% of 50, 16% of 25, 12% of 75, 35% of 20: easy once the two numbers are swapped. */
    private static function gen_percent_swap(): array {
        $roll = self::r(1, 10);
        do {
            if ($roll <= 4) {
                [$of, $percent] = [50, 2 * self::r(1, 49)];
            } elseif ($roll <= 7) {
                [$of, $percent] = [25, 4 * self::r(1, 24)];
            } elseif ($roll <= 9) {
                [$of, $percent] = [75, 4 * self::r(1, 11)];
            } else {
                [$of, $percent] = [20, 5 * (2 * self::r(1, 9) + 1)];
            }
        } while ($percent % 10 === 0);
        return self::numberProblem($percent . '% of ' . $of, intdiv($percent * $of, 100));
    }

    /** 10% of 250, 5% of 80, 20% of 35, 15% of 40, 30% of 70, 1% of 700, 11% of 300: always a whole number. */
    private static function gen_percent_10(): array {
        $roll = self::r(1, 17);
        if ($roll <= 3) {
            [$percent, $of] = [10, self::r(1, 4) === 1 ? 100 * self::r(11, 30) : 10 * self::r(3, 99)];
        } elseif ($roll <= 6) {
            [$percent, $of] = [5, 20 * self::r(2, 40)];
        } elseif ($roll <= 9) {
            [$percent, $of] = [20, 5 * self::r(5, 40)];
        } elseif ($roll <= 12) {
            [$percent, $of] = [15, 20 * self::r(1, 15)];
        } elseif ($roll <= 15) {
            [$percent, $of] = [[30, 40, 60, 70][self::r(0, 3)], 10 * self::r(2, 12)];
        } elseif ($roll === 16) {
            [$percent, $of] = [1, 100 * self::r(2, 30)];
        } else {
            [$percent, $of] = [11, 100 * self::r(2, 9)];
        }
        return self::numberProblem($percent . '% of ' . self::formatNumber($of), intdiv($percent * $of, 100));
    }
}
