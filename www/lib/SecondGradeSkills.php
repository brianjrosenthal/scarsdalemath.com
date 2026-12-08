<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';

/**
 * Second Grade Lightning: the levels, and the problems made for them.
 *
 * The Lightning Skills Game of a second grader: facts within 20 made quick,
 * adding and taking away two-digit numbers (first without regrouping, then
 * with), skip counting and place value to 1,000, the first equal groups, and
 * coins. It is a course like First Grade Lightning (AlgebraCourses, key
 * 'lightning2', at /lightning2/): rounds of 6, levels that open in order,
 * answers on the number pad. Unlike first grade a wrong answer costs a little
 * time (the course's 'penalty_ms'), since with bigger numbers guessing is
 * more tempting. Every key starts with PREFIX, which no other skill's does.
 *
 * TO ADD A LEVEL: add an entry to SKILLS (with its 'unit', one of UNITS), a
 * private static method gen_{key without the prefix}() and a
 * SecondGradeLessons entry. Never rename or reuse a key.
 *
 * Every answer is a whole number from 0 to 1,000 (a problem has no 'input').
 * A prompt is a sum, a line of numbers to carry on, or a few words ending in
 * "?" after a letter or a digit (the worksheet turns any other "?" into a
 * blank). A level must have at least ROUND different problems.
 */
final class SecondGradeSkills {

    public const PREFIX = 'g2_';

    /** Problems in a round (AlgebraCourses::COURSES['lightning2']['round_length']). */
    public const ROUND = 6;

    /** The units, in order. Every skill names one as its 'unit'. */
    public const UNITS = [
        'facts' => 'Facts to 20',
        'tens' => 'Tens and ones',
        'two_digit' => 'Two-digit numbers',
        'counting' => 'Counting to 1,000',
        'groups' => 'Equal groups',
        'money' => 'Coins',
    ];

