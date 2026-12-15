<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * Levels 1 to 4 of the multi-skill problems (MixedSkillsA): every answer is
 * worked out again by trying every candidate, listing, or playing the story
 * through, from the numbers that are on the page.
 */
final class MixedSkillsATest extends TestCase
{
    use MixedSkillsChecks;

    /** The whole numbers in a prompt, in order ("1,250" is one number). @return int[] */
    private function ints(string $prompt): array
    {
        preg_match_all('/\d+/', preg_replace('/(\d),(\d{3})/', '$1$2', $prompt), $found);
        return array_map('intval', $found[0]);
    }

    /** The one whole number from $from to $to that $fits; fails unless there is exactly one. */
    private function only(int $from, int $to, callable $fits, string $why): int
    {
        $found = [];
        for ($x = $from; $x <= $to; $x++) {
            if ($fits($x)) {
                $found[] = $x;
            }
        }
        $this->assertCount(1, $found, 'exactly one answer: ' . $why);
        return $found[0];
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('MixedSkillsA', [
            // ── Level 1 ──
            'perimeter_to_area' => function (array $p, array $g): int {
                $this->assertStringContainsString('perimeter of ' . $g['perimeter'] . ' ' . $g['unit'] . '.', $p['prompt']);
                $this->assertStringContainsString('sides is ' . $g['side'] . ' ' . $g['unit'] . ' long', $p['prompt']);
                $other = $this->only(1, 200, fn(int $w): bool => $g['side'] + $w + $g['side'] + $w === $g['perimeter'], $p['prompt']);
                $squares = 0;                               // count the unit squares
                for ($x = 0; $x < $g['side']; $x++) {
                    for ($y = 0; $y < $other; $y++) {
                        $squares++;
                    }
                }
                return $squares;
            },
            'mean_median' => function (array $p, array $g): int {
                $numbers = $this->ints($p['prompt']);
                $this->assertSame([$g['mean'], ...$g['four']], $numbers);
                $fifth = $this->only(0, 500, fn(int $x): bool => (array_sum($g['four']) + $x) === 5 * $g['mean'], $p['prompt']);
                $this->assertGreaterThan(0, $fifth);
                // the median: the number with two of the others at or below it and two at or above it
                $all = [...$g['four'], $fifth];
                $medians = [];
                foreach ($all as $candidate) {
                    $below = count(array_filter($all, fn(int $v): bool => $v < $candidate));
                    $above = count(array_filter($all, fn(int $v): bool => $v > $candidate));
                    if ($below <= 2 && $above <= 2) {
                        $medians[$candidate] = true;
                    }
                }
                $this->assertCount(1, $medians, $p['prompt']);
                return array_key_first($medians);
            },
            'unit_price_change' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/^At a shop, (\d+) \w+ cost \$(\d+)(?:\.(\d\d))?\. \w+ buys (\d+) \w+ at that price and pays with a \$(\d+) bill\./', $p['prompt'], $m), $p['prompt']);
                $packCents = 100 * (int)$m[2] + (int)($m[3] ?? 0);
                $this->assertSame([$g['pack'], $g['pack_cents'], $g['buys'], $g['bill']], [(int)$m[1], $packCents, (int)$m[4], (int)$m[5]]);
                $each = $this->only(1, 1000, fn(int $c): bool => $c * $g['pack'] === $packCents, $p['prompt']);
                $purse = 100 * $g['bill'];                  // pay for them one at a time
                for ($i = 0; $i < $g['buys']; $i++) {
                    $purse -= $each;
                }
                $this->assertGreaterThan(0, $purse, $p['prompt']);
                $this->assertContains($g['bill'], [5, 10, 20]);
                return $purse;
            },
            'pages_per_hour' => function (array $p, array $g): int {
                $this->assertSame([$g['amount'], $g['minutes'], $g['hours']], $this->ints($p['prompt']));
                $this->assertStringContainsString($g['amount'] . ' ', $p['prompt']);
                $this->assertStringContainsString('every ' . $g['minutes'] . ' minutes', $p['prompt']);
                $this->assertStringContainsString('in ' . $g['hours'] . ' hours?', $p['prompt']);
                $done = 0;                                  // run the clock
                for ($minute = 1; $minute <= 60 * $g['hours']; $minute++) {
                    if ($minute % $g['minutes'] === 0) {
                        $done += $g['amount'];
                    }
                }
                $this->assertSame(0, (60 * $g['hours']) % $g['minutes']);
                return $done;
            },
            'term_difference' => function (array $p, array $g): int {
                $this->assertSame([...$g['shown'], $g['late'], $g['early']], $this->ints($p['prompt']));
                $this->assertLessThan($g['late'], $g['early']);
                $terms = $g['shown'];
                $this->assertSame($terms[1] - $terms[0], $terms[2] - $terms[1]);
                $this->assertSame($terms[1] - $terms[0], $terms[3] - $terms[2]);
                while (count($terms) < $g['late']) {        // write the pattern out
                    $terms[] = $terms[count($terms) - 1] + $terms[1] - $terms[0];
                }
                return $terms[$g['late'] - 1] - $terms[$g['early'] - 1];
            },
            'even_factors' => function (array $p, array $g): int {
                $this->assertStringContainsString('factors of ' . $g['number'] . ' are ' . $g['want'] . ' numbers?', $p['prompt']);
                $many = 0;                                  // every pair of whole numbers with that product
                for ($a = 1; $a <= $g['number']; $a++) {
                    for ($b = 1; $b <= $g['number']; $b++) {
                        if ($a * $b === $g['number'] && ($a % 2 === 0) === ($g['want'] === 'even')) {
                            $many++;
                        }
                    }
                }
                $this->assertGreaterThanOrEqual(2, $many);
                return $many;
            },
            // ── Level 2 ──
            'ribbon_pieces' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/ is (\d+)(\.5)? meters long\..* each exactly (\d+) cm long\. (How many pieces|How many centimeters)/', $p['prompt'], $m), $p['prompt']);
                $this->assertSame($g['meters'], $m[1] . $m[2]);
                $this->assertSame($g['piece'], (int)$m[3]);
                $this->assertSame($g['asks'] === 'pieces', $m[4] === 'How many pieces');
                $left = 100 * (int)$m[1] + ($m[2] === '.5' ? 50 : 0);
                $pieces = 0;                                // cut them one at a time
                while ($left >= $g['piece']) {
                    $left -= $g['piece'];
                    $pieces++;
                }
                $this->assertGreaterThan(0, $left, 'something is left over: ' . $p['prompt']);
                return $g['asks'] === 'pieces' ? $pieces : $left;
            },
            'ratio_difference' => function (array $p, array $g): int {
                $this->assertSame([$g['small'], $g['big'], $g['more']], $this->ints($p['prompt']));
                $this->assertStringContainsString('ratio ' . $g['small'] . ' : ' . $g['big'] . '. There are ' . $g['more'] . ' more', $p['prompt']);
                $found = [];                                // every pair of amounts that fits
                for ($first = 1; $first <= 400; $first++) {
                    $second = $first + $g['more'];
                    if ($first * $g['big'] === $second * $g['small']) {
                        $found[] = $first + $second;
                    }
                }
                $this->assertCount(1, $found, $p['prompt']);
                return $found[0];
            },
            'speed_minutes' => function (array $p, array $g): int {
                $this->assertSame([$g['speed'], $g['known']], $this->ints($p['prompt']));
                $this->assertStringContainsString($g['speed'] . ' km per hour', $p['prompt']);
                $this->assertStringContainsString($g['asks'] === 'distance' ? 'in ' . $g['known'] . ' minutes?' : $g['known'] . ' km?', $p['prompt']);
                // minute by minute, in sixtieths of a km: $speed of them a minute
                if ($g['asks'] === 'distance') {
                    $sixtieths = 0;
                    for ($minute = 0; $minute < $g['known']; $minute++) {
                        $sixtieths += $g['speed'];
                    }
                    $this->assertSame(0, $sixtieths % 60, $p['prompt']);
                    return intdiv($sixtieths, 60);
                }
                for ($minutes = 0, $sixtieths = 0; $sixtieths < 60 * $g['known']; $minutes++) {
                    $sixtieths += $g['speed'];
                }
                $this->assertSame(60 * $g['known'], $sixtieths, 'a whole number of minutes: ' . $p['prompt']);
                return $minutes;
            },
            'fraction_of_what_is_left' => function (array $p, array $g): int {
                $this->assertStringContainsString('1/' . $g['first'] . ' of it on', $p['prompt']);
                $this->assertStringContainsString('1/' . $g['second'] . ' of what ' . ($g['backwards'] ? 'was' : 'is') . ' LEFT', $p['prompt']);
                $this->assertStringContainsString(($g['backwards'] ? 'had $' : 'has $') . $g['dollars'] . '.', $p['prompt']);
                $this->assertSame($g['backwards'], str_contains($p['prompt'], 'at first?'));
                // the story, in cents; null when a share is not a whole number of cents
                $spend = static function (int $cents) use ($g): ?int {
                    if ($cents % $g['first'] !== 0) {
                        return null;
                    }
                    $cents -= intdiv($cents, $g['first']);
                    if ($cents % $g['second'] !== 0) {
                        return null;
                    }
                    return $cents - intdiv($cents, $g['second']);
                };
                if (!$g['backwards']) {
                    $left = $spend(100 * $g['dollars']);
                    $this->assertNotNull($left);
                    $this->assertSame(0, $left % 100, $p['prompt']);
                    return intdiv($left, 100);
                }
                return $this->only(1, 2000, fn(int $start): bool => $spend(100 * $start) === 100 * $g['dollars'], $p['prompt']);
            },
            'primes_in_range' => function (array $p, array $g): int {
                $this->assertSame([$g['low'], $g['high']], $this->ints($p['prompt']));
                // a sieve
                $crossed = [];
                for ($i = 2; $i <= $g['high']; $i++) {
                    for ($j = 2 * $i; $j <= $g['high']; $j += $i) {
                        $crossed[$j] = true;
                    }
                }
                $this->assertTrue(isset($crossed[$g['low']]) && isset($crossed[$g['high']]), 'neither end is prime: ' . $p['prompt']);
                [$sum, $many] = [0, 0];
                for ($i = $g['low'] + 1; $i < $g['high']; $i++) {
                    if (!isset($crossed[$i])) {
                        $sum += $i;
                        $many++;
                    }
                }
                $this->assertGreaterThanOrEqual(3, $many);
                return $sum;
            },
            'multiples_between' => function (array $p, array $g): int {
                $numbers = $this->ints($p['prompt']);
                if (count($numbers) === 1) {
                    $this->assertSame([$g['of']], $numbers);
                    $this->assertStringContainsString($g['low'] === 10 ? 'two-digit' : 'three-digit', $p['prompt']);
                    $this->assertContains([$g['low'], $g['high']], [[10, 99], [100, 999]]);
                } else {
                    $this->assertSame([$g['of'], $g['low'], $g['high']], $numbers);
                    $this->assertNotSame(0, $g['low'] % $g['of'], 'an end is a multiple: ' . $p['prompt']);
                    $this->assertNotSame(0, $g['high'] % $g['of'], 'an end is a multiple: ' . $p['prompt']);
                }
                $many = 0;
                for ($x = $g['low']; $x <= $g['high']; $x++) {
                    $many += $x % $g['of'] === 0 ? 1 : 0;
                }
                $this->assertGreaterThanOrEqual(2, $many);
                return $many;
            },
            // ── Level 3 ──
            'mean_next_score' => function (array $p, array $g): int {
                $this->assertSame([$g['tests'], $g['mean'], $g['tests'] + 1, $g['target']], $this->ints($p['prompt']));
                // scores that have that mean: every one the mean itself; then try each next score
                $scores = array_fill(0, $g['tests'], $g['mean']);
                return $this->only(0, 100, function (int $next) use ($scores, $g): bool {
                    $all = [...$scores, $next];
                    return array_sum($all) === $g['target'] * count($all);
                }, $p['prompt']);
            },
            'tiles_for_floor' => function (array $p, array $g): int {
                $this->assertSame([$g['length'], $g['width'], $g['tile']], $this->ints($p['prompt']));
                $this->assertStringContainsString($g['tile'] . ' cm on each side', $p['prompt']);
                $tiles = 0;                                 // lay them, corner by corner, in centimeters
                for ($x = 0; $x + $g['tile'] <= 100 * $g['length']; $x += $g['tile']) {
                    for ($y = 0; $y + $g['tile'] <= 100 * $g['width']; $y += $g['tile']) {
                        $tiles++;
                    }
                }
                $this->assertSame(100 * $g['length'] * 100 * $g['width'], $tiles * $g['tile'] * $g['tile'], 'the tiles fit exactly: ' . $p['prompt']);
                return $tiles;
            },
            'weeks_and_days' => function (array $p, array $g): int {
                $week = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6, 'Sunday' => 7];
                if ($g['asks'] === 'number') {
                    $this->assertStringContainsString('Today is a ' . $g['today'] . '.', $p['prompt']);
                    $this->assertStringContainsString('will be ' . $g['after'] . ' days from today?', $p['prompt']);
                    $day = $week[$g['today']];
                    for ($i = 0; $i < $g['after']; $i++) {  // a day at a time
                        $day = $day === 7 ? 1 : $day + 1;
                    }
                    return $day;
                }
                $this->assertStringContainsString("{$g['month']} has {$g['days']} days. One year, {$g['month']} {$g['date']} is a {$g['today']}.", $p['prompt']);
                $this->assertStringContainsString("last {$g['wanted']} of {$g['month']}", $p['prompt']);
                $real = ['January' => 31, 'March' => 31, 'April' => 30, 'May' => 31, 'June' => 30, 'September' => 30, 'October' => 31, 'November' => 30];
                $this->assertSame($real[$g['month']], $g['days']);
                // the day of the week of every date of the month, forwards and backwards from the one that is known
                $days = [$g['date'] => $week[$g['today']]];
                for ($d = $g['date'] + 1; $d <= $g['days']; $d++) {
                    $days[$d] = $days[$d - 1] === 7 ? 1 : $days[$d - 1] + 1;
                }
                for ($d = $g['date'] - 1; $d >= 1; $d--) {
                    $days[$d] = $days[$d + 1] === 1 ? 7 : $days[$d + 1] - 1;
                }
                $last = 0;
                foreach ($days as $d => $day) {
                    if ($day === $week[$g['wanted']]) {
                        $last = max($last, $d);
                    }
                }
                return $last;
            },
            'multiples_of_either' => function (array $p, array $g): int {
                $this->assertSame([1, $g['top'], $g['one'], $g['two']], $this->ints($p['prompt']));
                $many = 0;
                for ($x = 1; $x <= $g['top']; $x++) {
                    $many += ($x % $g['one'] === 0 || $x % $g['two'] === 0) ? 1 : 0;
                }
                return $many;
            },
            'fraction_of_class' => function (array $p, array $g): int {
                $this->assertSame([$g['top'], $g['bottom'], $g['other']], $this->ints($p['prompt']));
                $this->assertStringContainsString(', ' . $g['top'] . '/' . $g['bottom'] . ' of the ', $p['prompt']);
                $this->assertSame($g['asks'] === 'more', str_contains($p['prompt'], 'How many more'));
                $all = $this->only(1, 1000, fn(int $n): bool => ($n * $g['top']) % $g['bottom'] === 0 && $n - intdiv($n * $g['top'], $g['bottom']) === $g['other'], $p['prompt']);
                $first = $all - $g['other'];
                if ($g['asks'] === 'more') {
                    // the question names the larger group first
                    $this->assertSame(1, preg_match('/are (\w+) and the rest are (\w+)\./', $p['prompt'], $m));
                    $this->assertSame(1, preg_match('/How many more (\w+)/', $p['prompt'], $q));
                    $this->assertSame($first > $g['other'] ? $m[1] : $m[2], $q[1], $p['prompt']);
                    return max($first, $g['other']) - min($first, $g['other']);
                }
                return $g['asks'] === 'all' ? $all : $first;
            },
            'consecutive_sum' => function (array $p, array $g): int {
                $this->assertSame([$g['sum']], $this->ints($p['prompt']));
                $this->assertStringContainsString($g['count'] === 5 ? 'sum of five consecutive' : 'sum of seven consecutive', $p['prompt']);
                $this->assertSame($g['odd'], str_contains($p['prompt'], 'consecutive odd'));
                $this->assertSame($g['even'], str_contains($p['prompt'], 'consecutive even'));
                $this->assertSame($g['step'], $g['odd'] || $g['even'] ? 2 : 1);
                $this->assertStringContainsString('What is the ' . $g['asks'] . ' of', $p['prompt']);
                $run = fn(int $start): array => range($start, $start + $g['step'] * ($g['count'] - 1), $g['step']);
                $start = $this->only(1, 2000, fn(int $s): bool => (!$g['odd'] || $s % 2 === 1) && (!$g['even'] || $s % 2 === 0) && array_sum($run($s)) === $g['sum'], $p['prompt']);
                return $g['asks'] === 'largest' ? max($run($start)) : min($run($start));
            },
            // ── Level 4 ──
            'percent_then_fraction' => function (array $p, array $g): int {
                $this->assertSame([$g['percent'], $g['part'], $g['top'], $g['bottom']], $this->ints($p['prompt']));
                $number = $this->only(1, 5000, fn(int $n): bool => $n * $g['percent'] === 100 * $g['part'], $p['prompt']);
                $this->assertSame(0, $number % $g['bottom'], $p['prompt']);
                $this->assertNotSame($g['part'], intdiv($number * $g['top'], $g['bottom']), 'the fraction is the percent: ' . $p['prompt']);
                return $this->only(1, 5000, fn(int $x): bool => $x * $g['bottom'] === $number * $g['top'], $p['prompt']);
            },
            'ages_mean_difference' => function (array $p, array $g): int {
                if ($g['twins']) {
                    $this->assertSame([$g['apart'], $g['mean']], $this->ints($p['prompt']));
                    $this->assertSame($g['older'], str_contains($p['prompt'], 'years younger than'));
                    $this->assertSame($g['asks'] === 'twin', str_contains($p['prompt'], 'How old is each twin?'));
                    $found = [];
                    for ($one = 1; $one <= 60; $one++) {
                        for ($twin = 1; $twin <= 60; $twin++) {
                            if ($twin === ($g['older'] ? $one - $g['apart'] : $one + $g['apart']) && $one + $twin + $twin === 3 * $g['mean']) {
                                $found[] = $g['asks'] === 'one' ? $one : $twin;
                            }
                        }
                    }
                    $this->assertCount(1, $found, $p['prompt']);
                    return $found[0];
                }
                $this->assertSame($g['later'] === 0 ? [$g['mean'], $g['apart']] : [$g['mean'], $g['apart'], $g['later']], $this->ints($p['prompt']));
                $this->assertSame(1, preg_match("/^The mean of (\w+)'s age and (\w+)'s age is \d+\. (\w+) is \d+ years older than (\w+)\. How old (?:is|will) (\w+) /", $p['prompt'], $m), $p['prompt']);
                $this->assertSame([$m[1], $m[2]], [$m[3], $m[4]]);
                $this->assertSame($g['asks'] === 'older' ? $m[1] : $m[2], $m[5]);
                $found = [];
                for ($older = 1; $older <= 60; $older++) {
                    for ($younger = 1; $younger <= 60; $younger++) {
                        if ($older - $younger === $g['apart'] && $older + $younger === 2 * $g['mean']) {
                            $found[] = ($g['asks'] === 'older' ? $older : $younger) + $g['later'];
                        }
                    }
                }
                $this->assertCount(1, $found, $p['prompt']);
                return $found[0];
            },
            'handshakes_and_more' => function (array $p, array $g): int {
                $this->assertSame([$g['children'], $g['adults'], $g['adults']], $this->ints($p['prompt']));
                // everyone in a row, the children first: every pair that is not two adults
                $people = $g['children'] + $g['adults'];
                $shakes = 0;
                for ($a = 0; $a < $people; $a++) {
                    for ($b = $a + 1; $b < $people; $b++) {
                        if ($a < $g['children'] || $b < $g['children']) {
                            $shakes++;
                        }
                    }
                }
                return $shakes;
            },
            'sequence_multiples' => function (array $p, array $g): int {
                $step = $g['shown'][1] - $g['shown'][0];
                $this->assertSame([...$g['shown'], $step, $g['terms'], $g['of']], $this->ints($p['prompt']));
                $this->assertSame($step, $g['shown'][2] - $g['shown'][1]);
                $this->assertSame($step, $g['shown'][3] - $g['shown'][2]);
                $terms = $g['shown'];
                while (count($terms) < $g['terms']) {
                    $terms[] = end($terms) + $step;
                }
                return count(array_filter($terms, fn(int $t): bool => $t % $g['of'] === 0));
            },
            'venn_fractions' => function (array $p, array $g): int {
                $this->assertSame([$g['t1'], $g['b1'], $g['t2'], $g['b2'], $g['both']], $this->ints($p['prompt']));
                $this->assertSame($g['asks'] === 'only', str_contains($p['prompt'], ' but do not '));
                // every way to fill the three regions of the diagram
                $found = [];
                for ($onlyOne = 0; $onlyOne <= 150; $onlyOne++) {
                    for ($onlyTwo = 0; $onlyTwo <= 150; $onlyTwo++) {
                        $all = $onlyOne + $onlyTwo + $g['both'];
                        if (($onlyOne + $g['both']) * $g['b1'] === $all * $g['t1'] && ($onlyTwo + $g['both']) * $g['b2'] === $all * $g['t2']) {
                            $found[] = $g['asks'] === 'all' ? $all : $onlyOne;
                        }
                    }
                }
                $this->assertCount(1, $found, $p['prompt']);
                return $found[0];
            },
            'coins_value' => function (array $p, array $g): int {
                $this->assertSame(1, preg_match('/has (\d+) coins\. Each one is an? (\w+) \((\d+) cents\) or an? (\w+) \((\d+) cents\)\. Together the coins are worth \$(\d+)(?:\.(\d\d))?\. How many of the coins are (\w+)s\?$/', $p['prompt'], $m), $p['prompt']);
                $cents = 100 * (int)$m[6] + (int)($m[7] ?? 0);
                $this->assertSame([$g['coins'], $g['small'], $g['big'], $g['cents']], [(int)$m[1], (int)$m[3], (int)$m[5], $cents]);
                $this->assertSame(['nickel' => 5, 'dime' => 10, 'quarter' => 25][$m[2]], $g['small']);
                $this->assertSame(['nickel' => 5, 'dime' => 10, 'quarter' => 25][$m[4]], $g['big']);
                $this->assertSame($g['asks'] === 'big' ? $m[4] : $m[2], $m[8]);
                $bigs = $this->only(0, $g['coins'], fn(int $b): bool => $b * $g['big'] + ($g['coins'] - $b) * $g['small'] === $cents, $p['prompt']);
                return $g['asks'] === 'big' ? $bigs : $g['coins'] - $bigs;
            },
        ]);
    }
}
