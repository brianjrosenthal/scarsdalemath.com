<?php
declare(strict_types=1);

/**
 * Unit 2 of "Hard Algebra II" (HardAlgebra2Puzzles): radicals (simplest
 * radical form, radicals of variables that may be negative, rationalizing,
 * radical equations, gaining and losing roots) and complex numbers (powers
 * of i, roots of negative numbers, arithmetic, the plane, dividing, absolute
 * value).
 *
 * How things are written here, beyond the core: a cube root is "∛54",
 * "2∛3", "∛4/2"; a higher root has its index raised in front, "⁶√8",
 * "⁴√(x⁴)"; a root of more than one number or letter has brackets,
 * "√(x + 3)", "√(18x³)", "√(−72)"; an imaginary radical is "6i√2".
 *
 * 'given' holds, for the tests: 'expr' (an expression on the page whose
 * value the answer must have; with 'where', the x to try it at), 'equation'
 * ([left, right]), and for complex numbers the whole numbers they were made
 * from ('z', 'w' as [real, imaginary]) with an 'op'.
 */
final class HardAlgebra2Radicals {
    use HardAlgebra2Core;

    public const UNIT = 'radicals';

    public const SKILLS = [
        'ha2_rad_simplest' => ['title' => 'Simplest radical form and the properties of radicals',
            'trick' => '√(ab) = √a · √b and √(a/b) = √a/√b, but √(a + b) is NOT √a + √b. Take out the largest perfect square (or cube, for ∛). Only like radicals can be added, so simplify each first. (√a + √b)² = a + 2√(ab) + b, and (a + √b)(a − √b) = a² − b. A root of a power can have its index reduced: ⁶√8 = 2^(3/6) = √2.'],
        'ha2_rad_variables' => ['title' => 'Radicals with variables that may be negative',
            'trick' => 'An even root is never negative, so √(x²) = |x|, not x. After an EVEN root, put absolute value bars on a result with an ODD power: √(x⁶) = |x³|, but √(x⁴) = x² needs none. An odd root keeps the sign and never needs bars: ∛(x³) = x. If an odd power is under a square root, as in √(18x³), x cannot be negative at all, so no bars: 3x√(2x).'],
        'ha2_rad_rationalize' => ['title' => 'Conjugates and rationalizing denominators',
            'trick' => 'For a/√b multiply top and bottom by √b. For a two-term denominator multiply by its CONJUGATE (the same terms with the middle sign changed): (√b + √c)(√b − √c) = b − c, with no root left. For a cube root, multiply by whatever makes a perfect cube: 1/∛2 needs ∛4, because ∛2 · ∛4 = ∛8 = 2.'],
        'ha2_rad_equations' => ['title' => 'Radical equations',
            'trick' => 'Isolate a radical, then square both sides; with two radicals, do it twice. Squaring can GAIN roots, so CHECK every answer in the original equation. A square root is never negative: √(…) = −3 has no solution. Cubing never gains a root. For x^(m/n) = c raise both sides to the power n/m, and when m is even there are two answers, ±.'],
        'ha2_gain_lose' => ['title' => 'Gaining and losing roots',
            'trick' => 'Squaring both sides, or multiplying both sides by an expression with x in it, can GAIN a root: check every answer in the original equation. Dividing both sides by an expression with x in it can LOSE a root: never divide by it. Move everything to one side and factor instead, so that x² = 5x becomes x(x − 5) = 0.'],
        'ha2_imaginary' => ['title' => 'Imaginary numbers and powers of i',
            'trick' => 'i² = −1, and the powers of i repeat every four: i, −1, −i, 1. For i to any power, use the remainder of the power divided by 4. √(−n) = i√n: write every root of a negative number with i BEFORE doing anything else, because √(−4) · √(−9) = 2i · 3i = −6, not √36 = 6. Also 1/i = −i.'],
        'ha2_complex_ops' => ['title' => 'Complex numbers: arithmetic, equality and the complex plane',
            'trick' => 'Multiply like binomials and replace i² by −1: (a + bi)(c + di) = (ac − bd) + (ad + bc)i, and (a + bi)(a − bi) = a² + b². Two complex numbers are equal only when their real parts are equal AND their imaginary parts are equal. a + bi is the point (a, b); its conjugate a − bi is its reflection in the real axis, and −a − bi is a half turn about the origin.'],
        'ha2_complex_divide' => ['title' => 'Dividing complex numbers, and absolute value',
            'trick' => 'To divide, multiply top and bottom by the CONJUGATE of the bottom: the bottom becomes c² + d². So 1/i = −i. The absolute value |a + bi| = √(a² + b²) is the distance from the origin (square b, not bi). |zw| = |z||w|, |z/w| = |z|/|w|, |z − w| is the distance between z and w, and z times its conjugate is |z|².'],
    ];

    public const LESSONS = [
        'ha2_rad_simplest' => [
            ['Simplify √72', ['Find the largest perfect square in 72: 72 = 36 · 2.', '√72 = √36 · √2.'], '6√2'],
            ['Simplify 3√50 − 2√18', ['√50 = 5√2 and √18 = 3√2.', '3 · 5√2 − 2 · 3√2 = 15√2 − 6√2.'], '9√2'],
            ['Multiply out (√3 + √5)²', ['It is NOT 3 + 5: a binomial is squared with (a + b)² = a² + 2ab + b².', '3 + 2√15 + 5.'], '8 + 2√15'],
            ['Simplify ⁶√8 (the sixth root of 8)', ['8 = 2³, so this is 2 to the power 3/6, which is 2 to the power 1/2.'], '√2'],
        ],
        'ha2_rad_variables' => [
            ['Simplify √(x⁶), where x is any real number', ['Half of the power: x³. But x³ is negative when x is, and a square root never is.', 'So bars are needed.'], '|x³|'],
            ['Simplify √(16x⁴)', ['√16 = 4, and half of the power is x².', 'x² is never negative, so no bars are needed.'], '4x²'],
            ['Simplify ∛(−8x³)', ['An odd root keeps the sign: ∛(−8) = −2 and ∛(x³) = x.', 'No bars with an odd index.'], '−2x'],
            ['Simplify √(18x³)', ['The root is real only when x ≥ 0, so no bars are needed.', '18x³ = 9x² · 2x, and √(9x²) = 3x here.'], '3x√(2x)'],
        ],
        'ha2_rad_rationalize' => [
            ['Rationalize the denominator of 6/√3', ['Multiply top and bottom by √3: 6√3/3.'], '2√3'],
            ['Rationalize the denominator of 4/(3 − √5)', ['Multiply top and bottom by the conjugate, 3 + √5.', 'Bottom: 3² − 5 = 4. Top: 4(3 + √5).'], '3 + √5'],
            ['Rationalize the denominator of 1/∛2', ['Multiplying by ∛2 only makes ∛4 below. To make a perfect cube multiply by ∛4: ∛2 · ∛4 = ∛8 = 2.'], '∛4/2'],
            ['Simplify (√5 + √3)/(√5 − √3)', ['Multiply top and bottom by √5 + √3.', 'Top: (√5 + √3)² = 8 + 2√15. Bottom: 5 − 3 = 2.'], '4 + √15'],
        ],
        'ha2_rad_equations' => [
            ['Solve √(x + 7) = x − 5', ['Square: x + 7 = x² − 10x + 25, so x² − 11x + 18 = 0.', '(x − 2)(x − 9) = 0: x = 2 or x = 9.', 'Check. At x = 9: √16 = 4 and 9 − 5 = 4. At x = 2: √9 = 3 but 2 − 5 = −3.'], 'x = 9 (2 is extraneous)'],
            ['Solve √(2x + 1) − √x = 1', ['Isolate one radical: √(2x + 1) = √x + 1.', 'Square: 2x + 1 = x + 2√x + 1, so x = 2√x.', 'Square again: x² = 4x, so x = 0 or x = 4 (do not divide by x). Both check.'], 'x = 0 or x = 4'],
            ['Solve √(x − 3) + 5 = 2', ['Isolate: √(x − 3) = −3.', 'A square root is never negative.'], 'no solution'],
            ['Solve x^(2/3) = 4', ['Raise both sides to the power 3/2: 4^(3/2) = (√4)³ = 8.', 'The 2 on top of the power is even, so −8 works too: (−8)^(2/3) = (∛(−8))² = 4.'], 'x = −8 or x = 8'],
        ],
        'ha2_gain_lose' => [
            ['Solve x² = 5x', ['Do NOT divide by x: that loses the root x = 0.', 'x² − 5x = 0, so x(x − 5) = 0.'], 'x = 0 or x = 5'],
            ['Solve (x − 2)(x + 1) = (x − 2)(2x − 3)', ['Move everything to one side and take out x − 2: (x − 2)[(x + 1) − (2x − 3)] = 0.', '(x − 2)(4 − x) = 0.'], 'x = 2 or x = 4'],
            ['Solve x²/(x − 3) = 9/(x − 3)', ['Multiply both sides by x − 3: x² = 9, so x = 3 or x = −3.', 'Multiplying by x − 3 can gain the root x = 3, and it did: 3 makes the denominators 0.'], 'x = −3'],
        ],
        'ha2_imaginary' => [
            ['Simplify i⁴⁷', ['The powers of i repeat every 4: i, −1, −i, 1.', '47 = 44 + 3, so i⁴⁷ = i³.'], '−i'],
            ['Simplify √(−72)', ['√(−72) = i√72.', '√72 = 6√2.'], '6i√2'],
            ['Simplify √(−4) · √(−9)', ['Write each with i FIRST: 2i · 3i = 6i².', 'i² = −1. (√a · √b = √(ab) is false when a and b are both negative.)'], '−6'],
            ['Simplify i⁻³', ['i⁻³ = 1/i³. Multiply top and bottom by i: i/i⁴ = i/1.'], 'i'],
        ],
        'ha2_complex_ops' => [
            ['Multiply (3 + 2i)(1 − 4i)', ['3 − 12i + 2i − 8i².', 'i² = −1, so −8i² = +8.'], '11 − 10i'],
            ['Find the real numbers x and y: (2x − 1) + (y + 3)i = 5 − 2i', ['The real parts are equal: 2x − 1 = 5, so x = 3.', 'The imaginary parts are equal: y + 3 = −2, so y = −5.'], 'x = 3 and y = −5'],
            ['Simplify (2 − 3i)²', ['4 − 12i + 9i².', '9i² = −9.'], '−5 − 12i'],
            ['In which quadrant is the conjugate of −3 + 4i?', ['−3 + 4i is the point (−3, 4), in Quadrant II.', 'Its conjugate −3 − 4i is its reflection in the real axis: (−3, −4).'], 'Quadrant III'],
        ],
        'ha2_complex_divide' => [
            ['Write (5 + 5i)/(1 + 2i) in the form a + bi', ['Multiply top and bottom by the conjugate, 1 − 2i.', 'Top: (5 + 5i)(1 − 2i) = 5 − 10i + 5i − 10i² = 15 − 5i. Bottom: 1 + 4 = 5.'], '3 − i'],
            ['Simplify 6/(2i)', ['Multiply top and bottom by i: 6i/(2i²) = 6i/(−2).'], '−3i'],
            ['Find |−5 + 12i|', ['|a + bi| = √(a² + b²): it is b that is squared, not bi.', '√(25 + 144) = √169.'], '13'],
            ['Find |(1 + 2i)(3 − i)|', ['The absolute value of a product is the product of the absolute values.', '√5 · √10 = √50.'], '5√2'],
        ],
    ];

