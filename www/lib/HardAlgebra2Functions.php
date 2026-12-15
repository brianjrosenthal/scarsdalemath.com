<?php
declare(strict_types=1);

/**
 * Unit 4 of "Hard Algebra II" (HardAlgebra2Puzzles): relations and functions.
 * Domain and range, what a function is (and one-to-one), function notation
 * and the difference quotient, piecewise functions, variation, the algebra
 * of functions, composition, and inverses.
 *
 * There are no pictures: a graph is described in words. 'given' holds, for
 * the tests, the expressions as they are on the page ('f', 'g', 'domain',
 * 'range', 'pieces' ...) and the numbers a problem was made from; the test
 * works every answer out again from those by putting numbers in.
 */
final class HardAlgebra2Functions {
    use HardAlgebra2Core;

    public const UNIT = 'functions';

    public const SKILLS = [
        'ha2_domain_range' => ['title' => 'Domain and range',
            'trick' => 'The domain is every x that can go in: nothing under a square root may be negative, and no denominator may be 0 (a root IN a denominator must be strictly positive). The range is every y that comes out: for a parabola, look at the vertex and which way it opens; √ and | | are never negative; a/x is never 0. On a graph, read the domain along the x-axis and the range along the y-axis, and watch which ends are open.'],
        'ha2_function_def' => ['title' => 'Functions and one-to-one functions',
            'trick' => 'A relation is a function when each x has exactly ONE y (no vertical line meets the graph twice). Two x\'s may share a y: that is still a function, called many-to-one. It is one-to-one when no y is shared either (no horizontal line meets the graph twice). x², |x| and constants are many-to-one; x³, lines that are not flat, 1/x and √x are one-to-one.'],
        'ha2_function_notation' => ['title' => 'Function notation and the difference quotient',
            'trick' => 'f(anything) means: put that thing, in brackets, wherever x was. f(−3) squares the whole −3; f(x + h) is not f(x) + h, and f(2x) is not 2f(x). In (f(x + h) − f(x))/h every term without an h cancels, and then h divides out: for ax² + bx + c it is 2ax + ah + b. With numbers it is the average rate of change, (f(b) − f(a))/(b − a).'],
        'ha2_piecewise' => ['title' => 'Piecewise functions',
            'trick' => 'First decide which piece x belongs to, then use only that rule; at a boundary, the piece with ≤ or ≥ owns the point. To solve f(x) = c, solve on each piece and KEEP only the answers that lie in that piece\'s part of the domain. |u| is u where u ≥ 0 and −u where u < 0.'],
        'ha2_variation' => ['title' => 'Direct, inverse and joint variation',
            'trick' => 'Directly: y = kx (y/x is constant). Inversely: y = k/x (xy is constant). Jointly: z = kxy. "Directly as the square" is y = kx²; "directly as x and inversely as y²" is z = kx/y². Use the given values to find k first, then put in the new values. y = 3x + 2 is NOT a direct variation.'],
        'ha2_func_algebra' => ['title' => 'Adding, subtracting, multiplying and dividing functions',
            'trick' => '(f − g)(x) = f(x) − g(x): the minus reaches every term of g. (f·g)(x) is a product, not a composition. The domain of f + g, f − g and f·g is where BOTH f and g are defined; for f/g also take out every x where g(x) = 0. Decide the domain before you simplify: cancelling does not give excluded numbers back.'],
        'ha2_composition' => ['title' => 'Composition of functions',
            'trick' => 'f(g(x)): do g first, then put the result into f. The order matters: f(g(x)) and g(f(x)) are usually different. The domain of f(g(x)) is every x in the domain of g whose g(x) is in the domain of f; find it BEFORE simplifying, because (√x)² = x only for x ≥ 0.'],
        'ha2_inverses' => ['title' => 'Inverse functions',
            'trick' => 'f⁻¹ undoes f: if f(a) = b then f⁻¹(b) = a, and f(f⁻¹(x)) = f⁻¹(f(x)) = x. To find it, switch x and y and solve for y; its graph is the reflection in the line y = x, and its domain is the range of f. Only a one-to-one function has an inverse that is a function. f⁻¹(x) is NOT 1/f(x).'],
    ];

    public const LESSONS = [
        'ha2_domain_range' => [
            ['Find the domain of f(x) = √(x − 2)/(x − 5)', ['Under the root: x − 2 ≥ 0, so x ≥ 2.', 'The denominator: x ≠ 5. And 5 is in x ≥ 2, so it has to be taken out.'], 'x ≥ 2 and x ≠ 5'],
            ['Find the domain of f(x) = 1/√(4 − x)', ['Under the root: 4 − x ≥ 0.', 'But the root is in the denominator, so it cannot be 0 either: 4 − x > 0.'], 'x < 4'],
            ['Find the range of f(x) = −x² + 6x − 5', ['The vertex is at x = −6/(2·(−1)) = 3, and f(3) = −9 + 18 − 5 = 4.', 'The parabola opens down, so 4 is the greatest value.'], 'y ≤ 4'],
            ['The graph of f is the line segment from (−3, 2) to (4, −1); (−3, 2) is included and (4, −1) is not. Find the range.', ['The y-values run from 2 down to −1.', '2 is reached (the closed end) and −1 is not (the open end): here the open end is the SMALLER y.'], '−1 < y ≤ 2'],
        ],
        'ha2_function_def' => [
            ['Is {(1, 4), (2, 4), (3, 5)} a function? Is it one-to-one?', ['No x is repeated, so each x has exactly one y: it is a function.', '4 is the y of both 1 and 2. Two x\'s share a y, so it is not one-to-one.'], 'A function, but many-to-one'],
            ['Does x = y² define y as a function of x?', ['Try x = 4: y = 2 and y = −2 both work.', 'One x with two y\'s: the vertical line x = 4 meets the graph twice.'], 'No'],
            ['Does x = y³ define y as a function of x?', ['Every number has exactly one cube root, so each x gives exactly one y.'], 'Yes (and it is one-to-one)'],
            ['f(x) = x² − 6x + 1, and f(1) = f(a) for another number a. Find a.', ['The axis of symmetry is x = 6/2 = 3.', '1 is 2 to the left of 3, so its partner is 2 to the right.'], 'a = 5'],
        ],
        'ha2_function_notation' => [
            ['If f(x) = −x² − 3x + 2, find f(−4)', ['−(−4)² − 3(−4) + 2. Square first: (−4)² = 16. THEN the minus in front: −16.', '−16 + 12 + 2.'], '−2'],
            ['If f(x) = x² − 3x, find f(x + h)', ['Put (x + h) wherever x was: (x + h)² − 3(x + h).', 'Multiply out. It is not f(x) + h.'], 'x² + 2xh + h² − 3x − 3h'],
            ['If f(x) = 2x² − 3x + 1, simplify (f(x + h) − f(x))/h', ['f(x + h) = 2x² + 4xh + 2h² − 3x − 3h + 1.', 'Subtract f(x): 4xh + 2h² − 3h is left. Everything without an h has cancelled.', 'Divide by h.'], '4x + 2h − 3'],
            ['If f(x) = 1/x, simplify (f(x + h) − f(x))/h', ['1/(x + h) − 1/x = (x − (x + h))/(x(x + h)) = −h/(x(x + h)).', 'Divide by h.'], '−1/(x(x + h))'],
        ],
        'ha2_piecewise' => [
            ['f(x) = 2x + 1 if x < 2, and f(x) = x² − 3 if x ≥ 2. Find f(2) and f(−1).', ['2 belongs to the second piece (x ≥ 2): f(2) = 4 − 3 = 1. Not 2·2 + 1.', '−1 < 2, so the first piece: f(−1) = −2 + 1 = −1.'], 'f(2) = 1 and f(−1) = −1'],
            ['f(x) = x + 4 if x < 1, and f(x) = 2x if x ≥ 1. Solve f(x) = 6.', ['First piece: x + 4 = 6 gives x = 2, but 2 is not less than 1. Thrown out.', 'Second piece: 2x = 6 gives x = 3, and 3 ≥ 1. Kept.'], 'x = 3'],
            ['Write |2x + 1| as a piecewise function', ['2x + 1 ≥ 0 when x ≥ −1/2: there the absolute value changes nothing.', 'When x < −1/2 it is the opposite, −(2x + 1).'], '2x + 1 if x ≥ −1/2, −2x − 1 if x < −1/2'],
            ['f(x) = 3x + k if x < 2, and f(x) = x² + 1 if x ≥ 2. For what k do the two pieces meet?', ['At x = 2 both rules must give the same number: 6 + k = 5.'], 'k = −1'],
        ],
        'ha2_variation' => [
            ['y varies inversely as x, and y = 6 when x = 4. Find y when x = 3.', ['Inversely: xy = k, so k = 4·6 = 24.', 'y = 24/3.'], '8'],
            ['y varies directly as the square of x, and y = 12 when x = 2. Find y when x = 5.', ['y = kx²: 12 = 4k, so k = 3.', 'y = 3·25.'], '75'],
            ['z varies directly as x and inversely as the square of y. If x is doubled and y is doubled, what happens to z?', ['z = kx/y². The top is multiplied by 2 and the bottom by 2² = 4.', '2/4 = 1/2.'], 'z is divided by 2'],
            ['Is y = 3x + 2 a direct variation?', ['Direct variation is y = kx: y/x is always the same number.', 'Here x = 1 gives 5 and x = 2 gives 8: the ratios 5 and 4 differ.'], 'No'],
        ],
        'ha2_func_algebra' => [
            ['f(x) = x² − 3x and g(x) = 2x − 5. Find (f − g)(x).', ['x² − 3x − (2x − 5): the minus reaches both terms of g.', 'x² − 3x − 2x + 5.'], 'x² − 5x + 5'],
            ['f(x) = √(x − 1) and g(x) = √(5 − x). Find the domain of f + g, and of f/g.', ['f needs x ≥ 1 and g needs x ≤ 5. The sum needs both.', 'For f/g, g must not be 0 either, which takes out x = 5.'], '1 ≤ x ≤ 5 for f + g, and 1 ≤ x < 5 for f/g'],
            ['f(x) = x² − 9 and g(x) = x − 3. Find (f/g)(x) and its domain.', ['(x − 3)(x + 3)/(x − 3) = x + 3.', 'The domain is decided BEFORE cancelling: g(3) = 0, so 3 stays out.'], 'x + 3, for x ≠ 3'],
        ],
        'ha2_composition' => [
            ['f(x) = 2x + 3 and g(x) = x². Find f(g(x)) and g(f(x)).', ['f(g(x)): put x² into f. That is 2x² + 3.', 'g(f(x)): put 2x + 3 into g. That is (2x + 3)² = 4x² + 12x + 9.', 'They are different: the order matters.'], 'f(g(x)) = 2x² + 3 and g(f(x)) = 4x² + 12x + 9'],
            ['f(x) = x² and g(x) = √(x − 3). Find f(g(x)) and its domain.', ['(√(x − 3))² = x − 3.', 'But g has to be defined first: x ≥ 3. The simplified formula hides this.'], 'x − 3, for x ≥ 3'],
            ['f(x) = 1/(x − 2) and g(x) = √x. Find the domain of f(g(x)).', ['g needs x ≥ 0.', 'f(g(x)) = 1/(√x − 2) needs √x ≠ 2, so x ≠ 4.'], 'x ≥ 0 and x ≠ 4'],
            ['Write h(x) = √(2x + 3) as f(g(x))', ['The inside function is done first: g(x) = 2x + 3.', 'The outside function is done to the result: f(x) = √x.'], 'f(x) = √x, g(x) = 2x + 3'],
        ],
        'ha2_inverses' => [
            ['Find the inverse of f(x) = (2x + 1)/(x − 3)', ['Switch x and y: x = (2y + 1)/(y − 3).', 'xy − 3x = 2y + 1. Collect the y\'s: xy − 2y = 3x + 1, so y(x − 2) = 3x + 1.'], 'f⁻¹(x) = (3x + 1)/(x − 2)'],
            ['Find the inverse of f(x) = √(x − 2) + 3', ['Switch: x = √(y − 2) + 3, so √(y − 2) = x − 3, so y = (x − 3)² + 2.', 'The range of f is y ≥ 3, and that is the domain of the inverse.'], 'f⁻¹(x) = (x − 3)² + 2, for x ≥ 3'],
            ['f(x) = x³ + 2x − 5. Find f⁻¹(7).', ['No formula is needed: f⁻¹(7) is the x for which f(x) = 7.', 'Try x = 2: 8 + 4 − 5 = 7.'], '2'],
            ['f(x) = 4x − 2. Compare f⁻¹(6) with 1/f(6).', ['f⁻¹(6): solve 4x − 2 = 6, so x = 2.', '1/f(6) = 1/22. The −1 in f⁻¹ is not an exponent.'], 'f⁻¹(6) = 2, not 1/22'],
        ],
    ];

