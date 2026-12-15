<?php
declare(strict_types=1);

/**
 * The focus and directrix of a parabola: three levels of the "Conic sections"
 * unit of "Hard Algebra II" (HardAlgebra2Puzzles), after a study guide of the
 * site owner's: from an equation to its features, from the features to an
 * equation (completing the square too), and the connections and applications
 * (y = a(x − h)² + k, the distance definition used directly, dishes and
 * arches).
 *
 * A parabola here is ['o' => 'v' (x is squared: a vertical axis) or 'h',
 * 'h' and 'k' => its vertex, 'c' => 4p], with h, k and p all counted in
 * QUARTERS (so 'c', which is 4p, is also p in quarters), which keeps every
 * focus and directrix a whole number of them.
 *
 * 'given' holds 't' (what kind of check the test makes) and the words of the
 * page it needs: 'eq' (an equation), 'focus' and 'vertex' ("(3, −2)"),
 * 'directrix' ("y = −6"), and so on. The test reads them back and checks
 * every answer by distances, never by the formulas used here.
 */
final class HardAlgebra2Parabolas {
    use HardAlgebra2Core;

    public const UNIT = 'conics';

    public const SKILLS = [
        'ha2_parabola_features' => ['title' => 'Parabolas: focus, directrix and the meaning of p',
            'trick' => 'x squared: the axis is vertical, (x − h)² = 4p(y − k), focus (h, k + p), directrix y = k − p. y squared: the axis is horizontal, (y − k)² = 4p(x − h), focus (h + p, k), directrix x = h − p. The coefficient is 4p, NOT p: divide it by 4. The sign of p gives the direction of opening, and the focal width (the length of the latus rectum) is |4p|. Every point of a parabola is equally far from the focus and from the directrix, and the vertex is halfway between them.'],
        'ha2_parabola_equations' => ['title' => 'Parabolas: writing the equation, and completing the square',
            'trick' => 'Find the vertex and p, the DIRECTED distance from the vertex to the focus. The directrix is on the other side of the vertex from the focus, so a directrix above or to the right means p is negative. Given the focus and the directrix, the vertex is halfway between them. The coefficient to write is 4p. For a general equation: divide by the coefficient of the square, complete the square (adding to BOTH sides), and factor the other side.'],
        'ha2_parabola_applications' => ['title' => 'Parabolas: y = a(x − h)² + k, distances, dishes and arches',
            'trick' => 'y = a(x − h)² + k has a = 1/(4p), so p = 1/(4a): a large |p| is a WIDE parabola. A point is on the parabola exactly when its distance to the focus equals its distance to the directrix. For a dish or an arch, put the vertex at the origin, write x² = 4py, and put in a point of the rim: HALF the width across, and the depth up (or the height down). The receiver or the bulb goes at the focus.'],
    ];

    public const LESSONS = [
        'ha2_parabola_features' => [
            ['Find the focus and the directrix of (x − 3)² = 12(y + 1)', ['x is squared, so the axis is vertical. The vertex is (3, −1).', 'The coefficient 12 is 4p, NOT p: p = 3. It is positive, so the parabola opens up.', 'The focus is p above the vertex: (3, −1 + 3). The directrix is p below it: y = −1 − 3.'], 'focus (3, 2), directrix y = −4'],
            ['Find the focus, the directrix and the focal width of (y + 4)² = −20(x − 2)', ['y is squared: the axis is horizontal (it is the line y = −4). The vertex is (2, −4).', '4p = −20, so p = −5: it opens LEFT.', 'Focus: (2 − 5, −4). Directrix: x = 2 − (−5) = 7. Focal width: |4p| = 20.'], 'focus (−3, −4), directrix x = 7, focal width 20'],
            ['A parabola has focus (−4, 1) and directrix x = 2. Find its vertex and which way it opens', ['The vertex is halfway between the focus and the directrix, on the line y = 1: x = (−4 + 2)/2 = −1.', 'A parabola opens away from its directrix and around its focus. The focus is to the left of the directrix.'], 'vertex (−1, 1); it opens left; its axis is y = 1'],
            ['Find the ends of the latus rectum of x² = 6y', ['4p = 6, so p = 3/2. The focus is (0, 3/2).', 'The latus rectum goes through the focus, across the axis, and is |4p| = 6 long: 3 to each side of the focus.'], '(−3, 3/2) and (3, 3/2)'],
        ],
        'ha2_parabola_equations' => [
            ['Write the equation of the parabola with vertex (1, −2) and directrix y = −6', ['The directrix is horizontal, so the axis is vertical: (x − h)² = 4p(y − k).', 'The directrix is 4 BELOW the vertex, so the focus is 4 above it: p = +4.', '4p = 16.'], '(x − 1)² = 16(y + 2)'],
            ['Find the equation of the parabola with focus (5, 2) and directrix x = −1', ['The vertex is halfway between them: x = (5 + (−1))/2 = 2, so it is (2, 2).', 'p is the directed distance from the vertex to the focus: 5 − 2 = 3. The axis is horizontal, so y is squared.'], '(y − 2)² = 12(x − 2)'],
            ['Put x² − 8x − 12y + 4 = 0 in standard form and find its focus', ['Keep the x terms on the left: x² − 8x = 12y − 4.', 'Complete the square, adding 16 to BOTH sides: (x − 4)² = 12y + 12 = 12(y + 1).', 'The vertex is (4, −1), and 4p = 12, so p = 3: the focus is 3 above the vertex.'], '(x − 4)² = 12(y + 1); focus (4, 2)'],
            ['Put 2x² + 12x − 8y + 10 = 0 in standard form', ['Divide by 2 first: x² + 6x − 4y + 5 = 0.', 'x² + 6x = 4y − 5. Add 9 to both sides: (x + 3)² = 4y + 4.'], '(x + 3)² = 4(y + 1): vertex (−3, −1), p = 1'],
        ],
        'ha2_parabola_applications' => [
            ['Find the focus and the directrix of y = (1/12)(x − 2)² − 4', ['a = 1/(4p), so 4p = 1/a = 12 and p = 3.', 'The vertex is (2, −4), and the parabola opens up.'], 'focus (2, −1), directrix y = −7'],
            ['Is (6, 3) on the parabola with focus (0, 3) and directrix y = −3?', ['Its distance to the focus: from (6, 3) to (0, 3) is 6.', 'Its distance to the directrix: from y = 3 straight down to y = −3 is 6.', 'The two are equal.'], 'yes'],
            ['A satellite dish is 12 ft wide and 3 ft deep. How far from its vertex is the focus?', ['Vertex at the origin, opening up: x² = 4py.', 'The rim is at (6, 3): HALF the width across, the depth up.', '36 = 4p · 3, so p = 3.'], '3 ft'],
            ['An arch is 24 ft wide and 18 ft high. With the vertex at the top, at the origin, find its equation', ['It opens down and passes through (12, −18).', '144 = 4p · (−18), so 4p = −8.'], 'x² = −8y (and p = −2: the focus is 2 ft below the top)'],
        ],
    ];

