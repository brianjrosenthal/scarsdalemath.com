<?php
declare(strict_types=1);

/**
 * The conic sections unit of "Hard Algebra II" (HardAlgebra2Puzzles): telling
 * the conics apart from their equations, circles (any center), ellipses and
 * hyperbolas centered at the origin, the equilateral hyperbola xy = k, and
 * half-conics (y = √(r² − x²) and its relatives). There are no pictures:
 * a graph is described by its equation, its points and its features.
 *
 * 'given' holds, for the tests: 'eq' ([left, right] of the equation on the
 * page, in x and y), 'func' ([the letter on the left, the expression] of a
 * half-conic), and the numbers a question was made from.
 */
final class HardAlgebra2Conics {
    use HardAlgebra2Core;

    public const UNIT = 'conics';

    public const SKILLS = [
        'ha2_conic_identify' => ['title' => 'Which conic is it?',
            'trick' => 'Bring both squares to one side. x² and y² with the SAME coefficient: a circle. Same sign, different coefficients: an ellipse. OPPOSITE signs: a hyperbola (so is xy = k). Only one of the letters squared: a parabola. Then look at the constant: a sum of squares equal to a negative number has no graph, and equal to 0 it is a single point.'],
        'ha2_circles' => ['title' => 'Circles',
            'trick' => '(x − h)² + (y − k)² = r² has center (h, k): the signs FLIP, and the right side is r SQUARED. From x² + y² + Dx + Ey + F = 0, complete both squares. A circle from a diameter: the center is the midpoint, the radius is HALF the diameter. A point is inside when the left side comes to less than r², on when equal, outside when more.'],
        'ha2_ellipses' => ['title' => 'Ellipses centered at the origin',
            'trick' => 'For ax² + by² = c set y = 0 for the x-intercepts and x = 0 for the y-intercepts. In x²/a² + y²/b² = 1 the intercepts are ±a and ±b: the SQUARE ROOTS of the numbers underneath. The major axis is the longer one and its length is TWICE the intercept. The domain runs between the x-intercepts and the range between the y-intercepts.'],
        'ha2_hyperbolas' => ['title' => 'Hyperbolas',
            'trick' => 'The square with the POSITIVE sign (once the constant is positive) tells which axis the hyperbola crosses: set the other letter to 0 for the vertices. It never crosses the other axis. For the asymptotes replace the constant by 0: b²x² = a²y² gives y = ±(b/a)x. xy = k is an equilateral hyperbola whose asymptotes are the axes: quadrants I and III when k > 0, II and IV when k < 0, and y = k/x is inverse variation.'],
        'ha2_half_conics' => ['title' => 'Half-conics',
            'trick' => 'A square root is never negative. y = √(…) is an UPPER half (y ≥ 0), y = −√(…) a lower half, x = √(…) a RIGHT half. Square both sides to see which conic: y = √(r² − x²) gives the circle x² + y² = r², y = (b/a)√(a² − x²) an ellipse, y = √(x² − a²) a hyperbola, y = √x the parabola x = y². The domain is where the inside of the root is not negative.'],
    ];

    public const LESSONS = [
        'ha2_conic_identify' => [
            ['What is the graph of 4x² = 36 − 9y²?', ['Bring the squares together: 4x² + 9y² = 36.', 'Both letters squared, the same sign, different coefficients (4 and 9).'], 'an ellipse'],
            ['What is the graph of 3x² − 3y² = 12?', ['The squares have OPPOSITE signs. Equal coefficients do not make it a circle: the signs decide first.'], 'a hyperbola'],
            ['What is the graph of x² + y² − 6x + 4y + 13 = 0?', ['Complete the squares: (x − 3)² + (y + 2)² = −13 + 9 + 4 = 0.', 'A sum of squares is 0 only when both are 0: x = 3 and y = −2.'], 'a single point, (3, −2)'],
            ['What is the graph of xy = −8?', ['x times y is constant: y = −8/x, inverse variation.', 'An equilateral hyperbola, in quadrants II and IV because the product is negative. Its asymptotes are the axes.'], 'a hyperbola'],
        ],
        'ha2_circles' => [
            ['Center and radius of (x + 2)² + (y − 5)² = 12', ['x + 2 is x − (−2): the center is (−2, 5). The signs flip.', 'The right side is r², so r = √12 = 2√3.'], 'center (−2, 5), radius 2√3'],
            ['Center and radius of x² + y² − 6x + 8y − 11 = 0', ['Group: (x² − 6x) + (y² + 8y) = 11.', 'Add 9 and 16 to both sides: (x − 3)² + (y + 4)² = 36.'], 'center (3, −4), radius 6'],
            ['The circle with a diameter from (−1, 2) to (5, 10)', ['The center is the midpoint: (2, 6).', 'The radius is the distance from (2, 6) to (5, 10): √(9 + 16) = 5.'], '(x − 2)² + (y − 6)² = 25'],
            ['Is (4, −1) inside, on or outside x² + y² = 16?', ['Put it in: 16 + 1 = 17.', '17 is more than 16, so the point is farther from the center than the radius.'], 'outside'],
        ],
        'ha2_ellipses' => [
            ['Intercepts and axes of 4x² + 9y² = 36', ['Set y = 0: 4x² = 36, x = ±3. Set x = 0: 9y² = 36, y = ±2.', 'The longer axis is along the x-axis, from −3 to 3.'], 'x-intercepts ±3, y-intercepts ±2; major axis 6 long, minor axis 4 long'],
            ['Intercepts of x²/16 + y²/25 = 1', ['The number UNDER x² is the square of the x-intercept: x = ±4. Under y²: y = ±5.', 'The bigger number is under y², so the major axis is vertical, 10 long.'], '(±4, 0) and (0, ±5)'],
            ['The ellipse with x-intercepts ±2 and y-intercepts ±7', ['x²/2² + y²/7² = 1.'], 'x²/4 + y²/49 = 1, which is 49x² + 4y² = 196'],
        ],
        'ha2_hyperbolas' => [
            ['Vertices and asymptotes of 4x² − 9y² = 36', ['Set y = 0: x = ±3. Set x = 0: −9y² = 36 has no solution, so it never crosses the y-axis.', 'Asymptotes: replace 36 by 0. 4x² = 9y², so y = ±(2/3)x.'], 'vertices (±3, 0), asymptotes y = ±(2/3)x'],
            ['Which axis does 4y² − x² = 16 cross?', ['The positive square is y²: set x = 0 and y = ±2. Set y = 0: −x² = 16 is impossible.', 'Domain: all real numbers. Range: y ≤ −2 or y ≥ 2.'], 'the y-axis, at (0, ±2)'],
            ['Describe xy = −12', ['y = −12/x: y varies inversely as x.', 'The product is negative, so x and y have opposite signs: quadrants II and IV. The axes are the asymptotes.', 'When x = 8, y = −12/8 = −3/2.'], 'an equilateral hyperbola in quadrants II and IV'],
            ['The hyperbola with vertices (0, ±3) and asymptotes y = ±(3/2)x', ['The vertices are on the y-axis, so y² comes first: y²/9 − x²/a² = 1.', 'The slope of the asymptotes is 3/a = 3/2, so a = 2.'], 'y²/9 − x²/4 = 1'],
        ],
        'ha2_half_conics' => [
            ['What is the graph of y = −√(25 − x²)?', ['Square both sides: y² = 25 − x², so x² + y² = 25: a circle of radius 5.', 'But y is minus a square root, so y ≤ 0: only the lower half.', 'Domain −5 ≤ x ≤ 5, range −5 ≤ y ≤ 0.'], 'the lower half of the circle x² + y² = 25'],
            ['What is the graph of x = √(9 − y²)?', ['Squaring: x² + y² = 9. Here it is x that is a square root, so x ≥ 0.'], 'the right half of the circle x² + y² = 9'],
            ['What is the graph of y = (2/3)√(9 − x²)?', ['Square: y² = (4/9)(9 − x²), so 9y² = 36 − 4x², which is 4x² + 9y² = 36.', 'An ellipse, and y ≥ 0. Domain −3 ≤ x ≤ 3, range 0 ≤ y ≤ 2.'], 'the upper half of the ellipse 4x² + 9y² = 36'],
            ['Write the lower half of the hyperbola x² − y² = 16 as a function', ['Solve for y: y² = x² − 16, so y = ±√(x² − 16).', 'The lower half takes the minus sign. Domain: x ≤ −4 or x ≥ 4.'], 'y = −√(x² − 16)'],
        ],
    ];