    /** Questions written by hand: [the question, the answer, the wrong answers]. */
    public const BANKS = [
        'ha2_gain_lose' => [
            ['Which of these steps can make an equation LOSE a solution?', 'Dividing both sides by x − 2',
                ['Adding x − 2 to both sides', 'Squaring both sides', 'Multiplying both sides by x − 2', 'Subtracting 5 from both sides', 'Multiplying both sides by 3']],
            ['Which of these steps can make an equation GAIN a solution (an extraneous root)?', 'Squaring both sides',
                ['Adding x² to both sides', 'Dividing both sides by 4', 'Subtracting x from both sides', 'Multiplying both sides by −1', 'Cubing both sides']],
            ['After squaring both sides of an equation and solving, what must you do?', 'Check every answer in the ORIGINAL equation',
                ['Check every answer in the squared equation', 'Throw out every negative answer', 'Nothing: squaring is always safe', 'Take the square root of every answer', 'Throw out the smaller answer']],
            ['To solve x² = 7x without losing a solution, what should you do?', 'Move everything to one side and factor: x(x − 7) = 0',
                ['Divide both sides by x', 'Divide both sides by x²', 'Take the square root of both sides', 'Divide both sides by x and then check the answer', 'Divide both sides by 7x']],
            ['Multiplying both sides of an equation by x − 4 can add one extraneous root. Which number is it?', '4', ['−4', '0', '1', '16']],
            ['Which of these steps NEVER changes the real solutions of an equation?', 'Cubing both sides',
                ['Squaring both sides', 'Multiplying both sides by x', 'Dividing both sides by x', 'Dividing both sides by x + 1', 'Raising both sides to the 4th power']],
            ['Squaring both sides of A = B gives an equation whose solutions are those of A = B together with those of which other equation?', 'A = −B',
                ['A = 1/B', 'A² = B', 'A = B²', 'A + B = 1', 'A = B + 1']],
        ],
        'ha2_complex_ops' => [
            ['In the complex plane, the conjugate of z is the reflection of z in:', 'the real axis', ['the imaginary axis', 'the origin', 'the line through 0 and 1 + i', 'the line through 0 and 1 − i']],
            ['In the complex plane, −z (the opposite of z) is z:', 'turned a half turn about the origin',
                ['reflected in the real axis', 'reflected in the imaginary axis', 'turned a quarter turn about the origin', 'moved 1 to the left']],
            ['In the complex plane, multiplying a number by i:', 'turns it a quarter turn counterclockwise about the origin',
                ['reflects it in the real axis', 'reflects it in the imaginary axis', 'turns it a half turn about the origin', 'turns it a quarter turn clockwise about the origin']],
            ['When is a complex number equal to its own conjugate?', 'Exactly when it is a real number', ['Exactly when it is a pure imaginary number', 'Only when it is 0', 'Always', 'Never']],
            ['a, b, c and d are real numbers. a + bi = c + di means:', 'a = c and b = d', ['a + b = c + d', 'a = d and b = c', 'a² + b² = c² + d²', 'a = c or b = d']],
            ['The sum of a complex number and its conjugate is always:', 'a real number', ['a pure imaginary number', '0', 'a positive number', 'the square of its absolute value']],
        ],
        'ha2_complex_divide' => [
            ['For every complex number z, z times its conjugate is equal to:', '|z|²', ['|z|', 'z²', '2|z|', '0', 'the real part of z, squared']],
            ['If |z| = 1, then 1/z is equal to:', 'the conjugate of z', ['z', '−z', '1', 'i times z']],
            ['Which of these is true for ALL complex numbers z and w?', '|zw| = |z| · |w|', ['|z + w| = |z| + |w|', '|z − w| = |z| − |w|', '|z|² = z²', '|z + w|² = |z|² + |w|²']],
            ['c and d are real numbers. To write (a + bi)/(c + di) in the form x + yi, multiply the top and the bottom by:', 'c − di', ['c + di', 'a − bi', 'a + bi', 'i', 'c² + d²']],
            ['In the complex plane, |z − w| is:', 'the distance between the points z and w',
                ['the distance from z to the origin minus the distance from w to the origin', 'the distance from the origin to z + w', 'the angle between z and w', 'the area of the triangle with corners 0, z and w']],
        ],
    ];

    // ---- helpers of this unit ---------------------------------------------------------

    /** "x = −3 or x = 5" for a set of solutions, smallest first; "no solution" for none. @param int[] $values */
    private static function sol(array $values): string {
        $values = array_values(array_unique($values));
        sort($values);
        return $values === [] ? 'no solution' : implode(' or ', array_map(static fn(int $v): string => 'x = ' . self::m($v), $values));
    }

    /** A set of whole numbers as choices() wants it to tell sets apart. @param int[] $values @return int[] */
    private static function setKey(array $values): array {
        $values = array_values(array_unique($values));
        sort($values);
        return $values;
    }

    /** Wrong answers that are sets of solutions: [how it is written, the set]. @param array<int,int[]> $sets */
    private static function wrongSets(array $sets): array {
        return array_map(static fn(array $set): array => [self::sol($set), self::setKey($set)], $sets);
    }

    /** A root of something: "√72", "√(x + 3)", "∛(−8x³)", "⁴√(x⁴)". */
    private static function rt(string $inner, int $index = 2): string {
        $sign = $index === 2 ? '√' : ($index === 3 ? '∛' : self::pw('', $index) . '√');
        return $sign . (preg_match('/^(\d+|[a-z])$/', $inner) === 1 ? $inner : "($inner)");
    }

    /** $num/$den × ∛$rad, cubes taken out and in lowest terms: "2∛3", "∛4/2", "3". */
    private static function cb(int $num, int $den, int $rad): string {
        for ($p = 2; $p * $p * $p <= $rad; $p++) {
            while ($rad % ($p * $p * $p) === 0) {
                $rad = intdiv($rad, $p * $p * $p);
                $num *= $p;
            }
        }
        if ($den < 0) {
            [$num, $den] = [-$num, -$den];
        }
        $g = self::gcd($num, $den);
        [$num, $den] = [intdiv($num, $g), intdiv($den, $g)];
        $body = $rad === 1 ? (string)abs($num) : (abs($num) === 1 ? '' : (string)abs($num)) . '∛' . $rad;
        return ($num < 0 ? '−' : '') . $body . ($den === 1 ? '' : '/' . $den);
    }

    /** $num × i × √$rad, squares taken out: "6i√2", "−3i", "i√5". */
    private static function isurd(int $num, int $rad): string {
        for ($p = 2; $p * $p <= $rad; $p++) {
            while ($rad % ($p * $p) === 0) {
                $rad = intdiv($rad, $p * $p);
                $num *= $p;
            }
        }
        if ($num === 0 || $rad === 0) {
            return '0';
        }
        return ($num < 0 ? '−' : '') . (abs($num) === 1 ? '' : (string)abs($num)) . 'i' . ($rad === 1 ? '' : '√' . $rad);
    }

    /** Two terms joined: "8 + 2√15", "3 − √5", and the one that is not 0 when the other is. */
    private static function plus(string $a, string $b): string {
        if ($b === '0') {
            return $a;
        }
        if ($a === '0') {
            return $b;
        }
        return str_starts_with($b, '−') ? $a . ' − ' . substr($b, strlen('−')) : "$a + $b";
    }

    private static function key(float $value): float {
        return round($value, 6) + 0.0;
    }

    /** A surd as an answer: [how it is written, what it is worth]. */
    private static function sv(int $num, int $den, int $rad): array {
        return [self::surd($num, $den, $rad), self::key($num / $den * sqrt($rad))];
    }

    /** A whole number or a fraction as an answer. */
    private static function fv(int $num, int $den = 1): array {
        return [self::frac($num, $den), self::key($num / $den)];
    }

    /** A cube root as an answer. */
    private static function cbv(int $num, int $den, int $rad): array {
        return [self::cb($num, $den, $rad), self::key($num / $den * $rad ** (1 / 3))];
    }

    /** $p + $q√$rad as an answer: "8 + 2√15", "−2 + 2√3". */
    private static function mk(int $p, int $q, int $rad): array {
        $root = self::surd($q, 1, $rad);
        return [str_contains($root, '√') ? self::plus(self::m($p), $root) : self::m($p + (int)str_replace('−', '-', $root)), self::key($p + $q * sqrt($rad))];
    }

    /** $p√$a + $q√$b as an answer, a term that is not negative first: "2√3 − 2√2". */
    private static function mk2(int $p, int $a, int $q, int $b): array {
        [$first, $second] = [self::surd($p, 1, $a), self::surd($q, 1, $b)];
        return [$p < 0 && $q > 0 ? self::plus($second, $first) : self::plus($first, $second), self::key($p * sqrt($a) + $q * sqrt($b))];
    }

    /** The complex number ($re + $im i)/$den as an answer; null when $den is 0. */
    private static function cxv(int $re, int $im, int $den = 1): ?array {
        return $den === 0 ? null : [self::cx($re, $im, $den), [self::key($re / $den), self::key($im / $den)]];
    }

    /** choices() from answers as [how it is written, what it is worth]: $right, and the wrong ones (nulls are left out). */
    private static function valued(string $kind, string $prompt, array $right, array $wrong, array $given): ?array {
        return self::choices($kind, $prompt, $right[0], $right[1], array_values(array_filter($wrong)), $given);
    }

    /** i to the power $e, as [real, imaginary]. */
    private static function ipow(int $e): array {
        return [[1, 0], [0, 1], [-1, 0], [0, -1]][(($e % 4) + 4) % 4];
    }

    // ---- simplest radical form ----------------------------------------------------------