    public const BANKS = [
        'ha2_parabola_features' => [
            ['In the equation of a parabola, y is squared and x is not. Which way can the parabola open?', 'left or right', ['up or down', 'up only', 'right only', 'in any of the four directions']],
            ['Why is the vertex of a parabola halfway between the focus and the directrix?', 'It is a point of the parabola, so it is equally far from both, and it lies on the line through the focus perpendicular to the directrix', ['Because the focus is halfway between the vertex and the directrix', 'Because p is always positive', 'Because the latus rectum passes through the vertex', 'Because the directrix passes through the vertex']],
            ['Where is the focus of a parabola?', 'On the axis of symmetry, inside the bowl, |p| from the vertex', ['On the axis of symmetry, outside the bowl, |p| from the vertex', 'On the directrix', 'On the axis of symmetry, inside the bowl, |4p| from the vertex', 'At the vertex', 'On the parabola itself']],
            ['The directrix of a parabola is a line that is:', 'perpendicular to the axis of symmetry, and never meets the parabola', ['parallel to the axis of symmetry', 'perpendicular to the axis of symmetry, through the focus', 'tangent to the parabola at its vertex', 'perpendicular to the axis of symmetry, and crosses the parabola twice']],
            ['In (x − h)² = 4p(y − k), what does p measure?', 'The directed distance from the vertex to the focus', ['The distance from the focus to the directrix', 'The length of the latus rectum', 'The directed distance from the directrix to the focus', 'The directed distance from the focus to the vertex']],
            ['The latus rectum of a parabola is the chord that:', 'passes through the focus, perpendicular to the axis of symmetry', ['passes through the vertex, perpendicular to the axis of symmetry', 'passes through the focus, along the axis of symmetry', 'joins the focus to the directrix', 'joins the vertex to the focus']],
        ],
        'ha2_parabola_applications' => [
            ['Rays come into a parabolic dish parallel to its axis. Where are they reflected to?', 'the focus', ['the vertex', 'the directrix', 'the ends of the latus rectum', 'back out along the axis']],
            ['Two parabolas have the same vertex and the same axis, one with p = 3 and the other with p = −3. What is the same for both?', 'The vertex, the axis and the focal width', ['The focus and the directrix', 'The direction of opening and the focal width', 'Only the vertex', 'The vertex, the axis and the focus']],
            ['As |p| gets larger, the parabola x² = 4py:', 'gets wider, and its focus moves away from the vertex', ['gets narrower, and its focus moves away from the vertex', 'gets wider, and its focus moves toward the vertex', 'gets narrower, and its focus moves toward the vertex', 'keeps its shape, and only its directrix moves']],
            ['Two parabolas open upward from the same vertex, the first with p = 2 and the second with p = 8. Which is true of the second?', 'Its focus is 6 higher, its directrix is 6 lower, and it is wider', ['Its focus is 6 higher, its directrix is 6 higher, and it is wider', 'Its focus is 6 higher, its directrix is 6 lower, and it is narrower', 'Its focus and directrix are the same, and it is wider', 'Its focus is 6 lower, its directrix is 6 higher, and it is narrower']],
            ['A point (x, y) is equally far from the focus (0, p) and the directrix y = −p, so √(x² + (y − p)²) = |y + p|. Squared and simplified, that is:', 'x² = 4py', ['x² = 2py', 'y² = 4px', 'x² = −4py', 'x² = py', 'x² + y² = p²']],
            ['A bulb is to send out a beam of parallel rays from a parabolic reflector. Where must the bulb be?', 'At the focus', ['At the vertex', 'On the directrix', 'At an end of the latus rectum', 'Anywhere on the axis']],
        ],
    ];

    // ---- a parabola, and how its parts are written ---------------------------------------

    /** Values of 4p: p whole; p a whole number of halves; and a mix with a few quarters. */
    private const WHOLE = [4, 8, 12, 16, 20, 24, 28];
    private const HALVES = [2, 6, 10, 14];
    private const ANY = [4, 8, 12, 16, 20, 24, 28, 4, 8, 12, 16, 20, 2, 6, 10, 1, 3];

    private const OPPOSITE = ['up' => 'down', 'down' => 'up', 'left' => 'right', 'right' => 'left'];

    /** The parabola with vertex ($h, $k), whole numbers, and 4p = $c. */
    private static function par(string $o, int $h, int $k, int $c): array {
        return ['o' => $o, 'h' => 4 * $h, 'k' => 4 * $k, 'c' => $c];
    }

    /** A parabola with a whole-number vertex (at the origin one time in five, unless told) and 4p from $cs, either sign. */
    private static function random(array $cs, ?bool $origin = null): array {
        $origin ??= self::r(1, 5) === 1;
        return self::par(self::pick(['v', 'h']), $origin ? 0 : self::r(-7, 7), $origin ? 0 : self::r(-7, 7), self::pick($cs) * self::pick([1, -1]));
    }

    /** A parabola whose focus and directrix are whole numbers (its vertex may be a half). */
    private static function wholeFocus(): array {
        $g = self::pick([2, 4, 6, 8, 10, 12, 2, 4, 6, 8, 1, 3, 5]) * self::pick([1, -1]);      // from the directrix to the focus: 2p
        [$a, $b] = [self::r(-6, 6), self::r(-6, 6)];
        if (self::r(1, 4) === 1) {
            [$a, $b] = [0, 0];
        }
        return self::r(1, 2) === 1 ? ['o' => 'v', 'h' => 4 * $a, 'k' => 4 * $b - 2 * $g, 'c' => 2 * $g] : ['o' => 'h', 'h' => 4 * $a - 2 * $g, 'k' => 4 * $b, 'c' => 2 * $g];
    }

    /** A number of quarters: "3", "−5/2", "1/4". */
    private static function q(int $quarters): string {
        return self::frac($quarters, 4);
    }

    /** The point, its coordinates given in quarters: "(3, −5/2)". */
    private static function pt(int $x, int $y): string {
        return '(' . self::q($x) . ', ' . self::q($y) . ')';
    }

    private static function isOrigin(array $P): bool {
        return $P['h'] === 0 && $P['k'] === 0;
    }

    private static function flip(array $P): array {
        return ['o' => $P['o'] === 'v' ? 'h' : 'v'] + $P;
    }

    /** The equation in standard form: "(x − 3)² = 12(y + 1)", "y² = −6x". The vertex must be whole numbers. $coef: the coefficient, written, in place of 4p. */
    private static function eq(array $P, ?string $coef = null): string {
        [$sv, $s, $lv, $l] = $P['o'] === 'v' ? ['x', $P['h'], 'y', $P['k']] : ['y', $P['k'], 'x', $P['h']];
        $left = ($s === 0 ? $sv : self::factor(intdiv($s, 4), $sv)) . '²';
        $c = $P['c'];
        if ($l === 0) {
            return "$left = " . ($coef ?? self::coef($c)) . $lv;
        }
        $f = self::factor(intdiv($l, 4), $lv);
        if ($coef === null && abs($c) === 1) {
            return "$left = " . ($c === 1 ? trim($f, '()') : '−' . $f);
        }
        return "$left = " . ($coef ?? self::m($c)) . $f;
    }

