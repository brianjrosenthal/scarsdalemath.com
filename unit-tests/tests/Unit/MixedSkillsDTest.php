<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * The multi-skill problems of levels 13 to 16 (MixedSkillsD): every answer is
 * worked out again another way, by trying every candidate, listing, or
 * playing the story out step by step.
 */
final class MixedSkillsDTest extends TestCase
{
    use MixedSkillsChecks;

    private const MONTHS = ['January' => 31, 'February' => 28, 'March' => 31, 'April' => 30, 'May' => 31, 'June' => 30, 'July' => 31, 'August' => 31, 'September' => 30, 'October' => 31, 'November' => 30, 'December' => 31];
    private const WEEKDAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    /** The zeros at the end of 1 × 2 × … × n, from the whole product written out digit by digit. */
    private function zerosOfFactorial(int $n): int
    {
        $digits = [1];                                  // the ones digit first
        for ($i = 2; $i <= $n; $i++) {
            $carry = 0;
            foreach ($digits as $at => $digit) {
                $carry += $digit * $i;
                $digits[$at] = $carry % 10;
                $carry = intdiv($carry, 10);
            }
            for (; $carry > 0; $carry = intdiv($carry, 10)) {
                $digits[] = $carry % 10;
            }
        }
        for ($zeros = 0; $digits[$zeros] === 0; $zeros++);
        return $zeros;
    }

    /** The number of factors of $n, by trying every one. */
    private function factorsOf(int $n): int
    {
        $count = 0;
        for ($d = 1; $d <= $n; $d++) {
            $count += (int)($n % $d === 0);
        }
        return $count;
    }

    /** Is the number written $digits divisible by $by, by the rule for $by? */
    private function ruleSays(string $digits, int $by): bool
    {
        $sum = array_sum(str_split($digits));
        switch ($by) {
            case 2:
                return in_array(substr($digits, -1), ['0', '2', '4', '6', '8'], true);
            case 3:
                return $sum % 3 === 0;
            case 4:
                return (int)substr($digits, -2) % 4 === 0;
            case 5:
                return in_array(substr($digits, -1), ['0', '5'], true);
            case 8:
                return (int)substr($digits, -3) % 8 === 0;
            case 9:
                return $sum % 9 === 0;
        }
        $this->fail("no rule for $by");
    }

