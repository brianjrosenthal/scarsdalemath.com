<?php
declare(strict_types=1);

/**
 * Multi-skill problems (MixedSkillsPuzzles), levels 9 to 12: the middle of
 * the Medium section. Each is a typical mid-contest Math Olympiad problem
 * with two real steps: a mean worked backwards, shares in a three-part
 * ratio, a square against a rectangle, numbers with an odd number of
 * factors, digit sums with a divisibility rule, work done alone and then
 * together (9); consecutive odd numbers, a percent of one number that is a
 * percent of another, a number and its reverse, a head start, a triangle in
 * a rectangle, primes and parity (10); two remainders, a pattern from two
 * of its numbers, workers and days, a Venn diagram with "neither", a price
 * before its discount, a long list to add up (11); every rectangle of an
 * area, handshakes backwards, a number minus its reverse, a time of
 * arrival, five numbers from their mean and median, GCF with LCM (12).
 */
final class MixedSkillsC {
    use MixedSkillsCore;

    /** name => ['level' =>, 'skills' => [keys of MixedSkillsPuzzles::SKILL_NAMES], 'about' => what the two steps are] */
    public const TYPES = [
        // Level 9
        'removed_number' => ['level' => 9, 'skills' => ['averages', 'equations'], 'about' => 'From two means to two totals, then the number that was taken away is their difference.'],
        'three_part_ratio' => ['level' => 9, 'skills' => ['ratios', 'equations'], 'about' => 'From the difference between two shares of a three-part ratio to one part, then to another share or the total.'],
        'square_and_rectangle' => ['level' => 9, 'skills' => ['area', 'equations'], 'about' => 'From a rectangle to the square with the same perimeter, then the difference of the two areas.'],
        'odd_number_of_factors' => ['level' => 9, 'skills' => ['factors', 'counting'], 'about' => 'Only squares have an odd number of factors (only squares of primes have three); then count them in a range.'],
        'digit_sum_extremes' => ['level' => 9, 'skills' => ['cryptarithms', 'divisibility'], 'about' => 'The divisibility rule fixes the last digits, then the digit sum is shared out to make the number as small or as large as possible.'],
        'alone_then_together' => ['level' => 9, 'skills' => ['work', 'fractions'], 'about' => 'The fraction of a job done by one person alone, then the time two people take for the rest.'],
        // Level 10
        'consecutive_odds' => ['level' => 10, 'skills' => ['sequences', 'equations'], 'about' => 'From the sum of consecutive odd or even numbers to the middle, then to the ends or their product.'],
        'percent_equals_percent' => ['level' => 10, 'skills' => ['percents', 'ratios'], 'about' => 'A percent of one number equal to a percent of another gives their ratio; the sum or difference then gives the numbers.'],
        'reversed_sum' => ['level' => 10, 'skills' => ['cryptarithms', 'divisibility'], 'about' => 'A two-digit number plus its reverse is 11 times its digit sum; then list the numbers with that digit sum.'],
        'head_start' => ['level' => 10, 'skills' => ['distance', 'rates'], 'about' => 'The distance of a head start, then the time to close it at the difference of the two speeds.'],
        'shaded_triangle' => ['level' => 10, 'skills' => ['area', 'fractions'], 'about' => 'Fractions of the sides of a rectangle give a triangle; its area is taken from the rectangle\'s.'],
        'primes_and_parity' => ['level' => 10, 'skills' => ['primes', 'logic'], 'about' => 'An odd sum or difference of two primes means one of them is 2; then find the other and combine them.'],
        // Level 11
        'two_remainders' => ['level' => 11, 'skills' => ['remainders', 'factors'], 'about' => 'Find a number with two different remainders, then step by the LCM of the divisors past a bound.'],
        'sequence_from_two_terms' => ['level' => 11, 'skills' => ['sequences', 'equations'], 'about' => 'From two numbers of an arithmetic pattern to its step, then to a far number or the first.'],
        'workers_and_days' => ['level' => 11, 'skills' => ['rates', 'ratios'], 'about' => 'From workers, days and output to what one worker does in a day, then scale both the workers and the days.'],
        'venn_with_neither' => ['level' => 11, 'skills' => ['venn', 'equations'], 'about' => 'Take away those who do neither, find the overlap, then those who do only one.'],
        'back_to_the_price' => ['level' => 11, 'skills' => ['percents', 'equations'], 'about' => 'From a sale price back to the full price, then to the saving or to the price at another discount.'],
        'terms_then_sum' => ['level' => 11, 'skills' => ['sequences', 'shortcuts'], 'about' => 'Count the numbers in an arithmetic list from its first and last, then add them by pairing.'],
        // Level 12
        'all_the_rectangles' => ['level' => 12, 'skills' => ['area', 'factors', 'counting'], 'about' => 'List the factor pairs of an area, then compare the perimeters of the rectangles they make.'],
        'handshakes_backwards' => ['level' => 12, 'skills' => ['triangular', 'equations'], 'about' => 'From a number of handshakes back to the number of people, then the handshakes after more arrive.'],
        'minus_reversed' => ['level' => 12, 'skills' => ['cryptarithms', 'equations'], 'about' => 'A number minus its reverse is 9 times the difference of its digits; with their sum, find both digits.'],
        'arrival_time' => ['level' => 12, 'skills' => ['distance', 'conversion'], 'about' => 'Distance and speed give a driving time in hours and minutes, then clock arithmetic past noon.'],
        'five_numbers' => ['level' => 12, 'skills' => ['averages', 'logic'], 'about' => 'The mean gives the total and the median fixes the middle; make the other three as small as they can be.'],
        'gcf_and_lcm' => ['level' => 12, 'skills' => ['factors', 'equations'], 'about' => 'The product of two numbers is their GCF times their LCM; divide by the number that is known.'],
    ];

