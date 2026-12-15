<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MixedSkillsChecks.php';

/**
 * Levels 5 to 8 of the multi-skill problems (MixedSkillsB): every answer is
 * worked out again another way, by trying every candidate or by playing the
 * story through step by step.
 */
final class MixedSkillsBTest extends TestCase
{
    use MixedSkillsChecks;

    /** The words on the page have each of these pieces: 'given' and the page cannot drift apart. */
    private function has(array $p, string ...$pieces): void
    {
        foreach ($pieces as $piece) {
            $this->assertStringContainsString($piece, $p['prompt']);
        }
    }

    /** The only member of a list of candidates. */
    private function only(array $found, array $p): int
    {
        $this->assertCount(1, $found, 'exactly one answer: ' . $p['prompt']);
        return (int)array_values($found)[0];
    }

    private function prime(int $n): bool
    {
        $divisors = 0;
        for ($d = 1; $d <= $n; $d++) {
            $divisors += $n % $d === 0 ? 1 : 0;
        }
        return $divisors === 2;
    }

    public function testEveryTypeIsWorkedOutAgain(): void
    {
        $this->checkClass('MixedSkillsB', [
            /* ------------------------------------------------------------ level 5 */
            'sides_in_ratio' => function (array $p, array $g): int {
                $this->has($p, "ratio {$g['long']} : {$g['short']},", "perimeter is {$g['perimeter']} ");
                $areas = [];
                for ($l = 1; $l <= $g['perimeter']; $l++) {
                    for ($w = 1; $w <= $l; $w++) {
                        if (2 * ($l + $w) === $g['perimeter'] && $l * $g['short'] === $w * $g['long']) {
                            $areas[] = $l * $w;
                        }
                    }
                }
                return $this->only($areas, $p);
            },
            'mean_of_sequence' => function (array $p, array $g): int {
                $terms = [];
                for ($i = 0; $i < $g['count']; $i++) {
                    $terms[] = $g['first'] + $i * $g['step'];
                }
                if ($g['form'] === 'pattern') {
                    $this->has($p, "starts {$terms[0]}, {$terms[1]}, {$terms[2]}, ...", "up by {$g['step']}.", "first {$g['count']} numbers");
                } else {
                    $this->has($p, " {$g['first']} ", "{$g['step']} more than", "first {$g['count']} ");
                }
                $this->assertSame(0, array_sum($terms) % $g['count'], $p['prompt']);
                return intdiv(array_sum($terms), $g['count']);
            },
            'same_remainder' => function (array $p, array $g): int {
                $this->has($p, "of {$g['a']},", "of {$g['b']} ", "also {$g['left']} left over", "more than {$g['more']} ");
                $this->assertMatchesRegularExpression("/there (is|are) {$g['left']} left over/", $p['prompt']);
                for ($n = $g['more'] + 1; $n % $g['a'] !== $g['left'] || $n % $g['b'] !== $g['left']; $n++);
                return $n;
            },
            'walking_toward' => function (array $p, array $g): int {
                $this->has($p, number_format($g['apart']) . ' meters apart', "at {$g['a']} meters per minute and", "at {$g['b']} meters per minute.");
                // minute by minute, until they meet
                [$a, $b] = [0, 0];
                while ($a + $b < $g['apart']) {
                    $a += $g['a'];
                    $b += $g['b'];
                }
                $this->assertSame($g['apart'], $a + $b, 'they meet on a whole minute: ' . $p['prompt']);
                if ($g['ask'] === 'a') {
                    $this->has($p, 'walked when they meet?');
                    return $a;
                }
                $this->has($p, 'how many more meters');
                preg_match('/how many more meters has (\S+) walked than (\S+)\?/', $p['prompt'], $m);
                preg_match('/^(\S+) and (\S+) live/', $p['prompt'], $who);
                $this->assertSame($a > $b ? $who[1] : $who[2], $m[1], 'the faster walker is named first: ' . $p['prompt']);
                return abs($a - $b);
            },
            'ratio_to_percent' => function (array $p, array $g): int {
                if ($g['form'] === 'percent') {
                    $this->has($p, " is {$g['a']} : {$g['b']}.");
                    $this->assertSame(1, preg_match('/there are only (.+) and (.+), and the ratio of \1 to \2 is \d+ : \d+\. What percent of the .+ are (.+)\?$/', $p['prompt'], $m), $p['prompt']);
                    $this->assertSame($g['second'] ? $m[2] : $m[1], $m[3], $p['prompt']);
                    // a group of the smallest size the ratio allows, counted one by one out of a hundred
                    $part = $g['second'] ? $g['b'] : $g['a'];
                    $found = [];
                    for ($percent = 0; $percent <= 100; $percent++) {
                        if ($percent * ($g['a'] + $g['b']) === 100 * $part) {
                            $found[] = $percent;
                        }
                    }
                    return $this->only($found, $p);
                }
                $this->has($p, " {$g['percent']}% of the ", "There are {$g['others']} ");
                $this->assertSame(1, preg_match('/there are only (.+) and (.+), and \d+% of the .+ are \1\. There are \d+ \2\. How many \1 are there\?$/', $p['prompt']), $p['prompt']);
                $found = [];
                for ($total = 1; $total <= 1000; $total++) {
                    if ($total * $g['percent'] % 100 === 0 && $total - intdiv($total * $g['percent'], 100) === $g['others']) {
                        $found[] = intdiv($total * $g['percent'], 100);
                    }
                }
                return $this->only($found, $p);
            },
            'digit_sum_count' => function (array $p, array $g): int {
                $this->has($p, ['sum' => 'add up to', 'differ' => 'difference between the two digits exactly', 'product' => 'multiply to make'][$g['form']] . " {$g['target']}?");
                $this->has($p, $g['to'] === 99 ? 'two-digit numbers' : 'three-digit numbers less than 300');
                $count = 0;
                for ($n = $g['from']; $n <= $g['to']; $n++) {
                    $digits = array_map('intval', str_split((string)$n));
                    $value = match ($g['form']) {
                        'sum' => array_sum($digits),
                        'differ' => abs($digits[0] - $digits[1]),
                        'product' => array_product($digits),
                    };
                    $count += $value === $g['target'] ? 1 : 0;
                }
                return $count;
            },

            /* ------------------------------------------------------------ level 6 */
            'half_and_more' => function (array $p, array $g): int {
                $this->has($p, "half of them and {$g['one']} more", "left and {$g['two']} more", "has {$g['left']} ");
                $found = [];
                for ($start = 1; $start <= 500; $start++) {
                    if ($start % 2 !== 0) {
                        continue;
                    }
                    $now = $start - intdiv($start, 2) - $g['one'];
                    if ($now < 0 || $now % 2 !== 0) {
                        continue;
                    }
                    $now = $now - intdiv($now, 2) - $g['two'];
                    if ($now === $g['left']) {
                        $found[] = $start;
                    }
                }
                return $this->only($found, $p);
            },
            'two_primes' => function (array $p, array $g): int {
                $found = [];
                if ($g['form'] === 'sum') {
                    $this->has($p, "add up to {$g['sum']}.", 'their product?');
                    for ($a = 2; 2 * $a <= $g['sum']; $a++) {
                        if ($this->prime($a) && $this->prime($g['sum'] - $a)) {
                            $found[] = $a * ($g['sum'] - $a);
                        }
                    }
                    return $this->only($found, $p);
                }
                $this->has($p, "number {$g['product']} is", $g['form'] === 'product_sum' ? 'sum of those' : 'difference between those');
                for ($a = 2; $a * $a <= $g['product']; $a++) {
                    $b = intdiv($g['product'], $a);
                    if ($a * $b === $g['product'] && $this->prime($a) && $this->prime($b)) {
                        $found[] = $g['form'] === 'product_sum' ? $a + $b : $b - $a;
                    }
                }
                return $this->only($found, $p);
            },
            'l_shape' => function (array $p, array $g): int {
                $this->has($p, "{$g['long']} meters long and {$g['wide']} meters wide,", "piece {$g['cut_long']} meters long and {$g['cut_wide']} meters wide", "\${$g['price']} for each");
                $this->has($p, $g['ask'] === 'area' ? 'for each square meter' : 'for each meter');
                // the floor square by square: a square is in unless it is in the corner that was cut out
                $in = static fn(int $x, int $y): bool => $x >= 0 && $y >= 0 && $x < $g['long'] && $y < $g['wide'] && !($x >= $g['long'] - $g['cut_long'] && $y >= $g['wide'] - $g['cut_wide']);
                [$squares, $edges] = [0, 0];
                for ($x = 0; $x < $g['long']; $x++) {
                    for ($y = 0; $y < $g['wide']; $y++) {
                        if (!$in($x, $y)) {
                            continue;
                        }
                        $squares++;
                        foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dx, $dy]) {
                            $edges += $in($x + $dx, $y + $dy) ? 0 : 1;      // a side of the square that is on a wall
                        }
                    }
                }
                return ($g['ask'] === 'area' ? $squares : $edges) * $g['price'];
            },
            'speeds_in_ratio' => function (array $p, array $g): int {
                $this->has($p, "speed is {$g['a']} : {$g['b']}");
                preg_match('/ratio of (\S+)\'s speed to (\S+)\'s speed/', $p['prompt'], $who);
                $found = [];
                if ($g['form'] === 'distance') {
                    $this->has($p, "{$who[1]} rides {$g['far']} km,", "does {$who[2]} ride?");
                    for ($other = 1; $other <= 200; $other++) {
                        if ($g['far'] * $g['b'] === $other * $g['a']) {
                            $found[] = $other;
                        }
                    }
                    return $this->only($found, $p);
                }
                $this->has($p, "{$who[1]} rides at {$g['speed']} km per hour", "after {$g['hours']} hours?");
                for ($slow = 1; $slow <= 200; $slow++) {
                    if ($g['speed'] * $g['b'] === $slow * $g['a']) {
                        // hour by hour
                        [$one, $two] = [0, 0];
                        for ($h = 0; $h < $g['hours']; $h++) {
                            $one += $g['speed'];
                            $two += $slow;
                        }
                        $found[] = $one - $two;
                    }
                }
                return $this->only($found, $p);
            },
            'numbers_from_digits' => function (array $p, array $g): int {
                $digits = $g['digits'];
                $this->has($p, 'digits ' . implode(', ', array_slice($digits, 0, -1)) . ' and ' . end($digits) . ' if');
                $this->has($p, ['even' => 'different even three-digit numbers', 'odd' => 'different odd three-digit numbers', 'five' => 'three-digit multiples of 5'][$g['kind']]);
                $count = 0;
                for ($n = 100; $n <= 999; $n++) {
                    $own = array_map('intval', str_split((string)$n));
                    if (count(array_unique($own)) !== 3 || array_diff($own, $digits) !== []) {
                        continue;
                    }
                    $count += match ($g['kind']) {
                        'even' => $n % 2 === 0,
                        'odd' => $n % 2 === 1,
                        'five' => $n % 5 === 0,
                    } ? 1 : 0;
                }
                return $count;
            },
            'replaced_number' => function (array $p, array $g): int {
                $this->has($p, "mean of {$g['count']} numbers is {$g['mean']}.", "Now the mean is {$g['after']}.");
                $this->has($p, $g['ask'] === 'new' ? "One of the numbers, {$g['known']}, is taken out" : "and {$g['known']} is put in its place");
                $this->has($p, $g['ask'] === 'new' ? 'What is the new number?' : 'What number was taken out?');
                $found = [];
                for ($x = 0; $x <= 500; $x++) {
                    [$out, $in] = $g['ask'] === 'new' ? [$g['known'], $x] : [$x, $g['known']];
                    if ($g['count'] * $g['mean'] - $out + $in === $g['count'] * $g['after']) {
                        $found[] = $x;
                    }
                }
                return $this->only($found, $p);
            },

            /* ------------------------------------------------------------ level 7 */
            'class_average' => function (array $p, array $g): int {
                if ($g['ask'] === 'class') {
                    $this->has($p, "the {$g['boys']} boys in a class have a mean score of {$g['boys_mean']} and the {$g['girls']} girls have a mean score of {$g['known']}.");
                    $total = $g['boys'] * $g['boys_mean'] + $g['girls'] * $g['known'];
                    $this->assertSame(0, $total % ($g['boys'] + $g['girls']), $p['prompt']);
                    return intdiv($total, $g['boys'] + $g['girls']);
                }
                $this->has($p, "has {$g['boys']} boys and {$g['girls']} girls.", "whole class is {$g['known']} and the mean score of the boys is {$g['boys_mean']}.");
                $found = [];
                for ($girls = 0; $girls <= 100; $girls++) {
                    if ($g['boys'] * $g['boys_mean'] + $g['girls'] * $girls === ($g['boys'] + $g['girls']) * $g['known']) {
                        $found[] = $girls;
                    }
                }
                return $this->only($found, $p);
            },
            'sum_of_odds' => function (array $p, array $g): int {
                if ($g['form'] === 'last') {
                    $this->has($p, 'exactly ' . number_format($g['total']) . '.');
                    for ($total = 0, $odd = -1; $total < $g['total'];) {
                        $odd += 2;
                        $total += $odd;
                    }
                    $this->assertSame($g['total'], $total, $p['prompt']);
                    return $odd;
                }
                $this->has($p, $g['from'] === 1 ? "+ ... + {$g['to']}," : "from {$g['from']} to {$g['to']},", "from {$g['from']} to {$g['to']}");
                $this->assertSame([1, 1], [$g['from'] % 2, $g['to'] % 2], $p['prompt']);
                $total = 0;
                for ($n = $g['from']; $n <= $g['to']; $n++) {
                    $total += $n % 2 === 1 ? $n : 0;
                }
                return $total;
            },
            'missing_digit' => function (array $p, array $g): int {
                $this->has($p, "number {$g['pattern']},", 'divisible by ' . ($g['by'] === 12 ? 'both 3 and 4' : $g['by']) . '.', strlen($g['pattern']) === 4 ? 'four-digit' : 'five-digit');
                $this->assertSame(1, substr_count($g['pattern'], 'A'));
                $this->assertNotSame('A', $g['pattern'][0]);
                $fits = [];
                for ($d = 0; $d <= 9; $d++) {
                    if ((int)str_replace('A', (string)$d, $g['pattern']) % $g['by'] === 0) {
                        $fits[] = $d;
                    }
                }
                $this->assertNotSame([], $fits, $p['prompt']);
                if ($g['ask'] === 'digit') {
                    $this->has($p, 'What digit is A?');
                    return $this->only($fits, $p);
                }
                $this->has($p, 'the sum of all the digits that A could be?');
                $this->assertGreaterThan(1, count($fits));
                return array_sum($fits);
            },
            'venn_percent' => function (array $p, array $g): int {
                $this->has($p, "Of the {$g['class']} students", ", {$g['one']}% ", " and {$g['two']}% ", "Exactly {$g['both']} students do both.");
                $this->has($p, $g['ask'] === 'neither' ? 'do neither?' : 'do exactly one of the two?');
                $this->assertSame([0, 0], [$g['class'] * $g['one'] % 100, $g['class'] * $g['two'] % 100], 'whole numbers of students: ' . $p['prompt']);
                [$one, $two] = [intdiv($g['class'] * $g['one'], 100), intdiv($g['class'] * $g['two'], 100)];
                // seat the students in a row: the first group from the left, the second starting so that they share exactly 'both'
                $this->assertLessThanOrEqual($g['class'], $one - $g['both'] + $two, $p['prompt']);
                $tally = [0 => 0, 1 => 0, 2 => 0];
                for ($s = 0; $s < $g['class']; $s++) {
                    $inOne = $s < $one;
                    $inTwo = $s >= $one - $g['both'] && $s < $one - $g['both'] + $two;
                    $tally[($inOne ? 1 : 0) + ($inTwo ? 1 : 0)]++;
                }
                $this->assertSame($g['both'], $tally[2]);
                $this->assertGreaterThan(0, $tally[0]);
                return $g['ask'] === 'neither' ? $tally[0] : $tally[1];
            },
            'consecutive_product' => function (array $p, array $g): int {
                $this->has($p, ($g['count'] === 3 ? 'Three' : 'Five') . ' consecutive ', 'add up to ' . $g['sum'] . '.');
                $found = [];
                for ($first = 1; $first <= $g['sum']; $first++) {
                    $numbers = [];
                    for ($i = 0; $i < $g['count']; $i++) {
                        $numbers[] = $first + $i * $g['step'];
                    }
                    if (array_sum($numbers) === $g['sum']) {
                        $found[] = $numbers[0] * end($numbers);
                        $this->has($p, $g['step'] === 1 ? 'whole numbers' : ($first % 2 === 0 ? 'even numbers' : 'odd numbers'));
                    }
                }
                return $this->only($found, $p);
            },
            'bells_together' => function (array $p, array $g): int {
                $this->has($p, "every {$g['a']} {$g['small']} and", "every {$g['b']} {$g['small']}.");
                $this->has($p, $g['big'] === 'hours' ? "up to and including {$g['span']}:00 p.m." : "in the next {$g['span']} minutes?");
                $this->has($p, $g['big'] === 'hours' ? 'together at noon' : 'Counting a flash at the very end');
                $count = 0;
                for ($t = 1; $t <= 60 * $g['span']; $t++) {         // every minute (or second) after the start, the end included
                    $count += ($t % $g['a'] === 0 && $t % $g['b'] === 0) ? 1 : 0;
                }
                return $count;
            },

            /* ------------------------------------------------------------ level 8 */
            'square_tiles' => function (array $p, array $g): int {
                if ($g['form'] === 'largest') {
                    $this->has($p, "rectangle {$g['long']} ", " by {$g['wide']} ", 'as large as possible');
                    for ($side = min($g['long'], $g['wide']); $g['long'] % $side !== 0 || $g['wide'] % $side !== 0; $side--);
                    $this->assertGreaterThan(1, $side);
                    return intdiv($g['long'] * $g['wide'], $side * $side);
                }
                $this->has($p, "{$g['long']} cm long and {$g['wide']} cm wide.", 'smallest number of tiles');
                for ($side = 1; $side % $g['long'] !== 0 || $side % $g['wide'] !== 0; $side++);
                return intdiv($side * $side, $g['long'] * $g['wide']);
            },
            'up_then_down' => function (array $p, array $g): int {
                $this->has($p, "costs \${$g['dollars']}.", "goes up by {$g['up']}%,", "goes down by {$g['down']}%.");
                $this->has($p, $g['ask'] === 'final' ? 'What is the price now, in cents?' : 'difference between the first price and the last price, in cents?');
                // cent by cent: each change is a whole number of cents
                $cents = 100 * $g['dollars'];
                $this->assertSame(0, $cents * $g['up'] % 100, $p['prompt']);
                $cents += intdiv($cents * $g['up'], 100);
                $this->assertSame(0, $cents * $g['down'] % 100, $p['prompt']);
                $cents -= intdiv($cents * $g['down'], 100);
                if ($g['ask'] === 'final') {
                    return $cents;
                }
                $this->assertNotSame(100 * $g['dollars'], $cents, $p['prompt']);
                return abs($cents - 100 * $g['dollars']);
            },
            'there_and_back' => function (array $p, array $g): int {
                $this->has($p, " {$g['far']} km to ", " at {$g['out']} km per hour, and", "road at {$g['back']} km per hour.", 'Average speed is the whole distance divided by the whole time.');
                $this->assertSame([0, 0], [$g['far'] % $g['out'], $g['far'] % $g['back']], 'whole hours each way: ' . $p['prompt']);
                $hours = intdiv($g['far'], $g['out']) + intdiv($g['far'], $g['back']);
                $this->assertSame(0, 2 * $g['far'] % $hours, $p['prompt']);
                $this->assertNotSame($g['out'], $g['back']);
                return intdiv(2 * $g['far'], $hours);
            },
            'repeating_pattern' => function (array $p, array $g): int {
                $n = count($g['pattern']);
                $this->has($p, 'order: ' . implode(', ', $g['pattern']) . ', and then', "the same $n colors", "first {$g['beads']} beads are {$g['color']}?");
                $count = 0;
                for ($i = 0; $i < $g['beads']; $i++) {              // bead by bead
                    $count += $g['pattern'][$i % $n] === $g['color'] ? 1 : 0;
                }
                $this->assertNotSame(0, $g['beads'] % $n, 'the pattern is cut off part way: ' . $p['prompt']);
                return $count;
            },
            'painters' => function (array $p, array $g): int {
                $hours = static fn(int $h): string => $h === 1 ? '1 hour' : "$h hours";
                $this->has($p, 'in ' . $hours($g['one']) . ', and', 'in ' . $hours($g['two']) . '.');
                $this->assertSame($g['alone'], str_contains($p['prompt'], 'After 1 hour'), $p['prompt']);
                // the job as 60 × one × two small pieces: in a minute the first does 'two' of them and the second 'one'
                $job = 60 * $g['one'] * $g['two'];
                $done = $g['alone'] ? 60 * $g['two'] : 0;
                $this->assertLessThan($job, $done, $p['prompt']);
                for ($minutes = 0; $done < $job; $minutes++) {
                    $done += $g['one'] + $g['two'];
                }
                $this->assertSame($job, $done, 'a whole number of minutes: ' . $p['prompt']);
                return $minutes;
            },
            'smallest_fence' => function (array $p, array $g): int {
                $this->has($p, "exactly {$g['area']} square meters.");
                $perimeters = [];
                for ($w = 1; $w <= $g['area']; $w++) {
                    for ($l = $w; $l <= $g['area']; $l++) {
                        if ($w * $l === $g['area']) {
                            $perimeters[] = 2 * ($w + $l);
                        }
                    }
                }
                switch ($g['ask']) {
                    case 'smallest':
                        $this->has($p, 'What is the smallest perimeter');
                        return min($perimeters);
                    case 'spread':
                        $this->has($p, 'How many meters longer is the largest perimeter');
                        return max($perimeters) - min($perimeters);
                    default:
                        $this->has($p, 'How many different', '2 meters by ' . intdiv($g['area'], 2) . ' meters');
                        $this->assertSame(0, $g['area'] % 2);
                        return count($perimeters);
                }
            },
        ]);
    }
}
