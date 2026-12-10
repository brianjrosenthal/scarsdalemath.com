# Team competitions

A contest inside one class, set up and run by the class's teachers
(`lib/TeamContestManagement.php`, `lib/TeamContestUI.php`, migration 011). It
replaced the site-wide teams an admin used to make (migration 004's `teams`
and `team_members`, which migration 011 drops).

## Setting one up

A teacher of the class (or an admin) opens **My Class → Team competition**
(`/manage/contest.php`; "My Class" is in the admin pages' menu and, for a
teacher, at the top right of every site page). It is a wizard:

0. **Name the competition** ("Set it up"). A class has one that is not over at
   a time.
1. **Team names.** One box per team, "Add another team" for more; clearing a
   name removes that team. At least two, at most 12 (`saveTeamNames()`).
2. **Who is on each team.** For each student the team they are on, by its name,
   or "No team" for someone not taking part. "Show teachers" brings the class's
   teachers into the list, who can be on a team too for now, so that a teacher
   can try a competition out (`eligibleOf()`, `savePlacing()`).
3. **Levels.** Added from one list. At its top are whole groups, which add
   every level of one difficulty at once: "4th–6th Grade Lightning" and
   "4th–6th Grade Puzzles", each Beginning, Medium or Hard (`groups()`; the
   puzzle levels' difficulty is `PuzzleGameSkills::G4_DIFFICULTY`). Then single
   levels, grouped by game, but only of the games the class's students see
   (`sectionIdsFor()`): for each grade its students are in, that grade's
   lightning game ("4th–6th Grade Lightning" is the Lightning Skills Game) and
   the puzzle sets it is offered, or the class's own curriculum when it has been
   given one. The lightning game and puzzle set of the grade most students are
   in come first. Nothing else can be added (`addLevel()` refuses it), and a
   group is offered only when its game is one of those. Algebra is never on the
   list. Up to 120 levels.
4. **Start**, once at least two teams have people and there is a level, saying
   how many minutes it lasts (10 unless changed, at most two weeks). Until then
   only its teachers see it. It is over when the time is up, or sooner with
   **End the competition**.

The steps are buttons across the top, so any of them can be gone back to, and
teams and levels can still be changed while it runs. A competition being set
up, or one that is over, can be deleted; the rounds played in it stay in
`lightning_rounds`.

The page never reloads. `TeamContestSetupUI::wizardHtml()` draws a step; the
page prints it inside `#contest-wizard`, and every form in it is sent by
`manage/contest.js` to `manage/contest_ajax.php`, which makes the change
through `TeamContestManagement` (it has no SQL of its own) and answers
`{"ok": true, "html": ...}` with the next step, drawn by the same function, or
`{"ok": false, "error": ...}`, which the script shows at the top of the wizard
leaving what was typed in place.

## The score

Computed, never stored (`standings()`), from the rounds a member finished on
one of the contest's levels between its start and its end:

- 10 points for every level a person finishes, once per person and level
  (`LEVEL_POINTS`);
- 5 more to whoever has the fastest time of anyone on a level (`FIRST_POINTS`;
  the same time goes to whoever set it first);
- 5 more again when that fastest round had no wrong answer (`CLEAN_POINTS`).

A contest whose time is up is over without anything being written: a row that
is `running` with `ended_at` in the past reads as `ended`
(`TeamContestManagement::row()`, and the `RUNNING` / `NOT_OVER` SQL).

A team's points are its members' added together. Rounds played before the
contest started do not count, so a level finished long ago has to be played
again.

## What the students see

- **Leaderboard → Team Contests** (`/leaderboard/teams/`,
  `TeamContestUI::boardHtml()`): the teams, everyone, and the levels with who is
  fastest on each. Someone on a team also sees their own time and a Play link
  for each level. The tab is there once the class has started a contest; earlier
  contests are linked at the bottom (`?contest=`).
- **In every page's header** while it runs, for someone on a team: the time
  left, counting down, and each team's points, their own team marked
  (`TeamContestUI::stripHtml()`, inside the place `stripSlotHtml()` makes for
  it). It keeps itself up to date: every answer in the Puzzle Game and every
  finished lightning round sends the row back (`contest_strip` in the JSON of
  `puzzlegame_answer_eval.php` and `lightning_finish_eval.php`), and `main.js`
  also asks `contest_strip_ajax.php` for it every 20 seconds and when the time
  runs out.
- **On their own front page**: a wide button with the competition's name, the
  time left and each team's points (`TeamContestUI::noticeHtml()`).
- **The competition's own page** (`/contest/`, `SiteResolver::contestUrl()`,
  `TeamContestUI::pageHtml()`), where that button and the header row lead: the
  teams' scores on top, then the levels with a Play button each, and a link to
  everyone's scores. With no competition running for them it says so.
- **The levels are open to them** while it runs, whatever their grade and
  however far they have got (`openSkillsFor()`, read by
  `LightningManagement::progressThrough()`; a Puzzle Game set their grade does
  not have is added by `PuzzleGameManagement::curriculaFor()`).

## Tables

`team_contests` (class, name, status `setup`/`running`/`ended`, `started_at`,
`ended_at`), `team_contest_teams`, `team_contest_members` (one team per person
in a contest), `team_contest_levels` (level keys as in
`lightning_rounds.skills`). Everything keeps working when they are missing
(`TeamContestManagement::isAvailable()`).
