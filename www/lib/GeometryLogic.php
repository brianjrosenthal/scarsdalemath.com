<?php
declare(strict_types=1);

/**
 * Unit 1 of "Honors Geometry: Hardest Parts" (GeometryPuzzles): logic.
 *
 * A statement is a small tree: ['v', 'p'], ['n', X] (not), ['and', X, Y],
 * ['or', X, Y], ['imp', X, Y] (if X then Y), ['iff', X, Y]. It is written
 * with ~ ∧ ∨ → ↔ (show()), put into words where its parts have words
 * (words()), and worked out for given truth values (val()). An answer and
 * every wrong answer are told apart by their truth tables (table()), so no
 * wrong answer offered is in fact equivalent to the right one.
 */
trait GeometryLogic {

    private static function lv(string $name): array {
        return ['v', $name];
    }

    /** Not X; not (not X) is X. */
    private static function ln(array $e): array {
        return $e[0] === 'n' ? $e[1] : ['n', $e];
    }

    private static function lAtomic(array $e): bool {
        return $e[0] === 'v' || $e[0] === 'n';        // a negation needs no brackets around it: ~(p ∨ q) ∧ r
    }

    private static function show(array $e): string {
        $inner = static fn(array $x): string => self::lAtomic($x) ? self::show($x) : '(' . self::show($x) . ')';
        switch ($e[0]) {
            case 'v':
                return $e[1];
            case 'n':
                return '~' . $inner($e[1]);
            default:
                return $inner($e[1]) . ' ' . ['and' => '∧', 'or' => '∨', 'imp' => '→', 'iff' => '↔'][$e[0]] . ' ' . $inner($e[2]);
        }
    }

    /** @param array<string,bool> $env */
    public static function val(array $e, array $env): bool {
        switch ($e[0]) {
            case 'v':
                return $env[$e[1]];
            case 'n':
                return !self::val($e[1], $env);
            case 'and':
                return self::val($e[1], $env) && self::val($e[2], $env);
            case 'or':
                return self::val($e[1], $env) || self::val($e[2], $env);
            case 'imp':
                return !self::val($e[1], $env) || self::val($e[2], $env);
            default:
                return self::val($e[1], $env) === self::val($e[2], $env);
        }
    }

    /** The truth table of a statement over p, q, r, s, t as a string of T and F: what tells two statements apart. */
    private static function table(array $e): string {
        $out = '';
        for ($i = 0; $i < 32; $i++) {
            $out .= self::val($e, ['p' => (bool)($i & 1), 'q' => (bool)($i & 2), 'r' => (bool)($i & 4), 's' => (bool)($i & 8), 't' => (bool)($i & 16)]) ? 'T' : 'F';
        }
        return $out;
    }

    /** Pairs of things to say, each [it is so, it is not so], that make a sensible "if ..., then ...". */
    private static function sayings(): array {
        return [
            [['it is raining', 'it is not raining'], ['the ground is wet', 'the ground is not wet']],
            [['the figure is a square', 'the figure is not a square'], ['the figure is a rectangle', 'the figure is not a rectangle']],
            [['the number is divisible by 6', 'the number is not divisible by 6'], ['the number is even', 'the number is odd']],
            [['I study', 'I do not study'], ['I pass the test', 'I do not pass the test']],
            [['the triangle is equilateral', 'the triangle is not equilateral'], ['the triangle is isosceles', 'the triangle is not isosceles']],
            [['Sam is on the team', 'Sam is not on the team'], ['Sam goes to practice', 'Sam does not go to practice']],
            [['the alarm rings', 'the alarm does not ring'], ['the dog barks', 'the dog does not bark']],
            [['the two angles are vertical angles', 'the two angles are not vertical angles'], ['the two angles are congruent', 'the two angles are not congruent']],
            [['the store is open', 'the store is not open'], ['the lights are on', 'the lights are not on']],
            [['the number is a multiple of 10', 'the number is not a multiple of 10'], ['its last digit is 0', 'its last digit is not 0']],
        ];
    }

