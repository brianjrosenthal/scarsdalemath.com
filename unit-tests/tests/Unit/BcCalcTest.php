<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * "Ad Hoc BC Calculus Review" (BcCalcPuzzles): every problem is worked out
 * again here by brute force from the words on the page. A trig equation is
 * tried at all 720 half-degrees of a turn; a polar point is put on the
 * plane; a curve is sampled; a slope is a difference quotient; an area or a
 * length is a numeric integral. And of the five answers offered, exactly the
 * one marked right must come to that, and none of the others.
 */
final class BcCalcTest extends TestCase
{
    private const TRIES = 400;
    private const TURN = 720;

    private UserContext $eve;
    private UserContext $dean;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        pdo()->prepare('UPDATE users SET grade = 12 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261217);
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    // ---- reading what is on the page ----------------------------------------------

    /** "2√3", "−√2/2", "5", "1/3", "3π/4", "−π", "π/18": its value. */
    private function number(string $text): float
    {
        $text = trim($text);
        $this->assertSame(1, preg_match('/^(−?)(\d*)(?:√(\d+))?(π?)(?:\/(\d+))?$/u', $text, $m), "cannot read the number '$text'");
        $this->assertNotSame('', $m[2] . ($m[3] ?? '') . $m[4], "cannot read the number '$text'");
        $value = ($m[2] === '' ? 1 : (int)$m[2]) * (($m[3] ?? '') === '' ? 1 : sqrt((int)$m[3])) * ($m[4] === 'π' ? M_PI : 1) / (($m[5] ?? '') === '' ? 1 : (int)$m[5]);
        return $m[1] === '−' ? -$value : $value;
    }

    /** An angle in radians as a tick (720 to the turn); it must be a whole one. */
    private function tick(float $radians): int
    {
        $ticks = $radians * 360 / M_PI;
        $this->assertEqualsWithDelta(round($ticks), $ticks, 1e-3, 'a whole number of half-degrees');
        return (((int)round($ticks) % self::TURN) + self::TURN) % self::TURN;
    }

    /** "π/4, 3π/4" as sorted ticks. @return int[] */
    private function listed(string $text): array
    {
        $ticks = array_map(fn(string $a): int => $this->tick($this->number($a)), explode(', ', $text));
        sort($ticks);
        return $ticks;
    }

    /**
     * "θ = π/4 + 2πk or θ = 3π/4 + 2πk" (bases may use arcsin and the like, which $arc gives the value of):
     * every angle it covers in one turn, in radians rounded, sorted. @return float[]
     */
    private function covered(string $text, ?float $arc = null): array
    {
        $found = [];
        foreach (explode(' or ', $text) as $family) {
            $this->assertSame(1, preg_match('/^θ = (?:(.+) \+ )?(\d*)πk(?:\/(\d+))?$/u', $family, $m), "cannot read '$family'");
            $period = ($m[2] === '' ? 1 : (int)$m[2]) * M_PI / (($m[3] ?? '') === '' ? 1 : (int)$m[3]);
            $base = 0.0;
            if ($m[1] !== '') {
                if (preg_match('/^(π − |−)?arc\w+\(.+\)$/u', $m[1], $a) === 1) {
                    $base = ($a[1] ?? '') === 'π − ' ? M_PI - $arc : ((($a[1] ?? '') === '−') ? -$arc : $arc);
                } else {
                    $base = $this->number($m[1]);
                }
            }
            for ($k = -12; $k <= 12; $k++) {
                $angle = fmod(fmod($base + $k * $period, 2 * M_PI) + 2 * M_PI, 2 * M_PI);
                $found[(string)round(abs($angle - 2 * M_PI) < 1e-7 ? 0 : $angle, 6)] = true;
            }
        }
        $angles = array_map('floatval', array_keys($found));
        sort($angles);
        return $angles;
    }

    /** A formula for r in θ as a function: "2 + 2 cos θ", "6 sin 2θ", "√3 cos θ", "4 sec θ", "5/(cos θ + sin θ)", "3". */
    private function curve(string $formula): callable
    {
        $e = str_replace(['−', '√3', '√2'], ['-', 'sqrt(3)', 'sqrt(2)'], trim($formula));
        $e = (string)preg_replace_callback('/(sin|cos|sec|csc) (\d*)θ/u', static fn(array $m): string => $m[1] . '(' . ($m[2] === '' ? '1' : $m[2]) . '*$t)', $e);
        $e = (string)preg_replace('/(\d|\)) (sin|cos|sec|csc)\(/', '$1*$2(', $e);
        $e = strtr($e, ['sec(' => '(1/cos)(', 'csc(' => '(1/sin)(']);
        $e = (string)preg_replace('/\(1\/(cos|sin)\)\(((?:[^()]|\([^()]*\))*)\)/', '(1/$1($2))', $e);
        $this->assertMatchesRegularExpression('/^[0-9+\-*\/(). ?:$t]|sin|cos|sqrt/', $e);
        $this->assertSame('', preg_replace('/sin|cos|sqrt|\$t|[0-9+\-*\/(). ?:]/', '', $e), "cannot read the curve '$formula' (it became '$e')");
        return eval('return static function (float $t): float { return (float)(' . $e . '); };');
    }

    /** The answer a puzzle marks right, as it is shown. */
    private function marked(array $p): string
    {
        return isset($p['choices']) ? $p['choices'][ord($p['answer']) - 65] : $p['answer'];
    }

    /** Of the answers offered, only the marked one passes $isRight. */
    private function onlyTheMarkedOne(array $p, callable $isRight): void
    {
        $this->assertCount(5, $p['choices'], $p['prompt']);
        $this->assertCount(5, array_unique($p['choices']), 'no answer is offered twice: ' . $p['prompt']);
        $this->assertSame(1, $p['tries']);
        foreach ($p['choices'] as $i => $choice) {
            $this->assertSame($i === ord($p['answer']) - 65, (bool)$isRight($choice), $p['prompt'] . ' -> ' . $choice);
        }
    }

    /** Whether a problem is one answered by typing mathematics (and so has no choices). */
    private function isTyped(array $p): bool
    {
        return isset($p['expect']);
    }

    /**
     * A problem answered by typing mathematics: the answer it shows is taken, so is $right (the answer worked out here,
     * written another way), and none of $wrong is. What cannot be read at all is not counted as an answer.
     */
    private function typedIs(array $p, string $right, array $wrong): void
    {
        $this->assertArrayNotHasKey('choices', $p);
        $this->assertStringEndsWith(' typed', $p['kind']);
        $this->assertNotSame([], $p['keys']);
        $this->assertNotSame('', $p['hint']);
        $this->assertTrue(PuzzleGameSkills::isRight($p, $p['show']), 'the answer shown is taken: ' . $p['prompt'] . ' -> ' . $p['show']);
        $this->assertTrue(PuzzleGameSkills::isRight($p, $right), $p['prompt'] . ' -> ' . $right);
        foreach ($wrong as $answer) {
            $this->assertFalse(PuzzleGameSkills::isRight($p, $answer), $p['prompt'] . ' -> ' . $answer);
        }
        $this->assertSame('', PuzzleGameSkills::read($p, 'hello there'));
        $this->assertSame('', PuzzleGameSkills::read($p, ''));
        $this->assertNotSame('', PuzzleGameSkills::read($p, $right));
    }

    /** Angles (radians) to be typed as a list: taken as they are, and not with one missing, one too many or one a little off. */
    private function typedAngles(array $p, array $angles): void
    {
        $write = static fn(array $a): string => implode(', ', array_map(static fn(float $x): string => sprintf('%.10f', $x), $a));
        $wrong = [$write([...$angles, 0.1234]), $write(array_map(static fn(float $x): float => $x + 0.01, $angles)), $write([...array_slice($angles, 1), fmod($angles[0] + 1, 6.2)])];
        if (count($angles) > 1) {
            $wrong[] = $write(array_slice($angles, 1));
        }
        $this->typedIs($p, $write(array_reverse($angles)), $wrong);
    }

    /** The angles of one turn (radians) to be typed as families with k. */
    private function typedFamilies(array $p, array $angles): void
    {
        $write = static fn(array $a, string $period = '2 pi k'): string => implode(', ', array_map(static fn(float $x): string => sprintf('%.10f + %s', $x, $period), $a));
        $wrong = [$write([...$angles, 0.1234]), $write($angles, '4 pi k'), $write(array_map(static fn(float $x): float => $x + 0.01, $angles)), implode(', ', array_map(static fn(float $x): string => sprintf('%.10f', $x), $angles))];
        if (count($angles) > 1) {
            $wrong[] = $write(array_slice($angles, 1));
        }
        // Written two ways: each angle with + 2πk, and each a turn further on with − 2πk.
        $this->typedIs($p, $write($angles), $wrong);
        $this->assertTrue(PuzzleGameSkills::isRight($p, implode(' or ', array_map(static fn(float $x): string => sprintf('θ = %.10f − 2πk', $x + 2 * M_PI), $angles))), $p['prompt']);
    }

    /** One number to be typed. */
    private function typedValue(array $p, float $value): void
    {
        $this->typedIs($p, sprintf('%.10f', $value), [sprintf('%.10f', $value + 0.01), sprintf('%.10f', 2 * $value + 0.53), sprintf('%.10f', $value - 1.37)]);
    }

    /** TRIES problems of a level, each handed to $check with its lines. */
    private function each(string $skill, callable $check): array
    {
        $kinds = [];
        for ($i = 0; $i < self::TRIES; $i++) {
            $p = PuzzleGameSkills::puzzle('bc_' . $skill);
            $kinds[$p['kind']] = true;
            $check($p, explode("\n", $p['prompt']));
        }
        return array_keys($kinds);
    }

    /** The ticks of one turn at which $holds. @return int[] */
    private function solvedAt(callable $holds): array
    {
        return array_values(array_filter(range(0, self::TURN - 1), static fn(int $t): bool => $holds($t * M_PI / 360)));
    }

    /** "sin 2θ = −√3/2" as a test of an angle. */
    private function equation(string $text): callable
    {
        $this->assertSame(1, preg_match('/(sin|cos|tan) (\d*)θ = (\S+)$/u', $text, $m), "cannot read '$text'");
        $value = $this->number($m[3]);
        $times = $m[2] === '' ? 1 : (int)$m[2];
        return static function (float $t) use ($m, $value, $times): bool {
            if ($m[1] === 'tan' && abs(cos($times * $t)) < 1e-9) {
                return false;
            }
            return abs($m[1]($times * $t) - $value) < 1e-9;
        };
    }

    // ---- solving trig equations -----------------------------------------------------

    public function testTrigEquationsAreSolvedByTryingEveryAngle(): void
    {
        $this->assertSame([0, 180, 360, 540], BcCalcPuzzles::covered([[0, 180]]));
        $this->assertSame(['3π/4', '−π/6', '2πk', 'πk/3', '0'], [BcCalcPuzzles::ang(270), BcCalcPuzzles::ang(-60), BcCalcPuzzles::ang(720, true), BcCalcPuzzles::ang(120, true), BcCalcPuzzles::ang(0)]);
        $this->assertEqualsWithDelta(-sqrt(2) / 2, $this->number('−√2/2'), 1e-12);
        $this->assertEqualsWithDelta(3 * M_PI / 4, $this->number('3π/4'), 1e-12);

        foreach (['trig_one_turn', 'trig_negative'] as $skill) {
            $kinds = $this->each($skill, function (array $p, array $l) use ($skill): void {
                if (preg_match('/^In which quadrants are the solutions of (.+)\?$/u', $l[0], $m) === 1) {
                    $quadrants = array_values(array_unique(array_map(static fn(int $t): string => ['I', 'II', 'III', 'IV'][intdiv($t, 180)], $this->solvedAt($this->equation($m[1])))));
                    $this->onlyTheMarkedOne($p, static fn(string $c): bool => $c === implode(' and ', $quadrants));
                    return;
                }
                $truth = $this->solvedAt($this->equation(substr($l[0], strlen('Solve on [0, 2π): '))));
                $this->assertCount(2, $truth, $p['prompt']);
                $this->assertSame($skill === 'trig_negative', str_contains($l[0], '= −'));
                if ($this->isTyped($p)) {
                    $this->typedAngles($p, array_map(static fn(int $t): float => $t * M_PI / 360, $truth));
                    return;
                }
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) === $truth);
            });
            $this->assertGreaterThanOrEqual(3, count($kinds));
        }

