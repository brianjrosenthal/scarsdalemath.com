<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * The first grade curriculum of the Puzzle Game (FirstGradePuzzles and its
 * pictures, FirstGradeFigures): every puzzle is worked out again from what a
 * child is shown, the words and the picture read back out of its SVG, and
 * the gentler rules (three to finish, two tries, no time added) are played.
 */
final class FirstGradePuzzlesTest extends TestCase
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
        pdo()->prepare('UPDATE users SET grade = 1 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261211);
        FirstGradePuzzles::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        FirstGradePuzzles::useRandom(null);
    }

    /**
     * The things drawn in a picture that are marked data-g1="$name": each as
     * its attributes (kind, color, n, x, ...).
     * @return array<int,array<string,string>>
     */
    private function drawn(string $svg, string $name): array
    {
        $doc = new DOMDocument();
        $this->assertTrue($doc->loadXML($svg), 'the picture is well-formed');
        $found = [];
        foreach ((new DOMXPath($doc))->query('//*[@data-g1="' . $name . '"]') as $node) {
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                $attributes[str_replace('data-', '', $attribute->name)] = $attribute->value;
            }
            $found[] = $attributes;
        }
        return $found;
    }

    /** What the child would answer: the number typed, or the words on the button to tap. */
    private function shownAnswer(array $puzzle): string
    {
        return isset($puzzle['choices']) ? $puzzle['choices'][ord($puzzle['answer']) - 65] : $puzzle['answer'];
    }

    /** The one whole number that makes "a + ? = c" (or the like) true, by trying them all. $sum: the hidden number => whether it fits. */
    private function theOne(callable $fits): int
    {
        $found = array_values(array_filter(range(0, 120), $fits));
        $this->assertCount(1, $found);
        return $found[0];
    }

    /** The answer to a puzzle, from its words and its picture alone. */
    private function workedOut(string $skill, array $p): string
    {
        $svg = $p['figure'] ?? '';
        $prompt = $p['prompt'];
        $numbers = static function (string $text): array {
            preg_match_all('/\d+/', $text, $m);
            return array_map('intval', $m[0]);
        };
        switch ($skill) {
            case 'p1_pattern_shapes':
                // Find the shortest unit the row repeats, and carry it on one more.
                $row = array_column($this->drawn($svg, 'pattern'), 'kind');
                for ($length = 1; $length <= count($row); $length++) {
                    $repeats = true;
                    foreach ($row as $i => $kind) {
                        $repeats = $repeats && $kind === $row[$i % $length];
                    }
                    if ($repeats) {
                        $this->assertLessThanOrEqual(intdiv(count($row), 2) + 1, $length, 'the repeat can be seen: ' . implode(' ', $row));
                        return FirstGradeFigures::SHAPES[$row[count($row) % $length]];
                    }
                }
                $this->fail('no pattern');
            case 'p1_pattern_numbers':
                $cells = array_column($this->drawn($svg, 'cell'), 'n');
                $hidden = array_search('?', $cells, true);
                $step = (int)$cells[1] - (int)$cells[0];
                foreach ($cells as $i => $cell) {
                    if ($i > 0 && $cell !== '?' && $cells[$i - 1] !== '?') {
                        $this->assertSame($step, (int)$cell - (int)$cells[$i - 1]);
                    }
                }
                return (string)((int)$cells[$hidden - 1] + $step);
            case 'p1_odd_one':
                // The one that differs from all three others in some way the others agree on.
                $shapes = $this->drawn($svg, 'numbered');
                $odd = [];
                foreach (['kind', 'color', 'size'] as $way) {
                    $counts = array_count_values(array_column($shapes, $way));
                    if (count($counts) === 2) {
                        $odd[] = array_search(array_search(1, $counts, true), array_column($shapes, $way), true) + 1;
                    } else {
                        $this->assertCount(1, $counts);
                    }
                }
                $this->assertCount(1, $odd, 'only one of them is different, and in only one way');
                return (string)$odd[0];
            case 'p1_more_fewer':
                $left = count($this->drawn($svg, 'left'));
                $right = count($this->drawn($svg, 'right'));
                $this->assertNotSame($left, $right);
                if (str_contains($prompt, 'in all')) {
                    return (string)($left + $right);
                }
                if (str_contains($prompt, 'How many more')) {
                    return (string)abs($left - $right);
                }
                return str_contains($prompt, 'more') === ($left > $right) ? 'Left' : 'Right';
            case 'p1_order':
                $options = array_map('intval', $p['choices']);
                if (str_contains($prompt, 'between')) {
                    [$low, $high] = $numbers($prompt);
                    $fit = array_values(array_filter($options, static fn(int $n): bool => $n > $low && $n < $high));
                    $this->assertCount(1, $fit);
                    return (string)$fit[0];
                }
                $this->assertCount(3, array_unique($options));
                return (string)(str_contains($prompt, 'biggest') ? max($options) : min($options));
            case 'p1_pairs':
                $dots = count($this->drawn($svg, 'dot'));
                for ($pairs = 0; $dots >= 2; $dots -= 2) {
                    $pairs++;
                }
                return (string)(str_contains($prompt, 'left over') ? $dots : $pairs);
            case 'p1_balance':
                $left = array_column($this->drawn($svg, 'left'), 'n');
                $right = array_column($this->drawn($svg, 'right'), 'n');
                $this->assertSame(1, count(array_keys(array_merge($left, $right), '?', true)));
                $side = static fn(array $blocks, int $x): int => array_sum(array_map(static fn(string $b): int => $b === '?' ? $x : (int)$b, $blocks));
                return (string)$this->theOne(static fn(int $x): bool => $side($left, $x) === $side($right, $x));
            case 'p1_bonds':
                $whole = $this->drawn($svg, 'whole')[0]['n'];
                $parts = array_column($this->drawn($svg, 'part'), 'n');
                $this->assertSame(1, count(array_keys([$whole, ...$parts], '?', true)));
                $n = static fn(string $s, int $x): int => $s === '?' ? $x : (int)$s;
                return (string)$this->theOne(static fn(int $x): bool => $n($parts[0], $x) + $n($parts[1], $x) === $n($whole, $x));
            case 'p1_shape_number':
                // Try every pair of numbers for the two shapes; what is asked for comes out the same in all that fit.
                $lines = explode("\n", $prompt);
                $asked = mb_substr((string)end($lines), mb_strlen('What number is '), 1);
                $signs = array_values(array_unique(array_filter(preg_split('//u', $prompt, -1, PREG_SPLIT_NO_EMPTY), static fn(string $c): bool => in_array($c, FirstGradeFigures::SHAPES, true))));
                $answers = [];
                for ($a = 0; $a <= 20; $a++) {
                    for ($b = 0; $b <= (count($signs) > 1 ? 20 : 0); $b++) {
                        $fits = true;
                        foreach (array_slice($lines, 0, -1) as $line) {
                            $line = strtr($line, [$signs[0] => (string)$a, ($signs[1] ?? '@') => (string)$b, '−' => '-']);
                            $this->assertMatchesRegularExpression('/^\d+ [+-] \d+ = \d+$/', $line);
                            [$x, $op, $y, , $z] = explode(' ', $line);
                            $fits = $fits && ($op === '+' ? (int)$x + (int)$y : (int)$x - (int)$y) === (int)$z;
                        }
                        if ($fits) {
                            $answers[$asked === $signs[0] ? $a : $b] = true;
                        }
                    }
                }
                $this->assertCount(1, $answers, $prompt);
                return (string)array_key_first($answers);
            case 'p1_number_line':
                $at = (int)$this->drawn($svg, 'frog')[0]['n'];
                preg_match_all('/(forward|back) (\d+)/', $prompt, $hops, PREG_SET_ORDER);
                $this->assertNotSame([], $hops);
                foreach ($hops as $hop) {
                    for ($i = 0; $i < (int)$hop[2]; $i++) {
                        $at += $hop[1] === 'forward' ? 1 : -1;
                        $this->assertGreaterThanOrEqual(0, $at, 'the frog stays on the line');
                        $this->assertLessThanOrEqual(20, $at, 'the frog stays on the line');
                    }
                }
                return (string)$at;
            case 'p1_sides':
                // Count the corners drawn: the points of each polygon (a rectangle has four).
                $doc = new DOMDocument();
                $doc->loadXML($svg);
                $sides = 0;
                $shapes = 0;
                foreach ((new DOMXPath($doc))->query('//*[@data-g1="polygon"]') as $node) {
                    $shapes++;
                    $sides += $node->nodeName === 'rect' ? 4 : count(explode(' ', trim($node->getAttribute('points'))));
                }
                $this->assertSame(str_contains($prompt, 'two shapes') ? 2 : 1, $shapes);
                return (string)$sides;
            case 'p1_count_shapes':
                $shapes = $this->drawn($svg, 'scattered');
                if (preg_match('/^How many shapes are (NOT )?(\w+?)s?\?$/', $prompt, $m) === 1) {
                    $is = isset(FirstGradeFigures::COLORS[$m[2]])
                        ? count(array_filter($shapes, static fn(array $s): bool => $s['color'] === $m[2]))
                        : count(array_filter($shapes, static fn(array $s): bool => $s['kind'] === $m[2]));
                    return (string)($m[1] !== '' ? count($shapes) - $is : $is);
                }
                $this->assertSame(1, preg_match('/^How many (\w+?)s are there\?$/', $prompt, $m), $prompt);
                return (string)count(array_filter($shapes, static fn(array $s): bool => $s['kind'] === $m[1]));
            case 'p1_cubes':
                $towers = array_count_values(array_column($this->drawn($svg, 'cube'), 'tower'));
                if (str_contains($prompt, 'in all')) {
                    return (string)array_sum($towers);
                }
                if (str_contains($prompt, 'than the shortest')) {
                    return (string)(max($towers) - min($towers));
                }
                $needed = 0;
                foreach ($towers as $height) {
                    $needed += max($towers) - $height;
                }
                return (string)$needed;
            case 'p1_grid_path':
                // Walk it: spread out from the ladybug a step at a time until the house is reached.
                $bug = $this->drawn($svg, 'bug')[0];
                $house = $this->drawn($svg, 'house')[0];
                $reached = [$bug['x'] . ',' . $bug['y'] => 0];
                $edge = [[(int)$bug['x'], (int)$bug['y']]];
                for ($steps = 1; $edge !== [] && !isset($reached[$house['x'] . ',' . $house['y']]); $steps++) {
                    $next = [];
                    foreach ($edge as [$x, $y]) {
                        foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dx, $dy]) {
                            [$nx, $ny] = [$x + $dx, $y + $dy];
                            if ($nx >= 0 && $nx < 6 && $ny >= 0 && $ny < 4 && !isset($reached["$nx,$ny"])) {
                                $reached["$nx,$ny"] = $steps;
                                $next[] = [$nx, $ny];
                            }
                        }
                    }
                    $edge = $next;
                }
                return (string)$reached[$house['x'] . ',' . $house['y']];
            case 'p1_coins':
                $coins = array_map('intval', array_column($this->drawn($svg, 'coin'), 'n'));
                foreach ($coins as $coin) {
                    $this->assertContains($coin, [1, 5, 10]);
                    $this->assertStringContainsString('>' . $coin . '¢<', $svg);
                }
                return (string)array_sum($coins);
            case 'p1_clock':
                // Read the hands: the long one gives the minutes, the short one the hour it has reached or passed.
                $minute = (float)$this->drawn($svg, 'minute-hand')[0]['turn'] / 6;
                $hourTurn = (float)$this->drawn($svg, 'hour-hand')[0]['turn'];
                $hour = (int)floor($hourTurn / 30) ?: 12;
                $this->assertEqualsWithDelta($minute / 2, fmod($hourTurn, 30), 0.01, 'the short hand has moved on as far as the minutes say');
                return $hour . ':' . str_pad((string)(int)$minute, 2, '0', STR_PAD_LEFT);
            case 'p1_longer':
                $bars = array_count_values(array_column($this->drawn($svg, 'bar'), 'bar'));
                $this->assertCount(3, array_unique($bars));
                if (str_contains($prompt, 'longest') || str_contains($prompt, 'shortest')) {
                    return (string)array_search(str_contains($prompt, 'longest') ? max($bars) : min($bars), $bars, true);
                }
                preg_match_all('/bar ([ABC])/', $prompt, $m);
                return (string)(count($m[1]) === 1 ? $bars[$m[1][0]] : $bars[$m[1][0]] - $bars[$m[1][1]]);
            case 'p1_who_where':
                // Try every order of the three children; one fits both clues.
                [$a, $b, $c] = $p['choices'];
                $fit = [];
                foreach ([[$a, $b, $c], [$a, $c, $b], [$b, $a, $c], [$b, $c, $a], [$c, $a, $b], [$c, $b, $a]] as $order) {
                    $place = array_flip($order);        // 0 is first in line, the tallest, the oldest
                    preg_match_all('/(\w+) is (in front of|taller than|older than|behind|shorter than|younger than) (\w+)\./', $prompt, $clues, PREG_SET_ORDER);
                    $this->assertCount(2, $clues, $prompt);
                    $ok = true;
                    foreach ($clues as $clue) {
                        $ahead = in_array($clue[2], ['in front of', 'taller than', 'older than'], true);
                        $ok = $ok && ($ahead ? $place[$clue[1]] < $place[$clue[3]] : $place[$clue[1]] > $place[$clue[3]]);
                    }
                    if ($ok) {
                        $fit[] = $order;
                    }
                }
                $this->assertCount(1, $fit, $prompt);
                $question = substr($prompt, strrpos($prompt, 'Who'));
                return $fit[0][preg_match('/first|tallest|oldest/', $question) === 1 ? 0 : (str_contains($question, 'middle') ? 1 : 2)];
            case 'p1_ways':
                // List them: every top one with every bottom one.
                $ways = [];
                foreach ($this->drawn($svg, 'top') as $top) {
                    foreach ($this->drawn($svg, 'bottom') as $bottom) {
                        $ways[$top['color'] . ' with ' . $bottom['color']] = true;
                    }
                }
                [$top, $bottom] = $numbers($prompt);
                $this->assertSame([$top, $bottom], [count($this->drawn($svg, 'top')), count($this->drawn($svg, 'bottom'))], 'the picture shows what the words say');
                return (string)count($ways);
        }
        $this->fail("no way of working out $skill");
    }

    public function testEveryPuzzleIsRightByItsWordsAndItsPicture(): void
    {
        $this->assertCount(19, FirstGradePuzzles::SKILLS);
        $this->assertSame('g1', PuzzleGameSkills::curriculumOf('p1_clock'));
        $this->assertSame(FirstGradePuzzles::levels(), PuzzleGameSkills::levels('g1'));
        $this->assertSame(19, PuzzleGameSkills::levelOf('p1_ways'));
        foreach (FirstGradePuzzles::SKILLS as $key => $skill) {
            $this->assertStringStartsWith(FirstGradePuzzles::PREFIX, $key);
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraCourses::isSkill($key) || isset(PuzzleGameSkills::SKILLS[$key]) || AmcSkills::isSkill($key), $key);
            $this->assertNotSame('', $skill['trick']);
            $different = [];
            $kinds = [];
            for ($i = 0; $i < self::TRIES; $i++) {
                $p = PuzzleGameSkills::puzzle($key);
                $different[$p['prompt'] . ($p['figure'] ?? '')] = true;
                $kinds[$p['kind']] = true;
                $this->assertSame($key, $p['skill']);
                $this->assertSame(2, $p['tries']);
                $this->assertSame($this->workedOut($key, $p), $this->shownAnswer($p), $key . ': ' . $p['prompt']);
                $this->assertSame($this->shownAnswer($p), $p['show']);
                $this->assertTrue(PuzzleGameSkills::isRight($p, $p['answer']));
                if (isset($p['choices'])) {
                    $this->assertGreaterThanOrEqual(2, count($p['choices']));
                    $this->assertLessThanOrEqual(4, count($p['choices']));
                    $this->assertSame($p['choices'], array_values(array_unique($p['choices'])), 'no answer is offered twice');
                    $this->assertFalse(PuzzleGameSkills::isRight($p, chr(65 + (ord($p['answer']) - 64) % count($p['choices']))));
                } else {
                    $this->assertMatchesRegularExpression('/^\d{1,3}$/', $p['answer']);
                    $this->assertLessThanOrEqual(120, (int)$p['answer']);
                }
                if (isset($p['figure'])) {
                    // A picture never says what is asked for in so many words: the right number is not written in it
                    // unless it is one of the numbers the puzzle shows anyway (a number line, a clock face, a label).
                    $this->assertStringStartsWith('<svg class="pg-figure-svg pg-figure-young"', $p['figure']);
                    $this->assertStringNotContainsString('data-answer', $p['figure']);
                    $this->assertDoesNotMatchRegularExpression('/NAN|INF|<script|on\w+=/', $p['figure']);
                }
                $this->assertLessThanOrEqual(170, strlen($p['prompt']), $p['prompt']);
            }
            $this->assertGreaterThanOrEqual(12, count($different), "$key has too few different puzzles");
            $this->assertGreaterThanOrEqual(2, count($kinds), "$key asks only one sort of question");
        }
    }

    /** Answer the puzzle now showing in $store: rightly, or with something wrong. */
    private function answer(?UserContext $who, array &$store, string $token, bool $right, float $now): array
    {
        $puzzle = $store['puzzle_game_round']['puzzle'];
        $wrong = isset($puzzle['choices']) ? chr(65 + (ord($puzzle['answer']) - 64) % count($puzzle['choices'])) : (string)((int)$puzzle['answer'] + 1);
        return PuzzleGameManagement::answer($who, $token, $right ? (string)$puzzle['answer'] : $wrong, $store, $now);
    }

    public function testALevelIsThreeRightAnswersWithTwoTriesEachAndNoTimeAdded(): void
    {
        $this->assertSame(3, PuzzleGameSkills::goalFor('p1_clock'));
        $this->assertSame(5, PuzzleGameSkills::goalFor('pz_fractions'));
        $this->assertSame(0, PuzzleGameManagement::penaltyMsFor('p1_clock'));
        $this->assertSame(60000, PuzzleGameManagement::penaltyMsFor('pz_fractions'));
        $this->assertSame(60000, PuzzleGameManagement::penaltyMsFor('amc_percent'));

        // Eve is in first grade: this is her curriculum, and her only one. Dean, in fourth, may not play it.
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertSame(['g1'], PuzzleGameManagement::curriculaFor($user($this->eve)));
        $this->assertSame(['g4'], PuzzleGameManagement::curriculaFor($user($this->dean)));
        $this->assertSame('g4', PuzzleGameSkills::curriculumForGrade(0));
        $this->assertSame('g2', PuzzleGameSkills::curriculumForGrade(2));
        $this->assertSame('g3', PuzzleGameSkills::curriculumForGrade(3));
        $this->assertSame('g4', PuzzleGameSkills::curriculumForGrade(0));
        $store = [];
        try {
            PuzzleGameManagement::start($this->dean, 'p1_pattern_shapes', $store, 1000.0);
            $this->fail('a fourth grader played a first grade level');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not part of your grade', $e->getMessage());
        }

        $round = PuzzleGameManagement::start($this->eve, 'p1_pattern_shapes', $store, 1000.0);
        $this->assertSame([3, 2, 0], [$round['goal'], $round['tries'], $round['right']]);
        $this->assertArrayHasKey('figure', $round);
        $this->assertCount(3, $round['choices']);
        $this->assertCount(3, $round['choice_figures']);         // a small picture of a shape on each answer to tap
        $this->assertStringStartsWith('<svg class="pg-choice-svg"', $round['choice_figures'][0]);
        $this->assertArrayNotHasKey('answer', $round);
        $this->assertArrayNotHasKey('show', $round);

        // Wrong once: one try left. Wrong again: the answer is shown and another puzzle takes its place.
        $reply = $this->answer($this->eve, $store, $round['token'], false, 1005.0);
        $this->assertSame(['wrong', 1], [$reply['status'], $reply['tries_left']]);
        $reply = $this->answer($this->eve, $store, $round['token'], false, 1010.0);
        $this->assertSame('out', $reply['status']);
        $this->assertContains($reply['answer'], array_values(FirstGradeFigures::SHAPES));
        // Three right answers finish it, and the two wrong ones added nothing to the time.
        $this->assertSame('right', $this->answer($this->eve, $store, $round['token'], true, 1020.0)['status']);
        $this->assertSame('right', $this->answer($this->eve, $store, $round['token'], true, 1030.0)['status']);
        $reply = $this->answer($this->eve, $store, $round['token'], true, 1040.0);
        $this->assertSame('done', $reply['status']);
        $this->assertSame([40000, 2, true], [$reply['result']['time_ms'], $reply['result']['wrong'], $reply['result']['saved']]);

        $progress = LightningManagement::puzzleGameProgress($this->eve->id, 'g1');
        $this->assertSame([2, 1], [$progress['current'], $progress['done']]);
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([1, 19, 0, 0, 0], [$counts['pzgame1_levels'], $counts['pzgame1_levels_of'], $counts['pzgame_levels'], $counts['amc_levels'], $counts['lightning_rounds']]);
        $this->assertArrayHasKey('pzgame1_first', TrophyManagement::wonBy($this->eve->id));
        $this->assertArrayNotHasKey('pzgame_first', TrophyManagement::wonBy($this->eve->id));

        // A round does not hand out the same picture twice.
        $seen = [];
        $pictures = [];
        for ($i = 0; $i < 8; $i++) {
            $pictures[] = PuzzleGameSkills::unseenPuzzle('p1_pattern_shapes', $seen)['figure'];
        }
        $this->assertCount(8, array_unique($pictures));
    }

    public function testThePageIsLaidOutForASmallChild(): void
    {
        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<b>First grade puzzles.</b>', $map);
        $this->assertStringContainsString('19 levels', $map);
        $this->assertStringContainsString('Solve 3 puzzles against the clock. You get 2 tries at each one. After 2 wrong answers', $map);
        $this->assertStringNotContainsString('minute', $map);
        $this->assertStringNotContainsString('pg-sets', $map);
        $this->assertSame(18, substr_count($map, 'Not open yet'));

        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 1);
        $this->assertStringContainsString('<h1>Level 1: What comes next</h1>', $level);
        $this->assertStringContainsString('class="lt pg pg-young"', $level);
        $this->assertStringContainsString('data-penalty="0" data-goal="3" data-young="1"', $level);
        $this->assertStringContainsString('data-pg-speak', $level);
        $this->assertStringNotContainsString('pencil and paper', $level);
        $this->assertStringNotContainsString('not drawn to scale', $level);
        // The fourth grade page is as it was.
        $other = PuzzleGameUI::gameHtml('/dean', $this->dean->id, 1);
        $this->assertStringContainsString('data-penalty="60" data-goal="5">', $other);
        $this->assertStringContainsString('pencil and paper', $other);
        $this->assertStringNotContainsString('data-pg-speak', $other);
        $this->assertStringContainsString('The first wrong answer at a puzzle adds 20 seconds, and each one after it 1 minute.', PuzzleGameUI::gameHtml('/dean', $this->dean->id));

        $result = ['skills' => 'p1_pattern_shapes', 'time_ms' => 40000, 'elapsed_ms' => 40000, 'wrong' => 2, 'guest' => false, 'saved' => true,
                   'round_id' => 1, 'is_best' => true, 'previous_best_ms' => null, 'place' => 1, 'trophies' => []];
        $html = PuzzleGameUI::resultHtml('/eve', $result, $this->eve->id);
        $this->assertStringContainsString('2 wrong answers on the way.', $html);
        $this->assertStringNotContainsString('minute', $html);
        $this->assertStringNotContainsString('minute', PuzzleGameUI::boardHtml('/eve', $this->eve->id));
        $this->assertStringContainsString('(First grade puzzles)', PuzzleGameUI::boardHtml('/eve', $this->eve->id));

        // A guest may try them: they are one of the sets offered, after the others.
        $guest = PuzzleGameUI::gameHtml('', 0);
        $this->assertStringContainsString('<b>4th–6th Grade Puzzles.</b>', $guest);
        $this->assertStringContainsString('>First grade puzzles</a>', $guest);
        $this->assertStringContainsString('<h1>Level 16: Tell the time</h1>', PuzzleGameUI::gameHtml('', 0, 16, 'g1'));
    }
}
