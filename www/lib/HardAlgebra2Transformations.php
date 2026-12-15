<?php
declare(strict_types=1);

/**
 * The transformations unit of "Hard Algebra II" (HardAlgebra2Puzzles):
 * reflections in lines and points, rotations, translations and dilations,
 * their compositions (two reflections make a translation, a rotation or the
 * identity; glide reflections; which are isometries), and what the same
 * moves do to the graph of a function: y = f(x − h) + k, y = −f(x),
 * y = f(−x), y = |f(x)|, y = f(|x|), y = a·f(x), y = f(bx). There are no
 * pictures: everything is points, rules and equations.
 *
 * 'given' holds, for the tests: 'P' (the point a question starts from),
 * 'mirror' (the name of a mirror line or center, as on the page), 'steps'
 * (transformations in the order they are done: ['reflect', a, b, c] for the
 * line ax + by = c, ['translate', a, b], ['rotate', degrees counterclockwise,
 * x, y], ['dilate', k, x, y]), 'form' (a transformed function as it is
 * written, "f(x + 3) − 2", "−2f(x)"), and the numbers a question was made from.
 */
final class HardAlgebra2Transformations {
    use HardAlgebra2Core;

    public const UNIT = 'transformations';

    public const SKILLS = [
        'ha2_reflections' => ['title' => 'Reflections in lines and points',
            'trick' => 'x-axis: (x, y) → (x, −y). y-axis: (−x, y). The line y = x: (y, x). The line y = −x: (−y, −x). The origin: (−x, −y). For the line x = a, the mirror is halfway: x → 2a − x (and y → 2b − y for the line y = b). For a point reflection the center is the MIDPOINT of a point and its image. To reflect a line, reflect two of its points, or swap x and y for the mirror y = x.'],
        'ha2_rotations' => ['title' => 'Rotations, translations and dilations',
            'trick' => 'About the origin, counterclockwise: 90° is (x, y) → (−y, x), 180° is (−x, −y), 270° is (y, −x); 90° clockwise is the same as 270° counterclockwise. About another point: subtract the center, rotate, add the center back. A dilation with scale factor k multiplies distances from the center by |k| (a negative k also goes through the center to the other side); lengths are multiplied by |k| and areas by k². A regular polygon with n sides turns onto itself every 360°/n.'],
        'ha2_compositions' => ['title' => 'Compositions and isometries',
            'trick' => 'Order matters, and (G ∘ F)(P) means F FIRST. Two reflections in parallel lines make a translation by TWICE the distance between them, from the first line toward the second. In lines that cross: a rotation about the crossing point by twice the angle between them (perpendicular lines: a half-turn). The same line twice: the identity. A glide reflection is a reflection and a translation along the mirror, in either order. Translations and rotations are direct isometries; reflections and glide reflections are opposite; a dilation is not an isometry unless k = ±1.'],
        'ha2_graph_shifts' => ['title' => 'Shifting graphs: y = f(x − h) + k',
            'trick' => 'y = f(x − h) + k is the graph of f moved h to the RIGHT and k UP: the point (a, b) goes to (a + h, b + k). The trap is the sign inside: x + 3 means 3 to the LEFT. The vertex of (x − h)² + k and of |x − h| + k is (h, k); √(x − h) + k starts at (h, k); 1/(x − h) + k has asymptotes x = h and y = k. The domain moves with h and the range with k.'],
        'ha2_graph_reflect_stretch' => ['title' => 'Reflecting and stretching graphs',
            'trick' => 'Outside changes act on y, and do what they say: −f(x) reflects in the x-axis, a·f(x) stretches vertically by a. Inside changes act on x, and do the opposite: f(−x) reflects in the y-axis, f(bx) SHRINKS horizontally by b (x is divided by b). |f(x)| flips up whatever was below the x-axis; f(|x|) keeps the right half and mirrors it to the left. Do the steps in the order of operations: 2f(x) + 3 stretches and then shifts, 2(f(x) + 3) shifts and then stretches.'],
    ];

    public const LESSONS = [
        'ha2_reflections' => [
            ['Reflect P(3, −2) in the line x = 5', ['The mirror is vertical, so y stays −2.', 'P is 2 to the left of the mirror, so its image is 2 to the right: x = 7. (2 · 5 − 3 = 7.)'], '(7, −2)'],
            ['Reflect P(3, −2) in the point (1, 4)', ['The center is the midpoint of P and its image.', 'x: 2 · 1 − 3 = −1. y: 2 · 4 − (−2) = 10.'], '(−1, 10)'],
            ['Reflect the line y = 2x + 1 in the line y = x', ['Swap x and y: x = 2y + 1.', 'Solve for y: y = (x − 1)/2.'], 'y = x/2 − 1/2'],
            ['A line reflection takes (2, 5) to (8, 5). What is the mirror?', ['The mirror is the perpendicular bisector of the segment joining them.', 'The segment is horizontal and its midpoint is (5, 5).'], 'the line x = 5'],
        ],
        'ha2_rotations' => [
            ['Rotate P(3, −2) 90° clockwise about the origin', ['90° clockwise is 270° counterclockwise: (x, y) → (y, −x).'], '(−2, −3)'],
            ['Rotate P(5, 3) 90° counterclockwise about (1, 2)', ['Subtract the center: (4, 1).', 'Rotate 90° counterclockwise, (x, y) → (−y, x): (−1, 4).', 'Add the center back: (0, 6).'], '(0, 6)'],
            ['Dilate P(4, 1) with center (1, 2) and scale factor −2', ['From the center to P: (3, −1).', 'Multiply by −2: (−6, 2).', 'Add the center: (−5, 4).'], '(−5, 4)'],
            ['A triangle of area 12 is dilated with scale factor −3. Its new area?', ['Every length is multiplied by |−3| = 3.', 'So the area is multiplied by 3² = 9.'], '108'],
        ],
        'ha2_compositions' => [
            ['Reflect P(2, 5) in the line x = 1 and then in the line x = 4', ['In x = 1: (0, 5). In x = 4: (8, 5).', 'The lines are parallel and 3 apart: a translation by 2 · 3 = 6, from the first line toward the second.'], '(8, 5)'],
            ['F is the reflection in the x-axis and G is the translation by (3, −2). Find (G ∘ F)(1, 4)', ['F goes first: (1, −4).', 'Then G: (4, −6). (The other order would give (4, −2).)'], '(4, −6)'],
            ['What is a reflection in the x-axis followed by a reflection in the line y = x?', ['The lines cross at the origin at 45°, so the result is a rotation of 90° about the origin.', 'Follow a point: (1, 0) → (1, 0) → (0, 1). That is counterclockwise.'], 'a rotation of 90° counterclockwise about the origin'],
            ['A glide reflection reflects in the line y = 2 and translates by (5, 0). Where does (1, 4) go?', ['Reflect: (1, 0). Translate: (6, 0).', 'In the other order: (6, 4), then (6, 0). The same.'], '(6, 0)'],
        ],
        'ha2_graph_shifts' => [
            ['(2, 7) is on y = f(x). Which point is on y = f(x + 3) − 4?', ['x + 3 is x − (−3): 3 to the LEFT. −4: 4 down.'], '(−1, 3)'],
            ['Vertex of y = (x + 3)² − 2', ['y = x² moved 3 left and 2 down.'], '(−3, −2)'],
            ['Move y = x² − 4x + 1 by 3 right and 2 up', ['Replace x by x − 3 and add 2: (x − 3)² − 4(x − 3) + 1 + 2.', 'x² − 6x + 9 − 4x + 12 + 3.'], 'y = x² − 10x + 24'],
            ['Domain and range of y = √(x + 4) − 3', ['y = √x starts at (0, 0); this one starts at (−4, −3) and goes up to the right.'], 'domain x ≥ −4, range y ≥ −3'],
        ],
        'ha2_graph_reflect_stretch' => [
            ['(6, −4) is on y = f(x). Which point is on y = f(2x)?', ['Inside, so it acts on x and does the opposite: x is divided by 2.', 'Check: f(2 · 3) = f(6) = −4.'], '(3, −4)'],
            ['(6, −4) is on y = f(x). Where does it go on y = 2f(x) + 3 and on y = 2(f(x) + 3)?', ['2f(x) + 3: double, then add 3: 2(−4) + 3 = −5.', '2(f(x) + 3): add 3, then double: 2(−4 + 3) = −2.'], '(6, −5) and (6, −2)'],
            ['f has zeros −2 and 6. What are the zeros of y = f(|x|)?', ['f(|x|) = 0 when |x| = −2 (never) or |x| = 6.'], '−6 and 6'],
            ['f has range −2 ≤ y ≤ 6. What is the range of y = |f(x)|?', ['The values from −2 to 0 are flipped to 0 to 2; the values from 0 to 6 stay.'], '0 ≤ y ≤ 6'],
        ],
    ];

