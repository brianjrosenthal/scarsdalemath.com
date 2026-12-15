<?php
declare(strict_types=1);

/**
 * Multi-skill problems of AMC 8–10 (AmcMixedPuzzles), levels 1 to 4: the
 * first four of the Easy levels, like questions 6 to 9 of an AMC 8, each
 * with two clear steps from two different topics. A rectangle stretched by
 * percents, the mean of two groups in a ratio, a fraction off and then a
 * tax, a speed in other units, angles in a ratio, primes by their digits
 * (1); a circle against a square, two dice and a property of numbers,
 * consecutive even or odd numbers from their mean, one machine and then
 * two, powers of 2 and 5 as a number, a rectangle from two facts (2); a
 * missing side and then an area, the average speed of two legs, three
 * timetables and a clock, a mixture brought to a percent, digits with
 * divisibility, an arithmetic sequence from two of its terms (3); a tank
 * filled in liters, two draws from a bag given by a ratio, areas on the
 * coordinate plane, how many whole numbers fit, days of the week by
 * remainders, shadows (4).
 */
final class AmcMixedA {
    use MixedSkillsCore;

    /** name => ['level' =>, 'skills' => [keys of AmcMixedPuzzles::SKILL_NAMES], 'about' => what the two steps are] */
    public const TYPES = [
        // Level 1
        'stretched_rectangle' => ['level' => 1, 'skills' => ['percents', 'area'], 'about' => 'A percent more of the length and a percent less of the width give the new sides; then the new area, or how far it is from the old one.'],
        'two_group_mean' => ['level' => 1, 'skills' => ['averages', 'ratios'], 'about' => 'A ratio gives the sizes of two groups; their means are then weighted by those sizes.'],
        'sale_then_tax' => ['level' => 1, 'skills' => ['fractions', 'percents'], 'about' => 'A fraction off gives the sale price; then a percent of that is the tax.'],
        'speed_units' => ['level' => 1, 'skills' => ['rates', 'distance'], 'about' => 'Change a speed per second into a distance per minute in the larger unit; then distance = speed × time, or time = distance ÷ speed.'],
        'angle_ratio' => ['level' => 1, 'skills' => ['angles', 'ratios'], 'about' => 'The angle sum of the polygon is shared in the ratio; then the largest angle, or the largest minus the smallest.'],
        'prime_digit_sum' => ['level' => 1, 'skills' => ['primes', 'divisibility'], 'about' => 'List the numbers with the digit sum, then keep the primes among them.'],
        // Level 2
        'square_and_circle' => ['level' => 2, 'skills' => ['circles', 'area'], 'about' => 'The side of the square gives the radius (or the radius the square); then one area is taken from the other.'],
        'dice_and_numbers' => ['level' => 2, 'skills' => ['probability', 'primes', 'factors'], 'about' => 'Count the rolls of two dice whose sum or product is prime, a multiple, a factor or a square; then divide by all the rolls.'],
        'consecutive_from_mean' => ['level' => 2, 'skills' => ['parity', 'averages'], 'about' => 'The mean (or the sum) of consecutive even or odd numbers is their middle; step out from it to the ends.'],
        'alone_then_both' => ['level' => 2, 'skills' => ['work', 'fractions'], 'about' => 'The fraction of the job one does alone, then the time both take for the fraction that is left.'],
        'powers_of_two_and_five' => ['level' => 2, 'skills' => ['exponents', 'computation'], 'about' => 'Pair the 2s with the 5s to make a power of 10; what is left over gives the digits.'],
        'rectangle_two_facts' => ['level' => 2, 'skills' => ['area', 'systems'], 'about' => 'The perimeter and a relation between length and width give both sides; then the area.'],
        // Level 3
        'missing_side_area' => ['level' => 3, 'skills' => ['triangles', 'area'], 'about' => 'The Pythagorean theorem gives a missing leg, height or half diagonal; then the area of the figure.'],
        'two_leg_trip' => ['level' => 3, 'skills' => ['distance', 'averages'], 'about' => 'The time of each leg from its distance and speed; then the whole distance over the whole time.'],
        'three_timetables' => ['level' => 3, 'skills' => ['factors', 'time'], 'about' => 'The LCM of three intervals is how often all three meet; then count the meetings in a stretch of the day, or find the first one after noon.'],
        'mixture_to_percent' => ['level' => 3, 'skills' => ['percents', 'ratios'], 'about' => 'The amount of juice at the start, then how much must be added for it to be the stated percent of the whole.'],
        'digits_and_divisibility' => ['level' => 3, 'skills' => ['counting', 'divisibility'], 'about' => 'A divisibility rule fixes the choices for the last digit; then the other digits are counted place by place.'],
        'sequence_from_two_terms' => ['level' => 3, 'skills' => ['sequences', 'equations'], 'about' => 'Two terms give the step and the first term; then the first term past a value, or the sum of the first terms.'],
        // Level 4
        'tank_and_liters' => ['level' => 4, 'skills' => ['solids', 'rates'], 'about' => 'The volume of water to a depth in cubic centimeters, changed into liters; then the time at a rate (or the other way round).'],
        'two_from_a_ratio' => ['level' => 4, 'skills' => ['probability', 'ratios'], 'about' => 'A ratio and a total give how many there are of each color; then the probability for two drawn without replacement.'],
        'lattice_figures' => ['level' => 4, 'skills' => ['coordinates', 'area'], 'about' => 'Read a base and a height (or two legs of a right triangle) from the coordinates; then the area or the perimeter.'],
        'how_many_fit' => ['level' => 4, 'skills' => ['inequalities', 'counting'], 'about' => 'Solve two inequalities for the smallest and the largest whole number that fit; then count from one to the other.'],
        'day_of_the_week' => ['level' => 4, 'skills' => ['remainders', 'time'], 'about' => 'Count the days (through the months, or from the hours); then the remainder by 7 moves the day of the week.'],
        'shadows' => ['level' => 4, 'skills' => ['similar', 'equations'], 'about' => 'Find the two similar triangles that a light and a shadow make; then solve the proportion for the unknown length.'],
    ];

