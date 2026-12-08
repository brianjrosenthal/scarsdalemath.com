<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';

/**
 * Third Grade Lightning: the levels, and the problems made for them.
 *
 * The Lightning Skills Game of a third grader. Its heart is the times tables
 * to 10 × 10, learned a table at a time (the easy ones first), and the
 * division facts that go with them; around that, adding and taking away to
 * 1,000, rounding, the first fractions and time. It is a course like First
 * and Second Grade Lightning (AlgebraCourses, key 'lightning3', at
 * /lightning3/): levels open in order, a round is 8 problems, and a wrong
 * answer adds 10 seconds (both set on the course). Every key starts with
 * PREFIX, which no other skill's does.
 *
 * TO ADD A LEVEL: add an entry to SKILLS (with its 'unit', one of UNITS), a
 * private static method gen_{key without the prefix}() and a
 * ThirdGradeLessons entry. Never rename or reuse a key.
 *
 * An answer is a whole number from 0 up (no 'input': the number pad), except
 * on "Which fraction is bigger", where it is a fraction ('input' =>
 * 'fraction'). A prompt is a sum or a few words ending in "?" after a letter
 * or a digit. A level must have at least ROUND different problems.
 */
final class ThirdGradeSkills {

    public const PREFIX = 'g3_';

    /** Problems in a round (AlgebraCourses::COURSES['lightning3']['round_length']). */
    public const ROUND = 8;

    /** The units, in order. Every skill names one as its 'unit'. */
    public const UNITS = [
        'thousand' => 'Adding and taking away to 1,000',
        'easy_tables' => 'Times tables: the easy ones',
        'tables' => 'Times tables: the rest',
        'division' => 'Division',
        'bigger' => 'Multiplying bigger',
        'rounding' => 'Rounding and place value',
        'fractions' => 'Fractions',
        'time' => 'Time',
    ];