    /** The point of the axis at $t (in quarters) along it. */
    private static function along(array $P, int $t): string {
        return $P['o'] === 'v' ? self::pt($P['h'], $t) : self::pt($t, $P['k']);
    }

    /** The line across the axis at $t (in quarters) along it: "y = 3" for a vertical axis. */
    private static function across(array $P, int $t): string {
        return ($P['o'] === 'v' ? 'y = ' : 'x = ') . self::q($t);
    }

    /** How far along its axis the vertex is, in quarters. */
    private static function at(array $P): int {
        return $P['o'] === 'v' ? $P['k'] : $P['h'];
    }

    /** The ends of the latus rectum, were it $half × |p| to each side of the axis and $up × p from the vertex (2 and 1 in truth). */
    private static function ends(array $P, int $half = 2, int $up = 1): string {
        [$s, $t] = [$half * abs($P['c']), $up * $P['c']];
        return $P['o'] === 'v' ? self::pt($P['h'] - $s, $P['k'] + $t) . ' and ' . self::pt($P['h'] + $s, $P['k'] + $t)
                               : self::pt($P['h'] + $t, $P['k'] - $s) . ' and ' . self::pt($P['h'] + $t, $P['k'] + $s);
    }

    /** The features of a parabola, written. */
    private static function feat(array $P): array {
        $v = $P['o'] === 'v';
        $c = $P['c'];
        return [
            'vertex' => self::pt($P['h'], $P['k']),
            'focus' => self::along($P, self::at($P) + $c),
            'directrix' => self::across($P, self::at($P) - $c),
            'axis' => $v ? 'x = ' . self::q($P['h']) : 'y = ' . self::q($P['k']),
            'opens' => $v ? ($c > 0 ? 'up' : 'down') : ($c > 0 ? 'right' : 'left'),
            'both' => 'focus ' . self::along($P, self::at($P) + $c) . ', directrix ' . self::across($P, self::at($P) - $c),
        ];
    }

    /**
     * The parabolas that the usual mistakes in READING an equation lead to: the coefficient taken for p, the wrong
     * sign of p, the wrong axis, the signs of h and k not changed. [the commonest three, the others].
     */
    private static function misread(array $P): array {
        $c = $P['c'];
        $f = self::flip($P);
        return [
            [['c' => 4 * $c] + $P, ['c' => -$c] + $P, $f],
            [['c' => -$c] + $f, ['c' => 4 * $c] + $f, ['h' => -$P['h'], 'k' => -$P['k']] + $P, ['h' => -$P['h'], 'k' => -$P['k'], 'c' => 4 * $c] + $P,
             ['h' => $P['k'], 'k' => $P['h']] + $P, ['c' => -4 * $c] + $P, ['c' => 2 * $c] + $P, ['h' => -$P['h']] + $P, ['k' => -$P['k']] + $P],
        ];
    }

    /** One feature of each of those parabolas: [the commonest three, the others]. */
    private static function misreadAs(array $P, string $what): array {
        return array_map(static fn(array $list): array => array_map(static fn(array $Q): string => self::feat($Q)[$what], $list), self::misread($P));
    }

    /**
     * The equations that the usual mistakes in WRITING one lead to: p (or 16p) where 4p belongs, the wrong sign of p,
     * the wrong letter squared, h and k swapped or with the wrong signs. [the commonest three, the others].
     */
    private static function miswritten(array $P): array {
        $c = $P['c'];
        $f = self::flip($P);
        $small = $c % 4 === 0 ? intdiv($c, 4) : 4 * $c;
        $half = $c % 2 === 0 ? intdiv($c, 2) : 2 * $c;
        $eq = static fn(array $Q): string => self::eq($Q);
        return [
            array_map($eq, [['c' => $small] + $P, ['c' => -$c] + $P, $f]),
            array_map($eq, [['c' => -$c] + $f, ['h' => $P['k'], 'k' => $P['h']] + $P, ['h' => -$P['h'], 'k' => -$P['k']] + $P, ['c' => $small] + $f, ['c' => -$small] + $P, ['c' => $half] + $P,
                            ['h' => -$P['h']] + $P, ['k' => -$P['k']] + $P]),
        ];
    }

    /** A sum of terms [[coefficient, what it multiplies], ...]: "x² − 8x − 12y + 4". */
    private static function sum(array $terms): string {
        $text = '';
        foreach ($terms as [$c, $v]) {
            if ($c === 0) {
                continue;
            }
            $body = (abs($c) === 1 && $v !== '' ? '' : (string)abs($c)) . $v;
            $text .= $text === '' ? ($c < 0 ? '−' : '') . $body : ($c < 0 ? ' − ' : ' + ') . $body;
        }
        return $text === '' ? '0' : $text;
    }

    /** The parabola multiplied out, and by $lead: "2x² + 12x − 8y + 10 = 0", or, $split, "x² − 6x = 8y + 7". */
    private static function general(array $P, int $lead, bool $split): string {
        [$sv, $s, $lv, $l] = $P['o'] === 'v' ? ['x', intdiv($P['h'], 4), 'y', intdiv($P['k'], 4)] : ['y', intdiv($P['k'], 4), 'x', intdiv($P['h'], 4)];
        $c = $P['c'];
        $const = $lead * ($s * $s + $c * $l);
        if ($split) {
            return self::sum([[$lead, $sv . '²'], [-2 * $s * $lead, $sv]]) . ' = ' . self::sum([[$c * $lead, $lv], [-$const, '']]);
        }
        return self::sum([[$lead, $sv . '²'], [-2 * $s * $lead, $sv], [-$c * $lead, $lv], [$const, '']]) . ' = 0';
    }

    /** y = a(x − h)² + k for a parabola with a vertical axis, a = 1/(4p): "y = (1/12)(x − 2)² − 4". $a: something else written for a. */
    private static function aForm(array $P, ?string $a = null): string {
        $c = $P['c'];
        $a ??= ($c < 0 ? '−' : '') . (abs($c) === 1 ? '' : '(1/' . abs($c) . ')');
        $k = intdiv($P['k'], 4);
        return "y = $a" . ($P['h'] === 0 ? 'x' : self::factor(intdiv($P['h'], 4))) . '²' . ($k === 0 ? '' : ($k < 0 ? ' − ' : ' + ') . abs($k));
    }

    // ---- level 1: from the equation (or the focus and directrix) to the features -------------

