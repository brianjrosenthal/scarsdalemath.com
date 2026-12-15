<?php
declare(strict_types=1);

/**
 * Unit 1 of "Hard Algebra II" (HardAlgebra2Puzzles): quadratic inequalities,
 * absolute value (its two definitions, equations, inequalities, compound
 * ones), rational expressions (reducing, multiplying, adding), complex
 * fractions, and equations with fractions in them.
 *
 * 'given' holds, for the tests: 'ineq' (a list of [left, sign, right], all of
 * which must hold) or 'equation' ([left, right]), written as on the page;
 * 'expr' (what a simplified answer must be equal to); 'special' (numbers
 * where the answer changes, to be tried exactly).
 */
final class HardAlgebra2Algebraic {
    use HardAlgebra2Core;

    public const UNIT = 'algebraic';

    public const SKILLS = [
        'ha2_quad_ineq' => ['title' => 'Quadratic inequalities',
            'trick' => 'Get 0 on one side and factor. The roots cut the number line into pieces; the sign of the quadratic changes at each root. A parabola that opens up is negative BETWEEN its roots and positive OUTSIDE them. A perfect square is never negative, and a quadratic with no real roots never changes sign.'],
        'ha2_abs_equations' => ['title' => 'Absolute value: what it means, and equations',
            'trick' => '|a − b| is the distance between a and b on the number line. |u| = u when u ≥ 0 and −u when u < 0. |u| = c (c > 0) means u = c or u = −c; it has no solution when c < 0. When the other side has x in it, solve both cases and CHECK each answer: some are extraneous.'],
        'ha2_abs_ineq' => ['title' => 'Absolute value inequalities',
            'trick' => 'Isolate the absolute value first (dividing by a negative number reverses the sign). |u| < c is an AND: −c < u < c. |u| > c is an OR: u < −c or u > c. If c is negative, |u| < c is never true and |u| > c always is.'],
        'ha2_abs_compound' => ['title' => 'Harder absolute value inequalities',
            'trick' => 'a < |x − c| < b: the distance from c is between a and b, which is two intervals, one on each side of c. |x − a| + |x − b| is the sum of the distances to a and to b: it is b − a everywhere between them and grows outside. With x on both sides, find where the two sides are equal and test a point in each piece.'],
        'ha2_rat_simplify' => ['title' => 'Simplifying, multiplying and dividing rational expressions',
            'trick' => 'Factor everything first; cancel FACTORS, never terms. a − x is −(x − a), so (a − x)/(x − a) = −1. To divide, multiply by the reciprocal. x³ − a³ = (x − a)(x² + ax + a²) and x³ + a³ = (x + a)(x² − ax + a²). The values that make the ORIGINAL denominator 0 stay excluded.'],
        'ha2_rat_add' => ['title' => 'Adding and subtracting rational expressions',
            'trick' => 'Factor the denominators and build the least common denominator: each factor, to the highest power it has anywhere. When you subtract, the minus sign goes to EVERY term of the numerator that follows. Then see whether the answer reduces. A denominator a − x becomes x − a if you change the sign of the fraction.'],
        'ha2_complex_fractions' => ['title' => 'Complex fractions',
            'trick' => 'Multiply the top and the bottom of the big fraction by the least common denominator of all the little fractions inside it: every little fraction disappears in one step. Then factor and reduce.'],
        'ha2_rat_equations' => ['title' => 'Equations with fractions',
            'trick' => 'Multiply both sides by the least common denominator to clear the fractions, solve, and then CHECK: a "solution" that makes a denominator 0 is extraneous and is thrown out. Work problems: add the rates, 1/a + 1/b = 1/t.'],
    ];