    /** A statement in words, without its capital letter and full stop; $say gives each letter's two forms. */
    private static function phrase(array $e, array $say): string {
        $part = static fn(array $x): string => self::phrase($x, $say);
        switch ($e[0]) {
            case 'v':
                return $say[$e[1]][0];
            case 'n':
                return $e[1][0] === 'v' ? $say[$e[1][1]][1] : 'it is not true that ' . $part($e[1]);
            case 'and':
                return $part($e[1]) . ' and ' . $part($e[2]);
            case 'or':
                return $part($e[1]) . ' or ' . $part($e[2]);
            case 'imp':
                return 'if ' . $part($e[1]) . ', then ' . $part($e[2]);
            default:
                return $part($e[1]) . ' if and only if ' . $part($e[2]);
        }
    }

    private static function words(array $e, array $say): string {
        return ucfirst(self::phrase($e, $say)) . '.';
    }

    /** A letter, or its negation, at random. */
    private static function lit(string $name): array {
        return self::r(1, 3) === 1 ? self::ln(self::lv($name)) : self::lv($name);
    }

    /** [text, key] for each statement, written in symbols or (with $say) in words. */
    private static function statements(array $list, ?array $say = null): array {
        return array_map(static fn(array $e): array => [$say === null ? self::show($e) : self::words($e, $say), self::table($e)], $list);
    }

    private static function gen_logic_forms(): ?array {
        if (self::r(1, 6) === 1) {
            return self::bank('geo_logic_forms');
        }
        [$a, $b] = [self::lit('p'), self::lit('q')];
        $say = null;
        if (self::r(1, 2) === 1) {
            [$sp, $sq] = self::pick(self::sayings());
            $say = ['p' => $sp, 'q' => $sq];
            [$a, $b] = [self::lv('p'), self::lv('q')];
            if (self::r(1, 4) === 1) {
                $a = self::ln($a);
            }
        }
        $original = ['imp', $a, $b];
        $forms = ['converse' => ['imp', $b, $a], 'inverse' => ['imp', self::ln($a), self::ln($b)], 'contrapositive' => ['imp', self::ln($b), self::ln($a)]];
        $text = $say === null ? self::show($original) : '"' . self::words($original, $say) . '"';
        $write = static fn(array $e): string => $say === null ? self::show($e) : self::words($e, $say);
        $others = [$original, ['and', $a, self::ln($b)], ['imp', $a, self::ln($b)], ['imp', self::ln($a), $b], ['and', $a, $b], ['or', $a, $b]];
        if (self::r(1, 4) === 1) {
            // Which one always has the same truth value as the statement? Told apart here as written, not by truth table:
            // the statement itself is not offered, and the converse and inverse (equivalent to each other) both are.
            $wrong = array_map($write, [$forms['converse'], $forms['inverse'], ['and', $a, self::ln($b)], ['imp', $a, self::ln($b)], ['imp', self::ln($a), $b]]);
            return self::mc('equivalent', "Which statement is logically equivalent to $text (always true or false together with it)?", $write($forms['contrapositive']), $wrong);
        }
        $which = self::pick(array_keys($forms));
        return self::mcFirst($which . ($say === null ? '' : ' words'), "What is the $which of $text?", $write($forms[$which]),
            array_map($write, array_values(array_diff_key($forms, [$which => 1]))), array_map($write, $others));
    }

    /**
     * The named laws of inference, as the course's book (Bumby and Klutch) calls them: name => [premises, conclusion]
     * over a, b, c. The last two are not laws at all: the two classic mistakes.
     */
    private static function laws(array $a, array $b, array $c): array {
        return [
            'Law of Detachment' => [[['imp', $a, $b], $a], $b],
            'Law of Modus Tollens' => [[['imp', $a, $b], self::ln($b)], self::ln($a)],
            'Law of Disjunctive Inference' => [[['or', $a, $b], self::ln($a)], $b],
            'Law of Syllogism' => [[['imp', $a, $b], ['imp', $b, $c]], ['imp', $a, $c]],
            'Law of the Contrapositive' => [[['imp', $a, $b]], ['imp', self::ln($b), self::ln($a)]],
            "De Morgan's Laws" => self::r(1, 2) === 1 ? [[self::ln(['and', $a, $b])], ['or', self::ln($a), self::ln($b)]] : [[self::ln(['or', $a, $b])], ['and', self::ln($a), self::ln($b)]],
            'Law of Double Negation' => [[['n', ['n', $a[0] === 'n' ? $a[1] : $a]]], $a[0] === 'n' ? $a[1] : $a],
            'Law of Simplification' => [[['and', $a, $b]], $a],
            'Law of Conjunction' => [[$a, $b], ['and', $a, $b]],
            'converse error' => [[['imp', $a, $b], $b], $a],
            'inverse error' => [[['imp', $a, $b], self::ln($a)], self::ln($b)],
        ];
    }

