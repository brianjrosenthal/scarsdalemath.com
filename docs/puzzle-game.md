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

## Multi-skill problems (the end of the 4th–6th Grade Puzzles)

After its 23 one-skill levels, `g4` has twenty levels of problems that each
take two steps with two different skills of the earlier levels, the way
contest problems do (Math Olympiads, MOEMS Division E). They are
`MixedSkillsPuzzles` (`www/lib/MixedSkillsPuzzles.php`, keys `pz_mix_01` to
`pz_mix_20`, joined to the end of `PuzzleGameSkills::SKILLS`), and the level
map shows them under three headings after "One skill at a time": Easy (7
levels), Medium (7) and Hard (6). The levels rise in difficulty from a
comfortable two-step problem to the last problem of a contest.

- **A level is a difficulty, not a kind of problem.** It has six TYPES of
  problem, each combining different skills; a type is a problem's `'kind'`,
  so a round of five has five different types.
- **The types are in five classes**, four levels to a class (`MixedSkillsA`
  for levels 1 to 4, ... `MixedSkillsE` for 17 to 20), each using the trait
  `MixedSkillsCore`. A class has `TYPES` (`name => ['level', 'skills',
  'about']`) and a `t_{name}()` for each, which returns `['prompt',
  'answer' (a whole number), 'given']`, or null to be asked again.
- **Every answer is a whole number**, typed.
- **Almost every type is made from numbers drawn at random.** The few whose
  numbers cannot vary (the full cryptarithms, some prime puzzles) are banks
  of at least eight questions each, never fewer than three.
- **Tests**: `MixedSkillsTest` checks the twenty levels as a whole, and each
  class has a test (`MixedSkillsATest` ..., sharing `MixedSkillsChecks`;
  `MIX_SEED=7` for another seed) that works every answer out again another
  way, by brute force or by playing the story out, and checks `'given'`
  against the words on the page. A new type needs an entry there.

The types, in order of difficulty:

**Multi-skill problems: Easy** (levels 1 to 7)

| Level | Type | Skills combined | The two steps |
|---|---|---|---|
| 1 | `perimeter_to_area` | Area and perimeter + Equations and working backwards | From the perimeter and one side of a rectangle to the other side, then the area. |
| 1 | `mean_median` | Mean, median and mode + Equations and working backwards | From the mean of five numbers to the one that is missing, then the median of all five. |
| 1 | `unit_price_change` | Decimals and money + Rates | From the price of a few to the price of one and of another number, then the change in cents. |
| 1 | `pages_per_hour` | Rates + Converting units | Turn hours into minutes, then scale a rate given for a few minutes. |
| 1 | `term_difference` | Arithmetic sequences + Clever computation | Find the step of a pattern, then count the steps between two far-off terms instead of finding them. |
| 1 | `even_factors` | Factors and multiples + Counting | List the factors of a number in pairs, then count the even (or odd) ones. |
| 2 | `ribbon_pieces` | Measurement + Converting units + Remainders | Turn meters into centimeters, then divide with a remainder: the pieces, or what is left over. |
| 2 | `ratio_difference` | Ratios + Equations and working backwards | From a ratio and a difference to the size of one part, then the total. |
| 2 | `speed_minutes` | Distance, speed and time + Converting units | Turn minutes into a fraction of an hour (or back), then use distance = speed × time. |
| 2 | `fraction_of_what_is_left` | Fractions + Equations and working backwards | A fraction of the money, then a fraction of what is LEFT, forwards or working backwards. |
| 2 | `primes_in_range` | Primes + Clever computation | Find the primes between two numbers, then add them cleverly. |
| 2 | `multiples_between` | Divisibility rules + Counting | Find the first and the last multiple in a range, then count from one to the other. |
| 3 | `mean_next_score` | Mean, median and mode + Equations and working backwards | From a mean to a total, then the score that brings the total to what the new mean needs. |
| 3 | `tiles_for_floor` | Area and perimeter + Converting units | Turn meters into centimeters, then count the tiles along each side and multiply. |
| 3 | `weeks_and_days` | Remainders + Measurement | Days of the week repeat every 7: a remainder gives the day, or the last date that falls on it. |
| 3 | `multiples_of_either` | Counting + Divisibility rules | Count the multiples of each number, then take away the ones counted twice. |
| 3 | `fraction_of_class` | Fractions + Ratios | The rest of the group is the other fraction: find one part, then the whole or the difference. |
| 3 | `consecutive_sum` | Clever computation + Mean, median and mode | The middle of consecutive numbers is their mean: divide the sum, then step out to the end. |
| 4 | `percent_then_fraction` | Percents + Fractions | From a percent of a number back to the number, then a fraction of it. |
| 4 | `ages_mean_difference` | Mean, median and mode + Equations and working backwards | From the mean of the ages to their sum, then a sum and a difference give each age. |
| 4 | `handshakes_and_more` | Triangular numbers + Counting | Count the handshakes among the children (1 + 2 + …), then add the ones with the adults. |
| 4 | `sequence_multiples` | Arithmetic sequences + Divisibility rules | Find the first multiple in a pattern and how often they come, then count them in the first terms. |
| 4 | `venn_fractions` | Venn diagrams + Fractions | The two fractions overlap by the fraction in both: find it, then the whole group from the number in both. |
| 4 | `coins_value` | Decimals and money + Equations and working backwards | Suppose every coin is the smaller kind, then make up the missing cents by swapping coins. |
| 5 | `sides_in_ratio` | Area and perimeter + Ratios | From the ratio of the sides and the perimeter of a rectangle to its sides, then its area. |
| 5 | `mean_of_sequence` | Mean, median and mode + Arithmetic sequences | Find the last number of a pattern that goes up by the same step, then the mean (the middle of the first and the last). |
| 5 | `same_remainder` | Remainders + Factors and multiples | The same remainder for two divisors: a common multiple plus the remainder, the first one past a given number. |
| 5 | `walking_toward` | Distance, speed and time + Equations and working backwards | Two people walk toward each other: when they meet (the speeds add), then how far one has walked. |
| 5 | `ratio_to_percent` | Ratios + Percents | A ratio turned into a percent of the whole, or a percent turned into a ratio to find the other group. |
| 5 | `digit_sum_count` | Counting + Digits and cryptarithms | Count the numbers whose digits have a given sum, difference or product by listing them in order. |
| 6 | `half_and_more` | Fractions + Equations and working backwards | Half and a few more are given away, twice: work backwards from what is left. |
| 6 | `two_primes` | Primes + Factors and multiples | Two primes with an odd sum (one must be 2) or a given product (factor it), then their product or sum. |
| 6 | `l_shape` | Area and perimeter + Rates | The area or the perimeter of an L-shaped room (a rectangle with a corner cut out), then the cost at a price per meter. |
| 6 | `speeds_in_ratio` | Ratios + Distance, speed and time | Speeds in a ratio: the other rider's distance in the same time, or how far apart they are after some hours. |
| 6 | `numbers_from_digits` | Counting + Divisibility rules | Count the three-digit numbers made from given digits that are even, odd or multiples of 5: choose the last digit first. |
| 6 | `replaced_number` | Mean, median and mode + Equations and working backwards | One number of a list is replaced and the mean changes: the change in the total gives the new (or the old) number. |
| 7 | `class_average` | Mean, median and mode + Ratios | The mean of two groups of different sizes put together, or one group's mean from the mean of the whole class. |
| 7 | `sum_of_odds` | Arithmetic sequences + Clever computation | How many odd numbers there are, then their sum as a square (1 + 3 + 5 + ... = n × n), or the other way round. |
| 7 | `missing_digit` | Divisibility rules + Digits and cryptarithms | The digit that makes a number divisible by 9, by 3, by 6, or by both 3 and 4: one rule, or two rules at once. |
| 7 | `venn_percent` | Venn diagrams + Percents | Percents of a class turned into numbers of students, then a Venn diagram for neither or exactly one. |
| 7 | `consecutive_product` | Equations and working backwards + Clever computation | Consecutive numbers from their sum (the middle is the mean), then the product of the smallest and the largest. |
| 7 | `bells_together` | Factors and multiples + Converting units | The least common multiple of two periods, then how many times it fits into a stretch given in a larger unit. |

