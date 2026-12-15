<?php
declare(strict_types=1);

/**
 * The matrices unit of "Hard Algebra II" (HardAlgebra2Puzzles), which follows
 * the site owner's matrices study guide section by section: vocabulary and
 * matrix arithmetic, multiplication, powers, determinants, inverses, matrix
 * equations and Cramer's Rule, augmented matrices and row reduction, and
 * matrices as transformations and in applications.
 *
 * HOW A MATRIX IS WRITTEN. In a question, on lines of its own after a line
 * that names it, a row to a line, two spaces between entries (stack()):
 *     A =
 *     [ 2  −1 ]
 *     [ 5  3 ]
 * with a bar before the last column of an augmented matrix ("[ 1  2 | 5 ]").
 * In an answer, on one line, a row at a time (ans()): "[2, −1; 5, 3]", a
 * column "[3; −2]", an augmented row "[0, −7 | −11]"; a point is "(3, −2)".
 * The test reads both back, so that what it checks is the page.
 *
 * 'given' holds the matrices under their names on the page ('A', 'B', ...)
 * and what is asked; the test works every answer out again from the page.
 */
final class HardAlgebra2Matrices {
    use HardAlgebra2Core;

    public const UNIT = 'matrices';

    private const NOTE = "\n(Answers are written a row at a time: [a, b; c, d].)";

    public const SKILLS = [
        'ha2_mat_basics' => ['title' => 'Matrices: dimensions, entries, adding and scalar multiples',
            'trick' => 'Dimensions are rows × columns, and a₂₃ is the entry in row 2, column 3: the ROW always comes first. Matrices are equal only when they have the same dimensions and every entry matches. Add and subtract entry by entry (only for the same dimensions), and a number in front multiplies EVERY entry. Solve 2X + A = B as in ordinary algebra: X = (B − A)/2.'],
        'ha2_mat_multiply' => ['title' => 'Multiplying matrices',
            'trick' => 'Write the dimensions side by side: (m × n)(n × p). The inner numbers must match, and the outer ones give the size, m × p. The entry in row i, column j of AB is row i of A times column j of B, the products added. AB is usually not BA (one can exist when the other does not), AI = IA = A, and AB can be the zero matrix when neither A nor B is.'],
        'ha2_mat_powers' => ['title' => 'Powers of matrices',
            'trick' => 'A² means A times A, NOT each entry squared, and only a square matrix has powers. A⁰ = I. Look for a pattern: [0, −1; 1, 0] has A² = −I and A⁴ = I, so its powers repeat every 4; a diagonal matrix just raises each diagonal entry to the power; [1, 1; 0, 1]ⁿ = [1, n; 0, 1]. In A² − 3A + 2I the 2 is 2I: it is added on the diagonal only.'],
        'ha2_mat_determinants' => ['title' => 'Determinants',
            'trick' => 'det [a, b; c, d] = ad − bc: watch the sign when bc is negative. For 3 × 3, expand along a row with the signs + − + (choose a row with zeros). A matrix is singular (not invertible) exactly when its determinant is 0. Swapping two rows changes the sign; multiplying ONE row by k multiplies the determinant by k, so det(kA) = kⁿ det A for an n × n matrix; adding a multiple of one row to another changes nothing; det(AB) = det A · det B.'],
        'ha2_mat_inverses' => ['title' => 'Inverse matrices',
            'trick' => 'For A = [a, b; c, d]: swap a and d, change the signs of b and c, and divide every entry by ad − bc. If the determinant is 0 there is no inverse. Check with AA⁻¹ = I. The inverse of a product reverses the order: (AB)⁻¹ = B⁻¹A⁻¹. If AB = I for square matrices, each is the inverse of the other.'],
        'ha2_mat_equations' => ['title' => 'Matrix equations, systems and Cramer\'s Rule',
            'trick' => 'Order matters. AX = B: multiply on the LEFT, X = A⁻¹B. XA = B: multiply on the RIGHT, X = BA⁻¹. A system is AX = B with A the coefficient matrix; if det A ≠ 0 it has the one solution A⁻¹B, and if det A = 0 it has none or infinitely many. Cramer\'s Rule: x = det A_x / det A, where A_x is A with its x-column replaced by the constants (and the same for y).'],
        'ha2_mat_row_reduction' => ['title' => 'Augmented matrices and row reduction',
            'trick' => 'The augmented matrix holds the coefficients and, after the bar, the constants: a missing variable is a 0. Legal row operations: swap two rows, multiply a row by a number that is not 0, add a multiple of one row to another. A row [0 0 0 | 5] means no solution; a row [0 0 0 | 0] says nothing, and a variable left without a pivot is free (infinitely many solutions).'],
        'ha2_mat_transformations' => ['title' => 'Matrices as transformations, and applications',
            'trick' => 'A matrix moves the point (x, y) to the matrix times the column [x; y]. Its COLUMNS are the images of (1, 0) and (0, 1). [1, 0; 0, −1] reflects in the x-axis, [−1, 0; 0, 1] in the y-axis, [0, 1; 1, 0] in y = x; [0, −1; 1, 0] rotates 90° counterclockwise and [−1, 0; 0, −1] 180°. "A first, then B" is the product BA. Areas are multiplied by |det|.'],
    ];

    public const LESSONS = [
        'ha2_mat_basics' => [
            ['A = [4, −2, 7; 0, 5, 1]. State its dimensions and a₂₃.', ['It has 2 rows and 3 columns, and rows are said first: 2 × 3.', 'a₂₃ is in row 2, column 3 (the row comes first).'], '2 × 3, and a₂₃ = 1'],
            ['Find 3A − 2B for A = [1, 4; 3, 0] and B = [0, −1; 2, 4].', ['3A = [3, 12; 9, 0] and 2B = [0, −2; 4, 8].', 'Subtract entry by entry, watching the double negative: 12 − (−2) = 14.'], '[3, 14; 5, −8]'],
            ['Solve 2X + A = B for A = [1, −3; 4, 2] and B = [9, 5; −2, 10].', ['Subtract A: 2X = B − A = [8, 8; −6, 8].', 'Divide every entry by 2.'], 'X = [4, 4; −3, 4]'],
            ['[x + 2, 5; 3, 2y − 1] = [9, 5; 3, 11]. Find x and y.', ['Equal matrices are equal entry by entry.', 'x + 2 = 9 and 2y − 1 = 11.'], 'x = 7 and y = 6'],
        ],
        'ha2_mat_multiply' => [
            ['A is 2 × 3 and B is 3 × 4. Which of AB and BA is defined?', ['AB is (2 × 3)(3 × 4): the inner numbers match, and the outer numbers give its size.', 'BA is (3 × 4)(2 × 3): the inner numbers, 4 and 2, differ.'], 'AB is 2 × 4; BA is not defined'],
            ['Find AB for A = [2, −1; 5, 3] and B = [3, 4; −2, 1].', ['Row 1 by column 1: 2·3 + (−1)(−2) = 8. Row 1 by column 2: 2·4 + (−1)(1) = 7.', 'Row 2 by column 1: 5·3 + 3(−2) = 9. Row 2 by column 2: 5·4 + 3·1 = 23.'], '[8, 7; 9, 23]'],
            ['A = [1, 2; 0, 1] and B = [0, 1; 3, 0]. Compare AB and BA.', ['AB = [1·0 + 2·3, 1·1 + 2·0; 0·0 + 1·3, 0·1 + 1·0] = [6, 1; 3, 0].', 'BA = [0·1 + 1·0, 0·2 + 1·1; 3·1 + 0·0, 3·2 + 0·1] = [0, 1; 3, 6].'], 'They are different: AB ≠ BA'],
            ['[1, 2; 3, −1] times the column [x; y] is [7; 0]. Find x and y.', ['Multiply out: x + 2y = 7 and 3x − y = 0.', 'From the second, y = 3x; then x + 6x = 7.'], 'x = 1 and y = 3'],
        ],
        'ha2_mat_powers' => [
            ['A = [1, 2; 0, 3]. Find A².', ['A² is A times A, NOT each entry squared.', 'Row 1: 1·1 + 2·0 = 1 and 1·2 + 2·3 = 8. Row 2: 0·1 + 3·0 = 0 and 0·2 + 3·3 = 9.'], '[1, 8; 0, 9] (squaring the entries would give [1, 4; 0, 9])'],
            ['A = [0, −1; 1, 0]. Find A⁸.', ['A² = [−1, 0; 0, −1] = −I.', 'So A⁴ = (−I)² = I, and the powers repeat every 4.', 'A⁸ = (A⁴)² = I.'], '[1, 0; 0, 1]'],
            ['A = [1, 2; 0, 3]. Find A² − 3A + 2I.', ['A² = [1, 8; 0, 9], 3A = [3, 6; 0, 9] and 2I = [2, 0; 0, 2].', 'Entry by entry: 1 − 3 + 2 = 0, 8 − 6 + 0 = 2, 0 − 0 + 0 = 0, 9 − 9 + 2 = 2. The 2 goes on the diagonal only.'], '[0, 2; 0, 2]'],
            ['A = [1, 1; 0, 1]. Find A¹⁰.', ['A² = [1, 2; 0, 1] and A³ = [1, 3; 0, 1]: the corner goes up by 1 each time.'], '[1, 10; 0, 1]'],
        ],
        'ha2_mat_determinants' => [
            ['Find det [5, −2; 3, 7].', ['ad − bc = 5·7 − (−2)(3).', '35 − (−6) = 35 + 6.'], '41'],
            ['For which x is [x, 4; 3, x − 1] not invertible?', ['Not invertible means the determinant is 0: x(x − 1) − 12 = 0.', 'x² − x − 12 = (x − 4)(x + 3).'], 'x = 4 or x = −3'],
            ['Find det [2, 1, −1; 0, 3, 4; 5, −2, 1].', ['Expand along row 1 with signs + − +: 2·det[3, 4; −2, 1] − 1·det[0, 4; 5, 1] + (−1)·det[0, 3; 5, −2].', 'The small determinants are 3 + 8 = 11, 0 − 20 = −20 and 0 − 15 = −15.', '2(11) − (−20) − (−15) = 22 + 20 + 15.'], '57'],
            ['A is 3 × 3 with det A = 5. Find det(2A).', ['Multiplying ONE row by 2 doubles the determinant.', '2A doubles all three rows: 2·2·2 = 8 times.'], '40'],
        ],
        'ha2_mat_inverses' => [
            ['Find the inverse of [3, 1; 5, 2].', ['det = 3·2 − 1·5 = 1.', 'Swap 3 and 2, change the signs of 1 and 5, divide by the determinant (1).', 'Check: [3, 1; 5, 2][2, −1; −5, 3] = [6 − 5, −3 + 3; 10 − 10, −5 + 6] = I.'], '[2, −1; −5, 3]'],
            ['Find the inverse of [4, 2; 1, 3].', ['det = 12 − 2 = 10.', 'Swap and change signs: [3, −2; −1, 4]. Divide each entry by 10.'], '[3/10, −1/5; −1/10, 2/5]'],
            ['Is [4, 6; −2, −3] invertible?', ['det = 4(−3) − 6(−2) = −12 + 12 = 0.'], 'No: its determinant is 0'],
            ['Simplify (AB)⁻¹.', ['Try B⁻¹A⁻¹: (AB)(B⁻¹A⁻¹) = A(BB⁻¹)A⁻¹ = AA⁻¹ = I.', 'To undo "B, then A" you undo A first.'], 'B⁻¹A⁻¹ (the order reverses)'],
        ],
        'ha2_mat_equations' => [
            ['Solve AX = B for A = [2, 1; 5, 3] and the column B = [7; 4].', ['det A = 6 − 5 = 1, so A⁻¹ = [3, −1; −5, 2].', 'Multiply on the LEFT: X = A⁻¹B = [3·7 − 1·4; −5·7 + 2·4].'], 'X = [17; −27]'],
            ['Solve XA = B for A = [1, 2; 0, 1] and B = [3, 1; 5, 2].', ['A⁻¹ = [1, −2; 0, 1] (the determinant is 1).', 'Multiply on the RIGHT: X = BA⁻¹ = [3·1 + 1·0, 3(−2) + 1·1; 5·1 + 2·0, 5(−2) + 2·1].'], 'X = [3, −5; 5, −8]'],
            ['Solve 2x + 3y = 7, 5x − y = 11 by Cramer\'s Rule.', ['det A = 2(−1) − 3·5 = −17.', 'A_x has the constants in the x-column: det [7, 3; 11, −1] = −7 − 33 = −40. A_y: det [2, 7; 5, 11] = 22 − 35 = −13.'], 'x = 40/17 and y = 13/17'],
            ['2x + 4y = 8 and x + 2y = 5: what does the inverse-matrix method give?', ['det A = 2·2 − 4·1 = 0, so A has no inverse and there is no unique solution.', 'Twice the second equation says 2x + 4y = 10, which contradicts the first.'], 'no solution'],
        ],
        'ha2_mat_row_reduction' => [
            ['Apply R2 → R2 − 3R1 to [1, 2 | 5; 3, −1 | 4].', ['Row 1 stays. New row 2: 3 − 3·1 = 0, −1 − 3·2 = −7, 4 − 3·5 = −11.'], '[1, 2 | 5; 0, −7 | −11]'],
            ['[1, 2, −1 | 4; 0, 1, 3 | 2; 0, 0, 0 | 5]: how many solutions?', ['The last row says 0x + 0y + 0z = 5, which is impossible.'], 'no solution'],
            ['[1, 0, 4 | 7; 0, 1, −2 | 3; 0, 0, 0 | 0]: describe the solutions.', ['The last row says 0 = 0: no information. z has no pivot, so it is free.', 'Row 1: x + 4z = 7. Row 2: y − 2z = 3. Move the z terms across (their signs change).'], 'x = 7 − 4z, y = 3 + 2z, z is any number'],
            ['Solve x + y + z = 6, 2x − y + z = 3, x + 2y − z = 2.', ['R2 → R2 − 2R1: −3y − z = −9. R3 → R3 − R1: y − 2z = −4.', 'So y = 2z − 4, and −3(2z − 4) − z = −9 gives −7z = −21, z = 3.', 'Back-substitute: y = 2 and x = 6 − 2 − 3 = 1.'], 'x = 1, y = 2, z = 3'],
        ],
        'ha2_mat_transformations' => [
            ['Apply T = [0, −1; 1, 0] to the point (3, −2).', ['Write the point as a column and multiply: [0·3 + (−1)(−2); 1·3 + 0(−2)].'], '(2, 3): T is a rotation of 90° counterclockwise'],
            ['What does [−1, 0; 0, 1] do?', ['It sends (x, y) to (−x, y): the x-coordinate changes sign.'], 'a reflection in the y-axis'],
            ['A matrix sends (1, 0) to (2, 1) and (0, 1) to (−1, 3). Find it, and the image of (4, −2).', ['The images of (1, 0) and (0, 1) are the COLUMNS: [2, −1; 1, 3].', 'Image of (4, −2): (2·4 + (−1)(−2), 1·4 + 3(−2)).'], '(10, −2)'],
            ['Reflect in the x-axis, then rotate 90° counterclockwise. Which one matrix does both?', ['The first transformation goes on the RIGHT: (rotation)(reflection).', '[0, −1; 1, 0][1, 0; 0, −1] = [0, 1; 1, 0].'], '[0, 1; 1, 0], the reflection in y = x'],
        ],
    ];

