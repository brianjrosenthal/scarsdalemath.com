<?php
declare(strict_types=1);

/**
 * Unit 7 of "Hard Algebra II" (HardAlgebra2Puzzles): rational exponents,
 * exponential equations and graphs, what a logarithm is, the laws of
 * logarithms, logarithmic equations and graphs, change of base, and growth
 * and decay. No calculators: every answer is exact.
 *
 * How things are written here: a power is "27^(2/3)", "4^(x + 1)", "2^x",
 * "x²", "2⁻³"; a logarithm is "log₂ 32", "log₂ (x − 2)", "log 7", "log(x + 3)",
 * "ln 2", "ln(x − 1)", and a function takes only what directly follows it, so
 * "log 7/log 3" is (log 7)/(log 3) and "ln 2/0.05" is (ln 2)/0.05.
 *
 * 'given' holds, for the tests: 'expr' (the expression on the page that the
 * answer is the value of, or is identical to); 'equation' ([left, right], in
 * x, whose solutions the answer lists); or the numbers of the problem under
 * names of their own.
 */
final class HardAlgebra2ExpLog {
    use HardAlgebra2Core;

    public const UNIT = 'explog';

    public const SKILLS = [
        'ha2_rational_exponents' => ['title' => 'Rational exponents',
            'trick' => 'x^(m/n) is the nth root of x, raised to the mth power: take the root first, the numbers stay small. A negative exponent means the reciprocal, never a negative number. Multiply powers: add exponents; divide: subtract; a power of a power: multiply. −9^(1/2) is −(9^(1/2)) = −3, but (−9)^(1/2) is not a real number; and (x²)^(1/2) is |x|, not x.'],
        'ha2_exp_equations' => ['title' => 'Exponential equations without logarithms',
            'trick' => 'Write both sides as powers of the same base (4, 8, 1/2 are powers of 2; 9, 27, 1/3 of 3) and set the exponents equal. If 4^x and 2^x both appear, let u = 2^x: it is a quadratic in u, and u can never be negative or 0, so a negative u is thrown out. With x in the base, raise both sides to the reciprocal power; an even power gives two answers.'],
        'ha2_exp_graphs' => ['title' => 'Exponential functions and their graphs',
            'trick' => 'y = a·b^x grows when b > 1 and decays when 0 < b < 1; b^(−x) is (1/b)^x. Its y-intercept is a, and y = a·b^x + k has the horizontal asymptote y = k: the range is y > k when a > 0 and y < k when a < 0. A factor of 1.05 is 5% growth each step, 0.8 is 20% decay. Through two points: divide the y-values to find the power of b.'],
        'ha2_log_meaning' => ['title' => 'What a logarithm is',
            'trick' => 'log_b x = y means exactly b^y = x: a logarithm is an exponent. To evaluate one, write both numbers as powers of the same base: log₉ 27 asks 9^y = 27, so 3^(2y) = 3³ and y = 3/2. log_b 1 = 0 and log_b b = 1. The number inside must be positive and the base must be positive and not 1; log is base 10 and ln is base e.'],
        'ha2_log_laws' => ['title' => 'The laws of logarithms',
            'trick' => 'log(xy) = log x + log y, log(x/y) = log x − log y, log(x^n) = n log x; a root is a power of 1/2 or 1/3. There is NO law for log(x + y), and (log x)² is not 2 log x, and log x/log y is not log(x/y). With log 2 = a and log 3 = b: factor the number into 2s, 3s and 10s, and log 5 = log(10/2) = 1 − a.'],
        'ha2_log_equations' => ['title' => 'Logarithmic equations',
            'trick' => 'Combine the logs into one, then rewrite as a power: log_b (stuff) = c means stuff = b^c. Or, if it is log = log, set the insides equal. Then CHECK every answer in the ORIGINAL equation: each logarithm there must be of a positive number, and an answer that fails is extraneous. 2 log x needs x > 0, but log(x²) does not.'],
        'ha2_log_graphs' => ['title' => 'Logarithmic functions and their graphs',
            'trick' => 'The domain is where the inside of the log is positive (and, under a square root, where the log is 0 or more). y = log_b (x − h) + k has the vertical asymptote x = h. y = log_b x is the inverse of y = b^x: swap x and y, so (3, 8) on one is (8, 3) on the other and the graphs are reflections in y = x. It increases when b > 1 and decreases when 0 < b < 1. log N lies between n and n + 1 when N lies between 10^n and 10^(n + 1).'],
        'ha2_change_of_base' => ['title' => 'Change of base and its friends',
            'trick' => 'log_a b = log b/log a = ln b/ln a (any base, the same on top and bottom). So log_a b · log_b a = 1, log_a b · log_b c = log_a c (the middle cancels), and log₄ 9 = log₂ 3 (the same power of base and number). a^(log_a x) = x and log_a (a^x) = x. To solve 3^x = 7 take the log of both sides: x log 3 = log 7, so x = log 7/log 3 (which means log 7 divided by log 3).'],
        'ha2_growth_decay' => ['title' => 'Growth and decay',
            'trick' => 'Compound interest: A = P(1 + r/n)^(nt), with r a decimal, n times a year. Continuously: A = Pe^(rt), and the time to multiply by k is ln k/r. Half-life h: A = A₀(1/2)^(t/h), so count the halvings: 1/8 left means 3 half-lives. Growing by 300% means multiplying by 4, and losing 20% means multiplying by 0.8.'],
    ];

    public const LESSONS = [
        'ha2_rational_exponents' => [
            ['Evaluate 16^(−3/4)', ['The minus sign means the reciprocal: 1/16^(3/4).', 'Root first: the 4th root of 16 is 2. Then the power: 2³ = 8.'], '1/8'],
            ['Evaluate (8/27)^(−2/3)', ['The minus sign flips the fraction: (27/8)^(2/3).', 'Cube root: 3/2. Then square it.'], '9/4'],
            ['Evaluate −9^(1/2) and (−9)^(1/2)', ['Without brackets the power comes first: −(9^(1/2)) = −3.', 'With brackets it is the square root of −9, which is not a real number.'], '−3, and not a real number'],
            ['Simplify (8x⁶)^(2/3) for x > 0', ['The power goes to each factor: 8^(2/3) = 2² = 4.', '(x⁶)^(2/3) = x^(6 · 2/3) = x⁴.'], '4x⁴'],
        ],
        'ha2_exp_equations' => [
            ['Solve 4^(x + 1) = 8^x', ['Both are powers of 2: 2^(2x + 2) = 2^(3x).', 'Equal exponents: 2x + 2 = 3x.'], 'x = 2'],
            ['Solve 4^x − 2·2^x − 8 = 0', ['Let u = 2^x, so 4^x = u²: u² − 2u − 8 = 0, (u − 4)(u + 2) = 0.', 'u = 4 gives 2^x = 4, x = 2.', 'u = −2 is impossible: a power of 2 is never negative.'], 'x = 2'],
            ['Solve x^(3/2) = 8', ['Raise both sides to the 2/3: x = 8^(2/3).', 'Cube root of 8 is 2, squared is 4.'], 'x = 4'],
            ['Solve x⁻² = 1/9', ['1/x² = 1/9, so x² = 9.', 'An even power: both signs work.'], 'x = −3 or x = 3'],
        ],
        'ha2_exp_graphs' => [
            ['Is y = 3(1/2)^(−x) growth or decay?', ['(1/2)^(−x) = 2^x: the minus sign flips the base.', 'So y = 3·2^x, and 2 > 1.'], 'Exponential growth'],
            ['Find the y-intercept, the asymptote and the range of y = 2·3^x − 5', ['At x = 0: 2·1 − 5 = −3.', 'As x goes far to the left, 3^x goes to 0, so y approaches −5.', '2·3^x is always positive, so y is always above −5.'], 'y-intercept −3, asymptote y = −5, range y > −5'],
            ['y = a·b^x passes through (0, 3) and (2, 12). Find it.', ['At x = 0: a = 3.', 'At x = 2: 3b² = 12, so b² = 4 and b = 2 (a base is positive).'], 'y = 3·2^x'],
            ['By what percent does y = 400(0.8)^t change each time t goes up by 1?', ['Each step multiplies by 0.8 = 1 − 0.20.'], 'It decays by 20%'],
        ],
        'ha2_log_meaning' => [
            ['Evaluate log₉ 27', ['It asks: 9 to what power is 27? 9^y = 27.', 'Both are powers of 3: 3^(2y) = 3³, so 2y = 3.'], '3/2'],
            ['Evaluate log₄ (1/8)', ['4^y = 1/8: 2^(2y) = 2⁻³.', '2y = −3.'], '−3/2'],
            ['Solve logₓ (1/9) = −2', ['x⁻² = 1/9, so x² = 9.', 'A base is positive, so x = 3 only.'], 'x = 3'],
            ['Evaluate log₂ (−8)', ['It asks for a power of 2 that is −8.', '2^y is positive for every y.'], 'It is not defined'],
        ],
        'ha2_log_laws' => [
            ['Expand log(x²y/z³)', ['A product is a sum, a quotient a difference: log x² + log y − log z³.', 'Each power comes out in front.'], '2 log x + log y − 3 log z'],
            ['Evaluate log₆ 4 + log₆ 9', ['A sum of logs is the log of the product: log₆ 36.', '6² = 36.'], '2'],
            ['If log 2 = a and log 3 = b, write log 5 and log 12', ['5 = 10/2, so log 5 = log 10 − log 2 = 1 − a.', '12 = 2²·3, so log 12 = 2 log 2 + log 3.'], '1 − a and 2a + b'],
            ['Is log(x + y) = log x + log y?', ['log x + log y is log(xy), the log of the PRODUCT.', 'Try x = y = 1: log 2 is not 0 + 0.'], 'No: there is no law for the log of a sum'],
        ],
        'ha2_log_equations' => [
            ['Solve log₂ x + log₂ (x − 2) = 3', ['One log: log₂ (x(x − 2)) = 3, so x² − 2x = 2³ = 8.', 'x² − 2x − 8 = 0, (x − 4)(x + 2) = 0: x = 4 or x = −2.', 'Check: at x = −2 the equation has log₂ (−2), which is not defined.'], 'x = 4'],
            ['Solve log(x + 3) − log x = 1', ['One log: log((x + 3)/x) = 1, so (x + 3)/x = 10.', 'x + 3 = 10x, x = 1/3. Check: 1/3 and 10/3 are both positive.'], 'x = 1/3'],
            ['Solve log₃ (x² − 8x) = 2', ['x² − 8x = 3² = 9, so x² − 8x − 9 = 0, (x − 9)(x + 1) = 0.', 'Check: at both x = 9 and x = −1 the inside x² − 8x is 9, which is positive. A negative x is fine here.'], 'x = −1 or x = 9'],
            ['Solve log(x − 4) = log(2x − 1)', ['Equal logs, equal insides: x − 4 = 2x − 1, so x = −3.', 'Check: x − 4 = −7, and log(−7) is not defined.'], 'no solution'],
        ],
        'ha2_log_graphs' => [
            ['Find the domain of y = log(x² − 9)', ['The inside must be positive: x² − 9 > 0.', 'A parabola that opens up is positive outside its roots −3 and 3.'], 'x < −3 or x > 3'],
            ['Find the asymptote and the x-intercept of y = log₂ (x − 3) + 1', ['The inside is 0 at x = 3: the vertical asymptote is x = 3.', 'y = 0: log₂ (x − 3) = −1, so x − 3 = 2⁻¹ = 1/2.'], 'asymptote x = 3, x-intercept 7/2'],
            ['Find the inverse of f(x) = 2^(x − 1) + 3', ['Swap: x = 2^(y − 1) + 3, so x − 3 = 2^(y − 1).', 'Take log₂: y − 1 = log₂ (x − 3).'], 'f⁻¹(x) = log₂ (x − 3) + 1'],
            ['Between which two whole numbers is log 500?', ['100 < 500 < 1000, that is 10² < 500 < 10³.'], 'Between 2 and 3'],
        ],
        'ha2_change_of_base' => [
            ['Evaluate log₈ 32', ['Change to base 2: log₂ 32/log₂ 8.', '5/3.'], '5/3'],
            ['Evaluate log₂ 3 · log₃ 8', ['(log 3/log 2)(log 8/log 3): the log 3 cancels.', 'log 8/log 2 = log₂ 8.'], '3'],
            ['Evaluate 4^(log₂ 3)', ['4 = 2², so it is 2^(2 log₂ 3) = 2^(log₂ 9).', 'A power and a log of the same base undo each other.'], '9'],
            ['Solve 5·2^x = 3^x', ['Take logs: log 5 + x log 2 = x log 3.', 'log 5 = x(log 3 − log 2).'], 'x = log 5/(log 3 − log 2)'],
        ],
        'ha2_growth_decay' => [
            ['1000 dollars at 10% a year, compounded annually. How much after 2 years?', ['Each year multiplies by 1.1: 1000(1.1)².', '1.1² = 1.21.'], '1210 dollars'],
            ['How long does money take to double at 5% compounded continuously?', ['2P = Pe^(0.05t), so e^(0.05t) = 2.', 'Take ln: 0.05t = ln 2.'], 't = ln 2/0.05 years'],
            ['1/8 of a sample is left after 15 years. What is its half-life?', ['1/8 = (1/2)³: three half-lives have passed.', '15 ÷ 3.'], '5 years'],
            ['A culture grows by 300% each hour. When is it 64 times as large?', ['Growing by 300% adds 3 times itself: it is multiplied by 4 (not 3).', '4^t = 64 = 4³.'], 'After 3 hours'],
        ],
    ];

    public const BANKS = [
        'ha2_rational_exponents' => [
            ['For every real number x, (x²)^(1/2) is equal to:', '|x|', ['x', '−x', 'x⁴', '1', 'x or −x, both']],
            ['For every real number x, (x⁶)^(1/2) is equal to:', '|x|³', ['x³', 'x¹²', 'x⁴', '−x³', 'x^(1/3)']],
            ['Which of these is NOT a real number?', '(−16)^(1/4)', ['(−8)^(1/3)', '−16^(1/4)', '(−32)^(1/5)', '16^(−1/4)']],
            ['For x > 0, what does x^(m/n) mean?', 'the nth root of x, raised to the mth power', ['the mth root of x, raised to the nth power', 'x times m, divided by n', 'x to the mth power, divided by n', 'the reciprocal of x^(n/m)']],
        ],
        'ha2_exp_graphs' => [
            ['The graph of y = (1/2)^x is the graph of y = 2^x reflected in:', 'the y-axis', ['the x-axis', 'the line y = x', 'the origin', 'the line y = 1']],
            ['The graph of y = −2^x is the graph of y = 2^x reflected in:', 'the x-axis', ['the y-axis', 'the line y = x', 'the origin', 'the line y = −1']],
            ['The graph of every function y = b^x (b > 0, b ≠ 1) passes through which point?', '(0, 1)', ['(1, 0)', '(0, 0)', '(1, 1)', '(0, b)']],
            ['What is the domain of y = 3·2^x − 5?', 'all real numbers', ['x > 0', 'x > −5', 'x ≥ 0', 'x ≠ 0']],
            ['As x becomes very large and negative, y = 5^x:', 'gets closer and closer to 0 but stays positive', ['becomes very large and negative', 'reaches 0 and stays there', 'becomes very large and positive', 'gets closer and closer to 1']],
            ['Which is the same function as y = 4^(−x)?', 'y = (1/4)^x', ['y = −4^x', 'y = (−4)^x', 'y = 4^(1/x)', 'y = −(1/4)^x']],
        ],
        'ha2_log_meaning' => [
            ['For every base b (b > 0, b ≠ 1), the logarithm of 1 to the base b is:', '0', ['1', 'b', 'not defined', '1/b']],
            ['For every base b (b > 0, b ≠ 1), the logarithm of b to the base b is:', '1', ['0', 'b', 'not defined', 'b²']],
            ['Why can 1 not be the base of a logarithm?', '1 to every power is 1, so no power of 1 is any other number', ['1 to every power is 0', 'Because the logarithm of 1 is 0', 'Because 1 is not a positive number', 'Because dividing by 1 changes nothing']],
            ['log₂ x is negative exactly when:', '0 < x < 1', ['x < 0', 'x < 1', 'x < 2', '−1 < x < 0']],
            ['log₃ x = y means the same as:', '3^y = x', ['x^y = 3', 'y³ = x', '3^x = y', 'x³ = y']],
        ],
        'ha2_log_graphs' => [
            ['The graph of y = log₂ x is the reflection of the graph of y = 2^x in:', 'the line y = x', ['the x-axis', 'the y-axis', 'the origin', 'the line y = −x']],
            ['The graph of every function y = log_b x (b > 0, b ≠ 1) passes through which point?', '(1, 0)', ['(0, 1)', '(0, 0)', '(1, 1)', '(b, 0)']],
            ['What is the range of y = log₃ x?', 'all real numbers', ['y > 0', 'y ≥ 0', 'y > 1', 'y ≠ 0']],
            ['The graph of y = log x has:', 'a vertical asymptote, the y-axis', ['a horizontal asymptote, the x-axis', 'a vertical asymptote, the line x = 1', 'a horizontal asymptote, the line y = 1', 'no asymptote']],
            ['The domain of y = 2^x is all real numbers and its range is y > 0. So for its inverse, y = log₂ x:', 'the domain is x > 0 and the range is all real numbers', ['the domain is all real numbers and the range is y > 0', 'the domain is x > 0 and the range is y > 0', 'the domain is x ≥ 0 and the range is all real numbers', 'the domain is x > 1 and the range is y > 0']],
        ],
        'ha2_change_of_base' => [
            ['To derive the change of base formula, let y = log_a b. Then:', 'a^y = b, so y log a = log b, so y = log b/log a', ['b^y = a, so y log b = log a, so y = log a/log b', 'a^y = b, so log a + log y = log b, so y = log b − log a', 'y^a = b, so a log y = log b, so y = log b/a', 'a^b = y, so b log a = log y, so y = b log a']],
            ['For positive numbers a and b, neither of them 1, (log_a b)(log_b a) is always:', '1', ['0', 'ab', 'log(ab)', 'a/b']],
            ['For positive numbers a and x (a ≠ 1), a^(log_a x) is always:', 'x', ['a', '1', 'a^x', 'x^a']],
            ['For positive numbers a and b (a ≠ 1) and any n ≠ 0, the logarithm of b^n to the base a^n is always:', 'log_a b', ['n log_a b', 'n² log_a b', '(log_a b)^n', 'log_a b + n']],
        ],
        'ha2_growth_decay' => [
            ['In A = P(1 + r/n)^(nt), what is n?', 'the number of times a year the interest is compounded', ['the number of years', 'the number of dollars invested', 'the interest rate as a decimal', 'the number of payments made']],
            ['The same amount is invested at the same yearly rate for one year. Which way of compounding gives the MOST?', 'continuously', ['annually', 'quarterly', 'monthly', 'they all give the same']],
            ['Which formula gives continuous compounding?', 'A = Pe^(rt)', ['A = P(1 + r)^t', 'A = P(1 + rt)', 'A = P(1 + r/n)^(nt)', 'A = Pr^(et)']],
            ['A quantity is multiplied by 1/2 every h years. Which gives the amount after t years, starting from A₀?', 'A₀(1/2)^(t/h)', ['A₀(1/2)^(ht)', 'A₀(1/2)^(h/t)', 'A₀(1/2)^t', 'A₀ − t/(2h)']],
        ],
    ];

