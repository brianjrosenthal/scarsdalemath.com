<?php
declare(strict_types=1);

require_once __DIR__ . '/MathAnswer.php';
require_once __DIR__ . '/GeometryBanks.php';
require_once __DIR__ . '/GeometryLessons.php';
require_once __DIR__ . '/GeometryFigures.php';
require_once __DIR__ . '/GeometryLogic.php';
require_once __DIR__ . '/GeometrySystems.php';
require_once __DIR__ . '/GeometryPlane.php';
require_once __DIR__ . '/GeometryCircles.php';
require_once __DIR__ . '/GeometrySolids.php';
require_once __DIR__ . '/GeometryCoordinates.php';
require_once __DIR__ . '/GeometryLocus.php';
require_once __DIR__ . '/GeometryCenters.php';

/**
 * "Honors Geometry: Hardest Parts" ('geo' in PuzzleGameSkills::CURRICULA):
 * the parts of a high school honors geometry course (Scarsdale High School's
 * Math 424, whose curriculum guide the units follow) that are hardest for
 * someone who has already taken an ordinary geometry class, for a student
 * getting ready to place out of the course: logic and its named laws,
 * mathematical systems (groups and fields), what an axiomatic system is,
 * the less obvious parts of triangles, quadrilaterals and similarity,
 * circles, solids (frustums, where the formulas come from), coordinate
 * proofs, and locus and construction. Every level is open from the start.
 *
 * Almost every answer is one of five choices (one try); a number is typed.
 * A level is made by a function (gen_...(), in the Geometry... traits, a
 * unit or two to a file), by a bank of questions written by hand
 * (GeometryBanks::BANKS, under the level's key), or by both. A bank's
 * answers are checked by nothing: work a new question out twice. What can
 * be computed is: the logic by truth tables, the rest from the numbers.
 * A puzzle may carry 'given' (its numbers, for the tests to work the
 * answer out again another way); the browser is never sent it.
 *
 * TO ADD A LEVEL: add it to SKILLS (with its 'unit'), write
 * gen_{key without the prefix}() or give it a bank, and add a
 * GeometryLessons::LESSONS entry. Never rename a key.
 */
final class GeometryPuzzles {
    use GeometryLogic;
    use GeometrySystems;
    use GeometryPlane;
    use GeometryCircles;
    use GeometrySolids;
    use GeometryCoordinates;
    use GeometryLocus;
    use GeometryCenters;

    public const PREFIX = 'geo_';

    /** The units, in order: key => name. */
    public const UNITS = [
        'logic' => 'Logic',
        'systems' => 'Mathematical systems: groups and fields',
        'axioms' => 'Axiomatic systems and the first theorems',
        'triangles' => 'Congruent triangles',
        'quads' => 'Quadrilaterals and similarity',
        'circles' => 'Circles',
        'solids' => 'Solid geometry',
        'coordinates' => 'Coordinate geometry',
        'locus' => 'Locus and construction',
        'centers' => 'The four centers of a triangle',
        'probability' => 'Probability',
    ];