    private const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    private const NUMBER_THE_DAYS = 'Number the days of the week Monday = 1, Tuesday = 2, and so on up to Sunday = 7.';

    /** month number => [name, days] (February is left out: no problem crosses it) */
    private const MONTHS = [3 => ['March', 31], 4 => ['April', 30], 5 => ['May', 31], 6 => ['June', 30], 7 => ['July', 31], 8 => ['August', 31],
        9 => ['September', 30], 10 => ['October', 31], 11 => ['November', 30], 12 => ['December', 31]];

    /** An exponent, raised: 12 -> "¹²". */
    private static function sup(int $e): string {
        return strtr((string)$e, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    /** A point with its letter: "A(−3, 2)". */
    private static function pt(string $letter, array $point): string {
        $show = static fn(int $v): string => $v < 0 ? '−' . abs($v) : (string)$v;
        return $letter . '(' . $show($point[0]) . ', ' . $show($point[1]) . ')';
    }

    private static function digitSum(int $number): int {
        return array_sum(str_split((string)$number));
    }

    // ---------------------------------------------------------------- Level 1

    public static function t_stretched_rectangle(): ?array {
        $length = 20 * self::r(2, 5);
        $width = 20 * self::r(1, 4);
        if ($length <= $width) {
            return null;
        }
        $up = self::pick([10, 20, 25, 30, 40, 50]);
        $down = self::pick([10, 20, 25, 30, 40, 50]);
        $lengthGrows = self::r(0, 1) === 1;
        $newLength = intdiv($length * ($lengthGrows ? 100 + $up : 100 - $down), 100);
        $newWidth = intdiv($width * ($lengthGrows ? 100 - $down : 100 + $up), 100);
        $change = abs($newLength * $newWidth - $length * $width);
        if ($change === 0) {
            return null;
        }
        $start = "A rectangle is $length cm long and $width cm wide. " . ($lengthGrows
            ? "Its length is increased by $up% and its width is decreased by $down%."
            : "Its length is decreased by $down% and its width is increased by $up%.");
        $given = ['length' => $length, 'width' => $width, 'length_percent' => $lengthGrows ? $up : -$down, 'width_percent' => $lengthGrows ? -$down : $up];
        if (self::r(0, 1) === 0) {
            return ['prompt' => "$start What is the area of the new rectangle, in square centimeters?", 'answer' => $newLength * $newWidth, 'given' => $given + ['ask' => 'area']];
        }
        return ['prompt' => "$start By how many square centimeters do the areas of the old rectangle and the new rectangle differ?", 'answer' => $change, 'given' => $given + ['ask' => 'change']];
    }

    public static function t_two_group_mean(): ?array {
        $a = self::r(1, 5);
        $b = self::r(1, 5);
        if ($a === $b || self::gcd($a, $b) !== 1) {
            return null;
        }
        $step = ($a + $b) * self::r(1, 3) * self::pick([1, -1]);
        switch (self::r(1, 3)) {
            case 1:
                $x = self::r(62, 92);
                $y = $x + $step;
                $prompt = "In a class, the ratio of the number of boys to the number of girls is $a : $b. On a test, the mean score of the boys was $x and the mean score of the girls was $y. What was the mean score of the whole class?";
                [$low, $high] = [50, 100];
                break;
            case 2:
                $x = self::r(142, 160);
                $y = $x + abs($step);                               // the older ones are the taller ones
                $prompt = "On a team, the ratio of the number of sixth graders to the number of seventh graders is $a : $b. The mean height of the sixth graders is $x cm and the mean height of the seventh graders is $y cm. What is the mean height of the whole team, in centimeters?";
                [$low, $high] = [125, 185];
                break;
            default:
                $x = self::r(130, 220);
                $y = $x + $step;
                $prompt = "A crate holds red apples and green apples, and the ratio of the number of red apples to the number of green apples is $a : $b. The mean weight of the red apples is $x grams and the mean weight of the green apples is $y grams. What is the mean weight of all the apples in the crate, in grams?";
                [$low, $high] = [100, 250];
        }
        if ($y < $low || $y > $high) {
            return null;
        }
        return ['prompt' => $prompt, 'answer' => intdiv($a * $x + $b * $y, $a + $b), 'given' => ['a' => $a, 'b' => $b, 'x' => $x, 'y' => $y]];
    }

    public static function t_sale_then_tax(): ?array {
        [$top, $bottom, $word] = self::pick([[1, 2, 'half'], [1, 3, 'one third'], [1, 4, 'one fourth'], [1, 5, 'one fifth'], [2, 5, 'two fifths'], [3, 4, 'three fourths'], [2, 3, 'two thirds']]);
        $price = $bottom * self::r(3, 30);
        if ($price < 20 || $price > 150) {
            return null;
        }
        $tax = self::pick([5, 6, 8, 10]);
        $item = self::pick(['jacket', 'backpack', 'skateboard', 'lamp', 'tent', 'pair of skates']);
        $sale = intdiv($price, $bottom) * ($bottom - $top);          // dollars
        $start = "The regular price of a $item is \$$price. It is on sale for $word off the regular price, and a sales tax of $tax% of the sale price is added.";
        $given = ['price' => $price, 'top' => $top, 'bottom' => $bottom, 'tax' => $tax];
        if (self::r(0, 2) > 0) {
            return ['prompt' => "$start How many cents does the $item cost in all, with the tax?", 'answer' => $sale * (100 + $tax), 'given' => $given + ['ask' => 'total']];
        }
        return ['prompt' => "$start How many cents of sales tax are added?", 'answer' => $sale * $tax, 'given' => $given + ['ask' => 'tax']];
    }

    public static function t_speed_units(): ?array {
        $thing = self::pick(['car', 'bus', 'truck', 'train']);
        if (self::r(0, 1) === 0) {
            $speed = self::pick([5, 10, 15, 20, 25, 30]);
            $minutes = self::pick([5, 10, 15, 20, 25, 30, 40, 45, 50, 75, 90]);
            [$small, $large, $perLarge] = ['meters', 'kilometer', 1000];
        } else {
            $speed = self::pick([22, 44, 66, 110]);
            $minutes = self::r(2, 40);
            [$small, $large, $perLarge] = ['feet', 'mile', 5280];
        }
        if ($speed * 60 * $minutes % $perLarge !== 0) {
            return null;
        }
        $distance = intdiv($speed * 60 * $minutes, $perLarge);
        $start = "A $thing travels at a steady $speed $small per second. There are " . self::n($perLarge) . " $small in a $large.";
        $given = ['speed' => $speed, 'per_large' => $perLarge];
        if (self::r(0, 1) === 0) {
            return ['prompt' => "$start How many {$large}s does the $thing travel in $minutes minutes?", 'answer' => $distance, 'given' => $given + ['ask' => 'distance', 'minutes' => $minutes]];
        }
        return ['prompt' => "$start How many minutes does the $thing take to travel " . self::count($distance, $large) . '?', 'answer' => $minutes, 'given' => $given + ['ask' => 'minutes', 'distance' => $distance]];
    }

    public static function t_angle_ratio(): ?array {
        [$shape, $total, $sides] = self::pick([['triangle', 180, 3], ['triangle', 180, 3], ['quadrilateral', 360, 4], ['quadrilateral', 360, 4], ['pentagon', 540, 5]]);
        $parts = array_slice(self::shuffled(range(1, 9)), 0, $sides);
        $sum = array_sum($parts);
        $common = array_reduce($parts, fn(int $g, int $part): int => self::gcd($g, $part), 0);
        if ($total % $sum !== 0 || $common !== 1 || max($parts) * intdiv($total, $sum) >= 180) {
            return null;
        }
        $unit = intdiv($total, $sum);
        $largest = self::r(0, 1) === 0;
        sort($parts);
        if ($largest && $parts === [1, 2, 3, 4]) {
            return null;                                            // a question of the Stage 3 bank
        }
        $parts = self::r(0, 2) === 0 ? self::shuffled($parts) : $parts;
        $start = "The angles of a $shape are in the ratio " . implode(' : ', $parts) . '.';
        $given = ['sides' => $sides, 'parts' => $parts];
        if ($largest) {
            return ['prompt' => "$start How many degrees is the largest angle of the $shape?", 'answer' => max($parts) * $unit, 'given' => $given + ['ask' => 'largest']];
        }
        return ['prompt' => "$start How many degrees larger is the largest angle of the $shape than the smallest?", 'answer' => (max($parts) - min($parts)) * $unit, 'given' => $given + ['ask' => 'difference']];
    }

    public static function t_prime_digit_sum(): ?array {
        [$from, $to, $what, $plural] = self::pick([
            [10, 99, 'two-digit prime number', 'two-digit prime numbers'],
            [10, 99, 'two-digit prime number', 'two-digit prime numbers'],
            [100, 199, 'prime number between 100 and 200', 'prime numbers between 100 and 200'],
            [200, 399, 'prime number between 200 and 400', 'prime numbers between 200 and 400'],
        ]);
        $sum = self::r(2, 20);
        $primes = [];
        for ($number = $from; $number <= $to; $number++) {
            if (self::digitSum($number) === $sum && self::isPrime($number)) {
                $primes[] = $number;
            }
        }
        if (count($primes) < 2) {
            return null;
        }
        $given = ['from' => $from, 'to' => $to, 'sum' => $sum];
        switch (self::r(1, 3)) {
            case 1:
                return ['prompt' => "What is the largest $what whose digits add up to $sum?", 'answer' => max($primes), 'given' => $given + ['ask' => 'largest']];
            case 2:
                return ['prompt' => "What is the smallest $what whose digits add up to $sum?", 'answer' => min($primes), 'given' => $given + ['ask' => 'smallest']];
            default:
                return ['prompt' => "How many $plural have digits that add up to $sum?", 'answer' => count($primes), 'given' => $given + ['ask' => 'count']];
        }
    }

    // ---------------------------------------------------------------- Level 2

    public static function t_square_and_circle(): ?array {
        $r = self::r(2, 10);
        $side = 2 * $r;
        $shape = self::pick(['circle_in_square', 'square_in_circle', 'two_circles', 'quarter', 'semicircle']);
        $ending = 'square centimeters, where a and k are whole numbers. What is a + k?';
        switch ($shape) {
            case 'circle_in_square':
                $prompt = "A circle is drawn inside a square of side $side cm so that it touches all four sides of the square. The area of the region inside the square but outside the circle is a − kπ $ending";
                [$a, $k] = [4 * $r * $r, $r * $r];
                break;
            case 'square_in_circle':
                $prompt = "A square is drawn inside a circle of radius $r cm so that all four corners of the square are on the circle. The area of the region inside the circle but outside the square is kπ − a $ending";
                [$a, $k] = [2 * $r * $r, $r * $r];
                break;
            case 'two_circles':
                $prompt = 'A rectangle is ' . 2 * $side . " cm long and $side cm wide. Two circles of radius $r cm are drawn inside it, side by side, so that they do not overlap. The area of the region inside the rectangle but outside both circles is a − kπ $ending";
                [$a, $k] = [8 * $r * $r, 2 * $r * $r];
                break;
            case 'quarter':
                $prompt = "ABCD is a square of side $side cm. A quarter circle with center A is drawn inside the square from B to D. The area of the region inside the square but outside the quarter circle is a − kπ $ending";
                [$a, $k] = [4 * $r * $r, $r * $r];
                break;
            default:
                if ($r % 2 !== 0) {
                    return null;
                }
                $prompt = "ABCD is a square of side $side cm. A semicircle with diameter AB is drawn inside the square. The area of the region inside the square but outside the semicircle is a − kπ $ending";
                [$a, $k] = [4 * $r * $r, intdiv($r * $r, 2)];
        }
        return ['prompt' => $prompt, 'answer' => $a + $k, 'given' => ['shape' => $shape, 'r' => $r]];
    }

    private const DICE_EVENTS = [
        'sum_prime' => 'the sum of the two numbers rolled is a prime number',
        'product_prime' => 'the product of the two numbers rolled is a prime number',
        'sum_multiple_3' => 'the sum of the two numbers rolled is a multiple of 3',
        'sum_multiple_4' => 'the sum of the two numbers rolled is a multiple of 4',
        'product_square' => 'the product of the two numbers rolled is a perfect square',
        'sum_factor_24' => 'the sum of the two numbers rolled is a factor of 24',
        'product_multiple_6' => 'the product of the two numbers rolled is a multiple of 6',
        'no_common_factor' => 'the two numbers rolled have no common factor greater than 1',
    ];

    private static function diceEvent(string $event, int $x, int $y): bool {
        switch ($event) {
            case 'sum_prime': return self::isPrime($x + $y);
            case 'product_prime': return self::isPrime($x * $y);
            case 'sum_multiple_3': return ($x + $y) % 3 === 0;
            case 'sum_multiple_4': return ($x + $y) % 4 === 0;
            case 'product_square': return (int)round(sqrt($x * $y)) ** 2 === $x * $y;
            case 'sum_factor_24': return 24 % ($x + $y) === 0;
            case 'product_multiple_6': return $x * $y % 6 === 0;
            default: return self::gcd($x, $y) === 1;
        }
    }

    public static function t_dice_and_numbers(): ?array {
        [$first, $second] = self::pick([[6, 6], [6, 6], [4, 6], [6, 8], [4, 4], [8, 8], [4, 8], [6, 12]]);
        $event = self::pick(array_keys(self::DICE_EVENTS));
        $count = 0;
        for ($x = 1; $x <= $first; $x++) {
            for ($y = 1; $y <= $second; $y++) {
                $count += self::diceEvent($event, $x, $y) ? 1 : 0;
            }
        }
        if ($count === 0 || $count === $first * $second) {
            return null;
        }
        $start = $first === $second
            ? "Two fair dice are rolled, each with faces numbered 1 to $first."
            : "Two fair dice are rolled: one has faces numbered 1 to $first and the other has faces numbered 1 to $second.";
        return [
            'prompt' => "$start As a fraction, what is the probability that " . self::DICE_EVENTS[$event] . '?',
            'fraction' => [$count, $first * $second],
            'given' => ['first' => $first, 'second' => $second, 'event' => $event],
        ];
    }

    public static function t_consecutive_from_mean(): ?array {
        $n = self::r(4, 8);
        $even = self::r(0, 1) === 1;
        $start = 2 * self::r(2, 30) + ($even ? 0 : 1);
        $largest = $start + 2 * ($n - 1);
        $byMean = self::r(0, 1) === 1;
        $product = self::r(0, 1) === 1;
        if ($n === 5 && $even && $byMean && $product) {
            return null;                                            // a question of the Stage 3 bank
        }
        $kind = $even ? 'even' : 'odd';
        $opening = $byMean
            ? "The mean of $n consecutive $kind whole numbers is " . ($start + $n - 1) . '.'
            : "The sum of $n consecutive $kind whole numbers is " . self::n($n * ($start + $n - 1)) . '.';
        $given = ['n' => $n, 'even' => $even, 'by' => $byMean ? 'mean' : 'sum', 'value' => $byMean ? $start + $n - 1 : $n * ($start + $n - 1)];
        if ($product) {
            return ['prompt' => "$opening What is the product of the smallest and the largest of these numbers?", 'answer' => $start * $largest, 'given' => $given + ['ask' => 'product']];
        }
        return ['prompt' => "$opening What is the largest of these numbers?", 'answer' => $largest, 'given' => $given + ['ask' => 'largest']];
    }

    public static function t_alone_then_both(): ?array {
        $x = self::r(4, 36);
        $y = self::r(4, 36);
        $choices = [];                                              // the times alone that leave a whole time together
        for ($alone = 1; $alone < $x; $alone++) {
            if (($x - $alone) * $y % ($x + $y) === 0 && ($x - $alone) * $y >= 2 * ($x + $y)) {
                $choices[] = $alone;
            }
        }
        if ($x === $y || $choices === []) {
            return null;
        }
        $alone = self::pick($choices);
        $together = intdiv(($x - $alone) * $y, $x + $y);
        $given = ['x' => $x, 'y' => $y, 'alone' => $alone];
        switch (self::r(1, 3)) {
            case 1:
                $prompt = 'Pipe A alone can fill a pool in ' . self::count($x, 'hour') . ', and Pipe B alone can fill it in ' . self::count($y, 'hour') . '. The pool is empty. Pipe A runs alone for ' . self::count($alone, 'hour')
                    . '; then Pipe B is turned on as well, and both run until the pool is full. How many hours does it take to fill the pool, from start to finish?';
                break;
            case 2:
                $prompt = 'Printer A alone can print an order in ' . self::count($x, 'minute') . ', and Printer B alone can print it in ' . self::count($y, 'minute') . '. Printer A works alone for ' . self::count($alone, 'minute')
                    . '; then Printer B is switched on as well, and both work until the order is printed. How many minutes does the order take, from start to finish?';
                break;
            default:
                if ($x > 24 || $y > 24) {
                    return null;
                }
                [$first, $second] = self::names(2);
                $prompt = "$first alone can paint a fence in " . self::count($x, 'hour') . ", and $second alone can paint it in " . self::count($y, 'hour') . ". $first paints alone for " . self::count($alone, 'hour')
                    . "; then $second joins in, and they work together until the fence is painted. How many hours does the job take, from start to finish?";
        }
        return ['prompt' => $prompt, 'answer' => $alone + $together, 'given' => $given];
    }

    public static function t_powers_of_two_and_five(): ?array {
        [$twoBase, $twoPower, $fiveBase, $fivePower] = self::pick([[2, 1, 5, 1], [2, 1, 5, 1], [4, 2, 5, 1], [2, 1, 25, 2], [4, 2, 25, 2], [8, 3, 5, 1]]);
        $e = self::r(2, 12);
        $f = self::r(2, 12);
        $twos = $twoPower * $e;
        $fives = $fivePower * $f;
        if ($twos === $fives || abs($twos - $fives) > 4 || min($twos, $fives) < 3 || min($twos, $fives) > 13) {
            return null;
        }
        $value = 2 ** $twos * 5 ** $fives;
        $number = $twoBase . self::sup($e) . ' × ' . $fiveBase . self::sup($f);
        $given = ['two_base' => $twoBase, 'e' => $e, 'five_base' => $fiveBase, 'f' => $f];
        if (self::r(0, 1) === 0) {
            return ['prompt' => "How many digits does the number $number have when it is written out?", 'answer' => strlen((string)$value), 'given' => $given + ['ask' => 'digits']];
        }
        return ['prompt' => "What is the sum of the digits of the number $number?", 'answer' => self::digitSum($value), 'given' => $given + ['ask' => 'digit_sum']];
    }

    public static function t_rectangle_two_facts(): ?array {
        $width = self::r(3, 15);
        $times = self::pick([2, 2, 3, 4]);
        $extra = self::r(1, 9);
        $more = self::r(0, 1) === 1;
        $length = $times * $width + ($more ? $extra : -$extra);
        if ($length <= $width) {
            return null;
        }
        $word = [2 => 'twice', 3 => '3 times', 4 => '4 times'][$times];
        return [
            'prompt' => "The length of a rectangle is $extra cm " . ($more ? 'more' : 'less') . " than $word its width, and the perimeter of the rectangle is " . 2 * ($length + $width) . ' cm. What is the area of the rectangle, in square centimeters?',
            'answer' => $length * $width,
            'given' => ['times' => $times, 'extra' => $more ? $extra : -$extra, 'perimeter' => 2 * ($length + $width)],
        ];
    }

    // ---------------------------------------------------------------- Level 3

    public static function t_missing_side_area(): ?array {
        [$a, $b, $c] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [20, 21, 29]]);
        $scale = self::r(1, intdiv(60, $c));
        [$a, $b, $c] = [$a * $scale, $b * $scale, $c * $scale];
        if (self::r(0, 1) === 0) {
            [$a, $b] = [$b, $a];
        }
        $shape = self::pick(['right', 'rectangle', 'isosceles', 'rhombus']);
        switch ($shape) {
            case 'right':
                $prompt = "In triangle ABC, angle C is a right angle, AC = $a cm and AB = $c cm. What is the area of triangle ABC, in square centimeters?";
                $answer = intdiv($a * $b, 2);
                break;
            case 'rectangle':
                $prompt = "In rectangle ABCD, side AB is $a cm long and diagonal AC is $c cm long. What is the area of the rectangle, in square centimeters?";
                $answer = $a * $b;
                break;
            case 'isosceles':
                $prompt = "In triangle ABC, AB = AC = $c cm and BC = " . 2 * $a . ' cm. What is the area of triangle ABC, in square centimeters?';
                $answer = $a * $b;
                break;
            default:
                $prompt = "Each side of rhombus ABCD is $c cm long, and its diagonal AC is " . 2 * $a . ' cm long. What is the area of the rhombus, in square centimeters?';
                $answer = 2 * $a * $b;
        }
        return ['prompt' => $prompt, 'answer' => $answer, 'given' => ['shape' => $shape, 'a' => $a, 'c' => $c]];
    }

