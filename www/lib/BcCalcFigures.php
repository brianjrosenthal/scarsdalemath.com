<?php
declare(strict_types=1);

/**
 * Graphs of polar curves for the BC Calculus review (BcCalcPuzzles attaches
 * one as a puzzle's 'figure', with 'exact' => true): the curve r = f(θ)
 * plotted on the x- and y-axes with faint circles for scale. Built only from
 * the numbers of the puzzle.
 *
 * The points the curve is drawn through are in the path's "d", so the tests
 * can read a graph back and see which equation it is the graph of.
 */
final class BcCalcFigures {

    private const SIZE = 240;

    private static function f(float $v): string {
        return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
    }

    /**
     * The curve r = $r(θ) for θ from 0 to 2π, in a square that shows out to $reach from the pole.
     * @param callable(float):float $r
     */
    private static function plot(callable $r, float $reach, string $label): string {
        $mid = self::SIZE / 2;
        $scale = ($mid - 14) / $reach;
        $parts = [];
        for ($ring = 1; $ring <= (int)floor($reach); $ring++) {
            $parts[] = '<circle cx="' . $mid . '" cy="' . $mid . '" r="' . self::f($ring * $scale) . '" fill="none" stroke-width="0.5" opacity=".35"/>';
        }
        $parts[] = '<line x1="6" y1="' . $mid . '" x2="' . (self::SIZE - 6) . '" y2="' . $mid . '" stroke-width="1"/><line x1="' . $mid . '" y1="6" x2="' . $mid . '" y2="' . (self::SIZE - 6) . '" stroke-width="1"/>'
                 . '<text x="' . (self::SIZE - 10) . '" y="' . ($mid - 7) . '" font-size="11" fill="currentColor" stroke="none" text-anchor="middle">x</text>'
                 . '<text x="' . ($mid + 9) . '" y="14" font-size="11" fill="currentColor" stroke="none" text-anchor="middle">y</text>';
        $d = '';
        for ($i = 0; $i <= 360; $i++) {
            $t = deg2rad($i);
            $d .= ($i === 0 ? 'M' : 'L') . self::f($mid + $scale * $r($t) * cos($t)) . ',' . self::f($mid - $scale * $r($t) * sin($t));
        }
        $parts[] = '<path d="' . $d . '" fill="none" stroke-width="2.5" class="pg-figure-curve" data-bc="curve" data-scale="' . self::f($scale) . '"/>';
        return '<svg class="pg-figure-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . self::SIZE . ' ' . self::SIZE . '" role="img" aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
             . '" stroke="currentColor" stroke-linejoin="round" stroke-linecap="round">' . implode('', $parts) . '</svg>';
    }

    /** r = a + sign·b·fn(θ): a limaçon (a cardioid when a = b). */
    public static function limacon(int $a, int $b, int $sign, string $fn): string {
        $r = $fn === 'cos' ? static fn(float $t): float => $a + $sign * $b * cos($t) : static fn(float $t): float => $a + $sign * $b * sin($t);
        return self::plot($r, $a + $b, 'The graph of a polar curve: a heart-like or looped curve reaching ' . ($a + $b) . ' from the pole in one direction. Faint circles mark each unit of distance from the pole.');
    }

    /** r = a·fn(nθ): a rose. */
    public static function rose(int $a, int $n, string $fn): string {
        $r = $fn === 'cos' ? static fn(float $t): float => $a * cos($n * $t) : static fn(float $t): float => $a * sin($n * $t);
        return self::plot($r, $a, 'The graph of a polar curve: a rose with petals ' . $a . ' long. Faint circles mark each unit of distance from the pole.');
    }

    /** r = d·fn(θ): a circle through the pole. */
    public static function circle(int $d, string $fn): string {
        $r = $fn === 'cos' ? static fn(float $t): float => $d * cos($t) : static fn(float $t): float => $d * sin($t);
        return self::plot($r, abs($d), 'The graph of a polar curve: a circle through the pole. Faint circles mark each unit of distance from the pole.');
    }
}
