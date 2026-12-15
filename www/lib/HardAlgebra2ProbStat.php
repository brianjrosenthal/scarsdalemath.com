<?php
declare(strict_types=1);

/**
 * The unit "Probability and statistics" of "Hard Algebra II"
 * (HardAlgebra2Puzzles): the counting principle, permutations, combinations,
 * the rules of probability, binomial probability, the Binomial Theorem,
 * sigma notation, mean/median/mode, measures of dispersion and the normal
 * curve.
 *
 * Every answer is exact: a whole number, a fraction in lowest terms, or a
 * percent that the 68-95-99.7 rule gives. Variance and standard deviation
 * are always the POPULATION ones (divide by n), and every prompt says so.
 *
 * 'given' holds, for the tests, what a problem was made from, under a name
 * that says how the test is to work it out again (by listing every
 * arrangement, subset or outcome; by multiplying a binomial out; by adding a
 * sum term by term; from the data printed on the page): see
 * HardAlgebra2ProbStatTest.
 */
final class HardAlgebra2ProbStat {
    use HardAlgebra2Core;

    public const UNIT = 'probstat';

    /** Said in every problem about a deck of cards. */
    private const DECK = 'A standard deck has 52 cards: 4 suits (hearts, diamonds, clubs, spades) of 13 ranks each (2 to 10, J, Q, K, A). Hearts and diamonds are red, clubs and spades are black, and the face cards are J, Q and K.';

    /** Said in every problem about a normal curve, because books round it differently. */
    private const RULE = 'In a normal distribution about 68% of the values lie within 1 standard deviation of the mean, 95% within 2 and 99.7% within 3.';

    /** Said in every problem about variance or standard deviation. */
    private const POPULATION = 'Use the population formulas (divide by n, the number of values).';

    public const SKILLS = [
        'ha2_counting' => ['title' => 'The counting principle',
            'trick' => 'One choice AND then another: multiply. One case OR a separate case: add. Fill the most restricted place first (the last digit of an even number, the first digit that cannot be 0), and split into cases when one choice changes how many are left for another. "Not together" = all − together. n!/(n − 2)! = n(n − 1).'],
        'ha2_permutations' => ['title' => 'Permutations',
            'trick' => 'Order matters. ₙPᵣ = n!/(n − r)! = n(n − 1)… (r factors). With repeated letters divide by the factorial of each repeat: n!/(a!·b!…). Things that must stay together are one block (then arrange inside the block). Around a round table, when rotations count as the same, n people have (n − 1)! seatings.'],
        'ha2_combinations' => ['title' => 'Combinations',
            'trick' => 'Order does not matter. ₙCᵣ = n!/(r!(n − r)!) = ₙPᵣ/r!, and ₙCᵣ = ₙCₙ₋ᵣ. Choosing from two groups: multiply the two combinations. "At least one" = all − none. ₙC₂ = n(n − 1)/2 counts handshakes, lines through pairs of points and (minus the n sides) diagonals.'],
        'ha2_probability' => ['title' => 'The rules of probability',
            'trick' => 'P = favorable/possible when the outcomes are equally likely. P(not A) = 1 − P(A). P(A or B) = P(A) + P(B) − P(A and B); the last term is 0 only when A and B are mutually exclusive. Independent events: P(A and B) = P(A)·P(B). Without replacement the second fraction changes. "At least one" = 1 − P(none).'],
        'ha2_binomial_probability' => ['title' => 'Binomial probability: exactly r successes',
            'trick' => 'n independent trials, each a success with probability p and a failure with q = 1 − p: P(exactly r successes) = ₙCᵣ · pʳ · qⁿ⁻ʳ. Do not forget the ₙCᵣ (the number of orders), and the exponents add up to n. "At least" and "at most" are sums of such terms, or 1 minus the other ones.'],
        'ha2_binomial_theorem' => ['title' => 'The Binomial Theorem and Pascal\'s triangle',
            'trick' => '(a + b)ⁿ has n + 1 terms; the term with bʳ is ₙCᵣ · aⁿ⁻ʳ · bʳ. Counting starts at r = 0, so the r-th term uses ₙCᵣ₋₁. Raise the WHOLE of each part to its power: (2x)³ = 8x³, (−3)² = 9. With a minus the signs alternate. The row of Pascal\'s triangle adds up to 2ⁿ; the sum of the coefficients comes from putting 1 for each variable.'],
        'ha2_sigma' => ['title' => 'Sigma notation',
            'trick' => 'Σ aₖ for k = m to n has n − m + 1 terms. A constant c summed is c times the number of terms. Σ(aₖ + bₖ) = Σaₖ + Σbₖ and Σc·aₖ = c·Σaₖ, but Σ(aₖ·bₖ) is NOT Σaₖ·Σbₖ and Σxᵢ² is NOT (Σxᵢ)². To write a sum with Σ, find the rule for the k-th term and check the first and the last term.'],
        'ha2_central_tendency' => ['title' => 'Mean, median and mode',
            'trick' => 'Mean = sum/count; with frequencies, Σxᵢfᵢ/Σfᵢ (divide by the number of VALUES, not of rows). Median: SORT first; with an even count it is the mean of the two middle values. Mode: the most frequent value (there can be two, or none when no value repeats). Adding c to every value adds c to all three; multiplying by c multiplies all three. For class intervals use the midpoints.'],
        'ha2_dispersion' => ['title' => 'Range, mean absolute deviation, variance, standard deviation',
            'trick' => 'Find the mean, then each deviation x − x̄. Mean absolute deviation = mean of |x − x̄|. Variance (population) = mean of (x − x̄)², which is also (mean of the squares) − (mean)². Standard deviation = √variance. Adding a constant changes none of them; multiplying by c multiplies the standard deviation by |c| and the variance by c².'],
        'ha2_normal' => ['title' => 'The normal curve',
            'trick' => 'About 68% of the values are within 1 standard deviation of the mean, 95% within 2, 99.7% within 3. The curve is symmetric, so cut each in half: 34% from the mean to 1σ, then 13.5%, then 2.35%, and 0.15% beyond 3σ; 50% on each side of the mean. z = (value − mean)/σ counts standard deviations. Mean = median = mode.'],
    ];

    public const LESSONS = [
        'ha2_counting' => [
            ['How many three-digit even numbers with three different digits can be formed from 0, 1, 2, 3, 4, 5?', ['The last digit decides what is left for the first, so split into cases.', 'Ends in 0: the first digit has 5 choices and the middle one 4: 20 numbers.', 'Ends in 2 or 4: the first digit cannot be 0 or the last digit, so 4 choices; the middle has 4: 2 × 4 × 4 = 32.', 'The cases are separate ("or"), so add.'], '52'],
            ['6 people stand in a row. In how many ways, if Ann and Ben must NOT be next to each other?', ['All the ways: 6! = 720.', 'Together: tie Ann and Ben into one block. 5 things in a row: 5! = 120, times 2 for the order inside the block: 240.', 'Not together = all − together.'], '480'],
            ['A code is 2 letters from A, B, C, D followed by 2 digits from 1 to 5, and nothing may be used twice. How many codes?', ['Letters: 4 × 3 = 12 (the second cannot repeat the first).', 'Digits: 5 × 4 = 20.', 'Letters AND digits: multiply.'], '240'],
            ['Solve n!/(n − 2)! = 30', ['n! = n(n − 1)(n − 2)!, so the quotient is n(n − 1).', 'n(n − 1) = 30 = 6 × 5.'], 'n = 6'],
        ],
        'ha2_permutations' => [
            ['How many different arrangements are there of the letters of BANANA?', ['6 letters: 6! = 720 if they were all different.', 'The 3 A\'s can be swapped among themselves (3! = 6 ways) and the 2 N\'s (2! = 2 ways) without changing the word.', '720/(6 × 2).'], '60'],
            ['In how many ways can 3 math books and 2 history books stand on a shelf if the math books stay together?', ['Treat the math books as one block: the block and 2 history books are 3 things: 3! = 6.', 'Inside the block the math books can be in 3! = 6 orders.', '6 × 6.'], '36'],
            ['Solve ₙP₂ = 56', ['ₙP₂ = n(n − 1).', 'n(n − 1) = 56 = 8 × 7.'], 'n = 8'],
            ['5 people sit around a round table; seatings that differ only by a rotation are the same. How many seatings?', ['In a row: 5! = 120.', 'Each round seating is counted 5 times (once for each rotation), so divide by 5. Or: seat one person anywhere, then arrange the other 4.'], '4! = 24'],
        ],
        'ha2_combinations' => [
            ['Evaluate ₁₂C₁₀', ['ₙCᵣ = ₙCₙ₋ᵣ: choosing the 10 to take is choosing the 2 to leave.', '₁₂C₂ = (12 × 11)/2.'], '66'],
            ['A committee of 3 is chosen from 5 men and 4 women. How many committees have at least one woman?', ['All committees: ₉C₃ = 84.', 'No woman (all men): ₅C₃ = 10.', 'At least one = all − none.'], '74'],
            ['How many diagonals does an octagon have?', ['Pairs of vertices: ₈C₂ = 28.', '8 of those pairs are sides, not diagonals.'], '20'],
            ['Solve ₙC₂ = 45', ['ₙC₂ = n(n − 1)/2, so n(n − 1) = 90 = 10 × 9.'], 'n = 10'],
        ],
        'ha2_probability' => [
            ['One card is drawn from a standard deck of 52. What is the probability that it is a heart or a king?', ['13 hearts and 4 kings.', 'The king of hearts is in both, so subtract it once: 13 + 4 − 1 = 16 cards.'], '16/52 = 4/13'],
            ['A bag has 5 red and 3 blue marbles. Two are drawn without replacement. What is the probability that both are red?', ['First red: 5/8. Then 4 red are left among 7: 4/7.', '5/8 × 4/7 = 20/56.', 'Or with combinations: ₅C₂/₈C₂ = 10/28.'], '5/14'],
            ['A die is rolled 3 times. What is the probability of at least one 6?', ['The complement is "no 6 at all": (5/6)³ = 125/216.', '1 − 125/216.'], '91/216'],
            ['P(A) = 1/2, P(B) = 1/3, and A and B are independent. Find P(A or B).', ['Independent: P(A and B) = 1/2 × 1/3 = 1/6.', 'P(A or B) = 1/2 + 1/3 − 1/6.'], '2/3'],
        ],
        'ha2_binomial_probability' => [
            ['A fair coin is tossed 5 times. What is the probability of exactly 3 heads?', ['₅C₃ = 10 ways to choose which tosses are heads.', 'Each such sequence has probability (1/2)³ · (1/2)² = 1/32.'], '10/32 = 5/16'],
            ['A die is rolled 4 times. What is the probability of exactly two 6s?', ['₄C₂ · (1/6)² · (5/6)² = 6 · 1/36 · 25/36.', 'That is 150/1296.'], '25/216'],
            ['A player makes each shot with probability 2/3. What is the probability of at least 2 hits in 3 shots?', ['Exactly 2: ₃C₂ · (2/3)² · (1/3) = 12/27.', 'Exactly 3: (2/3)³ = 8/27.', 'Add the separate cases.'], '20/27'],
        ],
        'ha2_binomial_theorem' => [
            ['What is the 3rd term of (x − 2y)⁵?', ['The terms are counted from r = 0, so the 3rd term uses ₅C₂ (not ₅C₃).', '₅C₂ · x³ · (−2y)² = 10 · x³ · 4y².'], '40x³y²'],
            ['What is the coefficient of x² in (2x + 3)⁴?', ['The term is ₄C₂ · (2x)² · 3².', '6 · 4 · 9.'], '216'],
            ['What is the constant term of (x² + 2/x)⁶?', ['The general term is ₆Cᵣ · (x²)⁶⁻ʳ · (2/x)ʳ, in which x has the power 12 − 3r.', '12 − 3r = 0 when r = 4.', '₆C₄ · 2⁴ = 15 · 16.'], '240'],
            ['What is the sum of the coefficients of (3x − y)⁴?', ['Put x = 1 and y = 1: every term becomes just its coefficient.', '(3 − 1)⁴ = 2⁴.'], '16'],
        ],
        'ha2_sigma' => [
            ['Evaluate Σ (2k + 1) for k = 3 to 7', ['There are 7 − 3 + 1 = 5 terms (not 4).', '7 + 9 + 11 + 13 + 15.'], '55'],
            ['Evaluate Σ 4 for k = 3 to 12', ['The term does not depend on k: it is 4, added once for every k.', '12 − 3 + 1 = 10 terms.'], '40'],
            ['Write 1/2 + 2/3 + 3/4 + ... + 9/10 in sigma notation', ['The top is k and the bottom is one more: k/(k + 1).', 'The first term has k = 1 and the last has k = 9.'], 'Σ k/(k + 1) for k = 1 to 9'],
            ['x₁ = 1, x₂ = 2, x₃ = 3. Compare Σ xᵢ² and (Σ xᵢ)²', ['Σ xᵢ² = 1 + 4 + 9 = 14: square first, then add.', '(Σ xᵢ)² = (1 + 2 + 3)² = 36: add first, then square.'], '14 and 36: they are not the same'],
        ],
        'ha2_central_tendency' => [
            ['Find the median of 7, 3, 9, 3, 8, 5', ['Sort first: 3, 3, 5, 7, 8, 9.', 'An even number of values: the median is the mean of the two middle ones, 5 and 7.'], '6'],
            ['The value 2 occurs 3 times, 3 occurs 5 times and 4 occurs 2 times. Find the mean.', ['Σxᵢfᵢ = 2·3 + 3·5 + 4·2 = 29.', 'Σfᵢ = 3 + 5 + 2 = 10 values (divide by 10, not by 3).'], '2.9'],
            ['The mean of 5 numbers is 12. Four of them are 8, 10, 15, 16. Find the fifth.', ['The sum must be 5 × 12 = 60.', '8 + 10 + 15 + 16 = 49.'], '11'],
            ['A class of 20 has mean 70 and a class of 30 has mean 80. Find the mean of all 50.', ['Not 75: the bigger class counts for more.', 'Total: 20 × 70 + 30 × 80 = 3800.', '3800/50.'], '76'],
        ],
        'ha2_dispersion' => [
            ['Find the population variance and standard deviation of 2, 4, 4, 4, 5, 5, 7, 9', ['Mean: 40/8 = 5.', 'Squared deviations: 9, 1, 1, 1, 0, 0, 4, 16. Their sum is 32.', 'Variance: 32/8 = 4. Standard deviation: √4.'], 'variance 4, standard deviation 2'],
            ['Find the mean absolute deviation of 1, 3, 4, 8', ['Mean: 16/4 = 4.', 'Distances from the mean: 3, 1, 0, 4. Their sum is 8.', '8/4.'], '2'],
            ['A data set has standard deviation 3. Every value is multiplied by −2 and then 10 is added. What is the new standard deviation?', ['Adding 10 slides every value the same way: the spread does not change.', 'Multiplying by −2 stretches every distance by |−2| = 2.'], '6 (and the variance goes from 9 to 36)'],
            ['n = 5, Σxᵢ = 30 and Σxᵢ² = 200. Find the population variance.', ['Variance = (mean of the squares) − (mean)².', '200/5 − (30/5)² = 40 − 36.'], '4'],
        ],
        'ha2_normal' => [
            ['Scores are normal with mean 70 and standard deviation 10. What percent are between 60 and 90?', ['60 is 1 standard deviation below the mean, 90 is 2 above.', 'From 60 to 70: half of 68% = 34%. From 70 to 90: half of 95% = 47.5%.'], '81.5%'],
            ['The same scores. What percent are above 90?', ['95% are within 2 standard deviations, so 5% are outside, half of them on each side.'], '2.5%'],
            ['A normal distribution has mean 50. About 16% of its values are above 62. Find the standard deviation.', ['68% within 1 standard deviation leaves 32% outside: 16% in each tail.', 'So 62 is exactly 1 standard deviation above the mean.'], '12'],
        ],
    ];