    // ---- how this unit writes things ----------------------------------------------------

    /** Digits set low, for the base of a logarithm: "₁₀", "₀.₅". */
    private static function sub($n): string {
        return strtr((string)$n, ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '4' => '₄', '5' => '₅', '6' => '₆', '7' => '₇', '8' => '₈', '9' => '₉']);
    }

    /** Whether something can follow "log " without brackets: a number, a letter, a root of one, a power of e. */
    private static function bare(string $text): bool {
        return preg_match('/^(?:[√∛]?(?:\d+(?:\.\d+)?|[a-zA-Z])|e[²³⁴⁵⁶⁷⁸⁹])$/u', $text) === 1;
    }

    /** A logarithm: "log₂ 32", "log₂ (x − 2)", "log 7", "log(x + 3)", "ln 2", "ln(x − 1)". $base is 10, 'e', 'x' or a number. */
    private static function lg($base, string $arg): string {
        if ($base === 10 || $base === 'e') {
            return ($base === 10 ? 'log' : 'ln') . (self::bare($arg) ? ' ' . $arg : "($arg)");
        }
        return 'log' . ($base === 'x' ? 'ₓ' : self::sub($base)) . ' ' . (self::bare($arg) ? $arg : "($arg)");
    }

    /** A power: "27^(2/3)", "4^(x + 1)", "2^x", "x²", "(8/27)^(−2/3)", "2⁻³", "7⁰". Both parts are written already. */
    private static function ex(string $base, string $exp): string {
        $b = preg_match('/^(\d+(\.\d+)?|[a-z])$/', $base) === 1 ? $base : "($base)";
        if (preg_match('/^−?\d+$/u', $exp) === 1) {
            $n = (int)str_replace('−', '-', $exp);
            return $n === 0 ? $b . '⁰' : self::pw($b, $n);
        }
        return $b . '^' . (preg_match('/^[a-z]$/', $exp) === 1 ? $exp : "($exp)");
    }

    /** a·b^exp + k: "3·2^x + 1", "−(1/2)^x", "500(1.08)^t − 4". $b and $exp are written already. */
    private static function expo(int $a, string $b, string $exp, int $k = 0): string {
        $whole = preg_match('/^\d+$/', $b) === 1;
        $power = ($whole ? $b : "($b)") . '^' . (preg_match('/^[a-z]$/', $exp) === 1 ? $exp : "($exp)");
        $text = $a === 1 ? $power : ($a === -1 ? '−' . $power : self::m($a) . ($whole ? '·' : '') . $power);
        return $text . ($k === 0 ? '' : ($k < 0 ? ' − ' : ' + ') . abs($k));
    }

    /** A root: "√x", "∛(x²)", "⁴√(x³)". */
    private static function root(int $index, string $inside): string {
        return [2 => '√', 3 => '∛', 4 => '⁴√', 5 => '⁵√'][$index] . (preg_match('/^(\d+|[a-z])$/', $inside) === 1 ? $inside : "($inside)");
    }

    /** x to the $n/$d: "x^(2/3)", "x²", "x", "1". */
    private static function xp(int $n, int $d): string {
        return $n === 0 ? '1' : self::ex('x', self::frac($n, $d));
    }

    /** A number to type that may be a fraction: $n/$d. */
    private static function num(string $kind, string $prompt, int $n, int $d, array $given): array {
        return self::typed($kind, $prompt, $n / $d, self::frac($n, $d), $given, ['/'], 'a whole number or a fraction like 9/4');
    }

    /** A set of solutions, smallest first, as [how it is written, what it is]: "x = −1/3 or x = 2"; a solution is a whole number or [num, den]. */
    private static function sols(array $values): array {
        $all = [];
        foreach ($values as $v) {
            [$n, $d] = is_array($v) ? $v : [$v, 1];
            $all[sprintf('%.9f', $n / $d + 0.0)] = [$n / $d, self::frac($n, $d)];
        }
        usort($all, static fn(array $a, array $b): int => $a[0] <=> $b[0]);
        return [$all === [] ? 'no solution' : implode(' or ', array_map(static fn(array $s): string => 'x = ' . $s[1], $all)), array_map(static fn(array $s): string => sprintf('%.9f', $s[0]), $all)];
    }

    /** Like choices(), but the first $must of the wrong answers (the mistakes the question is about) are offered whenever they can be. */
    private static function chosen(string $kind, string $prompt, string $right, $rightKey, array $candidates, ?array $given = null, int $must = 2): ?array {
        $taken = [json_encode($rightKey) => true, 'text:' . $right => true];
        $kept = [];
        foreach ([...array_slice($candidates, 0, $must), ...self::shuffled(array_slice($candidates, $must))] as [$text, $key]) {
            $id = json_encode($key);
            if (!isset($taken[$id]) && !isset($taken['text:' . $text]) && count($kept) < 4) {
                $taken[$id] = true;
                $taken['text:' . $text] = true;
                $kept[] = [$text, $key];
            }
        }
        return self::choices($kind, $prompt, $right, $rightKey, $kept, $given);
    }

    /** Like mc(), but the first $must of the wrong answers are offered whenever they can be. @param string[] $wrong */
    private static function lead(string $kind, string $prompt, string $right, array $wrong, ?array $given = null, int $must = 2): ?array {
        return self::mcFirst($kind, $prompt, $right, array_slice($wrong, 0, $must), array_slice($wrong, $must), $given);
    }

    /** Five sets of solutions to choose from; the first $must wrong ones are offered whenever they can be. */
    private static function sets(string $kind, string $prompt, array $right, array $wrong, array $given, int $must = 2): ?array {
        [$text, $key] = self::sols($right);
        return self::chosen($kind, $prompt, $text, $key, array_map(static fn(array $w): array => self::sols($w), $wrong), $given, $must);
    }

    /** ax + c with the number first when a is negative: "2x − 3", "27 − 6x". */
    private static function linear(int $a, int $c): string {
        return $a < 0 && $c > 0 ? "$c − " . ($a === -1 ? '' : -$a) . 'x' : self::poly([$a, $c]);
    }

    private static function key(float $value): string {
        return sprintf('%.8g', $value);
    }

    /** Fractions as [num, den]: the sum, the product, and in lowest terms with a positive denominator. */
    private static function qn(array $q): array {
        $g = self::gcd($q[0], $q[1]) ?: 1;
        return $q[1] < 0 ? [-intdiv($q[0], $g), -intdiv($q[1], $g)] : [intdiv($q[0], $g), intdiv($q[1], $g)];
    }

    private static function qadd(array $a, array $b, int $times = 1): array {
        return self::qn([$a[0] * $b[1] + $times * $b[0] * $a[1], $a[1] * $b[1]]);
    }

    private static function qmul(array $a, array $b): array {
        return self::qn([$a[0] * $b[0], $a[1] * $b[1]]);
    }

    // ---- rational exponents ---------------------------------------------------------------

    private static function gen_rational_exponents(): ?array {
        $kind = self::r(1, 16);
        if ($kind <= 3) {
            // (c^q) to the ±p/q: the root first, then the power.
            $q = self::pick([2, 2, 3, 3, 4, 5]);
            $c = self::r($kind === 3 ? 1 : 2, [2 => 10, 3 => 5, 4 => 3, 5 => 3][$q]);
            $p = self::pick([2 => [1, 3], 3 => [1, 2, 4], 4 => [1, 3], 5 => [2, 3, 4]][$q]);
            if ($c ** $p > 1000) {
                return null;
            }
            if ($kind === 1) {
                $expr = self::ex((string)($c ** $q), self::frac($p, $q));
                return self::num('a whole number to a positive power', "Evaluate: $expr", $c ** $p, 1, ['expr' => $expr]);
            }
            if ($kind === 2) {
                $expr = self::ex((string)($c ** $q), self::frac(-$p, $q));
                return self::num('a whole number to a negative power', "Evaluate: $expr", 1, $c ** $p, ['expr' => $expr]);
            }
            $c2 = self::r(2, 5);
            if ($q > 3 || $c > 5 || self::gcd($c, $c2) !== 1 || $c2 ** $p > 1000) {
                return null;
            }
            $sign = self::pick([1, -1, -1]);
            $expr = self::ex(self::frac($c ** $q, $c2 ** $q), self::frac($sign * $p, $q));
            return $sign > 0 ? self::num('a fraction to a positive power', "Evaluate: $expr", $c ** $p, $c2 ** $p, ['expr' => $expr])
                             : self::num('a fraction to a negative power', "Evaluate: $expr", $c2 ** $p, $c ** $p, ['expr' => $expr]);
        }
        if ($kind === 4) {
            // A negative base with an odd root: it IS a real number.
            $q = self::pick([3, 3, 5]);
            $c = self::r(2, $q === 3 ? 5 : 2);
            $p = self::pick($q === 3 ? [1, 2, 4, 5] : [1, 2, 3, 4]);
            if ($c ** $p > 1024) {
                return null;
            }
            $expr = self::ex(self::m(-($c ** $q)), self::frac($p, $q));
            return self::num('a negative base, an odd root', "Evaluate (it is a real number): $expr", (-$c) ** $p, 1, ['negative base' => [-($c ** $q), $p, $q], 'expr' => $expr]);
        }
        if ($kind === 5) {
            // Decimals: 0.25 is (1/2)², 0.125 is (1/2)³.
            if (self::r(1, 3) <= 2) {
                $n = self::r(1, 9);
                [$p, $shown] = self::pick([[1, '0.5'], [3, '1.5'], [-1, '−0.5'], [-3, '−1.5'], [1, '1/2'], [3, '3/2'], [-1, '−1/2'], [-3, '−3/2']]);
                $expr = self::ex(self::m($n * $n / 100), $shown);
            } else {
                $n = self::r(1, 5);
                $p = self::pick([1, 2, -1, -2]);
                $expr = self::ex(self::m($n ** 3 / 1000), self::frac($p, 3));
            }
            [$top, $bottom] = $p > 0 ? [$n ** $p, 10 ** $p] : [10 ** -$p, $n ** -$p];
            return self::num('a decimal base', "Evaluate (a whole number or a fraction): $expr", $top, $bottom, ['expr' => $expr]);
        }
        if ($kind <= 7) {
            $n = self::r(2, 5);
            $m = self::r(1, $kind === 6 ? 7 : 5);
            if ($m === $n || self::gcd($m, $n) !== 1) {
                return null;
            }
            $s = self::r(1, 3) === 1 ? -1 : 1;
            $rad = static fn(int $index, int $power): string => $index === 1 ? self::pw('x', $power) : self::root($index, self::pw('x', $power));
            if ($kind === 6) {
                // From a radical to an exponent.
                $expr = ($s < 0 ? '1/' : '') . $rad($n, $m);
                $cands = [];
                foreach ([[$s * $n, $m], [-$s * $m, $n], [$s * $m * $n, 1], [$s * ($m - $n), 1], [$s, $m * $n], [-$s * $n, $m], [$s * ($m + $n), 1]] as [$a, $b]) {
                    $cands[] = [self::xp($a, $b), self::frac($a, $b)];
                }
                return self::chosen('from a radical to an exponent' . ($s < 0 ? ', a reciprocal' : ''), "Write with a rational exponent (x > 0): $expr", self::xp($s * $m, $n), self::frac($s * $m, $n), $cands, ['expr' => $expr]);
            }
            // From an exponent to a radical.
            $expr = self::ex('x', self::frac($s * $m, $n));
            $line = ($m === 1 ? '' : $m) . "x/$n";
            $right = ($s < 0 ? '1/' : '') . $rad($n, $m);
            return self::lead('from an exponent to a radical' . ($s < 0 ? ', a negative exponent' : ''), "Which is the same as $expr for x > 0?", $right,
                [($s < 0 ? '' : '1/') . $rad($n, $m), $rad($m, $n), '1/' . $rad($m, $n), '−' . $rad($n, $m), ($s < 0 ? '−' : '') . $line, '−' . $rad($m, $n)], ['expr' => $expr]);
        }
        if ($kind <= 10) {
            // The laws of exponents with fractions.
            $pool = [[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [3, 2], [1, 6], [5, 6], [2, 1], [3, 1], [-1, 2], [-1, 3], [4, 3], [5, 2]];
            [$e1, $e2] = self::shuffled($pool);
            $xe = static fn(array $e): string => self::ex('x', self::frac($e[0], $e[1]));
            $inv = [$e2[1] * ($e2[0] < 0 ? -1 : 1), abs($e2[0])];
            $tops = [$e1[0] + $e2[0], $e1[1] + $e2[1]];
            [$sum, $diff, $prod, $quot] = [self::qadd($e1, $e2), self::qadd($e1, $e2, -1), self::qmul($e1, $e2), self::qmul($e1, $inv)];
            if ($kind === 8) {
                [$how, $expr, $right, $others] = ['a product of powers', $xe($e1) . '·' . $xe($e2), $sum, [$prod, $diff, $tops, $quot, [-$sum[0], $sum[1]], [-$diff[0], $diff[1]]]];
            } elseif ($kind === 9) {
                [$how, $expr, $right, $others] = ['a quotient of powers', $xe($e1) . '/' . $xe($e2), $diff, [$quot, $sum, [-$diff[0], $diff[1]], $prod, $tops, [-$sum[0], $sum[1]]]];
            } else {
                [$how, $expr, $right, $others] = ['a power of a power', self::ex($xe($e1), self::frac($e2[0], $e2[1])), $prod, [$sum, $quot, $tops, $diff, [-$prod[0], $prod[1]], [-$diff[0], $diff[1]]]];
            }
            return self::chosen($how, "Simplify (x > 0): $expr", self::xp($right[0], $right[1]), self::frac($right[0], $right[1]),
                array_map(static fn(array $e): array => [self::xp($e[0], $e[1]), self::frac($e[0], $e[1])], $others), ['expr' => $expr]);
        }
        if ($kind === 11) {
            // (c^q · x^(qk)) to the p/q: the power goes to the number too.
            $q = self::pick([2, 3]);
            $c = self::r(2, $q === 2 ? 5 : 3);
            $k = self::r(1, 3);
            $p = self::pick($q === 2 ? [1, 3, -1] : [1, 2, -1, -2]);
            $P = abs($p);
            [$C, $big] = [$c ** $P, $c ** $q];
            $X = self::pw('x', $P * $k);
            $expr = self::ex($big . self::pw('x', $q * $k), self::frac($p, $q));
            $at = 1.7;
            $v = $C * $at ** ($P * $k);
            if ($p > 0) {
                $coef = self::gcd($big * $P, $q) === $q ? intdiv($big * $P, $q) . $X : self::frac($big * $P, $q);
                $coef = str_contains($coef, '/') ? str_replace('/', $X . '/', $coef) : $coef;
                return self::chosen('a power of a product', "Simplify (x > 0): $expr", $C . $X, self::key($v), [
                    [$big . $X, self::key($big * $at ** ($P * $k))], [$coef, self::key($big * $P / $q * $at ** ($P * $k))], [$C . self::pw('x', $q * $k), self::key($C * $at ** ($q * $k))],
                    [$C . self::ex('x', self::frac($q * $q * $k + $p, $q)), self::key($C * $at ** ($q * $k + $p / $q))], ["1/($C$X)", self::key(1 / $v)], ['−' . $C . $X, self::key(-$v)],
                ], ['expr' => $expr]);
            }
            return self::chosen('a power of a product, a negative exponent', "Simplify (x > 0): $expr", "1/($C$X)", self::key(1 / $v), [
                ['−' . $C . $X, self::key(-$v)], [$C . $X, self::key($v)], ["1/($big$X)", self::key(1 / ($big * $at ** ($P * $k)))], ["−1/($C$X)", self::key(-1 / $v)],
                ["1/($C" . self::pw('x', $q * $k) . ')', self::key(1 / ($C * $at ** ($q * $k)))], ["$X/$C", self::key($at ** ($P * $k) / $C)],
            ], ['expr' => $expr]);
        }
        if ($kind === 12) {
            // −9^(1/2) against (−9)^(1/2): what the minus sign belongs to.
            $variant = self::r(1, 5);
            $n = self::r(2, $variant >= 4 ? 5 : 9);
            [$sq, $cube] = [$n * $n, $n ** 3];
            [$expr, $minus, $right] = [
                1 => ["−$sq^(1/2)", [-1, $sq, 2, 1], [self::m(-$n), -$n]],
                2 => ["(−$sq)^(1/2)", [1, -$sq, 2, 1], ['not a real number', 'none']],
                3 => ["−$sq^(−1/2)", [-1, $sq, 2, -1], [self::frac(-1, $n), -1 / $n]],
                4 => ["(−$cube)^(1/3)", [1, -$cube, 3, 1], [self::m(-$n), -$n]],
                5 => ["(−$sq)^(−1/2)", [1, -$sq, 2, -1], ['not a real number', 'none']],
            ][$variant];
            $big = $variant === 4 ? [$cube, 3] : [$sq, 2];
            $cands = [[(string)$n, $n], [self::m(-$n), -$n], ['not a real number', 'none'], [self::frac(1, $n), 1 / $n], [self::frac(-1, $n), -1 / $n], [self::frac($big[0], $big[1]), $big[0] / $big[1]], [self::frac(-$big[0], $big[1]), -$big[0] / $big[1]]];
            return self::chosen('what the minus sign belongs to, ' . ['', 'no brackets', 'brackets, an even root', 'no brackets, a negative exponent', 'brackets, an odd root', 'brackets, an even root, a negative exponent'][$variant], "Evaluate: $expr",
                $right[0], is_string($right[1]) ? $right[1] : self::key($right[1]), array_map(static fn(array $c): array => [$c[0], is_string($c[1]) ? $c[1] : self::key($c[1])], $cands), ['minus' => $minus, 'expr' => $expr], 3);
        }
        if ($kind === 13) {
            [$a, $b, $n] = [self::r(1, 5), self::r(2, 5), self::r(1, 3)];
            if (self::gcd($a, $b) !== 1) {
                return null;
            }
            $expr = self::ex(self::frac($a, $b), self::m(-$n));
            return self::num('a fraction to a negative whole power', "Evaluate: $expr", $b ** $n, $a ** $n, ['expr' => $expr]);
        }
        if ($kind === 14) {
            // Zero and negative exponents, and what −7⁰ is.
            [$a, $b, $n, $k] = [self::r(2, 9), self::r(2, 5), self::r(1, 3), self::r(2, 5)];
            [$first, $value] = self::pick([["{$a}⁰", 1], ["(−$a)⁰", 1], ["−{$a}⁰", -1], ["{$k}·{$a}⁰", $k]]);
            $plus = self::r(1, 2) === 1;
            $expr = $first . ($plus ? ' + ' : ' − ') . self::pw((string)$b, -$n);
            return self::num('zero and negative exponents', "Evaluate: $expr", $value * $b ** $n + ($plus ? 1 : -1), $b ** $n, ['expr' => $expr]);
        }
        return self::bank('ha2_rational_exponents');
    }

    // ---- exponential equations ------------------------------------------------------------

    /** (g²)^x + B·g^x + C, written "4^x − 6·2^x + 8" or "2^(2x) − 6·2^x + 8". */
    private static function expQuadratic(int $g, int $B, int $C): string {
        $text = self::pick([($g * $g) . '^x', "$g^(2x)"]);
        $text .= $B === 0 ? '' : ($B < 0 ? ' − ' : ' + ') . (abs($B) === 1 ? '' : abs($B) . '·') . "$g^x";
        return $text . ($C === 0 ? '' : ($C < 0 ? ' − ' : ' + ') . abs($C));
    }

    private static function gen_exp_equations(): ?array {
        $kind = self::r(1, 13);
        $g = self::pick([2, 2, 3, 5]);
        $top = [2 => 5, 3 => 3, 5 => 3][$g];
        if ($kind <= 3) {
            // The same base after rewriting: (g^i)^(mx + c) = (g^j)^(nx + d).
            [$i, $j] = [self::r(1, $top), self::r(1, $top)];
            [$m, $n, $c, $d] = [self::r(1, 3), self::r(1, 3), self::r(-3, 3), self::r(-3, 3)];
            $den = $i * $m - $j * $n;
            if ($i === $j || $den === 0 || ($c === 0 && $d === 0)) {
                return null;
            }
            [$xn, $xd] = self::qn([$j * $d - $i * $c, $den]);
            if ($xd > 6 || abs($xn) > 12 * $xd) {
                return null;
            }
            [$left, $right] = [self::ex((string)($g ** $i), self::poly([$m, $c])), self::ex((string)($g ** $j), self::poly([$n, $d]))];
            return self::num('the same base after rewriting', "Solve for x: $left = $right", $xn, $xd, ['equation' => [$left, $right]]);
        }
        if ($kind <= 5) {
            // A reciprocal: (1/2)^x = 8, 25^x = 1/125.
            [$i, $j, $c] = [self::r(1, $top), self::r(1, $top), self::pick([0, 0, self::nz(-3, 3)])];
            [$A, $B] = [$g ** $i, $g ** $j];
            $form = self::r(1, 3);
            [$left, $right] = [1 => [self::ex("1/$A", self::poly([1, $c])), (string)$B], 2 => [self::ex((string)$A, self::poly([1, $c])), "1/$B"], 3 => [self::ex("1/$A", self::poly([1, $c])), "1/$B"]][$form];
            [$xn, $xd] = self::qadd([$form === 3 ? $j : -$j, $i], [$c, 1], -1);
            return self::num('a reciprocal: ' . ['', 'in the base', 'on the right', 'on both sides'][$form], "Solve for x: $left = $right", $xn, $xd, ['equation' => [$left, $right]]);
        }
        if ($kind === 6) {
            // g^x · (g^i)^(x + c) = g^k.
            [$i, $c, $k] = [self::r(2, 3), self::nz(-2, 2), self::r(1, 6)];
            if ($g ** $k > 1024 || $g ** $i > 64) {
                return null;
            }
            $left = "$g^x·" . self::ex((string)($g ** $i), self::poly([1, $c]));
            return self::num('a product of powers', "Solve for x: $left = " . $g ** $k, $k - $i * $c, 1 + $i, ['equation' => [$left, (string)($g ** $k)]]);
        }
        if ($kind <= 9) {
            if ($g === 5) {
                $g = 3;
            }
            $p = self::r(0, $g === 2 ? 3 : 2);
            if ($kind === 7) {
                // Quadratic in g^x, both values of g^x positive.
                $q = self::r($p + 1, $g === 2 ? 4 : 3);
                [$u1, $u2] = [$g ** $p, $g ** $q];
                $left = self::expQuadratic($g, -($u1 + $u2), $u1 * $u2);
                return self::sets('quadratic in an exponential, two solutions', "Solve: $left = 0", [$p, $q], [[$u1, $u2], [$p], [$q], [-$p, -$q], [], [$p + 1, $q + 1], [$q, $u2], [$p, $u1]], ['equation' => [$left, '0']]);
            }
            $n = self::r(1, 9);
            $u1 = $g ** $p;
            if ($kind === 8) {
                // One value of g^x is negative and is thrown out.
                if ($n === $u1) {
                    return null;
                }
                $left = self::expQuadratic($g, $n - $u1, -$n * $u1);
                return self::sets('quadratic in an exponential, one value rejected', "Solve: $left = 0", [$p], [[$p, -$n], [$u1], [-$n], [], [-$p], [$p, $n], [$u1, -$n], [$p + 1]], ['equation' => [$left, '0']]);
            }
            // Both are negative: nothing.
            if ($p === 0) {
                return null;
            }
            $left = self::expQuadratic($g, $n + $u1, $n * $u1);
            return self::sets('quadratic in an exponential, both values rejected', "Solve: $left = 0", [], [[-$p], [$p], [-$n, -$u1], [-$n], [-$u1], [$p, $n], [0]], ['equation' => [$left, '0']]);
        }
        if ($kind === 10) {
            // x in the base, an odd numerator: one answer.
            [$p, $q] = self::pick([[1, 2], [3, 2], [1, 3], [3, 4], [1, 4], [-1, 2], [-3, 2], [-1, 3], [5, 2]]);
            $c = self::r(2, [2 => 9, 3 => 5, 4 => 3][$q]);
            if ($c ** abs($p) > 1000) {
                return null;
            }
            [$left, $right] = [self::ex('x', self::frac($p, $q)), $p > 0 ? (string)($c ** $p) : '1/' . $c ** -$p];
            return self::whole('x in the base, a rational exponent', "Solve for x: $left = $right", $c ** $q, ['equation' => [$left, $right]]);
        }
        if ($kind === 11) {
            // x in the base, an even negative exponent: two answers.
            $n = self::r(2, 9);
            $form = self::r(1, 3);
            if ($form === 3 && $n > 3) {
                return null;
            }
            [$left, $right, $answer] = [1 => ['x⁻²', '1/' . $n * $n, [$n, -$n]], 2 => ['x⁻²', (string)($n * $n), [[1, $n], [-1, $n]]], 3 => ['x⁻⁴', '1/' . $n ** 4, [$n, -$n]]][$form];
            $sq = $form === 3 ? $n ** 4 : $n * $n;
            $first = $form === 2 ? [[[1, $n]], [$n, -$n], [$n]] : [[$n], [[1, $n], [-1, $n]], [[1, $n]]];
            return self::sets('x in the base, an even negative exponent', "Solve: $left = $right", $answer, [...$first, [$sq], [[1, $sq]], [], [-$n], [$sq, -$sq]], ['equation' => [$left, $right]]);
        }
        if ($kind === 12) {
            // A power of a positive number is never negative; but it can be a fraction.
            $j = self::r(1, $top);
            $B = $g ** $j;
            $form = self::r(1, 3);
            [$left, $right] = [1 => ["$g^x", "−$B"], 2 => ["$g^x + $B", '0'], 3 => ["$g^x", "1/$B"]][$form];
            return self::sets($form === 3 ? 'a reciprocal on the right, not a negative number' : 'a power is never negative', "Solve: $left = $right", $form === 3 ? [-$j] : [],
                [[], [$j], [-$j], [[1, $j]], [[-1, $j]], [0], [-$B]], ['equation' => [$left, $right]], 3);
        }
        // A power equal to 1: the exponent is 0.
        $a = self::r(2, 9);
        [$r1, $r2] = [self::r(-6, 5), self::r(-5, 6)];
        if ($r1 >= $r2) {
            return null;
        }
        $left = self::ex((string)$a, self::poly(self::fromRoots([$r1, $r2])));
        return self::sets('a power equal to 1', "Solve: $left = 1", [$r1, $r2], [[$r1], [$r2], [], [0], [-$r1, -$r2], [1], [0, $r1 + $r2], [$r1 + 1, $r2 + 1]], ['equation' => [$left, '1']]);
    }

    // ---- exponential functions and their graphs -------------------------------------------

    private static function gen_exp_graphs(): ?array {
        $kind = self::r(1, 12);
        if ($kind === 1) {
            $a = self::pick([1, 2, 3, 5, 40, 100, 250]);
            $b = self::pick(['2', '3', '1.5', '1.08', '3/2', '5/4', '1/2', '1/3', '2/3', '0.5', '0.9', '0.75']);
            $negative = self::r(1, 3) === 1;
            $above = in_array($b, ['2', '3', '1.5', '1.08', '3/2', '5/4'], true);
            $expr = self::expo($a, $b, $negative ? '−x' : 'x');
            return self::fixed('growth or decay, ' . ($above ? 'a base above 1' : 'a base below 1') . ($negative ? ', a negative exponent' : ''), "Is this exponential growth or exponential decay?\ny = $expr",
                ['Exponential growth', 'Exponential decay', 'Linear growth', 'Linear decay', 'Neither: it is constant'], $above !== $negative ? 0 : 1, ['expr' => $expr]);
        }
        if ($kind <= 5) {
            // y = a·b^x + k, or y = a·b^(x − h) + k.
            $a = self::pick([1, 1, 2, 3, 4, -1, -2, -3]);
            $k = self::r(-6, 6);
            $h = 0;
            if (self::r(1, 2) === 1) {
                $b = self::pick(['2', '3', '5', '1/2', '1/3']);
                [$bn, $bd] = str_contains($b, '/') ? [1, (int)substr($b, 2)] : [(int)$b, 1];
                $expr = self::expo($a, $b, 'x', $k);
            } else {
                [$bn, $bd] = [self::pick([2, 3]), 1];
                $h = self::nz(-3, 3);
                $expr = self::expo($a, (string)$bn, self::poly([1, -$h]), $k);
            }
            // The value at 0: a·b^(−h) + k.
            [$yn, $yd] = $h > 0 ? [$a * $bd ** $h, $bn ** $h] : [$a * $bn ** -$h, $bd ** -$h];
            [$yn, $yd] = self::qadd([$yn, $yd], [$k, 1]);
            $given = ['expr' => $expr];
            if ($kind === 2) {
                return self::num('the y-intercept', "Where does the graph of y = $expr cross the y-axis? (Give the value of y.)", $yn, $yd, $given);
            }
            if ($kind === 3) {
                return self::lead('the horizontal asymptote', "What is the horizontal asymptote of the graph of y = $expr?", 'y = ' . self::m($k),
                    ['x = ' . self::m($k), 'y = ' . self::frac($yn, $yd), 'y = ' . self::m(-$k), 'x = 0', 'y = ' . self::m($a), 'y = 0', 'y = 1', 'x = ' . self::m($h)], $given);
            }
            if ($kind === 4) {
                $tk = self::m($k);
                return self::lead('the range, ' . ($a > 0 ? 'above the asymptote' : 'below the asymptote'), "What is the range of y = $expr?", $a > 0 ? "y > $tk" : "y < $tk",
                    ["y > $tk", "y < $tk", "y ≥ $tk", "y ≤ $tk", 'all real numbers', 'y > 0', 'y < 0', "y ≠ $tk", 'y > ' . self::frac($yn, $yd)], $given);
            }
            // Which point is on the graph.
            $x0 = self::pick([-2, -1, 1, 2, 3]);
            $f = static fn(float $x): float => $a * ($bn / $bd) ** ($x - $h) + $k;
            $e = $x0 - $h;
            [$pn, $pd] = self::qadd($e >= 0 ? [$a * $bn ** $e, $bd ** $e] : [$a * $bd ** -$e, $bn ** -$e], [$k, 1]);
            if ($pd > 9 || abs($pn) > 99 * $pd) {
                return null;
            }
            $point = static fn($x, array $y): array => ['(' . (is_array($x) ? self::frac($x[0], $x[1]) : self::m($x)) . ', ' . self::frac($y[0], $y[1]) . ')', is_array($x) ? $x[0] / $x[1] : $x, $y[0] / $y[1]];
            $wrong = [];
            foreach ([$point($x0, self::qadd([$a * $bn * $e, $bd], [$k, 1])), $point(0, [$k, 1]), $point($h, [$k, 1]), $point($h + 1, [$a + $k, 1]), $point($x0, [-$pn, $pd]), $point(-$x0, [$pn, $pd]), $point([$pn, $pd], [$x0, 1]), $point($x0, self::qadd([$pn, $pd], [$k, 1], -1)),
                      $point($x0, self::qadd([$pn, $pd], [1, 1])), $point($x0 + 1, [$pn, $pd])] as [$text, $px, $py]) {
                if (abs($f((float)$px) - $py) > 1e-9) {
                    $wrong[] = $text;
                }
            }
            return self::lead('which point is on the graph', "Which point is on the graph of y = $expr?", $point($x0, [$pn, $pd])[0], $wrong, $given);
        }
        if ($kind <= 7) {
            // The equation after a shift or a reflection of y = b^x.
            $b = (string)self::pick([2, 3, 10]);
            [$h, $k] = [self::nz(-5, 5), self::nz(-5, 5)];
            $units = static fn(int $n): string => abs($n) . (abs($n) === 1 ? ' unit' : ' units');
            $vertical = $units($k) . ($k > 0 ? ' up' : ' down');
            $which = self::r(1, 3);
            $eq = static fn(int $a, string $exp, int $k): string => 'y = ' . self::expo($a, $b, $exp, $k);
            if ($which === 1) {
                $shifted = static fn(int $h, int $k): string => $eq(1, self::poly([1, -$h]), $k);
                return self::lead('a shift', "The graph of y = $b^x is shifted " . $units($h) . ($h > 0 ? ' to the right' : ' to the left') . " and $vertical. Which is the new graph?", $shifted($h, $k),
                    [$shifted(-$h, $k), $shifted($h, -$k), $shifted(-$h, -$k), $shifted($k, $h), $shifted(-$k, -$h), $shifted(-$k, $h)], ['map' => [1, 1, $h, $k], 'base' => (int)$b]);
            }
            if ($which === 2) {
                return self::lead('a reflection in the x-axis', "The graph of y = $b^x is reflected in the x-axis and then shifted $vertical. Which is the new graph?", $eq(-1, 'x', $k),
                    [$eq(1, '−x', $k), $eq(-1, 'x', -$k), $eq(1, '−x', -$k), $eq(-1, '−x', $k), $eq(-1, self::poly([1, $k]), 0), $eq(1, 'x', $k)], ['map' => [1, -1, 0, $k], 'base' => (int)$b]);
            }
            return self::lead('a reflection in the y-axis', "The graph of y = $b^x is reflected in the y-axis and then shifted $vertical. Which is the new graph?", $eq(1, '−x', $k),
                [$eq(-1, 'x', $k), $eq(1, '−x', -$k), $eq(-1, '−x', $k), $eq(-1, 'x', -$k), $eq(1, 'x', $k), $eq(-1, '−x', -$k)], ['map' => [-1, 1, 0, $k], 'base' => (int)$b]);
        }
        if ($kind === 8) {
            // From the factor to the percent.
            $f = self::pick([1.05, 1.2, 1.5, 1.08, 1.25, 2, 3, 1.6, 1.12, 0.8, 0.95, 0.75, 0.5, 0.6, 0.92, 0.25, 0.1, 0.88]);
            $P = self::pick([50, 200, 400, 1200, 5000]);
            $expr = self::expo($P, self::m($f), 't');
            $pct = (int)round(abs($f - 1) * 100);
            [$dir, $other] = $f > 1 ? ['grows', 'decays'] : ['decays', 'grows'];
            $say = static fn(string $dir, float $pct): string => "It $dir by " . self::m($pct) . '%';
            return self::lead('from the factor to the percent, ' . ($f > 1 ? 'growth' : 'decay'), "A quantity is y = $expr, where t is in years. What happens to it each year?", $say($dir, $pct),
                [$say($other, $pct), $say($dir, round($f * 100)), $say($other, round($f * 100)), $say($dir, $pct / 10), $say($dir, $f), $say($dir, $pct * 10), $say($other, $pct / 10)], ['expr' => $expr]);
        }
        if ($kind === 9) {
            // From the percent to the factor.
            $P = self::pick([800, 1200, 5000, 20000, 64000]);
            $r = self::pick([2, 4, 5, 8, 10, 12, 15, 20, 25, 30, 50]);
            $up = self::r(1, 2) === 1;
            $s = $up ? 1 : -1;
            $form = static fn(float $factor): string => self::expo($P, self::m($factor), 't');
            $wrong = [$form($r / 100), $form(1 - $s * $r / 100), $P . ($up ? ' + ' : ' − ') . intdiv($P * $r, 100) . 't', $form(1 + $s * $r / 1000), $form((float)$r)];
            if ($r < 10) {
                $wrong[] = $form(1 + $s * $r / 10);
            }
            return self::lead('from the percent to the factor, ' . ($up ? 'growth' : 'decay'), "A town of $P people " . ($up ? 'grows' : 'shrinks') . " by $r% each year. Which gives its population after t years?", $form(1 + $s * $r / 100), $wrong,
                ['start' => $P, 'percent' => $s * $r]);
        }
        if ($kind === 10) {
            // y = a·b^x through two points.
            [$bn, $bd] = self::pick([[2, 1], [3, 1], [4, 1], [5, 1], [2, 1], [3, 1], [1, 2], [1, 3]]);
            [$x1, $dx] = [self::r(0, 1), self::pick([1, 2, 2])];
            $x2 = $x1 + $dx;
            $a = $bd === 1 ? self::r(1, 6) : self::pick([1, 2, 3]) * $bd ** $x2;
            if ($bd === 1 && $a * $bn ** $x2 > 1500) {
                return null;
            }
            $y = static fn(int $x): int => intdiv($a * $bn ** $x, $bd ** $x);
            [$y1, $y2] = [$y($x1), $y($x2)];
            $eq = static fn(array $a, array $b): string => 'y = ' . ($a[1] === 1 ? self::expo($a[0], self::frac($b[0], $b[1]), 'x') : '(' . self::frac($a[0], $a[1]) . ')' . self::expo(1, self::frac($b[0], $b[1]), 'x'));
            $R = self::qn([$y2, $y1]);
            $wrong = [];
            foreach ([[[$a, 1], $R], [[$bn, $bd], [$a, 1]], [[$y1, 1], [$bn, $bd]], [[$a, 1], self::qn([$R[0], $R[1] * $dx])], [[$y1, 1], $R], [[$a, 1], self::qadd([$bn, $bd], [1, 1])], [[$a + 1, 1], [$bn, $bd]], [[$a * $bn, $bd], [$bn, $bd]], [[$a, 1], [$bd, $bn]]] as [$wa, $wb]) {
                $wa = self::qn($wa);
                $through = static fn(int $x, int $y): bool => abs($wa[0] / $wa[1] * ($wb[0] / $wb[1]) ** $x - $y) < 1e-9;
                if ($wb[0] > 0 && $wb !== [1, 1] && !($through($x1, $y1) && $through($x2, $y2))) {
                    $wrong[] = $eq($wa, $wb);
                }
            }
            return self::lead('the equation through two points', "The graph of an exponential function y = a·b^x passes through ($x1, $y1) and ($x2, $y2). Which function is it?", $eq([$a, 1], [$bn, $bd]), $wrong, ['points' => [[$x1, $y1], [$x2, $y2]]]);
        }
        return self::bank('ha2_exp_graphs');
    }

    // ---- what a logarithm is --------------------------------------------------------------

    private static function gen_log_meaning(): ?array {
        $kind = self::r(1, 13);
        if ($kind <= 2) {
            // Between b^y = V and log_b V = y.
            $b = self::r(2, 10);
            $y = self::pick([-3, -2, 0, 2, 2, 3, 3, 4, 5]);
            if ($b ** abs($y) > 1024 || $b === $y || [$b, $y] === [2, 4] || [$b, $y] === [4, 2] || ($kind === 2 && $y === 0)) {
                return null;
            }
            $W = $b ** abs($y);
            $V = $y >= 0 ? (string)$W : "1/$W";
            $power = self::ex((string)$b, self::m($y)) . " = $V";
            $log = self::lg($b, $V) . ' = ' . self::m($y);
            if ($kind === 1) {
                $st = static fn($base, string $arg, string $value): string => self::lg($base, $arg) . " = $value";
                if ($y >= 2) {
                    $wrong = [$st($y, $V, (string)$b), $st($b, (string)$y, $V), $st($W, (string)$b, (string)$y), $st($W, (string)$y, (string)$b), $st($y, (string)$b, $V)];
                } elseif ($y < 0) {
                    $wrong = [$st($b, (string)$W, self::m($y)), $st($b, $V, (string)-$y), $st($W, (string)$b, self::m($y)), $st($W, "1/$b", self::m($y)), $st($b, $V, '1/' . -$y), $st($b, (string)$W, '1/' . -$y)];
                } else {
                    $wrong = [$st($b, '0', '1'), $st(1, (string)$b, '0'), $st($b, (string)$b, '0'), $st($b, '1', '1'), $st($b, '1', (string)$b)];
                }
                return self::lead('from a power to a logarithm' . ($y < 0 ? ', a negative exponent' : ($y === 0 ? ', exponent 0' : '')), "Which says the same thing as $power?", $log, $wrong, ['statement' => $power]);
            }
            $wrong = $y >= 2
                ? [self::ex((string)$y, (string)$b) . " = $V", self::ex($V, (string)$y) . " = $b", self::ex((string)$b, $V) . " = $y", self::ex($V, (string)$b) . " = $y", self::ex((string)$y, $V) . " = $b"]
                : [self::ex(self::m($y), (string)$b) . " = $V", self::ex($V, (string)$b) . ' = ' . self::m($y), self::ex((string)$b, $V) . ' = ' . self::m($y), self::ex($V, self::m($y)) . " = $b", self::ex((string)$W, self::m($y)) . " = $b"];
            return self::lead('from a logarithm to a power' . ($y < 0 ? ', a negative value' : ''), "Which says the same thing as $log?", $power, $wrong, ['statement' => $log]);
        }
        if ($kind === 3) {
            $b = self::r(2, 10);
            $n = self::r(-3, 5);
            if ($b ** abs($n) > 1024) {
                return null;
            }
            $expr = self::lg($b, $n >= 0 ? (string)($b ** $n) : '1/' . $b ** -$n);
            return self::whole('evaluate, a whole number' . ($n < 0 ? ', of a fraction' : ($n === 0 ? ', of 1' : ($n === 1 ? ', of the base' : ''))), "Evaluate: $expr", $n, ['expr' => $expr]);
        }
        if ($kind <= 5) {
            // A base that is itself a power: log₉ 27.
            $g = self::pick([2, 2, 3, 5]);
            [$i, $j] = [self::r(2, [2 => 5, 3 => 3, 5 => 2][$g]), self::nz(-4, 7)];
            if ($j % $i === 0 || $g ** abs($j) > 250) {
                return null;
            }
            $expr = self::lg($g ** $i, $j > 0 ? (string)($g ** $j) : '1/' . $g ** -$j);
            return self::num('evaluate, a fraction' . ($j < 0 ? ', negative' : ''), "Evaluate: $expr", $j, $i, ['expr' => $expr]);
        }
        if ($kind === 6) {
            // A base that is a fraction.
            $g = self::pick([2, 3, 5]);
            [$i, $j] = [self::r(1, $g === 2 ? 3 : 2), self::r(1, $g === 2 ? 6 : 3)];
            $down = self::r(1, 3) === 1;
            $arg = $down ? '1/' . $g ** $j : (string)($g ** $j);
            return self::num('evaluate, a base that is a fraction', "What is the logarithm of $arg to the base 1/" . $g ** $i . '?', $down ? $j : -$j, $i, ['base' => [1, $g ** $i], 'of' => $down ? [1, $g ** $j] : [$g ** $j, 1]]);
        }
        if ($kind === 7) {
            // Common and natural logarithms, and roots of the base.
            $n = self::r(2, 5);
            $b = self::pick([2, 3, 5, 7]);
            [$expr, $top, $bottom] = self::pick([
                [self::lg(10, self::m(10 ** -$n)), -$n, 1], [self::lg(10, (string)(10 ** ($n + 1))), $n + 1, 1], [self::lg(10, '0.1'), -1, 1], [self::lg(10, '1'), 0, 1], [self::lg('e', '1'), 0, 1], [self::lg('e', 'e'), 1, 1],
                [self::lg('e', self::pw('e', $n)), $n, 1], [self::lg('e', '1/' . self::pw('e', $n)), -$n, 1], [self::lg('e', '√e'), 1, 2], [self::lg('e', '∛e'), 1, 3], [self::lg('e', '1/√e'), -1, 2], [self::lg(10, '√10'), 1, 2],
                [self::lg(10, '∛10'), 1, 3], [self::lg(10, '10√10'), 3, 2], [self::lg(10, '√1000'), 3, 2], [self::lg($b, "√$b"), 1, 2], [self::lg($b, "∛$b"), 1, 3], [self::lg($b, "{$b}√$b"), 3, 2], [self::lg($b, "1/√$b"), -1, 2],
                [self::lg('e', 'e√e'), 3, 2], [self::lg(10, '1/√10'), -1, 2],
            ]);
            return self::num(str_starts_with($expr, 'ln') ? 'evaluate, a natural logarithm' : (str_starts_with($expr, 'log ') || str_starts_with($expr, 'log(') ? 'evaluate, a common logarithm' : 'evaluate, a root of the base'),
                "Evaluate: $expr", $top, $bottom, ['expr' => $expr]);
        }
        if ($kind <= 9) {
            // log_b x = c: x is b to the c.
            $type = self::r(1, 4);
            if ($type <= 2) {
                [$s, $den, $num] = [self::r(2, 10), 1, self::pick([-2, -1, 0, 2, 3, 4])];
            } elseif ($type === 3) {
                [$s, $den, $num] = [self::r(2, 7), 2, self::pick([1, 3, -1])];
            } else {
                [$s, $den, $num] = [self::r(2, 4), 3, self::pick([1, 2, -1, -2, 4])];
            }
            if ($s ** abs($num) > 1000) {
                return null;
            }
            $b = $s ** $den;
            [$left, $right] = [self::lg($b, 'x'), self::frac($num, $den)];
            return self::num('solve for the number' . ($den > 1 ? ', a fraction as the logarithm' : ($num < 0 ? ', a negative logarithm' : '')), "Solve for x: $left = $right", $num >= 0 ? $s ** $num : 1, $num >= 0 ? 1 : $s ** -$num, ['equation' => [$left, $right]]);
        }
        if ($kind <= 11) {
            // log_x A = n: find the base.
            $c = self::r(2, 9);
            $type = self::r(1, 4);
            if ($type === 1) {
                $n = self::pick([2, 3, 4, -1, -2, -3]);
                if ($c ** abs($n) > 1000) {
                    return null;
                }
                [$arg, $value, $x] = [$n > 0 ? (string)($c ** $n) : '1/' . $c ** -$n, self::m($n), [$c, 1]];
                $how = $n > 0 ? '' : ', a negative logarithm';
            } elseif ($type === 2) {
                // The base is a fraction: log_x 9 = −2.
                $n = self::r(1, 3);
                if ($c ** $n > 1000) {
                    return null;
                }
                [$arg, $value, $x, $how] = [(string)($c ** $n), self::m(-$n), [1, $c], ', the base is a fraction'];
            } else {
                [$num, $how] = [self::pick([1, 3, -1]), ', a fraction as the logarithm'];
                if ($c > 6) {
                    return null;
                }
                [$arg, $value, $x] = [$num > 0 ? (string)($c ** $num) : "1/$c", self::frac($num, 2), [$c * $c, 1]];
            }
            $left = self::lg('x', $arg);
            return self::num('solve for the base' . $how, "Solve for the base x: $left = $value", $x[0], $x[1], ['equation' => [$left, $value]]);
        }
        if ($kind === 12) {
            // What has no value: the log of 0 or of a negative number, a base of 1.
            [$b, $n] = [self::r(2, 9), self::r(2, 9)];
            $none = self::shuffled([self::lg($b, '0'), self::lg($b, self::m(-$b * $b)), self::lg(1, (string)$n), self::lg(10, '0'), self::lg('e', '0'), self::lg('e', '−1'), self::lg(10, '−100'), self::lg($n, '−1')]);
            $some = self::shuffled([self::lg($b, '1'), self::lg($b, '1/' . $b * $b), self::lg(10, '0.1'), self::lg('e', '1'), self::lg(2, '0.5'), self::lg(4, '2'), self::lg('e', '1/e'), self::lg(9, '1/3'), self::lg(10, '0.001')]);
            $defined = self::r(1, 2) === 1;
            $options = $defined ? [$some[0], ...array_slice($none, 0, 4)] : [$none[0], ...array_slice($some, 0, 4)];
            if (count(array_unique($options)) < 5) {
                return null;
            }
            return self::fixed($defined ? 'which one is defined' : 'which one is not defined', $defined ? 'Only one of these is defined (is a real number). Which?' : 'Which of these is NOT defined?', $options, 0, ['defined' => $defined], true);
        }
        return self::bank('ha2_log_meaning');
    }

    // ---- the laws of logarithms -----------------------------------------------------------

    /** A product of powers of letters: [['x', 2, 1], ['z', 1, 2]] is "x²·√z" (whole powers first, then a square root). */
    private static function prod(array $factors): string {
        [$whole, $roots] = ['', ''];
        foreach ($factors as [$v, $n, $d]) {
            if ($d === 1) {
                $whole .= self::pw($v, $n);
            } else {
                $roots .= '√' . $v;
            }
        }
        return $whole . ($whole !== '' && $roots !== '' ? '·' : '') . $roots;       // "z³·√x": without the dot it reads as a cube root
    }

    private static function quot(array $top, array $bottom): string {
        $t = $top === [] ? '1' : self::prod($top);
        return $bottom === [] ? $t : $t . '/' . (count($bottom) === 1 ? self::prod($bottom) : '(' . self::prod($bottom) . ')');
    }

    /** $n/$d times a logarithm: "2 log x", "(1/2) ln z", "log₃ y". */
    private static function lt(int $n, int $d, $base, string $arg): string {
        return ($d === 1 ? ($n === 1 ? '' : "$n ") : "($n/$d) ") . self::lg($base, $arg);
    }

    /** A sum of logarithms: terms [sign, letter, n, d]. "2 log x − 3 log y + (1/2) log z". */
    private static function logSum(array $terms, $base, bool $coefficients = true): string {
        $text = '';
        foreach ($terms as $i => [$sign, $v, $n, $d]) {
            $term = $coefficients ? self::lt($n, $d, $base, $v) : self::lg($base, $v);
            $text .= $i === 0 ? ($sign < 0 ? '−' : '') . $term : ($sign < 0 ? ' − ' : ' + ') . $term;
        }
        return $text;
    }

    /** ca·a + cb·b + c0, over den, in lowest terms: "2a + b", "1 − a", "(a + b)/2", "2b/3". Null for 0. */
    private static function lin(int $ca, int $cb, int $c0, int $den = 1): ?string {
        $g = self::gcd(self::gcd(self::gcd($ca, $cb), $c0), $den) ?: 1;
        [$ca, $cb, $c0, $den] = [intdiv($ca, $g), intdiv($cb, $g), intdiv($c0, $g), intdiv($den, $g)];
        $terms = array_values(array_filter([[$ca, 'a'], [$cb, 'b'], [$c0, '']], static fn(array $t): bool => $t[0] !== 0));
        if ($terms === []) {
            return null;
        }
        usort($terms, static fn(array $x, array $y): int => ($y[0] > 0) <=> ($x[0] > 0));
        $text = '';
        foreach ($terms as $i => [$c, $s]) {
            $body = $s === '' ? (string)abs($c) : (abs($c) === 1 ? '' : abs($c)) . $s;
            $text .= $i === 0 ? ($c < 0 ? '−' : '') . $body : ($c < 0 ? ' − ' : ' + ') . $body;
        }
        return $den === 1 ? $text : (count($terms) === 1 ? "$text/$den" : "($text)/$den");
    }

    private static function gen_log_laws(): ?array {
        $kind = self::r(1, 14);
        if ($kind <= 3) {
            // Expanding and condensing.
            $base = self::pick([10, 10, 'e', 2, 3, 5]);
            $p = self::pick([[1, 1], [2, 1], [3, 1], [1, 2]]);
            $q = self::pick([[1, 1], [2, 1], [3, 1]]);
            $r = self::pick([[1, 1], [2, 1], [3, 1], [1, 2]]);
            if (($p[1] === 2 && $r[1] === 2) || [$p, $q, $r] === [[1, 1], [1, 1], [1, 1]]) {
                return null;
            }
            [$fx, $fy, $fz] = [['x', ...$p], ['y', ...$q], ['z', ...$r]];
            $ySign = self::pick([1, -1]);
            $zSign = $kind === 3 ? self::pick([1, -1]) : -1;
            if ($ySign > 0 && $zSign > 0) {
                $ySign = -1;
            }
            $arg = static function (int $ys, int $zs, bool $powers = true) use ($fx, $fy, $fz): string {
                [$top, $bottom] = [[$powers ? $fx : ['x', 1, 1]], []];
                foreach ([[$ys, $fy], [$zs, $fz]] as [$s, $f]) {
                    $f = $powers ? $f : [$f[0], 1, 1];
                    if ($s > 0) {
                        $top[] = $f;
                    } else {
                        $bottom[] = $f;
                    }
                }
                return self::quot($top, $bottom);
            };
            $sum = static fn(int $ys, int $zs, bool $coefficients = true): string => self::logSum([[1, ...$fx], [$ys, ...$fy], [$zs, ...$fz]], $base, $coefficients);
            $L = static fn(string $inside): string => self::lg($base, $inside);
            if ($kind <= 2) {
                $tx = '(' . self::lt($p[0], $p[1], $base, 'x') . ')';
                $ty = '(' . self::lt($q[0], $q[1], $base, 'y') . ')';
                $tz = '(' . self::lt($r[0], $r[1], $base, 'z') . ')';
                $product = $ySign > 0 ? "$tx$ty/$tz" : "$tx/($ty$tz)";
                return self::lead('expand' . ($ySign < 0 ? ', two factors in the denominator' : ''), 'Expand: ' . $L($arg($ySign, $zSign)), $sum($ySign, $zSign),
                    [$sum($ySign, -$zSign), $sum(-$ySign, $zSign), $sum(-$ySign, -$zSign), $sum($ySign, $zSign, false), $product, $sum($ySign, -$zSign, false)], ['expr' => $L($arg($ySign, $zSign))]);
            }
            $signed = static fn(int $s, string $term): string => ($s < 0 ? ' − ' : ' + ') . $term;
            $c = static fn(array $e, string $v): string => $e[1] === 1 ? ($e[0] === 1 ? '' : $e[0]) . $v : "$v/2";
            $linear = $c($p, 'x') . $signed($ySign, $c($q, 'y')) . $signed($zSign, $c($r, 'z'));
            $powers = self::prod([$fx]) . $signed($ySign, self::prod([$fy])) . $signed($zSign, self::prod([$fz]));
            return self::lead('condense', 'Write as a single logarithm: ' . $sum($ySign, $zSign), $L($arg($ySign, $zSign)),
                [$L($arg(-$ySign, $zSign)), $L($arg($ySign, -$zSign)), $L($arg(-$ySign, -$zSign)), $L($linear), $L($powers), $L($arg($ySign, $zSign, false))], ['expr' => $sum($ySign, $zSign)]);
        }
        if ($kind === 4) {
            // log₆ 4 + log₆ 9.
            [$p, $q] = self::pick([[2, 3], [3, 2], [2, 5], [5, 2], [2, 5], [3, 5], [5, 3], [2, 7], [7, 2]]);
            $n = self::r(1, 3);
            $a = self::r(0, $n - 1);
            [$u, $v] = [$p ** $n * $q ** $a, $q ** ($n - $a)];
            if ($u > 1000 || $v > 1000) {
                return null;
            }
            $b = $p * $q;
            $expr = implode(' + ', self::shuffled([self::lg($b, (string)$u), self::lg($b, (string)$v)]));
            return self::whole('evaluate a sum', "Evaluate: $expr", $n, ['expr' => $expr]);
        }
        if ($kind === 5) {
            // log₂ 48 − log₂ 3.
            [$b, $n, $k] = [self::pick([2, 3, 5, 10]), self::r(1, 4), self::pick([3, 5, 7, 9, 11, 13])];
            if (self::gcd($b, $k) !== 1 || $b ** $n * $k > 2000) {
                return null;
            }
            $flip = self::r(1, 3) === 1;
            [$big, $small] = [self::lg($b, (string)($b ** $n * $k)), self::lg($b, (string)$k)];
            $expr = $flip ? "$small − $big" : "$big − $small";
            return self::whole('evaluate a difference' . ($flip ? ', negative' : ''), "Evaluate: $expr", $flip ? -$n : $n, ['expr' => $expr]);
        }
        if ($kind === 6) {
            // log₃ √27.
            $b = self::pick([2, 3, 5, 10]);
            $root = self::pick([2, 2, 3]);
            $n = self::pick($root === 2 ? [1, 3, 5] : [1, 2, 4, 5]);
            if ($b ** $n > 100000) {
                return null;
            }
            $expr = self::lg($b, ($root === 2 ? '√' : '∛') . $b ** $n);
            return self::num('evaluate, a root', "Evaluate: $expr", $n, $root, ['expr' => $expr]);
        }
        if ($kind === 7) {
            // A number in front is a power inside.
            [$p, $q] = self::pick([[2, 3], [3, 2], [2, 5], [5, 2], [3, 5], [2, 7]]);
            $b = $p * $q;
            $form = self::r(1, 3);
            if ($form === 1) {
                $k = self::r(2, 4);
                [$expr, $value] = ["$k " . self::lg($b, (string)$p) . " + $k " . self::lg($b, (string)$q), $k];
            } elseif ($form === 2) {
                $n = self::r(2, 3);
                [$expr, $value] = ["$n " . self::lg($b, (string)$p) . ' + ' . self::lg($b, (string)($q ** $n)), $n];
            } else {
                $b = self::pick([2, 3, 5, 10]);
                [$k, $j] = [self::pick([2, 3, 5, 7]), self::r(1, 2)];
                if (self::gcd($b, $k) !== 1) {
                    return null;
                }
                [$expr, $value] = ['2 ' . self::lg($b, (string)($b ** $j * $k)) . ' − ' . self::lg($b, (string)($k * $k)), 2 * $j];
            }
            return self::whole('evaluate, a number in front', "Evaluate: $expr", $value, ['expr' => $expr]);
        }
        if ($kind <= 11) {
            // log 2 = a and log 3 = b.
            $type = $kind === 8 ? 1 : ($kind === 11 ? 3 : 2);
            $ask = static fn(string $target): string => "Let a = log 2 and b = log 3. Then $target is equal to:";
            if ($type === 1) {
                [$i, $j] = [self::r(-2, 3), self::r(-2, 3)];
                if (abs($i) + abs($j) < 2) {
                    return null;
                }
                [$tn, $td] = self::qn([2 ** max($i, 0) * 3 ** max($j, 0), 2 ** max(-$i, 0) * 3 ** max(-$j, 0)]);
                $target = self::lg(10, in_array($td, [2, 4], true) && self::r(1, 2) === 1 ? self::m($tn / $td) : self::frac($tn, $td));
                $product = $i >= 0 && $j >= 0 ? self::pw('a', $i) . self::pw('b', $j) : ($i > 0 && $j < 0 ? self::pw('a', $i) . '/' . self::pw('b', -$j) : ($i < 0 && $j > 0 ? self::pw('b', $j) . '/' . self::pw('a', -$i) : null));
                $wrong = [$product, self::lin($j, $i, 0), self::lin($i, -$j, 0), self::lin(-$i, $j, 0), $i * $j !== 0 ? ($i * $j === 1 ? '' : self::m($i * $j)) . 'ab' : null, self::lin($i + 1, $j, 0), self::lin($i, $j + 1, 0), self::lin($i, $j, 1)];
                return self::lead('letters for log 2 and log 3', $ask($target), (string)self::lin($i, $j, 0), array_values(array_filter($wrong, static fn(?string $w): bool => $w !== null && $w !== '')), ['expr' => $target]);
            }
            if ($type === 2) {
                // A 5 in it: log 5 = 1 − a.
                [$i, $j, $m] = [self::r(-1, 3), self::r(0, 2), self::pick([1, 1, 2])];
                [$tn, $td] = self::qn([2 ** max($i, 0) * 3 ** $j * 5 ** $m, 2 ** max(-$i, 0)]);
                [$ca, $cb] = [$i - $m, $j];
                if ($tn > 1000 * $td || ($ca === 0 && $cb === 0)) {
                    return null;
                }
                $target = self::lg(10, $td === 1 ? (string)$tn : self::m($tn / $td));
                $wrong = [self::lin($i + $m, $j, $m), self::lin($ca, $cb, 0), self::lin($ca, $cb, -$m), self::lin($i, $j, $m), self::lin($m - $i, $j, $m), self::lin($i + $m, $j, 0), self::lin($cb, $ca, $m), self::lin($ca, $cb, 5 * $m)];
                return self::lead('letters for log 2 and log 3, with a 5', $ask($target), (string)self::lin($ca, $cb, $m), array_values(array_filter($wrong, static fn(?string $w): bool => $w !== null)), ['expr' => $target]);
            }
            [$i, $j, $root] = [self::r(0, 3), self::r(0, 3), self::pick([2, 2, 3])];
            if ($i + $j === 0 || ($i % $root === 0 && $j % $root === 0)) {
                return null;
            }
            $target = self::lg(10, ($root === 2 ? '√' : '∛') . 2 ** $i * 3 ** $j);
            $inside = (string)self::lin($i, $j, 0);
            $wrong = [self::lin($i, $j, 0), '√' . (preg_match('/^[ab]$/', $inside) === 1 ? $inside : "($inside)"), self::lin($i * $root, $j * $root, 0), self::lin($j, $i, 0, $root), self::lin($i, $j, 0, $root === 2 ? 3 : 2), $j !== 0 ? self::lin($i, -$j, 0, $root) : null, self::lin($i, $j, 1, $root)];
            return self::lead('letters for log 2 and log 3, a root', $ask($target), (string)self::lin($i, $j, 0, $root), array_values(array_filter($wrong, static fn(?string $w): bool => $w !== null)), ['expr' => $target]);
        }
        // The false laws.
        $true = self::shuffled(['log(xy) = log x + log y', 'log(x/y) = log x − log y', 'log(x³) = 3 log x', 'log √x = (1/2) log x', 'log(1/x) = −log x', 'log(x²y) = 2 log x + log y', 'log(x/y) = −log(y/x)']);
        $false = self::shuffled(['log(x + y) = log x + log y', 'log(x − y) = log x − log y', '(log x)² = 2 log x', 'log x/log y = log(x/y)', 'log(xy) = (log x)(log y)', 'log(x + y) = (log x)(log y)', 'log x/log y = log x − log y',
                                 'log(x²) = (log x)²', 'log(2x) = 2 log x']);
        $askTrue = self::r(1, 2) === 1;
        return self::fixed($askTrue ? 'which law is true' : 'which law is false', $askTrue ? 'Which of these is true for all x > y > 1?' : 'Which of these is NOT true in general (for x > y > 1)?',
            $askTrue ? [$true[0], ...array_slice($false, 0, 4)] : [$false[0], ...array_slice($true, 0, 4)], 0, ['true' => $askTrue], true);
    }

    // ---- logarithmic equations ------------------------------------------------------------

    /** A power b^n and two factors of it, u ≠ v, with uv = b^n: [b, n, u, v]. */
    private static function factoredPower(): array {
        [$b, $n] = self::pick([[2, 2], [2, 3], [2, 4], [2, 5], [3, 2], [3, 3], [6, 1], [6, 2], [10, 1], [10, 2], [4, 2], [12, 1], [5, 2], [2, 6], [3, 1], [5, 1]]);
        $N = $b ** $n;
        $factors = array_values(array_filter(range(1, $N), static fn(int $u): bool => $N % $u === 0 && $u * $u !== $N));
        $u = self::pick($factors);
        return [$b, $n, $u, intdiv($N, $u)];
    }

    private static function gen_log_equations(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 2) {
            // log x + log(x − d) = n: one root is negative.
            [$b, $n, $u, $v] = self::factoredPower();
            $d = $u - $v;
            $left = self::lg($b, 'x') . ' + ' . self::lg($b, self::poly([1, -$d]));
            return self::sets('a sum of logs, one root extraneous', "Solve: $left = $n", [$u], [[$u, -$v], [-$v], [], [$v], [$u, $v], [-$u], [$b ** $n], [-$u, $v]], ['equation' => [$left, (string)$n]]);
        }
        if ($kind === 3) {
            // log(x + c) − log x = n.
            [$b, $n] = self::pick([[2, 1], [2, 2], [2, 3], [3, 1], [3, 2], [10, 1], [4, 1], [5, 1]]);
            $c = self::r(1, 12);
            $B = $b ** $n;
            if (self::r(1, 3) === 1) {
                $left = self::lg($b, 'x') . ' − ' . self::lg($b, self::poly([1, -$c]));
                return self::num('a difference of logs', "Solve for x: $left = $n", $B * $c, $B - 1, ['equation' => [$left, (string)$n]]);
            }
            $left = self::lg($b, self::poly([1, $c])) . ' − ' . self::lg($b, 'x');
            return self::num('a difference of logs', "Solve for x: $left = $n", $c, $B - 1, ['equation' => [$left, (string)$n]]);
        }
        if ($kind === 4) {
            // log(x² − sx) = n: a negative root that is NOT extraneous.
            [$b, $n, $u, $v] = self::factoredPower();
            $left = self::lg($b, self::poly([1, -($u - $v), 0]));
            return self::sets('the log of a quadratic, both roots work', "Solve: $left = $n", [$u, -$v], [[$u], [-$v], [], [$v, -$u], [$u, $v], [0, $u - $v], [$b ** $n], [$v]], ['equation' => [$left, (string)$n]]);
        }
        if ($kind === 5) {
            // log(a₁x + c₁) = log(a₂x + c₂).
            $b = self::pick([10, 10, 'e', 2, 3]);
            [$a1, $a2, $c1, $c2] = [self::r(1, 3), self::r(1, 3), self::r(-9, 9), self::r(-9, 9)];
            if ($a1 === $a2 || ($c2 - $c1) % ($a1 - $a2) !== 0) {
                return null;
            }
            $x = intdiv($c2 - $c1, $a1 - $a2);
            $works = $a1 * $x + $c1 > 0;
            if ($x === 0 || abs($x) > 12 || (!$works && self::r(1, 3) === 1)) {
                return null;
            }
            [$left, $right] = [self::lg($b, self::poly([$a1, $c1])), self::lg($b, self::poly([$a2, $c2]))];
            return self::sets('a log equal to a log, ' . ($works ? 'the root works' : 'the root is extraneous'), "Solve: $left = $right", $works ? [$x] : [], [[$x], [], [-$x], [$x + 1], [$x - 1], [0], [$x, -$x], [2 * $x]], ['equation' => [$left, $right]]);
        }
        if ($kind <= 7) {
            [$u, $v] = [self::r(1, 9), self::r(1, 9)];
            $b = self::pick([10, 10, 'e', 2, 3, 5]);
            [$k, $m] = [$u - $v, $u * $v];
            if ($kind === 6) {
                // log(x² − m) = log(kx).
                if ($k <= 0) {
                    return null;
                }
                [$left, $right] = [self::lg($b, self::poly([1, 0, -$m])), self::lg($b, $k === 1 ? 'x' : $k . 'x')];
                return self::sets('a log equal to a log, a quadratic', "Solve: $left = $right", [$u], [[$u, -$v], [-$v], [], [$v], [$u, $v], [-$u], [-$u, $v]], ['equation' => [$left, $right]]);
            }
            // 2 log x = log(kx + m).
            [$left, $right] = ['2 ' . self::lg($b, 'x'), self::lg($b, self::linear($k, $m))];
            return self::sets('twice a log', "Solve: $left = $right", [$u], [[$u, -$v], [-$v], [], [$v], [$u, $v], [-$u], [-$u, $v], [$m]], ['equation' => [$left, $right]]);
        }
        if ($kind === 8) {
            // A log of a log.
            [$a, $b, $n] = self::pick([[2, 2, 1], [2, 2, 2], [2, 3, 0], [2, 3, 1], [2, 3, 2], [3, 2, 0], [3, 2, 1], [3, 2, 2], [3, 3, 1], [2, 5, 1], [3, 5, 1], [2, 5, 2], [2, 10, 1], [3, 10, 1], [2, 10, 0], [3, 5, 0], [2, 10, 2]]);
            $left = self::lg($a, self::lg($b, 'x'));
            return self::whole('a log of a log', "Solve for x: $left = $n", $b ** ($a ** $n), ['equation' => [$left, (string)$n]]);
        }
        if ($kind === 9) {
            // Natural logs: the answer is a power of e.
            $n = self::r(2, 5);
            $E = static fn(int $k): string => $k === 1 ? 'e' : self::pw('e', $k);
            $e = M_E;
            $form = self::r(1, 3);
            if ($form === 1) {
                [$left, $right, $cands] = ['ln x', [$E($n), $e ** $n], [["{$n}e", $n * $e], ["ln $n", log($n)], [self::ex((string)$n, 'e'), $n ** $e], [(string)(10 ** $n), 10 ** $n], ["e/$n", $e / $n], ['1/' . $E($n), $e ** -$n]]];
            } elseif ($form === 2) {
                [$c, $s] = [self::r(1, 6), self::pick([1, -1])];
                $left = self::lg('e', self::poly([1, $s * $c]));
                $right = [$E($n) . ($s > 0 ? ' − ' : ' + ') . $c, $e ** $n - $s * $c];
                $cands = [[$E($n) . ($s > 0 ? ' + ' : ' − ') . $c, $e ** $n + $s * $c], ["{$n}e" . ($s > 0 ? ' − ' : ' + ') . $c, $n * $e - $s * $c], ["ln $n" . ($s > 0 ? ' − ' : ' + ') . $c, log($n) - $s * $c], [$E($n), $e ** $n],
                          [self::m($n - $s * $c), $n - $s * $c]];
                foreach ([$n - $c, $n + $c] as $power) {
                    if ($power >= 1) {
                        $cands[] = [$E($power), $e ** $power];
                    }
                }
            } else {
                $k = self::r(2, 4);
                $left = self::lg('e', $k . 'x');
                $right = [$E($n) . "/$k", $e ** $n / $k];
                $cands = [[$k . $E($n), $k * $e ** $n], [self::ex('e', self::frac($n, $k)), $e ** ($n / $k)], [$E($n) . " − $k", $e ** $n - $k], ["(e/$k)" . self::pw('', $n), ($e / $k) ** $n], ["(ln $n)/$k", log($n) / $k], [$E($n), $e ** $n]];
            }
            return self::chosen('a natural log, an exact answer', "Solve for x: $left = $n", $right[0], self::key($right[1]), array_map(static fn(array $c): array => [$c[0], self::key($c[1])], $cands), ['equation' => [$left, (string)$n], 'values' => true]);
        }
        if ($kind === 10) {
            // log(x²) = n: both signs, because x² is positive for both.
            [$b, $n, $root] = self::pick([[3, 2, 3], [3, 4, 9], [2, 2, 2], [2, 4, 4], [2, 6, 8], [5, 2, 5], [10, 2, 10], [10, 4, 100], [4, 1, 2], [9, 1, 3], [4, 3, 8], [6, 2, 6], [7, 2, 7]]);
            $left = self::lg($b, 'x²');
            return self::sets('the log of a square, both signs', "Solve: $left = $n", [$root, -$root], [[$root], [$b ** $n], [$b ** $n, -$b ** $n], [], [$n], [-$root], [$root * $root]], ['equation' => [$left, (string)$n]]);
        }
        // log_b (ax + c) = n.
        [$b, $n] = self::pick([[2, 0], [2, 1], [2, 2], [2, 3], [2, 4], [2, 5], [3, 0], [3, 1], [3, 2], [3, 3], [5, 1], [5, 2], [10, 1], [10, 2], [10, 0], [4, 2]]);
        [$a, $c] = [self::r(1, 5), self::nz(-9, 9)];
        [$xn, $xd] = self::qn([$b ** $n - $c, $a]);
        if ($xd > 5) {
            return null;
        }
        $left = self::lg($b, self::poly([$a, $c]));
        return self::num('one log, rewrite as a power' . ($n === 0 ? ', equal to 0' : ''), "Solve for x: $left = $n", $xn, $xd, ['equation' => [$left, (string)$n]]);
    }

    // ---- logarithmic functions and their graphs -------------------------------------------

    private static function gen_log_graphs(): ?array {
        $kind = self::r(1, 16);
        $b = self::pick([10, 10, 'e', 2, 3, 5]);
        if ($kind === 1) {
            // The domain of log(ax + c).
            [$a, $c] = [self::pick([1, 2, 3, -1, -2, 1, -1]), self::nz(-9, 9)];
            $inside = self::linear($a, $c);
            $expr = self::lg($b, $inside);
            $v = self::frac(-$c, $a);
            $w = self::frac($c, $a);
            $right = $a > 0 ? "x > $v" : "x < $v";
            return self::lead('the domain, a line inside' . ($a < 0 ? ', x with a minus sign' : ''), "What is the domain of y = $expr?", $right,
                ["x > $v", "x < $v", $a > 0 ? "x ≥ $v" : "x ≤ $v", $a > 0 ? "x ≤ $v" : "x ≥ $v", 'x > 0', 'all real numbers', "x ≠ $v", "x > $w", "x < $w"], ['expr' => $expr, 'special' => [-$c / $a, 0, $c / $a]], 3);
        }
        if ($kind === 2) {
            // A quadratic inside.
            $form = self::r(1, 3);
            [$lo, $hi] = [self::r(-7, 5), self::r(-5, 7)];
            if ($form <= 2) {
                $hi = self::r(1, 7);
                $lo = -$hi;
            }
            if ($lo >= $hi) {
                return null;
            }
            $inside = $form === 2 ? $hi * $hi . ' − x²' : self::pick([self::poly(self::fromRoots([$lo, $hi])), self::factored([$lo, $hi])]);
            $expr = self::lg($b, $inside);
            [$tl, $th] = [self::m($lo), self::m($hi)];
            return self::lead('the domain, a quadratic inside, ' . ($form === 2 ? 'between' : 'outside'), "What is the domain of y = $expr?", $form === 2 ? self::between($tl, $th) : self::outside($tl, $th),
                [self::between($tl, $th), self::outside($tl, $th), self::between($tl, $th, false), self::outside($tl, $th, false), "x > $th", "x ≠ $tl and x ≠ $th", 'all real numbers', "x > $tl"], ['expr' => $expr, 'special' => [$lo, $hi]]);
        }
        if ($kind === 3) {
            // A quotient inside.
            [$p, $q] = [self::r(-7, 7), self::r(-7, 7)];
            if ($p === $q) {
                return null;
            }
            $between = self::r(1, 3) === 1;
            $inside = self::over(self::poly([1, -$p]), $between ? ($q === 0 ? '−x' : ($q > 0 ? "$q − x" : '−x − ' . -$q)) : self::poly([1, -$q]));
            if ($between && $q <= 0) {
                return null;
            }
            $expr = self::lg($b, $inside);
            [$tl, $th, $tp, $tq] = [self::m(min($p, $q)), self::m(max($p, $q)), self::m($p), self::m($q)];
            return self::lead('the domain, a quotient inside, ' . ($between ? 'between' : 'outside'), "What is the domain of y = $expr?", $between ? self::between($tl, $th) : self::outside($tl, $th),
                [self::between($tl, $th), self::outside($tl, $th), self::between($tl, $th, false), self::outside($tl, $th, false), "x > $tp", "x ≠ $tq", "x > $tp and x ≠ $tq", "x > $th", 'all real numbers'], ['expr' => $expr, 'special' => [$p, $q]]);
        }
        if ($kind <= 5) {
            // A log under a root, under a fraction bar, inside a log.
            $h = self::r(-6, 6);
            $base = self::pick([10, 2, 3, 5]);
            $log = self::lg($base, self::poly([1, -$h]));
            $form = self::r(1, 4);
            [$t0, $t1, $tb] = [self::m($h), self::m($h + 1), self::m($h + $base)];
            [$expr, $right, $how, $trap1, $trap2] = [
                1 => ["√($log)", "x ≥ $t1", 'a log under a square root', "x > $t0", "x > $t1"],
                2 => ["1/$log", "x > $t0 and x ≠ $t1", 'a log in a denominator', "x > $t0", "x ≠ $t1"],
                3 => [self::lg($base, $log), "x > $t1", 'a log of a log', "x > $t0", "x ≥ $t1"],
                4 => ["√(1 − $log)", "$t0 < x ≤ $tb", 'one minus a log under a square root', "x ≤ $tb", "$t0 < x < $tb"],
            ][$form];
            return self::lead('the domain, ' . $how, "What is the domain of y = $expr?", $right,
                [$trap1, $trap2, "x > $t0", "x ≥ $t0", "x > $t1", "x ≥ $t1", "x ≠ $t1", "x > $t0 and x ≠ $t1", 'all real numbers', "$t0 < x ≤ $tb", "x ≤ $tb", "$t0 < x < $tb", "x ≥ $tb"], ['expr' => $expr, 'special' => [$h, $h + 1, $h + $base, 0]]);
        }
        if ($kind <= 7) {
            // y = log_b (x − h) + k: the asymptote, the x-intercept.
            $base = self::pick([10, 2, 3, 5]);
            [$h, $k] = [self::nz(-6, 6), self::r(-2, 2)];
            if ($kind === 6) {
                $k = self::r(-5, 5);
                $flip = self::r(1, 4) === 1;
                $expr = self::lg($base, $flip ? ($h > 0 ? "$h − x" : '−x − ' . -$h) : self::poly([1, -$h])) . ($k === 0 ? '' : ($k < 0 ? ' − ' : ' + ') . abs($k));
                [$th, $tk] = [self::m($h), self::m($k)];
                return self::lead('the vertical asymptote', "What is the vertical asymptote of the graph of y = $expr?", "x = $th",
                    ['x = ' . self::m(-$h), "y = $tk", "y = $th", "x = $tk", 'x = 0', 'y = 0', 'x = ' . self::m($h + 1)], ['expr' => $expr]);
            }
            $expr = self::lg($base, self::poly([1, -$h])) . ($k === 0 ? '' : ($k < 0 ? ' − ' : ' + ') . abs($k));
            [$xn, $xd] = $k > 0 ? [$h * $base ** $k + 1, $base ** $k] : [$h + $base ** -$k, 1];
            return self::num('the x-intercept', "Where does the graph of y = $expr cross the x-axis? (Give the value of x.)", $xn, $xd, ['expr' => $expr, 'zero' => true]);
        }
        if ($kind === 8) {
            // A point on y = b^x, turned round, is on y = log_b x.
            $base = self::pick([2, 3, 4, 5, 10]);
            $n = self::pick([-2, -1, 2, 3, 4]);
            if ($base ** abs($n) > 1000) {
                return null;
            }
            $big = $n > 0 ? [$base ** $n, 1] : [1, $base ** -$n];
            $pt = static fn(array $x, array $y): string => '(' . self::frac($x[0], $x[1]) . ', ' . self::frac($y[0], $y[1]) . ')';
            [$N, $neg, $small] = [[$n, 1], [-$n, 1], [$big[1], $big[0]]];
            $toLog = self::r(1, 2) === 1;
            [$exp, $log] = ["y = $base^x", 'y = ' . self::lg($base, 'x')];
            if ($toLog) {
                return self::lead('a point on the inverse, from the power to the log', 'The point ' . $pt($N, $big) . " is on the graph of $exp. Which point must be on the graph of $log?", $pt($big, $N),
                    [$pt($N, $big), $pt($big, $neg), $pt($small, $N), $pt($neg, $big), $pt($N, $small), $pt([-$big[0], $big[1]], $neg)], ['on' => self::lg($base, 'x')]);
            }
            return self::lead('a point on the inverse, from the log to the power', 'The point ' . $pt($big, $N) . " is on the graph of $log. Which point must be on the graph of $exp?", $pt($N, $big),
                [$pt($big, $N), $pt($neg, $big), $pt($N, $small), $pt($big, $neg), $pt($small, $N), $pt($N, [-$big[0], $big[1]])], ['on' => "$base^x"]);
        }
        if ($kind <= 10) {
            // The formula of the inverse function.
            $base = self::pick([2, 3, 5, 10]);
            [$h, $k] = [self::nz(-5, 5), self::nz(-5, 5)];
            $E = static fn(int $h, int $k): string => self::expo(1, (string)$base, self::poly([1, -$h]), $k);
            $Lg = static fn(int $h, int $k): string => self::lg($base, self::poly([1, -$h])) . ($k === 0 ? '' : ($k < 0 ? ' − ' : ' + ') . abs($k));
            if ($kind === 9) {
                $f = $E($h, $k);
                return self::lead('the inverse of an exponential function', "f(x) = $f. Which is f⁻¹(x)?", $Lg($k, $h),
                    [$Lg($h, $k), $Lg(-$k, -$h), $Lg($k, -$h), $Lg(-$k, $h), "1/($f)", $E($k, $h), $Lg(-$h, -$k)], ['inverse of' => $f, 'at' => [-1.3, 0.4, 2.2]]);
            }
            $withK = self::r(1, 2) === 1;
            $f = $Lg($h, $withK ? $k : 0);
            $kk = $withK ? $k : 0;
            $wrong = [$E($kk, -$h), $E(-$h, $kk), $E($h, $kk), "1/($f)", $Lg(-$h, -$kk), self::ex('x', (string)$base) . ($h < 0 ? ' − ' : ' + ') . abs($h)];
            if ($withK) {
                array_push($wrong, $E(-$kk, $h), $E(-$kk, -$h), $E($h, $kk));
            } else {
                array_push($wrong, $E(0, -$h), $E(-$h, 0));
            }
            return self::lead('the inverse of a logarithmic function', "f(x) = $f. Which is f⁻¹(x)?", $E($kk, $h), $wrong, ['inverse of' => $f, 'at' => [$h + 0.5, $h + 2.0, $h + 7.5]]);
        }
        if ($kind === 11) {
            // Increasing or decreasing.
            $base = self::pick([2, 3, 5]);
            [$h, $k, $c] = [self::r(1, 6), self::r(1, 5), self::r(2, 4)];
            $up = self::shuffled(['y = ' . self::lg($base, 'x'), 'y = ' . self::lg($base, "x + $h"), "y = ln x − $k", 'y = −' . self::lg('0.5', 'x'), "y = $c log x", 'y = ' . self::lg($base, $c . 'x')]);
            $down = self::shuffled(['y = ' . self::lg('0.5', 'x'), 'y = −' . self::lg($base, 'x'), 'y = ' . self::lg($base, '1/x'), "y = $k − ln x", 'y = ' . self::lg($base, "$h − x"), 'y = ' . self::lg('0.1', 'x')]);
            $askDown = self::r(1, 2) === 1;
            return self::fixed($askDown ? 'which one is decreasing' : 'which one is increasing', 'Which of these functions is ' . ($askDown ? 'DECREASING' : 'INCREASING') . ' (wherever it is defined)?',
                $askDown ? [$down[0], ...array_slice($up, 0, 4)] : [$up[0], ...array_slice($down, 0, 4)], 0, ['decreasing' => $askDown], true);
        }
        if ($kind === 12) {
            // Between which two whole numbers.
            [$d, $e] = [self::pick([2, 3, 4, 5, 6, 7, 8, 9, 25, 47]), self::r(-3, 4)];
            $N = $d * 10 ** $e;
            $floor = $e + ($d > 9 ? 1 : 0);
            $pair = static fn(int $lo): string => self::m($lo) . ' and ' . self::m($lo + 1);
            $first = (int)substr((string)$d, 0, 1);
            return self::lead('between two whole numbers' . ($floor < 0 ? ', a number below 1' : ''), 'Between which two consecutive whole numbers is log ' . self::m($N) . '?', $pair($floor),
                [$pair($floor - 1), $pair($floor + 1), $pair($floor - 2), $pair($first), $pair(-$floor - 1), $pair(-$floor), $pair($floor + 2)], ['number' => $N]);
        }
        if ($kind === 13) {
            // The number of digits.
            $form = self::r(1, 3);
            if ($form === 1) {
                [$c, $tenths] = [self::r(2, 11), self::r(1, 9)];
                return self::whole('digits, from the logarithm', 'N is a whole number and log N = ' . self::m($c + $tenths / 10) . ' (rounded). How many digits does N have?', $c + 1, ['log' => $c + $tenths / 10]);
            }
            if ($form === 2) {
                $d = self::r(3, 15);
                return self::whole('the logarithm, from the digits', "N is a whole number with $d digits. log N is at least what whole number (and less than the next one)?", $d - 1, ['digits' => $d]);
            }
            $n = self::pick([10, 20, 30, 40, 50, 100]);
            return self::whole('digits of a power of 2', 'Use log 2 ≈ 0.301. How many digits does ' . self::pw('2', $n) . ' have?', (int)floor($n * 0.301) + 1, ['power of 2' => $n]);
        }
        if ($kind === 14) {
            $n = self::nz(-4, 6);
            $expr = self::lg(10, $n > 0 ? (string)(10 ** $n) : self::m(10 ** $n));
            return self::whole('the common logarithm of a power of ten', "Evaluate: $expr", $n, ['expr' => $expr]);
        }
        return self::bank('ha2_log_graphs');
    }

    // ---- change of base -------------------------------------------------------------------

    private static function gen_change_of_base(): ?array {
        $kind = self::r(1, 17);
        $L = static fn(float $x): float => log10($x);
        if ($kind === 1) {
            // The formula.
            [$a, $b, $c] = self::shuffled([2, 3, 5, 6, 7]);
            $v = log($b) / log($a);
            $right = self::pick(["log $b/log $a", "ln $b/ln $a", self::lg($c, (string)$b) . '/' . self::lg($c, (string)$a), '1/' . self::lg($b, (string)$a)]);
            $cands = [["log $a/log $b", 1 / $v], ["log($b/$a)", $L($b / $a)], ["ln $b − ln $a", log($b / $a)], ["(log $b)(log $a)", $L($b) * $L($a)], [self::lg($b, (string)$a), 1 / $v], ["(log $b)/$a", $L($b) / $a], ["$b/$a", $b / $a],
                      ["ln $a/ln $b", 1 / $v], ["log $b − log $a", $L($b / $a)]];
            return self::chosen('the change of base formula', 'Which is equal to ' . self::lg($a, (string)$b) . '?', $right, self::key($v), array_map(static fn(array $x): array => [$x[0], self::key($x[1])], $cands), ['expr' => self::lg($a, (string)$b)]);
        }
        if ($kind <= 3) {
            // A ratio of logs is one log.
            $g = self::pick([2, 2, 3, 5]);
            [$i, $j] = [self::r(1, 4), self::r(1, 6)];
            if ($i === $j || $g ** max($i, $j) > 250) {
                return null;
            }
            $c = self::pick(array_values(array_diff([2, 3, 5, 7], [$g])));
            $how = self::pick([10, 'e', $c]);
            if ($kind === 2) {
                $expr = self::lg($how, (string)($g ** $j)) . '/' . self::lg($how, (string)($g ** $i));
                return self::num('a ratio of logs', "Evaluate: $expr", $j, $i, ['expr' => $expr]);
            }
            [$sj, $si] = self::pick([[-1, 1], [1, -1], [-1, -1]]);
            $t = static fn(int $s, int $e): string => $s > 0 ? (string)($g ** $e) : '1/' . $g ** $e;
            $expr = self::lg($how, $t($sj, $j)) . '/' . self::lg($how, $t($si, $i));
            return self::num('a ratio of logs, with reciprocals', "Evaluate: $expr", $sj * $j, $si * $i, ['expr' => $expr]);
        }
        if ($kind <= 5) {
            // The middle cancels.
            $g = self::pick([2, 3, 5]);
            [$i, $j] = [self::r(1, 2), self::r(1, $g === 2 ? 6 : 3)];
            $middles = self::shuffled(array_values(array_diff([3, 5, 7, 11, 6, 10, 2], [$g, $g * $g, $g === 2 ? 6 : 0, $g === 2 ? 10 : 0, $g === 3 ? 6 : 0, $g === 5 ? 10 : 0])));
            $count = $kind === 4 ? self::pick([1, 1, 2]) : 0;
            if ($kind === 5) {
                // log_a b · log_b a = 1.
                [$a, $m] = [self::pick([2, 3, 5, 7]), self::pick([3, 4, 5, 6, 7, 10])];
                if ($a === $m) {
                    return null;
                }
                $expr = self::lg($a, (string)$m) . ' · ' . self::lg($m, (string)$a);
                return self::whole('a logarithm times its reciprocal', "Evaluate: $expr", 1, ['expr' => $expr]);
            }
            if ($i === $j) {
                return null;
            }
            $chain = [$g ** $i, ...array_slice($middles, 0, $count), $g ** $j];
            $parts = [];
            for ($at = 0; $at + 1 < count($chain); $at++) {
                $parts[] = self::lg($chain[$at], (string)$chain[$at + 1]);
            }
            $expr = implode(' · ', $parts);
            return self::num($count === 1 ? 'a chain of two' : 'a chain of three', "Evaluate: $expr", $j, $i, ['expr' => $expr]);
        }
        if ($kind === 6) {
            // 1/log₂ 6 + 1/log₃ 6 = log₆ 2 + log₆ 3.
            [$p, $q, $k] = [...self::pick([[2, 3], [2, 5], [3, 5], [2, 7], [3, 4]]), self::r(1, 2)];
            $N = ($p * $q) ** $k;
            if (self::r(1, 4) === 1) {
                $expr = '1/' . self::lg(2, '30') . ' + 1/' . self::lg(3, '30') . ' + 1/' . self::lg(5, '30');
                return self::whole('a sum of reciprocals of logs', "Evaluate: $expr", 1, ['expr' => $expr]);
            }
            $expr = '1/' . self::lg($p, (string)$N) . ' + 1/' . self::lg($q, (string)$N);
            return self::num('a sum of reciprocals of logs', "Evaluate: $expr", 1, $k, ['expr' => $expr]);
        }
        if ($kind <= 8) {
            // The same power of the base and of the number.
            [$a, $b] = self::shuffled([2, 3, 5, 7]);
            $n = $a === 2 ? self::pick([2, 3]) : 2;
            if ($b ** $n > 400 || $a ** $n > 100) {
                return null;
            }
            [$An, $Bn] = [$a ** $n, $b ** $n];
            $v = log($b) / log($a);
            $small = self::lg($a, (string)$b);
            $form = $kind === 7 ? self::r(1, 2) : 3;
            if ($form === 1) {
                [$ask, $right, $value] = [self::lg($An, (string)$Bn), $small, $v];
                $cands = [[self::lg($a, (string)$Bn), $n * $v], ["$n $small", $n * $v], ["(1/$n) $small", $v / $n], [self::lg($An, (string)$b), $v / $n], ["($small)" . self::pw('', $n), $v ** $n], [self::lg($a, (string)($b * $n)), log($b * $n) / log($a)],
                          [self::lg($An, (string)($b * $n)), log($b * $n) / log($An)]];
            } elseif ($form === 2) {
                [$ask, $right, $value] = [$small, self::lg($An, (string)$Bn), $v];
                $cands = [[self::lg($An, (string)$b), $v / $n], [self::lg($a, (string)$Bn), $n * $v], [self::lg($An, (string)($b * $n)), log($b * $n) / log($An)], ["(1/$n) " . self::lg($An, (string)$Bn), $v / $n], [self::lg($a * $n, (string)($b * $n)), log($b * $n) / log($a * $n)],
                          ["$n " . self::lg($An, (string)$Bn), $n * $v], [self::lg($Bn, (string)$An), 1 / $v]];
            } else {
                // Only the base is a power.
                [$ask, $right, $value] = [self::lg($An, (string)$b), "(1/$n) $small", $v / $n];
                $cands = [["$n $small", $n * $v], [$small, $v], [self::lg($a, (string)$Bn), $n * $v], [self::lg($a, (string)($b * $n)), log($b * $n) / log($a)], ["($small)" . self::pw('', $n), $v ** $n], [self::lg($a, (string)($b + $n)), log($b + $n) / log($a)],
                          ["$small − $n", $v - $n]];
            }
            return self::chosen($form === 3 ? 'the base alone is a power' : 'the same power of base and number', "Which is equal to $ask?", $right, self::key($value), array_map(static fn(array $x): array => [$x[0], self::key($x[1])], $cands), ['expr' => $ask]);
        }
        if ($kind <= 11) {
            // A power and a log undo each other.
            $b = self::pick([2, 3, 5]);
            $n = self::pick(array_values(array_diff([2, 3, 4, 5, 6, 7], [$b, $b * $b])));
            $k = self::r(2, 3);
            if ($n ** $k > 400) {
                return null;
            }
            $lg = self::lg($b, (string)$n);
            [$expr, $top, $bottom, $how] = self::pick([
                [self::ex((string)$b, $lg), $n, 1, 'a power and a log of the same base'],
                [self::ex((string)($b ** $k), $lg), $n ** $k, 1, 'the base is a power of the base of the log'],
                [self::ex((string)$b, "$k $lg"), $n ** $k, 1, 'a number in front of the log'],
                [self::ex((string)$b, "−$lg"), 1, $n, 'a negative exponent'],
                [self::ex("1/$b", $lg), 1, $n, 'a negative exponent'],
                [self::ex('e', "$k ln $n"), $n ** $k, 1, 'e and ln'],
                [self::ex('e', "−ln $n"), 1, $n, 'e and ln'],
                [self::ex('e', "ln $n + ln $k"), $n * $k, 1, 'e and ln'],
                [self::ex('e', "ln $n − ln $k"), $n, $k, 'e and ln'],
                [self::ex('10', "log $n + 1"), 10 * $n, 1, 'a sum in the exponent'],
                [self::ex((string)$b, "$lg + $k"), $n * $b ** $k, 1, 'a sum in the exponent'],
                [self::ex((string)$b, "$lg − 1"), $n, $b, 'a sum in the exponent'],
                [self::ex('10', "2 log $n"), $n * $n, 1, 'a number in front of the log'],
                [self::ex((string)($b * $b), "$lg + 1"), $n * $n * $b * $b, 1, 'the base is a power of the base of the log'],
            ]);
            return self::num($how, "Evaluate: $expr", $top, $bottom, ['expr' => $expr]);
        }
        if ($kind === 12) {
            // The log of a power of the base.
            $g = self::pick([2, 3, 5, 7]);
            [$i, $j, $n] = [self::r(1, 2), self::r(1, 3), self::r(2, 7)];
            if ($g ** max($i, $j) > 130) {
                return null;
            }
            $expr = self::lg($g ** $i, self::pw((string)($g ** $j), $n));
            return self::num('the log of a power', "Evaluate: $expr", $j * $n, $i, ['expr' => $expr]);
        }
        // Solving with logs: the answer in log form.
        [$a, $b] = [self::pick([2, 3, 5, 7]), self::pick([3, 5, 6, 7, 11, 13])];
        if ($a === $b) {
            return null;
        }
        [$la, $lb] = [$L($a), $L($b)];
        $keyed = static fn(array $cands): array => array_map(static fn(array $x): array => [$x[0], self::key($x[1])], $cands);
        if ($kind === 13) {
            // a^x = b.
            [$w, $f] = self::pick([['log', 1.0], ['ln', log(10)]]);
            $right = self::pick(["$w $b/$w $a", "$w $b/$w $a", self::lg($a, (string)$b)]);
            $cands = [["$w $a/$w $b", $la / $lb], ["$w($b/$a)", $f * ($lb - $la)], ["$b/$a", $b / $a], ["($w $b)($w $a)", $f * $f * $la * $lb], [self::ex((string)$b, "1/$a"), $b ** (1 / $a)], [self::lg($b, (string)$a), $la / $lb], ["$w $b − $a", $f * $lb - $a]];
            return self::chosen('solve a^x = b', "Solve for x: $a^x = $b", $right, self::key($lb / $la), $keyed($cands), ['equation' => ["$a^x", (string)$b], 'values' => true]);
        }
        if ($kind === 14) {
            // a^(x + c) = b.
            $c = self::nz(-3, 3);
            [$plus, $minus] = $c > 0 ? [' + ', ' − '] : [' − ', ' + '];
            $n = abs($c);
            $left = self::ex((string)$a, self::poly([1, $c]));
            $cands = [["log $b/log $a$plus$n", $lb / $la + $c], ["(log $b$minus$n)/log $a", ($lb - $c) / $la], ["log $b/log $a", $lb / $la], ["log $b/(log $a$plus$n)", $lb / ($la + $c)], ["log $a/log $b$minus$n", $la / $lb - $c], ["log $b/(" . ($n + 1) . " log $a)", $lb / (($n + 1) * $la)],
                      ["log($b/$a)$minus$n", $lb - $la - $c]];
            return self::chosen('solve a^(x + c) = b', "Solve for x: $left = $b", "log $b/log $a$minus$n", self::key($lb / $la - $c), $keyed($cands), ['equation' => [$left, (string)$b], 'values' => true]);
        }
        if ($kind === 15) {
            // a^(kx) = b, and c·a^x = b.
            $k = self::r(2, 4);
            if (self::r(1, 2) === 1) {
                $left = self::ex((string)$a, $k . 'x');
                $cands = [["$k log $b/log $a", $k * $lb / $la], ["log $b/log $a", $lb / $la], ["log $b/log " . $k * $a, $lb / $L($k * $a)], ["(log $b − $k)/log $a", ($lb - $k) / $la], ["log $a/($k log $b)", $la / ($k * $lb)], ["log($b/$k)/log $a", $L($b / $k) / $la],
                          ["log $b/log $a − $k", $lb / $la - $k]];
                return self::chosen('solve a^(kx) = b', "Solve for x: $left = $b", "log $b/($k log $a)", self::key($lb / ($k * $la)), $keyed($cands), ['equation' => [$left, (string)$b], 'values' => true]);
            }
            if ($b % $k === 0 || $k === $a) {
                return null;
            }
            $left = "{$k}·$a^x";
            $cands = [["log $b/log " . $k * $a, $lb / $L($k * $a)], ["log $b/($k log $a)", $lb / ($k * $la)], ["log $b/log $a − $k", $lb / $la - $k], ["(log $b − $k)/log $a", ($lb - $k) / $la], ["log $b/log $a − log $k", $lb / $la - $L($k)], ["log $b/log $a", $lb / $la],
                      ["(log $b + log $k)/log $a", ($lb + $L($k)) / $la]];
            return self::chosen('solve c·a^x = b', "Solve for x: $left = $b", "(log $b − log $k)/log $a", self::key(($lb - $L($k)) / $la), $keyed($cands), ['equation' => [$left, (string)$b], 'values' => true]);
        }
        if ($kind === 16) {
            // x on both sides.
            [$a, $b] = self::pick([[2, 3], [2, 5], [3, 5], [2, 7], [3, 7], [5, 7], [3, 4]]);
            [$la, $lb] = [$L($a), $L($b)];
            if (self::r(1, 2) === 1) {
                $c = self::pick(array_values(array_diff([2, 3, 5, 7, 11], [$a, $b])));
                $lc = $L($c);
                $left = "{$c}·$a^x";
                $cands = [["log $c/(log $a − log $b)", $lc / ($la - $lb)], ["log $c/(log $b + log $a)", $lc / ($lb + $la)], ["(log $c)(log $b − log $a)", $lc * ($lb - $la)], ["log $c − log $b + log $a", $lc - $lb + $la], ["log $c/log $b − log $a", $lc / $lb - $la],
                          ["(log $b − log $a)/log $c", ($lb - $la) / $lc], ["log $c/log " . $a * $b, $lc / $L($a * $b)]];
                return self::chosen('x on both sides, a number in front', "Solve for x: $left = $b^x", "log $c/(log $b − log $a)", self::key($lc / ($lb - $la)), $keyed($cands), ['equation' => [$left, "$b^x"], 'values' => true]);
            }
            $left = "$a^(x + 1)";
            $cands = [["log $a/(log $a − log $b)", $la / ($la - $lb)], ["log $a/log $b", $la / $lb], ["log $b/(log $b − log $a)", $lb / ($lb - $la)], ["1/(log $b − log $a)", 1 / ($lb - $la)], ["log $a/(log $b + log $a)", $la / ($lb + $la)], ["log $a/log $b − 1", $la / $lb - 1],
                      ["(log $b − log $a)/log $a", ($lb - $la) / $la]];
            return self::chosen('x on both sides, x + 1 in an exponent', "Solve for x: $left = $b^x", "log $a/(log $b − log $a)", self::key($la / ($lb - $la)), $keyed($cands), ['equation' => [$left, "$b^x"], 'values' => true]);
        }
        return self::bank('ha2_change_of_base');
    }

    // ---- growth and decay -----------------------------------------------------------------

    private static function gen_growth_decay(): ?array {
        $kind = self::r(1, 17);
        if ($kind === 1) {
            // Compound interest: which expression.
            $P = self::pick([500, 1000, 2000, 2500, 4000, 5000]);
            [$r, $n] = self::pick([[4, 2], [6, 2], [8, 2], [12, 2], [4, 4], [6, 4], [8, 4], [12, 4], [6, 12], [12, 12], [3, 12]]);
            $t = self::r(2, 10);
            $often = [2 => 'twice a year', 4 => 'quarterly (4 times a year)', 12 => 'monthly'][$n];
            $form = static fn(float $factor, int $power): string => $P . self::pw('(' . self::m($factor) . ')', $power);
            $rate = self::m($r / 100);
            return self::lead('compound interest, which expression', "$P dollars is invested at $r% a year, compounded $often. Which gives its value in dollars after $t years?", $form(1 + $r / (100 * $n), $n * $t),
                [$form(1 + $r / 100, $n * $t), $form(1 + $r / (100 * $n), $t), $form(1 + $r / 100, $t), $form(1 + $r / (10 * $n), $n * $t), "{$P}e^({$rate}·$t)", "$P(1 + " . self::m($r / (100 * $n)) . '·' . $n * $t . ')'],
                ['compound' => [$P, $r, $n, $t]]);
        }
        if ($kind === 2) {
            // Compound interest that comes out exactly.
            $P = self::pick([200, 400, 800, 1000, 2000, 4000, 5000, 8000, 10000]);
            [$r, $n, $t] = self::pick([[10, 1, 2], [10, 1, 3], [20, 1, 2], [20, 1, 3], [50, 1, 2], [50, 1, 3], [100, 1, 3], [5, 1, 2], [25, 1, 2], [20, 2, 1], [40, 2, 1], [10, 2, 1], [100, 2, 1], [8, 4, 1]]);
            [$top, $bottom] = [$P * (100 * $n + $r) ** ($n * $t), (100 * $n) ** ($n * $t)];
            if ($n === 4 || $top % $bottom !== 0) {
                return null;
            }
            $often = $n === 1 ? 'once a year' : 'twice a year';
            return self::whole('compound interest, an exact amount' . ($n === 2 ? ', twice a year' : ''), "$P dollars is invested at $r% a year, compounded $often. How many dollars is it worth after $t " . ($t === 1 ? 'year' : 'years') . '?', intdiv($top, $bottom),
                ['compound' => [$P, $r, $n, $t]]);
        }
        if ($kind === 3) {
            // Growing by 300% is multiplying by 4.
            [$pct, $factor, $most] = self::pick([[100, 2, 6], [300, 4, 4], [200, 3, 4], [100, 2, 6], [300, 4, 4], [400, 5, 3], [900, 10, 3]]);
            $t = self::r(2, $most);
            [$thing, $unit] = self::pick([['A culture of bacteria', 'hour'], ['An investment', 'decade'], ['The number of users of a site', 'year'], ['A rumor', 'day']]);
            return self::whole('growth by a percent, how long', "$thing grows by $pct% every $unit. After how many {$unit}s is it " . $factor ** $t . ' times its original size?', $t, ['percent' => $pct, 'times' => $factor ** $t]);
        }
        if ($kind === 4) {
            // Continuous compounding: which expression.
            $P = self::pick([500, 1000, 2000, 3000, 4000, 5000]);
            [$r, $t] = [self::pick([2, 3, 4, 5, 6, 8]), self::r(2, 10)];
            $rate = self::m($r / 100);
            return self::lead('continuous compounding, which expression', "$P dollars is invested at $r% a year, compounded continuously. Which gives its value in dollars after $t years?", "{$P}e^({$rate}·$t)",
                ["{$P}e^({$r}·$t)", $P . self::pw('(' . self::m(1 + $r / 100) . ')', $t), "{$P}e^($rate + $t)", "$P(1 + {$rate}·$t)", "$P(1 + e)^({$rate}·$t)", "{$P}e^(" . self::m($r / 10) . "·$t)", "{$P}·{$rate}·e" . self::pw('', $t)], ['continuous' => [$P, $r, $t]]);
        }
        if ($kind <= 6) {
            // Continuous: the time to double, to triple, to get from one amount to another.
            $r = self::pick([2, 4, 5, 8, 10]);
            $rate = self::m($r / 100);
            $x = $r / 100;
            if ($kind === 5) {
                [$word, $k] = self::pick([['double', 2], ['triple', 3], ['become 5 times as large', 5]]);
                $ask = "Money is invested at $r% a year, compounded continuously. How many years does it take to $word?";
                $inside = (string)$k;
            } else {
                [$from, $to] = self::pick([[2000, 5000], [1000, 2500], [4000, 6000], [2000, 3000], [1000, 4000], [3000, 4500], [2000, 7000]]);
                $k = $to / $from;
                $ask = "$from dollars is invested at $r% a year, compounded continuously. How many years until it is worth $to dollars?";
                $inside = self::m($k);
            }
            $cands = [["ln $inside/$r", log($k) / $r], ["$rate/ln $inside", $x / log($k)], ["$inside/$rate", $k / $x], ["ln $inside/ln " . self::m(1 + $x), log($k) / log(1 + $x)], ["ln($inside/$rate)", log($k / $x)], ["$rate ln $inside", $x * log($k)],
                      ['e' . self::pw('', (int)ceil($k)) . "/$rate", M_E ** ceil($k) / $x]];
            if ($kind === 6) {
                $cands[] = ['ln ' . ($to - $from) . "/$rate", log($to - $from) / $x];
                $cands[] = ["ln $to/$rate", log($to) / $x];
            }
            return self::chosen($kind === 5 ? 'continuous compounding, the time to multiply' : 'continuous compounding, from one amount to another', $ask, "ln $inside/$rate", self::key(log($k) / $x),
                array_map(static fn(array $c): array => [$c[0], self::key($c[1])], $cands), ['rate' => $r, 'times' => $k]);
        }
        if ($kind <= 9) {
            // Half-life with whole numbers of half-lives.
            [$k, $h] = [self::r(2, 5), self::pick([2, 3, 4, 5, 6, 8, 12, 25, 30])];
            $start = self::pick([1, 3, 5, 10, 25]) * 2 ** $k;
            $T = $k * $h;
            $given = ['half-life' => $h, 'time' => $T, 'start' => $start, 'left' => intdiv($start, 2 ** $k)];
            if ($kind === 7) {
                return self::whole('half-life, the amount left', "A sample of $start grams of a substance has a half-life of $h years. How many grams are left after $T years?", intdiv($start, 2 ** $k), ['ask' => 'left'] + $given);
            }
            if ($kind === 8) {
                $part = self::r(1, 2) === 1 ? '1/' . 2 ** $k : self::m(100 / 2 ** $k) . '%';
                return self::whole('half-life, from the fraction left', "After $T years, $part of a sample of a substance is left. What is its half-life, in years?", $h, ['ask' => 'half-life', 'part' => 1 / 2 ** $k] + $given);
            }
            if (self::r(1, 2) === 1) {
                return self::whole('half-life, the time to a fraction', "A substance has a half-life of $h years. After how many years is only 1/" . 2 ** $k . ' of a sample left?', $T, ['ask' => 'time', 'part' => 1 / 2 ** $k] + $given);
            }
            return self::whole('half-life, the time to an amount', "A substance has a half-life of $h years. After how many years " . (intdiv($start, 2 ** $k) === 1 ? 'is only 1 gram' : 'are only ' . intdiv($start, 2 ** $k) . ' grams') . " left of a sample of $start grams?", $T, ['ask' => 'time'] + $given);
        }
        if ($kind <= 11) {
            // Doubling time.
            [$k, $d] = [self::r(2, 6), self::pick([2, 3, 4, 5, 6, 20, 30])];
            $start = self::pick([50, 100, 300, 500]);
            [$T, $end] = [$k * $d, $start * 2 ** $k];
            $given = ['doubling' => $d, 'time' => $T, 'start' => $start, 'end' => $end];
            $form = $kind === 10 ? 1 : self::r(2, 3);
            if ($form === 1) {
                return self::whole('doubling time, the amount', "A colony of $start bacteria doubles every $d minutes. How many bacteria are there after $T minutes?", $end, ['ask' => 'end'] + $given);
            }
            if ($form === 2) {
                return self::whole('doubling time, how long', "A colony of bacteria doubles every $d minutes. How many minutes does it take to grow from $start to $end bacteria?", $T, ['ask' => 'time'] + $given);
            }
            return self::whole('doubling time, from two amounts', "A colony of bacteria grows from $start to $end in $T minutes, doubling at a steady rate. How many minutes does it take to double?", $d, ['ask' => 'doubling'] + $given);
        }
        if ($kind === 12) {
            // Half-life: which expression.
            [$A, $h] = [self::pick([40, 80, 100, 200, 500]), self::pick([4, 6, 8, 12, 25, 30])];
            $right = self::pick(["$A(1/2)^(t/$h)", "$A(1/2)^(t/$h)", "{$A}·2^(−t/$h)"]);
            return self::lead('half-life, which expression', "A sample of $A grams has a half-life of $h years. Which gives the number of grams left after t years?", $right,
                ["$A(1/2)^({$h}t)", "$A(1/2)^($h/t)", "{$A}·2^(t/$h)", "$A(1/2)^t", "$A(1 − t/" . 2 * $h . ')', "{$A}e^(−{$h}t)", "$A(1/$h)^(t/2)"], ['start' => $A, 'half-life' => $h]);
        }
        if ($kind <= 14) {
            // A percent each period, exactly.
            $P = self::pick([800, 1000, 2000, 4000, 6400, 8000, 10000, 20000]);
            [$pct, $n] = [self::pick([10, 20, 50, 25]), self::r(2, 3)];
            $up = $kind === 13;
            [$top, $bottom] = [$P * (100 + ($up ? $pct : -$pct)) ** $n, 100 ** $n];
            if ($top % $bottom !== 0) {
                return null;
            }
            $ask = $up ? "A town of $P people grows by $pct% each year. How many people does it have after $n years?" : "A car worth $P dollars loses $pct% of its value each year. How many dollars is it worth after $n years?";
            return self::whole('a percent each period, ' . ($up ? 'growth' : 'decay'), $ask, intdiv($top, $bottom), ['start' => $P, 'percent' => $up ? $pct : -$pct, 'periods' => $n]);
        }
        if ($kind <= 16) {
            // Solving the formula for t.
            $form = self::r(1, 3);
            if ($form === 1) {
                return self::lead('solve for t, continuous', 'Solve A = Pe^(rt) for t.', 't = ln(A/P)/r',
                    ['t = ln(A − P)/r', 't = ln(P/A)/r', 't = ln A/(r ln P)', 't = r ln(A/P)', 't = A/(Pr)', 't = ln(A/P) − r', 't = ln(A/P)/ln r'], ['formula' => ['A', 'Pe^(rt)'], 'vars' => ['P' => 2.1, 'r' => 0.04, 'A' => 7.3]]);
            }
            if ($form === 2) {
                return self::lead('solve for t, compounded once a period', 'Solve A = P(1 + r)^t for t.', 't = ln(A/P)/ln(1 + r)',
                    ['t = ln(A/P)/r', 't = ln(A/P)/(1 + r)', 't = ln A/ln(P(1 + r))', 't = A/(P(1 + r))', 't = ln(A − P)/ln(1 + r)', 't = ln(P/A)/ln(1 + r)', 't = ln(A/P) − ln(1 + r)'],
                    ['formula' => ['A', 'P(1 + r)^t'], 'vars' => ['P' => 2.1, 'r' => 0.04, 'A' => 7.3]]);
            }
            $right = self::pick(['t = h ln(y/a)/ln(1/2)', 't = h ln(a/y)/ln 2']);
            $sign = $right === 't = h ln(y/a)/ln(1/2)' ? 't = h ln(y/a)/ln 2' : 't = h ln(a/y)/ln(1/2)';
            return self::lead('solve for t, half-life', 'Solve y = a(1/2)^(t/h) for t.', $right,
                [$sign, 't = ln(y/a)/(h ln(1/2))', 't = h ln(y − a)/ln(1/2)', 't = 2hy/a', 't = ln(y/a)/ln(1/2) − h', 't = h ln(y/a) − ln(1/2)', 't = h ln y/(a ln(1/2))'], ['formula' => ['y', 'a(1/2)^(t/h)'], 'vars' => ['a' => 80.0, 'h' => 12.0, 'y' => 13.7]]);
        }
        return self::bank('ha2_growth_decay');
    }
}
