<?php
declare(strict_types=1);

require_once __DIR__ . '/MathAnswer.php';
require_once __DIR__ . '/HardAlgebra2Core.php';
foreach (HardAlgebra2Puzzles::CLASSES as $ha2Class) {
    if (is_file(__DIR__ . '/' . $ha2Class . '.php')) {      // DEV: while the units are being written
        require_once __DIR__ . '/' . $ha2Class . '.php';
    }
}
unset($ha2Class);

/**
 * "Hard Algebra II" ('ha2' in PuzzleGameSkills::CURRICULA): drill on the
 * whole of an honors Algebra II and Trigonometry course (Scarsdale High
 * School's Math 434 curriculum guide), for a student who has met it all
 * before and is getting ready to place out of the course: one level for
 * each thing worth drilling. Every level is open from the start.
 *
 * Most of it follows that guide; the matrices unit, the levels on the focus
 * and directrix of a parabola and the challenge unit come from study guides
 * and problem sheets of the site owner's.
 *
 * It is in units, and a unit is a class of its own (CLASSES, in the order
 * the levels are played) that uses HardAlgebra2Core and has:
 *   UNIT    its key in UNITS here;
 *   SKILLS  its levels, key => ['title' =>, 'trick' =>]; a key starts 'ha2_';
 *   LESSONS worked examples for each level, key => [[question, [steps], answer], ...];
 *   BANKS   (perhaps) questions written by hand, key => [[question, right, [wrong, four or more]], ...];
 *   gen_{key without 'ha2_'}() for each level, which returns a problem or null (and is then asked again).
 *
 * Almost everything is computed, and carries 'given' (its numbers), from
 * which the unit's test works the answer out again another way; the browser
 * is never sent it. A bank's answers are checked by nothing: work a new
 * question out twice.
 *
 * TO ADD A LEVEL: add it to its unit's SKILLS and LESSONS, write its
 * gen_...(), and check it in the unit's test. Never rename a key.
 */
final class HardAlgebra2Puzzles {

    public const PREFIX = 'ha2_';

    /** The units, in order: key => name. */
    public const UNITS = [
        'algebraic' => 'Inequalities, absolute value and rational expressions',
        'radicals' => 'Radicals and complex numbers',
        'quadratics' => 'Quadratics and higher-degree equations',
        'functions' => 'Relations and functions',
        'conics' => 'Conic sections',
        'transformations' => 'Transformations',
        'explog' => 'Exponential and logarithmic functions',
        'circular' => 'Circular functions',
        'triangles' => 'Solving triangles, vectors and sinusoids',
        'identities' => 'Trig identities and complex numbers in trig form',
        'probstat' => 'Probability and statistics',
        'matrices' => 'Matrices',
        'challenge' => 'Challenge problems',
    ];

    /** The classes that hold the units, in the order of UNITS (conic sections are in two classes). */
    public const CLASSES = ['HardAlgebra2Algebraic', 'HardAlgebra2Radicals', 'HardAlgebra2Quadratics', 'HardAlgebra2Functions', 'HardAlgebra2Conics', 'HardAlgebra2Parabolas', 'HardAlgebra2Transformations',
                            'HardAlgebra2ExpLog', 'HardAlgebra2Circular', 'HardAlgebra2Triangles', 'HardAlgebra2Identities', 'HardAlgebra2ProbStat', 'HardAlgebra2Matrices', 'HardAlgebra2Challenge'];

    /** @var ?array<string,array{unit:string,title:string,trick:string,class:string}> */
    private static ?array $skills = null;

    /** Every level, in order: key => ['unit' =>, 'title' =>, 'trick' =>, 'class' => the class that makes it]. */
    public static function skills(): array {
        if (self::$skills === null) {
            self::$skills = [];
            foreach (self::CLASSES as $class) {
                if (!class_exists($class, false)) {         // DEV: while the units are being written
                    continue;
                }
                foreach ($class::SKILLS as $key => $skill) {
                    self::$skills[$key] = $skill + ['unit' => $class::UNIT, 'class' => $class];
                }
            }
        }
        return self::$skills;
    }

    public static function isSkill(string $key): bool {
        return str_starts_with($key, self::PREFIX) && isset(self::skills()[$key]);
    }

    public static function info(string $key): ?array {
        return self::skills()[$key] ?? null;
    }

    /** @return string[] */
    public static function levels(): array {
        return array_keys(self::skills());
    }

    public static function hasLesson(string $skill): bool {
        return self::isSkill($skill) && isset(self::skills()[$skill]['class']::LESSONS[$skill]);
    }

    /** @return array<int,array{question:string,steps:string[],answer:string}> */
    public static function examplesFor(string $skill): array {
        $lessons = self::isSkill($skill) ? (self::skills()[$skill]['class']::LESSONS[$skill] ?? []) : [];
        return array_map(static fn(array $e): array => ['question' => $e[0], 'steps' => $e[1], 'answer' => $e[2]], $lessons);
    }

    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no Hard Algebra II level called ' . $skill . '.');
        }
        return self::skills()[$skill]['class']::make($skill);
    }
}
