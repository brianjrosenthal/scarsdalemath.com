<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * The third grade curriculum of the Puzzle Game (ThirdGradePuzzles and its
 * pictures): every puzzle is worked out again from what a child is shown
 * (the words, and the picture read back out of its SVG, often from where
 * things are drawn), and the set is played by its own rules.
 */
final class ThirdGradePuzzlesTest extends TestCase
{
    private const TRIES = 150;

    private UserContext $eve;
    private UserContext $dean;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        pdo()->prepare('UPDATE users SET grade = 3 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261216);
        ThirdGradePuzzles::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        ThirdGradePuzzles::useRandom(null);
    }

    /** The things drawn in a picture that are marked $mark="$name" (data-g1, or data-g6 for the charts), each as its attributes. */
    private function drawn(string $svg, string $name, string $mark = 'data-g1'): array
    {
        $doc = new DOMDocument();
        $this->assertTrue($doc->loadXML($svg), 'the picture is well-formed');
        $found = [];
        foreach ((new DOMXPath($doc))->query('//*[@' . $mark . '="' . $name . '"]') as $node) {
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                $attributes[str_replace('data-', '', $attribute->name)] = $attribute->value;
            }
            $found[] = $attributes;
        }
        return $found;
    }

    private function shownAnswer(array $puzzle): string
    {
        return isset($puzzle['choices']) ? $puzzle['choices'][ord($puzzle['answer']) - 65] : $puzzle['answer'];
    }

    /** @return int[] */
    private function numbers(string $text): array
    {
        preg_match_all('/\d+/', $text, $m);
        return array_map('intval', $m[0]);
    }

    private function fraction(int $top, int $bottom): string
    {
        return LightningSkills::normalizeNumber($top . '/' . $bottom);
    }

    /** The one whole number from 0 to 2000 that $fits. */
    private function theOne(callable $fits): int
    {
        $found = array_values(array_filter(range(0, 2000), $fits));
        $this->assertCount(1, $found);
        return $found[0];
    }

    /** "3:05" as minutes past twelve. */
    private function minutes(string $time): int
    {
        [$h, $m] = explode(':', $time);
        return ((int)$h % 12) * 60 + (int)$m;
    }

    /** How many unit lengths of edge a shape made of grid squares has on its outside. @param array<string,bool> $cells "col,row" => true */
    private function outline(array $cells): int
    {
        $edges = 0;
        foreach (array_keys($cells) as $cell) {
            [$c, $r] = array_map('intval', explode(',', $cell));
            foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dc, $dr]) {
                $edges += (int)!isset($cells[($c + $dc) . ',' . ($r + $dr)]);
            }
        }
        return $edges;
    }

    /** The answer to a puzzle, from its words and its picture alone. */
    private function workedOut(string $skill, array $p): string
    {
        $svg = $p['figure'] ?? '';
        $q = $p['prompt'];
        $n = $this->numbers($q);
        $cells = [];
        if ($svg !== '' && in_array($skill, ['p3_arrays', 'p3_perimeter', 'p3_area'], true)) {
            foreach ($this->drawn($svg, 'unit-square') as $square) {
                $cells[$square['col'] . ',' . $square['row']] = true;
            }
        }
        switch ($skill) {
            case 'p3_arrays':
                if (str_contains($q, 'equal rows')) {
                    return (string)$this->theOne(static fn(int $x): bool => $x * $n[1] === $n[0]);
                }
                return (string)(str_contains($q, 'twice as wide') ? count($cells) + count($cells) : count($cells));
            case 'p3_leftovers':
                $things = $svg !== '' ? count($this->drawn($svg, 'dot')) : $n[0];
                $size = $svg !== '' ? $n[0] : $n[1];
                for ($groups = 0; $things >= $size; $things -= $size) {
                    $groups++;
                }
                $this->assertGreaterThan(0, $things, 'something is left over');
                return (string)(str_contains($q, 'full groups') ? $groups : $things);
            case 'p3_fraction_name':
                $parts = $this->drawn($svg, 'part');
                $shaded = count(array_filter($parts, static fn(array $part): bool => $part['shaded'] === '1'));
                return $this->fraction(str_contains($q, 'NOT') ? count($parts) - $shaded : $shaded, count($parts));
            case 'p3_fraction_line':
                // Where the dot is among the marks, by where they are drawn.
                $ticks = array_map('floatval', array_column($this->drawn($svg, 'tick'), 'x1'));
                sort($ticks);
                $at = array_search((float)$this->drawn($svg, 'dot')[0]['cx'], $ticks, false);
                $this->assertNotFalse($at, 'the dot is on a mark');
                $parts = count($ticks) - 1;
                $this->assertEqualsWithDelta(($ticks[$parts] - $ticks[0]) / $parts, $ticks[1] - $ticks[0], 0.11, 'the marks are evenly spaced');
                if (str_contains($q, 'how many equal parts')) {
                    return (string)$parts;
                }
                return $this->fraction(str_contains($q, 'from 1') ? $parts - $at : $at, $parts);
            case 'p3_fraction_equal':
                if ($svg !== '') {
                    $bars = [[], []];
                    foreach ($this->drawn($svg, 'bar-part') as $part) {
                        $bars[(int)$part['bar']][] = $part['shaded'];
                    }
                    $this->assertNotContains('1', $bars[1], 'the bottom bar is not colored in');
                    // Which count of bottom parts is the same share as the top's?
                    return (string)$this->theOne(static fn(int $x): bool => $x * count($bars[0]) === array_sum($bars[0]) * count($bars[1]));
                }
                $this->assertSame(1, preg_match('/^(\d+)\/(\d+) = (\d+|\?)\/(\d+|\?)\n/', $q, $m), $q);
                return (string)$this->theOne(static fn(int $x): bool => $x > 0 && (int)$m[1] * ($m[4] === '?' ? $x : (int)$m[4]) === (int)$m[2] * ($m[3] === '?' ? $x : (int)$m[3]));
            case 'p3_fraction_compare':
                $value = static function (string $f): float {
                    [$top, $bottom] = explode('/', $f);
                    return (int)$top / (int)$bottom;
                };
                $values = array_map($value, $p['choices']);
                $this->assertCount(3, array_unique($values));
                if (str_contains($q, 'more than one half')) {
                    $over = array_keys(array_filter($values, static fn(float $v): bool => $v > 0.5));
                    $this->assertCount(1, $over);
                    return $p['choices'][$over[0]];
                }
                return $p['choices'][array_search(str_contains($q, 'biggest') ? max($values) : min($values), $values, true)];
            case 'p3_perimeter':
                if ($svg !== '') {
                    return (string)$this->outline($cells);
                }
                if (str_contains($q, 'square has sides')) {
                    return (string)($n[0] + $n[0] + $n[0] + $n[0]);
                }
                if (str_contains($q, 'How many centimeters wide')) {
                    return (string)$this->theOne(static fn(int $x): bool => $x + $n[1] + $x + $n[1] === $n[0]);
                }
                return (string)($n[0] + $n[1] + $n[0] + $n[1]);
            case 'p3_area':
                if ($svg !== '') {
                    return (string)count($cells);
                }
                if (str_contains($q, 'other side')) {
                    return (string)$this->theOne(static fn(int $x): bool => $x * $n[1] === $n[0]);
                }
                return (string)(str_contains($q, 'two rooms') ? $n[0] * $n[1] + $n[2] * $n[3] : $n[0] * $n[1]);
            case 'p3_time':
                if ($svg !== '') {
                    $minute = (int)round((float)$this->drawn($svg, 'minute-hand')[0]['turn'] / 6);
                    $hourTurn = (float)$this->drawn($svg, 'hour-hand')[0]['turn'];
                    $this->assertEqualsWithDelta($minute / 2, fmod($hourTurn, 30), 0.06, 'the short hand has moved on as far as the minutes say');
                    $hour = (int)floor($hourTurn / 30) ?: 12;
                    if (str_contains($q, 'until')) {
                        $this->assertSame($hour % 12 + 1, $n[0]);
                        return (string)(60 - $minute);
                    }
                    return $hour . ':' . str_pad((string)$minute, 2, '0', STR_PAD_LEFT);
                }
                preg_match_all('/\d+:\d\d/', $q, $times);
                if (str_contains($q, 'How many minutes long')) {
                    return (string)((($this->minutes($times[0][1]) - $this->minutes($times[0][0])) % 720 + 720) % 720);
                }
                // The choice that is that many minutes after the start.
                $later = array_values(array_filter($p['choices'], fn(string $c): bool => (($this->minutes($c) - $this->minutes($times[0][0])) % 720 + 720) % 720 === end($n)));
                $this->assertCount(1, $later, $q);
                return $later[0];
            case 'p3_scale':
                // The mark the water line is drawn at, read off by its height.
                $water = (float)$this->drawn($svg, 'water')[0]['y1'];
                $at = array_values(array_filter($this->drawn($svg, 'jug-mark'), static fn(array $mark): bool => abs((float)$mark['y1'] - $water) < 0.06));
                $this->assertCount(1, $at, 'the water is at a mark');
                $level = (int)$at[0]['n'];
                if (str_contains($q, 'fill the jug')) {
                    return (string)($n[0] - $level);
                }
                return (string)(str_contains($q, 'pour out') ? $level - $n[0] : $level);
            case 'p3_money':
                if ($svg !== '') {
                    return (string)array_sum(array_map('intval', array_column($this->drawn($svg, 'coin'), 'n')));
                }
                if (preg_match('/a \$(\d+) bill for something that costs \$(\d+)\.(\d\d)/', $q, $m) === 1) {
                    return (string)$this->theOne(static fn(int $x): bool => (int)$m[2] * 100 + (int)$m[3] + $x === (int)$m[1] * 100);
                }
                if (preg_match('/How many (quarters|dimes|nickels) make \$(\d+)\?/', $q, $m) === 1) {
                    $worth = ['quarters' => 25, 'dimes' => 10, 'nickels' => 5][$m[1]];
                    return (string)$this->theOne(static fn(int $x): bool => $x * $worth === 100 * (int)$m[2]);
                }
                return (string)($n[2] * 100 - $n[0] - $n[1]);
            case 'p3_bar_graph':
                $bars = array_map('intval', array_column($this->drawn($svg, 'bar', 'data-g6'), 'n', 'label'));
                $this->assertCount(4, array_unique($bars));
                if (str_contains($q, 'Which bar')) {
                    return (string)array_search(str_contains($q, 'tallest') ? max($bars) : min($bars), $bars, true);
                }
                if (preg_match('/the bar for (\w+) than the bar for (\w+)\?/', $q, $m) === 1) {
                    return (string)($bars[$m[1]] - $bars[$m[2]]);
                }
                return preg_match('/the bars for (\w+) and (\w+) add up to/', $q, $m) === 1 ? (string)($bars[$m[1]] + $bars[$m[2]]) : (string)array_sum($bars);
            case 'p3_pictograph':
                $each = (int)$this->drawn($svg, 'key', 'data-g6')[0]['n'];
                $rows = array_count_values(array_column($this->drawn($svg, 'symbol', 'data-g6'), 'label'));
                $this->assertCount(3, $rows);
                if (preg_match('/the row for (.+) show\?/', $q, $m) === 1) {
                    return (string)($each * $rows[$m[1]]);
                }
                return (string)($each * (str_contains($q, 'altogether') ? array_sum($rows) : max($rows) - min($rows)));
            case 'p3_tally':
                $rows = array_count_values(array_column($this->drawn($svg, 'tally'), 'label'));
                $this->assertCount(3, $rows);
                if (preg_match('/tally marks are there for (\w+)\?/', $q, $m) === 1) {
                    return (string)$rows[$m[1]];
                }
                return (string)(str_contains($q, 'in all') ? array_sum($rows) : max($rows) - min($rows));
            case 'p3_rounding':
                // The nearer of two numbers, and the upper one when they are as near.
                $nearest = static function (int $v, int $to): int {
                    $below = $v - $v % $to;
                    return $v - $below < $below + $to - $v ? $below : $below + $to;
                };
                if ($svg !== '') {
                    $marks = $this->drawn($svg, 'line-mark');
                    $dot = (float)$this->drawn($svg, 'dot')[0]['cx'];
                    $at = array_values(array_filter($marks, static fn(array $mark): bool => abs((float)$mark['x1'] - $dot) < 0.06));
                    $this->assertCount(1, $at);
                    $ends = [(int)$marks[0]['n'], (int)end($marks)['n']];
                    $this->assertNotSame((int)$at[0]['n'] - $ends[0], $ends[1] - (int)$at[0]['n'], 'the dot is not half way');
                    return (string)((int)$at[0]['n'] - $ends[0] < $ends[1] - (int)$at[0]['n'] ? $ends[0] : $ends[1]);
                }
                if (str_contains($q, 'biggest whole number') || str_contains($q, 'smallest whole number')) {
                    $round = array_values(array_filter(range(0, 1100), static fn(int $v): bool => $nearest($v, 10) === $n[0]));
                    return (string)(str_contains($q, 'biggest') ? max($round) : min($round));
                }
                return str_contains($q, 'then add') ? (string)($nearest($n[0], 10) + $nearest($n[1], 10)) : (string)$nearest($n[0], 100);
            case 'p3_patterns':
                $shown = array_column($this->drawn($svg, 'cell'), 'n');
                $hidden = array_search('?', $shown, true);
                // Try each kind of pattern on the numbers that can be seen; the one that fits them all gives the missing one.
                $fits = [];
                $first = (int)$shown[0];
                $second = (int)$shown[1];
                $candidates = [];
                for ($a = 1; $a <= 12; $a++) {
                    for ($b = 1; $b <= 12; $b++) {
                        $terms = [$first];
                        for ($i = 0; $i < count($shown) - 1; $i++) {
                            $terms[] = end($terms) + ($i % 2 === 0 ? $a : $b);
                        }
                        $candidates[] = $terms;         // two jumps turn about (and one jump over and over, when a = b)
                    }
                    $terms = [$first];
                    for ($i = 0; $i < count($shown) - 1; $i++) {
                        $terms[] = end($terms) + $a + $i;
                    }
                    $candidates[] = $terms;             // jumps that grow by one
                }
                $candidates[] = array_map(static fn(int $i): int => $first * 2 ** $i, range(0, count($shown) - 1));     // doubling
                foreach ($candidates as $terms) {
                    $ok = true;
                    foreach ($shown as $i => $cell) {
                        $ok = $ok && ($cell === '?' || (int)$cell === $terms[$i]);
                    }
                    if ($ok) {
                        $fits[$terms[$hidden]] = true;
                    }
                }
                $this->assertCount(1, $fits, 'one pattern, one answer: ' . implode(', ', $shown));
                $this->assertNotSame($first, $second);
                return (string)array_key_first($fits);
            case 'p3_odd_even':
                if (preg_match('/^Is (\d+) ([+×]) (\d+) odd or even\?$/u', $q, $m) === 1) {
                    $value = $m[2] === '+' ? (int)$m[1] + (int)$m[3] : (int)$m[1] * (int)$m[3];
                    return $value % 2 === 1 ? 'Odd' : 'Even';
                }
                // A rule: try it on a good many numbers, and it must come out one way every time.
                $this->assertSame(1, preg_match('/^An (odd|even) number (plus|times) an (odd|even) number is always what\?$/', $q, $m), $q);
                $seen = [];
                foreach (range($m[1] === 'odd' ? 1 : 2, 19, 2) as $a) {
                    foreach (range($m[3] === 'odd' ? 1 : 2, 19, 2) as $b) {
                        $seen[($m[2] === 'plus' ? $a + $b : $a * $b) % 2 === 1 ? 'Odd' : 'Even'] = true;
                    }
                }
                $this->assertCount(1, $seen);
                return (string)array_key_first($seen);
            case 'p3_mystery':
                $this->assertSame(1, preg_match('/between (\d+) and (\d+)\. I am in the (\d+) times table\. (.+?) What number am I\?$/', $q, $m), $q);
                $third = static function (int $v) use ($m): bool {
                    [$tens, $ones] = [intdiv($v, 10), $v % 10];
                    if (preg_match('/add up to (\d+)/', $m[4], $sum) === 1) {
                        return $tens + $ones === (int)$sum[1];
                    }
                    return ['I am even.' => $v % 2 === 0, 'I am odd.' => $v % 2 === 1, 'My tens digit is bigger than my ones digit.' => $tens > $ones,
                            'My ones digit is bigger than my tens digit.' => $ones > $tens, 'My two digits are the same.' => $tens === $ones][$m[4]];
                };
                $two = array_filter(range((int)$m[1] + 1, (int)$m[2] - 1), static fn(int $v): bool => $v % (int)$m[3] === 0);
                $this->assertGreaterThan(1, count($two), 'the third clue is needed: ' . $q);
                $all = array_values(array_filter($two, $third));
                $this->assertCount(1, $all, $q);
                return (string)$all[0];
            case 'p3_stories':
                if (str_contains($q, 'bags')) {
                    return (string)($n[0] * $n[1] - $n[2]);
                }
                if (str_contains($q, 'packs')) {
                    return (string)($n[0] * $n[1] + $n[2] * $n[3]);
                }
                if (str_contains($q, 'shared equally')) {
                    return (string)($this->theOne(static fn(int $x): bool => $x * $n[1] === $n[0]) + $n[2]);
                }
                return (string)($n[0] * $n[1] - $n[2]);
            case 'p3_times_as_many':
                if (str_contains($q, 'That is')) {
                    return (string)$this->theOne(static fn(int $x): bool => $x * $n[1] === $n[0]);
                }
                $more = array_sum(array_fill(0, $n[1], $n[0]));
                return (string)(str_contains($q, 'together') ? $n[0] + $more : (str_contains($q, 'How many more') ? $more - $n[0] : $more));
            case 'p3_logic':
                $orders = static function (array $items) use (&$orders): array {
                    if (count($items) <= 1) {
                        return [$items];
                    }
                    $all = [];
                    foreach ($items as $i => $first) {
                        $rest = $items;
                        unset($rest[$i]);
                        foreach ($orders(array_values($rest)) as $order) {
                            $all[] = [$first, ...$order];
                        }
                    }
                    return $all;
                };
                if (preg_match_all('/(\w+) (is taller than|is older than|finished before|is shorter than|is younger than|finished after) (\w+)\./', $q, $clues, PREG_SET_ORDER) === 3) {
                    $fit = [];
                    foreach ($orders($p['choices']) as $order) {
                        $place = array_flip($order);
                        $ok = true;
                        foreach ($clues as $clue) {
                            $ahead = in_array($clue[2], ['is taller than', 'is older than', 'finished before'], true);
                            $ok = $ok && ($ahead ? $place[$clue[1]] < $place[$clue[3]] : $place[$clue[1]] > $place[$clue[3]]);
                        }
                        if ($ok) {
                            $fit[] = $order;
                        }
                    }
                    $this->assertCount(1, $fit, $q);
                    $question = substr($q, strrpos($q, 'Who'));
                    $which = preg_match('/second (tallest|oldest)|came second/', $question) === 1 ? 1
                        : (preg_match('/second (shortest|youngest)|came third/', $question) === 1 ? 2
                        : (preg_match('/tallest|oldest|first/', $question) === 1 ? 0 : 3));
                    return $fit[0][$which];
                }
                $this->assertSame(1, preg_match('/^(\w+), (\w+) and (\w+) each have .+: (?:an? )?(\w+), (?:an? )?(\w+) and (?:an? )?(\w+)\. (.+)$/', $q, $m), $q);
                preg_match_all('/(\w+) does not have the (\w+)/', $m[7], $nots, PREG_SET_ORDER);
                $this->assertCount(3, $nots);
                $fit = [];
                foreach ($orders([$m[4], $m[5], $m[6]]) as $deal) {
                    $has = array_combine([$m[1], $m[2], $m[3]], $deal);
                    $ok = true;
                    foreach ($nots as $not) {
                        $ok = $ok && $has[$not[1]] !== $not[2];
                    }
                    if ($ok) {
                        $fit[] = $has;
                    }
                }
                $this->assertCount(1, $fit, $q);
                if (preg_match('/Who has the (\w+)(?: hat)?\?$/', $q, $ask) === 1) {
                    return (string)array_search($ask[1], $fit[0], true);
                }
                $this->assertSame(1, preg_match('/What does (\w+) have\?$/', $q, $ask), $q);
                return $fit[0][$ask[1]];
            case 'p3_ways':
                if ($svg !== '') {
                    return (string)(count($this->drawn($svg, 'top')) * count($this->drawn($svg, 'bottom')));
                }
                if (str_contains($q, 'stand in a line')) {
                    $ways = 0;
                    foreach ([0, 1, 2] as $a) {
                        foreach ([0, 1, 2] as $b) {
                            foreach ([0, 1, 2] as $c) {
                                $ways += (int)(count(array_unique([$a, $b, $c])) === 3);
                            }
                        }
                    }
                    return (string)$ways;
                }
                if (str_contains($q, 'cards with the digits')) {
                    $cards = array_slice($n, 0, 3);
                    return (string)count(array_filter(range(100, 999), static function (int $v) use ($cards): bool {
                        $digits = array_map('intval', str_split((string)$v));
                        sort($digits);
                        return $digits === $cards;
                    }));
                }
                if (str_contains($q, 'plays every other child')) {
                    $games = 0;
                    for ($a = 1; $a <= $n[0]; $a++) {
                        for ($b = $a + 1; $b <= $n[0]; $b++) {
                            $games++;
                        }
                    }
                    return (string)$games;
                }
                $ways = 0;
                for ($nickels = 0; $nickels <= 20; $nickels++) {
                    for ($dimes = 0; $dimes <= 10; $dimes++) {
                        $ways += (int)(5 * $nickels + 10 * $dimes === $n[0]);
                    }
                }
                return (string)$ways;
        }
        $this->fail("no way of working out $skill");
    }

    public function testEveryPuzzleIsRightByItsWordsAndItsPicture(): void
    {
        $this->assertCount(22, ThirdGradePuzzles::SKILLS);
        $this->assertSame(ThirdGradePuzzles::levels(), PuzzleGameSkills::levels('g3'));
        $pictures = 0;
        foreach (ThirdGradePuzzles::SKILLS as $key => $skill) {
            $this->assertSame('g3', PuzzleGameSkills::curriculumOf($key));
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraCourses::isSkill($key) || isset(PuzzleGameSkills::SKILLS[$key]) || FirstGradePuzzles::isSkill($key) || SecondGradePuzzles::isSkill($key), $key);
            $different = [];
            $kinds = [];
            $drawn = 0;
            for ($i = 0; $i < self::TRIES; $i++) {
                $p = PuzzleGameSkills::puzzle($key);
                $different[$p['prompt'] . ($p['figure'] ?? '') . implode('|', $p['choices'] ?? [])] = true;
                $kinds[$p['kind']] = true;
                $drawn += (int)isset($p['figure']);
                $this->assertArrayNotHasKey('tries', $p, 'the game\'s usual three');
                $this->assertSame($this->workedOut($key, $p), $this->shownAnswer($p), $key . ': ' . $p['prompt']);
                $this->assertTrue(PuzzleGameSkills::isRight($p, isset($p['choices']) ? $p['answer'] : $p['show']), $p['prompt']);
                $this->assertSame(isset($p['figure']), !empty($p['exact']), 'every picture is exact');
                if (isset($p['choices'])) {
                    $this->assertSame($p['choices'], array_values(array_unique($p['choices'])), 'no answer is offered twice: ' . $p['prompt']);
                    $this->assertGreaterThanOrEqual(2, count($p['choices']));
                    $this->assertLessThanOrEqual(4, count($p['choices']));
                } else {
                    $this->assertMatchesRegularExpression('/^\d{1,4}(\/\d{1,2})?$/', $p['answer'], $p['prompt']);
                    $this->assertSame(str_contains($p['answer'], '/'), str_contains($p['prompt'], 'Type a fraction'), $p['prompt']);
                }
                if (isset($p['figure'])) {
                    $this->assertDoesNotMatchRegularExpression('/NAN|INF|<script|on\w+=/', $p['figure']);
                }
                $this->assertLessThanOrEqual(240, strlen($p['prompt']), $p['prompt']);
            }
            $pictures += (int)($drawn > 0);
            $this->assertGreaterThanOrEqual(15, count($different), "$key has too few different puzzles");
            $this->assertGreaterThanOrEqual(3, count($kinds), "$key asks too few sorts of question");
        }
        $this->assertGreaterThanOrEqual(13, $pictures, 'most levels have pictures');
        // A fraction may be typed any way that is equal.
        $p = ['answer' => LightningSkills::normalizeNumber('2/4'), 'show' => '1/2'];
        $this->assertTrue(PuzzleGameSkills::isRight($p, '2/4') && PuzzleGameSkills::isRight($p, '1/2') && PuzzleGameSkills::isRight($p, '4/8'));
        $this->assertFalse(PuzzleGameSkills::isRight($p, '1/3'));
    }

    public function testAThirdGraderPlaysTheseFourToALevelWithFifteenSecondsForAMiss(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertSame(['g3'], PuzzleGameManagement::curriculaFor($user($this->eve)));
        $this->assertSame(['g4'], PuzzleGameManagement::curriculaFor($user($this->dean)));
        $this->assertSame([4, 15000, false, true], [PuzzleGameSkills::goalFor('p3_time'), PuzzleGameManagement::penaltyMsFor('p3_time'), PuzzleGameSkills::isYoung('g3'), PuzzleGameSkills::readsAloud('g3')]);
        $this->assertFalse(PuzzleGameSkills::readsAloud('g4'));

        $store = [];
        $round = PuzzleGameManagement::start($this->eve, 'p3_arrays', $store, 1000.0);
        $this->assertSame([4, 3], [$round['goal'], $round['tries']]);
        try {
            PuzzleGameManagement::start($this->dean, 'p3_arrays', $store, 1000.0);
            $this->fail('a fourth grader played a third grade level');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not part of your grade', $e->getMessage());
        }
        // Two wrong answers, then four right ones.
        $this->assertSame('wrong', PuzzleGameManagement::answer($this->eve, $round['token'], '987654', $store, 1005.0)['status']);
        $this->assertSame('wrong', PuzzleGameManagement::answer($this->eve, $round['token'], '987654', $store, 1010.0)['status']);
        for ($i = 1; $i <= 4; $i++) {
            $reply = PuzzleGameManagement::answer($this->eve, $round['token'], (string)$store['puzzle_game_round']['puzzle']['answer'], $store, 1010.0 + 10 * $i);
        }
        $this->assertSame('done', $reply['status']);
        $this->assertSame([80000, 2, true], [$reply['result']['time_ms'], $reply['result']['wrong'], $reply['result']['saved']]);
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([1, 22, 0, 0], [$counts['pzgame3_levels'], $counts['pzgame3_levels_of'], $counts['pzgame2_levels'], $counts['pzgame_levels']]);
        $this->assertArrayHasKey('pzgame3_first', TrophyManagement::wonBy($this->eve->id));

        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<b>Third grade puzzles.</b>', $map);
        $this->assertStringContainsString('22 levels', $map);
        $this->assertStringContainsString('Solve 4 puzzles against the clock. You get 3 tries at each one. Every wrong answer adds 15 seconds.', $map);
        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 2);
        $this->assertStringContainsString('class="lt pg"', $level);
        $this->assertStringContainsString('data-penalty="15" data-goal="4">', $level);
        $this->assertStringContainsString('data-pg-speak', $level);
        $this->assertStringContainsString('pencil and paper', $level);
        $html = PuzzleGameUI::resultHtml('/eve', $reply['result'], $this->eve->id);
        $this->assertStringContainsString('That includes 2 wrong answers: +30 seconds.', $html);
        $this->assertStringContainsString('Every wrong answer adds 15 seconds.', PuzzleGameUI::boardHtml('/eve', $this->eve->id));
        // The fourth grade set still counts in minutes.
        $this->assertStringContainsString('The first wrong answer at a puzzle adds 20 seconds, and each one after it 1 minute.', PuzzleGameUI::boardHtml('/dean', $this->dean->id));
        $this->assertStringContainsString('>Third grade puzzles</a>', PuzzleGameUI::gameHtml('', 0));
    }
}
