<?php
declare(strict_types=1);

/**
 * The last unit of "Hard Algebra II" (HardAlgebra2Puzzles): challenge
 * problems, in the style of four sheets of hard problems the site's owner
 * collected (hard absolute value equations; hard exponents and radicals;
 * the roots of a quadratic turned into the roots of another; remainders and
 * identities of polynomials). Harder than the level of the same topic
 * earlier in the set, and made the same way.
 *
 * 'given' holds, for the tests, what each kind needs to be worked out again
 * from the words on the page; see HardAlgebra2ChallengeTest.
 */
final class HardAlgebra2Challenge {
    use HardAlgebra2Core;

    public const UNIT = 'challenge';

    public const SKILLS = [
        'ha2_ch_abs' => ['title' => 'Challenge: absolute value equations',
            'trick' => 'Mark the points where each absolute value turns (where its inside is 0). They cut the number line into pieces; on each piece every absolute value is plain: the inside or its opposite. Solve on each piece and KEEP only an answer that lies in its own piece. For bars inside bars, peel from the outside: ||u| − a| = b means |u| − a = b or |u| − a = −b.'],
        'ha2_ch_powers' => ['title' => 'Challenge: exponents',
            'trick' => 'Write everything as powers of one base. To compare powers, make the exponents equal (2¹²⁰ = 32²⁴, 3⁷² = 27²⁴). Factor out the smaller power: 3³⁶ − 3³² = 3³²(81 − 1). The last digit of a power repeats in a cycle of 1, 2 or 4. If x is itself a power of 2, x = 2ᵏ, then xˣ = 2^(k·2ᵏ).'],
        'ha2_ch_radicals' => ['title' => 'Challenge: radicals',
            'trick' => 'A radical that goes on for ever contains itself: if x = √(n + √(n + …)), then x = √(n + x), so x² = n + x. Work a finite tower from the inside out. Roots add only when they are like roots: √12 + √108 = 2√3 + 6√3 = 8√3 = √192. Conjugates multiply to a whole number: (2 + √3)(2 − √3) = 1.'],
        'ha2_ch_roots' => ['title' => 'Challenge: new equations from the roots of old ones',
            'trick' => 'If the roots of ax² + bx + c = 0 are α and β, then α + β = −b/a and αβ = c/a, and you never need the roots themselves. α² + β² = (α + β)² − 2αβ; α³ + β³ = (α + β)³ − 3αβ(α + β); (α − β)² = (α + β)² − 4αβ. Find the sum and the product of the NEW roots, then write x² − (sum)x + (product) = 0 and clear fractions. For a cubic ax³ + bx² + cx + d: the sum is −b/a and the product is −d/a.'],
        'ha2_ch_polynomials' => ['title' => 'Challenge: remainders and identities',
            'trick' => 'The remainder on dividing P(x) by x − c is P(c): no division needed, however high the power. Dividing by a quadratic leaves a remainder px + q: put each root of the quadratic into P(x) = (divisor)(quotient) + px + q to get two equations. Two polynomials that are equal for every x have the same coefficients, power by power.'],
    ];

    public const LESSONS = [
        'ha2_ch_abs' => [
            ['Solve |3x − 2| + |x − 2| = 12', ['The turning points are 2/3 and 2. Three pieces.', 'x < 2/3: −(3x − 2) − (x − 2) = 12 gives x = −2, which is in this piece. Keep it.', '2/3 ≤ x < 2: (3x − 2) − (x − 2) = 12 gives x = 6, which is NOT in this piece. Throw it out.', 'x ≥ 2: (3x − 2) + (x − 2) = 12 gives x = 4, which is in this piece.'], 'x = −2 or x = 4'],
            ['Solve ||2x + 5| − 3| = 8', ['Peel the outside: |2x + 5| − 3 = 8 or |2x + 5| − 3 = −8.', '|2x + 5| = 11 or |2x + 5| = −5. The second is impossible.', '2x + 5 = 11 or 2x + 5 = −11.'], 'x = −8 or x = 3'],
            ['How many solutions has |x² − 4x − 5| = 7?', ['x² − 4x − 5 = 7: x² − 4x − 12 = 0, (x − 6)(x + 2) = 0. Two solutions.', 'x² − 4x − 5 = −7: x² − 4x + 2 = 0, discriminant 16 − 8 > 0. Two more (2 ± √2).'], '4'],
            ['How many solutions has |||x − 1| − 1| − 1| = 0?', ['||x − 1| − 1| = 1, so |x − 1| − 1 = 1 or −1.', '|x − 1| = 2 or |x − 1| = 0.', 'x = 3, x = −1, or x = 1.'], '3'],
        ],
        'ha2_ch_powers' => [
            ['If x > 0 and xˣ = 2³⁸⁴, find x', ['Try x = 2ᵏ: then xˣ = 2^(k·2ᵏ), so k·2ᵏ = 384.', 'k = 6 gives 6 · 64 = 384.'], 'x = 64'],
            ['Which is equal to 5(2⁴)(3³²)?', ['5 · 16 = 80 = 81 − 1 = 3⁴ − 1.', '(3⁴ − 1) · 3³² = 3³⁶ − 3³².'], '3³⁶ − 3³²'],
            ['Put in order: 2¹²⁰, 3⁷², 17³⁰', ['2¹²⁰ = (2⁵)²⁴ = 32²⁴ and 3⁷² = (3³)²⁴ = 27²⁴, so 3⁷² < 2¹²⁰.', '2¹²⁰ = (2⁴)³⁰ = 16³⁰ < 17³⁰.'], '3⁷² < 2¹²⁰ < 17³⁰'],
            ['If 6ᴬ = 2 and 6ᴮ = 5, write C in terms of A and B, where 6ᶜ = 15', ['15 = 5 · 3, and 3 = 6/2 = 6¹/6ᴬ = 6^(1 − A).', '15 = 6ᴮ · 6^(1 − A).'], 'C = B − A + 1'],
        ],
        'ha2_ch_radicals' => [
            ['x = √(12 + √(12 + √(12 + …))). Find x', ['The part under the first root after "12 +" is x again: x = √(12 + x).', 'x² − x − 12 = 0, (x − 4)(x + 3) = 0. x is positive.'], 'x = 4'],
            ['√(93 + √(32 + √(274 + √225)))', ['Inside out: √225 = 15. 274 + 15 = 289, and √289 = 17.', '32 + 17 = 49, and √49 = 7. 93 + 7 = 100.'], '10'],
            ['If √12 + √108 = √N, find N', ['2√3 + 6√3 = 8√3.', '8√3 = √(64 · 3).'], 'N = 192'],
            ['(2 + √3)⁹ · (2 − √3)¹⁰', ['(2 + √3)(2 − √3) = 4 − 3 = 1.', 'Pair off nine of each: 1⁹, with one (2 − √3) left over.'], '2 − √3'],
        ],
        'ha2_ch_roots' => [
            ['The roots of 2x² − 6x + 9 = 0 are α and β. Find an equation with integer coefficients whose roots are α² − 1 and β² − 1', ['α + β = 3 and αβ = 9/2. So α² + β² = 9 − 9 = 0.', 'New sum: (α² + β²) − 2 = −2. New product: α²β² − (α² + β²) + 1 = 81/4 + 1 = 85/4.', 'x² + 2x + 85/4 = 0. Multiply by 4.'], '4x² + 8x + 85 = 0'],
            ['The roots of 2x² + 5x + c = 0 differ by 3. Find c', ['(α − β)² = (α + β)² − 4αβ: 9 = 25/4 − 4 · (c/2).', '2c = 25/4 − 9 = −11/4.'], 'c = −11/8'],
            ['One root of x² − 9x + c = 0 is double the other. Find c', ['The roots are r and 2r, and they add to 9: r = 3.', 'c is their product: 3 · 6.'], 'c = 18'],
            ['x³ + 26x² − 6x + 5 = 0: the sum and the product of its roots', ['Sum = −b/a = −26.', 'Product = −d/a = −5. (For a cubic the product has the minus sign.)'], '−26 and −5'],
        ],
        'ha2_ch_polynomials' => [
            ['The remainder when x¹³ + 1 is divided by x − 1', ['It is the value at x = 1: 1 + 1.'], '2'],
            ['The remainder when x⁵ is divided by x² − 3x + 2', ['x² − 3x + 2 = (x − 1)(x − 2). Write x⁵ = (x − 1)(x − 2)Q(x) + px + q.', 'x = 1: 1 = p + q. x = 2: 32 = 2p + q.', 'p = 31 and q = −30.'], '31x − 30'],
            ['(2x + 6)(ax − 5) − x² + 30 is the same as bx for every x. Find b', ['Multiply out: 2ax² + (6a − 10)x − 30 − x² + 30.', 'No x² term: 2a = 1, so a = 1/2.', 'b = 6a − 10.'], 'b = −7'],
            ['(24x² + 25x − 47)/(ax − 2) = −8x − 3 − 53/(ax − 2) for every x. Find a', ['Multiply by ax − 2: 24x² + 25x − 47 = (−8x − 3)(ax − 2) − 53.', 'Compare the x² terms: 24 = −8a.'], 'a = −3'],
        ],
    ];

