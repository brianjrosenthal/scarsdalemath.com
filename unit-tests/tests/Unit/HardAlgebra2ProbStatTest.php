<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * The unit "Probability and statistics" of "Hard Algebra II"
 * (HardAlgebra2ProbStat): every count is found again by listing the
 * arrangements, the subsets or the outcomes one by one; every binomial is
 * multiplied out; every sum is added term by term from what is printed; and
 * every statistic is worked out from the data on the page.
 */
final class HardAlgebra2ProbStatTest extends TestCase
{
    use HardAlgebra2Checks;

    // ---- counting by listing -------------------------------------------------------------

    /** Every order of $items, handed to $each. */
    private function permutations(array $items, callable $each, array $done = []): void
    {
        if ($items === []) {
            $each($done);
            return;
        }
        foreach ($items as $i => $item) {
            $rest = $items;
            unset($rest[$i]);
            $this->permutations($rest, $each, [...$done, $item]);
        }
    }

    /** Every row of $length of the numbers 0 … $n − 1 (different ones, unless $repeat), handed to $each. */
    private function rows(int $n, int $length, bool $repeat, callable $each, array $done = []): void
    {
        if (count($done) === $length) {
            $each($done);
            return;
        }
        for ($i = 0; $i < $n; $i++) {
            if ($repeat || !in_array($i, $done, true)) {
                $this->rows($n, $length, $repeat, $each, [...$done, $i]);
            }
        }
    }

    /** How many rows of $length of $n things pass $ok. */
    private function countRows(int $n, int $length, bool $repeat, ?callable $ok = null): int
    {
        $count = 0;
        $this->rows($n, $length, $repeat, static function (array $row) use (&$count, $ok): void {
            $count += $ok === null || $ok($row) ? 1 : 0;
        });
        return $count;
    }

    /** How many sets of $size of the numbers 0 … $n − 1 pass $ok (which is handed the set). */
    private function countSets(int $n, int $size, ?callable $ok = null): int
    {
        $count = 0;
        for ($mask = 0; $mask < (1 << $n); $mask++) {
            $set = [];
            for ($i = 0; $i < $n; $i++) {
                if ($mask & (1 << $i)) {
                    $set[] = $i;
                }
            }
            if (count($set) === $size && ($ok === null || $ok($set))) {
                $count++;
            }
        }
        return $count;
    }

    /** Pascal's triangle by adding: row n. @return int[] */
    private function pascalRow(int $n): array
    {
        $row = [1];
        for ($i = 0; $i < $n; $i++) {
            $next = [1];
            for ($j = 1; $j < count($row); $j++) {
                $next[] = $row[$j - 1] + $row[$j];
            }
            $next[] = 1;
            $row = $next;
        }
        return $row;
    }

    /** nPr by its recurrence: a row either leaves the last thing out, or has it in one of its r places. */
    private function arrangeSome(int $n, int $r): int
    {
        if ($r === 0) {
            return 1;
        }
        if ($n < $r) {
            return 0;
        }
        return $this->arrangeSome($n - 1, $r) + $r * $this->arrangeSome($n - 1, $r - 1);
    }

    /** The different arrangements of letters with these counts, by choosing the first letter and going on. */
    private function arrangeLetters(array $counts, array &$memo = []): int
    {
        $counts = array_filter($counts);
        if ($counts === []) {
            return 1;
        }
        ksort($counts);
        $id = json_encode($counts);
        if (!isset($memo[$id])) {
            $total = 0;
            foreach ($counts as $letter => $count) {
                $less = $counts;
                $less[$letter]--;
                $total += $this->arrangeLetters($less, $memo);
            }
            $memo[$id] = $total;
        }
        return $memo[$id];
    }

    private function factorial(int $n): float
    {
        return $n < 2 ? 1.0 : $n * $this->factorial($n - 1);
    }

    /** An expression with factorials and ₙCᵣ, ₙPᵣ in it, as a number. */
    private function counted(string $text): ?float
    {
        $digits = ['₀' => '0', '₁' => '1', '₂' => '2', '₃' => '3', '₄' => '4', '₅' => '5', '₆' => '6', '₇' => '7', '₈' => '8', '₉' => '9'];
        $text = preg_replace_callback('/([₀-₉]+)([CP])([₀-₉]+)/u', function (array $m) use ($digits): string {
            [$n, $r] = [(int)strtr($m[1], $digits), (int)strtr($m[3], $digits)];
            return (string)($m[2] === 'P' ? $this->arrangeSome($n, $r) : $this->pascalRow($n)[$r]);
        }, $text);
        $text = preg_replace_callback('/(\d+)!/', fn(array $m): string => sprintf('%.0f', $this->factorial((int)$m[1])), (string)$text);
        return $this->ev((string)$text);
    }

