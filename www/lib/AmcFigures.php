<?php
declare(strict_types=1);

/**
 * The drawings that go with some of the AMC curriculum's geometry problems
 * (AmcSkills attaches one as the puzzle's 'figure'): a small SVG, built here
 * from the problem's own numbers, showing what the words describe, with the
 * given measurements written on it and "?" where the answer goes.
 *
 * A figure never carries the answer. The ones about angles and the ones whose
 * shape follows from the numbers are drawn to scale; the ones about lengths
 * in a circle are a fixed sketch, so the page says figures are not to scale.
 *
 * Everything written into a figure is a number or a letter chosen here, never
 * anything a person typed, so the browser may put the SVG in the page as is.
 */
final class AmcFigures {

    private const W = 320;
    private const H = 220;
    /** Where a fitted drawing goes: left, top, right, bottom, leaving room for labels. */
    private const BOX = [36, 32, 284, 188];

    // ---------- the figures ----------

    /** A triangle with angles $a at A and $b at C, side AB carried on past B: the exterior angle there is asked. */
    public static function exteriorAngle(int $a, int $b): string {
        $third = deg2rad(180 - $a - $b);
        $ac = sin($third) / sin(deg2rad($b));
        [$p] = self::fit(['A' => [0, 0], 'B' => [1, 0], 'C' => [$ac * cos(deg2rad($a)), $ac * sin(deg2rad($a))], 'E' => [1.45, 0]]);
        return self::svg(
            "A triangle with angles of $a and $b degrees; one side is extended past the third corner, and the angle outside the triangle there is marked with a question mark.",
            self::polygon($p['A'], $p['B'], $p['C']), self::line($p['B'], $p['E']),
            self::angleLabel($p['A'], $p['B'], $p['C'], "{$a}°"), self::angleLabel($p['C'], $p['A'], $p['B'], "{$b}°"),
            self::angleLabel($p['B'], $p['C'], $p['E'], '?', true)
        );
    }

    /** Triangle ABC with AB = AC and angle A = $a; the bisector of angle B meets AC at D; angle BDC is asked. */
    public static function isoscelesBisector(int $a): string {
        $half = deg2rad(max(36, min(110, $a)) / 2);          // a very thin or very flat triangle is drawn less so, to leave room for its labels
        $A = [0, cos($half)];
        $B = [-sin($half), 0];
        $C = [sin($half), 0];
        $t = 1 / (1 + 2 * sin($half));          // AD : AC = AB : (AB + BC)
        $D = [$A[0] + ($C[0] - $A[0]) * $t, $A[1] + ($C[1] - $A[1]) * $t];
        [$p] = self::fit(['A' => $A, 'B' => $B, 'C' => $C, 'D' => $D]);
        $mid = self::centroid($p['A'], $p['B'], $p['C']);
        return self::svg(
            "Triangle ABC with AB equal to AC and an angle of $a degrees at A. A segment from B meets side AC at D. Angle BDC is marked with a question mark.",
            self::polygon($p['A'], $p['B'], $p['C']), self::line($p['B'], $p['D']),
            self::pointLabel($p['A'], $mid, 'A'), self::pointLabel($p['B'], $mid, 'B'), self::pointLabel($p['C'], $mid, 'C'), self::pointLabel($p['D'], $mid, 'D'),
            self::angleLabel($p['A'], $p['B'], $p['C'], "{$a}°"), self::angleLabel($p['D'], $p['B'], $p['C'], '?', true)
        );
    }