    private static function gen_rad_simplest(): ?array {
        $kind = self::r(1, 13);
        $free = [2, 3, 5, 6, 7, 10];
        $t = static fn(int $p, int $a): string => ($p === 1 ? '' : (string)$p) . '√' . $a;
        if ($kind === 1) {
            [$k, $m] = [self::r(2, 7), self::pick($free)];
            $n = $k * $k * $m;
            return self::valued('square root of a number', "Write in simplest radical form: √$n", self::sv($k, 1, $m),
                [self::sv($k * $k, 1, $m), self::sv($m, 1, $k), self::sv($k + 1, 1, $m), self::sv($k - 1, 1, $m), self::sv($k, 1, $m + 1), self::fv($n, 2), self::sv($k, 1, 2 * $m)], ['expr' => "√$n"]);
        }
        if ($kind === 2) {
            [$k, $m] = self::pick([[2, 2], [2, 3], [2, 4], [2, 5], [2, 6], [2, 7], [2, 9], [2, 10], [3, 2], [3, 3], [3, 4], [3, 5], [3, 6], [3, 10], [4, 2], [4, 3], [4, 5], [5, 2], [5, 3]]);
            $n = $k * $k * $k * $m;
            return self::valued('cube root of a number', "Write in simplest radical form: ∛$n", self::cbv($k, 1, $m),
                [self::cbv($k * $k, 1, $m), self::sv($k, 1, $m), self::cbv($m, 1, $k), self::cbv($k + 1, 1, $m), self::cbv($k * $k * $k, 1, $m), self::cbv($k, 1, $m + 1), self::cbv($k - 1, 1, $m)], ['expr' => "∛$n"]);
        }
        if ($kind === 3) {
            [$k, $m, $d] = [self::r(1, 4), self::pick($free), self::r(2, 7)];
            $n = $k * $k * $m;
            if (self::gcd($n, $d) !== 1) {
                return null;
            }
            $expr = '√(' . $n . '/' . $d * $d . ')';
            return self::valued('square root of a fraction', "Write in simplest radical form: $expr", self::sv($k, $d, $m),
                [self::sv($k, $d * $d, $m), self::sv($k, 1, $m), self::sv($k * $k, $d, $m), self::sv(1, $d, $m), self::sv($k + 1, $d, $m), self::sv($k, $d, $m + 1), self::sv($d, $k, $m), self::fv($n, $d)], ['expr' => $expr]);
        }
        if ($kind === 4) {
            // √(gu) · √(gv) = g√(uv)
            $g = self::pick([2, 3, 5]);
            [$u, $v] = array_slice(self::shuffled(array_values(array_diff([1, 2, 3, 5, 7], [$g]))), 0, 2);
            [$p, $q] = [self::pick([1, 1, 2, 3]), self::pick([1, 1, 2, 3])];
            [$a, $b] = [$g * $u, $g * $v];
            $expr = $t($p, $a) . ' · ' . $t($q, $b);
            return self::valued('product of radicals', "Multiply and simplify: $expr", self::sv($p * $q * $g, 1, $u * $v),
                [self::sv($p * $q, 1, $a + $b), self::sv($p + $q, 1, $a * $b), self::sv($p * $q * $g * $g, 1, $u * $v), self::sv($p * $q, 1, $u * $v), self::sv($p * $q * $g, 1, $u + $v), self::sv($p * $q * $g, 1, $g * $u * $v),
                 self::sv($p * $q * $g + 1, 1, $u * $v)], ['expr' => $expr]);
        }
        if ($kind === 5) {
            [$b, $k, $m] = [self::pick([2, 3, 5, 6, 7]), self::r(2, 5), self::pick([1, 2, 3, 5])];
            $a = $b * $k * $k * $m;
            if ($a > 400) {
                return null;
            }
            $expr = "√$a/√$b";
            return self::valued('quotient of radicals', "Simplify: $expr", self::sv($k, 1, $m),
                [self::sv($k * $k, 1, $m), self::sv(1, 1, $a - $b), self::sv($k, 1, $m * $b), self::fv($k * $k * $m), self::sv($k + 1, 1, $m), self::sv(1, $b, $a), self::sv($k - 1, 1, $m)], ['expr' => $expr]);
        }
        if ($kind === 6) {
            // p√(s²m) ± q√(t²m): like radicals once each is simplified.
            $m = self::pick($free);
            [$s, $u] = array_slice(self::shuffled([1, 2, 3, 4, 5]), 0, 2);
            [$p, $q, $sign] = [self::r(1, 3), self::r(1, 3), self::pick([1, -1])];
            [$a, $b] = [$s * $s * $m, $u * $u * $m];
            $c = $p * $s + $sign * $q * $u;
            if ($c === 0) {
                return null;
            }
            $expr = $t($p, $a) . ($sign > 0 ? ' + ' : ' − ') . $t($q, $b);
            return self::valued($sign > 0 ? 'adding radicals' : 'subtracting radicals', "Simplify: $expr", self::sv($c, 1, $m), [
                $a + $sign * $b > 0 && $p + $sign * $q !== 0 ? self::sv($p + $sign * $q, 1, $a + $sign * $b) : null, self::sv($p * $s - $sign * $q * $u, 1, $m), self::sv($c, 1, 2 * $m),
                self::sv($p * $s * $s + $sign * $q * $u * $u, 1, $m), self::sv($p + $sign * $q, 1, $m), self::sv($c + 1, 1, $m), self::sv($c - 1, 1, $m),
            ], ['expr' => $expr]);
        }
        if ($kind === 7) {
            // (√a ± √b)² and (p ± √b)²: the middle term.
            $s = self::pick([1, -1]);
            $sign = $s > 0 ? ' + ' : ' − ';
            if (self::r(1, 2) === 1) {
                [$a, $b] = array_slice(self::shuffled($free), 0, 2);
                $expr = "(√$a{$sign}√$b)²";
                return self::valued('square of a sum of two roots', "Multiply out and simplify: $expr", self::mk($a + $b, 2 * $s, $a * $b),
                    [self::fv($a + $b), self::mk($a + $b, $s, $a * $b), self::mk($a + $b, -2 * $s, $a * $b), self::fv($a - $b), self::mk($a * $a + $b * $b, 2 * $s, $a * $b), self::mk($a + $b, 2 * $s, $a + $b)], ['expr' => $expr]);
            }
            [$p, $b] = [self::r(1, 6), self::pick($free)];
            $expr = "($p{$sign}√$b)²";
            return self::valued('square of a number plus a root', "Multiply out and simplify: $expr", self::mk($p * $p + $b, 2 * $p * $s, $b),
                [self::fv($p * $p + $b), self::mk($p * $p + $b, $p * $s, $b), self::mk($p * $p + $b, -2 * $p * $s, $b), self::fv($p * $p - $b), self::mk($p * $p + $b * $b, 2 * $p * $s, $b), self::mk($p * $p + $b, 2 * $s, $b),
                 self::mk($p * $p - $b, 2 * $p * $s, $b)], ['expr' => $expr]);
        }
        if ($kind === 8) {
            // A sum times a difference: no radical is left.
            if (self::r(1, 2) === 1) {
                [$p, $b] = [self::r(1, 9), self::pick($free)];
                $expr = "($p + √$b)($p − √$b)";
                return self::whole('product of conjugates, a number and a root', "Multiply: $expr", $p * $p - $b, ['expr' => $expr]);
            }
            [$a, $b] = array_slice(self::shuffled($free), 0, 2);
            [$p, $q] = [self::r(1, 4), self::r(1, 4)];
            $expr = '(' . $t($p, $a) . ' + ' . $t($q, $b) . ')(' . $t($p, $a) . ' − ' . $t($q, $b) . ')';
            return self::whole('product of conjugates, two roots', "Multiply: $expr", $p * $p * $a - $q * $q * $b, ['expr' => $expr]);
        }
        if ($kind === 9) {
            // The n-th root of b to the e: b to the e/n.
            [$n, $b, $e] = self::pick([[4, 2, 2], [4, 3, 2], [4, 5, 2], [4, 7, 2], [6, 2, 3], [6, 3, 3], [6, 5, 3], [6, 2, 2], [6, 3, 2], [6, 5, 2], [6, 7, 2], [8, 2, 4], [8, 3, 4], [9, 2, 3], [6, 2, 4], [6, 3, 4], [4, 2, 6], [9, 3, 3]]);
            $g = self::gcd($n, $e);
            [$up, $down] = [intdiv($e, $g), intdiv($n, $g)];
            $right = $down === 2 ? self::sv(1, 1, $b ** $up) : self::cbv(1, 1, $b ** $up);
            $radicand = $b ** $e;
            $th = [4 => 'fourth', 6 => 'sixth', 8 => 'eighth', 9 => 'ninth'][$n];
            return self::valued('reducing the index', 'Simplify by reducing the index: ' . self::pw('', $n) . "√$radicand (the $th root of $radicand)", $right,
                [self::sv(1, 1, $b), self::cbv(1, 1, $b), [self::pw('', 4) . "√$b", self::key($b ** 0.25)], [self::pw('', 6) . "√$b", self::key($b ** (1 / 6))], self::fv($b), self::cbv(1, 1, $b * $b), self::sv(1, 1, $b * $b * $b)],
                ['index' => $n, 'radicand' => $radicand]);
        }
        if ($kind === 10) {
            // The root of a sum is not the sum of the roots.
            [$a, $b, $c] = self::pick([[3, 4, 5], [4, 3, 5], [6, 8, 10], [8, 6, 10], [5, 12, 13], [12, 5, 13], [8, 15, 17], [15, 8, 17], [9, 12, 15], [12, 9, 15], [7, 24, 25]]);
            if (self::r(1, 2) === 1) {
                $expr = '√(' . $a * $a . ' + ' . $b * $b . ')';
                return self::whole('root of a sum', "What number is $expr?", $c, ['expr' => $expr]);
            }
            $expr = '√(' . $c * $c . ' − ' . $a * $a . ')';
            return self::whole('root of a difference', "What number is $expr?", $b, ['expr' => $expr]);
        }
        $true = ['√(ab) = √a · √b', '√(a/b) = √a/√b', '(√a)² = a', '√(a²b) = a√b', '√a · √a = a', '√a/√b = √(ab)/b', '(√a + √b)(√a − √b) = a − b'];
        $false = ['√(a + b) = √a + √b', '√(a − b) = √a − √b', '√(a² + b²) = a + b', '√a + √a = √(2a)', '(√a + √b)² = a + b', '√a · √b = √(a + b)', '√(a²b) = ab', '2√a = √(2a)', '√a + √b = √(ab)', '√(a²/b) = a/b'];
        if ($kind <= 12) {
            return self::mc('which property is true', 'Which of these is true for ALL positive numbers a and b?', self::pick($true), $false, ['law' => true]);
        }
        return self::mc('which property is false', 'Which of these is NOT true for all positive numbers a and b? (The other four are.)', self::pick($false), $true, ['law' => false]);
    }

    // ---- radicals with variables ----------------------------------------------------------

