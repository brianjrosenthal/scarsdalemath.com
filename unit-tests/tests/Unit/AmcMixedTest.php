<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * The twenty multi-skill levels of AMC 8–10 (AmcMixedPuzzles) as a whole:
 * where they are in the set, that every level has its types and a round has
 * five different ones, and that they are shown and played like the others.
 * What each type computes is worked out again in its class's own test
 * (AmcMixedATest ... AmcMixedETest).
 */
final class AmcMixedTest extends TestCase
{
    private UserContext $eve;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        pdo()->prepare('UPDATE users SET grade = 8 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261214);
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    public function testTwentyLevelsAfterStageThreeEachWithFiveOrSixTypes(): void
    {
        $this->assertCount(20, AmcMixedPuzzles::SKILLS);
        $levels = PuzzleGameSkills::levels('amc');
        $first = (int)array_search('amc_mix_01', $levels, true);
        $this->assertSame(array_keys(AmcMixedPuzzles::SKILLS), array_slice($levels, $first, 20));
        $this->assertSame('amc_mixed_3', $levels[$first - 1], 'they follow the last level of Stage 3, where the AMC 8 part ends');
        $this->assertSame(4, AmcSkills::SKILLS[$levels[$first + 20]]['stage'], 'and come before the AMC 10 stages');

        $names = [];
        $skillsUsed = [];
        foreach (AmcMixedPuzzles::CLASSES as $class) {
            foreach ($class::TYPES as $name => $type) {
                $this->assertArrayNotHasKey($name, $names, "the type $name is in two classes");
                $names[$name] = $class;
                $skillsUsed += array_flip($type['skills']);
            }
        }
        $this->assertGreaterThanOrEqual(100, count($names));
        $this->assertSame([], array_values(array_diff(array_keys(AmcMixedPuzzles::SKILL_NAMES), array_keys($skillsUsed))), 'every topic is joined to another somewhere');
        $stages = [];
        foreach (array_keys(AmcMixedPuzzles::SKILLS) as $i => $key) {
            $level = $i + 1;
            $this->assertSame($level, AmcMixedPuzzles::levelOf($key));
            $this->assertSame('amc', PuzzleGameSkills::curriculumOf($key));
            $types = AmcMixedPuzzles::typesOf($level);
            $this->assertGreaterThanOrEqual(5, count($types), "$key has too few types");
            $this->assertLessThanOrEqual(6, count($types));
            $stages[AmcSkills::SKILLS[$key]['stage']][] = $level;
            // Five right answers, like the AMC 8 stages (not three, like the AMC 10 ones), and five different types in a round.
            $this->assertSame(5, PuzzleGameSkills::goalFor($key));
            $seen = [];
            $kinds = [];
            for ($n = 0; $n < 5; $n++) {
                $p = PuzzleGameSkills::unseenPuzzle($key, $seen);
                $this->assertSame($key, $p['skill']);
                $this->assertArrayHasKey($p['kind'], $types);
                $kinds[$p['kind']] = true;
            }
            $this->assertCount(5, $kinds, "a round of $key repeats a type");
        }
        $this->assertSame([6 => range(1, 7), 7 => range(8, 14), 8 => range(15, 20)], $stages);
        $this->assertSame(AmcMixedPuzzles::STAGE_LEVELS, array_map(static fn(array $l): array => [min($l), max($l)], $stages));
    }

    public function testTheyAreOnTheMapUnderTheirOwnHeadingsAndPlayedLikeAnyLevel(): void
    {
        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        foreach (['Stage 3: Challenge', 'Multi-skill problems: Easy', 'Multi-skill problems: Medium', 'Multi-skill problems: Hard', 'Stage 4: Advanced'] as $heading) {
            $this->assertStringContainsString('<h2>' . $heading . ' <small', $map);
        }
        $this->assertStringNotContainsString('Stage 6', $map, 'the multi-skill stages are headed by their names, without a number');
        $this->assertLessThan(strpos($map, 'Stage 4: Advanced'), strpos($map, 'Multi-skill problems: Hard'));
        $this->assertGreaterThan(strpos($map, 'Stage 3: Challenge'), strpos($map, 'Multi-skill problems: Easy'));
        $first = (int)array_search('amc_mix_01', PuzzleGameSkills::levels('amc'), true) + 1;
        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, $first);
        $this->assertStringContainsString('<h1>Level ' . $first . ': Easy mix 1</h1>', $level);
        $this->assertStringContainsString('Multi-skill problems: Easy', $level);
        $this->assertStringNotContainsString('Learn this skill', $level, 'a multi-skill level has no lesson of its own');

        // Played through the game: the browser is never sent 'given', nor the answer; the time is saved under the level's key.
        $store = [];
        $round = PuzzleGameManagement::start($this->eve, 'amc_mix_12', $store, 1000.0);
        $this->assertArrayNotHasKey('given', $round);
        $this->assertArrayNotHasKey('answer', $round);
        $this->assertSame(5, $round['goal']);
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], (string)$store['puzzle_game_round']['puzzle']['show'], $store, 1010.0);
        $this->assertSame('right', $reply['status']);
        $counts = LightningManagement::puzzleGameTrophyCounts($this->eve->id);
        $this->assertSame(count(AmcSkills::SKILLS), $counts['amc_levels_of']);
        $this->assertSame(7, $counts['amc_stage_6_of']);
    }
}