    /** @var array<string,array{unit:string,title:string,trick:string}> */
    public const SKILLS = [
        // ---- Adding and taking away to 1,000 ----
        'g3_add_round' => ['unit' => 'thousand', 'title' => 'Add hundreds and tens',
            'trick' => 'Adding hundreds changes only the hundreds digit. Adding tens changes the tens digit.'],
        'g3_add_easy' => ['unit' => 'thousand', 'title' => 'Add three-digit numbers',
            'trick' => 'Add the hundreds, the tens and the ones, then put them together.'],
        'g3_add_regroup' => ['unit' => 'thousand', 'title' => 'Add with regrouping',
            'trick' => 'Add the hundreds, then the tens, then the ones, and add up what you get: 300 + 120 + 13.'],
        'g3_sub_easy' => ['unit' => 'thousand', 'title' => 'Take away three-digit numbers',
            'trick' => 'Take away the hundreds, then the tens, then the ones.'],
        'g3_sub_regroup' => ['unit' => 'thousand', 'title' => 'Take away with regrouping',
            'trick' => 'Count up from the smaller number: to the next ten, to the next hundred, then the rest.'],
        'g3_sub_round' => ['unit' => 'thousand', 'title' => 'Take away from 100 and 1,000',
            'trick' => 'Count up: from 37, go 3 to reach 40, then 60 to reach 100. That is 63.'],

        // ---- Times tables: the easy ones ----
        'g3_times_2' => ['unit' => 'easy_tables', 'title' => 'Times 2',
            'trick' => 'Times 2 is double.'],
        'g3_times_10' => ['unit' => 'easy_tables', 'title' => 'Times 10',
            'trick' => 'Times 10: write a 0 on the end.'],
        'g3_times_5' => ['unit' => 'easy_tables', 'title' => 'Times 5',
            'trick' => 'Times 5 is half of times 10: 5 × 8 is half of 80.'],
        'g3_times_0_1' => ['unit' => 'easy_tables', 'title' => 'Times 0 and times 1',
            'trick' => 'Anything times 0 is 0. Anything times 1 is itself.'],
        'g3_times_easy_mix' => ['unit' => 'easy_tables', 'title' => 'Twos, fives and tens',
            'trick' => 'Double for 2, half of ten times for 5, a 0 on the end for 10.'],

        // ---- Times tables: the rest ----
        'g3_times_3' => ['unit' => 'tables', 'title' => 'Times 3',
            'trick' => 'Times 3 is double, plus one more: 3 × 7 is 14 + 7.'],
        'g3_times_4' => ['unit' => 'tables', 'title' => 'Times 4',
            'trick' => 'Times 4 is double, then double again: 4 × 7 is 14, then 28.'],
        'g3_times_6' => ['unit' => 'tables', 'title' => 'Times 6',
            'trick' => 'Times 6 is times 5 plus one more: 6 × 7 is 35 + 7.'],
        'g3_times_9' => ['unit' => 'tables', 'title' => 'Times 9',
            'trick' => 'Times 9 is times 10 minus one: 9 × 7 is 70 − 7. The digits of the answer add up to 9.'],
        'g3_times_7' => ['unit' => 'tables', 'title' => 'Times 7',
            'trick' => 'Turn it around: you already know 7 × 2, 7 × 3, 7 × 4, 7 × 5, 7 × 6 and 7 × 9. Only 7 × 7 = 49 and 7 × 8 = 56 are new.'],
        'g3_times_8' => ['unit' => 'tables', 'title' => 'Times 8',
            'trick' => 'Times 8 is double, double, double: 8 × 6 is 12, 24, 48.'],
        'g3_squares' => ['unit' => 'tables', 'title' => 'A number times itself',
            'trick' => 'Know them by heart: 1, 4, 9, 16, 25, 36, 49, 64, 81, 100.'],
        'g3_times_all' => ['unit' => 'tables', 'title' => 'All the tables',
            'trick' => 'Stuck? Turn it around, or build it from a fact you do know.'],

        // ---- Division ----
        'g3_divide_easy' => ['unit' => 'division', 'title' => 'Divide by 2, 5 and 10',
            'trick' => 'Dividing undoes multiplying: 40 ÷ 5 asks "5 times what is 40?"'],
        'g3_divide_3_4' => ['unit' => 'division', 'title' => 'Divide by 3 and 4',
            'trick' => 'Think of the times table: 28 ÷ 4 asks "4 times what is 28?"'],
        'g3_divide_hard' => ['unit' => 'division', 'title' => 'Divide by 6, 7, 8 and 9',
            'trick' => 'Think of the times table: 56 ÷ 7 asks "7 times what is 56?"'],
        'g3_missing_factor' => ['unit' => 'division', 'title' => 'The missing number',
            'trick' => 'Use the fact you know: 6 × 7 = 42, so the missing number in 6 × ? = 42 is 7.'],
        'g3_fact_family' => ['unit' => 'division', 'title' => 'Fact families',
            'trick' => 'One fact gives four: 7 × 8 = 56, 8 × 7 = 56, 56 ÷ 7 = 8, 56 ÷ 8 = 7.'],

        // ---- Multiplying bigger ----
        'g3_times_tens' => ['unit' => 'bigger', 'title' => 'Times a ten',
            'trick' => '4 × 30 is 4 × 3 tens: 12 tens, which is 120.'],
        'g3_two_steps' => ['unit' => 'bigger', 'title' => 'Two steps',
            'trick' => 'Multiply first, then add or take away.'],
        'g3_double_halve' => ['unit' => 'bigger', 'title' => 'Double and halve',
            'trick' => 'Do the tens and the ones apart: double 37 is 60 + 14.'],

        // ---- Rounding and place value ----
        'g3_round_10' => ['unit' => 'rounding', 'title' => 'Round to the nearest 10',
            'trick' => 'Look at the ones digit: 5 or more goes up to the next ten, 4 or less goes down.'],
        'g3_round_100' => ['unit' => 'rounding', 'title' => 'Round to the nearest 100',
            'trick' => 'Look at the tens digit: 5 or more goes up to the next hundred, 4 or less goes down.'],
        'g3_thousands' => ['unit' => 'rounding', 'title' => '100 and 1,000 more or less',
            'trick' => 'For 1,000 more or less, change the thousands digit. For 100, the hundreds digit, and watch for 9 and 0.'],

        // ---- Fractions ----
        'g3_fraction_of' => ['unit' => 'fractions', 'title' => 'A fraction of a number',
            'trick' => 'The bottom number says how many equal parts to split into: 1/4 of 20 is 20 ÷ 4.'],
        'g3_fraction_bigger' => ['unit' => 'fractions', 'title' => 'Which fraction is bigger',
            'trick' => 'Same bottom: more parts is more. Same top: the smaller bottom has bigger parts, so 1/3 is bigger than 1/4.'],

        // ---- Time ----
        'g3_time_facts' => ['unit' => 'time', 'title' => 'Minutes, hours and days',
            'trick' => '60 seconds in a minute, 60 minutes in an hour, 24 hours in a day, 7 days in a week.'],
        'g3_elapsed' => ['unit' => 'time', 'title' => 'How long',
            'trick' => 'Count up to the next hour, then add the rest: 2:40 to 3:15 is 20 minutes and 15 more.'],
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
            throw new InvalidArgumentException('There is no third grade level called ' . $skill . '.');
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

    /** "a × b", or half the time "b × a". */
    private static function product(int $a, int $b): array {
        return self::r(1, 2) === 1 ? self::num("$a × $b", $a * $b) : self::num("$b × $a", $a * $b);
    }

    /** 2340 -> "2,340" */
    private static function n(int $v): string {
        return number_format($v);
    }

    // ---- Adding and taking away to 1,000 ----------------------------------------

    private static function gen_add_round(): array {
        $n = self::r(101, 799);
        if (self::r(1, 2) === 1) {
            return self::sum($n, 100 * self::r(1, intdiv(999 - $n, 100)));
        }
        // Tens that do not carry the number over into the next hundred.
        $room = 9 - intdiv($n % 100, 10);
        return $room === 0 ? self::sum($n, 100) : self::sum($n, 10 * self::r(1, $room));
    }

    /** Two three-digit numbers with a sum under 1,000, which need regrouping ($carry) or do not. */
    private static function addends(bool $carry): array {
        do {
            $a = self::r(101, 888);
            $b = self::r(101, 898);
            $carries = ($a % 10 + $b % 10 > 9) || (intdiv($a, 10) % 10 + intdiv($b, 10) % 10 + (int)($a % 10 + $b % 10 > 9) > 9);
        } while ($a + $b > 999 || $carries !== $carry || $a % 10 === 0 && $b % 10 === 0);
        return [$a, $b];
    }

    private static function gen_add_easy(): array {
        return self::sum(...self::addends(false));
    }

    private static function gen_add_regroup(): array {
        return self::sum(...self::addends(true));
    }

    /** A three-digit number and a smaller one to take from it, which needs borrowing ($borrow) or does not. */
    private static function minuends(bool $borrow): array {
        do {
            $a = self::r(211, 999);
            $b = self::r(101, $a - 11);
            $borrows = ($a % 10 < $b % 10) || (intdiv($a, 10) % 10 < intdiv($b, 10) % 10);
        } while ($borrows !== $borrow || $b % 100 === 0);
        return [$a, $b];
    }

    private static function gen_sub_easy(): array {
        [$a, $b] = self::minuends(false);
        return self::num("$a − $b", $a - $b);
    }

    private static function gen_sub_regroup(): array {
        [$a, $b] = self::minuends(true);
        return self::num("$a − $b", $a - $b);
    }

    private static function gen_sub_round(): array {
        if (self::r(1, 2) === 1) {
            $b = self::r(11, 89);
            return self::num("100 − $b", 100 - $b);
        }
        $b = 50 * self::r(1, 19);
        return self::num("1,000 − $b", 1000 - $b);
    }

    // ---- Times tables -----------------------------------------------------------

    private static function table(int $table): array {
        return self::product($table, self::r(1, 10));
    }

    private static function gen_times_2(): array {
        return self::table(2);
    }

    private static function gen_times_10(): array {
        return self::table(10);
    }

    private static function gen_times_5(): array {
        return self::table(5);
    }

    private static function gen_times_0_1(): array {
        return self::product(self::r(0, 1), self::r(2, 10));
    }

    private static function gen_times_easy_mix(): array {
        return self::product(self::pick([2, 5, 10]), self::r(2, 10));
    }

    private static function gen_times_3(): array {
        return self::table(3);
    }

    private static function gen_times_4(): array {
        return self::table(4);
    }

    private static function gen_times_6(): array {
        return self::table(6);
    }

    private static function gen_times_9(): array {
        return self::table(9);
    }

    private static function gen_times_7(): array {
        return self::table(7);
    }

    private static function gen_times_8(): array {
        return self::table(8);
    }

    private static function gen_squares(): array {
        $n = self::r(1, 10);
        return self::num("$n × $n", $n * $n);
    }

    private static function gen_times_all(): array {
        return self::product(self::r(3, 9), self::r(3, 9));         // the ones that need knowing
    }

    // ---- Division ---------------------------------------------------------------

    private static function divide(array $by): array {
        $d = self::pick($by);
        $q = self::r(1, 10);
        return self::num($d * $q . " ÷ $d", $q);
    }

    private static function gen_divide_easy(): array {
        return self::divide([2, 5, 10]);
    }

    private static function gen_divide_3_4(): array {
        return self::divide([3, 4]);
    }

    private static function gen_divide_hard(): array {
        return self::divide([6, 7, 8, 9]);
    }

    private static function gen_missing_factor(): array {
        $a = self::r(2, 9);
        $b = self::r(2, 10);
        switch (self::r(1, 3)) {
            case 1:
                return self::num("$a × ? = " . $a * $b, $b);
            case 2:
                return self::num("? × $a = " . $a * $b, $b);
            default:
                return self::num($a * $b . " ÷ ? = $a", $b);
        }
    }

    private static function gen_fact_family(): array {
        $a = self::r(3, 9);
        do {
            $b = self::r(3, 9);
        } while ($b === $a);
        return self::r(1, 2) === 1
            ? self::num("$a × $b = " . $a * $b . "\n" . $a * $b . " ÷ $a = ?", $b)
            : self::num($a * $b . " ÷ $a = $b\n$b × $a = ?", $a * $b);
    }

    // ---- Multiplying bigger -----------------------------------------------------

    private static function gen_times_tens(): array {
        return self::product(self::r(2, 9), 10 * self::r(2, 9));
    }

    private static function gen_two_steps(): array {
        $a = self::r(2, 9);
        $b = self::r(2, 9);
        $c = self::r(1, 9);
        switch (self::r(1, 3)) {
            case 1:
                return self::num("$a × $b + $c", $a * $b + $c);
            case 2:
                return self::num("$a × $b − " . min($c, $a * $b - 1), $a * $b - min($c, $a * $b - 1));
            default:
                return self::num("$c + $a × $b", $c + $a * $b);
        }
    }

    private static function gen_double_halve(): array {
        $n = self::r(13, 99);
        return self::r(1, 2) === 1 ? self::num("Double $n?", 2 * $n) : self::num('Half of ' . 2 * $n . '?', $n);
    }

    // ---- Rounding and place value -----------------------------------------------

    private static function gen_round_10(): array {
        do {
            $n = self::r(11, 989);
        } while ($n % 10 === 0);
        return self::num("$n to the nearest 10?", intdiv($n + 5, 10) * 10);
    }

    private static function gen_round_100(): array {
        do {
            $n = self::r(101, 949);
        } while ($n % 100 === 0);
        return self::num("$n to the nearest 100?", intdiv($n + 50, 100) * 100);
    }

    private static function gen_thousands(): array {
        $n = self::r(1100, 8899);
        [$amount, $way] = self::pick([[1000, 'more'], [1000, 'less'], [100, 'more'], [100, 'less'], [100, 'more']]);
        return self::num(self::n($amount) . " $way than " . self::n($n) . '?', $way === 'more' ? $n + $amount : $n - $amount);
    }

    // ---- Fractions --------------------------------------------------------------

    private static function gen_fraction_of(): array {
        $d = self::pick([2, 2, 3, 4, 4, 5, 10]);
        $part = self::r(2, $d === 10 ? 9 : 12);
        return self::num("1/$d of " . $d * $part . '?', $part);
    }

    private static function gen_fraction_bigger(): array {
        if (self::r(1, 2) === 1) {
            // the same top
            $top = self::pick([1, 1, 2, 3]);
            do {
                $a = self::r($top + 1, 10);
                $b = self::r($top + 1, 10);
            } while ($a === $b);
            $fractions = ["$top/$a", "$top/$b"];
            $bigger = "$top/" . min($a, $b);
        } else {
            // the same bottom
            $bottom = self::r(3, 10);
            do {
                $a = self::r(1, $bottom - 1);
                $b = self::r(1, $bottom - 1);
            } while ($a === $b);
            $fractions = ["$a/$bottom", "$b/$bottom"];
            $bigger = max($a, $b) . "/$bottom";
        }
        $asked = self::r(1, 2) === 1 ? 'Bigger' : 'Smaller';
        $answer = $asked === 'Bigger' ? $bigger : ($fractions[0] === $bigger ? $fractions[1] : $fractions[0]);
        return ['type' => 'number', 'prompt' => "$asked: {$fractions[0]} or {$fractions[1]}?", 'answer' => LightningSkills::normalizeNumber($answer), 'typed' => $answer, 'input' => 'fraction'];
    }

    // ---- Time -------------------------------------------------------------------

    private static function gen_time_facts(): array {
        $n = self::r(2, 6);
        return self::pick([
            self::num("Minutes in $n hours?", 60 * $n),
            self::num("Seconds in $n minutes?", 60 * $n),
            self::num("Days in $n weeks?", 7 * $n),
            self::num('Hours in ' . min($n, 4) . ' days?', 24 * min($n, 4)),
            self::num('Minutes in half an hour?', 30),
            self::num('Minutes in a quarter of an hour?', 15),
            self::num('Minutes in an hour and a half?', 90),
            self::num('Months in ' . min($n, 5) . ' years?', 12 * min($n, 5)),
        ]);
    }

    private static function gen_elapsed(): array {
        $hour = self::r(1, 11);
        $from = 5 * self::r(1, 11);
        $long = 5 * self::r(3, 16);
        $end = $hour * 60 + $from + $long;
        $clock = static fn(int $minutes): string => (intdiv($minutes, 60) > 12 ? intdiv($minutes, 60) - 12 : intdiv($minutes, 60)) . ':' . str_pad((string)($minutes % 60), 2, '0', STR_PAD_LEFT);
        return self::num('Minutes from ' . $clock($hour * 60 + $from) . ' to ' . $clock($end) . '?', $long);
    }
}
