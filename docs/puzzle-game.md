# The Puzzle Game

A game of 20 levels at `/puzzle-game/` on every site: one level for each kind
of fourth-grade puzzle (the topics of `PuzzleGenerationManagement::TOPICS`,
less the arithmetic shortcuts, which the lightning game covers). A guest on
the main host may play any level; nothing of theirs is saved.

These puzzles are **not** written by Claude, unlike the puzzles on the
children's sites. Each level has a function that makes a word problem from a
few patterns, with new names and numbers every time. The last two levels,
Puzzles and Cryptarithms, draw from banks written out in the code.

## The rules of a level

- Solve 5 puzzles (`PuzzleGameSkills::ROUND_GOAL`) against the clock.
- 3 tries at each puzzle (`TRIES`). Every wrong answer adds 1 minute
  (`PuzzleGameManagement::WRONG_PENALTY_MS`), also when the puzzle is then
  solved.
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
