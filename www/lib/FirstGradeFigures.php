<?php
declare(strict_types=1);

/**
 * The pictures of the first grade puzzles (FirstGradePuzzles attaches one as
 * a puzzle's 'figure'): a small SVG built here from the puzzle's own numbers.
 * Unlike the AMC drawings, these ARE the puzzle: a child answers by counting
 * and looking, so a picture is always exact. What is asked for is never
 * written in it; a hidden number is drawn as "?".
 *
 * Everything written into a figure is a number, a letter or a "?" chosen
 * here, never anything a person typed, so the browser may put the SVG in the
 * page as is.
 *
 * Each thing drawn carries data-g1="..." (and what it is: data-kind,
 * data-color, data-n, ...), so that the tests can read a picture back and
 * work its puzzle out from the picture alone.
 */
final class FirstGradeFigures {

    private const W = 320;

    /** The colours things are drawn in. */
    public const COLORS = ['red' => '#d9482b', 'blue' => '#2f6fb7', 'green' => '#3a8f4d', 'yellow' => '#e3a917', 'purple' => '#7a4fa3'];

    /** The shapes of the pattern and counting puzzles, and the sign each is shown as among the answers to choose from. */
    public const SHAPES = ['circle' => '●', 'square' => '■', 'triangle' => '▲', 'star' => '★', 'diamond' => '◆'];

    private static function f(float $v): string {
        return rtrim(rtrim(number_format($v, 1, '.', ''), '0'), '.');
    }

    private static function svg(int $height, string $label, string ...$parts): string {
        return '<svg class="pg-figure-svg pg-figure-young" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . self::W . ' ' . $height . '" role="img" aria-label="'
             . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '" stroke-linejoin="round" stroke-linecap="round">' . implode('', $parts) . '</svg>';
    }

    private static function text(float $x, float $y, string $s, int $size = 18, string $extra = ''): string {
        return '<text x="' . self::f($x) . '" y="' . self::f($y) . '" font-size="' . $size . '" font-weight="700" text-anchor="middle" dominant-baseline="central" fill="currentColor" stroke="none"'
             . ($extra !== '' ? ' ' . $extra : '') . '>' . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . '</text>';
    }

    /** The "?" that stands for what is hidden. */
    private static function ask(float $x, float $y, int $size = 22): string {
        return '<text x="' . self::f($x) . '" y="' . self::f($y) . '" font-size="' . $size . '" font-weight="700" text-anchor="middle" dominant-baseline="central" class="pg-figure-ask" stroke="none">?</text>';
    }

    /** One shape of SHAPES (or a regular 'pentagon' or 'hexagon'), $r from its middle to its edge. */
    private static function shape(string $kind, float $cx, float $cy, float $r, string $color, string $data = ''): string {
        $fill = 'fill="' . self::COLORS[$color] . '" stroke="currentColor" stroke-width="1.5" data-kind="' . $kind . '" data-color="' . $color . '"' . ($data !== '' ? ' ' . $data : '');
        $around = static function (int $corners, float $turn, ?float $inner = null) use ($cx, $cy, $r): string {
            $points = [];
            $steps = $inner === null ? $corners : 2 * $corners;
            for ($i = 0; $i < $steps; $i++) {
                $radius = $inner !== null && $i % 2 === 1 ? $inner : $r;
                $angle = deg2rad($turn + 360 * $i / $steps);
                $points[] = self::f($cx + $radius * cos($angle)) . ',' . self::f($cy + $radius * sin($angle));
            }
            return implode(' ', $points);
        };
        switch ($kind) {
            case 'circle':
                return '<circle cx="' . self::f($cx) . '" cy="' . self::f($cy) . '" r="' . self::f($r) . '" ' . $fill . '/>';
            case 'square':
                return '<rect x="' . self::f($cx - $r * 0.86) . '" y="' . self::f($cy - $r * 0.86) . '" width="' . self::f($r * 1.72) . '" height="' . self::f($r * 1.72) . '" ' . $fill . '/>';
            case 'rectangle':
                return '<rect x="' . self::f($cx - $r * 1.3) . '" y="' . self::f($cy - $r * 0.7) . '" width="' . self::f($r * 2.6) . '" height="' . self::f($r * 1.4) . '" ' . $fill . '/>';
            case 'triangle':
                return '<polygon points="' . $around(3, -90) . '" ' . $fill . '/>';
            case 'diamond':
                return '<polygon points="' . $around(4, -90) . '" ' . $fill . '/>';
            case 'pentagon':
                return '<polygon points="' . $around(5, -90) . '" ' . $fill . '/>';
            case 'hexagon':
                return '<polygon points="' . $around(6, 0) . '" ' . $fill . '/>';
            case 'octagon':
                return '<polygon points="' . $around(8, 22.5) . '" ' . $fill . '/>';
            default:    // star
                return '<polygon points="' . $around(5, -90, $r * 0.45) . '" ' . $fill . '/>';
        }
    }

