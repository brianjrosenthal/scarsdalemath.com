<?php
declare(strict_types=1);

/**
 * Unit 10 of "Hard Algebra II" (HardAlgebra2Puzzles): the trig identities
 * (fundamental, proofs, cofunctions and even/odd, sum and difference,
 * double angle, half angle) and complex numbers in trig form (r cis θ,
 * products and quotients, De Moivre's Theorem, all the roots of a number).
 *
 * Angles are in degrees ("30°") unless π is written. A complex number with
 * a root in it is written "−3√3 + 3i", "1 + i√3", "1/2 + (√3/2)i" (rect()),
 * and one in trig form "2 cis 150°", "(1/8) cis 60°", "cis 40°" (cis()).
 *
 * 'given' holds, for the tests: 'expr' (what a simplified answer must be
 * identically equal to, or the number asked for, written as on the page),
 * 'var' (its letter), and otherwise the numbers a problem was made from,
 * under the names its test reads.
 */
final class HardAlgebra2Identities {
    use HardAlgebra2Core;

    public const UNIT = 'identities';

    public const SKILLS = [
        'ha2_fundamental_identities' => ['title' => 'The fundamental identities',
            'trick' => 'Reciprocal: csc = 1/sin, sec = 1/cos, cot = 1/tan. Quotient: tan = sin/cos, cot = cos/sin. Pythagorean: sin²x + cos²x = 1, 1 + tan²x = sec²x, 1 + cot²x = csc²x, and each one rearranged (1 − cos²x = sin²x, sec²x − 1 = tan²x, csc²x − cot²x = 1). When nothing else shows, write everything in sines and cosines.'],
        'ha2_identity_proofs' => ['title' => 'Proving identities',
            'trick' => 'An identity is true for EVERY x where both sides are defined; one value where the sides differ shows that an equation is not one. To prove one, change ONE side step by step into the other: do not move terms across the equals sign. Useful moves: sines and cosines, a common denominator, factoring, and multiplying top and bottom by a conjugate (1 + sin x for 1 − sin x) to make 1 − sin²x = cos²x.'],
        'ha2_cofunction_even_odd' => ['title' => 'Even and odd, cofunctions and shifts',
            'trick' => 'Cosine and secant are EVEN: cos(−x) = cos x. The other four are ODD: sin(−x) = −sin x, tan(−x) = −tan x. Cofunctions of complementary angles are equal: sin(90° − x) = cos x, tan(90° − x) = cot x, sec(90° − x) = csc x. With 180° or 360° the function keeps its name and you only find the sign (sin(180° − x) = sin x, cos(180° − x) = −cos x); with 90° or 270° it changes to the cofunction.'],
        'ha2_sum_difference' => ['title' => 'Sum and difference formulas',
            'trick' => 'sin(A ± B) = sin A cos B ± cos A sin B: the sign stays. cos(A ± B) = cos A cos B ∓ sin A sin B: the sign CHANGES, so cos(A + B) has a minus. tan(A ± B) = (tan A ± tan B)/(1 ∓ tan A tan B). 15° = 45° − 30° and 75° = 45° + 30°: sin 75° = (√6 + √2)/4, sin 15° = (√6 − √2)/4.'],
        'ha2_double_angle' => ['title' => 'Double-angle formulas',
            'trick' => 'sin 2θ = 2 sin θ cos θ. cos 2θ = cos²θ − sin²θ = 2cos²θ − 1 = 1 − 2sin²θ. tan 2θ = 2 tan θ/(1 − tan²θ). In an equation, choose the form of cos 2θ that matches the other function, get 0 on one side and FACTOR: never divide by sin θ or cos θ, which loses solutions.'],
        'ha2_half_angle' => ['title' => 'Half-angle formulas',
            'trick' => 'sin(θ/2) = ±√((1 − cos θ)/2) and cos(θ/2) = ±√((1 + cos θ)/2): minus goes with sine. The sign comes from the quadrant of θ/2, not of θ: if θ is in quadrant III or IV, θ/2 is in quadrant II. tan(θ/2) = sin θ/(1 + cos θ) = (1 − cos θ)/sin θ, with no ± to choose. Power reducing: sin²x = (1 − cos 2x)/2, cos²x = (1 + cos 2x)/2.'],
        'ha2_cis_form' => ['title' => 'Trig form: r cis θ',
            'trick' => 'r cis θ means r(cos θ + i sin θ). For a + bi: r = √(a² + b²), and θ is found from the QUADRANT the point (a, b) is in, not from tan⁻¹(b/a) alone. Back again: a = r cos θ, b = r sin θ. The conjugate is r cis(−θ); the negative is r cis(θ + 180°); adding 360° changes nothing.'],
        'ha2_cis_multiply' => ['title' => 'Products and quotients in trig form',
            'trick' => 'To multiply: MULTIPLY the moduli and ADD the arguments. To divide: DIVIDE the moduli and SUBTRACT the arguments. Then bring the argument back to between 0° and 360°. 1/(r cis θ) = (1/r) cis(−θ). Multiplying by i (which is cis 90°) turns a number 90° counterclockwise.'],
        'ha2_demoivre' => ['title' => "De Moivre's Theorem",
            'trick' => '(r cis θ)ⁿ = rⁿ cis(nθ): raise the modulus to the power and MULTIPLY the argument by n, then reduce the argument. For a power of a + bi, change it to trig form first. It works for negative n too. A number is real when its argument is a multiple of 180°, and purely imaginary when it is 90° or 270°.'],
        'ha2_complex_roots' => ['title' => 'All the roots of a complex number',
            'trick' => 'r cis θ has exactly n different n-th roots: each has modulus the n-th root of r, and their arguments are (θ + 360°k)/n for k = 0, 1, ..., n − 1. So divide θ by n for the first, then keep adding 360°/n. They are the corners of a regular n-sided polygon centred at 0, and they add up to 0.'],
    ];

    public const LESSONS = [
        'ha2_fundamental_identities' => [
            ['Simplify sec x − cos x', ['Write it in sines and cosines: 1/cos x − cos x.', 'Common denominator: (1 − cos²x)/cos x = sin²x/cos x.', 'Split it: sin x · (sin x/cos x).'], 'sin x tan x'],
            ['Simplify 1/(1 − sin x) + 1/(1 + sin x)', ['The common denominator is (1 − sin x)(1 + sin x) = 1 − sin²x = cos²x.', 'Numerator: (1 + sin x) + (1 − sin x) = 2.', '2/cos²x.'], '2 sec²x'],
            ['Simplify (sec²x − 1)/sec²x', ['sec²x − 1 = tan²x.', 'tan²x/sec²x = (sin²x/cos²x) · cos²x.'], 'sin²x'],
            ['Simplify sin⁴x − cos⁴x', ['A difference of squares: (sin²x − cos²x)(sin²x + cos²x).', 'The second factor is 1.'], 'sin²x − cos²x'],
        ],
        'ha2_identity_proofs' => [
            ['Prove: cos x/(1 − sin x) = sec x + tan x', ['Work on the left side only. Multiply top and bottom by the conjugate, 1 + sin x.', 'cos x(1 + sin x)/(1 − sin²x) = cos x(1 + sin x)/cos²x.', 'Cancel cos x: (1 + sin x)/cos x = 1/cos x + sin x/cos x.'], 'sec x + tan x, which is the right side'],
            ['Is sin x + cos x = 1 an identity?', ['It is true at x = 0° (0 + 1) and at x = 90° (1 + 0).', 'But at x = 180° the left side is 0 + (−1) = −1.', 'One value where both sides are defined and differ is enough.'], 'No: it is a conditional equation'],
            ['Prove: tan x + cot x = sec x csc x', ['Sines and cosines: sin x/cos x + cos x/sin x.', 'Common denominator: (sin²x + cos²x)/(sin x cos x) = 1/(sin x cos x).'], '(1/cos x)(1/sin x) = sec x csc x'],
        ],
        'ha2_cofunction_even_odd' => [
            ['Simplify cos(180° − x)', ['cos 180° cos x + sin 180° sin x = (−1)cos x + 0.', 'Or: 180° − x is the mirror image of x in the y-axis, so the cosine changes sign and the sine does not.'], '−cos x'],
            ['If sin 20° = k, find cos 110°', ['cos 110° = cos(90° + 20°) = −sin 20°.', 'Check the sign: 110° is in quadrant II, where cosine is negative.'], '−k'],
            ['Find the acute angle x with sin(2x) = cos(x + 30°)', ['Cofunctions are equal when the angles add up to 90°.', '2x + x + 30° = 90°, so 3x = 60°.'], 'x = 20°'],
            ['Is f(x) = x sin x even, odd or neither?', ['f(−x) = (−x) sin(−x) = (−x)(−sin x) = x sin x.', 'So f(−x) = f(x).'], 'Even (odd × odd is even)'],
        ],
        'ha2_sum_difference' => [
            ['Find cos 75° exactly', ['cos(45° + 30°) = cos 45° cos 30° − sin 45° sin 30°. MINUS for a sum.', '(√2/2)(√3/2) − (√2/2)(1/2).'], '(√6 − √2)/4'],
            ['Find tan 75° exactly', ['tan(45° + 30°) = (1 + √3/3)/(1 − √3/3) = (3 + √3)/(3 − √3).', 'Multiply top and bottom by 3 + √3: (12 + 6√3)/6.'], '2 + √3'],
            ['sin A = 3/5 with A in quadrant II, and cos B = 5/13 with B in quadrant I. Find sin(A + B)', ['cos A = −4/5 (quadrant II) and sin B = 12/13.', 'sin A cos B + cos A sin B = (3/5)(5/13) + (−4/5)(12/13) = 15/65 − 48/65.'], '−33/65'],
            ['Simplify sin 50° cos 10° + cos 50° sin 10°', ['This is the expansion of sin(50° + 10°).'], 'sin 60° = √3/2'],
        ],
        'ha2_double_angle' => [
            ['sin θ = 3/5 and θ is in quadrant II. Find sin 2θ and cos 2θ', ['cos θ = −4/5 in quadrant II.', 'sin 2θ = 2 sin θ cos θ = 2(3/5)(−4/5).', 'cos 2θ = 1 − 2 sin²θ = 1 − 18/25.'], 'sin 2θ = −24/25 and cos 2θ = 7/25 (so 2θ is in quadrant IV)'],
            ['Find 1 − 2 sin² 75°', ['It is cos(2 · 75°) = cos 150°.'], '−√3/2'],
            ['Solve sin 2θ = sin θ for 0° ≤ θ < 360°', ['2 sin θ cos θ − sin θ = 0. Do NOT divide by sin θ: factor.', 'sin θ(2 cos θ − 1) = 0, so sin θ = 0 or cos θ = 1/2.'], 'θ = 0°, 60°, 180°, 300°'],
            ['Solve cos 2θ = sin θ for 0° ≤ θ < 360°', ['Use the form with sines: 1 − 2 sin²θ = sin θ.', '2 sin²θ + sin θ − 1 = 0, so (2 sin θ − 1)(sin θ + 1) = 0.', 'sin θ = 1/2 or sin θ = −1.'], 'θ = 30°, 150°, 270°'],
        ],
        'ha2_half_angle' => [
            ['cos θ = −7/25 and 180° < θ < 270°. Find cos(θ/2)', ['90° < θ/2 < 135°: quadrant II, so cos(θ/2) is NEGATIVE.', 'cos(θ/2) = −√((1 + cos θ)/2) = −√((18/25)/2) = −√(9/25).'], '−3/5'],
            ['Find sin 15° with a half-angle formula', ['sin 15° = +√((1 − cos 30°)/2) = √((1 − √3/2)/2).', 'That is √((2 − √3)/4).'], '√(2 − √3)/2'],
            ['Find tan 22.5°', ['tan(θ/2) = (1 − cos θ)/sin θ with θ = 45°.', '(1 − √2/2)/(√2/2) = (2 − √2)/√2.'], '√2 − 1'],
        ],
        'ha2_cis_form' => [
            ['Write −√3 + i in trig form', ['r = √(3 + 1) = 2.', 'The point (−√3, 1) is in quadrant II with reference angle 30°, so θ = 150°. (tan⁻¹ alone would give −30°: check the quadrant.)'], '2 cis 150°'],
            ['Write 6 cis 150° in the form a + bi', ['6(cos 150° + i sin 150°) = 6(−√3/2) + 6(1/2)i.'], '−3√3 + 3i'],
            ['Write −2i in trig form', ['It is 2 units from 0, straight down the imaginary axis.'], '2 cis 270°'],
            ['z = 5 cis 40°. Write its conjugate and −z in trig form', ['The conjugate is the mirror image in the real axis: the angle changes sign, and −40° is the same as 320°.', '−z is z turned half way round: add 180°.'], 'conjugate: 5 cis 320°; −z: 5 cis 220°'],
        ],
        'ha2_cis_multiply' => [
            ['(4 cis 200°)(3 cis 250°)', ['Multiply the moduli: 12. Add the arguments: 450°.', 'Reduce: 450° − 360° = 90°.'], '12 cis 90° = 12i'],
            ['(8 cis 50°) ÷ (2 cis 170°)', ['Divide the moduli: 4. Subtract the arguments: −120°.', 'Add 360°.'], '4 cis 240° = −2 − 2i√3'],
            ['1/(2 cis 30°)', ['1 is 1 cis 0°. Modulus 1/2, argument 0° − 30° = −30°, which is 330°.'], '(1/2) cis 330°'],
        ],
        'ha2_demoivre' => [
            ['(1 + i)⁸', ['1 + i = √2 cis 45°.', '(√2)⁸ = 16 and 8 · 45° = 360°, which is 0°.'], '16'],
            ['(√3 + i)⁶', ['√3 + i = 2 cis 30°.', '2⁶ = 64 and 6 · 30° = 180°.'], '−64'],
            ['(2 cis 100°)⁻³', ['Modulus: 2⁻³ = 1/8. Argument: −300°, which is 60°.'], '(1/8) cis 60°'],
            ['Find the smallest positive n for which (cis 40°)ⁿ is real', ['The argument 40n must be a multiple of 180°.', '40n = 180 has no whole solution; 40n = 360 at n = 9.'], 'n = 9'],
        ],
        'ha2_complex_roots' => [
            ['Find the cube roots of 8i', ['8i = 8 cis 90°. Each root has modulus ∛8 = 2.', 'Arguments: (90° + 360°k)/3 = 30°, 150°, 270°.'], '2 cis 30° = √3 + i, 2 cis 150° = −√3 + i, 2 cis 270° = −2i'],
            ['Solve x⁴ = −16', ['−16 = 16 cis 180°. Modulus: 2. Arguments: 45°, then every 90°.', '2 cis 45°, 2 cis 135°, 2 cis 225°, 2 cis 315°.'], '√2 + i√2, −√2 + i√2, −√2 − i√2, √2 − i√2'],
            ['Find the square roots of i', ['i = cis 90°. Arguments: 45° and 45° + 180° = 225°.'], '√2/2 + (√2/2)i and −√2/2 − (√2/2)i'],
        ],
    ];

