<?php
declare(strict_types=1);

/**
 * What the classes of multi-skill problems (MixedSkillsPuzzles) share:
 * random numbers, names, and a few pieces of arithmetic and wording.
 */
trait MixedSkillsCore {

    private static function r(int $min, int $max): int {
        return PuzzleGameSkills::r($min, $max);
    }

    private static function pick(array $items) {
        return PuzzleGameSkills::pick($items);
    }

    /** $count different first names. @return string[] */
    private static function names(int $count): array {
        return PuzzleGameSkills::names($count);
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

    private static function lcm(int $a, int $b): int {
        return intdiv($a * $b, self::gcd($a, $b));
    }

    private static function isPrime(int $n): bool {
        if ($n < 2) {
            return false;
        }
        for ($d = 2; $d * $d <= $n; $d++) {
            if ($n % $d === 0) {
                return false;
            }
        }
        return true;
    }

    /** A number with commas for thousands: "1,250". */
    private static function n(int $number): string {
        return number_format($number);
    }

    /** "1 apple", "3 apples" ($plural when it is not just an s). */
    private static function count(int $number, string $thing, ?string $plural = null): string {
        return self::n($number) . ' ' . ($number === 1 ? $thing : ($plural ?? $thing . 's'));
    }

    /** Money from cents: "$3.50", "$12". */
    private static function money(int $cents): string {
        return '$' . ($cents % 100 === 0 ? self::n(intdiv($cents, 100)) : number_format($cents / 100, 2));
    }

    /** "3rd", "22nd", "11th". */
    private static function ordinal(int $n): string {
        $suffix = ($n % 100 >= 11 && $n % 100 <= 13) ? 'th' : (['th', 'st', 'nd', 'rd'][$n % 10] ?? 'th');
        return $n . $suffix;
    }
}