**Multi-skill problems: Medium** (levels 8 to 14)

| Level | Type | Skills combined | The two steps |
|---|---|---|---|
| 8 | `square_tiles` | Factors and multiples + Area and perimeter | The largest square tile for a floor (greatest common factor) or the smallest square made of tiles (least common multiple), then how many tiles. |
| 8 | `up_then_down` | Percents + Decimals and money | A price goes up by a percent, then the new price goes down by a percent: the price in cents, or the change. |
| 8 | `there_and_back` | Distance, speed and time + Mean, median and mode | Out at one speed and back at another: the time of each part, then total distance over total time. |
| 8 | `repeating_pattern` | Remainders + Counting | A pattern repeats: divide to find the whole repeats and the beads left over, then count one color in both. |
| 8 | `painters` | Work problems + Fractions | Two workers' rates added as fractions of the job per hour, then the time in minutes (after one has worked alone for an hour, in the harder kind). |
| 8 | `smallest_fence` | Area and perimeter + Factors and multiples + Counting | Every rectangle of a given area from its factor pairs, then the smallest perimeter, the spread of perimeters, or how many there are. |
| 9 | `removed_number` | Mean, median and mode + Equations and working backwards | From two means to two totals, then the number that was taken away is their difference. |
| 9 | `three_part_ratio` | Ratios + Equations and working backwards | From the difference between two shares of a three-part ratio to one part, then to another share or the total. |
| 9 | `square_and_rectangle` | Area and perimeter + Equations and working backwards | From a rectangle to the square with the same perimeter, then the difference of the two areas. |
| 9 | `odd_number_of_factors` | Factors and multiples + Counting | Only squares have an odd number of factors (only squares of primes have three); then count them in a range. |
| 9 | `digit_sum_extremes` | Digits and cryptarithms + Divisibility rules | The divisibility rule fixes the last digits, then the digit sum is shared out to make the number as small or as large as possible. |
| 9 | `alone_then_together` | Work problems + Fractions | The fraction of a job done by one person alone, then the time two people take for the rest. |
| 10 | `consecutive_odds` | Arithmetic sequences + Equations and working backwards | From the sum of consecutive odd or even numbers to the middle, then to the ends or their product. |
| 10 | `percent_equals_percent` | Percents + Ratios | A percent of one number equal to a percent of another gives their ratio; the sum or difference then gives the numbers. |
| 10 | `reversed_sum` | Digits and cryptarithms + Divisibility rules | A two-digit number plus its reverse is 11 times its digit sum; then list the numbers with that digit sum. |
| 10 | `head_start` | Distance, speed and time + Rates | The distance of a head start, then the time to close it at the difference of the two speeds. |
| 10 | `shaded_triangle` | Area and perimeter + Fractions | Fractions of the sides of a rectangle give a triangle; its area is taken from the rectangle's. |
| 10 | `primes_and_parity` | Primes + Logic | An odd sum or difference of two primes means one of them is 2; then find the other and combine them. |
| 11 | `two_remainders` | Remainders + Factors and multiples | Find a number with two different remainders, then step by the LCM of the divisors past a bound. |
| 11 | `sequence_from_two_terms` | Arithmetic sequences + Equations and working backwards | From two numbers of an arithmetic pattern to its step, then to a far number or the first. |
| 11 | `workers_and_days` | Rates + Ratios | From workers, days and output to what one worker does in a day, then scale both the workers and the days. |
| 11 | `venn_with_neither` | Venn diagrams + Equations and working backwards | Take away those who do neither, find the overlap, then those who do only one. |
| 11 | `back_to_the_price` | Percents + Equations and working backwards | From a sale price back to the full price, then to the saving or to the price at another discount. |
| 11 | `terms_then_sum` | Arithmetic sequences + Clever computation | Count the numbers in an arithmetic list from its first and last, then add them by pairing. |
| 12 | `all_the_rectangles` | Area and perimeter + Factors and multiples + Counting | List the factor pairs of an area, then compare the perimeters of the rectangles they make. |
| 12 | `handshakes_backwards` | Triangular numbers + Equations and working backwards | From a number of handshakes back to the number of people, then the handshakes after more arrive. |
| 12 | `minus_reversed` | Digits and cryptarithms + Equations and working backwards | A number minus its reverse is 9 times the difference of its digits; with their sum, find both digits. |
| 12 | `arrival_time` | Distance, speed and time + Converting units | Distance and speed give a driving time in hours and minutes, then clock arithmetic past noon. |
| 12 | `five_numbers` | Mean, median and mode + Logic | The mean gives the total and the median fixes the middle; make the other three as small as they can be. |
| 12 | `gcf_and_lcm` | Factors and multiples + Equations and working backwards | The product of two numbers is their GCF times their LCM; divide by the number that is known. |
| 13 | `heads_and_legs` | Equations and working backwards + Logic | Two kinds of thing, how many there are and how many legs (wheels, points, seats) in all: suppose they were all one kind, then trade. |
| 13 | `page_digits` | Counting + Arithmetic sequences | The digits used to number the pages of a book: count the one-, two- and three-digit page numbers, then add up (or work back to the last page). |
| 13 | `repeating_decimal_digit` | Decimals and money + Remainders | A repeating decimal: the remainder of the place by the length of the block finds the digit (or the sum of the first digits). |
| 13 | `unit_fractions` | Fractions + Factors and multiples | The missing unit fraction in a sum or a difference: a common denominator, then simplify to 1 over a whole number. |
| 13 | `upstream_downstream` | Distance, speed and time + Equations and working backwards | A boat with and against the current: the two speeds from distance and time, then the boat and the current from their sum and difference. |
| 13 | `weighted_scores` | Percents + Mean, median and mode | Tests with different numbers of questions: turn percents into questions right, then find the percent of them all. |
| 14 | `squares_in_a_grid` | Counting + Area and perimeter | Squares of every size in a grid: how many places a square of each size fits, then add (or pick out one area). |
| 14 | `trailing_zeros` | Factors and multiples + Primes | Zeros at the end of a product: count the factors of 5 and of 2, and each pair makes a 10. |
| 14 | `sum_of_multiples` | Arithmetic sequences + Remainders + Factors and multiples | Find the first and last number of the kind asked for and how many there are, then add the arithmetic sequence. |
| 14 | `ages_in_ratio` | Ratios + Equations and working backwards | Two ages in one ratio now and in another some years away: the difference of the ages never changes. |
| 14 | `painted_cube` | Counting + Measurement | A painted block cut into unit cubes: where the cubes with two, one or no painted faces are, then how many. |
| 14 | `tap_and_drain` | Work problems + Rates | One tap runs alone for a while, then a drain or a second tap is opened: the fraction filled so far, then the combined rate for the rest. |

