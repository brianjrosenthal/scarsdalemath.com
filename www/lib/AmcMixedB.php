<?php
declare(strict_types=1);

/**
 * Multi-skill problems of the AMC 8–10 set (AmcMixedPuzzles), levels 5 to 8:
 * the last three Easy levels (like questions 10 to 12 of an AMC 8) and the
 * first Medium one (like question 13). A cube or a box from its faces, a
 * percent of a percent, two travellers at right angles, a number and its
 * reverse with a divisibility test, a polygon's angles and its diagonals, a
 * committee chosen at random (5); a ring between two circles, ages in a
 * ratio, remainders of powers, a trapezoid or a rhombus through a right
 * triangle, the means of two groups, codes with a parity rule (6); water
 * poured from tank to tank, runners on a track, a tank from two fractions, a
 * window with a semicircle, the parity of a product or a sum, the powers in a
 * square or a cube (7); squares and triangles through midpoints, a boat and
 * its current, figures on a grid of points, markup then discount, five
 * numbers from their mean, median and mode, tiles and blocks (8).
 */
final class AmcMixedB {
    use MixedSkillsCore;

    /** name => ['level' =>, 'skills' => [keys of AmcMixedPuzzles::SKILL_NAMES], 'about' => what the two steps are] */
    public const TYPES = [
        // Level 5
        'cube_surface_volume' => ['level' => 5, 'skills' => ['solids', 'exponents'], 'about' => 'From a cube\'s surface area (or volume) to its edge by a root, then to the other; or from three face areas of a box to its edges and its volume.'],
        'percent_of_percent' => ['level' => 5, 'skills' => ['percents', 'sets'], 'about' => 'From those in both groups back through a percent to one group, and through another percent to the whole school; then those outside.'],
        'right_angle_travellers' => ['level' => 5, 'skills' => ['triangles', 'distance'], 'about' => 'Two distances from speeds and different times, then the Pythagorean theorem for how far apart.'],
        'reversed_and_divisible' => ['level' => 5, 'skills' => ['divisibility', 'equations'], 'about' => 'The change on reversing gives the difference of the digits; a divisibility test then picks the one number.'],
        'polygon_diagonals' => ['level' => 5, 'skills' => ['angles', 'counting'], 'about' => 'From an angle of a regular polygon (or its angle sum) to the number of sides, then count the diagonals.'],
        'committee_probability' => ['level' => 5, 'skills' => ['counting', 'probability'], 'about' => 'Count all the committees and those with (or without) two particular people; the probability is their ratio.'],
        // Level 6
        'circle_ring' => ['level' => 6, 'skills' => ['circles', 'ratios'], 'about' => 'The ratio of two radii and one area or circumference give both radii; then the area of the ring or the other circle.'],
        'ages_in_ratio' => ['level' => 6, 'skills' => ['systems', 'ratios'], 'about' => 'Shift the sum of two ages to the year of the ratio, share it in the ratio, and shift back.'],
        'power_remainders' => ['level' => 6, 'skills' => ['remainders', 'exponents'], 'about' => 'The remainders of powers repeat in a cycle; place each exponent in its cycle, then combine the remainders.'],
        'trapezoid_or_rhombus' => ['level' => 6, 'skills' => ['area', 'triangles'], 'about' => 'A right triangle inside the figure gives the missing height, side or diagonal; then the area or the perimeter.'],
        'two_group_means' => ['level' => 6, 'skills' => ['averages', 'systems'], 'about' => 'The means of two groups and of the whole class, with the size of the class, give the size of each group.'],
        'codes_with_parity' => ['level' => 6, 'skills' => ['counting', 'parity'], 'about' => 'Choose the restricted last digit first, then count the other places with the multiplication principle.'],
        // Level 7
        'poured_water' => ['level' => 7, 'skills' => ['solids', 'fractions'], 'about' => 'A fraction of a tank\'s volume is the water; divide by another base (or add a sunken cube) for the new depth.'],
        'track_laps' => ['level' => 7, 'skills' => ['distance', 'factors'], 'about' => 'Two lap times: the LCM brings both runners back to the start, and the difference of their rates gives the first pass.'],
        'fraction_tank' => ['level' => 7, 'skills' => ['fractions', 'rates'], 'about' => 'The difference of two fractions of a tank is a known number of gallons; then the time to fill what is left.'],
        'semicircle_shapes' => ['level' => 7, 'skills' => ['circles', 'area'], 'about' => 'A rectangle with one or two semicircles: its area or the distance around it, as a whole number plus a multiple of π.'],
        'parity_probability' => ['level' => 7, 'skills' => ['probability', 'parity'], 'about' => 'A product is odd only when both numbers are odd, a sum is odd when exactly one is; count the pairs.'],
        'square_multiplier' => ['level' => 7, 'skills' => ['exponents', 'primes'], 'about' => 'Factor into primes, then make every exponent even (or a multiple of 3), or count the factors with even exponents.'],
        // Level 8
        'midpoint_figures' => ['level' => 8, 'skills' => ['area', 'similar'], 'about' => 'Joining midpoints halves a square\'s area and quarters a triangle\'s; do it twice or three times, forwards or backwards.'],
        'boat_and_current' => ['level' => 8, 'skills' => ['distance', 'systems'], 'about' => 'Two trips give the speed with and against the current; their sum and difference give the two speeds.'],
        'grid_figures' => ['level' => 8, 'skills' => ['counting', 'coordinates'], 'about' => 'Choose points of a small grid: triangles are all triples less the collinear ones; rectangles are two columns and two rows.'],
        'profit_chain' => ['level' => 8, 'skills' => ['percents', 'equations'], 'about' => 'A markup and then a discount make one multiplier; from the profit or the sale price work back to the cost.'],
        'mean_median_mode' => ['level' => 8, 'skills' => ['averages', 'inequalities'], 'about' => 'The median and the mode fix three of five numbers and the mean fixes the total; push the others as far as they go.'],
        'tiles_and_blocks' => ['level' => 8, 'skills' => ['factors', 'area', 'solids'], 'about' => 'The LCM is the side of the smallest square and the GCD the side of the largest tile or cube; then count how many fit.'],
    ];

