# Algebra

A game of 69 levels at `/algebra/` on every site, from "plug in a number for x"
to the quadratic formula. It works like the Lightning Skills Game: a level is
a round of ten timed problems of one skill, levels open in order, and each
level has a leaderboard. A guest on the main host may play any level and read
any lesson; nothing of theirs is saved.

## Where things are

| What | Where |
|---|---|
| The levels, their units, and a `gen_...()` for each | `www/lib/AlgebraSkills.php` |
| The worked examples on each "Learn this skill" page | `www/lib/AlgebraLessons.php` |
| The pages (`/algebra/`, `/algebra/learn/`, `/algebra/levels/`) | `www/lib/AlgebraUI.php` |
| Dealing, timing and saving a round; progress; trophy counts | `www/lib/LightningManagement.php` |
| Worksheets (PDF) | `www/lib/LightningWorksheet.php` (`algebraPdf()`) |
| Reading a typed answer | `LightningSkills::normalizeNumber()` / `normalizeValue()`, and the same two in `www/lightning.js` |

## It runs on the lightning engine

There is no algebra table and no migration. A level is played in the same
box, by the same `lightning.js`, against `lightning_start_eval.php` and
`lightning_finish_eval.php`, and its round is saved in `lightning_rounds`
under the skill's key. Every algebra key starts with `alg_`
(`AlgebraSkills::PREFIX`), which is how the two are told apart:

- `LightningManagement::startRound()` deals an algebra round when exactly one
  algebra skill was asked for (`AlgebraSkills::only()`), and refuses a level
  the signed-in player has not reached (`algebraProgress()`).
- `LightningManagement::trophyCounts()` leaves algebra rounds out, and the
  Lightning Skills Game never sees them, so algebra does not win lightning
  trophies. Algebra has its own (`algebraTrophyCounts()`): the first level,
  each unit, and all of it.
- A person's lightning history lists their algebra rounds too, named
  "Algebra level N: ...".
- Emptying the lightning boards (Admin) empties the algebra boards as well.

## Answers

Every answer is one thing to type. Two kinds (`type` of a problem):

- `number`: a whole number, which may be negative ("-5" or "−5").
- `value`: anything that works out to the right number, used by the levels
  answered with a fraction or a square root. `normalizeValue()` reads
  numbers, + − × ÷, brackets and `sqrt(...)` or `√`, and turns the value into
  thousandths, rounded. So `2+sqrt(3)`, `(4+sqrt(12))/2` and `3.732` are the
  same answer: an unsimplified form and a calculator's decimal are both
  accepted. The PHP and the JavaScript do the same steps in the same order,
  so they agree on the hash.

A problem's `input` (`text`, `fraction`, `sqrt`) only tells the page which
keyboard and hint to offer. `typed` is one way of typing the right answer; it
stays on the server, like `answer`.

## Adding a level

Add it to `AlgebraSkills::SKILLS` among its unit's levels, write
`gen_{key without alg_}()`, and add an `AlgebraLessons::LESSONS` entry in the
same place. Never rename a key. A level added before ones people have
finished sends them back to it (their finished levels stay open), as in the
Lightning Skills Game.

There is no practice page that mixes levels.

## Worksheets

Every level has a printable worksheet (`/algebra/worksheet/?skill=...`, linked
from the level and its lesson for signed-in people). It is made by
`LightningWorksheet::pdf()`, served by `lightning_worksheet_pdf.php` like a
lightning one, and laid out by that class's "algebra" functions: a "?" that
stands for the answer is printed as a blank, a question gets a line under it,
long problems wrap in two columns, and the signs FPDF's fonts lack (small
exponents, √, →, ≥, ≤) are raised or drawn with lines (`richLine()`). The
answer page writes a square root as it is written by hand.

## Algebra II

A second course at `/algebra2/`: 101 levels in 16 units, from function
notation through logarithms, trigonometry, matrices and conic sections to
contest algebra. It is the same game on the same pages (`AlgebraUI`, told
which course) and the same engine; what differs:

| What | Where |
|---|---|
| The levels, units and a `gen_...()` for each | `www/lib/Algebra2Skills.php` (keys start `alg2_`) |
| The worked examples | `www/lib/Algebra2Lessons.php` |
| Finding a level of either course | `www/lib/AlgebraCourses.php` (`of()`, `info()`, `levels($course)`, `levelOf()`, `problems()`) |

