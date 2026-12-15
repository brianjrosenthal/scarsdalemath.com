<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * The multi-skill problems of AMC levels 1 to 4 (AmcMixedA): every answer is
 * worked out again another way (by trying every candidate, by playing the
 * story out minute by minute, by listing every outcome, by putting the
 * figure on coordinates and measuring, or with the real calendar) from the
 * numbers in 'given', which must be the numbers on the page.
 */
final class AmcMixedATest extends TestCase
{
    use MixedSkillsChecks;

    private const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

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

    private static function digitSum(int $number): int
    {
        for ($sum = 0; $number > 0; $number = intdiv($number, 10)) {
            $sum += $number % 10;
        }
        return $sum;
    }

    private static function prime(int $number): bool
    {
        $factors = 0;
        for ($d = 1; $d <= $number; $d++) {
            $factors += $number % $d === 0 ? 1 : 0;
        }
        return $factors === 2;
    }

    private static function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return $a;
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

    private static function squaredDistance(array $from, array $to): int
    {
        return ($from[0] - $to[0]) ** 2 + ($from[1] - $to[1]) ** 2;
    }

    /** The area of a circle, measured: thin strips across it added up. */
    private static function circleArea(int $radius): float
    {
        $strips = 20000;
        $wide = 2 * $radius / $strips;
        $area = 0.0;
        for ($i = 0; $i < $strips; $i++) {
            $x = -$radius + ($i + 0.5) * $wide;
            $area += 2 * sqrt($radius * $radius - $x * $x) * $wide;
        }
        return $area;
    }