    private static function box(float $x, float $y, float $w, float $h, string $extra = ''): string {
        return '<rect x="' . self::f($x) . '" y="' . self::f($y) . '" width="' . self::f($w) . '" height="' . self::f($h) . '" rx="6" fill="none" stroke="currentColor" stroke-width="2"' . ($extra !== '' ? ' ' . $extra : '') . '/>';
    }

    private static function line(float $x1, float $y1, float $x2, float $y2, float $width = 2, string $extra = ''): string {
        return '<line x1="' . self::f($x1) . '" y1="' . self::f($y1) . '" x2="' . self::f($x2) . '" y2="' . self::f($y2) . '" stroke="currentColor" stroke-width="' . self::f($width) . '"' . ($extra !== '' ? ' ' . $extra : '') . '/>';
    }

    // ---------- the pictures ----------

    /** One shape by itself, small: the picture on an answer to tap (a puzzle's 'choice_figures'). */
    public static function one(string $kind, string $color): string {
        return '<svg class="pg-choice-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" aria-hidden="true" stroke-linejoin="round">' . self::shape($kind, 24, $kind === 'triangle' ? 27 : 24, 19, $color) . '</svg>';
    }

    /**
     * A row of shapes that follows a pattern, then a box with "?" for the next one.
     * @param array<int,array{0:string,1:string}> $shapes [kind, colour] each
     */
    public static function patternRow(array $shapes): string {
        $n = count($shapes) + 1;
        $step = min(38.0, (self::W - 16) / $n);
        $r = $step * 0.4;
        $x0 = (self::W - $step * $n) / 2 + $step / 2;
        $parts = [];
        foreach ($shapes as $i => [$kind, $color]) {
            $parts[] = self::shape($kind, $x0 + $i * $step, 40, $r, $color, 'data-g1="pattern"');
        }
        $x = $x0 + ($n - 1) * $step;
        $parts[] = self::box($x - $step * 0.44, 40 - $step * 0.44, $step * 0.88, $step * 0.88, 'stroke-dasharray="5 4"') . self::ask($x, 40, 20);
        return self::svg(80, 'A row of ' . count($shapes) . ' shapes in a pattern: ' . implode(', ', array_column($shapes, 0)) . ', and then an empty box with a question mark.', ...$parts);
    }

    /** Numbers in a row of boxes; a cell that is '?' is the one to find. @param string[] $cells */
    public static function numberBoxes(array $cells): string {
        $n = count($cells);
        $w = min(56.0, (self::W - 12) / $n);
        $x0 = (self::W - $w * $n) / 2;
        $parts = [];
        foreach ($cells as $i => $cell) {
            $parts[] = self::box($x0 + $i * $w + 3, 14, $w - 6, 46, 'data-g1="cell" data-n="' . htmlspecialchars($cell, ENT_QUOTES, 'UTF-8') . '"')
                     . ($cell === '?' ? self::ask($x0 + ($i + 0.5) * $w, 37) : self::text($x0 + ($i + 0.5) * $w, 37, $cell, 20));
        }
        return self::svg(74, 'Boxes in a row holding: ' . implode(', ', array_map(static fn(string $c): string => $c === '?' ? 'a question mark' : $c, $cells)) . '.', ...$parts);
    }