**Multi-skill problems: Hard** (levels 15 to 20)

| Level | Type | Skills combined | The two steps |
|---|---|---|---|
| 15 | `contains_a_digit` | Counting + Digits and cryptarithms | How many numbers have a certain digit (count the ones that do not, and subtract), or how often the digit is written (place by place). |
| 15 | `consecutive_addends` | Arithmetic sequences + Factors and multiples | A number as a sum of consecutive numbers: the middle of the run is the mean, so the lengths that work come from the factors. |
| 15 | `remainder_of_a_big_sum` | Remainders + Clever computation | The remainder of a big product, power or sum: take the remainders of the pieces first, or find the pattern that repeats. |
| 15 | `path_around` | Area and perimeter + Decimals and money | A path all round a rectangle: the outer area minus the inner, then the cost at a price with cents. |
| 15 | `ways_to_pay` | Counting + Decimals and money | The ways to pay an amount with two or three kinds of coin: an organized list by the number of the biggest coin. |
| 15 | `two_speeds_same_distance` | Distance, speed and time + Fractions | A fraction of a trip at one speed and the rest at another: the time of each part, then the total time or the true average speed. |
| 16 | `exactly_three_factors` | Primes + Factors and multiples | Numbers with exactly three factors are the squares of primes (with four: a prime cubed or two primes multiplied), then count or add them. |
| 16 | `digits_and_divisibility` | Digits and cryptarithms + Divisibility rules | Two missing digits and two divisibility rules: one rule fixes the end of the number, the other the sum of its digits. |
| 16 | `sum_reaches_target` | Arithmetic sequences + Equations and working backwards | How many terms of an arithmetic sequence must be added to reach or pass a total: estimate with the sum formula, then check each side. |
| 16 | `after_the_transfer` | Ratios + Equations and working backwards | A ratio before and after one person gives the other some: the total does not change, so put both ratios in the same number of parts. |
| 16 | `most_and_least_overlap` | Venn diagrams + Logic | The fewest and the most who can be in both groups (or in all three): push the groups apart, then stack them. |
| 16 | `calendar_arithmetic` | Remainders + Measurement | Count the days across the months to a later date, then use the remainder by 7 to find a weekday there. |
| 17 | `digit_sum_of_a_range` | Counting + Clever computation | Count how often each digit is written in the ones and in the tens place, then add them up place by place. |
| 17 | `ages_from_a_product` | Factors and multiples + Logic | List the ways three ages can multiply to the product, then use the sum and the clue to leave one. |
| 17 | `snail_in_a_well` | Equations and working backwards + Logic | Find the gain of a full day and night, then see that the last day has no slide back. |
| 17 | `clock_hands` | Measurement + Fractions | Place the minute hand, then move the hour hand the right fraction of the way to the next hour. |
| 17 | `three_workers` | Work problems + Equations and working backwards | Add the three pairs' rates to get twice the rate of all three, then take a pair away for one alone. |
| 17 | `palindromes` | Counting + Divisibility rules | Turn a divisibility rule into a condition on the digits of a palindrome, then count the choices. |
| 18 | `last_digit_of_a_power` | Remainders + Arithmetic sequences | Find the cycle of ones digits of the powers, then use the exponent's remainder to find its place in the cycle. |
| 18 | `number_of_factors` | Primes + Factors and multiples | Break the number into primes, then count its factors from the powers of each prime. |
| 18 | `trains_passing` | Distance, speed and time + Converting units | Change kilometers per hour to meters per second, then use the whole distance the train must cover, its own length included. |
| 18 | `staircase_shape` | Area and perimeter + Clever computation | Find the size of the shape from its area, then see that its perimeter is that of the rectangle round it. |
| 18 | `groups_and_means` | Mean, median and mode + Ratios | Compare each group's mean with the overall mean to get the ratio of the groups, then share the total in that ratio. |
| 18 | `tank_and_weights` | Fractions + Equations and working backwards | The difference of the two weights is a fraction of the contents; find the contents, then the empty weight. |
| 19 | `three_remainders` | Remainders + Factors and multiples | Use the least common multiple for the remainders that agree, then step through those numbers until the last condition fits. |
| 19 | `grid_paths` | Counting + Logic | Count the routes to a corner and from it on by adding along the grid, then multiply (and subtract to avoid it). |
| 19 | `largest_with_property` | Digits and cryptarithms + Divisibility rules | Start from the largest number with different digits, then adjust the last digits to pass the divisibility rule. |
| 19 | `alternating_sum` | Arithmetic sequences + Clever computation | Pair the terms so every pair is the same, then count the pairs from the sequence. |
| 19 | `profit_and_discount` | Percents + Equations and working backwards | Take a percent of a price, then a percent of the new price, and compare the result with the start. |
| 19 | `figure_patterns` | Triangular numbers + Arithmetic sequences | Find the rule for the nth figure, then use it backwards or add the figures up. |
| 20 | `prime_puzzles` | Primes + Logic | Use odd and even to see that one prime must be 2 (or list the candidates), then use the other clue. |
| 20 | `couples_handshakes` | Counting + Triangular numbers | Count all the pairs of people, then take away the pairs that do not shake hands. |
| 20 | `candles_and_tanks` | Rates + Equations and working backwards | Write what is left of each after a time from its rate, then find the time when one is a multiple of the other. |
| 20 | `overlapping_squares` | Area and perimeter + Fractions | From one square and its fraction get the overlap, from that the other square, then add without counting the overlap twice. |
| 20 | `full_cryptarithm` | Digits and cryptarithms + Logic | Find the carries first, then work out every letter of the sum. |
| 20 | `consecutive_and_factors` | Factors and multiples + Arithmetic sequences + Triangular numbers | Count the multiples of a prime, of its square and so on among 1 to n; or find the pattern in the triangular numbers. |

