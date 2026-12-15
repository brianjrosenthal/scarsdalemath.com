<?php
declare(strict_types=1);

/**
 * Unit 8 of "Hard Algebra II" (HardAlgebra2Puzzles): circular functions.
 * Right triangle trigonometry, angles in standard position, radians and arc
 * length, the unit circle, one function from another, the reciprocal
 * functions, the graphs of y = a sin bx and y = a cos bx, the inverse
 * functions, and trigonometric equations. Everything is exact: special
 * angles and Pythagorean triples, no calculator.
 *
 * An exact value is kept as [num, den, rad], which is num√rad/den (val(),
 * simp()); null is "undefined". Angles are whole numbers of degrees inside
 * and are written in degrees or radians (ang()).
 *
 * 'given' holds, for the tests, what is on the page: 'fn' and 'angle' (a
 * function and an angle as written), 'expr' (an expression as written),
 * 'equation' and 'unit' (an equation to be solved on one turn), 'sides' (of
 * a right triangle), and so on, kind by kind.
 */
final class HardAlgebra2Circular {
    use HardAlgebra2Core;

    public const UNIT = 'circular';

    public const SKILLS = [
        'ha2_right_triangle_trig' => ['title' => 'Right triangle trigonometry',
            'trick' => 'SOH-CAH-TOA: sin = opposite/hypotenuse, cos = adjacent/hypotenuse, tan = opposite/adjacent; csc, sec and cot are their reciprocals. Find the third side with the Pythagorean theorem first. The two acute angles add to 90°, so sin A = cos B. In a 30°-60°-90° triangle the sides are 1, √3, 2 (the 1 is opposite the 30°); in a 45°-45°-90° triangle they are 1, 1, √2. An angle of depression from the top equals the angle of elevation from the bottom.'],
        'ha2_angles' => ['title' => 'Angles in standard position',
            'trick' => 'Add or subtract 360° (2π) until the angle is between 0° and 360°: that angle is coterminal, and its quadrant is the quadrant. Every coterminal angle is θ + 360°k. The reference angle is the acute angle between the terminal side and the x-axis: θ in quadrant I, 180° − θ in II, θ − 180° in III, 360° − θ in IV. A quadrantal angle (a multiple of 90°) lies on an axis, in no quadrant. In radians, π ≈ 3.14: an angle of 2 radians is in quadrant II.'],
        'ha2_radians' => ['title' => 'Radians, arc length and the wrapping function',
            'trick' => 'π radians = 180°. Degrees to radians: multiply by π/180. Radians to degrees: multiply by 180/π. One radian is the angle whose arc is as long as the radius (about 57°). Arc length is s = rθ with θ in RADIANS: convert degrees first. Wrapping a length t around the unit circle from (1, 0) lands on the point (cos t, sin t).'],
        'ha2_unit_circle' => ['title' => 'Exact values on the unit circle',
            'trick' => 'The point of the unit circle at angle θ is (cos θ, sin θ), and tan θ = sin θ/cos θ. Find the reference angle (sin 30° = 1/2, sin 45° = √2/2, sin 60° = √3/2, and the cosines run the other way; tan 30° = √3/3, tan 45° = 1, tan 60° = √3), then take the sign from the quadrant: All Students Take Calculus (all positive in I, only sin in II, only tan in III, only cos in IV).'],
        'ha2_trig_identity_values' => ['title' => 'One function from another',
            'trick' => 'sin²θ + cos²θ = 1 and tan θ = sin θ/cos θ. The identity gives the SIZE of the other function; the quadrant gives its SIGN (take the square root, then choose + or −). Or draw the reference triangle: x is the cosine side, y the sine side, with signs from the quadrant. At quadrantal angles the point is (1, 0), (0, 1), (−1, 0) or (0, −1); tan is undefined where cos is 0 (90°, 270°).'],
        'ha2_reciprocal_functions' => ['title' => 'Cosecant, secant and cotangent',
            'trick' => 'csc θ = 1/sin θ, sec θ = 1/cos θ, cot θ = cos θ/sin θ: find sin or cos first, then flip it. csc and cot are undefined where sin θ = 0 (0°, 180°), sec and tan where cos θ = 0 (90°, 270°): their graphs have vertical asymptotes there. |sec θ| ≥ 1 and |csc θ| ≥ 1 always. 1 + tan²θ = sec²θ and 1 + cot²θ = csc²θ. sec and csc have period 2π; tan and cot have period π.'],
        'ha2_trig_graphs' => ['title' => 'Graphs of y = a sin bx and y = a cos bx',
            'trick' => 'The amplitude is |a|, the period is 2π/|b| (360°/|b| in degrees), and b is the frequency: the number of cycles in 2π. The five key points of a cycle are a quarter of a period apart (the critical value interval). Sine starts at 0 going up; cosine starts at its maximum; a negative a turns the graph upside down. Adding d moves it up d: the maximum is d + |a| and the minimum is d − |a|. Tangent is different: y = a tan bx has period π/|b| (not 2π/|b|), NO amplitude, zeros where bx = πk and vertical asymptotes where bx = π/2 + πk.'],
        'ha2_inverse_trig' => ['title' => 'Inverse trigonometric functions',
            'trick' => 'Arcsin x is the ONE angle from −π/2 to π/2 whose sine is x; Arccos x is the one from 0 to π; Arctan x is the one strictly between −π/2 and π/2. So for a negative x, Arcsin and Arctan give a negative angle and Arccos gives an angle in quadrant II. Arcsin(sin θ) is θ only when θ is already in that range. For cos(Arcsin(3/5)), draw the triangle. Arcsin and Arccos take only numbers from −1 to 1.'],
        'ha2_trig_equations' => ['title' => 'Trigonometric equations',
            'trick' => 'Isolate the trig function, find the reference angle, and take EVERY angle in the interval, in each quadrant where the sign is right. Never divide by sin θ or cos θ: move everything to one side and factor, or you lose roots. A value outside −1 to 1 gives no solution for sin or cos. For sin 2θ, solve for 2θ from 0° to 720° and then halve. With two different functions, use sin²θ + cos²θ = 1 to get one. For ALL solutions, add the period to each solution of one turn: + 2πk for sin and cos (two families), + πk for tan (one family); for sin 2x, divide the 2πk by 2 as well.'],
    ];

    public const LESSONS = [
        'ha2_right_triangle_trig' => [
            ['In right triangle ABC the right angle is at C, AC = 5 and AB = 13. Find tan A.', ['The missing leg: BC = √(13² − 5²) = √144 = 12.', 'For angle A, the opposite side is BC = 12 and the adjacent side is AC = 5.', 'tan = opposite/adjacent.'], '12/5'],
            ['A is an acute angle and sin A = 2/3. Find cos A.', ['Opposite 2, hypotenuse 3, so the adjacent side is √(9 − 4) = √5.', 'cos = adjacent/hypotenuse.'], '√5/3'],
            ['A right triangle has an acute angle of 30°, and the leg next to that angle is 6. How long is the leg opposite it?', ['In a 30°-60°-90° triangle the sides are 1 : √3 : 2, and the leg next to the 30° angle is the √3 one.', 'So the short leg is 6/√3 = 6√3/3.'], '2√3'],
            ['From the top of a cliff 40 m high, the angle of depression of a boat is 30°. How far is the boat from the foot of the cliff?', ['The angle of depression from the top equals the angle of elevation from the boat: 30°.', 'tan 30° = 40/d, so d = 40/tan 30° = 40 ÷ (√3/3).'], '40√3 m'],
        ],
        'ha2_angles' => [
            ['In which quadrant is an angle of −830°?', ['Add 360° until it is between 0° and 360°: −830° + 1080° = 250°.', '250° is between 180° and 270°.'], 'Quadrant III'],
            ['Find the reference angle of 11π/6.', ['11π/6 is just short of 2π, so it is in quadrant IV.', 'Reference angle: 2π − 11π/6.'], 'π/6'],
            ['Find the reference angle of −5π/4.', ['Coterminal: −5π/4 + 2π = 3π/4, in quadrant II.', 'Reference angle: π − 3π/4.'], 'π/4'],
            ['In which quadrant is an angle of 4 radians?', ['π ≈ 3.14 and 3π/2 ≈ 4.71.', '4 is between them.'], 'Quadrant III'],
        ],
        'ha2_radians' => [
            ['Convert 75° to radians.', ['Multiply by π/180: 75π/180.', 'Divide top and bottom by 15.'], '5π/12'],
            ['How many degrees is an angle of 3 radians?', ['Multiply by 180/π.', 'There is no π to cancel, so it stays (it is about 172°).'], '540/π'],
            ['A circle has radius 12. How long is the arc cut off by a central angle of 150°?', ['s = rθ needs radians: 150° = 5π/6.', 's = 12 · 5π/6.'], '10π'],
            ['Wrap a length of 5π/6 around the unit circle, starting at (1, 0). Where do you land?', ['On the unit circle an arc of length t is an angle of t radians: 5π/6 is 150°, in quadrant II, with reference angle 30°.', 'The point is (cos t, sin t).'], '(−√3/2, 1/2)'],
        ],
        'ha2_unit_circle' => [
            ['Find sin 210°.', ['210° is in quadrant III, and its reference angle is 210° − 180° = 30°.', 'sin 30° = 1/2, and sine is negative in quadrant III.'], '−1/2'],
            ['Find cos(−3π/4).', ['−3π/4 is −135°: quadrant III, reference angle 45°.', 'cos 45° = √2/2, and cosine is negative in quadrant III.'], '−√2/2'],
            ['Find tan(5π/3).', ['5π/3 is 300°: quadrant IV, reference angle 60°.', 'tan 60° = √3, and tangent is negative in quadrant IV.'], '−√3'],
            ['Which angles from 0° to 360° have cos θ = −1/2?', ['cos 60° = 1/2, so the reference angle is 60°.', 'Cosine is negative in quadrants II and III: 180° − 60° and 180° + 60°.'], '120° and 240°'],
        ],
        'ha2_trig_identity_values' => [
            ['sin θ = −3/5 and θ is in quadrant III. Find cos θ and tan θ.', ['cos²θ = 1 − 9/25 = 16/25, so cos θ = ±4/5.', 'In quadrant III cosine is negative: cos θ = −4/5.', 'tan θ = sin θ/cos θ = (−3/5) ÷ (−4/5).'], 'cos θ = −4/5 and tan θ = 3/4'],
            ['tan θ = −5/12 and cos θ > 0. Find sin θ.', ['Tangent negative and cosine positive: quadrant IV, where sine is negative.', 'Reference triangle: opposite 5, adjacent 12, hypotenuse 13.'], '−5/13'],
            ['sin θ = 1/3 and θ is in quadrant II. Find cos θ.', ['cos²θ = 1 − 1/9 = 8/9, so cos θ = ±√8/3 = ±2√2/3.', 'Cosine is negative in quadrant II.'], '−2√2/3'],
            ['Find tan 270°.', ['At 270° the point of the unit circle is (0, −1): sin is −1 and cos is 0.', 'tan = sin/cos would divide by 0.'], 'undefined'],
        ],
        'ha2_reciprocal_functions' => [
            ['Find sec 150°.', ['cos 150° = −cos 30° = −√3/2.', 'Flip it: −2/√3 = −2√3/3.'], '−2√3/3'],
            ['Find csc(7π/6).', ['7π/6 is 210°, and sin 210° = −1/2.', 'Flip it.'], '−2'],
            ['tan θ = 3 and θ is in quadrant III. Find sec θ.', ['sec²θ = 1 + tan²θ = 1 + 9 = 10, so sec θ = ±√10.', 'In quadrant III cosine, and so secant, is negative.'], '−√10'],
            ['Where are the vertical asymptotes of y = csc x?', ['csc x = 1/sin x is undefined where sin x = 0.', 'sin x = 0 at x = 0, ±π, ±2π, ...'], 'x = πk for every integer k'],
        ],
        'ha2_trig_graphs' => [
            ['Find the amplitude and the period of y = −3 sin 2x.', ['Amplitude: |−3| = 3 (it is never negative).', 'Period: 2π/2.'], 'amplitude 3, period π'],
            ['What is the critical value interval of y = 4 cos(x/2)?', ['Period: 2π ÷ (1/2) = 4π.', 'The five key points are a quarter of a period apart.'], 'π'],
            ['What is the smallest positive x at which y = −2 sin 3x reaches its maximum?', ['The period is 2π/3; a quarter of it is π/6.', 'Because of the minus sign the graph goes DOWN first: minimum at π/6, back to 0 at π/3, maximum at three quarters of a period.'], 'π/2'],
            ['A sinusoid has amplitude 3 and period π, and it is at its maximum at x = 0. Find an equation.', ['It starts at its maximum: a cosine with a positive a.', 'b = 2π/period = 2.'], 'y = 3 cos 2x'],
            ['Find the period of y = tan(x/2) + 2 and its vertical asymptotes nearest x = 0.', ['For tangent the period is π/|b|, not 2π/|b|: π ÷ (1/2) = 2π.', 'tan u has asymptotes at u = −π/2 and u = π/2: x/2 = ±π/2.', 'The + 2 only moves the graph up 2. Tangent has no amplitude.'], 'period 2π; asymptotes x = −π and x = π'],
        ],
        'ha2_inverse_trig' => [
            ['Find Arcsin(−1/2).', ['The answer must be between −π/2 and π/2.', 'sin(π/6) = 1/2, so the angle is −π/6 (not 7π/6 or 11π/6, which are outside the range).'], '−π/6'],
            ['Find Arccos(−√2/2).', ['The answer must be between 0 and π.', 'cos(π/4) = √2/2, and cosine is negative in quadrant II: π − π/4.'], '3π/4'],
            ['Find tan(Arccos(−5/13)).', ['Arccos of a negative number is an angle in quadrant II: x = −5 and r = 13, so y = 12.', 'tan = y/x.'], '−12/5'],
            ['Find Arcsin(sin(5π/6)).', ['sin(5π/6) = 1/2.', 'Arcsin(1/2) is the angle between −π/2 and π/2 whose sine is 1/2.'], 'π/6 (not 5π/6)'],
        ],
        'ha2_trig_equations' => [
            ['Solve 2 sin θ − 1 = 0 for 0° ≤ θ < 360°.', ['sin θ = 1/2: the reference angle is 30°.', 'Sine is positive in quadrants I and II.'], 'θ = 30° or θ = 150°'],
            ['Solve 2 cos²θ − cos θ = 0 for 0° ≤ θ < 360°.', ['Do NOT divide by cos θ. Factor: cos θ (2 cos θ − 1) = 0.', 'cos θ = 0 gives 90° and 270°; cos θ = 1/2 gives 60° and 300°.'], 'θ = 60° or θ = 90° or θ = 270° or θ = 300°'],
            ['Solve sin 2θ = 1/2 for 0° ≤ θ < 360°.', ['2θ runs from 0° to 720°: 2θ = 30°, 150°, 390°, 510°.', 'Halve each.'], 'θ = 15° or θ = 75° or θ = 195° or θ = 255°'],
            ['Solve 2 cos²θ + sin θ = 1 for 0° ≤ θ < 360°.', ['Replace cos²θ by 1 − sin²θ: 2 − 2 sin²θ + sin θ = 1, so 2 sin²θ − sin θ − 1 = 0.', 'Factor: (2 sin θ + 1)(sin θ − 1) = 0, so sin θ = −1/2 or sin θ = 1.'], 'θ = 90° or θ = 210° or θ = 330°'],
            ['Find ALL solutions of sin 2x = 1 (k stands for every integer).', ['sin u = 1 only at u = π/2, and then every 2π: 2x = π/2 + 2πk.', 'Divide EVERYTHING by 2, the 2πk too.', 'Check: on 0 ≤ x < 2π that gives π/4 and 5π/4, two solutions.'], 'x = π/4 + πk'],
        ],
    ];

