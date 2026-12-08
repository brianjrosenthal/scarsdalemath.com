<?php
declare(strict_types=1);

/**
 * Reading and checking an answer that is typed as mathematics: a value
 * ("2√3", "6π", "-1/2"), a list of angles ("π/4, 3π/4"), families of
 * solutions with k ("π/4 + 2πk, 3π/4 + 2πk"), or an equation
 * ("x^2 + y^2 = 4x", "r = 4cos(θ)").
 *
 * Nothing is compared as text. An expression is worked out as a number
 * (value()), with numbers put in for its letters, and an answer is right when
 * it comes to the right numbers, however it was written: "π/4 + πk" and
 * "5π/4 + πk" are the same family, "2sqrt(3)" and "√12" the same value.
 *
 * What can be typed: numbers; + − × ÷ (also - * /) and ^; brackets; π or pi;
 * √ or sqrt; θ, theta or t; the letters k, x, y, r, n; sin cos tan sec csc cot
 * and arcsin arccos arctan (or asin acos atan); ² and ³. Things written side
 * by side are multiplied ("2πk", "3 sin θ"). A function written without
 * brackets takes what follows as far as the next + or −, or the next function:
 * "cos 2θ" is cos(2θ), "sin θ cos θ" is sin(θ) × cos(θ).
 *
 * A puzzle says what it expects in its 'expect' (see matches()); the answer
 * never leaves the server, like any other.
 */
final class MathAnswer {

    private const FUNCTIONS = ['arcsin' => 'asin', 'arccos' => 'acos', 'arctan' => 'atan', 'asin' => 'asin', 'acos' => 'acos', 'atan' => 'atan',
                               'sqrt' => 'sqrt', 'sin' => 'sin', 'cos' => 'cos', 'tan' => 'tan', 'sec' => 'sec', 'csc' => 'csc', 'cot' => 'cot', 'ln' => 'log'];
    /** Longest first, so that "theta" is not read as t, h, e, ... */
    private const WORDS = ['arcsin', 'arccos', 'arctan', 'theta', 'asin', 'acos', 'atan', 'sqrt', 'sin', 'cos', 'tan', 'sec', 'csc', 'cot', 'pi', 'ln'];
    private const LETTERS = ['k', 'x', 'y', 'r', 'n', 't'];

    /** How close two numbers must be to count as the same. */
    private const NEAR = 1e-6;

    // ---- reading an expression --------------------------------------------------------

    /**
     * An expression cut into tokens: numbers (floats), and strings ('+', '(', 'pi', 'sin', 'x', ...). Null when it holds
     * something that cannot be part of one.
     * @return ?array<int,float|string>
     */
    private static function tokens(string $source): ?array {
        $s = mb_strtolower(trim($source));
        $s = strtr($s, ['−' => '-', '–' => '-', '×' => '*', '·' => '*', '÷' => '/', 'π' => ' pi ', 'θ' => ' theta ', '√' => ' sqrt ', '²' => '^2', '³' => '^3', '′' => '']);
        $tokens = [];
        $at = 0;
        $length = strlen($s);
        while ($at < $length) {
            $c = $s[$at];
            if ($c === ' ' || $c === "\t") {
                $at++;
            } elseif (preg_match('/\G\d+(?:\.\d+)?|\G\.\d+/', $s, $m, 0, $at) === 1) {
                $tokens[] = (float)$m[0];
                $at += strlen($m[0]);
            } elseif (strpos('+-*/^()', $c) !== false) {
                $tokens[] = $c;
                $at++;
            } else {
                $word = null;
                foreach ([...self::WORDS, ...self::LETTERS] as $known) {
                    if (substr_compare($s, $known, $at, strlen($known)) === 0) {
                        $word = $known;
                        break;
                    }
                }
                if ($word === null) {
                    return null;
                }
                $tokens[] = $word === 't' ? 'theta' : $word;
                $at += strlen($word);
            }
        }
        return count($tokens) > 60 ? null : $tokens;
    }

    /**
     * What an expression is worth with $vars put in for its letters ('k' => 2, 'theta' => 1.3, ...). Null when it cannot
     * be read, uses a letter that has no value, or has no value itself (dividing by 0, the arcsin of 2).
     * @param array<string,float> $vars
     */
    public static function value(string $source, array $vars = []): ?float {
        $tokens = self::tokens($source);
        if ($tokens === null || $tokens === []) {
            return null;
        }
        $at = 0;
        $value = self::sum($tokens, $at, $vars, 0);
        return $value === null || $at !== count($tokens) || !is_finite($value) ? null : $value;
    }