    private static function gen_parabola_features(): ?array {
        $kind = self::r(1, 20);
        if ($kind >= 18) {
            return self::bank('ha2_parabola_features');
        }
        if ($kind <= 9) {
            // From an equation in standard form.
            $P = self::random(self::ANY, $kind === 2 ? false : null);
            [$E, $f, $c] = [self::eq($P), self::feat($P), $P['c']];
            $given = static fn(string $ask): array => ['t' => 'feature', 'eq' => $E, 'ask' => $ask];
            if ($kind === 1) {
                return self::typed('p from the equation' . ($c % 4 === 0 ? '' : ', a fraction'), "For the parabola $E, what is p (the directed distance from the vertex to the focus)?",
                    $c / 4, self::q($c), $given('p'), ['/'], 'like −3 or 3/2');
            }
            if ($kind === 2) {
                [$h, $k] = [$P['h'], $P['k']];
                return self::mc('vertex', "What is the vertex of the parabola $E?", $f['vertex'],
                    [self::pt(-$h, -$k), self::pt($k, $h), self::pt(-$h, $k), self::pt($h, -$k), self::pt(-$k, -$h), $f['focus']], $given('vertex'));
            }
            if ($kind <= 4) {
                [$must, $rest] = self::misreadAs($P, 'focus');
                return self::mcFirst('focus', "What is the focus of the parabola $E?", $f['focus'], $must, [...$rest, $f['vertex']], $given('focus'));
            }
            if ($kind <= 6) {
                [$must, $rest] = self::misreadAs($P, 'directrix');
                return self::mcFirst('directrix', "What is the directrix of the parabola $E?", $f['directrix'], $must, $rest, $given('directrix'));
            }
            if ($kind === 7) {
                $other = $P['o'] === 'v' ? 'y = ' . self::q($P['k']) : 'x = ' . self::q($P['h']);
                return self::mcFirst('axis of symmetry', "What is the axis of symmetry of the parabola $E?", $f['axis'], [$other, $f['directrix']],
                    [...array_merge(...self::misreadAs($P, 'axis')), self::feat(self::flip($P))['directrix'], self::across($P, self::at($P) + $c)], $given('axis'));
            }
            if ($kind === 8) {
                $alt = $c % 4 === 0 ? intdiv(abs($c), 4) : 4 * abs($c);
                $say = static fn(string $dir, int $width): string => "opens $dir; focal width $width";
                $side = self::feat(self::flip($P))['opens'];
                $all = [];
                foreach (['up', 'down', 'left', 'right'] as $dir) {
                    array_push($all, $say($dir, abs($c)), $say($dir, $alt));
                }
                return self::mcFirst('opening and focal width', "Which way does the parabola $E open, and what is its focal width (the length of its latus rectum)?", $say($f['opens'], abs($c)),
                    [$say(self::OPPOSITE[$f['opens']], abs($c)), $say($f['opens'], $alt), $say($side, abs($c))], $all, $given('opening and width'));
            }
            // the ends of the latus rectum
            $F = self::flip($P);
            return self::mcFirst('ends of the latus rectum', "What are the endpoints of the latus rectum (the chord through the focus, perpendicular to the axis) of the parabola $E?", self::ends($P),
                [self::ends($P, 1), self::ends($P, 2, 0), self::ends($F)], [self::ends($P, 4), self::ends(['c' => -$c] + $P), self::ends($F, 1), self::ends(['c' => -$c] + $F), self::ends($P, 1, 0)], $given('ends'));
        }
        if ($kind === 10) {
            // The focal width: from the equation, or from the focus and the directrix.
            if (self::r(1, 2) === 1) {
                $P = self::random(self::ANY);
                $E = self::eq($P);
                return self::whole('focal width from the equation', "What is the focal width (the length of the latus rectum) of the parabola $E?", abs($P['c']), ['t' => 'feature', 'eq' => $E, 'ask' => 'width']);
            }
            $P = self::wholeFocus();
            $f = self::feat($P);
            return self::whole('focal width from the focus and the directrix', "A parabola has focus {$f['focus']} and directrix {$f['directrix']}. What is its focal width (the length of its latus rectum)?", abs($P['c']),
                ['t' => 'geometry', 'focus' => $f['focus'], 'directrix' => $f['directrix'], 'ask' => 'width']);
        }
        if ($kind <= 12) {
            // The focus and the directrix are given.
            $P = self::wholeFocus();
            $f = self::feat($P);
            [$t, $c] = [self::at($P), $P['c']];
            $given = ['t' => 'geometry', 'focus' => $f['focus'], 'directrix' => $f['directrix']];
            $intro = "A parabola has focus {$f['focus']} and directrix {$f['directrix']}.";
            if ($kind === 11) {
                return self::mc('vertex from the focus and the directrix', "$intro Where is its vertex?", $f['vertex'],
                    [self::along($P, $t - $c), self::along($P, $c), self::along($P, 2 * $t), self::along($P, $t - 3 * $c), self::pt($P['k'], $P['h']), self::along($P, -$t), self::along($P, -$c)], $given + ['ask' => 'vertex']);
            }
            $say = static fn(string $dir, string $axis): string => "opens $dir; axis $axis";
            $otherAxis = self::across($P, $t);
            $all = [];
            foreach (['up', 'down', 'left', 'right'] as $dir) {
                array_push($all, $say($dir, $f['axis']), $say($dir, $otherAxis));
            }
            return self::mcFirst('opening and axis from the focus and the directrix', "$intro Which way does it open, and what is its axis of symmetry?", $say($f['opens'], $f['axis']),
                [$say(self::OPPOSITE[$f['opens']], $f['axis']), $say($f['opens'], $otherAxis)], $all, $given + ['ask' => 'opening and axis']);
        }
        if ($kind <= 15) {
            // The vertex and one of the two are given.
            $P = self::random([...self::WHOLE, ...self::WHOLE, 2, 6, 10]);
            $f = self::feat($P);
            [$t, $c] = [self::at($P), $P['c']];
            $F = self::flip($P);
            if ($kind === 13) {
                return self::mc('directrix from the vertex and the focus', "The vertex of a parabola is {$f['vertex']} and its focus is {$f['focus']}. What is its directrix?", $f['directrix'],
                    [self::across($P, $t + 2 * $c), self::across($P, $t), self::across($P, -$c), self::across($P, $c), self::across($F, self::at($F) - $c), self::across($F, self::at($F) + $c), self::across($P, -($t - $c))],
                    ['t' => 'geometry', 'vertex' => $f['vertex'], 'focus' => $f['focus'], 'ask' => 'directrix']);
            }
            if ($kind === 14) {
                return self::mc('focus from the vertex and the directrix', "The vertex of a parabola is {$f['vertex']} and its directrix is {$f['directrix']}. Where is its focus?", $f['focus'],
                    [self::along($P, $t - $c), self::along($P, $t - 2 * $c), self::along($P, $c), self::along($P, -$c), self::along($F, self::at($F) + $c), self::along($F, self::at($F) - $c), self::along($P, $t + 2 * $c)],
                    ['t' => 'geometry', 'vertex' => $f['vertex'], 'directrix' => $f['directrix'], 'ask' => 'focus']);
            }
            $from = self::pick(['focus', 'directrix']);
            return self::typed("p from the vertex and the $from", "The vertex of a parabola is {$f['vertex']} and its $from is {$f[$from]}. What is p (the directed distance from the vertex to the focus)?",
                $c / 4, self::q($c), ['t' => 'geometry', 'vertex' => $f['vertex'], $from => $f[$from], 'ask' => 'p'], ['/'], 'like −3 or 3/2');
        }
        if ($kind === 16) {
            // A vertex and a focal width leave two places for the focus.
            $P = self::random([4, 8, 12, 16, 20, 24, 28, 32, 36, 40]);
            $P['c'] = abs($P['c']);
            [$t, $c, $F] = [self::at($P), $P['c'], self::flip($P)];
            $two = static fn(array $Q, int $d): string => self::along($Q, self::at($Q) + $d) . ' or ' . self::along($Q, self::at($Q) - $d);
            $axis = $P['o'] === 'v' ? 'vertical' : 'horizontal';
            $vertex = self::feat($P)['vertex'];
            return self::mcFirst('two places for the focus', "A parabola with a $axis axis has vertex $vertex and focal width $c. Where can its focus be?", $two($P, $c),
                [$two($P, 4 * $c), $two($F, $c), $two($P, 2 * $c)], [$two($F, 4 * $c), $two($F, 2 * $c), $two($P, intdiv($c, 2))], ['t' => 'two foci', 'vertex' => $vertex, 'axis' => $axis, 'width' => $c]);
        }
        // The definition, in numbers.
        $g = self::r(2, 16);
        $which = self::r(1, 3);
        if ($which === 1) {
            $n = intdiv($g + 1, 2) + self::r(1, 12);
            return self::whole('definition: the distance to the directrix', "The focus of a parabola is $g units from its directrix. A point P of the parabola is $n units from the focus. How far is P from the directrix?", $n,
                ['t' => 'definition', 'gap' => $g, 'n' => $n, 'ask' => 'point']);
        }
        if ($which === 2) {
            return self::typed('definition: the vertex is halfway', "The focus of a parabola is $g units from its directrix. How far is its vertex from its focus?", $g / 2, self::frac($g, 2),
                ['t' => 'definition', 'gap' => $g, 'ask' => 'vertex'], ['/'], 'like 4 or 7/2');
        }
        return self::whole('definition: from the focus to the directrix', "The vertex of a parabola is $g units from its focus. How far is its focus from its directrix?", 2 * $g, ['t' => 'definition', 'gap' => 2 * $g, 'ask' => 'gap', 'n' => $g]);
    }

