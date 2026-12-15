<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * The multi-skill problems of levels 9 to 12 (MixedSkillsC): every answer is
 * worked out again another way, by trying every candidate or by playing the
 * story out step by step, from the numbers in 'given', which must be the
 * numbers on the page.
 */
final class MixedSkillsCTest extends TestCase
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

    private static function digitSum(int $number): int
    {
        for ($sum = 0; $number > 0; $number = intdiv($number, 10)) {
            $sum += $number % 10;
        }
        return $sum;
    }

    private static function factorCount(int $number): int
    {
        $count = 0;
        for ($d = 1; $d <= $number; $d++) {
            $count += $number % $d === 0 ? 1 : 0;
        }
        return $count;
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

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('MixedSkillsC', [
            // ---------------------------------------------------------------- Level 9
            'removed_number' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/\b' . $g['count'] . ' \w+.* ' . $g['mean'] . '\b.*other ' . ($g['count'] - 1) . '\b.* is ' . $g['rest'] . '\b/', $p['prompt']);
                // try every number: what is left must have the stated mean
                return $this->only(range(1, 500), fn(int $x): bool => ($g['count'] * $g['mean'] - $x) === $g['rest'] * ($g['count'] - 1), $p['prompt']);
            },
            'three_part_ratio' => function (array $p, array $g): int {
                $this->has('ratio ' . implode(' : ', $g['parts']) . ',', $p);
                $this->has(' gets ' . $g['difference'] . ' more ', $p);
                preg_match('/^(\w+), (\w+) and (\w+) share .*\. (\w+) gets \d+ more \w+ than (\w+)\./', $p['prompt'], $m);
                $who = [$m[1], $m[2], $m[3]];
                $this->assertSame($who[$g['most']], $m[4]);
                $this->assertSame($who[$g['least']], $m[5]);
                // try every size of one part
                $unit = $this->only(range(1, 200), fn(int $u): bool => $g['parts'][$g['most']] * $u - $g['parts'][$g['least']] * $u === $g['difference'], $p['prompt']);
                $shares = array_map(fn(int $part): int => $part * $unit, $g['parts']);
                if ($g['ask'] === 'total') {
                    $this->has('altogether', $p);
                    return array_sum($shares);
                }
                $middle = array_values(array_diff([0, 1, 2], [$g['most'], $g['least']]))[0];
                $this->has(' does ' . $who[$middle] . ' get?', $p);
                return $shares[$middle];
            },
            'square_and_rectangle' => function (array $p, array $g): int {
                $this->has($g['length'] . ' cm long and ' . $g['width'] . ' cm wide', $p);
                $side = $this->only(range(1, 100), fn(int $s): bool => 4 * $s === 2 * $g['length'] + 2 * $g['width'], $p['prompt']);
                return $side * $side - $g['length'] * $g['width'];
            },
            'odd_number_of_factors' => function (array $p, array $g): int {
                $this->has('from ' . $g['from'] . ' to ' . $g['to'] . ' have ' . ($g['three'] ? 'exactly 3 factors' : 'an odd number of factors'), $p);
                $count = 0;
                for ($number = $g['from']; $number <= $g['to']; $number++) {
                    $factors = self::factorCount($number);
                    $count += ($g['three'] ? $factors === 3 : $factors % 2 === 1) ? 1 : 0;
                }
                return $count;
            },
            'digit_sum_extremes' => function (array $p, array $g): int {
                $this->has($g['divisor'] === 2 ? 'is even' : 'is divisible by ' . $g['divisor'], $p);
                $this->has('digits add up to ' . $g['sum'] . '?', $p);
                if ($g['digits'] === 0) {
                    // built, not searched for: a last digit that the rule allows, and before it the smallest number with the rest of the sum
                    $this->has('smallest whole number', $p);
                    $best = PHP_INT_MAX;
                    foreach ($g['divisor'] === 5 ? [0, 5] : [0, 2, 4, 6, 8] as $last) {
                        $rest = $g['sum'] - $last;
                        $front = ($rest % 9 === 0 ? '' : (string)($rest % 9)) . str_repeat('9', intdiv($rest, 9));
                        $best = min($best, (int)($front . $last));
                    }
                    $this->assertSame($g['sum'], self::digitSum($best));
                    return $best;
                }
                $this->has(($g['largest'] ? 'largest' : 'smallest') . ' three-digit number', $p);
                $fit = [];
                for ($a = 1; $a <= 9; $a++) {
                    for ($b = 0; $b <= 9; $b++) {
                        $c = $g['sum'] - $a - $b;
                        if ($c >= 0 && $c <= 9 && (100 * $a + 10 * $b + $c) % $g['divisor'] === 0) {
                            $fit[] = 100 * $a + 10 * $b + $c;
                        }
                    }
                }
                return $g['largest'] ? max($fit) : min($fit);
            },
            'alone_then_together' => function (array $p, array $g): int {
                $this->has('in ' . $g['a'] . ' hours and ', $p);
                $this->has('do it in ' . $g['b'] . ' hours.', $p);
                $this->has('After ' . $g['alone'] . ' hour' . ($g['alone'] === 1 ? ',' : 's,'), $p);
                $this->has('how many ' . $g['unit'] . ' do they work together?', $p);
                // minute by minute: the job is 60ab pieces, of which the first does b a minute and the second a
                $left = 60 * $g['a'] * $g['b'] - 60 * $g['alone'] * $g['b'];
                $this->assertGreaterThan(0, $left);
                for ($minutes = 0; $left > 0; $minutes++) {
                    $left -= $g['a'] + $g['b'];
                }
                $this->assertSame(0, $left, 'a whole number of minutes: ' . $p['prompt']);
                if ($g['unit'] === 'hours') {
                    $this->assertSame(0, $minutes % 60);
                    return intdiv($minutes, 60);
                }
                $this->assertNotSame(0, $minutes % 60);
                return $minutes;
            },

            // --------------------------------------------------------------- Level 10
            'consecutive_odds' => function (array $p, array $g): int {
                $this->has('The sum of ' . $g['count'] . ' consecutive ' . ($g['odd'] ? 'odd' : 'even') . ' numbers is ' . number_format($g['sum']) . '.', $p);
                $first = $this->only(range(1, 300), function (int $first) use ($g): bool {
                    $sum = 0;
                    for ($i = 0; $i < $g['count']; $i++) {
                        $sum += $first + 2 * $i;
                    }
                    return $first % 2 === ($g['odd'] ? 1 : 0) && $sum === $g['sum'];
                }, $p['prompt']);
                $last = $first + 2 * ($g['count'] - 1);
                $this->has(['largest' => 'What is the largest of', 'smallest' => 'What is the smallest of', 'product' => 'product of the smallest and the largest'][$g['ask']], $p);
                return ['largest' => $last, 'smallest' => $first, 'product' => $first * $last][$g['ask']];
            },
            'percent_equals_percent' => function (array $p, array $g): int {
                $this->assertStringStartsWith($g['a'] . '% of ', $p['prompt']);
                $this->has('is equal to ' . $g['b'] . '% of ', $p);
                $this->assertMatchesRegularExpression('/\b' . $g['value'] . '\b/', $p['prompt']);
                // which of the two is the bigger, when it is a difference: read from the page
                $firstIsMore = null;
                if ($g['relation'] === 'difference') {
                    $this->has(' more ', $p);
                    if (preg_match('/The (first|second) number is \d+ more/', $p['prompt'], $m)) {
                        $firstIsMore = $m[1] === 'first';
                    } else {
                        preg_match('/that (\w+) has is equal .* that (\w+) has\. (\w+) has \d+ more/', $p['prompt'], $m);
                        $this->assertContains($m[3], [$m[1], $m[2]]);
                        $firstIsMore = $m[3] === $m[1];
                    }
                } else {
                    $this->assertMatchesRegularExpression('/add up to|Together they have/', $p['prompt']);
                }
                $pairs = [];
                for ($x = 1; $x <= 700; $x++) {
                    $y = $g['relation'] === 'sum' ? $g['value'] - $x : ($firstIsMore ? $x - $g['value'] : $x + $g['value']);
                    if ($y >= 1 && $g['a'] * $x === $g['b'] * $y) {
                        $pairs[] = [$x, $y];
                    }
                }
                $this->assertCount(1, $pairs, $p['prompt']);
                if (preg_match('/What is the (first|second) number\?$/', $p['prompt'], $m)) {
                    $this->assertSame($g['ask'], $m[1]);
                } else {
                    preg_match('/that (\w+) has is equal .* that (\w+) has\..* does (\w+) have\?$/', $p['prompt'], $m);
                    $this->assertSame($g['ask'] === 'first' ? $m[1] : $m[2], $m[3]);
                }
                return $pairs[0][$g['ask'] === 'first' ? 0 : 1];
            },
            'reversed_sum' => function (array $p, array $g): int {
                $this->has('the total is ' . $g['total'] . '.', $p);
                $fit = [];
                for ($number = 10; $number <= 99; $number++) {
                    $reversed = (int)strrev((string)$number);
                    if ($number % 10 !== 0 && $number + $reversed === $g['total']) {
                        $fit[] = $number;
                    }
                }
                $this->has(['count' => 'How many different numbers', 'largest' => 'the largest that', 'smallest' => 'the smallest that', 'odd' => 'How many different odd numbers'][$g['ask']], $p);
                return [
                    'count' => count($fit),
                    'largest' => max($fit),
                    'smallest' => min($fit),
                    'odd' => count(array_filter($fit, fn(int $x): bool => $x % 2 === 1)),
                ][$g['ask']];
            },
            'head_start' => function (array $p, array $g): int {
                $this->has('travels at ' . $g['v1'] . ' miles per hour.', $p);
                $this->has(' ' . $g['head'] . ' minutes later and follows the same route at ' . $g['v2'] . ' miles per hour.', $p);
                // minute by minute, in sixtieths of a mile
                $ahead = $g['v1'] * $g['head'];
                $behind = 0;
                for ($minutes = 0; $behind < $ahead; $minutes++) {
                    $ahead += $g['v1'];
                    $behind += $g['v2'];
                }
                $this->assertSame($ahead, $behind, 'caught on a whole minute: ' . $p['prompt']);
                if ($g['ask'] === 'miles') {
                    $this->has('How many miles from the ', $p);
                    $this->assertSame(0, $behind % 60);
                    return intdiv($behind, 60);
                }
                $this->has('How many minutes after leaving', $p);
                return $minutes;
            },
            'shaded_triangle' => function (array $p, array $g): int {
                $words = ['1/2' => 'half', '1/3' => 'one third', '1/4' => 'one quarter', '2/3' => 'two thirds', '3/4' => 'three quarters'];
                $this->has($g['length'] . ' cm long and ' . $g['width'] . ' cm wide', $p);
                $this->assertGreaterThan($g['width'], $g['length']);
                [$n, $d] = array_map('intval', explode('/', $g['along']));
                $along = $g['length'] * $n / $d;
                $this->assertSame(0.0, fmod($along, 1.0));
                $along = (int)$along;
                if ($g['kind'] === 'corner') {
                    $this->has('one is ' . $words[$g['along']] . ' as long as a long edge, and the other is ' . $words[$g['across']] . ' as long as a short edge', $p);
                    [$n, $d] = array_map('intval', explode('/', $g['across']));
                    $across = $g['width'] * $n / $d;
                    $this->assertSame(0.0, fmod($across, 1.0));
                    // what is left has five corners
                    $twice = self::twiceArea([[$along, 0], [$g['length'], 0], [$g['length'], $g['width']], [0, $g['width']], [0, (int)$across]]);
                } else {
                    $this->has('is ' . $words[$g['along']] . ' as long as that side', $p);
                    // the triangle, wherever its top is on the other long side, taken out of the rectangle
                    $top = mt_rand(0, $g['length']);
                    $twice = 2 * $g['length'] * $g['width'] - self::twiceArea([[1, 0], [1 + $along, 0], [$top, $g['width']]]);
                    $this->assertLessThanOrEqual($g['length'], 1 + $along);
                }
                $this->assertSame(0, $twice % 2, $p['prompt']);
                return intdiv($twice, 2);
            },
            'primes_and_parity' => function (array $p, array $g): int {
                $this->has($g['relation'] === 'sum' ? 'add up to ' . $g['value'] . '.' : 'is ' . $g['value'] . ' more than another', $p);
                $primes = array_values(array_filter(range(2, 700), fn(int $n): bool => self::factorCount($n) === 2));
                $pairs = [];
                foreach ($primes as $small) {
                    foreach ($primes as $large) {
                        if ($small <= $large && ($g['relation'] === 'sum' ? $small + $large : $large - $small) === $g['value']) {
                            $pairs[] = [$small, $large];
                        }
                    }
                }
                $this->assertCount(1, $pairs, 'one pair of primes only: ' . $p['prompt']);
                [$small, $large] = $pairs[0];
                $this->has(['product' => 'product of the two primes', 'difference' => 'larger prime minus the smaller', 'sum' => 'sum of the two primes'][$g['ask']], $p);
                return ['product' => $small * $large, 'difference' => $large - $small, 'sum' => $small + $large][$g['ask']];
            },

            // --------------------------------------------------------------- Level 11
            'two_remainders' => function (array $p, array $g): int {
                $numbers = array_map('intval', preg_match_all('/\d+/', $p['prompt'], $m) ? $m[0] : []);
                sort($numbers);
                $expected = [$g['m'], $g['a'], $g['n'], $g['b']];
                if ($g['bound'] > 0) {
                    $expected[] = $g['bound'];
                    $this->assertMatchesRegularExpression('/(greater|more) than ' . $g['bound'] . '\b/', $p['prompt']);
                }
                sort($expected);
                $this->assertSame($expected, $numbers, $p['prompt']);
                $this->assertMatchesRegularExpression('/remainder of ' . $g['a'] . ' when it is divided by ' . $g['m'] . ',|groups of ' . $g['m'] . ', ' . $g['a'] . ' (is|are) left/', $p['prompt']);
                $this->assertMatchesRegularExpression('/remainder of ' . $g['b'] . ' when it is divided by ' . $g['n'] . '\.|groups of ' . $g['n'] . ', ' . $g['b'] . ' (is|are) left/', $p['prompt']);
                // take the groups away one at a time
                $leftOver = static function (int $number, int $group): int {
                    while ($number >= $group) {
                        $number -= $group;
                    }
                    return $number;
                };
                for ($number = $g['bound'] + 1; ; $number++) {
                    if ($leftOver($number, $g['m']) === $g['a'] && $leftOver($number, $g['n']) === $g['b']) {
                        return $number;
                    }
                }
            },
            'sequence_from_two_terms' => function (array $p, array $g): int {
                $ordinal = static fn(int $n): string => $n . (($n % 100 >= 11 && $n % 100 <= 13) ? 'th' : (['th', 'st', 'nd', 'rd'][$n % 10] ?? 'th'));
                $this->has('The ' . $ordinal($g['i']) . ' number is ' . $g['x'] . ' and the ' . $ordinal($g['j']) . ' number is ' . $g['y'] . '.', $p);
                $this->has($g['ask'] === 1 ? 'What is the first number' : 'What is the ' . $ordinal($g['ask']) . ' number', $p);
                // try every step: walk from one known number to the other
                $step = $this->only(range(1, 50), function (int $step) use ($g): bool {
                    $value = $g['x'];
                    for ($at = $g['i']; $at < $g['j']; $at++) {
                        $value += $step;
                    }
                    return $value === $g['y'];
                }, $p['prompt']);
                $value = $g['x'];
                for ($at = $g['i']; $at < $g['ask']; $at++) {
                    $value += $step;
                }
                for ($at = $g['i']; $at > $g['ask']; $at--) {
                    $value -= $step;
                }
                $this->assertGreaterThan(0, $value);
                return $value;
            },
            'workers_and_days' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/^' . $g['w1'] . ' \w+ \w+ ' . $g['t1'] . ' \w+ in ' . $g['d1'] . ' days\./', $p['prompt']);
                // by proportion (cross-multiplying worker-days), not by the rate of one worker
                if ($g['ask'] === 'things') {
                    $this->assertMatchesRegularExpression('/How many \w+ do ' . $g['w2'] . ' \w+ \w+ in ' . $g['d2'] . ' days\?$/', $p['prompt']);
                    return $this->only(range(1, 2000), fn(int $x): bool => $x * $g['w1'] * $g['d1'] === $g['t1'] * $g['w2'] * $g['d2'], $p['prompt']);
                }
                $this->assertMatchesRegularExpression('/How many days do ' . $g['w2'] . ' \w+ take to \w+ ' . $g['t2'] . ' \w+\?$/', $p['prompt']);
                return $this->only(range(1, 100), fn(int $x): bool => $g['t1'] * $g['w2'] * $x === $g['t2'] * $g['w1'] * $g['d1'], $p['prompt']);
            },
            'venn_with_neither' => function (array $p, array $g): int {
                $this->assertMatchesRegularExpression('/^There are ' . $g['total'] . ' .*\. Of them, ' . $g['a'] . ' (.+), ' . $g['b'] . ' (.+), and ' . $g['neither'] . ' \w+( do)? neither\. How many of them (.+)\?$/', $p['prompt']);
                preg_match('/Of them, \d+ (.+), \d+ (.+), and \d+ .*neither\. How many of them (.+)\?$/', $p['prompt'], $m);
                // try every size of the overlap
                $both = $this->only(range(0, min($g['a'], $g['b'])), fn(int $both): bool => ($g['a'] - $both) + ($g['b'] - $both) + $both + $g['neither'] === $g['total'], $p['prompt']);
                if ($g['ask'] === 'one') {
                    $this->assertSame($m[1] . ' or ' . $m[2] . ', but not both', $m[3]);
                    return $g['a'] + $g['b'] - 2 * $both;
                }
                [$does, $doesNot] = $g['ask'] === 'onlyA' ? [$m[1], $m[2]] : [$m[2], $m[1]];
                $this->assertStringStartsWith($does . ' but ', $m[3]);
                $this->assertMatchesRegularExpression('/ but (do not|cannot) /', $m[3]);
                $this->assertStringEndsWith(preg_replace('/^can /', '', $doesNot), $m[3]);
                return ($g['ask'] === 'onlyA' ? $g['a'] : $g['b']) - $both;
            },
            'back_to_the_price' => function (array $p, array $g): int {
                $this->has('is reduced by ' . $g['percent'] . '%, and it now costs $' . $g['sale'] . '.', $p);
                // try every full price, in whole cents
                $full = $this->only(range(1, 1000), fn(int $full): bool => 100 * $full - $g['percent'] * $full === 100 * $g['sale'], $p['prompt']);
                if ($g['ask'] === 'full') {
                    $this->has('What was the price before the sale', $p);
                    return $full;
                }
                if ($g['ask'] === 'saving') {
                    $this->has('How many dollars were taken off', $p);
                    return $full - $g['sale'];
                }
                $this->has('were reduced by ' . $g['other'] . '% instead?', $p);
                $this->assertNotSame($g['percent'], $g['other']);
                $cents = 100 * $full - $g['other'] * $full;
                $this->assertSame(0, $cents % 100);
                return intdiv($cents, 100);
            },
            'terms_then_sum' => function (array $p, array $g): int {
                $this->has('In the list ' . $g['first'] . ', ' . ($g['first'] + $g['step']) . ', ' . ($g['first'] + 2 * $g['step']) . ', …, ' . $g['last'] . ', each number is ' . $g['step'] . ' more', $p);
                $sum = 0;
                for ($number = $g['first']; $number < $g['last']; $number += $g['step']) {
                    $sum += $number;
                }
                $this->assertSame($g['last'], $number, 'the last number is in the list');
                return $sum + $g['last'];
            },

            // --------------------------------------------------------------- Level 12
            'all_the_rectangles' => function (array $p, array $g): int {
                $this->has('an area of ' . $g['area'] . ' square centimeters', $p);
                $perimeters = [];
                for ($w = 1; $w <= $g['area']; $w++) {
                    for ($l = $w; $l <= $g['area']; $l++) {
                        if ($w * $l === $g['area']) {
                            $perimeters[] = 2 * $w + 2 * $l;
                        }
                    }
                }
                $this->assertGreaterThanOrEqual(4, count($perimeters));
                if ($g['ask'] === 'range') {
                    $this->has('longer is the largest perimeter of these rectangles than the smallest', $p);
                    return max($perimeters) - min($perimeters);
                }
                if ($g['ask'] === 'smallest') {
                    $this->has('What is the smallest perimeter', $p);
                    return min($perimeters);
                }
                $this->has('a perimeter of more than ' . $g['bound'] . ' centimeters?', $p);
                $over = count(array_filter($perimeters, fn(int $x): bool => $x > $g['bound']));
                $this->assertGreaterThanOrEqual(2, $over);
                $this->assertLessThanOrEqual(count($perimeters) - 2, $over);
                return $over;
            },
            'handshakes_backwards' => function (array $p, array $g): int {
                $pairs = static function (int $people): int {
                    $count = 0;
                    for ($i = 1; $i <= $people; $i++) {
                        for ($j = $i + 1; $j <= $people; $j++) {
                            $count++;
                        }
                    }
                    return $count;
                };
                $this->assertMatchesRegularExpression('/\b' . $g['before'] . ' (handshakes|games)\b/', $p['prompt']);
                $this->has(' ' . [2 => 'two', 3 => 'three', 4 => 'four'][$g['more']] . ' ', $p);
                $people = $this->only(range(2, 40), fn(int $n): bool => $pairs($n) === $g['before'], $p['prompt']);
                $after = $pairs($people + $g['more']);
                $this->assertSame($g['ask'] === 'more', str_contains($p['prompt'], 'How many more '));
                return $g['ask'] === 'more' ? $after - $g['before'] : $after;
            },
            'minus_reversed' => function (array $p, array $g): int {
                $this->has('add up to ' . $g['sum'] . '.', $p);
                $this->has(' is ' . abs($g['change']) . ($g['change'] > 0 ? ' more than' : ' less than') . ' the original number', $p);
                return $this->only(range(10, 99), function (int $number) use ($g): bool {
                    $reversed = (int)strrev((string)$number);
                    return $reversed >= 10 && $reversed - $number === $g['change'] && self::digitSum($number) === $g['sum'];
                }, $p['prompt']);
            },
            'arrival_time' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/ leaves at (\d+):(\d\d) a\.m\. for .* ([\d,]+) miles away\..* steady (\d+) miles per hour, .* one stop of (\d+) minutes\. How many minutes after noon does it arrive\?$/', $p['prompt'], $m), $p['prompt']);
                $this->assertSame([$g['miles'], $g['speed'], $g['stop']], [(int)str_replace(',', '', $m[3]), (int)$m[4], (int)$m[5]]);
                $this->assertLessThan(12, (int)$m[1]);
                // minute by minute on the clock, the distance in sixtieths of a mile
                $clock = 60 * (int)$m[1] + (int)$m[2];
                for ($left = 60 * $g['miles']; $left > 0; $left -= $g['speed']) {
                    $clock++;
                }
                $this->assertSame(0, $left, 'a whole number of minutes on the road: ' . $p['prompt']);
                $clock += $g['stop'];
                $this->assertGreaterThan(12 * 60, $clock);
                return $clock - 12 * 60;
            },
            'five_numbers' => function (array $p, array $g): int {
                $this->has('a mean of ' . $g['mean'] . ' and a median of ' . $g['median'] . '.', $p);
                // every five different numbers in order, with the middle one fixed
                $best = 0;
                $c = $g['median'];
                for ($a = 1; $a < $c; $a++) {
                    for ($b = $a + 1; $b < $c; $b++) {
                        for ($d = $c + 1; ; $d++) {
                            $e = 5 * $g['mean'] - $a - $b - $c - $d;
                            if ($e <= $d) {
                                break;
                            }
                            $best = max($best, $e);
                        }
                    }
                }
                $this->assertGreaterThan(0, $best, $p['prompt']);
                return $best;
            },
            'gcf_and_lcm' => function (array $p, array $g): int {
                $this->has('greatest common factor of two numbers is ' . $g['gcf'] . ' and their least common multiple is ' . $g['lcm'] . '. One of the numbers is ' . $g['known'] . '.', $p);
                // try every other number; the LCM by counting up in multiples
                return $this->only(range(1, $g['lcm']), function (int $other) use ($g): bool {
                    if (self::gcd($other, $g['known']) !== $g['gcf']) {
                        return false;
                    }
                    for ($multiple = $other; $multiple % $g['known'] !== 0; $multiple += $other);
                    return $multiple === $g['lcm'];
                }, $p['prompt']);
            },
        ]);
    }
}