        $ticksOf = fn(string $choice): array => array_map(fn(float $a): int => $this->tick($a), $this->covered($choice));
        foreach (['trig_general', 'trig_tangent', 'trig_multiple'] as $skill) {
            $this->each($skill, function (array $p, array $l) use ($ticksOf): void {
                $truth = $this->solvedAt($this->equation($l[0]));
                $this->assertNotSame([], $truth);
                if ($this->isTyped($p)) {
                    $this->typedFamilies($p, array_map(static fn(int $t): float => $t * M_PI / 360, $truth));
                    return;
                }
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $ticksOf($c) === $truth);
            });
        }
        $this->each('trig_count', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/^How many solutions does (.+) have on \[0, (2?)π\)\?$/u', $l[0], $m));
            // On a finer grid than the rest (quarter degrees), since a solution of sin 4θ = √2/2 is at π/16.
            $holds = $this->equation($m[1]);
            $solutions = array_filter(range(0, $m[2] === '2' ? 1439 : 719), static fn(int $q): bool => $holds($q * M_PI / 720));
            $this->assertSame((string)count($solutions), $p['answer'], $p['prompt']);
            $this->assertGreaterThan(0, count($solutions));
        });

        // Every equation that factors, entered here a second time as a function of sin, cos and tan.
        $factoring = [
            '2 sin²θ − sin θ − 1 = 0' => fn($s, $c, $t) => 2 * $s * $s - $s - 1,
            '2 cos²θ − cos θ − 1 = 0' => fn($s, $c, $t) => 2 * $c * $c - $c - 1,
            '2 sin²θ + sin θ − 1 = 0' => fn($s, $c, $t) => 2 * $s * $s + $s - 1,
            '2 cos²θ + cos θ − 1 = 0' => fn($s, $c, $t) => 2 * $c * $c + $c - 1,
            '2 sin²θ − 3 sin θ + 1 = 0' => fn($s, $c, $t) => 2 * $s * $s - 3 * $s + 1,
            '2 cos²θ − 3 cos θ + 1 = 0' => fn($s, $c, $t) => 2 * $c * $c - 3 * $c + 1,
            'sin²θ − sin θ = 0' => fn($s, $c, $t) => $s * $s - $s,
            'cos²θ + cos θ = 0' => fn($s, $c, $t) => $c * $c + $c,
            '2 sin²θ − 1 = 0' => fn($s, $c, $t) => 2 * $s * $s - 1,
            '4 cos²θ − 3 = 0' => fn($s, $c, $t) => 4 * $c * $c - 3,
            '4 sin²θ − 3 = 0' => fn($s, $c, $t) => 4 * $s * $s - 3,
            'tan²θ − 1 = 0' => fn($s, $c, $t) => $t === null ? 1 : $t * $t - 1,
            'tan²θ − 3 = 0' => fn($s, $c, $t) => $t === null ? 1 : $t * $t - 3,
            '3 tan²θ − 1 = 0' => fn($s, $c, $t) => $t === null ? 1 : 3 * $t * $t - 1,
            '2 sin θ cos θ = sin θ' => fn($s, $c, $t) => 2 * $s * $c - $s,
            '2 sin θ cos θ = cos θ' => fn($s, $c, $t) => 2 * $s * $c - $c,
            'sin 2θ = cos θ' => fn($s, $c, $t, $a) => sin(2 * $a) - $c,
            'sin 2θ = sin θ' => fn($s, $c, $t, $a) => sin(2 * $a) - $s,
            'cos 2θ = sin θ' => fn($s, $c, $t, $a) => cos(2 * $a) - $s,
            'cos 2θ = cos θ' => fn($s, $c, $t, $a) => cos(2 * $a) - $c,
            'cos 2θ + cos θ = 0' => fn($s, $c, $t, $a) => cos(2 * $a) + $c,
            '2 cos²θ = 1 − sin θ' => fn($s, $c, $t) => 2 * $c * $c - 1 + $s,
        ];
        $this->assertSame(array_keys($factoring), array_column(BcCalcPuzzles::FACTORING, 0), 'every equation is checked');
        $solve = fn(string $equation): array => $this->solvedAt(static fn(float $a): bool => abs($factoring[$equation](sin($a), cos($a), abs(cos($a)) < 1e-9 ? null : tan($a), $a)) < 1e-9);
        foreach (BcCalcPuzzles::FACTORING as [$equation, $degrees]) {
            $this->assertSame(array_map(static fn(int $d): int => 2 * $d, $degrees), $solve($equation), $equation);
        }
        $kinds = $this->each('trig_factor', function (array $p, array $l) use ($solve): void {
            $truth = $solve($l[1]);
            if ($this->isTyped($p)) {
                $this->typedAngles($p, array_map(static fn(int $t): float => $t * M_PI / 360, $truth));
            } elseif (isset($p['choices'])) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) === $truth);
            } else {
                $this->assertSame((string)count($truth), $p['answer']);
            }
        });
        $this->assertCount(3, $kinds);

        $this->each('trig_inverse', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/: (sin|cos|tan) θ = (\S+)$/u', $l[0], $m));
            $value = $this->number($m[2]);
            $arc = ['sin' => 'asin', 'cos' => 'acos', 'tan' => 'atan'][$m[1]]($value);
            // A fine search for the solutions in one turn: where f(θ) − value changes sign without jumping.
            $truth = [];
            $g = static fn(float $t): float => $m[1]($t) - $value;
            for ($i = 0; $i < 200000; $i++) {
                [$a, $b] = [$i * 2 * M_PI / 200000, ($i + 1) * 2 * M_PI / 200000];
                if ($g($a) * $g($b) <= 0 && abs($g($a) - $g($b)) < 1) {
                    for ($halving = 0; $halving < 60; $halving++) {         // close in on it
                        $mid = ($a + $b) / 2;
                        [$a, $b] = $g($a) * $g($mid) <= 0 ? [$a, $mid] : [$mid, $b];
                    }
                    $truth[] = ($a + $b) / 2;
                }
            }
            $this->assertCount(2, $truth, $p['prompt']);
            if ($this->isTyped($p)) {
                $this->typedFamilies($p, $truth);
                return;
            }
            $this->onlyTheMarkedOne($p, function (string $c) use ($arc, $truth): bool {
                $covered = $this->covered($c, $arc);
                return count($covered) === 2 && abs($covered[0] - $truth[0]) < 1e-4 && abs($covered[1] - $truth[1]) < 1e-4;
            });
        });
    }

    // ---- polar coordinates -----------------------------------------------------------

    /** "(2√3, −2)" or "(4, 2π/3)": its two numbers. @return array{0:float,1:float} */
    private function pair(string $text): array
    {
        $this->assertSame(1, preg_match('/\(([^,()]+), ([^,()]+)\)/u', $text, $m), "cannot read the point '$text'");
        return [$this->number($m[1]), $this->number($m[2])];
    }

    private function same(float $a, float $b): bool
    {
        return abs($a - $b) < 1e-9;
    }

    public function testPolarPointsAreWhereTheyAreSaidToBe(): void
    {
        $kinds = $this->each('polar_to_rect', function (array $p, array $l): void {
            [$r, $theta] = $this->pair($l[0]);
            [$x, $y] = [$r * cos($theta), $r * sin($theta)];
            if (str_contains($l[0], '(x, y)')) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->pair($c)[0], $x) && $this->same($this->pair($c)[1], $y));
            } else {
                $want = str_contains($l[0], 'x-coordinate') ? $x : $y;
                if ($this->isTyped($p)) {
                    $this->typedValue($p, $want);
                    return;
                }
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->number($c), $want));
            }
        });
        $this->assertCount(5, $kinds);

        $this->each('rect_to_polar', function (array $p, array $l): void {
            [$x, $y] = $this->pair($l[0]);
            $this->assertGreaterThan(0.5, hypot($x, $y));
            if ($this->isTyped($p)) {
                if (str_contains($l[0], 'what is r?')) {
                    $this->typedValue($p, hypot($x, $y));
                } else {
                    $this->typedAngles($p, [fmod(atan2($y, $x) + 2 * M_PI, 2 * M_PI)]);
                }
                return;
            }
            if (str_contains($l[0], 'what is r?')) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->number($c), hypot($x, $y)));
            } else {
                $theta = fmod(atan2($y, $x) + 2 * M_PI, 2 * M_PI);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->number($c), $theta));
            }
        });

        $kinds = $this->each('polar_names', function (array $p, array $l): void {
            [$r, $theta] = $this->pair($l[0]);
            $samePoint = function (string $c) use ($r, $theta): bool {
                [$r2, $theta2] = $this->pair($c);
                return $this->same($r2 * cos($theta2), $r * cos($theta)) && $this->same($r2 * sin($theta2), $r * sin($theta));
            };
            $this->assertNotContains(substr($l[0], strpos($l[0], '(')), array_map(static fn(string $c): string => $c . '?', $p['choices']), 'the point itself is not offered');
            $this->onlyTheMarkedOne($p, str_contains($l[0], 'NOT') ? static fn(string $c): bool => !$samePoint($c) : $samePoint);
        });
        $this->assertCount(3, $kinds);
    }

    /** Whether a rectangular equation of the kinds used holds at (x, y). */
    private function rectangular(string $equation, float $x, float $y): bool
    {
        foreach ([
            '/^x² \+ y² = (\d+)$/u' => fn($m) => $x * $x + $y * $y - $m[1],
            '/^x² \+ y² = (\d+)x$/u' => fn($m) => $x * $x + $y * $y - $m[1] * $x,
            '/^x² \+ y² = (\d+)y$/u' => fn($m) => $x * $x + $y * $y - $m[1] * $y,
            '/^x = (\d+)$/' => fn($m) => $x - $m[1],
            '/^y = (\d+)$/' => fn($m) => $y - $m[1],
            '/^y = x$/' => fn($m) => $y - $x,
            '/^y = √3 x$/u' => fn($m) => $y - sqrt(3) * $x,
            '/^x \+ y = (\d+)$/' => fn($m) => $x + $y - $m[1],
        ] as $pattern => $left) {
            if (preg_match($pattern, $equation, $m) === 1) {
                return abs($left($m)) < 1e-7;
            }
        }
        $this->fail("cannot read the equation '$equation'");
    }

    /** Points of a polar curve of the kinds used: (x, y) pairs. @return array<int,array{0:float,1:float}> */
    private function pointsOf(string $polar): array
    {
        $points = [];
        if (preg_match('/^θ = (.+)$/u', $polar, $m) === 1) {
            foreach ([-3.0, -1.0, 0.5, 2.0, 4.0] as $r) {
                $points[] = [$r * cos($this->number($m[1])), $r * sin($this->number($m[1]))];
            }
            return $points;
        }
        $r = $this->curve(substr($polar, strlen('r = ')));
        foreach ([0.2, 0.5, 0.9, 1.2, 2.0, 2.6, 3.5, 4.4, 5.1] as $t) {
            if (abs(sin($t)) > 0.05 && abs(cos($t)) > 0.05 && abs(sin($t) + cos($t)) > 0.05) {
                $points[] = [$r($t) * cos($t), $r($t) * sin($t)];
            }
        }
        return $points;
    }

    public function testEquationsAreConvertedAndFamiliesNamedRightly(): void
    {
        // The same curves entered a second time, each in both systems and as it might be typed.
        $toPolar = [
            '/^x² \+ y² = (\d+)$/u' => fn($m) => 'r = sqrt(' . $m[1] . ')', '/^x² \+ y² = (\d+)x$/u' => fn($m) => 'r = ' . $m[1] . ' cos(θ)', '/^x² \+ y² = (\d+)y$/u' => fn($m) => 'r = ' . $m[1] . 'sin θ',
            '/^x = (\d+)$/' => fn($m) => 'r cos(theta) = ' . $m[1], '/^y = (\d+)$/' => fn($m) => 'r = ' . $m[1] . '/sin(t)', '/^y = x$/' => fn($m) => 'θ = pi/4', '/^y = √3 x$/u' => fn($m) => 'theta = π/3',
            '/^x \+ y = (\d+)$/' => fn($m) => 'r cos θ + r sin θ = ' . $m[1],
        ];
        $toRectangular = [
            '/^r = (\d+)$/' => fn($m) => 'x^2 + y^2 = ' . $m[1] . '^2', '/^r = (\d+) cos θ$/u' => fn($m) => '(x - ' . $m[1] . '/2)^2 + y^2 = (' . $m[1] . '/2)^2', '/^r = (\d+) sin θ$/u' => fn($m) => 'x² + y² − ' . $m[1] . 'y = 0',
            '/^r = (\d+) sec θ$/u' => fn($m) => 'x = ' . $m[1], '/^r = (\d+) csc θ$/u' => fn($m) => $m[1] . ' = y', '/^θ = π\/4$/u' => fn($m) => 'y - x = 0', '/^θ = π\/3$/u' => fn($m) => 'y = sqrt(3) x',
            '/^r = (\d+)\/\(cos θ \+ sin θ\)$/u' => fn($m) => 'y = ' . $m[1] . ' - x',
        ];
        $convert = function (array $table, string $equation): array {
            $right = null;
            $others = [];
            foreach ($table as $pattern => $write) {
                if (preg_match($pattern, $equation, $m) === 1) {
                    $right = $write($m);
                }
            }
            $this->assertNotNull($right, "cannot convert '$equation'");
            preg_match('/\d+/', $equation, $number);
            foreach ($table as $write) {
                $other = $write([1 => $number[0] ?? '5']);
                if ($other !== $right) {
                    $others[] = $other;         // the other curves, with this one's number
                }
            }
            return [$right, $others];
        };
        $typedKinds = [];
        $this->each('polar_equations', function (array $p, array $l) use ($toPolar, $toRectangular, $convert, &$typedKinds): void {
            if ($this->isTyped($p)) {
                $polar = preg_match('/^Write (.+) as a polar equation\.$/u', $l[0], $m) === 1;
                if (!$polar) {
                    $this->assertSame(1, preg_match('/^Write (.+) as an equation in x and y\.$/u', $l[0], $m), $l[0]);
                }
                [$right, $others] = $convert($polar ? $toPolar : $toRectangular, $m[1]);
                // Not the other curves; not something true everywhere; and not the same curve left in the system it was given in.
                $this->typedIs($p, $right, [...$others, 'x = x', 'r = r', '0 = 0', $m[1], 'x^2 + y^2']);
                $typedKinds[$polar ? 'polar' : 'rectangular'] = true;
                return;
            }
            if (preg_match('/^The graph of (r = .+) is a circle\. (.+)$/u', $l[0], $m) === 1) {
                // A circle through the pole: its points farthest apart are the pole and the one where |r| is biggest.
                $r = $this->curve(substr($m[1], 4));
                $far = [0.0, 0.0];
                for ($i = 0; $i < 720; $i++) {
                    $t = $i * M_PI / 360;
                    if (abs($r($t)) > hypot(...$far) + 1e-9) {
                        $far = [$r($t) * cos($t), $r($t) * sin($t)];
                    }
                }
                if (isset($p['choices'])) {
                    $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->pair($c)[0], $far[0] / 2) && $this->same($this->pair($c)[1], $far[1] / 2));
                } else {
                    $this->assertEqualsWithDelta(hypot(...$far) / 2, (float)$p['answer'], 1e-9, $p['prompt']);
                }
                return;
            }
            if (preg_match('/^Which polar equation is the same curve as (.+)\?$/u', $l[0], $m) === 1) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($m): bool {
                    foreach ($this->pointsOf($c) as [$x, $y]) {
                        if (!$this->rectangular($m[1], $x, $y)) {
                            return false;
                        }
                    }
                    return true;
                });
                return;
            }
            $this->assertSame(1, preg_match('/^Which rectangular equation is the same curve as (.+)\?$/u', $l[0], $m), $l[0]);
            $points = $this->pointsOf($m[1]);
            $this->onlyTheMarkedOne($p, function (string $c) use ($points): bool {
                foreach ($points as [$x, $y]) {
                    if (!$this->rectangular($c, $x, $y)) {
                        return false;
                    }
                }
                return true;
            });
        });

        $this->assertCount(2, $typedKinds, 'equations are typed both ways');

        // The family of a curve, told here from its formula by a second set of rules.
        $family = function (string $text): string {
            if (preg_match('/^θ = /u', $text) === 1 || preg_match('/(sec|csc) θ$/u', $text) === 1) {
                return 'Line';
            }
            if (preg_match('/^r = \d+$/', $text) === 1) {
                return 'Circle around the pole';
            }
            if (preg_match('/^r = −?\d+ (sin|cos) θ$/u', $text) === 1) {
                return 'Circle through the pole';
            }
            if (preg_match('/^r = \d+ (sin|cos) \d+θ$/u', $text) === 1) {
                return 'Rose';
            }
            $this->assertMatchesRegularExpression('/^r = \d+ [+−] \d+ (sin|cos) θ$/u', $text);
            return 'Limaçon (or cardioid)';
        };
        /** How many petals a rose has: the tips, which are the different points where |r| is as big as it gets. */
        $petals = function (string $rose): int {
            $r = $this->curve(substr($rose, 4));
            $most = 0.0;
            for ($i = 0; $i < 7200; $i++) {
                $most = max($most, abs($r($i * M_PI / 3600)));
            }
            $tips = [];
            for ($i = 0; $i < 7200; $i++) {
                $t = $i * M_PI / 3600;
                if (abs(abs($r($t)) - $most) < 1e-9) {
                    $tips[(round($r($t) * cos($t), 5) + 0.0) . ',' . (round($r($t) * sin($t), 5) + 0.0)] = true;
                }
            }
            return count($tips);
        };
        $this->assertSame([3, 4, 5, 8], [$petals('r = 2 sin 3θ'), $petals('r = 2 cos 2θ'), $petals('r = 1 cos 5θ'), $petals('r = 3 sin 4θ')]);
        $this->assertSame([3, 4, 5, 8, 7], array_map([BcCalcPuzzles::class, 'petals'], [3, 2, 5, 4, 7]));

        $kinds = $this->each('polar_families', function (array $p, array $l) use ($family, $petals): void {
            $q = $l[0];
            if (preg_match('/^Which family does the graph of (.+) belong to\?$/u', $q, $m) === 1) {
                $this->assertSame($family($m[1]), $this->marked($p), $q);
            } elseif (preg_match('/^How many petals does the rose (.+) have\?$/u', $q, $m) === 1) {
                $this->assertSame((string)$petals($m[1]), $p['answer'], $q);
            } elseif (preg_match('/^How long is each petal of the rose (r = (\d+) .+) \(/u', $q, $m) === 1) {
                $this->assertSame($m[2], $p['answer']);
            } elseif (preg_match('/^Which rose has exactly (\d+) petals\?$/', $q, $m) === 1) {
                $this->onlyTheMarkedOne($p, static fn(string $c): bool => $petals($c) === (int)$m[1]);
            } elseif ($q === 'Which equation has this graph?') {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isTheGraphOf($p['figure'], $c));
            } else {
                $this->assertSame(1, preg_match('/^The graph of (r = .+) is a circle/u', $q, $m), $q);
                $r = $this->curve(substr($m[1], 4));
                $far = [0.0, 0.0];
                for ($i = 0; $i < 720; $i++) {
                    $t = $i * M_PI / 360;
                    if (abs($r($t)) > hypot(...$far) + 1e-9) {
                        $far = [$r($t) * cos($t), $r($t) * sin($t)];
                    }
                }
                if (isset($p['choices'])) {
                    [$x, $y] = $this->pair($this->marked($p));
                    $this->assertTrue($this->same($x, $far[0] / 2) && $this->same($y, $far[1] / 2), $q);
                    $this->assertCount(5, array_unique($p['choices']));
                } else {
                    $this->assertEqualsWithDelta(hypot(...$far), (float)$p['answer'], 1e-9, $q);
                }
            }
        });
        $this->assertGreaterThanOrEqual(10, count($kinds), 'every family, the petals and the circles are all asked about');
    }

    /** Whether the curve drawn in a figure is the graph of "r = ...": every point drawn lies on it, in order round the pole. */
    private function isTheGraphOf(string $svg, string $equation): bool
    {
        $doc = new DOMDocument();
        $this->assertTrue($doc->loadXML($svg));
        $path = (new DOMXPath($doc))->query('//*[@data-bc="curve"]')->item(0);
        $scale = (float)$path->getAttribute('data-scale');
        preg_match_all('/[ML](-?[\d.]+),(-?[\d.]+)/', $path->getAttribute('d'), $m, PREG_SET_ORDER);
        $this->assertCount(361, $m);
        $r = $this->curve(substr($equation, 4));
        foreach ($m as $i => $point) {
            $t = deg2rad($i);
            if (hypot(120 + $scale * $r($t) * cos($t) - (float)$point[1], 120 - $scale * $r($t) * sin($t) - (float)$point[2]) > 0.08) {
                return false;
            }
        }
        return true;
    }

    public function testLimaconsAndWhereCurvesMeet(): void
    {
        $kinds = $this->each('polar_graphs', function (array $p, array $l): void {
            $q = $l[0];
            if (preg_match('/^What kind of curve is the graph of (.+)\?$/u', $q, $m) === 1) {
                if (preg_match('/^r = (\d+) [+−] (\d+) (sin|cos) θ$/u', $m[1], $ab) === 1) {
                    // Does r change sign (an inner loop), touch 0 (a cardioid), or stay positive?
                    $r = $this->curve(substr($m[1], 4));
                    $least = min(array_map(static fn(int $i): float => $r($i * M_PI / 360), range(0, 719)));
                    $kind = abs($least) < 1e-9 ? 'Cardioid' : ($least < 0 ? 'Limaçon with an inner loop' : 'Limaçon with no inner loop');
                } else {
                    $kind = preg_match('/^θ = |(sec|csc) θ$/u', $m[1]) === 1 ? 'Line' : 'Circle';
                }
                $this->assertSame($kind, $this->marked($p), $q);
                return;
            }
            if ($q === 'Which equation has this graph?') {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->isTheGraphOf($p['figure'], $c));
                $this->assertTrue($p['exact']);
                return;
            }
            $this->assertSame(1, preg_match('/(r = \d+ [+−] \d+ (?:sin|cos) θ)/u', $q, $m), $q);
            $r = $this->curve(substr($m[1], 4));
            $values = array_map(static fn(int $i): float => $r($i * M_PI / 360), range(0, 719));
            if (str_contains($q, 'largest value of r')) {
                $this->assertEqualsWithDelta(max($values), (float)$p['answer'], 1e-9, $q);
            } elseif (preg_match('/what is r when θ = (.+)\?$/u', $q, $at) === 1) {
                $want = $r($this->number($at[1]));
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->same($this->number($c), $want));
            } elseif (str_contains($q, 'farthest from the pole')) {
                $t = array_search(max(array_map('abs', $values)), array_map('abs', $values), true) * M_PI / 360;
                [$x, $y] = [$values[(int)round($t * 360 / M_PI)] * cos($t), $values[(int)round($t * 360 / M_PI)] * sin($t)];
                $direction = abs($x) > abs($y) ? ($x > 0 ? 'The positive x-axis' : 'The negative x-axis') : ($y > 0 ? 'The positive y-axis' : 'The negative y-axis');
                $this->assertSame($direction, $this->marked($p), $q);
            } elseif (str_contains($q, 'symmetric about which line')) {
                // Reflect the curve in each line offered: it must land on itself in exactly the one marked.
                $reflections = ['The x-axis (the polar axis)' => static fn(float $t): float => -$t, 'The y-axis (the line θ = π/2)' => static fn(float $t): float => M_PI - $t,
                                'The line y = x' => static fn(float $t): float => M_PI / 2 - $t, 'The line y = −x' => static fn(float $t): float => -M_PI / 2 - $t];
                foreach ($p['choices'] as $choice) {
                    $symmetric = true;
                    foreach ([0.3, 1.1, 2.0, 3.3, 4.9] as $t) {
                        $symmetric = $symmetric && $this->same($r($t), $r($reflections[$choice]($t)));
                    }
                    $this->assertSame($choice === $this->marked($p), $symmetric, "$q -> $choice");
                }
            } else {
                $this->assertStringContainsString('pass through the pole', $q);
                $truth = $this->solvedAt(static fn(float $t): bool => abs($r($t)) < 1e-9);
                $this->assertNotSame([], $truth, $q);
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) === $truth);
            }
        });
        $this->assertGreaterThanOrEqual(9, count($kinds));

        $this->each('polar_meet', function (array $p, array $l): void {
            [$one, $two] = explode(' and ', $l[1]);
            [$r1, $r2] = [$this->curve(substr($one, 4)), $this->curve(substr($two, 4))];
            $truth = $this->solvedAt(static fn(float $t): bool => abs($r1($t) - $r2($t)) < 1e-9);
            $this->assertNotSame([], $truth, $p['prompt']);
            if ($this->isTyped($p)) {
                $this->typedAngles($p, array_map(static fn(int $t): float => $t * M_PI / 360, $truth));
            } elseif (isset($p['choices'])) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) === $truth);
            } else {
                $this->assertSame((string)count($truth), $p['answer'], $p['prompt']);
            }
        });
    }

    // ---- calculus with polar curves ----------------------------------------------------

    /** Simpson's rule. */
    private function integral(callable $f, float $from, float $to, int $steps = 4000): float
    {
        $h = ($to - $from) / $steps;
        $sum = $f($from) + $f($to);
        for ($i = 1; $i < $steps; $i++) {
            $sum += ($i % 2 === 1 ? 4 : 2) * $f($from + $i * $h);
        }
        return $sum * $h / 3;
    }

    /** "from 0 to π/3", "between θ = π/4 and θ = 3π/4": the two angles. Null when none are named. */
    private function limits(string $text): ?array
    {
        return preg_match('/(?:from|between)(?: θ =)? (\S+) (?:to|and)(?: θ =)? ([^\s?)]+)/u', $text, $m) === 1 ? [$this->number($m[1]), $this->number(rtrim($m[2], '.'))] : null;
    }

    public function testSlopesAreasAndLengthsAgreeWithTheNumbers(): void
    {
        $this->each('polar_slope', function (array $p, array $l): void {
            if (str_contains($l[0], 'which is dy/dx')) {
                // Try each formula offered on a curve whose slope is known from a difference quotient.
                $r = static fn(float $t): float => 2 + sin($t);
                $dr = static fn(float $t): float => cos($t);
                $t = 0.7;
                $h = 1e-6;
                $slope = (($r($t + $h) * sin($t + $h)) - ($r($t - $h) * sin($t - $h))) / (($r($t + $h) * cos($t + $h)) - ($r($t - $h) * cos($t - $h)));
                $this->onlyTheMarkedOne($p, function (string $c) use ($r, $dr, $t, $slope): bool {
                    $e = strtr($c, ['r′' => '$d', 'sin θ' => '*sin($t)', 'cos θ' => '*cos($t)', '−' => '-']);
                    $e = (string)preg_replace('/(?<![$a-z])r/', '$r', $e);
                    return abs(eval('$d = ' . $dr($t) . '; $r = ' . $r($t) . '; $t = ' . $t . '; return ' . $e . ';') - $slope) < 1e-4;
                });
                return;
            }
            $this->assertSame(1, preg_match('/^What is the slope dy\/dx of (r = .+) at θ = (.+)\?$/u', $l[0], $m), $l[0]);
            $r = $this->curve(substr($m[1], 4));
            $t = $this->number($m[2]);
            $h = 1e-6;
            $dy = $r($t + $h) * sin($t + $h) - $r($t - $h) * sin($t - $h);
            $dx = $r($t + $h) * cos($t + $h) - $r($t - $h) * cos($t - $h);
            $this->assertGreaterThan(1e-8, hypot($dx, $dy), 'the curve is moving there');
            $this->onlyTheMarkedOne($p, function (string $c) use ($dx, $dy): bool {
                if (str_starts_with($c, 'Undefined')) {
                    return abs($dx) < 1e-9 * 100 && abs($dy) > 1e-7;
                }
                return abs($dx) > 1e-8 && abs($dy / $dx - $this->number($c)) < 1e-4;
            });
        });

        $this->each('polar_area', function (array $p, array $l): void {
            $q = $l[0];
            if (preg_match('/^Which integral gives the area (.+)\?$/u', $q, $m) === 1) {
                $area = $this->areaOf($m[1]);
                $this->onlyTheMarkedOne($p, function (string $c) use ($area): bool {
                    $this->assertSame(1, preg_match('/^(½ |2 )?∫ from (\S+) to (\S+) of (.+?)(²?) dθ$/u', $c, $i), "cannot read '$c'");
                    $inside = $this->curve(trim($i[4], '()'));
                    $factor = ['' => 1, '½ ' => 0.5, '2 ' => 2][$i[1] ?? ''];
                    $value = $factor * $this->integral(static fn(float $t): float => $i[5] === '²' ? $inside($t) ** 2 : $inside($t), $this->number($i[2]), $this->number($i[3]));
                    return abs($value - $area) < 1e-6;
                });
                return;
            }
            $this->assertSame(1, preg_match('/^What is the area (.+)\?$/u', $q, $m), $q);
            $area = $this->areaOf($m[1]);
            if ($this->isTyped($p)) {
                $this->typedValue($p, $area);
                return;
            }
            $this->onlyTheMarkedOne($p, fn(string $c): bool => abs($this->number($c) - $area) < 1e-6);
        });

        $this->each('polar_arc', function (array $p, array $l): void {
            $q = $l[0];
            if (str_contains($q, 'Which integral gives the length')) {
                $this->assertSame('∫ √(r² + (dr/dθ)²) dθ', $this->marked($p));
                $this->assertCount(5, array_unique($p['choices']));
                return;
            }
            $this->assertSame(1, preg_match('/(r = [^(]+?)(?: from| \(|\?)/u', $q, $m), $q);
            $r = $this->curve(substr(trim($m[1]), 4));
            // The whole of a circle through the pole is traced in half a turn.
            $limits = $this->limits($q) ?? (preg_match('/^r = \d+ (sin|cos) θ$/', trim($m[1])) === 1 ? [0.0, M_PI] : [0.0, 2 * M_PI]);
            $h = 1e-5;
            $length = $this->integral(static fn(float $t): float => hypot($r($t), ($r($t + $h) - $r($t - $h)) / (2 * $h)), $limits[0], $limits[1], 20000);
            if ($this->isTyped($p)) {
                // (the integral here is only good to about four places, so the answer shown is what is checked against it)
                $this->assertEqualsWithDelta($length, (float)MathAnswer::value($p['show']), 1e-4, $q);
                $this->typedValue($p, (float)MathAnswer::value($p['show']));
                return;
            }
            $this->onlyTheMarkedOne($p, fn(string $c): bool => abs($this->number($c) - $length) < 1e-4);
        });
    }

    /** The area "inside the circle r = 3", "of one petal of the rose r = 4 sin 2θ", "of the sector of r = 2 between θ = 0 and θ = π/3", by integrating. */
    private function areaOf(string $what): float
    {
        $this->assertSame(1, preg_match('/(r = .+?)(?: between|$)/u', $what, $m), $what);
        $formula = substr($m[1], 4);
        $r = $this->curve($formula);
        $limits = $this->limits($what);
        if ($limits === null && str_contains($what, 'one petal')) {
            // Between two zeros of r next to each other, around a tip.
            $zeros = array_values(array_filter(range(-720, 720), static fn(int $i): bool => abs($r($i * M_PI / 720)) < 1e-9));
            $tip = array_values(array_filter(range(0, 720), static fn(int $i): bool => abs(abs($r($i * M_PI / 720)) - (float)preg_replace('/\D.*/', '', $formula)) < 1e-9))[0];
            $below = max(array_filter($zeros, static fn(int $z): bool => $z < $tip));
            $above = min(array_filter($zeros, static fn(int $z): bool => $z > $tip));
            $limits = [$below * M_PI / 720, $above * M_PI / 720];
        }
        // A circle through the pole is traced once in half a turn; everything else here in a whole one.
        $limits ??= preg_match('/^\d+ (sin|cos) θ$/', $formula) === 1 ? [0.0, M_PI] : [0.0, 2 * M_PI];
        return 0.5 * $this->integral(static fn(float $t): float => $r($t) ** 2, $limits[0], $limits[1]);
    }

    // ---- the rest of the calculus unit ------------------------------------------------

    /** A formula in θ as the site's own reader of mathematics understands it: "2√3 + 4 cos θ", "(−sin θ) sin θ + (1 + cos θ) cos θ". */
    private function f(string $formula): callable
    {
        // Made into a function once, since a curve is sampled many thousands of times; and what it comes to is checked
        // against MathAnswer's own reading of the same words.
        $e = strtr($formula, ['[' => '(', ']' => ')', '−' => '-', '²' => '**2', 'π' => 'M_PI']);
        $e = (string)preg_replace('/√(\d+)/u', 'sqrt($1)', $e);
        $e = (string)preg_replace_callback('/(sin|cos|tan) (\d*)θ/u', static fn(array $m): string => $m[1] . '(' . ($m[2] === '' ? '1' : $m[2]) . '*$t)', $e);
        $e = (string)preg_replace('/(\d|\))\s*(?=sin\(|cos\(|tan\(|sqrt\(|\()/', '$1*', $e);
        $this->assertSame('', preg_replace('/sin|cos|tan|sqrt|M_PI|\$t|[0-9+\-*\/(). ]/', '', $e), "cannot read '$formula' (it became '$e')");
        $made = eval('return static function (float $t): float { return (float)(' . $e . '); };');
        foreach ([0.7, 2.9] as $t) {
            $this->assertEqualsWithDelta((float)MathAnswer::value(strtr($formula, ['[' => '(', ']' => ')']), ['theta' => $t]), $made($t), 1e-9, "'$formula' read two ways");
        }
        return $made;
    }

    private function val(string $text): float
    {
        $value = MathAnswer::value($text);
        $this->assertNotNull($value, "cannot read the number '$text'");
        return (float)$value;
    }

    /** The derivative of $f at $t, by a central difference. */
    private function d(callable $f, float $t): float
    {
        return ($f($t + 1e-5) - $f($t - 1e-5)) / 2e-5;
    }

    /** x and y along r = $r(θ). @return array{0:callable,1:callable} */
    private function xy(callable $r): array
    {
        return [static fn(float $t): float => $r($t) * cos($t), static fn(float $t): float => $r($t) * sin($t)];
    }

    /** One number: typed, or the one of five choices that comes to $truth. */
    private function valueIs(array $p, float $truth, float $within = 1e-6): void
    {
        if ($this->isTyped($p)) {
            $this->assertEqualsWithDelta($truth, $this->val($p['show']), $within, $p['prompt']);
            $this->typedValue($p, $this->val($p['show']));
            return;
        }
        $this->onlyTheMarkedOne($p, fn(string $c): bool => abs($this->val($c) - $truth) < $within);
    }

    /** A list of angles: typed, or the one of five choices that lists exactly these ticks. @param int[] $ticks */
    private function anglesAre(array $p, array $ticks): void
    {
        sort($ticks);
        $this->assertNotSame([], $ticks, $p['prompt']);
        if ($this->isTyped($p)) {
            $this->typedAngles($p, array_map(static fn(int $t): float => $t * M_PI / 360, $ticks));
            return;
        }
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->listed($c) === $ticks);
    }

    /** "½ ∫ from π/6 to 5π/6 of [(3 sin θ)² − (1 + sin θ)²] dθ": what it comes to. */
    private function integralOffered(string $c): float
    {
        $this->assertSame(1, preg_match('/^(½ |2 )?∫ from (\S+) to (\S+) of (.+) dθ$/u', $c, $i), "cannot read '$c'");
        return ['' => 1, '½ ' => 0.5, '2 ' => 2][$i[1]] * $this->integral($this->f($i[4]), $this->number($i[2]), $this->number($i[3]));
    }

    /** How far the region inside r = $r(θ) reaches along the ray at θ (a negative r is drawn on the ray opposite). */
    private function reach(callable $r): callable
    {
        return static fn(float $t): float => max($r($t), -$r($t + M_PI), 0.0);
    }

    public function testDerivativesAndTangentLinesAgreeWithDifferenceQuotients(): void
    {
        $angles = [0.3, 1.1, 2.9, 4.4];
        $kinds = $this->each('polar_dr', function (array $p, array $l) use ($angles): void {
            if (preg_match('/^What is dr\/dθ for r = (.+)\?$/u', $l[0], $m) === 1) {
                $r = $this->f($m[1]);
                $this->onlyTheMarkedOne($p, function (string $c) use ($r, $angles): bool {
                    $offered = $this->f($c);
                    return array_filter($angles, fn(float $t): bool => abs($offered($t) - $this->d($r, $t)) > 1e-6) === [];
                });
                return;
            }
            $this->assertSame(1, preg_match('/^For r = (.+), what is dr\/dθ at θ = (.+)\?$/u', $l[0], $m), $l[0]);
            $this->valueIs($p, $this->d($this->f($m[1]), $this->number($m[2])));
        });
        $this->assertEqualsCanonicalizing(['formula', 'value', 'value typed'], $kinds);

        $kinds = $this->each('polar_dxdy', function (array $p, array $l) use ($angles): void {
            if (preg_match('/^For a polar curve r = f\(θ\), with r′ = dr\/dθ, which is d([xy])\/dθ\?$/u', $l[0], $m) === 1) {
                $r = static fn(float $t): float => 2 + sin($t);
                $t = 0.7;
                $truth = $this->d($this->xy($r)[$m[1] === 'x' ? 0 : 1], $t);
                $this->onlyTheMarkedOne($p, function (string $c) use ($r, $t, $truth): bool {
                    $e = strtr($c, ['r′' => '$d', 'sin θ' => '*sin($t)', 'cos θ' => '*cos($t)', '−' => '-']);
                    $e = (string)preg_replace('/(?<![$a-z])r/', '$r', $e);
                    return abs(eval('$d = ' . cos($t) . '; $r = ' . $r($t) . '; $t = ' . $t . '; return ' . $e . ';') - $truth) < 1e-6;
                });
                return;
            }
            if (preg_match('/^For r = (.+), which is ([xy]) as a function of θ\?$/u', $l[0], $m) === 1) {
                $truth = $this->xy($this->f($m[1]))[$m[2] === 'x' ? 0 : 1];
                $this->onlyTheMarkedOne($p, function (string $c) use ($truth, $angles): bool {
                    $offered = $this->f($c);
                    return array_filter($angles, static fn(float $t): bool => abs($offered($t) - $truth($t)) > 1e-9) === [];
                });
                return;
            }
            if (preg_match('/^For r = (.+), which is d([xy])\/dθ\? \(Use/u', $l[0], $m) === 1) {
                $part = $this->xy($this->f($m[1]))[$m[2] === 'x' ? 0 : 1];
                $this->onlyTheMarkedOne($p, function (string $c) use ($part, $angles): bool {
                    $offered = $this->f($c);
                    return array_filter($angles, fn(float $t): bool => abs($offered($t) - $this->d($part, $t)) > 1e-6) === [];
                });
                return;
            }
            $this->assertSame(1, preg_match('/^For r = (.+), what is d([xy])\/dθ at θ = (.+)\?$/u', $l[0], $m), $l[0]);
            $this->valueIs($p, $this->d($this->xy($this->f($m[1]))[$m[2] === 'x' ? 0 : 1], $this->number($m[3])));
        });
        $this->assertEqualsCanonicalizing(['formula x', 'formula y', 'xy', 'product rule', 'value x', 'value y', 'value x typed', 'value y typed'], $kinds);

        $kinds = $this->each('polar_tangent', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/r = (.+) at θ = ([^?.]+)[?.]/u', $l[0], $m), $l[0]);
            [$x, $y] = $this->xy($this->f($m[1]));
            $t = $this->number($m[2]);
            [$x0, $y0, $dx, $dy] = [$x($t), $y($t), $this->d($x, $t), $this->d($y, $t)];
            $this->assertGreaterThan(1e-6, hypot($x0, $y0), 'not at the pole: ' . $l[0]);
            $this->assertGreaterThan(1e-6, hypot($dx, $dy), 'the curve is moving there: ' . $l[0]);
            if (str_starts_with($l[0], 'Where is the curve')) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($x0, $y0): bool {
                    $this->assertSame(1, preg_match('/^\((.+), (.+)\)$/u', $c, $at), $c);
                    return abs($this->val($at[1]) - $x0) < 1e-6 && abs($this->val($at[2]) - $y0) < 1e-6;
                });
                return;
            }
            $vertical = abs($dx) < 1e-6;
            // Whether a line, as "y = ..." or "x = ...", is the tangent: through the point, and in the direction of travel.
            $isTangent = function (string $line) use ($x0, $y0, $dx, $dy, $vertical): bool {
                $this->assertSame(1, preg_match('/^([xy]) = (.+)$/u', $line, $e), "cannot read the line '$line'");
                if ($e[1] === 'x') {
                    return $vertical && abs($this->val($e[2]) - $x0) < 1e-6;
                }
                $at = static fn(float $x): float => (float)MathAnswer::value($e[2], ['x' => $x]);
                return !$vertical && abs($at($x0) - $y0) < 1e-6 && abs(($at($x0 + 1) - $at($x0)) - $dy / $dx) < 1e-5 && abs(($at($x0 + 3) - $at($x0)) - 3 * $dy / $dx) < 1e-5;
            };
            if ($this->isTyped($p)) {
                $this->assertTrue($isTangent($p['show']), $l[0] . ' -> ' . $p['show']);
                $n = static fn(float $v): string => sprintf('(%.10f)', $v);
                if ($vertical) {
                    $this->typedIs($p, 'x = ' . $n($x0), ['x = ' . $n($x0 + 0.5), 'y = ' . $n($x0), 'x = ' . $n($x0 - 1.37), 'r = ' . $n($x0)]);
                } else {
                    $slope = $dy / $dx;
                    $this->typedIs($p, 'y - ' . $n($y0) . ' = ' . $n($slope) . '(x - ' . $n($x0) . ')',
                        ['y = ' . $n($slope) . 'x + ' . $n($y0 - $slope * $x0 + 0.5), 'y = ' . $n($slope + 0.3) . 'x + ' . $n($y0 - ($slope + 0.3) * $x0), 'x = ' . $n($x0), 'y = ' . $n($y0 + 1)]);
                }
                return;
            }
            $this->onlyTheMarkedOne($p, $isTangent);
        });
        $this->assertEqualsCanonicalizing(['point', 'line', 'horizontal', 'vertical', 'line typed', 'horizontal typed', 'vertical typed'], $kinds);
    }

    public function testHorizontalAndVerticalTangentsAreFoundByLookingAtEveryAngle(): void
    {
        $kinds = $this->each('polar_flat', function (array $p, array $l): void {
            if (preg_match('/^To find where a polar curve has a (horizontal|vertical) tangent line/u', $l[0], $m) === 1) {
                $this->assertSame($m[1] === 'horizontal' ? 'dy/dθ = 0, at angles where dx/dθ ≠ 0' : 'dx/dθ = 0, at angles where dy/dθ ≠ 0', $this->marked($p));
                $this->assertCount(5, array_unique($p['choices']));
                return;
            }
            $this->assertSame(1, preg_match('/r = (.+?)(?:,| have)/u', $l[0], $m), $l[0]);
            [$x, $y] = $this->xy($this->f($m[1]));
            $horizontal = str_contains($l[0], 'horizontal') || str_contains($l[0], 'dy/dθ = 0');
            [$zero, $other] = $horizontal ? [$y, $x] : [$x, $y];
            // No zero of the derivative falls between two half-degrees: it changes sign only across one.
            $before = $this->d($zero, 0.5 * M_PI / 3600);
            for ($j = 1; $j < 7200; $j++) {
                $now = $this->d($zero, ($j + 0.5) * M_PI / 3600);
                $this->assertTrue($before * $now > 0 || $j % 10 === 0, $l[0] . ': a zero that is no special angle, near ' . $j / 10 . ' ticks');
                $before = $now;
            }
            $zeros = [];
            $tangent = [];
            for ($i = 0; $i < self::TURN; $i++) {
                $t = $i * M_PI / 360;
                if (abs($this->d($zero, $t)) < 1e-8) {      // (tight: beside a triple zero the derivative is still tiny)
                    $zeros[] = $i;
                    // Where both derivatives are 0, the tangent is what the slope tends to.
                    if (abs($this->d($other, $t)) > 1e-6 || abs($this->d($zero, $t + 1e-3)) < 0.05 * abs($this->d($other, $t + 1e-3))) {
                        $tangent[] = $i;
                    }
                }
            }
            if (str_contains($l[0], '= 0?')) {
                $this->anglesAre($p, $zeros);
            } elseif (str_starts_with($l[0], 'For how many')) {
                $this->assertSame((string)count($tangent), $p['answer'], $l[0]);
            } else {
                $this->anglesAre($p, $tangent);
            }
        });
        foreach (['which equation horizontal', 'which equation vertical', 'derivative zero', 'horizontal', 'vertical', 'horizontal cusp', 'vertical cusp', 'count horizontal', 'count vertical', 'horizontal typed', 'vertical typed'] as $kind) {
            $this->assertContains($kind, $kinds);
        }
    }

    /** "(0, π/2), (π, 3π/2) and (7π/4, 2π)": which of the 720 half-degree steps of a turn (each named by its middle) lie in them. @return bool[] */
    private function inIntervals(string $text): array
    {
        $this->assertGreaterThanOrEqual(1, preg_match_all('/\(([^,()]+), ([^,()]+)\)/u', $text, $all, PREG_SET_ORDER), "cannot read '$text'");
        $in = array_fill(0, self::TURN, false);
        foreach ($all as $m) {
            for ($i = $this->tickOf($this->number($m[1])); $i < $this->tickOf($this->number($m[2])); $i++) {
                $in[$i] = true;
            }
        }
        return $in;
    }

    private function tickOf(float $radians): int
    {
        $this->assertEqualsWithDelta(round($radians * 360 / M_PI), $radians * 360 / M_PI, 1e-6);
        return (int)round($radians * 360 / M_PI);
    }

    /** Of the intervals offered, only the marked ones are exactly where the distance from the pole to r = $r(θ) is growing. */
    private function growingOnlyWhereMarked(array $p, callable $r): void
    {
        $distance = static fn(float $t): float => abs($r($t));
        $truth = [];
        for ($i = 0; $i < self::TURN; $i++) {
            $truth[] = $this->d($distance, ($i + 0.5) * M_PI / 360) > 0;
        }
        $this->onlyTheMarkedOne($p, fn(string $c): bool => $this->inIntervals($c) === $truth);
    }

    public function testDistanceFromThePoleAndParticleMotion(): void
    {
        $kinds = $this->each('polar_distance', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/r = (.+?)(?: reaches| farthest| is farthest| increasing)/u', $l[0], $m), $l[0]);
            $r = $this->f($m[1]);
            $most = max(array_map(static fn(int $i): float => abs($r($i * M_PI / 3600)), range(0, 7199)));
            $where = array_values(array_filter(range(0, self::TURN - 1), static fn(int $i): bool => abs(abs($r($i * M_PI / 360)) - $most) < 1e-9));
            if (str_starts_with($l[0], 'What is the greatest distance')) {
                $this->assertEqualsWithDelta($most, (float)$p['answer'], 1e-9, $l[0]);
            } elseif (str_starts_with($l[0], 'At which values')) {
                $this->anglesAre($p, $where);
            } elseif (str_starts_with($l[0], 'Which point')) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($r, $where): bool {
                    $this->assertSame(1, preg_match('/^\((.+), (.+)\)$/u', $c, $at), $c);
                    foreach ($where as $i) {
                        $t = $i * M_PI / 360;
                        if (hypot($r($t) * cos($t) - $this->val($at[1]), $r($t) * sin($t) - $this->val($at[2])) < 1e-6) {
                            return true;
                        }
                    }
                    return false;
                });
            } else {
                $this->assertStringStartsWith('On which intervals of θ in (0, 2π) is the distance from the pole', $l[0]);
                $this->growingOnlyWhereMarked($p, $r);
            }
        });
        $this->assertEqualsCanonicalizing(['greatest', 'farthest', 'farthest typed', 'farthest point', 'increasing'], $kinds);

        $signs = ['r > 0 and dr/dθ > 0, so it is moving away from the pole', 'r > 0 and dr/dθ < 0, so it is moving toward the pole',
                  'r < 0 and dr/dθ < 0, so it is moving away from the pole', 'r < 0 and dr/dθ > 0, so it is moving toward the pole', 'dr/dθ = 0, so it is doing neither just then'];
        $kinds = $this->each('polar_motion', function (array $p, array $l) use ($signs): void {
            if (preg_match('/When is it moving (AWAY FROM|TOWARD) the pole\?$/u', $l[0], $m) === 1) {
                $this->assertSame($m[1] === 'TOWARD' ? 'When r and dr/dθ have opposite signs' : 'When r and dr/dθ have the same sign', $this->marked($p));
                $this->assertCount(5, array_unique($p['choices']));
                return;
            }
            $this->assertSame(1, preg_match('/^A particle moves along r = (.+) so that θ = t\.$/u', $l[0], $m), $l[0]);
            $r = $this->f($m[1]);
            if (str_contains($l[1], 'on which intervals')) {
                $this->growingOnlyWhereMarked($p, $r);
                return;
            }
            $this->assertSame(1, preg_match('/^At θ = ([^,]+), /u', $l[1], $at), $l[1]);
            $t = $this->number($at[1]);
            [$r0, $dr0] = [$r($t), $this->d($r, $t)];
            if (str_contains($l[1], 'which way is it moving')) {
                [$x, $y] = $this->xy($r);
                [$dx, $dy] = [$this->d($x, $t), $this->d($y, $t)];
                $this->assertGreaterThan(1e-6, min(abs($dx), abs($dy)), $l[0] . ' ' . $l[1]);
                $this->assertSame(($dx < 0 ? 'Left' : 'Right') . ' and ' . ($dy > 0 ? 'up' : 'down'), $this->marked($p), $l[0] . ' ' . $l[1]);
                $this->assertSame(['Left and up', 'Left and down', 'Right and up', 'Right and down', 'It is not moving'], $p['choices']);
            } elseif (str_contains($l[1], 'at what rate')) {
                $this->assertGreaterThan(1e-6, abs($r0));
                $this->valueIs($p, $this->d(static fn(float $u): float => abs($r($u)), $t));
            } else {
                $this->assertGreaterThan(1e-6, abs($r0));
                $this->assertSame($signs, $p['choices']);
                $this->assertSame($signs[abs($dr0) < 1e-6 ? 4 : ($r0 > 0 ? ($dr0 > 0 ? 0 : 1) : ($dr0 < 0 ? 2 : 3))], $this->marked($p), $l[0] . ' ' . $l[1]);
            }
        });
        foreach (['rule away', 'rule toward', 'away intervals', 'direction', 'rate', 'rate typed', 'signs 0', 'signs 1', 'signs 2', 'signs 3', 'signs 4'] as $kind) {
            $this->assertContains($kind, $kinds);
        }
    }

    public function testPetalsLoopsAndRegionsBetweenCurvesAgreeWithNumericIntegrals(): void
    {
        $kinds = $this->each('polar_petal', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/the rose r = (.+)\?$/u', $l[0], $m), $l[0]);
            $r = $this->f($m[1]);
            if (str_starts_with($l[0], 'Which values of θ trace exactly one whole petal')) {
                $this->onlyTheMarkedOne($p, function (string $c) use ($r): bool {
                    $this->assertSame(1, preg_match('/^(.+) ≤ θ ≤ (.+)$/u', $c, $e), $c);
                    [$lo, $hi] = [$this->number($e[1]), $this->number($e[2])];
                    if (abs($r($lo)) > 1e-9 || abs($r($hi)) > 1e-9) {
                        return false;       // a petal starts and ends at the pole
                    }
                    for ($j = 1; $j < 1000; $j++) {
                        if ($r($lo + ($hi - $lo) * $j / 1000) * $r(($lo + $hi) / 2) <= 1e-12) {
                            return false;   // and does not pass through it on the way
                        }
                    }
                    return true;
                });
                return;
            }
            $zeros = array_values(array_filter(range(0, self::TURN), static fn(int $i): bool => abs($r($i * M_PI / 360)) < 1e-9));
            $petal = 0.5 * $this->integral(static fn(float $t): float => $r($t) ** 2, $zeros[0] * M_PI / 360, $zeros[1] * M_PI / 360);
            if (str_starts_with($l[0], 'Which integral')) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs($this->integralOffered($c) - $petal) < 1e-6);
            } elseif (str_starts_with($l[0], 'What is the total area')) {
                $reach = $this->reach($r);
                $this->valueIs($p, 0.5 * $this->integral(static fn(float $t): float => $reach($t) ** 2, 0, 2 * M_PI, 8000), 1e-5);
            } else {
                $this->assertStringStartsWith('What is the area of one petal', $l[0]);
                $this->valueIs($p, $petal);
            }
        });
        foreach (['petal limits sin', 'petal limits cos', 'set up', 'one petal', 'one petal typed', 'whole rose odd', 'whole rose even'] as $kind) {
            $this->assertContains($kind, $kinds);
        }

        $kinds = $this->each('polar_loop', function (array $p, array $l): void {
            $this->assertSame(1, preg_match('/limaçon r = (.+?)(?: has| but|\?)/u', $l[0], $m), $l[0]);
            $r = $this->f($m[1]);
            $zeros = array_values(array_filter(range(0, self::TURN - 1), static fn(int $i): bool => abs($r($i * M_PI / 360)) < 1e-9));
            $this->assertCount(2, $zeros, $l[0]);
            // The inner loop is drawn while r is negative, the outer while it is positive.
            $inner = 0.5 * $this->integral(static fn(float $t): float => min($r($t), 0.0) ** 2, 0, 2 * M_PI, 8000);
            $outer = 0.5 * $this->integral(static fn(float $t): float => max($r($t), 0.0) ** 2, 0, 2 * M_PI, 8000);
            $this->assertGreaterThan(0.01, $inner);
            if (str_contains($l[0], 'pass through the pole')) {
                $this->anglesAre($p, $zeros);
            } elseif (str_starts_with($l[0], 'Which integral gives the area of the inner loop')) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs($this->integralOffered($c) - $inner) < 1e-5);
            } elseif (str_contains($l[0], 'but outside its inner loop')) {
                $this->valueIs($p, $outer - $inner, 1e-5);
            } elseif (str_contains($l[0], 'enclosed by the outer loop')) {
                $this->valueIs($p, $outer, 1e-5);
            } else {
                $this->assertStringStartsWith('What is the area of the inner loop', $l[0]);
                $this->valueIs($p, $inner, 1e-5);
            }
        });
        foreach (['zeros', 'zeros typed', 'set up', 'inner loop', 'inner loop typed', 'outer loop', 'between loops'] as $kind) {
            $this->assertContains($kind, $kinds);
        }

        // The region "inside r = A and outside r = B" or "inside both", measured ray by ray from how far each curve reaches.
        $region = function (string $line): array {
            $this->assertSame(1, preg_match('/inside (both )?r = (.+?) and (outside )?r = (.+?)(?:, for θ from (\S+) to ([^\s?]+))?[?,]/u', $line, $m), $line);
            $this->assertTrue(($m[1] === 'both ') !== (($m[3] ?? '') === 'outside '), $line);
            [$A, $B] = [$this->f($m[2]), $this->f($m[4])];
            [$a, $b] = [$this->reach($A), $this->reach($B)];
            [$from, $to] = ($m[5] ?? '') !== '' ? [$this->number($m[5]), $this->number($m[6])] : [0.0, 2 * M_PI];
            $area = $m[1] === 'both '
                ? 0.5 * $this->integral(static fn(float $t): float => min($a($t), $b($t)) ** 2, $from, $to, 8000)
                : 0.5 * $this->integral(static fn(float $t): float => max(0.0, $a($t) ** 2 - $b($t) ** 2), $from, $to, 8000);
            return [$area, $A, $B];
        };

        $kinds = $this->each('polar_between', function (array $p, array $l) use ($region): void {
            if (str_starts_with($l[0], 'An outer polar curve')) {
                $this->assertSame('½ ∫ (R² − r²) dθ', $this->marked($p));
                $this->assertCount(5, array_unique($p['choices']));
                return;
            }
            [$area, $A, $B] = $region($l[0]);
            for ($i = 0; $i < 720; $i++) {
                $this->assertGreaterThanOrEqual(-1e-9, abs($A($i * M_PI / 360)) - abs($B($i * M_PI / 360)), 'the curves do not cross: ' . $l[0]);
            }
            if (str_starts_with($l[0], 'Which integral')) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs($this->integralOffered($c) - $area) < 1e-5);
            } else {
                $this->valueIs($p, $area, 1e-5);
            }
        });
        $this->assertEqualsCanonicalizing(['formula', 'set up', 'value', 'value typed'], $kinds);

        $kinds = $this->each('polar_cross', function (array $p, array $l) use ($region): void {
            [$area, $A, $B] = $region($l[0]);
            $this->assertGreaterThan(0.01, $area);
            if (str_starts_with($l[0], 'To find the region')) {
                $this->anglesAre($p, array_values(array_filter(range(0, self::TURN - 1), static fn(int $i): bool => abs($A($i * M_PI / 360) - $B($i * M_PI / 360)) < 1e-9)));
            } elseif (str_starts_with($l[0], 'Which integral')) {
                $this->onlyTheMarkedOne($p, fn(string $c): bool => abs($this->integralOffered($c) - $area) < 1e-4);
            } else {
                $this->valueIs($p, $area, 1e-4);
            }
        });
        foreach (['cross', 'cross typed', 'set up', 'outside', 'outside typed', 'inside both', 'inside both typed'] as $kind) {
            $this->assertContains($kind, $kinds);
        }
    }

    // ---- who gets it, and the pages -----------------------------------------------------

    public function testATwelfthGraderIsOfferedTheReviewAndEveryLevelIsOpen(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertSame(['amc', 'bc', 'geo', 'ha2', 'g6'], PuzzleGameManagement::curriculaFor($user($this->eve)));
        pdo()->prepare('UPDATE users SET grade = 11 WHERE id = ?')->execute([$this->dean->id]);
        $this->assertSame(['amc', 'geo', 'ha2', 'g6'], PuzzleGameManagement::curriculaFor($user($this->dean)));

        $this->assertSame(BcCalcPuzzles::levels(), PuzzleGameSkills::levels('bc'));
        $this->assertCount(28, BcCalcPuzzles::SKILLS);
        $this->assertSame(array_keys(BcCalcPuzzles::SKILLS), array_keys(BcCalcPuzzles::LESSONS), 'a lesson for every level, in the same order');
        foreach (BcCalcPuzzles::SKILLS as $key => $skill) {
            $this->assertSame('bc', PuzzleGameSkills::curriculumOf($key));
            $this->assertArrayHasKey($skill['unit'], BcCalcPuzzles::UNITS);
            $this->assertGreaterThanOrEqual(1, count(BcCalcPuzzles::examplesFor($key)));
            $different = [];
            for ($i = 0; $i < 60; $i++) {
                $p = PuzzleGameSkills::puzzle($key);
                $different[$p['prompt'] . implode('|', $p['choices'] ?? [])] = true;
                $this->assertTrue(PuzzleGameSkills::isRight($p, $p['answer']));
                $this->assertStringStartsWith($p['answer'], $p['show']);
            }
            $this->assertGreaterThanOrEqual(20, count($different), "$key has too few different problems");
        }

        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 0, 'bc');
        $this->assertStringContainsString('<b>Ad Hoc BC Calculus Review.</b>', $map);
        $this->assertStringContainsString('28 levels', $map);
        $this->assertStringNotContainsString('Not open yet', $map);
        $this->assertStringContainsString('href="/eve/puzzle-game/?set=bc">Ad Hoc BC Calculus Review</a>', PuzzleGameUI::gameHtml('/eve', $this->eve->id));
        $this->assertStringContainsString('Unit 1: Solving trig equations', $map);
        $this->assertStringContainsString('Unit 3: Calculus with polar curves', $map);
        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 3, 'bc');
        $this->assertStringContainsString('<h1>Level 3: The general solution</h1>', $level);
        $this->assertStringContainsString('Learn this skill first', $level);
        $lesson = PuzzleGameUI::learnHtml('/eve', 'bc_trig_general', $this->eve->id);
        $this->assertStringContainsString('<h1>The general solution</h1>', $lesson);
        $this->assertStringContainsString('θ = π/4 + 2πk or θ = 3π/4 + 2πk', $lesson);
        $this->assertStringContainsString('Unit 1: Solving trig equations', $lesson);

        $store = [];
        $round = PuzzleGameManagement::start($this->eve, 'bc_polar_arc', $store, 1000.0);
        $this->assertSame(5, $round['goal']);

        // A problem answered by typing mathematics, played through the game: the browser gets keys and a hint and never
        // what is expected; what cannot be read costs nothing; an equal answer written another way is right.
        do {
            $round = PuzzleGameManagement::start($this->eve, 'bc_trig_general', $store, 1000.0);
        } while (!isset($store['puzzle_game_round']['puzzle']['expect']));
        $this->assertSame(['token', 'skill', 'prompt', 'tries', 'keys', 'hint', 'right', 'goal'], array_keys($round));
        $this->assertSame(3, $round['tries']);
        $this->assertContains('π', $round['keys']);
        $this->assertSame(['unread', 0], [($reply = PuzzleGameManagement::answer($this->eve, $round['token'], 'what?', $store, 1010.0))['status'], $reply['wrong']]);
        $this->assertSame('wrong', PuzzleGameManagement::answer($this->eve, $round['token'], 'π/7 + 2πk', $store, 1020.0)['status']);
        $shown = (string)$store['puzzle_game_round']['puzzle']['show'];
        $otherWay = implode(', ', array_map(static fn(string $f): string => str_replace('θ = ', '', $f) . ' + 4π', explode(' or ', $shown)));
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], $otherWay, $store, 1030.0);
        $this->assertSame(['right', 1, 1], [$reply['status'], $reply['right'], $reply['wrong']], $otherWay);
        $this->assertArrayNotHasKey('expect', $reply);
        try {
            PuzzleGameManagement::start($this->dean, 'bc_polar_arc', $store, 1000.0);
            $this->fail('an eleventh grader played the BC review');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not part of your grade', $e->getMessage());
        }
    }
}
