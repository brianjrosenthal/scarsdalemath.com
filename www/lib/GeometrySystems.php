<?php
declare(strict_types=1);

/**
 * Unit 2 of "Honors Geometry: Hardest Parts" (GeometryPuzzles): mathematical
 * systems. Clock (modular) arithmetic, an operation given by its table, the
 * properties by name, what makes a group and what makes a field, and solving
 * equations in them. The questions about what a group or a field IS are in
 * GeometryBanks; what can be computed is computed here, and carries 'given'
 * so that the tests can work it out again by trying every element.
 */
trait GeometrySystems {

    private static function mod(int $a, int $n): int {
        return (($a % $n) + $n) % $n;
    }

    /** The number that times $a is 1 mod $n; null when there is none. */
    private static function inverseMod(int $a, int $n): ?int {
        for ($x = 1; $x < $n; $x++) {
            if (self::mod($a * $x, $n) === 1) {
                return $x;
            }
        }
        return null;
    }

    private static function gen_sys_clock(): ?array {
        $prime = self::pick([5, 7, 11, 13]);
        $any = self::pick([5, 6, 7, 8, 9, 10, 12]);
        $in = static fn(int $n): string => "In arithmetic mod $n (clock arithmetic on the numbers 0 to " . ($n - 1) . ')';
        switch (self::r(1, 9)) {
            case 1:
                $n = $any;
                [$a, $b] = [self::r(1, $n - 1), self::r(1, $n - 1)];
                return self::typed('add', $in($n) . ", what is $a + $b?", self::mod($a + $b, $n), null, ['op' => 'add', 'n' => $n, 'a' => $a, 'b' => $b]);
            case 2:
                $n = $any;
                [$a, $b] = [self::r(0, $n - 2), self::r(1, $n - 1)];
                if ($a >= $b) {
                    return null;        // only the ones that go below zero
                }
                return self::typed('subtract', $in($n) . ", what is $a − $b?", self::mod($a - $b, $n), null, ['op' => 'subtract', 'n' => $n, 'a' => $a, 'b' => $b]);
            case 3:
                $n = $any;
                [$a, $b] = [self::r(2, $n - 1), self::r(2, $n - 1)];
                return self::typed('multiply', $in($n) . ", what is $a × $b?", self::mod($a * $b, $n), null, ['op' => 'multiply', 'n' => $n, 'a' => $a, 'b' => $b]);
            case 4:
                $n = $any;
                $a = self::r(1, $n - 1);
                return self::typed('additive inverse', $in($n) . ", what is the additive inverse of $a (the number that added to $a gives 0)?", self::mod(-$a, $n), null, ['op' => 'additive inverse', 'n' => $n, 'a' => $a]);
            case 5:
                $n = $prime;
                $a = self::r(2, $n - 1);
                return self::typed('multiplicative inverse', $in($n) . ", what is the multiplicative inverse of $a (the number that multiplied by $a gives 1)?", (int)self::inverseMod($a, $n), null,
                    ['op' => 'multiplicative inverse', 'n' => $n, 'a' => $a]);
            case 6:
                $n = $prime;
                [$a, $b] = [self::r(1, $n - 1), self::r(2, $n - 1)];
                if ($a % $b === 0) {
                    return null;        // only the ones that ordinary division does not settle
                }
                return self::typed('divide', $in($n) . ", what is $a ÷ $b? (Dividing by $b means multiplying by the multiplicative inverse of $b.)", self::mod($a * (int)self::inverseMod($b, $n), $n), null,
                    ['op' => 'divide', 'n' => $n, 'a' => $a, 'b' => $b]);
            case 7:
                $n = self::pick([6, 8, 9, 10, 12, 14, 15]);
                $count = count(array_filter(range(1, $n - 1), static fn(int $a): bool => self::inverseMod($a, $n) !== null));
                return self::typed('how many inverses', $in($n) . ', how many of the numbers 1 to ' . ($n - 1) . ' have a multiplicative inverse?', $count, null, ['op' => 'how many inverses', 'n' => $n]);
            case 8:
                $n = self::pick([6, 8, 9, 10, 12]);
                $without = array_values(array_filter(range(2, $n - 1), static fn(int $a): bool => self::inverseMod($a, $n) === null));
                $with = array_values(array_filter(range(2, $n - 1), static fn(int $a): bool => self::inverseMod($a, $n) !== null));
                if (count($without) < 4 || $with === []) {
                    return null;
                }
                $right = self::pick($with);
                return self::mc('which has an inverse', $in($n) . ', which of these numbers has a multiplicative inverse?', (string)$right, array_map('strval', $without), null, ['op' => 'which has an inverse', 'n' => $n]);
            default:
                $n = $any;
                [$a, $k] = [self::r(2, $n - 1), self::r(2, 6)];
                $value = 1;
                for ($i = 0; $i < $k; $i++) {
                    $value = self::mod($value * $a, $n);
                }
                $power = ['', '', '²', '³', '⁴', '⁵', '⁶'][$k];
                return self::typed('power', $in($n) . ", what is $a$power?", $value, null, ['op' => 'power', 'n' => $n, 'a' => $a, 'b' => $k]);
        }
    }

