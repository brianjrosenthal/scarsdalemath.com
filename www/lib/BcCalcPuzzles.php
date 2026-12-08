<?php
declare(strict_types=1);

require_once __DIR__ . '/Algebra2Skills.php';
require_once __DIR__ . '/BcCalcFigures.php';

/**
 * "Ad Hoc BC Calculus Review" ('bc' in PuzzleGameSkills::CURRICULA): review
 * sets written for one unit of a BC Calculus class at a time. So far: solving
 * trig equations (special angles, general solutions with k, multiple angles,
 * factoring, inverse functions), polar coordinates (points, equations,
 * graphs, intersections), and the calculus of polar curves (slope, area, arc
 * length). Every level is open from the start.
 *
 * Almost every answer is one of five choices (and so gets one try), because
 * an answer like "π/4 + 2πk" or "2√3" cannot be typed reliably; a count or a
 * whole number is typed. Angles are in radians throughout.
 *
 * How it is made to be right: an angle is kept as a whole number of "ticks",
 * 720 to a full turn (so π/8 and π/18 are whole), and a set of solutions as
 * the set of ticks it covers in one turn. The right answer and every wrong
 * one are built as such sets (or as numbers), and a wrong answer that comes
 * to the same set as the right one is thrown out. The tests then solve each
 * equation again by trying all 720 ticks.
 *
 * TO ADD A LEVEL: add it to SKILLS (with its 'unit'), write
 * gen_{key without the prefix}() and add a LESSONS entry. Never rename a key.
 */
final class BcCalcPuzzles {

    public const PREFIX = 'bc_';

    /** Ticks in a full turn, and in half of one. */
    public const TURN = 720;
    public const HALF = 360;

    /** The units, in order: key => name. */
    public const UNITS = ['trig' => 'Solving trig equations', 'polar' => 'Polar coordinates', 'calculus' => 'Calculus with polar curves'];

    /** @var array<string,array{unit:string,title:string,trick:string}> */
    public const SKILLS = [
        'bc_trig_one_turn' => ['unit' => 'trig', 'title' => 'Special angles, one turn',
            'trick' => 'Find the reference angle from the value (1/2, √2/2, √3/2 for sine and cosine; √3/3, 1, √3 for tangent), then pick the quadrants where the function has the right sign. Sine is positive in I and II, cosine in I and IV, tangent in I and III.'],
        'bc_trig_negative' => ['unit' => 'trig', 'title' => 'Negative values',
            'trick' => 'The reference angle comes from the size of the value; the sign only chooses the quadrants. Sine is negative in III and IV, cosine in II and III, tangent in II and IV.'],
        'bc_trig_general' => ['unit' => 'trig', 'title' => 'The general solution',
            'trick' => 'Sine and cosine repeat every 2π: list the solutions in one turn and add 2πk to each, where k is any integer.'],
        'bc_trig_tangent' => ['unit' => 'trig', 'title' => 'Tangent repeats every π',
            'trick' => 'Tangent repeats every π, so one solution plus πk gives them all. Writing + 2πk would miss half of them.'],
        'bc_trig_multiple' => ['unit' => 'trig', 'title' => 'Multiple angles',
            'trick' => 'Solve for the whole angle (2θ or 3θ) first, with its + 2πk. Then divide everything by 2 or 3, the period too.'],
        'bc_trig_count' => ['unit' => 'trig', 'title' => 'How many solutions',
            'trick' => 'sin(nθ) and cos(nθ) go through n full cycles as θ goes once around, so an equation with 2 solutions a cycle has 2n. tan(nθ) has 2n as well.'],
        'bc_trig_factor' => ['unit' => 'trig', 'title' => 'Equations that factor',
            'trick' => 'Get 0 on one side and factor, as with a quadratic in sin θ or cos θ. Never divide both sides by sin θ or cos θ: that throws away the solutions where it is 0.'],
        'bc_trig_inverse' => ['unit' => 'trig', 'title' => 'Not a special angle',
            'trick' => 'When the value is not a special one, the answer is written with an inverse function. arcsin gives one solution and π minus it is the other; arccos gives one and its negative is the other; arctan gives one, and + πk gives the rest.'],

        'bc_polar_to_rect' => ['unit' => 'polar', 'title' => 'Polar to rectangular',
            'trick' => 'x = r cos θ and y = r sin θ. A negative r means go the opposite way.'],
        'bc_rect_to_polar' => ['unit' => 'polar', 'title' => 'Rectangular to polar',
            'trick' => 'r = √(x² + y²) and tan θ = y/x. Then check the quadrant of the point: arctan alone only gives angles in quadrants I and IV.'],
        'bc_polar_names' => ['unit' => 'polar', 'title' => 'Other names for a point',
            'trick' => 'Adding 2π to θ gives the same point. So does changing the sign of r and adding π to θ.'],
        'bc_polar_equations' => ['unit' => 'polar', 'title' => 'Converting equations',
            'trick' => 'Use x = r cos θ, y = r sin θ and x² + y² = r². For r = a cos θ, multiply both sides by r first: r² = a r cos θ.'],
        'bc_polar_families' => ['unit' => 'polar', 'title' => 'Families of polar curves',
            'trick' => 'r = a is a circle around the pole. r = a cos θ or a sin θ is a circle through the pole, a across. r = a ± b cos θ or sin θ is a limaçon. r = a cos nθ or a sin nθ is a rose with petals a long: n petals when n is odd, 2n when n is even.'],
        'bc_polar_graphs' => ['unit' => 'polar', 'title' => 'Limaçons and cardioids',
            'trick' => 'r = a ± b cos θ (or sin θ) is a limaçon: a cardioid when a = b, with an inner loop when a < b, with none when a > b. Cosine curves are symmetric about the x-axis, sine curves about the y-axis.'],
        'bc_polar_meet' => ['unit' => 'polar', 'title' => 'Where curves meet',
            'trick' => 'Set the two formulas for r equal and solve the trig equation. (Curves can also meet at the pole at different values of θ, so check a sketch.)'],

        'bc_polar_slope' => ['unit' => 'calculus', 'title' => 'Slope of a polar curve',
            'trick' => 'x = r cos θ and y = r sin θ, so dy/dx = (dy/dθ)/(dx/dθ) = (r′ sin θ + r cos θ)/(r′ cos θ − r sin θ).'],
        'bc_polar_area' => ['unit' => 'calculus', 'title' => 'Area in polar coordinates',
            'trick' => 'Area = ½ ∫ r² dθ, between the angles that trace the region once.'],
        'bc_polar_arc' => ['unit' => 'calculus', 'title' => 'Arc length in polar coordinates',
            'trick' => 'Length = ∫ √(r² + (dr/dθ)²) dθ.'],
    ];