    /** The six laws the course names, which are always among the answers offered. */
    private static function mainLaws(): array {
        return ['Law of Detachment', 'Law of Modus Tollens', 'Law of Disjunctive Inference', 'Law of Syllogism', 'Law of the Contrapositive', "De Morgan's Laws"];
    }

    /** "p → q;  ~q   ∴ ~p", in symbols; in words, one sentence a line. */
    private static function argument(array $premises, array $conclusion, ?array $say = null): string {
        if ($say === null) {
            // (the doubled ~ of the Law of Double Negation is written out, not simplified away)
            $write = static fn(array $e): string => $e[0] === 'n' && $e[1][0] === 'n' ? '~(~' . self::show($e[1][1]) . ')' : self::show($e);
            return implode(';  ', array_map($write, $premises)) . '   ∴ ' . $write($conclusion);
        }
        return implode("\n", array_map(static fn(array $e): string => self::words($e, $say), $premises)) . "\nTherefore: " . self::words($conclusion, $say);
    }

    /** Three letters, some negated, to put into a law. */
    private static function threeLetters(): array {
        $names = self::shuffled(['p', 'q', 'r']);
        if (self::r(1, 2) === 1) {
            $names = self::shuffled(self::pick([['p', 'q', 'r'], ['r', 's', 't'], ['p', 'q', 's']]));
        }
        return [self::lit($names[0]), self::lit($names[1]), self::lit($names[2])];
    }

    private static function gen_logic_laws(): ?array {
        $kind = self::r(1, 10);
        if ($kind === 1) {
            return self::bank('geo_logic_laws');
        }
        [$a, $b, $c] = self::threeLetters();
        $laws = self::laws($a, $b, $c);
        if ($kind <= 3) {
            // Which argument is an example of the law named: the others are other laws, and the two mistakes.
            $name = self::pick(self::mainLaws());
            $wrong = [];
            foreach ($laws as $other => [$premises, $conclusion]) {
                if ($other !== $name) {
                    $wrong[] = self::argument($premises, $conclusion);
                }
            }
            return self::mc('example of ' . $name, "Which argument is an example of the $name?", self::argument(...$laws[$name]), $wrong);
        }
        $name = self::pick([...self::mainLaws(), ...self::mainLaws(), 'Law of Double Negation', 'Law of Simplification', 'Law of Conjunction']);
        $say = null;
        if ($kind >= 8 && $name !== 'Law of Double Negation') {
            $pairs = self::shuffled(self::sayings());
            // Three things that go together well enough: the two of one pair, and the second of another.
            $say = ['p' => $pairs[0][0], 'q' => $pairs[0][1], 'r' => $pairs[1][1]];
            [$a, $b, $c] = [self::lv('p'), self::lv('q'), self::lv('r')];
            $laws = self::laws($a, $b, $c);
        }
        $options = array_values(array_unique([$name, ...self::shuffled(array_values(array_diff(self::mainLaws(), [$name])))]));
        $options = array_slice($options, 0, 5);
        return self::fixed('name ' . $name . ($say === null ? '' : ' words'), "Which law of logic makes this argument valid?\n" . self::argument($laws[$name][0], $laws[$name][1], $say), $options, 0);
    }

