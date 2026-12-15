<?php
declare(strict_types=1);

/**
 * Multi-skill problems (MixedSkillsPuzzles), levels 13 to 16: the last two
 * Medium levels (heads and legs, digits on a book's pages, the nth digit of a
 * repeating decimal, unit fractions, boats and currents, scores on tests of
 * different lengths; squares in a grid, zeros at the end of a product, sums
 * of multiples, ages in a ratio, painted blocks, a tap and a drain) and the
 * first two Hard ones, where the first step is not obvious (numbers that
 * contain a digit, sums of consecutive numbers, remainders of big products,
 * a path round a garden, ways to pay, two speeds on one trip; numbers with
 * exactly three factors, missing digits and two divisibility rules, a sum
 * that passes a target, a ratio before and after a gift, the least and the
 * most two groups can overlap, weekdays across months).
 */
final class MixedSkillsD {
    use MixedSkillsCore;

    /** name => ['level' => 13..16, 'skills' => [keys of MixedSkillsPuzzles::SKILL_NAMES], 'about' => one line] */
    public const TYPES = [
        'heads_and_legs' => ['level' => 13, 'skills' => ['equations', 'logic'], 'about' => 'Two kinds of thing, how many there are and how many legs (wheels, points, seats) in all: suppose they were all one kind, then trade.'],
        'page_digits' => ['level' => 13, 'skills' => ['counting', 'sequences'], 'about' => 'The digits used to number the pages of a book: count the one-, two- and three-digit page numbers, then add up (or work back to the last page).'],
        'repeating_decimal_digit' => ['level' => 13, 'skills' => ['decimals', 'remainders'], 'about' => 'A repeating decimal: the remainder of the place by the length of the block finds the digit (or the sum of the first digits).'],
        'unit_fractions' => ['level' => 13, 'skills' => ['fractions', 'factors'], 'about' => 'The missing unit fraction in a sum or a difference: a common denominator, then simplify to 1 over a whole number.'],
        'upstream_downstream' => ['level' => 13, 'skills' => ['distance', 'equations'], 'about' => 'A boat with and against the current: the two speeds from distance and time, then the boat and the current from their sum and difference.'],
        'weighted_scores' => ['level' => 13, 'skills' => ['percents', 'averages'], 'about' => 'Tests with different numbers of questions: turn percents into questions right, then find the percent of them all.'],

        'squares_in_a_grid' => ['level' => 14, 'skills' => ['counting', 'area'], 'about' => 'Squares of every size in a grid: how many places a square of each size fits, then add (or pick out one area).'],
        'trailing_zeros' => ['level' => 14, 'skills' => ['factors', 'primes'], 'about' => 'Zeros at the end of a product: count the factors of 5 and of 2, and each pair makes a 10.'],
        'sum_of_multiples' => ['level' => 14, 'skills' => ['sequences', 'remainders', 'factors'], 'about' => 'Find the first and last number of the kind asked for and how many there are, then add the arithmetic sequence.'],
        'ages_in_ratio' => ['level' => 14, 'skills' => ['ratios', 'equations'], 'about' => 'Two ages in one ratio now and in another some years away: the difference of the ages never changes.'],
        'painted_cube' => ['level' => 14, 'skills' => ['counting', 'measurement'], 'about' => 'A painted block cut into unit cubes: where the cubes with two, one or no painted faces are, then how many.'],
        'tap_and_drain' => ['level' => 14, 'skills' => ['work', 'rates'], 'about' => 'One tap runs alone for a while, then a drain or a second tap is opened: the fraction filled so far, then the combined rate for the rest.'],

        'contains_a_digit' => ['level' => 15, 'skills' => ['counting', 'cryptarithms'], 'about' => 'How many numbers have a certain digit (count the ones that do not, and subtract), or how often the digit is written (place by place).'],
        'consecutive_addends' => ['level' => 15, 'skills' => ['sequences', 'factors'], 'about' => 'A number as a sum of consecutive numbers: the middle of the run is the mean, so the lengths that work come from the factors.'],
        'remainder_of_a_big_sum' => ['level' => 15, 'skills' => ['remainders', 'shortcuts'], 'about' => 'The remainder of a big product, power or sum: take the remainders of the pieces first, or find the pattern that repeats.'],
        'path_around' => ['level' => 15, 'skills' => ['area', 'decimals'], 'about' => 'A path all round a rectangle: the outer area minus the inner, then the cost at a price with cents.'],
        'ways_to_pay' => ['level' => 15, 'skills' => ['counting', 'decimals'], 'about' => 'The ways to pay an amount with two or three kinds of coin: an organized list by the number of the biggest coin.'],
        'two_speeds_same_distance' => ['level' => 15, 'skills' => ['distance', 'fractions'], 'about' => 'A fraction of a trip at one speed and the rest at another: the time of each part, then the total time or the true average speed.'],

        'exactly_three_factors' => ['level' => 16, 'skills' => ['primes', 'factors'], 'about' => 'Numbers with exactly three factors are the squares of primes (with four: a prime cubed or two primes multiplied), then count or add them.'],
        'digits_and_divisibility' => ['level' => 16, 'skills' => ['cryptarithms', 'divisibility'], 'about' => 'Two missing digits and two divisibility rules: one rule fixes the end of the number, the other the sum of its digits.'],
        'sum_reaches_target' => ['level' => 16, 'skills' => ['sequences', 'equations'], 'about' => 'How many terms of an arithmetic sequence must be added to reach or pass a total: estimate with the sum formula, then check each side.'],
        'after_the_transfer' => ['level' => 16, 'skills' => ['ratios', 'equations'], 'about' => 'A ratio before and after one person gives the other some: the total does not change, so put both ratios in the same number of parts.'],
        'most_and_least_overlap' => ['level' => 16, 'skills' => ['venn', 'logic'], 'about' => 'The fewest and the most who can be in both groups (or in all three): push the groups apart, then stack them.'],
        'calendar_arithmetic' => ['level' => 16, 'skills' => ['remainders', 'measurement'], 'about' => 'Count the days across the months to a later date, then use the remainder by 7 to find a weekday there.'],
    ];

    private const MONTHS = [['January', 31], ['February', 28], ['March', 31], ['April', 30], ['May', 31], ['June', 30], ['July', 31], ['August', 31], ['September', 30], ['October', 31], ['November', 30], ['December', 31]];
    private const WEEKDAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    /** "A, B and C". */
    private static function listed(array $items): string {
        $last = array_pop($items);
        return $items === [] ? $last : implode(', ', $items) . ' and ' . $last;
    }

    // ---- level 13 -----------------------------------------------------------------