    public const LESSONS = [
        'ha2_quad_ineq' => [
            ['Solve x² − 2x < 15', ['Get 0 on one side: x² − 2x − 15 < 0.', 'Factor: (x − 5)(x + 3) < 0. The roots are −3 and 5.', 'The parabola opens up, so it is below 0 between its roots.'], '−3 < x < 5'],
            ['Solve −x² + 4x − 3 ≤ 0', ['Multiply by −1 and REVERSE the sign: x² − 4x + 3 ≥ 0.', 'Factor: (x − 1)(x − 3) ≥ 0.', 'Opens up: 0 or more outside the roots, and the roots themselves count because of ≥.'], 'x ≤ 1 or x ≥ 3'],
            ['Solve x² − 6x + 9 > 0', ['This is (x − 3)², which is never negative and is 0 only at x = 3.', 'So it is greater than 0 everywhere except at 3.'], 'x ≠ 3'],
            ['Solve x² + 2x + 5 < 0', ['The discriminant is 4 − 20 < 0: no real roots, so the sign never changes.', 'At x = 0 it is 5, which is positive. So it is always positive.'], 'no solution'],
        ],
        'ha2_abs_equations' => [
            ['Solve 2|x − 3| + 5 = 13', ['Isolate: |x − 3| = 4.', 'x − 3 = 4 or x − 3 = −4.'], 'x = −1 or x = 7'],
            ['Solve |2x + 1| = x − 3', ['Case 1: 2x + 1 = x − 3 gives x = −4. Case 2: −(2x + 1) = x − 3 gives x = 2/3.', 'Check: the right side x − 3 must not be negative, since it equals an absolute value. At x = −4 it is −7; at x = 2/3 it is −7/3.', 'Both are extraneous.'], 'no solution'],
            ['Solve |x − 2| = |x − 8|', ['x is the same distance from 2 as from 8.', 'That is the point halfway between them.'], 'x = 5'],
            ['Simplify |x − 7| when x < 7', ['x − 7 is negative there, so its absolute value is its opposite.', '−(x − 7).'], '7 − x'],
        ],
        'ha2_abs_ineq' => [
            ['Solve |2x − 3| < 7', ['AND: −7 < 2x − 3 < 7.', 'Add 3: −4 < 2x < 10. Divide by 2.'], '−2 < x < 5'],
            ['Solve −2|x − 1| + 3 > −5', ['Subtract 3: −2|x − 1| > −8.', 'Divide by −2 and REVERSE: |x − 1| < 4.', '−4 < x − 1 < 4.'], '−3 < x < 5'],
            ['Solve |x + 4| ≥ −2', ['An absolute value is never negative, so it is always at least −2.'], 'all real numbers'],
            ['Write "x is more than 3 units from 5" with an absolute value', ['The distance between x and 5 is |x − 5|.'], '|x − 5| > 3'],
        ],
        'ha2_abs_compound' => [
            ['Solve 2 < |x − 1| ≤ 5', ['The distance from 1 is more than 2 and at most 5.', 'To the right of 1: 3 < x ≤ 6. To the left: −4 ≤ x < −1.'], '−4 ≤ x < −1 or 3 < x ≤ 6'],
            ['Solve |x − 1| + |x − 5| ≤ 8', ['Between 1 and 5 the sum of the distances is exactly 4. Outside, each step away adds 2.', 'To reach 8 you need 4 more: 2 steps beyond each end.'], '−1 ≤ x ≤ 7'],
            ['Solve |2x − 1| < x + 4', ['Equal where 2x − 1 = x + 4 (x = 5) and where −(2x − 1) = x + 4 (x = −1).', 'Test x = 0: 1 < 4 is true, so the piece between them works. Test x = 6: 11 < 10 is false.'], '−1 < x < 5'],
        ],
        'ha2_rat_simplify' => [
            ['Simplify (x² − 5x + 6)/(x² − x − 2)', ['Factor: (x − 2)(x − 3) over (x − 2)(x + 1).', 'Cancel the factor x − 2.'], '(x − 3)/(x + 1), with x ≠ 2 and x ≠ −1 still excluded'],
            ['Simplify (x² − 9)/(3 − x)', ['(x − 3)(x + 3) over −(x − 3).', 'Cancel x − 3: what is left is (x + 3)/(−1).'], '−x − 3'],
            ['Simplify (x³ − 8)/(x − 2)', ['A difference of cubes: x³ − 8 = (x − 2)(x² + 2x + 4).'], 'x² + 2x + 4'],
            ['Divide (x² − 1)/(x² − 4) by (x + 1)/(x − 2)', ['Multiply by the reciprocal: (x − 1)(x + 1)/((x − 2)(x + 2)) · (x − 2)/(x + 1).', 'Cancel x + 1 and x − 2.'], '(x − 1)/(x + 2)'],
        ],
        'ha2_rat_add' => [
            ['3/(x − 2) − 2/(x + 1)', ['LCD: (x − 2)(x + 1).', 'Numerator: 3(x + 1) − 2(x − 2) = 3x + 3 − 2x + 4. The minus reaches both terms.'], '(x + 7)/((x − 2)(x + 1))'],
            ['4/(x² − 4) + 1/(x + 2)', ['x² − 4 = (x − 2)(x + 2), which is the LCD.', 'Numerator: 4 + (x − 2) = x + 2.', '(x + 2)/((x − 2)(x + 2)) reduces.'], '1/(x − 2)'],
            ['5/(x − 3) + 2/(3 − x)', ['3 − x = −(x − 3), so the second fraction is −2/(x − 3).'], '3/(x − 3)'],
        ],
        'ha2_complex_fractions' => [
            ['Simplify [1/x + 1/3] ÷ [1/x − 1/3]', ['The little denominators are x and 3: multiply top and bottom by 3x.', 'Top: 3 + x. Bottom: 3 − x.'], '(x + 3)/(3 − x)'],
            ['Simplify [1 − 4/x²] ÷ [1 − 2/x]', ['Multiply top and bottom by x²: (x² − 4)/(x² − 2x).', 'Factor: (x − 2)(x + 2)/(x(x − 2)).'], '(x + 2)/x'],
            ['Simplify [1/(x + 2) − 1/x] ÷ 2', ['Top: (x − (x + 2))/(x(x + 2)) = −2/(x(x + 2)).', 'Divide by 2.'], '−1/(x(x + 2))'],
        ],
        'ha2_rat_equations' => [
            ['Solve x/(x − 2) + 3 = 2/(x − 2)', ['Multiply by x − 2: x + 3(x − 2) = 2, so 4x = 8 and x = 2.', 'Check: x = 2 makes the denominators 0.'], 'no solution (2 is extraneous)'],
            ['Solve 3/x − 2/(x + 2) = 1', ['Multiply by x(x + 2): 3(x + 2) − 2x = x² + 2x.', 'x² + x − 6 = 0, so (x + 3)(x − 2) = 0.', 'Check: neither −3 nor 2 makes a denominator 0.'], 'x = −3 or x = 2'],
            ['Solve x/(x − 3) + 1/(x − 1) = 6/((x − 3)(x − 1))', ['Multiply by (x − 3)(x − 1): x(x − 1) + (x − 3) = 6.', 'x² − 9 = 0, so x = 3 or x = −3.', 'Check: x = 3 makes a denominator 0, so it is thrown out.'], 'x = −3'],
            ['One pipe fills a tank in 3 hours, another in 6. Together?', ['Rates add: 1/3 + 1/6 = 1/2 of the tank each hour.'], '2 hours'],
        ],
    ];

    // ---- helpers of this unit ---------------------------------------------------------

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

    /** $a|x…| written: "|2x − 3|", or with the number first when $a is negative: "|3 − 2x|". */
    private static function absLinear(int $a, int $b): string {
        if ($a < 0 && $b <= 0) {
            [$a, $b] = [-$a, -$b];          // |−u| is |u|
        }
        return '|' . ($a < 0 && $b > 0 ? $b . ' − ' . (abs($a) === 1 ? '' : abs($a)) . 'x' : self::poly([$a, $b])) . '|';
    }

    /** $count different whole numbers from $min to $max. @return int[] */
    private static function distinct(int $count, int $min, int $max): array {
        $all = self::shuffled(range($min, $max));
        return array_slice($all, 0, $count);
    }

    /** The four ways of writing "between or outside a and b, with or without the ends", and a few more, as wrong answers. */
    private static function intervalAnswers(string $a, string $b): array {
        return [self::between($a, $b), self::between($a, $b, false), self::outside($a, $b), self::outside($a, $b, false), "x < $a", "x > $b", 'all real numbers', 'no solution'];
    }

    // ---- quadratic inequalities -------------------------------------------------------

    private static function gen_quad_ineq(): ?array {
        $sign = self::pick(['<', '≤', '>', '≥']);
        $strict = $sign === '<' || $sign === '>';
        $lead = self::pick([1, 1, 1, -1]);
        $below = ($lead > 0) === ($sign === '<' || $sign === '≤');       // asking where the parabola that opens UP is below 0
        $kind = self::r(1, 10);
        if ($kind <= 6) {
            $a = self::r(-8, 7);
            $b = self::r($a + 1, 9);
            $c = self::fromRoots([$a, $b], $lead);
            $form = self::pick(['standard', 'standard', 'rearranged', 'factored']);
            [$left, $right] = [self::poly($c), '0'];
            if ($form === 'rearranged' && ($c[1] !== 0 || $c[2] !== 0)) {
                [$left, $right] = [self::poly([$c[0], 0, 0]), self::poly([-$c[1], -$c[2]])];
            } elseif ($form === 'factored') {
                $left = self::factored([$a, $b], $lead);
            }
            [$ta, $tb] = [self::m($a), self::m($b)];
            $answer = $below ? self::between($ta, $tb, $strict) : self::outside($ta, $tb, $strict);
            return self::mc("two roots, $form" . ($lead < 0 ? ', opens down' : ''), "Solve: $left $sign $right", $answer,
                [...self::intervalAnswers($ta, $tb), self::between(self::m(-$b), self::m(-$a), $strict), self::outside(self::m(-$b), self::m(-$a), $strict)],
                ['ineq' => [[$left, $sign, $right]], 'special' => [$a, $b]]);
        }
        if ($kind <= 8) {
            // A perfect square: never negative, 0 at one point.
            $a = self::nz(-7, 7);
            $left = self::pick([self::poly(self::fromRoots([$a, $a], $lead)), self::factored([$a, $a], $lead)]);
            $ta = self::m($a);
            $answer = $below ? ($strict ? 'no solution' : "x = $ta") : ($strict ? "x ≠ $ta" : 'all real numbers');
            return self::mc('perfect square, ' . ($below ? 'below' : 'above') . ($strict ? '' : ' or equal'), "Solve: $left $sign 0", $answer,
                ['no solution', "x = $ta", "x ≠ $ta", 'all real numbers', "x < $ta", "x > $ta", "x ≤ $ta", "x ≥ $ta"], ['ineq' => [[$left, $sign, '0']], 'special' => [$a]]);
        }
        // No real roots: (x − h)² + k with k > 0 never changes sign.
        [$h, $k] = [self::r(-4, 4), self::r(1, 9)];
        $left = self::poly(array_map(static fn(int $c): int => $lead * $c, [1, -2 * $h, $h * $h + $k]));
        $answer = $below ? 'no solution' : 'all real numbers';
        $th = self::m($h);
        return self::mc('no real roots, ' . ($below ? 'never' : 'always'), "Solve: $left $sign 0", $answer,
            ['no solution', 'all real numbers', "x ≠ $th", "x = $th", "x > $th", "x < $th", self::between(self::m($h - $k), self::m($h + $k)), self::outside(self::m($h - $k), self::m($h + $k))],
            ['ineq' => [[$left, $sign, '0']], 'special' => [$h]]);
    }

