<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';

/**
 * First Grade Lightning: the levels, and the problems made for them.
 *
 * The Lightning Skills Game of a first grader: counting, and adding and
 * taking away within 20, one pattern to a level. It is a course like the two
 * algebra ones (AlgebraCourses, key 'lightning1', at /lightning1/), played on
 * the lightning engine and shown by the same pages, with two differences set
 * in AlgebraCourses::COURSES: a round is 6 problems, not 10, and a wrong
 * answer costs no extra time (the child just tries again). Levels open in
 * order. Every key starts with PREFIX, which no other skill's key does.
 *
 * TO ADD A LEVEL: add an entry to SKILLS (with its 'unit', one of UNITS), a
 * private static method gen_{key without the prefix}() and a
 * FirstGradeLessons entry. Never rename or reuse a key: recorded times are
 * filed under it.
 *
 * Every answer is a whole number from 0 up, typed on the number pad (a
 * problem has no 'input'). A prompt is short: a sum ("8 + 5"), a line of
 * numbers to carry on ("15, 20, 25, ?") or a few words that end in "?".
 * A level must have at least ROUND different problems.
 */
final class FirstGradeSkills {

    /** Every key starts with this, which no lightning, algebra or puzzle game skill does. */
    public const PREFIX = 'g1_';

    /** Problems in a round (AlgebraCourses::COURSES['lightning1']['round_length']). */
    public const ROUND = 6;

    /** The units, in order. Every skill names one as its 'unit'. */
    public const UNITS = [
        'counting' => 'Counting',
        'add10' => 'Adding to 10',
        'sub10' => 'Taking away to 10',
        'to20' => 'Up to 20',
        'tens' => 'Tens and ones',
    ];

