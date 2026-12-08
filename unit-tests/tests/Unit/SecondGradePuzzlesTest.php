<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * The second grade curriculum of the Puzzle Game (SecondGradePuzzles, drawn
 * by FirstGradeFigures): every puzzle is worked out again from what a child
 * is shown (the words, and the picture read back out of its SVG), and the
 * set is played by its gentle rules.
 */
final class SecondGradePuzzlesTest extends TestCase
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
        pdo()->prepare('UPDATE users SET grade = 2 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261214);
        SecondGradePuzzles::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        SecondGradePuzzles::useRandom(null);
    }

    /** The things drawn in a picture that are marked data-g1="$name", each as its attributes. */
    private function drawn(string $svg, string $name): array
    {
        $doc = new DOMDocument();
        $this->assertTrue($doc->loadXML($svg), 'the picture is well-formed');
        $found = [];
        foreach ((new DOMXPath($doc))->query('//*[@data-g1="' . $name . '"]') as $node) {
            $attributes = ['tag' => $node->nodeName, 'points' => $node->getAttribute('points')];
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

    /** Every whole number in a piece of text. @return int[] */
    private function numbers(string $text): array
    {
        preg_match_all('/\d+/', $text, $m);
        return array_map('intval', $m[0]);
    }

    /** The one whole number from 0 to 1000 that $fits. */
    private function theOne(callable $fits): int
    {
        $found = array_values(array_filter(range(0, 1000), $fits));
        $this->assertCount(1, $found);
        return $found[0];
    }

    /** The answer to a puzzle, from its words and its picture alone. */
    private function workedOut(string $skill, array $p): string
    {
        $svg = $p['figure'] ?? '';
        $q = $p['prompt'];
        $n = $this->numbers($q);
        switch ($skill) {
            case 'p2_arrays':
                $rows = array_count_values(array_column($this->drawn($svg, 'array-dot'), 'row'));
                $this->assertCount(1, array_unique($rows), 'every row is as long as the next');
                if (str_contains($q, 'One more row')) {
                    return (string)(array_sum($rows) + $rows[0]);
                }
                return (string)(str_contains($q, 'top 2 rows') ? $rows[0] + $rows[1] : array_sum($rows));
            case 'p2_equal_groups':
                if (str_contains($q, 'in all')) {
                    $groups = array_count_values(array_column($this->drawn($svg, 'group-dot'), 'group'));
                    $this->assertCount(1, array_unique($groups), 'equal groups');
                    return (string)array_sum($groups);
                }
                $dots = count($this->drawn($svg, 'dot'));
                // Deal them out, $n[0] at a time.
                for ($rounds = 0; $dots > 0; $dots -= $n[0]) {
                    $rounds++;
                }
                $this->assertSame(0, $dots, 'none left over');
                return (string)$rounds;
            case 'p2_odd_even':
                if ($svg !== '') {
                    return count($this->drawn($svg, 'dot')) % 2 === 1 ? 'Odd' : 'Even';
                }
                $fit = array_values(array_filter($p['choices'], static fn(string $c): bool => in_array((int)substr($c, -1), str_contains($q, 'odd') ? [1, 3, 5, 7, 9] : [0, 2, 4, 6, 8], true)));
                $this->assertCount(1, $fit, $q);
                return $fit[0];
            case 'p2_place_value':
                return (string)(100 * count($this->drawn($svg, 'hundred')) + 10 * count($this->drawn($svg, 'ten')) + count($this->drawn($svg, 'one')));
            case 'p2_compare':
                $numbers = array_map('intval', $p['choices']);
                $this->assertCount(3, array_unique($numbers));
                sort($numbers);
                return (string)$numbers[str_contains($q, 'biggest') ? 2 : (str_contains($q, 'smallest') ? 0 : 1)];
            case 'p2_number_line':
                $at = (int)$this->drawn($svg, 'frog')[0]['n'];
                if (preg_match('/makes (\d+) jumps of ten (forward|back)/', $q, $m) === 1) {
                    for ($i = 0; $i < (int)$m[1]; $i++) {
                        $at += $m[2] === 'forward' ? 10 : -10;
                    }
                } else {
                    $at += $n[0] - $n[1];
                }
                $this->assertTrue($at >= 0 && $at <= 100, 'the frog stays on the line');
                return (string)$at;
            case 'p2_patterns':
                $cells = array_column($this->drawn($svg, 'cell'), 'n');
                $hidden = array_search('?', $cells, true);
                $step = (int)$cells[1] - (int)$cells[0];
                foreach ($cells as $i => $cell) {
                    $this->assertTrue($cell === '?' || ((int)$cell >= 0 && (int)$cell <= 1000));
                    if ($i > 0 && $cell !== '?' && $cells[$i - 1] !== '?') {
                        $this->assertSame($step, (int)$cell - (int)$cells[$i - 1]);
                    }
                }
                return (string)((int)$cells[$hidden - 1] + $step);
            case 'p2_balance':
                $left = array_column($this->drawn($svg, 'left'), 'n');
                $right = array_column($this->drawn($svg, 'right'), 'n');
                $side = static fn(array $blocks, int $x): int => array_sum(array_map(static fn(string $b): int => $b === '?' ? $x : (int)$b, $blocks));
                return (string)$this->theOne(static fn(int $x): bool => $side($left, $x) === $side($right, $x));
            case 'p2_coins':
                $cents = array_sum(array_map('intval', array_column($this->drawn($svg, 'coin'), 'n')));
                $this->assertLessThanOrEqual(100, $cents);
                return (string)(str_contains($q, 'spend') ? $cents - $n[0] : $cents);
            case 'p2_clock':
                $minute = (int)round((float)$this->drawn($svg, 'minute-hand')[0]['turn'] / 6);
                $hourTurn = (float)$this->drawn($svg, 'hour-hand')[0]['turn'];
                $this->assertEqualsWithDelta($minute / 2, fmod($hourTurn, 30), 0.01, 'the short hand has moved on as far as the minutes say');
                return ((int)floor($hourTurn / 30) ?: 12) . ':' . str_pad((string)$minute, 2, '0', STR_PAD_LEFT);
            case 'p2_ruler':
                $bars = array_column($this->drawn($svg, 'ruler-bar'), null, 'color');
                $length = static fn(array $bar): int => (int)$bar['to'] - (int)$bar['from'];
                if (count($bars) === 1) {
                    return (string)$length($bars['red']);
                }
                $longer = str_contains($q, 'red bar than the blue') ? 'red' : 'blue';
                return (string)($length($bars[$longer]) - $length($bars[$longer === 'red' ? 'blue' : 'red']));
            case 'p2_bar_graph':
                $bars = array_map('intval', array_column($this->drawn($svg, 'graph-bar'), 'n', 'label'));
                $this->assertCount(4, array_unique($bars));
                if (str_contains($q, 'Which bar')) {
                    return (string)array_search(str_contains($q, 'most') ? max($bars) : min($bars), $bars, true);
                }
                if (preg_match('/the bar for (\w+) than the bar for (\w+)\?/', $q, $m) === 1) {
                    return (string)($bars[$m[1]] - $bars[$m[2]]);
                }
                return preg_match('/the bars for (\w+) and (\w+) show together/', $q, $m) === 1 ? (string)($bars[$m[1]] + $bars[$m[2]]) : (string)array_sum($bars);
            case 'p2_fractions':
                $parts = $this->drawn($svg, 'part');
                $shaded = count(array_filter($parts, static fn(array $part): bool => $part['shaded'] === '1'));
                if (str_contains($q, 'How many equal parts')) {
                    return (string)count($parts);
                }
                if (str_contains($q, 'How much of the shape')) {
                    $this->assertSame(1, $shaded);
                    return [2 => 'one half', 3 => 'one third', 4 => 'one fourth'][count($parts)];
                }
                $this->assertSame(str_contains($q, 'thirds') ? 3 : 4, count($parts));
                return (string)$shaded;
            case 'p2_shapes':
                $corners = 0;
                $shapes = $this->drawn($svg, 'polygon');
                foreach ($shapes as $shape) {
                    $corners += $shape['tag'] === 'rect' ? 4 : count(explode(' ', trim($shape['points'])));
                }
                $this->assertCount(str_contains($q, 'three shapes') ? 3 : $n[0], $shapes);
                return (string)$corners;
            case 'p2_cubes':
                $towers = array_count_values(array_column($this->drawn($svg, 'cube'), 'tower'));
                if (str_contains($q, 'in all')) {
                    return (string)array_sum($towers);
                }
                $moved = 0;
                foreach ($towers as $height) {
                    $moved += str_contains($q, 'tallest') ? max($towers) - $height : $height - min($towers);
                }
                return (string)$moved;
            case 'p2_stories':
                if (str_contains($q, 'gave away') || str_contains($q, 'got off')) {
                    return (string)($n[0] - $n[1] + $n[2]);
                }
                if (str_contains($q, 'flew away')) {
                    return (string)($n[0] - $n[1] - $n[2]);
                }
                $this->assertStringContainsString('together', $q);
                return (string)($n[0] + ($n[0] + $n[1]));
            case 'p2_how_many_more':
                if (str_contains($q, 'fewer than')) {
                    return (string)$this->theOne(static fn(int $x): bool => $x - $n[1] === $n[0]);
                }
                return (string)$this->theOne(static fn(int $x): bool => min($n[0], $n[1]) + $x === max($n[0], $n[1]));
            case 'p2_logic':
                if (preg_match_all('/(\w+) (is taller than|is older than|finished before|is shorter than|is younger than|finished after) (\w+)\./', $q, $clues, PREG_SET_ORDER) === 2) {
                    [$a, $b, $c] = $p['choices'];
                    $fit = [];
                    foreach ([[$a, $b, $c], [$a, $c, $b], [$b, $a, $c], [$b, $c, $a], [$c, $a, $b], [$c, $b, $a]] as $order) {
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
                    return $fit[0][preg_match('/tallest|oldest|won/', $question) === 1 ? 0 : (preg_match('/middle|second/', $question) === 1 ? 1 : 2)];
                }
                // Who has what: try every way of handing the three things out.
                $this->assertSame(1, preg_match('/^(\w+), (\w+) and (\w+) each have .+: (?:an? )?(\w+), (?:an? )?(\w+) and (?:an? )?(\w+)\. (\w+) has the (\w+)(?: hat)?\. (\w+) does not have the (\w+)(?: hat)?\. (.+)$/', $q, $m), $q);
                $names = [$m[1], $m[2], $m[3]];
                $things = [$m[4], $m[5], $m[6]];
                $fit = [];
                foreach ([[0, 1, 2], [0, 2, 1], [1, 0, 2], [1, 2, 0], [2, 0, 1], [2, 1, 0]] as $deal) {
                    $has = array_combine($names, [$things[$deal[0]], $things[$deal[1]], $things[$deal[2]]]);
                    if ($has[$m[7]] === $m[8] && $has[$m[9]] !== $m[10]) {
                        $fit[] = $has;
                    }
                }
                $this->assertCount(1, $fit, $q);
                if (preg_match('/^Who has the (\w+)/', $m[11], $ask) === 1) {
                    return (string)array_search($ask[1], $fit[0], true);
                }
                $this->assertSame(1, preg_match('/^What does (\w+) have\?$/', $m[11], $ask), $q);
                return $fit[0][$ask[1]];
            case 'p2_ways':
                if ($svg !== '') {
                    $ways = [];
                    foreach ($this->drawn($svg, 'top') as $top) {
                        foreach ($this->drawn($svg, 'bottom') as $bottom) {
                            $ways[$top['color'] . ' with ' . $bottom['color']] = true;
                        }
                    }
                    $this->assertSame([$n[0], $n[1]], [count($this->drawn($svg, 'top')), count($this->drawn($svg, 'bottom'))], 'the picture shows what the words say');
                    return (string)count($ways);
                }
                if (str_contains($q, 'cards with the digits')) {
                    $made = [];
                    foreach ($n as $tens) {
                        foreach ($n as $ones) {
                            if ($tens !== $ones) {
                                $made[10 * $tens + $ones] = true;
                            }
                        }
                    }
                    $this->assertCount(count($n), array_unique($n));
                    return (string)count($made);
                }
                $ways = 0;
                for ($nickels = 0; $nickels <= 20; $nickels++) {
                    for ($pennies = 0; $pennies <= 100; $pennies++) {
                        $ways += (int)(5 * $nickels + $pennies === $n[0]);
                    }
                }
                return (string)$ways;
            case 'p2_mystery':
                $digits = static fn(int $v): array => [intdiv($v, 10), $v % 10];
                if (str_contains($q, 'between')) {
                    return (string)$this->theOne(static fn(int $v): bool => $v > $n[0] && $v < $n[1] && array_sum($digits($v)) === $n[2]);
                }
                if (str_contains($q, 'bigger than')) {
                    return (string)$this->theOne(static fn(int $v): bool => $v > $n[0] && $v < $n[1] && ($v % 2 === 0) === str_contains($q, 'even'));
                }
                if (str_contains($q, 'double my tens digit')) {
                    return (string)$this->theOne(static fn(int $v): bool => $v >= 10 && $v <= 99 && $digits($v)[0] === $n[0] && $digits($v)[1] === 2 * $digits($v)[0]);
                }
                return (string)$this->theOne(static fn(int $v): bool => $v >= 10 && $v <= 99 && $digits($v)[0] === $digits($v)[1] && array_sum($digits($v)) === $n[0]);
        }
        $this->fail("no way of working out $skill");
    }

    public function testEveryPuzzleIsRightByItsWordsAndItsPicture(): void
    {
        $this->assertCount(20, SecondGradePuzzles::SKILLS);
        $this->assertSame(SecondGradePuzzles::levels(), PuzzleGameSkills::levels('g2'));
        $pictures = 0;
        foreach (SecondGradePuzzles::SKILLS as $key => $skill) {
            $this->assertSame('g2', PuzzleGameSkills::curriculumOf($key));
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraCourses::isSkill($key) || isset(PuzzleGameSkills::SKILLS[$key]) || AmcSkills::isSkill($key) || FirstGradePuzzles::isSkill($key) || SixthGradePuzzles::isSkill($key), $key);
            $different = [];
            $kinds = [];
            $drawn = 0;
            for ($i = 0; $i < self::TRIES; $i++) {
                $p = PuzzleGameSkills::puzzle($key);
                $different[$p['prompt'] . ($p['figure'] ?? '') . implode('|', $p['choices'] ?? [])] = true;
                $kinds[$p['kind']] = true;
                $drawn += (int)isset($p['figure']);
                $this->assertSame(2, $p['tries']);
                $this->assertSame($this->workedOut($key, $p), $this->shownAnswer($p), $key . ': ' . $p['prompt']);
                $this->assertSame($this->shownAnswer($p), $p['show']);
                $this->assertTrue(PuzzleGameSkills::isRight($p, $p['answer']));
                if (isset($p['choices'])) {
                    $this->assertSame($p['choices'], array_values(array_unique($p['choices'])), 'no answer is offered twice: ' . $p['prompt']);
                    $this->assertGreaterThanOrEqual(2, count($p['choices']));
                    $this->assertLessThanOrEqual(4, count($p['choices']));
                } else {
                    $this->assertMatchesRegularExpression('/^\d{1,4}$/', $p['answer'], $p['prompt']);
                    $this->assertLessThanOrEqual(1000, (int)$p['answer']);
                }
                if (isset($p['figure'])) {
                    $this->assertStringStartsWith('<svg class="pg-figure-svg pg-figure-young"', $p['figure']);
                    $this->assertDoesNotMatchRegularExpression('/NAN|INF|<script|on\w+=/', $p['figure']);
                }
                $this->assertLessThanOrEqual(200, strlen($p['prompt']), $p['prompt']);
            }
            $pictures += (int)($drawn > 0);
            $this->assertGreaterThanOrEqual(12, count($different), "$key has too few different puzzles");
            $this->assertGreaterThanOrEqual(3, count($kinds), "$key asks too few sorts of question");
        }
        $this->assertGreaterThanOrEqual(14, $pictures, 'most levels have pictures');
    }

    public function testASecondGraderPlaysTheseByTheGentleRules(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertSame(['g2'], PuzzleGameManagement::curriculaFor($user($this->eve)));
        $this->assertSame(['g4'], PuzzleGameManagement::curriculaFor($user($this->dean)));
        $this->assertSame([3, 0, true], [PuzzleGameSkills::goalFor('p2_clock'), PuzzleGameManagement::penaltyMsFor('p2_clock'), PuzzleGameSkills::isYoung('g2')]);

        $store = [];
        $round = PuzzleGameManagement::start($this->eve, 'p2_arrays', $store, 1000.0);
        $this->assertSame([3, 2], [$round['goal'], $round['tries']]);
        $this->assertArrayHasKey('figure', $round);
        try {
            PuzzleGameManagement::start($this->dean, 'p2_arrays', $store, 1000.0);
            $this->fail('a fourth grader played a second grade level');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not part of your grade', $e->getMessage());
        }
        for ($i = 1; $i <= 3; $i++) {
            $reply = PuzzleGameManagement::answer($this->eve, $round['token'], (string)$store['puzzle_game_round']['puzzle']['answer'], $store, 1000.0 + 10 * $i);
        }
        $this->assertSame('done', $reply['status']);
        $this->assertSame([30000, true], [$reply['result']['time_ms'], $reply['result']['saved']]);
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([1, 20, 0, 0], [$counts['pzgame2_levels'], $counts['pzgame2_levels_of'], $counts['pzgame1_levels'], $counts['pzgame_levels']]);
        $this->assertArrayHasKey('pzgame2_first', TrophyManagement::wonBy($this->eve->id));

        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<b>Second grade puzzles.</b>', $map);
        $this->assertStringContainsString('20 levels', $map);
        $this->assertStringContainsString('Solve 3 puzzles against the clock. You get 2 tries at each one.', $map);
        $this->assertStringNotContainsString('pg-sets', $map);
        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 2);
        $this->assertStringContainsString('class="lt pg pg-young"', $level);
        $this->assertStringContainsString('data-pg-speak', $level);
        $this->assertStringContainsString('>Second grade puzzles</a>', PuzzleGameUI::gameHtml('', 0));

        // A round does not hand out the same puzzle twice, even where the words are the same and only the answers to choose from differ.
        $seen = [];
        $dealt = [];
        for ($i = 0; $i < 8; $i++) {
            $dealt[] = implode('|', PuzzleGameSkills::unseenPuzzle('p2_compare', $seen)['choices']);
        }
        $this->assertCount(8, array_unique($dealt));
    }
}
