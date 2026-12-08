<?php
declare(strict_types=1);

/**
 * The pictures of the third grade puzzles that the earlier grades' pictures
 * (FirstGradeFigures) do not have: rectangles and L-shapes on a grid, a
 * fraction number line, bars cut into fractions, a measuring jug, a tally
 * chart and a number line with a point to round.
 *
 * Like the other grades' pictures these are exact, are built only from
 * numbers and words chosen in the code, and carry data-g1="..." marks so
 * that the tests can read a picture back (often from where things are drawn:
 * a dot's x among the ticks' x's).
 */
final class ThirdGradeFigures {

    private const W = 320;
    private const TINT = '#b9d3ee';
    private const PAPER = '#fbf6e6';

    private static function f(float $v): string {
        return rtrim(rtrim(number_format($v, 1, '.', ''), '0'), '.');
    }

    private static function svg(int $height, string $label, string ...$parts): string {
        return '<svg class="pg-figure-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . self::W . ' ' . $height . '" role="img" aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
             . '" stroke="currentColor" stroke-linejoin="round" stroke-linecap="round">' . implode('', $parts) . '</svg>';
    }

    private static function text(float $x, float $y, string $s, int $size = 12, string $anchor = 'middle', bool $bold = true): string {
        return '<text x="' . self::f($x) . '" y="' . self::f($y) . '" font-size="' . $size . '" text-anchor="' . $anchor . '" dominant-baseline="central" fill="currentColor" stroke="none"' . ($bold ? ' font-weight="700"' : '') . '>'
             . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . '</text>';
    }

    private static function line(float $x1, float $y1, float $x2, float $y2, float $width = 1.5, string $extra = ''): string {
        return '<line x1="' . self::f($x1) . '" y1="' . self::f($y1) . '" x2="' . self::f($x2) . '" y2="' . self::f($y2) . '" stroke-width="' . self::f($width) . '"' . ($extra !== '' ? ' ' . $extra : '') . '/>';
    }

    /**
     * A shape made of unit squares on a grid: a $w by $h rectangle, with a $cutW by $cutH rectangle missing from its
     * top right corner when those are given (an L).
     */
    public static function gridShape(int $w, int $h, int $cutW = 0, int $cutH = 0): string {
        $size = min(26.0, (self::W - 20) / $w);
        $x0 = (self::W - $w * $size) / 2;
        $parts = [];
        for ($row = 0; $row < $h; $row++) {
            for ($col = 0; $col < $w; $col++) {
                if ($row < $cutH && $col >= $w - $cutW) {
                    continue;
                }
                $parts[] = '<rect x="' . self::f($x0 + $col * $size) . '" y="' . self::f(8 + $row * $size) . '" width="' . self::f($size) . '" height="' . self::f($size) . '" fill="' . self::TINT
                         . '" stroke-width="1" data-g1="unit-square" data-col="' . $col . '" data-row="' . $row . '"/>';
            }
        }
        return self::svg((int)($h * $size + 16), $cutW > 0
            ? "An L-shape on a grid of squares: a rectangle $w squares wide and $h squares high with a piece $cutW wide and $cutH high missing from its top right corner."
            : "A rectangle on a grid of squares, $w squares wide and $h squares high.", ...$parts);
    }

    /** A number line from 0 to 1 cut into $parts equal parts, with a dot $at parts along. Only 0 and 1 are labelled. */
    public static function fractionLine(int $parts, int $at): string {
        $x = static fn(float $n): float => 24 + $n * (self::W - 48);
        $out = [self::line($x(0), 40, $x(1), 40, 2.5)];
        for ($i = 0; $i <= $parts; $i++) {
            $out[] = self::line($x($i / $parts), 30, $x($i / $parts), 50, $i % $parts === 0 ? 2.5 : 1.5, 'data-g1="tick"');
        }
        $out[] = self::text($x(0), 64, '0', 14) . self::text($x(1), 64, '1', 14)
               . '<circle cx="' . self::f($x($at / $parts)) . '" cy="40" r="7" fill="#d9482b" stroke-width="1.5" data-g1="dot"/>';
        return self::svg(78, "A number line from 0 to 1, cut into $parts equal parts. A dot sits $at parts along from 0.", ...$out);
    }