    // ---- absolute value: meaning and equations ------------------------------------------

    /** |ax + b| with whole solutions p < q of |ax + b| = c: [a, b, c, p, q]. */
    private static function absWithSolutions(): array {
        do {
            $a = self::pick([1, 1, 2, 3, -1, -2]);
            $p = self::r(-9, 7);
            $q = self::r($p + 1, 10);
        } while ($a * ($q - $p) % 2 !== 0 || $a * ($p + $q) % 2 !== 0);
        return [$a, intdiv(-$a * ($p + $q), 2), intdiv(abs($a) * ($q - $p), 2), $p, $q];
    }

    private static function gen_abs_equations(): ?array {
        $kind = self::r(1, 10);
        if ($kind <= 3) {
            [$a, $b, $c, $p, $q] = self::absWithSolutions();
            [$left, $right] = [self::absLinear($a, $b), $c];
            $how = 'two solutions';
            if (self::r(1, 2) === 1) {
                // to be isolated first: k|…| + d = kc + d
                [$k, $d] = [self::pick([2, 3, -2, 1]), self::nz(-9, 9)];
                [$left, $right] = [self::coef($k) . $left . ($d < 0 ? ' − ' : ' + ') . abs($d), $k * $c + $d];
                $how = 'two solutions, isolate first';
            }
            return self::choices($how, "Solve: $left = " . self::m($right), self::sol([$p, $q]), [$p, $q],
                self::wrongSets([[-$p, -$q], [$p], [$q], [], [$q, -$q], [$p + 1, $q + 1], [$p, -$p], [$p - 1, $q + 1]]), ['equation' => [$left, self::m($right)]]);
        }
        if ($kind === 4) {
            // Nothing, or exactly one: an absolute value equal to a negative number, or to 0.
            [$a, $b, , $p, $q] = self::absWithSolutions();
            $zero = self::r(1, 3) === 1 && ($p + $q) % 2 === 0;
            $d = self::r(2, 9);
            $right = $zero ? $d : $d - self::r(1, 6);
            if (!$zero && $right === $d) {
                return null;
            }
            $left = self::absLinear($a, $b) . ' + ' . $d;
            $middle = intdiv($p + $q, 2);
            return self::choices($zero ? 'equal to zero' : 'equal to a negative number', "Solve: $left = " . self::m($right), $zero ? self::sol([$middle]) : 'no solution', $zero ? [$middle] : [],
                self::wrongSets([[$p, $q], [$p], [$q], [], [$middle], [-$middle, $middle], [-$p, -$q]]), ['equation' => [$left, self::m($right)]]);
        }
        if ($kind <= 6) {
            // x on the other side too: |ax + b| = x + d. Each case gives a candidate, and each must be checked.
            $a = self::pick([2, 3]);
            [$x1, $x2] = [self::r(-8, 8), self::r(-8, 8)];
            [$twiceD, $twiceB] = [($a - 1) * $x1 - ($a + 1) * $x2, -($a + 1) * $x2 - ($a - 1) * $x1];
            if ($x1 === $x2 || $twiceD % 2 !== 0 || $twiceB % 2 !== 0) {
                return null;
            }
            [$d, $b] = [intdiv($twiceD, 2), intdiv($twiceB, 2)];
            $valid = array_values(array_filter([$x1, $x2], static fn(int $x): bool => $x + $d >= 0));
            [$left, $right] = [self::absLinear($a, $b), self::poly([1, $d])];
            return self::choices('x on both sides, ' . count($valid) . ' of 2 candidates work', "Solve: $left = $right", self::sol($valid), (static function (array $v): array { sort($v); return $v; })($valid),
                self::wrongSets([[$x1, $x2], [$x1], [$x2], [], [-$x1, -$x2], [-$x1], [-$x2], [$x1 + 1, $x2]]), ['equation' => [$left, $right]]);
        }
        [$a, $b] = self::distinct(2, -9, 9);
        if ($kind === 7) {
            return self::typed('equidistant', 'Solve: |' . self::poly([1, -$a]) . '| = |' . self::poly([1, -$b]) . '|', ($a + $b) / 2, self::frac($a + $b, 2),
                ['equation' => ['|' . self::poly([1, -$a]) . '|', '|' . self::poly([1, -$b]) . '|']]);
        }
        if ($kind === 8) {
            // The geometric definition: a distance on the number line.
            $d = self::r(1, 9);
            if ($a === 0 || abs($a) === $d) {
                return null;
            }
            $abs = static fn(int $c): string => '|' . self::poly([1, -$c]) . '|';
            return self::mc('distance as an equation', 'Which equation says that the distance between x and ' . self::m($a) . " on the number line is $d?", $abs($a) . " = $d",
                [$abs(-$a) . " = $d", $abs($d) . ' = ' . abs($a), '|x| − ' . abs($a) . " = $d", self::poly([1, -$a]) . " = $d", $abs(-$d) . ' = ' . abs($a), '|x| = ' . ($d + abs($a))], ['distance' => [$a, $d]]);
        }
        if ($kind === 9) {
            // The algebraic definition: which of u and −u it is.
            $c = self::r(1, 9);
            $less = self::r(1, 2) === 1;
            $inside = self::pick([self::poly([1, -$c]), "$c − x"]);
            return self::mc('definition, ' . ($less ? 'left of the point' : 'right of the point'), 'If x ' . ($less ? '<' : '>') . " $c, then |$inside| is equal to:", $less ? "$c − x" : "x − $c",
                $less ? ["x − $c", "x + $c", "−x − $c", "|x| − $c", "$c − |x|", "|x| + $c"] : ["$c − x", "x + $c", "−x − $c", "$c − |x|", "|x| + $c", "−|x| − $c"], ['expr' => "|$inside|", 'where' => $less ? [$c - 7.3, $c - 2.1, $c - 0.4, -$c - 1.7, -0.3] : [$c + 0.4, $c + 2.1, $c + 7.3, $c + 13.9]]);
        }
        [$lo, $hi] = [min($a, $b), max($a, $b)];
        $left = '|' . self::poly([1, -$lo]) . '| + |' . self::poly([1, -$hi]) . '|';
        return self::whole('sum of two distances', 'If ' . self::between(self::m($lo), self::m($hi)) . ", then $left is equal to what number?", $hi - $lo, ['expr' => $left, 'where' => [$lo + ($hi - $lo) * 0.3, $lo + ($hi - $lo) * 0.81]]);
    }