    private static function gen_logic_conclude(): ?array {
        [$a, $b, $c] = self::threeLetters();
        $say = null;
        if (self::r(1, 2) === 1) {
            $pairs = self::shuffled(self::sayings());
            $say = ['p' => $pairs[0][0], 'q' => $pairs[0][1], 'r' => $pairs[1][1]];
            [$a, $b, $c] = [self::lv('p'), self::lv('q'), self::lv('r')];
        }
        $none = 'No valid conclusion can be drawn';
        // [what kind, the premises, the conclusion (null: none follows), other things someone might conclude]
        $cases = [
            ['detachment', [['imp', $a, $b], $a], $b, [self::ln($b), self::ln($a), ['imp', $b, $a]]],
            ['modus tollens', [['imp', $a, $b], self::ln($b)], self::ln($a), [$a, $b, ['imp', $b, $a]]],
            ['disjunctive', [['or', $a, $b], self::ln($a)], $b, [self::ln($b), $a, ['and', $a, $b]]],
            ['disjunctive', [['or', $a, $b], self::ln($b)], $a, [self::ln($a), $b, ['and', $a, $b]]],
            ['syllogism', [['imp', $a, $b], ['imp', $b, $c]], ['imp', $a, $c], [['imp', $c, $a], ['imp', self::ln($a), self::ln($c)], $c, ['and', $a, $c]]],
            ['converse error', [['imp', $a, $b], $b], null, [$a, self::ln($a), self::ln($b), ['imp', $b, $a]]],
            ['inverse error', [['imp', $a, $b], self::ln($a)], null, [self::ln($b), $b, $a, ['imp', self::ln($a), self::ln($b)]]],
            ['two steps', [['imp', $a, $b], ['imp', $b, $c], self::ln($c)], self::ln($a), [$a, $b, $c, ['imp', $c, $a]]],
            ['two steps', [['imp', $a, $b], ['imp', $b, $c], $a], $c, [self::ln($c), self::ln($b), self::ln($a), ['imp', $c, $a]]],
            ['two steps', [['or', $a, $b], ['imp', $a, $c], self::ln($b)], $c, [self::ln($c), self::ln($a), $b, ['imp', $c, $a]]],
            ['no chain', [['imp', $a, $b], ['imp', $c, $b]], null, [['imp', $a, $c], ['imp', $c, $a], $b, ['and', $a, $c]]],
            ['or and yes', [['or', $a, $b], $a], null, [self::ln($b), $b, ['and', $a, $b], self::ln($a)]],
        ];
        [$kind, $premises, $conclusion, $others] = self::pick($cases);
        $write = static fn(array $e): string => $say === null ? self::show($e) : self::words($e, $say);
        // What does follow from the premises is worked out, so that nothing offered as wrong is in fact a valid conclusion.
        $follows = static function (array $e) use ($premises): bool {
            for ($i = 0; $i < 32; $i++) {
                $env = ['p' => (bool)($i & 1), 'q' => (bool)($i & 2), 'r' => (bool)($i & 4), 's' => (bool)($i & 8), 't' => (bool)($i & 16)];
                $all = true;
                foreach ($premises as $premise) {
                    $all = $all && self::val($premise, $env);
                }
                if ($all && !self::val($e, $env)) {
                    return false;
                }
            }
            return true;
        };
        if ($conclusion !== null && !$follows($conclusion)) {
            throw new LogicException('a conclusion that does not follow: ' . self::show($conclusion));
        }
        $wrong = [];
        foreach ($others as $e) {
            if (!$follows($e)) {
                $wrong[] = $write($e);
            }
        }
        if ($conclusion !== null) {
            $wrong[] = $none;
        }
        $given = $say === null ? implode(';  ', array_map([self::class, 'show'], $premises)) : implode("\n", array_map($write, $premises));
        return self::mc($kind . ($say === null ? '' : ' words'), "What follows from these premises?\n$given", $conclusion === null ? $none : $write($conclusion), $wrong);
    }

