<?php
declare(strict_types=1);

require_once __DIR__ . '/MixedSkillsCore.php';
foreach (AmcMixedPuzzles::CLASSES as $amcMixClass) {
    require_once __DIR__ . '/' . $amcMixClass . '.php';
}
unset($amcMixClass);

/**
 * The multi-skill levels of AMC 8–10 (AmcSkills, curriculum 'amc'): twenty
 * levels of problems that each join two different AMC 8 topics, the way the
 * problems of the AMC 8 do. They come after Stage 3 (where the AMC 8
 * material ends) and before the AMC 10 stages, as three stages of their own
 * (AmcSkills::STAGES 6, 7 and 8: Easy, Medium, Hard), and go from about
 * question 6 of an AMC 8 to about question 25.
 *
 * They are made exactly like the multi-skill levels of the 4th–6th Grade
 * Puzzles (MixedSkillsPuzzles): a level is a difficulty with five or six
 * TYPES of problem, a type is a problem's 'kind', and the types are in five
 * classes (CLASSES), four levels to a class, each using MixedSkillsCore with
 *   TYPES  name => ['level' => 1..20, 'skills' => [two or more of SKILL_NAMES' keys], 'about' => one line]
 *   t_{name}() for each type, which returns ['prompt' =>, 'answer' => a whole number, 'given' => [...]],
 *            or with 'fraction' => [top, bottom] in place of 'answer' when the answer is a fraction
 *            (a probability), and 'plain' => true for a number that is shown without commas (a year);
 *            or null when the numbers drawn do not suit.
 * 'given' is for the tests (AmcMixed...Test); the browser is never sent it.
 */
final class AmcMixedPuzzles {

    public const PREFIX = 'amc_mix_';

    public const CLASSES = ['AmcMixedA', 'AmcMixedB', 'AmcMixedC', 'AmcMixedD', 'AmcMixedE'];

    /** The stages of AmcSkills::STAGES these levels are: stage => [first level, last level] (levels counted 1 to 20 here). */
    public const STAGE_LEVELS = [6 => [1, 7], 7 => [8, 14], 8 => [15, 20]];

    /** The AMC 8 topics that a type can join: key => name. */
    public const SKILL_NAMES = [
        'computation' => 'Clever computation', 'fractions' => 'Fractions and decimals', 'percents' => 'Percents', 'ratios' => 'Ratios and proportions', 'rates' => 'Rates and unit conversion',
        'averages' => 'Mean, median and mode', 'primes' => 'Primes and prime factorization', 'factors' => 'Factors, GCD and LCM', 'divisibility' => 'Divisibility and digits',
        'remainders' => 'Remainders and units digits', 'parity' => 'Even, odd and consecutive numbers', 'exponents' => 'Exponents and roots', 'sequences' => 'Sequences and patterns',
        'equations' => 'Equations and working backwards', 'systems' => 'Two unknowns', 'inequalities' => 'Inequalities, largest and smallest', 'distance' => 'Distance, speed and time', 'work' => 'Work',
        'angles' => 'Angles and polygons', 'area' => 'Perimeter and area', 'triangles' => 'Triangles and the Pythagorean theorem', 'circles' => 'Circles', 'solids' => 'Volume and surface area',
        'similar' => 'Similar figures and scale', 'coordinates' => 'Coordinate geometry', 'counting' => 'Counting, permutations and combinations', 'probability' => 'Probability',
        'sets' => 'Overlapping sets', 'logic' => 'Logic', 'time' => 'Clocks and calendars',
    ];