    /** Triangle ABC with angle A = $a; the bisectors of B and C meet at I; angle BIC is asked. */
    public static function incenter(int $a): string {
        $drawn = max(50, min(100, $a));                      // a very thin or very flat triangle is drawn less so, to leave room for its labels
        $toB = deg2rad(-90 - $drawn / 2 + 8);
        $toC = deg2rad(-90 + $drawn / 2 + 8);
        $A = [0.0, 0.0];
        $B = [cos($toB), sin($toB)];
        $C = [0.85 * cos($toC), 0.85 * sin($toC)];
        $bc = self::dist($B, $C);
        $sum = $bc + 0.85 + 1;
        $I = [($bc * $A[0] + 0.85 * $B[0] + 1 * $C[0]) / $sum, ($bc * $A[1] + 0.85 * $B[1] + 1 * $C[1]) / $sum];
        [$p] = self::fit(['A' => $A, 'B' => $B, 'C' => $C, 'I' => $I]);
        $mid = self::centroid($p['A'], $p['B'], $p['C']);
        return self::svg(
            "Triangle ABC with an angle of $a degrees at A. Segments from B and from C meet at a point I inside the triangle. Angle BIC is marked with a question mark.",
            self::polygon($p['A'], $p['B'], $p['C']), self::line($p['B'], $p['I']), self::line($p['C'], $p['I']),
            self::pointLabel($p['A'], $mid, 'A'), self::pointLabel($p['B'], $mid, 'B'), self::pointLabel($p['C'], $mid, 'C'),
            self::pointLabel($p['I'], self::midpoint($p['B'], $p['C']), 'I', 13),
            self::angleLabel($p['A'], $p['B'], $p['C'], "{$a}°"), self::angleLabel($p['I'], $p['B'], $p['C'], '?', true)
        );
    }

    /** Two parallel lines and a point P between them, joined to the upper line at an angle $a and to the lower at $b, leaning the same way. */
    public static function zigzag(int $a, int $b): string {
        $U = [-1 / tan(deg2rad($a)), 1.0];
        $L = [-1 / tan(deg2rad($b)), -1.0];
        $left = min($U[0], $L[0]) - 0.6;
        [$p] = self::fit([
            'P' => [0, 0], 'U' => $U, 'L' => $L, 'U0' => [$left, 1], 'U1' => [0.9, 1], 'L0' => [$left, -1], 'L1' => [0.9, -1],
            'Ur' => [$U[0] + 0.5, 1], 'Lr' => [$L[0] + 0.5, -1],
        ]);
        return self::svg(
            "Two parallel lines with a point P between them. A segment from P meets the upper line at an angle of $a degrees, and another meets the lower line at an angle of $b degrees. The angle at P is marked with a question mark.",
            self::line($p['U0'], $p['U1']), self::line($p['L0'], $p['L1']), self::line($p['P'], $p['U']), self::line($p['P'], $p['L']), self::dot($p['P']),
            self::text([$p['P'][0] + 14, $p['P'][1]], 'P'),
            self::angleLabel($p['U'], $p['Ur'], $p['P'], "{$a}°"), self::angleLabel($p['L'], $p['Lr'], $p['P'], "{$b}°"),
            self::angleLabel($p['P'], $p['U'], $p['L'], '?', true)
        );
    }

    /** A regular polygon of $n sides with three corners in a row named A, B, C and the diagonal CA drawn. */
    public static function polygonDiagonal(int $n): string {
        $points = [];
        for ($i = 0; $i < $n; $i++) {
            $at = deg2rad(90 + 360 / $n - $i * 360 / $n);          // A first, then B at the top, then C, going round
            $points[] = [cos($at), sin($at)];
        }
        [$p, $scale] = self::fit(['l' => [-1, 0], 'r' => [1, 0], 't' => [0, 1], 'b' => [0, -1]], [70, 36, 250, 192]);
        $center = self::midpoint($p['l'], $p['r']);
        $px = array_map(static fn(array $q): array => [$center[0] + $scale * $q[0], $center[1] - $scale * $q[1]], $points);
        return self::svg(
            "A regular polygon with $n sides. Three corners in a row are named A, B and C, and the diagonal from C to A is drawn.",
            self::polygon(...$px), self::line($px[0], $px[2]),
            self::pointLabel($px[0], $center, 'A'), self::pointLabel($px[1], $center, 'B'), self::pointLabel($px[2], $center, 'C')
        );
    }