    private static function gen_logic_negate(): ?array {
        if (self::r(1, 7) === 1) {
            return self::bank('geo_logic_negate');
        }
        [$a, $b] = [self::lit('p'), self::lit('q')];
        $say = null;
        if (self::r(1, 2) === 1) {
            [$sp, $sq] = self::pick(self::sayings());
            $say = ['p' => $sp, 'q' => $sq];
            [$a, $b] = [self::lv('p'), self::lv('q')];
        }
        [$na, $nb] = [self::ln($a), self::ln($b)];
        // [what is negated, its negation, tempting wrong ones]
        [$kind, $statement, $negation, $others] = self::pick([
            ['conditional', ['imp', $a, $b], ['and', $a, $nb], [['imp', $na, $nb], ['imp', $a, $nb], ['and', $na, $nb], ['imp', $nb, $na], ['or', $na, $b], ['and', $na, $b]]],
            ['conditional', ['imp', $a, $b], ['and', $a, $nb], [['imp', $na, $nb], ['imp', $a, $nb], ['and', $na, $nb], ['imp', $nb, $na], ['or', $na, $b], ['and', $na, $b]]],
            ['and', ['and', $a, $b], ['or', $na, $nb], [['and', $na, $nb], ['or', $a, $b], ['and', $a, $nb], ['imp', $a, $b], ['or', $na, $b]]],
            ['or', ['or', $a, $b], ['and', $na, $nb], [['or', $na, $nb], ['and', $a, $b], ['or', $a, $nb], ['imp', $na, $nb], ['and', $na, $b]]],
            ['biconditional', ['iff', $a, $b], ['iff', $a, $nb], [['iff', $na, $nb], ['imp', $a, $nb], ['and', $a, $nb], ['and', $na, $nb], ['or', $na, $nb]]],
        ]);
        if (self::table($negation) !== self::table(self::ln($statement))) {
            throw new LogicException('not the negation of ' . self::show($statement));
        }
        $text = $say === null ? self::show($statement) : '"' . self::words($statement, $say) . '"';
        return self::choices($kind . ($say === null ? '' : ' words'), "Which is the negation of $text?", self::statements([$negation], $say)[0][0], self::table($negation), self::statements($others, $say));
    }

    /** Statements that are true whatever their letters are, and statements that only look as if they were. */
    private static function tautologies(): array {
        [$p, $q, $r] = [self::lv('p'), self::lv('q'), self::lv('r')];
        [$np, $nq] = [self::ln($p), self::ln($q)];
        $imp = static fn(array $x, array $y): array => ['imp', $x, $y];
        return [
            [
                ['iff', $imp($p, $q), $imp($nq, $np)], $imp(['and', $imp($p, $q), $p], $q), $imp(['and', $imp($p, $q), $nq], $np), $imp(['and', ['or', $p, $q], $np], $q),
                ['iff', self::ln(['and', $p, $q]), ['or', $np, $nq]], ['iff', self::ln(['or', $p, $q]), ['and', $np, $nq]], $imp(['and', $imp($p, $q), $imp($q, $r)], $imp($p, $r)),
                ['or', $p, $np], $imp(['and', $p, $q], $p), $imp($p, ['or', $p, $q]), ['iff', self::ln($imp($p, $q)), ['and', $p, $nq]],
            ],
            [
                $imp(['and', $imp($p, $q), $q], $p), $imp(['and', $imp($p, $q), $np], $nq), ['iff', $imp($p, $q), $imp($q, $p)], $imp(['or', $p, $q], $p), $imp($p, ['and', $p, $q]),
                ['iff', self::ln(['and', $p, $q]), ['and', $np, $nq]], $imp($imp($p, $q), $imp($np, $nq)), ['iff', self::ln($imp($p, $q)), $imp($np, $nq)], ['and', $p, $np],
                $imp(['and', ['or', $p, $q], $p], $nq), ['iff', $imp($p, $q), ['and', $p, $nq]],
            ],
        ];
    }