    private function low(int $n): string
    {
        return strtr((string)$n, ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '4' => '₄', '5' => '₅', '6' => '₆', '7' => '₇', '8' => '₈', '9' => '₉']);
    }

    private function raised(int $n): string
    {
        return strtr((string)$n, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']);
    }

    private function word(int $n): string
    {
        return [1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight'][$n];
    }

    /** The whole numbers in a text. @return int[] */
    private function numbers(string $text): array
    {
        preg_match_all('/−?\d+/u', $text, $m);
        return array_map(static fn(string $n): int => (int)str_replace('−', '-', $n), $m[0]);
    }

    // ---- statistics from data --------------------------------------------------------------

    private function mean(array $data): float
    {
        return array_sum($data) / count($data);
    }

    private function median(array $data): float
    {
        sort($data);
        $n = count($data);
        return $n % 2 === 1 ? (float)$data[($n - 1) / 2] : ($data[$n / 2 - 1] + $data[$n / 2]) / 2;
    }

    /** The values that occur most often; none when no value occurs twice. @return array<int,int|float> */
    private function modes(array $data): array
    {
        $counts = array_count_values(array_map('strval', $data));
        $top = max($counts);
        if ($top === 1) {
            return [];
        }
        $modes = array_map('floatval', array_keys($counts, $top, true));
        sort($modes);
        return $modes;
    }

    private function variance(array $data): float
    {
        $mean = $this->mean($data);
        return array_sum(array_map(static fn($x): float => ($x - $mean) ** 2, $data)) / count($data);
    }

    /** The data on the "Data: …" line. @return int[] */
    private function dataOf(array $lines): array
    {
        foreach ($lines as $line) {
            if (str_starts_with($line, 'Data: ')) {
                return $this->numbers(substr($line, 6));
            }
        }
        $this->fail('no data line: ' . implode(' / ', $lines));
    }

    /** The "value: frequency" lines, as the list of all the values. @return int[] */
    private function tableOf(array $lines): array
    {
        $data = [];
        foreach ($lines as $line) {
            if (preg_match('/^(\d+): (\d+)$/', $line, $m) === 1) {
                $data = [...$data, ...array_fill(0, (int)$m[2], (int)$m[1])];
            }
        }
        $this->assertNotSame([], $data);
        return $data;
    }

    /** A statistic of data that is a list ('list') or a table ('table'), as the level's given names it. */
    private function checkStatistic(array $p, array $data, string $what): void
    {
        switch ($what) {
            case 'mean':
                $this->typedIs($p, $this->mean($data));
                break;
            case 'median':
                $this->typedIs($p, $this->median($data));
                break;
            case 'range':
                $this->typedIs($p, (float)(max($data) - min($data)));
                break;
            case 'mad':
                $mean = $this->mean($data);
                $this->typedIs($p, $this->mean(array_map(static fn(int $x): float => abs($x - $mean), $data)));
                break;
            case 'variance':
                $this->assertStringContainsString('divide by n', $p['prompt']);
                $this->typedIs($p, $this->variance($data));
                break;
            case 'sd':
                $this->assertStringContainsString('divide by n', $p['prompt']);
                $sd = sqrt($this->variance($data));
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)$this->ev($c) - $sd) < 1e-9);
                } else {
                    $this->typedIs($p, $sd);
                }
                break;
            case 'mode':
                $modes = $this->modes($data);
                if (isset($p['choices'])) {
                    $said = $modes === [] ? 'no mode' : implode(' and ', $modes);
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $said);
                } else {
                    $this->assertCount(1, $modes, $p['prompt']);
                    $this->typedIs($p, (float)$modes[0]);
                }
                break;
            case 'drop mean':
            case 'drop median':
                $big = max($data);
                $this->assertStringContainsString("The largest value, $big, is removed", $p['prompt']);
                $rest = $data;
                unset($rest[array_search($big, $rest, true)]);
                $rest = array_values($rest);
                $this->typedIs($p, $what === 'drop mean' ? $this->mean($data) - $this->mean($rest) : $this->median($data) - $this->median($rest));
                break;
            default:
                $this->fail("unknown statistic $what");
        }
    }

    // ---- the levels ------------------------------------------------------------------------

    public function testTheCountingPrinciple(): void
    {
        $kinds = $this->each('counting', function (array $p): void {
            $g = $p['given'];
            $text = $p['prompt'];
            if (isset($g['product'])) {
                [$a, $b, $c] = $g['product'];
                $this->assertSame([$a, $b, $c], $this->numbers($text));
                $count = 0;
                for ($i = 0; $i < $a; $i++) {
                    for ($j = 0; $j < $b; $j++) {
                        for ($k = 0; $k < $c; $k++) {
                            $count++;
                        }
                    }
                }
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['code'])) {
                $this->assertSame(1, preg_match('/^A code is (one|two) letters? followed by (two|three) digits\. The letters come from ([A-F, ]+) and the digits from 1 to (\d)\. (A letter or a digit may|Nothing may) be used more than once\./', $text, $m), $text);
                $read = [count(explode(', ', $m[3])), $m[1] === 'one' ? 1 : 2, (int)$m[4], $m[2] === 'two' ? 2 : 3, $m[5] !== 'Nothing may'];
                $this->assertSame($g['code'], $read);
                $this->typedIs($p, (float)($this->countRows($read[0], $read[1], $read[4]) * $this->countRows($read[2], $read[3], $read[4])));
            } elseif (isset($g['numbers'])) {
                $this->assertSame(1, preg_match('/^How many three-digit numbers(.*) can be formed from the digits ([\d, ]+) if (no digit|a digit) may be used more than once\?/', $text, $m), $text);
                $digits = $this->numbers($m[2]);
                $distinct = $m[3] === 'no digit';
                $this->assertSame([$digits, $distinct], [$g['numbers'][0], $g['numbers'][1]]);
                $this->assertSame(in_array(0, $digits, true), str_contains($text, 'does not begin with 0'));
                $count = 0;
                for ($n = 100; $n <= 999; $n++) {
                    $d = array_map('intval', str_split((string)$n));
                    if (array_diff($d, $digits) !== [] || ($distinct && count(array_unique($d)) < 3)) {
                        continue;
                    }
                    $ok = match (true) {
                        $m[1] === '' => true,
                        $m[1] === ' that are even' => $n % 2 === 0,
                        $m[1] === ' that are odd' => $n % 2 === 1,
                        $m[1] === ' that are multiples of 5' => $n % 5 === 0,
                        preg_match('/^ greater than (\d)00$/', $m[1], $t) === 1 => $n > 100 * (int)$t[1],
                    };
                    $count += $ok ? 1 : 0;
                }
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['row'])) {
                [$n, $how] = $g['row'];
                $this->assertStringStartsWith(ucfirst($this->word($n)) . ' people, Ann and Ben among them', $text);
                $said = match (true) {
                    str_contains($text, 'Ann and Ben must NOT stand next to each other') => 'apart',
                    str_contains($text, 'Ann and Ben must stand next to each other') => 'together',
                    str_contains($text, 'Ann must stand at one of the two ends') => 'end',
                    str_contains($text, 'Ann must stand first on the left') => 'first',
                    str_contains($text, 'Ann and Ben must stand at the two ends') => 'both ends',
                };
                $this->assertSame($how, $said);
                $count = 0;
                $this->permutations(range(0, $n - 1), static function (array $row) use (&$count, $how, $n): void {
                    [$ann, $ben] = [array_search(0, $row, true), array_search(1, $row, true)];
                    $count += match ($how) {
                        'together' => abs($ann - $ben) === 1,
                        'apart' => abs($ann - $ben) !== 1,
                        'end' => $ann === 0 || $ann === $n - 1,
                        'first' => $ann === 0,
                        'both ends' => [min($ann, $ben), max($ann, $ben)] === [0, $n - 1],
                    } ? 1 : 0;
                });
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['routes'])) {
                preg_match_all('/(\d+) roads/', $text, $m);
                [$a, $b, $c, $d] = array_map('intval', $m[1]);
                $this->assertSame([[$a, $b], [$c, $d]], $g['routes']);
                $routes = [];
                foreach ([['B', $a, $b], ['D', $c, $d]] as [$through, $first, $second]) {
                    for ($i = 0; $i < $first; $i++) {
                        for ($j = 0; $j < $second; $j++) {
                            $routes["$through $i $j"] = true;
                        }
                    }
                }
                $this->typedIs($p, (float)count($routes));
            } elseif (isset($g['roundtrip'])) {
                preg_match_all('/(\d+) roads/', $text, $m);
                [$a, $b] = array_map('intval', $m[1]);
                $again = str_contains($text, 'may be used again');
                $this->assertSame([$a, $b, $again], $g['roundtrip']);
                $this->assertSame(!$again, str_contains($text, 'without using any road twice'));
                $count = 0;
                for ($i = 0; $i < $a; $i++) {
                    for ($j = 0; $j < $b; $j++) {
                        for ($k = 0; $k < $b; $k++) {
                            for ($l = 0; $l < $a; $l++) {
                                $count += $again || ($k !== $j && $l !== $i) ? 1 : 0;
                            }
                        }
                    }
                }
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['factorials'])) {
                preg_match_all('/(\d+)!/', $text, $m);
                $this->assertSame($g['factorials'], array_map('intval', $m[1]));
                $this->typedIs($p, (float)$this->counted(substr($text, strlen('Evaluate: '))));
            } elseif (isset($g['fequation'])) {
                [$top, $bottom, $value] = $g['fequation'];
                $this->assertStringContainsString($this->nFactorial($top) . '/' . $this->nFactorial($bottom) . " = $value", $text);
                $found = [];
                for ($n = max(0, -$bottom); $n <= 40; $n++) {
                    if (abs($this->factorial($n + $top) / $this->factorial($n + $bottom) - $value) < 1e-6) {
                        $found[] = $n;
                    }
                }
                $this->assertCount(1, $found, $text);
                $this->typedIs($p, (float)$found[0]);
            } else {
                [$top, $bottom] = $g['fsimplify'];
                $this->assertStringContainsString($this->nFactorial($top) . '/' . $this->nFactorial($bottom) . '?', $text);
                $this->onlyTheMarkedOne($p, function (string $c) use ($top, $bottom): bool {
                    foreach ([4, 6, 9] as $n) {
                        if (abs((float)$this->ev($c, ['n' => (float)$n]) - $this->factorial($n + $top) / $this->factorial($n + $bottom)) > 1e-6) {
                            return false;
                        }
                    }
                    return true;
                });
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }

    private function nFactorial(int $offset): string
    {
        return $offset === 0 ? 'n!' : '(n ' . ($offset > 0 ? '+' : '−') . ' ' . abs($offset) . ')!';
    }

    /** "Solve for n: ₙP₂ = 56": the one n that does it. */
    private function checkSolve(array $p): void
    {
        [$letter, $r, $value] = $p['given']['solve'];
        $this->assertStringContainsString('ₙ' . $letter . $this->low($r) . " = $value", $p['prompt']);
        $found = [];
        for ($n = $r; $n <= 60; $n++) {
            if (($letter === 'P' ? $this->arrangeSome($n, $r) : $this->pascalRow($n)[$r]) === $value) {
                $found[] = $n;
            }
        }
        $this->assertCount(1, $found, $p['prompt']);
        $this->typedIs($p, (float)$found[0]);
    }

    public function testPermutations(): void
    {
        $kinds = $this->each('permutations', function (array $p): void {
            $g = $p['given'];
            $text = $p['prompt'];
            if (isset($g['perm'])) {
                [$n, $r] = $g['perm'];
                $count = $n ** $r <= 20000 ? $this->countRows($n, $r, false) : $this->arrangeSome($n, $r);
                $this->assertSame($this->arrangeSome($n, $r), $count);
                if (isset($p['choices'])) {
                    $this->assertStringContainsString($this->low($n) . 'P' . $this->low($r) . '?', $text);
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)$this->counted($c) - $count) < 1e-6);
                    return;
                }
                if ($p['kind'] === 'nPr value') {
                    $this->assertStringContainsString('Evaluate ' . $this->low($n) . 'P' . $this->low($r) . ' ', $text);
                } else {
                    $this->assertSame($n, $this->numbers($text)[0]);
                    $this->assertSame($r, $p['kind'] === 'all of n in a row' ? $n : (preg_match('/treasurer|bronze/', $text) === 1 ? 3 : 2));
                }
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['word'])) {
                $word = $g['word'];
                $this->assertStringContainsString("the letters of $word", $text);
                $letters = str_split($word);
                if ($g['rule'] === 'all' || $g['rule'] === 'formula') {
                    $count = $this->arrangeLetters(array_count_values($letters));
                    if (strlen($word) <= 6) {
                        $seen = [];
                        $this->permutations($letters, static function (array $row) use (&$seen): void {
                            $seen[implode('', $row)] = true;
                        });
                        $this->assertCount($count, $seen, $word);
                    }
                    if ($g['rule'] === 'formula') {
                        $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)$this->counted($c) - $count) < 1e-6);
                    } else {
                        $this->typedIs($p, (float)$count);
                    }
                    return;
                }
                $this->assertCount(strlen($word), array_unique($letters), 'all different letters');
                $vowel = static fn(string $l): bool => str_contains('AEIOU', $l);
                $this->assertSame($g['rule'] === 'vowel first', str_contains($text, 'begin with a vowel'));
                $this->assertSame($g['rule'] !== 'vowel first', str_contains($text, 'begin with a consonant and end with a consonant'));
                $count = 0;
                $this->permutations($letters, static function (array $row) use (&$count, $g, $vowel): void {
                    $count += ($g['rule'] === 'vowel first' ? $vowel($row[0]) : !$vowel($row[0]) && !$vowel($row[count($row) - 1])) ? 1 : 0;
                });
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['circle'])) {
                $n = $g['circle'];
                $this->assertStringStartsWith(ucfirst($this->word($n)) . ' people sit around a round table', $text);
                $this->assertStringContainsString('rotated', $text);
                $seen = [];
                $this->permutations(range(0, $n - 1), static function (array $row) use (&$seen, $n): void {
                    $at = array_search(0, $row, true);
                    $seen[implode('', [...array_slice($row, $at), ...array_slice($row, 0, $at)])] = true;
                });
                $this->typedIs($p, (float)count($seen));
            } elseif (isset($g['shelf'])) {
                [$a, $b, $how] = $g['shelf'];
                $this->assertSame([$a, $b], array_slice($this->numbers($text), 0, 2));
                $said = match (true) {
                    str_contains($text, 'boys and girls must alternate') => 'alternate',
                    str_contains($text, 'the math books must all be next to each other') => 'block',
                    str_contains($text, 'the books of each subject must be kept together') => 'both blocks',
                };
                $this->assertSame($how, $said);
                $count = 0;
                $together = static function (array $places): bool {
                    return max($places) - min($places) === count($places) - 1;
                };
                $this->permutations(range(0, $a + $b - 1), static function (array $row) use (&$count, $a, $how, $together): void {
                    $first = array_keys(array_filter($row, static fn(int $x): bool => $x < $a));
                    $second = array_keys(array_filter($row, static fn(int $x): bool => $x >= $a));
                    if ($how === 'alternate') {
                        $ok = true;
                        for ($i = 1; $i < count($row); $i++) {
                            $ok = $ok && (($row[$i] < $a) !== ($row[$i - 1] < $a));
                        }
                    } else {
                        $ok = $together($first) && ($how === 'block' || $together($second));
                    }
                    $count += $ok ? 1 : 0;
                });
                $this->typedIs($p, (float)$count);
            } else {
                $this->checkSolve($p);
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    /** A hand of cards (each [suit 0-3, rank 1-13]; suits 0 and 1 are red) is of the kind named. */
    private function handIs(array $hand, string $how): bool
    {
        $suits = array_column($hand, 0);
        $ranks = array_column($hand, 1);
        sort($ranks);
        return match ($how) {
            'same rank' => count(array_unique($ranks)) === 1,
            'same suit' => count(array_unique($suits)) === 1,
            'faces' => min($ranks) >= 11,
            'hearts' => array_unique($suits) === [0],
            'aces' => array_unique($ranks) === [1],
            'colours' => ($suits[0] < 2) !== ($suits[1] < 2),
            'ace king' => $ranks === [1, 13],
            'kings queen' => $ranks === [12, 13, 13],
        };
    }

    public function testCombinations(): void
    {
        $deck = [];
        for ($suit = 0; $suit < 4; $suit++) {
            for ($rank = 1; $rank <= 13; $rank++) {
                $deck[] = [$suit, $rank];
            }
        }
        $hands = [];
        $kinds = $this->each('combinations', function (array $p) use ($deck, &$hands): void {
            $g = $p['given'];
            $text = $p['prompt'];
            if (isset($g['comb'])) {
                [$n, $r] = $g['comb'];
                $count = $this->pascalRow($n)[$r];
                if ($n <= 11) {
                    $this->assertSame($count, $this->countSets($n, $r));
                }
                if (str_starts_with($text, 'Evaluate')) {
                    $this->assertStringContainsString('Evaluate ' . $this->low($n) . 'C' . $this->low($r), $text);
                } else {
                    $read = $this->numbers($text);
                    sort($read);
                    $this->assertSame([$r, $n], $read);
                }
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['equal'])) {
                [$n, $r] = $g['equal'];
                $this->assertStringStartsWith($this->low($n) . 'C' . $this->low($r) . ' = ' . $this->low($n) . "Cₓ and x ≠ $r.", $text);
                $row = $this->pascalRow($n);
                $found = array_values(array_filter(range(0, $n), static fn(int $x): bool => $x !== $r && $row[$x] === $row[$r]));
                $this->assertCount(1, $found, $text);
                $this->typedIs($p, (float)$found[0]);
            } elseif (isset($g['committee'])) {
                [$men, $women, $size, $how, $k] = $g['committee'];
                $this->assertStringStartsWith("A committee of $size is chosen from $men men and $women women.", $text);
                if ($how === 'exactly') {
                    $this->assertSame(1, preg_match('/exactly (\d) m[ae]n and (\d) wom[ae]n\?$/', $text, $m), $text);
                    $this->assertSame([$size - $k, $k], [(int)$m[1], (int)$m[2]]);
                } else {
                    $this->assertMatchesRegularExpression('/have ' . $how . ' (' . $k . '|' . $this->word($k) . ') wom[ae]n\?$/', $text);
                }
                $count = $this->countSets($men + $women, $size, static function (array $set) use ($men, $how, $k): bool {
                    $w = count(array_filter($set, static fn(int $i): bool => $i >= $men));
                    return ['exactly' => $w === $k, 'at least' => $w >= $k, 'at most' => $w <= $k][$how];
                });
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['people'])) {
                [$n, $size, $how] = $g['people'];
                $this->assertStringStartsWith("A committee of $size is chosen from $n people, Ann and Ben among them.", $text);
                $said = match (true) {
                    str_contains($text, 'if Ann must be on it?') => 'in',
                    str_contains($text, 'if Ann cannot be on it?') => 'out',
                    str_contains($text, 'if Ann and Ben refuse to be on it together?') => 'not both',
                    str_contains($text, 'if Ann and Ben must both be on it?') => 'both',
                };
                $this->assertSame($how, $said);
                $count = $this->countSets($n, $size, static function (array $set) use ($how): bool {
                    [$ann, $ben] = [in_array(0, $set, true), in_array(1, $set, true)];
                    return ['in' => $ann, 'out' => !$ann, 'not both' => !($ann && $ben), 'both' => $ann && $ben][$how];
                });
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['shape'])) {
                [$shape, $n] = $g['shape'];
                $this->assertSame([$n], $this->numbers($text));
                $this->assertStringContainsString(['handshakes' => 'handshakes', 'diagonals' => 'diagonals', 'triangles' => 'triangles', 'lines' => 'lines pass through two', 'games' => 'games'][$shape], $text);
                $count = 0;
                for ($i = 0; $i < $n; $i++) {
                    for ($j = $i + 1; $j < $n; $j++) {
                        if ($shape === 'triangles') {
                            $count += $n - 1 - $j;                             // a third point after these two
                        } elseif ($shape === 'diagonals') {
                            $count += $j - $i === 1 || $j - $i === $n - 1 ? 0 : 1;      // not a side
                        } else {
                            $count++;
                        }
                    }
                }
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['arranged'])) {
                [$men, $women, $length, $needed] = $g['arranged'];
                if ($women === 0) {
                    $this->assertStringStartsWith("$length of $men different books are chosen and then put in a row", $text);
                } else {
                    $this->assertStringStartsWith("2 of $men men and 2 of $women women are chosen, and the four of them then stand in a row", $text);
                }
                $count = $this->countRows($men + $women, $length, false, static fn(array $row): bool => $women === 0 || count(array_filter($row, static fn(int $i): bool => $i >= $men)) === $needed);
                $this->typedIs($p, (float)$count);
            } elseif (isset($g['solve'])) {
                $this->checkSolve($p);
            } else {
                [$size, $how] = $g['hand'];
                $this->assertStringContainsString('52 cards', $text);
                $this->assertStringContainsString("hands of $size cards", $text);
                $this->assertStringContainsString(['same rank' => 'of the same rank', 'same suit' => 'both cards of the same suit', 'faces' => $this->word($size) . ' face cards', 'hearts' => $this->word($size) . ' hearts',
                    'aces' => $this->word($size) . ' aces', 'colours' => 'one red card and one black card', 'ace king' => 'one ace and one king', 'kings queen' => 'two kings and one queen'][$how], $text);
                if (!isset($hands["$size $how"])) {
                    $count = 0;
                    for ($i = 0; $i < 52; $i++) {
                        for ($j = $i + 1; $j < 52; $j++) {
                            if ($size === 2) {
                                $count += $this->handIs([$deck[$i], $deck[$j]], $how) ? 1 : 0;
                                continue;
                            }
                            for ($k = $j + 1; $k < 52; $k++) {
                                $count += $this->handIs([$deck[$i], $deck[$j], $deck[$k]], $how) ? 1 : 0;
                            }
                        }
                    }
                    $hands["$size $how"] = $count;
                }
                $this->typedIs($p, (float)$hands["$size $how"]);
            }
        });
        $this->assertGreaterThanOrEqual(22, count($kinds), implode(', ', $kinds));
    }

    /** Whether a card [suit 0-3: hearts, diamonds, clubs, spades; rank 1-13] is what the word says. */
    private function cardIs(array $card, string $what): bool
    {
        [$suit, $rank] = $card;
        return match ($what) {
            'heart' => $suit === 0, 'diamond' => $suit === 1, 'club' => $suit === 2, 'spade' => $suit === 3, 'red' => $suit <= 1, 'black' => $suit >= 2,
            'face' => $rank >= 11, 'ace' => $rank === 1, 'king' => $rank === 13, 'queen' => $rank === 12, 'seven' => $rank === 7, 'ten' => $rank === 10,
        };
    }

    public function testTheRulesOfProbability(): void
    {
        $said = ['heart' => 'a heart', 'spade' => 'a spade', 'club' => 'a club', 'diamond' => 'a diamond', 'red' => 'a red card', 'black' => 'a black card', 'face' => 'a face card', 'ace' => 'an ace', 'king' => 'a king',
            'queen' => 'a queen', 'seven' => 'a 7', 'ten' => 'a 10'];
        $kinds = $this->each('probability', function (array $p) use ($said): void {
            $g = $p['given'];
            $text = $p['prompt'];
            if (isset($g['dice'])) {
                [$event, $s] = $g['dice'];
                $what = ['sum' => "the sum is $s?", 'sum at least' => "the sum is at least $s?", 'sum less than' => "the sum is less than $s?", 'doubles' => 'both dice show the same number?',
                    'sum or doubles' => "the sum is $s or both dice show the same number?", 'at least one' => "at least one of the dice shows a $s?", 'different' => 'the two dice show different numbers?', 'product even' => 'the product of the two numbers is even?'][$event];
                $this->assertStringStartsWith('Two fair dice are rolled.', $text);
                $this->assertStringEndsWith("What is the probability that $what", $text);
                $count = 0;
                for ($a = 1; $a <= 6; $a++) {
                    for ($b = 1; $b <= 6; $b++) {
                        $count += match ($event) {
                            'sum' => $a + $b === $s, 'sum at least' => $a + $b >= $s, 'sum less than' => $a + $b < $s, 'doubles' => $a === $b, 'sum or doubles' => $a + $b === $s || $a === $b,
                            'at least one' => $a === $s || $b === $s, 'different' => $a !== $b, 'product even' => $a * $b % 2 === 0,
                        } ? 1 : 0;
                    }
                }
                $this->typedIs($p, $count / 36);
            } elseif (isset($g['card'])) {
                [$op, $a, $b] = $g['card'];
                $this->assertStringContainsString('52 cards', $text);
                $this->assertStringEndsWith(['or' => "that it is $said[$a] or $said[$b]?", 'not' => "that it is NOT $said[$a]?", 'and' => "that it is both $said[$a] and $said[$b]?", 'nor' => "that it is neither $said[$a] nor $said[$b]?"][$op], $text);
                $count = 0;
                for ($suit = 0; $suit < 4; $suit++) {
                    for ($rank = 1; $rank <= 13; $rank++) {
                        [$isA, $isB] = [$this->cardIs([$suit, $rank], $a), $this->cardIs([$suit, $rank], $b)];
                        $count += ['or' => $isA || $isB, 'not' => !$isA, 'and' => $isA && $isB, 'nor' => !$isA && !$isB][$op] ? 1 : 0;
                    }
                }
                $this->typedIs($p, $count / 52);
            } elseif (isset($g['marbles'])) {
                [$red, $blue, $replace, $event] = $g['marbles'];
                $this->assertStringStartsWith("A bag holds $red red and $blue blue marbles. One marble is drawn at random and " . ($replace ? 'put back' : 'NOT put back') . ', and then a second', $text);
                $this->assertStringEndsWith(['both red' => 'that both marbles are red?', 'different' => 'that the two marbles have different colors?', 'same' => 'that the two marbles have the same color?',
                    'red then blue' => 'that the first marble is red and the second is blue?', 'at least one red' => 'that at least one of the two marbles is red?'][$event], $text);
                [$count, $all] = [0, 0];
                for ($i = 0; $i < $red + $blue; $i++) {
                    for ($j = 0; $j < $red + $blue; $j++) {
                        if (!$replace && $i === $j) {
                            continue;
                        }
                        [$r1, $r2] = [$i < $red, $j < $red];
                        $all++;
                        $count += ['both red' => $r1 && $r2, 'different' => $r1 !== $r2, 'same' => $r1 === $r2, 'red then blue' => $r1 && !$r2, 'at least one red' => $r1 || $r2][$event] ? 1 : 0;
                    }
                }
                $this->typedIs($p, $count / $all);
            } elseif (isset($g['rule'])) {
                preg_match_all('/P\(([^)]+)\) = (\d+\/\d+)/', $text, $m);
                $given = array_map(fn(string $f): float => (float)$this->ev($f), array_combine($m[1], $m[2]));
                $answer = $p['expect']['value'];
                $this->assertSame(1, preg_match('/What is P\(([^)]+)\)\?$/', $text, $asked), $text);
                switch ($g['rule']) {
                    case 'find or':
                    case 'find and':
                        // 2400 people: A is the first so many of them, and B is placed so that what is given holds. Then count.
                        $people = 2400;
                        $size = static fn(float $chance): int => (int)round($chance * $people);
                        $this->assertEqualsWithDelta($given['A'] * $people, $size($given['A']), 1e-6);
                        $this->assertEqualsWithDelta($given['B'] * $people, $size($given['B']), 1e-6);
                        $startOfB = $g['rule'] === 'find or' ? $size($given['A']) - $size($given['A and B']) : $size($given['A or B']) - $size($given['B']);
                        $this->assertGreaterThan(0, $startOfB);
                        $this->assertLessThan($size($given['A']), $startOfB);
                        $this->assertLessThan($people, $startOfB + $size($given['B']));
                        [$both, $either] = [0, 0];
                        for ($i = 0; $i < $people; $i++) {
                            [$inA, $inB] = [$i < $size($given['A']), $i >= $startOfB && $i < $startOfB + $size($given['B'])];
                            $both += $inA && $inB ? 1 : 0;
                            $either += $inA || $inB ? 1 : 0;
                        }
                        $this->assertSame($g['rule'] === 'find or' ? 'A or B' : 'A and B', $asked[1]);
                        $this->assertArrayHasKey($g['rule'] === 'find or' ? 'A and B' : 'A or B', $given);
                        $this->typedIs($p, ($g['rule'] === 'find or' ? $either : $both) / $people);
                        break;
                    case 'exclusive':
                        $this->assertStringContainsString('mutually exclusive', $text);
                        $this->assertSame('A or B', $asked[1]);
                        $this->typedIs($p, $given['A'] + $given['B']);
                        break;
                    default:
                        $this->assertStringContainsString('independent events', $text);
                        $this->assertSame($g['rule'] === 'independent and' ? 'A and B' : 'A or B', $asked[1]);
                        // Four outcomes: each happens or not.
                        $chance = ['A and B' => 0.0, 'A or B' => 0.0];
                        foreach ([[true, true], [true, false], [false, true], [false, false]] as [$a, $b]) {
                            $weight = ($a ? $given['A'] : 1 - $given['A']) * ($b ? $given['B'] : 1 - $given['B']);
                            $chance['A and B'] += $a && $b ? $weight : 0;
                            $chance['A or B'] += $a || $b ? $weight : 0;
                        }
                        $this->typedIs($p, $chance[$asked[1]]);
                }
            } elseif (isset($g['two'])) {
                preg_match_all('/probability (\d+\/\d+)/', $text, $m);
                [$pa, $pb] = array_map(fn(string $f): float => (float)$this->ev($f), $m[1]);
                $this->assertEqualsWithDelta($g['two'][0][0] / $g['two'][0][1], $pa, 1e-12);
                $this->assertEqualsWithDelta($g['two'][1][0] / $g['two'][1][1], $pb, 1e-12);
                $this->assertStringEndsWith(['both' => 'that both of them solve it?', 'exactly one' => 'that exactly one of them solves it?', 'at least one' => 'that at least one of them solves it?', 'neither' => 'that neither of them solves it?'][$g['event']], $text);
                $chance = 0.0;
                foreach ([[1, 1], [1, 0], [0, 1], [0, 0]] as [$a, $b]) {
                    $ok = ['both' => $a + $b === 2, 'exactly one' => $a + $b === 1, 'at least one' => $a + $b >= 1, 'neither' => $a + $b === 0][$g['event']];
                    $chance += $ok ? ($a ? $pa : 1 - $pa) * ($b ? $pb : 1 - $pb) : 0;
                }
                $this->typedIs($p, $chance);
            } elseif (isset($g['subset'])) {
                [$red, $blue, $size, $j] = $g['subset'];
                if (str_starts_with($text, 'A committee')) {
                    $this->assertStringStartsWith("A committee of $size is chosen at random from $blue men and $red women. What is the probability that it has exactly $j wom", $text);
                } else {
                    $this->assertStringStartsWith("A bag holds $red red and $blue blue marbles. " . ucfirst($this->word($size)) . ' marbles are drawn at random, all at once.', $text);
                    $this->assertMatchesRegularExpression("/that exactly $j of them (is|are) red\\?$/", $text);
                }
                $good = $this->countSets($red + $blue, $size, static fn(array $set): bool => count(array_filter($set, static fn(int $i): bool => $i < $red)) === $j);
                $this->typedIs($p, $good / $this->countSets($red + $blue, $size));
            } elseif (isset($g['repeat'])) {
                [$what, $n, $which] = $g['repeat'];
                $sides = $what === 'coin' ? 2 : 6;
                $this->assertStringStartsWith($what === 'coin' ? "A fair coin is tossed $n times." : "A fair die is rolled $n times.", $text);
                $this->assertStringEndsWith($what === 'die' ? "that a $which comes up at least once?" : ($which === 'at least one' ? 'of at least one head?' : 'that all the tosses come out the same?'), $text);
                $good = $this->countRows($sides, $n, true, static function (array $row) use ($what, $which): bool {
                    return $what === 'die' ? in_array($which - 1, $row, true) : ($which === 'at least one' ? in_array(0, $row, true) : count(array_unique($row)) === 1);
                });
                $this->typedIs($p, $good / $sides ** $n);
            } else {
                [$a, $b, $for] = $g['odds'];
                $this->assertStringStartsWith('The odds ' . ($for ? 'in favor of' : 'against') . " an event are $a to $b:", $text);
                $this->assertStringContainsString($for ? 'the probability that it happens and the probability that it does not' : 'the probability that it does NOT happen and the probability that it does', $text);
                $chance = $p['expect']['value'];
                $this->assertEqualsWithDelta($a / $b, $for ? $chance / (1 - $chance) : (1 - $chance) / $chance, 1e-9, $text);
                $this->typedIs($p, $chance);
            }
        });
        $this->assertGreaterThanOrEqual(30, count($kinds), implode(', ', $kinds));
    }

    public function testBinomialProbability(): void
    {
        $kinds = $this->each('binomial_probability', function (array $p): void {
            $g = $p['given'];
            $text = $p['prompt'];
            [$n, [$a, $b]] = [$g['trials'], $g['p']];
            switch ($g['story']) {
                case 'coin':
                    $this->assertSame([1, 2], [$a, $b]);
                    $this->assertStringStartsWith("A fair coin is tossed $n times.", $text);
                    $this->assertMatchesRegularExpression('/heads?\?$/', $text);
                    break;
                case 'six':
                    $this->assertSame([1, 6], [$a, $b]);
                    $this->assertStringStartsWith("A fair die is rolled $n times.", $text);
                    $this->assertMatchesRegularExpression('/(six|sixes)\?$/', $text);
                    break;
                case 'high':
                    $this->assertSame([1, 3], [$a, $b]);              // two faces of six
                    $this->assertStringStartsWith("A fair die is rolled $n times.", $text);
                    $this->assertStringContainsString('a 5 or a 6', $text);
                    break;
                case 'guesser':
                    $this->assertSame([1, 4], [$a, $b]);
                    $this->assertStringStartsWith("A quiz has $n multiple-choice questions, each with 4 choices of which exactly one is right. A student guesses every answer at random.", $text);
                    break;
                default:
                    $this->assertSame(1, preg_match('/^A basketball player makes each free throw with probability (\d+)\/(\d+), independently of the others\. She takes (\d+) free throws\./', $text, $m), $text);
                    $this->assertSame([$a, $b, $n], [(int)$m[1], (int)$m[2], (int)$m[3]]);
            }
            // Every way the n trials can come out, each trial one of b equally likely things of which the first a are successes.
            $ways = array_fill(0, $n + 1, 0);
            $this->rows($b, $n, true, static function (array $row) use (&$ways, $a): void {
                $ways[count(array_filter($row, static fn(int $x): bool => $x < $a))]++;
            });
            if ($g['event'] === 'most likely') {
                $this->assertStringContainsString('the most likely number of', $text);
                $best = array_keys($ways, max($ways), true);
                $this->assertCount(1, $best, $text);
                $this->typedIs($p, (float)$best[0]);
                return;
            }
            $r = $g['r'];
            $this->assertMatchesRegularExpression('/\b' . $g['event'] . " $r\\b/", $text);
            $good = 0;
            foreach ($ways as $successes => $count) {
                $good += ['exactly' => $successes === $r, 'at least' => $successes >= $r, 'at most' => $successes <= $r][$g['event']] ? $count : 0;
            }
            $chance = $good / $b ** $n;
            if (isset($p['choices'])) {
                $this->assertStringContainsString('Which expression gives the probability', $text);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)$this->counted($c) - $chance) < 1e-9);
            } else {
                $this->typedIs($p, $chance);
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    /** A binomial ([c, i, j] twice: c·xⁱ·yʲ) to the power n, multiplied out: "i,j" => coefficient. */
    private function expand(array $terms, int $n): array
    {
        $product = ['0,0' => 1];
        for ($step = 0; $step < $n; $step++) {
            $next = [];
            foreach ($product as $key => $c) {
                [$i, $j] = array_map('intval', explode(',', $key));
                foreach ($terms as [$tc, $ti, $tj]) {
                    $to = ($i + $ti) . ',' . ($j + $tj);
                    $next[$to] = ($next[$to] ?? 0) + $c * $tc;
                }
            }
            $product = array_filter($next);
        }
        return $product;
    }

    public function testTheBinomialTheorem(): void
    {
        $kinds = $this->each('binomial_theorem', function (array $p): void {
            $g = $p['given'];
            $text = $p['prompt'];
            if (isset($g['pascal'])) {
                [$n, $at] = $g['pascal'];
                $row = $this->pascalRow($n);
                if ($at > 0) {
                    $this->assertSame(1, preg_match('/begins 1, (\d+), \.\.\. What is the (\d+)(st|nd|rd|th) number of that row\?$/', $text, $m), $text);
                    $this->assertSame([$n, $at], [(int)$m[1], (int)$m[2]]);
                    $this->typedIs($p, (float)$row[$at - 1]);
                } elseif ($at === 0) {
                    $this->assertMatchesRegularExpression("/begins 1, $n, \\.\\.\\. What is the sum of all the numbers in that row\\?$|^Evaluate " . $this->low($n) . 'C₀ \+ .* \+ ' . $this->low($n) . 'C' . $this->low($n) . ' /u', $text);
                    $this->typedIs($p, (float)array_sum($row));
                } else {
                    $this->assertStringContainsString('(a + b)' . $this->raised($n) . '?', $text);
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === implode(', ', $row));
                }
                return;
            }
            // What is printed is the binomial that 'binomial' says.
            [$terms, $n] = [$g['binomial'], $g['n']];
            $this->assertStringContainsString($g['text'] . $this->raised($n) . (str_contains($text, 'How many terms') ? ' have' : (preg_match('/^In the expansion of \S+ [+−] \S+,/u', $text) === 1 ? ',' : '?')), $text);
            foreach ([[1.3, 0.7], [-0.6, 1.9]] as [$x, $y]) {
                $value = 0.0;
                foreach ($terms as [$c, $i, $j]) {
                    $value += $c * $x ** $i * $y ** $j;
                }
                $this->assertEqualsWithDelta($value, (float)$this->ev($g['text'], ['x' => $x, 'y' => $y]), 1e-9, $g['text']);
            }
            $expansion = $this->expand($terms, $n);
            $worth = static fn(int $c, int $i, int $j, float $x, float $y): float => $c * $x ** $i * $y ** $j;
            switch ($g['ask']) {
                case 'coefficient':
                    [$i, $j] = $g['power'];
                    if ($i === 0 && $j === 0) {
                        $this->assertStringContainsString('what is the constant term (the term without x)?', $text);
                    } else {
                        $this->assertSame(1, preg_match('/what is the coefficient of (?:the term that contains )?(\S+)\?$/u', $text, $m), $text);
                        $this->assertEqualsWithDelta(1.3 ** $i * 0.7 ** $j, (float)$this->ev($m[1], ['x' => 1.3, 'y' => 0.7]), 1e-9, $text);
                    }
                    $this->assertArrayHasKey("$i,$j", $expansion, $text);
                    $this->typedIs($p, (float)$expansion["$i,$j"]);
                    break;
                case 'term':
                    $this->assertStringContainsString('written in descending powers of x', $text);
                    $at = $g['at'];
                    if (str_contains($text, 'what is the middle term?')) {
                        $this->assertSame(0, $n % 2);
                        $this->assertSame($n / 2 + 1, $at);
                    } else {
                        $this->assertSame(1, preg_match('/what is the (\d+)(st|nd|rd|th) term\?$/', $text, $m), $text);
                        $this->assertSame($at, (int)$m[1]);
                    }
                    $list = [];
                    foreach ($expansion as $key => $c) {
                        [$i, $j] = array_map('intval', explode(',', $key));
                        $list[] = [$c, $i, $j];
                    }
                    usort($list, static fn(array $a, array $b): int => $b[1] <=> $a[1]);
                    $this->assertCount($n + 1, $list);
                    $right = $list[$at - 1];
                    $this->onlyTheMarkedOne($p, function (string $c) use ($right, $worth): bool {
                        foreach ([[1.3, 0.7], [-0.6, 1.9]] as [$x, $y]) {
                            $value = $worth($right[0], $right[1], $right[2], $x, $y);
                            if (abs((float)$this->ev($c, ['x' => $x, 'y' => $y]) - $value) > 1e-7 * max(1.0, abs($value))) {
                                return false;
                            }
                        }
                        return true;
                    });
                    break;
                case 'count':
                    $this->assertStringStartsWith('How many terms does the expansion of', $text);
                    $this->typedIs($p, (float)count($expansion));
                    break;
                default:
                    $this->assertStringStartsWith('What is the sum of all the coefficients in the expansion of', $text);
                    $this->typedIs($p, (float)array_sum($expansion));
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    /** A sum written "Σ (3k − 2) for k = 4 to 9": its terms, one by one. @return float[] */
    private function termsOf(string $sum): array
    {
        $this->assertSame(1, preg_match('/Σ (.+) for k = (−?\d+) to (−?\d+)/u', $sum, $m), $sum);
        $term = str_replace(['ᵏ⁺¹', 'ᵏ'], ['^(k+1)', '^(k)'], $m[1]);
        $terms = [];
        for ($k = (int)str_replace('−', '-', $m[2]); $k <= (int)str_replace('−', '-', $m[3]); $k++) {
            $value = $this->ev($term, ['k' => (float)$k]);
            $this->assertNotNull($value, "$sum at k = $k");
            $terms[] = $value;
        }
        return $terms;
    }

    /** Terms as they are compared: the zeros left out, since they add nothing. @return string[] */
    private function nonZero(array $terms): array
    {
        return array_values(array_map(static fn(float $t): string => sprintf('%.6f', $t), array_filter($terms, static fn(float $t): bool => abs($t) > 1e-12)));
    }

    public function testSigmaNotation(): void
    {
        $kinds = $this->each('sigma', function (array $p, array $lines): void {
            $g = $p['given'];
            $text = $p['prompt'];
            if (isset($g['sigma'])) {
                $terms = $this->termsOf($text);
                $this->typedIs($p, $g['sigma'] === 'count' ? (float)count($terms) : array_sum($terms));
                $this->assertSame($g['sigma'] === 'count', str_starts_with($text, 'How many terms are added in'));
            } elseif (isset($g['data'])) {
                preg_match_all('/x([₀-₉]+) = (\d+)/u', $text, $mx);
                preg_match_all('/f([₀-₉]+) = (\d+)/u', $text, $mf);
                [$x, $f] = [array_map('intval', $mx[2]), array_map('intval', $mf[2])];
                $n = count($x);
                $this->assertSame(array_map(fn(int $i): string => $this->low($i), range(1, $n)), $mx[1]);
                $this->assertStringContainsString("(Every sum is for i = 1 to $n.)", $text);
                $c = $g['c'];
                $mean = array_sum($x) / $n;
                [$expression, $answer] = match ($g['data']) {
                    'squares' => ['evaluate Σ xᵢ².', array_sum(array_map(static fn(int $v): int => $v * $v, $x))],
                    'square of the sum' => ['evaluate (Σ xᵢ)².', array_sum($x) * array_sum($x)],
                    'deviations' => ['evaluate Σ (xᵢ − x̄), where x̄ is the mean of the values.', array_sum(array_map(static fn(int $v): float => $v - $mean, $x))],
                    'weighted' => ['evaluate Σ xᵢfᵢ.', array_sum(array_map(static fn(int $v, int $w): int => $v * $w, $x, $f === [] ? $x : $f))],
                    'shifted' => ["evaluate Σ (xᵢ − $c).", array_sum(array_map(static fn(int $v): int => $v - $c, $x))],
                    'scaled' => ["evaluate Σ ({$c}xᵢ + 1).", array_sum(array_map(static fn(int $v): int => $c * $v + 1, $x))],
                };
                $this->assertSame($g['data'] === 'weighted' ? $n : 0, count($f));
                $this->assertStringContainsString($expression, $text);
                $this->typedIs($p, (float)$answer, 1e-9);
            } elseif (isset($g['series'])) {
                // The sum printed is the first few and the last of these terms.
                $series = array_map('floatval', $g['series']);
                [$head, $tail] = explode(' + ... ', $lines[1]);
                preg_match_all('/([+−]?)\s*(\d+(?:\/\d+)?)/u', $head, $m, PREG_SET_ORDER);
                $printed = array_map(fn(array $t): float => ($t[1] === '−' ? -1 : 1) * (float)$this->ev($t[2]), $m);
                $this->assertGreaterThanOrEqual(3, count($printed));
                $this->assertEqualsWithDelta(array_slice($series, 0, count($printed)), $printed, 1e-6, $text);
                $this->assertSame(1, preg_match('/^([+−]) (\d+(?:\/\d+)?)$/u', $tail, $last), $text);
                $this->assertEqualsWithDelta($series[count($series) - 1], ($last[1] === '−' ? -1 : 1) * (float)$this->ev($last[2]), 1e-6, $text);
                $this->assertGreaterThan(count($printed) + 1, count($series));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->nonZero($this->termsOf($c)) === $this->nonZero($series));
            } elseif (isset($g['same'])) {
                $this->assertStringContainsString('Which sum is equal to ' . $g['same'] . '?', $text);
                $value = array_sum($this->termsOf($g['same']));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs(array_sum($this->termsOf($c)) - $value) < 1e-6);
            } else {
                [$a, $b, $n] = $g['split'];
                $this->assertStringStartsWith("Σ aₖ = $a and Σ bₖ = $b, where every sum is for k = 1 to $n. What is Σ (", $text);
                $this->assertSame(1, preg_match('/What is Σ \((.+)\)\?$/u', $text, $m), $text);
                $inside = str_replace(['aₖ', 'bₖ'], ['x', 'y'], $m[1]);
                // Two sequences with those sums: everything in the first two terms.
                $total = 0.0;
                for ($k = 1; $k <= $n; $k++) {
                    $total += (float)$this->ev($inside, ['x' => $k === 1 ? $a - 2.5 : ($k === 2 ? 2.5 : 0.0), 'y' => $k === 1 ? 0.75 : ($k === 2 ? $b - 0.75 : 0.0)]);
                }
                $this->typedIs($p, $total, 1e-9);
            }
        });
        $this->assertGreaterThanOrEqual(20, count($kinds), implode(', ', $kinds));
    }

    public function testMeanMedianAndMode(): void
    {
        $kinds = $this->each('central_tendency', function (array $p, array $lines): void {
            $g = $p['given'];
            $text = $p['prompt'];
            if (isset($g['list'])) {
                $this->assertStringContainsString(['mean' => 'What is the mean?', 'median' => 'What is the median?', 'mode' => 'What is the mode?', 'drop mean' => 'does the mean decrease?', 'drop median' => 'does the median decrease?'][$g['list']], $text);
                $this->checkStatistic($p, $this->dataOf($lines), $g['list']);
            } elseif (isset($g['table'])) {
                $this->assertStringContainsString('(value: frequency)', $text);
                $this->assertStringEndsWith("What is the {$g['table']} of the data?", $text);
                $this->checkStatistic($p, $this->tableOf($lines), $g['table']);
            } elseif (isset($g['missing'])) {
                [$n, $mean] = $g['missing'];
                $this->assertSame(1, preg_match('/^The mean of (\w+) numbers is (\d+)\. (\w+) of them are ([\d, ]+)\. What is the other number\?$/', $text, $m), $text);
                $known = $this->numbers($m[4]);
                $this->assertSame([$this->word($n), $mean, ucfirst($this->word($n - 1)), $n - 1], [$m[1], (int)$m[2], $m[3], count($known)]);
                $this->assertEqualsWithDelta((float)$mean, $this->mean([...$known, $p['expect']['value']]), 1e-12);
                $this->typedIs($p, $p['expect']['value']);
            } elseif (isset($g['changed'])) {
                [$mean, $median, $mode] = $g['changed'];
                $this->assertStringStartsWith("A data set has mean $mean, median $median and mode $mode. ", $text);
                $c = preg_match('/multiplied by (\d+)/', $text, $m) === 1 ? (int)$m[1] : 1;
                $d = preg_match('/(\d+) is added/', $text, $m) === 1 ? (int)$m[1] : (preg_match('/(\d+) is subtracted from every value/', $text, $m) === 1 ? -(int)$m[1] : 0);
                $this->assertSame($g['by'], [$c, $d]);
                $this->assertStringEndsWith("What is the new {$g['ask']}?", $text);
                // A data set that has those three: two at the mode, the median, and two above it.
                $data = [$mode, $mode, $median, $median + 1, 5 * $mean - 2 * $mode - 2 * $median - 1];
                $this->assertGreaterThan($median + 1, $data[4]);
                $this->assertSame([(float)$mean, (float)$median, [(float)$mode]], [$this->mean($data), $this->median($data), $this->modes($data)]);
                $new = array_map(static fn(int $x): int => $c * $x + $d, $data);
                $this->typedIs($p, ['mean' => $this->mean($new), 'median' => $this->median($new), 'mode' => $this->modes($new)[0]][$g['ask']]);
            } elseif (isset($g['added'])) {
                [$n, $mean, $other, $which] = $g['added'];
                $this->assertStringStartsWith("The mean of $n numbers is $mean. ", $text);
                $data = array_fill(0, $n, $mean);
                $data[0] += 3;
                $data[1] -= 3;
                if ($which === 'value') {
                    $this->assertStringContainsString('the mean of the ' . ($n + 1) . " numbers is $other. What is the number that was included?", $text);
                    $this->assertEqualsWithDelta((float)$other, $this->mean([...$data, $p['expect']['value']]), 1e-12);
                    $this->typedIs($p, $p['expect']['value']);
                } else {
                    $this->assertStringContainsString("The number $other is included as well. What is the mean of the " . ($n + 1) . ' numbers?', $text);
                    $this->typedIs($p, $this->mean([...$data, $other]));
                }
            } elseif (isset($g['groups'])) {
                [[$n1, $m1], [$n2, $m2]] = $g['groups'];
                $this->assertSame("A class of $n1 students has a mean score of $m1 on a test, and another class of $n2 students has a mean score of $m2. What is the mean score of all " . ($n1 + $n2) . ' students?', $text);
                $this->typedIs($p, $this->mean([...array_fill(0, $n1, $m1), ...array_fill(0, $n2, $m2)]));
            } else {
                // Class intervals: every value at the midpoint of its interval.
                $data = [];
                $classes = [];
                foreach ($lines as $line) {
                    if (preg_match('/^(\d+)–(\d+): (\d+)$/u', $line, $m) === 1) {
                        $classes["$m[1]–$m[2]"] = (int)$m[3];
                        $data = [...$data, ...array_fill(0, (int)$m[3], ((int)$m[1] + (int)$m[2]) / 2)];
                    }
                }
                $this->assertCount(5, $classes);
                $classOf = static function (float $value) use ($classes): string {
                    foreach (array_keys($classes) as $name) {
                        [$lo, $hi] = array_map('intval', explode('–', $name));
                        if ($value >= $lo && $value <= $hi) {
                            return $name;
                        }
                    }
                    return '';
                };
                if ($g['grouped'] === 'mean') {
                    $this->assertStringContainsString('Use the midpoint of each interval', $text);
                    $this->typedIs($p, $this->mean($data));
                } elseif ($g['grouped'] === 'modal class') {
                    $this->assertStringContainsString('modal class', $text);
                    $this->assertCount(1, array_keys($classes, max($classes), true));
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $classes[$c] === max($classes));
                } else {
                    $this->assertStringContainsString('Which interval contains the median?', $text);
                    sort($data);
                    $n = count($data);
                    $middle = array_unique(array_map($classOf, $n % 2 === 1 ? [$data[($n - 1) / 2]] : [$data[$n / 2 - 1], $data[$n / 2]]));
                    $this->assertCount(1, $middle, $text);
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $middle[0]);
                }
            }
        });
        $this->assertGreaterThanOrEqual(22, count($kinds), implode(', ', $kinds));
    }

    public function testDispersion(): void
    {
        $kinds = $this->each('dispersion', function (array $p, array $lines): void {
            $g = $p['given'];
            $text = $p['prompt'];
            if (isset($g['list'])) {
                $this->assertStringContainsString(['range' => 'What is the range?', 'mad' => 'What is the mean absolute deviation', 'variance' => 'What is the variance?', 'sd' => 'What is the standard deviation?'][$g['list']], $text);
                $this->checkStatistic($p, $this->dataOf($lines), $g['list']);
            } elseif (isset($g['table'])) {
                $this->assertStringContainsString('(value: frequency)', $text);
                $this->assertStringContainsString('What is the ' . ['sd' => 'standard deviation', 'variance' => 'variance'][$g['table']] . ' of the data?', $text);
                $this->checkStatistic($p, $this->tableOf($lines), $g['table']);
            } elseif (isset($g['changed'])) {
                $this->assertSame(1, preg_match('/^A data set has (standard deviation|variance) (\d+)\. /', $text, $m), $text);
                $sd = $m[1] === 'variance' ? sqrt((float)$m[2]) : (float)$m[2];
                $this->assertEqualsWithDelta((float)$g['changed'], $sd, 1e-12);
                $c = preg_match('/multiplied by (−?\d+)/u', $text, $m) === 1 ? (int)str_replace('−', '-', $m[1]) : 1;
                $d = preg_match('/(\d+) is added/', $text, $m) === 1 ? (int)$m[1] : 0;
                $this->assertSame($g['by'], [$c, $d]);
                $this->assertStringEndsWith("What is the new {$g['ask']}?", $text);
                // A data set with that standard deviation, changed value by value.
                $data = [20 - $sd, 20 + $sd, 20 - $sd, 20 + $sd];
                $this->assertEqualsWithDelta($sd * $sd, $this->variance($data), 1e-9);
                $new = $this->variance(array_map(static fn(float $x): float => $c * $x + $d, $data));
                $this->typedIs($p, $g['ask'] === 'variance' ? $new : sqrt($new), 1e-7);
            } elseif (isset($g['compare'])) {
                $this->assertSame("Which of these data sets has the {$g['compare']} standard deviation?", $text);
                $spread = array_map(fn(string $c): float => $this->variance($this->numbers($c)), $p['choices']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($spread, $g): bool {
                    $mine = $this->variance($this->numbers($c));
                    $others = array_filter($spread, static fn(float $v): bool => abs($v - $mine) > 1e-9);
                    return count($others) === 4 && ($g['compare'] === 'largest' ? $mine > max($others) : $mine < min($others));
                });
            } elseif (isset($g['sums'])) {
                $data = $g['sums'];
                $this->assertStringStartsWith('A data set has n = ' . count($data) . ' values, with Σ xᵢ = ' . array_sum($data) . ' and Σ xᵢ² = ' . array_sum(array_map(static fn(int $x): int => $x * $x, $data)) . '. What is its variance?', $text);
                $this->assertStringContainsString('divide by n', $text);
                $this->typedIs($p, $this->variance($data));
            } else {
                [$mean, $sd] = $g['squares'];
                $this->assertStringStartsWith("A data set has mean $mean and standard deviation $sd (population: divide by n). What is the mean of the squares", $text);
                $data = [$mean - $sd, $mean + $sd];
                $this->assertEqualsWithDelta((float)$sd, sqrt($this->variance($data)), 1e-12);
                $this->typedIs($p, $this->mean(array_map(static fn(int $x): int => $x * $x, $data)));
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }

    /** The part of a standard normal distribution below z, by adding up the area under the curve (Simpson's rule). */
    private function below(float $z): float
    {
        $steps = 4000;
        [$from, $width] = [-12.0, ($z + 12.0) / $steps];
        $density = static fn(float $t): float => exp(-$t * $t / 2) / sqrt(2 * M_PI);
        $sum = $density($from) + $density($z);
        for ($i = 1; $i < $steps; $i++) {
            $sum += ($i % 2 === 1 ? 4 : 2) * $density($from + $i * $width);
        }
        return $sum * $width / 3;
    }

    public function testTheNormalCurve(): void
    {
        $this->assertEqualsWithDelta(0.8413447, $this->below(1.0), 1e-6);
        $kinds = $this->each('normal', function (array $p, array $lines): void {
            $g = $p['given'];
            $text = $p['prompt'];
            // The rule is stated, and everything is worked out from the numbers it states.
            $this->assertSame(1, preg_match('/^In a normal distribution about ([\d.]+)% of the values lie within 1 standard deviation of the mean, ([\d.]+)% within 2 and ([\d.]+)% within 3\.$/', $lines[0], $m), $text);
            $within = [0 => 0.0, 1 => (float)$m[1], 2 => (float)$m[2], 3 => (float)$m[3]];
            $percentBelow = static fn(int $k): float => 50 + ($k <=> 0) * $within[abs($k)] / 2;
            if (isset($g['normal'])) {
                [$mean, $sd] = $g['normal'];
                $this->assertStringEndsWith("are normally distributed with mean $mean and standard deviation $sd.", $lines[1]);
                $steps = function (string $value) use ($mean, $sd): int {
                    $k = ((int)$value - $mean) / $sd;
                    $this->assertContains($k, [-3, -2, -1, 0, 1, 2, 3], "a whole number of standard deviations from the mean: $value");
                    return (int)$k;
                };
                if (array_key_exists('from', $g)) {
                    if (preg_match('/are between (\d+) and (\d+)\?/', $lines[2], $m) === 1) {
                        [$from, $to] = [$steps($m[1]), $steps($m[2])];
                        $this->assertLessThan($to, $from);
                        $percent = $percentBelow($to) - $percentBelow($from);
                    } elseif (preg_match('/are above (\d+)\?/', $lines[2], $m) === 1) {
                        [$from, $to] = [$steps($m[1]), null];
                        $percent = 100 - $percentBelow($from);
                    } else {
                        $this->assertSame(1, preg_match('/are below (\d+)\?/', $lines[2], $m), $text);
                        [$from, $to] = [null, $steps($m[1])];
                        $percent = $percentBelow($to);
                    }
                    $this->assertSame([$g['from'], $g['to']], [$from, $to]);
                    if (isset($g['of'])) {
                        $this->assertStringStartsWith("Of {$g['of']} ", $lines[2]);
                        $this->typedIs($p, $g['of'] * $percent / 100, 1e-6);
                    } else {
                        $this->assertStringStartsWith('About what percent of the ', $lines[2]);
                        $this->typedIs($p, $percent, 1e-6);
                    }
                } elseif (isset($g['steps'])) {
                    $this->assertSame(1, preg_match('/is ([\d.]+) standard deviations? (above|below) the mean\?$/', $lines[2], $m), $text);
                    $this->assertEqualsWithDelta($g['steps'], ($m[2] === 'above' ? 1 : -1) * (float)$m[1], 1e-12);
                    $this->assertEqualsWithDelta($g['steps'], ($p['expect']['value'] - $mean) / $sd, 1e-12);
                    $this->typedIs($p, $p['expect']['value']);
                } else {
                    $this->assertSame(1, preg_match('/^What is the z-score of a \w+ of (\d+)\? \(The z-score is the number of standard deviations that a value is above the mean; it is negative for a value below the mean\.\)$/', $lines[2], $m), $text);
                    $this->assertSame($g['z'], (int)$m[1]);
                    $this->typedIs($p, ((int)$m[1] - $mean) / $sd);
                }
            } elseif (isset($g['facts'])) {
                // Every whole mean and standard deviation that fit the facts printed: there is one.
                preg_match_all('/bout ([\d.]+)% of the values are (above|below) (\d+)/', $lines[1], $facts, PREG_SET_ORDER);
                $this->assertCount(count($g['facts']), $facts, $text);
                $known = preg_match('/with (mean|standard deviation) (\d+)\./', $lines[1], $m) === 1 ? [$m[1], (int)$m[2]] : null;
                $this->assertSame(isset($g['known']), $known !== null);
                $this->assertSame($g['ask'] === 'sd' ? 'What is the standard deviation?' : 'What is the mean?', $lines[2]);
                $found = [];
                for ($sd = 1; $sd <= 150; $sd++) {
                    foreach ([-3, -2, -1, 1, 2, 3] as $k) {
                        $mean = (int)$facts[0][3] - $k * $sd;
                        $fits = $known === null || $known[1] === ($known[0] === 'mean' ? $mean : $sd);
                        foreach ($facts as [, $percent, $side, $value]) {
                            $steps = ((int)$value - $mean) / $sd;
                            $fits = $fits && in_array($steps, [-3, -2, -1, 1, 2, 3], true)
                                && abs(($side === 'below' ? $percentBelow($steps) : 100 - $percentBelow($steps)) - (float)$percent) < 1e-9;
                        }
                        if ($fits) {
                            $found["$mean $sd"] = $g['ask'] === 'sd' ? $sd : $mean;
                        }
                    }
                }
                $this->assertCount(1, $found, $text);
                $this->typedIs($p, (float)array_values($found)[0]);
            } elseif (isset($g['middle'])) {
                $this->assertSame(1, preg_match('/^A set of values is normally distributed\. The middle ([\d.]+)% of the values \(the same on both sides of the mean\) lie between (\d+) and (\d+)\.$/', $lines[1], $m), $text);
                $k = array_search((float)$m[1], $within, true);
                $this->assertContains($k, [1, 2, 3]);
                $this->typedIs($p, $g['ask'] === 'sd' ? ((int)$m[3] - (int)$m[2]) / (2 * $k) : ((int)$m[2] + (int)$m[3]) / 2);
                $this->assertSame($g['ask'] === 'sd' ? 'What is the standard deviation?' : 'What is the mean?', $lines[2]);
            } else {
                // Symmetry: the standard deviation that puts that percent below the lower value, and then the area asked for.
                [$mean, $d, $percent, $ask] = $g['symmetry'];
                $this->assertSame("A set of values is normally distributed with mean $mean, and $percent% of the values are less than " . ($mean - $d) . '.', $lines[1]);
                $this->assertStringStartsWith('What percent of the values are ' . ['above' => 'greater than ' . ($mean + $d), 'between' => 'between ' . ($mean - $d) . ' and ' . ($mean + $d), 'below the upper' => 'less than ' . ($mean + $d)][$ask] . '?', $lines[2]);
                [$lo, $hi] = [-8.0, 0.0];
                for ($i = 0; $i < 45; $i++) {
                    $z = ($lo + $hi) / 2;
                    [$lo, $hi] = $this->below($z) < $percent / 100 ? [$z, $hi] : [$lo, $z];
                }
                $sd = -$d / $lo;
                $this->assertGreaterThan(0.0, $sd);
                [$low, $high] = [$this->below(-$d / $sd), $this->below($d / $sd)];
                $this->typedIs($p, 100 * ['above' => 1 - $high, 'between' => $high - $low, 'below the upper' => $high][$ask], 1e-5);
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }
}