    /** Questions about the ideas themselves: [the question, the answer, wrong answers]. Nothing checks these. */
    public const BANKS = [
        'ha2_function_def' => [
            ['A relation is a function when:', 'each x in the domain is paired with exactly one y',
                ['each y in the range is paired with exactly one x', 'its graph is a straight line', 'no horizontal line meets its graph more than once', 'it can be written as an equation', 'its domain is all real numbers']],
            ['The vertical line test says that a graph is the graph of a function when:', 'no vertical line meets the graph more than once',
                ['no horizontal line meets the graph more than once', 'every vertical line meets the graph exactly once', 'every horizontal line meets the graph at least once', 'some vertical line meets the graph exactly once']],
            ['No horizontal line meets the graph of a function f more than once. What does that tell you?', 'f is one-to-one, so its inverse is also a function',
                ['f is many-to-one', 'f is not a function', 'The domain of f is all real numbers', 'The graph of f is a straight line']],
            ['A function is many-to-one when:', 'two different x\'s have the same y',
                ['one x has two different y\'s', 'its graph fails the vertical line test', 'its domain has more than one number in it', 'its range is all real numbers']],
            ['A vertical line meets the graph of a relation at two points. What does that show?', 'The relation is not a function',
                ['The relation is a function that is many-to-one', 'The relation is a one-to-one function', 'The inverse of the relation is not a function', 'The relation has two x-intercepts']],
            ['f is a function, and f(2) = f(5). What must be true?', 'f is not one-to-one',
                ['f is not a function', 'f is one-to-one', 'f is a constant function', 'f has no domain']],
            ['Every x in the domain of a relation is paired with exactly one y, and every y in its range with exactly one x. The relation is:', 'a one-to-one function',
                ['a many-to-one function', 'not a function', 'a constant function', 'a function whose inverse is not a function']],
            ['Which is true of the constant function f(x) = 5?', 'It is a function, and it is many-to-one',
                ['It is not a function, because every x gives the same y', 'It is a one-to-one function', 'It is not a function, because its graph is a horizontal line', 'Its inverse is the function f⁻¹(x) = 1/5']],
        ],
        'ha2_inverses' => [
            ['The graph of f⁻¹ is the reflection of the graph of f in:', 'the line y = x', ['the x-axis', 'the y-axis', 'the origin', 'the line y = −x']],
            ['For a function f that has an inverse, f⁻¹(x) means:', 'the number that f sends to x', ['1/f(x)', 'f(−x)', '−f(x)', 'f(1/x)']],
            ['The domain of f⁻¹ is the same as:', 'the range of f', ['the domain of f', 'the range of f⁻¹', 'all real numbers', 'the domain of 1/f']],
            ['A function has an inverse that is also a function exactly when:', 'it is one-to-one',
                ['it is many-to-one', 'its graph passes the vertical line test', 'its domain is all real numbers', 'it is never equal to 0']],
            ['If f and g are inverses of each other, then (wherever these are defined):', 'f(g(x)) = x and g(f(x)) = x',
                ['f(g(x)) = 1 and g(f(x)) = 1', 'f(x)·g(x) = 1', 'f(g(x)) = x, but g(f(x)) is usually not x', 'f(x) + g(x) = 0']],
            ['f(x) = x², with every real number in its domain, has no inverse function. Why?', 'It is not one-to-one: f(−3) = f(3)',
                ['It is not a function', 'Its domain is not all real numbers', 'A square can never be undone', 'Because f(0) = 0']],
            ['To find the equation of the inverse of y = f(x):', 'switch x and y, then solve for y',
                ['replace x by −x', 'replace y by −y', 'take the reciprocal of f(x)', 'switch x and y, then take the reciprocal']],
        ],
    ];

    // ---- helpers of this unit ---------------------------------------------------------

    /** ax + b written: "2x − 6", "x", "−x − 3", and with the number first when only a is negative: "6 − 2x". */
    private static function line(int $a, int $b): string {
        return $a < 0 && $b > 0 ? $b . ' − ' . (abs($a) === 1 ? '' : abs($a)) . 'x' : self::poly([$a, $b]);
    }

    /** A square root: "√x", "√(x − 3)", "√(2x)". */
    private static function rt(string $inside): string {
        return $inside === 'x' ? '√x' : "√($inside)";
    }

    /** $text with a number added: "… + 3", "… − 2", and nothing for 0. */
    private static function plus(string $text, int $n): string {
        return $n === 0 ? $text : $text . ($n < 0 ? ' − ' : ' + ') . abs($n);
    }

    /** A sum of terms [[coefficient, what it multiplies], ...]: [[2, 'xh'], [−1, 'h²'], [3, '']] is "2xh − h² + 3". */
    private static function terms(array $terms): string {
        $text = '';
        foreach ($terms as [$c, $body]) {
            if ($c === 0) {
                continue;
            }
            $t = $body === '' ? (string)abs($c) : (abs($c) === 1 ? '' : abs($c)) . $body;
            $text .= $text === '' ? ($c < 0 ? '−' : '') . $t : ($c < 0 ? ' − ' : ' + ') . $t;
        }
        return $text === '' ? '0' : $text;
    }

    /** "x = −3 or x = 5" for a set of solutions, smallest first; "no solution" for none. @param int[] $values */
    private static function sol(array $values): string {
        $values = array_values(array_unique($values));
        sort($values);
        return $values === [] ? 'no solution' : implode(' or ', array_map(static fn(int $v): string => 'x = ' . self::m($v), $values));
    }

    /** Wrong answers that are sets of solutions: [how it is written, the set]. @param array<int,int[]> $sets */
    private static function wrongSets(array $sets): array {
        return array_map(static function (array $set): array {
            $set = array_values(array_unique($set));
            sort($set);
            return [self::sol($set), $set];
        }, $sets);
    }

    /** @param int[] $v @return int[] */
    private static function sorted(array $v): array {
        $v = array_values(array_unique($v));
        sort($v);
        return $v;
    }

    /** $count different whole numbers from $min to $max. @return int[] */
    private static function distinct(int $count, int $min, int $max): array {
        return array_slice(self::shuffled(range($min, $max)), 0, $count);
    }

    /** "{−2, 0, 4}" @param int[] $values */
    private static function setText(array $values): string {
        return '{' . implode(', ', array_map(static fn(int $v): string => self::m($v), $values)) . '}';
    }

    /** "(−2, 5)" */
    private static function point($x, $y): string {
        return '(' . (is_string($x) ? $x : self::m($x)) . ', ' . (is_string($y) ? $y : self::m($y)) . ')';
    }

    /** "{(1, 4), (2, −3)}" @param array<int,int[]> $pairs */
    private static function pairsText(array $pairs): string {
        return '{' . implode(', ', array_map(static fn(array $p): string => self::point($p[0], $p[1]), $pairs)) . '}';
    }

    /** A formula with the set it holds on: "x + 3, for x ≠ 3". */
    private static function on(string $formula, string $set): string {
        return "$formula, for $set";
    }

    /** (x − h)² written: "(x − 3)²", "x²". */
    private static function sq(int $h): string {
        return $h === 0 ? 'x²' : self::factor($h) . '²';
    }

    // ---- domain and range -------------------------------------------------------------

    private static function gen_domain_range(): ?array {
        $kind = self::r(1, 17);
        $n = self::r(1, 9);
        [$tn, $tm] = [(string)$n, self::m(-$n)];
        $domain = static fn(string $e): string => "What is the domain of f(x) = $e?";
        $range = static fn(string $e): string => "What is the range of f(x) = $e?";
        if ($kind === 1) {
            [$a, $t] = [self::pick([1, 2, 3, -1, -2, -3]), self::r(-6, 6)];
            $e = self::rt(self::line($a, -$a * $t));
            [$tt, $to] = [self::m($t), self::m(-$t)];
            return self::mc('domain, the root of a line' . ($a < 0 ? ' that falls' : ''), $domain($e), $a > 0 ? "x ≥ $tt" : "x ≤ $tt",
                ["x ≥ $tt", "x ≤ $tt", "x > $tt", "x < $tt", "x ≥ $to", "x ≤ $to", 'all real numbers', "x ≠ $tt"], ['domain' => $e, 'special' => [$t, -$t]]);
        }
        if ($kind === 2) {
            $e = self::over(self::pick(['1', 'x', self::poly([1, -$n]), self::poly([1, $n])]), self::poly([1, 0, -$n * $n]));
            return self::mc('domain, a denominator with two zeros', $domain($e), "x ≠ $tm and x ≠ $tn",
                ["x ≠ $tn", "x ≠ $tm", self::between($tm, $tn), self::outside($tm, $tn), 'all real numbers', 'x ≠ ' . $n * $n, 'x ≠ 0', "x > $tn"], ['domain' => $e, 'special' => [$n, -$n, $n * $n, 0]]);
        }
        if ($kind === 3) {
            $e = self::over(self::pick(['1', 'x', self::poly([1, -$n])]), self::poly([1, 0, $n * $n]));
            return self::mc('domain, a denominator that is never zero', $domain($e), 'all real numbers',
                ["x ≠ $tm and x ≠ $tn", "x ≠ $tn", "x ≠ $tm", 'x ≠ ' . self::m(-$n * $n), 'x ≠ 0', 'x > 0', self::outside($tm, $tn)], ['domain' => $e, 'special' => [$n, -$n, -$n * $n, 0]]);
        }
        if ($kind <= 5) {
            [$a, $b] = self::distinct(2, -6, 7);
            $e = self::over(self::rt(self::poly([1, -$a])), self::poly([1, -$b]));
            [$ta, $tb] = [self::m($a), self::m($b)];
            return $b > $a
                ? self::mc('domain, a root over a denominator whose zero is in it', $domain($e), "x ≥ $ta and x ≠ $tb",
                    ["x ≥ $ta", "x > $ta and x ≠ $tb", "x ≠ $tb", "x > $tb", "x ≠ $ta and x ≠ $tb", "x ≤ $ta", 'all real numbers'], ['domain' => $e, 'special' => [$a, $b]])
                : self::mc('domain, a root over a denominator whose zero is not in it', $domain($e), "x ≥ $ta",
                    ["x ≠ $tb", "x > $ta", "x ≥ $tb", "x > $tb", "x ≥ $tb and x ≠ $ta", "x ≠ $ta and x ≠ $tb", 'all real numbers', "x ≤ $ta"], ['domain' => $e, 'special' => [$a, $b]]);
        }
        if ($kind === 6) {
            $a = self::nz(-8, 8);
            $falls = self::r(1, 2) === 1;
            $e = self::pick([1, 1, 2, 5]) . '/' . self::rt($falls ? self::line(-1, $a) : self::poly([1, -$a]));
            [$ta, $to] = [self::m($a), self::m(-$a)];
            return self::mc('domain, a root in the denominator', $domain($e), $falls ? "x < $ta" : "x > $ta",
                ["x < $ta", "x > $ta", "x ≤ $ta", "x ≥ $ta", "x ≠ $ta", 'all real numbers', $falls ? "x < $to" : "x > $to"], ['domain' => $e, 'special' => [$a, -$a]]);
        }
        if ($kind === 7) {
            $between = self::r(1, 2) === 1;
            $e = self::rt($between ? $n * $n . ' − x²' : self::poly([1, 0, -$n * $n]));
            return self::mc('domain, the root of a quadratic, ' . ($between ? 'between' : 'outside'), $domain($e), $between ? self::between($tm, $tn, false) : self::outside($tm, $tn, false),
                [self::between($tm, $tn, false), self::outside($tm, $tn, false), self::between($tm, $tn), self::outside($tm, $tn), "x ≥ $tn", "x ≤ $tn", 'all real numbers', "x ≥ $tm"], ['domain' => $e, 'special' => [$n, -$n]]);
        }
        if ($kind === 8) {
            $e = self::poly([self::nz(-3, 3), self::r(-5, 5), self::r(-9, 9), self::nz(-9, 9)]);
            return self::mc('domain, a polynomial', $domain($e), 'all real numbers', ['x ≥ 0', 'x ≠ 0', 'x > 0', 'x ≤ 0', 'x ≥ 1', 'x ≠ 1'], ['domain' => $e, 'special' => [0, 1]]);
        }
        [$h, $k] = [self::r(-5, 5), self::r(-9, 9)];
        [$th, $tk] = [self::m($h), self::m($k)];
        if ($kind <= 10) {
            // A parabola: from its vertex up, or from its vertex down.
            $a = self::pick([1, 1, 2, -1, -1, -2]);
            $standard = self::r(1, 2) === 1;
            $c = [$a, -2 * $a * $h, $a * $h * $h + $k];
            $e = $standard ? self::poly($c) : self::plus(self::coef($a) . self::sq($h), $k);
            return self::mc('range, a parabola that opens ' . ($a > 0 ? 'up' : 'down') . ($standard ? '' : ', vertex form'), $range($e), $a > 0 ? "y ≥ $tk" : "y ≤ $tk",
                ["y ≥ $tk", "y ≤ $tk", $a > 0 ? "y > $tk" : "y < $tk", "y ≥ $th", "y ≤ $th", 'all real numbers', 'y ≥ ' . self::m($c[2]), 'y ≤ ' . self::m($c[2]), 'y ≥ ' . self::m(-$k)],
                ['range' => $e, 'special' => [$k], 'near' => [$h]]);
        }
        if ($kind <= 12) {
            // A square root, or an absolute value, moved up or down, perhaps turned over.
            $root = $kind === 11;
            $mult = $root ? self::pick([1, 1, -1, 2, -2]) : self::pick([1, 1, -1, 2, -3]);
            if ($k === 0) {
                return null;
            }
            $e = self::plus(self::coef($mult) . ($root ? self::rt(self::poly([1, -$h])) : '|' . self::poly([1, -$h]) . '|'), $k);
            return self::mc('range, ' . ($root ? 'a square root' : 'an absolute value') . ($mult < 0 ? ' turned over' : ''), $range($e), $mult > 0 ? "y ≥ $tk" : "y ≤ $tk",
                ["y ≥ $tk", "y ≤ $tk", "y ≥ $th", "y ≤ $th", 'y ≥ 0', 'all real numbers', $mult > 0 ? "y > $tk" : "y < $tk", 'y ≥ ' . self::m(-$k), 'y ≤ 0'],
                ['range' => $e, 'special' => [$k], 'near' => [$h]]);
        }
        if ($kind === 13) {
            $a = self::nz(-9, 9);
            $shifted = self::r(1, 2) === 1 && $h !== 0;
            $e = self::plus(self::over(self::m($a), $shifted ? self::poly([1, -$h]) : 'x'), $k);
            return self::mc('range, a number over x' . ($k === 0 ? '' : ', moved'), $range($e), "y ≠ $tk",
                ['y ≠ 0', 'y ≠ ' . self::m($a), 'all real numbers', "y > $tk", 'y ≠ ' . self::m(-$k), "y ≥ $tk", 'y > 0', $shifted ? "y ≠ $th" : "y < $tk"],
                ['range' => $e, 'special' => [$k], 'near' => [$shifted ? $h : 0]]);
        }
        if ($kind <= 15) {
            // A relation as a set of ordered pairs.
            $pairs = [];
            while (count($pairs) < 5) {
                [$x, $y] = [self::r(-4, 6), self::r(-4, 6)];
                $pairs["$x,$y"] = [$x, $y];
            }
            $pairs = array_values($pairs);
            [$dom, $ran] = [self::sorted(array_column($pairs, 0)), self::sorted(array_column($pairs, 1))];
            $askDomain = $kind === 14;
            [$asked, $other, $v] = $askDomain ? [$dom, $ran, 'x'] : [$ran, $dom, 'y'];
            if ($dom === $ran || count($asked) === 5 || count($asked) < 3) {
                return null;
            }
            $union = self::sorted([...$dom, ...$ran]);
            $extra = array_values(array_diff($other, $asked));
            $wrong = [[self::setText($other), $other], [self::setText($union), $union], [self::between(self::m($asked[0]), self::m(end($asked)), false, $v), 'interval'], ['all real numbers', 'all'],
                      [self::setText(array_slice($asked, 1)), array_slice($asked, 1)], [self::setText(array_slice($asked, 0, -1)), array_slice($asked, 0, -1)]];
            if ($extra !== []) {
                $more = self::sorted([...$asked, $extra[0]]);
                $wrong[] = [self::setText($more), $more];
            }
            return self::choices($askDomain ? 'domain of a set of ordered pairs' : 'range of a set of ordered pairs', 'What is the ' . ($askDomain ? 'domain' : 'range') . ' of the relation ' . self::pairsText($pairs) . '?',
                self::setText($asked), $asked, $wrong, ['pairs' => $askDomain ? 'domain' : 'range']);
        }
        if ($kind === 16) {
            // A segment, described: which ends count.
            [$x1, $y1] = [self::r(-8, 3), self::r(-8, 8)];
            [$x2, $y2] = [$x1 + self::r(2, 8), self::r(-8, 8)];
            [$left, $right] = [self::r(1, 2) === 1, self::r(1, 2) === 1];
            if ($y1 === $y2) {
                return null;
            }
            [$p, $q] = [self::point($x1, $y1), self::point($x2, $y2)];
            $ends = $left && $right ? 'Both endpoints are included (closed dots).' : (!$left && !$right ? 'Neither endpoint is included (open dots).'
                : ($left ? "$p is included (a closed dot) and $q is not (an open dot)." : "$p is not included (an open dot) and $q is (a closed dot)."));
            $askDomain = self::r(1, 3) === 1;
            [$v, $lo, $hi, $loIn, $hiIn] = $askDomain ? ['x', $x1, $x2, $left, $right] : ($y1 < $y2 ? ['y', $y1, $y2, $left, $right] : ['y', $y2, $y1, $right, $left]);
            $write = static fn(int $a, bool $aIn, int $b, bool $bIn): string => self::m($a) . ($aIn ? ' ≤ ' : ' < ') . $v . ($bIn ? ' ≤ ' : ' < ') . self::m($b);
            [$oLo, $oHi] = $askDomain ? [min($y1, $y2), max($y1, $y2)] : [$x1, $x2];
            return self::mc('a segment, its ' . ($askDomain ? 'domain' : 'range' . ($y1 > $y2 ? ' when it falls' : '')), "The graph of f is the line segment from $p to $q. $ends\nWhat is the " . ($askDomain ? 'domain' : 'range') . ' of f?',
                $write($lo, $loIn, $hi, $hiIn), [$write($lo, !$loIn, $hi, $hiIn), $write($lo, $loIn, $hi, !$hiIn), $write($lo, !$loIn, $hi, !$hiIn), $write($oLo, true, $oHi, true), $write($oLo, $loIn, $oHi, $hiIn), 'all real numbers'],
                ['segment' => [$x1, $y1, $x2, $y2, $left, $right], 'ask' => $askDomain ? 'domain' : 'range']);
        }
        // A circle, described.
        $r = self::r(1, 7);
        if ($h === $k) {
            return null;
        }
        $askDomain = self::r(1, 2) === 1;
        [$v, $c, $o] = $askDomain ? ['x', $h, $k] : ['y', $k, $h];
        return self::mc('a circle, its ' . ($askDomain ? 'domain' : 'range'), 'The graph of a relation is the circle with center ' . self::point($h, $k) . " and radius $r. What is the " . ($askDomain ? 'domain' : 'range') . ' of the relation?',
            self::between(self::m($c - $r), self::m($c + $r), false, $v),
            [self::between(self::m($c - $r), self::m($c + $r), true, $v), self::between(self::m($o - $r), self::m($o + $r), false, $v), self::between(self::m(-$r), (string)$r, false, $v), self::outside(self::m($c - $r), self::m($c + $r), false, $v),
             'all real numbers', self::between(self::m($c), self::m($c + $r), false, $v), "$v ≥ " . self::m($c - $r)], ['circle' => [$h, $k, $r], 'ask' => $askDomain ? 'domain' : 'range']);
    }

