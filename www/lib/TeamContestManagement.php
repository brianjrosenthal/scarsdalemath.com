<?php
declare(strict_types=1);

require_once __DIR__ . '/ActivityLog.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/ClassManagement.php';
require_once __DIR__ . '/UserManagement.php';
require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/AlgebraCourses.php';
require_once __DIR__ . '/PuzzleGameSkills.php';

/**
 * Team competitions (migration 011): a contest inside one class, set up and
 * run by its teachers.
 *
 * A contest is made in four steps, a wizard on manage/contest.php:
 *   1. its teams are named;
 *   2. each student of the class is put on one, or on none (a teacher can be too, for now);
 *   3. its levels are added, from the lightning games and the Puzzle Game;
 *   4. it is started, for a number of minutes (ten unless its teacher says otherwise); it is over when
 *      that time is up, or sooner if a teacher ends it.
 * A class has one contest that is not over at a time.
 *
 * Points are computed, never stored (standings()), from the rounds in
 * lightning_rounds that a member finished on a contest level while it ran:
 *   LEVEL_POINTS  for every level a person finishes (once per person and level);
 *   FIRST_POINTS  more to whoever has the fastest time of all on a level;
 *   CLEAN_POINTS  more again when that fastest round had no wrong answer.
 * A team's points are its members' added together.
 *
 * While a contest runs its levels are open to its members whatever their grade
 * and however far they have got (openSkillsFor(), read by LightningManagement
 * and PuzzleGameManagement). Everything keeps working when the tables are
 * missing (isAvailable()).
 */
final class TeamContestManagement {
    public const LEVEL_POINTS = 10;
    public const FIRST_POINTS = 5;
    public const CLEAN_POINTS = 5;

    /** How long a contest lasts unless its teacher says otherwise when starting it, and the longest it can (two weeks), in minutes. */
    public const DEFAULT_MINUTES = 10;
    public const MAX_MINUTES = 20160;

    public const MAX_NAME_CHARS = 60;
    public const MAX_TEAMS = 12;
    public const MAX_LEVELS = 120;
    /** What the Lightning Skills Game is called in the list of levels, beside the other grades' games. */
    public const LIGHTNING_TITLE = '4th–6th Grade Lightning';

    /** The courses on the lightning engine whose levels can be in a contest, beside the Lightning Skills Game itself. */
    public const LIGHTNING_COURSES = ['lightning1', 'lightning2', 'lightning3'];

    private static ?bool $available = null;
    /** @var array<int,string[]> user id => the level keys open to them through a running contest */
    private static array $openFor = [];

    private static function pdo(): PDO {
        return pdo();
    }

    private static function log(?UserContext $ctx, string $action, array $meta): void {
        try {
            ActivityLog::log($ctx, $action, $meta);
        } catch (\Throwable $e) {
            // Best-effort logging; never disrupt the main flow.
        }
    }

    /** Forget what was remembered. Called after every change; tests call it after seeding by hand. */
    public static function forget(): void {
        self::$available = null;
        self::$openFor = [];
    }

    /** True when the contest tables exist (migration 011 has been applied). */
    public static function isAvailable(): bool {
        if (self::$available === null) {
            try {
                self::pdo()->query('SELECT 1 FROM team_contest_members LIMIT 1');
                self::$available = true;
            } catch (\Throwable $e) {
                self::$available = false;
            }
        }
        return self::$available;
    }

    // ---- the levels a contest can have ------------------------------------------

    /**
     * The levels there are, by the game they belong to. With $classId only the games that class's students see
     * (sectionIdsFor()), the lightning game and the puzzle set most of them play first: those are all its contest
     * can have. Without it, every game.
     * @return array<string,array{title:string,kind:string,levels:string[]}> section id => its name, 'lightning' or 'puzzle', its level keys in order
     */
    public static function sections(?int $classId = null): array {
        $sections = ['lightning' => ['title' => self::LIGHTNING_TITLE, 'kind' => 'lightning', 'levels' => LightningSkills::gameLevels()]];
        foreach (self::LIGHTNING_COURSES as $course) {
            $sections[$course] = ['title' => AlgebraCourses::name($course), 'kind' => 'lightning', 'levels' => AlgebraCourses::levels($course)];
        }
        foreach (PuzzleGameSkills::CURRICULA as $id => $curriculum) {
            $sections['puzzle_' . $id] = ['title' => (string)$curriculum['title'], 'kind' => 'puzzle', 'levels' => PuzzleGameSkills::levels($id)];
        }
        if ($classId === null) {
            return $sections;
        }
        $own = [];
        foreach (self::sectionIdsFor($classId) as $id) {
            $own[$id] = $sections[$id];
        }
        return $own;
    }

