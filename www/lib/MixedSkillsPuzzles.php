<?php
declare(strict_types=1);

require_once __DIR__ . '/MixedSkillsCore.php';
foreach (MixedSkillsPuzzles::CLASSES as $mixClass) {
    if (is_file(__DIR__ . '/' . $mixClass . '.php')) {      // DEV: while the classes are being written
        require_once __DIR__ . '/' . $mixClass . '.php';
    }
}
unset($mixClass);

/**
 * The multi-skill levels at the end of the 4th–6th Grade Puzzles
 * (PuzzleGameSkills, curriculum 'g4'): twenty levels of problems that each
 * take two steps with two different skills of the earlier levels, the way
 * contest problems (Math Olympiads) do. They are in three sections, Easy,
 * Medium and Hard (SECTIONS), and the levels go from the easiest to the
 * hardest.
 *
 * A level is not one kind of problem but one difficulty: it has five or six
 * TYPES of problem, each combining different skills, and a round has each
 * type at most once (a type is the problem's 'kind'). The types are in five
 * classes (CLASSES), four levels to a class; a class uses MixedSkillsCore and
 * has
 *   TYPES  name => ['level' => 1..20, 'skills' => [two or more of SKILL_NAMES' keys], 'about' => one line]
 *   t_{name}() for each type, which returns ['prompt' =>, 'answer' => a whole number, 'given' => [...]]
 *            (or null when the numbers drawn do not suit, and is then asked again).
 * 'given' is for the tests (MixedSkills...Test), which work every answer out
 * again another way; the browser is never sent it.
 *
 * TO ADD A TYPE: add it to a class's TYPES with its level, write its
 * t_...(), and check it in that class's test. A level's key never changes.
 */
final class MixedSkillsPuzzles {

    public const PREFIX = 'pz_mix_';

    public const CLASSES = ['MixedSkillsA', 'MixedSkillsB', 'MixedSkillsC', 'MixedSkillsD', 'MixedSkillsE'];

    /** The sections of the level map: key => [heading, first level, last level] (levels counted 1 to 20 here). */
    public const SECTIONS = [
        'easy' => ['Multi-skill problems: Easy', 1, 7],
        'medium' => ['Multi-skill problems: Medium', 8, 14],
        'hard' => ['Multi-skill problems: Hard', 15, 20],
    ];

    /** The skills of the earlier levels that a type can combine: key => name. */
    public const SKILL_NAMES = [
        'measurement' => 'Measurement', 'decimals' => 'Decimals and money', 'fractions' => 'Fractions', 'conversion' => 'Converting units', 'percents' => 'Percents',
        'rates' => 'Rates', 'ratios' => 'Ratios', 'distance' => 'Distance, speed and time', 'area' => 'Area and perimeter', 'averages' => 'Mean, median and mode',
        'sequences' => 'Arithmetic sequences', 'factors' => 'Factors and multiples', 'counting' => 'Counting', 'shortcuts' => 'Clever computation', 'venn' => 'Venn diagrams',
        'cryptarithms' => 'Digits and cryptarithms', 'remainders' => 'Remainders', 'divisibility' => 'Divisibility rules', 'primes' => 'Primes', 'triangular' => 'Triangular numbers',
        'equations' => 'Equations and working backwards', 'work' => 'Work problems', 'logic' => 'Logic',
    ];