## Multi-skill problems of AMC 8–10

The AMC set has twenty levels of the same kind as the 4th–6th grade ones
above, joining two AMC 8 topics in one problem: `AmcMixedPuzzles`
(`www/lib/AmcMixedPuzzles.php`, keys `amc_mix_01` to `amc_mix_20`). They are
joined into `AmcSkills::SKILLS` after Stage 3, where the AMC 8 material ends,
and before the AMC 10 stages, as three stages of their own
(`AmcSkills::STAGES` 6, 7 and 8, `MULTI_SKILL_STAGES`): "Multi-skill
problems: Easy" (7 levels, like AMC 8 questions 6 to 12), "Medium" (7, like
13 to 20) and "Hard" (6, like 21 to 25). Their headings have no stage number
(`AmcSkills::stageLabel()`), so Stages 4 and 5 keep their names. They have
no mixed set and no lessons, and a round is five right answers, as in the
AMC 8 stages (`'goal' => 5`).

They are built exactly like the 4th–6th grade ones (classes `AmcMixedA` to
`AmcMixedE` with `TYPES` and a `t_{name}()` each, the trait
`MixedSkillsCore`, tests `AmcMixedTest` and `AmcMixedATest` ... with
`MixedSkillsChecks`), with these differences:

- **An answer may be a fraction** where it must be (a probability): the type
  returns `'fraction' => [top, bottom]`, and its question begins "As a
  fraction, ...". Everything else is a whole number.