    // ---- what a function is -------------------------------------------------------------

    /** Four ordered pairs: 'one' (a one-to-one function), 'many' (a function in which two x's share a y) or 'not' (an x with two y's). */
    private static function relation(string $type): string {
        [$xs, $ys] = [self::distinct(4, -5, 9), self::distinct(4, -5, 9)];
        if ($type === 'many') {
            $ys[1] = $ys[0];
        } elseif ($type === 'not') {
            $xs[1] = $xs[0];
        }
        return self::pairsText(self::shuffled(array_map(null, $xs, $ys)));
    }

    private static function gen_function_def(): ?array {
        $kind = self::r(1, 14);
        $n = self::r(2, 9);
        if ($kind >= 13) {
            return self::bank('ha2_function_def');
        }
        if ($kind <= 3) {
            // Five relations, one of which is what is asked for.
            [$ask, $types] = [['function', ['many', 'not', 'not', 'not', 'not']], ['not', ['not', 'many', 'many', 'one', 'one']], ['one-to-one', ['one', 'many', 'many', 'not', 'not']]][$kind - 1];
            if ($kind === 1 && self::r(1, 3) === 1) {
                $types[0] = 'one';
            }
            $options = array_map(static fn(string $t): string => self::relation($t), $types);
            if (count(array_unique($options)) < 5) {
                return null;
            }
            $prompt = ['function' => 'Which of these relations is a function?', 'not' => 'Which of these relations is NOT a function?', 'one-to-one' => 'Which of these relations is a one-to-one function?'][$ask];
            return self::fixed('ordered pairs, which is ' . ['function' => 'a function', 'not' => 'not a function', 'one-to-one' => 'one-to-one'][$ask], $prompt, $options, 0, ['pairs' => $ask], true);
        }
        if ($kind === 4) {
            [$a, $b, $c] = self::distinct(3, -6, 9);
            [$p, $q, $s] = self::distinct(3, -6, 9);
            $pairs = self::shuffled([self::point($a, $p), self::point($b, $q), self::point($a, 'k'), self::point($c, $s)]);
            return self::whole('the value that keeps it a function', 'The relation {' . implode(', ', $pairs) . '} is a function. What must k be?', $p, ['relation with k' => true]);
        }
        if ($kind === 5) {
            [$size, $values] = [self::r(2, 3), self::r(2, 4)];
            $oneToOne = $values >= $size && self::r(1, 2) === 1;
            $answer = 1;
            for ($i = 0; $i < $size; $i++) {
                $answer *= $oneToOne ? $values - $i : $values;
            }
            return self::whole($oneToOne ? 'counting one-to-one functions' : 'counting functions', 'How many different ' . ($oneToOne ? 'one-to-one ' : '') . 'functions have the domain ' . self::setText(range(1, $size))
                . ' and take all of their values from the set ' . self::setText(range(5, 4 + $values)) . '?', $answer, ['count' => $oneToOne ? 'one-to-one' : 'all']);
        }
        if ($kind <= 7) {
            // An equation: is y a function of x?
            $yes = ['y = x³', 'y = |x|', "y = x² − $n", 'x = y³', "xy = $n", 'y = ' . self::rt("x + $n"), "x² + y = $n", "2x + 3y = $n", "y = |x| − $n", "y³ = x − $n"];
            $no = ['x = y²', 'x² + y² = ' . $n * $n, '|y| = x', "y² = x + $n", "x = |y| − $n", "y² − x² = $n", "x = y² − $n", "|x| + |y| = $n", 'x² = y²'];
            $is = $kind === 6;
            $options = $is ? [self::pick($yes), ...array_slice(self::shuffled($no), 0, 4)] : [self::pick($no), ...array_slice(self::shuffled($yes), 0, 4)];
            return self::fixed($is ? 'equations, which makes y a function of x' : 'equations, which does not make y a function of x',
                $is ? 'Which equation defines y as a function of x?' : 'Which equation does NOT define y as a function of x?', $options, 0, ['equations' => $is ? 'function' : 'not'], true);
        }
        if ($kind <= 9) {
            $one = ['f(x) = x³', "f(x) = 2x + $n", 'f(x) = 1/x', 'f(x) = √x', "f(x) = x³ + $n", "f(x) = $n − 3x", 'f(x) = ' . self::rt("x − $n"), "f(x) = $n/x"];
            $many = ['f(x) = x²', 'f(x) = |x|', "f(x) = x² − $n", "f(x) = |x − $n|", 'f(x) = x⁴', "f(x) = $n", "f(x) = (x − $n)²", "f(x) = $n − x²", 'f(x) = −|x|', 'f(x) = ' . self::poly([1, 2 * $n, 0])];
            $is = $kind === 8;
            $options = $is ? [self::pick($one), ...array_slice(self::shuffled($many), 0, 4)] : [self::pick($many), ...array_slice(self::shuffled($one), 0, 4)];
            return self::fixed($is ? 'named functions, which is one-to-one' : 'named functions, which is many-to-one',
                $is ? 'Which of these functions is one-to-one?' : 'Which of these functions is NOT one-to-one (it is many-to-one)?', $options, 0, ['functions' => $is ? 'one-to-one' : 'many'], true);
        }
        if ($kind === 10) {
            // Many-to-one, seen: the other x with the same y.
            [$h, $c] = [self::r(-5, 5), self::r(-9, 9)];
            $p = $h + self::nz(-6, 6);
            $abs = self::r(1, 3) === 1;
            $e = $abs ? self::plus('|' . self::poly([1, -$h]) . '|', $c) : self::poly([1, -2 * $h, $c]);
            $tp = self::m($p);
            return self::whole('the other x with the same y, ' . ($abs ? 'an absolute value' : 'a parabola'), "f(x) = $e is not one-to-one: f($tp) = f(a) for one other number a. What is a?", 2 * $h - $p, ['f' => $e, 'p' => $p]);
        }
        if ($kind === 11) {
            // The vertical line test, counted.
            if (self::r(1, 3) === 1) {
                $c = -$n + self::pick([0, 0, self::r(1, 9), -self::r(1, 5)]);
                return self::whole('a vertical line and a parabola on its side', 'At how many points does the vertical line x = ' . self::m($c) . " meet the graph of x = y² − $n?", $c > -$n ? 2 : ($c === -$n ? 1 : 0),
                    ['equation' => ['x', "y² − $n"], 'line' => ['x', $c]]);
            }
            $c = self::pick([$n, -$n, $n + self::r(1, 3), -$n - self::r(1, 3), self::r(1 - $n, $n - 1), self::r(1 - $n, $n - 1), self::r(1 - $n, $n - 1)]);
            return self::whole('a vertical line and a circle', 'At how many points does the vertical line x = ' . self::m($c) . ' meet the graph of x² + y² = ' . $n * $n . '?', abs($c) < $n ? 2 : (abs($c) === $n ? 1 : 0),
                ['equation' => ['x² + y²', (string)($n * $n)], 'line' => ['x', $c]]);
        }
        // The horizontal line test, counted.
        [$h, $k] = [self::r(-5, 5), self::r(-6, 6)];
        $shape = self::pick(['parabola', 'parabola', 'absolute value', 'cubic']);
        $e = ['parabola' => self::plus(self::sq($h), $k), 'absolute value' => self::plus('|' . self::poly([1, -$h]) . '|', $k), 'cubic' => self::plus('x³', $k)][$shape];
        $c = $k + self::pick([0, 0, self::r(1, 9), self::r(1, 9), -self::r(1, 3)]);
        $answer = $shape === 'cubic' ? 1 : ($c > $k ? 2 : ($c === $k ? 1 : 0));
        return self::whole("a horizontal line and a graph, $shape", 'At how many points does the horizontal line y = ' . self::m($c) . " meet the graph of y = $e?", $answer, ['equation' => ['y', $e], 'line' => ['y', $c]]);
    }