    /** Triangle ABC with D on AB and E on AC, DE parallel to BC; AD, DB and DE are given and BC is asked. (A sketch.) */
    public static function parallelInTriangle(int $ad, int $db, int $de): string {
        $A = [160.0, 30.0];
        $B = [52.0, 186.0];
        $C = [282.0, 186.0];
        $t = max(0.34, min(0.72, $ad / ($ad + $db)));
        $D = [$A[0] + ($B[0] - $A[0]) * $t, $A[1] + ($B[1] - $A[1]) * $t];
        $E = [$A[0] + ($C[0] - $A[0]) * $t, $A[1] + ($C[1] - $A[1]) * $t];
        $mid = self::centroid($A, $B, $C);
        return self::svg(
            "Triangle ABC with D on side AB and E on side AC, and DE parallel to BC. AD is $ad, DB is $db and DE is $de. The length of BC is marked with a question mark.",
            self::polygon($A, $B, $C), self::line($D, $E),
            self::pointLabel($A, $mid, 'A'), self::pointLabel($B, $mid, 'B'), self::pointLabel($C, $mid, 'C'),
            self::text([$D[0] - 15, $D[1] + 2], 'D'), self::text([$E[0] + 15, $E[1] + 2], 'E'),
            self::sideLabel($A, $D, $C, (string)$ad, 14), self::sideLabel($D, $B, $C, (string)$db, 14),
            self::sideLabel($D, $E, self::midpoint($B, $C), (string)$de), self::sideLabel($B, $C, $A, '?', 14, true)
        );
    }

    /**
     * An angle with its corner on a circle, cutting off an arc of 2 × $half degrees.
     * $ask 'angle': the arc is given and the angle asked. $ask 'central': the angle
     * is given, and the central angle on the same arc is drawn and asked.
     */
    public static function inscribedAngle(int $half, string $ask): string {
        [$p, $scale] = self::fit(['l' => [-1, 0], 'r' => [1, 0], 't' => [0, 1], 'b' => [0, -1]], [84, 30, 236, 182]);
        $O = self::midpoint($p['l'], $p['r']);
        $on = static fn(float $deg): array => [$O[0] + $scale * cos(deg2rad($deg)), $O[1] - $scale * sin(deg2rad($deg))];
        $drawn = max(28, min(80, $half));                    // a very small or very large arc is drawn less so, to leave room for the labels
        $P = $on(-90 - $drawn);
        $Q = $on(-90 + $drawn);
        $V = $on(105);
        $arc = '<path d="M' . self::n($P[0]) . ' ' . self::n($P[1]) . ' A' . self::n($scale) . ' ' . self::n($scale) . ' 0 0 0 ' . self::n($Q[0]) . ' ' . self::n($Q[1])
             . '" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>';
        $parts = [self::circle($O, $scale), $arc, self::line($V, $P), self::line($V, $Q)];
        if ($ask === 'angle') {
            $parts[] = self::text([$O[0], $O[1] + $scale + 18], (2 * $half) . '°');
            $parts[] = self::angleLabel($V, $P, $Q, '?', true);
            $label = 'A circle. An angle with its corner on the circle cuts off an arc of ' . (2 * $half) . ' degrees. The angle is marked with a question mark.';
        } else {
            $parts[] = self::line($O, $P);
            $parts[] = self::line($O, $Q);
            $parts[] = self::dot($O);
            $parts[] = self::angleLabel($V, $P, $Q, "{$half}°");
            $parts[] = self::angleLabel($O, $P, $Q, '?', true);
            $label = "A circle. An angle of $half degrees has its corner on the circle. From the ends of the arc it cuts off, two radii go to the center; the angle between them is marked with a question mark.";
        }
        return self::svg($label, ...$parts);
    }

