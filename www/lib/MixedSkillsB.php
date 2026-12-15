<?php
declare(strict_types=1);

/**
 * Multi-skill problems (MixedSkillsPuzzles), levels 5 to 8: the last three
 * Easy levels and the first Medium one. Level 5 puts a ratio, a pattern or a
 * remainder in front of a second step (an area, a mean, a percent); level 6
 * works backwards, counts with a divisibility rule and prices an L-shaped
 * room; level 7 is weighted means, the sum of the odd numbers, missing digits
 * and bells that ring together; level 8, the step up, has the average speed
 * of a round trip, a percent up and then down, two painters and the pens of a
 * given area.
 */
final class MixedSkillsB {
    use MixedSkillsCore;

    /** name => ['level' =>, 'skills' => [keys of MixedSkillsPuzzles::SKILL_NAMES], 'about' => what the two steps are] */
    public const TYPES = [
        'sides_in_ratio' => ['level' => 5, 'skills' => ['area', 'ratios'], 'about' => 'From the ratio of the sides and the perimeter of a rectangle to its sides, then its area.'],
        'mean_of_sequence' => ['level' => 5, 'skills' => ['averages', 'sequences'], 'about' => 'Find the last number of a pattern that goes up by the same step, then the mean (the middle of the first and the last).'],
        'same_remainder' => ['level' => 5, 'skills' => ['remainders', 'factors'], 'about' => 'The same remainder for two divisors: a common multiple plus the remainder, the first one past a given number.'],
        'walking_toward' => ['level' => 5, 'skills' => ['distance', 'equations'], 'about' => 'Two people walk toward each other: when they meet (the speeds add), then how far one has walked.'],
        'ratio_to_percent' => ['level' => 5, 'skills' => ['ratios', 'percents'], 'about' => 'A ratio turned into a percent of the whole, or a percent turned into a ratio to find the other group.'],
        'digit_sum_count' => ['level' => 5, 'skills' => ['counting', 'cryptarithms'], 'about' => 'Count the numbers whose digits have a given sum, difference or product by listing them in order.'],

        'half_and_more' => ['level' => 6, 'skills' => ['fractions', 'equations'], 'about' => 'Half and a few more are given away, twice: work backwards from what is left.'],
        'two_primes' => ['level' => 6, 'skills' => ['primes', 'factors'], 'about' => 'Two primes with an odd sum (one must be 2) or a given product (factor it), then their product or sum.'],
        'l_shape' => ['level' => 6, 'skills' => ['area', 'rates'], 'about' => 'The area or the perimeter of an L-shaped room (a rectangle with a corner cut out), then the cost at a price per meter.'],
        'speeds_in_ratio' => ['level' => 6, 'skills' => ['ratios', 'distance'], 'about' => 'Speeds in a ratio: the other rider\'s distance in the same time, or how far apart they are after some hours.'],
        'numbers_from_digits' => ['level' => 6, 'skills' => ['counting', 'divisibility'], 'about' => 'Count the three-digit numbers made from given digits that are even, odd or multiples of 5: choose the last digit first.'],
        'replaced_number' => ['level' => 6, 'skills' => ['averages', 'equations'], 'about' => 'One number of a list is replaced and the mean changes: the change in the total gives the new (or the old) number.'],

        'class_average' => ['level' => 7, 'skills' => ['averages', 'ratios'], 'about' => 'The mean of two groups of different sizes put together, or one group\'s mean from the mean of the whole class.'],
        'sum_of_odds' => ['level' => 7, 'skills' => ['sequences', 'shortcuts'], 'about' => 'How many odd numbers there are, then their sum as a square (1 + 3 + 5 + ... = n × n), or the other way round.'],
        'missing_digit' => ['level' => 7, 'skills' => ['divisibility', 'cryptarithms'], 'about' => 'The digit that makes a number divisible by 9, by 3, by 6, or by both 3 and 4: one rule, or two rules at once.'],
        'venn_percent' => ['level' => 7, 'skills' => ['venn', 'percents'], 'about' => 'Percents of a class turned into numbers of students, then a Venn diagram for neither or exactly one.'],
        'consecutive_product' => ['level' => 7, 'skills' => ['equations', 'shortcuts'], 'about' => 'Consecutive numbers from their sum (the middle is the mean), then the product of the smallest and the largest.'],
        'bells_together' => ['level' => 7, 'skills' => ['factors', 'conversion'], 'about' => 'The least common multiple of two periods, then how many times it fits into a stretch given in a larger unit.'],

        'square_tiles' => ['level' => 8, 'skills' => ['factors', 'area'], 'about' => 'The largest square tile for a floor (greatest common factor) or the smallest square made of tiles (least common multiple), then how many tiles.'],
        'up_then_down' => ['level' => 8, 'skills' => ['percents', 'decimals'], 'about' => 'A price goes up by a percent, then the new price goes down by a percent: the price in cents, or the change.'],
        'there_and_back' => ['level' => 8, 'skills' => ['distance', 'averages'], 'about' => 'Out at one speed and back at another: the time of each part, then total distance over total time.'],
        'repeating_pattern' => ['level' => 8, 'skills' => ['remainders', 'counting'], 'about' => 'A pattern repeats: divide to find the whole repeats and the beads left over, then count one color in both.'],
        'painters' => ['level' => 8, 'skills' => ['work', 'fractions'], 'about' => 'Two workers\' rates added as fractions of the job per hour, then the time in minutes (after one has worked alone for an hour, in the harder kind).'],
        'smallest_fence' => ['level' => 8, 'skills' => ['area', 'factors', 'counting'], 'about' => 'Every rectangle of a given area from its factor pairs, then the smallest perimeter, the spread of perimeters, or how many there are.'],
    ];

