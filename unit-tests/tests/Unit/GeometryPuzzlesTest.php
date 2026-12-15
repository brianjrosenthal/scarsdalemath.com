<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * "Honors Geometry: Hardest Parts" (GeometryPuzzles). Every level is checked
 * for its shape (five different answers, the marked one among them, a lesson,
 * enough different problems). And what a level computes is worked out again
 * here another way: logic by truth tables from the symbols on the page,
 * clock arithmetic and tables by trying every element, angles in a circle by
 * putting points on a circle and measuring, volumes by adding up thin
 * slices, areas by counting lattice points, loci by intersecting them.
 *
 * The questions written by hand (GeometryBanks) are checked for shape only.
 */
final class GeometryPuzzlesTest extends TestCase
{
    private const TRIES = 300;

    private UserContext $eve;
    private UserContext $dean;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        pdo()->prepare('UPDATE users SET grade = 8 WHERE id = ?')->execute([$this->eve->id]);
        pdo()->prepare('UPDATE users SET grade = 5 WHERE id = ?')->execute([$this->dean->id]);
        mt_srand(20261214);
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    /** TRIES problems of a level, each handed to $check with its lines; the kinds that came up. */
    private function each(string $skill, callable $check): array
    {
        $kinds = [];
        for ($i = 0; $i < self::TRIES; $i++) {
            $p = PuzzleGameSkills::puzzle('geo_' . $skill);
            $kinds[preg_replace('/^bank \d+$/', 'bank', $p['kind'])] = true;
            if (!str_starts_with($p['kind'], 'bank ')) {
                $check($p, explode("\n", $p['prompt']));
            }
        }
        return array_keys($kinds);
    }

    private function marked(array $p): string
    {
        return isset($p['choices']) ? $p['choices'][ord($p['answer']) - 65] : $p['answer'];
    }

    /** Of the answers offered, only the marked one passes $isRight. */
    private function onlyTheMarkedOne(array $p, callable $isRight): void
    {
        foreach ($p['choices'] as $i => $choice) {
            $this->assertSame($i === ord($p['answer']) - 65, (bool)$isRight($choice), $p['prompt'] . ' -> ' . $choice);
        }
    }

    /** A typed answer is the number worked out here (as the game reads numbers), or a number with π or a root in it. */
    private function answerIs(array $p, float $value, float $within = 1e-6): void
    {
        if (isset($p['expect'])) {
            $shown = (float)MathAnswer::value($p['show']);
            $this->assertEqualsWithDelta($value, $shown, $within, $p['prompt']);
            $this->assertTrue(PuzzleGameSkills::isRight($p, sprintf('%.10f', $shown)), $p['prompt']);
            $this->assertFalse(PuzzleGameSkills::isRight($p, sprintf('%.10f', $shown * 1.07 + 0.3)), $p['prompt']);
            return;
        }
        if (isset($p['choices'])) {
            $this->onlyTheMarkedOne($p, fn(string $c): bool => abs((float)MathAnswer::value($c) - $value) < $within);
            return;
        }
        $this->assertEqualsWithDelta($value, (float)MathAnswer::value((string)$p['answer']), $within, $p['prompt']);
    }

    // ---- every level ------------------------------------------------------------------

    public function testEveryLevelHasALessonAndWellFormedProblems(): void
    {
        $this->assertSame(GeometryPuzzles::levels(), PuzzleGameSkills::levels('geo'));
        $this->assertCount(56, GeometryPuzzles::SKILLS);
        $this->assertSame(array_keys(GeometryPuzzles::SKILLS), array_keys(GeometryLessons::LESSONS), 'a lesson for every level, in the same order');
        foreach (GeometryPuzzles::SKILLS as $key => $skill) {
            $this->assertStringStartsWith('geo_', $key);
            $this->assertSame('geo', PuzzleGameSkills::curriculumOf($key));
            $this->assertArrayHasKey($skill['unit'], GeometryPuzzles::UNITS);
            $this->assertNotSame('', $skill['trick']);
            $this->assertGreaterThanOrEqual(1, count(GeometryPuzzles::examplesFor($key)));
            $different = [];
            for ($i = 0; $i < 80; $i++) {
                $p = PuzzleGameSkills::puzzle($key);
                $different[$p['prompt']] = true;
                $this->assertSame($key, $p['skill']);
                $this->assertTrue(PuzzleGameSkills::isRight($p, $p['answer']), $key . ': ' . $p['prompt'] . ' -> ' . $p['answer']);
                $this->assertStringStartsWith((string)$p['answer'], (string)$p['show']);
                $this->assertStringNotContainsString('$', $p['prompt'], 'a variable left unfilled: ' . $p['prompt']);
                if (isset($p['choices'])) {
                    $this->assertCount(5, $p['choices'], $p['prompt']);
                    $this->assertCount(5, array_unique($p['choices']), 'no answer is offered twice: ' . $p['prompt']);
                    $this->assertSame(1, $p['tries']);
                    $this->assertMatchesRegularExpression('/^[A-E]$/', $p['answer']);
                    foreach ($p['choices'] as $choice) {
                        $this->assertStringNotContainsString('$', $choice);
                    }
                } elseif (!isset($p['expect'])) {
                    $this->assertNotSame('', PuzzleGameSkills::normalize((string)$p['answer']), 'a number the game can read: ' . $p['prompt'] . ' -> ' . $p['answer']);
                }
            }
            $this->assertGreaterThanOrEqual(8, count($different), "$key has too few different problems");
        }
        // The banks: for a level, with enough wrong answers, none repeated and none the same as the right one.
        foreach (GeometryBanks::BANKS as $key => $bank) {
            $this->assertArrayHasKey($key, GeometryPuzzles::SKILLS, "a bank for a level that does not exist: $key");
            $this->assertGreaterThanOrEqual(6, count($bank), $key);
            $questions = [];
            foreach ($bank as [$question, $right, $wrong]) {
                $this->assertGreaterThanOrEqual(4, count($wrong), $question);
                $this->assertCount(count($wrong), array_unique($wrong), $question);
                $this->assertNotContains($right, $wrong, $question);
                $questions[$question . '|' . $right] = true;
            }
            $this->assertCount(count($bank), $questions, "$key asks the same question twice");
        }
        // A level with no function of its own must have a bank.
        foreach (array_keys(GeometryPuzzles::SKILLS) as $key) {
            $this->assertTrue(method_exists(GeometryPuzzles::class, 'gen_' . substr($key, 4)) || isset(GeometryBanks::BANKS[$key]), "nothing makes $key");
        }
    }

    // ---- logic: truth tables from the symbols on the page -------------------------------------

    /** A statement in symbols as a tree: ['v', 'p'], ['n', X], ['and'|'or'|'imp'|'iff', X, Y]. */
    private function parse(string $text): array
    {
        $tokens = preg_split('//u', str_replace(' ', '', $text), -1, PREG_SPLIT_NO_EMPTY);
        $at = 0;
        $tree = $this->parseIff($tokens, $at);
        $this->assertSame(count($tokens), $at, "cannot read the statement '$text'");
        return $tree;
    }

    private function parseIff(array $t, int &$at): array
    {
        $left = $this->parseImp($t, $at);
        while (($t[$at] ?? '') === '↔') {
            $at++;
            $left = ['iff', $left, $this->parseImp($t, $at)];
        }
        return $left;
    }

    private function parseImp(array $t, int &$at): array
    {
        $left = $this->parseOr($t, $at);
        if (($t[$at] ?? '') === '→') {
            $at++;
            return ['imp', $left, $this->parseImp($t, $at)];
        }
        return $left;
    }

    private function parseOr(array $t, int &$at): array
    {
        $left = $this->parseAnd($t, $at);
        while (($t[$at] ?? '') === '∨') {
            $at++;
            $left = ['or', $left, $this->parseAnd($t, $at)];
        }
        return $left;
    }

    private function parseAnd(array $t, int &$at): array
    {
        $left = $this->parseNot($t, $at);
        while (($t[$at] ?? '') === '∧') {
            $at++;
            $left = ['and', $left, $this->parseNot($t, $at)];
        }
        return $left;
    }

    private function parseNot(array $t, int &$at): array
    {
        $token = $t[$at] ?? '';
        if ($token === '~') {
            $at++;
            return ['n', $this->parseNot($t, $at)];
        }
        if ($token === '(') {
            $at++;
            $inner = $this->parseIff($t, $at);
            $this->assertSame(')', $t[$at] ?? '', 'a bracket is closed');
            $at++;
            return $inner;
        }
        $this->assertMatchesRegularExpression('/^[p-t]$/', $token, 'a letter');
        $at++;
        return ['v', $token];
    }

    private function truth(array $e, array $env): bool
    {
        switch ($e[0]) {
            case 'v':
                return $env[$e[1]];
            case 'n':
                return !$this->truth($e[1], $env);
            case 'and':
                return $this->truth($e[1], $env) && $this->truth($e[2], $env);
            case 'or':
                return $this->truth($e[1], $env) || $this->truth($e[2], $env);
            case 'imp':
                return !$this->truth($e[1], $env) || $this->truth($e[2], $env);
            default:
                return $this->truth($e[1], $env) === $this->truth($e[2], $env);
        }
    }

    /** Every assignment of true and false to p, q, r, s, t. */
    private function worlds(): array
    {
        $out = [];
        for ($i = 0; $i < 32; $i++) {
            $out[] = ['p' => (bool)($i & 1), 'q' => (bool)($i & 2), 'r' => (bool)($i & 4), 's' => (bool)($i & 8), 't' => (bool)($i & 16)];
        }
        return $out;
    }

    private function tableOf(string $text): string
    {
        $tree = $this->parse($text);
        return implode('', array_map(fn(array $w): string => $this->truth($tree, $w) ? 'T' : 'F', $this->worlds()));
    }

    /** Whether the conclusion is true in every world where all the premises are. @param string[] $premises */
    private function follows(array $premises, string $conclusion): bool
    {
        $trees = array_map(fn(string $s): array => $this->parse($s), $premises);
        $goal = $this->parse($conclusion);
        foreach ($this->worlds() as $w) {
            $all = true;
            foreach ($trees as $tree) {
                $all = $all && $this->truth($tree, $w);
            }
            if ($all && !$this->truth($goal, $w)) {
                return false;
            }
        }
        return true;
    }

    /** A statement with doubled negations taken off, as a string to compare by. */
    private function shape(array $e): string
    {
        if ($e[0] === 'n' && $e[1][0] === 'n') {
            return $this->shape($e[1][1]);
        }
        return $e[0] === 'v' ? $e[1] : ($e[0] === 'n' ? '~(' . $this->shape($e[1]) . ')' : $e[0] . '(' . $this->shape($e[1]) . ',' . $this->shape($e[2]) . ')');
    }

    private function not(array $e): array
    {
        return ['n', $e];
    }

    /** The law an argument is an example of, recognized from its form here; null when it is none of them. @param array[] $premises */
    private function lawOf(array $premises, array $conclusion): ?string
    {
        $s = fn(array $e): string => $this->shape($e);
        if (count($premises) === 1) {
            $only = $premises[0];
            if ($only[0] === 'imp' && $conclusion[0] === 'imp' && $s($conclusion[1]) === $s($this->not($only[2])) && $s($conclusion[2]) === $s($this->not($only[1]))) {
                return 'Law of the Contrapositive';
            }
            if ($only[0] === 'n' && $only[1][0] === 'and' && $conclusion[0] === 'or' && $s($conclusion[1]) === $s($this->not($only[1][1])) && $s($conclusion[2]) === $s($this->not($only[1][2]))) {
                return "De Morgan's Laws";
            }
            if ($only[0] === 'n' && $only[1][0] === 'or' && $conclusion[0] === 'and' && $s($conclusion[1]) === $s($this->not($only[1][1])) && $s($conclusion[2]) === $s($this->not($only[1][2]))) {
                return "De Morgan's Laws";
            }
            if ($only[0] === 'n' && $only[1][0] === 'n' && $s($only[1][1]) === $s($conclusion)) {
                return 'Law of Double Negation';
            }
            if ($only[0] === 'and' && ($s($only[1]) === $s($conclusion) || $s($only[2]) === $s($conclusion))) {
                return 'Law of Simplification';
            }
            return null;
        }
        [$a, $b] = $premises;
        if ($a[0] === 'imp' && $b[0] === 'imp' && $s($a[2]) === $s($b[1]) && $conclusion[0] === 'imp' && $s($conclusion[1]) === $s($a[1]) && $s($conclusion[2]) === $s($b[2])) {
            return 'Law of Syllogism';
        }
        if ($a[0] === 'imp' && $s($b) === $s($a[1]) && $s($conclusion) === $s($a[2])) {
            return 'Law of Detachment';
        }
        if ($a[0] === 'imp' && $s($b) === $s($this->not($a[2])) && $s($conclusion) === $s($this->not($a[1]))) {
            return 'Law of Modus Tollens';
        }
        if ($a[0] === 'or' && $s($b) === $s($this->not($a[1])) && $s($conclusion) === $s($a[2])) {
            return 'Law of Disjunctive Inference';
        }
        if ($conclusion[0] === 'and' && $s($conclusion[1]) === $s($a) && $s($conclusion[2]) === $s($b)) {
            return 'Law of Conjunction';
        }
        return null;
    }

    /** "p → q;  ~q   ∴ ~p" as its premises and its conclusion, each a tree. */
    private function argument(string $text): array
    {
        $this->assertSame(1, preg_match('/^(.+?)\s+∴ (.+)$/u', $text, $m), "cannot read the argument '$text'");
        return [array_map(fn(string $s): array => $this->parse($s), preg_split('/;\s+/u', $m[1])), $this->parse($m[2])];
    }