    // ---- absolute value inequalities ------------------------------------------------------

    private static function gen_abs_ineq(): ?array {
        $sign = self::pick(['<', '≤', '>', '≥']);
        $strict = $sign === '<' || $sign === '>';
        $kind = self::r(1, 10);
        [$a, $b, $c, $p, $q] = self::absWithSolutions();
        [$tp, $tq] = [self::m($p), self::m($q)];
        if ($kind <= 5) {
            [$left, $right, $shown] = [self::absLinear($a, $b), self::m($c), $sign];
            $how = 'plain';
            if ($kind >= 4) {
                // to be isolated first; a negative multiplier turns the sign round
                [$k, $d] = [self::pick([2, 3, -2, -1, -3]), self::nz(-9, 9)];
                [$left, $right] = [self::coef($k) . $left . ($d < 0 ? ' − ' : ' + ') . abs($d), self::m($k * $c + $d)];
                $shown = $k < 0 ? ['<' => '>', '≤' => '≥', '>' => '<', '≥' => '≤'][$sign] : $sign;
                $how = $k < 0 ? 'isolate first, sign reverses' : 'isolate first';
            }
            $inside = $sign === '<' || $sign === '≤';
            return self::mc("$how, " . ($inside ? 'between' : 'outside'), "Solve: $left $shown $right", $inside ? self::between($tp, $tq, $strict) : self::outside($tp, $tq, $strict),
                [...self::intervalAnswers($tp, $tq), self::between(self::m(-$q), self::m(-$p), $strict), self::outside(self::m(-$q), self::m(-$p), $strict)], ['ineq' => [[$left, $shown, $right]], 'special' => [$p, $q]]);
        }
        if ($kind <= 7) {
            // Compared with a negative number or with 0.
            if (($p + $q) % 2 !== 0) {
                return null;
            }
            $middle = self::m(intdiv($p + $q, 2));
            $zero = self::r(1, 2) === 1;
            $right = $zero ? '0' : self::m(-self::r(1, 9));
            $inside = $sign === '<' || $sign === '≤';
            $answer = $zero ? ($inside ? ($strict ? 'no solution' : "x = $middle") : ($strict ? "x ≠ $middle" : 'all real numbers')) : ($inside ? 'no solution' : 'all real numbers');
            $left = self::absLinear($a, $b);
            return self::mc('compared with ' . ($zero ? 'zero' : 'a negative number') . ', ' . $sign, "Solve: $left $sign $right", $answer,
                ['no solution', 'all real numbers', "x = $middle", "x ≠ $middle", self::between($tp, $tq, $strict), self::outside($tp, $tq, $strict), "x > $middle", "x < $middle"], ['ineq' => [[$left, $sign, $right]], 'special' => [intdiv($p + $q, 2), $p, $q]]);
        }
        // The other way round: from the set, or from words, to the inequality.
        if (($p + $q) % 2 !== 0) {
            return null;
        }
        [$middle, $half] = [intdiv($p + $q, 2), intdiv($q - $p, 2)];
        if ($middle === 0 || abs($middle) === $half) {
            return null;
        }
        $inside = $sign === '<' || $sign === '≤';
        $abs = static fn(int $center): string => '|' . self::poly([1, -$center]) . '|';
        $flip = ['<' => '>', '≤' => '≥', '>' => '<', '≥' => '≤'][$sign];
        $other = ['<' => '≤', '≤' => '<', '>' => '≥', '≥' => '>'][$sign];
        $wrong = [$abs($middle) . " $flip $half", $abs(-$middle) . " $sign $half", $abs($half) . " $sign " . abs($middle), $abs($middle) . " $other $half", "|x| $sign " . max(abs($p), abs($q)), $abs(-$middle) . " $flip $half"];
        $set = $inside ? self::between($tp, $tq, $strict) : self::outside($tp, $tq, $strict);
        if ($kind === 8) {
            return self::mc('from the set to the inequality, ' . ($inside ? 'between' : 'outside'), "Which inequality has exactly the solutions $set?", $abs($middle) . " $sign $half", $wrong, ['set' => $set, 'special' => [$p, $q]]);
        }
        $words = ['<' => 'less than', '≤' => 'at most', '>' => 'more than', '≥' => 'at least'][$sign];
        return self::mc('from words to the inequality, ' . $words, "Which inequality says that x is $words $half " . ($half === 1 ? 'unit' : 'units') . ' from ' . self::m($middle) . ' on the number line?', $abs($middle) . " $sign $half", $wrong,
            ['set' => $set, 'special' => [$p, $q]]);
    }

    // ---- harder absolute value inequalities ---------------------------------------------------