    // ---------------------------------------------------------------- Level 9

    public static function t_removed_number(): ?array {
        $n = self::r(5, 9);
        $mean = self::r(12, 40);
        $rest = $mean + self::pick([-4, -3, -2, -1, 1, 2, 3, 4]);
        $removed = $n * $mean - ($n - 1) * $rest;
        if ($removed < 1) {
            return null;
        }
        $given = ['count' => $n, 'mean' => $mean, 'rest' => $rest];
        if (self::r(0, 1) === 0) {
            return [
                'prompt' => "The mean of $n numbers is $mean. When one of the numbers is taken away, the mean of the other " . ($n - 1) . " numbers is $rest. What number was taken away?",
                'answer' => $removed,
                'given' => $given,
            ];
        }
        [$who] = self::names(1);
        [$thing, $unit] = self::pick([['pumpkins', 'pounds'], ['watermelons', 'pounds'], ['parcels', 'ounces'], ['fish', 'ounces']]);
        return [
            'prompt' => "$who weighs $n $thing, and their mean weight is $mean $unit. Then one of them is sold, and the mean weight of the other " . ($n - 1) . " is $rest $unit. How many $unit does the one that was sold weigh?",
            'answer' => $removed,
            'given' => $given,
        ];
    }

    public static function t_three_part_ratio(): ?array {
        $a = self::r(1, 4);
        $b = $a + self::r(1, 3);
        $c = $b + self::r(1, 4);
        if (self::gcd(self::gcd($a, $b), $c) !== 1) {
            return null;
        }
        $unit = self::r(3, 12);
        $who = self::names(3);
        $parts = self::shuffled([$a, $b, $c]);                      // the share of each person, in the order they are named
        $most = $who[array_search($c, $parts, true)];
        $least = $who[array_search($a, $parts, true)];
        $middle = $who[array_search($b, $parts, true)];
        $thing = self::pick(['stickers', 'marbles', 'shells', 'cards', 'beads']);
        $difference = ($c - $a) * $unit;
        $start = "{$who[0]}, {$who[1]} and {$who[2]} share some $thing in the ratio {$parts[0]} : {$parts[1]} : {$parts[2]}, in that order. $most gets $difference more $thing than $least.";
        $given = ['parts' => $parts, 'difference' => $difference, 'most' => array_search($c, $parts, true), 'least' => array_search($a, $parts, true)];
        if (self::r(0, 1) === 0) {
            return ['prompt' => "$start How many $thing does $middle get?", 'answer' => $b * $unit, 'given' => $given + ['ask' => 'middle']];
        }
        return ['prompt' => "$start How many $thing do they share altogether?", 'answer' => ($a + $b + $c) * $unit, 'given' => $given + ['ask' => 'total']];
    }

    public static function t_square_and_rectangle(): ?array {
        $length = self::r(7, 30);
        $width = self::r(2, 20);
        if ($length - $width < 2 || ($length + $width) % 2 !== 0) {
            return null;
        }
        $side = intdiv($length + $width, 2);
        $given = ['length' => $length, 'width' => $width];
        if (self::r(0, 1) === 0) {
            return [
                'prompt' => "A square and a rectangle have the same perimeter. The rectangle is $length cm long and $width cm wide. How many square centimeters larger is the area of the square than the area of the rectangle?",
                'answer' => $side * $side - $length * $width,
                'given' => $given,
            ];
        }
        [$who] = self::names(1);
        return [
            'prompt' => "$who bends a piece of wire into a rectangle $length cm long and $width cm wide. Then $who straightens the wire and bends all of it into a square. How many square centimeters larger is the area inside the square than the area inside the rectangle?",
            'answer' => $side * $side - $length * $width,
            'given' => $given,
        ];
    }