    /** Questions written by hand: [the question, the answer, the wrong answers]. */
    public const BANKS = [
        'ha2_radians' => [
            ['One radian is the measure of a central angle whose arc is as long as:', 'the radius of the circle', ['the diameter of the circle', 'the circumference of the circle', 'half the circumference', 'π times the radius', '1/360 of the circumference']],
            ['About how many degrees is one radian?', 'about 57°', ['about 3.14°', 'about 0.017°', 'exactly 60°', 'about 90°', 'about 180°']],
            ['How many radians are there in one full turn?', '2π', ['π', '360', '1', 'π/2', '180/π']],
            ['The wrapping function winds the number line around the unit circle. Why do t and t + 2π always land on the same point?', 'The circumference of the unit circle is 2π, so 2π more is exactly one lap', ['The radius of the unit circle is 2π', 'The area of the unit circle is 2π', '2π radians is half a turn', 'They do not: it is t and t + π that land on the same point']],
            ['An arc is exactly as long as the radius of its circle. What is its central angle?', '1 radian', ['1 degree', 'π radians', '60°', '2π radians', '1/π radians']],
            ['Which of these angles is the largest?', '3 radians', ['90°', 'π/2 radians', '150°', '2 radians', '5π/6 radians']],
        ],
        'ha2_reciprocal_functions' => [
            ['The graph of y = sec x never has a y-value:', 'strictly between −1 and 1', ['greater than 1', 'less than −1', 'equal to 1', 'equal to −1', 'greater than 2']],
            ['Between its asymptotes at x = 0 and x = π, the graph of y = csc x is:', 'a U-shape opening upward, with lowest point (π/2, 1)', ['a U-shape opening downward, with highest point (π/2, −1)', 'an arch from 0 up to 1 and back down to 0', 'a curve falling from left to right through (π/2, 0)', 'a curve rising from left to right through (π/2, 0)']],
            ['Between its asymptotes at x = 0 and x = π, the graph of y = cot x is:', 'a curve falling from left to right through (π/2, 0)', ['a curve rising from left to right through (π/2, 0)', 'a U-shape opening upward, with lowest point (π/2, 1)', 'a U-shape opening downward, with highest point (π/2, −1)', 'an arch from 0 up to 1 and back down to 0']],
            ['Where does the graph of y = sec x touch the graph of y = cos x?', 'wherever cos x = 1 or cos x = −1', ['wherever cos x = 0', 'only at x = 0', 'nowhere', 'wherever sin x = 1 or sin x = −1']],
            ['The graph of y = csc x has its vertical asymptotes exactly where the graph of y = sin x:', 'crosses the x-axis', ['has a maximum', 'has a minimum', 'has a maximum or a minimum', 'crosses the y-axis only']],
        ],
        'ha2_trig_graphs' => [
            ['A function f is periodic with period p when p is the smallest positive number such that, for every x:', 'f(x + p) = f(x)', ['f(x) + p = f(x)', 'f(px) = f(x)', 'f(x + p) = f(x) + p', 'f(p) = 0', 'f(−x) = f(x)']],
            ['What is the period of y = tan x?', 'π', ['2π', 'π/2', '4π', 'it is not periodic']],
            ['How does the graph of y = −2 cos x differ from the graph of y = 2 cos x?', 'It is reflected in the x-axis', ['It is reflected in the y-axis', 'It is shifted down 2', 'Its amplitude is −2 instead of 2', 'Its period is half as long', 'It is the same graph']],
            ['In y = a sin bx with b > 0, the number b tells you:', 'how many full cycles fit in an interval of length 2π', ['the period', 'the amplitude', 'the highest value of y', 'how far apart the zeros are', 'how many full cycles fit in an interval of length 1']],
            ['Which of these functions is NOT periodic?', 'y = x sin x', ['y = sin x', 'y = tan x', 'y = 3 cos 2x + 1', 'y = sec x', 'y = |sin x|']],
            ['How is the graph of y = cos x related to the graph of y = sin x?', 'It is the sine graph shifted π/2 to the left', ['It is the sine graph shifted π/2 to the right', 'It is the sine graph reflected in the x-axis', 'It is the sine graph shifted π to the left', 'It is the sine graph stretched upward']],
        ],
        'ha2_inverse_trig' => [
            ['Why is sine restricted to −π/2 ≤ x ≤ π/2 before its inverse function Arcsin is defined?', 'On that interval sine takes each value from −1 to 1 exactly once, so the inverse is a function', ['Sine is only defined on that interval', 'Sine is positive on that interval', 'That interval is one full period of sine', 'Outside that interval sine is greater than 1']],
            ['Unrestricted, arcsin(1/2) means EVERY angle whose sine is 1/2. Which describes them all (k is any integer)?', 'π/6 + 2πk and 5π/6 + 2πk', ['π/6 + 2πk only', 'π/6 + πk', 'π/6 + 2πk and −π/6 + 2πk', 'π/3 + 2πk and 2π/3 + 2πk', 'π/6 only']],
            ['The unrestricted inverse of sine (y = arcsin x: every angle y whose sine is x) is a relation and not a function because:', 'one x gives many values of y', ['one y gives many values of x', 'it is not defined at x = 0', 'its graph has asymptotes', 'its graph is a straight line']],
            ['The graph of y = Arccos x runs from:', '(−1, π) down to (1, 0)', ['(−1, 0) up to (1, π)', '(−1, −π/2) up to (1, π/2)', '(−1, π/2) down to (1, −π/2)', '(0, 1) down to (π, −1)']],
            ['The graph of y = Arctan x has:', 'horizontal asymptotes y = π/2 and y = −π/2', ['vertical asymptotes x = π/2 and x = −π/2', 'horizontal asymptotes y = 1 and y = −1', 'no asymptotes', 'one horizontal asymptote, y = π']],
            ['Unrestricted, arccos(0) means every angle whose cosine is 0. Which describes them all (k is any integer)?', 'π/2 + πk', ['π/2 only', 'πk', 'π/2 + 2πk', '2πk', '0 only']],
        ],
    ];