    /** Questions about what is always true, which no arithmetic can ask. */
    public const BANKS = [
        'ha2_mat_multiply' => [
            ['A, B and C are 2 × 2 matrices. Which statement is NOT always true?', 'AB = BA', ['A + B = B + A', '(AB)C = A(BC)', 'A(B + C) = AB + AC', 'AI = IA = A', '(A + B) + C = A + (B + C)']],
            ['For 2 × 2 matrices A and B, the statement AB = BA is:', 'true for some pairs and false for others', ['always true', 'never true', 'true only when A = B', 'true only when A or B is the zero matrix']],
            ['For square matrices A and B of the same size, (A + B)² is always equal to:', 'A² + AB + BA + B²', ['A² + 2AB + B²', 'A² + B²', 'A² + 2BA + B²', 'A² + AB + B²']],
            ['For square matrices A and B of the same size, (A + B)(A − B) is always equal to:', 'A² − AB + BA − B²', ['A² − B²', 'A² + AB − BA − B²', 'A² − 2AB + B²', 'A² − 2AB − B²']],
            ['AB is the zero matrix. What follows?', 'nothing: neither A nor B has to be the zero matrix', ['A is the zero matrix', 'B is the zero matrix', 'A or B (at least one) is the zero matrix', 'A and B are both the zero matrix']],
            ['To find the entry in row 2, column 3 of AB, you multiply:', 'row 2 of A by column 3 of B', ['row 3 of A by column 2 of B', 'column 2 of A by row 3 of B', 'row 2 of A by row 3 of B', 'column 2 of A by column 3 of B']],
            ['A is m × n. The product AB is defined exactly when B has:', 'n rows', ['n columns', 'm rows', 'm columns', 'the same dimensions as A']],
        ],
        'ha2_mat_powers' => [
            ['For a square matrix A, what does A² mean?', 'A times A, by matrix multiplication', ['each entry of A squared', '2A', 'A times its determinant', 'A + A']],
            ['For square matrices A and B of the same size, (AB)² is always equal to:', 'ABAB', ['A²B²', 'B²A²', '2AB', 'A²B² + 2AB']],
            ['For square matrices A and B, A² − B² = (A + B)(A − B) is true:', 'exactly when AB = BA', ['always', 'never', 'only when A = B', 'only when A or B is the identity']],
            ['Which matrices have a square, A²?', 'only square matrices', ['every matrix', 'only matrices with no zero entry', 'only matrices with a nonzero determinant', 'only diagonal matrices']],
        ],
        'ha2_mat_determinants' => [
            ['Which matrices have a determinant?', 'only square matrices', ['every matrix', 'only invertible matrices', 'only 2 × 2 matrices', 'only matrices with no zero entry']],
            ['A square matrix A is invertible exactly when:', 'det A ≠ 0', ['det A = 0', 'det A > 0', 'det A = 1', 'A has no zero entry']],
            ['What is the determinant of the n × n identity matrix?', '1', ['n', '0', 'n²', '−1']],
            ['A square matrix has a row of zeros. Its determinant is:', '0', ['1', 'the product of the other entries', 'the product of the diagonal entries', 'impossible to know without the other rows']],
        ],
        'ha2_mat_inverses' => [
            ['A is invertible. What is (A⁻¹)⁻¹?', 'A', ['A⁻¹', '−A', 'I', 'A²']],
            ['A and B are square matrices with AB = I. What follows?', 'B = A⁻¹ and A = B⁻¹, and BA = I too', ['A = B', 'A and B are both the identity', 'BA is the zero matrix', 'A or B is the identity', 'B = A⁻¹, but BA need not be I']],
            ['A matrix has an inverse exactly when it is:', 'square, with a determinant that is not 0', ['square', 'square, with a positive determinant', 'square, with determinant 1', 'a matrix with no zero entry']],
            ['det A = 0. What is A⁻¹?', 'it does not exist', ['the zero matrix', 'A itself', 'the identity', 'a matrix with determinant 0']],
            ['To check that B is the inverse of A, you:', 'multiply: AB must be the identity', ['add: A + B must be the zero matrix', 'multiply: AB must be the zero matrix', 'check that each entry of B is 1 over the entry of A', 'check that det B = −det A']],
        ],
        'ha2_mat_equations' => [
            ['To solve AX = B (A invertible), you multiply both sides by A⁻¹:', 'on the left, which gives X = A⁻¹B', ['on the right, which gives X = BA⁻¹', 'on either side: A⁻¹B and BA⁻¹ are equal', 'on the left, which gives X = BA⁻¹', 'on the right, which gives X = A⁻¹B']],
            ['Multiplying both sides of AX = B on the RIGHT by A⁻¹ gives:', 'AXA⁻¹ = BA⁻¹, which does not isolate X', ['X = BA⁻¹', 'X = A⁻¹B', 'XA = BA⁻¹', 'X = B']],
            ['Why does Cramer\'s Rule give no answer when det A = 0?', 'it would divide by 0', ['the answer is always x = 0 and y = 0', 'A_x and A_y cannot be formed', 'the system must have no solution', 'the determinants are no longer whole numbers']],
            ['A system is written AX = B. What is X?', 'the column of the variables', ['the coefficient matrix', 'the column of the constants', 'the augmented matrix', 'the inverse of A']],
            ['In Cramer\'s Rule for a system in x and y, A_y is the coefficient matrix A with:', 'its y-column replaced by the constants', ['its x-column replaced by the constants', 'its second row replaced by the constants', 'the constants added as a third column', 'its y-column removed']],
        ],
    ];

    // ---- matrices: how they are written, and their arithmetic ---------------------------

    /** A matrix as it stands in a question: a row to a line, "[ 2  −1 ]". An entry may be text ("x + 2"). */
    private static function stack(array $M, bool $bar = false): string {
        $lines = [];
        foreach ($M as $row) {
            $cells = array_map(static fn($e): string => is_string($e) ? $e : self::m($e), $row);
            $last = $bar ? ' | ' . array_pop($cells) : '';
            $lines[] = '[ ' . implode('  ', $cells) . $last . ' ]';
        }
        return implode("\n", $lines);
    }

    /** "A =" and the matrix under it, on a line of its own. */
    private static function named(string $name, array $M, bool $bar = false): string {
        return "\n$name =\n" . self::stack($M, $bar);
    }

    /** A matrix as an answer, on one line: "[2, −1; 5, 3]"; every entry over $den ("3/2"); "[1, 2 | 5]" with a bar. */
    private static function ans(array $M, int $den = 1, bool $bar = false): string {
        $rows = [];
        foreach ($M as $row) {
            $cells = array_map(static fn(int $e): string => self::frac($e, $den), $row);
            $last = $bar ? ' | ' . array_pop($cells) : '';
            $rows[] = implode(', ', $cells) . $last;
        }
        return '[' . implode('; ', $rows) . ']';
    }

    /** A point: "(3, −2)". */
    private static function pt(int $x, int $y): string {
        return '(' . self::m($x) . ', ' . self::m($y) . ')';
    }