    private static function sum(array $t, int &$at, array $vars, int $depth): ?float {
        $value = self::product($t, $at, $vars, $depth);
        while ($value !== null && $at < count($t) && ($t[$at] === '+' || $t[$at] === '-')) {
            $minus = $t[$at] === '-';
            $at++;
            $next = self::product($t, $at, $vars, $depth);
            if ($next === null) {
                return null;
            }
            $value = $minus ? $value - $next : $value + $next;
        }
        return $value;
    }

    /** Whether a factor can start at the token: a number, a letter, a function, an opening bracket. */
    private static function startsFactor($token): bool {
        return is_float($token) || $token === '(' || (is_string($token) && preg_match('/^[a-z]/', $token) === 1);
    }

    private static function product(array $t, int &$at, array $vars, int $depth): ?float {
        $value = self::signed($t, $at, $vars, $depth);
        while ($value !== null && $at < count($t)) {
            if ($t[$at] === '*' || $t[$at] === '/') {
                $divide = $t[$at] === '/';
                $at++;
                $next = self::signed($t, $at, $vars, $depth);
                if ($next === null || ($divide && abs($next) < 1e-300)) {
                    return null;
                }
                $value = $divide ? $value / $next : $value * $next;
            } elseif (self::startsFactor($t[$at])) {
                $next = self::power($t, $at, $vars, $depth);          // side by side: multiplied
                if ($next === null) {
                    return null;
                }
                $value *= $next;
            } else {
                break;
            }
        }
        return $value;
    }

    private static function signed(array $t, int &$at, array $vars, int $depth): ?float {
        if ($at < count($t) && ($t[$at] === '-' || $t[$at] === '+')) {
            $minus = $t[$at] === '-';
            $at++;
            $value = self::signed($t, $at, $vars, $depth);
            return $value === null ? null : ($minus ? -$value : $value);
        }
        return self::power($t, $at, $vars, $depth);
    }

    private static function power(array $t, int &$at, array $vars, int $depth): ?float {
        $base = self::primary($t, $at, $vars, $depth);
        if ($base !== null && $at < count($t) && $t[$at] === '^') {
            $at++;
            $exponent = self::signed($t, $at, $vars, $depth);
            if ($exponent === null) {
                return null;
            }
            $base = @pow($base, $exponent);
        }
        return $base === null || !is_finite($base) ? null : $base;
    }

    private static function primary(array $t, int &$at, array $vars, int $depth): ?float {
        if ($depth > 12 || $at >= count($t)) {
            return null;
        }
        $token = $t[$at];
        if (is_float($token)) {
            $at++;
            return $token;
        }
        if ($token === '(') {
            $at++;
            $value = self::sum($t, $at, $vars, $depth + 1);
            if ($value === null || $at >= count($t) || $t[$at] !== ')') {
                return null;
            }
            $at++;
            return $value;
        }
        if ($token === 'pi') {
            $at++;
            return M_PI;
        }
        if (isset(self::FUNCTIONS[$token])) {
            $at++;
            // sin²θ, cos^2 θ: the power belongs to the whole function.
            $power = null;
            if ($at + 1 < count($t) && $t[$at] === '^' && is_float($t[$at + 1])) {
                $power = $t[$at + 1];
                $at += 2;
            }
            if ($at < count($t) && $t[$at] === '(') {
                $argument = self::primary($t, $at, $vars, $depth + 1);
            } elseif ($token === 'sqrt') {
                $argument = self::primary($t, $at, $vars, $depth + 1);          // "√3/2" is half of √3, not √(3/2)
            } else {
                // No brackets: everything up to the next + or −, the next function, or a bracket's end.
                $argument = null;
                while ($at < count($t) && (is_float($t[$at]) || $t[$at] === 'pi' || in_array($t[$at], ['theta', ...self::LETTERS], true))) {
                    $next = self::power($t, $at, $vars, $depth + 1);
                    if ($next === null) {
                        return null;
                    }
                    $argument = $argument === null ? $next : $argument * $next;
                    if ($at < count($t) && $t[$at] === '/' && $at + 1 < count($t) && is_float($t[$at + 1])) {       // "sin π/6", "cos θ/2"
                        $at++;
                        $by = self::power($t, $at, $vars, $depth + 1);
                        if ($by === null || abs($by) < 1e-300) {
                            return null;
                        }
                        $argument /= $by;
                    }
                }
            }
            if ($argument === null) {
                return null;
            }
            $value = self::apply(self::FUNCTIONS[$token], $argument);
            return $value === null ? null : ($power === null ? $value : pow($value, $power));
        }
        if (is_string($token) && array_key_exists($token, $vars)) {
            $at++;
            return (float)$vars[$token];
        }
        return null;
    }