    /** @var array<string,array{unit:string,title:string,trick:string}> */
    public const SKILLS = [
        'geo_logic_forms' => ['unit' => 'logic', 'title' => 'Converse, inverse, contrapositive',
            'trick' => 'From "if p, then q": the converse swaps (q → p), the inverse negates both (~p → ~q), the contrapositive does both (~q → ~p). A statement and its contrapositive are always true or false together; so are the converse and the inverse.'],
        'geo_logic_laws' => ['unit' => 'logic', 'title' => 'The laws of logic by name',
            'trick' => 'Detachment: p → q, p ∴ q. Modus Tollens: p → q, ~q ∴ ~p. Disjunctive Inference: p ∨ q, ~p ∴ q. Syllogism (the Chain Rule): p → q, q → r ∴ p → r. Contrapositive: p → q ∴ ~q → ~p. De Morgan: ~(p ∧ q) is ~p ∨ ~q, and ~(p ∨ q) is ~p ∧ ~q.'],
        'geo_logic_conclude' => ['unit' => 'logic', 'title' => 'What follows?',
            'trick' => 'Match the premises to a law. Two patterns look like laws and are not: p → q with q (the converse error) and p → q with ~p (the inverse error) prove nothing.'],
        'geo_logic_negate' => ['unit' => 'logic', 'title' => 'Negations',
            'trick' => 'The negation of p → q is p ∧ ~q ("p happens and q does not"), never another if-then. De Morgan: negate each part and switch ∧ with ∨. The negation of p ↔ q is p ↔ ~q.'],
        'geo_logic_truth' => ['unit' => 'logic', 'title' => 'Truth values and tautologies',
            'trick' => 'p → q is false only when p is true and q is false. p ↔ q is true when p and q match. A tautology is true in every row of its truth table; every law of logic, written as one if-then, is a tautology.'],
        'geo_logic_quantifiers' => ['unit' => 'logic', 'title' => 'Quantifiers',
            'trick' => '∀ means "for all", ∃ means "there exists". To negate, switch the quantifier and negate what follows: ~(∀x, p) is ∃x, ~p. So the negation of "all are" is "some are not", and the negation of "some are" is "none are".'],
        'geo_logic_proofs' => ['unit' => 'logic', 'title' => 'Logic proofs',
            'trick' => 'Work from the premises toward what is to be proved, one law at a time, and name the law. For an indirect proof, assume the negation of what you want and reach a contradiction.'],
        'geo_logic_algebra' => ['unit' => 'logic', 'title' => '"And", "or" and inequalities',
            'trick' => 'A product is negative when its factors have opposite signs: an "and" that gives the numbers between the roots. It is positive when they have the same sign: an "or", outside the roots. |x − c| < d is an "and"; |x − c| > d is an "or".'],

        'geo_sys_clock' => ['unit' => 'systems', 'title' => 'Clock arithmetic',
            'trick' => 'Mod n, keep only the remainder after dividing by n. The additive inverse of a is n − a. The multiplicative inverse of a is the number that times a leaves 1; dividing by a means multiplying by it. Not every number has one unless n is prime.'],
        'geo_sys_tables' => ['unit' => 'systems', 'title' => 'An operation from its table',
            'trick' => 'The identity is the element whose row and column repeat the headings. The inverse of x is the element that combines with x to give the identity. The operation is commutative when the table is symmetric about its main diagonal.'],
        'geo_sys_properties' => ['unit' => 'systems', 'title' => 'Closure, commutative, associative, identity, inverse',
            'trick' => 'Closure: the answer stays in the set. Commutative: order does not matter. Associative: grouping does not matter. Identity: an element that changes nothing. Inverse: what brings you back to the identity. One counterexample is enough to show a property fails.'],
        'geo_sys_groups' => ['unit' => 'systems', 'title' => 'Groups',
            'trick' => 'A group is a set with one operation that is closed and associative, has an identity, and has an inverse for every element. If it is commutative too it is a commutative (abelian) group. To show something is not a group, find the property that fails.'],
        'geo_sys_fields' => ['unit' => 'systems', 'title' => 'Fields',
            'trick' => 'A field has two operations: a commutative group under +, the nonzero elements a commutative group under ×, and × distributes over +. The rationals and the reals are fields; the integers are not (no multiplicative inverses). Arithmetic mod n is a field exactly when n is prime.'],
        'geo_sys_solve' => ['unit' => 'systems', 'title' => 'Solving equations in a group or a field',
            'trick' => 'Undo an operation with the inverse, on the same side of both sides: a ∗ x = b gives x = a⁻¹ ∗ b. Each step has a reason: associative, inverse, identity. Mod a number that is not prime, an equation can have several solutions or none.'],

        'geo_ax_structure' => ['unit' => 'axioms', 'title' => 'What an axiomatic system is',
            'trick' => 'Undefined terms (point, line, plane) come first; definitions are built from them; postulates (axioms) are accepted without proof; theorems are proved from all of those and from earlier theorems. A reason in a proof must be one of: given, definition, postulate, or a theorem already proved. Never the diagram.'],
        'geo_ax_postulates' => ['unit' => 'axioms', 'title' => 'The first postulates and properties',
            'trick' => 'Two points determine a line; three noncollinear points determine a plane; two planes meet in a line; two lines meet in one point. Segment and Angle Addition. Reflexive (a = a), symmetric (a = b gives b = a), transitive (a = b and b = c give a = c), substitution.'],
        'geo_ax_angles' => ['unit' => 'axioms', 'title' => 'Angle theorems with algebra',
            'trick' => 'Write the relationship as an equation: complements add to 90, supplements and linear pairs to 180, vertical angles are equal, a bisector makes two equal angles. Then solve, and check that the answer is a possible angle: a quadratic can give a root that is not.'],
        'geo_ax_parallel' => ['unit' => 'axioms', 'title' => 'Parallel lines: theorems and converses',
            'trick' => 'If the lines are parallel: alternate interior and corresponding angles are congruent, and same-side interior angles are supplementary. The converses PROVE lines parallel. Know which one you are using: "parallel, so angles" or "angles, so parallel".'],
        'geo_ax_polygons' => ['unit' => 'axioms', 'title' => 'Angles and diagonals of polygons',
            'trick' => 'Interior angles of an n-gon add to (n − 2) · 180. The exterior angles, one at each vertex, always add to 360, so each exterior angle of a regular n-gon is 360/n. Diagonals: n(n − 3)/2. An exterior angle of a triangle equals the sum of the two remote interior angles.'],
        'geo_ax_indirect' => ['unit' => 'axioms', 'title' => 'Indirect proof',
            'trick' => 'Assume the opposite of what you want to prove. Reason from it until something contradicts the given, a postulate, a theorem, or the assumption itself. Then the assumption is false, so the statement is true. The opposite of "at most one" is "at least two"; of "at least one", "none".'],

        'geo_tri_criteria' => ['unit' => 'triangles', 'title' => 'SSS, SAS, ASA, AAS, HL, or not enough',
            'trick' => 'Find where the given parts are. Two sides: the angle must be the one between them (SAS). Two angles: the side between them is ASA, any other side is AAS. Side-side-angle proves nothing unless the angle is a right angle (HL), and three angles never do.'],
        'geo_tri_aas' => ['unit' => 'triangles', 'title' => 'AAS, and why SSA fails',
            'trick' => 'AAS is a theorem: two pairs of congruent angles make the third pair congruent, so ASA applies. The side must be a CORRESPONDING side (opposite the same angle in both). SSA fails because the side can swing to two positions; it works only for a right angle (HL).'],
        'geo_tri_proofs' => ['unit' => 'triangles', 'title' => 'Overlapping triangles and double congruence',
            'trick' => 'Pick out the two triangles that contain what you want. Shared sides and shared angles are congruent to themselves (reflexive). If a part you need is missing, get it from another pair of triangles first, by CPCTC: a double congruence.'],
        'geo_tri_isosceles' => ['unit' => 'triangles', 'title' => 'Isosceles triangles and special segments',
            'trick' => 'Equal sides are opposite equal angles, and the converse. A median goes to a midpoint; an altitude is perpendicular to a side; from the vertex of an isosceles triangle they are the same segment, which also bisects the vertex angle.'],
        'geo_tri_inequalities' => ['unit' => 'triangles', 'title' => 'Inequalities in triangles',
            'trick' => 'Any two sides add to more than the third, so the third side is between the difference and the sum of the other two. The longer side is opposite the larger angle. Hinge Theorem: with two sides fixed, a bigger included angle means a longer third side.'],

        'geo_quad_properties' => ['unit' => 'quads', 'title' => 'Which quadrilateral? What is enough?',
            'trick' => 'Parallelogram: diagonals bisect each other. Rectangle: also congruent diagonals. Rhombus: also perpendicular diagonals that bisect the angles. One pair of sides both parallel and congruent is enough for a parallelogram; one pair parallel and the other pair congruent is not.'],
        'geo_quad_calc' => ['unit' => 'quads', 'title' => 'Rhombuses, trapezoids and midsegments',
            'trick' => 'Rhombus: area is ½ · d₁ · d₂, and the half-diagonals are the legs of a right triangle whose hypotenuse is a side. Trapezoid: the median is half the sum of the bases. Triangle: the segment joining two midpoints is parallel to the third side and half of it.'],
        'geo_sim_proportions' => ['unit' => 'quads', 'title' => 'Proportions and similar triangles',
            'trick' => 'A line parallel to a side cuts the other two sides proportionally, but the parallel segment itself goes with the WHOLE side. An angle bisector divides the opposite side in the ratio of the other two sides. Scale factor a : b gives perimeters a : b and areas a² : b².'],
        'geo_sim_right' => ['unit' => 'quads', 'title' => 'Right triangles and similarity',
            'trick' => 'The altitude to the hypotenuse is the geometric mean of the two segments it makes (h² = xy); each leg is the geometric mean of the whole hypotenuse and the segment next to it. 45-45-90: legs s, hypotenuse s√2. 30-60-90: s, s√3, 2s.'],

        'geo_circ_tangents' => ['unit' => 'circles', 'title' => 'Tangents',
            'trick' => 'A tangent is perpendicular to the radius at the point of tangency, so there is a right triangle: radius, tangent segment, and the distance to the center. The two tangent segments from one point are congruent. For a common tangent of two circles, the leg is the difference (external) or the sum (internal) of the radii.'],
        'geo_circ_arcs' => ['unit' => 'circles', 'title' => 'Arcs, central angles and chords',
            'trick' => 'A central angle equals its arc. A radius to the midpoint of a chord is perpendicular to it: (half the chord)² + (distance from center)² = r². Arc length and sector area are the same fraction of the circle as the angle is of 360.'],
        'geo_circ_inscribed' => ['unit' => 'circles', 'title' => 'Inscribed angles',
            'trick' => 'An inscribed angle is half its intercepted arc, so an angle in a semicircle is 90°, inscribed angles on the same arc are equal, and opposite angles of an inscribed quadrilateral add to 180°. The angle between a tangent and a chord is half its arc too.'],
        'geo_circ_other' => ['unit' => 'circles', 'title' => 'Angles inside and outside a circle',
            'trick' => 'Vertex at the center: the arc. On the circle: half the arc. Inside: half the SUM of the two arcs. Outside (two secants, a secant and a tangent, two tangents): half the DIFFERENCE of the two arcs.'],
        'geo_circ_segments' => ['unit' => 'circles', 'title' => 'Lengths of chords, secants and tangents',
            'trick' => 'Two chords: piece × piece = piece × piece. Two secants from one point: outside × whole = outside × whole. A tangent and a secant: tangent² = outside × whole. Always the WHOLE secant, not just the chord inside.'],
        'geo_circ_review' => ['unit' => 'circles', 'title' => 'Circles: everything together',
            'trick' => 'Decide first where the vertex is (center, on, inside, outside) for an angle, or which segments multiply for a length. Then look for the right angle: a radius with a tangent, a radius with the midpoint of a chord, an angle in a semicircle.'],

        'geo_solid_prisms' => ['unit' => 'solids', 'title' => 'Prisms and cylinders',
            'trick' => 'Lateral area = perimeter of base × height; total area adds the two bases; volume = area of base × height. For a cylinder that is 2πrh, 2πrh + 2πr², and πr²h. The diagonal of a box is √(l² + w² + h²).'],
        'geo_solid_pyramids' => ['unit' => 'solids', 'title' => 'Pyramids and cones',
            'trick' => 'Volume = ⅓ × base × height. Lateral area uses the SLANT height: ½ × perimeter × slant height for a regular pyramid, πrl for a cone. Height, slant height and half the base edge (or the radius) make a right triangle.'],
        'geo_solid_derive' => ['unit' => 'solids', 'title' => 'Where the formulas come from',
            'trick' => 'A prism cuts into three pyramids of equal volume, which is where the ⅓ comes from. Cavalieri: equal cross sections at every height mean equal volumes. A hemisphere matches a cylinder with a cone removed, giving ⅔πr³, so a sphere is 4/3 πr³.'],
        'geo_solid_frustum' => ['unit' => 'solids', 'title' => 'The frustum',
            'trick' => 'A frustum is a cone or pyramid with its top cut off by a plane parallel to the base. Volume: (h/3)(B₁ + B₂ + √(B₁B₂)), which for a cone is (πh/3)(R² + Rr + r²). Or subtract the small similar cone from the whole one. Slant height: √(h² + (R − r)²).'],
        'geo_solid_similar' => ['unit' => 'solids', 'title' => 'Areas and volumes of similar solids',
            'trick' => 'If lengths are in the ratio a : b, then areas are a² : b² and volumes a³ : b³. Going backwards, take the square root of an area ratio or the cube root of a volume ratio to get the scale factor first.'],

        'geo_coord_lines' => ['unit' => 'coordinates', 'title' => 'Perpendicular bisectors, altitudes and medians',
            'trick' => 'Find the slope of the side, and the midpoint if you need it. A median goes through a vertex and the midpoint of the opposite side. An altitude goes through a vertex with the negative reciprocal of the slope of the opposite side. A perpendicular bisector has that slope too, but goes through the midpoint.'],
        'geo_coord_proofs' => ['unit' => 'coordinates', 'title' => 'Coordinate proofs with numbers, and area',
            'trick' => 'Equal slopes: parallel. Slopes that multiply to −1: perpendicular. The distance formula: equal lengths. The midpoint formula: bisecting. For area, box the figure in a rectangle and subtract the corners, or use the shoelace formula.'],
        'geo_coord_variables' => ['unit' => 'coordinates', 'title' => 'Coordinate proofs with variables',
            'trick' => 'Place the figure to make the algebra easy: a vertex at the origin, a side on the x-axis, and 2a, 2b where you will need midpoints. But do not give it a property it does not have: a general parallelogram is (0, 0), (a, 0), (a + b, c), (b, c), not a rectangle.'],
        'geo_coord_inscribed' => ['unit' => 'coordinates', 'title' => 'The inscribed angle, proved with coordinates',
            'trick' => 'Circle x² + y² = r², diameter from A(−r, 0) to B(r, 0), P(x, y) on the circle. The slopes of PA and PB are y/(x + r) and y/(x − r); their product is y²/(x² − r²), and since y² = r² − x² that is −1. So the angle at P is a right angle.'],

        'geo_locus_basic' => ['unit' => 'locus', 'title' => 'The basic loci',
            'trick' => 'A distance from a point: a circle. A distance from a line: two parallel lines. Equidistant from two points: the perpendicular bisector. Equidistant from two parallel lines: the line midway. Equidistant from two intersecting lines: the two angle bisectors. A locus is ALL the points that fit, and ONLY those.'],
        'geo_locus_coordinate' => ['unit' => 'locus', 'title' => 'Loci and circles on the coordinate plane',
            'trick' => 'The circle with center (h, k) and radius r is (x − h)² + (y − k)² = r²: the signs flip, and the right side is r squared. From x² + y² + Dx + Ey + F = 0, complete the square in x and in y. A tangent has the negative reciprocal of the slope of the radius to its point.'],
        'geo_locus_compound' => ['unit' => 'locus', 'title' => 'Compound loci',
            'trick' => 'Sketch each locus, then count where they cross. A circle and a line meet in 2, 1 or 0 points as the line is nearer than, exactly at, or farther than the radius from the center. A distance from a line gives TWO lines, so check both.'],
        'geo_locus_parabola' => ['unit' => 'locus', 'title' => 'The parabola as a locus',
            'trick' => 'A parabola is the set of points equidistant from a point (the focus) and a line (the directrix). Its vertex is halfway between them. With focus (0, p) and directrix y = −p it is x² = 4py; with focus (p, 0) and directrix x = −p it is y² = 4px.'],
        'geo_const_basic' => ['unit' => 'locus', 'title' => 'Basic constructions and why they work',
            'trick' => 'Every construction has a reason. Copying and bisecting an angle: SSS. The perpendicular bisector: two points each equidistant from the endpoints determine it. A parallel line: copy an angle, so that corresponding angles are congruent.'],
        'geo_const_centers' => ['unit' => 'locus', 'title' => 'Constructing altitudes, medians and the circles of a triangle; dividing a segment',
            'trick' => 'A median needs a midpoint: construct the perpendicular bisector of the side. An altitude is the perpendicular from a vertex to the LINE of the opposite side. To divide a segment into n congruent parts, mark n equal lengths on a ray and draw parallels. Two lines are enough to find any center.'],

        'geo_center_circum' => ['unit' => 'centers', 'title' => 'The circumcenter',
            'trick' => 'Where the perpendicular bisectors of the sides meet. It is equidistant from the three VERTICES, so it is the center of the circle through them. Acute: inside. Right: the midpoint of the hypotenuse (radius half the hypotenuse). Obtuse: outside. ∠BOC = 2 · ∠A.'],
        'geo_center_in' => ['unit' => 'centers', 'title' => 'The incenter',
            'trick' => 'Where the angle bisectors meet. It is equidistant from the three SIDES, so it is the center of the inscribed circle, and always inside. Area = ½ · r · perimeter. Right triangle: r = (a + b − c)/2. The two tangent segments from a vertex are congruent. ∠BIC = 90° + ½∠A.'],
        'geo_center_centroid' => ['unit' => 'centers', 'title' => 'The centroid',
            'trick' => 'Where the medians meet: the balance point, always inside. It is two thirds of the way from each vertex to the opposite midpoint (2 : 1). On the coordinate plane it is the average of the three vertices. The medians cut the triangle into six triangles of equal area.'],
        'geo_center_ortho' => ['unit' => 'centers', 'title' => 'The orthocenter',
            'trick' => 'Where the altitudes (or the lines they lie on) meet. Acute: inside. Right: at the vertex of the right angle. Obtuse: outside. ∠BHC = 180° − ∠A. Side × its altitude is the same for all three sides: twice the area.'],
        'geo_center_mix' => ['unit' => 'centers', 'title' => 'The four centers together',
            'trick' => 'Perpendicular bisectors: circumcenter (vertices). Angle bisectors: incenter (sides). Medians: centroid (2 : 1). Altitudes: orthocenter. Only the incenter and the centroid are always inside. In an equilateral triangle all four are one point; otherwise the circumcenter, centroid and orthocenter lie on one line.'],

        'geo_prob_or' => ['unit' => 'probability', 'title' => '"Or" and the counting principle',
            'trick' => 'P(A or B) = P(A) + P(B) − P(A and B): take away what was counted twice. If A and B cannot both happen, there is nothing to take away. For choices made one after another, multiply the numbers of ways.'],
    ];

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** @return string[] */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    /** @return array<int,array{question:string,steps:string[],answer:string}> */
    public static function examplesFor(string $skill): array {
        return array_map(static fn(array $e): array => ['question' => $e[0], 'steps' => $e[1], 'answer' => $e[2]], GeometryLessons::LESSONS[$skill] ?? []);
    }

    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no Honors Geometry level called ' . $skill . '.');
        }
        $method = 'gen_' . substr($skill, strlen(self::PREFIX));
        for ($try = 0; ; $try++) {
            $puzzle = method_exists(self::class, $method) ? self::$method() : self::bank($skill);
            if ($puzzle !== null || $try > 200) {
                break;
            }
        }
        if ($puzzle === null) {
            throw new RuntimeException('No problem could be made for ' . $skill . '.');
        }
        $puzzle['skill'] = $skill;
        return $puzzle;
    }

    private static function r(int $min, int $max): int {
        return PuzzleGameSkills::r($min, $max);
    }

    private static function pick(array $items) {
        return PuzzleGameSkills::pick($items);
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

    /**
     * A problem with five answers to choose from. $candidates are wrong answers as [what is shown, what it comes to]:
     * any that comes to the same as the right answer, or as another already taken, is left out. Null when fewer than
     * four are left (the caller then makes another problem).
     */
    private static function choices(string $kind, string $prompt, string $right, $rightKey, array $candidates, ?string $figure = null, ?array $given = null): ?array {
        $taken = [json_encode($rightKey) => true, 'text:' . $right => true];
        $wrong = [];
        foreach (self::shuffled($candidates) as [$text, $key]) {
            $id = json_encode($key);
            if (!isset($taken[$id]) && !isset($taken['text:' . $text]) && count($wrong) < 4) {
                $taken[$id] = true;
                $taken['text:' . $text] = true;
                $wrong[] = $text;
            }
        }
        if (count($wrong) < 4) {
            return null;
        }
        $options = self::shuffled([$right, ...$wrong]);
        $letter = chr(65 + (int)array_search($right, $options, true));
        return ['prompt' => $prompt, 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . $right . ')', 'tries' => 1, 'kind' => $kind]
             + ($figure !== null ? ['figure' => $figure, 'exact' => true] : []) + ($given !== null ? ['given' => $given] : []);
    }

    /** Five answers to choose from, each told apart by how it is written. @param string[] $wrong */
    private static function mc(string $kind, string $prompt, string $right, array $wrong, ?string $figure = null, ?array $given = null): ?array {
        return self::choices($kind, $prompt, $right, 'right', array_map(static fn(string $w): array => [$w, $w], array_values(array_unique($wrong))), $figure, $given);
    }

    /** Five answers to choose from: the wrong ones are all of $must (as far as four go), then enough of $rest. @param string[] $must @param string[] $rest */
    private static function mcFirst(string $kind, string $prompt, string $right, array $must, array $rest, ?string $figure = null, ?array $given = null): ?array {
        $wrong = [];
        foreach ([...self::shuffled($must), ...self::shuffled($rest)] as $text) {
            if ($text !== $right && !in_array($text, $wrong, true) && count($wrong) < 4) {
                $wrong[] = $text;
            }
        }
        return self::mc($kind, $prompt, $right, $wrong, $figure, $given);
    }

    /** Five numbers to choose from: $right and four of $wrong, each written by $write. */
    private static function numbers(string $kind, string $prompt, float $right, array $wrong, callable $write, ?string $figure = null, ?array $given = null): ?array {
        $key = static fn(float $v): float => round($v, 6) + 0.0;
        return self::choices($kind, $prompt, $write($right), $key($right), array_map(static fn($w): array => [$write((float)$w), $key((float)$w)], $wrong), $figure, $given);
    }

    /** Exactly these answers, the right one at $right. */
    private static function fixed(string $kind, string $prompt, array $options, int $right, bool $shuffle = true): array {
        $rightText = $options[$right];
        if ($shuffle) {
            $options = self::shuffled($options);
        }
        $letter = chr(65 + (int)array_search($rightText, $options, true));
        return ['prompt' => $prompt, 'choices' => $options, 'answer' => $letter, 'show' => $letter . ' (' . $rightText . ')', 'tries' => 1, 'kind' => $kind];
    }

    /** A problem answered by typing a whole number, a decimal or a fraction in lowest terms ("7", "4.5", "3/4"). */
    private static function typed(string $kind, string $prompt, $answer, ?string $figure = null, ?array $given = null): array {
        return ['prompt' => $prompt, 'answer' => (string)$answer, 'show' => (string)$answer, 'kind' => $kind]
             + ($figure !== null ? ['figure' => $figure, 'exact' => true] : []) + ($given !== null ? ['given' => $given] : []);
    }

    /** A problem answered by typing a number that may have π or a square root in it, which MathAnswer compares as a number. */
    private static function value(string $kind, string $prompt, float $value, string $show, ?array $given = null, string $hint = 'like 12π or 5√3'): array {
        return ['prompt' => $prompt, 'answer' => $show, 'show' => $show, 'kind' => $kind . ' typed', 'expect' => ['type' => 'value', 'value' => $value], 'keys' => ['π', '√', '/'], 'hint' => $hint]
             + ($given !== null ? ['given' => $given] : []);
    }

    /** A question from a level's bank: [the question, the answer, the wrong answers (four or more)]. Each is its own kind, so a round does not repeat one. */
    private static function bank(string $skill): ?array {
        $bank = GeometryBanks::BANKS[$skill];
        $at = self::r(0, count($bank) - 1);
        [$question, $right, $wrong] = $bank[$at];
        return self::mc('bank ' . $at, $question, $right, $wrong);
    }

    /** $num/$den × √$rad with the squares taken out and in lowest terms: "5√3", "√2/2", "7". */
    public static function surdText(int $num, int $den, int $rad): string {
        foreach ([2, 3, 5, 7] as $p) {
            while ($rad % ($p * $p) === 0) {
                $rad = intdiv($rad, $p * $p);
                $num *= $p;
            }
        }
        if ($num === 0) {
            return '0';
        }
        $g = self::gcd($num, $den);
        [$num, $den] = [intdiv($num, $g), intdiv($den, $g)];
        $body = $rad === 1 ? (string)abs($num) : (abs($num) === 1 ? '' : (string)abs($num)) . '√' . $rad;
        return ($num < 0 ? '−' : '') . $body . ($den === 1 ? '' : '/' . $den);
    }

    /** $num/$den × π: "6π", "3π/2", "π". */
    public static function piText(int $num, int $den = 1): string {
        $g = self::gcd($num, $den);
        [$num, $den] = [intdiv($num, $g), intdiv($den, $g)];
        return ($num === 1 ? '' : (string)$num) . 'π' . ($den === 1 ? '' : '/' . $den);
    }

    /** A fraction in lowest terms as the game reads one: "3/4", "5". */
    private static function frac(int $num, int $den): string {
        $g = self::gcd($num, $den);
        [$num, $den] = [intdiv($num, $g), intdiv($den, $g)];
        if ($den < 0) {
            [$num, $den] = [-$num, -$den];
        }
        return $den === 1 ? (string)$num : $num . '/' . $den;
    }
}