    public static function t_two_leg_trip(): ?array {
        $car = self::r(0, 1) === 1;
        $v1 = $car ? 5 * self::r(5, 14) : 2 * self::r(4, 13);
        $v2 = $car ? 5 * self::r(5, 14) : 2 * self::r(4, 13);
        $t1 = self::r(1, 5);
        $t2 = self::r(1, 5);
        if ($v1 === $v2 || $t1 === $t2 || ($v1 * $t1 + $v2 * $t2) % ($t1 + $t2) !== 0) {
            return null;
        }
        [$who] = self::names(1);
        [$d1, $d2] = [$v1 * $t1, $v2 * $t2];
        $prompt = $car
            ? "$who drives $d1 miles at a steady $v1 miles per hour, and then $d2 miles at a steady $v2 miles per hour. What is $who's average speed for the whole trip, in miles per hour?"
            : "$who cycles $d1 kilometers at a steady $v1 kilometers per hour, and then $d2 kilometers at a steady $v2 kilometers per hour. What is $who's average speed for the whole ride, in kilometers per hour?";
        return ['prompt' => $prompt, 'answer' => intdiv($d1 + $d2, $t1 + $t2), 'given' => ['d1' => $d1, 'v1' => $v1, 'd2' => $d2, 'v2' => $v2]];
    }