    /**
     * Shapes in a row with 1, 2, 3, ... written under them.
     * @param array<int,array{0:string,1:string,2:string}> $shapes [kind, colour, 'big' or 'small'] each
     */
    public static function numbered(array $shapes): string {
        $step = self::W / count($shapes);
        $parts = [];
        $said = [];
        foreach ($shapes as $i => [$kind, $color, $size]) {
            $x = ($i + 0.5) * $step;
            $parts[] = self::shape($kind, $x, 46, $size === 'big' ? 27 : 14, $color, 'data-g1="numbered" data-size="' . $size . '"') . self::text($x, 96, (string)($i + 1), 20);
            $said[] = ($i + 1) . ': a ' . $size . ' ' . $color . ' ' . $kind;
        }
        return self::svg(114, 'Shapes with numbers under them. ' . implode('. ', $said) . '.', ...$parts);
    }

    /** $n dots laid out in rows of five inside a box $w wide whose left edge is at $x. */
    private static function dotGroup(float $x, float $w, int $n, string $color, string $name): string {
        $out = '';
        $step = min(24.0, ($w - 10) / 5);
        $x0 = $x + ($w - 5 * $step) / 2 + $step / 2;
        for ($i = 0; $i < $n; $i++) {
            $out .= self::shape('circle', $x0 + ($i % 5) * $step, 22 + intdiv($i, 5) * $step, $step * 0.36, $color, 'data-g1="' . $name . '"');
        }
        return $out;
    }

    /** Two groups of dots side by side with a line between them: red on the left, blue on the right. */
    public static function twoGroups(int $left, int $right): string {
        $rows = max(intdiv($left + 4, 5), intdiv($right + 4, 5));
        $h = 20 + $rows * 24 + 8;
        return self::svg($h, "Two groups of dots. On the left, $left red dots. On the right, $right blue dots.",
            self::dotGroup(6, 148, $left, 'red', 'left'), self::line(160, 8, 160, $h - 8, 2, 'stroke-dasharray="4 5"'), self::dotGroup(166, 148, $right, 'blue', 'right'));
    }

    /** $n dots in rows of five. */
    public static function dots(int $n): string {
        return self::svg(20 + intdiv($n + 4, 5) * 24 + 8, "$n green dots.", self::dotGroup(80, 160, $n, 'green', 'dot'));
    }

    /** A balance scale, level, with blocks on each pan; a block is a number or '?'. @param string[] $left @param string[] $right */
    public static function balance(array $left, array $right): string {
        $pan = static function (float $cx, array $blocks, string $side): string {
            $out = self::line($cx - 62, 92, $cx + 62, 92, 4) . self::line($cx, 92, $cx, 100, 3);
            $w = 44.0;
            $x0 = $cx - count($blocks) * $w / 2;
            foreach ($blocks as $i => $block) {
                $x = $x0 + $i * $w;
                $out .= '<rect x="' . self::f($x + 3) . '" y="50" width="' . self::f($w - 6) . '" height="40" rx="5" fill="#f3e2b3" stroke="currentColor" stroke-width="2" data-g1="' . $side . '" data-n="'
                      . htmlspecialchars($block, ENT_QUOTES, 'UTF-8') . '"/>' . ($block === '?' ? self::ask($x + $w / 2, 70) : self::text($x + $w / 2, 70, $block, 19));
            }
            return $out;
        };
        $say = static fn(array $blocks): string => implode(' and ', array_map(static fn(string $b): string => $b === '?' ? 'a block with a question mark' : 'a block marked ' . $b, $blocks));
        return self::svg(150, 'A balance scale that is level. On the left pan: ' . $say($left) . '. On the right pan: ' . $say($right) . '.',
            $pan(84, $left, 'left'), $pan(236, $right, 'right'),
            self::line(84, 100, 236, 100, 4), '<polygon points="160,100 144,140 176,140" fill="currentColor"/>', self::line(120, 142, 200, 142, 4));
    }

