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
