<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * The multi-skill problems of levels 5 to 8 of the AMC 8–10 set (AmcMixedB):
 * every answer is worked out again another way: by trying every candidate,
 * by listing every equally likely outcome, by putting the figure on
 * coordinates and measuring it, or by playing the story out, from the numbers
 * in 'given', which must be the numbers on the page.
 */
final class AmcMixedBTest extends TestCase
{
    use MixedSkillsChecks;

    /** The one candidate of $candidates that $fits; there must be exactly one. */
    private function only(iterable $candidates, callable $fits, string $why)
    {
        $found = [];
        foreach ($candidates as $candidate) {
            if ($fits($candidate)) {
                $found[] = $candidate;
            }
        }
        $this->assertCount(1, $found, 'exactly one answer: ' . $why);
        return $found[0];
    }

    private function has(string $needle, array $p): void
    {
        $this->assertStringContainsString($needle, $p['prompt']);
    }

    private static function listOf(array $items, string $and = 'and'): string
    {
        $last = array_pop($items);
        return $items === [] ? (string)$last : implode(', ', $items) . " $and $last";
    }

    private static function sup(int $e): string
    {
        return strtr((string)$e, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    /** Twice the area of a polygon from its corners (the shoelace sum). */
    private static function twiceArea(array $corners): int
    {
        $sum = 0;
        foreach ($corners as $i => [$x, $y]) {
            [$nextX, $nextY] = $corners[($i + 1) % count($corners)];
            $sum += $x * $nextY - $nextX * $y;
        }
        return abs($sum);
    }

    /** The polygon whose corners are the midpoints of the sides of $corners, with every coordinate doubled. */
    private static function doubledMidpoints(array $corners): array
    {
        $out = [];
        foreach ($corners as $i => [$x, $y]) {
            [$nextX, $nextY] = $corners[($i + 1) % count($corners)];
            $out[] = [$x + $nextX, $y + $nextY];
        }
        return $out;
    }

    /** The area of the figure got by joining midpoints $steps times, starting from $corners; it must be whole. */
    private function areaAfterMidpoints(array $corners, int $steps): int
    {
        for ($i = 0; $i < $steps; $i++) {
            $corners = self::doubledMidpoints($corners);   // each step doubles lengths, so areas are 4 times too big
        }
        $twice = self::twiceArea($corners);
        $this->assertSame(0, $twice % (2 * 4 ** $steps), 'a whole area');
        return intdiv($twice, 2 * 4 ** $steps);
    }

    /** The remainder of $base to the power $exp, by multiplying $exp times. */
    private static function powerRemainder(int $base, int $exp, int $mod): int
    {
        $x = 1;
        for ($i = 0; $i < $exp; $i++) {
            $x = $x * $base % $mod;
        }
        return $x;
    }

    /** The area of half a disc, measured by adding up thin strips. */
    private static function halfDisc(int $r): float
    {
        static $known = [];
        if (!isset($known[$r])) {
            $steps = 40000;
            $sum = 0.0;
            for ($i = 0; $i < $steps; $i++) {
                $x = -$r + ($i + 0.5) * 2 * $r / $steps;
                $sum += sqrt($r * $r - $x * $x);
            }
            $known[$r] = $sum * 2 * $r / $steps;
        }
        return $known[$r];
    }

    /** The length of half a circle, measured along many short chords. */
    private static function halfCircle(int $r): float
    {
        $steps = 4000;
        $length = 0.0;
        for ($i = 0; $i < $steps; $i++) {
            [$s, $t] = [M_PI * $i / $steps, M_PI * ($i + 1) / $steps];
            $length += hypot($r * (cos($t) - cos($s)), $r * (sin($t) - sin($s)));
        }
        return $length;
    }

    /** a + k for the one way of writing $value as a + kπ with a and k whole. */
    private function wholePlusPi(float $value, string $why): int
    {
        $found = [];
        for ($k = 0; $k <= 112; $k++) {                    // 355/113 is too good an approximation of π to go further
            $a = (int)round($value - $k * M_PI);
            if ($a >= 0 && abs($a + $k * M_PI - $value) < 0.002) {
                $found[] = $a + $k;
            }
        }
        $this->assertCount(1, $found, $why);
        return $found[0];
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('AmcMixedB', [
            // ---------------------------------------------------------------- Level 5
            'cube_surface_volume' => function (array $p, array $g): int {
                if ($g['kind'] === 'surface') {
                    $this->has('surface area of a cube is ' . number_format($g['surface']) . ' square', $p);
                    $this->has('What is the volume', $p);
                    $edge = $this->only(range(1, 60), fn(int $s): bool => 6 * $s * $s === $g['surface'], $p['prompt']);
                    return $edge ** 3;
                }
                if ($g['kind'] === 'volume') {
                    $this->has('volume of a cube is ' . number_format($g['volume']) . ' cubic', $p);
                    $this->has('What is the total surface area', $p);
                    $edge = $this->only(range(1, 60), fn(int $s): bool => $s ** 3 === $g['volume'], $p['prompt']);
                    return 6 * $edge * $edge;
                }
                $this->has('areas are ' . self::listOf($g['areas']) . ' square', $p);
                $want = $g['areas'];
                sort($want);
                $volumes = [];
                for ($a = 1; $a <= 90; $a++) {
                    for ($b = $a; $a * $b <= 90; $b++) {
                        for ($c = $b; $a * $c <= 90 && $b * $c <= 90; $c++) {
                            $faces = [$a * $b, $a * $c, $b * $c];
                            sort($faces);
                            if ($faces === $want) {
                                $volumes[] = $a * $b * $c;
                            }
                        }
                    }
                }
                $this->assertCount(1, $volumes, $p['prompt']);
                return $volumes[0];
            },
            'percent_of_percent' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/, (\d+)% of the students are in (the [a-z ]+), and (\d+)% of the students in \2 are also in (the [a-z ]+)\. There are (\d+) students in both \2 and \4\./', $p['prompt'], $m), $p['prompt']);
                $this->assertSame([$g['p'], $g['q'], $g['both']], [(int)$m[1], (int)$m[3], (int)$m[5]]);
                // try every size of school
                $all = $this->only(range(1, 5000), function (int $n) use ($g): bool {
                    if ($n * $g['p'] % 100 !== 0) {
                        return false;
                    }
                    $first = intdiv($n * $g['p'], 100);
                    return $first * $g['q'] === 100 * $g['both'];
                }, $p['prompt']);
                $first = intdiv($all * $g['p'], 100);
                if ($g['ask'] === 'all') {
                    $this->has('How many students does the school have?', $p);
                    return $all;
                }
                if ($g['ask'] === 'outside') {
                    $this->has("are not in {$m[2]}?", $p);
                    return $all - $first;
                }
                $this->has("are in {$m[2]} but not in {$m[4]}?", $p);
                return $first - $g['both'];
            },
            'right_angle_travellers' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/^At noon, \w+ starts walking due (\w+) from a crossroads at (\d+) miles per hour(?:, and|\. At (\d):00 PM,) \w+ starts biking due (\w+) from the same crossroads at (\d+) miles per hour\. .* at (\d):00 PM\?$/', $p['prompt'], $m), $p['prompt']);
                $this->assertSame([$g['walk'], $g['bike_start'], $g['bike'], $g['end']], [(int)$m[2], (int)$m[3], (int)$m[5], (int)$m[6]]);
                $ways = ['north' => [0, 1], 'south' => [0, -1], 'east' => [1, 0], 'west' => [-1, 0]];
                [$wx, $wy] = $ways[$m[1]];
                [$bx, $by] = $ways[$m[4]];
                $this->assertSame(0, $wx * $bx + $wy * $by, 'at right angles');
                // where each one is at the end, hour by hour
                [$walker, $biker] = [[0, 0], [0, 0]];
                for ($hour = 0; $hour < $g['end']; $hour++) {
                    $walker = [$walker[0] + $wx * $g['walk'], $walker[1] + $wy * $g['walk']];
                    if ($hour >= $g['bike_start']) {
                        $biker = [$biker[0] + $bx * $g['bike'], $biker[1] + $by * $g['bike']];
                    }
                }
                $square = ($walker[0] - $biker[0]) ** 2 + ($walker[1] - $biker[1]) ** 2;
                return $this->only(range(1, 400), fn(int $d): bool => $d * $d === $square, $p['prompt']);
            },
            'reversed_and_divisible' => function (array $p, array $g): int {
                $this->has('a multiple of ' . $g['multiple_of'] . '.', $p);
                $this->has('that is ' . $g['change'] . ($g['larger'] ? ' larger' : ' smaller') . ' than', $p);
                return $this->only(range(10, 99), function (int $n) use ($g): bool {
                    $reversed = 10 * ($n % 10) + intdiv($n, 10);
                    return $n % 10 !== 0 && $n % $g['multiple_of'] === 0 && $reversed - $n === ($g['larger'] ? $g['change'] : -$g['change']);
                }, $p['prompt']);
            },
            'polygon_diagonals' => function (array $p, array $g): int {
                if ($g['kind'] === 'interior' || $g['kind'] === 'exterior') {
                    $this->has("Each {$g['kind']} angle of a regular polygon measures {$g['angle']}°.", $p);
                    $fits = $g['kind'] === 'interior'
                        ? fn(int $n): bool => 180 * ($n - 2) === $g['angle'] * $n
                        : fn(int $n): bool => 360 === $g['angle'] * $n;
                } elseif ($g['kind'] === 'times') {
                    $this->has("is {$g['times']} times as large as each of its exterior angles", $p);
                    $fits = fn(int $n): bool => 180 * ($n - 2) === $g['times'] * 360;
                } else {
                    $this->has('add up to ' . number_format($g['sum']) . '°', $p);
                    $fits = fn(int $n): bool => 180 * ($n - 2) === $g['sum'];
                }
                $sides = $this->only(range(3, 400), $fits, $p['prompt']);
                $diagonals = 0;
                for ($i = 0; $i < $sides; $i++) {
                    for ($j = $i + 1; $j < $sides; $j++) {
                        $diagonals += ($j - $i === 1 || $j - $i === $sides - 1) ? 0 : 1;
                    }
                }
                return $diagonals;
            },
            'committee_probability' => function (array $p, array $g): array {
                $word = [2 => 'Two', 3 => 'Three', 4 => 'Four'][$g['chosen']];
                $this->has("two of the {$g['members']} members of a ", $p);
                $this->has(". $word of the {$g['members']} members are chosen at random", $p);
                $this->assertSame(1, preg_match('/^(\w+) and (\w+) are two/', $p['prompt'], $m));
                $ends = ['both' => "that both {$m[1]} and {$m[2]} are chosen?", 'first' => "that {$m[1]} is chosen and {$m[2]} is not?", 'neither' => "that neither {$m[1]} nor {$m[2]} is chosen?"];
                $this->assertStringEndsWith($ends[$g['ask']], $p['prompt']);
                // every committee: the two named people are members 0 and 1
                [$good, $all] = [0, 0];
                for ($set = 0; $set < 1 << $g['members']; $set++) {
                    $size = 0;
                    for ($i = 0; $i < $g['members']; $i++) {
                        $size += $set >> $i & 1;
                    }
                    if ($size !== $g['chosen']) {
                        continue;
                    }
                    $all++;
                    [$first, $second] = [($set & 1) === 1, ($set & 2) === 2];
                    $good += ['both' => $first && $second, 'first' => $first && !$second, 'neither' => !$first && !$second][$g['ask']] ? 1 : 0;
                }
                return [$good, $all];
            },
            // ---------------------------------------------------------------- Level 6
            'circle_ring' => function (array $p, array $g): int {
                [$a, $b] = $g['ratio'];
                $this->has("in the ratio $a : $b.", $p);
                $this->has([
                    'small_area' => 'area of the smaller circle is ' . number_format($g['known']) . 'π square',
                    'ring_area' => 'area of the ring between the two circles is ' . number_format($g['known']) . 'π square',
                    'large_circumference' => 'circumference of the larger circle is ' . $g['known'] . 'π centimeters',
                ][$g['kind']], $p);
                // every pair of whole radii in that ratio
                $pairs = [];
                for ($small = 1; $small <= 80; $small++) {
                    for ($large = $small + 1; $large <= 80; $large++) {
                        $known = ['small_area' => $small * $small, 'ring_area' => $large * $large - $small * $small, 'large_circumference' => 2 * $large][$g['kind']];
                        if ($small * $b === $large * $a && $known === $g['known']) {
                            $pairs[] = [$small, $large];
                        }
                    }
                }
                $this->assertCount(1, $pairs, $p['prompt']);
                [$small, $large] = $pairs[0];
                $this->has($g['kind'] === 'ring_area' ? 'The area of the larger circle is kπ' : 'The area of the ring between the two circles is kπ', $p);
                return $g['kind'] === 'ring_area' ? $large * $large : $large * $large - $small * $small;
            },
            'ages_in_ratio' => function (array $p, array $g): int {
                [$a, $b] = $g['names'];
                $this->has("The ages of $a and $b add up to {$g['sum']} years, and ", $p);
                $this->has($g['shift'] > 0 ? "and in {$g['shift']} years the ratio of $a's age to $b's age will be {$g['ratio'][0]} : {$g['ratio'][1]}." : 'and ' . -$g['shift'] . " years ago the ratio of $a's age to $b's age was {$g['ratio'][0]} : {$g['ratio'][1]}.", $p);
                $this->has('How many years old is ' . $g['names'][$g['ask']] . ' now?', $p);
                $first = $this->only(range(1, $g['sum'] - 1), function (int $x) use ($g): bool {
                    $y = $g['sum'] - $x;
                    return $x + $g['shift'] > 0 && $y + $g['shift'] > 0 && ($x + $g['shift']) * $g['ratio'][1] === ($y + $g['shift']) * $g['ratio'][0];
                }, $p['prompt']);
                return [$first, $g['sum'] - $first][$g['ask']];
            },
            'power_remainders' => function (array $p, array $g): int {
                $powers = [];
                $remainders = [];
                foreach ($g['bases'] as $i => $base) {
                    $powers[] = $base . self::sup($g['exponents'][$i]);
                    $remainders[] = self::powerRemainder($base, $g['exponents'][$i], $g['divisor']);
                }
                $sign = ['sum' => ' + ', 'product' => ' × ', 'single' => ''][$g['kind']];
                $this->has('remainder when ' . implode($sign, $powers) . " is divided by {$g['divisor']}?", $p);
                return ($g['kind'] === 'product' ? array_product($remainders) : array_sum($remainders)) % $g['divisor'];
            },
            'trapezoid_or_rhombus' => function (array $p, array $g): int {
                if ($g['kind'] === 'trapezoid') {
                    $this->has("AB = {$g['top']} cm, CD = {$g['bottom']} cm, and AD = BC = {$g['leg']} cm.", $p);
                    $this->assertSame(0, ($g['bottom'] - $g['top']) % 2);
                    $in = intdiv($g['bottom'] - $g['top'], 2);
                    $height = $this->only(range(1, 200), fn(int $h): bool => $in * $in + $h * $h === $g['leg'] ** 2, $p['prompt']);
                    [$d, $c, $b, $a] = [[0, 0], [$g['bottom'], 0], [$in + $g['top'], $height], [$in, $height]];
                    $this->assertSame($g['leg'] ** 2, ($c[0] - $b[0]) ** 2 + ($c[1] - $b[1]) ** 2);
                    $twice = self::twiceArea([$a, $b, $c, $d]);
                    $this->assertSame(0, $twice % 2);
                    return intdiv($twice, 2);
                }
                if ($g['kind'] === 'rhombus_perimeter') {
                    $this->has("diagonals of a rhombus are {$g['diagonals'][0]} cm and {$g['diagonals'][1]} cm long", $p);
                    $this->has('perimeter', $p);
                    [$x, $y] = [intdiv($g['diagonals'][0], 2), intdiv($g['diagonals'][1], 2)];   // corners (x, 0), (0, y), (-x, 0), (0, -y)
                    $side = $this->only(range(1, 200), fn(int $s): bool => $s * $s === $x * $x + $y * $y, $p['prompt']);
                    return 4 * $side;
                }
                $this->has("Each side of a rhombus is {$g['side']} cm long, and one of its diagonals is {$g['diagonal']} cm long", $p);
                $this->has('area', $p);
                $x = intdiv($g['diagonal'], 2);
                $y = $this->only(range(1, 200), fn(int $h): bool => $x * $x + $h * $h === $g['side'] ** 2, $p['prompt']);
                return intdiv(self::twiceArea([[$x, 0], [0, $y], [-$x, 0], [0, -$y]]), 2);
            },
            'two_group_means' => function (array $p, array $g): int {
                [$one, $two] = $g['groups'];
                $this->has("The {$g['all']} students in a ", $p);
                $this->has("their mean score was {$g['mean']}. The mean score of the $one was {$g['means'][0]}, and the mean score of the $two was {$g['means'][1]}.", $p);
                $this->has('How many ' . $g['groups'][$g['ask']] . ' are in the ', $p);
                $first = $this->only(range(1, $g['all'] - 1), fn(int $x): bool => $x * $g['means'][0] + ($g['all'] - $x) * $g['means'][1] === $g['all'] * $g['mean'], $p['prompt']);
                return [$first, $g['all'] - $first][$g['ask']];
            },
            'codes_with_parity' => function (array $p, array $g): int {
                $this->has("is one letter followed by {$g['digits']} digits. The letter is " . self::listOf(array_slice(['A', 'B', 'C', 'D', 'E', 'F'], 0, $g['letters']), 'or') . '.', $p);
                $this->has("Each digit is from 1 to {$g['top']}, " . ($g['repeat'] ? 'a digit may be used more than once' : 'no digit may be used twice') . ', and the last digit must be ' . ($g['odd'] ? 'odd' : 'even') . '.', $p);
                // list every string of digits
                $count = 0;
                for ($code = 0; $code < $g['top'] ** $g['digits']; $code++) {
                    $string = [];
                    for ($i = 0, $rest = $code; $i < $g['digits']; $i++, $rest = intdiv($rest, $g['top'])) {
                        $string[] = $rest % $g['top'] + 1;
                    }
                    if (!$g['repeat'] && count(array_unique($string)) < $g['digits']) {
                        continue;
                    }
                    $count += ($string[0] % 2 === 1) === $g['odd'] ? 1 : 0;      // $string[0] is the last digit
                }
                return $count * $g['letters'];
            },
            // ---------------------------------------------------------------- Level 7
            'poured_water' => function (array $p, array $g): int {
                [$long, $wide, $tall] = $g['tank'];
                [$top, $bottom] = $g['full'];
                $this->has("$top/$bottom full of water", $p);
                $this->assertSame(0, $tall * $top % $bottom, 'a whole depth to start with');
                $water = $long * $wide * intdiv($tall * $top, $bottom);
                if ($g['kind'] === 'pour') {
                    $this->has("is $long cm long, $wide cm wide and $tall cm tall", $p);
                    $this->has("whose base is {$g['base'][0]} cm by {$g['base'][1]} cm", $p);
                    // fill the second tank a centimeter at a time
                    return $this->only(range(1, 300), fn(int $deep): bool => $g['base'][0] * $g['base'][1] * $deep === $water, $p['prompt']);
                }
                $this->has("has a base $long cm by $wide cm and is $tall cm tall", $p);
                $this->has("with edges {$g['edge']} cm long", $p);
                $deep = $this->only(range(1, 300), fn(int $d): bool => $long * $wide * $d === $water + $g['edge'] ** 3, $p['prompt']);
                $this->assertGreaterThanOrEqual($g['edge'], $deep, 'the cube is under water');
                $this->assertLessThanOrEqual($tall, $deep, 'no water spills');
                $this->assertLessThan($wide, $g['edge'], 'the cube fits');
                $this->assertLessThan($long, $g['edge'], 'the cube fits');
                return $deep;
            },
            'track_laps' => function (array $p, array $g): int {
                [$fast, $slow] = [$g['fast'], $g['slow']];
                $this->has("runs each lap of a circular track in $fast seconds, and ", $p);
                $this->has("runs each lap in $slow seconds.", $p);
                $this->assertSame(1, preg_match('/^(\w+) runs each lap .*, and (\w+) runs/', $p['prompt'], $m));
                if ($g['ask'] === 'pass') {
                    $this->has("After how many seconds does {$m[1]} first catch up with {$m[2]} from behind?", $p);
                    // second by second: the faster is ahead by t/fast - t/slow laps, which must reach exactly 1
                    for ($t = 1; $t * ($slow - $fast) < $fast * $slow; $t++);
                    $this->assertSame($fast * $slow, $t * ($slow - $fast), 'on a whole second: ' . $p['prompt']);
                    return $t;
                }
                for ($t = 1; $t % $fast !== 0 || $t % $slow !== 0; $t++);
                if ($g['ask'] === 'laps') {
                    $this->has("How many laps has {$m[1]} run when", $p);
                    return intdiv($t, $fast);
                }
                $this->has('After how many seconds are they next at the starting line', $p);
                return $t;
            },
            'fraction_tank' => function (array $p, array $g): int {
                [[$n1, $d1], [$n2, $d2]] = [$g['from'], $g['to']];
                $this->has("A water tank is $n1/$d1 full. After " . number_format($g['added']) . ' gallon', $p);
                $this->has("added, it is $n2/$d2 full.", $p);
                $size = $this->only(range(1, 5000), fn(int $c): bool => $c * $n1 * $d2 + $g['added'] * $d1 * $d2 === $c * $n2 * $d1, $p['prompt']);
                $this->assertSame(0, $size * $n2 % $d2);
                $left = $size - intdiv($size * $n2, $d2);
                if ($g['kind'] === 'rate') {
                    $this->has("flowing in at {$g['rate']} gallons per minute", $p);
                    return $this->only(range(1, 2000), fn(int $t): bool => $t * $g['rate'] === $left, $p['prompt']);
                }
                $this->has("Adding that water took {$g['minutes']} minutes.", $p);
                return $this->only(range(1, 2000), fn(int $t): bool => $t * $g['added'] === $left * $g['minutes'], $p['prompt']);
            },
            'semicircle_shapes' => function (array $p, array $g): int {
                $this->has('where a and k are whole numbers. What is a + k?', $p);
                $this->assertSame(0, $g['wide'] % 2);
                $r = intdiv($g['wide'], 2);
                if ($g['kind'] === 'window_area' || $g['kind'] === 'window_around') {
                    $this->has("A window is a rectangle {$g['wide']} inches wide and {$g['tall']} inches tall with a semicircle on top", $p);
                    if ($g['kind'] === 'window_area') {
                        $this->has('The area of the whole window is a + kπ square inches', $p);
                        return $this->wholePlusPi($g['wide'] * $g['tall'] + self::halfDisc($r), $p['prompt']);
                    }
                    $this->has('The distance around the outside of the whole window is a + kπ inches', $p);
                    return $this->wholePlusPi($g['wide'] + 2 * $g['tall'] + self::halfCircle($r), $p['prompt']);
                }
                $this->has("A field is a rectangle {$g['long']} meters long and {$g['wide']} meters wide with a semicircle joined to each of its two shorter sides", $p);
                $this->assertGreaterThan($g['wide'], $g['long']);
                if ($g['kind'] === 'field_area') {
                    $this->has('The area of the whole field is a + kπ square meters', $p);
                    return $this->wholePlusPi($g['long'] * $g['wide'] + 2 * self::halfDisc($r), $p['prompt']);
                }
                $this->has('The distance around the outside of the whole field is a + kπ meters', $p);
                return $this->wholePlusPi(2 * $g['long'] + 2 * self::halfCircle($r), $p['prompt']);
            },
            'parity_probability' => function (array $p, array $g): array {
                $outcomes = [];
                if ($g['kind'] === 'spinners') {
                    $this->has('Spinner A has ' . count($g['lists'][0]) . ' equal sections numbered ' . self::listOf($g['lists'][0]) . '. Spinner B has ' . count($g['lists'][1]) . ' equal sections numbered ' . self::listOf($g['lists'][1]) . '.', $p);
                    $this->has("that the {$g['what']} of the two numbers spun is {$g['parity']}?", $p);
                    foreach ($g['lists'][0] as $x) {
                        foreach ($g['lists'][1] as $y) {
                            $outcomes[] = [$x, $y];
                        }
                    }
                } else {
                    $this->has('Two different numbers are chosen at random from the list ' . self::listOf($g['lists'][0]) . '.', $p);
                    $this->has("that their {$g['what']} is {$g['parity']}?", $p);
                    $this->assertSame(count($g['lists'][0]), count(array_unique($g['lists'][0])));
                    foreach ($g['lists'][0] as $i => $x) {
                        foreach ($g['lists'][0] as $j => $y) {
                            if ($i !== $j) {
                                $outcomes[] = [$x, $y];
                            }
                        }
                    }
                }
                $good = 0;
                foreach ($outcomes as [$x, $y]) {
                    $value = $g['what'] === 'product' ? $x * $y : $x + $y;
                    $good += ($value % 2 === 0 ? 'even' : 'odd') === $g['parity'] ? 1 : 0;
                }
                return [$good, count($outcomes)];
            },
            'square_multiplier' => function (array $p, array $g): int {
                if ($g['kind'] === 'square_factors') {
                    $number = 1;
                    $shown = [];
                    foreach ($g['powers'] as $prime => $e) {
                        $number *= $prime ** $e;
                        if ($e > 0) {
                            $shown[] = $prime . ($e > 1 ? self::sup($e) : '');
                        }
                    }
                    $this->has('positive factors of ' . implode(' × ', $shown) . ' are perfect squares?', $p);
                    $count = 0;
                    for ($s = 1; $s * $s <= $number; $s++) {
                        $count += $number % ($s * $s) === 0 ? 1 : 0;
                    }
                    return $count;
                }
                $this->has('for which ' . number_format($g['number']) . ' × k is a perfect ' . $g['kind'] . '?', $p);
                $power = $g['kind'] === 'square' ? 2 : 3;
                for ($k = 1; ; $k++) {
                    $root = (int)round(($g['number'] * $k) ** (1 / $power));
                    if ($root ** $power === $g['number'] * $k) {
                        return $k;
                    }
                    $this->assertLessThan(100000, $k);
                }
            },
            // ---------------------------------------------------------------- Level 8
            'midpoint_figures' => function (array $p, array $g): int {
                $nth = [2 => 'second', 3 => 'third', 4 => 'fourth'][$g['last']];
                $this->assertSame($g['last'] - 1, substr_count($p['prompt'], 'The midpoints of '), 'as many squares or triangles as it says');
                $this->assertSame(0, substr_count($p['prompt'], [2 => 'third', 3 => 'fourth', 4 => 'fifth'][$g['last']]));
                if ($g['kind'] === 'triangle') {
                    [$ac, $bc] = $g['legs'];
                    $this->has("angle C is a right angle, AC = $ac cm and BC = $bc cm.", $p);
                    $this->has("What is the area of the $nth triangle", $p);
                    return $this->areaAfterMidpoints([[0, 0], [$ac, 0], [0, $bc]], $g['last'] - 1);
                }
                $square = static fn(int $side): array => [[0, 0], [$side, 0], [$side, $side], [0, $side]];
                if ($g['kind'] === 'square_back') {
                    $this->has("The area of the $nth square is {$g['area']} square centimeters. What is the perimeter of square ABCD", $p);
                    for ($side = 1; $side <= 200; $side++) {
                        $twice = self::twiceArea(array_reduce(range(2, $g['last']), fn(array $c, int $i): array => self::doubledMidpoints($c), $square($side)));
                        if ($twice === $g['area'] * 2 * 4 ** ($g['last'] - 1)) {
                            return 4 * $side;
                        }
                    }
                    $this->fail('no square fits: ' . $p['prompt']);
                }
                $this->has("Each side of square ABCD is {$g['side']} cm long.", $p);
                $inner = $this->areaAfterMidpoints($square($g['side']), $g['last'] - 1);
                if ($g['kind'] === 'square_inner') {
                    $this->has("What is the area of the $nth square", $p);
                    return $inner;
                }
                $this->has("inside square ABCD but outside the $nth square", $p);
                return intdiv(self::twiceArea($square($g['side'])), 2) - $inner;
            },
            'boat_and_current' => function (array $p, array $g): int {
                $hours = static fn(int $h): string => $h . ($h === 1 ? ' hour' : ' hours');
                $this->has(' takes ' . $hours($g['with']) . ' to ', $p);
                $this->has(number_format($g['distance']) . (str_contains($p['prompt'], 'plane') ? ' miles' : ' km'), $p);
                $this->has(str_contains($p['prompt'], 'plane') ? 'against the same wind, it takes ' . $hours($g['against']) . '.' : 'and ' . $hours($g['against']) . ' to come back up', $p);
                // every pair of speeds
                $down = $this->only(range(1, 2000), fn(int $v): bool => $v * $g['with'] === $g['distance'], $p['prompt']);
                $up = $this->only(range(1, 2000), fn(int $v): bool => $v * $g['against'] === $g['distance'], $p['prompt']);
                $flow = $this->only(range(1, $down), fn(int $c): bool => ($down - $c) - $c === $up, $p['prompt']);
                $still = $down - $flow;
                if ($g['ask'] === 'still') {
                    $this->has('speed in still ', $p);
                    $this->assertMatchesRegularExpression('/What is the (boat|plane)\'s speed in still (water|air)/', $p['prompt']);
                    return $still;
                }
                if ($g['ask'] === 'flow') {
                    $this->assertMatchesRegularExpression('/What is the speed of the (current|wind)/', $p['prompt']);
                    return $flow;
                }
                $this->has('How many hours would a raft, carried only by the current, take to float the same ' . number_format($g['distance']) . ' km', $p);
                return $this->only(range(1, 5000), fn(int $t): bool => $t * $flow === $g['distance'], $p['prompt']);
            },
            'grid_figures' => function (array $p, array $g): int {
                $points = [];
                for ($x = 0; $x <= $g['x']; $x++) {
                    for ($y = 0; $y <= $g['y']; $y++) {
                        $points[] = [$x, $y];
                    }
                }
                $n = count($points);
                $this->has("Consider the $n points (x, y) in the coordinate plane for which x and y are whole numbers with 0 ≤ x ≤ {$g['x']} and 0 ≤ y ≤ {$g['y']}.", $p);
                $count = 0;
                if ($g['kind'] === 'rectangles') {
                    $this->has('How many rectangles have all four of their vertices among these points and all four of their sides parallel to the axes?', $p);
                    // every set of four points: two x's, two y's, and all four corners different
                    for ($i = 0; $i < $n; $i++) {
                        for ($j = $i + 1; $j < $n; $j++) {
                            for ($k = $j + 1; $k < $n; $k++) {
                                for ($l = $k + 1; $l < $n; $l++) {
                                    $four = [$points[$i], $points[$j], $points[$k], $points[$l]];
                                    $count += count(array_unique(array_column($four, 0))) === 2 && count(array_unique(array_column($four, 1))) === 2 ? 1 : 0;
                                }
                            }
                        }
                    }
                    return $count;
                }
                $this->has($g['kind'] === 'triangles'
                    ? 'How many triangles of positive area have all three of their vertices among these points?'
                    : 'How many right triangles have all three of their vertices among these points and both of their legs parallel to the axes?', $p);
                for ($i = 0; $i < $n; $i++) {
                    for ($j = $i + 1; $j < $n; $j++) {
                        for ($k = $j + 1; $k < $n; $k++) {
                            $three = [$points[$i], $points[$j], $points[$k]];
                            if (self::twiceArea($three) === 0) {
                                continue;
                            }
                            if ($g['kind'] === 'triangles') {
                                $count++;
                                continue;
                            }
                            // a corner with one side along x and the other along y
                            foreach ([[0, 1, 2], [1, 0, 2], [2, 0, 1]] as [$c, $d, $e]) {
                                if (($three[$c][0] === $three[$d][0] && $three[$c][1] === $three[$e][1]) || ($three[$c][1] === $three[$d][1] && $three[$c][0] === $three[$e][0])) {
                                    $count++;
                                    break;
                                }
                            }
                        }
                    }
                }
                return $count;
            },
            'profit_chain' => function (array $p, array $g): int {
                $this->has("marks it up by {$g['up']}% of what it paid, and later sells it for {$g['off']}% off the marked price.", $p);
                $this->has($g['kind'] === 'sale_to_profit' ? 'The customer pays $' . number_format($g['known']) . ' for' : 'profit on the ' , $p);
                $this->has('$' . number_format($g['known']) . ($g['kind'] === 'sale_to_profit' ? ' for' : '.'), $p);
                // every cost in dollars; the sale price in ten-thousandths of a dollar
                $cost = $this->only(range(1, 3000), function (int $c) use ($g): bool {
                    $sale = $c * (100 + $g['up']) * (100 - $g['off']);
                    return $g['kind'] === 'sale_to_profit' ? $sale === 10000 * $g['known'] : $sale - 10000 * $c === 10000 * $g['known'];
                }, $p['prompt']);
                if ($g['kind'] === 'profit_to_cost') {
                    $this->has('How many dollars did the shop pay', $p);
                    return $cost;
                }
                if ($g['kind'] === 'sale_to_profit') {
                    $this->has('How many dollars of profit', $p);
                    return $g['known'] - $cost;
                }
                $this->has('How many dollars was the marked price?', $p);
                $this->assertSame(0, $cost * (100 + $g['up']) % 100);
                return intdiv($cost * (100 + $g['up']), 100);
            },
            'mean_median_mode' => function (array $p, array $g): int {
                $this->has("Five positive whole numbers have a mean of {$g['mean']} and a median of {$g['median']}, and their only mode is {$g['mode']}.", $p);
                $this->has(['largest' => 'the largest possible value of the largest', 'smallest' => 'the smallest possible value of the smallest', 'smallest_max' => 'the largest possible value of the smallest'][$g['ask']], $p);
                // every list of five in order with that median and that total
                $total = 5 * $g['mean'];
                $c = $g['median'];
                [$smallest, $largest] = [[], []];
                for ($a = 1; $a <= $c; $a++) {
                    for ($b = $a; $b <= $c; $b++) {
                        for ($d = $c; $a + $b + $c + 2 * $d <= $total; $d++) {
                            $e = $total - $a - $b - $c - $d;
                            $times = array_count_values([$a, $b, $c, $d, $e]);
                            arsort($times);
                            $most = array_values($times);
                            if (array_key_first($times) === $g['mode'] && $most[0] >= 2 && (count($most) === 1 || $most[1] < $most[0])) {
                                $smallest[] = $a;
                                $largest[] = $e;
                            }
                        }
                    }
                }
                $this->assertNotSame([], $largest, 'such a list exists: ' . $p['prompt']);
                return ['largest' => max($largest), 'smallest' => min($smallest), 'smallest_max' => max($smallest)][$g['ask']];
            },
            'tiles_and_blocks' => function (array $p, array $g): int {
                if ($g['kind'] === 'smallest_square') {
                    [$a, $b] = $g['tile'];
                    $this->has("tiles that are each $a cm by $b cm are laid", $p);
                    // the square's side grows until both sides of the tile fit along it
                    for ($side = 1; $side % $a !== 0 || $side % $b !== 0; $side++);
                    return intdiv($side * $side, $a * $b);
                }
                $sizes = $g['kind'] === 'largest_tiles' ? $g['floor'] : $g['box'];
                $this->has($g['kind'] === 'largest_tiles'
                    ? 'A rectangular floor is ' . number_format($sizes[0]) . ' cm by ' . number_format($sizes[1]) . ' cm.'
                    : "A rectangular box is {$sizes[0]} cm long, {$sizes[1]} cm wide and {$sizes[2]} cm tall.", $p);
                $this->has('as large as possible', $p);
                for ($edge = min($sizes); ; $edge--) {
                    if (array_sum(array_map(fn(int $s): int => $s % $edge, $sizes)) === 0) {
                        break;
                    }
                }
                return (int)array_product(array_map(fn(int $s): int => intdiv($s, $edge), $sizes));
            },
        ], 250, 'AmcMixedPuzzles');
    }
}