    // ---- function notation --------------------------------------------------------------

    private static function gen_function_notation(): ?array {
        $kind = self::r(1, 12);
        [$a, $b, $c] = [self::pick([1, 1, 2, -1, -1, -2, 3]), self::nz(-6, 6), self::r(-9, 9)];
        $f = self::poly([$a, $b, $c]);
        $quotient = '(f(x + h) − f(x))/h';
        if ($kind <= 2) {
            $at = self::r(1, 5) === 1 ? self::r(2, 5) : -self::r(1, 5);
            return self::whole('the value at a number, ' . ($a < 0 ? 'a minus in front of the square' : 'a quadratic'), "If f(x) = $f, what is f(" . self::m($at) . ')?', $a * $at * $at + $b * $at + $c, ['f' => $f, 'at' => $at]);
        }
        if ($kind === 3) {
            $s = self::nz(-3, 3);
            $input = self::poly([1, $s]);
            $write = static fn(array $k): array => [self::poly($k), $k];
            return self::choices('f of x plus a number', "If f(x) = $f, then f($input) = ?", self::poly([$a, 2 * $a * $s + $b, $a * $s * $s + $b * $s + $c]), [$a, 2 * $a * $s + $b, $a * $s * $s + $b * $s + $c], [
                $write([$a, $b, $c + $s]), $write([$a, $b, $a * $s * $s + $b * $s + $c]), $write([$a, 2 * $a * $s + $b, $a * $s * $s + $c]), $write([$a, -2 * $a * $s + $b, $a * $s * $s - $b * $s + $c]),
                $write([$a, $b, $a * $s * $s + $c]), $write([$a, $b, 2 * $c + $a * $s * $s + $b * $s]), $write([$a, 2 * $a * $s + $b, $a * $s + $b * $s + $c]),
            ], ['f' => $f, 'input' => $input]);
        }
        if ($kind === 4) {
            $k = self::pick([2, 3, -1, -1, -2]);
            $input = self::coef($k) . 'x';
            $write = static fn(array $c): array => [self::poly($c), $c];
            return self::choices($k === -1 ? 'f of −x' : 'f of a multiple of x', "If f(x) = $f, then f($input) = ?", self::poly([$a * $k * $k, $b * $k, $c]), [$a * $k * $k, $b * $k, $c], [
                $write([$a * $k, $b * $k, $c * $k]), $write([$a * $k, $b * $k, $c]), $write([$a * $k * $k, $b * $k, $c * $k]), $write([$a, $b * $k, $c]), $write([$a * $k * $k, $b, $c]), $write([$a, $b, $c]), $write([$a * $k, $b, $c]),
                $write([-$a, -$b, $c]), $write([$a, -$b, -$c]),
            ], ['f' => $f, 'input' => $input]);
        }
        if ($kind === 5) {
            $right = [[$a, 'x²'], [2 * $a, 'xh'], [$a, 'h²'], [$b, 'x'], [$b, 'h'], [$c, '']];
            return self::mc('f of x plus h', "If f(x) = $f, then f(x + h) = ?", self::terms($right), [
                self::terms([[$a, 'x²'], [$b, 'x'], [1, 'h'], [$c, '']]), self::terms([[$a, 'x²'], [$a, 'h²'], [$b, 'x'], [$b, 'h'], [$c, '']]), self::terms([[$a, 'x²'], [2 * $a, 'xh'], [$a, 'h²'], [$b, 'x'], [$c, '']]),
                self::terms([[$a, 'x²'], [$a, 'h²'], [$b, 'x'], [$c, '']]), self::terms([[$a, 'x²'], [$a, 'xh'], [$a, 'h²'], [$b, 'x'], [$b, 'h'], [$c, '']]), self::terms([[$a, 'x²'], [2 * $a, 'xh'], [$a, 'h²'], [$b, 'x'], [1, 'h'], [$c, '']]),
                self::terms([[$a, 'x²'], [2 * $a, 'xh'], [1, 'h²'], [$b, 'x'], [$b, 'h'], [$c, '']]),
            ], ['f' => $f, 'input' => 'x + h']);
        }
        if ($kind === 6) {
            $line = self::poly([$b, $c]);
            return self::whole('difference quotient, a line', "If f(x) = $line, then $quotient simplifies to one number. What number?", $b, ['f' => $line, 'quotient' => true]);
        }
        if ($kind <= 8) {
            return self::mc('difference quotient, a quadratic', "If f(x) = $f, simplify the difference quotient $quotient.", self::terms([[2 * $a, 'x'], [$a, 'h'], [$b, '']]), [
                self::terms([[2 * $a, 'x'], [$b, '']]), self::terms([[2 * $a, 'x'], [1, 'h'], [$b, '']]), self::terms([[$a, 'h'], [$b, '']]), self::terms([[2 * $a, 'x'], [$a, 'h²'], [$b, '']]), self::terms([[2 * $a, 'xh'], [$a, 'h²'], [$b, 'h']]),
                self::terms([[$a, 'x'], [$a, 'h'], [$b, '']]), self::terms([[2 * $a, 'x'], [$a, 'h'], [$b + $c, '']]), self::terms([[2 * $a, 'x'], [$a, 'h']]), self::terms([[2 * $a, 'x'], [2 * $a, 'h'], [$b, '']]),
            ], ['f' => $f, 'quotient' => true]);
        }
        if ($kind === 9) {
            $a = self::pick([1, 1, 2, -1]);
            $cubic = self::poly([$a, 0, 0, $c]);
            return self::mc('difference quotient, a cubic', "If f(x) = $cubic, simplify the difference quotient $quotient.", self::terms([[3 * $a, 'x²'], [3 * $a, 'xh'], [$a, 'h²']]), [
                self::terms([[3 * $a, 'x²']]), self::terms([[3 * $a, 'x²'], [$a, 'h²']]), self::terms([[3 * $a, 'x²'], [3 * $a, 'xh'], [$a, 'h³']]), self::terms([[$a, 'x²'], [$a, 'xh'], [$a, 'h²']]), self::terms([[3 * $a, 'x²h'], [3 * $a, 'xh²'], [$a, 'h³']]),
                self::terms([[3 * $a, 'x²'], [3 * $a, 'xh'], [$a, 'h²'], [$c, '']]), self::terms([[3 * $a, 'x²'], [3 * $a, 'x'], [$a, 'h²']]), self::terms([[3 * $a, 'x²'], [$a, 'xh'], [$a, 'h²']]),
            ], ['f' => $cubic, 'quotient' => true]);
        }
        if ($kind === 10) {
            $n = self::nz(-7, 7);
            $recip = self::over(self::m($n), 'x');
            $den = 'x(x + h)';
            return self::mc('difference quotient, a number over x', "If f(x) = $recip, simplify the difference quotient $quotient.", self::over(self::m(-$n), $den), [
                self::over(self::m($n), $den), self::over(self::m(-$n), 'x²'), self::over(self::coef(-$n) . 'h', $den), self::over(self::m(-$n), 'x + h'), self::over(self::m(-$n), 'x² + h'), self::over(self::m($n), 'h'), self::over(self::m($n), 'x²'),
            ], ['f' => $recip, 'quotient' => true]);
        }
        if ($kind === 11) {
            $p = self::r(-5, 4);
            $q = $p + self::r(1, 6);
            return self::whole('average rate of change', "What is the average rate of change of f(x) = $f from x = " . self::m($p) . ' to x = ' . self::m($q) . '?', $a * ($p + $q) + $b, ['f' => $f, 'from' => $p, 'to' => $q]);
        }
        // The difference quotient at a number.
        $p = self::nz(-4, 5);
        $slope = 2 * $a * $p + $b;
        if ($slope === 0) {
            return null;
        }
        $tp = self::m($p);
        $left = $p < 0 ? "(f($tp + h) − f($tp))/h" : "(f($p + h) − f($p))/h";
        return self::mc('difference quotient at a number', "If f(x) = $f, simplify $left.", self::terms([[$a, 'h'], [$slope, '']]), [
            self::terms([[$slope, '']]), self::terms([[$a, 'h²'], [$slope, 'h']]), self::terms([[$a, 'h'], [$a * $p + $b, '']]), self::terms([[2 * $a, 'h'], [$slope, '']]), self::terms([[$a, 'h'], [$slope + $c, '']]), self::terms([[$a, 'h'], [2 * $a * $p, '']]),
            self::terms([[$a, 'h'], [-$slope, '']]), self::terms([[$a, 'h']]),
        ], ['f' => $f, 'quotient at' => $p]);
    }

    // ---- piecewise functions ---------------------------------------------------------------

    /** The rules of a piecewise function, one to a line. @param array<int,string[]> $pieces [[rule, where], ...] */
    private static function pieces(array $pieces): string {
        return implode("\n", array_map(static fn(array $p): string => "f(x) = $p[0] if $p[1]", $pieces));
    }

