# Team competitions

A contest inside one class, set up and run by the class's teachers
(`lib/TeamContestManagement.php`, `lib/TeamContestUI.php`, migration 011). It
replaced the site-wide teams an admin used to make (migration 004's `teams`
and `team_members`, which migration 011 drops).

## Setting one up

A teacher of the class (or an admin) opens **My Class → Team competition**
(`/manage/contest.php`, which evaluates to `/manage/contest_eval.php`):

1. **Name it** ("Set it up"). A class has one contest that is not over at a
   time.
2. **The teams.** One form: a name for each team, and for each student of the
   class the team they are on, or "No team" for someone not taking part.
   Clearing a team's name removes it. Up to 12 teams
   (`saveTeams()`, all or nothing).
3. **The levels.** Added one at a time from a list grouped by game: the
   Lightning Skills Game, First, Second and Third Grade Lightning, and every
   Puzzle Game set (`sections()`, `addLevel()`, `removeLevel()`). Algebra is not
   on the list. Up to 60 levels.
4. **Start it**, once at least two teams have students and there is a level.
   Until then only its teachers see it. Later, **End it**.

Teams and levels can still be changed while it runs. A contest being set up, or
one that is over, can be deleted; the rounds played in it stay in
`lightning_rounds`.

## The score

Computed, never stored (`standings()`), from the rounds a member finished on
one of the contest's levels between its start and its end:

- 10 points for every level a person finishes, once per person and level
  (`LEVEL_POINTS`);
- 5 more to whoever has the fastest time of anyone on a level (`FIRST_POINTS`;
  the same time goes to whoever set it first);
- 5 more again when that fastest round had no wrong answer (`CLEAN_POINTS`).

A team's points are its members' added together. Rounds played before the
contest started do not count, so a level finished long ago has to be played
again.

## What the students see

- **Leaderboard → Team Contests** (`/leaderboard/teams/`,
  `TeamContestUI::boardHtml()`): the teams, everyone, and the levels with who is
  fastest on each. Someone on a team also sees their own time and a Play link
  for each level. The tab is there once the class has started a contest; earlier
  contests are linked at the bottom (`?contest=`).
- **In every page's header** while it runs, for someone on a team: each team's
  points, their own team marked (`TeamContestUI::stripHtml()`). It is as of the
  last page load: it does not change while a round is being played.
- **On their own front page**: a line saying the contest is on.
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