    public static function t_three_timetables(): ?array {
        $every = array_slice(self::shuffled([4, 5, 6, 8, 9, 10, 12, 15, 16, 18, 20, 24, 25, 30, 36, 40, 45]), 0, 3);
        sort($every);
        $together = self::lcm(self::lcm($every[0], $every[1]), $every[2]);
        if ($together < 40 || $together > 240 || $together === $every[2]) {
            return null;
        }
        $hour = self::r(5, 9);
        [$things, $place] = self::pick([['Buses', 'Central Station'], ['Trains', 'Union Station'], ['Trams', 'Market Square']]);
        $lower = strtolower($things);
        $start = "$things of line A leave $place every {$every[0]} minutes, $lower of line B every {$every[1]} minutes, and $lower of line C every {$every[2]} minutes. At $hour:00 AM, $lower of all three lines leave at the same moment.";
        $given = ['every' => $every, 'hour' => $hour];
        if (self::r(0, 1) === 0) {
            [$end, $endName] = self::pick([[12, '12:00 noon'], [18, '6:00 PM'], [21, '9:00 PM']]);
            if (intdiv(($end - $hour) * 60, $together) < 2) {
                return null;
            }
            return [
                'prompt' => "$start From $hour:00 AM through $endName, counting $hour:00 AM, how many times do $lower of all three lines leave at the same moment?",
                'answer' => intdiv(($end - $hour) * 60, $together) + 1,
                'given' => $given + ['ask' => 'count', 'end' => $end],
            ];
        }
        $toNoon = (12 - $hour) * 60;
        if ($toNoon % $together === 0) {
            return null;
        }
        return [
            'prompt' => "$start How many minutes after 12:00 noon is the first time in the afternoon that $lower of all three lines leave at the same moment?",
            'answer' => $together - $toNoon % $together,
            'given' => $given + ['ask' => 'after_noon'],
        ];
    }