    private static function gen_abs_compound(): ?array {
        $kind = self::r(1, 10);
        if ($kind <= 3) {
            // a < |x − c| ≤ b: two intervals, one on each side of c.
            [$c, $a] = [self::r(-6, 6), self::r(1, 4)];
            $b = $a + self::r(1, 5);
            [$s1, $s2] = [self::pick(['<', '≤']), self::pick(['<', '≤'])];
            $abs = '|' . self::poly([1, -$c]) . '|';
            $piece = static fn(int $lo, string $sLo, int $hi, string $sHi): string => self::m($lo) . " $sLo x $sHi " . self::m($hi);
            $answer = $piece($c - $b, $s2, $c - $a, $s1) . ' or ' . $piece($c + $a, $s1, $c + $b, $s2);
            $o = static fn(string $s): string => $s === '<' ? '≤' : '<';
            return self::mc('between two distances', "Solve: $a $s1 $abs $s2 $b", $answer, [
                $piece($c - $b, $s1, $c - $a, $s2) . ' or ' . $piece($c + $a, $s1, $c + $b, $s2), $piece($c - $b, $s2, $c + $b, $s2), $piece($c + $a, $s1, $c + $b, $s2),
                $piece(-$c - $b, $s2, -$c - $a, $s1) . ' or ' . $piece(-$c + $a, $s1, -$c + $b, $s2), $piece($c - $b, $o($s2), $c - $a, $o($s1)) . ' or ' . $piece($c + $a, $o($s1), $c + $b, $o($s2)),
                $piece($a, $s1, $b, $s2), $piece($c - $a, $s1, $c + $a, $s1), 'x ' . $o($s1) . ' ' . self::m($c - $a) . ' or x ' . ($s1 === '<' ? '>' : '≥') . ' ' . self::m($c + $a),
            ], ['ineq' => [[(string)$a, $s1, $abs], [$abs, $s2, (string)$b]], 'special' => [$c - $b, $c - $a, $c + $a, $c + $b]]);
        }
        $sign = self::pick(['<', '≤', '>', '≥']);
        $strict = $sign === '<' || $sign === '>';
        $inside = $sign === '<' || $sign === '≤';
        if ($kind <= 6) {
            // |ax + b| against x + d: a V against a line.
            $a = self::pick([2, 3]);
            [$b, $d] = [self::r(-9, 9), self::r(-9, 9)];
            [$n1, $n2] = [$d - $b, -($b + $d)];                 // the V meets the line at n1/(a − 1) and n2/(a + 1), if it does
            $bottom = -$b + $a * $d;                            // (the bottom of the V is below the line) exactly when this is positive
            [$left, $right] = [self::absLinear($a, $b), self::poly([1, $d])];
            if ($bottom <= 0) {
                if ($bottom === 0) {
                    return null;
                }
                $lo = self::m($b < 0 ? 1 : -1 - abs($b));
                return self::mc('x on both sides, the graphs never meet', "Solve: $left $sign $right", $inside ? 'no solution' : 'all real numbers',
                    ['no solution', 'all real numbers', 'x > ' . self::m(-$d), 'x < ' . self::m(-$d), self::between($lo, self::m($d + 12)), self::outside($lo, self::m($d + 12)), 'x > 0', 'x < 0'],
                    ['ineq' => [[$left, $sign, $right]], 'special' => [-$d]]);
            }
            if ($n1 % ($a - 1) !== 0 || $n2 % ($a + 1) !== 0) {
                return null;
            }
            [$x1, $x2] = [intdiv($n1, $a - 1), intdiv($n2, $a + 1)];
            [$lo, $hi] = [self::m(min($x1, $x2)), self::m(max($x1, $x2))];
            return self::mc('x on both sides, ' . ($inside ? 'between' : 'outside'), "Solve: $left $sign $right", $inside ? self::between($lo, $hi, $strict) : self::outside($lo, $hi, $strict),
                [...self::intervalAnswers($lo, $hi), "x ≤ $lo", "x ≥ $hi"], ['ineq' => [[$left, $sign, $right]], 'special' => [$x1, $x2]]);
        }
        [$a, $b] = self::distinct(2, -8, 8);
        [$lo, $hi] = [min($a, $b), max($a, $b)];
        if ($kind <= 8) {
            // The sum of the distances to lo and to hi.
            $gap = $hi - $lo;
            $k = self::pick([$gap + 2 * self::r(1, 4), $gap + 2 * self::r(1, 4), $gap, $gap - self::r(1, $gap)]);
            $left = '|' . self::poly([1, -$lo]) . '| + |' . self::poly([1, -$hi]) . '|';
            [$tl, $th] = [self::m($lo), self::m($hi)];
            if ($k > $gap) {
                [$from, $to] = [self::m(intdiv($lo + $hi - $k, 2)), self::m(intdiv($lo + $hi + $k, 2))];
                $answer = $inside ? self::between($from, $to, $strict) : self::outside($from, $to, $strict);
                $wrong = [...self::intervalAnswers($from, $to), self::between($tl, $th, $strict), self::outside($tl, $th, $strict), self::between(self::m($lo - $k), self::m($hi + $k), $strict)];
                $special = [intdiv($lo + $hi - $k, 2), intdiv($lo + $hi + $k, 2), $lo, $hi];
            } else {
                $answer = $k === $gap ? ['<' => 'no solution', '≤' => self::between($tl, $th, false), '>' => self::outside($tl, $th), '≥' => 'all real numbers'][$sign] : ($inside ? 'no solution' : 'all real numbers');
                $wrong = self::intervalAnswers($tl, $th);
                $special = [$lo, $hi];
            }
            return self::mc('sum of two distances, ' . ($k > $gap ? 'more than the gap' : ($k === $gap ? 'exactly the gap' : 'less than the gap')) . ($inside ? ', within' : ', beyond'), "Solve: $left $sign $k", $answer, $wrong,
                ['ineq' => [[$left, $sign, (string)$k]], 'special' => $special]);
        }
        // Nearer to a than to b: a half-line that ends halfway between them.
        $left = '|' . self::poly([1, -$a]) . '|';
        $right = '|' . self::poly([1, -$b]) . '|';
        $middle = self::frac($a + $b, 2);
        $nearA = $inside === ($a < $b) ? '<' : '>';             // nearer to a: left of the middle when a is the smaller
        $answer = 'x ' . ($strict ? $nearA : ($nearA === '<' ? '≤' : '≥')) . ' ' . $middle;
        return self::mc('nearer to one point than to another', "Solve: $left $sign $right", $answer,
            ["x < $middle", "x > $middle", "x ≤ $middle", "x ≥ $middle", self::between(self::m($lo), self::m($hi), $strict), self::outside(self::m($lo), self::m($hi), $strict), 'all real numbers', 'no solution'],
            ['ineq' => [[$left, $sign, $right]], 'special' => [($a + $b) / 2, $a, $b]]);
    }

    // ---- rational expressions ------------------------------------------------------------

