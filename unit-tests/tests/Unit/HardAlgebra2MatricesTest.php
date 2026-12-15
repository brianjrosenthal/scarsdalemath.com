<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * The matrices unit of "Hard Algebra II" (HardAlgebra2Matrices). The test has
 * matrix arithmetic of its own (on arrays of floats, with elimination where
 * the unit uses formulas) and reads every matrix back off the page: the
 * stacked rows of a question and the one-line "[2, −1; 5, 3]" of an answer.
 * An inverse is checked by multiplying, a solution by putting it into the
 * equations on the page, a fact about determinants on a concrete matrix, and
 * a rule about the order of factors on matrices that do not commute.
 */
final class HardAlgebra2MatricesTest extends TestCase
{
    use HardAlgebra2Checks;

    /** Matrices that do not commute, all invertible, for the questions asked in letters. */
    private const LETTERS = [
        'A' => [[2, 1], [1, 1]], 'B' => [[1, 2], [3, 5]], 'C' => [[0, 1], [-1, 3]],
        'P' => [[3, 1], [2, 1]], 'Q' => [[1, -1], [2, 3]], 'R' => [[2, 0], [1, -1]], 'I' => [[1, 0], [0, 1]],
    ];

    // ---- reading the page ---------------------------------------------------------------

    /** "[2, −1; 5, 3]", "[3; −2]", "[0, −7 | −11]" as rows of numbers; null for anything else. */
    private function pm(string $text): ?array
    {
        if (preg_match('/^\[([^\[\]]+)\]$/u', trim($text), $m) !== 1) {
            return null;
        }
        $rows = [];
        foreach (explode(';', $m[1]) as $row) {
            $cells = [];
            foreach (preg_split('/,|\|/u', $row) as $cell) {
                $value = $this->ev(trim($cell));
                if ($value === null) {
                    return null;
                }
                $cells[] = $value;
            }
            $rows[] = $cells;
        }
        foreach ($rows as $row) {
            if (count($row) !== count($rows[0])) {
                return null;
            }
        }
        return $rows;
    }

    /** The matrices that stand in a question, by name ('A', 'v₀'; '#0', '#1' for one with no name), their entries as written. */
    private function page(array $lines): array
    {
        $found = [];
        $name = null;
        $open = null;
        $unnamed = 0;
        foreach ($lines as $line) {
            if (preg_match('/^\[ (.+) \]$/u', $line, $m) === 1) {
                if ($open === null) {
                    $open = $name ?? '#' . $unnamed++;
                    $this->assertArrayNotHasKey($open, $found, "two matrices called $open");
                    $found[$open] = [];
                }
                $found[$open][] = preg_split('/\s+\|\s+|\s{2,}/u', $m[1]);
                continue;
            }
            $open = null;
            $name = preg_match('/^(\S+) =$/u', $line, $m) === 1 ? $m[1] : null;
        }
        foreach ($found as $key => $M) {
            foreach ($M as $row) {
                $this->assertCount(count($M[0]), $row, "the rows of $key are of one length");
            }
        }
        return $found;
    }

    /** A matrix read off the page as numbers (with numbers for its letters, if it has any). */
    private function vals(array $M, array $vars = []): array
    {
        return array_map(fn(array $row): array => array_map(function (string $e) use ($vars): float {
            $value = $this->ev($e, $vars);
            $this->assertNotNull($value, "cannot read the entry '$e'");
            return $value;
        }, $row), $M);
    }

    /** Every matrix on the page, as numbers. */
    private function numeric(array $lines): array
    {
        return array_map(fn(array $M): array => $this->vals($M), $this->page($lines));
    }

    /** What 'given' says is on the page: its matrices under their names, the thing asked for, the row and column. */
    private function givenIsOnPage(array $p, array $page): void
    {
        foreach ($p['given'] as $key => $value) {
            if (is_array($value) && isset($page[$key]) && is_array($value[0] ?? null)) {
                $this->assertTrue($this->same($this->vals($page[$key]), $value), "given[$key] is not the $key on the page: " . $p['prompt']);
            }
        }
        if (isset($p['given']['ask'])) {
            $this->assertStringContainsString($p['given']['ask'], $p['prompt']);
        }
    }

    /** The equations of a system on the page, as rows [coefficients..., constant] (with a number for k, if it has one). */
    private function system(array $lines, array $extra = []): array
    {
        $equations = array_values(array_filter($lines, static fn(string $l): bool => preg_match('/^[−\dkxyz +]+ = (−?\d+|k)$/u', $l) === 1 && preg_match('/[xyz]/', $l) === 1));
        $this->assertNotSame([], $equations, 'no equations on the page');
        $vars = str_contains(implode(' ', $equations), 'z') ? ['x', 'y', 'z'] : ['x', 'y'];
        return array_map(fn(string $e): array => $this->linear($e, $vars, $extra), $equations);
    }

    /** "2x − y + 3z = 7" as [2, −1, 3, 7]; null when it is not an equation that can be read. */
    private function linear(string $equation, array $vars = ['x', 'y', 'z'], array $extra = []): ?array
    {
        if (preg_match('/^(.+) = (.+)$/u', $equation, $m) !== 1) {
            return null;
        }
        $at = function (array $point) use ($m, $extra): ?float {
            $v = $extra + ['x' => $point[0], 'y' => $point[1], 'r' => $point[2]];
            [$l, $r] = [$this->ev(str_replace('z', 'r', $m[1]), $v), $this->ev(str_replace('z', 'r', $m[2]), $v)];
            return $l === null || $r === null ? null : $l - $r;
        };
        $zero = $at([0.0, 0.0, 0.0]);
        if ($zero === null) {
            return null;
        }
        $out = [];
        foreach ($vars as $i => $unused) {
            $point = [0.0, 0.0, 0.0];
            $point[$i] = 1.0;
            $out[] = $at($point) - $zero;
        }
        $out[] = -$zero;
        return $out;
    }

    /** "(3, −2)" as [3, −2]. */
    private function point(string $text): ?array
    {
        return preg_match('/^\((−?\d+), (−?\d+)\)$/u', $text, $m) === 1 ? [(float)str_replace('−', '-', $m[1]), (float)str_replace('−', '-', $m[2])] : null;
    }

    private function int(string $text): int
    {
        return (int)str_replace('−', '-', $text);
    }

    // ---- matrix arithmetic of the test's own ---------------------------------------------------

    private function same(?array $A, ?array $B): bool
    {
        if ($A === null || $B === null || count($A) !== count($B) || count($A[0]) !== count($B[0])) {
            return false;
        }
        foreach ($A as $i => $row) {
            foreach ($row as $j => $a) {
                if (abs($a - $B[$i][$j]) > 1e-7) {
                    return false;
                }
            }
        }
        return true;
    }

    private function mmul(?array $A, ?array $B): ?array
    {
        if ($A === null || $B === null || count($A[0]) !== count($B)) {
            return null;
        }
        $out = [];
        for ($i = 0; $i < count($A); $i++) {
            for ($j = 0; $j < count($B[0]); $j++) {
                $sum = 0.0;
                for ($k = 0; $k < count($B); $k++) {
                    $sum += $A[$i][$k] * $B[$k][$j];
                }
                $out[$i][$j] = $sum;
            }
        }
        return $out;
    }