    private const FNS = ['sin', 'cos', 'tan', 'csc', 'sec', 'cot'];
    private const CO = ['sin' => 'cos', 'cos' => 'sin', 'tan' => 'cot', 'cot' => 'tan', 'sec' => 'csc', 'csc' => 'sec'];
    private const RECIPROCAL = ['sin' => 'csc', 'csc' => 'sin', 'cos' => 'sec', 'sec' => 'cos', 'tan' => 'cot', 'cot' => 'tan'];
    /** Which of x and y decide a function's sign: its family. */
    private const FAMILY = ['sin' => 'y', 'csc' => 'y', 'cos' => 'x', 'sec' => 'x', 'tan' => 'xy', 'cot' => 'xy'];
    private const TRIPLES = [[3, 4, 5], [5, 12, 13], [8, 15, 17], [7, 24, 25], [20, 21, 29]];
    private const QUADRANTS = ['Quadrant I', 'Quadrant II', 'Quadrant III', 'Quadrant IV'];
    private const ROMAN = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];

    // ---- exact values -----------------------------------------------------------------

    /** num√rad/den with the squares taken out of the root and in lowest terms: [num, den, rad]. */
    private static function simp(int $num, int $den, int $rad = 1): array {
        if ($num === 0) {
            return [0, 1, 1];
        }
        for ($p = 2; $p * $p <= $rad; $p++) {
            while ($rad % ($p * $p) === 0) {
                $rad = intdiv($rad, $p * $p);
                $num *= $p;
            }
        }
        if ($den < 0) {
            [$num, $den] = [-$num, -$den];
        }
        $g = self::gcd($num, $den);
        return [intdiv($num, $g), intdiv($den, $g), $rad];
    }

    /** One exact value divided by another; null when the second is 0. */
    private static function sdiv(array $a, array $b): ?array {
        return $b[0] === 0 ? null : self::simp($a[0] * $b[1], $a[1] * $b[0] * $b[2], $a[2] * $b[2]);
    }

    private static function smul(array $a, array $b): array {
        return self::simp($a[0] * $b[0], $a[1] * $b[1], $a[2] * $b[2]);
    }

    private static function neg(array $a): array {
        return [-$a[0], $a[1], $a[2]];
    }

    private static function txt(?array $v): string {
        return $v === null ? 'undefined' : self::surd($v[0], $v[1], $v[2]);
    }

    private static function num(array $v): float {
        return $v[0] * sqrt($v[2]) / $v[1];
    }

    /** What tells two answers apart: the value, or 'undefined'. */
    private static function key(?array $v) {
        return $v === null ? 'undefined' : round(self::num($v), 6);
    }

    /** [how a value is written, what it comes to], for choices(). */
    private static function cand(?array $v): array {
        return [self::txt($v), self::key($v)];
    }

    private static function norm(int $d): int {
        return (($d % 360) + 360) % 360;
    }

    /** The exact value of a function at a multiple of 30° or 45°; null where it is undefined. */
    private static function val(string $fn, int $d): ?array {
        $d = self::norm($d);
        if ($fn === 'sin') {
            $ref = $d <= 90 ? $d : ($d <= 180 ? 180 - $d : ($d <= 270 ? $d - 180 : 360 - $d));
            [$n, $den, $rad] = [0 => [0, 1, 1], 30 => [1, 2, 1], 45 => [1, 2, 2], 60 => [1, 2, 3], 90 => [1, 1, 1]][$ref];
            return [$d > 180 ? -$n : $n, $den, $rad];
        }
        if ($fn === 'cos') {
            return self::val('sin', $d + 90);
        }
        [$s, $c] = [self::val('sin', $d), self::val('cos', $d)];
        switch ($fn) {
            case 'tan':
                return self::sdiv($s, $c);
            case 'cot':
                return self::sdiv($c, $s);
            case 'sec':
                return self::sdiv([1, 1, 1], $c);
            default:
                return self::sdiv([1, 1, 1], $s);
        }
    }

    /** A multiple of 30° or of 45° from $lo to $hi. */
    private static function special(int $lo, int $hi): int {
        $step = self::pick([30, 45]);
        return $step * self::r(intdiv($lo, $step), intdiv($hi, $step));
    }

    /** An angle as it is written: "210°", or in radians "7π/6". */
    private static function ang(int $d, bool $rad): string {
        return $rad ? self::pi($d, 180) : self::m($d) . '°';
    }

    /** A function of an angle: "sin 210°", "cos(7π/6)", "tan(−45°)". */
    private static function f(string $fn, string $angle): string {
        return preg_match('/^−|\//u', $angle) === 1 ? "$fn($angle)" : "$fn $angle";
    }

    /** A function from the sides of a triangle, or from a point (x = adjacent, y = opposite, r): [num, den]. */
    private static function ratio(string $fn, int $opp, int $adj, int $hyp): array {
        return ['sin' => [$opp, $hyp], 'cos' => [$adj, $hyp], 'tan' => [$opp, $adj], 'csc' => [$hyp, $opp], 'sec' => [$hyp, $adj], 'cot' => [$adj, $opp]][$fn];
    }

    private static function isSquare(int $n): bool {
        $root = (int)round(sqrt($n));
        return $root * $root === $n;
    }

    /** At most four wrong answers for choices(): all of $must that are new, then enough of $rest. Each is [text, key]. */
    private static function forced(array $must, array $rest, $rightKey): array {
        $taken = [json_encode($rightKey) => true];
        $out = [];
        foreach ([...self::shuffled($must), ...self::shuffled($rest)] as $c) {
            $id = json_encode($c[1]);
            if (!isset($taken[$id]) && count($out) < 4) {
                $taken[$id] = true;
                $out[] = $c;
            }
        }
        return $out;
    }

    // ---- right triangle trigonometry ------------------------------------------------------

    private static function gen_right_triangle_trig(): ?array {
        $kind = self::r(1, 10);
        [$a, $b, $c] = self::pick(self::TRIPLES);
        if (self::r(1, 2) === 1) {
            [$a, $b] = [$b, $a];
        }
        // Triangle ABC, right angle at C: BC = a is opposite A, AC = b is next to A, AB = c.
        $intro = 'In right triangle ABC the right angle is at C';
        if ($kind <= 2) {
            $scale = self::pick([1, 1, 1, 2]);
            $all = ['AC' => $b * $scale, 'BC' => $a * $scale, 'AB' => $c * $scale];
            $names = self::pick([['AC', 'BC'], ['AC', 'AB'], ['BC', 'AB']]);
            $sides = [$names[0] => $all[$names[0]], $names[1] => $all[$names[1]]];
            $fn = self::pick(self::FNS);
            $angle = self::pick(['A', 'B']);
            [$n, $d] = $angle === 'A' ? self::ratio($fn, $a, $b, $c) : self::ratio($fn, $b, $a, $c);
            return self::typed($names[1] === 'AB' ? 'a function from a leg and the hypotenuse' : 'a function from the two legs',
                "$intro, {$names[0]} = {$sides[$names[0]]} and {$names[1]} = {$sides[$names[1]]}. Find $fn $angle.", $n / $d, self::frac($n, $d),
                ['sides' => $sides, 'fn' => $fn, 'angle' => $angle], ['/'], 'like 5/13');
        }
        if ($kind === 3) {
            // A side that is a root: the six functions of A as exact values.
            if (self::r(1, 2) === 1) {
                [$p, $q] = [self::r(1, 6), self::r(1, 6)];
                $n = $p * $p + $q * $q;
                $sides = ['AC' => $q, 'BC' => $p];
                $vals = ['sin' => self::simp($p, $n, $n), 'cos' => self::simp($q, $n, $n), 'tan' => self::simp($p, $q), 'cot' => self::simp($q, $p), 'csc' => self::simp(1, $p, $n), 'sec' => self::simp(1, $q, $n)];
            } else {
                $h = self::r(3, 9);
                $l = self::r(1, $h - 1);
                $n = $h * $h - $l * $l;
                if (self::r(1, 2) === 1) {
                    $sides = ['AC' => $l, 'AB' => $h];
                    $vals = ['sin' => self::simp(1, $h, $n), 'cos' => self::simp($l, $h), 'tan' => self::simp(1, $l, $n), 'cot' => self::simp($l, $n, $n), 'csc' => self::simp($h, $n, $n), 'sec' => self::simp($h, $l)];
                } else {
                    $sides = ['BC' => $l, 'AB' => $h];
                    $vals = ['sin' => self::simp($l, $h), 'cos' => self::simp(1, $h, $n), 'tan' => self::simp($l, $n, $n), 'cot' => self::simp(1, $l, $n), 'csc' => self::simp($h, $l), 'sec' => self::simp($h, $n, $n)];
                }
            }
            if (self::isSquare($n)) {
                return null;
            }
            $angle = self::pick(['A', 'B']);
            if ($angle === 'B') {
                $vals = array_combine(array_keys($vals), array_map(static fn(string $fn): array => $vals[self::CO[$fn]], array_keys($vals)));
            }
            $fn = self::pick(array_keys(array_filter($vals, static fn(array $v): bool => $v[2] > 1)));
            $wrong = [];
            foreach ($vals as $other => $v) {
                if ($other !== $fn) {
                    $wrong[] = self::cand($v);
                }
            }
            [$s1, $s2] = array_values($sides);
            $wrong[] = self::cand(self::simp(min($s1, $s2), $s1 + $s2));
            $names = array_keys($sides);
            return self::choices('a function when a side is a root', "$intro, {$names[0]} = $s1 and {$names[1]} = $s2. Find $fn $angle.", self::txt($vals[$fn]), self::key($vals[$fn]), $wrong,
                ['sides' => $sides, 'fn' => $fn, 'angle' => $angle]);
        }
        if ($kind === 4) {
            $from = self::pick(self::FNS);
            $ask = self::pick(array_values(array_diff(self::FNS, [$from, self::RECIPROCAL[$from]])));
            [$n, $d] = self::ratio($from, $a, $b, $c);
            [$an, $ad] = self::ratio($ask, $a, $b, $c);
            return self::typed('one function from another', "A is an acute angle of a right triangle, and $from A = $n/$d. Find $ask A.", $an / $ad, self::frac($an, $ad),
                ['from' => $from, 'value' => [$n, $d], 'ask' => $ask, 'of' => 'A'], ['/'], 'like 5/13');
        }
        if ($kind === 5) {
            // The other acute angle: sin A = cos B, tan A = cot B, sec A = csc B.
            $from = self::pick(self::FNS);
            $ask = self::pick([self::CO[$from], self::CO[$from], $from, self::pick(['sin', 'cos', 'tan'])]);
            [$n, $d] = self::ratio($from, $a, $b, $c);
            [$an, $ad] = self::ratio($ask, $b, $a, $c);
            return self::typed('the other acute angle', "$intro, and $from A = $n/$d. Find $ask B.", $an / $ad, self::frac($an, $ad),
                ['from' => $from, 'value' => [$n, $d], 'ask' => $ask, 'of' => 'B'], ['/'], 'like 5/13');
        }
        if ($kind === 6) {
            $fn = self::pick(self::FNS);
            $d = self::r(4, 86);
            if ($d === 45) {
                return null;
            }
            $co = self::CO[$fn];
            return self::whole('cofunctions of complementary angles', "$fn {$d}° = $co x°, and x is between 0 and 90. Find x.", 90 - $d, ['cofunction' => [$fn, $d, $co]]);
        }
        if ($kind === 7) {
            // A side of a 30-60-90 or 45-45-90 triangle from another.
            $angle = self::pick([30, 45, 60]);
            $names = ['opposite' => 'the leg opposite that angle', 'adjacent' => 'the leg next to that angle', 'hypotenuse' => 'the hypotenuse'];
            [$have, $ask] = array_slice(self::shuffled(array_keys($names)), 0, 2);
            $fn = ['opposite/hypotenuse' => 'sin', 'adjacent/hypotenuse' => 'cos', 'opposite/adjacent' => 'tan', 'adjacent/opposite' => 'cot', 'hypotenuse/opposite' => 'csc', 'hypotenuse/adjacent' => 'sec']["$ask/$have"];
            $k = self::r(2, 12);
            $v = self::val($fn, $angle);
            $answer = self::simp($k * $v[0], $v[1], $v[2]);
            return self::typed('a side of a special right triangle', "A right triangle has an acute angle of {$angle}°. " . ucfirst($names[$have]) . " is $k long. How long is {$names[$ask]}?",
                self::num($answer), self::txt($answer), ['special' => $angle, 'have' => $have, 'length' => $k, 'ask' => $ask], ['√', '/'], 'like 5√3 or 5√3/3');
        }
        if ($kind <= 9) {
            // Angles of elevation and depression.
            $angle = self::pick([30, 45, 60]);
            $k = self::pick([6, 9, 10, 12, 15, 18, 20, 24, 30, 40, 50, 60]);
            $scene = self::pick(['tower', 'kite', 'cliff', 'ladder', 'lighthouse']);
            if ($scene === 'ladder') {
                $k = self::r(2, 6);
            }
            [$fn, $prompt] = [
                'tower' => ['tan', "From a point on level ground $k m from the foot of a tower, the angle of elevation of the top of the tower is {$angle}°. How tall is the tower, in metres?"],
                'kite' => ['sin', "A kite string $k m long is pulled straight and makes an angle of {$angle}° with the level ground. How high above the ground is the kite, in metres?"],
                'cliff' => ['cot', "From the top of a cliff $k m high, the angle of depression of a boat at sea is {$angle}°. How far is the boat from the foot of the cliff, in metres?"],
                'ladder' => ['sec', "A ladder leans against a wall and makes an angle of {$angle}° with the level ground. Its foot is $k m from the wall. How long is the ladder, in metres?"],
                'lighthouse' => ['tan', "A buoy floats $k m from the foot of a lighthouse. From a window of the lighthouse, the angle of depression of the buoy is {$angle}°. How high above the water is the window, in metres?"],
            ][$scene];
            $v = self::val($fn, $angle);
            $answer = self::simp($k * $v[0], $v[1], $v[2]);
            return self::typed("word problem: the $scene", $prompt, self::num($answer), self::txt($answer), ['scene' => $scene, 'angle' => $angle, 'length' => $k], ['√', '/'], 'like 5√3 or 5√3/3');
        }
        // A side from a ratio and another side.
        $scale = self::r(2, 5);
        $all = ['AC' => $b * $scale, 'BC' => $a * $scale, 'AB' => $c * $scale];
        [$fn, $have, $ask] = self::pick([['sin', 'AB', 'BC'], ['cos', 'AB', 'AC'], ['tan', 'AC', 'BC'], ['sin', 'BC', 'AB'], ['cos', 'AC', 'AB'], ['tan', 'BC', 'AC'], ['sin', 'AB', 'AC'], ['tan', 'AC', 'AB']]);
        [$n, $d] = self::ratio($fn, $a, $b, $c);
        return self::whole('a side from a ratio and a side', "$intro. $fn A = $n/$d and $have = {$all[$have]}. Find $ask.", $all[$ask],
            ['from' => $fn, 'value' => [$n, $d], 'have' => [$have, $all[$have]], 'side' => $ask]);
    }

    // ---- angles in standard position --------------------------------------------------------

    private static function gen_angles(): ?array {
        $kind = self::r(1, 12);
        $where = [...self::QUADRANTS, 'On an axis: it is in no quadrant'];
        if ($kind === 1) {
            $d = self::pick([self::r(-1500, -1), self::r(361, 2000)]);
            if (self::r(1, 8) === 1) {
                $d = 90 * intdiv($d, 90);
            }
            $at = $d % 90 === 0 ? 4 : intdiv(self::norm($d), 90);
            return self::fixed('the quadrant, in degrees', 'An angle of ' . self::m($d) . '° is in standard position. Where does its terminal side lie?', $where, $at, ['angle' => self::m($d) . '°']);
        }
        if ($kind === 2) {
            $den = self::pick([3, 4, 5, 6, 8, 9]);
            $n = self::nz(-25, 35);
            if ($n > 0 && $n <= $den) {
                return null;
            }
            $turn = (($n % (2 * $den)) + 2 * $den) % (2 * $den);
            $at = (2 * $turn) % $den === 0 ? 4 : intdiv(2 * $turn, $den);
            $angle = self::pi($n, $den);
            return self::fixed('the quadrant, in radians', "An angle of $angle radians is in standard position. Where does its terminal side lie?", $where, $at, ['angle' => $angle]);
        }
        if ($kind === 3) {
            // No π in sight: π is about 3.14.
            $n = self::pick([2, 3, 4, 5, 6, 7, 8, 10, -1, -2, -3, -4, -5, -6]);
            $turn = fmod(fmod((float)$n, 2 * M_PI) + 2 * M_PI, 2 * M_PI);
            return self::fixed('the quadrant, a whole number of radians', 'An angle of ' . self::m($n) . ' radians (there is no π: just the number) is in standard position. Where does its terminal side lie?',
                $where, (int)floor($turn / (M_PI / 2)), ['angle' => self::m($n)]);
        }
        if ($kind === 4) {
            $d = self::pick([self::r(-1500, -1), self::r(361, 2000)]);
            if ($d % 360 === 0) {
                return null;
            }
            return self::whole('coterminal, from 0° to 360°', 'Which angle from 0° to 360° is coterminal with ' . self::m($d) . '°? (Type the number of degrees.)', self::norm($d), ['coterminal' => $d, 'from' => 0]);
        }
        if ($kind === 5) {
            $d = self::r(1, 1500);
            if ($d % 360 === 0) {
                return null;
            }
            return self::whole('coterminal, negative', "Which angle between −360° and 0° is coterminal with {$d}°? (Type the number of degrees.)", self::norm($d) - 360, ['coterminal' => $d, 'from' => -360]);
        }
        if ($kind === 6) {
            $den = self::pick([2, 3, 4, 6]);
            $n = self::pick([self::r(-8 * $den, -1), self::r(2 * $den + 1, 10 * $den)]);
            $turn = (($n % (2 * $den)) + 2 * $den) % (2 * $den);
            if ($turn === 0 || self::gcd($n, $den) !== 1) {
                return null;
            }
            $angle = self::pi($n, $den);
            return self::typed('coterminal, in radians', "Which angle from 0 to 2π is coterminal with $angle?", M_PI * $turn / $den, self::pi($turn, $den), ['angle' => $angle], ['π', '/'], 'like 3π/4');
        }
        if ($kind === 7) {
            $rad = self::r(1, 2) === 1;
            $d = $rad ? self::special(30, 330) : self::r(10, 350);
            if ($d % 90 === 0) {
                return null;
            }
            $wrong = [];
            foreach ([-$d, 180 - $d, $d + 180, $d + 90, $d - 90, 2 * $d, 90 - $d] as $w) {
                $wrong[] = [self::ang($w + 360 * self::r(-2, 2), $rad), self::norm($w)];
            }
            return self::choices('which angle is coterminal', 'Which of these angles is coterminal with ' . self::ang($d, $rad) . '?', self::ang($d + 360 * self::nz(-3, 3), $rad), $d, $wrong,
                ['coterminalWith' => self::ang($d, $rad)]);
        }
        if ($kind === 8) {
            $d = self::r(-800, 1000);
            if ($d % 90 === 0 || ($d > 0 && $d < 90)) {
                return null;
            }
            $turn = self::norm($d) % 180;
            return self::whole('reference angle, in degrees', 'What is the reference angle of ' . self::m($d) . '°? (Type the number of degrees.)', min($turn, 180 - $turn), ['reference' => self::m($d) . '°']);
        }
        if ($kind <= 10) {
            $den = self::pick([3, 4, 5, 6, 6, 8, 9, 12]);
            $n = self::nz(-4 * $den, 5 * $den);
            if (self::gcd($n, $den) !== 1 || ($n > 0 && 2 * $n < $den)) {
                return null;
            }
            $turn = (($n % $den) + $den) % $den;
            $ref = min($turn, $den - $turn);
            $angle = self::pi($n, $den);
            return self::typed('reference angle, in radians', "What is the reference angle of $angle?", M_PI * $ref / $den, self::pi($ref, $den), ['reference' => $angle], ['π', '/'], 'like π/6');
        }
        if ($kind === 11) {
            $write = static fn(int $d): string => self::ang($d, $d % 15 === 0 && self::r(1, 2) === 1);
            $right = $write(90 * self::pick([-7, -6, -5, -4, -3, -2, -1, 5, 6, 7, 8, 9, 10, 11]));
            $wrong = array_map($write, [135, 400, 1000, 300, -120, 225, 585, -200, 60, 315, 750, -45, 120, 800, -330, 495, 1200, -600, 50, 100]);
            return self::mc('which angle is quadrantal', 'Which of these angles is quadrantal (in standard position, its terminal side lies on an axis)?', $right, $wrong, ['quadrantal' => true]);
        }
        // Every coterminal angle at once.
        if (self::r(1, 2) === 1) {
            $d = self::r(10, 350);
            if ($d % 90 === 0) {
                return null;
            }
            return self::mc('every coterminal angle', "Which expression gives every angle coterminal with {$d}°, and no other, when k is any integer?", "{$d}° + 360°k",
                ["{$d}° + 180°k", "{$d}° + 90°k", "{$d}°k", "360° + {$d}°k", "−{$d}° + 360°k", "{$d}° + 720°k"], ['base' => "{$d}°", 'turn' => 360]);
        }
        $den = self::pick([3, 4, 5, 6]);
        $n = self::r(1, 2 * $den - 1);
        if (self::gcd($n, $den) !== 1) {
            return null;
        }
        $a = self::pi($n, $den);
        return self::mc('every coterminal angle', "Which expression gives every angle coterminal with $a, and no other, when k is any integer?", "$a + 2πk",
            ["$a + πk", "$a + πk/2", "−$a + 2πk", "$a + 4πk", "$a + 360k"], ['base' => $a, 'turn' => '2π']);
    }

    // ---- radians ------------------------------------------------------------------------------

    /** The point of the unit circle at an angle, among the points that mistakes land on. */
    private static function pointChoices(string $kind, string $prompt, int $d, array $given): ?array {
        [$c, $s] = [self::val('cos', $d), self::val('sin', $d)];
        $pt = static fn(array $x, array $y): array => ['(' . self::txt($x) . ', ' . self::txt($y) . ')', [self::key($x), self::key($y)]];
        [$right, $rightKey] = $pt($c, $s);
        [$zero, $one] = [[0, 1, 1], [1, 1, 1]];
        $wrong = [$pt($s, $c), $pt(self::neg($c), $s), $pt($c, self::neg($s)), $pt(self::neg($c), self::neg($s)), $pt(self::neg($s), $c), $pt($s, self::neg($c))];
        $axes = [$pt($one, $zero), $pt($zero, $one), $pt(self::neg($one), $zero), $pt($zero, self::neg($one))];
        return self::choices($kind, $prompt, $right, $rightKey, self::forced($wrong, $axes, $rightKey), $given);
    }

    private static function gen_radians(): ?array {
        $kind = self::r(1, 16);
        if ($kind === 1) {
            $d = self::pick([15, 18, 20, 36]) * self::nz(-12, 30);
            if (abs($d) > 720) {
                return null;
            }
            return self::typed('degrees to radians', 'Convert ' . self::m($d) . '° to radians.', M_PI * $d / 180, self::pi($d, 180), ['degrees' => $d], ['π', '/'], 'like 5π/12');
        }
        if ($kind === 2) {
            $d = self::pick([15, 18, 20, 36]) * self::nz(-12, 30);
            if (abs($d) > 720) {
                return null;
            }
            $angle = self::pi($d, 180);
            return self::whole('radians to degrees', "Convert $angle radians to degrees. (Type the number of degrees.)", $d, ['radians' => $angle]);
        }
        if ($kind === 3) {
            $n = self::r(2, 6);
            $c = static fn(string $text, float $value): array => [$text, round($value, 6)];
            $wrong = [$c(self::pi($n, 180), $n * M_PI / 180), $c((string)(180 * $n), 180.0 * $n), $c((180 * $n) . 'π', 180 * $n * M_PI), $c("{$n}π", $n * M_PI), $c('π/' . (180 * $n), M_PI / (180 * $n)), $c("180/π", 180 / M_PI)];
            if (180 % $n === 0) {
                $wrong[] = $c(intdiv(180, $n) . '/π', 180 / $n / M_PI);
            }
            return self::choices('radians with no π, to degrees', "How many degrees is an angle of $n radians?", (180 * $n) . '/π', round(180 * $n / M_PI, 6), $wrong, ['radians' => (string)$n]);
        }
        if ($kind === 4) {
            $d = self::pick([2, 3, 4, 5, 6, 8, 9, 10, 12]);
            $c = static fn(string $text, float $value): array => [$text, round($value, 6)];
            $wrong = [$c((180 * $d) . '/π', 180 * $d / M_PI), $c("{$d}π", $d * M_PI), $c(self::frac(180, $d) . 'π', 180 / $d * M_PI), $c((string)$d, (float)$d), $c(self::pi($d, 360), $d * M_PI / 360), $c(self::pi($d, 90), $d * M_PI / 90)];
            if (180 % $d !== 0) {
                array_splice($wrong, 2, 1);
            }
            return self::choices('a few degrees, to radians', "How many radians is an angle of {$d}°?", self::pi($d, 180), round($d * M_PI / 180, 6), $wrong, ['degrees' => $d]);
        }
        if ($kind === 5) {
            return self::bank('ha2_radians');
        }
        $r = self::r(2, 12);
        [$n, $den] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [5, 4], [1, 6], [5, 6], [7, 6], [3, 2], [4, 3], [5, 3], [1, 1]]);
        $theta = self::pi($n, $den);
        if ($kind === 6) {
            if (self::r(1, 3) === 1) {
                [$n, $den] = self::pick([[2, 1], [3, 1], [3, 2], [5, 2], [4, 1], [1, 2], [5, 1]]);
                $angle = self::frac($n, $den);
                return self::typed('arc length, radians with no π', "A circle has radius $r. How long is the arc cut off by a central angle of $angle radians?", $r * $n / $den, self::frac($r * $n, $den),
                    ['radius' => $r, 'radians' => $angle]);
            }
            return self::typed('arc length, in radians', "A circle has radius $r. How long is the arc cut off by a central angle of $theta radians?", M_PI * $r * $n / $den, self::pi($r * $n, $den),
                ['radius' => $r, 'radians' => $theta], ['π', '/'], 'like 5π/2');
        }
        if ($kind === 7) {
            // The trap: s = rθ wants radians.
            $d = self::pick([30, 45, 60, 120, 135, 150, 210, 240, 20, 40, 72, 15, 75, 300]);
            $c = static fn(string $text, float $value): array => [$text, round($value, 6)];
            $wrong = [$c((string)($r * $d), (float)($r * $d)), $c(self::pi($r * $d, 360), M_PI * $r * $d / 360), $c(self::pi($r * $d, 90), M_PI * $r * $d / 90), $c(self::pi($r * $r * $d, 360), M_PI * $r * $r * $d / 360),
                $c(self::pi($d, 180), M_PI * $d / 180), $c(self::pi($r * $d, 1), M_PI * $r * $d)];
            return self::choices('arc length, angle in degrees', "A circle has radius $r. How long is the arc cut off by a central angle of {$d}°?", self::pi($r * $d, 180), round(M_PI * $r * $d / 180, 6), $wrong,
                ['radius' => $r, 'degrees' => $d]);
        }
        if ($kind === 8) {
            $s = self::r(2, 40);
            if ($s >= 6 * $r) {
                return null;
            }
            return self::typed('the angle from the arc and the radius', "An arc of length $s lies on a circle of radius $r. How many radians is its central angle?", $s / $r, self::frac($s, $r), ['radius' => $r, 'arc' => (string)$s]);
        }
        if ($kind === 9) {
            $d = self::pick([30, 45, 60, 90, 120, 135, 150, 210, 240, 270, 36, 72, 20, 40]);
            $arc = self::pi($r * $d, 180);
            return self::whole('the angle in degrees from the arc and the radius', "An arc of length $arc lies on a circle of radius $r. How many degrees is its central angle?", $d, ['radius' => $r, 'arc' => $arc, 'in' => 'degrees']);
        }
        if ($kind === 10) {
            $arc = self::pi($r * $n, $den);
            return self::whole('the radius from the arc and the angle', "On a circle, a central angle of $theta radians cuts off an arc of length $arc. What is the radius of the circle?", $r, ['arc' => $arc, 'radians' => $theta]);
        }
        if ($kind <= 13) {
            $d = self::special(-720, 1260);
            $t = self::pi($d, 180);
            return self::pointChoices('the wrapping function', "The wrapping function winds the number line around the unit circle: 0 goes to (1, 0), positive numbers wind counterclockwise and negative numbers clockwise. Which point does t = $t land on?", $d, ['t' => $t]);
        }
        if ($kind === 14) {
            [$tn, $td, $words] = self::pick([[2, 1, '2 full turns'], [3, 1, '3 full turns'], [5, 1, '5 full turns'], [1, 2, 'half a turn'], [3, 2, 'one and a half turns'], [1, 4, 'a quarter of a turn'], [3, 4, 'three quarters of a turn'], [5, 2, 'two and a half turns']]);
            $r = self::pick([2, 3, 4, 5, 6, 8, 10, 12, 20, 30]);
            return self::typed('how far a wheel rolls', "A wheel of radius $r cm rolls along the ground, without slipping, through $words. How far does it roll, in cm?", 2 * M_PI * $r * $tn / $td, self::pi(2 * $r * $tn, $td),
                ['radius' => $r, 'turns' => [$tn, $td], 'words' => $words], ['π', '/'], 'like 12π');
        }
        if ($kind === 15) {
            $d = self::pick([15, 18, 20, 30, 36, 40, 45, 60, 90]);
            $length = self::pick([6, 9, 10, 12, 18, 20, 24, 30, 36, 60]);
            return self::typed('how far a pendulum tip travels', "A pendulum $length cm long swings through an angle of {$d}°. How far does its tip travel along its arc, in cm?", M_PI * $length * $d / 180, self::pi($length * $d, 180),
                ['radius' => $length, 'degrees' => $d], ['π', '/'], 'like 5π/2');
        }
        $minutes = self::pick([5, 10, 15, 20, 25, 30, 40, 45, 50]);
        $length = self::pick([3, 6, 9, 12, 18, 24]);
        return self::typed('how far the tip of a clock hand travels', "The minute hand of a clock is $length cm long. How far does its tip travel in $minutes minutes, in cm?", 2 * M_PI * $length * $minutes / 60, self::pi(2 * $length * $minutes, 60),
            ['radius' => $length, 'minutes' => $minutes], ['π', '/'], 'like 5π/2');
    }

    // ---- the unit circle ------------------------------------------------------------------------

    /** A multiple of 30° or 45° that is not in the first quadrant's easy range (0° to 90°). */
    private static function far(int $lo = -720, int $hi = 1080): int {
        do {
            $d = self::special($lo, $hi);
        } while ($d >= 0 && $d <= 90);
        return $d;
    }

    private static function gen_unit_circle(): ?array {
        $kind = self::r(1, 12);
        $rad = self::r(1, 2) === 1;
        $d = self::far();
        $angle = self::ang($d, $rad);
        $in = $rad ? 'radians' : 'degrees';
        if ($kind <= 3) {
            $fn = self::pick(['sin', 'cos']);
            $v = self::val($fn, $d);
            $co = self::val(self::CO[$fn], $d);
            $pool = [];
            foreach ([[0, 1, 1], [1, 2, 1], [1, 2, 2], [1, 2, 3], [1, 1, 1]] as $w) {
                array_push($pool, self::txt($w), self::txt(self::neg($w)));
            }
            return self::mcFirst("sin or cos, in $in", 'Find the exact value of ' . self::f($fn, $angle) . '.', self::txt($v), [self::txt(self::neg($v)), self::txt($co), self::txt(self::neg($co))], $pool, ['fn' => $fn, 'angle' => $angle]);
        }
        if ($kind <= 5) {
            $v = self::val('tan', $d);
            $cot = self::val('cot', $d);
            $pool = ['undefined'];
            foreach ([[0, 1, 1], [1, 3, 3], [1, 1, 1], [1, 1, 3]] as $w) {
                array_push($pool, self::txt($w), self::txt(self::neg($w)));
            }
            $must = $v === null ? ['0', '1'] : [self::txt(self::neg($v)), self::txt($cot)];
            return self::mcFirst("tan, in $in", 'Find the exact value of ' . self::f('tan', $angle) . '.', self::txt($v), $must, $pool, ['fn' => 'tan', 'angle' => $angle]);
        }
        if ($kind === 6) {
            $fn = self::pick(['sin', 'cos', 'tan']);
            $v = self::val($fn, $d);
            if ($v === null || $v[2] !== 1) {
                return null;
            }
            return self::typed('a value that is a fraction, typed', 'Find the exact value of ' . self::f($fn, $angle) . '.', self::num($v), self::txt($v), ['fn' => $fn, 'angle' => $angle]);
        }
        if ($kind === 7) {
            return self::pointChoices('the point of the unit circle', "An angle of $angle" . ($rad ? ' radians' : '') . ' is in standard position. At which point does its terminal side meet the unit circle?', $d, ['t' => $angle]);
        }
        if ($kind <= 9) {
            // Which angles have this sine (cosine, tangent)?
            $fn = self::pick(['sin', 'cos', 'tan']);
            $base = self::pick([30, 45, 60, 120, 135, 150, 210, 225, 240, 300, 315, 330]);
            $v = self::val($fn, $base);
            $with = static function (string $g, array $w): array {
                $found = [];
                for ($x = 0; $x < 360; $x += 15) {
                    if (($x % 30 === 0 || $x % 45 === 0) && self::val($g, $x) === $w) {
                        $found[] = $x;
                    }
                }
                return $found;
            };
            $write = static fn(array $set): array => [count($set) === 1 ? self::ang($set[0], $rad) . ' only' : implode(' and ', array_map(static fn(int $x): string => self::ang($x, $rad), $set)), $set];
            $right = $with($fn, $v);
            $must = [];
            $rest = [[$right[0]], [$right[1]], [$right[0], self::norm($right[0] + 180)], [$right[0], self::norm(180 - $right[0])]];
            foreach (['sin', 'cos', 'tan'] as $g) {
                foreach ([$v, self::neg($v)] as $w) {
                    $set = $with($g, $w);
                    if ($set !== []) {
                        if ($g === $fn) {
                            $must[] = $set;
                        } else {
                            $rest[] = $set;
                        }
                    }
                }
            }
            $sorted = static function (array $set): array {
                $set = array_values(array_unique($set));
                sort($set);
                return $set;
            };
            $wrong = self::forced(array_map(static fn(array $s): array => $write($sorted($s)), $must), array_map(static fn(array $s): array => $write($sorted($s)), $rest), $right);
            return self::choices("the angles with a given $fn", 'Which angles ' . ($rad ? 'from 0 to 2π' : 'from 0° to 360°') . " have $fn θ = " . self::txt($v) . '?', $write($right)[0], $right, $wrong,
                ['fn' => $fn, 'value' => self::txt($v)]);
        }
        if ($kind === 10) {
            // Not a special angle: only the reference angle and the sign.
            $ref = 5 * self::r(1, 17);
            if ($ref % 15 === 0) {
                return null;
            }
            $x = self::pick([180 - $ref, 180 + $ref, 360 - $ref]);
            $fn = self::pick(['sin', 'cos', 'tan']);
            $sign = ['sin' => $x < 180 ? 1 : -1, 'cos' => $x > 270 ? 1 : -1, 'tan' => $x > 180 && $x < 270 ? 1 : -1][$fn];
            $value = static fn(string $g, int $at): float => ['sin' => sin(deg2rad($at)), 'cos' => cos(deg2rad($at)), 'tan' => tan(deg2rad($at))][$g];
            $c = static fn(int $s, string $g, int $at): array => [($s < 0 ? '−' : '') . "$g {$at}°", round($s * $value($g, $at), 6)];
            $co = $fn === 'tan' ? 'tan' : self::CO[$fn];
            $other = $fn === 'tan' ? 'sin' : 'tan';
            $wrong = [$c(-$sign, $fn, $ref), $c(1, $co, $ref), $c(-1, $co, $ref), $c(1, $fn, 90 - $ref), $c(-1, $fn, 90 - $ref), $c($sign, $other, $ref), $c(-$sign, $other, $ref)];
            $wrong = self::forced([$wrong[0]], array_slice($wrong, 1), $c($sign, $fn, $ref)[1]);
            return self::choices('the reference angle and the sign', "Which of these is equal to $fn {$x}°?", $c($sign, $fn, $ref)[0], $c($sign, $fn, $ref)[1], $wrong, ['fn' => $fn, 'angle' => "{$x}°"]);
        }
        // Two values multiplied, added or subtracted.
        [$f1, $f2] = [self::pick(['sin', 'cos', 'tan']), self::pick(['sin', 'cos', 'tan'])];
        $d2 = self::special(-360, 720);
        [$v1, $v2] = [self::val($f1, $d), self::val($f2, $d2)];
        if ($v1 === null || $v2 === null || $v1[0] === 0 || $v2[0] === 0 || ($f1 === $f2 && $d === $d2)) {
            return null;
        }
        [$t1, $t2] = [self::f($f1, $angle), self::f($f2, self::ang($d2, $rad))];
        if ($kind === 11) {
            $answer = self::smul($v1, $v2);
            if ($answer[2] !== 1) {
                return null;
            }
            return self::typed('two values multiplied', "Find the exact value of $t1 · $t2.", self::num($answer), self::txt($answer), ['factors' => [[$f1, $angle], [$f2, self::ang($d2, $rad)]], 'op' => '·']);
        }
        if ($v1[2] !== 1 || $v2[2] !== 1) {
            return null;
        }
        $minus = self::r(1, 2) === 1;
        $answer = self::simp($v1[0] * $v2[1] + ($minus ? -1 : 1) * $v2[0] * $v1[1], $v1[1] * $v2[1]);
        return self::typed('two values added or subtracted', "Find the exact value of $t1 " . ($minus ? '−' : '+') . " $t2.", self::num($answer), self::txt($answer),
            ['factors' => [[$f1, $angle], [$f2, self::ang($d2, $rad)]], 'op' => $minus ? '−' : '+']);
    }

    // ---- one function from another -----------------------------------------------------------------

    /** The sign of a function in a quadrant (1 to 4). */
    private static function signIn(string $fn, int $quadrant): int {
        [$x, $y] = [1 => [1, 1], 2 => [-1, 1], 3 => [-1, -1], 4 => [1, -1]][$quadrant];
        return ['x' => $x, 'y' => $y, 'xy' => $x * $y][self::FAMILY[$fn]];
    }

    /** How a problem says which quadrant θ is in, knowing $fn already: by name, or by the sign of another function (not one whose sign is the answer's). [words, for 'given']. */
    private static function quadrantWords(string $fn, int $quadrant, string $ask, array $others = ['sin', 'cos', 'tan']): array {
        if (self::r(1, 2) === 1) {
            return ['θ is in quadrant ' . self::ROMAN[$quadrant], ['quadrant' => $quadrant]];
        }
        $other = self::pick(array_values(array_filter($others, static fn(string $g): bool => self::FAMILY[$g] !== self::FAMILY[$fn] && self::FAMILY[$g] !== self::FAMILY[$ask])));
        $sign = self::signIn($other, $quadrant) > 0 ? '>' : '<';
        return ["$other θ $sign 0", ['sign' => [$other, $sign]]];
    }

    /** A function at the point (x, y) at distance r: [num, den], lowest terms left to frac(). */
    private static function atPoint(string $fn, int $x, int $y, int $r): array {
        return self::ratio($fn, $y, $x, $r);
    }

    private static function gen_trig_identity_values(): ?array {
        $kind = self::r(1, 12);
        $quadrant = self::r(1, 4);
        [$sx, $sy] = [1 => [1, 1], 2 => [-1, 1], 3 => [-1, -1], 4 => [1, -1]][$quadrant];
        if ($kind <= 3) {
            [$a, $b, $c] = self::pick(self::TRIPLES);
            if (self::r(1, 2) === 1) {
                [$a, $b] = [$b, $a];
            }
            [$x, $y] = [$sx * $b, $sy * $a];
            $fn = $kind === 3 ? 'tan' : self::pick(['sin', 'cos']);
            $ask = self::pick(array_values(array_diff(['sin', 'cos', 'tan'], [$fn])));
            [$words, $where] = self::quadrantWords($fn, $quadrant, $ask);
            [$n, $d] = self::atPoint($fn, $x, $y, $c);
            [$an, $ad] = self::atPoint($ask, $x, $y, $c);
            $value = self::frac($n, $d);
            return self::typed(($fn === 'tan' ? 'from tan' : 'from sin or cos') . (isset($where['sign']) ? ', the quadrant from a sign' : ', the quadrant named'), "$fn θ = $value and $words. Find $ask θ.", $an / $ad, self::frac($an, $ad),
                ['from' => $fn, 'value' => $value, 'ask' => $ask] + $where, ['/'], 'like −5/13');
        }
        if ($kind <= 5) {
            // The Pythagorean identity when the other side is a root.
            [$p, $q] = self::pick([[1, 3], [2, 3], [1, 4], [3, 4], [1, 5], [2, 5], [1, 2], [2, 7], [3, 7], [1, 6], [5, 6]]);
            $n = $q * $q - $p * $p;
            $fn = self::pick(['sin', 'cos']);
            $ask = self::pick(array_values(array_diff(['sin', 'cos', 'tan'], [$fn])));
            $known = self::signIn($fn, $quadrant);
            $sign = self::signIn($ask, $quadrant);
            $other = self::simp($sign, $q, $n);
            $tan = $fn === 'sin' ? self::simp($sign * $p, $n, $n) : self::simp($sign, $p, $n);
            $answer = $ask === 'tan' ? $tan : $other;
            $decoy = $ask === 'tan' ? self::simp($sign, $q, $n) : self::simp($sign * $p, $n, $n);
            [$words, $where] = self::quadrantWords($fn, $quadrant, $ask);
            $value = self::frac($known * $p, $q);
            $wrong = [self::cand(self::neg($answer)), self::cand($decoy), self::cand(self::neg($decoy)), self::cand(self::simp($sign * ($q - $p), $q)), self::cand(self::simp(-$sign * ($q - $p), $q)),
                self::cand(self::simp($sign * $n, $q * $q)), self::cand(self::simp(-$sign * $n, $q * $q))];
            return self::choices('the Pythagorean identity, with a root', "$fn θ = $value and $words. Find $ask θ.", self::txt($answer), self::key($answer), self::forced([self::cand(self::neg($answer))], $wrong, self::key($answer)),
                ['from' => $fn, 'value' => $value, 'ask' => $ask] + $where);
        }
        if ($kind === 6) {
            [$p, $q] = self::pick([[1, 3], [2, 3], [1, 4], [3, 4], [2, 5], [1, 2], [3, 5], [5, 13]]);
            $n = $q * $q - $p * $p;
            [$sin, $cos] = [self::simp($sy * $p, $q), self::simp($sx, $q, $n)];
            if (self::r(1, 2) === 1) {
                [$sin, $cos] = [self::simp($sy, $q, $n), self::simp($sx * $p, $q)];
            }
            $answer = self::sdiv($sin, $cos);
            return self::typed('tan from sin and cos', 'sin θ = ' . self::txt($sin) . ' and cos θ = ' . self::txt($cos) . '. Find tan θ.', self::num($answer), self::txt($answer),
                ['sin' => self::txt($sin), 'cos' => self::txt($cos)], ['√', '/'], 'like −√5/2');
        }
        if ($kind === 7) {
            [$f1, $f2] = array_slice(self::shuffled(['sin', 'cos', 'tan']), 0, 2);
            [$s1, $s2] = [self::signIn($f1, $quadrant) > 0 ? '>' : '<', self::signIn($f2, $quadrant) > 0 ? '>' : '<'];
            return self::fixed('the quadrant from two signs', "$f1 θ $s1 0 and $f2 θ $s2 0. In which quadrant is θ?", [...self::QUADRANTS, 'There is no such angle'], $quadrant - 1, ['signs' => [[$f1, $s1], [$f2, $s2]]]);
        }
        $rad = self::r(1, 2) === 1;
        if ($kind === 8) {
            $fn = self::pick(['sin', 'cos', 'tan']);
            $d = 90 * self::r(-8, 10);
            $angle = self::ang($d, $rad);
            $options = ['0', '1', '−1', 'undefined', '1/2'];
            return self::fixed('a quadrantal angle', 'Find ' . self::f($fn, $angle) . '.', $options, (int)array_search(self::txt(self::val($fn, $d)), $options, true), ['fn' => $fn, 'angle' => $angle], true);
        }
        if ($kind === 9) {
            $right = self::ang(90 * self::pick([-7, -5, -3, -1, 1, 3, 5, 7, 9]), $rad);
            $wrong = array_map(static fn(int $d): string => self::ang($d, $rad), [0, 180, -180, 360, 540, 720, -360, 45, 135, 60, -540]);
            return self::mc('where tan is undefined', 'For which of these angles is tan θ undefined?', $right, $wrong, ['undefined' => 'tan']);
        }
        if ($kind === 10) {
            [$p, $q] = [self::r(1, 8), self::r(2, 9)];
            if ($p >= $q || self::gcd($p, $q) !== 1) {
                return null;
            }
            $fn = self::pick(['sin', 'cos']);
            $other = self::CO[$fn];
            $value = self::frac(self::pick([1, -1]) * $p, $q);
            return self::typed('the square of the other function', "$fn θ = $value. Find {$other}²θ.", ($q * $q - $p * $p) / ($q * $q), self::frac($q * $q - $p * $p, $q * $q), ['from' => $fn, 'value' => $value, 'square' => $other], ['/'], 'like 7/16');
        }
        if ($kind === 11) {
            // sin and cos stay between −1 and 1; tan takes every value.
            $fn = self::pick(['sin', 'cos']);
            $sign = self::pick(['', '−']);
            $right = "$fn θ = $sign" . self::pick([self::frac(self::r(5, 9), 4), '√2', '√3', 'π/3', 'π/2', '2', self::frac(self::r(8, 11), 7)]);
            $wrong = ['tan θ = ' . self::frac(self::r(5, 9), 4), 'sin θ = −1', 'cos θ = 0', 'tan θ = −50', 'sin θ = ' . self::frac(-self::r(1, 3), 4), 'cos θ = √3/2', 'sin θ = π/4', 'cos θ = −π/6', 'tan θ = √3', 'cos θ = 1', 'sin θ = √2/2', 'tan θ = π'];
            return self::mc('a value that sin or cos cannot take', 'Which of these is impossible, whatever the angle θ is?', $right, $wrong, ['impossible' => true]);
        }
        // tan from a special sin and cos, or the sign of a product.
        [$a, $b, $c] = self::pick(self::TRIPLES);
        [$x, $y] = [$sx * $b, $sy * $a];
        [$sn, $sd] = self::atPoint('sin', $x, $y, $c);
        [$cn, $cd] = self::atPoint('cos', $x, $y, $c);
        return self::typed('tan from sin and cos', 'sin θ = ' . self::frac($sn, $sd) . ' and cos θ = ' . self::frac($cn, $cd) . '. Find tan θ.', $y / $x, self::frac($y, $x),
            ['sin' => self::frac($sn, $sd), 'cos' => self::frac($cn, $cd)], ['/'], 'like −5/12');
    }

    // ---- csc, sec, cot ---------------------------------------------------------------------------------

    private static function gen_reciprocal_functions(): ?array {
        $kind = self::r(1, 15);
        $rad = self::r(1, 2) === 1;
        $quadrant = self::r(1, 4);
        [$sx, $sy] = [1 => [1, 1], 2 => [-1, 1], 3 => [-1, -1], 4 => [1, -1]][$quadrant];
        if ($kind <= 3) {
            $fn = self::pick(['sec', 'csc', 'cot']);
            $d = self::special(-360, 720);
            $angle = self::ang($d, $rad);
            $v = self::val($fn, $d);
            $values = $fn === 'cot' ? [[0, 1, 1], [1, 3, 3], [1, 1, 1], [1, 1, 3]] : [[1, 1, 1], [2, 1, 1], [1, 1, 2], [2, 3, 3], [1, 2, 1], [1, 2, 3], [1, 2, 2]];
            $pool = ['undefined', '0'];
            foreach ($values as $w) {
                array_push($pool, self::txt($w), self::txt(self::neg($w)));
            }
            $must = [self::txt(self::val(self::RECIPROCAL[$fn], $d)), self::txt(self::val(self::CO[$fn], $d))];
            if ($v !== null) {
                $must[] = self::txt(self::neg($v));
            }
            return self::mcFirst("an exact value of $fn", 'Find the exact value of ' . self::f($fn, $angle) . '.', self::txt($v), $must, $pool, ['fn' => $fn, 'angle' => $angle]);
        }
        if ($kind === 4) {
            $fn = self::pick(['sec', 'csc', 'cot']);
            $bad = $fn === 'sec' ? [-630, -450, -270, -90, 90, 270, 450, 630] : [-540, -360, -180, 0, 180, 360, 540, 720];
            $good = $fn === 'sec' ? [-540, -360, -180, 0, 180, 360, 540, 720, 45, 60, 135] : [-630, -450, -270, -90, 90, 270, 450, 630, 45, 30, 225];
            return self::mc("where $fn is undefined", "For which of these angles is $fn θ undefined?", self::ang(self::pick($bad), $rad), array_map(static fn(int $d): string => self::ang($d, $rad), $good), ['undefined' => $fn]);
        }
        if ($kind <= 6) {
            // From one function and the quadrant to another, with a triple.
            [$a, $b, $c] = self::pick(self::TRIPLES);
            if (self::r(1, 2) === 1) {
                [$a, $b] = [$b, $a];
            }
            [$x, $y] = [$sx * $b, $sy * $a];
            $fn = self::pick(self::FNS);
            $ask = self::pick(array_values(array_diff(in_array($fn, ['sec', 'csc', 'cot'], true) ? self::FNS : ['sec', 'csc', 'cot'], [$fn, self::RECIPROCAL[$fn]])));
            [$words, $where] = self::quadrantWords($fn, $quadrant, $ask, self::FNS);
            [$n, $d] = self::atPoint($fn, $x, $y, $c);
            [$an, $ad] = self::atPoint($ask, $x, $y, $c);
            $value = self::frac($n, $d);
            return self::typed('from one function and the quadrant' . (isset($where['sign']) ? ', by a sign' : ''), "$fn θ = $value and $words. Find $ask θ.", $an / $ad, self::frac($an, $ad), ['from' => $fn, 'value' => $value, 'ask' => $ask] + $where, ['/'], 'like −13/5');
        }
        if ($kind <= 8) {
            // 1 + tan²θ = sec²θ and 1 + cot²θ = csc²θ.
            [$p, $q] = self::pick([[1, 1], [2, 1], [3, 1], [1, 2], [3, 2], [4, 1], [1, 3], [2, 3], [5, 1], [5, 2], [1, 4]]);
            [$fn, $ask] = self::pick([['tan', 'sec'], ['cot', 'csc']]);
            $n = $p * $p + $q * $q;
            $answer = self::simp(self::signIn($ask, $quadrant), $q, $n);
            $value = self::frac(self::signIn($fn, $quadrant) * $p, $q);
            [$words, $where] = self::quadrantWords($fn, $quadrant, $ask);
            return self::typed("$ask from $fn by the identity", "$fn θ = $value and $words. Find $ask θ.", self::num($answer), self::txt($answer), ['from' => $fn, 'value' => $value, 'ask' => $ask] + $where, ['√', '/'], 'like −√10 or √5/2');
        }
        if ($kind === 9) {
            [$p, $q] = self::pick([[2, 1], [3, 1], [4, 1], [3, 2], [5, 2], [5, 3], [4, 3], [5, 4], [7, 2], [6, 1]]);
            [$fn, $ask] = self::pick([['sec', 'tan'], ['csc', 'cot']]);
            $value = self::frac(self::pick([1, -1]) * $p, $q);
            return self::typed("{$ask}² from $fn by the identity", "$fn θ = $value. Find {$ask}²θ.", ($p * $p - $q * $q) / ($q * $q), self::frac($p * $p - $q * $q, $q * $q), ['from' => $fn, 'value' => $value, 'square' => $ask], ['/'], 'like 5/4');
        }
        if ($kind === 10) {
            $fn = self::pick(['sec', 'csc']);
            $right = "$fn θ = " . self::pick(['1/2', '−3/4', '0', '2/3', '−1/3', '√2/2', '−√3/2', 'π/4', '0.9']);
            $wrong = ['sec θ = −3', 'csc θ = 1', 'cot θ = 0', 'cot θ = 1/2', 'sec θ = 5/4', 'tan θ = 0', 'csc θ = −√2', 'cot θ = −100', 'sec θ = −1', 'csc θ = π/3', 'tan θ = 1/2', 'sec θ = √2', 'csc θ = −7/6'];
            return self::mc('a value that sec or csc cannot take', 'Which of these is impossible, whatever the angle θ is?', $right, $wrong, ['impossible' => true]);
        }
        if ($kind === 11) {
            $fn = self::pick(['csc', 'sec', 'cot', 'tan']);
            $options = ['x = πk', 'x = π/2 + πk', 'x = 2πk', 'x = π/2 + 2πk', 'x = πk/2'];
            return self::fixed('where the asymptotes are', "Where are the vertical asymptotes of the graph of y = $fn x? (k stands for every integer.)", $options, $fn === 'csc' || $fn === 'cot' ? 0 : 1, ['asymptotes' => $fn], true);
        }
        if ($kind === 12) {
            $fn = self::pick(['csc', 'sec', 'cot', 'tan']);
            $options = ['π/2', 'π', '2π', '4π', 'It is not periodic'];
            return self::fixed('the period', "What is the period of y = $fn x?", $options, $fn === 'csc' || $fn === 'sec' ? 2 : 1, ['period' => $fn]);
        }
        if ($kind <= 14) {
            // An equation in one reciprocal function, on one turn.
            $fn = self::pick(['sec', 'csc', 'cot']);
            $w = $fn === 'cot' ? self::pick([[0, 1, 1], [1, 1, 1], [1, 1, 3], [1, 3, 3]]) : self::pick([[1, 1, 1], [2, 1, 1], [1, 1, 2], [2, 3, 3], [1, 2, 1], [0, 1, 1], [2, 1, 1]]);
            if (self::r(1, 2) === 1) {
                $w = self::neg($w);
            }
            $v = $rad ? 'x' : 'θ';
            $equation = "$fn $v = " . self::txt($w);
            $right = self::solve($fn, [$w]);
            $base = self::RECIPROCAL[$fn];
            $must = [self::solve($fn, [self::neg($w)]), self::solve($base, [$w]), self::solve(self::CO[$fn], [$w])];
            $rest = [self::solve($base, [self::neg($w)]), self::solve(self::CO[$fn], [self::neg($w)]), self::solve($base, [[1, 2, 1]]), self::solve($base, [[-1, 2, 1]]), self::solve($base, [[0, 1, 1]])];
            return self::setChoices("an equation in $fn", $equation, $right, $must, $rest, $rad);
        }
        return self::bank('ha2_reciprocal_functions');
    }

    // ---- graphs of y = a sin bx and y = a cos bx ------------------------------------------------------------

    /** a·fn(bx) + c as it is written, a = $an/$ad and b = $bn/$bd (times π when $bpi): "−3 sin 2x", "(1/2) cos(x/2) + 4", "2 sin πx". */
    private static function wave(int $an, int $ad, string $fn, int $bn, int $bd, bool $bpi, int $c = 0): string {
        $a = $ad === 1 ? self::coef($an) : ($an < 0 ? '−' : '') . '(' . abs($an) . '/' . $ad . ')';
        $x = ($bn === 1 ? '' : (string)$bn) . ($bpi ? 'π' : '') . 'x';
        $arg = $bd === 1 ? ' ' . $x : "($x/$bd)";
        return $a . ($a === '' || $a === '−' ? '' : ' ') . $fn . $arg . ($c === 0 ? '' : ($c < 0 ? ' − ' : ' + ') . abs($c));
    }

    /** $num/$den of the period of a wave with that b: [how it is written, its value]. */
    private static function ofPeriod(int $bn, int $bd, bool $bpi, int $num = 1, int $den = 1): array {
        [$n, $d] = [2 * $bd * $num, $bn * $den];
        return $bpi ? [self::frac($n, $d), $n / $d] : [self::pi($n, $d), M_PI * $n / $d];
    }

    /** y = a tan bx + d: its period (π/b), its asymptotes and zeros, a value, and that it has no amplitude. */
    private static function tangentGraph(int $which): ?array {
        $an = self::pick([1, 1, 2, 3, 4, -1, -2, -3]);
        [$bn, $bd, $bpi] = self::pick([[1, 1, false], [2, 1, false], [3, 1, false], [4, 1, false], [1, 2, false], [1, 3, false], [2, 3, false], [1, 1, true], [2, 1, true], [1, 2, true]]);
        $d = self::r(1, 2) === 1 ? 0 : self::nz(-5, 5);
        $expr = self::wave($an, 1, 'tan', $bn, $bd, $bpi, $d);
        $keys = $bpi ? ['/'] : ['π', '/'];
        $hint = $bpi ? 'like 3/2' : 'like 3π/2';
        [$period, $periodValue] = self::ofPeriod($bn, $bd, $bpi, 1, 2);
        if ($which === 1) {
            return self::typed('tangent: the period', "What is the period of y = $expr?", $periodValue, $period, ['expr' => $expr, 'ask' => 'tan period'], $keys, $hint);
        }
        if ($which === 2) {
            $pair = static fn(array $t): array => ["x = −{$t[0]} and x = {$t[0]}", round($t[1], 6)];
            $right = $pair(self::ofPeriod($bn, $bd, $bpi, 1, 4));
            $must = [$pair(self::ofPeriod($bn, $bd, $bpi, 1, 2)), $pair(self::ofPeriod($bn, $bd, $bpi))];
            $rest = [$pair(self::ofPeriod($bn, $bd, $bpi, 1, 8)), $pair(['π/2', M_PI / 2]), ["x = 0 and x = $period", 'from zero'], ['It has no vertical asymptotes', 'none']];
            return self::choices('tangent: the asymptotes nearest 0', "Which are the two vertical asymptotes of the graph of y = $expr that are nearest to x = 0?", $right[0], $right[1], self::forced($must, $rest, $right[1]),
                ['expr' => $expr, 'ask' => 'tan asymptotes']);
        }
        if ($which === 3) {
            // Zero where tan bx = −d/a: with no shift every period, and with d = ±a a quarter or three quarters of the way.
            $shift = self::pick([0, 0, $an, -$an]);
            $expr = self::wave($an, 1, 'tan', $bn, $bd, $bpi, $shift);
            [$text, $value] = self::ofPeriod($bn, $bd, $bpi, $shift === 0 ? 4 : ($shift === $an ? 3 : 1), 8);
            return self::typed('tangent: the first zero', "What is the smallest positive x at which y = $expr is 0?", $value, $text, ['expr' => $expr, 'ask' => 'tan zero'], $keys, $hint);
        }
        if ($which === 4) {
            $eighths = self::pick([-1, 0, 0, 1, 3, 4, 5]);
            [$x] = self::ofPeriod($bn, $bd, $bpi, $eighths, 8);
            $tan = [-1 => -1, 0 => 0, 1 => 1, 3 => -1, 4 => 0, 5 => 1][$eighths];
            return self::whole('tangent: a value', "For y = $expr, find y when x = $x.", $an * $tan + $d, ['expr' => $expr, 'ask' => 'value', 'x' => $x]);
        }
        return self::mc('tangent: no amplitude', "What is the amplitude of y = $expr?", 'It has none: the graph goes up and down without bound',
            [(string)abs($an), (string)(2 * abs($an)), $period, 'π/2', '0', 'π', (string)(abs($an) + abs($d) + 5)], ['expr' => $expr, 'ask' => 'tan amplitude']);
    }

    private static function gen_trig_graphs(): ?array {
        $kind = self::r(1, 19);
        if ($kind >= 15) {
            return self::tangentGraph($kind - 14);
        }
        $fn = self::pick(['sin', 'cos']);
        [$an, $ad] = self::r(1, 6) === 1 ? [self::pick([1, -1, 3, -3]), 2] : [self::nz(-5, 5), 1];
        [$bn, $bd, $bpi] = self::pick([[2, 1, false], [3, 1, false], [4, 1, false], [1, 2, false], [1, 3, false], [2, 3, false], [1, 1, false], [6, 1, false], [1, 4, false], [1, 1, true], [2, 1, true], [1, 2, true]]);
        $expr = self::wave($an, $ad, $fn, $bn, $bd, $bpi);
        $keys = $bpi ? ['/'] : ['π', '/'];
        $hint = $bpi ? 'like 3/2' : 'like 3π/2';
        $up = $an > 0;
        if ($kind === 1) {
            return self::typed('the amplitude', "What is the amplitude of y = $expr?", abs($an) / $ad, self::frac(abs($an), $ad), ['expr' => $expr, 'ask' => 'amplitude']);
        }
        if ($kind === 2) {
            [$text, $value] = self::ofPeriod($bn, $bd, $bpi);
            return self::typed('the period', "What is the period of y = $expr?", $value, $text, ['expr' => $expr, 'ask' => 'period'], $keys, $hint);
        }
        if ($kind === 3) {
            if ($bpi || (360 * $bd) % $bn !== 0) {
                return null;
            }
            return self::whole('the period, in degrees', "Here x is measured in degrees. What is the period of y = $expr? (Type the number of degrees.)", intdiv(360 * $bd, $bn), ['expr' => $expr, 'ask' => 'period in degrees']);
        }
        if ($kind === 4) {
            if ($bpi || $bd !== 1 || $bn === 1) {
                return null;
            }
            return self::whole('the frequency: cycles in 2π', "How many full cycles does the graph of y = $expr complete between x = 0 and x = 2π?", $bn, ['expr' => $expr, 'ask' => 'cycles', 'length' => '2π']);
        }
        if ($kind === 5) {
            $cycles = self::r(2, 6);
            [$text] = self::ofPeriod($bn, $bd, $bpi, $cycles);
            if (!$bpi && $text === '2π') {
                return null;
            }
            return self::whole('cycles in an interval', "How many full cycles does the graph of y = $expr complete between x = 0 and x = $text?", $cycles, ['expr' => $expr, 'ask' => 'cycles', 'length' => $text]);
        }
        if ($kind === 6) {
            [$text, $value] = self::ofPeriod($bn, $bd, $bpi, 1, 4);
            return self::typed('the critical value interval', "The five key points of one cycle of y = $expr (its zeros, maximum and minimum) are evenly spaced. How far apart are their x-values? (This is the critical value interval.)", $value, $text,
                ['expr' => $expr, 'ask' => 'quarter'], $keys, $bpi ? 'like 1/2' : 'like π/6');
        }
        if ($kind === 7) {
            $c = self::nz(-6, 6);
            $shifted = self::wave($an, $ad, $fn, $bn, $bd, $bpi, $c);
            $ask = self::pick(['maximum', 'minimum']);
            $n = $c * $ad + ($ask === 'maximum' ? 1 : -1) * abs($an);
            return self::typed("the $ask value, with a shift", "What is the $ask value of y = $shifted?", $n / $ad, self::frac($n, $ad), ['expr' => $shifted, 'ask' => $ask]);
        }
        if ($kind === 8) {
            // Where the first maximum (or minimum) is: sine goes up first, cosine starts at the top, and a minus sign turns both over.
            $ask = self::pick(['maximum', 'minimum']);
            $top = ($ask === 'maximum') === $up;                // asking for the top of the wave that is not turned over
            $quarters = $fn === 'sin' ? ($top ? 1 : 3) : ($top ? 4 : 2);
            [$text, $value] = self::ofPeriod($bn, $bd, $bpi, $quarters, 4);
            return self::typed("where the first $ask is", "What is the smallest positive x at which y = $expr reaches its $ask value?", $value, $text, ['expr' => $expr, 'ask' => "first $ask"], $keys, $hint);
        }
        if ($kind === 9) {
            // The zeros in one period, in eighths of the period.
            $write = static function (array $eighths) use ($bn, $bd, $bpi): array {
                return [implode(' or ', array_map(static fn(int $e): string => 'x = ' . self::ofPeriod($bn, $bd, $bpi, $e, 8)[0], $eighths)), $eighths];
            };
            $right = $fn === 'sin' ? [0, 4] : [2, 6];
            [$end] = self::ofPeriod($bn, $bd, $bpi);
            $must = [$write($fn === 'sin' ? [2, 6] : [0, 4])];
            $rest = array_map($write, [[2], [0], [4], [1, 3], [0, 2, 4, 6], [1, 5], [0, 2], [4, 6]]);
            return self::choices('the zeros in one period', "Find every zero of y = $expr with 0 ≤ x < $end.", $write($right)[0], $right, self::forced($must, $rest, $right), ['expr' => $expr, 'ask' => 'zeros', 'end' => $end]);
        }
        if ($kind === 10) {
            if ($bpi) {
                return null;
            }
            $d = self::special(-360, 720);
            if ($d === 0) {
                return null;
            }
            $x = self::pi($d * $bd, 180 * $bn);
            $v = self::val($fn, $d);
            $answer = self::simp($an * $v[0], $ad * $v[1], $v[2]);
            return self::typed('the value at a point', "For y = $expr, find y when x = $x.", self::num($answer), self::txt($answer), ['expr' => $expr, 'ask' => 'value', 'x' => $x], ['√', '/'], 'like −3√2/2');
        }
        if ($kind <= 12) {
            // The equation from a description.
            $amp = self::r(2, 5);
            $start = self::pick(['max', 'min', 'up', 'down']);
            $words = ['max' => 'at x = 0 it is at its maximum', 'min' => 'at x = 0 it is at its minimum', 'up' => 'it passes through the origin going up', 'down' => 'it passes through the origin going down'];
            $make = static fn(string $s, int $n, int $d, bool $pi): string => 'y = ' . self::wave(in_array($s, ['max', 'up'], true) ? $amp : -$amp, 1, in_array($s, ['max', 'min'], true) ? 'cos' : 'sin', $n, $d, $pi);
            $wrong = [$make($start, $bd, $bn, $bpi), $make($start, $bn, $bd, !$bpi), $make($start, $bd, $bn, !$bpi)];
            foreach (array_diff(array_keys($words), [$start]) as $other) {
                $wrong[] = $make($other, $bn, $bd, $bpi);
            }
            [$period] = self::ofPeriod($bn, $bd, $bpi);
            return self::mc('the equation from a description', "A sinusoid has amplitude $amp and period $period, and {$words[$start]}. Which equation fits?", $make($start, $bn, $bd, $bpi), $wrong,
                ['describe' => ['amplitude' => $amp, 'period' => $period, 'start' => $start]]);
        }
        return self::bank('ha2_trig_graphs');
    }

    // ---- inverse trigonometric functions ----------------------------------------------------------------------

    /** The principal angle, in degrees, whose $fn ('sin', 'cos' or 'tan') is the exact value $v; null if it is not a special one. */
    private static function principal(string $fn, array $v): ?int {
        foreach ($fn === 'cos' ? [0, 30, 45, 60, 90, 120, 135, 150, 180] : [-90, -60, -45, -30, 0, 30, 45, 60, 90] as $d) {
            if (self::val($fn, $d) === $v) {
                return $d;
            }
        }
        return null;
    }

    /** An inverse function and a special number to give it: [its name, sin|cos|tan, the number, the principal angle in degrees]. */
    private static function inverseOfSpecial(): array {
        $fn = self::pick(['sin', 'cos', 'tan']);
        $v = $fn === 'tan' ? self::pick([[0, 1, 1], [1, 1, 1], [1, 1, 3], [1, 3, 3]]) : self::pick([[0, 1, 1], [1, 2, 1], [1, 2, 2], [1, 2, 3], [1, 1, 1]]);
        if (self::r(1, 3) > 1) {
            $v = self::neg($v);
        }
        return ['Arc' . $fn, $fn, $v, (int)self::principal($fn, $v)];
    }

    private static function gen_inverse_trig(): ?array {
        $kind = self::r(1, 16);
        [$name, $fn, $v, $d] = self::inverseOfSpecial();
        $expr = "$name(" . self::txt($v) . ')';
        if ($kind <= 2) {
            $wrong = [];
            foreach ([-$d, 180 - $d, 180 + $d, 360 - $d, 360 + $d, $d - 180, 90 - $d, $d - 360, 90 + $d] as $w) {
                $wrong[] = [self::pi($w, 180), $w];
            }
            return self::choices('a principal value, in radians', "Find $expr, in radians.", self::pi($d, 180), $d, $wrong, ['expr' => $expr]);
        }
        if ($kind === 3) {
            return self::whole('a principal value, in degrees', "Find $expr, in degrees. (Type the number of degrees.)", $d, ['expr' => $expr, 'in' => 'degrees']);
        }
        if ($kind === 4) {
            $options = ['−π/2 ≤ y ≤ π/2', '0 ≤ y ≤ π', '−π/2 < y < π/2', '0 ≤ y < 2π', '−1 ≤ y ≤ 1'];
            return self::fixed('the range of an inverse function', "What is the range of y = $name x (the principal values)?", $options, ['sin' => 0, 'cos' => 1, 'tan' => 2][$fn], ['range' => $name], true);
        }
        if ($kind === 5) {
            $options = ['−1 ≤ x ≤ 1', 'all real numbers', '−π/2 ≤ x ≤ π/2', '0 ≤ x ≤ π', 'x ≥ 0'];
            return self::fixed('the domain of an inverse function', "What is the domain of y = $name x?", $options, $fn === 'tan' ? 1 : 0, ['domain' => $name], true);
        }
        if ($kind === 6) {
            $right = self::pick(['Arcsin', 'Arccos']) . '(' . self::pick(['2', '−3/2', '√2', 'π', '−5/4', '√3', 'π/2', '−2', '1.1']) . ')';
            $wrong = ['Arctan(2)', 'Arcsin(−1)', 'Arccos(0)', 'Arctan(−100)', 'Arccos(−1/2)', 'Arcsin(√2/2)', 'Arctan(π)', 'Arccos(π/4)', 'Arcsin(−√3/2)', 'Arctan(√3)', 'Arccos(−1)', 'Arcsin(0)'];
            return self::mc('a value that is undefined', 'Which of these is undefined?', $right, $wrong, ['undefined' => 'inverse']);
        }
        if ($kind <= 9) {
            // A function of an inverse function: the triangle. Arcsin and Arctan of a negative number are in quadrant IV, Arccos in quadrant II.
            $outer = self::pick(array_values(array_diff(['sin', 'cos', 'tan'], [$fn])));
            $sign = self::pick([1, -1, -1]);
            if ($kind === 7) {
                [$a, $b, $c] = self::pick(self::TRIPLES);
                if (self::r(1, 2) === 1) {
                    [$a, $b] = [$b, $a];
                }
                [$arg, $x, $y] = ['sin' => [[$a, $c], $b, $sign * $a], 'cos' => [[$a, $c], $sign * $a, $b], 'tan' => [[$a, $b], $b, $sign * $a]][$fn];
                [$n, $den] = self::atPoint($outer, $x, $y, $c);
                $whole = "$outer($name(" . self::frac($sign * $arg[0], $arg[1]) . '))';
                return self::typed('a function of an inverse, with a triple', "Find $whole.", $n / $den, self::frac($n, $den), ['expr' => $whole], ['/'], 'like −12/5');
            }
            [$p, $q] = $fn === 'tan' ? self::pick([[1, 1], [2, 1], [1, 2], [3, 1], [1, 3], [2, 3], [3, 2]]) : self::pick([[1, 3], [2, 3], [1, 4], [3, 4], [1, 5], [2, 5], [1, 2]]);
            if ($fn === 'tan') {
                $n = $p * $p + $q * $q;
                $values = ['sin' => self::simp($sign * $p, $n, $n), 'cos' => self::simp($q, $n, $n)];
            } elseif ($fn === 'sin') {
                $n = $q * $q - $p * $p;
                $values = ['cos' => self::simp(1, $q, $n), 'tan' => self::simp($sign * $p, $n, $n)];
            } else {
                $n = $q * $q - $p * $p;
                $values = ['sin' => self::simp(1, $q, $n), 'tan' => self::simp($sign, $p, $n)];
            }
            $answer = $values[$outer];
            $other = $values[array_values(array_diff(array_keys($values), [$outer]))[0]];
            $whole = "$outer($name(" . self::frac($sign * $p, $q) . '))';
            $wrong = [self::cand(self::neg($other)), self::cand($other), self::cand(self::simp($p, $q)), self::cand(self::simp(-$p, $q)), self::cand(self::simp($q - $p, $q)), self::cand(self::simp($p - $q, $q))];
            if ($answer[0] !== 0) {
                $wrong[] = self::cand(self::sdiv([1, 1, 1], $answer));
            }
            return self::choices('a function of an inverse, with a root', "Find $whole.", self::txt($answer), self::key($answer), self::forced([self::cand(self::neg($answer))], $wrong, self::key($answer)), ['expr' => $whole]);
        }
        if ($kind <= 11) {
            // Arcsin(sin θ) is θ only when θ is a principal value.
            $t = self::special(-360, 720);
            $inner = self::val($fn, $t);
            if ($inner === null) {
                return null;
            }
            $back = (int)self::principal($fn, $inner);
            if ($back === $t) {
                return null;
            }
            $whole = "$name(" . self::f($fn, self::pi($t, 180)) . ')';
            $rest = [];
            foreach ([-$back, 180 - $back, 180 + $back, self::norm($t), -$t, $t - 360, 360 - $back, 90 - $back] as $w) {
                $rest[] = [self::pi($w, 180), $w];
            }
            return self::choices('the inverse of a function of an angle', "Find $whole.", self::pi($back, 180), $back, self::forced([[self::pi($t, 180), $t]], $rest, $back), ['expr' => $whole]);
        }
        if ($kind === 12) {
            [$name2, , $v2, $d2] = self::inverseOfSpecial();
            $minus = self::r(1, 3) === 1;
            $whole = "$expr " . ($minus ? '−' : '+') . " $name2(" . self::txt($v2) . ')';
            return self::whole('two principal values combined', "Find $whole, in degrees. (Type the number of degrees.)", $minus ? $d - $d2 : $d + $d2, ['expr' => $whole, 'in' => 'degrees']);
        }
        if ($kind <= 14) {
            // A function of a special principal value.
            $outer = self::pick(array_values(array_diff(self::FNS, [$fn, self::RECIPROCAL[$fn]])));
            $answer = self::val($outer, $d);
            $whole = "$outer($expr)";
            $pool = ['undefined'];
            foreach ([[0, 1, 1], [1, 2, 1], [1, 2, 2], [1, 2, 3], [1, 1, 1], [1, 1, 3], [1, 3, 3], [2, 1, 1], [1, 1, 2], [2, 3, 3]] as $w) {
                array_push($pool, self::txt($w), self::txt(self::neg($w)));
            }
            $must = $answer === null ? ['0'] : [self::txt(self::neg($answer))];
            $must[] = self::txt(self::val(self::CO[$outer], $d));
            return self::mcFirst('a function of a special principal value', "Find the exact value of $whole.", self::txt($answer), $must, $pool, ['expr' => $whole]);
        }
        return self::bank('ha2_inverse_trig');
    }

    // ---- trigonometric equations ---------------------------------------------------------------------------------

    /**
     * Every angle from 0° to 360° at which $fn of ($num/$den times the angle) is one of the exact $values: whole numbers
     * of degrees (a half is a float, and only "how many" questions meet one).
     */
    private static function solve(string $fn, array $values, int $num = 1, int $den = 1): array {
        $found = [];
        for ($h = 0; $h < 720; $h++) {                        // in half degrees
            if (($h * $num) % (2 * $den) !== 0) {
                continue;
            }
            $angle = intdiv($h * $num, 2 * $den);
            if ($angle % 30 !== 0 && $angle % 45 !== 0) {
                continue;
            }
            $v = self::val($fn, $angle);
            if ($v !== null && in_array($v, $values, true)) {
                $found[] = $h % 2 === 0 ? intdiv($h, 2) : $h / 2;
            }
        }
        return $found;
    }

    /** A set of solutions as it is written, smallest first: "θ = 30° or θ = 150°", "x = π/6 or x = 5π/6", "no solution". @param int[] $degrees */
    private static function sol(array $degrees, bool $rad): string {
        sort($degrees);
        return $degrees === [] ? 'no solution' : implode(' or ', array_map(static fn(int $d): string => $rad ? 'x = ' . self::pi($d, 180) : "θ = {$d}°", $degrees));
    }

    /** A set of angles in order, each once. */
    private static function ordered(array $set): array {
        $set = array_values(array_unique($set));
        sort($set);
        return $set;
    }

    /** "Solve on one turn" in five choices: the wrong sets are all of $must, then of $rest and of what the usual slips make of the right one. */
    private static function setChoices(string $kind, string $equation, array $right, array $must, array $rest, bool $rad): ?array {
        foreach ([$right, ...$must, ...$rest] as $set) {
            foreach ($set as $d) {
                if (!is_int($d)) {
                    return null;
                }
            }
        }
        $right = self::ordered($right);
        $move = static fn(callable $g): array => array_map(static fn(int $d): int => self::norm($g($d)), $right);
        $slips = [$move(static fn(int $d): int => 180 - $d), $move(static fn(int $d): int => $d + 180), $move(static fn(int $d): int => -$d), $move(static fn(int $d): int => 90 - $d), $move(static fn(int $d): int => $d + 90),
            array_slice($right, 0, 1), array_slice($right, 0, intdiv(count($right) + 1, 2)), array_slice($right, 1), []];
        $write = static fn(array $set): array => [self::sol(self::ordered($set), $rad), self::ordered($set)];
        $wrong = self::forced(array_map($write, $must), array_map($write, [...$rest, ...$slips]), $right);
        $prompt = ($rad ? 'Solve for 0 ≤ x < 2π: ' : 'Solve for 0° ≤ θ < 360°: ') . $equation;
        return self::choices($kind, $prompt, self::sol($right, $rad), $right, $wrong, ['equation' => $equation, 'unit' => $rad ? 'radians' : 'degrees']);
    }

    /** A sum of terms [[coefficient, what it multiplies ('' for a plain number)], ...]: "2 sin²θ − sin θ − 1". */
    private static function terms(array $parts): string {
        $text = '';
        foreach ($parts as [$c, $name]) {
            if ($c === 0) {
                continue;
            }
            $body = $name === '' ? (string)abs($c) : (abs($c) === 1 ? '' : abs($c) . ' ') . $name;
            $text .= $text === '' ? ($c < 0 ? '−' : '') . $body : ($c < 0 ? ' − ' : ' + ') . $body;
        }
        return $text === '' ? '0' : $text;
    }

    /** The solutions on one turn as families: [the angles below the period, the period], with the period as short as it can be. @param int[] $onTurn */
    private static function families(array $onTurn): array {
        $onTurn = self::ordered($onTurn);
        foreach ([30, 45, 60, 90, 120, 180, 360] as $period) {
            if (self::ordered(array_map(static fn(int $d): int => self::norm($d + $period), $onTurn)) === $onTurn) {
                return [array_values(array_filter($onTurn, static fn(int $d): bool => $d < $period)), $period];
            }
        }
        return [$onTurn, 360];
    }

    /** Families of solutions as they are written, and the angles of one turn that they hold: ["x = π/6 + 2πk or x = 5π/6 + 2πk", [30, 150]]. @param int[] $bases */
    private static function general(array $bases, int $period, bool $rad): array {
        $bases = self::ordered($bases);
        $step = $rad ? str_replace('π', 'πk', self::pi($period, 180)) : "{$period}°k";
        $text = implode(' or ', array_map(static fn(int $b): string => ($rad ? 'x = ' : 'θ = ') . ($b === 0 ? $step : self::ang($b, $rad) . ' + ' . $step), $bases));
        $onTurn = [];
        foreach ($bases as $b) {
            for ($j = 0; $j * $period < 360; $j++) {
                $onTurn[] = self::norm($b + $j * $period);
            }
        }
        return [$text, self::ordered($onTurn)];
    }

    /** ALL solutions, with k for every integer: a linear equation (1, 2), a multiple angle (3), and how many of a general solution lie on one turn (4). */
    private static function generalSolutions(int $which, bool $rad): ?array {
        $v = $rad ? 'x' : 'θ';
        $sign = self::pick([1, -1]);
        $all = 'Find ALL solutions (k stands for every integer): ';
        if ($which === 4) {
            $period = self::pick([360, 360, 180, 180, 120, 90, 60]);
            $bases = array_slice(self::shuffled(array_values(array_filter(range(0, $period - 15, 15), static fn(int $b): bool => $rad || $b % 5 === 0))), 0, $period >= 180 ? self::r(1, 2) : 1);
            [$text, $onTurn] = self::general($bases, $period, $rad);
            return self::whole('how many of a general solution lie on one turn', "Every solution of an equation is given by $text, where k stands for every integer. How many solutions does the equation have for " . ($rad ? '0 ≤ x < 2π' : '0° ≤ θ < 360°') . '?',
                count($onTurn), ['families' => $text, 'unit' => $rad ? 'radians' : 'degrees']);
        }
        if ($which <= 2) {
            $fn = self::pick(['sin', 'cos', 'tan']);
            $w = $fn === 'tan' ? self::pick([[1, 1, 1], [1, 1, 3], [1, 3, 3]]) : self::pick([[1, 2, 1], [1, 2, 2], [1, 2, 3], [1, 2, 1], [1, 2, 3], [1, 1, 1], [0, 1, 1]]);
            $w[0] *= $sign;
            $equation = "$fn $v = " . self::txt($w);
            if ($w[1] === 2 && self::r(1, 2) === 1) {
                $equation = "2 $fn $v = " . ($sign > 0 ? '' : '−') . ($w[2] === 1 ? '1' : '√' . $w[2]);
            }
            $times = 1;
            $kind = $fn === 'tan' ? 'all solutions: linear in tan' : 'all solutions: linear in sin or cos';
        } else {
            $times = self::pick([2, 2, 3]);
            $fn = $times === 2 ? self::pick(['sin', 'cos', 'tan']) : self::pick(['sin', 'cos']);
            $w = $fn === 'tan' ? self::pick([[1, 1, 3], [1, 3, 3]]) : ($times === 2 ? self::pick([[1, 2, 1], [1, 2, 3], [1, 1, 1], [0, 1, 1], [1, 1, 1]]) : self::pick([[1, 1, 1], [0, 1, 1]]));
            $w[0] *= $sign;
            $equation = "$fn {$times}{$v} = " . self::txt($w);
            $kind = 'all solutions: a multiple angle';
        }
        $onTurn = self::solve($fn, [$w], $times);
        $plain = self::solve($fn, [$w]);
        $other = self::solve($fn, [self::neg($w)], $times);
        foreach ([...$onTurn, ...$plain, ...$other] as $angle) {
            if (!is_int($angle)) {
                return null;
            }
        }
        [$bases, $period] = self::families($onTurn);
        $first = $bases[0];
        $right = self::general($bases, $period, $rad);
        // The real mistakes: one family of two, πk for 2πk and the reverse, the wrong second angle, the period (or the angle) not divided.
        $must = [self::general($bases, $period === 360 ? 180 : 360, $rad), self::general([$first], $period, $rad)];
        $rest = [self::general([$first, self::norm(180 - $first)], 360, $rad), self::general([$first, self::norm(-$first)], 360, $rad), self::general([$first, self::norm($first + 180)], 360, $rad),
            self::general([$first], 180, $rad), self::general([$first], 360, $rad)];
        if ($other !== []) {
            [$otherBases, $otherPeriod] = self::families($other);
            $rest[] = self::general($otherBases, $otherPeriod, $rad);
        }
        if ($times > 1) {
            [$plainBases, $plainPeriod] = self::families($plain);
            $must = [self::general($bases, 360, $rad), self::general($plainBases, $plainPeriod, $rad)];
            array_push($rest, self::general([$first], $period, $rad), self::general($bases, 180, $rad), self::general($plainBases, intdiv($plainPeriod, $times), $rad), self::general($bases, 2 * $period, $rad));
        }
        return self::choices($kind, $all . $equation, $right[0], $right[1], self::forced($must, $rest, $right[1]), ['equation' => $equation, 'unit' => $rad ? 'radians' : 'degrees', 'general' => true]);
    }

    private static function gen_trig_equations(): ?array {
        $kind = self::r(1, 18);
        if ($kind >= 15) {
            return self::generalSolutions($kind - 14, self::r(1, 3) > 1);
        }
        $rad = self::r(1, 3) === 1;
        $v = $rad ? 'x' : 'θ';
        $fn = self::pick(['sin', 'cos']);
        $co = self::CO[$fn];
        $sign = self::pick([1, -1]);
        $half = [$sign, 2, 1];
        if ($kind <= 2) {
            // Linear in sin or cos.
            $w = self::pick([[1, 2, 1], [1, 2, 2], [1, 2, 3], [1, 2, 1], [1, 2, 2], [1, 2, 3], [1, 1, 1], [0, 1, 1]]);
            $w[0] *= $sign;
            if ($w[1] === 2) {
                $number = $w[2] === 1 ? '1' : '√' . $w[2];
                $equation = self::pick(["2 $fn $v " . ($sign > 0 ? '−' : '+') . " $number = 0", "2 $fn $v = " . ($sign > 0 ? '' : '−') . $number, "$fn $v = " . self::txt($w)]);
            } else {
                $equation = $w[0] === 0 ? "$fn $v = 0" : self::pick(["$fn $v = " . self::txt($w), "$fn $v " . ($sign > 0 ? '−' : '+') . ' 1 = 0']);
            }
            return self::setChoices('linear in sin or cos', $equation, self::solve($fn, [$w]), [self::solve($fn, [self::neg($w)]), self::solve($co, [$w])], [self::solve($co, [self::neg($w)])], $rad);
        }
        if ($kind === 3) {
            $w = self::pick([[1, 1, 1], [1, 1, 3], [1, 3, 3]]);
            $w[0] *= $sign;
            $op = $sign > 0 ? '−' : '+';
            $equation = ['1' => self::pick(["tan $v = " . self::txt($w), "tan $v $op 1 = 0"]), '3' => self::pick(["tan $v = " . self::txt($w), "tan $v $op √3 = 0"]), '33' => self::pick(["√3 tan $v $op 1 = 0", "3 tan $v $op √3 = 0", "tan $v = " . self::txt($w)])][$w[1] . $w[2] === '11' ? '1' : ($w[1] === 1 ? '3' : '33')];
            $right = self::solve('tan', [$w]);
            return self::setChoices('linear in tan', $equation, $right, [[$right[0]], self::solve('tan', [self::neg($w)])], [self::solve('cot', [$w]), self::solve('cot', [self::neg($w)])], $rad);
        }
        if ($kind === 4) {
            // (2u − s)(u − r) = 0 with u = sin or cos: two families of solutions.
            $root = self::pick([1, -1]);
            $equation = self::terms([[2, "{$fn}²{$v}"], [-(2 * $root + $sign), "$fn $v"], [$sign * $root, '']]) . ' = 0';
            $one = [$root, 1, 1];
            return self::setChoices('a quadratic that factors', $equation, self::solve($fn, [$half, $one]), [self::solve($fn, [$half]), self::solve($fn, [$one])],
                [self::solve($fn, [self::neg($half), self::neg($one)]), self::solve($fn, [self::neg($half), $one]), self::solve($co, [$half, $one])], $rad);
        }
        if ($kind === 5) {
            // (u − k)(2u − s) = 0 with |k| > 1: one factor gives nothing.
            $k = self::pick([2, -2, 3, -3]);
            $equation = self::terms([[2, "{$fn}²{$v}"], [-(2 * $k + $sign), "$fn $v"], [$sign * $k, '']]) . ' = 0';
            return self::setChoices('a quadratic with an impossible root', $equation, self::solve($fn, [$half]), [[], self::solve($fn, [self::neg($half)])], [self::solve($co, [$half]), self::solve($fn, [$half, [1, 1, 1]]), self::solve($fn, [$half, [-1, 1, 1]])], $rad);
        }
        if ($kind <= 7) {
            // Dividing by a function loses its zeros.
            $op = $sign > 0 ? '−' : '+';
            $zero = [0, 1, 1];
            $one = [$sign, 1, 1];
            [$equation, $right, $lost] = self::pick([
                ["2 {$fn}²{$v} $op $fn $v = 0", self::solve($fn, [$zero, $half]), self::solve($fn, [$half])],
                ["2 {$fn}²{$v} = " . ($sign > 0 ? '' : '−') . "$fn $v", self::solve($fn, [$zero, $half]), self::solve($fn, [$half])],
                ["{$fn}²{$v} = " . ($sign > 0 ? '' : '−') . "$fn $v", self::solve($fn, [$zero, $one]), self::solve($fn, [$one])],
                ["2 sin $v cos $v = " . ($sign > 0 ? '' : '−') . "$fn $v", [...self::solve($fn, [$zero]), ...self::solve($co, [$half])], self::solve($co, [$half])],
                ["sin $v tan $v = " . ($sign > 0 ? '' : '−') . "sin $v", [...self::solve('sin', [$zero]), ...self::solve('tan', [$one])], self::solve('tan', [$one])],
                ["tan²{$v} $op tan $v = 0", self::solve('tan', [$zero, $one]), self::solve('tan', [$one])],
                ["sin $v cos $v = 0", [0, 90, 180, 270], [0, 180]],
            ]);
            return self::setChoices('a factor that must not be divided away', $equation, $right, [$lost, array_values(array_diff($right, $lost))], [self::solve($fn, [self::neg($half)]), self::solve($co, [$half])], $rad);
        }
        if ($kind === 8) {
            // A square: both the positive and the negative root.
            [$g, $w, $equation] = self::pick([
                ['tan', [1, 1, 3], "tan²{$v} = 3"], ['tan', [1, 1, 1], "tan²{$v} = 1"], ['tan', [1, 3, 3], "3 tan²{$v} = 1"], ['tan', [1, 1, 3], "tan²{$v} − 3 = 0"],
                [$fn, [1, 2, 1], "4 {$fn}²{$v} = 1"], [$fn, [1, 2, 2], "2 {$fn}²{$v} = 1"], [$fn, [1, 2, 3], "4 {$fn}²{$v} = 3"], [$fn, [1, 2, 3], "4 {$fn}²{$v} − 3 = 0"], [$fn, [1, 2, 1], "4 {$fn}²{$v} − 1 = 0"], [$fn, [1, 1, 1], "{$fn}²{$v} = 1"],
            ]);
            $plus = self::solve($g, [$w]);
            return self::setChoices('a square: both roots', $equation, self::solve($g, [$w, self::neg($w)]), [$plus, self::solve($g, [self::neg($w)])], [self::solve(self::CO[$g], [$w]), [$plus[0]]], $rad);
        }
        if ($kind === 9) {
            // sin and cos never leave −1 to 1.
            $equation = self::pick(["$fn $v = " . ($sign > 0 ? '' : '−') . '2', "2 $fn $v = " . ($sign > 0 ? '' : '−') . '3', "2 $fn $v " . ($sign > 0 ? '−' : '+') . ' 3 = 0', "$fn $v = " . ($sign > 0 ? '' : '−') . '√2',
                "{$fn}²{$v} = −1", "3 $fn $v " . ($sign > 0 ? '−' : '+') . ' 4 = 0', "{$fn}²{$v} = 4", "$fn $v = " . ($sign > 0 ? '' : '−') . '√3']);
            return self::setChoices('no solution', $equation, [], [], [self::solve($fn, [[1, 2, 1]]), self::solve($fn, [[$sign, 1, 1]]), self::solve($fn, [[-1, 2, 1]]), self::solve($fn, [[$sign, 2, 3]]), self::solve($fn, [[0, 1, 1]]), self::solve($co, [[1, 2, 1]]),
                self::solve($fn, [[$sign, 2, 2]]), self::solve('tan', [[$sign, 1, 3]])], $rad);
        }
        if ($kind <= 11) {
            // A multiple angle: more laps, more solutions.
            $times = self::pick([2, 2, 3]);
            if ($times === 2) {
                $g = self::pick(['sin', 'cos', 'tan']);
                $w = $g === 'tan' ? self::pick([[1, 1, 3], [1, 3, 3]]) : self::pick([[1, 2, 1], [1, 2, 3], [1, 1, 1], [0, 1, 1], [1, 2, 1], [1, 2, 3]]);
            } else {
                $g = $fn;
                $w = self::pick([[1, 1, 1], [0, 1, 1]]);
            }
            $w[0] *= $sign;
            $equation = "$g {$times}{$v} = " . self::txt($w);
            $right = self::solve($g, [$w], $times);
            $plain = self::solve($g, [$w]);
            return self::setChoices('a multiple angle', $equation, $right, [array_values(array_filter($right, static fn($d): bool => $d * $times < 360)), $plain],
                [array_map(static fn($d) => is_int($d) ? self::norm($d * $times) : $d, $plain), self::solve($g, [self::neg($w)], $times)], $rad);
        }
        if ($kind === 12) {
            // Two functions: the Pythagorean identity makes it a quadratic in one. From A u² + B u + C = 0 with u = fn: A co² − B fn = A + C.
            [$a, $b, $c, $roots] = self::pick([
                [2, -(2 + $sign), $sign, [$half, [1, 1, 1]]], [2, 2 - $sign, -$sign, [$half, [-1, 1, 1]]], [1, -$sign, 0, [[0, 1, 1], [$sign, 1, 1]]], [2, -$sign, 0, [[0, 1, 1], $half]],
                [2, -(4 + $sign), 2 * $sign, [$half]], [2, 4 - $sign, -2 * $sign, [$half]],
            ]);
            $equation = self::terms([[$a, "{$co}²{$v}"], [-$b, "$fn $v"]]) . ' = ' . self::m($a + $c);
            $right = self::solve($fn, $roots);
            return self::setChoices('two functions: use the identity', $equation, $right, [self::solve($co, $roots), self::solve($fn, [$roots[0]])], [self::solve($fn, array_map([self::class, 'neg'], $roots)), self::solve($co, [$roots[0]])], $rad);
        }
        // How many solutions on one turn?
        $form = self::r(1, 8);
        $interval = $rad ? '0 ≤ x < 2π' : '0° ≤ θ < 360°';
        if ($form <= 4) {
            $times = self::pick([1, 2, 2, 3, 3, 4]);
            $g = self::pick(['sin', 'cos', 'tan']);
            $w = $g === 'tan' ? self::pick([[1, 1, 3], [1, 3, 3], [0, 1, 1]]) : self::pick([[1, 2, 1], [1, 2, 3], [1, 1, 1], [0, 1, 1], [2, 1, 1], [3, 2, 1]]);
            $w[0] *= $sign;
            $equation = $g . ' ' . ($times === 1 ? '' : $times) . "$v = " . self::txt($w);
            $count = count(self::solve($g, [$w], $times));
        } elseif ($form <= 6) {
            $g = self::pick(['sin', 'cos']);
            $w = self::pick([[1, 2, 1], [1, 2, 3], [1, 2, 2], [1, 1, 1], [0, 1, 1]]);
            $w[0] *= $sign;
            $equation = "$g($v/2) = " . self::txt($w);
            $count = count(self::solve($g, [$w], 1, 2));
        } else {
            [$equation, $count] = self::pick([
                ["4 {$fn}²{$v} = 1", 4], ["{$fn}²{$v} = 1", 2], ["sin $v cos $v = 0", 4], ["tan²{$v} = 3", 4], ["{$fn}²{$v} = $fn $v", 3], ["2 {$fn}²{$v} − 5 $fn $v + 2 = 0", 2], ["{$fn}²{$v} = 2", 0],
            ]);
        }
        return self::whole('how many solutions', "How many solutions does $equation have for $interval?", $count, ['equation' => $equation, 'unit' => $rad ? 'radians' : 'degrees', 'count' => true]);
    }
}