    private static function gen_piecewise(): ?array {
        $kind = self::r(1, 14);
        $c = self::r(-4, 4);
        $tc = self::m($c);
        $leftOwns = self::r(1, 2) === 1;
        [$c1, $c2] = $leftOwns ? ["x ≤ $tc", "x > $tc"] : ["x < $tc", "x ≥ $tc"];
        [$a1, $b1, $d] = [self::nz(-3, 3), self::r(-6, 6), self::r(-9, 9)];
        if ($kind <= 4) {
            $e1 = self::line($a1, $b1);
            $quad = self::r(1, 2) === 1;
            [$a2, $b2] = [self::nz(-3, 3), self::r(-6, 6)];
            $e2 = $quad ? self::poly([1, 0, $d]) : self::line($a2, $b2);
            $pieces = [[$e1, $c1], [$e2, $c2]];
            $f1 = static fn(int $x): int => $a1 * $x + $b1;
            $f2 = static fn(int $x): int => $quad ? $x * $x + $d : $a2 * $x + $b2;
            if ($kind <= 2) {
                if ($f1($c) === $f2($c)) {
                    return null;
                }
                return self::whole('the value at the boundary', self::pieces($pieces) . "\nWhat is f($tc)?", $leftOwns ? $f1($c) : $f2($c), ['pieces' => $pieces, 'at' => [$c]]);
            }
            [$p, $q] = [$c - self::r(1, 4), $c + self::r(1, 4)];
            return self::whole('values on both pieces', self::pieces($pieces) . "\nWhat is f(" . self::m($p) . ') + f(' . self::m($q) . ')?', $f1($p) + $f2($q), ['pieces' => $pieces, 'at' => [$p, $q]]);
        }
        if ($kind === 5) {
            // Three pieces, asked at both boundaries.
            $a = self::r(-4, 1);
            $b = $a + self::r(1, 4);
            [$ta, $tb] = [self::m($a), self::m($b)];
            $conds = $leftOwns ? ["x ≤ $ta", "$ta < x ≤ $tb", "x > $tb"] : ["x < $ta", "$ta ≤ x < $tb", "x ≥ $tb"];
            [$a3, $b3] = [self::nz(-3, 3), self::r(-6, 6)];
            $pieces = [[self::line($a1, $b1), $conds[0]], [self::poly([1, 0, $d]), $conds[1]], [self::line($a3, $b3), $conds[2]]];
            $answer = $leftOwns ? ($a1 * $a + $b1) + ($b * $b + $d) : ($a * $a + $d) + ($a3 * $b + $b3);
            return self::whole('three pieces, at both boundaries', self::pieces($pieces) . "\nWhat is f($ta) + f($tb)?", $answer, ['pieces' => $pieces, 'at' => [$a, $b]]);
        }
        if ($kind <= 7) {
            // Solve on each piece; keep what lies in the piece.
            [$a1, $a2] = [self::pick([1, 2, -1, -2]), self::pick([1, 2, 3, -1])];
            [$x1, $x2, $v] = [self::r(-8, 8), self::r(-8, 8), self::r(-6, 9)];
            if ($x1 === $x2) {
                return null;
            }
            $pieces = [[self::line($a1, $v - $a1 * $x1), $c1], [self::line($a2, $v - $a2 * $x2), $c2]];
            $valid = self::sorted([...(($leftOwns ? $x1 <= $c : $x1 < $c) ? [$x1] : []), ...(($leftOwns ? $x2 > $c : $x2 >= $c) ? [$x2] : [])]);
            return self::choices('solve, two lines, ' . count($valid) . ' of 2 candidates work', self::pieces($pieces) . "\nSolve f(x) = " . self::m($v) . '.', self::sol($valid), $valid,
                self::wrongSets([[$x1, $x2], [$x1], [$x2], [], [-$x1, -$x2], [$c], [$x1, $c], [$x2, $c]]), ['pieces' => $pieces, 'value' => $v]);
        }
        if ($kind === 8) {
            // A parabola and a line: three candidates.
            $n = self::r(1, 5);
            $b = self::r(-9, 9);
            $parabolaLeft = self::r(1, 2) === 1;
            $pieces = $parabolaLeft ? [['x²', $c1], [self::poly([1, $b]), $c2]] : [[self::poly([1, $b]), $c1], ['x²', $c2]];
            $inLeft = static fn(int $x): bool => $leftOwns ? $x <= $c : $x < $c;
            $lineRoot = $n * $n - $b;
            $valid = self::sorted([...array_filter([-$n, $n], static fn(int $x): bool => $inLeft($x) === $parabolaLeft), ...($inLeft($lineRoot) !== $parabolaLeft ? [$lineRoot] : [])]);
            return self::choices('solve, a parabola and a line', self::pieces($pieces) . "\nSolve f(x) = " . $n * $n . '.', self::sol($valid), $valid,
                self::wrongSets([[-$n, $n, $lineRoot], [-$n, $n], [$n], [-$n], [$lineRoot], [], [$n, $lineRoot], [-$n, $lineRoot]]), ['pieces' => $pieces, 'value' => $n * $n]);
        }
        if ($kind === 9) {
            // The constant that makes the pieces meet.
            $a1 = self::pick([1, 2, 3, -1, -2]);
            $quad = self::r(1, 2) === 1;
            [$a2, $b2] = [self::nz(-3, 3), self::r(-6, 6)];
            $pieces = [[self::coef($a1) . 'x + k', "x < $tc"], [$quad ? self::poly([1, 0, $d]) : self::line($a2, $b2), "x ≥ $tc"]];
            return self::whole('the constant that makes the pieces meet', self::pieces($pieces) . "\nFor what value of k do the two pieces meet at x = $tc (so that the graph has no jump)?",
                ($quad ? $c * $c + $d : $a2 * $c + $b2) - $a1 * $c, ['pieces' => $pieces, 'meet at' => $c]);
        }
        if ($kind <= 11) {
            // An absolute value written in pieces.
            [$m, $b] = [self::pick([1, 1, 1, 2, 3, -1, -2]), self::nz(-8, 8)];
            [$p, $n] = [self::line($m, $b), self::line(-$m, -$b)];
            $t = self::frac(-$b, $m);
            $to = self::frac($b, $m);
            [$geq, $lt] = $m > 0 ? ['≥', '<'] : ['≤', '>'];
            $write = static fn(string $e1, string $at1, string $e2, string $at2): string => "$e1 if x $geq $at1, $e2 if x $lt $at2";
            $abs = "|$p|";
            return self::mc('an absolute value in pieces' . (abs($m) > 1 ? ', with a coefficient' : ''), "Which piecewise function is the same as $abs?", $write($p, $t, $n, $t), [
                $write($n, $t, $p, $t), $write($p, '0', $n, '0'), $write($p, $to, $n, $to), $write($p, $t, self::line(-$m, $b), $t), $write($p, $t, self::line($m, -$b), $t), $write($n, $to, $p, $to), $write($p, self::m(-$b), $n, self::m(-$b)),
            ], ['abs' => $abs, 'special' => [-$b / $m, $b / $m, 0, -$b]]);
        }
        if ($kind === 12) {
            // The range: a line that stops at 0, then a parabola.
            [$s, $p, $q] = [self::pick([1, -1]), self::r(-6, 6), self::r(-6, 6)];
            [$tp, $tq] = [self::m($p), self::m($q)];
            $pieces = [[self::line($s, $p), 'x < 0'], [self::poly([1, 0, $q]), 'x ≥ 0']];
            if ($s < 0) {
                [$right, $wrong] = $q <= $p ? ["y ≥ $tq", ["y > $tp", "y ≥ $tp", "y > $tq", 'all real numbers', 'y ≥ 0', "y ≤ $tq", "y < $tp"]] : ["y > $tp", ["y ≥ $tq", "y ≥ $tp", "y > $tq", 'all real numbers', "y < $tp", 'y ≥ 0']];
            } else {
                [$right, $wrong] = $q <= $p ? ['all real numbers', ["y ≥ $tq", "y < $tp", "y > $tp", "y ≠ $tp", "y ≥ $tp", "y ≤ $tp"]]
                    : ["y < $tp or y ≥ $tq", ['all real numbers', "y ≥ $tq", "y < $tp", "y ≤ $tp or y ≥ $tq", "y < $tp or y > $tq", "y ≠ $tp", self::between($tp, $tq, false, 'y')]];
            }
            return self::mc('the range, a line and then a parabola' . ($s > 0 && $q > $p ? ', with a gap' : ''), self::pieces($pieces) . "\nWhat is the range of f?", $right, $wrong, ['pieces' => $pieces, 'range' => true, 'near' => [0]]);
        }
        if ($kind === 13) {
            // The range: a line, then a constant.
            [$a, $v] = [self::r(-5, 5), self::r(-8, 8)];
            $top = $c + $a;
            [$tt, $tv] = [self::m($top), self::m($v)];
            $pieces = [[self::poly([1, $a]), "x < $tc"], [$tv, "x ≥ $tc"]];
            if ($v > $top) {
                [$right, $wrong] = ["y < $tt or y = $tv", ["y < $tt", "y ≤ $tv", "y < $tv", 'all real numbers', "y = $tv", "y ≤ $tt or y = $tv"]];
            } elseif ($v === $top) {
                [$right, $wrong] = ["y ≤ $tt", ["y < $tt", 'all real numbers', "y = $tt", "y ≠ $tt", "y ≥ $tt"]];
            } else {
                [$right, $wrong] = ["y < $tt", ["y ≤ $tt", "y < $tv", "y ≤ $tv", 'all real numbers', "y = $tv", "y < $tt and y ≠ $tv", "y ≥ $tv"]];
            }
            return self::mc('the range, a line and then a constant', self::pieces($pieces) . "\nWhat is the range of f?", $right, $wrong, ['pieces' => $pieces, 'range' => true, 'near' => [$c]]);
        }
        // The greatest integer, with its rule stated.
        [$n1, $n2] = [-self::r(1, 7), self::r(0, 7)];
        [$d1, $d2] = [self::pick([0.5, 0.2, 0.25, 0.75, 0.9, 0.1]), self::pick([0.5, 0.7, 0.25, 0.3, 0.9, 0.0])];
        $minus = self::r(1, 2) === 1;
        return self::whole('the greatest integer', 'For this problem, [x] means the greatest integer that is less than or equal to x. What is [' . self::m($n1 + $d1) . ']' . ($minus ? ' − ' : ' + ') . '[' . self::m($n2 + $d2) . ']?',
            $minus ? $n1 - $n2 : $n1 + $n2, ['floor' => $minus ? '−' : '+']);
    }

    // ---- variation ---------------------------------------------------------------------------

    /** The kinds of variation: what is said, and twice the powers of x and of y (so 1 is a square root). */
    private const VARIATIONS = [
        'direct' => ['y varies directly as x', 2, 0],
        'inverse' => ['y varies inversely as x', -2, 0],
        'direct, a square' => ['y varies directly as the square of x', 4, 0],
        'direct, a square root' => ['y varies directly as the square root of x', 1, 0],
        'inverse, a square' => ['y varies inversely as the square of x', -4, 0],
        'joint' => ['z varies jointly as x and y', 2, 2],
        'direct and inverse' => ['z varies directly as x and inversely as y', 2, -2],
        'direct and inverse square' => ['z varies directly as x and inversely as the square of y', 2, -4],
    ];

    /** [$num, $den] to the power $twice/2, as a fraction [numerator, denominator]; null when a square root does not come out whole. */
    private static function power(int $num, int $den, int $twice): ?array {
        if ($twice === 1) {
            [$rn, $rd] = [(int)round(sqrt($num)), (int)round(sqrt($den))];
            return $rn * $rn === $num && $rd * $rd === $den ? [$rn, $rd] : null;
        }
        $p = intdiv(abs($twice), 2);
        [$n, $d] = [$num ** $p, $den ** $p];
        return $twice < 0 ? [$d, $n] : [$n, $d];
    }

    private static function gen_variation(): ?array {
        $kind = self::r(1, 16);
        if ($kind <= 10) {
            // Find k from one set of values, then use it.
            $type = self::pick(array_keys(self::VARIATIONS));
            [$words, $px, $py] = self::VARIATIONS[$type];
            $two = $py !== 0;
            $draw = static fn(): int => $px === 1 ? self::pick([1, 4, 9, 16, 25, 36]) : self::r(1, 9);
            [$x1, $x2, $y1, $y2] = [$draw(), $draw(), $two ? self::r(1, 6) : 1, $two ? self::r(1, 6) : 1];
            [$kn, $kd] = $px < 0 || $py < 0 ? [self::pick([12, 18, 24, 36, 48, 60, 72, 144]), 1] : self::pick([[2, 1], [3, 1], [4, 1], [5, 1], [6, 1], [1, 2], [3, 2], [2, 3], [1, 3]]);
            $value = static function (int $x, int $y) use ($kn, $kd, $px, $py): array {
                [$xn, $xd] = self::power($x, 1, $px);
                [$yn, $yd] = self::power($y, 1, $py);
                $g = self::gcd($kn * $xn * $yn, $kd * $xd * $yd);
                return [intdiv($kn * $xn * $yn, $g), intdiv($kd * $xd * $yd, $g)];
            };
            [$v1, $v1d] = $value($x1, $y1);
            [$v2, $v2d] = $value($x2, $y2);
            if ($v1d !== 1 || $v1 > 400 || $v2d > 12 || $v2 > 999 || ($x1 === $x2 && $y1 === $y2) || [$v1, $v1d] === [$v2, $v2d] && $two) {
                return null;
            }
            $out = $two ? 'z' : 'y';
            $first = "$out = $v1 when x = $x1" . ($two ? " and y = $y1" : '');
            if ($kind === 10) {
                return self::typed("the constant of variation, $type", "$words, and $first. What is the constant of variation k?", $kn / $kd, self::frac($kn, $kd), ['words' => $words, 'first' => [$x1, $y1, $v1], 'constant' => true], ['/'], 'a whole number or a fraction like 3/4');
            }
            return self::typed($type, "$words, and $first. What is $out when x = $x2" . ($two ? " and y = $y2" : '') . '?', $v2 / $v2d, self::frac($v2, $v2d), ['words' => $words, 'first' => [$x1, $y1, $v1], 'then' => [$x2, $y2]], ['/'],
                'a whole number or a fraction like 3/4');
        }
        if ($kind <= 12) {
            // What multiplying a variable does.
            $type = self::pick(array_keys(self::VARIATIONS));
            [$words, $px, $py] = self::VARIATIONS[$type];
            $said = ['2/1' => 'doubled', '3/1' => 'tripled', '4/1' => 'multiplied by 4', '9/1' => 'multiplied by 9', '1/2' => 'halved'];
            if ($py === 0) {
                [$sx, $sy] = [$px === 1 ? self::pick([[4, 1], [9, 1]]) : self::pick([[2, 1], [3, 1], [2, 1], [3, 1], [1, 2]]), [1, 1]];
                $if = 'If x is ' . $said["$sx[0]/$sx[1]"];
            } else {
                [$sx, $sy] = [self::pick([[1, 1], [2, 1], [3, 1]]), self::pick([[1, 1], [2, 1], [3, 1]])];
                if ($sx[0] === 1 && $sy[0] === 1) {
                    return null;
                }
                $if = $sx[0] === 1 ? 'If y is ' . $said["$sy[0]/1"] . ' and x stays the same' : ($sy[0] === 1 ? 'If x is ' . $said["$sx[0]/1"] . ' and y stays the same' : 'If x is ' . $said["$sx[0]/1"] . ' and y is ' . $said["$sy[0]/1"]);
            }
            [$xn, $xd] = self::power($sx[0], $sx[1], $px);
            [$yn, $yd] = self::power($sy[0], $sy[1], $py);
            $ratio = static function (int $num, int $den): array {
                $g = self::gcd($num, $den);
                [$num, $den] = [intdiv($num, $g), intdiv($den, $g)];
                return [$num === $den ? 'unchanged' : ($num === 1 ? "divided by $den" : 'multiplied by ' . self::frac($num, $den)), "$num/$den"];
            };
            [$right, $key] = $ratio($xn * $yn, $xd * $yd);
            [$mx, $my] = [max($sx), max($sy)];
            $big = $mx * $my;
            $out = $py === 0 ? 'y' : 'z';
            return self::choices("the effect of multiplying a variable, $type", "$words. $if, then $out is:", $right, $key, [
                $ratio($xd * $yd, $xn * $yn), $ratio($mx, 1), $ratio(1, $mx), $ratio($mx * $mx, 1), $ratio(1, $mx * $mx), $ratio(1, 1), $ratio($big, 1), $ratio(1, $big), $ratio($mx, $my * $my), $ratio($my * $my, $mx), $ratio(2 * $mx, 1), $ratio(1, 2 * $mx),
            ], ['words' => $words, 'scale' => ['x' => $sx, 'y' => $sy], 'if' => $if]);
        }
        $n = self::r(2, 9);
        if ($kind <= 14) {
            // From an equation to the kind of variation.
            $direct = ["y = {$n}x", "y/x = $n", "y = x/$n", "x = {$n}y"];
            $inverse = ["xy = $n", "y = $n/x", "x = $n/y"];
            $neither = ["y = {$n}x + 1", "y = x + $n", "y = {$n}x²", "y = $n − x", "y = $n/x²", "x + y = $n"];
            $isDirect = $kind === 13;
            $options = [self::pick($isDirect ? $direct : $inverse), ...array_slice(self::shuffled([...array_slice(self::shuffled($isDirect ? $inverse : $direct), 0, 2), ...array_slice(self::shuffled($neither), 0, 3)]), 0, 4)];
            return self::fixed('from an equation, ' . ($isDirect ? 'direct' : 'inverse'), 'Which equation says that y varies ' . ($isDirect ? 'directly' : 'inversely') . ' as x?', $options, 0, ['equations' => $isDirect ? 'direct' : 'inverse'], true);
        }
        // From a table of values.
        $xs = self::sorted(array_slice(self::shuffled([1, 2, 3, 4, 6, 12]), 0, 4));
        $shape = self::pick(['direct', 'inverse', 'direct square', 'inverse square', 'none', 'none']);
        $k = self::r(1, 4);
        $b = self::nz(-4, 6);
        $ys = array_map(static fn(int $x): int => ['direct' => ($k + 1) * $x, 'inverse' => intdiv(12 * $k, $x), 'direct square' => $k * $x * $x, 'inverse square' => intdiv(144 * $k, $x * $x), 'none' => ($k + 1) * $x + $b][$shape], $xs);
        $options = ['y varies directly as x', 'y varies inversely as x', 'y varies directly as the square of x', 'y varies inversely as the square of x', 'none of these'];
        return self::fixed("from a table, $shape", "A table of values:\nx: " . implode(', ', $xs) . "\ny: " . implode(', ', array_map(static fn(int $y): string => self::m($y), $ys)) . "\nWhich describes it?", $options,
            (int)array_search($shape, ['direct', 'inverse', 'direct square', 'inverse square', 'none'], true), ['table' => true]);
    }

