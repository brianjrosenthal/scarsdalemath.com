<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * The multi-skill problems of AMC 8–10, levels 13 to 16 (AmcMixedD): every
 * answer is worked out again another way (by trying every candidate, by
 * listing every outcome, by playing the story out, or by putting the figure
 * on coordinates and measuring), from the numbers in 'given', which must be
 * the numbers on the page.
 */
final class AmcMixedDTest extends TestCase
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

    /** A measured length, area or angle that must be a whole number. */
    private function whole(float $value, string $why): int
    {
        $this->assertEqualsWithDelta(round($value), $value, 1e-6, 'a whole number: ' . $why);
        return (int)round($value);
    }

    private static function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return abs($a);
    }

    private static function factorCount(int $number): int
    {
        $count = 0;
        for ($d = 1; $d <= $number; $d++) {
            $count += $number % $d === 0 ? 1 : 0;
        }
        return $count;
    }

    /** Twice the area of a polygon from its corners (the shoelace sum). */
    private static function twiceArea(array $corners): float
    {
        $sum = 0;
        foreach ($corners as $i => [$x, $y]) {
            [$nextX, $nextY] = $corners[($i + 1) % count($corners)];
            $sum += $x * $nextY - $nextX * $y;
        }
        return abs($sum);
    }

    /** The angle at $at between the rays to $one and to $two, in degrees. */
    private static function angle(array $at, array $one, array $two): float
    {
        [$ux, $uy] = [$one[0] - $at[0], $one[1] - $at[1]];
        [$vx, $vy] = [$two[0] - $at[0], $two[1] - $at[1]];
        return rad2deg(acos(($ux * $vx + $uy * $vy) / (hypot($ux, $uy) * hypot($vx, $vy))));
    }

    /** A regular polygon of $sides sides of length 1 from (0, 0) to (1, 0), turning left ($turn = 1) or right (−1). */
    private static function regular(int $sides, int $turn): array
    {
        $points = [[0.0, 0.0], [1.0, 0.0]];
        for ($i = 2; $i < $sides; $i++) {
            $heading = deg2rad($turn * 360 / $sides * ($i - 1));
            $points[] = [$points[$i - 1][0] + cos($heading), $points[$i - 1][1] + sin($heading)];
        }
        return $points;
    }

    /**
     * Two walkers from the two ends of a path of $length, turning at the ends: where (from the first one's end)
     * and when they are at the same place, for the first $count times, found event by event.
     */
    private static function passes(float $length, float $va, float $vb, int $count): array
    {
        [$a, $da, $b, $db, $t] = [0.0, 1, $length, -1, 0.0];
        $out = [];
        for ($guard = 0; $guard < 1000 && count($out) < $count; $guard++) {
            $wallA = ($da > 0 ? $length - $a : $a) / $va;
            $wallB = ($db > 0 ? $length - $b : $b) / $vb;
            $closing = $da * $va - $db * $vb;
            $meet = abs($closing) > 1e-12 ? ($b - $a) / $closing : INF;
            if ($meet <= 1e-9) {
                $meet = INF;
            }
            $dt = min($wallA, $wallB, $meet);
            $a += $da * $va * $dt;
            $b += $db * $vb * $dt;
            $t += $dt;
            if ($meet === $dt) {
                $out[] = [$a, $t];
            }
            if (abs($wallA - $dt) < 1e-12) {
                $da = -$da;
            }
            if (abs($wallB - $dt) < 1e-12) {
                $db = -$db;
            }
        }
        return $out;
    }

    /** Every way to choose $k of the numbers 0 to $n − 1. */
    private static function subsets(int $n, int $k): array
    {
        $out = [];
        for ($mask = 0; $mask < 1 << $n; $mask++) {
            $members = [];
            for ($i = 0; $i < $n; $i++) {
                if ($mask >> $i & 1) {
                    $members[] = $i;
                }
            }
            if (count($members) === $k) {
                $out[] = $members;
            }
        }
        return $out;
    }

    private static function unsup(string $text): string
    {
        return strtr($text, ['⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9']);
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('AmcMixedD', [
            // --------------------------------------------------------------- Level 13
            'percent_chain_back' => function (array $p, array $g): int {
                [$tops, $bottoms] = [1, 1];
                if ($g['kind'] === 'tank') {
                    $this->has(' ' . number_format($g['final']) . ' liters of water are left', $p);
                    preg_match_all('/loses (\d)\/(\d) of/', $p['prompt'], $m, PREG_SET_ORDER);
                    $read = array_map(fn(array $x): array => [(int)$x[1], (int)$x[2]], $m);
                    $this->assertSame(count($read) === 1 ? array_fill(0, 3, $read[0]) : $read, $g['lost']);
                    foreach ($g['lost'] as [$top, $bottom]) {
                        $tops *= $bottom - $top;
                        $bottoms *= $bottom;
                    }
                } else {
                    preg_match_all('/(rose|fell) by (\d+)%/', $p['prompt'], $m, PREG_SET_ORDER);
                    $this->assertSame($g['changes'], array_map(fn(array $x): int => ($x[1] === 'rose' ? 1 : -1) * (int)$x[2], $m));
                    $this->assertMatchesRegularExpression('/(was \$|there were )' . number_format($g['final']) . '[. ]/', $p['prompt']);
                    foreach ($g['changes'] as $change) {
                        $tops *= 100 + $change;
                        $bottoms *= 100;
                    }
                }
                return $this->only(range(1, 5000), fn(int $start): bool => $start * $tops === $g['final'] * $bottoms, $p['prompt']);
            },
            'digit_count_cases' => function (array $p, array $g): int {
                $this->has([3 => 'three', 4 => 'four', 5 => 'five'][$g['len']] . '-digit ', $p);
                $this->has(is_int($g['cond']) ? 'multiples of ' . $g['cond'] : 'are ' . $g['cond'], $p);
                $this->has(['palindrome' => 'palindromes are', 'increasing' => 'each digit is greater than the digit before it', 'sum' => 'digits that add up to ' . $g['sum'] . '?'][$g['kind']], $p);
                $count = 0;
                for ($number = 10 ** ($g['len'] - 1); $number < 10 ** $g['len']; $number++) {
                    $text = (string)$number;
                    $digits = str_split($text);
                    if ($g['kind'] === 'palindrome') {
                        $shape = $text === strrev($text);
                    } elseif ($g['kind'] === 'sum') {
                        $shape = array_sum($digits) === $g['sum'];
                    } else {
                        $shape = true;
                        for ($i = 1; $i < count($digits); $i++) {
                            $shape = $shape && $digits[$i] > $digits[$i - 1];
                        }
                    }
                    $rule = $g['cond'] === 'even' ? $number % 2 === 0 : ($g['cond'] === 'odd' ? $number % 2 === 1 : $number % $g['cond'] === 0);
                    $count += ($shape && $rule) ? 1 : 0;
                }
                return $count;
            },
            'lattice_polygon_area' => function (array $p, array $g): int {
                preg_match_all('/\((-?\d+), (-?\d+)\)/', str_replace('−', '-', $p['prompt']), $m, PREG_SET_ORDER);
                $points = array_map(fn(array $x): array => [(int)$x[1], (int)$x[2]], $m);
                $this->assertSame($g['points'], $points);
                $this->has([4 => 'quadrilateral', 5 => 'pentagon', 6 => 'hexagon'][count($points)], $p);
                // the sides do not cross: no two sides that are not neighbors meet
                $n = count($points);
                $side = static fn(array $a, array $b, array $c): int => ($b[0] - $a[0]) * ($c[1] - $a[1]) - ($b[1] - $a[1]) * ($c[0] - $a[0]) <=> 0;
                for ($i = 0; $i < $n; $i++) {
                    for ($j = $i + 2; $j < $n; $j++) {
                        if ($i === 0 && $j === $n - 1) {
                            continue;
                        }
                        [$a, $b, $c, $d] = [$points[$i], $points[($i + 1) % $n], $points[$j], $points[($j + 1) % $n]];
                        $this->assertFalse($side($a, $b, $c) * $side($a, $b, $d) <= 0 && $side($c, $d, $a) * $side($c, $d, $b) <= 0, 'two sides cross: ' . $p['prompt']);
                    }
                }
                return $this->whole(self::twiceArea($points) / 2, $p['prompt']);
            },
            'ratio_bag_probability' => function (array $p, array $g): array {
                $this->has('ratio ' . implode(' : ', $g['parts']), $p);
                $this->has(implode(' and ', [implode(', ', array_slice($g['colors'], 0, -1)), end($g['colors'])]), $p);
                [$kind, $value, $i, $j] = $g['info'];
                if ($kind === 'total') {
                    $this->has("A bag holds $value ", $p);
                } else {
                    $this->has("There are $value more {$g['colors'][$i]} ", $p);
                    $this->has(" than {$g['colors'][$j]} ", $p);
                }
                $unit = $this->only(range(1, 40), fn(int $u): bool => ($kind === 'total' ? $u * array_sum($g['parts']) : $u * ($g['parts'][$i] - $g['parts'][$j])) === $value, $p['prompt']);
                $bag = [];
                foreach ($g['parts'] as $color => $part) {
                    $bag = array_merge($bag, array_fill(0, $part * $unit, $color));
                }
                $target = $g['colors'][$g['target']];
                $this->has(['one' => "exactly one of them is $target?", 'same' => 'the two are the same color?', 'different' => 'the two are different colors?', 'both' => "both of them are $target?"][$g['ask']], $p);
                [$good, $all] = [0, 0];
                foreach ($bag as $x => $first) {
                    foreach ($bag as $y => $second) {
                        if ($x === $y) {
                            continue;
                        }
                        $all++;
                        $hits = ($first === $g['target'] ? 1 : 0) + ($second === $g['target'] ? 1 : 0);
                        $good += ['one' => $hits === 1, 'same' => $first === $second, 'different' => $first !== $second, 'both' => $hits === 2][$g['ask']] ? 1 : 0;
                    }
                }
                return [$good, $all];
            },
            'three_quantity_rates' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/, ' . $g['a'] . ' \w+ \w+ ' . number_format($g['b']) . ' \w+ in ' . $g['c'] . ' hours\. An order for ' . number_format($g['order']) . ' \w+ is started on ' . $g['m1'] . ' of/', $p['prompt']);
                $this->has('After ' . $g['h1'] . ' hour' . ($g['h1'] === 1 ? ',' : 's,'), $p);
                $n = abs($g['change']);
                $this->assertMatchesRegularExpression($g['change'] > 0 ? "/, $n more \\w+ joins? them\\./" : "/, $n of the \\w+ breaks? down and stops?\\./", $p['prompt']);
                // hour by hour; one machine makes b pieces of size 1/(ac) in an hour
                $left = $g['order'] * $g['a'] * $g['c'];
                $machines = $g['m1'];
                for ($hours = 0; $left > 0; $hours++) {
                    if ($hours === $g['h1']) {
                        $machines += $g['change'];
                    }
                    $this->assertGreaterThan(0, $machines);
                    $left -= $machines * $g['b'];
                }
                $this->assertSame(0, $left, 'a whole number of hours: ' . $p['prompt']);
                $this->assertGreaterThan($g['h1'], $hours);
                return $hours;
            },
            'mean_removed_added' => function (array $p, array $g): int {
                $n = $g['n'];
                $this->has("The mean of a list of $n numbers is {$g['mean']}.", $p);
                $total = $n * $g['mean'];
                if ($g['kind'] === 'ends') {
                    $this->has('If the largest number is removed, the mean of the other ' . ($n - 1) . " numbers is {$g['m1']}.", $p);
                    $this->has('If the smallest number is removed instead, the mean of the other ' . ($n - 1) . " numbers is {$g['m2']}.", $p);
                    $largest = $this->only(range(1, 1000), fn(int $x): bool => $total - $x === ($n - 1) * $g['m1'], $p['prompt']);
                    $smallest = $this->only(range(1, 1000), fn(int $x): bool => $total - $x === ($n - 1) * $g['m2'], $p['prompt']);
                    // such a list exists: the other numbers can lie between the two
                    $this->assertGreaterThan($smallest * ($n - 2), $total - $largest - $smallest);
                    $this->assertLessThan($largest * ($n - 2), $total - $largest - $smallest);
                    $this->has(['range' => 'difference between the largest number in the list and the smallest?', 'largest' => 'What is the largest number in the list?',
                        'smallest' => 'What is the smallest number in the list?', 'sum' => 'sum of the largest number in the list and the smallest?'][$g['ask']], $p);
                    return ['range' => $largest - $smallest, 'largest' => $largest, 'smallest' => $smallest, 'sum' => $largest + $smallest][$g['ask']];
                }
                $this->has('the mean of the other ' . ($n - 1) . " numbers is {$g['m1']}.", $p);
                $this->has("the mean of the $n numbers now in the list is {$g['m2']}.", $p);
                $out = $this->only(range(1, 1000), fn(int $x): bool => $total - $x === ($n - 1) * $g['m1'], $p['prompt']);
                $in = $this->only(range(1, 1000), fn(int $y): bool => $total - $out + $y === $n * $g['m2'], $p['prompt']);
                $this->has(['added' => 'What number was put in?', 'sum' => 'What is the sum of the number that was taken out and the number that was put in?', 'difference' => 'the larger minus the smaller'][$g['ask']], $p);
                return ['added' => $in, 'sum' => $out + $in, 'difference' => abs($out - $in)][$g['ask']];
            },

            // --------------------------------------------------------------- Level 14
            'chord_and_ring' => function (array $p, array $g): int {
                if ($g['kind'] === 'ring') {
                    $this->has('A chord of the larger circle is ' . $g['chord'] . ' cm long and just touches the smaller circle', $p);
                    // whatever the smaller radius: the chord lies on the line y = r, and its ends are on the larger circle
                    $found = [];
                    foreach ([1, 2.5, 7, 40] as $r) {
                        $big = hypot($g['chord'] / 2, $r);
                        $found[] = $this->whole($big * $big - $r * $r, $p['prompt']);
                    }
                    $this->assertCount(1, array_unique($found));
                    return $found[0];
                }
                $this->has('circle of radius ' . $g['radius'] . ' cm are ' . $g['chords'][0] . ' cm and ' . $g['chords'][1] . ' cm long', $p);
                $this->assertSame($g['between'], str_contains($p['prompt'], 'the center of the circle lies between them'));
                $this->assertSame(!$g['between'], str_contains($p['prompt'], 'both chords are on the same side of the center'));
                // a chord on the line y = d: its end (half the chord, d) is on the circle
                $heights = [];
                foreach ($g['chords'] as $chord) {
                    $this->assertSame(0, $chord % 2);
                    $heights[] = $this->only(range(1, $g['radius']), fn(int $d): bool => $d * $d + ($chord / 2) ** 2 == $g['radius'] ** 2, $p['prompt']);
                }
                $apart = $g['between'] ? $heights[0] + $heights[1] : abs($heights[0] - $heights[1]);
                $this->assertGreaterThan(0, $apart);
                return $apart;
            },
            'exact_purchase' => function (array $p, array $g): int {
                $price = static fn(int $cents): string => $cents < 100 ? "$cents cents" : '$' . ($cents % 100 === 0 ? intdiv($cents, 100) : sprintf('%.2f', $cents / 100));
                $this->has(' costs ' . $price($g['a']) . ' and a', $p);
                $this->has(' costs ' . $price($g['b']) . '.', $p);
                $this->has('spends exactly $' . ($g['total'] % 100 === 0 ? intdiv($g['total'], 100) : sprintf('%.2f', $g['total'] / 100)) . ' on', $p);
                $this->has('at least one of each', $p);
                $sums = [];
                for ($x = 1; $x <= 400; $x++) {
                    for ($y = 1; $y <= 400; $y++) {
                        if ($g['a'] * $x + $g['b'] * $y === $g['total']) {
                            $sums[] = $x + $y;
                        }
                    }
                }
                $this->assertGreaterThanOrEqual(3, count($sums));
                $this->has(['ways' => 'In how many different ways', 'most' => 'largest number of things', 'fewest' => 'smallest number of things'][$g['ask']], $p);
                return ['ways' => count($sums), 'most' => max($sums), 'fewest' => min($sums)][$g['ask']];
            },
            'water_in_a_box' => function (array $p, array $g): int {
                if ($g['kind'] === 'tipped') {
                    $this->has("{$g['p']} cm long, {$g['q']} cm wide and {$g['r']} cm tall", $p);
                    $this->has("on its {$g['p']} cm by {$g['q']} cm face, and the water in it is {$g['depth']} cm deep", $p);
                    $this->has("stand on its {$g['q']} cm by {$g['r']} cm face", $p);
                    $this->assertLessThan($g['r'], $g['depth']);
                    $water = $g['p'] * $g['q'] * $g['depth'];
                    // fill the box on its new base one centimeter layer at a time
                    return $this->only(range(1, $g['p'] - 1), fn(int $h): bool => $g['q'] * $g['r'] * $h === $water, $p['prompt']);
                }
                $this->has("base {$g['length']} cm by {$g['width']} cm and holds water {$g['depth']} cm deep", $p);
                $this->has("base {$g['p']} cm by {$g['q']} cm and a height of {$g['height']} cm", $p);
                $this->assertLessThan($g['length'], $g['p']);
                $this->assertLessThan($g['width'], $g['q']);
                $water = $g['length'] * $g['width'] * $g['depth'];
                // the water up to a level h is the tank up to h less the part of the block below h
                $now = $this->only(range(1, 400), fn(int $h): bool => $g['length'] * $g['width'] * $h - $g['p'] * $g['q'] * min($h, $g['height']) === $water, $p['prompt']);
                $this->assertNotSame($g['height'], $now, 'the block is clearly under water or clearly not');
                return $now;
            },
            'collapsing_sums' => function (array $p, array $g): int {
                $add = static function (array $x, array $y): array {
                    [$top, $bottom] = [$x[0] * $y[1] + $y[0] * $x[1], $x[1] * $y[1]];
                    $d = self::gcd($top, $bottom);
                    return [intdiv($top, $d), intdiv($bottom, $d)];
                };
                switch ($g['kind']) {
                    case 'unit':
                        [$a, $b] = [$g['a'], $g['b']];
                        $this->has("The sum 1/($a × " . ($a + 1) . ') + 1/(' . ($a + 1) . ' × ' . ($a + 2) . ') + ', $p);
                        $this->has("+ … + 1/($b × " . ($b + 1) . ') is equal', $p);
                        $sum = [0, 1];
                        for ($k = $a; $k <= $b; $k++) {
                            $sum = $add($sum, [1, $k * ($k + 1)]);
                        }
                        return $sum[0] + $sum[1];
                    case 'alternating':
                        $this->has('1 − 2 + 3 − 4 + 5 − 6 + … − ' . ($g['n'] - 1) . ' + ' . $g['n'] . '?', $p);
                        $sum = 0;
                        for ($k = 1; $k <= $g['n']; $k++) {
                            $sum += $k % 2 === 1 ? $k : -$k;
                        }
                        return $sum;
                    case 'squares':
                        $this->has('of ' . $g['n'] . '² − ' . ($g['n'] - 1) . '² + ', $p);
                        $this->has('+ … + 4² − 3² + 2² − 1²?', $p);
                        $this->assertSame(0, $g['n'] % 2);
                        $sum = 0;
                        for ($k = 1; $k <= $g['n']; $k++) {
                            $sum += $k % 2 === 0 ? $k * $k : -$k * $k;
                        }
                        return $sum;
                    case 'evens_odds':
                        $step = $g['step'];
                        $this->has($step === 2 ? '(2 + 4 + 6 + … + ' . number_format(2 * $g['n']) . ') − (1 + 3 + 5 + … + ' . number_format(2 * $g['n'] - 1) . ')'
                            : '(3 + 6 + 9 + … + ' . number_format(3 * $g['n']) . ') − (2 + 5 + 8 + … + ' . number_format(3 * $g['n'] - 1) . ')', $p);
                        $sum = 0;
                        for ($k = $step; $k <= $step * $g['n']; $k += $step) {
                            $sum += $k;
                        }
                        for ($k = $step - 1; $k <= $step * $g['n'] - 1; $k += $step) {
                            $sum -= $k;
                        }
                        return $sum;
                    default:
                        $this->has('(1 + 1/2) × (1 + 1/3) × (1 + 1/4) × … × (1 + 1/' . $g['n'] . ')?', $p);
                        $product = [1, 1];
                        for ($k = 2; $k <= $g['n']; $k++) {
                            [$top, $bottom] = [$product[0] * ($k + 1), $product[1] * $k];
                            $d = self::gcd($top, $bottom);
                            $product = [intdiv($top, $d), intdiv($bottom, $d)];
                        }
                        $this->assertSame(1, $product[1]);
                        return $product[0];
                }
            },
            'three_clubs' => function (array $p, array $g): int {
                [$x, $y, $z] = $g['clubs'];
                [$a, $b, $c] = $g['sizes'];
                if ($g['kind'] === 'least') {
                    $n = $g['total'];
                    $this->has("In a class of $n students, $a are in the $x club, $b are in the $y club and $c are in the $z club.", $p);
                    $this->has('smallest possible number of students who are in all three clubs?', $p);
                    // every way to fill the three circles
                    for ($all = 0; $all <= $n; $all++) {
                        for ($xy = 0; $xy <= min($a, $b) - $all; $xy++) {
                            for ($xz = 0; $xz <= $a - $all - $xy; $xz++) {
                                $onlyX = $a - $all - $xy - $xz;
                                for ($yz = 0; $yz <= min($b - $all - $xy, $c - $all - $xz); $yz++) {
                                    if ($all + $xy + $xz + $yz + $onlyX + ($b - $all - $xy - $yz) + ($c - $all - $xz - $yz) <= $n) {
                                        return $all;
                                    }
                                }
                            }
                        }
                    }
                    $this->fail('no way to fill the clubs: ' . $p['prompt']);
                }
                [$xy, $yz, $xz] = $g['pairs'];
                $this->has(" $a students are in the $x club, $b are in the $y club and $c are in the $z club. Of these, $xy are in both $x and $y, $yz are in both $y and $z, $xz are in both $x and $z, and {$g['all']} are in all three.", $p);
                $union = $a + $b + $c - $xy - $yz - $xz + $g['all'];
                $two = $xy + $yz + $xz - 3 * $g['all'];
                if ($g['ask'] === 'none') {
                    $this->has('In a grade of ' . $g['total'] . ' students,', $p);
                } else {
                    $this->assertStringNotContainsString(' ' . $g['total'] . ' students,', $p['prompt']);
                }
                $this->has(['one' => 'in exactly one of the three clubs?', 'two' => 'in exactly two of the three clubs?', 'none' => 'in none of the three clubs?', 'only' => "in the $x club and in neither of the other two?"][$g['ask']], $p);
                return ['one' => $union - $two - $g['all'], 'two' => $two, 'none' => $g['total'] - $union, 'only' => $a - $xy - $xz + $g['all']][$g['ask']];
            },
            'lowest_terms_count' => function (array $p, array $g): int {
                $n = $g['n'];
                $this->has("fractions 1/$n, 2/$n, 3/$n, …, " . ($n - 1) . "/$n.", $p);
                [$count, $sum] = [0, 0];
                for ($top = 1; $top < $n; $top++) {
                    if (self::gcd($top, $n) === 1) {
                        $count++;
                        $sum += $top;
                    }
                }
                $this->has(['count' => 'How many of these fractions are in lowest terms?', 'not' => 'are not in lowest terms?', 'sum' => 'sum of the numerators of the ones that are in lowest terms?'][$g['ask']], $p);
                return ['count' => $count, 'not' => $n - 1 - $count, 'sum' => $sum][$g['ask']];
            },

            // --------------------------------------------------------------- Level 15
            'regular_polygon_angles' => function (array $p, array $g): int {
                $this->has(substr('ABCDEFGHIJKL', 0, $g['n']) . ' is a ', $p);
                $this->has([4 => 'a square,', 5 => 'a regular pentagon,', 6 => 'a regular hexagon,', 9 => 'with 9 sides,', 10 => 'with 10 sides,', 12 => 'with 12 sides,'][$g['n']], $p);
                $this->has([3 => 'An equilateral triangle ABP is', 4 => 'A square ABPQ is', 5 => 'A regular pentagon ABPQR is'][$g['m']], $p);
                $this->has($g['inside'] ? 'drawn on side AB, inside ' : 'drawn on side AB, outside ', $p);
                $this->has('angle ' . $g['ask'] . '?', $p);
                $big = self::regular($g['n'], 1);
                $small = self::regular($g['m'], $g['inside'] ? 1 : -1);
                [$b, $c, $d, $at] = [$big[1], $big[2], $big[3], $small[2]];
                return $this->whole($g['ask'] === 'BCP' ? self::angle($c, $b, $at) : self::angle($c, $at, $d), $p['prompt']);
            },
            'complement_probability' => function (array $p, array $g): array {
                [$good, $all] = [0, 0];
                if ($g['kind'] === 'row') {
                    $n = $g['n'];
                    $this->assertStringStartsWith([5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine'][$n] . ' friends, ', $p['prompt']);
                    $this->assertSame(!$g['round'], str_contains($p['prompt'], "in a row of $n seats"));
                    $this->assertSame($g['round'], str_contains($p['prompt'], "in the $n seats around a round table"));
                    $this->assertSame($g['apart'], str_contains($p['prompt'], ' are not in seats next to each other?'));
                    $this->has('in seats next to each other?', $p);
                    // every pair of seats the two could have
                    for ($s = 0; $s < $n; $s++) {
                        for ($t = 0; $t < $n; $t++) {
                            if ($s === $t) {
                                continue;
                            }
                            $all++;
                            $next = abs($s - $t) === 1 || ($g['round'] && abs($s - $t) === $n - 1);
                            $good += $next !== $g['apart'] ? 1 : 0;
                        }
                    }
                } elseif ($g['kind'] === 'coins') {
                    $this->has('flipped ' . $g['n'] . ' times.', $p);
                    $this->has($g['none'] ? 'heads never comes up twice in a row?' : 'heads comes up at least twice in a row somewhere?', $p);
                    for ($flips = 0; $flips < 1 << $g['n']; $flips++) {
                        $all++;
                        $good += (($flips & ($flips >> 1)) === 0) === $g['none'] ? 1 : 0;
                    }
                } else {
                    $this->assertMatchesRegularExpression('/ (has|holds) ' . $g['a'] . ' [\w ]+ and ' . $g['b'] . ' [\w ]+\. ' . [3 => 'Three', 4 => 'Four'][$g['k']] . ' of them are /', $p['prompt']);
                    preg_match('/ (?:has|holds) \d+ ([\w ]+) and \d+ ([\w ]+)\./', $p['prompt'], $m);
                    $this->has($g['ask'] === 'both' ? "at least one of the {$m[1]} and at least one of the {$m[2]} are among them?" : "at least two of the {$m[2]} are among them?", $p);
                    foreach (self::subsets($g['a'] + $g['b'], $g['k']) as $chosen) {
                        $all++;
                        $second = count(array_filter($chosen, fn(int $i): bool => $i >= $g['a']));
                        $good += ($g['ask'] === 'both' ? ($second >= 1 && $second < $g['k']) : $second >= 2) ? 1 : 0;
                    }
                }
                $this->has('As a fraction, what is the probability that', $p);
                return [$good, $all];
            },
            'remainder_conditions' => function (array $p, array $g): int {
                if ($g['kind'] === 'product') {
                    $this->has('from 1 to ' . $g['limit'] . ' is n² + n a multiple of ' . $g['m'] . '?', $p);
                    $count = 0;
                    for ($n = 1; $n <= $g['limit']; $n++) {
                        $count += ($n * $n + $n) % $g['m'] === 0 ? 1 : 0;
                    }
                    return $count;
                }
                preg_match_all('/a remainder of (\d+) when it is divided by (\d+)/', $p['prompt'], $m, PREG_SET_ORDER);
                $this->assertSame($g['remainders'], array_map(fn(array $x): int => (int)$x[1], $m));
                $this->assertSame($g['moduli'], array_map(fn(array $x): int => (int)$x[2], $m));
                $fit = array_values(array_filter(range(1, 1000), function (int $x) use ($g): bool {
                    foreach ($g['moduli'] as $i => $modulus) {
                        if ($x % $modulus !== $g['remainders'][$i]) {
                            return false;
                        }
                    }
                    return true;
                }));
                $this->has(['smallest' => 'What is the smallest positive whole number that', 'largest' => 'What is the largest three-digit number that', 'count' => 'How many whole numbers from 1 to 1,000 do this?'][$g['ask']], $p);
                return ['smallest' => $fit[0], 'largest' => max(array_filter($fit, fn(int $x): bool => $x <= 999)), 'count' => count($fit)][$g['ask']];
            },
            'triangle_area_ratios' => function (array $p, array $g): int {
                $this->has('Triangle ABC has an area of ' . $g['area'] . ' square centimeters.', $p);
                // any triangle of that area will do
                $base = mt_rand(5, 30);
                [$a, $b, $c] = [[0.0, 0.0], [(float)$base, 0.0], [(float)mt_rand(-10, 25), 2 * $g['area'] / $base]];
                $cut = static fn(array $from, array $to, array $ratio): array => [
                    $from[0] + ($to[0] - $from[0]) * $ratio[0] / ($ratio[0] + $ratio[1]),
                    $from[1] + ($to[1] - $from[1]) * $ratio[0] / ($ratio[0] + $ratio[1]),
                ];
                $r = $g['ratios'];
                $text = static fn(string $name, array $ratio): string => "$name = {$ratio[0]} : {$ratio[1]}";
                if ($g['kind'] === 'corner') {
                    $this->has('D is on side AB with ' . $text('AD : DB', $r[0]) . ', and point E is on side AC with ' . $text('AE : EC', $r[1]) . '.', $p);
                    $this->has($g['ask'] === 'ADE' ? 'area of triangle ADE,' : 'area of quadrilateral BCED,', $p);
                    [$d, $e] = [$cut($a, $b, $r[0]), $cut($a, $c, $r[1])];
                    $shape = $g['ask'] === 'ADE' ? [$a, $d, $e] : [$b, $c, $e, $d];
                } elseif ($g['kind'] === 'inner') {
                    $this->has('D is on side AB with ' . $text('AD : DB', $r[0]) . ', point E is on side BC with ' . $text('BE : EC', $r[1]) . ', and point F is on side CA with ' . $text('CF : FA', $r[2]) . '.', $p);
                    $this->has('area of triangle DEF,', $p);
                    $shape = [$cut($a, $b, $r[0]), $cut($b, $c, $r[1]), $cut($c, $a, $r[2])];
                } else {
                    $this->has('D is on side BC with ' . $text('BD : DC', $r[0]) . ', and point E is on segment AD with ' . $text('AE : ED', $r[1]) . '.', $p);
                    $this->has('area of triangle ' . $g['ask'] . ',', $p);
                    $d = $cut($b, $c, $r[0]);
                    $e = $cut($a, $d, $r[1]);
                    $shape = ['BEC' => [$b, $e, $c], 'ABE' => [$a, $b, $e], 'CDE' => [$c, $d, $e]][$g['ask']];
                }
                return $this->whole(self::twiceArea($shape) / 2, $p['prompt']);
            },
            'meet_twice' => function (array $p, array $g): int {
                preg_match('/^(\w+) and (\w+) /', $p['prompt'], $who);
                if ($g['kind'] === 'two') {
                    $this->has("They first pass each other {$g['first']} meters from the end where {$who[1]} started.", $p);
                    $this->has("After both have turned around, they pass each other for the second time, {$g['second']} meters from the end where {$who[2]} started.", $p);
                    // try every length: the first meeting gives the ratio of the speeds, then walk it
                    return $this->only(range($g['first'] + 1, 4 * $g['first']), function (int $length) use ($g): bool {
                        $passes = self::passes($length, $g['first'], $length - $g['first'], 2);
                        $turned = max($length / $g['first'], $length / ($length - $g['first']));      // when the slower one turns
                        return abs($passes[0][0] - $g['first']) < 1e-6 && $passes[1][1] > $turned + 1e-9 && abs($length - $passes[1][0] - $g['second']) < 1e-6;
                    }, $p['prompt']);
                }
                if ($g['kind'] === 'ratio') {
                    $this->has('straight path ' . number_format($g['length']) . ' meters long', $p);
                    $this->has("{$who[1]} walks at {$g['va']} meters per minute and {$who[2]} at {$g['vb']} meters per minute.", $p);
                    $passes = self::passes($g['length'], $g['va'], $g['vb'], 2);
                    if ($g['ask'] === 'where') {
                        $this->has("How many meters from the end where {$who[1]} started are they when they pass each other for the second time?", $p);
                        return $this->whole($passes[1][0], $p['prompt']);
                    }
                    $this->has('How many minutes after the start do they pass each other for the second time?', $p);
                    return $this->whole($passes[1][1], $p['prompt']);
                }
                $this->has('are ' . number_format($g['apart']) . ' meters apart', $p);
                $this->has("{$who[1]} at {$g['u']} meters per minute and {$who[2]} at {$g['v']} meters per minute.", $p);
                $this->has("A dog starts beside {$who[1]} at that moment and runs back and forth between the two of them at {$g['dog']} meters per minute", $p);
                $this->assertGreaterThan(max($g['u'], $g['v']), $g['dog']);
                // leg by leg: the dog runs to the walker ahead of it, turns, and so on
                [$a, $b, $dog, $run, $toB] = [0.0, (float)$g['apart'], 0.0, 0.0, true];
                while ($b - $a > 1e-9) {
                    $time = $toB ? ($b - $dog) / ($g['dog'] + $g['v']) : ($dog - $a) / ($g['dog'] + $g['u']);
                    $a += $g['u'] * $time;
                    $b -= $g['v'] * $time;
                    $run += $g['dog'] * $time;
                    $dog = $toB ? $b : $a;
                    $toB = !$toB;
                }
                $this->assertEqualsWithDelta(round($run), $run, 1e-4);
                return (int)round($run);
            },
            'powers_compared' => function (array $p, array $g): int {
                if ($g['kind'] === 'window') {
                    $this->has("satisfy {$g['a']}ⁿ < " . number_format($g['limit']) . " < {$g['b']}ⁿ?", $p);
                    $count = 0;
                    for ($n = 1; $n <= 60; $n++) {
                        $count += (gmp_cmp(gmp_pow($g['a'], $n), $g['limit']) < 0 && gmp_cmp(gmp_pow($g['b'], $n), $g['limit']) > 0) ? 1 : 0;
                    }
                    return $count;
                }
                $plain = self::unsup($p['prompt']);
                if ($g['kind'] === 'largest') {
                    $this->assertStringContainsString($g['smallest'] ? "smallest whole number n for which n{$g['exponent']} > {$g['base']}{$g['power']}?" : "largest whole number n for which n{$g['exponent']} < {$g['base']}{$g['power']}?", $plain);
                    $target = gmp_pow($g['base'], $g['power']);
                    for ($n = 1; gmp_cmp(gmp_pow($n, $g['exponent']), $target) < 0; $n++);
                    $this->assertNotSame(0, gmp_cmp(gmp_pow($n, $g['exponent']), $target), 'never equal');
                    return $g['smallest'] ? $n : $n - 1;
                }
                $this->assertStringContainsString("satisfy {$g['low'][0]}{$g['low'][1]} < n{$g['exponent']} < {$g['high'][0]}{$g['high'][1]}?", $plain);
                [$low, $high] = [gmp_pow($g['low'][0], $g['low'][1]), gmp_pow($g['high'][0], $g['high'][1])];
                $count = 0;
                for ($n = 1; gmp_cmp($power = gmp_pow($n, $g['exponent']), $high) < 0; $n++) {
                    $count += gmp_cmp($power, $low) > 0 ? 1 : 0;
                }
                return $count;
            },

            // --------------------------------------------------------------- Level 16
            'box_diagonal_paths' => function (array $p, array $g): int {
                if ($g['kind'] === 'ant') {
                    $this->has("A closed box is {$g['dims'][0]} cm by {$g['dims'][1]} cm by {$g['dims'][2]} cm.", $p);
                    // across two faces that share an edge of length v, crossing it at a distance t along: every pair of faces, every t
                    $best = INF;
                    foreach ([[0, 1, 2], [0, 2, 1], [1, 0, 2], [1, 2, 0], [2, 0, 1], [2, 1, 0]] as [$i, $j, $k]) {
                        [$u, $v, $w] = [$g['dims'][$i], $g['dims'][$j], $g['dims'][$k]];
                        for ($step = 0; $step <= 4000; $step++) {
                            $t = $v * $step / 4000;
                            $best = min($best, hypot($u, $t) + hypot($w, $v - $t));
                        }
                    }
                    $this->assertEqualsWithDelta(round($best), $best, 1e-4, $p['prompt']);
                    return (int)round($best);
                }
                $this->has("areas of {$g['faces'][0]}, {$g['faces'][1]} and {$g['faces'][2]} square centimeters", $p);
                $faces = $g['faces'];
                sort($faces);
                $boxes = [];
                for ($a = 1; $a <= 40; $a++) {
                    for ($b = $a; $b <= 60; $b++) {
                        for ($c = $b; $c <= 80; $c++) {
                            if ([$a * $b, $a * $c, $b * $c] === $faces) {
                                $boxes[] = [$a, $b, $c];
                            }
                        }
                    }
                }
                $this->assertCount(1, $boxes, $p['prompt']);
                [$a, $b, $c] = $boxes[0];
                return $this->only(range(1, 200), fn(int $d): bool => $d * $d === $a * $a + $b * $b + $c * $c, $p['prompt']);
            },
            'restricted_committees' => function (array $p, array $g): int {
                if ($g['kind'] === 'share') {
                    $this->has("can {$g['things']} identical ", $p);
                    $this->assertSame($g['k'], preg_match_all('/\b[A-Z][a-z]+\b/', explode('shared among', $p['prompt'])[1]));
                    $this->has('each of them gets at least one', $p);
                    $ways = static function (int $left, int $children) use (&$ways): int {
                        if ($children === 1) {
                            return $left >= 1 ? 1 : 0;
                        }
                        $count = 0;
                        for ($first = 1; $first < $left; $first++) {
                            $count += $ways($left - $first, $children - 1);
                        }
                        return $count;
                    };
                    return $ways($g['things'], $g['k']);
                }
                $this->has("A committee of {$g['k']} people is to be chosen from ", $p);
                $count = 0;
                if ($g['kind'] === 'kinds' || $g['kind'] === 'chair') {
                    $this->assertMatchesRegularExpression("/chosen from {$g['a']} [\\w ]+ and {$g['b']} [\\w ]+[.,]/", $p['prompt']);
                    $this->has($g['kind'] === 'kinds' ? 'must have at least one of the ' : 'The chair must be a ', $p);
                    if ($g['kind'] === 'chair') {
                        preg_match('/and \d+ ([\w ]+), and one of its members .* The chair must be a ([\w ]+)\./', $p['prompt'], $m);
                        $this->assertSame($m[1], $m[2] . 's');
                    }
                    foreach (self::subsets($g['a'] + $g['b'], $g['k']) as $chosen) {
                        $second = count(array_filter($chosen, fn(int $i): bool => $i >= $g['a']));
                        $count += $g['kind'] === 'kinds' ? (($second >= 1 && $second < $g['k']) ? 1 : 0) : $second;   // one way for each member who may be chair
                    }
                    return $count;
                }
                $this->has("from a club of {$g['n']} members.", $p);
                $this->has($g['kind'] === 'feud' ? 'refuse to be on the committee together' : 'will be on the committee only if the other one is on it too', $p);
                foreach (self::subsets($g['n'], $g['k']) as $chosen) {
                    $pair = count(array_intersect($chosen, [0, 1]));
                    $count += ($g['kind'] === 'feud' ? $pair < 2 : $pair !== 1) ? 1 : 0;
                }
                return $count;
            },
            'weighted_average_twist' => function (array $p, array $g): int {
                if ($g['kind'] === 'mix') {
                    $this->assertMatchesRegularExpression("/the mean score of .* was {$g['x']} and the mean score of .* was {$g['y']}\\. The mean score of .* was {$g['mean']}\\. What percent of .* (are girls|are in the afternoon class|are seventh graders)\\?$/", $p['prompt']);
                    preg_match('/mean score of (.*) was \d+ and the mean score of (.*) was \d+\./', $p['prompt'], $m);
                    $this->assertMatchesRegularExpression('/(girls|afternoon|seventh)/', $m[2]);
                    // every percent that the second group could be
                    return $this->only(range(1, 99), fn(int $pc): bool => $g['x'] * (100 - $pc) + $g['y'] * $pc === 100 * $g['mean'], $p['prompt']);
                }
                if ($g['kind'] === 'streak') {
                    $this->has("has made {$g['made']} of {$g['tried']} ", $p);
                    $this->has("to be exactly {$g['target']}%?", $p);
                    $this->assertLessThan($g['target'] * $g['tried'], 100 * $g['made']);
                    // one shot at a time
                    for ($more = 0; 100 * ($g['made'] + $more) < $g['target'] * ($g['tried'] + $more); $more++);
                    $this->assertSame(100 * ($g['made'] + $more), $g['target'] * ($g['tried'] + $more), 'the rate is reached exactly: ' . $p['prompt']);
                    return $more;
                }
                $this->has("are {$g['before']}% water by weight. A crate of {$g['weight']} kilograms", $p);
                $this->has("are {$g['after']}% water by weight;", $p);
                $this->assertSame($g['lost'], str_contains($p['prompt'], 'How many kilograms of water have been lost?'));
                $this->assertSame(!$g['lost'], str_contains($p['prompt'], ' weigh now?'));
                // the part that is not water weighs the same before and after
                $now = $this->only(range(1, $g['weight']), fn(int $w): bool => $w * (100 - $g['after']) === $g['weight'] * (100 - $g['before']), $p['prompt']);
                return $g['lost'] ? $g['weight'] - $now : $now;
            },
            'lines_and_triangle' => function (array $p, array $g): int {
                $text = str_replace('−', '-', $p['prompt']);
                if ($g['kind'] === 'reflect') {
                    $this->assertSame(1, preg_match('/^P is the point \((-?\d+), (-?\d+)\)\. Q is the reflection of P in the line y = x, and R is the reflection of P in (the x-axis|the y-axis|the line x = (-?\d+))\./', $text, $m));
                    $point = [(int)$m[1], (int)$m[2]];
                    $this->assertSame($g['p'], $point);
                    $this->assertSame($g['mirror'], ['the x-axis' => 'x', 'the y-axis' => 'y'][$m[3]] ?? 'v');
                    // the mirror image of a point in the line through two points
                    $mirror = static function (array $q, array $from, array $to): array {
                        [$dx, $dy] = [$to[0] - $from[0], $to[1] - $from[1]];
                        $along = (($q[0] - $from[0]) * $dx + ($q[1] - $from[1]) * $dy) / ($dx * $dx + $dy * $dy);
                        return [2 * ($from[0] + $along * $dx) - $q[0], 2 * ($from[1] + $along * $dy) - $q[1]];
                    };
                    $c = isset($m[4]) ? (int)$m[4] : 0;
                    if ($g['mirror'] === 'v') {
                        $this->assertSame($g['c'], $c);
                    }
                    $second = ['x' => [[0, 0], [1, 0]], 'y' => [[0, 0], [0, 1]], 'v' => [[$c, 0], [$c, 1]]][$g['mirror']];
                    return $this->whole(self::twiceArea([$point, $mirror($point, [0, 0], [1, 1]), $mirror($point, $second[0], $second[1])]) / 2, $p['prompt']);
                }
                $this->assertSame(2, preg_match_all('/(\d*)x ([+-]) (\d*)y = (-?\d+)/', $text, $m, PREG_SET_ORDER), $p['prompt']);
                $this->assertSame(1, preg_match('/^The lines \d*x [+-] \d*y = -?\d+ and \d*x [+-] \d*y = -?\d+ cross each other/', $text));
                $this->has("enclosed by the two lines and the {$g['axis']}-axis?", $p);
                $this->has("each of them crosses the {$g['axis']}-axis.", $p);
                $lines = array_map(static fn(array $x): array => [(int)($x[1] === '' ? 1 : $x[1]), ($x[2] === '-' ? -1 : 1) * (int)($x[3] === '' ? 1 : $x[3]), (int)$x[4]], $m);
                [[$a1, $b1, $c1], [$a2, $b2, $c2]] = $lines;
                $det = $a1 * $b2 - $a2 * $b1;
                $this->assertNotSame(0, $det, 'the lines are not parallel');
                $apex = [($c1 * $b2 - $c2 * $b1) / $det, ($a1 * $c2 - $a2 * $c1) / $det];
                $feet = array_map(static fn(array $line): array => $g['axis'] === 'x' ? [$line[2] / $line[0], 0] : [0, $line[2] / $line[1]], $lines);
                $area = $this->whole(self::twiceArea([$apex, $feet[0], $feet[1]]) / 2, $p['prompt']);
                $this->assertGreaterThan(0, $area);
                return $area;
            },
            'factor_count_puzzles' => function (array $p, array $g): int {
                if ($g['kind'] === 'exactly') {
                    $this->has("from 1 to {$g['limit']} have exactly {$g['k']} positive factors?", $p);
                    $count = 0;
                    for ($n = 1; $n <= $g['limit']; $n++) {
                        $count += self::factorCount($n) === $g['k'] ? 1 : 0;
                    }
                    return $count;
                }
                if ($g['kind'] === 'smallest') {
                    $this->has("smallest positive whole number that has exactly {$g['k']} positive factors?", $p);
                    for ($n = 1; self::factorCount($n) !== $g['k']; $n++);
                    return $n;
                }
                $n = $g['number'];
                $count = 0;
                if ($g['kind'] === 'lcm') {
                    $this->has('least common multiple of ' . number_format($n) . ', if (1, ' . number_format($n) . ') and (' . number_format($n) . ', 1) are counted as two different pairs?', $p);
                    $factors = array_values(array_filter(range(1, $n), fn(int $d): bool => $n % $d === 0));
                    foreach ($factors as $a) {
                        foreach ($factors as $b) {
                            for ($multiple = $a; $multiple % $b !== 0; $multiple += $a);
                            $count += $multiple === $n ? 1 : 0;
                        }
                    }
                    return $count;
                }
                $this->has('positive factors of ' . number_format($n) . " are not multiples of {$g['divisor']}?", $p);
                $this->assertSame(0, $n % $g['divisor']);
                for ($d = 1; $d <= $n; $d++) {
                    $count += ($n % $d === 0 && $d % $g['divisor'] !== 0) ? 1 : 0;
                }
                return $count;
            },
            'clock_calendar_cycles' => function (array $p, array $g): int {
                if ($g['kind'] === 'clock') {
                    $this->has(($g['gains'] ? 'gains' : 'loses') . ' exactly ' . $g['gain'] . ($g['gain'] === 1 ? ' minute' : ' minutes') . ' every ' . ($g['perHour'] ? 'hour,' : 'day,'), $p);
                    $this->has('it shows 12 hours', $p);
                    // minute by minute (a gain each hour) or hour by hour (a gain each day): how far the clock is from the right time
                    [$perDay, $cycle] = $g['perHour'] ? [1440, 720 * 60] : [24, 720 * 24];
                    $off = 0;
                    for ($steps = 1; ; $steps++) {
                        $off = ($off + ($g['gains'] ? 1 : -1) * $g['gain'] + $cycle) % $cycle;
                        if ($off === 0) {
                            break;
                        }
                    }
                    $this->assertSame(0, $steps % $perDay, 'a whole number of days: ' . $p['prompt']);
                    return intdiv($steps, $perDay);
                }
                if ($g['kind'] === 'coincide') {
                    [$a, $b, $c] = $g['every'];
                    $this->has(" every $a days, ", $p);
                    $this->has(" every $b days and ", $p);
                    $this->has(" every $c days. Today is a {$g['day']}, and ", $p);
                    $this->has("all three on a {$g['day']}?", $p);
                    for ($day = 1; $day % $a !== 0 || $day % $b !== 0 || $day % $c !== 0 || $day % 7 !== 0; $day++);
                    return $day;
                }
                $this->has("In {$g['year']}, {$g['month']} {$g['date']} is a {$g['weekday']}.", $p);
                $this->has("In what year is {$g['month']} {$g['date']} next a {$g['weekday']}?", $p);
                $this->assertSame($g['weekday'], (new DateTimeImmutable("{$g['month']} {$g['date']}, {$g['year']}"))->format('l'), 'the real calendar: ' . $p['prompt']);
                for ($year = $g['year'] + 1; (new DateTimeImmutable("{$g['month']} {$g['date']}, $year"))->format('l') !== $g['weekday']; $year++);
                $this->assertLessThan(2100, $year);
                return $year;
            },
        ], 250, 'AmcMixedPuzzles');
    }
}