    /** The ways to make $amount from the coins, each used at least $least times. */
    private function ways(int $amount, array $coins, int $least): int
    {
        if ($coins === []) {
            return (int)($amount === 0);
        }
        $coin = array_pop($coins);
        $ways = 0;
        for ($k = $least; $coin * $k <= $amount; $k++) {
            $ways += $this->ways($amount - $coin * $k, $coins, $least);
        }
        return $ways;
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('MixedSkillsD', [
            'heads_and_legs' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/\b' . $g['n'] . '\b.*\b' . $g['total'] . '\b/', $p['prompt']);
                $found = [];
                for ($more = 0; $more <= $g['n']; $more++) {
                    if ($g['lo'] * ($g['n'] - $more) + $g['hi'] * $more === $g['total']) {
                        $found[] = $g['ask'] === 'hi' ? $more : $g['n'] - $more;
                    }
                }
                $this->assertCount(1, $found);
                return $found[0];
            },
            'page_digits' => function (array $p, array $g): int {
                if ($g['ask'] === 'digits') {
                    $this->assertStringContainsString('up to ' . $g['pages'] . '.', $p['prompt']);
                    return strlen(implode('', range(1, $g['pages'])));
                }
                $this->assertStringContainsString(number_format($g['digits']) . ' digits', $p['prompt']);
                for ($page = 0, $used = 0; $used < $g['digits']; $page++, $used += strlen((string)$page));
                $this->assertSame($g['digits'], $used);
                return $page;
            },
            'repeating_decimal_digit' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/^When (\d+)\/(\d+) is written as a decimal, the digits after the decimal point are ([\d, ]+), and then these (\w+) digits repeat/u', $p['prompt'], $m));
                $this->assertSame([$g['num'], $g['den']], [(int)$m[1], (int)$m[2]]);
                $m[5] = str_replace(', ', '', $m[3]);
                // long division, one digit at a time
                $digits = [];
                for ($i = 0, $rem = $g['num']; $i < 400; $i++) {
                    $digits[] = intdiv($rem * 10, $g['den']);
                    $rem = $rem * 10 % $g['den'];
                }
                $all = implode('', $digits);
                $this->assertSame(['two' => 2, 'three' => 3, 'four' => 4, 'five' => 5, 'six' => 6][$m[4]], strlen($m[5]));
                $this->assertSame(substr($all, 0, 390), substr(str_repeat($m[5], 400), 0, 390), 'the block repeats');
                for ($shorter = 1; $shorter < strlen($m[5]); $shorter++) {
                    $this->assertNotSame(substr($all, 0, 60), substr(str_repeat(substr($m[5], 0, $shorter), 60), 0, 60), 'the block is the shortest');
                }
                if ($g['ask'] === 'sum') {
                    $this->assertStringContainsString('first ' . $g['n'] . ' digits', $p['prompt']);
                    return array_sum(array_slice($digits, 0, $g['n']));
                }
                $this->assertSame(1, preg_match('/the (\d+)(st|nd|rd|th) digit/', $p['prompt'], $m));
                $this->assertSame($g['n'], (int)$m[1]);
                return $digits[$g['n'] - 1];
            },
            'unit_fractions' => function (array $p, array $g): int {
                [$a, $b] = [$g['a'], $g['b']];
                $found = [];
                if ($g['minus']) {
                    $this->assertStringStartsWith("1/$a − 1/$b = 1/□\n", $p['prompt']);
                    for ($n = 1; $n <= 5000; $n++) {
                        if ($n * $b - $n * $a === $a * $b) {         // 1/a − 1/b = 1/n, times a·b·n
                            $found[] = $n;
                        }
                    }
                } else {
                    $c = $g['c'];
                    $this->assertMatchesRegularExpression('/(^|\+ )1\/' . $a . '( \+| =)/', $p['prompt']);
                    $this->assertMatchesRegularExpression('/(^|\+ )1\/' . $b . '( \+| =)/', $p['prompt']);
                    $this->assertStringContainsString('= ' . ($c === 1 ? "1\n" : "1/$c\n"), $p['prompt']);
                    for ($n = 1; $n <= 5000; $n++) {
                        if ($c * ($b * $n + $a * $n + $a * $b) === $a * $b * $n) {     // times a·b·c·n
                            $found[] = $n;
                        }
                    }
                }
                $this->assertCount(1, $found);
                return $found[0];
            },
            'upstream_downstream' => function (array $p, array $g): int {
                $d = $g['distance'];
                $this->assertMatchesRegularExpression('/\b' . $d . ' (miles|kilometers)/', $p['prompt']);
                if ($g['ask'] === 'current' || $g['ask'] === 'boat') {
                    $this->assertMatchesRegularExpression('/takes ' . $g['hoursDown'] . ' hours? to go .* and ' . $g['hoursUp'] . ' hours? to come back/', $p['prompt']);
                    $found = [];
                    for ($boat = 1; $boat <= 100; $boat++) {
                        for ($current = 0; $current < $boat; $current++) {
                            if (($boat + $current) * $g['hoursDown'] === $d && ($boat - $current) * $g['hoursUp'] === $d) {
                                $found[] = $g['ask'] === 'boat' ? $boat : $current;
                            }
                        }
                    }
                    $this->assertCount(1, $found);
                    return $found[0];
                }
                $this->assertMatchesRegularExpression('/flows at ' . $g['current'] . ' (miles?|kilometers?) per hour/', $p['prompt']);
                if ($g['ask'] === 'round') {
                    $this->assertMatchesRegularExpression('/goes ' . $g['boat'] . ' (miles|kilometers) per hour/', $p['prompt']);
                    $boat = $g['boat'];
                } else {
                    $this->assertMatchesRegularExpression('/in ' . $g['hoursDown'] . ' hours?\./', $p['prompt']);
                    for ($boat = 1; ($boat + $g['current']) * $g['hoursDown'] !== $d; $boat++) {
                        $this->assertLessThan(200, $boat);
                    }
                }
                // travel hour by hour
                for ($down = 0, $at = 0; $at < $d; $down++, $at += $boat + $g['current']);
                $this->assertSame($d, $at);
                for ($up = 0; $at > 0; $up++, $at -= $boat - $g['current']);
                $this->assertSame(0, $at);
                return $g['ask'] === 'round' ? $down + $up : $up;
            },
            'weighted_scores' => function (array $p, array $g): int {
                if ($g['ask'] === 'three') {
                    foreach ($g['sizes'] as $i => $size) {
                        $this->assertMatchesRegularExpression('/\b' . $g['right'][$i] . ' of (the )?' . $size . ' /', $p['prompt']);
                        $this->assertLessThanOrEqual($size, $g['right'][$i]);
                    }
                    [$right, $asked] = [array_sum($g['right']), array_sum($g['sizes'])];
                    $want = null;
                } else {
                    $this->assertStringContainsString("scored {$g['p1']}% on a test of {$g['q1']} questions", $p['prompt']);
                    $this->assertSame(0, $g['p1'] * $g['q1'] % 100, 'a whole number of questions right');
                    $asked = $g['q1'] + $g['q2'];
                    if ($g['ask'] === 'overall') {
                        $this->assertStringContainsString("{$g['p2']}% on a test of {$g['q2']} questions", $p['prompt']);
                        $this->assertSame(0, $g['p2'] * $g['q2'] % 100);
                        $right = intdiv($g['p1'] * $g['q1'], 100) + intdiv($g['p2'] * $g['q2'], 100);
                        $want = null;
                    } else {
                        $this->assertStringContainsString("has {$g['q2']} questions", $p['prompt']);
                        $this->assertStringContainsString("exactly {$g['overall']}% of all", $p['prompt']);
                        $want = $g['overall'];
                    }
                }
                if ($want === null) {
                    for ($percent = 0; $percent * $asked !== 100 * $right; $percent++) {
                        $this->assertLessThan(100, $percent);
                    }
                    return $percent;
                }
                // every number right on the second test, until the two tests together come to the percent wanted
                $first = intdiv($g['p1'] * $g['q1'], 100);
                for ($second = 0; 100 * ($first + $second) !== $want * $asked; $second++) {
                    $this->assertLessThan($g['q2'], $second);
                }
                $this->assertSame(0, 100 * $second % $g['q2']);
                return intdiv(100 * $second, $g['q2']);
            },
            'squares_in_a_grid' => function (array $p, array $g): int {
                [$m, $n] = [$g['m'], $g['n']];
                $this->assertStringContainsString($m === $n ? "A square $m cm on a side" : "A rectangle $m cm by $n cm", $p['prompt']);
                $this->assertStringContainsString('into ' . $m * $n . ' small squares', $p['prompt']);
                $count = 0;
                for ($row = 0; $row < $m; $row++) {
                    for ($col = 0; $col < $n; $col++) {
                        for ($side = 1; $row + $side <= $m && $col + $side <= $n; $side++) {
                            if ($g['ask'] === 'all' || ($g['ask'] === 'big' && $side * $side > 1)) {
                                $count++;
                            } elseif ($g['ask'] === 'area') {
                                $this->assertStringContainsString('exactly ' . $g['side'] ** 2 . ' square', $p['prompt']);
                                $count += (int)($side === $g['side']);
                            }
                        }
                    }
                }
                $this->assertStringContainsString(['all' => 'every size', 'big' => 'more than 1 square', 'area' => 'exactly'][$g['ask']], $p['prompt']);
                return $count;
            },
            'trailing_zeros' => function (array $p, array $g): int {
                if ($g['ask'] === 'product') {
                    $this->assertStringContainsString('product ' . implode(' × ', $g['numbers']) . ' is', $p['prompt']);
                    $product = (string)array_product($g['numbers']);
                    return strlen($product) - strlen(rtrim($product, '0'));
                }
                if ($g['ask'] === 'factorial') {
                    $this->assertStringContainsString('… × ' . $g['n'] . ' of', $p['prompt']);
                    return $this->zerosOfFactorial($g['n']);
                }
                $this->assertStringContainsString('exactly ' . $g['zeros'] . ' zeros', $p['prompt']);
                for ($n = 1; $this->zerosOfFactorial($n) !== $g['zeros']; $n++) {
                    $this->assertLessThan(100, $n);
                }
                return $n;
            },
            'sum_of_multiples' => function (array $p, array $g): int {
                if ($g['from'] === 10 && $g['to'] === 99) {
                    $this->assertStringContainsString('two-digit', $p['prompt']);
                } else {
                    $this->assertStringContainsString("from {$g['from']} to {$g['to']}?", $p['prompt']);
                }
                $this->assertStringContainsString($g['rem'] === 0 ? "multiples of {$g['k']}" : "remainder of {$g['rem']} when they are divided by {$g['k']}?", $p['prompt']);
                $sum = 0;
                for ($i = $g['from']; $i <= $g['to']; $i++) {
                    $sum += $i % $g['k'] === $g['rem'] ? $i : 0;
                }
                return $sum;
            },
            'ages_in_ratio' => function (array $p, array $g): int {
                [$now, $then, $shift] = [$g['now'], $g['then'], $g['shift']];
                $this->assertStringContainsString("is now {$now[0]} : {$now[1]}.", $p['prompt']);
                $this->assertStringContainsString($shift > 0 ? "it will be {$then[0]} : {$then[1]}." : "ago it was {$then[0]} : {$then[1]}.", $p['prompt']);
                $this->assertMatchesRegularExpression('/\b' . abs($shift) . ' years? (it will|ago)/i', $p['prompt']);
                $found = [];
                for ($young = 1; $young <= 120; $young++) {
                    for ($old = $young + 1; $old <= 130; $old++) {
                        if ($young + $shift > 0 && $young * $now[1] === $old * $now[0] && ($young + $shift) * $then[1] === ($old + $shift) * $then[0]) {
                            $found[] = $g['ask'] === 'old' ? $old : $young;
                        }
                    }
                }
                $this->assertCount(1, $found);
                return $found[0];
            },
            'painted_cube' => function (array $p, array $g): int {
                [$a, $b, $c] = $g['dims'];
                $this->assertStringContainsString($a === $c ? "cube $a cm on each edge" : "block $a cm by $b cm by $c cm", $p['prompt']);
                $byFaces = [0, 0, 0, 0];
                for ($x = 1; $x <= $a; $x++) {
                    for ($y = 1; $y <= $b; $y++) {
                        for ($z = 1; $z <= $c; $z++) {
                            $byFaces[(int)($x === 1) + (int)($x === $a) + (int)($y === 1) + (int)($y === $b) + (int)($z === 1) + (int)($z === $c)]++;
                        }
                    }
                }
                $this->assertStringContainsString(['some' => 'at least one face', 0 => 'no paint', 1 => 'exactly one face', 2 => 'exactly two faces'][$g['ask']], $p['prompt']);
                return $g['ask'] === 'some' ? $byFaces[1] + $byFaces[2] + $byFaces[3] : $byFaces[$g['ask']];
            },
            'tap_and_drain' => function (array $p, array $g): int {
                $this->assertStringContainsString("in {$g['fill']} minutes. ", $p['prompt']);
                $this->assertStringContainsString("in {$g['other']} minutes. ", $p['prompt']);
                $this->assertMatchesRegularExpression('/After ' . $g['alone'] . ' minutes? /', $p['prompt']);
                $this->assertSame($g['drain'], str_contains($p['prompt'], 'drain'));
                $this->assertSame($g['ask'] === 'total', str_contains($p['prompt'], 'was turned on is'));
                // a tank of fill × other liters, minute by minute
                $full = $g['fill'] * $g['other'];
                for ($minute = 0, $level = 0; $level < $full; $minute++) {
                    $level += $g['other'];                                          // the first tap
                    if ($minute >= $g['alone']) {
                        $level += $g['drain'] ? -$g['fill'] : $g['fill'];           // the drain, or the second tap
                    }
                    $this->assertLessThan(1000, $minute);
                }
                $this->assertSame($full, $level, 'full at the end of a whole minute');
                $this->assertGreaterThan($g['alone'], $minute);
                return $g['ask'] === 'total' ? $minute : $minute - $g['alone'];
            },
            'contains_a_digit' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/from 1 to ([\d,]+) /', $p['prompt'], $m));
                $this->assertSame($g['top'], (int)str_replace(',', '', $m[1]));
                $this->assertStringContainsString("the digit {$g['digit']} ", $p['prompt']);
                [$with, $written] = [0, 0];
                for ($i = 1; $i <= $g['top']; $i++) {
                    $times = 0;
                    for ($rest = $i; $rest > 0; $rest = intdiv($rest, 10)) {
                        $times += (int)($rest % 10 === $g['digit']);
                    }
                    $written += $times;
                    $with += (int)($times > 0);
                }
                $this->assertStringContainsString(['written' => 'How many times', 'without' => 'without using', 'with' => 'at least once'][$g['ask']], $p['prompt']);
                return ['written' => $written, 'without' => $g['top'] - $with, 'with' => $with][$g['ask']];
            },
            'consecutive_addends' => function (array $p, array $g): int {
                $n = $g['n'];
                [$ways, $longest] = [0, 0];
                for ($start = 1; $start < $n; $start++) {
                    for ($length = 1, $sum = $start; $sum < $n; $length++, $sum += $start + $length - 1);
                    if ($sum === $n && $length >= 2) {
                        $ways++;
                        $longest = max($longest, $length);
                    }
                }
                if ($g['ask'] === 'ways') {
                    $this->assertStringContainsString("In how many ways can $n be written", $p['prompt']);
                    return $ways;
                }
                $this->assertStringContainsString("can have a sum of $n?", $p['prompt']);
                return $longest;
            },
            'remainder_of_a_big_sum' => function (array $p, array $g): int {
                $this->assertStringContainsString("divided by {$g['m']}?", $p['prompt']);
                if ($g['ask'] === 'product') {
                    $this->assertStringContainsString('when ' . implode(' × ', $g['factors']) . " + {$g['add']} is", $p['prompt']);
                    return (array_product($g['factors']) + $g['add']) % $g['m'];
                }
                if ($g['ask'] === 'sum') {
                    $this->assertStringContainsString("… + {$g['n']} is", $p['prompt']);
                    return array_sum(range(1, $g['n'])) % $g['m'];
                }
                $this->assertMatchesRegularExpression('/… × ' . $g['base'] . ', with ' . $g['n'] . ' \w+ in all/u', $p['prompt']);
                for ($i = 0, $rem = 1; $i < $g['n']; $i++) {
                    $rem = $rem * $g['base'] % $g['m'];
                }
                return $rem;
            },
            'path_around' => function (array $p, array $g): int {
                $this->assertStringContainsString("{$g['long']} meters long and {$g['short']} meters wide", $p['prompt']);
                $this->assertMatchesRegularExpression('/ ' . $g['width'] . ' meters? wide goes/', $p['prompt']);
                $this->assertStringContainsString('$' . number_format($g['price'] / 100, 2) . ' ', $p['prompt']);
                $this->assertSame($g['tiles'], str_contains($p['prompt'], 'tiles 50 cm on a side'));
                // half-meter squares, one at a time
                [$w, $long, $short] = [2 * $g['width'], 2 * $g['long'], 2 * $g['short']];
                $cells = 0;
                for ($x = 0; $x < $long + 2 * $w; $x++) {
                    for ($y = 0; $y < $short + 2 * $w; $y++) {
                        $cells += (int)!($x >= $w && $x < $w + $long && $y >= $w && $y < $w + $short);
                    }
                }
                $cents = $g['tiles'] ? $cells * $g['price'] : intdiv($cells * $g['price'], 4);
                $this->assertSame(0, $cells * $g['price'] % 4);
                $this->assertSame(0, $cents % 100, 'whole dollars');
                return intdiv($cents, 100);
            },
            'ways_to_pay' => function (array $p, array $g): int {
                $this->assertStringContainsString('exactly $' . ($g['amount'] % 100 === 0 ? (string)intdiv($g['amount'], 100) : number_format($g['amount'] / 100, 2)) . ' be paid', $p['prompt']);
                foreach ([5 => 'nickels', 10 => 'dimes', 25 => 'quarters'] as $coin => $name) {
                    $this->assertSame(in_array($coin, $g['coins'], true), str_contains($p['prompt'], $name));
                }
                $this->assertSame($g['each'], str_contains($p['prompt'], 'at least one'));
                return $this->ways($g['amount'], $g['coins'], $g['each'] ? 1 : 0);
            },
            'two_speeds_same_distance' => function (array $p, array $g): int {
                $words = ['1/3' => 'first third', '2/3' => 'first two thirds', '1/4' => 'first quarter', '3/4' => 'first three quarters', '1/5' => 'first fifth', '2/5' => 'first two fifths', '3/5' => 'first three fifths', '4/5' => 'first four fifths'];
                $this->assertStringContainsString(" {$g['distance']} miles. The " . $words[$g['p'] . '/' . $g['q']] . ' of the distance', $p['prompt']);
                $this->assertStringContainsString("at {$g['v1']} miles per hour and the rest at {$g['v2']} miles per hour", $p['prompt']);
                // sixtieths of a mile, minute by minute
                $all = 60 * $g['distance'];
                $this->assertSame(0, $all * $g['p'] % $g['q']);
                $part = intdiv($all * $g['p'], $g['q']);
                for ($minutes = 0, $at = 0; $at < $part; $minutes++, $at += $g['v1']);
                $this->assertSame($part, $at);
                for (; $at < $all; $minutes++, $at += $g['v2']);
                $this->assertSame($all, $at);
                if ($g['ask'] === 'minutes') {
                    $this->assertStringContainsString('How many minutes', $p['prompt']);
                    return $minutes;
                }
                $this->assertStringContainsString('average speed', $p['prompt']);
                for ($speed = 1; $speed * $minutes !== 60 * $g['distance']; $speed++) {
                    $this->assertLessThan(100, $speed);
                }
                $this->assertNotSame($g['v1'] + $g['v2'], 2 * $speed, 'not just the mean of the two speeds');
                return $speed;
            },
            'exactly_three_factors' => function (array $p, array $g): int {
                $this->assertStringContainsString("from 1 to {$g['top']} ", $p['prompt']);
                $this->assertStringContainsString("exactly {$g['factors']} factors?", $p['prompt']);
                [$count, $sum] = [0, 0];
                for ($i = 1; $i <= $g['top']; $i++) {
                    if ($this->factorsOf($i) === $g['factors']) {
                        $count++;
                        $sum += $i;
                    }
                }
                $this->assertSame($g['ask'] === 'sum', str_contains($p['prompt'], 'the sum of'));
                return $g['ask'] === 'sum' ? $sum : $count;
            },
            'digits_and_divisibility' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/four-digit number ([0-9AB]{4}), .* divisible by both (\d) and (\d)\. /', $p['prompt'], $m));
                $this->assertSame([$g['shown'], $g['divisors']], [$m[1], [(int)$m[2], (int)$m[3]]]);
                $this->assertSame(1, substr_count($m[1], 'A') * substr_count($m[1], 'B'));
                $this->assertSame($m[1][0] === 'A', str_contains($p['prompt'], 'A is not 0'));
                $fits = [];
                foreach (range(0, 9) as $a) {
                    foreach (range(0, 9) as $b) {
                        $digits = strtr($m[1], ['A' => (string)$a, 'B' => (string)$b]);
                        if ($digits[0] !== '0' && $this->ruleSays($digits, (int)$m[2]) && $this->ruleSays($digits, (int)$m[3])) {
                            $fits[] = (int)$digits;
                        }
                    }
                }
                $this->assertGreaterThanOrEqual(2, count($fits));
                $this->assertStringContainsString(['count' => 'How many different numbers', 'largest' => 'the largest number', 'smallest' => 'the smallest number'][$g['ask']], $p['prompt']);
                return ['count' => count($fits), 'largest' => max($fits), 'smallest' => min($fits)][$g['ask']];
            },
            'sum_reaches_target' => function (array $p, array $g): int {
                [$first, $step, $target] = [$g['first'], $g['step'], $g['target']];
                if (str_contains($p['prompt'], 'saves')) {
                    $this->assertStringContainsString("saves \$$first in the first week", $p['prompt']);
                    $this->assertStringContainsString("saves \$$step more", $p['prompt']);
                    $this->assertStringContainsString('more than $' . number_format($target) . ' in all', $p['prompt']);
                } else {
                    $this->assertStringContainsString("The numbers $first, " . ($first + $step) . ', ' . ($first + 2 * $step) . ', ' . ($first + 3 * $step) . ", … go up by $step each time", $p['prompt']);
                    $this->assertStringContainsString(($g['ask'] === 'exactly' ? 'exactly ' : 'more than ') . number_format($target) . '?', $p['prompt']);
                }
                // by the formula for the sum of the first n terms
                $sumOf = static fn(int $n): int => intdiv($n * (2 * $first + ($n - 1) * $step), 2);
                for ($n = 1; $g['ask'] === 'exactly' ? $sumOf($n) !== $target : $sumOf($n) <= $target; $n++) {
                    $this->assertLessThan(500, $n);
                }
                return $n;
            },
            'after_the_transfer' => function (array $p, array $g): int {
                [$before, $after, $gift] = [$g['before'], $g['after'], $g['gift']];
                $this->assertStringContainsString("in the ratio {$before[0]} : {$before[1]},", $p['prompt']);
                $this->assertMatchesRegularExpression('/in the same order, (is|are in the ratio) ' . "{$after[0]} : {$after[1]}" . '\. /', $p['prompt']);
                $this->assertMatchesRegularExpression('/ gives \w+ \$?' . $gift . '\b/', $p['prompt']);
                $found = [];
                for ($first = $gift + 1; $first <= 500; $first++) {
                    for ($second = 1; $second <= 500; $second++) {
                        if ($first * $before[1] === $second * $before[0] && ($first - $gift) * $after[1] === ($second + $gift) * $after[0]) {
                            $found[] = ['first' => $first, 'second' => $second, 'total' => $first + $second][$g['ask']];
                        }
                    }
                }
                $this->assertCount(1, $found);
                $this->assertStringContainsString(['first' => ' have at first?', 'second' => ' have at first?', 'total' => 'altogether?'][$g['ask']], $p['prompt']);
                return $found[0];
            },
            'most_and_least_overlap' => function (array $p, array $g): int {
                $n = $g['n'];
                $this->assertStringContainsString("In a group of $n ", $p['prompt']);
                $this->assertSame(1, preg_match('/, (\d+) [a-zS ]+?(?:, (\d+) [a-z ]+?)? and (\d+) [a-zF ]+\. /', $p['prompt'], $m));
                $this->assertSame($g['sizes'], array_values(array_map('intval', array_filter([$m[1], $m[2], $m[3]], static fn(string $s): bool => $s !== ''))));
                if ($g['ask'] !== 'three') {
                    [$a, $b] = $g['sizes'];
                    $possible = [];
                    for ($both = 0; $both <= $n; $both++) {
                        if ($a - $both >= 0 && $b - $both >= 0 && $n - ($a - $both) - ($b - $both) - $both >= 0) {     // only A, only B, neither
                            $possible[] = $both;
                        }
                    }
                    $this->assertStringContainsString($g['ask'] === 'sum' ? 'What is the sum of the largest' : 'What is the difference between the largest', $p['prompt']);
                    return $g['ask'] === 'sum' ? max($possible) + min($possible) : max($possible) - min($possible);
                }
                [$a, $b, $c] = $g['sizes'];
                $this->assertStringContainsString('smallest possible number', $p['prompt']);
                // all three, then the three pairs: is there room for the rest?
                for ($all = 0; $all <= $n; $all++) {
                    for ($ab = 0; $ab + $all <= min($a, $b); $ab++) {
                        for ($ac = 0; $ac + $ab + $all <= $a && $ac + $all <= $c; $ac++) {
                            for ($bc = 0; $bc + $ab + $all <= $b && $bc + $ac + $all <= $c; $bc++) {
                                $people = $all + $ab + $ac + $bc + ($a - $all - $ab - $ac) + ($b - $all - $ab - $bc) + ($c - $all - $ac - $bc);
                                if ($people <= $n) {
                                    return $all;
                                }
                            }
                        }
                    }
                }
                $this->fail('no way to fit the three groups: ' . $p['prompt']);
            },
            'calendar_arithmetic' => function (array $p, array $g): int {
                $names = array_keys(self::MONTHS);
                $lengths = array_values(self::MONTHS);
                $days = array_values(self::WEEKDAYS);
                [$month, $day, $weekday] = [$g['from'], $g['day'], $g['weekday']];
                $this->assertStringContainsString("In a certain year, {$names[$month]} $day is a {$days[$weekday]}. ", $p['prompt']);
                $this->assertLessThanOrEqual($lengths[$month], $day);
                for ($m = $month; $m < $g['to'] + (int)($g['ask'] === 'last'); $m++) {
                    $this->assertStringContainsString("{$names[$m]} has {$lengths[$m]} days", $p['prompt']);
                }
                $target = $days[$g['target']];
                $toName = $names[$g['to']];
                $question = ['first' => "the first $target in $toName?", 'last' => "the last $target in $toName?", 'count' => "to $toName " . ($g['end'] ?? 0) . ", counting both of those dates, are {$target}s?"][$g['ask']];
                $this->assertStringContainsString($question, $p['prompt']);
                // one day at a time
                [$count, $last] = [0, 0];
                while (true) {
                    if ($weekday === $g['target']) {
                        $count++;
                        if ($month === $g['to']) {
                            if ($g['ask'] === 'first') {
                                return $day;
                            }
                            $last = $day;
                        }
                    }
                    if ($month === $g['to'] && $g['ask'] === 'count' && $day === $g['end']) {
                        return $count;
                    }
                    if ($month === $g['to'] && $day === $lengths[$month]) {
                        $this->assertSame('last', $g['ask']);
                        return $last;
                    }
                    $weekday = ($weekday + 1) % 7;
                    if (++$day > $lengths[$month]) {
                        [$month, $day] = [$month + 1, 1];
                    }
                }
            },
        ]);
    }
}