    public const BANKS = [
        'ha2_reflections' => [
            ['How many lines of symmetry does a rectangle that is not a square have?', '2', ['0', '1', '4', 'infinitely many']],
            ['Which figure has point symmetry but NO line of symmetry?', 'a parallelogram that is not a rectangle or a rhombus', ['an isosceles trapezoid', 'an equilateral triangle', 'a rectangle', 'a kite']],
            ['The graph of y = x³ is symmetric with respect to:', 'the origin', ['the y-axis', 'the x-axis', 'the line y = x', 'nothing: it has no symmetry']],
            ['The graph of y = x² is symmetric with respect to:', 'the y-axis', ['the origin', 'the x-axis', 'the line y = x', 'the line y = −x']],
            ['Which symmetries does the graph of y = 1/x have?', 'the origin, the line y = x and the line y = −x', ['the origin only', 'the x-axis and the y-axis', 'the line y = x only', 'the y-axis only']],
            ['How many lines of symmetry does a circle have?', 'infinitely many: every line through its center', ['none', '1', '2', '4']],
            ['A regular pentagon has:', '5 lines of symmetry and no point symmetry', ['5 lines of symmetry and point symmetry', 'no lines of symmetry, but point symmetry', '10 lines of symmetry and point symmetry', '1 line of symmetry and no point symmetry']],
            ['A regular hexagon has:', '6 lines of symmetry and point symmetry', ['6 lines of symmetry and no point symmetry', '3 lines of symmetry and point symmetry', '12 lines of symmetry and point symmetry', '3 lines of symmetry and no point symmetry']],
            ['A figure has point symmetry when it is its own image under:', 'a half-turn (a rotation of 180°) about some point', ['a reflection in some line', 'a rotation of 90° about some point', 'a translation', 'a dilation with scale factor 2']],
            ['Which lines are the lines of symmetry of a rhombus that is not a square?', 'its two diagonals', ['the two lines through the midpoints of opposite sides', 'its diagonals and the lines through the midpoints of opposite sides', 'one diagonal only', 'it has none']],
            ['The circle x² + y² = 9 is symmetric with respect to:', 'the origin and every line through the origin', ['the x-axis and the y-axis only', 'the origin only', 'the axes and the lines y = x and y = −x only', 'the y-axis only']],
            ['The graph of x = y² is symmetric with respect to:', 'the x-axis', ['the y-axis', 'the origin', 'the line y = x', 'the line y = −x']],
        ],
        'ha2_compositions' => [
            ['The composite of two reflections in parallel lines is always:', 'a translation', ['a rotation', 'a reflection', 'a glide reflection', 'a dilation']],
            ['The composite of two reflections in lines that cross is always:', 'a rotation about the point where they cross', ['a translation', 'a reflection in the line halfway between them', 'a glide reflection', 'a dilation']],
            ['Two lines cross at an angle of 35°. Reflecting in one and then in the other is a rotation of:', '70°', ['35°', '17.5°', '140°', '145°']],
            ['Two parallel lines are 4 units apart. Reflecting in one and then in the other moves every point:', '8 units, perpendicular to the lines', ['4 units, perpendicular to the lines', '8 units, along the lines', '2 units, perpendicular to the lines', '16 units, perpendicular to the lines']],
            ['Which of these is NOT preserved by a dilation with scale factor 3?', 'distance', ['angle measure', 'parallel lines', 'collinearity (points on one line stay on one line)', 'midpoints']],
            ['A dilation with scale factor −1 is the same as:', 'a half-turn about its center', ['a reflection in a line through its center', 'the identity', 'a translation', 'a rotation of 90° about its center']],
            ['In a glide reflection, the reflection and the translation:', 'can be done in either order: the result is the same', ['must be done reflection first', 'must be done translation first', 'undo each other', 'are in perpendicular directions']],
            ['The composite of two opposite isometries (two that reverse orientation) is:', 'a direct isometry', ['an opposite isometry', 'not an isometry', 'always the identity', 'always a reflection']],
            ['Which of these isometries reverses orientation (clockwise becomes counterclockwise)?', 'a glide reflection', ['a translation', 'a rotation of 90°', 'a half-turn', 'the identity']],
            ['The same line reflection done twice is:', 'the identity', ['a reflection', 'a half-turn', 'a translation', 'a rotation of 90°']],
            ['The vertices of triangle ABC are read clockwise. After three line reflections, the vertices of its image are read:', 'counterclockwise', ['clockwise', 'clockwise if the lines are parallel, counterclockwise if not', 'either way: it depends on the triangle', 'either way: it depends on where the lines are']],
            ['An isometry is a transformation that always preserves:', 'distance', ['orientation', 'the position of every point', 'the slope of every line', 'area, but not shape']],
        ],
        'ha2_graph_reflect_stretch' => [
            ['How is the graph of y = |f(x)| made from the graph of y = f(x)?', 'the parts below the x-axis are reflected up over the x-axis, and the rest stays', ['the part left of the y-axis is replaced by the mirror image of the part on the right', 'the whole graph is reflected in the x-axis', 'the whole graph is reflected in the y-axis', 'the parts below the x-axis are erased, and the rest stays']],
            ['How is the graph of y = f(|x|) made from the graph of y = f(x)?', 'the part left of the y-axis is replaced by the mirror image of the part on the right', ['the parts below the x-axis are reflected up over the x-axis, and the rest stays', 'the whole graph is reflected in the y-axis', 'the part right of the y-axis is replaced by the mirror image of the part on the left', 'the whole graph is reflected in the x-axis']],
            ['Whatever f is, the graph of y = f(|x|) is symmetric with respect to:', 'the y-axis', ['the x-axis', 'the origin', 'the line y = x', 'nothing in particular']],
            ['For c > 1, the graph of y = f(cx) is the graph of y = f(x):', 'shrunk horizontally, toward the y-axis', ['stretched horizontally, away from the y-axis', 'stretched vertically, away from the x-axis', 'shrunk vertically, toward the x-axis', 'moved c units to the left']],
            ['Which points of the graph of y = f(x) stay where they are when it becomes y = 3f(x)?', 'its x-intercepts', ['its y-intercept', 'its highest point', 'none: every point moves', 'the points where x = 3']],
            ['Which point of the graph of y = f(x) is sure to stay where it is when the graph becomes y = f(3x)?', 'its y-intercept', ['its highest point', 'its lowest point', 'none: every point moves', 'the point where x = 3']],
            ['If f is an even function, the graph of y = f(−x) is:', 'the same as the graph of y = f(x)', ['the graph of y = −f(x)', 'the graph of y = f(x) moved to the left', 'the graph of y = |f(x)|', 'the graph of x = f(y)']],
        ],
    ];

    // ---- helpers of this unit ---------------------------------------------------------

    /** A point: "(3, −2)". */
    private static function pt($x, $y): string {
        return '(' . (is_int($x) ? self::m($x) : $x) . ', ' . (is_int($y) ? self::m($y) : $y) . ')';
    }

    /** Points as wrong answers for choices(): [how it is written, the point]. @param array<int,int[]> $points */
    private static function pts(array $points): array {
        return array_map(static fn(array $p): array => [self::pt($p[0], $p[1]), [$p[0], $p[1]]], $points);
    }

    /** " + 3", " − 3", "". */
    private static function tail(int $k): string {
        return $k === 0 ? '' : ($k > 0 ? ' + ' : ' − ') . abs($k);
    }

    /** The name of a mirror, as it is said after "reflected in": 'x', 'y' (the axes), 'd' (y = x), 'a' (y = −x), 'v' (x = $a), 'h' (y = $b), 'o' (the origin), 'p' (the point). */
    private static function mirrorName(string $which, int $a = 0, int $b = 0): string {
        return ['x' => 'the x-axis', 'y' => 'the y-axis', 'd' => 'the line y = x', 'a' => 'the line y = −x', 'v' => 'the line x = ' . self::m($a), 'h' => 'the line y = ' . self::m($b),
                'o' => 'the origin', 'p' => 'the point ' . self::pt($a, $b)][$which];
    }

    /** The image of a point in that mirror. */
    private static function reflect(string $which, array $p, int $a = 0, int $b = 0): array {
        [$x, $y] = $p;
        return ['x' => [$x, -$y], 'y' => [-$x, $y], 'd' => [$y, $x], 'a' => [-$y, -$x], 'v' => [2 * $a - $x, $y], 'h' => [$x, 2 * $b - $y], 'o' => [-$x, -$y], 'p' => [2 * $a - $x, 2 * $b - $y]][$which];
    }

    /** A point turned 90°, 180° or 270° counterclockwise about a center. */
    private static function rot(array $p, int $degrees, array $c = [0, 0]): array {
        [$dx, $dy] = [$p[0] - $c[0], $p[1] - $c[1]];
        [$dx, $dy] = [90 => [-$dy, $dx], 180 => [-$dx, -$dy], 270 => [$dy, -$dx]][$degrees];
        return [$c[0] + $dx, $c[1] + $dy];
    }

    /** "y = 2x + 1", "y = −x/2 + 3/2": the line with slope mn/md and y-intercept bn/bd, and a key that is the same for the same line. */
    private static function line(int $mn, int $md, int $bn, int $bd): array {
        $slope = self::frac($mn, $md);
        [$top, $bottom] = array_pad(explode('/', $slope), 2, '1');
        $text = ($top === '1' ? '' : ($top === '−1' ? '−' : $top)) . 'x' . ($bottom === '1' ? '' : '/' . $bottom);
        $b = self::frac($bn, $bd);
        if ($b !== '0') {
            $text .= str_starts_with($b, '−') ? ' − ' . substr($b, strlen('−')) : ' + ' . $b;
        }
        return ["y = $text", "$slope|$b"];
    }

    // ---- reflections --------------------------------------------------------------------

