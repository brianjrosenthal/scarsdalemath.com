<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/AlgebraSkills.php';
require_once __DIR__ . '/AlgebraLessons.php';
require_once __DIR__ . '/Algebra2Skills.php';
require_once __DIR__ . '/Algebra2Lessons.php';

/**
 * The algebra courses: Algebra (AlgebraSkills) and Algebra II (Algebra2Skills).
 *
 * Both are games of levels played on the lightning engine and shown by the
 * same pages (AlgebraUI); this class is how the rest of the code finds a
 * level without caring which course it is in. A course's key ('algebra',
 * 'algebra2') is also its address (/algebra/, /algebra2/), the start of its
 * page names in SiteResolver::parseSitePath() and the start of its trophy
 * counts (LightningManagement::algebraTrophyCounts()).
 *
 * 'all_open': every level may be played from the start (Algebra II); else
 * a level opens when the one before it is finished (Algebra).
 */
final class AlgebraCourses {

    public const DEFAULT_COURSE = 'algebra';

    public const COURSES = [
        'algebra' => ['name' => 'Algebra', 'skills' => AlgebraSkills::class, 'lessons' => AlgebraLessons::class, 'all_open' => false,
            'about' => 'from your first x to the quadratic formula'],
        'algebra2' => ['name' => 'Algebra II', 'skills' => Algebra2Skills::class, 'lessons' => Algebra2Lessons::class, 'all_open' => true,
            'about' => 'from functions and logarithms to trigonometry, matrices and conic sections'],
    ];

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

    /** The ten problems of a round of one level. */
    public static function dealRound(string $skill): array {
        return self::problems($skill, LightningSkills::ROUND_LENGTH);
    }

    /** The worked examples of a level's "Learn this skill" page. */
    public static function examplesFor(string $skill): array {
        return self::COURSES[(string)self::of($skill)]['lessons']::examplesFor($skill);
    }
}