    /** key => worked examples, each [the question, the steps one line each, the answer]. */
    public const LESSONS = [
        'bc_trig_one_turn' => [
            ['sin θ = √2/2 on [0, 2π)', ['√2/2 belongs to the reference angle π/4.', 'Sine is positive in quadrants I and II.', 'Quadrant I: π/4. Quadrant II: π − π/4.'], 'θ = π/4, 3π/4'],
            ['tan θ = √3 on [0, 2π)', ['√3 belongs to the reference angle π/3.', 'Tangent is positive in quadrants I and III.', 'Quadrant III: π + π/3.'], 'θ = π/3, 4π/3'],
        ],
        'bc_trig_negative' => [
            ['cos θ = −1/2 on [0, 2π)', ['Ignore the sign: 1/2 belongs to the reference angle π/3.', 'Cosine is negative in quadrants II and III.', 'Quadrant II: π − π/3. Quadrant III: π + π/3.'], 'θ = 2π/3, 4π/3'],
            ['sin θ = −√3/2 on [0, 2π)', ['Reference angle π/3. Sine is negative in III and IV.', 'Quadrant III: π + π/3. Quadrant IV: 2π − π/3.'], 'θ = 4π/3, 5π/3'],
        ],
        'bc_trig_general' => [
            ['sin θ = √2/2, all solutions', ['In one turn: π/4 and 3π/4.', 'Sine repeats every 2π, so add 2πk to each.'], 'θ = π/4 + 2πk or θ = 3π/4 + 2πk'],
            ['cos θ = 0, all solutions', ['In one turn: π/2 and 3π/2. They are π apart, so one formula covers both.'], 'θ = π/2 + πk'],
        ],
        'bc_trig_tangent' => [
            ['tan θ = √3/3, all solutions', ['Reference angle π/6, and tangent is positive in I and III: π/6 and 7π/6.', 'Those are π apart, because tangent repeats every π.'], 'θ = π/6 + πk'],
            ['tan θ = −1, all solutions', ['Reference angle π/4; tangent is negative in II and IV: 3π/4 and 7π/4.'], 'θ = 3π/4 + πk'],
        ],
        'bc_trig_multiple' => [
            ['sin 2θ = 1/2, all solutions', ['Solve for 2θ: 2θ = π/6 + 2πk or 2θ = 5π/6 + 2πk.', 'Divide every term by 2, the 2πk as well.'], 'θ = π/12 + πk or θ = 5π/12 + πk'],
            ['tan 3θ = 1, all solutions', ['3θ = π/4 + πk.', 'Divide by 3.'], 'θ = π/12 + πk/3'],
        ],
        'bc_trig_count' => [
            ['How many solutions does cos 3θ = 1/2 have on [0, 2π)?', ['cos x = 1/2 has 2 solutions in each cycle.', 'As θ goes from 0 to 2π, 3θ goes through 3 cycles.'], '6'],
            ['How many solutions does sin 2θ = 1 have on [0, 2π)?', ['sin x = 1 has only 1 solution in each cycle (the top of the wave).', '2θ goes through 2 cycles.'], '2'],
        ],
        'bc_trig_factor' => [
            ['2 sin²θ − sin θ − 1 = 0 on [0, 2π)', ['Factor like 2u² − u − 1: (2 sin θ + 1)(sin θ − 1) = 0.', 'sin θ = −1/2 gives 7π/6 and 11π/6.', 'sin θ = 1 gives π/2.'], 'θ = π/2, 7π/6, 11π/6'],
            ['sin 2θ = cos θ on [0, 2π)', ['Use sin 2θ = 2 sin θ cos θ: 2 sin θ cos θ − cos θ = 0.', 'Factor, do not divide: cos θ (2 sin θ − 1) = 0.', 'cos θ = 0 gives π/2 and 3π/2. sin θ = 1/2 gives π/6 and 5π/6.'], 'θ = π/6, π/2, 5π/6, 3π/2'],
        ],
        'bc_trig_inverse' => [
            ['tan θ = √2/2, all solutions', ['√2/2 is not a special value for tangent, so the answer keeps the arctan.', 'One solution is arctan(√2/2). Tangent repeats every π.'], 'θ = arctan(√2/2) + πk'],
            ['sin θ = 1/3, all solutions', ['One solution is arcsin(1/3), in quadrant I.', 'Sine is also positive in quadrant II: π − arcsin(1/3).', 'Add 2πk to each.'], 'θ = arcsin(1/3) + 2πk or θ = π − arcsin(1/3) + 2πk'],
        ],
        'bc_polar_to_rect' => [
            ['(4, 2π/3) in rectangular coordinates', ['x = 4 cos(2π/3) = 4 × (−1/2).', 'y = 4 sin(2π/3) = 4 × (√3/2).'], '(−2, 2√3)'],
            ['(−2, π/6)', ['x = −2 cos(π/6) = −√3. y = −2 sin(π/6) = −1.', 'The negative r put the point in quadrant III, opposite the direction π/6.'], '(−√3, −1)'],
        ],
        'bc_rect_to_polar' => [
            ['(−1, √3) in polar coordinates, with r > 0 and θ in [0, 2π)', ['r = √(1 + 3) = 2.', 'tan θ = √3/(−1) = −√3, so the reference angle is π/3.', 'The point is in quadrant II (x negative, y positive): θ = π − π/3.'], '(2, 2π/3)'],
            ['(3, −3)', ['r = √18 = 3√2.', 'tan θ = −1, reference angle π/4. The point is in quadrant IV: θ = 2π − π/4.'], '(3√2, 7π/4)'],
        ],
        'bc_polar_names' => [
            ['Another name for (3, π/4)', ['Add 2π to the angle: (3, 9π/4).', 'Or reverse r and add π: (−3, 5π/4).', '(−3, π/4) is NOT the same point: it is on the opposite side of the pole.'], '(3, 9π/4) or (−3, 5π/4)'],
        ],
        'bc_polar_equations' => [
            ['r = 4 cos θ in rectangular form', ['Multiply by r: r² = 4 r cos θ.', 'Replace: x² + y² = 4x.', 'Complete the square: (x − 2)² + y² = 4, a circle with center (2, 0) and radius 2.'], 'x² + y² = 4x'],
            ['x = 3 in polar form', ['r cos θ = 3.', 'Divide by cos θ.'], 'r = 3 sec θ'],
        ],
        'bc_polar_families' => [
            ['What is the graph of r = 6 sin θ?', ['Multiply by r: r² = 6 r sin θ, so x² + y² = 6y.', 'That is x² + (y − 3)² = 9: a circle of radius 3 centered at (0, 3).', 'It passes through the pole and is 6 across. With cosine it would sit on the x-axis.'], 'A circle through the pole, 6 across, on the y-axis'],
            ['How many petals does r = 4 cos 2θ have? And r = 4 cos 3θ?', ['n = 2 is even: 2n = 4 petals.', 'n = 3 is odd: just 3 petals (the curve retraces itself).', 'Either way the petals are 4 long, since that is the largest r.'], '4 petals, and 3 petals'],
            ['Which family is r = 2 + 5 sin θ?', ['A number plus a multiple of sin θ: a limaçon.', '2 < 5, so r turns negative and there is an inner loop.', 'Sine puts its long side on the y-axis.'], 'A limaçon with an inner loop'],
        ],
        'bc_polar_graphs' => [
            ['What is r = 1 + 2 cos θ?', ['It is r = a + b cos θ with a = 1 and b = 2.', 'a < b, so r becomes negative for some θ, which makes an inner loop.', 'It passes through the pole when cos θ = −1/2: θ = 2π/3 and 4π/3.'], 'A limaçon with an inner loop'],
            ['Where is r = 2 − 2 sin θ farthest from the pole?', ['a = b, so it is a cardioid.', 'r is largest when sin θ = −1, at θ = 3π/2, where r = 4.', 'That is straight down, on the negative y-axis.'], 'On the negative y-axis, 4 from the pole'],
        ],
        'bc_polar_meet' => [
            ['Where do r = 1 and r = 2 cos θ meet?', ['Set them equal: 2 cos θ = 1.', 'cos θ = 1/2.'], 'θ = π/3 and 5π/3'],
            ['Where do r = 1 + cos θ and r = 3 cos θ meet?', ['1 + cos θ = 3 cos θ, so 2 cos θ = 1.', 'They also both pass through the pole (at different θ), which the algebra does not show.'], 'θ = π/3 and 5π/3, and at the pole'],
        ],
        'bc_polar_slope' => [
            ['Slope of r = 1 + cos θ at θ = π/2', ['r = 1 and r′ = −sin θ = −1.', 'Top: r′ sin θ + r cos θ = −1 + 0 = −1.', 'Bottom: r′ cos θ − r sin θ = 0 − 1 = −1.'], 'dy/dx = 1'],
            ['Slope of the circle r = 2 at θ = π/4', ['r′ = 0, so dy/dx = (r cos θ)/(−r sin θ) = −cot θ.'], 'dy/dx = −1'],
        ],
        'bc_polar_area' => [
            ['Area inside the cardioid r = 2 + 2 cos θ', ['½ ∫ from 0 to 2π of (2 + 2 cos θ)² dθ.', '= ½ ∫ (4 + 8 cos θ + 4 cos²θ) dθ. Over a full turn cos θ integrates to 0 and cos²θ to π.', '= ½ (8π + 4π).'], '6π'],
            ['Area of one petal of r = 2 sin 2θ', ['A petal is traced from θ = 0 to π/2 (between two zeros of r).', '½ ∫ from 0 to π/2 of 4 sin²2θ dθ = 2 × (π/4).'], 'π/2'],
        ],
        'bc_polar_arc' => [
            ['Length of the cardioid r = 1 + cos θ', ['r² + r′² = (1 + cos θ)² + sin²θ = 2 + 2 cos θ = 4 cos²(θ/2).', '∫ from 0 to 2π of 2|cos(θ/2)| dθ = 2 × ∫ from 0 to π of 2 cos(θ/2) dθ.'], '8'],
            ['Length of r = 3, from θ = 0 to θ = π/2', ['r′ = 0, so the integrand is just 3.', '3 × π/2: a quarter of the circle.'], '3π/2'],
        ],
    ];

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** @return string[] */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    /** @return array<int,array{question:string,steps:string[],answer:string}> */
    public static function examplesFor(string $skill): array {
        return array_map(static fn(array $e): array => ['question' => $e[0], 'steps' => $e[1], 'answer' => $e[2]], self::LESSONS[$skill] ?? []);
    }

    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no BC Calculus review level called ' . $skill . '.');
        }
        for ($try = 0; ; $try++) {
            $puzzle = self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
            if ($puzzle !== null || $try > 200) {
                break;
            }
        }
        if ($puzzle === null) {
            throw new RuntimeException('No problem could be made for ' . $skill . '.');
        }
        $puzzle['skill'] = $skill;
        return $puzzle;
    }

    private static function r(int $min, int $max): int {
        return PuzzleGameSkills::r($min, $max);
    }

    private static function pick(array $items) {
        return PuzzleGameSkills::pick($items);
    }

    private static function shuffled(array $items): array {
        $out = [];
        while ($items !== []) {
            $at = self::r(0, count($items) - 1);
            $out[] = $items[$at];
            array_splice($items, $at, 1);
        }
        return $out;
    }

    // ---- angles -----------------------------------------------------------------

    private static function gcd(int $a, int $b): int {
        for ($a = abs($a), $b = abs($b); $b !== 0; [$a, $b] = [$b, $a % $b]);
        return $a;
    }

    /** An angle of $ticks (720 to a turn) as a multiple of π: "0", "π", "3π/4", "−π/6". $k puts a k after the π ("2πk", "πk/3"). */
    public static function ang(int $ticks, bool $k = false): string {
        if ($ticks === 0) {
            return '0';
        }
        $g = self::gcd($ticks, self::HALF);
        $n = intdiv($ticks, $g);
        $d = intdiv(self::HALF, $g);
        return ($n === 1 ? '' : ($n === -1 ? '−' : ($n < 0 ? '−' . abs($n) : (string)$n))) . 'π' . ($k ? 'k' : '') . ($d === 1 ? '' : '/' . $d);
    }

    /** Angles in one turn, written out: "π/4, 3π/4". @param int[] $ticks */
    private static function listed(array $ticks): string {
        sort($ticks);
        return implode(', ', array_map([self::class, 'ang'], $ticks));
    }

    /** Families of solutions, each [a base angle, a period], written out: "θ = π/4 + 2πk or θ = 3π/4 + 2πk". */
    private static function families(array $families): string {
        return implode(' or ', array_map(static fn(array $f): string => 'θ = ' . ($f[0] === 0 ? '' : self::ang($f[0]) . ' + ') . self::ang($f[1], true), $families));
    }

    /** Every tick of one turn that the families cover, in order. @return int[] */
    public static function covered(array $families): array {
        $ticks = [];
        foreach ($families as [$base, $period]) {
            for ($j = 0; $j < intdiv(self::TURN, self::gcd($period, self::TURN)) * 2; $j++) {
                $ticks[((($base + $j * $period) % self::TURN) + self::TURN) % self::TURN] = true;
            }
        }
        ksort($ticks);
        return array_keys($ticks);
    }

    /** A value as it is printed: "sqrt(3)/2" -> "√3/2", "-1/2" -> "−1/2". */
    private static function shown(string $typed): string {
        return str_replace(['sqrt(2)', 'sqrt(3)', '-'], ['√2', '√3', '−'], $typed);
    }

    /** sin, cos and tan (0, 1, 2) of the special angles, as printed values: ticks => value. */
    private static function special(int $f): array {
        $values = [];
        foreach (Algebra2Skills::EXACT as $degrees => $exact) {
            if ($degrees < 360 && $exact[$f] !== null) {
                $values[2 * $degrees] = self::shown($exact[$f]);
            }
        }
        return $values;
    }

    private const NAMES = ['sin', 'cos', 'tan'];

    /** The angles of one turn, in ticks, where function $f has the printed value $value. @return int[] */
    private static function solve(int $f, string $value): array {
        return array_keys(self::special($f), $value, true);
    }

    /** The acute angle a solution makes with the x-axis. */
    private static function reference(int $ticks): int {
        $t = $ticks % self::HALF;
        return min($t, self::HALF - $t);
    }

    /**
     * A problem with five answers to choose from. $candidates are wrong answers as [what is shown, what it comes to]
     * (a list of ticks, a number, ...): any that comes to the same as the right answer, or as another already taken, is
     * left out. Null when fewer than four are left (the caller then makes another problem).
     */
    private static function choices(string $kind, string $prompt, string $right, $rightKey, array $candidates, ?string $figure = null): ?array {
        $taken = [json_encode($rightKey) => true, 'text:' . $right => true];
        $wrong = [];
        foreach (self::shuffled($candidates) as [$text, $key]) {
            $id = json_encode($key);
            if (!isset($taken[$id]) && !isset($taken['text:' . $text]) && count($wrong) < 4) {
                $taken[$id] = true;
                $taken['text:' . $text] = true;
                $wrong[] = $text;
            }
        }
        if (count($wrong) < 4) {
            return null;
        }
        $options = self::shuffled([$right, ...$wrong]);
        $letter = chr(65 + (int)array_search($right, $options, true));
        return ['prompt' => $prompt, 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . $right . ')', 'tries' => 1, 'kind' => $kind]
             + ($figure !== null ? ['figure' => $figure, 'exact' => true] : []);
    }

    /** A problem answered by typing a whole number. */
    private static function typed(string $kind, string $prompt, int $answer): array {
        return ['prompt' => $prompt, 'answer' => (string)$answer, 'show' => (string)$answer, 'kind' => $kind];
    }

    /** Keys offered for typing: the signs a keyboard lacks, and the ones used most. */
    private const KEYS_ANGLES = ['π', '/', ','];
    private const KEYS_FAMILIES = ['π', 'k', '/', '+', '−', ','];
    private const KEYS_VALUE = ['√', 'π', '/', '−'];

    /**
     * A problem answered by typing mathematics, which MathAnswer checks against $expect (see MathAnswer::matches()).
     * $show is the answer as it is told to someone who has used up their tries.
     */
    private static function math(string $kind, string $prompt, array $expect, string $show, array $keys, string $hint): array {
        return ['prompt' => $prompt, 'answer' => $show, 'show' => $show, 'kind' => $kind . ' typed', 'expect' => $expect, 'keys' => $keys, 'hint' => $hint];
    }

    /** Ticks as radians. @param int[] $ticks @return float[] */
    private static function radians(array $ticks): array {
        return array_map(static fn(int $t): float => $t * M_PI / self::HALF, array_values($ticks));
    }

    /** "List every angle" typed. @param int[] $solutions */
    private static function typeAngles(string $kind, string $prompt, array $solutions): array {
        return self::math($kind, $prompt . "\nType every solution, with commas between them.", ['type' => 'angles', 'angles' => self::radians($solutions)], self::listed($solutions), self::KEYS_ANGLES, 'like π/4, 3π/4');
    }

    /** "Every solution, with k" typed. $families as families() takes them. */
    private static function typeFamilies(string $kind, string $prompt, array $families): array {
        return self::math($kind, $prompt . "\nType every family of solutions, with commas between them.", ['type' => 'families', 'angles' => self::radians(self::covered($families))],
            self::families($families), self::KEYS_FAMILIES, 'like π/4 + 2πk, 3π/4 + 2πk');
    }

    /** Whether this one is to be typed (half of those that can be are). */
    private static function toType(): bool {
        return self::r(1, 2) === 1;
    }

    /** Ticks brought into one turn. */
    private static function turn(int $ticks): int {
        return (($ticks % self::TURN) + self::TURN) % self::TURN;
    }

    // ---- Solving trig equations ---------------------------------------------------

    /** The ways two solutions can be placed around the circle for a reference angle, and the usual wrong ones. @return int[][] */
    private static function placements(int $ref): array {
        return [[$ref, self::HALF - $ref], [$ref, self::TURN - $ref], [$ref, self::HALF + $ref], [self::HALF - $ref, self::HALF + $ref],
                [self::HALF + $ref, self::TURN - $ref], [self::HALF - $ref, self::TURN - $ref], [$ref], [self::HALF - $ref]];
    }

    /** "sin θ = √2/2 on one turn", with a value of the given sign. */
    private static function oneTurn(bool $negative): ?array {
        $f = self::r(0, 2);
        $values = array_values(array_unique(array_filter(self::special($f), static fn(string $v): bool => !in_array($v, ['0', '1', '−1'], true) && str_starts_with($v, '−') === $negative)));
        $value = self::pick($values);
        $solutions = self::solve($f, $value);
        $ref = self::reference($solutions[0]);
        $candidates = [];
        foreach ([$ref, ...array_diff([60, 90, 120], [$ref])] as $angle) {
            foreach (self::placements($angle) as $set) {
                sort($set);
                $candidates[] = [self::listed($set), $set];
            }
        }
        if ($negative && self::r(1, 3) === 1) {
            $quadrant = static fn(int $t): string => ['I', 'II', 'III', 'IV'][intdiv($t, 180)];
            $pairs = [['I', 'II'], ['I', 'III'], ['I', 'IV'], ['II', 'III'], ['II', 'IV'], ['III', 'IV']];
            $right = [$quadrant($solutions[0]), $quadrant($solutions[1])];
            return self::choices('quadrants', 'In which quadrants are the solutions of ' . self::NAMES[$f] . " θ = $value?", implode(' and ', $right), $right,
                [...array_map(static fn(array $p): array => [implode(' and ', $p), $p], $pairs), ['I only', ['I']], ['IV only', ['IV']]]);
        }
        if (self::toType()) {
            return self::typeAngles(self::NAMES[$f], 'Solve on [0, 2π): ' . self::NAMES[$f] . " θ = $value", $solutions);
        }
        return self::choices(self::NAMES[$f], 'Solve on [0, 2π): ' . self::NAMES[$f] . " θ = $value", self::listed($solutions), $solutions, $candidates);
    }

    private static function gen_trig_one_turn(): ?array {
        return self::oneTurn(false);
    }

    private static function gen_trig_negative(): ?array {
        return self::oneTurn(true);
    }

    /** $sets of ticks, each written as families that all have the period $period. */
    private static function familyCandidates(array $sets, int $period): array {
        $out = [];
        foreach ($sets as $set) {
            $families = array_map(static fn(int $t): array => [self::turn($t), $period], $set);
            $out[] = [self::families($families), self::covered($families)];
        }
        return $out;
    }

    private static function gen_trig_general(): ?array {
        $f = self::r(0, 1);
        $value = self::pick(array_values(array_unique(self::special($f))));
        $solutions = self::solve($f, $value);
        // Two solutions half a turn apart are one family with period π (sin θ = 0, cos θ = 0).
        $right = count($solutions) === 2 && $solutions[1] - $solutions[0] === self::HALF ? [[$solutions[0], self::HALF]] : array_map(static fn(int $t): array => [$t, self::TURN], $solutions);
        $ref = self::reference($solutions[0]);
        $candidates = array_merge(
            self::familyCandidates($ref === 0 || $ref === 180 ? [[0], [180], [360], [540], [0, 360], [180, 540]] : self::placements($ref), self::TURN),
            self::familyCandidates([$solutions, [$solutions[0]]], self::HALF),
            self::familyCandidates(self::placements($ref === 90 ? 60 : 90), self::TURN),
            self::familyCandidates([[$solutions[0]]], 180)
        );
        if (self::toType()) {
            return self::typeFamilies(self::NAMES[$f], 'Find every solution (k is any integer): ' . self::NAMES[$f] . " θ = $value", $right);
        }
        return self::choices(self::NAMES[$f], 'Find every solution (k is any integer): ' . self::NAMES[$f] . " θ = $value", self::families($right), self::covered($right), $candidates);
    }

    private static function gen_trig_tangent(): ?array {
        $value = self::pick(array_values(array_unique(self::special(2))));
        $first = self::solve(2, $value)[0];
        $right = [[$first, self::HALF]];
        $ref = self::reference($first);
        $other = $ref === 90 ? 120 : 90;
        $candidates = array_merge(
            self::familyCandidates([[$first], [$first, self::HALF - $first], [$first, self::TURN - $first]], self::TURN),
            self::familyCandidates([[self::HALF - $first], [$ref === 0 ? 180 : ($first < 180 ? $other : self::HALF - $other)]], self::HALF),
            self::familyCandidates([[$first]], 180),
            self::familyCandidates([[$first + 180]], self::HALF)
        );
        if (self::toType()) {
            return self::typeFamilies('tan', "Find every solution (k is any integer): tan θ = $value", $right);
        }
        return self::choices('tan', "Find every solution (k is any integer): tan θ = $value", self::families($right), self::covered($right), $candidates);
    }

    private static function gen_trig_multiple(): ?array {
        $f = self::r(0, 2);
        $m = self::r(2, 3);
        $value = self::pick(array_values(array_unique(array_filter(self::special($f), static fn(string $v): bool => !in_array($v, ['0', '1', '−1'], true)))));
        $whole = self::solve($f, $value);
        $period = $f === 2 ? self::HALF : self::TURN;
        if ($f === 2) {
            $whole = [$whole[0]];
        }
        foreach ($whole as $t) {
            if ($t % $m !== 0) {
                return null;            // would not be a whole number of ticks: make another
            }
        }
        $divide = static fn(array $ticks): array => array_map(static fn(int $t): int => intdiv($t, $m), $ticks);
        $families = static fn(array $bases, int $per): array => array_map(static fn(int $t): array => [$t, $per], $bases);
        $right = $families($divide($whole), intdiv($period, $m));
        $candidates = [];
        foreach ([
            $families($divide($whole), $period),                     // divided the angle but not the period
            $families($whole, $period),                              // solved for mθ and stopped
            $families($whole, intdiv($period, $m)),                  // divided the period but not the angle
            $families($divide($whole), self::TURN),
            $families([$divide($whole)[0]], intdiv($period, $m)),    // lost a family
            $families($divide($whole), $f === 2 ? intdiv(self::TURN, $m) : intdiv(self::HALF, $m)),     // the other function's period
            $families(array_map(static fn(int $t): int => self::turn($t * $m), $whole), $period),   // multiplied instead of dividing
        ] as $wrong) {
            $wrong = array_map(static fn(array $fam): array => [(int)$fam[0], (int)$fam[1]], $wrong);
            $candidates[] = [self::families($wrong), self::covered($wrong)];
        }
        if (self::toType()) {
            return self::typeFamilies(self::NAMES[$f] . ' ' . $m, 'Find every solution (k is any integer): ' . self::NAMES[$f] . " {$m}θ = $value", $right);
        }
        return self::choices(self::NAMES[$f] . ' ' . $m, 'Find every solution (k is any integer): ' . self::NAMES[$f] . " {$m}θ = $value", self::families($right), self::covered($right), $candidates);
    }

    private static function gen_trig_count(): ?array {
        $f = self::r(0, 2);
        $m = self::r(2, 5);
        $value = self::pick(array_values(array_unique(self::special($f))));
        $half = self::r(1, 4) === 1;
        // Count them: mθ is one of the solutions of a turn, plus any number of turns, and θ must be in the interval.
        $count = 0;
        foreach (self::solve($f, $value) as $base) {
            for ($turns = 0; $turns < $m; $turns++) {
                $count += (int)($base + self::TURN * $turns < ($half ? self::HALF : self::TURN) * $m);
            }
        }
        return self::typed(self::NAMES[$f] . (count(self::solve($f, $value)) === 1 ? ' once' : ''), 'How many solutions does ' . self::NAMES[$f] . " {$m}θ = $value have on " . ($half ? '[0, π)' : '[0, 2π)') . '?', $count);
    }

    /**
     * Equations that factor, each with its solutions on [0, 2π) in degrees.
     * (The tests solve every one again by trying every angle.)
     */
    public const FACTORING = [
        ['2 sin²θ − sin θ − 1 = 0', [90, 210, 330]],
        ['2 cos²θ − cos θ − 1 = 0', [0, 120, 240]],
        ['2 sin²θ + sin θ − 1 = 0', [30, 150, 270]],
        ['2 cos²θ + cos θ − 1 = 0', [60, 180, 300]],
        ['2 sin²θ − 3 sin θ + 1 = 0', [30, 90, 150]],
        ['2 cos²θ − 3 cos θ + 1 = 0', [0, 60, 300]],
        ['sin²θ − sin θ = 0', [0, 90, 180]],
        ['cos²θ + cos θ = 0', [90, 180, 270]],
        ['2 sin²θ − 1 = 0', [45, 135, 225, 315]],
        ['4 cos²θ − 3 = 0', [30, 150, 210, 330]],
        ['4 sin²θ − 3 = 0', [60, 120, 240, 300]],
        ['tan²θ − 1 = 0', [45, 135, 225, 315]],
        ['tan²θ − 3 = 0', [60, 120, 240, 300]],
        ['3 tan²θ − 1 = 0', [30, 150, 210, 330]],
        ['2 sin θ cos θ = sin θ', [0, 60, 180, 300]],
        ['2 sin θ cos θ = cos θ', [30, 90, 150, 270]],
        ['sin 2θ = cos θ', [30, 90, 150, 270]],
        ['sin 2θ = sin θ', [0, 60, 180, 300]],
        ['cos 2θ = sin θ', [30, 150, 270]],
        ['cos 2θ = cos θ', [0, 120, 240]],
        ['cos 2θ + cos θ = 0', [60, 180, 300]],
        ['2 cos²θ = 1 − sin θ', [90, 210, 330]],
    ];

    private static function gen_trig_factor(): ?array {
        [$equation, $degrees] = self::pick(self::FACTORING);
        $solutions = array_map(static fn(int $d): int => 2 * $d, $degrees);
        if (self::r(1, 4) === 1) {
            return self::typed('count', "How many solutions does this equation have on [0, 2π)?\n$equation", count($solutions));
        }
        $candidates = [];
        foreach ($solutions as $i => $t) {
            // one solution lost (dividing by sin θ or cos θ does this), or put in the wrong quadrant
            $without = $solutions;
            unset($without[$i]);
            $candidates[] = array_values($without);
            foreach ([self::HALF - $t, self::TURN - $t, $t + self::HALF] as $moved) {
                $with = $solutions;
                $with[$i] = self::turn($moved);
                $candidates[] = array_values(array_unique($with));
            }
        }
        $candidates[] = array_values(array_unique(array_map(static fn(int $t): int => self::turn(self::HALF - $t), $solutions)));
        $candidates[] = array_values(array_unique(array_map(static fn(int $t): int => self::turn(self::TURN - $t), $solutions)));
        if (self::toType()) {
            return self::typeAngles('solve', "Solve on [0, 2π):\n$equation", $solutions);
        }
        return self::choices('solve', "Solve on [0, 2π):\n$equation", self::listed($solutions), self::sorted($solutions),
            array_map(static fn(array $set): array => [self::listed($set), self::sorted($set)], $candidates));
    }

    private static function sorted(array $ticks): array {
        sort($ticks);
        return array_values($ticks);
    }

    private static function gen_trig_inverse(): ?array {
        $f = self::r(0, 2);
        $v = $f === 2 ? self::pick(['2', '3', '1/2', '√2/2', '√2', '3/4', '5', '2/3']) : self::pick(['1/3', '2/3', '1/4', '3/4', '2/5', '3/5', '√2/3', '√3/3', '1/5']);
        $a = ['arcsin', 'arccos', 'arctan'][$f] . "($v)";
        // Each answer: what is shown, and what marks it out (so two that say the same are not both offered).
        $forms = [
            'one 2π' => "θ = $a + 2πk",
            'one π' => "θ = $a + πk",
            'supplement' => "θ = $a + 2πk or θ = π − $a + 2πk",
            'negative' => "θ = $a + 2πk or θ = −$a + 2πk",
            'opposite' => "θ = π − $a + πk",
            'half π' => "θ = $a + πk/2",
            'negative only' => "θ = −$a + 2πk",
        ];
        $right = ['supplement', 'negative', 'one π'][$f];
        unset($forms[$f === 2 ? 'opposite' : 'half π']);
        $candidates = [];
        foreach ($forms as $id => $text) {
            if ($id !== $right) {
                $candidates[] = [$text, $id];
            }
        }
        if (self::toType()) {
            $one = ['asin', 'acos', 'atan'][$f]((float)MathAnswer::value($v));
            return self::math(self::NAMES[$f], 'Find every solution (k is any integer): ' . self::NAMES[$f] . " θ = $v\nType every family of solutions, with commas between them.",
                ['type' => 'families', 'angles' => [$one, [M_PI - $one, -$one, $one + M_PI][$f]]], $forms[$right], [['arcsin(', 'arccos(', 'arctan('][$f], ')', 'π', 'k', '√', '/', '+', '−', ','],
                'like ' . ['arcsin(1/3) + 2πk, π − arcsin(1/3) + 2πk', 'arccos(1/3) + 2πk, −arccos(1/3) + 2πk', 'arctan(2) + πk'][$f]);
        }
        return self::choices(self::NAMES[$f], 'Find every solution (k is any integer): ' . self::NAMES[$f] . " θ = $v", $forms[$right], $right, $candidates);
    }

    // ---- exact numbers: a fraction times a square root ----------------------------

    /** $num/$den × √$rad, with every square taken out of the root and the fraction in lowest terms. @return array{0:int,1:int,2:int} */
    private static function surd(int $num, int $den, int $rad): array {
        foreach ([2, 3, 5] as $p) {
            while ($rad % ($p * $p) === 0) {
                $rad = intdiv($rad, $p * $p);
                $num *= $p;
            }
        }
        if ($num === 0) {
            return [0, 1, 1];
        }
        $g = self::gcd($num, $den);
        return [intdiv($num, $g), intdiv($den, $g), $rad];
    }

    private static function times(array $a, array $b): array {
        return self::surd($a[0] * $b[0], $a[1] * $b[1], $a[2] * $b[2]);
    }

    /** "2√3", "−√2/2", "5", "0". */
    public static function surdText(array $s): string {
        [$num, $den, $rad] = $s;
        if ($num === 0) {
            return '0';
        }
        $body = $rad === 1 ? (string)abs($num) : (abs($num) === 1 ? '' : (string)abs($num)) . '√' . $rad;
        return ($num < 0 ? '−' : '') . $body . ($den === 1 ? '' : '/' . $den);
    }

    private static function surdValue(array $s): float {
        return $s[0] / $s[1] * sqrt($s[2]);
    }

    /** sin (0) or cos (1) of a special angle, exactly. */
    private static function exact(int $f, int $ticks): array {
        $typed = Algebra2Skills::EXACT[intdiv(self::turn($ticks), 2)][$f];
        $negative = str_starts_with($typed, '-');
        $typed = ltrim($typed, '-');
        $rad = str_contains($typed, 'sqrt(2)') ? 2 : (str_contains($typed, 'sqrt(3)') ? 3 : 1);
        $den = str_ends_with($typed, '/2') ? 2 : 1;
        $num = $typed === '0' ? 0 : 1;
        return self::surd($negative ? -$num : $num, $den, $rad);
    }

    /** A special angle that is not on an axis, and an r that gives tidy coordinates with it. @return array{0:array,1:int} r as a surd, θ in ticks */
    private static function polarPoint(bool $axes = false): array {
        do {
            $ticks = self::pick(array_keys(self::special(0)));
        } while (!$axes && $ticks % 180 === 0);
        $diagonal = $ticks % 180 === 90;
        $r = $diagonal && self::r(1, 2) === 1 ? self::surd(self::r(1, 5), 1, 2) : self::surd(2 * self::r(1, 5), 1, 1);
        return [$r, $ticks];
    }

    private static function point(array $x, array $y): string {
        return '(' . self::surdText($x) . ', ' . self::surdText($y) . ')';
    }

    private static function polar(array $r, int $ticks): string {
        return '(' . self::surdText($r) . ', ' . self::ang($ticks) . ')';
    }

    private static function negated(array $s): array {
        return [-$s[0], $s[1], $s[2]];
    }

    /** A number to tell two exact numbers apart by. */
    private static function id(float ...$values): array {
        return array_map(static fn(float $v): float => round($v, 6) + 0.0, $values);
    }

    // ---- Polar coordinates --------------------------------------------------------

    private static function gen_polar_to_rect(): ?array {
        [$r, $ticks] = self::polarPoint(self::r(1, 6) === 1);
        if (self::r(1, 4) === 1) {
            $r = self::negated($r);
        }
        $x = self::times($r, self::exact(1, $ticks));
        $y = self::times($r, self::exact(0, $ticks));
        $given = 'The polar point ' . self::polar($r, $ticks);
        $nx = self::negated($x);
        $ny = self::negated($y);
        if (self::r(1, 3) === 1) {
            $pairs = [[$y, $x], [$nx, $y], [$x, $ny], [$nx, $ny], [$ny, $nx], [$y, $nx], [$ny, $x]];
            return self::choices('point', "$given has which rectangular coordinates (x, y)?", self::point($x, $y), self::id(self::surdValue($x), self::surdValue($y)),
                array_map(static fn(array $p): array => [self::point($p[0], $p[1]), self::id(self::surdValue($p[0]), self::surdValue($p[1]))], $pairs));
        }
        $askX = self::r(1, 2) === 1;
        $right = $askX ? $x : $y;
        $numbers = [$askX ? $y : $x, self::negated($right), self::negated($askX ? $y : $x), $r, self::negated($r),
                    self::times($r, [1, 2, 1]), self::times($r, [1, 2, 3]), self::times($r, [1, 2, 2]), self::times($r, [-1, 2, 1]), self::times($r, [-1, 2, 3]), [0, 1, 1]];
        if (self::toType()) {
            return self::math($askX ? 'x' : 'y', "$given has what " . ($askX ? 'x' : 'y') . '-coordinate?', ['type' => 'value', 'value' => self::surdValue($right)], self::surdText($right), self::KEYS_VALUE, 'like 2√3 or −5/2');
        }
        return self::choices($askX ? 'x' : 'y', "$given has what " . ($askX ? 'x' : 'y') . '-coordinate?', self::surdText($right), self::id(self::surdValue($right)),
            array_map(static fn(array $s): array => [self::surdText($s), self::id(self::surdValue($s))], $numbers));
    }

    private static function gen_rect_to_polar(): ?array {
        [$r, $ticks] = self::polarPoint();
        $x = self::times($r, self::exact(1, $ticks));
        $y = self::times($r, self::exact(0, $ticks));
        $given = 'The point ' . self::point($x, $y) . ' in polar coordinates, with r > 0 and θ in [0, 2π)';
        if (self::r(1, 3) === 1) {
            $numbers = [self::times($r, $r), self::times($r, [1, 2, 1]), self::times($r, [2, 1, 1]), self::times($r, [1, 1, 2]), self::times($r, [1, 1, 3]), self::times($r, [1, 2, 2]),
                        self::surd(abs($x[0] * $y[1]) + abs($y[0] * $x[1]), $x[1] * $y[1], 1)];
            if (self::toType()) {
                return self::math('r', "$given: what is r?", ['type' => 'value', 'value' => self::surdValue($r)], self::surdText($r), self::KEYS_VALUE, 'like 4 or 3√2');
            }
            return self::choices('r', "$given: what is r?", self::surdText($r), self::id(self::surdValue($r)),
                array_map(static fn(array $s): array => [self::surdText($s), self::id(self::surdValue($s))], $numbers));
        }
        $ref = self::reference($ticks);
        $other = $ref === 90 ? 60 : (self::HALF / 2 - $ref);          // the angle that goes with x and y swapped
        $angles = [$ref, self::HALF - $ref, self::HALF + $ref, self::TURN - $ref, (int)$other, self::HALF - (int)$other, self::HALF + (int)$other, self::TURN - (int)$other];
        if (self::toType()) {
            return self::math('θ', "$given: what is θ?", ['type' => 'angles', 'angles' => self::radians([$ticks])], self::ang($ticks), ['π', '/'], 'like 3π/4');
        }
        return self::choices('θ', "$given: what is θ?", self::ang($ticks), [$ticks], array_map(static fn(int $t): array => [self::ang($t), [$t]], $angles));
    }

    private static function gen_polar_names(): ?array {
        [$r, $ticks] = self::polarPoint(true);
        $n = self::negated($r);
        $same = [[$r, $ticks + self::TURN], [$r, $ticks - self::TURN], [$n, $ticks + self::HALF], [$n, $ticks - self::HALF]];
        $different = [[$n, $ticks], [$r, $ticks + self::HALF], [$r, -$ticks], [$n, -$ticks], [$n, $ticks + self::TURN], [$r, self::HALF - $ticks], [$r, $ticks - self::HALF], [$n, self::HALF - $ticks]];
        $where = static fn(array $p): array => self::id(self::surdValue($p[0]) * cos($p[1] * M_PI / self::HALF), self::surdValue($p[0]) * sin($p[1] * M_PI / self::HALF));
        $here = $where([$r, $ticks]);
        // Only names that really are other points (on an axis some of these come back to the same one).
        $different = array_values(array_filter($different, static fn(array $p): bool => $where($p) !== $here));
        if (count($different) < 4) {
            return null;
        }
        if (self::r(1, 3) === 1) {
            // Four that are the same point, and one that is not.
            $odd = self::pick($different);
            $options = self::shuffled([...array_map(static fn(array $p): string => self::polar($p[0], $p[1]), $same), self::polar($odd[0], $odd[1])]);
            $letter = chr(65 + (int)array_search(self::polar($odd[0], $odd[1]), $options, true));
            return ['prompt' => 'Which of these is NOT the same point as ' . self::polar($r, $ticks) . '?', 'choices' => $options, 'answer' => $letter,
                    'show' => $letter . ' (' . self::polar($odd[0], $odd[1]) . ')', 'tries' => 1, 'kind' => 'not'];
        }
        $right = self::pick($same);
        // Every wrong answer is a different point from the right one, and they may repeat each other's point: what matters is the name.
        $options = self::shuffled([self::polar($right[0], $right[1]), ...array_slice(array_values(array_unique(array_map(static fn(array $p): string => self::polar($p[0], $p[1]), self::shuffled($different)))), 0, 4)]);
        if (count($options) < 5) {
            return null;
        }
        $letter = chr(65 + (int)array_search(self::polar($right[0], $right[1]), $options, true));
        return ['prompt' => 'Which of these is another name for the polar point ' . self::polar($r, $ticks) . '?', 'choices' => $options, 'answer' => $letter,
                'show' => $letter . ' (' . self::polar($right[0], $right[1]) . ')', 'tries' => 1, 'kind' => $right[0] === $r ? 'add a turn' : 'negative r'];
    }

    private static function gen_polar_equations(): ?array {
        $a = self::r(2, 9);
        $b = 2 * self::r(1, 5);
        // Each curve as [its polar equation, its rectangular equation, r as a function of θ (null: a line through the pole at that θ)].
        $curves = [
            'circle' => ["r = $a", 'x² + y² = ' . $a * $a, static fn(float $t): float => $a],
            'cos' => ["r = $b cos θ", "x² + y² = {$b}x", static fn(float $t): float => $b * cos($t)],
            'sin' => ["r = $b sin θ", "x² + y² = {$b}y", static fn(float $t): float => $b * sin($t)],
            'vertical' => ["r = $a sec θ", "x = $a", static fn(float $t): float => $a / cos($t)],
            'horizontal' => ["r = $a csc θ", "y = $a", static fn(float $t): float => $a / sin($t)],
            'diagonal' => ['θ = π/4', 'y = x', M_PI / 4],
            'steep' => ['θ = π/3', 'y = √3 x', M_PI / 3],
            'sum' => ["r = $a/(cos θ + sin θ)", "x + y = $a", static fn(float $t): float => $a / (cos($t) + sin($t))],
        ];
        /** Points of a curve, each with its rectangular and its polar coordinates. */
        $points = static function (string $key) use ($curves): array {
            $r = $curves[$key][2];
            $out = [];
            foreach ([0.35, 0.8, 1.25, 2.0, 2.9, 3.6, 4.3, 5.4] as $i => $t) {
                [$radius, $theta] = is_float($r) ? [[2.0, -1.5, 0.7, 3.2, -2.4, 1.1, 4.0, -0.6][$i], $r] : [$r($t), $t];
                if (abs($radius) < 40) {
                    $out[] = ['x' => $radius * cos($theta), 'y' => $radius * sin($theta), 'r' => $radius, 'theta' => $theta];
                }
            }
            return $out;
        };
        $which = self::pick(array_keys($curves));
        switch (self::r(1, 4)) {
            case 1:
                $half = intdiv($b, 2);
                [$name, $center] = self::r(1, 2) === 1 ? ['cos', "($half, 0)"] : ['sin', "(0, $half)"];
                if (self::r(1, 2) === 1) {
                    return self::typed('radius', "The graph of {$curves[$name][0]} is a circle. What is its radius?", $half);
                }
                return self::choices('center', "The graph of {$curves[$name][0]} is a circle. Where is its center?", $center, $center,
                    array_map(static fn(string $c): array => [$c, $c], ["(0, $half)", "($half, 0)", "($b, 0)", "(0, $b)", '(0, 0)', "(−$half, 0)", "(0, −$half)"]));
            case 2:
                if (self::toType()) {
                    return self::equationTyped('to polar ' . $which, "Write {$curves[$which][1]} as a polar equation.", $curves[$which][0], $points, $which, array_keys($curves), ['r', 'θ'], [],
                        ['r', 'θ', '=', 'sin(', 'cos(', 'sec(', 'csc(', ')', 'π', '/', '+', '−'], 'like r = 4 cos(θ)');
                }
                return self::choices('to polar ' . $which, "Which polar equation is the same curve as {$curves[$which][1]}?", $curves[$which][0], $which,
                    array_map(static fn(string $k): array => [$curves[$k][0], $k], array_keys($curves)));
            default:
                if (self::toType()) {
                    return self::equationTyped('to rectangular ' . $which, "Write {$curves[$which][0]} as an equation in x and y.", $curves[$which][1], $points, $which, array_keys($curves), ['x', 'y'], ['r', 'θ'],
                        ['x', 'y', '²', '=', '+', '−', '√', '/'], 'like x² + y² = 4x');
                }
                return self::choices('to rectangular ' . $which, "Which rectangular equation is the same curve as {$curves[$which][0]}?", $curves[$which][1], $which,
                    array_map(static fn(string $k): array => [$curves[$k][1], $k], array_keys($curves)));
        }
    }

    /**
     * "Write this as a polar (or rectangular) equation", typed. The equation typed must hold at points of the curve and
     * at none of the points of the other curves that are well off it.
     * @param callable(string):array $points the points of a curve, by its key
     */
    private static function equationTyped(string $kind, string $prompt, string $show, callable $points, string $which, array $all, array $needs, array $forbids, array $keys, string $hint): array {
        $on = $points($which);
        $off = [];
        foreach ($all as $other) {
            foreach ($other === $which ? [] : $points($other) as $point) {
                // only points clear of the curve: no nearer to any of its points than this
                $nearest = min(array_map(static fn(array $p): float => hypot($p['x'] - $point['x'], $p['y'] - $point['y']), $on));
                if ($nearest > 0.4 && count($off) < 14) {
                    $off[] = $point;
                }
            }
        }
        return self::math($kind, $prompt, ['type' => 'equation', 'on' => $on, 'off' => $off, 'needs' => $needs] + ($forbids !== [] ? ['forbids' => $forbids] : []), $show, $keys, $hint);
    }

    /** How many petals r = a cos nθ or a sin nθ has. */
    public static function petals(int $n): int {
        return $n % 2 === 1 ? $n : 2 * $n;
    }

    private static function gen_polar_families(): ?array {
        $families = ['Circle around the pole', 'Circle through the pole', 'Limaçon (or cardioid)', 'Rose', 'Line'];
        $a = self::r(2, 6);
        $b = self::r(1, 6);
        $n = self::r(2, 6);
        $fn = self::pick(['cos', 'sin']);
        $rose = "r = $a $fn {$n}θ";
        switch (self::r(1, 8)) {
            case 1:
            case 2:
                [$text, $right] = self::pick([
                    ["r = $a", 0], ["r = $a $fn θ", 1], ['r = ' . self::limacon($a, $b, self::pick([1, -1]), $fn, false), 2], [$rose, 3],
                    ['θ = ' . self::ang(self::pick([60, 90, 120, 240])), 4], ["r = $a " . ($fn === 'cos' ? 'sec' : 'csc') . ' θ', 4], [$rose, 3], ["r = −$a $fn θ", 1],
                ]);
                $letter = chr(65 + $right);
                return ['prompt' => "Which family does the graph of $text belong to?", 'choices' => $families, 'answer' => $letter, 'show' => $letter . ' (' . $families[$right] . ')', 'tries' => 1,
                        'kind' => 'family ' . $right];
            case 3:
            case 4:
                return self::typed($n % 2 === 1 ? 'petals odd' : 'petals even', "How many petals does the rose $rose have?", self::petals($n));
            case 5:
                return self::typed('petal length', "How long is each petal of the rose $rose (from the pole to its tip)?", $a);
            case 6:
                // Which rose has so many petals: the ones offered have 3, 4, 5, 8 and 12.
                $roses = [3 => 3, 2 => 4, 5 => 5, 4 => 8, 6 => 12];
                $want = self::pick(array_keys($roses));
                $options = array_map(static fn(int $k): string => "r = $a $fn {$k}θ", array_keys($roses));
                $letter = chr(65 + (int)array_search($want, array_keys($roses), true));
                return ['prompt' => 'Which rose has exactly ' . $roses[$want] . ' petals?', 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . "r = $a $fn {$want}θ" . ')', 'tries' => 1, 'kind' => 'which rose'];
            case 7:
                $a = self::r(2, 4);
                $n = self::pick([2, 3, 4, 5]);
                $options = array_map(static fn(int $k): string => "r = $a $fn {$k}θ", [2, 3, 4, 5]);
                $options[] = 'r = ' . self::limacon($a, $a, 1, $fn, false);
                $letter = chr(65 + (int)array_search("r = $a $fn {$n}θ", $options, true));
                return ['prompt' => 'Which equation has this graph?', 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . "r = $a $fn {$n}θ" . ')', 'tries' => 1, 'kind' => 'match rose',
                        'figure' => BcCalcFigures::rose($a, $n, $fn), 'exact' => true];
            default:
                $d = 2 * self::r(1, 4);
                $half = intdiv($d, 2);
                $centers = ["($half, 0)", "(0, $half)", "(−$half, 0)", "(0, −$half)", '(0, 0)'];
                $sign = self::pick([1, -1]);
                $right = ($fn === 'cos' ? 0 : 1) + ($sign > 0 ? 0 : 2);
                $letter = chr(65 + $right);
                if (self::r(1, 2) === 1) {
                    return self::typed('diameter', 'The graph of r = ' . ($sign > 0 ? '' : '−') . "$d $fn θ is a circle through the pole. How far across is it (its diameter)?", $d);
                }
                return ['prompt' => 'The graph of r = ' . ($sign > 0 ? '' : '−') . "$d $fn θ is a circle. Where is its center, in rectangular coordinates?", 'choices' => $centers, 'answer' => $letter,
                        'show' => $letter . ' (' . $centers[$right] . ')', 'tries' => 1, 'kind' => 'center'];
        }
    }

    /** "r = 2 + 3 cos θ", "r = 2 − 2 sin θ". $sign is 1 or −1. */
    private static function limacon(int $a, int $b, int $sign, string $fn, bool $withR = true): string {
        return ($withR ? 'r = ' : '') . "$a " . ($sign > 0 ? '+' : '−') . " $b $fn θ";
    }

    private static function gen_polar_graphs(): ?array {
        $names = ['Circle', 'Line', 'Cardioid', 'Limaçon with an inner loop', 'Limaçon with no inner loop'];
        $a = self::r(1, 5);
        $b = self::r(1, 5);
        $sign = self::pick([1, -1]);
        $fn = self::pick(['cos', 'sin']);
        $equation = self::limacon($a, $b, $sign, $fn);
        switch (self::r(1, 7)) {
            case 1:
                [$text, $right] = self::pick([
                    [$equation, $a === $b ? 2 : ($a < $b ? 3 : 4)], [$equation, $a === $b ? 2 : ($a < $b ? 3 : 4)], [self::limacon($a, $a, $sign, $fn), 2],
                    ["r = $a", 0], ['r = ' . 2 * $a . " $fn θ", 0], ['θ = ' . self::ang(self::pick([60, 90, 120, 240])), 1], ["r = $a " . ($fn === 'cos' ? 'sec' : 'csc') . ' θ', 1],
                ]);
                $letter = chr(65 + $right);
                return ['prompt' => "What kind of curve is the graph of $text?", 'choices' => $names, 'answer' => $letter, 'show' => $letter . ' (' . $names[$right] . ')', 'tries' => 1,
                        'kind' => 'name ' . $names[$right]];
            case 2:
                // Which equation is drawn: the four ways the same limaçon can point, and a circle.
                $options = self::shuffled([self::limacon($a, $b, 1, 'cos'), self::limacon($a, $b, -1, 'cos'), self::limacon($a, $b, 1, 'sin'), self::limacon($a, $b, -1, 'sin'), 'r = ' . ($a + $b) . " $fn θ"]);
                $letter = chr(65 + (int)array_search($equation, $options, true));
                return ['prompt' => 'Which equation has this graph?', 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . $equation . ')', 'tries' => 1, 'kind' => 'match',
                        'figure' => BcCalcFigures::limacon($a, $b, $sign, $fn), 'exact' => true];
            case 3:
                return self::typed('largest', "What is the largest value of r on the graph of $equation?", $a + $b);
            case 4:
                [$at, $value] = self::pick([['0', $a + ($fn === 'cos' ? $sign * $b : 0)], ['π/2', $a + ($fn === 'sin' ? $sign * $b : 0)], ['π', $a - ($fn === 'cos' ? $sign * $b : 0)], ['3π/2', $a - ($fn === 'sin' ? $sign * $b : 0)]]);
                return self::choices('value', "On the graph of $equation, what is r when θ = $at?", str_replace('-', '−', (string)$value), $value,
                    array_map(static fn(int $v): array => [str_replace('-', '−', (string)$v), $v], [$a + $b, $a - $b, $a, $b, -$b, $b - $a, 0, 2 * $a, -$a, $a + 2 * $b]));
            case 5:
                $directions = ['The positive x-axis', 'The negative x-axis', 'The positive y-axis', 'The negative y-axis'];
                $right = ($fn === 'cos' ? 0 : 2) + ($sign > 0 ? 0 : 1);
                $letter = chr(65 + $right);
                return ['prompt' => "The graph of $equation reaches farthest from the pole along which direction?", 'choices' => $directions, 'answer' => $letter,
                        'show' => $letter . ' (' . $directions[$right] . ')', 'tries' => 1, 'kind' => 'farthest'];
            case 6:
                $axes = ['The x-axis (the polar axis)', 'The y-axis (the line θ = π/2)', 'The line y = x', 'The line y = −x'];
                $right = $fn === 'cos' ? 0 : 1;
                $letter = chr(65 + $right);
                return ['prompt' => "The graph of $equation is symmetric about which line?", 'choices' => $axes, 'answer' => $letter, 'show' => $letter . ' (' . $axes[$right] . ')', 'tries' => 1, 'kind' => 'symmetry'];
            default:
                // Where an inner-loop limaçon or a cardioid passes through the pole: a + b f(θ) = 0 with a/b one of 1, 1/2.
                $b = 2 * self::r(1, 3);
                $a = self::pick([$b, intdiv($b, 2)]);
                $equation = self::limacon($a, $b, $sign, $fn);
                $value = ($sign > 0 ? '−' : '') . ($a === $b ? '1' : '1/2');
                $solutions = self::solve($fn === 'sin' ? 0 : 1, $value);
                $candidates = [];
                foreach ([120, 60, 180] as $ref) {
                    foreach (self::placements($ref) as $set) {
                        $candidates[] = [self::listed($set), self::sorted($set)];
                    }
                }
                foreach ([[0], [180], [360], [540], [0, 360], [180, 540]] as $set) {
                    $candidates[] = [self::listed($set), $set];
                }
                return self::choices('pole', "For which θ in [0, 2π) does the graph of $equation pass through the pole?", self::listed($solutions), self::sorted($solutions), $candidates);
        }
    }

    private static function gen_polar_meet(): ?array {
        $a = self::r(1, 4);
        // [one curve, the other, the function and value that setting them equal comes to]
        [$one, $two, $f, $value] = self::pick([
            ["r = $a", 'r = ' . 2 * $a . ' cos θ', 1, '1/2'],
            ["r = $a", 'r = ' . 2 * $a . ' sin θ', 0, '1/2'],
            ['r = √3', 'r = 2 cos θ', 1, '√3/2'],
            ['r = √3', 'r = 2 sin θ', 0, '√3/2'],
            ['r = √2', 'r = 2 cos θ', 1, '√2/2'],
            ['r = √2', 'r = 2 sin θ', 0, '√2/2'],
            ['r = 1 + cos θ', 'r = 3 cos θ', 1, '1/2'],
            ['r = 1 + sin θ', 'r = 3 sin θ', 0, '1/2'],
            ['r = 1 − cos θ', 'r = cos θ', 1, '1/2'],
            ['r = 1 − sin θ', 'r = sin θ', 0, '1/2'],
            ['r = 2 + 2 cos θ', 'r = 3', 1, '1/2'],
            ['r = 2 − 2 cos θ', 'r = 3', 1, '−1/2'],
            ['r = 2 + 2 sin θ', 'r = 1', 0, '−1/2'],
            ['r = 1 + 2 cos θ', 'r = 2', 1, '1/2'],
            ['r = 1 − 2 sin θ', 'r = 2', 0, '−1/2'],
            ['r = sin θ', 'r = cos θ', 2, '1'],
            ['r = sin θ', 'r = √3 cos θ', 2, '√3'],
            ['r = √3 sin θ', 'r = cos θ', 2, '√3/3'],
            ['r = 2 sin θ', 'r = 2 sin 2θ', 1, '1/2'],
        ]);
        $solutions = self::solve($f, $value);
        if (str_contains($two, '2θ')) {
            $solutions = [...$solutions, 0, self::HALF];       // sin θ = 2 sin θ cos θ also holds where sin θ = 0
        }
        if (self::r(1, 4) === 1) {
            return self::typed('count', "Set the two formulas for r equal. How many values of θ in [0, 2π) solve the equation?\n$one and $two", count($solutions));
        }
        $candidates = [];
        foreach ([60, 90, 120] as $ref) {
            foreach (self::placements($ref) as $set) {
                $candidates[] = [self::listed($set), self::sorted($set)];
                $candidates[] = [self::listed([...$set, 0, self::HALF]), self::sorted(array_values(array_unique([...$set, 0, self::HALF])))];
            }
        }
        if (self::toType()) {
            return self::typeAngles(self::NAMES[$f], "Set the two formulas for r equal. Which values of θ in [0, 2π) solve the equation?\n$one and $two", $solutions);
        }
        return self::choices(self::NAMES[$f], "Set the two formulas for r equal. Which values of θ in [0, 2π) solve the equation?\n$one and $two", self::listed($solutions), self::sorted($solutions), $candidates);
    }

    // ---- Calculus with polar curves ------------------------------------------------

    /** Numbers a slope can come to, as they are shown. */
    private const SLOPES = ['0' => 0.0, '1' => 1.0, '−1' => -1.0, '√3' => M_SQRT3, '−√3' => -M_SQRT3, '√3/3' => M_SQRT3 / 3, '−√3/3' => -M_SQRT3 / 3, '2' => 2.0, '−2' => -2.0, '1/2' => 0.5, '−1/2' => -0.5];

    private static function gen_polar_slope(): ?array {
        if (self::r(1, 5) === 1) {
            $formulas = [
                '(r′ sin θ + r cos θ)/(r′ cos θ − r sin θ)', '(r′ cos θ − r sin θ)/(r′ sin θ + r cos θ)', 'r′/r', '(r′ sin θ − r cos θ)/(r′ cos θ + r sin θ)', '(r sin θ)/(r cos θ)',
            ];
            $options = self::shuffled($formulas);
            $letter = chr(65 + (int)array_search($formulas[0], $options, true));
            return ['prompt' => 'For a polar curve r = f(θ), with r′ = dr/dθ, which is dy/dx?', 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . $formulas[0] . ')', 'tries' => 1, 'kind' => 'formula'];
        }
        $a = self::r(1, 4);
        // [the curve, r, r′], each a function of θ in radians
        $curves = [
            ["r = $a", static fn(float $t): float => $a, static fn(float $t): float => 0.0],
            ['r = ' . 2 * $a . ' cos θ', static fn(float $t): float => 2 * $a * cos($t), static fn(float $t): float => -2 * $a * sin($t)],
            ['r = ' . 2 * $a . ' sin θ', static fn(float $t): float => 2 * $a * sin($t), static fn(float $t): float => 2 * $a * cos($t)],
            ['r = 1 + cos θ', static fn(float $t): float => 1 + cos($t), static fn(float $t): float => -sin($t)],
            ['r = 1 + sin θ', static fn(float $t): float => 1 + sin($t), static fn(float $t): float => cos($t)],
            ['r = 1 − cos θ', static fn(float $t): float => 1 - cos($t), static fn(float $t): float => sin($t)],
            ['r = 1 − sin θ', static fn(float $t): float => 1 - sin($t), static fn(float $t): float => -cos($t)],
            ['r = 2 + cos θ', static fn(float $t): float => 2 + cos($t), static fn(float $t): float => -sin($t)],
            ['r = sin 2θ', static fn(float $t): float => sin(2 * $t), static fn(float $t): float => 2 * cos(2 * $t)],
        ];
        [$text, $r, $dr] = self::pick($curves);
        $ticks = self::pick([0, 60, 90, 120, 180, 240, 270, 360, 480, 540]);
        $t = $ticks * M_PI / self::HALF;
        $top = $dr($t) * sin($t) + $r($t) * cos($t);
        $bottom = $dr($t) * cos($t) - $r($t) * sin($t);
        if (abs($top) < 1e-9 && abs($bottom) < 1e-9) {
            return null;                // at the pole, where this formula says nothing
        }
        $right = null;
        if (abs($bottom) < 1e-9) {
            $right = 'Undefined (a vertical tangent)';
        } else {
            foreach (self::SLOPES as $shown => $value) {
                if (abs($top / $bottom - $value) < 1e-9) {
                    $right = (string)$shown;
                }
            }
        }
        if ($right === null) {
            return null;                // not a tidy slope: make another
        }
        $candidates = [['Undefined (a vertical tangent)', 'undefined']];
        foreach (self::SLOPES as $shown => $value) {
            $candidates[] = [(string)$shown, round($value, 6)];
        }
        return self::choices($right === 'Undefined (a vertical tangent)' ? 'vertical' : ($right === '0' ? 'horizontal' : 'slope'), "What is the slope dy/dx of $text at θ = " . self::ang($ticks) . '?',
            $right, $right === 'Undefined (a vertical tangent)' ? 'undefined' : round(self::SLOPES[$right], 6), $candidates);
    }

    /** $num/$den × π as it is shown: "6π", "3π/2", "π". */
    private static function piTimes(int $num, int $den): string {
        $g = self::gcd($num, $den);
        [$num, $den] = [intdiv($num, $g), intdiv($den, $g)];
        return ($num === 1 ? '' : (string)$num) . 'π' . ($den === 1 ? '' : '/' . $den);
    }

    private static function gen_polar_area(): ?array {
        $a = self::r(1, 4);
        // [what is asked, the area as a fraction of π, the limits and what is squared in the integral that gives it, r as a function, the limits as numbers]
        $regions = [
            ["inside the circle r = $a", [$a * $a, 1], 'from 0 to 2π', "($a)", static fn(float $t): float => $a, [0, 2 * M_PI]],
            ['inside the circle r = ' . 2 * $a . ' cos θ', [$a * $a, 1], 'from 0 to π', '(' . 2 * $a . ' cos θ)', static fn(float $t): float => 2 * $a * cos($t), [0, M_PI]],
            ['inside the circle r = ' . 2 * $a . ' sin θ', [$a * $a, 1], 'from 0 to π', '(' . 2 * $a . ' sin θ)', static fn(float $t): float => 2 * $a * sin($t), [0, M_PI]],
            ["inside the cardioid r = $a + $a cos θ", [3 * $a * $a, 2], 'from 0 to 2π', "($a + $a cos θ)", static fn(float $t): float => $a + $a * cos($t), [0, 2 * M_PI]],
            ["inside the cardioid r = $a − $a sin θ", [3 * $a * $a, 2], 'from 0 to 2π', "($a − $a sin θ)", static fn(float $t): float => $a - $a * sin($t), [0, 2 * M_PI]],
            ['inside the limaçon r = ' . 2 * $a . " + $a cos θ", [9 * $a * $a, 2], 'from 0 to 2π', '(' . 2 * $a . " + $a cos θ)", static fn(float $t): float => 2 * $a + $a * cos($t), [0, 2 * M_PI]],
            ['of one petal of the rose r = ' . 2 * $a . ' sin 2θ', [$a * $a, 2], 'from 0 to π/2', '(' . 2 * $a . ' sin 2θ)', static fn(float $t): float => 2 * $a * sin(2 * $t), [0, M_PI / 2]],
            ['of one petal of the rose r = ' . 2 * $a . ' cos 3θ', [$a * $a, 3], 'from −π/6 to π/6', '(' . 2 * $a . ' cos 3θ)', static fn(float $t): float => 2 * $a * cos(3 * $t), [-M_PI / 6, M_PI / 6]],
            ["of the sector of r = $a between θ = 0 and θ = π/3", [$a * $a, 6], 'from 0 to π/3', "($a)", static fn(float $t): float => $a, [0, M_PI / 3]],
            ["of the part of r = $a between θ = π/4 and θ = 3π/4", [$a * $a, 4], 'from π/4 to 3π/4', "($a)", static fn(float $t): float => $a, [M_PI / 4, 3 * M_PI / 4]],
        ];
        [$what, [$num, $den], $limits, $inside, $r, [$from, $to]] = self::pick($regions);
        if (self::r(1, 3) === 1) {
            // Which integral: the right one, and the usual slips (no ½, r not squared, the wrong limits). Each is worked
            // out, so that a slip which happens to give the right area for this curve is not offered as wrong.
            $integral = static function (callable $f, float $lo, float $hi): float {
                $sum = 0.0;
                for ($i = 0; $i < 2000; $i++) {
                    $sum += $f($lo + ($i + 0.5) * ($hi - $lo) / 2000);
                }
                return $sum * ($hi - $lo) / 2000;
            };
            $key = static fn(float $value): float => round($value, 3) + 0.0;
            $square = static fn(float $t): float => $r($t) ** 2;
            [$otherLimits, $otherFrom, $otherTo] = $limits === 'from 0 to 2π' ? ['from 0 to π', 0.0, M_PI] : ['from 0 to 2π', 0.0, 2 * M_PI];
            return self::choices('set up', "Which integral gives the area $what?", "½ ∫ $limits of {$inside}² dθ", $key(0.5 * $integral($square, $from, $to)), [
                ["∫ $limits of {$inside}² dθ", $key($integral($square, $from, $to))], ["½ ∫ $limits of $inside dθ", $key(0.5 * $integral($r, $from, $to))],
                ["½ ∫ $otherLimits of {$inside}² dθ", $key(0.5 * $integral($square, $otherFrom, $otherTo))], ["∫ $limits of $inside dθ", $key($integral($r, $from, $to))],
                ["2 ∫ $limits of {$inside}² dθ", $key(2 * $integral($square, $from, $to))], ["∫ $otherLimits of {$inside}² dθ", $key($integral($square, $otherFrom, $otherTo))],
            ]);
        }
        $candidates = [];
        foreach ([[2, 1], [1, 2], [4, 1], [1, 4], [3, 1], [1, 3], [3, 2], [2, 3], [3, 4], [6, 1]] as [$p, $q]) {
            $candidates[] = [self::piTimes($num * $p, $den * $q), round($num * $p / ($den * $q), 6)];
        }
        if (self::toType()) {
            return self::math('value', "What is the area $what?", ['type' => 'value', 'value' => M_PI * $num / $den], self::piTimes($num, $den), ['π', '/'], 'like 3π/2');
        }
        return self::choices('value', "What is the area $what?", self::piTimes($num, $den), round($num / $den, 6), $candidates);
    }

    private static function gen_polar_arc(): ?array {
        $a = self::r(1, 5);
        if (self::r(1, 4) === 1) {
            $formulas = ['∫ √(r² + (dr/dθ)²) dθ', '∫ √(1 + (dr/dθ)²) dθ', '½ ∫ r² dθ', '∫ √(r + dr/dθ) dθ', '∫ r dθ'];
            $options = self::shuffled($formulas);
            $letter = chr(65 + (int)array_search($formulas[0], $options, true));
            return ['prompt' => 'Which integral gives the length of a polar curve r = f(θ)?', 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . $formulas[0] . ')', 'tries' => 1, 'kind' => 'formula'];
        }
        // [what is asked, the length as [a fraction of π] or a whole number]
        [$what, $length] = self::pick([
            ["the whole circle r = $a", [2 * $a, 1]],
            ['the whole circle r = ' . 2 * $a . ' cos θ', [2 * $a, 1]],
            ['the whole circle r = ' . 2 * $a . ' sin θ', [2 * $a, 1]],
            ["r = $a from θ = 0 to θ = π/2", [$a, 2]],
            ["r = $a from θ = π/6 to θ = π/2", [$a, 3]],
            ['r = ' . 2 * $a . ' cos θ from θ = 0 to θ = π/2', [$a, 1]],
            ["the whole cardioid r = $a + $a cos θ", 8 * $a],
            ["the whole cardioid r = $a − $a sin θ", 8 * $a],
            ["the top half of the cardioid r = $a + $a cos θ (from θ = 0 to θ = π)", 4 * $a],
        ]);
        $text = is_array($length) ? self::piTimes($length[0], $length[1]) : (string)$length;
        $value = is_array($length) ? M_PI * $length[0] / $length[1] : (float)$length;
        $candidates = [];
        foreach ([[2 * $a, 1], [$a, 1], [$a, 2], [4 * $a, 1], [$a * $a, 1], [$a, 3], [3 * $a, 2], [$a, 4], [8 * $a, 1]] as [$p, $q]) {
            $candidates[] = [self::piTimes($p, $q), round(M_PI * $p / $q, 6)];
        }
        foreach ([8 * $a, 4 * $a, 2 * $a, 6 * $a, 16 * $a] as $n) {
            $candidates[] = [(string)$n, round((float)$n, 6)];
        }
        if (self::toType()) {
            return self::math(is_array($length) ? 'circle' : 'cardioid', "What is the length of $what?", ['type' => 'value', 'value' => $value], $text, ['π', '/'], 'like 3π/2 or 8');
        }
        return self::choices(is_array($length) ? 'circle' : 'cardioid', "What is the length of $what?", $text, round($value, 6), $candidates);
    }
}
