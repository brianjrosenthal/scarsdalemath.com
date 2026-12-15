<?php
declare(strict_types=1);

require_once __DIR__ . '/GeometryBanksMore.php';

/**
 * The questions of "Honors Geometry: Hardest Parts" (GeometryPuzzles) that
 * are written by hand: level key => [the question, the right answer, wrong
 * answers (four or more; four are picked each time)].
 *
 * NOTHING CHECKS THESE ANSWERS. Work a new question out twice, and make sure
 * that no wrong answer could be argued to be right. (The tests check only
 * their shape: enough wrong answers, none repeated, none the same as the
 * right one.)
 */
final class GeometryBanks {

    public const BANKS = self::LOGIC + GeometryBanksMore::SYSTEMS + GeometryBanksMore::AXIOMS + GeometryBanksMore::TRIANGLES + GeometryBanksMore::QUADS
                       + GeometryBanksMore::CIRCLES + GeometryBanksMore::SOLIDS + GeometryBanksMore::COORDINATES + GeometryBanksMore::LOCUS + GeometryBanksMore::CENTERS;

    private const LOGIC = [
        'geo_logic_forms' => [
            ['A conditional statement is true. Which of these MUST also be true?', 'Its contrapositive', ['Its converse', 'Its inverse', 'Its negation', 'Both its converse and its inverse']],
            ['The converse of a statement is true. Which of these MUST also be true?', 'The inverse of the statement', ['The statement itself', 'The contrapositive of the statement', 'The negation of the statement', 'None of the others has to be']],
            ['A conditional is true and its converse is false. What about its inverse and its contrapositive?', 'The inverse is false and the contrapositive is true', ['Both are true', 'Both are false', 'The inverse is true and the contrapositive is false', 'It cannot be told']],
            ['"If a quadrilateral is a square, then it is a rectangle." Which is true?', 'The statement and its contrapositive are true; its converse and inverse are false', ['All four (statement, converse, inverse, contrapositive) are true', 'The statement and its converse are true; the other two are false', 'The statement and its inverse are true; the other two are false', 'Only the statement is true']],
            ['The inverse of a conditional is the same as:', 'The contrapositive of its converse', ['The negation of the conditional', 'The converse of its converse', 'The contrapositive of the conditional', 'The conditional itself']],
            ['When a conditional and its converse are BOTH true, they can be written as one statement called a:', 'Biconditional ("p if and only if q")', ['Tautology', 'Contrapositive', 'Conjunction', 'Syllogism']],
            ['"p only if q" means the same as:', 'p → q', ['q → p', 'p ↔ q', '~p → q', 'p ∧ q']],
            ['"q, if p" means the same as:', 'p → q', ['q → p', 'p ↔ q', '~q → p', 'p ∨ q']],
            ['"p is a sufficient condition for q" means:', 'p → q', ['q → p', 'p ↔ q', '~p → ~q', 'p ∧ q']],
            ['"p is a necessary condition for q" means:', 'q → p', ['p → q', 'p ↔ q', '~q → ~p', 'p ∨ q']],
            ['A good definition can always be written as a biconditional. Which is the definition of a right angle written that way?', 'An angle is a right angle if and only if its measure is 90', ['If an angle is a right angle, then its measure is 90', 'If the measure of an angle is 90, then it is a right angle', 'All right angles are congruent', 'An angle is a right angle or its measure is 90']],
            ['What is the contrapositive of "All squares are rhombuses"?', 'If a figure is not a rhombus, then it is not a square', ['If a figure is a rhombus, then it is a square', 'If a figure is not a square, then it is not a rhombus', 'Some squares are not rhombuses', 'If a figure is a square, then it is not a rhombus']],
        ],
        'geo_logic_laws' => [
            ['The Law of Detachment is also known by its Latin name. Which?', 'Modus ponens', ['Modus tollens', 'Reductio ad absurdum', 'Ad hoc', 'Non sequitur']],
            ['The Law of Syllogism is also called:', 'The Chain Rule', ['The Law of Detachment', 'The Law of Disjunctive Inference', 'The Law of Contradiction', 'The Law of Double Negation']],
            ['Which law of logic is the one that an indirect proof ends with: "the assumption leads to something false, so the assumption is false"?', 'Law of Modus Tollens', ['Law of Detachment', 'Law of Syllogism', 'Law of Disjunctive Inference', "De Morgan's Laws"]],
            ['"[(p → q) ∧ ~q] → ~p" is the tautology that shows which law is valid?', 'Law of Modus Tollens', ['Law of Detachment', 'Law of the Contrapositive', 'Law of Disjunctive Inference', 'Law of Syllogism']],
            ['"[(p ∨ q) ∧ ~p] → q" is the tautology that shows which law is valid?', 'Law of Disjunctive Inference', ['Law of Detachment', 'Law of Modus Tollens', "De Morgan's Laws", 'Law of Syllogism']],
            ['"[(p → q) ∧ p] → q" is the tautology that shows which law is valid?', 'Law of Detachment', ['Law of Modus Tollens', 'Law of the Contrapositive', 'Law of Disjunctive Inference', 'Law of Syllogism']],
            ['"[(p → q) ∧ (q → r)] → (p → r)" is the tautology that shows which law is valid?', 'Law of Syllogism', ['Law of Detachment', 'Law of Modus Tollens', 'Law of the Contrapositive', 'Law of Disjunctive Inference']],
            ['"(p → q) ↔ (~q → ~p)" is the tautology that shows which law is valid?', 'Law of the Contrapositive', ['Law of Modus Tollens', 'Law of Detachment', "De Morgan's Laws", 'Law of Syllogism']],
            ['Why is "p → q;  q   ∴ p" NOT a valid argument?', 'p → q can be true with q true and p false, so the premises do not force p', ['Because q must be false whenever p is false', 'Because it is the Law of Modus Tollens written backwards', 'Because a conditional can never be used with a second premise', 'It is valid: it is the Law of Detachment']],
            ['"The key is in my coat or in my bag. It is not in my coat. So it is in my bag." Which law?', 'Law of Disjunctive Inference', ['Law of Detachment', 'Law of Modus Tollens', 'Law of Syllogism', "De Morgan's Laws"]],
            ['"If it snows, school closes. School did not close. So it did not snow." Which law?', 'Law of Modus Tollens', ['Law of Detachment', 'Law of the Contrapositive', 'Law of Disjunctive Inference', 'Law of Syllogism']],
            ['"It is not true that Ann is both tall and left-handed. So Ann is not tall or she is not left-handed." Which law?', "De Morgan's Laws", ['Law of Disjunctive Inference', 'Law of Modus Tollens', 'Law of the Contrapositive', 'Law of Detachment']],
            ['"If a number ends in 0, it is divisible by 5. So if a number is not divisible by 5, it does not end in 0." Which law?', 'Law of the Contrapositive', ['Law of Modus Tollens', 'Law of Syllogism', 'Law of Detachment', "De Morgan's Laws"]],
            ['A law of logic is "valid" because:', 'Written as a single conditional (premises → conclusion), it is a tautology', ['Its conclusion is always a true statement', 'Its premises are always true statements', 'It has been checked on many examples', 'It is one of the axioms of geometry']],
        ],
        'geo_logic_negate' => [
            ['Which is the negation of "x > 3 and x < 7"?', 'x ≤ 3 or x ≥ 7', ['x ≤ 3 and x ≥ 7', 'x < 3 or x > 7', 'x < 3 and x > 7', 'x > 3 or x < 7']],
            ['Which is the negation of "x = 2 or x = −2"?', 'x ≠ 2 and x ≠ −2', ['x ≠ 2 or x ≠ −2', 'x = 2 and x = −2', 'x ≠ 2 or x = −2', 'x = −2 or x = 2']],
            ['Which is the negation of "If a triangle is isosceles, then it is equilateral"?', 'A triangle is isosceles and it is not equilateral', ['If a triangle is not isosceles, then it is not equilateral', 'If a triangle is isosceles, then it is not equilateral', 'A triangle is not isosceles and it is not equilateral', 'If a triangle is not equilateral, then it is not isosceles']],
            ['The statement p → q is logically equivalent to which disjunction? (This is why its negation is p ∧ ~q.)', '~p ∨ q', ['p ∨ ~q', '~p ∨ ~q', 'p ∨ q', '~p ∧ q']],
            ['Which is the negation of "A number is positive if and only if its square is positive"?', 'A number is positive if and only if its square is not positive', ['A number is not positive if and only if its square is not positive', 'If a number is not positive, then its square is not positive', 'A number is positive and its square is positive', 'A number is not positive or its square is not positive']],
            ['~(~p ∨ q) is equivalent to:', 'p ∧ ~q', ['~p ∧ q', 'p ∨ ~q', '~p ∧ ~q', 'p ∧ q']],
            ['~(p ∧ ~q) is equivalent to:', '~p ∨ q', ['~p ∧ q', 'p ∨ ~q', '~p ∨ ~q', 'p ∧ q']],
            ['When is the negation of p → q true?', 'Only when p is true and q is false', ['Whenever p is false', 'Whenever q is false', 'Only when p and q are both false', 'Whenever p and q have different truth values']],
        ],
        'geo_logic_truth' => [
            ['The conditional p → q is FALSE in exactly which case?', 'p is true and q is false', ['p is false and q is true', 'p and q are both false', 'p and q are both true', 'p and q have different truth values']],
            ['The biconditional p ↔ q is TRUE exactly when:', 'p and q have the same truth value', ['p and q are both true', 'p is false or q is true', 'at least one of p and q is true', 'p and q have different truth values']],
            ['"If 2 + 2 = 5, then the moon is made of cheese." This conditional is:', 'True, because its hypothesis is false', ['False, because its hypothesis is false', 'False, because its conclusion is false', 'Neither true nor false', 'True, because its conclusion is true']],
            ['The disjunction p ∨ q (the "inclusive or") is FALSE exactly when:', 'p and q are both false', ['p and q are both true', 'p and q have different truth values', 'p is false', 'at least one of p and q is false']],
            ['How many rows does a truth table need for a statement built from p, q and r?', '8', ['3', '4', '6', '9']],
            ['A statement that is false in every row of its truth table (such as p ∧ ~p) is called a:', 'Contradiction', ['Tautology', 'Contrapositive', 'Conjecture', 'Counterexample']],
            ['Two statements are logically equivalent exactly when:', 'Their truth tables are the same in every row', ['They are both true', 'One is the converse of the other', 'They use the same letters', 'Each is the negation of the other']],
            ['p is true, and p → q is true. What must q be?', 'True', ['False', 'It could be either', 'The same as ~p', 'Neither true nor false']],
            ['q is true. What can be said about p → q?', 'It is true whatever p is', ['It is true only if p is true', 'It is false if p is false', 'It is false whatever p is', 'Nothing can be said']],
            ['p is false. What can be said about p ∧ q and p → q?', 'p ∧ q is false and p → q is true', ['Both are false', 'Both are true', 'p ∧ q is true and p → q is false', 'It depends on q']],
        ],
        'geo_logic_quantifiers' => [
            ['In symbols, "for all x, p(x)" is written:', '∀x, p(x)', ['∃x, p(x)', '~∃x, p(x)', 'x → p(x)', '∀p, x(p)']],
            ['In symbols, "there exists an x such that p(x)" is written:', '∃x, p(x)', ['∀x, p(x)', '~∀x, p(x)', 'x ∧ p(x)', '∃p, x(p)']],
            ['~(∀x, p(x)) is equivalent to:', '∃x, ~p(x)', ['∀x, ~p(x)', '~∃x, ~p(x)', '∃x, p(x)', '∀x, p(x)']],
            ['~(∃x, p(x)) is equivalent to:', '∀x, ~p(x)', ['∃x, ~p(x)', '~∀x, ~p(x)', '∀x, p(x)', '∃x, p(x)']],
            ['How do you show that a statement of the form "∀x, p(x)" is FALSE?', 'Find one x for which p(x) is false (a counterexample)', ['Find one x for which p(x) is true', 'Show that p(x) is false for every x', 'Check many values of x', 'It cannot be shown false']],
            ['How do you show that a statement of the form "∃x, p(x)" is TRUE?', 'Find one x for which p(x) is true', ['Show that p(x) is true for every x', 'Find one x for which p(x) is false', 'Show that no counterexample exists', 'Check that p(x) is false for some x']],
            ['Over the real numbers, which statement is TRUE?', '∃x, x² = x', ['∀x, x² > 0', '∀x, x² > x', '∃x, x² < 0', '∀x, √(x²) = x']],
            ['Over the real numbers, which statement is TRUE?', '∀x, x² ≥ 0', ['∀x, x² > 0', '∃x, x² = −1', '∀x, x + 1 < x', '∃x, x = x + 1']],
            ['Over the integers, which statement is FALSE?', '∀x, x² > x', ['∃x, x² = 9', '∀x, x + 0 = x', '∃x, 2x = 10', '∀x, x² ≥ 0']],
            ['Which is the negation of "∀x, (x is prime → x is odd)"?', '∃x, (x is prime ∧ x is not odd)', ['∀x, (x is prime → x is not odd)', '∃x, (x is not prime ∧ x is odd)', '∀x, (x is not prime → x is not odd)', '∃x, (x is prime → x is not odd)']],
            ['Which is the negation of "∃x, (x > 0 ∧ x² < x)"?', '∀x, (x ≤ 0 ∨ x² ≥ x)', ['∀x, (x ≤ 0 ∧ x² ≥ x)', '∃x, (x ≤ 0 ∨ x² ≥ x)', '∀x, (x > 0 ∧ x² ≥ x)', '∃x, (x ≤ 0 ∧ x² ≥ x)']],
            ['"Every triangle has an angle of at least 60°." Which is its negation?', 'There is a triangle all of whose angles are less than 60°', ['Every triangle has an angle less than 60°', 'No triangle has an angle of at least 60°', 'There is a triangle with an angle less than 60°', 'Every triangle has all angles less than 60°']],
            ['"Some quadrilaterals are not parallelograms." This is the negation of:', 'All quadrilaterals are parallelograms', ['No quadrilaterals are parallelograms', 'Some quadrilaterals are parallelograms', 'All parallelograms are quadrilaterals', 'Some parallelograms are not quadrilaterals']],
            ['Which statement means the same as "No rectangles are trapezoids"?', '∀x, (x is a rectangle → x is not a trapezoid)', ['∃x, (x is a rectangle ∧ x is not a trapezoid)', '∀x, (x is not a rectangle → x is a trapezoid)', '~∀x, (x is a rectangle → x is a trapezoid)', '∃x, (x is a rectangle → x is not a trapezoid)']],
        ],
        'geo_logic_proofs' => [
            ['To prove "p → q" by an INDIRECT proof, what do you assume at the start?', 'p is true and q is false', ['p is false', 'q is true', 'p is false and q is false', 'q → p']],
            ['An indirect proof of a statement S begins by assuming ~S. How does it end?', 'By reaching a contradiction, which shows that ~S is false and so S is true', ['By reaching S directly from the given', 'By showing that ~S is sometimes true', 'By finding a counterexample to S', 'By proving the converse of S']],
            ['To prove indirectly that "√2 is irrational", you begin by assuming:', '√2 is rational', ['√2 is irrational', '√2 is not a real number', '2 is irrational', '√2 is an integer']],
            ['To prove indirectly that "lines m and n are parallel", you begin by assuming:', 'Lines m and n are not parallel (they intersect)', ['Lines m and n are parallel', 'Lines m and n are perpendicular', 'Lines m and n are the same line', 'A transversal cuts lines m and n']],
            ['To prove indirectly that "triangle ABC is not isosceles", you begin by assuming:', 'Triangle ABC is isosceles', ['Triangle ABC is scalene', 'Triangle ABC is not isosceles', 'Triangle ABC is equilateral', 'Triangle ABC is a right triangle']],
            ['Given: p → q;  r → ~q;  r.   Which can be proved?', '~p', ['p', 'q', '~r', 'p ∧ r']],
            ['Given: ~p → q;  ~q.   Which can be proved, and by which law?', 'p, by the Law of Modus Tollens (with double negation)', ['~p, by the Law of Detachment', 'q, by the Law of Detachment', '~p, by the Law of Modus Tollens', 'Nothing can be proved']],
            ['Given: p ∨ q;  p → r;  q → r.   Which can be proved?', 'r', ['p', 'q', '~r', 'p ∧ q']],
            ['Given: (p ∧ q) → r;  ~r;  p.   Which can be proved?', '~q', ['q', 'r', '~p', 'p ∧ q']],
            ['In an indirect proof you assume ~S and deduce a statement that contradicts a given fact. Which law then lets you conclude S?', 'Law of Modus Tollens: ~S → (something false), so ~(~S)', ['Law of Detachment', 'Law of Syllogism', 'Law of Disjunctive Inference', 'Law of Conjunction']],
            ['Given: p → q;  ~p → r;  ~q.   Which can be proved?', 'r', ['p', 'q', '~r', 'p ∨ q']],
            ['Which pair of premises is contradictory (cannot both be true)?', 'p ∧ q   and   p → ~q', ['p ∨ q   and   ~p', 'p → q   and   ~p', 'p → q   and   q → p', 'p ∨ q   and   p ∧ q']],
        ],
    ];
}