- **No answer has π in it.** A problem asks "the area is kπ; what is k?" or
  "a − kπ; what is a + k?".
- **Every figure is described in words**; there are no drawings.
- **A year** is shown without a comma (`'plain' => true`).
- All 120 types are made from numbers drawn at random; a few draw on small
  tables (the rotation counts of level 20), each entry recounted in the test.

The types, in order of difficulty:

**Multi-skill problems: Easy** (levels 1 to 7 of the twenty)

| Level | Type | Topics joined | The two steps |
|---|---|---|---|
| 1 | `stretched_rectangle` | Percents + Perimeter and area | A percent more of the length and a percent less of the width give the new sides; then the new area, or how far it is from the old one. |
| 1 | `two_group_mean` | Mean, median and mode + Ratios and proportions | A ratio gives the sizes of two groups; their means are then weighted by those sizes. |
| 1 | `sale_then_tax` | Fractions and decimals + Percents | A fraction off gives the sale price; then a percent of that is the tax. |
| 1 | `speed_units` | Rates and unit conversion + Distance, speed and time | Change a speed per second into a distance per minute in the larger unit; then distance = speed × time, or time = distance ÷ speed. |
| 1 | `angle_ratio` | Angles and polygons + Ratios and proportions | The angle sum of the polygon is shared in the ratio; then the largest angle, or the largest minus the smallest. |
| 1 | `prime_digit_sum` | Primes and prime factorization + Divisibility and digits | List the numbers with the digit sum, then keep the primes among them. |
| 2 | `square_and_circle` | Circles + Perimeter and area | The side of the square gives the radius (or the radius the square); then one area is taken from the other. |
| 2 | `dice_and_numbers` | Probability + Primes and prime factorization + Factors, GCD and LCM | Count the rolls of two dice whose sum or product is prime, a multiple, a factor or a square; then divide by all the rolls. |
| 2 | `consecutive_from_mean` | Even, odd and consecutive numbers + Mean, median and mode | The mean (or the sum) of consecutive even or odd numbers is their middle; step out from it to the ends. |
| 2 | `alone_then_both` | Work + Fractions and decimals | The fraction of the job one does alone, then the time both take for the fraction that is left. |
| 2 | `powers_of_two_and_five` | Exponents and roots + Clever computation | Pair the 2s with the 5s to make a power of 10; what is left over gives the digits. |
| 2 | `rectangle_two_facts` | Perimeter and area + Two unknowns | The perimeter and a relation between length and width give both sides; then the area. |
| 3 | `missing_side_area` | Triangles and the Pythagorean theorem + Perimeter and area | The Pythagorean theorem gives a missing leg, height or half diagonal; then the area of the figure. |
| 3 | `two_leg_trip` | Distance, speed and time + Mean, median and mode | The time of each leg from its distance and speed; then the whole distance over the whole time. |
| 3 | `three_timetables` | Factors, GCD and LCM + Clocks and calendars | The LCM of three intervals is how often all three meet; then count the meetings in a stretch of the day, or find the first one after noon. |
| 3 | `mixture_to_percent` | Percents + Ratios and proportions | The amount of juice at the start, then how much must be added for it to be the stated percent of the whole. |
| 3 | `digits_and_divisibility` | Counting, permutations and combinations + Divisibility and digits | A divisibility rule fixes the choices for the last digit; then the other digits are counted place by place. |
| 3 | `sequence_from_two_terms` | Sequences and patterns + Equations and working backwards | Two terms give the step and the first term; then the first term past a value, or the sum of the first terms. |
| 4 | `tank_and_liters` | Volume and surface area + Rates and unit conversion | The volume of water to a depth in cubic centimeters, changed into liters; then the time at a rate (or the other way round). |
| 4 | `two_from_a_ratio` | Probability + Ratios and proportions | A ratio and a total give how many there are of each color; then the probability for two drawn without replacement. |
| 4 | `lattice_figures` | Coordinate geometry + Perimeter and area | Read a base and a height (or two legs of a right triangle) from the coordinates; then the area or the perimeter. |
| 4 | `how_many_fit` | Inequalities, largest and smallest + Counting, permutations and combinations | Solve two inequalities for the smallest and the largest whole number that fit; then count from one to the other. |
| 4 | `day_of_the_week` | Remainders and units digits + Clocks and calendars | Count the days (through the months, or from the hours); then the remainder by 7 moves the day of the week. |
| 4 | `shadows` | Similar figures and scale + Equations and working backwards | Find the two similar triangles that a light and a shadow make; then solve the proportion for the unknown length. |
| 5 | `cube_surface_volume` | Volume and surface area + Exponents and roots | From a cube's surface area (or volume) to its edge by a root, then to the other; or from three face areas of a box to its edges and its volume. |
| 5 | `percent_of_percent` | Percents + Overlapping sets | From those in both groups back through a percent to one group, and through another percent to the whole school; then those outside. |
| 5 | `right_angle_travellers` | Triangles and the Pythagorean theorem + Distance, speed and time | Two distances from speeds and different times, then the Pythagorean theorem for how far apart. |
| 5 | `reversed_and_divisible` | Divisibility and digits + Equations and working backwards | The change on reversing gives the difference of the digits; a divisibility test then picks the one number. |
| 5 | `polygon_diagonals` | Angles and polygons + Counting, permutations and combinations | From an angle of a regular polygon (or its angle sum) to the number of sides, then count the diagonals. |
| 5 | `committee_probability` | Counting, permutations and combinations + Probability | Count all the committees and those with (or without) two particular people; the probability is their ratio. |
| 6 | `circle_ring` | Circles + Ratios and proportions | The ratio of two radii and one area or circumference give both radii; then the area of the ring or the other circle. |
| 6 | `ages_in_ratio` | Two unknowns + Ratios and proportions | Shift the sum of two ages to the year of the ratio, share it in the ratio, and shift back. |
| 6 | `power_remainders` | Remainders and units digits + Exponents and roots | The remainders of powers repeat in a cycle; place each exponent in its cycle, then combine the remainders. |
| 6 | `trapezoid_or_rhombus` | Perimeter and area + Triangles and the Pythagorean theorem | A right triangle inside the figure gives the missing height, side or diagonal; then the area or the perimeter. |
| 6 | `two_group_means` | Mean, median and mode + Two unknowns | The means of two groups and of the whole class, with the size of the class, give the size of each group. |
| 6 | `codes_with_parity` | Counting, permutations and combinations + Even, odd and consecutive numbers | Choose the restricted last digit first, then count the other places with the multiplication principle. |
| 7 | `poured_water` | Volume and surface area + Fractions and decimals | A fraction of a tank's volume is the water; divide by another base (or add a sunken cube) for the new depth. |
| 7 | `track_laps` | Distance, speed and time + Factors, GCD and LCM | Two lap times: the LCM brings both runners back to the start, and the difference of their rates gives the first pass. |
| 7 | `fraction_tank` | Fractions and decimals + Rates and unit conversion | The difference of two fractions of a tank is a known number of gallons; then the time to fill what is left. |
| 7 | `semicircle_shapes` | Circles + Perimeter and area | A rectangle with one or two semicircles: its area or the distance around it, as a whole number plus a multiple of π. |
| 7 | `parity_probability` | Probability + Even, odd and consecutive numbers | A product is odd only when both numbers are odd, a sum is odd when exactly one is; count the pairs. |
| 7 | `square_multiplier` | Exponents and roots + Primes and prime factorization | Factor into primes, then make every exponent even (or a multiple of 3), or count the factors with even exponents. |