    /** A number bond: the whole in a circle on top, joined to its two parts below. Each is a number or '?'. */
    public static function bond(string $whole, string $a, string $b): string {
        $circle = static fn(float $x, float $y, string $n, string $name): string =>
            '<circle cx="' . self::f($x) . '" cy="' . self::f($y) . '" r="26" fill="#f3e2b3" stroke="currentColor" stroke-width="2" data-g1="' . $name . '" data-n="' . htmlspecialchars($n, ENT_QUOTES, 'UTF-8') . '"/>'
            . ($n === '?' ? self::ask($x, $y) : self::text($x, $y, $n, 20));
        $say = static fn(string $n): string => $n === '?' ? 'a question mark' : $n;
        return self::svg(150, 'A number bond. The whole, on top, is ' . $say($whole) . '. Its two parts, below, are ' . $say($a) . ' and ' . $say($b) . '.',
            self::line(160, 40, 100, 110), self::line(160, 40, 220, 110), $circle(160, 36, $whole, 'whole'), $circle(100, 112, $a, 'part'), $circle(220, 112, $b, 'part'));
    }

    /** A number line from 0 to $max with a frog (a green dot) sitting on $at. */
    public static function numberLine(int $max, int $at): string {
        $x = static fn(int $n): float => 14 + $n * (self::W - 28) / $max;
        $parts = [self::line($x(0), 50, $x($max), 50, 2.5)];
        for ($n = 0; $n <= $max; $n++) {
            $parts[] = self::line($x($n), 44, $x($n), 56, 2) . self::text($x($n), 70, (string)$n, $max > 12 ? 10 : 13);
        }
        $parts[] = self::shape('circle', $x($at), 30, 9, 'green', 'data-g1="frog" data-n="' . $at . '"')
                 . '<circle cx="' . self::f($x($at) - 4) . '" cy="21" r="3" fill="#fff" stroke="currentColor"/><circle cx="' . self::f($x($at) + 4) . '" cy="21" r="3" fill="#fff" stroke="currentColor"/>';
        return self::svg(84, "A number line from 0 to $max. A frog sits on $at.", ...$parts);
    }

    /** One or two shapes with straight sides, to count sides and corners on. @param string[] $kinds */
    public static function polygons(array $kinds): string {
        $parts = [];
        $colors = ['blue', 'yellow'];
        foreach ($kinds as $i => $kind) {
            $parts[] = self::shape($kind, self::W * ($i + 0.5) / count($kinds), 62, 46, $colors[$i % 2], 'data-g1="polygon"');
        }
        return self::svg(124, 'A drawing of ' . implode(' and ', array_map(static fn(string $k): string => (in_array($k[0], ['o', 'h'], true) ? 'an ' : 'a ') . $k, $kinds)) . '.', ...$parts);
    }

    /**
     * Shapes scattered over the picture, to be counted.
     * @param array<int,array{0:string,1:string}> $shapes [kind, colour] each, at most 15
     * @param int[] $cells which of the 15 places (5 across, 3 down) each shape takes
     */
    public static function scatter(array $shapes, array $cells): string {
        $parts = [];
        $count = [];
        foreach ($shapes as $i => [$kind, $color]) {
            $cell = $cells[$i];
            $parts[] = self::shape($kind, 32 + ($cell % 5) * 64 + (intdiv($cell, 5) % 2) * 10 - 5, 30 + intdiv($cell, 5) * 50, 18, $color, 'data-g1="scattered"');
            $count["$color $kind"] = ($count["$color $kind"] ?? 0) + 1;
        }
        ksort($count);
        return self::svg(160, 'Shapes scattered about: ' . implode(', ', array_map(static fn(string $what, int $n): string => "$n $what" . ($n === 1 ? '' : 's'), array_keys($count), $count)) . '.', ...$parts);
    }