    private static function gen_rad_variables(): ?array {
        $kind = self::r(1, 12);
        $any = 'x can be any real number: positive, negative or zero.';
        if ($kind <= 3) {
            // The n-th root of (k to the n) x to the nh.
            $n = self::pick([2, 2, 2, 2, 3, 3, 4, 5, 6]);
            $h = self::r(1, $n === 2 ? 5 : ($n === 3 ? 4 : 2));
            $k = $n >= 4 ? self::pick([1, 1, 2]) : self::pick([1, 1, 2, 3, 5]);
            if ($n === 2 && $k === 5) {
                $k = self::r(4, 9);
            }
            if ($n % 2 === 1 && self::r(1, 3) === 1) {
                $k = -$k;
            }
            $kn = $k ** $n;
            $expr = self::rt(self::coef($kn) . self::pw('x', $n * $h), $n);
            $bars = $n % 2 === 0 && $h % 2 === 1;
            $x = self::pw('x', $h);
            $right = self::coef($k) . ($bars ? "|$x|" : $x);
            $wrong = ['±' . (abs($k) === 1 ? '' : abs($k)) . $x, self::coef(-$k) . $x, self::coef($k) . self::pw('x', $n * $h), self::coef($k) . self::pw('x', $h + 1)];
            if ($bars) {
                $wrong[] = self::coef($k) . $x;
            } elseif ($h % 2 === 1) {
                $wrong[] = self::coef($k) . "|$x|";
            } else {
                $wrong[] = self::coef($k) . '|' . self::pw('x', $h - 1) . '|';
            }
            if (abs($k) > 1) {
                $wrong[] = self::coef($kn) . ($bars ? "|$x|" : $x);
            }
            if ($k < 0) {
                $wrong[] = 'not a real number';
            }
            $how = $n === 2 ? 'square root of a power' : ($n === 3 ? 'cube root of a power' : ($n % 2 === 0 ? 'higher even root of a power' : 'higher odd root of a power'));
            return self::mc($how . ($n % 2 === 0 ? ($bars ? ', bars needed' : ', no bars needed') : ''), "$any\nSimplify: $expr", $right, $wrong, ['expr' => $expr, 'where' => 'all']);
        }
        if ($kind === 4) {
            // Two letters: bars on each one that comes out with an odd power.
            [$p, $q] = [self::r(1, 3), self::r(1, 3)];
            if ($p % 2 === 0 && $q % 2 === 0) {
                return null;
            }
            $expr = self::rt(self::pw('x', 2 * $p) . self::pw('y', 2 * $q));
            $term = static fn(string $v, int $h, bool $bars): string => $bars ? '|' . self::pw($v, $h) . '|' : self::pw($v, $h);
            $plain = self::pw('x', $p) . self::pw('y', $q);
            $right = $p % 2 === 1 && $q % 2 === 1 ? "|$plain|" : $term('x', $p, $p % 2 === 1) . $term('y', $q, $q % 2 === 1);
            return self::mc('two variables', "x and y can be any real numbers: positive, negative or zero.\nSimplify: $expr", $right,
                [$plain, "±$plain", self::pw('x', 2 * $p) . self::pw('y', 2 * $q), $p % 2 !== $q % 2 ? $term('x', $p, $p % 2 === 0) . $term('y', $q, $q % 2 === 0) : "−$plain",
                 '|' . self::pw('x', $p) . '|' . self::pw('y', 2 * $q), self::pw('x', 2 * $p) . '|' . self::pw('y', $q) . '|'], ['expr' => $expr, 'two' => true]);
        }
        if ($kind <= 6) {
            // An odd power under a square root: x cannot be negative, so there are no bars.
            [$c, $m, $h] = [self::r(1, 5), self::pick([2, 3, 5, 6, 7]), self::r(1, 2)];
            $expr = self::rt($c * $c * $m . self::pw('x', 2 * $h + 1));
            $x = self::pw('x', $h);
            return self::mc('odd power under a square root', "Simplify: $expr\n(For this root to be a real number, x cannot be negative.)", self::coef($c) . $x . "√({$m}x)", [
                self::coef($c * $c + ($c === 1 ? 1 : 0)) . $x . "√({$m}x)", self::coef($c) . $x . "√$m", self::coef($c) . self::pw('x', $h === 1 ? 2 : 1) . "√({$m}x)", $c > 1 ? $m . $x . "√({$c}x)" : $m . $x . '√x', self::coef($c + 1) . $x . "√({$m}x)",
                $c * $m . $x . '√x', self::coef($c) . $x . '√x',
            ], ['expr' => $expr, 'where' => 'positive']);
        }
        if ($kind === 7) {
            // For which x the radical is a real number at all.
            [$c, $odd, $even] = [self::pick([1, 2, 3, 5, 8]), self::pick([1, 3, 5]), self::pick([2, 4, 6])];
            [$how, $expr, $right] = self::pick([
                ['odd power', self::rt(self::coef($c) . self::pw('x', $odd)), 'x ≥ 0'],
                ['even power', self::rt(self::coef($c) . self::pw('x', $even)), 'all real numbers'],
                ['the opposite of an odd power', self::rt(self::coef(-$c) . self::pw('x', $odd)), 'x ≤ 0'],
                ['a cube root', self::rt(self::coef(self::pick([$c, -$c])) . self::pw('x', $odd), 3), 'all real numbers'],
                ['the opposite of an even power', self::rt(self::coef(-$c) . self::pw('x', $even)), 'x = 0'],
                ['a fourth root', self::rt(self::coef(-$c) . self::pw('x', $odd), 4), 'x ≤ 0'],
            ]);
            return self::mc("where a radical is real, $how", "For which real numbers x is this a real number?\n$expr", $right, ['x ≥ 0', 'x ≤ 0', 'x > 0', 'x < 0', 'all real numbers', 'x = 0'], ['domain' => $expr]);
        }
        if ($kind <= 9) {
            // The root of a binomial squared is its absolute value.
            $a = self::nz(-9, 9);
            $lin = self::poly([1, -$a]);
            $trinomial = self::r(1, 2) === 1;
            $expr = $trinomial ? self::rt(self::poly([1, -2 * $a, $a * $a])) : "√(($lin)²)";
            $n = abs($a);
            [$same, $other] = $a > 0 ? [' − ', ' + '] : [' + ', ' − '];
            return self::mc($trinomial ? 'perfect square trinomial under the root' : 'binomial squared under the root', "$any\nSimplify: $expr", "|$lin|",
                [$lin, $a > 0 ? "$n − x" : "−x − $n", "|x|$same$n", "|x|$other$n", self::poly([1, $a]), "±($lin)", '|' . self::poly([1, $a]) . '|'],
                ['expr' => $expr, 'where' => [$a - 7.3, $a - 2.1, $a - 0.4, $a + 0.6, $a + 3.3, -$a - 1.7, -$a + 0.9]]);
        }
        if ($kind === 10 || $kind === 11) {
            // The sign of x is known: the bars come off.
            if (self::r(1, 2) === 1) {
                [$c, $h] = [self::r(1, 6), self::pick([1, 1, 3, 5])];
                $expr = self::rt(self::coef($c * $c) . self::pw('x', 2 * $h));
                $x = self::pw('x', $h);
                return self::mc('x is known to be negative', "If x < 0, then $expr is equal to:", self::coef(-$c) . $x,
                    [self::coef($c) . $x, '±' . self::coef($c) . $x, self::coef($c * $c) . $x, self::coef(-$c * $c) . $x, self::coef($c) . self::pw('x', 2 * $h), self::coef(-$c) . self::pw('x', 2 * $h)], ['expr' => $expr, 'where' => 'negative']);
            }
            $a = self::r(1, 9);
            $expr = "√((x − $a)²)";
            return self::mc('x is known to be less than a number', "If x < $a, then $expr is equal to:", "$a − x", ["x − $a", "x + $a", "−x − $a", "±(x − $a)", "|x| − $a", "|x| + $a"],
                ['expr' => $expr, 'where' => [$a - 7.3, $a - 2.1, $a - 0.4, -$a - 1.7, $a - 13.9]]);
        }
        // Which root gives x back, and which gives |x|.
        $giveX = ['∛(x³)', '⁵√(x⁵)', '⁷√(x⁷)'];
        $giveAbs = ['√(x²)', '⁴√(x⁴)', '⁶√(x⁶)'];
        if (self::r(1, 2) === 1) {
            return self::mc('which is x for every x', 'Which of these is equal to x for EVERY real number x?', self::pick($giveX), [...$giveAbs, '(√x)²', '|x|', '√(x⁴)'], ['target' => 'x']);
        }
        return self::mc('which is |x| for every x', 'Which of these is equal to |x| for EVERY real number x?', self::pick($giveAbs), [...$giveX, '(√x)²', 'x', '√(x⁴)'], ['target' => '|x|']);
    }

    // ---- rationalizing ------------------------------------------------------------------

    private static function gen_rad_rationalize(): ?array {
        $kind = self::r(1, 12);
        $free = [2, 3, 5, 6, 7, 10];
        $ask = 'Rationalize the denominator and simplify:';
        if ($kind === 1) {
            [$a, $b] = [self::r(1, 12), self::pick($free)];
            $expr = "$a/√$b";
            return self::valued('a number over a root', "$ask $expr", self::sv($a, $b, $b),
                [self::sv($a, 1, $b), self::sv(1, $b, $b), self::sv($a, $b * $b, $b), self::fv($a, $b), self::sv($a * $b, 1, $b), self::fv($a), self::sv($b, $a, $b)], ['expr' => $expr]);
        }
        if ($kind === 2) {
            [$a, $k, $b] = [self::r(1, 12), self::r(2, 5), self::pick($free)];
            $expr = "$a/({$k}√$b)";
            return self::valued('a number over a multiple of a root', "$ask $expr", self::sv($a, $k * $b, $b),
                [self::sv($a, $k, $b), self::sv($a * $k, $b, $b), self::sv($a, $b, $b), self::sv($a, $k * $k * $b, $b), self::fv($a, $k * $b), self::sv($a * $b, $k, $b), self::sv($a * $k, 1, $b)], ['expr' => $expr]);
        }
        if ($kind === 3) {
            [$a, $b] = array_slice(self::shuffled([2, 3, 5, 6, 7, 10, 11]), 0, 2);
            $expr = self::r(1, 2) === 1 ? "√$a/√$b" : "√($a/$b)";
            return self::valued('a root over a root', "$ask $expr", self::sv(1, $b, $a * $b),
                [self::sv(1, 1, $a * $b), self::sv(1, $a, $a * $b), self::sv(1, $b, $a), self::sv(1, $b * $b, $a * $b), self::fv($a, $b), self::sv(1, $b, $a + $b), self::sv($a, $b, $b)], ['expr' => $expr]);
        }
        if ($kind <= 5) {
            // a/(b ± √c), with a a multiple of b² − c so that the answer has no fraction.
            [$b, $c, $k, $s] = [self::r(1, 6), self::pick([2, 3, 5, 6, 7]), self::r(1, 3), self::pick([1, -1])];
            $d = $b * $b - $c;
            $a = $k * abs($d);
            if ($a > 40) {
                return null;
            }
            $sg = $d > 0 ? 1 : -1;
            [$p, $q] = [$k * $sg * $b, -$s * $k * $sg];
            $expr = "$a/($b" . ($s > 0 ? ' + ' : ' − ') . "√$c)";
            $split = [self::plus(self::frac($a, $b), self::surd($s * $a, $c, $c)), self::key($a / $b + $s * $a / sqrt($c))];
            return self::valued('a number over a number and a root', "$ask $expr", self::mk($p, $q, $c),
                [self::mk($p, -$q, $c), self::mk(-$p, $q, $c), self::mk(-$p, -$q, $c), self::mk($a * $b, -$s * $a, $c), $split, self::fv($a, $d), self::mk($p + $sg, $q, $c)], ['expr' => $expr]);
        }
        if ($kind <= 7) {
            // a/(√b ± √c), with a a multiple of b − c.
            [$b, $c] = array_slice(self::shuffled([2, 3, 5, 6, 7, 10, 11]), 0, 2);
            [$k, $s] = [self::r(1, 3), self::pick([1, -1])];
            $d = $b - $c;
            $a = $k * abs($d);
            $sg = $d > 0 ? 1 : -1;
            [$p, $q] = [$k * $sg, -$s * $k * $sg];
            $expr = "$a/(√$b" . ($s > 0 ? ' + ' : ' − ') . "√$c)";
            $split = [self::plus(self::surd($a, $b, $b), self::surd($s * $a, $c, $c)), self::key($a / sqrt($b) + $s * $a / sqrt($c))];
            return self::valued('a number over two roots', "$ask $expr", self::mk2($p, $b, $q, $c),
                [self::mk2($p, $b, -$q, $c), self::mk2(-$p, $b, $q, $c), self::mk2(-$p, $b, -$q, $c), self::mk2($a, $b, -$s * $a, $c), $split, self::sv($a, 1, $b + $c), self::mk2($q, $b, $p, $c)], ['expr' => $expr]);
        }
        if ($kind === 8) {
            // (√a ± √b)/(√a ∓ √b): the top becomes a square.
            [$a, $b] = self::pick([[3, 2], [2, 3], [6, 5], [5, 6], [7, 6], [6, 7], [5, 3], [3, 5], [7, 5], [5, 7], [11, 10], [10, 11], [13, 11], [11, 13]]);
            $s = self::pick([1, -1]);
            [$sign, $opposite] = $s > 0 ? [' + ', ' − '] : [' − ', ' + '];
            $d = $a - $b;
            [$p, $q] = [intdiv($a + $b, $d), intdiv(2 * $s, $d)];
            $expr = "(√$a{$sign}√$b)/(√$a{$opposite}√$b)";
            return self::valued('a quotient of conjugates', "$ask $expr", self::mk($p, $q, $a * $b), [
                self::mk($p, -$q, $a * $b), self::mk(-$p, -$q, $a * $b), self::mk(-$p, $q, $a * $b), self::fv(-1), self::fv(1), self::mk($a + $b, 2 * $s, $a * $b), abs($d) === 1 ? self::mk($p, intdiv($q, 2), $a * $b) : null, self::fv($a + $b, $d),
            ], ['expr' => $expr]);
        }
        if ($kind === 9) {
            // A cube root below: make a perfect cube of it.
            [$a, $b] = [self::r(1, 12), self::pick([2, 3, 5, 6, 7])];
            $squared = self::r(1, 2) === 1;
            [$below, $above] = $squared ? [$b * $b, $b] : [$b, $b * $b];
            $expr = "$a/∛$below";
            return self::valued($squared ? 'the cube root of a square in the denominator' : 'a cube root in the denominator', "$ask $expr", self::cbv($a, $b, $above),
                [self::cbv($a, $b, $below), self::sv($a, $b, $b), self::cbv($a, $b * $b, $above), self::cbv($a, 1, $above), self::fv($a, $b), $a > 1 ? self::cbv(1, $b, $above) : self::cbv(2, $b, $above), self::cbv($a, $below, $below)], ['expr' => $expr]);
        }
        if ($kind <= 11) {
            // What to multiply by.
            $a = self::r(1, 9);
            $say = static fn(string $den): string => "To rationalize the denominator of $a/" . (preg_match('/^∛\d+$/u', $den) === 1 ? $den : "($den)") . ', multiply the top and the bottom by:';
            $form = self::r(1, 4);
            if ($form === 1) {
                [$b, $c, $s] = [self::r(1, 7), self::pick([2, 3, 5, 6, 7]), self::pick([1, -1])];
                [$sign, $opposite] = $s > 0 ? [' + ', ' − '] : [' − ', ' + '];
                $den = "$b{$sign}√$c";
                return self::mc('what to multiply by, a number and a root', $say($den), "$b{$opposite}√$c", [$den, "√$c", (string)$b, (string)abs($b * $b - $c), self::coef($b + 1) . "√$c", (string)$c], ['den' => $den]);
            }
            if ($form === 2) {
                [$b, $c] = array_slice(self::shuffled([2, 3, 5, 6, 7, 10, 11]), 0, 2);
                $s = self::pick([1, -1]);
                [$sign, $opposite] = $s > 0 ? [' + ', ' − '] : [' − ', ' + '];
                $den = "√$b{$sign}√$c";
                return self::mc('what to multiply by, two roots', $say($den), "√$b{$opposite}√$c", [$den, "√$b", "√$c", self::surd(1, 1, $b * $c), self::m(abs($b - $c)), self::surd(1, 1, $b + $c)], ['den' => $den]);
            }
            $b = self::pick([2, 3, 5, 6, 7]);
            $squared = $form === 3;
            [$below, $above] = $squared ? [$b * $b, $b] : [$b, $b * $b];
            return self::mc($squared ? 'what to multiply by, the cube root of a square' : 'what to multiply by, a cube root', $say("∛$below"), "∛$above", ["∛$below", "√$b", (string)$b, (string)($b * $b), self::cb(1, 1, $b + 1)],
                ['den' => "∛$below"]);
        }
        // 1/(b + √c) + 1/(b − √c): the roots go, and a fraction is left.
        [$b, $c] = [self::r(1, 7), self::pick([2, 3, 5, 6, 7])];
        $expr = "1/($b + √$c) + 1/($b − √$c)";
        return self::typed('a sum of two reciprocals', "Simplify to one number (a whole number or a fraction):\n$expr", 2 * $b / ($b * $b - $c), self::frac(2 * $b, $b * $b - $c), ['expr' => $expr], ['/'], 'like −7/3');
    }