    // ---- absolute value ---------------------------------------------------------------

    /**
     * The solutions of f(x) = 0 that are sixtieths between −30 and 30, as fractions [numerator, denominator], and how
     * many more times f changes sign between neighbouring sixtieths (solutions that are not such fractions).
     * @return array{0:array<int,array{0:int,1:int}>,1:int}
     */
    private static function scan(callable $f): array {
        $exact = [];
        $crossings = 0;
        $before = null;
        for ($i = -1800; $i <= 1800; $i++) {
            $value = $f($i / 60);
            if (abs($value) < 1e-9) {
                $g = self::gcd($i, 60);
                $exact[] = [intdiv($i, $g), intdiv(60, $g)];
                $before = null;
                continue;
            }
            if ($before !== null && ($before < 0) !== ($value < 0)) {
                $crossings++;
            }
            $before = $value;
        }
        return [$exact, $crossings];
    }

    /** "x = −5/2 or x = 3", smallest first. @param array<int,array{0:int,1:int}> $values */
    private static function solq(array $values): string {
        usort($values, static fn(array $a, array $b): int => $a[0] * $b[1] <=> $b[0] * $a[1]);
        return $values === [] ? 'no solution' : implode(' or ', array_map(static fn(array $v): string => 'x = ' . self::frac($v[0], $v[1]), $values));
    }

    /** A set of solutions as one of five: the wrong ones lose a solution, change a sign, or gain one. */
    private static function solutionChoices(string $kind, string $prompt, array $solutions, array $given): ?array {
        if ($solutions === [] || count($solutions) > 3) {
            return null;
        }
        usort($solutions, static fn(array $a, array $b): int => $a[0] * $b[1] <=> $b[0] * $a[1]);
        $key = static function (array $set): array {
            usort($set, static fn(array $a, array $b): int => $a[0] * $b[1] <=> $b[0] * $a[1]);
            return array_values(array_unique(array_map(static fn(array $v): string => $v[0] . '/' . $v[1], $set)));
        };
        $neg = static fn(array $v): array => [-$v[0], $v[1]];
        $first = $solutions[0];
        $last = $solutions[count($solutions) - 1];
        $sets = [array_slice($solutions, 1), array_slice($solutions, 0, -1), array_map($neg, $solutions), [...array_slice($solutions, 1), $neg($first)], [...array_slice($solutions, 0, -1), $neg($last)],
                 [...$solutions, [$last[0] + $last[1], $last[1]]], [...$solutions, $neg($first)], [[$first[0] - $first[1], $first[1]], ...array_slice($solutions, 1)], []];
        $candidates = [];
        foreach ($sets as $set) {
            $unique = [];
            foreach ($set as $v) {
                $unique[$v[0] . '/' . $v[1]] = $v;
            }
            $candidates[] = [self::solq(array_values($unique)), $key(array_values($unique))];
        }
        return self::choices($kind, $prompt, self::solq($solutions), $key($solutions), $candidates, $given);
    }

    /** "2x − 3" with a real minus sign; "x/2 + 4" when $half. */
    private static function line(int $a, int $b, bool $half = false): string {
        if (!$half) {
            return self::poly([$a, $b]);
        }
        return ($a === 1 ? 'x/2' : ($a === -1 ? '−x/2' : self::m($a) . 'x/2')) . ($b === 0 ? '' : ($b < 0 ? ' − ' : ' + ') . abs($b));
    }

