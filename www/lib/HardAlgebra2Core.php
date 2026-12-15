<?php
declare(strict_types=1);

/**
 * What every unit of "Hard Algebra II" (HardAlgebra2Puzzles) is built with:
 * random numbers, the shapes a problem can take (five choices, or a number
 * typed), and how mathematics is written on the page. A unit is a class that
 * uses this trait and has SKILLS, LESSONS, perhaps BANKS, and a gen_...()
 * for each of its levels.
 *
 * HOW THINGS ARE WRITTEN (the tests read answers back, so keep to it):
 *   a minus sign is "−" (m()), never "-";   powers are x², x³, x⁴ (pw());
 *   a fraction is "3/4" (frac());   a root is "5√3", "√2/2" (surd());
 *   a complex number is "3 − 2i", "−i", "(3 + 4i)/5" (cx());
 *   a set of numbers is "x < −2 or x > 3", "−2 ≤ x < 3", "x = 4",
 *   "x ≠ 1", "all real numbers", "no solution" (the helpers below).
 */
trait HardAlgebra2Core {

    // ---- chance -------------------------------------------------------------------

    private static function r(int $min, int $max): int {
        return PuzzleGameSkills::r($min, $max);
    }

    private static function pick(array $items) {
        return PuzzleGameSkills::pick($items);
    }

    /** A whole number from $min to $max that is not 0. */
    private static function nz(int $min, int $max): int {
        do {
            $n = self::r($min, $max);
        } while ($n === 0);
        return $n;
    }

    private static function shuffled(array $items): array {
        $out = [];
        while ($items !== []) {
            $at = self::r(0, count($items) - 1);
            $out[] = $items[$at];
            array_splice($items, $at, 1);
        }
        return $out;
    }

    private static function gcd(int $a, int $b): int {
        for ($a = abs($a), $b = abs($b); $b !== 0; [$a, $b] = [$b, $a % $b]);
        return $a;
    }

    // ---- how mathematics is written -------------------------------------------------

    /** A number with a real minus sign: "−3", "2.5". */
    private static function m($n): string {
        $text = is_float($n) ? rtrim(rtrim(sprintf('%.6f', $n), '0'), '.') : (string)$n;
        return str_replace('-', '−', $text === '-0' ? '0' : $text);
    }

    /** $base to a power, with the power raised: "x²", "x⁴", "x¹⁰"; "x" for 1 and "" for 0. */
    private static function pw(string $base, int $power): string {
        if ($power === 0) {
            return '';
        }
        return $base . ($power === 1 ? '' : strtr((string)$power, ['-' => '⁻', '0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷', '8' => '⁸', '9' => '⁹']));
    }

    /** A fraction in lowest terms: "3/4", "−5/2", "7". */
    private static function frac(int $num, int $den): string {
        $g = self::gcd($num, $den);
        [$num, $den] = [intdiv($num, $g ?: 1), intdiv($den, $g ?: 1)];
        if ($den < 0) {
            [$num, $den] = [-$num, -$den];
        }
        return self::m($num) . ($den === 1 ? '' : '/' . $den);
    }

    /**
     * A polynomial from its coefficients, highest power first: [1, −5, 6] is "x² − 5x + 6", [2, 0, −1] is "2x² − 1".
     * @param int[] $coefficients
     */
    private static function poly(array $coefficients, string $v = 'x'): string {
        $text = '';
        $degree = count($coefficients) - 1;
        foreach (array_values($coefficients) as $i => $c) {
            if ($c === 0) {
                continue;
            }
            $power = $degree - $i;
            $body = (abs($c) === 1 && $power > 0 ? '' : (string)abs($c)) . self::pw($v, $power);
            $text .= $text === '' ? ($c < 0 ? '−' : '') . $body : ($c < 0 ? ' − ' : ' + ') . $body;
        }
        return $text === '' ? '0' : $text;
    }