    /** A triangle in a circle with one side a diameter of length $h and another side $side; the last side is asked. */
    public static function triangleOnDiameter(int $h, int $side): string {
        $at = acos($side / $h);
        $A = [-1.0, 0.0];
        $B = [1.0, 0.0];
        $C = [-1 + (2 * $side / $h) * cos($at), (2 * $side / $h) * sin($at)];
        [$p, $scale] = self::fit(['A' => $A, 'B' => $B, 'C' => $C, 't' => [0, 1], 'b' => [0, -1]], [84, 34, 236, 186]);
        $O = self::midpoint($p['A'], $p['B']);
        return self::svg(
            "A circle with a triangle inside it. One side of the triangle is a diameter of length $h; the third corner is on the circle. Another side is $side, and the last side is marked with a question mark.",
            self::circle($O, $scale), self::polygon($p['A'], $p['B'], $p['C']), self::dot($O),
            self::sideLabel($p['A'], $p['B'], $p['C'], (string)$h),
            self::text(self::beyond($O, self::midpoint($p['A'], $p['C']), $scale + 14), (string)$side),
            self::text(self::beyond($O, self::midpoint($p['C'], $p['B']), $scale + 14), '?', true)
        );
    }

    /** Chords AB and CD crossing at P inside a circle: AP, PB and CP are given and PD is asked. (A sketch.) */
    public static function crossingChords(int $ap, int $pb, int $cp): string {
        $O = [160.0, 110.0];
        $r = 82.0;
        $on = static fn(float $deg): array => [$O[0] + $r * cos(deg2rad($deg)), $O[1] - $r * sin(deg2rad($deg))];
        [$A, $B, $C, $D] = [$on(165), $on(-20), $on(105), $on(-115)];
        $P = self::crossing($A, $B, $C, $D);
        return self::svg(
            "A circle with two chords, AB and CD, crossing at a point P inside it. AP is $ap, PB is $pb and CP is $cp. The length of PD is marked with a question mark.",
            self::circle($O, $r), self::line($A, $B), self::line($C, $D), self::dot($P),
            self::pointLabel($A, $O, 'A'), self::pointLabel($B, $O, 'B'), self::pointLabel($C, $O, 'C'), self::pointLabel($D, $O, 'D'),
            self::angleLabel($P, $B, $D, 'P'),
            self::sideLabel($A, $P, $D, (string)$ap), self::sideLabel($P, $B, $C, (string)$pb),
            self::sideLabel($C, $P, $A, (string)$cp), self::sideLabel($P, $D, $B, '?', 12, true)
        );
    }

    /** From P outside a circle: a tangent of length $tangent to T, and a line that cuts the circle at A and then B, with PA = $pa. (A sketch.) */
    public static function tangentSecant(int $tangent, int $pa): string {
        [$O, $r, $P] = [[208.0, 106.0], 70.0, [26.0, 150.0]];
        [$T] = self::throughCircle($P, $O, $r, -1.0);
        [$A, $B] = self::throughCircle($P, $O, $r, 0.5);
        return self::svg(
            "A circle and a point P outside it. A tangent of length $tangent goes from P to the circle at T. A second line from P cuts the circle at A and then at B; PA is $pa.",
            self::circle($O, $r), self::line($P, $T), self::line($P, $B), self::dot($A), self::dot($B), self::dot($T),
            self::text([$P[0] - 4, $P[1] + 16], 'P'), self::pointLabel($T, $O, 'T'), self::pointLabel($B, $O, 'B'),
            self::sideLabel($A, $B, $T, 'A', 13, false, 0.0),
            self::sideLabel($P, $T, $O, (string)$tangent), self::sideLabel($P, $A, $T, (string)$pa)
        );
    }

    /** From P outside a circle, two lines that each cut it twice: at A then B, and at C then D. PA and PC are written on. (A sketch.) */
    public static function twoSecants(int $pa, int $pc): string {
        [$O, $r, $P] = [[208.0, 110.0], 70.0, [26.0, 110.0]];
        [$A, $B] = self::throughCircle($P, $O, $r, -0.6);
        [$C, $D] = self::throughCircle($P, $O, $r, 0.6);
        return self::svg(
            "A circle and a point P outside it. One line from P cuts the circle at A and then at B; another cuts it at C and then at D. PA is $pa and PC is $pc.",
            self::circle($O, $r), self::line($P, $B), self::line($P, $D), self::dot($A), self::dot($B), self::dot($C), self::dot($D),
            self::text([$P[0] - 12, $P[1]], 'P'), self::pointLabel($B, $O, 'B'), self::pointLabel($D, $O, 'D'),
            self::sideLabel($A, $B, $O, 'A', 13, false, 0.0), self::sideLabel($C, $D, $O, 'C', 13, false, 0.0),
            self::sideLabel($P, $A, $O, (string)$pa), self::sideLabel($P, $C, $O, (string)$pc)
        );
    }

