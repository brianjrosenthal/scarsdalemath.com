<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/HardAlgebra2Checks.php';

/**
 * Unit 8 of "Hard Algebra II" (HardAlgebra2Circular). The unit works with
 * exact values kept as fractions and roots; here everything is worked out
 * again in decimals with PHP's own sin and cos, from what is on the page:
 * triangles are built from their sides, an angle is found from a function
 * and a quadrant by trying the four places it could be, graphs are sampled,
 * and an equation's solutions are found by trying every quarter of a degree.
 */
final class HardAlgebra2CircularTest extends TestCase
{
    use HardAlgebra2Checks;

    private const ROMAN = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];

    /** A function at an angle in radians; null where it is undefined. */
    private function trig(string $fn, float $t): ?float
    {
        [$s, $c] = [sin($t), cos($t)];
        $zero = static fn(float $v): bool => abs($v) < 1e-9;
        switch ($fn) {
            case 'sin':
                return $s;
            case 'cos':
                return $c;
            case 'tan':
                return $zero($c) ? null : $s / $c;
            case 'cot':
                return $zero($s) ? null : $c / $s;
            case 'sec':
                return $zero($c) ? null : 1 / $c;
            case 'csc':
                return $zero($s) ? null : 1 / $s;
        }
        $this->fail("no function called $fn");
    }

    /** An angle as it is written ("210°", "−7π/6", "3"), in radians. */
    private function angle(string $text): float
    {
        $degrees = str_ends_with($text, '°');
        $value = $this->ev($degrees ? substr($text, 0, -strlen('°')) : $text);
        $this->assertNotNull($value, "cannot read the angle '$text'");
        return $degrees ? deg2rad($value) : $value;
    }

    /** An answer as it is written, as a number; null for "undefined". */
    private function number(string $text): ?float
    {
        if ($text === 'undefined') {
            return null;
        }
        $value = $this->ev($text);
        $this->assertNotNull($value, "cannot read '$text'");
        return $value;
    }

    private function same(?float $a, ?float $b): bool
    {
        return $a === null || $b === null ? $a === $b : abs($a - $b) < 1e-9 * max(1.0, abs($a));
    }

    /** Of the answers offered, only the marked one is worth $value (null: undefined). */
    private function onlyTheMarkedIs(array $p, ?float $value): void
    {
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->number($c), $value));
    }

    /** The answer, typed or chosen, is $value. */
    private function answerIs(array $p, ?float $value): void
    {
        if (isset($p['choices'])) {
            $this->onlyTheMarkedIs($p, $value);
        } else {
            $this->assertNotNull($value, $p['prompt']);
            $this->typedIs($p, $value);
        }
    }

    /** The acute angle at which a function has a (positive) value. */
    private function acute(string $fn, float $size): float
    {
        return ['sin' => fn() => asin($size), 'cos' => fn() => acos($size), 'tan' => fn() => atan($size), 'csc' => fn() => asin(1 / $size), 'sec' => fn() => acos(1 / $size), 'cot' => fn() => atan(1 / $size)][$fn]();
    }

    /** Every angle on one turn at which $fn is $value and which is where 'quadrant' or 'sign' in $g says. @return float[] */
    private function anglesWith(string $fn, float $value, array $g): array
    {
        $alpha = $this->acute($fn, abs($value));
        $found = [];
        foreach ([1 => $alpha, 2 => M_PI - $alpha, 3 => M_PI + $alpha, 4 => 2 * M_PI - $alpha] as $quadrant => $theta) {
            if (!$this->same($this->trig($fn, $theta), $value) || (isset($g['quadrant']) && $g['quadrant'] !== $quadrant)) {
                continue;
            }
            if (isset($g['sign']) && ((float)$this->trig($g['sign'][0], $theta) > 0) !== ($g['sign'][1] === '>')) {
                continue;
            }
            $found[] = $theta;
        }
        return $found;
    }

    /** "from θ = value and (a quadrant, or a sign). Find ask θ.": the one angle it can be, and the answer from it. */
    private function checkFromOneFunction(array $p): void
    {
        $g = $p['given'];
        $value = (float)$this->ev($g['value']);
        $this->assertStringContainsString("{$g['from']} θ = {$g['value']} and ", $p['prompt']);
        if (isset($g['quadrant'])) {
            $this->assertStringContainsString('θ is in quadrant ' . self::ROMAN[$g['quadrant']] . '.', $p['prompt']);
        } else {
            $this->assertStringContainsString("{$g['sign'][0]} θ {$g['sign'][1]} 0.", $p['prompt']);
        }
        $this->assertStringContainsString("Find {$g['ask']} θ.", $p['prompt']);
        $found = $this->anglesWith($g['from'], $value, $g);
        $this->assertCount(1, $found, 'exactly one angle fits: ' . $p['prompt']);
        $this->answerIs($p, $this->trig($g['ask'], $found[0]));
    }

    /** "from θ = value. Find square²θ.": the same at every angle it can be. */
    private function checkSquare(array $p): void
    {
        $g = $p['given'];
        $this->assertStringContainsString("{$g['from']} θ = {$g['value']}. Find {$g['square']}²θ.", $p['prompt']);
        $found = $this->anglesWith($g['from'], (float)$this->ev($g['value']), []);
        $this->assertCount(2, $found, $p['prompt']);
        foreach ($found as $theta) {
            $this->typedIs($p, (float)$this->trig($g['square'], $theta) ** 2);
        }
    }

    /** Which of the statements "sin θ = 5/4" offered cannot be: only the marked one. */
    private function checkImpossible(array $p): void
    {
        $this->onlyTheMarkedOne($p, function (string $c): bool {
            $this->assertSame(1, preg_match('/^(sin|cos|tan|sec|csc|cot) θ = (.+)$/u', $c, $m), $c);
            $value = abs((float)$this->number($m[2]));
            return ['sin' => $value > 1, 'cos' => $value > 1, 'sec' => $value < 1, 'csc' => $value < 1, 'tan' => false, 'cot' => false][$m[1]];
        });
    }

    /** "For which angle is fn undefined?": only at the marked one. */
    private function checkUndefinedAt(array $p, string $fn): void
    {
        $this->assertStringContainsString("is $fn θ undefined", $p['prompt']);
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->trig($fn, $this->angle($c)) === null);
    }

    /** "(a, b)" as two numbers. */
    private function point(string $text): array
    {
        $this->assertSame(1, preg_match('/^\((.+), (.+)\)$/u', $text, $m), $text);
        return [(float)$this->number($m[1]), (float)$this->number($m[2])];
    }

    private function checkPoint(array $p): void
    {
        $t = $p['given']['t'];
        $this->assertMatchesRegularExpression('/(t = | angle of )' . preg_quote($t, '/') . '( |$)/u', $p['prompt']);
        $theta = $this->angle($t);
        $this->onlyTheMarkedOne($p, function (string $c) use ($theta): bool {
            [$x, $y] = $this->point($c);
            return abs($x - cos($theta)) < 1e-9 && abs($y - sin($theta)) < 1e-9;
        });
    }

    // ---- equations ------------------------------------------------------------------------

    /** The solutions on one turn, in degrees, of an equation written as on the page, found by trying every quarter of a degree. @return float[] */
    private function solutionsOnOneTurn(string $equation, int $from = 0, int $to = 1440): array
    {
        $sides = explode(' = ', $equation);
        $this->assertCount(2, $sides, $equation);
        [$left, $right] = array_map(static fn(string $s): string => (string)preg_replace('/(sin|cos|tan)²/u', '$1^2', $s), $sides);
        $found = [];
        for ($i = $from; $i < $to; $i++) {
            $t = deg2rad($i / 4);
            [$l, $r] = [$this->ev($left, ['theta' => $t, 'x' => $t]), $this->ev($right, ['theta' => $t, 'x' => $t])];
            if ($l !== null && $r !== null && abs($l - $r) < 1e-9) {
                $found[] = $i / 4;
            }
        }
        // The sides can be read: they have a value somewhere.
        $this->assertNotNull($this->ev($left, ['theta' => 0.3, 'x' => 0.3]), "cannot read '$left'");
        $this->assertNotNull($this->ev($right, ['theta' => 0.3, 'x' => 0.3]), "cannot read '$right'");
        return $found;
    }

    /** The angles in "θ = 30° or θ = 150°" or "x = π/6 or x = 5π/6", in degrees, which must be smallest first. @return float[] */
    private function listedAngles(string $text, string $unit): array
    {
        if ($text === 'no solution') {
            return [];
        }
        $angles = [];
        foreach (explode(' or ', $text) as $part) {
            $this->assertSame(1, preg_match($unit === 'degrees' ? '/^θ = (\d+°)$/u' : '/^x = ([^°]+)$/u', $part, $m), "cannot read the solutions '$text'");
            $angles[] = rad2deg($this->angle($m[1]));
        }
        for ($i = 1; $i < count($angles); $i++) {
            $this->assertGreaterThan($angles[$i - 1], $angles[$i], "smallest first: $text");
        }
        return $angles;
    }

    /**
     * Every angle, in degrees, that families written as "x = π/6 + 2πk or x = 5π/6 + 2πk" or "θ = 45° + 180°k" give for k from −$reach to $reach.
     * @return float[]
     */
    private function generalAngles(string $text, string $unit, int $reach): array
    {
        $angles = [];
        foreach (explode(' or ', $text) as $part) {
            $this->assertSame(1, preg_match($unit === 'degrees' ? '/^θ = (.*°k)$/u' : '/^x = ([^°]*πk[^°]*)$/u', $part, $m), "cannot read the general solution '$text'");
            foreach (range(-$reach, $reach) as $k) {
                $value = $this->ev(str_replace('°', '', $m[1]), ['k' => (float)$k]);
                $this->assertNotNull($value, "cannot read '$m[1]'");
                $angles[] = $unit === 'degrees' ? $value : rad2deg($value);
            }
        }
        return $angles;
    }

    /** ALL solutions: every angle the marked answer lists is a solution, every solution over three turns is listed, and each other answer fails one of the two. */
    private function checkGeneralSolution(array $p): void
    {
        $g = $p['given'];
        $this->assertStringContainsString('Find ALL solutions (k stands for every integer): ' . $g['equation'], $p['prompt']);
        $this->assertStringContainsString($g['unit'] === 'degrees' ? 'θ' : 'x', $g['equation']);
        $found = $this->solutionsOnOneTurn($g['equation'], -1440, 2880);
        $this->assertNotSame([], $found, $p['prompt']);
        $sides = array_map(static fn(string $s): string => (string)preg_replace('/(sin|cos|tan)²/u', '$1^2', $s), explode(' = ', $g['equation']));
        $solves = function (float $degrees) use ($sides): bool {
            $t = deg2rad($degrees);
            [$l, $r] = [$this->ev($sides[0], ['theta' => $t, 'x' => $t]), $this->ev($sides[1], ['theta' => $t, 'x' => $t])];
            return $l !== null && $r !== null && abs($l - $r) < 1e-9;
        };
        $this->onlyTheMarkedOne($p, function (string $c) use ($g, $found, $solves): bool {
            foreach ($this->generalAngles($c, $g['unit'], 3) as $angle) {
                if (!$solves($angle)) {
                    return false;
                }
            }
            $listed = $this->generalAngles($c, $g['unit'], 40);
            foreach ($found as $solution) {
                if (min(array_map(static fn(float $a): float => abs($a - $solution), $listed)) > 1e-6) {
                    return false;
                }
            }
            return true;
        });
    }

    private function checkEquation(array $p): void
    {
        $g = $p['given'];
        if (isset($g['families'])) {
            // How many different angles of one turn the families hold.
            $this->assertStringContainsString("given by {$g['families']}, where k", $p['prompt']);
            $this->assertStringContainsString($g['unit'] === 'degrees' ? '0° ≤ θ < 360°' : '0 ≤ x < 2π', $p['prompt']);
            $onTurn = array_unique(array_map(static fn(float $a): string => sprintf('%.6f', $a), array_filter($this->generalAngles($g['families'], $g['unit'], 40), static fn(float $a): bool => $a > -1e-9 && $a < 360 - 1e-9)));
            $this->typedIs($p, (float)count($onTurn));
            return;
        }
        if (isset($g['general'])) {
            $this->checkGeneralSolution($p);
            return;
        }
        $this->assertStringContainsString($g['unit'] === 'degrees' ? '0° ≤ θ < 360°' : '0 ≤ x < 2π', $p['prompt']);
        $this->assertStringContainsString($g['equation'], $p['prompt']);
        $this->assertStringContainsString($g['unit'] === 'degrees' ? 'θ' : 'x', $g['equation']);
        $found = $this->solutionsOnOneTurn($g['equation']);
        if (!isset($p['choices'])) {
            $this->typedIs($p, (float)count($found));
            return;
        }
        $this->onlyTheMarkedOne($p, function (string $c) use ($g, $found): bool {
            $said = $this->listedAngles($c, $g['unit']);
            if (count($said) !== count($found)) {
                return false;
            }
            foreach ($said as $i => $angle) {
                if (abs($angle - $found[$i]) > 1e-6) {
                    return false;
                }
            }
            return true;
        });
    }

    // ---- graphs ---------------------------------------------------------------------------

    /** @return callable(float):float */
    private function curve(string $expr): callable
    {
        $this->assertNotNull($this->ev($expr, ['x' => 0.3]), "cannot read '$expr'");
        return fn(float $x): float => (float)$this->ev($expr, ['x' => $x]);
    }

    private function isPeriod(callable $f, float $p): bool
    {
        foreach ([-1.3, 0.13, 0.71, 1.9, 2.47, 4.05] as $x) {
            if (abs($f($x + $p) - $f($x)) > 1e-9) {
                return false;
            }
        }
        return true;
    }

    /** Whether p is a period and no half, third, ... eighth of it is. */
    private function isLeastPeriod(callable $f, float $p): bool
    {
        if ($p <= 0 || !$this->isPeriod($f, $p)) {
            return false;
        }
        for ($n = 2; $n <= 8; $n++) {
            if ($this->isPeriod($f, $p / $n)) {
                return false;
            }
        }
        return true;
    }

    /** The lowest and the highest value of a wave, sampled where its key points are. */
    private function lowAndHigh(callable $f, string $expr): array
    {
        $step = str_contains($expr, 'π') ? 1 / 120 : M_PI / 120;
        $values = [];
        for ($i = 0; $i <= 960; $i++) {
            $values[] = $f($i * $step);
        }
        return [min($values), max($values)];
    }

    private function checkGraph(array $p): void
    {
        $g = $p['given'];
        if (isset($g['describe'])) {
            $d = $g['describe'];
            $this->assertStringContainsString("amplitude {$d['amplitude']} and period {$d['period']},", $p['prompt']);
            $this->assertStringContainsString(['max' => 'at its maximum', 'min' => 'at its minimum', 'up' => 'going up', 'down' => 'going down'][$d['start']], $p['prompt']);
            $period = (float)$this->ev($d['period']);
            $this->onlyTheMarkedOne($p, function (string $c) use ($d, $period): bool {
                $this->assertStringStartsWith('y = ', $c);
                $f = $this->curve(substr($c, 4));
                [$low, $high] = $this->lowAndHigh($f, $c);
                $starts = ['max' => abs($f(0.0) - $high) < 1e-9, 'min' => abs($f(0.0) - $low) < 1e-9, 'up' => abs($f(0.0)) < 1e-9 && $f(1e-3) > 0, 'down' => abs($f(0.0)) < 1e-9 && $f(1e-3) < 0][$d['start']];
                return abs(($high - $low) / 2 - $d['amplitude']) < 1e-9 && abs($high + $low) < 1e-9 && $this->isLeastPeriod($f, $period) && $starts;
            });
            return;
        }
        $expr = $g['expr'];
        $this->assertStringContainsString("y = $expr", $p['prompt']);
        $f = $this->curve($expr);
        [$low, $high] = $this->lowAndHigh($f, $expr);
        $answer = isset($p['expect']) ? (float)$p['expect']['value'] : 0.0;
        switch ($g['ask']) {
            case 'amplitude':
                $this->typedIs($p, ($high - $low) / 2);
                break;
            case 'maximum':
                $this->assertStringContainsString('maximum value', $p['prompt']);
                $this->typedIs($p, $high);
                break;
            case 'minimum':
                $this->assertStringContainsString('minimum value', $p['prompt']);
                $this->typedIs($p, $low);
                break;
            case 'period':
                $this->assertTrue($this->isLeastPeriod($f, $answer), $p['prompt']);
                $this->typedIs($p, $answer);
                break;
            case 'period in degrees':
                $this->assertTrue($this->isLeastPeriod(static fn(float $x): float => $f(deg2rad($x)), $answer), $p['prompt']);
                $this->typedIs($p, $answer);
                break;
            case 'cycles':
                $this->assertStringContainsString("between x = 0 and x = {$g['length']}?", $p['prompt']);
                $this->assertGreaterThan(0.5, $answer);
                $this->assertTrue($this->isLeastPeriod($f, (float)$this->ev($g['length']) / $answer), $p['prompt']);
                $this->typedIs($p, round($answer));
                break;
            case 'quarter':
                $this->assertTrue($this->isLeastPeriod($f, 4 * $answer), $p['prompt']);
                foreach ([0, 1, 2, 3, 4] as $i) {
                    $y = $f($i * $answer);
                    $this->assertTrue(abs($y) < 1e-9 || abs($y - $high) < 1e-9 || abs($y - $low) < 1e-9, 'a key point every quarter: ' . $p['prompt']);
                }
                $this->typedIs($p, $answer);
                break;
            case 'first maximum':
            case 'first minimum':
                $this->assertStringContainsString(substr($g['ask'], 6) . ' value', $p['prompt']);
                $top = $g['ask'] === 'first maximum' ? $high : $low;
                $this->assertGreaterThan(0, $answer);
                $this->assertEqualsWithDelta($top, $f($answer), 1e-9, $p['prompt']);
                for ($i = 1; $i < 240; $i++) {
                    $this->assertGreaterThan(1e-7, abs($f($answer * $i / 240) - $top), 'no earlier one: ' . $p['prompt']);
                }
                $this->typedIs($p, $answer);
                break;
            case 'zeros':
                $period = (float)$this->ev($g['end']);
                $this->assertStringContainsString("with 0 ≤ x < {$g['end']}.", $p['prompt']);
                $this->assertTrue($this->isLeastPeriod($f, $period), $p['prompt']);
                $zeros = [];
                for ($i = 0; $i < 48; $i++) {
                    if (abs($f($i * $period / 48)) < 1e-9) {
                        $zeros[] = $i * $period / 48;
                    }
                }
                $this->onlyTheMarkedOne($p, function (string $c) use ($zeros): bool {
                    $said = $this->listed($c);
                    if (count($said) !== count($zeros)) {
                        return false;
                    }
                    foreach ($said as $i => $x) {
                        if (abs($x - $zeros[$i]) > 1e-9) {
                            return false;
                        }
                    }
                    return true;
                });
                break;
            case 'tan period':
                $this->assertStringContainsString('tan', $expr);
                $this->assertTrue($this->isLeastPeriod($f, $answer), $p['prompt']);
                $this->typedIs($p, $answer);
                break;
            case 'tan asymptotes':
                // The function blows up on either side of each of the two, and between them it has a value everywhere and only climbs (or only falls).
                $this->onlyTheMarkedOne($p, function (string $c) use ($expr, $f): bool {
                    if (preg_match('/^x = (.+) and x = (.+)$/u', $c, $m) !== 1) {
                        $this->assertSame('It has no vertical asymptotes', $c);
                        return false;
                    }
                    [$left, $right] = [(float)$this->number($m[1]), (float)$this->number($m[2])];
                    foreach ([$left, $right] as $x) {
                        [$before, $after] = [$f($x - 1e-6), $f($x + 1e-6)];
                        if (abs($before) < 1e4 || abs($after) < 1e4 || ($before > 0) === ($after > 0)) {
                            return false;
                        }
                    }
                    if (!($left < 0 && $right > 0)) {
                        return false;
                    }
                    $values = [];
                    for ($i = 1; $i < 200; $i++) {
                        $y = $this->ev($expr, ['x' => $left + ($right - $left) * $i / 200]);
                        if ($y === null) {
                            return false;
                        }
                        $values[] = $y;
                    }
                    for ($i = 2; $i < count($values); $i++) {
                        if (($values[$i] > $values[$i - 1]) !== ($values[1] > $values[0])) {
                            return false;
                        }
                    }
                    return true;
                });
                break;
            case 'tan zero':
                $this->assertGreaterThan(0, $answer);
                $this->assertEqualsWithDelta(0.0, $f($answer), 1e-9, $p['prompt']);
                for ($i = 1; $i < 240; $i++) {
                    $y = $this->ev($expr, ['x' => $answer * $i / 240]);
                    $this->assertTrue($y === null || abs($y) > 1e-7, 'no earlier zero: ' . $p['prompt']);
                }
                $this->typedIs($p, $answer);
                break;
            case 'tan amplitude':
                $this->assertStringContainsString('tan', $expr);
                $this->assertStringContainsString('amplitude', $p['prompt']);
                $largest = 0.0;
                for ($i = 0; $i < 9000; $i++) {
                    $largest = max($largest, abs((float)$this->ev($expr, ['x' => $i * 0.00173])));
                }
                $this->assertGreaterThan(25, $largest, 'unbounded: ' . $p['prompt']);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => str_starts_with($c, 'It has none'));
                break;
            case 'value':
                $this->assertStringContainsString("when x = {$g['x']}.", $p['prompt']);
                $this->typedIs($p, $f((float)$this->ev($g['x'])));
                break;
            default:
                $this->fail('a kind of graph question that is not checked: ' . $g['ask']);
        }
    }

    // ---- the levels -----------------------------------------------------------------------

    public function testRightTriangleTrigonometry(): void
    {
        $kinds = $this->each('right_triangle_trig', function (array $p): void {
            $g = $p['given'];
            if (isset($g['sides'])) {
                // Build the triangle: C at the corner, A along one leg and B along the other.
                $s = $g['sides'];
                foreach ($s as $name => $length) {
                    $this->assertStringContainsString("$name = $length", $p['prompt']);
                }
                $ac = $s['AC'] ?? sqrt($s['AB'] ** 2 - $s['BC'] ** 2);
                $bc = $s['BC'] ?? sqrt($s['AB'] ** 2 - $s['AC'] ** 2);
                $angle = $g['angle'] === 'A' ? atan2($bc, $ac) : atan2($ac, $bc);
                $this->assertStringContainsString("Find {$g['fn']} {$g['angle']}.", $p['prompt']);
                $this->answerIs($p, $this->trig($g['fn'], $angle));
            } elseif (isset($g['cofunction'])) {
                [$fn, $d, $co] = $g['cofunction'];
                $this->assertStringContainsString("$fn {$d}° = $co x°", $p['prompt']);
                $fits = array_values(array_filter(range(1, 89), fn(int $x): bool => $this->same($this->trig($fn, deg2rad($d)), $this->trig($co, deg2rad($x)))));
                $this->assertCount(1, $fits, $p['prompt']);
                $this->typedIs($p, (float)$fits[0]);
            } elseif (isset($g['special'])) {
                $a = deg2rad($g['special']);
                $sides = ['opposite' => sin($a), 'adjacent' => cos($a), 'hypotenuse' => 1.0];
                $this->assertStringContainsString("acute angle of {$g['special']}°", $p['prompt']);
                $this->assertStringContainsString("is {$g['length']} long", $p['prompt']);
                $words = ['opposite' => 'leg opposite that angle', 'adjacent' => 'leg next to that angle', 'hypotenuse' => 'hypotenuse'];
                $this->assertMatchesRegularExpression('/°\. The ' . $words[$g['have']] . ' is .* How long is the ' . $words[$g['ask']] . '\?/ui', $p['prompt']);
                $this->typedIs($p, $g['length'] * $sides[$g['ask']] / $sides[$g['have']]);
            } elseif (isset($g['scene'])) {
                // The answer makes a right triangle with the angle that the page says.
                $this->assertStringContainsString("{$g['angle']}°", $p['prompt']);
                $this->assertMatchesRegularExpression("/\\b{$g['length']} m\\b/u", $p['prompt']);
                $this->assertStringContainsString($g['scene'], $p['prompt']);
                $answer = (float)$p['expect']['value'];
                $k = (float)$g['length'];
                $angle = ['tower' => atan2($answer, $k), 'lighthouse' => atan2($answer, $k), 'kite' => asin($answer / $k), 'cliff' => atan2($k, $answer), 'ladder' => acos($k / $answer)][$g['scene']];
                $this->assertEqualsWithDelta((float)$g['angle'], rad2deg($angle), 1e-9, $p['prompt']);
                $this->typedIs($p, $answer);
            } elseif (isset($g['side'])) {
                [$n, $d] = $g['value'];
                $this->assertStringContainsString("{$g['from']} A = $n/$d and {$g['have'][0]} = {$g['have'][1]}. Find {$g['side']}.", $p['prompt']);
                $a = $this->acute($g['from'], $n / $d);
                $sides = ['BC' => sin($a), 'AC' => cos($a), 'AB' => 1.0];
                $this->typedIs($p, $g['have'][1] * $sides[$g['side']] / $sides[$g['have'][0]]);
            } else {
                [$n, $d] = $g['value'];
                $this->assertStringContainsString("{$g['from']} A = $n/$d. Find {$g['ask']} {$g['of']}.", $p['prompt']);
                $a = $this->acute($g['from'], $n / $d);
                $this->typedIs($p, (float)$this->trig($g['ask'], $g['of'] === 'A' ? $a : M_PI / 2 - $a));
            }
        });
        $this->assertGreaterThanOrEqual(11, count($kinds), implode(', ', $kinds));
    }

    public function testAnglesInStandardPosition(): void
    {
        $kinds = $this->each('angles', function (array $p): void {
            $g = $p['given'];
            $sameSide = fn(float $a, float $b): bool => abs(cos($a) - cos($b)) < 1e-9 && abs(sin($a) - sin($b)) < 1e-9;
            if (isset($g['angle']) && isset($p['choices'])) {
                $this->assertStringContainsString("An angle of {$g['angle']} ", $p['prompt']);
                [$s, $c] = [sin($this->angle($g['angle'])), cos($this->angle($g['angle']))];
                $where = abs($s) < 1e-9 || abs($c) < 1e-9 ? 'On an axis: it is in no quadrant' : 'Quadrant ' . ($c > 0 ? ($s > 0 ? 'I' : 'IV') : ($s > 0 ? 'II' : 'III'));
                $this->assertSame($where, $this->marked($p), $p['prompt']);
                $this->assertCount(5, array_unique($p['choices']));
            } elseif (isset($g['angle'])) {
                $this->assertStringContainsString("coterminal with {$g['angle']}?", $p['prompt']);
                $fits = array_values(array_filter(range(0, 23), fn(int $j): bool => $sameSide($j * M_PI / 12, $this->angle($g['angle']))));
                $this->assertCount(1, $fits, $p['prompt']);
                $this->typedIs($p, $fits[0] * M_PI / 12);
            } elseif (isset($g['coterminal'])) {
                $this->assertStringContainsString('coterminal with ' . str_replace('-', '−', (string)$g['coterminal']) . '°?', $p['prompt']);
                $this->assertStringContainsString($g['from'] === 0 ? 'from 0° to 360°' : 'between −360° and 0°', $p['prompt']);
                $fits = array_values(array_filter(range($g['from'] + ($g['from'] === 0 ? 0 : 1), $g['from'] + 359), fn(int $k): bool => $sameSide(deg2rad($k), deg2rad($g['coterminal']))));
                $this->assertCount(1, $fits, $p['prompt']);
                $this->typedIs($p, (float)$fits[0]);
            } elseif (isset($g['coterminalWith'])) {
                $this->assertStringContainsString("coterminal with {$g['coterminalWith']}?", $p['prompt']);
                $this->assertNotSame($g['coterminalWith'], $this->marked($p));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $sameSide($this->angle($c), $this->angle($g['coterminalWith'])));
            } elseif (isset($g['reference'])) {
                $this->assertStringContainsString("reference angle of {$g['reference']}?", $p['prompt']);
                $theta = $this->angle($g['reference']);
                $reference = min(array_map(static fn(int $k): float => abs($theta - $k * M_PI), range(-30, 30)));
                $this->assertLessThan(M_PI / 2, $reference);
                $this->typedIs($p, str_ends_with($g['reference'], '°') ? round(rad2deg($reference), 9) : $reference);
            } elseif (isset($g['quadrantal'])) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs(sin($this->angle($c)) * cos($this->angle($c))) < 1e-9);
            } else {
                // Every angle coterminal with the base, and no other: the same numbers near the base as base + (a full turn)k.
                $this->assertStringContainsString("coterminal with {$g['base']},", $p['prompt']);
                $plain = static fn(string $s): string => str_replace('°', '', $s);
                $base = (float)$this->ev($plain($g['base']));
                $turn = (float)$this->ev((string)$g['turn']);
                $near = static function (array $values) use ($base, $turn): array {
                    $values = array_values(array_unique(array_map(static fn(float $v): string => sprintf('%.6f', $v), array_filter($values, static fn(float $v): bool => abs($v - $base) < 2.6 * $turn))));
                    sort($values);
                    return $values;
                };
                $all = $near(array_map(static fn(int $k): float => $base + $turn * $k, range(-3, 3)));
                $this->assertCount(5, $all);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $near(array_map(fn(int $k): float => (float)$this->ev($plain($c), ['k' => (float)$k]), range(-40, 40))) === $all);
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testRadiansArcLengthAndTheWrappingFunction(): void
    {
        $kinds = $this->each('radians', function (array $p): void {
            $g = $p['given'];
            $minus = static fn($n): string => str_replace('-', '−', (string)$n);
            if (isset($g['t'])) {
                $this->checkPoint($p);
            } elseif (isset($g['turns'])) {
                $this->assertStringContainsString("radius {$g['radius']} cm", $p['prompt']);
                $this->assertStringContainsString("through {$g['words']}.", $p['prompt']);
                $said = ['2 full turns' => 2, '3 full turns' => 3, '5 full turns' => 5, 'half a turn' => 0.5, 'one and a half turns' => 1.5, 'a quarter of a turn' => 0.25, 'three quarters of a turn' => 0.75, 'two and a half turns' => 2.5][$g['words']];
                $this->assertEqualsWithDelta($said, $g['turns'][0] / $g['turns'][1], 1e-12);
                $this->typedIs($p, $said * 2 * M_PI * $g['radius']);
            } elseif (isset($g['minutes'])) {
                $this->assertStringContainsString("is {$g['radius']} cm long", $p['prompt']);
                $this->assertStringContainsString("in {$g['minutes']} minutes", $p['prompt']);
                $this->typedIs($p, $g['minutes'] / 60 * 2 * M_PI * $g['radius']);
            } elseif (isset($g['radius'], $g['arc'])) {
                $this->assertStringContainsString("length {$g['arc']} lies on a circle of radius {$g['radius']}.", $p['prompt']);
                $theta = (float)$this->ev($g['arc']) / $g['radius'];
                $this->assertSame(isset($g['in']), str_contains($p['prompt'], 'degrees'));
                $this->typedIs($p, isset($g['in']) ? round($theta / (2 * M_PI) * 360, 9) : $theta);
            } elseif (isset($g['radius'], $g['radians'])) {
                $this->assertStringContainsString("radius {$g['radius']}.", $p['prompt']);
                $this->assertStringContainsString("angle of {$g['radians']} radians?", $p['prompt']);
                $this->typedIs($p, (float)$this->ev($g['radians']) / (2 * M_PI) * 2 * M_PI * $g['radius']);
            } elseif (isset($g['radius'], $g['degrees'])) {
                // That fraction of the whole circumference.
                $this->assertMatchesRegularExpression("/(radius {$g['radius']}\\.|{$g['radius']} cm long)/u", $p['prompt']);
                $this->assertStringContainsString("angle of {$g['degrees']}°", $p['prompt']);
                $this->answerIs($p, $g['degrees'] / 360 * 2 * M_PI * $g['radius']);
            } elseif (isset($g['arc'])) {
                $this->assertStringContainsString("angle of {$g['radians']} radians cuts off an arc of length {$g['arc']}.", $p['prompt']);
                $this->typedIs($p, (float)$this->ev($g['arc']) / (float)$this->ev($g['radians']));
            } elseif (isset($g['degrees'])) {
                $this->assertStringContainsString($minus($g['degrees']) . '°', $p['prompt']);
                $this->assertStringContainsString('radians', $p['prompt']);
                $this->answerIs($p, $g['degrees'] / 360 * 2 * M_PI);
            } else {
                $this->assertStringContainsString("{$g['radians']} radians", $p['prompt']);
                $this->assertStringContainsString('degrees', $p['prompt']);
                $this->answerIs($p, round((float)$this->ev($g['radians']) / (2 * M_PI) * 360, 9));
            }
        });
        $this->assertGreaterThanOrEqual(13, count($kinds), implode(', ', $kinds));
    }

    public function testExactValuesOnTheUnitCircle(): void
    {
        $kinds = $this->each('unit_circle', function (array $p): void {
            $g = $p['given'];
            $written = static fn(string $fn, string $angle): string => preg_match('/^−|\//u', $angle) === 1 ? "$fn($angle)" : "$fn $angle";
            if (isset($g['t'])) {
                $this->checkPoint($p);
            } elseif (isset($g['factors'])) {
                [[$f1, $a1], [$f2, $a2]] = $g['factors'];
                $this->assertStringContainsString($written($f1, $a1) . " {$g['op']} " . $written($f2, $a2) . '.', $p['prompt']);
                [$v1, $v2] = [(float)$this->trig($f1, $this->angle($a1)), (float)$this->trig($f2, $this->angle($a2))];
                $this->typedIs($p, ['·' => $v1 * $v2, '+' => $v1 + $v2, '−' => $v1 - $v2][$g['op']]);
            } elseif (isset($g['value'])) {
                // Which angles on one turn have that value: every multiple of 15° is tried.
                $radians = str_contains($p['prompt'], 'from 0 to 2π');
                $this->assertTrue($radians || str_contains($p['prompt'], 'from 0° to 360°'));
                $this->assertStringContainsString("have {$g['fn']} θ = {$g['value']}?", $p['prompt']);
                $value = $this->number($g['value']);
                $fits = array_values(array_filter(range(0, 345, 15), fn(int $d): bool => $this->same($this->trig($g['fn'], deg2rad($d)), $value)));
                $this->assertNotSame([], $fits);
                $this->onlyTheMarkedOne($p, function (string $c) use ($fits, $radians): bool {
                    $said = array_map(function (string $a) use ($radians): int {
                        $this->assertSame(!$radians, str_ends_with($a, '°'), $a);
                        return (int)round(rad2deg($this->angle($a)));
                    }, explode(' and ', (string)preg_replace('/ only$/', '', $c)));
                    return $said === $fits;
                });
            } else {
                $this->assertStringContainsString($written($g['fn'], $g['angle']), $p['prompt']);
                $value = $this->trig($g['fn'], $this->angle($g['angle']));
                if (isset($p['choices']) && preg_match('/^−?(sin|cos|tan) \d+°$/u', $p['choices'][0]) === 1) {
                    // A function of the reference angle, with a sign.
                    $this->onlyTheMarkedOne($p, function (string $c) use ($value): bool {
                        $this->assertSame(1, preg_match('/^(−?)(sin|cos|tan) (\d+)°$/u', $c, $m), $c);
                        $this->assertLessThan(90, (int)$m[3]);
                        return $this->same(($m[1] === '' ? 1 : -1) * (float)$this->trig($m[2], deg2rad((int)$m[3])), $value);
                    });
                } else {
                    $this->answerIs($p, $value);
                }
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testOneFunctionFromAnother(): void
    {
        $kinds = $this->each('trig_identity_values', function (array $p): void {
            $g = $p['given'];
            if (isset($g['square'])) {
                $this->checkSquare($p);
            } elseif (isset($g['from'])) {
                $this->checkFromOneFunction($p);
            } elseif (isset($g['sin'])) {
                $this->assertStringContainsString("sin θ = {$g['sin']} and cos θ = {$g['cos']}. Find tan θ.", $p['prompt']);
                [$s, $c] = [(float)$this->ev($g['sin']), (float)$this->ev($g['cos'])];
                $this->assertEqualsWithDelta(1.0, $s * $s + $c * $c, 1e-12, 'there is such an angle: ' . $p['prompt']);
                $this->typedIs($p, (float)$this->trig('tan', atan2($s, $c)));
            } elseif (isset($g['signs'])) {
                $fits = [];
                foreach ([1, 2, 3, 4] as $quadrant) {
                    $theta = deg2rad(90 * $quadrant - 45);
                    $ok = true;
                    foreach ($g['signs'] as [$fn, $sign]) {
                        $this->assertStringContainsString("$fn θ $sign 0", $p['prompt']);
                        $ok = $ok && ((float)$this->trig($fn, $theta) > 0) === ($sign === '>');
                    }
                    if ($ok) {
                        $fits[] = 'Quadrant ' . self::ROMAN[$quadrant];
                    }
                }
                $this->assertSame([$this->marked($p)], $fits, $p['prompt']);
            } elseif (isset($g['fn'])) {
                $this->assertStringContainsString(preg_match('/^−|\//u', $g['angle']) === 1 ? "{$g['fn']}({$g['angle']})" : "{$g['fn']} {$g['angle']}.", $p['prompt']);
                $this->onlyTheMarkedIs($p, $this->trig($g['fn'], $this->angle($g['angle'])));
            } elseif (isset($g['undefined'])) {
                $this->checkUndefinedAt($p, $g['undefined']);
            } else {
                $this->assertTrue($g['impossible']);
                $this->checkImpossible($p);
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testCosecantSecantAndCotangent(): void
    {
        $kinds = $this->each('reciprocal_functions', function (array $p): void {
            $g = $p['given'];
            if (isset($g['equation'])) {
                $this->checkEquation($p);
            } elseif (isset($g['square'])) {
                $this->checkSquare($p);
            } elseif (isset($g['from'])) {
                $this->checkFromOneFunction($p);
            } elseif (isset($g['fn'])) {
                $this->assertStringContainsString(preg_match('/^−|\//u', $g['angle']) === 1 ? "{$g['fn']}({$g['angle']})" : "{$g['fn']} {$g['angle']}.", $p['prompt']);
                $this->onlyTheMarkedIs($p, $this->trig($g['fn'], $this->angle($g['angle'])));
            } elseif (isset($g['undefined'])) {
                $this->checkUndefinedAt($p, $g['undefined']);
            } elseif (isset($g['asymptotes'])) {
                // Where, among the quarter turns from −2π to 2π, the function has no value.
                $this->assertStringContainsString("y = {$g['asymptotes']} x?", $p['prompt']);
                $round = static function (array $values): array {
                    $values = array_values(array_unique(array_map(static fn(float $v): string => sprintf('%.6f', $v), array_filter($values, static fn(float $v): bool => abs($v) < 2 * M_PI + 0.01))));
                    sort($values);
                    return $values;
                };
                $none = $round(array_filter(array_map(static fn(int $j): float => $j * M_PI / 4, range(-8, 8)), fn(float $x): bool => $this->trig($g['asymptotes'], $x) === null));
                $this->assertNotSame([], $none);
                $this->onlyTheMarkedOne($p, function (string $c) use ($none, $round): bool {
                    $this->assertStringStartsWith('x = ', $c);
                    return $round(array_map(fn(int $k): float => (float)$this->ev(substr($c, 4), ['k' => (float)$k]), range(-20, 20))) === $none;
                });
            } elseif (isset($g['period'])) {
                $this->assertStringContainsString("y = {$g['period']} x?", $p['prompt']);
                $f = fn(float $x): float => (float)$this->trig($g['period'], $x);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $c !== 'It is not periodic' && $this->isLeastPeriod($f, (float)$this->number($c)));
            } else {
                $this->assertTrue($g['impossible']);
                $this->checkImpossible($p);
            }
        });
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }

    public function testGraphsOfSineAndCosine(): void
    {
        $kinds = $this->each('trig_graphs', fn(array $p) => $this->checkGraph($p));
        $this->assertGreaterThanOrEqual(17, count($kinds), implode(', ', $kinds));
    }

    public function testInverseTrigonometricFunctions(): void
    {
        $kinds = $this->each('inverse_trig', function (array $p): void {
            $g = $p['given'];
            if (isset($g['expr'])) {
                // MathAnswer's arcsin, arccos and arctan are PHP's asin, acos and atan: the principal values.
                $this->assertStringContainsString("Find {$g['expr']}", str_replace('the exact value of ', '', $p['prompt']));
                $value = $this->ev($g['expr']);
                if (isset($g['in'])) {
                    $this->assertStringContainsString('in degrees', $p['prompt']);
                    $this->typedIs($p, round(rad2deg((float)$value), 9));
                } else {
                    $this->assertStringNotContainsString('degrees', $p['prompt']);
                    if ($value === null) {
                        // Undefined because a tangent (or the like) is, not because it cannot be read.
                        $this->assertSame(1, preg_match('/^(tan|cot|sec|csc)\((.+)\)$/u', $g['expr'], $m), $g['expr']);
                        $this->assertNull($this->trig($m[1], (float)$this->ev($m[2])), $g['expr']);
                    }
                    $this->answerIs($p, $value);
                }
            } elseif (isset($g['range'])) {
                // y is in the range exactly when the function gives y back from its own sine (cosine, tangent).
                $this->assertStringContainsString("y = {$g['range']} x", $p['prompt']);
                $fn = strtolower(substr($g['range'], 3));
                $grid = [-1.0, 1.0, -1.2, 1.2, 0.5];
                foreach (range(-24, 24) as $j) {
                    array_push($grid, $j * M_PI / 12, $j * M_PI / 12 - 1e-4, $j * M_PI / 12 + 1e-4);
                }
                $isPrincipal = function (float $y) use ($fn): bool {
                    $inner = $this->trig($fn, $y);
                    return $inner !== null && abs((float)$this->ev("arc$fn(x)", ['x' => max(-1.0, min(1.0, $inner)) === $inner || $fn === 'tan' ? $inner : 9.0]) - $y) < 1e-7;
                };
                $this->setIs($p, $isPrincipal, $grid, 'y');
            } elseif (isset($g['domain'])) {
                $this->assertStringContainsString("domain of y = {$g['domain']} x?", $p['prompt']);
                $this->setIs($p, fn(float $x): bool => $this->ev(strtolower($g['domain']) . '(x)', ['x' => $x]) !== null, $this->grid([-1, 1, 0, M_PI / 2, -M_PI / 2, M_PI], 6));
            } else {
                $this->assertSame('inverse', $g['undefined']);
                $this->onlyTheMarkedOne($p, function (string $c): bool {
                    $this->assertSame(1, preg_match('/^(Arcsin|Arccos|Arctan)\((.+)\)$/u', $c, $m), $c);
                    $inside = $this->ev($m[2]);
                    $this->assertNotNull($inside, $c);
                    $this->assertSame($m[1] !== 'Arctan' && abs($inside) > 1, $this->ev($c) === null, $c);
                    return $this->ev($c) === null;
                });
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), implode(', ', $kinds));
    }

    public function testTrigonometricEquations(): void
    {
        $kinds = $this->each('trig_equations', fn(array $p) => $this->checkEquation($p));
        $this->assertGreaterThanOrEqual(14, count($kinds), implode(', ', $kinds));
    }
}