    /** "(x − 3)", "(x + 2)", "x" for a root: the factor that is 0 at $root. */
    private static function factor(int $root, string $v = 'x'): string {
        return $root === 0 ? $v : '(' . $v . ($root > 0 ? ' − ' : ' + ') . abs($root) . ')';
    }

    /** $num/$den × √$rad, squares taken out and in lowest terms: "5√3", "√2/2", "−3√5/4", "7". */
    private static function surd(int $num, int $den, int $rad): string {
        for ($p = 2; $p * $p <= $rad; $p++) {
            while ($rad % ($p * $p) === 0) {
                $rad = intdiv($rad, $p * $p);
                $num *= $p;
            }
        }
        if ($num === 0 || $rad === 0) {
            return '0';
        }
        if ($den < 0) {
            [$num, $den] = [-$num, -$den];
        }
        $g = self::gcd($num, $den);
        [$num, $den] = [intdiv($num, $g), intdiv($den, $g)];
        $body = $rad === 1 ? (string)abs($num) : (abs($num) === 1 ? '' : (string)abs($num)) . '√' . $rad;
        return ($num < 0 ? '−' : '') . $body . ($den === 1 ? '' : '/' . $den);
    }

    /** $num/$den × π: "6π", "3π/2", "−π/4", "0". */
    private static function pi(int $num, int $den = 1): string {
        if ($num === 0) {
            return '0';
        }
        if ($den < 0) {
            [$num, $den] = [-$num, -$den];
        }
        $g = self::gcd($num, $den);
        [$num, $den] = [intdiv($num, $g), intdiv($den, $g)];
        return ($num < 0 ? '−' : '') . (abs($num) === 1 ? '' : (string)abs($num)) . 'π' . ($den === 1 ? '' : '/' . $den);
    }

    /** The complex number ($re + $im i)/$den: "3 − 2i", "−i", "4", "(3 + 4i)/5", "2i/3". */
    private static function cx(int $re, int $im, int $den = 1): string {
        if ($den < 0) {
            [$re, $im, $den] = [-$re, -$im, -$den];
        }
        $g = self::gcd(self::gcd($re, $im), $den);
        [$re, $im, $den] = [intdiv($re, $g ?: 1), intdiv($im, $g ?: 1), intdiv($den, $g ?: 1)];
        $i = $im === 0 ? '' : (abs($im) === 1 ? '' : (string)abs($im)) . 'i';
        if ($im === 0) {
            return self::frac($re, $den);
        }
        if ($re === 0) {
            return ($im < 0 ? '−' : '') . $i . ($den === 1 ? '' : '/' . $den);
        }
        $body = self::m($re) . ($im < 0 ? ' − ' : ' + ') . $i;
        return $den === 1 ? $body : '(' . $body . ')/' . $den;
    }

    /** "−2 < x < 3" (or with ≤ when not $strict). $a and $b are already written (m(), frac(), ...). */
    private static function between(string $a, string $b, bool $strict = true, string $v = 'x'): string {
        $sign = $strict ? '<' : '≤';
        return "$a $sign $v $sign $b";
    }

    /** "x < −2 or x > 3" (or with ≤ and ≥ when not $strict). */
    private static function outside(string $a, string $b, bool $strict = true, string $v = 'x'): string {
        return $v . ($strict ? ' < ' : ' ≤ ') . $a . ' or ' . $v . ($strict ? ' > ' : ' ≥ ') . $b;
    }

    /** A whole number as a factor in front of something: "" for 1, "−" for −1, else the number. */
    private static function coef(int $c): string {
        return $c === 1 ? '' : ($c === -1 ? '−' : self::m($c));
    }

