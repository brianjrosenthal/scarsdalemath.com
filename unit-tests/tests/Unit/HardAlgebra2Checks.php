<?php
declare(strict_types=1);

/**
 * What the tests of "Hard Algebra II" share (one test class per unit:
 * HardAlgebra2...Test). A test makes a few hundred problems of a level and,
 * from each problem's 'given' and the words on the page, works the answer
 * out again another way: by putting numbers into expressions, trying every
 * point of a grid in an equation or an inequality, and so on.
 */
trait HardAlgebra2Checks {

    protected function setUp(): void
    {
        mt_srand((int)(getenv('HA2_SEED') ?: 20261214));
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    /** $tries problems of a level (its key without 'ha2_'), each computed one handed to $check with its lines; the kinds that came up. */
    private function each(string $skill, callable $check, int $tries = 300): array
    {
        $kinds = [];
        for ($i = 0; $i < $tries; $i++) {
            $p = PuzzleGameSkills::puzzle('ha2_' . $skill);
            $kinds[preg_replace('/^bank \d+$/', 'bank', $p['kind'])] = true;
            if (!str_starts_with($p['kind'], 'bank ')) {
                $this->assertArrayHasKey('given', $p, 'a computed problem says what it was made from: ' . $p['prompt']);
                $check($p, explode("\n", $p['prompt']));
            }
        }
        return array_keys($kinds);
    }

    /** The answer marked right, as it is written. */
    private function marked(array $p): string
    {
        return isset($p['choices']) ? $p['choices'][ord($p['answer']) - 65] : (string)$p['answer'];
    }

    /** Of the answers offered, only the marked one passes $isRight. */
    private function onlyTheMarkedOne(array $p, callable $isRight): void
    {
        $this->assertArrayHasKey('choices', $p, $p['prompt']);
        foreach ($p['choices'] as $i => $choice) {
            $this->assertSame($i === ord($p['answer']) - 65, (bool)$isRight($choice), $p['prompt'] . ' -> ' . $choice);
        }
    }

    /** A typed answer is $value: the number expected, and the answer shown, both. */
    private function typedIs(array $p, float $value, float $within = 1e-9): void
    {
        $this->assertArrayHasKey('expect', $p, $p['prompt']);
        $this->assertEqualsWithDelta($value, $p['expect']['value'], $within, $p['prompt']);
        $shown = $this->ev((string)$p['show']);
        $this->assertNotNull($shown, 'the answer shown can be read: ' . $p['show']);
        $this->assertEqualsWithDelta($value, $shown, max($within, 1e-9), $p['prompt'] . ' -> ' . $p['show']);
        $this->assertTrue(PuzzleGameSkills::isRight($p, (string)$p['show']), 'the answer shown is accepted: ' . $p['show']);
        $this->assertFalse(PuzzleGameSkills::isRight($p, sprintf('%.8f', $value * 1.07 + 0.31)), $p['prompt']);
    }

    /**
     * What an expression written as on the page is worth: "x² − 5x + 6", "(x + 1)/(x − 2)", "|2x − 3|", "5√3/2", "x⁴",
     * "x^(2/3)". Null when it has no value there (dividing by 0, the root of a negative number).
     * @param array<string,float> $vars
     */
    private function ev(string $expr, array $vars = []): ?float
    {
        $expr = preg_replace_callback('/[⁻⁰¹²³⁴⁵⁶⁷⁸⁹]+/u', static fn(array $m): string => '^(' . strtr($m[0], ['⁻' => '-', '⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9']) . ')', $expr);
        // |A| is √(A²). Bars are not nested on the page.
        $expr = preg_replace('/\|([^|]+)\|/u', '√((($1))^2)', (string)$expr);
        return MathAnswer::value((string)$expr, $vars);
    }

    /** Whether two expressions in one letter come to the same thing (wherever both have a value, at points that are no one's special case). */
    private function sameExpr(string $a, string $b, string $v = 'x', ?array $points = null): bool
    {
        $compared = 0;
        foreach ($points ?? [-7.31, -2.83, -0.37, 0.59, 1.73, 3.19, 6.47, 11.3] as $x) {
            [$va, $vb] = [$this->ev($a, [$v => $x]), $this->ev($b, [$v => $x])];
            if ($va === null || $vb === null) {
                if ($va !== $vb) {
                    return false;           // one has a value here and the other has none
                }
                continue;
            }
            if (abs($va - $vb) > 1e-7 * max(1.0, abs($va))) {
                return false;
            }
            $compared++;
        }
        $this->assertGreaterThanOrEqual(3, $compared, "too few points to compare '$a' and '$b'");
        return true;
    }

    /** Of the answers offered, only the marked one is the same expression as $expr. */
    private function onlyTheMarkedIsSameAs(array $p, string $expr, string $v = 'x', ?array $points = null): void
    {
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->sameExpr($c, $expr, $v, $points));
    }