    private static function gen_rat_simplify(): ?array {
        $kind = self::r(1, 10);
        [$a, $b, $c, $d, $e] = self::distinct(5, -6, 6);
        if ($b === -$c || $d === -$e) {
            return null;                    // or a wrong answer would be something over itself
        }
        $lin = static fn(int $root): string => self::poly([1, -$root]);
        if ($kind <= 2) {
            $expr = self::over(self::poly(self::fromRoots([$a, $b])), self::poly(self::fromRoots([$a, $c])));
            return self::mc('reduce', "Simplify: $expr", self::over($lin($b), $lin($c)),
                [self::over($lin($b), $lin(-$c)), self::over($lin(-$b), $lin($c)), self::over($lin($c), $lin($b)), self::over($lin($a), $lin($c)), self::over($lin($b), $lin($a)), self::over($lin(-$b), $lin(-$c)),
                 $c !== 0 ? self::frac($b, $c) : '−1'], ['expr' => $expr]);
        }
        if ($kind === 3) {
            // Opposite factors: a − x is −(x − a).
            $n = self::r(1, 7);
            if (self::r(1, 2) === 1) {
                $expr = self::over(self::poly([1, 0, -$n * $n]), "$n − x");
                return self::mc('opposite factors, a difference of squares', "Simplify: $expr", "−x − $n", ["x + $n", "x − $n", "$n − x", '−1', self::over("x + $n", "x − $n"), "−x + $n"], ['expr' => $expr]);
            }
            $k = self::r(2, 6);
            $expr = self::over(self::poly([$k, -$k * $n]), "$n − x");
            return self::mc('opposite factors, a constant', "Simplify: $expr", self::m(-$k), [(string)$k, '−1', '1', "x − $n", self::poly([-$k, $k * $n]), self::m(-$k * $n), (string)($k * $n)], ['expr' => $expr]);
        }
        if ($kind <= 6) {
            // (x−a)(x−b)/((x−b)(x−c)) times, or divided by, a fraction that takes out x−a and x−c.
            $first = self::over(self::poly(self::fromRoots([$a, $b])), self::poly(self::fromRoots([$b, $c])));
            $times = $kind === 4;
            $second = $times ? self::over(self::poly(self::fromRoots([$c, $d])), self::poly(self::fromRoots([$a, $e]))) : self::over(self::poly(self::fromRoots([$a, $e])), self::poly(self::fromRoots([$c, $d])));
            return self::mc($times ? 'multiply' : 'divide', "Simplify: $first " . ($times ? '·' : '÷') . " $second", self::over($lin($d), $lin($e)),
                [self::over($lin($e), $lin($d)), self::over($lin($d), $lin(-$e)), self::over($lin(-$d), $lin($e)), self::over($lin($b), $lin($e)), self::over($lin($d), $lin($c)), self::over($lin($a), $lin($e)),
                 self::over(self::factored([$a, $d]), self::factored([$c, $e]))], ['expr' => "($first) " . ($times ? '·' : '÷') . " ($second)"]);
        }
        if ($kind === 7) {
            // Sums and differences of cubes.
            $n = self::r(1, 4);
            [$n2, $n3] = [$n * $n, $n * $n * $n];
            if (self::r(1, 2) === 1) {
                $expr = self::over(self::poly([1, 0, 0, -$n3]), self::poly([1, -$n]));
                return self::mc('difference of cubes', "Simplify: $expr", self::poly([1, $n, $n2]), [self::poly([1, -$n, $n2]), self::poly([1, 0, $n2]), self::poly([1, 0, -$n2]), self::poly([1, -2 * $n, $n2]), self::poly([1, 2 * $n, $n2]), self::poly([1, $n, -$n2])],
                    ['expr' => $expr]);
            }
            $expr = self::over(self::poly([1, 0, 0, $n3]), self::poly([1, 0, -$n2]));
            return self::mc('sum of cubes', "Simplify: $expr", self::over(self::poly([1, -$n, $n2]), self::poly([1, -$n])),
                [self::over(self::poly([1, $n, $n2]), self::poly([1, -$n])), self::over(self::poly([1, -$n, $n2]), self::poly([1, $n])), self::over(self::poly([1, 0, $n2]), self::poly([1, -$n])), self::poly([1, $n]),
                 self::over(self::poly([1, -2 * $n, $n2]), self::poly([1, -$n])), self::over(self::poly([1, $n, $n2]), self::poly([1, $n]))], ['expr' => $expr]);
        }
        if ($kind === 8) {
            // Numbers to take out as well.
            [$k, $j] = [self::r(2, 4), self::r(2, 4)];
            $expr = self::over(self::poly(self::fromRoots([$a, $b], $k)), self::poly(self::fromRoots([$a], $k * $j)));
            return self::mc('reduce, with numbers to take out', "Simplify: $expr", self::over($lin($b), (string)$j),
                [self::over($lin($b), (string)($j * $k)), $lin($b), self::over(self::poly([$k, -$k * $b]), (string)$j), self::over($lin(-$b), (string)$j), self::over($lin($a), (string)$j), self::over($lin($b), (string)$k === (string)$j ? (string)($j + 1) : (string)$k)],
                ['expr' => $expr]);
        }
        // Where the expression has no value: the ORIGINAL denominator, cancelled factor included.
        $expr = self::over(self::poly(self::fromRoots([$a, $b])), self::poly(self::fromRoots([$a, $c])));
        $list = static function (array $values): string {
            sort($values);
            return implode(' and ', array_map(static fn(int $v): string => self::m($v), $values));
        };
        return self::mc('excluded values', "For which values of x is this expression undefined?\n$expr", $list([$a, $c]),
            [self::m($c) . ' only', self::m($a) . ' only', $list([$b, $c]), $list([-$a, -$c]), $list([$a, $b]), self::m($b) . ' only', 'It is defined for every x'], ['denominator' => self::poly(self::fromRoots([$a, $c]))]);
    }