    public const BANKS = [
        'ha2_permutations' => [
            ['In which situation does ORDER matter, so that it is counted with permutations?', 'Choosing a president, a secretary and a treasurer from 10 members',
                ['Choosing 3 members of a committee from 10 people', 'Choosing 5 cards for a hand of cards', 'Choosing 2 toppings for a pizza from 8', 'Choosing 6 lottery numbers from 40', 'Counting the handshakes among 10 people']],
            ['In which situation does order NOT matter, so that it is counted with combinations?', 'Choosing 4 of 12 students to go on a trip',
                ['Awarding gold, silver and bronze among 8 runners', 'Arranging 5 books on a shelf', 'Making a four-digit code from different digits', 'Choosing a captain and a co-captain from 9 players', 'Seating 6 people in a row']],
            ['ₙPᵣ is equal to:', 'n!/(n − r)!', ['n!/r!', 'n!/(r!(n − r)!)', '(n − r)!', 'n!/(n − r)', 'r!/(n − r)!']],
            ['How do ₙPᵣ and ₙCᵣ compare?', 'ₙPᵣ = r! · ₙCᵣ', ['ₙCᵣ = r! · ₙPᵣ', 'ₙPᵣ = ₙCᵣ + r!', 'ₙPᵣ = n! · ₙCᵣ', 'ₙPᵣ = (n − r)! · ₙCᵣ', 'They are always equal']],
            ['What is ₙPₙ?', 'n!', ['1', 'n', 'n²', '0', '(n − 1)!']],
            ['What is 0! ?', '1', ['0', 'It is not defined', '−1', '2']],
        ],
        'ha2_sigma' => [
            ['Which of these is NOT always true? (Every sum is for k = 1 to n; c is a constant.)', 'Σ (aₖ·bₖ) = (Σ aₖ)·(Σ bₖ)',
                ['Σ (aₖ + bₖ) = Σ aₖ + Σ bₖ', 'Σ (c·aₖ) = c·Σ aₖ', 'Σ (aₖ − bₖ) = Σ aₖ − Σ bₖ', 'Σ c = c·n', 'Σ (aₖ + c) = (Σ aₖ) + c·n']],
            ['Which of these is always true? (Every sum is for k = 1 to n; c is a constant.)', 'Σ (aₖ + c) = (Σ aₖ) + c·n',
                ['Σ (aₖ + c) = (Σ aₖ) + c', 'Σ aₖ² = (Σ aₖ)²', 'Σ (aₖ·bₖ) = (Σ aₖ)·(Σ bₖ)', 'Σ c = c', 'Σ (aₖ/bₖ) = (Σ aₖ)/(Σ bₖ)']],
            ['How many terms does Σ aₖ for k = m to n have (m ≤ n)?', 'n − m + 1', ['n − m', 'n', 'n + m', 'n − m − 1', 'n + m − 1']],
            ['x̄ is the mean of x₁, x₂, ..., xₙ. Which is always true? (Every sum is for i = 1 to n.)', 'Σ (xᵢ − x̄) = 0',
                ['Σ (xᵢ − x̄)² = 0', 'Σ xᵢ = x̄', 'Σ |xᵢ − x̄| = 0', 'Σ xᵢ² = n·x̄²', 'Σ xᵢ = x̄/n']],
        ],
        'ha2_central_tendency' => [
            ['The value xᵢ occurs fᵢ times, for i = 1 to n. Which expression is the mean of the data?', '(Σ xᵢfᵢ)/(Σ fᵢ)',
                ['(Σ xᵢ)/n', '(Σ xᵢfᵢ)/n', '(Σ xᵢ)/(Σ fᵢ)', '(Σ fᵢ)/(Σ xᵢfᵢ)', '(Σ xᵢ)·(Σ fᵢ)/n']],
            ['One new value, much larger than all the others, is added to a data set. Which of these is certain to increase?', 'the mean',
                ['the median', 'the mode', 'both the median and the mode', 'none of the mean, the median and the mode']],
            ['5 is added to every value of a data set. What happens?', 'The mean, the median and the mode each increase by 5',
                ['Only the mean increases by 5', 'The mean and the median increase by 5, and the mode stays the same', 'None of the mean, the median and the mode changes', 'The mean, the median and the mode are each multiplied by 5']],
            ['For which data set are the mean, the median and the mode all equal?', '2, 5, 5, 5, 8', ['1, 5, 5, 6, 9', '2, 2, 5, 8, 8', '1, 2, 3, 4, 5', '5, 5, 5, 6, 9']],
            ['When the mean of grouped data (class intervals) is computed, which number stands for all the values in an interval?', 'the midpoint of the interval',
                ['the lower end of the interval', 'the upper end of the interval', 'the frequency of the interval', 'the width of the interval']],
            ['20 values are written in order. Their median is:', 'the mean of the 10th and 11th values',
                ['the 10th value', 'the 11th value', 'the mean of the 1st and 20th values', 'the mean of the 9th and 10th values']],
        ],
        'ha2_dispersion' => [
            ['The standard deviation of a data set is 0. Then:', 'all the values are equal', ['the mean is 0', 'the values add up to 0', 'half of the values are negative', 'the data set has no mode']],
            ['Which of these is NOT a measure of dispersion (spread)?', 'the median', ['the range', 'the variance', 'the standard deviation', 'the mean absolute deviation']],
            ['How is the standard deviation found from the variance?', 'It is the square root of the variance',
                ['It is the square of the variance', 'It is half of the variance', 'It is the variance divided by the number of values', 'It is the variance minus the mean']],
        ],
        'ha2_normal' => [
            ['In a normal distribution, how do the mean, the median and the mode compare?', 'All three are equal',
                ['The mean is greater than the median, which is greater than the mode', 'The mean is less than the median, which is less than the mode', 'The mean and the median are equal, but the mode is different', 'It depends on the standard deviation']],
            ['A normal curve is symmetric about which line?', 'the vertical line through the mean',
                ['the horizontal axis', 'the vertical line one standard deviation above the mean', 'the vertical line through 0, whatever the mean is', 'It has no line of symmetry']],
            ['Two normal curves have the same mean. Curve A has a larger standard deviation than curve B. Then curve A is:', 'lower and wider than B',
                ['taller and narrower than B', 'the same shape as B, moved to the right', 'the same shape as B, moved to the left', 'taller and wider than B']],
            ['What percent of the values of a normal distribution lie above the mean?', '50%', ['34%', '68%', '47.5%', '84%']],
            ['The mean of a normal distribution is made larger and the standard deviation is kept. What happens to the curve?', 'It slides to the right without changing shape',
                ['It gets taller', 'It gets wider', 'It slides to the left without changing shape', 'It gets narrower']],
        ],
    ];

    // ---- helpers of this unit ---------------------------------------------------------

    private static function fact(int $n): int {
        return $n < 2 ? 1 : $n * self::fact($n - 1);
    }

    private static function nCr(int $n, int $r): int {
        if ($r < 0 || $r > $n) {
            return 0;
        }
        $value = 1;
        for ($i = 1; $i <= $r; $i++) {
            $value = intdiv($value * ($n - $r + $i), $i);
        }
        return $value;
    }

    private static function nPr(int $n, int $r): int {
        $value = 1;
        for ($i = 0; $i < $r; $i++) {
            $value *= $n - $i;
        }
        return $value;
    }