    public static function t_mixture_to_percent(): ?array {
        $liters = self::r(2, 40);
        $percent = 5 * self::r(2, 16);
        $mode = self::pick(['water', 'pure', 'other', 'other']);
        $added = $mode === 'water' ? 0 : ($mode === 'pure' ? 100 : 5 * self::r(1, 19));
        $target = 5 * self::r(1, 19);
        if ($added === $percent || $target <= min($percent, $added) || $target >= max($percent, $added) || $liters * ($target - $percent) % ($added - $target) !== 0) {
            return null;
        }
        $answer = intdiv($liters * ($target - $percent), $added - $target);
        if ($answer > 60) {
            return null;
        }
        $juice = self::pick(['fruit juice', 'apple juice', 'lemon juice', 'syrup']);
        $start = 'A tank holds ' . self::count($liters, 'liter') . " of a drink that is $percent% $juice.";
        if ($mode === 'water') {
            $prompt = "$start How many liters of water must be added to make a drink that is $target% $juice?";
        } elseif ($mode === 'pure') {
            $prompt = "$start How many liters of pure $juice must be added to make a drink that is $target% $juice?";
        } else {
            $prompt = "$start How many liters of a drink that is $added% $juice must be added to make a mixture that is $target% $juice?";
        }
        return ['prompt' => $prompt, 'answer' => $answer, 'given' => ['liters' => $liters, 'percent' => $percent, 'added' => $added, 'target' => $target]];
    }