    private static function gen_reflections(): ?array {
        $kind = self::r(1, 12);
        if ($kind >= 10) {
            return self::bank('ha2_reflections');
        }
        [$x, $y] = [self::nz(-9, 9), self::nz(-9, 9)];
        [$a, $b] = [self::nz(-6, 6), self::nz(-6, 6)];
        if (abs($x) === abs($y)) {
            return null;
        }
        $p = [$x, $y];
        $basic = [[$x, -$y], [-$x, $y], [$y, $x], [-$y, -$x], [-$x, -$y], [$y, -$x], [-$y, $x]];
        if ($kind <= 4) {
            $which = [1 => self::pick(['x', 'y']), 2 => self::pick(['d', 'a']), 3 => self::pick(['v', 'h']), 4 => self::pick(['o', 'p', 'p'])][$kind];
            $image = self::reflect($which, $p, $a, $b);
            if ($image === $p) {
                return null;
            }
            $wrong = $basic;
            if ($which === 'v') {
                $wrong = [[$a - $x, $y], [$x + 2 * $a, $y], [$x, 2 * $a - $y], [-$x, $y], [2 * $a - $x, -$y], [$x - 2 * $a, $y], [$y, $x]];
            } elseif ($which === 'h') {
                $wrong = [[$x, $b - $y], [$x, $y + 2 * $b], [2 * $b - $x, $y], [$x, -$y], [-$x, 2 * $b - $y], [$x, $y - 2 * $b], [$y, $x]];
            } elseif ($which === 'p') {
                $wrong = [[$a - $x, $b - $y], [-$x, -$y], [2 * $a + $x, 2 * $b + $y], [$x + $a, $y + $b], [2 * $x - $a, 2 * $y - $b], [2 * $a - $x, $y], [$x, 2 * $b - $y]];
            }
            $name = self::mirrorName($which, $a, $b);
            $tag = ['x' => 'point in an axis', 'y' => 'point in an axis', 'd' => 'point in y = x or y = −x', 'a' => 'point in y = x or y = −x', 'v' => 'point in a vertical line', 'h' => 'point in a horizontal line',
                    'o' => 'point in the origin', 'p' => 'point in another point'][$which];
            return self::choices($tag, 'The point P' . self::pt($x, $y) . " is reflected in $name. What is its image?", self::pt($image[0], $image[1]), $image, self::pts($wrong), ['P' => $p, 'mirror' => $name]);
        }
        if ($kind === 5) {
            // From a point and its image to the mirror line: the perpendicular bisector.
            $which = self::pick(['x', 'y', 'd', 'a', 'v', 'v', 'h', 'h']);
            $q = self::reflect($which, $p, $a, $b);
            if ($q === $p) {
                return null;
            }
            $wrong = ['the x-axis', 'the y-axis', 'the line y = x', 'the line y = −x'];
            foreach ([['x', $q[0] - $x], ['y', $q[1] - $y], ['x', $q[0] + $x], ['y', $q[1] + $y], ['y', intdiv($q[0] + $x, 2)], ['x', intdiv($q[1] + $y, 2)]] as [$letter, $n]) {
                if ($n !== 0) {
                    $wrong[] = "the line $letter = " . self::m($n);
                }
            }
            return self::mc('find the mirror line: ' . (in_array($which, ['v', 'h'], true) ? 'x = a or y = b' : 'an axis or a diagonal'), 'A line reflection takes P' . self::pt($x, $y) . ' to P′' . self::pt($q[0], $q[1]) . '. Which line is the mirror?',
                self::mirrorName($which, $a, $b), $wrong, ['P' => $p, 'Q' => $q]);
        }
        if ($kind === 6) {
            // From a point and its image to the center of a point reflection: the midpoint.
            if (self::r(1, 4) === 1) {
                [$a, $b] = [0, 0];
            }
            $q = [2 * $a - $x, 2 * $b - $y];
            if ($q === $p) {
                return null;
            }
            return self::choices('find the center', 'A point reflection (a half-turn) takes P' . self::pt($x, $y) . ' to P′' . self::pt($q[0], $q[1]) . '. What is its center?', self::pt($a, $b), [$a, $b],
                self::pts([[$q[0] - $x, $q[1] - $y], [$a - $x, $b - $y], [2 * $a, 2 * $b], [-$a, -$b], [$b, $a], [$x - $a, $y - $b], [0, 0], [$y, $x], [$q[1], $q[0]]]), ['P' => $p, 'Q' => $q]);
        }
        if ($kind <= 8) {
            // The image of a line: y = mx + c becomes another line.
            [$m, $c] = [self::pick([2, 3, -2, -3, 4, -4]), self::nz(-8, 8)];
            $images = ['x' => [-$m, 1, -$c, 1], 'y' => [-$m, 1, $c, 1], 'o' => [$m, 1, -$c, 1], 'd' => [1, $m, -$c, $m], 'a' => [1, $m, $c, $m], 'h' => [-$m, 1, 2 * $b - $c, 1], 'v' => [-$m, 1, 2 * $a * $m + $c, 1]];
            $which = self::pick(array_keys($images));
            $right = self::line(...$images[$which]);
            $wrong = [self::line($m, 1, $c, 1), self::line(-$m, 1, 2 * $b + $c, 1), self::line(1, $m, $c, 1), self::line(-1, $m, $c, 1)];
            foreach ($images as $key => $image) {
                if (!in_array($key, ['h', 'v'], true) || $key === $which) {
                    $wrong[] = self::line(...$image);
                }
            }
            $name = self::mirrorName($which, $a, $b);
            $shown = self::line($m, 1, $c, 1)[0];
            return self::choices('image of a line: ' . ['x' => 'an axis', 'y' => 'an axis', 'o' => 'the origin', 'd' => 'a diagonal', 'a' => 'a diagonal', 'h' => 'x = a or y = b', 'v' => 'x = a or y = b'][$which],
                "The line $shown is reflected in $name. Which is an equation of its image?", $right[0], $right[1], $wrong, ['line' => substr($shown, 4), 'mirror' => $name]);
        }
        // Symmetry: a graph that is its own mirror image holds the image of each of its points.
        $which = self::pick(['o', 'y', 'x', 'd']);
        $image = self::reflect($which, $p);
        $name = self::mirrorName($which);
        return self::choices('symmetry gives another point', "A graph is symmetric with respect to $name and contains the point " . self::pt($x, $y) . '. Which point must it also contain?', self::pt($image[0], $image[1]), $image,
            self::pts($basic), ['P' => $p, 'mirror' => $name]);
    }

    // ---- rotations, translations, dilations ---------------------------------------------

    /** "(x, y) → (x + 3, y − 2)". */
    private static function rule(string $x, string $y): string {
        return "(x, y) → ($x, $y)";
    }

