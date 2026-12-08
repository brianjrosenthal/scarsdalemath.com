<?php
declare(strict_types=1);

/**
 * The charts of the "Tables and graphs" level of the 6th Grade Puzzles
 * (SixthGradePuzzles attaches one as a puzzle's 'figure', with 'exact' =>
 * true, since a chart is read off exactly): a bar chart, a table and a
 * pictograph, as small SVGs built from the puzzle's own numbers.
 *
 * Everything written into a figure is a word or a number chosen in the code,
 * never anything a person typed. Each thing drawn carries data-g6="..." with
 * what it stands for, so the tests can read a chart back.
 */
final class SixthGradeFigures {

    private const W = 320;

    private static function f(float $v): string {
        return rtrim(rtrim(number_format($v, 1, '.', ''), '0'), '.');
    }

    private static function h(string $s): string {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    private static function svg(int $height, string $label, string ...$parts): string {
        return '<svg class="pg-figure-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . self::W . ' ' . $height . '" role="img" aria-label="' . self::h($label)
             . '" fill="none" stroke="currentColor" stroke-width="1.5">' . implode('', $parts) . '</svg>';
    }

    private static function text(float $x, float $y, string $s, int $size = 12, string $anchor = 'middle', bool $bold = false): string {
        return '<text x="' . self::f($x) . '" y="' . self::f($y) . '" font-size="' . $size . '" text-anchor="' . $anchor . '" dominant-baseline="central" fill="currentColor" stroke="none"'
             . ($bold ? ' font-weight="700"' : '') . '>' . self::h($s) . '</text>';
    }

    /**
     * A bar chart: a bar for each label, with a numbered scale up the side going up in $step.
     * @param string[] $labels @param int[] $values each a multiple of $step
     */
    public static function barChart(string $title, array $labels, array $values, int $step): string {
        $top = (int)(ceil(max($values) / $step) * $step);
        $left = 38.0;
        $bottom = 150.0;
        $height = 112.0;
        $y = static fn(int $v): float => $bottom - $height * $v / $top;
        $parts = [self::text(self::W / 2, 12, $title, 13, 'middle', true)];
        for ($v = 0; $v <= $top; $v += $step) {
            $parts[] = '<line x1="' . $left . '" y1="' . self::f($y($v)) . '" x2="' . (self::W - 8) . '" y2="' . self::f($y($v)) . '" stroke-width="' . ($v === 0 ? '1.5' : '0.5') . '" opacity="' . ($v === 0 ? '1' : '.45') . '"/>'
                     . self::text($left - 6, $y($v), (string)$v, 11, 'end');
        }
        $slot = (self::W - 8 - $left) / count($labels);
        foreach ($labels as $i => $label) {
            $x = $left + $i * $slot + $slot * 0.2;
            $parts[] = '<rect x="' . self::f($x) . '" y="' . self::f($y($values[$i])) . '" width="' . self::f($slot * 0.6) . '" height="' . self::f($bottom - $y($values[$i]))
                     . '" fill="currentColor" fill-opacity=".28" data-g6="bar" data-label="' . self::h($label) . '" data-n="' . $values[$i] . '"/>'
                     . self::text($left + ($i + 0.5) * $slot, $bottom + 13, $label, 11);
        }
        return self::svg(172, 'A bar chart called ' . $title . '. ' . implode(', ', array_map(static fn(string $l, int $v): string => "$l: $v", $labels, $values)) . '.', ...$parts);
    }

    /**
     * A table of numbers with a heading for each row and each column.
     * @param string[] $rows @param string[] $columns @param int[][] $cells [row][column]
     */
    public static function table(array $rows, array $columns, array $cells): string {
        $first = 92.0;
        $w = (self::W - 8 - $first) / count($columns);
        $h = 28.0;
        $parts = [];
        foreach ($columns as $j => $column) {
            $parts[] = self::text($first + ($j + 0.5) * $w, 4 + $h / 2, $column, 12, 'middle', true);
        }
        $said = [];
        foreach ($rows as $i => $row) {
            $y = 4 + ($i + 1) * $h;
            $parts[] = self::text(10, $y + $h / 2, $row, 12, 'start', true);
            foreach ($columns as $j => $column) {
                $parts[] = '<rect x="' . self::f($first + $j * $w) . '" y="' . self::f($y) . '" width="' . self::f($w) . '" height="' . $h . '" data-g6="cell" data-row="' . self::h($row) . '" data-column="' . self::h($column)
                         . '" data-n="' . $cells[$i][$j] . '"/>' . self::text($first + ($j + 0.5) * $w, $y + $h / 2, (string)$cells[$i][$j], 13);
                $said[] = "$row, $column: " . $cells[$i][$j];
            }
        }
        return self::svg((int)(8 + (count($rows) + 1) * $h), 'A table. ' . implode('. ', $said) . '.', ...$parts);
    }

    /**
     * A pictograph: a row of circles for each label, and a key saying how many each circle stands for.
     * @param string[] $labels @param int[] $symbols how many circles in each row
     */
    public static function pictograph(string $what, array $labels, array $symbols, int $each): string {
        $parts = [];
        foreach ($labels as $i => $label) {
            $y = 16 + $i * 26;
            $parts[] = self::text(10, $y, $label, 12, 'start', true);
            for ($k = 0; $k < $symbols[$i]; $k++) {
                $parts[] = '<circle cx="' . self::f(96 + $k * 22) . '" cy="' . $y . '" r="8" fill="currentColor" fill-opacity=".28" data-g6="symbol" data-label="' . self::h($label) . '"/>';
            }
        }
        $y = 16 + count($labels) * 26 + 6;
        $parts[] = '<circle cx="18" cy="' . $y . '" r="8" fill="currentColor" fill-opacity=".28" data-g6="key" data-n="' . $each . '"/>' . self::text(34, $y, "= $each $what", 12, 'start');
        return self::svg($y + 18, "A pictograph. Each circle stands for $each $what. " . implode(', ', array_map(static fn(string $l, int $n): string => "$l: $n circles", $labels, $symbols)) . '.', ...$parts);
    }
}