    /** A circle with center O, a point P outside it and a tangent PT. Each of the radius, the tangent and OP is its length, or '?' for the one asked. (A sketch.) */
    public static function tangentAndRadius(string $radius, string $tangent, string $toCenter): string {
        [$O, $r, $P] = [[214.0, 122.0], 64.0, [30.0, 160.0]];
        [$T] = self::throughCircle($P, $O, $r, -1.0);
        return self::svg(
            'A circle with center O and a point P outside it. A tangent goes from P to the circle at T; the radius OT and the segment OP are drawn. The radius is '
                . self::spoken($radius) . ', the tangent is ' . self::spoken($tangent) . ' and OP is ' . self::spoken($toCenter) . '.',
            self::circle($O, $r), self::line($P, $T), self::line($O, $T), self::line($P, $O), self::dot($O),
            self::text([$P[0] - 4, $P[1] + 16], 'P'), self::pointLabel($T, $O, 'T'), self::text([$O[0] + 14, $O[1] + 4], 'O'),
            self::sideLabel($O, $T, $P, $radius, 12, $radius === '?'), self::sideLabel($P, $T, $O, $tangent, 12, $tangent === '?'),
            self::sideLabel($P, $O, $T, $toCenter, 12, $toCenter === '?')
        );
    }

    /** Triangle ABC with sides $ab, $ac and $bc, and the bisector of angle A meeting BC at D; BD is asked. */
    public static function angleBisector(int $ab, int $ac, int $bc): string {
        $x = ($ab * $ab - $ac * $ac + $bc * $bc) / (2 * $bc);
        $y = max(sqrt(max($ab * $ab - $x * $x, 0.0)), 0.3 * $bc);         // a nearly flat triangle is drawn taller than it is, so it can be read
        $bd = $bc * $ab / ($ab + $ac);
        [$p] = self::fit(['A' => [$x, $y], 'B' => [0, 0], 'C' => [$bc, 0], 'D' => [$bd, 0]], [40, 30, 280, 160]);
        $mid = self::centroid($p['A'], $p['B'], $p['C']);
        return self::svg(
            "Triangle ABC with AB equal to $ab, AC equal to $ac and BC equal to $bc. A segment from A meets side BC at D. The length of BD is marked with a question mark.",
            self::polygon($p['A'], $p['B'], $p['C']), self::line($p['A'], $p['D']),
            self::pointLabel($p['A'], $mid, 'A'), self::pointLabel($p['B'], $mid, 'B'), self::pointLabel($p['C'], $mid, 'C'),
            self::text([$p['D'][0] + 9, $p['D'][1] + 14], 'D'),
            self::sideLabel($p['A'], $p['B'], $p['C'], (string)$ab), self::sideLabel($p['A'], $p['C'], $p['B'], (string)$ac),
            self::sideLabel($p['B'], $p['D'], $p['A'], '?', 13, true),
            self::text([($p['B'][0] + $p['C'][0]) / 2, $p['B'][1] + 36], "BC = $bc")
        );
    }

    /** A triangle with its three medians, meeting at a point. */
    public static function medians(): string {
        $A = [140.0, 30.0];
        $B = [40.0, 186.0];
        $C = [290.0, 186.0];
        return self::svg(
            'A triangle with its three medians drawn: each goes from a corner to the midpoint of the opposite side, and the three meet at one point.',
            self::polygon($A, $B, $C), self::line($A, self::midpoint($B, $C)), self::line($B, self::midpoint($A, $C)), self::line($C, self::midpoint($A, $B)),
            self::dot(self::centroid($A, $B, $C)), self::dot(self::midpoint($B, $C)), self::dot(self::midpoint($A, $C)), self::dot(self::midpoint($A, $B))
        );
    }