    public static function t_odd_number_of_factors(): ?array {
        $example = 'The factors of 12 are 1, 2, 3, 4, 6 and 12, so 12 has 6 factors.';
        $kind = self::r(0, 2);
        if ($kind === 0) {
            [$from, $to] = [1, self::r(30, 450)];
        } elseif ($kind === 1) {
            [$from, $to] = [self::r(10, 99), self::r(150, 500)];
        } else {
            [$from, $to] = [self::r(1, 30), self::r(60, 600)];
        }
        $count = 0;
        for ($root = 1; $root * $root <= $to; $root++) {
            if ($root * $root >= $from && ($kind !== 2 || self::isPrime($root))) {
                $count++;
            }
        }
        if ($count < 2) {
            return null;
        }
        $what = $kind === 2 ? 'exactly 3 factors' : 'an odd number of factors';
        return [
            'prompt' => "$example How many of the whole numbers from $from to $to have $what?",
            'answer' => $count,
            'given' => ['from' => $from, 'to' => $to, 'three' => $kind === 2],
        ];
    }

    public static function t_digit_sum_extremes(): ?array {
        if (self::r(0, 2) === 0) {
            // Any number of digits: the smallest of all.
            $divisor = self::pick([2, 5]);
            $sum = self::r(12, 30);
            for ($number = 1; ; $number++) {
                if ($number % $divisor === 0 && array_sum(str_split((string)$number)) === $sum) {
                    break;
                }
            }
            $rule = $divisor === 2 ? 'is even' : 'is divisible by 5';
            return [
                'prompt' => "What is the smallest whole number that $rule and whose digits add up to $sum?",
                'answer' => $number,
                'given' => ['digits' => 0, 'divisor' => $divisor, 'sum' => $sum, 'largest' => false],
            ];
        }
        $divisor = self::pick([2, 4, 5, 8]);
        $sum = self::r(6, 24);
        $largest = self::r(0, 1) === 1;
        $found = null;
        for ($number = 100; $number <= 999; $number++) {
            if ($number % $divisor === 0 && array_sum(str_split((string)$number)) === $sum) {
                $found = $number;
                if (!$largest) {
                    break;
                }
            }
        }
        if ($found === null) {
            return null;
        }
        $rule = $divisor === 2 ? 'is even' : "is divisible by $divisor";
        return [
            'prompt' => 'What is the ' . ($largest ? 'largest' : 'smallest') . " three-digit number that $rule and whose digits add up to $sum?",
            'answer' => $found,
            'given' => ['digits' => 3, 'divisor' => $divisor, 'sum' => $sum, 'largest' => $largest],
        ];
    }

    public static function t_alone_then_together(): ?array {
        $a = self::r(2, 12);
        $b = self::r(2, 12);
        $alone = self::r(1, 6);
        if ($a === $b || 2 * $alone > $a || (60 * ($a - $alone) * $b) % ($a + $b) !== 0) {
            return null;
        }
        $minutes = intdiv(60 * ($a - $alone) * $b, $a + $b);
        if ($minutes < 20 || $minutes % 15 !== 0) {                  // quarter hours: the fractions stay friendly
            return null;
        }
        [$first, $second] = self::names(2);
        $job = self::pick(['paint a fence', 'mow a field', 'rake a yard', 'wash all the windows of a school', 'shovel a long driveway', 'weed a garden']);
        $start = "Working alone, $first can $job in $a hours and $second can do it in $b hours. $first starts the job alone. After " . self::count($alone, 'hour') . ", $second joins in, and they finish the job together.";
        $given = ['a' => $a, 'b' => $b, 'alone' => $alone];
        if ($minutes % 60 === 0) {
            return ['prompt' => "$start For how many hours do they work together?", 'answer' => intdiv($minutes, 60), 'given' => $given + ['unit' => 'hours']];
        }
        return ['prompt' => "$start For how many minutes do they work together?", 'answer' => $minutes, 'given' => $given + ['unit' => 'minutes']];
    }

    // --------------------------------------------------------------- Level 10

    public static function t_consecutive_odds(): ?array {
        $n = self::r(4, 7);
        $odd = self::r(0, 1) === 1;
        $first = 2 * self::r(2, 45) + ($odd ? 1 : 0);
        $last = $first + 2 * ($n - 1);
        $sum = intdiv($n * ($first + $last), 2);
        $kind = $odd ? 'odd' : 'even';
        $start = "The sum of $n consecutive $kind numbers is " . self::n($sum) . '.';
        $given = ['count' => $n, 'odd' => $odd, 'sum' => $sum];
        $ask = self::r(0, 2);
        if ($ask === 0) {
            return ['prompt' => "$start What is the largest of the $n numbers?", 'answer' => $last, 'given' => $given + ['ask' => 'largest']];
        }
        if ($ask === 1) {
            return ['prompt' => "$start What is the smallest of the $n numbers?", 'answer' => $first, 'given' => $given + ['ask' => 'smallest']];
        }
        if ($first > 30) {
            return null;
        }
        return ['prompt' => "$start What is the product of the smallest and the largest of the $n numbers?", 'answer' => $first * $last, 'given' => $given + ['ask' => 'product']];
    }