    /** @var array<string,array{unit:string,title:string,trick:string}> */
    public const SKILLS = [
        // ---- Facts to 20 ----
        'g2_add_20' => ['unit' => 'facts', 'title' => 'Add within 20',
            'trick' => 'Make a ten first: 8 + 6 is 8 + 2 + 4.'],
        'g2_sub_20' => ['unit' => 'facts', 'title' => 'Take away within 20',
            'trick' => 'Think adding: for 14 − 6, ask what you add to 6 to get 14.'],
        'g2_missing_20' => ['unit' => 'facts', 'title' => 'The missing number',
            'trick' => 'Count up from the number you have to the total.'],
        'g2_three_numbers' => ['unit' => 'facts', 'title' => 'Add three numbers',
            'trick' => 'Look for two that make 10, or a double, and add those first.'],
        'g2_doubles_halves' => ['unit' => 'facts', 'title' => 'Doubles and halves',
            'trick' => 'Half is the other way around from double: double 7 is 14, so half of 14 is 7.'],

        // ---- Tens and ones ----
        'g2_add_tens' => ['unit' => 'tens', 'title' => 'Add tens',
            'trick' => 'Adding tens changes only the tens digit: 34 + 20 is 54.'],
        'g2_sub_tens' => ['unit' => 'tens', 'title' => 'Take away tens',
            'trick' => 'Taking away tens changes only the tens digit: 67 − 30 is 37.'],
        'g2_add_ones' => ['unit' => 'tens', 'title' => 'Add ones',
            'trick' => 'The tens stay. Just add the ones: 34 + 5 is 39.'],
        'g2_next_ten' => ['unit' => 'tens', 'title' => 'Up to the next ten',
            'trick' => 'Look at the ones digit. What does it need to make 10?'],
        'g2_to_100' => ['unit' => 'tens', 'title' => 'Make 100',
            'trick' => 'Tens that make 100 are like ones that make 10: 60 and 40, like 6 and 4.'],

        // ---- Two-digit numbers ----
        'g2_add_easy' => ['unit' => 'two_digit', 'title' => 'Add two-digit numbers',
            'trick' => 'Add the tens, add the ones, then put them together: 34 + 25 is 50 and 9.'],
        'g2_add_cross' => ['unit' => 'two_digit', 'title' => 'Add past a ten',
            'trick' => 'Go up to the next ten first, then add the rest: 47 + 8 is 47 + 3 + 5.'],
        'g2_add_regroup' => ['unit' => 'two_digit', 'title' => 'Add with a new ten',
            'trick' => 'Add the tens, then the ones. When the ones make more than 9, that is one more ten.'],
        'g2_sub_easy' => ['unit' => 'two_digit', 'title' => 'Take away two-digit numbers',
            'trick' => 'Take away the tens, then take away the ones.'],
        'g2_sub_cross' => ['unit' => 'two_digit', 'title' => 'Take away past a ten',
            'trick' => 'Go down to the ten first, then take away the rest: 52 − 7 is 52 − 2 − 5.'],
        'g2_sub_regroup' => ['unit' => 'two_digit', 'title' => 'Take away with a broken ten',
            'trick' => 'Take away the tens first, then the ones: 52 − 27 is 52 − 20, then − 7.'],

        // ---- Counting to 1,000 ----
        'g2_skip_count' => ['unit' => 'counting', 'title' => 'Skip counting',
            'trick' => 'See how much each number goes up by. Add that much again.'],
        'g2_count_100s' => ['unit' => 'counting', 'title' => 'Count by 100s',
            'trick' => 'Only the hundreds digit changes.'],
        'g2_count_back' => ['unit' => 'counting', 'title' => 'Skip counting backwards',
            'trick' => 'See how much each number goes down by. Take that much away again.'],
        'g2_hundreds' => ['unit' => 'counting', 'title' => 'Hundreds, tens and ones',
            'trick' => 'The first digit is the hundreds, the second the tens, the third the ones. No tens? Write a 0 in the middle.'],
        'g2_more_less' => ['unit' => 'counting', 'title' => '10 and 100 more or less',
            'trick' => 'For 10 more or less, change the tens digit. For 100 more or less, change the hundreds digit.'],
        'g2_compare' => ['unit' => 'counting', 'title' => 'Bigger and smaller',
            'trick' => 'Look at the hundreds first. If they are the same look at the tens, then the ones.'],

        // ---- Equal groups ----
        'g2_repeated' => ['unit' => 'groups', 'title' => 'Add the same number',
            'trick' => 'Count by that number: 5 + 5 + 5 is 5, 10, 15.'],
        'g2_groups' => ['unit' => 'groups', 'title' => 'Groups of',
            'trick' => '3 groups of 4 is 4 + 4 + 4.'],
        'g2_twos_fives_tens' => ['unit' => 'groups', 'title' => 'Twos, fives and tens',
            'trick' => 'Skip count: 6 fives is 5, 10, 15, 20, 25, 30.'],
        'g2_halves' => ['unit' => 'groups', 'title' => 'Share between two',
            'trick' => 'Half is what each gets when two share fairly. Half of 60 is 30, like half of 6 is 3.'],

        // ---- Coins ----
        'g2_coins' => ['unit' => 'money', 'title' => 'Count coins',
            'trick' => 'A quarter is 25¢, a dime 10¢, a nickel 5¢, a penny 1¢. Start with the biggest coins.'],
        'g2_change' => ['unit' => 'money', 'title' => 'Change',
            'trick' => 'Count up from the price to what you paid.'],
    ];

    /** @var ?callable(int,int):int the dice; tests swap in a seeded one */
    private static $random = null;

    public static function useRandom(?callable $random): void {
        self::$random = $random;
    }

    private static function r(int $min, int $max): int {
        return self::$random !== null ? (int)(self::$random)($min, $max) : random_int($min, $max);
    }