    private static function gen_rotations(): ?array {
        $kind = self::r(1, 13);
        [$x, $y] = [self::nz(-9, 9), self::nz(-9, 9)];
        $p = [$x, $y];
        if ($kind <= 4) {
            $origin = $kind <= 2;
            $c = $origin ? [0, 0] : [self::r(-5, 5), self::r(-5, 5)];
            [$degrees, $direction] = self::pick($origin ? [[90, 'counterclockwise'], [90, 'clockwise'], [180, ''], [270, 'counterclockwise'], [270, 'clockwise'], [90, 'clockwise']]
                                                        : [[90, 'counterclockwise'], [90, 'clockwise'], [90, 'counterclockwise'], [90, 'clockwise'], [180, '']]);
            [$dx, $dy] = [$x - $c[0], $y - $c[1]];
            if (abs($dx) === abs($dy) || $dx === 0 || $dy === 0 || (!$origin && $c === [0, 0])) {
                return null;
            }
            $ccw = $direction === 'clockwise' ? 360 - $degrees : $degrees;
            $image = self::rot($p, $ccw, $c);
            $wrong = [self::rot($p, 90, $c), self::rot($p, 180, $c), self::rot($p, 270, $c)];
            if ($origin) {
                array_push($wrong, [$y, $x], [-$y, -$x], [$x, -$y], [-$x, $y]);
            } else {
                array_push($wrong, self::rot($p, $ccw), self::rot([$dx, $dy], $ccw), [self::rot($p, $ccw)[0] + $c[0], self::rot($p, $ccw)[1] + $c[1]], [$c[0] + $dy, $c[1] + $dx], self::rot($p, 360 - $ccw));
            }
            $turn = "{$degrees}°" . ($direction === '' ? '' : " $direction");
            $about = $origin ? 'the origin' : 'the point ' . self::pt($c[0], $c[1]);
            return self::choices($origin ? 'rotate about the origin' : ($degrees === 180 ? 'half-turn about another point' : 'rotate 90° about another point'), 'The point P' . self::pt($x, $y) . " is rotated $turn about $about. What is its image?",
                self::pt($image[0], $image[1]), $image, self::pts($wrong), ['P' => $p, 'center' => $c, 'turn' => [$degrees, $direction]]);
        }
        if ($kind <= 6) {
            // Translations: the same vector for every point.
            [$a, $b] = [self::nz(-8, 8), self::nz(-8, 8)];
            if (abs($a) === abs($b)) {
                return null;
            }
            $rule = static fn(int $a, int $b): string => self::rule(self::poly([1, $a]), self::poly([1, $b], 'y'));
            $form = self::r(1, 3);
            if ($form === 1) {
                [$u, $v] = [self::r(-9, 9), self::r(-9, 9)];
                return self::choices('translation: the image of another point', 'A translation takes A' . self::pt($x, $y) . ' to A′' . self::pt($x + $a, $y + $b) . '. What is the image of B' . self::pt($u, $v) . '?',
                    self::pt($u + $a, $v + $b), [$u + $a, $v + $b], self::pts([[$u - $a, $v - $b], [$u + $b, $v + $a], [$u + $x + $a, $v + $y + $b], [$u + $a, $v - $b], [$u - $a, $v + $b], [$a, $b], [$u + $x, $v + $y]]),
                    ['A' => $p, 'A2' => [$x + $a, $y + $b], 'B' => [$u, $v]]);
            }
            if ($form === 2) {
                return self::choices('translation: which point goes there', 'Which point does the translation ' . $rule($a, $b) . ' take to ' . self::pt($x, $y) . '?', self::pt($x - $a, $y - $b), [$x - $a, $y - $b],
                    self::pts([[$x + $a, $y + $b], [$x + $a, $y - $b], [$x - $a, $y + $b], [$a, $b], [$x - $b, $y - $a], [-$a, -$b]]), ['rule' => [self::poly([1, $a]), self::poly([1, $b], 'y')], 'Q' => $p]);
            }
            return self::mc('translation: its rule', 'A translation takes A' . self::pt($x, $y) . ' to A′' . self::pt($x + $a, $y + $b) . '. Which is its rule?', $rule($a, $b),
                [$rule(-$a, -$b), $rule($b, $a), $rule($a, -$b), $rule(-$a, $b), $rule(2 * $x + $a, 2 * $y + $b), $rule(-$b, -$a)], ['A' => $p, 'A2' => [$x + $a, $y + $b]]);
        }
        if ($kind <= 8) {
            // Dilations: about the origin, or about another center (go to the center, multiply, come back).
            $origin = $kind === 7;
            [$num, $den] = self::pick($origin ? [[2, 1], [3, 1], [-2, 1], [-3, 1], [-1, 1], [1, 2], [-1, 2], [3, 2], [-3, 2]] : [[2, 1], [3, 1], [-1, 1], [-2, 1], [-3, 1], [1, 2], [-1, 2]]);
            $c = $origin ? [0, 0] : [self::r(-5, 5), self::r(-5, 5)];
            [$u, $v] = [self::nz(-4, 4), self::nz(-4, 4)];
            if (!$origin && $c === [0, 0]) {
                return null;
            }
            $p = [$c[0] + $den * $u, $c[1] + $den * $v];
            $d = [$num * $u, $num * $v];                    // from the center to the image
            $image = [$c[0] + $d[0], $c[1] + $d[1]];
            $wrong = [[$c[0] - $d[0], $c[1] - $d[1]], [$image[1], $image[0]], [$image[0], $p[1]], [$p[0], $image[1]]];
            if ($den === 1) {
                array_push($wrong, [$p[0] + $num, $p[1] + $num], [$num * $p[0], $num * $p[1]], [$num * $p[0] + $c[0], $num * $p[1] + $c[1]], $d, [$p[0] + $d[0], $p[1] + $d[1]]);
            } else {
                array_push($wrong, [$den * $p[0], $den * $p[1]], $d, [$p[0] + $d[0], $p[1] + $d[1]], [-$den * $p[0], -$den * $p[1]], [$c[0] + $den * $den * $u, $c[1] + $den * $den * $v]);
            }
            $k = self::frac($num, $den);
            $about = $origin ? 'the origin' : self::pt($c[0], $c[1]);
            return self::choices(($origin ? 'dilation about the origin' : 'dilation about another center') . ($num < 0 ? ', negative factor' : ''), 'What is the image of P' . self::pt($p[0], $p[1]) . " under the dilation with center $about and scale factor $k?",
                self::pt($image[0], $image[1]), $image, self::pts($wrong), ['P' => $p, 'center' => $c, 'k' => [$num, $den]]);
        }
        if ($kind === 9) {
            [$num, $den] = self::pick([[2, 1], [3, 1], [-2, 1], [-3, 1], [1, 2], [-1, 2], [3, 2], [-3, 2], [1, 3], [-1, 1], [2, 3], [-1, 3]]);
            $c = self::pick([[0, 0], [self::r(-5, 5), self::r(-5, 5)]]);
            [$u, $v] = [self::nz(-3, 3), self::nz(-3, 3)];
            $p = [$c[0] + $den * $u, $c[1] + $den * $v];
            $q = [$c[0] + $num * $u, $c[1] + $num * $v];
            return self::typed('find the scale factor', 'A dilation with center ' . ($c === [0, 0] ? 'the origin' : self::pt($c[0], $c[1])) . ' takes P' . self::pt($p[0], $p[1]) . ' to P′' . self::pt($q[0], $q[1]) . '. What is its scale factor?',
                $num / $den, self::frac($num, $den), ['P' => $p, 'Q' => $q, 'center' => $c], ['/'], 'like −3/2');
        }
        if ($kind === 10) {
            // What a dilation does to lengths (times |k|) and to areas (times k²).
            $form = self::r(1, 3);
            if ($form === 1) {
                [$num, $den] = self::pick([[2, 1], [3, 1], [-2, 1], [-3, 1], [4, 1], [1, 2], [-1, 2], [3, 2], [5, 1], [-4, 1]]);
                $area = self::r(2, 12) * $den * $den;
                return self::whole('area after a dilation', "A triangle with area $area is dilated with scale factor " . self::frac($num, $den) . '. What is the area of its image?', intdiv($area * $num * $num, $den * $den), ['area' => $area, 'k' => [$num, $den]]);
            }
            if ($form === 2) {
                [$num, $den] = self::pick([[-2, 1], [-3, 1], [-4, 1], [-1, 2], [-3, 2], [-5, 1], [3, 1], [5, 2]]);
                $length = self::r(2, 12) * $den;
                return self::whole('length after a dilation', "A segment $length units long is dilated with scale factor " . self::frac($num, $den) . '. How many units long is its image?', intdiv($length * abs($num), $den), ['length' => $length, 'k' => [$num, $den]]);
            }
            [$area, $k] = [self::r(2, 9), self::r(2, 6)];
            return self::whole('scale factor from the areas', "A dilation with a positive scale factor takes a figure with area $area to a figure with area " . ($area * $k * $k) . '. What is the scale factor?', $k, ['areas' => [$area, $area * $k * $k]]);
        }
        if ($kind === 11) {
            // Rotational symmetry of a regular polygon: it turns onto itself every 360°/n.
            $n = self::pick([3, 4, 5, 6, 8, 9, 10, 12, 15, 18, 20, 24, 30, 36]);
            $form = self::r(1, 3);
            if ($form === 1) {
                return self::whole('smallest rotation of a regular polygon', "What is the smallest positive number of degrees in a rotation that takes a regular polygon with $n sides onto itself?", intdiv(360, $n), ['sides' => $n]);
            }
            if ($form === 2) {
                return self::whole('sides from the smallest rotation', 'The smallest rotation that takes a certain regular polygon onto itself is ' . intdiv(360, $n) . '°. How many sides does the polygon have?', $n, ['angle' => intdiv(360, $n)]);
            }
            $even = self::pick([4, 6, 8, 10, 12]);
            $odd = array_slice(self::shuffled([3, 5, 7, 9, 11, 15]), 0, 4);
            $say = static fn(int $n): string => "a regular polygon with $n sides";
            return self::fixed('point symmetry of a regular polygon', 'Which of these has point symmetry (a half-turn takes it onto itself)?', array_map($say, [$even, ...$odd]), 0, ['point symmetry' => true], true);
        }
        // The rule of a rotation about the origin.
        [$degrees, $direction] = self::pick([[90, 'counterclockwise'], [90, 'clockwise'], [180, ''], [270, 'counterclockwise'], [270, 'clockwise']]);
        $ccw = $direction === 'clockwise' ? 360 - $degrees : $degrees;
        $rules = [90 => self::rule('−y', 'x'), 180 => self::rule('−x', '−y'), 270 => self::rule('y', '−x')];
        $turn = "{$degrees}°" . ($direction === '' ? '' : " $direction");
        return self::mc('the rule of a rotation', "Which rule is a rotation of $turn about the origin?", $rules[$ccw],
            [...array_values($rules), self::rule('y', 'x'), self::rule('−y', '−x'), self::rule('x', '−y'), self::rule('−x', 'y')], ['turn' => [$degrees, $direction]]);
    }

    // ---- compositions and isometries ------------------------------------------------------

    /** A transformation ('steps' in 'given') done to a point. */
    private static function apply(array $step, array $p): array {
        [$x, $y] = $p;
        if ($step[0] === 'translate') {
            return [$x + $step[1], $y + $step[2]];
        }
        if ($step[0] === 'rotate') {
            return self::rot($p, $step[1], [$step[2], $step[3]]);
        }
        if ($step[0] === 'dilate') {
            return [$step[2] + $step[1] * ($x - $step[2]), $step[3] + $step[1] * ($y - $step[3])];
        }
        [, $a, $b, $c] = $step;
        return $b === 0 ? [2 * $c - $x, $y] : ($a === 0 ? [$x, 2 * $c - $y] : ($b === -1 ? [$y, $x] : [-$y, -$x]));
    }

    /** The mirror of a reflection step, as it is named: "the x-axis", "the line x = 3", "the line y = x". */
    private static function lineName(array $step): string {
        [, $a, $b, $c] = $step;
        if ($a !== 0 && $b !== 0) {
            return $b === -1 ? 'the line y = x' : 'the line y = −x';
        }
        return $c === 0 ? ($a === 0 ? 'the x-axis' : 'the y-axis') : ($a === 0 ? 'the line y = ' : 'the line x = ') . self::m($c);
    }

    /** What a step is called: as an order ("reflect in the x-axis") or as a thing ("the reflection in the x-axis"). */
    private static function say(array $step, bool $noun): string {
        if ($step[0] === 'translate') {
            return ($noun ? 'the translation by ' : 'translate by ') . self::pt($step[1], $step[2]);
        }
        if ($step[0] === 'rotate') {
            $turn = [90 => '90° counterclockwise', 180 => '180°', 270 => '90° clockwise'][$step[1]];
            return ($noun ? 'the rotation of ' : 'rotate ') . $turn . ' about the origin';
        }
        if ($step[0] === 'dilate') {
            return ($noun ? 'the dilation' : 'dilate') . ' by a factor of ' . self::m($step[1]) . ' with center the origin';
        }
        return ($noun ? 'the reflection in ' : 'reflect in ') . self::lineName($step);
    }

    /** A step for a composition, of a named sort. */
    private static function step(string $sort): array {
        if ($sort === 'reflect') {
            return self::pick([['reflect', 0, 1, 0], ['reflect', 1, 0, 0], ['reflect', 1, -1, 0], ['reflect', 1, 1, 0]]);
        }
        if ($sort === 'translate') {
            return ['translate', self::nz(-6, 6), self::nz(-6, 6)];
        }
        if ($sort === 'rotate') {
            return ['rotate', self::pick([90, 180, 270]), 0, 0];
        }
        return ['dilate', self::pick([2, 3, -2]), 0, 0];
    }

    /** What an isometry (or not) is called, with the six numbers of (x, y) → (ax + by + e, cx + dy + f), from which the tests see what it does to a triangle. */
    private const MOVES = [
        'direct' => [
            ['a translation by (3, −2)', [1, 0, 0, 1, 3, -2]], ['a rotation of 90° counterclockwise about the origin', [0, -1, 1, 0, 0, 0]], ['a half-turn about the point (1, 2)', [-1, 0, 0, -1, 2, 4]],
            ['a reflection in the x-axis followed by a reflection in the y-axis', [-1, 0, 0, -1, 0, 0]], ['a translation by (0, 5)', [1, 0, 0, 1, 0, 5]], ['a rotation of 90° clockwise about the origin', [0, 1, -1, 0, 0, 0]],
            ['a reflection in the line x = 1 followed by a reflection in the line x = 4', [1, 0, 0, 1, 6, 0]],
        ],
        'opposite' => [
            ['a reflection in the y-axis', [-1, 0, 0, 1, 0, 0]], ['a reflection in the line y = x', [0, 1, 1, 0, 0, 0]], ['a reflection in the line x = 3', [-1, 0, 0, 1, 6, 0]],
            ['a reflection in the x-axis followed by a translation by (4, 0)', [1, 0, 0, -1, 4, 0]], ['a reflection in the line y = −x', [0, -1, -1, 0, 0, 0]],
            ['a rotation of 90° counterclockwise about the origin followed by a reflection in the x-axis', [0, -1, -1, 0, 0, 0]],
        ],
        'none' => [
            ['a dilation with center the origin and scale factor 3', [3, 0, 0, 3, 0, 0]], ['a dilation with center the origin and scale factor 1/2', [0.5, 0, 0, 0.5, 0, 0]],
            ['a dilation with center the origin and scale factor −2', [-2, 0, 0, -2, 0, 0]], ['a dilation with center (1, 1) and scale factor 2', [2, 0, 0, 2, -1, -1]],
        ],
    ];