    /** Whether a three-digit number has the property of digits_and_divisibility. */
    private static function digitProperty(string $property, int $number, int $digit): bool {
        [$a, $b, $c] = array_map('intval', str_split((string)$number));
        switch ($property) {
            case 'different': return $a !== $b && $b !== $c && $a !== $c;
            case 'without': return !in_array($digit, [$a, $b, $c], true);
            case 'palindrome': return $a === $c;
            default: return $a < $b && $b < $c;
        }
    }

    public static function t_digits_and_divisibility(): ?array {
        $below = self::pick([3, 4, 5, 6, 7, 8, 9, 10, 10, 10]) * 100;
        $kind = self::pick(['even', 'odd', 'five']);
        $property = self::pick(['different', 'different', 'without', 'without', 'palindrome', 'increasing']);
        $digit = self::r(0, 9);
        if ($below === 1000 && $kind === 'five' && $property === 'different') {
            return null;                                            // a question of the Stage 3 bank
        }
        $count = 0;
        for ($number = 100; $number < $below; $number++) {
            $divides = $kind === 'even' ? $number % 2 === 0 : ($kind === 'odd' ? $number % 2 === 1 : $number % 5 === 0);
            $count += $divides && self::digitProperty($property, $number, $digit) ? 1 : 0;
        }
        if ($count < 4) {
            return null;
        }
        $subject = ['even' => 'even three-digit numbers', 'odd' => 'odd three-digit numbers', 'five' => 'three-digit multiples of 5'][$kind] . ($below < 1000 ? " less than $below" : '');
        $clause = [
            'different' => 'have three different digits',
            'without' => "do not have the digit $digit anywhere in them",
            'palindrome' => 'read the same forwards and backwards',
            'increasing' => 'have digits that increase from left to right (like 247)',
        ][$property];
        return ['prompt' => "How many $subject $clause?", 'answer' => $count, 'given' => ['below' => $below, 'kind' => $kind, 'property' => $property, 'digit' => $digit]];
    }

    public static function t_sequence_from_two_terms(): ?array {
        $first = self::r(1, 20);
        $step = self::r(2, 9);
        $i = self::r(2, 5);
        $j = $i + self::r(2, 6);
        $term = static fn(int $k): int => $first + ($k - 1) * $step;
        $start = 'In an arithmetic sequence, the ' . self::ordinal($i) . ' term is ' . $term($i) . ' and the ' . self::ordinal($j) . ' term is ' . $term($j) . '.';
        $given = ['i' => $i, 'ti' => $term($i), 'j' => $j, 'tj' => $term($j)];
        if (self::r(0, 1) === 0) {
            $n = self::r($j + 4, 40);
            $value = $term($n) - self::r(1, $step);
            return ['prompt' => "$start The nth term is the first term of the sequence that is greater than $value. What is n?", 'answer' => $n, 'given' => $given + ['ask' => 'exceed', 'value' => $value]];
        }
        $count = self::pick([10, 12, 15, 20]);
        return [
            'prompt' => "$start What is the sum of the first $count terms of the sequence?",
            'answer' => intdiv($count * ($term(1) + $term($count)), 2),
            'given' => $given + ['ask' => 'sum', 'count' => $count],
        ];
    }

    // ---------------------------------------------------------------- Level 4

    public static function t_tank_and_liters(): ?array {
        $length = 10 * self::r(2, 10);
        $width = 10 * self::r(2, 8);
        $rate = self::pick([2, 3, 4, 5, 6, 8, 10, 12, 15, 20]);
        if ($width > $length) {
            return null;
        }
        $askMinutes = self::r(0, 1) === 0;
        if ($askMinutes) {
            $depth = self::r(5, 60);
            if ($length * $width * $depth % (1000 * $rate) !== 0) {
                return null;
            }
            $minutes = intdiv($length * $width * $depth, 1000 * $rate);
        } else {
            $minutes = self::r(2, 30);
            if (1000 * $rate * $minutes % ($length * $width) !== 0) {
                return null;
            }
            $depth = intdiv(1000 * $rate * $minutes, $length * $width);
        }
        if ($minutes < 2 || $minutes > 60 || $depth < 4 || $depth > 80) {
            return null;
        }
        $height = 10 * (intdiv($depth, 10) + self::r(1, 2));
        $start = "An empty tank in the shape of a rectangular box is $length cm long, $width cm wide and $height cm tall. Water runs into it at a steady " . self::count($rate, 'liter') . ' per minute. One liter is 1,000 cubic centimeters.';
        $given = ['length' => $length, 'width' => $width, 'height' => $height, 'rate' => $rate];
        if ($askMinutes) {
            return ['prompt' => "$start How many minutes does it take until the water in the tank is $depth cm deep?", 'answer' => $minutes, 'given' => $given + ['ask' => 'minutes', 'depth' => $depth]];
        }
        return ['prompt' => "$start How many centimeters deep is the water in the tank after $minutes minutes?", 'answer' => $depth, 'given' => $given + ['ask' => 'depth', 'minutes' => $minutes]];
    }

