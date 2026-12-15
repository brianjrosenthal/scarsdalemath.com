<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../settings.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/ActivityLog.php';
require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/ClassManagement.php';
require_once __DIR__ . '/AlgebraSkills.php';
require_once __DIR__ . '/AlgebraCourses.php';
require_once __DIR__ . '/PuzzleGameSkills.php';
require_once __DIR__ . '/AmcSkills.php';

/**
 * Lightning arithmetic: rounds people play, their times, and the boards.
 * All SQL for lightning_rounds lives here.
 *
 * A round goes like this:
 *   - startRound() deals ten problems (LightningSkills) and keeps them, with
 *     their answers and the moment it started, in the session under a
 *     one-time token. The browser gets the problems and a salted hash of each
 *     answer, so it can tell right from wrong at once without holding the
 *     answers.
 *   - finishRound() is sent everything that was answered, wrong tries
 *     included. It checks them again against its own copy and records
 *     the SERVER's clock from start to finish plus WRONG_PENALTY_MS for each
 *     wrong try. The browser's clock is only for show.
 * Only finished rounds are written to the database.
 *
 * A board shows only the people in the class of whoever is looking
 * (ClassManagement::scopeSql()); a place on a board is a place in one's class.
 *
 * A board is the best time of each person for one exact set of skills
 * (lightning_rounds.skills, see LightningSkills::setKey()). The "all skills"
 * board is the board of today's full list, so it starts again when a skill is
 * added. An admin can also zero every board (resetTimes()): nothing is
 * deleted, the moment is remembered and only rounds since then are on the
 * boards. Trophies and each person's history keep counting everything.
 *
 * Algebra (AlgebraSkills) runs on the same rounds: a level of it is a round
 * of one algebra skill, filed in lightning_rounds under that skill's key
 * (they all start with AlgebraSkills::PREFIX; Algebra II's, Algebra2Skills,
 * with its own; AlgebraCourses finds a level in either). Its levels have boards and
 * bests like any set of skills; the lightning trophies and the Lightning
 * Skills Game leave those rounds out.
 *
 * The Puzzle Game (PuzzleGameSkills) keeps its times here as well, under
 * keys that start with PuzzleGameSkills::PREFIX, but plays its levels its
 * own way (PuzzleGameManagement), which ends in recordRound().
 *
 * The table arrives with migration 006. Until it has been applied
 * isAvailable() is false: people can still play, and nothing is saved.
 */
final class LightningManagement {

    /** Added to a round's time for every wrong answer. */
    public const WRONG_PENALTY_MS = 5000;
    /** A round started longer ago than this can no longer be finished. */
    public const ROUND_EXPIRES_SECONDS = 1800;
    /** Nobody answers ten problems faster than this; a quicker finish is refused. */
    public const FASTEST_BELIEVABLE_MS = 4000;
    /** Rounds one person can have under way at once (the oldest is dropped). */
    private const MAX_OPEN_ROUNDS = 3;
    /** More answers than this in one round is not somebody playing. */
    private const MAX_ATTEMPTS = 300;

    /** Session key (in the store handed to startRound/finishRound) for rounds under way. */
    private const STORE_KEY = 'lightning_rounds';
    /** Settings key holding when the boards were last zeroed (the database's clock); unset = never. */
    private const RESET_SETTING = 'lightning_reset_at';

    /** Trophy thresholds (see TrophyManagement::TROPHIES). */
    public const QUICK_MS = 60000;
    public const VERY_QUICK_MS = 30000;
    public const ALL_SKILLS_QUICK_MS = 120000;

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