    /* ---------------------------------------------------------------- level 5 */

    public static function t_sides_in_ratio(): ?array {
        [$a, $b] = self::pick([[2, 1], [3, 1], [3, 2], [4, 1], [4, 3], [5, 2], [5, 3], [5, 4], [7, 3], [5, 1], [7, 2], [7, 4]]);
        $k = self::r(2, 9);
        [$thing, $unit, $square] = self::pick([['garden', 'm', 'square meters'], ['poster', 'cm', 'square centimeters'], ['field', 'm', 'square meters'], ['tabletop', 'cm', 'square centimeters'], ['rug', 'feet', 'square feet']]);
        $perimeter = 2 * $k * ($a + $b);
        return [
            'prompt' => "The length and the width of a rectangular $thing are in the ratio $a : $b, and its perimeter is $perimeter $unit. What is its area, in $square?",
            'answer' => $a * $b * $k * $k,
            'given' => ['long' => $a, 'short' => $b, 'perimeter' => $perimeter],
        ];
    }

    public static function t_mean_of_sequence(): ?array {
        [$first, $step, $count] = [self::r(2, 20), self::r(2, 9), self::r(5, 12)];
        if ((($count - 1) * $step) % 2 !== 0) {
            return null;
        }
        $answer = $first + intdiv(($count - 1) * $step, 2);
        $given = ['first' => $first, 'step' => $step, 'count' => $count];
        if (self::r(1, 2) === 1) {
            return [
                'prompt' => "A pattern starts $first, " . ($first + $step) . ', ' . ($first + 2 * $step) . ", ... and keeps going up by $step. What is the mean of its first $count numbers?",
                'answer' => $answer,
                'given' => $given + ['form' => 'pattern'],
            ];
        }
        [$name] = self::names(1);
        if ($step > 5) {
            return null;
        }
        [$did, $things, $period] = self::pick([['read', 'pages', 'day'], ['did', 'push-ups', 'day'], ['picked', 'apples', 'day'], ['sold', 'tickets', 'day'], ['swam', 'laps', 'day'], ['folded', 'paper cranes', 'day']]);
        return [
            'prompt' => "$name $did $first $things on the first $period, and on each $period after that $step more than on the $period before. What is the mean number of $things a $period over the first $count {$period}s?",
            'answer' => $answer,
            'given' => $given + ['form' => 'story'],
        ];
    }

    public static function t_same_remainder(): ?array {
        [$a, $b] = self::pick([[4, 6], [6, 8], [6, 9], [4, 10], [8, 12], [6, 10], [9, 12], [10, 15], [3, 5], [4, 5], [5, 6], [4, 7], [3, 8], [6, 15], [8, 10]]);
        $left = self::r(1, $a - 1);
        $more = self::pick([20, 30, 40, 50, 60, 80, 100]);
        $lcm = self::lcm($a, $b);
        $answer = (intdiv($more - $left, $lcm) + 1) * $lcm + $left;
        [$name] = self::names(1);
        [$things, $groups] = self::pick([['marbles', 'bags'], ['stickers', 'piles'], ['cards', 'piles'], ['beads', 'bags'], ['shells', 'boxes'], ['coins', 'stacks']]);
        return [
            'prompt' => "When $name puts some $things into $groups of $a, there " . ($left === 1 ? 'is 1' : "are $left") . " left over. With $groups of $b there " . ($left === 1 ? 'is' : 'are') . " also $left left over. $name has more than $more $things. What is the smallest number of $things $name could have?",
            'answer' => $answer,
            'given' => ['a' => $a, 'b' => $b, 'left' => $left, 'more' => $more],
        ];
    }