    public static function t_percent_equals_percent(): ?array {
        $a = self::pick([10, 20, 25, 30, 40, 50, 60, 75, 80]);
        $b = self::pick([10, 20, 25, 30, 40, 50, 60, 75, 80]);
        if ($a === $b) {
            return null;
        }
        // a% of X = b% of Y, so X : Y = b : a.
        $g = self::gcd($a, $b);
        $k = self::r(2, 40);
        [$x, $y] = [intdiv($b, $g) * $k, intdiv($a, $g) * $k];
        if (($a * $x) % 100 !== 0 || $x + $y > 300 || $x + $y < 20) {
            return null;
        }
        $useSum = self::r(0, 1) === 1;
        $askFirst = self::r(0, 1) === 1;
        $given = ['a' => $a, 'b' => $b, 'relation' => $useSum ? 'sum' : 'difference', 'value' => $useSum ? $x + $y : abs($x - $y), 'ask' => $askFirst ? 'first' : 'second'];
        if (self::r(0, 1) === 0) {
            $fact = $useSum ? 'The two numbers add up to ' . ($x + $y) . '.' : 'The ' . ($x > $y ? 'first number is ' . ($x - $y) . ' more than the second' : 'second number is ' . ($y - $x) . ' more than the first') . '.';
            return [
                'prompt' => "$a% of one number is equal to $b% of a second number. $fact What is the " . ($askFirst ? 'first' : 'second') . ' number?',
                'answer' => $askFirst ? $x : $y,
                'given' => $given,
            ];
        }
        [$first, $second] = self::names(2);
        $thing = self::pick(['stickers', 'marbles', 'trading cards', 'stamps', 'shells']);
        $fact = $useSum ? 'Together they have ' . ($x + $y) . " $thing." : ($x > $y ? "$first has " . ($x - $y) . " more $thing than $second." : "$second has " . ($y - $x) . " more $thing than $first.");
        return [
            'prompt' => "$a% of the number of $thing that $first has is equal to $b% of the number that $second has. $fact How many $thing does " . ($askFirst ? $first : $second) . ' have?',
            'answer' => $askFirst ? $x : $y,
            'given' => $given,
        ];
    }

    public static function t_reversed_sum(): ?array {
        $digitSum = self::r(4, 16);
        $numbers = [];
        for ($tens = 1; $tens <= 9; $tens++) {
            $units = $digitSum - $tens;
            if ($units >= 1 && $units <= 9) {
                $numbers[] = 10 * $tens + $units;
            }
        }
        $total = 11 * $digitSum;
        $start = "Neither digit of a two-digit number is 0. When its two digits are written in the opposite order and the new number is added to the original number, the total is $total.";
        $ask = self::pick(['count', 'largest', 'smallest', 'odd']);
        $odd = count(array_filter($numbers, static fn(int $x): bool => $x % 2 === 1));
        [$question, $answer] = [
            'count' => ['How many different numbers could the original number be?', count($numbers)],
            'largest' => ['What is the largest that the original number could be?', max($numbers)],
            'smallest' => ['What is the smallest that the original number could be?', min($numbers)],
            'odd' => ['How many different odd numbers could the original number be?', $odd],
        ][$ask];
        if ($ask === 'odd' && $odd < 2) {
            return null;
        }
        return ['prompt' => "$start $question", 'answer' => $answer, 'given' => ['total' => $total, 'ask' => $ask]];
    }

    public static function t_head_start(): ?array {
        [$slow, $fast, $place, $low, $high] = self::pick([
            ['A hiker', 'a cyclist', 'a campsite', 3, 5],
            ['A jogger', 'a cyclist', 'a park gate', 5, 8],
            ['A rowboat', 'a motorboat', 'a dock', 3, 6],
            ['A tractor', 'a truck', 'a farm', 10, 20],
            ['A barge', 'a ferry', 'a harbor', 6, 12],
            ['A horse and cart', 'a car', 'a village', 6, 12],
        ]);
        $v1 = self::r($low, $high);
        $v2 = $v1 + self::r(2, 4) * self::r(1, 6);
        $head = self::pick([10, 15, 20, 30, 40, 45, 60, 90]);
        if ($v2 > 6 * $v1 || ($v1 * $head) % ($v2 - $v1) !== 0) {
            return null;
        }
        $minutes = intdiv($v1 * $head, $v2 - $v1);
        if ($minutes < 5 || $minutes > 180) {
            return null;
        }
        $the = 'the ' . substr($fast, strpos($fast, ' ') + 1);
        $theSlow = 'the ' . strtolower(substr($slow, strpos($slow, ' ') + 1));
        $thePlace = 'the ' . substr($place, 2);
        $start = "$slow leaves $place and travels at $v1 miles per hour. " . ucfirst($fast) . " leaves $thePlace " . self::count($head, 'minute') . " later and follows the same route at $v2 miles per hour.";
        $given = ['v1' => $v1, 'v2' => $v2, 'head' => $head];
        if (($v2 * $minutes) % 60 === 0 && self::r(0, 1) === 0) {
            return ['prompt' => "$start How many miles from $thePlace does $the catch up with $theSlow?", 'answer' => intdiv($v2 * $minutes, 60), 'given' => $given + ['ask' => 'miles']];
        }
        return ['prompt' => "$start How many minutes after leaving does $the catch up with $theSlow?", 'answer' => $minutes, 'given' => $given + ['ask' => 'minutes']];
    }