    public static function t_heads_and_legs(): ?array {
        $x = self::r(3, 18);        // of the kind with fewer
        $y = self::r(3, 18);        // of the kind with more
        if ($x === $y) {
            return null;
        }
        $n = $x + $y;
        $askMore = self::r(0, 1) === 1;
        [$a] = self::names(1);
        switch (self::r(1, 6)) {
            case 1:
                [$lo, $hi] = [2, 4];
                $total = $lo * $x + $hi * $y;
                $prompt = "A farmer keeps only chickens and rabbits. Altogether the animals have $n heads and $total legs. How many " . ($askMore ? 'rabbits' : 'chickens') . ' does the farmer keep?';
                break;
            case 2:
                [$lo, $hi] = [2, 3];
                $total = $lo * $x + $hi * $y;
                $prompt = "A shop has only bicycles and tricycles for sale: $n of them altogether, with $total wheels in all. How many " . ($askMore ? 'tricycles' : 'bicycles') . ' does the shop have?';
                break;
            case 3:
                [$lo, $hi] = [6, 8];
                $total = $lo * $x + $hi * $y;
                $prompt = "A tank at the zoo holds only beetles, which have 6 legs each, and spiders, which have 8 legs each. There are $n of these animals in the tank, and they have $total legs altogether. How many " . ($askMore ? 'spiders' : 'beetles') . ' are in the tank?';
                break;
            case 4:
                [$lo, $hi] = [2, 3];
                $total = $lo * $x + $hi * $y;
                $prompt = "In one basketball season $a made $n baskets and scored $total points. Each basket was worth either 2 points or 3 points. How many of the baskets were worth " . ($askMore ? 3 : 2) . ' points?';
                break;
            case 5:
                [$lo, $hi] = [4, 6];
                $total = $lo * $x + $hi * $y;
                $prompt = "A restaurant has only tables with 4 seats and tables with 6 seats: $n tables altogether, with $total seats in all. How many of the tables have " . ($askMore ? 6 : 4) . ' seats?';
                break;
            default:
                [$lo, $hi] = [2, 4];
                $total = $lo * $x + $hi * $y;
                $prompt = "A parking lot holds only motorcycles, with 2 wheels each, and cars, with 4 wheels each. There are $n vehicles in the lot, and they have $total wheels altogether. How many " . ($askMore ? 'cars' : 'motorcycles') . ' are in the lot?';
        }
        return ['prompt' => $prompt, 'answer' => $askMore ? $y : $x, 'given' => ['n' => $n, 'total' => $total, 'lo' => $lo, 'hi' => $hi, 'ask' => $askMore ? 'hi' : 'lo']];
    }

    public static function t_page_digits(): ?array {
        $pages = self::r(105, 600);
        $digits = 9 + 2 * 90 + 3 * ($pages - 99);
        if (self::r(0, 1) === 1) {
            return [
                'prompt' => "The pages of a book are numbered 1, 2, 3, and so on, up to $pages. (Page 10, for example, takes 2 digits.) How many digits are printed in all to number the pages?",
                'answer' => $digits,
                'given' => ['ask' => 'digits', 'pages' => $pages],
            ];
        }
        return [
            'prompt' => 'The pages of a book are numbered 1, 2, 3, and so on. Altogether, ' . self::n($digits) . ' digits are printed to number them. (Page 10, for example, takes 2 digits.) How many pages does the book have?',
            'answer' => $pages,
            'given' => ['ask' => 'pages', 'digits' => $digits],
        ];
    }