    private static function gen_logic_truth(): ?array {
        $kind = self::r(1, 8);
        if ($kind === 1) {
            return self::bank('geo_logic_truth');
        }
        [$always, $notAlways] = self::tautologies();
        $all = str_repeat('T', 32);
        foreach ($always as $e) {
            if (self::table($e) !== $all) {
                throw new LogicException(self::show($e) . ' is not a tautology');
            }
        }
        if ($kind <= 3) {
            $wrong = [];
            foreach ($notAlways as $e) {
                if (self::table($e) === $all) {
                    throw new LogicException(self::show($e) . ' is a tautology');
                }
                $wrong[] = self::show($e);
            }
            return self::mc('tautology', 'Which of these is a tautology (true for every combination of truth values)?', self::show(self::pick($always)), $wrong);
        }
        [$p, $q, $r] = [self::lv('p'), self::lv('q'), self::lv('r')];
        if ($kind <= 5) {
            // How many rows of its truth table make it true.
            $x = self::pick([['imp', $p, $q], ['or', $p, $q], ['and', $p, $q], ['iff', $p, $q]]);
            $y = self::pick([self::lit('p'), self::lit('q'), ['imp', $q, $p], ['or', self::ln($p), $q], ['and', $p, self::ln($q)]]);
            $e = [self::pick(['imp', 'and', 'or', 'iff']), self::r(1, 2) === 1 ? self::ln($x) : $x, $y];
            $rows = 0;
            foreach ([[true, true], [true, false], [false, true], [false, false]] as [$vp, $vq]) {
                $rows += (int)self::val($e, ['p' => $vp, 'q' => $vq]);
            }
            return self::typed('rows', 'A truth table for p and q has 4 rows. In how many of them is this statement true?' . "\n" . self::show($e), $rows);
        }
        // Its truth value for given truth values of its letters, among statements of which exactly one is true.
        $env = ['p' => self::r(0, 1) === 1, 'q' => self::r(0, 1) === 1, 'r' => self::r(0, 1) === 1];
        $pool = [];
        foreach ([$p, $q, $r] as $x) {
            foreach ([$p, $q, $r] as $y) {
                if ($x !== $y) {
                    foreach (['imp', 'and', 'or', 'iff'] as $op) {
                        $pool[] = [$op, self::r(1, 3) === 1 ? self::ln($x) : $x, self::r(1, 3) === 1 ? self::ln($y) : $y];
                    }
                    $pool[] = self::ln(['and', $x, $y]);
                    $pool[] = ['imp', ['or', $x, $y], self::ln($x)];
                }
            }
        }
        $pool = self::shuffled($pool);
        $true = array_values(array_filter($pool, static fn(array $e): bool => self::val($e, $env)));
        $false = array_values(array_filter($pool, static fn(array $e): bool => !self::val($e, $env)));
        if ($true === [] || count($false) < 4) {
            return null;
        }
        $given = implode(', ', array_map(static fn(string $n): string => $n . ' is ' . ($env[$n] ? 'true' : 'false'), ['p', 'q', 'r']));
        return self::mc('evaluate', "Suppose $given. Which of these statements is TRUE?", self::show($true[0]), array_map([self::class, 'show'], $false));
    }

    private static function gen_logic_quantifiers(): ?array {
        if (self::r(1, 2) === 1) {
            return self::bank('geo_logic_quantifiers');
        }
        // [the things, what they may be, and not be]
        [$things, $are, $areNot] = self::pick([
            ['squares', 'are rectangles', 'are not rectangles'], ['students in the class', 'passed the test', 'did not pass the test'], ['prime numbers', 'are odd', 'are not odd'],
            ['triangles', 'are isosceles', 'are not isosceles'], ['birds', 'can fly', 'cannot fly'], ['even numbers', 'are divisible by 4', 'are not divisible by 4'],
            ['rhombuses', 'have a right angle', 'do not have a right angle'], ['seniors', 'take calculus', 'do not take calculus'],
        ]);
        $forms = ['all' => "All $things $are.", 'some' => "Some $things $are.", 'none' => "No $things $are.", 'some not' => "Some $things $areNot.", 'all not' => "All $things $areNot."];
        $negationOf = ['all' => 'some not', 'some' => 'none', 'none' => 'some', 'some not' => 'all'];
        $which = self::pick(array_keys($negationOf));
        $right = $forms[$negationOf[$which]];
        $wrong = [];
        foreach ($forms as $key => $text) {
            // "No A are B" and "All A are not B" say the same thing: when one is the answer the other is not offered.
            if ($key !== $which && $key !== $negationOf[$which] && !($negationOf[$which] === 'none' && $key === 'all not')) {
                $wrong[] = $text;
            }
        }
        $wrong[] = 'Not all ' . $things . ' ' . ($which === 'all' ? $areNot : $are) . '.';
        $wrong[] = "Most $things $are.";
        return self::mc('negate ' . $which, 'Which is the negation of "' . $forms[$which] . '"?', $right, $wrong);
    }