    /** The fractions a side is cut at, and how they are said. */
    public const FRACTION_WORDS = ['1/2' => 'half', '1/3' => 'one third', '1/4' => 'one quarter', '2/3' => 'two thirds', '3/4' => 'three quarters'];

    public static function t_shaded_triangle(): ?array {
        $length = self::r(6, 24);
        $width = self::r(4, 16);
        if ($length <= $width) {
            return null;
        }
        $f1 = self::pick(array_keys(self::FRACTION_WORDS));
        [$n1, $d1] = array_map('intval', explode('/', $f1));
        if (($length * $n1) % $d1 !== 0) {
            return null;
        }
        if (self::r(0, 1) === 0) {
            // A corner is cut off.
            $f2 = self::pick(array_keys(self::FRACTION_WORDS));
            [$n2, $d2] = array_map('intval', explode('/', $f2));
            if (($width * $n2) % $d2 !== 0) {
                return null;
            }
            [$p, $q] = [intdiv($length * $n1, $d1), intdiv($width * $n2, $d2)];
            if (($p * $q) % 2 !== 0) {
                return null;
            }
            return [
                'prompt' => "A rectangular sheet of paper is $length cm long and $width cm wide. A triangle is cut off one corner with a single straight cut. Two sides of the triangle lie along the edges of the paper: one is " . self::FRACTION_WORDS[$f1] . ' as long as a long edge, and the other is ' . self::FRACTION_WORDS[$f2] . ' as long as a short edge. What is the area of the paper that is left, in square centimeters?',
                'answer' => $length * $width - intdiv($p * $q, 2),
                'given' => ['kind' => 'corner', 'length' => $length, 'width' => $width, 'along' => $f1, 'across' => $f2],
            ];
        }
        $base = intdiv($length * $n1, $d1);
        if (($base * $width) % 2 !== 0) {
            return null;
        }
        return [
            'prompt' => "A rectangle is $length cm long and $width cm wide. A triangle is drawn inside it. One side of the triangle lies along a long side of the rectangle and is " . self::FRACTION_WORDS[$f1] . ' as long as that side. The opposite corner of the triangle is on the other long side of the rectangle. What is the area of the part of the rectangle that is outside the triangle, in square centimeters?',
            'answer' => $length * $width - intdiv($base * $width, 2),
            'given' => ['kind' => 'inside', 'length' => $length, 'width' => $width, 'along' => $f1],
        ];
    }

    public static function t_primes_and_parity(): ?array {
        $other = self::r(3, 199);
        if (!self::isPrime($other)) {
            return null;
        }
        switch (self::r(0, 3)) {
            case 0:
                return ['prompt' => 'Two prime numbers add up to ' . ($other + 2) . '. What is the product of the two primes?', 'answer' => 2 * $other, 'given' => ['relation' => 'sum', 'value' => $other + 2, 'ask' => 'product']];
            case 1:
                return ['prompt' => 'Two prime numbers add up to ' . ($other + 2) . '. What is the larger prime minus the smaller prime?', 'answer' => $other - 2, 'given' => ['relation' => 'sum', 'value' => $other + 2, 'ask' => 'difference']];
            case 2:
                return ['prompt' => 'One prime number is ' . ($other - 2) . ' more than another prime number. What is the sum of the two primes?', 'answer' => $other + 2, 'given' => ['relation' => 'difference', 'value' => $other - 2, 'ask' => 'sum']];
            default:
                return ['prompt' => 'One prime number is ' . ($other - 2) . ' more than another prime number. What is the product of the two primes?', 'answer' => 2 * $other, 'given' => ['relation' => 'difference', 'value' => $other - 2, 'ask' => 'product']];
        }
    }

    // --------------------------------------------------------------- Level 11

