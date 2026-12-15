<?php
declare(strict_types=1);

/**
 * Multi-skill problems of AMC 8–10 (AmcMixedPuzzles), levels 13 to 16: the
 * last two Medium levels (like questions 19 and 20 of an AMC 8) and the
 * first two Hard ones (like questions 21 and 22, where the first step has
 * to be found). A chain of percents worked backwards, digits counted by
 * cases, a lattice polygon's area, a bag given by a ratio, machines that
 * join part way, a mean after its ends are removed (13); two chords and a
 * ring, a purchase to the exact cent, water in a box, sums that collapse,
 * three clubs, fractions in lowest terms (14); regular polygons on one side,
 * a probability by the complement, remainders, areas inside a triangle, two
 * meetings on a path, powers compared (15); a box's diagonal and an ant on
 * it, committees with a condition, a weighted average worked backwards,
 * lines that fence a triangle, numbers by their count of factors, clocks
 * and calendars that cycle (16).
 */
final class AmcMixedD {
    use MixedSkillsCore;

    /** name => ['level' =>, 'skills' => [keys of AmcMixedPuzzles::SKILL_NAMES], 'about' => what the two steps are] */
    public const TYPES = [
        // Level 13
        'percent_chain_back' => ['level' => 13, 'skills' => ['percents', 'equations'], 'about' => 'Turn three changes in a row into multipliers, then undo them from the final value back to the start.'],
        'digit_count_cases' => ['level' => 13, 'skills' => ['counting', 'divisibility'], 'about' => 'A divisibility rule says what the digits must do; then count the palindromes, the rising numbers or the digit sums case by case.'],
        'lattice_polygon_area' => ['level' => 13, 'skills' => ['coordinates', 'area'], 'about' => 'Box the polygon in a rectangle from its coordinates, then take away the right triangles in the corners.'],
        'ratio_bag_probability' => ['level' => 13, 'skills' => ['probability', 'ratios'], 'about' => 'From a ratio and a total or a difference to the number of each color, then a probability for two draws without replacement.'],
        'three_quantity_rates' => ['level' => 13, 'skills' => ['rates', 'ratios'], 'about' => 'From machines, output and hours to what one machine does in an hour, then an order during which the number of machines changes.'],
        'mean_removed_added' => ['level' => 13, 'skills' => ['averages', 'systems'], 'about' => 'Each mean gives a total; two totals give each of two unknown numbers, which are then combined.'],
        // Level 14
        'chord_and_ring' => ['level' => 14, 'skills' => ['circles', 'triangles'], 'about' => 'A radius to the end of a chord makes a right triangle: find each chord\'s distance from the center, then combine them (or the ring\'s area).'],
        'exact_purchase' => ['level' => 14, 'skills' => ['systems', 'divisibility'], 'about' => 'One equation in two whole numbers: use divisibility to find one solution, step to the others, then count or compare them.'],
        'water_in_a_box' => ['level' => 14, 'skills' => ['solids', 'equations'], 'about' => 'The volume of water does not change: find it, then solve for the depth over a new base (a box on another face, or a block standing in a tank).'],
        'collapsing_sums' => ['level' => 14, 'skills' => ['sequences', 'computation'], 'about' => 'See the pattern (pairs, a difference of squares, terms that cancel), then count the pairs or simplify what is left.'],
        'three_clubs' => ['level' => 14, 'skills' => ['sets', 'inequalities'], 'about' => 'Fill a three-circle diagram from the middle outwards, or count the memberships to find the least possible overlap of all three.'],
        'lowest_terms_count' => ['level' => 14, 'skills' => ['factors', 'fractions'], 'about' => 'A fraction is in lowest terms when its top shares no prime with the bottom: factor the bottom, then count (or add) the tops.'],
        // Level 15
        'regular_polygon_angles' => ['level' => 15, 'skills' => ['angles', 'triangles'], 'about' => 'The interior angles of two regular polygons on one side give the angle between two equal sides; the isosceles triangle gives the rest.'],
        'complement_probability' => ['level' => 15, 'skills' => ['probability', 'counting'], 'about' => 'Count the arrangements that are easier to count (the opposite event, or by cases), then divide by all of them.'],
        'remainder_conditions' => ['level' => 15, 'skills' => ['remainders', 'factors'], 'about' => 'Satisfy the remainder conditions one modulus at a time, then repeat with the least common multiple to find or count the numbers.'],
        'triangle_area_ratios' => ['level' => 15, 'skills' => ['area', 'ratios'], 'about' => 'Triangles with the same height have areas in the ratio of their bases: apply that twice (or three times and subtract).'],
        'meet_twice' => ['level' => 15, 'skills' => ['distance', 'ratios'], 'about' => 'By the second meeting the two have covered three lengths of the path together, so each has gone three times as far as by the first.'],
        'powers_compared' => ['level' => 15, 'skills' => ['exponents', 'inequalities'], 'about' => 'Rewrite the powers with a common exponent (or bracket a number between powers), then count the whole numbers that fit.'],
        // Level 16
        'box_diagonal_paths' => ['level' => 16, 'skills' => ['triangles', 'solids'], 'about' => 'Find the edges of the box or unfold two of its faces flat, then use the Pythagorean theorem (twice, or on the unfolded rectangle).'],
        'restricted_committees' => ['level' => 16, 'skills' => ['counting', 'logic'], 'about' => 'Count all the choices with combinations, then take away (or build separately) the ones a condition forbids.'],
        'weighted_average_twist' => ['level' => 16, 'skills' => ['percents', 'averages'], 'about' => 'Write what stays fixed (the total, the dry part, the shots made) as an equation, then solve for a percent or a count.'],
        'lines_and_triangle' => ['level' => 16, 'skills' => ['coordinates', 'equations'], 'about' => 'Solve for where the lines cross each other and an axis (or reflect a point), then find the area of the triangle.'],
        'factor_count_puzzles' => ['level' => 16, 'skills' => ['primes', 'counting'], 'about' => 'The number of factors comes from the exponents of the prime factorization; use that to count numbers, pairs or factors.'],
        'clock_calendar_cycles' => ['level' => 16, 'skills' => ['time', 'remainders'], 'about' => 'Find the length of each cycle (12 hours gained, a week, a leap year), then when the cycles come round together.'],
    ];

    // ---------------------------------------------------------------- helpers