    public const BANKS = [
        'ha2_hyperbolas' => [
            ['What are the asymptotes of the equilateral hyperbola xy = 12?', 'the x-axis and the y-axis', ['y = x and y = −x', 'y = 12x and y = −12x', 'x = 12 and y = 12', 'it has no asymptotes']],
            ['What are the asymptotes of the hyperbola x² − y² = 16?', 'y = x and y = −x', ['the x-axis and the y-axis', 'y = 4x and y = −4x', 'x = 4 and x = −4', 'y = 16x and y = −16x']],
            ['At what angle do the asymptotes of the hyperbola x² − y² = 9 cross?', '90°', ['45°', '60°', '30°', 'they do not cross: they are parallel']],
            ['On the hyperbola xy = −8, as x takes larger and larger positive values, y:', 'is negative and gets closer and closer to 0', ['is positive and gets closer and closer to 0', 'grows without bound', 'gets closer and closer to −8', 'reaches 0']],
            ['Which values can x take on the hyperbola xy = 6?', 'every number except 0', ['every real number', 'positive numbers only', 'the numbers from −6 to 6', 'the numbers that are at least 6 or at most −6']],
            ['Which of these lines is a line of symmetry of the hyperbola xy = 4?', 'y = x', ['the x-axis', 'the y-axis', 'y = 4', 'x = 2']],
        ],
    ];

    /** What a graph can be, as it is offered as an answer. */
    private const NAMES = ['circle' => 'a circle', 'ellipse' => 'an ellipse that is not a circle', 'hyperbola' => 'a hyperbola', 'parabola' => 'a parabola',
                           'point' => 'a single point', 'none' => 'nothing: no point fits it', 'lines' => 'two lines that cross'];

    // ---- helpers of this unit ---------------------------------------------------------

    /** A point: "(3, −2)". A coordinate is a whole number, or already written. */
    private static function pt($x, $y): string {
        return '(' . (is_int($x) ? self::m($x) : $x) . ', ' . (is_int($y) ? self::m($y) : $y) . ')';
    }

    /** A sum of terms [coefficient, what it multiplies]: [[4, 'x²'], [−9, 'y²']] is "4x² − 9y²". */
    private static function sum(array $terms): string {
        $text = '';
        foreach ($terms as [$c, $body]) {
            if ($c === 0) {
                continue;
            }
            $piece = ($body !== '' && abs($c) === 1 ? '' : (string)abs($c)) . $body;
            $text .= $text === '' ? ($c < 0 ? '−' : '') . $piece : ($c < 0 ? ' − ' : ' + ') . $piece;
        }
        return $text === '' ? '0' : $text;
    }

    /** "(x − 3)²", "(y + 2)²", "x²". */
    private static function sq(string $v, int $h): string {
        return $h === 0 ? $v . '²' : '(' . $v . ($h > 0 ? ' − ' : ' + ') . abs($h) . ')²';
    }

    /** The circle with center (h, k): "(x − 3)² + (y + 2)² = 25". */
    private static function circle(int $h, int $k, $r2): string {
        return self::sq('x', $h) . ' + ' . self::sq('y', $k) . ' = ' . $r2;
    }

    /** "x²/9 + y²/4 = 1" (or with −, or y² first). */
    private static function standard(int $underX, int $underY, string $sign = '+', bool $yFirst = false): string {
        $x = $underX === 1 ? 'x²' : "x²/$underX";
        $y = $underY === 1 ? 'y²' : "y²/$underY";
        return ($yFirst ? "$y $sign $x" : "$x $sign $y") . ' = 1';
    }

    /** The ellipse with intercepts ±p and ±q, as [left, right]: "4x² + 9y²" = "36", or in standard form. */
    private static function ellipse(int $p, int $q, bool $standard): array {
        if ($standard) {
            return explode(' = ', self::standard($p * $p, $q * $q));
        }
        $g = self::gcd($p * $p, $q * $q);
        return [self::sum([[intdiv($q * $q, $g), 'x²'], [intdiv($p * $p, $g), 'y²']]), (string)intdiv($p * $p * $q * $q, $g)];
    }

    /**
     * A hyperbola as [left, right]. It crosses the x-axis at ±p when $axis is 'x' (x²/p² − y²/q² = 1) and the y-axis at ±q
     * when it is 'y' (y²/q² − x²/p² = 1); either way its asymptotes are y = ±(q/p)x. $form: 'standard', 'general', or
     * 'negative' (the constant is negative, so that the square with the minus sign is the one that counts).
     */
    private static function hyperbola(int $p, int $q, string $axis, string $form): array {
        if ($form === 'standard') {
            return explode(' = ', self::standard($p * $p, $q * $q, '−', $axis === 'y'));
        }
        $g = self::gcd($p * $p, $q * $q);
        [$a, $b, $c] = [intdiv($q * $q, $g), intdiv($p * $p, $g), intdiv($p * $p * $q * $q, $g)];
        $xFirst = ($axis === 'x') === ($form === 'general');
        return [$xFirst ? self::sum([[$a, 'x²'], [-$b, 'y²']]) : self::sum([[$b, 'y²'], [-$a, 'x²']]), self::m($form === 'general' ? $c : -$c)];
    }

    /** Two points, the one written first that comes first: "(−3, 0) and (3, 0)". */
    private static function onAxis(string $axis, int $from, int $to): string {
        [$lo, $hi] = [min($from, $to), max($from, $to)];
        return $axis === 'x' ? self::pt($lo, 0) . ' and ' . self::pt($hi, 0) : self::pt(0, $lo) . ' and ' . self::pt(0, $hi);
    }

    // ---- which conic ------------------------------------------------------------------

