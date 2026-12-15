# The Puzzle Game

A game of 23 levels at `/puzzle-game/` on every site: one level for each kind
of fourth-grade puzzle (the topics of `PuzzleGenerationManagement::TOPICS`,
less the arithmetic shortcuts, which the lightning game covers). A guest on
the main host may play any level; nothing of theirs is saved.

These puzzles are **not** written by Claude, unlike the puzzles on the
children's sites. Each level has a function that makes a word problem from a
few patterns, with new names and numbers every time. The last two levels,
Puzzles and Cryptarithms, draw from banks written out in the code.

## The rules of a level

- Solve 5 puzzles (`PuzzleGameSkills::ROUND_GOAL`) against the clock (a level can set its own number with `'goal'` in its `SKILLS` entry: Arithmetic sequences is 6, one of each of its six kinds of problem); 3 (`HARD_ROUND_GOAL`) on the levels of the AMC curriculum's Stages 4 and 5, where one problem can take minutes. Ask `PuzzleGameSkills::goalFor($skill)`.
- 3 tries at each puzzle (`TRIES`). The first wrong answer at a puzzle adds
  20 seconds (`PuzzleGameManagement::FIRST_MISS_PENALTY_MS`) and each one
  after it 1 minute (`WRONG_PENALTY_MS`), also when the puzzle is then
  solved. A puzzle with one try (five choices) so costs 20 seconds. The round
  keeps the sum (`penalty_ms`); a curriculum with a smaller penalty of its own
  (third grade: 15 seconds) charges that every time.
- After the third wrong answer the answer is shown and a different puzzle
  takes its place: it is always five right answers that finish a level.
- Something typed that is not a number costs nothing.
- The time is the server's clock from Start to the fifth right answer, plus
  the penalties.

## Where things are

| What | Where |
|---|---|
| The levels, a `gen_...()` for each, and the two banks | `www/lib/PuzzleGameSkills.php` |
| Playing a level (the session, checking, timing) | `www/lib/PuzzleGameManagement.php` |
| The pages (`/puzzle-game/`, `/puzzle-game/levels/`) | `www/lib/PuzzleGameUI.php` |
| The endpoints and the browser script | `www/puzzlegame_start_eval.php`, `www/puzzlegame_answer_eval.php`, `www/puzzlegame.js` |
| Saving a time, boards, progress, trophy counts | `www/lib/LightningManagement.php` (`recordRound()`, `puzzleGameProgress()`, `puzzleGameTrophyCounts()`) |

## How it differs from lightning and algebra

Every answer is sent to the server to be checked. The browser never holds an
answer, not even as a hash, and is told one only when the three tries are
used up. The round under way is kept in the session (one at a time).

A finished level is saved in `lightning_rounds` under the level's key, which
always starts with `pz_` (`PuzzleGameSkills::PREFIX`). There is no table of
its own and no migration. As with algebra, the lightning trophies and the
Lightning Skills Game leave these rounds out; a person's lightning history
lists them as "Puzzle Game level N: ..."; and emptying the lightning boards
empties these boards too.

## Answers

Every answer is one number: a whole number, a decimal, or a fraction.
`PuzzleGameSkills::normalize()` drops a `$`, `¢` or `%` and then reads it as
lightning does, so `$4.50` and `4.5` are the same and so are `6/8` and `3/4`.
A level that asks for a decimal does not take the fraction, and the other
way round.

## Adding to it

- A new pattern for a level: add a `case` to its `gen_...()`. If the wording
  matters to a test in `PuzzleGameTest`, add a check there.
- A new logic puzzle: add `[the puzzle, its whole-number answer]` to
  `LOGIC_BANK`.
- A new cryptarithm: add `[the sum, the letter asked for, its digit]` to
  `CRYPTARITHMS`. The tests solve every one by brute force and fail unless
  that letter can only be that digit. Sums are all `+` or all `×`.
- A new level: add it to `SKILLS` with a `gen_...()`. Never rename a key.

## Curricula: one per stretch of grades