    private static function gen_compositions(): ?array {
        $kind = self::r(1, 15);
        if ($kind >= 13) {
            return self::bank('ha2_compositions');
        }
        [$x, $y] = [self::nz(-8, 8), self::nz(-8, 8)];
        $p = [$x, $y];
        $start = 'P' . self::pt($x, $y);
        $both = static fn(array $steps, array $from): array => self::apply($steps[1], self::apply($steps[0], $from));
        if ($kind <= 4) {
            // Two transformations, in an order that is stated; in the notation (G ∘ F), F goes first.
            $sorts = self::shuffled(['reflect', 'translate', 'rotate', 'dilate', 'reflect', 'translate']);
            if ($sorts[0] === $sorts[1] || abs($x) === abs($y)) {
                return null;
            }
            $steps = [self::step($sorts[0]), self::step($sorts[1])];
            $image = $both($steps, $p);
            $other = $both(array_reverse($steps), $p);
            if ($image === $other) {
                return null;
            }
            $wrong = self::pts([$other, self::apply($steps[0], $p), self::apply($steps[1], $p), $both([$steps[0], $steps[0]], $p), $both([$steps[1], $steps[1]], $p), [$image[1], $image[0]], [-$image[0], $image[1]], [$image[0], -$image[1]]]);
            if ($kind <= 2) {
                return self::choices('two transformations in order', "Start at $start. First " . self::say($steps[0], false) . ', then ' . self::say($steps[1], false) . '. Where do you end up?', self::pt($image[0], $image[1]), $image, $wrong,
                    ['P' => $p, 'steps' => $steps]);
            }
            // F and G are named in either order; the question asks for (G ∘ F) or (F ∘ G).
            $fFirst = self::r(1, 2) === 1;
            [$f, $g] = $fFirst ? $steps : array_reverse($steps);
            return self::choices('composition notation', 'F is ' . self::say($f, true) . ' and G is ' . self::say($g, true) . '. For ' . $start . ', what is (' . ($fFirst ? 'G ∘ F' : 'F ∘ G') . ')(P)?', self::pt($image[0], $image[1]), $image, $wrong,
                ['P' => $p, 'steps' => $steps, 'notation' => $fFirst ? 'G ∘ F' : 'F ∘ G', 'F' => $f, 'G' => $g]);
        }
        $vertical = self::r(1, 2) === 1;
        $mirror = static fn(bool $vertical, int $at): array => $vertical ? ['reflect', 1, 0, $at] : ['reflect', 0, 1, $at];
        $identity = 'the identity: no point moves';
        if ($kind <= 7) {
            // Two parallel mirrors: a translation by twice the distance from the first to the second.
            $a = self::r(-6, 6);
            $b = $a + self::nz(-5, 5);
            if ($kind === 6 && self::r(1, 5) === 1) {
                $b = $a;
            }
            $steps = [$mirror($vertical, $a), $mirror($vertical, $b)];
            $shift = 2 * ($b - $a);
            $names = [self::lineName($steps[0]), self::lineName($steps[1])];
            $move = static function (int $n, bool $vertical): string {
                return 'a translation ' . abs($n) . ' ' . (abs($n) === 1 ? 'unit' : 'units') . ' ' . ($vertical ? ($n > 0 ? 'to the right' : 'to the left') : ($n > 0 ? 'up' : 'down'));
            };
            if ($kind === 5) {
                $image = $both($steps, $p);
                $along = static fn(int $n): array => $vertical ? [$x + $n, $y] : [$x, $y + $n];
                return self::choices('two parallel mirrors: the image', "$start is reflected in $names[0], and its image is then reflected in $names[1]. Where does it end up?", self::pt($image[0], $image[1]), $image,
                    self::pts([$along(-$shift), $along($b - $a), self::apply($steps[0], $p), self::apply($steps[1], $p), $vertical ? [$x, $y + $shift] : [$x + $shift, $y], $along(2 * ($a + $b)), $along($a - $b)]), ['P' => $p, 'steps' => $steps]);
            }
            if ($kind === 6) {
                if ($a === 0 && $b === 0) {
                    return null;
                }
                $again = $a === $b ? ' again' : '';
                $right = $a === $b ? $identity : $move($shift, $vertical);
                $far = $a === $b ? ($a === 0 ? 4 : 2 * $a) : $shift;
                $wrong = [$move(-$far, $vertical), $move($far, $vertical), 'a reflection in ' . $names[1], $move($far, !$vertical), $identity, 'a half-turn about the point ' . self::pt($a, $b)];
                if ($far % 2 === 0 && $a !== $b) {
                    array_push($wrong, $move(intdiv($far, 2), $vertical), $move(-intdiv($far, 2), $vertical));
                }
                return self::mc('two parallel mirrors: the single transformation' . ($a === $b ? ' (the same line twice)' : ''), "A figure is reflected in $names[0], and its image is then reflected in $names[1]$again. The two reflections together are the same as:", $right, $wrong,
                    ['steps' => $steps]);
            }
            $word = $vertical ? ($shift > 0 ? 'to the right' : 'to the left') : ($shift > 0 ? 'up' : 'down');
            $letter = $vertical ? 'x' : 'y';
            return self::whole('two parallel mirrors: find the second line', "A reflection in $names[0], followed by a reflection in the line $letter = k, moves every point " . abs($shift) . " units $word. What is k?", $b,
                ['first' => $steps[0], 'shift' => $vertical ? [$shift, 0] : [0, $shift]]);
        }
        if ($kind <= 9) {
            // Two mirrors that cross: a rotation about the crossing point by twice the angle from the first to the second.
            if (self::r(1, 3) === 1) {
                [$a, $b] = [self::nz(-5, 5), self::nz(-5, 5)];
                $steps = self::shuffled([['reflect', 1, 0, $a], ['reflect', 0, 1, $b]]);
                [$twice, $center, $about] = [180, [$a, $b], 'the point ' . self::pt($a, $b)];
            } else {
                $lines = [0 => ['reflect', 0, 1, 0], 45 => ['reflect', 1, -1, 0], 90 => ['reflect', 1, 0, 0], 135 => ['reflect', 1, 1, 0]];
                [$first, $second] = array_slice(self::shuffled(array_keys($lines)), 0, 2);
                $steps = [$lines[$first], $lines[$second]];
                [$twice, $center, $about] = [((2 * ($second - $first)) % 360 + 360) % 360, [0, 0], 'the origin'];
            }
            $names = [self::lineName($steps[0]), self::lineName($steps[1])];
            if ($kind === 8) {
                $image = $both($steps, $p);
                if (abs($x - $center[0]) === abs($y - $center[1])) {
                    return null;
                }
                return self::choices('two mirrors that cross: the image', "$start is reflected in $names[0], and its image is then reflected in $names[1]. Where does it end up?", self::pt($image[0], $image[1]), $image,
                    self::pts([$both(array_reverse($steps), $p), self::apply($steps[0], $p), self::apply($steps[1], $p), self::rot($p, 90, $center), self::rot($p, 180, $center), self::rot($p, 270, $center), [-$x, -$y], [$y, $x]]),
                    ['P' => $p, 'steps' => $steps]);
            }
            $turn = static fn(int $degrees, string $about): string => $degrees === 180 ? "a half-turn about $about" : 'a rotation of 90° ' . ($degrees === 90 ? 'counterclockwise' : 'clockwise') . " about $about";
            $wrong = [$turn(90, $about), $turn(180, $about), $turn(270, $about), $identity];
            if ($center === [0, 0]) {
                array_push($wrong, 'a rotation of 45° counterclockwise about the origin', 'a rotation of 45° clockwise about the origin', 'a reflection in ' . self::lineName(self::pick([['reflect', 0, 1, 0], ['reflect', 1, 0, 0], ['reflect', 1, -1, 0], ['reflect', 1, 1, 0]])));
            } else {
                array_push($wrong, 'a half-turn about the origin', 'a translation by ' . self::pt(2 * $center[0], 2 * $center[1]), 'a reflection in the line y = x');
                if ($center[0] !== $center[1]) {
                    $wrong[] = 'a half-turn about the point ' . self::pt($center[1], $center[0]);
                }
            }
            return self::mc('two mirrors that cross: the single transformation' . ($center === [0, 0] ? '' : ' (not at the origin)'), "A figure is reflected in $names[0], and its image is then reflected in $names[1]. The two reflections together are the same as:", $turn($twice, $about), $wrong,
                ['steps' => $steps]);
        }
        if ($kind <= 11) {
            // A glide reflection: a mirror and a translation along it.
            $n = self::nz(-7, 7);
            $c = self::pick([0, self::nz(-5, 5)]);
            [$reflect, $translate] = self::pick([[['reflect', 0, 1, $c], ['translate', $n, 0]], [['reflect', 1, 0, $c], ['translate', 0, $n]], [['reflect', 1, -1, 0], ['translate', $n, $n]]]);
            $steps = [$reflect, $translate];
            $image = $both($steps, $p);
            $back = ['translate', -$translate[1], -$translate[2]];
            $across = ['translate', $translate[2], $translate[1] === $translate[2] ? -$translate[1] : $translate[1]];
            $wrong = self::pts([self::apply($reflect, $p), self::apply($translate, $p), $both([$reflect, $back], $p), $both([$reflect, $across], $p), self::apply($back, $p), [-$image[0], -$image[1]], [$image[1], $image[0]]]);
            $parts = self::shuffled(['reflects in ' . self::lineName($reflect), 'translates by ' . self::pt($translate[1], $translate[2])]);
            return self::choices('glide reflection: the image', "A glide reflection $parts[0] and $parts[1]. What is the image of $start?", self::pt($image[0], $image[1]), $image, $wrong, ['P' => $p, 'steps' => $steps, 'glide' => true]);
        }
        // Which is a direct isometry, an opposite isometry, or no isometry at all.
        $want = self::pick(['direct', 'opposite', 'none']);
        $others = array_merge(...array_values(array_diff_key(self::MOVES, [$want => true])));
        $options = [self::pick(self::MOVES[$want]), ...array_slice(self::shuffled($others), 0, 4)];
        $ask = ['direct' => 'is a DIRECT isometry (distances and orientation both stay the same)', 'opposite' => 'is an OPPOSITE isometry (distances stay the same, orientation is reversed)', 'none' => 'is NOT an isometry'][$want];
        return self::fixed("which is: $want", "Which of these $ask?", array_column($options, 0), 0, ['want' => $want, 'moves' => array_column($options, 1, 0)], true);
    }