    private static function gen_ch_abs(): ?array {
        $kind = self::r(1, 10);
        if ($kind <= 3) {
            // Two absolute values, added or subtracted.
            [$a1, $a2] = [self::pick([1, 2, 3, 4]), self::pick([1, 1, 2])];
            [$b1, $b2] = [self::r(-7, 7), self::r(-7, 7)];
            $plus = $kind !== 3;
            $k = self::r(1, 14);
            if ($a1 * $b2 === $a2 * $b1) {
                return null;                    // the two turn at the same point
            }
            $left = '|' . self::line($a1, $b1) . '|' . ($plus ? ' + ' : ' − ') . '|' . self::line($a2, $b2) . '|';
            [$solutions, $more] = self::scan(static fn(float $x): float => abs($a1 * $x + $b1) + ($plus ? 1 : -1) * abs($a2 * $x + $b2) - $k);
            if ($more > 0 || count($solutions) > 3) {
                return null;
            }
            return self::solutionChoices($plus ? 'a sum of two absolute values' : 'a difference of two absolute values', "Solve: $left = $k", $solutions, ['equation' => [$left, (string)$k]]);
        }
        if ($kind === 4) {
            // An absolute value on each side, one with a number taken off: |x − p| = |bx + c| − d.
            [$p, $b, $c, $d] = [self::r(-6, 6), self::pick([2, 3]), self::r(-6, 6), self::r(1, 6)];
            [$left, $right] = ['|' . self::line(1, -$p) . '|', '|' . self::line($b, $c) . '| − ' . $d];
            [$solutions, $more] = self::scan(static fn(float $x): float => abs($x - $p) - abs($b * $x + $c) + $d);
            return $more > 0 ? null : self::solutionChoices('an absolute value on each side', "Solve: $left = $right", $solutions, ['equation' => [$left, $right]]);
        }
        if ($kind === 5) {
            // Equal absolute values, one with a half in it: the insides are equal or opposite.
            [$a, $b, $c, $d] = [self::pick([1, 3]), self::r(-6, 6), self::pick([2, 3, 4]), self::r(-8, 8)];
            [$left, $right] = ['|' . self::line($a, $b, true) . '|', '|' . self::line($c, $d) . '|'];
            [$solutions, $more] = self::scan(static fn(float $x): float => abs($a * $x / 2 + $b) - abs($c * $x + $d));
            return $more > 0 ? null : self::solutionChoices('equal absolute values, with a fraction', "Solve: $left = $right", $solutions, ['equation' => [$left, $right]]);
        }
        if ($kind === 6) {
            // Bars inside bars: ||ax + b| − c| = d.
            [$a, $b, $c, $d] = [self::pick([1, 2, 3]), self::r(-7, 7), self::r(1, 9), self::r(1, 9)];
            [$solutions, $more] = self::scan(static fn(float $x): float => abs(abs($a * $x + $b) - $c) - $d);
            $inner = self::line($a, $b);
            return $more > 0 ? null : self::solutionChoices('bars inside bars', "Solve: ||$inner| − $c| = $d", $solutions, ['equation' => ["√((√(($inner)^2) − $c)^2)", (string)$d], 'page' => "||$inner| − $c| = $d"]);
        }
        if ($kind === 7) {
            // Many bars: ||||x − a| − b| − b| − b| = 0 or b. How many solutions?
            [$a, $b, $depth] = [self::r(-4, 4), self::r(1, 3), self::r(2, 4)];
            $right = self::pick([0, 0, $b]);
            [$page, $machine] = [self::line(1, -$a), '(' . self::line(1, -$a) . ')'];
            [$page, $machine] = ["|$page|", "√($machine^2)"];
            for ($i = 1; $i < $depth; $i++) {
                [$page, $machine] = ["|$page − $b|", "√(($machine − $b)^2)"];
            }
            [$solutions, $more] = self::scan(static function (float $x) use ($a, $b, $depth, $right): float {
                $value = abs($x - $a);
                for ($i = 1; $i < $depth; $i++) {
                    $value = abs($value - $b);
                }
                return $value - $right;
            });
            if ($more > 0) {
                return null;
            }
            return self::whole("many bars, $depth deep", "How many solutions does this equation have?\n$page = $right", count($solutions), ['equation' => [$machine, (string)$right], 'page' => "$page = $right", 'count' => true]);
        }
        // The absolute value of a quadratic.
        [$b, $c, $k] = [self::r(-6, 6), self::r(-9, 9), self::r(0, 16)];
        $left = '|' . self::poly([1, $b, $c]) . '|';
        [$solutions, $more] = self::scan(static fn(float $x): float => abs($x * $x + $b * $x + $c) - $k);
        if ($kind <= 9) {
            return self::whole('a quadratic inside, how many', "How many real solutions does this equation have?\n$left = $k", count($solutions) + $more, ['equation' => [$left, (string)$k], 'count' => true]);
        }
        return $more > 0 ? null : self::solutionChoices('a quadratic inside', "Solve: $left = $k", $solutions, ['equation' => [$left, (string)$k]]);
    }

    // ---- exponents --------------------------------------------------------------------

