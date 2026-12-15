<?php
declare(strict_types=1);

/**
 * Multi-skill problems of AMC 8–10 (AmcMixedPuzzles), levels 17 to 20: the
 * end of the Hard section, like questions 22 to 25 of an AMC 8. Tangent
 * circles and the circle inside a right triangle, three dice, triangles on
 * a grid of points, digit puzzles, escalators, passing trains and a hat in
 * a river, the largest a number can be from a mean, a median and a mode
 * (17); a square or a rectangle inside a triangle, shuffled cards, sums and
 * products of all the factors of a number, a cube with tunnels bored
 * through it, workers who take turns by the day, inscribed angles and arcs
 * (18); products that telescope, a random point of a grid, the smallest or
 * largest number with some property, counting by a recursion (stairs,
 * dominoes, coin flips), regions between circles and squares as aπ − b,
 * average speeds (19); the triangles a trapezoid's or a parallelogram's
 * diagonals make, arrangements that count as the same when turned,
 * remainders of long sums and zeros at the end of long products, a series
 * of games and a random walk, three unknowns that never need finding one
 * by one, and boxes, cylinders and statues that are scaled (20).
 *
 * A few types cannot be made from a formula (how many rings of beads, how
 * many palindromes): those keep a small table of answers, and
 * AmcMixedETest counts every one of them again by listing.
 */
final class AmcMixedE {
    use MixedSkillsCore;

    /** name => ['level' =>, 'skills' => [keys of AmcMixedPuzzles::SKILL_NAMES], 'about' => what the two steps are] */
    public const TYPES = [
        // Level 17
        'tangent_circles' => ['level' => 17, 'skills' => ['circles', 'triangles'], 'about' => 'Radii drawn to a tangent line make a right triangle (or a trapezoid) whose sides the Pythagorean theorem gives; or the area of a right triangle gives the radius of the circle inside it.'],
        'three_dice' => ['level' => 17, 'skills' => ['probability', 'counting'], 'about' => 'Count the rolls of three dice with a property (by cases, or by taking away the rolls without it), then divide by 216.'],
        'lattice_triangles' => ['level' => 17, 'skills' => ['counting', 'area', 'triangles'], 'about' => 'Decide which triangles on a small grid of points have a given area (or a right angle, or two equal sides), then count them without missing any.'],
        'digit_puzzles' => ['level' => 17, 'skills' => ['divisibility', 'equations'], 'about' => 'Write a number by its digits, turn the condition into an equation in the digits, then use the size of a digit to solve it.'],
        'escalator_trains' => ['level' => 17, 'skills' => ['rates', 'systems'], 'about' => 'Two trips give the sum and the difference of two speeds; find each speed, then the time or speed asked for.'],
        'mean_median_max' => ['level' => 17, 'skills' => ['averages', 'inequalities'], 'about' => 'The mean fixes the total and the median and mode fix some numbers; make the others as small (or as close) as the conditions allow.'],
        // Level 18
        'inscribed_square' => ['level' => 18, 'skills' => ['similar', 'area'], 'about' => 'A square or rectangle inside a triangle cuts off a similar triangle; similar triangles give its side, then its area.'],
        'card_orders' => ['level' => 18, 'skills' => ['probability', 'counting'], 'about' => 'Count the orders of a few numbered cards with a property (none in its own place, two together), then divide by all the orders.'],
        'factor_sums' => ['level' => 18, 'skills' => ['primes', 'exponents'], 'about' => 'Factor the number into primes, then use the exponents: for the sum of its factors, the product of its factors, or the squares that divide it.'],
        'bored_cube' => ['level' => 18, 'skills' => ['solids', 'counting'], 'about' => 'Count the unit cubes taken out of a large cube, then the faces of the surface that are lost and the new ones that are bared.'],
        'alternate_days' => ['level' => 18, 'skills' => ['work', 'sequences'], 'about' => 'What a full round of turns gets done, how many full rounds fit, then the last days one at a time.'],
        'arcs_and_angles' => ['level' => 18, 'skills' => ['angles', 'circles'], 'about' => 'Find the arcs of the circle, then use that an inscribed angle is half its arc (and the angles of a triangle).'],
        // Level 19
        'telescoping_products' => ['level' => 19, 'skills' => ['computation', 'fractions'], 'about' => 'Write each factor as one fraction, cancel all the way down the product, then simplify what is left (or solve for where it stops).'],
        'grid_point_probability' => ['level' => 19, 'skills' => ['probability', 'coordinates'], 'about' => 'Count, column by column, the points of a grid that are below a line or near a point, then divide by the number of points.'],
        'smallest_largest' => ['level' => 19, 'skills' => ['inequalities', 'divisibility', 'primes'], 'about' => 'Turn a property (zeros at the end of n!, a perfect square and cube, a palindrome divisible by m) into conditions on digits or exponents, then take the least or greatest number that meets them.'],
        'stairs_recursion' => ['level' => 19, 'skills' => ['counting', 'sequences'], 'about' => 'See that the count for n comes from the counts just before it, then build the sequence up to n.'],
        'circle_square_areas' => ['level' => 19, 'skills' => ['area', 'circles'], 'about' => 'Cut the region into sectors and triangles (or add and take away quarter circles), then collect the answer as aπ − b.'],
        'average_speeds' => ['level' => 19, 'skills' => ['distance', 'fractions'], 'about' => 'Average speed is total distance over total time: add the times as fractions, then divide.'],
        // Level 20
        'trapezoid_diagonals' => ['level' => 20, 'skills' => ['similar', 'ratios', 'area'], 'about' => 'Parallel sides make similar triangles at the crossing of the diagonals; the ratio of sides gives the ratios of all the areas.'],
        'rotations_counting' => ['level' => 20, 'skills' => ['counting', 'logic'], 'about' => 'Count arrangements round a table, a ring, a cube or a grid, where turning one into another makes them the same: fix one thing, or sort by cases.'],
        'number_theory_capstone' => ['level' => 20, 'skills' => ['primes', 'remainders', 'exponents'], 'about' => 'Find what repeats or vanishes (factorials past a point, a cycle of powers, pairs of 2s and 5s), then add up what is left.'],
        'probability_capstone' => ['level' => 20, 'skills' => ['probability', 'counting'], 'about' => 'List the ways a series of games or a walk of coin flips can go, count them with combinations, then divide.'],
        'algebra_capstone' => ['level' => 20, 'skills' => ['systems', 'ratios', 'work'], 'about' => 'Three unknowns and too few equations: combine the equations (or use the total, which does not change) to get just what is asked.'],
        'solid_capstone' => ['level' => 20, 'skills' => ['solids', 'similar', 'percents'], 'about' => 'From face areas to edges, from a percent change of radius and height to volume, or from a ratio of weights to a ratio of lengths and then of areas.'],
    ];

    /** A problem whose answer is a fraction strictly between 0 and 1 (else null: it is not asked). */
    private static function chance(string $prompt, int $top, int $bottom, array $given): ?array {
        if ($top <= 0 || $top >= $bottom) {
            return null;
        }
        return ['prompt' => $prompt, 'fraction' => [$top, $bottom], 'given' => $given];
    }

    private static function choose(int $n, int $k): int {
        if ($k < 0 || $k > $n) {
            return 0;
        }
        $c = 1;
        for ($i = 1; $i <= $k; $i++) {
            $c = intdiv($c * ($n - $k + $i), $i);
        }
        return $c;
    }

    private static function factorial(int $n): int {
        return $n <= 1 ? 1 : $n * self::factorial($n - 1);
    }