    /** Whether $e is true in every case in which all of $premises are. */
    private static function entails(array $premises, array $e): bool {
        for ($i = 0; $i < 32; $i++) {
            $env = ['p' => (bool)($i & 1), 'q' => (bool)($i & 2), 'r' => (bool)($i & 4), 's' => (bool)($i & 8), 't' => (bool)($i & 16)];
            $all = true;
            foreach ($premises as $premise) {
                $all = $all && self::val($premise, $env);
            }
            if ($all && !self::val($e, $env)) {
                return false;
            }
        }
        return true;
    }

    private static function gen_logic_proofs(): ?array {
        if (self::r(1, 4) === 1) {
            return self::bank('geo_logic_proofs');
        }
        [$a, $b, $c] = self::threeLetters();
        [$na, $nb, $nc] = [self::ln($a), self::ln($b), self::ln($c)];
        // [the premises, what is to be proved, the steps: each [the statement, the law that gives it]]
        $proofs = [
            [[['imp', $a, $b], ['imp', $b, $c], $a], $c, [[['imp', $a, $c], 'Law of Syllogism'], [$c, 'Law of Detachment']]],
            [[['imp', $a, $b], ['imp', $b, $c], $nc], $na, [[['imp', $a, $c], 'Law of Syllogism'], [$na, 'Law of Modus Tollens']]],
            [[['or', $a, $b], $na, ['imp', $b, $c]], $c, [[$b, 'Law of Disjunctive Inference'], [$c, 'Law of Detachment']]],
            [[['imp', $a, $b], $nb, ['or', $a, $c]], $c, [[$na, 'Law of Modus Tollens'], [$c, 'Law of Disjunctive Inference']]],
            [[self::ln(['and', $a, $b]), $a], $nb, [[['or', $na, $nb], "De Morgan's Laws"], [$nb, 'Law of Disjunctive Inference']]],
            [[['imp', $a, $b], ['imp', $c, $nb], $c], $na, [[$nb, 'Law of Detachment'], [$na, 'Law of Modus Tollens']]],
            [[['imp', $nb, $na], $a], $b, [[['imp', $a, $b], 'Law of the Contrapositive'], [$b, 'Law of Detachment']]],
            [[['or', $a, $b], ['imp', $a, $c], $nc], $b, [[$na, 'Law of Modus Tollens'], [$b, 'Law of Disjunctive Inference']]],
            [[self::ln(['or', $a, $b]), ['imp', $c, $b]], $nc, [[['and', $na, $nb], "De Morgan's Laws"], [$nb, 'Law of Simplification'], [$nc, 'Law of Modus Tollens']]],
        ];
        [$premises, $goal, $steps] = self::pick($proofs);
        $at = self::r(0, count($steps) - 1);
        $askLaw = self::r(1, 3) !== 1;
        $lines = ['Given: ' . implode(';  ', array_map([self::class, 'show'], $premises)), 'Prove: ' . self::show($goal)];
        foreach ($steps as $i => [$statement, $law]) {
            $lines[] = 'Step ' . ($i + 1) . ': ' . ($i === $at && !$askLaw ? '?' : self::show($statement)) . '   (' . ($i === $at && $askLaw ? '?' : $law) . ')';
        }
        if ($askLaw) {
            $law = $steps[$at][1];
            $options = array_slice(array_values(array_unique([$law, ...self::shuffled(array_values(array_diff([...self::mainLaws(), 'Law of Simplification'], [$law])))])), 0, 5);
            return self::fixed('reason ' . $law, implode("\n", $lines) . "\nWhat is the reason for step " . ($at + 1) . '?', $options, 0);
        }
        $statement = $steps[$at][0];
        // Nothing offered as wrong may itself follow from the premises and the steps before: it could be argued to be right.
        $known = [...$premises, ...array_map(static fn(array $step): array => $step[0], array_slice($steps, 0, $at))];
        $others = array_values(array_filter([self::ln($statement), $a, $na, $b, $nb, $c, $nc, ['imp', $c, $a], ['imp', $a, $b], ['and', $a, $b], ['or', $nb, $nc], ['imp', $a, $c], ['and', $a, $c], ['imp', $b, $a], ['and', $nb, $c]],
            static fn(array $e): bool => !self::entails($known, $e)));
        return self::choices('statement', implode("\n", $lines) . "\nWhat is the statement in step " . ($at + 1) . '?', self::show($statement), self::table($statement), self::statements($others));
    }