    public static function t_repeating_decimal_digit(): ?array {
        [$den, $length] = self::pick([[7, 6], [7, 6], [13, 6], [13, 6], [37, 3], [27, 3], [41, 5], [101, 4], [11, 2]]);
        $num = self::r(1, $den - 1);
        if (self::gcd($num, $den) !== 1) {
            return null;
        }
        $block = [];
        for ($i = 0, $rem = $num; $i < $length; $i++) {
            $block[] = intdiv($rem * 10, $den);
            $rem = $rem * 10 % $den;
        }
        $word = [2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six'][$length];
        $start = "When $num/$den is written as a decimal, the digits after the decimal point are " . implode(', ', $block) . ", and then these $word digits repeat forever in the same order. ";
        if (self::r(1, 3) === 1) {
            $n = self::r(20, 100);
            if ($n % $length === 0) {
                return null;
            }
            $answer = intdiv($n, $length) * array_sum($block) + array_sum(array_slice($block, 0, $n % $length));
            return ['prompt' => $start . "What is the sum of the first $n digits after the decimal point?", 'answer' => $answer, 'given' => ['num' => $num, 'den' => $den, 'n' => $n, 'ask' => 'sum']];
        }
        $n = self::r(25, 300);
        return [
            'prompt' => $start . 'What is the ' . self::ordinal($n) . ' digit after the decimal point?',
            'answer' => $block[($n - 1) % $length],
            'given' => ['num' => $num, 'den' => $den, 'n' => $n, 'ask' => 'digit'],
        ];
    }

    public static function t_unit_fractions(): ?array {
        if (self::r(1, 3) === 1) {
            // 1/a − 1/b = 1/□
            $a = self::r(2, 12);
            $b = self::r($a + 1, 30);
            if ($a * $b % ($b - $a) !== 0) {
                return null;
            }
            $n = intdiv($a * $b, $b - $a);
            if ($n > 200) {
                return null;
            }
            return ['prompt' => "1/$a − 1/$b = 1/□\nWhat whole number goes in the box?", 'answer' => $n, 'given' => ['minus' => true, 'a' => $a, 'b' => $b]];
        }
        // 1/a + 1/b + 1/□ = 1/c
        $c = self::pick([1, 2, 2, 3]);
        $a = self::r($c + 1, 12);
        $b = self::r($a + 1, 30);
        $top = $a * $b - $c * $a - $c * $b;
        if ($top <= 0 || $a * $b * $c % $top !== 0) {
            return null;
        }
        $n = intdiv($a * $b * $c, $top);
        if ($n === $a || $n === $b || $n > 120) {
            return null;
        }
        $parts = self::shuffled(["1/$a", "1/$b", '1/□']);
        return ['prompt' => implode(' + ', $parts) . ' = ' . ($c === 1 ? '1' : "1/$c") . "\nWhat whole number goes in the box?", 'answer' => $n, 'given' => ['minus' => false, 'a' => $a, 'b' => $b, 'c' => $c]];
    }

    public static function t_upstream_downstream(): ?array {
        $current = self::r(1, 5);
        $boat = self::r($current + 3, 24);
        [$down, $up] = [$boat + $current, $boat - $current];
        $distance = self::lcm($down, $up) * self::r(1, 3);
        [$hoursDown, $hoursUp] = [intdiv($distance, $down), intdiv($distance, $up)];
        if ($distance > 180 || $hoursUp > 9) {
            return null;
        }
        $craft = self::pick(['motorboat', 'ferry', 'riverboat', 'tour boat']);
        [$unit, $per] = self::pick([['miles', 'miles per hour'], ['kilometers', 'kilometers per hour']]);
        $flows = $current === 1 ? '1 ' . rtrim($unit, 's') . ' per hour' : "$current $per";
        $given = ['distance' => $distance, 'hoursDown' => $hoursDown, 'hoursUp' => $hoursUp, 'boat' => $boat, 'current' => $current];
        switch (self::r(1, 4)) {
            case 1:
                return [
                    'prompt' => "A $craft takes " . self::count($hoursDown, 'hour') . " to go $distance $unit down a river with the current, and " . self::count($hoursUp, 'hour') . " to come back up against it. The speed of the current and the $craft's own speed never change. What is the speed of the current, in $per?",
                    'answer' => $current,
                    'given' => $given + ['ask' => 'current'],
                ];
            case 2:
                return [
                    'prompt' => "A $craft takes " . self::count($hoursDown, 'hour') . " to go $distance $unit down a river with the current, and " . self::count($hoursUp, 'hour') . " to come back up against it. The speed of the current never changes. How fast would the $craft go in still water, in $per?",
                    'answer' => $boat,
                    'given' => $given + ['ask' => 'boat'],
                ];
            case 3:
                return [
                    'prompt' => "In still water a $craft goes $boat $per. On a river whose current flows at $flows, it goes $distance $unit downstream and then comes back to where it started. How many hours does the whole trip take?",
                    'answer' => $hoursDown + $hoursUp,
                    'given' => $given + ['ask' => 'round'],
                ];
            default:
                return [
                    'prompt' => "A river's current flows at $flows. A $craft goes $distance $unit down the river, with the current, in " . self::count($hoursDown, 'hour') . ". Its own speed never changes. How many hours does it take to come back up the same $distance $unit, against the current?",
                    'answer' => $hoursUp,
                    'given' => $given + ['ask' => 'back'],
                ];
        }
    }

    public static function t_weighted_scores(): ?array {
        [$a] = self::names(1);
        if (self::r(1, 3) === 1) {
            $sizes = self::pick([[20, 30, 50], [10, 15, 25], [25, 25, 50], [10, 40, 50], [40, 60, 100], [20, 20, 10], [10, 20, 20], [30, 30, 40], [15, 35, 50], [25, 35, 40], [10, 30, 60]]);
            $right = [];
            foreach ($sizes as $size) {
                $right[] = self::r(intdiv($size + 1, 2), $size);
            }
            if (100 * array_sum($right) % array_sum($sizes) !== 0) {
                return null;
            }
            return [
                'prompt' => "$a got {$right[0]} of the {$sizes[0]} questions right on the first quiz, {$right[1]} of {$sizes[1]} right on the second quiz and {$right[2]} of {$sizes[2]} right on the third. What percent of all the questions on the three quizzes did $a get right?",
                'answer' => intdiv(100 * array_sum($right), array_sum($sizes)),
                'given' => ['ask' => 'three', 'sizes' => $sizes, 'right' => $right],
            ];
        }
        [$q1, $q2] = self::pick([[20, 30], [30, 20], [40, 60], [60, 40], [30, 70], [10, 40], [40, 10], [20, 80], [80, 20], [50, 150], [80, 120], [10, 90], [40, 160], [20, 180]]);
        [$p1, $p2] = [5 * self::r(8, 20), 5 * self::r(8, 20)];
        if ($p1 === $p2 || $p1 * $q1 % 100 !== 0 || $p2 * $q2 % 100 !== 0 || ($p1 * $q1 + $p2 * $q2) % ($q1 + $q2) !== 0) {
            return null;
        }
        $overall = intdiv($p1 * $q1 + $p2 * $q2, $q1 + $q2);
        if (self::r(0, 1) === 1) {
            return [
                'prompt' => "$a scored $p1% on a test of $q1 questions and $p2% on a test of $q2 questions. Every question counts the same. What percent of all the questions on the two tests did $a answer correctly?",
                'answer' => $overall,
                'given' => ['ask' => 'overall', 'q1' => $q1, 'q2' => $q2, 'p1' => $p1, 'p2' => $p2],
            ];
        }
        return [
            'prompt' => "$a scored $p1% on a test of $q1 questions. The next test has $q2 questions, and every question counts the same. What percent must $a score on the next test to have answered exactly $overall% of all the questions on the two tests correctly?",
            'answer' => $p2,
            'given' => ['ask' => 'second', 'q1' => $q1, 'q2' => $q2, 'p1' => $p1, 'overall' => $overall],
        ];
    }

    // ---- level 14 -----------------------------------------------------------------

    public static function t_squares_in_a_grid(): ?array {
        $m = self::r(2, 5);
        $n = self::r($m, 7);
        if ($m === 2 && $n === 2) {
            return null;
        }
        $all = 0;
        for ($k = 1; $k <= $m; $k++) {
            $all += ($m - $k + 1) * ($n - $k + 1);
        }
        $start = ($m === $n ? "A square $m cm on a side" : "A rectangle $m cm by $n cm") . ' is divided by lines into ' . $m * $n . ' small squares, each 1 cm on a side. Squares of several sizes can be traced along the lines. ';
        $given = ['m' => $m, 'n' => $n];
        switch (self::r(1, 4)) {
            case 1:
                return ['prompt' => $start . 'How many of those squares have an area of more than 1 square centimeter?', 'answer' => $all - $m * $n, 'given' => $given + ['ask' => 'big']];
            case 2:
                $k = self::r(2, 3);
                if ($k > $m || ($k === $m && $m === $n)) {
                    return null;
                }
                return ['prompt' => $start . 'How many of those squares have an area of exactly ' . $k * $k . ' square centimeters?', 'answer' => ($m - $k + 1) * ($n - $k + 1), 'given' => $given + ['ask' => 'area', 'side' => $k]];
            default:
                return ['prompt' => $start . 'Counting every size, how many squares are there in all?', 'answer' => $all, 'given' => $given + ['ask' => 'all']];
        }
    }

    public static function t_trailing_zeros(): ?array {
        $fivesIn = static function (int $n): int {
            for ($count = 0, $p = 5; $p <= $n; $p *= 5) {
                $count += intdiv($n, $p);
            }
            return $count;
        };
        switch (self::r(1, 4)) {
            case 1:
                $fives = self::shuffled([5, 15, 25, 35, 45, 75, 125, 50, 20, 40]);
                $twos = self::shuffled([4, 6, 8, 12, 16, 14, 18, 24, 32, 36, 48, 64]);
                $numbers = self::shuffled([$fives[0], $fives[1], $twos[0], $twos[1]]);
                [$two, $five] = [0, 0];
                foreach ($numbers as $number) {
                    for (; $number % 2 === 0; $number = intdiv($number, 2), $two++);
                    for (; $number % 5 === 0; $number = intdiv($number, 5), $five++);
                }
                return ['prompt' => 'The product ' . implode(' × ', $numbers) . ' is worked out and written as one number. How many zeros are at the end of that number?', 'answer' => min($two, $five), 'given' => ['ask' => 'product', 'numbers' => $numbers]];
            case 2:
                $zeros = self::pick([2, 3, 4, 6, 7, 8, 9, 10, 12, 13, 14]);
                for ($n = 5; $fivesIn($n) !== $zeros; $n += 5);
                return [
                    'prompt' => "The product 1 × 2 × 3 × … × n of all the whole numbers from 1 to n is written as one number, and it ends in exactly $zeros zeros. What is the smallest that n can be?",
                    'answer' => $n,
                    'given' => ['ask' => 'smallest', 'zeros' => $zeros],
                ];
            default:
                $n = self::r(15, 64);
                return [
                    'prompt' => "The product 1 × 2 × 3 × … × $n of all the whole numbers from 1 to $n is written as one number. How many zeros are at the end of that number?",
                    'answer' => $fivesIn($n),
                    'given' => ['ask' => 'factorial', 'n' => $n],
                ];
        }
    }

    public static function t_sum_of_multiples(): ?array {
        $sum = static function (int $first, int $last, int $step): int {
            $terms = intdiv($last - $first, $step) + 1;
            return intdiv($terms * ($first + $last), 2);
        };
        switch (self::r(1, 3)) {
            case 1:
                $k = self::r(6, 19);
                $first = $k * intdiv(9 + $k, $k);
                $last = $k * intdiv(99, $k);
                return ['prompt' => "What is the sum of all the two-digit multiples of $k?", 'answer' => $sum($first, $last, $k), 'given' => ['k' => $k, 'rem' => 0, 'from' => 10, 'to' => 99]];
            case 2:
                $k = self::r(6, 25);
                $from = self::pick([50, 100, 200, 300]);
                $to = $from + 100;
                $first = $k * intdiv($from + $k - 1, $k);
                $last = $k * intdiv($to, $k);
                return ['prompt' => "What is the sum of all the multiples of $k from $from to $to?", 'answer' => $sum($first, $last, $k), 'given' => ['k' => $k, 'rem' => 0, 'from' => $from, 'to' => $to]];
            default:
                $k = self::r(6, 12);
                $rem = self::r(1, $k - 1);
                $first = $k * intdiv(9 - $rem + $k, $k) + $rem;
                $last = $k * intdiv(99 - $rem, $k) + $rem;
                return [
                    'prompt' => "What is the sum of all the two-digit numbers that leave a remainder of $rem when they are divided by $k?",
                    'answer' => $sum($first, $last, $k),
                    'given' => ['k' => $k, 'rem' => $rem, 'from' => 10, 'to' => 99],
                ];
        }
    }

    /** @var ?array<int,array<int,int[]>> every pair of ratios that two ages can be in at two times, worked out once */
    private static ?array $ageCases = null;

    public static function t_ages_in_ratio(): ?array {
        if (self::$ageCases === null) {
            $ratios = [];
            for ($q = 2; $q <= 9; $q++) {
                for ($p = 1; $p < $q; $p++) {
                    if (self::gcd($p, $q) === 1) {
                        $ratios[] = [$p, $q];
                    }
                }
            }
            // [adult?, the ratio at the earlier time, the ratio at the later time, the younger one's two ages, the gap]
            self::$ageCases = [[], []];
            foreach ([0, 1] as $adult) {
                for ($gap = ($adult ? 20 : 2); $gap <= ($adult ? 60 : 12); $gap++) {
                    foreach ($ratios as [$p1, $q1]) {
                        foreach ($ratios as [$p2, $q2]) {
                            if ($gap % ($q1 - $p1) !== 0 || $gap % ($q2 - $p2) !== 0) {
                                continue;
                            }
                            [$k1, $k2] = [intdiv($gap, $q1 - $p1), intdiv($gap, $q2 - $p2)];
                            [$early, $late] = [$p1 * $k1, $p2 * $k2];       // the younger one's age at the two times
                            if ($early < $late && $k1 >= 2 && $k2 >= 2 && $early >= 4 && $late + $gap <= 80 && $late <= ($adult ? 30 : 40)) {
                                self::$ageCases[$adult][] = [$p1, $q1, $p2, $q2, $early, $late, $gap];
                            }
                        }
                    }
                }
            }
        }
        $adult = self::r(1, 3) !== 1;
        [$p1, $q1, $p2, $q2, $early, $late, $gap] = self::pick(self::$ageCases[(int)$adult]);
        $years = $late - $early;
        [$young, $other] = self::names(2);
        if ($adult) {
            $old = self::pick(['Mr. Ortiz', 'Ms. Chen', 'Mrs. Patel', 'Mr. Brown', 'Dr. Kim', 'Ms. Rossi', 'Mr. Haddad', 'Mrs. Olsen']);
            $who = "$old is $young's " . self::pick(['neighbor', 'piano teacher', 'coach', 'teacher']) . '.';
        } else {
            $old = $other;
            $who = "$young and $old are cousins, and $young is the younger one.";
        }
        $askOld = self::r(0, 1) === 1;
        $asked = $askOld ? $old : $young;
        if (self::r(0, 1) === 1) {
            // now is the earlier time
            $now = $askOld ? $early + $gap : $early;
            $prompt = "$who The ratio of $young's age to $old's age is now $p1 : $q1. In " . self::count($years, 'year') . " it will be $p2 : $q2. How old is $asked now, in years?";
            $given = ['now' => [$p1, $q1], 'then' => [$p2, $q2], 'shift' => $years];
        } else {
            $now = $askOld ? $late + $gap : $late;
            $prompt = "$who The ratio of $young's age to $old's age is now $p2 : $q2. " . ucfirst(self::count($years, 'year')) . " ago it was $p1 : $q1. How old is $asked now, in years?";
            $given = ['now' => [$p2, $q2], 'then' => [$p1, $q1], 'shift' => -$years];
        }
        return ['prompt' => $prompt, 'answer' => $now, 'given' => $given + ['ask' => $askOld ? 'old' : 'young']];
    }

    public static function t_painted_cube(): ?array {
        $dims = [self::r(3, 6), self::r(3, 6), self::r(3, 7)];
        if (self::r(1, 3) === 1) {
            $dims = array_fill(0, 3, self::r(3, 7));
        }
        sort($dims);
        [$a, $b, $c] = $dims;
        $block = ($a === $c) ? "A wooden cube $a cm on each edge" : "A wooden block $a cm by $b cm by $c cm";
        $color = self::pick(['red', 'blue', 'green', 'yellow']);
        $start = "$block is painted $color on all six faces and then cut into small cubes 1 cm on each edge. ";
        [$x, $y, $z] = [$a - 2, $b - 2, $c - 2];
        $given = ['dims' => $dims];
        switch (self::r(1, 4)) {
            case 1:
                return ['prompt' => $start . "How many of the small cubes have $color paint on exactly two faces?", 'answer' => 4 * ($x + $y + $z), 'given' => $given + ['ask' => 2]];
            case 2:
                return ['prompt' => $start . "How many of the small cubes have $color paint on exactly one face?", 'answer' => 2 * ($x * $y + $y * $z + $x * $z), 'given' => $given + ['ask' => 1]];
            case 3:
                return ['prompt' => $start . 'How many of the small cubes have no paint on them at all?', 'answer' => $x * $y * $z, 'given' => $given + ['ask' => 0]];
            default:
                return ['prompt' => $start . "How many of the small cubes have $color paint on at least one face?", 'answer' => $a * $b * $c - $x * $y * $z, 'given' => $given + ['ask' => 'some']];
        }
    }

    public static function t_tap_and_drain(): ?array {
        $what = self::pick(['tank', 'fish tank', 'tub', 'barrel', 'water trough']);
        $fill = self::r(4, 30);
        $alone = self::r(1, $fill - 2);
        $askTotal = self::r(0, 1) === 1;
        if (self::r(0, 1) === 1) {
            $drain = self::r($fill + 1, 60);
            if (($fill - $alone) * $drain % ($drain - $fill) !== 0) {
                return null;
            }
            $more = intdiv(($fill - $alone) * $drain, $drain - $fill);
            if ($more > 120) {
                return null;
            }
            $prompt = "A tap can fill an empty $what in $fill minutes. A drain can empty the full $what in $drain minutes. The $what is empty and the drain is closed when the tap is turned on. After " . self::count($alone, 'minute') . ' the drain is opened, and the tap stays on. '
                . ($askTotal ? "How many minutes after the tap was turned on is the $what full?" : "How many minutes after the drain is opened is the $what full?");
            $given = ['fill' => $fill, 'other' => $drain, 'drain' => true];
        } else {
            $second = self::r(4, 40);
            if ($second === $fill || ($fill - $alone) * $second % ($fill + $second) !== 0) {
                return null;
            }
            $more = intdiv(($fill - $alone) * $second, $fill + $second);
            $prompt = "Tap A can fill an empty $what in $fill minutes. Tap B can fill it in $second minutes. The $what is empty when tap A is turned on. After " . self::count($alone, 'minute') . ' tap B is turned on too, and both taps run. '
                . ($askTotal ? "How many minutes after tap A was turned on is the $what full?" : "How many minutes after tap B is turned on is the $what full?");
            $given = ['fill' => $fill, 'other' => $second, 'drain' => false];
        }
        return ['prompt' => $prompt, 'answer' => $askTotal ? $alone + $more : $more, 'given' => $given + ['alone' => $alone, 'ask' => $askTotal ? 'total' : 'more']];
    }

    // ---- level 15 -----------------------------------------------------------------

    public static function t_contains_a_digit(): ?array {
        $top = 50 * self::r(2, 20);
        $digit = self::r(1, 9);
        [$with, $written] = [0, 0];
        for ($i = 1; $i <= $top; $i++) {
            $times = substr_count((string)$i, (string)$digit);
            $written += $times;
            $with += (int)($times > 0);
        }
        $range = 'from 1 to ' . self::n($top);
        switch (self::r(1, 3)) {
            case 1:
                return ['prompt' => "All the whole numbers $range are written in a list. How many times is the digit $digit written?", 'answer' => $written, 'given' => ['top' => $top, 'digit' => $digit, 'ask' => 'written']];
            case 2:
                return ['prompt' => "How many of the whole numbers $range are written without using the digit $digit at all?", 'answer' => $top - $with, 'given' => ['top' => $top, 'digit' => $digit, 'ask' => 'without']];
            default:
                return ['prompt' => "How many of the whole numbers $range have the digit $digit in them at least once?", 'answer' => $with, 'given' => ['top' => $top, 'digit' => $digit, 'ask' => 'with']];
        }
    }

    public static function t_consecutive_addends(): ?array {
        if (self::r(0, 1) === 1) {
            $n = self::r(10, 150);
            $odd = 0;
            for ($d = 1; $d <= $n; $d += 2) {
                $odd += (int)($n % $d === 0);
            }
            if ($odd < 3 || $odd > 8) {
                return null;
            }
            return [
                'prompt' => "The number 9 can be written as a sum of two or more consecutive positive whole numbers in exactly 2 ways: 4 + 5 and 2 + 3 + 4. In how many ways can $n be written as a sum of two or more consecutive positive whole numbers?",
                'answer' => $odd - 1,
                'given' => ['n' => $n, 'ask' => 'ways'],
            ];
        }
        $n = self::r(20, 250);
        $best = 1;
        for ($k = 2; $k * ($k + 1) <= 2 * $n; $k++) {
            if (($n - intdiv($k * ($k - 1), 2)) % $k === 0) {
                $best = $k;
            }
        }
        if ($best < 4) {
            return null;
        }
        return [
            'prompt' => "Consecutive positive whole numbers are added, and the sum is $n. (For example, 9 = 2 + 3 + 4 is a sum of 3 consecutive numbers.) What is the largest number of consecutive positive whole numbers that can have a sum of $n?",
            'answer' => $best,
            'given' => ['n' => $n, 'ask' => 'longest'],
        ];
    }

    public static function t_remainder_of_a_big_sum(): ?array {
        switch (self::r(1, 3)) {
            case 1:
                $m = self::pick([4, 6, 7, 8, 9, 11]);
                $factors = [self::r(21, 99), self::r(21, 99), self::r(21, 99)];
                $add = self::r(11, 99);
                $rem = 1;
                foreach ($factors as $factor) {
                    if ($factor % $m === 0 || $factor % $m === 1) {
                        return null;
                    }
                    $rem = $rem * ($factor % $m) % $m;
                }
                return [
                    'prompt' => 'What is the remainder when ' . implode(' × ', $factors) . " + $add is divided by $m?",
                    'answer' => ($rem + $add % $m) % $m,
                    'given' => ['ask' => 'product', 'factors' => $factors, 'add' => $add, 'm' => $m],
                ];
            case 2:
                [$base, $m, $word] = self::pick([[2, 5, 'twos'], [2, 7, 'twos'], [2, 9, 'twos'], [3, 5, 'threes'], [3, 7, 'threes'], [3, 10, 'threes'], [7, 10, 'sevens'], [3, 11, 'threes'], [3, 13, 'threes'], [2, 10, 'twos'], [4, 7, 'fours'], [7, 9, 'sevens']]);
                $n = self::r(20, 100);
                // the remainders repeat: find where
                $seen = [];
                $list = [];
                for ($i = 1, $rem = $base % $m; !isset($seen[$rem]); $i++, $rem = $rem * $base % $m) {
                    $seen[$rem] = $i;
                    $list[$i] = $rem;
                }
                $before = $seen[$rem] - 1;          // how many come before the cycle
                $cycle = count($list) - $before;
                $answer = $n <= $before ? $list[$n] : $list[$before + 1 + ($n - $before - 1) % $cycle];
                return [
                    'prompt' => "The number $base is multiplied by itself again and again: $base × $base × $base × … × $base, with $n $word in all. What is the remainder when this product is divided by $m?",
                    'answer' => $answer,
                    'given' => ['ask' => 'power', 'base' => $base, 'n' => $n, 'm' => $m],
                ];
            default:
                $m = self::pick([6, 7, 8, 9, 11, 12]);
                $n = self::r(30, 120);
                $half = $n % 2 === 0 ? [intdiv($n, 2), $n + 1] : [$n, intdiv($n + 1, 2)];
                return [
                    'prompt' => "What is the remainder when the sum 1 + 2 + 3 + … + $n is divided by $m?",
                    'answer' => ($half[0] % $m) * ($half[1] % $m) % $m,
                    'given' => ['ask' => 'sum', 'n' => $n, 'm' => $m],
                ];
        }
    }

    public static function t_path_around(): ?array {
        $width = self::r(1, 3);
        $long = self::r(8, 20);
        $short = self::r(4, 15);
        if ($short >= $long) {
            return null;
        }
        $area = ($long + 2 * $width) * ($short + 2 * $width) - $long * $short;
        $wide = self::count($width, 'meter') . ' wide';
        if (self::r(0, 1) === 1) {
            $price = self::pick([75, 125, 150, 175, 225, 250, 350, 450]);
            if ($area * $price % 100 !== 0) {
                return null;
            }
            [$inside, $path, $job] = self::pick([['garden', 'path', 'Paving the path'], ['lawn', 'gravel path', 'The gravel for the path'], ['flower bed', 'brick walk', 'Laying the brick walk']]);
            return [
                'prompt' => "A rectangular $inside is $long meters long and $short meters wide. A $path $wide goes all the way around it, on the outside. $job costs " . self::money($price) . " for each square meter. What does the whole $path cost, in dollars?",
                'answer' => intdiv($area * $price, 100),
                'given' => ['long' => $long, 'short' => $short, 'width' => $width, 'price' => $price, 'tiles' => false],
            ];
        }
        $price = self::pick([25, 50, 75, 125, 150]);
        return [
            'prompt' => "A rectangular swimming pool is $long meters long and $short meters wide. A deck $wide goes all the way around it. The deck is covered exactly with square tiles 50 cm on a side, which cost " . self::money($price) . ' each. What do the tiles for the whole deck cost, in dollars?',
            'answer' => intdiv(4 * $area * $price, 100),
            'given' => ['long' => $long, 'short' => $short, 'width' => $width, 'price' => $price, 'tiles' => true],
        ];
    }

    public static function t_ways_to_pay(): ?array {
        $name = [5 => 'nickels (5¢ each)', 10 => 'dimes (10¢ each)', 25 => 'quarters (25¢ each)'];
        $one = [5 => 'nickel', 10 => 'dime', 25 => 'quarter'];
        switch (self::r(1, 4)) {
            case 1:
                $amount = 5 * self::r(6, 20);
                $ways = 0;
                for ($q = 0; 25 * $q <= $amount; $q++) {
                    $ways += intdiv($amount - 25 * $q, 10) + 1;      // the dimes: 0 up to as many as fit; nickels make up the rest
                }
                return [
                    'prompt' => 'A way to pay does not have to use every kind of coin. In how many different ways can exactly ' . self::money($amount) . " be paid using only {$name[5]}, {$name[10]} and {$name[25]}?",
                    'answer' => $ways,
                    'given' => ['amount' => $amount, 'coins' => [5, 10, 25], 'each' => false],
                ];
            case 2:
                $amount = 5 * self::r(11, 22);
                $ways = 0;
                for ($q = 1; 25 * $q + 15 <= $amount; $q++) {
                    $ways += intdiv($amount - 25 * $q - 15, 10) + 1;
                }
                if ($ways < 3) {
                    return null;
                }
                return [
                    'prompt' => 'In how many different ways can exactly ' . self::money($amount) . " be paid using only {$name[5]}, {$name[10]} and {$name[25]}, with at least one coin of each of the three kinds?",
                    'answer' => $ways,
                    'given' => ['amount' => $amount, 'coins' => [5, 10, 25], 'each' => true],
                ];
            default:
                [$small, $big] = [10, 25];
                $amount = 5 * self::r(20, 90);
                $ways = 0;
                for ($b = 1; $big * $b + $small <= $amount; $b++) {
                    $ways += (int)(($amount - $big * $b) % $small === 0);
                }
                if ($ways < 3) {
                    return null;
                }
                return [
                    'prompt' => 'In how many different ways can exactly ' . self::money($amount) . " be paid using only {$name[$small]} and {$name[$big]}, with at least one {$one[$small]} and at least one {$one[$big]}?",
                    'answer' => $ways,
                    'given' => ['amount' => $amount, 'coins' => [$small, $big], 'each' => true],
                ];
        }
    }

    public static function t_two_speeds_same_distance(): ?array {
        [$p, $q, $words] = self::pick([[1, 3, 'first third'], [2, 3, 'first two thirds'], [1, 4, 'first quarter'], [3, 4, 'first three quarters'], [1, 5, 'first fifth'], [2, 5, 'first two fifths'], [3, 5, 'first three fifths'], [4, 5, 'first four fifths']]);
        [$a] = self::names(1);
        if (self::r(0, 1) === 1) {
            [$v1, $v2] = [self::pick([30, 36, 40, 45, 48, 50, 60]), self::pick([30, 36, 40, 45, 48, 50, 60])];
            $distance = $q * self::r(4, 60);
            [$verb, $done] = ['drives', 'driven'];
        } else {
            [$v1, $v2] = [self::pick([8, 9, 10, 12, 15, 16, 18, 20, 24]), self::pick([8, 9, 10, 12, 15, 16, 18, 20, 24])];
            $distance = $q * self::r(2, 12);
            [$verb, $done] = ['cycles', 'ridden'];
        }
        $first = intdiv($distance * $p, $q);
        $rest = $distance - $first;
        if ($v1 === $v2 || 60 * $first % $v1 !== 0 || 60 * $rest % $v2 !== 0) {
            return null;
        }
        $minutes = intdiv(60 * $first, $v1) + intdiv(60 * $rest, $v2);
        if ($minutes > 480 || $minutes < 40) {
            return null;
        }
        $start = "$a $verb $distance miles. The $words of the distance is $done at $v1 miles per hour and the rest at $v2 miles per hour. ";
        $given = ['distance' => $distance, 'p' => $p, 'q' => $q, 'v1' => $v1, 'v2' => $v2];
        if (self::r(0, 1) === 1) {
            if (60 * $distance % $minutes !== 0 || 2 * 60 * $distance === ($v1 + $v2) * $minutes) {
                return null;        // not whole, or just the mean of the two speeds
            }
            return ['prompt' => $start . "What is $a's average speed for the whole trip, in miles per hour?", 'answer' => intdiv(60 * $distance, $minutes), 'given' => $given + ['ask' => 'speed']];
        }
        return ['prompt' => $start . 'How many minutes does the whole trip take?', 'answer' => $minutes, 'given' => $given + ['ask' => 'minutes']];
    }

    // ---- level 16 -----------------------------------------------------------------

    public static function t_exactly_three_factors(): ?array {
        $start = 'The factors of a number are the whole numbers that divide it exactly, 1 and the number itself included. ';
        switch (self::r(1, 3)) {
            case 1:
                $top = self::r(30, 550);
                $count = 0;
                for ($p = 2; $p * $p <= $top; $p++) {
                    $count += (int)self::isPrime($p);
                }
                return ['prompt' => $start . "How many whole numbers from 1 to $top have exactly 3 factors?", 'answer' => $count, 'given' => ['ask' => 'count', 'factors' => 3, 'top' => $top]];
            case 2:
                $top = self::r(30, 400);
                $sum = 0;
                for ($p = 2; $p * $p <= $top; $p++) {
                    $sum += self::isPrime($p) ? $p * $p : 0;
                }
                return ['prompt' => $start . "What is the sum of all the whole numbers from 1 to $top that have exactly 3 factors?", 'answer' => $sum, 'given' => ['ask' => 'sum', 'factors' => 3, 'top' => $top]];
            default:
                $top = self::r(12, 50);
                $count = 0;
                for ($p = 2; $p <= $top; $p++) {
                    if (!self::isPrime($p)) {
                        continue;
                    }
                    $count += (int)($p * $p * $p <= $top);                  // a prime cubed
                    for ($q = $p + 1; $p * $q <= $top; $q++) {             // two different primes multiplied
                        $count += (int)self::isPrime($q);
                    }
                }
                return ['prompt' => $start . "How many whole numbers from 1 to $top have exactly 4 factors?", 'answer' => $count, 'given' => ['ask' => 'count', 'factors' => 4, 'top' => $top]];
        }
    }

    public static function t_digits_and_divisibility(): ?array {
        $pattern = self::pick(['AddB', 'dAdB', 'ddAB', 'dABd', 'AdBd']);
        [$x, $y] = self::pick([[5, 9], [4, 9], [3, 8], [2, 9], [3, 5], [3, 4], [8, 9], [5, 9], [4, 9], [8, 9]]);
        $shown = '';
        foreach (str_split($pattern) as $at => $char) {
            $shown .= $char === 'd' ? (string)self::r($at === 0 ? 1 : 0, 9) : $char;
        }
        $fits = [];
        for ($a = ($shown[0] === 'A' ? 1 : 0); $a <= 9; $a++) {
            for ($b = 0; $b <= 9; $b++) {
                $number = (int)strtr($shown, ['A' => (string)$a, 'B' => (string)$b]);
                if ($number % ($x * $y) === 0) {           // the two divisors share no factor
                    $fits[] = $number;
                }
            }
        }
        if (count($fits) < 2) {
            return null;
        }
        $start = "In the four-digit number $shown, each of the letters A and B stands for a digit (they may be the same digit" . ($shown[0] === 'A' ? ', and A is not 0' : '') . "). The number is divisible by both $x and $y. ";
        $given = ['shown' => $shown, 'divisors' => [$x, $y]];
        switch (self::r(1, 3)) {
            case 1:
                if (count($fits) > 9) {
                    return null;
                }
                return ['prompt' => $start . 'How many different numbers could it be?', 'answer' => count($fits), 'given' => $given + ['ask' => 'count']];
            case 2:
                return ['prompt' => $start . 'What is the largest number it could be?', 'answer' => max($fits), 'given' => $given + ['ask' => 'largest']];
            default:
                return ['prompt' => $start . 'What is the smallest number it could be?', 'answer' => min($fits), 'given' => $given + ['ask' => 'smallest']];
        }
    }

    public static function t_sum_reaches_target(): ?array {
        $first = self::r(1, 9);
        $step = self::r(2, 9);
        $list = implode(', ', [$first, $first + $step, $first + 2 * $step, $first + 3 * $step]) . ', …';
        $kind = self::r(1, 3);
        if ($kind === 1) {
            $terms = self::r(12, 40);
            $sum = 0;
            for ($i = 0; $i < $terms; $i++) {
                $sum += $first + $i * $step;
            }
            return [
                'prompt' => "The numbers $list go up by $step each time. They are added in order, starting with $first. How many of them must be added for the sum to be exactly " . self::n($sum) . '?',
                'answer' => $terms,
                'given' => ['first' => $first, 'step' => $step, 'target' => $sum, 'ask' => 'exactly'],
            ];
        }
        $target = 50 * self::r(4, 40);
        for ($terms = 0, $sum = 0; $sum <= $target; $terms++) {
            $sum += $first + $terms * $step;
        }
        if ($kind === 2) {
            return [
                'prompt' => "The numbers $list go up by $step each time. They are added in order, starting with $first. What is the smallest number of them that must be added for the sum to be more than " . self::n($target) . '?',
                'answer' => $terms,
                'given' => ['first' => $first, 'step' => $step, 'target' => $target, 'ask' => 'more'],
            ];
        }
        [$a] = self::names(1);
        return [
            'prompt' => "$a saves \$$first in the first week, and in every week after that saves \$$step more than in the week before. After how many weeks has $a first saved more than \$" . self::n($target) . ' in all?',
            'answer' => $terms,
            'given' => ['first' => $first, 'step' => $step, 'target' => $target, 'ask' => 'more'],
        ];
    }

    public static function t_after_the_transfer(): ?array {
        [$a, $b] = [self::r(1, 7), self::r(1, 7)];
        [$c, $d] = [self::r(1, 7), self::r(1, 7)];
        if (self::gcd($a, $b) !== 1 || self::gcd($c, $d) !== 1 || $a + $b === $c + $d || $a * $d <= $b * $c) {
            return null;        // the first one must have a smaller share afterwards
        }
        $total = self::lcm($a + $b, $c + $d) * self::r(1, 6);
        if ($total > 360 || $total < 20) {
            return null;
        }
        $before = intdiv($a * $total, $a + $b);
        $after = intdiv($c * $total, $c + $d);
        $gift = $before - $after;
        if ($gift < 2) {
            return null;
        }
        [$one, $two] = self::names(2);
        [$things, $unit] = self::pick([['stickers', 'stickers'], ['marbles', 'marbles'], ['baseball cards', 'cards'], ['dollars', 'dollars'], ['beads', 'beads']]);
        $start = $things === 'dollars'
            ? "The amounts of money that $one and $two have are in the ratio $a : $b, $one's to $two's. $one gives $two \$$gift, and then the amounts, in the same order, are in the ratio $c : $d. "
            : "$one and $two have $things in the ratio $a : $b, $one's to $two's. $one gives $two " . self::count($gift, rtrim($unit, 's')) . ", and then the ratio, in the same order, is $c : $d. ";
        $many = $things === 'dollars' ? 'How many dollars' : "How many $unit";
        $given = ['before' => [$a, $b], 'after' => [$c, $d], 'gift' => $gift];
        switch (self::r(1, 3)) {
            case 1:
                return ['prompt' => $start . "$many did $two have at first?", 'answer' => $total - $before, 'given' => $given + ['ask' => 'second']];
            case 2:
                return ['prompt' => $start . "$many do the two of them have altogether?", 'answer' => $total, 'given' => $given + ['ask' => 'total']];
            default:
                return ['prompt' => $start . "$many did $one have at first?", 'answer' => $before, 'given' => $given + ['ask' => 'first']];
        }
    }

    public static function t_most_and_least_overlap(): ?array {
        if (self::r(1, 3) === 1) {
            [$who, $like, $all] = self::pick([
                ['students', ['have a dog', 'have a cat', 'have a fish'], 'have all three'],
                ['children', ['like apples', 'like pears', 'like plums'], 'like all three'],
                ['campers', ['can swim', 'can ride a bike', 'can skate'], 'can do all three'],
                ['students', ['play soccer', 'play chess', 'play the piano'], 'do all three'],
            ]);
            $n = self::r(15, 24);
            $sizes = [self::r(intdiv($n, 2), $n - 1), self::r(intdiv($n, 2), $n - 1), self::r(intdiv($n, 2), $n - 1)];
            $least = array_sum($sizes) - 2 * $n;
            if ($least < 1 || count(array_unique($sizes)) < 3) {
                return null;
            }
            return [
                'prompt' => "In a group of $n $who, {$sizes[0]} {$like[0]}, {$sizes[1]} {$like[1]} and {$sizes[2]} {$like[2]}. What is the smallest possible number of $who who $all?",
                'answer' => $least,
                'given' => ['n' => $n, 'sizes' => $sizes, 'ask' => 'three'],
            ];
        }
        [$who, $like, $both] = self::pick([
            ['children', ['like apples', 'like pears'], 'like both'],
            ['students', ['play soccer', 'play chess'], 'do both'],
            ['campers', ['can swim', 'can ride a bike'], 'can do both'],
            ['students', ['have a dog', 'have a cat'], 'have both'],
            ['children', ['speak Spanish', 'speak French'], 'speak both'],
        ]);
        $n = self::r(20, 45);
        $sizes = [self::r(8, $n - 2), self::r(8, $n - 2)];
        $least = $sizes[0] + $sizes[1] - $n;
        $most = min($sizes);
        if ($least < 1 || $sizes[0] === $sizes[1] || $most - $least < 2) {
            return null;
        }
        $start = "In a group of $n $who, {$sizes[0]} {$like[0]} and {$sizes[1]} {$like[1]}. Nothing else is known about the group, so the number of $who who $both could be any of several numbers. ";
        if (self::r(0, 1) === 1) {
            return ['prompt' => $start . 'What is the difference between the largest number it could be and the smallest number it could be?', 'answer' => $most - $least, 'given' => ['n' => $n, 'sizes' => $sizes, 'ask' => 'difference']];
        }
        return ['prompt' => $start . 'What is the sum of the largest number it could be and the smallest number it could be?', 'answer' => $most + $least, 'given' => ['n' => $n, 'sizes' => $sizes, 'ask' => 'sum']];
    }

    public static function t_calendar_arithmetic(): ?array {
        $from = self::r(0, 9);                                  // January to October
        $to = $from + self::r(1, 2);
        $day = self::r(1, self::MONTHS[$from][1]);
        $weekday = self::r(0, 6);
        $target = self::r(0, 6);
        $kind = self::r(1, 3);
        // the days from the date to the 1st of the later month
        $toFirst = self::MONTHS[$from][1] - $day + 1;
        for ($m = $from + 1; $m < $to; $m++) {
            $toFirst += self::MONTHS[$m][1];
        }
        $firstIs = ($weekday + $toFirst) % 7;                   // the weekday of the 1st of the later month
        $first = 1 + ($target - $firstIs + 7) % 7;              // the first day of that month that is the target weekday
        [$fromName, $toName] = [self::MONTHS[$from][0], self::MONTHS[$to][0]];
        $lengths = [];
        for ($m = $from; $m <= ($kind === 2 ? $to : $to - 1); $m++) {
            $lengths[] = self::MONTHS[$m][0] . ' has ' . self::MONTHS[$m][1] . ' days';
        }
        $start = "In a certain year, $fromName $day is a " . self::WEEKDAYS[$weekday] . '. ' . self::listed($lengths) . '. ';
        $given = ['from' => $from, 'day' => $day, 'weekday' => $weekday, 'to' => $to, 'target' => $target];
        $targetName = self::WEEKDAYS[$target];
        switch ($kind) {
            case 1:
                return ['prompt' => $start . "What day of the month is the first $targetName in $toName?", 'answer' => $first, 'given' => $given + ['ask' => 'first']];
            case 2:
                return [
                    'prompt' => $start . "What day of the month is the last $targetName in $toName?",
                    'answer' => $first + 7 * intdiv(self::MONTHS[$to][1] - $first, 7),
                    'given' => $given + ['ask' => 'last'],
                ];
            default:
                $end = self::r(1, self::MONTHS[$to][1]);
                $span = $toFirst + $end - 1;                    // days from the first date to the last
                $wait = ($target - $weekday + 7) % 7;           // days until the first target weekday
                if ($wait > $span) {
                    return null;
                }
                return [
                    'prompt' => $start . "How many of the days from $fromName $day to $toName $end, counting both of those dates, are {$targetName}s?",
                    'answer' => intdiv($span - $wait, 7) + 1,
                    'given' => $given + ['ask' => 'count', 'end' => $end],
                ];
        }
    }
}
