<?php
declare(strict_types=1);

/**
 * Multi-skill problems of AMC 8–10 (AmcMixedPuzzles), levels 9 to 12: the
 * middle of the Medium section, like questions 14 to 18 of an AMC 8. Each has
 * two real steps from two topics: a tilted square or a triangle as a percent
 * of its figure, at least one success of three, sums of consecutive numbers,
 * a pipe opened late, a triangle on the grid whose sides are two triples, a
 * row of people with two rules (9); two cylinders, a survey in percents,
 * three-digit multiples with a property of their digits, a list of digits
 * that goes round, a triangle cut by a parallel, ticket sales as a percent
 * (10); a right triangle in a circle, two numbers chosen from 1 to n, five
 * numbers with a mean, exponents in an equation, the hands of a clock, grid
 * paths through or round a point (11); solids of unit cubes, factors of a
 * special kind, mixtures, exact amounts from two prices, isosceles triangles
 * to chase angles through, a random point in a rectangle (12).
 */
final class AmcMixedC {
    use MixedSkillsCore;

    /** name => ['level' =>, 'skills' => [keys of AmcMixedPuzzles::SKILL_NAMES], 'about' => what the two steps are] */
    public const TYPES = [
        // Level 9
        'shaded_percent' => ['level' => 9, 'skills' => ['area', 'percents'], 'about' => 'The area of a tilted square or a triangle by taking corner triangles away, then that area as a percent of the figure.'],
        'at_least_one_of_three' => ['level' => 9, 'skills' => ['probability', 'fractions'], 'about' => 'Multiply three different fractions for "none of them", then take the product from 1.'],
        'consecutive_sums' => ['level' => 9, 'skills' => ['parity', 'divisibility'], 'about' => 'Which numbers are sums of k consecutive numbers (a remainder on dividing by k), then count them in a range.'],
        'pipe_opened_late' => ['level' => 9, 'skills' => ['work', 'fractions'], 'about' => 'From the time together and one time alone to the other pipe\'s time, then the fraction left when it has run alone.'],
        'triangle_on_the_grid' => ['level' => 9, 'skills' => ['coordinates', 'triangles'], 'about' => 'Read the base and the height off the coordinates, then two Pythagorean triples give the slanted sides and the perimeter.'],
        'row_with_two_rules' => ['level' => 9, 'skills' => ['counting', 'logic'], 'about' => 'Count the rows with two people together as one block, then take away or place a third person by a second rule.'],
        // Level 10
        'two_cylinders' => ['level' => 10, 'skills' => ['solids', 'ratios'], 'about' => 'The ratio of the radii is squared and joined to the ratio of the heights, then the proportion gives a volume or a height.'],
        'survey_in_percents' => ['level' => 10, 'skills' => ['sets', 'percents'], 'about' => 'The percents of two overlapping sets and of neither give the percent in both, then a count of the people.'],
        'three_digit_multiples' => ['level' => 10, 'skills' => ['divisibility', 'counting'], 'about' => 'A divisibility rule says what the digits must do, then the numbers with a property of their digits are counted in order.'],
        'digits_that_repeat' => ['level' => 10, 'skills' => ['sequences', 'remainders'], 'about' => 'Write a list made by a rule until it goes round, then a remainder finds a far digit or the sum of many.'],
        'cut_by_a_parallel' => ['level' => 10, 'skills' => ['similar', 'area'], 'about' => 'A ratio along a side gives the scale of the small triangle, its square the ratio of the areas, and a subtraction the trapezoid.'],
        'tickets_as_a_percent' => ['level' => 10, 'skills' => ['systems', 'percents'], 'about' => 'Two equations give the number of each ticket, then one kind\'s money as a percent of all of it.'],
        // Level 11
        'right_triangle_in_a_circle' => ['level' => 11, 'skills' => ['circles', 'triangles'], 'about' => 'The hypotenuse of an inscribed right triangle is a diameter: go between the circle\'s area and the sides with the Pythagorean theorem.'],
        'two_numbers_chosen' => ['level' => 11, 'skills' => ['probability', 'counting'], 'about' => 'Count the pairs from 1 to n, then the pairs with a property (by parity, by multiples, by difference).'],
        'five_different_numbers' => ['level' => 11, 'skills' => ['inequalities', 'averages'], 'about' => 'The mean gives the total, then the other numbers are made as small as they can be to push one up.'],
        'exponent_equation' => ['level' => 11, 'skills' => ['exponents', 'equations'], 'about' => 'Write both sides as powers of one base (or factor a power out), then solve the equation in the exponents.'],
        'hands_of_a_clock' => ['level' => 11, 'skills' => ['time', 'angles'], 'about' => 'The hands turn 6° and ½° a minute: write the angle between them, then solve both ways round for a whole minute.'],
        'paths_and_a_point' => ['level' => 11, 'skills' => ['counting', 'coordinates'], 'about' => 'Count the paths to a point and from it and multiply, then (to avoid it) take them from all the paths.'],
        // Level 12
        'solids_of_cubes' => ['level' => 12, 'skills' => ['solids', 'counting'], 'about' => 'See the solid from its directions and count faces (a staircase, an L, a block with a cube out), or count cubes by where they sit.'],
        'special_factors' => ['level' => 12, 'skills' => ['primes', 'factors'], 'about' => 'Factor into primes (or count the primes in a factorial), then count the choices of exponents that give the kind of factor asked for.'],
        'mixing_strengths' => ['level' => 12, 'skills' => ['percents', 'ratios'], 'about' => 'Balance the two strengths about the mixture\'s: the amounts are in the ratio of the distances the other way round.'],
        'exact_amounts' => ['level' => 12, 'skills' => ['remainders', 'equations'], 'about' => 'One equation in two whole numbers: a remainder finds the first solution, then the others come in steps.'],
        'isosceles_angle_chase' => ['level' => 12, 'skills' => ['angles', 'triangles'], 'about' => 'The base angles of one isosceles triangle, then those of a second one inside or beside it, then a subtraction.'],
        'random_point' => ['level' => 12, 'skills' => ['probability', 'area', 'coordinates'], 'about' => 'Draw the region the condition describes in the rectangle, find its area (often by subtraction), then divide by the whole.'],
    ];