    /** Pythagorean triples: [leg, leg, hypotenuse]. */
    private const TRIPLES = [[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [20, 21, 29], [9, 40, 41]];

    /** An exponent: 12 -> "¹²". */
    private static function sup(int $e): string {
        return strtr((string)$e, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    /** "2, 3 and 5"; "2 or 3" with $and = 'or'. */
    private static function listOf(array $items, string $and = 'and'): string {
        $last = array_pop($items);
        return $items === [] ? (string)$last : implode(', ', $items) . " $and $last";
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

    // ---------------------------------------------------------------- Level 5

    public static function t_cube_surface_volume(): ?array {
        $kind = self::r(0, 3);
        if ($kind === 0) {
            $s = self::r(2, 12);
            return [
                'prompt' => 'The total surface area of a cube is ' . self::n(6 * $s * $s) . ' square centimeters. What is the volume of the cube, in cubic centimeters?',
                'answer' => $s ** 3,
                'given' => ['kind' => 'surface', 'surface' => 6 * $s * $s],
            ];
        }
        if ($kind === 1) {
            $s = self::r(2, 12);
            return [
                'prompt' => 'The volume of a cube is ' . self::n($s ** 3) . ' cubic centimeters. What is the total surface area of the cube, in square centimeters?',
                'answer' => 6 * $s * $s,
                'given' => ['kind' => 'volume', 'volume' => $s ** 3],
            ];
        }
        [$a, $b, $c] = [self::r(2, 9), self::r(2, 9), self::r(2, 9)];
        if ($a === $b || $b === $c || $a === $c) {
            return null;
        }
        $areas = self::shuffled([$a * $b, $a * $c, $b * $c]);
        return [
            'prompt' => 'Three faces of a rectangular box meet at one corner, and their areas are ' . self::listOf($areas) . ' square centimeters. What is the volume of the box, in cubic centimeters?',
            'answer' => $a * $b * $c,
            'given' => ['kind' => 'faces', 'areas' => $areas],
        ];
    }

    public static function t_percent_of_percent(): ?array {
        $p = self::pick([20, 25, 30, 40, 50, 60, 75]);
        $q = self::pick([10, 20, 25, 30, 40, 50, 60, 75]);
        $both = self::r(3, 60);
        if ($both * 100 % $q !== 0 || intdiv($both * 100, $q) * 100 % $p !== 0) {
            return null;
        }
        $first = intdiv($both * 100, $q);
        $all = intdiv($first * 100, $p);
        if ($all < 100 || $all > 1500) {
            return null;
        }
        [$one, $two] = self::pick([['the band', 'the choir'], ['the chess club', 'the math club'], ['the art club', 'the drama club'], ['the science club', 'the robotics club'], ['the orchestra', 'the school play']]);
        $school = self::pick(['Maple', 'Lincoln', 'Riverside', 'Hillcrest', 'Oak Grove', 'Lakeview']) . ' School';
        $start = "At $school, $p% of the students are in $one, and $q% of the students in $one are also in $two. There are " . self::count($both, 'student') . " in both $one and $two.";
        $given = ['p' => $p, 'q' => $q, 'both' => $both];
        switch (self::r(0, 2)) {
            case 0:
                return ['prompt' => "$start How many students does the school have?", 'answer' => $all, 'given' => $given + ['ask' => 'all']];
            case 1:
                return ['prompt' => "$start How many students at the school are not in $one?", 'answer' => $all - $first, 'given' => $given + ['ask' => 'outside']];
            default:
                return ['prompt' => "$start How many students at the school are in $one but not in $two?", 'answer' => $first - $both, 'given' => $given + ['ask' => 'only']];
        }
    }

    public static function t_right_angle_travellers(): ?array {
        $fits = [];
        for ($walkHours = 2; $walkHours <= 4; $walkHours++) {
            for ($bikeHours = 1; $bikeHours <= $walkHours; $bikeHours++) {
                for ($walk = 2; $walk <= 5; $walk++) {
                    for ($bike = 6; $bike <= 20; $bike++) {
                        $square = ($walk * $walkHours) ** 2 + ($bike * $bikeHours) ** 2;
                        $root = (int)round(sqrt($square));
                        if ($root * $root === $square) {
                            $fits[] = [$walk, $walkHours, $bike, $bikeHours, $root];
                        }
                    }
                }
            }
        }
        [$walk, $walkHours, $bike, $bikeHours, $apart] = self::pick($fits);
        [$a, $b] = self::names(2);
        [$dirA, $dirB] = self::shuffled([self::pick(['north', 'south']), self::pick(['east', 'west'])]);
        $later = $walkHours - $bikeHours;
        if ($later === 0) {
            $start = "At noon, $a starts walking due $dirA from a crossroads at $walk miles per hour, and $b starts biking due $dirB from the same crossroads at $bike miles per hour.";
        } else {
            $start = "At noon, $a starts walking due $dirA from a crossroads at $walk miles per hour. At $later:00 PM, $b starts biking due $dirB from the same crossroads at $bike miles per hour.";
        }
        return [
            'prompt' => "$start Each keeps going in a straight line at a steady speed. How many miles apart are they at $walkHours:00 PM?",
            'answer' => $apart,
            'given' => ['walk' => $walk, 'bike' => $bike, 'bike_start' => $later, 'end' => $walkHours],
        ];
    }

    public static function t_reversed_and_divisible(): ?array {
        [$tens, $ones] = [self::r(1, 9), self::r(1, 9)];
        if ($tens === $ones) {
            return null;
        }
        $number = 10 * $tens + $ones;
        $rivals = [];                                    // the other numbers that change by as much when reversed
        for ($t = 1; $t <= 9; $t++) {
            $o = $t + $ones - $tens;
            if ($o >= 1 && $o <= 9 && $t !== $tens) {
                $rivals[] = 10 * $t + $o;
            }
        }
        if (count($rivals) < 2) {
            return null;                                 // too little to choose from
        }
        $divisors = [];
        foreach ([3, 4, 6, 7, 8, 9, 12, 13, 14, 16, 17, 18, 19, 21, 23, 24, 26, 27, 29] as $d) {
            if ($number % $d === 0 && count(array_filter($rivals, static fn(int $x): bool => $x % $d === 0)) === 0) {
                $divisors[] = $d;
            }
        }
        if ($divisors === []) {
            return null;
        }
        $d = self::pick($divisors);
        $change = 9 * abs($ones - $tens);
        $how = $ones > $tens ? 'larger' : 'smaller';
        return [
            'prompt' => "A two-digit number is a multiple of $d. Reversing its digits makes a two-digit number that is $change $how than the original number. What is the original number?",
            'answer' => $number,
            'given' => ['multiple_of' => $d, 'change' => $change, 'larger' => $ones > $tens],
        ];
    }

    public static function t_polygon_diagonals(): ?array {
        $note = 'A diagonal of a polygon joins two corners that are not next to each other.';
        $ask = "$note How many diagonals does the polygon have?";
        $kind = self::r(0, 3);
        if ($kind === 0 || $kind === 1) {
            $n = self::pick([5, 6, 8, 9, 10, 12, 15, 18, 20]);
            $outside = intdiv(360, $n);
            $given = $kind === 0 ? ['kind' => 'interior', 'angle' => 180 - $outside] : ['kind' => 'exterior', 'angle' => $outside];
            $prompt = "Each {$given['kind']} angle of a regular polygon measures {$given['angle']}°. $ask";
        } elseif ($kind === 2) {
            $times = self::r(2, 9);
            $n = 2 * ($times + 1);
            $given = ['kind' => 'times', 'times' => $times];
            $prompt = "Each interior angle of a regular polygon is $times times as large as each of its exterior angles. $ask";
        } else {
            $n = self::r(5, 15);
            $given = ['kind' => 'sum', 'sum' => 180 * ($n - 2)];
            $prompt = 'The interior angles of a convex polygon add up to ' . self::n(180 * ($n - 2)) . "°. $ask";
        }
        return ['prompt' => $prompt, 'answer' => intdiv($n * ($n - 3), 2), 'given' => $given];
    }

    public static function t_committee_probability(): ?array {
        $n = self::r(5, 10);
        $k = self::r(2, 4);
        if ($k > $n - 3) {
            return null;
        }
        [$a, $b] = self::names(2);
        [$club, $purpose] = self::pick([['chess club', 'go to a tournament'], ['math team', 'go to a contest'], ['book club', 'choose the next book'], ['robotics team', 'show the robot to the school'], ['hiking club', 'plan the next trip']]);
        $word = [2 => 'Two', 3 => 'Three', 4 => 'Four'][$k];
        $start = "$a and $b are two of the $n members of a $club. $word of the $n members are chosen at random to $purpose.";
        $all = self::choose($n, $k);
        $given = ['members' => $n, 'chosen' => $k];
        switch (self::r(0, 2)) {
            case 0:
                return ['prompt' => "$start As a fraction, what is the probability that both $a and $b are chosen?", 'fraction' => [self::choose($n - 2, $k - 2), $all], 'given' => $given + ['ask' => 'both']];
            case 1:
                return ['prompt' => "$start As a fraction, what is the probability that $a is chosen and $b is not?", 'fraction' => [self::choose($n - 2, $k - 1), $all], 'given' => $given + ['ask' => 'first']];
            default:
                return ['prompt' => "$start As a fraction, what is the probability that neither $a nor $b is chosen?", 'fraction' => [self::choose($n - 2, $k), $all], 'given' => $given + ['ask' => 'neither']];
        }
    }

    // ---------------------------------------------------------------- Level 6

    public static function t_circle_ring(): ?array {
        [$a, $b] = [self::r(1, 5), self::r(2, 7)];
        if ($a >= $b || self::gcd($a, $b) !== 1) {
            return null;
        }
        $scale = self::r(1, 6);
        [$small, $large] = [$a * $scale, $b * $scale];
        if ($small < 2 || $large > 30) {
            return null;
        }
        $ring = $large * $large - $small * $small;
        $start = "Two circles have the same center, and their radii are in the ratio $a : $b.";
        $given = ['ratio' => [$a, $b]];
        switch (self::r(0, 2)) {
            case 0:
                return [
                    'prompt' => "$start The area of the smaller circle is " . $small * $small . 'π square centimeters. The area of the ring between the two circles is kπ square centimeters. What is k?',
                    'answer' => $ring,
                    'given' => $given + ['kind' => 'small_area', 'known' => $small * $small],
                ];
            case 1:
                return [
                    'prompt' => "$start The area of the ring between the two circles is " . self::n($ring) . 'π square centimeters. The area of the larger circle is kπ square centimeters. What is k?',
                    'answer' => $large * $large,
                    'given' => $given + ['kind' => 'ring_area', 'known' => $ring],
                ];
            default:
                return [
                    'prompt' => "$start The circumference of the larger circle is " . 2 * $large . 'π centimeters. The area of the ring between the two circles is kπ square centimeters. What is k?',
                    'answer' => $ring,
                    'given' => $given + ['kind' => 'large_circumference', 'known' => 2 * $large],
                ];
        }
    }

    public static function t_ages_in_ratio(): ?array {
        [$p, $q] = self::pick([[1, 2], [1, 3], [1, 4], [2, 3], [2, 5], [3, 4], [3, 5], [3, 7], [4, 5], [4, 7], [5, 6]]);
        $unit = self::r(2, 14);
        $shift = self::r(2, 12);
        $future = self::r(0, 1) === 1;
        $young = $p * $unit + ($future ? -$shift : $shift);
        $old = $q * $unit + ($future ? -$shift : $shift);
        if ($young < 5 || $old > 80 || $p * $unit < 2) {
            return null;
        }
        [$a, $b] = self::names(2);                       // $a is named first in the ratio
        $flip = self::r(0, 1) === 1;
        $ages = $flip ? [$old, $young] : [$young, $old];
        $ratio = $flip ? [$q, $p] : [$p, $q];
        $when = $future
            ? "in $shift years the ratio of $a's age to $b's age will be {$ratio[0]} : {$ratio[1]}"
            : "$shift years ago the ratio of $a's age to $b's age was {$ratio[0]} : {$ratio[1]}";
        $ask = self::r(0, 1);
        return [
            'prompt' => "The ages of $a and $b add up to " . ($young + $old) . " years, and $when. How many years old is " . [$a, $b][$ask] . ' now?',
            'answer' => $ages[$ask],
            'given' => ['sum' => $young + $old, 'shift' => $future ? $shift : -$shift, 'ratio' => $ratio, 'ask' => $ask, 'names' => [$a, $b]],
        ];
    }

    /** The remainder of $base to the power $exp on division by $mod, from the cycle the remainders run in. */
    private static function cycleRemainder(int $base, int $exp, int $mod): int {
        $seen = [];
        $list = [];
        for ($x = $base % $mod; !isset($seen[$x]); $x = $x * $base % $mod) {
            $seen[$x] = count($list);
            $list[] = $x;
        }
        $start = $seen[$x];
        $at = $exp - 1;
        if ($at >= count($list)) {
            $at = $start + ($at - $start) % (count($list) - $start);
        }
        return $list[$at];
    }

    public static function t_power_remainders(): ?array {
        if (self::r(0, 2) > 0) {
            $a = self::pick([2, 3, 4, 7, 8, 9, 12, 13, 17, 18, 19]);
            $b = self::pick([2, 3, 4, 7, 8, 9, 12, 13, 17, 18, 19]);
            if ($a === $b) {
                return null;
            }
            [$m, $n] = [self::r(20, 2026), self::r(20, 2026)];
            $times = self::r(0, 2) === 0;
            [$ra, $rb] = [self::cycleRemainder($a, $m, 5), self::cycleRemainder($b, $n, 5)];
            return [
                'prompt' => "What is the remainder when $a" . self::sup($m) . ($times ? ' × ' : ' + ') . $b . self::sup($n) . ' is divided by 5?',
                'answer' => ($times ? $ra * $rb : $ra + $rb) % 5,
                'given' => ['kind' => $times ? 'product' : 'sum', 'bases' => [$a, $b], 'exponents' => [$m, $n], 'divisor' => 5],
            ];
        }
        [$a, $mod] = self::pick([[2, 7], [3, 7], [4, 7], [5, 7], [2, 9], [4, 9], [5, 9], [7, 9], [3, 11], [4, 11], [5, 11], [3, 13], [5, 13]]);
        $m = self::r(20, 400);
        return [
            'prompt' => "What is the remainder when $a" . self::sup($m) . " is divided by $mod?",
            'answer' => self::cycleRemainder($a, $m, $mod),
            'given' => ['kind' => 'single', 'bases' => [$a], 'exponents' => [$m], 'divisor' => $mod],
        ];
    }

    public static function t_trapezoid_or_rhombus(): ?array {
        $triple = self::pick(self::TRIPLES);
        $scale = self::r(1, 3);
        [$p, $q] = self::shuffled([$triple[0] * $scale, $triple[1] * $scale]);
        $hyp = $triple[2] * $scale;
        if ($hyp > 52) {
            return null;
        }
        switch (self::r(0, 3)) {
            case 0:
            case 1:
                // An isosceles trapezoid: $p is cut from each end of the long base, $q is the height.
                $top = self::r(3, 30);
                $bottom = $top + 2 * $p;
                return [
                    'prompt' => "In trapezoid ABCD, sides AB and CD are parallel, AB = $top cm, CD = $bottom cm, and AD = BC = $hyp cm. What is the area of the trapezoid, in square centimeters?",
                    'answer' => ($top + $bottom) * $q / 2,
                    'given' => ['kind' => 'trapezoid', 'top' => $top, 'bottom' => $bottom, 'leg' => $hyp],
                ];
            case 2:
                return [
                    'prompt' => 'The diagonals of a rhombus are ' . 2 * $p . ' cm and ' . 2 * $q . ' cm long. What is the perimeter of the rhombus, in centimeters?',
                    'answer' => 4 * $hyp,
                    'given' => ['kind' => 'rhombus_perimeter', 'diagonals' => [2 * $p, 2 * $q]],
                ];
            default:
                return [
                    'prompt' => "Each side of a rhombus is $hyp cm long, and one of its diagonals is " . 2 * $p . ' cm long. What is the area of the rhombus, in square centimeters?',
                    'answer' => 2 * $p * $q,
                    'given' => ['kind' => 'rhombus_area', 'side' => $hyp, 'diagonal' => 2 * $p],
                ];
        }
    }

    public static function t_two_group_means(): ?array {
        [$first, $second] = [self::r(5, 25), self::r(5, 25)];
        $all = $first + $second;
        $step = intdiv($all, self::gcd($first, $all));  // the two means must differ by a multiple of this
        if ($first === $second || $all > 40 || $step > 12) {
            return null;
        }
        $gap = $step * self::r(1, intdiv(12, $step)) * self::pick([1, -1]);
        $meanSecond = self::r(60, 90);
        $meanFirst = $meanSecond + $gap;
        $mean = $meanSecond + intdiv($first * $gap, $all);
        if ($meanFirst > 98 || $meanFirst < 55) {
            return null;
        }
        [$one, $two, $class] = self::pick([['girls', 'boys', 'class'], ['boys', 'girls', 'class'], ['sixth graders', 'seventh graders', 'math club'], ['seventh graders', 'eighth graders', 'science club']]);
        $ask = self::r(0, 1);
        return [
            'prompt' => "The $all students in a $class took a test, and their mean score was $mean. The mean score of the $one was $meanFirst, and the mean score of the $two was $meanSecond. How many " . [$one, $two][$ask] . " are in the $class?",
            'answer' => [$first, $second][$ask],
            'given' => ['all' => $all, 'mean' => $mean, 'means' => [$meanFirst, $meanSecond], 'ask' => $ask, 'groups' => [$one, $two]],
        ];
    }

    public static function t_codes_with_parity(): ?array {
        $letters = self::r(2, 6);
        $digits = self::r(2, 3);
        $top = self::r(5, 9);
        $repeat = self::r(0, 2) === 0;
        $odd = self::r(0, 1) === 1;
        $last = $odd ? intdiv($top + 1, 2) : intdiv($top, 2);
        $count = $letters * $last;
        for ($i = 1; $i < $digits; $i++) {
            $count *= $repeat ? $top : $top - $i;
        }
        [$thing, $things] = self::pick([['locker code', 'codes'], ['password', 'passwords'], ['ticket code', 'codes'], ['label', 'labels']]);
        $rule = $repeat ? 'a digit may be used more than once' : 'no digit may be used twice';
        return [
            'prompt' => "A $thing is one letter followed by $digits digits. The letter is " . self::listOf(array_slice(['A', 'B', 'C', 'D', 'E', 'F'], 0, $letters), 'or')
                . ". Each digit is from 1 to $top, $rule, and the last digit must be " . ($odd ? 'odd' : 'even') . ". How many different $things are possible?",
            'answer' => $count,
            'given' => ['letters' => $letters, 'digits' => $digits, 'top' => $top, 'repeat' => $repeat, 'odd' => $odd],
        ];
    }

    // ---------------------------------------------------------------- Level 7

    public static function t_poured_water(): ?array {
        [$top, $bottom] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [2, 5], [3, 5], [4, 5], [5, 6]]);
        if (self::r(0, 1) === 0) {
            for ($try = 0; $try < 200; $try++) {
                [$long, $wide] = [self::pick([15, 20, 24, 25, 30, 36, 40, 45, 50]), self::pick([10, 12, 15, 16, 18, 20, 24, 25])];
                $tall = self::pick([12, 15, 16, 18, 20, 24, 25, 30, 36]);
                [$baseA, $baseB] = [self::pick([20, 24, 25, 30, 32, 36, 40, 45, 48, 50, 60]), self::pick([10, 12, 15, 16, 18, 20, 24, 25, 30])];
                $water = $long * $wide * $tall * $top;
                if ($long <= $wide || $baseA <= $baseB || $water % ($bottom * $baseA * $baseB) !== 0 || $tall * $top % $bottom !== 0 || ($long === $baseA && $wide === $baseB)) {
                    continue;
                }
                $deep = intdiv($water, $bottom * $baseA * $baseB);
                if ($deep < 3 || $deep > 60 || $deep === intdiv($tall * $top, $bottom)) {
                    continue;
                }
                return [
                    'prompt' => "A rectangular tank is $long cm long, $wide cm wide and $tall cm tall, and it is $top/$bottom full of water. All of this water is poured into an empty rectangular tank whose base is $baseA cm by $baseB cm, and none of it spills. How deep, in centimeters, is the water in the second tank?",
                    'answer' => $deep,
                    'given' => ['kind' => 'pour', 'tank' => [$long, $wide, $tall], 'full' => [$top, $bottom], 'base' => [$baseA, $baseB]],
                ];
            }
            return null;
        }
        $edge = self::pick([6, 10, 12, 15, 20]);
        $bases = [];
        for ($long = $edge + 2; $long <= 80; $long++) {
            for ($wide = $edge + 2; $wide <= $long; $wide++) {
                if ($edge ** 3 % ($long * $wide) === 0) {
                    $bases[] = [$long, $wide];
                }
            }
        }
        [$long, $wide] = self::pick($bases);
        $rise = intdiv($edge ** 3, $long * $wide);
        $tall = $bottom * self::r(2, 12);
        $before = intdiv($tall * $top, $bottom);
        if ($before + $rise < $edge + 1 || $before + $rise > $tall - 1 || $tall > 60) {
            return null;
        }
        return [
            'prompt' => "A rectangular tank has a base $long cm by $wide cm and is $tall cm tall. It is $top/$bottom full of water. A solid metal cube with edges $edge cm long is set on the bottom of the tank. The cube is completely under water, and no water spills. How deep, in centimeters, is the water now?",
            'answer' => $before + $rise,
            'given' => ['kind' => 'cube', 'tank' => [$long, $wide, $tall], 'full' => [$top, $bottom], 'edge' => $edge],
        ];
    }

    public static function t_track_laps(): ?array {
        $unit = self::pick([4, 5, 6, 8, 9, 10, 12, 15, 16, 18, 20, 24]);
        [$x, $y] = [self::r(2, 9), self::r(3, 10)];
        [$fast, $slow] = [$unit * $x, $unit * $y];
        if ($x >= $y || self::gcd($x, $y) !== 1 || $fast < 40 || $slow > 150) {
            return null;
        }
        [$a, $b] = self::names(2);
        $start = "$a runs each lap of a circular track in $fast seconds, and $b runs each lap in $slow seconds. They start at the same time from the starting line and run in the same direction, each at a steady speed.";
        $given = ['fast' => $fast, 'slow' => $slow];
        $together = $unit * $x * $y;
        switch (self::r(0, 2)) {
            case 0:
                return ['prompt' => "$start After how many seconds are they next at the starting line at the same moment?", 'answer' => $together, 'given' => $given + ['ask' => 'together']];
            case 1:
                return ['prompt' => "$start How many laps has $a run when the two of them are next at the starting line at the same moment?", 'answer' => $y, 'given' => $given + ['ask' => 'laps']];
            default:
                if ($together % ($y - $x) !== 0) {
                    return null;
                }
                return ['prompt' => "$start After how many seconds does $a first catch up with $b from behind?", 'answer' => intdiv($together, $y - $x), 'given' => $given + ['ask' => 'pass']];
        }
    }

    public static function t_fraction_tank(): ?array {
        $fractions = [[1, 6], [1, 5], [1, 4], [1, 3], [3, 8], [2, 5], [1, 2], [3, 5], [5, 8], [2, 3], [3, 4], [4, 5], [5, 6]];
        $i = self::r(0, count($fractions) - 2);
        $j = self::r($i + 1, count($fractions) - 1);
        [[$n1, $d1], [$n2, $d2]] = [$fractions[$i], $fractions[$j]];
        $size = self::lcm($d1, $d2) * self::r(1, 30);
        if ($size < 60 || $size > 1200) {
            return null;
        }
        $added = intdiv($size * $n2, $d2) - intdiv($size * $n1, $d1);
        $left = $size - intdiv($size * $n2, $d2);
        $start = "A water tank is $n1/$d1 full. After " . self::count($added, 'gallon') . " of water are added, it is $n2/$d2 full.";
        $given = ['from' => [$n1, $d1], 'to' => [$n2, $d2], 'added' => $added];
        if (self::r(0, 1) === 0) {
            $rates = array_values(array_filter([2, 3, 4, 5, 6, 8, 10, 12, 15, 20, 25], static fn(int $r): bool => $left % $r === 0 && $left / $r >= 2 && $left / $r <= 90));
            if ($rates === []) {
                return null;
            }
            $rate = self::pick($rates);
            return [
                'prompt' => "$start Water then keeps flowing in at $rate gallons per minute. How many more minutes does it take to fill the tank?",
                'answer' => intdiv($left, $rate),
                'given' => $given + ['kind' => 'rate', 'rate' => $rate],
            ];
        }
        $minutes = self::r(3, 40);
        if ($left * $minutes % $added !== 0 || $left === $added || $left * $minutes > 120 * $added) {
            return null;
        }
        return [
            'prompt' => "$start Adding that water took $minutes minutes. If water keeps flowing in at the same steady rate, how many more minutes does it take to fill the tank?",
            'answer' => intdiv($left * $minutes, $added),
            'given' => $given + ['kind' => 'same_rate', 'minutes' => $minutes],
        ];
    }

    public static function t_semicircle_shapes(): ?array {
        $whole = 'where a and k are whole numbers. What is a + k?';
        switch (self::r(0, 3)) {
            case 0:
                $r = self::pick([6, 8, 10, 12, 14]);
                $tall = self::r(10, 48);
                return [
                    'prompt' => 'A window is a rectangle ' . 2 * $r . " inches wide and $tall inches tall with a semicircle on top of it. The diameter of the semicircle is the top side of the rectangle. The area of the whole window is a + kπ square inches, $whole",
                    'answer' => 2 * $r * $tall + intdiv($r * $r, 2),
                    'given' => ['kind' => 'window_area', 'wide' => 2 * $r, 'tall' => $tall],
                ];
            case 1:
                $r = self::r(5, 18);
                $tall = self::r(10, 48);
                return [
                    'prompt' => 'A window is a rectangle ' . 2 * $r . " inches wide and $tall inches tall with a semicircle on top of it. The diameter of the semicircle is the top side of the rectangle. The distance around the outside of the whole window is a + kπ inches, $whole",
                    'answer' => 2 * $r + 2 * $tall + $r,
                    'given' => ['kind' => 'window_around', 'wide' => 2 * $r, 'tall' => $tall],
                ];
            case 2:
                $r = self::r(3, 10);
                $long = 5 * self::r(4, 20);
                if ($long <= 2 * $r) {
                    return null;
                }
                return [
                    'prompt' => "A field is a rectangle $long meters long and " . 2 * $r . " meters wide with a semicircle joined to each of its two shorter sides. The diameter of each semicircle is the side it is joined to. The area of the whole field is a + kπ square meters, $whole",
                    'answer' => 2 * $r * $long + $r * $r,
                    'given' => ['kind' => 'field_area', 'long' => $long, 'wide' => 2 * $r],
                ];
            default:
                $r = self::r(3, 25);
                $long = 5 * self::r(4, 20);
                if ($long <= 2 * $r) {
                    return null;
                }
                return [
                    'prompt' => "A field is a rectangle $long meters long and " . 2 * $r . " meters wide with a semicircle joined to each of its two shorter sides. The diameter of each semicircle is the side it is joined to. The distance around the outside of the whole field is a + kπ meters, $whole",
                    'answer' => 2 * $long + 2 * $r,
                    'given' => ['kind' => 'field_around', 'long' => $long, 'wide' => 2 * $r],
                ];
        }
    }

    /** $count different numbers from 1 to $max, in order. @return int[] */
    private static function someNumbers(int $count, int $max): array {
        $numbers = array_slice(self::shuffled(range(1, $max)), 0, $count);
        sort($numbers);
        return $numbers;
    }

    public static function t_parity_probability(): ?array {
        [$what, $parity] = self::pick([['product', 'even'], ['product', 'odd'], ['sum', 'even'], ['sum', 'odd']]);
        $fits = static function (int $x, int $y) use ($what, $parity): bool {
            return (($what === 'product' ? $x * $y : $x + $y) % 2 === 0) === ($parity === 'even');
        };
        if (self::r(0, 1) === 0) {
            $first = self::someNumbers(self::r(3, 6), 12);
            $second = self::someNumbers(self::r(3, 6), 12);
            $good = 0;
            foreach ($first as $x) {
                foreach ($second as $y) {
                    $good += $fits($x, $y) ? 1 : 0;
                }
            }
            $all = count($first) * count($second);
            if ($good === 0 || $good === $all || $first === $second) {
                return null;
            }
            return [
                'prompt' => 'Spinner A has ' . count($first) . ' equal sections numbered ' . self::listOf($first) . '. Spinner B has ' . count($second) . ' equal sections numbered ' . self::listOf($second)
                    . ". Each spinner is spun once. As a fraction, what is the probability that the $what of the two numbers spun is $parity?",
                'fraction' => [$good, $all],
                'given' => ['kind' => 'spinners', 'lists' => [$first, $second], 'what' => $what, 'parity' => $parity],
            ];
        }
        $list = self::someNumbers(self::r(5, 8), 15);
        [$good, $all] = [0, 0];
        foreach ($list as $i => $x) {
            foreach ($list as $j => $y) {
                if ($i < $j) {
                    $all++;
                    $good += $fits($x, $y) ? 1 : 0;
                }
            }
        }
        if ($good === 0 || $good === $all) {
            return null;
        }
        return [
            'prompt' => 'Two different numbers are chosen at random from the list ' . self::listOf($list) . ". As a fraction, what is the probability that their $what is $parity?",
            'fraction' => [$good, $all],
            'given' => ['kind' => 'pair', 'lists' => [$list], 'what' => $what, 'parity' => $parity],
        ];
    }

    public static function t_square_multiplier(): ?array {
        $kind = self::r(0, 2);
        if ($kind === 2) {
            $third = self::pick([5, 7]);
            $powers = [2 => self::r(2, 7), 3 => self::r(1, 5), $third => self::r(0, 3)];
            $number = 1;
            $count = 1;
            $shown = [];
            foreach ($powers as $prime => $e) {
                $number *= $prime ** $e;
                $count *= intdiv($e, 2) + 1;
                if ($e > 0) {
                    $shown[] = $prime . ($e > 1 ? self::sup($e) : '');
                }
            }
            if ($number > 4000000 || $count < 4) {
                return null;
            }
            return [
                'prompt' => 'How many of the positive factors of ' . implode(' × ', $shown) . ' are perfect squares?',
                'answer' => $count,
                'given' => ['kind' => 'square_factors', 'powers' => $powers],
            ];
        }
        $root = $kind === 0 ? 2 : 3;
        $number = 1;
        $multiplier = 1;
        $odd = 0;
        foreach ([2 => self::r(0, 5), 3 => self::r(0, 3), 5 => self::r(0, 2), 7 => self::r(0, 1)] as $prime => $e) {
            $number *= $prime ** $e;
            $multiplier *= $prime ** (($root - $e % $root) % $root);
            $odd += $e % $root === 0 ? 0 : 1;
        }
        if ($number < 40 || $number > 3000 || $odd < 2 || $multiplier > 300 || $multiplier === $number || ($root === 3 && $multiplier === $number * $number)) {
            return null;
        }
        return [
            'prompt' => 'What is the smallest positive whole number k for which ' . self::n($number) . ' × k is a perfect ' . ($root === 2 ? 'square' : 'cube') . '?',
            'answer' => $multiplier,
            'given' => ['kind' => $root === 2 ? 'square' : 'cube', 'number' => $number],
        ];
    }

    // ---------------------------------------------------------------- Level 8

    public static function t_midpoint_figures(): ?array {
        $nth = [2 => 'second', 3 => 'third', 4 => 'fourth'];
        $kind = self::r(0, 3);
        if ($kind === 3) {
            $last = self::r(2, 3);
            [$p, $q] = [4 * self::r(2, 12), 4 * self::r(2, 12)];
            $area = $p * $q / 2;
            for ($i = 1; $i < $last; $i++) {
                $area /= 4;
            }
            if ($p === $q || $area !== floor($area)) {
                return null;
            }
            $story = "In triangle ABC, angle C is a right angle, AC = $p cm and BC = $q cm. The midpoints of the three sides of triangle ABC are joined to make a second triangle.";
            if ($last === 3) {
                $story .= ' The midpoints of the three sides of the second triangle are joined to make a third triangle.';
            }
            return [
                'prompt' => "$story What is the area of the {$nth[$last]} triangle, in square centimeters?",
                'answer' => (int)$area,
                'given' => ['kind' => 'triangle', 'legs' => [$p, $q], 'last' => $last],
            ];
        }
        $last = self::r(3, 4);
        $story = ' The midpoints of its four sides are joined in order to make a second square. The midpoints of the four sides of the second square are joined in order to make a third square.';
        if ($last === 4) {
            $story .= ' The midpoints of the four sides of the third square are joined in order to make a fourth square.';
        }
        if ($kind === 0) {
            $t = self::r(2, 12);
            [$area, $side] = $last === 3 ? [$t * $t, 2 * $t] : [2 * $t * $t, 4 * $t];
            return [
                'prompt' => "A square ABCD is drawn.$story The area of the {$nth[$last]} square is $area square centimeters. What is the perimeter of square ABCD, in centimeters?",
                'answer' => 4 * $side,
                'given' => ['kind' => 'square_back', 'area' => $area, 'last' => $last],
            ];
        }
        $side = 4 * self::r(1, 10);
        $inner = intdiv($side * $side, $last === 3 ? 4 : 8);
        if ($kind === 1) {
            return [
                'prompt' => "Each side of square ABCD is $side cm long.$story What is the area of the {$nth[$last]} square, in square centimeters?",
                'answer' => $inner,
                'given' => ['kind' => 'square_inner', 'side' => $side, 'last' => $last],
            ];
        }
        return [
            'prompt' => "Each side of square ABCD is $side cm long.$story What is the area of the region that is inside square ABCD but outside the {$nth[$last]} square, in square centimeters?",
            'answer' => $side * $side - $inner,
            'given' => ['kind' => 'square_between', 'side' => $side, 'last' => $last],
        ];
    }

    public static function t_boat_and_current(): ?array {
        $plane = self::r(0, 2) === 0;
        [$still, $flow] = $plane ? [10 * self::r(30, 60), 10 * self::r(2, 10)] : [self::r(6, 30), self::r(1, 8)];
        if ($flow >= $still - 1) {
            return null;
        }
        $distance = self::lcm($still + $flow, $still - $flow) * self::r(1, 3);
        [$with, $against] = [intdiv($distance, $still + $flow), intdiv($distance, $still - $flow)];
        if ($against > ($plane ? 9 : 12) || $with < 2) {
            return null;
        }
        $given = ['distance' => $distance, 'with' => $with, 'against' => $against];
        if ($plane) {
            $start = 'Flying with a steady wind, a plane takes ' . self::count($with, 'hour') . ' to fly ' . self::n($distance) . ' miles. Flying back against the same wind, it takes ' . self::count($against, 'hour')
                . '. The plane\'s speed in still air is the same both ways.';
            return self::r(0, 1) === 0
                ? ['prompt' => "$start What is the plane's speed in still air, in miles per hour?", 'answer' => $still, 'given' => $given + ['ask' => 'still']]
                : ['prompt' => "$start What is the speed of the wind, in miles per hour?", 'answer' => $flow, 'given' => $given + ['ask' => 'flow']];
        }
        $start = 'A boat takes ' . self::count($with, 'hour') . ' to travel ' . self::n($distance) . ' km down a river, and ' . self::count($against, 'hour')
            . ' to come back up the river to where it started. The boat\'s speed in still water and the speed of the current do not change.';
        switch (self::r(0, 2)) {
            case 0:
                return ['prompt' => "$start What is the boat's speed in still water, in km per hour?", 'answer' => $still, 'given' => $given + ['ask' => 'still']];
            case 1:
                return ['prompt' => "$start What is the speed of the current, in km per hour?", 'answer' => $flow, 'given' => $given + ['ask' => 'flow']];
            default:
                if ($distance % $flow !== 0) {
                    return null;
                }
                return ['prompt' => "$start How many hours would a raft, carried only by the current, take to float the same " . self::n($distance) . ' km down the river?', 'answer' => intdiv($distance, $flow), 'given' => $given + ['ask' => 'raft']];
        }
    }

    public static function t_grid_figures(): ?array {
        $kind = self::pick(['triangles', 'rectangles', 'rectangles', 'right', 'right']);
        if ($kind === 'triangles') {
            [$a, $b] = self::pick([[2, 1], [3, 1], [4, 1], [5, 1], [6, 1], [2, 2]]);
            $points = ($a + 1) * ($b + 1);
            $count = self::choose($points, 3) - ($b === 1 ? 2 * self::choose($a + 1, 3) : 8);
            $ask = 'How many triangles of positive area have all three of their vertices among these points?';
        } else {
            [$a, $b] = [self::r(2, 5), self::r(1, 4)];
            if ($a < $b || ($a + 1) * ($b + 1) > 24) {
                return null;
            }
            $points = ($a + 1) * ($b + 1);
            $count = self::choose($a + 1, 2) * self::choose($b + 1, 2);
            if ($kind === 'rectangles') {
                $ask = 'How many rectangles have all four of their vertices among these points and all four of their sides parallel to the axes?';
            } else {
                $count *= 4;
                $ask = 'How many right triangles have all three of their vertices among these points and both of their legs parallel to the axes?';
            }
        }
        [$x, $y] = self::shuffled([$a, $b]);
        return [
            'prompt' => "Consider the $points points (x, y) in the coordinate plane for which x and y are whole numbers with 0 ≤ x ≤ $x and 0 ≤ y ≤ $y. " . ($kind === 'rectangles' ? 'A square counts as a rectangle. ' : '') . "$ask",
            'answer' => $count,
            'given' => ['kind' => $kind, 'x' => $x, 'y' => $y],
        ];
    }

    public static function t_profit_chain(): ?array {
        $up = self::pick([20, 25, 40, 50, 60, 80, 100]);
        $off = self::pick([10, 20, 25, 30, 40]);
        $factor = (100 + $up) * (100 - $off);            // the sale price is this many ten-thousandths of the cost
        if ($factor <= 10000 || $factor % 100 !== 0) {
            return null;
        }
        $cost = 5 * self::r(8, 80);
        if ($cost * $up % 100 !== 0 || $cost * $factor % 10000 !== 0) {
            return null;
        }
        $marked = intdiv($cost * (100 + $up), 100);
        $sale = intdiv($cost * $factor, 10000);
        $thing = self::pick(['jacket', 'lamp', 'guitar', 'chair', 'rug', 'painting', 'telescope', 'mirror']);
        $start = "A shop buys a $thing, marks it up by $up% of what it paid, and later sells it for $off% off the marked price.";
        $given = ['up' => $up, 'off' => $off];
        switch (self::r(0, 2)) {
            case 0:
                return ['prompt' => "$start The shop's profit on the $thing is " . self::money(100 * ($sale - $cost)) . ". How many dollars did the shop pay for the $thing?", 'answer' => $cost, 'given' => $given + ['kind' => 'profit_to_cost', 'known' => $sale - $cost]];
            case 1:
                return ['prompt' => "$start The customer pays " . self::money(100 * $sale) . " for the $thing. How many dollars of profit does the shop make on it?", 'answer' => $sale - $cost, 'given' => $given + ['kind' => 'sale_to_profit', 'known' => $sale]];
            default:
                return ['prompt' => "$start The shop's profit on the $thing is " . self::money(100 * ($sale - $cost)) . '. How many dollars was the marked price?', 'answer' => $marked, 'given' => $given + ['kind' => 'profit_to_marked', 'known' => $sale - $cost]];
        }
    }

    public static function t_mean_median_mode(): ?array {
        $kind = self::r(0, 2);
        for ($try = 0; $try < 100; $try++) {             // so that the three questions come up equally often
            $made = self::meanMedianMode($kind);
            if ($made !== null) {
                return $made;
            }
        }
        return null;
    }

    private static function meanMedianMode(int $kind): ?array {
        $mean = self::r(8, 20);
        $median = self::r(5, 16);
        $note = '(The only mode is the one number that appears more often than any other.)';
        if ($kind === 0) {
            // The mode is below the median: it is the two smallest numbers.
            $mode = self::r(1, $median - 1);
            $largest = 5 * $mean - 2 * $mode - $median - ($median + 1);
            if ($largest <= $median + 1) {
                return null;
            }
            return [
                'prompt' => "Five positive whole numbers have a mean of $mean and a median of $median, and their only mode is $mode. $note What is the largest possible value of the largest of the five numbers?",
                'answer' => $largest,
                'given' => ['mean' => $mean, 'median' => $median, 'mode' => $mode, 'ask' => 'largest'],
            ];
        }
        // The mode is above the median: it is the two largest numbers, and the two smallest are different.
        $mode = $median + self::r(1, 12);
        $pair = 5 * $mean - $median - 2 * $mode;         // the sum of the two smallest
        if ($kind === 1) {
            $smallest = $pair - ($median - 1);
            if ($smallest < 1 || $smallest >= $median - 1) {
                return null;
            }
            return [
                'prompt' => "Five positive whole numbers have a mean of $mean and a median of $median, and their only mode is $mode. $note What is the smallest possible value of the smallest of the five numbers?",
                'answer' => $smallest,
                'given' => ['mean' => $mean, 'median' => $median, 'mode' => $mode, 'ask' => 'smallest'],
            ];
        }
        $smallest = intdiv($pair - 1, 2);
        if ($pair < 3 || $smallest < 1 || $pair - $smallest > $median - 1) {
            return null;
        }
        return [
            'prompt' => "Five positive whole numbers have a mean of $mean and a median of $median, and their only mode is $mode. $note What is the largest possible value of the smallest of the five numbers?",
            'answer' => $smallest,
            'given' => ['mean' => $mean, 'median' => $median, 'mode' => $mode, 'ask' => 'smallest_max'],
        ];
    }

    public static function t_tiles_and_blocks(): ?array {
        switch (self::r(0, 2)) {
            case 0:
                [$a, $b] = [self::r(4, 30), self::r(3, 24)];
                $side = self::lcm($a, $b);
                if ($a <= $b || $a % $b === 0 || $side > 240 || self::gcd($a, $b) === 1) {
                    return null;
                }
                return [
                    'prompt' => "Rectangular tiles that are each $a cm by $b cm are laid side by side, all turned the same way, with no gaps and no overlaps, to make a square. What is the smallest number of tiles that can make a square?",
                    'answer' => intdiv($side, $a) * intdiv($side, $b),
                    'given' => ['kind' => 'smallest_square', 'tile' => [$a, $b]],
                ];
            case 1:
                $unit = self::pick([12, 15, 18, 20, 24, 25, 30, 36, 40, 45]);
                [$x, $y] = [self::r(4, 16), self::r(3, 15)];
                if ($x <= $y || self::gcd($x, $y) !== 1) {
                    return null;
                }
                return [
                    'prompt' => 'A rectangular floor is ' . self::n($unit * $x) . ' cm by ' . self::n($unit * $y) . ' cm. It is to be covered exactly, with no gaps and no overlaps, by square tiles that are all the same size, with sides a whole number of centimeters long. If the tiles are as large as possible, how many tiles are needed?',
                    'answer' => $x * $y,
                    'given' => ['kind' => 'largest_tiles', 'floor' => [$unit * $x, $unit * $y]],
                ];
            default:
                $unit = self::pick([4, 5, 6, 8, 9, 10, 12, 15]);
                [$x, $y, $z] = [self::r(2, 9), self::r(2, 9), self::r(2, 9)];
                if ($x <= $y || $y <= $z || self::gcd(self::gcd($x, $y), $z) !== 1) {
                    return null;
                }
                return [
                    'prompt' => 'A rectangular box is ' . $unit * $x . ' cm long, ' . $unit * $y . ' cm wide and ' . $unit * $z . ' cm tall. It is to be filled exactly, with no space left over, by cubes that are all the same size, with edges a whole number of centimeters long. If the cubes are as large as possible, how many cubes are needed?',
                    'answer' => $x * $y * $z,
                    'given' => ['kind' => 'largest_cubes', 'box' => [$unit * $x, $unit * $y, $unit * $z]],
                ];
        }
    }
}