    // ---- level 2: writing the equation ------------------------------------------------------

    /** $letter with $n added: "k + 6", "h − 8". */
    private static function plus(string $letter, int $n): string {
        return $letter . ($n < 0 ? ' − ' : ' + ') . abs($n);
    }

    /** A parabola with vertex (h, k), in letters, and 4p = $c: "(x − h)² = 24(y − k)" ($sign −1: "(x + h)² = 24(y + k)"). */
    private static function letterEq(string $o, int $c, int $sign = 1): string {
        $s = $sign > 0 ? '−' : '+';
        [$sq, $lin] = $o === 'v' ? ["(x $s h)", "(y $s k)"] : ["(y $s k)", "(x $s h)"];
        return "{$sq}² = " . self::m($c) . $lin;
    }

    private static function gen_parabola_equations(): ?array {
        $kind = self::r(1, 20);
        if ($kind <= 6) {
            // From two of: the vertex, the focus, the directrix.
            $from = [1 => ['vertex', 'focus'], 2 => ['vertex', 'focus'], 3 => ['vertex', 'directrix'], 4 => ['vertex', 'directrix'], 5 => ['focus', 'directrix'], 6 => ['focus', 'directrix']][$kind];
            $P = self::random($kind <= 2 ? [...self::WHOLE, ...self::WHOLE, ...self::HALVES] : [...self::WHOLE, ...self::WHOLE, 2, 6]);
            $f = self::feat($P);
            [$must, $rest] = self::miswritten($P);
            return self::mcFirst("from the {$from[0]} and the {$from[1]}" . ($P['c'] % 4 === 0 ? '' : ', p a fraction'),
                "Which is the equation of the parabola with {$from[0]} {$f[$from[0]]} and {$from[1]} {$f[$from[1]]}?", self::eq($P), $must, $rest,
                ['t' => 'equation', $from[0] => $f[$from[0]], $from[1] => $f[$from[1]]]);
        }
        if ($kind === 7) {
            // The same, with the vertex in letters.
            $o = self::pick(['v', 'h']);
            $p = self::r(2, 10) * self::pick([1, -1]);
            $moving = $o === 'v' ? 'k' : 'h';
            $point = static fn(int $d): string => $o === 'v' ? "(h, " . self::plus('k', $d) . ')' : '(' . self::plus('h', $d) . ', k)';
            $line = static fn(int $d): string => ($o === 'v' ? 'y = ' : 'x = ') . self::plus($moving, $d);
            $from = self::pick([['vertex', 'focus'], ['vertex', 'directrix'], ['focus', 'directrix']]);
            $text = ['vertex' => '(h, k)', 'focus' => $point($p), 'directrix' => $line(-$p)];
            $other = $o === 'v' ? 'h' : 'v';
            $c = 4 * $p;
            return self::mcFirst("in letters, from the {$from[0]} and the {$from[1]}", "Which is the equation of the parabola with {$from[0]} {$text[$from[0]]} and {$from[1]} {$text[$from[1]]}?", self::letterEq($o, $c),
                [self::letterEq($o, $p), self::letterEq($o, -$c), self::letterEq($other, $c)], [self::letterEq($other, -$c), self::letterEq($o, $c, -1), self::letterEq($o, 2 * $c), self::letterEq($o, -$p), self::letterEq($o, 2 * $p)],
                ['t' => 'equation', 'letters' => true, $from[0] => $text[$from[0]], $from[1] => $text[$from[1]]]);
        }
        if ($kind === 8) {
            $P = self::random(self::ANY);
            $f = self::feat($P);
            $width = abs($P['c']);
            [$must, $rest] = self::miswritten($P);
            return self::mcFirst('from the vertex, the direction and the focal width', "A parabola has vertex {$f['vertex']}, opens {$f['opens']}, and has focal width $width. Which is its equation?", self::eq($P), $must, $rest,
                ['t' => 'width', 'vertex' => $f['vertex'], 'opens' => $f['opens'], 'width' => $width]);
        }
        if ($kind === 9) {
            // Vertex at the origin, and one point: m² = 4p · n.
            $m = self::r(2, 12);
            $n = self::pick(array_values(array_filter(range(1, 36), static fn(int $d): bool => ($m * $m) % $d === 0 && intdiv($m * $m, $d) <= 36)));
            $s = self::pick([1, -1]);
            $P = self::par(self::pick(['v', 'h']), 0, 0, $s * intdiv($m * $m, $n));
            $m *= self::pick([1, -1]);
            $point = $P['o'] === 'v' ? self::pt(4 * $m, 4 * $s * $n) : self::pt(4 * $s * $n, 4 * $m);
            $axis = $P['o'] === 'v' ? 'y' : 'x';
            [$must, $rest] = self::miswritten($P);
            $ratio = abs($m) % $n === 0 ? [self::eq(['c' => $s * intdiv(abs($m), $n)] + $P)] : [];            // m = 4p · n, the square forgotten
            return self::mcFirst('from the vertex at the origin and a point', "A parabola has its vertex at the origin and the $axis-axis as its axis of symmetry, and it passes through $point. Which is its equation?", self::eq($P),
                $must, [...$rest, ...$ratio, self::eq(['c' => 4 * $P['c']] + $P), self::eq(['c' => $s * $n] + $P)], ['t' => 'through', 'point' => $point, 'axis' => $axis]);
        }
        // A general equation: the square is to be completed.
        $P = self::random(self::ANY, false);
        if (($P['o'] === 'v' ? $P['h'] : $P['k']) === 0) {
            return null;                        // nothing to complete
        }
        $lead = self::pick([1, 1, 1, 2, 3, 4]);
        $G = self::general($P, $lead, self::r(1, 4) === 1);
        $f = self::feat($P);
        $c = $P['c'];
        $ask = [10 => 'standard', 11 => 'standard', 12 => 'standard', 13 => 'vertex', 14 => 'focus', 15 => 'focus', 16 => 'directrix', 17 => 'directrix', 18 => 'axis', 19 => 'p', 20 => 'opens'][$kind];
        $name = "general form: $ask" . ($lead > 1 ? ', a coefficient to divide out' : '');
        $given = ['t' => 'general', 'general' => $G, 'ask' => $ask];
        $signSlip = $P['o'] === 'v' ? ['h' => -$P['h']] + $P : ['k' => -$P['k']] + $P;        // (x + 4)² for (x − 4)²
        if ($ask === 'standard') {
            [$must, $rest] = self::miswritten($P);
            return self::mcFirst($name, "Which is the standard form of the parabola $G?", self::eq($P), [self::eq($signSlip), $must[1]],
                [$must[0], $must[2], ...$rest, self::eq(['c' => -$c] + $signSlip), ...($lead > 1 ? [self::eq(['c' => $c * $lead] + $P)] : [])], $given);
        }
        if ($ask === 'vertex') {
            [$h, $k] = [$P['h'], $P['k']];
            return self::mc($name, "Complete the square: what is the vertex of the parabola $G?", $f['vertex'],
                [self::pt(-$h, -$k), self::pt($k, $h), self::pt(-$h, $k), self::pt($h, -$k), $f['focus'], self::pt(-$k, -$h)], $given);
        }
        if ($ask === 'p') {
            return self::typed($name, "Complete the square: for the parabola $G, what is p (the directed distance from the vertex to the focus)?", $c / 4, self::q($c), $given, ['/'], 'like −3 or 3/2');
        }
        if ($ask === 'opens') {
            return self::fixed($name, "Without completing the square: which way does the parabola $G open?", ['up', 'down', 'left', 'right', 'It cannot be told without completing the square'],
                (int)array_search($f['opens'], ['up', 'down', 'left', 'right'], true), $given);
        }
        [$must, $rest] = self::misreadAs($P, $ask);
        $slip = self::feat($signSlip)[$ask];
        if ($ask === 'axis') {
            $must = [$P['o'] === 'v' ? 'y = ' . self::q($P['k']) : 'x = ' . self::q($P['h']), $slip];
        }
        return self::mcFirst($name, "Complete the square: what is the " . ($ask === 'axis' ? 'axis of symmetry' : $ask) . " of the parabola $G?", $f[$ask], $must,
            [...$rest, $slip, self::feat(['c' => -$c] + $signSlip)[$ask], ...($ask === 'axis' ? [$f['directrix']] : ($ask === 'focus' ? [$f['vertex']] : []))], $given);
    }