    // ---- algebra with functions ----------------------------------------------------------------

    private static function gen_func_algebra(): ?array {
        $kind = self::r(1, 16);
        $two = static fn(string $f, string $g): string => "f(x) = $f and g(x) = $g.";
        [$a, $b] = self::distinct(2, -6, 7);
        [$ta, $tb] = [self::m($a), self::m($b)];
        $n = self::r(1, 6);
        [$tn, $tm] = [(string)$n, self::m(-$n)];
        if ($kind <= 2) {
            [$fb, $fc, $gm, $gn, $at] = [self::nz(-5, 5), self::r(-6, 6), self::nz(-3, 3), self::nz(-6, 6), self::r(-4, 4)];
            [$f, $g] = [self::poly([1, $fb, $fc]), self::line($gm, $gn)];
            [$fv, $gv] = [$at * $at + $fb * $at + $fc, $gm * $at + $gn];
            $op = self::pick(['−', '·', '/']);
            if ($gv === 0) {
                return null;
            }
            [$num, $den] = ['−' => [$fv - $gv, 1], '·' => [$fv * $gv, 1], '/' => [$fv, $gv]][$op];
            $name = ['−' => '(f − g)', '·' => '(f·g)', '/' => '(f/g)'][$op];
            return self::typed('a value, ' . ['−' => 'the difference', '·' => 'the product', '/' => 'the quotient'][$op], $two($f, $g) . " What is $name(" . self::m($at) . ')?', $num / $den, self::frac($num, $den),
                ['f' => $f, 'g' => $g, 'op' => $op, 'at' => $at], ['/'], $op === '/' ? 'a whole number or a fraction like −7/3' : '');
        }
        if ($kind === 3) {
            [$f, $g] = [[self::pick([1, 2, 3]), self::nz(-6, 6), self::r(-8, 8)], [self::pick([0, 0, 1, 2, -1]), self::nz(-6, 6), self::nz(-8, 8)]];
            $strip = static function (array $c): array {
                while (count($c) > 1 && $c[0] === 0) {
                    array_shift($c);
                }
                return $c;
            };
            $write = static fn(array $c): array => [self::poly($c), $strip($c)];
            [$right, $key] = $write(self::padd($f, $strip($g), -1));
            return self::choices('the difference, as a formula', $two(self::poly($f), self::poly($g)) . ' Which is (f − g)(x)?', $right, $key, [
                $write(self::padd($f, $strip($g))), $write([$f[0] - $g[0], $f[1] + $g[1], $f[2] + $g[2]]), $write([$f[0] - $g[0], $f[1] - $g[1], $f[2] + $g[2]]), $write(self::padd($strip($g), $f, -1)), $write([$f[0] - $g[0], $f[1] + $g[1], $f[2] - $g[2]]),
                $write([$f[0] + $g[0], $f[1] - $g[1], $f[2] - $g[2]]),
            ], ['f' => self::poly($f), 'g' => self::poly($g), 'op' => '−']);
        }
        if ($kind === 4) {
            [$p, $q, $c, $d] = [self::pick([1, 2, 3]), self::nz(-6, 6), self::pick([1, 1, 2, -1]), self::nz(-6, 6)];
            $write = static fn(array $k): array => [self::poly($k), $k];
            [$right, $key] = $write(self::pmul([$p, $q], [$c, $d]));
            return self::choices('the product, as a formula', $two(self::poly([$p, $q]), self::line($c, $d)) . ' Which is (f·g)(x)?', $right, $key, [
                $write([$p * $c, 0, $q * $d]), $write([$p * $c, $p * $d + $q]), $write([$p + $c, $q + $d]), $write([$p * $c, $p * $d + $q * $c, $q + $d]), $write([$p * $c, $p * $d - $q * $c, $q * $d]), $write([$p * $c, $q * $d]),
                $write([$p * $c, $p * $d + $q * $c, -$q * $d]),
            ], ['f' => self::poly([$p, $q]), 'g' => self::line($c, $d), 'op' => '·']);
        }
        if ($kind <= 6) {
            // A quotient that reduces: the formula AND where it holds.
            [$f, $g] = [self::poly(self::fromRoots([$a, $b])), self::poly([1, -$a])];
            $lin = static fn(int $root): string => self::poly([1, -$root]);
            return self::mc('the quotient, with its domain', $two($f, $g) . ' Which is (f/g)(x), with its domain?', self::on($lin($b), "x ≠ $ta"), [
                self::on($lin($b), 'all real numbers'), self::on($lin(-$b), "x ≠ $ta"), self::on($lin($b), "x ≠ $tb"), self::on($lin($b), 'x ≠ ' . self::m(-$a)), self::on($lin(-$b), 'all real numbers'), self::on($lin($a), "x ≠ $tb"), self::on($lin(-$b), "x ≠ $tb"),
            ], ['f' => $f, 'g' => $g, 'op' => '/', 'with formula' => true, 'special' => [$a, $b, -$a, -$b]]);
        }
        // The domains.
        $ask = static fn(string $f, string $g, string $name): string => $two($f, $g) . " What is the domain of $name(x)?";
        if ($kind <= 8) {
            [$lo, $hi] = [min($a, $b), max($a, $b)];
            [$f, $g] = [self::rt(self::poly([1, -$lo])), self::rt(self::line(-1, $hi))];
            [$tl, $th] = [self::m($lo), self::m($hi)];
            $op = self::pick(['+', '−', '·']);
            return self::mc('domain, two square roots', $ask($f, $g, ['+' => '(f + g)', '−' => '(f − g)', '·' => '(f·g)'][$op]), self::between($tl, $th, false),
                [self::between($tl, $th), "x ≥ $tl", "x ≤ $th", self::outside($tl, $th, false), 'all real numbers', "$tl ≤ x < $th", "$tl < x ≤ $th"], ['f' => $f, 'g' => $g, 'op' => $op, 'special' => [$lo, $hi]]);
        }
        if ($kind <= 10) {
            [$lo, $hi] = [min($a, $b), max($a, $b)];
            [$f, $g] = [self::rt(self::poly([1, -$lo])), self::rt(self::line(-1, $hi))];
            [$tl, $th] = [self::m($lo), self::m($hi)];
            $fOverG = $kind === 9;
            return self::mc('domain, a root over a root', $ask($f, $g, $fOverG ? '(f/g)' : '(g/f)'), $fOverG ? "$tl ≤ x < $th" : "$tl < x ≤ $th",
                ["$tl ≤ x < $th", "$tl < x ≤ $th", self::between($tl, $th, false), self::between($tl, $th), "x ≥ $tl", "x < $th", "x > $tl", "x ≤ $th"], ['f' => $f, 'g' => $g, 'op' => $fOverG ? '/' : 'g/f', 'special' => [$lo, $hi]]);
        }
        if ($kind === 11) {
            // A root over x² − n²: which of its zeros are in the root's domain?
            if (abs($a) === $n) {
                return null;
            }
            [$f, $g] = [self::rt(self::poly([1, -$a])), self::poly([1, 0, -$n * $n])];
            if ($a > $n) {
                [$right, $wrong] = ["x ≥ $ta", ["x ≠ $tm and x ≠ $tn", "x > $ta", "x ≥ $tn", "x > $tn", 'all real numbers', "x ≥ $tm and x ≠ $tn"]];
            } elseif ($a > -$n) {
                [$right, $wrong] = ["x ≥ $ta and x ≠ $tn", ["x ≥ $ta", "x ≠ $tm and x ≠ $tn", "x > $ta and x ≠ $tn", "x > $tn", "x ≥ $tn", 'all real numbers']];
            } else {
                [$right, $wrong] = ["x ≥ $ta and x ≠ $tm and x ≠ $tn", ["x ≥ $ta", "x ≥ $ta and x ≠ $tn", "x ≠ $tm and x ≠ $tn", "x > $tn", "x ≥ $ta and x ≠ $tm", "x > $ta and x ≠ $tm and x ≠ $tn"]];
            }
            return self::mc('domain, a root over a quadratic', $ask($f, $g, '(f/g)'), $right, $wrong, ['f' => $f, 'g' => $g, 'op' => '/', 'special' => [$a, $n, -$n]]);
        }
        if ($kind === 12) {
            // A polynomial over a root: the polynomial's zero does not matter.
            $falls = self::r(1, 2) === 1;
            [$f, $g] = [self::poly([1, -$b]), self::rt($falls ? self::line(-1, $a) : self::poly([1, -$a]))];
            if ($a === 0 || ($falls ? $b > $a : $b < $a)) {
                return null;                // the polynomial's zero is to be inside the root's domain, to tempt
            }
            [$gt, $geq, $lt] = $falls ? ['<', '≤', '>'] : ['>', '≥', '<'];
            return self::mc('domain, a polynomial over a root', $ask($f, $g, '(f/g)'), "x $gt $ta",
                ["x $geq $ta", "x $gt $ta and x ≠ $tb", "x ≠ $ta", "x $geq $ta and x ≠ $tb", 'all real numbers', "x ≠ $tb", "x $lt $ta"], ['f' => $f, 'g' => $g, 'op' => '/', 'special' => [$a, $b]]);
        }
        if ($kind === 13) {
            // A product that simplifies: the domain does not grow back.
            if (self::r(1, 2) === 1) {
                [$f, $g] = [self::over('1', self::poly([1, -$a])), self::pick([self::poly([1, -$a]), self::poly(self::fromRoots([$a, $b]))])];
                return self::mc('domain, a product that simplifies, a fraction', $ask($f, $g, '(f·g)'), "x ≠ $ta", ['all real numbers', 'x ≠ ' . self::m(-$a), "x > $ta", 'x ≠ 0', "x ≠ $tb", "x ≥ $ta", 'x ≠ 1'],
                    ['f' => $f, 'g' => $g, 'op' => '·', 'special' => [$a, -$a, $b, 0, 1]]);
            }
            $f = self::rt(self::poly([1, -$a]));
            return self::mc('domain, a product that simplifies, a root', $ask($f, $f, '(f·g)'), "x ≥ $ta", ['all real numbers', "x > $ta", 'x ≥ ' . self::m(-$a), "x ≠ $ta", 'x ≥ 0', "x ≤ $ta", 'x > 0'],
                ['f' => $f, 'g' => $f, 'op' => '·', 'special' => [$a, -$a, 0]]);
        }
        if ($kind === 14) {
            // A fraction and a root, added.
            [$f, $g] = [self::over((string)self::r(1, 5), self::poly([1, -$a])), self::rt(self::poly([1, -$b]))];
            [$right, $wrong] = $a > $b ? ["x ≥ $tb and x ≠ $ta", ["x ≥ $tb", "x ≠ $ta", "x > $tb and x ≠ $ta", "x > $ta", "x ≥ $ta", 'all real numbers']]
                : ["x ≥ $tb", ["x ≠ $ta", "x > $tb", "x ≥ $ta", "x > $ta", 'all real numbers', "x ≥ $ta and x ≠ $tb"]];
            return self::mc('domain, a fraction plus a root, ' . ($a > $b ? 'its zero inside' : 'its zero outside'), $ask($f, $g, self::pick(['(f + g)', '(f − g)'])), $right, $wrong, ['f' => $f, 'g' => $g, 'op' => '+', 'special' => [$a, $b]]);
        }
        if ($kind === 15) {
            // A quotient of polynomials in which a factor cancels.
            [$f, $g] = [self::poly([1, -$n]), self::poly([1, 0, -$n * $n])];
            return self::mc('domain, a quotient in which a factor cancels', $ask($f, $g, '(f/g)'), "x ≠ $tm and x ≠ $tn", ["x ≠ $tm", "x ≠ $tn", 'all real numbers', self::between($tm, $tn), 'x ≠ 0', 'x ≠ ' . $n * $n, self::outside($tm, $tn)],
                ['f' => $f, 'g' => $g, 'op' => '/', 'special' => [$n, -$n, 0, $n * $n]]);
        }
        // g over f, where f is a line: f's zero is what goes.
        [$f, $g] = [self::poly([1, -$a]), self::poly([1, -$b])];
        return self::mc('domain, which one is underneath', $ask($f, $g, '(g/f)'), "x ≠ $ta", ["x ≠ $tb", "x ≠ $ta and x ≠ $tb", 'all real numbers', 'x ≠ ' . self::m(-$a), "x > $ta", 'x ≠ 0', 'x ≠ ' . self::m(-$b)],
            ['f' => $f, 'g' => $g, 'op' => 'g/f', 'special' => [$a, $b, -$a, -$b, 0]]);
    }

