<?php
declare(strict_types=1);

/**
 * What the tests of the multi-skill problems share (one test class per
 * class of problems: MixedSkills...Test). checkClass() makes a few hundred
 * problems of every type and hands each to a function that works its answer
 * out again another way, from 'given' and the words on the page.
 */
trait MixedSkillsChecks {

    protected function setUp(): void
    {
        mt_srand((int)(getenv('MIX_SEED') ?: 20261214));
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    /**
     * Every type of $class: its entry in TYPES is well formed, its problems are well formed, there are enough
     * different ones, and each answer is the whole number that $checks[type]($problem, $given) works out.
     * @param array<string,callable(array,array):int> $checks
     */
    private function checkClass(string $class, array $checks, int $each = 250): void
    {
        $this->assertSame([], array_values(array_diff(array_keys($checks), array_keys($class::TYPES))), 'a check for a type that does not exist');
        $perLevel = [];
        foreach ($class::TYPES as $name => $type) {
            $this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*$/', $name);
            $this->assertArrayHasKey($name, $checks, "nothing checks the type $name");
            $this->assertIsInt($type['level']);
            $this->assertGreaterThanOrEqual(2, count($type['skills']), "$name combines at least two skills");
            $this->assertSame([], array_values(array_diff($type['skills'], array_keys(MixedSkillsPuzzles::SKILL_NAMES))), "$name: a skill that is not in SKILL_NAMES");
            $this->assertNotSame('', $type['about']);
            $perLevel[$type['level']][] = $name;
            $different = [];
            for ($i = 0; $i < $each; $i++) {
                $p = MixedSkillsPuzzles::ofType($class, $name);
                $why = "$name: " . $p['prompt'];
                $this->assertSame($name, $p['kind']);
                $this->assertMatchesRegularExpression('/^\d+$/', $p['answer'], 'a whole number, not negative: ' . $why);
                $this->assertLessThan(1000000, (int)$p['answer'], $why);
                $this->assertSame($p['answer'], PuzzleGameSkills::normalize($p['show']), $why);
                $this->assertTrue(PuzzleGameSkills::isRight($p, $p['show']), $why);
                $this->assertStringEndsWith('?', rtrim($p['prompt'], " )\n"), 'it ends with its question: ' . $why);
                $this->assertDoesNotMatchRegularExpression('/\d - \d| -\d|\b1 (minutes|hours|days|apples|people|numbers|seconds|weeks|years|meters|miles|dollars|cents)\b|  |\$\$|\d,\d{1,2}\b(?!,)|\b[1-9]\d{4,}\b/u', $p['prompt'], 'written badly: ' . $why);
                $this->assertSame($this->lettersIn($p['prompt']), true, $why);
                $different[$p['prompt']] = true;
                $this->assertSame((int)$checks[$name]($p, $p['given']), (int)$p['answer'], $why);
            }
            $this->assertGreaterThanOrEqual(8, count($different), "$name makes too few different problems");
        }
        foreach ($perLevel as $level => $names) {
            $this->assertGreaterThanOrEqual(5, count($names), "level $level has fewer than five types");
        }
        $this->assertCount(4, $perLevel, 'four levels to a class');
    }

    /** No unfilled variable and no stray PHP in the words on the page. */
    private function lettersIn(string $prompt): bool
    {
        return !str_contains($prompt, '{') && !str_contains($prompt, '}') && preg_match('/\$[a-z_]/i', $prompt) !== 1 && !str_contains($prompt, 'Array');
    }
}