    public static function t_walking_toward(): ?array {
        [$u, $v] = [10 * self::r(4, 9), 10 * self::r(4, 9)];
        if ($u === $v) {
            return null;
        }
        $minutes = self::r(4, 15);
        $apart = ($u + $v) * $minutes;
        [$a, $b] = self::names(2);
        $story = "$a and $b live " . self::n($apart) . " meters apart on a straight road. They leave home at the same time and walk toward each other, $a at $u meters per minute and $b at $v meters per minute.";
        $given = ['apart' => $apart, 'a' => $u, 'b' => $v];
        if (self::r(1, 3) <= 2) {
            return ['prompt' => "$story How many meters has $a walked when they meet?", 'answer' => $u * $minutes, 'given' => $given + ['ask' => 'a']];
        }
        [$fast, $slow] = $u > $v ? [$a, $b] : [$b, $a];
        return ['prompt' => "$story When they meet, how many more meters has $fast walked than $slow?", 'answer' => abs($u - $v) * $minutes, 'given' => $given + ['ask' => 'more']];
    }

    public static function t_ratio_to_percent(): ?array {
        [$one, $two, $where] = self::pick([['boys', 'girls', 'In a club'], ['red marbles', 'blue marbles', 'In a bag'], ['cats', 'dogs', 'At an animal shelter'], ['adults', 'children', 'On a bus'], ['apple trees', 'pear trees', 'In an orchard'], ['fiction books', 'science books', 'On a shelf']]);
        $whole = ['boys' => 'members', 'red marbles' => 'marbles', 'cats' => 'animals', 'adults' => 'people', 'apple trees' => 'trees', 'fiction books' => 'books'][$one];
        if (self::r(1, 2) === 1) {
            $total = self::pick([4, 5, 10, 20, 25, 50]);
            $a = self::r(1, $total - 1);
            $b = $total - $a;
            if (self::gcd($a, $b) !== 1 || $a === $b) {
                return null;
            }
            $second = self::r(1, 2) === 1;
            return [
                'prompt' => "$where there are only $one and $two, and the ratio of $one to $two is $a : $b. What percent of the $whole are " . ($second ? $two : $one) . '?',
                'answer' => intdiv(100 * ($second ? $b : $a), $total),
                'given' => ['form' => 'percent', 'a' => $a, 'b' => $b, 'second' => $second],
            ];
        }
        // A percent that is a simple ratio: p% are the first kind, and so many are the second kind.
        $percent = self::pick([20, 25, 30, 40, 60, 70, 75, 80]);
        $g = self::gcd($percent, 100 - $percent);
        $k = self::r(2, 9);
        $others = intdiv(100 - $percent, $g) * $k;
        return [
            'prompt' => "$where there are only $one and $two, and $percent% of the $whole are $one. There are $others $two. How many $one are there?",
            'answer' => intdiv($percent, $g) * $k,
            'given' => ['form' => 'count', 'percent' => $percent, 'others' => $others],
        ];
    }

    public static function t_digit_sum_count(): ?array {
        switch (self::r(1, 4)) {
            case 1:
                $s = self::r(3, 16);
                return [
                    'prompt' => "How many two-digit numbers have digits that add up to $s?",
                    'answer' => $s <= 9 ? $s : 19 - $s,
                    'given' => ['form' => 'sum', 'target' => $s, 'from' => 10, 'to' => 99],
                ];
            case 2:
                $d = self::r(1, 8);
                return [
                    'prompt' => "In how many two-digit numbers is the difference between the two digits exactly $d?",
                    'answer' => 19 - 2 * $d,
                    'given' => ['form' => 'differ', 'target' => $d, 'from' => 10, 'to' => 99],
                ];
            case 3:
                [$product, $answer] = self::pick([[4, 3], [6, 4], [8, 4], [9, 3], [12, 4], [16, 3], [18, 4], [24, 4], [36, 3]]);
                return [
                    'prompt' => "In how many two-digit numbers do the two digits multiply to make $product?",
                    'answer' => $answer,
                    'given' => ['form' => 'product', 'target' => $product, 'from' => 10, 'to' => 99],
                ];
            default:
                $s = self::r(4, 12);
                // hundreds digit 1 or 2; the other two digits (0 to 9 each) make up the rest
                $ways = static fn(int $t): int => $t <= 9 ? $t + 1 : 19 - $t;
                return [
                    'prompt' => "How many three-digit numbers less than 300 have digits that add up to $s?",
                    'answer' => $ways($s - 1) + $ways($s - 2),
                    'given' => ['form' => 'sum', 'target' => $s, 'from' => 100, 'to' => 299],
                ];
        }
    }

    /* ---------------------------------------------------------------- level 6 */

