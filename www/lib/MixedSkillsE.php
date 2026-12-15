<?php
declare(strict_types=1);

/**
 * The multi-skill problems of levels 17 to 20 (MixedSkillsPuzzles), the last
 * four "Hard" levels: problems like the last and hardest of a Math Olympiad
 * contest, where the first step is hidden. Level 17: digit sums of a range,
 * ages from a product, a snail in a well, clock hands, three workers,
 * palindromes. Level 18: last digits of powers, counting factors, trains,
 * staircase shapes, two groups and their means, a jar full and part full.
 * Level 19: three remainders, routes on a grid, the largest number with a
 * property, alternating sums, profit after a discount, growing figures.
 * Level 20: prime puzzles, handshakes, candles and tanks, overlapping
 * squares, full cryptarithms, factorials and triangular numbers. Nearly all
 * are made from numbers; full_cryptarithm is a bank (CRYPTARITHMS), each one
 * proved to have a single solution by MixedSkillsETest.
 */
final class MixedSkillsE {
    use MixedSkillsCore;

    /** name => ['level' =>, 'skills' => [keys of MixedSkillsPuzzles::SKILL_NAMES], 'about' =>] */
    public const TYPES = [
        'digit_sum_of_a_range' => ['level' => 17, 'skills' => ['counting', 'shortcuts'], 'about' => 'Count how often each digit is written in the ones and in the tens place, then add them up place by place.'],
        'ages_from_a_product' => ['level' => 17, 'skills' => ['factors', 'logic'], 'about' => 'List the ways three ages can multiply to the product, then use the sum and the clue to leave one.'],
        'snail_in_a_well' => ['level' => 17, 'skills' => ['equations', 'logic'], 'about' => 'Find the gain of a full day and night, then see that the last day has no slide back.'],
        'clock_hands' => ['level' => 17, 'skills' => ['measurement', 'fractions'], 'about' => 'Place the minute hand, then move the hour hand the right fraction of the way to the next hour.'],
        'three_workers' => ['level' => 17, 'skills' => ['work', 'equations'], 'about' => 'Add the three pairs\' rates to get twice the rate of all three, then take a pair away for one alone.'],
        'palindromes' => ['level' => 17, 'skills' => ['counting', 'divisibility'], 'about' => 'Turn a divisibility rule into a condition on the digits of a palindrome, then count the choices.'],

        'last_digit_of_a_power' => ['level' => 18, 'skills' => ['remainders', 'sequences'], 'about' => 'Find the cycle of ones digits of the powers, then use the exponent\'s remainder to find its place in the cycle.'],
        'number_of_factors' => ['level' => 18, 'skills' => ['primes', 'factors'], 'about' => 'Break the number into primes, then count its factors from the powers of each prime.'],
        'trains_passing' => ['level' => 18, 'skills' => ['distance', 'conversion'], 'about' => 'Change kilometers per hour to meters per second, then use the whole distance the train must cover, its own length included.'],
        'staircase_shape' => ['level' => 18, 'skills' => ['area', 'shortcuts'], 'about' => 'Find the size of the shape from its area, then see that its perimeter is that of the rectangle round it.'],
        'groups_and_means' => ['level' => 18, 'skills' => ['averages', 'ratios'], 'about' => 'Compare each group\'s mean with the overall mean to get the ratio of the groups, then share the total in that ratio.'],
        'tank_and_weights' => ['level' => 18, 'skills' => ['fractions', 'equations'], 'about' => 'The difference of the two weights is a fraction of the contents; find the contents, then the empty weight.'],

        'three_remainders' => ['level' => 19, 'skills' => ['remainders', 'factors'], 'about' => 'Use the least common multiple for the remainders that agree, then step through those numbers until the last condition fits.'],
        'grid_paths' => ['level' => 19, 'skills' => ['counting', 'logic'], 'about' => 'Count the routes to a corner and from it on by adding along the grid, then multiply (and subtract to avoid it).'],
        'largest_with_property' => ['level' => 19, 'skills' => ['cryptarithms', 'divisibility'], 'about' => 'Start from the largest number with different digits, then adjust the last digits to pass the divisibility rule.'],
        'alternating_sum' => ['level' => 19, 'skills' => ['sequences', 'shortcuts'], 'about' => 'Pair the terms so every pair is the same, then count the pairs from the sequence.'],
        'profit_and_discount' => ['level' => 19, 'skills' => ['percents', 'equations'], 'about' => 'Take a percent of a price, then a percent of the new price, and compare the result with the start.'],
        'figure_patterns' => ['level' => 19, 'skills' => ['triangular', 'sequences'], 'about' => 'Find the rule for the nth figure, then use it backwards or add the figures up.'],

        'prime_puzzles' => ['level' => 20, 'skills' => ['primes', 'logic'], 'about' => 'Use odd and even to see that one prime must be 2 (or list the candidates), then use the other clue.'],
        'couples_handshakes' => ['level' => 20, 'skills' => ['counting', 'triangular'], 'about' => 'Count all the pairs of people, then take away the pairs that do not shake hands.'],
        'candles_and_tanks' => ['level' => 20, 'skills' => ['rates', 'equations'], 'about' => 'Write what is left of each after a time from its rate, then find the time when one is a multiple of the other.'],
        'overlapping_squares' => ['level' => 20, 'skills' => ['area', 'fractions'], 'about' => 'From one square and its fraction get the overlap, from that the other square, then add without counting the overlap twice.'],
        'full_cryptarithm' => ['level' => 20, 'skills' => ['cryptarithms', 'logic'], 'about' => 'Find the carries first, then work out every letter of the sum.'],
        'consecutive_and_factors' => ['level' => 20, 'skills' => ['factors', 'sequences', 'triangular'], 'about' => 'Count the multiples of a prime, of its square and so on among 1 to n; or find the pattern in the triangular numbers.'],
    ];

    /** Sums and products with exactly one solution: [the puzzle, the words that can be asked for]. */
    public const CRYPTARITHMS = [
        ['NO + GUN + NO = HUNT', ['GUN', 'HUNT']],
        ['TOO + TOO + TOO + TOO = GOOD', ['TOO', 'GOOD']],
        ['ABC + ACB = CBA', ['ABC', 'CBA']],
        ['EGG + EGG = PAGE', ['EGG', 'PAGE']],
        ['MOM + MOM = WOWS', ['MOM', 'WOWS']],
        ['TOO + TOO = FOUR', ['TOO', 'FOUR']],
        ['AB + BC + CA = ABC', ['ABC']],
        ['ABCD × 4 = DCBA', ['ABCD', 'DCBA']],
        ['COCA + COLA = OASIS', ['COCA', 'COLA', 'OASIS']],
        ['BASE + BALL = GAMES', ['BASE', 'BALL', 'GAMES']],
        ['SEND + MORE = MONEY', ['SEND', 'MORE', 'MONEY']],
        ['HERE + SHE = COMES', ['HERE', 'SHE', 'COMES']],
        ['AB × AB = BCB', ['AB', 'BCB']],
        ['AB × BA = ACA', ['AB', 'ACA']],
        ['I + DID = TOO', ['DID', 'TOO']],
        ['ABC + ABC + ABC = BBB', ['ABC', 'BBB']],
    ];

    /** The value of every word of a CRYPTARITHMS puzzle. */
    private const CRYPTARITHM_VALUES = [
        'NO + GUN + NO = HUNT' => ['GUN' => 908, 'HUNT' => 1082],
        'TOO + TOO + TOO + TOO = GOOD' => ['TOO' => 499, 'GOOD' => 1996],
        'ABC + ACB = CBA' => ['ABC' => 459, 'CBA' => 954],
        'EGG + EGG = PAGE' => ['EGG' => 899, 'PAGE' => 1798],
        'MOM + MOM = WOWS' => ['MOM' => 757, 'WOWS' => 1514],
        'TOO + TOO = FOUR' => ['TOO' => 877, 'FOUR' => 1754],
        'AB + BC + CA = ABC' => ['ABC' => 198],
        'ABCD × 4 = DCBA' => ['ABCD' => 2178, 'DCBA' => 8712],
        'COCA + COLA = OASIS' => ['COCA' => 8186, 'COLA' => 8106, 'OASIS' => 16292],
        'BASE + BALL = GAMES' => ['BASE' => 7483, 'BALL' => 7455, 'GAMES' => 14938],
        'SEND + MORE = MONEY' => ['SEND' => 9567, 'MORE' => 1085, 'MONEY' => 10652],
        'HERE + SHE = COMES' => ['HERE' => 9454, 'SHE' => 894, 'COMES' => 10348],
        'AB × AB = BCB' => ['AB' => 26, 'BCB' => 676],
        'AB × BA = ACA' => ['AB' => 21, 'ACA' => 252],
        'I + DID = TOO' => ['DID' => 191, 'TOO' => 200],
        'ABC + ABC + ABC = BBB' => ['ABC' => 148, 'BBB' => 444],
    ];