    private static function gen_ch_powers(): ?array {
        $kind = self::r(1, 12);
        if ($kind === 1) {
            // x^x = 2^N with x = 2^k, so N = k · 2^k.
            $k = self::r(2, 8);
            $n = $k * 2 ** $k;
            return self::whole('x to the x', 'If x > 0 and xˣ = ' . self::pw('2', $n) . ', what is x?', 2 ** $k, ['xx' => $n]);
        }
        if ($kind === 2) {
            // x² = 2^a, and x^x = 2^y: y = h · 2^h with h = a/2.
            $h = self::pick([4, 8, 16, 32, 6, 10, 12, 20, 40, 80]);
            $write = static function (int $odd, int $power): string {
                return ($odd === 1 ? '' : $odd . ' · ') . self::pw('2', $power);
            };
            [$odd, $twos] = [$h, 0];
            while ($odd % 2 === 0) {
                $odd = intdiv($odd, 2);
                $twos++;
            }
            return self::mc('x squared, then x to the x', 'If x > 0, x² = ' . self::pw('2', 2 * $h) . ' and xˣ = 2ʸ, what is y?', $write($odd, $h + $twos),
                [$write(1, $h), $write(1, 2 * $h), $write($odd, $h), $write(1, $h + $twos + 1), $write($odd, 2 * $h + $twos), (string)$h, (string)(2 * $h), $write(1, $twos + 1)], ['x2xx' => 2 * $h]);
        }
        if ($kind <= 4) {
            // b^(n+k) − b^n = (b^k − 1) · b^n, both ways round.
            [$b, $k] = self::pick([[3, 4], [3, 2], [3, 3], [2, 4], [2, 3], [2, 5], [5, 2], [3, 1], [5, 1], [2, 6]]);
            $n = self::r(10, 30);
            $factor = $b ** $k - 1;
            $product = $factor . ' · ' . self::pw((string)$b, $n);
            $difference = self::pw((string)$b, $n + $k) . ' − ' . self::pw((string)$b, $n);
            if ($kind === 3) {
                return self::mc('a difference of powers, factored', "Which is equal to $difference?", $product,
                    [self::pw((string)$b, $k), ($b ** $k) . ' · ' . self::pw((string)$b, $n), ($b - 1) . ' · ' . self::pw((string)$b, $n), $k . ' · ' . self::pw((string)$b, $n), self::pw((string)$b, 2 * $n + $k), ($factor + 2) . ' · ' . self::pw((string)$b, $n),
                     $factor . ' · ' . self::pw((string)$b, $n + 1)], ['same' => $difference]);
            }
            return self::mc('a product written as a difference of powers', "Which is equal to $product?", $difference,
                [self::pw((string)$b, $n + $k) . ' + ' . self::pw((string)$b, $n), self::pw((string)$b, $n + $k - 1) . ' − ' . self::pw((string)$b, $n + 1), self::pw((string)$b, $n + $k), self::pw((string)$b, $n + $k + 1) . ' − ' . self::pw((string)$b, $n),
                 self::pw((string)$b, $n + $k) . ' − ' . self::pw((string)$b, $n - 1), self::pw((string)$b, $n + $k) . ' − ' . self::pw((string)$b, $k)], ['same' => $product]);
        }
        if ($kind === 5) {
            // The same power added to itself b times.
            [$b, $n] = [self::pick([2, 3, 4, 5]), self::r(8, 20)];
            $sum = implode(' + ', array_fill(0, $b, self::pw((string)$b, $n)));
            return self::mc('a power added to itself', "Which is equal to $sum?", self::pw((string)$b, $n + 1),
                [self::pw((string)$b, $b * $n), self::pw((string)($b * $b), $n), self::pw((string)$b, $n + $b), self::pw((string)$b, 2 * $n), self::pw((string)($b * $b), $b * $n), self::pw((string)$b, $n + 2)], ['same' => $sum]);
        }
        if ($kind === 6) {
            // The last digit of a power, or of a sum or product of two.
            $last = static fn(int $base, int $power): int => [1 => $base % 10, 2 => $base ** 2 % 10, 3 => $base ** 3 % 10, 0 => $base ** 4 % 10][$power % 4];
            [$a, $b] = [self::pick([2, 3, 7, 8, 12, 13, 17, 18, 23, 27, 9, 19, 4, 14]), self::pick([2, 3, 7, 8, 13, 17, 9, 4])];
            [$m, $n] = [self::r(11, 99), self::r(11, 99)];
            $how = self::pick(['one', 'sum', 'product']);
            if ($a === $b) {
                return null;
            }
            [$la, $lb] = [$last($a % 10, $m), $last($b % 10, $n)];
            if ($how === 'one') {
                return self::whole('the last digit of a power', 'What is the units digit of ' . self::pw((string)$a, $m) . '?', $la, ['digit' => [[$a, $m]], 'how' => 'one']);
            }
            $text = self::pw((string)$a, $m) . ($how === 'sum' ? ' + ' : ' · ') . self::pw((string)$b, $n);
            return self::whole("the last digit of a $how of powers", "What is the units digit of $text?", ($how === 'sum' ? $la + $lb : $la * $lb) % 10, ['digit' => [[$a, $m], [$b, $n]], 'how' => $how]);
        }
        if ($kind === 7) {
            // Three powers to put in order: the same exponent once each is written as (b^e)^g.
            $pool = self::shuffled([[2, 5], [3, 3], [5, 2], [2, 7], [5, 3], [11, 2], [3, 5], [2, 8], [6, 3], [7, 2], [2, 6], [3, 4], [10, 2], [17, 1], [2, 4], [31, 1], [26, 1], [3, 2], [2, 3]]);
            $items = array_slice($pool, 0, 3);
            $values = array_map(static fn(array $i): int => $i[0] ** $i[1], $items);
            if (count(array_unique($values)) < 3 || count(array_unique(array_column($items, 0))) < 3) {
                return null;                    // equal, or two with the same base (too easy)
            }
            $g = self::pick([6, 10, 12, 20, 24, 30]);
            $names = ['I', 'II', 'III'];
            $order = [0, 1, 2];
            usort($order, static fn(int $x, int $y): int => $values[$x] <=> $values[$y]);
            $say = static fn(array $o): string => implode(', ', array_map(static fn(int $i): string => $names[$i], $o));
            $lines = [];
            foreach ($items as $i => [$base, $e]) {
                $lines[] = $names[$i] . '.  ' . self::pw((string)$base, $e * $g);
            }
            return self::mc('powers in order', "Put these in order, from smallest to largest.\n" . implode("\n", $lines), $say($order),
                array_map($say, [[0, 1, 2], [0, 2, 1], [1, 0, 2], [1, 2, 0], [2, 0, 1], [2, 1, 0]]), ['rank' => array_map(static fn(array $i): array => [$i[0], $i[1] * $g], $items)]);
        }
        if ($kind === 8) {
            // If 3x − y = 12, then 8^x / 2^y = 2^12.
            [$b, $m, $k] = self::pick([[2, 3, 6], [2, 3, 5], [2, 2, 7], [3, 2, 4], [3, 3, 3], [2, 4, 6], [5, 2, 3], [2, 5, 8], [3, 2, 5], [2, 3, 10]]);
            $big = $b ** $m;
            if (self::r(1, 2) === 1) {
                return self::whole('a quotient of powers, from a linear equation', "If {$m}x − y = $k, what is the value of {$big}ˣ ÷ {$b}ʸ?", $b ** $k, ['linear' => [$b, $m, $k, -1]]);
            }
            return self::whole('a product of powers, from a linear equation', "If x + {$m}y = $k, what is the value of {$b}ˣ · {$big}ʸ?", $b ** $k, ['linear' => [$b, $m, $k, 1]]);
        }
        if ($kind === 9) {
            // y = 7^x: 49^x − 7^(x + 2) = y² − 49y.
            [$b, $s] = [self::pick([2, 3, 5, 7]), self::pick([1, 2])];
            $plus = self::r(1, 3) === 1;
            $text = ($b * $b) . 'ˣ' . ($plus ? ' + ' : ' − ') . "$b^(x + $s)";
            $sign = $plus ? ' + ' : ' − ';
            return self::mc('in terms of y', "If y = {$b}ˣ, which expression is equal to $text for every x?", 'y²' . $sign . ($b ** $s) . 'y',
                ['y²' . $sign . 'y', 'y²' . $sign . (2 * $b) . 'y', 'y²' . $sign . ($s === 1 ? $b * $b : $b) . 'y', '2y' . $sign . ($b ** $s) . 'y', 'y²' . $sign . ($b ** $s), 'y²' . ($plus ? ' − ' : ' + ') . ($b ** $s) . 'y', 'y²'],
                ['subst' => [$b, $s, $plus ? 1 : -1]]);
        }
        if ($kind === 10) {
            // 6^A = 2, 6^B = 5: 6^C = 15 gives C = B − A + 1.
            [$n, $p, $q] = self::pick([[6, 2, 3], [6, 3, 2], [10, 2, 5], [10, 5, 2], [15, 3, 5], [15, 5, 3], [14, 2, 7]]);
            $r = self::pick(array_values(array_diff([5, 7, 11, 3, 2], [$p, $q])));
            [$target, $answer] = self::pick([[$r * $q, 'B − A + 1'], [$p * $p * $r, '2A + B'], [$q, '1 − A'], [$p * $n, 'A + 1'], [$q * $q, '2 − 2A'], [$r * $n, 'B + 1'], [$r * $r * $p, 'A + 2B']]);
            return self::mc('an exponent in terms of two others', "If {$n}ᴬ = $p, {$n}ᴮ = $r and {$n}ᶜ = $target, which is C in terms of A and B?", $answer,
                ['B − A + 1', '2A + B', '1 − A', 'A + 1', '2 − 2A', 'B + 1', 'A + 2B', 'A + B', 'AB', 'B − A', 'A + B + 1', '2AB'], ['letters' => [$n, $p, $r, $target]]);
        }
        if ($kind === 11) {
            // Quadratic in b^x, with a shifted exponent: b^(2x + 1) + (m − b^(k + 1)) b^x − m b^k = 0, so b^x = b^k.
            [$b, $k, $m] = [self::pick([2, 3]), self::r(1, 3), self::r(1, 9)];
            $middle = $m - $b ** ($k + 1);
            if ($middle === 0) {
                return null;
            }
            $text = "$b^(2x + 1) " . ($middle < 0 ? '− ' : '+ ') . (abs($middle) === 1 ? '' : abs($middle) . ' · ') . "{$b}ˣ − " . $m * $b ** $k . ' = 0';
            return self::whole('a quadratic in a power, with a shifted exponent', "Solve for the real number x:\n$text", $k, ['expq' => [$b, $middle, -$m * $b ** $k]]);
        }
        // A product of powers of one base: add the exponents.
        [$b, $a1, $c1, $a2, $c2, $m] = [self::pick([2, 3, 4, 5]), self::nz(-4, 4), self::r(-5, 5), self::nz(-4, 4), self::r(-5, 5), self::r(1, 3)];
        if ($a1 + $a2 === 0) {
            return null;
        }
        $e = static fn(int $a, int $c): string => self::poly([$a, $c]);
        $shown = self::frac(-$m - $c1 - $c2, $a1 + $a2);
        return self::typed('a product of powers equal to a fraction', "Solve for x:\n$b^(" . $e($a1, $c1) . ") · $b^(" . $e($a2, $c2) . ') = 1/' . $b ** $m, (-$m - $c1 - $c2) / ($a1 + $a2), $shown,
            ['expprod' => [$b, [$a1, $c1], [$a2, $c2], $m]], ['/'], 'like −3/2');
    }

