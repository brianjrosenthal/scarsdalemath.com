# Lightning arithmetic

A timed drill. A signed-in person chooses a level, a category or particular skills, presses Start, and gets ten problems one at a time: read, type the answer, Enter, next. The clock runs from the first problem to the tenth right answer. There are four leaderboards (Overall, Beginning, Medium, Hard); everything else is practice, with your own best kept. Each skill has a printable PDF worksheet, and each skill with a trick has a page that teaches it.

Problems are made by PHP from patterns. No AI, no stored problem bank. The skills come from `lightning_calculator_tricks.pdf` (12 trick pages) and `Lightning Arithmetic Tricks - Set 2.pdf` (21 trick pages, 23 skills), plus six plain-facts skills, two fraction and decimal skills and ten later additions (below) that come from neither: 53 skills in all.

## Pages and links

| URL (after the site's base path) | What |
|---|---|
| `/lightning/game/` | The Lightning Skills Game: where you are, "My lightning times", what is still to come. `?level=7` is that level, ready to play. |
| `/lightning/` | Lightning Skills Practice. Choose what to play, see your own best times, play. The round runs on this page. Nothing is chosen to begin with. |
| `/lightning/?skills=times_11,square_5` | Same page with those skills ticked. `?skills=level_1` (or `all`, `level_2`, a category key) ticks that whole group. |
| `/lightning/leaderboard/` | The four lightning leaderboards. |
| `/lightning/trophies/` | "My trophies": the signed-in person's whole trophy shelf, linked from the game's header. |
| `/lightning/levels/` | "Lightning Levels": the top three times for every level of the game, under its difficulty. `?level=7` is that level's top ten. |
| `/lightning/history/` | Your own rounds. `?who={user id}` shows someone else's (names on a board link there). |
| `/lightning/learn/?skill=times_11` | The page that teaches one skill's trick. |
| `/lightning/worksheet/?skill=times_11` | Choose how many problems, then make the PDF. |

- These are "shared pages", like `/leaderboard/`: the same at `/{slug}/lightning/`, on `{slug}.scarsdalemath.com`, on a custom domain, and at `/lightning/` on the main host. `SiteResolver::parseSitePath()` names them, `SitePages::sharedPage()` builds them, and `SiteResolver::lightning*Url($basePath, …)` builds links.
- The main host's front page (`/`) is just three big buttons: Puzzles (the list of everyone's sites, now at `/puzzles/`), Lightning Skills Game, Lightning Skills Practice (`SiteUI::frontPage()`).
- Header, on every site and on the main host (but not on that front page): **Lightning Skills Game** · **Puzzle Game** · **Algebra Game** · **Practice** (a menu: Puzzle Practice, which is the site's puzzles, and Lightning Skills Practice) · **Leaderboard** (and About on a child's site; "All puzzles" is linked from the homepage). The leaderboard tabs are **Lightning Levels · Puzzle Levels · Algebra Levels · Lightning Practice · Individual Puzzles · Team Leaderboard** (the last only once there are teams). `/leaderboard/` shows the first of them, Lightning Levels; the puzzle points board is at `/leaderboard/puzzles/`. Lightning has no team board and no points: its boards are times.
- Signed-in people only, like every other site page. `lightning` is a reserved slug.

## The skills

One per trick page. All of them live in `www/lib/LightningSkills.php`.

| Key | Title | Problems made | Answer |
|---|---|---|---|
| `times_10s` | Multiply by 10, 100 or 1000 | `47 × 100`; about 1 in 3 are zeros on both sides (`40 × 300`) | number |
| `decimal_times_10s` | Decimals × 10, 100 or 1000 | `3.47 × 10`, `0.07 × 100`, `2.6 × 1000` | number |
| `divide_10s` | Divide by 10, 100 or 1000 | `470 ÷ 10`, `26 ÷ 100`, `3.6 ÷ 10` | number, often a decimal |
| `divisible_3` | Divisible by 3 | four numbers of 2 to 5 digits: tick the ones 3 divides | pick from four |
| `divisible_9` | Divisible by 9 | same; half of the wrong numbers are multiples of 3 | pick from four |
| `divisible_6` | Divisible by 6 | same; wrong numbers are odd multiples of 3 and even non-multiples | pick from four |
| `divisible_4` | Divisible by 4 | same; most wrong numbers are even | pick from four |
| `square_5` | Squaring numbers that end in 5 | `45 × 45`, from 15 to 125 | number |
| `even_times_5` | Even number × 5 | `48 × 5`; about 1 in 3 are three or four digits | number |
| `tens_same_ones_10` | Same tens, ones add to 10 | `43 × 47`, `91 × 99` | number |
| `chunk_division` | Chunk division | `2,412 ÷ 4`, built from chunks that each divide evenly, zero-padded cases included | number |
| `times_11` | Multiply by 11 | `43 × 11`, with and without a carry; about 1 in 5 are three digits | number |