- **Every level is open from the start** (`AlgebraCourses::COURSES[...]['all_open']`,
  applied in `LightningManagement::algebraProgress($userId, 'algebra2')`).
- **Who is sent where**: the header link and the leaderboard tab are Algebra
  for a guest and for accounts below 8th grade, and Algebra II from 8th grade
  up and for everyone in a class given the AMC curriculum
  (`SiteUI::algebraCourseFor()`). Each course's page links to the other, and
  both stay open to everyone, guests included.
- **Trophies**: the first level, 10, 25, 50 and 75 levels, and all of them
  (`algebra2_...` in `TrophyManagement`, counted by `algebraTrophyCounts()`).
- **Writing**: an exponent that is not a plain number is written with `^`
  (`2^(x + 1)`, `8^(2/3)`), a log's base is lowered (`log₂ 8`), a matrix is a
  row to a line (`[ 2  −3 ]`), and an answer with two parts asks for one
  ("= a + bi, a = ?"). The worksheet lowers a log's base and draws π and Σ.
- **Tests**: `Algebra2Test` works every level's problems out a second time
  from the words of the prompt alone (trying every number, measuring
  distances, PHP's own `sin` and `log`). A new level needs such a check too.
- A question that ends in "?" must have a letter or a digit before it
  ("Radius?", not "(x, y)?"): the worksheet turns any other "?" into a blank.

## First Grade Lightning

Not algebra, but the same kind of game, so it is the third course
(`AlgebraCourses::COURSES['lightning1']`, at `/lightning1/`): the Lightning
Skills Game of a first grader. 24 levels in 5 units, from "one more" to adding
and taking away tens (`FirstGradeSkills`, keys start `g1_`; lessons in
`FirstGradeLessons`). What is its own:

- A round is **6 problems** and a wrong answer **adds no time**; the child
  just tries again (`'round_length'` and `'penalty_ms'` of the course, read
  with `AlgebraCourses::roundLength()` / `penaltyMs()`; `lightning.js` reads
  the penalty from `data-penalty`, where 0 is allowed).
- Every answer is a whole number from 0 up, typed on the number pad (its
  problems have no `'input'`), and nothing goes past 120.
- Levels open in order. A guest may play any.
- Only an account in **first grade** is led here: the header's "Lightning
  Skills" and the "Lightning Levels" board are this course's for it
  (`SiteUI::lightningCourseFor()`), and the Lightning Skills Game's for
  everyone else. The page links on to the Lightning Skills Game.
- `FirstGradeTest` works every problem out again from its words.

## Second Grade Lightning

The fourth course, `AlgebraCourses::COURSES['lightning2']` at `/lightning2/`:
the Lightning Skills Game of an account in second grade (and only of those:
`SiteUI::lightningCourseFor()`). 28 levels in 6 units (`SecondGradeSkills`,
keys start `g2_`; lessons in `SecondGradeLessons`): facts to 20, tens and
ones, two-digit adding and taking away (each first without regrouping, then
with; `SecondGradeTest` checks that each level regroups only where it is
meant to), counting to 1,000, equal groups, coins. Like First Grade Lightning
a round is 6 problems, levels open in order and answers are whole numbers on
the number pad; unlike it a wrong answer adds 2 seconds. First Grade
Lightning links on to it, and it links on to the Lightning Skills Game.

## Third Grade Lightning

The fifth course, `AlgebraCourses::COURSES['lightning3']` at `/lightning3/`,
for an account in third grade. 34 levels in 8 units (`ThirdGradeSkills`, keys
start `g3_`; lessons in `ThirdGradeLessons`). Its heart is the times tables
to 10 × 10, a table to a level with the easy ones first (2, 10, 5, 0 and 1,
then 3, 4, 6, 9, 7, 8, the squares, and all of them), and the division facts;
around that, adding and taking away to 1,000, rounding, two fraction levels
and two of time. A round is 8 problems, a wrong answer adds 10 seconds, levels
open in order. One level ("Which fraction is bigger") is answered with a
fraction and so sets `'input' => 'fraction'`; every other answer is a whole
number on the number pad. Second Grade Lightning links on to it, and it links
on to the Lightning Skills Game.