    // ---- radical equations ----------------------------------------------------------------

    /**
     * √(mx + a) = x − b. Squaring gives a quadratic with the whole roots r1, which is a solution, and r2, which is one
     * only if x − b is not negative there: [left, right, r1, r2, whether r2 is a solution too]. Null for a bad draw.
     */
    private static function oneRadical(): ?array {
        [$m, $s, $r1] = [self::pick([1, 1, 2, 3]), self::pick([0, 1, 2, 2, 3, 3, 4, 5]), self::r(-5, 12)];
        $b = $r1 - $s;
        $a = $s * $s - $m * $r1;
        $r2 = 2 * $b + $m - $r1;
        if ($r2 === $r1 || abs($r2) > 20 || $a === 0) {
            return null;
        }
        return [self::rt(self::poly([$m, $a])), self::poly([1, -$b]), $r1, $r2, $r2 - $b >= 0];
    }

    private static function gen_rad_equations(): ?array {
        $kind = self::r(1, 13);
        if ($kind <= 3) {
            $made = self::oneRadical();
            if ($made === null) {
                return null;
            }
            [$left, $right, $r1, $r2, $both] = $made;
            $valid = $both ? [$r1, $r2] : [$r1];
            return self::choices('one radical, ' . ($both ? 'both candidates work' : 'one candidate is extraneous'), "Solve: $left = $right", self::sol($valid), self::setKey($valid),
                self::wrongSets([[$r1, $r2], [$r1], [$r2], [], [-$r1], [-$r1, -$r2], [$r1 + 1], [$r2, $r1 + 1]]), ['equation' => [$left, $right]]);
        }
        if ($kind === 4) {
            // A square root equal to a negative number.
            [$a, $k] = [self::nz(-9, 9), self::r(1, 6)];
            $left = self::rt(self::poly([1, $a]));
            $right = self::m(-$k);
            if (self::r(1, 2) === 1) {
                $c = self::r(2, 9);
                [$left, $right] = ["$left + $c", self::m($c - $k)];
            }
            $f = $k * $k - $a;
            return self::choices('a radical equal to a negative number', "Solve: $left = $right", 'no solution', [], self::wrongSets([[$f], [-$f], [$f, -$f], [-$a], [$k - $a], [-$k - $a], [$k * $k]]), ['equation' => [$left, $right]]);
        }
        if ($kind === 5) {
            // √(x + a) = √x + b: square, isolate what is left, square again.
            [$b, $u] = [self::r(1, 4), self::r(1, 6)];
            $a = $b * $b + 2 * $b * $u;
            [$left, $right] = self::r(1, 2) === 1 ? ["√(x + $a)", "√x + $b"] : ["√(x + $a) − √x", (string)$b];
            return self::whole('two radicals and a number', "Solve for x: $left = $right", $u * $u, ['equation' => [$left, $right]]);
        }
        if ($kind <= 7) {
            // √(2x + a) − √x = b, where √x is u1 or u2: a negative one is thrown out.
            $u2 = self::r(1, 5);
            $u1 = self::r(-3, $u2 - 1);
            if (($u1 + $u2) % 2 !== 0 || $u1 + $u2 < 2) {
                return null;
            }
            $b = intdiv($u1 + $u2, 2);
            $a = $u1 * $u2 + $b * $b;
            $valid = $u1 >= 0 ? [$u1 * $u1, $u2 * $u2] : [$u2 * $u2];
            [$left, $right] = [self::rt(self::poly([2, $a])) . ' − √x', (string)$b];
            return self::choices('two radicals, ' . ($u1 >= 0 ? 'two solutions' : 'one candidate is extraneous'), "Solve: $left = $right", self::sol($valid), self::setKey($valid),
                self::wrongSets([[$u1 * $u1, $u2 * $u2], [$u1 * $u1], [$u2 * $u2], [], [abs($u1), $u2], [$u2], [$u2 * $u2 + 1], [0, $u2 * $u2]]), ['equation' => [$left, $right]]);
        }
        if ($kind === 8) {
            // A cube root: cubing gains nothing, and the answer may make everything negative.
            [$a, $c, $x] = [self::pick([1, 1, 2, 3, -1, -2]), self::nz(-4, 4), self::r(-9, 9)];
            $b = $c * $c * $c - $a * $x;
            $left = self::rt(self::poly([$a, $b]), 3);
            return self::whole('a cube root', "Solve for x: $left = " . self::m($c), $x, ['cube' => [$a, $b, $c]]);
        }
        if ($kind === 9) {
            // The radical has to be isolated first.
            [$c, $u, $a, $d] = [self::pick([2, 3, 4, -1, -2, -3]), self::r(1, 6), self::nz(-9, 9), self::nz(-9, 9)];
            $left = self::coef($c) . self::rt(self::poly([1, $a])) . ($d < 0 ? ' − ' : ' + ') . abs($d);
            $right = self::m($c * $u + $d);
            return self::whole('isolate the radical first', "Solve for x: $left = $right", $u * $u - $a, ['equation' => [$left, $right]]);
        }
        if ($kind === 10) {
            // An odd number on top of the power: one answer.
            [$top, $u] = self::pick([[3, 2], [3, 3], [3, 4], [3, 5], [5, 2], [5, 3]]);
            $h = self::pick([0, 0, self::nz(-6, 6)]);
            $left = ($h === 0 ? 'x' : '(' . self::poly([1, -$h]) . ')') . "^($top/2)";
            $right = (string)($u ** $top);
            return self::whole('a rational power, one solution', "Solve for x: $left = $right", $u * $u + $h, ['equation' => [$left, $right]]);
        }
        if ($kind === 11) {
            // An even number on top of the power: two answers.
            [$top, $bottom, $u] = self::pick([[2, 3, 2], [2, 3, 3], [2, 3, 4], [4, 3, 2], [4, 3, 3], [2, 5, 2]]);
            $h = self::pick([0, 0, self::nz(-6, 6)]);
            $value = $u ** $top;
            $root = $u ** $bottom;
            $left = ($h === 0 ? 'x' : '(' . self::poly([1, -$h]) . ')') . "^($top/$bottom)";
            $w = intdiv($value * $bottom, $top);
            return self::choices('a rational power, two solutions', "Solve: $left = $value", self::sol([$h - $root, $h + $root]), self::setKey([$h - $root, $h + $root]),
                self::wrongSets([[$h + $root], [$h - $root], [$h + $w], [$h - $w, $h + $w], [], [$h - $u, $h + $u], [$h + $u], [$root - $h, -$root - $h], [$h + $value]]), ['power' => [$top, $bottom, $h, $value]]);
        }
        // √(ax + b) = √(cx + d): the radicands are equal, but they must not be negative.
        [$a, $c] = array_slice(self::shuffled([1, 2, 3, 4, 5]), 0, 2);
        [$x, $under] = [self::nz(-8, 8), self::pick([-6, -4, -3, -2, -1, 0, 1, 2, 4, 5, 7, 9])];
        [$left, $right] = [self::rt(self::poly([$a, $under - $a * $x])), self::rt(self::poly([$c, $under - $c * $x]))];
        $valid = $under >= 0 ? [$x] : [];
        return self::choices('two equal radicals' . ($under >= 0 ? '' : ', the only candidate is extraneous'), "Solve: $left = $right", self::sol($valid), $valid,
            self::wrongSets([[$x], [], [-$x], [$x + 1], [$x - 1], [-$x, $x], [0, $x]]), ['equation' => [$left, $right]]);
    }