    public static function t_two_remainders(): ?array {
        [$m, $n] = self::pick([[3, 4], [3, 5], [4, 5], [3, 7], [4, 7], [5, 6], [5, 7], [3, 8], [5, 8], [4, 9], [5, 9], [7, 8], [6, 7], [7, 9], [3, 10], [7, 10]]);
        $a = self::r(1, $m - 1);
        $b = self::r(1, $n - 1);
        if ($a === $b) {
            return null;
        }
        $bound = self::r(0, 3) === 0 ? 0 : 10 * self::r(2, 15);
        for ($number = $bound + 1; $number % $m !== $a || $number % $n !== $b; $number++);
        if ($number <= $n) {
            return null;
        }
        $given = ['m' => $m, 'a' => $a, 'n' => $n, 'b' => $b, 'bound' => $bound];
        if ($bound === 0) {
            return [
                'prompt' => "A whole number leaves a remainder of $a when it is divided by $m, and a remainder of $b when it is divided by $n. What is the smallest number that it could be?",
                'answer' => $number,
                'given' => $given,
            ];
        }
        if (self::r(0, 1) === 0) {
            return [
                'prompt' => "A whole number leaves a remainder of $a when it is divided by $m, and a remainder of $b when it is divided by $n. The number is greater than $bound. What is the smallest number that it could be?",
                'answer' => $number,
                'given' => $given,
            ];
        }
        [$who] = self::names(1);
        $thing = self::pick(['marbles', 'beads', 'buttons', 'shells', 'coins']);
        return [
            'prompt' => "$who has more than $bound $thing. Put in groups of $m, " . ($a === 1 ? '1 is' : "$a are") . " left over. Put in groups of $n, " . ($b === 1 ? '1 is' : "$b are") . " left over. What is the smallest number of $thing that $who could have?",
            'answer' => $number,
            'given' => $given,
        ];
    }

    public static function t_sequence_from_two_terms(): ?array {
        $step = self::r(2, 9);
        $first = self::r(1, 20);
        $i = self::r(3, 7);
        $j = $i + self::r(3, 6);
        $term = static fn(int $k): int => $first + ($k - 1) * $step;
        $start = 'In a list of numbers, each number is the same amount more than the number before it. The ' . self::ordinal($i) . ' number is ' . $term($i) . ' and the ' . self::ordinal($j) . ' number is ' . $term($j) . '.';
        $given = ['i' => $i, 'x' => $term($i), 'j' => $j, 'y' => $term($j)];
        if (self::r(0, 2) === 0) {
            return ['prompt' => "$start What is the first number in the list?", 'answer' => $first, 'given' => $given + ['ask' => 1]];
        }
        $k = $j + self::r(5, 30);
        return ['prompt' => "$start What is the " . self::ordinal($k) . ' number in the list?', 'answer' => $term($k), 'given' => $given + ['ask' => $k]];
    }

    public static function t_workers_and_days(): ?array {
        [$workers, $things, $verb] = self::pick([['workers', 'toys', 'make'], ['bakers', 'cakes', 'bake'], ['painters', 'fences', 'paint'], ['machines', 'crates', 'fill'], ['carpenters', 'chairs', 'build'], ['potters', 'bowls', 'make']]);
        $halves = self::r(1, 10);                                   // what one worker does in a day, in halves
        [$w1, $d1, $w2, $d2] = [self::r(2, 6), self::r(2, 6), self::r(2, 9), self::r(2, 9)];
        if ($w1 === $w2 || $d1 === $d2 || ($w1 * $d1 * $halves) % 2 !== 0 || ($w2 * $d2 * $halves) % 2 !== 0) {
            return null;
        }
        [$t1, $t2] = [intdiv($w1 * $d1 * $halves, 2), intdiv($w2 * $d2 * $halves, 2)];
        if ($w2 * $d2 === $w1 * $d1 || $t1 < 4) {
            return null;
        }
        $start = "$w1 $workers $verb $t1 $things in $d1 days. All the $workers work at the same steady rate.";
        $given = ['w1' => $w1, 't1' => $t1, 'd1' => $d1, 'w2' => $w2];
        if (self::r(0, 1) === 0) {
            return ['prompt' => "$start How many $things do $w2 $workers $verb in $d2 days?", 'answer' => $t2, 'given' => $given + ['d2' => $d2, 'ask' => 'things']];
        }
        return ['prompt' => "$start How many days do $w2 $workers take to $verb $t2 $things?", 'answer' => $d2, 'given' => $given + ['t2' => $t2, 'ask' => 'days']];
    }

    public static function t_venn_with_neither(): ?array {
        [$group, $doA, $doB, $doNeither] = self::pick([
            ['students in a class', 'play soccer', 'play chess', 'play neither'],
            ['children at a camp', 'can swim', 'can ride a bicycle', 'can do neither'],
            ['members of a club', 'play the piano', 'play the violin', 'play neither'],
            ['students in a grade', 'have a cat', 'have a dog', 'have neither'],
            ['children on a bus', 'like apples', 'like pears', 'like neither'],
            ['students in a school band', 'speak Spanish', 'speak French', 'speak neither'],
        ]);
        [$onlyA, $onlyB, $both, $neither] = [self::r(3, 14), self::r(3, 14), self::r(2, 10), self::r(2, 9)];
        if ($onlyA === $onlyB) {
            return null;
        }
        $total = $onlyA + $onlyB + $both + $neither;
        [$a, $b] = [$onlyA + $both, $onlyB + $both];
        $start = "There are $total $group. Of them, $a $doA, $b $doB, and $neither $doNeither.";
        $given = ['total' => $total, 'a' => $a, 'b' => $b, 'neither' => $neither];
        $ask = self::r(0, 2);
        if ($ask === 0) {
            return ['prompt' => "$start How many of them $doA or $doB, but not both?", 'answer' => $onlyA + $onlyB, 'given' => $given + ['ask' => 'one']];
        }
        $notB = ['play chess' => 'do not play chess', 'can ride a bicycle' => 'cannot ride a bicycle', 'play the violin' => 'do not play the violin', 'have a dog' => 'do not have a dog', 'like pears' => 'do not like pears', 'speak French' => 'do not speak French'][$doB];
        $notA = ['play soccer' => 'do not play soccer', 'can swim' => 'cannot swim', 'play the piano' => 'do not play the piano', 'have a cat' => 'do not have a cat', 'like apples' => 'do not like apples', 'speak Spanish' => 'do not speak Spanish'][$doA];
        if ($ask === 1) {
            return ['prompt' => "$start How many of them $doA but $notB?", 'answer' => $onlyA, 'given' => $given + ['ask' => 'onlyA']];
        }
        return ['prompt' => "$start How many of them $doB but $notA?", 'answer' => $onlyB, 'given' => $given + ['ask' => 'onlyB']];
    }