    /** Towers of cubes standing side by side, seen from the front. @param int[] $heights */
    public static function towers(array $heights): string {
        $size = 26.0;
        $gap = 18.0;
        $tall = max($heights);
        $h = (int)($tall * $size + 30);
        $x0 = (self::W - (count($heights) * $size + (count($heights) - 1) * $gap)) / 2;
        $colors = ['red', 'blue', 'green', 'yellow', 'purple'];
        $parts = [self::line(20, $h - 12, self::W - 20, $h - 12, 3)];
        foreach ($heights as $i => $height) {
            for ($k = 0; $k < $height; $k++) {
                $parts[] = '<rect x="' . self::f($x0 + $i * ($size + $gap)) . '" y="' . self::f($h - 13.5 - ($k + 1) * $size) . '" width="' . $size . '" height="' . $size . '" fill="' . self::COLORS[$colors[$i % 5]]
                         . '" stroke="currentColor" stroke-width="1.5" data-g1="cube" data-tower="' . $i . '"/>';
            }
        }
        return self::svg($h, 'Towers of cubes side by side. Their heights are ' . implode(', ', $heights) . ' cubes.', ...$parts);
    }

    /** A grid of squares, $cols across and $rows down, with a ladybug in one square and a house in another. Squares are counted from 0, from the top left. */
    public static function grid(int $cols, int $rows, array $bug, array $house): string {
        $size = 44.0;
        $x0 = (self::W - $cols * $size) / 2;
        $parts = [];
        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                $parts[] = '<rect x="' . self::f($x0 + $c * $size) . '" y="' . self::f(8 + $r * $size) . '" width="' . $size . '" height="' . $size . '" fill="#fbf6e6" stroke="currentColor" stroke-width="1.5"/>';
            }
        }
        $at = static fn(array $p): array => [$x0 + ($p[0] + 0.5) * $size, 8 + ($p[1] + 0.5) * $size];
        [$bx, $by] = $at($bug);
        [$hx, $hy] = $at($house);
        $parts[] = '<g data-g1="bug" data-x="' . $bug[0] . '" data-y="' . $bug[1] . '"><circle cx="' . self::f($bx) . '" cy="' . self::f($by + 2) . '" r="12" fill="' . self::COLORS['red'] . '" stroke="currentColor" stroke-width="1.5"/>'
                 . '<circle cx="' . self::f($bx) . '" cy="' . self::f($by - 11) . '" r="6" fill="currentColor"/>' . self::line($bx, $by - 8, $bx, $by + 14, 1.5)
                 . '<circle cx="' . self::f($bx - 5) . '" cy="' . self::f($by) . '" r="2.2" fill="currentColor"/><circle cx="' . self::f($bx + 5) . '" cy="' . self::f($by + 5) . '" r="2.2" fill="currentColor"/></g>';
        $parts[] = '<g data-g1="house" data-x="' . $house[0] . '" data-y="' . $house[1] . '"><rect x="' . self::f($hx - 12) . '" y="' . self::f($hy - 3) . '" width="24" height="18" fill="' . self::COLORS['green'] . '" stroke="currentColor" stroke-width="1.5"/>'
                 . '<polygon points="' . self::f($hx - 16) . ',' . self::f($hy - 3) . ' ' . self::f($hx) . ',' . self::f($hy - 17) . ' ' . self::f($hx + 16) . ',' . self::f($hy - 3) . '" fill="' . self::COLORS['yellow'] . '" stroke="currentColor" stroke-width="1.5"/></g>';
        return self::svg((int)($rows * $size + 16), "A grid of squares, $cols across and $rows down. A ladybug is in the square " . ($bug[0] + 1) . ' across and ' . ($bug[1] + 1)
            . ' down. A house is in the square ' . ($house[0] + 1) . ' across and ' . ($house[1] + 1) . ' down.', ...$parts);
    }

    /** Coins in a row, each marked with what it is worth in cents (1, 5, 10 or 25). @param int[] $values */
    public static function coins(array $values): string {
        $look = [1 => [17, '#c98b5a'], 5 => [21, '#c9ccd1'], 10 => [16, '#e4e6ea'], 25 => [25, '#d5d8dd']];
        $step = min(58.0, (self::W - 10) / count($values));
        $x0 = (self::W - $step * count($values)) / 2 + $step / 2;
        $parts = [];
        foreach ($values as $i => $value) {
            [$r, $fill] = $look[$value];
            $parts[] = '<circle cx="' . self::f($x0 + $i * $step) . '" cy="34" r="' . $r . '" fill="' . $fill . '" stroke="currentColor" stroke-width="2" data-g1="coin" data-n="' . $value . '"/>'
                     . self::text($x0 + $i * $step, 34, $value . '¢', $value === 25 ? 15 : 13);
        }
        return self::svg(68, 'Coins in a row, marked ' . implode(', ', array_map(static fn(int $v): string => $v . ' cents', $values)) . '.', ...$parts);
    }

    /** A clock face showing $hour o'clock and $minute minutes (the hour hand moves on between the hours, as on a real clock). */
    public static function clock(int $hour, int $minute): string {
        $cx = 160.0;
        $cy = 84.0;
        $parts = ['<circle cx="160" cy="84" r="76" fill="#fbf6e6" stroke="currentColor" stroke-width="3"/>'];
        for ($n = 1; $n <= 12; $n++) {
            $angle = deg2rad($n * 30 - 90);
            $parts[] = self::text($cx + 60 * cos($angle), $cy + 60 * sin($angle), (string)$n, 15);
        }
        $hand = static function (float $degrees, float $length, float $width, string $name) use ($cx, $cy): string {
            $angle = deg2rad($degrees - 90);
            return self::line($cx, $cy, $cx + $length * cos($angle), $cy + $length * sin($angle), $width, 'data-g1="' . $name . '" data-turn="' . self::f($degrees) . '"');
        };
        $parts[] = $hand(($hour % 12) * 30 + $minute / 2, 38, 6, 'hour-hand') . $hand($minute * 6, 62, 3.5, 'minute-hand') . '<circle cx="160" cy="84" r="5" fill="currentColor"/>';
        return self::svg(168, 'A clock. The short hand points ' . ($minute === 0 ? "at $hour" : "half way between $hour and " . ($hour % 12 + 1)) . '. The long hand points at ' . ($minute === 0 ? 12 : 6) . '.', ...$parts);
    }

    /** Bars made of squares, one under the other, each with its letter (A, B, C) at the left. @param int[] $lengths in squares */
    public static function bars(array $lengths): string {
        $size = 26.0;
        $colors = ['red', 'blue', 'green'];
        $parts = [];
        foreach ($lengths as $i => $length) {
            $y = 10 + $i * 40;
            $parts[] = self::text(22, $y + $size / 2, chr(65 + $i), 20);
            for ($k = 0; $k < $length; $k++) {
                $parts[] = '<rect x="' . self::f(44 + $k * $size) . '" y="' . $y . '" width="' . $size . '" height="' . $size . '" fill="' . self::COLORS[$colors[$i % 3]] . '" stroke="currentColor" stroke-width="1.5" data-g1="bar" data-bar="'
                         . chr(65 + $i) . '"/>';
            }
        }
        return self::svg(count($lengths) * 40 + 6, 'Bars made of squares. ' . implode(' ', array_map(static fn(int $i, int $n): string => 'Bar ' . chr(65 + $i) . " is $n squares long.", array_keys($lengths), $lengths)), ...$parts);
    }

    /** Two rows of things to choose from: $top of one kind (triangles) over $bottom of another (squares), every one a different colour. */
    public static function twoRows(int $top, int $bottom): string {
        $colors = array_keys(self::COLORS);
        $parts = [];
        for ($i = 0; $i < $top; $i++) {
            $parts[] = self::shape('triangle', self::W * ($i + 0.5) / $top, 36, 24, $colors[$i], 'data-g1="top"');
        }
        for ($i = 0; $i < $bottom; $i++) {
            $parts[] = self::shape('square', self::W * ($i + 0.5) / $bottom, 98, 22, $colors[4 - $i], 'data-g1="bottom"');
        }
        return self::svg(130, "Two rows of things to choose from: $top in the top row, each a different color, and $bottom in the bottom row, each a different color.", ...$parts);
    }
}