    /** Written by hand, about how a proof is done: nothing checks these. */
    public const BANKS = [
        'ha2_identity_proofs' => [
            ['In a formal proof of an identity, the way it is graded in class, which method is right?', 'Change one side, step by step, until it is the other side',
                ['Check that it is true for x = 0°, 30°, 45°, 60° and 90°', 'Move every term to one side and cancel across the equals sign', 'Square both sides and simplify until you reach 1 = 1', 'Graph both sides and see that the graphs look the same', 'Multiply both sides by the denominators and simplify until you reach 0 = 0']],
            ['How do you show that an equation is NOT an identity?', 'Find one value of x where both sides are defined and are not equal',
                ['Find one value of x where both sides are equal', 'Show that the two sides are written with different functions', 'Show that it is false for every value of x', 'Find a value of x where both sides are undefined', 'Show that it has more than one solution']],
            ["A proof:\n1. (1 − cos x)(1 + cos x) = 1 − cos²x\n2. = sin²x\nWhat justifies line 2?", 'The Pythagorean identity sin²x + cos²x = 1',
                ['A reciprocal identity', 'A quotient identity', 'A cofunction identity', 'A double-angle formula', 'Cosine is an even function']],
            ["A proof:\n1. sec x − cos x = 1/cos x − cos x\n2. = (1 − cos²x)/cos x\n3. = sin²x/cos x\n4. = sin x tan x\nWhat justifies line 1?", 'A reciprocal identity: sec x = 1/cos x',
                ['A quotient identity: tan x = sin x/cos x', 'The Pythagorean identity sin²x + cos²x = 1', 'A common denominator', 'A cofunction identity', 'Factoring']],
            ["A proof:\n1. sec x − cos x = 1/cos x − cos x\n2. = (1 − cos²x)/cos x\n3. = sin²x/cos x\n4. = sin x tan x\nWhat is done in line 2?", 'The two terms are put over the common denominator cos x',
                ['The Pythagorean identity is used', 'Both sides are multiplied by cos x', 'A reciprocal identity is used', 'The fraction is multiplied by its conjugate', 'cos x is cancelled']],
            ["A proof:\n1. sec x − cos x = 1/cos x − cos x\n2. = (1 − cos²x)/cos x\n3. = sin²x/cos x\n4. = sin x tan x\nWhat justifies line 4?", 'A quotient identity: sin x/cos x = tan x',
                ['A reciprocal identity: 1/cos x = sec x', 'The Pythagorean identity sin²x + cos²x = 1', 'A common denominator', 'A double-angle formula', 'Sine is an odd function']],
            ['A student "proves" an identity by squaring both sides and reaching a true statement. Why is that not a proof?', 'Two different numbers can have the same square, as −1 and 1 do',
                ['Squaring changes the domain of the sine', 'Only the left side may be squared', 'It is a proof: nothing is wrong', 'After squaring, sin²x + cos²x = 1 can no longer be used', 'Squaring is only allowed for acute angles']],
            ['An identity mixes tan, cot, sec and csc and no step is obvious. What is usually the best first move?', 'Write everything in terms of sin and cos',
                ['Square both sides', 'Put in x = 45° to check it', 'Move everything to the left side', 'Replace every function by its cofunction', 'Divide both sides by cos x']],
            ['sin x/(1 − cos x) is multiplied, top and bottom, by 1 + cos x. Why does that help?', 'The denominator becomes 1 − cos²x, which is the single term sin²x',
                ['The denominator becomes 1 + cos²x', 'The numerator becomes 1', 'The denominator becomes (1 − cos x)², a perfect square', 'The fraction changes value, so that it matches the other side', 'The denominator becomes cos²x']],
            ['An equation is true for x = 0°, 30°, 45°, 60°, 90° and 180°. What does that prove?', 'Nothing about whether it is an identity: it could still fail somewhere else',
                ['It is an identity', 'It is an identity for angles from 0° to 180°', 'It is an identity in quadrants I and II', 'It is not an identity', 'It is an identity for the special angles, which is all that is needed']],
            ['A student writes (sin x + cos x)² = sin²x + cos²x = 1. What is the mistake?', 'The middle term 2 sin x cos x of the square was left out',
                ['sin²x + cos²x is not 1', 'The square of a sum cannot be multiplied out', 'The Pythagorean identity only works for acute angles', 'There is no mistake', 'sin x + cos x is already equal to 1']],
        ],
    ];

    // ---- helpers of this unit ---------------------------------------------------------

    /** Mathematics written with x, with another letter (θ) in its place. No function's name has an x in it. */
    private static function sub(string $text, string $v): string {
        return $v === 'x' ? $text : str_replace('x', $v, $text);
    }

    /** @param string[] $texts @return string[] */
    private static function subAll(array $texts, string $v): array {
        return array_map(static fn(string $t): string => self::sub($t, $v), $texts);
    }

    /** "Simplify: …" (or another lead) with five expressions to choose from; 'expr' is what the answer must be identically equal to. */
    private static function simp(string $kind, string $expr, string $right, array $wrong, string $v = 'x', string $lead = 'Simplify:'): ?array {
        $expr = self::sub($expr, $v);
        return self::mc($kind, $lead . (str_ends_with($lead, "\n") ? '' : ' ') . $expr, self::sub($right, $v), self::subAll($wrong, $v), ['expr' => $expr, 'var' => $v]);
    }

    private static function mod360(int $d): int {
        return (($d % 360) + 360) % 360;
    }

    /** An angle in degrees: "30°", "−45°", "22.5°". */
    private static function dg($d): string {
        return self::m($d) . '°';
    }

    /** The sine of a multiple of 30° or 45°, as [num, den, rad] for surd(): √3/2 is [1, 2, 3]. */
    private static function sinT(int $d): array {
        $d = self::mod360($d);
        $ref = $d % 180 > 90 ? 180 - $d % 180 : $d % 180;
        $t = [0 => [0, 1, 1], 30 => [1, 2, 1], 45 => [1, 2, 2], 60 => [1, 2, 3], 90 => [1, 1, 1]][$ref];
        return [$d > 180 ? -$t[0] : $t[0], $t[1], $t[2]];
    }

    private static function cosT(int $d): array {
        return self::sinT($d + 90);
    }

    /** The tangent of such an angle; null where it has none. */
    private static function tanT(int $d): ?array {
        [$s, $c] = [self::sinT($d), self::cosT($d)];
        return $c[0] === 0 ? null : [$s[0] * $c[1], $s[1] * $c[0] * $c[2], $s[2] * $c[2]];
    }

    /** sin, cos or tan of such an angle. */
    private static function trigT(string $f, int $d): ?array {
        return $f === 'sin' ? self::sinT($d) : ($f === 'cos' ? self::cosT($d) : self::tanT($d));
    }

    /** What [num, den, rad] is worth. */
    private static function valT(array $t): float {
        return $t[0] / $t[1] * sqrt($t[2]);
    }

    /** [num, den, rad] with the squares taken out of the root and in lowest terms. */
    private static function norm(array $t): array {
        [$n, $d, $rad] = $t;
        for ($p = 2; $p * $p <= $rad; $p++) {
            while ($rad % ($p * $p) === 0) {
                $rad = intdiv($rad, $p * $p);
                $n *= $p;
            }
        }
        if ($n === 0) {
            return [0, 1, 1];
        }
        if ($d < 0) {
            [$n, $d] = [-$n, -$d];
        }
        $g = self::gcd($n, $d);
        return [intdiv($n, $g), intdiv($d, $g), $rad];
    }

    /** A complex number from its two parts, each [num, den, rad]: "−3√3 + 3i", "1 + i√3", "1/2 + (√3/2)i", "−2i", "−5". */
    private static function rect(array $re, array $im): string {
        [$re, $im] = [self::norm($re), self::norm($im)];
        if ($im[0] === 0) {
            return self::surd(...$re);
        }
        $n = abs($im[0]);
        if ($im[1] > 1) {
            $i = '(' . self::surd($n, $im[1], $im[2]) . ')i';
        } else {
            $i = ($n === 1 ? '' : (string)$n) . 'i' . ($im[2] > 1 ? '√' . $im[2] : '');
        }
        if ($re[0] === 0) {
            return ($im[0] < 0 ? '−' : '') . $i;
        }
        return self::surd(...$re) . ($im[0] < 0 ? ' − ' : ' + ') . $i;
    }

    /** A modulus [n, rad, den] (n√rad/den; rad and den may be left out) as [num, den, rad]. */
    private static function modT(array $r): array {
        return [$r[0], $r[2] ?? 1, $r[1] ?? 1];
    }

    /** The modulus $r at $d degrees (a multiple of 30 or 45), in the form a + bi. */
    private static function pol(array $r, int $d): string {
        [$m, $c, $s] = [self::modT($r), self::cosT($d), self::sinT($d)];
        return self::rect([$m[0] * $c[0], $m[1] * $c[1], $m[2] * $c[2]], [$m[0] * $s[0], $m[1] * $s[1], $m[2] * $s[2]]);
    }

    /** "2 cis 150°", "cis 40°", "2√2 cis 75°", "(1/8) cis 60°". */
    private static function cis(array $r, $d): string {
        $m = self::surd(...self::modT($r));
        $m = str_contains($m, '/') ? "($m)" : $m;
        return ($m === '1' ? '' : $m . ' ') . ($d < 0 ? 'cis(' . self::dg($d) . ')' : 'cis ' . self::dg($d));
    }

    /** What tells two complex numbers apart: the point, from a modulus and an angle in degrees. */
    private static function ck(float $r, float $d): array {
        return [round($r * cos(deg2rad($d)), 5) + 0.0, round($r * sin(deg2rad($d)), 5) + 0.0];
    }

    private static function ckOf(array $r, $d): array {
        return self::ck(self::valT(self::modT($r)), (float)$d);
    }

    /** The modulus [n, rad] to a whole power. */
    private static function rpow(array $r, int $k): array {
        $rad = $r[1] ?? 1;
        return [$r[0] ** $k * $rad ** intdiv($k, 2), $k % 2 === 1 ? $rad : 1];
    }

    /** A right triangle with whole sides: [leg, leg, hypotenuse], the legs either way round. */
    private static function triple(): array {
        [$a, $b, $c] = self::pick([[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25]]);
        return self::r(1, 2) === 1 ? [$a, $b, $c] : [$b, $a, $c];
    }

    /** The sign of the cosine (0) or the sine (1) in a quadrant. */
    private static function signIn(int $quadrant, int $which): int {
        return [1 => [1, 1], 2 => [-1, 1], 3 => [-1, -1], 4 => [1, -1]][$quadrant][$which];
    }

    private static function quadrantName(int $q): string {
        return 'quadrant ' . ['I', 'II', 'III', 'IV'][$q - 1];
    }

    // ---- the fundamental identities ---------------------------------------------------

    /** Each function as a power of sin x and a power of cos x. */
    private const FN = ['sin x' => [1, 0], 'cos x' => [0, 1], 'tan x' => [1, -1], 'cot x' => [-1, 1], 'sec x' => [0, -1], 'csc x' => [-1, 0]];

    /** The powers of sin x and cos x that have a short name. */
    private const NAMED = ['0,0' => '1', '1,0' => 'sin x', '0,1' => 'cos x', '1,-1' => 'tan x', '-1,1' => 'cot x', '0,-1' => 'sec x', '-1,0' => 'csc x', '2,0' => 'sin²x', '0,2' => 'cos²x',
                           '2,-2' => 'tan²x', '-2,2' => 'cot²x', '0,-2' => 'sec²x', '-2,0' => 'csc²x', '1,1' => 'sin x cos x', '-1,-1' => 'sec x csc x'];

    /** The Pythagorean identities rearranged: [first term, sign, second term, the powers of sin and cos it is equal to]. */
    private const PYTH = [['1', '−', 'cos²x', [2, 0]], ['1', '−', 'sin²x', [0, 2]], ['sec²x', '−', '1', [2, -2]], ['csc²x', '−', '1', [-2, 2]], ['1', '+', 'tan²x', [0, -2]], ['1', '+', 'cot²x', [-2, 0]]];

    /** Harder ones: [kind, the expression, what it simplifies to, wrong answers (no two equal in value)]. */
    private const FUNDAMENTAL = [
        ['difference to a product', 'sec x − cos x', 'sin x tan x', ['sin x cot x', 'cos x tan x', 'sin²x', 'tan x', 'sec x tan x', 'cos x cot x']],
        ['difference to a product', 'csc x − sin x', 'cos x cot x', ['sin x tan x', 'cos x tan x', 'cos²x', 'cot x', 'csc x cot x', 'sin x cot x']],
        ['sum to a product', 'tan x + cot x', 'sec x csc x', ['1', 'sin x cos x', 'sec x + csc x', '2', 'sec²x', 'csc²x']],
        ['sum to a product', 'sin x/csc x + cos x/sec x', '1', ['sin x cos x', '2', 'sec x csc x', 'sin x + cos x', '2 sin x cos x', '0']],
        ['adding fractions', '1/(1 − sin x) + 1/(1 + sin x)', '2 sec²x', ['2 csc²x', '2 cos²x', 'sec²x', '2', '2 sec x', '2/(1 + sin²x)']],
        ['adding fractions', '1/(1 − cos x) + 1/(1 + cos x)', '2 csc²x', ['2 sec²x', '2 sin²x', 'csc²x', '2', '2 csc x', '2/(1 + cos²x)']],
        ['adding fractions', 'cos x/(1 + sin x) + tan x', 'sec x', ['csc x', 'cos x', '1', 'sec x + tan x', 'tan x', '2 tan x']],
        ['adding fractions', 'sin x/(1 + cos x) + cot x', 'csc x', ['sec x', 'sin x', '1', 'csc x + cot x', 'cot x', '2 cot x']],
        ['square of a sum', '(sin x + cos x)²', '1 + 2 sin x cos x', ['1', '1 + sin x cos x', '2 sin x cos x', '1 − 2 sin x cos x', '2', 'sin x + cos x']],
        ['square of a sum', '(sin x − cos x)²', '1 − 2 sin x cos x', ['1', '1 − sin x cos x', '−2 sin x cos x', '1 + 2 sin x cos x', '0', 'sin²x − cos²x']],
        ['square of a sum', '(sin x + cos x)² + (sin x − cos x)²', '2', ['1', '0', '2 sin x cos x', '4 sin x cos x', '2 + 4 sin x cos x', '4']],
        ['difference of squares', 'sin⁴x − cos⁴x', 'sin²x − cos²x', ['cos²x − sin²x', '1', '(sin²x − cos²x)²', '2 sin²x', 'sin x − cos x', '0']],
        ['difference of squares', '(1 − sin x)(1 + sin x)', 'cos²x', ['sin²x', '−cos²x', '1 − sin x', '1', 'sec²x', '1 + sin²x']],
        ['difference of squares', '(sec x − 1)(sec x + 1)', 'tan²x', ['cot²x', 'sec²x', '1', '−tan²x', 'csc²x', 'cos²x']],
        ['difference of squares', '(csc x − cot x)(csc x + cot x)', '1', ['−1', '0', 'csc²x', 'tan²x', 'cot²x', '2 csc x']],
        ['cancelling a factor', 'sin²x/(1 − cos x)', '1 + cos x', ['1 − cos x', 'sin x', '1 + sin x', 'cos x', '−1 − cos x', 'csc x']],
        ['cancelling a factor', 'cos²x/(1 + sin x)', '1 − sin x', ['1 + sin x', 'cos x', '1 − cos x', 'sin x', 'sec x', 'sin x − 1']],
    ];