    // ---- shifting graphs ------------------------------------------------------------------

    private const PARENTS = ['sq' => 'x²', 'abs' => '|x|', 'sqrt' => '√x', 'rec' => '1/x', 'cube' => 'x³'];

    /** A parent function moved h right and k up: "(x − 3)² + 2", "|x + 1|", "√(x − 3) − 2", "1/(x + 2) + 1". */
    private static function shifted(string $parent, int $h, int $k): string {
        $inner = self::poly([1, -$h]);
        $body = $h === 0 ? self::PARENTS[$parent] : ['sq' => "($inner)²", 'abs' => "|$inner|", 'sqrt' => "√($inner)", 'rec' => "1/($inner)", 'cube' => "($inner)³"][$parent];
        return $body . self::tail($k);
    }

    /** "f(x − 3) + 2", "f(x + 1)", "f(x) − 4". */
    private static function fShifted(int $h, int $k): string {
        return 'f(' . self::poly([1, -$h]) . ')' . self::tail($k);
    }

    /** "3 units right and 2 units down". */
    private static function moved(int $h, int $k): string {
        $part = static fn(int $n, string $positive, string $negative): string => abs($n) . (abs($n) === 1 ? ' unit ' : ' units ') . ($n > 0 ? $positive : $negative);
        return implode(' and ', array_filter([$h === 0 ? '' : $part($h, 'right', 'left'), $k === 0 ? '' : $part($k, 'up', 'down')]));
    }

    /** Wrong answers that are shifts: [how it is said by $say, [h, k]], for every shift that is not (0, 0). */
    private static function shifts(array $list, callable $say): array {
        $out = [];
        foreach ($list as [$h, $k]) {
            if ($h !== 0 || $k !== 0) {
                $out[] = [$say($h, $k), [$h, $k]];
            }
        }
        return $out;
    }

    private static function gen_graph_shifts(): ?array {
        $kind = self::r(1, 13);
        [$h, $k] = [self::nz(-7, 7), self::nz(-7, 7)];
        if (self::r(1, 6) === 1 && !in_array($kind, [3, 4, 8, 9], true)) {
            [$h, $k] = self::pick([[$h, 0], [0, $k]]);      // sometimes only one of the two
        }
        if (abs($h) === abs($k)) {
            return null;
        }
        $mistakes = [[-$h, $k], [$h, -$k], [-$h, -$k], [$k, $h], [-$k, -$h], [$k, -$h], [-$k, $h]];
        if ($kind <= 2) {
            [$a, $b] = [self::r(-9, 9), self::r(-9, 9)];
            $form = self::fShifted($h, $k);
            return self::choices('image of a point', 'The point ' . self::pt($a, $b) . " is on the graph of y = f(x). Which point must be on the graph of\ny = $form?", self::pt($a + $h, $b + $k), [$a + $h, $b + $k],
                self::pts([[$a, $b], ...array_map(static fn(array $s): array => [$a + $s[0], $b + $s[1]], $mistakes)]), ['P' => [$a, $b], 'form' => $form]);
        }
        if ($kind <= 4) {
            // The vertex, the starting point or the asymptotes: (h, k).
            $parent = self::pick(['sq', 'abs', 'sqrt', 'rec', 'sq', 'abs']);
            $lead = $parent === 'rec' ? 1 : self::pick([1, 1, 1, -1, 2, -2]);
            $expr = ($lead === 1 ? '' : ($lead === -1 ? '−' : self::m($lead))) . self::shifted($parent, $h, 0) . self::tail($k);
            if ($parent === 'rec') {
                $say = static fn(int $h, int $k): string => 'x = ' . self::m($h) . ' and y = ' . self::m($k);
                return self::choices('asymptotes of a shifted 1/x', "What are the asymptotes of the graph of\ny = $expr?", $say($h, $k), [$h, $k], self::shifts([...$mistakes, [0, $k], [$h, 0]], $say), ['func' => $expr]);
            }
            $what = $parent === 'sqrt' ? 'starting point' : 'vertex';
            $ask = $parent === 'sqrt' ? "At which point does the graph of\ny = $expr\nstart?" : "What is the vertex of the graph of\ny = $expr?";
            return self::choices($what . ' of a shifted ' . self::PARENTS[$parent], $ask, self::pt($h, $k), [$h, $k], self::pts([...$mistakes, [0, $k], [$h, 0]]), ['func' => $expr, 'what' => $what]);
        }
        if ($kind <= 6) {
            $parent = self::pick(array_keys(self::PARENTS));
            $name = self::PARENTS[$parent];
            $shown = self::shifted($parent, $h, $k);
            if ($kind === 5) {
                // From the words to the equation.
                $say = static fn(int $h, int $k): string => 'y = ' . self::shifted($parent, $h, $k);
                return self::choices('equation after a described shift', "The graph of y = $name is moved " . self::moved($h, $k) . '. Which is its new equation?', "y = $shown", [$h, $k], self::shifts([...$mistakes, [$h + $k, 0], [0, $h + $k]], $say),
                    ['parent' => $parent, 'moved' => self::moved($h, $k)]);
            }
            return self::choices('describe the shift', "The graph of\ny = $shown\nis the graph of y = $name moved:", self::moved($h, $k), [$h, $k], self::shifts($mistakes, [self::class, 'moved']), ['parent' => $parent, 'func' => $shown]);
        }
        if ($kind === 7) {
            // A parabola in standard form: replace x by x − h and add k.
            if ($h === 0) {
                return null;
            }
            [$a, $b, $c] = [self::pick([1, 1, -1, 2]), self::nz(-6, 6), self::r(-9, 9)];
            $to = static fn(int $h, int $k): array => [$a, $b - 2 * $a * $h, $a * $h * $h - $b * $h + $c + $k];
            $wrong = [$to(-$h, $k), $to($h, -$k), $to(-$h, -$k), [$a, $b, $c + $k], [$a, $b, $c - $b * $h + $k], [$a, $b - $h, $c + $k], [$a, $b + $h, $c + $k], [$a, $b - 2 * $a * $h, $c + $k]];
            return self::choices('shift a parabola in standard form', "The parabola\ny = " . self::poly([$a, $b, $c]) . "\nis moved " . self::moved($h, $k) . '. Which is its new equation?', 'y = ' . self::poly($to($h, $k)), $to($h, $k),
                array_map(static fn(array $w): array => ['y = ' . self::poly($w), $w], $wrong), ['func' => self::poly([$a, $b, $c]), 'moved' => self::moved($h, $k)]);
        }
        if ($kind === 8) {
            // The domain moves with h and the range with k.
            $d1 = self::r(-8, 2);
            $d2 = $d1 + self::r(3, 9);
            $r1 = self::r(-8, 2);
            $r2 = $r1 + self::r(3, 9);
            $which = self::pick(['domain', 'range']);
            $v = $which === 'domain' ? 'x' : 'y';
            $in = static fn(int $lo, int $hi, string $v): string => self::between(self::m($lo), self::m($hi), false, $v);
            $set = static fn(array $ends): array => [$in($ends[0], $ends[1], $v), $ends];
            [$lo, $hi, $by, $not] = $which === 'domain' ? [$d1, $d2, $h, $k] : [$r1, $r2, $k, $h];
            [$olo, $ohi] = $which === 'domain' ? [$r1, $r2] : [$d1, $d2];
            $form = self::fShifted($h, $k);
            [$domain, $range] = [$in($d1, $d2, 'x'), $in($r1, $r2, 'y')];
            return self::choices("$which after a shift", "A function f has domain $domain and range $range. What is the $which of\ny = $form?", $in($lo + $by, $hi + $by, $v), [$lo + $by, $hi + $by],
                array_map($set, [[$lo - $by, $hi - $by], [$lo + $not, $hi + $not], [$lo - $not, $hi - $not], [$lo, $hi], [$olo + $by, $ohi + $by], [$olo + $not, $ohi + $not]]),
                ['domain' => [$d1, $d2], 'range' => [$r1, $r2], 'form' => $form, 'which' => $which]);
        }
        if ($kind === 9) {
            $down = self::r(1, 3) === 1;
            $expr = ($down ? '−' : '') . self::shifted('sqrt', $h, $k);
            $which = self::pick(['domain', 'range']);
            if ($which === 'domain') {
                return self::mc('domain of a shifted root', "What is the domain of\ny = $expr?", 'x ≥ ' . self::m($h),
                    ['x ≥ ' . self::m(-$h), 'x ≥ ' . self::m($k), 'x ≤ ' . self::m($h), 'x > ' . self::m($h), 'all real numbers', 'x ≥ 0', 'x ≥ ' . self::m(-$k)], ['func' => $expr, 'which' => $which, 'special' => [$h, -$h, $k, -$k, 0]]);
            }
            [$keep, $lose] = $down ? ['≤', '≥'] : ['≥', '≤'];
            return self::mc('range of a shifted root' . ($down ? ', upside down' : ''), "What is the range of\ny = $expr?", "y $keep " . self::m($k),
                ["y $lose " . self::m($k), "y $keep " . self::m(-$k), "y $keep " . self::m($h), "y $keep 0", 'all real numbers', "y $keep " . self::m(-$h), "y $lose " . self::m(-$k)], ['func' => $expr, 'which' => $which, 'special' => [$h, -$h, $k, -$k, 0]]);
        }
        if ($kind === 10) {
            [$a, $b] = [self::r(-9, 9), self::r(-9, 9)];
            $form = self::fShifted($h, $k);
            return self::whole('a value of the shifted function', 'Suppose f(' . self::m($a) . ') = ' . self::m($b) . " and g(x) = $form. What is g(" . self::m($a + $h) . ')?', $b + $k, ['P' => [$a, $b], 'form' => $form, 'at' => $a + $h]);
        }
        if ($kind === 11) {
            if ($h === 0) {
                return null;
            }
            $z = self::r(-9, 9);
            $form = self::fShifted($h, 0);
            return self::whole('zero after a horizontal shift', 'The graph of y = f(x) crosses the x-axis only at x = ' . self::m($z) . ". At what value of x does the graph of\ny = $form\ncross the x-axis?", $z + $h, ['zero' => $z, 'form' => $form]);
        }
        // From one shifted graph to another: subtract.
        $parent = self::pick(['sq', 'abs', 'sqrt', 'cube']);
        [$h1, $k1] = [self::r(-6, 6), self::r(-6, 6)];
        [$h2, $k2] = [$h1 + $h, $k1 + $k];
        [$from, $to] = [self::shifted($parent, $h1, $k1), self::shifted($parent, $h2, $k2)];
        return self::choices('from one shifted graph to another', "How is the graph of\ny = $from\nmoved to get the graph of\ny = $to?", self::moved($h, $k), [$h, $k], self::shifts([...$mistakes, [$h2, $k2], [-$h2, $k2], [$h1 + $h2, $k1 + $k2]], [self::class, 'moved']),
            ['from' => $from, 'to' => $to]);
    }

