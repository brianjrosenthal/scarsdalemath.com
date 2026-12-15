<?php
declare(strict_types=1);

/**
 * Drawings for "Honors Geometry: Hardest Parts" (GeometryPuzzles attaches
 * one as a puzzle's 'figure', with 'exact' => true). So far: the table of an
 * operation on a few elements. Built only from what the puzzle is about,
 * and never showing its answer.
 */
final class GeometryFigures {

    /**
     * The table of an operation: $rows[$i][$j] is (element i) op (element j). The element on the left is the first one,
     * the element along the top the second.
     * @param string[] $labels @param string[][] $rows
     */
    public static function table(string $op, array $labels, array $rows): string {
        $n = count($labels);
        $cell = 34;
        $size = ($n + 1) * $cell + 12;
        $text = static fn(float $x, float $y, string $s, bool $bold = false): string => '<text x="' . $x . '" y="' . $y . '" font-size="16" text-anchor="middle" dominant-baseline="central" fill="currentColor" stroke="none"'
            . ($bold ? ' font-weight="700"' : '') . '>' . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . '</text>';
        $parts = [$text(6 + $cell / 2, 6 + $cell / 2, $op, true)];
        for ($i = 0; $i < $n; $i++) {
            $parts[] = $text(6 + ($i + 1.5) * $cell, 6 + $cell / 2, $labels[$i], true);
            $parts[] = $text(6 + $cell / 2, 6 + ($i + 1.5) * $cell, $labels[$i], true);
            for ($j = 0; $j < $n; $j++) {
                $parts[] = $text(6 + ($j + 1.5) * $cell, 6 + ($i + 1.5) * $cell, $rows[$i][$j]);
            }
        }
        $edge = 6 + $cell;
        $far = 6 + ($n + 1) * $cell;
        $parts[] = '<line x1="' . $edge . '" y1="6" x2="' . $edge . '" y2="' . $far . '" stroke-width="2"/><line x1="6" y1="' . $edge . '" x2="' . $far . '" y2="' . $edge . '" stroke-width="2"/>';
        $said = 'The table of the operation ' . $op . ' on ' . implode(', ', $labels) . '. ';
        foreach ($rows as $i => $row) {
            $said .= 'Row ' . $labels[$i] . ': ' . implode(', ', $row) . '. ';
        }
        return '<svg class="pg-figure-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $size . ' ' . $size . '" style="max-width:' . round($size / 16, 1) . 'rem" role="img" aria-label="'
             . htmlspecialchars(trim($said), ENT_QUOTES, 'UTF-8') . '" stroke="currentColor">' . implode('', $parts) . '</svg>';
    }
}