    public static function t_half_and_more(): ?array {
        [$left, $one, $two] = [self::r(2, 12), self::r(1, 5), self::r(1, 5)];
        if ($one === $two) {
            return null;
        }
        [$a, $b, $c] = self::names(3);
        $things = self::pick(['stickers', 'marbles', 'cards', 'shells', 'beads', 'stamps']);
        return [
            'prompt' => "$a had some $things. $a gave half of them and $one more to $b. Then $a gave half of the $things that were left and $two more to $c. Now $a has $left $things. How many $things did $a have at first?",
            'answer' => 2 * (2 * ($left + $two) + $one),
            'given' => ['left' => $left, 'one' => $one, 'two' => $two],
        ];
    }

    public static function t_two_primes(): ?array {
        if (self::r(1, 2) === 1) {
            $p = self::pick([3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47]);
            return [
                'prompt' => 'Two prime numbers add up to ' . ($p + 2) . '. What is their product?',
                'answer' => 2 * $p,
                'given' => ['form' => 'sum', 'sum' => $p + 2],
            ];
        }
        [$p, $q] = [self::pick([3, 5, 7, 11]), self::pick([5, 7, 11, 13, 17, 19, 23])];
        if ($p >= $q || $p * $q < 33) {
            return null;
        }
        $sum = self::r(1, 2) === 1;
        return [
            'prompt' => 'The number ' . ($p * $q) . ' is the product of two prime numbers. What is the ' . ($sum ? 'sum of those two primes?' : 'difference between those two primes?'),
            'answer' => $sum ? $p + $q : $q - $p,
            'given' => ['form' => $sum ? 'product_sum' : 'product_difference', 'product' => $p * $q],
        ];
    }

    public static function t_l_shape(): ?array {
        [$long, $wide] = [self::r(8, 15), self::r(6, 12)];
        if ($long <= $wide) {
            return null;
        }
        [$cutLong, $cutWide] = [self::r(2, $long - 3), self::r(2, $wide - 3)];
        $price = self::r(2, 9);
        $room = "A room is a rectangle $long meters long and $wide meters wide, with a rectangular piece $cutLong meters long and $cutWide meters wide cut out of one corner, so that its floor is L-shaped.";
        $given = ['long' => $long, 'wide' => $wide, 'cut_long' => $cutLong, 'cut_wide' => $cutWide, 'price' => $price];
        if (self::r(1, 2) === 1) {
            return [
                'prompt' => "$room Carpet costs \$$price for each square meter. How many dollars does it cost to carpet the whole floor?",
                'answer' => ($long * $wide - $cutLong * $cutWide) * $price,
                'given' => $given + ['ask' => 'area'],
            ];
        }
        return [
            'prompt' => "$room A wooden strip is put along the bottom of every wall, all the way around the room, and it costs \$$price for each meter. How many dollars does the strip cost?",
            'answer' => 2 * ($long + $wide) * $price,
            'given' => $given + ['ask' => 'perimeter'],
        ];
    }

    public static function t_speeds_in_ratio(): ?array {
        [$a, $b] = self::pick([[3, 2], [4, 3], [5, 3], [5, 4], [5, 2], [7, 5], [7, 4], [8, 5], [6, 5], [7, 6], [9, 7], [7, 3]]);
        [$fast, $slow] = self::names(2);
        if (self::r(1, 2) === 1) {
            $k = self::r(2, 9);
            return [
                'prompt' => "$fast and $slow ride their bikes, each at a steady speed. The ratio of $fast's speed to $slow's speed is $a : $b. In the time that $fast rides " . $a * $k . " km, how many kilometers does $slow ride?",
                'answer' => $b * $k,
                'given' => ['form' => 'distance', 'a' => $a, 'b' => $b, 'far' => $a * $k],
            ];
        }
        $k = self::r(2, 4);
        $hours = self::r(2, 5);
        if ($a * $k > 32) {
            return null;
        }
        return [
            'prompt' => "$fast and $slow leave the same place at the same time and ride their bikes the same way along a road, each at a steady speed. The ratio of $fast's speed to $slow's speed is $a : $b, and $fast rides at " . $a * $k . " km per hour. How many kilometers apart are they after $hours hours?",
            'answer' => ($a - $b) * $k * $hours,
            'given' => ['form' => 'apart', 'a' => $a, 'b' => $b, 'speed' => $a * $k, 'hours' => $hours],
        ];
    }

    public static function t_numbers_from_digits(): ?array {
        $digits = array_slice(self::shuffled([1, 2, 3, 4, 5, 6, 7, 8, 9]), 0, self::r(4, 5));
        sort($digits);
        $kind = self::pick(['even', 'odd', 'even', 'odd', 'five']);
        $good = count(array_filter($digits, static fn(int $d): bool => $kind === 'five' ? $d === 5 : ($d % 2 === 0) === ($kind === 'even')));
        if ($good === 0 || $good === count($digits)) {
            return null;
        }
        $n = count($digits);
        $list = implode(', ', array_slice($digits, 0, -1)) . ' and ' . end($digits);
        $what = ['even' => 'even three-digit numbers', 'odd' => 'odd three-digit numbers', 'five' => 'three-digit multiples of 5'][$kind];
        return [
            'prompt' => "How many different $what can be made from the digits $list if no digit is used more than once in a number?",
            'answer' => $good * ($n - 1) * ($n - 2),
            'given' => ['digits' => $digits, 'kind' => $kind],
        ];
    }