    private static function gen_fundamental_identities(): ?array {
        $v = self::pick(['x', 'x', 'θ']);
        $kind = self::r(1, 10);
        $pool = array_values(self::NAMED);
        if ($kind <= 2) {
            // A product or a quotient of the six functions: count the sines and the cosines.
            $fs = array_slice(self::shuffled(array_keys(self::FN)), 0, self::r(2, 3));
            $quotient = count($fs) === 2 && self::r(1, 2) === 1;
            [$a, $b] = [0, 0];
            foreach ($fs as $i => $f) {
                $times = $quotient && $i === 1 ? -1 : 1;
                [$a, $b] = [$a + $times * self::FN[$f][0], $b + $times * self::FN[$f][1]];
            }
            $right = self::NAMED["$a,$b"] ?? null;
            if ($right === null) {
                return null;
            }
            $expr = self::sub(implode($quotient ? '/' : ' · ', $fs), $v);
            $must = array_values(array_filter([self::NAMED[(-$a) . ',' . (-$b)] ?? null, self::NAMED["$b,$a"] ?? null]));
            return self::mcFirst($quotient ? 'quotient of two functions' : 'product of ' . count($fs) . ' functions', "Simplify: $expr", self::sub($right, $v), self::subAll($must, $v), self::subAll($pool, $v), ['expr' => $expr, 'var' => $v]);
        }
        if ($kind <= 4) {
            $k = self::r(2, 7);
            if ($kind === 3) {
                // k − k cos²x = k sin²x, and the five others.
                [$first, $sign, $second, $powers] = self::pick(self::PYTH);
                $term = static fn(string $t): string => $t === '1' ? (string)$k : "$k $t";
                $name = static fn(int $a, int $b): string => self::NAMED["$a,$b"];
                [$a, $b] = $powers;
                return self::simp('Pythagorean, rearranged', $term($first) . " $sign " . $term($second), $k . ' ' . $name($a, $b),
                    ["−$k " . $name($a, $b), $k . ' ' . $name($b, $a), (string)$k, $k . ' ' . $name(intdiv($a, 2), intdiv($b, 2)), $k . ' ' . $name(-$a, -$b), $name($a, $b), '0'], $v);
            }
            // A number in disguise.
            [$f, $sign, $g, $value] = self::pick([['sin²x', '+', 'cos²x', 1], ['sec²x', '−', 'tan²x', 1], ['csc²x', '−', 'cot²x', 1], ['tan²x', '−', 'sec²x', -1], ['cot²x', '−', 'csc²x', -1], ['cos²x', '+', 'sin²x', 1]]);
            $c = self::r(0, 1) * self::nz(-6, 6);
            $expr = self::sub("$k $f $sign $k $g" . ($c === 0 ? '' : ($c < 0 ? ' − ' : ' + ') . abs($c)), $v);
            return self::whole('a number in disguise', "For every $v where it is defined, $expr is equal to what number?", $k * $value + $c, ['expr' => $expr, 'var' => $v]);
        }
        if ($kind <= 6) {
            // A Pythagorean form, times or divided by a function or its square.
            [$first, $sign, $second, $powers] = self::pick(self::PYTH);
            $f = self::pick(array_keys(self::FN));
            $squared = self::r(1, 2) === 1;
            $divide = self::r(1, 2) === 1;
            $times = ($divide ? -1 : 1) * ($squared ? 2 : 1);
            [$a, $b] = [$powers[0] + $times * self::FN[$f][0], $powers[1] + $times * self::FN[$f][1]];
            $right = self::NAMED["$a,$b"] ?? null;
            if ($right === null) {
                return null;
            }
            $fText = $squared ? str_replace(' x', '²x', $f) : $f;
            $expr = "($first $sign $second)" . ($divide ? '/' : '') . $fText;
            // The mistakes: the wrong Pythagorean identity (sin for cos), and the function upside down.
            $must = array_values(array_filter([self::NAMED[($powers[1] + $times * self::FN[$f][0]) . ',' . ($powers[0] + $times * self::FN[$f][1])] ?? null,
                self::NAMED[($powers[0] - $times * self::FN[$f][0]) . ',' . ($powers[1] - $times * self::FN[$f][1])] ?? null, self::NAMED[(-$a) . ',' . (-$b)] ?? null]));
            return self::mcFirst('Pythagorean, then ' . ($divide ? 'divided' : 'multiplied'), 'Simplify: ' . self::sub($expr, $v), self::sub($right, $v), self::subAll($must, $v), self::subAll($pool, $v), ['expr' => self::sub($expr, $v), 'var' => $v]);
        }
        [$name, $expr, $right, $wrong] = self::pick(self::FUNDAMENTAL);
        return self::simp($name, $expr, $right, $wrong, $v);
    }

    // ---- proving identities -------------------------------------------------------------

    /** Identities, as [left, right]. */
    private const IDENTITIES = [['1 + tan²x', 'sec²x'], ['1 + cot²x', 'csc²x'], ['tan x + cot x', 'sec x csc x'], ['(1 − cos x)(1 + cos x)', 'sin²x'], ['sec x − cos x', 'sin x tan x'],
        ['cos x/(1 − sin x)', '(1 + sin x)/cos x'], ['sin x/(1 + cos x)', '(1 − cos x)/sin x'], ['sin⁴x − cos⁴x', 'sin²x − cos²x'], ['(sin x + cos x)²', '1 + 2 sin x cos x'], ['cot x sec x sin x', '1'],
        ['sec²x + csc²x', 'sec²x csc²x'], ['tan²x − sin²x', 'tan²x sin²x'], ['csc x − sin x', 'cos x cot x']];

    /** Equations that are true for some x only. */
    private const CONDITIONAL = [['sin x + cos x', '1'], ['sin 2x', '2 sin x'], ['tan²x − 1', 'sec²x'], ['(sin x + cos x)²', '1'], ['√(1 − cos²x)', 'sin x'], ['sin²x − cos²x', '1'], ['sec x + tan x', '1'],
        ['sin x cos x', '1'], ['cos(−x)', '−cos x'], ['tan x + cot x', '1'], ['sin x', 'cos x'], ['1 + cot²x', 'sec²x'], ['sin⁴x + cos⁴x', '1'], ['(1 − sin x)²', 'cos²x'], ['cos 2x', '2 cos x'],
        ['sec x − cos x', 'tan x'], ['sin²x', 'sin x']];

    /** Harder targets: [the expression, what it is identically equal to, wrong answers (no two equal in value)]. */
    private const TARGETS = [
        ['(1 + sin x)/cos x + cos x/(1 + sin x)', '2 sec x', ['2 csc x', '2 tan x', '2 cos x', 'sec x', '2', '2 sec²x']],
        ['sin x/(1 + cos x) + (1 + cos x)/sin x', '2 csc x', ['2 sec x', '2 cot x', '2 sin x', 'csc x', '2', '2 csc²x']],
        ['1/(sec x − tan x)', 'sec x + tan x', ['sec x − tan x', 'cos x − cot x', 'csc x + cot x', '1', 'cos x + cot x', 'tan x − sec x']],
        ['1/(csc x + cot x)', 'csc x − cot x', ['csc x + cot x', 'sin x + tan x', 'sec x − tan x', '1', 'sin x − tan x', 'cot x − csc x']],
        ['cos x/(1 − sin x)', 'sec x + tan x', ['sec x − tan x', 'csc x + cot x', '1 + sin x', 'cot x', 'sec x tan x', '1 + tan x']],
        ['sin x/(1 − cos x)', 'csc x + cot x', ['csc x − cot x', 'sec x + tan x', '1 + cos x', 'tan x', 'csc x cot x', '1 + cot x']],
        ['(1 − tan²x)/(1 + tan²x)', 'cos²x − sin²x', ['sin²x − cos²x', '1', 'cos²x', '−1', '2 cos²x', 'sin²x']],
        ['tan x/(sec x − 1)', '(sec x + 1)/tan x', ['(sec x − 1)/tan x', 'sec x + 1', 'cot x', 'tan x', 'csc x', 'sec x']],
        ['(sin x + cos x)/(sec x + csc x)', 'sin x cos x', ['1', 'sec x csc x', 'sin x + cos x', 'tan x', 'sin²x cos²x', '2 sin x cos x']],
        ['sec⁴x − tan⁴x', 'sec²x + tan²x', ['1', 'sec²x tan²x', '2 sec²x', '2 tan²x', 'sec²x', '0']],
        ['(csc x − sin x)(sec x − cos x)', 'sin x cos x', ['1', 'sec x csc x', 'tan x', 'cot x', 'sin²x cos²x', '1 − sin x cos x']],
        ['(1 − cos²x)(1 + cot²x)', '1', ['sin²x', 'cos²x', 'cot²x', 'tan²x', 'csc²x', '2']],
        ['sin x tan x + cos x', 'sec x', ['csc x', '1', 'sin x + cos x', 'tan x', '2 cos x', 'sec x + tan x']],
        ['(tan x + cot x)²', 'sec²x + csc²x', ['tan²x + cot²x', '1', 'sec²x − csc²x', '2', '4', 'sec x csc x']],
    ];

    /** Proofs with a line left out: [what is proved, the lines ('?' for the missing one), the missing line, wrong lines]. Every line is equal to the first. */
    private const PROOFS = [
        ['tan x + cot x = sec x csc x', ['tan x + cot x', 'sin x/cos x + cos x/sin x', '?', '1/(sin x cos x)', 'sec x csc x'], '(sin²x + cos²x)/(sin x cos x)',
            ['(sin x + cos x)/(sin x cos x)', '(sin²x + cos²x)/(sin x + cos x)', '1/(sin x + cos x)', '2 sin x cos x', '(sin x cos x)/(sin²x + cos²x)', '(sin x + cos x)²/(sin x cos x)']],
        ['cos x/(1 − sin x) = sec x + tan x', ['cos x/(1 − sin x)', 'cos x(1 + sin x)/((1 − sin x)(1 + sin x))', '?', '(1 + sin x)/cos x', 'sec x + tan x'], 'cos x(1 + sin x)/cos²x',
            ['cos x(1 + sin x)/sin²x', 'cos x(1 + sin x)/(1 + sin²x)', 'cos x(1 − sin x)/cos²x', '(1 + sin x)/cos²x', 'cos x(1 + sin x)/(1 − sin x)²', 'cos x/cos²x']],
        ['sec x − cos x = sin x tan x', ['sec x − cos x', '1/cos x − cos x', '?', 'sin²x/cos x', 'sin x tan x'], '(1 − cos²x)/cos x',
            ['(1 − cos x)/cos x', '(1 − cos²x)/cos²x', '1 − cos²x', '(cos²x − 1)/cos x', '(1 + cos²x)/cos x', '1/cos x − 1']],
        ['1/(1 − sin x) + 1/(1 + sin x) = 2 sec²x', ['1/(1 − sin x) + 1/(1 + sin x)', '((1 + sin x) + (1 − sin x))/((1 − sin x)(1 + sin x))', '?', '2/cos²x', '2 sec²x'], '2/(1 − sin²x)',
            ['2/(1 + sin²x)', '2 sin x/(1 − sin²x)', '2/(1 − sin x)²', '1/(1 − sin²x)', '2/(1 − sin x)', '(2 + 2 sin x)/(1 − sin²x)']],
        ['sin x/(1 + cos x) + cot x = csc x', ['sin x/(1 + cos x) + cot x', 'sin x/(1 + cos x) + cos x/sin x', '(sin²x + cos x + cos²x)/(sin x(1 + cos x))', '?', '1/sin x', 'csc x'], '(1 + cos x)/(sin x(1 + cos x))',
            ['(1 + cos x)/(sin x + cos x)', '(1 + 2 cos x)/(sin x(1 + cos x))', '(sin x + cos x)/(sin x(1 + cos x))', '1/(1 + cos x)', '(1 + cos x)/sin x', 'cos x/(sin x(1 + cos x))']],
    ];

    /** A denominator, the conjugate that makes it one term, a numerator to go with it, and wrong multipliers (none of which makes it one term). */
    private const CONJUGATES = [
        ['1 − sin x', '1 + sin x', 'cos x', ['sin x', 'cos x', '1 − cos x', '1 + cos x', 'sec x']], ['1 + sin x', '1 − sin x', 'cos x', ['sin x', 'cos x', '1 − cos x', '1 + cos x', 'sec x']],
        ['1 − cos x', '1 + cos x', 'sin x', ['cos x', 'sin x', '1 − sin x', '1 + sin x', 'csc x']], ['1 + cos x', '1 − cos x', 'sin x', ['cos x', 'sin x', '1 − sin x', '1 + sin x', 'csc x']],
        ['sec x − 1', 'sec x + 1', 'tan x', ['sec x', 'tan x', 'cos x', 'csc x + 1', 'csc x − 1']], ['csc x + 1', 'csc x − 1', 'cot x', ['csc x', 'cot x', 'sin x', 'sec x + 1', 'sec x − 1']],
        ['sec x + tan x', 'sec x − tan x', '1', ['sec x', 'tan x', 'cos x', 'sin x', 'csc x − cot x']], ['csc x − cot x', 'csc x + cot x', '1', ['csc x', 'cot x', 'sin x', 'cos x', 'sec x + tan x']],
    ];

    /** Equations that are not identities: [left, right, angles (degrees) where it is true, angles where it is false]. */
    private const COUNTER = [
        ['sin x + cos x', '1', [0, 90, 360, -270], [180, 270, 45]], ['sin 2x', '2 sin x', [0, 180, 360, -180], [90, 30, 270]], ['tan x', 'sin x', [0, 180, 360, -180], [45, 60, 135]],
        ['√(1 − cos²x)', 'sin x', [0, 30, 90, 150, 180], [210, 270, 330]], ['sin²x', 'sin x', [0, 90, 180, 360], [30, 270, 45]], ['cos²x', 'cos x', [0, 90, 270, 360], [180, 60, 45]],
        ['(sin x + cos x)²', '1', [0, 90, 180, 270], [45, 135, 30]], ['cos 2x', 'cos x', [0, 120, 240, 360], [90, 180, 60]],
    ];