    /** The twenty levels, in order: key => what AmcSkills::SKILLS holds for a level. Joined into it after Stage 3. */
    public const SKILLS = [
        'amc_mix_01' => ['stage' => 6, 'cat' => 'two', 'title' => 'Easy mix 1', 'goal' => 5,
            'trick' => 'Two steps, two skills. Decide what you must find first, find it, write it down, and then use it. Check what the question asks for at the end.'],
        'amc_mix_02' => ['stage' => 6, 'cat' => 'two', 'title' => 'Easy mix 2', 'goal' => 5,
            'trick' => 'Two steps, two skills. Decide what you must find first, find it, write it down, and then use it. Check what the question asks for at the end.'],
        'amc_mix_03' => ['stage' => 6, 'cat' => 'two', 'title' => 'Easy mix 3', 'goal' => 5,
            'trick' => 'Two steps, two skills. Decide what you must find first, find it, write it down, and then use it. Check what the question asks for at the end.'],
        'amc_mix_04' => ['stage' => 6, 'cat' => 'two', 'title' => 'Easy mix 4', 'goal' => 5,
            'trick' => 'Two steps, two skills. Decide what you must find first, find it, write it down, and then use it. Check what the question asks for at the end.'],
        'amc_mix_05' => ['stage' => 6, 'cat' => 'two', 'title' => 'Easy mix 5', 'goal' => 5,
            'trick' => 'Two steps, two skills. Decide what you must find first, find it, write it down, and then use it. Check what the question asks for at the end.'],
        'amc_mix_06' => ['stage' => 6, 'cat' => 'two', 'title' => 'Easy mix 6', 'goal' => 5,
            'trick' => 'Two steps, two skills. Decide what you must find first, find it, write it down, and then use it. Check what the question asks for at the end.'],
        'amc_mix_07' => ['stage' => 6, 'cat' => 'two', 'title' => 'Easy mix 7', 'goal' => 5,
            'trick' => 'Two steps, two skills. Decide what you must find first, find it, write it down, and then use it. Check what the question asks for at the end.'],
        'amc_mix_08' => ['stage' => 7, 'cat' => 'two', 'title' => 'Medium mix 1', 'goal' => 5,
            'trick' => 'Name the two topics the problem joins before you start. The answer to the first part is rarely the answer to the question: reread the last sentence, and check the units.'],
        'amc_mix_09' => ['stage' => 7, 'cat' => 'two', 'title' => 'Medium mix 2', 'goal' => 5,
            'trick' => 'Name the two topics the problem joins before you start. The answer to the first part is rarely the answer to the question: reread the last sentence, and check the units.'],
        'amc_mix_10' => ['stage' => 7, 'cat' => 'two', 'title' => 'Medium mix 3', 'goal' => 5,
            'trick' => 'Name the two topics the problem joins before you start. The answer to the first part is rarely the answer to the question: reread the last sentence, and check the units.'],
        'amc_mix_11' => ['stage' => 7, 'cat' => 'two', 'title' => 'Medium mix 4', 'goal' => 5,
            'trick' => 'Name the two topics the problem joins before you start. The answer to the first part is rarely the answer to the question: reread the last sentence, and check the units.'],
        'amc_mix_12' => ['stage' => 7, 'cat' => 'two', 'title' => 'Medium mix 5', 'goal' => 5,
            'trick' => 'Name the two topics the problem joins before you start. The answer to the first part is rarely the answer to the question: reread the last sentence, and check the units.'],
        'amc_mix_13' => ['stage' => 7, 'cat' => 'two', 'title' => 'Medium mix 6', 'goal' => 5,
            'trick' => 'Name the two topics the problem joins before you start. The answer to the first part is rarely the answer to the question: reread the last sentence, and check the units.'],
        'amc_mix_14' => ['stage' => 7, 'cat' => 'two', 'title' => 'Medium mix 7', 'goal' => 5,
            'trick' => 'Name the two topics the problem joins before you start. The answer to the first part is rarely the answer to the question: reread the last sentence, and check the units.'],
        'amc_mix_15' => ['stage' => 8, 'cat' => 'two', 'title' => 'Hard mix 1', 'goal' => 5,
            'trick' => 'The late problems of the test hide the first step. Try a small case, draw the figure, make an organized list, or work backwards. Then put your answer back into the problem and see that everything fits.'],
        'amc_mix_16' => ['stage' => 8, 'cat' => 'two', 'title' => 'Hard mix 2', 'goal' => 5,
            'trick' => 'The late problems of the test hide the first step. Try a small case, draw the figure, make an organized list, or work backwards. Then put your answer back into the problem and see that everything fits.'],
        'amc_mix_17' => ['stage' => 8, 'cat' => 'two', 'title' => 'Hard mix 3', 'goal' => 5,
            'trick' => 'The late problems of the test hide the first step. Try a small case, draw the figure, make an organized list, or work backwards. Then put your answer back into the problem and see that everything fits.'],
        'amc_mix_18' => ['stage' => 8, 'cat' => 'two', 'title' => 'Hard mix 4', 'goal' => 5,
            'trick' => 'The late problems of the test hide the first step. Try a small case, draw the figure, make an organized list, or work backwards. Then put your answer back into the problem and see that everything fits.'],
        'amc_mix_19' => ['stage' => 8, 'cat' => 'two', 'title' => 'Hard mix 5', 'goal' => 5,
            'trick' => 'The late problems of the test hide the first step. Try a small case, draw the figure, make an organized list, or work backwards. Then put your answer back into the problem and see that everything fits.'],
        'amc_mix_20' => ['stage' => 8, 'cat' => 'two', 'title' => 'Hard mix 6', 'goal' => 5,
            'trick' => 'The late problems of the test hide the first step. Try a small case, draw the figure, make an organized list, or work backwards. Then put your answer back into the problem and see that everything fits.'],
    ];

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** The number of a level, 1 to 20. */
    public static function levelOf(string $skill): int {
        return (int)substr($skill, strlen(self::PREFIX));
    }

    /** @var ?array<int,array<string,string>> level => [type name => class] */
    private static ?array $byLevel = null;

    /** The types of problem of a level: name => the class that makes it. @return array<string,string> */
    public static function typesOf(int $level): array {
        if (self::$byLevel === null) {
            self::$byLevel = [];
            foreach (self::CLASSES as $class) {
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
        $puzzle = isset($made['fraction'])
            ? PuzzleGameSkills::fraction($made['prompt'], (int)$made['fraction'][0], (int)$made['fraction'][1])
            : PuzzleGameSkills::whole($made['prompt'], (int)$made['answer']);
        if (!empty($made['plain'])) {
            $puzzle['show'] = $puzzle['answer'];        // a whole number that is not a quantity (a year): no comma
        }
        return $puzzle + ['kind' => $name, 'given' => $made['given'] ?? []];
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