    // ---- level 3: connections and applications -------------------------------------------------

    /** "√(x² + (y − 2)²) = |y + 2|": equally far from the focus ($a, $b) and the line $var = $d. Without the root if not $root. */
    private static function distanceEq(int $a, int $b, string $var, int $d, bool $root = true): string {
        $sq = static fn(string $v, int $n): string => ($n === 0 ? $v : self::factor($n, $v)) . '²';
        $inside = $sq('x', $a) . ' + ' . $sq('y', $b);
        return ($root ? "√($inside)" : $inside) . ' = |' . self::poly([1, -$d], $var) . '|';
    }

    private static function gen_parabola_applications(): ?array {
        $kind = self::r(1, 22);
        if ($kind >= 21) {
            return self::bank('ha2_parabola_applications');
        }
        $unit = self::pick(['ft', 'cm', 'm']);
        switch ($kind) {
            case 1:
                // y = a(x − h)² + k: p from a.
                if (self::r(1, 3) === 1) {
                    $a = self::r(2, 6) * self::pick([1, -1]);
                    $E = self::aForm(self::par('v', self::r(-6, 6), self::r(-6, 6), 1), self::m($a));
                    return self::typed('p when a is a whole number', "For the parabola $E, what is p (the directed distance from the vertex to the focus)?", 1 / (4 * $a), self::frac(1, 4 * $a),
                        ['t' => 'feature', 'eq' => $E, 'ask' => 'p'], ['/'], 'like −1/12');
                }
                $P = ['o' => 'v'] + self::random(self::ANY);
                $E = self::aForm($P);
                return self::typed('p from a', "For the parabola $E, what is p (the directed distance from the vertex to the focus)?", $P['c'] / 4, self::q($P['c']), ['t' => 'feature', 'eq' => $E, 'ask' => 'p'], ['/'], 'like −3 or 3/2');
            case 2:
            case 3:
                $P = ['o' => 'v'] + self::random([...self::WHOLE, ...self::WHOLE, 2, 6, 10, 1]);
                $E = self::aForm($P);
                $ask = $kind === 2 ? 'focus' : 'directrix';
                [$t, $c] = [$P['k'], $P['c']];
                $off = $c % 4 === 0 ? intdiv($c, 4) : 2 * $c;                      // divided by 4 twice (or only by 2)
                $extra = $ask === 'focus' ? [self::along($P, $t + $off)] : [self::across($P, $t - $off)];
                [$must, $rest] = self::misreadAs($P, $ask);
                return self::mcFirst("$ask from a", "What is the $ask of the parabola $E?", self::feat($P)[$ask], [$must[0], $must[1]], [$must[2], ...$rest, ...$extra, ...($ask === 'focus' ? [self::feat($P)['vertex']] : [])],
                    ['t' => 'feature', 'eq' => $E, 'ask' => $ask]);
            case 4:
                $P = ['o' => 'v'] + self::random([...self::WHOLE, ...self::HALVES]);
                $form = self::aForm($P, 'a');
                $from = self::pick(['focus', 'directrix']);
                $where = self::feat($P)[$from];
                return self::typed("a from the $from", "Find a in $form if the $from of the parabola is $where.", 1 / $P['c'], self::frac(1, $P['c']), ['t' => 'find a', 'form' => $form, $from => $where], ['/'], 'like −1/12');
            case 5:
                // Which is wider: by p.
                [$c1, $c2] = self::shuffled([4, 8, 12, 16, 20, 24, 2, 6, 1]);
                $standard = self::r(1, 2) === 1;
                $o = $standard ? self::pick(['v', 'h']) : 'v';
                [$A, $B] = [self::par($o, 0, 0, $c1), self::par($o, 0, 0, $c2)];
                [$e1, $e2] = $standard ? [self::eq($A), self::eq($B)] : [self::aForm($A), self::aForm($B)];
                $say = static fn(bool $second, array $x, array $y): string => 'The ' . ($second ? 'second' : 'first') . ': p = ' . self::frac($x[0], $x[1]) . ' and p = ' . self::frac($y[0], $y[1]);
                $pairs = [[[$c1, 1], [$c2, 1]], [[1, $c1], [1, $c2]], [[4 * $c1, 1], [4 * $c2, 1]]];
                $right = [[$c1, 4], [$c2, 4]];
                $wrong = [];
                foreach ($pairs as [$x, $y]) {
                    array_push($wrong, $say(true, $x, $y), $say(false, $x, $y));
                }
                return self::mcFirst('which is wider, ' . ($standard ? 'standard form' : 'from a'), "Which parabola is wider, $e1 or $e2? (Each answer gives p for the first and then for the second.)", $say($c2 > $c1, ...$right),
                    [$say($c2 < $c1, ...$right), $say($c2 > $c1, ...$pairs[0])], $wrong, ['t' => 'wider', 'eqs' => [$e1, $e2]]);
            case 6:
                // Two parabolas from one vertex.
                $which = self::r(1, 4);
                if ($which === 1) {
                    $p = self::r(1, 9);
                    $ask = self::pick(['foci', 'directrices']);
                    return self::whole("two parabolas, opposite p: $ask", "Two parabolas have the same vertex and the same axis, one with p = $p and the other with p = −$p. How far apart are their $ask?", 2 * $p,
                        ['t' => 'two', 'p' => [$p, -$p], 'ask' => $ask]);
                }
                $p1 = self::r(1, 6);
                $dir = self::pick(['upward', 'to the right']);
                if ($which === 2) {
                    $times = self::r(2, 5);
                    $p2 = $p1 * $times;
                    return self::whole('two parabolas: focal widths', "Two parabolas have the same vertex and both open $dir. The first has p = $p1 and the second has p = $p2. How many times as long as the first one's latus rectum is the second one's?", $times,
                        ['t' => 'two', 'p' => [$p1, $p2], 'ask' => 'ratio']);
                }
                $p2 = $p1 + self::r(1, 9);
                $ask = $which === 3 ? 'foci' : 'directrices';
                return self::whole("two parabolas: $ask", "Two parabolas have the same vertex and both open $dir. One has p = $p1 and the other has p = $p2. How far apart are their $ask?", $p2 - $p1, ['t' => 'two', 'p' => [$p1, $p2], 'ask' => $ask]);
            case 7:
            case 8:
            case 9:
                // Is the point on the parabola? Its two distances, with whole numbers.
                [$u, $v, $w] = self::pick([[3, 4, 5], [4, 3, 5], [6, 8, 10], [8, 6, 10], [5, 12, 13], [12, 5, 13], [6, 0, 6], [8, 0, 8], [4, 0, 4], [10, 0, 10]]);
                [$u, $v] = [$u * self::pick([1, -1]), $v * self::pick([1, -1])];
                [$a, $b] = [self::r(-5, 5), self::r(-5, 5)];
                $on = self::r(1, 2) === 1;
                $toLine = $on ? $w : $w + self::pick([-2, -1, 1, 2, 3]);
                $d = $b + $v - self::pick([1, -1]) * $toLine;               // the directrix: $toLine from the point
                if ($d === $b || $toLine <= 0) {
                    return null;
                }
                $vertical = self::r(1, 2) === 1;                               // else everything is turned: x and y change places
                [$focus, $point, $line] = $vertical ? [self::pt(4 * $a, 4 * $b), self::pt(4 * ($a + $u), 4 * ($b + $v)), 'y = ' . self::m($d)] : [self::pt(4 * $b, 4 * $a), self::pt(4 * ($b + $v), 4 * ($a + $u)), 'x = ' . self::m($d)];
                $yes = static fn(int $n): string => "Yes: both distances are $n";
                $no = static fn(int $toFocus, int $toDirectrix): string => "No: it is $toFocus from the focus and $toDirectrix from the directrix";
                $taxi = abs($u) + abs($v);                                      // no Pythagoras
                $gap = abs($d - $b);                                            // from the focus to the directrix
                $other = abs($a + $u - $d);                                     // the wrong coordinate of the point
                if ($on) {
                    $right = $yes($w);
                    $wrong = [];
                    foreach ([$gap, $other, abs($v), abs($b + $v)] as $n) {
                        if ($n !== $w && $n > 0) {
                            $wrong[] = $no($w, $n);
                        }
                    }
                    if ($taxi !== $w) {
                        array_push($wrong, $no($taxi, $w), $yes($taxi));
                    }
                    if ($gap !== $w) {
                        $wrong[] = $yes($gap);
                    }
                } else {
                    $right = $no($w, $toLine);
                    $wrong = [$yes($w), $yes($toLine), $no($toLine, $w)];
                    if ($taxi !== $w) {
                        $wrong[] = $no($taxi, $toLine);
                    }
                    foreach ([$gap, $other] as $n) {
                        if ($n !== $toLine && $n !== $w && $n > 0) {
                            $wrong[] = $no($w, $n);
                        }
                    }
                }
                return self::mc('is the point on the parabola: ' . ($on ? 'yes' : 'no'), "The focus of a parabola is $focus and its directrix is $line. Is the point $point on the parabola?", $right, $wrong,
                    ['t' => 'on', 'focus' => $focus, 'directrix' => $line, 'point' => $point]);
            case 10:
                // The point of a parabola at a given distance from the focus.
                $P = self::random(self::WHOLE);
                $t = self::r(1, 9);
                $n = intdiv(abs($P['c']), 4) + $t;
                $E = self::eq($P);
                $var = $P['o'] === 'v' ? 'y' : 'x';
                return self::whole('the point at a distance from the focus', "A point of the parabola $E is $n units from the focus. What is its $var-coordinate?", intdiv(self::at($P), 4) + ($P['c'] <=> 0) * $t,
                    ['t' => 'at distance', 'eq' => $E, 'n' => $n, 'var' => $var]);
            case 11:
            case 12:
                // The distance definition written out.
                $P = self::r(1, 3) === 1 ? self::random(self::WHOLE, false) : self::par(self::pick(['v', 'h']), 0, 0, 4 * self::r(1, 7) * self::pick([1, -1]));
                $f = self::feat($P);
                $v = $P['o'] === 'v';
                [$a, $b] = $v ? [intdiv($P['h'], 4), intdiv($P['k'] + $P['c'], 4)] : [intdiv($P['h'] + $P['c'], 4), intdiv($P['k'], 4)];
                $d = intdiv(self::at($P) - $P['c'], 4);
                $var = $v ? 'y' : 'x';
                $D = self::distanceEq($a, $b, $var, $d);
                if ($kind === 11) {
                    [$must, $rest] = self::miswritten($P);
                    return self::mcFirst('from the distance equation to standard form', "A point (x, y) is on a certain parabola exactly when\n$D\nSquared and simplified, which equation is that?", self::eq($P),
                        [$must[0], $must[1], self::eq(['c' => intdiv($P['c'], 2)] + $P)], [$must[2], ...$rest], ['t' => 'derive', 'distance' => $D, 'focus' => $f['focus'], 'directrix' => $f['directrix']]);
                }
                $otherVar = $v ? 'x' : 'y';
                return self::mc('the distance equation of a focus and a directrix', "Which equation says that the point (x, y) is equally far from the focus {$f['focus']} and the directrix {$f['directrix']}?", $D,
                    [self::distanceEq($a, $b, $var, -$d), self::distanceEq(-$a, -$b, $var, $d), self::distanceEq(-$a, -$b, $var, -$d), self::distanceEq($a, $b, $otherVar, $d), self::distanceEq($a, $b, $var, $d, false),
                     self::distanceEq($b, $a, $var, $d), self::distanceEq($a, $b, $otherVar, -$d)], ['t' => 'distance equation', 'focus' => $f['focus'], 'directrix' => $f['directrix']]);
            case 13:
            case 14:
                // A dish: half its width squared is 4p times its depth.
                $r = self::r(2, 15);
                $depths = array_values(array_filter(range(1, $r), static fn(int $d): bool => ($r * $r) % $d === 0 && intdiv($r * $r, $d) % 2 === 0 && intdiv($r * $r, $d) <= 48));
                if ($depths === []) {
                    return null;
                }
                $depth = self::pick($depths);
                $p = intdiv($r * $r, $depth);                                   // in quarters
                $width = 2 * $r;
                $given = ['t' => 'dish', 'half' => $r, 'depth' => $depth, 'width' => $width];
                if ($kind === 13) {
                    return self::mc('dish: where the focus is', "A satellite dish has a parabolic cross-section $width $unit wide and $depth $unit deep. Put its vertex at the origin, with the dish opening upward. Where is its focus?", self::pt(0, $p),
                        [self::pt(0, 4 * $p), self::pt(0, 16 * $p), self::pt($p, 0), self::pt(0, 4 * $depth), self::pt(0, -$p), self::pt(0, 2 * $p), self::pt(4 * $p, 0)], $given + ['ask' => 'point']);
                }
                $thing = self::pick(['parabolic reflector', 'parabolic microphone', 'satellite dish', 'solar cooker']);
                $part = $thing === 'solar cooker' ? 'pot' : 'receiver';
                return self::typed('dish: how far the receiver is', "A $thing has a parabolic cross-section $width $unit wide and $depth $unit deep. How far from its vertex should the $part be placed, in $unit?", $p / 4, self::q($p),
                    $given + ['ask' => 'distance'], ['/'], 'like 5 or 9/2');
            case 15:
            case 16:
            case 17:
                // An arch: vertex at the top.
                $r = self::r(2, 15);
                $heights = array_values(array_filter(range(2, 40), static fn(int $h): bool => ($r * $r) % $h === 0 && intdiv($r * $r, $h) <= 40));
                if ($heights === []) {
                    return null;
                }
                $H = self::pick($heights);
                $c = intdiv($r * $r, $H);
                $width = 2 * $r;
                $arch = "A parabolic arch is $width $unit wide at ground level and $H $unit high at its center.";
                $given = ['t' => 'arch', 'half' => $r, 'height' => $H, 'width' => $width];
                if ($kind === 15) {
                    $P = self::par('v', 0, 0, -$c);
                    [$must, $rest] = self::miswritten($P);
                    return self::mcFirst('arch: its equation', "$arch Put the vertex at the top of the arch, at the origin. Which is its equation?", self::eq($P), [$must[1], self::eq(['c' => -4 * $c] + $P), $must[0]], [$must[2], ...$rest],
                        $given + ['ask' => 'equation']);
                }
                if ($kind === 16) {
                    return self::typed('arch: its focus', "$arch How far below the top of the arch is its focus, in $unit?", $c / 4, self::q($c), $given + ['ask' => 'focus'], ['/'], 'like 2 or 9/4');
                }
                $places = array_values(array_filter(range(1, $r - 1), static fn(int $x): bool => (2 * $H * ($r * $r - $x * $x)) % ($r * $r) === 0));
                if ($places === []) {
                    return null;
                }
                $x = self::pick($places);
                return self::typed('arch: its height away from the center', "$arch How high is the arch $x $unit from its center, in $unit?", $H * ($r * $r - $x * $x) / ($r * $r), self::frac($H * ($r * $r - $x * $x), $r * $r),
                    $given + ['ask' => 'height', 'at' => $x], ['/'], 'like 12 or 27/2');
            case 18:
                // A reflector from its focal distance.
                $p = self::pick([2, 3, 5, 6, 10, 8, 12, 14, 16, 18]);                 // in quarters
                $dir = self::pick(['up', 'down', 'left', 'right']);
                $P = self::par($dir === 'up' || $dir === 'down' ? 'v' : 'h', 0, 0, $dir === 'up' || $dir === 'right' ? $p : -$p);
                $c = $P['c'];
                $thing = self::pick(['flashlight reflector', 'headlight reflector', 'searchlight mirror']);
                $words = ['up' => 'upward', 'down' => 'downward', 'left' => 'to the left', 'right' => 'to the right'][$dir];
                $far = self::m($p / 4);
                $asP = $p % 4 === 0 ? self::eq(['c' => intdiv($c, 4)] + $P) : self::eq($P, self::m($c / 4));           // p where 4p belongs
                $F = self::flip($P);
                return self::mcFirst('reflector from its focal distance', "A $thing has its vertex at the origin and its focus $far cm from the vertex, and it opens $words. Which is an equation for its cross-section?", self::eq($P),
                    [$asP, self::eq(['c' => -$c] + $P), self::eq($F)], [self::eq(['c' => -$c] + $F), self::eq(['c' => 4 * $c] + $P), self::eq(['c' => 2 * $c] + $P), self::eq(['c' => 4 * $c] + $F)],
                    ['t' => 'reflector', 'p' => $p / 4, 'opens' => $dir, 'far' => $far]);
            default:
                // Vertex at the origin, through a point: the focus and the directrix.
                $m = self::r(2, 12);
                $n = self::pick(array_values(array_filter(range(1, 36), static fn(int $d): bool => ($m * $m) % $d === 0 && intdiv($m * $m, $d) <= 36)));
                $s = self::pick([1, -1]);
                $P = self::par(self::pick(['v', 'h']), 0, 0, $s * intdiv($m * $m, $n));
                $c = $P['c'];
                $m *= self::pick([1, -1]);
                $point = $P['o'] === 'v' ? self::pt(4 * $m, 4 * $s * $n) : self::pt(4 * $s * $n, 4 * $m);
                $axis = $P['o'] === 'v' ? 'vertical' : 'horizontal';
                [$must, $rest] = self::misreadAs($P, 'both');
                $quarter = self::feat(['c' => $c % 4 === 0 ? intdiv($c, 4) : 2 * $c] + $P)['both'];
                return self::mcFirst('through a point: the focus and the directrix', "A parabola with a $axis axis has its vertex at the origin and passes through $point. What are its focus and its directrix?", self::feat($P)['both'],
                    [$must[0], $must[1]], [$must[2], ...$rest, $quarter], ['t' => 'through', 'point' => $point, 'axis' => $axis === 'vertical' ? 'y' : 'x', 'ask' => 'both']);
        }
    }
}
