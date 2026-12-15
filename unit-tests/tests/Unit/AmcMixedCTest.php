<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * The multi-skill problems of levels 9 to 12 of AMC 8–10 (AmcMixedC): every
 * answer is worked out again another way (figures put on coordinates and
 * measured, every outcome or arrangement listed, stories played out step by
 * step, solids built from unit cubes), from the numbers in 'given', which
 * must be the numbers on the page.
 */
final class AmcMixedCTest extends TestCase
{
    use MixedSkillsChecks;

    /** @var array<int,array> what five different numbers with a total can be */
    private array $fives = [];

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

    private function whole(int $top, int $bottom, array $p): int
    {
        $this->assertSame(0, $top % $bottom, 'a whole number: ' . $p['prompt']);
        return intdiv($top, $bottom);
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

    /** The angle at $q between the rays to $p and to $r, in degrees. */
    private static function angle(array $p, array $q, array $r): float
    {
        $a = atan2($p[1] - $q[1], $p[0] - $q[0]);
        $b = atan2($r[1] - $q[1], $r[0] - $q[0]);
        $d = fmod(abs(rad2deg($a - $b)), 360.0);
        return min($d, 360.0 - $d);
    }

    private function degrees(float $angle, array $p): int
    {
        $this->assertEqualsWithDelta(round($angle), $angle, 1e-6, 'a whole number of degrees: ' . $p['prompt']);
        return (int)round($angle);
    }

    /** How many faces of one cube of a solid of unit cubes ("x,y,z" => true) no other cube covers. */
    private static function open(array $cubes, string $key): int
    {
        $faces = 0;
        [$x, $y, $z] = array_map('intval', explode(',', $key));
        foreach ([[1, 0, 0], [-1, 0, 0], [0, 1, 0], [0, -1, 0], [0, 0, 1], [0, 0, -1]] as [$dx, $dy, $dz]) {
            $faces += isset($cubes[($x + $dx) . ',' . ($y + $dy) . ',' . ($z + $dz)]) ? 0 : 1;
        }
        return $faces;
    }

    /** The surface area of a solid of unit cubes. */
    private static function surface(array $cubes): int
    {
        $faces = 0;
        foreach (array_keys($cubes) as $key) {
            $faces += self::open($cubes, (string)$key);
        }
        return $faces;
    }

    private static function block(int $a, int $b, int $c): array
    {
        $cubes = [];
        for ($x = 0; $x < $a; $x++) {
            for ($y = 0; $y < $b; $y++) {
                for ($z = 0; $z < $c; $z++) {
                    $cubes["$x,$y,$z"] = true;
                }
            }
        }
        return $cubes;
    }

    private static function sup(string $text): string
    {
        return strtr($text, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹', '+' => '⁺']);
    }

    /** Every order of 0 .. n − 1. */
    private static function orders(int $n): iterable
    {
        $go = static function (array $done, array $left) use (&$go): iterable {
            if ($left === []) {
                yield $done;
                return;
            }
            foreach ($left as $i => $item) {
                $rest = $left;
                unset($rest[$i]);
                yield from $go([...$done, $item], $rest);
            }
        };
        yield from $go([], range(0, $n - 1));
    }

    /** All the ways five different positive whole numbers can have this total: what the median and the greatest can be. */
    private function fivesOf(int $total): array
    {
        if (!isset($this->fives[$total])) {
            $top = ['median' => 0, 'greatest' => [], 'median with greatest' => []];
            for ($a = 1; 5 * $a < $total; $a++) {
                for ($b = $a + 1; $a + 4 * $b < $total; $b++) {
                    for ($c = $b + 1; $a + $b + 3 * $c < $total; $c++) {
                        for ($d = $c + 1; ($e = $total - $a - $b - $c - $d) > $d; $d++) {
                            $top['median'] = max($top['median'], $c);
                            $top['greatest'][$c] = max($top['greatest'][$c] ?? 0, $e);
                            $top['median with greatest'][$e] = max($top['median with greatest'][$e] ?? 0, $c);
                        }
                    }
                }
            }
            $this->fives[$total] = $top;
        }
        return $this->fives[$total];
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('AmcMixedC', [
            // ---------------------------------------------------------------- Level 9
            'shaded_percent' => function (array $p, array $g): int {
                $this->has($g['ask'] . ' ', $p);
                if ($g['figure'] === 'square') {
                    [$s, $a] = [$g['side'], $g['cut']];
                    $this->has("sides $s cm long", $p);
                    $this->has("DS = $a cm", $p);
                    // A, B, C, D = (0, 0), (s, 0), (s, s), (0, s): measure PQRS
                    $part = self::twiceArea([[$a, 0], [$s, $a], [$s - $a, $s], [0, $s - $a]]);
                    $all = self::twiceArea([[0, 0], [$s, 0], [$s, $s], [0, $s]]);
                } else {
                    [$w, $h, $n] = [$g['w'], $g['h'], $g['n']];
                    $this->has("AB = $w cm and BC = $h cm", $p);
                    $this->has("BN = $n cm", $p);
                    // every length doubled, so that M is a lattice point: D, M, N
                    $part = self::twiceArea([[0, 2 * $h], [$w, 0], [2 * $w, 2 * $n]]);
                    $all = self::twiceArea([[0, 0], [2 * $w, 0], [2 * $w, 2 * $h], [0, 2 * $h]]);
                }
                return $this->whole(100 * ($g['ask'] === 'inside' ? $part : $all - $part), $all, $p);
            },
            'at_least_one_of_three' => function (array $p, array $g): array {
                foreach ($g['p'] as [$top, $bottom]) {
                    $this->has("with probability $top/$bottom", $p);
                }
                $this->assertSame($g['ask'] === 'failure', (bool)preg_match('/the three (misses|fails)/', $p['prompt']));
                // every equally likely outcome: each person draws one of "bottom" tickets, and the first "top" of them are a success
                [$good, $all] = [0, 0];
                for ($i = 0; $i < $g['p'][0][1]; $i++) {
                    for ($j = 0; $j < $g['p'][1][1]; $j++) {
                        for ($k = 0; $k < $g['p'][2][1]; $k++) {
                            $successes = (int)($i < $g['p'][0][0]) + (int)($j < $g['p'][1][0]) + (int)($k < $g['p'][2][0]);
                            $good += ($g['ask'] === 'success' ? $successes >= 1 : $successes <= 2) ? 1 : 0;
                            $all++;
                        }
                    }
                }
                return [$good, $all];
            },
            'consecutive_sums' => function (array $p, array $g): int {
                $this->has("from {$g['from']} to {$g['to']} ", $p);
                $this->has("sums of {$g['k']} consecutive", $p);
                $sums = [];
                for ($first = 1; $first <= $g['to']; $first++) {
                    $sums[array_sum(range($first, $first + $g['k'] - 1))] = true;
                }
                $count = 0;
                for ($v = $g['from']; $v <= $g['to']; $v++) {
                    $count += isset($sums[$v]) ? 1 : 0;
                }
                return $count;
            },
            'pipe_opened_late' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/in ' . $g['together'] . ' hours?\. .* alone would fill it in ' . $g['known'] . ' hours?\. .* runs alone for ' . $g['alone'] . ' hours?\./', $p['prompt']);
                // the second pipe's time alone, by trying every whole number of hours
                $other = $this->only(range(1, 600), fn(int $o): bool => $g['together'] * ($g['known'] + $o) === $g['known'] * $o, $p['prompt']);
                // the tank holds 60 × known × other parts: in a minute the first pipe adds "other" parts and the second "known"
                $full = 60 * $g['known'] * $other;
                $filled = 60 * $g['alone'] * $g['known'];
                $this->assertLessThan($full, $filled, $p['prompt']);
                for ($minutes = 0; $filled < $full; $minutes++) {
                    $filled += $g['known'] + $other;
                }
                $this->assertSame($full, $filled, 'full at a whole minute: ' . $p['prompt']);
                return $minutes;
            },
            'triangle_on_the_grid' => function (array $p, array $g): int {
                preg_match_all('/\((\d+), (\d+)\)/', $p['prompt'], $m, PREG_SET_ORDER);
                $corners = array_map(static fn(array $x): array => [(int)$x[1], (int)$x[2]], $m);
                $this->assertSame($g['corners'], $corners);
                $this->assertGreaterThan(0, self::twiceArea($corners), 'a real triangle');
                $perimeter = 0;
                foreach ($corners as $i => [$x, $y]) {
                    [$nx, $ny] = $corners[($i + 1) % 3];
                    $square = ($x - $nx) ** 2 + ($y - $ny) ** 2;
                    $side = (int)round(sqrt($square));
                    $this->assertSame($square, $side * $side, 'a side of whole length: ' . $p['prompt']);
                    $perimeter += $side;
                }
                return $perimeter;
            },
            'row_with_two_rules' => function (array $p, array $g): int {
                $this->has("the {$g['n']} friends", $p);
                $this->has(['Four', 'Five', 'Six', 'Seven'][$g['n'] - 4] . ' friends', $p);
                $this->assertSame($g['rule'] % 2 === 1, str_contains($p['prompt'], ' not '));
                $this->assertSame($g['rule'] >= 2, str_contains($p['prompt'], ' end'));
                // friends 0, 1 and 2 are the ones named, in the order they are named
                $count = 0;
                foreach (self::orders($g['n']) as $row) {
                    $at = array_flip($row);
                    $ends = $at[0] === 0 || $at[0] === $g['n'] - 1;
                    $count += [
                        abs($at[0] - $at[1]) === 1,
                        abs($at[0] - $at[1]) !== 1,
                        $ends && abs($at[1] - $at[2]) === 1,
                        !$ends && abs($at[1] - $at[2]) === 1,
                    ][$g['rule']] ? 1 : 0;
                }
                return $count;
            },
            // ---------------------------------------------------------------- Level 10
            'two_cylinders' => function (array $p, array $g): int {
                [$a, $b] = $g['radii'];
                $this->has("in the ratio $a : $b", $p);
                // cylinders with radii a and b: a volume is radius × radius × height (times π, which is in both)
                if ($g['ask'] === 'height') {
                    $this->has("A is {$g['tall']} cm tall", $p);
                    $this->has('hold the same amount', $p);
                    return $this->only(range(1, 2000), fn(int $tall): bool => $a * $a * $g['tall'] === $b * $b * $tall, $p['prompt']);
                }
                [$c, $d] = $g['heights'];
                $this->has($c === $d ? 'equally tall' : "are in the ratio $c : $d", $p);
                $this->has('A holds ' . number_format($g['holds']) . ' milliliters', $p);
                return $this->only(range(1, 6000), fn(int $holds): bool => $holds * ($a * $a * $c) === $g['holds'] * ($b * $b * $d), $p['prompt']);
            },
            'survey_in_percents' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/survey of ' . $g['total'] . ' \w+, ' . $g['first'] . '% .*, ' . $g['second'] . '% .*, and ' . $g['neither'] . '% \w+ neither\./', $p['prompt']);
                $first = $this->whole($g['total'] * $g['first'], 100, $p);
                $second = $this->whole($g['total'] * $g['second'], 100, $p);
                $neither = $this->whole($g['total'] * $g['neither'], 100, $p);
                // try every number of people in both
                $both = $this->only(range(0, $g['total']), fn(int $b): bool => ($first - $b) + ($second - $b) + $b + $neither === $g['total'], $p['prompt']);
                $this->assertGreaterThan(0, $both);
                $this->assertLessThan(min($first, $second), $both);
                $this->assertSame($g['ask'], str_contains($p['prompt'], 'both?') ? 0 : (str_contains($p['prompt'], 'but not') ? 1 : 2));
                $this->assertSame($g['ask'] === 2, str_contains($p['prompt'], 'exactly one of the two?'));
                return [$both, $first - $both, $first + $second - 2 * $both][$g['ask']];
            },
            'three_digit_multiples' => function (array $p, array $g): int {
                $this->has("multiples of {$g['m']}", $p);
                $this->has(['palindrome' => 'palindromes', 'even' => 'no odd digit', 'odd' => 'no even digit', 'different' => 'three different digits', 'sum' => "add up to {$g['sum']}?"][$g['property']], $p);
                $count = 0;
                for ($a = 1; $a <= 9; $a++) {
                    for ($b = 0; $b <= 9; $b++) {
                        for ($c = 0; $c <= 9; $c++) {
                            $has = [
                                'palindrome' => $a === $c,
                                'even' => $a % 2 === 0 && $b % 2 === 0 && $c % 2 === 0,
                                'odd' => $a % 2 === 1 && $b % 2 === 1 && $c % 2 === 1,
                                'different' => count(array_unique([$a, $b, $c])) === 3,
                                'sum' => $a + $b + $c === $g['sum'],
                            ][$g['property']];
                            $count += $has && (100 * $a + 10 * $b + $c) % $g['m'] === 0 ? 1 : 0;
                        }
                    }
                }
                return $count;
            },
            'digits_that_repeat' => function (array $p, array $g): int {
                $list = $g['start'];
                $this->has(count($list) === 1 ? "starts with {$list[0]}." : "starts {$list[0]}, {$list[1]}.", $p);
                $this->has(['times' => "units digit of {$g['k']} times the digit", 'more' => "units digit of {$g['k']} more than twice", 'product' => 'product of the two digits before it'][$g['rule']], $p);
                $this->assertMatchesRegularExpression($g['ask'] === 'sum' ? '/sum of the first ' . $g['n'] . ' digits/' : '/the ' . $g['n'] . '(st|nd|rd|th) digit/', $p['prompt']);
                // write the whole list out
                while (count($list) < $g['n']) {
                    $last = $list[count($list) - 1];
                    $list[] = match ($g['rule']) {
                        'times' => (int)substr((string)($g['k'] * $last), -1),
                        'more' => (int)substr((string)($last + $last + $g['k']), -1),
                        'product' => (int)substr((string)($last * $list[count($list) - 2]), -1),
                    };
                }
                return $g['ask'] === 'sum' ? array_sum($list) : $list[$g['n'] - 1];
            },
            'cut_by_a_parallel' => function (array $p, array $g): int {
                [$ratioP, $ratioQ] = $g['ratio'];
                $this->has("AD : DB = $ratioP : $ratioQ.", $p);
                $this->has(['triangle ABC is', 'triangle ADE is', 'quadrilateral DBCE is'][$g['ask']] . " {$g['known']} square", $p);
                // a triangle of this shape on the grid, and the points D and E
                $s = $ratioP + $ratioQ;
                [$a, $b, $c, $d, $e] = [[0, 0], [3 * $s, 0], [$s, 2 * $s], [3 * $ratioP, 0], [$ratioP, 2 * $ratioP]];
                $this->assertSame(0, ($e[0] - $d[0]) * ($c[1] - $b[1]) - ($e[1] - $d[1]) * ($c[0] - $b[0]), 'DE is parallel to BC');
                $this->assertSame($d[0] * $ratioQ, ($b[0] - $d[0]) * $ratioP, 'AD : DB');
                $this->assertSame(0, $e[0] * $c[1] - $e[1] * $c[0], 'E is on AC');
                $areas = [self::twiceArea([$a, $b, $c]), self::twiceArea([$a, $d, $e]), self::twiceArea([$d, $b, $c, $e])];
                $asked = $areas[[2, 2, 0][$g['ask']]];
                return $this->whole($g['known'] * $asked, $areas[$g['ask']], $p);
            },
            'tickets_as_a_percent' => function (array $p, array $g): int {
                $this->has('sold ' . number_format($g['tickets']) . ' tickets for a total of $' . number_format($g['money']) . '.', $p);
                $this->has('adult ticket cost $' . $g['adult'] . ' and a child ticket cost $' . $g['child'] . '.', $p);
                $this->has("from {$g['ask']} tickets", $p);
                $adults = $this->only(range(0, $g['tickets']), fn(int $x): bool => $g['adult'] * $x + $g['child'] * ($g['tickets'] - $x) === $g['money'], $p['prompt']);
                $from = $g['ask'] === 'adult' ? $g['adult'] * $adults : $g['child'] * ($g['tickets'] - $adults);
                return $this->whole(100 * $from, $g['money'], $p);
            },
            // ---------------------------------------------------------------- Level 11
            'right_triangle_in_a_circle' => function (array $p, array $g): int {
                // The corners (0, 0), (2a, 0), (0, 2b) (every length doubled) and, for the rectangle, (2a, 2b): the point (a, b) is
                // as far from each of them as from the others, so it is the center, and that distance is twice the radius.
                $fourTimesRadiusSquared = function (int $a, int $b): int {
                    $squares = [];
                    foreach ([[0, 0], [2 * $a, 0], [0, 2 * $b], [2 * $a, 2 * $b]] as [$x, $y]) {
                        $squares[($x - $a) ** 2 + ($y - $b) ** 2] = true;
                    }
                    $this->assertCount(1, $squares);
                    return array_key_first($squares);
                };
                if ($g['ask'] === 0) {
                    $this->has("legs are {$g['a']} cm and {$g['b']} cm long", $p);
                    return $this->whole($fourTimesRadiusSquared($g['a'], $g['b']), 4, $p);
                }
                $this->has("circle is {$g['k']}π square", $p);
                $this->has("is {$g['a']} cm long", $p);
                $b = $this->only(range(1, 300), fn(int $b): bool => $fourTimesRadiusSquared($g['a'], $b) === 4 * $g['k'], $p['prompt']);
                $this->assertSame($g['ask'] === 1, str_contains($p['prompt'], 'area of the triangle'));
                $this->assertSame($g['ask'] === 2, str_contains($p['prompt'], 'perimeter of the rectangle'));
                return $g['ask'] === 1 ? $this->whole($g['a'] * $b, 2, $p) : 2 * ($g['a'] + $b);
            },
            'two_numbers_chosen' => function (array $p, array $g): array {
                $this->has("whole numbers 1 to {$g['n']}.", $p);
                $this->has(['sum even' => 'sum is even', 'product even' => 'product is even', 'product 3' => 'product is a multiple of 3', 'sum 3' => 'sum is a multiple of 3', 'apart' => "differ by more than {$g['k']}?"][$g['ask']], $p);
                [$good, $all] = [0, 0];
                for ($i = 1; $i <= $g['n']; $i++) {
                    for ($j = $i + 1; $j <= $g['n']; $j++) {
                        $all++;
                        $good += [
                            'sum even' => ($i + $j) % 2 === 0,
                            'product even' => $i * $j % 2 === 0,
                            'product 3' => $i * $j % 3 === 0,
                            'sum 3' => ($i + $j) % 3 === 0,
                            'apart' => $j - $i > $g['k'],
                        ][$g['ask']] ? 1 : 0;
                    }
                }
                return [$good, $all];
            },
            'five_different_numbers' => function (array $p, array $g): int {
                $this->has("have a mean of {$g['mean']}", $p);
                $top = $this->fivesOf(5 * $g['mean']);
                if ($g['ask'] === 'median') {
                    $this->has("mean of {$g['mean']}. What is the largest possible value of their median?", $p);
                    return $top['median'];
                }
                $this->has($g['ask'] === 'greatest' ? "and a median of {$g['known']}. What is the largest possible value of the greatest" : "the greatest of them is {$g['known']}. What is the largest possible value of their median", $p);
                $this->assertArrayHasKey($g['known'], $top[$g['ask']], 'it can happen: ' . $p['prompt']);
                return $top[$g['ask']][$g['known']];
            },
            'exponent_equation' => function (array $p, array $g): int {
                if ($g['form'] === 'product') {
                    [$first, $second, $third] = array_map('strval', $g['bases']);
                    $this->assertSame($first . 'ⁿ × ' . $second . 'ⁿ' . self::sup('+' . $g['more']) . ' = ' . $third . self::sup((string)$g['power']) . '. What is n?', $p['prompt']);
                    $right = bcpow($third, (string)$g['power']);
                    return $this->only(range(0, 60), fn(int $n): bool => bcmul(bcpow($first, (string)$n), bcpow($second, (string)($n + $g['more']))) === $right, $p['prompt']);
                }
                $base = (string)$g['base'];
                $this->assertSame($base . 'ⁿ' . self::sup('+' . $g['more']) . ($g['form'] === 'sum' ? ' + ' : ' − ') . $base . 'ⁿ = ' . number_format($g['value']) . '. What is n?', $p['prompt']);
                return $this->only(range(0, 60), function (int $n) use ($g, $base): bool {
                    [$big, $small] = [bcpow($base, (string)($n + $g['more'])), bcpow($base, (string)$n)];
                    return ($g['form'] === 'sum' ? bcadd($big, $small) : bcsub($big, $small)) === (string)$g['value'];
                }, $p['prompt']);
            },
            'hands_of_a_clock' => function (array $p, array $g): int {
                $this->has("minutes after {$g['hour']} o'clock, and before " . ($g['hour'] % 12 + 1) . " o'clock", $p);
                $this->has("exactly {$g['angle']}°.", $p);
                $this->assertGreaterThan(0, $g['angle']);
                $this->assertLessThanOrEqual(180, $g['angle']);
                // where each hand points at every whole minute of the hour, in degrees from the 12
                return $this->only(range(0, 59), function (int $m) use ($g): bool {
                    $hourHand = 30.0 * ($g['hour'] % 12) + 0.5 * $m;
                    $minuteHand = 6.0 * $m;
                    $between = abs($hourHand - $minuteHand);
                    return abs(min($between, 360.0 - $between) - $g['angle']) < 1e-9;
                }, $p['prompt']);
            },
            'paths_and_a_point' => function (array $p, array $g): int {
                [$a, $b] = $g['to'];
                [$c, $d] = $g['point'];
                $this->has("from (0, 0) to ($a, $b),", $p);
                $this->has("the point ($c, $d)", $p);
                $this->assertSame($g['ask'] === 'avoid', str_contains($p['prompt'], 'do not pass through'));
                // walk every path
                $walk = function (int $x, int $y, bool $met) use (&$walk, $a, $b, $c, $d, $g): int {
                    $met = $met || ($x === $c && $y === $d);
                    if ($x === $a && $y === $b) {
                        return $met === ($g['ask'] === 'through') ? 1 : 0;
                    }
                    return ($x < $a ? $walk($x + 1, $y, $met) : 0) + ($y < $b ? $walk($x, $y + 1, $met) : 0);
                };
                return $walk(0, 0, false);
            },
            // ---------------------------------------------------------------- Level 12
            'solids_of_cubes' => function (array $p, array $g): int {
                // build the solid from unit cubes and count the faces that no other cube covers
                if ($g['kind'] === 'stairs') {
                    $cubes = [];
                    for ($x = 0; $x < $g['steps']; $x++) {
                        for ($y = 0; $y < $g['wide']; $y++) {
                            for ($z = 0; $z <= $x; $z++) {
                                $cubes["$x,$y,$z"] = true;
                            }
                        }
                    }
                    $this->has("staircase of {$g['steps']} steps is built by gluing " . count($cubes) . ' unit cubes', $p);
                    $this->has("Every step is {$g['wide']} cubes wide", $p);
                    $this->has("and {$g['steps']} cubes tall", $p);
                    return self::surface($cubes);
                }
                [$a, $b, $c] = $g['block'];
                $cubes = self::block($a, $b, $c);
                if ($g['kind'] === 'corner cut') {
                    [$cutA, $cutB] = $g['cut'];
                    $this->has("block is $a cm long, $b cm wide and $c cm tall.", $p);
                    $this->has("block, $cutA cm long, $cutB cm wide and $c cm tall,", $p);
                    foreach (array_keys(self::block($cutA, $cutB, $c)) as $key) {
                        unset($cubes[$key]);
                    }
                    $this->assertCount($a * $b * $c - $cutA * $cutB * $c, $cubes);
                    return self::surface($cubes);
                }
                $this->has("block $a cubes long, $b cubes wide and $c cubes tall is built by gluing " . count($cubes) . ' unit cubes', $p);
                // how many faces of each cube are on the outside of the whole block
                $outside = [];
                foreach (array_keys($cubes) as $key) {
                    $outside[$key] = self::open($cubes, $key);
                }
                if ($g['kind'] === 'painted') {
                    $this->has(['no face', 'exactly one face', 'exactly two faces'][$g['faces']] . ' painted red', $p);
                    return count(array_filter($outside, static fn(int $o): bool => $o === $g['faces']));
                }
                $this->has(['corner' => 'at a corner of the block', 'edge' => 'on an edge of the block but not at a corner', 'face' => 'in a face of the block but not on any edge'][$g['where']], $p);
                $want = ['corner' => 3, 'edge' => 2, 'face' => 1][$g['where']];
                $areas = [];
                foreach ($outside as $key => $o) {
                    if ($o === $want) {
                        $areas[self::surface(array_diff_key($cubes, [$key => true]))] = true;
                    }
                }
                $this->assertCount(1, $areas, 'whichever such cube is taken: ' . $p['prompt']);
                return array_key_first($areas);
            },
            'special_factors' => function (array $p, array $g): int {
                if ($g['ask'] === 'factorial') {
                    $this->has("for which {$g['base']}ᵏ is a factor of {$g['n']}!?", $p);
                    $this->has("1 × 2 × 3 × … × {$g['n']} ", $p);
                    $product = array_product(range(1, $g['n']));
                    $this->assertIsInt($product);
                    for ($k = 0; $product % $g['base'] === 0; $k++) {
                        $product = intdiv($product, $g['base']);
                    }
                    return $k;
                }
                $this->has('factors of ' . number_format($g['number']) . ' are ' . ['squares' => 'perfect squares', 'even' => 'even numbers', 'multiples' => "multiples of {$g['of']}"][$g['ask']] . '?', $p);
                $count = 0;
                for ($d = 1; $d <= $g['number']; $d++) {
                    if ($g['number'] % $d === 0) {
                        $root = (int)round(sqrt($d));
                        $count += ['squares' => $root * $root === $d, 'even' => $d % 2 === 0, 'multiples' => $d % max(1, $g['of']) === 0][$g['ask']] ? 1 : 0;
                    }
                }
                return $count;
            },
            'mixing_strengths' => function (array $p, array $g): int {
                if ($g['ask'] === 'added') {
                    $this->assertMatchesRegularExpression('/that is ' . $g['add'] . '% .* added to ' . $g['liters'] . ' liters? of .* that is ' . $g['have'] . '% .* to make .* that is ' . $g['mix'] . '% /', $p['prompt']);
                    return $this->only(range(1, 3000), fn(int $y): bool => $g['have'] * $g['liters'] + $g['add'] * $y === $g['mix'] * ($g['liters'] + $y), $p['prompt']);
                }
                $this->assertMatchesRegularExpression('/that is ' . $g['weak'] . '% .* is mixed with .* that is ' . $g['strong'] . '% .* to make ' . $g['total'] . ' liters of .* that is ' . $g['mix'] . '% [a-z ]+\./', $p['prompt']);
                $strong = $this->only(range(0, $g['total']), fn(int $x): bool => $g['strong'] * $x + $g['weak'] * ($g['total'] - $x) === $g['mix'] * $g['total'], $p['prompt']);
                $weak = $g['total'] - $strong;
                if ($g['ask'] === 'difference') {
                    $this->assertNotSame($strong, $weak);
                    [$more, $less] = $strong > $weak ? [$g['strong'], $g['weak']] : [$g['weak'], $g['strong']];
                    $this->assertMatchesRegularExpression('/How many more liters of the .* that is ' . $more . '% .* than of the .* that is ' . $less . '% /', $p['prompt']);
                    return abs($strong - $weak);
                }
                $this->assertMatchesRegularExpression('/How many liters of the .* that is ' . $g[$g['ask']] . '% [a-z ]+ are used\?/', $p['prompt']);
                return $g['ask'] === 'strong' ? $strong : $weak;
            },
            'exact_amounts' => function (array $p, array $g): int {
                [$a, $b] = [$g['a'], $g['b']];
                if ($g['ask'] === 'cannot') {
                    $this->has("only $a-cent stamps and $b-cent stamps", $p);
                    $can = [0 => true];
                    $last = 0;
                    for ($v = 1; $v <= 3 * $a * $b; $v++) {
                        if (isset($can[$v - $a]) || isset($can[$v - $b])) {
                            $can[$v] = true;
                        } else {
                            $last = $v;
                        }
                    }
                    $this->assertLessThan(2 * $a * $b, $last);
                    return $last;
                }
                $this->has('spent exactly $' . $g['total'] . ' on', $p);
                $this->assertMatchesRegularExpression('/on (\w+) that cost \$' . $a . ' each and ([\w ]+) that cost \$' . $b . ' each, .*(number of \1, number of \2|largest number of \1 )/', $p['prompt']);
                $ways = [];
                for ($x = 1; $x <= $g['total']; $x++) {
                    for ($y = 1; $y <= $g['total']; $y++) {
                        if ($a * $x + $b * $y === $g['total']) {
                            $ways[] = $x;
                        }
                    }
                }
                $this->assertSame($g['ask'] === 'most', str_contains($p['prompt'], 'largest number of'));
                return $g['ask'] === 'ways' ? count($ways) : max($ways);
            },
            'isosceles_angle_chase' => function (array $p, array $g): int {
                // put the figure on coordinates and measure the angle
                $x = deg2rad($g['angle']);
                switch ($g['figure']) {
                    case 'equal to the base':
                        $this->has("AB = AC and angle BAC is {$g['angle']}°. Point D is on side AC, is not C, and has BD = BC.", $p);
                        [$a, $b, $c] = [[0.0, 0.0], [1.0, 0.0], [cos($x), sin($x)]];
                        // D = t × C: at t = 0 it is farther from B than C is, just before C it is nearer
                        $far = static fn(float $t): float => hypot($t * $c[0] - $b[0], $t * $c[1] - $b[1]) - hypot($c[0] - $b[0], $c[1] - $b[1]);
                        [$low, $high] = [0.0, 1.0 - 1e-7];
                        $this->assertGreaterThan(0, $far($low));
                        $this->assertLessThan(0, $far($high));
                        for ($i = 0; $i < 80; $i++) {
                            $mid = ($low + $high) / 2;
                            [$low, $high] = $far($mid) > 0 ? [$mid, $high] : [$low, $mid];
                        }
                        $this->has('angle ABD?', $p);
                        return $this->degrees(self::angle($a, $b, [$low * $c[0], $low * $c[1]]), $p);
                    case 'two isosceles':
                        $this->has("D is on side BC with AB = BD and AD = DC. Angle ABC is {$g['angle']}°.", $p);
                        [$b, $a, $d] = [[0.0, 0.0], [cos($x), sin($x)], [1.0, 0.0]];
                        $c = [1.0 + hypot($a[0] - $d[0], $a[1] - $d[1]), 0.0];
                        $this->has('angle BAC?', $p);
                        return $this->degrees(self::angle($b, $a, $c), $p);
                    case 'bisector':
                        $this->has("AB = AC and angle BAC is {$g['angle']}°. The line that cuts angle ABC into two equal angles meets side AC at D.", $p);
                        [$a, $b, $c] = [[0.0, 0.0], [1.0, 0.0], [cos($x), sin($x)]];
                        // D = t × C, with the angles ABD and DBC equal: the first is the larger near A, the second near C
                        [$low, $high] = [0.0, 1.0];
                        for ($i = 0; $i < 80; $i++) {
                            $mid = ($low + $high) / 2;
                            $d = [$mid * $c[0], $mid * $c[1]];
                            [$low, $high] = self::angle($a, $b, $d) < self::angle($d, $b, $c) ? [$mid, $high] : [$low, $mid];
                        }
                        $this->has('angle BDC?', $p);
                        return $this->degrees(self::angle($b, [$low * $c[0], $low * $c[1]], $c), $p);
                    default:
                        $this->has("on the other side of line AB from C and D, with AE = AB and angle BAE = {$g['angle']}°.", $p);
                        [$a, $d, $e] = [[0.0, 0.0], [0.0, 1.0], [cos($x), -sin($x)]];
                        $this->has('angle ADE?', $p);
                        return $this->degrees(self::angle($a, $d, $e), $p);
                }
            },
            'random_point' => function (array $p, array $g): array {
                [$w, $h, $s] = [$g['w'], $g['h'], $g['s']];
                $this->has("corners are (0, 0), ($w, 0), ($w, $h) and (0, $h).", $p);
                $this->has(['less' => "x + y is less than $s?", 'greater' => "x + y is greater than $s?", 'above' => 'y is greater than x?', 'below' => 'x is greater than y?'][$g['ask']], $p);
                // unit square by unit square: all of it is in the region (2 halves), or the half on one side of its diagonal (1), or none
                $halves = 0;
                for ($i = 0; $i < $w; $i++) {
                    for ($j = 0; $j < $h; $j++) {
                        $halves += match ($g['ask']) {
                            'less' => $i + $j + 2 <= $s ? 2 : ($i + $j + 1 === $s ? 1 : 0),
                            'greater' => $i + $j >= $s ? 2 : ($i + $j + 1 === $s ? 1 : 0),
                            'above' => $j > $i ? 2 : ($j === $i ? 1 : 0),
                            'below' => $i > $j ? 2 : ($j === $i ? 1 : 0),
                        };
                    }
                }
                return [$halves, 2 * $w * $h];
            },
        ], 250, 'AmcMixedPuzzles');
    }
}