    public static function t_back_to_the_price(): ?array {
        $percent = self::pick([10, 20, 25, 30, 40, 50, 60, 75]);
        $full = self::pick([4, 5, 10, 20]) * self::r(2, 24);
        if (($full * (100 - $percent)) % 100 !== 0 || $full < 20 || $full > 400) {
            return null;
        }
        $sale = intdiv($full * (100 - $percent), 100);
        $thing = self::pick(['coat', 'bicycle', 'tent', 'pair of skates', 'guitar', 'backpack', 'telescope', 'pair of boots']);
        $start = "In a sale, the price of a $thing is reduced by $percent%, and it now costs " . self::money(100 * $sale) . '.';
        $given = ['percent' => $percent, 'sale' => $sale];
        $ask = self::r(0, 2);
        if ($ask === 0) {
            return ['prompt' => "$start What was the price before the sale, in dollars?", 'answer' => $full, 'given' => $given + ['ask' => 'full']];
        }
        if ($ask === 1) {
            return ['prompt' => "$start How many dollars were taken off the price?", 'answer' => $full - $sale, 'given' => $given + ['ask' => 'saving']];
        }
        $other = self::pick([10, 20, 25, 30, 40, 50, 60, 75]);
        if ($other === $percent || ($full * (100 - $other)) % 100 !== 0) {
            return null;
        }
        return [
            'prompt' => "$start What would it cost, in dollars, if the price before the sale were reduced by $other% instead?",
            'answer' => intdiv($full * (100 - $other), 100),
            'given' => $given + ['ask' => 'other', 'other' => $other],
        ];
    }

    public static function t_terms_then_sum(): ?array {
        $step = self::r(2, 9);
        $first = self::r(2, 20);
        $n = self::r(9, 24);
        $last = $first + ($n - 1) * $step;
        return [
            'prompt' => "In the list $first, " . ($first + $step) . ', ' . ($first + 2 * $step) . ", …, $last, each number is $step more than the number before it. What is the sum of all the numbers in the list?",
            'answer' => intdiv($n * ($first + $last), 2),
            'given' => ['first' => $first, 'step' => $step, 'last' => $last],
        ];
    }

    // --------------------------------------------------------------- Level 12

    public static function t_all_the_rectangles(): ?array {
        $area = self::r(24, 240);
        $perimeters = [];
        for ($w = 1; $w * $w <= $area; $w++) {
            if ($area % $w === 0) {
                $perimeters[] = 2 * ($w + intdiv($area, $w));
            }
        }
        if (count($perimeters) < 4) {
            return null;
        }
        [$who] = self::names(1);
        $start = "$who draws every different rectangle that has an area of $area square centimeters and sides that are whole numbers of centimeters. (A square is a rectangle, and a 2 by 3 rectangle is the same as a 3 by 2 rectangle.)";
        $ask = self::r(0, 2);
        if ($ask === 0) {
            return ['prompt' => "$start How many centimeters longer is the largest perimeter of these rectangles than the smallest?", 'answer' => max($perimeters) - min($perimeters), 'given' => ['area' => $area, 'ask' => 'range']];
        }
        if ($ask === 1) {
            return ['prompt' => "$start What is the smallest perimeter of these rectangles, in centimeters?", 'answer' => min($perimeters), 'given' => ['area' => $area, 'ask' => 'smallest']];
        }
        // A bound between the second smallest and the second largest perimeter, so that the count takes the whole list.
        sort($perimeters);
        $bound = 2 * intdiv($perimeters[1] + $perimeters[count($perimeters) - 2], 4);
        $over = count(array_filter($perimeters, static fn(int $p): bool => $p > $bound));
        return ['prompt' => "$start How many of these rectangles have a perimeter of more than $bound centimeters?", 'answer' => $over, 'given' => ['area' => $area, 'ask' => 'over', 'bound' => $bound]];
    }