    /** An exponent written small. */
    private static function sup(int $e): string {
        return strtr((string)$e, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    /** The exponent of the prime $p in n! (Legendre). */
    private static function powerInFactorial(int $n, int $p): int {
        $e = 0;
        for ($q = $p; $q <= $n; $q *= $p) {
            $e += intdiv($n, $q);
        }
        return $e;
    }

    /** The exponent of the prime $p in $n. */
    private static function powerIn(int $n, int $p): int {
        for ($e = 0; $n % $p === 0; $n = intdiv($n, $p)) {
            $e++;
        }
        return $e;
    }

    // ---------------------------------------------------------------- Level 17

    public static function t_tangent_circles(): ?array {
        $kind = self::r(0, 4);
        if ($kind <= 2) {
            [$small, $large] = self::pick([[1, 4], [1, 9], [2, 8], [4, 9], [1, 16], [3, 12], [2, 18], [4, 16], [9, 16], [4, 25], [3, 27], [5, 20], [8, 18], [9, 25], [6, 24]]);
            $length = 2 * (int)round(sqrt($small * $large));
            $given = ['kind' => ['tangent', 'trapezoid', 'radius'][$kind], 'small' => $small, 'large' => $large, 'length' => $length];
            if ($kind === 2) {
                return [
                    'prompt' => "Two circles touch each other at exactly one point, and neither circle is inside the other. A straight line touches the smaller circle only at A and the larger circle only at B, and both circles are on the same side of the line. The smaller circle has a radius of $small cm, and AB = $length cm. What is the radius of the larger circle, in centimeters?",
                    'answer' => $large,
                    'given' => $given,
                ];
            }
            $start = "A circle with center P and radius $small cm and a circle with center Q and radius $large cm touch each other at exactly one point, and neither circle is inside the other. A straight line touches the first circle only at A and the second circle only at B, and both circles are on the same side of the line.";
            if ($kind === 0) {
                return ['prompt' => "$start How many centimeters long is segment AB?", 'answer' => $length, 'given' => $given];
            }
            return ['prompt' => "$start What is the area of quadrilateral ABQP, in square centimeters?", 'answer' => intdiv(($small + $large) * $length, 2), 'given' => $given];
        }
        [$a, $b, $c] = self::pick([[3, 4, 5], [6, 8, 10], [5, 12, 13], [9, 12, 15], [8, 15, 17], [12, 16, 20], [7, 24, 25], [10, 24, 26], [20, 21, 29], [15, 20, 25], [9, 40, 41], [12, 35, 37], [15, 36, 39], [16, 30, 34]]);
        if (self::r(0, 1) === 0) {
            [$a, $b] = [$b, $a];
        }
        $radius = intdiv($a + $b - $c, 2);
        if ($kind === 3) {
            return [
                'prompt' => "A right triangle has legs of $a cm and $b cm. A circle is drawn inside the triangle so that it touches all three sides. What is the radius of the circle, in centimeters?",
                'answer' => $radius,
                'given' => ['kind' => 'incircle', 'a' => $a, 'b' => $b, 'c' => $c, 'told' => 'legs'],
            ];
        }
        return [
            'prompt' => "A right triangle has a hypotenuse of $c cm and one leg of $a cm. A circle is drawn inside the triangle so that it touches all three sides. The area of the circle is kπ square centimeters. What is k?",
            'answer' => $radius * $radius,
            'given' => ['kind' => 'incircle', 'a' => $a, 'b' => $b, 'c' => $c, 'told' => 'hypotenuse'],
        ];
    }

    public static function t_three_dice(): ?array {
        $start = 'Three fair dice, each with faces numbered 1 to 6, are rolled. As a fraction, what is the probability that ';
        $event = self::pick(['sum', 'sum', 'largest', 'smallest', 'different', 'two_same', 'odd_product', 'even_product', 'multiple_of_3', 'run']);
        switch ($event) {
            case 'sum':
                $sum = self::pick([5, 6, 7, 8, 13, 14, 15, 16]);
                $low = min($sum, 21 - $sum);                       // by symmetry (each die turned over), and no die is past 6
                return self::chance($start . "the three numbers rolled add up to $sum?", self::choose($low - 1, 2), 216, ['event' => $event, 'value' => $sum]);
            case 'largest':
                $k = self::r(2, 5);
                return self::chance($start . "the largest of the three numbers rolled is $k?", $k ** 3 - ($k - 1) ** 3, 216, ['event' => $event, 'value' => $k]);
            case 'smallest':
                $k = self::r(2, 5);
                return self::chance($start . "the smallest of the three numbers rolled is $k?", (7 - $k) ** 3 - (6 - $k) ** 3, 216, ['event' => $event, 'value' => $k]);
            case 'different':
                return self::chance($start . 'the three numbers rolled are all different?', 6 * 5 * 4, 216, ['event' => $event]);
            case 'two_same':
                return self::chance($start . 'exactly two of the three dice show the same number?', 3 * 6 * 5, 216, ['event' => $event]);
            case 'odd_product':
                return self::chance($start . 'the product of the three numbers rolled is odd?', 27, 216, ['event' => $event]);
            case 'even_product':
                return self::chance($start . 'the product of the three numbers rolled is even?', 216 - 27, 216, ['event' => $event]);
            case 'multiple_of_3':
                return self::chance($start . 'the product of the three numbers rolled is a multiple of 3?', 216 - 64, 216, ['event' => $event]);
            default:
                return self::chance($start . 'the three numbers rolled, put in order, are three consecutive whole numbers (such as 3, 4, 5)?', 4 * 6, 216, ['event' => $event]);
        }
    }

    /** @var array<string,array<string,int>> what a grid of points holds, by "rows x columns" */
    private static array $latticeCounts = [];

    /** How many triangles of each sort have their vertices among the points of a grid of $rows rows and $columns columns. */
    private static function latticeCounts(int $rows, int $columns): array {
        $key = "$rows x $columns";
        if (!isset(self::$latticeCounts[$key])) {
            $points = [];
            for ($y = 0; $y < $rows; $y++) {
                for ($x = 0; $x < $columns; $x++) {
                    $points[] = [$x, $y];
                }
            }
            $counts = ['any' => 0, 'right' => 0, 'isosceles' => 0];
            $n = count($points);
            for ($i = 0; $i < $n; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    for ($k = $j + 1; $k < $n; $k++) {
                        [$p, $q, $s] = [$points[$i], $points[$j], $points[$k]];
                        $twice = abs(($q[0] - $p[0]) * ($s[1] - $p[1]) - ($s[0] - $p[0]) * ($q[1] - $p[1]));
                        if ($twice === 0) {
                            continue;
                        }
                        $counts['any']++;
                        $counts["area $twice"] = ($counts["area $twice"] ?? 0) + 1;
                        $right = false;
                        foreach ([[$p, $q, $s], [$q, $p, $s], [$s, $p, $q]] as [$corner, $one, $other]) {
                            $right = $right || ($one[0] - $corner[0]) * ($other[0] - $corner[0]) + ($one[1] - $corner[1]) * ($other[1] - $corner[1]) === 0;
                        }
                        $counts['right'] += $right ? 1 : 0;
                        $sides = [($p[0] - $q[0]) ** 2 + ($p[1] - $q[1]) ** 2, ($q[0] - $s[0]) ** 2 + ($q[1] - $s[1]) ** 2, ($p[0] - $s[0]) ** 2 + ($p[1] - $s[1]) ** 2];
                        $counts['isosceles'] += count(array_unique($sides)) < 3 ? 1 : 0;
                    }
                }
            }
            self::$latticeCounts[$key] = $counts;
        }
        return self::$latticeCounts[$key];
    }

    public static function t_lattice_triangles(): ?array {
        [$rows, $columns] = self::pick([[2, 3], [2, 4], [2, 5], [3, 3], [3, 3], [3, 4]]);
        $counts = self::latticeCounts($rows, $columns);
        $ask = self::pick(['any', 'right', 'isosceles', 'area 1', 'area 2', 'area 3', 'area 4', 'area 6']);
        $answer = $counts[$ask] ?? 0;
        if ($answer < 4 || $answer > ($ask === 'any' ? 250 : 60)) {
            return null;
        }
        $many = ['2 x 3' => 'Six', '2 x 4' => 'Eight', '2 x 5' => 'Ten', '3 x 3' => 'Nine', '3 x 4' => 'Twelve']["$rows x $columns"];
        $start = "$many points are arranged in $rows rows and $columns columns, so that neighboring points in each row and in each column are exactly 1 unit apart.";
        $question = [
            'any' => 'Three points on one line do not make a triangle. How many triangles have all three of their vertices at these points?',
            'right' => 'How many of the triangles with all three vertices at these points are right triangles?',
            'isosceles' => 'How many of the triangles with all three vertices at these points have at least two sides of the same length?',
            'area 1' => 'How many of the triangles with all three vertices at these points have an area of exactly 1/2 square unit?',
            'area 2' => 'How many of the triangles with all three vertices at these points have an area of exactly 1 square unit?',
            'area 3' => 'How many of the triangles with all three vertices at these points have an area of exactly 3/2 square units?',
            'area 4' => 'How many of the triangles with all three vertices at these points have an area of exactly 2 square units?',
            'area 6' => 'How many of the triangles with all three vertices at these points have an area of exactly 3 square units?',
        ][$ask];
        return ['prompt' => "$start $question", 'answer' => $answer, 'given' => ['rows' => $rows, 'columns' => $columns, 'ask' => $ask]];
    }

    /** k => [the smallest, the largest] three-digit number that is k times the sum of its digits (there are at least three for each k). */
    private const TIMES_DIGIT_SUM = [
        13 => [117, 195], 16 => [144, 288], 19 => [114, 399], 22 => [132, 396], 28 => [112, 588], 31 => [372, 558],
        34 => [102, 408], 43 => [516, 774], 49 => [441, 882], 52 => [312, 936], 67 => [201, 804], 73 => [511, 803],
    ];

    public static function t_digit_puzzles(): ?array {
        $kind = self::r(0, 2);
        if ($kind === 0) {
            $times = self::pick(array_keys(self::TIMES_DIGIT_SUM));
            $which = self::r(0, 1);
            return [
                'prompt' => "A three-digit number is exactly $times times the sum of its digits. What is the " . ['smallest', 'largest'][$which] . ' three-digit number for which this is true?',
                'answer' => self::TIMES_DIGIT_SUM[$times][$which],
                'given' => ['kind' => 'digit_sum', 'times' => $times, 'which' => ['smallest', 'largest'][$which]],
            ];
        }
        if ($kind === 1) {
            $hundreds = self::r(1, 9);
            $ones = self::r(0, 7);
            $tens = self::r($ones + 1, 9);
            $number = 100 * $hundreds + 10 * $tens + $ones;
            $swapped = 100 * $hundreds + 10 * $ones + $tens;
            return [
                'prompt' => 'The tens digit and the ones digit of a three-digit number N are swapped to make a second number. The sum of N and the second number is ' . self::n($number + $swapped) . ', and N is ' . ($number - $swapped) . ' greater than the second number. What is N?',
                'answer' => $number,
                'given' => ['kind' => 'swap', 'sum' => $number + $swapped, 'difference' => $number - $swapped],
            ];
        }
        $front = self::r(10, 99);
        $last = self::r(1, 9);
        $number = 10 * $front + $last;
        $moved = 100 * $last + $front;
        if ($moved === $number) {
            return null;
        }
        return [
            'prompt' => "A three-digit number ends in the digit $last. When this last digit is moved to the front, the new three-digit number is " . abs($moved - $number) . ' ' . ($moved > $number ? 'more' : 'less') . ' than the original number. What is the original number?',
            'answer' => $number,
            'given' => ['kind' => 'moved', 'last' => $last, 'change' => $moved - $number],
        ];
    }

    public static function t_escalator_trains(): ?array {
        $kind = self::r(0, 2);
        [$who] = self::names(1);
        if ($kind === 0) {
            $escalator = self::r(1, 2);                            // steps per second
            $walker = $escalator + self::r(1, 2);
            $steps = self::lcm(self::lcm($walker + $escalator, $walker - $escalator), self::lcm($walker, $escalator)) * self::r(1, 20);
            if ($steps < 30 || $steps > 180) {
                return null;
            }
            $up = intdiv($steps, $walker + $escalator);
            $down = intdiv($steps, $walker - $escalator);
            $start = "An escalator is $steps steps long from bottom to top and moves upward at a steady speed. Walking at a steady pace, $who takes $up seconds to climb the moving escalator from bottom to top, and $down seconds to walk down the same upward-moving escalator from top to bottom.";
            $given = ['kind' => 'escalator', 'steps' => $steps, 'up' => $up, 'down' => $down];
            if (self::r(0, 1) === 0) {
                return ['prompt' => "$start How many seconds would $who take to climb the escalator if it were not moving?", 'answer' => intdiv($steps, $walker), 'given' => $given + ['ask' => 'stopped']];
            }
            return ['prompt' => "$start How many seconds does the escalator take to carry someone who stands still on it from bottom to top?", 'answer' => intdiv($steps, $escalator), 'given' => $given + ['ask' => 'ride']];
        }
        if ($kind === 1) {
            $slow = self::r(8, 25);                                // meters per second
            $fast = $slow + self::r(2, 10);
            $total = self::lcm($fast + $slow, $fast - $slow) * self::r(1, 8);
            if ($total < 240 || $total > 960 || $total % 10 !== 0) {
                return null;
            }
            $one = 10 * self::r(8, intdiv($total, 10) - 8);
            $other = $total - $one;
            $opposite = intdiv($total, $fast + $slow);
            $same = intdiv($total, $fast - $slow);
            if ($opposite < 4) {
                return null;
            }
            $which = self::r(0, 1);
            return [
                'prompt' => "Two trains run on parallel tracks, each at its own steady speed. One train is $one meters long and the other is $other meters long. When they travel in opposite directions, they take $opposite seconds to pass each other completely, from the moment their fronts meet to the moment their backs part. When they travel in the same direction, the faster train takes $same seconds to pass the slower train completely. What is the speed of the " . ['faster', 'slower'][$which] . ' train, in meters per second?',
                'answer' => [$fast, $slow][$which],
                'given' => ['kind' => 'trains', 'one' => $one, 'other' => $other, 'opposite' => $opposite, 'same' => $same, 'which' => ['faster', 'slower'][$which]],
            ];
        }
        $minutes = self::pick([5, 6, 8, 10, 12, 15, 20]);
        $current = self::pick([20, 25, 30, 35, 40, 45, 50, 60]);  // meters per minute
        $distance = 2 * $minutes * $current;
        return [
            'prompt' => "$who is rowing up a river, against the current, at a steady speed through the water. Just as the boat passes under a bridge, $who's hat falls into the river and floats away with the current. $minutes minutes later $who notices, turns the boat around at once, and rows after the hat at the same steady speed through the water. $who catches up with the hat " . self::n($distance) . ' meters downstream from the bridge. How fast is the river flowing, in meters per minute?',
            'answer' => $current,
            'given' => ['kind' => 'hat', 'minutes' => $minutes, 'distance' => $distance],
        ];
    }

    public static function t_mean_median_max(): ?array {
        $kind = self::r(0, 3);
        $median = self::r(3, 14);
        $mean = $median + self::r(-2, 6);
        if ($mean < 4) {
            return null;
        }
        $sum = 5 * $mean;
        $given = ['mean' => $mean, 'median' => $median];
        if ($kind === 0) {
            // k, k, median, median + 1, and the largest
            $mode = self::r(1, $median - 1);
            $largest = $sum - 2 * $mode - 2 * $median - 1;
            if ($largest <= $median + 1) {
                return null;
            }
            return [
                'prompt' => "Five positive whole numbers have a mean of $mean and a median of $median, and their only mode is $mode (it appears more often than any other number). What is the largest possible value of the largest of the five numbers?",
                'answer' => $largest,
                'given' => $given + ['kind' => 'mode', 'mode' => $mode],
            ];
        }
        if ($kind === 1) {
            // 1, 2, median, median, and the largest
            $largest = $sum - 3 - 2 * $median;
            if ($largest <= $median) {
                return null;
            }
            return [
                'prompt' => "Five positive whole numbers have a mean of $mean and a median of $median, and their only mode is also $median (it appears more often than any other number). What is the largest possible value of the largest of the five numbers?",
                'answer' => $largest,
                'given' => $given + ['kind' => 'mode', 'mode' => $median],
            ];
        }
        if ($kind === 2) {
            // 1, 2, median, median + 1, and the largest
            $largest = $sum - 2 * $median - 4;
            if ($largest <= $median + 1) {
                return null;
            }
            return [
                'prompt' => "Five different positive whole numbers have a mean of $mean and a median of $median. What is the largest possible value of the largest of the five numbers?",
                'answer' => $largest,
                'given' => $given + ['kind' => 'different_largest'],
            ];
        }
        // median − 2, median − 1, median, and two numbers as close together as they can be
        $rest = $sum - 3 * $median + 3;
        $largest = intdiv($rest, 2) + 1;
        if ($rest - $largest <= $median) {
            return null;
        }
        return [
            'prompt' => "Five different positive whole numbers have a mean of $mean and a median of $median. What is the smallest possible value of the largest of the five numbers?",
            'answer' => $largest,
            'given' => $given + ['kind' => 'different_smallest'],
        ];
    }

    // ---------------------------------------------------------------- Level 18

    public static function t_inscribed_square(): ?array {
        $kind = self::r(0, 2);
        if ($kind === 0) {
            [$m, $n] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [2, 5], [3, 5]]);
            $scale = self::r(1, 5);
            [$a, $b, $side] = [$scale * $m * ($m + $n), $scale * $n * ($m + $n), $scale * $m * $n];
            if ($b > 60) {
                return null;
            }
            if (self::r(0, 1) === 0) {
                [$a, $b] = [$b, $a];
            }
            $start = "Triangle ABC has a right angle at C, with AC = $a cm and BC = $b cm. A square has one corner at C, two of its sides along AC and BC, and the opposite corner on side AB.";
            $given = ['kind' => 'corner', 'a' => $a, 'b' => $b];
            if (self::r(0, 1) === 0 || ($a * $b) % 2 !== 0) {
                return ['prompt' => "$start What is the area of the square, in square centimeters?", 'answer' => $side * $side, 'given' => $given + ['ask' => 'square']];
            }
            return ['prompt' => "$start What is the area of the part of the triangle that is outside the square, in square centimeters?", 'answer' => intdiv($a * $b, 2) - $side * $side, 'given' => $given + ['ask' => 'outside']];
        }
        if ($kind === 1) {
            [$a, $b, $c] = self::pick([[3, 4, 5], [6, 8, 10], [9, 12, 15], [12, 16, 20], [5, 12, 13], [15, 20, 25]]);
            if (self::r(0, 1) === 0) {
                [$a, $b] = [$b, $a];
            }
            [$top, $bottom] = [$a * $b * $c, $a * $b + $c * $c];
            $common = self::gcd($top, $bottom);
            if ($bottom === $common) {
                return null;
            }
            return [
                'prompt' => "Triangle ABC has a right angle at C, with AC = $a cm and BC = $b cm. A square is drawn inside the triangle with one whole side lying on AB and its other two corners on AC and BC. The side of the square is m/n cm, where m/n is a fraction in lowest terms. What is m + n?",
                'answer' => intdiv($top, $common) + intdiv($bottom, $common),
                'given' => ['kind' => 'hypotenuse', 'a' => $a, 'b' => $b],
            ];
        }
        $times = self::r(2, 4);
        $parts = self::r(2, 4);                                    // the height of the triangle is this many times the rectangle's
        $short = ($parts - 1) * self::r(1, 4);
        $height = $short * $parts;
        $base = intdiv($times * $short * $parts, $parts - 1);
        return [
            'prompt' => "In triangle ABC, the angles at A and B are both acute, AB = $base cm, and the height from C to side AB is $height cm. A rectangle is drawn inside the triangle with one side on AB and its other two corners on sides AC and BC. The rectangle's side on AB is $times times as long as its other side. What is the area of the rectangle, in square centimeters?",
            'answer' => $times * $short * $short,
            'given' => ['kind' => 'rectangle', 'base' => $base, 'height' => $height, 'times' => $times],
        ];
    }

    public static function t_card_orders(): ?array {
        $event = self::pick(['fixed', 'fixed', 'fixed', 'order', 'together', 'apart', 'odd_places', 'ends', 'no_neighbors']);
        $n = $event === 'no_neighbors' ? 4 : self::r(4, 6);
        $all = self::factorial($n);
        $start = "Cards numbered 1 to $n are shuffled and dealt in a row from left to right, with every order equally likely. " . ($event === 'fixed' ? 'Card 1 is in its own place when it is first from the left, card 2 when it is second, and so on. ' : '') . 'As a fraction, what is the probability that ';
        $given = ['event' => $event, 'n' => $n];
        switch ($event) {
            case 'fixed':
                $fixed = self::r(0, $n === 6 ? 1 : $n - 2);
                $deranged = [1, 0, 1, 2, 9, 44, 265][$n - $fixed];  // orders of that many cards with none in its own place
                $what = $fixed === 0 ? 'no card is in its own place' : 'exactly ' . self::count($fixed, 'card') . ' ' . ($fixed === 1 ? 'is in its own place' : 'are in their own places');
                return self::chance($start . "$what?", self::choose($n, $fixed) * $deranged, $all, $given + ['fixed' => $fixed]);
            case 'order':
                return self::chance($start . 'card 1 is somewhere to the left of card 2, and card 2 is somewhere to the left of card 3?', 1, 6, $given);
            case 'together':
                return self::chance($start . 'card 1 and card 2 are next to each other?', 2, $n, $given);
            case 'apart':
                return self::chance($start . 'card 1 and card 2 are not next to each other?', $n - 2, $n, $given);
            case 'odd_places':
                $odd = intdiv($n + 1, 2);
                return self::chance($start . 'every card with an odd number is in an odd-numbered place, counting places from the left?', self::factorial($odd) * self::factorial($n - $odd), $all, $given);
            case 'ends':
                return self::chance($start . 'the first card and the last card have numbers that add up to ' . ($n + 1) . '?', $n % 2 === 0 ? $n : $n - 1, $n * ($n - 1), $given);
            default:
                return self::chance($start . 'no two cards that are next to each other have numbers that differ by 1?', 2, 24, $given);
        }
    }

    public static function t_factor_sums(): ?array {
        $kind = self::r(0, 3);
        if ($kind === 3) {
            $n = self::r(5, 12);
            $squares = 1;
            foreach ([2, 3, 5, 7, 11] as $prime) {
                $squares *= intdiv(self::powerInFactorial($n, $prime), 2) + 1;
            }
            return [
                'prompt' => "The number $n! is the product of the whole numbers from 1 to $n. How many perfect squares, counting 1, are factors of $n!?",
                'answer' => $squares,
                'given' => ['kind' => 'squares', 'n' => $n],
            ];
        }
        $powers = [2 => self::r(1, 5), 3 => self::r(0, 3), 5 => self::r(0, 2), 7 => self::r(0, 1)];
        [$number, $factors, $primes] = [1, 1, 0];
        foreach ($powers as $prime => $power) {
            $number *= $prime ** $power;
            $factors *= $power + 1;
            $primes += $power > 0 ? 1 : 0;
        }
        if ($number < 60 || $number > 1500 || $primes < 2 || $factors < 8) {
            return null;
        }
        if ($kind === 0) {
            $which = self::pick(['all', 'odd', 'even']);
            $sum = 1;
            foreach ($powers as $prime => $power) {
                $sum *= $prime === 2 && $which === 'odd' ? 1 : intdiv($prime ** ($power + 1) - 1, $prime - 1) - ($prime === 2 && $which === 'even' ? 1 : 0);
            }
            if ($which === 'odd' && $sum < 13) {
                return null;
            }
            $question = [
                'all' => 'What is the sum of all the positive factors of ' . self::n($number) . ', counting 1 and ' . self::n($number) . ' itself?',
                'odd' => 'What is the sum of all the odd positive factors of ' . self::n($number) . '?',
                'even' => 'What is the sum of all the even positive factors of ' . self::n($number) . '?',
            ][$which];
            return ['prompt' => $question, 'answer' => $sum, 'given' => ['kind' => 'sum', 'number' => $number, 'which' => $which]];
        }
        if ($kind === 1) {
            if ($factors % 2 !== 0) {
                return null;                                       // a perfect square: its factors do not pair off
            }
            return [
                'prompt' => 'The product of all the positive factors of ' . self::n($number) . ', counting 1 and ' . self::n($number) . ' itself, is equal to ' . self::n($number) . ' raised to a whole-number power. What is that power?',
                'answer' => intdiv($factors, 2),
                'given' => ['kind' => 'product', 'number' => $number],
            ];
        }
        if ($primes !== 2 || $powers[3] === 0 || $number > 400) {
            return null;
        }
        return [
            'prompt' => "The product of all the positive factors of $number, counting 1 and $number itself, is written as a power of 2 times a power of 3. What is the sum of the two exponents?",
            'answer' => intdiv(($powers[2] + $powers[3]) * $factors, 2),
            'given' => ['kind' => 'product_powers', 'number' => $number],
        ];
    }

    public static function t_bored_cube(): ?array {
        $shape = self::pick(['tunnel', 'wide_tunnel', 'three_tunnels', 'corners', 'face_centers']);
        $ask = $shape === 'corners' ? 'surface' : self::pick(['left', 'surface', 'surface']);
        $n = self::pick(['tunnel' => [3, 5, 7], 'wide_tunnel' => [4, 6], 'three_tunnels' => [3, 5, 7], 'corners' => [3, 4, 5, 6], 'face_centers' => [3, 5, 7]][$shape]);
        $start = "A cube that is $n units long on each side is built from " . ($n ** 3) . ' unit cubes glued together.';
        switch ($shape) {
            case 'tunnel':
                $start .= " Then a straight tunnel is made through it by taking out the $n unit cubes that lie in a line from the center of the top face to the center of the bottom face.";
                [$left, $surface] = [$n ** 3 - $n, 6 * $n * $n - 2 + 4 * $n];
                break;
            case 'wide_tunnel':
                $start .= " Then a straight tunnel is made through it from the top face to the bottom face by taking out the 2 by 2 by $n block of unit cubes at the middle of the cube.";
                [$left, $surface] = [$n ** 3 - 4 * $n, 6 * $n * $n - 8 + 8 * $n];
                break;
            case 'three_tunnels':
                $start .= ' Then three straight tunnels are made through it: for each pair of opposite faces, the unit cubes that lie in a line from the center of one face to the center of the other are taken out. The three tunnels cross at the center of the cube.';
                [$left, $surface] = [$n ** 3 - (3 * $n - 2), 6 * ($n * $n - 1) + 12 * ($n - 1)];
                break;
            case 'corners':
                $start .= ' Then the 8 unit cubes at its corners are taken out.';
                [$left, $surface] = [$n ** 3 - 8, 6 * $n * $n];
                break;
            default:
                $start .= ' Then the unit cube at the center of each of its 6 faces is taken out.';
                [$left, $surface] = [$n ** 3 - 6, 6 * $n * $n + 24];
        }
        $inside = ['tunnel' => ', counting the walls inside the tunnel', 'wide_tunnel' => ', counting the walls inside the tunnel', 'three_tunnels' => ', counting the walls inside the tunnels', 'corners' => '', 'face_centers' => ', counting the walls and floors of the holes'][$shape];
        return [
            'prompt' => $ask === 'left' ? "$start How many unit cubes are left?" : "$start What is the surface area of the solid that is left, in square units$inside?",
            'answer' => $ask === 'left' ? $left : $surface,
            'given' => ['shape' => $shape, 'n' => $n, 'ask' => $ask],
        ];
    }

    public static function t_alternate_days(): ?array {
        $kind = self::r(0, 2);
        $workers = $kind === 2 ? 3 : 2;
        $who = self::names($workers);
        $days = [];
        while (count($days) < $workers) {
            $days = array_values(array_unique(array_merge($days, [self::pick([4, 5, 6, 8, 9, 10, 12, 15, 18, 20, 24, 30])])));
        }
        $whole = array_reduce($days, fn(int $carry, int $d): int => self::lcm($carry, $d), 1);
        if ($whole > 180) {
            return null;
        }
        $rates = array_map(fn(int $d): int => intdiv($whole, $d), $days);
        $rounds = intdiv($whole, array_sum($rates));
        $left = $whole - $rounds * array_sum($rates);
        $day = $rounds * $workers;
        $first = $rounds * $rates[0];                              // what the first worker gets done in all
        foreach ($rates as $at => $rate) {
            if ($left <= 0) {
                break;
            }
            $day++;
            $first += $at === 0 ? min($left, $rate) : 0;
            $left -= $rate;
        }
        [$job, $done] = self::pick([['paint a long fence', 'the fence is painted'], ['dig a trench', 'the trench is dug'], ['tile a large floor', 'the floor is tiled'], ['weed a field', 'the field is weeded'], ['sort a library', 'the library is sorted']]);
        if ($workers === 2) {
            $start = "Working alone, {$who[0]} could $job in {$days[0]} days, and {$who[1]} could do it in {$days[1]} days. They take turns instead, one person working each day at that person's usual rate: {$who[0]} on day 1, {$who[1]} on day 2, {$who[0]} on day 3, and so on, until $done.";
        } else {
            $start = "Working alone, {$who[0]} could $job in {$days[0]} days, {$who[1]} could do it in {$days[1]} days, and {$who[2]} could do it in {$days[2]} days. They take turns instead, one person working each day at that person's usual rate: {$who[0]} on day 1, {$who[1]} on day 2, {$who[2]} on day 3, {$who[0]} on day 4, and so on, until $done.";
        }
        $given = ['days' => $days];
        if ($kind === 1) {
            return self::chance("$start What fraction of the whole job does {$who[0]} do?", $first, $whole, $given + ['ask' => 'fraction']);
        }
        return ['prompt' => "$start What is the number of the day on which the job is finished?", 'answer' => $day, 'given' => $given + ['ask' => 'day']];
    }

    public static function t_arcs_and_angles(): ?array {
        $kind = self::r(0, 3);
        if ($kind === 0) {
            $total = self::pick([9, 10, 12, 15, 18, 20, 30, 36]);
            $p = self::r(1, intdiv($total, 3));
            $q = self::r($p + 1, intdiv($total, 2));
            $r = $total - $p - $q;
            if ($r <= $q || self::gcd(self::gcd($p, $q), $r) !== 1) {
                return null;
            }
            $parts = self::shuffled([$p, $q, $r]);
            $unit = intdiv(180, $total);
            $ask = self::pick(['largest', 'smallest', 'difference']);
            return [
                'prompt' => "Points A, B and C are on a circle and cut it into three arcs, AB, BC and CA, whose lengths are in the ratio {$parts[0]} : {$parts[1]} : {$parts[2]}. " . [
                    'largest' => 'How many degrees is the largest angle of triangle ABC?',
                    'smallest' => 'How many degrees is the smallest angle of triangle ABC?',
                    'difference' => 'How many degrees larger is the largest angle of triangle ABC than its smallest angle?',
                ][$ask],
                'answer' => ['largest' => $r * $unit, 'smallest' => $p * $unit, 'difference' => ($r - $p) * $unit][$ask],
                'given' => ['kind' => 'triangle', 'parts' => $parts, 'ask' => $ask],
            ];
        }
        if ($kind === 1 || $kind === 2) {
            $arcs = [2 * self::r(10, 70), 2 * self::r(10, 70), 2 * self::r(10, 70)];   // AB, BC, CD
            $arcs[] = 360 - array_sum($arcs);                                          // DA
            if ($arcs[3] < 20 || count(array_unique($arcs)) < 4) {
                return null;
            }
            $start = 'Points A, B, C and D lie in that order around a circle.';
            $given = ['arcs' => $arcs];
            if ($kind === 1) {
                $near = self::r(0, 1) === 0;
                $told = $near
                    ? "Arc AB measures {$arcs[0]}° and arc CD measures {$arcs[2]}°"
                    : "Arc BC measures {$arcs[1]}° and arc DA measures {$arcs[3]}°";
                return [
                    'prompt' => "$start $told (neither arc has any of the other points on it). Chords AC and BD cross at point P. An angle with its vertex on a circle and its sides along two chords measures half of the arc it cuts off. How many degrees is angle APB?",
                    'answer' => intdiv($arcs[0] + $arcs[2], 2),
                    'given' => $given + ['kind' => 'chords', 'told' => $near ? 'near' : 'far'],
                ];
            }
            $corner = self::r(0, 1);
            return [
                'prompt' => "$start Arc AB measures {$arcs[0]}°, arc BC measures {$arcs[1]}° and arc CD measures {$arcs[2]}° (none of these arcs has any of the other points on it). How many degrees is angle " . ['ABC', 'BCD'][$corner] . ' of quadrilateral ABCD?',
                'answer' => $corner === 0 ? intdiv($arcs[2] + $arcs[3], 2) : intdiv($arcs[3] + $arcs[0], 2),
                'given' => $given + ['kind' => 'quadrilateral', 'corner' => ['ABC', 'BCD'][$corner]],
            ];
        }
        $n = self::pick([8, 9, 10, 12]);
        $i = self::r(0, $n - 3);
        $j = self::r($i + 1, $n - 2);
        $k = self::r($j + 1, $n - 1);
        $across = $n - ($k - $i);                                  // the sides of the polygon on the arc the angle cuts off
        if (($j - $i === 1 && $k - $j === 1) || (180 * $across) % $n !== 0) {
            return null;
        }
        $letters = substr('ABCDEFGHIJKL', 0, $n);
        return [
            'prompt' => "$letters is a regular polygon with $n sides, its corners named in order. How many degrees is angle {$letters[$i]}{$letters[$j]}{$letters[$k]}?",
            'answer' => intdiv(180 * $across, $n),
            'given' => ['kind' => 'polygon', 'n' => $n, 'corners' => [$i, $j, $k]],
        ];
    }

    // ---------------------------------------------------------------- Level 19

    public static function t_telescoping_products(): ?array {
        $form = self::pick(['minus', 'plus', 'squares']);
        $factor = static fn(string $bottom): string => ['minus' => "(1 − 1/$bottom)", 'plus' => "(1 + 1/$bottom)", 'squares' => "(1 − 1/{$bottom}²)"][$form];
        if ($form !== 'minus' && self::r(0, 2) === 0) {
            // where does it stop?
            $last = $form === 'plus' ? 2 * self::r(8, 50) - 1 : self::r(8, 40);
            [$top, $bottom] = $form === 'plus' ? [$last + 1, 2] : [$last + 1, 2 * $last];
            $common = self::gcd($top, $bottom);
            $value = $bottom === $common ? (string)intdiv($top, $common) : intdiv($top, $common) . '/' . intdiv($bottom, $common);
            return [
                'prompt' => 'For what whole number n is ' . $factor('2') . ' × ' . $factor('3') . ' × ' . $factor('4') . ' × … × ' . $factor('n') . " = $value?",
                'answer' => $last,
                'given' => ['form' => $form, 'ask' => 'n', 'value' => [intdiv($top, $common), intdiv($bottom, $common)]],
            ];
        }
        $first = self::r(2, 6);
        $last = $first + self::r(8, 70);
        [$top, $bottom] = ['minus' => [$first - 1, $last], 'plus' => [$last + 1, $first], 'squares' => [($first - 1) * ($last + 1), $first * $last]][$form];
        $common = self::gcd($top, $bottom);
        [$top, $bottom] = [intdiv($top, $common), intdiv($bottom, $common)];
        $product = $factor((string)$first) . ' × ' . $factor((string)($first + 1)) . ' × ' . $factor((string)($first + 2)) . ' × … × ' . $factor((string)$last);
        $given = ['form' => $form, 'first' => $first, 'last' => $last];
        if ($bottom === 1) {
            return ['prompt' => "What is the value of the product $product?", 'answer' => $top, 'given' => $given + ['ask' => 'value']];
        }
        return ['prompt' => "The product $product is equal to m/n, a fraction in lowest terms. What is m + n?", 'answer' => $top + $bottom, 'given' => $given + ['ask' => 'm + n']];
    }

    public static function t_grid_point_probability(): ?array {
        $n = self::r(4, 8);
        $total = ($n + 1) ** 2;
        $start = "A point (x, y) is chosen at random from the $total points whose coordinates x and y are both whole numbers from 0 to $n, each point being equally likely. As a fraction, what is the probability that ";
        $event = self::pick(['below', 'below', 'near', 'far', 'even_less', 'closer']);
        $given = ['n' => $n, 'event' => $event];
        switch ($event) {
            case 'below':
                [$across, $up] = [self::r(2, $n), self::r(1, $n)];
                if ($across === $up || self::gcd($across, $up) !== 1) {
                    return null;
                }
                $count = 0;
                for ($x = 0; $x <= $n; $x++) {
                    $count += min($n + 1, intdiv($up * $x + $across - 1, $across));   // y = 0, 1, ... below up·x/across
                }
                return self::chance($start . "the point is below the line through (0, 0) and ($across, $up), and not on it?", $count, $total, $given + ['through' => [$across, $up]]);
            case 'near':
            case 'far':
                $radius = self::r(2, $n);
                $count = 0;
                for ($x = 0; $x <= $radius; $x++) {
                    for ($y = 0; $y * $y <= $radius * $radius - $x * $x; $y++) {
                        $count++;
                    }
                }
                return $event === 'near'
                    ? self::chance($start . "the point is at most $radius units from the point (0, 0)?", $count, $total, $given + ['radius' => $radius])
                    : self::chance($start . "the point is more than $radius units from the point (0, 0)?", $total - $count, $total, $given + ['radius' => $radius]);
            case 'even_less':
                $even = intdiv($n, 2) + 1;
                $odd = $n + 1 - $even;
                return self::chance($start . 'x + y is even and x is less than y?', self::choose($even, 2) + self::choose($odd, 2), $total, $given);
            default:
                [$a, $b] = [self::r(2, $n), self::r(2, $n)];
                $count = 0;
                for ($x = 0; $x <= $n; $x++) {
                    for ($y = 0; $y <= $n; $y++) {
                        $count += 2 * ($a * $x + $b * $y) < $a * $a + $b * $b ? 1 : 0;
                    }
                }
                if ($count < 4) {
                    return null;
                }
                return self::chance($start . "the point is closer to (0, 0) than to ($a, $b)?", $count, $total, $given + ['other' => [$a, $b]]);
        }
    }

    /** m => [the smallest, the largest] four-digit palindrome that m divides. */
    private const PALINDROMES = [
        4 => [2112, 8888], 6 => [2112, 8778], 8 => [2112, 8888], 9 => [1881, 9999], 12 => [2112, 8448], 15 => [5115, 5775],
        16 => [2112, 8448], 18 => [2772, 8118], 24 => [2112, 8448], 25 => [5225, 5775], 36 => [2772, 6336], 55 => [5005, 5995],
    ];

    public static function t_smallest_largest(): ?array {
        $kind = self::r(0, 3);
        if ($kind <= 1) {
            $least = 5 * self::r(2, 25);
            $zeros = self::powerInFactorial($least, 5);
            return [
                'prompt' => 'The number n! is the product of the whole numbers from 1 to n. What is the ' . ['smallest', 'largest'][$kind] . " whole number n for which n! ends in exactly " . self::count($zeros, 'zero') . '?',
                'answer' => $least + 4 * $kind,
                'given' => ['kind' => 'zeros', 'zeros' => $zeros, 'which' => ['smallest', 'largest'][$kind]],
            ];
        }
        if ($kind === 2) {
            [$p, $q] = self::pick([[2, 3], [3, 2], [2, 5], [5, 2], [3, 5], [5, 3]]);
            $square = self::pick(['times', 'over']);
            $cube = self::pick(['times', 'over']);
            // N = p^3 × q^b: the square asks for b even, the cube for b + 1 or b − 1 a multiple of 3
            $number = $p ** 3 * $q ** ($cube === 'times' ? 2 : 4);
            $say = static fn(string $how, int $prime): string => $how === 'times' ? "$prime × N" : "N ÷ $prime";
            return [
                'prompt' => 'N is the smallest positive whole number for which ' . $say($square, $p) . ' is a perfect square and ' . $say($cube, $q) . ' is a perfect cube. What is N?',
                'answer' => $number,
                'given' => ['kind' => 'powers', 'square' => [$square, $p], 'cube' => [$cube, $q]],
            ];
        }
        $divisor = self::pick(array_keys(self::PALINDROMES));
        $which = self::r(0, 1);
        return [
            'prompt' => 'A palindrome is a number that reads the same forwards and backwards, like 3,773. What is the ' . ['smallest', 'largest'][$which] . " four-digit palindrome that is divisible by $divisor?",
            'answer' => self::PALINDROMES[$divisor][$which],
            'given' => ['kind' => 'palindrome', 'divisor' => $divisor, 'which' => ['smallest', 'largest'][$which]],
        ];
    }

    public static function t_stairs_recursion(): ?array {
        $kind = self::pick(['stairs', 'stairs', 'wet', 'dominoes', 'flips', 'letters']);
        [$who] = self::names(1);
        // $ways($n, $strides): the orders of strides that add up to n
        $ways = static function (int $n, array $strides): int {
            $count = [0 => 1];
            for ($i = 1; $i <= $n; $i++) {
                $count[$i] = 0;
                foreach ($strides as $stride) {
                    $count[$i] += $count[$i - $stride] ?? 0;
                }
            }
            return $count[$n];
        };
        switch ($kind) {
            case 'stairs':
                $strides = self::pick([[1, 2], [1, 2, 3], [1, 3], [2, 3]]);
                $n = self::r(['1,2' => 7, '1,2,3' => 5, '1,3' => 7, '2,3' => 9][implode(',', $strides)], ['1,2' => 12, '1,2,3' => 9, '1,3' => 12, '2,3' => 15][implode(',', $strides)]);
                $said = count($strides) === 3 ? '1 step, 2 steps or 3 steps' : ($strides[0] === 1 ? "1 step or {$strides[1]} steps" : '2 steps or 3 steps');
                return [
                    'prompt' => "$who climbs a staircase of $n steps, going up $said with each stride and ending exactly on the top step. Two ways of climbing are different unless they are made of the same strides in the same order. In how many different ways can $who climb the staircase?",
                    'answer' => $ways($n, $strides),
                    'given' => ['kind' => $kind, 'n' => $n, 'strides' => $strides],
                ];
            case 'wet':
                $n = self::r(8, 12);
                $wet = self::r(3, $n - 2);
                return [
                    'prompt' => "$who climbs a staircase of $n steps, going up 1 step or 2 steps with each stride and ending exactly on the top step. The " . self::ordinal($wet) . " step from the bottom has wet paint on it, so $who must not land on it. Two ways of climbing are different unless they are made of the same strides in the same order. In how many different ways can $who climb the staircase?",
                    'answer' => $ways($wet - 1, [1, 2]) * $ways($n - $wet - 1, [1, 2]),
                    'given' => ['kind' => $kind, 'n' => $n, 'wet' => $wet],
                ];
            case 'dominoes':
                $n = self::r(6, 11);
                return [
                    'prompt' => "A rectangle that is 2 units by $n units is to be covered exactly by $n dominoes, each 1 unit by 2 units, with no overlaps. The rectangle stays where it is, so two ways of covering it are different unless every domino is in the same place in both. In how many different ways can the rectangle be covered?",
                    'answer' => $ways($n, [1, 2]),
                    'given' => ['kind' => $kind, 'n' => $n],
                ];
            case 'flips':
                $n = self::r(6, 11);
                return [
                    'prompt' => "A coin is flipped $n times, and the result of each flip, heads or tails, is written down in order. How many of the possible lists of $n results have no two heads in a row?",
                    'answer' => $ways($n + 1, [1, 2]),
                    'given' => ['kind' => $kind, 'n' => $n],
                ];
            default:
                $n = self::r(5, 10);
                [$before, $count] = [2, 4];                        // strings of 1 letter, of 2 letters
                for ($i = 3; $i <= $n; $i++) {
                    [$before, $count] = [$count, $count + $before];
                }
                return [
                    'prompt' => "How many strings of $n letters, each letter an A or a B, never have the same letter three times in a row?",
                    'answer' => $count,
                    'given' => ['kind' => $kind, 'n' => $n],
                ];
        }
    }

    public static function t_circle_square_areas(): ?array {
        $shape = self::pick(['lens', 'exactly_one', 'four_quarters', 'around', 'petals', 'segment', 'between']);
        $half = self::r(1, 10);
        $side = 2 * $half;
        $square = "ABCD is a square with sides of $side cm.";
        $quarters = "$square A quarter circle with center A is drawn inside the square from B to D, and a quarter circle with center C is drawn inside the square from B to D.";
        // [the figure, the region, a, b, whether the area is aπ − b (or b − aπ)]
        [$figure, $region, $a, $b, $piFirst] = [
            'lens' => [$quarters, 'the region that is inside both quarter circles', 2 * $half * $half, $side * $side, true],
            'exactly_one' => [$quarters, 'the part of the square that is inside exactly one of the two quarter circles', 2 * $half * $half, 2 * $side * $side, false],
            'four_quarters' => ["$square Four quarter circles of radius $half cm are drawn inside the square, one with its center at each corner of the square.", 'the part of the square that is outside all four quarter circles', $half * $half, $side * $side, false],
            'around' => ["A square with sides of $side cm has all four of its corners on a circle.", 'the region that is inside the circle but outside the square', 2 * $half * $half, $side * $side, true],
            'petals' => ["$square Four semicircles are drawn inside the square, one on each side of the square, with that side as its diameter.", 'the part of the square that is inside two of the semicircles at once', 2 * $half * $half, $side * $side, true],
            'segment' => ["A and B are points on a circle with center O and radius $side cm, and angle AOB is a right angle.", 'the region between the chord AB and the shorter arc AB', $half * $half, 2 * $half * $half, true],
            'between' => ["A square has all four of its corners on a circle of radius $side cm, and a smaller circle is drawn inside the square so that it touches all four sides of the square.", 'the region that is inside the square but outside the smaller circle', 2 * $half * $half, 2 * $side * $side, false],
        ][$shape];
        return [
            'prompt' => "$figure The area of $region, in square centimeters, can be written as " . ($piFirst ? 'aπ − b' : 'b − aπ') . ', where a and b are positive whole numbers. What is a + b?',
            'answer' => $a + $b,
            'given' => ['shape' => $shape, 'size' => $side, 'a' => $a, 'b' => $b, 'pi_first' => $piFirst],
        ];
    }

    /** @var ?array<int,int[]> [slow, middle, fast, the average] for three legs of the same length */
    private static ?array $threeSpeeds = null;

    /** @var ?array<int,int[]> [laps, the speed so far, the average wanted, the speed needed on the last lap] */
    private static ?array $lastLaps = null;

    public static function t_average_speeds(): ?array {
        $kind = self::r(0, 2);
        [$who] = self::names(1);
        if ($kind === 0) {
            if (self::$threeSpeeds === null) {
                self::$threeSpeeds = [];
                $speeds = [6, 8, 9, 10, 12, 15, 16, 18, 20, 24, 25, 27, 30, 36, 40, 42, 45, 48];
                foreach ($speeds as $u) {
                    foreach ($speeds as $v) {
                        foreach ($speeds as $w) {
                            if ($u < $v && $v < $w && $u <= 20 && $w <= 4 * $u && (3 * $u * $v * $w) % ($u * $v + $v * $w + $u * $w) === 0) {
                                self::$threeSpeeds[] = [$u, $v, $w, intdiv(3 * $u * $v * $w, $u * $v + $v * $w + $u * $w)];
                            }
                        }
                    }
                }
            }
            [$up, $flat, $down, $average] = self::pick(self::$threeSpeeds);
            return [
                'prompt' => "$who's bike ride has three parts of exactly the same length: an uphill part, ridden at $up km per hour, a flat part, ridden at $flat km per hour, and a downhill part, ridden at $down km per hour. What is $who's average speed for the whole ride, in km per hour?",
                'answer' => $average,
                'given' => ['kind' => 'three', 'speeds' => [$up, $flat, $down]],
            ];
        }
        if ($kind === 1) {
            [$thing, $own, $push, $unit] = self::pick([
                ['plane', [100, 150, 200, 240, 250, 300, 400, 500], 'wind', 'miles per hour'],
                ['boat', [8, 9, 12, 16, 18, 20, 25, 27, 32, 36], 'current', 'km per hour'],
            ]);
            $speed = self::pick($own);
            $drift = self::r(2, intdiv($speed, 2));
            if (($drift * $drift) % $speed !== 0) {
                return null;
            }
            $start = $thing === 'plane'
                ? "A plane flies at $speed miles per hour in still air. It flies from one city straight to another against a steady wind of $drift miles per hour, and at once flies back along the same route with the same wind behind it."
                : "A boat travels at $speed km per hour in still water. It goes up a river from one town to another against a steady current of $drift km per hour, and at once comes back down the same stretch of river with the current.";
            return [
                'prompt' => "$start What is the $thing's average speed for the whole round trip, in $unit?",
                'answer' => intdiv($speed * $speed - $drift * $drift, $speed),
                'given' => ['kind' => 'round_trip', 'speed' => $speed, 'drift' => $drift],
            ];
        }
        if (self::$lastLaps === null) {
            self::$lastLaps = [];
            foreach ([3, 4, 5, 6] as $laps) {
                for ($soFar = 40; $soFar <= 120; $soFar += 4) {
                    for ($wanted = $soFar + 2; $wanted <= 150; $wanted += 2) {
                        $bottom = $laps * $soFar - ($laps - 1) * $wanted;
                        if ($bottom > 0 && ($soFar * $wanted) % $bottom === 0 && intdiv($soFar * $wanted, $bottom) <= 240) {
                            self::$lastLaps[] = [$laps, $soFar, $wanted, intdiv($soFar * $wanted, $bottom)];
                        }
                    }
                }
            }
        }
        [$laps, $soFar, $wanted, $needed] = self::pick(self::$lastLaps);
        return [
            'prompt' => "A test driver is to drive $laps laps of a track. The driver's average speed for the first " . ($laps - 1) . " laps is $soFar km per hour. What must the driver's average speed be on the last lap, in km per hour, so that the average speed for all $laps laps is $wanted km per hour?",
            'answer' => $needed,
            'given' => ['kind' => 'last_lap', 'laps' => $laps, 'so_far' => $soFar, 'wanted' => $wanted],
        ];
    }

    // ---------------------------------------------------------------- Level 20

    public static function t_trapezoid_diagonals(): ?array {
        if (self::r(0, 1) === 0) {
            [$p, $q] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [2, 5], [3, 5], [4, 5]]);
            if (self::r(0, 1) === 0) {
                [$p, $q] = [$q, $p];
            }
            $unit = self::r(1, 4);
            $k = self::r(1, 6);
            $areas = ['APB' => $p * $p * $k, 'BPC' => $p * $q * $k, 'CPD' => $q * $q * $k, 'ABCD' => ($p + $q) ** 2 * $k];
            [$told, $asked] = self::pick([['APB', 'ABCD'], ['APB', 'BPC'], ['BPC', 'ABCD'], ['ABCD', 'CPD'], ['CPD', 'APB'], ['BPC', 'CPD']]);
            $name = static fn(string $shape): string => $shape === 'ABCD' ? 'the trapezoid' : "triangle $shape";
            return [
                'prompt' => 'In trapezoid ABCD, sides AB and CD are parallel, with AB = ' . ($p * $unit) . ' cm and CD = ' . ($q * $unit) . ' cm. The diagonals AC and BD cross at point P. The area of ' . $name($told) . " is {$areas[$told]} square centimeters. What is the area of " . $name($asked) . ', in square centimeters?',
                'answer' => $areas[$asked],
                'given' => ['kind' => 'trapezoid', 'ab' => $p * $unit, 'cd' => $q * $unit, 'told' => $told, 'area' => $areas[$told], 'asked' => $asked],
            ];
        }
        [$near, $far] = [self::r(1, 5), self::r(1, 5)];          // BM and MC
        if (self::gcd($near, $far) !== 1) {
            return null;
        }
        $unit = self::r(1, 3);
        $start = 'In parallelogram ABCD, point M is on side BC with BM = ' . ($near * $unit) . ' cm and MC = ' . ($far * $unit) . ' cm. Segment AM crosses diagonal BD at point P.';
        $given = ['kind' => 'parallelogram', 'bm' => $near * $unit, 'mc' => $far * $unit];
        $ask = self::r(0, 3);
        if ($ask === 0) {
            $times = self::r(1, 6);
            return [
                'prompt' => "$start The diagonal BD is " . ((2 * $near + $far) * $times) . ' cm long. How many centimeters long is BP?',
                'answer' => $near * $times,
                'given' => $given + ['told' => 'BD', 'value' => (2 * $near + $far) * $times, 'asked' => 'BP'],
            ];
        }
        $k = self::r(1, 3);
        $areas = ['ABCD' => 2 * (2 * $near + $far) * ($near + $far) * $k, 'BPM' => $near * $near * $k, 'ABP' => $near * ($near + $far) * $k, 'APD' => ($near + $far) ** 2 * $k];
        $areas['PMCD'] = intdiv($areas['ABCD'], 2) - $areas['BPM'];
        [$told, $asked] = [1 => ['ABCD', 'BPM'], 2 => ['BPM', 'ABCD'], 3 => ['ABCD', 'PMCD']][$ask];
        $name = static fn(string $shape): string => ['ABCD' => 'the parallelogram', 'BPM' => 'triangle BPM', 'PMCD' => 'quadrilateral PMCD'][$shape];
        return [
            'prompt' => "$start The area of " . $name($told) . " is {$areas[$told]} square centimeters. What is the area of " . $name($asked) . ', in square centimeters?',
            'answer' => $areas[$asked],
            'given' => $given + ['told' => $told, 'value' => $areas[$told], 'asked' => $asked],
        ];
    }

    /** Rings of beads: [beads, how many are red (null: any number), whether a ring may be flipped over, how many rings]. */
    private const RINGS = [
        [5, 2, false, 2], [6, 2, false, 3], [6, 3, false, 4], [7, 2, false, 3], [7, 3, false, 5], [8, 2, false, 4], [8, 3, false, 7],
        [4, null, false, 6], [5, null, false, 8], [6, null, false, 14],
        [6, 3, true, 3], [7, 3, true, 4], [8, 3, true, 5], [8, 4, true, 8], [6, null, true, 13],
    ];

    /** Grids of squares with some shaded: [squares on a side, how many are shaded, how many shadings]. */
    private const SHADINGS = [[3, 2, 10], [3, 3, 22], [4, 2, 32], [3, 4, 34]];

    /** Cubes with painted faces: what is painted => how many cubes. */
    private const CUBES = ['2 red' => 2, '3 red' => 2, '4 red' => 2, 'any' => 10, 'three colors' => 6];

    public static function t_rotations_counting(): ?array {
        $kind = self::pick(['table', 'table', 'ring', 'ring', 'cube', 'grid']);
        if ($kind === 'table') {
            $same = 'Two seatings are the same if every person has the same neighbor on the left and the same neighbor on the right in both.';
            $how = self::pick(['together', 'apart', 'three', 'alternate']);
            $words = [2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight'];
            if ($how === 'alternate') {
                $each = self::r(2, 4);
                $word = strtolower($words[$each]);
                return [
                    'prompt' => ucfirst($word) . " boys and $word girls sit down at a round table with " . (2 * $each) . " chairs. $same In how many different seatings is no boy next to another boy and no girl next to another girl?",
                    'answer' => self::factorial($each - 1) * self::factorial($each),
                    'given' => ['kind' => $kind, 'how' => $how, 'n' => 2 * $each],
                ];
            }
            $n = self::r(5, 7);
            $who = self::names(3);
            $start = "{$words[$n]} people sit down at a round table with $n chairs. $same";
            $given = ['kind' => $kind, 'how' => $how, 'n' => $n];
            if ($how === 'together') {
                return ['prompt' => "$start {$who[0]} and {$who[1]} are two of the people. In how many different seatings do {$who[0]} and {$who[1]} sit next to each other?", 'answer' => 2 * self::factorial($n - 2), 'given' => $given];
            }
            if ($how === 'apart') {
                return ['prompt' => "$start {$who[0]} and {$who[1]} are two of the people. In how many different seatings do {$who[0]} and {$who[1]} not sit next to each other?", 'answer' => ($n - 3) * self::factorial($n - 2), 'given' => $given];
            }
            return ['prompt' => "$start {$who[0]}, {$who[1]} and {$who[2]} are three of the people. In how many different seatings do these three sit in three chairs in a row, in any order?", 'answer' => 6 * self::factorial($n - 3), 'given' => $given];
        }
        if ($kind === 'ring') {
            [$beads, $red, $flip, $rings] = self::pick(self::RINGS);
            $made = $red === null ? "A ring of $beads beads is made, and each bead is either red or blue (they may all be one color)." : "A ring of $beads beads is made from $red red beads and " . ($beads - $red) . ' blue beads.';
            $same = $flip
                ? 'Two rings are the same if one can be turned around, or flipped over, to look exactly like the other.'
                : 'Two rings are the same if one can be turned around to look exactly like the other; flipping a ring over is not allowed.';
            return [
                'prompt' => "$made $same How many different rings are possible?",
                'answer' => $rings,
                'given' => ['kind' => $kind, 'beads' => $beads, 'red' => $red, 'flip' => $flip],
            ];
        }
        if ($kind === 'cube') {
            $paint = self::pick(array_keys(self::CUBES));
            $painted = [
                '2 red' => 'Each face of a cube is painted red or blue, so that exactly 2 faces are red.',
                '3 red' => 'Each face of a cube is painted red or blue, so that exactly 3 faces are red.',
                '4 red' => 'Each face of a cube is painted red or blue, so that exactly 4 faces are red.',
                'any' => 'Each face of a cube is painted red or blue (the faces may all be one color).',
                'three colors' => 'The faces of a cube are painted so that 2 faces are red, 2 are blue and 2 are green.',
            ][$paint];
            return [
                'prompt' => "$painted Two painted cubes are the same if one can be turned to look exactly like the other. How many different painted cubes are possible?",
                'answer' => self::CUBES[$paint],
                'given' => ['kind' => $kind, 'paint' => $paint],
            ];
        }
        [$side, $shaded, $shadings] = self::pick(self::SHADINGS);
        return [
            'prompt' => "A $side by $side grid is made of " . ($side * $side) . " small squares, and exactly $shaded of the small squares are shaded. Two shadings are the same if the grid can be rotated, without flipping it over, so that one looks exactly like the other. How many different shadings are possible?",
            'answer' => $shadings,
            'given' => ['kind' => $kind, 'side' => $side, 'shaded' => $shaded],
        ];
    }

    private static function powerMod(int $base, int $exponent, int $modulus): int {
        $result = 1;
        for ($base %= $modulus; $exponent > 0; $exponent >>= 1, $base = ($base * $base) % $modulus) {
            if ($exponent & 1) {
                $result = ($result * $base) % $modulus;
            }
        }
        return $result;
    }

    public static function t_number_theory_capstone(): ?array {
        $kind = self::r(0, 2);
        if ($kind === 0) {
            $n = self::r(10, 99);
            $divisor = self::pick([5, 6, 7, 8, 9, 10, 12, 14, 15, 18, 20, 21, 24, 25, 36, 40]);
            // every factorial from some point on is a multiple of the divisor
            [$sum, $factorial] = [0, 1];
            for ($i = 1; $i <= $n; $i++) {
                $factorial *= $i;
                if ($factorial % $divisor === 0) {
                    break;
                }
                $sum += $factorial;
            }
            return [
                'prompt' => "The number n! is the product of the whole numbers from 1 to n. What is the remainder when 1! + 2! + 3! + … + $n! is divided by $divisor?",
                'answer' => $sum % $divisor,
                'given' => ['kind' => 'factorials', 'n' => $n, 'divisor' => $divisor],
            ];
        }
        if ($kind === 1) {
            if (self::r(0, 2) === 0) {
                $first = self::r(11, 45);
                $last = $first + self::r(20, 50);
                $twos = self::powerInFactorial($last, 2) - self::powerInFactorial($first - 1, 2);
                $fives = self::powerInFactorial($last, 5) - self::powerInFactorial($first - 1, 5);
                return [
                    'prompt' => "The product $first × " . ($first + 1) . ' × ' . ($first + 2) . " × … × $last of all the whole numbers from $first to $last is written out as one whole number. How many zeros are at the end of it?",
                    'answer' => min($twos, $fives),
                    'given' => ['kind' => 'zeros', 'first' => $first, 'step' => 1, 'last' => $last],
                ];
            }
            $step = self::pick([2, 4, 5, 5, 6, 10, 15, 25, 25]);
            $n = self::r(10, 40);
            $twos = $n * self::powerIn($step, 2) + self::powerInFactorial($n, 2);
            $fives = $n * self::powerIn($step, 5) + self::powerInFactorial($n, 5);
            return [
                'prompt' => "The product $step × " . (2 * $step) . ' × ' . (3 * $step) . ' × … × ' . self::n($n * $step) . " of the first $n positive multiples of $step is written out as one whole number. How many zeros are at the end of it?",
                'answer' => min($twos, $fives),
                'given' => ['kind' => 'zeros', 'first' => $step, 'step' => $step, 'last' => $n * $step],
            ];
        }
        $modulus = self::pick([5, 7, 9, 11, 13]);
        [$a, $b] = [self::r(2, 9), self::r(2, 9)];
        [$e, $f] = [self::pick([40, 50, 60, 75, 99, 100, 101, 150, 200, 250, 500, 999]), self::r(20, 120)];
        if ($a === $b || $a % $modulus === 0 || $b % $modulus === 0) {
            return null;
        }
        return [
            'prompt' => "What is the remainder when $a" . self::sup($e) . " + $b" . self::sup($f) . " is divided by $modulus?",
            'answer' => (self::powerMod($a, $e, $modulus) + self::powerMod($b, $f, $modulus)) % $modulus,
            'given' => ['kind' => 'powers', 'terms' => [[$a, $e], [$b, $f]], 'modulus' => $modulus],
        ];
    }

    public static function t_probability_capstone(): ?array {
        $kind = self::pick(['length', 'lead', 'lead', 'line', 'line', 'plane']);
        if ($kind === 'length' || $kind === 'lead') {
            $wins = self::r(3, 4);
            [$one, $other] = self::shuffled(self::pick([['Hawks', 'Owls'], ['Lions', 'Bears'], ['Comets', 'Rockets'], ['Sharks', 'Otters']]));
            $start = "The $one and the $other play a series of games. Each team is equally likely to win each game, there are no ties, and the series ends as soon as one team has won $wins games.";
            if ($kind === 'length') {
                $games = self::r($wins, 2 * $wins - 1);
                return self::chance("$start As a fraction, what is the probability that the series lasts exactly $games games?", 2 * self::choose($games - 1, $wins - 1), 2 ** $games, ['kind' => $kind, 'wins' => $wins, 'games' => $games]);
            }
            [$won, $lost] = [self::r(0, $wins - 1), self::r(0, $wins - 1)];
            [$need, $spare] = [$wins - $won, $wins - $lost];       // the wins still needed, and the losses that would end it
            if ($won === $lost || $need < 2 || $spare < 2) {
                return null;
            }
            $top = 0;
            for ($j = 0; $j < $spare; $j++) {
                $top += self::choose($need - 1 + $j, $j) * 2 ** ($spare - 1 - $j);
            }
            return self::chance("$start So far the $one have won " . self::count($won, 'game') . " and the $other have won " . self::count($lost, 'game') . ". As a fraction, what is the probability that the $one win the series?", $top, 2 ** ($need + $spare - 1), ['kind' => $kind, 'wins' => $wins, 'won' => $won, 'lost' => $lost]);
        }
        if ($kind === 'line') {
            $start = 'A bug starts at 0 on a number line. Every second it moves 1 unit to the right or 1 unit to the left, each with probability 1/2.';
            $ask = self::r(0, 2);
            if ($ask === 0) {
                $moves = self::pick([4, 6, 8]);
                return self::chance("$start As a fraction, what is the probability that after $moves moves the bug is back at 0?", self::choose($moves, intdiv($moves, 2)), 2 ** $moves, ['kind' => $kind, 'ask' => 'at', 'moves' => $moves, 'place' => 0]);
            }
            if ($ask === 1) {
                $moves = self::r(4, 8);
                $place = self::pick($moves % 2 === 0 ? [2, 4] : [1, 3]);
                return self::chance("$start As a fraction, what is the probability that after $moves moves the bug is at the number $place?", self::choose($moves, intdiv($moves + $place, 2)), 2 ** $moves, ['kind' => $kind, 'ask' => 'at', 'moves' => $moves, 'place' => $place]);
            }
            $moves = self::r(4, 8);
            return self::chance("$start As a fraction, what is the probability that the bug is never at a negative number at any time during its first $moves moves?", self::choose($moves, intdiv($moves, 2)), 2 ** $moves, ['kind' => $kind, 'ask' => 'never_negative', 'moves' => $moves]);
        }
        $moves = self::pick([2, 4, 6]);
        return self::chance("A bug starts at the point (0, 0). Every second it moves 1 unit up, down, left or right, each with probability 1/4. As a fraction, what is the probability that after $moves moves the bug is back at (0, 0)?", self::choose($moves, intdiv($moves, 2)) ** 2, 4 ** $moves, ['kind' => $kind, 'moves' => $moves]);
    }

    public static function t_algebra_capstone(): ?array {
        $kind = self::r(0, 2);
        if ($kind === 0) {
            $inlet = self::r(4, 12);
            [$drainA, $drainB] = [self::r(1, 5), self::r(1, 5)];
            if ($drainA === $drainB || $inlet - $drainA - $drainB < 1) {
                return null;
            }
            $tank = self::lcm(self::lcm($inlet - $drainA, $inlet - $drainB), self::lcm($inlet - $drainA - $drainB, $inlet));
            if ($tank > 150) {
                return null;
            }
            [$withA, $withB, $withBoth] = [intdiv($tank, $inlet - $drainA), intdiv($tank, $inlet - $drainB), intdiv($tank, $inlet - $drainA - $drainB)];
            return [
                'prompt' => "A tank has one inlet pipe and two drain pipes, A and B, and each pipe runs at its own steady rate. Starting empty, the tank fills in $withA hours when the inlet and drain A are open, in $withB hours when the inlet and drain B are open, and in $withBoth hours when all three pipes are open. How many hours does the inlet take to fill the empty tank when both drains are closed?",
                'answer' => intdiv($tank, $inlet),
                'given' => ['kind' => 'tank', 'with_a' => $withA, 'with_b' => $withB, 'with_both' => $withBoth],
            ];
        }
        $who = self::names(2);
        if ($kind === 1) {
            $ratios = [[1, 1], [1, 2], [2, 1], [1, 3], [3, 1], [2, 3], [3, 2], [3, 4], [4, 3], [1, 4], [3, 5], [5, 3], [2, 5], [5, 2]];
            [$p, $q] = self::pick($ratios);
            [$r, $s] = self::pick($ratios);
            if ($r * ($p + $q) <= $p * ($r + $s)) {
                return null;
            }
            $total = self::lcm($p + $q, $r + $s) * self::r(1, 8);
            if ($total < 40 || $total > 300) {
                return null;
            }
            $low = intdiv($p * $total, $p + $q);
            $high = intdiv($r * $total, $r + $s);
            if ($high - $low < 4) {
                return null;
            }
            $gives = self::r(2, $high - $low - 2);
            $gets = $high - $low - $gives;
            $has = $low + $gives;
            $thing = self::pick(['trading cards', 'marbles', 'stickers', 'stamps']);
            $start = "{$who[0]} and {$who[1]} each have some $thing. If {$who[0]} gave $gives of them to {$who[1]}, then the ratio of {$who[0]}'s $thing to {$who[1]}'s would be $p : $q. If instead {$who[1]} gave $gets of them to {$who[0]}, then the ratio of {$who[0]}'s $thing to {$who[1]}'s would be $r : $s.";
            $given = ['kind' => 'gifts', 'gives' => $gives, 'first' => [$p, $q], 'gets' => $gets, 'second' => [$r, $s]];
            if (self::r(0, 1) === 0) {
                return ['prompt' => "$start How many $thing does {$who[0]} have?", 'answer' => $has, 'given' => $given + ['ask' => 'first']];
            }
            return ['prompt' => "$start How many $thing does {$who[1]} have?", 'answer' => $total - $has, 'given' => $given + ['ask' => 'second']];
        }
        $each = self::r(3, 6);
        $counts = [self::r(1, $each - 1), self::r(1, $each - 1), self::r(1, $each - 1)];
        if (count(array_unique($counts)) === 1) {
            return null;
        }
        $prices = [self::r(2, 15), self::r(2, 15), self::r(2, 15)];
        if (count(array_unique($prices)) < 3) {
            return null;
        }
        $others = array_map(fn(int $c): int => $each - $c, $counts);
        $cost = static fn(array $c): int => $c[0] * $prices[0] + $c[1] * $prices[1] + $c[2] * $prices[2];
        [$a, $b, $c] = self::pick([['mug', 'cap', 'poster'], ['kite', 'puzzle', 'ball'], ['candle', 'basket', 'bowl']]);
        $list = static fn(array $n): string => self::count($n[0], $a) . ', ' . self::count($n[1], $b) . ' and ' . self::count($n[2], $c);
        return [
            'prompt' => 'At a craft fair, ' . $list($counts) . ' cost $' . self::n($cost($counts)) . ' in all, and ' . $list($others) . ' cost $' . self::n($cost($others)) . " in all. How many dollars do 1 $a, 1 $b and 1 $c cost together?",
            'answer' => array_sum($prices),
            'given' => ['kind' => 'one_of_each', 'first' => $counts, 'first_cost' => $cost($counts), 'second' => $others, 'second_cost' => $cost($others)],
        ];
    }

    public static function t_solid_capstone(): ?array {
        $kind = self::r(0, 2);
        if ($kind === 0) {
            $a = self::r(2, 8);
            $b = self::r($a + 1, 11);
            $c = self::r($b + 1, 14);
            $ask = self::pick(['volume', 'volume', 'edges', 'longest']);
            $faces = self::shuffled([$a * $b, $b * $c, $a * $c]);
            return [
                'prompt' => "Three faces of a box (a rectangular prism) that meet at one corner have areas of {$faces[0]}, {$faces[1]} and {$faces[2]} square centimeters. " . [
                    'volume' => 'What is the volume of the box, in cubic centimeters?',
                    'edges' => 'What is the sum of the lengths of all 12 edges of the box, in centimeters?',
                    'longest' => 'How many centimeters long is the longest edge of the box?',
                ][$ask],
                'answer' => ['volume' => $a * $b * $c, 'edges' => 4 * ($a + $b + $c), 'longest' => $c][$ask],
                'given' => ['kind' => 'faces', 'faces' => $faces, 'ask' => $ask],
            ];
        }
        if ($kind === 1) {
            $wider = self::r(0, 1) === 0;
            $radius = self::pick($wider ? [20, 25, 40, 50, 100] : [10, 20, 25, 40, 50]);
            $height = self::pick($wider ? [20, 25, 36, 40, 50, 52, 60, 64, 68, 75, 80, 84] : [20, 25, 28, 40, 44, 50, 60, 75, 76, 92, 100]);
            $new = ($wider ? 100 + $radius : 100 - $radius) ** 2 * ($wider ? 100 - $height : 100 + $height);
            if ($new % 10000 !== 0) {
                return null;
            }
            return [
                'prompt' => "A new cylinder has a radius that is $radius% " . ($wider ? 'greater' : 'less') . " than the radius of an old cylinder, and a height that is $height% " . ($wider ? 'less' : 'greater') . ' than the height of the old cylinder. The volume of the new cylinder is what percent of the volume of the old cylinder?',
                'answer' => intdiv($new, 10000),
                'given' => ['kind' => 'cylinder', 'radius' => $wider ? $radius : -$radius, 'height' => $wider ? -$height : $height],
            ];
        }
        [$m, $n] = self::pick([[1, 2], [2, 3], [3, 4], [1, 3], [2, 5], [3, 5], [4, 5]]);
        $weight = self::r(1, 4);
        $paint = 10 * self::r(2, 12);
        if ($weight * $n ** 3 > 600) {
            return null;
        }
        [$light, $heavy, $less, $more] = [$weight * $m ** 3, $weight * $n ** 3, $paint * $m * $m, $paint * $n * $n];
        $start = 'Two statues have exactly the same shape and are made of the same solid metal.';
        $given = ['kind' => 'statues', 'light' => $light, 'heavy' => $heavy, 'less' => $less, 'more' => $more];
        if (self::r(0, 1) === 0) {
            return [
                'prompt' => "$start The smaller statue weighs $light kg and the larger weighs $heavy kg. Painting the whole surface of the smaller statue takes $less mL of paint. With paint of the same thickness, how many milliliters of paint does the whole surface of the larger statue take?",
                'answer' => $more,
                'given' => $given + ['ask' => 'paint'],
            ];
        }
        return [
            'prompt' => "$start Painting the whole surface of the smaller statue takes $less mL of paint, and painting the whole surface of the larger statue takes " . self::n($more) . " mL of paint of the same thickness. The smaller statue weighs $light kg. How many kilograms does the larger statue weigh?",
            'answer' => $heavy,
            'given' => $given + ['ask' => 'weight'],
        ];
    }
}