    public static function t_replaced_number(): ?array {
        $count = self::pick([4, 5, 6, 8]);
        $mean = self::r(10, 30);
        $change = self::r(1, 5) * self::pick([1, -1]);
        $old = $mean + self::r(-8, 8);
        $new = $old + $count * $change;
        if ($new < 1 || $old < 1) {
            return null;
        }
        $after = $mean + $change;
        $given = ['count' => $count, 'mean' => $mean, 'after' => $after];
        if (self::r(1, 2) === 1) {
            return [
                'prompt' => "The mean of $count numbers is $mean. One of the numbers, $old, is taken out and a new number is put in its place. Now the mean is $after. What is the new number?",
                'answer' => $new,
                'given' => $given + ['ask' => 'new', 'known' => $old],
            ];
        }
        return [
            'prompt' => "The mean of $count numbers is $mean. One of the numbers is taken out and $new is put in its place. Now the mean is $after. What number was taken out?",
            'answer' => $old,
            'given' => $given + ['ask' => 'old', 'known' => $new],
        ];
    }

    /* ---------------------------------------------------------------- level 7 */

    public static function t_class_average(): ?array {
        [$p, $q] = self::pick([[1, 2], [2, 1], [1, 3], [3, 1], [2, 3], [3, 2], [1, 4], [4, 1], [3, 4], [4, 3], [2, 5], [5, 2], [3, 5], [5, 3]]);
        $k = self::r(1, 6);
        [$boys, $girls] = [$p * $k, $q * $k];
        if ($boys + $girls < 12 || $boys + $girls > 32) {
            return null;
        }
        $boysMean = self::r(60, 85);
        $girlsMean = $boysMean + ($p + $q) * self::r(1, 2) * self::pick([1, -1]);
        if ($girlsMean > 100) {
            return null;
        }
        $classMean = $boysMean + intdiv(($girlsMean - $boysMean) * $q, $p + $q);
        $given = ['boys' => $boys, 'girls' => $girls, 'boys_mean' => $boysMean];
        if (self::r(1, 2) === 1) {
            return [
                'prompt' => "On a test, the $boys boys in a class have a mean score of $boysMean and the $girls girls have a mean score of $girlsMean. What is the mean score of the whole class?",
                'answer' => $classMean,
                'given' => $given + ['ask' => 'class', 'known' => $girlsMean],
            ];
        }
        return [
            'prompt' => "A class has $boys boys and $girls girls. On a test, the mean score of the whole class is $classMean and the mean score of the boys is $boysMean. What is the mean score of the girls?",
            'answer' => $girlsMean,
            'given' => $given + ['ask' => 'girls', 'known' => $classMean],
        ];
    }

    public static function t_sum_of_odds(): ?array {
        switch (self::r(1, 3)) {
            case 1:
                $n = self::r(10, 30);
                return [
                    'prompt' => 'What is the value of 1 + 3 + 5 + ... + ' . (2 * $n - 1) . ', the sum of all the odd numbers from 1 to ' . (2 * $n - 1) . '?',
                    'answer' => $n * $n,
                    'given' => ['form' => 'sum', 'from' => 1, 'to' => 2 * $n - 1],
                ];
            case 2:
                $n = self::r(8, 25);
                [$name] = self::names(1);
                return [
                    'prompt' => "$name adds the odd numbers in order, 1 + 3 + 5 + ..., and stops when the total is exactly " . $n * $n . ". What is the last number $name added?",
                    'answer' => 2 * $n - 1,
                    'given' => ['form' => 'last', 'total' => $n * $n],
                ];
            default:
                $skipped = self::r(3, 10);                      // the odd numbers before the first one
                $n = $skipped + self::r(5, 15);
                if ($n > 25) {
                    return null;
                }
                [$from, $to] = [2 * $skipped + 1, 2 * $n - 1];
                return [
                    'prompt' => "What is the sum of all the odd numbers from $from to $to, including $from and $to?",
                    'answer' => $n * $n - $skipped * $skipped,
                    'given' => ['form' => 'sum', 'from' => $from, 'to' => $to],
                ];
        }
    }