**Multi-skill problems: Medium** (levels 8 to 14 of the twenty)

| Level | Type | Topics joined | The two steps |
|---|---|---|---|
| 8 | `midpoint_figures` | Perimeter and area + Similar figures and scale | Joining midpoints halves a square's area and quarters a triangle's; do it twice or three times, forwards or backwards. |
| 8 | `boat_and_current` | Distance, speed and time + Two unknowns | Two trips give the speed with and against the current; their sum and difference give the two speeds. |
| 8 | `grid_figures` | Counting, permutations and combinations + Coordinate geometry | Choose points of a small grid: triangles are all triples less the collinear ones; rectangles are two columns and two rows. |
| 8 | `profit_chain` | Percents + Equations and working backwards | A markup and then a discount make one multiplier; from the profit or the sale price work back to the cost. |
| 8 | `mean_median_mode` | Mean, median and mode + Inequalities, largest and smallest | The median and the mode fix three of five numbers and the mean fixes the total; push the others as far as they go. |
| 8 | `tiles_and_blocks` | Factors, GCD and LCM + Perimeter and area + Volume and surface area | The LCM is the side of the smallest square and the GCD the side of the largest tile or cube; then count how many fit. |
| 9 | `shaded_percent` | Perimeter and area + Percents | The area of a tilted square or a triangle by taking corner triangles away, then that area as a percent of the figure. |
| 9 | `at_least_one_of_three` | Probability + Fractions and decimals | Multiply three different fractions for "none of them", then take the product from 1. |
| 9 | `consecutive_sums` | Even, odd and consecutive numbers + Divisibility and digits | Which numbers are sums of k consecutive numbers (a remainder on dividing by k), then count them in a range. |
| 9 | `pipe_opened_late` | Work + Fractions and decimals | From the time together and one time alone to the other pipe's time, then the fraction left when it has run alone. |
| 9 | `triangle_on_the_grid` | Coordinate geometry + Triangles and the Pythagorean theorem | Read the base and the height off the coordinates, then two Pythagorean triples give the slanted sides and the perimeter. |
| 9 | `row_with_two_rules` | Counting, permutations and combinations + Logic | Count the rows with two people together as one block, then take away or place a third person by a second rule. |
| 10 | `two_cylinders` | Volume and surface area + Ratios and proportions | The ratio of the radii is squared and joined to the ratio of the heights, then the proportion gives a volume or a height. |
| 10 | `survey_in_percents` | Overlapping sets + Percents | The percents of two overlapping sets and of neither give the percent in both, then a count of the people. |
| 10 | `three_digit_multiples` | Divisibility and digits + Counting, permutations and combinations | A divisibility rule says what the digits must do, then the numbers with a property of their digits are counted in order. |
| 10 | `digits_that_repeat` | Sequences and patterns + Remainders and units digits | Write a list made by a rule until it goes round, then a remainder finds a far digit or the sum of many. |
| 10 | `cut_by_a_parallel` | Similar figures and scale + Perimeter and area | A ratio along a side gives the scale of the small triangle, its square the ratio of the areas, and a subtraction the trapezoid. |
| 10 | `tickets_as_a_percent` | Two unknowns + Percents | Two equations give the number of each ticket, then one kind's money as a percent of all of it. |
| 11 | `right_triangle_in_a_circle` | Circles + Triangles and the Pythagorean theorem | The hypotenuse of an inscribed right triangle is a diameter: go between the circle's area and the sides with the Pythagorean theorem. |
| 11 | `two_numbers_chosen` | Probability + Counting, permutations and combinations | Count the pairs from 1 to n, then the pairs with a property (by parity, by multiples, by difference). |
| 11 | `five_different_numbers` | Inequalities, largest and smallest + Mean, median and mode | The mean gives the total, then the other numbers are made as small as they can be to push one up. |
| 11 | `exponent_equation` | Exponents and roots + Equations and working backwards | Write both sides as powers of one base (or factor a power out), then solve the equation in the exponents. |
| 11 | `hands_of_a_clock` | Clocks and calendars + Angles and polygons | The hands turn 6° and ½° a minute: write the angle between them, then solve both ways round for a whole minute. |
| 11 | `paths_and_a_point` | Counting, permutations and combinations + Coordinate geometry | Count the paths to a point and from it and multiply, then (to avoid it) take them from all the paths. |
| 12 | `solids_of_cubes` | Volume and surface area + Counting, permutations and combinations | See the solid from its directions and count faces (a staircase, an L, a block with a cube out), or count cubes by where they sit. |
| 12 | `special_factors` | Primes and prime factorization + Factors, GCD and LCM | Factor into primes (or count the primes in a factorial), then count the choices of exponents that give the kind of factor asked for. |
| 12 | `mixing_strengths` | Percents + Ratios and proportions | Balance the two strengths about the mixture's: the amounts are in the ratio of the distances the other way round. |
| 12 | `exact_amounts` | Remainders and units digits + Equations and working backwards | One equation in two whole numbers: a remainder finds the first solution, then the others come in steps. |
| 12 | `isosceles_angle_chase` | Angles and polygons + Triangles and the Pythagorean theorem | The base angles of one isosceles triangle, then those of a second one inside or beside it, then a subtraction. |
| 12 | `random_point` | Probability + Perimeter and area + Coordinate geometry | Draw the region the condition describes in the rectangle, find its area (often by subtraction), then divide by the whole. |
| 13 | `percent_chain_back` | Percents + Equations and working backwards | Turn three changes in a row into multipliers, then undo them from the final value back to the start. |
| 13 | `digit_count_cases` | Counting, permutations and combinations + Divisibility and digits | A divisibility rule says what the digits must do; then count the palindromes, the rising numbers or the digit sums case by case. |
| 13 | `lattice_polygon_area` | Coordinate geometry + Perimeter and area | Box the polygon in a rectangle from its coordinates, then take away the right triangles in the corners. |
| 13 | `ratio_bag_probability` | Probability + Ratios and proportions | From a ratio and a total or a difference to the number of each color, then a probability for two draws without replacement. |
| 13 | `three_quantity_rates` | Rates and unit conversion + Ratios and proportions | From machines, output and hours to what one machine does in an hour, then an order during which the number of machines changes. |
| 13 | `mean_removed_added` | Mean, median and mode + Two unknowns | Each mean gives a total; two totals give each of two unknown numbers, which are then combined. |
| 14 | `chord_and_ring` | Circles + Triangles and the Pythagorean theorem | A radius to the end of a chord makes a right triangle: find each chord's distance from the center, then combine them (or the ring's area). |
| 14 | `exact_purchase` | Two unknowns + Divisibility and digits | One equation in two whole numbers: use divisibility to find one solution, step to the others, then count or compare them. |
| 14 | `water_in_a_box` | Volume and surface area + Equations and working backwards | The volume of water does not change: find it, then solve for the depth over a new base (a box on another face, or a block standing in a tank). |
| 14 | `collapsing_sums` | Sequences and patterns + Clever computation | See the pattern (pairs, a difference of squares, terms that cancel), then count the pairs or simplify what is left. |
| 14 | `three_clubs` | Overlapping sets + Inequalities, largest and smallest | Fill a three-circle diagram from the middle outwards, or count the memberships to find the least possible overlap of all three. |
| 14 | `lowest_terms_count` | Factors, GCD and LCM + Fractions and decimals | A fraction is in lowest terms when its top shares no prime with the bottom: factor the bottom, then count (or add) the tops. |