    /** How many students of a class are in each grade, the grade most are in first: grade => how many. A class with no students counts as the default grade. */
    private static function gradesOf(int $classId): array {
        $grades = [];
        foreach (ClassManagement::membersOf($classId) as $m) {
            if ($m['home'] && !$m['is_teacher'] && !$m['teaches_elsewhere'] && !in_array($m['grade'], UserManagement::GROWN_UP_GRADES, true)) {
                $grades[$m['grade']] = ($grades[$m['grade']] ?? 0) + 1;
            }
        }
        arsort($grades);
        return $grades === [] ? [UserManagement::DEFAULT_GRADE => 0] : $grades;
    }

    /**
     * The games a class's students see, which are all its contest's levels can come from: for each grade its
     * students are in, that grade's lightning game and the puzzle sets it is offered (the class's own curriculum
     * instead, when it has been given one). The lightning game of the grade most students are in comes first, then
     * that grade's puzzle set, then the lightning games and the puzzle sets of the rest.
     * @return string[] section ids
     */
    public static function sectionIdsFor(int $classId): array {
        $ofClass = ClassManagement::curriculumOf($classId);
        $lightning = [];
        $puzzles = [];
        foreach (array_keys(self::gradesOf($classId)) as $grade) {
            $lightning[] = [1 => 'lightning1', 2 => 'lightning2', 3 => 'lightning3'][(int)$grade] ?? 'lightning';
            foreach (PuzzleGameSkills::isCurriculum($ofClass) ? [$ofClass] : PuzzleGameSkills::curriculaForGrade((int)$grade) as $set) {
                $puzzles[] = 'puzzle_' . $set;
            }
        }
        return array_values(array_unique(array_merge([$lightning[0], $puzzles[0]], $lightning, $puzzles)));
    }

    /**
     * Whole groups of levels that can be added in one go: the 4th–6th grade lightning levels and puzzle levels of
     * one difficulty. With $classId, only those of the games that class's students see.
     * @return array<string,array{title:string,levels:string[]}> group id (starts "group:") => its name and its level keys
     */
    public static function groups(?int $classId = null): array {
        $allowed = $classId !== null ? self::sectionIdsFor($classId) : ['lightning', 'puzzle_g4'];
        $groups = [];
        foreach (in_array('lightning', $allowed, true) ? LightningSkills::LEVELS : [] as $difficulty => $name) {
            $groups['group:lightning:' . $difficulty] = ['title' => self::LIGHTNING_TITLE . ': ' . $name, 'levels' => array_values(array_filter(
                LightningSkills::gameLevels(), static fn(string $key): bool => (int)LightningSkills::SKILLS[$key]['level'] === $difficulty))];
        }
        foreach (in_array('puzzle_g4', $allowed, true) ? LightningSkills::LEVELS : [] as $difficulty => $name) {
            $groups['group:puzzle:' . $difficulty] = ['title' => (string)PuzzleGameSkills::CURRICULA['g4']['title'] . ': ' . $name, 'levels' => array_values(array_filter(
                PuzzleGameSkills::levels('g4'), static fn(string $key): bool => (PuzzleGameSkills::G4_DIFFICULTY[$key] ?? -1) === $difficulty))];
        }
        return $groups;
    }