    // ---- reflecting and stretching graphs ---------------------------------------------------

    /**
     * A change to y = f(x), by name, with its number n and its constant c: [how it is written, where it sends the point
     * (a, b) of the graph of f (null when that is not at whole numbers)].
     */
    private static function change(string $id, int $n, int $c, array $p): array {
        [$a, $b] = $p;
        $div = static fn(int $t): ?int => $t % $n === 0 ? intdiv($t, $n) : null;
        $all = [
            'neg' => ['−f(x)', $a, -$b], 'flip' => ['f(−x)', -$a, $b], 'both' => ['−f(−x)', -$a, -$b],
            'vs' => ["{$n}f(x)", $a, $n * $b], 'vsh' => ["(1/$n)f(x)", $a, $div($b)], 'hs' => ["f({$n}x)", $div($a), $b], 'hst' => ["f(x/$n)", $n * $a, $b],
            'negvs' => ["−{$n}f(x)", $a, -$n * $b], 'fliphs' => ["f(−{$n}x)", $div(-$a), $b], 'abs' => ['|f(x)|', $a, abs($b)], 'absin' => ['f(|x|)', -abs($a), $b],
            'vs+c' => ["{$n}f(x)" . self::tail($c), $a, $n * $b + $c], 'vs(c)' => ["$n(f(x)" . self::tail($c) . ')', $a, $n * ($b + $c)], 'neg+c' => ['−f(x)' . self::tail($c), $a, -$b + $c],
        ];
        [$text, $x, $y] = $all[$id];
        return [$text, $x === null || $y === null ? null : [$x, $y]];
    }

    /** A step done to a graph, in words: ['reflect_x'], ['reflect_y'], ['vstretch', n], ['up', c] (down when c < 0), ['right', c] (left when c < 0). */
    private static function stepWords(array $step): string {
        [$type, $n] = [$step[0], $step[1] ?? 0];
        $units = abs($n) === 1 ? 'unit' : 'units';
        return ['reflect_x' => 'reflected in the x-axis', 'reflect_y' => 'reflected in the y-axis', 'vstretch' => "stretched vertically by a factor of $n",
                'up' => 'moved ' . ($n > 0 ? 'up' : 'down') . ' ' . abs($n) . " $units", 'right' => 'moved ' . ($n > 0 ? 'right' : 'left') . ' ' . abs($n) . " $units"][$type];
    }

    /** Where a step sends a point of a graph. */
    private static function stepPoint(array $step, array $p): array {
        [$x, $y] = $p;
        $n = $step[1] ?? 0;
        return ['reflect_x' => [$x, -$y], 'reflect_y' => [-$x, $y], 'vstretch' => [$x, $n * $y], 'up' => [$x, $y + $n], 'right' => [$x + $n, $y]][$step[0]];
    }

    /** What a step makes of y = ax² + bx + c, as [a, b, c]. */
    private static function stepQuadratic(array $step, array $q): array {
        [$a, $b, $c] = $q;
        $n = $step[1] ?? 0;
        return ['reflect_x' => [-$a, -$b, -$c], 'reflect_y' => [$a, -$b, $c], 'vstretch' => [$n * $a, $n * $b, $n * $c], 'up' => [$a, $b, $c + $n], 'right' => [$a, $b - 2 * $a * $n, $a * $n * $n - $b * $n + $c]][$step[0]];
    }

    /** Two steps for which the order matters, in a random order. */
    private static function twoSteps(): array {
        $n = self::pick([2, 3]);
        $c = self::nz(-6, 6);
        return self::shuffled(self::pick([[['vstretch', $n], ['up', $c]], [['reflect_x'], ['up', $c]], [['reflect_y'], ['right', $c]], [['vstretch', $n], ['up', $c]]]));
    }