    /**
     * Bars of the same length, one under the other, each cut into equal parts with some coloured.
     * @param array<int,array{0:int,1:int}> $bars [parts, coloured] each
     */
    public static function fractionBars(array $bars): string {
        $out = [];
        $said = [];
        foreach ($bars as $b => [$parts, $shaded]) {
            $w = 260 / $parts;
            for ($i = 0; $i < $parts; $i++) {
                $out[] = '<rect x="' . self::f(30 + $i * $w) . '" y="' . (10 + $b * 46) . '" width="' . self::f($w) . '" height="34" fill="' . ($i < $shaded ? '#7a4fa3' : self::PAPER) . '" stroke-width="1.5" data-g1="bar-part" data-bar="'
                       . $b . '" data-shaded="' . ($i < $shaded ? 1 : 0) . '"/>';
            }
            $said[] = "a bar cut into $parts equal parts with $shaded colored";
        }
        return self::svg(count($bars) * 46 + 8, ucfirst(implode(', and under it ', $said)) . '.', ...$out);
    }

    /** A measuring jug marked from 0 to $max, a number at every $numbered and a mark at every $marked, filled to $level. */
    public static function jug(int $max, int $numbered, int $marked, int $level, string $unit = 'mL'): string {
        $y = static fn(int $v): float => 150 - 130.0 * $v / $max;
        $out = ['<rect x="130" y="' . self::f($y($level)) . '" width="90" height="' . self::f(150 - $y($level)) . '" fill="' . self::TINT . '" stroke="none"/>',
                '<path d="M130,12 L130,150 L220,150 L220,12" fill="none" stroke-width="2.5"/>',
                self::line(130, $y($level), 220, $y($level), 2, 'data-g1="water"')];
        for ($v = 0; $v <= $max; $v += $marked) {
            $long = $v % $numbered === 0;
            $out[] = self::line(130, $y($v), $long ? 150 : 142, $y($v), $long ? 2 : 1, 'data-g1="jug-mark" data-n="' . $v . '"') . ($long ? self::text(122, $y($v), (string)$v, 11, 'end') : '');
        }
        $out[] = self::text(236, 20, $unit, 12, 'start');
        return self::svg(160, "A measuring jug marked from 0 to $max $unit, with a number every $numbered and a small mark every $marked. The water comes up to $level.", ...$out);
    }

    /** A tally chart: a row for each label, with its count as tally marks in bundles of five (four upright and one across). @param string[] $labels @param int[] $counts */
    public static function tally(array $labels, array $counts): string {
        $out = [];
        foreach ($labels as $i => $label) {
            $y = 10 + $i * 30;
            $out[] = self::text(12, $y + 12, $label, 13, 'start') . self::line(8, $y + 27, self::W - 8, $y + 27, 0.5);
            for ($k = 0; $k < $counts[$i]; $k++) {
                $bundle = intdiv($k, 5);
                $x = 100 + $bundle * 46 + ($k % 5) * 8;
                $out[] = $k % 5 === 4
                    ? self::line(100 + $bundle * 46 - 4, $y + 20, 100 + $bundle * 46 + 28, $y + 4, 2, 'data-g1="tally" data-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '"')
                    : self::line($x, $y + 2, $x, $y + 22, 2, 'data-g1="tally" data-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '"');
            }
        }
        return self::svg(count($labels) * 30 + 14, 'A tally chart. ' . implode(', ', array_map(static fn(string $l, int $c): string => "$l: $c", $labels, $counts)) . '.', ...$out);
    }

    /** A number line from $from to $to with a mark every $step (the two ends and the middle are numbered) and a dot at $at. */
    public static function roundingLine(int $from, int $to, int $step, int $at): string {
        $x = static fn(int $n): float => 24 + ($n - $from) * (self::W - 48) / ($to - $from);
        $middle = intdiv($from + $to, 2);
        $out = [self::line($x($from), 40, $x($to), 40, 2.5)];
        for ($n = $from; $n <= $to; $n += $step) {
            $numbered = $n === $from || $n === $to || $n === $middle;
            $out[] = self::line($x($n), $numbered ? 28 : 33, $x($n), $numbered ? 52 : 47, $numbered ? 2.5 : 1.2, 'data-g1="line-mark" data-n="' . $n . '"') . ($numbered ? self::text($x($n), 66, (string)$n, 13) : '');
        }
        $out[] = '<circle cx="' . self::f($x($at)) . '" cy="40" r="7" fill="#d9482b" stroke-width="1.5" data-g1="dot"/>';
        return self::svg(80, "A number line from $from to $to with a mark every $step. A dot sits at $at.", ...$out);
    }
}