    // ---- gaining and losing roots ---------------------------------------------------------

    /** An equation with a factor on both sides: [left, right, the root that dividing by the factor loses, the other root, the factor]. */
    private static function commonFactor(int $form): ?array {
        if ($form === 1) {
            [$a, $k] = [self::pick([1, 1, 2, 3]), self::nz(-9, 9)];
            return [self::poly([$a, 0, 0]), self::coef($a * $k) . 'x', 0, $k, 'x'];
        }
        [$p, $q] = [self::nz(-7, 7), self::nz(-7, 7)];
        if ($p === $q) {
            return null;
        }
        if ($form === 2) {
            if (abs($q) === 1) {
                return null;
            }
            return ['x' . self::factor($p), self::m($q) . self::factor($p), $p, $q, self::poly([1, -$p])];
        }
        [$m, $a] = [self::pick([2, 3]), self::nz(-5, 5)];
        $b = $q + $a - $m * $q;
        return [self::factor($p) . '(' . self::poly([1, $a]) . ')', self::factor($p) . '(' . self::poly([$m, $b]) . ')', $p, $q, self::poly([1, -$p])];
    }

    private static function gen_gain_lose(): ?array {
        $kind = self::r(1, 13);
        if ($kind <= 2) {
            return self::bank('ha2_gain_lose');
        }
        if ($kind <= 5) {
            $form = $kind - 2;
            $made = self::commonFactor($form);
            if ($made === null) {
                return null;
            }
            [$left, $right, $p, $q] = $made;
            return self::choices(['x on both sides', 'a factor on both sides, times x and a number', 'a factor on both sides, times two binomials'][$form - 1], "Solve: $left = $right", self::sol([$p, $q]), self::setKey([$p, $q]),
                self::wrongSets([[$q], [$p], [-$p, $q], [-$p, -$q], [$p, -$q], [], [0, $q], [$q, $p + 1], [-$q]]), ['equation' => [$left, $right]]);
        }
        if ($kind <= 7) {
            $made = self::commonFactor(self::r(1, 3));
            if ($made === null) {
                return null;
            }
            [$left, $right, $p, $q, $factor] = $made;
            return self::whole('which root was lost', "A student solved\n$left = $right\nby dividing both sides by $factor, and got only x = " . self::m($q) . '. Which solution was lost?', $p, ['equation' => [$left, $right], 'kept' => $q]);
        }
        if ($kind <= 9) {
            $made = self::oneRadical();
            if ($made === null || $made[4]) {
                return null;
            }
            [$left, $right, $r1, $r2] = $made;
            [$lo, $hi] = [self::m(min($r1, $r2)), self::m(max($r1, $r2))];
            return self::whole('which candidate is extraneous', "Squaring both sides of\n$left = $right\nand solving gives x = $lo and x = $hi. One of them is extraneous. Which one?", $r2,
                ['equation' => [$left, $right], 'candidates' => [$r1, $r2]]);
        }
        if ($kind === 10) {
            // Multiplying by x − p gains the root p.
            [$p, $q] = [self::nz(-7, 7), self::nz(-7, 7)];
            if ($p === $q) {
                return null;
            }
            $den = self::poly([1, -$p]);
            [$left, $right] = [self::over(self::poly([1, -$p - $q, 0]), $den), self::over(self::m(-$p * $q), $den)];
            return self::choices('a root gained by multiplying', "Solve: $left = $right", self::sol([$q]), [$q], self::wrongSets([[$p, $q], [$p], [], [-$q], [-$p, $q], [-$p], [-$p, -$q]]), ['equation' => [$left, $right]]);
        }
        if ($kind === 11) {
            // Squaring gains the root of "left = −right".
            [$a, $b] = [self::nz(-9, 9), self::nz(-9, 9)];
            $lin = self::poly([1, -$a]);
            return self::whole('a root gained by squaring', "Squaring both sides of\n$lin = " . self::m($b) . "\ngives ($lin)² = " . $b * $b . '. The new equation has a solution that the old one does not have. What is it?', $a - $b,
                ['old' => [$lin, self::m($b)], 'new' => ["($lin)²", (string)($b * $b)]]);
        }
        $k = self::r(2, 7);
        if ($kind === 12) {
            // x³ = k²x: dividing by x loses 0, and a square root without ± loses −k.
            [$left, $right] = ['x³', $k * $k . 'x'];
            return self::choices('a cube and x', "Solve: $left = $right", self::sol([-$k, 0, $k]), [-$k, 0, $k], self::wrongSets([[$k], [-$k, $k], [0, $k], [0, $k * $k], [$k * $k], [-$k, 0], [-$k * $k, 0, $k * $k]]), ['equation' => [$left, $right]]);
        }
        $k = self::pick([$k, -$k]);
        [$left, $right] = ['x³', self::coef($k) . 'x²'];
        return self::choices('a cube and a square', "Solve: $left = $right", self::sol([0, $k]), self::setKey([0, $k]), self::wrongSets([[$k], [0], [-$k, 0, $k], [-$k, $k], [-$k, 0], [1, $k], []]), ['equation' => [$left, $right]]);
    }

    // ---- imaginary numbers ------------------------------------------------------------------

    /** A sum of powers of i with whole coefficients: [[coefficient, power], ...] as "3i² − i⁶". */
    private static function iSum(array $terms): string {
        $text = '';
        foreach ($terms as [$c, $e]) {
            $body = (abs($c) === 1 ? '' : (string)abs($c)) . self::pw('i', $e);
            $text .= $text === '' ? ($c < 0 ? '−' : '') . $body : ($c < 0 ? ' − ' : ' + ') . $body;
        }
        return $text;
    }

    private static function gen_imaginary(): ?array {
        $kind = self::r(1, 14);
        $four = ['1', 'i', '−1', '−i'];
        if ($kind <= 2) {
            $n = $kind === 1 ? self::pick([self::r(5, 40), self::r(41, 200), self::r(1000, 2030)]) : -self::r(1, 30);
            $expr = self::pw('i', $n);
            if ($kind === 2 && self::r(1, 2) === 1) {
                $expr = '1/' . self::pw('i', -$n);
            }
            return self::fixed($kind === 1 ? 'a power of i' : 'a negative power of i', "Simplify: $expr", [...$four, '0'], (($n % 4) + 4) % 4, ['power' => $n, 'shown' => $expr]);
        }
        if ($kind === 3) {
            // i + i² + … + iⁿ: every four in a row add up to 0.
            $n = self::r(5, 60);
            [$re, $im] = [[0, 0], [0, 1], [-1, 1], [-1, 0]][$n % 4];
            return self::valued('a long sum of powers of i', 'Simplify: i + i² + i³ + … + ' . self::pw('i', $n) . "\n(every power of i from the first to the " . $n . 'th)', self::cxv($re, $im),
                [self::cxv(0, 0), self::cxv(0, 1), self::cxv(-1, 1), self::cxv(-1, 0), self::cxv(1, 0), self::cxv(0, -1), self::cxv(1, 1)], ['sum' => array_map(static fn(int $e): array => [1, $e], range(1, $n)), 'last' => self::pw('i', $n)]);
        }
        if ($kind === 4) {
            $terms = [[1, self::r(2, 40)], [self::pick([1, -1]), self::r(2, 40)], [self::pick([1, -1]), self::r(2, 40)]];
            [$re, $im] = [0, 0];
            foreach ($terms as [$c, $e]) {
                [$re, $im] = [$re + $c * self::ipow($e)[0], $im + $c * self::ipow($e)[1]];
            }
            return self::valued('a sum of a few powers of i', 'Simplify: ' . self::iSum($terms), self::cxv($re, $im),
                [self::cxv(-$re, -$im), self::cxv($re, -$im), self::cxv(-$re, $im), self::cxv($im, $re), self::cxv($re + 1, $im), self::cxv($re, $im + 1), self::cxv($re - 1, $im), self::cxv($re, $im - 1)], ['sum' => $terms]);
        }
        if ($kind === 5) {
            // Even powers only: a real number.
            $powers = array_slice(self::shuffled([2, 4, 6, 8, 10, 12, 14]), 0, 3);
            sort($powers);
            $terms = array_map(static fn(int $e): array => [self::nz(-5, 5), $e], $powers);
            $value = 0;
            foreach ($terms as [$c, $e]) {
                $value += $c * self::ipow($e)[0];
            }
            return self::whole('even powers of i', 'Simplify to one number: ' . self::iSum($terms), $value, ['sum' => $terms]);
        }
        if ($kind <= 7) {
            // √(−n) = i√n, in simplest radical form.
            [$k, $m] = [self::r(1, 7), self::pick([1, 2, 2, 3, 3, 5, 6, 7, 10])];
            if ($k === 1 && $m === 1) {
                return null;
            }
            $n = $k * $k * $m;
            return self::mc('the root of a negative number', "Write in terms of i, in simplest radical form: √(−$n)", self::isurd($k, $m),
                [self::surd($k, 1, $m), self::surd(-$k, 1, $m), self::isurd(-$k, $m), $k > 1 ? self::isurd($k * $k, $m) : self::isurd(2, $m), self::isurd($k + 1, $m), $m > 1 ? self::isurd($m, $k) : self::isurd($k - 1, 2), self::isurd($n, 1)], ['root' => -$n]);
        }
        if ($kind <= 9) {
            // √(−a) · √(−b) is −√(ab): write the i's first.
            $g = self::pick([1, 2, 3, 5]);
            [$u, $v] = [self::pick([1, 2, 3, 4, 9]), self::pick([1, 2, 3, 4, 9])];
            [$a, $b] = [$g * $u, $g * $v];
            if ($a === 1 || $b === 1 || $a * $b > 200) {
                return null;
            }
            if ($kind === 8) {
                return self::mc('a product of two roots of negative numbers', "Simplify: √(−$a) · √(−$b)", self::surd(-1, 1, $a * $b),
                    [self::surd(1, 1, $a * $b), self::isurd(1, $a * $b), self::isurd(-1, $a * $b), self::surd(-1, 1, $a + $b), self::isurd(1, $a + $b), self::m(-$a * $b)], ['roots' => [-$a, -$b], 'op' => '·']);
            }
            return self::mc('a product of roots, one of a negative number', "Simplify: √(−$a) · √$b", self::isurd(1, $a * $b),
                [self::surd(1, 1, $a * $b), self::surd(-1, 1, $a * $b), self::isurd(-1, $a * $b), self::isurd(1, $a + $b), self::isurd($a * $b, 1), $b > $a ? self::surd(1, 1, $b - $a) : self::isurd(1, $a - $b + 1)], ['roots' => [-$a, $b], 'op' => '·']);
        }
        if ($kind === 10) {
            // A quotient of roots: 1/i is −i.
            [$b, $k] = [self::pick([2, 3, 5]), self::r(2, 6)];
            $a = $b * $k * $k;
            [$how, $top, $bottom, $right] = self::pick([['both negative', -$a, -$b, 0], ['a negative number on top', -$a, $b, 2], ['a negative number below', $a, -$b, 3]]);
            return self::fixed("a quotient of roots, $how", 'Simplify: ' . self::rt(self::m($top)) . '/' . self::rt(self::m($bottom)), [(string)$k, self::m(-$k), self::cx(0, $k), self::cx(0, -$k), self::cx(0, $k * $k)], $right,
                ['roots' => [$top, $bottom], 'op' => '/'], true);
        }
        if ($kind === 11) {
            // (ai)(bi) = −ab, and with three of them −abc·i.
            $factors = [self::nz(-6, 6), self::nz(-6, 6)];
            if (self::r(1, 2) === 1) {
                $factors[] = self::nz(-4, 4);
            }
            $product = array_product($factors);
            $sum = array_sum($factors);
            [$re, $im] = count($factors) === 2 ? [-$product, 0] : [0, -$product];
            return self::valued('a product of ' . (count($factors) === 2 ? 'two' : 'three') . ' imaginary numbers', 'Multiply: ' . implode('', array_map(static fn(int $c): string => '(' . self::cx(0, $c) . ')', $factors)), self::cxv($re, $im),
                [self::cxv($product, 0), self::cxv(-$product, 0), self::cxv(0, $product), self::cxv(0, -$product), self::cxv(0, $sum), self::cxv($sum, 0), self::cxv(0, $product + 1)], ['factors' => $factors]);
        }
        if ($kind === 12) {
            [$c, $n] = [self::pick([2, 3, -1, -2, -3]), self::r(2, 5)];
            if (abs($c) ** $n > 100) {
                return null;
            }
            $size = abs($c) ** $n;
            [$re, $im] = [$c ** $n * self::ipow($n)[0], $c ** $n * self::ipow($n)[1]];
            return self::valued('a power of an imaginary number', 'Simplify: (' . self::cx(0, $c) . ')' . self::pw('', $n), self::cxv($re, $im),
                [self::cxv($size, 0), self::cxv(-$size, 0), self::cxv(0, $size), self::cxv(0, -$size), self::cxv(0, $c * $n), self::cxv($c * $n, 0)], ['factors' => array_fill(0, $n, $c), 'shown' => '(' . self::cx(0, $c) . ')' . self::pw('', $n)]);
        }
        if ($kind === 13) {
            // x² = −n has the two solutions ±i√n.
            [$k, $m] = [self::r(1, 7), self::pick([1, 1, 2, 3, 5, 6, 7])];
            if ($k === 1 && $m === 1) {
                return null;
            }
            $n = $k * $k * $m;
            $a = self::r(2, 4);
            $equation = self::pick(["x² = −$n", "x² + $n = 0", "{$a}x² + " . $a * $n . ' = 0']);
            return self::mc('solving x² = a negative number', "Find ALL the solutions, complex numbers included:\n$equation", 'x = ±' . self::isurd($k, $m), [
                'x = ±' . self::surd($k, 1, $m), 'x = ' . self::isurd($k, $m) . ' only', $k > 1 ? 'x = ±' . self::isurd($k * $k, $m) : 'x = ±' . self::isurd(2, $m), 'x = ±' . $n . 'i', 'x = ±' . self::isurd($k + 1, $m), 'x = ' . self::surd(-$k, 1, $m) . ' only',
                'there are none',
            ], ['square' => -$n, 'equation' => $equation]);
        }
        // √(−s²m) ± √(−t²m): like radicals, each with an i.
        $m = self::pick([1, 2, 3, 5]);
        [$s, $u] = array_slice(self::shuffled([1, 2, 3, 4, 5, 6]), 0, 2);
        if ($m === 1 && ($s === 1 || $u === 1)) {
            return null;
        }
        $sign = self::pick([1, -1]);
        [$a, $b] = [$s * $s * $m, $u * $u * $m];
        $c = $s + $sign * $u;
        return self::mc('adding roots of negative numbers', "Simplify: √(−$a)" . ($sign > 0 ? ' + ' : ' − ') . "√(−$b)", self::isurd($c, $m),
            [self::surd($c, 1, $m), self::surd(-$c, 1, $m), self::isurd(-$c, $m), self::isurd($s - $sign * $u, $m), self::isurd($s * $u, $m), self::isurd($c, 2 * $m), $a + $sign * $b > 0 ? self::isurd(1, $a + $sign * $b) : self::isurd($c + 1, $m)],
            ['roots' => [-$a, -$b], 'op' => $sign > 0 ? '+' : '−']);
    }