    private static function rnd(int $rows, int $cols, int $min, int $max, bool $nonzero = false): array {
        $M = [];
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $M[$i][$j] = $nonzero ? self::nz($min, $max) : self::r($min, $max);
            }
        }
        return $M;
    }

    private static function mul(array $A, array $B): array {
        $out = [];
        foreach ($A as $i => $row) {
            for ($j = 0; $j < count($B[0]); $j++) {
                $out[$i][$j] = 0;
                foreach ($row as $k => $a) {
                    $out[$i][$j] += $a * $B[$k][$j];
                }
            }
        }
        return $out;
    }

    /** pA + qB. */
    private static function comb(array $A, array $B, int $p, int $q): array {
        $out = [];
        foreach ($A as $i => $row) {
            foreach ($row as $j => $a) {
                $out[$i][$j] = $p * $a + $q * $B[$i][$j];
            }
        }
        return $out;
    }

    private static function each(array $A, callable $f): array {
        return array_map(static fn(array $row): array => array_map($f, $row), $A);
    }

    private static function scale(array $A, int $k): array {
        return self::each($A, static fn(int $a): int => $k * $a);
    }

    private static function absM(array $A): array {
        return self::each($A, static fn(int $a): int => abs($a));
    }

    private static function tr(array $A): array {
        $out = [];
        foreach ($A as $i => $row) {
            foreach ($row as $j => $a) {
                $out[$j][$i] = $a;
            }
        }
        return $out;
    }

    private static function det(array $A): int {
        if (count($A) === 2) {
            return $A[0][0] * $A[1][1] - $A[0][1] * $A[1][0];
        }
        return $A[0][0] * ($A[1][1] * $A[2][2] - $A[1][2] * $A[2][1])
             - $A[0][1] * ($A[1][0] * $A[2][2] - $A[1][2] * $A[2][0])
             + $A[0][2] * ($A[1][0] * $A[2][1] - $A[1][1] * $A[2][0]);
    }

    /** [d, −b; −c, a]: the inverse of a 2 × 2 matrix before it is divided by the determinant. */
    private static function adj(array $A): array {
        return [[$A[1][1], -$A[0][1]], [-$A[1][0], $A[0][0]]];
    }

    /** k times the n × n identity. */
    private static function eye(int $n = 2, int $k = 1): array {
        $M = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $M[$i][$j] = $i === $j ? $k : 0;
            }
        }
        return $M;
    }

    /** A 2 × 2 matrix of nonzero whole numbers whose determinant is one of $dets; null if none turns up. */
    private static function withDet(array $dets, int $min = -5, int $max = 6): ?array {
        for ($try = 0; $try < 3000; $try++) {
            $A = self::rnd(2, 2, $min, $max, true);
            if (in_array(self::det($A), $dets, true)) {
                return $A;
            }
        }
        return null;
    }

    /** A number written small and low: "₂₃" for 23. */
    private static function sub(int $n): string {
        return strtr((string)$n, ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '4' => '₄', '5' => '₅', '6' => '₆', '7' => '₇', '8' => '₈', '9' => '₉']);
    }

    /** "3A − 2B", "2x − y + 3z", "R2 − 3R1" from [[3, 'A'], [−2, 'B']]: a term with 0 is left out, a 1 is not written. A coefficient may be the letter 'k'. */
    private static function terms(array $terms): string {
        $text = '';
        foreach ($terms as [$c, $s]) {
            if ($c === 0) {
                continue;
            }
            $body = is_string($c) ? $c . $s : (abs($c) === 1 && $s !== '' ? '' : (string)abs($c)) . $s;
            $negative = !is_string($c) && $c < 0;
            $text .= $text === '' ? ($negative ? '−' : '') . $body : ($negative ? ' − ' : ' + ') . $body;
        }
        return $text === '' ? '0' : $text;
    }

    /** An equation of a system: "2x − y + 3z = 7". The constant may be the letter 'k'. */
    private static function eq(array $coefs, $const, array $vars = ['x', 'y', 'z']): string {
        $terms = [];
        foreach (array_values($coefs) as $i => $c) {
            $terms[] = [$c, $vars[$i]];
        }
        return self::terms($terms) . ' = ' . (is_string($const) ? $const : self::m($const));
    }

    /** The equations of a system, each on its own line, from its coefficients and its constants. */
    private static function system(array $A, array $B): string {
        $lines = [];
        foreach ($A as $i => $row) {
            $lines[] = self::eq($row, $B[$i]);
        }
        return implode("\n", $lines);
    }

    private static function entryOf(int $i, int $j, string $of): string {
        return "\nWhat is the entry in row $i, column $j of $of?";
    }

    /** Five matrices (or sentences) to choose from: the wrong ones are matrices, or text already written. */
    private static function mcM(string $kind, string $prompt, $right, array $wrong, ?array $given): ?array {
        $text = static fn($w): string => is_string($w) ? $w : self::ans($w);
        return self::mc($kind, ltrim($prompt, "\n") . self::NOTE, $text($right), array_map($text, $wrong), $given);
    }

    private static function ask(string $prompt): string {
        return ltrim($prompt, "\n");
    }

    // ---- 1. vocabulary, addition, scalar multiples ---------------------------------------

    private static function gen_mat_basics(): ?array {
        $kind = self::pick(['dimensions', 'count', 'entry', 'entry name', 'equal one', 'equal two', 'type', 'type', 'sum', 'sum entry', 'scalar', 'combo', 'combo entry',
                            'solve X', 'solve X entry', 'undefined', 'like terms']);
        if ($kind === 'dimensions') {
            [$rows, $cols] = self::pick([[2, 3], [3, 2], [2, 4], [4, 2], [3, 4], [4, 3]]);
            $A = self::rnd($rows, $cols, -9, 9);
            $n = $rows * $cols;
            return self::mc('dimensions of a matrix', self::ask(self::named('A', $A) . "\nWhat are the dimensions of A?"), "$rows × $cols",
                ["$cols × $rows", "$rows × $rows", "$cols × $cols", "$n × 1", "1 × $n", "$n × $n"], ['A' => $A]);
        }
        if ($kind === 'count') {
            [$rows, $cols] = [self::r(2, 6), self::r(2, 7)];
            $n = $rows * $cols;
            $ask = self::pick(['entries', 'rows', 'columns']);
            if ($ask === 'entries') {
                return self::whole('number of entries', "How many entries does a $rows × $cols matrix have?", $n, ['rows' => $rows, 'cols' => $cols, 'ask' => $ask]);
            }
            return self::whole('rows or columns from the number of entries', $ask === 'columns'
                ? "A matrix has $n entries and $rows rows. How many columns does it have?"
                : "A matrix has $n entries and $cols columns. How many rows does it have?", $ask === 'columns' ? $cols : $rows, ['rows' => $rows, 'cols' => $cols, 'ask' => $ask]);
        }
        if ($kind === 'entry' || $kind === 'entry name') {
            [$rows, $cols] = self::pick([[3, 3], [3, 4], [2, 4], [4, 3], [2, 3]]);
            $A = array_chunk(array_slice(self::shuffled(range(-9, 12)), 0, $rows * $cols), $cols);
            [$i, $j] = [self::r(1, $rows), self::r(1, $cols)];
            if ($i === $j) {
                return null;
            }
            $name = static fn(int $r, int $c): string => 'a' . self::sub($r) . self::sub($c);
            if ($kind === 'entry') {
                return self::whole('the entry in a given row and column', self::ask(self::named('A', $A) . "\nWhat is the entry " . $name($i, $j) . '?'), $A[$i - 1][$j - 1], ['A' => $A, 'i' => $i, 'j' => $j]);
            }
            $others = [];
            for ($r = 1; $r <= max($rows, $cols); $r++) {
                for ($c = 1; $c <= max($rows, $cols); $c++) {
                    $others[] = $name($r, $c);
                }
            }
            return self::mcFirst('the name of an entry', self::ask(self::named('A', $A) . "\nWhich entry of A is " . self::m($A[$i - 1][$j - 1]) . '?'), $name($i, $j), [$name($j, $i)], $others,
                ['A' => $A, 'value' => $A[$i - 1][$j - 1]]);
        }
        if ($kind === 'equal one' || $kind === 'equal two') {
            [$x, $y] = [self::r(-6, 8), self::r(-6, 8)];
            $B = self::rnd(2, 2, -9, 9);
            $A = $B;
            $at = self::shuffled([[0, 0], [0, 1], [1, 0], [1, 1]]);
            if ($kind === 'equal one') {
                [$a, $b, $c, $d] = [self::pick([1, 2, 3, -1, -2]), self::nz(-9, 9), self::pick([1, 2, 3, 4, -1]), self::nz(-9, 9)];
                $A[$at[0][0]][$at[0][1]] = self::poly([$a, $b]);
                $B[$at[0][0]][$at[0][1]] = $a * $x + $b;
                $A[$at[1][0]][$at[1][1]] = self::poly([$c, $d], 'y');
                $B[$at[1][0]][$at[1][1]] = $c * $y + $d;
            } else {
                [[$p, $q], [$s, $t]] = self::pick([[[1, 1], [1, -1]], [[2, 1], [1, -1]], [[1, 2], [1, -1]], [[1, 1], [2, -1]], [[1, 1], [1, -2]]]);
                $A[$at[0][0]][$at[0][1]] = self::terms([[$p, 'x'], [$q, 'y']]);
                $B[$at[0][0]][$at[0][1]] = $p * $x + $q * $y;
                $A[$at[1][0]][$at[1][1]] = self::terms([[$s, 'x'], [$t, 'y']]);
                $B[$at[1][0]][$at[1][1]] = $s * $x + $t * $y;
            }
            $ask = self::pick(['x', 'y', 'x + y']);
            return self::whole($kind === 'equal one' ? 'equal matrices, a letter in each of two entries' : 'equal matrices, both letters in each of two entries',
                'The matrices A and B are equal.' . self::named('A', $A) . self::named('B', $B) . "\nWhat is $ask?", ['x' => $x, 'y' => $y, 'x + y' => $x + $y][$ask], ['ask' => $ask, 'B' => $B]);
        }
        if ($kind === 'type') {
            [$a, $b, $c, $d, $e, $f] = array_slice(self::shuffled([-7, -5, -4, -3, -2, 2, 3, 4, 5, 6, 8, 9]), 0, 6);
            $I = self::ans(self::eye());
            $types = [
                'an identity matrix' => [self::pick([$I, self::ans(self::eye(3))]),
                    ['[0, 1; 1, 0]', '[1, 1; 1, 1]', '[0, 0; 0, 0]', '[1, 0; 0, 0]', '[1, 0, 0; 0, 1, 0]', '[1, 1; 0, 1]', '[−1, 0; 0, −1]']],
                'a zero matrix' => [self::pick(['[0, 0; 0, 0]', '[0, 0, 0; 0, 0, 0]']),
                    [$I, '[0, 1; 1, 0]', '[1, 1; 1, 1]', self::ans([[0, 0], [0, $a]]), self::ans([[$b, 0], [0, 0]]), '[1, −1; −1, 1]']],
                'a diagonal matrix' => [self::ans([[$a, 0], [0, $d]]),
                    [self::ans([[0, $a], [$d, 0]]), self::ans([[$a, $b], [0, $d]]), self::ans([[$a, 0], [$c, $d]]), self::ans([[$a, $d]]), self::ans([[$a], [$d]]), self::ans([[$a, $a], [$d, $d]]), self::ans([[$a, 0, 0], [0, $d, 0]])]],
                'a row matrix' => [self::ans([[$a, $b, $c]]),
                    [self::ans([[$a], [$b], [$c]]), self::ans([[$a, 0], [0, $b]]), self::ans([[$a, $b], [$c, $d]]), self::ans([[$a, $b, $c], [$d, $e, $f]]), self::ans([[$a, $b], [$a, $b]]), self::ans([[$a, 0, 0], [0, $b, 0], [0, 0, $c]])]],
                'a column matrix' => [self::ans([[$a], [$b], [$c]]),
                    [self::ans([[$a, $b, $c]]), self::ans([[$a, 0], [0, $b]]), self::ans([[$a, $b], [$c, $d]]), self::ans([[$a, $b], [$c, $d], [$e, $f]]), self::ans([[$a, $a], [$b, $b]]), self::ans([[$a, 0, 0], [0, $b, 0], [0, 0, $c]])]],
                'a square matrix' => [self::pick([self::ans([[$a, $b], [$c, $d]]), self::ans([[$a, $b, 0], [$c, $d, $e], [$f, 1, $a]])]),
                    [self::ans([[$a, $b, $c], [$d, $e, $f]]), self::ans([[$a, $b], [$c, $d], [$e, $f]]), self::ans([[$a, $b, $c, $d]]), self::ans([[$a], [$b]]), self::ans([[$e, $f]]), self::ans([[$a], [$b], [$c]])]],
            ];
            $type = self::pick(array_keys($types));
            return self::mc("which is $type", "Which of these is $type?" . self::NOTE, $types[$type][0], $types[$type][1], ['type' => $type]);
        }
        if ($kind === 'sum' || $kind === 'sum entry') {
            [$rows, $cols] = $kind === 'sum' ? [2, 2] : [2, 3];
            [$A, $B] = [self::rnd($rows, $cols, -9, 9), self::rnd($rows, $cols, -9, 9)];
            $s = self::pick([1, -1, -1]);
            $expr = $s > 0 ? 'A + B' : 'A − B';
            $right = self::comb($A, $B, 1, $s);
            $given = ['A' => $A, 'B' => $B, 'p' => 1, 'q' => $s];
            if ($kind === 'sum entry') {
                [$i, $j] = [self::r(1, $rows), self::r(1, $cols)];
                return self::whole("one entry of $expr", self::ask(self::named('A', $A) . self::named('B', $B) . self::entryOf($i, $j, $expr)), $right[$i - 1][$j - 1], $given + ['i' => $i, 'j' => $j]);
            }
            return self::mcM($expr, self::named('A', $A) . self::named('B', $B) . "\nWhat is $expr?", $right,
                [self::comb($A, $B, 1, -$s), self::comb($A, $B, -1, 1), self::comb($A, self::absM($B), 1, $s), self::mul($A, $B),
                 self::comb(self::absM($A), self::absM($B), 1, $s), [[$A[0][0] * $B[0][0], $A[0][1] * $B[0][1]], [$A[1][0] * $B[1][0], $A[1][1] * $B[1][1]]]], $given);
        }
        if ($kind === 'scalar') {
            $A = self::rnd(2, self::pick([2, 3]), -9, 9);
            $k = self::pick([-5, -4, -3, -2, 2, 3, 4, 5, 6]);
            $firstRow = $A;
            $firstRow[0] = array_map(static fn(int $a): int => $k * $a, $A[0]);
            $corner = $A;
            $corner[0][0] *= $k;
            return self::mcM('a scalar multiple', self::named('A', $A) . "\nWhat is " . self::m($k) . 'A?', self::scale($A, $k),
                [$firstRow, $corner, self::scale($A, -$k), self::each($A, static fn(int $a): int => $a + $k), self::scale(self::absM($A), abs($k)), self::scale(self::absM($A), $k)],
                ['A' => $A, 'B' => $A, 'p' => $k, 'q' => 0]);
        }
        if ($kind === 'combo' || $kind === 'combo entry') {
            [$rows, $cols] = $kind === 'combo' ? [2, 2] : [2, 3];
            [$A, $B] = [self::rnd($rows, $cols, -6, 6), self::rnd($rows, $cols, -6, 6)];
            [$p, $q] = [self::pick([2, 3, 4, 5]), self::pick([2, 3, 4, -2, -3, -2, -3, -5])];
            $expr = self::terms([[$p, 'A'], [$q, 'B']]);
            $right = self::comb($A, $B, $p, $q);
            $given = ['A' => $A, 'B' => $B, 'p' => $p, 'q' => $q];
            if ($kind === 'combo entry') {
                [$i, $j] = [self::r(1, $rows), self::r(1, $cols)];
                return self::whole('one entry of pA + qB', self::ask(self::named('A', $A) . self::named('B', $B) . self::entryOf($i, $j, $expr)), $right[$i - 1][$j - 1], $given + ['i' => $i, 'j' => $j]);
            }
            return self::mcM('pA + qB', self::named('A', $A) . self::named('B', $B) . "\nWhat is $expr?", $right,
                [self::comb($A, $B, $p, -$q), self::comb($A, $B, $p, $q <=> 0), self::comb($A, $B, 1, $q), self::comb($A, $B, $p, ($q <=> 0) * $p), self::comb($A, self::absM($B), $p, $q)], $given);
        }
        if ($kind === 'solve X' || $kind === 'solve X entry') {
            [$k, $s] = [self::pick([2, 3, 4, -2, 5]), self::pick([1, -1])];
            [$X, $A] = [self::rnd(2, 2, -5, 6), self::rnd(2, 2, -9, 9)];
            $B = self::comb($X, $A, $k, $s);
            $equation = self::terms([[$k, 'X'], [$s, 'A']]) . ' = B';
            $given = ['A' => $A, 'B' => $B, 'k' => $k, 's' => $s];
            if ($kind === 'solve X entry') {
                [$i, $j] = [self::r(1, 2), self::r(1, 2)];
                return self::whole('one entry of the solution of kX + A = B', self::ask(self::named('A', $A) . self::named('B', $B) . "\nThe matrix X satisfies $equation." . self::entryOf($i, $j, 'X')), $X[$i - 1][$j - 1], $given + ['i' => $i, 'j' => $j]);
            }
            $diff = self::comb($B, $A, 1, -$s);         // kX
            $sum = self::comb($B, $A, 1, $s);
            return self::mc('solve kX + A = B for X', self::ask(self::named('A', $A) . self::named('B', $B) . "\nSolve for the matrix X: $equation") . self::NOTE, self::ans($X),
                [self::ans($diff), self::ans($sum, $k), self::ans(self::scale($diff, -1), $k), self::ans(self::scale($diff, $k)), self::ans(self::comb($B, $A, 1, -$s * $k), $k), self::ans($sum)], $given);
        }
        if ($kind === 'undefined') {
            [$m, $n] = self::pick([[2, 3], [3, 2], [2, 4], [3, 4], [4, 3], [1, 3], [4, 2]]);
            $other = self::pick([[$m, $n], [$n, $m], [$n, $m], [$m, $m], [$n, $n]]);
            $expr = self::pick(['A + B', 'A − B', 'B − A']);
            $same = $other === [$m, $n];
            $none = "$expr is not defined";
            return self::mc($same ? 'a sum that is defined' : 'a sum that is not defined', "A is $m × $n and B is {$other[0]} × {$other[1]}. What are the dimensions of $expr?", $same ? "$m × $n" : $none,
                [$none, "$m × $n", "$n × $m", "$m × $m", "$n × $n", ($m + $other[0]) . ' × ' . ($n + $other[1]), (2 * $m) . ' × ' . (2 * $n)], ['dims' => [[$m, $n], $other]]);
        }
        // Collecting like terms: 3A + 2B − A + 5B.
        [$a1, $b1, $a2, $b2] = [self::r(2, 6), self::pick([2, 3, 4, 5, -2, -3]), self::nz(-5, 5), self::nz(-6, 6)];
        [$p, $q] = [$a1 + $a2, $b1 + $b2];
        if ($p === 0 || $q === 0) {
            return null;
        }
        $wrong = [];
        foreach ([[$a1 - $a2, $q], [$p, $b1 - $b2], [$a1 - $a2, $b1 - $b2], [$q, $p], [abs($a1) + abs($a2), abs($b1) + abs($b2)], [$p, -$q], [-$p, $q]] as [$u, $v]) {
            if ($u !== 0 && $v !== 0) {
                $wrong[] = self::terms([[$u, 'A'], [$v, 'B']]);
            }
        }
        if ($p + $q !== 0) {
            $wrong[] = self::m($p + $q) . 'AB';
        }
        $all = [[$a1, 'A'], [$b1, 'B'], [$a2, 'A'], [$b2, 'B']];
        return self::mc('collecting like terms', 'A and B are 2 × 2 matrices. Simplify: ' . self::terms($all), self::terms([[$p, 'A'], [$q, 'B']]), $wrong, ['terms' => $all]);
    }

    // ---- 2. multiplication ---------------------------------------------------------------

    private static function gen_mat_multiply(): ?array {
        $kind = self::pick(['dims', 'dims', 'triple', 'both orders', 'product', 'product', 'entry', 'rect', 'rect entry', 'row column', 'not defined', 'column', 'xy', 'xy', 'zero', 'identity', 'bank', 'bank']);
        if ($kind === 'bank') {
            return self::bank('ha2_mat_multiply');
        }
        if ($kind === 'dims' || $kind === 'triple') {
            [$a, $b, $c] = self::shuffled(self::pick([[2, 3, 4], [2, 3, 4], [1, 2, 3], [2, 3, 5], [2, 4, 5], [1, 3, 4]]));
            $dims = ['A' => [$a, $b], 'B' => [$b, $c], 'C' => $kind === 'triple' ? [$c, $a] : self::pick([[$c, $a], [$c, $a], [$a, $a], [$b, $a], [$c, $c]])];
            $letters = self::shuffled(['A', 'B', 'C']);
            if ($kind === 'dims') {
                array_pop($letters);
            }
            $product = implode('', $letters);
            $defined = true;
            for ($i = 0; $i + 1 < count($letters); $i++) {
                $defined = $defined && $dims[$letters[$i]][1] === $dims[$letters[$i + 1]][0];
            }
            [$first, $last] = [$dims[$letters[0]], $dims[$letters[count($letters) - 1]]];
            $none = "$product is not defined";
            $rest = [];
            foreach (array_unique([$a, $b, $c]) as $u) {
                foreach (array_unique([$a, $b, $c]) as $v) {
                    $rest[] = "$u × $v";
                }
            }
            return self::mcFirst(($kind === 'triple' ? 'a product of three: ' : 'a product: ') . ($defined ? 'its dimensions' : 'not defined'),
                "A is $a × $b, B is $b × $c and C is {$dims['C'][0]} × {$dims['C'][1]}. What are the dimensions of $product?", $defined ? "{$first[0]} × {$last[1]}" : $none,
                [$none, "{$first[0]} × {$last[1]}", "{$last[1]} × {$first[0]}", "{$first[1]} × {$last[0]}"], $rest, ['dims' => $dims, 'product' => $product]);
        }
        if ($kind === 'both orders') {
            [$m, $n] = self::pick([[2, 3], [3, 2], [2, 4], [3, 4], [1, 3], [4, 2]]);
            $case = self::r(0, 4);
            [$dA, $dB] = [[[$n, $n], [$n, $n]], [[$m, $n], [$n, $m]], [[$m, $n], [$n, $n]], [[$n, $n], [$m, $n]], [[$m, $n], [$m, $n]]][$case];
            return self::fixed('AB and BA: which exist', "A is {$dA[0]} × {$dA[1]} and B is {$dB[0]} × {$dB[1]}. Which is true?",
                ['AB and BA are both defined, and have the same dimensions', 'AB and BA are both defined, with different dimensions', 'only AB is defined', 'only BA is defined', 'neither AB nor BA is defined'],
                $case, ['dims' => ['A' => $dA, 'B' => $dB]]);
        }
        if ($kind === 'product' || $kind === 'entry') {
            [$A, $B] = [self::rnd(2, 2, -5, 6), self::rnd(2, 2, -5, 6)];
            $ask = self::pick(['AB', 'AB', 'BA']);
            [$P, $Q] = $ask === 'AB' ? [$A, $B] : [$B, $A];
            $right = self::mul($P, $Q);
            $given = ['A' => $A, 'B' => $B, 'ask' => $ask];
            if ($kind === 'entry') {
                [$i, $j] = [self::r(1, 2), self::r(1, 2)];
                return self::whole('one entry of a 2 × 2 product', self::ask(self::named('A', $A) . self::named('B', $B) . self::entryOf($i, $j, $ask)), $right[$i - 1][$j - 1], $given + ['i' => $i, 'j' => $j]);
            }
            $entrywise = [[$A[0][0] * $B[0][0], $A[0][1] * $B[0][1]], [$A[1][0] * $B[1][0], $A[1][1] * $B[1][1]]];
            return self::mcM("a 2 × 2 product, $ask", self::named('A', $A) . self::named('B', $B) . "\nWhat is $ask?", $right,
                [self::mul($Q, $P), $entrywise, self::mul($P, self::tr($Q)), self::mul(self::tr($P), $Q), self::comb($A, $B, 1, 1), self::mul(self::absM($P), $Q)], $given);
        }
        if ($kind === 'rect' || $kind === 'rect entry') {
            [$A, $B] = [self::rnd(2, 3, -4, 5), self::rnd(3, 2, -4, 5)];
            $right = self::mul($A, $B);
            $given = ['A' => $A, 'B' => $B, 'ask' => 'AB'];
            if ($kind === 'rect entry') {
                [$i, $j] = [self::r(1, 2), self::r(1, 2)];
                return self::whole('one entry of a 2 × 3 by 3 × 2 product', self::ask(self::named('A', $A) . self::named('B', $B) . self::entryOf($i, $j, 'AB')), $right[$i - 1][$j - 1], $given + ['i' => $i, 'j' => $j]);
            }
            $twoTerms = self::mul([array_slice($A[0], 0, 2), array_slice($A[1], 0, 2)], [$B[0], $B[1]]);
            $tB = self::tr($B);
            $entrywise = self::each([[0, 1, 2], [3, 4, 5]], static fn(int $at): int => $A[intdiv($at, 3)][$at % 3] * $tB[intdiv($at, 3)][$at % 3]);
            return self::mcM('a 2 × 3 by 3 × 2 product', self::named('A', $A) . self::named('B', $B) . "\nWhat is AB?", $right,
                [self::tr($right), self::mul($B, $A), 'AB is not defined', $twoTerms, self::mul(self::absM($A), $B), $entrywise], $given);
        }
        if ($kind === 'row column') {
            [$A, $B] = [self::rnd(1, 3, -6, 7), self::rnd(3, 1, -6, 7)];
            return self::whole('a row times a column', self::ask(self::named('A', $A) . self::named('B', $B) . "\nAB is a 1 × 1 matrix. What is its one entry?"), self::mul($A, $B)[0][0],
                ['A' => $A, 'B' => $B, 'ask' => 'AB', 'i' => 1, 'j' => 1]);
        }
        if ($kind === 'not defined') {
            [$A, $B] = [self::rnd(2, 3, -4, 5), self::rnd(2, 3, -4, 5)];
            $entrywise = self::each([[0, 1, 2], [3, 4, 5]], static fn(int $at): int => $A[intdiv($at, 3)][$at % 3] * $B[intdiv($at, 3)][$at % 3]);
            return self::mcM('a product that is not defined, with numbers', self::named('A', $A) . self::named('B', $B) . "\nWhat is AB?", 'AB is not defined',
                [$entrywise, self::mul($A, self::tr($B)), self::mul(self::tr($A), $B), self::comb($A, $B, 1, 1), self::mul(self::tr($B), $A)], ['A' => $A, 'B' => $B, 'ask' => 'AB']);
        }
        if ($kind === 'column') {
            $cols = self::pick([2, 2, 3]);
            [$A, $v] = [self::rnd(2, $cols, -5, 6), self::rnd($cols, 1, -5, 6, true)];
            $right = self::mul($A, $v);
            $wrong = [[$right[1], $right[0]], self::mul(self::absM($A), $v), self::scale($right, -1), [[$A[0][0] * $v[0][0]], [$A[1][1] * $v[1][0]]]];
            if ($cols === 2) {
                $wrong[] = self::mul(self::tr($A), $v);
                $wrong[] = [[$A[0][0] * $v[0][0], $A[0][1] * $v[1][0]], [$A[1][0] * $v[0][0], $A[1][1] * $v[1][0]]];
            } else {
                $wrong[] = 'Av is not defined';
                $wrong[] = self::mul([array_slice($A[0], 0, 2), array_slice($A[1], 0, 2)], [$v[0], $v[1]]);
            }
            return self::mcM('a matrix times a column', self::named('A', $A) . self::named('v', $v) . "\nWhat is Av?", $right, $wrong, ['A' => $A, 'v' => $v]);
        }
        if ($kind === 'xy') {
            $A = self::rnd(2, 2, -4, 5);
            [$x, $y] = [self::r(-6, 7), self::r(-6, 7)];
            if (self::det($A) === 0) {
                return null;
            }
            $B = self::mul($A, [[$x], [$y]]);
            $ask = self::pick(['x', 'y', 'x + y']);
            return self::whole('x and y from a matrix product', self::ask(self::named('A', $A) . self::named('X', [['x'], ['y']]) . self::named('B', $B) . "\nIf AX = B, what is $ask?"),
                ['x' => $x, 'y' => $y, 'x + y' => $x + $y][$ask], ['A' => $A, 'B' => $B, 'ask' => $ask]);
        }
        if ($kind === 'zero') {
            // A has proportional rows, and the columns of B are sent to 0 by it.
            [$a, $b, $k, $s, $t] = [self::nz(-3, 3), self::nz(-3, 3), self::pick([-2, -1, 2, 3]), self::nz(-2, 3), self::nz(-2, 3)];
            $A = [[$a, $b], [$k * $a, $k * $b]];
            $B = [[$b * $s, $b * $t], [-$a * $s, -$a * $t]];
            $pair = static fn(array $P, array $Q): string => 'A = ' . self::ans($P) . ' and B = ' . self::ans($Q);
            $zero = [[0, 0], [0, 0]];
            $wrong = [];
            foreach ([[$B, $A], [$A, [[$b * $s, $b * $t], [$a * $s, $a * $t]]], [[[$a, 0], [0, $b]], [[0, $s], [$t, 0]]], [$A, $A], [$A, [[$a * $s, $a * $t], [-$b * $s, -$b * $t]]],
                      [$A, self::tr($B)], [[[$a, $a], [$a, $a]], [[$s, $s], [$s, $s]]]] as [$P, $Q]) {
                if (self::mul($P, $Q) !== $zero && $P !== $zero && $Q !== $zero) {
                    $wrong[] = $pair($P, $Q);
                }
            }
            return self::mc('two nonzero matrices whose product is zero', 'Two matrices that are not zero can have a product that is the zero matrix. For which pair is AB the zero matrix?' . self::NOTE, $pair($A, $B), $wrong, ['zero product' => true]);
        }
        // The identity.
        $A = self::rnd(2, 2, -9, 9, true);
        if ($A[0][0] === 1 || $A[1][1] === 1) {
            return null;
        }
        $ask = self::pick(['AI', 'IA']);
        return self::mcM('times the identity', self::named('A', $A) . self::named('I', self::eye()) . "\nWhat is $ask?", $A,
            [self::eye(), [[0, 0], [0, 0]], [[$A[0][0], 0], [0, $A[1][1]]], self::comb($A, self::eye(), 1, 1), self::scale($A, 2), self::tr($A)], ['A' => $A, 'I' => self::eye(), 'ask' => $ask]);
    }

    // ---- 3. powers ---------------------------------------------------------------------------

    private static function power(array $A, int $n): array {
        $P = self::eye(count($A));
        for ($i = 0; $i < $n; $i++) {
            $P = self::mul($P, $A);
        }
        return $P;
    }

    private static function gen_mat_powers(): ?array {
        $kind = self::pick(['square', 'square', 'square entry', 'cube', 'rotation', 'rotation', 'involution', 'diagonal', 'shear', 'zeroth', 'polynomial', 'polynomial', 'polynomial entry', 'square only', 'bank', 'bank']);
        if ($kind === 'bank') {
            return self::bank('ha2_mat_powers');
        }
        if ($kind === 'square' || $kind === 'square entry') {
            $A = self::rnd(2, 2, -4, 5);
            if (self::r(1, 3) === 1) {
                $A[1][0] = 0;
            }
            [[$a, $b], [$c, $d]] = $A;
            $right = self::mul($A, $A);
            if ($kind === 'square entry') {
                [$i, $j] = [self::r(1, 2), self::r(1, 2)];
                return self::whole('one entry of A²', self::ask(self::named('A', $A) . self::entryOf($i, $j, 'A²')), $right[$i - 1][$j - 1], ['A' => $A, 'power' => 2, 'i' => $i, 'j' => $j]);
            }
            return self::mcM('A²', self::named('A', $A) . "\nWhat is A²?", $right,
                [self::each($A, static fn(int $e): int => $e * $e), self::scale($A, 2), self::mul($A, self::tr($A)), self::mul(self::tr($A), $A), [[$a * $a, $b * ($a + $d)], [$c * ($a + $d), $d * $d]]], ['A' => $A, 'power' => 2]);
        }
        if ($kind === 'cube') {
            $A = self::r(1, 2) === 1 ? [[self::nz(-2, 3), self::nz(-3, 3)], [0, self::nz(-2, 3)]] : self::rnd(2, 2, -2, 2);
            $sq = self::each($A, static fn(int $e): int => $e * $e);
            return self::mcM('A³', self::named('A', $A) . "\nWhat is A³?", self::power($A, 3),
                [self::each($A, static fn(int $e): int => $e ** 3), self::power($A, 2), self::scale($A, 3), self::mul($sq, $A), self::mul($A, $sq), self::power($A, 4)], ['A' => $A, 'power' => 3]);
        }
        if ($kind === 'rotation') {
            $A = self::pick([[[0, -1], [1, 0]], [[0, -1], [1, 0]], [[0, 1], [-1, 0]]]);
            $n = self::r(5, 60);
            $options = ['[1, 0; 0, 1]', '[0, −1; 1, 0]', '[−1, 0; 0, −1]', '[0, 1; −1, 0]', '[0, 0; 0, 0]'];
            $right = array_search(self::ans(self::power($A, $n % 4)), $options, true);
            return self::fixed('a high power of a quarter turn', self::ask(self::named('A', $A) . "\nWhat is " . self::pw('A', $n) . '? (Work out A², A³ and A⁴ first: there is a pattern.)') . self::NOTE, $options, (int)$right,
                ['A' => $A, 'power' => $n], true);
        }
        if ($kind === 'involution') {
            $A = self::pick([[[0, 1], [1, 0]], [[1, 0], [0, -1]], [[-1, 0], [0, 1]], [[2, 3], [-1, -2]], [[3, 4], [-2, -3]], [[2, -3], [1, -2]], [[0, -1], [-1, 0]], [[3, -2], [4, -3]], [[5, 4], [-6, -5]]]);
            $n = self::r(6, 45);
            return self::mcM('a high power of a matrix whose square is I', self::named('A', $A) . "\nWhat is " . self::pw('A', $n) . '? (Work out A² first.)', $n % 2 === 0 ? self::eye() : $A,
                [self::eye(), $A, self::scale($A, -1), self::eye(2, -1), [[0, 0], [0, 0]], self::tr($A), self::scale($A, $n)], ['A' => $A, 'power' => $n]);
        }
        if ($kind === 'diagonal') {
            [$a, $d] = array_slice(self::shuffled([-3, -2, -1, 2, 3]), 0, 2);
            $n = self::r(3, 5);
            $D = static fn(int $u, int $v): array => [[$u, 0], [0, $v]];
            $A = $D($a, $d);
            return self::mcM('a power of a diagonal matrix', self::named('A', $A) . "\nWhat is " . self::pw('A', $n) . '?', $D($a ** $n, $d ** $n),
                [$D($n * $a, $n * $d), $D(abs($a) ** $n, abs($d) ** $n), $D(($a <=> 0) * abs($a) ** $n, ($d <=> 0) * abs($d) ** $n), $D($a ** ($n - 1), $d ** ($n - 1)), $D($a ** ($n + 1), $d ** ($n + 1)),
                 $D($a ** $n, $d), $D($a, $d ** $n), [[$a ** $n, $n], [$n, $d ** $n]]], ['A' => $A, 'power' => $n]);
        }
        if ($kind === 'shear') {
            $k = self::nz(-3, 4);
            $n = abs($k) === 1 ? self::r(8, 40) : self::r(4, 7);
            $upper = self::r(1, 3) > 1;
            $S = static fn(int $corner, int $diag = 1): array => $upper ? [[$diag, $corner], [0, $diag]] : [[$diag, 0], [$corner, $diag]];
            $A = $S($k);
            return self::mcM('a high power of [1, k; 0, 1]', self::named('A', $A) . "\nWhat is " . self::pw('A', $n) . '? (Work out A² and A³ first: there is a pattern.)', $S($n * $k),
                [$S($k ** $n), $S($n * $k, $n), $A, $S($n + $k), $S($k, $n), $S($n * $k, 0) === $A ? $A : $S(-$n * $k), $S($k * ($n - 1))], ['A' => $A, 'power' => $n]);
        }
        if ($kind === 'zeroth') {
            $A = self::rnd(2, 2, -9, 9, true);
            if ($A === [[1, 1], [1, 1]]) {
                return null;
            }
            return self::fixed('A⁰', self::ask(self::named('A', $A) . "\nWhat is A⁰?") . self::NOTE, ['[1, 0; 0, 1]', '[0, 0; 0, 0]', '[1, 1; 1, 1]', self::ans($A), 'A⁰ is not defined'], 0, ['A' => $A, 'power' => 0], true);
        }
        if ($kind === 'polynomial' || $kind === 'polynomial entry') {
            $A = self::rnd(2, 2, -3, 4);
            [$p, $q] = [self::pick([-5, -4, -3, -2, -1, 2, 3]), self::nz(-6, 6)];
            $expr = 'A²' . ($p < 0 ? ' − ' : ' + ') . (abs($p) === 1 ? '' : abs($p)) . 'A' . ($q < 0 ? ' − ' : ' + ') . (abs($q) === 1 ? '' : abs($q)) . 'I';
            $sq = self::mul($A, $A);
            $with = static fn(array $S, int $u, array $Q): array => self::comb(self::comb($S, $A, 1, $u), $Q, 1, 1);
            $right = $with($sq, $p, self::eye(2, $q));
            $given = ['A' => $A, 'p' => $p, 'q' => $q];
            if ($kind === 'polynomial entry') {
                [$i, $j] = [self::r(1, 2), self::r(1, 2)];
                return self::whole('one entry of a polynomial in A', self::ask(self::named('A', $A) . self::entryOf($i, $j, $expr)), $right[$i - 1][$j - 1], $given + ['i' => $i, 'j' => $j]);
            }
            return self::mcM('a polynomial in A', self::named('A', $A) . "\nWhat is $expr?", $right,
                [$with($sq, $p, [[$q, $q], [$q, $q]]), $with(self::each($A, static fn(int $e): int => $e * $e), $p, self::eye(2, $q)), $with($sq, $p, [[0, 0], [0, 0]]), $with($sq, -$p, self::eye(2, $q)),
                 $with($sq, $p, self::eye(2, -$q)), $with(self::each($A, static fn(int $e): int => $e * $e), $p, [[$q, $q], [$q, $q]])], $given);
        }
        // Only a square matrix has powers.
        [$m, $n] = self::pick([[2, 3], [3, 2], [2, 4], [3, 4], [3, 3], [2, 2], [4, 4], [1, 3], [3, 1]]);
        $none = 'A² is not defined';
        return self::mc($m === $n ? 'the dimensions of A², A square' : 'A² of a matrix that is not square', "A is $m × $n. What are the dimensions of A²?", $m === $n ? "$m × $n" : $none,
            [$none, "$m × $n", "$n × $m", "$m × $m", "$n × $n", ($m * $m) . ' × ' . ($n * $n), (2 * $m) . ' × ' . (2 * $n), ($m * $n) . ' × ' . ($m * $n)], ['dims' => [$m, $n]]);
    }

    // ---- 4. determinants -----------------------------------------------------------------------

    private static function gen_mat_determinants(): ?array {
        $kind = self::pick(['two', 'two', 'three', 'three', 'singular', 'singular', 'x from det', 'swap', 'row times', 'matrix times', 'add multiple', 'product', 'product', 'triangular', 'proportional', 'proportional', 'bank']);
        if ($kind === 'bank') {
            return self::bank('ha2_mat_determinants');
        }
        if ($kind === 'two') {
            $A = self::rnd(2, 2, -9, 9, true);
            return self::whole('a 2 × 2 determinant', self::ask(self::named('A', $A) . "\nWhat is det A?"), self::det($A), ['A' => $A]);
        }
        if ($kind === 'three') {
            $A = self::rnd(3, 3, -3, 4);
            foreach (array_slice(self::shuffled(range(0, 8)), 0, self::r(2, 3)) as $at) {
                $A[intdiv($at, 3)][$at % 3] = 0;
            }
            return self::whole('a 3 × 3 determinant', self::ask(self::named('A', $A) . "\nWhat is det A?"), self::det($A), ['A' => $A]);
        }
        if ($kind === 'singular') {
            // (x − p)(x − q) − bc has the roots r1 and r2.
            [$r1, $r2, $p] = [self::r(-6, 7), self::r(-6, 7), self::r(-5, 5)];
            $q = $r1 + $r2 - $p;
            $bc = $p * $q - $r1 * $r2;
            $divisors = array_values(array_filter([1, 2, 3, 4, 5, 6, -1, -2, -3, -4], static fn(int $u): bool => $bc % $u === 0));
            if ($r1 === $r2 || $bc === 0 || abs($q) > 9) {
                return null;
            }
            $b = self::pick($divisors);
            $c = intdiv($bc, $b);
            if (abs($c) > 12) {
                return null;
            }
            [$xp, $xq] = [self::poly([1, -$p]), self::poly([1, -$q])];
            $A = self::r(1, 4) === 1 ? [[$b, $xp], [$xq, $c]] : [[$xp, $b], [$c, $xq]];
            $set = static function (array $values): array {
                $values = array_values(array_unique($values));
                sort($values);
                return [$values === [] ? 'no value of x' : implode(' or ', array_map(static fn(int $v): string => 'x = ' . self::m($v), $values)), $values];
            };
            $word = self::pick(['A is singular', 'A is not invertible', 'A has no inverse', 'det A = 0']);
            [$right, $key] = $set([$r1, $r2]);
            return self::choices('singular: a quadratic in x', self::ask(self::named('A', $A) . "\nFind all values of x for which $word."), $right, $key,
                array_map($set, [[-$r1, -$r2], [$r1], [$r2], [], [$p, $q], [-$p, -$q], [$r1, -$r2], [-$r1, $r2]]), ['singular' => true]);
        }
        if ($kind === 'x from det') {
            [$x, $at] = [self::r(-8, 8), self::r(0, 3)];
            $A = self::rnd(2, 2, -7, 8, true);
            $A[intdiv($at, 2)][$at % 2] = $x;
            $D = self::det($A);
            $A[intdiv($at, 2)][$at % 2] = 'x';
            return self::whole('x from the determinant', self::ask(self::named('A', $A) . "\nIf det A = " . self::m($D) . ', what is x?'), $x, ['det' => $D]);
        }
        if (in_array($kind, ['swap', 'row times', 'matrix times', 'add multiple'], true)) {
            [$n, $d] = [self::pick([2, 3, 3, 4]), self::nz(-9, 9)];
            [$i, $j] = array_slice(self::shuffled(range(1, $n)), 0, 2);
            $k = self::pick([-4, -3, -2, 2, 3, 4, 5]);
            $start = "A is a $n × $n matrix with det A = " . self::m($d) . '. ';
            if ($kind === 'swap') {
                [$lo, $hi] = [min($i, $j), max($i, $j)];
                $what = self::pick(['rows', 'rows', 'columns']);
                return self::whole("two $what swapped", $start . "B is A with $what $lo and $hi swapped. What is det B?", -$d, ['n' => $n, 'det' => $d, 'op' => ['swap ' . $what, $lo, $hi]]);
            }
            if ($kind === 'row times') {
                return self::whole('one row multiplied by k', $start . "B is A with row $i multiplied by " . self::m($k) . '. What is det B?', $k * $d, ['n' => $n, 'det' => $d, 'op' => ['row times', $i, $k]]);
            }
            if ($kind === 'add multiple') {
                return self::whole('a multiple of one row added to another', $start . 'B is A with ' . abs($k) . " times row $i " . ($k > 0 ? 'added to' : 'subtracted from') . " row $j. What is det B?", $d,
                    ['n' => $n, 'det' => $d, 'op' => ['add', $i, $j, $k]]);
            }
            [$n, $d, $k] = [self::pick([2, 3, 3]), self::nz(-5, 5), self::pick([2, 3, -1, -2, 2, -1])];
            return self::whole('the whole matrix multiplied by k', "A is a $n × $n matrix with det A = " . self::m($d) . '. What is det(' . self::coef($k) . 'A)?', $k ** $n * $d, ['n' => $n, 'det' => $d, 'op' => ['all times', $k]]);
        }
        if ($kind === 'product') {
            [$a, $b, $n] = [self::pick([-5, -4, -3, -2, 2, 3, 4, 5, 6]), self::pick([-6, -5, -3, -2, -1, 2, 3, 4, 7]), self::pick([2, 3])];
            $form = self::pick(['AB', 'BA', 'A²', 'A³', 'A⁻¹', 'A⁻¹B', 'AB⁻¹', 'A²B']);
            if ($form === 'A³' && abs($a) > 3) {
                return null;
            }
            [$num, $den] = ['AB' => [$a * $b, 1], 'BA' => [$a * $b, 1], 'A²' => [$a * $a, 1], 'A³' => [$a ** 3, 1], 'A⁻¹' => [1, $a], 'A⁻¹B' => [$b, $a], 'AB⁻¹' => [$a, $b], 'A²B' => [$a * $a * $b, 1]][$form];
            $two = str_contains($form, 'B');
            return self::typed("the determinant of $form", ($two ? "A and B are $n × $n matrices with det A = " . self::m($a) . ' and det B = ' . self::m($b) : "A is a $n × $n matrix with det A = " . self::m($a)) . ". What is det($form)?",
                $num / $den, self::frac($num, $den), ['n' => $n, 'a' => $a, 'b' => $b, 'form' => $form]);
        }
        if ($kind === 'triangular') {
            $type = self::r(1, 4);
            if ($type === 1) {
                $k = self::pick([1, 1, 2, 3, -1, -2, 4]);
                return self::whole($k === 1 ? 'the determinant of the identity' : 'the determinant of k times the identity', self::ask(self::named('A', self::eye(3, $k)) . "\nWhat is det A?"), $k ** 3, ['A' => self::eye(3, $k)]);
            }
            $A = self::rnd(3, 3, -5, 6, true);
            foreach ([[1, 0], [2, 0], [2, 1]] as [$i, $j]) {
                if ($type === 2) {
                    $A[$i][$j] = 0;
                } else {
                    $A[$j][$i] = 0;
                }
            }
            foreach ([0, 1, 2] as $i) {
                $A[$i][$i] = self::nz(-3, 4);
            }
            return self::whole('a triangular 3 × 3 determinant', self::ask(self::named('A', $A) . "\nWhat is det A?"), self::det($A), ['A' => $A]);
        }
        // Two rows that are proportional (the determinant is 0), or that only look it.
        $n = self::pick([2, 3, 3]);
        $A = self::rnd($n, $n, -3, 4, true);
        [$i, $j] = array_slice(self::shuffled(range(0, $n - 1)), 0, 2);
        $k = self::pick([1, 2, -1, 3, -2]);
        $A[$j] = array_map(static fn(int $a): int => $k * $a, $A[$i]);
        $nearly = self::r(1, 3) === 1;
        if ($nearly) {
            $A[$j][self::r(0, $n - 1)] += self::pick([1, -1]);
        }
        return self::whole($nearly ? 'rows that are nearly proportional' : 'two proportional rows', self::ask(self::named('A', $A) . "\nWhat is det A?"), self::det($A), ['A' => $A]);
    }

    // ---- 5. inverses ---------------------------------------------------------------------------

    private static function gen_mat_inverses(): ?array {
        $kind = self::pick(['one', 'minus one', 'fractions', 'fractions', 'entry', 'no inverse', 'has inverse', 'x', 'x', 'k', 'from kI', 'diagonal', 'product', 'product', 'bank', 'bank']);
        if ($kind === 'bank') {
            return self::bank('ha2_mat_inverses');
        }
        if (in_array($kind, ['one', 'minus one', 'fractions', 'entry'], true)) {
            $A = self::withDet(['one' => [1], 'minus one' => [-1], 'fractions' => [2, 3, 4, 5, 6, 8, 10, -2, -3, -4, -5, -6], 'entry' => [2, 3, 4, 5, 7, -2, -3, -4, -1, 1]][$kind]);
            if ($A === null) {
                return null;
            }
            [[$a, $b], [$c, $d]] = $A;
            $D = self::det($A);
            $adj = self::adj($A);
            if ($kind === 'entry') {
                [$i, $j] = [self::r(1, 2), self::r(1, 2)];
                return self::typed('one entry of the inverse', self::ask(self::named('A', $A) . self::entryOf($i, $j, 'A⁻¹')), $adj[$i - 1][$j - 1] / $D, self::frac($adj[$i - 1][$j - 1], $D),
                    ['A' => $A, 'i' => $i, 'j' => $j], ['/'], 'a whole number or a fraction like −3/2');
            }
            $wrong = [self::ans($adj), self::ans([[$a, -$b], [-$c, $d]], $D), self::ans([[$d, $b], [$c, $a]], $D), self::ans([[-$d, $b], [$c, -$a]], $D), self::ans([[$d, -$c], [-$b, $a]], $D),
                      '[' . self::frac(1, $a) . ', ' . self::frac(1, $b) . '; ' . self::frac(1, $c) . ', ' . self::frac(1, $d) . ']'];
            if ($a * $d + $b * $c !== 0) {
                $wrong[] = self::ans($adj, $a * $d + $b * $c);
            }
            return self::mc(['one' => 'the inverse, determinant 1', 'minus one' => 'the inverse, determinant −1', 'fractions' => 'the inverse, with fractions'][$kind],
                self::ask(self::named('A', $A) . "\nWhat is A⁻¹?") . self::NOTE, self::ans($adj, $D), $wrong, ['A' => $A]);
        }
        if ($kind === 'no inverse' || $kind === 'has inverse') {
            [$a, $b, $c, $d] = array_slice(self::shuffled([-6, -5, -4, -3, -2, 2, 3, 4, 5, 6, 7]), 0, 4);
            $k = self::pick([2, 3, -2, -1, -3]);
            $singular = [[[$a, $b], [$k * $a, $k * $b]], [[$c, $k * $c], [$d, $k * $d]], [[$a, $b], [$a, $b]], [[$a, $b], [0, 0]], [[$c, 0], [$d, 0]], [[0, 0], [0, 0]], [[$d, $d], [$d, $d]]];
            $invertible = [[[$a, $b], [-$k * $a, $k * $b]], [[0, $b], [$c, 0]], [[$a, $b], [0, $d]], [[$a, 0], [0, $d]], [[$c, $d], [-$d, $c]], [[$b, $a], [$a, -$b]], [[1, 0], [0, 1]]];
            if ($kind === 'no inverse') {
                return self::mcM('which matrix has no inverse', 'Which of these matrices has NO inverse?', self::pick(array_slice($singular, 0, 2)), $invertible, ['want' => 'singular']);
            }
            return self::mcM('which matrix has an inverse', 'Which of these matrices has an inverse?', self::pick(array_slice($invertible, 0, 3)), $singular, ['want' => 'invertible']);
        }
        if ($kind === 'x') {
            [$p, $q, $k] = [self::nz(-5, 5), self::nz(-5, 5), self::nz(-3, 3)];
            $A = [[$p, $q], [$k * $p, $k * $q]];
            [$at, $s] = [self::r(0, 3), self::pick([0, 0, 0, 1, 2, 3, -1, -2, -4])];
            $x = $A[intdiv($at, 2)][$at % 2] + $s;
            $A[intdiv($at, 2)][$at % 2] = self::poly([1, -$s]);
            return self::whole('the x for which there is no inverse', self::ask(self::named('A', $A) . "\nFor what value of x does A have no inverse?"), $x, ['singular' => true]);
        }
        if ($kind === 'k' || $kind === 'from kI') {
            $A = self::withDet([2, 3, 4, 5, 6, 7, -2, -3, -4, -5, -6]);
            if ($A === null) {
                return null;
            }
            $B = self::adj($A);
            $k = self::det($A);
            if ($kind === 'k') {
                return self::whole('AB = kI: find k', self::ask(self::named('A', $A) . self::named('B', $B) . "\nThe product AB is k times the identity matrix. What is k?"), $k, ['A' => $A, 'B' => $B]);
            }
            return self::mc('the inverse, from AB = kI', self::ask(self::named('A', $A) . self::named('B', $B) . "\nMultiplying them gives" . self::named('AB', self::eye(2, $k)) . "\nWhat is A⁻¹?") . self::NOTE, self::ans($B, $k),
                [self::ans($B), self::ans($A, $k), self::ans(self::scale($B, $k)), self::ans($B, -$k), self::ans(self::eye(), $k), self::ans(self::tr($B), $k)], ['A' => $A, 'B' => $B, 'AB' => self::eye(2, $k)]);
        }
        if ($kind === 'diagonal') {
            [$a, $d] = array_slice(self::shuffled([-5, -4, -3, -2, 2, 3, 4, 5, 6]), 0, 2);
            $D = static fn(string $u, string $v): string => "[$u, 0; 0, $v]";
            $A = [[$a, 0], [0, $d]];
            return self::mc('the inverse of a diagonal matrix', self::ask(self::named('A', $A) . "\nWhat is A⁻¹?") . self::NOTE, $D(self::frac(1, $a), self::frac(1, $d)),
                [$D(self::m(-$a), self::m(-$d)), $D(self::m($d), self::m($a)), $D(self::frac(1, $d), self::frac(1, $a)), $D(self::frac(1, $a * $d), self::frac(1, $a * $d)),
                 '[0, ' . self::frac(1, $a) . '; ' . self::frac(1, $d) . ', 0]', $D(self::frac(-1, $a), self::frac(-1, $d)), $D(self::m($a), self::m($d))], ['A' => $A]);
        }
        // The inverse of a product: the order reverses, and each factor is inverted.
        $letters = self::r(1, 3) === 1 ? ['A', 'B', 'C'] : self::pick([['A', 'B'], ['A', 'B'], ['B', 'A'], ['P', 'Q']]);
        $n = count($letters);
        $flags = array_map(static fn(): bool => self::r(1, 3) === 1, $letters);
        $write = static function (array $order, array $inverted) use ($letters): string {
            $text = '';
            foreach ($order as $at) {
                $text .= $letters[$at] . ($inverted[$at] ? '⁻¹' : '');
            }
            return $text;
        };
        $flip = array_map(static fn(bool $f): bool => !$f, $flags);
        [$same, $back] = [range(0, $n - 1), array_reverse(range(0, $n - 1))];
        $expr = $write($same, $flags);
        $rest = [];
        for ($mask = 0; $mask < 2 ** $n; $mask++) {
            $inv = array_map(static fn(int $at): bool => ($mask >> $at) % 2 === 1, $same);
            array_push($rest, $write($same, $inv), $write($back, $inv));
        }
        return self::mcFirst('the inverse of a product of ' . ($n === 2 ? 'two' : 'three'), ($n === 2 ? min($letters) . ' and ' . max($letters) : 'A, B and C') . " are invertible matrices of the same size. Which is always equal to ($expr)⁻¹?",
            $write($back, $flip), [$write($same, $flip), $write($back, $flags), $expr], $rest, ['factors' => array_map(null, $letters, $flags)]);
    }

    // ---- 6. matrix equations, systems, Cramer's Rule --------------------------------------------

    private const SYMBOLIC = [
        ['AX = B', 'A⁻¹B', ['BA⁻¹', 'AB', 'BA', 'AB⁻¹', 'B⁻¹A', 'B − A']],
        ['XA = B', 'BA⁻¹', ['A⁻¹B', 'AB', 'BA', 'AB⁻¹', 'B⁻¹A', 'B − A']],
        ['PXQ = R', 'P⁻¹RQ⁻¹', ['Q⁻¹RP⁻¹', 'P⁻¹Q⁻¹R', 'RP⁻¹Q⁻¹', 'PRQ', 'R(PQ)⁻¹', '(PQ)⁻¹R']],
        ['AXB = C', 'A⁻¹CB⁻¹', ['B⁻¹CA⁻¹', 'A⁻¹B⁻¹C', 'CA⁻¹B⁻¹', 'ACB', 'C(AB)⁻¹', '(AB)⁻¹C']],
        ['AX + B = C', 'A⁻¹(C − B)', ['(C − B)A⁻¹', 'A⁻¹C − B', 'A⁻¹(C + B)', 'A⁻¹(B − C)', 'A(C − B)', 'CA⁻¹ − B']],
        ['XA − B = C', '(C + B)A⁻¹', ['A⁻¹(C + B)', 'CA⁻¹ + B', '(C − B)A⁻¹', '(C + B)A', 'A⁻¹C + B']],
        ['A⁻¹X = B', 'AB', ['BA', 'A⁻¹B', 'BA⁻¹', 'B⁻¹A', 'AB⁻¹']],
        ['XA⁻¹ = B', 'BA', ['AB', 'A⁻¹B', 'BA⁻¹', 'B⁻¹A', 'AB⁻¹']],
        ['ABX = C', 'B⁻¹A⁻¹C', ['A⁻¹B⁻¹C', 'CB⁻¹A⁻¹', 'CA⁻¹B⁻¹', 'ABC', 'C(AB)⁻¹']],
        ['XAB = C', 'CB⁻¹A⁻¹', ['CA⁻¹B⁻¹', 'B⁻¹A⁻¹C', 'A⁻¹B⁻¹C', 'CAB', '(AB)⁻¹C']],
    ];

    /** A 2 × 2 system with whole coefficients that are not 0, a determinant that is not 0, and the solution (x, y): [A, B (a list)]. */
    private static function system2(int $x, int $y, int $min = -5, int $max = 6): array {
        do {
            $A = self::rnd(2, 2, $min, $max, true);
        } while (self::det($A) === 0);
        return [$A, [$A[0][0] * $x + $A[0][1] * $y, $A[1][0] * $x + $A[1][1] * $y]];
    }

    private static function gen_mat_equations(): ?array {
        $kind = self::pick(['symbolic', 'symbolic', 'coefficients', 'coefficients three', 'solve', 'solve', 'column', 'XA', 'AX', 'det zero', 'det zero', 'k unique', 'k many', 'cramer which', 'cramer det', 'cramer value', 'bank', 'bank']);
        if ($kind === 'bank') {
            return self::bank('ha2_mat_equations');
        }
        if ($kind === 'symbolic') {
            [$equation, $right, $wrong] = self::pick(self::SYMBOLIC);
            preg_match_all('/[A-Z]/', str_replace('X', '', $equation), $m);
            $letters = array_values(array_unique($m[0]));
            $last = array_pop($letters);
            return self::mc("solve $equation for X", implode(', ', $letters) . " and $last are invertible matrices of the same size. Solve for X, keeping the order of the factors: $equation", "X = $right",
                array_map(static fn(string $w): string => "X = $w", $wrong), ['equation' => $equation]);
        }
        if ($kind === 'coefficients') {
            [$A, $B] = self::system2(self::r(-5, 6), self::r(-5, 6));
            $A[self::r(0, 1)][self::r(0, 1)] = self::pick([1, -1]);
            if (self::det($A) === 0 || $A[0][1] === $A[1][0]) {
                return null;
            }
            return self::mcM('the coefficient matrix of a 2 × 2 system', self::system($A, $B) . "\nThe system is written AX = B, where X is the column of x and y. Which matrix is A?", $A,
                [self::tr($A), [[$A[0][0], $A[0][1], $B[0]], [$A[1][0], $A[1][1], $B[1]]], self::absM($A), [[$B[0]], [$B[1]]], [[$A[0][1], $A[0][0]], [$A[1][1], $A[1][0]]], [[$A[0][0], $B[0]], [$A[1][0], $B[1]]]],
                ['coefficients' => true]);
        }
        if ($kind === 'coefficients three') {
            $A = self::rnd(3, 3, -4, 5, true);
            // One variable is missing from one equation (never the last one in it, so that closing the gap gives another matrix).
            $row = self::r(0, 2);
            $A[$row][self::r(0, 1)] = 0;
            $A[self::r(0, 2)][self::r(0, 2)] = self::pick([1, -1]);
            if ($A[$row][0] !== 0 && $A[$row][1] !== 0) {
                return null;
            }
            $B = [self::r(-9, 9), self::r(-9, 9), self::r(-9, 9)];
            $packed = array_map(static function (array $r): array {
                $kept = array_values(array_filter($r, static fn(int $c): bool => $c !== 0));
                return array_pad($kept, 3, 0);
            }, $A);
            $augmented = $A;
            foreach ($B as $i => $b) {
                $augmented[$i][] = $b;
            }
            return self::mcM('the coefficient matrix of a 3 × 3 system', self::system($A, $B) . "\nThe system is written AX = B, where X is the column of x, y and z. Which matrix is A?", $A,
                [self::tr($A), $packed, self::absM($A), $augmented, array_map('array_reverse', $A), self::absM($packed)], ['coefficients' => true]);
        }
        if ($kind === 'solve') {
            [$x, $y] = [self::r(-6, 8), self::r(-6, 8)];
            [$A, $B] = self::system2($x, $y);
            $ask = self::pick(['x', 'y', 'x + y']);
            return self::whole('solve a 2 × 2 system', 'Solve the system (with the inverse of the coefficient matrix, or any way you like):' . "\n" . self::system($A, $B) . "\nWhat is $ask?",
                ['x' => $x, 'y' => $y, 'x + y' => $x + $y][$ask], ['ask' => $ask]);
        }
        if ($kind === 'column' || $kind === 'XA' || $kind === 'AX') {
            $A = self::withDet([1, -1], -4, 5);
            if ($A === null) {
                return null;
            }
            [[$a, $b], [$c, $d]] = $A;
            $adj = self::adj($A);
            if ($kind === 'column') {
                $X = self::rnd(2, 1, -6, 7, true);
                $B = self::mul($A, $X);
                return self::mcM('AX = B, with X a column', self::named('A', $A) . self::named('B', $B) . "\nSolve AX = B for the column X.", $X,
                    [self::mul($A, $B), [$X[1], $X[0]], self::scale($X, -1), self::mul([[$a, -$b], [-$c, $d]], $B), self::mul($adj, $B), self::mul([[$d, $b], [$c, $a]], $B)], ['A' => $A, 'B' => $B, 'equation' => 'AX = B']);
            }
            $X = self::rnd(2, 2, -3, 4);
            $inverse = self::scale($adj, self::det($A));           // the determinant is 1 or −1
            if ($kind === 'XA') {
                $B = self::mul($X, $A);
                return self::mcM('XA = B, with numbers', self::named('A', $A) . self::named('B', $B) . "\nSolve XA = B for the matrix X.", $X,
                    [self::mul($inverse, $B), self::mul($B, $A), self::mul($A, $B), self::mul($B, $adj), self::tr($X), self::scale($X, -1)], ['A' => $A, 'B' => $B, 'equation' => 'XA = B']);
            }
            $B = self::mul($A, $X);
            return self::mcM('AX = B, with numbers', self::named('A', $A) . self::named('B', $B) . "\nSolve AX = B for the matrix X.", $X,
                [self::mul($B, $inverse), self::mul($A, $B), self::mul($B, $A), self::mul($adj, $B), self::tr($X), self::scale($X, -1)], ['A' => $A, 'B' => $B, 'equation' => 'AX = B']);
        }
        if ($kind === 'det zero') {
            $case = self::pick([0, 1, 1, 2, 2]);
            [$a, $b, $e, $t] = [self::nz(-5, 6), self::nz(-5, 6), self::nz(-9, 9), self::pick([2, 3, -1, -2, -3])];
            if ($case === 0) {
                [$A, $B] = self::system2(self::r(-5, 5), self::r(-5, 5));
            } else {
                $A = [[$a, $b], [$t * $a, $t * $b]];
                $B = [$e, $t * $e + ($case === 1 ? self::nz(-4, 4) : 0)];
                if (self::r(1, 2) === 1) {
                    [$A, $B] = [array_reverse($A), array_reverse($B)];
                }
            }
            return self::fixed(['a system with det A ≠ 0', 'det A = 0: no solution', 'det A = 0: infinitely many solutions'][$case], self::system($A, $B) . "\nA is the coefficient matrix of this system. Which is true?",
                ['det A ≠ 0: exactly one solution', 'det A = 0: no solution', 'det A = 0: infinitely many solutions', 'det A ≠ 0: no solution', 'det A = 0: exactly one solution'], $case, ['count' => true]);
        }
        if ($kind === 'k unique' || $kind === 'k many') {
            [$a, $b, $e, $t] = [self::nz(-5, 6), self::nz(-5, 6), self::nz(-7, 7), self::pick([2, 3, -1, -2, -3, 4])];
            $A = [[$a, $b], [$t * $a, $t * $b]];
            $B = [$e, $t * $e];
            if ($kind === 'k many') {
                $row = self::r(0, 1);
                $k = $B[$row];
                $B[$row] = 'k';
                return self::whole('the k for which there are infinitely many solutions', 'For what value of k does this system have infinitely many solutions?' . "\n" . self::system($A, $B), $k, ['k' => 'many']);
            }
            $B = [self::r(-9, 9), self::r(-9, 9)];
            $at = self::r(0, 3);
            $k = $A[intdiv($at, 2)][$at % 2];
            $A[intdiv($at, 2)][$at % 2] = 'k';
            return self::whole('the k for which there is no unique solution', 'For what value of k does this system NOT have exactly one solution?' . "\n" . self::system($A, $B), $k, ['k' => 'not unique']);
        }
        // Cramer's Rule.
        [$A, $B] = self::system2(self::r(-5, 6), self::r(-5, 6));
        $B = $kind === 'cramer which' ? $B : [self::r(-9, 9), self::r(-9, 9)];
        [[$a, $b], [$c, $d]] = $A;
        [$e, $f] = $B;
        $v = self::pick(['x', 'y']);
        [$Ax, $Ay] = [[[$e, $b], [$f, $d]], [[$a, $e], [$c, $f]]];
        $Av = $v === 'x' ? $Ax : $Ay;
        if ($kind === 'cramer which') {
            return self::mcM("Cramer's Rule: which matrix is A_$v", self::system($A, $B) . "\nCramer's Rule says $v = det A_$v / det A, where A is the coefficient matrix. Which matrix is A_$v?", $Av,
                [$v === 'x' ? $Ay : $Ax, [[$a, $b], [$e, $f]], [[$e, $f], [$c, $d]], $A, [[$b, $e], [$d, $f]], [[$e, $a], [$f, $c]], self::tr($Av)], ['cramer' => $v]);
        }
        if ($kind === 'cramer det') {
            return self::whole("Cramer's Rule: the determinant of A_$v", self::system($A, $B) . "\nCramer's Rule says $v = det A_$v / det A, where A is the coefficient matrix. What is det A_$v?", self::det($Av), ['cramer' => $v]);
        }
        $D = self::det($A);
        return self::typed("Cramer's Rule: the value of $v", self::system($A, $B) . "\nSolve by Cramer's Rule ($v = det A_$v / det A). What is $v?", self::det($Av) / $D, self::frac(self::det($Av), $D), ['ask' => $v],
            ['/'], 'a whole number or a fraction like −7/3');
    }

    // ---- 7. augmented matrices and row reduction ---------------------------------------------------

    /** "R2 → R2 − 3R1": row $i becomes $ci of itself plus $cj of row $j. */
    private static function rowOp(int $i, int $ci, int $j, int $cj): string {
        return "R$i → " . self::terms([[$ci, "R$i"], [$cj, "R$j"]]);
    }

    /** A 3 × 3 system with whole solutions: [A, B (a list), [x, y, z]]; null when the numbers drawn do not suit. */
    private static function system3(): ?array {
        $A = self::rnd(3, 3, -3, 4);
        $A[0][0] = 1;
        $zeros = 0;
        foreach ($A as $row) {
            $zeros += count(array_keys($row, 0, true));
            if (count(array_keys($row, 0, true)) > 1) {
                return null;
            }
        }
        $D = self::det($A);
        if ($D === 0 || abs($D) > 20 || $zeros > 2) {
            return null;
        }
        $s = [self::r(-4, 5), self::r(-4, 5), self::r(-4, 5)];
        $B = array_map(static fn(array $row): int => $row[0] * $s[0] + $row[1] * $s[1] + $row[2] * $s[2], $A);
        return [$A, $B, $s];
    }

    private static function augment(array $A, array $B): array {
        foreach ($B as $i => $b) {
            $A[$i][] = $b;
        }
        return $A;
    }

    private static function gen_mat_row_reduction(): ?array {
        $kind = self::pick(['augmented', 'row equation', 'op row', 'op entry', 'scale', 'legal', 'legal', 'zero below', 'zero above', 'reduced', 'back', 'count', 'count', 'free', 'solve', 'solve', 'solve augmented']);
        if ($kind === 'augmented') {
            $rows = self::pick([2, 3]);
            $A = self::rnd($rows, 3, -5, 6, true);
            $row = self::r(0, $rows - 1);
            $A[$row][self::r(0, 1)] = 0;
            $A[self::r(0, $rows - 1)][self::r(0, 2)] = self::pick([1, -1]);
            if ($A[$row][0] !== 0 && $A[$row][1] !== 0) {
                return null;
            }
            $B = array_map(static fn(): int => self::nz(-9, 12), $A);
            $pack = static fn(array $r): array => array_pad(array_values(array_filter($r, static fn(int $c): bool => $c !== 0)), 3, 0);
            $neg = array_map(static fn(int $b): int => -$b, $B);
            $write = static fn(array $M, array $C): string => self::ans(self::augment($M, $C), 1, true);
            $front = [];
            foreach ($A as $i => $r) {
                $front[$i] = [$B[$i], ...$r];
            }
            return self::mc('the augmented matrix of a system', self::system($A, $B) . "\nWhich is the augmented matrix of this system (variables in the order x, y, z)?" . self::NOTE, $write($A, $B),
                [$write(array_map($pack, $A), $B), $write(self::absM($A), $B), $write($A, $neg), $write(array_map($pack, $A), $neg), self::ans($front, 1, true), $write(self::absM(array_map($pack, $A)), $B)], ['augmented' => true]);
        }
        if ($kind === 'row equation') {
            $M = self::rnd(3, 4, -5, 6, true);
            $row = self::r(0, 2);
            $M[$row][self::r(0, 1)] = 0;
            $M[self::r(0, 2)][self::r(0, 2)] = self::pick([1, -1, 0]);
            $coefs = array_slice($M[$row], 0, 3);
            $const = $M[$row][3];
            $kept = array_values(array_filter($coefs, static fn(int $c): bool => $c !== 0));
            if (count($kept) !== 2) {
                return null;
            }
            return self::mc('the equation a row stands for', "This is the augmented matrix of a system in x, y and z:\n" . self::stack($M, true) . "\nWhich equation does row " . ($row + 1) . ' stand for?', self::eq($coefs, $const),
                [self::eq(array_pad($kept, 3, 0), $const), self::eq($coefs, -$const), self::eq(array_reverse($coefs), $const), self::eq([...$kept, $const], 0), self::eq(array_map('abs', $coefs), $const), self::eq(array_pad($kept, 3, 0), -$const)],
                ['row' => $row + 1]);
        }
        if ($kind === 'op row' || $kind === 'op entry' || $kind === 'scale') {
            $rows = self::pick([2, 2, 3]);
            $M = self::rnd($rows, $rows + 1, -5, 6);
            [$i, $j] = array_slice(self::shuffled(range(1, $rows)), 0, 2);
            $k = self::pick([-4, -3, -2, -1, 1, 2, 3, 4, 5]);
            [$Ri, $Rj] = [$M[$i - 1], $M[$j - 1]];
            $lin = static fn(array $U, array $V, int $p, int $q): array => array_map(static fn(int $u, int $v): int => $p * $u + $q * $v, $U, $V);
            $start = "Apply the row operation to this augmented matrix:\n" . self::stack($M, true) . "\n";
            if ($kind === 'scale') {
                $k = self::pick([-3, -2, -1, 2, 3, 4]);
                $col = self::r(1, $rows + 1);
                return self::whole('multiplying a row by a number', $start . self::rowOp($i, $k, $j, 0) . "\nAfterwards, what is the entry in row $i, column $col?", $k * $Ri[$col - 1], ['op' => [$i, $k, $j, 0], 'row' => $i, 'col' => $col]);
            }
            $op = self::rowOp($i, 1, $j, $k);
            $new = $lin($Ri, $Rj, 1, $k);
            if ($kind === 'op entry') {
                $col = self::r(1, $rows + 1);
                return self::whole('a row operation: one entry of the new row', $start . $op . "\nAfterwards, what is the entry in row $i, column $col?", $new[$col - 1], ['op' => [$i, 1, $j, $k], 'row' => $i, 'col' => $col]);
            }
            $row = static fn(array $r): string => self::ans([$r], 1, true);
            $kept = $new;
            $kept[$rows] = $Ri[$rows];
            return self::mc('a row operation: the new row', $start . $op . "\nWhat is the new row $i?", $row($new),
                [$row($lin($Ri, $Rj, 1, -$k)), $row($kept), $row($lin($Rj, $Ri, 1, $k)), $row($lin($Ri, $Rj, $k, 1)), $row($Rj), $row($lin($Ri, array_map('abs', $Rj), 1, $k)), $row(array_map(static fn(int $u): int => $u + $k, $Ri))],
                ['op' => [$i, 1, $j, $k], 'row' => $i]);
        }
        if ($kind === 'legal') {
            $legal = ['swap two rows', 'multiply a row by −3', 'divide a row by 4', 'add 5 times row 1 to row 2', 'subtract row 3 from row 1', 'replace row 2 by row 2 − 2 × row 1', 'multiply a row by 1/2', 'swap row 1 and row 3'];
            $illegal = ['multiply a row by 0', 'add 2 to every entry of a row', 'swap two columns', 'square every entry of a row', 'multiply two rows together, entry by entry', 'multiply a column by 3', 'add column 1 to column 2', 'add 1 to every entry of the matrix'];
            if (self::r(1, 2) === 1) {
                return self::mc('which row operation is not legal', 'Which of these is NOT a legal row operation on an augmented matrix (one that always keeps the same solutions)?', self::pick($illegal), $legal, ['want' => 'illegal']);
            }
            return self::mc('which row operation is legal', 'Which of these is a legal row operation on an augmented matrix (one that always keeps the same solutions)?', self::pick($legal), $illegal, ['want' => 'legal']);
        }
        if ($kind === 'zero below') {
            $rows = self::pick([2, 3]);
            $M = self::rnd($rows, $rows + 1, -5, 6, true);
            $p = self::pick([1, 1, 1, 2, -1, 3, -2]);
            $M[0][0] = $p;
            $i = self::r(2, $rows);
            $k = self::nz(-4, 4);
            $M[$i - 1][0] = $k * $p;
            $other = $rows === 3 ? 5 - $i : $i;
            return self::mc('the operation that clears an entry below the pivot', "In this augmented matrix:\n" . self::stack($M, true) . "\nWhich row operation makes the entry in row $i, column 1 equal to 0?", self::rowOp($i, 1, 1, -$k),
                [self::rowOp($i, 1, 1, $k), self::rowOp(1, 1, $i, -$k), self::rowOp($i, abs($k) === 1 ? 2 : $k, 1, -1), self::rowOp($i, 1, 1, -$k * $p), self::rowOp($i, 1, 1, $k * $p), self::rowOp($i, 1, 1, $k > 0 ? -1 : 1),
                 self::rowOp($other, 1, 1, -$k), self::rowOp(1, 1, $i, $k)], ['target' => [$i, 1]]);
        }
        if ($kind === 'zero above') {
            [$a, $p, $q] = [self::pick([-5, -4, -3, -2, 2, 3, 4, 5]), self::r(-9, 9), self::nz(-6, 6)];
            $M = [[1, $a, $p], [0, 1, $q]];
            return self::mc('the operation that clears an entry above the pivot', "In this augmented matrix:\n" . self::stack($M, true) . "\nWhich row operation makes the entry in row 1, column 2 equal to 0?", self::rowOp(1, 1, 2, -$a),
                [self::rowOp(1, 1, 2, $a), self::rowOp(2, 1, 1, -$a), self::rowOp(2, 1, 1, $a), self::rowOp(1, $a, 2, -1), self::rowOp(1, 1, 2, $a > 0 ? -1 : 1), self::rowOp(2, $a, 1, -1)], ['target' => [1, 2]]);
        }
        if ($kind === 'reduced' || $kind === 'back') {
            $s = [self::r(-6, 7), self::r(-6, 7), self::r(-6, 7)];
            $A = self::eye(3);
            if ($kind === 'back') {
                [$A[0][1], $A[0][2], $A[1][2]] = [self::nz(-3, 3), self::r(-3, 3), self::nz(-3, 3)];
            }
            $B = array_map(static fn(array $row): int => $row[0] * $s[0] + $row[1] * $s[1] + $row[2] * $s[2], $A);
            $ask = $kind === 'back' ? self::pick(['x', 'x', 'y', 'x + y + z']) : self::pick(['x', 'y', 'z', 'x + y + z', 'x + y + z']);
            return self::whole($kind === 'back' ? 'back-substitution from row-echelon form' : 'reading the solution from reduced row-echelon form',
                "The augmented matrix of a system in x, y and z has been reduced to:\n" . self::stack(self::augment($A, $B), true) . "\nWhat is $ask?",
                ['x' => $s[0], 'y' => $s[1], 'z' => $s[2], 'x + y + z' => array_sum($s)][$ask], ['ask' => $ask]);
        }
        if ($kind === 'count') {
            [$a, $b, $c, $p, $q, $r] = [self::r(-4, 5), self::nz(-4, 5), self::nz(-4, 5), self::r(-6, 7), self::nz(-6, 7), self::nz(-6, 7)];
            $case = self::pick(['one', 'one, last row [0 0 k | 0]', 'none', 'none, after a pivot in z', 'none, with a zero row', 'z free', 'y free', 'y and z free']);
            [$M, $right] = [
                'one' => [[[1, $a, $b, $p], [0, 1, $c, $q], [0, 0, 1, $r]], 0],
                'one, last row [0 0 k | 0]' => [[[1, $a, $b, $p], [0, 1, $c, $q], [0, 0, $r, 0]], 0],
                'none' => [[[1, $a, $b, $p], [0, 1, $c, $q], [0, 0, 0, $r]], 1],
                'none, after a pivot in z' => [[[1, $a, $b, $p], [0, 0, 1, $q], [0, 0, 0, $r]], 1],
                'none, with a zero row' => [[[1, $a, $b, $p], [0, 0, 0, $r], [0, 0, 0, 0]], 1],
                'z free' => [[[1, $a, $b, $p], [0, 1, $c, $q], [0, 0, 0, 0]], 2],
                'y free' => [[[1, $a, $b, $p], [0, 0, 1, $q], [0, 0, 0, 0]], 3],
                'y and z free' => [[[1, $a, $b, $p], [0, 0, 0, 0], [0, 0, 0, 0]], 4],
            ][$case];
            return self::fixed("how many solutions: $case", "The augmented matrix of a system in x, y and z has been reduced to:\n" . self::stack($M, true) . "\nHow many solutions does the system have?",
                ['exactly one solution', 'no solution', 'infinitely many solutions: z is free', 'infinitely many solutions: y is free', 'infinitely many solutions: y and z are free'], $right, ['count' => true]);
        }
        if ($kind === 'free') {
            [$a, $b, $p, $q] = [self::nz(-5, 5), self::nz(-5, 5), self::r(-8, 9), self::r(-8, 9)];
            $M = [[1, 0, $a, $p], [0, 1, $b, $q], [0, 0, 0, 0]];
            $side = static fn(int $const, int $c): string => $const === 0 ? self::terms([[$c, 'z']]) : self::m($const) . ($c < 0 ? ' − ' : ' + ') . (abs($c) === 1 ? '' : abs($c)) . 'z';
            $set = static fn(int $u, int $v): string => 'x = ' . $side($p, $u) . ', y = ' . $side($q, $v) . ', z is any number';
            return self::mc('the solutions when a variable is free', "The augmented matrix of a system in x, y and z has been reduced to:\n" . self::stack($M, true) . "\nWhich describes all the solutions?", $set(-$a, -$b),
                [$set($a, $b), $set(-$a, $b), $set($a, -$b), 'x = ' . self::m($p) . ', y = ' . self::m($q) . ', z = 0 only', 'x = ' . self::m($p) . ', y = ' . self::m($q) . ', z is any number', 'no solution'], ['free' => 'z']);
        }
        $made = self::system3();
        if ($made === null) {
            return null;
        }
        [$A, $B, $s] = $made;
        $ask = self::pick(['x', 'y', 'z', 'x + y + z']);
        $answer = ['x' => $s[0], 'y' => $s[1], 'z' => $s[2], 'x + y + z' => array_sum($s)][$ask];
        if ($kind === 'solve') {
            return self::whole('solve a 3 × 3 system', "Solve the system (row reduction is the surest way):\n" . self::system($A, $B) . "\nWhat is $ask?", $answer, ['ask' => $ask]);
        }
        if (self::r(1, 2) === 1) {
            [$x, $y] = [self::r(-6, 8), self::r(-6, 8)];
            [$A, $B] = self::system2($x, $y);
            $ask = self::pick(['x', 'y', 'x + y']);
            return self::whole('solve from a 2 × 2 augmented matrix', "This is the augmented matrix of a system in x and y:\n" . self::stack(self::augment($A, $B), true) . "\nWhat is $ask?",
                ['x' => $x, 'y' => $y, 'x + y' => $x + $y][$ask], ['ask' => $ask]);
        }
        return self::whole('solve from a 3 × 3 augmented matrix', "This is the augmented matrix of a system in x, y and z:\n" . self::stack(self::augment($A, $B), true) . "\nWhat is $ask?", $answer, ['ask' => $ask]);
    }

    // ---- 8. transformations and applications -------------------------------------------------------

    /** The transformations with a name: [what it is, what is done to a point, its matrix]. */
    private const MOVES = [
        'x-axis' => ['a reflection in the x-axis', 'reflected in the x-axis', [[1, 0], [0, -1]]],
        'y-axis' => ['a reflection in the y-axis', 'reflected in the y-axis', [[-1, 0], [0, 1]]],
        'y = x' => ['a reflection in the line y = x', 'reflected in the line y = x', [[0, 1], [1, 0]]],
        'y = −x' => ['a reflection in the line y = −x', 'reflected in the line y = −x', [[0, -1], [-1, 0]]],
        'ccw' => ['a rotation of 90° counterclockwise about the origin', 'rotated 90° counterclockwise about the origin', [[0, -1], [1, 0]]],
        'cw' => ['a rotation of 90° clockwise about the origin', 'rotated 90° clockwise about the origin', [[0, 1], [-1, 0]]],
        'half' => ['a rotation of 180° about the origin', 'rotated 180° about the origin', [[-1, 0], [0, -1]]],
        'identity' => ['the identity: every point stays where it is', 'left where it is', [[1, 0], [0, 1]]],
    ];

    private static function gen_mat_transformations(): ?array {
        $kind = self::pick(['image', 'image', 'which matrix', 'which matrix', 'what it does', 'what it does', 'compose', 'compose', 'then', 'area', 'columns', 'linear', 'prices', 'interpret', 'transition', 'transition']);
        if ($kind === 'image') {
            $T = self::r(1, 3) === 1 ? self::pick(array_values(self::MOVES))[2] : self::rnd(2, 2, -3, 4);
            [$x, $y] = [self::nz(-6, 7), self::nz(-6, 7)];
            if (abs($x) === abs($y)) {
                return null;
            }
            [[$a, $b], [$c, $d]] = $T;
            return self::mc('the image of a point', self::ask(self::named('T', $T) . "\nWhat is the image of the point " . self::pt($x, $y) . ' under T?'), self::pt($a * $x + $b * $y, $c * $x + $d * $y),
                [self::pt($a * $x + $c * $y, $b * $x + $d * $y), self::pt($c * $x + $d * $y, $a * $x + $b * $y), self::pt($a * $x, $d * $y), self::pt(-$a * $x - $b * $y, -$c * $x - $d * $y),
                 self::pt(abs($a) * $x + abs($b) * $y, abs($c) * $x + abs($d) * $y), self::pt($y, $x), self::pt(-$x, -$y), self::pt($x, -$y), self::pt(-$x, $y), self::pt(-$y, $x), self::pt($y, -$x)], ['T' => $T, 'point' => [$x, $y]]);
        }
        if ($kind === 'which matrix' || $kind === 'what it does') {
            $k = self::r(2, 5);
            $moves = array_values(self::MOVES);
            $moves[] = ["a dilation by a factor of $k from the origin", '', [[$k, 0], [0, $k]]];
            $moves[] = ["a horizontal stretch by a factor of $k", '', [[$k, 0], [0, 1]]];
            $moves[] = ["a vertical stretch by a factor of $k", '', [[1, 0], [0, $k]]];
            $at = self::r(0, count($moves) - 1);
            [$name, , $M] = $moves[$at];
            $others = $moves;
            unset($others[$at]);
            $others = array_values($others);
            // The ones most easily confused come first: the same kind of move.
            $close = array_values(array_filter($others, static fn(array $o): bool => substr($o[0], 0, 8) === substr($name, 0, 8) || str_contains($o[0], 'stretch') && str_contains($name, 'dilation') || str_contains($o[0], 'dilation') && str_contains($name, 'stretch')));
            if ($kind === 'which matrix') {
                return self::mcFirst('the matrix of a named transformation', "Which matrix is $name?" . self::NOTE, self::ans($M), array_map(static fn(array $o): string => self::ans($o[2]), $close),
                    array_map(static fn(array $o): string => self::ans($o[2]), $others), ['move' => $name]);
            }
            return self::mcFirst('what a matrix does', self::ask(self::named('T', $M) . "\nWhat does T do to the points of the plane?"), $name, array_map(static fn(array $o): string => $o[0], $close),
                array_map(static fn(array $o): string => $o[0], $others), ['T' => $M]);
        }
        if ($kind === 'compose') {
            [$first, $second] = array_slice(self::shuffled(['x-axis', 'y-axis', 'y = x', 'y = −x', 'ccw', 'cw', 'half']), 0, 2);
            [$F, $S] = [self::MOVES[$first][2], self::MOVES[$second][2]];
            $right = self::mul($S, $F);
            if ($right === self::mul($F, $S)) {
                return null;
            }
            return self::mcFirst('one transformation, then another', 'A point is ' . self::MOVES[$first][1] . ', and THEN the result is ' . self::MOVES[$second][1] . '. Which one matrix does both?' . self::NOTE, self::ans($right),
                [self::ans(self::mul($F, $S)), self::ans($F), self::ans($S)], array_map(static fn(array $o): string => self::ans($o[2]), array_values(self::MOVES)), ['first' => self::MOVES[$first][1], 'second' => self::MOVES[$second][1]]);
        }
        if ($kind === 'then') {
            [$A, $B] = [self::rnd(2, 2, -2, 3), self::rnd(2, 2, -2, 3)];
            $entrywise = [[$A[0][0] * $B[0][0], $A[0][1] * $B[0][1]], [$A[1][0] * $B[1][0], $A[1][1] * $B[1][1]]];
            return self::mcM('A first, then B, with numbers', self::named('A', $A) . self::named('B', $B) . "\nEvery point is transformed by A first, and then the result is transformed by B. Which one matrix does both?", self::mul($B, $A),
                [self::mul($A, $B), self::comb($A, $B, 1, 1), $entrywise, self::mul(self::tr($B), $A), self::mul($B, self::tr($A)), $A, $B], ['A' => $A, 'B' => $B]);
        }
        if ($kind === 'area') {
            $T = self::rnd(2, 2, -4, 5);
            $D = self::det($T);
            if ($D === 0) {
                return null;
            }
            if (self::r(1, 3) === 1) {
                return self::whole('the area scale factor', self::ask(self::named('T', $T) . "\nT transforms every figure in the plane. By what factor does it multiply areas?"), abs($D), ['T' => $T, 'area' => 1]);
            }
            $S = self::r(2, 9);
            return self::whole('the area of an image', self::ask(self::named('T', $T) . "\nA triangle of area $S is transformed by T. What is the area of its image?"), abs($D) * $S, ['T' => $T, 'area' => $S]);
        }
        if ($kind === 'columns' || $kind === 'linear') {
            $T = self::rnd(2, 2, -4, 5);
            [[$a, $b], [$c, $d]] = $T;
            $start = 'A matrix T sends the point (1, 0) to ' . self::pt($a, $c) . ' and the point (0, 1) to ' . self::pt($b, $d) . '.';
            if ($kind === 'columns') {
                if ($b === $c) {
                    return null;
                }
                return self::mcM('a matrix from the images of (1, 0) and (0, 1)', $start . ' Which matrix is T?', $T,
                    [self::tr($T), [[$b, $a], [$d, $c]], [[$c, $d], [$a, $b]], [[$d, $b], [$c, $a]], self::scale($T, -1), [[$a, $d], [$c, $b]], [[$c, $a], [$d, $b]]], ['images' => [[$a, $c], [$b, $d]]]);
            }
            [$x, $y] = [self::nz(-5, 6), self::nz(-5, 6)];
            return self::mc('the image of a point, from the images of (1, 0) and (0, 1)', $start . ' Where does T send the point ' . self::pt($x, $y) . '?', self::pt($a * $x + $b * $y, $c * $x + $d * $y),
                [self::pt($a * $x + $c * $y, $b * $x + $d * $y), self::pt($c * $x + $d * $y, $a * $x + $b * $y), self::pt($a * $x, $d * $y), self::pt($a + $b + $x, $c + $d + $y), self::pt($a * $x + $b * $x, $c * $y + $d * $y),
                 self::pt(($a + $b) * $x, ($c + $d) * $y), self::pt($b * $x + $a * $y, $d * $x + $c * $y)], ['images' => [[$a, $c], [$b, $d]], 'point' => [$x, $y]]);
        }
        if ($kind === 'prices' || $kind === 'interpret') {
            [$one, $two] = self::pick([['Ana', 'Ben'], ['Maya', 'Leo'], ['Priya', 'Sam'], ['Omar', 'Zoe']]);
            $three = self::r(1, 3) === 1;
            $items = $three ? self::pick([['notebooks', 'pens', 'folders'], ['apples', 'pears', 'melons']]) : self::pick([['notebooks', 'pens'], ['shirts', 'hats'], ['bagels', 'muffins']]);
            $Q = self::rnd(2, count($items), 1, 9);
            $C = self::rnd(count($items), 1, 2, 9);
            $row = self::r(1, 2);
            $list = $three ? "{$items[0]}, {$items[1]} and {$items[2]}" : "{$items[0]} and {$items[1]}";
            $start = "A store sells $list. In the matrix Q, row 1 is what $one buys and row 2 is what $two buys, and the columns are the numbers of $list, in that order. The column C gives the price of one of each, in dollars, in the same order."
                   . self::named('Q', $Q) . self::named('C', $C);
            $who = [$one, $two][$row - 1];
            $other = [$two, $one][$row - 1];
            if ($kind === 'prices') {
                return self::whole('quantities times prices', $start . "\nWhat is the entry in row $row of the product QC?", self::mul($Q, $C)[$row - 1][0], ['Q' => $Q, 'C' => $C, 'row' => $row]);
            }
            return self::mc('what an entry of quantities times prices means', $start . "\nWhat does the entry in row $row of the product QC tell you?", "how many dollars $who spends in all",
                ["how many dollars $other spends in all", "how many things $who buys in all", "how many dollars all the {$items[0]} cost", "how many dollars all the {$items[1]} cost", "how many {$items[0]} $who buys", 'the price of one of each thing, added up'],
                ['names' => [$one, $two], 'row' => $row]);
        }
        // A process repeated: v₁ = Av₀, v₂ = Av₁.
        [$p, $q] = [self::pick([6, 7, 8, 9, 5]), self::pick([1, 2, 3, 4, 5])];
        $A = [[$p / 10, $q / 10], [(10 - $p) / 10, (10 - $q) / 10]];
        $v = [[100 * self::r(1, 9)], [100 * self::r(1, 9)]];
        [$step, $row] = [self::pick([1, 2, 2]), self::r(1, 2)];
        $next = static fn(array $u): array => [[intdiv($p * $u[0][0] + $q * $u[1][0], 10)], [intdiv((10 - $p) * $u[0][0] + (10 - $q) * $u[1][0], 10)]];
        $v1 = $next($v);
        $answer = ($step === 1 ? $v1 : $next($v1))[$row - 1][0];
        return self::whole($step === 1 ? 'a process: one step' : 'a process: two steps', self::ask('A process starts in the state v₀, and each step multiplies the state by A: v₁ = Av₀, and then v₂ = Av₁ (which is A²v₀).' . self::named('A', $A) . self::named('v₀', $v)
            . "\nWhat is the " . ($row === 1 ? 'top' : 'bottom') . ' entry of ' . ($step === 1 ? 'v₁' : 'v₂') . '?'), $answer, ['step' => $step, 'row' => $row]);
    }
}