    private function madd(?array $A, ?array $B, float $p = 1.0, float $q = 1.0): ?array
    {
        if ($A === null || $B === null || count($A) !== count($B) || count($A[0]) !== count($B[0])) {
            return null;
        }
        $out = [];
        foreach ($A as $i => $row) {
            foreach ($row as $j => $a) {
                $out[$i][$j] = $p * $a + $q * $B[$i][$j];
            }
        }
        return $out;
    }

    private function eye(int $n): array
    {
        $I = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $I[$i][$j] = $i === $j ? 1.0 : 0.0;
            }
        }
        return $I;
    }

    /**
     * Gauss-Jordan elimination on the first $columns columns: [the reduced matrix, the columns that have a pivot,
     * the factor by which the row operations multiplied the determinant].
     */
    private function reduce(array $M, int $columns): array
    {
        $M = array_map(static fn(array $row): array => array_map('floatval', $row), $M);
        [$pivots, $factor, $row] = [[], 1.0, 0];
        for ($col = 0; $col < $columns && $row < count($M); $col++) {
            $best = $row;
            for ($i = $row; $i < count($M); $i++) {
                if (abs($M[$i][$col]) > abs($M[$best][$col])) {
                    $best = $i;
                }
            }
            if (abs($M[$best][$col]) < 1e-9) {
                continue;
            }
            if ($best !== $row) {
                [$M[$best], $M[$row]] = [$M[$row], $M[$best]];
                $factor = -$factor;
            }
            $pivot = $M[$row][$col];
            $factor *= $pivot;
            $M[$row] = array_map(static fn(float $v): float => $v / $pivot, $M[$row]);
            for ($i = 0; $i < count($M); $i++) {
                if ($i !== $row && abs($M[$i][$col]) > 0) {
                    $k = $M[$i][$col];
                    foreach ($M[$i] as $j => $v) {
                        $M[$i][$j] = $v - $k * $M[$row][$j];
                    }
                }
            }
            $pivots[] = $col;
            $row++;
        }
        return [$M, $pivots, $factor];
    }

    /** The determinant, by elimination. */
    private function mdet(array $A): float
    {
        $this->assertCount(count($A), $A[0], 'a determinant is of a square matrix');
        [, $pivots, $factor] = $this->reduce($A, count($A));
        return count($pivots) < count($A) ? 0.0 : $factor;
    }

    /** The inverse, by reducing [A | I]; null when there is none. */
    private function minv(?array $A): ?array
    {
        if ($A === null || count($A) !== count($A[0])) {
            return null;
        }
        $n = count($A);
        $wide = [];
        foreach ($A as $i => $row) {
            $wide[$i] = [...$row, ...$this->eye($n)[$i]];
        }
        [$R, $pivots] = $this->reduce($wide, $n);
        return count($pivots) < $n ? null : array_map(static fn(array $row): array => array_slice($row, $n), $R);
    }

    /** The one solution of the system whose augmented matrix this is; null when there is not exactly one. */
    private function solve(array $augmented): ?array
    {
        $n = count($augmented[0]) - 1;
        [$R, $pivots] = $this->reduce($augmented, $n);
        if (count($pivots) < $n) {
            return null;
        }
        $solution = array_map(static fn(array $row): float => $row[$n], array_slice($R, 0, $n));
        foreach ($augmented as $row) {                 // and it does satisfy every equation
            $left = 0.0;
            foreach ($solution as $i => $value) {
                $left += (float)$row[$i] * $value;
            }
            if (abs($left - (float)$row[$n]) > 1e-7) {
                return null;
            }
        }
        return $solution;
    }

    /**
     * What an expression in matrices is worth: "3A − 2B", "A² − 3A + 2I", "B⁻¹A⁻¹", "A⁻¹(C − B)", "(PQ)⁻¹R", "−A",
     * "A³⁷", "A⁰". Null when it cannot be read, or cannot be worked out (the sizes do not fit, there is no inverse).
     * @param array<string,array> $env the matrix each letter stands for
     */
    private function mev(string $expr, array $env): ?array
    {
        $chars = preg_split('//u', str_replace(' ', '', $expr), -1, PREG_SPLIT_NO_EMPTY);
        $at = 0;
        try {
            $value = $this->mevSum($chars, $at, $env);
            return $at === count($chars) ? $value : null;
        } catch (RuntimeException $e) {
            return null;
        }
    }

    private function need(?array $M): array
    {
        if ($M === null) {
            throw new RuntimeException('not defined');
        }
        return $M;
    }

    private function mevSum(array $c, int &$at, array $env): array
    {
        $sign = 1.0;
        if (($c[$at] ?? '') === '−') {
            $sign = -1.0;
            $at++;
        }
        $term = $this->mevTerm($c, $at, $env);
        $total = $this->need($this->madd($term, $term, $sign, 0.0));
        while (in_array($c[$at] ?? '', ['+', '−'], true)) {
            $sign = $c[$at++] === '+' ? 1.0 : -1.0;
            $total = $this->need($this->madd($total, $this->mevTerm($c, $at, $env), 1.0, $sign));
        }
        return $total;
    }

    private function mevTerm(array $c, int &$at, array $env): array
    {
        $number = '';
        while (isset($c[$at]) && ctype_digit($c[$at])) {
            $number .= $c[$at++];
        }
        $product = null;
        while (isset($c[$at]) && ($c[$at] === '(' || isset($env[$c[$at]]) || preg_match('/^[A-Za-z]$/', $c[$at]) === 1)) {
            if ($c[$at] === '(') {
                $at++;
                $factor = $this->mevSum($c, $at, $env);
                if (($c[$at] ?? '') !== ')') {
                    throw new RuntimeException('no closing bracket');
                }
                $at++;
            } else {
                $name = $c[$at++];
                while (isset($c[$at]) && isset($env[$name . $c[$at]])) {         // a name of two signs, like v₀
                    $name .= $c[$at++];
                }
                if (!isset($env[$name])) {
                    throw new RuntimeException("no matrix called $name");
                }
                $factor = array_map(static fn(array $row): array => array_map('floatval', $row), $env[$name]);
            }
            $raised = '';
            while (isset($c[$at]) && mb_strpos('⁻⁰¹²³⁴⁵⁶⁷⁸⁹', $c[$at]) !== false) {
                $raised .= $c[$at++];
            }
            if ($raised !== '') {
                $power = (int)strtr($raised, ['⁻' => '-', '⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9']);
                if (count($factor) !== count($factor[0])) {
                    throw new RuntimeException('a power of a matrix that is not square');
                }
                $base = $power < 0 ? $this->need($this->minv($factor)) : $factor;
                $factor = $this->eye(count($base));
                for ($i = 0; $i < abs($power); $i++) {
                    $factor = $this->need($this->mmul($factor, $base));
                }
            }
            $product = $product === null ? $factor : $this->need($this->mmul($product, $factor));
        }
        if ($product === null) {
            throw new RuntimeException('a term with no matrix in it');
        }
        return $number === '' ? $product : $this->need($this->madd($product, $product, (float)$number, 0.0));
    }

    /** Whole numbers x and y from −$reach to $reach for which $holds. @return array<int,array{0:int,1:int}> */
    private function pairs(callable $holds, int $reach = 20): array
    {
        $found = [];
        for ($x = -$reach; $x <= $reach; $x++) {
            for ($y = -$reach; $y <= $reach; $y++) {
                if ($holds((float)$x, (float)$y)) {
                    $found[] = [$x, $y];
                }
            }
        }
        return $found;
    }

    /** The value asked for ("x", "y", "z", "x + y", "x + y + z") of a solution. */
    private function asked(array $p, array $solution): float
    {
        $this->assertSame(1, preg_match('/[Ww]hat is ([xyz](?: \+ [xyz])*)\?$/u', $p['prompt'], $m), $p['prompt']);
        return (float)$this->ev(str_replace('z', 'r', $m[1]), ['x' => $solution[0], 'y' => $solution[1], 'r' => $solution[2] ?? 0.0]);
    }

    /** "row 2, column 1" in the question, as [2, 1]. */
    private function rowColumn(string $prompt): array
    {
        $this->assertSame(1, preg_match('/row (\d), column (\d)/', $prompt, $m), $prompt);
        return [(int)$m[1], (int)$m[2]];
    }

    /** A multiple-choice answer that is a matrix (or "… is not defined") is $M (null: not defined), and no other is. */
    private function markedIsMatrix(array $p, ?array $M): void
    {
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $M === null ? str_contains($c, 'is not defined') : $this->same($this->pm($c), $M));
    }

    /** A question that asks for an expression in the matrices on the page, or for one entry of it. */
    private function checkExpression(array $p, array $lines, string $expr, array $more = []): void
    {
        $env = $this->numeric($lines) + $more;
        $value = $this->mev($expr, $env);
        if (isset($p['choices'])) {
            $this->assertStringContainsString('(Answers are written a row at a time: [a, b; c, d].)', $p['prompt']);
            $this->markedIsMatrix($p, $value);
            return;
        }
        $this->assertNotNull($value, $p['prompt']);
        [$i, $j] = $this->rowColumn($p['prompt']);
        $this->typedIs($p, $value[$i - 1][$j - 1]);
    }

    /** "2 × 3" as [2, 3]. */
    private function dims(string $text): ?array
    {
        return preg_match('/^(\d+) × (\d+)$/u', $text, $m) === 1 ? [(int)$m[1], (int)$m[2]] : null;
    }

    /** Whether an answer says the dimensions $want (null: that the thing is not defined). */
    private function saysDims(string $choice, ?array $want): bool
    {
        return $want === null ? str_contains($choice, 'is not defined') : $this->dims($choice) === $want;
    }

    // ---- 1 ---------------------------------------------------------------------------------

    public function testVocabularyAdditionAndScalarMultiples(): void
    {
        $kinds = $this->each('mat_basics', function (array $p, array $l): void {
            $kind = $p['kind'];
            $page = $this->page($l);
            $this->givenIsOnPage($p, $page);
            if ($kind === 'dimensions of a matrix') {
                $A = $page['A'];
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->dims($c) === [count($A), count($A[0])]);
            } elseif ($kind === 'number of entries') {
                $this->assertSame(1, preg_match('/a (\d+) × (\d+) matrix/u', $p['prompt'], $m));
                $this->typedIs($p, (float)($m[1] * $m[2]));
            } elseif ($kind === 'rows or columns from the number of entries') {
                $this->assertSame(1, preg_match('/has (\d+) entries and (\d+) (rows|columns)\. How many (rows|columns)/', $p['prompt'], $m));
                $this->assertNotSame($m[3], $m[4]);
                $this->typedIs($p, $m[1] / $m[2]);
            } elseif ($kind === 'the entry in a given row and column') {
                $this->assertSame(1, preg_match('/entry a([₁-₉])([₁-₉])\?/u', $p['prompt'], $m));
                [$i, $j] = [mb_strpos('₀₁₂₃₄₅₆₇₈₉', $m[1]), mb_strpos('₀₁₂₃₄₅₆₇₈₉', $m[2])];
                $this->typedIs($p, $this->vals($page['A'])[$i - 1][$j - 1]);
            } elseif ($kind === 'the name of an entry') {
                $this->assertSame(1, preg_match('/Which entry of A is (−?\d+)\?/u', $p['prompt'], $m));
                $A = $this->vals($page['A']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($A, $m): bool {
                    $this->assertSame(1, preg_match('/^a([₁-₉])([₁-₉])$/u', $c, $s), $c);
                    [$i, $j] = [mb_strpos('₀₁₂₃₄₅₆₇₈₉', $s[1]), mb_strpos('₀₁₂₃₄₅₆₇₈₉', $s[2])];
                    return isset($A[$i - 1][$j - 1]) && $A[$i - 1][$j - 1] === (float)$this->int($m[1]);
                });
            } elseif (str_starts_with($kind, 'equal matrices')) {
                // The whole numbers x and y that make every entry of A the entry of B.
                $B = $this->vals($page['B']);
                $found = $this->pairs(function (float $x, float $y) use ($page, $B): bool {
                    foreach ($page['A'] as $i => $row) {
                        foreach ($row as $j => $entry) {
                            if (preg_match('/[xy]/', $entry) === 1 && abs($this->ev($entry, ['x' => $x, 'y' => $y]) - $B[$i][$j]) > 1e-9) {
                                return false;
                            }
                            if (preg_match('/[xy]/', $entry) !== 1 && abs($this->ev($entry) - $B[$i][$j]) > 1e-9) {
                                return false;
                            }
                        }
                    }
                    return true;
                }, 15);
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, $this->asked($p, $found[0]));
            } elseif (str_starts_with($kind, 'which is ')) {
                $this->assertStringContainsString($p['given']['type'], $p['prompt']);
                $is = [
                    'an identity matrix' => fn(array $M): bool => $this->same($M, $this->eye(count($M))),
                    'a zero matrix' => static fn(array $M): bool => array_sum(array_map(static fn(array $r): float => array_sum(array_map('abs', $r)), $M)) == 0,
                    'a diagonal matrix' => static function (array $M): bool {
                        foreach ($M as $i => $row) {
                            foreach ($row as $j => $e) {
                                if ($i !== $j && $e != 0) {
                                    return false;
                                }
                            }
                        }
                        return count($M) === count($M[0]);
                    },
                    'a row matrix' => static fn(array $M): bool => count($M) === 1,
                    'a column matrix' => static fn(array $M): bool => count($M[0]) === 1,
                    'a square matrix' => static fn(array $M): bool => count($M) === count($M[0]),
                ][$p['given']['type']];
                $this->onlyTheMarkedOne($p, function (string $c) use ($is): bool {
                    $M = $this->pm($c);
                    $this->assertNotNull($M, $c);
                    return $is($M);
                });
            } elseif (in_array($kind, ['A + B', 'A − B', 'a scalar multiple', 'pA + qB', 'one entry of A + B', 'one entry of A − B', 'one entry of pA + qB'], true)) {
                $this->assertSame(1, preg_match('/(?:What is|of) ([−\dAB +]+)\?/u', $p['prompt'], $m), $p['prompt']);
                $this->checkExpression($p, $l, $m[1]);
            } elseif ($kind === 'solve kX + A = B for X' || $kind === 'one entry of the solution of kX + A = B') {
                $this->assertSame(1, preg_match('/(?:X:|satisfies) ([−\dXA +]+) = B/u', $p['prompt'], $m), $p['prompt']);
                $env = $this->numeric($l);
                $left = fn(array $X): ?array => $this->mev($m[1], $env + ['X' => $X]);
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($left($this->pm($c)), $env['B']));
                    return;
                }
                // The left side is k times X plus a constant: find both, and so X.
                $zero = $left([[0, 0], [0, 0]]);
                $k = $left([[1, 0], [0, 0]])[0][0] - $zero[0][0];
                $X = $this->madd($env['B'], $zero, 1 / $k, -1 / $k);
                $this->assertTrue($this->same($left($X), $env['B']));
                [$i, $j] = $this->rowColumn($p['prompt']);
                $this->typedIs($p, $X[$i - 1][$j - 1]);
            } elseif ($kind === 'a sum that is defined' || $kind === 'a sum that is not defined') {
                $this->assertSame(1, preg_match('/A is (\d+) × (\d+) and B is (\d+) × (\d+)\./u', $p['prompt'], $m));
                $defined = [$m[1], $m[2]] === [$m[3], $m[4]];
                $this->assertSame($kind === 'a sum that is defined', $defined);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->saysDims($c, $defined ? [(int)$m[1], (int)$m[2]] : null));
            } else {
                $this->assertSame('collecting like terms', $kind);
                $this->assertSame(1, preg_match('/Simplify: (.+)$/u', $p['prompt'], $m));
                $want = $this->mev($m[1], self::LETTERS);
                $this->assertNotNull($want);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->mev($c, self::LETTERS), $want));
            }
        });
        $this->assertGreaterThanOrEqual(22, count($kinds), implode(', ', $kinds));
    }

    // ---- 2 ---------------------------------------------------------------------------------

    public function testMultiplication(): void
    {
        $kinds = $this->each('mat_multiply', function (array $p, array $l): void {
            $kind = $p['kind'];
            $this->givenIsOnPage($p, $this->page($l));
            if (str_starts_with($kind, 'a product: ') || str_starts_with($kind, 'a product of three: ') || $kind === 'AB and BA: which exist') {
                // Matrices of those sizes, multiplied: the sizes of the answer, or no answer.
                preg_match_all('/([ABC]) is (\d+) × (\d+)/u', $p['prompt'], $m, PREG_SET_ORDER);
                $env = [];
                foreach ($m as [, $name, $rows, $cols]) {
                    $env[$name] = array_fill(0, (int)$rows, array_fill(0, (int)$cols, 1.0));
                }
                $size = function (string $product) use ($env): ?array {
                    $M = $this->mev($product, $env);
                    return $M === null ? null : [count($M), count($M[0])];
                };
                if ($kind === 'AB and BA: which exist') {
                    $this->assertCount(2, $env);
                    [$ab, $ba] = [$size('AB'), $size('BA')];
                    $want = $ab !== null && $ba !== null ? ($ab === $ba ? 'AB and BA are both defined, and have the same dimensions' : 'AB and BA are both defined, with different dimensions')
                          : ($ab !== null ? 'only AB is defined' : ($ba !== null ? 'only BA is defined' : 'neither AB nor BA is defined'));
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $want);
                    return;
                }
                $this->assertCount(3, $env);
                $this->assertSame(1, preg_match('/dimensions of ([ABC]+)\?/', $p['prompt'], $q));
                $want = $size($q[1]);
                $this->assertSame(str_ends_with($kind, 'not defined'), $want === null);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->saysDims($c, $want));
            } elseif ($kind === 'x and y from a matrix product') {
                $env = $this->numeric(array_filter($l, static fn(string $line): bool => preg_match('/[xy] \]/', $line) !== 1));
                $this->assertStringContainsString("X =\n[ x ]\n[ y ]", $p['prompt']);
                $found = $this->pairs(fn(float $x, float $y): bool => $this->same($this->mmul($env['A'], [[$x], [$y]]), $env['B']));
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, $this->asked($p, $found[0]));
            } elseif ($kind === 'two nonzero matrices whose product is zero') {
                $nonzero = static fn(array $M): bool => array_sum(array_map(static fn(array $r): float => array_sum(array_map('abs', $r)), $M)) > 0;
                $this->onlyTheMarkedOne($p, function (string $c) use ($nonzero): bool {
                    $this->assertSame(1, preg_match('/^A = (\[.+\]) and B = (\[.+\])$/u', $c, $m), $c);
                    [$A, $B] = [$this->pm($m[1]), $this->pm($m[2])];
                    $this->assertTrue($nonzero($A) && $nonzero($B), $c);
                    return !$nonzero($this->mmul($A, $B));
                });
            } elseif ($kind === 'a row times a column') {
                $env = $this->numeric($l);
                $AB = $this->mmul($env['A'], $env['B']);
                $this->assertSame([1, 1], [count($AB), count($AB[0])]);
                $this->typedIs($p, $AB[0][0]);
            } else {
                $this->assertSame(1, preg_match('/(?:What is|of) ([ABIv]{2})\?/u', $p['prompt'], $m), $p['prompt']);
                $this->checkExpression($p, $l, $m[1]);
            }
        });
        $this->assertGreaterThanOrEqual(16, count($kinds), implode(', ', $kinds));
    }

    // ---- 3 ---------------------------------------------------------------------------------

    public function testPowers(): void
    {
        $kinds = $this->each('mat_powers', function (array $p, array $l): void {
            $this->givenIsOnPage($p, $this->page($l));
            if (str_contains($p['kind'], 'A² of a matrix that is not square') || str_contains($p['kind'], 'the dimensions of A²')) {
                $this->assertSame(1, preg_match('/A is (\d+) × (\d+)\./u', $p['prompt'], $m));
                $square = $this->mev('A²', ['A' => array_fill(0, (int)$m[1], array_fill(0, (int)$m[2], 1.0))]);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->saysDims($c, $square === null ? null : [count($square), count($square[0])]));
                return;
            }
            // A power, or a polynomial in A: multiplied out, one factor at a time.
            $this->assertSame(1, preg_match('/(?:What is|of) (A[⁰¹²³⁴⁵⁶⁷⁸⁹]+(?: [+−] \d*A)?(?: [+−] \d*I)?)\?/u', $p['prompt'], $m), $p['prompt']);
            if (isset($p['given']['power'])) {
                $this->assertSame(1, preg_match('/^A([⁰¹²³⁴⁵⁶⁷⁸⁹]+)$/u', $m[1], $raised));
                $this->assertSame($p['given']['power'], (int)strtr($raised[1], ['⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9']));
            }
            $this->checkExpression($p, $l, $m[1], ['I' => $this->eye(2)]);
        });
        $this->assertGreaterThanOrEqual(12, count($kinds), implode(', ', $kinds));
    }

    // ---- 4 ---------------------------------------------------------------------------------

    /** An n × n matrix of whole numbers, with no zeros to speak of, whose determinant is $d. */
    private function withDeterminant(int $n, float $d): array
    {
        $U = $this->eye($n);
        $L = $this->eye($n);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $U[$i][$j] = (float)(2 + $i - $j);
                $L[$j][$i] = (float)(1 + $i + 2 * $j);
            }
        }
        $U[0][0] = $d;
        $M = $this->mmul($L, $U);
        $this->assertEqualsWithDelta($d, $this->mdet($M), 1e-7);
        return $M;
    }

    public function testDeterminants(): void
    {
        $this->assertEqualsWithDelta(57.0, $this->mdet([[2, 1, -1], [0, 3, 4], [5, -2, 1]]), 1e-9, 'the worked example, and the test\'s own determinant');
        $kinds = $this->each('mat_determinants', function (array $p, array $l): void {
            $kind = $p['kind'];
            $g = $p['given'];
            $page = $this->page($l);
            $this->givenIsOnPage($p, $page);
            if ($kind === 'singular: a quadratic in x') {
                // The determinant at every whole number and half: where it is 0.
                $zeros = [];
                for ($i = -80; $i <= 80; $i++) {
                    if (abs($this->mdet($this->vals($page['A'], ['x' => $i / 2]))) < 1e-9) {
                        $zeros[] = $i / 2;
                    }
                }
                $this->assertCount(2, $zeros, $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($zeros): bool {
                    $said = $c === 'no value of x' ? [] : $this->listed($c);
                    return $said == $zeros;
                });
            } elseif ($kind === 'x from the determinant') {
                $this->assertSame(1, preg_match('/If det A = (−?\d+),/u', $p['prompt'], $m));
                $found = array_values(array_filter(range(-40, 40), fn(int $x): bool => abs($this->mdet($this->vals($page['A'], ['x' => (float)$x])) - $this->int($m[1])) < 1e-9));
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, (float)$found[0]);
            } elseif (isset($g['op'])) {
                // On a concrete matrix with that determinant.
                $this->assertStringContainsString("{$g['n']} × {$g['n']} matrix with det A = " . str_replace('-', '−', (string)$g['det']), $p['prompt']);
                $M = $this->withDeterminant($g['n'], (float)$g['det']);
                $op = $g['op'];
                $num = static fn(int $k): string => str_replace('-', '−', (string)$k);
                if ($op[0] === 'swap rows') {
                    $this->assertStringContainsString("rows {$op[1]} and {$op[2]} swapped", $p['prompt']);
                    [$M[$op[1] - 1], $M[$op[2] - 1]] = [$M[$op[2] - 1], $M[$op[1] - 1]];
                } elseif ($op[0] === 'swap columns') {
                    $this->assertStringContainsString("columns {$op[1]} and {$op[2]} swapped", $p['prompt']);
                    foreach ($M as $i => $row) {
                        [$M[$i][$op[1] - 1], $M[$i][$op[2] - 1]] = [$row[$op[2] - 1], $row[$op[1] - 1]];
                    }
                } elseif ($op[0] === 'row times') {
                    $this->assertStringContainsString("row {$op[1]} multiplied by " . $num($op[2]) . '.', $p['prompt']);
                    $M[$op[1] - 1] = array_map(static fn(float $v): float => $op[2] * $v, $M[$op[1] - 1]);
                } elseif ($op[0] === 'add') {
                    $this->assertStringContainsString(abs($op[3]) . " times row {$op[1]} " . ($op[3] > 0 ? 'added to' : 'subtracted from') . " row {$op[2]}.", $p['prompt']);
                    foreach ($M[$op[2] - 1] as $j => $v) {
                        $M[$op[2] - 1][$j] = $v + $op[3] * $M[$op[1] - 1][$j];
                    }
                } else {
                    $this->assertSame('all times', $op[0]);
                    $this->assertStringContainsString('det(' . ($op[1] === -1 ? '−' : $num($op[1])) . 'A)', $p['prompt']);
                    $M = $this->madd($M, $M, (float)$op[1], 0.0);
                }
                $this->typedIs($p, $this->mdet($M), 1e-6);
            } elseif (isset($g['form'])) {
                // det(AB), det(A⁻¹), ...: on concrete matrices with those determinants.
                $num = static fn(int $k): string => str_replace('-', '−', (string)$k);
                $this->assertStringContainsString("det A = " . $num($g['a']), $p['prompt']);
                $this->assertStringContainsString("det({$g['form']})?", $p['prompt']);
                $this->assertStringContainsString("{$g['n']} × {$g['n']}", $p['prompt']);
                $env = ['A' => $this->withDeterminant($g['n'], (float)$g['a'])];
                if (str_contains($g['form'], 'B')) {
                    $this->assertStringContainsString("det B = " . $num($g['b']), $p['prompt']);
                    $B = $this->withDeterminant($g['n'], (float)$g['b']);
                    $env['B'] = array_reverse(array_map('array_reverse', $B));       // another matrix, with the same determinant
                    $this->assertEqualsWithDelta((float)$g['b'], $this->mdet($env['B']), 1e-7);
                }
                $value = $this->mev($g['form'], $env);
                $this->assertNotNull($value);
                $this->typedIs($p, $this->mdet($value), 1e-6);
            } else {
                $this->assertStringContainsString('What is det A?', $p['prompt']);
                $this->typedIs($p, $this->mdet($this->vals($page['A'])), 1e-7);
            }
        });
        $this->assertGreaterThanOrEqual(19, count($kinds), implode(', ', $kinds));
    }

    // ---- 5 ---------------------------------------------------------------------------------

    public function testInverses(): void
    {
        $kinds = $this->each('mat_inverses', function (array $p, array $l): void {
            $kind = $p['kind'];
            $page = $this->page($l);
            $this->givenIsOnPage($p, $page);
            if (str_starts_with($kind, 'the inverse, determinant') || $kind === 'the inverse, with fractions' || $kind === 'the inverse of a diagonal matrix' || $kind === 'the inverse, from AB = kI') {
                // The inverse is the matrix that, multiplied by A, gives the identity.
                $env = $this->numeric($l);
                if ($kind === 'the inverse, from AB = kI') {
                    $this->assertTrue($this->same($this->mmul($env['A'], $env['B']), $env['AB']), 'the product shown is the product');
                }
                $this->assertStringContainsString('What is A⁻¹?', $p['prompt']);
                $this->onlyTheMarkedOne($p, function (string $c) use ($env): bool {
                    $M = $this->pm($c);
                    $this->assertNotNull($M, $c);
                    return $this->same($this->mmul($env['A'], $M), $this->eye(2)) && $this->same($this->mmul($M, $env['A']), $this->eye(2));
                });
            } elseif ($kind === 'one entry of the inverse') {
                $inverse = $this->minv($this->vals($page['A']));
                $this->assertNotNull($inverse);
                $this->assertStringContainsString('of A⁻¹?', $p['prompt']);
                [$i, $j] = $this->rowColumn($p['prompt']);
                $this->typedIs($p, $inverse[$i - 1][$j - 1]);
            } elseif ($kind === 'which matrix has no inverse' || $kind === 'which matrix has an inverse') {
                $this->assertSame($kind === 'which matrix has no inverse', str_contains($p['prompt'], 'NO inverse'));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => ($this->minv($this->pm($c)) === null) === ($kind === 'which matrix has no inverse'));
            } elseif ($kind === 'the x for which there is no inverse') {
                $found = array_values(array_filter(range(-60, 60), fn(int $x): bool => $this->minv($this->vals($page['A'], ['x' => (float)$x])) === null));
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, (float)$found[0]);
            } elseif ($kind === 'AB = kI: find k') {
                $env = $this->numeric($l);
                $AB = $this->mmul($env['A'], $env['B']);
                $this->assertTrue($this->same($AB, $this->madd($this->eye(2), $this->eye(2), $AB[0][0], 0.0)), 'AB is a multiple of I');
                $this->typedIs($p, $AB[0][0]);
            } else {
                // The inverse of a product, on matrices that do not commute.
                $this->assertStringStartsWith('the inverse of a product', $kind);
                $this->assertSame(1, preg_match('/equal to \((.+)\)⁻¹\?/u', $p['prompt'], $m));
                $want = $this->minv($this->mev($m[1], self::LETTERS));
                $this->assertNotNull($want);
                $this->assertTrue($this->same($this->mev("({$m[1]})⁻¹", self::LETTERS), $want));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->mev($c, self::LETTERS), $want));
            }
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    // ---- 6 ---------------------------------------------------------------------------------

    public function testMatrixEquationsSystemsAndCramersRule(): void
    {
        $kinds = $this->each('mat_equations', function (array $p, array $l): void {
            $kind = $p['kind'];
            $this->givenIsOnPage($p, $this->page($l));
            if (preg_match('/^solve (.+) = (.+) for X$/u', $kind, $m) === 1) {
                // In letters: the answer, put back into the equation, on matrices that do not commute.
                $this->assertStringEndsWith(": {$m[1]} = {$m[2]}", $p['prompt']);
                $right = $this->mev($m[2], self::LETTERS);
                $this->onlyTheMarkedOne($p, function (string $c) use ($m, $right): bool {
                    $this->assertStringStartsWith('X = ', $c);
                    $X = $this->mev(substr($c, 4), self::LETTERS);
                    $this->assertNotNull($X, "cannot work out $c");
                    return $this->same($this->mev($m[1], self::LETTERS + ['X' => $X]), $right);
                });
            } elseif (in_array($kind, ['AX = B, with X a column', 'XA = B, with numbers', 'AX = B, with numbers'], true)) {
                $env = $this->numeric($l);
                $this->assertSame(1, preg_match('/Solve (AX|XA) = B for/', $p['prompt'], $m));
                $this->onlyTheMarkedOne($p, function (string $c) use ($env, $m): bool {
                    $X = $this->pm($c);
                    $this->assertNotNull($X, $c);
                    return $this->same($this->mev($m[1], $env + ['X' => $X]), $env['B']);
                });
            } elseif (str_starts_with($kind, 'the coefficient matrix')) {
                $A = array_map(static fn(array $row): array => array_slice($row, 0, -1), $this->system($l));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->pm($c), $A));
            } elseif ($kind === 'solve a 2 × 2 system') {
                $solution = $this->solve($this->system($l));
                $this->assertNotNull($solution, $p['prompt']);
                $this->typedIs($p, $this->asked($p, $solution), 1e-7);
            } elseif (isset($p['given']['count'])) {
                // One solution, none or infinitely many: by elimination.
                $system = $this->system($l);
                $A = array_map(static fn(array $row): array => array_slice($row, 0, -1), $system);
                [$R, $pivots] = $this->reduce($system, 2);
                $none = false;
                foreach ($R as $row) {
                    $none = $none || (abs($row[0]) + abs($row[1]) < 1e-9 && abs($row[2]) > 1e-9);
                }
                $want = count($pivots) === 2 ? 'det A ≠ 0: exactly one solution' : ($none ? 'det A = 0: no solution' : 'det A = 0: infinitely many solutions');
                $this->assertSame(count($pivots) === 2, abs($this->mdet($A)) > 1e-9);
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $want);
            } elseif (isset($p['given']['k'])) {
                // Every whole k: where there is not exactly one solution, and where there are infinitely many.
                $found = [];
                foreach (range(-80, 80) as $k) {
                    $system = $this->system($l, ['k' => (float)$k]);
                    [$R, $pivots] = $this->reduce($system, 2);
                    $consistent = true;
                    foreach ($R as $row) {
                        $consistent = $consistent && !(abs($row[0]) + abs($row[1]) < 1e-9 && abs($row[2]) > 1e-9);
                    }
                    if ($p['given']['k'] === 'many' ? count($pivots) < 2 && $consistent : count($pivots) < 2) {
                        $found[] = $k;
                    }
                }
                $this->assertStringContainsString($p['given']['k'] === 'many' ? 'infinitely many solutions' : 'NOT have exactly one solution', $p['prompt']);
                $this->assertCount(1, $found, $p['prompt']);
                $this->typedIs($p, (float)$found[0]);
            } else {
                // Cramer's Rule: A with the column of that variable replaced by the constants.
                $this->assertSame(1, preg_match('/\b([xy]) = det A_([xy]) \/ det A/', $p['prompt'], $m), $p['prompt']);
                $this->assertSame($m[1], $m[2]);
                $system = $this->system($l);
                $A = array_map(static fn(array $row): array => array_slice($row, 0, 2), $system);
                $Av = $A;
                foreach ($system as $i => $row) {
                    $Av[$i][$m[1] === 'x' ? 0 : 1] = $row[2];
                }
                if (isset($p['choices'])) {
                    $this->assertStringContainsString("Which matrix is A_{$m[1]}?", $p['prompt']);
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->pm($c), $Av));
                } elseif (str_contains($kind, 'the determinant of')) {
                    $this->assertStringContainsString("What is det A_{$m[1]}?", $p['prompt']);
                    $this->typedIs($p, $this->mdet($Av), 1e-7);
                } else {
                    $this->assertStringContainsString("What is {$m[1]}?", $p['prompt']);
                    $solution = $this->solve($system);          // by elimination, not by determinants
                    $this->assertNotNull($solution, $p['prompt']);
                    $this->typedIs($p, $solution[$m[1] === 'x' ? 0 : 1], 1e-7);
                }
            }
        });
        $this->assertGreaterThanOrEqual(24, count($kinds), implode(', ', $kinds));
    }

    // ---- 7 ---------------------------------------------------------------------------------

    /** "R2 → R2 − 3R1", "R1 → −R1", "R2 → 4R2 − R1" done to a matrix; null when it cannot be read. */
    private function rowOperation(string $text, array $M): ?array
    {
        if (preg_match('/^R(\d) → (.+)$/u', trim($text), $m) !== 1) {
            return null;
        }
        $terms = str_replace(' ', '', $m[2]);
        if (preg_match('/^(?:[+−]?\d*R\d)+$/u', $terms) !== 1) {
            return null;
        }
        preg_match_all('/([+−]?)(\d*)R(\d)/u', $terms, $parts, PREG_SET_ORDER);
        $new = array_fill(0, count($M[0]), 0.0);
        foreach ($parts as [, $sign, $times, $row]) {
            if (!isset($M[(int)$row - 1])) {
                return null;
            }
            $k = ($sign === '−' ? -1.0 : 1.0) * ($times === '' ? 1.0 : (float)$times);
            foreach ($M[(int)$row - 1] as $j => $v) {
                $new[$j] += $k * $v;
            }
        }
        if (!isset($M[(int)$m[1] - 1])) {
            return null;
        }
        $M[(int)$m[1] - 1] = $new;
        return $M;
    }

    public function testAugmentedMatricesAndRowReduction(): void
    {
        $this->assertTrue($this->same($this->rowOperation('R2 → R2 − 3R1', [[1, 2, 5], [3, -1, 4]]), [[1, 2, 5], [0, -7, -11]]), 'the worked example');
        $kinds = $this->each('mat_row_reduction', function (array $p, array $l): void {
            $kind = $p['kind'];
            $page = $this->page($l);
            $M = isset($page['#0']) ? $this->vals($page['#0']) : null;
            if ($M !== null) {
                $this->assertStringContainsString(' | ', $p['prompt'], 'an augmented matrix has its bar');
            }
            if ($kind === 'the augmented matrix of a system') {
                $system = $this->system($l);
                $this->onlyTheMarkedOne($p, function (string $c) use ($system): bool {
                    $this->assertSame(count($system), substr_count($c, ' | '), $c);
                    return $this->same($this->pm($c), $system);
                });
            } elseif ($kind === 'the equation a row stands for') {
                $this->assertSame(1, preg_match('/does row (\d) stand for/', $p['prompt'], $m));
                $this->assertSame($p['given']['row'], (int)$m[1]);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same([$this->linear($c)], [$M[(int)$m[1] - 1]]));
            } elseif (isset($p['given']['op'])) {
                $operation = $l[count($M) + 1];
                $after = $this->rowOperation($operation, $M);
                $this->assertNotNull($after, "cannot read the operation '$operation'");
                if (isset($p['choices'])) {
                    $this->assertSame(1, preg_match('/the new row (\d)\?/', $p['prompt'], $m));
                    $this->assertStringStartsWith("R{$m[1]} →", $operation);
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->pm($c), [$after[(int)$m[1] - 1]]));
                } else {
                    [$i, $j] = $this->rowColumn($p['prompt']);
                    $this->assertStringStartsWith("R$i →", $operation);
                    $this->typedIs($p, $after[$i - 1][$j - 1]);
                }
            } elseif (isset($p['given']['want'])) {
                // Legal: swapping rows, multiplying a row by a number that is not 0, adding a multiple of a row to a row.
                $legal = static fn(string $c): bool => preg_match('/column|every entry|entry by entry|by 0$/', $c) !== 1
                    && preg_match('/^(swap (two rows|row \d and row \d)|(multiply|divide) a row by \S+|add \d+ times row \d to row \d|subtract row \d from row \d|replace row (?<target>\d) by row \k<target> − \d+ × row \d)$/u', $c) === 1;
                $this->assertSame($p['given']['want'] === 'illegal', str_contains($p['prompt'], 'NOT a legal'));
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $legal($c) === ($p['given']['want'] === 'legal'));
            } elseif (isset($p['given']['target'])) {
                $this->assertSame(1, preg_match('/entry in row (\d), column (\d) equal to 0/', $p['prompt'], $m));
                $this->assertNotEquals(0.0, $M[(int)$m[1] - 1][(int)$m[2] - 1]);
                $this->onlyTheMarkedOne($p, function (string $c) use ($M, $m): bool {
                    $after = $this->rowOperation($c, $M);
                    $this->assertNotNull($after, "cannot read the operation '$c'");
                    return abs($after[(int)$m[1] - 1][(int)$m[2] - 1]) < 1e-9;
                });
            } elseif (isset($p['given']['count'])) {
                // By elimination: an impossible row, or the columns left without a pivot.
                [$R, $pivots] = $this->reduce($M, 3);
                $none = false;
                foreach ($R as $row) {
                    $none = $none || (abs($row[0]) + abs($row[1]) + abs($row[2]) < 1e-9 && abs($row[3]) > 1e-9);
                }
                $free = array_values(array_diff([0, 1, 2], $pivots));
                $want = $none ? 'no solution' : ($free === [] ? 'exactly one solution' : 'infinitely many solutions: ' . [1 => 'y', 2 => 'z'][$free[0]] . (count($free) === 2 ? ' and z are free' : ' is free'));
                $this->assertNotContains(0, $free, 'x always has a pivot');
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === $want);
            } elseif (isset($p['given']['free'])) {
                [, $pivots] = $this->reduce($M, 3);
                $this->assertSame([0, 1], $pivots, 'z is the free variable');
                $this->onlyTheMarkedOne($p, function (string $c) use ($M): bool {
                    if (preg_match('/^x = (.+), y = (.+), z is any number$/u', $c, $m) !== 1) {
                        $this->assertMatchesRegularExpression('/^(no solution|x = −?\d+, y = −?\d+, z = 0 only)$/u', $c);
                        return false;           // one point, or none: not the whole line of solutions
                    }
                    foreach ([-3.0, 0.0, 1.5, 4.0] as $z) {
                        [$x, $y] = [$this->ev(str_replace('z', 'r', $m[1]), ['r' => $z]), $this->ev(str_replace('z', 'r', $m[2]), ['r' => $z])];
                        foreach ($M as $row) {
                            if (abs($row[0] * $x + $row[1] * $y + $row[2] * $z - $row[3]) > 1e-9) {
                                return false;
                            }
                        }
                    }
                    return true;
                });
            } else {
                // Solving: from the equations or the augmented matrix on the page, by elimination, and put back in.
                $system = $M ?? $this->system($l);
                $solution = $this->solve($system);
                $this->assertNotNull($solution, $p['prompt']);
                $this->assertStringContainsString(count($solution) === 3 ? 'z' : 'x', $p['prompt']);
                $this->typedIs($p, $this->asked($p, $solution), 1e-7);
            }
        });
        $this->assertGreaterThanOrEqual(21, count($kinds), implode(', ', $kinds));
    }

    // ---- 8 ---------------------------------------------------------------------------------

    /** What a transformation with a name does to a point (by its rule on coordinates); null for a name not known. */
    private function move(string $name): ?callable
    {
        if (preg_match('/dilation by a factor of (\d+)/', $name, $m) === 1) {
            return static fn(float $x, float $y): array => [$m[1] * $x, $m[1] * $y];
        }
        if (preg_match('/horizontal stretch by a factor of (\d+)/', $name, $m) === 1) {
            return static fn(float $x, float $y): array => [$m[1] * $x, $y];
        }
        if (preg_match('/vertical stretch by a factor of (\d+)/', $name, $m) === 1) {
            return static fn(float $x, float $y): array => [$x, $m[1] * $y];
        }
        foreach ([
            'x-axis' => static fn(float $x, float $y): array => [$x, -$y],
            'y-axis' => static fn(float $x, float $y): array => [-$x, $y],
            'y = −x' => static fn(float $x, float $y): array => [-$y, -$x],
            'y = x' => static fn(float $x, float $y): array => [$y, $x],
            '90° counterclockwise' => static fn(float $x, float $y): array => [-$y, $x],
            '90° clockwise' => static fn(float $x, float $y): array => [$y, -$x],
            '180°' => static fn(float $x, float $y): array => [-$x, -$y],
            'identity' => static fn(float $x, float $y): array => [$x, $y],
        ] as $word => $rule) {
            if (str_contains($name, $word)) {
                return $rule;
            }
        }
        return null;
    }

    /** Whether a 2 × 2 matrix does to every point what $rule does (two points that are not in line with the origin are enough; a third for luck). */
    private function does(?array $M, callable $rule): bool
    {
        if ($M === null || count($M) !== 2 || count($M[0]) !== 2) {
            return false;
        }
        foreach ([[1.0, 0.0], [0.0, 1.0], [2.0, 5.0]] as [$x, $y]) {
            if (!$this->same($this->mmul($M, [[$x], [$y]]), array_map(static fn(float $v): array => [$v], $rule($x, $y)))) {
                return false;
            }
        }
        return true;
    }

    public function testTransformationsAndApplications(): void
    {
        $kinds = $this->each('mat_transformations', function (array $p, array $l): void {
            $kind = $p['kind'];
            $this->givenIsOnPage($p, $this->page($l));
            $env = $this->numeric($l);
            $isPoint = fn(array $want): callable => function (string $c) use ($want): bool {
                $said = $this->point($c);
                $this->assertNotNull($said, $c);
                return abs($said[0] - $want[0]) + abs($said[1] - $want[1]) < 1e-9;
            };
            if ($kind === 'the image of a point') {
                $this->assertSame(1, preg_match('/image of the point (\(.+\)) under T/u', $p['prompt'], $m));
                [$x, $y] = $this->point($m[1]);
                $image = $this->mmul($env['T'], [[$x], [$y]]);
                $this->onlyTheMarkedOne($p, $isPoint([$image[0][0], $image[1][0]]));
            } elseif ($kind === 'the matrix of a named transformation') {
                $this->assertSame(1, preg_match('/^Which matrix is (.+)\?$/u', $l[0], $m));
                $rule = $this->move($m[1]);
                $this->assertNotNull($rule, $m[1]);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->does($this->pm($c), $rule));
            } elseif ($kind === 'what a matrix does') {
                $this->onlyTheMarkedOne($p, function (string $c) use ($env): bool {
                    $rule = $this->move($c);
                    $this->assertNotNull($rule, $c);
                    return $this->does($env['T'], $rule);
                });
            } elseif ($kind === 'one transformation, then another') {
                $this->assertSame(1, preg_match('/^A point is (.+), and THEN the result is (.+)\. Which one matrix/u', $l[0], $m));
                [$first, $second] = [$this->move($m[1]), $this->move($m[2])];
                $this->assertNotNull($first, $m[1]);
                $this->assertNotNull($second, $m[2]);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->does($this->pm($c), static fn(float $x, float $y): array => $second(...$first($x, $y))));
            } elseif ($kind === 'A first, then B, with numbers') {
                $this->assertStringContainsString('transformed by A first, and then the result is transformed by B', $p['prompt']);
                $both = function (float $x, float $y) use ($env): array {
                    $image = $this->mmul($env['B'], $this->mmul($env['A'], [[$x], [$y]]));
                    return [$image[0][0], $image[1][0]];
                };
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->does($this->pm($c), $both));
            } elseif ($kind === 'the area scale factor' || $kind === 'the area of an image') {
                // The image of a triangle of that area, measured by the shoelace formula.
                $area = preg_match('/triangle of area (\d+)/', $p['prompt'], $m) === 1 ? (float)$m[1] : 1.0;
                $this->assertSame($p['given']['area'], (int)$area);
                $corners = array_map(fn(array $c): array => array_column($this->mmul($env['T'], [[$c[0]], [$c[1]]]), 0), [[0.0, 0.0], [2.0, 0.0], [0.0, $area]]);
                $shoelace = 0.0;
                foreach ($corners as $i => [$x, $y]) {
                    [$nx, $ny] = $corners[($i + 1) % 3];
                    $shoelace += $x * $ny - $nx * $y;
                }
                $this->typedIs($p, abs($shoelace) / 2);
            } elseif (isset($p['given']['images'])) {
                $this->assertSame(1, preg_match('/sends the point \(1, 0\) to (\(.+?\)) and the point \(0, 1\) to (\(.+?\))\./u', $p['prompt'], $m));
                [$e1, $e2] = [$this->point($m[1]), $this->point($m[2])];
                if (isset($p['given']['point'])) {
                    // (x, y) is x times (1, 0) plus y times (0, 1), and so is its image.
                    $this->assertSame(1, preg_match('/send the point (\(.+\))\?/u', $p['prompt'], $q));
                    [$x, $y] = $this->point($q[1]);
                    $this->onlyTheMarkedOne($p, $isPoint([$x * $e1[0] + $y * $e2[0], $x * $e1[1] + $y * $e2[1]]));
                } else {
                    $this->onlyTheMarkedOne($p, function (string $c) use ($e1, $e2): bool {
                        $M = $this->pm($c);
                        return $this->same($this->mmul($M, [[1.0], [0.0]]), [[$e1[0]], [$e1[1]]]) && $this->same($this->mmul($M, [[0.0], [1.0]]), [[$e2[0]], [$e2[1]]]);
                    });
                }
            } elseif ($kind === 'quantities times prices') {
                $this->assertSame(1, preg_match('/entry in row (\d) of the product QC/', $p['prompt'], $m));
                $total = 0.0;
                foreach ($env['Q'][(int)$m[1] - 1] as $i => $quantity) {
                    $total += $quantity * $env['C'][$i][0];
                }
                $this->typedIs($p, $total);
            } elseif ($kind === 'what an entry of quantities times prices means') {
                $this->assertSame(1, preg_match('/row 1 is what (\w+) buys and row 2 is what (\w+) buys/', $p['prompt'], $who));
                $this->assertSame(1, preg_match('/entry in row (\d) of the product QC/', $p['prompt'], $m));
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === 'how many dollars ' . $who[(int)$m[1]] . ' spends in all');
            } else {
                $this->assertStringStartsWith('a process', $kind);
                $this->assertSame(1, preg_match('/What is the (top|bottom) entry of v([₁₂])\?/u', $p['prompt'], $m));
                $state = $this->mmul($env['A'], $env['v₀']);
                foreach ([0, 1] as $j) {
                    $this->assertEqualsWithDelta(1.0, $env['A'][0][$j] + $env['A'][1][$j], 1e-12, 'each column of A adds up to 1');
                }
                if ($m[2] === '₂') {
                    $state = $this->mmul($env['A'], $state);
                    $this->assertTrue($this->same($state, $this->mmul($this->mmul($env['A'], $env['A']), $env['v₀'])), 'v₂ is A²v₀');
                }
                $value = $state[$m[1] === 'top' ? 0 : 1][0];
                $this->assertEqualsWithDelta(round($value), $value, 1e-9, 'the numbers stay whole');
                $this->typedIs($p, $value, 1e-7);
            }
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }
}