Plain facts, to know by heart (`'lesson' => false`: no lesson and no "Learn it" link, but a worksheet):

| Key | Title | Problems made | Level |
|---|---|---|---|
| `add_facts` | Addition facts to 12 | `7 + 8`, both numbers 1 to 12 | 0 |
| `subtract_facts` | Subtraction facts to 12 | `15 − 8`: the number taken away and the answer are 1 to 12 | 0 |
| `times_tables` | Times tables to 12 | `7 × 8`, both 1 to 12 | 0 |
| `divide_facts` | Division facts to 12 | `56 ÷ 8`: the divisor and the answer are 1 to 12 | 0 |
| `squares_12` | Squares to 12 | `7²` | 0 |
| `squares_20` | Squares to 20 | `14²`, from 2² to 20², two in three of them 11² and up | 1 |

Fractions and decimals (Medium, under Other, each with a lesson):

| Key | Title | Problems made | Answer |
|---|---|---|---|
| `fraction_to_decimal` | Fractions to decimals | `3/4 as a decimal`: halves, quarters, fifths, eighths and tenths, now and then twentieths or twenty-fifths | a decimal |
| `decimal_to_fraction` | Decimals to fractions | `0.75 as a fraction` | a fraction typed as `3/4`, simplified or not (`6/8` and `75/100` are right too) |

An answer that is a fraction is kept as `3/4` by `normalizeNumber()` (spaces and leading zeros forgiven, and put in lowest terms, in PHP and in `lightning.js` alike, so an unsimplified fraction is right), and its problem carries `input: fraction` so the page gives a keyboard with a `/`. A prompt that ends in words gets no `=` after it.

In the Beginning facts a 1 turns up only about one time in twelve per number, since anything with a 1 is no work.

Later additions (each with a lesson, except Make 10):

| Key | Title | Problems made | Difficulty |
|---|---|---|---|
| `make_10` | Make 10 | `7 + ? = 10` | 0 |
| `add_9` | Add 9 | `47 + 9` | 0 |
| `subtract_9` | Subtract 9 | `53 − 9` | 0 |
| `make_100` | Make 100 | `64 + ? = 100`; about 1 in 4 a multiple of 5 | 0 |
| `divide_5` | Divide by 5 | `130 ÷ 5`; about 1 in 5 not whole (`43 ÷ 5` = 8.6) | 1 |
| `divisible_11` | Divisible by 11 | the four-number grid, like the other divisibility skills | 1 |
| `times_101` | × 101 | `47 × 101`; about 1 in 5 three digits | 2 |
| `times_1001` | × 1,001 | `347 × 1,001`; about 1 in 3 two digits (`47 × 1,001`) | 2 |
| `difference_squares` | Difference of Two Squares | `31² − 30²`, `31² − 29²`, `55² − 45²` | 2 |
| `triangular` | Triangular Numbers | `1 + 2 + 3 + … + 20` | 2 |

The four Beginning ones are in the Basic Facts category, so that category is still exactly the Beginning set. A prompt with its own `=` (`7 + ? = 10`) gets no ` =` after it, on the page or on a worksheet, where the `?` is printed as a line to write on.

Set 2:

| Key | Title | Problems made | Answer |
|---|---|---|---|
| `round_fix` | Round and Fix | `298 + 457`, `503 − 198`: one number just under a round one | number |
| `subtract_1000` | Subtract from 1,000 | `1,000 − 637`; sometimes from 100, 10,000 or 100,000, or a number ending in zero | number |
| `double_halve` | Double and Halve | `16 × 35`: even × a number ending in 5 | number |
| `times_4_8` | × 4 and × 8 by Doubling | `37 × 4`, `26 × 8`, `364 ÷ 4`, `600 ÷ 8` | number |
| `times_9_99` | × 9 and × 99 | `9 × 37`, `46 × 99`, `999 × 8` | number |
| `times_25_50` | × 25 and × 50 | `36 × 25`, `13 × 25` (a leftover), `14 × 50`, `300 ÷ 25`, `1,200 ÷ 50` | number |
| `times_15` | × 15: Ten Times Plus Half | `18 × 15` | number |
| `times_12` | × 12: Ten Times Plus Double | `12 × 14` | number |
| `ones_same_tens_10` | Same ones, tens add to 10 | `37 × 77`, `82 × 22` | number |
| `middle_number` | The Middle Number Trick | `19 × 21`, `48 × 52`, `24 × 26` | number |
| `squares_near_50` | Squares Near 50 | `53²`, `46²`; about 1 in 5 more than 9 away | number |
| `squares_near_100` | Squares Near 100 | `97²`, `108²`; about 1 in 5 more than 9 away | number |
| `near_100` | Two Numbers Near 100 | `96 × 97`; about 1 in 3 both above 100 (`103 × 104`) | number |
| `next_square` | The Next Square | `31²`, `29²`; about 1 in 3 beside a square ending in 5 (`26²`) | number |
| `teens` | Teens Times Teens | `13 × 14`, from 12 to 19 | number |
| `times_11_3digit` | × 11 for Three-Digit Numbers | `234 × 11`; about half need a carry | number |
| `digit_root` | Casting Out Nines: Digit Roots | `Digit root of 2,574` | one digit, 0 to 8 (a 9 counts as 0) |
| `last_digit` | Last-Digit Check | `Last digit of 37 × 48`; about 1 in 5 a sum | one digit |
| `divisible_8`, `divisible_12`, `divisible_15` | Divisible by 8 / 12 / 15 | four numbers, with near misses (multiples of 4 that 8 does not divide; numbers passing only one of the two tests) | pick from four |
| `percent_swap` | The Percent Swap | `8% of 50`, `16% of 25`, `12% of 75`, `35% of 20` | number |
| `percent_10` | 10% Building Blocks | `15% of 60`, `5% of 240`, `30% of 70`, `1% of 700`; always a whole number | number |

Left out of Set 2: the "Right or wrong?" and "circle the correct answer" exercises of the two checking pages (they need a choose-one kind of problem, which does not exist yet), and divisibility by 10.

- Generators make what a trick's practice grid holds. The page's "super speed tip" variant is a minority; "lightning challenge" items are left out.
- A divisibility problem is a grid of four different numbers, of which one, two or three are divisible (`LightningSkills::GRID_SIZE`). The rest are near misses.
- No problem twice in a round.
- Prompts show thousands commas. Answers are accepted with or without them, and `.5`, `0.5` and `0.50` are the same answer (`LightningSkills::normalizeNumber()`, mirrored in `lightning.js`).

### Levels, categories and groups

- Every skill has a `level`: 0 (the basic facts to 12, 5 skills), 1 (easier tricks, 20 skills) or 2 (harder, 18). Which skill is which is a judgment made in `LightningSkills::SKILLS`; change the number there to move one.
- Every skill has a `category`, for the headings on the pick page: Basic Facts, Divisibility Rules, Multiplication Tricks, Division Tricks, Squaring Tricks, Other (`LightningSkills::CATEGORIES`, `byCategory()`).
- `LightningSkills::groups()` lists the sets that can be chosen whole: `all`, `level_0`, `level_1`, `level_2` and each category. (Basic Facts is exactly Beginning, so it goes by that name and has one button, not two.) `label()` names a set by its group ("Medium", "All Squaring Tricks"), and `boardOf()` says which leaderboard it is on, if any.

### Adding a skill

1. Add an entry to `LightningSkills::SKILLS` (key, category, level, title, the trick in a line, type).
2. Add `gen_{key}()` in the same file, returning `numberProblem($prompt, $answer)`. The prompt can be anything (`503 − 198`, `53²`, `8% of 50`, `Digit root of 468`); if it is a new way of writing a problem, teach `assertSumIsRight()` in `LightningSkillsTest` to work it out. A new divisibility skill needs only the entry with its `divisor`.
3. Add its lesson to `LightningLessons::LESSONS` (a test fails if it is missing), or mark the skill `'lesson' => false` if it is plain facts with nothing to teach.

The pick page, boards, worksheet, lesson page and the generator tests all read the list. Never rename or reuse a key: recorded times are filed under it.

## The game

The Lightning Skills Game is one level per skill, in the order of `LightningSkills::gameLevels()`: the Beginning skills, then Medium, then Hard (53 levels today).