    private static function sup(int $e): string
    {
        return strtr((string)$e, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('AmcMixedA', [
            // ---------------------------------------------------------------- Level 1
            'stretched_rectangle' => function (array $p, array $g): int {
                $this->has("{$g['length']} cm long and {$g['width']} cm wide", $p);
                $this->has('length is ' . ($g['length_percent'] > 0 ? 'increased' : 'decreased') . ' by ' . abs($g['length_percent']) . '%', $p);
                $this->has('width is ' . ($g['width_percent'] > 0 ? 'increased' : 'decreased') . ' by ' . abs($g['width_percent']) . '%', $p);
                // in millimeters, a hundredth of a side at a time
                $sides = [];
                foreach ([[$g['length'], $g['length_percent']], [$g['width'], $g['width_percent']]] as [$cm, $percent]) {
                    $mm = 10 * $cm;
                    $this->assertSame(0, $mm % 100);
                    $mm += intdiv($mm, 100) * $percent;
                    $this->assertSame(0, $mm % 10, 'a whole number of centimeters');
                    $sides[] = intdiv($mm, 10);
                }
                $new = $sides[0] * $sides[1];
                if ($g['ask'] === 'area') {
                    $this->has('area of the new rectangle', $p);
                    return $new;
                }
                $this->has('differ?', $p);
                return abs($new - $g['length'] * $g['width']);
            },
            'two_group_mean' => function (array $p, array $g): int {
                $this->has("is {$g['a']} : {$g['b']}.", $p);
                $this->assertMatchesRegularExpression('/ (is|was) ' . $g['x'] . '\b.* (is|was) ' . $g['y'] . '\b/', $p['prompt']);
                // a group of each size, three times over: add everything up
                $all = array_merge(array_fill(0, 3 * $g['a'], $g['x']), array_fill(0, 3 * $g['b'], $g['y']));
                $this->assertSame(0, array_sum($all) % count($all));
                return intdiv(array_sum($all), count($all));
            },
            'sale_then_tax' => function (array $p, array $g): int {
                $word = ['1/2' => 'half', '1/3' => 'one third', '1/4' => 'one fourth', '1/5' => 'one fifth', '2/5' => 'two fifths', '3/4' => 'three fourths', '2/3' => 'two thirds'][$g['top'] . '/' . $g['bottom']];
                $this->has('is $' . $g['price'] . '. It is on sale for ' . $word . ' off', $p);
                $this->has('sales tax of ' . $g['tax'] . '% of the sale price', $p);
                // in cents, a step at a time
                $regular = 100 * $g['price'];
                $this->assertSame(0, $regular * $g['top'] % $g['bottom']);
                $sale = $regular - intdiv($regular * $g['top'], $g['bottom']);
                $this->assertSame(0, $sale * $g['tax'] % 100);
                $tax = intdiv($sale * $g['tax'], 100);
                $this->has($g['ask'] === 'total' ? 'cost in all, with the tax?' : 'cents of sales tax are added?', $p);
                return $g['ask'] === 'total' ? $sale + $tax : $tax;
            },
            'speed_units' => function (array $p, array $g): int {
                $this->has("steady {$g['speed']} " . ($g['per_large'] === 1000 ? 'meters per second. There are 1,000 meters in a kilometer.' : 'feet per second. There are 5,280 feet in a mile.'), $p);
                // minute by minute
                if ($g['ask'] === 'distance') {
                    $this->has("in {$g['minutes']} minutes?", $p);
                    for ($gone = 0, $minute = 0; $minute < $g['minutes']; $minute++) {
                        $gone += 60 * $g['speed'];
                    }
                    $this->assertSame(0, $gone % $g['per_large']);
                    return intdiv($gone, $g['per_large']);
                }
                $this->assertMatchesRegularExpression('/to travel ' . $g['distance'] . ' (kilometers?|miles?)\?$/', $p['prompt']);
                for ($gone = 0, $minute = 0; $gone < $g['distance'] * $g['per_large']; $minute++) {
                    $gone += 60 * $g['speed'];
                }
                $this->assertSame($g['distance'] * $g['per_large'], $gone);
                return $minute;
            },
            'angle_ratio' => function (array $p, array $g): int {
                $shape = [3 => 'triangle', 4 => 'quadrilateral', 5 => 'pentagon'][$g['sides']];
                $this->has("angles of a $shape are in the ratio " . implode(' : ', $g['parts']) . '.', $p);
                $this->assertCount($g['sides'], $g['parts']);
                // cut into triangles from one corner: sides − 2 of them
                $total = 180 * ($g['sides'] - 2);
                $unit = $this->only(range(1, 180), fn(int $u): bool => array_sum($g['parts']) * $u === $total, $p['prompt']);
                $angles = array_map(fn(int $part): int => $part * $unit, $g['parts']);
                $this->assertLessThan(180, max($angles));
                if ($g['ask'] === 'largest') {
                    $this->has('is the largest angle', $p);
                    return max($angles);
                }
                $this->has('larger is the largest angle of the ' . $shape . ' than the smallest?', $p);
                return max($angles) - min($angles);
            },
            'prime_digit_sum' => function (array $p, array $g): int {
                $this->has($g['from'] === 10 ? 'two-digit prime number' : 'between ' . $g['from'] . ' and ' . ($g['to'] + 1), $p);
                $this->assertMatchesRegularExpression('/add up to ' . $g['sum'] . '\?$/', $p['prompt']);
                $found = [];
                for ($number = $g['from']; $number <= $g['to']; $number++) {
                    if (self::digitSum($number) === $g['sum'] && self::prime($number)) {
                        $found[] = $number;
                    }
                }
                $this->assertGreaterThanOrEqual(2, count($found));
                $this->has(['largest' => 'the largest', 'smallest' => 'the smallest', 'count' => 'How many'][$g['ask']], $p);
                return ['largest' => max($found), 'smallest' => min($found), 'count' => count($found)][$g['ask']];
            },
            // ---------------------------------------------------------------- Level 2
            'square_and_circle' => function (array $p, array $g): int {
                $r = $g['r'];
                $square = [[0, 0], [2 * $r, 0], [2 * $r, 2 * $r], [0, 2 * $r]];
                switch ($g['shape']) {
                    case 'circle_in_square':
                        $this->has('inside a square of side ' . 2 * $r . ' cm so that it touches all four sides', $p);
                        [$polygon, $radius, $share] = [$square, $r, 1];      // center (r, r): it reaches each side
                        break;
                    case 'square_in_circle':
                        $this->has("inside a circle of radius $r cm so that all four corners", $p);
                        [$polygon, $radius, $share] = [[[$r, 0], [0, $r], [-$r, 0], [0, -$r]], $r, 1];
                        $this->assertSame(self::squaredDistance($polygon[0], $polygon[1]), self::squaredDistance($polygon[1], $polygon[2]));
                        break;
                    case 'two_circles':
                        $this->has('is ' . 4 * $r . ' cm long and ' . 2 * $r . " cm wide. Two circles of radius $r cm", $p);
                        [$polygon, $radius, $share] = [[[0, 0], [4 * $r, 0], [4 * $r, 2 * $r], [0, 2 * $r]], $r, 2];
                        break;
                    case 'quarter':
                        $this->has('square of side ' . 2 * $r . ' cm. A quarter circle with center A is drawn inside the square from B to D', $p);
                        [$polygon, $radius, $share] = [$square, 2 * $r, 0.25];
                        break;
                    default:
                        $this->assertSame('semicircle', $g['shape']);
                        $this->has('square of side ' . 2 * $r . ' cm. A semicircle with diameter AB', $p);
                        [$polygon, $radius, $share] = [$square, $r, 0.5];
                }
                $this->has($g['shape'] === 'square_in_circle' ? 'is kπ − a square centimeters' : 'is a − kπ square centimeters', $p);
                $this->has('What is a + k?', $p);
                $a = self::twiceArea($polygon) / 2;
                $k = $share * self::circleArea($radius) / M_PI;
                $this->assertEqualsWithDelta(round($k), $k, 0.01, 'k is a whole number');
                $this->assertGreaterThan(0, $g['shape'] === 'square_in_circle' ? $k * M_PI - $a : $a - $k * M_PI);
                return (int)$a + (int)round($k);
            },
            'dice_and_numbers' => function (array $p, array $g): array {
                $this->has($g['first'] === $g['second'] ? "each with faces numbered 1 to {$g['first']}." : "one has faces numbered 1 to {$g['first']} and the other has faces numbered 1 to {$g['second']}.", $p);
                [$words, $fits] = [
                    'sum_prime' => ['the sum of the two numbers rolled is a prime number?', fn(int $x, int $y): bool => self::prime($x + $y)],
                    'product_prime' => ['the product of the two numbers rolled is a prime number?', fn(int $x, int $y): bool => self::prime($x * $y)],
                    'sum_multiple_3' => ['the sum of the two numbers rolled is a multiple of 3?', fn(int $x, int $y): bool => in_array($x + $y, range(3, 30, 3), true)],
                    'sum_multiple_4' => ['the sum of the two numbers rolled is a multiple of 4?', fn(int $x, int $y): bool => in_array($x + $y, range(4, 32, 4), true)],
                    'product_square' => ['the product of the two numbers rolled is a perfect square?', fn(int $x, int $y): bool => in_array($x * $y, array_map(fn(int $s): int => $s * $s, range(1, 12)), true)],
                    'sum_factor_24' => ['the sum of the two numbers rolled is a factor of 24?', fn(int $x, int $y): bool => in_array($x + $y, [1, 2, 3, 4, 6, 8, 12, 24], true)],
                    'product_multiple_6' => ['the product of the two numbers rolled is a multiple of 6?', fn(int $x, int $y): bool => in_array($x * $y, range(6, 150, 6), true)],
                    'no_common_factor' => ['the two numbers rolled have no common factor greater than 1?', function (int $x, int $y): bool {
                        for ($d = 2; $d <= min($x, $y); $d++) {
                            if ($x % $d === 0 && $y % $d === 0) {
                                return false;
                            }
                        }
                        return true;
                    }],
                ][$g['event']];
                $this->has('As a fraction, what is the probability that ' . $words, $p);
                $count = 0;
                for ($x = 1; $x <= $g['first']; $x++) {
                    for ($y = 1; $y <= $g['second']; $y++) {
                        $count += $fits($x, $y) ? 1 : 0;
                    }
                }
                return [$count, $g['first'] * $g['second']];
            },
            'consecutive_from_mean' => function (array $p, array $g): int {
                $this->has(($g['by'] === 'mean' ? 'The mean of ' : 'The sum of ') . $g['n'] . ' consecutive ' . ($g['even'] ? 'even' : 'odd') . ' whole numbers is ' . number_format($g['value']) . '.', $p);
                // try every first number
                $list = fn(int $first): array => range($first, $first + 2 * ($g['n'] - 1), 2);
                $first = $this->only(range(1, 400), fn(int $f): bool => ($f % 2 === 0) === $g['even']
                    && ($g['by'] === 'mean' ? array_sum($list($f)) === $g['value'] * $g['n'] : array_sum($list($f)) === $g['value']), $p['prompt']);
                $numbers = $list($first);
                $this->assertCount($g['n'], $numbers);
                if ($g['ask'] === 'product') {
                    $this->has('product of the smallest and the largest', $p);
                    return min($numbers) * max($numbers);
                }
                $this->has('What is the largest of these numbers?', $p);
                return max($numbers);
            },
            'alone_then_both' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/^\w+( A)? alone can .* in ' . $g['x'] . ' (hour|minute)s?, and \w+( B)? alone can \w+ it in ' . $g['y'] . ' (hour|minute)s?\. .*alone for ' . $g['alone'] . ' (hour|minute)s?; then /', $p['prompt']);
                // the job in x × y pieces: the first does y of them in each unit of time, the second x
                $job = $g['x'] * $g['y'];
                $done = 0;
                for ($time = 0; $done < $job; $time++) {
                    $done += $g['y'] + ($time >= $g['alone'] ? $g['x'] : 0);
                }
                $this->assertSame($job, $done, 'it ends on a whole unit of time: ' . $p['prompt']);
                $this->assertGreaterThan($g['alone'], $time);
                return $time;
            },
            'powers_of_two_and_five' => function (array $p, array $g): int {
                $this->has('the number ' . $g['two_base'] . self::sup($g['e']) . ' × ' . $g['five_base'] . self::sup($g['f']) . ($g['ask'] === 'digits' ? ' have when it is written out?' : '?'), $p);
                $this->assertContains($g['two_base'], [2, 4, 8]);
                $this->assertContains($g['five_base'], [5, 25]);
                // multiply it out
                $value = 1;
                for ($i = 0; $i < $g['e']; $i++) {
                    $value *= $g['two_base'];
                }
                for ($i = 0; $i < $g['f']; $i++) {
                    $value *= $g['five_base'];
                }
                $this->assertIsInt($value);
                $this->has($g['ask'] === 'digits' ? 'How many digits' : 'sum of the digits', $p);
                return $g['ask'] === 'digits' ? strlen((string)$value) : self::digitSum($value);
            },
            'rectangle_two_facts' => function (array $p, array $g): int {
                $word = [2 => 'twice', 3 => '3 times', 4 => '4 times'][$g['times']];
                $this->has('is ' . abs($g['extra']) . ' cm ' . ($g['extra'] > 0 ? 'more' : 'less') . " than $word its width, and the perimeter of the rectangle is {$g['perimeter']} cm.", $p);
                $width = $this->only(range(1, 300), fn(int $w): bool => 2 * ($w + $g['times'] * $w + $g['extra']) === $g['perimeter'], $p['prompt']);
                $length = $g['times'] * $width + $g['extra'];
                $this->assertGreaterThan($width, $length);
                return $length * $width;
            },
            // ---------------------------------------------------------------- Level 3
            'missing_side_area' => function (array $p, array $g): int {
                [$a, $c] = [$g['a'], $g['c']];
                $b = $this->only(range(1, 300), fn(int $leg): bool => $a * $a + $leg * $leg === $c * $c, $p['prompt']);
                switch ($g['shape']) {
                    case 'right':
                        $this->has("angle C is a right angle, AC = $a cm and AB = $c cm.", $p);
                        $corners = [[0, 0], [$a, 0], [0, $b]];                      // C, A, B
                        $this->assertSame($c * $c, self::squaredDistance($corners[1], $corners[2]));
                        break;
                    case 'rectangle':
                        $this->has("In rectangle ABCD, side AB is $a cm long and diagonal AC is $c cm long.", $p);
                        $corners = [[0, 0], [$a, 0], [$a, $b], [0, $b]];
                        $this->assertSame($c * $c, self::squaredDistance($corners[0], $corners[2]));
                        break;
                    case 'isosceles':
                        $this->has("AB = AC = $c cm and BC = " . 2 * $a . ' cm.', $p);
                        $corners = [[0, $b], [-$a, 0], [$a, 0]];                    // A, B, C
                        $this->assertSame($c * $c, self::squaredDistance($corners[0], $corners[1]));
                        $this->assertSame($c * $c, self::squaredDistance($corners[0], $corners[2]));
                        break;
                    default:
                        $this->assertSame('rhombus', $g['shape']);
                        $this->has("Each side of rhombus ABCD is $c cm long, and its diagonal AC is " . 2 * $a . ' cm long.', $p);
                        $corners = [[-$a, 0], [0, $b], [$a, 0], [0, -$b]];
                        foreach ($corners as $i => $corner) {
                            $this->assertSame($c * $c, self::squaredDistance($corner, $corners[($i + 1) % 4]));
                        }
                }
                $this->assertSame(0, self::twiceArea($corners) % 2);
                return intdiv(self::twiceArea($corners), 2);
            },
            'two_leg_trip' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/ ' . $g['d1'] . ' (miles|kilometers) at a steady ' . $g['v1'] . ' \w+ per hour, and then ' . $g['d2'] . ' (miles|kilometers) at a steady ' . $g['v2'] . ' /', $p['prompt']);
                $this->has('average speed for the whole', $p);
                $hours = 0;
                foreach ([[$g['d1'], $g['v1']], [$g['d2'], $g['v2']]] as [$distance, $speed]) {
                    $hours += $this->only(range(1, 100), fn(int $t): bool => $speed * $t === $distance, $p['prompt']);
                }
                $average = $this->only(range(1, 200), fn(int $v): bool => $v * $hours === $g['d1'] + $g['d2'], $p['prompt']);
                $this->assertNotSame($g['v1'] + $g['v2'], 2 * $average, 'not just the mean of the two speeds');
                return $average;
            },
            'three_timetables' => function (array $p, array $g): int {
                [$a, $b, $c] = $g['every'];
                $this->assertMatchesRegularExpression("/every $a minutes, \w+ of line B every $b minutes, and \w+ of line C every $c minutes\. At {$g['hour']}:00 AM, /", $p['prompt']);
                $together = fn(int $minute): bool => $minute % $a === 0 && $minute % $b === 0 && $minute % $c === 0;
                if ($g['ask'] === 'count') {
                    $this->has("From {$g['hour']}:00 AM through " . [12 => '12:00 noon', 18 => '6:00 PM', 21 => '9:00 PM'][$g['end']] . ", counting {$g['hour']}:00 AM, how many times", $p);
                    $count = 0;
                    for ($minute = 0; $minute <= ($g['end'] - $g['hour']) * 60; $minute++) {
                        $count += $together($minute) ? 1 : 0;
                    }
                    return $count;
                }
                $this->has('How many minutes after 12:00 noon is the first time in the afternoon', $p);
                $noon = (12 - $g['hour']) * 60;
                $this->assertFalse($together($noon), 'not at noon itself');
                for ($minute = $noon + 1; !$together($minute); $minute++);
                return $minute - $noon;
            },
            'mixture_to_percent' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/^A tank holds ' . $g['liters'] . ' liters? of a drink that is ' . $g['percent'] . '% ([a-z ]+)\. How many liters of (.+) must be added to make a (drink|mixture) that is ' . $g['target'] . '% \1\?$/', $p['prompt']);
                preg_match('/How many liters of (.+) must be added/', $p['prompt'], $m);
                if ($g['added'] === 0) {
                    $this->assertSame('water', $m[1]);
                } elseif ($g['added'] === 100) {
                    $this->assertStringStartsWith('pure ', $m[1]);
                } else {
                    $this->assertStringStartsWith('a drink that is ' . $g['added'] . '% ', $m[1]);
                }
                // try every number of liters: the juice in hundredths of a liter
                return $this->only(range(1, 3000), fn(int $x): bool => $g['liters'] * $g['percent'] + $x * $g['added'] === $g['target'] * ($g['liters'] + $x), $p['prompt']);
            },
            'digits_and_divisibility' => function (array $p, array $g): int {
                $subject = ['even' => 'How many even three-digit numbers', 'odd' => 'How many odd three-digit numbers', 'five' => 'How many three-digit multiples of 5'][$g['kind']];
                $clause = [
                    'different' => 'have three different digits?',
                    'without' => "do not have the digit {$g['digit']} anywhere in them?",
                    'palindrome' => 'read the same forwards and backwards?',
                    'increasing' => 'have digits that increase from left to right (like 247)?',
                ][$g['property']];
                $this->assertSame($subject . ($g['below'] < 1000 ? " less than {$g['below']} " : ' ') . $clause, $p['prompt']);
                $count = 0;
                for ($number = 100; $number <= 999; $number++) {
                    $text = (string)$number;
                    $last = (int)$text[2];
                    $divides = ['even' => in_array($last, [0, 2, 4, 6, 8], true), 'odd' => in_array($last, [1, 3, 5, 7, 9], true), 'five' => $last === 0 || $last === 5][$g['kind']];
                    $has = [
                        'different' => count(array_unique(str_split($text))) === 3,
                        'without' => !str_contains($text, (string)$g['digit']),
                        'palindrome' => strrev($text) === $text,
                        'increasing' => $text[0] < $text[1] && $text[1] < $text[2],
                    ][$g['property']];
                    $count += ($number < $g['below'] && $divides && $has) ? 1 : 0;
                }
                return $count;
            },
            'sequence_from_two_terms' => function (array $p, array $g): int {
                $ordinal = fn(int $n): string => $n . ([1 => 'st', 2 => 'nd', 3 => 'rd'][$n] ?? 'th');
                $this->has('the ' . $ordinal($g['i']) . ' term is ' . $g['ti'] . ' and the ' . $ordinal($g['j']) . ' term is ' . $g['tj'] . '.', $p);
                // try every first term and every step
                $fits = [];
                for ($first = -100; $first <= 200; $first++) {
                    for ($step = -30; $step <= 30; $step++) {
                        if ($first + ($g['i'] - 1) * $step === $g['ti'] && $first + ($g['j'] - 1) * $step === $g['tj']) {
                            $fits[] = [$first, $step];
                        }
                    }
                }
                $this->assertCount(1, $fits);
                [$first, $step] = $fits[0];
                if ($g['ask'] === 'exceed') {
                    $this->has("first term of the sequence that is greater than {$g['value']}. What is n?", $p);
                    for ($n = 1, $term = $first; $term <= $g['value']; $n++, $term += $step);
                    return $n;
                }
                $this->has("sum of the first {$g['count']} terms", $p);
                for ($sum = 0, $n = 1, $term = $first; $n <= $g['count']; $n++, $term += $step) {
                    $sum += $term;
                }
                return $sum;
            },
            // ---------------------------------------------------------------- Level 4
            'tank_and_liters' => function (array $p, array $g): int {
                $this->has("is {$g['length']} cm long, {$g['width']} cm wide and {$g['height']} cm tall. Water runs into it at a steady {$g['rate']} liter", $p);
                $this->has('One liter is 1,000 cubic centimeters.', $p);
                $floor = $g['length'] * $g['width'];
                // minute by minute, in cubic centimeters
                if ($g['ask'] === 'minutes') {
                    $this->has("is {$g['depth']} cm deep?", $p);
                    $this->assertLessThanOrEqual($g['height'], $g['depth']);
                    for ($water = 0, $minute = 0; $water < $floor * $g['depth']; $minute++) {
                        $water += 1000 * $g['rate'];
                    }
                    $this->assertSame($floor * $g['depth'], $water);
                    return $minute;
                }
                $this->has("after {$g['minutes']} minutes?", $p);
                for ($water = 0, $minute = 0; $minute < $g['minutes']; $minute++) {
                    $water += 1000 * $g['rate'];
                }
                $this->assertSame(0, $water % $floor);
                $this->assertLessThanOrEqual($g['height'], intdiv($water, $floor), 'it does not run over');
                return intdiv($water, $floor);
            },
            'two_from_a_ratio' => function (array $p, array $g): array {
                $this->has("holds {$g['total']} ", $p);
                $this->has("is {$g['a']} : {$g['b']}.", $p);
                $this->has($g['same'] ? 'are the same color?' : 'are different colors?', $p);
                $first = $this->only(range(0, $g['total']), fn(int $k): bool => $k * $g['b'] === ($g['total'] - $k) * $g['a'], $p['prompt']);
                $colors = array_merge(array_fill(0, $first, 'one'), array_fill(0, $g['total'] - $first, 'other'));
                // every ordered pair of two different things
                [$good, $all] = [0, 0];
                foreach ($colors as $i => $x) {
                    foreach ($colors as $j => $y) {
                        if ($i !== $j) {
                            $all++;
                            $good += (($x === $y) === $g['same']) ? 1 : 0;
                        }
                    }
                }
                return [$good, $all];
            },
            'lattice_figures' => function (array $p, array $g): int {
                preg_match_all('/([A-D])\((−?\d+), (−?\d+)\)/u', $p['prompt'], $m, PREG_SET_ORDER);
                $points = array_map(fn(array $one): array => [(int)str_replace('−', '-', $one[2]), (int)str_replace('−', '-', $one[3])], $m);
                $this->assertSame($g['points'], $points, 'the points on the page');
                $this->assertSame(array_slice(['A', 'B', 'C', 'D'], 0, count($points)), array_column($m, 1));
                $this->has(count($points) === 3 ? 'triangle ABC' : 'quadrilateral ABCD, in order around it,', $p);
                $this->assertGreaterThan(0, self::twiceArea($points));
                // every corner turns the same way: the figure is convex, so "in order" draws just one figure
                $turns = [];
                foreach ($points as $i => $at) {
                    $next = $points[($i + 1) % count($points)];
                    $after = $points[($i + 2) % count($points)];
                    $turns[] = ($next[0] - $at[0]) * ($after[1] - $next[1]) - ($next[1] - $at[1]) * ($after[0] - $next[0]) <=> 0;
                }
                $this->assertCount(1, array_unique($turns), $p['prompt']);
                $this->assertNotSame(0, $turns[0]);
                if ($g['ask'] === 'area') {
                    $this->has('What is the area of', $p);
                    $this->assertSame(0, self::twiceArea($points) % 2);
                    return intdiv(self::twiceArea($points), 2);
                }
                $this->has('What is the perimeter of', $p);
                $perimeter = 0;
                foreach ($points as $i => $at) {
                    $squared = self::squaredDistance($at, $points[($i + 1) % count($points)]);
                    $side = (int)round(sqrt($squared));
                    $this->assertSame($squared, $side * $side, 'a side of whole length');
                    $perimeter += $side;
                }
                return $perimeter;
            },
            'how_many_fit' => function (array $p, array $g): int {
                $count = 0;
                for ($n = 0; $n <= 3000; $n++) {
                    switch ($g['form']) {
                        case 'linear':
                            $count += ($g['a'] * $n + $g['b'] < $g['middle'] && $g['middle'] < $g['d'] * $n) ? 1 : 0;
                            break;
                        case 'roots':
                            $count += ($n * $n > $g['low'] && $n * $n < $g['high']) ? 1 : 0;
                            break;
                        default:
                            // p/q < n/bottom < r/s, with everything multiplied through
                            $count += ($g['p'] * $g['bottom'] * $g['s'] < $n * $g['q'] * $g['s'] && $n * $g['q'] * $g['s'] < $g['r'] * $g['bottom'] * $g['q']) ? 1 : 0;
                    }
                }
                $this->assertSame([
                    'linear' => fn(): string => "How many whole numbers n satisfy {$g['a']}n + {$g['b']} < {$g['middle']} < {$g['d']}n?",
                    'roots' => fn(): string => "How many whole numbers are greater than √{$g['low']} and less than √{$g['high']}?",
                    'fractions' => fn(): string => "How many whole numbers n satisfy {$g['p']}/{$g['q']} < n/{$g['bottom']} < {$g['r']}/{$g['s']}?",
                ][$g['form']](), $p['prompt']);
                return $count;
            },
            'day_of_the_week' => function (array $p, array $g): int {
                $this->has('Number the days of the week Monday = 1, Tuesday = 2, and so on up to Sunday = 7.', $p);
                $name = self::DAYS[$g['day']];
                if ($g['form'] === 'dates') {
                    // the real calendar: a year that is not a leap year in which the first date falls on that day
                    $month = fn(int $m): string => gmdate('F', gmmktime(12, 0, 0, $m, 1, 2001));
                    $this->has('In a certain year, ' . $month($g['month']) . " {$g['date']} is a $name.", $p);
                    $this->has('of ' . $month($g['last_month']) . " {$g['last_date']} of that year?", $p);
                    for ($m = $g['month']; $m < $g['last_month']; $m++) {
                        $this->has($month($m) . ' has ' . gmdate('t', gmmktime(12, 0, 0, $m, 1, 2001)) . ' days', $p);
                    }
                    $this->assertSame($g['last_month'] - $g['month'], substr_count($p['prompt'], ' has '), 'each month that is crossed, and no other');
                    $this->assertTrue(checkdate($g['last_month'], $g['last_date'], 2001));
                    $year = $this->only([2001, 2002, 2003, 2004, 2005, 2006, 2009], fn(int $y): bool => (int)gmdate('N', gmmktime(12, 0, 0, $g['month'], $g['date'], $y)) === $g['day'] + 1, $p['prompt']);
                    return (int)gmdate('N', gmmktime(12, 0, 0, $g['last_month'], $g['last_date'], $year));
                }
                if ($g['form'] === 'hours') {
                    $this->has("It is now {$g['hour']}:00 " . ($g['pm'] ? 'PM' : 'AM') . " on a $name.", $p);
                    $this->has("that it will be {$g['hours']} hours from now?", $p);
                    // 1 January 2001 was a Monday
                    $now = gmmktime($g['hour'] + ($g['pm'] ? 12 : 0), 0, 0, 1, 1 + $g['day'], 2001);
                    $this->assertSame($name, gmdate('l', $now));
                    return (int)gmdate('N', $now + 3600 * $g['hours']);
                }
                $this->assertSame('ago', $g['form']);
                $this->has("Today is a $name.", $p);
                $this->has("that it was {$g['days']} days ago?", $p);
                $day = $g['day'];
                for ($i = 0; $i < $g['days']; $i++) {
                    $day = $day === 0 ? 6 : $day - 1;
                }
                return $day + 1;
            },
            'shadows' => function (array $p, array $g): int {
                // the light, the top of the head and the tip of the shadow are in one line
                $inLine = fn(int $pole, int $person, int $away, int $shadow): bool => $away * (0 - $pole) - ($person - $pole) * ($away + $shadow) === 0;
                if ($g['form'] === 'shadow') {
                    $this->has("pole that is {$g['pole']} feet tall.", $p);
                    $this->has("who is {$g['person']} feet tall, stands on level ground {$g['away']} feet from the base", $p);
                    $this->has('shadow?', $p);
                    return $this->only(range(1, 500), fn(int $s): bool => $inLine($g['pole'], $g['person'], $g['away'], $s), $p['prompt']);
                }
                if ($g['form'] === 'pole') {
                    $this->has("who is {$g['person']} feet tall, stands on level ground {$g['away']} feet from the base", $p);
                    $this->has("a shadow {$g['shadow']} feet long. How many feet tall is the pole?", $p);
                    return $this->only(range($g['person'] + 1, 500), fn(int $h): bool => $inLine($h, $g['person'], $g['away'], $g['shadow']), $p['prompt']);
                }
                $this->assertSame('tree', $g['form']);
                $this->has("a vertical pole {$g['pole']} feet tall casts a shadow {$g['shadow']} feet long", $p);
                $this->has("tree is {$g['longer']} feet longer than the shadow of the pole. How many feet tall is the tree?", $p);
                // the sun's rays are parallel: the same slope from each top to the tip of its shadow
                return $this->only(range(1, 500), fn(int $tree): bool => $tree * $g['shadow'] === $g['pole'] * ($g['shadow'] + $g['longer']), $p['prompt']);
            },
        ], 250, 'AmcMixedPuzzles');
    }
}