    /** A rectangle $long by $short with a triangle on one long side, its third corner on the opposite side. */
    public static function triangleInRectangle(int $long, int $short): string {
        [$p] = self::fit(['a' => [0, 0], 'b' => [$long, 0], 'c' => [$long, $short], 'd' => [0, $short], 'top' => [0.62 * $long, $short]], [50, 30, 280, 178]);
        return self::svg(
            "A rectangle $long by $short. A triangle has one long side of the rectangle as its base, and its third corner on the opposite side.",
            self::polygon($p['a'], $p['b'], $p['c'], $p['d']), self::line($p['a'], $p['top']), self::line($p['b'], $p['top']),
            self::sideLabel($p['a'], $p['b'], $p['top'], (string)$long, 15), self::sideLabel($p['a'], $p['d'], $p['b'], (string)$short, 15)
        );
    }

    // ---------- geometry ----------

    /**
     * Points given with y going up, moved and scaled (keeping the shape) to sit in the middle of $box.
     * @param array<string, array{0: float|int, 1: float|int}> $points
     * @return array{0: array<string, array{0: float, 1: float}>, 1: float} the points on the page, and how many pixels one unit became
     */
    private static function fit(array $points, array $box = self::BOX): array {
        $xs = array_column($points, 0);
        $ys = array_column($points, 1);
        $scale = min(($box[2] - $box[0]) / max(max($xs) - min($xs), 1e-9), ($box[3] - $box[1]) / max(max($ys) - min($ys), 1e-9));
        $dx = ($box[0] + $box[2]) / 2 - $scale * (min($xs) + max($xs)) / 2;
        $dy = ($box[1] + $box[3]) / 2 + $scale * (min($ys) + max($ys)) / 2;
        $out = [];
        foreach ($points as $name => $q) {
            $out[$name] = [$dx + $scale * $q[0], $dy - $scale * $q[1]];
        }
        return [$out, $scale];
    }

    private static function dist(array $p, array $q): float {
        return hypot($q[0] - $p[0], $q[1] - $p[1]);
    }

    private static function midpoint(array $p, array $q): array {
        return [($p[0] + $q[0]) / 2, ($p[1] + $q[1]) / 2];
    }

    private static function centroid(array $a, array $b, array $c): array {
        return [($a[0] + $b[0] + $c[0]) / 3, ($a[1] + $b[1] + $c[1]) / 3];
    }

    /** The point $far from $from, in the direction of $through. */
    private static function beyond(array $from, array $through, float $far): array {
        $d = max(self::dist($from, $through), 1e-9);
        return [$from[0] + ($through[0] - $from[0]) * $far / $d, $from[1] + ($through[1] - $from[1]) * $far / $d];
    }

    /** Where line AB crosses line CD. */
    private static function crossing(array $a, array $b, array $c, array $d): array {
        $den = ($a[0] - $b[0]) * ($c[1] - $d[1]) - ($a[1] - $b[1]) * ($c[0] - $d[0]);
        $t = (($a[0] - $c[0]) * ($c[1] - $d[1]) - ($a[1] - $c[1]) * ($c[0] - $d[0])) / $den;
        return [$a[0] + $t * ($b[0] - $a[0]), $a[1] + $t * ($b[1] - $a[1])];
    }

    /**
     * Where a line from $p meets the circle. $turn says which line, as a share of the way from
     * the line through the center (0) to a tangent (1 on one side, -1 on the other).
     * @return array[] the near point and the far one (the same point, for a tangent)
     */
    private static function throughCircle(array $p, array $center, float $r, float $turn): array {
        $d = self::dist($p, $center);
        $angle = atan2($center[1] - $p[1], $center[0] - $p[0]) + $turn * asin($r / $d);
        $u = [cos($angle), sin($angle)];
        $along = ($center[0] - $p[0]) * $u[0] + ($center[1] - $p[1]) * $u[1];
        $half = sqrt(max($r * $r - ($d * $d - $along * $along), 0.0));
        return [
            [$p[0] + ($along - $half) * $u[0], $p[1] + ($along - $half) * $u[1]],
            [$p[0] + ($along + $half) * $u[0], $p[1] + ($along + $half) * $u[1]],
        ];
    }