    // ---- composition ------------------------------------------------------------------------------

    private static function gen_composition(): ?array {
        $kind = self::r(1, 19);
        $two = static fn(string $f, string $g): string => "f(x) = $f and g(x) = $g.";
        [$a, $b, $c] = [self::pick([2, 3, -1, -2, 1, 2]), self::nz(-6, 6), self::r(-6, 6)];
        $n = self::r(1, 6);
        [$tn, $tm] = [(string)$n, self::m(-$n)];
        $write = static fn(array $k): array => [self::poly($k), $k];
        if ($kind <= 3) {
            [$f, $g] = [self::line($a, $b), self::poly([1, 0, $c])];
            $at = self::r(-4, 4);
            $tat = self::m($at);
            [$fg, $gf] = [$a * ($at * $at + $c) + $b, ($a * $at + $b) ** 2 + $c];
            if ($kind === 3) {
                return $fg === $gf ? null : self::whole('with numbers, both orders', $two($f, $g) . " What is f(g($tat)) − g(f($tat))?", $fg - $gf, ['f' => $f, 'g' => $g, 'at' => $at, 'ask' => 'difference']);
            }
            $first = self::r(1, 2) === 1;
            return self::whole('with numbers, ' . ($first ? 'f of g' : 'g of f'), $two($f, $g) . ' What is ' . ($first ? "f(g($tat))" : "g(f($tat))") . '?', $first ? $fg : $gf, ['f' => $f, 'g' => $g, 'at' => $at, 'ask' => $first ? 'fg' : 'gf']);
        }
        if ($kind <= 5) {
            [$f, $g] = [self::line($a, $b), self::poly([1, 0, $c])];
            [$fg, $gf] = [[$a, 0, $a * $c + $b], [$a * $a, 2 * $a * $b, $b * $b + $c]];
            $first = $kind === 4;
            [$right, $key] = $write($first ? $fg : $gf);
            return self::choices('a formula, a line and a parabola, ' . ($first ? 'f of g' : 'g of f'), $two($f, $g) . ' Which is ' . ($first ? 'f(g(x))' : 'g(f(x))') . '?', $right, $key, [
                $write($first ? $gf : $fg), $write([$a * $a, 0, $b * $b + $c]), $write(self::pmul([$a, $b], [1, 0, $c])), $write([$a, 0, $b + $c]), $write([$a, 0, $a * $c]), $write([$a * $a, $a * $b, $b * $b + $c]), $write([$a * $a, 2 * $a * $b, $b * $b]),
                $write([$a, 2 * $a * $b, $b * $b + $c]),
            ], ['f' => $f, 'g' => $g, 'ask' => $first ? 'fg' : 'gf']);
        }
        if ($kind === 6) {
            // With a square root.
            [$p, $q] = [self::pick([1, 2, 3, 4]), self::nz(-6, 9)];
            [$f, $g] = ['√x', self::poly([$p, $q])];
            $fg = self::rt($g);
            $gf = self::plus(self::coef($p) . '√x', $q);
            $first = self::r(1, 2) === 1;
            $others = [self::plus(self::rt(self::coef($p) . 'x'), $q), self::coef($p) . self::rt(self::poly([1, $q])), "($g)√x", $g, self::rt(self::poly([$p, -$q])), self::plus(self::coef($p) . '√x', -$q)];
            return self::mc('a formula, with a square root, ' . ($first ? 'f of g' : 'g of f'), $two($f, $g) . ' Which is ' . ($first ? 'f(g(x))' : 'g(f(x))') . '?', $first ? $fg : $gf, [$first ? $gf : $fg, ...$others],
                ['f' => $f, 'g' => $g, 'ask' => $first ? 'fg' : 'gf', 'points' => [10.59, 12.73, 15.19, 21.47, 30.3]]);
        }
        if ($kind === 7) {
            // With 1/x.
            [$p, $q] = [self::pick([1, 1, 2, 3]), self::nz(-6, 6)];
            if ($p === $q) {
                return null;                // or (px + q)/x would be the same as p/x + q
            }
            [$f, $g] = ['1/x', self::poly([$p, $q])];
            $fg = self::over('1', $g);
            $gf = self::plus("$p/x", $q);
            $first = self::r(1, 2) === 1;
            $others = [self::over($g, 'x'), $g, self::over('1', self::poly([$p, -$q])), self::plus("$p/x", -$q), self::over((string)$p, self::poly([1, $q])), self::plus('x/' . ($p === 1 ? 2 : $p), $q), '1/x' . ($q < 0 ? ' − 1/' : ' + 1/') . (abs($q) === 1 ? 2 : abs($q))];
            return self::mc('a formula, with 1/x, ' . ($first ? 'f of g' : 'g of f'), $two($f, $g) . ' Which is ' . ($first ? 'f(g(x))' : 'g(f(x))') . '?', $first ? $fg : $gf, [$first ? $gf : $fg, ...$others],
                ['f' => $f, 'g' => $g, 'ask' => $first ? 'fg' : 'gf', 'points' => [10.59, 12.73, 15.19, 21.47, 30.3]]);
        }
        if ($kind === 8) {
            // A function of itself.
            if (self::r(1, 2) === 1) {
                $f = self::line($a, $b);
                [$right, $key] = $write([$a * $a, $a * $b + $b]);
                return self::choices('a function of itself, a line', "f(x) = $f. Which is (f ∘ f)(x), that is, f(f(x))?", $right, $key, [
                    $write([$a * $a, 2 * $a * $b, $b * $b]), $write([2 * $a, 2 * $b]), $write([$a * $a, $b]), $write([$a * $a, 2 * $b]), $write([$a * $a, $a * $b]), $write([$a, 2 * $b]), $write([$a * $a, 0, $b * $b]),
                ], ['f' => $f, 'g' => $f, 'ask' => 'fg']);
            }
            $c = self::nz(-5, 5);
            $f = self::poly([1, 0, $c]);
            [$right, $key] = $write([1, 0, 2 * $c, 0, $c * $c + $c]);
            return self::choices('a function of itself, a parabola', "f(x) = $f. Which is (f ∘ f)(x), that is, f(f(x))?", $right, $key, [
                $write([1, 0, 0, 0, $c * $c + $c]), $write([1, 0, 2 * $c, 0, $c * $c]), $write([1, 0, 0, 0, 2 * $c]), $write([2, 0, 2 * $c]), $write([1, 0, $c, 0, $c]), $write([1, 0, 2 * $c, 0, 2 * $c]), $write([1, 0, 0, 0, $c * $c]),
            ], ['f' => $f, 'g' => $f, 'ask' => 'fg']);
        }
        if ($kind === 9) {
            [$p, $q, $x] = [self::pick([2, 3, -1, -2]), self::nz(-6, 6), self::r(-6, 6)];
            [$f, $g] = [self::line($a, $b), self::line($p, $q)];
            $v = $a * ($p * $x + $q) + $b;
            return self::whole('solve, one answer', $two($f, $g) . ' Solve f(g(x)) = ' . self::m($v) . ' for x.', $x, ['f' => $f, 'g' => $g, 'value' => $v]);
        }
        if ($kind === 10) {
            $shift = self::r(-5, 5);
            [$f, $g] = [self::line($a, $b), self::poly([1, 0, -$shift])];
            $v = $a * ($n * $n - $shift) + $b;
            $inner = $n * $n - $shift;
            return self::choices('solve, two answers', $two($f, $g) . ' Solve f(g(x)) = ' . self::m($v) . '.', self::sol([-$n, $n]), [-$n, $n],
                self::wrongSets([[$n], [-$n], [$n * $n], [-$n * $n, $n * $n], [], [-$n - 1, $n + 1], [-$inner, $inner], [$inner], [0, $n]]), ['f' => $f, 'g' => $g, 'value' => $v]);
        }
        $ask = static fn(string $f, string $g, string $what = 'f(g(x))'): string => $two($f, $g) . " What is the domain of $what?";
        if ($kind === 11) {
            // The root is outside: what is inside must not be negative.
            $between = self::r(1, 2) === 1;
            $g = $between ? $n * $n . ' − x²' : self::poly([1, 0, -$n * $n]);
            return self::mc('domain, a root outside, ' . ($between ? 'between' : 'outside'), $ask('√x', $g), $between ? self::between($tm, $tn, false) : self::outside($tm, $tn, false),
                [self::between($tm, $tn, false), self::outside($tm, $tn, false), self::between($tm, $tn), self::outside($tm, $tn), "x ≥ $tn", 'x ≥ 0', 'all real numbers', 'x ≥ ' . $n * $n], ['f' => '√x', 'g' => $g, 'special' => [$n, -$n, 0, $n * $n]]);
        }
        if ($kind === 12) {
            // The root is inside: g(f(x)) = x − n², but only where √x exists.
            $g = self::poly([1, 0, -$n * $n]);
            return self::mc('domain, a root inside a polynomial', $ask('√x', $g, 'g(f(x))'), 'x ≥ 0', ['all real numbers', 'x ≥ ' . $n * $n, self::outside($tm, $tn, false), "x ≥ $tn", 'x > 0', self::between($tm, $tn, false), 'x ≥ ' . self::m(-$n * $n)],
                ['f' => $g, 'g' => '√x', 'special' => [0, $n, -$n, $n * $n, -$n * $n]]);
        }
        if ($kind <= 14) {
            // The formula AND where it holds.
            $s = self::nz(-6, 6);
            [$f, $g] = [self::poly([1, 0, $c]), self::rt(self::poly([1, -$s]))];
            $ts = self::m($s);
            $right = self::poly([1, $c - $s]);
            $other = self::poly([1, $c + $s]);
            return self::mc('a formula with its domain, a root inside', $two($f, $g) . ' Which is f(g(x)), with its domain?', self::on($right, "x ≥ $ts"), [
                self::on($right, 'all real numbers'), self::on($right, 'x ≥ 0'), self::on($right, 'x ≥ ' . self::m($s - $c)), self::on($other, "x ≥ $ts"), self::on($other, 'x ≥ ' . self::m(-$s)), ...($c === $s ? [] : [self::on(self::rt(self::poly([1, 0, $c - $s])), "x ≥ $ts")]),
                self::on($other, 'all real numbers'),
            ], ['f' => $f, 'g' => $g, 'with formula' => true, 'special' => [$s, -$s, 0, $s - $c]]);
        }
        if ($kind <= 16) {
            // A fraction outside.
            $which = self::pick(['square', 'root', 'reciprocal inside', 'reciprocals']);
            if ($which === 'square') {
                [$f, $g] = [self::over('1', self::poly([1, -$n * $n])), 'x²'];
                [$right, $wrong, $special] = ["x ≠ $tm and x ≠ $tn", ['x ≠ ' . $n * $n, "x ≠ $tn", "x ≠ $tm", 'all real numbers', 'x ≠ 0', "x ≥ 0 and x ≠ $tn", self::outside($tm, $tn)], [$n, -$n, $n * $n, 0]];
            } elseif ($which === 'root') {
                [$f, $g] = [self::over('1', self::poly([1, -$n])), '√x'];
                $sq = (string)($n * $n);
                [$right, $wrong, $special] = ["x ≥ 0 and x ≠ $sq", ["x ≠ $sq", "x ≠ $tn", 'x ≥ 0', "x > $sq", "x ≥ $tn", 'x > 0', $n === 1 ? 'all real numbers' : "x ≥ 0 and x ≠ $tn"], [$n, $n * $n, 0]];
            } elseif ($which === 'reciprocal inside') {
                [$f, $g] = ['1/x', self::over('1', self::poly([1, -$b]))];
                $tb = self::m($b);
                [$right, $wrong, $special] = ["x ≠ $tb", ['all real numbers', 'x ≠ 0', "x ≠ 0 and x ≠ $tb", 'x ≠ ' . self::m(-$b), "x > $tb", 'x ≠ ' . self::frac(1, $b)], [$b, -$b, 0, 1 / $b]];
            } else {
                $d = self::pick([2, 3, 4, 5, -2, -3, -4]);
                [$f, $g] = [self::over('1', self::poly([1, -$d])), '1/x'];
                [$td, $ti] = [self::m($d), self::frac(1, $d)];
                [$right, $wrong, $special] = ["x ≠ 0 and x ≠ $ti", ['x ≠ 0', "x ≠ $ti", "x ≠ $td", "x ≠ 0 and x ≠ $td", 'all real numbers', 'x ≠ ' . self::frac(-1, $d), "x ≠ $td and x ≠ $ti"], [$d, 0, 1 / $d, -1 / $d]];
            }
            return self::mc("domain, a fraction outside, $which", $ask($f, $g), $right, $wrong, ['f' => $f, 'g' => $g, 'special' => $special]);
        }
        if ($kind === 17) {
            // Taking a function apart.
            [$p, $q] = [self::pick([2, 3, 4, 5]), self::nz(-7, 7)];
            $pair = static fn(string $f, string $g): string => "f(x) = $f, g(x) = $g";
            $form = self::pick(['root', 'cube', 'reciprocal']);
            [$in, $px, $shift] = [self::poly([$p, $q]), "{$p}x", self::poly([1, $q])];
            if ($form === 'root') {
                $h = self::rt($in);
                [$right, $wrong] = [$pair('√x', $in), [$pair($in, '√x'), $pair(self::plus('√x', $q), $px), $pair("{$p}√x", $shift), $pair(self::rt($px), $shift), $pair('√x', $px)]];
            } elseif ($form === 'cube') {
                $h = "($in)³";
                [$right, $wrong] = [$pair('x³', $in), [$pair($in, 'x³'), $pair(self::plus('x³', $q), $px), $pair("{$p}x³", $shift), $pair("($px)³", $shift), $pair('x³', $px)]];
            } else {
                $in = self::poly([1, 0, $q]);
                $h = self::over('1', $in);
                [$right, $wrong] = [$pair('1/x', $in), [$pair($in, '1/x'), $pair('1/x²', $shift), $pair(self::plus('1/x', $q), 'x²'), $pair('1/x', 'x²'), $pair(self::over('1', $shift), 'x')]];
            }
            return self::mc("taking a function apart, $form", "h(x) = $h. For which pair is h(x) = f(g(x))?", $right, $wrong, ['h' => $h, 'points' => [10.59, 12.73, 15.19, 21.47, 30.3]]);
        }
        // From tables: two functions given as ordered pairs.
        [$fv, $gv] = [self::shuffled([1, 2, 3, 4]), self::shuffled([1, 2, 3, 4])];
        $at = self::r(1, 4);
        [$fg, $gf] = [$fv[$gv[$at - 1] - 1], $gv[$fv[$at - 1] - 1]];
        if ($fg === $gf) {
            return null;
        }
        $first = self::r(1, 2) === 1;
        $list = static fn(array $v): string => self::pairsText(array_map(null, [1, 2, 3, 4], $v));
        return self::whole('from ordered pairs, ' . ($first ? 'f of g' : 'g of f'), 'f = ' . $list($fv) . ' and g = ' . $list($gv) . '. What is ' . ($first ? "f(g($at))" : "g(f($at))") . '?', $first ? $fg : $gf, ['tables' => $first ? 'fg' : 'gf', 'at' => $at]);
    }

