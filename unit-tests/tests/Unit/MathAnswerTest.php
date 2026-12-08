<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** MathAnswer: reading an expression typed as mathematics, and telling whether a typed answer is the one expected. */
final class MathAnswerTest extends TestCase
{
    public function testAnExpressionIsWorkedOutHoweverItIsWritten(): void
    {
        $cases = [
            '2√3' => 2 * sqrt(3), '√3/2' => sqrt(3) / 2, '-√2/2' => -sqrt(2) / 2, '−√2/2' => -sqrt(2) / 2, '3π/4' => 3 * M_PI / 4, '2pi/3' => 2 * M_PI / 3, '6π' => 6 * M_PI,
            'sqrt(12)' => sqrt(12), '1/2' => 0.5, '.5' => 0.5, 'sin π/6' => 0.5, 'cos(pi/3)' => 0.5, 'arctan(√2/2)' => atan(sqrt(2) / 2), 'π − arcsin(1/3)' => M_PI - asin(1 / 3),
            '2^3' => 8.0, '(1+√5)/2' => (1 + sqrt(5)) / 2, '3√2' => 3 * sqrt(2), '2 × 3 ÷ 4' => 1.5, '2(3 + 1)' => 8.0, '-2^2' => -4.0, 'atan(1)' => M_PI / 4, '5²' => 25.0, 'sec(0)' => 1.0,
        ];
        foreach ($cases as $typed => $value) {
            $this->assertEqualsWithDelta($value, MathAnswer::value((string)$typed), 1e-12, (string)$typed);
        }
        $this->assertEqualsWithDelta(M_PI / 4 + 2 * M_PI, MathAnswer::value('π/4 + 2πk', ['k' => 1.0]), 1e-12);
        $this->assertEqualsWithDelta(25.0, MathAnswer::value('x^2 + y²', ['x' => 3.0, 'y' => 4.0]), 1e-12);
        $at = ['theta' => 1.1];
        $this->assertEqualsWithDelta(sin(1.1) * cos(1.1), MathAnswer::value('sin θ cos θ', $at), 1e-12);
        $this->assertEqualsWithDelta(cos(2.2), MathAnswer::value('cos 2θ', $at), 1e-12);
        $this->assertEqualsWithDelta(sin(1.1) ** 2, MathAnswer::value('sin²θ', $at), 1e-12);
        $this->assertEqualsWithDelta(3 / cos(1.1), MathAnswer::value('3 sec theta', $at), 1e-12);
        $this->assertEqualsWithDelta(4 * cos(1.1), MathAnswer::value('4cos(t)', $at), 1e-12);
        foreach (['', '2 +', 'hello', '1/0', '(2', '2)', 'x', 'arcsin(2)', 'sqrt(-1)', '2 = 2', str_repeat('1+', 80) . '1'] as $unreadable) {
            $this->assertNull(MathAnswer::value($unreadable), $unreadable);
        }
    }

    public function testAnswersAreTakenWhenTheyComeToTheSame(): void
    {
        $value = ['type' => 'value', 'value' => 2 * sqrt(3)];
        foreach (['2√3' => true, 'sqrt(12)' => true, '√12' => true, 'x = 2√3' => true, '3.4641016' => true, '3.46' => false, '2√2' => false, '√3' => false] as $typed => $right) {
            $this->assertSame($right, MathAnswer::matches($value, (string)$typed), (string)$typed);
        }

        $angles = ['type' => 'angles', 'angles' => [M_PI / 4, 3 * M_PI / 4]];
        foreach (['π/4, 3π/4' => true, '3pi/4,pi/4' => true, 'θ = π/4 or θ = 3π/4' => true, 'π/4' => false, 'π/4, 3π/4, π/4' => false, 'π/4, 11π/4' => false, 'π/4, -5π/4' => false, '45, 135' => false,
                  'π/4, 3π/4, π' => false] as $typed => $right) {
            $this->assertSame($right, MathAnswer::matches($angles, (string)$typed), (string)$typed);
        }

        $families = ['type' => 'families', 'angles' => [M_PI / 4, 3 * M_PI / 4]];
        foreach (['π/4 + 2πk, 3π/4 + 2πk' => true, 'θ = pi/4 + 2pi k or θ = 3pi/4 + 2pi k' => true, '9π/4 + 2πk, -5π/4 − 2πk' => true, 'π/4 + 2πn; 3π/4 + 2πn' => true,
                  'π/4 + 2πk' => false, 'π/4 + πk' => false, 'π/4 + 4πk, 3π/4 + 4πk' => false, 'π/4 + 2πk, 3π/4 + 2πk, π/2 + 2πk' => false, 'π/4, 3π/4' => false] as $typed => $right) {
            $this->assertSame($right, MathAnswer::matches($families, (string)$typed), (string)$typed);
        }
        $tangent = ['type' => 'families', 'angles' => [M_PI / 6, 7 * M_PI / 6]];
        foreach (['π/6 + πk' => true, '7π/6 + πk' => true, 'π/6 + 2πk, 7π/6 + 2πk' => true, 'π/6 + 2πk' => false, 'π/6 + πk/2' => false] as $typed => $right) {
            $this->assertSame($right, MathAnswer::matches($tangent, (string)$typed), (string)$typed);
        }

        // The circle r = 4 cos θ: points on it, and points of another curve that are off it.
        $points = static fn(callable $r): array => array_map(static fn(float $t): array => ['x' => $r($t) * cos($t), 'y' => $r($t) * sin($t), 'r' => $r($t), 'theta' => $t], [0.3, 0.8, 1.2, 2.5, 4.0]);
        $equation = ['type' => 'equation', 'on' => $points(static fn(float $t): float => 4 * cos($t)), 'off' => $points(static fn(float $t): float => 4 * sin($t) + 1), 'needs' => ['x', 'y'], 'forbids' => ['r', 'θ']];
        foreach (['x^2 + y^2 = 4x' => true, 'x² + y² − 4x = 0' => true, '(x-2)^2 + y^2 = 4' => true, '4x = x^2+y^2' => true, 'x^2 + y^2 = 4y' => false, 'x = x' => false, 'r = 4cos(θ)' => false,
                  'x^2+y^2' => false, 'x^2 + y^2 = 4x = 0' => false] as $typed => $right) {
            $this->assertSame($right, MathAnswer::matches($equation, (string)$typed), (string)$typed);
        }
        $polar = ['needs' => ['r', 'θ']] + array_diff_key($equation, ['forbids' => 1]);
        foreach (['r = 4cos(θ)' => true, 'r = 4 cos θ' => true, 'r=4cos(t)' => true, 'r^2 = 4r cos θ' => true, 'r = 4 sin θ' => false, 'x^2+y^2=4x' => false, 'r = r' => false] as $typed => $right) {
            $this->assertSame($right, MathAnswer::matches($polar, (string)$typed), (string)$typed);
        }

        // What cannot be read is told apart from what is wrong.
        $this->assertNull(MathAnswer::read($families, 'no idea'));
        $this->assertNull(MathAnswer::read($equation, 'x^2 + y^2'));
        $this->assertNull(MathAnswer::read($value, ''));
        $this->assertNotNull(MathAnswer::read($families, 'π/7 + 2πk'));
        $this->assertNotNull(MathAnswer::read($equation, 'y = 3'));
    }
}