    private static function gen_rat_add(): ?array {
        $kind = self::r(1, 10);
        [$p, $q] = self::distinct(2, -6, 6);
        [$A, $B] = [self::r(1, 7), self::r(1, 7)];
        $lin = static fn(int $root): string => self::poly([1, -$root]);
        $den = self::factored([$p, $q]);
        if ($kind <= 4) {
            $s = $kind <= 2 ? 1 : -1;                               // adding, or subtracting
            $expr = self::over((string)$A, $lin($p)) . ($s > 0 ? ' + ' : ' − ') . self::over((string)$B, $lin($q));
            $top = static fn(int $x, int $n): string => self::poly([$x, $n]);
            return self::mc($s > 0 ? 'add, different denominators' : 'subtract, different denominators', "Combine into one fraction: $expr", self::over($top($A + $s * $B, -$A * $q - $s * $B * $p), $den), [
                self::over($top($A + $s * $B, -$A * $p - $s * $B * $q), $den), self::over($top($A + $s * $B, -$A * $q + $s * $B * $p), $den), self::over($top($A - $s * $B, -$A * $q + $s * $B * $p), $den),
                self::over(self::m($A + $s * $B), self::poly([2, -$p - $q])), self::over(self::m($A + $s * $B), $den), self::over(self::m($A * $B), $den), self::over($top($A + $s * $B, $A * $q + $s * $B * $p), $den),
            ], ['expr' => $expr]);
        }
        if ($kind <= 6) {
            // One denominator is a factor of the other; the answer may reduce.
            $reduces = $kind === 5;
            if ($reduces) {
                $A = $B * ($q - $p);
            }
            if ($A === 0 || (!$reduces && $A === $B * ($q - $p))) {
                return null;
            }
            $expr = self::over(self::m($A), self::poly(self::fromRoots([$p, $q]))) . ' + ' . self::over((string)$B, $lin($p));
            $answer = $reduces ? self::over((string)$B, $lin($q)) : self::over(self::poly([$B, $A - $B * $q]), $den);
            $wrong = $reduces
                ? [self::over((string)$B, $lin($p)), self::over(self::m($A + $B), self::poly(self::fromRoots([$p, $q]))), self::over((string)$B, $lin(-$q)), self::over(self::poly([$B, $A - $B * $p]), $den), self::over(self::m($A + $B), $lin($q)), self::over(self::m($A), $lin($q)),
                   self::over((string)($B + 1), $lin($q))]
                : [self::over(self::poly([$B, $A - $B * $p]), $den), self::over(self::poly([$B, $A + $B * $q]), $den), self::over(self::m($A + $B), $den), self::over(self::poly([$B, $A]), $den), self::over(self::m($A + $B), self::poly([1, -$p - $q + 1])),
                   self::over(self::poly([$B, $A - $B * $q]), $lin($p)), self::over((string)$B, $lin($q))];
            return self::mc($reduces ? 'one denominator inside the other, reduces' : 'one denominator inside the other', "Combine into one fraction in lowest terms: $expr", $answer, $wrong, ['expr' => $expr]);
        }
        if ($kind === 7) {
            // Opposite denominators.
            $n = self::r(1, 8);
            if ($A === $B) {
                return null;
            }
            $expr = self::over((string)$A, self::poly([1, -$n])) . ' + ' . self::over((string)$B, "$n − x");
            return self::mc('opposite denominators', "Combine into one fraction: $expr", self::over(self::m($A - $B), self::poly([1, -$n])),
                [self::over((string)($A + $B), self::poly([1, -$n])), self::over(self::m($A - $B), "$n − x"), self::over(self::m($A - $B), self::poly([1, $n])), self::over((string)($A + $B), "$n − x"), self::over((string)($A + $B), self::poly([1, $n])),
                 self::over(self::m($A * $B), self::poly([1, -$n]))], ['expr' => $expr]);
        }
        if ($kind === 8) {
            // The same denominator, and then it reduces.
            $n = self::r(1, 7);
            $square = self::r(1, 2) === 1;
            $expr = $square ? self::over('x²', self::poly([1, -$n])) . ' − ' . self::over((string)($n * $n), self::poly([1, -$n])) : self::over('x', self::poly([1, -$n])) . ' − ' . self::over((string)$n, self::poly([1, -$n]));
            return self::mc($square ? 'same denominator, reduces to a binomial' : 'same denominator, reduces to 1', "Combine and simplify: $expr", $square ? "x + $n" : '1',
                $square ? ["x − $n", 'x² − ' . $n * $n, '1', self::over("x + $n", "x − $n"), 'x', (string)(2 * $n)] : ['0', "x − $n", 'x', self::over('1', self::poly([1, -$n])), '−1', self::over("x + $n", "x − $n")], ['expr' => $expr]);
        }
        if ($kind === 9) {
            // A polynomial plus a fraction.
            $c = self::nz(-5, 5);
            $expr = self::poly([1, $c]) . ' + ' . self::over((string)$A, $lin($p));
            $top = static fn(int $x, int $n): string => self::poly([1, $x, $n]);
            return self::mc('a polynomial plus a fraction', "Write as one fraction: $expr", self::over($top($c - $p, $A - $c * $p), $lin($p)),
                [self::over($top($c, $A), $lin($p)), self::over($top($c - $p, $A), $lin($p)), self::over(self::poly([1, $c + $A]), $lin($p)), self::over($top($c - $p, -$A - $c * $p), $lin($p)), self::over($top($c + $p, $A + $c * $p), $lin($p)),
                 self::over($top($c - $p, $A + $c * $p), $lin($p))], ['expr' => $expr]);
        }
        // The least common denominator.
        $n = self::r(1, 6);
        $first = self::poly([1, 0, -$n * $n]);
        $second = self::poly(self::fromRoots([$n, $n]));
        return self::mc('least common denominator', "What is the least common denominator of fractions whose denominators are $first and $second?", self::factored([-$n, $n, $n]),
            [self::factored([-$n, $n]), self::factored([-$n, -$n, $n, $n]), self::factored([-$n, $n, $n, $n]), self::factored([$n, $n]), self::factored([-$n, -$n, $n])],
            ['lcd' => [[-$n, $n], [$n, $n]]]);
    }

    private static function gen_complex_fractions(): ?array {
        $kind = self::r(1, 9);
        $n = self::r(2, 9);
        $show = static fn(string $top, string $bottom): string => "Simplify the complex fraction:\n[ $top ] ÷ [ $bottom ]";
        if ($kind <= 2) {
            $plusOnTop = $kind === 1;
            [$top, $bottom] = $plusOnTop ? ["1/x + 1/$n", "1/x − 1/$n"] : ["1/x − 1/$n", "1/x + 1/$n"];
            [$sum, $difference] = ["x + $n", "$n − x"];
            return self::mc('unit fractions, ' . ($plusOnTop ? 'sum on top' : 'difference on top'), $show($top, $bottom), $plusOnTop ? self::over($sum, $difference) : self::over($difference, $sum),
                [$plusOnTop ? self::over($difference, $sum) : self::over($sum, $difference), self::over($sum, "x − $n"), self::over("x − $n", $sum), '−1', '1', self::over('x', (string)$n), self::over((string)$n, 'x')], ['expr' => "($top)/($bottom)"]);
        }
        if ($kind === 3) {
            [$top, $bottom] = ['1 − ' . $n * $n . '/x²', "1 − $n/x"];
            return self::mc('difference of squares inside', $show($top, $bottom), self::over("x + $n", 'x'), [self::over("x − $n", 'x'), "x + $n", self::over("x + $n", 'x²'), self::over('x', "x + $n"), "x − $n", self::over("x² + $n", 'x')],
                ['expr' => "($top)/($bottom)"]);
        }
        if ($kind === 4) {
            $plus = self::r(1, 2) === 1;
            [$top, $bottom] = ["x/$n − $n/x", $plus ? "1/$n + 1/x" : "1/$n − 1/x"];
            return self::mc('x over a number and a number over x', $show($top, $bottom), $plus ? "x − $n" : "x + $n", [$plus ? "x + $n" : "x − $n", self::over("x − $n", "x + $n"), 'x² − ' . $n * $n, self::over("x + $n", "x − $n"), $n . 'x', self::over('1', "x − $n"),
                self::over('x² − ' . $n * $n, $n . 'x')], ['expr' => "($top)/($bottom)"]);
        }
        if ($kind === 5) {
            // The difference quotient of 1/x.
            $h = self::r(2, 6);
            $top = '1/(x + ' . $h . ') − 1/x';
            $den = 'x(x + ' . $h . ')';
            return self::mc('difference of reciprocals over a number', "Simplify the complex fraction:\n[ $top ] ÷ $h", self::over('−1', $den), [self::over('1', $den), self::over(self::m(-$h), $den), self::over('−1', "x + $h"), '−1/x²', self::over((string)$h, $den), self::over('−1', 'x² + ' . $h)],
                ['expr' => "($top)/$h"]);
        }
        if ($kind === 6) {
            // Numbers only.
            [$a, $b, $c, $d] = [self::r(2, 6), self::r(2, 6), self::r(2, 6), self::r(2, 6)];
            if ($c === $d) {
                return null;
            }
            $expr = "(1/$a + 1/$b)/(1/$c − 1/$d)";
            return self::typed('numbers only', "Simplify to one number (a whole number or a fraction in lowest terms):\n[ 1/$a + 1/$b ] ÷ [ 1/$c − 1/$d ]", ($a + $b) * $c * $d / ($a * $b * ($d - $c)), self::frac(($a + $b) * $c * $d, $a * $b * ($d - $c)), ['expr' => $expr], ['/'], 'like −7/3');
        }
        if ($kind === 7) {
            [$A, $B, $C, $D] = [self::r(1, 6), self::r(1, 6), self::r(1, 6), self::r(1, 6)];
            if ($A * $D === $B * $C || self::gcd(self::gcd($A, $B), self::gcd($C, $D)) !== 1) {
                return null;
            }
            [$top, $bottom] = ["$A/x + $B", "$C/x + $D"];
            return self::mc('a number over x plus a number', $show($top, $bottom), self::over(self::poly([$B, $A]), self::poly([$D, $C])),
                [self::over(self::poly([$A, $B]), self::poly([$C, $D])), self::frac($A + $B, $C + $D), self::over(self::poly([$B, $A]), self::poly([$C, $D])), self::over(self::poly([$A, $B]), self::poly([$D, $C])), self::frac($B, $D) === self::frac($A + $B, $C + $D) ? 'x' : self::frac($B, $D),
                 self::over(self::poly([$D, $C]), self::poly([$B, $A])), self::frac($A, $C) === self::frac($B, $D) ? '1' : self::frac($A, $C)], ['expr' => "($top)/($bottom)"]);
        }
        // A fraction inside a fraction: a + 1/(b + 1/x).
        [$a, $b] = [self::r(1, 4), self::r(1, 4)];
        $expr = "$a + 1/($b + 1/x)";
        return self::mc('a continued fraction', "Simplify to one fraction: $expr", self::over(self::poly([$a * $b + 1, $a]), self::poly([$b, 1])),
            [self::over(self::poly([$a * $b + 1, $a]), self::poly([$b, 0])), self::over(self::poly([$a * $b, $a + 1]), self::poly([$b, 1])), self::over(self::poly([$a, 1]), self::poly([$b, 1])), self::over(self::poly([$a * $b + 1, $b]), self::poly([$b, 1])),
             self::over(self::poly([$b, 1]), self::poly([$a * $b + 1, $a])), self::over(self::poly([$a + 1, $a]), self::poly([$b, 1])), self::over(self::poly([$a * $b + 1, $a]), self::poly([1, $b]))], ['expr' => $expr]);
    }