    public static function t_handshakes_backwards(): ?array {
        $people = self::r(5, 16);
        $more = self::r(2, 4);
        $before = intdiv($people * ($people - 1), 2);
        $after = intdiv(($people + $more) * ($people + $more - 1), 2);
        $given = ['before' => $before, 'more' => $more];
        $moreWord = [2 => 'two', 3 => 'three', 4 => 'four'][$more];
        switch (self::r(0, 2)) {
            case 0:
                return [
                    'prompt' => "At a party, everyone shook hands once with everyone else, and there were $before handshakes. Then $moreWord more people arrived. Each of them shook hands once with everyone at the party, and with each of the other people who had just arrived. How many more handshakes were there?",
                    'answer' => $after - $before,
                    'given' => $given + ['ask' => 'more'],
                ];
            case 1:
                return [
                    'prompt' => "In a chess club, every member played one game against every other member, and $before games were played. Then $moreWord new members joined. If every member of the bigger club plays one game against every other member, how many games are played?",
                    'answer' => $after,
                    'given' => $given + ['ask' => 'total'],
                ];
            default:
                return [
                    'prompt' => "In a soccer league, every team played every other team once, and there were $before games. Next year the league will have $moreWord more teams, and again every team will play every other team once. How many more games will there be next year than there were this year?",
                    'answer' => $after - $before,
                    'given' => $given + ['ask' => 'more'],
                ];
        }
    }

    public static function t_minus_reversed(): ?array {
        $tens = self::r(1, 9);
        $units = self::r(1, 9);
        if ($tens === $units) {
            return null;
        }
        $number = 10 * $tens + $units;
        $reversed = 10 * $units + $tens;
        $how = $number > $reversed ? ($number - $reversed) . ' less than' : ($reversed - $number) . ' more than';
        return [
            'prompt' => 'The two digits of a two-digit number add up to ' . ($tens + $units) . ". When the two digits are written in the opposite order, the new two-digit number is $how the original number. What is the original number?",
            'answer' => $number,
            'given' => ['sum' => $tens + $units, 'change' => $reversed - $number],
        ];
    }

    public static function t_arrival_time(): ?array {
        $speed = self::pick([30, 36, 40, 45, 48, 50, 54, 60]);
        $drive = 4 * self::r(20, 75);                                // minutes on the road
        if (($speed * $drive) % 60 !== 0 || $drive % 60 === 0) {
            return null;
        }
        $miles = intdiv($speed * $drive, 60);
        $stop = self::pick([10, 15, 20, 25, 35, 40, 45, 50]);
        $leave = 60 * self::r(7, 11) + 5 * self::r(0, 11);          // minutes after midnight
        $arrive = $leave + $drive + $stop - 720;                     // minutes after noon
        if ($arrive < 5 || $arrive > 330 || $arrive % 60 === 0) {
            return null;
        }
        $clock = intdiv($leave, 60) . ':' . str_pad((string)($leave % 60), 2, '0', STR_PAD_LEFT) . ' a.m.';
        [$what, $where] = self::pick([['A bus', 'a city'], ['A truck', 'a port'], ['A coach', 'a stadium'], ['A van', 'a campground'], ['A family\'s car', 'a beach']]);
        return [
            'prompt' => "$what leaves at $clock for $where " . self::count($miles, 'mile') . " away. While it is moving it travels at a steady $speed miles per hour, and on the way it makes one stop of $stop minutes. How many minutes after noon does it arrive?",
            'answer' => $arrive,
            'given' => ['miles' => $miles, 'speed' => $speed, 'stop' => $stop],
        ];
    }

    public static function t_five_numbers(): ?array {
        $mean = self::r(8, 30);
        $median = self::r(4, 30);
        $largest = 5 * $mean - (1 + 2 + $median + $median + 1);
        if ($median === $mean || $largest < $median + 4 || $median > $mean + 6) {
            return null;
        }
        return [
            'prompt' => "Five different whole numbers, all greater than 0, have a mean of $mean and a median of $median. What is the largest that any one of the five numbers could be?",
            'answer' => $largest,
            'given' => ['mean' => $mean, 'median' => $median],
        ];
    }

    public static function t_gcf_and_lcm(): ?array {
        $gcf = self::r(2, 15);
        [$x, $y] = [self::r(2, 9), self::r(2, 9)];
        if ($x === $y || self::gcd($x, $y) !== 1) {
            return null;
        }
        $lcm = $gcf * $x * $y;
        if ($lcm > 900) {
            return null;
        }
        [$known, $other] = [$gcf * $x, $gcf * $y];
        return [
            'prompt' => "The greatest common factor of two numbers is $gcf and their least common multiple is $lcm. One of the numbers is $known. What is the other number?",
            'answer' => $other,
            'given' => ['gcf' => $gcf, 'lcm' => $lcm, 'known' => $known],
        ];
    }
}