    private static function sup(string $text): string {
        return strtr($text, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹', '+' => '⁺', 'n' => 'ⁿ', 'k' => 'ᵏ']);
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
        return $n < 2 ? 1 : $n * self::factorial($n - 1);
    }

    // ---------------------------------------------------------------- Level 9

    public static function t_shaded_percent(): ?array {
        if (self::r(0, 2) < 2) {
            $s = self::pick([5, 10, 15, 20, 25, 30, 40, 50]);
            $a = self::r(1, $s - 1);
            $inside = $a * $a + ($s - $a) ** 2;
            if ($inside * 100 % ($s * $s) !== 0) {
                return null;
            }
            $percent = intdiv($inside * 100, $s * $s);
            $ask = self::pick(['inside', 'outside']);
            return [
                'prompt' => "Square ABCD has sides $s cm long. Points P, Q, R and S are on sides AB, BC, CD and DA, with AP = BQ = CR = DS = $a cm. What percent of the area of square ABCD is $ask quadrilateral PQRS?",
                'answer' => $ask === 'inside' ? $percent : 100 - $percent,
                'given' => ['figure' => 'square', 'side' => $s, 'cut' => $a, 'ask' => $ask],
            ];
        }
        $h = self::pick([5, 10, 20, 25, 40, 50]);
        $n = self::r(1, $h - 1);
        $w = 2 * self::r(2, 18);
        if (25 * $n % $h !== 0 || $w === $h) {
            return null;
        }
        $percent = 25 + intdiv(25 * $n, $h);
        $ask = self::pick(['inside', 'outside']);
        return [
            'prompt' => "Rectangle ABCD has AB = $w cm and BC = $h cm. M is the midpoint of side AB, and N is the point on side BC with BN = $n cm. What percent of the area of the rectangle is $ask triangle DMN?",
            'answer' => $ask === 'inside' ? $percent : 100 - $percent,
            'given' => ['figure' => 'rectangle', 'w' => $w, 'h' => $h, 'n' => $n, 'ask' => $ask],
        ];
    }

    public static function t_at_least_one_of_three(): ?array {
        $pool = [[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [1, 5], [2, 5], [3, 5], [4, 5]];
        $p = [self::pick($pool), self::pick($pool), self::pick($pool)];
        if ($p[0] === $p[1] && $p[1] === $p[2]) {
            return null;
        }
        $who = self::names(3);
        [$each, $does, $one, $fails] = self::pick([
            ['each take one shot at a basket', 'scores', 'scores', 'misses'],
            ['each shoot one arrow at a target', 'hits it', 'hits the target', 'misses the target'],
            ['each try to solve the same puzzle', 'solves it', 'solves it', 'fails to solve it'],
            ['each take one penalty kick', 'scores', 'scores', 'fails to score'],
        ]);
        $ask = self::pick(['success', 'failure']);
        $none = [1, 1];
        foreach ($p as [$top, $bottom]) {
            $none[0] *= $ask === 'success' ? $bottom - $top : $top;
            $none[1] *= $bottom;
        }
        $f = static fn(array $x): string => $x[0] . '/' . $x[1];
        return [
            'prompt' => "{$who[0]}, {$who[1]} and {$who[2]} $each. {$who[0]} $does with probability " . $f($p[0]) . ", {$who[1]} with probability " . $f($p[1]) . " and {$who[2]} with probability " . $f($p[2])
                . ', and what one of them does has no effect on the others. As a fraction, what is the probability that at least one of the three ' . ($ask === 'success' ? $one : $fails) . '?',
            'fraction' => [$none[1] - $none[0], $none[1]],
            'given' => ['p' => $p, 'ask' => $ask],
        ];
    }

    public static function t_consecutive_sums(): ?array {
        $k = self::r(3, 7);
        $from = self::r(1, 60);
        $to = $from + self::r(40, 160);
        $least = intdiv($k * ($k + 1), 2);                           // 1 + 2 + ... + k; every k more after it
        $start = max($from, $least);
        $count = intdiv($to - $least, $k) - intdiv($start - $least + $k - 1, $k) + 1;
        $example = range(2, $k + 1);
        return [
            'prompt' => 'The number ' . array_sum($example) . ' is a sum of ' . $k . ' consecutive positive whole numbers: ' . array_sum($example) . ' = ' . implode(' + ', $example)
                . ". How many of the whole numbers from $from to $to (counting both $from and $to) are sums of $k consecutive positive whole numbers?",
            'answer' => $count,
            'given' => ['k' => $k, 'from' => $from, 'to' => $to],
        ];
    }

    public static function t_pipe_opened_late(): ?array {
        [$a, $b] = self::pick([[3, 6], [4, 12], [5, 20], [6, 12], [6, 30], [8, 24], [9, 18], [10, 15], [12, 24], [15, 30], [20, 30], [21, 28]]);
        $together = intdiv($a * $b, $a + $b);
        [$known, $other] = self::r(0, 1) === 0 ? [$a, $b] : [$b, $a];
        $choices = [];
        for ($x = 1; $x < $other; $x++) {
            if (60 * $together * ($other - $x) % (5 * $other) === 0) {
                $choices[] = $x;
            }
        }
        if ($choices === []) {
            return null;
        }
        $x = self::pick($choices);
        [$tank, $pipe] = self::pick([['pool', 'pipe'], ['tank', 'pipe'], ['pond', 'hose'], ['reservoir', 'pump']]);
        return [
            'prompt' => "Two {$pipe}s, running together, fill an empty $tank in " . self::count($together, 'hour') . ". The first $pipe alone would fill it in " . self::count($known, 'hour')
                . ". One day the $tank is empty, and the second $pipe runs alone for " . self::count($x, 'hour') . ". Then the first $pipe is turned on too, and both run until the $tank is full. For how many minutes do both {$pipe}s run together?",
            'answer' => intdiv(60 * $together * ($other - $x), $other),
            'given' => ['together' => $together, 'known' => $known, 'alone' => $x],
        ];
    }

    public static function t_triangle_on_the_grid(): ?array {
        $triples = [
            8 => [[6, 10], [15, 17]],
            12 => [[5, 13], [9, 15], [16, 20], [35, 37]],
            15 => [[8, 17], [20, 25], [36, 39]],
            20 => [[15, 25], [21, 29], [48, 52]],
            24 => [[7, 25], [10, 26], [18, 30], [32, 40], [45, 51]],
        ];
        $h = self::pick(array_keys($triples));
        [[$p, $c1], [$q, $c2]] = self::shuffled($triples[$h]);
        $inside = self::r(0, 2) < 2;                                 // the foot of the height is between the ends of the base, or beyond one
        if (!$inside && $p < $q) {
            return null;
        }
        $base = $inside ? $p + $q : $p - $q;
        [$x, $y] = [self::r(0, 9), self::r(0, 9)];
        $corners = [[$x, $y], [$x + $base, $y], [$x + $p, $y + $h]];
        if (self::r(0, 1) === 1) {
            $corners = array_map(static fn(array $c): array => [$c[1], $c[0]], $corners);
        }
        $corners = self::shuffled($corners);
        $points = array_map(static fn(array $c): string => "({$c[0]}, {$c[1]})", $corners);
        return [
            'prompt' => "A triangle has its corners at the points {$points[0]}, {$points[1]} and {$points[2]} of a coordinate grid. What is the perimeter of the triangle, in units?",
            'answer' => $base + $c1 + $c2,
            'given' => ['corners' => $corners],
        ];
    }

    public static function t_row_with_two_rules(): ?array {
        $rule = self::r(0, 3);
        $n = self::r($rule < 2 ? 5 : 4, 7);
        [$a, $b, $c] = self::names(3);
        $number = ['4' => 'Four', '5' => 'Five', '6' => 'Six', '7' => 'Seven'][$n];
        $where = self::pick(['line up in a row for a photo', "sit in a row of $n seats at a theater", 'stand in a single line at a bakery']);
        $start = "$number friends, " . ($rule < 2 ? "two of them $a and $b" : "three of them $a, $b and $c") . ", $where.";
        $f = static fn(int $m): int => self::factorial($m);
        [$condition, $answer] = [
            ["$a and $b must be next to each other", 2 * $f($n - 1)],
            ["$a and $b must not be next to each other", $f($n) - 2 * $f($n - 1)],
            ["$a must be at one of the two ends of the row, and $b and $c must be next to each other", 4 * $f($n - 2)],
            ["$a must not be at either end of the row, and $b and $c must be next to each other", 2 * $f($n - 1) - 4 * $f($n - 2)],
        ][$rule];
        return [
            'prompt' => "$start In how many different orders can the $n friends be arranged if $condition?",
            'answer' => $answer,
            'given' => ['n' => $n, 'rule' => $rule],
        ];
    }

    // ---------------------------------------------------------------- Level 10

    public static function t_two_cylinders(): ?array {
        [$a, $b] = [self::r(1, 4), self::r(1, 4)];
        if ($a === $b || self::gcd($a, $b) !== 1) {
            return null;
        }
        [$thing, $things] = self::pick([['can', 'cans'], ['drum', 'drums'], ['tank', 'tanks'], ['jar', 'jars']]);
        if (self::r(0, 3) === 0) {
            $m = self::r(1, 5);
            [$tallA, $tallB] = [$b * $b * $m, $a * $a * $m];
            if (max($tallA, $tallB) > 48 || min($tallA, $tallB) < 4) {
                return null;
            }
            return [
                'prompt' => "Two $things, A and B, are cylinders that hold the same amount. The radius of $thing A and the radius of $thing B are in the ratio $a : $b. " . ucfirst($thing) . " A is $tallA cm tall. How many centimeters tall is $thing B?",
                'answer' => $tallB,
                'given' => ['ask' => 'height', 'radii' => [$a, $b], 'tall' => $tallA],
            ];
        }
        [$c, $d] = [self::r(1, 5), self::r(1, 5)];
        if (self::gcd($c, $d) !== 1 || $a * $a * $c === $b * $b * $d) {
            return null;
        }
        $m = self::pick([5, 10, 20, 25, 50]);
        [$holdsA, $holdsB] = [$a * $a * $c * $m, $b * $b * $d * $m];
        if (max($holdsA, $holdsB) > 5000 || min($holdsA, $holdsB) < 100) {
            return null;
        }
        $heights = $c === $d ? 'and the two are equally tall' : "and the height of $thing A and the height of $thing B are in the ratio $c : $d";
        return [
            'prompt' => "Two $things, A and B, are cylinders. The radius of $thing A and the radius of $thing B are in the ratio $a : $b, $heights. " . ucfirst($thing) . ' A holds ' . self::n($holdsA) . " milliliters when it is full. How many milliliters does $thing B hold when it is full?",
            'answer' => $holdsB,
            'given' => ['ask' => 'volume', 'radii' => [$a, $b], 'heights' => [$c, $d], 'holds' => $holdsA],
        ];
    }

    public static function t_survey_in_percents(): ?array {
        $total = 20 * self::r(2, 15);
        [$p, $q, $neither] = [5 * self::r(6, 16), 5 * self::r(6, 16), 5 * self::r(1, 5)];
        $both = $p + $q + $neither - 100;
        if ($both < 5 || $both >= min($p, $q) || $p === $q) {
            return null;
        }
        [$group, $verb, $first, $second] = self::pick([
            ['students', 'play', 'soccer', 'basketball'], ['students', 'like', 'math', 'art'], ['families', 'have', 'a cat', 'a dog'],
            ['campers', 'chose', 'swimming', 'archery'], ['shoppers', 'bought', 'apples', 'bananas'], ['students', 'study', 'French', 'Spanish'],
        ]);
        $ask = self::r(0, 2);
        $start = 'In a survey of ' . self::n($total) . " $group, $p% $verb $first, $q% $verb $second, and $neither% $verb neither. ";
        [$question, $percent] = [
            ["How many of the $group $verb both?", $both],
            ["How many of the $group $verb $first but not $second?", $p - $both],
            ["How many of the $group $verb exactly one of the two?", $p + $q - 2 * $both],
        ][$ask];
        return [
            'prompt' => $start . $question,
            'answer' => intdiv($total * $percent, 100),
            'given' => ['total' => $total, 'first' => $p, 'second' => $q, 'neither' => $neither, 'ask' => $ask],
        ];
    }

    public static function t_three_digit_multiples(): ?array {
        $property = self::pick(['palindrome', 'even', 'odd', 'different', 'sum', 'sum']);
        $sum = 0;
        switch ($property) {
            case 'palindrome':
                $m = self::pick([3, 4, 5, 6, 9, 11]);
                $prompt = "A palindrome is a number that reads the same forwards and backwards, like 474. How many three-digit palindromes are multiples of $m?";
                $has = static fn(string $s): bool => $s[0] === $s[2];
                break;
            case 'even':
                $m = self::pick([4, 5, 9]);
                $prompt = "The digits 0, 2, 4, 6 and 8 are even. How many three-digit multiples of $m have no odd digit?";
                $has = static fn(string $s): bool => ((int)$s[0] % 2 + (int)$s[1] % 2 + (int)$s[2] % 2) === 0;
                break;
            case 'odd':
                $m = self::pick([3, 5, 9, 11]);
                $prompt = "How many three-digit multiples of $m have no even digit, like 0, 2, 4, 6 or 8, among their three digits?";
                $has = static fn(string $s): bool => ((int)$s[0] % 2 + (int)$s[1] % 2 + (int)$s[2] % 2) === 3;
                break;
            case 'different':
                $m = self::pick([10, 20, 25, 50]);
                $prompt = "How many three-digit multiples of $m have three different digits?";
                $has = static fn(string $s): bool => $s[0] !== $s[1] && $s[1] !== $s[2] && $s[0] !== $s[2];
                break;
            default:
                $m = 5;
                $sum = self::r(6, 22);
                $prompt = "How many three-digit multiples of 5 have digits that add up to $sum?";
                $has = static fn(string $s): bool => (int)$s[0] + (int)$s[1] + (int)$s[2] === $sum;
        }
        $count = 0;
        for ($v = $m * intdiv(99 + $m, $m); $v <= 999; $v += $m) {
            $count += $has((string)$v) ? 1 : 0;
        }
        if ($count < 2) {
            return null;
        }
        return ['prompt' => $prompt, 'answer' => $count, 'given' => ['m' => $m, 'property' => $property, 'sum' => $sum]];
    }

    public static function t_digits_that_repeat(): ?array {
        $rule = self::pick(['times', 'times', 'more', 'product', 'product']);
        if ($rule === 'times') {
            $k = self::pick([2, 3, 7, 8]);
            $list = [self::r(1, 9)];
            $next = static fn(array $l): int => $k * end($l) % 10;
            $words = "A list of digits starts with {$list[0]}. Each digit after the first is the units digit of $k times the digit before it.";
        } elseif ($rule === 'more') {
            $k = self::r(1, 9);
            $list = [self::r(0, 9)];
            $next = static fn(array $l): int => (2 * end($l) + $k) % 10;
            $words = "A list of digits starts with {$list[0]}. Each digit after the first is the units digit of $k more than twice the digit before it.";
        } else {
            $k = 0;
            $list = [self::r(2, 9), self::r(2, 9)];
            $next = static fn(array $l): int => $l[count($l) - 1] * $l[count($l) - 2] % 10;
            $words = "A list of digits starts {$list[0]}, {$list[1]}. Each digit after the second is the units digit of the product of the two digits before it.";
        }
        $start = $list;
        $order = count($list);
        while (count($list) < 60) {
            $list[] = $next($list);
        }
        // The list goes round from place $tail on, every $cycle places.
        $found = null;
        for ($tail = 0; $tail <= 3 && $found === null; $tail++) {
            for ($cycle = 1; $cycle <= 6 && $found === null; $cycle++) {
                if (array_slice($list, $tail, $order) === array_slice($list, $tail + $cycle, $order)) {
                    $found = [$tail, $cycle];
                }
            }
        }
        if ($found === null || $found[1] < 3) {
            return null;
        }
        [$tail, $cycle] = $found;
        $given = ['rule' => $rule, 'k' => $k, 'start' => $start];
        if (self::r(0, 2) === 0) {
            $n = self::r(30, 120);
            $round = array_sum(array_slice($list, $tail, $cycle));
            $sum = array_sum(array_slice($list, 0, $tail)) + intdiv($n - $tail, $cycle) * $round + array_sum(array_slice($list, $tail, ($n - $tail) % $cycle));
            return ['prompt' => "$words What is the sum of the first $n digits in the list?", 'answer' => $sum, 'given' => $given + ['ask' => 'sum', 'n' => $n]];
        }
        $n = self::r(40, 999);
        return [
            'prompt' => "$words What is the " . self::ordinal($n) . ' digit in the list?',
            'answer' => $list[$tail + ($n - 1 - $tail) % $cycle],
            'given' => $given + ['ask' => 'digit', 'n' => $n],
        ];
    }

    public static function t_cut_by_a_parallel(): ?array {
        [$p, $q] = [self::r(1, 5), self::r(1, 5)];
        if (self::gcd($p, $q) !== 1) {
            return null;
        }
        $m = self::r(1, 6);
        [$small, $whole] = [$p * $p * $m, ($p + $q) ** 2 * $m];
        $start = "In triangle ABC, point D is on side AB and point E is on side AC, with DE parallel to BC and AD : DB = $p : $q.";
        $ask = self::r(0, 2);
        [$known, $question, $answer] = [
            ["The area of triangle ABC is $whole square centimeters.", 'What is the area of quadrilateral DBCE, in square centimeters?', $whole - $small],
            ["The area of triangle ADE is $small square centimeters.", 'What is the area of quadrilateral DBCE, in square centimeters?', $whole - $small],
            ['The area of quadrilateral DBCE is ' . ($whole - $small) . ' square centimeters.', 'What is the area of triangle ABC, in square centimeters?', $whole],
        ][$ask];
        return [
            'prompt' => "$start $known $question",
            'answer' => $answer,
            'given' => ['ratio' => [$p, $q], 'ask' => $ask, 'known' => [$whole, $small, $whole - $small][$ask]],
        ];
    }

    public static function t_tickets_as_a_percent(): ?array {
        $percent = self::pick([20, 25, 30, 40, 50, 60, 70, 75, 80]);       // of the money, from adult tickets
        $adult = self::r(6, 20);
        $child = self::r(2, $adult - 2);
        // adult × x = percent × u and child × y = (100 − percent) × u
        $u = self::lcm(intdiv($adult, self::gcd($adult, $percent)), intdiv($child, self::gcd($child, 100 - $percent))) * self::r(1, 4);
        [$x, $y] = [intdiv($percent * $u, $adult), intdiv((100 - $percent) * $u, $child)];
        if ($x < 5 || $y < 5 || $x + $y > 400 || $x === $y) {
            return null;
        }
        $event = self::pick(['A school play', 'A school concert', 'A magic show', 'A puppet theater', 'A town museum']);
        $ask = self::pick(['adult', 'child']);
        return [
            'prompt' => "$event sold " . self::n($x + $y) . ' tickets for a total of $' . self::n($adult * $x + $child * $y) . '. An adult ticket cost $' . $adult . ' and a child ticket cost $' . $child
                . ". What percent of the money came from $ask tickets?",
            'answer' => $ask === 'adult' ? $percent : 100 - $percent,
            'given' => ['tickets' => $x + $y, 'money' => $adult * $x + $child * $y, 'adult' => $adult, 'child' => $child, 'ask' => $ask],
        ];
    }

    // ---------------------------------------------------------------- Level 11

    public static function t_right_triangle_in_a_circle(): ?array {
        [$a, $b, $c] = self::pick([[6, 8, 10], [12, 16, 20], [10, 24, 26], [18, 24, 30], [16, 30, 34], [24, 32, 40], [14, 48, 50], [30, 40, 50], [20, 48, 52], [36, 48, 60]]);
        if (self::r(0, 1) === 1) {
            [$a, $b] = [$b, $a];
        }
        $k = intdiv($c, 2) ** 2;
        $ask = self::r(0, 2);
        if ($ask === 0) {
            $prompt = "A right triangle whose two legs are $a cm and $b cm long is drawn inside a circle, with all three of its corners on the circle. The area of the circle is kπ square centimeters. What is k?";
            $answer = $k;
        } elseif ($ask === 1) {
            $prompt = "A right triangle is drawn inside a circle, with all three of its corners on the circle. The area of the circle is {$k}π square centimeters, and one leg of the triangle is $a cm long. What is the area of the triangle, in square centimeters?";
            $answer = intdiv($a * $b, 2);
        } else {
            $prompt = "A rectangle is drawn inside a circle, with all four of its corners on the circle. The area of the circle is {$k}π square centimeters, and one side of the rectangle is $a cm long. What is the perimeter of the rectangle, in centimeters?";
            $answer = 2 * ($a + $b);
        }
        return ['prompt' => $prompt, 'answer' => $answer, 'given' => ['ask' => $ask, 'a' => $a, 'b' => $ask === 0 ? $b : 0, 'k' => $ask === 0 ? 0 : $k]];
    }

    public static function t_two_numbers_chosen(): ?array {
        $n = self::r(6, 12);
        $ask = self::pick(['sum even', 'product even', 'product 3', 'sum 3', 'apart', 'apart']);
        $pairs = self::choose($n, 2);
        [$odd, $even, $threes] = [intdiv($n + 1, 2), intdiv($n, 2), intdiv($n, 3)];
        $k = 0;
        switch ($ask) {
            case 'sum even':
                [$what, $good] = ['their sum is even', self::choose($odd, 2) + self::choose($even, 2)];
                break;
            case 'product even':
                [$what, $good] = ['their product is even', $pairs - self::choose($odd, 2)];
                break;
            case 'product 3':
                [$what, $good] = ['their product is a multiple of 3', $pairs - self::choose($n - $threes, 2)];
                break;
            case 'sum 3':
                [$ones, $twos] = [intdiv($n + 2, 3), intdiv($n + 1, 3)];
                [$what, $good] = ['their sum is a multiple of 3', self::choose($threes, 2) + $ones * $twos];
                break;
            default:
                $k = self::r(1, $n - 3);
                [$what, $good] = ["they differ by more than $k", intdiv(($n - $k - 1) * ($n - $k), 2)];
        }
        if ($good <= 0 || $good >= $pairs) {
            return null;
        }
        return [
            'prompt' => "Two different numbers are chosen at random from the whole numbers 1 to $n. As a fraction, what is the probability that $what?",
            'fraction' => [$good, $pairs],
            'given' => ['n' => $n, 'ask' => $ask, 'k' => $k],
        ];
    }

    public static function t_five_different_numbers(): ?array {
        $mean = self::r(8, 20);
        $total = 5 * $mean;
        $start = "Five different positive whole numbers have a mean of $mean";
        $topMedian = intdiv($total - 6, 3);                          // 1, 2, x, x + 1, x + 2 at the least
        $ask = self::r(0, 2);
        if ($ask === 0) {
            return ['prompt' => "$start. What is the largest possible value of their median?", 'answer' => $topMedian, 'given' => ['mean' => $mean, 'ask' => 'median', 'known' => 0]];
        }
        if ($ask === 1) {
            $median = self::r(3, $topMedian - 1);
            return [
                'prompt' => "$start and a median of $median. What is the largest possible value of the greatest of the five numbers?",
                'answer' => $total - 3 - $median - ($median + 1),
                'given' => ['mean' => $mean, 'ask' => 'greatest', 'known' => $median],
            ];
        }
        $greatest = self::r($mean + 6, $total - 12);
        $rest = $total - $greatest - 3;                              // the median and the number after it, when the smallest are 1 and 2
        $median = intdiv($rest - 1, 2);
        if ($median < 3 || $rest - $median >= $greatest) {
            return null;
        }
        return [
            'prompt' => "$start, and the greatest of them is $greatest. What is the largest possible value of their median?",
            'answer' => $median,
            'given' => ['mean' => $mean, 'ask' => 'median with greatest', 'known' => $greatest],
        ];
    }

    public static function t_exponent_equation(): ?array {
        if (self::r(0, 1) === 0) {
            $base = self::pick([2, 3]);
            [$i, $j, $l] = self::pick([[1, 2, 3], [1, 3, 2], [2, 3, 1], [2, 1, 3], [3, 1, 2], [3, 2, 1], [1, 2, 2], [1, 3, 3], [2, 3, 3]]);
            $n = self::r(1, 6);
            $more = self::r(1, 4);
            $all = $i * $n + $j * ($n + $more);
            if ($all % $l !== 0 || $all > 36) {
                return null;
            }
            $power = intdiv($all, $l);
            return [
                'prompt' => $base ** $i . 'ⁿ × ' . $base ** $j . self::sup("n+$more") . ' = ' . $base ** $l . self::sup((string)$power) . '. What is n?',
                'answer' => $n,
                'given' => ['form' => 'product', 'bases' => [$base ** $i, $base ** $j, $base ** $l], 'more' => $more, 'power' => $power],
            ];
        }
        $base = self::pick([2, 3, 5]);
        $more = self::r(1, 3);
        $n = self::r(2, 8);
        $sign = self::pick([1, -1]);
        $value = ($base ** $more - $sign) * $base ** $n;              // bⁿ⁺ᵈ − bⁿ, or + bⁿ
        if ($value > 25000) {
            return null;
        }
        return [
            'prompt' => $base . self::sup("n+$more") . ($sign === 1 ? ' − ' : ' + ') . $base . 'ⁿ = ' . self::n($value) . '. What is n?',
            'answer' => $n,
            'given' => ['form' => $sign === 1 ? 'difference' : 'sum', 'base' => $base, 'more' => $more, 'value' => $value],
        ];
    }

    public static function t_hands_of_a_clock(): ?array {
        $hour = self::r(1, 12);
        $minute = 2 * self::r(1, 29);
        // Twice the angle between the hands, in degrees, at $m minutes past the hour.
        $twice = static function (int $m) use ($hour): int {
            $v = ((60 * ($hour % 12) - 11 * $m) % 720 + 720) % 720;
            return min($v, 720 - $v);
        };
        $angle = $twice($minute);
        $times = 0;
        for ($m = 0; $m < 60; $m++) {
            $times += $twice($m) === $angle ? 1 : 0;
        }
        if ($angle === 0 || $times !== 1) {
            return null;
        }
        $next = $hour % 12 + 1;
        return [
            'prompt' => "At a whole number of minutes after $hour o'clock, and before $next o'clock, the hour hand and the minute hand of a clock make an angle of exactly " . intdiv($angle, 2)
                . "°. How many minutes after $hour o'clock is it?",
            'answer' => $minute,
            'given' => ['hour' => $hour, 'angle' => intdiv($angle, 2)],
        ];
    }

    public static function t_paths_and_a_point(): ?array {
        [$a, $b] = [self::r(3, 6), self::r(3, 5)];
        [$c, $d] = [self::r(1, $a - 1), self::r(1, $b - 1)];
        [$who] = self::names(1);
        $through = self::choose($c + $d, $c) * self::choose($a - $c + $b - $d, $a - $c);
        $ask = self::pick(['through', 'avoid']);
        $start = "$who walks along the lines of a coordinate grid from (0, 0) to ($a, $b), and every step is 1 unit to the right or 1 unit up.";
        return [
            'prompt' => $ask === 'through'
                ? "$start How many different paths can $who take that pass through the point ($c, $d)?"
                : "$start There is a puddle at the point ($c, $d). How many different paths can $who take that do not pass through the puddle?",
            'answer' => $ask === 'through' ? $through : self::choose($a + $b, $a) - $through,
            'given' => ['to' => [$a, $b], 'point' => [$c, $d], 'ask' => $ask],
        ];
    }

    // ---------------------------------------------------------------- Level 12

    public static function t_solids_of_cubes(): ?array {
        $kind = self::pick(['stairs', 'corner cut', 'cube out', 'cube out', 'painted', 'painted']);
        if ($kind === 'stairs') {
            [$steps, $wide] = [self::r(3, 6), self::r(2, 5)];
            $cubes = $wide * intdiv($steps * ($steps + 1), 2);
            return [
                'prompt' => "A solid staircase of $steps steps is built by gluing $cubes unit cubes together. Every step is $wide cubes wide, and seen from the side the staircase is $steps columns of cubes in a row, which are "
                    . implode(', ', range(1, $steps - 1)) . " and $steps cubes tall, in that order. What is the surface area of the staircase, counting its bottom, in square units?",
                'answer' => $steps * ($steps + 1) + 4 * $steps * $wide,
                'given' => ['kind' => $kind, 'steps' => $steps, 'wide' => $wide],
            ];
        }
        if ($kind === 'corner cut') {
            [$a, $b, $c] = [self::r(4, 9), self::r(3, 8), self::r(2, 7)];
            [$p, $q] = [self::r(1, $a - 1), self::r(1, $b - 1)];
            return [
                'prompt' => "A rectangular block is $a cm long, $b cm wide and $c cm tall. A smaller rectangular block, $p cm long, $q cm wide and $c cm tall, is cut out of one corner of it from top to bottom, with its edges along the edges of the big block. "
                    . 'What is the surface area of the L-shaped solid that is left, in square centimeters?',
                'answer' => 2 * ($a * $b + $b * $c + $a * $c) - 2 * $p * $q,
                'given' => ['kind' => $kind, 'block' => [$a, $b, $c], 'cut' => [$p, $q]],
            ];
        }
        $dims = [self::r(3, 7), self::r(3, 7), self::r(3, 7)];
        rsort($dims);
        [$a, $b, $c] = $dims;
        if ($a === $c) {
            return null;                                             // a cube: the one-topic level has it
        }
        $start = "A solid block $a cubes long, $b cubes wide and $c cubes tall is built by gluing " . $a * $b * $c . ' unit cubes together.';
        if ($kind === 'cube out') {
            [$where, $more, $words] = self::pick([
                ['corner', 0, 'one of the cubes at a corner of the block'],
                ['edge', 2, 'one cube that is on an edge of the block but not at a corner'],
                ['face', 4, 'one cube that is in a face of the block but not on any edge'],
            ]);
            return [
                'prompt' => "$start Then $words is taken away. What is the surface area of the solid that is left, in square units?",
                'answer' => 2 * ($a * $b + $b * $c + $a * $c) + $more,
                'given' => ['kind' => $kind, 'block' => [$a, $b, $c], 'where' => $where],
            ];
        }
        [$faces, $words, $answer] = self::pick([
            [2, 'exactly two faces', 4 * ($a + $b + $c - 6)],
            [1, 'exactly one face', 2 * (($a - 2) * ($b - 2) + ($b - 2) * ($c - 2) + ($a - 2) * ($c - 2))],
            [0, 'no face', ($a - 2) * ($b - 2) * ($c - 2)],
        ]);
        return [
            'prompt' => "$start The outside of the block, its bottom too, is painted red, and then the block is taken apart. How many of the unit cubes have $words painted red?",
            'answer' => $answer,
            'given' => ['kind' => $kind, 'block' => [$a, $b, $c], 'faces' => $faces],
        ];
    }

    public static function t_special_factors(): ?array {
        if (self::r(0, 3) === 0) {
            $n = self::r(8, 20);
            $base = self::pick([2, 3, 4, 6, 9, 10, 12]);
            $in = static function (int $p) use ($n): int {              // how many times the prime p divides n!
                $e = 0;
                for ($q = $p; $q <= $n; $q *= $p) {
                    $e += intdiv($n, $q);
                }
                return $e;
            };
            $k = [2 => $in(2), 3 => $in(3), 4 => intdiv($in(2), 2), 6 => $in(3), 9 => intdiv($in(3), 2), 10 => $in(5), 12 => min(intdiv($in(2), 2), $in(3))][$base];
            return [
                'prompt' => "The number $n! is the product 1 × 2 × 3 × … × $n of the whole numbers from 1 to $n. What is the largest whole number k for which $base" . 'ᵏ' . " is a factor of $n!?",
                'answer' => $k,
                'given' => ['ask' => 'factorial', 'n' => $n, 'base' => $base],
            ];
        }
        $e = [2 => self::r(1, 6), 3 => self::r(0, 4), 5 => self::r(0, 2), 7 => self::pick([0, 0, 1])];
        $number = 2 ** $e[2] * 3 ** $e[3] * 5 ** $e[5] * 7 ** $e[7];
        if ($number < 72 || $number > 20000 || $e[3] + $e[5] + $e[7] === 0) {
            return null;
        }
        $factors = static fn(array $x): int => ($x[2] + 1) * ($x[3] + 1) * ($x[5] + 1) * ($x[7] + 1);
        $ask = self::pick(['squares', 'multiples', 'multiples', 'even']);
        $shown = self::n($number);
        if ($ask === 'squares') {
            $count = (intdiv($e[2], 2) + 1) * (intdiv($e[3], 2) + 1) * (intdiv($e[5], 2) + 1) * (intdiv($e[7], 2) + 1);
            if ($count < 3) {
                return null;
            }
            return ['prompt' => "Counting 1, how many of the positive factors of $shown are perfect squares?", 'answer' => $count, 'given' => ['ask' => $ask, 'number' => $number, 'of' => 0]];
        }
        if ($ask === 'even') {
            return [
                'prompt' => "How many of the positive factors of $shown are even numbers?",
                'answer' => $factors($e) - $factors([2 => 0] + $e),
                'given' => ['ask' => $ask, 'number' => $number, 'of' => 0],
            ];
        }
        $f = [2 => self::r(0, $e[2]), 3 => self::r(0, $e[3]), 5 => self::r(0, $e[5]), 7 => 0];
        $of = 2 ** $f[2] * 3 ** $f[3] * 5 ** $f[5];
        $left = [2 => $e[2] - $f[2], 3 => $e[3] - $f[3], 5 => $e[5] - $f[5], 7 => $e[7]];
        if ($of < 4 || $of > 60 || $factors($left) < 4 || $f[2] + $f[3] + $f[5] < 2) {
            return null;
        }
        return ['prompt' => "How many of the positive factors of $shown are multiples of $of?", 'answer' => $factors($left), 'given' => ['ask' => $ask, 'number' => $number, 'of' => $of]];
    }

    public static function t_mixing_strengths(): ?array {
        [$weak, $strong] = [5 * self::r(1, 10), 5 * self::r(4, 18)];
        if ($strong - $weak < 10) {
            return null;
        }
        $mix = $weak + 5 * self::r(1, intdiv($strong - $weak, 5) - 1);
        [$what, $of] = self::pick([['a solution', 'acid'], ['punch', 'juice'], ['a mixture', 'antifreeze'], ['lemonade', 'lemon juice'], ['a drink', 'orange juice']]);
        $name = static fn(int $percent): string => "$what that is $percent% $of";
        $the = static fn(int $percent): string => 'the ' . preg_replace('/^a /', '', $name($percent));
        $ask = self::r(0, 2);
        if ($ask === 2) {
            // some of one is already there: how much of the other is added
            [$have, $add] = self::r(0, 1) === 0 ? [$weak, $strong] : [$strong, $weak];
            $step = intdiv(abs($add - $mix), self::gcd(abs($add - $mix), abs($mix - $have)));
            $liters = $step * self::r(1, 6);
            $answer = intdiv($liters * abs($mix - $have), abs($add - $mix));
            if ($liters > 60 || $answer > 200) {
                return null;
            }
            return [
                'prompt' => 'How many liters of ' . $name($add) . ' must be added to ' . self::count($liters, 'liter') . ' of ' . $name($have) . ' to make ' . $name($mix) . '?',
                'answer' => $answer,
                'given' => ['ask' => 'added', 'have' => $have, 'add' => $add, 'mix' => $mix, 'liters' => $liters],
            ];
        }
        $step = intdiv($strong - $weak, self::gcd($strong - $weak, $mix - $weak));
        $total = $step * self::r(1, 8);
        [$liters, $rest] = [intdiv($total * ($mix - $weak), $strong - $weak), intdiv($total * ($strong - $mix), $strong - $weak)];   // of the strong one, of the weak one
        if ($total < 4 || $total > 120 || ($ask === 1 && $liters === $rest)) {
            return null;
        }
        $start = ucfirst($name($weak)) . ' is mixed with ' . $name($strong) . ' to make ' . self::count($total, 'liter') . ' of ' . $name($mix) . '.';
        if ($ask === 0) {
            $which = self::pick(['strong', 'weak']);
            return [
                'prompt' => "$start How many liters of " . $the($which === 'strong' ? $strong : $weak) . ' are used?',
                'answer' => $which === 'strong' ? $liters : $rest,
                'given' => ['ask' => $which, 'weak' => $weak, 'strong' => $strong, 'mix' => $mix, 'total' => $total],
            ];
        }
        [$more, $less] = $liters > $rest ? [$strong, $weak] : [$weak, $strong];
        return [
            'prompt' => "$start How many more liters of " . $the($more) . ' are used than of ' . $the($less) . '?',
            'answer' => abs($liters - $rest),
            'given' => ['ask' => 'difference', 'weak' => $weak, 'strong' => $strong, 'mix' => $mix, 'total' => $total],
        ];
    }

    public static function t_exact_amounts(): ?array {
        if (self::r(0, 4) === 0) {
            [$a, $b] = self::pick([[3, 4], [3, 5], [3, 7], [3, 8], [4, 5], [4, 7], [4, 9], [5, 6], [5, 7], [5, 8], [5, 9]]);
            return [
                'prompt' => "A post office sells only $a-cent stamps and $b-cent stamps. What is the largest whole number of cents of postage that cannot be made exactly with these stamps?",
                'answer' => $a * $b - $a - $b,
                'given' => ['ask' => 'cannot', 'a' => $a, 'b' => $b, 'total' => 0],
            ];
        }
        for ($try = 0, $ways = 0; $try < 60 && ($ways < 2 || $ways > 6); $try++) {
            [$a, $b] = [self::r(3, 9), self::r(4, 13)];
            $total = self::r(40, 240);
            $ways = 0;
            $most = 0;
            if ($a >= $b || self::gcd($a, $b) !== 1) {
                continue;
            }
            for ($y = 1; $b * $y < $total; $y++) {
                if (($total - $b * $y) % $a === 0) {
                    $ways++;
                    $most = max($most, intdiv($total - $b * $y, $a));
                }
            }
        }
        if ($ways < 2 || $ways > 6) {
            return null;
        }
        [$who] = self::names(1);
        [$cheap, $dear] = self::pick([['pens', 'notebooks'], ['muffins', 'pies'], ['posters', 'puzzles'], ['bulbs', 'rose bushes'], ['comics', 'novels']]);
        $start = "$who spent exactly $" . $total . " on $cheap that cost $" . $a . " each and $dear that cost $" . $b . ' each, and bought at least one of each.';
        if (self::r(0, 1) === 0) {
            return [
                'prompt' => "$start How many different pairs (number of $cheap, number of $dear) are possible?",
                'answer' => $ways,
                'given' => ['ask' => 'ways', 'a' => $a, 'b' => $b, 'total' => $total],
            ];
        }
        return [
            'prompt' => "$start What is the largest number of $cheap that $who could have bought?",
            'answer' => $most,
            'given' => ['ask' => 'most', 'a' => $a, 'b' => $b, 'total' => $total],
        ];
    }

    public static function t_isosceles_angle_chase(): ?array {
        switch (self::r(0, 3)) {
            case 0:
                $x = 2 * self::r(10, 29);                             // below 60, so that D is on the side
                return [
                    'prompt' => "In triangle ABC, AB = AC and angle BAC is {$x}°. Point D is on side AC, is not C, and has BD = BC. How many degrees is angle ABD?",
                    'answer' => intdiv(180 - $x, 2) - $x,
                    'given' => ['figure' => 'equal to the base', 'angle' => $x],
                ];
            case 1:
                $c = self::r(15, 40);
                return [
                    'prompt' => 'In triangle ABC, point D is on side BC with AB = BD and AD = DC. Angle ABC is ' . (180 - 4 * $c) . '°. How many degrees is angle BAC?',
                    'answer' => 3 * $c,
                    'given' => ['figure' => 'two isosceles', 'angle' => 180 - 4 * $c],
                ];
            case 2:
                $x = 4 * self::r(5, 25);
                return [
                    'prompt' => "In triangle ABC, AB = AC and angle BAC is {$x}°. The line that cuts angle ABC into two equal angles meets side AC at D. How many degrees is angle BDC?",
                    'answer' => 45 + intdiv(3 * $x, 4),
                    'given' => ['figure' => 'bisector', 'angle' => $x],
                ];
            default:
                $x = 2 * self::r(5, 40);
                return [
                    'prompt' => "ABCD is a square. Point E is outside the square, on the other side of line AB from C and D, with AE = AB and angle BAE = {$x}°. How many degrees is angle ADE?",
                    'answer' => intdiv(90 - $x, 2),
                    'given' => ['figure' => 'square', 'angle' => $x],
                ];
        }
    }

    public static function t_random_point(): ?array {
        [$w, $h] = [self::r(3, 10), self::r(3, 10)];
        $start = "A point (x, y) is chosen at random inside the rectangle whose corners are (0, 0), ($w, 0), ($w, $h) and (0, $h).";
        $ask = self::pick(['less', 'greater', 'above', 'below']);
        $s = 0;
        if ($ask === 'above' || $ask === 'below') {
            if ($w === $h) {
                return null;
            }
            $twice = $h >= $w ? 2 * $w * $h - $w * $w : $h * $h;      // twice the area where y > x
            $what = $ask === 'above' ? 'y is greater than x' : 'x is greater than y';
            $twice = $ask === 'above' ? $twice : 2 * $w * $h - $twice;
        } else {
            $s = self::r(2, $w + $h - 2);
            $twice = $s * $s - max(0, $s - $w) ** 2 - max(0, $s - $h) ** 2;   // twice the area where x + y < s
            $what = $ask === 'less' ? "x + y is less than $s" : "x + y is greater than $s";
            $twice = $ask === 'less' ? $twice : 2 * $w * $h - $twice;
        }
        return [
            'prompt' => "$start As a fraction, what is the probability that $what?",
            'fraction' => [$twice, 2 * $w * $h],
            'given' => ['w' => $w, 'h' => $h, 'ask' => $ask, 's' => $s],
        ];
    }
}