    private static function gen_identity_proofs(): ?array {
        $kind = self::r(1, 10);
        if ($kind <= 2) {
            return self::bank('ha2_identity_proofs');
        }
        $equation = static fn(array $e): string => "$e[0] = $e[1]";
        if ($kind === 3) {
            $right = $equation(self::pick(self::IDENTITIES));
            return self::mc('which is an identity', 'Which of these equations is an identity (true for every x for which both sides are defined)?', $right,
                array_map($equation, array_slice(self::shuffled(self::CONDITIONAL), 0, 4)), ['identity' => true]);
        }
        if ($kind === 4) {
            $right = $equation(self::pick(self::CONDITIONAL));
            return self::mc('which is not an identity', 'Four of these equations are identities. Which one is only a conditional equation (true for some x, false for others)?', $right,
                array_map($equation, array_slice(self::shuffled(self::IDENTITIES), 0, 4)), ['identity' => false]);
        }
        if ($kind <= 6) {
            [$expr, $right, $wrong] = self::pick(self::TARGETS);
            return self::simp('identically equal', $expr, $right, $wrong, self::pick(['x', 'θ']), 'Which expression is identically equal to this one?' . "\n");
        }
        if ($kind === 7) {
            [$claim, $lines, $right, $wrong] = self::pick(self::PROOFS);
            $text = "A proof that $claim, working on the left side only. Which is the missing line?";
            foreach ($lines as $i => $line) {
                $text .= "\n" . ($i + 1) . '. ' . ($i === 0 ? '' : '= ') . $line;
            }
            return self::mc('missing line of a proof', $text, $right, $wrong, ['expr' => $lines[0], 'var' => 'x']);
        }
        if ($kind === 8) {
            [$den, $right, $num, $wrong] = self::pick(self::CONJUGATES);
            $v = self::pick(['x', 'θ']);
            $fraction = self::sub(self::over($num, $den), $v);
            return self::mc('multiply by the conjugate', "In a proof, $fraction has to be rewritten so that its denominator is a single term. Multiply its top and bottom by:", self::sub($right, $v),
                self::subAll([$den, ...$wrong], $v), ['den' => self::sub($den, $v), 'var' => $v]);
        }
        [$left, $right, $true, $false] = self::pick(self::COUNTER);
        $x = static fn(int $d): string => 'x = ' . self::dg($d);
        return self::mc('counterexample', "$left = $right is not an identity. Which value of x shows that it is not?", $x(self::pick($false)), array_map($x, $true), ['equation' => [$left, $right]]);
    }

    // ---- even and odd, cofunctions, shifts ------------------------------------------------

    private const COFUNCTION = ['sin' => 'cos', 'cos' => 'sin', 'tan' => 'cot', 'cot' => 'tan', 'sec' => 'csc', 'csc' => 'sec'];

    /** f(q · 90° + s · x), s = ±1, by the rules: [the sign, the function of x it becomes]. */
    private static function shifted(string $f, int $q, int $s): array {
        $q = (($q % 4) + 4) % 4;
        if ($f === 'sin' || $f === 'csc') {
            $sign = [$s, 1, -$s, -1][$q];
        } elseif ($f === 'cos' || $f === 'sec') {
            $sign = [1, -$s, -1, $s][$q];
        } else {
            $sign = $q % 2 === 0 ? $s : -$s;
        }
        return [$sign, $q % 2 === 0 ? $f : self::COFUNCTION[$f]];
    }

    private const EVEN = ['x²', '|x|', 'cos x', 'x sin x', 'sin²x', 'x² + cos x', 'x tan x', 'cos x + 1', 'x⁴ − x²', 'sec x', 'sin x tan x', 'cos 2x', 'x² cos x', '|sin x|'];
    private const ODD = ['x³', 'sin x', 'tan x', 'x cos x', 'x² sin x', 'x³ + x', 'sin x cos x', 'x³ − sin x', 'csc x', 'x + tan x', 'sin 2x', 'cot x', 'x|x|'];
    private const NEITHER = ['x + cos x', 'sin x + cos x', 'x² + x', 'sin x + 1', 'x³ + 1', 'x + 1', '(x − 1)²', 'cos x + x³', 'x² + sin x', 'sin(x + 1)', 'tan x + 1', 'cos x − sin x'];