    /** False until migration 006 has been applied. */
    public static function isAvailable(): bool {
        try {
            self::pdo()->query('SELECT 1 FROM lightning_rounds LIMIT 1');
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    // ---- playing a round ------------------------------------------------------

    /** The hash the browser compares a typed answer with (lightning.js: answerHash). */
    public static function answerHash(string $salt, int $index, string $normalizedAnswer): string {
        return hash('sha256', $salt . ':' . $index . ':' . $normalizedAnswer);
    }

    /** What someone who is not signed in may play: one level of the Lightning Skills Game or of Algebra, so one skill. */
    public static function guestMayPlay(array $skills): bool {
        if (AlgebraCourses::only($skills) !== null) {
            return true;
        }
        $skills = LightningSkills::selection($skills);
        return count($skills) === 1 && LightningSkills::gameLevelOf($skills[0]) > 0;
    }

    /**
     * Deal a round and remember it in $store (the session).
     *
     * @param ?UserContext $ctx null for a guest: someone not signed in, who may play a level of the game
     *                          (guestMayPlay()) but whose time finishRound() will not save
     * @param string[] $skills what was ticked: lightning skills, or one algebra level (AlgebraCourses::only()),
     *                          which someone signed in must have reached (algebraProgress())
     * @param array    $store  the session, or an array standing in for it
     * @return array{token:string,salt:string,skills:string,problems:array<int,array{type:string,prompt:string,choices?:string[],hash:string}>}
     *         what the browser may know: no answers
     */
    public static function startRound(?UserContext $ctx, array $skills, array &$store, ?float $now = null): array {
        $algebra = AlgebraCourses::only($skills);
        if ($algebra !== null) {
            if ($ctx !== null && !self::algebraProgress($ctx->id, (string)AlgebraCourses::of($algebra))['levels'][AlgebraCourses::levelOf($algebra) - 1]['open']) {
                throw new InvalidArgumentException('That level is not open yet.');
            }
            $setKey = $algebra;
            $problems = AlgebraCourses::dealRound($algebra);
        } else {
            $skills = LightningSkills::selection($skills);
            if ($skills === []) {
                throw new InvalidArgumentException('Pick at least one skill.');
            }
            $setKey = LightningSkills::setKey($skills);
            $problems = LightningSkills::dealRound($skills);
        }
        $now = $now ?? microtime(true);
        $token = bin2hex(random_bytes(16));
        $salt = bin2hex(random_bytes(8));

        $open = array_filter(
            (array)($store[self::STORE_KEY] ?? []),
            static fn($round) => is_array($round) && $now - (float)($round['started'] ?? 0) < self::ROUND_EXPIRES_SECONDS
        );
        $open = array_slice($open, -(self::MAX_OPEN_ROUNDS - 1), null, true);
        $open[$token] = [
            'user_id' => $ctx->id ?? 0,         // 0: nobody signed in (a guest playing a level of the game)
            'skills' => $setKey,
            'problems' => $problems,
            'started' => $now,
        ];
        $store[self::STORE_KEY] = $open;

        $shown = [];
        foreach ($problems as $i => $problem) {
            $one = ['type' => $problem['type'], 'prompt' => $problem['prompt'], 'hash' => self::answerHash($salt, $i, (string)$problem['answer'])];
            if ($problem['type'] === 'pick') {
                $one['choices'] = $problem['choices'];
            }
            if (isset($problem['input'])) {
                $one['input'] = $problem['input'];      // 'fraction', 'text', 'sqrt': says what to type with, not what the answer is
            }
            $shown[] = $one;
        }
        return ['token' => $token, 'salt' => $salt, 'skills' => $setKey, 'problems' => $shown];
    }

    /**
     * Finish the round $token names: check what was answered, work out the
     * time, and save it.
     *
     * @param array $attempts every answer given, in order, wrong ones too:
     *                        [['i' => problem number from 0, 'a' => what was typed or ticked], ...]
     * @param array $store    the session startRound() wrote to
     * @return array{skills:string,time_ms:int,elapsed_ms:int,wrong:int,saved:bool,round_id:int,
     *               is_best:bool,previous_best_ms:?int,place:?int,trophies:array}
     * @throws InvalidArgumentException when the round cannot be counted (the message says why)
     */
    public static function finishRound(?UserContext $ctx, string $token, array $attempts, array &$store, ?float $now = null): array {
        $now = $now ?? microtime(true);
        $round = $store[self::STORE_KEY][$token] ?? null;
        if (!is_array($round) || (int)$round['user_id'] !== ($ctx->id ?? 0)) {
            throw new InvalidArgumentException('That round is not under way any more. Start a new one.');
        }
        if ($now - (float)$round['started'] > self::ROUND_EXPIRES_SECONDS) {
            unset($store[self::STORE_KEY][$token]);
            throw new InvalidArgumentException('That round was started too long ago. Start a new one.');
        }
        if (count($attempts) > self::MAX_ATTEMPTS) {
            throw new InvalidArgumentException('Too many answers for one round.');
        }

        $problems = $round['problems'];
        $solved = [];
        $wrong = 0;
        foreach ($attempts as $attempt) {
            $i = is_array($attempt) && isset($attempt['i']) && is_numeric($attempt['i']) ? (int)$attempt['i'] : -1;
            if (!isset($problems[$i]) || isset($solved[$i])) {
                continue;                   // not a problem of this round, or one already answered
            }
            $given = is_array($attempt) && is_scalar($attempt['a'] ?? null) ? (string)$attempt['a'] : '';
            if (LightningSkills::isRight($problems[$i], $given)) {
                $solved[$i] = true;
            } else {
                $wrong++;
            }
        }
        if (count($solved) < count($problems)) {
            throw new InvalidArgumentException('Not every problem was answered correctly, so this round does not count.');
        }
        $elapsedMs = (int)round(($now - (float)$round['started']) * 1000);
        if ($elapsedMs < self::FASTEST_BELIEVABLE_MS) {
            throw new InvalidArgumentException('That was too fast to be true, so it does not count.');
        }
        unset($store[self::STORE_KEY][$token]);     // a round is finished once

        $skills = (string)$round['skills'];
        // A course may set its own penalty (First Grade Lightning has none).
        $timeMs = $elapsedMs + $wrong * AlgebraCourses::penaltyMsFor($skills, self::WRONG_PENALTY_MS);
        $result = [
            'skills' => $skills, 'time_ms' => $timeMs, 'elapsed_ms' => $elapsedMs, 'wrong' => $wrong,
            'saved' => false, 'round_id' => 0, 'is_best' => false, 'previous_best_ms' => null, 'place' => null, 'trophies' => [],
            'guest' => $ctx === null,
        ];
        // Nobody signed in: the round is checked and timed like any other, and kept nowhere.
        if ($ctx === null || !self::isAvailable()) {
            return $result;
        }

        return self::recordRound($ctx, $skills, $timeMs, $wrong) + $result;
    }

    /**
     * Save a finished round and say how it stands: a time for $setKey (a set
     * of lightning skills, an algebra level or a Puzzle Game level), with
     * $wrong wrong answers on the way. Gives out any trophies it wins.
     * With the table missing nothing is saved ('saved' => false).
     * 'place' is where they now stand among the students of their own class for $setKey, and 'previous_place'
     * where they stood before this round (both null for a teacher, who is on no board).
     * @return array{saved:bool,round_id:int,is_best:bool,previous_best_ms:?int,place:?int,previous_place:?int,trophies:array}
     */
    public static function recordRound(UserContext $ctx, string $setKey, int $timeMs, int $wrong): array {
        $result = ['saved' => false, 'round_id' => 0, 'is_best' => false, 'previous_best_ms' => null, 'place' => null, 'previous_place' => null, 'trophies' => []];
        if (!self::isAvailable()) {
            return $result;
        }
        $previous = self::bestOf($ctx->id, $setKey);
        $result['previous_place'] = $previous === null ? null : self::standingOf($ctx->id, $setKey)['place'];
        $st = self::pdo()->prepare(
            'INSERT INTO lightning_rounds (user_id, skills, skill_count, is_all, time_ms, wrong_count) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $ctx->id, $setKey, AlgebraCourses::isSkill($setKey) || PuzzleGameSkills::isSkill($setKey) ? 1 : count(LightningSkills::selection($setKey)),
            $setKey === LightningSkills::allKey() ? 1 : 0, $timeMs, $wrong,
        ]);
        $result['round_id'] = (int)self::pdo()->lastInsertId();
        $result['saved'] = true;
        $result['previous_best_ms'] = $previous;
        $result['is_best'] = $previous === null || $timeMs < $previous;
        $result['place'] = self::standingOf($ctx->id, $setKey)['place'];
        self::log($ctx, 'lightning.round', ['round_id' => $result['round_id'], 'skills' => $setKey, 'time_ms' => $timeMs, 'wrong' => $wrong]);

        // Trophies are given out by TrophyManagement, which reads trophyCounts() below.
        if (class_exists('TrophyManagement')) {
            $result['trophies'] = TrophyManagement::award($ctx, $ctx->id);
        }
        return $result;
    }

    // ---- boards ---------------------------------------------------------------

    /** When the boards were last zeroed, as the database recorded it, or '' if they never were. */
    public static function timesResetAt(): string {
        return Settings::get(self::RESET_SETTING, '');
    }

    /** SQL that keeps only rounds on today's boards (since the last reset), for the table alias $alias. */
    private static function sinceResetSql(string $alias = ''): string {
        $since = self::timesResetAt();
        return $since === '' ? '' : ' AND ' . ($alias !== '' ? $alias . '.' : '') . 'created_at >= ' . self::pdo()->quote($since);
    }

    /**
     * The boards of several skill sets at once: each person's best time for
     * the set, fastest first. The same time is ranked by who set it first.
     *
     * Only people in the class of $forUserId are on them (the signed-in viewer's when it is not given).
     *
     * @param string[] $setKeys
     * @param int      $limit   rows per board; 0 = everyone
     * @return array<string,array<int,array{place:int,round_id:int,user_id:int,first_name:string,avatar:string,
     *                                      slug:?string,domain:?string,time_ms:int,wrong_count:int,created_at:string}>>
     *         set key => rows; every key asked for is there, possibly empty
     */
    public static function boards(array $setKeys, int $limit = 10, ?int $forUserId = null): array {
        $setKeys = array_values(array_unique(array_map('strval', $setKeys)));
        $boards = array_fill_keys($setKeys, []);
        if ($setKeys === [] || !self::isAvailable()) {
            return $boards;
        }
        $in = implode(',', array_fill(0, count($setKeys), '?'));
        $st = self::pdo()->prepare(
            "SELECT r.id AS round_id, r.skills, r.user_id, u.first_name, u.avatar, s.slug, s.domain,
                    r.time_ms, r.wrong_count, r.created_at
             FROM lightning_rounds r
             JOIN (SELECT user_id, skills, MIN(time_ms) AS best FROM lightning_rounds
                   WHERE skills IN ($in)" . self::sinceResetSql() . ClassManagement::scopeSql('user_id', $forUserId) . "
                   GROUP BY user_id, skills) b
               ON b.user_id = r.user_id AND b.skills = r.skills AND b.best = r.time_ms
             JOIN users u ON u.id = r.user_id
             LEFT JOIN sites s ON s.user_id = u.id
             WHERE r.skills IN ($in)" . self::sinceResetSql('r') . ClassManagement::scopeSql('r.user_id', $forUserId) . "
             ORDER BY r.time_ms, r.created_at, r.id"
        );
        $st->execute(array_merge($setKeys, $setKeys));
        $onBoard = [];
        foreach ($st->fetchAll() as $row) {
            $key = (string)$row['skills'];
            $userId = (int)$row['user_id'];
            if (isset($onBoard[$key][$userId]) || ($limit > 0 && count($boards[$key]) >= $limit)) {
                continue;                   // the same best time set twice, or the board is full
            }
            $onBoard[$key][$userId] = true;
            $boards[$key][] = [
                'place' => count($boards[$key]) + 1,
                'round_id' => (int)$row['round_id'], 'user_id' => $userId,
                'first_name' => (string)$row['first_name'], 'avatar' => (string)($row['avatar'] ?? ''),
                'slug' => $row['slug'], 'domain' => $row['domain'],
                'time_ms' => (int)$row['time_ms'], 'wrong_count' => (int)$row['wrong_count'],
                'created_at' => (string)$row['created_at'],
            ];
        }
        return $boards;
    }

    /** One board. See boards(). */
    public static function board(string $setKey, int $limit = 10, ?int $forUserId = null): array {
        return self::boards([$setKey], $limit, $forUserId)[$setKey];
    }

    /** A person's best time on a board (since the last reset), or null. */
    public static function bestOf(int $userId, string $setKey): ?int {
        if (!self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare('SELECT MIN(time_ms) FROM lightning_rounds WHERE user_id = ? AND skills = ?' . self::sinceResetSql());
        $st->execute([$userId, $setKey]);
        $best = $st->fetchColumn();
        return $best === null || $best === false ? null : (int)$best;
    }

    /**
     * Where a person stands on a board.
     * @return array{best_ms:?int,place:?int,of:int} place and best are null when they are not on it; of = how many are
     */
    public static function standingOf(int $userId, string $setKey): array {
        $board = self::board($setKey, 0, $userId);      // their own class's board, whoever is asking
        foreach ($board as $row) {
            if ($row['user_id'] === $userId) {
                return ['best_ms' => $row['time_ms'], 'place' => $row['place'], 'of' => count($board)];
            }
        }
        return ['best_ms' => null, 'place' => null, 'of' => count($board)];
    }

    /**
     * Where a person stands on each of several boards among the students of their own class: set key => place,
     * with only the boards they are on (none for a teacher, who is on no board).
     * @param string[] $setKeys
     * @return array<string,int>
     */
    public static function placesOf(int $userId, array $setKeys): array {
        $places = [];
        foreach (self::boards($setKeys, 0, $userId) as $key => $rows) {
            foreach ($rows as $row) {
                if ($row['user_id'] === $userId) {
                    $places[$key] = $row['place'];
                    break;
                }
            }
        }
        return $places;
    }

    /** A person's best time for every set of skills they have played since the last reset: set key => ms. */
    public static function personalBests(int $userId): array {
        if (!self::isAvailable()) {
            return [];
        }
        $st = self::pdo()->prepare('SELECT skills, MIN(time_ms) AS best FROM lightning_rounds WHERE user_id = ?' . self::sinceResetSql() . ' GROUP BY skills');
        $st->execute([$userId]);
        return array_map('intval', array_column($st->fetchAll(), 'best', 'skills'));
    }

    // ---- the game -------------------------------------------------------------

    /**
     * How far a person is in the Lightning Skills Game. A level is done once
     * they have ever finished a round of just its skill (in the game or in
     * practice: it is the same round); a reset of the boards does not undo it.
     * 'current' is the first level not done, from 1, which is as far as they
     * may play (one past the last when every level is done).
     * 'levels' has one entry per level, in order: its skill, whether it is
     * done, how many rounds of it they have finished, and their best time
     * since the last reset (null if none since then).
     * 'open' says whether they may play it: the current level, and any level done, even one past the
     * current level (which happens when a new skill, so a new level, is put in before levels they had done);
     * every level for someone who may skip (maySkipLevels(): sixth grade and up, teachers, admins).
     * @return array{current:int,done:int,levels:array<int,array{level:int,skill:string,done:bool,open:bool,rounds:int,best_ms:?int}>}
     */
    public static function gameProgress(int $userId): array {
        $progress = self::progressThrough(LightningSkills::gameLevels(), $userId);
        if (self::maySkipLevels($userId)) {
            foreach ($progress['levels'] as &$level) {
                $level['open'] = true;
            }
            unset($level);
        }
        return $progress;
    }

    /**
     * Whether a person may play the levels of the Lightning Skills Game and of Algebra in any order: an account
     * in sixth grade or above (ALGEBRA_SKIP_FROM_GRADE), a teacher and an admin, who may skip what they already know.
     */
    public static function maySkipLevels(int $userId): bool {
        require_once __DIR__ . '/UserManagement.php';
        require_once __DIR__ . '/ClassManagement.php';
        $user = UserManagement::findById($userId);
        return $user !== null && (UserManagement::gradeOf($user) >= self::ALGEBRA_SKIP_FROM_GRADE || !empty($user['is_admin']) || ClassManagement::isTeacher($userId));
    }

    /**
     * How many rounds a person has finished, ever: of a course ($course, an AlgebraCourses key), or with
     * $course null of lightning arithmetic itself (the Lightning Skills Game and practice). 0 before migration 006.
     */
    public static function roundsFinished(int $userId, ?string $course = null): int {
        if ($course === null) {
            return self::trophyCounts($userId)['lightning_rounds'];
        }
        try {
            $st = self::pdo()->prepare('SELECT COUNT(*) FROM lightning_rounds WHERE user_id = ? AND skills LIKE ?');
            $st->execute([$userId, addcslashes(AlgebraCourses::prefix($course), '_%') . '%']);
            return (int)$st->fetchColumn();
        } catch (\Throwable $e) {
            return 0;                       // the table is not there yet
        }
    }

    /** From this grade up, a student may play the levels of Algebra and of the Lightning Skills Game in any order (maySkipLevels()). */
    public const ALGEBRA_SKIP_FROM_GRADE = 6;

    /**
     * Whether every level of a course is open to a person from the start: always in a course that is so for
     * everyone (Algebra II), and in Algebra for an account in sixth grade or above, a teacher and an admin,
     * who may skip what they already know. In First Grade Lightning levels open in order for everyone.
     */
    public static function courseAllOpenFor(int $userId, string $course): bool {
        if (AlgebraCourses::allOpen($course)) {
            return true;
        }
        if ($course !== 'algebra') {
            // A grade's own Lightning opens in order, except for an account whose grade is "Teacher".
            require_once __DIR__ . '/UserManagement.php';
            return UserManagement::isTeacherGrade(UserManagement::findById($userId));
        }
        return self::maySkipLevels($userId);
    }

    /**
     * How far a person is in an algebra course (AlgebraCourses): the same as
     * gameProgress(), over the course's levels. Where every level is open to
     * them from the start (courseAllOpenFor()) every level is 'open', and
     * 'current' is only the first one not done yet.
     */
    public static function algebraProgress(int $userId, string $course = AlgebraCourses::DEFAULT_COURSE): array {
        $progress = self::progressThrough(AlgebraCourses::levels($course), $userId);
        if (self::courseAllOpenFor($userId, $course)) {
            foreach ($progress['levels'] as &$level) {
                $level['open'] = true;
            }
            unset($level);
        }
        return $progress;
    }

    /**
     * How far a person is in one curriculum of the Puzzle Game: the same as
     * gameProgress(), over PuzzleGameSkills::levels($curriculum). The 'amc'
     * curriculum is in stages, which open differently (AmcSkills::applyStages()).
     */
    public static function puzzleGameProgress(int $userId, string $curriculum = PuzzleGameSkills::DEFAULT_CURRICULUM): array {
        $progress = self::progressThrough(PuzzleGameSkills::levels($curriculum), $userId);
        if (PuzzleGameSkills::isAllOpen($curriculum)) {
            return AmcSkills::applyStages($progress);
        }
        if (self::maySkipLevels($userId)) {        // sixth grade and up, teachers, admins: any level of any set
            foreach ($progress['levels'] as &$level) {
                $level['open'] = true;
            }
            unset($level);
        }
        return $progress;
    }

    /** gameProgress() for any list of levels (skill keys, level 1 first). */
    private static function progressThrough(array $levelSkills, int $userId): array {
        $rounds = [];
        if (self::isAvailable()) {
            $st = self::pdo()->prepare('SELECT skills, COUNT(*) AS n FROM lightning_rounds WHERE user_id = ? AND skill_count = 1 GROUP BY skills');
            $st->execute([$userId]);
            $rounds = array_map('intval', array_column($st->fetchAll(), 'n', 'skills'));
        }
        $bests = self::personalBests($userId);
        $progress = ['current' => 0, 'done' => 0, 'levels' => []];
        foreach ($levelSkills as $i => $skill) {
            // A level that is in two sets of the Puzzle Game under two keys is one level: a round of either counts for both.
            $count = 0;
            $best = null;
            foreach (PuzzleGameSkills::sameLevelAs($skill) as $key) {
                $count += $rounds[$key] ?? 0;
                $best = isset($bests[$key]) && ($best === null || $bests[$key] < $best) ? $bests[$key] : $best;
            }
            $done = $count > 0;
            $progress['levels'][] = ['level' => $i + 1, 'skill' => $skill, 'done' => $done, 'open' => $done, 'rounds' => $count, 'best_ms' => $best];
            $progress['done'] += (int)$done;
            if (!$done && $progress['current'] === 0) {
                $progress['current'] = $i + 1;
            }
        }
        if ($progress['current'] === 0) {
            $progress['current'] = count($progress['levels']) + 1;
        } else {
            $progress['levels'][$progress['current'] - 1]['open'] = true;
        }
        // The levels of a team competition they are in are open to them while it runs.
        require_once __DIR__ . '/TeamContestManagement.php';
        $inContest = array_flip(TeamContestManagement::openSkillsFor($userId));
        if ($inContest !== []) {
            foreach ($progress['levels'] as $i => $level) {
                if (isset($inContest[$level['skill']])) {
                    $progress['levels'][$i]['open'] = true;
                }
            }
        }
        return $progress;
    }

    // ---- one person's history -------------------------------------------------

    /**
     * A person's rounds, newest first, every one ever played (a reset of the
     * boards does not hide them).
     * @return array<int,array{id:int,skills:string,time_ms:int,wrong_count:int,created_at:string}>
     */
    public static function history(int $userId, int $limit = 100): array {
        if (!self::isAvailable()) {
            return [];
        }
        $st = self::pdo()->prepare(
            'SELECT id, skills, time_ms, wrong_count, created_at FROM lightning_rounds
             WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT ' . max(1, $limit)
        );
        $st->execute([$userId]);
        $rows = $st->fetchAll();
        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
            $row['time_ms'] = (int)$row['time_ms'];
            $row['wrong_count'] = (int)$row['wrong_count'];
        }
        unset($row);
        return $rows;
    }

    /**
     * The rounds finished most recently, newest first, in every game: across the whole site ($classId null,
     * for admins) or by the people whose class $classId is (for its teachers). With $studentsOnly the rounds of
     * parents and teachers are left out. The pages check who is asking.
     * @return array<int,array{user_id:int,first_name:string,last_name:string,class_name:string,skills:string,time_ms:int,wrong_count:int,created_at:string}>
     */
    public static function recentActivity(?int $classId = null, int $limit = 100, bool $studentsOnly = false): array {
        if (!self::isAvailable()) {
            return [];
        }
        require_once __DIR__ . '/ClassManagement.php';
        $classes = ClassManagement::isAvailable();
        if ($classId !== null && !$classes) {
            return [];
        }
        $st = self::pdo()->prepare(
            'SELECT r.user_id, u.first_name, u.last_name, ' . ($classes ? "COALESCE(c.name, '')" : "''") . ' AS class_name, r.skills, r.time_ms, r.wrong_count, r.created_at
             FROM lightning_rounds r JOIN users u ON u.id = r.user_id'
            . ($classes ? ' LEFT JOIN class_members m ON m.user_id = r.user_id LEFT JOIN classes c ON c.id = m.class_id' : '')
            . ' WHERE 1 = 1' . ($classId !== null ? ' AND m.class_id = ?' : '')
            . ($studentsOnly ? ClassManagement::studentsOnlySql('r.user_id') : '')
            . ' ORDER BY r.created_at DESC, r.id DESC LIMIT ' . max(1, min(500, $limit))
        );
        $st->execute($classId !== null ? [$classId] : []);
        $rows = $st->fetchAll();
        foreach ($rows as &$row) {
            $row['user_id'] = (int)$row['user_id'];
            $row['time_ms'] = (int)$row['time_ms'];
            $row['wrong_count'] = (int)$row['wrong_count'];
        }
        unset($row);
        return $rows;
    }

    /** When a person last finished a round of anything ('Y-m-d H:i:s'), or null if they never have. */
    public static function lastRoundAt(int $userId): ?string {
        if (!self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare('SELECT MAX(created_at) FROM lightning_rounds WHERE user_id = ?');
        $st->execute([$userId]);
        $at = $st->fetchColumn();
        return $at === false || $at === null ? null : (string)$at;
    }

    /**
     * What a person has done altogether, for their history page.
     * @return array{rounds:int,clean:int,sets:array<int,array{skills:string,rounds:int,best_ms:int,latest_ms:int}>}
     *         sets: one per set of skills played, most played first
     */
    public static function summaryOf(int $userId): array {
        $summary = ['rounds' => 0, 'clean' => 0, 'sets' => []];
        if (!self::isAvailable()) {
            return $summary;
        }
        $st = self::pdo()->prepare(
            'SELECT r.skills, COUNT(*) AS rounds, MIN(r.time_ms) AS best_ms, SUM(r.wrong_count = 0) AS clean,
                    (SELECT l.time_ms FROM lightning_rounds l WHERE l.user_id = r.user_id AND l.skills = r.skills
                      ORDER BY l.created_at DESC, l.id DESC LIMIT 1) AS latest_ms
             FROM lightning_rounds r WHERE r.user_id = ? GROUP BY r.user_id, r.skills ORDER BY rounds DESC, r.skills'
        );
        $st->execute([$userId]);
        foreach ($st->fetchAll() as $row) {
            $summary['rounds'] += (int)$row['rounds'];
            $summary['clean'] += (int)$row['clean'];
            $summary['sets'][] = [
                'skills' => (string)$row['skills'], 'rounds' => (int)$row['rounds'],
                'best_ms' => (int)$row['best_ms'], 'latest_ms' => (int)$row['latest_ms'],
            ];
        }
        return $summary;
    }

    /**
     * The numbers lightning trophies watch for one person (every lightning round ever,
     * whatever has been reset since; algebra's and the Puzzle Game's rounds are not lightning rounds). All zero before migration 006.
     * @return array{lightning_rounds:int,lightning_clean:int,lightning_quick:int,lightning_very_quick:int,lightning_all_quick:int}
     */
    public static function trophyCounts(int $userId): array {
        $zero = ['lightning_rounds' => 0, 'lightning_clean' => 0, 'lightning_quick' => 0, 'lightning_very_quick' => 0, 'lightning_all_quick' => 0];
        // Rounds of the courses and of the Puzzle Game are filed in the same table, and are not lightning rounds.
        $notLightning = [...array_values(AlgebraCourses::prefixes()), PuzzleGameSkills::PREFIX, AmcSkills::PREFIX, FirstGradePuzzles::PREFIX, SixthGradePuzzles::PREFIX, SecondGradePuzzles::PREFIX, ThirdGradePuzzles::PREFIX, BcCalcPuzzles::PREFIX, GeometryPuzzles::PREFIX, HardAlgebra2Puzzles::PREFIX];
        try {
            $st = self::pdo()->prepare(
                'SELECT COUNT(*) AS lightning_rounds,
                        COALESCE(SUM(wrong_count = 0), 0) AS lightning_clean,
                        COALESCE(SUM(time_ms < ' . self::QUICK_MS . '), 0) AS lightning_quick,
                        COALESCE(SUM(time_ms < ' . self::VERY_QUICK_MS . '), 0) AS lightning_very_quick,
                        COALESCE(SUM(is_all = 1 AND time_ms < ' . self::ALL_SKILLS_QUICK_MS . '), 0) AS lightning_all_quick
                 FROM lightning_rounds WHERE user_id = ?' . str_repeat(' AND skills NOT LIKE ?', count($notLightning))
            );
            $st->execute([$userId, ...array_map(static fn(string $prefix): string => addcslashes($prefix, '_%') . '%', $notLightning)]);
            $row = $st->fetch();
        } catch (\Throwable $e) {
            return $zero;                   // the table is not there yet
        }
        return $row ? array_map('intval', array_intersect_key($row, $zero)) + $zero : $zero;
    }

    /** A level's best time beaten by at least this much is a "comeback" (the Comeback Kid trophy). */
    public const COMEBACK_MS = 10000;
    /** "Early Bird": a level finished from this hour up to (not including) the second, by the site's clock. */
    public const EARLY_HOURS = [5, 8];

    /**
     * The numbers the Lightning Skills Game's trophies watch for one person.
     * A "level" here is what it is everywhere in the game: a round of just
     * one skill, wherever it was played. Every round ever counts (a reset of
     * the boards takes no trophy progress away), except the two about places
     * on the level boards, which are as the boards stand now.
     *
     *   game_levels            different levels finished          (game_levels_of: how many there are)
     *   game_level_0|1|2       ... of the Beginning / Medium / Hard ones   (each with its _of)
     *   game_cat_{category}    ... of one category's              (each with its _of)
     *   game_clean_levels      different levels finished at least once with no wrong answer
     *   game_fast_levels       different levels finished at least once in under VERY_QUICK_MS
     *   game_hard_fast         ... of those, the Hard ones
     *   game_bests             times a level's own best was beaten
     *   game_comebacks         ... by COMEBACK_MS or more
     *   game_streak            the longest run of days in a row with a level finished (the site's time zone)
     *   game_early             levels finished in EARLY_HOURS
     *   game_podiums           level boards (of their class) on which they are in the top three now
     *   game_firsts            level boards (of their class) on which they are first now
     *
     * With the table missing, everything is 0 but the _of totals.
     * @return array<string,int>
     */
    public static function gameTrophyCounts(int $userId): array {
        $counts = ['game_levels' => 0, 'game_levels_of' => count(LightningSkills::SKILLS)];
        foreach (array_keys(LightningSkills::LEVELS) as $difficulty) {
            $counts['game_level_' . $difficulty] = 0;
            $counts['game_level_' . $difficulty . '_of'] = 0;
        }
        foreach (array_keys(LightningSkills::CATEGORIES) as $category) {
            $counts['game_cat_' . $category] = 0;
            $counts['game_cat_' . $category . '_of'] = 0;
        }
        foreach (LightningSkills::SKILLS as $skill) {
            $counts['game_level_' . $skill['level'] . '_of']++;
            $counts['game_cat_' . $skill['category'] . '_of']++;
        }
        $counts += ['game_clean_levels' => 0, 'game_fast_levels' => 0, 'game_hard_fast' => 0, 'game_bests' => 0, 'game_comebacks' => 0,
                    'game_streak' => 0, 'game_early' => 0, 'game_podiums' => 0, 'game_firsts' => 0];
        try {
            $st = self::pdo()->prepare(
                'SELECT skills, time_ms, wrong_count, UNIX_TIMESTAMP(created_at) AS played FROM lightning_rounds
                 WHERE user_id = ? AND skill_count = 1 ORDER BY id'
            );
            $st->execute([$userId]);
            $rounds = $st->fetchAll();
            $standings = self::pdo()->query(
                'SELECT skills, user_id, MIN(time_ms) AS best FROM lightning_rounds WHERE skill_count = 1' . self::sinceResetSql()
                . ClassManagement::scopeSql('user_id', $userId) . ' GROUP BY skills, user_id'
            )->fetchAll();
        } catch (\Throwable $e) {
            return $counts;                 // the table is not there yet
        }

        $best = [];         // skill => best time so far
        $clean = [];
        $fast = [];
        $days = [];         // 'Y-m-d' => true
        foreach ($rounds as $round) {
            $key = (string)$round['skills'];
            if (!isset(LightningSkills::SKILLS[$key])) {
                continue;                   // a skill that is no more
            }
            $time = (int)$round['time_ms'];
            if (isset($best[$key]) && $time < $best[$key]) {
                $counts['game_bests']++;
                $counts['game_comebacks'] += (int)($best[$key] - $time >= self::COMEBACK_MS);
            }
            $best[$key] = min($best[$key] ?? $time, $time);
            if ((int)$round['wrong_count'] === 0) {
                $clean[$key] = true;
            }
            if ($time < self::VERY_QUICK_MS) {
                $fast[$key] = true;
            }
            $played = (int)$round['played'];
            $days[date('Y-m-d', $played)] = true;
            $hour = (int)date('G', $played);
            $counts['game_early'] += (int)($hour >= self::EARLY_HOURS[0] && $hour < self::EARLY_HOURS[1]);
        }
        foreach (array_keys($best) as $key) {
            $counts['game_levels']++;
            $counts['game_level_' . LightningSkills::SKILLS[$key]['level']]++;
            $counts['game_cat_' . LightningSkills::SKILLS[$key]['category']]++;
        }
        $counts['game_clean_levels'] = count($clean);
        $counts['game_fast_levels'] = count($fast);
        $counts['game_hard_fast'] = count(array_filter(array_keys($fast), static fn(string $key): bool => LightningSkills::SKILLS[$key]['level'] === 2));

        // The longest run of days in a row.
        $run = 0;
        $previous = null;
        ksort($days);
        foreach (array_keys($days) as $day) {
            $run = $previous !== null && date('Y-m-d', strtotime($previous . ' +1 day')) === $day ? $run + 1 : 1;
            $counts['game_streak'] = max($counts['game_streak'], $run);
            $previous = $day;
        }

        // Places on the level boards as they stand: a place is one more than the number of people who are faster.
        $mine = [];
        foreach ($standings as $row) {
            if ((int)$row['user_id'] === $userId && isset(LightningSkills::SKILLS[(string)$row['skills']])) {
                $mine[(string)$row['skills']] = (int)$row['best'];
            }
        }
        $faster = array_fill_keys(array_keys($mine), 0);
        foreach ($standings as $row) {
            $key = (string)$row['skills'];
            if (isset($mine[$key]) && (int)$row['best'] < $mine[$key]) {
                $faster[$key]++;
            }
        }
        foreach ($faster as $ahead) {
            $counts['game_podiums'] += (int)($ahead < 3);
            $counts['game_firsts'] += (int)($ahead === 0);
        }
        return $counts;
    }

    /**
     * The numbers the algebra courses' trophies watch for one person: for
     * Algebra, different levels finished (algebra_levels, of algebra_levels_of),
     * and the same for each unit (algebra_unit_{unit}, with its _of); for
     * Algebra II the same under algebra2_, and for First Grade Lightning under lightning1_. Every round ever counts.
     * With the table missing, everything is 0 but the _of totals.
     * @return array<string,int>
     */
    public static function algebraTrophyCounts(int $userId): array {
        $counts = [];
        foreach (array_keys(AlgebraCourses::COURSES) as $course) {
            $counts[$course . '_levels'] = 0;
            $counts[$course . '_levels_of'] = count(AlgebraCourses::skills($course));
            foreach (array_keys(AlgebraCourses::units($course)) as $unit) {
                $counts[$course . '_unit_' . $unit] = 0;
                $counts[$course . '_unit_' . $unit . '_of'] = 0;
            }
            foreach (AlgebraCourses::skills($course) as $skill) {
                $counts[$course . '_unit_' . $skill['unit'] . '_of']++;
            }
        }
        try {
            $prefixes = array_values(AlgebraCourses::prefixes());
            $st = self::pdo()->prepare('SELECT DISTINCT skills FROM lightning_rounds WHERE user_id = ? AND skill_count = 1 AND (' . implode(' OR ', array_fill(0, count($prefixes), 'skills LIKE ?')) . ')');
            $st->execute([$userId, ...array_map(static fn(string $prefix): string => addcslashes($prefix, '_%') . '%', $prefixes)]);
            $done = $st->fetchAll(PDO::FETCH_COLUMN);
        } catch (\Throwable $e) {
            return $counts;                 // the table is not there yet
        }
        foreach ($done as $key) {
            $course = AlgebraCourses::of((string)$key);
            if ($course !== null) {
                $counts[$course . '_levels']++;
                $counts[$course . '_unit_' . AlgebraCourses::info((string)$key)['unit']]++;
            }
        }
        return $counts;
    }

    /**
     * The numbers the Puzzle Game's trophies watch for one person. For the
     * grade 4 curriculum: different levels finished (pzgame_levels, of
     * pzgame_levels_of), and how many of them were once finished with no
     * wrong answer (pzgame_clean_levels). For the AMC 8–10 curriculum:
     * levels finished (amc_levels, of amc_levels_of), and the same for each
     * stage (amc_stage_{n}, with its _of). For the first grade curriculum:
     * levels finished (pzgame1_levels, of pzgame1_levels_of). Every round ever counts.
     * All 0 but the totals with the table missing.
     * @return array<string,int>
     */
    public static function puzzleGameTrophyCounts(int $userId): array {
        $counts = ['pzgame_levels' => 0, 'pzgame_levels_of' => count(PuzzleGameSkills::SKILLS), 'pzgame_clean_levels' => 0,
                   'amc_levels' => 0, 'amc_levels_of' => count(AmcSkills::SKILLS),
                   'pzgame1_levels' => 0, 'pzgame1_levels_of' => count(FirstGradePuzzles::SKILLS),
                   'pzgame6_levels' => 0, 'pzgame6_levels_of' => count(SixthGradePuzzles::SKILLS),
                   'pzgame2_levels' => 0, 'pzgame2_levels_of' => count(SecondGradePuzzles::SKILLS),
                   'pzgame3_levels' => 0, 'pzgame3_levels_of' => count(ThirdGradePuzzles::SKILLS)];
        foreach (array_keys(AmcSkills::STAGES) as $stage) {
            $counts['amc_stage_' . $stage] = 0;
            $counts['amc_stage_' . $stage . '_of'] = count(array_filter(AmcSkills::SKILLS, static fn(array $s): bool => $s['stage'] === $stage));
        }
        try {
            $st = self::pdo()->prepare('SELECT skills, MIN(wrong_count) AS fewest FROM lightning_rounds WHERE user_id = ? AND skill_count = 1 AND (skills LIKE ? OR skills LIKE ? OR skills LIKE ? OR skills LIKE ? OR skills LIKE ? OR skills LIKE ?) GROUP BY skills');
            $st->execute([$userId, addcslashes(PuzzleGameSkills::PREFIX, '_%') . '%', addcslashes(AmcSkills::PREFIX, '_%') . '%', addcslashes(FirstGradePuzzles::PREFIX, '_%') . '%', addcslashes(SixthGradePuzzles::PREFIX, '_%') . '%', addcslashes(SecondGradePuzzles::PREFIX, '_%') . '%', addcslashes(ThirdGradePuzzles::PREFIX, '_%') . '%']);
            $done = $st->fetchAll();
        } catch (\Throwable $e) {
            return $counts;                 // the table is not there yet
        }
        // A level that is in two sets under two keys is finished in both when it is finished in either.
        $byKey = array_column($done, null, 'skills');
        foreach ($done as $row) {
            foreach (PuzzleGameSkills::sameLevelAs((string)$row['skills']) as $twin) {
                if (!isset($byKey[$twin])) {
                    $byKey[$twin] = ['skills' => $twin, 'fewest' => $row['fewest']];
                } else {
                    $byKey[$twin]['fewest'] = min((int)$byKey[$twin]['fewest'], (int)$row['fewest']);
                }
            }
        }
        foreach ($byKey as $row) {
            $key = (string)$row['skills'];
            if (isset(PuzzleGameSkills::SKILLS[$key])) {
                $counts['pzgame_levels']++;
                $counts['pzgame_clean_levels'] += (int)((int)$row['fewest'] === 0);
            } elseif (AmcSkills::isSkill($key)) {
                $counts['amc_levels']++;
                $counts['amc_stage_' . AmcSkills::SKILLS[$key]['stage']]++;
            } elseif (FirstGradePuzzles::isSkill($key)) {
                $counts['pzgame1_levels']++;
            } elseif (SixthGradePuzzles::isSkill($key)) {
                $counts['pzgame6_levels']++;
            } elseif (SecondGradePuzzles::isSkill($key)) {
                $counts['pzgame2_levels']++;
            } elseif (ThirdGradePuzzles::isSkill($key)) {
                $counts['pzgame3_levels']++;
            }
        }
        return $counts;
    }

    // ---- admin ----------------------------------------------------------------

    public static function findRound(int $id): ?array {
        if (!self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare('SELECT * FROM lightning_rounds WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Take one time away for good (a time that was not honestly set). Admins only. */
    public static function deleteRound(?UserContext $ctx, int $id): void {
        if (!$ctx || !$ctx->admin) {
            throw new RuntimeException('Admins only');
        }
        $round = self::findRound($id);
        if ($round === null) {
            throw new InvalidArgumentException('That time is not there any more.');
        }
        $st = self::pdo()->prepare('DELETE FROM lightning_rounds WHERE id = ?');
        $st->execute([$id]);
        self::log($ctx, 'lightning.delete_round', [
            'round_id' => $id, 'user_id' => (int)$round['user_id'], 'skills' => (string)$round['skills'], 'time_ms' => (int)$round['time_ms'],
        ]);
    }

    /**
     * Empty every lightning board to start again. Admins only. Nothing is
     * deleted: from now on the boards show only rounds played after this
     * moment. Trophies and each person's history stay.
     */
    public static function resetTimes(?UserContext $ctx): void {
        if (!$ctx || !$ctx->admin) {
            throw new RuntimeException('Admins only');
        }
        // The database's own clock, the one lightning_rounds.created_at is stamped with.
        $now = (string)self::pdo()->query('SELECT NOW()')->fetchColumn();
        Settings::set(self::RESET_SETTING, $now);
        self::log($ctx, 'lightning.reset_times', ['at' => $now]);
    }
}