    // ---- radicals ---------------------------------------------------------------------

    private static function gen_ch_radicals(): ?array {
        $kind = self::r(1, 9);
        if ($kind <= 2) {
            // √(n ± √(n ± …)) for ever: x² = n ± x.
            $k = self::r(3, 12);
            $n = $k * ($k - 1);
            $plus = $kind === 1;
            $s = $plus ? '+' : '−';
            return self::whole($plus ? 'a root that goes on for ever, added' : 'a root that goes on for ever, subtracted',
                "x is a positive number, and\nx = √($n $s √($n $s √($n $s …)))\nwhere the pattern goes on for ever. What is x?", $plus ? $k : $k - 1, ['forever' => [$n, $plus ? 1 : -1]]);
        }
        if ($kind === 3) {
            // A finite tower, from the inside out.
            $depth = self::r(3, 4);
            $t = self::r(4, 16);
            $text = '√' . $t * $t;
            $numbers = [$t * $t];
            for ($i = 1; $i < $depth; $i++) {
                $next = self::r(4, 18);
                $c = $next * $next - $t;
                $text = "√($c + $text)";
                $numbers[] = $c;
                $t = $next;
            }
            return self::whole('a tower of roots', "Evaluate:\n$text", $t, ['tower' => $numbers]);
        }
        if ($kind === 4) {
            // √a ± √b = √N.
            [$rad, $m, $n] = [self::pick([2, 3, 5, 6, 7]), self::r(2, 6), self::r(1, 5)];
            $plus = self::r(1, 3) !== 1;
            if (!$plus && $m <= $n) {
                return null;
            }
            $total = $plus ? $m + $n : $m - $n;
            return self::whole($plus ? 'a sum of roots as one root' : 'a difference of roots as one root', 'If √' . $m * $m * $rad . ($plus ? ' + ' : ' − ') . '√' . $n * $n * $rad . ' = √N, what is N?', $total * $total * $rad,
                ['oneroot' => [$m * $m * $rad, $n * $n * $rad, $plus ? 1 : -1]]);
        }
        if ($kind <= 6) {
            // Conjugates whose product is 1, to high powers.
            [$u, $v, $q] = self::pick([[2, 1, 3], [3, 2, 2], [5, 2, 6], [7, 4, 3], [4, 1, 15], [9, 4, 5], [6, 1, 35], [17, 12, 2]]);
            $n = self::r(5, 14);
            $extra = $kind === 5 ? 1 : 2;
            $big = "$u + " . ($v === 1 ? '' : $v) . "√$q";
            $small = "$u − " . ($v === 1 ? '' : $v) . "√$q";
            $write = static fn(int $whole, int $root): string => $whole . ($root < 0 ? ' − ' : ' + ') . (abs($root) === 1 ? '' : abs($root)) . "√$q";
            $expr = "($big)^$n · ($small)^" . ($n + $extra);
            $answer = $extra === 1 ? $small : $write($u * $u + $v * $v * $q, -2 * $u * $v);
            return self::mc("conjugates to high powers, $extra left over", "Evaluate:\n$expr", $answer,
                [$big, $small, '1', $write($u * $u + $v * $v * $q, -2 * $u * $v), $write($u * $u + $v * $v * $q, 2 * $u * $v), (string)(2 * $u), '0', (string)($u * $u - $v * $v * $q + 1)], ['same' => $expr]);
        }
        if ($kind === 7) {
            // Roots raised to powers that clear them.
            [$a, $b] = [self::pick([2, 3, 5]), self::pick([2, 3, 5, 7])];
            [$m, $n] = [self::r(1, 4), self::r(1, 3)];
            if ($a ** $m * $b ** $n > 20000) {
                return null;
            }
            return self::whole('roots to powers', "Evaluate: (∛$a)^" . 3 * $m . " · (√$b)^" . 2 * $n, $a ** $m * $b ** $n, ['cleared' => [[$a, 3, 3 * $m], [$b, 2, 2 * $n]]]);
        }
        if ($kind === 8) {
            // (√a + √b)² − (√a − √b)² = 4√(ab), made to come out whole.
            [$a, $b] = self::pick([[2, 8], [3, 12], [2, 18], [5, 20], [3, 27], [2, 32], [6, 24], [7, 28]]);
            return self::whole('a difference of squares of sums of roots', "Evaluate: (√$a + √$b)² − (√$a − √$b)²", (int)round(4 * sqrt($a * $b)), ['same' => "(√$a + √$b)^2 − (√$a − √$b)^2"]);
        }
        // √(a + 2√b) = √m + √n when m + n = a and mn = b.
        [$m, $n] = [self::r(1, 9), self::r(1, 9)];
        if ($m <= $n || (int)round(sqrt($m * $n)) ** 2 === $m * $n) {
            return null;
        }
        $write = static fn(int $x): string => self::surd(1, 1, $x);
        $expr = '√(' . ($m + $n) . ' − 2√' . $m * $n . ')';
        return self::mc('a root of a root, denested', "Which is equal to $expr?", $write($m) . ' − ' . $write($n),
            [$write($n) . ' − ' . $write($m), $write($m) . ' + ' . $write($n), $write($m + $n) . ' − ' . self::surd(1, 1, 2 * $m * $n), $write($m + $n) . ' − ' . self::surd(2, 1, $m * $n), $write($m * $n) . ' − ' . $write($m + $n),
             $write($m + $n - 2)], ['same' => $expr]);
    }