    // ---------- drawing ----------

    private static function n(float $v): string {
        return (string)round($v, 1);
    }

    private static function svg(string $label, string ...$parts): string {
        return '<svg class="pg-figure-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . self::W . ' ' . self::H . '" role="img" aria-label="'
             . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '">' . implode('', $parts) . '</svg>';
    }

    private static function line(array $p, array $q): string {
        return '<line x1="' . self::n($p[0]) . '" y1="' . self::n($p[1]) . '" x2="' . self::n($q[0]) . '" y2="' . self::n($q[1])
             . '" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>';
    }

    private static function polygon(array ...$points): string {
        return '<polygon points="' . implode(' ', array_map(static fn(array $p): string => self::n($p[0]) . ',' . self::n($p[1]), $points))
             . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>';
    }

    private static function circle(array $center, float $r): string {
        return '<circle cx="' . self::n($center[0]) . '" cy="' . self::n($center[1]) . '" r="' . self::n($r) . '" fill="none" stroke="currentColor" stroke-width="2"/>';
    }

    private static function dot(array $p): string {
        return '<circle cx="' . self::n($p[0]) . '" cy="' . self::n($p[1]) . '" r="3" fill="currentColor"/>';
    }

    /** Words centered on a point; $asked marks the "?" that stands for the answer. */
    private static function text(array $p, string $words, bool $asked = false): string {
        return '<text x="' . self::n($p[0]) . '" y="' . self::n($p[1]) . '" text-anchor="middle" dominant-baseline="central" fill="currentColor"'
             . ($asked ? ' class="pg-figure-ask" font-weight="700" font-size="18"' : ' font-size="15"') . '>' . htmlspecialchars($words, ENT_QUOTES, 'UTF-8') . '</text>';
    }

    /** A corner's name, just outside it (on the far side from $inside). */
    private static function pointLabel(array $p, array $inside, string $name, float $far = 15): string {
        return self::text(self::beyond($p, [2 * $p[0] - $inside[0], 2 * $p[1] - $inside[1]], $far), $name);
    }

    /** Words inside the angle at $corner between the directions to $p and $q: further out the narrower the angle. */
    private static function angleLabel(array $corner, array $p, array $q, string $words, bool $asked = false): string {
        $a = self::beyond($corner, $p, 1);
        $b = self::beyond($corner, $q, 1);
        $between = [$a[0] + $b[0] - $corner[0], $a[1] + $b[1] - $corner[1]];
        $halfAngle = asin(min(1.0, self::dist($a, $b) / 2));
        if (self::dist($corner, $between) < 1e-6) {                 // a straight angle: straight out from the line
            $between = [$corner[0] - ($a[1] - $corner[1]), $corner[1] + ($a[0] - $corner[0])];
        }
        return self::text(self::beyond($corner, $between, max(21.0, min(48.0, 15 / max(sin($halfAngle), 0.05)))), $words, $asked);
    }

    /**
     * Words beside the segment PQ, on the far side from $away. $where is how far along
     * the segment they go (0.5 is the middle; 0 puts them beside P).
     */
    private static function sideLabel(array $p, array $q, array $away, string $words, float $off = 12, bool $asked = false, float $where = 0.5): string {
        $at = [$p[0] + ($q[0] - $p[0]) * $where, $p[1] + ($q[1] - $p[1]) * $where];
        $len = max(self::dist($p, $q), 1e-9);
        $normal = [-($q[1] - $p[1]) / $len, ($q[0] - $p[0]) / $len];
        if ($normal[0] * ($at[0] - $away[0]) + $normal[1] * ($at[1] - $away[1]) < 0) {
            $normal = [-$normal[0], -$normal[1]];
        }
        return self::text([$at[0] + $off * $normal[0], $at[1] + $off * $normal[1]], $words, $asked);
    }

    private static function spoken(string $length): string {
        return $length === '?' ? 'marked with a question mark' : $length;
    }
}