    public static function t_missing_digit(): ?array {
        $by = self::pick([9, 9, 3, 6, 12, 12]);
        $length = self::pick([4, 4, 5]);
        $digits = [self::r(1, 9)];
        for ($i = 1; $i < $length; $i++) {
            $digits[] = self::r(0, 9);
        }
        $at = match ($by) {
            6 => $length - 1,
            12 => $length - 2,
            default => self::r(1, $length - 1),
        };
        $digits[$at] = 0;
        $others = array_sum($digits);
        $last = $digits[$length - 1];
        // By the rules, not by dividing: the digit sum for 3 and 9, the last digit for 2, the last two digits for 4.
        $fits = [];
        for ($d = 0; $d <= 9; $d++) {
            $ok = match ($by) {
                9 => ($others + $d) % 9 === 0,
                3 => ($others + $d) % 3 === 0,
                6 => $d % 2 === 0 && ($others + $d) % 3 === 0,
                12 => (10 * $d + $last) % 4 === 0 && ($others + $d) % 3 === 0,
            };
            if ($ok) {
                $fits[] = $d;
            }
        }
        if ($fits === [] || ($by === 9 && count($fits) !== 1)) {
            return null;
        }
        $pattern = '';
        foreach ($digits as $i => $digit) {
            $pattern .= $i === $at ? 'A' : (string)$digit;
        }
        $one = count($fits) === 1;
        $rule = $by === 12 ? 'both 3 and 4' : (string)$by;
        $word = $length === 4 ? 'four' : 'five';
        return [
            'prompt' => "In the $word-digit number $pattern, the letter A stands for a digit. The number is divisible by $rule. " . ($one ? 'What digit is A?' : 'What is the sum of all the digits that A could be?'),
            'answer' => array_sum($fits),
            'given' => ['pattern' => $pattern, 'by' => $by, 'ask' => $one ? 'digit' : 'sum'],
        ];
    }

    public static function t_venn_percent(): ?array {
        $class = self::pick([20, 25, 40, 50, 60, 80]);
        [$pOne, $pTwo] = [5 * self::r(5, 16), 5 * self::r(5, 16)];
        if (($class * $pOne) % 100 !== 0 || ($class * $pTwo) % 100 !== 0 || $pOne === $pTwo) {
            return null;
        }
        [$one, $two] = [intdiv($class * $pOne, 100), intdiv($class * $pTwo, 100)];
        [$low, $high] = [max(2, $one + $two - $class + 1), min($one, $two) - 1];
        if ($low > $high) {
            return null;
        }
        $both = self::r($low, $high);
        $neither = $class - $one - $two + $both;
        if ($neither < 1) {
            return null;
        }
        [$first, $second] = self::pick([['play soccer', 'play chess'], ['play the piano', 'sing in the choir'], ['swim', 'skate'], ['walk to school', 'bring a lunch'], ['read comics', 'collect stamps'], ['ride a bike', 'ride a skateboard']]);
        $story = "Of the $class students in a group, $pOne% $first and $pTwo% $second. Exactly $both students do both.";
        $given = ['class' => $class, 'one' => $pOne, 'two' => $pTwo, 'both' => $both];
        if (self::r(1, 3) <= 2) {
            return ['prompt' => "$story How many of the students do neither?", 'answer' => $neither, 'given' => $given + ['ask' => 'neither']];
        }
        return ['prompt' => "$story How many of the students do exactly one of the two?", 'answer' => $one + $two - 2 * $both, 'given' => $given + ['ask' => 'one']];
    }

    public static function t_consecutive_product(): ?array {
        switch (self::r(1, 3)) {
            case 1:
                $middle = self::r(8, 30);
                return [
                    'prompt' => 'Three consecutive whole numbers add up to ' . 3 * $middle . '. What is the product of the smallest and the largest of them?',
                    'answer' => $middle * $middle - 1,
                    'given' => ['count' => 3, 'step' => 1, 'sum' => 3 * $middle],
                ];
            case 2:
                $middle = self::r(4, 15) * 2 + self::r(0, 1);
                $kind = $middle % 2 === 0 ? 'even' : 'odd';
                return [
                    'prompt' => "Three consecutive $kind numbers add up to " . 3 * $middle . '. What is the product of the smallest and the largest of them?',
                    'answer' => $middle * $middle - 4,
                    'given' => ['count' => 3, 'step' => 2, 'sum' => 3 * $middle],
                ];
            default:
                $middle = self::r(8, 25);
                return [
                    'prompt' => 'Five consecutive whole numbers add up to ' . 5 * $middle . '. What is the product of the smallest and the largest of them?',
                    'answer' => $middle * $middle - 4,
                    'given' => ['count' => 5, 'step' => 1, 'sum' => 5 * $middle],
                ];
        }
    }