    /** Lowered digits: "₁₂". */
    private static function low($n): string {
        return strtr((string)$n, ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '4' => '₄', '5' => '₅', '6' => '₆', '7' => '₇', '8' => '₈', '9' => '₉']);
    }

    /** "₇P₃", "₈C₂". */
    private static function sym(string $letter, int $n, int $r): string {
        return self::low($n) . $letter . self::low($r);
    }

    /** A probability to type as a fraction; null when it is 0 or 1 or more. */
    private static function prob(string $kind, string $prompt, int $num, int $den, array $given): ?array {
        if ($num <= 0 || $num >= $den) {
            return null;
        }
        return self::typed($kind, $prompt, $num / $den, self::frac($num, $den), $given, ['/'], 'a fraction, like 5/16');
    }

    /** A number to type that may have a decimal point ("6.5", "13.5"). */
    private static function decimal(string $kind, string $prompt, float $value, array $given): array {
        return self::typed($kind, $prompt, $value, self::m(round($value, 6)), $given, []);
    }

    private static function ordinal(int $n): string {
        return $n . ([1 => 'st', 2 => 'nd', 3 => 'rd'][$n] ?? 'th');
    }

    /** @param array<int,int|string> $items */
    private static function listed(array $items): string {
        return implode(', ', array_map(static fn($n): string => is_int($n) ? self::m($n) : (string)$n, $items));
    }

    /** A number in words when it starts a sentence or counts people: "Three". */
    private static function word(int $n): string {
        return [2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight'][$n] ?? (string)$n;
    }

    // ---- the counting principle -----------------------------------------------------------

    /** How many three-digit numbers the digits $set make. @param int[] $set */
    private static function countNumbers(array $set, bool $distinct, string $cond, int $t): int {
        $s = count($set);
        $rest = $distinct ? ($s - 1) * ($s - 2) : $s * $s;
        if ($cond === 'any') {
            return count(array_filter($set, static fn(int $d): bool => $d !== 0)) * $rest;
        }
        if ($cond === 'greater') {
            $total = count(array_filter($set, static fn(int $d): bool => $d >= $t)) * $rest;
            return $total - (!$distinct && in_array($t, $set, true) && in_array(0, $set, true) ? 1 : 0);     // t00 itself is not greater than t00
        }
        $total = 0;
        foreach ($set as $last) {
            if (($cond === 'even' && $last % 2 === 0) || ($cond === 'odd' && $last % 2 === 1) || ($cond === 'five' && $last % 5 === 0)) {
                $firsts = count(array_filter($set, static fn(int $d): bool => $d !== 0 && (!$distinct || $d !== $last)));
                $total += $firsts * ($distinct ? $s - 2 : $s);
            }
        }
        return $total;
    }

    /** "n!", "(n + 1)!", "(n − 2)!". */
    private static function nFact(int $offset): string {
        return $offset === 0 ? 'n!' : '(n ' . ($offset > 0 ? '+' : '−') . ' ' . abs($offset) . ')!';
    }

    private static function gen_counting(): ?array {
        $kind = self::r(1, 14);
        if ($kind === 1) {
            [$a, $b, $c] = [self::r(2, 6), self::r(2, 5), self::r(2, 4)];
            $prompt = self::pick([
                "A wardrobe has $a shirts, $b pairs of pants and $c hats. How many different outfits of one shirt, one pair of pants and one hat can be made?",
                "A lunch menu has $a sandwiches, $b drinks and $c desserts. How many different lunches of one sandwich, one drink and one dessert are there?",
                "An ice cream shop has $a flavors, $b toppings and $c kinds of cone. How many different orders of one flavor, one topping and one cone are there?",
            ]);
            return self::whole('one of each', $prompt, $a * $b * $c, ['product' => [$a, $b, $c]]);
        }
        if ($kind <= 3) {
            // A code: letters, then digits, with or without repeats.
            [$letters, $nl, $nd] = [self::r(3, 6), self::r(1, 2), self::r(2, 3)];
            $digits = self::r($nd + 1, 6);
            $repeat = self::r(1, 2) === 1;
            $answer = $repeat ? $letters ** $nl * $digits ** $nd : self::nPr($letters, $nl) * self::nPr($digits, $nd);
            $prompt = 'A code is ' . ($nl === 1 ? 'one letter' : 'two letters') . ' followed by ' . self::word($nd) . ' digits. The letters come from ' . implode(', ', array_slice(['A', 'B', 'C', 'D', 'E', 'F'], 0, $letters))
                . " and the digits from 1 to $digits. " . ($repeat ? 'A letter or a digit may be used more than once.' : 'Nothing may be used more than once.') . ' How many different codes are there?';
            return self::whole($repeat ? 'code, repeats allowed' : 'code, no repeats', $prompt, $answer, ['code' => [$letters, $nl, $digits, $nd, $repeat]]);
        }
        if ($kind <= 6) {
            $set = self::pick([[0, 1, 2, 3, 4, 5], [1, 2, 3, 4, 5, 6], [1, 2, 3, 4, 5], [0, 1, 2, 3, 4, 5, 6, 7, 8, 9], [0, 1, 2, 3, 4, 5, 6], [1, 3, 4, 6, 8], [0, 2, 3, 5, 7, 8]]);
            $distinct = self::r(1, 3) <= 2;
            $cond = self::pick(['even', 'even', 'odd', 'five', 'greater', 'greater', 'any']);
            $t = self::r(2, 7);
            $answer = self::countNumbers($set, $distinct, $cond, $t);
            if ($answer <= 0 || ($cond === 'any' && !in_array(0, $set, true)) || ($cond === 'greater' && max($set) < $t)) {
                return null;
            }
            $what = ['even' => ' that are even', 'odd' => ' that are odd', 'five' => ' that are multiples of 5', 'greater' => " greater than {$t}00", 'any' => ''][$cond];
            $prompt = "How many three-digit numbers$what can be formed from the digits " . self::listed($set) . ($distinct ? ' if no digit may be used more than once?' : ' if a digit may be used more than once?')
                . (in_array(0, $set, true) ? ' (A number does not begin with 0.)' : '');
            return self::whole("numbers, $cond, " . ($distinct ? 'different digits' : 'repeats allowed'), $prompt, $answer, ['numbers' => [$set, $distinct, $cond, $t]]);
        }
        if ($kind <= 9) {
            // People in a row, with a condition on Ann and Ben.
            $n = self::r(4, 6);
            $how = self::pick(['together', 'apart', 'apart', 'end', 'first', 'both ends']);
            $answer = ['together' => 2 * self::fact($n - 1), 'apart' => self::fact($n) - 2 * self::fact($n - 1), 'end' => 2 * self::fact($n - 1), 'first' => self::fact($n - 1), 'both ends' => 2 * self::fact($n - 2)][$how];
            $condition = ['together' => 'Ann and Ben must stand next to each other', 'apart' => 'Ann and Ben must NOT stand next to each other', 'end' => 'Ann must stand at one of the two ends',
                'first' => 'Ann must stand first on the left', 'both ends' => 'Ann and Ben must stand at the two ends'][$how];
            return self::whole("row, $how", ucfirst(self::word($n)) . " people, Ann and Ben among them, stand in a row for a photo. In how many ways can they line up if $condition?", $answer, ['row' => [$n, $how]]);
        }
        if ($kind === 10) {
            [$a, $b, $c, $d] = [self::r(2, 5), self::r(2, 5), self::r(2, 5), self::r(2, 5)];
            if (self::r(1, 2) === 1) {
                return self::whole('or: separate cases', "You can go from A to C through B or through D. There are $a roads from A to B and $b roads from B to C; there are $c roads from A to D and $d roads from D to C. How many different routes are there from A to C?",
                    $a * $b + $c * $d, ['routes' => [[$a, $b], [$c, $d]]]);
            }
            $again = self::r(1, 3) === 1;
            return self::whole($again ? 'there and back' : 'there and back, no road twice', "There are $a roads from A to B and $b roads from B to C. In how many ways can you drive from A to C through B and then back to A through B"
                . ($again ? ' (a road may be used again on the way back)?' : ', without using any road twice?'), $again ? ($a * $b) ** 2 : $a * $b * ($b - 1) * ($a - 1), ['roundtrip' => [$a, $b, $again]]);
        }
        if ($kind === 11) {
            $n = self::r(5, 12);
            if (self::r(1, 3) === 1 && $n <= 9) {
                $k = self::r(2, 3);
                return self::whole('factorial quotient, two below', "Evaluate: $n!/(" . ($n - $k) . "!·$k!)", self::nCr($n, $k), ['factorials' => [$n, $n - $k, $k]]);
            }
            $m = $n - self::r(1, 3);
            return self::whole('factorial quotient', "Evaluate: $n!/$m!", self::nPr($n, $n - $m), ['factorials' => [$n, $m]]);
        }
        // n!/(n − 2)! and its relatives: what they come to in n.
        [$top, $bottom, $coefficients] = self::pick([[0, -2, [1, -1, 0]], [1, -1, [1, 1, 0]], [2, 0, [1, 3, 2]], [0, -3, [1, -3, 2, 0]], [1, -2, [1, 0, -1, 0]]]);
        $quotient = self::nFact($top) . '/' . self::nFact($bottom);
        if ($kind <= 13) {
            $n = self::r(max(3, -$bottom + 1), 9);
            $value = (int)self::peval($coefficients, (float)$n);
            return self::whole('factorial equation', "Solve for the whole number n: $quotient = $value", $n, ['fequation' => [$top, $bottom, $value]]);
        }
        $wrong = array_map(static fn(array $c): string => self::poly($c, 'n'), [[1, -1, 0], [1, 1, 0], [1, 3, 2], [1, -3, 2, 0], [1, 0, -1, 0], [1, 0, -1], [1, 0, 0], [2, 0], [1, 2], [1, 0, 0, 0]]);
        return self::mc('factorial quotient in n', "For a whole number n ≥ 3, which is equal to $quotient?", self::poly($coefficients, 'n'), array_values(array_diff($wrong, [self::poly($coefficients, 'n')])), ['fsimplify' => [$top, $bottom]]);
    }

    // ---- permutations ----------------------------------------------------------------------

    /** How many different arrangements the letters of a word have. */
    private static function arrangements(string $word): int {
        $value = self::fact(strlen($word));
        foreach (count_chars($word, 1) as $count) {
            $value = intdiv($value, self::fact($count));
        }
        return $value;
    }

    private static function gen_permutations(): ?array {
        $kind = self::r(1, 14);
        if ($kind === 1) {
            [$n, $r] = [self::r(5, 10), self::r(2, 4)];
            if (self::nPr($n, $r) > 2000) {
                return null;
            }
            return self::whole('nPr value', 'Evaluate ' . self::sym('P', $n, $r) . " (the number of permutations of $n things taken $r at a time).", self::nPr($n, $r), ['perm' => [$n, $r]]);
        }
        if ($kind === 2) {
            [$n, $r] = [self::r(6, 12), self::r(2, 5)];
            if ($n - $r < 2 || $r === $n - $r) {
                return null;
            }
            $d = $n - $r;
            return self::choices('nPr as factorials', 'Which is equal to ' . self::sym('P', $n, $r) . '?', "$n!/$d!", self::fact($n) / self::fact($d), [
                ["$n!/$r!", self::fact($n) / self::fact($r)], ["$n!/($r!·$d!)", self::fact($n) / (self::fact($r) * self::fact($d))], ["$n!/$d", self::fact($n) / $d], ["$r!", self::fact($r)],
                ["$n!·$r!", self::fact($n) * self::fact($r)], ["$d!", self::fact($d)], ["$n!", self::fact($n)],
            ], ['perm' => [$n, $r]]);
        }
        if ($kind === 3) {
            [$n, $r] = [self::r(5, 10), self::r(2, 3)];
            $prompt = $r === 3
                ? self::pick(["A club has $n members. In how many ways can it choose a president, a vice president and a treasurer (three different people)?", "$n runners are in a race. In how many ways can the gold, silver and bronze medals be awarded?"])
                : self::pick(["A team has $n players. In how many ways can it choose a captain and a co-captain (two different people)?", "$n pictures are in a contest. In how many ways can a first prize and a second prize be given?"]);
            return self::whole('some of n in order', $prompt, self::nPr($n, $r), ['perm' => [$n, $r]]);
        }
        if ($kind === 4) {
            $n = self::r(3, 6);
            return self::whole('all of n in a row', "In how many different orders can $n different books be put in a row on a shelf?", self::fact($n), ['perm' => [$n, $n]]);
        }
        if ($kind === 5) {
            $word = self::pick(['MATH', 'PRIME', 'GRAPH', 'SQUARE', 'NUMBER', 'FACTOR', 'POINT', 'ANGLE', 'CUBE', 'SOLVE', 'RADIUS']);
            $n = strlen($word);
            $vowels = strlen(preg_replace('/[^AEIOU]/', '', $word));
            if (self::r(1, 2) === 1) {
                return self::whole('word, begins with a vowel', "How many of the arrangements of the letters of $word begin with a vowel?", $vowels * self::fact($n - 1), ['word' => $word, 'rule' => 'vowel first']);
            }
            return self::whole('word, consonants at both ends', "How many of the arrangements of the letters of $word begin with a consonant and end with a consonant?", ($n - $vowels) * ($n - $vowels - 1) * self::fact($n - 2), ['word' => $word, 'rule' => 'consonant ends']);
        }
        if ($kind <= 7) {
            $word = self::pick(['LEVEL', 'BANANA', 'PEPPER', 'LETTER', 'COFFEE', 'ERROR', 'DADDY', 'MAMMAL', 'SEEDS', 'TOOTH', 'CIRCLE', 'PUZZLE', 'ROOT', 'NOON', 'ALGEBRA', 'COOKIE', 'GEESE', 'RADAR', 'TATTOO', 'BUBBLE', 'CHEESE', 'SCHOOL', 'PARALLEL', 'ELEVEN']);
            return self::whole('word with repeated letters', "How many different arrangements are there of the letters of $word?", self::arrangements($word), ['word' => $word, 'rule' => 'all']);
        }
        if ($kind === 8) {
            // The formula for a long word: n! over the factorial of each repeat.
            [$word, $n, $repeats] = self::pick([['MISSISSIPPI', 11, [4, 4, 2]], ['TENNESSEE', 9, [4, 2, 2]], ['COMMITTEE', 9, [2, 2, 2]], ['BOOKKEEPER', 10, [3, 2, 2]], ['STATISTICS', 10, [3, 3, 2]], ['MATHEMATICS', 11, [2, 2, 2]], ['MILLIMETER', 10, [2, 2, 2, 2]], ['PINEAPPLE', 9, [3, 2]]]);
            $f = static fn(array $list, string $glue): string => implode($glue, array_map(static fn(int $c): string => "$c!", $list));
            $value = static function (array $list) use ($n): float {
                return self::fact($n) / array_product(array_map(static fn(int $c): int => self::fact($c), $list));
            };
            $short = array_slice($repeats, 0, -1);
            return self::choices('formula for repeated letters', "Which expression gives the number of different arrangements of the letters of $word?", "$n!/(" . $f($repeats, '·') . ')', $value($repeats), [
                ["$n!", (float)self::fact($n)], ["$n!/(" . $f($repeats, ' + ') . ')', self::fact($n) / array_sum(array_map(static fn(int $c): int => self::fact($c), $repeats))],
                ["$n!/(" . implode('·', $repeats) . ')', self::fact($n) / array_product($repeats)], [count($short) === 1 ? "$n!/{$short[0]}!" : "$n!/(" . $f($short, '·') . ')', $value($short)],
                [$f($repeats, '·'), (float)array_product(array_map(static fn(int $c): int => self::fact($c), $repeats))], ["$n!/" . count($repeats) . '!', self::fact($n) / self::fact(count($repeats))],
                ["$n!/{$repeats[0]}!", $value([$repeats[0]])],
            ], ['word' => $word, 'rule' => 'formula']);
        }
        if ($kind === 9) {
            $n = self::r(4, 6);
            return self::whole('round table', ucfirst(self::word($n)) . ' people sit around a round table. Two seatings count as the same when one can be turned (rotated) into the other. How many different seatings are there?', self::fact($n - 1), ['circle' => $n]);
        }
        if ($kind <= 11) {
            $how = self::pick(['block', 'block', 'both blocks', 'alternate', 'alternate']);
            if ($how === 'alternate') {
                [$a, $b] = self::pick([[3, 3], [3, 2], [2, 2], [4, 3], [2, 1], [4, 4]]);
                return self::whole('alternating', "In how many ways can $a boys and $b girls stand in a row if boys and girls must alternate?", ($a === $b ? 2 : 1) * self::fact($a) * self::fact($b), ['shelf' => [$a, $b, $how]]);
            }
            [$a, $b] = [self::r(2, 4), self::r(2, 3)];
            $prompt = "$a different math books and $b different history books are put in a row on a shelf. In how many ways can this be done if "
                . ($how === 'block' ? 'the math books must all be next to each other?' : 'the books of each subject must be kept together?');
            return self::whole($how === 'block' ? 'a block' : 'two blocks', $prompt, $how === 'block' ? self::fact($a) * self::fact($b + 1) : 2 * self::fact($a) * self::fact($b), ['shelf' => [$a, $b, $how]]);
        }
        if ($kind === 12) {
            $r = self::pick([2, 2, 3]);
            $n = self::r($r + 2, $r === 2 ? 15 : 9);
            $value = self::nPr($n, $r);
            return self::whole("solve nP$r", 'Solve for n: ₙP' . self::low($r) . " = $value", $n, ['solve' => ['P', $r, $value]]);
        }
        return self::bank('ha2_permutations');
    }

    // ---- combinations ----------------------------------------------------------------------

    private static function gen_combinations(): ?array {
        $kind = self::r(1, 14);
        if ($kind === 1) {
            $n = self::r(5, 10);
            $r = self::r(2, min(4, $n - 2));
            return self::whole('nCr value', 'Evaluate ' . self::sym('C', $n, $r) . " (the number of combinations of $n things taken $r at a time).", self::nCr($n, $r), ['comb' => [$n, $r]]);
        }
        if ($kind === 2) {
            $n = self::r(10, 20);
            $r = $n - self::r(1, 3);
            return self::whole('nCr with a large r', 'Evaluate ' . self::sym('C', $n, $r) . '.', self::nCr($n, $n - $r), ['comb' => [$n, $r]]);
        }
        if ($kind === 3) {
            $n = self::r(9, 25);
            $r = self::r(2, intdiv($n - 1, 2));
            return self::whole('equal combinations', self::sym('C', $n, $r) . ' = ' . self::low($n) . "Cₓ and x ≠ $r. What is x?", $n - $r, ['equal' => [$n, $r]]);
        }
        if ($kind === 4) {
            $n = self::r(6, 11);
            $r = self::r(2, 4);
            $prompt = self::pick(["In how many ways can a committee of $r be chosen from $n people?", "A pizza shop has $n toppings. How many different pizzas with exactly $r different toppings can be ordered?", "A student must answer $r of the $n questions on a test. In how many ways can the questions be chosen?"]);
            return self::whole('choose r of n', $prompt, self::nCr($n, $r), ['comb' => [$n, $r]]);
        }
        if ($kind <= 8) {
            // A committee from men and women, with a condition.
            [$men, $women] = [self::r(3, 6), self::r(3, 5)];
            if ($kind === 5) {
                [$a, $b] = [self::r(1, min(3, $men - 1)), self::r(1, min(3, $women - 1))];
                return self::whole('some of each group', 'A committee of ' . ($a + $b) . " is chosen from $men men and $women women. How many committees have exactly $a " . ($a === 1 ? 'man' : 'men') . " and $b " . ($b === 1 ? 'woman' : 'women') . '?',
                    self::nCr($men, $a) * self::nCr($women, $b), ['committee' => [$men, $women, $a + $b, 'exactly', $b]]);
            }
            $size = self::r(2, 4);
            if ($kind === 6) {
                if ($men < $size) {
                    return null;
                }
                return self::whole('at least one', "A committee of $size is chosen from $men men and $women women. How many of the possible committees have at least one woman?",
                    self::nCr($men + $women, $size) - self::nCr($men, $size), ['committee' => [$men, $women, $size, 'at least', 1]]);
            }
            if ($kind === 7) {
                $at = self::r(1, 2) === 1 ? 'at least' : 'at most';
                $size = 3;
                $answer = $at === 'at least' ? self::nCr($women, 2) * $men + self::nCr($women, 3) : self::nCr($men, 3) + self::nCr($men, 2) * $women;
                return self::whole($at === 'at least' ? 'at least two' : 'at most one', "A committee of 3 is chosen from $men men and $women women. How many of the possible committees have " . ($at === 'at least' ? 'at least 2 women?' : 'at most 1 woman?'),
                    $answer, ['committee' => [$men, $women, 3, $at, $at === 'at least' ? 2 : 1]]);
            }
            $n = $men + $women;
            $how = self::pick(['in', 'out', 'not both', 'both']);
            $answer = ['in' => self::nCr($n - 1, $size - 1), 'out' => self::nCr($n - 1, $size), 'not both' => self::nCr($n, $size) - self::nCr($n - 2, $size - 2), 'both' => self::nCr($n - 2, $size - 2)][$how];
            $condition = ['in' => 'Ann must be on it', 'out' => 'Ann cannot be on it', 'not both' => 'Ann and Ben refuse to be on it together', 'both' => 'Ann and Ben must both be on it'][$how];
            return self::whole("a particular person: $how", "A committee of $size is chosen from $n people, Ann and Ben among them. How many committees are possible if $condition?", $answer, ['people' => [$n, $size, $how]]);
        }
        if ($kind <= 10) {
            $shape = self::pick(['handshakes', 'diagonals', 'diagonals', 'triangles', 'lines', 'games']);
            $n = self::r(5, 12);
            $prompt = ['handshakes' => "Each of $n people at a party shakes hands once with each of the others. How many handshakes are there?", 'diagonals' => "How many diagonals does a convex polygon with $n sides have?",
                'triangles' => "$n points lie on a circle. How many triangles have three of these points as their vertices?", 'lines' => "$n points are marked in a plane, no three of them on one line. How many lines pass through two of the points?",
                'games' => "$n teams are in a league, and each team plays each of the others once. How many games are played?"][$shape];
            $answer = ['handshakes' => self::nCr($n, 2), 'diagonals' => intdiv($n * ($n - 3), 2), 'triangles' => self::nCr($n, 3), 'lines' => self::nCr($n, 2), 'games' => self::nCr($n, 2)][$shape];
            return self::whole($shape, $prompt, $answer, ['shape' => [$shape, $n]]);
        }
        if ($kind === 11) {
            if (self::r(1, 2) === 1) {
                [$n, $r] = [self::r(5, 8), self::r(2, 3)];
                return self::whole('choose, then arrange', "$r of $n different books are chosen and then put in a row on a shelf. How many different rows are possible?", self::nCr($n, $r) * self::fact($r), ['arranged' => [$n, 0, $r, 0]]);
            }
            [$men, $women] = [self::r(3, 4), self::r(3, 4)];
            return self::whole('choose from each, then arrange', "2 of $men men and 2 of $women women are chosen, and the four of them then stand in a row. How many different rows are possible?",
                self::nCr($men, 2) * self::nCr($women, 2) * 24, ['arranged' => [$men, $women, 4, 2]]);
        }
        if ($kind === 12) {
            $r = self::pick([2, 2, 3]);
            $n = self::r($r + 3, $r === 2 ? 16 : 10);
            $value = self::nCr($n, $r);
            return self::whole("solve nC$r", 'Solve for n: ₙC' . self::low($r) . " = $value", $n, ['solve' => ['C', $r, $value]]);
        }
        // Small counts with cards.
        [$size, $how, $what, $answer] = self::pick([
            [2, 'same rank', 'are a pair (two cards of the same rank)', 78], [2, 'same suit', 'have both cards of the same suit', 312], [2, 'faces', 'have two face cards', 66], [2, 'hearts', 'have two hearts', 78],
            [2, 'aces', 'have two aces', 6], [2, 'colours', 'have one red card and one black card', 676], [2, 'ace king', 'have one ace and one king', 16], [3, 'same rank', 'are three of a kind (three cards of the same rank)', 52],
            [3, 'aces', 'have three aces', 4], [3, 'hearts', 'have three hearts', 286], [3, 'faces', 'have three face cards', 220], [3, 'kings queen', 'have two kings and one queen', 24],
        ]);
        return self::whole("cards: $how, $size", self::DECK . "\nHow many different hands of $size cards (the order of the cards does not matter) $what?", $answer, ['hand' => [$size, $how]]);
    }

    // ---- the rules of probability -----------------------------------------------------------

    /** What a card can be: [its suits, its ranks (1 = ace, 11-13 = J, Q, K), how it is said]. */
    private const CARDS = [
        'heart' => [['H'], [], 'a heart'], 'spade' => [['S'], [], 'a spade'], 'club' => [['C'], [], 'a club'], 'diamond' => [['D'], [], 'a diamond'],
        'red' => [['H', 'D'], [], 'a red card'], 'black' => [['C', 'S'], [], 'a black card'],
        'face' => [[], [11, 12, 13], 'a face card'], 'ace' => [[], [1], 'an ace'], 'king' => [[], [13], 'a king'], 'queen' => [[], [12], 'a queen'], 'seven' => [[], [7], 'a 7'], 'ten' => [[], [10], 'a 10'],
    ];

    /** How many cards are both $a and $b (keys of CARDS); with one key, how many are $a. */
    private static function cardsBoth(string $a, ?string $b = null): int {
        [$sa, $ra] = self::CARDS[$a];
        [$sb, $rb] = $b === null ? [[], []] : self::CARDS[$b];
        $suits = $sa === [] ? ($sb === [] ? 4 : count($sb)) : ($sb === [] ? count($sa) : count(array_intersect($sa, $sb)));
        $ranks = $ra === [] ? ($rb === [] ? 13 : count($rb)) : ($rb === [] ? count($ra) : count(array_intersect($ra, $rb)));
        return $suits * $ranks;
    }

    private static function gen_probability(): ?array {
        $kind = self::r(1, 16);
        if ($kind <= 3) {
            $ways = static fn(int $s): int => $s < 2 || $s > 12 ? 0 : 6 - abs(7 - $s);
            $event = self::pick(['sum', 'sum', 'sum at least', 'sum less than', 'doubles', 'sum or doubles', 'sum or doubles', 'at least one', 'different', 'product even']);
            $s = ['sum' => self::r(2, 12), 'sum at least' => self::r(8, 11), 'sum less than' => self::r(4, 6), 'sum or doubles' => self::r(4, 10), 'at least one' => self::r(1, 6)][$event] ?? 0;
            $count = ['sum' => $ways($s), 'sum at least' => array_sum(array_map($ways, range($s, 12))), 'sum less than' => array_sum(array_map($ways, range(2, $s - 1))), 'doubles' => 6,
                'sum or doubles' => $ways($s) + 6 - ($s % 2 === 0 ? 1 : 0), 'at least one' => 11, 'different' => 30, 'product even' => 27][$event];
            $what = ['sum' => "the sum is $s", 'sum at least' => "the sum is at least $s", 'sum less than' => "the sum is less than $s", 'doubles' => 'both dice show the same number',
                'sum or doubles' => "the sum is $s or both dice show the same number", 'at least one' => "at least one of the dice shows a $s", 'different' => 'the two dice show different numbers', 'product even' => 'the product of the two numbers is even'][$event];
            return self::prob("two dice: $event", "Two fair dice are rolled. What is the probability that $what?", $count, 36, ['dice' => [$event, $s]]);
        }
        if ($kind <= 6) {
            $op = self::pick(['or', 'or', 'or', 'not', 'and', 'nor']);
            [$a, $b] = self::distinctKeys(array_keys(self::CARDS));
            [$na, $nb, $both] = [self::cardsBoth($a), self::cardsBoth($b), self::cardsBoth($a, $b)];
            [$ta, $tb] = [self::CARDS[$a][2], self::CARDS[$b][2]];
            if ($op === 'not') {
                return self::prob('one card: not', self::DECK . "\nOne card is drawn at random. What is the probability that it is NOT $ta?", 52 - $na, 52, ['card' => ['not', $a, $a]]);
            }
            if ($both === $na || $both === $nb) {
                return null;                // a heart or a red card: one is inside the other
            }
            if ($op === 'and') {
                if ($both === 0) {
                    return null;
                }
                return self::prob('one card: both', self::DECK . "\nOne card is drawn at random. What is the probability that it is both $ta and $tb?", $both, 52, ['card' => ['and', $a, $b]]);
            }
            if ($op === 'nor') {
                return self::prob('one card: neither', self::DECK . "\nOne card is drawn at random. What is the probability that it is neither $ta nor $tb?", 52 - ($na + $nb - $both), 52, ['card' => ['nor', $a, $b]]);
            }
            return self::prob($both === 0 ? 'one card: or, mutually exclusive' : 'one card: or, overlapping', self::DECK . "\nOne card is drawn at random. What is the probability that it is $ta or $tb?", $na + $nb - $both, 52, ['card' => ['or', $a, $b]]);
        }
        if ($kind <= 8) {
            [$red, $blue] = [self::r(2, 6), self::r(2, 6)];
            $replace = self::r(1, 3) === 1;
            $event = self::pick(['both red', 'both red', 'different', 'same', 'red then blue', 'at least one red']);
            $n = $red + $blue;
            $den = $replace ? $n * $n : $n * ($n - 1);
            [$rr, $bb] = $replace ? [$red * $red, $blue * $blue] : [$red * ($red - 1), $blue * ($blue - 1)];
            $num = ['both red' => $rr, 'different' => 2 * $red * $blue, 'same' => $rr + $bb, 'red then blue' => $red * $blue, 'at least one red' => $den - $bb][$event];
            $what = ['both red' => 'both marbles are red', 'different' => 'the two marbles have different colors', 'same' => 'the two marbles have the same color',
                'red then blue' => 'the first marble is red and the second is blue', 'at least one red' => 'at least one of the two marbles is red'][$event];
            return self::prob("two marbles, $event, " . ($replace ? 'with replacement' : 'without replacement'), "A bag holds $red red and $blue blue marbles. One marble is drawn at random and "
                . ($replace ? 'put back' : 'NOT put back') . ", and then a second marble is drawn. What is the probability that $what?", $num, $den, ['marbles' => [$red, $blue, $replace, $event]]);
        }
        if ($kind <= 10) {
            $rule = self::pick(['find or', 'find and', 'exclusive', 'independent and', 'independent or']);
            if ($rule === 'independent and' || $rule === 'independent or') {
                [$a, $da] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [2, 5], [3, 5], [1, 5]]);
                [$b, $db] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [2, 5], [1, 6]]);
                $and = $rule === 'independent and';
                return self::prob($rule, 'A and B are independent events with P(A) = ' . self::frac($a, $da) . ' and P(B) = ' . self::frac($b, $db) . '. What is ' . ($and ? 'P(A and B)?' : 'P(A or B)?'),
                    $and ? $a * $b : $a * $db + $b * $da - $a * $b, $da * $db, ['rule' => $rule]);
            }
            $d = self::pick([8, 10, 12, 15, 20]);
            [$a, $b] = [self::r(2, $d - 3), self::r(2, $d - 3)];
            if ($rule === 'exclusive') {
                return self::prob('mutually exclusive', 'A and B are mutually exclusive events (they cannot both happen) with P(A) = ' . self::frac($a, $d) . ' and P(B) = ' . self::frac($b, $d) . '. What is P(A or B)?', $a + $b, $d, ['rule' => $rule]);
            }
            $c = self::r(1, min($a, $b) - 1);
            $or = $a + $b - $c;
            if ($or >= $d) {
                return null;
            }
            if ($rule === 'find or') {
                return self::prob('addition rule: find P(A or B)', 'P(A) = ' . self::frac($a, $d) . ', P(B) = ' . self::frac($b, $d) . ' and P(A and B) = ' . self::frac($c, $d) . '. What is P(A or B)?', $or, $d, ['rule' => $rule]);
            }
            return self::prob('addition rule: find P(A and B)', 'P(A) = ' . self::frac($a, $d) . ', P(B) = ' . self::frac($b, $d) . ' and P(A or B) = ' . self::frac($or, $d) . '. What is P(A and B)?', $c, $d, ['rule' => $rule]);
        }
        if ($kind === 11) {
            [$a, $da] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [2, 5], [3, 5]]);
            [$b, $db] = self::pick([[1, 2], [1, 3], [2, 3], [1, 4], [3, 4], [1, 5], [4, 5]]);
            $event = self::pick(['both', 'exactly one', 'exactly one', 'at least one', 'neither']);
            $num = ['both' => $a * $b, 'exactly one' => $a * ($db - $b) + ($da - $a) * $b, 'at least one' => $da * $db - ($da - $a) * ($db - $b), 'neither' => ($da - $a) * ($db - $b)][$event];
            $what = ['both' => 'both of them solve it', 'exactly one' => 'exactly one of them solves it', 'at least one' => 'at least one of them solves it', 'neither' => 'neither of them solves it'][$event];
            return self::prob("two independent people: $event", 'Ann solves a certain puzzle with probability ' . self::frac($a, $da) . ' and Ben with probability ' . self::frac($b, $db) . ", independently of each other. What is the probability that $what?",
                $num, $da * $db, ['two' => [[$a, $da], [$b, $db]], 'event' => $event]);
        }
        if ($kind <= 13) {
            // Several drawn at once: combinations on top and bottom.
            [$red, $blue, $size] = [self::r(3, 6), self::r(2, 5), self::r(2, 3)];
            $j = self::r(max(0, $size - $blue), min($size, $red));
            $people = self::r(1, 2) === 1;
            $prompt = $people
                ? "A committee of $size is chosen at random from $blue men and $red women. What is the probability that it has exactly $j " . ($j === 1 ? 'woman' : 'women') . '?'
                : "A bag holds $red red and $blue blue marbles. " . ucfirst(self::word($size)) . " marbles are drawn at random, all at once. What is the probability that exactly $j of them " . ($j === 1 ? 'is' : 'are') . ' red?';
            return self::prob($people ? 'a committee by combinations' : 'drawn at once by combinations', $prompt, self::nCr($red, $j) * self::nCr($blue, $size - $j), self::nCr($red + $blue, $size), ['subset' => [$red, $blue, $size, $j]]);
        }
        if ($kind <= 15) {
            if (self::r(1, 2) === 1) {
                $n = self::r(2, 5);
                $what = self::pick(['at least one', 'at least one', 'all the same']);
                return self::prob("coins: $what", "A fair coin is tossed $n times. What is the probability " . ($what === 'at least one' ? 'of at least one head?' : 'that all the tosses come out the same?'),
                    $what === 'at least one' ? 2 ** $n - 1 : 2, 2 ** $n, ['repeat' => ['coin', $n, $what]]);
            }
            $n = self::r(2, 3);
            $face = self::r(1, 6);
            return self::prob('dice: at least one', "A fair die is rolled $n times. What is the probability that a $face comes up at least once?", 6 ** $n - 5 ** $n, 6 ** $n, ['repeat' => ['die', $n, $face]]);
        }
        [$a, $b] = [self::r(1, 7), self::r(1, 7)];
        if (self::gcd($a, $b) !== 1) {
            return null;
        }
        $for = self::r(1, 2) === 1;
        return self::prob($for ? 'odds in favor' : 'odds against', 'The odds ' . ($for ? 'in favor of' : 'against') . " an event are $a to $b: that is, the probability that it " . ($for ? 'happens' : 'does NOT happen') . ' and the probability that it '
            . ($for ? 'does not' : 'does') . " are in the ratio $a : $b. What is the probability that the event happens?", $for ? $a : $b, $a + $b, ['odds' => [$a, $b, $for]]);
    }

    /** Two different items of a list. */
    private static function distinctKeys(array $items): array {
        return array_slice(self::shuffled($items), 0, 2);
    }

    // ---- binomial probability ---------------------------------------------------------------

    private static function gen_binomial_probability(): ?array {
        $story = self::pick(['coin', 'coin', 'six', 'high', 'shooter', 'shooter', 'guesser']);
        [$a, $b] = ['coin' => [1, 2], 'six' => [1, 6], 'high' => [1, 3], 'guesser' => [1, 4]][$story] ?? self::pick([[2, 3], [3, 4], [1, 4], [3, 5], [2, 5], [1, 3], [4, 5]]);
        $n = self::r($story === 'six' ? 2 : 3, ['coin' => 6, 'six' => 4, 'high' => 5, 'guesser' => 5][$story] ?? ($b === 5 ? 4 : 5));
        $setting = ['coin' => "A fair coin is tossed $n times.", 'six' => "A fair die is rolled $n times.", 'high' => "A fair die is rolled $n times.",
            'shooter' => 'A basketball player makes each free throw with probability ' . self::frac($a, $b) . ", independently of the others. She takes $n free throws.",
            'guesser' => "A quiz has $n multiple-choice questions, each with 4 choices of which exactly one is right. A student guesses every answer at random."][$story];
        $said = static function (string $how, int $r) use ($story): string {
            return ['coin' => "of $how $r " . ($r === 1 ? 'head' : 'heads'), 'six' => "of $how $r " . ($r === 1 ? 'six' : 'sixes'), 'high' => "that a 5 or a 6 comes up on $how $r of the rolls",
                'shooter' => "that she makes $how $r of them", 'guesser' => "that the student gets $how $r right"][$story];
        };
        $term = static fn(int $i): int => self::nCr($n, $i) * $a ** $i * ($b - $a) ** ($n - $i);
        $den = $b ** $n;
        $given = ['trials' => $n, 'p' => [$a, $b], 'story' => $story];
        $kind = self::r(1, 10);
        if ($kind <= 4) {
            $r = self::r(1, $n - 1);
            return self::prob("exactly r: $story", "$setting What is the probability " . $said('exactly', $r) . '?', $term($r), $den, $given + ['event' => 'exactly', 'r' => $r]);
        }
        if ($kind <= 6) {
            $least = self::r(1, 2) === 1;
            $r = $least ? self::pick([1, 2, $n - 1]) : self::pick([1, 1, $n - 1]);
            if ($r < 1 || $r > $n - 1) {
                return null;
            }
            $num = array_sum(array_map($term, $least ? range($r, $n) : range(0, $r)));
            return self::prob($least ? ($r === 1 ? 'at least one' : 'at least r') : 'at most r', "$setting What is the probability " . $said($least ? 'at least' : 'at most', $r) . '?', $num, $den, $given + ['event' => $least ? 'at least' : 'at most', 'r' => $r]);
        }
        if ($kind <= 8) {
            // The structure of the formula.
            if ($story === 'coin') {
                return null;
            }
            $r = self::r(1, $n - 1);
            [$p, $q] = ['(' . self::frac($a, $b) . ')', '(' . self::frac($b - $a, $b) . ')'];
            [$pv, $qv, $c] = [$a / $b, ($b - $a) / $b, self::nCr($n, $r)];
            $C = self::sym('C', $n, $r);
            $key = static fn(float $v): string => sprintf('%.9f', $v);
            return self::choices('which expression', "$setting Which expression gives the probability " . $said('exactly', $r) . '?', "$C · " . self::pw($p, $r) . ' · ' . self::pw($q, $n - $r), $key($c * $pv ** $r * $qv ** ($n - $r)), [
                [self::pw($p, $r) . ' · ' . self::pw($q, $n - $r), $key($pv ** $r * $qv ** ($n - $r))],
                ["$C · " . self::pw($p, $n - $r) . ' · ' . self::pw($q, $r), $key($c * $pv ** ($n - $r) * $qv ** $r)],
                ["$C · " . self::pw($p, $r), $key($c * $pv ** $r)],
                [self::sym('P', $n, $r) . ' · ' . self::pw($p, $r) . ' · ' . self::pw($q, $n - $r), $key(self::nPr($n, $r) * $pv ** $r * $qv ** ($n - $r))],
                ["$C · " . self::pw($p, $r) . ' · ' . self::pw($q, $n), $key($c * $pv ** $r * $qv ** $n)],
                [self::pw($p, $r), $key($pv ** $r)],
                ["$r · " . self::pw($p, $r) . ' · ' . self::pw($q, $n - $r), $key($r * $pv ** $r * $qv ** ($n - $r))],
            ], $given + ['event' => 'exactly', 'r' => $r, 'formula' => true]);
        }
        // The most likely number of successes: the whole part of (n + 1)p, when that is not a whole number.
        if (($n + 1) * $a % $b === 0) {
            return null;
        }
        $what = ['coin' => 'heads', 'six' => 'sixes', 'high' => 'rolls that show a 5 or a 6', 'shooter' => 'free throws that she makes', 'guesser' => 'answers that the student gets right'][$story];
        return self::whole('most likely number', "$setting What is the most likely number of $what?", intdiv(($n + 1) * $a, $b), $given + ['event' => 'most likely']);
    }

    // ---- the Binomial Theorem ----------------------------------------------------------------

    /** c·xⁱ·yʲ written: "40x³y²", "−x⁵", "16", and "2/x" when i is negative. */
    private static function mono(int $c, int $i, int $j = 0): string {
        if ($i < 0) {
            return self::m($c) . '/' . self::pw('x', -$i);
        }
        $letters = self::pw('x', $i) . self::pw('y', $j);
        return $letters === '' ? self::m($c) : self::coef($c) . $letters;
    }

    /** "(2x − 3y)", "(x² + 2/x)" from its two terms [c, i, j]. */
    private static function binomial(array $terms): string {
        [[$c1, $i1, $j1], [$c2, $i2, $j2]] = $terms;
        return '(' . self::mono($c1, $i1, $j1) . ($c2 < 0 ? ' − ' : ' + ') . self::mono(abs($c2), $i2, $j2) . ')';
    }

    /** Term number $k (from 0) of the binomial to the power $n: [c, i, j]. */
    private static function termOf(array $terms, int $n, int $k): array {
        [[$c1, $i1, $j1], [$c2, $i2, $j2]] = $terms;
        return [self::nCr($n, $k) * $c1 ** ($n - $k) * $c2 ** $k, ($n - $k) * $i1 + $k * $i2, ($n - $k) * $j1 + $k * $j2];
    }

    private static function gen_binomial_theorem(): ?array {
        $kind = self::r(1, 14);
        if ($kind === 1) {
            $n = self::r(5, 9);
            $at = self::r(3, intdiv($n, 2) + 2);
            return self::whole('an entry of Pascal\'s triangle', "One row of Pascal's triangle begins 1, $n, ... What is the " . self::ordinal($at) . ' number of that row?', self::nCr($n, $at - 1), ['pascal' => [$n, $at]]);
        }
        if ($kind === 2) {
            $n = self::r(4, 10);
            return self::whole('the sum of a row', self::r(1, 2) === 1 ? "One row of Pascal's triangle begins 1, $n, ... What is the sum of all the numbers in that row?"
                : 'Evaluate ' . self::sym('C', $n, 0) . ' + ' . self::sym('C', $n, 1) . ' + ' . self::sym('C', $n, 2) . ' + ... + ' . self::sym('C', $n, $n) . " (all of them, from 0 to $n).", 2 ** $n, ['pascal' => [$n, 0]]);
        }
        if ($kind === 3) {
            $n = self::r(4, 7);
            $row = array_map(static fn(int $k): int => self::nCr($n, $k), range(0, $n));
            $changed = static function (int $at, int $by) use ($row, $n): string {
                $copy = $row;
                $copy[$at] += $by;
                $copy[$n - $at] = $copy[$at];
                return self::listed($copy);
            };
            $wrong = [$changed(2, 1), $changed(2, -1), $changed(2, $n), self::listed(array_map(static fn(int $k): int => $k === 0 || $k === $n ? 1 : $n * min($k, $n - $k), range(0, $n))),
                self::listed(array_map(static fn(int $k): int => self::nCr($n + 1, $k), range(0, $n + 1))), self::listed(array_map(static fn(int $k): int => $n ** min($k, $n - $k), range(0, $n)))];
            if ($n >= 6) {
                $wrong[] = $changed(3, 1);
                $wrong[] = $changed(3, -2);
            }
            return self::mc('a row of Pascal\'s triangle', "Which is the row of Pascal's triangle that gives the coefficients of (a + b)" . self::pw('', $n) . '?', self::listed($row), $wrong, ['pascal' => [$n, -1]]);
        }
        // A binomial to a power.
        $b = self::nz(-3, 3);
        $shape = $kind <= 10 ? self::pick(['xy', 'xy', 'x', 'x', 'square']) : ($kind <= 12 ? self::pick(['over', 'over', 'square over']) : self::pick(['xy', 'x', 'square', 'over']));
        $terms = ['xy' => [[self::r(1, 3), 1, 0], [$b, 0, 1]], 'x' => [[self::r(1, 3), 1, 0], [$b, 0, 0]], 'square' => [[1, 2, 0], [$b, 0, 0]], 'over' => [[1, 1, 0], [$b, -1, 0]], 'square over' => [[1, 2, 0], [$b, -1, 0]]][$shape];
        $n = self::r(3, 6);
        if (self::gcd($terms[0][0], $b) !== 1) {
            return null;
        }
        $text = self::binomial($terms);
        $given = ['binomial' => $terms, 'text' => $text, 'n' => $n];
        if ($kind <= 5) {
            $k = self::r(1, $n - 1);
            [$c, $i, $j] = self::termOf($terms, $n, $k);
            if (abs($c) > 6000) {
                return null;
            }
            return self::whole($terms[0][0] === 1 && abs($b) === 1 ? 'a coefficient that is nCr' : "a coefficient, $shape", "In the expansion of $text" . self::pw('', $n) . ', what is the coefficient of ' . self::mono(1, $i, $j) . '?', $c, $given + ['ask' => 'coefficient', 'power' => [$i, $j]]);
        }
        if ($kind <= 9) {
            // The r-th term, or the middle one.
            $middle = $kind >= 8;
            if ($middle) {
                $n = self::pick([4, 6]);
                $given['n'] = $n;
            }
            $at = $middle ? intdiv($n, 2) + 1 : self::r(2, $n);          // counted from 1
            $right = self::termOf($terms, $n, $at - 1);
            $options = [];
            foreach ([self::termOf($terms, $n, min($n, $at)), self::termOf($terms, $n, max(0, $at - 2))] as $t) {
                $options[] = $t;                                        // counted from the wrong end of r
            }
            [$c, $i, $j] = $right;
            $options[] = [-$c, $i, $j];
            $options[] = [self::nCr($n, $at - 1), $i, $j];                                               // the numbers inside the brackets not raised
            $options[] = [intdiv($c, self::nCr($n, $at - 1)), $i, $j];                                   // no binomial coefficient
            $options[] = [self::nCr($n, $at - 1) * $terms[0][0] * $terms[1][0], $i, $j];                 // the numbers not raised to their powers
            $options[] = [self::nCr($n, $at - 1) * $terms[0][0] ** ($at - 1) * $terms[1][0] ** ($n - $at + 1), $i, $j];      // the powers exchanged
            $options[] = [$c * 2, $i, $j];
            if (max(array_map(static fn(array $t): int => abs($t[0]), [$right, ...$options])) > 20000) {
                return null;
            }
            $ask = $middle ? 'what is the middle term' : 'what is the ' . self::ordinal($at) . ' term';
            return self::choices(($middle ? 'the middle term' : 'the r-th term') . ", $shape", "In the expansion of $text" . self::pw('', $n) . ", written in descending powers of x, $ask?", self::mono($c, $i, $j), $right,
                array_map(static fn(array $t): array => [self::mono(...$t), $t], $options), $given + ['ask' => 'term', 'at' => $at]);
        }
        if ($kind === 10) {
            $n = self::r(4, 15);
            return self::whole('the number of terms', "How many terms does the expansion of $text" . self::pw('', $n) . ' have, once like terms are combined?', $n + 1, ['n' => $n] + $given + ['ask' => 'count']);
        }
        if ($kind <= 12) {
            // A power of x that has to be found first: (x + b/x)ⁿ and (x² + b/x)ⁿ.
            $step = $terms[0][1] + 1;
            $constant = $kind === 11;
            if ($constant) {
                $n = $shape === 'over' ? self::pick([4, 6]) : self::pick([3, 6]);
                $k = intdiv($n * $terms[0][1], $step);
            } else {
                $k = self::r(0, $n);
            }
            [$c, $i] = self::termOf($terms, $n, $k);
            if (abs($c) > 6000 || (!$constant && $i === 0) || $i < 0 || $k === 0) {
                return null;
            }
            $given['n'] = $n;
            return self::whole($constant ? "the constant term, $shape" : "the term with a given power, $shape", "In the expansion of $text" . self::pw('', $n) . ', what is ' . ($constant ? 'the constant term (the term without x)?' : 'the coefficient of the term that contains ' . self::pw('x', $i) . '?'),
                $c, $given + ['ask' => 'coefficient', 'power' => [$i, 0]]);
        }
        if ($shape === 'over') {
            return null;
        }
        return self::whole('the sum of the coefficients', "What is the sum of all the coefficients in the expansion of $text" . self::pw('', $n) . '?' . ($shape === 'xy' ? '' : ' (The constant term counts as a coefficient.)'), ($terms[0][0] + $terms[1][0]) ** $n, $given + ['ask' => 'sum']);
    }

    // ---- sigma notation ----------------------------------------------------------------------

    /** "Σ (3k − 2) for k = 4 to 9". */
    private static function sigma(string $term, int $from, int $to): string {
        return "Σ $term for k = " . self::m($from) . ' to ' . self::m($to);
    }

    /** A sum as an answer to choose: [how it is written, its terms without the zeros]. */
    private static function sumOption(string $term, callable $f, int $from, int $to): array {
        $terms = [];
        for ($k = $from; $k <= $to; $k++) {
            $value = (float)$f($k);
            if (abs($value) > 1e-12) {
                $terms[] = sprintf('%.6f', $value);
            }
        }
        return [self::sigma($term, $from, $to), $terms];
    }

    private static function gen_sigma(): ?array {
        $kind = self::r(1, 16);
        $from = self::pick([0, 2, 3, 4, 5]);
        if ($kind <= 2) {
            [$c, $d] = [self::nz(-3, 5), self::r(-6, 6)];
            $to = $from + self::r(4, 9);
            $count = $to - $from + 1;
            $term = $d === 0 ? ($c === 1 ? 'k' : self::coef($c) . 'k') : '(' . self::poly([$c, $d], 'k') . ')';
            return self::whole('a linear term', 'Evaluate: ' . self::sigma($term, $from, $to), intdiv($c * ($from + $to) * $count, 2) + $d * $count, ['sigma' => true]);
        }
        if ($kind === 3) {
            $to = $from + self::r(3, 5);
            $squares = static fn(int $n): int => $n < 0 ? 0 : intdiv($n * ($n + 1) * (2 * $n + 1), 6);
            $firsts = static fn(int $n): int => $n < 0 ? 0 : intdiv($n * ($n + 1), 2);
            [$s2, $s1, $count] = [$squares($to) - $squares($from - 1), $firsts($to) - $firsts($from - 1), $to - $from + 1];
            $d = self::r(1, 5);
            [$term, $answer] = self::pick([['k²', $s2], ["(k² + $d)", $s2 + $d * $count], ["(k² − $d)", $s2 - $d * $count], ['k(k + 1)', $s2 + $s1], ['(k² − k)', $s2 - $s1], ['2k²', 2 * $s2]]);
            return self::whole('a quadratic term', 'Evaluate: ' . self::sigma($term, $from, $to), $answer, ['sigma' => true]);
        }
        if ($kind === 4) {
            $to = $from + self::r(3, 7);
            $squared = self::r(1, 3) === 1;
            $answer = 0;
            for ($k = $from; $k <= $to; $k++) {
                $answer += ($k % 2 === 0 ? 1 : -1) * ($squared ? $k * $k : $k);
            }
            return self::whole('alternating signs', 'Evaluate: ' . self::sigma('(−1)ᵏ·' . ($squared ? 'k²' : 'k'), $from, $to), $answer, ['sigma' => true]);
        }
        if ($kind === 5) {
            $c = self::r(2, 9);
            $to = $from + self::r(5, 12);
            return self::whole('a constant term', 'Evaluate: ' . self::sigma((string)$c, $from, $to), $c * ($to - $from + 1), ['sigma' => true]);
        }
        if ($kind === 6) {
            $to = $from + self::r(6, 20);
            $term = self::pick(['k²', '(2k + 1)', '3k', 'k(k + 1)']);
            return self::whole('the number of terms', 'How many terms are added in ' . self::sigma($term, $from, $to) . '?', $to - $from + 1, ['sigma' => 'count']);
        }
        if ($kind <= 9) {
            // Sums over a small set of data.
            $n = self::r(3, 5);
            $x = array_map(static fn(): int => self::r(1, 9), range(1, $n));
            $f = array_map(static fn(): int => self::r(1, 5), range(1, $n));
            $what = self::pick(['squares', 'squares', 'square of the sum', 'square of the sum', 'deviations', 'weighted', 'shifted', 'scaled']);
            $c = self::r(2, 5);
            $data = implode(', ', array_map(static fn(int $i): string => 'x' . self::low($i + 1) . ' = ' . $x[$i], range(0, $n - 1)));
            if ($what === 'weighted') {
                $data .= ' and ' . implode(', ', array_map(static fn(int $i): string => 'f' . self::low($i + 1) . ' = ' . $f[$i], range(0, $n - 1)));
            }
            $expression = ['squares' => 'Σ xᵢ²', 'square of the sum' => '(Σ xᵢ)²', 'deviations' => 'Σ (xᵢ − x̄), where x̄ is the mean of the values', 'weighted' => 'Σ xᵢfᵢ', 'shifted' => "Σ (xᵢ − $c)", 'scaled' => "Σ ({$c}xᵢ + 1)"][$what];
            $answer = ['squares' => array_sum(array_map(static fn(int $v): int => $v * $v, $x)), 'square of the sum' => array_sum($x) ** 2, 'deviations' => 0,
                'weighted' => array_sum(array_map(static fn(int $v, int $w): int => $v * $w, $x, $f)), 'shifted' => array_sum($x) - $n * $c, 'scaled' => $c * array_sum($x) + $n][$what];
            return self::whole("data: $what", "Given $data, evaluate $expression. (Every sum is for i = 1 to $n.)", $answer, ['data' => $what, 'c' => $c]);
        }
        if ($kind <= 12) {
            // A sum written out, to be written with Σ.
            $series = self::pick(['multiples', 'squares', 'odd', 'fractions', 'alternating', 'alternating', 'powers']);
            $o = static fn(string $term, callable $f, int $a, int $b): array => self::sumOption($term, $f, $a, $b);
            if ($series === 'multiples') {
                [$c, $n] = [self::r(2, 7), self::r(8, 20)];
                $f = static fn(int $k): int => $c * $k;
                $options = [$o("{$c}k", $f, 1, $n), $o("{$c}k", $f, 1, $c * $n), $o("{$c}k", $f, 0, $n - 1), $o("(k + $c)", static fn(int $k): int => $k + $c, 1, $n), $o('k', static fn(int $k): int => $k, $c, $c * $n),
                    $o("{$c}ᵏ", static fn(int $k): float => (float)$c ** $k, 1, $n), $o("{$c}k", $f, $c, $c * $n)];
            } elseif ($series === 'squares') {
                $n = self::r(6, 12);
                $f = static fn(int $k): int => $k * $k;
                $options = [$o('k²', $f, 1, $n), $o('k²', $f, 1, $n * $n), $o('2k', static fn(int $k): int => 2 * $k, 1, $n), $o('2ᵏ', static fn(int $k): int => 2 ** $k, 0, $n), $o('(2k − 1)', static fn(int $k): int => 2 * $k - 1, 1, $n),
                    $o('k²', $f, 1, $n - 1), $o('(k + 1)²', static fn(int $k): int => ($k + 1) ** 2, 1, $n), $o('(k + 3)', static fn(int $k): int => $k + 3, 1, $n)];
            } elseif ($series === 'odd') {
                $n = self::r(6, 15);
                $f = static fn(int $k): int => 2 * $k - 1;
                $g = static fn(int $k): int => 2 * $k + 1;
                $options = [$o('(2k − 1)', $f, 1, $n), $o('(2k + 1)', $g, 1, $n), $o('(2k − 1)', $f, 1, 2 * $n - 1), $o('(2k − 1)', $f, 0, $n - 1), $o('k', static fn(int $k): int => $k, 1, 2 * $n - 1),
                    $o('(k + 2)', static fn(int $k): int => $k + 2, 1, $n), $o('(2k + 1)', $g, 0, $n), $o('2k', static fn(int $k): int => 2 * $k, 1, $n)];
            } elseif ($series === 'fractions') {
                $n = self::r(6, 12);
                $f = static fn(int $k): float => $k / ($k + 1);
                $options = [$o('k/(k + 1)', $f, 1, $n), $o('(k + 1)/k', static fn(int $k): float => ($k + 1) / $k, 1, $n), $o('k/(k + 1)', $f, 1, $n + 1), $o('k/(k + 1)', $f, 2, $n + 1),
                    $o('1/(k + 1)', static fn(int $k): float => 1 / ($k + 1), 1, $n), $o('(k − 1)/k', static fn(int $k): float => ($k - 1) / $k, 1, $n), $o('k/(k + 1)', $f, 1, $n - 1)];
            } elseif ($series === 'alternating') {
                $n = self::r(6, 12);
                $plusFirst = self::r(1, 2) === 1;
                $plus = static fn(int $k): int => ($k % 2 === 1 ? 1 : -1) * $k;
                $minus = static fn(int $k): int => ($k % 2 === 1 ? -1 : 1) * $k;
                $options = [$o('(−1)ᵏ⁺¹·k', $plus, 1, $n), $o('(−1)ᵏ·k', $minus, 1, $n), $o('(−k)', static fn(int $k): int => -$k, 1, $n), $o('(−1)ᵏ⁺¹·k', $plus, 1, $n + 1), $o('(−1)ᵏ·k', $minus, 1, $n + 1),
                    $o('(−1)ᵏ·(k + 1)', static fn(int $k): int => ($k % 2 === 0 ? 1 : -1) * ($k + 1), 1, $n), $o('k', static fn(int $k): int => $k, 1, $n), $o('(−1)ᵏ⁺¹·k', $plus, 0, $n - 1)];
                if (!$plusFirst) {
                    [$options[0], $options[1]] = [$options[1], $options[0]];
                }
            } else {
                $n = self::r(5, 8);
                $f = static fn(int $k): int => 2 ** $k;
                $options = [$o('2ᵏ', $f, 1, $n), $o('2k', static fn(int $k): int => 2 * $k, 1, $n), $o('k²', static fn(int $k): int => $k * $k, 1, $n), $o('2ᵏ', $f, 0, $n), $o('2ᵏ', $f, 1, 2 * $n),
                    $o('2ᵏ⁺¹', static fn(int $k): int => 2 ** ($k + 1), 1, $n), $o('2k', static fn(int $k): int => 2 * $k, 1, 2 ** ($n - 1)), $o('2ᵏ', $f, 2, $n)];
            }
            [$right, $terms] = array_shift($options);
            $shown = $series === 'alternating' ? 4 : 3;
            $write = static function (string $t): string {
                $v = (float)$t;
                $whole = abs($v - round($v)) < 1e-9;
                $k = $whole ? 0 : (int)round(abs($v) / (1 - abs($v)));          // k/(k + 1)
                return $whole ? (string)(int)abs(round($v)) : "$k/" . ($k + 1);
            };
            $line = '';
            foreach ([...array_slice($terms, 0, $shown), '...', $terms[count($terms) - 1]] as $at => $t) {
                $negative = $t !== '...' && (float)$t < 0;
                $body = $t === '...' ? '...' : $write($t);
                $line .= $at === 0 ? ($negative ? '−' : '') . $body : ($negative ? ' − ' : ' + ') . $body;
            }
            return self::choices("write with sigma: $series", "Which is this sum, written in sigma notation?\n$line", $right, $terms, $options, ['series' => $terms]);
        }
        if ($kind <= 14) {
            // The same sum with the index moved.
            $s = self::r(1, 4);
            $from = self::r(1, 3);
            $to = $from + self::r(3, 6);
            $base = self::pick(['square', 'square', 'triple']);
            $g = $base === 'square' ? static fn(int $k): int => $k * $k : static fn(int $k): int => 3 * $k;
            $o = static function (string $term, callable $f, int $a, int $b): array {
                [$text, $terms] = self::sumOption($term, $f, $a, $b);
                return [$text, sprintf('%.4f', array_sum(array_map('floatval', $terms)))];
            };
            [$plain, $up, $down] = $base === 'square' ? ['k²', "(k + $s)²", "(k − $s)²"] : ['3k', "3(k + $s)", "3(k − $s)"];
            $shiftUp = static fn(int $k): int => $g($k + $s);
            $shiftDown = static fn(int $k): int => $g($k - $s);
            if (self::r(1, 2) === 1) {
                $asked = self::sigma($up, $from, $to);
                $options = [$o($plain, $g, $from + $s, $to + $s), $o($plain, $g, $from, $to), $o($plain, $g, $from - $s, $to - $s), $o($up, $shiftUp, $from + $s, $to + $s), $o($plain, $g, $from, $to + $s),
                    $o($plain, $g, $from + $s, $to), $o($down, $shiftDown, $from, $to)];
                $how = 'index moved up';
            } else {
                $asked = self::sigma($plain, $from, $to);
                $options = [$o($down, $shiftDown, $from + $s, $to + $s), $o($up, $shiftUp, $from + $s, $to + $s), $o($down, $shiftDown, $from, $to), $o($down, $shiftDown, $from - $s, $to - $s), $o($plain, $g, $from + $s, $to + $s),
                    $o($up, $shiftUp, $from, $to), $o($down, $shiftDown, $from + $s, $to)];
                $how = 'index moved down';
            }
            [$right, $key] = array_shift($options);
            return self::choices("change of index, $how", "Which sum is equal to $asked?", $right, $key, $options, ['same' => $asked]);
        }
        if ($kind === 15) {
            // What the properties give.
            [$a, $b, $n] = [self::r(5, 30), self::r(2, 15), self::r(5, 12)];
            [$p, $q, $c] = [self::r(2, 4), self::nz(-3, 3), self::r(0, 3)];
            $inside = self::coef($p) . 'aₖ' . ($q < 0 ? ' − ' : ' + ') . (abs($q) === 1 ? '' : abs($q)) . 'bₖ' . ($c === 0 ? '' : " + $c");
            return self::whole($c === 0 ? 'properties of sums' : 'properties of sums, with a constant', "Σ aₖ = $a and Σ bₖ = $b, where every sum is for k = 1 to $n. What is Σ ($inside)?", $p * $a + $q * $b + $c * $n, ['split' => [$a, $b, $n, $p, $q, $c]]);
        }
        return self::bank('ha2_sigma');
    }

    // ---- mean, median, mode --------------------------------------------------------------------

    /** $n whole numbers from $min to $max. @return int[] */
    private static function values(int $n, int $min, int $max): array {
        return array_map(static fn(): int => self::r($min, $max), range(1, $n));
    }

    /** The median of a list. @param int[] $data */
    private static function median(array $data): float {
        sort($data);
        $n = count($data);
        return $n % 2 === 1 ? (float)$data[intdiv($n, 2)] : ($data[intdiv($n, 2) - 1] + $data[intdiv($n, 2)]) / 2;
    }

    /** "value: frequency" lines. @param array<int,int> $table value => frequency */
    private static function tableLines(array $table): string {
        return implode("\n", array_map(static fn(int $v, int $f): string => "$v: $f", array_keys($table), $table));
    }

    /** A table of 3 to 5 values with their frequencies, in order. @return array<int,int> */
    private static function table(int $maxFrequency = 6): array {
        $values = array_slice(self::shuffled(range(1, 12)), 0, self::r(3, 5));
        sort($values);
        $table = [];
        foreach ($values as $v) {
            $table[$v] = self::r(1, $maxFrequency);
        }
        return $table;
    }

    /** A table as the list of its values. @return int[] */
    private static function spread(array $table): array {
        $data = [];
        foreach ($table as $v => $f) {
            $data = [...$data, ...array_fill(0, $f, $v)];
        }
        return $data;
    }

    private static function gen_central_tendency(): ?array {
        $kind = self::r(1, 22);
        if ($kind <= 2) {
            $n = self::r(4, 8);
            $data = self::values($n, 1, 20);
            if (array_sum($data) % $n !== 0) {
                return null;
            }
            return self::whole('mean of a list', 'Data: ' . self::listed($data) . "\nWhat is the mean?", intdiv(array_sum($data), $n), ['list' => 'mean']);
        }
        if ($kind <= 4) {
            $n = self::r(5, 8);
            $data = self::values($n, 1, 20);
            $sorted = $data;
            sort($sorted);
            if ($sorted === $data) {
                return null;
            }
            return self::decimal($n % 2 === 1 ? 'median, odd count' : 'median, even count', 'Data: ' . self::listed($data) . "\nWhat is the median?", self::median($data), ['list' => 'median']);
        }
        if ($kind <= 6) {
            // The mode: one, two or none.
            $how = self::pick(['one', 'one', 'two', 'none']);
            $pool = self::shuffled(range(1, 15));
            $data = $how === 'one' ? [$pool[0], $pool[0], $pool[0], $pool[1], $pool[1], $pool[2], $pool[3], $pool[4]] : ($how === 'two' ? [$pool[0], $pool[0], $pool[1], $pool[1], $pool[2], $pool[3], $pool[4]] : array_slice($pool, 0, 6));
            if ($how === 'one' && self::r(1, 2) === 1) {
                $data = [$pool[0], $pool[0], $pool[1], $pool[2], $pool[3], $pool[4]];
            }
            $data = self::shuffled($data);
            $pair = static fn(int $a, int $b): string => min($a, $b) . ' and ' . max($a, $b);
            $right = $how === 'one' ? (string)$pool[0] : ($how === 'two' ? $pair($pool[0], $pool[1]) : 'no mode');
            $wrong = ['no mode', (string)$pool[0], (string)$pool[1], (string)$pool[2], (string)$pool[3], $pair($pool[0], $pool[1]), $pair($pool[0], $pool[2]), (string)max($data), self::m(round(self::median($data), 1))];
            return self::mc("mode: $how", 'Data: ' . self::listed($data) . "\nWhat is the mode?", $right, array_values(array_diff($wrong, [$right])), ['list' => 'mode']);
        }
        if ($kind <= 9) {
            $table = self::table();
            $data = self::spread($table);
            $lines = "Each line of this table is a value and how many times it occurs (value: frequency).\n" . self::tableLines($table);
            $ask = self::pick(['mean', 'mean', 'median', 'mode']);
            if ($ask === 'mean') {
                if (2 * array_sum($data) % count($data) !== 0) {
                    return null;
                }
                return self::decimal('frequency table: mean', "$lines\nWhat is the mean of the data?", array_sum($data) / count($data), ['table' => 'mean']);
            }
            if ($ask === 'median') {
                return self::decimal('frequency table: median', "$lines\nWhat is the median of the data?", self::median($data), ['table' => 'median']);
            }
            $top = max($table);
            if (count(array_keys($table, $top, true)) !== 1) {
                return null;
            }
            return self::whole('frequency table: mode', "$lines\nWhat is the mode of the data?", (int)array_search($top, $table, true), ['table' => 'mode']);
        }
        if ($kind === 10) {
            $n = self::r(4, 6);
            $data = self::values($n, 2, 20);
            if (array_sum($data) % $n !== 0) {
                return null;
            }
            $mean = intdiv(array_sum($data), $n);
            $missing = array_pop($data);
            return self::whole('the missing value', 'The mean of ' . self::word($n) . " numbers is $mean. " . ucfirst(self::word($n - 1)) . ' of them are ' . self::listed($data) . '. What is the other number?', $missing, ['missing' => [$n, $mean]]);
        }
        if ($kind <= 13) {
            // Every value changed the same way: a set with these three statistics is [mode, mode, median, x, y].
            $mode = self::r(2, 9);
            $median = $mode + self::r(1, 5);
            [$x, $y] = [$median + self::r(1, 4), $median + self::r(5, 12)];
            if ((2 * $mode + $median + $x + $y) % 5 !== 0) {
                return null;
            }
            $mean = intdiv(2 * $mode + $median + $x + $y, 5);
            [$c, $d] = [self::r(2, 5), self::r(2, 9)];
            $how = self::pick(['scale', 'shift', 'both', 'both']);
            $down = $how === 'shift' && self::r(1, 2) === 1 && $d < $mode;
            [$c, $d] = [$how === 'shift' ? 1 : $c, $how === 'scale' ? 0 : ($down ? -$d : $d)];
            $ask = self::pick(['mean', 'median', 'mode']);
            $change = ['scale' => "Every value is multiplied by $c.", 'shift' => $down ? abs($d) . ' is subtracted from every value.' : "$d is added to every value.", 'both' => "Every value is multiplied by $c, and then $d is added."][$how];
            return self::whole("every value changed ($how): $ask", "A data set has mean $mean, median $median and mode $mode. $change What is the new $ask?", $c * ['mean' => $mean, 'median' => $median, 'mode' => $mode][$ask] + $d,
                ['changed' => [$mean, $median, $mode], 'by' => [$c, $d], 'ask' => $ask]);
        }
        if ($kind === 14) {
            [$n, $mean, $step] = [self::r(4, 9), self::r(5, 20), self::nz(-3, 3)];
            $new = $mean + $step;
            $value = ($n + 1) * $new - $n * $mean;
            if ($value <= 0) {
                return null;
            }
            if (self::r(1, 2) === 1) {
                return self::whole('one more value: which', "The mean of $n numbers is $mean. One more number is included, and the mean of the " . ($n + 1) . " numbers is $new. What is the number that was included?", $value, ['added' => [$n, $mean, $new, 'value']]);
            }
            return self::whole('one more value: the new mean', "The mean of $n numbers is $mean. The number $value is included as well. What is the mean of the " . ($n + 1) . ' numbers?', $new, ['added' => [$n, $mean, $value, 'mean']]);
        }
        if ($kind <= 16) {
            // An outlier taken away.
            $n = self::r(4, 6);
            for ($try = 0; $try < 60; $try++) {
                $data = self::values($n, 2, 12);
                $big = self::r(30, 60);
                if (array_sum($data) % $n === 0 && (array_sum($data) + $big) % ($n + 1) === 0) {
                    break;
                }
            }
            if ($try === 60) {
                return null;
            }
            $all = self::shuffled([...$data, $big]);
            $ask = self::pick(['mean', 'median']);
            $drop = $ask === 'mean' ? intdiv(array_sum($all), $n + 1) - intdiv(array_sum($data), $n) : self::median($all) - self::median($data);
            return self::decimal("an outlier removed: $ask", 'Data: ' . self::listed($all) . "\nThe largest value, $big, is removed. By how much does the $ask decrease?", (float)$drop, ['list' => "drop $ask"]);
        }
        if ($kind === 17) {
            [$n1, $n2, $m1, $m2] = [self::pick([10, 12, 15, 20, 25, 30]), self::pick([10, 15, 20, 30, 40]), self::r(60, 90), self::r(60, 90)];
            if ($n1 === $n2 || $m1 === $m2 || ($n1 * $m1 + $n2 * $m2) % ($n1 + $n2) !== 0) {
                return null;
            }
            return self::whole('two groups together', "A class of $n1 students has a mean score of $m1 on a test, and another class of $n2 students has a mean score of $m2. What is the mean score of all " . ($n1 + $n2) . ' students?',
                intdiv($n1 * $m1 + $n2 * $m2, $n1 + $n2), ['groups' => [[$n1, $m1], [$n2, $m2]]]);
        }
        if ($kind <= 20) {
            // Grouped data: five class intervals.
            $width = self::pick([3, 5, 5, 7]);
            $start = self::pick([0, 1, 10, 20, 50]);
            $ask = self::pick(['mean', 'mean', 'modal class', 'median class']);
            for ($try = 0; $try < 80; $try++) {
                $f = self::values(5, 1, 7);
                $total = 0;
                foreach ($f as $i => $count) {
                    $total += $count * ($start + $i * $width + intdiv($width - 1, 2));
                }
                if ($ask !== 'mean' || $total % array_sum($f) === 0) {
                    break;
                }
            }
            if ($try === 80) {
                return null;
            }
            $names = array_map(static fn(int $i): string => ($start + $i * $width) . '–' . ($start + ($i + 1) * $width - 1), range(0, 4));
            $lines = "The data are grouped in intervals (interval: frequency).\n" . implode("\n", array_map(static fn(string $name, int $count): string => "$name: $count", $names, $f));
            if ($ask === 'mean') {
                return self::whole('grouped data: mean', "$lines\nUse the midpoint of each interval for all of its values. What is the mean?", intdiv($total, array_sum($f)), ['grouped' => 'mean']);
            }
            if ($ask === 'modal class') {
                if (count(array_keys($f, max($f), true)) !== 1) {
                    return null;
                }
                return self::fixed('grouped data: modal class', "$lines\nWhich interval is the modal class (the one with the most values)?", $names, (int)array_search(max($f), $f, true), ['grouped' => 'modal class']);
            }
            // The interval that holds the middle value (or both middle values).
            $n = array_sum($f);
            $positions = $n % 2 === 1 ? [intdiv($n + 1, 2)] : [intdiv($n, 2), intdiv($n, 2) + 1];
            $where = [];
            foreach ($positions as $position) {
                $seen = 0;
                foreach ($f as $i => $count) {
                    $seen += $count;
                    if ($position <= $seen) {
                        $where[] = $i;
                        break;
                    }
                }
            }
            if (count(array_unique($where)) !== 1 || $where[0] === (int)array_search(max($f), $f, true)) {
                return null;                // not the modal class, so that it has to be counted
            }
            return self::fixed('grouped data: median class', "$lines\nWhich interval contains the median?", $names, $where[0], ['grouped' => 'median class']);
        }
        return self::bank('ha2_central_tendency');
    }

    // ---- dispersion -----------------------------------------------------------------------------

    /** The sum of the squared deviations from the mean, when the mean is whole (else null). @param int[] $data */
    private static function squares(array $data): ?int {
        $n = count($data);
        if (array_sum($data) % $n !== 0) {
            return null;
        }
        $mean = intdiv(array_sum($data), $n);
        return array_sum(array_map(static fn(int $x): int => ($x - $mean) ** 2, $data));
    }

    /** A small data set with a whole mean whose sum of squared deviations passes $ok(sum, n). @return ?int[] */
    private static function spreadData(callable $ok, int $min = 4, int $max = 6): ?array {
        for ($try = 0; $try < 300; $try++) {
            $data = self::values(self::r($min, $max), 1, 15);
            $ss = self::squares($data);
            if ($ss !== null && $ss > 0 && $ok($ss, count($data))) {
                return $data;
            }
        }
        return null;
    }

    private static function isSquare(int $n): bool {
        return $n >= 0 && (int)round(sqrt($n)) ** 2 === $n;
    }

    private static function gen_dispersion(): ?array {
        $kind = self::r(1, 20);
        $whole = static fn(int $ss, int $n): bool => $ss % $n === 0;
        if ($kind === 1) {
            $data = self::values(self::r(5, 8), 1, 40);
            return self::whole('range', 'Data: ' . self::listed($data) . "\nWhat is the range?", max($data) - min($data), ['list' => 'range']);
        }
        if ($kind <= 3) {
            $data = self::spreadData(static fn(): bool => true, 4, 6);
            if ($data === null) {
                return null;
            }
            $mean = intdiv(array_sum($data), count($data));
            $total = array_sum(array_map(static fn(int $x): int => abs($x - $mean), $data));
            return self::typed('mean absolute deviation', 'Data: ' . self::listed($data) . "\nWhat is the mean absolute deviation (the mean of the distances of the values from their mean)?", $total / count($data), self::frac($total, count($data)), ['list' => 'mad']);
        }
        if ($kind <= 5) {
            $data = self::spreadData($whole);
            if ($data === null) {
                return null;
            }
            return self::whole('variance', 'Data: ' . self::listed($data) . "\nWhat is the variance? " . self::POPULATION, intdiv((int)self::squares($data), count($data)), ['list' => 'variance']);
        }
        if ($kind <= 7) {
            $data = self::spreadData(static fn(int $ss, int $n): bool => $ss % $n === 0 && self::isSquare(intdiv($ss, $n)));
            if ($data === null) {
                return null;
            }
            return self::whole('standard deviation, whole', 'Data: ' . self::listed($data) . "\nWhat is the standard deviation? " . self::POPULATION, (int)round(sqrt(self::squares($data) / count($data))), ['list' => 'sd']);
        }
        if ($kind <= 9) {
            $data = self::spreadData(static fn(int $ss, int $n): bool => $ss % $n === 0 && !self::isSquare(intdiv($ss, $n)));
            if ($data === null) {
                return null;
            }
            [$ss, $n] = [(int)self::squares($data), count($data)];
            $v = intdiv($ss, $n);
            $mean = intdiv(array_sum($data), $n);
            $mad = array_sum(array_map(static fn(int $x): int => abs($x - $mean), $data));
            $key = static fn(float $x): string => sprintf('%.6f', $x);
            $options = [[(string)$v, $key($v)], [self::surd(1, 1, $ss), $key(sqrt($ss))], [self::frac($mad, $n), $key($mad / $n)], [self::surd(1, 2, $v), $key(sqrt($v) / 2)], [self::surd(1, 1, 2 * $v), $key(sqrt(2 * $v))],
                [self::surd(1, 1, $v + 1), $key(sqrt($v + 1))], [self::frac($v, 2), $key($v / 2)]];
            if ($ss % ($n - 1) === 0) {
                $options[] = [self::surd(1, 1, intdiv($ss, $n - 1)), $key(sqrt($ss / ($n - 1)))];
            }
            return self::choices('standard deviation, a root', 'Data: ' . self::listed($data) . "\nWhat is the standard deviation? " . self::POPULATION, self::surd(1, 1, $v), $key(sqrt($v)), $options, ['list' => 'sd']);
        }
        if ($kind <= 11) {
            for ($try = 0; $try < 300; $try++) {
                $table = self::table(4);
                $data = self::spread($table);
                $ss = self::squares($data);
                if (count($data) <= 12 && $ss !== null && $ss % count($data) === 0) {
                    break;
                }
            }
            if ($try === 300) {
                return null;
            }
            $v = intdiv($ss, count($data));
            $lines = "Each line of this table is a value and how many times it occurs (value: frequency).\n" . self::tableLines($table);
            if (self::isSquare($v) && self::r(1, 2) === 1) {
                return self::whole('frequency table: standard deviation', "$lines\nWhat is the standard deviation of the data? " . self::POPULATION, (int)round(sqrt($v)), ['table' => 'sd']);
            }
            return self::whole('frequency table: variance', "$lines\nWhat is the variance of the data? " . self::POPULATION, $v, ['table' => 'variance']);
        }
        if ($kind <= 14) {
            // Every value changed the same way.
            [$s, $c, $d] = [self::r(2, 9), self::pick([2, 3, 4, 5, -2, -3, 10]), self::r(2, 20)];
            $how = self::pick(['shift', 'scale', 'both', 'both']);
            [$c, $d] = [$how === 'shift' ? 1 : $c, $how === 'scale' ? 0 : $d];
            $ask = self::pick(['standard deviation', 'standard deviation', 'variance']);
            $start = $ask === 'variance' && self::r(1, 2) === 1 ? 'variance ' . $s * $s : "standard deviation $s";
            $change = ['scale' => 'Every value is multiplied by ' . self::m($c) . '.', 'shift' => "$d is added to every value.", 'both' => 'Every value is multiplied by ' . self::m($c) . ", and then $d is added."][$how];
            return self::whole("every value changed ($how): $ask" . ($c < 0 ? ', negative factor' : ''), "A data set has $start. $change What is the new $ask?", $ask === 'variance' ? $c * $c * $s * $s : abs($c) * $s, ['changed' => $s, 'by' => [$c, $d], 'ask' => $ask]);
        }
        if ($kind <= 16) {
            // Which of five sets is the most (or the least) spread out: sets of four, told apart by their deviations.
            $patterns = self::shuffled([[0, 0, 0, 0], [-1, 0, 0, 1], [-1, -1, 1, 1], [-2, 0, 0, 2], [-2, -1, 1, 2], [-2, -2, 2, 2], [-3, 0, 0, 3], [-3, -1, 1, 3], [-4, 0, 0, 4], [-3, -3, 3, 3], [-1, -1, -1, 3], [-4, -4, 4, 4]]);
            $sets = [];
            foreach ($patterns as $pattern) {
                $ss = array_sum(array_map(static fn(int $d): int => $d * $d, $pattern));
                if (!isset($sets[$ss]) && count($sets) < 5) {
                    $mean = self::r(5, 20);
                    $sets[$ss] = self::listed(array_map(static fn(int $d): int => $mean + $d, $pattern));
                }
            }
            $largest = self::r(1, 3) <= 2;
            $right = $sets[$largest ? max(array_keys($sets)) : min(array_keys($sets))];
            $options = self::shuffled(array_values($sets));
            return self::fixed($largest ? 'the largest standard deviation' : 'the smallest standard deviation', 'Which of these data sets has the ' . ($largest ? 'largest' : 'smallest') . ' standard deviation?', $options, (int)array_search($right, $options, true), ['compare' => $largest ? 'largest' : 'smallest']);
        }
        if ($kind <= 18) {
            $data = self::spreadData($whole);
            if ($data === null) {
                return null;
            }
            $n = count($data);
            $sumSquares = array_sum(array_map(static fn(int $x): int => $x * $x, $data));
            return self::whole('variance from the sums', "A data set has n = $n values, with Σ xᵢ = " . array_sum($data) . " and Σ xᵢ² = $sumSquares. What is its variance? " . self::POPULATION, intdiv((int)self::squares($data), $n), ['sums' => $data]);
        }
        if ($kind === 19) {
            // The mean of the squares minus the square of the mean, run backwards.
            [$mean, $s] = [self::r(2, 12), self::r(1, 6)];
            return self::whole('the mean of the squares', "A data set has mean $mean and standard deviation $s (population: divide by n). What is the mean of the squares of its values?", $mean * $mean + $s * $s, ['squares' => [$mean, $s]]);
        }
        return self::bank('ha2_dispersion');
    }

    // ---- the normal curve -------------------------------------------------------------------------

    /** Percent of a normal distribution below the mean + k standard deviations, in hundredths of a percent, for k = −3 … 3. */
    private const BELOW = [-3 => 15, -2 => 250, -1 => 1600, 0 => 5000, 1 => 8400, 2 => 9750, 3 => 9985];

    private static function gen_normal(): ?array {
        [$things, $thing, $mean, $sds] = self::pick([
            ['The scores on a test', 'score', self::pick([60, 70, 75, 80]), [4, 5, 6, 8, 10]], ['The heights of the students of a school, in centimeters,', 'height', self::pick([150, 160, 170]), [4, 5, 6, 8, 10]],
            ['The weights of the apples of an orchard, in grams,', 'weight', self::pick([150, 180, 200]), [10, 12, 20]], ['The lifetimes of a kind of light bulb, in hours,', 'lifetime', self::pick([800, 1000, 1200]), [20, 40, 50, 100]],
            ['The times of the runners in a race, in minutes,', 'time', self::pick([40, 50, 60]), [2, 4, 5, 6]],
        ]);
        $sd = self::pick($sds);
        $plural = $thing . 's';
        $intro = self::RULE . "\n$things are normally distributed with mean $mean and standard deviation $sd.";
        $percent = ' (Type the number, without the % sign.)';
        $at = static fn(int $k): int => $mean + $k * $sd;
        $kind = self::r(1, 20);
        if ($kind <= 4) {
            $a = self::r(-3, 2);
            $b = self::r($a + 1, 3);
            $h = self::BELOW[$b] - self::BELOW[$a];
            $how = $a === -$b ? 'symmetric' : ($a * $b >= 0 ? 'one side of the mean' : 'across the mean');
            return self::decimal("percent between, $how", "$intro\nAbout what percent of the $plural are between " . $at($a) . ' and ' . $at($b) . "?$percent", $h / 100, ['normal' => [$mean, $sd], 'from' => $a, 'to' => $b]);
        }
        if ($kind <= 7) {
            $a = self::nz(-3, 3);
            $above = self::r(1, 2) === 1;
            $h = $above ? 10000 - self::BELOW[$a] : self::BELOW[$a];
            return self::decimal($above ? 'percent above' : 'percent below', "$intro\nAbout what percent of the $plural are " . ($above ? 'above ' : 'below ') . $at($a) . "?$percent", $h / 100, ['normal' => [$mean, $sd], 'from' => $above ? $a : null, 'to' => $above ? null : $a]);
        }
        if ($kind === 8) {
            $twice = self::pick([2, 3, 4, 5, 6]);         // the number of half standard deviations
            if ($twice % 2 === 1 && $sd % 2 === 1) {
                return null;
            }
            $above = self::r(1, 2) === 1;
            return self::whole('a value so many standard deviations away', "$intro\nWhat $thing is " . self::m($twice / 2) . ($twice === 2 ? ' standard deviation ' : ' standard deviations ') . ($above ? 'above' : 'below') . ' the mean?', $mean + ($above ? 1 : -1) * intdiv($twice * $sd, 2),
                ['normal' => [$mean, $sd], 'steps' => ($above ? 1 : -1) * $twice / 2]);
        }
        if ($kind <= 10) {
            $twice = self::nz(-6, 6);
            if ($twice % 2 !== 0 && $sd % 2 === 1) {
                return null;
            }
            $value = $mean + intdiv($twice * $sd, 2);
            return self::decimal($twice < 0 ? 'z-score, below the mean' : 'z-score, above the mean', "$intro\nWhat is the z-score of a $thing of $value? (The z-score is the number of standard deviations that a value is above the mean; it is negative for a value below the mean.)", $twice / 2,
                ['normal' => [$mean, $sd], 'z' => $value]);
        }
        if ($kind <= 13) {
            // So many out of a population.
            $population = self::pick([200, 400, 1000, 2000, 5000, 10000, 20000]);
            $a = self::r(-3, 3);
            $b = self::r(1, 3) === 1 ? null : self::r($a + 1, 4);
            if ($b === 4 || $b === null) {
                $above = self::r(1, 2) === 1;
                if ($a === 0) {
                    return null;
                }
                [$from, $to] = $above ? [$a, null] : [null, $a];
            } else {
                [$from, $to] = [$a, $b];
            }
            $h = ($to === null ? 10000 : self::BELOW[$to]) - ($from === null ? 0 : self::BELOW[$from]);
            if ($population * $h % 10000 !== 0) {
                return null;
            }
            $where = $from === null ? 'below ' . $at($to) : ($to === null ? 'above ' . $at($from) : 'between ' . $at($from) . ' and ' . $at($to));
            return self::whole('how many of a population', "$intro\nOf $population $plural, about how many are $where?", intdiv($population * $h, 10000), ['normal' => [$mean, $sd], 'from' => $from, 'to' => $to, 'of' => $population]);
        }
        $fact = static function (int $k) use ($at): array {
            $above = $k > 0 ? self::r(1, 3) <= 2 : self::r(1, 3) === 1;           // usually the tail
            $h = $above ? 10000 - self::BELOW[$k] : self::BELOW[$k];
            return [self::m($h / 100), $above ? 'above' : 'below', $at($k)];
        };
        $start = self::RULE . "\nA set of values is normally distributed";
        if ($kind <= 15) {
            // The mean or the standard deviation from one fact and the other of the two.
            $f = $fact(self::pick([-3, -2, -1, 1, 2, 3]));
            $findSd = self::r(1, 2) === 1;
            return self::whole($findSd ? 'the standard deviation from a percent' : 'the mean from a percent', $start . ($findSd ? " with mean $mean" : " with standard deviation $sd") . ". About $f[0]% of the values are $f[1] $f[2].\nWhat is the "
                . ($findSd ? 'standard deviation?' : 'mean?'), $findSd ? $sd : $mean, ['facts' => [$f], 'ask' => $findSd ? 'sd' : 'mean', 'known' => $findSd ? $mean : $sd]);
        }
        if ($kind <= 17) {
            [$j, $k] = self::distinctKeys([-3, -2, -1, 1, 2, 3]);
            if ($j > $k) {
                [$j, $k] = [$k, $j];
            }
            [$f, $g] = [$fact($j), $fact($k)];
            $findSd = self::r(1, 2) === 1;
            return self::whole($findSd ? 'the standard deviation from two percents' : 'the mean from two percents', "$start. About $f[0]% of the values are $f[1] $f[2], and about $g[0]% of the values are $g[1] $g[2].\nWhat is the "
                . ($findSd ? 'standard deviation?' : 'mean?'), $findSd ? $sd : $mean, ['facts' => [$f, $g], 'ask' => $findSd ? 'sd' : 'mean']);
        }
        if ($kind === 18) {
            // Symmetry alone.
            [$p, $d] = [self::pick([4, 5, 8, 10, 12, 20, 25, 30, 35, 40]), self::r(2, 15)];
            $ask = self::pick(['above', 'between', 'below the upper']);
            $what = ['above' => 'greater than ' . ($mean + $d), 'between' => 'between ' . ($mean - $d) . ' and ' . ($mean + $d), 'below the upper' => 'less than ' . ($mean + $d)][$ask];
            return self::whole("symmetry: $ask", self::RULE . "\nA set of values is normally distributed with mean $mean, and $p% of the values are less than " . ($mean - $d) . ".\nWhat percent of the values are $what?$percent",
                ['above' => $p, 'between' => 100 - 2 * $p, 'below the upper' => 100 - $p][$ask], ['symmetry' => [$mean, $d, $p, $ask]]);
        }
        if ($kind === 19) {
            $k = self::r(1, 3);
            $within = [1 => 68, 2 => 95, 3 => 99.7][$k];
            $findSd = self::r(1, 2) === 1;
            return self::whole($findSd ? 'the standard deviation from the middle part' : 'the mean from the middle part', self::RULE . "\nA set of values is normally distributed. The middle $within% of the values (the same on both sides of the mean) lie between "
                . $at(-$k) . ' and ' . $at($k) . ".\nWhat is the " . ($findSd ? 'standard deviation?' : 'mean?'), $findSd ? $sd : $mean, ['middle' => [$at(-$k), $at($k), $within], 'ask' => $findSd ? 'sd' : 'mean']);
        }
        return self::bank('ha2_normal');
    }
}