    // ---- the roots of a quadratic, made into the roots of another -------------------------

    /** The equation with whole coefficients, no common factor and a positive first one, whose roots add to $sum and multiply to $product (fractions [n, d]). */
    private static function equationFrom(array $sum, array $product): string {
        $den = abs($sum[1] * $product[1]) / self::gcd($sum[1], $product[1]);
        $c = [(int)$den, (int)(-$sum[0] * $den / $sum[1]), (int)($product[0] * $den / $product[1])];
        $g = self::gcd(self::gcd($c[0], $c[1]), $c[2]);
        return self::poly(array_map(static fn(int $v): int => intdiv($v, $g), $c)) . ' = 0';
    }

    /** Fractions [n, d]: sums, products, quotients. */
    private static function q(array $x, array $y, string $op): array {
        [$n, $d] = match ($op) {
            '+' => [$x[0] * $y[1] + $y[0] * $x[1], $x[1] * $y[1]],
            '-' => [$x[0] * $y[1] - $y[0] * $x[1], $x[1] * $y[1]],
            '*' => [$x[0] * $y[0], $x[1] * $y[1]],
            default => [$x[0] * $y[1], $x[1] * $y[0]],
        };
        $g = self::gcd($n, $d) ?: 1;
        return $d < 0 ? [-intdiv($n, $g), -intdiv($d, $g)] : [intdiv($n, $g), intdiv($d, $g)];
    }