    /**
     * An operation on a few elements, by its table: [the elements, the table (as indices), what it is]. The cyclic
     * groups of 4 and 5, the Klein four-group, and two tables that are not groups; the elements are named at random.
     */
    private static function someTable(): array {
        $kind = self::pick(['z4', 'z4', 'klein', 'klein', 'z5', 'no identity', 'not associative']);
        switch ($kind) {
            case 'z4':
                $t = [[0, 1, 2, 3], [1, 2, 3, 0], [2, 3, 0, 1], [3, 0, 1, 2]];
                break;
            case 'klein':
                $t = [[0, 1, 2, 3], [1, 0, 3, 2], [2, 3, 0, 1], [3, 2, 1, 0]];
                break;
            case 'z5':
                $t = [[0, 1, 2, 3, 4], [1, 2, 3, 4, 0], [2, 3, 4, 0, 1], [3, 4, 0, 1, 2], [4, 0, 1, 2, 3]];
                break;
            case 'no identity':
                // x ∗ y = x + y + 1 mod 4 has an identity; this one (x ∗ y = 2x + y mod 4) has none on the right.
                $t = [[0, 1, 2, 3], [2, 3, 0, 1], [0, 1, 2, 3], [2, 3, 0, 1]];
                break;
            default:
                // Has an identity (the first) and is commutative, but is not a group: the third has no inverse.
                $t = [[0, 1, 2, 3], [1, 0, 3, 2], [2, 3, 2, 3], [3, 2, 3, 2]];
        }
        $n = count($t);
        $names = self::pick([['a', 'b', 'c', 'd', 'e'], ['w', 'x', 'y', 'z', 'v'], ['p', 'q', 'r', 's', 't'], ['e', 'f', 'g', 'h', 'k']]);
        $names = array_slice($names, 0, $n);
        // Rename: element i of the table above becomes element $order[i] of the names.
        $order = self::shuffled(range(0, $n - 1));
        $table = array_fill(0, $n, array_fill(0, $n, 0));
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $table[$order[$i]][$order[$j]] = $order[$t[$i][$j]];
            }
        }
        return [$names, $table, $kind];
    }

    /** The element that leaves every element alone on both sides; null when there is none. */
    public static function identityOf(array $table): ?int {
        $n = count($table);
        for ($e = 0; $e < $n; $e++) {
            $ok = true;
            for ($x = 0; $x < $n; $x++) {
                $ok = $ok && $table[$e][$x] === $x && $table[$x][$e] === $x;
            }
            if ($ok) {
                return $e;
            }
        }
        return null;
    }

    private static function gen_sys_tables(): ?array {
        [$names, $table, $what] = self::someTable();
        $n = count($names);
        $op = self::pick(['∗', '⊕', '#', '◦']);
        $figure = GeometryFigures::table($op, $names, array_map(static fn(array $row): array => array_map(static fn(int $i): string => $names[$i], $row), $table));
        $given = ['names' => $names, 'table' => $table];
        $none = 'There is none';
        $how = "The table defines the operation $op on the set {" . implode(', ', $names) . "}. (Read x $op y in the row of x and the column of y.)\n";
        $e = self::identityOf($table);
        $ask = static function (string $kind, string $question, ?int $answer, array $more = []) use ($names, $none, $how, $figure, $given, $n): ?array {
            $options = $n === 4 ? [...$names, $none] : $names;
            $right = $answer === null ? $none : $names[$answer];
            if (!in_array($right, $options, true)) {
                return null;
            }
            return ['kind' => $kind, 'figure' => $figure, 'exact' => true, 'given' => $given + $more] + self::fixed($kind, $how . $question, $options, (int)array_search($right, $options, true), false);
        };
        [$x, $y, $z] = [self::r(0, $n - 1), self::r(0, $n - 1), self::r(0, $n - 1)];
        switch (self::r(1, 6)) {
            case 1:
                return $ask('identity', 'What is the identity element?', $e, ['ask' => 'identity']);
            case 2:
                if ($e === null) {
                    return $ask('identity', 'What is the identity element?', $e, ['ask' => 'identity']);
                }
                $inverse = null;
                for ($i = 0; $i < $n; $i++) {
                    if ($table[$x][$i] === $e && $table[$i][$x] === $e) {
                        $inverse = $i;
                    }
                }
                return $ask('inverse', "What is the inverse of {$names[$x]}?", $inverse, ['ask' => 'inverse', 'x' => $x]);
            case 3:
                if ($x === $y) {
                    return null;
                }
                return $ask('product', "What is ({$names[$x]} $op {$names[$y]}) $op {$names[$z]}?", $table[$table[$x][$y]][$z], ['ask' => 'product', 'x' => $x, 'y' => $y, 'z' => $z]);
            case 4:
                // x ∗ ? = y, where exactly one element works (in a group, always).
                $solutions = array_values(array_filter(range(0, $n - 1), static fn(int $i): bool => $table[$x][$i] === $y));
                if (count($solutions) !== 1) {
                    return null;
                }
                return $ask('solve', "Solve for t:   {$names[$x]} $op t = {$names[$y]}", $solutions[0], ['ask' => 'solve', 'x' => $x, 'y' => $y]);
            case 5:
                $commutative = true;
                $associative = true;
                for ($i = 0; $i < $n; $i++) {
                    for ($j = 0; $j < $n; $j++) {
                        $commutative = $commutative && $table[$i][$j] === $table[$j][$i];
                        for ($k = 0; $k < $n; $k++) {
                            $associative = $associative && $table[$table[$i][$j]][$k] === $table[$i][$table[$j][$k]];
                        }
                    }
                }
                $inverses = $e !== null;
                for ($i = 0; $e !== null && $i < $n; $i++) {
                    $inverses = $inverses && in_array($e, $table[$i], true) && in_array($e, array_column($table, $i), true);
                }
                $options = ['It is a group, and it is commutative', 'It is a group, but it is not commutative', 'It is not a group: there is no identity element',
                            'It is not a group: there is an identity, but some element has no inverse', 'It is not a group: the set is not closed'];
                $right = $e === null ? 2 : (!$inverses || !$associative ? 3 : ($commutative ? 0 : 1));
                return ['kind' => 'is it a group ' . $right, 'figure' => $figure, 'exact' => true, 'given' => $given + ['ask' => 'group']]
                     + self::fixed('is it a group ' . $right, $how . 'Which is true of this system?', $options, $right, false);
            default:
                // Commutativity shows as symmetry about the main diagonal.
                if ($x === $y) {
                    return null;
                }
                return $ask('order', "What is {$names[$y]} $op {$names[$x]}?", $table[$y][$x], ['ask' => 'order', 'x' => $x, 'y' => $y]);
        }
    }

    private static function gen_sys_properties(): ?array {
        if (self::r(1, 2) === 1) {
            return self::bank('geo_sys_properties');
        }
        [$a, $b, $c] = [self::r(2, 9), self::r(2, 9), self::r(2, 9)];
        if ($a === $b || $b === $c) {
            return null;
        }
        $names = ['Closure', 'Commutative property', 'Associative property', 'Identity', 'Inverse', 'Distributive property'];
        // [what is written, which property it shows]
        [$text, $right] = self::pick([
            ["$a + $b = $b + $a", 1], ["$a · $b = $b · $a", 1], ["x ∗ y = y ∗ x for all x and y in S", 1],
            ["($a + $b) + $c = $a + ($b + $c)", 2], ["($a · $b) · $c = $a · ($b · $c)", 2], ["(x ∗ y) ∗ z = x ∗ (y ∗ z) for all x, y and z in S", 2],
            ["$a + 0 = $a", 3], ["$a · 1 = $a", 3], ["There is an e in S with x ∗ e = e ∗ x = x for every x in S", 3],
            ["$a + (−$a) = 0", 4], ["$a · (1/$a) = 1", 4], ["For every x in S there is a y in S with x ∗ y = y ∗ x = e", 4],
            ["$a · ($b + $c) = $a · $b + $a · $c", 5], ["($b + $c) · $a = $b · $a + $c · $a", 5], ['x ∗ (y ⊕ z) = (x ∗ y) ⊕ (x ∗ z) for all x, y and z in S', 5],
            ['If x and y are in S, then x ∗ y is in S', 0], ['The sum of two even integers is an even integer', 0], ['The product of two odd integers is an odd integer', 0],
        ]);
        $options = array_values(array_filter($names, static fn(string $n, int $i): bool => $i === $right || $i !== ($right === 0 ? 5 : 0), ARRAY_FILTER_USE_BOTH));
        return self::fixed('name ' . $right, "Which property does this show?\n$text", $options, (int)array_search($names[$right], $options, true), false);
    }

    private static function gen_sys_solve(): ?array {
        $kind = self::r(1, 8);
        if ($kind <= 2) {
            return self::bank('geo_sys_solve');
        }
        if ($kind <= 5) {
            $n = self::pick([5, 7, 11, 13]);
            [$a, $b, $x] = [self::r(2, $n - 1), self::r(1, $n - 1), self::r(0, $n - 1)];
            $c = self::mod($a * $x + $b, $n);
            return self::typed('linear', "Solve for x in arithmetic mod $n (the answer is one of 0 to " . ($n - 1) . "):\n{$a}x + $b = $c", $x, null, ['op' => 'linear', 'n' => $n, 'a' => $a, 'b' => $b, 'c' => $c]);
        }
        if ($kind === 6) {
            // Mod a number that is not prime, a product can be 0 with neither factor 0: more solutions than the degree.
            $n = self::pick([6, 8, 10, 12, 5, 7]);
            $b = self::r(1, $n - 1);
            $count = count(array_filter(range(0, $n - 1), static fn(int $x): bool => self::mod($x * $x + $b * $x, $n) === 0));
            return self::typed('zero product', "In arithmetic mod $n, how many of the numbers 0 to " . ($n - 1) . ' are solutions of x² + ' . ($b === 1 ? '' : $b) . 'x = 0?', $count, null, ['op' => 'zero product', 'n' => $n, 'b' => $b]);
        }
        if ($kind === 7) {
            $n = self::pick([5, 7, 11]);
            $a = self::r(1, $n - 1);
            $count = count(array_filter(range(0, $n - 1), static fn(int $x): bool => self::mod($x * $x, $n) === $a));
            return self::typed('squares', "In arithmetic mod $n, how many of the numbers 0 to " . ($n - 1) . " are solutions of x² = $a?", $count, null, ['op' => 'squares', 'n' => $n, 'a' => $a]);
        }
        $n = self::pick([6, 8, 9, 10, 12]);
        [$a, $c] = [self::r(2, $n - 1), self::r(0, $n - 1)];
        $count = count(array_filter(range(0, $n - 1), static fn(int $x): bool => self::mod($a * $x, $n) === $c));
        return self::typed('how many', "In arithmetic mod $n, how many of the numbers 0 to " . ($n - 1) . " are solutions of {$a}x = $c?", $count, null, ['op' => 'how many', 'n' => $n, 'a' => $a, 'c' => $c]);
    }
}