    /** Whether $text has a + or − that is not inside brackets (so that it needs brackets of its own to be multiplied or divided). */
    private static function isSum(string $text): bool {
        $depth = 0;
        foreach (preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) as $i => $c) {
            $depth += $c === '(' ? 1 : ($c === ')' ? -1 : 0);
            if ($depth === 0 && $i > 0 && ($c === '+' || $c === '−')) {
                return true;
            }
        }
        return false;
    }

    /** The fraction $num over $den on one line, with the brackets it needs: "(x + 1)/(x − 2)", "3/((x − 2)(x + 1))", "(x² − 1)/x", "5/(2x)". */
    private static function over(string $num, string $den): string {
        if ($den === '1') {
            return $num;
        }
        $oneFactor = preg_match('/^\([^()]*\)$/u', $den) === 1 || preg_match('/^(\d+|[a-zθ][²³⁴⁵⁶⁷⁸⁹]?)$/u', $den) === 1;
        return (self::isSum($num) ? "($num)" : $num) . '/' . ($oneFactor ? $den : "($den)");
    }

    // ---- polynomials, as lists of coefficients, highest power first ------------------

    /** @param int[] $a @param int[] $b @return int[] */
    private static function pmul(array $a, array $b): array {
        $out = array_fill(0, count($a) + count($b) - 1, 0);
        foreach ($a as $i => $x) {
            foreach ($b as $j => $y) {
                $out[$i + $j] += $x * $y;
            }
        }
        return $out;
    }

    /** @param int[] $a @param int[] $b @return int[] */
    private static function padd(array $a, array $b, int $times = 1): array {
        $n = max(count($a), count($b));
        $a = array_pad(array_reverse($a), $n, 0);
        $b = array_pad(array_reverse($b), $n, 0);
        $out = [];
        for ($i = 0; $i < $n; $i++) {
            $out[] = $a[$i] + $times * $b[$i];
        }
        $out = array_reverse($out);
        while (count($out) > 1 && $out[0] === 0) {
            array_shift($out);
        }
        return $out;
    }

    /** $lead × (x − r₁)(x − r₂)…, multiplied out. @param int[] $roots @return int[] */
    private static function fromRoots(array $roots, int $lead = 1): array {
        $out = [$lead];
        foreach ($roots as $root) {
            $out = self::pmul($out, [1, -$root]);
        }
        return $out;
    }

    /** @param array<int,int|float> $coefficients */
    private static function peval(array $coefficients, float $x): float {
        $value = 0.0;
        foreach ($coefficients as $c) {
            $value = $value * $x + $c;
        }
        return $value;
    }

    /** $lead (x − r₁)(x − r₂)… in factors: "2(x − 3)(x + 1)", "x(x − 2)". @param int[] $roots */
    private static function factored(array $roots, int $lead = 1, string $v = 'x'): string {
        sort($roots);
        $counts = array_count_values($roots);
        $text = isset($counts[0]) ? self::pw($v, $counts[0]) : '';       // a lone x is written first: "x(x − 2)"
        foreach ($counts as $root => $times) {
            if ((int)$root !== 0) {
                $text .= self::factor((int)$root, $v) . ($times > 1 ? self::pw('', $times) : '');
            }
        }
        return ($text === '' ? self::m($lead) : self::coef($lead)) . $text;
    }

    // ---- the shapes a problem takes -------------------------------------------------

    /**
     * Five answers to choose from. $candidates are wrong answers as [what is shown, what it comes to]: any that comes
     * to the same as the right answer ($rightKey), or as one already taken, is left out. Null when fewer than four are
     * left (make() then makes another problem). $given is for the tests only: the browser is never sent it.
     */
    private static function choices(string $kind, string $prompt, string $right, $rightKey, array $candidates, ?array $given = null): ?array {
        $taken = [json_encode($rightKey) => true, 'text:' . $right => true];
        $wrong = [];
        foreach (self::shuffled($candidates) as [$text, $key]) {
            $id = json_encode($key);
            if (!isset($taken[$id]) && !isset($taken['text:' . $text]) && count($wrong) < 4) {
                $taken[$id] = true;
                $taken['text:' . $text] = true;
                $wrong[] = $text;
            }
        }
        if (count($wrong) < 4) {
            return null;
        }
        $options = self::shuffled([$right, ...$wrong]);
        $letter = chr(65 + (int)array_search($right, $options, true));
        return ['prompt' => $prompt, 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . $right . ')', 'tries' => 1, 'kind' => $kind]
             + ($given !== null ? ['given' => $given] : []);
    }

    /** Five answers to choose from, told apart by how they are written. Give six or more wrong ones when you can. @param string[] $wrong */
    private static function mc(string $kind, string $prompt, string $right, array $wrong, ?array $given = null): ?array {
        return self::choices($kind, $prompt, $right, 'right', array_map(static fn(string $w): array => [$w, $w], array_values(array_unique($wrong))), $given);
    }

    /** Five answers: the wrong ones are all of $must (as far as four go), then enough of $rest. @param string[] $must @param string[] $rest */
    private static function mcFirst(string $kind, string $prompt, string $right, array $must, array $rest, ?array $given = null): ?array {
        $wrong = [];
        foreach ([...self::shuffled($must), ...self::shuffled($rest)] as $text) {
            if ($text !== $right && !in_array($text, $wrong, true) && count($wrong) < 4) {
                $wrong[] = $text;
            }
        }
        return self::mc($kind, $prompt, $right, $wrong, $given);
    }

    /** Exactly these answers, in this order unless $shuffle, the right one at index $right. */
    private static function fixed(string $kind, string $prompt, array $options, int $right, ?array $given = null, bool $shuffle = false): array {
        $rightText = $options[$right];
        if ($shuffle) {
            $options = self::shuffled($options);
        }
        $letter = chr(65 + (int)array_search($rightText, $options, true));
        return ['prompt' => $prompt, 'choices' => array_values($options), 'answer' => $letter, 'show' => $letter . ' (' . $rightText . ')', 'tries' => 1, 'kind' => $kind]
             + ($given !== null ? ['given' => $given] : []);
    }

    /**
     * A number to type. It is compared as a number, so "1.5", "3/2" and "6/4" are all right for 1.5, and "2√3" for
     * √12. $show is how the answer is written when it is revealed. $keys are buttons for signs a keyboard lacks
     * (from '√', 'π', '/'); $hint is shown under the box ("like 3/4").
     */
    private static function typed(string $kind, string $prompt, float $value, string $show, ?array $given = null, array $keys = ['/'], string $hint = ''): array {
        return ['prompt' => $prompt, 'answer' => $show, 'show' => $show, 'kind' => $kind, 'expect' => ['type' => 'value', 'value' => $value], 'keys' => $keys, 'hint' => $hint]
             + ($given !== null ? ['given' => $given] : []);
    }

    /** A whole number to type. */
    private static function whole(string $kind, string $prompt, int $answer, ?array $given = null): array {
        return self::typed($kind, $prompt, (float)$answer, self::m($answer), $given, []);
    }

    /** A question from a level's bank (BANKS[$skill]): [the question, the answer, the wrong answers (four or more)]. Each is its own kind. */
    private static function bank(string $skill): ?array {
        $bank = self::BANKS[$skill];
        $at = self::r(0, count($bank) - 1);
        [$question, $right, $wrong] = $bank[$at];
        return self::mc('bank ' . $at, $question, $right, $wrong);
    }

    /** One problem of a level of this unit: from its gen_...(), or from its bank if it has no function. */
    public static function make(string $skill): array {
        $method = 'gen_' . substr($skill, strlen(HardAlgebra2Puzzles::PREFIX));
        for ($try = 0; ; $try++) {
            $puzzle = method_exists(self::class, $method) ? self::$method() : self::bank($skill);
            if ($puzzle !== null || $try > 300) {
                break;
            }
        }
        if ($puzzle === null) {
            throw new RuntimeException('No problem could be made for ' . $skill . '.');
        }
        $puzzle['skill'] = $skill;
        return $puzzle;
    }
}