    /**
     * Whether a number is in a set written as on the page: "x < −2 or x > 3", "−2 ≤ x < 3", "x = 4 or x = −1",
     * "x ≠ 1", "x > 2 and x ≠ 5", "all real numbers", "no solution".
     */
    private function inSet(string $text, float $x, string $v = 'x'): bool
    {
        foreach (explode(' or ', $text) as $part) {
            $all = true;
            foreach (explode(' and ', $part) as $piece) {
                $piece = trim($piece);
                if ($piece === 'all real numbers') {
                    continue;
                }
                if ($piece === 'no solution') {
                    $all = false;
                    break;
                }
                $tokens = preg_split('/\s*(<|≤|>|≥|=|≠)\s*/u', $piece, -1, PREG_SPLIT_DELIM_CAPTURE);
                $this->assertGreaterThanOrEqual(3, count($tokens), "cannot read the set '$text'");
                for ($i = 1; $i + 1 < count($tokens); $i += 2) {
                    [$left, $right] = [$this->ev($tokens[$i - 1], [$v => $x]), $this->ev($tokens[$i + 1], [$v => $x])];
                    $this->assertNotNull($left, "cannot read '{$tokens[$i - 1]}' in '$text'");
                    $this->assertNotNull($right, "cannot read '{$tokens[$i + 1]}' in '$text'");
                    $near = abs($left - $right) < 1e-9;
                    $holds = ['<' => !$near && $left < $right, '≤' => $near || $left < $right, '>' => !$near && $left > $right, '≥' => $near || $left > $right, '=' => $near, '≠' => !$near][$tokens[$i]];
                    if (!$holds) {
                        $all = false;
                        break 2;
                    }
                }
            }
            if ($all) {
                return true;
            }
        }
        return false;
    }

    /** Points to try a set at: every quarter from −$reach to $reach, and each of $special with a point just either side of it. @return float[] */
    private function grid(array $special = [], int $reach = 25): array
    {
        $points = [];
        for ($i = -4 * $reach; $i <= 4 * $reach; $i++) {
            $points[] = $i / 4;
        }
        foreach ($special as $s) {
            array_push($points, (float)$s, $s - 1e-4, $s + 1e-4);
        }
        return $points;
    }

    /**
     * The marked answer is a set that holds exactly the points of $grid where $truth says so, and every other answer
     * offered is a different set (it disagrees with $truth somewhere on the grid).
     * @param callable(float):bool $truth
     */
    private function setIs(array $p, callable $truth, array $grid, string $v = 'x'): void
    {
        $this->onlyTheMarkedOne($p, function (string $choice) use ($truth, $grid, $v): bool {
            foreach ($grid as $x) {
                if ($this->inSet($choice, $x, $v) !== (bool)$truth($x)) {
                    return false;
                }
            }
            return true;
        });
    }

    /** Whether "left sign right" holds at x, the two sides written as on the page; false where a side has no value. */
    private function holds(string $left, string $sign, string $right, float $x, string $v = 'x'): bool
    {
        [$l, $r] = [$this->ev($left, [$v => $x]), $this->ev($right, [$v => $x])];
        if ($l === null || $r === null) {
            return false;
        }
        $near = abs($l - $r) < 1e-9 * max(1.0, abs($l), abs($r));
        return ['<' => !$near && $l < $r, '≤' => $near || $l < $r, '>' => !$near && $l > $r, '≥' => $near || $l > $r, '=' => $near, '≠' => !$near][$sign];
    }

    /** The numbers in "x = 2 or x = −3" ([2, −3]); [] for "no solution". @return float[] */
    private function listed(string $text, string $v = 'x'): array
    {
        if ($text === 'no solution') {
            return [];
        }
        $values = [];
        foreach (explode(' or ', $text) as $part) {
            $this->assertSame(1, preg_match('/^' . $v . ' = (.+)$/u', trim($part), $m), "cannot read the solutions '$text'");
            $value = $this->ev($m[1]);
            $this->assertNotNull($value, "cannot read '$m[1]'");
            $values[] = $value;
        }
        sort($values);
        return $values;
    }

    /** A complex number written as on the page ("3 − 2i", "−i", "4", "(3 + 4i)/5", "2i/3") as [real part, imaginary part]. */
    private function cxOf(string $text): array
    {
        $den = 1.0;
        $t = str_replace([' ', '−'], ['', '-'], $text);
        if (preg_match('/^\((.+)\)\/(\d+)$/', $t, $m) === 1) {
            [$t, $den] = [$m[1], (float)$m[2]];
        } elseif (preg_match('/^([^\/]*i)\/(\d+)$/', $t, $m) === 1) {
            [$t, $den] = [$m[1], (float)$m[2]];
        }
        $this->assertSame(1, preg_match('/^(?:([+-]?\d+(?:\.\d+)?(?:\/\d+)?)(?![\d.]*i))?(?:([+-]?)(\d+(?:\.\d+)?)?i)?$/', $t, $m), "cannot read the complex number '$text'");
        $re = ($m[1] ?? '') === '' ? 0.0 : (float)MathAnswer::value($m[1]);
        $im = !str_contains($t, 'i') ? 0.0 : (($m[2] ?? '') === '-' ? -1.0 : 1.0) * (($m[3] ?? '') === '' ? 1.0 : (float)$m[3]);
        return [$re / $den, $im / $den];
    }
}