    private static function sup(int $n): string {
        return strtr((string)$n, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    /** A number that may be negative, with a real minus sign. */
    private static function num(int $n): string {
        return $n < 0 ? '−' . self::n(-$n) : self::n($n);
    }

    private static function pt(int $x, int $y): string {
        return '(' . self::num($x) . ', ' . self::num($y) . ')';
    }

    private static function binom(int $n, int $k): int {
        if ($k < 0 || $k > $n) {
            return 0;
        }
        $out = 1;
        for ($i = 1; $i <= $k; $i++) {
            $out = intdiv($out * ($n - $k + $i), $i);
        }
        return $out;
    }

    /** "a, b and c". */
    private static function listOf(array $items): string {
        $last = array_pop($items);
        return $items === [] ? (string)$last : implode(', ', $items) . ' and ' . $last;
    }

    /** A question whose answer is typed as a fraction: it still ends with its question mark. */
    private static function fractionAsk(string $question): string {
        return str_replace('What is the probability that', 'As a fraction, what is the probability that', $question);
    }

    /** $start after each multiplier [top, bottom] in turn, or null when a step is not whole. */
    private static function chain(int $start, array $factors): ?int {
        foreach ($factors as [$top, $bottom]) {
            if (($start * $top) % $bottom !== 0) {
                return null;
            }
            $start = intdiv($start * $top, $bottom);
        }
        return $start;
    }

    /** The line ax + by = c, written out in lowest terms with a positive first coefficient. */
    private static function lineEq(int $a, int $b, int $c): string {
        $g = self::gcd(self::gcd($a, $b), $c);
        [$a, $b, $c] = [intdiv($a, $g), intdiv($b, $g), intdiv($c, $g)];
        if ($a < 0) {
            [$a, $b, $c] = [-$a, -$b, -$c];
        }
        return ($a === 1 ? '' : $a) . 'x ' . ($b < 0 ? '−' : '+') . ' ' . (abs($b) === 1 ? '' : abs($b)) . 'y = ' . self::num($c);
    }

    // --------------------------------------------------------------- Level 13

    public static function t_percent_chain_back(): ?array {
        if (self::r(1, 6) === 1) {
            $options = [[1, 2], [1, 3], [1, 4], [1, 5], [2, 3], [2, 5], [3, 4], [1, 6]];
            $same = self::r(0, 1) === 1;
            $lost = $same ? array_fill(0, 3, self::pick([[1, 2], [1, 3], [1, 4], [1, 5], [2, 5], [1, 6]])) : [self::pick($options), self::pick($options), self::pick($options)];
            if (!$same && $lost[0] === $lost[1] && $lost[1] === $lost[2]) {
                return null;
            }
            $factors = array_map(static fn(array $f): array => [$f[1] - $f[0], $f[1]], $lost);
            [$low, $high] = [20, 900];
        } else {
            $options = [10, 20, 25, 30, 40, 50, 60, 75, -10, -20, -25, -30, -40, -50, -60, -75];
            $changes = [self::pick($options), self::pick($options), self::pick($options)];
            if (min($changes) > 0 || max($changes) < 0) {
                return null;
            }
            $factors = array_map(static fn(int $p): array => [100 + $p, 100], $changes);
            [$low, $high] = [60, 4000];
        }
        for ($base = 1; $base <= $high && self::chain($base, $factors) === null; $base++);
        $from = intdiv($low + $base - 1, $base);
        $to = intdiv($high, $base);
        if ($base > $high || $to < $from) {
            return null;
        }
        $start = $base * self::r($from, min($to, $from + 11));
        $final = self::chain($start, $factors);
        if ($final === null || $final === $start || $final < 2) {
            return null;
        }
        if (isset($lost)) {
            $f = static fn(array $x): string => $x[0] . '/' . $x[1];
            $prompt = $same
                ? 'A leaking tank loses ' . $f($lost[0]) . ' of the water that is in it every hour. After 3 hours, ' . self::count($final, 'liter') . ' of water are left. How many liters were in the tank at the start?'
                : 'Water leaks from a tank. In the first hour the tank loses ' . $f($lost[0]) . ' of its water, in the second hour it loses ' . $f($lost[1]) . ' of what was left, and in the third hour it loses ' . $f($lost[2])
                    . ' of what was then left. After the three hours, ' . self::count($final, 'liter') . ' of water are left. How many liters were in the tank at the start?';
            return ['prompt' => $prompt, 'answer' => $start, 'given' => ['kind' => 'tank', 'lost' => $lost, 'final' => $final]];
        }
        $w = static fn(int $p): string => ($p > 0 ? 'rose' : 'fell') . ' by ' . abs($p) . '%';
        if (self::r(0, 1) === 0) {
            $thing = self::pick(['bicycle', 'guitar', 'telescope', 'drone', 'sofa', 'camera']);
            $prompt = "The price of a $thing changed three times in one year. First the price " . $w($changes[0]) . ', then it ' . $w($changes[1]) . ', and then it ' . $w($changes[2])
                . ', each change being a percent of the price just before it. After the three changes the price was $' . self::n($final) . '. What was the price, in dollars, at the start of the year?';
        } else {
            [$things, $where] = self::pick([['members', 'in a chess club'], ['fish', 'in a pond'], ['trees', 'in an orchard'], ['birds', 'on an island'], ['students', 'at a school']]);
            $prompt = "The number of $things $where changed for three years. In the first year the number " . $w($changes[0]) . ', in the second year it ' . $w($changes[1]) . ', and in the third year it ' . $w($changes[2])
                . ', each change being a percent of the number at the start of that year. At the end of the three years there were ' . self::n($final) . " $things. How many $things were there at the start?";
        }
        return ['prompt' => $prompt, 'answer' => $start, 'given' => ['kind' => 'percent', 'changes' => $changes, 'final' => $final]];
    }

    public static function t_digit_count_cases(): ?array {
        $word = [3 => 'three', 4 => 'four', 5 => 'five'];
        $kind = self::pick(['palindrome', 'increasing', 'sum']);
        $count = 0;
        if ($kind === 'palindrome') {
            $len = self::r(3, 5);
            $d = self::pick($len === 4 ? [3, 4, 6, 7, 9, 12, 15] : [3, 4, 6, 7, 9, 11, 12, 15]);
            for ($a = 1; $a <= 9; $a++) {
                for ($b = 0; $b <= 9; $b++) {
                    for ($c = 0; $c <= ($len === 5 ? 9 : 0); $c++) {
                        $value = [3 => 101 * $a + 10 * $b, 4 => 1001 * $a + 110 * $b, 5 => 10001 * $a + 1010 * $b + 100 * $c][$len];
                        $count += $value % $d === 0 ? 1 : 0;
                    }
                }
            }
            $like = [3 => '353', 4 => '3,443', 5 => '12,321'][$len];
            $prompt = "A palindrome is a number that reads the same forwards and backwards, like $like. How many {$word[$len]}-digit palindromes are multiples of $d?";
            $given = ['kind' => $kind, 'len' => $len, 'cond' => $d, 'sum' => 0];
        } elseif ($kind === 'increasing') {
            $len = self::r(3, 4);
            $cond = self::pick(['even', 'odd', 3, 5, 4]);
            for ($mask = 1; $mask < 512; $mask++) {
                $value = 0;
                $digits = 0;
                for ($digit = 1; $digit <= 9; $digit++) {
                    if ($mask >> ($digit - 1) & 1) {
                        $value = 10 * $value + $digit;
                        $digits++;
                    }
                }
                $count += ($digits === $len && self::fits($value, $cond)) ? 1 : 0;
            }
            $like = $len === 3 ? '258' : '2,589';
            $prompt = "In the number $like, each digit is greater than the digit before it. How many {$word[$len]}-digit numbers with this property are " . self::condWords($cond) . '?';
            $given = ['kind' => $kind, 'len' => $len, 'cond' => $cond, 'sum' => 0];
        } else {
            $len = self::r(3, 4);
            $sum = $len === 3 ? self::r(6, 15) : self::r(5, 10);
            $cond = self::pick(['even', 'odd', 5]);
            for ($front = 10 ** ($len - 2); $front < 10 ** ($len - 1); $front++) {
                $rest = $sum - array_sum(str_split((string)$front));
                $count += ($rest >= 0 && $rest <= 9 && self::fits($rest, $cond)) ? 1 : 0;   // the last digit decides all three conditions
            }
            $prompt = "How many {$word[$len]}-digit numbers are " . self::condWords($cond) . " and have digits that add up to $sum?";
            $given = ['kind' => $kind, 'len' => $len, 'cond' => $cond, 'sum' => $sum];
        }
        if ($count < 4 || $count > 150) {
            return null;
        }
        return ['prompt' => $prompt, 'answer' => $count, 'given' => $given];
    }

    private static function fits(int $value, $cond): bool {
        return $cond === 'even' ? $value % 2 === 0 : ($cond === 'odd' ? $value % 2 === 1 : $value % $cond === 0);
    }

    private static function condWords($cond): string {
        return is_int($cond) ? "multiples of $cond" : $cond;
    }

    public static function t_lattice_polygon_area(): ?array {
        [$w, $h] = [self::r(5, 12), self::r(4, 10)];
        if (self::r(1, 3) === 1) {
            [$a, $c, $b, $d] = [self::r(1, $w - 1), self::r(1, $w - 1), self::r(1, $h - 1), self::r(1, $h - 1)];
            $points = [[$a, 0], [$w, $b], [$c, $h], [0, $d]];
            $cut = $a * $d + ($w - $a) * $b + ($w - $c) * ($h - $b) + $c * ($h - $d);
        } else {
            $corners = self::shuffled([0, 1, 2, 3]);
            $corners = array_slice($corners, 0, self::r(1, 2));
            $cx = $cy = [0, 0, 0, 0];
            $cut = 0;
            foreach ($corners as $corner) {
                $cx[$corner] = self::r(1, intdiv($w - 1, 2));
                $cy[$corner] = self::r(1, intdiv($h - 1, 2));
                $cut += $cx[$corner] * $cy[$corner];
            }
            $points = array_merge(
                $cx[0] ? [[0, $cy[0]], [$cx[0], 0]] : [[0, 0]],
                $cx[1] ? [[$w - $cx[1], 0], [$w, $cy[1]]] : [[$w, 0]],
                $cx[2] ? [[$w, $h - $cy[2]], [$w - $cx[2], $h]] : [[$w, $h]],
                $cx[3] ? [[$cx[3], $h], [0, $h - $cy[3]]] : [[0, $h]]
            );
        }
        if ($cut % 2 !== 0) {
            return null;
        }
        [$ox, $oy] = [self::r(-4, 3), self::r(-4, 3)];
        $turn = self::r(0, count($points) - 1);
        $points = array_merge(array_slice($points, $turn), array_slice($points, 0, $turn));
        if (self::r(0, 1) === 1) {
            $points = array_reverse($points);
        }
        $points = array_map(static fn(array $p): array => [$p[0] + $ox, $p[1] + $oy], $points);
        $name = [4 => 'quadrilateral', 5 => 'pentagon', 6 => 'hexagon'][count($points)];
        return [
            'prompt' => "The vertices of a $name, in order around it, are " . self::listOf(array_map(static fn(array $p): string => self::pt($p[0], $p[1]), $points)) . '. What is its area, in square units?',
            'answer' => $w * $h - intdiv($cut, 2),
            'given' => ['points' => $points],
        ];
    }

    public static function t_ratio_bag_probability(): ?array {
        $k = self::r(2, 3);
        $colors = array_slice(self::shuffled(['red', 'blue', 'green', 'yellow', 'white', 'black']), 0, $k);
        $parts = [];
        for ($i = 0; $i < $k; $i++) {
            $parts[] = self::r(1, $k === 2 ? 5 : 4);
        }
        if (array_reduce($parts, fn(int $g, int $x): int => self::gcd($g, $x), 0) !== 1 || count(array_unique($parts)) === 1) {
            return null;
        }
        $unit = self::r(1, 5);
        $total = $unit * array_sum($parts);
        if ($total < 6 || $total > 30) {
            return null;
        }
        $counts = array_map(static fn(int $p): int => $p * $unit, $parts);
        $thing = self::pick(['marbles', 'beads', 'buttons', 'counters']);
        $ratio = implode(' : ', $parts);
        if (self::r(0, 1) === 0) {
            $info = ['total', $total, 0, 0];
            $start = "A bag holds $total $thing, each " . implode(' or ', $k === 2 ? $colors : [$colors[0] . ', ' . $colors[1], $colors[2]]) . '. The numbers of ' . self::listOf($colors) . " $thing are in the ratio $ratio.";
        } else {
            $order = self::shuffled(range(0, $k - 1));
            [$i, $j] = $parts[$order[0]] > $parts[$order[1]] ? [$order[0], $order[1]] : [$order[1], $order[0]];
            if ($parts[$i] === $parts[$j]) {
                return null;
            }
            $more = $counts[$i] - $counts[$j];
            if ($more < 2) {
                return null;                                        // "1 more marbles"
            }
            $info = ['more', $more, $i, $j];
            $start = 'A bag holds only ' . self::listOf($colors) . " $thing, in the ratio $ratio. There are $more more {$colors[$i]} $thing than {$colors[$j]} $thing in the bag.";
        }
        $t = self::r(0, $k - 1);
        $ask = self::pick($k === 2 ? ['one', 'same', 'both'] : ['one', 'same', 'different']);
        $same = 0;
        foreach ($counts as $c) {
            $same += $c * ($c - 1);
        }
        $all = $total * ($total - 1);
        $top = ['one' => 2 * $counts[$t] * ($total - $counts[$t]), 'same' => $same, 'different' => $all - $same, 'both' => $counts[$t] * ($counts[$t] - 1)][$ask];
        if ($top <= 0 || $top >= $all) {
            return null;
        }
        $what = ['one' => "exactly one of them is {$colors[$t]}", 'same' => 'the two are the same color', 'different' => 'the two are different colors', 'both' => "both of them are {$colors[$t]}"][$ask];
        return [
            'prompt' => self::fractionAsk("$start Two $thing are taken out at random, one after the other, without putting the first one back. What is the probability that $what?"),
            'fraction' => [$top, $all],
            'given' => ['colors' => $colors, 'parts' => $parts, 'info' => $info, 'ask' => $ask, 'target' => $t],
        ];
    }

    public static function t_three_quantity_rates(): ?array {
        [$a, $c, $rate] = [self::r(3, 8), self::r(2, 6), self::r(2, 12)];
        $b = $a * $c * $rate;
        $m1 = self::r(2, 9);
        $change = self::pick([-3, -2, -1, 1, 2, 3, 4]);
        $m2 = $m1 + $change;
        [$h1, $h2] = [self::r(2, 6), self::r(2, 8)];
        if ($m2 < 1 || $m1 === $a || $h1 === $c) {
            return null;
        }
        $order = $rate * ($m1 * $h1 + $m2 * $h2);
        [$machines, $parts, $make] = self::pick([['machines', 'parts', 'make'], ['printers', 'posters', 'print'], ['ovens', 'loaves', 'bake'], ['robots', 'toys', 'build'], ['looms', 'rugs', 'weave']]);
        $one = substr($machines, 0, -1);
        $then = $change > 0
            ? ($change === 1 ? "1 more $one joins them" : "$change more $machines join them")
            : (abs($change) === 1 ? "1 of the $machines breaks down and stops" : abs($change) . " of the $machines break down and stop");
        return [
            'prompt' => "Working at the same steady rate, $a $machines $make " . self::n($b) . " $parts in $c hours. An order for " . self::n($order) . " $parts is started on $m1 of these $machines. After "
                . self::count($h1, 'hour') . ", $then. How many hours does the whole order take, from start to finish?",
            'answer' => $h1 + $h2,
            'given' => ['a' => $a, 'b' => $b, 'c' => $c, 'order' => $order, 'm1' => $m1, 'h1' => $h1, 'change' => $change],
        ];
    }

    public static function t_mean_removed_added(): ?array {
        $n = self::r(5, 10);
        $mean = self::r(20, 60);
        if (self::r(0, 1) === 0) {
            [$d1, $d2] = [self::r(1, 4), self::r(1, 4)];
            $largest = $mean + ($n - 1) * $d1;
            $smallest = $mean - ($n - 1) * $d2;
            $rest = $n * $mean - $largest - $smallest;                 // the other numbers must fit strictly between the two
            if ($smallest < 1 || $rest <= ($smallest + 1) * ($n - 2) || $rest >= ($largest - 1) * ($n - 2)) {
                return null;
            }
            $ask = self::pick(['range', 'largest', 'smallest', 'sum']);
            $question = [
                'range' => 'What is the difference between the largest number in the list and the smallest?',
                'largest' => 'What is the largest number in the list?',
                'smallest' => 'What is the smallest number in the list?',
                'sum' => 'What is the sum of the largest number in the list and the smallest?',
            ][$ask];
            return [
                'prompt' => "The mean of a list of $n numbers is $mean. If the largest number is removed, the mean of the other " . ($n - 1) . ' numbers is ' . ($mean - $d1)
                    . '. If the smallest number is removed instead, the mean of the other ' . ($n - 1) . ' numbers is ' . ($mean + $d2) . ". $question",
                'answer' => ['range' => $largest - $smallest, 'largest' => $largest, 'smallest' => $smallest, 'sum' => $largest + $smallest][$ask],
                'given' => ['kind' => 'ends', 'n' => $n, 'mean' => $mean, 'm1' => $mean - $d1, 'm2' => $mean + $d2, 'ask' => $ask],
            ];
        }
        $m1 = $mean + self::pick([-3, -2, -1, 1, 2, 3]);
        $m2 = $mean + self::pick([-4, -3, -2, -1, 1, 2, 3, 4]);
        $removed = $n * $mean - ($n - 1) * $m1;
        $added = $n * $m2 - ($n - 1) * $m1;
        if ($removed < 1 || $added < 1 || $removed === $added) {
            return null;
        }
        $ask = self::pick(['added', 'sum', 'difference']);
        $question = [
            'added' => 'What number was put in?',
            'sum' => 'What is the sum of the number that was taken out and the number that was put in?',
            'difference' => 'What is the difference between the number that was taken out and the number that was put in (the larger minus the smaller)?',
        ][$ask];
        return [
            'prompt' => "The mean of a list of $n numbers is $mean. One number is taken out, and the mean of the other " . ($n - 1) . " numbers is $m1. Then a new number is put in, and the mean of the $n numbers now in the list is $m2. $question",
            'answer' => ['added' => $added, 'sum' => $removed + $added, 'difference' => abs($removed - $added)][$ask],
            'given' => ['kind' => 'swap', 'n' => $n, 'mean' => $mean, 'm1' => $m1, 'm2' => $m2, 'ask' => $ask],
        ];
    }

    // --------------------------------------------------------------- Level 14

    public static function t_chord_and_ring(): ?array {
        if (self::r(1, 6) === 1) {
            $chord = 2 * self::r(3, 24);
            return [
                'prompt' => "Two circles have the same center. A chord of the larger circle is $chord cm long and just touches the smaller circle (it is tangent to it). The area of the ring between the two circles is kπ square centimeters. What is k?",
                'answer' => intdiv($chord, 2) ** 2,
                'given' => ['kind' => 'ring', 'chord' => $chord],
            ];
        }
        $triples = [5 => [[3, 4]], 10 => [[6, 8]], 13 => [[5, 12]], 15 => [[9, 12]], 17 => [[8, 15]], 20 => [[12, 16]], 25 => [[7, 24], [15, 20]], 26 => [[10, 24]], 30 => [[18, 24]],
            50 => [[14, 48], [30, 40]], 65 => [[16, 63], [25, 60], [33, 56], [39, 52]]];
        $radius = self::pick(array_keys($triples));
        $one = self::pick($triples[$radius]);
        $two = self::pick($triples[$radius]);
        [$h1, $d1] = self::shuffled($one);
        [$h2, $d2] = self::shuffled($two);
        if ($h1 === $h2) {
            return null;
        }
        $between = self::r(0, 1) === 1;
        return [
            'prompt' => "Two parallel chords of a circle of radius $radius cm are " . 2 * $h1 . ' cm and ' . 2 * $h2 . ' cm long, and '
                . ($between ? 'the center of the circle lies between them' : 'both chords are on the same side of the center') . '. How many centimeters apart are the two chords?',
            'answer' => $between ? $d1 + $d2 : abs($d1 - $d2),
            'given' => ['kind' => 'chords', 'radius' => $radius, 'chords' => [2 * $h1, 2 * $h2], 'between' => $between],
        ];
    }

    public static function t_exact_purchase(): ?array {
        $unit = self::pick([100, 100, 5, 10, 25]);
        [$a, $b] = [self::r(2, 9), self::r(3, 13)];
        if ($a >= $b || self::gcd($a, $b) !== 1 || ($unit === 100 && $b > 9)) {
            return null;
        }
        $total = self::r($a * $b + $a + $b, 4 * $a * $b);
        $sums = [];
        for ($x = 1; $a * $x < $total; $x++) {
            if (($total - $a * $x) % $b === 0) {
                $sums[] = $x + intdiv($total - $a * $x, $b);
            }
        }
        if (count($sums) < 3 || count($sums) > 7) {
            return null;
        }
        [$who] = self::names(1);
        [$cheap, $dear] = self::pick([['pencil', 'pen'], ['sticker', 'badge'], ['cookie', 'muffin'], ['marble', 'whistle'], ['postcard', 'poster'], ['balloon', 'kite']]);
        $price = static fn(int $cents): string => $cents < 100 ? "$cents cents" : self::money($cents);
        $ask = self::pick(['ways', 'most', 'fewest']);
        $question = [
            'ways' => "In how many different ways (how many {$cheap}s and how many {$dear}s) could $who have done this?",
            'most' => "What is the largest number of things $who could have bought?",
            'fewest' => "What is the smallest number of things $who could have bought?",
        ][$ask];
        return [
            'prompt' => "A $cheap costs " . $price($a * $unit) . " and a $dear costs " . $price($b * $unit) . ". $who spends exactly " . self::money($total * $unit) . " on {$cheap}s and {$dear}s, and buys at least one of each. $question",
            'answer' => ['ways' => count($sums), 'most' => max($sums), 'fewest' => min($sums)][$ask],
            'given' => ['a' => $a * $unit, 'b' => $b * $unit, 'total' => $total * $unit, 'ask' => $ask],
        ];
    }

    public static function t_water_in_a_box(): ?array {
        if (self::r(1, 3) === 1) {
            // a sealed box p × q × r standing on its p × q face, then on its q × r face
            [$p, $q, $r] = [2 * self::r(3, 15), 2 * self::r(3, 15), 2 * self::r(3, 15)];
            $depth = self::r(2, $r - 2);
            if (count(array_unique([$p, $q, $r])) < 3 || ($p * $depth) % $r !== 0) {
                return null;
            }
            return [
                'prompt' => "A sealed glass box is $p cm long, $q cm wide and $r cm tall. It stands on a table on its $p cm by $q cm face, and the water in it is $depth cm deep. The box is turned to stand on its $q cm by $r cm face. How deep is the water now, in centimeters?",
                'answer' => intdiv($p * $depth, $r),
                'given' => ['kind' => 'tipped', 'p' => $p, 'q' => $q, 'r' => $r, 'depth' => $depth],
            ];
        }
        [$length, $width] = [self::r(6, 20), self::r(5, 15)];
        [$p, $q] = [self::r(2, $length - 2), self::r(2, $width - 2)];
        $depth = self::r(3, 15);
        $under = self::r(1, 3) === 1;
        if ($length < $width || $p < $q) {
            return null;
        }
        if ($under) {
            $height = self::r(2, $depth);
            if (($p * $q * $height) % ($length * $width) !== 0) {
                return null;
            }
            $now = $depth + intdiv($p * $q * $height, $length * $width);
        } else {
            if (($length * $width * $depth) % ($length * $width - $p * $q) !== 0) {
                return null;
            }
            $now = intdiv($length * $width * $depth, $length * $width - $p * $q);
            $height = $now + self::r(1, 6);
        }
        return [
            'prompt' => "A tank has a rectangular base $length cm by $width cm and holds water $depth cm deep. A solid metal block with a base $p cm by $q cm and a height of $height cm is stood on its base on the bottom of the tank. No water spills over. How deep is the water now, in centimeters?",
            'answer' => $now,
            'given' => ['kind' => 'block', 'length' => $length, 'width' => $width, 'depth' => $depth, 'p' => $p, 'q' => $q, 'height' => $height],
        ];
    }

    public static function t_collapsing_sums(): ?array {
        switch (self::pick(['unit', 'unit', 'alternating', 'squares', 'evens_odds', 'product'])) {
            case 'unit':
                $a = self::pick([1, 1, 1, 2, 3, 4]);
                $b = $a + self::r(5, 36);
                $g = self::gcd($b + 1 - $a, $a * ($b + 1));
                $t = static fn(int $k): string => "1/($k × " . ($k + 1) . ')';
                return [
                    'prompt' => 'The sum ' . $t($a) . ' + ' . $t($a + 1) . ' + ' . $t($a + 2) . ' + … + ' . $t($b) . ' is equal to the fraction m/n in lowest terms. What is m + n?',
                    'answer' => intdiv($b + 1 - $a, $g) + intdiv($a * ($b + 1), $g),
                    'given' => ['kind' => 'unit', 'a' => $a, 'b' => $b],
                ];
            case 'alternating':
                $n = 2 * self::r(20, 499) + 1;
                return [
                    'prompt' => 'What is the value of 1 − 2 + 3 − 4 + 5 − 6 + … − ' . ($n - 1) . " + $n?",
                    'answer' => intdiv($n + 1, 2),
                    'given' => ['kind' => 'alternating', 'n' => $n],
                ];
            case 'squares':
                $n = 2 * self::r(5, 50);
                return [
                    'prompt' => "What is the value of {$n}² − " . ($n - 1) . '² + ' . ($n - 2) . '² − ' . ($n - 3) . '² + … + 4² − 3² + 2² − 1²?',
                    'answer' => intdiv($n * ($n + 1), 2),
                    'given' => ['kind' => 'squares', 'n' => $n],
                ];
            case 'evens_odds':
                $n = self::r(30, 500);
                $step = self::pick([2, 3]);
                return $step === 2 ? [
                    'prompt' => 'What is the value of (2 + 4 + 6 + … + ' . self::n(2 * $n) . ') − (1 + 3 + 5 + … + ' . self::n(2 * $n - 1) . ')?',
                    'answer' => $n,
                    'given' => ['kind' => 'evens_odds', 'n' => $n, 'step' => 2],
                ] : [
                    'prompt' => 'What is the value of (3 + 6 + 9 + … + ' . self::n(3 * $n) . ') − (2 + 5 + 8 + … + ' . self::n(3 * $n - 1) . ')?',
                    'answer' => $n,
                    'given' => ['kind' => 'evens_odds', 'n' => $n, 'step' => 3],
                ];
            default:
                $n = 2 * self::r(5, 99) + 1;
                return [
                    'prompt' => "What is the value of the product (1 + 1/2) × (1 + 1/3) × (1 + 1/4) × … × (1 + 1/$n)?",
                    'answer' => intdiv($n + 1, 2),
                    'given' => ['kind' => 'product', 'n' => $n],
                ];
        }
    }

    public static function t_three_clubs(): ?array {
        $clubs = self::pick([['art', 'chess', 'drama'], ['music', 'science', 'hiking'], ['robotics', 'debate', 'coding'], ['math', 'film', 'garden']]);
        [$x, $y, $z] = $clubs;
        if (self::r(1, 3) === 1) {
            $total = self::r(20, 28);
            [$a, $b, $c] = [$total - self::r(2, 9), $total - self::r(2, 9), $total - self::r(2, 9)];
            if ($a + $b + $c - 2 * $total < 1 || count(array_unique([$a, $b, $c])) < 3) {
                return null;
            }
            return [
                'prompt' => "In a class of $total students, $a are in the $x club, $b are in the $y club and $c are in the $z club. What is the smallest possible number of students who are in all three clubs?",
                'answer' => $a + $b + $c - 2 * $total,
                'given' => ['kind' => 'least', 'total' => $total, 'sizes' => [$a, $b, $c], 'clubs' => $clubs],
            ];
        }
        $all = self::r(2, 6);
        [$xy, $yz, $xz] = [self::r(1, 6), self::r(1, 6), self::r(1, 6)];
        [$ox, $oy, $oz] = [self::r(2, 10), self::r(2, 10), self::r(2, 10)];
        $none = self::r(2, 9);
        $total = $all + $xy + $yz + $xz + $ox + $oy + $oz + $none;
        $ask = self::pick(['one', 'two', 'none', 'only']);
        $start = in_array($ask, ['none'], true) ? "In a grade of $total students, " : 'At a school, ';
        $question = [
            'one' => 'How many students are in exactly one of the three clubs?',
            'two' => 'How many students are in exactly two of the three clubs?',
            'none' => 'How many students in the grade are in none of the three clubs?',
            'only' => "How many students are in the $x club and in neither of the other two?",
        ][$ask];
        return [
            'prompt' => $start . ($all + $xy + $xz + $ox) . " students are in the $x club, " . ($all + $xy + $yz + $oy) . " are in the $y club and " . ($all + $yz + $xz + $oz) . " are in the $z club. Of these, "
                . ($xy + $all) . " are in both $x and $y, " . ($yz + $all) . " are in both $y and $z, " . ($xz + $all) . " are in both $x and $z, and $all are in all three. $question",
            'answer' => ['one' => $ox + $oy + $oz, 'two' => $xy + $yz + $xz, 'none' => $none, 'only' => $ox][$ask],
            'given' => ['kind' => 'regions', 'total' => $total, 'sizes' => [$all + $xy + $xz + $ox, $all + $xy + $yz + $oy, $all + $yz + $xz + $oz],
                'pairs' => [$xy + $all, $yz + $all, $xz + $all], 'all' => $all, 'ask' => $ask, 'clubs' => $clubs],
        ];
    }

    public static function t_lowest_terms_count(): ?array {
        $n = self::pick([12, 18, 20, 24, 28, 30, 36, 40, 42, 45, 48, 50, 54, 56, 60, 63, 66, 70, 72, 75, 80, 84, 90, 96, 100, 105, 108, 120]);
        $phi = $n;
        for ($p = 2, $left = $n; $left > 1; $p++) {
            if ($left % $p === 0) {
                $phi = intdiv($phi, $p) * ($p - 1);
                while ($left % $p === 0) {
                    $left = intdiv($left, $p);
                }
            }
        }
        $ask = self::pick(['count', 'not', 'sum']);
        $question = [
            'count' => 'How many of these fractions are in lowest terms?',
            'not' => 'How many of these fractions are not in lowest terms?',
            'sum' => 'What is the sum of the numerators of the ones that are in lowest terms?',
        ][$ask];
        return [
            'prompt' => "Look at the fractions 1/$n, 2/$n, 3/$n, …, " . ($n - 1) . "/$n. $question",
            'answer' => ['count' => $phi, 'not' => $n - 1 - $phi, 'sum' => intdiv($n * $phi, 2)][$ask],
            'given' => ['n' => $n, 'ask' => $ask],
        ];
    }

    // --------------------------------------------------------------- Level 15

    public static function t_regular_polygon_angles(): ?array {
        $interior = [3 => 60, 4 => 90, 5 => 108, 6 => 120, 9 => 140, 10 => 144, 12 => 150];
        $n = self::pick([4, 5, 6, 9, 10, 12]);
        $m = self::pick([3, 4, 5]);
        $inside = self::r(0, 1) === 1;
        if ($m > $n || ($inside && $m === $n)) {
            return null;
        }
        $around = 360 - $interior[$n] - $interior[$m];
        $apex = $inside ? $interior[$n] - $interior[$m] : min($around, 360 - $around);
        if ($apex >= 180 || $apex <= 0 || $apex % 2 !== 0) {
            return null;
        }
        $base = intdiv(180 - $apex, 2);
        $ask = self::pick(['BCP', 'PCD']);
        $answer = $ask === 'BCP' ? $base : (($inside || $around > 180) ? $interior[$n] - $base : $interior[$n] + $base);
        if ($answer <= 0 || $answer >= 180) {
            return null;
        }
        $letters = substr('ABCDEFGHIJKL', 0, $n);
        $big = [4 => 'a square', 5 => 'a regular pentagon', 6 => 'a regular hexagon', 9 => 'a regular polygon with 9 sides', 10 => 'a regular polygon with 10 sides', 12 => 'a regular polygon with 12 sides'][$n];
        $bigName = [4 => 'square', 5 => 'pentagon', 6 => 'hexagon'][$n] ?? 'polygon';
        $small = [3 => 'An equilateral triangle ABP', 4 => 'A square ABPQ', 5 => 'A regular pentagon ABPQR'][$m];
        $order = [3 => '', 4 => ' (its vertices are A, B, P, Q in order)', 5 => ' (its vertices are A, B, P, Q, R in order)'][$m];
        $where = $inside ? "inside the $bigName" : ($n === $m ? "outside $letters" : "outside the $bigName");
        return [
            'prompt' => "$letters is $big, with its vertices named in order. $small is drawn on side AB, $where$order. How many degrees is angle $ask?",
            'answer' => $answer,
            'given' => ['n' => $n, 'm' => $m, 'inside' => $inside, 'ask' => $ask],
        ];
    }

    public static function t_complement_probability(): ?array {
        switch (self::pick(['row', 'row', 'coins', 'choose', 'choose'])) {
            case 'row':
                $n = self::r(5, 9);
                $round = self::r(0, 1) === 1;
                $apart = self::r(0, 2) > 0;
                [$a, $b] = self::names(2);
                $adjacent = $round ? [2, $n - 1] : [2, $n];
                $friends = [5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine'][$n];
                $where = $round ? "$friends friends, $a and $b among them, sit down at random in the $n seats around a round table" : "$friends friends, $a and $b among them, sit down at random in a row of $n seats";
                return [
                    'prompt' => self::fractionAsk("$where. What is the probability that $a and $b are " . ($apart ? 'not ' : '') . 'in seats next to each other?'),
                    'fraction' => $apart ? [$adjacent[1] - 2, $adjacent[1]] : $adjacent,
                    'given' => ['kind' => 'row', 'n' => $n, 'round' => $round, 'apart' => $apart],
                ];
            case 'coins':
                $n = self::r(4, 9);
                [$f0, $f1] = [1, 2];                                    // strings of length 0 and 1 with no two heads together
                for ($i = 2; $i <= $n; $i++) {
                    [$f0, $f1] = [$f1, $f0 + $f1];
                }
                $none = self::r(0, 1) === 1;
                return [
                    'prompt' => self::fractionAsk("A fair coin is flipped $n times. What is the probability that " . ($none ? 'heads never comes up twice in a row' : 'heads comes up at least twice in a row somewhere') . '?'),
                    'fraction' => [$none ? $f1 : 2 ** $n - $f1, 2 ** $n],
                    'given' => ['kind' => 'coins', 'n' => $n, 'none' => $none],
                ];
            default:
                [$g1, $g2] = self::pick([['boys', 'girls'], ['sixth graders', 'seventh graders'], ['red cards', 'black cards'], ['apples', 'pears']]);
                [$a, $b] = [self::r(2, 7), self::r(2, 7)];
                $k = self::r(3, 4);
                if ($a + $b <= $k + 1) {
                    return null;
                }
                $all = self::binom($a + $b, $k);
                $ask = self::pick(['both', 'two']);
                $top = $ask === 'both' ? $all - self::binom($a, $k) - self::binom($b, $k) : $all - self::binom($a, $k) - $b * self::binom($a, $k - 1);
                if ($top <= 0 || $top >= $all) {
                    return null;
                }
                $people = in_array($g1, ['boys', 'sixth graders'], true);
                $start = $people ? "A group has $a $g1 and $b $g2. " . ucfirst([3 => 'three', 4 => 'four'][$k]) . ' of them are chosen at random.'
                    : "A box holds $a $g1 and $b $g2. " . ucfirst([3 => 'three', 4 => 'four'][$k]) . ' of them are taken out at random.';
                $what = $ask === 'both' ? "at least one of the $g1 and at least one of the $g2 are among them" : "at least two of the $g2 are among them";
                return [
                    'prompt' => self::fractionAsk("$start What is the probability that $what?"),
                    'fraction' => [$top, $all],
                    'given' => ['kind' => 'choose', 'a' => $a, 'b' => $b, 'k' => $k, 'ask' => $ask],
                ];
        }
    }

    public static function t_remainder_conditions(): ?array {
        if (self::r(1, 3) === 1) {
            $m = self::pick([6, 10, 12, 14, 15, 20, 21, 30]);
            $limit = self::r(40, 250);
            $good = 0;
            $extra = 0;
            for ($residue = 1; $residue <= $m; $residue++) {
                if ($residue * ($residue + 1) % $m === 0) {
                    $good++;
                    $extra += $residue <= $limit % $m ? 1 : 0;
                }
            }
            return [
                'prompt' => "For how many whole numbers n from 1 to $limit is n² + n a multiple of $m?",
                'answer' => intdiv($limit, $m) * $good + $extra,
                'given' => ['kind' => 'product', 'm' => $m, 'limit' => $limit],
            ];
        }
        $moduli = self::pick([[3, 4, 5], [3, 4, 7], [3, 5, 7], [3, 5, 8], [4, 5, 7], [3, 7, 8], [4, 5, 9], [3, 4, 11], [3, 5, 11], [5, 7, 8], [4, 7, 9], [5, 7, 9], [3, 8, 11], [4, 5, 11], [3, 7, 11], [5, 8, 9]]);
        $period = array_product($moduli);
        $x = self::r(1, $period - 1);
        $remainders = array_map(static fn(int $mod): int => $x % $mod, $moduli);
        if (in_array(0, $remainders, true) || count(array_unique($remainders)) === 1) {
            return null;
        }
        $ask = self::pick(['smallest', 'largest', 'count']);
        $leaves = 'leaves a remainder of ' . $remainders[0] . ' when it is divided by ' . $moduli[0] . ', a remainder of ' . $remainders[1] . ' when it is divided by ' . $moduli[1]
            . ' and a remainder of ' . $remainders[2] . ' when it is divided by ' . $moduli[2];
        if ($ask === 'smallest') {
            if ($x < 30) {
                return null;
            }
            return ['prompt' => "What is the smallest positive whole number that $leaves?", 'answer' => $x, 'given' => ['kind' => 'three', 'moduli' => $moduli, 'remainders' => $remainders, 'ask' => $ask]];
        }
        if ($ask === 'largest') {
            return ['prompt' => "What is the largest three-digit number that $leaves?", 'answer' => $x + $period * intdiv(999 - $x, $period),
                'given' => ['kind' => 'three', 'moduli' => $moduli, 'remainders' => $remainders, 'ask' => $ask]];
        }
        return ['prompt' => "A whole number $leaves. How many whole numbers from 1 to 1,000 do this?", 'answer' => intdiv(1000 - $x, $period) + 1,
            'given' => ['kind' => 'three', 'moduli' => $moduli, 'remainders' => $remainders, 'ask' => $ask]];
    }

    public static function t_triangle_area_ratios(): ?array {
        $ratio = static function (): array {
            for (;;) {
                [$p, $q] = [self::r(1, 4), self::r(1, 4)];
                if (self::gcd($p, $q) === 1) {
                    return [$p, $q];
                }
            }
        };
        $kind = self::pick(['corner', 'inner', 'cevian']);
        if ($kind === 'corner') {
            [$r1, $r2] = [$ratio(), $ratio()];
            $ask = self::pick(['ADE', 'BCED']);
            $bottom = ($r1[0] + $r1[1]) * ($r2[0] + $r2[1]);
            $top = $ask === 'ADE' ? $r1[0] * $r2[0] : $bottom - $r1[0] * $r2[0];
            $ratios = [$r1, $r2];
            $text = "Point D is on side AB with AD : DB = {$r1[0]} : {$r1[1]}, and point E is on side AC with AE : EC = {$r2[0]} : {$r2[1]}. What is the area of "
                . ($ask === 'ADE' ? 'triangle ADE' : 'quadrilateral BCED') . ', in square centimeters?';
        } elseif ($kind === 'inner') {
            [$r1, $r2, $r3] = [$ratio(), $ratio(), $ratio()];
            $ask = 'DEF';
            [$s1, $s2, $s3] = [$r1[0] + $r1[1], $r2[0] + $r2[1], $r3[0] + $r3[1]];
            $bottom = $s1 * $s2 * $s3;
            // the corners at A (AD, AF), at B (BD, BE) and at C (CE, CF)
            $top = $bottom - $r1[0] * $r3[1] * $s2 - $r1[1] * $r2[0] * $s3 - $r2[1] * $r3[0] * $s1;
            $ratios = [$r1, $r2, $r3];
            $text = "Point D is on side AB with AD : DB = {$r1[0]} : {$r1[1]}, point E is on side BC with BE : EC = {$r2[0]} : {$r2[1]}, and point F is on side CA with CF : FA = {$r3[0]} : {$r3[1]}. What is the area of triangle DEF, in square centimeters?";
        } else {
            [$r1, $r2] = [$ratio(), $ratio()];
            $ask = self::pick(['BEC', 'ABE', 'CDE']);
            $bottom = ($r1[0] + $r1[1]) * ($r2[0] + $r2[1]);
            $top = ['BEC' => $r2[1] * ($r1[0] + $r1[1]), 'ABE' => $r1[0] * $r2[0], 'CDE' => $r1[1] * $r2[1]][$ask];
            $ratios = [$r1, $r2];
            $text = "Point D is on side BC with BD : DC = {$r1[0]} : {$r1[1]}, and point E is on segment AD with AE : ED = {$r2[0]} : {$r2[1]}. What is the area of triangle $ask, in square centimeters?";
        }
        $g = self::gcd($top, $bottom);
        $unit = intdiv($bottom, $g);
        if ($unit === 1 || $unit > 240) {
            return null;
        }
        $area = $unit * self::r(intdiv(23, $unit) + 1, max(intdiv(23, $unit) + 1, intdiv(480, $unit)));
        return [
            'prompt' => "Triangle ABC has an area of $area square centimeters. $text",
            'answer' => intdiv($area * $top, $bottom),
            'given' => ['kind' => $kind, 'area' => $area, 'ratios' => $ratios, 'ask' => $ask],
        ];
    }

    public static function t_meet_twice(): ?array {
        [$a, $b] = self::names(2);
        $kind = self::pick(['two', 'two', 'ratio', 'dog']);
        if ($kind === 'two') {
            $length = 10 * self::r(30, 150);
            $first = 10 * self::r(intdiv($length, 30) + 1, intdiv(2 * $length, 30));
            $second = 3 * $first - $length;
            if (3 * $first >= 2 * $length || $second <= 0 || 2 * $first === $length) {
                return null;
            }
            return [
                'prompt' => "$a and $b start at the same moment from opposite ends of a straight path and walk toward each other, each at a steady speed. They first pass each other $first meters from the end where $a started. "
                    . "Each walks on to the far end, turns around at once and walks back. After both have turned around, they pass each other for the second time, $second meters from the end where $b started. How many meters long is the path?",
                'answer' => $length,
                'given' => ['kind' => 'two', 'first' => $first, 'second' => $second],
            ];
        }
        if ($kind === 'ratio') {
            [$va, $vb] = [5 * self::r(8, 20), 5 * self::r(8, 20)];
            if ($va === $vb || max($va, $vb) >= 2 * min($va, $vb)) {
                return null;
            }
            $minutes = self::r(2, 9);                                  // until the first meeting
            $length = ($va + $vb) * $minutes;
            $ask = self::pick(['where', 'where', 'when']);
            return [
                'prompt' => "$a and $b start at the same moment from opposite ends of a straight path " . self::n($length) . " meters long and walk toward each other. $a walks at $va meters per minute and $b at $vb meters per minute. "
                    . 'Each walks to the far end, turns around at once and walks back. '
                    . ($ask === 'where' ? "How many meters from the end where $a started are they when they pass each other for the second time?" : 'How many minutes after the start do they pass each other for the second time?'),
                'answer' => $ask === 'where' ? 2 * $length - 3 * $va * $minutes : 3 * $minutes,
                'given' => ['kind' => 'ratio', 'length' => $length, 'va' => $va, 'vb' => $vb, 'ask' => $ask],
            ];
        }
        [$u, $v] = [5 * self::r(10, 18), 5 * self::r(10, 18)];
        $dog = 10 * self::r(15, 30);
        $minutes = self::r(4, 15);
        $apart = ($u + $v) * $minutes;
        return [
            'prompt' => "$a and $b are " . self::n($apart) . " meters apart on a straight road and start walking toward each other at the same moment, $a at $u meters per minute and $b at $v meters per minute. "
                . "A dog starts beside $a at that moment and runs back and forth between the two of them at $dog meters per minute, turning at once each time it reaches one of them, until $a and $b meet. How many meters does the dog run?",
            'answer' => $dog * $minutes,
            'given' => ['kind' => 'dog', 'apart' => $apart, 'u' => $u, 'v' => $v, 'dog' => $dog],
        ];
    }

    public static function t_powers_compared(): ?array {
        $kind = self::pick(['window', 'largest', 'largest', 'between', 'between']);
        if ($kind === 'window') {
            [$a, $b] = [self::pick([2, 3, 5]), self::pick([3, 5, 6, 7])];
            $limit = self::pick([100, 200, 500, 1000, 2000, 5000, 10000, 100000, 1000000]);
            if ($a >= $b) {
                return null;
            }
            $count = 0;
            for ($n = 1; $a ** $n < $limit; $n++) {
                $count += $b ** $n > $limit ? 1 : 0;
            }
            if ($count < 2) {
                return null;
            }
            return [
                'prompt' => "How many positive whole numbers n satisfy {$a}ⁿ < " . self::n($limit) . " < {$b}ⁿ?",
                'answer' => $count,
                'given' => ['kind' => 'window', 'a' => $a, 'b' => $b, 'limit' => $limit],
            ];
        }
        $root = self::pick([2, 3]);
        $times = self::pick([10, 20, 25, 50, 100, 150, 200]);
        $power = static function () use ($root): ?array {
            $b = self::pick([2, 3, 5, 6, 7]);
            $c = self::r(2, 11);
            return (self::gcd($c, $root) !== 1 || $c < $root || $b ** $c > 60000) ? null : [$b, $c];
        };
        // the largest n with n^root below b^c
        $below = static function (int $value) use ($root): int {
            for ($n = 1; ($n + 1) ** $root < $value; $n++);
            return $n;
        };
        if ($kind === 'largest') {
            $p = $power();
            if ($p === null || $p[0] ** $p[1] < 20) {
                return null;
            }
            $n = $below($p[0] ** $p[1]);
            $smallest = self::r(0, 2) === 0;
            return [
                'prompt' => $smallest
                    ? 'What is the smallest whole number n for which n' . self::sup($root * $times) . ' > ' . $p[0] . self::sup($p[1] * $times) . '?'
                    : 'What is the largest whole number n for which n' . self::sup($root * $times) . ' < ' . $p[0] . self::sup($p[1] * $times) . '?',
                'answer' => $smallest ? $n + 1 : $n,
                'given' => ['kind' => 'largest', 'exponent' => $root * $times, 'base' => $p[0], 'power' => $p[1] * $times, 'smallest' => $smallest],
            ];
        }
        [$low, $high] = [$power(), $power()];
        if ($low === null || $high === null || $low[0] === $high[0] || $low[0] ** $low[1] >= $high[0] ** $high[1]) {
            return null;
        }
        $count = $below($high[0] ** $high[1]) - $below($low[0] ** $low[1]);
        if ($count < 2 || $count > 40) {
            return null;
        }
        return [
            'prompt' => 'How many whole numbers n satisfy ' . $low[0] . self::sup($low[1] * $times) . ' < n' . self::sup($root * $times) . ' < ' . $high[0] . self::sup($high[1] * $times) . '?',
            'answer' => $count,
            'given' => ['kind' => 'between', 'exponent' => $root * $times, 'low' => [$low[0], $low[1] * $times], 'high' => [$high[0], $high[1] * $times]],
        ];
    }

    // --------------------------------------------------------------- Level 16

    public static function t_box_diagonal_paths(): ?array {
        if (self::r(0, 1) === 0) {
            [$sum, $long] = self::shuffled(self::pick([[3, 4], [6, 8], [5, 12], [9, 12], [8, 15], [12, 16], [7, 24], [15, 20], [10, 24], [20, 21], [18, 24], [16, 30], [21, 28]]));
            $from = max(1, $sum - $long);
            if ($from > intdiv($sum, 2)) {
                return null;
            }
            $a = self::r($from, intdiv($sum, 2));
            $dims = self::shuffled([$a, $sum - $a, $long]);
            return [
                'prompt' => "A closed box is {$dims[0]} cm by {$dims[1]} cm by {$dims[2]} cm. An ant walks on the outside of the box from one corner to the opposite corner (the corner farthest from it, at the other end of a diagonal through the inside of the box). How many centimeters long is the shortest path the ant can take?",
                'answer' => (int)round(sqrt($sum * $sum + $long * $long)),
                'given' => ['kind' => 'ant', 'dims' => $dims],
            ];
        }
        [$a, $b, $c] = self::pick([[2, 3, 6], [1, 4, 8], [2, 6, 9], [3, 4, 12], [2, 5, 14], [2, 10, 11], [4, 6, 12], [1, 6, 18], [4, 5, 20], [8, 9, 12], [6, 10, 15], [4, 8, 19], [3, 6, 22], [6, 13, 18],
            [12, 15, 16], [4, 12, 18], [3, 14, 18], [6, 9, 18], [2, 8, 16], [8, 11, 16]]);
        $d = (int)round(sqrt($a * $a + $b * $b + $c * $c));
        if ($a >= $b || $b >= $c || $d * $d !== $a * $a + $b * $b + $c * $c) {
            return null;
        }
        $faces = self::shuffled([$a * $b, $a * $c, $b * $c]);
        return [
            'prompt' => "The faces of a rectangular box have areas of {$faces[0]}, {$faces[1]} and {$faces[2]} square centimeters (two faces of each size), and the lengths of its edges are whole numbers of centimeters. How many centimeters long is the diagonal through the inside of the box, from one corner to the opposite corner?",
            'answer' => $d,
            'given' => ['kind' => 'faces', 'faces' => $faces],
        ];
    }

    public static function t_restricted_committees(): ?array {
        $kind = self::pick(['kinds', 'feud', 'together', 'chair', 'share']);
        if ($kind === 'share') {
            $k = self::r(3, 4);
            $things = self::r($k + 3, 12);
            $thing = self::pick(['sticker', 'marble', 'cookie', 'pencil', 'coin']);
            $who = self::names($k);
            return [
                'prompt' => "In how many different ways can $things identical {$thing}s be shared among " . self::listOf($who) . " so that each of them gets at least one $thing?",
                'answer' => self::binom($things - 1, $k - 1),
                'given' => ['kind' => 'share', 'things' => $things, 'k' => $k],
            ];
        }
        if ($kind === 'kinds' || $kind === 'chair') {
            [$g1, $one1, $g2, $one2] = self::pick([['sixth graders', 'sixth grader', 'seventh graders', 'seventh grader'], ['teachers', 'teacher', 'parents', 'parent'], ['boys', 'boy', 'girls', 'girl'], ['juniors', 'junior', 'seniors', 'senior']]);
            [$a, $b] = [self::r(3, 7), self::r(3, 7)];
            $k = self::r(3, 5);
            if ($a + $b <= $k + 1 || $a === $b) {
                return null;
            }
            if ($kind === 'kinds') {
                return [
                    'prompt' => "A committee of $k people is to be chosen from $a $g1 and $b $g2. The committee must have at least one of the $g1 and at least one of the $g2. How many different committees are possible?",
                    'answer' => self::binom($a + $b, $k) - self::binom($a, $k) - self::binom($b, $k),
                    'given' => ['kind' => 'kinds', 'a' => $a, 'b' => $b, 'k' => $k],
                ];
            }
            return [
                'prompt' => "A committee of $k people is to be chosen from $a $g1 and $b $g2, and one of its members is then named its chair. The chair must be a $one2. In how many different ways can the committee and its chair be chosen?",
                'answer' => $b * self::binom($a + $b - 1, $k - 1),
                'given' => ['kind' => 'chair', 'a' => $a, 'b' => $b, 'k' => $k],
            ];
        }
        $n = self::r(6, 11);
        $k = self::r(3, 5);
        if ($n <= $k + 1) {
            return null;
        }
        [$x, $y] = self::names(2);
        return [
            'prompt' => "A committee of $k people is to be chosen from a club of $n members. Two of the members, $x and $y, "
                . ($kind === 'feud' ? 'refuse to be on the committee together' : 'will be on the committee only if the other one is on it too') . '. How many different committees are possible?',
            'answer' => $kind === 'feud' ? self::binom($n, $k) - self::binom($n - 2, $k - 2) : self::binom($n - 2, $k) + self::binom($n - 2, $k - 2),
            'given' => ['kind' => $kind, 'n' => $n, 'k' => $k],
        ];
    }

    public static function t_weighted_average_twist(): ?array {
        $kind = self::pick(['mix', 'streak', 'drying']);
        if ($kind === 'mix') {
            $percent = self::pick([10, 20, 25, 30, 40, 60, 70, 75, 80, 90]);
            $gap = self::pick($percent % 25 === 0 ? [4, 8, 12, 16, 20] : ($percent % 20 === 0 ? [5, 10, 15, 20] : [10, 20]));
            $x = self::r(60, 78);
            $y = $x + $gap;
            if (self::r(0, 1) === 1) {
                [$x, $y] = [$y, $x];
            }
            $mean = $x + intdiv(($y - $x) * $percent, 100);          // $percent of the students are in the second group
            [$g1, $g2, $all, $second] = self::pick([
                ['the boys in a class', 'the girls', 'the whole class', 'What percent of the class are girls?'],
                ['the morning class', 'the afternoon class', 'all the students of the two classes together', 'What percent of all these students are in the afternoon class?'],
                ['the sixth graders in a club', 'the seventh graders', 'the whole club (which has only sixth and seventh graders)', 'What percent of the club are seventh graders?'],
            ]);
            return [
                'prompt' => "On a test, the mean score of $g1 was $x and the mean score of $g2 was $y. The mean score of $all was $mean. $second",
                'answer' => $percent,
                'given' => ['kind' => 'mix', 'x' => $x, 'y' => $y, 'mean' => $mean],
            ];
        }
        if ($kind === 'streak') {
            $tried = self::r(10, 40);
            $made = self::r(intdiv($tried, 4), $tried - 3);
            $target = self::pick([60, 70, 75, 80, 90]);
            $top = $target * $tried - 100 * $made;
            if ($top <= 0 || $top % (100 - $target) !== 0 || intdiv($top, 100 - $target) > 30) {
                return null;
            }
            [$who] = self::names(1);
            [$shots, $one] = self::pick([['free throws', 'free throw'], ['penalty kicks', 'penalty kick'], ['serves', 'serve']]);
            return [
                'prompt' => "So far this season $who has made $made of $tried $shots. How many $shots in a row must $who now make, without a miss, for the season's success rate to be exactly $target%?",
                'answer' => intdiv($top, 100 - $target),
                'given' => ['kind' => 'streak', 'made' => $made, 'tried' => $tried, 'target' => $target],
            ];
        }
        [$before, $after] = self::pick([[99, 98], [99, 96], [99, 95], [98, 96], [98, 95], [96, 92], [96, 90], [95, 90], [90, 80], [90, 75], [99, 90], [80, 75], [80, 60]]);
        $weight = 10 * self::r(2, 40);
        if (($weight * (100 - $before)) % (100 - $after) !== 0) {
            return null;
        }
        $now = intdiv($weight * (100 - $before), 100 - $after);
        $thing = self::pick(['mushrooms', 'grapes', 'tomatoes', 'cucumbers', 'apricots', 'plums']);
        $lost = self::r(0, 1) === 1;
        return [
            'prompt' => "Fresh $thing are $before% water by weight. A crate of $weight kilograms of fresh $thing is left in the sun until the $thing are $after% water by weight; nothing but water is lost. "
                . ($lost ? 'How many kilograms of water have been lost?' : "How many kilograms do the $thing weigh now?"),
            'answer' => $lost ? $weight - $now : $now,
            'given' => ['kind' => 'drying', 'before' => $before, 'after' => $after, 'weight' => $weight, 'lost' => $lost],
        ];
    }

    public static function t_lines_and_triangle(): ?array {
        if (self::r(1, 3) === 1) {
            [$a, $b] = [self::r(2, 9), self::r(1, 8)];
            if ($a <= $b) {
                return null;
            }
            $mirror = self::pick(['x', 'y', 'v']);
            $c = $a + self::pick([-4, -3, -2, -1, 1, 2, 3]);
            $third = ['x' => [$a, -$b], 'y' => [-$a, $b], 'v' => [2 * $c - $a, $b]][$mirror];
            $twice = abs(($b - $a) * ($third[1] - $b) - ($third[0] - $a) * ($a - $b));   // P(a, b), Q(b, a), R
            if ($twice % 2 !== 0 || $twice === 0) {
                return null;
            }
            $line = ['x' => 'the x-axis', 'y' => 'the y-axis', 'v' => 'the line x = ' . self::num($c)][$mirror];
            return [
                'prompt' => 'P is the point ' . self::pt($a, $b) . ". Q is the reflection of P in the line y = x, and R is the reflection of P in $line. What is the area of triangle PQR, in square units?",
                'answer' => intdiv($twice, 2),
                'given' => ['kind' => 'reflect', 'p' => [$a, $b], 'mirror' => $mirror, 'c' => $c],
            ];
        }
        // two lines through an apex (p, q) that cross an axis at s and t
        [$p, $q] = [self::r(-6, 8), self::pick([-1, 1]) * self::r(2, 9)];
        $s = self::r(-8, 6);
        $t = $s + self::r(2, 14);
        if ($p === $s || $p === $t || (($t - $s) * $q) % 2 !== 0) {
            return null;
        }
        $onX = self::r(0, 1) === 1;
        // through (s, 0) and (p, q): qx − (p − s)y = qs; with x and y exchanged for the y-axis
        $lines = [];
        foreach ([$s, $t] as $cut) {
            $lines[] = $onX ? self::lineEq($q, -($p - $cut), $q * $cut) : self::lineEq(-($p - $cut), $q, $q * $cut);
        }
        if (self::r(0, 1) === 1) {
            $lines = array_reverse($lines);
        }
        return [
            'prompt' => "The lines {$lines[0]} and {$lines[1]} cross each other, and each of them crosses the " . ($onX ? 'x' : 'y') . '-axis. What is the area, in square units, of the triangle enclosed by the two lines and the ' . ($onX ? 'x' : 'y') . '-axis?',
            'answer' => intdiv(($t - $s) * abs($q), 2),
            'given' => ['kind' => 'lines', 'axis' => $onX ? 'x' : 'y'],
        ];
    }

    /** The number of factors of every number up to $limit. @return int[] */
    private static function factorCounts(int $limit): array {
        $counts = array_fill(0, $limit + 1, 0);
        for ($d = 1; $d <= $limit; $d++) {
            for ($multiple = $d; $multiple <= $limit; $multiple += $d) {
                $counts[$multiple]++;
            }
        }
        return $counts;
    }

    public static function t_factor_count_puzzles(): ?array {
        $kind = self::pick(['exactly', 'exactly', 'lcm', 'lcm', 'not', 'not', 'smallest']);
        if ($kind === 'exactly') {
            $k = self::pick([3, 4, 6, 8]);
            $limit = [3 => self::r(30, 400), 4 => self::r(20, 60), 6 => self::r(30, 100), 8 => self::r(40, 130)][$k];
            $count = count(array_keys(self::factorCounts($limit), $k, true));
            if ($count < 3) {
                return null;
            }
            return [
                'prompt' => "How many whole numbers from 1 to $limit have exactly $k positive factors?",
                'answer' => $count,
                'given' => ['kind' => 'exactly', 'k' => $k, 'limit' => $limit],
            ];
        }
        if ($kind === 'smallest') {
            $k = self::pick([6, 8, 9, 10, 12, 14, 15, 16, 18, 20]);
            $counts = self::factorCounts(300);
            return [
                'prompt' => "What is the smallest positive whole number that has exactly $k positive factors?",
                'answer' => (int)array_search($k, $counts, true),
                'given' => ['kind' => 'smallest', 'k' => $k],
            ];
        }
        // a number from its prime factorization
        [$p, $q] = self::pick([[2, 3], [2, 5], [3, 5], [2, 7], [2, 3], [3, 7]]);
        [$e, $f] = [self::r(1, 4), self::r(1, 3)];
        $third = self::pick([0, 0, 5, 7, 11]);
        $number = $p ** $e * $q ** $f;
        $exponents = [$p => $e, $q => $f];
        if ($third > $q && $number * $third <= 1000) {
            $number *= $third;
            $exponents[$third] = 1;
        }
        if ($number < 24 || $number > 1000) {
            return null;
        }
        if ($kind === 'lcm') {
            $pairs = 1;
            foreach ($exponents as $exponent) {
                $pairs *= 2 * $exponent + 1;
            }
            return [
                'prompt' => 'How many ordered pairs (a, b) of positive whole numbers have a least common multiple of ' . self::n($number) . ', if (1, ' . self::n($number) . ') and (' . self::n($number) . ', 1) are counted as two different pairs?',
                'answer' => $pairs,
                'given' => ['kind' => 'lcm', 'number' => $number],
            ];
        }
        // a factor to avoid: a product of some of the primes, one of them perhaps squared
        $divisor = 1;
        $without = 1;                       // the factors of the number divided by the divisor
        $all = 1;
        foreach ($exponents as $prime => $exponent) {
            $use = self::r(0, min(2, $exponent));
            $divisor *= $prime ** $use;
            $without *= $exponent - $use + 1;
            $all *= $exponent + 1;
        }
        if ($divisor === 1 || $divisor === $number || $all < 8) {
            return null;
        }
        return [
            'prompt' => 'How many of the positive factors of ' . self::n($number) . " are not multiples of $divisor?",
            'answer' => $all - $without,
            'given' => ['kind' => 'not', 'number' => $number, 'divisor' => $divisor],
        ];
    }

    public static function t_clock_calendar_cycles(): ?array {
        $kind = self::pick(['clock', 'clock', 'year', 'year', 'coincide']);
        if ($kind === 'clock') {
            $perHour = self::r(0, 1) === 1;
            $gain = $perHour ? self::pick([1, 2, 3, 5, 6, 10, 15]) : self::pick([2, 3, 4, 5, 6, 8, 9, 10, 12, 15, 16, 18, 20, 24, 30, 36, 40, 45, 48]);
            $gains = self::r(0, 1) === 1;
            $day = self::pick(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']);
            return [
                'prompt' => 'A clock with hands (it shows 12 hours, with no a.m. or p.m.) ' . ($gains ? 'gains' : 'loses') . ' exactly ' . self::count($gain, 'minute') . ' every ' . ($perHour ? 'hour' : 'day')
                    . ", at a steady rate. It is set to the right time at noon on a $day. After how many days will it next show the right time?",
                'answer' => $perHour ? intdiv(30, $gain) : intdiv(720, $gain),
                'given' => ['kind' => 'clock', 'gain' => $gain, 'perHour' => $perHour, 'gains' => $gains],
            ];
        }
        if ($kind === 'coincide') {
            [$a, $b, $c] = [self::r(2, 8), self::r(3, 10), self::r(4, 12)];
            $every = self::lcm(self::lcm($a, $b), $c);
            if ($a >= $b || $b >= $c || $every === $c || $every > 180) {
                return null;
            }
            [$who] = self::names(1);
            $day = self::pick(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']);
            [$x, $y, $z] = self::pick([['a swimming lesson', 'a piano lesson', 'a chess lesson'], ['a run', 'a bike ride', 'a swim'], ['a spelling quiz', 'a math quiz', 'a science quiz']]);
            return [
                'prompt' => "$who has $x every $a days, $y every $b days and $z every $c days. Today is a $day, and $who has all three today. In how many days will $who next have all three on a $day?",
                'answer' => self::lcm($every, 7),
                'given' => ['kind' => 'coincide', 'every' => [$a, $b, $c], 'day' => $day],
            ];
        }
        $months = ['January' => 31, 'February' => 28, 'March' => 31, 'April' => 30, 'May' => 31, 'June' => 30, 'July' => 31, 'August' => 31, 'September' => 30, 'October' => 31, 'November' => 30, 'December' => 31];
        $month = self::pick(array_keys($months));
        $date = self::r(1, 28);
        $year = self::r(2003, 2070);
        $early = in_array($month, ['January', 'February'], true);
        // the weekday, counted forward from Monday, January 1, 2001 (leap years: those divisible by 4)
        $days = 0;
        for ($y = 2001; $y < $year; $y++) {
            $days += $y % 4 === 0 ? 366 : 365;
        }
        foreach ($months as $name => $length) {
            if ($name === $month) {
                break;
            }
            $days += $length + (($name === 'February' && $year % 4 === 0) ? 1 : 0);
        }
        $weekday = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'][($days + $date - 1) % 7];
        $shift = 0;
        for ($next = $year + 1; ; $next++) {
            $shift += (($early ? $next - 1 : $next) % 4 === 0) ? 2 : 1;
            if ($shift % 7 === 0) {
                break;
            }
        }
        return [
            'prompt' => "In $year, $month $date is a $weekday. A leap year has 366 days (it has a February 29), and from 2001 to 2099 the leap years are the years that are multiples of 4. In what year is $month $date next a $weekday?",
            'answer' => $next,
            'plain' => true,                    // a year: shown as 2030, not 2,030
            'given' => ['kind' => 'year', 'year' => $year, 'month' => $month, 'date' => $date, 'weekday' => $weekday],
        ];
    }
}