    private static function gen_graph_reflect_stretch(): ?array {
        $kind = self::r(1, 15);
        if ($kind >= 14) {
            return self::bank('ha2_graph_reflect_stretch');
        }
        $n = self::pick([2, 2, 3]);
        $c = self::nz(-6, 6);
        [$u, $v] = [self::r(1, 4), self::r(1, 4)];
        $ids = ['neg', 'flip', 'both', 'vs', 'vsh', 'hs', 'hst', 'negvs', 'fliphs', 'abs', 'absin', 'vs+c', 'vs(c)', 'neg+c'];
        $in = static fn(array $ends, string $v): array => [self::between(self::m($ends[0]), self::m($ends[1]), false, $v), $ends];
        if ($kind <= 3) {
            // Where a point of the graph goes.
            $id = self::pick([1 => ['neg', 'flip', 'both', 'neg+c'], 2 => ['vs', 'vsh', 'hs', 'hst', 'negvs', 'fliphs', 'hs', 'hst'], 3 => ['abs', 'absin', 'vs+c', 'vs(c)', 'vs+c', 'vs(c)']][$kind]);
            [$a, $b] = [$n * $u * self::pick([1, -1]), $n * $v * self::pick([1, -1])];
            if ($id === 'abs') {
                $b = -abs($b);
            } elseif ($id === 'absin') {
                $a = abs($a);
            }
            if (abs($a) === abs($b)) {
                return null;
            }
            [$form, $image] = self::change($id, $n, $c, [$a, $b]);
            $wrong = [[$a, -$b], [-$a, $b], [-$a, -$b], [$b, $a]];
            foreach ($ids as $other) {
                $to = self::change($other, $n, $c, [$a, $b])[1];
                if ($to !== null) {
                    $wrong[] = $to;
                }
            }
            if (in_array($id, ['vs+c', 'vs(c)', 'neg+c'], true)) {
                array_push($wrong, [$a + $c, $n * $b], [$a, $b + $c], [$n * $a, $b + $c]);
            }
            $wrong = array_values(array_filter($wrong, static fn(array $w): bool => $w !== [$a, $b]));
            $tag = [1 => 'a point under a reflection', 2 => 'a point under a stretch or a shrink', 3 => 'a point, two steps'][$kind];
            return self::choices(in_array($id, ['abs', 'absin'], true) ? 'a point under |f(x)| or f(|x|)' : $tag, 'The point ' . self::pt($a, $b) . " is on the graph of y = f(x). Which of these points must be on the graph of\ny = $form?",
                self::pt($image[0], $image[1]), $image, self::pts($wrong), ['P' => [$a, $b], 'form' => $form]);
        }
        if ($kind === 4) {
            // The zeros: only what happens to x matters.
            [$z1, $z2] = [-$n * $u, $n * $v];
            if ($u === $v) {
                return null;
            }
            $id = self::pick(['neg', 'vs', 'abs', 'flip', 'hs', 'hst', 'absin', 'fliphs', 'hs', 'hst', 'absin', 'flip']);
            $form = self::change($id, $n, $c, [0, 0])[0];
            $sets = ['same' => [$z1, $z2], 'flip' => [-$z2, -$z1], 'hs' => [intdiv($z1, $n), intdiv($z2, $n)], 'hst' => [$n * $z1, $n * $z2], 'absin' => [-$z2, $z2], 'fliphs' => [intdiv(-$z2, $n), intdiv(-$z1, $n)], 'left' => [$z1, -$z1],
                     'far' => [-$n * $z2, -$n * $z1], 'in' => [0, $z2]];
            $say = static fn(array $z): array => [self::m($z[0]) . ' and ' . self::m($z[1]), $z];
            $right = $sets[in_array($id, ['neg', 'vs', 'abs'], true) ? 'same' : $id];
            return self::choices('zeros: ' . (in_array($id, ['neg', 'vs', 'abs'], true) ? 'they stay' : ($id === 'absin' ? 'f(|x|)' : 'they move')), 'The zeros of f are ' . self::m($z1) . ' and ' . self::m($z2) . ", and it has no others. What are the zeros of\ny = $form?",
                $say($right)[0], $right, array_map($say, array_values($sets)), ['zeros' => [$z1, $z2], 'form' => $form]);
        }
        if ($kind === 5) {
            $id = self::pick(['neg', 'flip', 'both', 'vs', 'vsh', 'hs', 'negvs', 'abs', 'absin', 'vs+c', 'vs(c)', 'neg+c', 'vs+c', 'vs(c)']);
            $b = $n * $v * ($id === 'abs' ? -1 : self::pick([1, -1]));
            [$form, $image] = self::change($id, $n, $c, [0, $b]);
            return self::whole('y-intercept', 'The graph of y = f(x) crosses the y-axis at ' . self::pt(0, $b) . ". At what value of y does the graph of\ny = $form\ncross the y-axis?", $image[1], ['intercept' => $b, 'form' => $form]);
        }
        if ($kind <= 7) {
            // The range: what happens to y. The domain: what happens to x.
            if ($u === $v) {
                return null;
            }
            [$lo, $hi] = [-$n * $u, $n * $v];
            $which = $kind === 6 ? 'range' : 'domain';
            $id = self::pick($which === 'range' ? ['neg', 'vs', 'negvs', 'abs', 'abs', 'flip', 'hs', 'vs+c', 'neg+c', 'vsh'] : ['hs', 'hst', 'flip', 'fliphs', 'neg', 'vs', 'absin', 'absin', 'hs', 'hst']);
            $form = self::change($id, $n, $c, [0, 0])[0];
            $big = max(-$lo, $hi);
            if ($which === 'range') {
                $y = static fn(int $t): int => self::change($id, $n, $c, [0, $t])[1][1];
                $right = $id === 'abs' ? [0, $big] : [min($y($lo), $y($hi)), max($y($lo), $y($hi))];
                $wrong = [[$lo, $hi], [-$hi, -$lo], [$n * $lo, $n * $hi], [intdiv($lo, $n), intdiv($hi, $n)], [0, $hi], [0, $big], [min(-$lo, $hi), $big], [$n * $lo + $c, $n * $hi + $c], [$lo + $c, $hi + $c], [$c - $hi, $c - $lo],
                          [-$n * $hi, -$n * $lo], [0, -$lo]];
            } else {
                $right = ['hs' => [intdiv($lo, $n), intdiv($hi, $n)], 'hst' => [$n * $lo, $n * $hi], 'flip' => [-$hi, -$lo], 'fliphs' => [intdiv(-$hi, $n), intdiv(-$lo, $n)], 'neg' => [$lo, $hi], 'vs' => [$lo, $hi], 'absin' => [-$hi, $hi]][$id];
                $wrong = [[$lo, $hi], [-$hi, -$lo], [$n * $lo, $n * $hi], [intdiv($lo, $n), intdiv($hi, $n)], [-$hi, $hi], [$lo, -$lo], [intdiv(-$hi, $n), intdiv(-$lo, $n)], [0, $hi], [-$n * $hi, -$n * $lo]];
            }
            $v2 = $which === 'range' ? 'y' : 'x';
            [$r1, $r2] = [-self::r(1, 9), self::r(1, 9)];
            [$domain, $range] = $which === 'range' ? [$in([$r1, $r2], 'x')[0], $in([$lo, $hi], 'y')[0]] : [$in([$lo, $hi], 'x')[0], $in([$r1, $r2], 'y')[0]];
            return self::choices("$which: " . (in_array($id, ['abs', 'absin'], true) ? 'absolute value' : ($right === [$lo, $hi] ? 'it stays' : 'it changes')), "A function f has domain $domain and range $range. What is the $which of\ny = $form?",
                $in($right, $v2)[0], $right, array_map(static fn(array $w): array => $in($w, $v2), $wrong),
                ['domain' => $which === 'range' ? [$r1, $r2] : [$lo, $hi], 'range' => $which === 'range' ? [$lo, $hi] : [$r1, $r2], 'form' => $form, 'which' => $which]);
        }
        if ($kind === 8) {
            // Which single transformation takes one equation to the other.
            $b = 2 * self::nz(-3, 3);
            $half = intdiv($b, 2);
            $n = self::pick([2, 3]);
            $rest = ($half < 0 ? ' − ' : ' + ') . (abs($half) === 1 ? '' : abs($half)) . 'x';
            $options = [
                ['a reflection in the x-axis', self::poly([-1, -$b, 0])],
                ['a reflection in the y-axis', self::poly([1, -$b, 0])],
                ["a vertical stretch: every point $n times as far from the x-axis", self::poly([$n, $n * $b, 0])],
                ["a horizontal shrink: every point 1/$n as far from the y-axis", self::poly([$n * $n, $n * $b, 0])],
                ['a horizontal stretch: every point 2 times as far from the y-axis', 'x²/4' . $rest],
                ['a vertical shrink: every point 1/2 as far from the x-axis', 'x²/2' . $rest],
            ];
            $at = self::r(0, 5);
            $from = self::poly([1, $b, 0]);
            return self::mc('which transformation: ' . explode(':', $options[$at][0])[0], "Which transformation takes the graph of\ny = $from\nto the graph of\ny = {$options[$at][1]}?", $options[$at][0],
                array_column($options, 0), ['from' => $from, 'to' => $options[$at][1]]);
        }
        if ($kind === 9) {
            // Two steps in an order: where a point goes.
            $steps = self::twoSteps();
            [$a, $b] = [self::nz(-8, 8), self::nz(-8, 8)];
            $run = static fn(array $steps, array $p): array => array_reduce($steps, static fn(array $at, array $step): array => self::stepPoint($step, $at), $p);
            $image = $run($steps, [$a, $b]);
            $swap = static fn(array $step): array => [['reflect_x' => 'reflect_y', 'reflect_y' => 'reflect_x', 'up' => 'right', 'right' => 'up', 'vstretch' => 'vstretch'][$step[0]], ...array_slice($step, 1)];
            $wrong = [$run(array_reverse($steps), [$a, $b]), $run([$steps[0]], [$a, $b]), $run([$steps[1]], [$a, $b]), $run(array_map($swap, $steps), [$a, $b]), $run(array_reverse(array_map($swap, $steps)), [$a, $b]),
                      $run([$steps[0], $swap($steps[1])], [$a, $b]), $run([$swap($steps[0]), $steps[1]], [$a, $b])];
            return self::choices('two steps: where a point goes', 'The graph of y = f(x) is first ' . self::stepWords($steps[0]) . ' and then ' . self::stepWords($steps[1]) . '. Where does its point ' . self::pt($a, $b) . ' go?',
                self::pt($image[0], $image[1]), $image, self::pts($wrong), ['P' => [$a, $b], 'graph steps' => $steps]);
        }
        if ($kind <= 11) {
            // The equation after one step or two, for a parabola.
            $q = self::pick([[1, 0, -4], [1, -4, 0], [1, 2, 0], [1, -2, -3], [1, 0, -9], [1, 6, 5]]);
            $run = static fn(array $steps): array => array_reduce($steps, static fn(array $at, array $step): array => self::stepQuadratic($step, $at), $q);
            $two = self::r(1, 3) >= 2;
            $steps = $two ? self::twoSteps() : [self::pick([['reflect_x'], ['reflect_y'], ['vstretch', $n], ['right', $c], ['up', $c]])];
            $right = $run($steps);
            if ($right === $q) {
                return null;
            }
            $turn = static fn(array $step): array => isset($step[1]) && $step[0] !== 'vstretch' ? [$step[0], -$step[1]] : [$step[0] === 'reflect_x' ? 'reflect_y' : ($step[0] === 'reflect_y' ? 'reflect_x' : $step[0]), ...array_slice($step, 1)];
            $wrong = [$run(array_map($turn, $steps)), $run([['reflect_x']]), $run([['reflect_y']]), $run([['vstretch', $n]]), $run([['up', $c]]), $run([['up', -$c]]), $run([['right', $c]]), $run([['right', -$c]])];
            if ($two) {
                array_unshift($wrong, $run(array_reverse($steps)), $run([$steps[0]]), $run([$steps[1]]), $run([$steps[0], $turn($steps[1])]), $run([$turn($steps[0]), $steps[1]]));
                $wrong = array_slice($wrong, 0, 8);
            }
            $words = $two ? self::stepWords($steps[0]) . ' and then ' . self::stepWords($steps[1]) : self::stepWords($steps[0]);
            return self::choices(($two ? 'two steps' : 'one step') . ': the new equation', 'The graph of y = ' . self::poly($q) . " is $words. Which is its new equation?", 'y = ' . self::poly($right), $right,
                array_map(static fn(array $w): array => ['y = ' . self::poly($w), $w], $wrong), ['func' => self::poly($q), 'graph steps' => $steps]);
        }
        if ($kind === 12) {
            // The same for y = √x: each answer is told from the others by what it comes to at three numbers.
            $options = [
                [['reflect_x'], '−√x', static fn(float $x): ?float => $x < 0 ? null : -sqrt($x)],
                [['reflect_y'], '√(−x)', static fn(float $x): ?float => $x > 0 ? null : sqrt(-$x)],
                [['vstretch', $n], "{$n}√x", static fn(float $x): ?float => $x < 0 ? null : $n * sqrt($x)],
                [['right', $c], '√(' . self::poly([1, -$c]) . ')', static fn(float $x): ?float => $x < $c ? null : sqrt($x - $c)],
                [['up', $c], '√x' . self::tail($c), static fn(float $x): ?float => $x < 0 ? null : sqrt($x) + $c],
                [null, '−√(−x)', static fn(float $x): ?float => $x > 0 ? null : -sqrt(-$x)],
                [null, '√(' . self::poly([1, $c]) . ')', static fn(float $x): ?float => $x < -$c ? null : sqrt($x + $c)],
                [null, '√x' . self::tail(-$c), static fn(float $x): ?float => $x < 0 ? null : sqrt($x) - $c],
                [null, "√({$n}x)", static fn(float $x): ?float => $x < 0 ? null : sqrt($n * $x)],
            ];
            $key = static fn(callable $f): array => array_map(static fn(float $x) => ($y = $f($x)) === null ? null : round($y, 6), [-7.3, 2.3, 11.9]);
            $at = self::r(0, 4);
            $wrong = [];
            foreach ($options as $i => [, $text, $f]) {
                if ($i !== $at) {
                    $wrong[] = ["y = $text", $key($f)];
                }
            }
            return self::choices('one step: the new equation of a root', 'The graph of y = √x is ' . self::stepWords($options[$at][0]) . '. Which is its new equation?', 'y = ' . $options[$at][1], $key($options[$at][2]), $wrong,
                ['func' => '√x', 'graph steps' => [$options[$at][0]]]);
        }
        // The greatest value: outside changes move its height, inside changes move where it is.
        $top = self::r(2, 9);
        $at = $n * $u * self::pick([1, -1]);
        $ask = self::pick(['value', 'where']);
        $id = self::pick($ask === 'value' ? ['vs', 'vs+c', 'flip', 'hs', 'neg', 'neg+c', 'negvs', 'vs(c)'] : ['hs', 'flip', 'hst', 'vs', 'neg', 'fliphs', 'hs', 'hst']);
        [$form, $image] = self::change($id, $n, $c, [$at, $top]);
        $extreme = in_array($id, ['neg', 'neg+c', 'negvs'], true) ? 'least' : 'greatest';
        $given = ['top' => $top, 'at' => $at, 'form' => $form, 'ask' => $ask, 'extreme' => $extreme];
        $intro = "The greatest value of f(x) is $top, and f reaches it only at x = " . self::m($at) . '.';
        if ($ask === 'value') {
            return self::whole("the $extreme value", "$intro What is the $extreme value of\ny = $form?", $image[1], $given);
        }
        return self::whole("where the $extreme value is", "$intro At what value of x does\ny = $form\nreach its $extreme value?", $image[0], $given);
    }
}