    private static function gen_ch_roots(): ?array {
        $kind = self::r(1, 12);
        if ($kind <= 7) {
            [$a, $b, $c] = [self::pick([1, 1, 2, 3]), self::nz(-6, 6), self::nz(-6, 9)];
            if (self::gcd(self::gcd($a, $b), $c) !== 1 || $b * $b === 4 * $a * $c) {
                return null;                    // (a double root would let an equation with only one of the new roots pass for right)
            }
            [$S, $P] = [self::q([-$b, 1], [$a, 1], '/'), self::q([$c, 1], [$a, 1], '/')];
            $S2 = self::q(self::q($S, $S, '*'), self::q([2, 1], $P, '*'), '-');           // α² + β²
            $k = self::nz(-3, 3);
            [$name, $roots, $sum, $product, $slip] = match ($kind) {
                1 => ['squares', 'α² and β²', $S2, self::q($P, $P, '*'), [self::q($S, $S, '*'), self::q($P, $P, '*')]],
                2 => ['squares, shifted', 'α² ' . ($k < 0 ? '− ' : '+ ') . abs($k) . ' and β² ' . ($k < 0 ? '− ' : '+ ') . abs($k), self::q($S2, [2 * $k, 1], '+'),
                      self::q(self::q(self::q($P, $P, '*'), self::q([$k, 1], $S2, '*'), '+'), [$k * $k, 1], '+'), [self::q($S2, [$k, 1], '+'), self::q(self::q($P, $P, '*'), [$k * $k, 1], '+')]],
                3 => ['reciprocals', '1/α and 1/β', self::q($S, $P, '/'), self::q([1, 1], $P, '/'), [self::q([1, 1], $S, '/'), self::q([1, 1], $P, '/')]],
                4 => ['each plus its reciprocal', 'α + 1/α and β + 1/β', self::q($S, self::q($S, $P, '/'), '+'), self::q(self::q($P, self::q([1, 1], $P, '/'), '+'), self::q($S2, $P, '/'), '+'),
                      [self::q($S, self::q([1, 1], $S, '/'), '+'), self::q($P, self::q([1, 1], $P, '/'), '+')]],
                5 => ['a square over the other root', 'α²/β and β²/α', self::q(self::q(self::q(self::q($S, $S, '*'), $S, '*'), self::q(self::q([3, 1], $S, '*'), $P, '*'), '-'), $P, '/'), $P,
                      [self::q(self::q(self::q($S, $S, '*'), $S, '*'), $P, '/'), $P]],
                6 => ['the sum over each root', '(α + β)/α and (α + β)/β', self::q(self::q($S, $S, '*'), $P, '/'), self::q(self::q($S, $S, '*'), $P, '/'), [self::q($S, $P, '/'), self::q(self::q($S, $S, '*'), $P, '/')]],
                default => ['a multiple, shifted', abs($k) + 1 . 'α + 1 and ' . (abs($k) + 1) . 'β + 1', self::q(self::q([abs($k) + 1, 1], $S, '*'), [2, 1], '+'),
                            self::q(self::q(self::q([(abs($k) + 1) ** 2, 1], $P, '*'), self::q([abs($k) + 1, 1], $S, '*'), '+'), [1, 1], '+'), [self::q(self::q([abs($k) + 1, 1], $S, '*'), [1, 1], '+'), self::q([(abs($k) + 1) ** 2, 1], $P, '*')]],
            };
            if (max(abs($sum[0]), abs($sum[1]), abs($product[0]), abs($product[1])) > 150 || $sum[0] === 0) {
                return null;
            }
            $neg = static fn(array $x): array => [-$x[0], $x[1]];
            $equation = self::poly([$a, $b, $c]);
            return self::mc("new roots: $name", "The roots of $equation = 0 are α and β. Which equation has the roots $roots?", self::equationFrom($sum, $product),
                [self::equationFrom($neg($sum), $product), self::equationFrom($sum, $neg($product)), self::equationFrom($slip[0], $slip[1]), self::equationFrom($slip[0], $product), self::equationFrom($sum, $slip[1]),
                 self::equationFrom($product, $sum), self::equationFrom($neg($slip[0]), $slip[1])], ['newroots' => [[$a, $b, $c], $kind, $k]]);
        }
        if ($kind === 8) {
            // The roots differ by d: (α − β)² = S² − 4P.
            [$a, $b, $d] = [self::pick([1, 2, 3, 4]), self::nz(-9, 9), self::r(1, 6)];
            return self::typed('the roots differ by a given amount', 'The roots of ' . self::poly([$a, $b, 0]) . " + c = 0 differ by $d. What is c? (A whole number or a fraction.)", ($b * $b - $a * $a * $d * $d) / (4 * $a),
                self::frac($b * $b - $a * $a * $d * $d, 4 * $a), ['differ' => [$a, $b, $d]], ['/'], 'like −11/8');
        }
        if ($kind === 9) {
            // One root is k times the other.
            [$k, $r, $a] = [self::pick([2, 2, 3, 4]), self::nz(-5, 5), self::pick([1, 1, 2])];
            $times = [2 => 'double', 3 => 'three times', 4 => 'four times'][$k];
            return self::whole("one root is $times the other", 'One root of ' . self::poly([$a, -$a * ($k + 1) * $r, 0]) . " + c = 0 is $times the other. What is c?", $a * $k * $r * $r, ['multiple' => [$a, -$a * ($k + 1) * $r, $k]]);
        }
        if ($kind <= 11) {
            // A cubic: sum, product, and the sum of the products two at a time.
            [$a, $b, $c, $d] = [self::pick([1, 1, 2]), self::nz(-12, 30), self::nz(-9, 9), self::nz(-9, 9)];
            [$what, $n] = self::pick([['sum', -$b], ['product', -$d], ['sum of the products of the roots taken two at a time', $c]]);
            return self::typed("a cubic, the $what", 'The equation ' . self::poly([$a, $b, $c, $d]) . " = 0 has three roots (real or complex). What is the $what" . ($what === 'sum' || $what === 'product' ? ' of the roots' : '') . '?', $n / $a, self::frac($n, $a),
                ['cubic' => [$a, $b, $c, $d], 'ask' => $what], ['/'], 'like −5/2');
        }
        // From a sum and a product that are fractions.
        [$s, $p] = [[self::nz(-7, 7), self::pick([2, 3, 5])], [self::nz(-7, 7), self::pick([2, 3, 4])]];
        [$s, $p] = [self::q($s, [1, 1], '*'), self::q($p, [1, 1], '*')];
        $neg = static fn(array $x): array => [-$x[0], $x[1]];
        return self::mc('from a sum and a product that are fractions', 'Which equation has roots whose sum is ' . self::frac($s[0], $s[1]) . ' and whose product is ' . self::frac($p[0], $p[1]) . '?', self::equationFrom($s, $p),
            [self::equationFrom($neg($s), $p), self::equationFrom($s, $neg($p)), self::equationFrom($neg($s), $neg($p)), self::equationFrom($p, $s), self::equationFrom($neg($p), $s), self::equationFrom([$s[1], $s[0]], $p)], ['sumproduct' => [$s, $p]]);
    }

    // ---- remainders and identities ---------------------------------------------------------

