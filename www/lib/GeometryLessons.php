<?php
declare(strict_types=1);

/**
 * The "Learn this skill first" pages of "Honors Geometry: Hardest Parts"
 * (GeometryPuzzles): level key => worked examples, each [the question, the
 * steps one line each, the answer]. In the order of GeometryPuzzles::SKILLS,
 * one entry for every level.
 */
final class GeometryLessons {

    public const LESSONS = [
        // ---- logic ----
        'geo_logic_forms' => [
            ['Converse, inverse and contrapositive of "If it is a square, then it is a rectangle"', ['Converse (swap): If it is a rectangle, then it is a square. False.', 'Inverse (negate both): If it is not a square, then it is not a rectangle. False.', 'Contrapositive (swap and negate): If it is not a rectangle, then it is not a square. True.', 'The statement and its contrapositive agree; the converse and the inverse agree with each other.'], 'Only the contrapositive is sure to be true with the statement'],
            ['The contrapositive of ~p → q', ['Swap and negate both parts: ~q → ~(~p).', 'Two negations cancel.'], '~q → p'],
        ],
        'geo_logic_laws' => [
            ['p → q;  ~q   ∴ ~p. Which law?', ['A conditional, and its conclusion is denied.', 'That denies the hypothesis: Modus Tollens.', 'Compare Detachment (modus ponens), where the hypothesis is affirmed: p → q; p ∴ q.'], 'Law of Modus Tollens'],
            ['"I will walk or I will take the bus. I will not walk. So I will take the bus." Which law?', ['The first premise is an "or": p ∨ q.', 'One part is denied: ~p.', 'So the other part must be true.'], 'Law of Disjunctive Inference'],
            ['The two patterns that are NOT laws', ['p → q; q ∴ p is the converse error: q can be true for another reason.', 'p → q; ~p ∴ ~q is the inverse error: q can still be true.', 'Each fails in the row of the truth table where p is false and q is true.'], 'Neither is valid'],
        ],
        'geo_logic_conclude' => [
            ['What follows from p → q, q → r and ~r?', ['Chain the two conditionals (Law of Syllogism): p → r.', 'r is denied, so by Modus Tollens p is denied.'], '~p'],
            ['What follows from "If it rains, the game is cancelled" and "The game is cancelled"?', ['This is p → q with q.', 'That is the converse error: the game may have been cancelled for another reason.'], 'No valid conclusion'],
        ],
        'geo_logic_negate' => [
            ['The negation of "If it is raining, then the ground is wet"', ['p → q is false only when p is true and q is false.', 'So its negation says exactly that: p ∧ ~q.', 'It is NOT another if-then statement.'], 'It is raining and the ground is not wet'],
            ['The negation of p ∨ ~q', ["De Morgan: negate each part and change ∨ to ∧.", '~p ∧ ~(~q).'], '~p ∧ q'],
        ],
        'geo_logic_truth' => [
            ['Is [(p → q) ∧ ~q] → ~p a tautology?', ['It could only be false if (p → q) ∧ ~q were true and ~p false.', '~p false means p is true; ~q true means q is false.', 'But then p → q is false, so the "if" part is false and the whole statement is true.', 'It is true in every row: this is why Modus Tollens is a valid law.'], 'Yes'],
            ['In how many of its 4 rows is ~p ∨ q true?', ['It is false only when ~p is false and q is false: p true, q false.', 'That is one row.'], '3 (the same rows as p → q)'],
        ],
        'geo_logic_quantifiers' => [
            ['The negation of "All squares are rectangles"', ['"All" becomes "some", and what is said is negated.', '~(∀x, p(x)) is ∃x, ~p(x).'], 'Some squares are not rectangles'],
            ['The negation of "Some primes are even"', ['"Some" becomes "all", and what is said is negated: all primes are not even.', 'Usually said as "no".'], 'No primes are even'],
        ],
        'geo_logic_proofs' => [
            ['Given: p ∨ q;  p → r;  ~r.   Prove: q', ['1. ~p, from p → r and ~r (Law of Modus Tollens).', '2. q, from p ∨ q and ~p (Law of Disjunctive Inference).'], 'q'],
            ['Prove indirectly: if n² is odd, then n is odd', ['Assume the opposite of the conclusion: n is even.', 'Then n = 2k, so n² = 4k², which is even.', 'That contradicts the given, that n² is odd. So the assumption is false.'], 'n is odd'],
        ],
        'geo_logic_algebra' => [
            ['Solve x² − 5x + 6 < 0', ['Factor: (x − 2)(x − 3) < 0.', 'A product is negative when the factors have opposite signs.', 'x − 2 > 0 AND x − 3 < 0 gives x > 2 and x < 3. (The other way round, x < 2 and x > 3, is impossible.)'], '2 < x < 3'],
            ['Solve |x − 1| > 4', ['The distance from 1 is more than 4.', 'x − 1 > 4 OR x − 1 < −4.'], 'x < −3 or x > 5'],
        ],
        // ---- mathematical systems ----
        'geo_sys_clock' => [
            ['In arithmetic mod 7, what is 3 ÷ 5?', ['Dividing by 5 means multiplying by the multiplicative inverse of 5.', '5 × 3 = 15, which is 1 mod 7. So the inverse of 5 is 3.', '3 × 3 = 9, which is 2 mod 7.', 'Check: 2 × 5 = 10, which is 3 mod 7.'], '2'],
            ['In arithmetic mod 12, what is 4 − 9?', ['4 − 9 = −5.', 'Add 12 to come back into 0 to 11.'], '7'],
        ],
        'geo_sys_tables' => [
            ['Finding the identity and an inverse from a table', ['The identity e is the element whose row is the same as the headings across the top, and whose column is the same as the headings down the side.', 'To find the inverse of x, look along the row of x for e: the heading of that column is the inverse.', 'If the table is its own mirror image in the diagonal from top left to bottom right, the operation is commutative.'], 'Read them off the table'],
        ],
        'geo_sys_properties' => [
            ['Is a ∗ b = a + b − 1 on the integers commutative? What is its identity?', ['a + b − 1 = b + a − 1, so it is commutative.', 'Identity: a ∗ e = a means a + e − 1 = a, so e = 1.', 'Check: 5 ∗ 1 = 5 + 1 − 1 = 5.'], 'Commutative, with identity 1'],
            ['Show that the odd integers are not closed under addition', ['One counterexample is enough.', '3 + 5 = 8, and 8 is not odd.'], 'Not closed'],
        ],
        'geo_sys_groups' => [
            ['Is {1, 2, 3, 4} under multiplication mod 5 a group?', ['Closed: every product mod 5 is again 1, 2, 3 or 4 (never 0, because 5 is prime).', 'Associative: multiplication is.', 'Identity: 1.', 'Inverses: 1 × 1 = 1, 2 × 3 = 6 = 1, 4 × 4 = 16 = 1.'], 'Yes, and it is commutative'],
            ['Why are the integers under multiplication not a group?', ['Closed, associative, identity 1: all fine.', 'But 2 has no inverse: no integer times 2 is 1.'], 'The inverse property fails'],
        ],
        'geo_sys_fields' => [
            ['Is arithmetic mod 6 a field?', ['Under + it is a commutative group. The trouble is ×.', '2 × 3 = 0 although neither is 0.', 'So 2 has no multiplicative inverse: none of 2 × 1, 2 × 2, ..., 2 × 5 is 1.'], 'No. Arithmetic mod n is a field only when n is prime'],
            ['Why is a · 0 = 0 in every field?', ['a · 0 = a · (0 + 0), since 0 is the additive identity.', '= a · 0 + a · 0, by the distributive property.', 'Add the additive inverse of a · 0 to both sides: 0 = a · 0.'], 'It follows from the distributive property'],
        ],
        'geo_sys_solve' => [
            ['Solve a ∗ x = b in a group, with reasons', ['a⁻¹ ∗ (a ∗ x) = a⁻¹ ∗ b: combine both sides with a⁻¹ on the left.', '(a⁻¹ ∗ a) ∗ x = a⁻¹ ∗ b: associative property.', 'e ∗ x = a⁻¹ ∗ b: inverse property.', 'x = a⁻¹ ∗ b: identity property.'], 'x = a⁻¹ ∗ b'],
            ['Solve 3x + 4 = 2 in arithmetic mod 7', ['Add the additive inverse of 4, which is 3: 3x = 5.', 'Multiply by the multiplicative inverse of 3, which is 5 (3 × 5 = 15 = 1): x = 25 = 4.', 'Check: 3 × 4 + 4 = 16 = 2.'], 'x = 4'],
        ],
        // ---- axiomatic systems ----
        'geo_ax_structure' => [
            ['Sort these: "point"; "a midpoint divides a segment into two congruent segments"; "two points determine a line"; "vertical angles are congruent"', ['"Point" is an undefined term: everything starts from it.', 'The statement about a midpoint is a definition: it says what a word means.', '"Two points determine a line" is a postulate: accepted without proof.', '"Vertical angles are congruent" is a theorem: it is proved.'], 'Undefined term, definition, postulate, theorem'],
            ['Which reasons may appear in a proof?', ['The given.', 'Definitions, postulates and properties of equality and congruence.', 'Theorems that have already been proved.', 'Never "it looks that way in the figure", and never the statement being proved.'], 'Given, definitions, postulates, earlier theorems'],
        ],
        'geo_ax_postulates' => [
            ['Why do two intersecting lines intersect in exactly ONE point?', ['Suppose they met in two points.', 'Then two different lines would pass through those two points.', 'That contradicts the postulate: through any two points there is exactly one line.'], 'A theorem, proved from a postulate'],
            ['Name the property: "If m∠1 = m∠2 and m∠2 = m∠3, then m∠1 = m∠3"', ['Two things equal to the same thing are equal to each other.'], 'Transitive property'],
        ],
        'geo_ax_angles' => [
            ['The supplement of an angle is 30 more than twice its complement. Find the angle.', ['Let the angle be x. Supplement: 180 − x. Complement: 90 − x.', '180 − x = 2(90 − x) + 30.', '180 − x = 210 − 2x, so x = 30.'], '30°'],
            ['Vertical angles measure x² + 2x and 5x + 10. Find them.', ['Vertical angles are equal: x² + 2x = 5x + 10.', 'x² − 3x − 10 = 0, so (x − 5)(x + 2) = 0: x = 5 or x = −2.', 'x = −2 would make the angles 0°, so x = 5.'], '35° each'],
        ],
        'geo_ax_parallel' => [
            ['Parallel lines; same-side interior angles are (3x + 10)° and (2x + 20)°. Find them.', ['Same-side interior angles of parallel lines are supplementary.', '3x + 10 + 2x + 20 = 180, so x = 30.'], '100° and 80°'],
            ['"Alternate interior angles are congruent, so the lines are parallel." Which statement is the reason?', ['You are going from angles to parallel lines.', 'That is the CONVERSE: if alternate interior angles are congruent, then the lines are parallel.', 'The original theorem goes the other way: if the lines are parallel, then the angles are congruent.'], 'The converse'],
        ],
        'geo_ax_polygons' => [
            ['Each interior angle of a regular polygon is 150°. How many sides?', ['Each exterior angle is 180 − 150 = 30.', 'The exterior angles add to 360, so there are 360 ÷ 30 of them.'], '12 sides'],
            ['How many diagonals does a decagon (10 sides) have?', ['From each vertex, a diagonal goes to every vertex except itself and its two neighbors: 7.', '10 × 7 counts each diagonal twice.'], '35'],
        ],
        'geo_ax_indirect' => [
            ['Prove: a triangle cannot have two obtuse angles', ['Assume a triangle has two obtuse angles.', 'Each is more than 90, so those two alone add to more than 180.', 'That contradicts the theorem that the three angles add to exactly 180.', 'So the assumption is false.'], 'A triangle has at most one obtuse angle'],
        ],
        // ---- triangles ----
        'geo_tri_criteria' => [
            ['∠A ≅ ∠D, AB ≅ DE, ∠B ≅ ∠E. Which criterion?', ['Two angles and a side.', 'AB joins A and B: it is BETWEEN the two angles.'], 'ASA'],
            ['AB ≅ DE, BC ≅ EF, ∠A ≅ ∠D. Which criterion?', ['Two sides and an angle.', 'The sides AB and BC meet at B, but the angle given is A: it is not between them.', 'Side-side-angle does not prove congruence.'], 'Not enough'],
        ],
        'geo_tri_aas' => [
            ['Why does AAS prove congruence?', ['Suppose ∠A ≅ ∠D, ∠B ≅ ∠E and BC ≅ EF.', 'The angles of a triangle add to 180, so the third angles are congruent too: ∠C ≅ ∠F.', 'Now BC is between ∠B and ∠C, and EF between ∠E and ∠F: ASA.'], 'AAS follows from ASA'],
            ['Why does SSA fail, and when does it work?', ['With two sides and an angle not between them, the second side can usually swing to two positions: two different triangles.', 'If the angle is a right angle, the third side is fixed by the Pythagorean Theorem.', 'That special case is HL: hypotenuse and leg.'], 'Only as HL, in right triangles'],
        ],
        'geo_tri_proofs' => [
            ['Given: AB ≅ AD and BC ≅ DC; E is on AC. Prove: BE ≅ DE', ['BE and DE are in △ABE and △ADE, but we only know AB ≅ AD and AE ≅ AE there.', 'First prove △ABC ≅ △ADC by SSS (AC ≅ AC). Then ∠BAC ≅ ∠DAC by CPCTC.', 'Now △ABE ≅ △ADE by SAS, and BE ≅ DE by CPCTC.'], 'A double congruence'],
        ],
        'geo_tri_isosceles' => [
            ['In △ABC, AB = AC and ∠A = 40°. Find ∠B.', ['The angles opposite the equal sides are equal: ∠B = ∠C.', '40 + 2∠B = 180.'], '70°'],
            ['An isosceles triangle has legs 13 and base 10. Find the altitude to the base.', ['The altitude to the base is also the median, so it meets the base at its midpoint.', 'Right triangle: hypotenuse 13, one leg 5.'], '12'],
        ],
        'geo_tri_inequalities' => [
            ['Two sides of a triangle are 5 and 9. What can the third side be?', ['It must be less than the sum: less than 14.', 'It must be more than the difference: more than 4.'], 'Between 4 and 14: the whole numbers 5 to 13'],
            ['In △ABC, ∠A = 50° and ∠B = 70°. Which side is longest?', ['∠C = 180 − 50 − 70 = 60.', 'The largest angle is B, and the side opposite B is AC.'], 'AC'],
        ],
        // ---- quadrilaterals and similarity ----
        'geo_quad_properties' => [
            ['One pair of sides parallel, the other pair congruent: is it a parallelogram?', ['Not necessarily: an isosceles trapezoid fits that description.', 'What IS enough: ONE pair of sides that are both parallel and congruent.'], 'No'],
            ['A parallelogram has congruent diagonals. What is it?', ['The two triangles made by a side and the two diagonals are congruent by SSS.', 'So two consecutive angles are congruent; they are also supplementary, so each is 90.'], 'A rectangle'],
        ],
        'geo_quad_calc' => [
            ['The diagonals of a rhombus are 10 and 24. Find its area and its side.', ['Area = ½ × 10 × 24 = 120.', 'The diagonals bisect each other at right angles: a right triangle with legs 5 and 12.', 'The side is the hypotenuse: 13.'], 'Area 120, side 13'],
            ['The median of a trapezoid is 11 and one base is 8. Find the other base.', ['Median = half the sum of the bases: 11 = (8 + b)/2.'], '14'],
        ],
        'geo_sim_proportions' => [
            ['In △ABC, DE ∥ BC with D on AB, E on AC. AD = 4, DB = 6, DE = 8. Find BC.', ['△ADE is similar to △ABC.', 'DE goes with BC, and AD goes with the WHOLE side AB = 10.', '8/BC = 4/10.'], 'BC = 20 (not 12)'],
            ['Two similar triangles have sides in the ratio 2 : 3. The smaller has area 20. Find the area of the larger.', ['Areas are in the ratio 2² : 3² = 4 : 9.', '20 × 9/4.'], '45'],
        ],
        'geo_sim_right' => [
            ['The altitude to the hypotenuse divides it into segments 4 and 9. Find the altitude and the shorter leg.', ['Altitude² = 4 × 9, so the altitude is 6.', 'Leg² = (segment next to it) × (whole hypotenuse) = 4 × 13, so the leg is √52 = 2√13.'], 'Altitude 6, leg 2√13'],
            ['In a 30°-60°-90° triangle the longer leg is 12. Find the hypotenuse.', ['Sides are s, s√3, 2s. The longer leg is s√3 = 12, so s = 12/√3 = 4√3.', 'The hypotenuse is 2s.'], '8√3'],
        ],
        // ---- circles ----
        'geo_circ_tangents' => [
            ['A circle has radius 5. P is 13 from the center. How long is a tangent from P?', ['The radius to the point of tangency is perpendicular to the tangent.', 'Right triangle: legs 5 and the tangent, hypotenuse 13.'], '12'],
            ['Circles of radii 9 and 4 have centers 13 apart. Find a common external tangent.', ['Draw a segment from the smaller center parallel to the tangent: it makes a right triangle.', 'Hypotenuse 13 (center to center), one leg 9 − 4 = 5.', 'The other leg is as long as the tangent.'], '12'],
        ],
        'geo_circ_arcs' => [
            ['A chord of length 24 is in a circle of radius 13. How far is it from the center?', ['The perpendicular from the center bisects the chord: half is 12.', 'Right triangle: hypotenuse 13, leg 12.'], '5'],
            ['Arc length and sector area for a 60° angle in a circle of radius 6', ['60° is 1/6 of the circle.', 'Arc: 1/6 of 2π · 6. Sector: 1/6 of π · 6².'], 'Arc 2π, sector 6π'],
        ],
        'geo_circ_inscribed' => [
            ['An inscribed angle intercepts an arc of 110°. Find the angle.', ['An inscribed angle is half its intercepted arc.'], '55°'],
            ['ABCD is inscribed in a circle and ∠A = 75°. Find ∠C.', ['∠A intercepts arc BCD and ∠C intercepts arc BAD: together the whole circle.', 'So ∠A + ∠C = ½ · 360 = 180.'], '105°'],
        ],
        'geo_circ_other' => [
            ['Two chords cross inside a circle, intercepting arcs of 50° and 80°. Find the angle.', ['Inside the circle: half the SUM of the arc it intercepts and the arc its vertical angle intercepts.', '½(50 + 80).'], '65°'],
            ['Two secants from a point outside intercept arcs of 100° and 30°. Find the angle.', ['Outside the circle: half the DIFFERENCE.', '½(100 − 30).'], '35°'],
        ],
        'geo_circ_segments' => [
            ['Chords AB and CD cross at E. AE = 3, EB = 8, CE = 4. Find ED.', ['The products of the two pieces are equal: 3 × 8 = 4 × ED.'], '6'],
            ['From P, a tangent PT and a secant through A and B: PA = 4, AB = 5. Find PT.', ['Tangent² = outside × WHOLE secant.', 'PT² = 4 × (4 + 5) = 36.'], '6'],
        ],
        'geo_circ_review' => [
            ['How to start any circle problem', ['Angle? Find where its vertex is: center (the arc), on the circle (half), inside (half the sum), outside (half the difference).', 'Length? Chords: piece × piece. Secants and tangents: outside × whole, or tangent².', 'Look for a right angle: radius with tangent, radius with the midpoint of a chord, an angle in a semicircle.'], 'Decide the case first, then apply its rule'],
        ],
        // ---- solids ----
        'geo_solid_prisms' => [
            ['A right prism 10 high has a right-triangle base with legs 6 and 8. Find its lateral area, total area and volume.', ['The hypotenuse of the base is 10, so the perimeter is 24.', 'Lateral area = perimeter × height = 240.', 'Base area = ½ · 6 · 8 = 24. Total area = 240 + 2 · 24. Volume = 24 × 10.'], 'LA 240, TA 288, V 240'],
            ['Find the diagonal of a 3 by 4 by 12 box', ['The diagonal of the 3 by 4 face is 5.', 'Then a right triangle with legs 5 and 12.'], '13'],
        ],
        'geo_solid_pyramids' => [
            ['A regular square pyramid has base edge 10 and height 12. Find its slant height, lateral area and volume.', ['Slant height: right triangle with legs 12 (height) and 5 (half the base edge): 13.', 'Lateral area = ½ × perimeter × slant height = ½ × 40 × 13.', 'Volume = ⅓ × 100 × 12.'], 'l = 13, LA 260, V 400'],
            ['A cone has radius 6 and height 8. Find its lateral area and volume.', ['Slant height: √(6² + 8²) = 10.', 'Lateral area = πrl = π · 6 · 10. Volume = ⅓π · 36 · 8.'], 'LA 60π, V 96π'],
        ],
        'geo_solid_derive' => [
            ['Where does the ⅓ in V = ⅓Bh come from?', ['A triangular prism can be cut into three triangular pyramids.', 'Taken in pairs they have congruent bases and equal heights, so all three have the same volume.', 'So each is ⅓ of the prism, whose volume is Bh. Any pyramid can be built from triangular ones.'], 'A pyramid is a third of the prism on the same base'],
            ['Deriving the volume of a sphere', ['Take a hemisphere of radius r, and a cylinder of radius r and height r with a cone (point down) removed.', 'At height k, the hemisphere is cut in a circle of area π(r² − k²); the other solid in a ring of area πr² − πk². Equal.', 'By Cavalieri, the volumes are equal: πr³ − ⅓πr³ = ⅔πr³.', 'Double it for the whole sphere.'], 'V = 4/3 πr³'],
        ],
        'geo_solid_frustum' => [
            ['A frustum of a cone has radii 6 and 3 and height 4. Find its volume and slant height.', ['V = (πh/3)(R² + Rr + r²) = (4π/3)(36 + 18 + 9).', 'Slant height: right triangle with legs 4 and 6 − 3 = 3.'], 'V = 84π, slant height 5'],
            ['The same frustum, by subtracting cones', ['The radii are 6 and 3, so the cone that was cut off is half the size of the whole cone.', 'If the whole cone is H high, the small one is H/2, and the frustum is H − H/2 = 4: H = 8.', 'Whole cone: ⅓π · 36 · 8 = 96π. Small cone: ⅓π · 9 · 4 = 12π.'], '96π − 12π = 84π'],
        ],
        'geo_solid_similar' => [
            ['Two similar cones have heights 6 and 9. The smaller has volume 16π. Find the volume of the larger.', ['Scale factor 6 : 9 = 2 : 3.', 'Volumes are in the ratio 2³ : 3³ = 8 : 27.', '16π × 27/8.'], '54π'],
            ['Two similar solids have volumes 27 and 125. What is the ratio of their surface areas?', ['Cube roots give the scale factor: 3 : 5.', 'Areas go as the square.'], '9 : 25'],
        ],
        // ---- coordinate geometry ----
        'geo_coord_lines' => [
            ['A(0, 0), B(6, 2), C(2, 7). Find the altitude from C.', ['Slope of AB: 2/6 = 1/3.', 'The altitude is perpendicular to AB: slope −3.', 'Through C(2, 7): y − 7 = −3(x − 2).'], 'y = −3x + 13'],
            ['A(0, 0), B(6, 2). Find the perpendicular bisector of AB.', ['Midpoint of AB: (3, 1). Slope of AB: 1/3, so the perpendicular slope is −3.', 'y − 1 = −3(x − 3).'], 'y = −3x + 10'],
        ],
        'geo_coord_proofs' => [
            ['A(0, 0), B(4, 2), C(3, 4), D(−1, 2). What kind of quadrilateral?', ['Slopes: AB = 1/2, BC = −2, CD = 1/2, DA = −2. Opposite sides parallel: a parallelogram.', 'Adjacent slopes multiply to −1: a rectangle.', 'AB = √20 and BC = √5 are different: not a square.'], 'A rectangle that is not a square'],
            ['Area of the triangle (1, 1), (5, 2), (3, 6)', ['Box it in the rectangle from (1, 1) to (5, 6): area 20.', 'Subtract three right triangles: ½ · 4 · 1 = 2, ½ · 2 · 4 = 4, ½ · 2 · 5 = 5.'], '9'],
        ],
        'geo_coord_variables' => [
            ['Prove: the diagonals of a parallelogram bisect each other', ['Place it at O(0, 0), A(a, 0), B(a + b, c), C(b, c).', 'Midpoint of OB: ((a + b)/2, c/2). Midpoint of AC: ((a + b)/2, c/2).', 'The same point is the midpoint of both diagonals.'], 'They bisect each other'],
        ],
        'geo_coord_inscribed' => [
            ['Prove with coordinates: an angle inscribed in a semicircle is a right angle', ['Circle x² + y² = r², A(−r, 0), B(r, 0), and P(x, y) on the circle.', 'Slope of PA: y/(x + r). Slope of PB: y/(x − r).', 'Product: y²/(x² − r²). Since P is on the circle, y² = r² − x².', '(r² − x²)/(x² − r²) = −1, so PA ⊥ PB.'], '∠APB = 90°, as the Inscribed Angle Theorem says (half of 180°)'],
            ['Check it for x² + y² = 25 and P(3, 4)', ['A(−5, 0), B(5, 0).', 'Slope of PA: 4/8 = 1/2. Slope of PB: 4/(−2) = −2.', 'Their product is −1.'], 'PA ⊥ PB'],
        ],
        // ---- locus and construction ----
        'geo_locus_basic' => [
            ['The five basic loci in a plane', ['A distance d from a point: a circle.', 'A distance d from a line: two parallel lines.', 'Equidistant from two points: the perpendicular bisector of the segment joining them.', 'Equidistant from two parallel lines: the line midway.', 'Equidistant from two intersecting lines: the two lines that bisect their angles.'], 'Each is a biconditional: on the figure if and only if the condition holds'],
        ],
        'geo_locus_coordinate' => [
            ['Find the center and radius of x² + y² − 6x + 4y − 12 = 0', ['Group: (x² − 6x) + (y² + 4y) = 12.', 'Complete each square: add 9 and 4 to both sides.', '(x − 3)² + (y + 2)² = 25.'], 'Center (3, −2), radius 5'],
            ['Slope of the tangent to the circle with center (1, 2) at the point (4, 6)', ['Slope of the radius: (6 − 2)/(4 − 1) = 4/3.', 'The tangent is perpendicular to it.'], '−3/4'],
        ],
        'geo_locus_compound' => [
            ['P is 3 from line m. How many points are 5 from P and 2 from m?', ['5 from P: a circle of radius 5.', '2 from m: two lines parallel to m. One is 3 − 2 = 1 from P, the other 3 + 2 = 5 from P.', 'The first cuts the circle twice; the second just touches it.'], '3 points'],
        ],
        'geo_locus_parabola' => [
            ['Find the equation of the parabola with focus (0, 3) and directrix y = −3', ['A point (x, y) is as far from the focus as from the directrix: √(x² + (y − 3)²) = y + 3.', 'Square: x² + y² − 6y + 9 = y² + 6y + 9.'], 'x² = 12y'],
        ],
        'geo_const_basic' => [
            ['Why does the angle bisector construction work?', ['An arc centered at the vertex B meets the sides at X and Y: BX = BY.', 'Equal arcs from X and Y meet at Z: XZ = YZ.', 'BZ = BZ. So △BXZ ≅ △BYZ by SSS, and ∠XBZ ≅ ∠YBZ by CPCTC.'], 'SSS, then CPCTC'],
        ],
        'geo_const_centers' => [
            ['Dividing a segment AB into 3 congruent parts', ['Draw any ray from A and mark off three equal lengths on it with the compass.', 'Join the third mark to B.', 'Through the other two marks construct lines parallel to that one: they cut AB into three congruent parts.'], 'Parallel lines cut transversals proportionally'],
            ['Circumscribing a circle about a triangle', ['Construct the perpendicular bisectors of two sides.', 'Where they meet is the circumcenter: it is equally far from all three vertices.', 'Put the compass point there, open it to a vertex, and draw.'], 'Two perpendicular bisectors, radius to a vertex'],
            ['Inscribing a circle in a triangle', ['Bisect two of the angles. Where the bisectors meet is the incenter.', 'The radius is NOT the distance to a vertex: construct the perpendicular from the incenter to a side.', 'Open the compass to the foot of that perpendicular and draw.'], 'Two angle bisectors, then a perpendicular for the radius'],
        ],
        // ---- the four centers ----
        'geo_center_circum' => [
            ['Find the circumcenter of the triangle with vertices (0, 0), (8, 0) and (0, 6)', ['The sides along the axes meet at a right angle, so this is a right triangle with hypotenuse from (8, 0) to (0, 6).', 'The circumcenter of a right triangle is the midpoint of its hypotenuse: (4, 3).', 'Check: (4, 3) is 5 from each vertex. The radius is 5, half the hypotenuse.'], '(4, 3)'],
            ['Find the circumcenter of the triangle with vertices (4, 5), (5, −2) and (−2, −3)', ['Look for the point equally far from all three: its distance squared to each must agree.', 'Try (1, 1): 3² + 4² = 25, 4² + 3² = 25, 3² + 4² = 25.', 'Without a guess: write the perpendicular bisectors of two sides and solve for where they meet.'], '(1, 1), and the radius is 5'],
            ['O is the circumcenter of acute triangle ABC and ∠BAC = 70°. Find ∠BOC and ∠OBC', ['∠BAC is inscribed in the circumscribed circle, and ∠BOC is the central angle on the same arc: 2 · 70° = 140°.', 'OB = OC, so △OBC is isosceles: its base angles are (180° − 140°)/2.'], '∠BOC = 140°, ∠OBC = 20°'],
            ['The radius of the circle about an equilateral triangle of side 12', ['The altitude is 6√3.', 'In an equilateral triangle the circumcenter is also the centroid: two thirds of the way down the altitude.', '⅔ · 6√3 = 4√3.'], '4√3'],
        ],
        'geo_center_in' => [
            ['A triangle has sides 13, 14 and 15 and area 84. Find the radius of its inscribed circle', ['Join the incenter to the three vertices: three triangles, each with a side as base and r as height.', 'So the area is ½ · r · (13 + 14 + 15) = 21r.', '21r = 84.'], 'r = 4'],
            ['The radius of the circle inscribed in a right triangle with legs 5 and 12', ['The hypotenuse is 13.', 'For a right triangle, r = (a + b − c)/2 = (5 + 12 − 13)/2.', 'Or by area: 30 = ½ · r · 30.'], 'r = 2'],
            ['The inscribed circle of △ABC touches AB at D. AB = 7, BC = 9, CA = 6. Find AD', ['Tangent segments from one point are congruent. Call them x from A, y from B, z from C.', 'x + y = 7, y + z = 9, z + x = 6. Add: 2(x + y + z) = 22, so x + y + z = 11.', 'x = 11 − 9 = 2. In general AD = (AB + AC − BC)/2.'], 'AD = 2'],
            ['I is the incenter of △ABC and ∠A = 50°. Find ∠BIC', ['∠B + ∠C = 130°, and BI and CI bisect them: the two angles of △BIC at B and C add to 65°.', '∠BIC = 180° − 65°.', 'In general ∠BIC = 90° + ½∠A.'], '115°'],
        ],
        'geo_center_centroid' => [
            ['Find the centroid of the triangle with vertices (1, 2), (7, 4) and (4, −9)', ['Average the x-coordinates: (1 + 7 + 4)/3 = 4.', 'Average the y-coordinates: (2 + 4 − 9)/3 = −1.'], '(4, −1)'],
            ['Two vertices are (2, 5) and (−4, 1), and the centroid is (1, 1). Find the third vertex', ['The three x-coordinates add to 3 · 1 = 3: x = 3 − 2 + 4 = 5.', 'The three y-coordinates add to 3 · 1 = 3: y = 3 − 5 − 1 = −3.'], '(5, −3)'],
            ['G is the centroid, M the midpoint of BC, AG = 3x − 2 and GM = x + 1. Find AM', ['AG = 2 · GM: 3x − 2 = 2x + 2, so x = 4.', 'AG = 10 and GM = 5.'], 'AM = 15'],
            ['Why the six small triangles have equal areas', ['A median splits a triangle into two triangles with equal bases and the same height: equal areas.', 'Apply that to △GBC with its median from G, and to the whole triangle with each median.', 'The six areas come out equal, so each is a sixth of the whole, and △GBC is a third.'], 'Each is one sixth'],
        ],
        'geo_center_ortho' => [
            ['Find the orthocenter of the triangle with vertices (−2, 0), (4, 0) and (1, 3)', ['The side from (−2, 0) to (4, 0) is horizontal, so the altitude from (1, 3) is the vertical line x = 1.', 'The side from (4, 0) to (1, 3) has slope −1, so the altitude from (−2, 0) has slope 1: y = x + 2.', 'They meet where x = 1: y = 3. That is the vertex (1, 3) itself, so the angle there is a right angle.'], '(1, 3): a right triangle, as its slopes 1 and −1 show'],
            ['Find the orthocenter of the triangle with vertices (0, 0), (6, 0) and (2, 4)', ['The altitude from (2, 4) to the horizontal side is x = 2.', 'The side from (6, 0) to (2, 4) has slope −1, so the altitude from (0, 0) is y = x.', 'They meet at (2, 2).'], '(2, 2)'],
            ['H is the orthocenter of acute triangle ABC and ∠A = 65°. Find ∠BHC', ['Let the altitudes from B and C meet AC and AB at E and F. Quadrilateral AFHE has right angles at E and F.', 'So ∠FHE = 360° − 90° − 90° − 65° = 115°, and ∠BHC is vertical to it.'], '115° = 180° − ∠A'],
            ['The altitude to a side of length 12 is 5. Find the altitude to a side of length 10', ['Twice the area is 12 · 5 = 60, whichever side is the base.', '10 · h = 60.'], 'h = 6'],
        ],
        'geo_center_mix' => [
            ['The four centers', ['Circumcenter: perpendicular bisectors; equidistant from the vertices; center of the circle through them.', 'Incenter: angle bisectors; equidistant from the sides; center of the inscribed circle.', 'Centroid: medians; two thirds of the way from each vertex to the opposite midpoint.', 'Orthocenter: altitudes.'], 'Two lines are enough to locate each'],
            ['Where each one is', ['Incenter and centroid: always inside.', 'Circumcenter: inside (acute), midpoint of the hypotenuse (right), outside (obtuse).', 'Orthocenter: inside (acute), vertex of the right angle (right), outside (obtuse).'], 'Only the circumcenter and the orthocenter can leave the triangle'],
            ['A right triangle with legs 18 and 24: how far apart are its centers?', ['The hypotenuse is 30. The orthocenter H is the vertex of the right angle; the circumcenter O is the midpoint of the hypotenuse.', 'OH is the median to the hypotenuse: 15.', 'The centroid G is on that median, two thirds of the way from H: GH = 10 and OG = 5.'], 'OH = 15, GH = 10, OG = 5 (always GH = 2 · OG)'],
            ['An equilateral triangle with altitude 9', ['All four centers are one point, on every altitude, two thirds of the way from the vertex.', 'It is 6 from each vertex (the radius of the circumscribed circle) and 3 from each side (the radius of the inscribed circle).'], 'R = 6, r = 3'],
        ],
        // ---- probability ----
        'geo_prob_or' => [
            ['One card from a deck of 52. P(king or heart)?', ['4 kings and 13 hearts, but the king of hearts was counted twice.', '4 + 13 − 1 = 16.'], '16/52 = 4/13'],
        ],
    ];
}