    /** A whole number written as an exponent: 23 is "²³". */
    private static function sup(int $n): string {
        return strtr((string)$n, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    /** n choose k. */
    private static function choose(int $n, int $k): int {
        $c = 1;
        for ($i = 1; $i <= $k; $i++) {
            $c = intdiv($c * ($n - $k + $i), $i);
        }
        return $c;
    }

    // ───────────────────────── Level 17 ─────────────────────────

    public static function t_digit_sum_of_a_range(): ?array {
        $tens = self::r(2, 10);
        $kind = self::pick(['all', 'all', 'even', 'even', 'odd']);
        $round = $kind !== 'odd' && self::r(0, 1) === 1;
        $last = $round ? 10 * $tens : 10 * $tens - 1;
        if ($kind === 'even' && !$round) {
            $last--;                                    // the last even number below a ten
        }
        // The numbers below 10 × tens: each tens digit 0 to tens − 1 is written 10 times (5 for evens or odds),
        // and in each of the tens decades the ones digits add to 45 (20 for evens, 25 for odds).
        $tensDigits = intdiv(($tens - 1) * $tens, 2);
        $sum = match ($kind) {
            'all' => 10 * $tensDigits + 45 * $tens,
            'even' => 5 * $tensDigits + 20 * $tens,
            default => 5 * $tensDigits + 25 * $tens,
        };
        if ($round) {
            $sum += $tens === 10 ? 1 : $tens;           // the digits of the round number itself
        }
        $what = match ($kind) {
            'all' => "Every whole number from 1 to $last",
            'even' => "Every even number from 2 to $last",
            default => "Every odd number from 1 to $last",
        };
        return [
            'prompt' => "$what is written down once. (Writing 27, for example, uses the digits 2 and 7, which add 9 to the total.) What is the sum of all the digits that are written?",
            'answer' => $sum,
            'given' => ['kind' => $kind, 'last' => $last],
        ];
    }

    /** The ages a ≤ b ≤ c with a product and a sum. @return int[][] */
    private static function ageTriples(int $product, int $sum): array {
        $found = [];
        for ($a = 1; $a * $a * $a <= $product; $a++) {
            if ($product % $a !== 0) {
                continue;
            }
            $rest = intdiv($product, $a);
            for ($b = $a; $b * $b <= $rest; $b++) {
                if ($rest % $b === 0 && $a + $b + intdiv($rest, $b) === $sum) {
                    $found[] = [$a, $b, intdiv($rest, $b)];
                }
            }
        }
        return $found;
    }

    public static function t_ages_from_a_product(): ?array {
        if (self::r(1, 3) === 1) {
            // Products and sums that two sets of ages share: the clue is needed.
            $ages = self::pick([[2, 2, 9], [1, 6, 6], [2, 6, 6], [3, 3, 8], [2, 2, 10], [3, 3, 10], [2, 5, 9], [1, 5, 8], [4, 4, 9], [3, 6, 8], [2, 8, 8], [4, 4, 12], [3, 8, 8], [1, 8, 9], [2, 3, 12], [2, 9, 9], [3, 3, 12]]);
        } else {
            $ages = [self::r(1, 12), self::r(2, 12), self::r(2, 14)];
            sort($ages);
        }
        [$a, $b, $c] = $ages;
        $product = $a * $b * $c;
        $sum = $a + $b + $c;
        if ($product < 24 || $product > 400 || $a === $c) {
            return null;
        }
        $ways = 0;                                      // how many sets of three ages have the product
        for ($s = 3; $s <= $product + 2; $s++) {
            $ways += count(self::ageTriples($product, $s));
        }
        if ($ways < 4) {
            return null;
        }
        $same = self::ageTriples($product, $sum);
        $clue = '';
        if (count($same) > 1) {
            $clue = $a === $b && $b < $c ? 'young' : ($a < $b && $b === $c ? 'old' : null);
            if ($clue === null) {
                return null;
            }
            $fit = array_filter($same, static fn(array $t): bool => $clue === 'young' ? ($t[0] === $t[1] && $t[1] < $t[2]) : ($t[0] < $t[1] && $t[1] === $t[2]));
            if (count($fit) !== 1) {
                return null;
            }
        }
        $ask = $clue === 'old' ? 'youngest' : ($clue === 'young' ? 'oldest' : ($b === $c ? 'youngest' : ($a === $b ? 'oldest' : self::pick(['oldest', 'oldest', 'youngest']))));
        [$parent] = self::names(1);
        $clueText = ['' => '', 'young' => ' The two youngest are twins, and the third child is older.', 'old' => ' The two oldest are twins, and the third child is younger.'][$clue];
        return [
            'prompt' => "$parent has three children. Each child's age is a whole number of years. The product of the three ages is $product, and the sum of the three ages is $sum.$clueText How old is the $ask child?",
            'answer' => $ask === 'oldest' ? $c : $a,
            'given' => ['product' => $product, 'sum' => $sum, 'clue' => $clue, 'ask' => $ask],
        ];
    }

    public static function t_snail_in_a_well(): ?array {
        $story = self::pick(['snail', 'frog', 'caterpillar', 'money']);
        if ($story === 'money') {
            [$up, $down, $goal] = [self::r(8, 20), self::r(2, 12), 5 * self::r(8, 30)];
        } else {
            [$up, $down, $goal] = [self::r(3, 9), self::r(1, 7), self::r(12, 60)];
        }
        if ($down >= $up || $goal <= $up) {
            return null;
        }
        // Before the last day the net gain must reach goal − up; the last day has no slide back.
        $day = intdiv($goal - $up + ($up - $down) - 1, $up - $down) + 1;
        if ($day < 4 || $day > 30) {
            return null;
        }
        [$name] = self::names(1);
        $prompt = match ($story) {
            'snail' => "A snail is at the bottom of a well $goal feet deep. Each day it climbs up $up feet, and each night it slides back down " . self::count($down, 'foot', 'feet') . '. Counting the first day of climbing as day 1, on which day does the snail first reach the top of the well?',
            'frog' => "A frog is at the bottom of a pit $goal feet deep. Every day it jumps and climbs up $up feet, and every night it slips back " . self::count($down, 'foot', 'feet') . '. Counting the first day of climbing as day 1, on which day does the frog first reach the top of the pit?',
            'caterpillar' => "A caterpillar starts at the bottom of a pole $goal inches tall. Each day it crawls up $up inches, and each night, asleep, it slips back down " . self::count($down, 'inch', 'inches') . '. Counting the first day of crawling as day 1, on which day does the caterpillar first reach the top of the pole?',
            default => "$name starts with no money. Every Saturday $name earns \$$up, and every Sunday $name spends \$$down. After how many Saturdays does $name first have \$$goal or more at the end of a Saturday?",
        };
        return ['prompt' => $prompt, 'answer' => $day, 'given' => ['story' => $story, 'up' => $up, 'down' => $down, 'goal' => $goal]];
    }

    public static function t_clock_hands(): ?array {
        if (self::r(1, 4) === 1) {
            // How far the hour hand turns in a stretch of time: half a degree a minute.
            $from = 10 * self::r(6, 60);                    // minutes after noon, from 1:00 on
            $minutes = 10 * self::r(5, 40);
            $to = $from + $minutes;
            if ($to >= 720 || $minutes % 60 === 0) {
                return null;
            }
            $time = static fn(int $m): string => intdiv($m, 60) . ':' . str_pad((string)($m % 60), 2, '0', STR_PAD_LEFT) . ' p.m.';
            return [
                'prompt' => 'Through how many degrees does the hour hand of a clock turn between ' . $time($from) . ' and ' . $time($to) . ' on the same day?',
                'answer' => intdiv($minutes, 2),
                'given' => ['kind' => 'turn', 'from' => $time($from), 'to' => $time($to)],
            ];
        }
        $hour = self::r(1, 12);
        $minute = self::pick([10, 20, 30, 40, 50, 10, 20, 30, 40, 50, 12, 24, 36, 48]);
        // The minute hand is at 6 × minute degrees, the hour hand at 30 × hour + minute ÷ 2.
        $twice = abs(60 * ($hour % 12) - 11 * $minute);     // twice the angle
        $twice = min($twice, 720 - $twice);
        if ($twice === 0 || $twice === 360 || $twice % 2 !== 0) {
            return null;
        }
        $time = $hour . ':' . $minute;
        return [
            'prompt' => "What is the smaller angle, in degrees, between the hour hand and the minute hand of a clock at exactly $time?",
            'answer' => intdiv($twice, 2),
            'given' => ['kind' => 'angle', 'time' => $time],
        ];
    }

    /** @var ?int[][] the pair times x < y < z whose three workers together take a whole time: [x, y, z, together] */
    private static ?array $workerSets = null;

    public static function t_three_workers(): ?array {
        if (self::$workerSets === null) {
            self::$workerSets = [];
            for ($x = 2; $x <= 36; $x++) {
                for ($y = $x + 1; $y <= 36; $y++) {
                    for ($z = $y + 1; $z <= 36; $z++) {
                        // 1/x + 1/y + 1/z is twice the rate of all three.
                        $pairs = $x * $y + $y * $z + $x * $z;
                        if ((2 * $x * $y * $z) % $pairs === 0 && intdiv(2 * $x * $y * $z, $pairs) < $x) {
                            self::$workerSets[] = [$x, $y, $z, intdiv(2 * $x * $y * $z, $pairs)];
                        }
                    }
                }
            }
        }
        $set = self::pick(self::$workerSets);
        $together = $set[3];
        [$ab, $bc, $ac] = self::shuffled([$set[0], $set[1], $set[2]]);
        // One alone: all three less the pair without them. A is without BC, B without AC, C without AB.
        $alone = [];
        foreach (['A' => $bc, 'B' => $ac, 'C' => $ab] as $who => $others) {
            if (($together * $others) % ($others - $together) === 0 && intdiv($together * $others, $others - $together) <= 120) {
                $alone[$who] = intdiv($together * $others, $others - $together);
            }
        }
        $ask = $alone !== [] && self::r(1, 2) === 1 ? self::pick(array_keys($alone)) : 'all';
        $answer = $ask === 'all' ? $together : $alone[$ask];
        if (self::r(1, 2) === 1) {
            $unit = self::pick(['hours', 'minutes']);
            $thing = $unit === 'hours' ? 'a swimming pool' : 'a tank';
            $prompt = "Three pipes can fill $thing. Pipes A and B together fill it in $ab $unit. Pipes B and C together fill it in $bc $unit. Pipes A and C together fill it in $ac $unit. "
                . ($ask === 'all' ? "How many $unit do all three pipes take to fill it together?" : "How many $unit does pipe $ask take to fill it alone?");
        } else {
            $names = self::names(3);
            $n = array_combine(['A', 'B', 'C'], $names);
            $job = self::pick(['paint a barn', 'dig a garden', 'build a fence', 'clean a gym', 'sort a library']);
            $unit = self::pick(['hours', 'days']);
            $prompt = "{$n['A']} and {$n['B']} together can $job in $ab $unit. {$n['B']} and {$n['C']} together can do it in $bc $unit. {$n['A']} and {$n['C']} together can do it in $ac $unit. Each always works at a steady rate. "
                . ($ask === 'all' ? "How many $unit do all three take, working together?" : "How many $unit does {$n[$ask]} take, working alone?");
        }
        return ['prompt' => $prompt, 'answer' => $answer, 'given' => ['ab' => $ab, 'bc' => $bc, 'ac' => $ac, 'ask' => $ask]];
    }

    public static function t_palindromes(): ?array {
        [$digits, $by] = self::pick([
            [3, 2], [3, 3], [3, 4], [3, 5], [3, 6], [3, 9], [3, 11],
            [4, 2], [4, 3], [4, 4], [4, 5], [4, 6], [4, 9], [4, 11],
            [5, 2], [5, 4], [5, 5],
        ]);
        // Build each palindrome from its first half and test it.
        $half = intdiv($digits + 1, 2);
        $count = 0;
        for ($start = 10 ** ($half - 1); $start < 10 ** $half; $start++) {
            $s = (string)$start;
            $whole = (int)($s . substr(strrev($s), $digits % 2));
            if ($whole % $by === 0) {
                $count++;
            }
        }
        $word = [3 => 'three', 4 => 'four', 5 => 'five'][$digits];
        $example = [3 => '474 or 838', 4 => '2,772 or 5,335', 5 => '12,321 or 40,604'][$digits];
        $rule = $by === 2 ? 'are even' : "are divisible by $by";
        return [
            'prompt' => "A palindrome is a number that reads the same forwards and backwards, like $example. How many $word-digit palindromes $rule?",
            'answer' => $count,
            'given' => ['digits' => $digits, 'by' => $by],
        ];
    }

    // ───────────────────────── Level 18 ─────────────────────────

    /** The ones digit of base to the power, from the cycle of the base's ones digits. */
    private static function onesOfPower(int $base, int $power): int {
        $cycle = [];
        for ($d = $base % 10; !in_array($d, $cycle, true); $d = ($d * $base) % 10) {
            $cycle[] = $d;
        }
        return $cycle[($power - 1) % count($cycle)];
    }

    public static function t_last_digit_of_a_power(): ?array {
        $bases = [2, 3, 7, 8, 12, 13, 17, 18, 4, 9, 22, 23];
        $a = self::pick($bases);
        $b = self::pick($bases);
        [$m, $n] = [self::r(11, 60), self::r(11, 60)];
        $kind = self::pick(['sum', 'product', 'count']);
        $means = static fn(int $base, int $power): string => $base . self::sup($power) . " means $power copies of $base multiplied together";
        if ($kind === 'count') {
            if ($a % 10 === 4 || $a % 10 === 9) {
                return null;
            }
            $last = self::r(18, 70);
            $digit = self::onesOfPower($a, self::r(1, 4));
            // The digit comes once in every four powers.
            $first = 1;
            while (self::onesOfPower($a, $first) !== $digit) {
                $first++;
            }
            $count = intdiv($last - $first, 4) + 1;
            return [
                'prompt' => "The powers of $a are $a" . self::sup(1) . " = $a, $a" . self::sup(2) . ' = ' . $a * $a . ", $a" . self::sup(3) . ' = ' . self::n($a ** 3) . ", and so on: $a" . 'ⁿ' . " means n copies of $a multiplied together. For how many of the whole numbers n from 1 to $last does $a" . 'ⁿ' . " have a ones digit of $digit?",
                'answer' => $count,
                'given' => ['kind' => 'count', 'a' => $a, 'last' => $last, 'digit' => $digit],
            ];
        }
        if ($a === $b || $m === $n) {
            return null;
        }
        $x = self::onesOfPower($a, $m);
        $y = self::onesOfPower($b, $n);
        $expression = $a . self::sup($m) . ($kind === 'sum' ? ' + ' : ' × ') . $b . self::sup($n);
        return [
            'prompt' => 'In this problem, ' . $means($a, $m) . ', and ' . $means($b, $n) . ". What is the ones digit of $expression?",
            'answer' => ($kind === 'sum' ? $x + $y : $x * $y) % 10,
            'given' => ['kind' => $kind, 'a' => $a, 'm' => $m, 'b' => $b, 'n' => $n],
        ];
    }

    /** How many factors a number has, from its prime powers. */
    private static function factorCount(int $number): int {
        $count = 1;
        for ($p = 2; $number > 1; $p++) {
            $power = 0;
            while ($number % $p === 0) {
                $number = intdiv($number, $p);
                $power++;
            }
            $count *= $power + 1;
        }
        return $count;
    }

    public static function t_number_of_factors(): ?array {
        switch (self::r(1, 5)) {
            case 1:
            case 2:
                $parts = [];
                foreach ([1, 2, 3] as $i) {
                    $parts[] = self::pick([2, 3, 4, 5, 6, 7, 8, 9, 10, 12, 14, 15]);
                }
                if (count(array_unique($parts)) < 3) {
                    return null;
                }
                sort($parts);
                $product = (int)array_product($parts);
                return [
                    'prompt' => 'The number N is ' . implode(' × ', $parts) . '. Both 1 and N itself are factors of N. How many different whole numbers are factors of N?',
                    'answer' => self::factorCount($product),
                    'given' => ['kind' => 'product', 'parts' => $parts],
                ];
            case 3:
                [$factors, $smallest] = self::pick([[6, 12], [8, 24], [9, 36], [10, 48], [12, 60], [14, 192], [15, 144], [16, 120], [18, 180], [20, 240]]);
                return [
                    'prompt' => "The number 10 has exactly 4 factors: 1, 2, 5 and 10. What is the smallest whole number that has exactly $factors factors?",
                    'answer' => $smallest,
                    'given' => ['kind' => 'smallest', 'factors' => $factors],
                ];
            default:
                $number = 2 ** self::r(2, 4) * 3 ** self::r(1, 2) * 5 ** self::r(0, 1) * 7 ** (self::r(1, 4) === 1 ? 1 : 0);
                if ($number > 1000) {
                    return null;
                }
                $which = self::pick(['odd', 'even', 'multiple', 'multiple', 'multiple']);
                if ($which === 'multiple') {
                    $of = self::pick([3, 4, 5, 6, 8, 9, 10, 12, 15]);
                    if ($number % $of !== 0 || $number === $of) {
                        return null;
                    }
                    // A factor that is a multiple of k is k times a factor of number ÷ k.
                    $answer = self::factorCount(intdiv($number, $of));
                    $what = "are multiples of $of";
                } else {
                    $oddPart = $number;
                    while ($oddPart % 2 === 0) {
                        $oddPart = intdiv($oddPart, 2);
                    }
                    $odd = self::factorCount($oddPart);
                    $answer = $which === 'odd' ? $odd : self::factorCount($number) - $odd;
                    $what = "are $which numbers";
                    $of = 0;
                }
                return [
                    'prompt' => "Both 1 and $number are factors of $number. How many of the factors of $number $what?",
                    'answer' => $answer,
                    'given' => ['kind' => $which, 'number' => $number, 'of' => $of],
                ];
        }
    }

    public static function t_trains_passing(): ?array {
        $speeds = [36 => 10, 54 => 15, 72 => 20, 90 => 25, 108 => 30];     // km per hour => meters per second
        $kmh = self::pick(array_keys($speeds));
        $ms = $speeds[$kmh];
        $length = 10 * self::r(8, 40);
        $kind = self::pick(['through', 'through', 'length', 'opposite', 'overtake']);
        $given = ['kind' => $kind, 'kmh' => $kmh, 'length' => $length];
        switch ($kind) {
            case 'through':
                [$thing, $into, $out] = self::pick([['goes through a tunnel', 'enters the tunnel', 'leaves it'], ['crosses a bridge', 'reaches the bridge', 'is off it']]);
                $other = 10 * self::r(10, 150);
                if (($length + $other) % $ms !== 0) {
                    return null;
                }
                return [
                    'prompt' => "A train $length meters long travels at a steady $kmh kilometers per hour. It $thing " . self::n($other) . " meters long. How many seconds pass from the moment the front of the train $into until the moment the back of the train $out?",
                    'answer' => intdiv($length + $other, $ms),
                    'given' => $given + ['other' => $other],
                ];
            case 'length':
                $seconds = self::r(12, 90);
                $other = $ms * $seconds - $length;
                if ($other < 100 || $other > 2000) {
                    return null;
                }
                return [
                    'prompt' => "A train travels at a steady $kmh kilometers per hour through a tunnel " . self::n($other) . " meters long. From the moment the front of the train enters the tunnel until the moment the back of the train leaves it, $seconds seconds pass. How many meters long is the train?",
                    'answer' => $length,
                    'given' => $given + ['other' => $other, 'seconds' => $seconds],
                ];
            default:
                $kmh2 = self::pick(array_keys($speeds));
                $ms2 = $speeds[$kmh2];
                $length2 = 10 * self::r(8, 40);
                if ($kind === 'overtake' && $kmh2 >= $kmh) {
                    return null;
                }
                $closing = $kind === 'opposite' ? $ms + $ms2 : $ms - $ms2;
                if ($length2 === $length || ($length + $length2) % $closing !== 0) {
                    return null;
                }
                $prompt = $kind === 'opposite'
                    ? "Two trains travel toward each other on side-by-side tracks. One is $length meters long and travels at $kmh kilometers per hour. The other is $length2 meters long and travels at $kmh2 kilometers per hour. How many seconds pass from the moment their fronts meet until the moment their back ends pass each other?"
                    : "A fast train $length meters long travels at $kmh kilometers per hour. On the next track, going the same way, is a slow train $length2 meters long travelling at $kmh2 kilometers per hour. How many seconds pass from the moment the front of the fast train reaches the back of the slow train until the moment the back of the fast train passes the front of the slow train?";
                return [
                    'prompt' => $prompt,
                    'answer' => intdiv($length + $length2, $closing),
                    'given' => $given + ['kmh2' => $kmh2, 'length2' => $length2],
                ];
        }
    }

    public static function t_staircase_shape(): ?array {
        $kind = self::pick(['ones', 'ones', 'twos', 'corners', 'corners']);
        if ($kind === 'corners') {
            [$long, $wide, $cut] = [self::r(10, 30), self::r(8, 24), self::r(1, 5)];
            if ($wide >= $long || $wide <= 2 * $cut + 1) {
                return null;
            }
            $area = $long * $wide - 4 * $cut * $cut;
            return [
                'prompt' => "A rectangular sheet of paper is $long cm long. A square with sides of $cut cm is cut away from each of its four corners. The paper that is left has an area of $area square centimeters. What is the perimeter of the paper that is left, in centimeters?",
                'answer' => 2 * ($long + $wide),
                'given' => ['kind' => $kind, 'long' => $long, 'cut' => $cut, 'area' => $area],
            ];
        }
        $side = self::r(1, 5);
        if ($kind === 'ones') {
            $rows = self::r(4, 13);
            $tiles = intdiv($rows * ($rows + 1), 2);
            $bottom = $rows;
            $step = '1 tile fewer';
        } else {
            $rows = self::r(3, 10);
            $tiles = $rows * $rows;
            $bottom = 2 * $rows - 1;
            $step = '2 tiles fewer';
        }
        // The shape's perimeter is that of the rectangle round it: bottom wide, rows tall.
        return [
            'prompt' => "A staircase shape is made of $tiles square tiles, each with sides of $side cm, laid flat with no gaps. The tiles are in rows: every row starts at the same left edge, each row has $step than the row below it, and the top row is 1 tile. What is the perimeter of the whole shape, in centimeters?",
            'answer' => 2 * ($bottom + $rows) * $side,
            'given' => ['kind' => $kind, 'tiles' => $tiles, 'side' => $side],
        ];
    }

    public static function t_groups_and_means(): ?array {
        [$p, $q] = [self::r(1, 4), self::r(1, 4)];
        if ($p === $q || self::gcd($p, $q) !== 1) {
            return null;
        }
        $unit = self::r(2, 9);
        $total = ($p + $q) * $unit;
        if ($total < 18 || $total > 36) {
            return null;
        }
        $spread = self::r(1, 4);
        $story = self::pick(['class', 'club', 'fruit']);
        $low = $story === 'fruit' ? 10 * self::r(9, 16) : self::r(60, 80);
        if ($story === 'fruit') {
            $spread = 5 * self::r(1, 2);
        }
        // p × unit things with the low mean, q × unit with the high one: the overall mean is q parts of the way up.
        $high = $low + ($p + $q) * $spread;
        $mean = $low + $q * $spread;
        $groups = [['size' => $p * $unit, 'mean' => $low], ['size' => $q * $unit, 'mean' => $high]];
        if (self::r(0, 1) === 1) {
            $groups = array_reverse($groups);
        }
        [$first, $second] = $groups;                // the second group is asked for
        [$one, $two] = self::r(0, 1) === 1 ? [0, 1] : [1, 0];
        $whole = self::r(1, 3) > 1;                 // the whole number is told, or the size of the first group
        $size = $first['size'];
        [$m1, $m2] = [$first['mean'], $second['mean']];
        [$kinds, $start, $means, $where] = match ($story) {
            'class' => [['boys', 'girls'], ["A class has $total students.", "A class has exactly $size %s, and the rest of its students are %s."],
                "On a test, the mean score of the %s is $m1, the mean score of the %s is $m2, and the mean score of the whole class is $mean.", 'in the class'],
            'club' => [['fourth graders', 'fifth graders'], ["A math club has $total members, all of them fourth graders or fifth graders.", "A math club has exactly $size %s, and the rest of its members are %s."],
                "In a contest, the mean score of the %s is $m1, the mean score of the %s is $m2, and the mean score of the whole club is $mean.", 'in the club'],
            default => [['apples', 'pears'], ["A basket holds $total pieces of fruit, all of them apples or pears.", "A basket holds exactly $size %s, and the rest of the fruit in it is %s."],
                "The mean weight of the %s is $m1 grams, the mean weight of the %s is $m2 grams, and the mean weight of all the fruit is $mean grams.", 'in the basket'],
        };
        $prompt = ($whole ? $start[0] : sprintf($start[1], $kinds[$one], $kinds[$two])) . ' ' . sprintf($means, $kinds[$one], $kinds[$two]) . " How many {$kinds[$two]} are $where?";
        return [
            'prompt' => $prompt,
            'answer' => $second['size'],
            'given' => ['total' => $whole ? $total : 0, 'first' => $whole ? 0 : $size, 'mean1' => $first['mean'], 'mean2' => $second['mean'], 'mean' => $mean],
        ];
    }

    /** The fractions of tank_and_weights: [numerator, denominator, as it is said]. */
    public const FULLNESS = [
        [1, 2, 'half full'], [1, 3, 'one third full'], [2, 3, 'two thirds full'], [1, 4, 'one quarter full'], [3, 4, 'three quarters full'],
        [1, 5, 'one fifth full'], [2, 5, 'two fifths full'], [3, 5, 'three fifths full'],
    ];

    public static function t_tank_and_weights(): ?array {
        [$p, $q, $words] = self::pick(self::FULLNESS);
        [$thing, $stuff, $unit, $empty, $contents] = match (self::r(1, 4)) {
            1 => ['jar', 'honey', 'grams', 10 * self::r(12, 40), $q * 10 * self::r(4, 15)],
            2 => ['barrel', 'oil', 'kilograms', self::r(8, 25), $q * self::r(6, 20)],
            3 => ['bucket', 'sand', 'pounds', self::r(2, 6), $q * self::r(2, 8)],
            default => ['crate', 'apples', 'pounds', self::r(3, 12), $q * self::r(3, 10)],
        };
        $full = $empty + $contents;
        $part = $empty + intdiv($contents * $p, $q);
        $given = ['full' => $full, 'part' => $part, 'words' => $words, 'unit' => $unit];
        $start = "A $thing full of $stuff weighs " . self::n($full) . " $unit. When the $thing is only $words, it weighs " . self::n($part) . " $unit.";
        if (self::r(1, 3) === 1) {
            [$p2, $q2, $words2] = self::pick(self::FULLNESS);
            if ($contents % $q2 !== 0 || $p2 * $q === $p * $q2) {
                return null;
            }
            return [
                'prompt' => "$start How many $unit does the $thing weigh when it is $words2?",
                'answer' => $empty + intdiv($contents * $p2, $q2),
                'given' => $given + ['ask' => $words2],
            ];
        }
        return [
            'prompt' => "$start How many $unit does the empty $thing weigh?",
            'answer' => $empty,
            'given' => $given + ['ask' => 'empty'],
        ];
    }

    // ───────────────────────── Level 19 ─────────────────────────

    public static function t_three_remainders(): ?array {
        if (self::r(1, 2) === 1) {
            // The same remainder for several sizes of group, and none for one more.
            $sizes = self::pick([[2, 3, 4], [2, 3, 4, 5], [2, 3, 4, 6], [3, 4, 5], [2, 3, 5], [3, 4, 6], [4, 5, 6], [2, 3, 4, 5, 6], [3, 5, 6], [2, 4, 5]]);
            $exact = self::pick([5, 7, 11, 13]);
            $left = self::r(1, min($sizes) - 1);
            $common = array_reduce($sizes, static fn(int $l, int $s): int => self::lcm($l, $s), 1);
            if (self::gcd($common, $exact) !== 1) {
                return null;
            }
            // One of left, left + common, left + 2 × common, … (the first `exact` of them) is a multiple of exact.
            for ($number = $left; $number % $exact !== 0; $number += $common);
            if ($number <= max($sizes) || $number < 20) {
                return null;
            }
            $list = implode(', ', array_slice($sizes, 0, -1)) . ' or ' . end($sizes);
            [$intro, $thing, $packed, $where] = $number > 150 ? ['A shop has a big jar of marbles.', 'marble', 'the marbles are packed in bags of', 'in the jar'] : self::pick([
                ['A farmer has a basket of eggs.', 'egg', 'the eggs are packed in boxes of', 'in the basket'],
                ['A coach lines up all the players at a camp.', 'player', 'the players stand in rows of', 'at the camp'],
                ['A baker has a tray of muffins.', 'muffin', 'the muffins are packed in bags of', 'on the tray'],
                ['A shop has a jar of marbles.', 'marble', 'the marbles are packed in bags of', 'in the jar'],
            ]);
            $over = $left === 1 ? "1 $thing is" : "$left {$thing}s are";
            return [
                'prompt' => "$intro When $packed $list, exactly $over left over each time. When $packed $exact, none are left over. What is the smallest number of {$thing}s there could be $where?",
                'answer' => $number,
                'given' => ['kind' => 'same', 'sizes' => $sizes, 'left' => $left, 'exact' => $exact],
            ];
        }
        $sizes = self::pick([[3, 4, 5], [3, 5, 7], [4, 5, 7], [2, 5, 7], [5, 7, 9], [3, 7, 8], [5, 6, 7], [3, 4, 7], [4, 5, 9], [3, 5, 8]]);
        $common = $sizes[0] * $sizes[1] * $sizes[2];
        $number = self::r(max($sizes) + 1, $common - 1);    // the smallest: it is below the least common multiple
        $rems = array_map(static fn(int $s): int => $number % $s, $sizes);
        if (in_array(0, $rems, true) || count(array_unique($rems)) < 3 || $number < 20) {
            return null;
        }
        $told = "A whole number leaves a remainder of {$rems[0]} when it is divided by {$sizes[0]}, a remainder of {$rems[1]} when it is divided by {$sizes[1]}, and a remainder of {$rems[2]} when it is divided by {$sizes[2]}.";
        if (self::r(1, 2) === 1) {
            return [
                'prompt' => "$told What is the smallest number it could be?",
                'answer' => $number,
                'given' => ['kind' => 'three', 'sizes' => $sizes, 'rems' => $rems, 'low' => 0, 'high' => 0],
            ];
        }
        $number += $common * self::r(1, 2);
        $width = intdiv($common, 10) * 10;
        $low = 10 * self::r(intdiv($number - $width, 10) + 1, intdiv($number - 1, 10));
        if ($low >= $number || $low + $width <= $number || $low < 10) {
            return null;
        }
        return [
            'prompt' => "$told The number is greater than " . self::n($low) . ' and less than ' . self::n($low + $width) . '. What is the number?',
            'answer' => $number,
            'given' => ['kind' => 'three', 'sizes' => $sizes, 'rems' => $rems, 'low' => $low, 'high' => $low + $width],
        ];
    }

    public static function t_grid_paths(): ?array {
        [$east, $north] = [self::r(3, 5), self::r(2, 5)];
        [$x, $y] = [self::r(1, $east), self::r(1, $north)];
        if (($x === $east && $y === $north) || $east + $north < 6) {
            return null;
        }
        $all = self::choose($east + $north, $east);
        $through = self::choose($x + $y, $x) * self::choose($east - $x + $north - $y, $east - $x);
        $avoid = self::r(1, 2) === 1;
        [$name] = self::names(1);
        [$place, $spot] = self::pick([['school', 'bakery'], ['the library', 'fountain'], ['the pool', 'mailbox'], ['the park', 'fire station']]);
        $corner = self::count($x, 'block') . ' east and ' . self::count($y, 'block') . ' north of home';
        return [
            'prompt' => "The streets of a town form a grid of square blocks. $name walks from home to $place, which is $east blocks east and $north blocks north of home, always along the streets and only ever east or north. A $spot stands at the street corner $corner. How many different routes from home to $place "
                . ($avoid ? "do NOT go through the corner where the $spot stands?" : "go through the corner where the $spot stands?"),
            'answer' => $avoid ? $all - $through : $through,
            'given' => ['east' => $east, 'north' => $north, 'x' => $x, 'y' => $y, 'avoid' => $avoid],
        ];
    }

    public static function t_largest_with_property(): ?array {
        if (self::r(1, 4) === 1) {
            $times = self::r(11, 60);
            // Three-digit numbers that are `times` times the sum of their digits.
            $found = [];
            for ($h = 1; $h <= 9; $h++) {
                for ($t = 0; $t <= 9; $t++) {
                    for ($u = 0; $u <= 9; $u++) {
                        if (100 * $h + 10 * $t + $u === $times * ($h + $t + $u)) {
                            $found[] = 100 * $h + 10 * $t + $u;
                        }
                    }
                }
            }
            if (count($found) < 2) {
                return null;
            }
            $largest = self::r(1, 3) > 1;
            return [
                'prompt' => 'What is the ' . ($largest ? 'largest' : 'smallest') . " three-digit number that is exactly $times times the sum of its digits?",
                'answer' => $largest ? max($found) : min($found),
                'given' => ['kind' => 'digitsum', 'times' => $times, 'largest' => $largest],
            ];
        }
        $digits = self::r(3, 5);
        $by = self::pick([8, 9, 11, 12, 15, 18, 36, 45, 72]);
        $largest = self::r(1, 4) > 1;
        // Walk from the end of the range until a number with different digits is a multiple.
        $number = $largest ? 10 ** $digits - 1 : 10 ** ($digits - 1);
        while ($number % $by !== 0 || count(array_unique(str_split((string)$number))) < $digits) {
            $number += $largest ? -1 : 1;
        }
        $word = [3 => 'three', 4 => 'four', 5 => 'five'][$digits];
        return [
            'prompt' => 'What is the ' . ($largest ? 'largest' : 'smallest') . " $word-digit number that is divisible by $by and has $word different digits?",
            'answer' => $number,
            'given' => ['kind' => 'divisible', 'digits' => $digits, 'by' => $by, 'largest' => $largest],
        ];
    }

    public static function t_alternating_sum(): ?array {
        $kind = self::pick(['pairs', 'pairs', 'odd', 'squares']);
        if ($kind === 'squares') {
            $top = 2 * self::r(5, 20);
            $term = static fn(int $k): string => "$k × $k";
            // Each pair k × k − (k − 1) × (k − 1) is k + (k − 1): the sum is 1 + 2 + … + top.
            return [
                'prompt' => 'In this expression the pattern goes on in the same way all the way down to 1 × 1. What is the value of ' . $term($top) . ' − ' . $term($top - 1) . ' + ' . $term($top - 2) . ' − ' . $term($top - 3) . ' + … + 2 × 2 − 1 × 1?',
                'answer' => intdiv($top * ($top + 1), 2),
                'given' => ['kind' => $kind, 'top' => $top],
            ];
        }
        $step = self::r(1, 6);
        $pairs = self::r(6, 30);
        $count = 2 * $pairs + ($kind === 'odd' ? 1 : 0);
        $last = self::r(1, 9);
        $first = $last + ($count - 1) * $step;
        if ($first > 200) {
            return null;
        }
        $shown = "$first − " . ($first - $step) . ' + ' . ($first - 2 * $step) . ' − ' . ($first - 3 * $step) . ' + … '
            . ($kind === 'odd' ? '− ' . ($last + $step) . " + $last" : '+ ' . ($last + $step) . " − $last");
        return [
            'prompt' => "In this expression the numbers go down by $step each time, and the signs alternate between − and +. What is the value of $shown?",
            'answer' => $pairs * $step + ($kind === 'odd' ? $last : 0),
            'given' => ['kind' => $kind, 'first' => $first, 'step' => $step, 'last' => $last],
        ];
    }

    public static function t_profit_and_discount(): ?array {
        $item = self::pick(['bicycle', 'jacket', 'guitar', 'lamp', 'tent', 'pair of skates', 'backpack', 'telescope']);
        $up = self::pick([20, 25, 40, 50, 60, 80, 100, 150]);
        $off = self::pick([10, 20, 25, 30, 40, 50]);
        switch (self::pick(['dollars', 'dollars', 'two', 'percent', 'most'])) {
            case 'dollars':
                $cost = 10 * self::r(2, 40);
                $sold = $cost * (100 + $up) * (100 - $off);
                if ($sold % 10000 !== 0 || intdiv($sold, 10000) <= $cost) {
                    return null;
                }
                return [
                    'prompt' => "A shop buys a $item for \$$cost. It marks the price up by $up% of what it paid, and later, in a sale, sells the $item at $off% off the marked price. How many dollars of profit does the shop make on the $item?",
                    'answer' => intdiv($sold, 10000) - $cost,
                    'given' => ['kind' => 'dollars', 'cost' => $cost, 'up' => $up, 'off' => $off],
                ];
            case 'two':
                $second = self::pick([10, 20, 25, 30, 40, 50, 60, 75]);
                if (($off * $second) % 100 !== 0) {
                    return null;
                }
                return [
                    'prompt' => "The price of a $item is cut by $off%. A week later the new price is cut by $second% of the new price. The two cuts together are the same as one single cut of what percent of the first price?",
                    'answer' => $off + $second - intdiv($off * $second, 100),
                    'given' => ['kind' => 'two', 'off' => $off, 'second' => $second],
                ];
            case 'percent':
                $sold = (100 + $up) * (100 - $off);
                if ($sold % 100 !== 0 || $sold <= 10000) {
                    return null;
                }
                return [
                    'prompt' => "A shop marks the price of a $item up by $up% of what the shop paid for it. Later, in a sale, the shop sells the $item at $off% off the marked price. The shop's profit is what percent of what it paid?",
                    'answer' => intdiv($sold, 100) - 100,
                    'given' => ['kind' => 'percent', 'up' => $up, 'off' => $off],
                ];
            default:
                $cost = 10 * self::r(2, 40);
                return [
                    'prompt' => "A shop buys a $item for \$$cost and marks the price up by $up% of what it paid. In a sale the shop takes a whole number of percent off the marked price. What is the largest whole number of percent it can take off without selling the $item for less than the \$$cost it paid?",
                    'answer' => intdiv(100 * $up, 100 + $up),
                    'given' => ['kind' => 'most', 'cost' => $cost, 'up' => $up],
                ];
        }
    }

    /** The growing figures: name => [what they are made of, the words, whether the rule is a straight line]. */
    public const FIGURES = [
        'squares' => ['toothpicks', 'Figure 1 is a square made of 4 toothpicks. Each figure after it adds one more square to the end of the row, sharing a side with the square before, so Figure 2 uses 7 toothpicks and Figure 3 uses 10.', true],
        'triangles' => ['toothpicks', 'Figure 1 is a triangle made of 3 toothpicks. Each figure after it adds one more triangle to the end of the row, sharing a side with the triangle before, so Figure 2 uses 5 toothpicks and Figure 3 uses 7.', true],
        'hexagons' => ['toothpicks', 'Figure 1 is a hexagon made of 6 toothpicks. Each figure after it adds one more hexagon to the end of the row, sharing a side with the hexagon before, so Figure 2 uses 11 toothpicks and Figure 3 uses 16.', true],
        'dots' => ['dots', 'Figure 1 is a single dot. Figure 2 is a triangle of dots with rows of 1 and 2 dots, so it has 3 dots. Figure 3 has rows of 1, 2 and 3 dots, so it has 6 dots. Each figure after it has one more row, one dot longer than the last.', false],
        'bigtriangle' => ['toothpicks', 'Figure 1 is a triangle made of 3 toothpicks. Figure 2 adds a row of 2 more such triangles under it (6 more toothpicks), making a bigger triangle from 9 toothpicks. Figure 3 adds a row of 3 more triangles under that (9 more toothpicks), and uses 18 toothpicks. Each figure after it adds one more row, with one more triangle than the row before.', false],
        'grid' => ['toothpicks', 'Figure 1 is a square made of 4 toothpicks. Figure 2 is a 2 by 2 grid of such squares, made of 12 toothpicks. Figure 3 is a 3 by 3 grid of squares, made of 24 toothpicks. Each figure after it is a square grid one square wider and one square taller.', false],
    ];

    /** How many toothpicks or dots Figure n of a pattern has. */
    private static function figureSize(string $pattern, int $n): int {
        return match ($pattern) {
            'squares' => 3 * $n + 1,
            'triangles' => 2 * $n + 1,
            'hexagons' => 5 * $n + 1,
            'dots' => intdiv($n * ($n + 1), 2),
            'bigtriangle' => 3 * intdiv($n * ($n + 1), 2),
            default => 2 * $n * ($n + 1),
        };
    }

    public static function t_figure_patterns(): ?array {
        $pattern = self::pick(array_keys(self::FIGURES));
        [$made, $words, $line] = self::FIGURES[$pattern];
        $ask = self::pick($line ? ['first', 'total', 'total'] : ['first', 'first', 'size']);
        if ($ask === 'size') {
            $n = self::r(8, 20);
            return [
                'prompt' => "$words How many $made are in Figure $n?",
                'answer' => self::figureSize($pattern, $n),
                'given' => ['pattern' => $pattern, 'ask' => $ask, 'n' => $n],
            ];
        }
        if ($ask === 'total') {
            $n = self::r(8, 20);
            // An arithmetic sequence: half of (first + last) × how many.
            return [
                'prompt' => "$words How many $made are needed to make all of Figures 1 to $n, each one separately?",
                'answer' => intdiv((self::figureSize($pattern, 1) + self::figureSize($pattern, $n)) * $n, 2),
                'given' => ['pattern' => $pattern, 'ask' => $ask, 'n' => $n],
            ];
        }
        $n = $line ? self::r(12, 40) : self::r(8, 25);
        $more = self::r(self::figureSize($pattern, $n - 1), self::figureSize($pattern, $n) - 1);
        if (intdiv($more, 10) * 10 >= self::figureSize($pattern, $n - 1)) {
            $more = intdiv($more, 10) * 10;             // a round number when one fits
        }
        return [
            'prompt' => "$words What is the number of the first figure that has more than " . self::n($more) . " $made?",
            'answer' => $n,
            'given' => ['pattern' => $pattern, 'ask' => $ask, 'n' => $more],
        ];
    }

    // ───────────────────────── Level 20 ─────────────────────────

    public static function t_prime_puzzles(): ?array {
        switch (self::r(1, 6)) {
            case 1:
                [$small, $large] = self::pick([[13, 31], [17, 71], [37, 73], [79, 97]]);
                $larger = self::r(0, 1) === 1;
                $sum = intdiv($small, 10) + $small % 10;
                return [
                    'prompt' => "A two-digit prime number has digits that add up to $sum. When its two digits are swapped, the result is a different prime number, and it is " . ($larger ? 'smaller' : 'larger') . ' than the first one. What is the first prime number?',
                    'answer' => $larger ? $large : $small,
                    'given' => ['kind' => 'swap', 'sum' => $sum, 'larger' => $larger],
                ];
            case 2:
            case 3:
                [$p, $q] = [self::r(3, 60), self::r(5, 70)];
                if ($p >= $q || !self::isPrime($p) || !self::isPrime($q)) {
                    return null;
                }
                // An even sum of three primes: one of them is 2, the only even prime.
                $sum = 2 + $p + $q;
                $gap = $q - $p;
                $ask = self::pick(['largest', 'product']);
                return [
                    'prompt' => "The sum of three different prime numbers is $sum. The largest of the three is $gap more than the middle one. "
                        . ($ask === 'largest' ? 'What is the largest of the three primes?' : 'What is the product of the two smaller primes?'),
                    'answer' => $ask === 'largest' ? $q : 2 * $p,
                    'given' => ['kind' => 'three', 'sum' => $sum, 'gap' => $gap, 'ask' => $ask],
                ];
            case 4:
            case 5:
                // Two primes whose sum is a prime: one is 2, so the other two are primes 2 apart.
                $q = self::pick([11, 17, 29, 41, 59, 71]);
                [$low, $high] = [$q + 2 - self::r(2, 5), $q + 2 + self::r(3, 5)];
                for ($r = $low + 1, $fit = 0; $r < $high; $r++) {
                    $fit += self::isPrime($r) && self::isPrime($r - 2) ? 1 : 0;
                }
                if ($fit !== 1) {
                    return null;
                }
                return [
                    'prompt' => "Two prime numbers add up to a third prime number. The third prime number is greater than $low and less than $high. What is the product of the first two prime numbers?",
                    'answer' => 2 * $q,
                    'given' => ['kind' => 'third', 'low' => $low, 'high' => $high],
                ];
            default:
                $q = self::r(11, 97);
                if (!self::isPrime($q)) {
                    return null;
                }
                // Two primes with an odd sum: one of them is 2.
                $sum = 2 + $q;
                return [
                    'prompt' => "Two prime numbers have a sum of $sum. What is the product of the two prime numbers?",
                    'answer' => 2 * $q,
                    'given' => ['kind' => 'two', 'sum' => $sum, 'ask' => 'product'],
                ];
        }
    }

    public static function t_couples_handshakes(): ?array {
        switch (self::pick(['couples', 'teams', 'family', 'howmany'])) {
            case 'couples':
                $couples = self::r(4, 15);
                return [
                    'prompt' => "At a party there are $couples married couples and nobody else. Every person shakes hands once with every other person, except with their own husband or wife. How many handshakes are there?",
                    'answer' => 2 * $couples * ($couples - 1),
                    'given' => ['kind' => 'couples', 'groups' => $couples, 'size' => 2],
                ];
            case 'teams':
                [$teams, $size] = [self::r(3, 6), self::r(3, 6)];
                $people = $teams * $size;
                return [
                    'prompt' => "At a tournament there are $teams teams of $size players each. Every player shakes hands once with every player of every other team, but not with players of their own team. How many handshakes are there?",
                    'answer' => intdiv($people * ($people - 1), 2) - $teams * intdiv($size * ($size - 1), 2),
                    'given' => ['kind' => 'teams', 'groups' => $teams, 'size' => $size],
                ];
            case 'family':
                [$people, $family] = [self::r(10, 24), self::r(3, 8)];
                if ($family > $people - 4) {
                    return null;
                }
                return [
                    'prompt' => "There are $people people at a party, and $family of them are from one family. Every person shakes hands once with every other person, except that the $family people of the family do not shake hands with each other. How many handshakes are there?",
                    'answer' => intdiv($people * ($people - 1), 2) - intdiv($family * ($family - 1), 2),
                    'given' => ['kind' => 'family', 'groups' => $people, 'size' => $family],
                ];
            default:
                $couples = self::r(4, 13);
                $shakes = 2 * $couples * ($couples - 1);
                return [
                    'prompt' => "Only married couples are at a party. Every person shakes hands once with every other person, except with their own husband or wife. There are $shakes handshakes in all. How many couples are at the party?",
                    'answer' => $couples,
                    'given' => ['kind' => 'howmany', 'groups' => $shakes, 'size' => 2],
                ];
        }
    }

    public static function t_candles_and_tanks(): ?array {
        $times = self::r(2, 4);
        $word = [2 => 'twice', 3 => 'three times', 4 => 'four times'][$times];
        switch (self::pick(['candles', 'candles', 'tanks', 'savings'])) {
            case 'candles':
                [$slow, $fast] = [self::r(3, 8), self::r(2, 7)];
                if ($fast >= $slow) {
                    return null;
                }
                // After t hours they are 1 − t/slow and 1 − t/fast of their height: t = (times − 1) × slow × fast ÷ (times × slow − fast).
                $top = ($times - 1) * $slow * $fast * 60;
                $bottom = $times * $slow - $fast;
                if ($top % $bottom !== 0) {
                    return null;
                }
                return [
                    'prompt' => "Two candles are the same height. The thin candle burns down completely in $fast hours, and the thick candle burns down completely in $slow hours, each at a steady rate. They are lit at the same moment. After how many minutes is the thick candle exactly $word as tall as the thin candle?",
                    'answer' => intdiv($top, $bottom),
                    'given' => ['kind' => 'candles', 'times' => $times, 'slow' => $slow, 'fast' => $fast],
                ];
            case 'tanks':
                $minutes = self::r(8, 60);
                [$rateA, $rateB] = [self::r(2, 12), self::r(1, 6)];
                $endB = 5 * self::r(4, 40);
                $startA = $times * $endB + $rateA * $minutes;
                $startB = $endB + $rateB * $minutes;
                if ($rateA === $times * $rateB || $startA <= $startB || $startA > 2000) {
                    return null;
                }
                return [
                    'prompt' => 'Tank A holds ' . self::n($startA) . ' liters of water and Tank B holds ' . self::n($startB) . " liters. At the same moment both start to drain: Tank A loses " . self::count($rateA, 'liter') . ' every minute and Tank B loses ' . self::count($rateB, 'liter') . " every minute. After how many minutes does Tank A hold exactly $word as much water as Tank B?",
                    'answer' => $minutes,
                    'given' => ['kind' => 'tanks', 'times' => $times, 'a' => $startA, 'b' => $startB, 'rateA' => $rateA, 'rateB' => $rateB],
                ];
            default:
                $weeks = self::r(6, 40);
                [$rateA, $rateB] = [self::r(2, 15), self::r(1, 6)];
                $startB = self::r(5, 60);
                $startA = $times * ($startB + $rateB * $weeks) - $rateA * $weeks;
                if ($rateA === $times * $rateB || $startA < 5 || $startA > 600 || $startA === $startB) {
                    return null;
                }
                [$a, $b] = self::names(2);
                return [
                    'prompt' => "$a has \$$startA and saves \$$rateA more every week. $b has \$$startB and saves \$$rateB more every week. Neither spends anything. After how many weeks does $a have exactly $word as much money as $b?",
                    'answer' => $weeks,
                    'given' => ['kind' => 'savings', 'times' => $times, 'a' => $startA, 'b' => $startB, 'rateA' => $rateA, 'rateB' => $rateB],
                ];
        }
    }

    public static function t_overlapping_squares(): ?array {
        [$small, $large] = [self::r(2, 12), self::r(3, 20)];
        if ($small >= $large) {
            return null;
        }
        // The overlap is 1/p of the small square and 1/q of the large one.
        $p = self::pick([2, 3, 4, 5, 6, 8, 9, 10, 12, 16]);
        if (($small * $small) % $p !== 0) {
            return null;
        }
        $overlap = intdiv($small * $small, $p);
        if (($large * $large) % $overlap !== 0) {
            return null;
        }
        $q = intdiv($large * $large, $overlap);
        if ($q > 50) {
            return null;
        }
        $covered = $small * $small + $large * $large - $overlap;
        $start = "Two paper squares of different sizes lie flat on a table and partly overlap. The part where they overlap is 1/$p of the small square and 1/$q of the large square.";
        $given = ['p' => $p, 'q' => $q];
        switch (self::r(1, 4)) {
            case 1:
                return [
                    'prompt' => "$start The small square has sides of $small cm. How many square centimeters of the table do the two squares cover altogether?",
                    'answer' => $covered,
                    'given' => $given + ['ask' => 'covered', 'small' => $small],
                ];
            case 2:
                return [
                    'prompt' => "$start The large square has sides of $large cm. How many square centimeters of the table do the two squares cover altogether?",
                    'answer' => $covered,
                    'given' => $given + ['ask' => 'covered', 'large' => $large],
                ];
            case 3:
                return [
                    'prompt' => "$start The small square has sides of $small cm. How many square centimeters of the table are covered by exactly one layer of paper?",
                    'answer' => $covered - $overlap,
                    'given' => $given + ['ask' => 'single', 'small' => $small],
                ];
            default:
                return [
                    'prompt' => "$start Altogether the two squares cover " . self::n($covered) . ' square centimeters of the table. What is the area of the large square, in square centimeters?',
                    'answer' => $large * $large,
                    'given' => $given + ['ask' => 'large', 'covered' => $covered],
                ];
        }
    }

    public static function t_full_cryptarithm(): ?array {
        [$puzzle, $words] = self::pick(self::CRYPTARITHMS);
        $word = self::pick($words);
        return [
            'prompt' => "$puzzle\nEach letter stands for a digit. The same letter is always the same digit, different letters are different digits, and no number starts with 0.\nWhat number is $word?",
            'answer' => self::CRYPTARITHM_VALUES[$puzzle][$word],
            'given' => ['puzzle' => $puzzle, 'word' => $word],
        ];
    }

    public static function t_consecutive_and_factors(): ?array {
        switch (self::pick(['divide', 'divide', 'smallest', 'smallest', 'count'])) {
            case 'divide':
                $n = self::r(10, 40);
                $by = self::pick([2, 3, 4, 6, 9]);
                // How many 2s and 3s the product has: the multiples of p, of p × p, and so on.
                $powers = [];
                foreach ([2, 3] as $prime) {
                    $powers[$prime] = 0;
                    for ($power = $prime; $power <= $n; $power *= $prime) {
                        $powers[$prime] += intdiv($n, $power);
                    }
                }
                $answer = match ($by) {
                    2 => $powers[2],
                    3 => $powers[3],
                    4 => intdiv($powers[2], 2),
                    6 => min($powers[2], $powers[3]),
                    default => intdiv($powers[3], 2),
                };
                return [
                    'prompt' => "The product 1 × 2 × 3 × … × $n of all the whole numbers from 1 to $n is divided by $by, and the result is divided by $by again, and so on, for as long as the result is still a whole number. How many times can it be divided by $by?",
                    'answer' => $answer,
                    'given' => ['kind' => 'divide', 'n' => $n, 'by' => $by],
                ];
            case 'smallest':
                $multiple = self::r(6, 99);
                for ($n = 1; intdiv($n * ($n + 1), 2) % $multiple !== 0; $n++);
                if ($n < 5 || $n > 35 || $n >= $multiple - 1) {
                    return null;
                }
                return [
                    'prompt' => "What is the smallest whole number n, greater than 0, for which the sum 1 + 2 + 3 + … + n is a multiple of $multiple?",
                    'answer' => $n,
                    'given' => ['kind' => 'smallest', 'multiple' => $multiple],
                ];
            default:
                $first = self::r(20, 100);
                $what = self::pick(['even', 'odd', 3, 5]);
                // The pattern repeats every 4 (even or odd), 3 or 5 triangular numbers, two of each cycle being multiples.
                [$cycle, $extraAt] = $what === 3 ? [3, 2] : ($what === 5 ? [5, 4] : [4, 3]);
                $count = 2 * intdiv($first, $cycle) + ($first % $cycle >= $extraAt ? 1 : 0);
                if ($what === 'odd') {
                    $count = $first - $count;
                }
                $are = is_int($what) ? "multiples of $what" : "$what numbers";
                return [
                    'prompt' => "The triangular numbers are 1, 3, 6, 10, 15, and so on: the 1st is 1, the 2nd is 1 + 2, the 3rd is 1 + 2 + 3, and each one after adds the next whole number. How many of the first $first triangular numbers are $are?",
                    'answer' => $count,
                    'given' => ['kind' => 'count', 'first' => $first, 'what' => (string)$what],
                ];
        }
    }
}