    private static function gen_cofunction_even_odd(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 5) {
            $v = self::pick(['x', 'x', 'θ']);
            $f = self::pick(['sin', 'cos', 'tan', 'sin', 'cos', 'tan', 'sec', 'csc', 'cot']);
            $radians = false;
            if ($kind === 1) {
                [$q, $s, $name] = [0, -1, 'even or odd'];
            } elseif ($kind === 2) {
                [$q, $s, $name] = [1, -1, 'cofunction'];
                $radians = self::r(1, 3) === 1;
            } else {
                $f = self::pick(['sin', 'cos', 'tan', 'sin', 'cos']);
                $radians = $kind === 5;
                $s = self::pick([1, -1]);
                $q = $s === 1 ? self::pick([1, 2, 3, 4, -1, -2]) : self::pick([2, 3, 4]);
                $name = $radians ? 'shift, radians' : 'supplement or shift, degrees';
            }
            $amount = $radians ? self::pi(abs($q), 2) : self::dg(90 * abs($q));
            if ($q === 0) {
                $angle = "−$v";
            } elseif ($s === -1) {
                $angle = "$amount − $v";
            } else {
                $angle = $q < 0 ? "$v − $amount" : self::pick(["$v + $amount", "$amount + $v"]);
            }
            [$sign, $g] = self::shifted($f, $q, $s);
            $text = static fn(int $sg, string $fn): string => ($sg < 0 ? '−' : '') . "$fn $v";
            $other = $g === $f ? self::COFUNCTION[$f] : $f;
            $reciprocal = ['sin' => 'csc', 'cos' => 'sec', 'tan' => 'cot', 'cot' => 'tan', 'sec' => 'cos', 'csc' => 'sin'];
            return self::mcFirst($name, "Simplify: $f($angle)", $text($sign, $g), [$text(-$sign, $g), $text(1, $other), $text(-1, $other)],
                [$text(1, $reciprocal[$g]), $text(-1, $reciprocal[$g]), $text(1, $reciprocal[$other]), $text(-1, $reciprocal[$other])], ['expr' => "$f($angle)", 'var' => $v]);
        }
        if ($kind <= 7) {
            // sin 20° = k: other angles in terms of k.
            $a = self::pick([10, 15, 20, 25, 35, 40]);
            $f = self::pick(['sin', 'cos']);
            $g = self::pick(['sin', 'cos']);
            [$q, $s] = [self::r(0, 4), self::pick([1, -1])];
            $b = 90 * $q + $s * $a;
            if ($b === $a || ($q === 4 && $s === 1 && self::r(1, 2) === 1)) {
                return null;
            }
            [$sign, $h] = self::shifted($g, $q, $s);
            $same = $h === $f;
            $value = static fn(int $sg, bool $k): string => ($sg < 0 ? '−' : '') . ($k ? 'k' : '√(1 − k²)');
            return self::mcFirst(($same ? 'in terms of k' : 'in terms of k, with the Pythagorean identity'), "If $f " . self::dg($a) . " = k, then " . ($b < 0 ? "$g(" . self::dg($b) . ')' : "$g " . self::dg($b)) . ' is equal to:', $value($sign, $same),
                [$value(-$sign, $same), $value(1, !$same), $value(-1, !$same)], ['1 − k', '1/k', 'k − 1', '−1/k'], ['f' => $f, 'a' => $a, 'g' => $g, 'b' => $b]);
        }
        if ($kind <= 9) {
            // Cofunctions of complementary angles.
            [$f, $g] = self::pick([['sin', 'cos'], ['cos', 'sin'], ['tan', 'cot'], ['cot', 'tan'], ['sec', 'csc'], ['csc', 'sec']]);
            [$p, $q, $x] = [self::r(1, 3), self::r(1, 3), self::r(4, 28)];
            $rest = 90 - ($p + $q) * $x;
            if ($rest < 0) {
                return null;
            }
            $b = self::r(0, $rest);
            $d = $rest - $b;
            $angle = static fn(int $c, int $plus): string => ($c === 1 ? '' : $c) . 'x' . ($plus === 0 ? '' : ' + ' . self::dg($plus));
            $equation = "$f(" . $angle($p, $b) . ") = $g(" . $angle($q, $d) . ')';
            return self::whole('cofunction equation', "x is a number of degrees, and both angles are acute.\n$equation\nFind x.", $x, ['f' => $f, 'g' => $g, 'p' => $p, 'b' => $b, 'q' => $q, 'd' => $d, 'equation' => $equation]);
        }
        if ($kind <= 11) {
            $want = self::pick(['even', 'odd', 'neither']);
            [$from, $others] = ['even' => [self::EVEN, [self::ODD, self::NEITHER]], 'odd' => [self::ODD, [self::EVEN, self::NEITHER]], 'neither' => [self::NEITHER, [self::EVEN, self::ODD]]][$want];
            $wrong = [...array_slice(self::shuffled($others[0]), 0, 2), ...array_slice(self::shuffled($others[1]), 0, 2)];
            $fx = static fn(string $t): string => "f(x) = $t";
            return self::mc("which function is $want", 'Which of these functions is ' . ($want === 'neither' ? 'neither even nor odd' : $want) . '?', $fx(self::pick($from)), array_map($fx, $wrong), ['want' => $want]);
        }
        // An exact value at a negative angle.
        $f = self::pick(['sin', 'cos', 'tan']);
        $d = self::pick([30, 45, 60, 120, 135, 150, 210, 225, 240, 300, 315, 330]);
        $t = self::trigT($f, -$d);
        if ($t === null) {
            return null;
        }
        $expr = "$f(" . (self::r(1, 3) === 1 ? self::pi(-$d, 180) : self::dg(-$d)) . ')';
        return self::typed('exact value at a negative angle', "Find the exact value of $expr.", self::valT($t), self::surd(...$t), ['expr' => $expr], ['√', '/'], 'like −√3/2');
    }

    // ---- sum and difference formulas ----------------------------------------------------

    /** A coefficient in front of a function: "(√3/2)", "(1/2)", "√2", "" for 1 and "−" for −1. */
    private static function co(array $t): string {
        $s = self::surd(...$t);
        return $s === '1' ? '' : ($s === '−1' ? '−' : (str_contains($s, '/') ? "($s) " : "$s "));
    }

    private static function gen_sum_difference(): ?array {
        $kind = self::r(1, 12);
        $plus = self::r(1, 2) === 1;
        [$s, $o] = $plus ? ['+', '−'] : ['−', '+'];
        if ($kind === 1) {
            $f = self::pick(['sin', 'cos', 'tan']);
            [$right, $wrong] = [
                'sin' => ["sin A cos B $s cos A sin B", ["sin A cos B $o cos A sin B", "cos A cos B $s sin A sin B", "cos A cos B $o sin A sin B", "sin A $s sin B", 'sin A cos B']],
                'cos' => ["cos A cos B $o sin A sin B", ["cos A cos B $s sin A sin B", "sin A cos B $s cos A sin B", "sin A cos B $o cos A sin B", "cos A $s cos B", 'cos A cos B']],
                'tan' => ["(tan A $s tan B)/(1 $o tan A tan B)", ["(tan A $s tan B)/(1 $s tan A tan B)", "(tan A $o tan B)/(1 $s tan A tan B)", "(tan A $o tan B)/(1 $o tan A tan B)", "tan A $s tan B",
                    "(1 $o tan A tan B)/(tan A $s tan B)", "(tan A $s tan B)/(tan A tan B)"]],
            ][$f];
            return self::mc("the formula for $f of a " . ($plus ? 'sum' : 'difference'), "$f(A $s B) is equal to:", $right, $wrong, ['expr' => "$f(A $s B)"]);
        }
        if ($kind <= 3) {
            // 15° and 75° and their relatives in the other quadrants.
            $f = self::pick(['sin', 'cos', 'cos', 'tan']);
            $d = self::pick([15, 75, 105, 165, 195, 255, 285, 345]);
            $quadrant = intdiv($d, 90) + 1;
            $ref = $d % 180 > 90 ? 180 - $d % 180 : $d % 180;
            $radians = $kind === 3;
            $expr = $radians ? "$f(" . self::pi(intdiv($d, 15), 12) . ')' : "$f " . self::dg($d);
            if ($f === 'tan') {
                $positive = $quadrant === 1 || $quadrant === 3;
                $all = ['2 − √3', '√3 − 2', '2 + √3', '−2 − √3'];
                $right = $all[($ref === 15 ? 0 : 2) + ($positive ? 0 : 1)];
                $rest = ['√3 − 1', '√3 + 1', '1 − √3', '(√6 − √2)/4'];
            } else {
                $positive = $f === 'sin' ? $quadrant <= 2 : ($quadrant === 1 || $quadrant === 4);
                $big = ($f === 'sin') === ($ref === 75);
                $all = ['(√6 + √2)/4', '(−√6 − √2)/4', '(√6 − √2)/4', '(√2 − √6)/4'];
                $right = $all[($big ? 0 : 2) + ($positive ? 0 : 1)];
                $rest = ['(√6 + √2)/2', '(√6 − √2)/2', '(√3 + 1)/4', '(√3 − 1)/4'];
            }
            return self::mcFirst("exact value of $f, " . ($radians ? 'radians' : 'degrees'), "Find the exact value of $expr.", $right, array_values(array_diff($all, [$right])), $rest, ['expr' => $expr]);
        }
        if ($kind <= 5) {
            // From sin A and cos B, with their quadrants.
            [$a, $b, $c] = self::triple();
            [$d, $e, $g] = self::triple();
            [$qa, $qb] = [self::r(1, 4), self::r(1, 4)];
            [$sinA, $cosA] = [self::signIn($qa, 1) * $a, self::signIn($qa, 0) * $b];
            [$sinB, $cosB] = [self::signIn($qb, 1) * $d, self::signIn($qb, 0) * $e];
            $f = self::pick(['sin', 'cos']);
            $sg = $plus ? 1 : -1;
            $num = $f === 'sin' ? $sinA * $cosB + $sg * $cosA * $sinB : $cosA * $cosB - $sg * $sinA * $sinB;
            return self::typed("$f of a " . ($plus ? 'sum' : 'difference') . ', from fractions', 'sin A = ' . self::frac($sinA, $c) . ' with A in ' . self::quadrantName($qa) . ', and cos B = ' . self::frac($cosB, $g) . ' with B in '
                . self::quadrantName($qb) . ".\nFind $f(A $s B).", $num / ($c * $g), self::frac($num, $c * $g), ['sinA' => self::frac($sinA, $c), 'qa' => $qa, 'cosB' => self::frac($cosB, $g), 'qb' => $qb, 'f' => $f, 'plus' => $plus], ['/'], 'like −33/65');
        }
        if ($kind === 6) {
            $tangents = [[1, 2], [1, 3], [2, 1], [3, 1], [1, 4], [3, 4], [2, 3], [1, 5], [4, 1], [3, 2], [5, 1], [4, 3]];
            [$p, $q] = self::pick($tangents);
            [$u, $w] = self::pick($tangents);
            [$p, $u] = [$p * self::pick([1, 1, -1]), $u * self::pick([1, 1, -1])];
            $sg = $plus ? 1 : -1;
            [$num, $den] = [$p * $w + $sg * $u * $q, $q * $w - $sg * $p * $u];
            if ($den === 0 || $num === 0) {
                return null;
            }
            return self::typed('tan of a ' . ($plus ? 'sum' : 'difference'), 'tan A = ' . self::frac($p, $q) . ' and tan B = ' . self::frac($u, $w) . ".\nFind tan(A $s B).", $num / $den, self::frac($num, $den),
                ['tanA' => self::frac($p, $q), 'tanB' => self::frac($u, $w), 'plus' => $plus], ['/'], 'like −7/4');
        }
        if ($kind <= 9) {
            // An expansion to be recognized.
            $f = self::pick(['sin', 'cos', 'sin', 'cos', 'tan']);
            $total = self::pick($f === 'tan' ? [30, 45, 60, 120, 135, 150] : [30, 45, 60, 90, 120, 135, 150]);
            $b = self::pick([5, 10, 20, 25, 35, 40, 50, 55, 65, 70, 80, 85]);
            $a = $plus ? $total - $b : $total + $b;
            if ($a <= 0 || $a % 15 === 0 || $a === $b || $a >= 180) {
                return null;
            }
            [$ta, $tb] = [self::dg($a), self::dg($b)];
            $expr = ['sin' => "sin $ta cos $tb $s cos $ta sin $tb", 'cos' => "cos $ta cos $tb $o sin $ta sin $tb", 'tan' => "(tan $ta $s tan $tb)/(1 $o tan $ta tan $tb)"][$f];
            $t = self::trigT($f, $total);
            if ($kind === 7 || $f === 'tan') {
                return self::typed("recognize the expansion of $f, exact value", "Find the exact value of:\n$expr", self::valT($t), self::surd(...$t), ['expr' => $expr], ['√', '/'], 'like √3/2');
            }
            $other = $plus ? abs($a - $b) : $a + $b;
            $fn = static fn(string $h, int $angle): array => ["$h " . self::dg($angle), round($h === 'sin' ? sin(deg2rad($angle)) : cos(deg2rad($angle)), 6) + 0.0];
            [$rightText, $rightKey] = $fn($f, $total);
            return self::choices("recognize the expansion of $f, as one function", "Which is equal to this?\n$expr", $rightText, $rightKey,
                [$fn(self::COFUNCTION[$f], $total), $fn($f, $other), $fn(self::COFUNCTION[$f], $other), $fn($f, $a), $fn(self::COFUNCTION[$f], $b), ['1', 1.0], ['0', 0.0]], ['expr' => $expr]);
        }
        $f = self::pick(['sin', 'cos']);
        $alpha = self::pick([30, 45, 60]);
        [$sinA, $cosA] = [self::sinT($alpha), self::cosT($alpha)];
        $times = static fn(array $t, int $k): array => [$t[0] * $k, $t[1], $t[2]];
        if ($kind === 10) {
            // sin(x + α) ± sin(x − α): two terms cancel.
            $amount = self::r(1, 2) === 1 ? self::pi($alpha, 180) : self::dg($alpha);
            $expr = "$f(x + $amount) $s $f(x − $amount)";
            [$coefficient, $g] = $f === 'sin' ? ($plus ? [$times($cosA, 2), 'sin'] : [$times($sinA, 2), 'cos']) : ($plus ? [$times($cosA, 2), 'cos'] : [$times($sinA, -2), 'sin']);
            $otherCoefficient = $times($plus ? $sinA : $cosA, 2);
            $wrong = [];
            foreach (['sin', 'cos'] as $h) {
                foreach ([$coefficient, $times($coefficient, -1), $otherCoefficient, [2, 1, 1], [0, 1, 1]] as $c) {
                    $wrong[] = $c[0] === 0 ? '0' : self::co($c) . "$h x";
                }
            }
            return self::mc('sum or difference of two shifted functions', "Simplify: $expr", self::co($coefficient) . "$g x", $wrong, ['expr' => $expr, 'var' => 'x']);
        }
        // sin(x ± 30°) multiplied out.
        $expr = "$f(x $s " . self::dg($alpha) . ')';
        [$x0, $sg] = [0.7, $plus ? 1 : -1];
        $value = static fn(string $h): float => $h === 'sin' ? sin($x0) : cos($x0);
        $combo = static function (array $c1, string $g1, int $sign, array $c2, string $g2) use ($value): array {
            return [self::co($c1) . "$g1 x " . ($sign > 0 ? '+' : '−') . ' ' . self::co($c2) . "$g2 x", round(self::valT($c1) * $value($g1) + $sign * self::valT($c2) * $value($g2), 6)];
        };
        [$right, $wrong] = $f === 'sin'
            ? [$combo($cosA, 'sin', $sg, $sinA, 'cos'), [$combo($cosA, 'sin', -$sg, $sinA, 'cos'), $combo($sinA, 'sin', $sg, $cosA, 'cos'), $combo($sinA, 'sin', -$sg, $cosA, 'cos'), $combo($cosA, 'cos', $sg, $sinA, 'sin'), $combo($cosA, 'cos', -$sg, $sinA, 'sin')]]
            : [$combo($cosA, 'cos', -$sg, $sinA, 'sin'), [$combo($cosA, 'cos', $sg, $sinA, 'sin'), $combo($sinA, 'cos', -$sg, $cosA, 'sin'), $combo($sinA, 'cos', $sg, $cosA, 'sin'), $combo($cosA, 'sin', $sg, $sinA, 'cos'), $combo($cosA, 'sin', -$sg, $sinA, 'cos')]];
        $wrong[] = ["$f x $s " . self::surd(...self::trigT($f, $alpha)), round($value($f) + $sg * self::valT(self::trigT($f, $alpha)), 6)];
        return self::choices("$f of x and a special angle, multiplied out", "Which is identically equal to $expr?", $right[0], $right[1], $wrong, ['expr' => $expr, 'var' => 'x']);
    }

    // ---- double angles ----------------------------------------------------------------------

    /** Expressions with a double angle in them: [the expression, what it simplifies to, wrong answers (no two equal in value)]. */
    private const DOUBLE = [
        ['sin 2x/sin x', '2 cos x', ['2 sin x', 'cos x', '2', 'sin x', '2 tan x', 'cos 2x']],
        ['sin 2x/cos x', '2 sin x', ['2 cos x', 'sin x', '2', 'tan x', '2 tan x', '2 sin²x']],
        ['(sin x + cos x)² − 1', 'sin 2x', ['cos 2x', '0', '2 sin x', 'sin²x', '1 + sin 2x', '2 cos 2x']],
        ['cos⁴x − sin⁴x', 'cos 2x', ['1', 'sin 2x', '−cos 2x', 'cos 4x', '2 cos 2x', '1 − sin 2x']],
        ['1 − cos 2x', '2 sin²x', ['2 cos²x', 'sin²x', '−2 sin²x', '2 sin x', 'sin 2x', 'cos²x']],
        ['1 + cos 2x', '2 cos²x', ['2 sin²x', 'cos²x', '2 cos x', '−2 cos²x', 'sin 2x', 'sin²x']],
        ['sin 2x/(1 + cos 2x)', 'tan x', ['cot x', 'tan 2x', '2 tan x', 'sin x', '1', 'sec x']],
        ['(1 − cos 2x)/sin 2x', 'tan x', ['cot x', 'tan 2x', '−tan x', '2 tan x', 'csc x', '1']],
        ['(1 − cos 2x)/(1 + cos 2x)', 'tan²x', ['cot²x', 'tan x', '−tan²x', '1', 'sec²x', 'tan 2x']],
        ['cos 2x + 2 sin²x', '1', ['cos²x', '2', '0', 'sin²x', '1 + sin²x', 'cos 2x']],
        ['cos 2x + sin²x', 'cos²x', ['1', 'sin²x', '−sin²x', 'cos x', '2 cos²x', '0']],
        ['2 sin x cos x cos 2x', '(1/2) sin 4x', ['sin 4x', '2 sin 4x', 'sin 2x', '(1/2) cos 4x', 'cos 4x', '(1/2) sin 2x']],
        ['(sin x − cos x)²', '1 − sin 2x', ['1 + sin 2x', '1', '−sin 2x', '1 − cos 2x', 'cos 2x', '1 − 2 sin 2x']],
        ['cot x − tan x', '2 cot 2x', ['2 tan 2x', 'cot 2x', '2 csc 2x', '0', 'tan 2x', '2 cos 2x']],
        ['tan x + cot x', '2 csc 2x', ['2 sec 2x', 'csc 2x', '2 cot 2x', '1', '2 sin 2x', 'sec 2x']],
        ['cos 2x/(cos x − sin x)', 'cos x + sin x', ['cos x − sin x', '1', '2 cos x', 'cos x', 'sin x − cos x', 'sin 2x']],
    ];

    /** Equations on 0° ≤ θ < 360°: [left, right, the solutions, what is left of them if a factor is divided away]. */
    private const DOUBLE_EQUATIONS = [
        ['sin 2θ', 'sin θ', [0, 60, 180, 300], [60, 300]], ['sin 2θ', 'cos θ', [30, 90, 150, 270], [30, 150]], ['cos 2θ + cos θ', '0', [60, 180, 300], [60, 300]],
        ['cos 2θ', 'sin θ', [30, 150, 270], [30, 150]], ['cos 2θ', 'cos θ', [0, 120, 240], [120, 240]], ['cos 2θ + sin θ', '1', [0, 30, 150, 180], [30, 150]],
        ['sin 2θ + sin θ', '0', [0, 120, 180, 240], [120, 240]], ['sin 2θ + cos θ', '0', [90, 210, 270, 330], [210, 330]], ['cos 2θ + sin θ', '0', [90, 210, 330], [210, 330]],
        ['cos 2θ + 3 cos θ + 2', '0', [120, 180, 240], [120, 240]], ['cos 2θ', '3 sin θ − 1', [30, 150], [30]], ['sin 2θ', 'tan θ', [0, 45, 135, 180, 225, 315], [45, 135, 225, 315]],
        ['sin 2θ', '√2 cos θ', [45, 90, 135, 270], [45, 135]],
    ];

    /** "θ = 0°, 60°, 180°" for a set of angles, smallest first, with the set itself to tell answers apart. @param int[] $angles */
    private static function angleSet(array $angles): array {
        $angles = array_values(array_unique(array_map(static fn(int $d): int => self::mod360($d), $angles)));
        sort($angles);
        return ['θ = ' . implode(', ', array_map(static fn(int $d): string => self::dg($d), $angles)), $angles];
    }

    private static function gen_double_angle(): ?array {
        $kind = self::r(1, 14);
        if ($kind <= 4) {
            // From one function of θ and its quadrant.
            [$a, $b, $c] = self::triple();
            $q = self::r(1, 4);
            [$sin, $cos] = [self::signIn($q, 1) * $a, self::signIn($q, 0) * $b];
            $from = self::pick(['sin', 'cos', 'tan']);
            $told = "$from θ = " . ['sin' => self::frac($sin, $c), 'cos' => self::frac($cos, $c), 'tan' => self::frac($sin, $cos)][$from];
            $given = ['from' => $from, 'value' => substr($told, strlen("$from θ = ")), 'q' => $q];
            if ($kind === 4) {
                $signs = [2 * $sin * $cos > 0, $b * $b - $a * $a > 0];
                $quadrant = $signs[0] ? ($signs[1] ? 0 : 1) : ($signs[1] ? 3 : 2);
                return self::fixed('quadrant of the double angle', "$told and θ is in " . self::quadrantName($q) . ".\nIn which quadrant does the angle 2θ end?",
                    ['Quadrant I', 'Quadrant II', 'Quadrant III', 'Quadrant IV', 'It cannot be determined'], $quadrant, $given);
            }
            $ask = self::pick(['sin', 'cos', 'tan']);
            [$num, $den] = ['sin' => [2 * $sin * $cos, $c * $c], 'cos' => [$b * $b - $a * $a, $c * $c], 'tan' => [2 * $sin * $cos, $b * $b - $a * $a]][$ask];
            return self::typed("$ask 2θ from $from θ", "$told and θ is in " . self::quadrantName($q) . ".\nFind $ask 2θ.", $num / $den, self::frac($num, $den), $given + ['ask' => $ask], ['/'], 'like −24/25');
        }
        if ($kind === 5) {
            // cos 2θ needs no quadrant.
            $q = self::r(3, 7);
            $p = self::r(1, $q - 1) * self::pick([1, -1]);
            $from = self::pick(['sin', 'cos']);
            if (self::gcd($p, $q) !== 1) {
                return null;
            }
            $num = $from === 'sin' ? $q * $q - 2 * $p * $p : 2 * $p * $p - $q * $q;
            return self::typed("cos 2θ from $from θ alone", "If $from θ = " . self::frac($p, $q) . ', find cos 2θ.', $num / ($q * $q), self::frac($num, $q * $q), ['from' => $from, 'value' => self::frac($p, $q), 'ask' => 'cos'], ['/'], 'like −7/9');
        }
        if ($kind <= 7) {
            // A double-angle formula read backwards, at half of a special angle.
            $h = self::pick([30, 45, 150, 135, 210, 225, 330, 315]);
            $radians = $h <= 150 && self::r(1, 3) === 1;
            $fn = static fn(string $f, bool $squared = false): string => $radians ? $f . ($squared ? '²' : '') . '(' . self::pi($h, 360) . ')' : $f . ($squared ? '² ' : ' ') . self::dg($h / 2);
            [$f, $expr, $num, $den] = self::pick([
                ['sin', '2 ' . $fn('sin') . ' ' . $fn('cos'), 1, 1], ['sin', $fn('sin') . ' ' . $fn('cos'), 1, 2], ['sin', '4 ' . $fn('sin') . ' ' . $fn('cos'), 2, 1],
                ['cos', $fn('cos', true) . ' − ' . $fn('sin', true), 1, 1], ['cos', '1 − 2 ' . $fn('sin', true), 1, 1], ['cos', '2 ' . $fn('cos', true) . ' − 1', 1, 1],
                ['cos', $fn('sin', true) . ' − ' . $fn('cos', true), -1, 1], ['cos', '2 ' . $fn('sin', true) . ' − 1', -1, 1], ['tan', '2 ' . $fn('tan') . '/(1 − ' . $fn('tan', true) . ')', 1, 1],
            ]);
            $t = self::trigT($f, $h);
            $t = [$t[0] * $num, $t[1] * $den, $t[2]];
            return self::typed("recognize $f of a double angle", "Find the exact value of:\n$expr", self::valT($t), self::surd(...$t), ['expr' => $expr], ['√', '/'], 'like −√3/2');
        }
        if ($kind <= 9) {
            [$expr, $right, $wrong] = self::pick(self::DOUBLE);
            return self::simp('simplify with a double angle', $expr, $right, $wrong, self::pick(['x', 'x', 'θ']));
        }
        if ($kind === 10) {
            $forms = ['cos²θ − sin²θ', '2 cos²θ − 1', '1 − 2 sin²θ', '(1 − tan²θ)/(1 + tan²θ)'];
            $negatives = ['sin²θ − cos²θ', '2 sin²θ − 1', '1 − 2 cos²θ'];
            $which = self::r(1, 4);
            if ($which === 1) {
                return self::mc('the formulas: which is not cos 2θ', 'Which of these is NOT equal to cos 2θ for every θ?', self::pick([...$negatives, '2 cos θ', 'cos²θ + sin²θ', '1 − sin²θ']), $forms, ['expr' => 'cos 2θ', 'not' => true, 'var' => 'θ']);
            }
            [$target, $right, $wrong] = [
                2 => ['sin 2θ', '2 sin θ cos θ', ['2 sin θ', 'sin²θ − cos²θ', '2 cos θ', 'sin θ cos θ', '2 sin²θ', '(1/2) sin θ cos θ']],
                3 => ['tan 2θ', '2 tan θ/(1 − tan²θ)', ['2 tan θ/(1 + tan²θ)', '2 tan θ', '(1 − tan²θ)/(2 tan θ)', 'tan²θ', '2 tan θ/(tan²θ − 1)', 'tan θ/(1 − tan²θ)']],
                4 => ['cos 2θ', self::pick($forms), [self::pick($negatives), '2 cos θ', 'cos²θ + sin²θ', '2 cos²θ + 1', '1 − sin²θ', '2 sin θ cos θ', 'cos²θ − 1']],
            ][$which];
            return self::mc("the formulas: $target", "Which of these is equal to $target for every θ where both are defined?", $right, $wrong, ['expr' => $target, 'var' => 'θ']);
        }
        [$left, $right, $solutions, $lost] = self::pick(self::DOUBLE_EQUATIONS);
        $equation = "$left = $right";
        if ($kind >= 13) {
            return self::whole('equation with a double angle, how many solutions', "How many solutions does $equation have with 0° ≤ θ < 360°?", count($solutions), ['equation' => [$left, $right]]);
        }
        [$text, $key] = self::angleSet($solutions);
        $shift = static fn(int $by): array => self::angleSet(array_map(static fn(int $d): int => $d + $by, $solutions));
        return self::choices('equation with a double angle, the solutions', "Solve for 0° ≤ θ < 360°:\n$equation", $text, $key, [
            self::angleSet($lost), $shift(180), self::angleSet(array_map(static fn(int $d): int => 180 - $d, $solutions)), self::angleSet(array_slice($solutions, 1)), self::angleSet(array_slice($solutions, 0, -1)),
            self::angleSet(array_diff($solutions, $lost) ?: [$solutions[0]]), $shift(90), self::angleSet([...$solutions, 90]), self::angleSet([...$solutions, 0]),
        ], ['equation' => [$left, $right]]);
    }

    // ---- half angles ------------------------------------------------------------------------

    /** Half-angle and power-reducing formulas: [what, the forms it is equal to, wrong answers (no two equal in value), kind]. */
    private const HALF_FORMULAS = [
        ['sin²x', ['(1 − cos 2x)/2'], ['(1 + cos 2x)/2', '1 − cos 2x', '(1 − sin 2x)/2', '(cos 2x − 1)/2', '(1 − cos x)/2', '1 − 2 cos 2x'], 'power reducing'],
        ['cos²x', ['(1 + cos 2x)/2'], ['(1 − cos 2x)/2', '1 + cos 2x', '(1 + sin 2x)/2', '(cos 2x − 1)/2', '(1 + cos x)/2', '2 cos 2x − 1'], 'power reducing'],
        ['sin²(x/2)', ['(1 − cos x)/2'], ['(1 + cos x)/2', '1 − cos x', '(1 − cos 2x)/2', '(1 − sin x)/2', '(cos x − 1)/2', '(1 − cos x)/4'], 'half-angle formula'],
        ['cos²(x/2)', ['(1 + cos x)/2'], ['(1 − cos x)/2', '1 + cos x', '(1 + cos 2x)/2', '(1 + sin x)/2', '(cos x − 1)/2', '(1 + cos x)/4'], 'half-angle formula'],
        ['tan(x/2)', ['sin x/(1 + cos x)', '(1 − cos x)/sin x'], ['sin x/(1 − cos x)', '(1 − sin x)/cos x', '(1/2) tan x', '(1 − cos x)/(1 + cos x)', 'sin x/(1 + sin x)', 'cos x/(1 + cos x)'], 'half-angle formula'],
        ['tan²(x/2)', ['(1 − cos x)/(1 + cos x)'], ['(1 + cos x)/(1 − cos x)', '(1 − cos x)/2', '(1 − sin x)/(1 + sin x)', '(1 − cos 2x)/(1 + cos 2x)', 'sin x/(1 + cos x)', '(1/2) tan²x'], 'half-angle formula'],
    ];

    private static function gen_half_angle(): ?array {
        $kind = self::r(1, 12);
        $sign = static fn(float $x): int => $x > 0 ? 1 : -1;
        if ($kind <= 4) {
            [$lo, $hi] = self::pick([[0, 90], [90, 180], [180, 270], [180, 270], [270, 360], [270, 360], [-90, 0], [-180, -90], [360, 450]]);
            $mid = deg2rad(($lo + $hi) / 2);
            [$cs, $ss, $hc, $hs] = [$sign(cos($mid)), $sign(sin($mid)), $sign(cos($mid / 2)), $sign(sin($mid / 2))];
            $range = self::between(self::dg($lo), self::dg($hi), true, 'θ');
            if ($kind === 3) {
                [$a, $b, $c] = self::triple();
                [$num, $den] = [$c - $cs * $b, $ss * $a];
                return self::typed('tan of half an angle', 'cos θ = ' . self::frac($cs * $b, $c) . " and $range.\nFind tan(θ/2).", $num / $den, self::frac($num, $den),
                    ['from' => 'cos', 'value' => self::frac($cs * $b, $c), 'lo' => $lo, 'hi' => $hi, 'ask' => 'tan'], ['/'], 'like −3/2');
            }
            if ($kind === 4) {
                [$a, $b, $q] = self::triple();
                $p = $cs * $b;
                [$from, $value] = ['sin', self::frac($ss * $a, $q)];
            } else {
                [$p, $q] = self::pick([[7, 25], [1, 9], [7, 9], [1, 8], [119, 169], [17, 25], [1, 3], [3, 5], [4, 5], [1, 4], [7, 8], [23, 25], [31, 49], [2, 3]]);
                $p *= $cs;
                [$from, $value] = ['cos', self::frac($p, $q)];
            }
            $ask = self::pick(['sin', 'cos']);
            [$sinH, $cosH] = [[$hs, 2 * $q, ($q - $p) * 2 * $q], [$hc, 2 * $q, ($q + $p) * 2 * $q]];
            [$right, $other] = $ask === 'sin' ? [$sinH, $cosH] : [$cosH, $sinH];
            $c = static fn(array $t): array => [self::surd(...$t), round(self::valT($t), 6)];
            $neg = static fn(array $t): array => [-$t[0], $t[1], $t[2]];
            $notHalved = [$right[0], $q, ($ask === 'sin' ? $q - $p : $q + $p) * $q];
            return self::choices("$ask of half an angle, from $from θ", "$from θ = $value and $range.\nFind $ask(θ/2).", $c($right)[0], $c($right)[1],
                [$c($neg($right)), $c($other), $c($neg($other)), $c([$p, 2 * $q, 1]), $c([-$p, 2 * $q, 1]), $c($notHalved), $c($neg($notHalved))],
                ['from' => $from, 'value' => $value, 'lo' => $lo, 'hi' => $hi, 'ask' => $ask]);
        }
        if ($kind <= 7 || $kind >= 11) {
            // Half of 30°, 45° and their relatives.
            $h = self::pick([30, 45, 150, 135, 210, 225, 330, 315]);
            $rad = $h % 45 === 0 ? 2 : 3;
            $angle = $h / 2;
            $radians = self::r(1, 4) === 1;
            $at = static fn(string $f, bool $squared = false): string => $radians ? $f . ($squared ? '²' : '') . '(' . self::pi($h, 360) . ')' : $f . ($squared ? '² ' : ' ') . self::dg($angle);
            $cosPositive = $h < 90 || $h > 270;
            if ($kind >= 11) {
                // sin² and cos² of it: no root to take, so no sign to choose.
                $f = self::pick(['sin', 'cos']);
                $plus = ($f === 'cos') === $cosPositive;
                $expr = $at($f, true);
                return self::typed('square of a half angle', "Find the exact value of $expr.", (2 + ($plus ? 1 : -1) * sqrt($rad)) / 4, '(2 ' . ($plus ? '+' : '−') . " √$rad)/4", ['expr' => $expr], ['√', '/'], 'like (2 − √3)/4');
            }
            $small = min($angle, 180 - $angle) < 45;
            $negative = $angle > 90;
            if ($kind === 7) {
                $families = [2 => ['√2 − 1', '√2 + 1', '1 − √2', '−√2 − 1'], 3 => ['2 − √3', '2 + √3', '√3 − 2', '−2 − √3']];
                $right = $families[$rad][($small ? 0 : 1) + ($negative ? 2 : 0)];
                $expr = $at('tan');
                return self::mcFirst('exact value of tan, half of a special angle', "Find the exact value of $expr.", $right, array_values(array_diff($families[$rad], [$right])), $families[5 - $rad], ['expr' => $expr]);
            }
            $f = self::pick(['sin', 'cos']);
            $form = static fn(bool $neg, bool $plus, int $r): string => ($neg ? '−' : '') . '√(2 ' . ($plus ? '+' : '−') . " √$r)/2";
            $plus = ($f === 'cos') === $cosPositive;
            $neg = $f === 'cos' && $negative;
            $expr = $at($f);
            return self::mcFirst("exact value of $f, half of a special angle", "Find the exact value of $expr.", $form($neg, $plus, $rad), [$form(!$neg, $plus, $rad), $form($neg, !$plus, $rad), $form(!$neg, !$plus, $rad)],
                [$form($neg, $plus, 5 - $rad), $form(!$neg, $plus, 5 - $rad), $form($neg, !$plus, 5 - $rad), $form(!$neg, !$plus, 5 - $rad)], ['expr' => $expr]);
        }
        if ($kind <= 9) {
            [$what, $forms, $wrong, $name] = self::pick(self::HALF_FORMULAS);
            $v = self::pick(['x', 'θ']);
            return self::mc($name, 'Which of these is equal to ' . self::sub($what, $v) . " for every $v where both are defined?", self::sub(self::pick($forms), $v), self::subAll($wrong, $v), ['expr' => self::sub($what, $v), 'var' => $v]);
        }
        $lo = 90 * self::r(0, 7);
        return self::fixed('signs of the functions of half an angle', 'If ' . self::between(self::dg($lo), self::dg($lo + 90), true, 'θ') . ', then:',
            ['sin(θ/2) > 0 and cos(θ/2) > 0', 'sin(θ/2) > 0 and cos(θ/2) < 0', 'sin(θ/2) < 0 and cos(θ/2) < 0', 'sin(θ/2) < 0 and cos(θ/2) > 0', 'the signs cannot be determined'], intdiv($lo, 180), ['lo' => $lo, 'hi' => $lo + 90]);
    }

    // ---- trig form ---------------------------------------------------------------------------

    /** A number at a special angle whose two parts are short to write: [modulus, degrees]. */
    private static function special(): array {
        $d = self::pick([0, 30, 45, 60, 90, 120, 135, 150, 180, 210, 225, 240, 270, 300, 315, 330]);
        if ($d % 90 === 0) {
            return [[self::r(1, 9)], $d];
        }
        return [$d % 90 === 45 ? self::pick([[1, 2], [2, 2], [3, 2], [4, 2], [5, 2], [2], [4]]) : self::pick([[2], [4], [6], [8], [10], [2, 3], [1]]), $d];
    }

    /** An answer in trig form, with what tells it apart: [text, the point]. */
    private static function tc(array $r, int $d): array {
        return [self::cis($r, self::mod360($d)), self::ckOf($r, $d)];
    }

    /** An answer in the form a + bi, at a special angle: [text, the point]. */
    private static function rc(array $r, int $d): array {
        return [self::pol($r, $d), self::ckOf($r, $d)];
    }

    private const TRIG_FORM = 'r cis θ with r > 0 and 0° ≤ θ < 360°';

    private static function gen_cis_form(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 4 || $kind === 6 || $kind === 12) {
            [$r, $d] = self::special();
            if ($kind === 12) {
                [$r, $d] = [[self::r(1, 9)], self::pick([90, 180, 270])];
            }
            $z = self::pol($r, $d);
            if ($kind === 6) {
                return self::whole('argument', "Find the argument θ of z = $z, in degrees, with 0° ≤ θ < 360°.", $d, ['z' => $z]);
            }
            if ($kind <= 2 || $kind === 12) {
                $r2 = self::rpow($r, 2);
                [$right, $key] = self::tc($r, $d);
                return self::choices($kind === 12 ? 'a number on an axis, to trig form' : 'a + bi to trig form', "Write $z in trig form, " . self::TRIG_FORM . '.', $right, $key,
                    [self::tc($r, 180 - $d), self::tc($r, $d + 180), self::tc($r, 360 - $d), self::tc($r2, $d), self::tc($r, 90 - $d), self::tc($r, $d + 90), self::tc($r, $d + 270), self::tc($r2, 180 - $d)], ['z' => $z]);
            }
            if ($d % 90 === 0 && self::r(1, 2) === 1) {
                return null;
            }
            $z = self::cis($r, $d);
            [$right, $key] = self::rc($r, $d);
            return self::choices('trig form to a + bi', "Write $z in the form a + bi.", $right, $key,
                [self::rc($r, 180 - $d), self::rc($r, $d + 180), self::rc($r, 360 - $d), self::rc($r, 90 - $d), self::rc($r, $d + 90), self::rc($r, 270 - $d), self::rc([1], $d), self::rc(self::rpow($r, 2), $d)], ['z' => $z]);
        }
        if ($kind === 5) {
            [$a, $b] = [self::nz(-7, 7), self::nz(-7, 7)];
            $z = self::cx($a, $b);
            return self::typed('modulus', "Find the modulus |z| of z = $z.", sqrt($a * $a + $b * $b), self::surd(1, 1, $a * $a + $b * $b), ['z' => $z], ['√'], 'like 5 or 2√3');
        }
        $r = [self::r(2, 9)];
        if ($kind <= 8) {
            $d = 5 * self::r(1, 71);
            if ($d % 45 === 0) {
                return null;
            }
            $z = self::cis($r, $d);
            $ask = self::pick(['conjugate', 'negative']);
            [$right, $key] = self::tc($r, $ask === 'conjugate' ? -$d : $d + 180);
            return self::choices("the $ask in trig form", "z = $z. Write " . ($ask === 'conjugate' ? 'the conjugate of z' : '−z') . ' in trig form, ' . self::TRIG_FORM . '.', $right, $key,
                [self::tc($r, -$d), self::tc($r, $d + 180), self::tc($r, 180 - $d), self::tc($r, 90 - $d), self::tc($r, $d + 90), self::tc([1, 1, $r[0]], $d), self::tc([1, 1, $r[0]], -$d)], ['z' => $z, 'ask' => $ask]);
        }
        if ($kind <= 10) {
            $d = 5 * self::r(1, 71);
            $big = $d + 360 * self::pick([1, 1, 2, -1, -2]);
            $z = self::cis($r, $big);
            if ($kind === 10) {
                return self::whole('coterminal argument, typed', "$z = " . self::m($r[0]) . ' cis θ with 0° ≤ θ < 360°. Find θ, in degrees.', $d, ['z' => $z]);
            }
            [$right, $key] = self::tc($r, $d);
            return self::choices('coterminal argument', "Which of these is equal to $z?", $right, $key,
                [self::tc($r, $d + 180), self::tc($r, -$d), self::tc($r, 180 - $d), self::tc($r, $d + 90), self::tc($r, $d + 270), self::tc($r, $d + 60), self::tc($r, abs($big))], ['z' => $z]);
        }
        // What the notation means.
        $d = 10 * self::r(1, 35);
        if ($d % 90 === 0) {
            return null;
        }
        [$n, $deg] = [$r[0], self::dg($d)];
        $z = self::cis($r, $d);
        return self::mc('what cis means', "$z means:", "$n(cos $deg + i sin $deg)",
            ["$n cos $deg + i sin $deg", "$n(sin $deg + i cos $deg)", 'cos ' . self::dg($n * $d) . ' + i sin ' . self::dg($n * $d), "$n(cos $deg − i sin $deg)", "($n cos $deg)(i sin $deg)", "$n(cos $deg + sin $deg)"], ['z' => $z]);
    }

    // ---- products and quotients in trig form ---------------------------------------------

    /** Numbers at special angles that are short in the form a + bi. */
    private const SHORT = [[[1, 2], 45], [[1, 2], 135], [[1, 2], 225], [[1, 2], 315], [[2], 30], [[2], 60], [[2], 120], [[2], 150], [[2], 210], [[2], 240], [[2], 300], [[2], 330], [[2], 90], [[3], 270], [[2, 2], 45], [[2, 2], 315]];

    private static function gen_cis_multiply(): ?array {
        $kind = self::r(1, 12);
        [$a, $b] = [5 * self::r(2, 70), 5 * self::r(2, 70)];
        $form = 'Give the answer as ' . self::TRIG_FORM . '.';
        if ($kind <= 2) {
            [$r1, $r2] = [self::r(2, 6), self::r(2, 6)];
            $z = [self::cis([$r1], $a), self::cis([$r2], $b)];
            [$right, $key] = self::tc([$r1 * $r2], $a + $b);
            return self::choices('product, in trig form', "Multiply: ($z[0])($z[1])\n$form", $right, $key,
                [self::tc([$r1 + $r2], $a + $b), self::tc([$r1 * $r2], $a * $b), self::tc([$r1 * $r2], $a - $b), self::tc([$r1 + $r2], $a * $b), self::tc([$r1 * $r2], $a + $b + 180), self::tc([$r1 + $r2], $a - $b), self::tc([$r1 * $r2], $b - $a)],
                ['z' => $z, 'op' => '×']);
        }
        if ($kind <= 4) {
            [$r2, $k] = [self::r(2, 5), self::r(2, 5)];
            $r1 = $r2 * $k;
            $z = [self::cis([$r1], $a), self::cis([$r2], $b)];
            [$right, $key] = self::tc([$k], $a - $b);
            return self::choices('quotient, in trig form', "Divide: ($z[0]) ÷ ($z[1])\n$form", $right, $key,
                [self::tc([$r1 - $r2], $a - $b), self::tc([$k], $a + $b), self::tc([$k], $b - $a), self::tc([$r1 * $r2], $a - $b), self::tc([$r1 - $r2], $b - $a), self::tc([$k], $a - $b + 180), self::tc([$r1 * $r2], $a + $b)],
                ['z' => $z, 'op' => '÷']);
        }
        if ($kind <= 6) {
            // The angle comes out special: the answer in the form a + bi.
            $total = self::pick([0, 30, 45, 60, 90, 120, 135, 150, 180, 210, 225, 240, 270, 300, 315, 330]);
            $divide = $kind === 6;
            $a = self::mod360($divide ? $total + $b : $total - $b);
            if ($a % 15 === 0 || $b % 15 === 0) {
                return null;
            }
            [$r2, $k] = [self::r(2, 5), self::r(2, 4)];
            $r1 = $divide ? $r2 * $k : $k;
            $modulus = $divide ? $k : $r1 * $r2;
            $z = [self::cis([$r1], $a), self::cis([$r2], $b)];
            [$right, $key] = self::rc([$modulus], $total);
            $other = $divide ? $r1 - $r2 : $r1 + $r2;
            return self::choices(($divide ? 'quotient' : 'product') . ', to a + bi', ($divide ? "Divide: ($z[0]) ÷ ($z[1])" : "Multiply: ($z[0])($z[1])") . "\nGive the answer in the form a + bi.", $right, $key,
                [self::rc([$modulus], -$total), self::rc([$modulus], $total + 180), self::rc([$modulus], 90 - $total), self::rc([$modulus], $total + 90), self::rc([$other], $total), self::rc([$other], -$total), self::rc([$modulus], 180 - $total)],
                ['z' => $z, 'op' => $divide ? '÷' : '×']);
        }
        $r = [self::r(2, 9)];
        $z = self::cis($r, $a);
        if ($kind === 7) {
            if ($a % 90 === 0) {
                return null;
            }
            $inverse = [1, 1, $r[0]];
            [$right, $key] = self::tc($inverse, -$a);
            return self::choices('reciprocal', "Write 1/($z) in trig form.\n$form", $right, $key,
                [self::tc($inverse, $a), self::tc($r, -$a), self::tc($inverse, $a + 180), self::tc($inverse, 180 - $a), self::tc($r, $a + 180), self::tc($r, $a)], ['z' => [$z], 'op' => 'reciprocal']);
        }
        if ($kind === 8) {
            if ($a % 45 === 0) {
                return null;
            }
            [$name, $turn] = self::pick([['iz', 90], ['−iz', 270], ['z/i', 270], ['i²z', 180], ['i³z', 270], ['iz', 90]]);
            [$right, $key] = self::tc($r, $a + $turn);
            return self::choices('multiplying by a power of i', "z = $z. Write $name in trig form.\n$form", $right, $key,
                [self::tc($r, $a + 90), self::tc($r, $a + 180), self::tc($r, $a + 270), self::tc($r, -$a), self::tc($r, 90 - $a), self::tc($r, $a)], ['z' => [$z], 'op' => $name]);
        }
        if ($kind === 9) {
            $r = self::pick([[2], [3], [4], [5], [1, 2], [1, 3], [6]]);
            $z = self::cis($r, $a);
            $n = $r[0] * ($r[1] ?? 1);
            [$right, $key] = self::tc(self::rpow($r, 2), 2 * $a);
            return self::choices('square', "Write ($z)² in trig form.\n$form", $right, $key,
                [self::tc([2 * $n], 2 * $a), self::tc(self::rpow($r, 2), $a), self::tc([2 * $n], $a), self::tc(self::rpow($r, 2), 2 * $a + 180), self::tc(self::rpow($r, 2), $a * $a), self::tc($r, 2 * $a), self::tc(self::rpow($r, 2), $a + 180)],
                ['z' => [$z], 'op' => 'square']);
        }
        if ($kind === 10) {
            [$r1, $r2] = [self::r(2, 9), self::r(2, 9)];
            $z = [self::cis([$r1], $a), self::cis([$r2], $b)];
            $divide = self::r(1, 2) === 1;
            return self::whole('argument of a ' . ($divide ? 'quotient' : 'product') . ', typed', ($divide ? "z = ($z[0]) ÷ ($z[1])" : "z = ($z[0])($z[1])") . "\nFind the argument θ of z, in degrees, with 0° ≤ θ < 360°.",
                self::mod360($divide ? $a - $b : $a + $b), ['z' => $z, 'op' => $divide ? '÷' : '×']);
        }
        // Two numbers given as a + bi: change each to trig form first.
        [$r1, $a] = self::pick(self::SHORT);
        [$r2, $b] = self::pick(self::SHORT);
        [$n, $rad] = [$r1[0] * $r2[0], ($r1[1] ?? 1) * ($r2[1] ?? 1)];
        $modulus = $rad === 4 ? [2 * $n] : [$n, $rad];
        $z = [self::pol($r1, $a), self::pol($r2, $b)];
        [$right, $key] = self::tc($modulus, $a + $b);
        return self::choices('product of two numbers a + bi, by trig form', "Write the product in trig form (change each factor to trig form first):\n($z[0])($z[1])\n$form", $right, $key,
            [self::tc($modulus, $a - $b), self::tc($modulus, $a + $b + 180), self::tc($modulus, $a * $b), self::tc($modulus, $b - $a), self::tc([$n * 2, $rad === 4 ? 1 : $rad], $a + $b), self::tc($modulus, 180 - $a - $b), self::tc($modulus, -$a - $b),
             self::tc([$r1[0] + $r2[0]], $a + $b)], ['z' => $z, 'op' => '×']);
    }

    // ---- De Moivre's Theorem ---------------------------------------------------------------

    /** Numbers at special angles, off the axes, that are short in the form a + bi. */
    private const BASES = [[[1, 2], 45], [[1, 2], 135], [[1, 2], 225], [[1, 2], 315], [[2], 30], [[2], 60], [[2], 120], [[2], 150], [[2], 210], [[2], 240], [[2], 300], [[2], 330]];

    private static function gen_demoivre(): ?array {
        $kind = self::r(1, 12);
        $form = 'Give the answer as ' . self::TRIG_FORM . '.';
        if ($kind <= 2) {
            $r = self::pick([[1], [2], [2], [3], [1, 2], [1, 3]]);
            [$d, $n] = [5 * self::r(2, 70), self::r(2, 6)];
            $z = self::cis($r, $d);
            $rn = self::rpow($r, $n);
            $times = [$r[0] * $n, $r[1] ?? 1];
            [$right, $key] = self::tc($rn, $n * $d);
            return self::choices('power, in trig form', 'Write ' . self::pw("($z)", $n) . " in trig form.\n$form", $right, $key,
                [self::tc($times, $n * $d), self::tc($rn, $d), self::tc($rn, $d + $n), self::tc($times, $d), self::tc($rn, $n * $d + 180), self::tc(self::rpow($r, $n - 1), $n * $d), self::tc(self::rpow($r, $n + 1), $n * $d), self::tc($r, $n * $d)],
                ['z' => $z, 'n' => $n]);
        }
        if ($kind <= 5) {
            [$r, $d] = self::pick(self::BASES);
            $n = self::r(3, 12);
            $z = self::pol($r, $d);
            $rn = self::rpow($r, $n);
            [$right, $key] = self::rc($rn, $n * $d);
            return self::choices('power of a + bi', 'Find ' . self::pw("($z)", $n) . ' in the form a + bi.', $right, $key,
                [self::rc($rn, -$n * $d), self::rc($rn, $n * $d + 180), self::rc($rn, $n * $d + 90), self::rc($rn, $n * $d - 90), self::rc([$r[0] * $n, $r[1] ?? 1], $n * $d), self::rc($rn, $d), self::rc(self::rpow($r, $n - 1), $n * $d),
                 self::rc(self::rpow($r, $n + 1), $n * $d)], ['z' => $z, 'n' => $n]);
        }
        if ($kind === 6) {
            // A number on the unit circle to a large power: only the angle matters.
            $d = self::pick([30, 45, 60, 120, 135, 150, 210, 225, 240, 300, 315, 330]);
            $n = self::r(13, 100);
            $z = self::pol([1], $d);
            [$right, $key] = self::rc([1], $n * $d);
            return self::choices('large power on the unit circle', 'Find ' . self::pw("($z)", $n) . ' in the form a + bi.', $right, $key,
                [self::rc([1], $n * $d + 180), self::rc([1], -$n * $d), self::rc([1], $n * $d + 90), self::rc([1], $n * $d - 90), self::rc([1], $d), self::rc([1], ($n + 1) * $d), self::rc([1], 0), self::rc([1], 180), self::rc([1], 90)],
                ['z' => $z, 'n' => $n]);
        }
        if ($kind === 7) {
            [$base, $d, $n] = [self::pick([2, 3, 4, 5, 10]), 5 * self::r(2, 70), self::r(2, 4)];
            if ($base ** $n > 1000) {
                return null;
            }
            $z = self::cis([$base], $d);
            $small = [1, 1, $base ** $n];
            [$right, $key] = self::tc($small, -$n * $d);
            return self::choices('negative power', 'Write ' . self::pw("($z)", -$n) . " in trig form.\n$form", $right, $key,
                [self::tc([$base ** $n], -$n * $d), self::tc($small, $n * $d), self::tc([1, 1, $base * $n], -$n * $d), self::tc($small, -$d), self::tc([$base ** $n], $n * $d), self::tc($small, 180 - $n * $d), self::tc([1, 1, $base * $n], $n * $d)],
                ['z' => $z, 'n' => -$n]);
        }
        if ($kind === 8) {
            if (self::r(1, 3) === 1) {
                [$r, $d] = self::pick(self::BASES);
                [$z, $square, $n] = [self::pol($r, $d), $r[0] * $r[0] * ($r[1] ?? 1), self::r(2, 8)];
            } else {
                [$a, $b] = self::pick([[1, 1], [1, -1], [3, 4], [-3, 4], [1, 2], [2, -1], [1, 3], [2, 2], [4, -3], [1, -2], [3, -1], [5, 12], [-2, 3], [0, 2], [3, 0]]);
                [$z, $square, $n] = [self::cx($a, $b), $a * $a + $b * $b, self::r(2, 6)];
            }
            $root = (int)round(sqrt($square));
            if ($root * $root !== $square && $n % 2 === 1) {
                $n++;
            }
            $value = $root * $root === $square ? $root ** $n : $square ** intdiv($n, 2);
            if ($value > 5000) {
                return null;
            }
            return self::whole('modulus of a power', 'Find the modulus of ' . self::pw("($z)", $n) . '.', $value, ['z' => $z, 'n' => $n]);
        }
        if ($kind === 9) {
            $n = self::r(2, 9);
            if (self::r(1, 2) === 1) {
                [$r, $d] = self::pick(self::BASES);
                $z = self::pol($r, $d);
            } else {
                $d = 5 * self::r(2, 70);
                $z = self::cis([self::r(1, 3)], $d);
            }
            return self::whole('argument of a power', 'Find the argument of ' . self::pw("($z)", $n) . ', in degrees, with 0° ≤ θ < 360°.', self::mod360($n * $d), ['z' => $z, 'n' => $n]);
        }
        // The first power that lands on an axis.
        $want = self::pick(['a real number', 'purely imaginary (a real number times i, and not 0)', 'a positive real number']);
        if (self::r(1, 3) === 1) {
            [$r, $d] = self::pick(self::BASES);
            $z = self::pol($r, $d);
        } else {
            $d = self::pick([10, 12, 15, 18, 20, 24, 30, 36, 40, 45, 50, 54, 60, 72, 75, 80, 100, 120, 135, 150, 210, 240, 315]);
            $z = self::cis([self::r(1, 3)], $d);
        }
        $n = 0;
        for ($i = 1; $i <= 60 && $n === 0; $i++) {
            $at = self::mod360($i * $d);
            if ($want === 'a real number' ? $at % 180 === 0 : ($want === 'a positive real number' ? $at === 0 : $at % 180 === 90)) {
                $n = $i;
            }
        }
        if ($n === 0) {
            return null;
        }
        return self::whole('smallest power that is ' . explode(' (', $want)[0], "z = $z\nWhat is the smallest positive whole number n for which zⁿ is $want?", $n, ['z' => $z, 'want' => $want]);
    }

    // ---- all the roots of a complex number ---------------------------------------------------

    private const ORDINAL = [2 => 'square', 3 => 'cube', 4 => 'fourth', 5 => 'fifth', 6 => 'sixth', 8 => 'eighth', 9 => 'ninth', 10 => 'tenth', 12 => 'twelfth'];

    /** Numbers whose roots are at special angles: [n, the number, the modulus of its n-th roots, its argument, its modulus]. */
    private const ROOT_TARGETS = [
        [3, '8', [2], 0, 8], [3, '−8', [2], 180, 8], [3, '27', [3], 0, 27], [3, '−27', [3], 180, 27], [3, 'i', [1], 90, 1], [3, '−i', [1], 270, 1], [3, '8i', [2], 90, 8], [3, '−8i', [2], 270, 8],
        [3, '1', [1], 0, 1], [3, '−1', [1], 180, 1], [3, '64', [4], 0, 64], [3, '27i', [3], 90, 27],
        [4, '16', [2], 0, 16], [4, '−16', [2], 180, 16], [4, '−4', [1, 2], 180, 4], [4, '−64', [2, 2], 180, 64], [4, '1', [1], 0, 1], [4, '81', [3], 0, 81], [4, '−1', [1], 180, 1], [4, '4', [1, 2], 0, 4],
        [2, 'i', [1], 90, 1], [2, '−i', [1], 270, 1], [2, '−9', [3], 180, 9], [2, '2i', [1, 2], 90, 2], [2, '−2i', [1, 2], 270, 2], [2, '8i', [2, 2], 90, 8], [2, '−8i', [2, 2], 270, 8], [2, '−16', [4], 180, 16],
        [2, '18i', [3, 2], 90, 18], [2, '4i', [2], 90, 4],
        [6, '1', [1], 0, 1], [6, '−1', [1], 180, 1], [6, '64', [2], 0, 64], [6, '−64', [2], 180, 64],
    ];

    /** Several numbers of one modulus, in trig form or in the form a + bi: [the list, what tells it apart]. @param int[] $angles */
    private static function rootList(array $r, array $angles, bool $rect): array {
        $angles = array_values(array_unique(array_map(static fn(int $d): int => self::mod360($d), $angles)));
        sort($angles);
        return [implode(', ', array_map(static fn(int $d): string => $rect ? self::pol($r, $d) : self::cis($r, $d), $angles)), array_map(static fn(int $d): array => self::ckOf($r, $d), $angles)];
    }

    /** $count angles, $step apart, from $first. @return int[] */
    private static function spaced(int $first, int $step, int $count): array {
        return array_map(static fn(int $k): int => $first + $k * $step, range(0, $count - 1));
    }

    /** A real or imaginary number of modulus $size at 0°, 90°, 180° or 270°: "32", "32i", "−32", "−i". */
    private static function onAxis(int $size, int $d): string {
        return ($d >= 180 ? '−' : '') . ($d % 180 === 0 ? (string)$size : ($size === 1 ? '' : (string)$size) . 'i');
    }

    private static function gen_complex_roots(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 3 || $kind === 6) {
            $n = self::pick($kind === 3 ? [3, 4, 5, 6, 8, 9, 10, 12] : [3, 4, 5, 6]);
            $base = self::r(2, $n >= 5 ? 2 : 4);
            $first = 5 * self::r(1, intdiv(360, 5 * $n) - 1);
            $c = self::r(1, 3) === 1 ? self::onAxis($base ** $n, self::pick([0, 180])) : self::cis([$base ** $n], $n * $first);
            $name = self::ORDINAL[$n];
            if ($kind === 1) {
                $c = self::pick([$c, '1', '−1', 'i', '2 + 3i', '−7']);
                return self::whole('how many roots', 'How many different complex numbers z satisfy ' . self::pw('z', $n) . " = $c?", $n, ['n' => $n, 'c' => $c, 'ask' => 'count']);
            }
            if ($kind === 2) {
                return self::whole('modulus of the roots', "The $name roots of $c all have the same modulus. What is it?", $base, ['n' => $n, 'c' => $c, 'ask' => 'modulus']);
            }
            if ($kind === 3) {
                return self::whole('spacing of the roots', "The $name roots of a complex number are equally spaced around a circle centred at 0.\nHow many degrees apart are two neighbouring $name roots of $c?", intdiv(360, $n),
                    ['n' => $n, 'c' => $c, 'ask' => 'spacing']);
            }
            // The root in one quadrant.
            $c = self::cis([$base ** $n], $n * $first);
            $angles = self::spaced($first, intdiv(360, $n), $n);
            $angle = self::pick($angles);
            $quadrant = intdiv($angle, 90) + 1;
            if ($angle % 90 === 0 || count(array_filter($angles, static fn(int $d): bool => $d % 90 !== 0 && intdiv($d, 90) + 1 === $quadrant)) !== 1) {
                return null;
            }
            return self::whole('the root in a quadrant', "Exactly one of the $name roots of $c is in " . self::quadrantName($quadrant) . '. What is its argument, in degrees?', $angle, ['n' => $n, 'c' => $c, 'ask' => 'quadrant', 'quadrant' => $quadrant]);
        }
        if ($kind <= 5) {
            // The arguments of the roots.
            $n = self::pick([2, 3, 4, 5, 6, 8]);
            $step = intdiv(360, $n);
            $first = 5 * self::r(1, intdiv($step, 5) - 1);
            $base = self::r(2, $n >= 5 ? 2 : 4);
            $c = self::cis([$base ** $n], $n * $first);
            $list = static function (array $angles): array {
                $angles = array_values(array_unique(array_map(static fn(int $d): int => self::mod360($d), $angles)));
                sort($angles);
                return [implode(', ', array_map(static fn(int $d): string => self::dg($d), $angles)), $angles];
            };
            [$right, $key] = $list(self::spaced($first, $step, $n));
            return self::choices('arguments of the roots', 'The ' . self::ORDINAL[$n] . " roots of $c are $base cis θ for which angles θ?", $right, $key, [
                $list(self::spaced($n * $first, $step, $n)), $list(self::spaced($first, $first, $n)), $list(self::spaced($first, intdiv($step, 2), $n)), $list([$first, $first + 180]), $list(self::spaced($first + intdiv($step, 2), $step, $n)),
                $list(self::spaced($first, 90, min($n, 4))), $list(self::spaced(0, $step, $n)), $list(self::spaced($first, 360, 1)),
            ], ['n' => $n, 'c' => $c, 'modulus' => $base]);
        }
        if ($kind <= 9) {
            [$n, $c, $r, $theta, $size] = self::pick(self::ROOT_TARGETS);
            $step = intdiv(360, $n);
            $first = intdiv($theta, $n);
            $angles = self::spaced($first, $step, $n);
            $name = self::ORDINAL[$n];
            if ($kind === 9) {
                // One of them, among numbers that are not roots.
                $root = self::pick($angles);
                $others = array_values(array_diff([0, 30, 45, 60, 90, 120, 135, 150, 180, 210, 225, 240, 270, 300, 315, 330], $angles));
                $wrong = array_map(static fn(int $d): array => self::rc($r, $d), [$root + 180, -$root, 90 - $root, $theta, ...array_slice(self::shuffled($others), 0, 3)]);
                array_push($wrong, self::rc([$size], $root), self::rc([$size], $first));
                $wrong = array_values(array_filter($wrong, static fn(array $w): bool => !in_array($w[1], array_map(static fn(int $d): array => self::ckOf($r, $d), $angles), false)));
                [$right, $key] = self::rc($r, $root);
                return self::choices("which is a root", "Which of these is a $name root of $c?", $right, $key, $wrong, ['n' => $n, 'c' => $c]);
            }
            if ($n === 6 && $size !== 1) {
                return null;            // six of them are too long to read, except the roots of 1 and of −1
            }
            [$right, $key] = self::rootList($r, $angles, true);
            $half = self::spaced($first + intdiv($step, 2), $step, $n);
            $wrong = [self::rootList($r, $half, true), self::rootList($r, self::spaced($theta, $step, $n), true), self::rootList([$size], $angles, true), self::rootList($r, [$first], true), self::rootList([$size], $half, true),
                      self::rootList($r, [$first + 180], true), self::rootList($r, [$first, -$first], true)];
            if ($n > 2) {
                array_push($wrong, self::rootList($r, [$first, $first + 180], true), self::rootList($r, self::spaced($first + 90, $step, $n), true), self::rootList($r, self::spaced($first, 2 * $step, $n), true));
            }
            return self::choices('all the roots, in the form a + bi', self::r(1, 2) === 1 ? 'Solve over the complex numbers: ' . self::pw('x', $n) . " = $c" : "Find all the $name roots of $c.", $right, $key, $wrong, ['n' => $n, 'c' => $c]);
        }
        if ($kind === 10) {
            // xⁿ = a real or an imaginary number, the answers in trig form.
            [$n, $theta] = self::pick([[3, 0], [3, 90], [3, 180], [3, 270], [4, 0], [4, 180], [5, 0], [5, 90], [5, 180], [5, 270], [6, 0], [6, 90], [6, 180], [6, 270]]);
            $base = self::r(1, $n >= 5 ? 2 : 3);
            $c = self::onAxis($base ** $n, $theta);
            [$step, $first] = [intdiv(360, $n), intdiv($theta, $n)];
            [$right, $key] = self::rootList([$base], self::spaced($first, $step, $n), false);
            return self::choices('all the roots, in trig form', 'Solve over the complex numbers, with the answers in trig form: ' . self::pw('x', $n) . " = $c", $right, $key, [
                self::rootList([$base], self::spaced($theta, $step, $n), false), self::rootList([$base], self::spaced($first + intdiv($step, 2), $step, $n), false), self::rootList([$base], self::spaced($first, intdiv($step, 2), $n), false),
                self::rootList([$base ** $n], self::spaced($first, $step, $n), false), self::rootList([$base], self::spaced(0, $step, $n), false), self::rootList([$base], self::spaced($first, 90, $n), false),
                self::rootList([$base], self::spaced(90, $step, $n), false), self::rootList([$base ** $n], self::spaced($theta, $step, $n), false),
            ], ['n' => $n, 'c' => $c]);
        }
        if ($kind === 11) {
            $shapes = [3 => 'an equilateral triangle', 4 => 'a square', 5 => 'a regular pentagon', 6 => 'a regular hexagon', 8 => 'a regular octagon'];
            $n = self::pick(array_keys($shapes));
            $base = self::r(2, $n >= 6 ? 2 : 3);
            $c = self::onAxis($base ** $n, self::pick([0, 180]));
            $answer = static fn(int $sides, int $radius): string => $shapes[$sides] . " with its corners on the circle of radius $radius centred at 0";
            $others = array_slice(self::shuffled(array_values(array_diff(array_keys($shapes), [$n]))), 0, 2);
            return self::mc('the polygon of the roots', 'In the complex plane, the ' . self::ORDINAL[$n] . " roots of $c are the corners of:", $answer($n, $base),
                [$answer($n, $base ** $n), $answer($n, $base * $n), $answer($others[0], $base), $answer($others[1], $base), $answer($others[0], $base ** $n), $answer($n, 1)], ['n' => $n, 'c' => $c]);
        }
        // What the roots add up to and multiply to.
        $n = self::pick([3, 3, 4]);
        $m = self::r(1, $n === 3 ? 5 : 3);
        $sign = self::pick([1, -1]);
        $c = $sign * $m ** $n;
        $ask = self::pick($n === 3 ? ['sum of all', 'product of all', 'sum of the two that are not real', 'product of the two that are not real'] : ['sum of all', 'product of all']);
        $value = ['sum of all' => 0, 'product of all' => ($n % 2 === 1 ? 1 : -1) * $c, 'sum of the two that are not real' => -$sign * $m, 'product of the two that are not real' => $m * $m][$ask];
        $what = explode(' ', $ask)[0];
        $name = self::ORDINAL[$n];
        $prompt = str_ends_with($ask, 'all') ? "Find the $what of all $n $name roots of " . self::m($c) . '.' : "Find the $what of the two $name roots of " . self::m($c) . ' that are not real.';
        return self::whole("roots: $ask", $prompt, $value, ['n' => $n, 'c' => self::m($c), 'ask' => $ask]);
    }
}