**Multi-skill problems: Hard** (levels 15 to 20 of the twenty)

| Level | Type | Topics joined | The two steps |
|---|---|---|---|
| 15 | `regular_polygon_angles` | Angles and polygons + Triangles and the Pythagorean theorem | The interior angles of two regular polygons on one side give the angle between two equal sides; the isosceles triangle gives the rest. |
| 15 | `complement_probability` | Probability + Counting, permutations and combinations | Count the arrangements that are easier to count (the opposite event, or by cases), then divide by all of them. |
| 15 | `remainder_conditions` | Remainders and units digits + Factors, GCD and LCM | Satisfy the remainder conditions one modulus at a time, then repeat with the least common multiple to find or count the numbers. |
| 15 | `triangle_area_ratios` | Perimeter and area + Ratios and proportions | Triangles with the same height have areas in the ratio of their bases: apply that twice (or three times and subtract). |
| 15 | `meet_twice` | Distance, speed and time + Ratios and proportions | By the second meeting the two have covered three lengths of the path together, so each has gone three times as far as by the first. |
| 15 | `powers_compared` | Exponents and roots + Inequalities, largest and smallest | Rewrite the powers with a common exponent (or bracket a number between powers), then count the whole numbers that fit. |
| 16 | `box_diagonal_paths` | Triangles and the Pythagorean theorem + Volume and surface area | Find the edges of the box or unfold two of its faces flat, then use the Pythagorean theorem (twice, or on the unfolded rectangle). |
| 16 | `restricted_committees` | Counting, permutations and combinations + Logic | Count all the choices with combinations, then take away (or build separately) the ones a condition forbids. |
| 16 | `weighted_average_twist` | Percents + Mean, median and mode | Write what stays fixed (the total, the dry part, the shots made) as an equation, then solve for a percent or a count. |
| 16 | `lines_and_triangle` | Coordinate geometry + Equations and working backwards | Solve for where the lines cross each other and an axis (or reflect a point), then find the area of the triangle. |
| 16 | `factor_count_puzzles` | Primes and prime factorization + Counting, permutations and combinations | The number of factors comes from the exponents of the prime factorization; use that to count numbers, pairs or factors. |
| 16 | `clock_calendar_cycles` | Clocks and calendars + Remainders and units digits | Find the length of each cycle (12 hours gained, a week, a leap year), then when the cycles come round together. |
| 17 | `tangent_circles` | Circles + Triangles and the Pythagorean theorem | Radii drawn to a tangent line make a right triangle (or a trapezoid) whose sides the Pythagorean theorem gives; or the area of a right triangle gives the radius of the circle inside it. |
| 17 | `three_dice` | Probability + Counting, permutations and combinations | Count the rolls of three dice with a property (by cases, or by taking away the rolls without it), then divide by 216. |
| 17 | `lattice_triangles` | Counting, permutations and combinations + Perimeter and area + Triangles and the Pythagorean theorem | Decide which triangles on a small grid of points have a given area (or a right angle, or two equal sides), then count them without missing any. |
| 17 | `digit_puzzles` | Divisibility and digits + Equations and working backwards | Write a number by its digits, turn the condition into an equation in the digits, then use the size of a digit to solve it. |
| 17 | `escalator_trains` | Rates and unit conversion + Two unknowns | Two trips give the sum and the difference of two speeds; find each speed, then the time or speed asked for. |
| 17 | `mean_median_max` | Mean, median and mode + Inequalities, largest and smallest | The mean fixes the total and the median and mode fix some numbers; make the others as small (or as close) as the conditions allow. |
| 18 | `inscribed_square` | Similar figures and scale + Perimeter and area | A square or rectangle inside a triangle cuts off a similar triangle; similar triangles give its side, then its area. |
| 18 | `card_orders` | Probability + Counting, permutations and combinations | Count the orders of a few numbered cards with a property (none in its own place, two together), then divide by all the orders. |
| 18 | `factor_sums` | Primes and prime factorization + Exponents and roots | Factor the number into primes, then use the exponents: for the sum of its factors, the product of its factors, or the squares that divide it. |
| 18 | `bored_cube` | Volume and surface area + Counting, permutations and combinations | Count the unit cubes taken out of a large cube, then the faces of the surface that are lost and the new ones that are bared. |
| 18 | `alternate_days` | Work + Sequences and patterns | What a full round of turns gets done, how many full rounds fit, then the last days one at a time. |
| 18 | `arcs_and_angles` | Angles and polygons + Circles | Find the arcs of the circle, then use that an inscribed angle is half its arc (and the angles of a triangle). |
| 19 | `telescoping_products` | Clever computation + Fractions and decimals | Write each factor as one fraction, cancel all the way down the product, then simplify what is left (or solve for where it stops). |
| 19 | `grid_point_probability` | Probability + Coordinate geometry | Count, column by column, the points of a grid that are below a line or near a point, then divide by the number of points. |
| 19 | `smallest_largest` | Inequalities, largest and smallest + Divisibility and digits + Primes and prime factorization | Turn a property (zeros at the end of n!, a perfect square and cube, a palindrome divisible by m) into conditions on digits or exponents, then take the least or greatest number that meets them. |
| 19 | `stairs_recursion` | Counting, permutations and combinations + Sequences and patterns | See that the count for n comes from the counts just before it, then build the sequence up to n. |
| 19 | `circle_square_areas` | Perimeter and area + Circles | Cut the region into sectors and triangles (or add and take away quarter circles), then collect the answer as aπ − b. |
| 19 | `average_speeds` | Distance, speed and time + Fractions and decimals | Average speed is total distance over total time: add the times as fractions, then divide. |
| 20 | `trapezoid_diagonals` | Similar figures and scale + Ratios and proportions + Perimeter and area | Parallel sides make similar triangles at the crossing of the diagonals; the ratio of sides gives the ratios of all the areas. |
| 20 | `rotations_counting` | Counting, permutations and combinations + Logic | Count arrangements round a table, a ring, a cube or a grid, where turning one into another makes them the same: fix one thing, or sort by cases. |
| 20 | `number_theory_capstone` | Primes and prime factorization + Remainders and units digits + Exponents and roots | Find what repeats or vanishes (factorials past a point, a cycle of powers, pairs of 2s and 5s), then add up what is left. |
| 20 | `probability_capstone` | Probability + Counting, permutations and combinations | List the ways a series of games or a walk of coin flips can go, count them with combinations, then divide. |
| 20 | `algebra_capstone` | Two unknowns + Ratios and proportions + Work | Three unknowns and too few equations: combine the equations (or use the total, which does not change) to get just what is asked. |
| 20 | `solid_capstone` | Volume and surface area + Similar figures and scale + Percents | From face areas to edges, from a percent change of radius and height to volume, or from a ratio of weights to a ratio of lengths and then of areas. |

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

