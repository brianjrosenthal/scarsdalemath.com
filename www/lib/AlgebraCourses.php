<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/AlgebraSkills.php';
require_once __DIR__ . '/AlgebraLessons.php';
require_once __DIR__ . '/Algebra2Skills.php';
require_once __DIR__ . '/Algebra2Lessons.php';
require_once __DIR__ . '/FirstGradeSkills.php';
require_once __DIR__ . '/FirstGradeLessons.php';
require_once __DIR__ . '/SecondGradeSkills.php';
require_once __DIR__ . '/SecondGradeLessons.php';
require_once __DIR__ . '/ThirdGradeSkills.php';
require_once __DIR__ . '/ThirdGradeLessons.php';

/**
 * The courses: Algebra (AlgebraSkills), Algebra II (Algebra2Skills), and First,
 * Second and Third Grade Lightning (FirstGradeSkills, SecondGradeSkills,
 * ThirdGradeSkills: the Lightning Skills Game of each of those grades; they are not
 * algebra, but they are the same kind of game).
 *
 * All are games of levels played on the lightning engine and shown by the
 * same pages (AlgebraUI); this class is how the rest of the code finds a
 * level without caring which course it is in. A course's key ('algebra',
 * 'algebra2', 'lightning1', 'lightning2', 'lightning3') is also its address (/algebra/, /algebra2/, /lightning1/, ...), the start of its
 * page names in SiteResolver::parseSitePath() and the start of its trophy
 * counts (LightningManagement::algebraTrophyCounts()).
 *
 * 'all_open': every level may be played from the start (Algebra II); else
 * a level opens when the one before it is finished.
 * 'round_length' and 'penalty_ms', where a course sets them: how many
 * problems make a round (else LightningSkills::ROUND_LENGTH) and what a wrong
 * answer adds to the time (else LightningManagement::WRONG_PENALTY_MS);
 * read them with roundLength() and penaltyMs().
 * 'play': what a line that leads to the course says ("Play ...").
 */
final class AlgebraCourses {

    public const DEFAULT_COURSE = 'algebra';

    public const COURSES = [
        'algebra' => ['name' => 'Algebra', 'skills' => AlgebraSkills::class, 'lessons' => AlgebraLessons::class, 'all_open' => false,
            'about' => 'from your first x to the quadratic formula'],
        'algebra2' => ['name' => 'Algebra II', 'skills' => Algebra2Skills::class, 'lessons' => Algebra2Lessons::class, 'all_open' => true,
            'about' => 'from functions and logarithms to trigonometry, matrices and conic sections'],
        'lightning1' => ['name' => 'First Grade Lightning', 'skills' => FirstGradeSkills::class, 'lessons' => FirstGradeLessons::class, 'all_open' => false,
            'about' => 'from counting to adding and taking away within 20', 'round_length' => FirstGradeSkills::ROUND, 'penalty_ms' => 0],
        'lightning2' => ['name' => 'Second Grade Lightning', 'skills' => SecondGradeSkills::class, 'lessons' => SecondGradeLessons::class, 'all_open' => false,
            'about' => 'from quick facts to adding and taking away two-digit numbers', 'round_length' => SecondGradeSkills::ROUND, 'penalty_ms' => 2000],
        'lightning3' => ['name' => 'Third Grade Lightning', 'skills' => ThirdGradeSkills::class, 'lessons' => ThirdGradeLessons::class, 'all_open' => false,
            'about' => 'the times tables to 10 × 10, a table at a time, and the division facts that go with them', 'round_length' => ThirdGradeSkills::ROUND, 'penalty_ms' => 10000],
    ];

    /** What a wrong answer adds to the time where a course does not say (LightningManagement::WRONG_PENALTY_MS, which this file cannot name). */
    private const USUAL_PENALTY_MS = 5000;

    /** How many problems make a round of a course's level. */
    public static function roundLength(string $course): int {
        return self::COURSES[$course]['round_length'] ?? LightningSkills::ROUND_LENGTH;
    }

    /** What a wrong answer adds to the time of a round of a course's level, in ms. */
    public static function penaltyMs(string $course): int {
        return self::COURSES[$course]['penalty_ms'] ?? self::USUAL_PENALTY_MS;
    }