    /** The twenty levels, in order: key => ['title' =>, 'trick' =>, 'section' =>]. Joined to PuzzleGameSkills::SKILLS. */
    public const SKILLS = [
        'pz_mix_01' => ['title' => 'Easy mix 1', 'section' => 'easy', 'trick' => 'Two steps, two skills. Read the whole problem, decide what you must find FIRST, find it, and then use it. Write the first answer down before you go on.'],
        'pz_mix_02' => ['title' => 'Easy mix 2', 'section' => 'easy', 'trick' => 'Two steps, two skills. Read the whole problem, decide what you must find FIRST, find it, and then use it. Write the first answer down before you go on.'],
        'pz_mix_03' => ['title' => 'Easy mix 3', 'section' => 'easy', 'trick' => 'Two steps, two skills. Read the whole problem, decide what you must find FIRST, find it, and then use it. Write the first answer down before you go on.'],
        'pz_mix_04' => ['title' => 'Easy mix 4', 'section' => 'easy', 'trick' => 'Two steps, two skills. Read the whole problem, decide what you must find FIRST, find it, and then use it. Write the first answer down before you go on.'],
        'pz_mix_05' => ['title' => 'Easy mix 5', 'section' => 'easy', 'trick' => 'Two steps, two skills. Read the whole problem, decide what you must find FIRST, find it, and then use it. Write the first answer down before you go on.'],
        'pz_mix_06' => ['title' => 'Easy mix 6', 'section' => 'easy', 'trick' => 'Two steps, two skills. Read the whole problem, decide what you must find FIRST, find it, and then use it. Write the first answer down before you go on.'],
        'pz_mix_07' => ['title' => 'Easy mix 7', 'section' => 'easy', 'trick' => 'Two steps, two skills. Read the whole problem, decide what you must find FIRST, find it, and then use it. Write the first answer down before you go on.'],
        'pz_mix_08' => ['title' => 'Medium mix 1', 'section' => 'medium', 'trick' => 'Name the two skills the problem needs before you start. The answer to the first part is usually not the answer to the question: check what is being asked for, and in which units.'],
        'pz_mix_09' => ['title' => 'Medium mix 2', 'section' => 'medium', 'trick' => 'Name the two skills the problem needs before you start. The answer to the first part is usually not the answer to the question: check what is being asked for, and in which units.'],
        'pz_mix_10' => ['title' => 'Medium mix 3', 'section' => 'medium', 'trick' => 'Name the two skills the problem needs before you start. The answer to the first part is usually not the answer to the question: check what is being asked for, and in which units.'],
        'pz_mix_11' => ['title' => 'Medium mix 4', 'section' => 'medium', 'trick' => 'Name the two skills the problem needs before you start. The answer to the first part is usually not the answer to the question: check what is being asked for, and in which units.'],
        'pz_mix_12' => ['title' => 'Medium mix 5', 'section' => 'medium', 'trick' => 'Name the two skills the problem needs before you start. The answer to the first part is usually not the answer to the question: check what is being asked for, and in which units.'],
        'pz_mix_13' => ['title' => 'Medium mix 6', 'section' => 'medium', 'trick' => 'Name the two skills the problem needs before you start. The answer to the first part is usually not the answer to the question: check what is being asked for, and in which units.'],
        'pz_mix_14' => ['title' => 'Medium mix 7', 'section' => 'medium', 'trick' => 'Name the two skills the problem needs before you start. The answer to the first part is usually not the answer to the question: check what is being asked for, and in which units.'],
        'pz_mix_15' => ['title' => 'Hard mix 1', 'section' => 'hard', 'trick' => 'Contest problems hide the first step. Try a small case, make a list or a table, or work backwards from what is asked. When you have an answer, put it back into the story and see that everything fits.'],
        'pz_mix_16' => ['title' => 'Hard mix 2', 'section' => 'hard', 'trick' => 'Contest problems hide the first step. Try a small case, make a list or a table, or work backwards from what is asked. When you have an answer, put it back into the story and see that everything fits.'],
        'pz_mix_17' => ['title' => 'Hard mix 3', 'section' => 'hard', 'trick' => 'Contest problems hide the first step. Try a small case, make a list or a table, or work backwards from what is asked. When you have an answer, put it back into the story and see that everything fits.'],
        'pz_mix_18' => ['title' => 'Hard mix 4', 'section' => 'hard', 'trick' => 'Contest problems hide the first step. Try a small case, make a list or a table, or work backwards from what is asked. When you have an answer, put it back into the story and see that everything fits.'],
        'pz_mix_19' => ['title' => 'Hard mix 5', 'section' => 'hard', 'trick' => 'Contest problems hide the first step. Try a small case, make a list or a table, or work backwards from what is asked. When you have an answer, put it back into the story and see that everything fits.'],
        'pz_mix_20' => ['title' => 'Hard mix 6', 'section' => 'hard', 'trick' => 'Contest problems hide the first step. Try a small case, make a list or a table, or work backwards from what is asked. When you have an answer, put it back into the story and see that everything fits.'],
    ];

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** The number of a level, 1 to 20. */
    public static function levelOf(string $skill): int {
        return (int)substr($skill, strlen(self::PREFIX));
    }

    /** The heading of the section a level is in. */
    public static function sectionHeading(string $skill): string {
        return self::SECTIONS[self::SKILLS[$skill]['section']][0];
    }

    /** @var ?array<int,array<string,string>> level => [type name => class] */
    private static ?array $byLevel = null;

    /** The types of problem of a level: name => the class that makes it. @return array<string,string> */
    public static function typesOf(int $level): array {
        if (self::$byLevel === null) {
            self::$byLevel = [];
            foreach (self::CLASSES as $class) {
                if (!class_exists($class, false)) {         // DEV: while the classes are being written
                    continue;
                }
                foreach ($class::TYPES as $name => $type) {
                    self::$byLevel[$type['level']][$name] = $class;
                }
            }
        }
        return self::$byLevel[$level] ?? [];
    }

    /** One problem of a type, whichever level it is in. */
    public static function ofType(string $class, string $name): array {
        for ($try = 0; ; $try++) {
            $made = $class::{'t_' . $name}();
            if ($made !== null || $try > 300) {
                break;
            }
        }
        if ($made === null) {
            throw new RuntimeException('No problem could be made of the type ' . $name . '.');
        }
        return PuzzleGameSkills::whole($made['prompt'], (int)$made['answer']) + ['kind' => $name, 'given' => $made['given'] ?? []];
    }

    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no multi-skill level called ' . $skill . '.');
        }
        $types = self::typesOf(self::levelOf($skill));
        if ($types === []) {
            throw new RuntimeException('The level ' . $skill . ' has no problems yet.');
        }
        $name = PuzzleGameSkills::pick(array_keys($types));
        return self::ofType($types[$name], $name) + ['skill' => $skill];
    }
}