    /** A set of numbers as it is written: "2 < x < 5", "x < 2 or x > 5". */
    private static function gen_logic_algebra(): ?array {
        $m = self::r(-6, 4);
        $n = $m + self::r(1, 7);
        $inside = self::r(1, 2) === 1;
        $strict = self::r(1, 3) !== 1;
        [$lt, $gt] = $strict ? ['<', '>'] : ['≤', '≥'];
        $num = static fn(int $v): string => $v < 0 ? '−' . abs($v) : (string)$v;
        if (self::r(1, 2) === 1) {
            // (x − m)(x − n) < 0, multiplied out.
            $bTerm = -($m + $n);
            $cTerm = $m * $n;
            $left = 'x²' . ($bTerm === 0 ? '' : ($bTerm < 0 ? ' − ' : ' + ') . (abs($bTerm) === 1 ? '' : abs($bTerm)) . 'x') . ($cTerm === 0 ? '' : ($cTerm < 0 ? ' − ' : ' + ') . abs($cTerm));
            $problem = $left . ' ' . ($inside ? $lt : $gt) . ' 0';
            $kind = 'quadratic ' . ($inside ? 'and' : 'or');
        } else {
            // |x − c| < d, when m and n are an even distance apart; else |2x − (m + n)| < n − m.
            $even = ($n - $m) % 2 === 0;
            $c = $even ? intdiv($m + $n, 2) : $m + $n;
            $d = $even ? intdiv($n - $m, 2) : $n - $m;
            $problem = '|' . ($even ? 'x' : '2x') . ($c === 0 ? '' : ($c < 0 ? ' + ' : ' − ') . abs($c)) . '| ' . ($inside ? $lt : $gt) . ' ' . $d;
            $kind = 'absolute value ' . ($inside ? 'and' : 'or');
        }
        // Each answer as [how it is written, whether x is in it], told apart on a grid of numbers.
        $sets = [
            'between' => [$num($m) . " $lt x $lt " . $num($n), static fn(float $x): bool => $strict ? $x > $m && $x < $n : $x >= $m && $x <= $n],
            'outside' => ["x $lt " . $num($m) . " or x $gt " . $num($n), static fn(float $x): bool => $strict ? $x < $m || $x > $n : $x <= $m || $x >= $n],
            'nothing' => ["x $lt " . $num($m) . " and x $gt " . $num($n), static fn(float $x): bool => false],
            'everything' => ["x $gt " . $num($m) . " or x $lt " . $num($n), static fn(float $x): bool => true],
            'above' => ["x $gt " . $num($n), static fn(float $x): bool => $strict ? $x > $n : $x >= $n],
            'below' => ["x $lt " . $num($n), static fn(float $x): bool => $strict ? $x < $n : $x <= $n],
            'mirror' => [$num(-$n) . " $lt x $lt " . $num(-$m), static fn(float $x): bool => $strict ? $x > -$n && $x < -$m : $x >= -$n && $x <= -$m],
            'mirror outside' => ["x $lt " . $num(-$n) . " or x $gt " . $num(-$m), static fn(float $x): bool => $strict ? $x < -$n || $x > -$m : $x <= -$n || $x >= -$m],
        ];
        $key = static function (callable $in): string {
            $out = '';
            for ($x = -15.0; $x <= 15.0; $x += 0.5) {
                $out .= $in($x) ? '1' : '0';
            }
            return $out;
        };
        $right = $inside ? 'between' : 'outside';
        $candidates = [];
        foreach ($sets as $name => [$text, $in]) {
            if ($name !== $right) {
                $candidates[] = [$text, $key($in)];
            }
        }
        return self::choices($kind, "Solve: $problem", $sets[$right][0], $key($sets[$right][1]), $candidates);
    }
}
