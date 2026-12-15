<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * The multi-skill problems of levels 17 to 20 of AMC 8–10 (AmcMixedE): every
 * answer is worked out again another way: by trying every candidate, by
 * listing every outcome or arrangement, by playing the story out, or by
 * putting the figure on coordinates and measuring it. The numbers come from
 * 'given', and must be the numbers on the page.
 */
final class AmcMixedETest extends TestCase
{
    use MixedSkillsChecks;

    /** What has been counted once already (rings, cubes, seatings, areas), by a key. */
    private static array $counted = [];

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
    private function whole(float $measured, array $p): int
    {
        $this->assertEqualsWithDelta(round($measured), $measured, 1e-6, 'a whole number: ' . $p['prompt']);
        return (int)round($measured);
    }

    private static function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return abs($a);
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

    /** Where the line through $a and $b crosses the line through $c and $d. */
    private static function crossing(array $a, array $b, array $c, array $d): array
    {
        $bottom = ($b[0] - $a[0]) * ($d[1] - $c[1]) - ($b[1] - $a[1]) * ($d[0] - $c[0]);
        $t = (($c[0] - $a[0]) * ($d[1] - $c[1]) - ($c[1] - $a[1]) * ($d[0] - $c[0])) / $bottom;
        return [$a[0] + $t * ($b[0] - $a[0]), $a[1] + $t * ($b[1] - $a[1])];
    }

    /** The angle at $vertex between the rays to $one and to $other, in degrees. */
    private static function angle(array $vertex, array $one, array $other): float
    {
        $u = [$one[0] - $vertex[0], $one[1] - $vertex[1]];
        $v = [$other[0] - $vertex[0], $other[1] - $vertex[1]];
        return rad2deg(acos(($u[0] * $v[0] + $u[1] * $v[1]) / (hypot($u[0], $u[1]) * hypot($v[0], $v[1]))));
    }

    /** The point of the unit circle $degrees round from (1, 0). */
    private static function onCircle(float $degrees): array
    {
        return [cos(deg2rad($degrees)), sin(deg2rad($degrees))];
    }

    /** Every order of $items. */
    private static function orders(array $items): iterable
    {
        if (count($items) <= 1) {
            yield $items;
            return;
        }
        foreach ($items as $at => $item) {
            $rest = $items;
            array_splice($rest, $at, 1);
            foreach (self::orders($rest) as $order) {
                yield array_merge([$item], $order);
            }
        }
    }

    /** Every list of $length things, each one of $options. */
    private static function lists(array $options, int $length): iterable
    {
        if ($length === 0) {
            yield [];
            return;
        }
        foreach (self::lists($options, $length - 1) as $list) {
            foreach ($options as $option) {
                yield array_merge($list, [$option]);
            }
        }
    }

