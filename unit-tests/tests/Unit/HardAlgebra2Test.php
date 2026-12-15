<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * "Hard Algebra II" (HardAlgebra2Puzzles) as a whole: every level has a
 * lesson and makes well-formed problems, and the set is offered, shown and
 * played like the others. What each unit computes is worked out again in the
 * unit's own test (HardAlgebra2...Test).
 */
final class HardAlgebra2Test extends TestCase
{
    private UserContext $eve;
    private UserContext $dean;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        pdo()->prepare('UPDATE users SET grade = 8 WHERE id = ?')->execute([$this->eve->id]);
        pdo()->prepare('UPDATE users SET grade = 5 WHERE id = ?')->execute([$this->dean->id]);
        mt_srand(20261214);
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    public function testEveryUnitIsThereAndEveryLevelHasALessonAndWellFormedProblems(): void
    {
        $this->assertSame(HardAlgebra2Puzzles::levels(), PuzzleGameSkills::levels('ha2'));
        $this->assertSame(array_keys(HardAlgebra2Puzzles::UNITS), array_values(array_unique(array_map(static fn(string $class): string => $class::UNIT, HardAlgebra2Puzzles::CLASSES))), 'the classes are in the order of the units');
        $this->assertGreaterThanOrEqual(60, count(HardAlgebra2Puzzles::levels()));
        foreach (HardAlgebra2Puzzles::CLASSES as $class) {
            $this->assertSame(array_keys($class::SKILLS), array_keys($class::LESSONS), "$class: a lesson for every level, in the same order");
            foreach (defined("$class::BANKS") ? $class::BANKS : [] as $key => $bank) {
                $this->assertArrayHasKey($key, $class::SKILLS, "a bank for a level that does not exist: $key");
                $questions = [];
                foreach ($bank as [$question, $right, $wrong]) {
                    $this->assertGreaterThanOrEqual(4, count($wrong), $question);
                    $this->assertCount(count($wrong), array_unique($wrong), $question);
                    $this->assertNotContains($right, $wrong, $question);
                    $questions[$question . '|' . $right] = true;
                }
                $this->assertCount(count($bank), $questions, "$key asks the same question twice");
            }
        }
        foreach (HardAlgebra2Puzzles::skills() as $key => $skill) {
            $this->assertStringStartsWith('ha2_', $key);
            $this->assertSame('ha2', PuzzleGameSkills::curriculumOf($key));
            $this->assertSame($skill['title'], PuzzleGameSkills::info($key)['title']);
            $this->assertArrayHasKey($skill['unit'], HardAlgebra2Puzzles::UNITS);
            $this->assertNotSame('', $skill['trick']);
            $this->assertGreaterThanOrEqual(2, count(HardAlgebra2Puzzles::examplesFor($key)), "$key: at least two worked examples");
            foreach (HardAlgebra2Puzzles::examplesFor($key) as $example) {
                $this->assertNotSame('', $example['question']);
                $this->assertNotSame([], $example['steps']);
                $this->assertNotSame('', $example['answer']);
            }
            $different = [];
            for ($i = 0; $i < 120; $i++) {
                $p = PuzzleGameSkills::puzzle($key);
                $different[$p['prompt']] = true;
                $this->assertSame($key, $p['skill']);
                $this->assertTrue(PuzzleGameSkills::isRight($p, isset($p['choices']) ? $p['answer'] : (string)$p['show']), $key . ': ' . $p['prompt'] . ' -> ' . $p['show']);
                foreach ([$p['prompt'], $p['show'], ...($p['choices'] ?? [])] as $text) {
                    $this->assertStringNotContainsString('$', $text, "a variable left unfilled in $key: $text");
                    $this->assertDoesNotMatchRegularExpression('/\d-\d|[a-z)] - |^-| -\d|\+ −|− −|−−|\b1x\b|\b0x\b|\^1\b/u', $text, "$key: written badly: $text");
                }
                if (isset($p['choices'])) {
                    $this->assertCount(5, $p['choices'], $p['prompt']);
                    $this->assertCount(5, array_unique($p['choices']), 'no answer is offered twice: ' . $p['prompt']);
                    $this->assertSame(1, $p['tries']);
                    $this->assertMatchesRegularExpression('/^[A-E]$/', $p['answer']);
                    $this->assertStringStartsWith($p['answer'] . ' (', $p['show']);
                } else {
                    $this->assertArrayHasKey('expect', $p, 'a typed answer is read as mathematics: ' . $p['prompt']);
                    $this->assertSame('value', $p['expect']['type']);
                }
            }
            $this->assertGreaterThanOrEqual(15, count($different), "$key has too few different problems");
        }
    }

    public function testAnEighthGraderIsOfferedItAndEveryLevelIsOpen(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertContains('ha2', PuzzleGameManagement::curriculaFor($user($this->eve)));
        $this->assertNotContains('ha2', PuzzleGameManagement::curriculaFor($user($this->dean)), 'not a fifth grader');

        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 0, 'ha2');
        $this->assertStringContainsString('<b>Hard Algebra II.</b>', $map);
        $this->assertStringContainsString(count(HardAlgebra2Puzzles::levels()) . ' levels', $map);
        $this->assertStringNotContainsString('Not open yet', $map);
        foreach (array_values(HardAlgebra2Puzzles::UNITS) as $i => $name) {
            $this->assertStringContainsString('Unit ' . ($i + 1) . ': ' . htmlspecialchars($name), $map);
        }
        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 1, 'ha2');
        $this->assertStringContainsString('<h1>Level 1: Quadratic inequalities</h1>', $level);
        $this->assertStringContainsString('Learn this skill first', $level);
        $lesson = PuzzleGameUI::learnHtml('/eve', 'ha2_quad_ineq', $this->eve->id);
        $this->assertStringContainsString('Solve x² − 2x &lt; 15', $lesson);
        $this->assertStringContainsString('Unit 1: Inequalities, absolute value and rational expressions', $lesson);
        $this->assertStringContainsString('href="/eve/puzzle-game/?set=ha2">Go to Hard Algebra II</a>', AlgebraUI::gameHtml('/eve', $this->eve->id, 0, 'algebra2'));
        $this->assertStringNotContainsString('Hard Algebra II', AlgebraUI::gameHtml('/dean', $this->dean->id));

        // A level played through the game: the browser is never sent 'given', nor the answer; and the time is saved under the level's key.
        foreach (['ha2_quad_ineq', 'ha2_rat_equations'] as $key) {
            $store = [];
            $round = PuzzleGameManagement::start($this->eve, $key, $store, 1000.0);
            $this->assertArrayNotHasKey('given', $round);
            $this->assertArrayNotHasKey('answer', $round);
            $this->assertArrayNotHasKey('expect', $round);
            $this->assertSame(5, $round['goal']);
            $puzzle = $store['puzzle_game_round']['puzzle'];
            $reply = PuzzleGameManagement::answer($this->eve, $round['token'], isset($puzzle['choices']) ? (string)$puzzle['answer'] : (string)$puzzle['show'], $store, 1010.0);
            $this->assertSame('right', $reply['status'], $puzzle['prompt']);
        }
    }
}