    // ---- inverses ------------------------------------------------------------------------------------

    private static function gen_inverses(): ?array {
        $kind = self::r(1, 20);
        if ($kind >= 19) {
            return self::bank('ha2_inverses');
        }
        [$a, $b] = [self::pick([2, 3, 4, 5, -2, -3, -4]), self::nz(-9, 9)];
        $c = self::nz(-8, 8);
        $tc = self::m($c);
        if ($kind <= 2) {
            $f = self::line($a, $b);
            $A = (string)abs($a);
            $t = static fn(int $sx, int $sb): string => self::over(self::line($sx, $sb * $b), $A);
            return self::mc('the inverse of a line' . ($a < 0 ? ' that falls' : ''), "f(x) = $f. Which is f⁻¹(x)?", $a > 0 ? $t(1, -1) : $t(-1, 1),
                [$t(1, -1), $t(1, 1), $t(-1, 1), $t(-1, -1), self::plus("x/$A", -$b), self::over('1', $f), self::line($a, -$b), self::plus("x/$A", $b)], ['f' => $f, 'inverse' => true]);
        }
        if ($kind <= 4) {
            // (ax + b)/(x + d): the inverse is (b − dx)/(x − a).
            [$a, $b, $d] = [self::nz(-3, 4), self::nz(-5, 5), self::nz(-5, 5)];
            if ($a * $d === $b) {
                return null;
            }
            $f = self::over(self::line($a, $b), self::poly([1, $d]));
            return self::mc('the inverse of a fraction', "f(x) = $f. Which is f⁻¹(x)?", self::over(self::line(-$d, $b), self::poly([1, -$a])), [
                self::over(self::poly([1, $d]), self::line($a, $b)), self::over(self::line($d, $b), self::poly([1, -$a])), self::over(self::line(-$d, $b), self::poly([1, $a])), self::over(self::line($d, -$b), self::poly([1, -$a])),
                self::over(self::line($d, $b), self::poly([1, $a])), self::over(self::line($a, -$b), self::poly([1, -$d])), self::over(self::line(-$d, -$b), self::poly([1, -$a])),
            ], ['f' => $f, 'inverse' => true]);
        }
        if ($kind === 5) {
            $lin = static fn(int $k): string => self::poly([1, $k]);
            if (self::r(1, 2) === 1) {
                $f = self::plus('x³', $c);
                return self::mc('the inverse of a cube plus a number', "f(x) = $f. Which is f⁻¹(x)?", '∛(' . $lin(-$c) . ')',
                    [self::plus('∛x', -$c), '∛(' . $lin($c) . ')', '(' . $lin(-$c) . ')³', self::over('1', $f), self::plus('x³', -$c), self::plus('∛x', $c)], ['f' => $f, 'inverse' => true]);
            }
            $f = '(' . $lin(-$c) . ')³';
            return self::mc('the inverse of a cube of a sum', "f(x) = $f. Which is f⁻¹(x)?", self::plus('∛x', $c),
                ['∛(' . $lin($c) . ')', self::plus('∛x', -$c), '∛(' . $lin(-$c) . ')', self::plus('x³', $c), '(' . $lin($c) . ')³', self::plus('x³', -$c)], ['f' => $f, 'inverse' => true]);
        }
        if ($kind <= 7) {
            // √(x − s) + t: the inverse is (x − t)² + s, but only for x ≥ t.
            [$s, $t] = [self::nz(-6, 6), self::nz(-6, 6)];
            if ($s === $t) {
                return null;
            }
            $f = self::plus(self::rt(self::poly([1, -$s])), $t);
            $right = self::plus(self::sq($t), $s);
            [$ts, $tt] = [self::m($s), self::m($t)];
            return self::mc('the inverse of a square root, with its domain', "f(x) = $f. Which is f⁻¹(x), with its domain?", self::on($right, "x ≥ $tt"), [
                self::on($right, 'all real numbers'), self::on($right, "x ≥ $ts"), self::on(self::plus(self::sq(-$t), -$s), "x ≥ $tt"), self::on(self::plus(self::sq($s), $t), "x ≥ $ts"), self::on($right, 'x ≥ 0'), self::on(self::plus(self::sq($t), -$s), "x ≥ $tt"),
                self::on(self::plus(self::sq($s), $t), 'all real numbers'),
            ], ['f' => $f, 'inverse with domain' => true, 'special' => [$s, $t, 0]]);
        }
        if ($kind <= 9) {
            // Half of a parabola.
            $rightHalf = self::r(1, 2) === 1;
            if ($kind === 8) {
                $f = self::plus('x²', $c);
                $where = $rightHalf ? 'x ≥ 0' : 'x ≤ 0';
                $root = self::rt(self::poly([1, -$c]));
                $other = self::rt(self::poly([1, $c]));
                [$right, $wrong] = [($rightHalf ? '' : '−') . $root, [($rightHalf ? '−' : '') . $root, self::plus('√x', -$c), self::plus('−√x', -$c), $other, "−$other", '(' . self::poly([1, -$c]) . ')²', self::plus('√x', $c)]];
            } else {
                $f = self::sq($c);
                $where = ($rightHalf ? 'x ≥ ' : 'x ≤ ') . $tc;
                $down = $c > 0 ? "$c − √x" : self::plus('−√x', $c);
                [$right, $wrong] = [$rightHalf ? self::plus('√x', $c) : $down, [$rightHalf ? $down : self::plus('√x', $c), self::rt(self::poly([1, $c])), self::rt(self::poly([1, -$c])), self::plus('√x', -$c), self::plus('−√x', -$c), '−' . self::rt(self::poly([1, $c]))]];
            }
            return self::mc('the inverse of half a parabola, ' . ($rightHalf ? 'the right half' : 'the left half'), "f(x) = $f, with the domain $where. Which is f⁻¹(x)?", $right, $wrong, ['f' => $f, 'domain' => $where, 'inverse of half' => true]);
        }
        if ($kind === 10) {
            [$p, $q, $x] = [self::r(0, 4), self::r(-9, 9), self::r(-3, 3)];
            $f = self::poly([1, 0, $p, $q]);
            $v = $x ** 3 + $p * $x + $q;
            return self::whole('a value of the inverse, without its formula', "f(x) = $f is one-to-one. What is f⁻¹(" . self::m($v) . ')?', $x, ['f' => $f, 'inverse at' => $v]);
        }
        if ($kind === 11) {
            $f = self::line($a, $b);
            $v = self::r(-9, 9);
            return self::typed('a value of the inverse, a line', "f(x) = $f. What is f⁻¹(" . self::m($v) . ')?', ($v - $b) / $a, self::frac($v - $b, $a), ['f' => $f, 'inverse at' => $v], ['/'], 'a whole number or a fraction like −7/3');
        }
        if ($kind <= 13) {
            // A table: read it backwards.
            [$p, $q, $r, $s, $t] = self::distinct(5, -3, 9);
            $facts = self::shuffled(array_map(static fn(array $pair): string => 'f(' . self::m($pair[0]) . ') = ' . self::m($pair[1]), [[$p, $q], [$q, $r], [$r, $s], [$s, $t]]));
            $said = implode(', ', array_slice($facts, 0, 3)) . ' and ' . $facts[3];
            $twice = $kind === 13;
            return self::whole($twice ? 'the inverse twice, from a table' : 'the inverse, from a table', "A one-to-one function has $said. What is " . ($twice ? 'f⁻¹(f⁻¹(' . self::m($s) . '))' : 'f⁻¹(' . self::m($r) . ')') . '?', $q,
                ['table' => $twice ? 2 : 1, 'of' => $twice ? $s : $r]);
        }
        if ($kind === 14) {
            // A function and its inverse undo each other.
            [$p, $q, $x] = [self::r(1, 4), self::r(-9, 9), self::nz(-3, 3)];
            $f = self::poly([1, 0, $p, 0, 0, $q]);
            $outside = self::r(1, 2) === 1;
            $tx = self::m($x);
            return self::whole('a function and its inverse undo each other', "f(x) = $f is one-to-one. What is " . ($outside ? "f(f⁻¹($tx))" : "f⁻¹(f($tx))") . '?', $x, ['f' => $f, 'round trip' => $outside ? 'f of inverse' : 'inverse of f', 'at' => $x]);
        }
        if ($kind === 15) {
            [$p, $q] = self::distinct(2, -8, 9);
            if ($p === 0 || $q === 0 || abs($p) === abs($q)) {
                return null;
            }
            return self::mc('a point on the inverse', 'The point ' . self::point($p, $q) . ' is on the graph of a one-to-one function f. Which point must be on the graph of f⁻¹?', self::point($q, $p),
                [self::point(-$p, -$q), self::point(-$q, -$p), self::point($p, -$q), self::point(-$p, $q), self::point($p, self::frac(1, $q)), self::point(self::frac(1, $p), self::frac(1, $q)), self::point($q, -$p)], ['point' => [$p, $q]]);
        }
        if ($kind <= 17) {
            // Which has an inverse that is a function?
            $n = self::r(1, 8);
            $one = ['f(x) = x² for x ≥ 0', "f(x) = x³ − $n", "f(x) = 2x − $n", 'f(x) = ' . self::rt("x + $n"), "f(x) = $n/x", 'f(x) = |x| for x ≤ 0', "f(x) = (x − $n)² for x ≥ $n", "f(x) = x² + $n for x ≤ 0"];
            $many = ['f(x) = x²', "f(x) = |x| + $n", "f(x) = x² − $n", "f(x) = $n − x²", 'f(x) = x⁴', "f(x) = (x − $n)²", "f(x) = |x − $n|", "f(x) = $n", "f(x) = x² for x ≥ −$n", "f(x) = (x − $n)² for x ≥ 0"];
            $is = $kind === 16;
            $options = $is ? [self::pick($one), ...array_slice(self::shuffled($many), 0, 4)] : [self::pick($many), ...array_slice(self::shuffled($one), 0, 4)];
            return self::fixed($is ? 'which has an inverse function' : 'which has no inverse function',
                $is ? 'Which of these functions has an inverse that is also a function?' : 'Which of these functions does NOT have an inverse that is a function?', $options, 0, ['functions' => $is ? 'one-to-one' : 'many'], true);
        }
        // The intercepts change places.
        [$p, $q] = self::distinct(2, -9, 9);
        if ($p === 0 || $q === 0) {
            return null;
        }
        $askX = self::r(1, 2) === 1;
        return self::whole('the intercepts change places', 'The graph of a one-to-one function f crosses the x-axis at ' . self::point($p, 0) . ' and the y-axis at ' . self::point(0, $q) . '. The graph of f⁻¹ crosses the '
            . ($askX ? 'x-axis at (a, 0)' : 'y-axis at (0, a)') . '. What is a?', $askX ? $q : $p, ['intercepts' => [$p, $q], 'ask' => $askX ? 'x' : 'y']);
    }
}