    public static function t_two_from_a_ratio(): ?array {
        $a = self::r(1, 5);
        $b = self::r(1, 5);
        $unit = self::r(1, 8);
        $total = ($a + $b) * $unit;
        if ($a === $b || self::gcd($a, $b) !== 1 || $total < 6 || $total > 30) {
            return null;
        }
        [$things, $one, $other, $where] = self::pick([['marbles', 'red', 'blue', 'A bag'], ['socks', 'black', 'white', 'A drawer'], ['buttons', 'green', 'yellow', 'A jar'], ['beads', 'red', 'white', 'A box']]);
        $same = self::r(0, 1) === 0;
        [$first, $second] = [$a * $unit, $b * $unit];
        return [
            'prompt' => "$where holds $total $things. Each is $one or $other, and the ratio of the number of $one $things to the number of $other $things is $a : $b. Two of the $things are taken out at random, one after the other, and the first is not put back. As a fraction, what is the probability that the two $things are " . ($same ? 'the same color' : 'different colors') . '?',
            'fraction' => $same ? [$first * ($first - 1) + $second * ($second - 1), $total * ($total - 1)] : [2 * $first * $second, $total * ($total - 1)],
            'given' => ['total' => $total, 'a' => $a, 'b' => $b, 'same' => $same],
        ];
    }

    public static function t_lattice_figures(): ?array {
        $x = self::r(-6, 3);
        $y = self::r(-6, 3);
        $shape = self::pick(['triangle', 'triangle', 'trapezoid', 'diagonal', 'isosceles', 'rhombus']);
        switch ($shape) {
            case 'triangle':
                $base = self::r(3, 12);
                $height = self::r(2, 10) * self::pick([1, -1]);
                $points = [[$x, $y], [$x + $base, $y], [$x + self::r(-4, $base + 4), $y + $height]];
                if (self::r(0, 1) === 0) {
                    $points = array_map(static fn(array $p): array => [$p[1], $p[0]], $points);      // the known side is vertical
                }
                $points = self::shuffled($points);
                $twice = $base * abs($height);
                break;
            case 'trapezoid':
                $bottom = self::r(4, 12);
                $top = self::r(2, 10);
                $height = self::r(2, 8);
                $shift = self::r(-3, 5);
                if ($bottom === $top) {
                    return null;
                }
                $points = [[$x, $y], [$x + $bottom, $y], [$x + $shift + $top, $y + $height], [$x + $shift, $y + $height]];
                $twice = ($bottom + $top) * $height;
                break;
            case 'diagonal':
                $across = self::r(4, 12);
                $up = self::r(1, 7);
                $down = self::r(1, 7);
                $points = [[$x, $y], [$x + self::r(1, $across - 1), $y + $up], [$x + $across, $y], [$x + self::r(1, $across - 1), $y - $down]];
                $twice = $across * ($up + $down);
                break;
            default:
                [$half, $height, $slant] = self::pick([[3, 4, 5], [4, 3, 5], [6, 8, 10], [8, 6, 10], [5, 12, 13], [12, 5, 13], [8, 15, 17], [9, 12, 15], [12, 9, 15]]);
                if ($shape === 'isosceles') {
                    $points = [[$x, $y], [$x + 2 * $half, $y], [$x + $half, $y + $height * self::pick([1, -1])]];
                    $perimeter = 2 * $half + 2 * $slant;
                } else {
                    $points = [[$x - $half, $y], [$x, $y + $height], [$x + $half, $y], [$x, $y - $height]];
                    $perimeter = 4 * $slant;
                }
        }
        $letters = ['A', 'B', 'C', 'D'];
        $named = [];
        foreach ($points as $at => $point) {
            $named[] = self::pt($letters[$at], $point);
        }
        $given = ['points' => $points];
        if (count($points) === 3) {
            $figure = 'triangle ABC';
            $start = "The vertices of triangle ABC are {$named[0]}, {$named[1]} and {$named[2]}.";
        } else {
            $figure = 'quadrilateral ABCD';
            $start = "The vertices of quadrilateral ABCD, in order around it, are {$named[0]}, {$named[1]}, {$named[2]} and {$named[3]}.";
        }
        if (isset($perimeter)) {
            return ['prompt' => "$start What is the perimeter of $figure?", 'answer' => $perimeter, 'given' => $given + ['ask' => 'perimeter']];
        }
        if ($twice % 2 !== 0) {
            return null;
        }
        return ['prompt' => "$start What is the area of $figure, in square units?", 'answer' => intdiv($twice, 2), 'given' => $given + ['ask' => 'area']];
    }