    // ---- complex numbers: arithmetic and the plane -------------------------------------------

    private static function gen_complex_ops(): ?array {
        $kind = self::r(1, 14);
        if ($kind === 14) {
            return self::bank('ha2_complex_ops');
        }
        [$a, $b, $c, $d] = [self::nz(-7, 7), self::nz(-7, 7), self::nz(-7, 7), self::nz(-7, 7)];
        [$z, $w] = [self::cx($a, $b), self::cx($c, $d)];
        if ($kind === 1) {
            [$p, $q, $s] = [self::pick([1, 1, 2, 3]), self::pick([1, 1, 2, 3]), self::pick([1, -1, -1])];
            [$re, $im] = [$p * $a + $s * $q * $c, $p * $b + $s * $q * $d];
            $expr = self::coef($p) . "($z)" . ($s > 0 ? ' + ' : ' − ') . self::coef($q) . "($w)";
            return self::valued($s > 0 ? 'adding' : 'subtracting', "Simplify: $expr", self::cxv($re, $im), [
                self::cxv($p * $a + $s * $q * $c, $p * $b - $s * $q * $d), self::cxv($p * $a - $s * $q * $c, $p * $b - $s * $q * $d), self::cxv($a + $s * $c, $b + $s * $d), self::cxv($re, -$im), self::cxv($im, $re),
                self::cxv($p * $a + $s * $c, $p * $b + $s * $d), self::cxv($p * $a - $s * $q * $c, $p * $b + $s * $q * $d),
            ], ['op' => 'combine', 'z' => [$a, $b], 'w' => [$c, $d], 'times' => [$p, $s * $q]]);
        }
        if ($kind <= 3) {
            return self::valued('multiplying', "Multiply: ($z)($w)", self::cxv($a * $c - $b * $d, $a * $d + $b * $c), [
                self::cxv($a * $c + $b * $d, $a * $d + $b * $c), self::cxv($a * $c, $b * $d), self::cxv($a * $c - $b * $d, $a * $d - $b * $c), self::cxv($a * $c - $b * $d, -$a * $d - $b * $c), self::cxv($a * $c + $b * $d, $a * $d - $b * $c),
                self::cxv($a * $c, -$b * $d), self::cxv($a * $c - $b * $d, 0),
            ], ['op' => 'multiply', 'z' => [$a, $b], 'w' => [$c, $d]]);
        }
        if ($kind === 4) {
            return self::valued('squaring', "Simplify: ($z)²", self::cxv($a * $a - $b * $b, 2 * $a * $b), [
                self::cxv($a * $a + $b * $b, 0), self::cxv($a * $a - $b * $b, 0), self::cxv($a * $a + $b * $b, 2 * $a * $b), self::cxv($a * $a - $b * $b, $a * $b), self::cxv($a * $a, $b * $b), self::cxv($a * $a, -$b * $b),
                self::cxv($a * $a - $b * $b, -2 * $a * $b),
            ], ['op' => 'multiply', 'z' => [$a, $b], 'w' => [$a, $b]]);
        }
        if ($kind === 5) {
            return self::whole('a number times its conjugate', "Multiply: ($z)(" . self::cx($a, -$b) . ')', $a * $a + $b * $b, ['op' => 'multiply', 'z' => [$a, $b], 'w' => [$a, -$b]]);
        }
        if ($kind === 6) {
            if (self::r(1, 5) === 1) {
                $a = 0;
            }
            return self::valued($a === 0 ? 'the conjugate of a pure imaginary number' : 'the conjugate', 'What is the conjugate of ' . self::cx($a, $b) . '?', self::cxv($a, -$b),
                [self::cxv(-$a, $b), self::cxv(-$a, -$b), self::cxv($a, $b), self::cxv($b, $a), self::cxv($b, -$a), self::cxv(-$b, $a), self::cxv($b, $b), self::cxv(-$b, $b)], ['op' => 'conjugate', 'z' => [$a, $b]]);
        }
        if ($kind <= 8) {
            // Equal complex numbers: equal real parts and equal imaginary parts.
            [$x, $y] = [self::nz(-6, 6), self::nz(-6, 6)];
            $pair = static fn(int $x, int $y): string => 'x = ' . self::m($x) . ' and y = ' . self::m($y);
            if ($kind === 7) {
                [$p, $q, $r, $s] = [self::pick([1, 2, 3, -1, -2]), self::nz(-6, 6), self::pick([1, 2, 3, -1, -2]), self::nz(-6, 6)];
                [$e, $f] = [$p * $x + $q, $r * $y + $s];
                if ($e === 0 || $f === 0) {
                    return null;
                }
                $left = '(' . self::poly([$p, $q]) . ') + (' . self::poly([$r, $s], 'y') . ')i';
                return self::mc('equal complex numbers, one letter in each part', "x and y are real numbers. Find them:\n$left = " . self::cx($e, $f), $pair($x, $y),
                    [$pair($y, $x), $pair($x, -$y), $pair(-$x, $y), $pair($e, $f), $pair($x + 1, $y), $pair($x, $y + 1), $pair($x, $y - 1), $pair(-$x, -$y)], ['op' => 'equal', 'form' => 'separate', 'numbers' => [$p, $q, $r, $s], 'right' => [$e, $f], 'left' => $left]);
            }
            $p = self::pick([1, 2, 3]);
            [$e, $f] = [$p * $x - $y, $x + $y];
            if ($e === 0 || $f === 0) {
                return null;
            }
            $left = '(' . self::coef($p) . 'x − y) + (x + y)i';
            return self::mc('equal complex numbers, both letters in each part', "x and y are real numbers. Find them:\n$left = " . self::cx($e, $f), $pair($x, $y),
                [$pair($y, $x), $pair($x, -$y), $pair(-$x, $y), $pair($e, $f), $pair($x + 1, $y - 1), $pair($f, $e), $pair($x - 1, $y + 1), $pair(-$x, -$y)], ['op' => 'equal', 'form' => 'mixed', 'numbers' => [$p], 'right' => [$e, $f], 'left' => $left]);
        }
        if ($kind <= 10) {
            $quadrants = ['Quadrant I', 'Quadrant II', 'Quadrant III', 'Quadrant IV', 'On one of the axes'];
            $which = static fn(int $x, int $y): int => $x > 0 ? ($y > 0 ? 0 : 3) : ($y > 0 ? 1 : 2);
            [$how, $ask, $x, $y] = self::pick([
                ['a number', "In which quadrant of the complex plane is $z?", $a, $b],
                ['the conjugate', "z = $z. In which quadrant of the complex plane is the conjugate of z?", $a, -$b],
                ['the opposite', "z = $z. In which quadrant of the complex plane is −z?", -$a, -$b],
                ['i times a number', "z = $z. In which quadrant of the complex plane is i times z?", -$b, $a],
            ]);
            return self::fixed("the quadrant of $how", $ask, $quadrants, $which($x, $y), ['op' => 'quadrant', 'z' => [$a, $b], 'of' => $how]);
        }
        if ($kind === 11) {
            // The point a + bi is (a, b); a pure imaginary number is on the vertical axis.
            $zero = self::r(1, 4);
            if ($zero === 1) {
                $a = 0;
            } elseif ($zero === 2) {
                $b = 0;
            }
            $point = static fn(int $x, int $y): string => '(' . self::m($x) . ', ' . self::m($y) . ')';
            return self::mc($a === 0 || $b === 0 ? 'the point for a number on an axis' : 'the point for a number', 'The real axis is horizontal. Which point of the complex plane is the number ' . self::cx($a, $b) . '?', $point($a, $b),
                [$point($b, $a), $point($a, -$b), $point(-$a, $b), $point(-$b, $a), $point(-$a, -$b), $point($b, -$a), $point($a ?: $b, $b ?: $a), $point(-$b, -$a)], ['op' => 'point', 'z' => [$a, $b]]);
        }
        if ($kind === 12) {
            [$mirror, $re, $im] = self::pick([['reflected in the real axis', $a, -$b], ['reflected in the imaginary axis', -$a, $b], ['turned a half turn about the origin', -$a, -$b]]);
            return self::valued("a point $mirror", "In the complex plane, the point $z is $mirror. Which number is the new point?", self::cxv($re, $im),
                [self::cxv($a, -$b), self::cxv(-$a, $b), self::cxv(-$a, -$b), self::cxv($a, $b), self::cxv($b, $a), self::cxv(-$b, $a), self::cxv($b, -$a)], ['op' => 'move', 'z' => [$a, $b], 'how' => $mirror]);
        }
        // The real part, or the imaginary part (a real number: the coefficient of i), of a product.
        $real = self::r(1, 2) === 1;
        if (self::r(1, 3) === 1) {
            [$c, $d, $w] = [$a, $b, $z];
        }
        $expr = [$c, $d] === [$a, $b] ? "($z)²" : "($z)($w)";
        return self::whole(($real ? 'the real part' : 'the imaginary part') . ' of a product', 'What is the ' . ($real ? 'real' : 'imaginary') . " part of $expr?" . ($real ? '' : "\n(The imaginary part is a real number: type it without the i.)"),
            $real ? $a * $c - $b * $d : $a * $d + $b * $c, ['op' => $real ? 'real part' : 'imaginary part', 'z' => [$a, $b], 'w' => [$c, $d]]);
    }