    public function testLogicIsRightByTruthTable(): void
    {
        $symbols = static fn(string $s): bool => preg_match('/^[p-t~∧∨→↔() ]+$/u', $s) === 1;

        $kinds = $this->each('logic_forms', function (array $p, array $l) use ($symbols): void {
            if (preg_match('/^What is the (converse|inverse|contrapositive) of (.+)\?$/u', $l[0], $m) !== 1 || !$symbols($m[2])) {
                if (preg_match('/^Which statement is logically equivalent to (.+) \(always/u', $l[0], $e) === 1 && $symbols($e[1])) {
                    $table = $this->tableOf($e[1]);
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->tableOf($c) === $table);
                }
                return;
            }
            $statement = $this->parse($m[2]);
            $this->assertSame('imp', $statement[0]);
            [$a, $b] = [$statement[1], $statement[2]];
            $want = ['converse' => ['imp', $b, $a], 'inverse' => ['imp', $this->not($a), $this->not($b)], 'contrapositive' => ['imp', $this->not($b), $this->not($a)]][$m[1]];
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->shape($this->parse($c)) === $this->shape($want));
        });
        $this->assertContains('contrapositive', $kinds);
        $this->assertContains('equivalent', $kinds);

        $this->each('logic_laws', function (array $p, array $l): void {
            if (str_starts_with($l[0], 'Which law of logic makes this argument valid?') && count($l) === 2 && str_contains($l[1], '∴')) {
                [$premises, $conclusion] = $this->argument($l[1]);
                $this->assertSame($this->lawOf($premises, $conclusion), $this->marked($p), $l[1]);
                return;
            }
            if (preg_match('/^Which argument is an example of the (.+)\?$/u', $l[0], $m) === 1) {
                // Only the marked argument has that form; and it is valid.
                $this->onlyTheMarkedOne($p, function (string $c) use ($m): bool {
                    [$premises, $conclusion] = $this->argument($c);
                    return $this->lawOf($premises, $conclusion) === $m[1];
                });
            }
        });

        $none = 'No valid conclusion can be drawn';
        $this->each('logic_conclude', function (array $p, array $l) use ($symbols, $none): void {
            if (count($l) !== 2 || !$symbols(str_replace(';', '', $l[1]))) {
                return;
            }
            $premises = preg_split('/;\s+/u', $l[1]);
            $offered = array_values(array_filter($p['choices'], static fn(string $c): bool => $c !== $none));
            $valid = array_values(array_filter($offered, fn(string $c): bool => $this->follows($premises, $c)));
            if ($this->marked($p) === $none) {
                $this->assertSame([], $valid, $l[1] . ': something offered does follow');
            } else {
                $this->assertSame([$this->marked($p)], $valid, $l[1]);
            }
        });

        $this->each('logic_negate', function (array $p, array $l) use ($symbols): void {
            if (preg_match('/^Which is the negation of (.+)\?$/u', $l[0], $m) !== 1 || !$symbols($m[1])) {
                return;
            }
            $negated = strtr($this->tableOf($m[1]), 'TF', 'FT');
            $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->tableOf($c) === $negated);
        });

        $kinds = $this->each('logic_truth', function (array $p, array $l): void {
            if (str_starts_with($l[0], 'Which of these is a tautology')) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => !str_contains($this->tableOf($c), 'F'));
            } elseif (str_starts_with($l[0], 'A truth table for p and q has 4 rows')) {
                $tree = $this->parse($l[1]);
                $rows = 0;
                foreach ([[true, true], [true, false], [false, true], [false, false]] as [$vp, $vq]) {
                    $rows += (int)$this->truth($tree, ['p' => $vp, 'q' => $vq]);
                }
                $this->assertSame((string)$rows, $p['answer'], $l[1]);
            } else {
                $this->assertSame(1, preg_match('/^Suppose p is (true|false), q is (true|false), r is (true|false)\./', $l[0], $m), $l[0]);
                $world = ['p' => $m[1] === 'true', 'q' => $m[2] === 'true', 'r' => $m[3] === 'true'];
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->truth($this->parse($c), $world));
            }
        });
        $this->assertEqualsCanonicalizing(['bank', 'tautology', 'rows', 'evaluate'], $kinds);

        $this->each('logic_proofs', function (array $p, array $l): void {
            $this->assertStringStartsWith('Given: ', $l[0]);
            $known = preg_split('/;\s+/u', substr($l[0], 7));
            $goal = substr($l[1], 7);
            $asked = null;
            foreach (array_slice($l, 2, -1) as $line) {
                $this->assertSame(1, preg_match('/^Step (\d+): (.+?)   \((.+)\)$/u', $line, $m), $line);
                if ($m[2] === '?') {
                    $asked = [$known, $m[3]];
                    // (the step asked for is filled in with the marked answer, so that the later steps can use it)
                    $m[2] = $this->marked($p);
                }
                if ($m[3] !== '?') {
                    $this->assertTrue($this->follows($known, $m[2]), "step {$m[1]} does not follow: $line");
                }
                $known[] = $m[2];
            }
            $this->assertTrue($this->follows($known, $goal), 'the proof reaches what was to be proved');
            $this->assertSame($goal, $known[count($known) - 1], 'and ends with it');
            if ($asked !== null) {
                // The statement asked for: the only one offered that follows from what came before at all.
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->follows($asked[0], $c));
            }
        });

        $kinds = $this->each('logic_algebra', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/^Solve: (.+) ([<>≤≥]) (\d+)$/u', $l[0], $m), $l[0]);
            $compare = static fn(float $left, string $sign, float $right): bool => ['<' => $left < $right, '>' => $left > $right, '≤' => $left <= $right, '≥' => $left >= $right][$sign];
            $left = function (float $x) use ($m): float {
                $e = strtr($m[1], ['−' => '-', 'x²' => '(' . $x . ')**2']);
                $e = (string)preg_replace('/(\d*)x/', '(($1===""?1:$1+0)*(' . $x . '))', strtr($e, ['|' => '']));
                $e = (string)preg_replace_callback('/\(\((\d*)===""\?1:\d*\+0\)/', static fn(array $k): string => '((' . ($k[1] === '' ? '1' : $k[1]) . ')', $e);
                $value = eval('return ' . $e . ';');
                return str_contains($m[1], '|') ? abs($value) : $value;
            };
            $num = static fn(string $s): float => (float)str_replace('−', '-', $s);
            $in = function (string $c, float $x) use ($compare, $num): bool {
                if (preg_match('/^(−?\d+) ([<≤]) x ([<≤]) (−?\d+)$/u', $c, $b) === 1) {
                    return $compare($num($b[1]), $b[2], $x) && $compare($x, $b[3], $num($b[4]));
                }
                if (preg_match('/^x ([<>≤≥]) (−?\d+) (or|and) x ([<>≤≥]) (−?\d+)$/u', $c, $b) === 1) {
                    [$one, $two] = [$compare($x, $b[1], $num($b[2])), $compare($x, $b[4], $num($b[5]))];
                    return $b[3] === 'or' ? $one || $two : $one && $two;
                }
                $this->assertSame(1, preg_match('/^x ([<>≤≥]) (−?\d+)$/u', $c, $b), "cannot read '$c'");
                return $compare($x, $b[1], $num($b[2]));
            };
            $this->onlyTheMarkedOne($p, function (string $c) use ($in, $left, $compare, $m): bool {
                for ($x = -20.0; $x <= 20.0; $x += 0.25) {
                    if ($in($c, $x) !== $compare($left($x), $m[2], (float)$m[3])) {
                        return false;
                    }
                }
                return true;
            });
        });
        $this->assertEqualsCanonicalizing(['quadratic and', 'quadratic or', 'absolute value and', 'absolute value or'], $kinds);
    }

    // ---- mathematical systems: by trying every element ------------------------------------------

    public function testClockArithmeticAndTablesByTryingEveryElement(): void
    {
        $mod = static fn(int $a, int $n): int => (($a % $n) + $n) % $n;
        $inverses = static fn(int $a, int $n): array => array_values(array_filter(range(0, $n - 1), static fn(int $x): bool => (($a * $x) % $n) === 1));
        $clock = function (array $p) use ($mod, $inverses): void {
            $g = $p['given'];
            $n = $g['n'];
            switch ($g['op']) {
                case 'add':
                    $this->assertSame((string)$mod($g['a'] + $g['b'], $n), $p['answer']);
                    break;
                case 'subtract':
                    // The x with x + b = a.
                    $this->assertSame(array_values(array_filter(range(0, $n - 1), static fn(int $x): bool => $mod($x + $g['b'], $n) === $g['a'])), [(int)$p['answer']]);
                    break;
                case 'multiply':
                    $this->assertSame((string)$mod($g['a'] * $g['b'], $n), $p['answer']);
                    break;
                case 'additive inverse':
                    $this->assertSame(0, $mod($g['a'] + (int)$p['answer'], $n));
                    break;
                case 'multiplicative inverse':
                    $this->assertSame($inverses($g['a'], $n), [(int)$p['answer']]);
                    break;
                case 'divide':
                    // The x with x · b = a.
                    $this->assertSame(array_values(array_filter(range(0, $n - 1), static fn(int $x): bool => $mod($x * $g['b'], $n) === $g['a'])), [(int)$p['answer']]);
                    break;
                case 'how many inverses':
                    $this->assertSame((string)count(array_filter(range(1, $n - 1), static fn(int $a): bool => $inverses($a, $n) !== [])), $p['answer']);
                    break;
                case 'which has an inverse':
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $inverses((int)$c, $n) !== []);
                    break;
                case 'power':
                    $this->assertSame((string)$mod($g['a'] ** $g['b'], $n), $p['answer']);
                    break;
                case 'linear':
                    $this->assertSame(array_values(array_filter(range(0, $n - 1), static fn(int $x): bool => $mod($g['a'] * $x + $g['b'], $n) === $g['c'])), [(int)$p['answer']]);
                    break;
                case 'zero product':
                    $this->assertSame((string)count(array_filter(range(0, $n - 1), static fn(int $x): bool => $mod($x * $x + $g['b'] * $x, $n) === 0)), $p['answer']);
                    break;
                case 'squares':
                    $this->assertSame((string)count(array_filter(range(0, $n - 1), static fn(int $x): bool => $mod($x * $x, $n) === $g['a'])), $p['answer']);
                    break;
                case 'how many':
                    $this->assertSame((string)count(array_filter(range(0, $n - 1), static fn(int $x): bool => $mod($g['a'] * $x, $n) === $g['c'])), $p['answer']);
                    break;
                default:
                    $this->fail('an operation the test does not know: ' . $g['op']);
            }
            // The numbers in the words are the numbers worked with.
            $this->assertStringContainsString("mod $n", $p['prompt']);
        };
        $kinds = $this->each('sys_clock', $clock);
        $this->assertCount(9, $kinds, implode(', ', $kinds));
        $this->each('sys_solve', $clock);

        $kinds = $this->each('sys_tables', function (array $p, array $l): void {
            $g = $p['given'];
            [$names, $t] = [$g['names'], $g['table']];
            $n = count($names);
            $this->assertStringContainsString('{' . implode(', ', $names) . '}', $l[0]);
            // The picture is this table.
            foreach ($t as $i => $row) {
                $this->assertStringContainsString('Row ' . $names[$i] . ': ' . implode(', ', array_map(static fn(int $j): string => $names[$j], $row)) . '.', $p['figure']);
            }
            $identities = array_values(array_filter(range(0, $n - 1), static function (int $e) use ($t, $n): bool {
                foreach (range(0, $n - 1) as $x) {
                    if ($t[$e][$x] !== $x || $t[$x][$e] !== $x) {
                        return false;
                    }
                }
                return true;
            }));
            $name = static fn(?int $i): string => $i === null ? 'There is none' : $names[$i];
            switch ($g['ask']) {
                case 'identity':
                    $this->assertSame($name($identities[0] ?? null), $this->marked($p));
                    break;
                case 'inverse':
                    $found = array_values(array_filter(range(0, $n - 1), static fn(int $y): bool => $t[$g['x']][$y] === $identities[0] && $t[$y][$g['x']] === $identities[0]));
                    $this->assertLessThanOrEqual(1, count($found));
                    $this->assertSame($name($found[0] ?? null), $this->marked($p));
                    $this->assertStringContainsString('inverse of ' . $names[$g['x']], $l[1]);
                    break;
                case 'product':
                    $this->assertSame($names[$t[$t[$g['x']][$g['y']]][$g['z']]], $this->marked($p));
                    break;
                case 'solve':
                    $this->assertSame(array_values(array_filter(range(0, $n - 1), static fn(int $y): bool => $t[$g['x']][$y] === $g['y'])), [(int)array_search($this->marked($p), $names, true)]);
                    break;
                case 'order':
                    $this->assertSame($names[$t[$g['y']][$g['x']]], $this->marked($p));
                    break;
                case 'group':
                    $associative = true;
                    $commutative = true;
                    foreach (range(0, $n - 1) as $i) {
                        foreach (range(0, $n - 1) as $j) {
                            $commutative = $commutative && $t[$i][$j] === $t[$j][$i];
                            foreach (range(0, $n - 1) as $k) {
                                $associative = $associative && $t[$t[$i][$j]][$k] === $t[$i][$t[$j][$k]];
                            }
                        }
                    }
                    $inverses = $identities !== [];
                    foreach ($identities === [] ? [] : range(0, $n - 1) as $x) {
                        $inverses = $inverses && array_filter(range(0, $n - 1), static fn(int $y): bool => $t[$x][$y] === $identities[0] && $t[$y][$x] === $identities[0]) !== [];
                    }
                    $isGroup = $identities !== [] && $inverses && $associative;
                    $expected = $isGroup ? ($commutative ? 'It is a group, and it is commutative' : 'It is a group, but it is not commutative')
                        : ($identities === [] ? 'It is not a group: there is no identity element' : 'It is not a group: there is an identity, but some element has no inverse');
                    $this->assertSame($expected, $this->marked($p));
                    if (!$isGroup && $identities !== []) {
                        $this->assertFalse($inverses, 'the reason given (no inverse) is the true one');
                    }
                    break;
                default:
                    $this->fail('a question the test does not know: ' . $g['ask']);
            }
        });
        foreach (['identity', 'inverse', 'product', 'solve', 'order', 'is it a group 0', 'is it a group 2', 'is it a group 3'] as $kind) {
            $this->assertContains($kind, $kinds);
        }
    }

    // ---- plane geometry: the numbers, found again by search -----------------------------------------

    /** The x (a whole or half number from 0 to 200) that makes $holds true; exactly one must. */
    private function solve(callable $holds): float
    {
        $found = [];
        for ($x = 0.0; $x <= 200.0; $x += 0.5) {
            if ($holds($x)) {
                $found[] = $x;
            }
        }
        $this->assertCount(1, $found, 'exactly one solution');
        return $found[0];
    }

    public function testAnglesTrianglesAndQuadrilateralsAgreeWithTheNumbers(): void
    {
        $near = static fn(float $a, float $b): bool => abs($a - $b) < 1e-9;
        $plane = function (array $p, array $l) use ($near): void {
            $g = $p['given'] ?? [];
            if (!isset($g['check'])) {
                return;
            }
            $answer = (float)MathAnswer::value((string)$p['answer']);
            switch ($g['check']) {
                case 'supplement':
                    $this->assertEqualsWithDelta($this->solve(static fn(float $x): bool => $x > 0 && $x < 90 && $near(180 - $x, $g['k'] * (90 - $x) + $g['c'])), $answer, 1e-9, $l[0]);
                    break;
                case 'vertical':
                    // The roots of x² + px = qx + s that give an angle between 0 and 180.
                    $angles = [];
                    for ($x = -60.0; $x <= 60.0; $x += 0.5) {
                        $angle = $x * $x + $g['p'] * $x;
                        if ($near($angle, $g['q'] * $x + $g['s']) && $angle > 0 && $angle < 180) {
                            $angles[] = $angle;
                        }
                    }
                    $this->assertSame([$answer], $angles);
                    break;
                case 'linear pair':
                    $small = $this->solve(static fn(float $x): bool => $x > 0 && $near($x + $g['k'] * $x + $g['c'], 180));
                    $this->assertEqualsWithDelta(max($small, 180 - $small), $answer, 1e-9, $l[0]);
                    break;
                case 'bisector':
                    $x = $this->solve(static fn(float $x): bool => $near($g['a'] * $x + $g['b'], $g['c'] * $x + $g['d']));
                    $this->assertEqualsWithDelta(2 * ($g['a'] * $x + $g['b']), $answer, 1e-9, $l[0]);
                    break;
                case 'ratio':
                    $this->assertEqualsWithDelta($g['total'] * max($g['m'], $g['n']) / ($g['m'] + $g['n']), $answer, 1e-9, $l[0]);
                    break;
                case 'system':
                    $found = [];
                    for ($x = 0; $x <= 60; $x++) {
                        for ($y = 0; $y <= 60; $y++) {
                            if ($g['a'] * $x + $g['b'] * $y === $g['first'] && $g['c'] * $x + $g['d'] * $y === 180 - $g['first']) {
                                $found[] = (float)$x;
                            }
                        }
                    }
                    $this->assertSame([$answer], $found);
                    break;
                case 'parallel':
                    $x = $this->solve(static fn(float $x): bool => $g['equal'] ? $near($g['a'] * $x + $g['b'], $g['c'] * $x + $g['d']) : $near($g['a'] * $x + $g['b'] + $g['c'] * $x + $g['d'], 180));
                    $this->assertEqualsWithDelta($g['ask'] === 'x' ? $x : $g['a'] * $x + $g['b'], $answer, 1e-9, $l[0]);
                    $this->assertSame($g['equal'], !str_contains($l[0], 'same side'));
                    break;
                case 'sum':
                case 'interior':
                case 'exterior':
                    // Walk round the regular polygon: the turn at each corner is the exterior angle.
                    $n = $g['n'];
                    $turn = 360 / $n;
                    $this->assertEqualsWithDelta(['sum' => $n * (180 - $turn), 'interior' => 180 - $turn, 'exterior' => $turn][$g['check']], $answer, 1e-9, $l[0]);
                    break;
                case 'sides from interior':
                case 'sides from sum':
                case 'sides from diagonals':
                    $this->assertEqualsWithDelta((float)$g['n'], $answer, 1e-9, $l[0]);
                    $n = $g['n'];
                    $shown = ['sides from interior' => intdiv(($n - 2) * 180, $n) . '°', 'sides from sum' => ($n - 2) * 180 . '°', 'sides from diagonals' => intdiv($n * ($n - 3), 2) . ' diagonals'][$g['check']];
                    $this->assertStringContainsString($shown, $l[0]);
                    break;
                case 'diagonals':
                case 'segments':
                    // Count the pairs of vertices, leaving out neighbors for diagonals.
                    $count = 0;
                    for ($i = 0; $i < $g['n']; $i++) {
                        for ($j = $i + 1; $j < $g['n']; $j++) {
                            $count += (int)($g['check'] === 'segments' || !in_array($j - $i, [1, $g['n'] - 1], true));
                        }
                    }
                    $this->assertEqualsWithDelta((float)$count, $answer, 1e-9, $l[0]);
                    break;
                case 'exterior angle':
                    $x = $this->solve(static fn(float $x): bool => $near($g['e'] * $x + $g['f'], ($g['a'] + $g['c']) * $x + $g['b'] + $g['d']));
                    $this->assertEqualsWithDelta($g['e'] * $x + $g['f'], $answer, 1e-9, $l[0]);
                    break;
                case 'vertex':
                    $this->assertEqualsWithDelta(180.0 - 2 * $g['base'], $answer, 1e-9, $l[0]);
                    break;
                case 'exterior at base':
                    $this->assertEqualsWithDelta(180 - (180 - $g['vertex']) / 2, $answer, 1e-9, $l[0]);
                    break;
                case 'vertex algebra':
                    // ∠A + 2∠B = 180; the answer is ∠C = ∠B.
                    $x = $this->solve(static fn(float $x): bool => $near($g['a'] * $x + $g['b'] + 2 * ($g['c'] * $x + $g['d']), 180));
                    $this->assertEqualsWithDelta($g['c'] * $x + $g['d'], $answer, 1e-9, $l[0]);
                    break;
                case 'equal angles':
                    $x = $this->solve(static fn(float $x): bool => $near($g['a'] * $x + $g['b'], $g['c'] * $x + $g['d']));
                    $this->assertEqualsWithDelta(180 - 2 * ($g['a'] * $x + $g['b']), $answer, 1e-9, $l[0]);
                    break;
                case 'converse':
                    $x = $this->solve(static fn(float $x): bool => $near($g['a'] * $x + $g['b'], $g['c'] * $x + $g['d']));
                    $this->assertEqualsWithDelta(2 * ($g['a'] * $x + $g['b']) + $g['third'], $answer, 1e-9, $l[0]);
                    break;
                case 'altitude':
                    $this->assertEqualsWithDelta(sqrt($g['leg'] ** 2 - ($g['base'] / 2) ** 2), $answer, 1e-9);
                    break;
                case 'count':
                case 'longest':
                case 'shortest':
                    $possible = array_values(array_filter(range(1, 60), static fn(int $c): bool => $c < $g['a'] + $g['b'] && $g['a'] < $g['b'] + $c && $g['b'] < $g['a'] + $c));
                    $this->assertEqualsWithDelta((float)['count' => count($possible), 'longest' => max($possible), 'shortest' => min($possible)][$g['check']], $answer, 1e-9, $l[0]);
                    break;
                case 'rhombus area':
                    // Four right triangles with legs half of each diagonal.
                    $this->assertEqualsWithDelta(4 * 0.5 * ($g['d1'] / 2) * ($g['d2'] / 2), $answer, 1e-9, $l[0]);
                    break;
                case 'rhombus perimeter':
                    $this->assertEqualsWithDelta(4 * hypot($g['d1'] / 2, $g['d2'] / 2), $answer, 1e-9);
                    break;
                case 'rhombus from side':
                    $other = 2 * sqrt($g['side'] ** 2 - ($g['d1'] / 2) ** 2);
                    $this->assertEqualsWithDelta($g['d1'] * $other / 2, $answer, 1e-9);
                    break;
                case 'median':
                    $this->assertEqualsWithDelta(($g['b1'] + $g['b2']) / 2, $answer, 1e-9, $l[0]);
                    break;
                case 'base from median':
                    $this->assertSame((float)$g['m'], ($g['b1'] + $answer) / 2);
                    break;
                case 'isosceles trapezoid':
                    $height = sqrt($g['leg'] ** 2 - (($g['long'] - $g['short']) / 2) ** 2);
                    $this->assertEqualsWithDelta(($g['long'] + $g['short']) / 2 * $height, $answer, 1e-9);
                    break;
                case 'midsegment':
                    $this->assertEqualsWithDelta($g['third'] / 2, $answer, 1e-9, $l[0]);
                    break;
                case 'midpoint triangle':
                    $this->assertEqualsWithDelta(array_sum($g['sides']) / 2, $answer, 1e-9, $l[0]);
                    break;
                case 'parallelogram':
                    $x = $this->solve(static fn(float $x): bool => $near($g['a'] * $x + $g['b'] + $g['c'] * $x + $g['d'], 180));
                    $this->assertEqualsWithDelta($g['a'] * $x + $g['b'], $answer, 1e-9, $l[0]);
                    break;
                case 'side splitter':
                    $this->assertEqualsWithDelta($g['ae'] * $g['db'] / $g['ad'], $answer, 1e-9);
                    break;
                case 'parallel segment':
                    $this->assertEqualsWithDelta($g['de'] * ($g['ad'] + $g['db']) / $g['ad'], $answer, 1e-9);
                    break;
                case 'angle bisector':
                    $this->assertEqualsWithDelta($g['bc'] * $g['ab'] / ($g['ab'] + $g['ac']), $answer, 1e-9);
                    $this->assertTrue($g['ab'] + $g['ac'] > $g['bc'] && $g['ab'] + $g['bc'] > $g['ac'] && $g['ac'] + $g['bc'] > $g['ab'], 'a possible triangle: ' . $l[0]);
                    break;
                case 'areas':
                    $this->assertEqualsWithDelta($g['area'] * ($g['n'] / $g['m']) ** 2, $answer, 1e-9);
                    break;
                case 'sides from areas':
                    $this->assertEqualsWithDelta($g['side'] * sqrt($g['a2'] / $g['a1']), $answer, 1e-9);
                    break;
                case 'perimeters':
                    $this->assertEqualsWithDelta($g['perimeter'] * $g['n'] / $g['m'], $answer, 1e-9);
                    break;
                default:
                    // The right triangles: built with coordinates and measured.
                    $this->rightTriangleCheck($p, $g);
            }
        };
        foreach (['ax_angles', 'ax_parallel', 'ax_polygons', 'tri_isosceles', 'quad_calc', 'sim_proportions', 'sim_right'] as $level) {
            $this->each($level, $plane);
        }

        // Inequalities: the sides in order of the angles opposite them, by the law of sines.
        $this->each('tri_inequalities', function (array $p, array $l) use ($plane): void {
            $g = $p['given'] ?? [];
            if (isset($g['angles'])) {
                $angles = $g['angles'];
                $this->assertSame(180, array_sum($angles));
                $lengths = ['BC' => sin(deg2rad($angles[0])), 'AC' => sin(deg2rad($angles[1])), 'AB' => sin(deg2rad($angles[2]))];
                asort($lengths);
                $order = array_keys($lengths);
                $this->assertSame(['order' => implode(', ', $order), 'longest side' => $order[2], 'shortest side' => $order[0]][$g['check']], $this->marked($p), $l[0]);
                return;
            }
            if (str_starts_with($l[0], 'Which of these can be the lengths')) {
                $this->onlyTheMarkedOne($p, static function (string $c): bool {
                    [$a, $b, $d] = array_map('intval', explode(', ', $c));
                    return $a + $b > $d && $a + $d > $b && $b + $d > $a;
                });
                return;
            }
            $plane($p, $l);
        });

        // Congruence: what the facts given prove, worked out from the words.
        $kinds = $this->each('tri_criteria', fn(array $p, array $l) => $this->criterionCheck($p, $l));
        foreach (['SSS', 'SAS', 'ASA', 'AAS', 'none', 'HL right', 'SAS right'] as $kind) {
            $this->assertContains('criterion ' . $kind, $kinds);
        }
        $this->each('tri_aas', fn(array $p, array $l) => $this->criterionCheck($p, $l));
    }

    /** The right-triangle problems of the similarity level, measured on a triangle built with coordinates. */
    private function rightTriangleCheck(array $p, array $g): void
    {
        $value = null;
        switch ($g['check']) {
            case 'altitude to hypotenuse':
            case 'leg':
                // Right angle at C(0, h), hypotenuse from A(−p, 0) to B(q, 0): h is found so that the angle at C is right.
                [$a, $b] = [$g['p'], $g['q']];
                // The circle on AB as diameter passes through C (an angle in a semicircle is a right angle): its height above the foot.
                $center = ($b - $a) / 2;
                $h = sqrt((($a + $b) / 2) ** 2 - $center ** 2);
                $this->assertEqualsWithDelta(90.0, $this->angleAt([0.0, $h], [-$a, 0.0], [$b, 0.0]), 1e-9, 'a right angle at C');
                $value = $g['check'] === 'leg' ? hypot($a, $h) : $h;
                break;
            case 'hypotenuse':
                $value = $g['p'] + $g['h'] ** 2 / $g['p'];
                break;
            case 'square diagonal':
                $value = hypot($g['s'], $g['s']);
                break;
            case 'square side':
                $value = $g['d'] * cos(M_PI / 4);
                break;
            case 'equilateral altitude':
                $value = $g['s'] * sin(M_PI / 3);
                break;
            case 'equilateral area':
                $value = 0.5 * $g['s'] * $g['s'] * sin(M_PI / 3);
                break;
            case '30-60-90 long leg':
                $value = $g['short'] * tan(M_PI / 3);
                break;
            case '30-60-90 short leg':
                $value = 3 * $g['short'] / tan(M_PI / 3);
                break;
            case '30-60-90 hypotenuse':
                $value = 3 * $g['short'] / sin(M_PI / 3);
                break;
            case '45-45-90 hypotenuse':
            case '45-45-90 leg':
                $value = $g['leg'] / cos(M_PI / 4);
                break;
            case '45-45-90 area':
                $value = 0.5 * (2 * $g['leg'] * cos(M_PI / 4)) ** 2;
                break;
            default:
                $this->fail('a check the test does not know: ' . $g['check']);
        }
        $this->answerIs($p, $value);
    }

    /** "In △ABC and △DEF: AB ≅ DE, ∠B ≅ ∠E, ..." classified here from the words alone. */
    private function criterionCheck(array $p, array $l): void
    {
        if (!str_starts_with($l[0], 'In △')) {
            return;
        }
        $this->assertSame(1, preg_match('/^In △(\w{3}) and △(\w{3}): (.+)\.$/u', $l[0], $m), $l[0]);
        [$one, $two] = [$m[1], $m[2]];
        $sides = [];
        $angles = [];
        $right = null;
        foreach (explode(', ', $m[3]) as $fact) {
            if (preg_match('/^(\w)(\w) ≅ (\w)(\w)$/u', $fact, $f) === 1) {
                // Corresponding sides: the same places in the two names.
                $this->assertSame([strpos($one, $f[1]), strpos($one, $f[2])], [strpos($two, $f[3]), strpos($two, $f[4])], $fact);
                $sides[] = [$f[1], $f[2]];
            } elseif (preg_match('/^∠(\w) ≅ ∠(\w)$/u', $fact, $f) === 1) {
                $this->assertSame(strpos($one, $f[1]), strpos($two, $f[2]), $fact);
                $angles[] = $f[1];
            } else {
                $this->assertSame(1, preg_match('/^∠(\w) and ∠(\w) are right angles$/u', $fact, $f), $fact);
                $this->assertSame(strpos($one, $f[1]), strpos($two, $f[2]), $fact);
                $angles[] = $f[1];
                $right = $f[1];
            }
        }
        $this->assertCount(3, [...$sides, ...$angles]);
        if (count($sides) === 3) {
            $expected = 'SSS';
        } elseif (count($angles) === 3) {
            $expected = 'none';
        } elseif (count($sides) === 2) {
            $between = array_values(array_intersect($sides[0], $sides[1]))[0];
            $expected = $angles[0] === $between ? 'SAS' : ($right === $angles[0] ? 'HL' : 'none');
        } else {
            $expected = in_array($angles[0], $sides[0], true) && in_array($angles[1], $sides[0], true) ? 'ASA' : 'AAS';
        }
        $this->assertSame($expected === 'none' ? 'Not enough to prove them congruent' : $expected, $this->marked($p), $l[0]);
    }

    // ---- circles: points on a circle, measured ----------------------------------------------------

    /** The point of the unit circle at $degrees. */
    private function on(float $degrees): array
    {
        return [cos(deg2rad($degrees)), sin(deg2rad($degrees))];
    }

    /** The angle at $v between the rays to $a and to $b, in degrees. */
    private function angleAt(array $v, array $a, array $b): float
    {
        [$ux, $uy, $wx, $wy] = [$a[0] - $v[0], $a[1] - $v[1], $b[0] - $v[0], $b[1] - $v[1]];
        return rad2deg(acos(max(-1.0, min(1.0, ($ux * $wx + $uy * $wy) / (hypot($ux, $uy) * hypot($wx, $wy))))));
    }

    /** Where the line through $a and $b meets the line through $c and $d. */
    private function meet(array $a, array $b, array $c, array $d): array
    {
        $den = ($a[0] - $b[0]) * ($c[1] - $d[1]) - ($a[1] - $b[1]) * ($c[0] - $d[0]);
        $t = (($a[0] - $c[0]) * ($c[1] - $d[1]) - ($a[1] - $c[1]) * ($c[0] - $d[0])) / $den;
        return [$a[0] + $t * ($b[0] - $a[0]), $a[1] + $t * ($b[1] - $a[1])];
    }

    /**
     * A line through a point whose power with respect to a circle is $power (negative inside the circle), on which the
     * distance to the nearer crossing is $near: the distance to the other crossing, found by turning the line until the
     * nearer crossing is at that distance. (Nothing here uses the theorem about products.)
     */
    private function otherCrossing(float $power, float $near): float
    {
        $inside = $power < 0;
        // A circle of radius R, and the point at distance d from its center, with d² − R² = power.
        $R = abs($power) + $near + 5;
        $d = sqrt($R * $R + $power);
        // Along a line through the point at angle φ to the line to the center, the crossings are at t with t² − 2 d cos φ t + power = 0.
        $roots = static function (float $phi) use ($d, $power): array {
            $half = $d * cos($phi);
            $root = sqrt(max(0.0, $half * $half - $power));
            return [$half - $root, $half + $root];
        };
        [$lo, $hi] = [0.0, $inside ? M_PI : acos(min(1.0, sqrt(max($power, 0.0)) / $d))];
        for ($i = 0; $i < 200; $i++) {
            $mid = ($lo + $hi) / 2;
            [$first, $second] = $roots($mid);
            // Inside the circle the two crossings are on opposite sides (one root negative); $near is the one in front.
            $value = $inside ? $second : $first;
            // In front, the crossing comes nearer as the line turns away from the center (inside); outside, it goes farther.
            if (($value > $near) === $inside) {
                $lo = $mid;
            } else {
                $hi = $mid;
            }
        }
        [$first, $second] = $roots(($lo + $hi) / 2);
        $this->assertEqualsWithDelta($near, $inside ? $second : $first, 1e-6, 'the line was found');
        return $inside ? -$first : $second;
    }

    public function testCirclesAgreeWithPointsPutOnACircleAndMeasured(): void
    {
        $circle = function (array $p, array $l): void {
            $g = $p['given'] ?? [];
            if (!isset($g['circle'])) {
                return;
            }
            switch ($g['circle']) {
                case 'tangent length':
                    // The tangent point T is where OT ⊥ PT: found on the circle by search.
                    $this->answerIs($p, $this->tangentFrom($g['r'], $g['d']), 1e-5);
                    break;
                case 'distance to center':
                    $this->assertEqualsWithDelta($g['t'], $this->tangentFrom($g['r'], (float)$p['answer']), 1e-5);
                    break;
                case 'two tangents':
                    $x = $this->solve(static fn(float $x): bool => abs($g['a'] * $x + $g['b'] - $g['c'] * $x - $g['d']) < 1e-9);
                    $this->answerIs($p, $g['a'] * $x + $g['b']);
                    break;
                case 'angle between tangents':
                case 'two tangents angle':
                case 'two tangents major':
                    // Tangents at ±m/2 on the unit circle meet at P on the x-axis.
                    $minor = $g['circle'] === 'two tangents angle' ? $g['minor'] : ($g['circle'] === 'two tangents major' ? 360 - (float)$p['answer'] : (float)$p['answer']);
                    $a = $this->on($minor / 2);
                    $b = $this->on(-$minor / 2);
                    $apex = [1 / cos(deg2rad($minor / 2)), 0.0];
                    $this->assertEqualsWithDelta(90.0, $this->angleAt($a, [0.0, 0.0], $apex), 1e-6, 'a tangent is perpendicular to the radius');
                    $angle = $this->angleAt($apex, $a, $b);
                    $this->assertEqualsWithDelta($g['circle'] === 'two tangents angle' ? (float)$p['answer'] : $g['angle'], $angle, 1e-6, $l[0]);
                    break;
                case 'incircle':
                    // Tangent lengths x, y, z from A, B, C with x + y = AB, y + z = BC, z + x = CA: found by search.
                    $found = [];
                    for ($x = 0.5; $x < $g['ab']; $x += 0.5) {
                        [$y, $z] = [$g['ab'] - $x, $g['ca'] - $x];
                        if ($z > 0 && abs($y + $z - $g['bc']) < 1e-9) {
                            $found[] = $x;
                        }
                    }
                    $this->assertSame([(float)$p['answer']], $found);
                    break;
                case 'tangential quadrilateral':
                    $this->assertSame($g['ab'] + $g['cd'], $g['bc'] + (int)$p['answer']);
                    break;
                case 'common tangents':
                    $this->assertSame((string)$this->commonTangents($g['r1'], $g['r2'], $g['d']), $p['answer'], $l[0]);
                    break;
                case 'external tangent':
                case 'internal tangent':
                    $this->assertEqualsWithDelta($this->commonTangentLength($g['r1'], $g['r2'], $g['d'], $g['circle'] === 'internal tangent'), (float)$p['answer'], 1e-5, $l[0]);
                    break;
                case 'chord length':
                    $this->answerIs($p, 2 * $g['r'] * sin(acos($g['d'] / $g['r'])));
                    break;
                case 'distance to chord':
                    $this->answerIs($p, $g['r'] * cos(asin($g['chord'] / 2 / $g['r'])));
                    break;
                case 'radius from chord':
                    $this->answerIs($p, hypot($g['chord'] / 2, $g['d']));
                    break;
                case 'parallel chords':
                    [$d1, $d2] = [$g['r'] * cos(asin($g['c1'] / 2 / $g['r'])), $g['r'] * cos(asin($g['c2'] / 2 / $g['r']))];
                    $this->answerIs($p, $g['same'] ? abs($d1 - $d2) : $d1 + $d2);
                    break;
                case 'major arc':
                    $this->answerIs($p, 360.0 - $g['arc']);
                    break;
                case 'chord equal to radius':
                    // The chord from the point at 0° to the point at x° is as long as the radius.
                    $this->assertSame((string)round($this->solve(fn(float $x): bool => $x > 0 && $x <= 180 && abs(hypot($this->on($x)[0] - 1, $this->on($x)[1]) - 1) < 1e-9)), $this->marked($p));
                    break;
                case 'arcs in a ratio':
                    $this->answerIs($p, 360 * max($g['parts']) / array_sum($g['parts']));
                    break;
                case 'arc length':
                case 'sector area':
                    // Many thin pieces: chords for the arc, thin triangles for the sector.
                    $n = 20000;
                    $step = deg2rad($g['angle']) / $n;
                    $piece = $g['circle'] === 'arc length' ? 2 * $g['r'] * sin($step / 2) : 0.5 * $g['r'] ** 2 * sin($step);
                    $this->answerIs($p, $n * $piece, 1e-5);
                    break;
                case 'inscribed':
                    // An angle at the point at 180 + arc/2... any point of the other arc: the far side.
                    $angle = $this->angleAt($this->on(180 + $g['arc'] / 2), $this->on(0), $this->on($g['arc']));
                    $this->answerIs($p, $g['ask'] === 'angle' ? $angle : 2 * $angle, 1e-6);
                    $this->assertEqualsWithDelta($g['arc'] / 2, $angle, 1e-6);
                    break;
                case 'semicircle':
                    // C on the circle with ∠CAB = a, A and B the ends of a diameter.
                    $c = $this->on(2 * $g['a']);
                    $this->assertEqualsWithDelta($g['a'], $this->angleAt([-1.0, 0.0], $c, [1.0, 0.0]), 1e-6);
                    $this->answerIs($p, $this->angleAt([1.0, 0.0], $c, [-1.0, 0.0]), 1e-6);
                    break;
                case 'cyclic':
                    $x = $this->solve(static fn(float $x): bool => abs($g['a'] * $x + $g['b'] + $g['c'] * $x + $g['d'] - 180) < 1e-9);
                    $this->answerIs($p, $g['a'] * $x + $g['b']);
                    break;
                case 'tangent chord':
                    // The tangent at the point at 0° points straight up; the chord goes to the point at arc°.
                    $this->answerIs($p, $this->angleAt($this->on(0), [1.0, 1.0], $this->on($g['arc'])), 1e-6);
                    break;
                case 'inscribed triangle':
                    $unit = 360 / array_sum($g['parts']);
                    [$a, $b] = [$g['parts'][0] * $unit, ($g['parts'][0] + $g['parts'][1]) * $unit];
                    [$A, $B, $C] = [$this->on(0), $this->on($a), $this->on($b)];
                    $this->answerIs($p, max($this->angleAt($A, $B, $C), $this->angleAt($B, $A, $C), $this->angleAt($C, $A, $B)), 1e-6);
                    break;
                case 'same arc':
                    $x = $this->solve(static fn(float $x): bool => abs($g['a'] * $x + $g['b'] - $g['c'] * $x - $g['d']) < 1e-9);
                    $this->answerIs($p, 2 * ($g['a'] * $x + $g['b']));
                    break;
                case 'quadrilateral from arcs':
                    $this->assertSame(360, array_sum($g['arcs']));
                    [$A, $B, $C] = [$this->on(0), $this->on($g['arcs'][0]), $this->on($g['arcs'][0] + $g['arcs'][1])];
                    $this->answerIs($p, $this->angleAt($B, $A, $C), 1e-6);
                    break;
                case 'inside':
                    // Arc AC is the near one, arc BD the far one; chords AB and CD cross at E.
                    $gap = (360 - $g['near'] - $g['far']) / 2;
                    [$A, $C, $B, $D] = [$this->on(0), $this->on($g['near']), $this->on($g['near'] + $gap), $this->on($g['near'] + $gap + $g['far'])];
                    $E = $this->meet($A, $B, $C, $D);
                    $this->assertLessThan(1.0, hypot($E[0], $E[1]), 'they cross inside');
                    $angle = $this->angleAt($E, $A, $C);
                    $this->answerIs($p, $g['ask'] === 'angle' ? $angle : $g['far'], 1e-6);
                    $this->assertStringContainsString($g['ask'] === 'angle' ? $g['far'] . '°' : round($angle) . '°', $l[0]);
                    break;
                case 'outside':
                    // The near arc is centered at 0°, the far one at 180°; the secants join their ends.
                    [$N1, $N2, $F1, $F2] = [$this->on($g['near'] / 2), $this->on(-$g['near'] / 2), $this->on(180 - $g['far'] / 2), $this->on(180 + $g['far'] / 2)];
                    $P = $this->meet($N1, $F1, $N2, $F2);
                    $this->assertGreaterThan(1.0, hypot($P[0], $P[1]), 'they meet outside');
                    $angle = $this->angleAt($P, $F1, $F2);
                    $this->answerIs($p, $g['ask'] === 'angle' ? $angle : $g['far'], 1e-6);
                    $this->assertStringContainsString($g['ask'] === 'angle' ? $g['far'] . '°' : round($angle) . '°', $l[0]);
                    break;
                case 'chords':
                    $this->answerIs($p, $this->otherCrossing(-$g['a'] * $g['b'], $g['c']), 1e-5);
                    $this->assertEqualsWithDelta($g['b'], $this->otherCrossing(-$g['a'] * $g['b'], $g['a']), 1e-5);
                    break;
                case 'chords quadratic':
                    // The x with pieces x and x + k on a chord through a point where another chord has pieces c and d.
                    $x = $this->solve(fn(float $x): bool => $x > 0 && abs($this->otherCrossing(-$g['c'] * $g['d'], $x) - ($x + $g['k'])) < 1e-5);
                    $this->answerIs($p, 2 * $x + $g['k']);
                    break;
                case 'secants':
                    $power = $g['pa'] * ($g['pa'] + $g['ab']);
                    $this->assertEqualsWithDelta($g['pa'] + $g['ab'], $this->otherCrossing($power, $g['pa']), 1e-5);
                    $this->answerIs($p, $this->otherCrossing($power, $g['pc']) - $g['pc'], 1e-5);
                    break;
                case 'tangent secant':
                    if ($g['ask'] === 'chord') {
                        $this->answerIs($p, $this->otherCrossing($g['t'] ** 2, $g['pa']) - $g['pa'], 1e-5);
                    } else {
                        // The tangent is where the two crossings come together.
                        $t = (float)$p['answer'];
                        $this->assertEqualsWithDelta($g['pa'] + $g['ab'], $this->otherCrossing($t * $t, $g['pa']), 1e-5);
                    }
                    break;
                case 'diameter and chord':
                    // The chord through the point that is perpendicular to the diameter: its two halves are equal.
                    $half = (float)$p['answer'] / 2;
                    $this->assertEqualsWithDelta($half, $this->otherCrossing(-$g['m'] * $g['n'], $half), 1e-5);
                    break;
                default:
                    $this->fail('a circle question the test does not know: ' . $g['circle']);
            }
        };
        $seen = [];
        foreach (['circ_tangents', 'circ_arcs', 'circ_inscribed', 'circ_other', 'circ_segments', 'circ_review'] as $level) {
            $seen[$level] = $this->each($level, $circle);
        }
        $this->assertGreaterThanOrEqual(10, count($seen['circ_tangents']));
        $this->assertGreaterThanOrEqual(9, count($seen['circ_arcs']));
        $this->assertGreaterThanOrEqual(9, count($seen['circ_inscribed']));
        $this->assertGreaterThanOrEqual(8, count($seen['circ_other']));
        $this->assertGreaterThanOrEqual(8, count($seen['circ_segments']));
        $this->assertGreaterThanOrEqual(20, count($seen['circ_review']), 'the review draws on every circle level');
    }

    /** How long a tangent segment is, from a point $d from the center of a circle of radius $r: T is found where OT ⊥ PT. */
    private function tangentFrom(float $r, float $d): float
    {
        [$lo, $hi] = [0.0, M_PI / 2];
        for ($i = 0; $i < 100; $i++) {
            $mid = ($lo + $hi) / 2;
            $t = [$r * cos($mid), $r * sin($mid)];
            // OT · PT, with P = (d, 0): positive while the angle at T is still acute.
            $dot = $t[0] * ($t[0] - $d) + $t[1] * $t[1];
            if ($dot < 0) {
                $lo = $mid;
            } else {
                $hi = $mid;
            }
        }
        return hypot($r * cos($lo) - $d, $r * sin($lo));
    }

    /** How many lines are tangent to both of two circles: a line at angle θ is tangent to both when its distances from the centers are the radii. */
    private function commonTangents(int $r1, int $r2, int $d): int
    {
        // A line with unit normal (cos θ, sin θ) at distance r1 from the origin (on the side of the normal) is tangent to the
        // first circle. Its signed distance from the other center (d, 0) is d cos θ − r1; tangent when that is ±r2.
        $count = 0;
        foreach ([1, -1] as $side) {
            $c = ($r1 + $side * $r2) / max($d, 1e-12);
            if ($d === 0) {
                continue;               // concentric: none (the radii are different)
            }
            $count += abs($c) < 1 - 1e-12 ? 2 : (abs(abs($c) - 1) < 1e-12 ? 1 : 0);
        }
        return $count;
    }

    /** The distance between the two points of tangency of a common tangent, measured on the tangent found by its angle. */
    private function commonTangentLength(int $r1, int $r2, int $d, bool $internal): float
    {
        $c = ($r1 + ($internal ? 1 : -1) * $r2) / $d;
        $theta = acos($c);
        // The points of tangency: on the first circle at the normal, on the second at ± the normal.
        $t1 = [$r1 * cos($theta), $r1 * sin($theta)];
        $t2 = [$d + ($internal ? -1 : 1) * $r2 * cos($theta), ($internal ? -1 : 1) * $r2 * sin($theta)];
        return hypot($t1[0] - $t2[0], $t1[1] - $t2[1]);
    }

    // ---- solids: thin slices ---------------------------------------------------------------------

    /** ∫ of $area from 0 to $h (Simpson's rule). */
    private function slices(callable $area, float $h, int $n = 2000): float
    {
        $sum = $area(0.0) + $area($h);
        for ($i = 1; $i < $n; $i++) {
            $sum += ($i % 2 === 1 ? 4 : 2) * $area($i * $h / $n);
        }
        return $sum * $h / $n / 3;
    }

    public function testSolidsAgreeWithThinSlices(): void
    {
        $solid = function (array $p, array $l): void {
            $g = $p['given'] ?? [];
            if (!isset($g['solid'])) {
                return;
            }
            switch ($g['solid']) {
                case 'box diagonal':
                    [$a, $b, $c] = $g['dims'];
                    $this->answerIs($p, hypot(hypot($a, $b), $c));
                    break;
                case 'box area':
                    [$a, $b, $c] = $g['dims'];
                    $this->answerIs($p, 2 * $a * $b + 2 * $b * $c + 2 * $a * $c);
                    break;
                case 'triangular prism':
                    [$a, $b] = $g['legs'];
                    $base = $a * $b / 2;
                    $lateral = ($a + $b + hypot($a, $b)) * $g['h'];
                    $this->answerIs($p, ['lateral area' => $lateral, 'total area' => $lateral + 2 * $base, 'volume' => $this->slices(static fn(float $z): float => $base, $g['h'])][$g['ask']], 1e-6);
                    break;
                case 'cube diagonal':
                    $this->answerIs($p, hypot(hypot($g['s'], $g['s']), $g['s']));
                    break;
                case 'cube from volume':
                    $this->answerIs($p, 6 * (round($g['volume'] ** (1 / 3))) ** 2);
                    break;
                case 'cylinder':
                    $r = $g['r'];
                    $side = 2 * M_PI * $r * $g['h'];
                    $this->answerIs($p, ['volume' => $this->slices(static fn(float $z): float => M_PI * $r * $r, $g['h']), 'lateral area' => $side, 'total area' => $side + 2 * M_PI * $r * $r][$g['ask']], 1e-6);
                    break;
                case 'hexagonal prism':
                    // Six equilateral triangles in the base.
                    $this->answerIs($p, 6 * 0.5 * $g['s'] ** 2 * sin(M_PI / 3) * $g['h'], 1e-6);
                    break;
                case 'square pyramid':
                    [$e, $h] = [$g['edge'], $g['h']];
                    $slant = hypot($h, $e / 2);
                    $value = ['slant' => $slant, 'height' => $h, 'lateral area' => 4 * 0.5 * $e * $slant, 'total area' => 4 * 0.5 * $e * $slant + $e * $e,
                              'volume' => $this->slices(static fn(float $z): float => ($e * (1 - $z / $h)) ** 2, $h)][$g['ask']];
                    $this->answerIs($p, $value, 1e-6);
                    break;
                case 'cone':
                    [$r, $h] = [$g['r'], $g['h']];
                    $slant = hypot($r, $h);
                    // The lateral surface unrolls into a sector of radius the slant height, with arc 2πr.
                    $side = 0.5 * $slant * 2 * M_PI * $r;
                    $this->answerIs($p, ['volume' => $this->slices(static fn(float $z): float => M_PI * ($r * (1 - $z / $h)) ** 2, $h), 'lateral area' => $side, 'total area' => $side + M_PI * $r * $r][$g['ask']], 1e-6);
                    break;
                case 'a third':
                    $this->answerIs($p, $g['ask'] === 'small' ? $g['volume'] / 3 : 3 * $g['volume']);
                    break;
                case 'sphere':
                    $r = $g['r'];
                    $volume = 2 * $this->slices(static fn(float $z): float => M_PI * ($r * $r - $z * $z), $r);
                    // Its area: the volume of a thin shell, divided by its thickness.
                    $shell = 2 * $this->slices(static fn(float $z): float => M_PI * (($r + 1e-4) ** 2 - $z * $z), $r + 1e-4) - $volume;
                    $this->answerIs($p, ['volume' => $volume, 'hemisphere' => $volume / 2, 'area' => $shell / 1e-4][$g['ask']], $g['ask'] === 'area' ? 0.2 : 1e-6);
                    break;
                case 'slice':
                    $this->answerIs($p, M_PI * ($g['r'] ** 2 - $g['k'] ** 2));
                    break;
                case 'cone frustum':
                    [$R, $r, $h] = [$g['R'], $g['r'], $g['h']];
                    $slant = hypot($h, $R - $r);
                    if ($g['ask'] === 'volume') {
                        $this->answerIs($p, $this->slices(static fn(float $z): float => M_PI * ($R + ($r - $R) * $z / $h) ** 2, $h), 1e-6);
                    } elseif ($g['ask'] === 'slant') {
                        $this->answerIs($p, $slant);
                    } else {
                        // The side of the whole cone less the side of the cone cut off (each a sector).
                        $whole = $slant * $R / ($R - $r);
                        $this->answerIs($p, M_PI * $R * $whole - M_PI * $r * ($whole - $slant), 1e-6);
                    }
                    break;
                case 'pyramid frustum':
                    [$a, $b, $h] = [$g['a'], $g['b'], $g['h']];
                    $this->answerIs($p, $this->slices(static fn(float $z): float => ($a + ($b - $a) * $z / $h) ** 2, $h), 1e-6);
                    break;
                case 'whole cone':
                    // The height at which the side of the frustum, carried on, comes to a point.
                    $this->answerIs($p, $this->solve(static fn(float $H): bool => $H > 0 && abs($g['R'] * (1 - $g['h'] / $H) - $g['r']) < 1e-9));
                    break;
                case 'cut cone':
                    // A cone of that volume, sliced from the cut down to the base.
                    $h = 3.0;
                    $r = sqrt($g['volume'] * 3 / (M_PI * $h));
                    $this->answerIs($p, $this->slices(static fn(float $z): float => M_PI * ($r * ($g['m'] / $g['n'] * $h + $z) / $h) ** 2, $h * (1 - $g['m'] / $g['n'])), 1e-6);
                    break;
                case 'similar':
                    $this->answerIs($p, $g['value'] * ($g['n'] / $g['m']) ** $g['to'], 1e-9);
                    break;
                case 'similar volumes':
                    $this->answerIs($p, $g['value'] * (($g['v2'] / $g['v1']) ** (1 / 3)) ** $g['to'], 1e-6);
                    break;
                case 'similar areas':
                    $this->answerIs($p, $g['value'] * sqrt($g['a2'] / $g['a1']) ** $g['to'], 1e-6);
                    break;
                case 'scale':
                    $this->answerIs($p, $g['k'] ** $g['to']);
                    break;
                default:
                    $this->fail('a solid the test does not know: ' . $g['solid']);
            }
        };
        foreach (['solid_prisms' => 9, 'solid_pyramids' => 9, 'solid_derive' => 5, 'solid_frustum' => 8, 'solid_similar' => 7] as $level => $atLeast) {
            $this->assertGreaterThanOrEqual($atLeast, count($this->each($level, $solid)), $level);
        }
    }

    // ---- coordinates, loci and probability ------------------------------------------------------------

    /** "y = −(2/3)x + 5" or "x = 4" as a test of a point. */
    private function onLine(string $line, float $x, float $y): bool
    {
        $this->assertSame(1, preg_match('/^([xy]) = (.+)$/u', $line, $m), "cannot read the line '$line'");
        if ($m[1] === 'x') {
            return abs((float)MathAnswer::value($m[2]) - $x) < 1e-9;
        }
        $value = MathAnswer::value($m[2], ['x' => $x]);
        $this->assertNotNull($value, "cannot read the line '$line'");
        return abs($value - $y) < 1e-9;
    }

    /** The area of a polygon with whole-number corners, by counting lattice points (Pick's theorem). */
    private function areaByCounting(array $points): float
    {
        $n = count($points);
        $boundary = 0;
        for ($i = 0; $i < $n; $i++) {
            [$a, $b] = [$points[$i], $points[($i + 1) % $n]];
            [$dx, $dy] = [abs($b[0] - $a[0]), abs($b[1] - $a[1])];
            while ($dy !== 0) {
                [$dx, $dy] = [$dy, $dx % $dy];
            }
            $boundary += $dx;
        }
        $inside = 0;
        $xs = array_column($points, 0);
        $ys = array_column($points, 1);
        for ($x = min($xs); $x <= max($xs); $x++) {
            for ($y = min($ys); $y <= max($ys); $y++) {
                // Strictly inside: on the same side of every edge.
                $sides = [];
                for ($i = 0; $i < $n; $i++) {
                    [$a, $b] = [$points[$i], $points[($i + 1) % $n]];
                    $sides[] = ($b[0] - $a[0]) * ($y - $a[1]) - ($b[1] - $a[1]) * ($x - $a[0]) <=> 0;
                }
                $inside += (int)(count(array_unique($sides)) === 1 && $sides[0] !== 0);
            }
        }
        return $inside + $boundary / 2 - 1;
    }

    public function testCoordinateGeometryAgreesWithMeasuring(): void
    {
        $dist = static fn(array $a, array $b): float => hypot($a[0] - $b[0], $a[1] - $b[1]);
        $kinds = $this->each('coord_lines', function (array $p, array $l) use ($dist): void {
            $g = $p['given'];
            [$a, $b, $c] = [$g['a'], $g['b'], $g['c']];
            $this->assertStringContainsString('A(' . str_replace('-', '−', $a[0] . ', ' . $a[1]) . ')', $l[0]);
            $mid = [($a[0] + $b[0]) / 2, ($a[1] + $b[1]) / 2];
            $this->onlyTheMarkedOne($p, function (string $line) use ($g, $a, $b, $c, $mid, $dist): bool {
                // Two points of the line offered.
                $points = [];
                foreach ([-3.0, 2.5, 7.0] as $s) {
                    if (preg_match('/^x = /', $line) === 1) {
                        $points[] = [(float)MathAnswer::value(substr($line, 4)), $s];
                    } else {
                        $points[] = [$s, (float)MathAnswer::value(substr($line, 4), ['x' => $s])];
                    }
                }
                $through = fn(array $q): bool => $this->onLine($line, (float)$q[0], (float)$q[1]);
                $direction = [$points[1][0] - $points[0][0], $points[1][1] - $points[0][1]];
                $perpendicular = abs($direction[0] * ($b[0] - $a[0]) + $direction[1] * ($b[1] - $a[1])) < 1e-9;
                switch ($g['which']) {
                    case 'perpendicular bisector':
                        // Every point of it is as far from A as from B.
                        return array_filter($points, static fn(array $q): bool => abs($dist($q, $a) - $dist($q, $b)) > 1e-9) === [];
                    case 'altitude':
                        return $through($c) && $perpendicular;
                    default:
                        return $through($c) && $through($mid);
                }
            });
        });
        $this->assertEqualsCanonicalizing(['perpendicular bisector', 'altitude', 'median'], $kinds);

        $kinds = $this->each('coord_proofs', function (array $p, array $l) use ($dist): void {
            $g = $p['given'];
            $pts = $g['points'];
            foreach ($pts as $q) {
                $this->assertStringContainsString('(' . str_replace('-', '−', $q[0] . ', ' . $q[1]) . ')', $l[0]);
            }
            if ($g['coord'] === 'area') {
                $this->assertEqualsWithDelta($this->areaByCounting($pts), (float)$p['answer'], 1e-9, $l[0]);
                return;
            }
            $n = count($pts);
            $lengths = array_map(static fn(int $i): float => $dist($pts[$i], $pts[($i + 1) % $n]), range(0, $n - 1));
            $angle = fn(int $i): float => $this->angleAt($pts[$i], $pts[($i + $n - 1) % $n], $pts[($i + 1) % $n]);
            if ($g['coord'] === 'triangle') {
                $right = max($angle(0), $angle(1), $angle(2)) > 90 - 1e-6 && max($angle(0), $angle(1), $angle(2)) < 90 + 1e-6;
                sort($lengths);
                $isosceles = abs($lengths[0] - $lengths[1]) < 1e-9 || abs($lengths[1] - $lengths[2]) < 1e-9;
                $this->assertFalse(abs($lengths[0] - $lengths[2]) < 1e-9, 'never equilateral');
                $expected = $right ? ($isosceles ? 'An isosceles right triangle' : 'A right triangle that is not isosceles')
                    : ($isosceles ? 'An isosceles triangle that is not a right triangle' : 'Neither a right triangle nor isosceles');
                $this->assertSame($expected, $this->marked($p), $l[0]);
                return;
            }
            // A quadrilateral: its angles and sides, measured.
            $angles = array_map($angle, range(0, 3));
            $this->assertEqualsWithDelta(360.0, array_sum($angles), 1e-6, 'a convex quadrilateral: ' . $l[0]);
            $allRight = max(array_map(static fn(float $a): float => abs($a - 90), $angles)) < 1e-6;
            $allEqual = max($lengths) - min($lengths) < 1e-9;
            // Opposite sides parallel: consecutive angles supplementary.
            $parallel02 = abs($angles[1] + $angles[2] - 180) < 1e-6;
            $parallel13 = abs($angles[0] + $angles[1] - 180) < 1e-6;
            if ($parallel02 && $parallel13) {
                $expected = $allRight && $allEqual ? 'A square' : ($allRight ? 'A rectangle that is not a square' : ($allEqual ? 'A rhombus that is not a square' : 'A parallelogram that is not a rectangle or a rhombus'));
            } else {
                $this->assertTrue($parallel02 || $parallel13, 'one pair of parallel sides: ' . $l[0]);
                $expected = 'A trapezoid';
            }
            $this->assertSame($expected, $this->marked($p), $l[0]);
        });
        foreach (['quadrilateral square', 'quadrilateral rectangle', 'quadrilateral rhombus', 'quadrilateral parallelogram', 'quadrilateral trapezoid', 'triangle 0', 'triangle 1', 'triangle 2', 'triangle 3', 'triangle area', 'quadrilateral area'] as $kind) {
            $this->assertContains($kind, $kinds);
        }

        $this->each('coord_inscribed', function (array $p, array $l): void {
            $g = $p['given'];
            [$c, $x, $y] = [$g['c'], $g['x'], $g['y']];
            $this->assertEqualsWithDelta($c, hypot($x, $y), 1e-9, 'P is on the circle');
            $this->assertStringContainsString('x² + y² = ' . $c * $c, $l[0]);
            [$a, $b, $q] = [[-$c, 0], [$c, 0], [$x, $y]];
            $this->assertEqualsWithDelta(90.0, $this->angleAt($q, $a, $b), 1e-6, 'the angle at P is a right angle');
            $slope = static fn(array $s, array $t): float => ($t[1] - $s[1]) / ($t[0] - $s[0]);
            $value = ['slope PA' => $slope($q, $a), 'slope PB' => $slope($q, $b), 'product' => $slope($q, $a) * $slope($q, $b), 'PA2' => hypot($x + $c, $y) ** 2,
                      'sum' => hypot($x + $c, $y) ** 2 + hypot($x - $c, $y) ** 2][$g['ask']];
            $this->assertEqualsWithDelta($value, (float)MathAnswer::value((string)$p['answer']), 1e-9, $l[0] . ' ' . $l[1]);
        });
    }

    /** How many points of the circle of radius $r about ($cx, $cy) are on the line a·x + b·y = c. */
    private function circleLine(float $cx, float $cy, float $r, float $a, float $b, float $c): int
    {
        $away = abs($a * $cx + $b * $cy - $c) / hypot($a, $b);
        return abs($away - $r) < 1e-9 ? 1 : ($away < $r ? 2 : 0);
    }

    public function testLociCentersAndProbabilityAgreeWithCounting(): void
    {
        $dist = static fn(array $a, array $b): float => hypot($a[0] - $b[0], $a[1] - $b[1]);
        $point = function (string $text): array {
            $this->assertSame(1, preg_match('/^\((−?\d+), (−?\d+)\)$/u', $text, $m), "cannot read the point '$text'");
            return [(float)str_replace('−', '-', $m[1]), (float)str_replace('−', '-', $m[2])];
        };
        // A locus offered as "x = 2 or x = 6", "y = 3", or a circle's equation: whether a point is on it.
        $onLocus = function (string $locus, float $x, float $y): ?bool {
            if (preg_match('/^[xy] = −?\d+( or [xy] = −?\d+)?$/u', $locus) === 1) {
                foreach (explode(' or ', $locus) as $line) {
                    if (abs(($line[0] === 'x' ? $x : $y) - (float)str_replace('−', '-', substr($line, 4))) < 1e-9) {
                        return true;
                    }
                }
                return false;
            }
            if (preg_match('/^y = (−?)x( or y = (−?)x)?$/u', $locus) === 1) {
                return in_array(true, array_map(static fn(string $l): bool => abs($y - (str_contains($l, '−') ? -$x : $x)) < 1e-9, explode(' or ', $locus)), true);
            }
            if (str_contains($locus, '²')) {
                [$left, $right] = explode(' = ', $locus);
                return abs((float)MathAnswer::value($left, ['x' => $x, 'y' => $y]) - (float)$right) < 1e-9;
            }
            return null;        // words: not a locus this can test
        };

        $kinds = $this->each('locus_coordinate', function (array $p, array $l) use ($dist, $point, $onLocus): void {
            $g = $p['given'];
            // Points to try: a grid, and for each kind the condition as distances.
            $condition = null;
            switch ($g['locus']) {
                case 'distance from a line':
                    $condition = static fn(float $x, float $y): bool => abs(abs(($g['v'] === 'x' ? $x : $y) - $g['c']) - $g['d']) < 1e-9;
                    break;
                case 'equidistant from two points':
                    [$a, $b] = $g['v'] === 'x' ? [[$g['mid'] - $g['half'], $g['other']], [$g['mid'] + $g['half'], $g['other']]] : [[$g['other'], $g['mid'] - $g['half']], [$g['other'], $g['mid'] + $g['half']]];
                    $condition = static fn(float $x, float $y): bool => abs($dist([$x, $y], $a) - $dist([$x, $y], $b)) < 1e-9;
                    break;
                case 'midline':
                    $condition = static fn(float $x, float $y): bool => abs(abs(($g['v'] === 'x' ? $x : $y) - $g['lo']) - abs(($g['v'] === 'x' ? $x : $y) - $g['hi'])) < 1e-9;
                    break;
                case 'axes':
                    $condition = static fn(float $x, float $y): bool => abs(abs($x) - abs($y)) < 1e-9;
                    break;
                case 'circle':
                    if (($g['ask'] ?? '') === 'radius' || ($g['ask'] ?? '') === 'center') {
                        // The circle in the words: its center is the point equally far from three of its points.
                        $this->assertSame(1, preg_match('/circle (.+)\?$/u', $l[0], $m), $l[0]);
                        $this->assertTrue($onLocus($m[1], $g['h'] + $g['r'], (float)$g['k']) && $onLocus($m[1], (float)$g['h'], $g['k'] - $g['r']) && $onLocus($m[1], $g['h'] - $g['r'], (float)$g['k']), $l[0]);
                        if ($g['ask'] === 'radius') {
                            $this->assertSame((string)$g['r'], $p['answer']);
                        } else {
                            $this->assertSame([(float)$g['h'], (float)$g['k']], $point($this->marked($p)));
                        }
                        return;
                    }
                    $condition = static fn(float $x, float $y): bool => abs($dist([$x, $y], [$g['h'], $g['k']]) - $g['r']) < 1e-9;
                    break;
                case 'general circle':
                    // Points of x² + y² + Dx + Ey + F = 0, found on a grid; the center is equally far from them all.
                    $on = [];
                    for ($x = -40; $x <= 40; $x++) {
                        for ($y = -40; $y <= 40; $y++) {
                            if ($x * $x + $y * $y + $g['D'] * $x + $g['E'] * $y + $g['F'] === 0) {
                                $on[] = [$x, $y];
                            }
                        }
                    }
                    $this->assertGreaterThanOrEqual(4, count($on), $l[0]);
                    $center = [-$g['D'] / 2, -$g['E'] / 2];
                    $radii = array_unique(array_map(static fn(array $q): float => round($dist($q, $center), 9), $on));
                    $this->assertCount(1, $radii);
                    if ($g['ask'] === 'radius') {
                        $this->assertSame((string)(int)round((float)array_values($radii)[0]), $p['answer'], $l[0]);
                    } else {
                        $this->onlyTheMarkedOne($p, static function (string $c) use ($point, $on, $dist): bool {
                            return count(array_unique(array_map(static fn(array $q): float => round($dist($q, $point($c)), 9), $on))) === 1;
                        });
                    }
                    return;
                case 'tangent slope':
                    // The tangent is perpendicular to the radius.
                    $slope = (float)MathAnswer::value((string)$p['answer']);
                    $this->assertEqualsWithDelta(0.0, ($g['x'] - $g['h']) * 1 + ($g['y'] - $g['k']) * $slope, 1e-9, $l[0]);
                    return;
            }
            $this->assertNotNull($condition, $g['locus']);
            // The marked locus holds exactly the grid points that satisfy the condition; no other offered does.
            $this->onlyTheMarkedOne($p, function (string $c) use ($condition, $onLocus): bool {
                for ($x = -20.0; $x <= 20.0; $x += 0.5) {
                    for ($y = -20.0; $y <= 20.0; $y += 0.5) {
                        $on = $onLocus($c, $x, $y);
                        if ($on === null || $on !== $condition($x, $y)) {
                            return false;
                        }
                    }
                }
                return true;
            });
        });
        $this->assertGreaterThanOrEqual(10, count($kinds));

        $kinds = $this->each('locus_compound', function (array $p, array $l): void {
            $g = $p['given'];
            switch ($g['locus']) {
                case 'point and line':
                    // P at (0, k), the line the x-axis: the circle about P and the lines y = ±e.
                    $count = $this->circleLine(0, $g['k'], $g['d'], 0, 1, $g['e']) + $this->circleLine(0, $g['k'], $g['d'], 0, 1, -$g['e']);
                    break;
                case 'parallel lines and a point':
                    // The lines y = 0 and y = 2m, P at the origin: the circle about P and the line y = m.
                    $count = $this->circleLine(0, 0, $g['d'], 0, 1, $g['m']);
                    break;
                case 'two points':
                    // A(−m, 0), B(m, 0): the circle about A and the line x = 0.
                    $count = $this->circleLine(-$g['m'], 0, $g['d'], 1, 0, 0);
                    break;
                case 'two circles':
                    // Circles about (0, 0) and (k, 0): they meet on the line where the two equations are subtracted.
                    [$d, $e, $k] = [$g['d'], $g['e'], $g['k']];
                    $count = $this->circleLine(0, 0, $d, 2 * $k, 0, $d * $d - $e * $e + $k * $k);
                    break;
                case 'intersecting lines':
                    // The axes: the circle about the origin and the lines y = x, y = −x.
                    $count = $this->circleLine(0, 0, $g['d'], 1, -1, 0) + $this->circleLine(0, 0, $g['d'], 1, 1, 0);
                    break;
                case 'line and two points':
                    // m the x-axis, A(−1, 0), B(1, 0): the lines y = ±d and the line x = 0 meet in one point each.
                    $count = 2;
                    break;
                case 'origin and axis':
                    $count = $this->circleLine(0, 0, $g['d'], 0, 1, $g['e']) + $this->circleLine(0, 0, $g['d'], 0, 1, -$g['e']);
                    break;
                case 'origin and line':
                    $count = $this->circleLine(0, 0, $g['d'], 1, 0, $g['c']);
                    break;
                default:
                    $this->assertSame('midline and bisector', $g['locus']);
                    $count = 1;
            }
            $this->assertSame((string)$count, $p['answer'], $l[0]);
            foreach (['d', 'e', 'k'] as $letter) {
                if (isset($g[$letter]) && $g['locus'] !== 'origin and line') {
                    $this->assertMatchesRegularExpression('/\b' . $g[$letter] . ' units?\b/', $l[0]);
                }
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), 'every count from 0 to 4 comes up');

        $this->each('locus_parabola', function (array $p, array $l) use ($dist, $point): void {
            $g = $p['given'];
            if ($g['locus'] === 'vertex') {
                $v = $point($this->marked($p));
                $this->assertEqualsWithDelta($dist($v, [$g['h'], $g['k'] + $g['q']]), abs($v[1] - ($g['k'] - $g['q'])), 1e-9, 'the vertex is as far from the focus as from the directrix');
                $this->assertSame((float)$g['h'], $v[0]);
                return;
            }
            if ($g['locus'] === 'focal distance' || $g['locus'] === 'parabola point') {
                $y = $g['locus'] === 'parabola point' ? (float)$p['answer'] : (float)$g['y'];
                $this->assertEqualsWithDelta($dist([$g['x'], $y], [0, $g['q']]), $y + $g['q'], 1e-9, $l[0]);
                if ($g['locus'] === 'focal distance') {
                    $this->assertEqualsWithDelta($dist([$g['x'], $y], [0, $g['q']]), (float)$p['answer'], 1e-9);
                }
                return;
            }
            // The parabola with focus (0, p) and directrix y = −p (or the same turned on its side): its points, by distances.
            $onParabola = static function (float $x, float $y) use ($g, $dist): bool {
                [$u, $v] = $g['up'] ? [$x, $y] : [$y, $x];
                return abs($dist([$u, $v], [0, $g['p']]) - abs($v + $g['p'])) < 1e-7;
            };
            if ($g['ask'] === 'equation') {
                $this->onlyTheMarkedOne($p, function (string $c) use ($onParabola): bool {
                    [$left, $right] = explode(' = ', $c);
                    for ($x = -12.0; $x <= 12.0; $x += 0.5) {
                        for ($y = -12.0; $y <= 12.0; $y += 0.5) {
                            $holds = abs((float)MathAnswer::value($left, ['x' => $x, 'y' => $y]) - (float)MathAnswer::value($right, ['x' => $x, 'y' => $y])) < 1e-9;
                            if ($holds !== $onParabola($x, $y)) {
                                return false;
                            }
                        }
                    }
                    return true;
                });
                return;
            }
            $this->assertStringContainsString(($g['up'] ? 'x²' : 'y²') . ' = ' . str_replace('-', '−', (string)(4 * $g['p'])) . ($g['up'] ? 'y' : 'x'), $l[0]);
            $expected = $g['ask'] === 'focus' ? ($g['up'] ? [0.0, (float)$g['p']] : [(float)$g['p'], 0.0]) : null;
            if ($expected !== null) {
                $this->assertSame($expected, $point($this->marked($p)), $l[0]);
            } else {
                $this->assertSame(($g['up'] ? 'y' : 'x') . ' = ' . str_replace('-', '−', (string)(-$g['p'])), $this->marked($p), $l[0]);
            }
        });

        $kinds = $this->each('prob_or', function (array $p, array $l): void {
            $g = $p['given'];
            $answer = (float)MathAnswer::value((string)$p['answer']);
            switch ($g['prob']) {
                case 'multiples':
                    $count = count(array_filter(range(1, $g['n']), static fn(int $i): bool => $i % $g['a'] === 0 || $i % $g['b'] === 0));
                    $this->assertEqualsWithDelta($count / $g['n'], $answer, 1e-12);
                    break;
                case 'dice':
                    $count = 0;
                    foreach (range(1, 6) as $i) {
                        foreach (range(1, 6) as $j) {
                            $count += (int)($i + $j === $g['s'] || $i === $j);
                        }
                    }
                    $this->assertEqualsWithDelta($count / 36, $answer, 1e-12);
                    break;
                case 'cards':
                    // The deck, a card at a time. Ranks 1 (ace) to 13 (king); suits: hearts and diamonds are red.
                    $is = [
                        'a king or a heart' => static fn(int $r, string $s): bool => $r === 13 || $s === 'hearts',
                        'a red card or a face card (jack, queen or king)' => static fn(int $r, string $s): bool => in_array($s, ['hearts', 'diamonds'], true) || $r >= 11,
                        'a spade or an ace' => static fn(int $r, string $s): bool => $s === 'spades' || $r === 1,
                        'a face card (jack, queen or king) or a club' => static fn(int $r, string $s): bool => $r >= 11 || $s === 'clubs',
                        'a 7 or a red card' => static fn(int $r, string $s): bool => $r === 7 || in_array($s, ['hearts', 'diamonds'], true),
                        'a king or a queen' => static fn(int $r, string $s): bool => $r >= 12,
                        'a heart or a diamond' => static fn(int $r, string $s): bool => in_array($s, ['hearts', 'diamonds'], true),
                        'a black card or a 10' => static fn(int $r, string $s): bool => in_array($s, ['spades', 'clubs'], true) || $r === 10,
                    ][$g['what']];
                    $count = 0;
                    foreach (['hearts', 'diamonds', 'spades', 'clubs'] as $suit) {
                        foreach (range(1, 13) as $rank) {
                            $count += (int)$is($rank, $suit);
                        }
                    }
                    $this->assertEqualsWithDelta($count / 52, $answer, 1e-12, $l[0]);
                    break;
                case 'formula':
                    $this->assertEqualsWithDelta(($g['a'] + $g['b'] - $g['both']) / 100, $answer, 1e-12);
                    $this->assertLessThanOrEqual(1.0, $answer);
                    break;
                default:
                    $this->assertSame('counting', $g['prob']);
                    $this->assertEqualsWithDelta((float)array_product($g['counts']), $answer, 1e-9, $l[0]);
            }
        });
        $this->assertEqualsCanonicalizing(['multiples', 'dice', 'cards', 'formula', 'mutually exclusive', 'counting principle'], $kinds);
    }

    // ---- the four centers: each found again from its definition -------------------------------------

    /** Where the perpendicular bisectors of AB and AC cross. */
    private function circumcenterOf(array $a, array $b, array $c): array
    {
        $bisector = static function (array $s, array $t): array {
            $m = [($s[0] + $t[0]) / 2, ($s[1] + $t[1]) / 2];
            return [$m, [$m[0] - ($t[1] - $s[1]), $m[1] + ($t[0] - $s[0])]];
        };
        return $this->meet(...$bisector($a, $b), ...$bisector($a, $c));
    }

    /** Where the altitudes from A and from B cross. */
    private function orthocenterOf(array $a, array $b, array $c): array
    {
        return $this->meet($a, [$a[0] - ($c[1] - $b[1]), $a[1] + ($c[0] - $b[0])], $b, [$b[0] - ($c[1] - $a[1]), $b[1] + ($c[0] - $a[0])]);
    }

    /** Where the bisectors of the angles at A and at B cross. */
    private function incenterOf(array $a, array $b, array $c): array
    {
        $toward = static function (array $from, array $s, array $t): array {
            [$ds, $dt] = [hypot($s[0] - $from[0], $s[1] - $from[1]), hypot($t[0] - $from[0], $t[1] - $from[1])];
            return [$from[0] + ($s[0] - $from[0]) / $ds + ($t[0] - $from[0]) / $dt, $from[1] + ($s[1] - $from[1]) / $ds + ($t[1] - $from[1]) / $dt];
        };
        return $this->meet($a, $toward($a, $b, $c), $b, $toward($b, $a, $c));
    }

    /** Where the medians from A and from B cross. */
    private function centroidOf(array $a, array $b, array $c): array
    {
        return $this->meet($a, [($b[0] + $c[0]) / 2, ($b[1] + $c[1]) / 2], $b, [($a[0] + $c[0]) / 2, ($a[1] + $c[1]) / 2]);
    }

    /** A(0, 0), B(AB, 0) and C above the x-axis, from the three sides. */
    private function triangleWithSides(float $ab, float $bc, float $ca): array
    {
        $x = ($ab * $ab + $ca * $ca - $bc * $bc) / (2 * $ab);
        return [[0.0, 0.0], [$ab, 0.0], [$x, sqrt($ca * $ca - $x * $x)]];
    }

    /** A(0, 0), B(1, 0) and C above the x-axis, from the angles at A and B in degrees. */
    private function triangleWithAngles(float $atA, float $atB): array
    {
        return [[0.0, 0.0], [1.0, 0.0], $this->meet([0.0, 0.0], [cos(deg2rad($atA)), sin(deg2rad($atA))], [1.0, 0.0], [1.0 - cos(deg2rad($atB)), sin(deg2rad($atB))])];
    }

    /** The angle PQR, at Q, in degrees. */
    private function angleP(array $p, array $q, array $r): float
    {
        $dot = ($p[0] - $q[0]) * ($r[0] - $q[0]) + ($p[1] - $q[1]) * ($r[1] - $q[1]);
        return rad2deg(acos($dot / (hypot($p[0] - $q[0], $p[1] - $q[1]) * hypot($r[0] - $q[0], $r[1] - $q[1]))));
    }

    /** The distance from P to the line through S and T. */
    private function toLine(array $p, array $s, array $t): float
    {
        return abs(($t[0] - $s[0]) * ($p[1] - $s[1]) - ($t[1] - $s[1]) * ($p[0] - $s[0])) / hypot($t[0] - $s[0], $t[1] - $s[1]);
    }

    private function areaOf(array $a, array $b, array $c): float
    {
        return abs(($b[0] - $a[0]) * ($c[1] - $a[1]) - ($b[1] - $a[1]) * ($c[0] - $a[0])) / 2;
    }

    /** Whether P is strictly inside triangle ABC: the three triangles it makes with the sides fill it exactly, and none is flat. */
    private function inside(array $p, array $a, array $b, array $c): bool
    {
        $parts = [$this->areaOf($p, $a, $b), $this->areaOf($p, $b, $c), $this->areaOf($p, $c, $a)];
        return abs(array_sum($parts) - $this->areaOf($a, $b, $c)) < 1e-9 && min($parts) > 1e-9;
    }

    public function testTheFourCentersAreFoundAgainFromTheirDefinitions(): void
    {
        $dist = static fn(array $a, array $b): float => hypot($a[0] - $b[0], $a[1] - $b[1]);
        $point = function (string $text): array {
            $this->assertSame(1, preg_match('/^\((−?\d+), (−?\d+)\)$/u', $text, $m), "cannot read the point '$text'");
            return [(float)str_replace('−', '-', $m[1]), (float)str_replace('−', '-', $m[2])];
        };
        $mid = static fn(array $s, array $t): array => [($s[0] + $t[0]) / 2, ($s[1] + $t[1]) / 2];
        $check = function (array $p, array $l) use ($dist, $point, $mid): void {
            $g = $p['given'] ?? [];
            $why = $p['prompt'];
            switch ($g['center'] ?? '') {
                case '':
                    $this->assertStringStartsWith('which center, ', $p['kind'], 'only the "which center is P" questions have nothing to measure');
                    break;
                case 'circumcenter':
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g, $dist, $point): bool {
                        $q = $point($c);
                        return abs($dist($q, $g['points'][0]) - $dist($q, $g['points'][1])) < 1e-9 && abs($dist($q, $g['points'][0]) - $dist($q, $g['points'][2])) < 1e-9;
                    });
                    break;
                case 'circumradius points':
                    $o = $this->circumcenterOf(...$g['points']);
                    $this->assertEqualsWithDelta($dist($o, $g['points'][2]), (float)$p['answer'], 1e-9, $why);
                    $this->assertStringContainsString('is (' . str_replace('-', '−', round($o[0]) . ', ' . round($o[1])) . ')', $why);
                    break;
                case 'circumradius':
                    [$a, $b] = $g['legs'];
                    $o = $this->circumcenterOf([0, 0], [$a, 0], [0, $b]);
                    $this->assertEqualsWithDelta($dist($o, [0, 0]), (float)$p['answer'], 1e-9, $why);
                    break;
                case 'circum angle':
                    // B and C on a circle about the origin with the arc between them 2α, and A in the middle of the other arc.
                    $on = static fn(float $degrees): array => [cos(deg2rad($degrees)), sin(deg2rad($degrees))];
                    [$a, $b, $c] = [$on(180 + $g['alpha']), $on(0), $on(2 * $g['alpha'])];
                    $this->assertEqualsWithDelta($g['alpha'], $this->angleP($b, $a, $c), 1e-9, 'the triangle has the angle given');
                    $this->assertLessThan(90, max($this->angleP($a, $b, $c), $this->angleP($a, $c, $b)), 'and is acute');
                    $o = $this->circumcenterOf($a, $b, $c);
                    $this->assertEqualsWithDelta($g['ask'] === 'BOC' ? $this->angleP($b, $o, $c) : $this->angleP($o, $b, $c), (float)$p['answer'], 1e-7, $why);
                    $this->assertStringContainsString('∠' . $g['ask'], $why);
                    break;
                case 'where':
                    [$atA, $atB, $atC] = $g['angles'];
                    $this->assertSame(180, $atA + $atB + $atC);
                    $this->assertStringContainsString("{$atA}°, {$atB}° and {$atC}°", $why);
                    $t = $this->triangleWithAngles($atA, $atB);
                    $x = $g['which'] === 'circumcenter' ? $this->circumcenterOf(...$t) : $this->orthocenterOf(...$t);
                    $this->assertStringContainsString($g['which'], $why);
                    $largest = array_search(max($g['angles']), $g['angles'], true);
                    $others = array_values(array_diff_key($t, [$largest => true]));
                    $expected = $dist($x, $t[$largest]) < 1e-9 ? 'At the vertex of the largest angle'
                        : ($dist($x, $mid(...$others)) < 1e-9 ? 'At the midpoint of the longest side' : ($this->inside($x, ...$t) ? 'Inside the triangle' : 'Outside the triangle'));
                    $this->assertSame($expected, $this->marked($p), $why);
                    break;
                case 'equilateral':
                    $t = $this->triangleWithSides($g['side'], $g['side'], $g['side']);
                    $o = $this->circumcenterOf(...$t);
                    $this->answerIs($p, $g['ask'] === 'R' ? $dist($o, $t[0]) : $this->toLine($o, $t[0], $t[1]));
                    $this->assertStringContainsString($g['ask'] === 'R' ? 'circumscribed' : 'inscribed', $why);
                    break;
                case 'inradius':
                    [$a, $b] = $g['legs'];
                    $t = [[0, 0], [$a, 0], [0, $b]];
                    $this->assertEqualsWithDelta($this->toLine($this->incenterOf(...$t), $t[1], $t[2]), (float)$p['answer'], 1e-9, $why);
                    break;
                case 'inradius area':
                    $t = $this->triangleWithSides(...$g['sides']);
                    $this->assertEqualsWithDelta($this->areaOf(...$t), $g['area'], 1e-9, 'the area given is the area of a triangle with those sides: ' . $why);
                    $i = $this->incenterOf(...$t);
                    $this->assertEqualsWithDelta($this->toLine($i, $t[0], $t[1]), $this->toLine($i, $t[1], $t[2]), 1e-9);
                    $this->assertEqualsWithDelta($this->toLine($i, $t[0], $t[1]), (float)MathAnswer::value((string)$p['answer']), 1e-9, $why);
                    break;
                case 'area inradius':
                    $t = $this->triangleWithSides(...$g['sides']);
                    $r = $this->toLine($this->incenterOf(...$t), $t[0], $t[1]);
                    $this->assertEqualsWithDelta(round($r), $r, 1e-9);
                    $this->assertMatchesRegularExpression('/ is ' . (int)round($r) . '\./', $why, 'the radius given is the one that triangle has');
                    $this->assertEqualsWithDelta($this->areaOf(...$t), (float)$p['answer'], 1e-9, $why);
                    break;
                case 'in angle':
                    [$atA, $atB, $atC] = $g['angles'];
                    $this->assertSame(180, $atA + $atB + $atC);
                    $t = $this->triangleWithAngles($atA, $atB);
                    $this->assertEqualsWithDelta($this->angleP($t[1], $this->incenterOf(...$t), $t[2]), (float)$p['answer'], 1e-7, $why);
                    $this->assertTrue(str_contains($why, "∠BAC = {$atA}°") || (str_contains($why, "∠ABC = {$atB}°") && str_contains($why, "∠ACB = {$atC}°")), $why);
                    break;
                case 'tangent length':
                    [$ab, $bc, $ca] = $g['sides'];
                    $this->assertStringContainsString("AB = $ab, BC = $bc and CA = $ca", $why);
                    $t = $this->triangleWithSides($ab, $bc, $ca);
                    // D is the foot of the perpendicular from the incenter to AB, which is the x-axis.
                    $this->assertEqualsWithDelta($this->incenterOf(...$t)[0], (float)$p['answer'], 1e-9, $why);
                    break;
                case 'incenter':
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g, $point): bool {
                        $q = $point($c);
                        [$a, $b, $c3] = $g['points'];
                        $d = [$this->toLine($q, $a, $b), $this->toLine($q, $b, $c3), $this->toLine($q, $c3, $a)];
                        return max($d) - min($d) < 1e-9 && $this->inside($q, $a, $b, $c3);
                    });
                    break;
                case 'centroid':
                    $cross = $this->centroidOf(...$g['points']);
                    $marked = $point($this->marked($p));
                    $this->assertEqualsWithDelta($cross[0], $marked[0], 1e-9, $why);
                    $this->assertEqualsWithDelta($cross[1], $marked[1], 1e-9, $why);
                    break;
                case 'third vertex':
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g, $point, $dist): bool {
                        $third = $point($c);
                        if ($this->areaOf($g['a'], $g['b'], $third) < 1e-9) {
                            return false;
                        }
                        return $dist($this->centroidOf($g['a'], $g['b'], $third), $g['g']) < 1e-9;
                    });
                    break;
                case 'two to one':
                    $t = $g['third'];
                    $expected = str_ends_with($why, 'How long is that median?') ? 3 * $t : (str_contains($why, 'from the MIDPOINT of the side at the end') ? $t : 2 * $t);
                    $this->assertSame($expected, (int)$p['answer'], $why);
                    $this->assertMatchesRegularExpression('/ is (' . $t . '|' . 2 * $t . '|' . 3 * $t . ') /', $why);
                    break;
                case 'centroid distance':
                    $this->assertEqualsWithDelta($dist($this->centroidOf(...$g['points']), $g['points'][0]), (float)$p['answer'], 1e-9, $why);
                    break;
                case 'centroid area':
                    [$a, $b, $c] = [[0.0, 0.0], [4.0, 0.0], [1.0, 3.0]];
                    $gg = $this->centroidOf($a, $b, $c);
                    $part = ['third' => str_contains($why, '△GAB') ? $this->areaOf($gg, $a, $b) : $this->areaOf($gg, $b, $c), 'sixth' => $this->areaOf($gg, $b, $mid($b, $c)), 'half' => $this->areaOf($a, $b, $mid($b, $c))][$g['part']];
                    $this->assertEqualsWithDelta($g['area'] * $part / $this->areaOf($a, $b, $c), (float)$p['answer'], 1e-9, $why);
                    break;
                case 'centroid algebra':
                    // From the answer: GM is a third of the median, which gives x, which gives AG; and AG must be twice GM.
                    $gm = (float)$p['answer'] / 3;
                    $x = $gm - $g['b'];
                    $this->assertEqualsWithDelta(2 * $gm, 3 * $x - $g['a'], 1e-9, $why);
                    $this->assertStringContainsString("AG = 3x − {$g['a']} and GM = x + {$g['b']}", $why);
                    break;
                case 'centroid right':
                    [$a, $b] = $g['legs'];
                    $this->assertEqualsWithDelta($dist($this->centroidOf([0, 0], [$a, 0], [0, $b]), [0, 0]), (float)$p['answer'], 1e-9, $why);
                    break;
                case 'orthocenter':
                    $this->onlyTheMarkedOne($p, function (string $c) use ($g, $point): bool {
                        $q = $point($c);
                        [$a, $b, $c3] = $g['points'];
                        $dot = static fn(array $from, array $s, array $t): float => ($q[0] - $from[0]) * ($t[0] - $s[0]) + ($q[1] - $from[1]) * ($t[1] - $s[1]);
                        return abs($dot($a, $b, $c3)) < 1e-9 && abs($dot($b, $a, $c3)) < 1e-9 && abs($dot($c3, $a, $b)) < 1e-9;
                    });
                    $this->assertGreaterThan(0.5, $this->areaOf(...$g['points']), 'a real triangle');
                    break;
                case 'ortho angle':
                    $t = $this->triangleWithAngles($g['alpha'], (180 - $g['alpha']) / 2);
                    $this->assertEqualsWithDelta($this->angleP($t[1], $this->orthocenterOf(...$t), $t[2]), (float)$p['answer'], 1e-7, $why);
                    break;
                case 'altitudes':
                    $this->assertSame($g['a'] * $g['h'], $g['b'] * (int)$p['answer'], $why);
                    $this->assertLessThan($g['b'], $g['h'], 'an altitude is shorter than a side it does not go to');
                    $this->assertStringContainsString("length {$g['a']} is {$g['h']} long", $why);
                    break;
                case 'altitude angle':
                    $t = $this->triangleWithAngles($g['alpha'], (180 - $g['alpha']) / 2);
                    // E: where the perpendicular from B meets AC.
                    $e = $this->meet($t[0], $t[2], $t[1], [$t[1][0] - ($t[2][1] - $t[0][1]), $t[1][1] + ($t[2][0] - $t[0][0])]);
                    $this->assertEqualsWithDelta($this->angleP($t[0], $t[1], $e), (float)$p['answer'], 1e-7, $why);
                    break;
                case 'equilateral altitude':
                    $side = 2 * $g['altitude'] / sqrt(3);
                    $t = $this->triangleWithSides($side, $side, $side);
                    $this->assertEqualsWithDelta($g['altitude'], $t[2][1], 1e-9);
                    $o = $this->circumcenterOf(...$t);
                    $this->assertEqualsWithDelta($g['ask'] === 'R' ? $dist($o, $t[0]) : $this->toLine($o, $t[0], $t[1]), (float)$p['answer'], 1e-9, $why);
                    $this->assertSame($g['ask'] === 'R', str_contains($why, 'circumscribed') || str_contains($why, 'to a vertex'), $why);
                    break;
                case 'euler right':
                    [$a, $b] = $g['legs'];
                    $t = [[0.0, 0.0], [(float)$a, 0.0], [0.0, (float)$b]];
                    $centers = ['O' => $this->circumcenterOf(...$t), 'G' => $this->centroidOf(...$t), 'H' => $this->orthocenterOf(...$t)];
                    $this->assertEqualsWithDelta($dist($centers[$g['ask'][0]], $centers[$g['ask'][1]]), (float)$p['answer'], 1e-9, $why);
                    $names = ['O' => 'circumcenter', 'G' => 'centroid', 'H' => 'orthocenter'];
                    $this->assertStringContainsString($names[$g['ask'][0]], $why);
                    $this->assertStringContainsString($names[$g['ask'][1]], $why);
                    break;
                case 'which':
                    $t = $g['points'];
                    $centers = ['The circumcenter' => $this->circumcenterOf(...$t), 'The incenter' => $this->incenterOf(...$t), 'The centroid' => $this->centroidOf(...$t), 'The orthocenter' => $this->orthocenterOf(...$t)];
                    $are = array_keys(array_filter($centers, static fn(array $c): bool => $dist($c, $g['point']) < 1e-9));
                    $this->assertSame([$this->marked($p)], $are, $why);
                    $this->assertSame(1, preg_match('/the point \((−?\d+), (−?[\d.]+)\)/u', $why, $m), $why);
                    $this->assertEqualsWithDelta($g['point'][1], (float)str_replace('−', '-', $m[2]), 1e-9, 'the point on the page is the point meant');
                    $this->assertEqualsWithDelta($g['point'][0], (float)str_replace('−', '-', $m[1]), 1e-9);
                    break;
                default:
                    $this->fail('a kind of problem nothing here checks: ' . $g['center']);
            }
        };
        foreach (['center_circum' => 7, 'center_in' => 8, 'center_centroid' => 8, 'center_ortho' => 7, 'center_mix' => 20] as $level => $atLeast) {
            $kinds = $this->each($level, $check);
            $this->assertGreaterThanOrEqual($atLeast, count($kinds), $level . ': ' . implode(', ', $kinds));
        }
        // The triangles the incenter problems are made from are what they say they are.
        $heronian = (new ReflectionMethod(GeometryPuzzles::class, 'heronian'))->invoke(null);
        foreach ($heronian as [$a, $b, $c, $area]) {
            $this->assertEqualsWithDelta($area, $this->areaOf(...$this->triangleWithSides($a, $b, $c)), 1e-9, "$a, $b, $c");
        }
    }

    // ---- who gets it, and the pages ---------------------------------------------------------------

    public function testAnEighthGraderIsOfferedItAndEveryLevelIsOpen(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertContains('geo', PuzzleGameManagement::curriculaFor($user($this->eve)));
        $this->assertNotContains('geo', PuzzleGameManagement::curriculaFor($user($this->dean)), 'not a fifth grader');

        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 0, 'geo');
        $this->assertStringContainsString('<b>Honors Geometry: Hardest Parts.</b>', $map);
        $this->assertStringContainsString('56 levels', $map);
        $this->assertStringContainsString('Unit 10: The four centers of a triangle', $map);
        $this->assertStringContainsString('Unit 11: Probability', $map);
        $this->assertStringNotContainsString('Not open yet', $map);
        $this->assertStringContainsString('Unit 1: Logic', $map);
        $this->assertStringContainsString('Unit 6: Circles', $map);
        $this->assertStringContainsString('Unit 9: Locus and construction', $map);
        $this->assertStringContainsString('The frustum', $map);
        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 2, 'geo');
        $this->assertStringContainsString('<h1>Level 2: The laws of logic by name</h1>', $level);
        $this->assertStringContainsString('Learn this skill first', $level);
        $lesson = PuzzleGameUI::learnHtml('/eve', 'geo_logic_laws', $this->eve->id);
        $this->assertStringContainsString('Law of Modus Tollens', $lesson);
        $this->assertStringContainsString('Unit 1: Logic', $lesson);

        // A level played through the game: the browser is never sent 'given', nor the answer.
        $store = [];
        $round = PuzzleGameManagement::start($this->eve, 'geo_sys_tables', $store, 1000.0);
        $this->assertArrayNotHasKey('given', $round);
        $this->assertArrayNotHasKey('answer', $round);
        $this->assertArrayHasKey('figure', $round);
        $this->assertSame(5, $round['goal']);
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], (string)$store['puzzle_game_round']['puzzle']['answer'], $store, 1010.0);
        $this->assertSame('right', $reply['status']);
        $this->assertArrayNotHasKey('given', $reply);
        try {
            PuzzleGameManagement::start($this->dean, 'geo_logic_laws', $store, 1000.0);
            $this->fail('a fifth grader played Honors Geometry');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not part of your grade', $e->getMessage());
        }
    }
}