    /**
     * key => what it is, in the order the levels are played.
     * 'trick' is the one thing to know, shown on the level's page.
     * @var array<string,array{unit:string,title:string,trick:string}>
     */
    public const SKILLS = [
        // ---- Counting ----
        'g1_one_more' => ['unit' => 'counting', 'title' => 'One more',
            'trick' => 'One more is the next number when you count.'],
        'g1_one_less' => ['unit' => 'counting', 'title' => 'One less',
            'trick' => 'One less is the number just before when you count.'],
        'g1_count_on' => ['unit' => 'counting', 'title' => 'What comes next',
            'trick' => 'Say the numbers out loud and keep going. After a 9 comes the next ten: 39, 40.'],
        'g1_count_back' => ['unit' => 'counting', 'title' => 'Count back',
            'trick' => 'Count backwards. Before a ten comes a 9: 50, 49.'],
        'g1_count_10s' => ['unit' => 'counting', 'title' => 'Count by 10s',
            'trick' => 'Count the tens like 1, 2, 3: ten, twenty, thirty.'],
        'g1_count_5s' => ['unit' => 'counting', 'title' => 'Count by 5s',
            'trick' => 'Counting by 5s, the numbers end in 5, then 0, then 5, then 0.'],
        'g1_count_2s' => ['unit' => 'counting', 'title' => 'Count by 2s',
            'trick' => 'Skip one number each time: 2, 4, 6, 8, 10.'],

        // ---- Adding to 10 ----
        'g1_plus_1_2' => ['unit' => 'add10', 'title' => 'Add 1 or 2',
            'trick' => 'Start at the bigger number and count on one or two more.'],
        'g1_plus_0' => ['unit' => 'add10', 'title' => 'Add 0',
            'trick' => 'Adding 0 changes nothing. Taking away 0 changes nothing.'],
        'g1_doubles' => ['unit' => 'add10', 'title' => 'Doubles',
            'trick' => 'A double is a number plus itself. Know them by heart: 2, 4, 6, 8, 10.'],
        'g1_make_10' => ['unit' => 'add10', 'title' => 'Make 10',
            'trick' => 'Use your ten fingers: the ones that are up and the ones that are down make 10.'],
        'g1_add_10' => ['unit' => 'add10', 'title' => 'Add within 10',
            'trick' => 'Start at the bigger number and count on.'],

        // ---- Taking away to 10 ----
        'g1_minus_1_2' => ['unit' => 'sub10', 'title' => 'Take away 1 or 2',
            'trick' => 'Count back one or two.'],
        'g1_from_10' => ['unit' => 'sub10', 'title' => 'Take away from 10',
            'trick' => 'Think of the pairs that make 10: 10 take away 3 is 7, because 3 and 7 make 10.'],
        'g1_subtract_10' => ['unit' => 'sub10', 'title' => 'Take away within 10',
            'trick' => 'Think adding: for 8 − 5, ask what you add to 5 to get 8.'],
        'g1_missing' => ['unit' => 'sub10', 'title' => 'The missing number',
            'trick' => 'Count up from the number you have to the total. How many did you count?'],

        // ---- Up to 20 ----
        'g1_ten_plus' => ['unit' => 'to20', 'title' => 'Ten and some more',
            'trick' => 'Ten and 6 more is sixteen: write a 1 for the ten, then the 6.'],
        'g1_doubles_20' => ['unit' => 'to20', 'title' => 'Bigger doubles',
            'trick' => 'Know them by heart: 6 + 6 = 12, 7 + 7 = 14, 8 + 8 = 16, 9 + 9 = 18, 10 + 10 = 20.'],
        'g1_near_doubles' => ['unit' => 'to20', 'title' => 'Near doubles',
            'trick' => '6 + 7 is one more than 6 + 6. Use the double, then add 1.'],
        'g1_make_a_ten' => ['unit' => 'to20', 'title' => 'Make a ten',
            'trick' => 'Fill the bigger number up to 10, then add what is left: 8 + 5 is 8 + 2 + 3.'],
        'g1_subtract_20' => ['unit' => 'to20', 'title' => 'Take away within 20',
            'trick' => 'Go down to 10 first, then take away the rest: 15 − 7 is 15 − 5 − 2.'],

        // ---- Tens and ones ----
        'g1_tens_ones' => ['unit' => 'tens', 'title' => 'Tens and ones',
            'trick' => 'The first digit says how many tens, the second how many ones: 34 is 3 tens and 4 ones.'],
        'g1_ten_more_less' => ['unit' => 'tens', 'title' => '10 more, 10 less',
            'trick' => 'Only the tens digit changes. The ones digit stays the same.'],
        'g1_add_tens' => ['unit' => 'tens', 'title' => 'Add and take away tens',
            'trick' => '30 + 40 is 3 tens and 4 tens: 7 tens, which is 70.'],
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

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** The levels in order: level 1 is $levels[0]. @return string[] skill keys */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    /** One new problem for a skill. */
    public static function problem(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no first grade level called ' . $skill . '.');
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

    /** A problem answered with a whole number on the number pad. */
    private static function num(string $prompt, int $answer): array {
        return ['type' => 'number', 'prompt' => $prompt, 'answer' => (string)$answer, 'typed' => (string)$answer];
    }

    /** "a + b", or half the time "b + a". */
    private static function sum(int $a, int $b): array {
        return self::r(1, 2) === 1 ? self::num("$a + $b", $a + $b) : self::num("$b + $a", $a + $b);
    }

    /** Three numbers in a row, $step apart, and a "?" for the fourth. */
    private static function carryOn(int $first, int $step): array {
        return self::num($first . ', ' . ($first + $step) . ', ' . ($first + 2 * $step) . ', ?', $first + 3 * $step);
    }

    // ---- Counting ---------------------------------------------------------------

    private static function gen_one_more(): array {
        $n = self::r(0, 19);
        return self::num("One more than $n?", $n + 1);
    }

    private static function gen_one_less(): array {
        $n = self::r(1, 20);
        return self::num("One less than $n?", $n - 1);
    }

    private static function gen_count_on(): array {
        // Half of them cross into the next ten.
        return self::r(1, 2) === 1 ? self::carryOn(10 * self::r(1, 10) + self::r(6, 8), 1) : self::carryOn(self::r(1, 115), 1);
    }

    private static function gen_count_back(): array {
        return self::r(1, 2) === 1 ? self::carryOn(10 * self::r(1, 11) + self::r(1, 2), -1) : self::carryOn(self::r(4, 100), -1);
    }

    private static function gen_count_10s(): array {
        return self::r(1, 4) === 1 ? self::carryOn(10 * self::r(4, 12), -10) : self::carryOn(10 * self::r(0, 9), 10);
    }

    private static function gen_count_5s(): array {
        return self::carryOn(5 * self::r(0, 17), 5);
    }

    private static function gen_count_2s(): array {
        return self::carryOn(2 * self::r(0, 12), 2);
    }

    // ---- Adding to 10 -----------------------------------------------------------

    private static function gen_plus_1_2(): array {
        return self::sum(self::r(1, 8), self::r(1, 2));
    }

    private static function gen_plus_0(): array {
        $n = self::r(1, 10);
        return self::r(1, 3) === 1 ? self::num("$n − 0", $n) : self::sum($n, 0);
    }

    private static function gen_doubles(): array {
        $n = self::r(1, 5);
        return self::r(1, 2) === 1 ? self::num("$n + $n", 2 * $n) : self::num("Double $n?", 2 * $n);
    }

    private static function gen_make_10(): array {
        $n = self::r(0, 10);
        return self::r(1, 2) === 1 ? self::num("$n + ? = 10", 10 - $n) : self::num("? + $n = 10", 10 - $n);
    }

    private static function gen_add_10(): array {
        $a = self::r(2, 7);
        return self::sum($a, self::r(2, 10 - $a));
    }

    // ---- Taking away to 10 ------------------------------------------------------

    private static function gen_minus_1_2(): array {
        $b = self::r(1, 2);
        $a = self::r($b, 10);
        return self::num("$a − $b", $a - $b);
    }

    private static function gen_from_10(): array {
        $b = self::r(0, 10);
        return self::num("10 − $b", 10 - $b);
    }

    private static function gen_subtract_10(): array {
        $a = self::r(4, 9);
        $b = self::r(3, $a);
        return self::num("$a − $b", $a - $b);
    }

    private static function gen_missing(): array {
        $total = self::r(3, 10);
        $have = self::r(1, $total - 1);
        switch (self::r(1, 3)) {
            case 1:
                return self::num("? + $have = $total", $total - $have);
            case 2:
                return self::num("$total − ? = $have", $total - $have);
            default:
                return self::num("$have + ? = $total", $total - $have);
        }
    }

    // ---- Up to 20 ---------------------------------------------------------------

    private static function gen_ten_plus(): array {
        return self::sum(10, self::r(1, 10));
    }

    private static function gen_doubles_20(): array {
        $n = self::r(6, 10);
        return self::r(1, 2) === 1 ? self::num("$n + $n", 2 * $n) : self::num("Double $n?", 2 * $n);
    }

    private static function gen_near_doubles(): array {
        $n = self::r(3, 9);
        return self::sum($n, $n + 1);
    }

    private static function gen_make_a_ten(): array {
        // The bigger number is 7, 8 or 9, and the sum is past 10.
        $a = self::r(7, 9);
        do {
            $b = self::r(11 - $a, 9);
        } while (abs($a - $b) <= 1 && $a < 9);      // leave the doubles and near doubles to their own levels
        return self::sum($a, $b);
    }

    private static function gen_subtract_20(): array {
        $a = self::r(11, 18);
        $b = self::r($a - 9, 9);
        return self::num("$a − $b", $a - $b);
    }

    // ---- Tens and ones ----------------------------------------------------------

    private static function gen_tens_ones(): array {
        $tens = self::r(1, 9);
        $ones = self::r(1, 9);
        switch (self::r(1, 3)) {
            case 1:
                return self::num(10 * $tens . " + $ones", 10 * $tens + $ones);
            case 2:
                return self::num(($tens === 1 ? '1 ten' : "$tens tens") . ' and ' . ($ones === 1 ? '1 one' : "$ones ones"), 10 * $tens + $ones);
            default:
                return self::num('How many tens in ' . (10 * $tens + $ones) . '?', $tens);
        }
    }

    private static function gen_ten_more_less(): array {
        $n = self::r(11, 89);
        return self::r(1, 2) === 1 ? self::num("10 more than $n?", $n + 10) : self::num("10 less than $n?", $n - 10);
    }

    private static function gen_add_tens(): array {
        $a = self::r(1, 8);
        $b = self::r(1, 9 - $a);
        return self::r(1, 3) === 1
            ? self::num(10 * ($a + $b) . ' − ' . 10 * $b, 10 * $a)
            : self::num(10 * $a . ' + ' . 10 * $b, 10 * ($a + $b));
    }
}