    /**
     * What a level key is: the game it belongs to, its number there and its name. null when it cannot be in a contest.
     * @return ?array{key:string,section:string,section_title:string,kind:string,number:int,title:string,course:?string,set:?string}
     */
    public static function levelInfo(string $key): ?array {
        $number = LightningSkills::gameLevelOf($key);
        if ($number > 0) {
            return ['key' => $key, 'section' => 'lightning', 'section_title' => self::LIGHTNING_TITLE, 'kind' => 'lightning',
                    'number' => $number, 'title' => (string)LightningSkills::SKILLS[$key]['title'], 'course' => null, 'set' => null];
        }
        $course = AlgebraCourses::of($key);
        if ($course !== null && in_array($course, self::LIGHTNING_COURSES, true)) {
            return ['key' => $key, 'section' => $course, 'section_title' => AlgebraCourses::name($course), 'kind' => 'lightning',
                    'number' => AlgebraCourses::levelOf($key), 'title' => (string)AlgebraCourses::info($key)['title'], 'course' => $course, 'set' => null];
        }
        $set = PuzzleGameSkills::curriculumOf($key);
        if ($set !== null) {
            return ['key' => $key, 'section' => 'puzzle_' . $set, 'section_title' => (string)PuzzleGameSkills::CURRICULA[$set]['title'], 'kind' => 'puzzle',
                    'number' => PuzzleGameSkills::levelOf($key), 'title' => (string)(PuzzleGameSkills::info($key)['title'] ?? $key), 'course' => null, 'set' => $set];
        }
        return null;
    }

    // ---- lookups ----------------------------------------------------------------

    /**
     * A contest is over when a teacher ended it or its time has run out. Its time running out writes nothing:
     * 'running' with ended_at in the past reads as 'ended' (row()), and the SQL below says the same.
     */
    private const SELECT = 'SELECT c.*, TIMESTAMPDIFF(SECOND, NOW(), c.ended_at) AS seconds_left FROM team_contests c';
    private const RUNNING = "(c.status = 'running' AND (c.ended_at IS NULL OR c.ended_at > NOW()))";
    private const NOT_OVER = "(c.status = 'setup' OR (c.status = 'running' AND (c.ended_at IS NULL OR c.ended_at > NOW())))";

    /** A row as the rest of the code reads it: 'status' is 'ended' once its time is up; 'seconds_left' is how long a running one has (null: no limit). */
    private static function row($row): ?array {
        if (!$row) {
            return null;
        }
        $left = $row['seconds_left'] !== null ? (int)$row['seconds_left'] : null;
        if ((string)$row['status'] === 'running' && $left !== null && $left <= 0) {
            $row['status'] = 'ended';
        }
        $row['seconds_left'] = (string)$row['status'] === 'running' ? $left : null;
        return $row;
    }

