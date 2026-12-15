<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * Levels 17 to 20 of the multi-skill problems (MixedSkillsE): every answer
 * is worked out a second time, by listing, counting or acting the story out,
 * from the numbers read off the page.
 */
final class MixedSkillsETest extends TestCase
{
    use MixedSkillsChecks;

    /** A number as it is printed ("1,250") as a whole number. */
    private static function num(string $printed): int
    {
        return (int)str_replace(',', '', $printed);
    }

    /** Every match of the first group of $pattern in $text, as whole numbers. @return int[] */
    private static function nums(string $pattern, string $text): array
    {
        preg_match_all($pattern, $text, $m);
        return array_map([self::class, 'num'], $m[1]);
    }

    private static function prime(int $n): bool
    {
        if ($n < 2) {
            return false;
        }
        for ($d = 2; $d < $n; $d++) {
            if ($n % $d === 0) {
                return false;
            }
        }
        return true;
    }

    /** How many whole numbers divide $n, by trying them all. */
    private static function divisors(int $n, ?callable $only = null): int
    {
        $count = 0;
        for ($d = 1; $d <= $n; $d++) {
            if ($n % $d === 0 && ($only === null || $only($d))) {
                $count++;
            }
        }
        return $count;
    }

    /** The perimeter of a shape made of unit cells ("x,y" => true): the sides no other cell shares. */
    private static function perimeterOf(array $cells): int
    {
        $sides = 0;
        foreach (array_keys($cells) as $cell) {
            [$x, $y] = array_map('intval', explode(',', (string)$cell));
            foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dx, $dy]) {
                if (!isset($cells[($x + $dx) . ',' . ($y + $dy)])) {
                    $sides++;
                }
            }
        }
        return $sides;
    }

    /** How many routes going east or north from (x, y) to (east, north) do (or do not) go through a corner. */
    private static function routes(int $x, int $y, int $east, int $north, int $cx, int $cy, bool $seen): array
    {
        $seen = $seen || ($x === $cx && $y === $cy);
        if ($x === $east && $y === $north) {
            return $seen ? [1, 0] : [0, 1];
        }
        $through = $not = 0;
        if ($x < $east) {
            [$a, $b] = self::routes($x + 1, $y, $east, $north, $cx, $cy, $seen);
            $through += $a;
            $not += $b;
        }
        if ($y < $north) {
            [$a, $b] = self::routes($x, $y + 1, $east, $north, $cx, $cy, $seen);
            $through += $a;
            $not += $b;
        }
        return [$through, $not];
    }

    /** How many toothpicks or dots Figure n has, counted from how it is built. */
    private static function figure(string $pattern, int $n): int
    {
        switch ($pattern) {
            case 'squares':
            case 'grid':
                // every side of every small square, each counted once
                $sides = [];
                $rows = $pattern === 'grid' ? $n : 1;
                for ($x = 0; $x < $n; $x++) {
                    for ($y = 0; $y < $rows; $y++) {
                        $sides["h$x,$y"] = $sides['h' . $x . ',' . ($y + 1)] = $sides["v$x,$y"] = $sides['v' . ($x + 1) . ',' . $y] = true;
                    }
                }
                return count($sides);
            case 'triangles':
            case 'hexagons':
                [$first, $more] = $pattern === 'triangles' ? [3, 2] : [6, 5];
                $picks = $first;
                for ($i = 2; $i <= $n; $i++) {
                    $picks += $more;            // one side is shared with the shape before
                }
                return $picks;
            case 'dots':
                $dots = 0;
                for ($row = 1; $row <= $n; $row++) {
                    for ($d = 1; $d <= $row; $d++) {
                        $dots++;
                    }
                }
                return $dots;
            default:
                $picks = 0;
                for ($row = 1; $row <= $n; $row++) {
                    $picks += 3 * $row;         // a row of `row` new triangles, 3 toothpicks each
                }
                return $picks;
        }
    }

    /** @var array<string,array> every solution of a cryptarithm, by its text */
    private static array $solved = [];

    /**
     * Every way of putting different digits for the letters of "AB + CD = EF" or "AB × C = DE" (no number starting
     * with 0): each a map letter => digit. Tries every assignment.
     * @return array<int,array<string,int>>
     */
    private static function solutions(string $puzzle): array
    {
        if (isset(self::$solved[$puzzle])) {
            return self::$solved[$puzzle];
        }
        [$left, $right] = explode(' = ', $puzzle);
        $times = str_contains($left, '×');
        $terms = explode($times ? ' × ' : ' + ', $left);
        $words = array_merge($terms, [$right]);
        $letters = array_values(array_unique(array_filter(str_split(implode('', $words)), 'ctype_alpha')));
        $leading = [];
        foreach ($words as $word) {
            if (ctype_alpha($word[0])) {
                $leading[$word[0]] = true;
            }
        }
        // For a sum: what each letter is worth in (left side − right side), and what the written digits are worth.
        $worth = array_fill_keys($letters, 0);
        $fixed = 0;
        foreach ($words as $i => $word) {
            $sign = $i === count($words) - 1 ? -1 : 1;
            $place = 1;
            foreach (array_reverse(str_split($word)) as $ch) {
                if (ctype_alpha($ch)) {
                    $worth[$ch] += $sign * $place;
                } else {
                    $fixed += $sign * $place * (int)$ch;
                }
                $place *= 10;
            }
        }
        $value = static function (string $word, array $digit): int {
            $v = 0;
            foreach (str_split($word) as $ch) {
                $v = 10 * $v + (ctype_alpha($ch) ? $digit[$ch] : (int)$ch);
            }
            return $v;
        };
        $found = [];
        $digit = [];
        $try = function (int $at, int $used, int $sum) use (&$try, &$found, &$digit, $letters, $leading, $worth, $times, $terms, $right, $value): void {
            if ($at === count($letters)) {
                if ($times) {
                    $product = 1;
                    foreach ($terms as $term) {
                        $product *= $value($term, $digit);
                    }
                    if ($product === $value($right, $digit)) {
                        $found[] = $digit;
                    }
                } elseif ($sum === 0) {
                    $found[] = $digit;
                }
                return;
            }
            $letter = $letters[$at];
            for ($d = isset($leading[$letter]) ? 1 : 0; $d <= 9; $d++) {
                if (($used >> $d) & 1) {
                    continue;
                }
                $digit[$letter] = $d;
                $try($at + 1, $used | (1 << $d), $sum + $worth[$letter] * $d);
            }
        };
        $try(0, 0, $fixed);
        return self::$solved[$puzzle] = $found;
    }

    public function testEveryCryptarithmHasOneSolution(): void
    {
        $this->assertGreaterThanOrEqual(8, count(MixedSkillsE::CRYPTARITHMS));
        foreach (MixedSkillsE::CRYPTARITHMS as [$puzzle, $words]) {
            $this->assertCount(1, self::solutions($puzzle), $puzzle);
            foreach ($words as $word) {
                $this->assertStringContainsString($word, $puzzle);
            }
        }
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('MixedSkillsE', [
            // ── Level 17 ──
            'digit_sum_of_a_range' => function (array $p, array $g): int {
                // write every number and add its digits
                $this->assertSame(1, preg_match('/Every (whole|even|odd) number from (\d+) to (\d+) is/', $p['prompt'], $m));
                $sum = 0;
                for ($n = (int)$m[2]; $n <= (int)$m[3]; $n += $m[1] === 'whole' ? 1 : 2) {
                    $sum += array_sum(str_split((string)$n));
                }
                $this->assertSame($m[1] === 'even' ? 2 : 1, (int)$m[2], 'it starts with the first number of its kind');
                if ($m[1] !== 'whole') {
                    $this->assertSame((int)$m[2] % 2, (int)$m[3] % 2, 'the last number is of the kind that is written');
                }
                return $sum;
            },
            'ages_from_a_product' => function (array $p, array $g): int {
                // every set of three ages with the product; keep those with the sum and the clue: there must be one
                $this->assertSame(1, preg_match('/product of the three ages is (\d+), and the sum of the three ages is (\d+)\./', $p['prompt'], $m));
                $this->assertSame(1, preg_match('/How old is the (oldest|youngest) child\?$/', $p['prompt'], $ask));
                $young = str_contains($p['prompt'], 'two youngest are twins');
                $old = str_contains($p['prompt'], 'two oldest are twins');
                $fit = [];
                for ($a = 1; $a <= (int)$m[1]; $a++) {
                    for ($b = $a; $a * $b <= (int)$m[1]; $b++) {
                        $c = intdiv((int)$m[1], $a * $b);
                        if ($a * $b * $c !== (int)$m[1] || $c < $b || $a + $b + $c !== (int)$m[2]) {
                            continue;
                        }
                        if (($young && !($a === $b && $b < $c)) || ($old && !($a < $b && $b === $c))) {
                            continue;
                        }
                        $fit[] = [$a, $b, $c];
                    }
                }
                $this->assertCount(1, $fit, 'exactly one family fits: ' . $p['prompt']);
                [$a, $b, $c] = $fit[0];
                // "the oldest" and "the youngest" must each be one child, or twins of the same age are not asked for
                $this->assertTrue($ask[1] === 'oldest' ? ($b < $c || $young) : ($a < $b || $old), $p['prompt']);
                $this->assertFalse($ask[1] === 'oldest' && $b === $c, $p['prompt']);
                $this->assertFalse($ask[1] === 'youngest' && $a === $b, $p['prompt']);
                return $ask[1] === 'oldest' ? $c : $a;
            },
            'snail_in_a_well' => function (array $p, array $g): int {
                // act it out, day by day
                if ($g['story'] === 'money') {
                    $this->assertSame(1, preg_match('/earns \$(\d+), and every Sunday \w+ spends \$(\d+)\. .* first have \$(\d+) or more/', $p['prompt'], $m));
                    [$up, $down, $goal] = [(int)$m[1], (int)$m[2], (int)$m[3]];
                } else {
                    $this->assertSame(1, preg_match('/(\d+) (?:feet deep|inches tall)\. .* up (\d+) (?:feet|inches), and .* back (?:down )?(\d+) (?:foot|feet|inch|inches)\./', $p['prompt'], $m));
                    [$goal, $up, $down] = [(int)$m[1], (int)$m[2], (int)$m[3]];
                }
                $at = 0;
                for ($day = 1; ; $day++) {
                    $at += $up;
                    if ($at >= $goal) {
                        return $day;
                    }
                    $at -= $down;
                }
            },
            'clock_hands' => function (array $p, array $g): int {
                // move the hands a minute at a time, in half degrees: the hour hand 1, the minute hand 12
                if ($g['kind'] === 'turn') {
                    $this->assertSame(1, preg_match('/between (\d+):(\d\d) p\.m\. and (\d+):(\d\d) p\.m\. on the same day\?$/', $p['prompt'], $m));
                    $halves = 0;
                    for ($t = 60 * (int)$m[1] + (int)$m[2]; $t < 60 * (int)$m[3] + (int)$m[4]; $t++) {
                        $halves++;
                    }
                    $this->assertSame(0, $halves % 2);
                    $this->assertLessThan(12, (int)$m[3]);
                    return intdiv($halves, 2);
                }
                $this->assertSame(1, preg_match('/at exactly (\d+):(\d\d)\?$/', $p['prompt'], $m));
                [$hourHand, $minuteHand] = [0, 0];
                for ($t = 0; $t < 60 * ((int)$m[1] % 12) + (int)$m[2]; $t++) {
                    $hourHand = ($hourHand + 1) % 720;
                    $minuteHand = ($minuteHand + 12) % 720;
                }
                $apart = abs($hourHand - $minuteHand);
                $apart = min($apart, 720 - $apart);
                $this->assertSame(0, $apart % 2, 'a whole number of degrees');
                $this->assertNotSame(360, $apart, 'a straight line has no smaller angle');
                $this->assertNotSame(0, $apart);
                return intdiv($apart, 2);
            },
            'three_workers' => function (array $p, array $g): int {
                // give the job a number of parts every rate divides, then work hour by hour
                $times = self::nums('/ in (\d+) (?:hours|minutes|days)\./', $p['prompt']);
                $this->assertCount(3, $times);
                [$ab, $bc, $ac] = $times;
                $job = 2 * $ab * $bc * $ac;
                $all = intdiv(intdiv($job, $ab) + intdiv($job, $bc) + intdiv($job, $ac), 2);    // each worker is in two of the pairs
                $rates = ['A' => $all - intdiv($job, $bc), 'B' => $all - intdiv($job, $ac), 'C' => $all - intdiv($job, $ab)];
                if (preg_match('/does pipe ([ABC]) take to fill it alone\?$/', $p['prompt'], $m) === 1) {
                    $rate = $rates[$m[1]];
                } elseif (preg_match('/does (\w+) take, working alone\?$/', $p['prompt'], $m) === 1) {
                    $this->assertSame(1, preg_match('/^(\w+) and (\w+) together can .*?\. \w+ and (\w+) together/', $p['prompt'], $who));
                    $rate = $rates[['A', 'B', 'C'][array_search($m[1], [$who[1], $who[2], $who[3]], true)]];
                } else {
                    $this->assertMatchesRegularExpression('/do all three (pipes )?take/', $p['prompt']);
                    $rate = $all;
                }
                $this->assertGreaterThan(0, min($rates), 'everyone does some of the work');
                $done = 0;
                for ($t = 0; $done < $job; $t++) {
                    $done += $rate;
                }
                $this->assertSame($job, $done, 'the job ends on a whole hour: ' . $p['prompt']);
                return $t;
            },
            'palindromes' => function (array $p, array $g): int {
                // look at every number of that length
                $this->assertSame(1, preg_match('/How many (three|four|five)-digit palindromes are (even|divisible by (\d+))\?$/', $p['prompt'], $m));
                $digits = ['three' => 3, 'four' => 4, 'five' => 5][$m[1]];
                $by = $m[2] === 'even' ? 2 : (int)$m[3];
                $count = 0;
                for ($n = 10 ** ($digits - 1); $n < 10 ** $digits; $n++) {
                    if (strrev((string)$n) === (string)$n && $n % $by === 0) {
                        $count++;
                    }
                }
                return $count;
            },

            // ── Level 18 ──
            'last_digit_of_a_power' => function (array $p, array $g): int {
                // multiply again and again, keeping only the ones digit
                $ones = static function (int $base, int $power): int {
                    $d = 1;
                    for ($i = 0; $i < $power; $i++) {
                        $d = ($d * $base) % 10;
                    }
                    return $d;
                };
                if ($g['kind'] === 'count') {
                    $this->assertSame(1, preg_match('/^The powers of (\d+) are .* from 1 to (\d+) does \d+ⁿ have a ones digit of (\d)\?$/u', $p['prompt'], $m));
                    $count = 0;
                    for ($n = 1; $n <= (int)$m[2]; $n++) {
                        $count += $ones((int)$m[1], $n) === (int)$m[3] ? 1 : 0;
                    }
                    $this->assertGreaterThan(0, $count);
                    return $count;
                }
                $this->assertSame(1, preg_match('/^In this problem, (\d+)(\S+) means (\d+) copies of (\d+) multiplied together, and (\d+)(\S+) means (\d+) copies of (\d+) multiplied together\. What is the ones digit of (\S+) ([+×]) (\S+)\?$/u', $p['prompt'], $m));
                $this->assertSame($m[1], $m[4]);
                $this->assertSame($m[5], $m[8]);
                $this->assertSame($m[1] . $m[2], $m[9]);
                $this->assertSame($m[5] . $m[6], $m[11]);
                $raised = static fn(string $s): string => strtr($s, ['⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9']);
                $this->assertSame($m[3], $raised($m[2]));
                $this->assertSame($m[7], $raised($m[6]));
                [$x, $y] = [$ones((int)$m[1], (int)$m[3]), $ones((int)$m[5], (int)$m[7])];
                return ($m[10] === '+' ? $x + $y : $x * $y) % 10;
            },
            'number_of_factors' => function (array $p, array $g): int {
                // try every possible factor
                if (preg_match('/^The number N is ([\d ×]+)\./u', $p['prompt'], $m) === 1) {
                    return self::divisors((int)array_product(array_map('intval', explode(' × ', $m[1]))));
                }
                if (preg_match('/smallest whole number that has exactly (\d+) factors\?$/', $p['prompt'], $m) === 1) {
                    for ($n = 1; self::divisors($n) !== (int)$m[1]; $n++);
                    return $n;
                }
                $this->assertSame(1, preg_match('/How many of the factors of (\d+) are (odd numbers|even numbers|multiples of (\d+))\?$/', $p['prompt'], $m));
                $only = match ($m[2]) {
                    'odd numbers' => static fn(int $d): bool => $d % 2 === 1,
                    'even numbers' => static fn(int $d): bool => $d % 2 === 0,
                    default => static fn(int $d): bool => $d % (int)$m[3] === 0,
                };
                return self::divisors((int)$m[1], $only);
            },
            'trains_passing' => function (array $p, array $g): int {
                // meters per second from the meters of an hour, then second by second
                $speeds = self::nums('/(\d+) kilometers per hour/', $p['prompt']);
                $lengths = self::nums('/([\d,]+) meters long/', $p['prompt']);
                $perSecond = [];
                foreach ($speeds as $kmh) {
                    $this->assertSame(0, ($kmh * 1000) % 3600);
                    $perSecond[] = intdiv($kmh * 1000, 3600);
                }
                if ($g['kind'] === 'length') {
                    $this->assertSame(1, preg_match('/, (\d+) seconds pass\. How many meters long is the train\?$/', $p['prompt'], $m));
                    $this->assertCount(1, $lengths);
                    $front = 0;                     // how far the front is past the mouth of the tunnel
                    for ($t = 0; $t < (int)$m[1]; $t++) {
                        $front += $perSecond[0];
                    }
                    $this->assertGreaterThan($lengths[0], $front);
                    return $front - $lengths[0];    // the back has just come out
                }
                $this->assertCount(2, $lengths);
                if ($g['kind'] === 'through') {
                    $this->assertCount(1, $speeds);
                    $closing = $perSecond[0];
                } else {
                    $this->assertCount(2, $speeds);
                    $this->assertSame($g['kind'] === 'opposite', str_contains($p['prompt'], 'toward each other'));
                    $this->assertSame($g['kind'] === 'overtake', str_contains($p['prompt'], 'going the same way'));
                    $closing = $g['kind'] === 'opposite' ? $perSecond[0] + $perSecond[1] : $perSecond[0] - $perSecond[1];
                    $this->assertGreaterThan(0, $closing);
                }
                $covered = 0;
                for ($t = 0; $covered < $lengths[0] + $lengths[1]; $t++) {
                    $covered += $closing;
                }
                $this->assertSame($lengths[0] + $lengths[1], $covered, 'a whole number of seconds: ' . $p['prompt']);
                return $t;
            },
            'staircase_shape' => function (array $p, array $g): int {
                // draw it on squared paper and count the sides on the outside
                if ($g['kind'] === 'corners') {
                    $this->assertSame(1, preg_match('/is (\d+) cm long\. A square with sides of (\d+) cm .* an area of (\d+) square centimeters\./', $p['prompt'], $m));
                    [$long, $cut, $area] = [(int)$m[1], (int)$m[2], (int)$m[3]];
                    $found = [];
                    for ($wide = 2 * $cut + 1; $wide <= 60; $wide++) {
                        $cells = [];
                        for ($x = 0; $x < $long; $x++) {
                            for ($y = 0; $y < $wide; $y++) {
                                if (($x < $cut || $x >= $long - $cut) && ($y < $cut || $y >= $wide - $cut)) {
                                    continue;       // a corner that was cut away
                                }
                                $cells["$x,$y"] = true;
                            }
                        }
                        if (count($cells) === $area) {
                            $found[] = self::perimeterOf($cells);
                        }
                    }
                    $this->assertCount(1, $found, $p['prompt']);
                    return $found[0];
                }
                $this->assertSame(1, preg_match('/made of (\d+) square tiles, each with sides of (\d+) cm, .* each row has (\d) tiles? fewer/', $p['prompt'], $m));
                $cells = [];
                for ($row = 0, $width = 1; count($cells) < (int)$m[1]; $row++, $width += (int)$m[3]) {
                    for ($x = 0; $x < $width; $x++) {
                        $cells["$x,$row"] = true;
                    }
                }
                $this->assertCount((int)$m[1], $cells, 'the tiles make whole rows: ' . $p['prompt']);
                return self::perimeterOf($cells) * (int)$m[2];
            },
            'groups_and_means' => function (array $p, array $g): int {
                // try every size for the group asked for
                $means = self::nums('/ is (\d+)(?: grams)?[,.]/', $p['prompt']);
                $this->assertCount(3, $means, $p['prompt']);
                [$m1, $m2, $mean] = $means;
                $fit = [];
                if (preg_match('/(?:has|holds) (\d+) (?:students|members|pieces)/', $p['prompt'], $m) === 1) {
                    for ($second = 1; $second < (int)$m[1]; $second++) {
                        if ($m1 * ((int)$m[1] - $second) + $m2 * $second === $mean * (int)$m[1]) {
                            $fit[] = $second;
                        }
                    }
                } else {
                    $this->assertSame(1, preg_match('/exactly (\d+) /', $p['prompt'], $m));
                    for ($second = 1; $second <= 500; $second++) {
                        if ($m1 * (int)$m[1] + $m2 * $second === $mean * ((int)$m[1] + $second)) {
                            $fit[] = $second;
                        }
                    }
                }
                $this->assertCount(1, $fit, $p['prompt']);
                // the group asked for is the second one named
                $this->assertSame(1, preg_match('/of the ([a-z ]+?) is \d+(?: grams)?, the mean (?:score|weight) of the ([a-z ]+?) is \d+(?: grams)?, and .* How many ([a-z ]+) are in the/', $p['prompt'], $names));
                $this->assertSame($names[2], $names[3]);
                $this->assertNotSame($names[1], $names[2]);
                return $fit[0];
            },
            'tank_and_weights' => function (array $p, array $g): int {
                // try every weight for the empty container
                $parts = ['half full' => [1, 2], 'one third full' => [1, 3], 'two thirds full' => [2, 3], 'one quarter full' => [1, 4], 'three quarters full' => [3, 4],
                    'one fifth full' => [1, 5], 'two fifths full' => [2, 5], 'three fifths full' => [3, 5]];
                $this->assertSame(1, preg_match('/ weighs ([\d,]+) (\w+)\. When the \w+ is only ([a-z ]+), it weighs ([\d,]+) \w+\. How many \w+ does the (?:empty (\w+) weigh|\w+ weigh when it is ([a-z ]+))\?$/', $p['prompt'], $m));
                [$full, $part] = [self::num($m[1]), self::num($m[4])];
                [$top, $bottom] = $parts[$m[3]];
                $fit = [];
                for ($empty = 1; $empty < $part; $empty++) {
                    if ($bottom * ($part - $empty) === $top * ($full - $empty)) {
                        $fit[] = $empty;
                    }
                }
                $this->assertCount(1, $fit, $p['prompt']);
                if (($m[6] ?? '') === '') {
                    return $fit[0];
                }
                [$top2, $bottom2] = $parts[$m[6]];
                $this->assertNotSame($m[3], $m[6]);
                $this->assertSame(0, (($full - $fit[0]) * $top2) % $bottom2, 'a whole number: ' . $p['prompt']);
                return $fit[0] + intdiv(($full - $fit[0]) * $top2, $bottom2);
            },

            // ── Level 19 ──
            'three_remainders' => function (array $p, array $g): int {
                // try 1, 2, 3, … until every condition holds
                if ($g['kind'] === 'same') {
                    $this->assertSame(1, preg_match('/ of ((?:\d+, )*\d+ or \d+), exactly (\d+) \w+ (?:is|are) left over each time\. When .* of (\d+), none are left over\./', $p['prompt'], $m));
                    $sizes = array_map('intval', preg_split('/, | or /', $m[1]));
                    $this->assertGreaterThanOrEqual(3, count($sizes));
                    for ($n = 1; ; $n++) {
                        $ok = $n % (int)$m[3] === 0;
                        foreach ($sizes as $size) {
                            $ok = $ok && $n % $size === (int)$m[2] && (int)$m[2] < $size;
                        }
                        if ($ok) {
                            $this->assertGreaterThan(max($sizes), $n, 'there are enough to pack');
                            return $n;
                        }
                        $this->assertLessThan(100000, $n);
                    }
                }
                $this->assertSame(3, preg_match_all('/remainder of (\d+) when it is divided by (\d+)/', $p['prompt'], $m));
                [$low, $high] = [0, 0];
                if (preg_match('/greater than ([\d,]+) and less than ([\d,]+)\. What is the number\?$/', $p['prompt'], $b) === 1) {
                    [$low, $high] = [self::num($b[1]), self::num($b[2])];
                } else {
                    $this->assertStringEndsWith('What is the smallest number it could be?', $p['prompt']);
                }
                $fit = [];
                for ($n = $low + 1; $high === 0 ? $fit === [] : $n < $high; $n++) {
                    $ok = true;
                    foreach ($m[1] as $i => $rem) {
                        $ok = $ok && $n % (int)$m[2][$i] === (int)$rem;
                    }
                    if ($ok) {
                        $fit[] = $n;
                    }
                    $this->assertLessThan(100000, $n);
                }
                $this->assertCount(1, $fit, $p['prompt']);
                return $fit[0];
            },
            'grid_paths' => function (array $p, array $g): int {
                // walk every route
                $this->assertSame(1, preg_match('/which is (\d+) blocks east and (\d+) blocks north of home, .* street corner (\d+) blocks? east and (\d+) blocks? north of home\. How many different routes from home to [a-z ]+ (do NOT go|go) through the corner/', $p['prompt'], $m));
                [$through, $not] = self::routes(0, 0, (int)$m[1], (int)$m[2], (int)$m[3], (int)$m[4], false);
                $this->assertGreaterThan(0, $through);
                $this->assertGreaterThan(0, $not);
                return $m[5] === 'go' ? $through : $not;
            },
            'largest_with_property' => function (array $p, array $g): int {
                // look at every number of that length and keep the ones that fit
                if (preg_match('/^What is the (largest|smallest) three-digit number that is exactly (\d+) times the sum of its digits\?$/', $p['prompt'], $m) === 1) {
                    $fit = [];
                    for ($n = 100; $n <= 999; $n++) {
                        if ($n === (int)$m[2] * array_sum(str_split((string)$n))) {
                            $fit[] = $n;
                        }
                    }
                    $this->assertGreaterThanOrEqual(2, count($fit), $p['prompt']);
                    return $m[1] === 'largest' ? end($fit) : $fit[0];
                }
                $this->assertSame(1, preg_match('/^What is the (largest|smallest) (three|four|five)-digit number that is divisible by (\d+) and has (three|four|five) different digits\?$/', $p['prompt'], $m));
                $this->assertSame($m[2], $m[4]);
                $digits = ['three' => 3, 'four' => 4, 'five' => 5][$m[2]];
                $fit = [];
                for ($n = (int)$m[3]; $n < 10 ** $digits; $n += (int)$m[3]) {
                    if ($n >= 10 ** ($digits - 1) && count(count_chars((string)$n, 1)) === $digits) {
                        $fit[] = $n;
                    }
                }
                return $m[1] === 'largest' ? end($fit) : $fit[0];
            },
            'alternating_sum' => function (array $p, array $g): int {
                // add and subtract every term
                if (preg_match('/What is the value of (\d+) × (\d+) − (\d+) × (\d+) \+ (\d+) × (\d+) − (\d+) × (\d+) \+ … \+ 2 × 2 − 1 × 1\?$/u', $p['prompt'], $m) === 1) {
                    $this->assertSame([$m[1], $m[3], $m[5], $m[7]], [$m[2], $m[4], $m[6], $m[8]]);
                    $this->assertSame([(int)$m[1] - 1, (int)$m[1] - 2, (int)$m[1] - 3], [(int)$m[3], (int)$m[5], (int)$m[7]]);
                    $this->assertSame(0, (int)$m[1] % 2, 'the last pair is 2 × 2 − 1 × 1');
                    $value = 0;
                    for ($k = (int)$m[1]; $k >= 1; $k--) {
                        $value += ($k % 2 === 0 ? 1 : -1) * $k * $k;
                    }
                    return $value;
                }
                $this->assertSame(1, preg_match('/go down by (\d+) each time, .* What is the value of (\d+) − (\d+) \+ (\d+) − (\d+) \+ … ([+−]) (\d+) ([+−]) (\d+)\?$/u', $p['prompt'], $m));
                [$step, $first, $last] = [(int)$m[1], (int)$m[2], (int)$m[9]];
                $this->assertSame([$first - $step, $first - 2 * $step, $first - 3 * $step, $last + $step], [(int)$m[3], (int)$m[4], (int)$m[5], (int)$m[7]]);
                $this->assertNotSame($m[6], $m[8]);
                $value = 0;
                $sign = 1;
                $signs = [];
                for ($term = $first; $term >= $last; $term -= $step) {
                    $value += $sign * $term;
                    $this->assertGreaterThanOrEqual(0, $value, 'never below zero on the way');
                    $signs[$term] = $sign;
                    $sign = -$sign;
                }
                $this->assertSame($m[8] === '+' ? 1 : -1, $signs[$last] ?? 0, 'the last term has the sign that is printed: ' . $p['prompt']);
                $this->assertGreaterThan(8, count($signs));
                return $value;
            },
            'profit_and_discount' => function (array $p, array $g): int {
                // follow the money step by step (in hundredths of a cent, so nothing is rounded)
                if ($g['kind'] === 'dollars') {
                    $this->assertSame(1, preg_match('/for \$(\d+)\. It marks the price up by (\d+)% .* at (\d+)% off the marked price\./', $p['prompt'], $m));
                    $paid = (int)$m[1] * 10000;
                    $marked = $paid + intdiv($paid, 100) * (int)$m[2];
                    $sold = $marked - intdiv($marked, 100) * (int)$m[3];
                    $this->assertSame(0, ($sold - $paid) % 10000, 'whole dollars');
                    $this->assertGreaterThan(0, $sold - $paid);
                    return intdiv($sold - $paid, 10000);
                }
                if ($g['kind'] === 'two') {
                    $this->assertSame(1, preg_match('/is cut by (\d+)%\. A week later the new price is cut by (\d+)% of the new price\./', $p['prompt'], $m));
                    $price = 10000;
                    $price -= intdiv($price, 100) * (int)$m[1];
                    $this->assertSame(0, ($price * (int)$m[2]) % 100);
                    $price -= intdiv($price * (int)$m[2], 100);
                    $this->assertSame(0, $price % 100, 'a whole percent');
                    return intdiv(10000 - $price, 100);
                }
                if ($g['kind'] === 'percent') {
                    $this->assertSame(1, preg_match('/up by (\d+)% of what the shop paid for it\. .* at (\d+)% off the marked price\./', $p['prompt'], $m));
                    $marked = 10000 + 100 * (int)$m[1];
                    $sold = $marked - intdiv($marked, 100) * (int)$m[2];
                    $this->assertSame(0, $sold % 100, 'a whole percent');
                    $this->assertGreaterThan(10000, $sold);
                    return intdiv($sold - 10000, 100);
                }
                $this->assertSame(1, preg_match('/for \$(\d+) and marks the price up by (\d+)% of what it paid\. .* less than the \$(\d+) it paid\?$/', $p['prompt'], $m));
                $this->assertSame($m[1], $m[3]);
                $paid = (int)$m[1] * 10000;
                $marked = $paid + intdiv($paid, 100) * (int)$m[2];
                $most = -1;
                for ($off = 0; $off <= 100; $off++) {
                    if ($marked - intdiv($marked, 100) * $off >= $paid) {
                        $most = $off;
                    }
                }
                return $most;
            },
            'figure_patterns' => function (array $p, array $g): int {
                // build each figure and count what it is made of
                $word = ['squares' => 'adds one more square to', 'triangles' => 'adds one more triangle to', 'hexagons' => 'hexagon', 'dots' => 'single dot', 'bigtriangle' => 'bigger triangle', 'grid' => '2 by 2 grid'][$g['pattern']];
                $this->assertStringContainsString($word, $p['prompt']);
                $this->assertSame(1, preg_match_all('/Figure 1 is/', $p['prompt']));
                // the sizes the words give for the first three figures are the ones counted here
                $told = self::nums('/(?:made of|so it has|uses|from|and Figure 3 uses) (\d+)(?: toothpicks| dots|\.)/', $p['prompt']);
                $firstThree = [self::figure($g['pattern'], 1), self::figure($g['pattern'], 2), self::figure($g['pattern'], 3)];
                $this->assertSame($g['pattern'] === 'dots' ? array_slice($firstThree, 1) : $firstThree, $told, $p['prompt']);
                if (preg_match('/How many (?:toothpicks|dots) are in Figure (\d+)\?$/', $p['prompt'], $m) === 1) {
                    return self::figure($g['pattern'], (int)$m[1]);
                }
                if (preg_match('/to make all of Figures 1 to (\d+), each one separately\?$/', $p['prompt'], $m) === 1) {
                    $total = 0;
                    for ($n = 1; $n <= (int)$m[1]; $n++) {
                        $total += self::figure($g['pattern'], $n);
                    }
                    return $total;
                }
                $this->assertSame(1, preg_match('/first figure that has more than ([\d,]+) (?:toothpicks|dots)\?$/', $p['prompt'], $m));
                for ($n = 1; self::figure($g['pattern'], $n) <= self::num($m[1]); $n++);
                return $n;
            },

            // ── Level 20 ──
            'prime_puzzles' => function (array $p, array $g): int {
                // list every candidate: exactly one must fit
                $fit = [];
                if (preg_match('/^A two-digit prime number has digits that add up to (\d+)\. .* and it is (smaller|larger) than the first one\./', $p['prompt'], $m) === 1) {
                    for ($n = 10; $n <= 99; $n++) {
                        $swapped = (int)strrev((string)$n);
                        if (self::prime($n) && self::prime($swapped) && $swapped !== $n && $n % 10 !== 0 && intdiv($n, 10) + $n % 10 === (int)$m[1] && ($m[2] === 'smaller' ? $swapped < $n : $swapped > $n)) {
                            $fit[] = $n;
                        }
                    }
                } elseif (preg_match('/^The sum of three different prime numbers is (\d+)\. The largest of the three is (\d+) more than the middle one\. What is the (largest of the three primes|product of the two smaller primes)\?$/', $p['prompt'], $m) === 1) {
                    for ($a = 2; $a < (int)$m[1]; $a++) {
                        for ($b = $a + 1; $a + $b < (int)$m[1]; $b++) {
                            $c = (int)$m[1] - $a - $b;
                            if ($c > $b && $c - $b === (int)$m[2] && self::prime($a) && self::prime($b) && self::prime($c)) {
                                $fit[] = $m[3][0] === 'l' ? $c : $a * $b;
                            }
                        }
                    }
                } elseif (preg_match('/^Two prime numbers add up to a third prime number\. The third prime number is greater than (\d+) and less than (\d+)\. What is the product of the first two prime numbers\?$/', $p['prompt'], $m) === 1) {
                    for ($a = 2; $a < (int)$m[2]; $a++) {
                        for ($b = $a; $a + $b < (int)$m[2]; $b++) {
                            if ($a + $b > (int)$m[1] && self::prime($a) && self::prime($b) && self::prime($a + $b)) {
                                $fit[] = $a * $b;
                            }
                        }
                    }
                } else {
                    $this->assertSame(1, preg_match('/^Two prime numbers have a sum of (\d+)\. What is the product of the two prime numbers\?$/', $p['prompt'], $m));
                    for ($a = 2; 2 * $a <= (int)$m[1]; $a++) {
                        if (self::prime($a) && self::prime((int)$m[1] - $a)) {
                            $fit[] = $a * ((int)$m[1] - $a);
                        }
                    }
                }
                $this->assertCount(1, $fit, $p['prompt']);
                return $fit[0];
            },
            'couples_handshakes' => function (array $p, array $g): int {
                // give everyone a group and count the pairs of people in different groups
                $shakes = static function (array $groupOf): int {
                    $count = 0;
                    for ($i = 0; $i < count($groupOf); $i++) {
                        for ($j = $i + 1; $j < count($groupOf); $j++) {
                            $count += $groupOf[$i] !== $groupOf[$j] ? 1 : 0;
                        }
                    }
                    return $count;
                };
                $couples = static function (int $n): array {
                    $groupOf = [];
                    for ($c = 0; $c < $n; $c++) {
                        array_push($groupOf, $c, $c);
                    }
                    return $groupOf;
                };
                if (preg_match('/^At a party there are (\d+) married couples and nobody else\./', $p['prompt'], $m) === 1) {
                    return $shakes($couples((int)$m[1]));
                }
                if (preg_match('/^At a tournament there are (\d+) teams of (\d+) players each\./', $p['prompt'], $m) === 1) {
                    $groupOf = [];
                    for ($i = 0; $i < (int)$m[1] * (int)$m[2]; $i++) {
                        $groupOf[] = $i % (int)$m[1];
                    }
                    return $shakes($groupOf);
                }
                if (preg_match('/^There are (\d+) people at a party, and (\d+) of them are from one family\. .* that the (\d+) people of the family/', $p['prompt'], $m) === 1) {
                    $this->assertSame($m[2], $m[3]);
                    $groupOf = [];
                    for ($i = 0; $i < (int)$m[1]; $i++) {
                        $groupOf[] = $i < (int)$m[2] ? 0 : $i;      // the family is one group, everyone else is alone
                    }
                    return $shakes($groupOf);
                }
                $this->assertSame(1, preg_match('/^Only married couples are at a party\. .* There are (\d+) handshakes in all\./', $p['prompt'], $m));
                for ($n = 1; $shakes($couples($n)) < (int)$m[1]; $n++);
                $this->assertSame((int)$m[1], $shakes($couples($n)), $p['prompt']);
                return $n;
            },
            'candles_and_tanks' => function (array $p, array $g): int {
                // go forward a minute (or a week) at a time and note every moment it is true: there must be one
                $this->assertSame(1, preg_match('/exactly (twice|three times|four times) as (?:tall|much)/', $p['prompt'], $w));
                $times = ['twice' => 2, 'three times' => 3, 'four times' => 4][$w[1]];
                $fit = [];
                if ($g['kind'] === 'candles') {
                    $this->assertSame(1, preg_match('/thin candle burns down completely in (\d+) hours, and the thick candle burns down completely in (\d+) hours/', $p['prompt'], $m));
                    [$thin, $thick] = [60 * (int)$m[1], 60 * (int)$m[2]];     // minutes each lasts
                    for ($t = 1; $t < $thin; $t++) {
                        // heights as fractions of the start: (thick − t)/thick and (thin − t)/thin
                        if (($thick - $t) * $thin === $times * ($thin - $t) * $thick) {
                            $fit[] = $t;
                        }
                    }
                } elseif ($g['kind'] === 'tanks') {
                    $this->assertSame(1, preg_match('/^Tank A holds ([\d,]+) liters of water and Tank B holds ([\d,]+) liters\. .* Tank A loses (\d+) liters? every minute and Tank B loses (\d+) liters? every minute\./', $p['prompt'], $m));
                    [$a, $b] = [self::num($m[1]), self::num($m[2])];
                    for ($t = 1; $a > 0 && $b > 0; $t++) {
                        $a -= (int)$m[3];
                        $b -= (int)$m[4];
                        if ($b > 0 && $a === $times * $b) {
                            $fit[] = $t;
                        }
                    }
                } else {
                    $this->assertSame(1, preg_match('/^(\w+) has \$(\d+) and saves \$(\d+) more every week\. (\w+) has \$(\d+) and saves \$(\d+) more every week\. .* does (\w+) have exactly [a-z ]+ as much money as (\w+)\?$/', $p['prompt'], $m));
                    $this->assertSame([$m[1], $m[4]], [$m[7], $m[8]]);
                    [$a, $b] = [(int)$m[2], (int)$m[5]];
                    $this->assertNotSame($a, $times * $b, 'not true at the start');
                    for ($t = 1; $t <= 2000; $t++) {
                        $a += (int)$m[3];
                        $b += (int)$m[6];
                        if ($a === $times * $b) {
                            $fit[] = $t;
                        }
                    }
                }
                $this->assertCount(1, $fit, $p['prompt']);
                return $fit[0];
            },
            'overlapping_squares' => function (array $p, array $g): int {
                // try every area for the overlap
                $this->assertSame(1, preg_match('/overlap is 1\/(\d+) of the small square and 1\/(\d+) of the large square\./', $p['prompt'], $m));
                [$ofSmall, $ofLarge] = [(int)$m[1], (int)$m[2]];
                $this->assertGreaterThan($ofSmall, $ofLarge);
                $fit = [];
                for ($overlap = 1; $overlap <= 5000; $overlap++) {
                    [$small, $large] = [$ofSmall * $overlap, $ofLarge * $overlap];
                    $covered = $small + $large - $overlap;
                    if (preg_match('/The (small|large) square has sides of (\d+) cm\. How many square centimeters of the table (do the two squares cover altogether|are covered by exactly one layer of paper)\?$/', $p['prompt'], $q) === 1) {
                        if (($q[1] === 'small' ? $small : $large) === (int)$q[2] ** 2) {
                            $fit[] = $q[3][0] === 'd' ? $covered : ($small - $overlap) + ($large - $overlap);
                        }
                    } else {
                        $this->assertSame(1, preg_match('/Altogether the two squares cover ([\d,]+) square centimeters of the table\. What is the area of the large square, in square centimeters\?$/', $p['prompt'], $q));
                        if ($covered === self::num($q[1])) {
                            $fit[] = $large;
                        }
                    }
                }
                $this->assertCount(1, $fit, $p['prompt']);
                return $fit[0];
            },
            'full_cryptarithm' => function (array $p, array $g): int {
                // every way of giving the letters different digits: exactly one works
                $lines = explode("\n", $p['prompt']);
                $this->assertCount(3, $lines);
                $this->assertSame(1, preg_match('/^What number is ([A-Z]+)\?$/', $lines[2], $m));
                $found = self::solutions($lines[0]);
                $this->assertCount(1, $found, $lines[0]);
                $this->assertContains($m[1], preg_split('/ [+×=] /u', $lines[0]));
                $value = 0;
                foreach (str_split($m[1]) as $letter) {
                    $value = 10 * $value + $found[0][$letter];
                }
                return $value;
            },
            'consecutive_and_factors' => function (array $p, array $g): int {
                if (preg_match('/^The product 1 × 2 × 3 × … × (\d+) of all the whole numbers from 1 to (\d+) is divided by (\d+),/u', $p['prompt'], $m) === 1) {
                    // keep the product as its list of numbers, and take the divisor out a prime at a time
                    $this->assertSame($m[1], $m[2]);
                    $numbers = range(1, (int)$m[1]);
                    $primes = [2 => [2], 3 => [3], 4 => [2, 2], 6 => [2, 3], 9 => [3, 3]][(int)$m[3]];
                    for ($count = 0; ; $count++) {
                        $next = $numbers;
                        foreach ($primes as $prime) {
                            $at = null;
                            foreach ($next as $i => $number) {
                                if ($number % $prime === 0) {
                                    $at = $i;
                                    break;
                                }
                            }
                            if ($at === null) {
                                return $count;
                            }
                            $next[$at] = intdiv($next[$at], $prime);
                        }
                        $numbers = $next;
                    }
                }
                if (preg_match('/the sum 1 \+ 2 \+ 3 \+ … \+ n is a multiple of (\d+)\?$/u', $p['prompt'], $m) === 1) {
                    // add the next number until the sum is a multiple
                    $sum = 0;
                    for ($n = 1; ; $n++) {
                        $sum += $n;
                        if ($sum % (int)$m[1] === 0) {
                            return $n;
                        }
                    }
                }
                // write the triangular numbers out and look at each
                $this->assertSame(1, preg_match('/How many of the first (\d+) triangular numbers are (even numbers|odd numbers|multiples of (\d+))\?$/', $p['prompt'], $m));
                [$sum, $count] = [0, 0];
                for ($n = 1; $n <= (int)$m[1]; $n++) {
                    $sum += $n;
                    $count += match ($m[2]) {
                        'even numbers' => $sum % 2 === 0 ? 1 : 0,
                        'odd numbers' => $sum % 2,
                        default => $sum % (int)$m[3] === 0 ? 1 : 0,
                    };
                }
                return $count;
            },
        ]);
    }
}