    /** An equation, [left, right], whose graph is that: 'circle', 'ellipse', 'hyperbola', 'parabola', 'point', 'none', 'lines'. */
    private static function conicEq(string $what): array {
        $a = self::r(1, 6);
        do {
            $b = self::r(1, 6);
        } while ($b === $a);
        $c = self::r(1, 12) * self::pick([1, 2, 3, 4]);
        if ($what === 'circle') {
            return [self::sum([[$a, 'x²'], [$a, 'y²']]), (string)($a * self::r(1, 30))];
        }
        if ($what === 'ellipse') {
            return [self::sum([[$a, 'x²'], [$b, 'y²']]), (string)$c];
        }
        if ($what === 'point') {
            return [self::sum([[$a, 'x²'], [self::pick([$a, $b]), 'y²']]), '0'];
        }
        if ($what === 'none') {
            return [self::sum([[$a, 'x²'], [self::pick([$a, $b]), 'y²']]), self::m(-$c)];
        }
        if ($what === 'lines') {
            return [self::sum([[$a, 'x²'], [-self::pick([$a, $b]), 'y²']]), '0'];
        }
        if ($what === 'hyperbola') {
            $b = self::pick([$a, $b, $b]);
            $form = self::r(1, 5);
            if ($form === 1) {
                return ['xy', self::m(self::nz(-12, 12))];
            }
            return [$form <= 3 ? self::sum([[$a, 'x²'], [-$b, 'y²']]) : self::sum([[$b, 'y²'], [-$a, 'x²']]), self::m($c * self::pick([1, 1, -1]))];
        }
        // a parabola: only one of the letters is squared
        $n = self::nz(-3, 3);
        return self::pick([
            ['y', self::poly([$n, self::r(-6, 6), self::r(-9, 9)])],
            ['x', self::sum([[$n, 'y²'], [self::r(-9, 9), '']])],
            ['x²', self::sum([[self::nz(-6, 6), 'y'], [self::r(-9, 9), '']])],
            [self::sum([[1, 'y²'], [self::nz(-6, 6), 'x']]), (string)self::r(1, 12)],
        ]);
    }

    private static function named(string $kind, array $eq, string $what): ?array {
        $main = array_values(array_diff(['circle', 'ellipse', 'hyperbola', 'parabola'], [$what]));
        $rest = array_values(array_diff(['point', 'none', 'lines'], [$what]));
        $name = static fn(string $w): string => self::NAMES[$w];
        return self::mcFirst($kind, "What is the graph of this equation?\n$eq[0] = $eq[1]", self::NAMES[$what], array_map($name, $main), array_map($name, $rest), ['eq' => $eq, 'what' => $what]);
    }