    private static function gen_rat_equations(): ?array {
        $kind = self::r(1, 10);
        $lin = static fn(int $root): string => self::poly([1, -$root]);
        if ($kind <= 2) {
            // A/(x − p) = B/(x − q): cross-multiply.
            [$p, $q] = self::distinct(2, -8, 8);
            [$A, $B] = self::distinct(2, 1, 9);
            if (($A * $q - $B * $p) % ($A - $B) !== 0) {
                return null;
            }
            $x = intdiv($A * $q - $B * $p, $A - $B);
            if (abs($x) > 20) {
                return null;
            }
            [$left, $right] = [self::over((string)$A, $lin($p)), self::over((string)$B, $lin($q))];
            return self::whole('a proportion', "Solve for x: $left = $right", $x, ['equation' => [$left, $right]]);
        }
        if ($kind <= 4) {
            // The only root makes a denominator 0.
            $a = self::nz(-7, 7);
            if ($kind === 3) {
                $b = self::pick([1, 2, 3, 4, -2, -3]);
                [$left, $right] = [self::over('x', $lin($a)) . ($b < 0 ? ' − ' : ' + ') . abs($b), self::over(self::m($a), $lin($a))];
            } else {
                $a = abs($a);
                [$left, $right] = [self::over('1', "x − $a") . ' + ' . self::over('1', "x + $a"), self::over((string)(2 * $a), self::poly([1, 0, -$a * $a]))];
            }
            return self::choices('the only root is extraneous', "Solve: $left = $right", 'no solution', [], self::wrongSets([[$a], [-$a], [0], [$a, -$a], [2 * $a], [1], [$a, 0]]), ['equation' => [$left, $right]]);
        }
        if ($kind <= 6) {
            // x/(x − p) + 1/(x − q) = p(p − q)/((x − p)(x − q)): roots p (extraneous) and q − 1 − p.
            [$p, $q] = self::distinct(2, -6, 6);
            $root = $q - 1 - $p;
            if ($p === 0 || $root === $p || $root === $q) {
                return null;
            }
            [$left, $right] = [self::over('x', $lin($p)) . ' + ' . self::over('1', $lin($q)), self::over(self::m($p * ($p - $q)), self::poly(self::fromRoots([$p, $q])))];
            return self::choices('one root of two is extraneous', "Solve: $left = $right", self::sol([$root]), [$root], self::wrongSets([[$p, $root], [$p], [], [-$root], [$q, $root], [-$p, $root], [$q], [$root + 1]]), ['equation' => [$left, $right]]);
        }
        if ($kind <= 8) {
            // A/x + B/(x + k) = 1 with two whole roots, both good.
            [$r1, $r2] = self::distinct(2, -8, 8);
            $k = self::nz(-6, 6);
            if ($r1 * $r2 === 0 || $r1 * $r2 % $k !== 0 || $r1 === -$k || $r2 === -$k) {
                return null;
            }
            $A = -intdiv($r1 * $r2, $k);
            $B = $r1 + $r2 + $k - $A;
            if ($B === 0) {
                return null;
            }
            $second = self::over((string)abs($B), self::poly([1, $k]));
            $left = self::over(self::m($A), 'x') . ($B < 0 ? ' − ' : ' + ') . $second;
            return self::choices('two roots, both good', "Solve: $left = 1", self::sol([$r1, $r2]), (static function (array $v): array { sort($v); return $v; })([$r1, $r2]),
                self::wrongSets([[$r1], [$r2], [-$r1, -$r2], [], [$r1, -$k], [0, $r2], [$r1 + 1, $r2], [-$k, $r2]]), ['equation' => [$left, '1']]);
        }
        // Work: rates add.
        if ($kind === 9) {
            [$a, $b] = self::distinct(2, 2, 12);
            return self::typed('work, time together', "One pipe can fill a tank in $a hours, and another can fill it in $b hours. How many hours do they take together? (A whole number or a fraction.)", $a * $b / ($a + $b), self::frac($a * $b, $a + $b),
                ['work' => [$a, $b]], ['/'], 'like 12/5');
        }
        [$a, $b, $t] = self::pick([[3, 6, 2], [6, 3, 2], [4, 12, 3], [12, 4, 3], [6, 12, 4], [10, 15, 6], [15, 10, 6], [12, 24, 8], [20, 30, 12], [30, 20, 12], [6, 30, 5], [10, 40, 8], [9, 18, 6], [14, 35, 10]]);
        return self::whole('work, the other time', "Working alone, Ana can paint a fence in $a hours. Working together, Ana and Ben can paint it in $t hours. How many hours would Ben take alone?", $b, ['work' => [$a, $b], 'together' => $t]);
    }
}