    // ---- complex numbers: dividing and absolute value ---------------------------------------

    private static function gen_complex_divide(): ?array {
        $kind = self::r(1, 16);
        if ($kind === 16) {
            return self::bank('ha2_complex_divide');
        }
        $triples = [[3, 4, 5], [4, 3, 5], [5, 12, 13], [12, 5, 13], [8, 15, 17], [15, 8, 17], [6, 8, 10], [8, 6, 10], [7, 24, 25], [20, 21, 29], [9, 12, 15], [12, 9, 15]];
        $signed = static fn(int $n): int => self::pick([1, -1]) * $n;
        $isSquare = static fn(int $n): bool => (int)round(sqrt($n)) ** 2 === $n;
        if ($kind <= 3) {
            // (a + bi)/(c + di): multiply top and bottom by c − di.
            [$c, $d] = [self::nz(-4, 4), self::nz(-4, 4)];
            if ($kind === 1) {
                [$p, $q] = [self::nz(-4, 4), self::r(-4, 4)];
                [$a, $b] = [$p * $c - $q * $d, $p * $d + $q * $c];
            } else {
                [$a, $b] = [self::r(-6, 6), self::r(-6, 6)];
            }
            $n = $c * $c + $d * $d;
            if (($a === 0 && $b === 0) || abs($a) > 20 || abs($b) > 20 || [$a, $b] === [$c, $d] || [$a, $b] === [-$c, -$d]) {
                return null;
            }
            [$re, $im] = [$a * $c + $b * $d, $b * $c - $a * $d];
            $expr = self::over(self::cx($a, $b), self::cx($c, $d));
            return self::valued($re % $n === 0 && $im % $n === 0 ? 'a quotient that comes out whole' : 'a quotient with fractions', "Write in the form a + bi: $expr", self::cxv($re, $im, $n), [
                self::cxv($a * $c - $b * $d, $b * $c + $a * $d, $n), self::cxv($re, -$im, $n), self::cxv($re, $im, $c * $c - $d * $d), self::cxv($re, $im), self::cxv($a * $d, $b * $c, $c * $d), self::cxv(-$re, $im, $n), self::cxv($im, $re, $n),
            ], ['op' => 'divide', 'z' => [$a, $b], 'w' => [$c, $d]]);
        }
        if ($kind === 4) {
            // a/(bi) = −(a/b)i, because 1/i = −i.
            [$a, $b] = [self::nz(-12, 12), self::nz(-6, 6)];
            $expr = self::over(self::m($a), self::cx(0, $b));
            return self::valued('a number over an imaginary number', "Simplify: $expr", self::cxv(0, -$a, $b),
                [self::cxv(0, $a, $b), self::cxv($a, 0, $b), self::cxv(-$a, 0, $b), self::cxv(0, -$a * $b), self::cxv(0, $a * $b), self::cxv(0, -$b, $a), self::cxv(0, $b, $a)], ['op' => 'divide', 'z' => [$a, 0], 'w' => [0, $b]]);
        }
        [$a, $b] = [self::nz(-7, 7), self::nz(-7, 7)];
        $z = self::cx($a, $b);
        if ($kind === 5) {
            return self::valued('a complex number over i', "Write in the form a + bi: ($z)/i", self::cxv($b, -$a), [self::cxv(-$b, $a), self::cxv($a, $b), self::cxv(-$a, -$b), self::cxv($b, $a), self::cxv(-$b, -$a), self::cxv($a, -$b), self::cxv(-$a, $b)],
                ['op' => 'divide', 'z' => [$a, $b], 'w' => [0, 1]]);
        }
        if ($kind === 6) {
            $n = $a * $a + $b * $b;
            $ask = self::pick(["What is the reciprocal of $z?", "Write in the form a + bi: 1/($z)"]);
            return self::valued('the reciprocal', $ask, self::cxv($a, -$b, $n),
                [self::cxv($a, $b, $n), self::cxv($a, -$b, $a * $a - $b * $b), self::cxv($a, -$b), self::cxv($b, $a, $a * $b), self::cxv(-$a, -$b, $n), self::cxv(-$a, $b, $n), self::cxv($b, -$a, $n)], ['op' => 'divide', 'z' => [1, 0], 'w' => [$a, $b]]);
        }
        if ($kind === 7) {
            if (self::r(1, 5) === 1) {
                $n = self::r(2, 12);
                [$a, $b] = self::pick([[0, $signed($n)], [0, -$n], [-$n, 0]]);
                return self::whole('the absolute value of a number on an axis', 'Find |' . self::cx($a, $b) . '|.', $n, ['op' => 'modulus', 'z' => [$a, $b]]);
            }
            [$a, $b] = self::pick($triples);
            [$a, $b] = [$signed($a), $signed($b)];
            return self::whole('an absolute value that is a whole number', 'Find |' . self::cx($a, $b) . '|.', (int)round(sqrt($a * $a + $b * $b)), ['op' => 'modulus', 'z' => [$a, $b]]);
        }
        if ($kind === 8) {
            $n = $a * $a + $b * $b;
            if ($isSquare($n)) {
                return null;
            }
            return self::typed('an absolute value that is a radical', "Find |$z|, in simplest radical form.", sqrt($n), self::surd(1, 1, $n), ['op' => 'modulus', 'z' => [$a, $b]], ['√'], 'like 2√5');
        }
        if ($kind === 9) {
            [$a, $b, $c, $d] = [self::nz(-4, 4), self::nz(-4, 4), self::nz(-4, 4), self::nz(-4, 4)];
            $n = ($a * $a + $b * $b) * ($c * $c + $d * $d);
            return self::typed('the absolute value of a product', 'Find |(' . self::cx($a, $b) . ')(' . self::cx($c, $d) . ")|.\n(There is no need to multiply them out.)", sqrt($n), self::surd(1, 1, $n),
                ['op' => 'modulus of a product', 'z' => [$a, $b], 'w' => [$c, $d]], ['√'], 'like 5√2');
        }
        if ($kind === 10) {
            [$a, $b, $n] = [self::nz(-3, 3), self::nz(-3, 3), self::r(2, 4)];
            $norm = $a * $a + $b * $b;
            $show = $n % 2 === 0 ? (string)($norm ** intdiv($n, 2)) : self::surd($norm, 1, $norm);
            return self::typed('the absolute value of a power', 'Find |(' . self::cx($a, $b) . ')' . self::pw('', $n) . "|.\n(There is no need to multiply it out.)", $norm ** ($n / 2), $show,
                ['op' => 'modulus of a power', 'z' => [$a, $b], 'power' => $n], ['√'], 'like 5√5');
        }
        if ($kind === 11) {
            // |z/w| = |z|/|w|, with z = w times something, so that it comes out as a whole number or a simple radical.
            [$c, $d, $p, $q] = [self::nz(-3, 3), self::nz(-3, 3), self::nz(-3, 3), self::r(-3, 3)];
            [$a, $b] = [$p * $c - $q * $d, $p * $d + $q * $c];
            if ($a === 0 || $b === 0) {
                return null;
            }
            $n = $p * $p + $q * $q;
            return self::typed('the absolute value of a quotient', 'Find |' . self::over(self::cx($a, $b), self::cx($c, $d)) . "|.\n(There is no need to divide.)", sqrt($n), self::surd(1, 1, $n),
                ['op' => 'modulus of a quotient', 'z' => [$a, $b], 'w' => [$c, $d]], ['√'], 'like 2√5');
        }
        if ($kind <= 13) {
            // The distance between two points is the absolute value of their difference.
            [$dx, $dy] = $kind === 12 ? array_slice(self::pick($triples), 0, 2) : [self::r(1, 6), self::r(1, 6)];
            [$c, $d] = [$a + $signed($dx), $b + $signed($dy)];
            $n = $dx * $dx + $dy * $dy;
            $ask = 'In the complex plane, how far apart are the points ' . self::cx($a, $b) . ' and ' . self::cx($c, $d) . '?';
            $given = ['op' => 'distance', 'z' => [$a, $b], 'w' => [$c, $d]];
            if ($isSquare($n)) {
                return self::whole('a distance that is a whole number', $ask, (int)round(sqrt($n)), $given);
            }
            return self::typed('a distance that is a radical', "$ask (Simplest radical form.)", sqrt($n), self::surd(1, 1, $n), $given, ['√'], 'like 2√5');
        }
        if ($kind === 14) {
            // z times its conjugate is |z|².
            $n = self::pick([2, 3, 5, 6, 7, 8, 10, 12, 13, 18, 20, 4, 9, 16, 25, 36, 49]);
            $size = self::surd(1, 1, $n);
            if (self::r(1, 2) === 1) {
                return self::whole('z times its conjugate, from its absolute value', "|z| = $size. What is z times its conjugate?", $n, ['op' => 'norm', 'modulus' => $size]);
            }
            return self::typed('the absolute value, from z times its conjugate', "z times its conjugate is $n. What is |z|?" . ($isSquare($n) ? '' : ' (Simplest radical form.)'), sqrt($n), $size, ['op' => 'norm', 'product' => $n], ['√'], 'like 2√5');
        }
        [$a, $b, $c] = self::pick($triples);
        $a = $signed($a);
        return self::whole('the missing part, from the absolute value', 'b is a positive real number, and |' . self::m($a) . " + bi| = $c. What is b?", $b, ['op' => 'missing part', 'real' => $a, 'modulus' => $c]);
    }
}