The Puzzle Game has a curriculum for each stretch of grades
(`PuzzleGameSkills::CURRICULA`), and a player gets the one for their grade
(`users.grade`, `curriculumForGrade()`):

| id | Grades | What | Where |
|---|---|---|---|
| `g2` | 2 | "Second grade puzzles", see below | `SecondGradePuzzles` |
| `g3` | 3 | "Third grade puzzles", see below | `ThirdGradePuzzles` |
| `g4` | K, 4 to 6 | "4th–6th Grade Puzzles": the 23 levels described above (Percents and Ratios were added for the upper grades; Clever computation, `pz_shortcuts`, is the first level of AMC 8–10 played here too: its problems come from `AmcSkills`, and the two keys are one level, `PuzzleGameSkills::SAME_LEVEL`: a round played under either key counts for both sets' progress, best time and trophies, while each round stays saved under the key it was played with) | `PuzzleGameSkills` |
| `g6` | offered to 6 and up, beside their own | "Pre-AMC8 Puzzles": the bridge to AMC 8–10, see below | `SixthGradePuzzles` |
| `amc` | 6 to 8 | "AMC 8–10": problems in the style of the AMC 8 and AMC 10 | `AmcSkills`, `AmcLessons` |

- A class can be given a curriculum on its edit page (Admin → Classes →
  Edit, `classes.curriculum`, migration 010): its students then get that one
  whatever grade is on their accounts, and a teacher looking at that class
  (on its address) starts on it. Left at "By each student's grade", the
  grade on each account decides, as above.
- A student sees and plays only their own curriculum. A teacher, an admin
  and a guest may open any (`PuzzleGameManagement::curriculaFor()`), and get
  a row of links to switch. `PuzzleGameManagement::start()` enforces it.
- Progress, level boards and trophies are per curriculum
  (`LightningManagement::puzzleGameProgress($userId, $curriculum)`). When a
  student's grade changes they start the new curriculum at its first level;
  what they did in the old one is kept.
- A link names its curriculum (`?set=amc`) only when it is not the viewer's
  own (`SiteResolver::puzzleGameUrl($base, $level, $set)`).
- To add a curriculum for other grades: add it to `CURRICULA`, and make
  `curriculumOf()`, `info()`, `levels()` and `puzzle()` know its class.

## The AMC 8–10 curriculum

Every problem is our own, in the style of the contests; none is copied.

- **Stages.** The levels are in stages, each pitched like a stretch of the
  tests (`AmcSkills::STAGES`: Foundations = AMC 8 questions 1 to 10, Core =
  11 to 20, Challenge = AMC 8 questions 21 to 25 and AMC 10 questions 1 to
  10, Advanced = AMC 10 questions 11 to 20, Expert = AMC 10 questions 21 to
  25): 110 levels in all.
  **Every level of every stage is open from the start**
  (`AmcSkills::applyStages()`): the stages are an order to work in and a
  measure of difficulty, not a lock. "Current" is simply the first level not
  done.
- **Banks.** A level marked `'bank' => true` has no `gen_...()`: its
  questions are written out in `AmcBanks::BANKS` (`www/lib/AmcBanks.php`),
  for the kinds of hard question a pattern cannot make, including the "two
  topics at once" levels. To add a question, add a line there, having worked
  the answer out by two different routes: nothing checks a bank answer. A
  student replaying a bank level meets the same questions again.
- **Mixed sets.** A stage ends with a mixed set (`'mixed' => true`):
  problems drawn from all the stage's levels, with five answers to choose
  from as on the real test (`AmcSkills::choicesFor()`) and one try at each.
- **No repeated pattern in a round.** A level's problems come from a
  handful of patterns. A round takes a pattern it has not had yet while
  there is one (`PuzzleGameSkills::unseenPuzzle()`): a problem's pattern is
  its `'kind'` if it names one (Clever computation names twelve), else the
  shape of its wording with the numbers and names taken out (`shapeOf()`).
  This holds for the 4th–6th Grade Puzzles too. A level whose rounds feel samey
  needs more patterns in its `gen_...()`.
- **Lessons.** Every level but the mixed sets has a "Learn this skill" page
  (`/puzzle-game/learn/?skill=...`, `AmcLessons`), open to guests too.
- **Keys** start with `amc_` (`AmcSkills::PREFIX`); times are saved in
  `lightning_rounds` under them like every other level.
- **Adding a level:** add it to `AmcSkills::SKILLS` among its stage's levels,
  before the stage's mixed set, with its `stage` and `cat`; write
  `gen_{key without amc_}()`; add an `AmcLessons` entry in the same place.
  It needs at least 25 different problems (the tests check), and its answer
  should be a whole number or a fraction so the mixed set can offer choices.
  For a bank level, mark it `'bank' => true` and give it at least 12
  questions in `AmcBanks::BANKS` instead of a `gen_...()`.

## Drawings

Some AMC geometry problems come with a drawing: the generator adds `'figure' => AmcFigures::...()` to the puzzle, an SVG built on the server from the problem's own numbers (given lengths and angles written on, "?" where the answer goes, never the answer). `PuzzleGameManagement::shown()` sends it with the puzzle, a mixed set keeps the drawing of the problem it borrows, and `puzzlegame.js` puts it under the words. Only numbers and letters chosen in `AmcFigures` go into a drawing, never anything a person typed. The hand-written bank questions (`AmcBanks`) have no drawings.

To give another problem a drawing, add a function to `AmcFigures` (work in ordinary coordinates and let `fit()` place them) and attach it in the `gen_...()`.

## First grade: picture puzzles

The curriculum `g1` ("First grade puzzles", `PuzzleGameSkills::CURRICULA`), for
accounts in first grade only (kindergarten and second grade stay on `g4`).
19 levels in `www/lib/FirstGradePuzzles.php` (keys start `p1_`), drawn by
`www/lib/FirstGradeFigures.php`.

Most first graders cannot read a word problem alone, so nearly every puzzle
is a picture with one short sentence, and many are answered by tapping one of
two to four answers. What is different from the other curricula, all of it
set on the curriculum (`'goal'`, `'penalty_ms'`, `'tries'`, `'young'`):

- **Three right answers** finish a level (`goalFor()`), each puzzle gets
  **two tries** (`'tries' => 2` on the puzzle), and a wrong answer **adds no
  time** (`PuzzleGameManagement::penaltyMsFor()`).
- The page is laid out for a small child (`.pg-young`, `data-young`): a big
  picture, big words, answers shown without their letters, no "pencil and
  paper", and a **"Read it to me"** button that speaks the puzzle with the
  browser's own voice (shown only where the browser can speak).
- An answer to tap can be a picture: a puzzle's `'choice_figures'` are small
  SVGs shown on the buttons in place of the words of `'choices'`.
- Here the picture IS the puzzle and is exact: the child answers by counting
  and looking. A hidden number is drawn as "?". Everything drawn carries
  `data-g1="..."` so that `FirstGradePuzzlesTest` can read a picture back out
  of its SVG and work the puzzle out from that and the words alone. A new
  level needs a case in that test's `workedOut()`.
- A round does not repeat a picture: `unseenPuzzle()` tells puzzles apart by
  words and picture together, since many share their words ("What comes
  next?").
- Trophies: the first level and all of them (`pzgame1_...`).

A guest is offered it among the sets on `/puzzle-game/`. The first grade
Lightning game is a separate thing: see "First Grade Lightning" in
`docs/algebra.md`.

## Pre-AMC8 Puzzles: the bridge

`g6` (`www/lib/SixthGradePuzzles.php`, keys start `g6_`) holds what the 4th–6th
Grade Puzzles do not teach and AMC 8–10 takes for granted. Eight levels, all
open from the start (`'all_open'` on the curriculum, `isAllOpen()`):
Probability, Angles, Solid shapes, Organized lists, Counting with a condition,
Tables and graphs, a Challenge of hand-written problems (`CHALLENGES`; three
right answers finish it, the level's own `'goal'`), and a Mixed set with five
answers to choose from and one try (`AmcSkills::choicesFor()` makes the
choices).

- **Who gets it**: it is no grade's own set. A sixth grader has three sets,
  in this order: the 4th–6th Grade Puzzles (their own), the Pre-AMC8 Puzzles,
  AMC 8–10. From seventh grade the own set is AMC 8–10 and the bridge is
  there to go back to (`PuzzleGameSkills::ALSO_FOR_GRADE`,
  `curriculaForGrade()`). A student with more than one set gets the buttons
  that switch between them; teachers and admins still do not
  (`CURRICULUM_BUTTONS`). A class given a curriculum has only that one.
- **Charts** (`SixthGradeFigures`: bar chart, table, pictograph) are exact, so
  the puzzle says `'exact' => true` and the page leaves out "A sketch: not
  drawn to scale".
- **Tests**: `SixthGradePuzzlesTest` counts every pattern-made problem out
  again (every roll of the dice, every cube of the block, every order of the
  line), reads the charts back from their `data-g6` marks, and re-counts the
  challenges that can be counted. A new hand-written challenge must still be
  worked out twice.

## Second grade puzzles

`g2` ("Second grade puzzles"), for accounts in second grade only: 20 levels in
`www/lib/SecondGradePuzzles.php` (keys start `p2_`), with the same gentle
rules and child's layout as first grade (three right, two tries, no time
added, "Read it to me"). Its pictures are more of `FirstGradeFigures`
(arrays, boxes of equal groups, base-ten blocks, a number line to 100, a
ruler, a bar graph, fraction shapes, clocks to five minutes), with the same
`data-g1` marks; `SecondGradePuzzlesTest` reads them back. The last five
levels are short word problems (two-step stories, "how many more", who has
what, how many ways, mystery numbers), which a second grader can read.

## Third grade puzzles

`g3` ("Third grade puzzles"), for accounts in third grade only: 22 levels in
`www/lib/ThirdGradePuzzles.php` (keys start `p3_`). The content turns to
multiplying (arrays and area, leftovers), fractions (named, on a number line,
equal, compared), measuring (perimeter, area, time to the minute, a jug's
scale, money), data (bar graphs with a scale, pictographs with a key, tally
charts), numbers (rounding, patterns, odd and even, mystery numbers) and
stories and logic. Its rules are its own, set on the curriculum: four right
answers a level, the usual three tries, 15 seconds for a wrong answer. The
page is the ordinary one with the "Read it to me" button added (`'speak'`,
`PuzzleGameSkills::readsAloud()`). An answer can be a fraction, typed any way
that is equal. New pictures are in `ThirdGradeFigures` (grid shapes, a
fraction line, fraction bars, a jug, a tally chart, a rounding line); all its
pictures are `'exact'`. `ThirdGradePuzzlesTest` reads them back, several by
where things are drawn (which mark the dot or the water line sits on).

## Ad Hoc BC Calculus Review

`bc` ("Ad Hoc BC Calculus Review", `www/lib/BcCalcPuzzles.php`, keys start
`bc_`): review sets for a BC Calculus class, a unit at a time. It is offered
to 12th grade beside AMC 8–10 (`ALSO_FOR_GRADE`); every level is open. So
far 28 levels in three units (`UNITS`): solving trig equations (special
angles, negative values, the general solution with k, tangent's period,
multiple angles, counting solutions, equations that factor, inverse
functions), polar coordinates (to and from rectangular, other names for a
point, converting equations, families of curves and counting a rose's
petals, limaçons and cardioids, where curves meet), and the calculus of polar
curves, thirteen levels: dr/dθ; dx/dθ and dy/dθ; slope; tangent lines;
horizontal and vertical tangents; distance from the pole (the farthest point,
where it is increasing); particle motion (toward or away from the pole, left
or right, up or down); area (sectors, whole curves); rose petals; the inner
loop of a limaçon; area between two curves that do not cross; area between
curves that do; arc length. Each level has a lesson (`LESSONS`), shown by the
same learn page as the AMC lessons.

- **The calculus levels** share a few helpers: a curve is `curveOf(a, b, fn,
  n)` (r = a + b·fn(nθ), with its derivative as text and as a function); a
  number is written exactly by `nice()` / `exactText()` and a problem whose
  answer cannot be is thrown away and made again; `tickZeros()` finds the
  zeros of a function on the 720 ticks and gives up on a curve whose zeros are
  not all special angles. At the cusp of a cardioid dx/dθ and dy/dθ are both
  0: such an angle is left out of "horizontal tangents" when the tangent
  there is vertical, and the problem is not asked at all when it would be
  horizontal (the answer is open to argument). Areas like π − 3√3/2 are
  `[p, q, s, t, rad]` (`piPlus()`), from a table that the generator checks
  against a numeric integral every time (`LogicException` if they differ).
  `fourOf()` puts the instructive wrong answers (the other loop, the whole
  turn that counts the inner loop twice, the cusp left in) ahead of the
  random ones.

- **Angles are whole numbers of "ticks"**, 720 to a turn, and a set of
  solutions is the set of ticks it covers. Right and wrong answers are built
  as such sets (`covered()`), and `choices()` throws out any wrong answer that
  comes to the same as the right one.
- **Five choices, or typed.** About half the problems that can be are
  answered by typing mathematics (`'expect'` on the puzzle): a list of angles,
  families with k, a value like 2√3 or 6π, or an equation. `MathAnswer`
  (`www/lib/MathAnswer.php`) reads what is typed (π or pi, √ or sqrt, θ,
  theta or t, k, trig and inverse trig, things side by side multiplied) and
  compares numbers, never text: "5π/4 + πk" is the same family as "π/4 + πk",
  "(x − 2)² + y² = 4" the same curve as "x² + y² = 4x". Families are checked
  over three turns each way, so "π/3 + 4πk" is not taken; an equation must
  hold at points of the curve and at none of a set of points off it, and must
  be in the system asked for (`'needs'`, `'forbids'`). The page gives keys
  for the signs a keyboard lacks (`'keys'`) and says how to type it when it
  cannot be read (`'hint'`); `'expect'` never reaches the browser.
- **Graphs** (`BcCalcFigures`) are plotted from the formula and are exact.
- **Tests**: `BcCalcTest` solves every problem again by brute force (every
  half-degree of a turn for the trig, sampled curves, difference quotients
  and numeric integrals for the rest; a region between two curves is measured
  ray by ray from how far each curve reaches, knowing nothing of where they
  cross) and checks that of the five answers
  only the marked one is right, or that a typed answer is taken written
  another way and not when it is a little off. It has caught wrong "wrong
  answers" that happened to be right, so run it on a few seeds
  (`mt_srand(...)` in its `setUp`) after changing a generator.
  `MathAnswerTest` covers the reader itself.

## Honors Geometry: Hardest Parts

`geo` ("Honors Geometry: Hardest Parts", `www/lib/GeometryPuzzles.php`, keys
start `geo_`): the parts of a high school honors geometry course that are
hardest for someone who has already taken an ordinary one, for a student
getting ready to place out of the course. Its units follow Scarsdale High
School's Math 424 curriculum guide. It is offered to 7th to 12th grade beside
AMC 8–10 (`ALSO_FOR_GRADE`); every level is open. 56 levels in eleven units
(`UNITS`):

1. **Logic** (8): converse, inverse and contrapositive; the laws by name
   (Detachment, Modus Tollens, Disjunctive Inference, Syllogism,
   Contrapositive, De Morgan); what follows; negations; truth values and
   tautologies; quantifiers; logic proofs; "and", "or" and inequalities.
2. **Mathematical systems** (6): clock arithmetic, an operation from its
   table, the properties by name, groups, fields, solving equations.
3. **Axiomatic systems and the first theorems** (6): what an axiomatic
   system is, the first postulates, angle theorems with algebra, parallel
   lines, polygons, indirect proof.
4. **Congruent triangles** (5): the criteria, AAS and why SSA fails,
   overlapping triangles and double congruence, isosceles triangles and
   special segments, inequalities.
5. **Quadrilaterals and similarity** (4).
6. **Circles** (6): tangents; arcs and chords; inscribed angles; angles
   inside and outside; lengths of segments; a review of all five.
7. **Solid geometry** (5): prisms and cylinders, pyramids and cones, where
   the formulas come from, the frustum, similar solids.
8. **Coordinate geometry** (4): lines of a triangle, proofs with numbers and
   area, proofs with variables, the inscribed angle proved with coordinates.
9. **Locus and construction** (6): the basic loci, loci on the coordinate
   plane, compound loci, the parabola, basic constructions, constructing
   altitudes, medians and the circles of a triangle.
10. **The four centers of a triangle** (5, `GeometryCenters`): the
    circumcenter, the incenter, the centroid, the orthocenter, and all four
    together (which also draws problems from the other four levels).
11. **Probability** (1): "or" and the counting principle. (Permutations are
    left to the AMC levels.)

How it is put together:

- **A unit or two to a file**, as traits of `GeometryPuzzles`:
  `GeometryLogic`, `GeometrySystems`, `GeometryPlane`, `GeometryCircles`,
  `GeometrySolids`, `GeometryCoordinates`, `GeometryLocus`. A level is made
  by `gen_{key without geo_}()`, by a bank of hand-written questions
  (`GeometryBanks::BANKS[key]`, each `[question, right answer, wrong
  answers]`; the later units' banks are in `GeometryBanksMore`), or by a
  function that sometimes draws on its bank. A level with no function is all
  bank. Lessons are `GeometryLessons::LESSONS`.
- **Five choices (one try), or a number typed.** A number with π or a root
  in it is typed as mathematics (`'expect'`, as in the BC Calculus review).
- **Logic is checked by truth tables.** A statement is a small tree
  (`['imp', X, Y]`, ...); the right answer and every wrong one are told
  apart by their truth tables, and a "wrong" conclusion that would in fact
  follow from the premises is never offered.
- **`'given'`**: a computed problem carries its numbers under `'given'`, for
  the tests. `PuzzleGameManagement::shown()` never sends it to the browser.
- **The only drawing** so far is the table of an operation
  (`GeometryFigures::table()`); the geometry itself is described in words.
- **Tests** (`GeometryPuzzlesTest`): every level for shape, and every
  computed problem worked out again another way: logic by a parser and truth
  tables of its own; clock arithmetic and tables by trying every element;
  angles in a circle by putting points on a circle and measuring; chords and
  secants by turning a line until it crosses where the problem says; volumes
  by thin slices; areas by counting lattice points; loci by intersecting
  them. The banks are checked for shape only: **nothing checks a bank's
  answers, so work a new question out twice.**

## Hard Algebra II

`ha2` ("Hard Algebra II", `www/lib/HardAlgebra2Puzzles.php`, keys start
`ha2_`): drill on the whole of an honors Algebra II and Trigonometry course,
for a student who has met it all and is getting ready to place out of it. A
level is one thing worth drilling, with the weight on what gets forgotten and
what trips people up (sign traps, extraneous roots, domain restrictions,
special cases). Its units follow Scarsdale High School's Math 434 curriculum
guide; three pieces come from the site owner's own material instead. It is
offered to 7th to 12th grade beside AMC 8–10 and Honors Geometry
(`ALSO_FOR_GRADE`), every level is open, and the algebra pages link to it.
107 levels in thirteen units (`UNITS`):

1. **Inequalities, absolute value and rational expressions** (8,
   `HardAlgebra2Algebraic`): quadratic inequalities; absolute value
   equations, inequalities and compound ones; simplifying, adding, complex
   fractions; equations with fractions.
2. **Radicals and complex numbers** (8, `HardAlgebra2Radicals`): simplest
   radical form, variables that may be negative, rationalizing, radical
   equations, gaining and losing roots, i, complex arithmetic, division and
   absolute value.
3. **Quadratics and higher-degree equations** (10, `HardAlgebra2Quadratics`):
   completing the square, the formula, the discriminant, sum and product of
   roots, parabolas, max/min problems, quadratic form, polynomial division,
   the remainder and factor theorems, cubics and quartics.
4. **Relations and functions** (8, `HardAlgebra2Functions`): domain and
   range, what a function is, notation and the difference quotient,
   piecewise functions, variation, algebra of functions, composition,
   inverses.
5. **Conic sections** (8): identifying conics, circles, ellipses,
   hyperbolas, half-conics (`HardAlgebra2Conics`), and the focus and
   directrix of a parabola (`HardAlgebra2Parabolas`, from a study guide of
   the owner's: features, equations, applications).
6. **Transformations** (5, `HardAlgebra2Transformations`): reflections,
   rotations and dilations, compositions and isometries, graph shifts,
   reflections and stretches of graphs.
7. **Exponential and logarithmic functions** (9, `HardAlgebra2ExpLog`).
8. **Circular functions** (9, `HardAlgebra2Circular`): right triangles,
   angles, radians, the unit circle, values from one function and a
   quadrant, csc/sec/cot, graphs (tangent too), inverse trig, equations
   (general solutions too).
9. **Solving triangles, vectors and sinusoids** (9,
   `HardAlgebra2Triangles`).
10. **Trig identities and complex numbers in trig form** (10,
    `HardAlgebra2Identities`).
11. **Probability and statistics** (10, `HardAlgebra2ProbStat`).
12. **Matrices** (8, `HardAlgebra2Matrices`, from a study guide of the
    owner's; not in the school's guide).
13. **Challenge problems** (5, `HardAlgebra2Challenge`, in the style of the
    owner's sheets of hard problems): absolute value, exponents, radicals,
    new equations from the roots of old ones, remainders and identities.

How it is put together:

- **A unit is a class** (two for conics), listed in
  `HardAlgebra2Puzzles::CLASSES` in the order the levels are played. Each
  uses the trait `HardAlgebra2Core` (random numbers, how mathematics is
  written, the shapes of a problem) and has `UNIT`, `SKILLS`
  (`key => ['title', 'trick']`), `LESSONS` (worked examples), perhaps
  `BANKS`, and a `gen_{key without ha2_}()` for each level.
  `HardAlgebra2Puzzles::skills()` joins them; look a level up there or
  through `PuzzleGameSkills::info()`, since there is no one `SKILLS`
  constant.
- **A generator picks a kind** of question at random (most levels have ten
  to twenty-five) and returns a problem, or null when the numbers drawn are
  unsuitable, and is then asked again (`make()`).
- **Five choices (one try), or a number typed.** Every typed answer is read
  as mathematics (`'expect'`, `MathAnswer`), so 3/2, 1.5 and 6/4 are the
  same, and 2√3 is √12. The wrong choices are the answers real mistakes
  give.
- **How things are written** is fixed in the header of `HardAlgebra2Core`:
  "−" for minus, x² x³ x⁴, "3/4", "5√3", "3 − 2i", "x < −2 or x > 3", "all
  real numbers", "no solution". A matrix is stacked rows in a prompt and
  "[2, −1; 5, 3]" in an answer. The tests read answers back, so keep to it.
- **`'given'`**: a computed problem carries its numbers under `'given'` for
  the tests; the browser is never sent it.
- **Tests**: `HardAlgebra2Test` checks every level for shape (a lesson, at
  least two worked examples, five different choices, nothing badly written,
  enough different problems) and that the set is offered and played. Each
  unit has a test of its own (`HardAlgebra2...Test`, sharing
  `HardAlgebra2Checks`) that works every computed answer out again another
  way from `'given'` and the words on the page: putting numbers into
  expressions, trying every grid point in an equation or inequality,
  enumerating outcomes, placing triangles on the plane and measuring,
  multiplying inverses back, finding roots numerically. For multiple choice
  it also proves that no wrong answer is accidentally right. Run one unit's
  test on another seed with `HA2_SEED=7`. The banks of hand-written
  questions (about 200 in all, conceptual ones) are checked for shape only:
  **work a new one out twice.**
- **`MathAnswer` reads the letter t as θ**, so a test that puts a number in
  for t must pass it as `theta`.