    public static function t_bells_together(): ?array {
        if (self::r(1, 2) === 1) {
            [$a, $b] = self::pick([[10, 15], [12, 18], [15, 20], [12, 20], [20, 30], [15, 25], [18, 30], [8, 12], [9, 12], [10, 12], [12, 15], [12, 16], [20, 25], [16, 24], [15, 18]]);
            $hours = self::r(2, 6);
            return [
                'prompt' => "One bell rings every $a minutes and another bell rings every $b minutes. They ring together at noon. After noon, up to and including $hours:00 p.m. the same day, how many more times do the two bells ring together?",
                'answer' => intdiv(60 * $hours, self::lcm($a, $b)),
                'given' => ['a' => $a, 'b' => $b, 'small' => 'minutes', 'big' => 'hours', 'span' => $hours],
            ];
        }
        [$a, $b] = self::pick([[4, 6], [6, 8], [6, 9], [8, 12], [6, 10], [9, 12], [10, 15], [4, 10], [12, 18], [8, 10], [12, 15], [10, 25], [12, 16]]);
        $minutes = self::r(2, 6);
        return [
            'prompt' => "A red light flashes every $a seconds and a green light flashes every $b seconds. They have just flashed together. Counting a flash at the very end of the time, how many more times do they flash together in the next $minutes minutes?",
            'answer' => intdiv(60 * $minutes, self::lcm($a, $b)),
            'given' => ['a' => $a, 'b' => $b, 'small' => 'seconds', 'big' => 'minutes', 'span' => $minutes],
        ];
    }

    /* ---------------------------------------------------------------- level 8 */

    public static function t_square_tiles(): ?array {
        if (self::r(1, 2) === 1) {
            [$p, $q, $side] = [self::r(3, 9), self::r(2, 8), self::pick([2, 3, 4, 5, 6, 8])];
            if ($p <= $q || self::gcd($p, $q) !== 1 || $p * $side > 60) {
                return null;
            }
            [$long, $wide] = [$p * $side, $q * $side];
            [$place, $unit, $units] = self::pick([['A hall floor', 'foot', 'feet'], ['A patio', 'foot', 'feet'], ['Part of a wall', 'inch', 'inches'], ['A tabletop', 'inch', 'inches']]);
            return [
                'prompt' => "$place is a rectangle $long $units by $wide $units. It is to be covered exactly with square tiles that are all the same size, with no cutting, and the side of a tile must be a whole number of $units. If the tiles are as large as possible, how many tiles are needed?",
                'answer' => $p * $q,
                'given' => ['form' => 'largest', 'long' => $long, 'wide' => $wide],
            ];
        }
        [$long, $wide] = self::pick([[6, 4], [8, 6], [9, 6], [12, 8], [15, 10], [12, 9], [10, 6], [18, 12], [12, 10], [10, 4], [20, 15], [10, 8], [14, 6], [15, 6], [15, 12], [20, 12]]);
        $lcm = self::lcm($long, $wide);
        return [
            'prompt' => "Rectangular tiles are each $long cm long and $wide cm wide. Tiles are laid side by side, all facing the same way, with no gaps and no cutting, to make a square. What is the smallest number of tiles that can make a square?",
            'answer' => intdiv($lcm, $long) * intdiv($lcm, $wide),
            'given' => ['form' => 'smallest', 'long' => $long, 'wide' => $wide],
        ];
    }

    public static function t_up_then_down(): ?array {
        $dollars = 4 * self::r(2, 20);
        [$up, $down] = [self::pick([10, 20, 25, 50]), self::pick([10, 20, 25, 50])];
        $final = intdiv($dollars * (100 + $up) * (100 - $down), 100);         // in cents
        $thing = self::pick(['jacket', 'pair of skates', 'backpack', 'board game', 'lamp', 'scooter', 'watch']);
        $story = "A $thing costs \$$dollars. The price goes up by $up%, and then the new price goes down by $down%.";
        $given = ['dollars' => $dollars, 'up' => $up, 'down' => $down];
        if (self::r(1, 2) === 1) {
            return ['prompt' => "$story What is the price now, in cents?", 'answer' => $final, 'given' => $given + ['ask' => 'final']];
        }
        if ($final === 100 * $dollars) {
            return null;
        }
        return ['prompt' => "$story What is the difference between the first price and the last price, in cents?", 'answer' => abs($final - 100 * $dollars), 'given' => $given + ['ask' => 'difference']];
    }

    public static function t_there_and_back(): ?array {
        $bike = self::r(1, 2) === 1;
        $speeds = $bike ? [6, 8, 9, 10, 12, 15, 18, 20, 24, 30] : [20, 24, 30, 36, 40, 45, 48, 60, 80, 90];
        [$out, $back] = [self::pick($speeds), self::pick($speeds)];
        if ($out === $back || (2 * $out * $back) % ($out + $back) !== 0) {
            return null;
        }
        $far = self::lcm($out, $back) * self::pick([1, 1, 2]);
        if (intdiv($far, $out) + intdiv($far, $back) > 9) {
            return null;
        }
        [$name] = self::names(1);
        $place = self::pick(['the lake', 'the beach', 'a farm', 'the next town', 'a campsite']);
        $verb = $bike ? 'rides a bike' : 'drives';
        $verbBack = $bike ? 'rides' : 'drives';
        return [
            'prompt' => "$name $verb $far km to $place at $out km per hour, and then $verbBack home along the same road at $back km per hour. Average speed is the whole distance divided by the whole time. What is $name's average speed for the trip there and back, in km per hour?",
            'answer' => intdiv(2 * $out * $back, $out + $back),
            'given' => ['far' => $far, 'out' => $out, 'back' => $back],
        ];
    }

