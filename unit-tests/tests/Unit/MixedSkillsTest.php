<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * The twenty multi-skill levels at the end of the 4th–6th Grade Puzzles
 * (MixedSkillsPuzzles) as a whole: every level has its types, a round has
 * five different ones, and the levels are shown and played like the others.
 * What each type computes is worked out again in its class's own test
 * (MixedSkillsATest ... MixedSkillsETest).
 */
final class MixedSkillsTest extends TestCase
{
    private UserContext $eve;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        pdo()->prepare('UPDATE users SET grade = 5 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261214);
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    public function testTwentyLevelsInThreeSectionsEachWithFiveOrSixTypes(): void
    {
        $this->assertCount(20, MixedSkillsPuzzles::SKILLS);
        $this->assertSame(array_keys(MixedSkillsPuzzles::SKILLS), array_slice(PuzzleGameSkills::levels('g4'), -20), 'they are the last twenty levels of the set');
        $names = [];
        $skillsUsed = [];
        foreach (MixedSkillsPuzzles::CLASSES as $class) {
            foreach ($class::TYPES as $name => $type) {
                $this->assertArrayNotHasKey($name, $names, "the type $name is in two classes");
                $names[$name] = $class;
                $skillsUsed += array_flip($type['skills']);
            }
        }
        $this->assertGreaterThanOrEqual(100, count($names));
        $this->assertSame([], array_values(array_diff(array_keys(MixedSkillsPuzzles::SKILL_NAMES), array_keys($skillsUsed))), 'every skill of the earlier levels is combined with another somewhere');
        $sections = [];
        foreach (array_keys(MixedSkillsPuzzles::SKILLS) as $i => $key) {
            $level = $i + 1;
            $this->assertSame($level, MixedSkillsPuzzles::levelOf($key));
            $this->assertSame('g4', PuzzleGameSkills::curriculumOf($key));
            $types = MixedSkillsPuzzles::typesOf($level);
            $this->assertGreaterThanOrEqual(5, count($types), "$key has too few types");
            $this->assertLessThanOrEqual(6, count($types));
            $sections[MixedSkillsPuzzles::sectionHeading($key)][] = $level;
            // A round is five right answers, and has five different types of problem.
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
        $this->assertSame(['Multi-skill problems: Easy' => range(1, 7), 'Multi-skill problems: Medium' => range(8, 14), 'Multi-skill problems: Hard' => range(15, 20)], $sections);
    }

    public function testTheyAreOnTheMapAndPlayedLikeAnyLevel(): void
    {
        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        foreach (['One skill at a time', 'Multi-skill problems: Easy', 'Multi-skill problems: Medium', 'Multi-skill problems: Hard'] as $heading) {
            $this->assertStringContainsString('<h2>' . $heading . '</h2>', $map);
        }
        $this->assertStringContainsString('Easy mix 1', $map);
        $this->assertStringContainsString('Hard mix 6', $map);
        $this->assertStringContainsString('<h1>Level 24: Easy mix 1</h1>', PuzzleGameUI::gameHtml('', 0, 24), 'a guest may open any level');

        // Played through the game: the browser is never sent 'given', nor the answer.
        $guest = null;
        $store = [];
        $round = PuzzleGameManagement::start($guest, 'pz_mix_12', $store, 1000.0);
        $this->assertArrayNotHasKey('given', $round);
        $this->assertArrayNotHasKey('answer', $round);
        $this->assertArrayNotHasKey('kind', $round);
        $this->assertSame(5, $round['goal']);
        $reply = PuzzleGameManagement::answer($guest, $round['token'], (string)$store['puzzle_game_round']['puzzle']['answer'], $store, 1010.0);
        $this->assertSame('right', $reply['status']);
    }
}