    private static function gen_ch_polynomials(): ?array {
        $kind = self::r(1, 11);
        if ($kind <= 2) {
            // A high power divided by x − 1 or x + 1: the remainder is the value there.
            [$n, $m, $c] = [self::r(11, 99), self::r(2, 9), self::nz(-9, 9)];
            $at = self::pick([1, -1]);
            $k = self::nz(-4, 4);
            $text = self::pw('x', $n) . ($k < 0 ? ' − ' : ' + ') . (abs($k) === 1 ? '' : abs($k)) . self::pw('x', $m) . ($c < 0 ? ' − ' : ' + ') . abs($c);
            return self::whole('the remainder of a high power, dividing by x ' . ($at === 1 ? '− 1' : '+ 1'), "What is the remainder when $text is divided by " . self::poly([1, -$at]) . '?', $at ** $n + $k * $at ** $m + $c,
                ['remainder' => [[$n, 1], [$m, $k], [0, $c]], 'at' => $at]);
        }
        if ($kind <= 4) {
            // Dividing by a quadratic with two whole roots: the remainder px + q agrees with the polynomial at both.
            [$r1, $r2] = self::pick([[1, -1], [0, 1], [1, 2], [0, -1], [0, 2], [-1, 2], [1, -2]]);
            $n = self::r(4, 9);
            $c = self::r(-5, 5);
            [$v1, $v2] = [$r1 ** $n + $c, $r2 ** $n + $c];
            $p = intdiv($v1 - $v2, $r1 - $r2);
            if (($v1 - $v2) % ($r1 - $r2) !== 0) {
                return null;
            }
            $q = $v1 - $p * $r1;
            $text = self::pw('x', $n) . ($c === 0 ? '' : ($c < 0 ? ' − ' : ' + ') . abs($c));
            return self::mc('the remainder on dividing by a quadratic', "What is the remainder when $text is divided by " . self::poly(self::fromRoots([$r1, $r2])) . '?', self::poly([$p, $q]),
                [self::poly([$p, -$q]), self::poly([-$p, $q]), self::poly([$q, $p]), (string)$v1 === self::poly([$p, $q]) ? '0' : self::m($v1), self::m($v2), self::poly([$p + 1, $q - 1]), self::poly([$p, $q + $p]), '0', self::poly([$p - 1, $q])],
                ['remainder' => [[$n, 1], [0, $c]], 'roots' => [$r1, $r2]]);
        }
        if ($kind === 5) {
            // Divisible by x − c with an unknown coefficient: find it, and the other factor.
            [$c, $p, $q] = [self::nz(-4, 4), self::pick([1, 2, 3]), self::r(1, 9)];
            if (abs($q) === abs($p * $c)) {
                return null;                    // or px + q, offered as a wrong answer, would be a multiple of the divisor given
            }
            $full = self::pmul([1, -$c], [$p, 0, $q]);                   // p x³ − pc x² + q x − qc
            $text = self::coef($full[0]) . 'x³' . ($full[1] < 0 ? ' − ' : ' + ') . (abs($full[1]) === 1 ? '' : abs($full[1])) . 'x² + kx' . ($full[3] < 0 ? ' − ' : ' + ') . abs($full[3]);
            return self::mc('divisible, so also divisible by', "If $text is divisible by " . self::poly([1, -$c]) . ', then it is also divisible by:', self::poly([$p, 0, $q]),
                [self::poly([$p, 0, -$q]), self::poly([$p, 0, $q + 1]), self::poly([1, $c]), self::poly([$p, $q]), self::poly([$p, 0, $q * $c * ($c < 0 ? -1 : 1) + 1]), self::poly([1, 0, $q]) === self::poly([$p, 0, $q]) ? self::poly([2, 0, $q]) : self::poly([1, 0, $q]),
                 self::poly([$p, -$q])], ['divisible' => [$full[0], $full[1], $full[3]], 'at' => $c]);
        }
        if ($kind === 6) {
            // (px + q)(ax − r) − mx² + qr is bx for every x: a = m/p, b = qa − pr.
            [$p, $q, $r] = [self::pick([2, 3, 4]), self::nz(-9, 9), self::nz(-6, 6)];
            [$an, $ad] = self::pick([[1, 1], [2, 1], [-1, 1], [1, 2], [3, 2], [3, 1], [-1, 2]]);     // a itself, as a fraction
            if ($p * $an % $ad !== 0) {
                return null;
            }
            $m = intdiv($p * $an, $ad);
            $text = '(' . self::poly([$p, $q]) . ')(ax ' . ($r < 0 ? '+ ' : '− ') . abs($r) . ') ' . ($m < 0 ? '+ ' : '− ') . (abs($m) === 1 ? '' : abs($m)) . 'x² ' . ($q * $r < 0 ? '− ' : '+ ') . abs($q * $r);
            return self::typed('an identity with two unknown numbers', "In the expression\n$text\na is a constant. If the expression is equal to bx for every x, where b is a constant, what is b? (A whole number or a fraction.)", $q * $an / $ad - $p * $r,
                self::frac($q * $an - $p * $r * $ad, $ad), ['identity' => [$p, $q, $r, $m]], ['/'], 'like −7/2');
        }
        if ($kind === 7) {
            // (ax + d)(q₁x + q₀) + rem over ax + d: find a from the x² terms.
            [$a, $d, $q1, $q0, $rem] = [self::nz(-5, 5), self::nz(-4, 4), self::nz(-8, 8), self::nz(-6, 6), self::nz(-60, 60)];
            if (abs($a) === 1) {
                return null;
            }
            $top = self::padd(self::pmul([$a, $d], [$q1, $q0]), [$rem]);
            $den = 'ax ' . ($d < 0 ? '− ' : '+ ') . abs($d);
            $text = '(' . self::poly($top) . ")/($den) = " . self::poly([$q1, $q0]) . ($rem < 0 ? ' − ' : ' + ') . abs($rem) . "/($den)";
            return self::whole('an identity with a fraction', "The equation\n$text\nis true for every x for which it makes sense, and a is a constant. What is a?", $a, ['division' => [$top, $d, [$q1, $q0], $rem]]);
        }
        if ($kind === 8) {
            // A line and a parabola: how many points in common.
            [$r, $s, $lead] = [self::r(-5, 5), self::r(-5, 5), self::pick([1, 1, 2, -1])];
            [$m, $c] = [self::r(-4, 4), self::r(-12, 12)];
            $parabola = self::pmul([$lead], self::fromRoots([$r, $s]));
            $difference = self::padd($parabola, [$m, $c], -1);
            $disc = $difference[1] ** 2 - 4 * $difference[0] * $difference[2];
            return self::whole('a line and a parabola, ' . ($disc > 0 ? 'two points' : ($disc === 0 ? 'one point' : 'no points')), "How many ordered pairs (x, y) satisfy both equations?\ny = " . self::factored([$r, $s], $lead) . "\ny = " . self::poly([$m, $c]),
                $disc > 0 ? 2 : ($disc === 0 ? 1 : 0), ['system' => [$parabola, [$m, $c]]]);
        }
        if ($kind === 9) {
            // g(x) = (x − h)², and g(a) = a².
            $h = self::nz(-9, 9);
            return self::typed('a function equal to a square', 'The function g is defined by g(x) = ' . self::factored([$h, $h]) . '. If g(a) = a², what is a? (A whole number or a fraction.)', $h / 2, self::frac($h, 2), ['square' => $h], ['/'], 'like 3/2');
        }
        // x³(x² − s) = −tx: x = 0, and x² is either of two numbers.
        [$u1, $u2] = [self::pick([1, 4, 9, 16, -1, -4, 2, 3]), self::pick([1, 4, 9, -1, -2, -9, 25])];
        if ($u1 === $u2) {
            return null;
        }
        [$s, $t] = [$u1 + $u2, $u1 * $u2];
        $left = 'x³(' . ($s === 0 ? 'x²' : 'x² ' . ($s < 0 ? '+ ' : '− ') . abs($s)) . ')';
        $right = ($t > 0 ? '−' : '') . (abs($t) === 1 ? '' : abs($t)) . 'x';
        $roots = 1 + 2 * (int)($u1 > 0) + 2 * (int)($u2 > 0);
        if ($kind === 10) {
            return self::whole("a fifth-degree equation, $roots real roots", "How many real solutions does this equation have?\n$left = $right", $roots, ['fifth' => [$left, $right], 'ask' => 'count']);
        }
        $best = max($u1, $u2);
        if ((int)round(sqrt(max($best, 0))) ** 2 !== $best) {
            return null;
        }
        return self::whole('a fifth-degree equation, its largest root', "What is the largest real solution of this equation?\n$left = $right", (int)round(sqrt($best)), ['fifth' => [$left, $right], 'ask' => 'largest']);
    }
}
