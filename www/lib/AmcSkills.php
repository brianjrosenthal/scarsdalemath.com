<?php
declare(strict_types=1);

require_once __DIR__ . '/PuzzleGameSkills.php';

/**
 * The Puzzle Game's "AMC 8–10" curriculum: levels in the style of the AMC 8
 * and AMC 10 contests, for the older grades (PuzzleGameSkills::CURRICULA).
 * Every problem is our own; none is taken from a contest.
 *
 * The levels are in STAGES, each pitched like a stretch of the tests
 * (Foundations = AMC 8 questions 1-10, Core = 11-20, ...). A stage ends with
 * a "mixed set": problems drawn from all the stage's levels, with five
 * answers to choose from as on the real test and one try at each. Within a
 * stage the levels open in order; a stage's mixed set can be tried at any
 * time, and passing it opens the next stage (applyStages()).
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
    ];

    /**
     * key => what it is, in the order the levels are played. 'cat' is the
     * heading it is listed under (CATEGORIES); 'mixed' marks a stage's mixed
     * set, which comes last in its stage; 'trick' is the one thing to know.
     * @var array<string,array{stage:int,cat:string,title:string,trick:string,mixed?:bool}>
     */
    public const SKILLS = [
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
    ];

    /** The headings a stage's levels are listed under. */
    public const CATEGORIES = [
        'arithmetic' => 'Arithmetic and number sense', 'numbers' => 'Number theory', 'algebra' => 'Algebra', 'geometry' => 'Geometry',
        'counting' => 'Counting', 'probability' => 'Probability', 'logic' => 'Logic', 'mixed' => 'Mixed set',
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

    private static function f(string $prompt, int $top, int $bottom): array {
        return PuzzleGameSkills::fraction($prompt, $top, $bottom);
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
     * Which levels a person may play, given which they have done. $progress
     * is LightningManagement::progressThrough() over levels(): this rewrites
     * each level's 'open' and the 'current' level for a curriculum in stages.
     *   - A level done is open (to play again).
     *   - Every mixed set is open: passing one opens the stage after it, so
     *     someone strong can skip ahead.
     *   - A stage is open when it is the first, or the mixed set before it is
     *     done. In an open stage the first level not done is open.
     * 'current' is where to go next: the first level not done in the
     * furthest open stage (its mixed set, once all the others are done).
     */
    public static function applyStages(array $progress): array {
        $keys = self::levels();
        $done = [];
        foreach ($progress['levels'] as $i => $level) {
            $done[$keys[$i]] = $level['done'];
        }
        $stageOpen = [];
        foreach (array_keys(self::STAGES) as $stage) {
            $before = self::mixedSetOf($stage - 1);
            $stageOpen[$stage] = $stage === array_key_first(self::STAGES) || ($before !== null && !empty($done[$before]));
        }
        $firstNotDone = [];      // stage => index of its first level not done
        $current = 0;
        foreach ($keys as $i => $key) {
            $skill = self::SKILLS[$key];
            $stage = $skill['stage'];
            $open = $done[$key] || !empty($skill['mixed']);
            if (!$done[$key] && !isset($firstNotDone[$stage])) {
                $firstNotDone[$stage] = $i;
                $open = $open || $stageOpen[$stage];
            }
            $progress['levels'][$i]['open'] = $open;
        }
        foreach (array_keys(self::STAGES) as $stage) {
            if ($stageOpen[$stage] && isset($firstNotDone[$stage])) {
                $current = $firstNotDone[$stage] + 1;       // the furthest open stage with something left wins
            }
        }
        $progress['current'] = $current > 0 ? $current : count($keys) + 1;
        return $progress;
    }

    // ---- making puzzles ---------------------------------------------------------

    /** One new puzzle for a level. */
    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no level called ' . $skill . '.');
        }
        $puzzle = !empty(self::SKILLS[$skill]['mixed'])
            ? self::mixedPuzzle(self::SKILLS[$skill]['stage'])
            : self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
        $puzzle['skill'] = $skill;
        return $puzzle;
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
            $puzzle = self::{'gen_' . substr($key, strlen(self::PREFIX))}();
            $choices = self::choicesFor((string)$puzzle['answer']);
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
        ];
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

    private static function gen_compute(): array {
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(125, 999);
                $q = self::r(2, 9);
                $gap = self::pick([10, 100]);
                return self::w(number_format($n) . ' × ' . ($q + $gap) . ' − ' . number_format($n) . " × $q = ?", $n * $gap);
            case 2:
                $k = self::r(12, 89);
                return self::r(1, 2) === 1 ? self::w("99 × $k = ?", 99 * $k) : self::w("101 × $k = ?", 101 * $k);
            case 3:
                $a = self::r(11, 30);
                $b = self::r(2, 9);
                return self::w("($a + $b)² − ($a − $b)² = ?", 4 * $a * $b);
            default:
                $a = self::r(2, 9);
                $n = self::r(13, 49);
                return self::w("$a × $n + " . (10 - $a) . " × $n = ?", 10 * $n);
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
                return self::w("Two angles of a triangle are {$a}° and {$b}°. How many degrees is the exterior angle at the third corner?", $a + $b);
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
                return self::w("A rectangle is $l by $w. A triangle is drawn with two corners at the ends of one long side and its third corner somewhere on the opposite side. What is the triangle's area?", intdiv($l * $w, 2));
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
}