    public static function t_repeating_pattern(): ?array {
        $colors = array_slice(self::shuffled(['red', 'blue', 'green', 'yellow', 'white', 'purple']), 0, self::r(2, 3));
        $length = self::r(4, 7);
        $pattern = [];
        for ($i = 0; $i < $length; $i++) {
            $pattern[] = self::pick($colors);
        }
        $counts = array_count_values($pattern);
        if (count($counts) !== count($colors) || max($counts) > $length - 2) {
            return null;
        }
        $color = self::pick($colors);
        $beads = self::r(30, 120);
        $over = $beads % $length;
        if ($over === 0 || $counts[$color] === $length) {
            return null;
        }
        $inPart = count(array_keys(array_slice($pattern, 0, $over), $color, true));
        return [
            'prompt' => 'Beads are put on a string in this order: ' . implode(', ', $pattern) . ", and then the same $length colors again in the same order, over and over. How many of the first $beads beads are $color?",
            'answer' => intdiv($beads, $length) * $counts[$color] + $inPart,
            'given' => ['pattern' => $pattern, 'beads' => $beads, 'color' => $color],
        ];
    }

    public static function t_painters(): ?array {
        [$one, $two] = [self::r(1, 12), self::r(1, 12)];
        $alone = self::r(1, 2) === 1;                               // the first works alone for an hour first
        if ($one === $two || ($alone && $one < 2)) {
            return null;
        }
        $top = 60 * ($alone ? $one - 1 : $one) * $two;
        if ($top % ($one + $two) !== 0) {
            return null;
        }
        [$a, $b] = self::names(2);
        [$job, $it] = self::pick([['paint a fence', 'fence'], ['mow a field', 'field'], ['rake a yard', 'yard'], ['wash a bus', 'bus'], ['tile a floor', 'floor'], ['weed a garden', 'garden']]);
        $story = "Working alone, $a can $job in " . self::count($one, 'hour') . ", and $b can do the same job in " . self::count($two, 'hour') . '.';
        $given = ['one' => $one, 'two' => $two, 'alone' => $alone];
        if (!$alone) {
            return ['prompt' => "$story If they work together, each at the same steady speed as before, how many minutes does the job take?", 'answer' => intdiv($top, $one + $two), 'given' => $given];
        }
        return [
            'prompt' => "$story $a starts the job alone. After 1 hour $b joins in, and they finish the $it together, each working at the same steady speed as before. For how many minutes do the two of them work together?",
            'answer' => intdiv($top, $one + $two),
            'given' => $given,
        ];
    }

    public static function t_smallest_fence(): ?array {
        $area = self::pick([24, 30, 36, 40, 42, 48, 54, 56, 60, 64, 70, 72, 80, 84, 90, 96, 100, 108, 120, 144]);
        for ($side = 1; ($side + 1) * ($side + 1) <= $area; $side++);       // the largest whole number whose square is not over the area
        $pairs = 0;
        $near = 1;
        for ($w = 1; $w <= $side; $w++) {
            if ($area % $w === 0) {
                $pairs++;
                $near = $w;
            }
        }
        $smallest = 2 * ($near + intdiv($area, $near));
        [$who, $pen] = self::pick([['A farmer', 'pen'], ['A gardener', 'flower bed'], ['A school', 'play area'], ['A zoo', 'pen']]);
        $story = "$who wants a rectangular $pen with an area of exactly $area square meters. Each side must be a whole number of meters." . ($side * $side === $area ? ' A square counts as a rectangle.' : '');
        $given = ['area' => $area];
        switch (self::r(1, 3)) {
            case 1:
                return ['prompt' => "$story What is the smallest perimeter the $pen could have, in meters?", 'answer' => $smallest, 'given' => $given + ['ask' => 'smallest']];
            case 2:
                return ['prompt' => "$story How many meters longer is the largest perimeter the $pen could have than the smallest?", 'answer' => 2 * ($area + 1) - $smallest, 'given' => $given + ['ask' => 'spread']];
            default:
                return ['prompt' => "$story A $pen that is 2 meters by " . intdiv($area, 2) . ' meters is the same as one that is ' . intdiv($area, 2) . " meters by 2 meters. How many different {$pen}s are possible?", 'answer' => $pairs, 'given' => $given + ['ask' => 'count']];
        }
    }
}