    /** The penalty for a round filed under $setKey if that is a level of a course; else $usual. */
    public static function penaltyMsFor(string $setKey, int $usual): int {
        $course = self::of($setKey);
        return $course === null ? $usual : (self::COURSES[$course]['penalty_ms'] ?? $usual);
    }

    /** What every course's keys start with, for telling their rounds from lightning ones: course => prefix. */
    public static function prefixes(): array {
        $prefixes = [];
        foreach (array_keys(self::COURSES) as $course) {
            $prefixes[$course] = self::prefix($course);
        }
        return $prefixes;
    }

    public static function isCourse(string $course): bool {
        return isset(self::COURSES[$course]);
    }

    public static function name(string $course): string {
        return self::COURSES[$course]['name'];
    }

    public static function allOpen(string $course): bool {
        return self::COURSES[$course]['all_open'];
    }

    /** What every key of a course's skills starts with. */
    public static function prefix(string $course): string {
        return constant(self::COURSES[$course]['skills'] . '::PREFIX');
    }

    /** The course a skill is a level of; null when it is a level of none. */
    public static function of(string $skill): ?string {
        foreach (self::COURSES as $course => $about) {
            if (isset(constant($about['skills'] . '::SKILLS')[$skill])) {
                return $course;
            }
        }
        return null;
    }

    public static function isSkill(string $skill): bool {
        return self::of($skill) !== null;
    }

    /**
     * The level a request asked to play: the key, when $raw (an array or
     * 'a,b') names exactly one level of a course and nothing else that is
     * real; else null.
     * @param array|string|null $raw
     */
    public static function only($raw): ?string {
        $asked = is_array($raw) ? $raw : explode(',', (string)$raw);
        $keys = [];
        foreach ($asked as $key) {
            $key = is_string($key) ? trim($key) : '';
            if (self::isSkill($key)) {
                $keys[$key] = true;
            } elseif (LightningSkills::isSkill($key)) {
                return null;
            }
        }
        return count($keys) === 1 ? (string)array_key_first($keys) : null;
    }

    /** A course's skills: key => ['unit', 'title', 'trick']. */
    public static function skills(string $course): array {
        return constant(self::COURSES[$course]['skills'] . '::SKILLS');
    }

    /** A course's units, in order: key => name. */
    public static function units(string $course): array {
        return constant(self::COURSES[$course]['skills'] . '::UNITS');
    }

    /** What a level is: ['unit', 'title', 'trick']. The skill must be one (isSkill()). */
    public static function info(string $skill): array {
        return self::skills((string)self::of($skill))[$skill];
    }

    /** A course's levels in order: level 1 is $levels[0]. @return string[] skill keys */
    public static function levels(string $course): array {
        return array_keys(self::skills($course));
    }

    /** Which level of its course a skill is, from 1; 0 if it is not one. */
    public static function levelOf(string $skill): int {
        $course = self::of($skill);
        return $course === null ? 0 : (int)array_search($skill, self::levels($course), true) + 1;
    }

    /** A course's levels under their units: unit key => [level number => skill key]. */
    public static function byUnit(string $course): array {
        $units = array_fill_keys(array_keys(self::units($course)), []);
        foreach (self::levels($course) as $i => $key) {
            $units[self::skills($course)[$key]['unit']][$i + 1] = $key;
        }
        return array_filter($units);
    }

    /** A unit's place in its course's list, from 1. */
    public static function unitNumber(string $course, string $unit): int {
        return (int)array_search($unit, array_keys(self::units($course)), true) + 1;
    }

    /** "Algebra II level 12: Flip the sign", for a list of rounds. */
    public static function label(string $skill): string {
        return self::name((string)self::of($skill)) . ' level ' . self::levelOf($skill) . ': ' . self::info($skill)['title'];
    }

    /** $count problems of one level (for a round, or a worksheet). */
    public static function problems(string $skill, int $count): array {
        return self::COURSES[(string)self::of($skill)]['skills']::problems($skill, $count);
    }

    /** The problems of a round of one level. */
    public static function dealRound(string $skill): array {
        return self::problems($skill, self::roundLength((string)self::of($skill)));
    }

    /** The worked examples of a level's "Learn this skill" page. */
    public static function examplesFor(string $skill): array {
        return self::COURSES[(string)self::of($skill)]['lessons']::examplesFor($skill);
    }
}