    private static function sup(int $e): string
    {
        return strtr((string)$e, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    private static function isPower(int $number, int $power): bool
    {
        $root = (int)round($number ** (1 / $power));
        foreach ([$root - 1, $root, $root + 1] as $r) {
            if ($r >= 0 && $r ** $power === $number) {
                return true;
            }
        }
        return false;
    }

    /** The part of the box from ($x0, $y0) to ($x1, $y1) that is $inside, measured on a fine grid. */
    private static function measured(float $x0, float $y0, float $x1, float $y1, callable $inside): float
    {
        $steps = 700;
        $count = 0;
        for ($i = 0; $i < $steps; $i++) {
            $x = $x0 + ($x1 - $x0) * ($i + 0.5) / $steps;
            for ($j = 0; $j < $steps; $j++) {
                $count += $inside($x, $y0 + ($y1 - $y0) * ($j + 0.5) / $steps) ? 1 : 0;
            }
        }
        return ($x1 - $x0) * ($y1 - $y0) * $count / ($steps * $steps);
    }

    /** The area of a region of t_circle_square_areas when its size (a side, or a radius) is 1. */
    private static function unitArea(string $shape): float
    {
        $disk = static fn(float $x, float $y, float $cx, float $cy, float $r): bool => ($x - $cx) ** 2 + ($y - $cy) ** 2 <= $r * $r;
        return self::$counted["area $shape"] ??= match ($shape) {
            'lens' => self::measured(0, 0, 1, 1, fn($x, $y) => $disk($x, $y, 0, 0, 1) && $disk($x, $y, 1, 1, 1)),
            'exactly_one' => self::measured(0, 0, 1, 1, fn($x, $y) => $disk($x, $y, 0, 0, 1) !== $disk($x, $y, 1, 1, 1)),
            'four_quarters' => self::measured(0, 0, 1, 1, fn($x, $y) => !$disk($x, $y, 0, 0, 0.5) && !$disk($x, $y, 1, 0, 0.5) && !$disk($x, $y, 0, 1, 0.5) && !$disk($x, $y, 1, 1, 0.5)),
            'around' => self::measured(-0.2531, -0.2473, 1.2517, 1.2459, fn($x, $y) => $disk($x, $y, 0.5, 0.5, sqrt(0.5)) && !($x >= 0 && $x <= 1 && $y >= 0 && $y <= 1)),
            'petals' => self::measured(0, 0, 1, 1, fn($x, $y) => (int)$disk($x, $y, 0.5, 0, 0.5) + (int)$disk($x, $y, 0.5, 1, 0.5) + (int)$disk($x, $y, 0, 0.5, 0.5) + (int)$disk($x, $y, 1, 0.5, 0.5) >= 2),
            'segment' => self::measured(0, 0, 1, 1, fn($x, $y) => $disk($x, $y, 0, 0, 1) && $x + $y >= 1),
            'between' => self::measured(-1.0131, -1.0073, 1.0117, 1.0039, fn($x, $y) => abs($x) + abs($y) <= 1 && !$disk($x, $y, 0, 0, sqrt(0.5))),
        };
    }

    /** The 24 ways to turn a cube, each as where its six faces (+x, −x, +y, −y, +z, −z) go. */
    private static function cubeTurns(): array
    {
        $turns = ['012345' => [0, 1, 2, 3, 4, 5]];
        $basic = [[2, 3, 1, 0, 4, 5], [0, 1, 4, 5, 3, 2]];        // a quarter turn about the z axis, and about the x axis
        for ($grew = true; $grew;) {
            $grew = false;
            foreach ($turns as $turn) {
                foreach ($basic as $quarter) {
                    $both = array_map(fn(int $face): int => $quarter[$face], $turn);
                    if (!isset($turns[implode('', $both)])) {
                        $turns[implode('', $both)] = $both;
                        $grew = true;
                    }
                }
            }
        }
        return array_values($turns);
    }

    public function testACubeTurnsInTwentyFourWays(): void
    {
        $this->assertCount(24, self::cubeTurns());
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('AmcMixedE', [
            // ---------------------------------------------------------------- Level 17
            'tangent_circles' => function (array $p, array $g): int {
                if ($g['kind'] === 'incircle') {
                    [$a, $c] = [$g['a'], $g['c']];
                    if ($g['told'] === 'legs') {
                        $this->has("legs of $a cm and {$g['b']} cm", $p);
                        $b = $g['b'];
                        $c = $this->only(range(1, 100), fn(int $x): bool => $x * $x === $a * $a + $b * $b, $p['prompt']);
                    } else {
                        $this->has("hypotenuse of $c cm and one leg of $a cm", $p);
                        $b = $this->only(range(1, 100), fn(int $x): bool => $a * $a + $x * $x === $c * $c, $p['prompt']);
                    }
                    // the right angle at (0, 0), the legs along the axes: the center (r, r) is r from the hypotenuse too, and inside the triangle
                    $radius = $this->only(range(1, 100), fn(int $r): bool => ($a + $b) * $r < $a * $b && abs($b * $r + $a * $r - $a * $b) === $r * $c, $p['prompt']);
                    if ($g['told'] === 'hypotenuse') {
                        $this->has('kπ', $p);
                        return $radius * $radius;
                    }
                    return $radius;
                }
                [$small, $large] = [$g['small'], $g['large']];
                if ($g['kind'] === 'radius') {
                    $this->has("radius of $small cm, and AB = {$g['length']} cm", $p);
                    // the line is the x axis: the centers are (0, small) and (length, R), and small + R apart
                    return $this->only(range($small + 1, 500), fn(int $big): bool => $g['length'] ** 2 + ($big - $small) ** 2 === ($big + $small) ** 2, $p['prompt']);
                }
                $this->has("center P and radius $small cm", $p);
                $this->has("center Q and radius $large cm", $p);
                $length = $this->only(range(1, 500), fn(int $d): bool => $d * $d + ($large - $small) ** 2 === ($large + $small) ** 2, $p['prompt']);
                if ($g['kind'] === 'tangent') {
                    $this->has('long is segment AB', $p);
                    return $length;
                }
                $this->has('quadrilateral ABQP', $p);
                return $this->whole(self::twiceArea([[0, 0], [$length, 0], [$length, $large], [0, $small]]) / 2, $p);
            },
            'three_dice' => function (array $p, array $g): array {
                $value = $g['value'] ?? 0;
                [$words, $fits] = [
                    'sum' => ["add up to $value?", fn(array $d): bool => array_sum($d) === $value],
                    'largest' => ["largest of the three numbers rolled is $value?", fn(array $d): bool => max($d) === $value],
                    'smallest' => ["smallest of the three numbers rolled is $value?", fn(array $d): bool => min($d) === $value],
                    'different' => ['are all different', fn(array $d): bool => count(array_unique($d)) === 3],
                    'two_same' => ['exactly two of the three dice show the same number', fn(array $d): bool => count(array_unique($d)) === 2],
                    'odd_product' => ['product of the three numbers rolled is odd', fn(array $d): bool => array_product($d) % 2 === 1],
                    'even_product' => ['product of the three numbers rolled is even', fn(array $d): bool => array_product($d) % 2 === 0],
                    'multiple_of_3' => ['is a multiple of 3', fn(array $d): bool => array_product($d) % 3 === 0],
                    'run' => ['three consecutive whole numbers', function (array $d): bool {
                        sort($d);
                        return $d[1] === $d[0] + 1 && $d[2] === $d[1] + 1;
                    }],
                ][$g['event']];
                $this->has($words, $p);
                $count = 0;
                foreach (self::lists([1, 2, 3, 4, 5, 6], 3) as $dice) {
                    $count += $fits($dice) ? 1 : 0;
                }
                return [$count, 216];
            },
            'lattice_triangles' => function (array $p, array $g): int {
                $this->has("{$g['rows']} rows and {$g['columns']} columns", $p);
                $this->has([
                    'any' => 'How many triangles have all three', 'right' => 'are right triangles', 'isosceles' => 'at least two sides of the same length',
                    'area 1' => 'exactly 1/2 square unit?', 'area 2' => 'exactly 1 square unit?', 'area 3' => 'exactly 3/2 square units?', 'area 4' => 'exactly 2 square units?', 'area 6' => 'exactly 3 square units?',
                ][$g['ask']], $p);
                $points = [];
                for ($x = 0; $x < $g['columns']; $x++) {
                    for ($y = 0; $y < $g['rows']; $y++) {
                        $points[] = [$x, $y];
                    }
                }
                $this->has(['Six', 'Eight', 'Nine', 'Ten', 'Twelve'][array_search(count($points), [6, 8, 9, 10, 12], true)] . ' points', $p);
                $side = static fn(array $u, array $v, array $w): int => ($v[0] - $u[0]) * ($w[1] - $u[1]) - ($v[1] - $u[1]) * ($w[0] - $u[0]);
                $count = 0;
                foreach ($points as $i => $a) {
                    foreach ($points as $j => $b) {
                        foreach ($points as $k => $c) {
                            if ($i >= $j || $j >= $k || ($b[1] - $a[1]) * ($c[0] - $a[0]) === ($c[1] - $a[1]) * ($b[0] - $a[0])) {
                                continue;                          // each triangle once; not three points on a line
                            }
                            $sides = [($a[0] - $b[0]) ** 2 + ($a[1] - $b[1]) ** 2, ($b[0] - $c[0]) ** 2 + ($b[1] - $c[1]) ** 2, ($a[0] - $c[0]) ** 2 + ($a[1] - $c[1]) ** 2];
                            sort($sides);
                            if ($g['ask'] === 'any') {
                                $count++;
                            } elseif ($g['ask'] === 'right') {
                                $count += $sides[0] + $sides[1] === $sides[2] ? 1 : 0;      // the Pythagorean theorem
                            } elseif ($g['ask'] === 'isosceles') {
                                $count += $sides[0] === $sides[1] || $sides[1] === $sides[2] ? 1 : 0;
                            } else {
                                // Pick's theorem: twice the area is twice the points inside, plus those on the boundary, minus 2
                                $boundary = self::gcd($b[0] - $a[0], $b[1] - $a[1]) + self::gcd($c[0] - $b[0], $c[1] - $b[1]) + self::gcd($a[0] - $c[0], $a[1] - $c[1]);
                                $inside = 0;
                                foreach ($points as $q) {
                                    $signs = [$side($a, $b, $q) <=> 0, $side($b, $c, $q) <=> 0, $side($c, $a, $q) <=> 0];
                                    $inside += $signs[0] !== 0 && $signs[0] === $signs[1] && $signs[1] === $signs[2] ? 1 : 0;
                                }
                                $count += 2 * $inside + $boundary - 2 === (int)substr($g['ask'], 5) ? 1 : 0;
                            }
                        }
                    }
                }
                return $count;
            },
            'digit_puzzles' => function (array $p, array $g): int {
                if ($g['kind'] === 'digit_sum') {
                    $this->has("exactly {$g['times']} times the sum of its digits", $p);
                    $this->has("the {$g['which']} three-digit number", $p);
                    $found = array_values(array_filter(range(100, 999), fn(int $n): bool => $n === $g['times'] * array_sum(str_split((string)$n))));
                    $this->assertGreaterThanOrEqual(3, count($found));
                    return $g['which'] === 'smallest' ? min($found) : max($found);
                }
                if ($g['kind'] === 'swap') {
                    $this->has('second number is ' . number_format($g['sum']) . ', and N is ' . $g['difference'] . ' greater', $p);
                    return $this->only(range(100, 999), function (int $n) use ($g): bool {
                        $swapped = 100 * intdiv($n, 100) + 10 * ($n % 10) + intdiv($n, 10) % 10;
                        return $n + $swapped === $g['sum'] && $n - $swapped === $g['difference'];
                    }, $p['prompt']);
                }
                $this->has("ends in the digit {$g['last']}.", $p);
                $this->has(' is ' . abs($g['change']) . ' ' . ($g['change'] > 0 ? 'more' : 'less') . ' than the original', $p);
                return $this->only(range(100, 999), fn(int $n): bool => $n % 10 === $g['last'] && (int)($g['last'] . intdiv($n, 10)) - $n === $g['change'], $p['prompt']);
            },
            'escalator_trains' => function (array $p, array $g): int {
                if ($g['kind'] === 'escalator') {
                    $this->has("is {$g['steps']} steps long", $p);
                    $this->has("takes {$g['up']} seconds to climb", $p);
                    $this->has("and {$g['down']} seconds to walk down", $p);
                    $speeds = [];
                    for ($walker = 1; $walker <= 60; $walker++) {
                        for ($escalator = 1; $escalator < $walker; $escalator++) {
                            $speeds[] = [$walker, $escalator];
                        }
                    }
                    [$walker, $escalator] = $this->only($speeds, fn(array $s): bool => ($s[0] + $s[1]) * $g['up'] === $g['steps'] && ($s[0] - $s[1]) * $g['down'] === $g['steps'], $p['prompt']);
                    $this->has($g['ask'] === 'stopped' ? 'if it were not moving?' : 'someone who stands still', $p);
                    $speed = $g['ask'] === 'stopped' ? $walker : $escalator;
                    $this->assertSame(0, $g['steps'] % $speed);
                    return intdiv($g['steps'], $speed);
                }
                if ($g['kind'] === 'trains') {
                    $this->has("One train is {$g['one']} meters long and the other is {$g['other']} meters long", $p);
                    $this->has("take {$g['opposite']} seconds to pass each other", $p);
                    $this->has("takes {$g['same']} seconds to pass the slower", $p);
                    $this->has("speed of the {$g['which']} train", $p);
                    $apart = $g['one'] + $g['other'];              // how far one train moves past the other
                    $speeds = [];
                    for ($fast = 1; $fast <= 100; $fast++) {
                        for ($slow = 1; $slow < $fast; $slow++) {
                            $speeds[] = [$fast, $slow];
                        }
                    }
                    [$fast, $slow] = $this->only($speeds, fn(array $s): bool => ($s[0] + $s[1]) * $g['opposite'] === $apart && ($s[0] - $s[1]) * $g['same'] === $apart, $p['prompt']);
                    return $g['which'] === 'faster' ? $fast : $slow;
                }
                $this->has("{$g['minutes']} minutes later", $p);
                $this->has('hat ' . number_format($g['distance']) . ' meters downstream', $p);
                $currents = [];
                foreach ([70, 100, 135] as $rowing) {              // whatever the rowing speed: play it out, positions measured downstream from the bridge
                    $currents[] = $this->only(range(1, 65), function (int $current) use ($g, $rowing): bool {
                        $boat = -($rowing - $current) * $g['minutes'];
                        $hat = $current * $g['minutes'];
                        $chase = ($hat - $boat) / (($rowing + $current) - $current);
                        return abs($hat + $current * $chase - $g['distance']) < 1e-9;
                    }, $p['prompt']);
                }
                $this->assertCount(1, array_unique($currents));
                return $currents[0];
            },
            'mean_median_max' => function (array $p, array $g): int {
                $this->has("have a mean of {$g['mean']} and a median of {$g['median']}", $p);
                if ($g['kind'] === 'mode') {
                    $this->has('Five positive whole numbers', $p);
                    $this->has($g['mode'] === $g['median'] ? "only mode is also {$g['mode']} (" : "only mode is {$g['mode']} (", $p);
                    $this->has('largest possible value of the largest', $p);
                } else {
                    $this->has('Five different positive whole numbers', $p);
                    $this->has(($g['kind'] === 'different_largest' ? 'largest' : 'smallest') . ' possible value of the largest', $p);
                }
                $sum = 5 * $g['mean'];
                $largest = [];
                for ($a = 1; $a <= $g['median']; $a++) {
                    for ($b = $a; $b <= $g['median']; $b++) {
                        for ($d = $g['median']; $d <= $sum; $d++) {
                            $e = $sum - $a - $b - $g['median'] - $d;
                            if ($e < $d) {
                                break;
                            }
                            $times = array_count_values([$a, $b, $g['median'], $d, $e]);
                            arsort($times);
                            if ($g['kind'] === 'mode') {
                                $most = array_values($times);
                                $fits = array_key_first($times) === $g['mode'] && (count($most) === 1 || $most[0] > $most[1]);
                            } else {
                                $fits = count($times) === 5;
                            }
                            if ($fits) {
                                $largest[] = $e;
                            }
                        }
                    }
                }
                $this->assertNotSame([], $largest, $p['prompt']);
                return $g['kind'] === 'different_smallest' ? min($largest) : max($largest);
            },
            // ---------------------------------------------------------------- Level 18
            'inscribed_square' => function (array $p, array $g): int {
                if ($g['kind'] === 'corner') {
                    [$a, $b] = [$g['a'], $g['b']];
                    $this->has("AC = $a cm and BC = $b cm", $p);
                    $this->has('one corner at C', $p);
                    // C = (0, 0), A = (a, 0), B = (0, b): the corner (s, s) is on the line AB
                    $side = $this->only(range(1, 100), fn(int $s): bool => self::twiceArea([[$a, 0], [0, $b], [$s, $s]]) == 0, $p['prompt']);
                    if ($g['ask'] === 'square') {
                        $this->has('area of the square', $p);
                        return $side * $side;
                    }
                    $this->has('outside the square', $p);
                    return $this->whole(self::twiceArea([[0, 0], [$a, 0], [0, $b]]) / 2 - $side * $side, $p);
                }
                if ($g['kind'] === 'hypotenuse') {
                    [$a, $b] = [$g['a'], $g['b']];
                    $this->has("AC = $a cm and BC = $b cm", $p);
                    $this->has('one whole side lying on AB', $p);
                    // A = (0, 0), B = (c, 0), C above AB; a square of side s stands on AB with its top left corner on AC: is its top right corner on BC?
                    $c = hypot($a, $b);
                    $height = $a * $b / $c;
                    $foot = $a * $a / $c;
                    [$low, $high] = [0.0, $height];
                    for ($i = 0; $i < 100; $i++) {
                        $s = ($low + $high) / 2;
                        $past = $foot * $s / $height + $s > $c - ($c - $foot) * $s / $height;
                        [$low, $high] = $past ? [$low, $s] : [$s, $high];
                    }
                    for ($bottom = 1; $bottom <= 5000; $bottom++) {
                        if (abs(round($low * $bottom) - $low * $bottom) < 1e-7) {
                            return (int)round($low * $bottom) + $bottom;
                        }
                    }
                    $this->fail('no fraction: ' . $p['prompt']);
                }
                [$base, $height, $times] = [$g['base'], $g['height'], $g['times']];
                $this->has("AB = $base cm, and the height from C to side AB is $height cm", $p);
                $this->has("is $times times as long as its other side", $p);
                $areas = [];
                foreach ([$base / 3, $base / 2, 0.9 * $base] as $foot) {        // wherever C is above AB
                    $short = $this->only(range(1, $height - 1), fn(int $y): bool => abs(($base - ($base - $foot) * $y / $height) - $foot * $y / $height - $times * $y) < 1e-9, $p['prompt']);
                    $areas[] = $times * $short * $short;
                }
                $this->assertCount(1, array_unique($areas));
                return $areas[0];
            },
            'card_orders' => function (array $p, array $g): array {
                $n = $g['n'];
                $this->has("Cards numbered 1 to $n are shuffled", $p);
                $at = static fn(array $order, int $card): int => array_search($card, $order, true);
                $inPlace = static function (array $order): int {
                    $count = 0;
                    foreach ($order as $place => $card) {
                        $count += $card === $place + 1 ? 1 : 0;
                    }
                    return $count;
                };
                [$words, $fits] = [
                    'fixed' => [($g['fixed'] ?? 0) === 0 ? 'no card is in its own place?' : (($g['fixed'] ?? 0) === 1 ? 'exactly 1 card is in its own place?' : 'exactly ' . ($g['fixed'] ?? 0) . ' cards are in their own places?'), fn(array $o): bool => $inPlace($o) === $g['fixed']],
                    'order' => ['card 1 is somewhere to the left of card 2, and card 2 is somewhere to the left of card 3', fn(array $o): bool => $at($o, 1) < $at($o, 2) && $at($o, 2) < $at($o, 3)],
                    'together' => ['card 1 and card 2 are next to each other', fn(array $o): bool => abs($at($o, 1) - $at($o, 2)) === 1],
                    'apart' => ['card 1 and card 2 are not next to each other', fn(array $o): bool => abs($at($o, 1) - $at($o, 2)) !== 1],
                    'odd_places' => ['every card with an odd number is in an odd-numbered place', function (array $o): bool {
                        foreach ($o as $place => $card) {
                            if ($card % 2 === 1 && ($place + 1) % 2 === 0) {
                                return false;
                            }
                        }
                        return true;
                    }],
                    'ends' => ['add up to ' . ($n + 1) . '?', fn(array $o): bool => $o[0] + $o[$n - 1] === $n + 1],
                    'no_neighbors' => ['differ by 1?', function (array $o): bool {
                        for ($i = 1; $i < count($o); $i++) {
                            if (abs($o[$i] - $o[$i - 1]) === 1) {
                                return false;
                            }
                        }
                        return true;
                    }],
                ][$g['event']];
                $this->has($words, $p);
                [$count, $all] = [0, 0];
                foreach (self::orders(range(1, $n)) as $order) {
                    $all++;
                    $count += $fits($order) ? 1 : 0;
                }
                return [$count, $all];
            },
            'factor_sums' => function (array $p, array $g): int {
                if ($g['kind'] === 'squares') {
                    $n = $g['n'];
                    $this->has("factors of $n!?", $p);
                    $factorial = array_product(range(1, $n));
                    $count = 0;
                    for ($root = 1; $root * $root <= $factorial; $root++) {
                        $count += $factorial % ($root * $root) === 0 ? 1 : 0;
                    }
                    return $count;
                }
                $number = $g['number'];
                $this->has('factors of ' . number_format($number), $p);
                $factors = array_values(array_filter(range(1, $number), fn(int $d): bool => $number % $d === 0));
                if ($g['kind'] === 'sum') {
                    $this->has(['all' => 'sum of all the positive factors', 'odd' => 'sum of all the odd positive factors', 'even' => 'sum of all the even positive factors'][$g['which']], $p);
                    return array_sum(array_filter($factors, fn(int $d): bool => $g['which'] === 'all' || ($d % 2 === 1) === ($g['which'] === 'odd')));
                }
                // how many times each prime is in the product of all the factors, and in the number
                $inProduct = [];
                $inNumber = [];
                foreach ([2, 3, 5, 7] as $prime) {
                    $power = static function (int $x) use ($prime): int {
                        for ($e = 0; $x % $prime === 0; $x = intdiv($x, $prime)) {
                            $e++;
                        }
                        return $e;
                    };
                    $inProduct[$prime] = array_sum(array_map($power, $factors));
                    $inNumber[$prime] = $power($number);
                }
                if ($g['kind'] === 'product_powers') {
                    $this->has('a power of 2 times a power of 3', $p);
                    $this->assertSame(0, $inProduct[5] + $inProduct[7]);
                    return $inProduct[2] + $inProduct[3];
                }
                $this->has('raised to a whole-number power', $p);
                $powers = [];
                foreach ($inNumber as $prime => $times) {
                    if ($times > 0) {
                        $this->assertSame(0, $inProduct[$prime] % $times);
                        $powers[] = intdiv($inProduct[$prime], $times);
                    }
                }
                $this->assertCount(1, array_unique($powers), $p['prompt']);
                return $powers[0];
            },
            'bored_cube' => function (array $p, array $g): int {
                $n = $g['n'];
                $this->has("$n units long on each side is built from " . ($n ** 3) . ' unit cubes', $p);
                $this->has([
                    'tunnel' => "the $n unit cubes that lie in a line from the center of the top face to the center of the bottom face", 'wide_tunnel' => "the 2 by 2 by $n block of unit cubes at the middle",
                    'three_tunnels' => 'for each pair of opposite faces', 'corners' => 'the 8 unit cubes at its corners', 'face_centers' => 'the unit cube at the center of each of its 6 faces',
                ][$g['shape']], $p);
                $middle = intdiv($n - 1, 2);
                $there = [];
                foreach (self::lists(range(0, $n - 1), 3) as [$x, $y, $z]) {
                    $central = array_map(fn(int $c): bool => $n % 2 === 1 ? $c === $middle : ($c === $middle || $c === $middle + 1), [$x, $y, $z]);
                    $edge = array_map(fn(int $c): bool => $c === 0 || $c === $n - 1, [$x, $y, $z]);
                    $gone = match ($g['shape']) {
                        'tunnel', 'wide_tunnel' => $central[0] && $central[1],
                        'three_tunnels' => (int)$central[0] + (int)$central[1] + (int)$central[2] >= 2,
                        'corners' => $edge[0] && $edge[1] && $edge[2],
                        'face_centers' => (int)$central[0] + (int)$central[1] + (int)$central[2] === 2 && ($edge[0] || $edge[1] || $edge[2]),
                    };
                    if (!$gone) {
                        $there["$x $y $z"] = [$x, $y, $z];
                    }
                }
                if ($g['ask'] === 'left') {
                    $this->has('How many unit cubes are left?', $p);
                    return count($there);
                }
                $this->has('surface area of the solid that is left', $p);
                $faces = 0;
                foreach ($there as [$x, $y, $z]) {
                    foreach ([[1, 0, 0], [-1, 0, 0], [0, 1, 0], [0, -1, 0], [0, 0, 1], [0, 0, -1]] as [$dx, $dy, $dz]) {
                        $faces += isset($there[($x + $dx) . ' ' . ($y + $dy) . ' ' . ($z + $dz)]) ? 0 : 1;
                    }
                }
                return $faces;
            },
            'alternate_days' => function (array $p, array $g) {
                $days = $g['days'];
                preg_match_all('/ in (\d+) days/', $p['prompt'], $m);
                $this->assertSame($days, array_map('intval', $m[1]));
                $this->has(count($days) === 2 ? 'on day 3, and so on' : 'on day 4, and so on', $p);
                $job = array_product($days);                       // in units that each person does a whole number of in a day
                [$left, $first] = [$job, 0];
                for ($day = 1; $left > 0; $day++) {
                    $worker = ($day - 1) % count($days);
                    $does = min($left, intdiv($job, $days[$worker]));
                    $first += $worker === 0 ? $does : 0;
                    $left -= $does;
                }
                if ($g['ask'] === 'fraction') {
                    $this->has('What fraction of the whole job does', $p);
                    return [$first, $job];
                }
                $this->has('the number of the day on which the job is finished', $p);
                return $day - 1;
            },
            'arcs_and_angles' => function (array $p, array $g): int {
                if ($g['kind'] === 'triangle') {
                    $this->has('ratio ' . implode(' : ', $g['parts']) . '.', $p);
                    $degree = 360 / array_sum($g['parts']);
                    [$a, $b, $c] = [self::onCircle(0), self::onCircle($g['parts'][0] * $degree), self::onCircle(($g['parts'][0] + $g['parts'][1]) * $degree)];
                    $angles = [self::angle($a, $b, $c), self::angle($b, $a, $c), self::angle($c, $a, $b)];
                    $this->has(['largest' => 'the largest angle of triangle ABC?', 'smallest' => 'the smallest angle of triangle ABC?', 'difference' => 'larger is the largest angle of triangle ABC than its smallest'][$g['ask']], $p);
                    return $this->whole(['largest' => max($angles), 'smallest' => min($angles), 'difference' => max($angles) - min($angles)][$g['ask']], $p);
                }
                if ($g['kind'] === 'polygon') {
                    $n = $g['n'];
                    $letters = substr('ABCDEFGHIJKL', 0, $n);
                    $this->has("$letters is a regular polygon with $n sides", $p);
                    [$i, $j, $k] = $g['corners'];
                    $this->has("angle {$letters[$i]}{$letters[$j]}{$letters[$k]}?", $p);
                    return $this->whole(self::angle(self::onCircle(360 * $j / $n), self::onCircle(360 * $i / $n), self::onCircle(360 * $k / $n)), $p);
                }
                $arcs = $g['arcs'];
                $this->assertSame(360, array_sum($arcs));
                [$a, $b, $c, $d] = [self::onCircle(0), self::onCircle($arcs[0]), self::onCircle($arcs[0] + $arcs[1]), self::onCircle($arcs[0] + $arcs[1] + $arcs[2])];
                if ($g['kind'] === 'chords') {
                    $this->has($g['told'] === 'near' ? "Arc AB measures {$arcs[0]}° and arc CD measures {$arcs[2]}°" : "Arc BC measures {$arcs[1]}° and arc DA measures {$arcs[3]}°", $p);
                    $this->has('Chords AC and BD cross at point P', $p);
                    return $this->whole(self::angle(self::crossing($a, $c, $b, $d), $a, $b), $p);
                }
                $this->has("Arc AB measures {$arcs[0]}°, arc BC measures {$arcs[1]}° and arc CD measures {$arcs[2]}°", $p);
                $this->has("angle {$g['corner']} of quadrilateral ABCD", $p);
                return $this->whole($g['corner'] === 'ABC' ? self::angle($b, $a, $c) : self::angle($c, $b, $d), $p);
            },
            // ---------------------------------------------------------------- Level 19
            'telescoping_products' => function (array $p, array $g): int {
                $this->has(['minus' => '(1 − 1/', 'plus' => '(1 + 1/', 'squares' => '²)'][$g['form']], $p);
                $this->assertSame($g['form'] === 'plus', str_contains($p['prompt'], '+ 1/'));
                $this->assertSame($g['form'] === 'squares', str_contains($p['prompt'], '²'));
                // one factor at a time, as a fraction kept in lowest terms
                $times = static function (array $product, int $i) use ($g): array {
                    [$top, $bottom] = ['minus' => [$i - 1, $i], 'plus' => [$i + 1, $i], 'squares' => [$i * $i - 1, $i * $i]][$g['form']];
                    [$top, $bottom] = [$product[0] * $top, $product[1] * $bottom];
                    $common = self::gcd($top, $bottom);
                    return [intdiv($top, $common), intdiv($bottom, $common)];
                };
                if ($g['ask'] === 'n') {
                    $this->has('1/2', $p);
                    $this->has('1/n', $p);
                    $this->has(' = ' . ($g['value'][1] === 1 ? $g['value'][0] : $g['value'][0] . '/' . $g['value'][1]) . '?', $p);
                    $product = [1, 1];
                    $found = [];
                    for ($n = 2; $n <= 300; $n++) {
                        $product = $times($product, $n);
                        if ($product === $g['value']) {
                            $found[] = $n;
                        }
                    }
                    $this->assertCount(1, $found, $p['prompt']);
                    return $found[0];
                }
                preg_match_all('/1\/(\d+)/', $p['prompt'], $m);
                $this->assertSame([$g['first'], $g['first'] + 1, $g['first'] + 2, $g['last']], array_map('intval', $m[1]));
                $product = [1, 1];
                for ($i = $g['first']; $i <= $g['last']; $i++) {
                    $product = $times($product, $i);
                }
                if ($g['ask'] === 'value') {
                    $this->has('What is the value of the product', $p);
                    $this->assertSame(1, $product[1]);
                    return $product[0];
                }
                $this->has('What is m + n?', $p);
                $this->assertNotSame(1, $product[1]);
                return $product[0] + $product[1];
            },
            'grid_point_probability' => function (array $p, array $g): array {
                $n = $g['n'];
                $this->has('from the ' . ($n + 1) ** 2 . " points whose coordinates x and y are both whole numbers from 0 to $n,", $p);
                $far = static fn(int $x, int $y, array $from): int => ($x - $from[0]) ** 2 + ($y - $from[1]) ** 2;      // the distance, squared
                [$words, $fits] = [
                    // below the line: the slope from (0, 0) to the point is less than the line's (and a point straight above (0, 0) is not below)
                    'below' => ['below the line through (0, 0) and (' . implode(', ', $g['through'] ?? []) . '), and not on it?', fn(int $x, int $y): bool => $x > 0 && $y / $x < $g['through'][1] / $g['through'][0] - 1e-12],
                    'near' => ['at most ' . ($g['radius'] ?? '') . ' units from the point (0, 0)?', fn(int $x, int $y): bool => $far($x, $y, [0, 0]) <= $g['radius'] ** 2],
                    'far' => ['more than ' . ($g['radius'] ?? '') . ' units from the point (0, 0)?', fn(int $x, int $y): bool => $far($x, $y, [0, 0]) > $g['radius'] ** 2],
                    'even_less' => ['x + y is even and x is less than y?', fn(int $x, int $y): bool => ($x + $y) % 2 === 0 && $x < $y],
                    'closer' => ['closer to (0, 0) than to (' . implode(', ', $g['other'] ?? []) . ')?', fn(int $x, int $y): bool => $far($x, $y, [0, 0]) < $far($x, $y, $g['other'])],
                ][$g['event']];
                $this->has($words, $p);
                $count = 0;
                foreach (self::lists(range(0, $n), 2) as [$x, $y]) {
                    $count += $fits($x, $y) ? 1 : 0;
                }
                return [$count, ($n + 1) ** 2];
            },
            'smallest_largest' => function (array $p, array $g): int {
                if ($g['kind'] === 'zeros') {
                    $this->has('ends in exactly ' . $g['zeros'] . ($g['zeros'] === 1 ? ' zero?' : ' zeros?'), $p);
                    $this->has("the {$g['which']} whole number n", $p);
                    // count the 2s and the 5s as the product grows
                    [$twos, $fives, $found] = [0, 0, []];
                    for ($n = 1; $n <= 200; $n++) {
                        for ($x = $n; $x % 2 === 0; $x = intdiv($x, 2)) {
                            $twos++;
                        }
                        for ($x = $n; $x % 5 === 0; $x = intdiv($x, 5)) {
                            $fives++;
                        }
                        if (min($twos, $fives) === $g['zeros']) {
                            $found[] = $n;
                        }
                    }
                    $this->assertNotSame([], $found);
                    return $g['which'] === 'smallest' ? min($found) : max($found);
                }
                if ($g['kind'] === 'powers') {
                    $say = static fn(array $how): string => $how[0] === 'times' ? "{$how[1]} × N" : "N ÷ {$how[1]}";
                    $this->has($say($g['square']) . ' is a perfect square and ' . $say($g['cube']) . ' is a perfect cube', $p);
                    $is = static function (array $how, int $number, int $power): bool {
                        if ($how[0] === 'times') {
                            return self::isPower($how[1] * $number, $power);
                        }
                        return $number % $how[1] === 0 && self::isPower(intdiv($number, $how[1]), $power);
                    };
                    for ($number = 1; $number <= 100000; $number++) {
                        if ($is($g['square'], $number, 2) && $is($g['cube'], $number, 3)) {
                            return $number;
                        }
                    }
                    $this->fail('no such number: ' . $p['prompt']);
                }
                $this->has("the {$g['which']} four-digit palindrome that is divisible by {$g['divisor']}?", $p);
                $found = array_filter(range(1000, 9999), fn(int $n): bool => (string)$n === strrev((string)$n) && $n % $g['divisor'] === 0);
                $this->assertNotSame([], $found);
                return $g['which'] === 'smallest' ? min($found) : max($found);
            },
            'stairs_recursion' => function (array $p, array $g): int {
                $n = $g['n'];
                $key = json_encode($g);
                if (isset(self::$counted[$key])) {
                    return self::$counted[$key];
                }
                $count = 0;
                if ($g['kind'] === 'stairs' || $g['kind'] === 'wet') {
                    $strides = $g['strides'] ?? [1, 2];
                    $this->has("staircase of $n steps, going up " . ['1,2' => '1 step or 2 steps', '1,2,3' => '1 step, 2 steps or 3 steps', '1,3' => '1 step or 3 steps', '2,3' => '2 steps or 3 steps'][implode(',', $strides)] . ' with each stride', $p);
                    $this->assertSame($g['kind'] === 'wet', str_contains($p['prompt'], 'wet paint'));
                    if ($g['kind'] === 'wet') {
                        $suffix = ['th', 'st', 'nd', 'rd'][$g['wet'] > 3 ? 0 : $g['wet']];
                        $this->has("The {$g['wet']}$suffix step from the bottom", $p);
                    }
                    // every choice of the steps landed on below the top
                    for ($landed = 0; $landed < 1 << ($n - 1); $landed++) {
                        if ($g['kind'] === 'wet' && ($landed >> ($g['wet'] - 1)) & 1) {
                            continue;
                        }
                        $from = 0;
                        $good = true;
                        for ($step = 1; $step <= $n && $good; $step++) {
                            if ($step === $n || ($landed >> ($step - 1)) & 1) {
                                $good = in_array($step - $from, $strides, true);
                                $from = $step;
                            }
                        }
                        $count += $good ? 1 : 0;
                    }
                } elseif ($g['kind'] === 'dominoes') {
                    $this->has("2 units by $n units is to be covered exactly by $n dominoes", $p);
                    // fill the first empty square, with a domino lying along the rectangle or standing across it
                    $cover = function (array $full) use (&$cover, $n): int {
                        $at = array_search(false, $full, true);
                        if ($at === false) {
                            return 1;
                        }
                        [$row, $column] = [$at % 2, intdiv($at, 2)];
                        $ways = 0;
                        if ($row === 0 && !$full[$at + 1]) {
                            $ways += $cover(array_replace($full, [$at => true, $at + 1 => true]));
                        }
                        if ($column + 1 < $n && !$full[$at + 2]) {
                            $ways += $cover(array_replace($full, [$at => true, $at + 2 => true]));
                        }
                        return $ways;
                    };
                    $count = $cover(array_fill(0, 2 * $n, false));
                } else {
                    $this->has($g['kind'] === 'flips' ? "flipped $n times" : "strings of $n letters", $p);
                    $this->has($g['kind'] === 'flips' ? 'no two heads in a row' : 'never have the same letter three times in a row', $p);
                    for ($list = 0; $list < 1 << $n; $list++) {
                        $text = str_pad(decbin($list), $n, '0', STR_PAD_LEFT);
                        $bad = $g['kind'] === 'flips' ? str_contains($text, '11') : (str_contains($text, '111') || str_contains($text, '000'));
                        $count += $bad ? 0 : 1;
                    }
                }
                return self::$counted[$key] = $count;
            },
            'circle_square_areas' => function (array $p, array $g): int {
                $size = $g['size'];
                $this->has(in_array($g['shape'], ['segment', 'between'], true) ? "radius $size cm" : "sides of $size cm", $p);
                if ($g['shape'] === 'four_quarters') {
                    $this->has('radius ' . intdiv($size, 2) . ' cm', $p);
                }
                $this->has($g['pi_first'] ? 'written as aπ − b,' : 'written as b − aπ,', $p);
                $this->has('What is a + b?', $p);
                $this->has([
                    'lens' => 'inside both quarter circles', 'exactly_one' => 'inside exactly one of the two quarter circles', 'four_quarters' => 'outside all four quarter circles', 'around' => 'inside the circle but outside the square',
                    'petals' => 'inside two of the semicircles at once', 'segment' => 'between the chord AB and the shorter arc AB', 'between' => 'inside the square but outside the smaller circle',
                ][$g['shape']], $p);
                $this->assertGreaterThan(0, $g['a']);
                $this->assertGreaterThan(0, $g['b']);
                $area = $g['pi_first'] ? $g['a'] * M_PI - $g['b'] : $g['b'] - $g['a'] * M_PI;
                $this->assertEqualsWithDelta(self::unitArea($g['shape']), $area / ($size * $size), 2e-3, $p['prompt']);
                return $g['a'] + $g['b'];
            },
            'average_speeds' => function (array $p, array $g): int {
                if ($g['kind'] === 'three') {
                    [$u, $v, $w] = $g['speeds'];
                    $this->has("ridden at $u km per hour, a flat part, ridden at $v km per hour, and a downhill part, ridden at $w km per hour", $p);
                    $part = $u * $v * $w;                          // km in each part, so that every time is a whole number of hours
                    $hours = intdiv($part, $u) + intdiv($part, $v) + intdiv($part, $w);
                    $this->assertSame(0, (3 * $part) % $hours);
                    return intdiv(3 * $part, $hours);
                }
                if ($g['kind'] === 'round_trip') {
                    [$speed, $drift] = [$g['speed'], $g['drift']];
                    $this->has("at $speed ", $p);
                    $this->has(" of $drift ", $p);
                    $this->has('average speed for the whole round trip', $p);
                    $way = ($speed + $drift) * ($speed - $drift);
                    $hours = intdiv($way, $speed - $drift) + intdiv($way, $speed + $drift);
                    $this->assertSame(0, (2 * $way) % $hours);
                    return intdiv(2 * $way, $hours);
                }
                [$laps, $soFar, $wanted] = [$g['laps'], $g['so_far'], $g['wanted']];
                $this->has("drive $laps laps", $p);
                $this->has('first ' . ($laps - 1) . " laps is $soFar km per hour", $p);
                $this->has("all $laps laps is $wanted km per hour", $p);
                // laps / wanted = (laps − 1) / soFar + 1 / x, without fractions
                return $this->only(range(1, 2000), fn(int $x): bool => $laps * $soFar * $x === ($laps - 1) * $wanted * $x + $wanted * $soFar, $p['prompt']);
            },
            // ---------------------------------------------------------------- Level 20
            'trapezoid_diagonals' => function (array $p, array $g): int {
                $name = static fn(string $shape): string => ['ABCD' => 'the ' . $g['kind'], 'BD' => 'BD'][$shape] ?? (strlen($shape) === 3 ? "triangle $shape" : "quadrilateral $shape");
                if ($g['kind'] === 'trapezoid') {
                    $this->has("AB = {$g['ab']} cm and CD = {$g['cd']} cm", $p);
                    $this->has('The area of ' . $name($g['told']) . " is {$g['area']} square centimeters. What is the area of " . $name($g['asked']) . ',', $p);
                    $answers = [];
                    foreach ([[0.7, 1.0], [-2.0, 3.0]] as [$shift, $height]) {      // any trapezoid with these bases, then scaled to the area that is told
                        [$a, $b, $c, $d] = [[0, 0], [$g['ab'], 0], [$shift + $g['cd'], $height], [$shift, $height]];
                        $x = self::crossing($a, $c, $b, $d);
                        $areas = ['APB' => self::twiceArea([$a, $x, $b]), 'BPC' => self::twiceArea([$b, $x, $c]), 'CPD' => self::twiceArea([$c, $x, $d]), 'ABCD' => self::twiceArea([$a, $b, $c, $d])];
                        $answers[] = $this->whole($areas[$g['asked']] * $g['area'] / $areas[$g['told']], $p);
                    }
                    $this->assertCount(1, array_unique($answers));
                    return $answers[0];
                }
                $this->has("BM = {$g['bm']} cm and MC = {$g['mc']} cm", $p);
                $answers = [];
                foreach ([[0.6, 1.0], [-3.0, 2.5]] as $a) {
                    [$b, $c, $m] = [[0, 0], [$g['bm'] + $g['mc'], 0], [$g['bm'], 0]];
                    $d = [$a[0] + $c[0], $a[1]];
                    $x = self::crossing($a, $m, $b, $d);
                    if ($g['told'] === 'BD') {
                        $this->has("The diagonal BD is {$g['value']} cm long. How many centimeters long is BP?", $p);
                        $answers[] = $this->whole($g['value'] * hypot($x[0], $x[1]) / hypot($d[0], $d[1]), $p);
                        continue;
                    }
                    $this->has('The area of ' . $name($g['told']) . " is {$g['value']} square centimeters. What is the area of " . $name($g['asked']) . ',', $p);
                    $areas = ['ABCD' => self::twiceArea([$a, $b, $c, $d]), 'BPM' => self::twiceArea([$b, $x, $m]), 'PMCD' => self::twiceArea([$x, $m, $c, $d])];
                    $answers[] = $this->whole($areas[$g['asked']] * $g['value'] / $areas[$g['told']], $p);
                }
                $this->assertCount(1, array_unique($answers));
                return $answers[0];
            },
            'rotations_counting' => function (array $p, array $g): int {
                $key = json_encode($g);
                if ($g['kind'] === 'table') {
                    $n = $g['n'];
                    $this->has("round table with $n chairs", $p);
                    $this->has(['together' => ' sit next to each other?', 'apart' => ' not sit next to each other?', 'three' => 'these three sit in three chairs in a row', 'alternate' => 'no boy next to another boy and no girl next to another girl'][$g['how']], $p);
                    if ($g['how'] !== 'alternate') {
                        $this->has(['Five', 'Six', 'Seven'][$n - 5] . ' people', $p);
                    } else {
                        $word = ['two', 'three', 'four'][intdiv($n, 2) - 2];
                        $this->has(ucfirst($word) . " boys and $word girls", $p);
                    }
                    if (!isset(self::$counted[$key])) {
                        // every way to fill the numbered chairs; each seating is there once for each chair its first person could have
                        $count = 0;
                        foreach (self::orders(range(0, $n - 1)) as $chairOf) {
                            $next = static fn(int $one, int $other): bool => in_array(abs($chairOf[$one] - $chairOf[$other]), [1, $n - 1], true);
                            $count += match ($g['how']) {
                                'together' => $next(0, 1),
                                'apart' => !$next(0, 1),
                                'three' => (int)$next(0, 1) + (int)$next(1, 2) + (int)$next(0, 2) === 2,
                                'alternate' => count(array_unique(array_map(fn(int $person): int => $chairOf[$person] % 2, range(0, intdiv($n, 2) - 1)))) === 1,
                            } ? 1 : 0;
                        }
                        $this->assertSame(0, $count % $n);
                        self::$counted[$key] = intdiv($count, $n);
                    }
                    return self::$counted[$key];
                }
                // every coloring, each kept as the least of the forms it can be turned into
                $distinct = function (iterable $colorings, array $turns): int {
                    $seen = [];
                    foreach ($colorings as $coloring) {
                        $forms = array_map(fn(array $turn): string => implode('', array_map(fn(int $from) => $coloring[$from], $turn)), $turns);
                        $seen[min($forms)] = true;
                    }
                    return count($seen);
                };
                if ($g['kind'] === 'ring') {
                    $n = $g['beads'];
                    $this->has("A ring of $n beads is made", $p);
                    $this->has($g['red'] === null ? 'each bead is either red or blue' : "from {$g['red']} red beads and " . ($n - $g['red']) . ' blue beads', $p);
                    $this->has($g['flip'] ? 'turned around, or flipped over, to look' : 'flipping a ring over is not allowed', $p);
                    if (!isset(self::$counted[$key])) {
                        $turns = [];
                        for ($shift = 0; $shift < $n; $shift++) {
                            $turns[] = array_map(fn(int $i): int => ($i + $shift) % $n, range(0, $n - 1));
                            if ($g['flip']) {
                                $turns[] = array_map(fn(int $i): int => ($shift - $i + $n) % $n, range(0, $n - 1));
                            }
                        }
                        $rings = [];
                        foreach (self::lists([0, 1], $n) as $ring) {
                            if ($g['red'] === null || array_sum($ring) === $g['red']) {
                                $rings[] = $ring;
                            }
                        }
                        self::$counted[$key] = $distinct($rings, $turns);
                    }
                    return self::$counted[$key];
                }
                if ($g['kind'] === 'cube') {
                    $this->has([
                        '2 red' => 'red or blue, so that exactly 2 faces are red', '3 red' => 'red or blue, so that exactly 3 faces are red', '4 red' => 'red or blue, so that exactly 4 faces are red',
                        'any' => 'red or blue (the faces may all be one color)', 'three colors' => '2 faces are red, 2 are blue and 2 are green',
                    ][$g['paint']], $p);
                    if (!isset(self::$counted[$key])) {
                        $cubes = [];
                        foreach (self::lists(['r', 'b', 'g'], 6) as $cube) {
                            $times = array_count_values($cube) + ['r' => 0, 'b' => 0, 'g' => 0];
                            $fits = match ($g['paint']) {
                                'any' => $times['g'] === 0,
                                'three colors' => $times['r'] === 2 && $times['b'] === 2 && $times['g'] === 2,
                                default => $times['g'] === 0 && $times['r'] === (int)$g['paint'],
                            };
                            if ($fits) {
                                $cubes[] = $cube;
                            }
                        }
                        self::$counted[$key] = $distinct($cubes, self::cubeTurns());
                    }
                    return self::$counted[$key];
                }
                $side = $g['side'];
                $this->has("A $side by $side grid is made of " . ($side * $side) . " small squares, and exactly {$g['shaded']} of the small squares are shaded", $p);
                $this->has('rotated, without flipping it over', $p);
                if (!isset(self::$counted[$key])) {
                    $quarter = [];
                    foreach (range(0, $side * $side - 1) as $square) {
                        $quarter[] = ($square % $side) * $side + ($side - 1 - intdiv($square, $side));
                    }
                    $turns = [range(0, $side * $side - 1)];
                    for ($i = 1; $i < 4; $i++) {
                        $turns[] = array_map(fn(int $square): int => $quarter[$square], $turns[$i - 1]);
                    }
                    $grids = [];
                    for ($grid = 0; $grid < 1 << ($side * $side); $grid++) {
                        $squares = array_map('intval', str_split(str_pad(decbin($grid), $side * $side, '0', STR_PAD_LEFT)));
                        if (array_sum($squares) === $g['shaded']) {
                            $grids[] = $squares;
                        }
                    }
                    self::$counted[$key] = $distinct($grids, $turns);
                }
                return self::$counted[$key];
            },
            'number_theory_capstone' => function (array $p, array $g): int {
                if ($g['kind'] === 'factorials') {
                    $this->has("1! + 2! + 3! + … + {$g['n']}! is divided by {$g['divisor']}?", $p);
                    // all the way to the end, keeping only remainders
                    [$sum, $factorial] = [0, 1];
                    for ($i = 1; $i <= $g['n']; $i++) {
                        $factorial = ($factorial * $i) % $g['divisor'];
                        $sum = ($sum + $factorial) % $g['divisor'];
                    }
                    return $sum;
                }
                if ($g['kind'] === 'zeros') {
                    $this->has("The product {$g['first']} × " . ($g['first'] + $g['step']) . ' × ' . ($g['first'] + 2 * $g['step']) . ' × … × ' . number_format($g['last']) . ' of ', $p);
                    $this->has($g['step'] === 1 ? "all the whole numbers from {$g['first']} to {$g['last']}" : 'the first ' . intdiv($g['last'], $g['step']) . " positive multiples of {$g['step']}", $p);
                    [$twos, $fives] = [0, 0];
                    for ($term = $g['first']; $term <= $g['last']; $term += $g['step']) {
                        for ($x = $term; $x % 2 === 0; $x = intdiv($x, 2)) {
                            $twos++;
                        }
                        for ($x = $term; $x % 5 === 0; $x = intdiv($x, 5)) {
                            $fives++;
                        }
                    }
                    return min($twos, $fives);
                }
                [[$a, $e], [$b, $f]] = $g['terms'];
                $this->has("when $a" . self::sup($e) . " + $b" . self::sup($f) . " is divided by {$g['modulus']}?", $p);
                $sum = 0;
                foreach ($g['terms'] as [$base, $exponent]) {
                    $power = 1;
                    for ($i = 0; $i < $exponent; $i++) {
                        $power = ($power * $base) % $g['modulus'];
                    }
                    $sum += $power;
                }
                return $sum % $g['modulus'];
            },
            'probability_capstone' => function (array $p, array $g): array {
                if ($g['kind'] === 'length' || $g['kind'] === 'lead') {
                    $wins = $g['wins'];
                    $this->has("as soon as one team has won $wins games", $p);
                    [$won, $lost] = [$g['won'] ?? 0, $g['lost'] ?? 0];
                    if ($g['kind'] === 'lead') {
                        preg_match('/^The (\w+) and the (\w+) play .* So far the (\w+) have won (\d) games? and the (\w+) have won (\d) games?\. As a fraction, what is the probability that the (\w+) win the series\?$/', $p['prompt'], $m);
                        $this->assertSame([$m[1], $m[2], $m[1], (string)$won, $m[2], (string)$lost, $m[1]], array_slice($m, 1), $p['prompt']);
                    } else {
                        $this->has("the series lasts exactly {$g['games']} games?", $p);
                    }
                    // every way the games still possible could go, all played out whether they are needed or not
                    $most = 2 * $wins - 1 - $won - $lost;
                    $count = 0;
                    foreach (self::lists([0, 1], $most) as $results) {
                        $score = [$won, $lost];
                        foreach ($results as $game => $winner) {
                            $score[$winner]++;
                            if (max($score) === $wins) {
                                $count += ($g['kind'] === 'lead' ? $winner === 0 : $game + 1 === $g['games']) ? 1 : 0;
                                break;
                            }
                        }
                    }
                    return [$count, 2 ** $most];
                }
                $moves = $g['moves'];
                if ($g['kind'] === 'plane') {
                    $this->has("after $moves moves the bug is back at (0, 0)?", $p);
                    $count = 0;
                    foreach (self::lists([[0, 1], [0, -1], [1, 0], [-1, 0]], $moves) as $walk) {
                        $count += array_sum(array_column($walk, 0)) === 0 && array_sum(array_column($walk, 1)) === 0 ? 1 : 0;
                    }
                    return [$count, 4 ** $moves];
                }
                $this->has('starts at 0 on a number line', $p);
                $this->has($g['ask'] === 'never_negative' ? "never at a negative number at any time during its first $moves moves?" : ($g['place'] === 0 ? "after $moves moves the bug is back at 0?" : "after $moves moves the bug is at the number {$g['place']}?"), $p);
                $count = 0;
                foreach (self::lists([1, -1], $moves) as $walk) {
                    if ($g['ask'] === 'at') {
                        $count += array_sum($walk) === $g['place'] ? 1 : 0;
                        continue;
                    }
                    [$at, $lowest] = [0, 0];
                    foreach ($walk as $move) {
                        $at += $move;
                        $lowest = min($lowest, $at);
                    }
                    $count += $lowest === 0 ? 1 : 0;
                }
                return [$count, 2 ** $moves];
            },
            'algebra_capstone' => function (array $p, array $g): int {
                if ($g['kind'] === 'tank') {
                    [$x, $y, $z] = [$g['with_a'], $g['with_b'], $g['with_both']];
                    $this->has("fills in $x hours when the inlet and drain A are open, in $y hours when the inlet and drain B are open, and in $z hours when all three pipes are open", $p);
                    // the inlet alone takes t hours: drain A then lets out 1/t − 1/x of a tank an hour and drain B 1/t − 1/y, so with all three open 1/x + 1/y − 1/t of a tank is filled an hour, which must be 1/z (all times x·y·z·t)
                    return $this->only(range(1, min($x, $y) - 1), fn(int $t): bool => $y * $z * $t + $x * $z * $t - $x * $y * $z === $x * $y * $t, $p['prompt']);
                }
                if ($g['kind'] === 'gifts') {
                    [$p1, $q1] = $g['first'];
                    [$p2, $q2] = $g['second'];
                    $this->has("gave {$g['gives']} of them to", $p);
                    $this->has("would be $p1 : $q1. If instead", $p);
                    $this->has("gave {$g['gets']} of them to", $p);
                    $this->has("would be $p2 : $q2. How many", $p);
                    preg_match('/^(\w+) and (\w+) each have .* does (\w+) have\?$/', $p['prompt'], $m);
                    $this->assertSame($m[$g['ask'] === 'first' ? 1 : 2], $m[3]);
                    $pairs = [];
                    for ($one = $g['gives'] + 1; $one <= 400; $one++) {
                        for ($other = $g['gets'] + 1; $other <= 400; $other++) {
                            if ($q1 * ($one - $g['gives']) === $p1 * ($other + $g['gives']) && $q2 * ($one + $g['gets']) === $p2 * ($other - $g['gets'])) {
                                $pairs[] = [$one, $other];
                            }
                        }
                    }
                    $this->assertCount(1, $pairs, $p['prompt']);
                    return $pairs[0][$g['ask'] === 'first' ? 0 : 1];
                }
                preg_match('/^At a craft fair, (\d) \w+, (\d) \w+ and (\d) \w+ cost \$([\d,]+) in all, and (\d) \w+, (\d) \w+ and (\d) \w+ cost \$([\d,]+) in all\. How many dollars do 1 \w+, 1 \w+ and 1 \w+ cost together\?$/', $p['prompt'], $m);
                $this->assertSame(array_merge($g['first'], [$g['first_cost']], $g['second'], [$g['second_cost']]), array_map(fn(string $s): int => (int)str_replace(',', '', $s), array_slice($m, 1)), $p['prompt']);
                // every set of whole-dollar prices that fits: all of them give the same total for one of each
                $totals = [];
                foreach (self::lists(range(1, 40), 3) as $prices) {
                    $cost = static fn(array $c): int => $c[0] * $prices[0] + $c[1] * $prices[1] + $c[2] * $prices[2];
                    if ($cost($g['first']) === $g['first_cost'] && $cost($g['second']) === $g['second_cost']) {
                        $totals[array_sum($prices)] = true;
                    }
                }
                $this->assertCount(1, $totals, $p['prompt']);
                return array_key_first($totals);
            },
            'solid_capstone' => function (array $p, array $g): int {
                if ($g['kind'] === 'faces') {
                    $this->has('areas of ' . $g['faces'][0] . ', ' . $g['faces'][1] . ' and ' . $g['faces'][2] . ' square centimeters', $p);
                    $wanted = $g['faces'];
                    sort($wanted);
                    $boxes = [];
                    for ($a = 1; $a <= 20; $a++) {
                        for ($b = $a; $b <= 20; $b++) {
                            for ($c = $b; $c <= 20; $c++) {
                                if ([$a * $b, $a * $c, $b * $c] === $wanted) {
                                    $boxes[] = [$a, $b, $c];
                                }
                            }
                        }
                    }
                    $this->assertCount(1, $boxes, $p['prompt']);
                    [$a, $b, $c] = $boxes[0];
                    $this->has(['volume' => 'What is the volume of the box', 'edges' => 'sum of the lengths of all 12 edges', 'longest' => 'the longest edge'][$g['ask']], $p);
                    return ['volume' => $a * $b * $c, 'edges' => 4 * ($a + $b + $c), 'longest' => $c][$g['ask']];
                }
                if ($g['kind'] === 'cylinder') {
                    $this->has('radius that is ' . abs($g['radius']) . '% ' . ($g['radius'] > 0 ? 'greater' : 'less') . ' than the radius of an old cylinder, and a height that is ' . abs($g['height']) . '% ' . ($g['height'] > 0 ? 'greater' : 'less') . ' than the height', $p);
                    $this->has('The volume of the new cylinder is what percent of the volume of the old cylinder?', $p);
                    // a first cylinder of radius 100 and height 100 (π left out of both volumes)
                    $first = 100 * 100 * 100;
                    $second = (100 + $g['radius']) ** 2 * (100 + $g['height']);
                    $this->assertSame(0, (100 * $second) % $first);
                    return intdiv(100 * $second, $first);
                }
                // the scale m : n of the lengths, from the weights (as m³ : n³) or from the paint (as m² : n²)
                $scales = [];
                for ($m = 1; $m <= 12; $m++) {
                    for ($n = $m + 1; $n <= 12; $n++) {
                        if (self::gcd($m, $n) === 1) {
                            $scales[] = [$m, $n];
                        }
                    }
                }
                if ($g['ask'] === 'paint') {
                    $this->has("smaller statue weighs {$g['light']} kg and the larger weighs {$g['heavy']} kg. Painting the whole surface of the smaller statue takes {$g['less']} mL", $p);
                    [$m, $n] = $this->only($scales, fn(array $s): bool => $g['light'] * $s[1] ** 3 === $g['heavy'] * $s[0] ** 3, $p['prompt']);
                    $this->assertSame(0, ($g['less'] * $n * $n) % ($m * $m));
                    return intdiv($g['less'] * $n * $n, $m * $m);
                }
                $this->has("smaller statue takes {$g['less']} mL of paint, and painting the whole surface of the larger statue takes " . number_format($g['more']) . ' mL', $p);
                $this->has("The smaller statue weighs {$g['light']} kg. How many kilograms", $p);
                [$m, $n] = $this->only($scales, fn(array $s): bool => $g['less'] * $s[1] ** 2 === $g['more'] * $s[0] ** 2, $p['prompt']);
                $this->assertSame(0, ($g['light'] * $n ** 3) % ($m ** 3));
                return intdiv($g['light'] * $n ** 3, $m ** 3);
            },
        ], 250, 'AmcMixedPuzzles');
    }
}