    private static function pick(array $items) {
        return $items[self::r(0, count($items) - 1)];
    }

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** @return string[] */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    public static function problem(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no second grade level called ' . $skill . '.');
        }
        $problem = self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
        $problem['skill'] = $skill;
        return $problem;
    }

    /** $count problems of one skill, no two the same where the skill has enough different ones. */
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

    // ---- Facts to 20 ------------------------------------------------------------

    private static function gen_add_20(): array {
        $a = self::r(3, 9);
        return self::sum($a, self::r(11 - $a, 9));         // past 10
    }

    private static function gen_sub_20(): array {
        $a = self::r(11, 18);
        $b = self::r($a - 9, 9);
        return self::num("$a − $b", $a - $b);
    }

    private static function gen_missing_20(): array {
        $total = self::r(11, 20);
        $have = self::r(max(2, $total - 10), min(10, $total - 2));
        switch (self::r(1, 3)) {
            case 1:
                return self::num("? + $have = $total", $total - $have);
            case 2:
                return self::num("$total − ? = $have", $total - $have);
            default:
                return self::num("$have + ? = $total", $total - $have);
        }
    }

    private static function gen_three_numbers(): array {
        if (self::r(1, 2) === 1) {
            // two of them make 10
            $a = self::r(1, 9);
            $numbers = [$a, 10 - $a, self::r(2, 9)];
        } else {
            $numbers = [self::r(2, 7), self::r(2, 7), self::r(2, 6)];
        }
        // in a new order
        for ($i = 2; $i > 0; $i--) {
            $j = self::r(0, $i);
            [$numbers[$i], $numbers[$j]] = [$numbers[$j], $numbers[$i]];
        }
        return self::num(implode(' + ', $numbers), array_sum($numbers));
    }

    private static function gen_doubles_halves(): array {
        $n = self::r(6, 25);
        return self::r(1, 2) === 1 ? self::num("Double $n?", 2 * $n) : self::num('Half of ' . 2 * $n . '?', $n);
    }

    // ---- Tens and ones ----------------------------------------------------------

    private static function gen_add_tens(): array {
        $n = self::r(11, 79);
        return self::sum($n, 10 * self::r(1, intdiv(99 - $n, 10)));
    }

    private static function gen_sub_tens(): array {
        $n = self::r(21, 99);
        $tens = 10 * self::r(1, intdiv($n, 10) - ($n % 10 === 0 ? 1 : 0));
        return self::num("$n − $tens", $n - $tens);
    }

    private static function gen_add_ones(): array {
        $tens = self::r(1, 9);
        $ones = self::r(1, 7);
        return self::sum(10 * $tens + $ones, self::r(1, 9 - $ones));
    }

    private static function gen_next_ten(): array {
        $tens = self::r(1, 9);
        $ones = self::r(1, 9);
        return self::r(1, 2) === 1
            ? self::num((10 * $tens + $ones) . ' + ? = ' . 10 * ($tens + 1), 10 - $ones)
            : self::num('? + ' . (10 * $tens + $ones) . ' = ' . 10 * ($tens + 1), 10 - $ones);
    }

    private static function gen_to_100(): array {
        if (self::r(1, 3) === 1) {
            $n = 5 * self::r(1, 19);
            return self::num("100 − $n", 100 - $n);
        }
        $n = self::r(1, 3) === 1 ? 5 * self::r(1, 19) : 10 * self::r(1, 9);
        return self::r(1, 2) === 1 ? self::num("$n + ? = 100", 100 - $n) : self::num("? + $n = 100", 100 - $n);
    }

    // ---- Two-digit numbers ------------------------------------------------------

    /** Two two-digit numbers whose ones add to at most 9 ($carry false) or to more ($carry true), with a sum under 100. */
    private static function addends(bool $carry): array {
        do {
            $a = self::r(11, 78);
            $b = self::r(11, 88 - $a + 10);
        } while ($a + $b > 99 || $b < 11 || $a % 10 === 0 || $b % 10 === 0 || (($a % 10 + $b % 10) > 9) !== $carry);
        return [$a, $b];
    }

    private static function gen_add_easy(): array {
        return self::sum(...self::addends(false));
    }

    private static function gen_add_cross(): array {
        $tens = self::r(1, 8);
        $ones = self::r(3, 9);
        return self::sum(10 * $tens + $ones, self::r(11 - $ones, 9));
    }

    private static function gen_add_regroup(): array {
        return self::sum(...self::addends(true));
    }

    /** A two-digit number and a smaller one to take from it; the ones must be borrowed for ($borrow true) or not. */
    private static function minuends(bool $borrow): array {
        do {
            $a = self::r(23, 99);
            $b = self::r(11, $a - 2);
        } while ($a % 10 === 0 && !$borrow || $b % 10 === 0 || (($a % 10) < ($b % 10)) !== $borrow);
        return [$a, $b];
    }

    private static function gen_sub_easy(): array {
        [$a, $b] = self::minuends(false);
        return self::num("$a − $b", $a - $b);
    }

    private static function gen_sub_cross(): array {
        $tens = self::r(2, 9);
        $ones = self::r(0, 7);
        $b = self::r($ones + 1, 9);
        return self::num((10 * $tens + $ones) . " − $b", 10 * $tens + $ones - $b);
    }

    private static function gen_sub_regroup(): array {
        [$a, $b] = self::minuends(true);
        return self::num("$a − $b", $a - $b);
    }

    // ---- Counting to 1,000 ------------------------------------------------------

    private static function gen_skip_count(): array {
        $step = self::pick([2, 5, 10, 10, 3, 4]);
        return self::carryOn(self::r(1, 150), $step);
    }

    private static function gen_count_100s(): array {
        return self::r(1, 4) === 1 ? self::carryOn(self::r(400, 999), -100) : self::carryOn(self::r(1, 690), 100);
    }

    private static function gen_count_back(): array {
        $step = self::pick([2, 5, 10, 10]);
        return self::carryOn(self::r(3 * $step, 200), -$step);
    }

    private static function gen_hundreds(): array {
        $h = self::r(1, 9);
        $t = self::r(0, 9);
        $o = self::r(0, 9);
        $n = 100 * $h + 10 * $t + $o;
        switch (self::r(1, 3)) {
            case 1:
                $parts = array_filter([100 * $h, 10 * $t, $o]);
                return count($parts) > 1 ? self::num(implode(' + ', $parts), $n) : self::num('How many hundreds in ' . $n . '?', $h);
            case 2:
                $said = [$h === 1 ? '1 hundred' : "$h hundreds"];
                if ($t > 0) {
                    $said[] = $t === 1 ? '1 ten' : "$t tens";
                }
                if ($o > 0) {
                    $said[] = $o === 1 ? '1 one' : "$o ones";
                }
                return self::num(implode(', ', $said), $n);
            default:
                return self::r(1, 2) === 1 ? self::num("How many tens in the tens place of $n?", $t) : self::num("How many hundreds in $n?", $h);
        }
    }

    private static function gen_more_less(): array {
        $n = self::r(110, 889);
        [$amount, $way] = self::pick([[10, 'more'], [10, 'less'], [100, 'more'], [100, 'less']]);
        return self::num("$amount $way than $n?", $way === 'more' ? $n + $amount : $n - $amount);
    }

    private static function gen_compare(): array {
        // Often the same digits in another order.
        [$h, $t, $o] = [self::r(1, 9), self::r(0, 9), self::r(0, 9)];
        $a = 100 * $h + 10 * $t + $o;
        do {
            $b = self::pick([100 * $h + 10 * $o + $t, 100 * max(1, $t) + 10 * $h + $o, $a + self::pick([-10, 10, -1, 1, 100]), self::r(100, 999)]);
        } while ($b === $a || $b < 100 || $b > 999);
        return self::r(1, 2) === 1 ? self::num("Bigger: $a or $b?", max($a, $b)) : self::num("Smaller: $a or $b?", min($a, $b));
    }

    // ---- Equal groups -----------------------------------------------------------

    private static function gen_repeated(): array {
        $n = self::pick([2, 3, 4, 5, 10]);
        $times = self::r(3, 5);
        return self::num(implode(' + ', array_fill(0, $times, $n)), $n * $times);
    }

    private static function gen_groups(): array {
        $groups = self::r(2, 5);
        $each = self::r(2, 6);
        return self::num("$groups groups of $each?", $groups * $each);
    }

    private static function gen_twos_fives_tens(): array {
        [$each, $word] = self::pick([[2, 'twos'], [5, 'fives'], [10, 'tens']]);
        $n = self::r(2, 10);
        return self::num("$n $word?", $n * $each);
    }

    private static function gen_halves(): array {
        $half = self::pick([self::r(2, 12), 10 * self::r(1, 5), 5 * self::r(1, 9), self::r(11, 24)]);
        return self::num('Half of ' . 2 * $half . '?', $half);
    }

    // ---- Coins ------------------------------------------------------------------

    private static function gen_coins(): array {
        $coins = [['quarter', 'quarters', 25], ['dime', 'dimes', 10], ['nickel', 'nickels', 5], ['penny', 'pennies', 1]];
        do {
            $i = self::r(0, 2);
            $j = self::r($i + 1, 3);
            $a = self::r(1, $coins[$i][2] === 25 ? 3 : 5);
            $b = self::r(1, 4);
            $cents = $a * $coins[$i][2] + $b * $coins[$j][2];
        } while ($cents > 100);
        return self::num("$a " . $coins[$i][$a === 1 ? 0 : 1] . " and $b " . $coins[$j][$b === 1 ? 0 : 1] . '?', $cents);
    }

    private static function gen_change(): array {
        $paid = self::pick([25, 50, 50, 100, 100]);
        $price = $paid === 25 ? self::r(5, 24) : 5 * self::r(1, intdiv($paid, 5) - 1);
        return self::num("Pay {$paid}¢ for {$price}¢. Change?", $paid - $price);
    }
}