    private static function gen_conic_identify(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 4) {
            $what = ['circle', 'ellipse', 'hyperbola', 'parabola'][$kind - 1];
            $eq = self::conicEq($what);
            return self::named($what === 'hyperbola' && $eq[0] === 'xy' ? 'xy = k' : $what, $eq, $what);
        }
        $a = self::r(1, 6);
        $b = self::pick([$a, self::r(1, 6), self::r(1, 6)]);
        $c = self::r(1, 12) * self::pick([1, 2, 3, 4]);
        $round = $a === $b ? 'circle' : 'ellipse';
        if ($kind <= 7) {
            // To be rearranged first: the squares are on different sides.
            [$eq, $what] = self::pick([
                [[self::sum([[$a, 'x²']]), self::sum([[$c, ''], [-$b, 'y²']])], $round],
                [[self::sum([[$b, 'y²']]), self::sum([[$c, ''], [-$a, 'x²']])], $round],
                [[self::sum([[$a, 'x²'], [$b, 'y²'], [-$c, '']]), '0'], $round],
                [[self::sum([[$a, 'x²']]), self::sum([[$c, ''], [$b, 'y²']])], 'hyperbola'],
                [[self::sum([[$b, 'y²']]), self::sum([[$a, 'x²'], [$c, '']])], 'hyperbola'],
                [[self::sum([[$a, 'x²']]), self::sum([[-$b, 'y²']])], 'point'],
                [[self::sum([[$a, 'x²']]), self::sum([[$b, 'y²']])], 'lines'],
                [[self::sum([[$a, 'x²'], [$b, 'y²'], [$c, '']]), '0'], 'none'],
            ]);
            return self::named("rearrange first: $what", $eq, $what);
        }
        if ($kind <= 9) {
            $what = self::pick(['point', 'none', 'lines']);
            return self::named("special case: $what", self::conicEq($what), $what);
        }
        if ($kind === 10) {
            // x² + y² + Dx + Ey + F = 0: complete the squares to see whether anything is left for r².
            [$h, $k] = [self::nz(-5, 5), self::r(-5, 5)];
            $what = self::pick(['circle', 'circle', 'point', 'none']);
            $r2 = $what === 'circle' ? self::r(1, 20) : ($what === 'point' ? 0 : -self::r(1, 9));
            return self::named("complete the squares: $what", [self::sum([[1, 'x²'], [1, 'y²'], [-2 * $h, 'x'], [-2 * $k, 'y'], [$h * $h + $k * $k - $r2, '']]), '0'], $what);
        }
        // The other way round: which equation has that graph?
        $types = self::shuffled(['circle', 'ellipse', 'hyperbola', 'parabola', 'point', 'none']);
        $what = $types[0];
        $options = [];
        foreach (array_slice($types, 0, 5) as $type) {
            $eq = self::conicEq($type);
            $options[] = "$eq[0] = $eq[1]";
        }
        if (count(array_unique($options)) < 5) {
            return null;
        }
        $ask = ['circle' => 'is a circle', 'ellipse' => 'is an ellipse that is not a circle', 'hyperbola' => 'is a hyperbola', 'parabola' => 'is a parabola', 'point' => 'is a single point', 'none' => 'has no points at all'][$what];
        return self::fixed("which equation: $what", "Which of these equations has a graph that $ask?", $options, 0, ['what' => $what], true);
    }

    // ---- circles ----------------------------------------------------------------------

    /** How far a point is from the center of a circle of radius $r, as [dx, dy]: 'on' it, 'inside' (but not near the center) or 'outside' (but not far). */
    private static function offset(int $r, string $where): array {
        if ($where === 'on') {
            [$a, $b] = [5 => [3, 4], 10 => [6, 8], 13 => [5, 12]][$r];
            [$dx, $dy] = self::pick([[$a, $b], [$b, $a], [$a, $b], [$b, $a], [$r, 0], [0, $r]]);
            return [$dx * self::pick([1, -1]), $dy * self::pick([1, -1])];
        }
        do {
            [$dx, $dy] = [self::r(-$r - 3, $r + 3), self::r(-$r - 3, $r + 3)];
            $d2 = $dx * $dx + $dy * $dy;
        } while ($where === 'inside' ? ($d2 >= $r * $r || 2 * $d2 < $r * $r) : ($d2 <= $r * $r || $d2 > 2 * $r * $r));
        return [$dx, $dy];
    }

    private static function gen_circles(): ?array {
        $kind = self::r(1, 11);
        [$h, $k] = [self::r(-9, 9), self::r(-9, 9)];
        if ($kind <= 2) {
            // The center, from standard form or from the general form.
            if (($h === 0 && $k === 0) || abs($h) === abs($k)) {
                return null;
            }
            if ($kind === 1) {
                $r2 = self::r(2, 50);
                $eq = [self::sq('x', $h) . ' + ' . self::sq('y', $k), (string)$r2];
                $wrong = [[-$h, -$k], [$h, -$k], [-$h, $k], [$k, $h], [-$k, -$h], [0, 0]];
            } else {
                $r = self::r(1, 9);
                $eq = [self::sum([[1, 'x²'], [1, 'y²'], [-2 * $h, 'x'], [-2 * $k, 'y'], [$h * $h + $k * $k - $r * $r, '']]), '0'];
                $wrong = [[-$h, -$k], [2 * $h, 2 * $k], [-2 * $h, -2 * $k], [$h, -$k], [-$h, $k], [$k, $h]];
            }
            return self::choices($kind === 1 ? 'center, standard form' : 'center, general form', "What is the center of the circle\n$eq[0] = $eq[1]?", self::pt($h, $k), [$h, $k],
                array_map(static fn(array $w): array => [self::pt($w[0], $w[1]), $w], $wrong), ['eq' => $eq]);
        }
        if ($kind === 3) {
            // The radius: the right side is r squared.
            $r2 = self::pick([4, 9, 16, 25, 36, 49, 64, 81, 100, 144, 5, 7, 8, 12, 18, 20, 27, 32, 45, 48, 50]);
            $eq = [self::sq('x', $h) . ' + ' . self::sq('y', $k), (string)$r2];
            $root = (int)round(sqrt($r2));
            if ($root * $root === $r2) {
                return self::whole('radius, standard form', "What is the radius of the circle\n$eq[0] = $eq[1]?", $root, ['eq' => $eq, 'center' => [$h, $k]]);
            }
            return self::typed('radius that is a root', "What is the radius of the circle\n$eq[0] = $eq[1]?", sqrt($r2), self::surd(1, 1, $r2), ['eq' => $eq, 'center' => [$h, $k]], ['√'], 'like 2√3');
        }
        if ($kind === 4) {
            if ($h === 0 && $k === 0) {
                return null;
            }
            $r = self::r(2, 12);
            $eq = [self::sum([[1, 'x²'], [1, 'y²'], [-2 * $h, 'x'], [-2 * $k, 'y'], [$h * $h + $k * $k - $r * $r, '']]), '0'];
            return self::whole('radius, general form', "What is the radius of the circle\n$eq[0] = $eq[1]?", $r, ['eq' => $eq, 'center' => [$h, $k]]);
        }
        if ($kind === 5) {
            // From the center and the radius: the signs flip and the radius is squared.
            if ($h === 0 || $k === 0) {
                return null;
            }
            if (self::r(1, 2) === 1) {
                $r = self::r(3, 9);
                [$shown, $r2, $bad, $twice] = [(string)$r, $r * $r, $r, 2 * $r];
            } else {
                $n = self::pick([2, 3, 5, 6, 7, 10, 11, 13]);
                [$shown, $r2, $bad, $twice] = ["√$n", $n, $n * $n, 2 * $n];
            }
            return self::mc('equation from center and radius', 'Which is an equation of the circle with center ' . self::pt($h, $k) . " and radius $shown?", self::circle($h, $k, $r2),
                [self::circle(-$h, -$k, $r2), self::circle($h, $k, $bad), self::circle(-$h, -$k, $bad), self::circle($h, -$k, $r2), self::circle(-$h, $k, $r2), self::circle($h, $k, $twice)],
                ['center' => [$h, $k], 'radius' => sqrt($r2)]);
        }
        if ($kind === 6) {
            // From the center and a point of the circle.
            [$dx, $dy] = [self::nz(-5, 5), self::nz(-5, 5)];
            [$p, $q] = [$h + $dx, $k + $dy];
            $r2 = $dx * $dx + $dy * $dy;
            if ($h === 0 && $k === 0) {
                return null;
            }
            $root = (int)round(sqrt($r2));
            return self::mc('equation from center and a point', 'A circle has center ' . self::pt($h, $k) . ' and passes through ' . self::pt($p, $q) . '. Which is its equation?', self::circle($h, $k, $r2),
                [self::circle(-$h, -$k, $r2), self::circle($p, $q, $r2), self::circle($h, $k, ($p + $h) ** 2 + ($q + $k) ** 2), self::circle($h, $k, (abs($dx) + abs($dy)) ** 2),
                 self::circle($h, $k, $root * $root === $r2 ? $root : 2 * $r2), self::circle(-$h, -$k, (abs($dx) + abs($dy)) ** 2), self::circle($h, $k, abs($dx) + abs($dy))],
                ['center' => [$h, $k], 'through' => [$p, $q]]);
        }
        if ($kind === 7) {
            // From the ends of a diameter: the midpoint, and HALF the length.
            [$u, $v] = [self::r(-5, 5), self::r(-5, 5)];
            if (($u === 0 && $v === 0) || ($h + $u === 0 && $k + $v === 0)) {
                return null;
            }
            [$cx, $cy, $r2] = [$h + $u, $k + $v, $u * $u + $v * $v];
            return self::mc('equation from a diameter', 'The segment from ' . self::pt($h, $k) . ' to ' . self::pt($h + 2 * $u, $k + 2 * $v) . ' is a diameter of a circle. Which is its equation?', self::circle($cx, $cy, $r2),
                [self::circle($cx, $cy, 4 * $r2), self::circle(-$cx, -$cy, $r2), self::circle($u, $v, $r2), self::circle($h, $k, 4 * $r2), self::circle($cx, $cy, 2 * $r2), self::circle(-$cx, -$cy, 4 * $r2), self::circle($u, $v, 4 * $r2)],
                ['ends' => [[$h, $k], [$h + 2 * $u, $k + 2 * $v]]]);
        }
        if ($kind <= 9) {
            // Inside, on or outside: compare the left side with r².
            $r = self::pick([5, 10, 13]);
            if (self::r(1, 2) === 1) {
                [$h, $k] = [0, 0];
            }
            $want = self::pick(['inside', 'on', 'outside']);
            $points = [];
            foreach ([$want, ...array_merge(...array_map(static fn(string $w): array => [$w, $w], array_values(array_diff(['inside', 'on', 'outside'], [$want]))))] as $where) {
                [$dx, $dy] = self::offset($r, $where);
                $points[] = self::pt($h + $dx, $k + $dy);
            }
            if (count(array_unique($points)) < 5) {
                return null;
            }
            $eq = [self::sq('x', $h) . ' + ' . self::sq('y', $k), (string)($r * $r)];
            return self::fixed("which point is $want", 'Which of these points is ' . strtoupper($want) . " the circle\n$eq[0] = $eq[1]?", $points, 0, ['eq' => $eq, 'want' => $want], true);
        }
        // Where it meets an axis: two points, one (it touches) or none.
        [$a, $b, $r] = self::pick([[3, 4, 5], [4, 3, 5], [6, 8, 10], [8, 6, 10], [5, 12, 13], [12, 5, 13]]);
        $axis = self::pick(['x', 'y']);
        $case = self::pick(['two', 'two', 'two', 'two', 'touches', 'none']);
        $d = $case === 'two' ? $a : ($case === 'touches' ? $r : $r + self::r(1, 3));
        [$along, $off] = [self::r(-6, 6), $d * self::pick([1, -1])];
        [$h, $k] = $axis === 'x' ? [$along, $off] : [$off, $along];
        $other = $axis === 'x' ? 'y' : 'x';
        $one = static fn(int $t): string => ($axis === 'x' ? self::pt($t, 0) : self::pt(0, $t)) . ' only';
        $right = $case === 'two' ? self::onAxis($axis, $along - $b, $along + $b) : ($case === 'touches' ? $one($along) : 'nowhere');
        $eq = [self::sq('x', $h) . ' + ' . self::sq('y', $k), (string)($r * $r)];
        return self::mc("meets an axis: $case", "Where does the circle\n$eq[0] = $eq[1]\nmeet the $axis-axis?", $right,
            [self::onAxis($axis, $along - $r, $along + $r), self::onAxis($other, $along - $b, $along + $b), self::onAxis($axis, -$along - $b, -$along + $b), self::onAxis($axis, $along - $a, $along + $a),
             $one($along), 'nowhere', self::onAxis($axis, $along - $d, $along + $d), $one(-$along)], ['eq' => $eq, 'axis' => $axis]);
    }

    // ---- ellipses ---------------------------------------------------------------------

    private static function gen_ellipses(): ?array {
        $kind = self::r(1, 11);
        $p = self::r(1, 7);
        do {
            $q = self::r(1, 7);
        } while ($q === $p);
        $standard = self::r(1, 2) === 1;
        $eq = self::ellipse($p, $q, $standard);
        $form = $standard ? 'standard form' : 'general form';
        $shown = "$eq[0] = $eq[1]";
        if ($kind <= 2) {
            $axis = self::pick(['x', 'y']);
            [$n, $o, $other] = $axis === 'x' ? [$p, $q, 'y'] : [$q, $p, 'x'];
            return self::mc("$axis-intercepts, $form", "What are the $axis-intercepts of the ellipse\n$shown?", self::onAxis($axis, -$n, $n),
                [self::onAxis($axis, -$o, $o), self::onAxis($other, -$n, $n), self::onAxis($other, -$o, $o), self::onAxis($axis, -$n * $n, $n * $n), self::onAxis($axis, -$o * $o, $o * $o), self::onAxis($axis, -2 * $n, 2 * $n)],
                ['eq' => $eq, 'axis' => $axis]);
        }
        if ($kind === 3) {
            $which = self::pick(['major', 'minor']);
            return self::whole("length of the $which axis, $form", "How long is the $which axis of the ellipse\n$shown?", 2 * ($which === 'major' ? max($p, $q) : min($p, $q)), ['eq' => $eq, 'which' => $which]);
        }
        if ($kind === 4) {
            [$big, $small] = [max($p, $q), min($p, $q)];
            [$on, $off] = $p > $q ? ['x', 'y'] : ['y', 'x'];
            $say = static fn(string $axis, int $length): string => "along the $axis-axis, $length long";
            return self::mc("where the major axis is, $form", "Where is the major axis of the ellipse\n$shown\nand how long is it?", $say($on, 2 * $big),
                [$say($off, 2 * $big), $say($on, $big), $say($off, $big), $say($on, $big * $big), $say($off, 2 * $small), $say($on, 2 * $small), $say($off, $big * $big)], ['eq' => $eq]);
        }
        if ($kind === 5) {
            // The equation from the intercepts: each answer is x²/P + y²/Q = 1 for some P and Q, or a hyperbola.
            $general = static function (int $a, int $b, int $c): array {
                $g = self::gcd(self::gcd($a, $b), $c);
                return [self::sum([[intdiv($a, $g), 'x²'], [intdiv($b, $g), 'y²']]) . ' = ' . intdiv($c, $g), self::frac($c, $a) . '|' . self::frac($c, $b)];
            };
            $std = static fn(int $under, int $underY): array => [self::standard($under, $underY), "$under|$underY"];
            [$p2, $q2] = [$p * $p, $q * $q];
            $right = $standard ? $std($p2, $q2) : $general($q2, $p2, $p2 * $q2);
            return self::choices("equation from the intercepts, $form", "An ellipse centered at the origin has x-intercepts ±$p and y-intercepts ±$q. Which is its equation?", $right[0], $right[1], [
                $std($q2, $p2), $std($p, $q), $general($p2, $q2, $p2 * $q2), $general($q, $p, $p * $q), $general($p, $q, $p * $q), $std(2 * $p, 2 * $q),
                [self::standard($p2, $q2, '−'), 'hyperbola'], [self::sum([[$q2, 'x²'], [-$p2, 'y²']]) . ' = ' . ($p2 * $q2), 'hyperbola 2'],
            ], ['intercepts' => [$p, $q]]);
        }
        if ($kind <= 7) {
            $which = self::pick(['domain', 'range']);
            [$v, $n, $o] = $which === 'domain' ? ['x', $p, $q] : ['y', $q, $p];
            $in = static fn(int $from, int $to, bool $strict = false): string => self::between(self::m($from), self::m($to), $strict, $v);
            return self::mc("$which, $form", "What is the $which of the relation\n$shown?", $in(-$n, $n),
                [$in(-$o, $o), $in(-$n, $n, true), $in(-$n * $n, $n * $n), self::outside(self::m(-$n), self::m($n), false, $v), 'all real numbers', $in(0, $n), $in(-2 * $n, 2 * $n)],
                ['eq' => $eq, 'which' => $which, 'special' => [$n, -$n, $o, -$o]]);
        }
        if ($kind === 8) {
            // From the general form to the standard form.
            $eq = self::ellipse($p, $q, false);
            [$p2, $q2] = [$p * $p, $q * $q];
            $g = self::gcd($p2, $q2);
            return self::mc('to standard form', "Which is the same ellipse as\n$eq[0] = $eq[1]?", self::standard($p2, $q2),
                [self::standard($q2, $p2), self::standard($p, $q), self::standard($p2, $q2, '−'), self::standard($q2, $p2, '−'), self::standard(intdiv($q2, $g), intdiv($p2, $g)), self::standard($q, $p)], ['eq' => $eq]);
        }
        // A point of an ellipse that need not have whole intercepts.
        [$a, $b, $u, $v] = [self::r(1, 5), self::r(1, 5), self::r(1, 4), self::r(1, 4)];
        if ($a === $b) {
            return null;
        }
        $c = $a * $u * $u + $b * $v * $v;
        $eq = [self::sum([[$a, 'x²'], [$b, 'y²']]), (string)$c];
        $shown = "$eq[0] = $eq[1]";
        if ($kind === 9) {
            [$sx, $sy] = [self::pick([1, -1]), self::pick([1, -1])];
            $wrong = [];
            foreach ([[$v, $u], [$u + 1, $v], [$u, $v + 1], [$u - 1, $v], [$u, $v - 1], [$u + 1, $v + 1], [$a, $b], [$u * $u, $v * $v], [$v + 1, $u]] as [$x, $y]) {
                if ($a * $x * $x + $b * $y * $y !== $c) {
                    $wrong[] = [self::pt($sx * $x, $sy * $y), [$sx * $x, $sy * $y]];
                }
            }
            return self::choices('which point is on it', "Which of these points is on the ellipse\n$shown?", self::pt($sx * $u, $sy * $v), [$sx * $u, $sy * $v], $wrong, ['eq' => $eq]);
        }
        $sign = self::pick([1, -1]);
        $x = $u * self::pick([1, -1]);
        if ($kind === 10) {
            return self::whole('missing coordinate', 'The point ' . self::pt($x, 'y') . " is on the ellipse\n$shown\nand y is " . ($sign > 0 ? 'positive' : 'negative') . '. What is y?', $sign * $v,
                ['eq' => $eq, 'at' => ['x', $x], 'sign' => $sign]);
        }
        $y = $v * self::pick([1, -1]);
        return self::whole('missing coordinate', 'The point ' . self::pt('x', $y) . " is on the ellipse\n$shown\nand x is " . ($sign > 0 ? 'positive' : 'negative') . '. What is x?', $sign * $u,
            ['eq' => $eq, 'at' => ['y', $y], 'sign' => $sign]);
    }

    // ---- hyperbolas ---------------------------------------------------------------------

    /** "y = ±(2/3)x", "y = ±2x", "y = ±x". */
    private static function asymptotes(int $rise, int $run): string {
        $slope = self::frac($rise, $run);
        return 'y = ±' . ($slope === '1' ? '' : (str_contains($slope, '/') ? "($slope)" : $slope)) . 'x';
    }

    private static function gen_hyperbolas(): ?array {
        $kind = self::r(1, 14);
        if ($kind >= 13) {
            return self::bank('ha2_hyperbolas');
        }
        [$p, $q] = [self::r(1, 6), self::r(1, 6)];
        $axis = self::pick(['x', 'y']);
        $form = self::pick(['standard', 'general', 'general', 'negative']);
        $eq = self::hyperbola($p, $q, $axis, $form);
        $shown = "$eq[0] = $eq[1]";
        $tag = ['standard' => 'standard form', 'general' => 'general form', 'negative' => 'negative constant'][$form];
        if ($kind <= 2) {
            [$n, $o, $other] = $axis === 'x' ? [$p, $q, 'y'] : [$q, $p, 'x'];
            return self::mc("vertices, $tag", "What are the vertices of the hyperbola\n$shown?", self::onAxis($axis, -$n, $n),
                [self::onAxis($other, -$o, $o), self::onAxis($axis, -$o, $o), self::onAxis($other, -$n, $n), self::onAxis($axis, -$n * $n, $n * $n), self::onAxis($other, -$o * $o, $o * $o)], ['eq' => $eq]);
        }
        if ($kind === 3) {
            // Which axes: a hyperbola crosses one, xy = k neither, an ellipse both.
            $type = self::pick(['hyperbola', 'hyperbola', 'hyperbola', 'xy', 'ellipse']);
            if ($type === 'xy') {
                $eq = ['xy', self::m(self::nz(-12, 12))];
            } elseif ($type === 'ellipse') {
                if ($p === $q) {
                    return null;
                }
                $eq = self::ellipse($p, $q, $form === 'standard');
            }
            $right = $type === 'xy' ? 3 : ($type === 'ellipse' ? 2 : ($axis === 'x' ? 0 : 1));
            return self::fixed("which axes it crosses: $type", "Which of the axes does the graph of\n$eq[0] = $eq[1]\ncross?", ['the x-axis only', 'the y-axis only', 'both axes', 'neither axis', 'it has no points at all'], $right, ['eq' => $eq]);
        }
        if ($kind <= 5) {
            if ($p === $q) {
                return null;
            }
            $line = static fn(int $rise, int $run): array => [self::asymptotes($rise, $run), self::frac($rise, $run)];
            return self::choices("asymptotes, $tag", "What are the asymptotes of the hyperbola\n$shown?", self::asymptotes($q, $p), self::frac($q, $p),
                [$line($p, $q), $line($q * $q, $p * $p), $line($p * $p, $q * $q), $line($q, 1), $line($p, 1), $line(1, 1), $line($p * $q, 1)], ['eq' => $eq]);
        }
        if ($kind <= 7) {
            $which = self::pick(['domain', 'range']);
            $v = $which === 'domain' ? 'x' : 'y';
            [$n, $o] = $axis === 'x' ? [$p, $q] : [$q, $p];
            $limited = $v === $axis;        // the letter of the axis it crosses is the one kept outside the vertices
            $out = static fn(int $t, bool $strict = false): string => self::outside(self::m(-$t), self::m($t), $strict, $v);
            $in = static fn(int $t): string => self::between(self::m(-$t), self::m($t), false, $v);
            return self::mc("$which, " . ($limited ? 'outside the vertices' : 'everything'), "What is the $which of the relation\n$shown?", $limited ? $out($n) : 'all real numbers',
                ['all real numbers', $out($n), $out($o), $in($n), $in($o), $out($n, true), "$v ≠ 0", $out($n * $n)], ['eq' => $eq, 'which' => $which, 'special' => [$p, -$p, $q, -$q, 0]]);
        }
        $c = self::nz(-12, 12) * self::pick([1, 1, 2]);
        if ($kind === 8) {
            $eq = self::pick([['xy', self::m($c)], ['y', self::m($c) . '/x'], ['xy', self::m($c)]]);
            return self::fixed('xy = k: which quadrants', "In which quadrants is the graph of\n$eq[0] = $eq[1]?", ['quadrants I and III', 'quadrants II and IV', 'quadrants I and II', 'quadrants I and IV', 'all four quadrants'], $c > 0 ? 0 : 1, ['eq' => $eq]);
        }
        if ($kind === 9) {
            $x = self::nz(-12, 12);
            if (abs($x) === 1 || $x === $c) {
                return null;
            }
            $eq = ['xy', self::m($c)];
            return self::typed('xy = k: missing coordinate', 'The point ' . self::pt($x, 'y') . " is on the hyperbola\nxy = " . self::m($c) . "\nWhat is y?", $c / $x, self::frac($c, $x), ['eq' => $eq, 'x' => $x], ['/'], 'like −3/2');
        }
        if ($kind === 10) {
            // Inverse variation: the product stays the same.
            [$x1, $y1, $x2] = [self::r(2, 12), self::r(2, 12), self::r(2, 15)];
            if ($x1 === $x2 || intdiv($x2, self::gcd($x1 * $y1, $x2)) > 6) {
                return null;
            }
            return self::typed('inverse variation', "y varies inversely as x, and y = $y1 when x = $x1. What is y when x = $x2?", $x1 * $y1 / $x2, self::frac($x1 * $y1, $x2), ['inverse' => [$x1, $y1, $x2]], ['/'], 'like 15/2');
        }
        if ($p === $q) {
            return null;
        }
        [$p2, $q2] = [$p * $p, $q * $q];
        $std = static fn(int $underX, int $underY, bool $yFirst): string => self::standard($underX, $underY, '−', $yFirst);
        $up = $axis === 'y';
        $wrong = [$std($q2, $p2, $up), $std($p2, $q2, !$up), $std($q2, $p2, !$up), self::standard($p2, $q2), $std($p, $q, $up), self::standard($q2, $p2)];
        if ($kind === 11) {
            $vertices = $axis === 'x' ? self::onAxis('x', -$p, $p) : self::onAxis('y', -$q, $q);
            return self::mc('equation from vertices and asymptotes', "A hyperbola centered at the origin has vertices $vertices and asymptotes " . self::asymptotes($q, $p) . '. Which is its equation?', $std($p2, $q2, $up), $wrong,
                ['vertices' => $axis === 'x' ? [[-$p, 0], [$p, 0]] : [[0, -$q], [0, $q]], 'slope' => [$q, $p]]);
        }
        $eq = self::hyperbola($p, $q, $axis, self::pick(['general', 'negative']));
        return self::mc('to standard form', "Which is the same hyperbola as\n$eq[0] = $eq[1]?", $std($p2, $q2, $up), $wrong, ['eq' => $eq]);
    }

    // ---- half-conics --------------------------------------------------------------------

    /**
     * Half of a conic, as a function: ['dep' => the letter on the left, 'ind' => the other, 'expr' => the right side,
     * 'half' => upper/lower/right/left, 'conic' => circle/ellipse/hyperbola/parabola, 'eq' => [left, right] of the whole
     * conic, 'domain' and 'range' as they are written, and 'n' (the numbers that matter, for wrong answers)].
     */
    private static function half(string $type, int $sign): array {
        $minus = $sign < 0 ? '−' : '';
        $signed = static fn(string $v): string => $sign > 0 ? "$v ≥ 0" : "$v ≤ 0";
        $part = static fn(string $v, int $n): string => $sign > 0 ? self::between('0', (string)$n, false, $v) : self::between(self::m(-$n), '0', false, $v);
        $whole = static fn(string $v, int $n): string => self::between(self::m(-$n), (string)$n, false, $v);
        if ($type === 'circle y' || $type === 'circle x') {
            $r = self::pick([2, 3, 4, 5, 6, 7, 8, 9, 10, 13]);
            [$dep, $ind] = $type === 'circle y' ? ['y', 'x'] : ['x', 'y'];
            $out = ['dep' => $dep, 'ind' => $ind, 'expr' => "{$minus}√(" . ($r * $r) . " − {$ind}²)", 'conic' => 'circle', 'eq' => ['x² + y²', (string)($r * $r)], 'n' => [$r, $r]];
            return $out + ($dep === 'y' ? ['domain' => $whole('x', $r), 'range' => $part('y', $r)] : ['domain' => $part('x', $r), 'range' => $whole('y', $r)]);
        }
        if ($type === 'ellipse') {
            $a = self::r(2, 7);
            do {
                $b = self::r(1, 7);
            } while ($b === $a || self::gcd($a, $b) !== 1);
            $slope = self::frac($b, $a);
            return ['dep' => 'y', 'ind' => 'x', 'expr' => $minus . "($slope)√(" . ($a * $a) . ' − x²)', 'conic' => 'ellipse', 'eq' => [self::sum([[$b * $b, 'x²'], [$a * $a, 'y²']]), (string)($a * $a * $b * $b)],
                    'domain' => $whole('x', $a), 'range' => $part('y', $b), 'n' => [$a, $b]];
        }
        if ($type === 'hyperbola') {
            $a = self::r(1, 9);
            return ['dep' => 'y', 'ind' => 'x', 'expr' => "{$minus}√(x² − " . ($a * $a) . ')', 'conic' => 'hyperbola', 'eq' => ['x² − y²', (string)($a * $a)],
                    'domain' => self::outside(self::m(-$a), (string)$a, false), 'range' => $signed('y'), 'n' => [$a, $a]];
        }
        if ($type === 'hyperbola up') {
            $a = self::r(1, 9);
            return ['dep' => 'y', 'ind' => 'x', 'expr' => "{$minus}√(x² + " . ($a * $a) . ')', 'conic' => 'hyperbola', 'eq' => ['y² − x²', (string)($a * $a)],
                    'domain' => 'all real numbers', 'range' => $sign > 0 ? "y ≥ $a" : 'y ≤ ' . self::m(-$a), 'n' => [$a, $a]];
        }
        // the sideways parabola x = y² + h
        $h = self::pick([0, 0, self::nz(-9, 9)]);
        return ['dep' => 'y', 'ind' => 'x', 'expr' => $minus . ($h === 0 ? '√x' : '√(' . self::poly([1, -$h]) . ')'), 'conic' => 'parabola', 'eq' => ['x', self::sum([[1, 'y²'], [$h, '']])],
                'domain' => 'x ≥ ' . self::m($h), 'range' => $signed('y'), 'n' => [$h, $h]];
    }

    /** A fraction in front of a root: "(2/3)", "3", and nothing for 1. */
    private static function times(int $num, int $den): string {
        $text = self::frac($num, $den);
        return $text === '1' ? '' : (str_contains($text, '/') ? "($text)" : $text);
    }

    private static function halfName(string $dep, int $sign): string {
        return $dep === 'y' ? ($sign > 0 ? 'upper' : 'lower') : ($sign > 0 ? 'right' : 'left');
    }

    private static function gen_half_conics(): ?array {
        $kind = self::r(1, 12);
        $sign = self::pick([1, -1]);
        $article = ['circle' => 'a circle', 'ellipse' => 'an ellipse', 'hyperbola' => 'a hyperbola', 'parabola' => 'a parabola'];
        if ($kind <= 2) {
            $f = self::half(self::pick(['circle y', 'circle x', 'ellipse', 'hyperbola', 'hyperbola up', 'parabola']), $sign);
            $half = self::halfName($f['dep'], $sign);
            $say = static fn(string $half, string $conic): string => "the $half half of " . $article[$conic];
            $opposite = ['upper' => 'lower', 'lower' => 'upper', 'right' => 'left', 'left' => 'right'][$half];
            $across = ['upper' => 'right', 'lower' => 'left', 'right' => 'upper', 'left' => 'lower'][$half];
            $wrong = [$say($opposite, $f['conic']), $say($across, $f['conic'])];
            foreach (array_diff(array_keys($article), [$f['conic']]) as $conic) {
                $wrong[] = $say($half, $conic);
            }
            return self::mc('which half of which conic: ' . $f['conic'], "The graph of\n{$f['dep']} = {$f['expr']}\nis:", $say($half, $f['conic']), $wrong, ['func' => [$f['dep'], $f['expr']]]);
        }
        if ($kind <= 4) {
            $f = self::half(self::pick(['circle y', 'circle y', 'circle x', 'ellipse', 'hyperbola', 'hyperbola up', 'parabola']), $sign);
            $which = self::pick(['domain', 'range']);
            $v = $which === 'domain' ? 'x' : 'y';
            [$n, $o] = $v === 'x' ? $f['n'] : array_reverse($f['n']);
            $t = static fn(int $k): string => self::m($k);
            $wrong = [self::between($t(-abs($n)), $t(abs($n)), false, $v), self::between('0', $t(abs($n)), false, $v), self::between($t(-abs($n)), '0', false, $v), self::outside($t(-abs($n)), $t(abs($n)), false, $v),
                      "$v ≥ 0", "$v ≤ 0", "$v ≥ " . $t($n), "$v ≤ " . $t(-$n), 'all real numbers', self::between($t(-$n * $n), $t($n * $n), false, $v), self::between('0', $t(abs($o)), false, $v), "$v ≥ " . $t(-$n)];
            $wrong = array_values(array_filter($wrong, static fn(string $w): bool => !str_contains($w, '0 ≤ ' . $v . ' ≤ 0') && !str_contains($w, 'or ' . $v . ' ≥ 0')));
            return self::mc("$which of half of " . $article[$f['conic']], "What is the $which of\n{$f['dep']} = {$f['expr']}?", $f[$which], $wrong,
                ['func' => [$f['dep'], $f['expr']], 'which' => $which, 'special' => [$n, -$n, $o, -$o, 0, $n * $n]]);
        }
        if ($kind <= 6) {
            // The equation of a half that is described.
            $type = self::pick(['circle y', 'circle x', 'ellipse', 'hyperbola', 'parabola']);
            $f = self::half($type, $sign);
            if ($type === 'parabola') {
                $f = ['expr' => ($sign < 0 ? '−' : '') . '√x', 'eq' => ['x', 'y²']] + $f;
            }
            $half = self::halfName($f['dep'], $sign);
            [$d, $i, $e] = [$f['dep'], $f['ind'], $f['expr']];
            $flip = static fn(string $expr): string => str_starts_with($expr, '−') ? substr($expr, strlen('−')) : '−' . $expr;
            $s = $sign < 0 ? '−' : '';
            [$a, $b] = $f['n'];
            if ($f['conic'] === 'circle') {
                $r2 = $a * $a;
                $wrong = ["$d = " . $flip($e), "$i = {$s}√($r2 − {$d}²)", "$d = {$s}√({$i}² − $r2)", "$d = {$s}√($a − {$i}²)", "$d = {$s}√($r2 + {$i}²)", "$d = " . ($sign > 0 ? "$a − $i" : "$i − $a")];
            } elseif ($f['conic'] === 'ellipse') {
                [$ab, $ba] = [self::times($a, $b), self::times($b, $a)];
                $wrong = ["y = " . $flip($e), "y = {$s}{$ab}√(" . ($b * $b) . ' − x²)', "y = {$s}{$ba}√(x² − " . ($a * $a) . ')', "y = {$s}√(" . ($b * $b) . ' − x²)',
                          "x = {$s}{$ab}√(" . ($b * $b) . ' − y²)', "y = {$s}{$ba}√($a − x²)"];
                if (self::r(1, 2) === 1) {
                    $f['eq'] = explode(' = ', self::standard($a * $a, $b * $b));
                }
            } elseif ($f['conic'] === 'hyperbola') {
                $a2 = $a * $a;
                $wrong = ["y = " . $flip($e), "y = {$s}√($a2 − x²)", "y = {$s}√(x² + $a2)", "x = {$s}√(y² + $a2)", 'y = ' . ($sign > 0 ? "x − $a" : "$a − x"), "y = {$s}√(x² − $a)"];
            } else {
                $wrong = ["y = " . $flip($e), "y = {$s}x²", "x = {$s}√y", "y = {$s}√(−x)", 'y = ' . $flip("{$s}x²"), "x = {$s}y²"];
            }
            return self::mc('equation of a described half: ' . $f['conic'], "Which equation gives the $half half of the {$f['conic']}\n{$f['eq'][0]} = {$f['eq'][1]}?", "$d = $e", array_values(array_unique($wrong)),
                ['eq' => $f['eq'], 'half' => $half]);
        }
        if ($kind === 7) {
            // Square both sides: which curve, and which part of it.
            $f = self::half(self::pick(['circle y', 'circle x', 'hyperbola', 'hyperbola up', 'parabola']), $sign);
            [$d, $i] = [$f['dep'], $f['ind']];
            [$keep, $lose] = $sign > 0 ? ['≥', '≤'] : ['≤', '≥'];
            $say = static fn(array $eq, string $v, string $rel): string => "$eq[0] = $eq[1], with $v $rel 0";
            $n2 = $f['eq'][1];
            $others = $f['conic'] === 'parabola'
                ? [[$f['dep'], str_replace('y²', 'x²', $f['eq'][1])], ['y', str_replace('y²', 'x²', $f['eq'][1])]]
                : array_values(array_filter([['x² + y²', $n2], ['x² − y²', $n2], ['y² − x²', $n2], ['x² + y²', (string)$f['n'][0]]], static fn(array $eq): bool => $eq !== $f['eq']));
            $wrong = [$say($f['eq'], $d, $lose), $say($f['eq'], $i, $keep), $say($f['eq'], $i, $lose)];
            foreach ($others as $eq) {
                $wrong[] = $say($eq, $d, $keep);
            }
            $wrong = array_values(array_unique($wrong));
            return self::mc('square both sides: ' . $f['conic'], "Square both sides of\n$d = {$f['expr']}\nIts graph is exactly the part of which curve?", $say($f['eq'], $d, $keep), $wrong, ['func' => [$d, $f['expr']]]);
        }
        // Numbers: points of half a circle or half a hyperbola, from a 3-4-5, 6-8-10 or 5-12-13 triangle.
        [$a, $b, $r] = self::pick([[3, 4, 5], [4, 3, 5], [6, 8, 10], [8, 6, 10], [5, 12, 13], [12, 5, 13]]);
        if ($kind <= 9) {
            $type = self::pick(['circle y', 'circle x', 'hyperbola']);
            [$d, $i] = $type === 'circle x' ? ['x', 'y'] : ['y', 'x'];
            $s = $sign < 0 ? '−' : '';
            // the function, and whether (its letter, the other) is a point of it
            if ($type === 'hyperbola') {
                [$expr, $in, $outValue] = ["{$s}√({$i}² − " . ($a * $a) . ')', $r * self::pick([1, -1]), $b];
                $is = static fn(int $t, int $value): bool => $t * $t - $a * $a === $value * $value && $value * $sign >= 0;
                $slip = $r - $a;
            } else {
                [$expr, $in, $outValue] = ["{$s}√(" . ($r * $r) . " − {$i}²)", $a * self::pick([1, -1]), $b];
                $is = static fn(int $t, int $value): bool => $t * $t + $value * $value === $r * $r && $value * $sign >= 0;
                $slip = $r - $a;
            }
            $place = static fn(int $t, int $value): array => $d === 'y' ? [$t, $value] : [$value, $t];
            if ($kind === 8) {
                $wrong = [];
                foreach ([[$in, -$sign * $outValue], [-$sign * $outValue, $in], [$in, $sign * $slip], [$sign * $outValue, $in], [0, -$sign * $r], [-$in, -$sign * $outValue], [$in, $sign * ($outValue + 1)], [$r, $sign * $r]] as [$t, $value]) {
                    if (!$is($t, $value)) {
                        $at = $place($t, $value);
                        $wrong[] = [self::pt($at[0], $at[1]), $at];
                    }
                }
                $at = $place($in, $sign * $outValue);
                return self::choices("which point is on the half: $type", "Which of these points is on the graph of\n$d = $expr?", self::pt($at[0], $at[1]), $at, $wrong, ['func' => [$d, $expr]]);
            }
            return self::whole("a value: $type", "If $d = $expr, what is $d when $i = " . self::m($in) . '?', $sign * $outValue, ['func' => [$d, $expr], 'at' => $in]);
        }
        if ($kind === 10) {
            // Half an ellipse of width 2r: the value is a fraction.
            $n = self::r(1, 9);
            if (self::gcd($n, $r) !== 1) {
                return null;
            }
            $expr = ($sign < 0 ? '−' : '') . '(' . self::frac($n, $r) . ')√(' . ($r * $r) . ' − x²)';
            $x = $a * self::pick([1, -1]);
            return self::typed('a value: ellipse', "If y = $expr, what is y when x = " . self::m($x) . '?', $sign * $n * $b / $r, self::frac($sign * $n * $b, $r), ['func' => ['y', $expr], 'at' => $x], ['/'], 'like −12/5');
        }
        // How many times half a circle meets a horizontal line.
        $expr = ($sign < 0 ? '−' : '') . '√(' . ($r * $r) . ' − x²)';
        $c = self::pick([$sign * $a, $sign * $b, 0, $sign * $r, -$sign * $a, -$sign * $b, $sign * ($r + self::r(1, 4)), -$sign * $r]);
        $count = $c === 0 ? 2 : ($c * $sign < 0 || abs($c) > $r ? 0 : (abs($c) === $r ? 1 : 2));
        return self::whole('how often it meets a horizontal line: ' . $count, "In how many points does the graph of\ny = $expr\nmeet the line y = " . self::m($c) . '?', $count, ['func' => ['y', $expr], 'line' => $c]);
    }
}