    public static function t_how_many_fit(): ?array {
        switch (self::r(1, 3)) {
            case 1:
                $a = self::r(2, 5);
                $b = self::r(1, 9);
                $d = self::r($a + 1, 9);
                $middle = self::r(30, 150);
                $count = 0;
                for ($n = 0; $n <= 200; $n++) {
                    $count += ($a * $n + $b < $middle && $middle < $d * $n) ? 1 : 0;
                }
                $prompt = "How many whole numbers n satisfy {$a}n + $b < $middle < {$d}n?";
                $given = ['form' => 'linear', 'a' => $a, 'b' => $b, 'middle' => $middle, 'd' => $d];
                break;
            case 2:
                $low = self::r(3, 90);
                $high = $low + self::r(30, 400);
                $rootLow = (int)floor(sqrt($low));
                $rootHigh = (int)floor(sqrt($high));
                if ($rootLow ** 2 === $low || $rootHigh ** 2 === $high) {
                    return null;
                }
                $count = $rootHigh - $rootLow;
                $prompt = "How many whole numbers are greater than √$low and less than √$high?";
                $given = ['form' => 'roots', 'low' => $low, 'high' => $high];
                break;
            default:
                $bottom = self::pick([12, 18, 20, 24, 30, 36, 40, 48, 60]);
                $q = self::r(2, 9);
                $p = self::r(1, $q - 1);
                $s = self::r(2, 9);
                $r = self::r(1, $s - 1);
                if (self::gcd($p, $q) !== 1 || self::gcd($r, $s) !== 1 || $p * $s >= $r * $q) {
                    return null;
                }
                $count = 0;
                for ($n = 0; $n <= $bottom; $n++) {
                    $count += ($p * $bottom < $n * $q && $n * $s < $r * $bottom) ? 1 : 0;
                }
                $prompt = "How many whole numbers n satisfy $p/$q < n/$bottom < $r/$s?";
                $given = ['form' => 'fractions', 'p' => $p, 'q' => $q, 'bottom' => $bottom, 'r' => $r, 's' => $s];
        }
        if ($count < 3 || $count > 25) {
            return null;
        }
        return ['prompt' => $prompt, 'answer' => $count, 'given' => $given];
    }

    public static function t_day_of_the_week(): ?array {
        $day = self::r(0, 6);
        $name = self::DAYS[$day];
        switch (self::r(1, 4)) {
            case 1:
            case 2:
                $month = self::r(3, 9);
                $lastMonth = $month + self::r(1, 3);
                $date = self::r(1, 28);
                $lastDate = self::r(1, self::MONTHS[$lastMonth][1]);
                $days = $lastDate - $date;
                $lengths = [];
                for ($m = $month; $m < $lastMonth; $m++) {
                    $days += self::MONTHS[$m][1];
                    $lengths[] = self::MONTHS[$m][0] . ' has ' . self::MONTHS[$m][1] . ' days';
                }
                if ($days % 7 === 0) {
                    return null;
                }
                $said = count($lengths) === 1 ? $lengths[0] : implode(', ', array_slice($lengths, 0, -1)) . ' and ' . end($lengths);
                return [
                    'prompt' => 'In a certain year, ' . self::MONTHS[$month][0] . " $date is a $name. $said. " . self::NUMBER_THE_DAYS . ' What is the number of the day of the week of ' . self::MONTHS[$lastMonth][0] . " $lastDate of that year?",
                    'answer' => ($day + $days) % 7 + 1,
                    'given' => ['form' => 'dates', 'day' => $day, 'month' => $month, 'date' => $date, 'last_month' => $lastMonth, 'last_date' => $lastDate],
                ];
            case 3:
                $hour = self::r(1, 11);
                $pm = self::r(0, 1) === 1;
                $hours = self::r(50, 500);
                $fromMidnight = $hour + ($pm ? 12 : 0) + $hours;
                if ($hours % 24 === 0) {
                    return null;
                }
                return [
                    'prompt' => "It is now $hour:00 " . ($pm ? 'PM' : 'AM') . " on a $name. " . self::NUMBER_THE_DAYS . " What is the number of the day of the week that it will be $hours hours from now?",
                    'answer' => ($day + intdiv($fromMidnight, 24)) % 7 + 1,
                    'given' => ['form' => 'hours', 'day' => $day, 'hour' => $hour, 'pm' => $pm, 'hours' => $hours],
                ];
            default:
                $days = self::r(100, 999);
                if ($days % 7 === 0) {
                    return null;
                }
                return [
                    'prompt' => "Today is a $name. " . self::NUMBER_THE_DAYS . " What is the number of the day of the week that it was $days days ago?",
                    'answer' => (($day - $days) % 7 + 7) % 7 + 1,
                    'given' => ['form' => 'ago', 'day' => $day, 'days' => $days],
                ];
        }
    }

    public static function t_shadows(): ?array {
        [$who] = self::names(1);
        switch (self::r(1, 3)) {
            case 1:
                $person = self::pick([4, 5, 6]);
                $pole = self::pick([9, 10, 12, 14, 15, 16, 18, 20, 24]);
                $away = self::r(4, 40);
                if ($pole === 2 * $person || $person * $away % ($pole - $person) !== 0 || $person * $away > 30 * ($pole - $person)) {
                    return null;
                }
                return [
                    'prompt' => "A streetlight is at the top of a pole that is $pole feet tall. $who, who is $person feet tall, stands on level ground $away feet from the base of the pole. How many feet long is $who's shadow?",
                    'answer' => intdiv($person * $away, $pole - $person),
                    'given' => ['form' => 'shadow', 'pole' => $pole, 'person' => $person, 'away' => $away],
                ];
            case 2:
                $person = self::pick([4, 5, 6]);
                $shadow = self::r(2, 12);
                $away = self::r(4, 40);
                if ($person * ($away + $shadow) % $shadow !== 0) {
                    return null;
                }
                $pole = intdiv($person * ($away + $shadow), $shadow);
                if ($pole < 8 || $pole > 30) {
                    return null;
                }
                return [
                    'prompt' => "A streetlight is at the top of a pole. $who, who is $person feet tall, stands on level ground $away feet from the base of the pole, and the light gives $who a shadow $shadow feet long. How many feet tall is the pole?",
                    'answer' => $pole,
                    'given' => ['form' => 'pole', 'person' => $person, 'away' => $away, 'shadow' => $shadow],
                ];
            default:
                $pole = self::r(4, 12);
                $shadow = self::r(2, 15);
                $longer = self::r(3, 40);
                if ($pole === $shadow || $pole * ($shadow + $longer) % $shadow !== 0) {
                    return null;
                }
                $tree = intdiv($pole * ($shadow + $longer), $shadow);
                if ($tree > 80) {
                    return null;
                }
                return [
                    'prompt' => "On a sunny afternoon, a vertical pole $pole feet tall casts a shadow $shadow feet long on level ground. At the same moment, the shadow of a nearby tree is $longer feet longer than the shadow of the pole. How many feet tall is the tree?",
                    'answer' => $tree,
                    'given' => ['form' => 'tree', 'pole' => $pole, 'shadow' => $shadow, 'longer' => $longer],
                ];
        }
    }
}