    private static function apply(string $function, float $x): ?float {
        switch ($function) {
            case 'sec':
                return abs(cos($x)) < 1e-12 ? null : 1 / cos($x);
            case 'csc':
                return abs(sin($x)) < 1e-12 ? null : 1 / sin($x);
            case 'cot':
                return abs(sin($x)) < 1e-12 ? null : cos($x) / sin($x);
            case 'tan':
                return abs(cos($x)) < 1e-12 ? null : tan($x);
            case 'sqrt':
                return $x < 0 ? null : sqrt($x);
            case 'log':
                return $x <= 0 ? null : log($x);
            case 'asin':
            case 'acos':
                return abs($x) > 1 ? null : $function($x);
            default:
                return $function($x);
        }
    }

    // ---- reading an answer --------------------------------------------------------------

    /** An answer cut at its commas, semicolons and "or"s (outside brackets), with a leading "θ =" or "x =" taken off each piece. @return string[] */
    private static function pieces(string $raw): array {
        $raw = (string)preg_replace('/\bor\b|;/iu', ',', $raw);
        $pieces = [];
        $depth = 0;
        $piece = '';
        foreach (preg_split('//u', $raw, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $c) {
            $depth += $c === '(' ? 1 : ($c === ')' ? -1 : 0);
            if ($c === ',' && $depth === 0) {
                $pieces[] = $piece;
                $piece = '';
            } else {
                $piece .= $c;
            }
        }
        $pieces[] = $piece;
        $pieces = array_map(static fn(string $p): string => trim((string)preg_replace('/^\s*(θ|theta|t|x|y|r)\s*=/iu', '', $p)), $pieces);
        return array_values(array_filter($pieces, static fn(string $p): bool => $p !== ''));
    }

    /** An angle brought into one turn, [0, 2π). */
    private static function inTurn(float $angle): float {
        $angle = fmod(fmod($angle, 2 * M_PI) + 2 * M_PI, 2 * M_PI);
        return 2 * M_PI - $angle < self::NEAR ? 0.0 : $angle;
    }

    /** Whether two lists of numbers are the same but for order. */
    private static function sameSet(array $a, array $b): bool {
        sort($a);
        sort($b);
        if (count($a) !== count($b)) {
            return false;
        }
        foreach ($a as $i => $value) {
            if (abs($value - $b[$i]) > self::NEAR * max(1.0, abs($value))) {
                return false;
            }
        }
        return true;
    }

    /** $values with numbers that are the same (to within NEAR) kept once. @return float[] */
    private static function distinct(array $values): array {
        sort($values);
        $kept = [];
        foreach ($values as $value) {
            if ($kept === [] || abs($value - end($kept)) > self::NEAR) {
                $kept[] = $value;
            }
        }
        return $kept;
    }

    /**
     * What was typed, as far as it can be read for what the puzzle expects: the pieces of the answer. Null when it cannot
     * be read at all (nothing is counted against the player then).
     * @return ?string[]
     */
    public static function read(array $expect, string $raw): ?array {
        if (strlen($raw) > 200) {
            return null;
        }
        if ($expect['type'] === 'equation') {
            $sides = explode('=', $raw);
            if (count($sides) !== 2) {
                return null;
            }
            $vars = ['x' => 1.3, 'y' => 0.7, 'r' => 1.1, 'theta' => 0.9];
            return self::value($sides[0], $vars) === null && self::value($sides[0], ['x' => 2.1, 'y' => 1.9, 'r' => 0.6, 'theta' => 2.2]) === null
                || self::value($sides[1], $vars) === null && self::value($sides[1], ['x' => 2.1, 'y' => 1.9, 'r' => 0.6, 'theta' => 2.2]) === null ? null : array_map('trim', $sides);
        }
        $pieces = $expect['type'] === 'value' ? [trim((string)preg_replace('/^\s*[a-zθ′\/ ]{1,12}=/iu', '', $raw))] : self::pieces($raw);
        if ($pieces === [] || count($pieces) > 12) {
            return null;
        }
        foreach ($pieces as $piece) {
            if (self::value($piece, $expect['type'] === 'families' ? ['k' => 1.0, 'n' => 1.0] : []) === null) {
                return null;
            }
        }
        return $pieces;
    }

    /**
     * Whether what was typed is the answer a puzzle expects. $expect is one of:
     *   ['type' => 'value', 'value' => 3.46]                  one number, written any way
     *   ['type' => 'angles', 'angles' => [0.78, 2.35]]        exactly these angles (radians), each typed within [0, 2π)
     *   ['type' => 'families', 'angles' => [0.78, 2.35]]      formulas in k that between them give exactly these angles in one turn
     *   ['type' => 'equation', 'on' => [...], 'off' => [...], 'needs' => ['x', 'y']]
     *                                                         an equation true at every 'on' point and at no 'off' point; a point is
     *                                                         ['x' =>, 'y' =>, 'r' =>, 'theta' =>]. 'needs': it must use one of these letters
     *                                                         (so "y = x" is not taken as a polar equation), and none of 'forbids'.
     */
    public static function matches(array $expect, string $raw): bool {
        $pieces = self::read($expect, $raw);
        if ($pieces === null) {
            return false;
        }
        switch ($expect['type']) {
            case 'value':
                $value = self::value($pieces[0]);
                return $value !== null && abs($value - $expect['value']) <= self::NEAR * max(1.0, abs($expect['value']));
            case 'angles':
                $typed = [];
                foreach ($pieces as $piece) {
                    $angle = self::value($piece);
                    if ($angle === null || $angle < -self::NEAR || $angle >= 2 * M_PI - self::NEAR) {
                        return false;           // not in [0, 2π)
                    }
                    $typed[] = $angle;
                }
                return count(self::distinct($typed)) === count($typed) && self::sameSet($typed, $expect['angles']);
            case 'families':
                $covered = [];
                foreach ($pieces as $piece) {
                    // A general solution: each formula must have a k in it that matters.
                    if (abs((float)self::value($piece, ['k' => 0.0, 'n' => 0.0]) - (float)self::value($piece, ['k' => 1.0, 'n' => 1.0])) < self::NEAR) {
                        return false;
                    }
                    for ($k = -60; $k <= 60; $k++) {
                        $angle = self::value($piece, ['k' => (float)$k, 'n' => (float)$k]);
                        if ($angle === null) {
                            return false;
                        }
                        // Three turns each way are looked at, not one: "π/3 + 4πk" lands on the right angles but misses every other turn.
                        if ($angle >= -6 * M_PI - self::NEAR && $angle < 6 * M_PI - self::NEAR) {
                            $covered[] = $angle;
                        }
                    }
                }
                $wanted = [];
                foreach ($expect['angles'] as $angle) {
                    for ($turn = -3; $turn < 3; $turn++) {
                        $wanted[] = self::inTurn($angle) + 2 * M_PI * $turn;
                    }
                }
                return self::sameSet(self::distinct($covered), self::distinct($wanted));
            case 'equation':
                $letters = implode(' ', array_filter([...(self::tokens($pieces[0]) ?? []), ...(self::tokens($pieces[1]) ?? [])], 'is_string'));
                $uses = static fn(array $names): bool => (bool)array_filter($names, static fn(string $n): bool => preg_match('/(^| )' . ($n === 'θ' ? 'theta' : $n) . '( |$)/', $letters) === 1);
                if ((isset($expect['needs']) && !$uses($expect['needs'])) || (isset($expect['forbids']) && $uses($expect['forbids']))) {
                    return false;
                }
                $gap = static function (array $point) use ($pieces): ?float {
                    $left = self::value($pieces[0], $point);
                    $right = self::value($pieces[1], $point);
                    return $left === null || $right === null ? null : abs($left - $right);
                };
                foreach ($expect['on'] as $point) {
                    $g = $gap($point);
                    if ($g === null || $g > 1e-6) {
                        return false;
                    }
                }
                foreach ($expect['off'] as $point) {
                    $g = $gap($point);
                    if ($g !== null && $g < 1e-3) {
                        return false;
                    }
                }
                return true;
        }
        return false;
    }
}