- A level is a round of ten problems of its one skill. Finishing it opens the next level; the finish screen offers **Next level: {title}**, **Repeat level** and **My lightning times**.
- Nothing about the game is stored. A level is done once the person has ever finished a round of just that skill (`LightningManagement::gameProgress()`), so a single skill finished in practice counts too. They may play the first level not done and every level they have done (`open` in `gameProgress()`); a later level done early does not open the ones before it. Adding a skill puts a new level in the middle, so people past that point are sent back to it (the game page tells them new levels were added), but the levels they had finished stay open. Adding skills also changes the Overall board and that difficulty's board, which are per exact set of skills: they start empty again.
- **My lightning times**, on the game page, lists every level done with its best time, the rounds played, and "Play again". Emptying the boards clears the best times shown there but sends nobody back a level.
- **Signed out** (a guest), the game can still be played, on the main host only (`/lightning/game/`; a child's site still asks for a sign-in first): every level is open, in any order, and nothing is saved, so no times, no boards, no trophies (`LightningUI::guestGameHtml()`). `lightning_start_eval.php` lets a guest start only a round of one skill (`LightningManagement::guestMayPlay()`), and `finishRound()` with no `UserContext` checks and times the round as usual and stores nothing. Signed out, the main host's `/lightning/` (practice) redirects to the game rather than to the login form. A guest sees no links to the lesson, practice, boards or history, which all need an account; a notice offers to sign in (and comes back to the same level).
- A game round is an ordinary round: the same endpoints, history, trophies and personal best. The page only says `mode=game` when it finishes, which changes the buttons that come back (`LightningUI::gameResultHtml()`).
- A skill added later becomes a level wherever its difficulty puts it, so people already past that point find it as their next level.

### Game trophies

`TrophyManagement::TROPHIES` has 22 trophies for the game (keys `game_...`) and one counting trophy (`level_climber`, a new number every 5 levels), all fed by `LightningManagement::gameTrophyCounts()`: levels finished (in all, per difficulty, per category), levels finished with no wrong answer or in under 30 seconds, own bests beaten (by any margin, and by 10 seconds), the longest run of days in a row, a level finished between 5 and 8 in the morning (the site's time zone), and places on the level boards. A "finish every ..." trophy has `'needs' => 0`: its total is the number of such skills, so it grows when skills are added (a trophy already won is kept). The three about places on a board (`'keep' => true`) are won when the place is held and never taken away.

A signed-in player's won trophies are shown small in the header of the game pages, above its line (`SiteUI::trophyStripHtml()`), with "View All Trophies" going to `/lightning/trophies/` ("My trophies": the whole shelf, `LightningUI::trophiesHtml()`).

On a page, "level" means a level of the game. The three difficulties, `level` 0, 1 and 2 in the code, are called **Beginning**, **Medium** and **Hard** (`LightningSkills::LEVELS`); their group ids are still `level_0`, `level_1`, `level_2`.

## A round

1. **Choose.** Four buttons play for a leaderboard (All skills, Beginning, Medium, Hard), five more practise a whole category, and under them every skill has a tick box, its level, your best, "Learn it" (if it has a lesson) and "Worksheet". A button ticks exactly its skills (pressing it again clears them); ticking by hand works too. The bar above Start, which stays on screen, says what is chosen and whether it counts for a leaderboard. With exactly one skill ticked, a "Learn this trick first" button appears beside Start.
2. **Play.** One problem in large type, a counter and a running clock. Enter submits and a right answer goes straight to the next problem. A divisibility grid shows four tiles: click, tap or press `1` to `4` to highlight, then Answer or Enter.
3. **Wrong answers.** The card shakes and you try the same problem again. Each wrong answer adds **5 seconds** (`LightningManagement::WRONG_PENALTY_MS`). A wrong grid does not say which tiles were wrong.
4. **Finish.** Your time, the penalties in it, whether it is a new best, and "Go again". After a leaderboard round, also your place and the top of that board.

Always ten problems, dealt round-robin over the shuffled skills, so with more than ten skills ticked each problem is a different skill. With more than ten skills chosen (all of them, or Medium or Hard), a round is ten of them drawn at random. A divisibility grid counts as one problem.

The round needs JavaScript.

## Timing and honesty

Answers are checked in the browser, so a slow connection costs nothing between problems, but the answers are not in the page.

- **Start** (`POST /lightning_start_eval.php`): the server deals the problems and keeps them, with answers and the start time, in the session under a one-time token. The browser gets the prompts and a salted SHA-256 of each answer.
- **Finish** (`POST /lightning_finish_eval.php`): the browser sends the token and every answer given, wrong ones included. The server checks them again, counts the wrong ones, and records **its own clock from start to finish, plus penalties**. The clock on the page is only for show.
- Refused: an unknown, used or other person's token, a round over 30 minutes old, a round with a problem never answered correctly, and anything under 4 seconds.

Someone with browser dev tools could still beat this (the hashes can be brute-forced). It stops view-source and made-up times. An admin sees a **Remove** button on the boards to take a time away.

Only finished rounds are written to the database.

## Boards and bests

There are four leaderboards, at `/lightning/leaderboard/`, each the ten best times with the viewer's own place underneath if they are not in the ten:

1. **Overall**: every skill.
2. **Beginning**: the five basic-facts skills, two problems of each.
3. **Medium**: all the level 1 skills.
4. **Hard**: all the level 2 skills.

A board is each person's best time for that exact set of skills (`LightningSkills::BOARDS`). The same time is ranked by who set it first.

**Lightning Levels** (`/lightning/levels/`, `LightningUI::levelsBoardHtml()`) is a fifth view: for each level of the game, the best times for rounds of just that level's skill. It is the board of that one-skill set, so a single skill played in practice is on it too.

Everything else is practice. A round with a category or any mix is still recorded, and the person's best for that exact set (and for each single skill) is shown to them: beside each skill and on each category button of the pick page, on the finish screen, and in their history ("All Squaring Tricks", "Multiply by 11"). No board is shown for those sets.

**When a skill is added, or a skill's level is changed**, the sets change: the Overall board and the board of the difficulty touched are the boards of the new lists, so they start empty, and so does the best for "All {category}". Older times stay in people's history as an ordinary mix.

**Zeroing the boards.** There is no page for this any more (the admin "Reset points and leaderboards" page was removed). `LightningManagement::resetTimes()` is still there, and a reset made in the past still holds: the moment is remembered (`settings.lightning_reset_at`) and boards and personal bests count only rounds since then. History and trophies keep everything. It is independent of the points reset (`LeaderboardManagement::resetPoints()`, `settings.points_reset_at`).

## History

`/lightning/history/` lists a person's totals, best and latest time per set of skills, and their last 100 rounds. It shows every round ever played, whatever has been reset.

## Trophies

Given by `TrophyManagement::award()` when a round is finished, from `LightningManagement::trophyCounts()`:

| Trophy | For |
|---|---|
| First Spark, Warmed Up, Storm Chaser | 1, 10, 50 rounds finished |
| Flawless | a round with no wrong answers |
| Quick Thinker, Lightning Fast | any round under 60 s, under 30 s |
| Thunderbolt | all skills in under 2 minutes |

The time thresholds are constants in `LightningManagement` and are guesses until real times come in.

**Lightning Kid** is a counting trophy (`TrophyManagement::COUNTED`): one place on the shelf with a number in a circle over its picture. It is won at 5 rounds with a 5 on it, again at 10 with a 10, and so on for ever; each new one is celebrated like any trophy and takes the old one's place, so it always counts as one trophy. The number is kept in the row's key (`lightning_kid_35` in `user_trophies`), so no migration was needed. Someone already past several fives when it first reaches them gets only the top number. To make another counting trophy, add an entry to `COUNTED` with the count it watches and how often it is won.

## Learn pages and worksheets

- `LightningLessons::LESSONS` holds each skill's worked examples, speed tip and "why does it work", taken from the trick pages.
- The worksheet page asks for the number of problems (12, 24, 36 or 48) and whether to add a page of answers, then opens `/lightning_worksheet_pdf.php`. The PDF is made new each time by `LightningWorksheet` with FPDF (vendored in `www/lib/fpdf/`, one file, no PHP extensions). Divisibility worksheets are a grid of numbers to circle.

## Data

Migration `006_lightning_rounds.sql` adds one table, `lightning_rounds` (user, `skills` = sorted comma-joined keys, `is_all`, `time_ms`, `wrong_count`, `created_at`).

Before the migration is run on the server the site keeps working: `LightningManagement::isAvailable()` is false, people can play, the pages say times are not being saved yet, and the boards are empty.

## Code

| File | Role |
|---|---|
| `www/lib/LightningSkills.php` | The skill list, generators, dealing a round, reading answers. No database. |
| `www/lib/LightningLessons.php` | The teaching text. |
| `www/lib/LightningManagement.php` | Rounds (start, finish), all SQL, boards, history, reset, trophy counts. |
| `www/lib/LightningUI.php` | Every lightning page and the result fragment, as HTML. |
| `www/lib/LightningWorksheet.php`, `www/lib/fpdf/` | The PDF. |
| `www/lightning_start_eval.php`, `www/lightning_finish_eval.php`, `www/lightning_worksheet_pdf.php` | Endpoints. |
| `www/admin/lightning_delete_eval.php` | Admin action: take one time away. |
| `www/lightning.js`, `www/site.css` | The round in the browser; styles. |
| `unit-tests/tests/Unit/LightningSkillsTest.php`, `LightningManagementTest.php` | Tests. |

The generator tests check every skill's problems against arithmetic done separately from the generator, so a new skill is covered as soon as it is in the list.

## Not built

Team lightning boards, worksheets mixing several skills, playing without JavaScript.