    public static function find(int $id): ?array {
        if (!self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare(self::SELECT . ' WHERE c.id = ? LIMIT 1');
        $st->execute([$id]);
        return self::row($st->fetch());
    }

    /** The class's contest that is not over (being set up, or running), or null. */
    public static function currentOf(int $classId): ?array {
        if (!self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare(self::SELECT . ' WHERE c.class_id = ? AND ' . self::NOT_OVER . ' ORDER BY c.id DESC LIMIT 1');
        $st->execute([$classId]);
        return self::row($st->fetch());
    }

    /** The class's contests that have been started, the one running first, then the ended ones, newest first. */
    public static function shownFor(int $classId): array {
        if (!self::isAvailable()) {
            return [];
        }
        $st = self::pdo()->prepare(self::SELECT . " WHERE c.class_id = ? AND c.status <> 'setup' ORDER BY " . self::RUNNING . ' DESC, c.id DESC');
        $st->execute([$classId]);
        return array_map([self::class, 'row'], $st->fetchAll());
    }

    /** Whether a class has a contest to show a board for (one running or over). */
    public static function hasBoard(?int $classId): bool {
        return $classId !== null && self::shownFor($classId) !== [];
    }

    /** The running contest a person is on a team of, or null. */
    public static function runningFor(int $userId): ?array {
        if (!self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare(
            self::SELECT . ' JOIN team_contest_members m ON m.contest_id = c.id
             WHERE m.user_id = ? AND ' . self::RUNNING . ' ORDER BY c.id DESC LIMIT 1'
        );
        $st->execute([$userId]);
        return self::row($st->fetch());
    }

    /**
     * The level keys open to a person because a contest they are on a team of is running: they may play these
     * whatever their grade and however far they have got.
     * @return string[]
     */
    public static function openSkillsFor(int $userId): array {
        if ($userId <= 0 || !self::isAvailable()) {
            return [];
        }
        if (!isset(self::$openFor[$userId])) {
            $st = self::pdo()->prepare(
                "SELECT DISTINCT l.skill FROM team_contest_levels l
                 JOIN team_contests c ON c.id = l.contest_id AND " . self::RUNNING . "
                 JOIN team_contest_members m ON m.contest_id = c.id AND m.user_id = ?"
            );
            $st->execute([$userId]);
            self::$openFor[$userId] = array_map('strval', $st->fetchAll(PDO::FETCH_COLUMN));
        }
        return self::$openFor[$userId];
    }

    /** The Puzzle Game curricula of the levels open to a person through a running contest. @return string[] */
    public static function openCurriculaFor(int $userId): array {
        $sets = [];
        foreach (self::openSkillsFor($userId) as $key) {
            $set = PuzzleGameSkills::curriculumOf($key);
            if ($set !== null) {
                $sets[$set] = true;
            }
        }
        return array_keys($sets);
    }

    /**
     * A contest's teams in the order they were made, each with its members.
     * @return array<int,array{id:int,name:string,members:array<int,array{user_id:int,first_name:string,last_name:string,avatar:string}>}>
     */
    public static function teamsOf(int $contestId): array {
        if (!self::isAvailable()) {
            return [];
        }
        $st = self::pdo()->prepare('SELECT id, name FROM team_contest_teams WHERE contest_id = ? ORDER BY id');
        $st->execute([$contestId]);
        $teams = [];
        foreach ($st->fetchAll() as $row) {
            $teams[(int)$row['id']] = ['id' => (int)$row['id'], 'name' => (string)$row['name'], 'members' => []];
        }
        $st = self::pdo()->prepare(
            'SELECT m.team_id, u.id AS user_id, u.first_name, u.last_name, u.avatar FROM team_contest_members m
             JOIN users u ON u.id = m.user_id WHERE m.contest_id = ? ORDER BY u.first_name, u.last_name, u.id'
        );
        $st->execute([$contestId]);
        foreach ($st->fetchAll() as $row) {
            if (isset($teams[(int)$row['team_id']])) {
                $teams[(int)$row['team_id']]['members'][] = [
                    'user_id' => (int)$row['user_id'], 'first_name' => (string)$row['first_name'],
                    'last_name' => (string)$row['last_name'], 'avatar' => (string)($row['avatar'] ?? ''),
                ];
            }
        }
        return array_values($teams);
    }

    /** A contest's level keys, in the order of sections() (levels that no longer exist are left out). @return string[] */
    public static function levelsOf(int $contestId): array {
        if (!self::isAvailable()) {
            return [];
        }
        $st = self::pdo()->prepare('SELECT skill FROM team_contest_levels WHERE contest_id = ?');
        $st->execute([$contestId]);
        $chosen = array_flip(array_map('strval', $st->fetchAll(PDO::FETCH_COLUMN)));
        $keys = [];
        foreach (self::sections() as $section) {
            foreach ($section['levels'] as $key) {
                if (isset($chosen[$key])) {
                    $keys[] = $key;
                }
            }
        }
        return $keys;
    }

    /**
     * Who can be put on a team of a class's contest: its students, and (for now, so that a teacher can try a
     * contest out) its teachers, each marked 'is_teacher'. Students first, then by name.
     */
    public static function eligibleOf(int $classId): array {
        $people = [];
        foreach (ClassManagement::membersOf($classId) as $m) {
            $teacher = $m['is_teacher'] || $m['teaches_elsewhere'] || in_array($m['grade'], UserManagement::GROWN_UP_GRADES, true);
            if ($m['home'] || $m['is_teacher']) {
                $people[] = ['id' => $m['id'], 'first_name' => $m['first_name'], 'last_name' => $m['last_name'], 'is_teacher' => $teacher];
            }
        }
        usort($people, static fn(array $x, array $y): int => [$x['is_teacher'], $x['first_name'], $x['last_name'], $x['id']] <=> [$y['is_teacher'], $y['first_name'], $y['last_name'], $y['id']]);
        return $people;
    }

    // ---- setting one up (the class's teachers, and admins) -----------------------

    private static function cleanName(string $name, string $what): string {
        $name = trim((string)preg_replace('/\s+/', ' ', $name));
        if ($name === '') {
            throw new InvalidArgumentException('Give ' . $what . ' a name.');
        }
        if (mb_strlen($name) > self::MAX_NAME_CHARS) {
            throw new InvalidArgumentException('A name can be ' . self::MAX_NAME_CHARS . ' characters at most.');
        }
        return $name;
    }

    /** The contest, if $ctx may run it (a teacher of its class, or an admin). */
    private static function mine(?UserContext $ctx, int $contestId): array {
        $contest = self::find($contestId);
        if ($contest === null) {
            throw new InvalidArgumentException('That competition does not exist.');
        }
        if (!ClassManagement::canManage($ctx, (int)$contest['class_id'])) {
            throw new RuntimeException('Only a teacher of the class can change its team competition.');
        }
        return $contest;
    }

    /** Start setting up a contest for a class. One that is not over at a time. Returns its id. */
    public static function create(?UserContext $ctx, int $classId, string $name): int {
        if (!self::isAvailable()) {
            throw new RuntimeException('Team competitions are not set up yet (migration 011).');
        }
        if (!ClassManagement::canManage($ctx, $classId)) {
            throw new RuntimeException('Only a teacher of the class can start a team competition.');
        }
        $name = self::cleanName($name, 'the competition');
        if (self::currentOf($classId) !== null) {
            throw new InvalidArgumentException('This class already has a team competition. End it before starting another.');
        }
        $st = self::pdo()->prepare("INSERT INTO team_contests (class_id, name, status, created_by) VALUES (?, ?, 'setup', ?)");
        $st->execute([$classId, $name, $ctx->id]);
        $id = (int)self::pdo()->lastInsertId();
        self::log($ctx, 'team_contest.create', ['contest_id' => $id, 'class_id' => $classId, 'name' => $name]);
        self::forget();
        return $id;
    }

    /**
     * Save a contest's teams: their names, all at once (the wizard's first step).
     *
     * @param array<int,array{id?:int,name:string}> $teams one entry per row of the form: an existing team's id
     *        (0 or none for a new one) and its name. A row with no name is no team: an existing one is removed,
     *        and whoever was on it is then on no team.
     */
    public static function saveTeamNames(?UserContext $ctx, int $contestId, array $teams): void {
        $contest = self::mine($ctx, $contestId);
        if ((string)$contest['status'] === 'ended') {
            throw new InvalidArgumentException('This competition is over.');
        }
        $existing = array_column(self::teamsOf($contestId), null, 'id');

        // Work everything out before writing anything, so that a mistake changes nothing.
        $rows = [];
        $names = [];
        foreach ($teams as $team) {
            $name = trim((string)preg_replace('/\s+/', ' ', (string)($team['name'] ?? '')));
            $id = (int)($team['id'] ?? 0);
            if ($id > 0 && !isset($existing[$id])) {
                throw new InvalidArgumentException('That team is not part of this competition.');
            }
            if ($name === '') {
                continue;
            }
            if (mb_strlen($name) > self::MAX_NAME_CHARS) {
                throw new InvalidArgumentException('A team name can be ' . self::MAX_NAME_CHARS . ' characters at most.');
            }
            if (isset($names[mb_strtolower($name)])) {
                throw new InvalidArgumentException('Two teams are both called ' . $name . '. Give each its own name.');
            }
            $names[mb_strtolower($name)] = true;
            $rows[] = ['id' => $id, 'name' => $name];
        }
        if (count($rows) < 2) {
            throw new InvalidArgumentException('Name at least two teams.');
        }
        if (count($rows) > self::MAX_TEAMS) {
            throw new InvalidArgumentException('A competition can have ' . self::MAX_TEAMS . ' teams at most.');
        }

        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $kept = [];
            foreach ($rows as $row) {
                if ($row['id'] > 0) {
                    $pdo->prepare('UPDATE team_contest_teams SET name = ? WHERE id = ? AND contest_id = ?')->execute([$row['name'], $row['id'], $contestId]);
                    $kept[$row['id']] = true;
                } else {
                    $pdo->prepare('INSERT INTO team_contest_teams (contest_id, name) VALUES (?, ?)')->execute([$contestId, $row['name']]);
                }
            }
            foreach (array_keys($existing) as $id) {
                if (!isset($kept[$id])) {
                    $pdo->prepare('DELETE FROM team_contest_teams WHERE id = ? AND contest_id = ?')->execute([$id, $contestId]);   // its members go with it
                }
            }
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        self::log($ctx, 'team_contest.teams', ['contest_id' => $contestId, 'teams' => count($rows)]);
        self::forget();
    }

    /**
     * Save who is on which team, everyone at once (the wizard's second step).
     * @param array<int,int> $placing user id => the id of their team (0, or a team that is not this contest's: no team).
     *        Only people of the class count (eligibleOf()); anyone left out is on no team.
     */
    public static function savePlacing(?UserContext $ctx, int $contestId, array $placing): void {
        $contest = self::mine($ctx, $contestId);
        if ((string)$contest['status'] === 'ended') {
            throw new InvalidArgumentException('This competition is over.');
        }
        $teams = array_column(self::teamsOf($contestId), null, 'id');
        $people = array_flip(array_column(self::eligibleOf((int)$contest['class_id']), 'id'));
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('DELETE FROM team_contest_members WHERE contest_id = ?')->execute([$contestId]);
            $add = $pdo->prepare('INSERT INTO team_contest_members (contest_id, user_id, team_id) VALUES (?, ?, ?)');
            $placed = 0;
            foreach ($placing as $userId => $teamId) {
                if (isset($people[(int)$userId]) && isset($teams[(int)$teamId])) {
                    $add->execute([$contestId, (int)$userId, (int)$teamId]);
                    $placed++;
                }
            }
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        self::log($ctx, 'team_contest.placing', ['contest_id' => $contestId, 'people' => $placed]);
        self::forget();
    }

    /** Save which levels a contest has. @param string[] $keys level keys (levelInfo()) */
    public static function saveLevels(?UserContext $ctx, int $contestId, array $keys): void {
        $contest = self::mine($ctx, $contestId);
        if ((string)$contest['status'] === 'ended') {
            throw new InvalidArgumentException('This competition is over.');
        }
        $keys = array_values(array_unique(array_map('strval', $keys)));
        foreach ($keys as $key) {
            if (self::levelInfo($key) === null) {
                throw new InvalidArgumentException('There is no level called ' . $key . '.');
            }
        }
        if (count($keys) > self::MAX_LEVELS) {
            throw new InvalidArgumentException('A competition can have ' . self::MAX_LEVELS . ' levels at most.');
        }
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('DELETE FROM team_contest_levels WHERE contest_id = ?')->execute([$contestId]);
            $add = $pdo->prepare('INSERT INTO team_contest_levels (contest_id, skill) VALUES (?, ?)');
            foreach ($keys as $key) {
                $add->execute([$contestId, $key]);
            }
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        self::log($ctx, 'team_contest.levels', ['contest_id' => $contestId, 'levels' => count($keys)]);
        self::forget();
    }

    /** Add one level to a contest, or every level of a group (groups()), as chosen from the list on manage/contest.php. */
    public static function addLevel(?UserContext $ctx, int $contestId, string $key): void {
        $classId = (int)self::mine($ctx, $contestId)['class_id'];
        $group = self::groups($classId)[$key] ?? null;
        if ($group !== null) {
            self::saveLevels($ctx, $contestId, array_merge(self::levelsOf($contestId), $group['levels']));
            return;
        }
        // Only a level of a game this class's students see.
        $info = self::levelInfo($key);
        if ($info === null || !in_array($info['section'], self::sectionIdsFor($classId), true)) {
            throw new InvalidArgumentException('Pick a level from the list.');
        }
        self::saveLevels($ctx, $contestId, array_merge(self::levelsOf($contestId), [$key]));
    }

    /** Take one level out of a contest. */
    public static function removeLevel(?UserContext $ctx, int $contestId, string $key): void {
        self::mine($ctx, $contestId);
        self::saveLevels($ctx, $contestId, array_values(array_diff(self::levelsOf($contestId), [$key])));
    }

    /** What still has to be done before a contest can start: '' when it is ready. */
    public static function notReadyBecause(int $contestId): string {
        $withPeople = count(array_filter(self::teamsOf($contestId), static fn(array $t): bool => $t['members'] !== []));
        if ($withPeople < 2) {
            return 'Put students on at least two teams first.';
        }
        return self::levelsOf($contestId) === [] ? 'Choose at least one level first.' : '';
    }

    /** Start a contest for $minutes minutes: from now until then its members' rounds on its levels count. */
    public static function start(?UserContext $ctx, int $contestId, int $minutes = self::DEFAULT_MINUTES): void {
        $contest = self::mine($ctx, $contestId);
        if ((string)$contest['status'] !== 'setup') {
            throw new InvalidArgumentException('This competition has already started.');
        }
        if ($minutes < 1 || $minutes > self::MAX_MINUTES) {
            throw new InvalidArgumentException('Say how many minutes it lasts: from 1 to ' . self::MAX_MINUTES . ' (two weeks).');
        }
        $why = self::notReadyBecause($contestId);
        if ($why !== '') {
            throw new InvalidArgumentException($why);
        }
        self::pdo()->prepare("UPDATE team_contests SET status = 'running', started_at = NOW(), ended_at = NOW() + INTERVAL ? MINUTE WHERE id = ?")->execute([$minutes, $contestId]);
        self::log($ctx, 'team_contest.start', ['contest_id' => $contestId, 'minutes' => $minutes]);
        self::forget();
    }

    /** End a running contest before its time is up: its scores stay as they are now. */
    public static function end(?UserContext $ctx, int $contestId): void {
        $contest = self::mine($ctx, $contestId);
        if ((string)$contest['status'] !== 'running') {
            throw new InvalidArgumentException('This competition is not running.');
        }
        self::pdo()->prepare("UPDATE team_contests SET status = 'ended', ended_at = NOW() WHERE id = ?")->execute([$contestId]);
        self::log($ctx, 'team_contest.end', ['contest_id' => $contestId]);
        self::forget();
    }

    /** Delete a contest with its teams and levels. The rounds played in it stay where they are, in lightning_rounds. */
    public static function delete(?UserContext $ctx, int $contestId): void {
        $contest = self::mine($ctx, $contestId);
        self::pdo()->prepare('DELETE FROM team_contests WHERE id = ?')->execute([$contestId]);
        self::log($ctx, 'team_contest.delete', ['contest_id' => $contestId, 'name' => (string)$contest['name']]);
        self::forget();
    }

    // ---- the score ---------------------------------------------------------------

    /**
     * How a contest stands. Before it has started everyone has nothing.
     *
     * @return array{
     *   teams: array<int,array{rank:int,id:int,name:string,points:int,levels:int,firsts:int,members:array}>,
     *   people: array<int,array{rank:int,user_id:int,first_name:string,avatar:string,team_id:int,team:string,points:int,levels:int,firsts:int,clean_firsts:int}>,
     *   levels: array<string,array{first_user:?int,first_ms:?int,clean:bool,done:array<int,int>}>
     * } teams and people best first; 'levels' is by level key: who is fastest, in what time, whether that round had no
     *   wrong answer, and the best time of everyone who has finished it (user id => ms)
     */
    public static function standings(int $contestId): array {
        $contest = self::find($contestId);
        $teams = $contest !== null ? self::teamsOf($contestId) : [];
        $levelKeys = $contest !== null ? self::levelsOf($contestId) : [];
        $levels = [];
        foreach ($levelKeys as $key) {
            $levels[$key] = ['first_user' => null, 'first_ms' => null, 'clean' => false, 'done' => []];
        }
        $people = [];
        foreach ($teams as $team) {
            foreach ($team['members'] as $m) {
                $people[$m['user_id']] = ['rank' => 0, 'user_id' => $m['user_id'], 'first_name' => $m['first_name'], 'avatar' => $m['avatar'],
                                          'team_id' => $team['id'], 'team' => $team['name'], 'points' => 0, 'levels' => 0, 'firsts' => 0, 'clean_firsts' => 0];
            }
        }

        if ($contest !== null && (string)$contest['status'] !== 'setup' && $contest['started_at'] !== null && $levels !== []) {
            // Fastest first; the same time is ranked by who set it first.
            $sql = 'SELECT r.user_id, r.skills, r.time_ms, r.wrong_count FROM lightning_rounds r
                    JOIN team_contest_members m ON m.user_id = r.user_id AND m.contest_id = ?
                    JOIN team_contest_levels l ON l.contest_id = m.contest_id AND l.skill = r.skills
                    WHERE r.created_at >= ?' . ($contest['ended_at'] !== null ? ' AND r.created_at <= ?' : '') . '
                    ORDER BY r.time_ms, r.created_at, r.id';
            $st = self::pdo()->prepare($sql);
            $st->execute(array_merge([$contestId, (string)$contest['started_at']], $contest['ended_at'] !== null ? [(string)$contest['ended_at']] : []));
            foreach ($st->fetchAll() as $row) {
                $key = (string)$row['skills'];
                $userId = (int)$row['user_id'];
                if (!isset($levels[$key]) || !isset($people[$userId])) {
                    continue;
                }
                if ($levels[$key]['first_user'] === null) {
                    $levels[$key]['first_user'] = $userId;
                    $levels[$key]['first_ms'] = (int)$row['time_ms'];
                    $levels[$key]['clean'] = (int)$row['wrong_count'] === 0;
                }
                if (!isset($levels[$key]['done'][$userId])) {
                    $levels[$key]['done'][$userId] = (int)$row['time_ms'];      // their best: the rows come fastest first
                }
            }
        }

        foreach ($levels as $level) {
            foreach (array_keys($level['done']) as $userId) {
                $people[$userId]['levels']++;
                $people[$userId]['points'] += self::LEVEL_POINTS;
            }
            if ($level['first_user'] !== null) {
                $people[$level['first_user']]['firsts']++;
                $people[$level['first_user']]['points'] += self::FIRST_POINTS;
                if ($level['clean']) {
                    $people[$level['first_user']]['clean_firsts']++;
                    $people[$level['first_user']]['points'] += self::CLEAN_POINTS;
                }
            }
        }

        $board = [];
        foreach ($teams as $team) {
            $row = ['rank' => 0, 'id' => $team['id'], 'name' => $team['name'], 'points' => 0, 'levels' => 0, 'firsts' => 0, 'members' => []];
            foreach ($team['members'] as $m) {
                $person = $people[$m['user_id']];
                $row['points'] += $person['points'];
                $row['levels'] += $person['levels'];
                $row['firsts'] += $person['firsts'];
                $row['members'][] = $person;
            }
            usort($row['members'], static fn(array $a, array $b): int => [$b['points'], $a['first_name']] <=> [$a['points'], $b['first_name']]);
            $board[] = $row;
        }
        $people = array_values($people);
        usort($board, static fn(array $a, array $b): int => [$b['points'], $a['name']] <=> [$a['points'], $b['name']]);
        usort($people, static fn(array $a, array $b): int => [$b['points'], $a['first_name'], $a['user_id']] <=> [$a['points'], $b['first_name'], $b['user_id']]);
        return ['teams' => self::ranked($board), 'people' => self::ranked($people), 'levels' => $levels];
    }

    /** Number rows already in order: the same points share a place. */
    private static function ranked(array $rows): array {
        $rank = 0;
        $last = null;
        foreach ($rows as $i => $row) {
            if ($row['points'] !== $last) {
                $rank = $i + 1;
                $last = $row['points'];
            }
            $rows[$i]['rank'] = $rank;
        }
        return $rows;
    }
}
