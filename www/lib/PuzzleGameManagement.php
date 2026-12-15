<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/PuzzleGameSkills.php';
require_once __DIR__ . '/LightningManagement.php';

/**
 * The Puzzle Game: playing a level.
 *
 * A level is finished by solving PuzzleGameSkills::goalFor() puzzles (five; three on the hardest stages) of its
 * kind. Each puzzle gets PuzzleGameSkills::TRIES tries; after the last wrong
 * one its answer is shown and another puzzle takes its place, so it is
 * always ROUND_GOAL right answers that end the level. The time is the
 * SERVER's clock from start to finish plus a penalty for every wrong
 * answer: FIRST_MISS_PENALTY_MS for the first one at a puzzle, and
 * WRONG_PENALTY_MS for each one after it at the same puzzle.
 *
 * Unlike a lightning round, every answer is sent here to be checked
 * (answer()): the browser never holds an answer, not even hashed, and is
 * given one only when the tries are used up. The round under way lives in
 * the session ($store). A finished level is saved by
 * LightningManagement::recordRound() in lightning_rounds, under the level's
 * key, so its boards, bests and progress are LightningManagement's
 * (board(), puzzleGameProgress()). There is no SQL here.
 *
 * A guest ($ctx null, nobody signed in) may play any level; nothing is saved.
 *
 * The game has a curriculum per stretch of grades (PuzzleGameSkills::CURRICULA).
 * A student plays their own grade's; a teacher or an admin may open any
 * (curriculaFor()). A puzzle with 'choices' (an AMC mixed set) is answered
 * by its letter and gets one try, not three.
 */
final class PuzzleGameManagement {

    /** Added to a level's time for a wrong answer at a puzzle already missed once. */
    public const WRONG_PENALTY_MS = 60000;
    /** Added for the first wrong answer at a puzzle (never more than the curriculum's own penalty). */
    public const FIRST_MISS_PENALTY_MS = 20000;
    /** A level started longer ago than this can no longer be finished. */
    public const ROUND_EXPIRES_SECONDS = 7200;
    /** Nobody solves five puzzles faster than this; a quicker finish is refused. */
    public const FASTEST_BELIEVABLE_MS = 5000;
    /** Puzzles one round will hand out before it gives up (someone missing every one). */
    public const MAX_PUZZLES = 30;

    /** Session key (in the store handed to start()/answer()) for the round under way. One at a time. */
    private const STORE_KEY = 'puzzle_game_round';

    /**
     * The curricula a person may open, their own first: a student their grade's
     * (PuzzleGameSkills::curriculaForGrade(): one, or for sixth grade and up
     * also the Pre-AMC8 Puzzles), or only their class's when it has been given one; a teacher (of a class, or an account whose grade is "Teacher"), an admin and a guest ($user null) all of them. "Their
     * own" is the curriculum their class has been given
     * (ClassManagement::curriculumOf, set on the class's edit page), and
     * failing that the one for the grade on their account.
     * @param ?array $user a users row
     * @return string[] curriculum ids
     */
    public static function curriculaFor(?array $user): array {
        require_once __DIR__ . '/UserManagement.php';
        require_once __DIR__ . '/ClassManagement.php';
        $all = array_keys(PuzzleGameSkills::CURRICULA);
        if ($user === null) {
            return $all;
        }
        $byGrade = PuzzleGameSkills::curriculumForGrade(UserManagement::gradeOf($user));
        $userId = (int)$user['id'];
        if (empty($user['is_admin']) && !ClassManagement::isTeacher($userId) && !UserManagement::isTeacherGrade($user)) {
            // A student: the one their class has been given, else the one for the grade on their account.
            $ofClass = ClassManagement::curriculumOf(ClassManagement::classIdOf($userId));
            $own = PuzzleGameSkills::isCurriculum($ofClass) ? [$ofClass] : PuzzleGameSkills::curriculaForGrade(UserManagement::gradeOf($user));
            // The one a teacher of their class has given them (the student's page) comes first, and the others stay.
            $given = UserManagement::defaultsOf($user)['puzzles'];
            if (PuzzleGameSkills::isCurriculum($given)) {
                array_unshift($own, $given);
            }
            // And any set a level of a team competition they are in belongs to, while it runs.
            require_once __DIR__ . '/TeamContestManagement.php';
            return array_values(array_unique(array_merge($own, TeamContestManagement::openCurriculaFor($userId))));
        }
        // A teacher or an admin: any of them, starting with the one of the class they are looking at
        // (the class whose address they are on), when that class has been given one.
        $signedIn = UserContext::getLoggedInUserContext();
        $ofClass = $signedIn !== null && $signedIn->id === $userId
            ? ClassManagement::curriculumOf(ClassManagement::viewingClassId())
            : ClassManagement::curriculumOf(ClassManagement::classIdOf($userId));
        $own = PuzzleGameSkills::isCurriculum($ofClass) ? $ofClass : $byGrade;
        return array_values(array_unique(array_merge([$own], $all)));
    }

    /** What a wrong answer adds to the time of a level: WRONG_PENALTY_MS, unless its curriculum sets its own (first grade: nothing). */
    public static function penaltyMsFor(string $skill): int {
        return PuzzleGameSkills::penaltyMsIn((string)PuzzleGameSkills::curriculumOf($skill), self::WRONG_PENALTY_MS);
    }

    /** What the first wrong answer at a puzzle adds: FIRST_MISS_PENALTY_MS, or the level's usual penalty if that is less. */
    public static function firstPenaltyMsFor(string $skill): int {
        return min(self::FIRST_MISS_PENALTY_MS, self::penaltyMsFor($skill));
    }

    /** What the browser is told about the puzzle now showing: its words, its drawing and its choices if it has them, and how many tries it gets. Never its answer. */
    private static function shown(array $puzzle): array {
        return ['prompt' => $puzzle['prompt'], 'tries' => (int)($puzzle['tries'] ?? PuzzleGameSkills::TRIES)]
             + (isset($puzzle['choices']) ? ['choices' => array_values($puzzle['choices'])] : [])
             + (isset($puzzle['choice_figures']) ? ['choice_figures' => array_values($puzzle['choice_figures'])] : [])   // SVGs made by FirstGradeFigures
             + (isset($puzzle['figure']) ? ['figure' => (string)$puzzle['figure']] : [])
             + (!empty($puzzle['exact']) ? ['exact' => true] : [])
             // an answer typed as mathematics: the keys to offer for the signs a keyboard lacks, and what to say when it cannot be read
             + (isset($puzzle['expect']) ? ['keys' => array_values($puzzle['keys'] ?? []), 'hint' => (string)($puzzle['hint'] ?? '')] : []);          // a chart, read off exactly: not "a sketch"          // an SVG made by AmcFigures
    }

    /**
     * Start a level, and remember it in $store (the session). A new round replaces one under way.
     * @param ?UserContext $ctx null for a guest; someone signed in must have reached the level
     * @return array{token:string,skill:string,prompt:string,choices?:string[],right:int,goal:int,tries:int}
     * @throws InvalidArgumentException when it cannot be played (the message says why)
     */
    public static function start(?UserContext $ctx, string $skill, array &$store, ?float $now = null): array {
        if (!PuzzleGameSkills::isSkill($skill)) {
            throw new InvalidArgumentException('There is no level by that name.');
        }
        $curriculum = (string)PuzzleGameSkills::curriculumOf($skill);
        if ($ctx !== null) {
            require_once __DIR__ . '/UserManagement.php';
            if (!in_array($curriculum, self::curriculaFor(UserManagement::findById($ctx->id)), true)) {
                throw new InvalidArgumentException('That level is not part of your grade\'s puzzles.');
            }
            if (!LightningManagement::puzzleGameProgress($ctx->id, $curriculum)['levels'][PuzzleGameSkills::levelOf($skill) - 1]['open']) {
                throw new InvalidArgumentException('That level is not open yet.');
            }
        }
        $seen = [];
        $round = [
            'token' => bin2hex(random_bytes(16)),
            'user_id' => $ctx->id ?? 0,
            'skill' => $skill,
            'started' => $now ?? microtime(true),
            'right' => 0,           // puzzles solved
            'wrong' => 0,           // wrong answers in all
            'penalty_ms' => 0,      // what they have added to the time
            'tries' => 0,           // wrong answers at the puzzle now showing
            'dealt' => 1,
            'puzzle' => PuzzleGameSkills::unseenPuzzle($skill, $seen),
            'seen' => $seen,
        ];
        $store[self::STORE_KEY] = $round;
        return ['token' => $round['token'], 'skill' => $skill] + self::shown($round['puzzle']) + ['right' => 0, 'goal' => PuzzleGameSkills::goalFor($skill)];
    }

    /**
     * Check an answer to the puzzle now showing. 'status' says what happened:
     *   'unread' what was typed is not a number (or not one of the choices): nothing counted, try again
     *   'wrong'  not it: a penalty ('added_ms'), and 'tries_left' more tries at the same puzzle
     *   'out'    not it, and that was the last try: 'answer' is the answer, and 'prompt' (with 'choices' and 'tries',
     *            as start() gives them) the puzzle that takes its place
     *   'right'  solved: 'prompt' (and so on) is the next puzzle
     *   'done'   solved, and that was the last one needed: the level is over, with the keys of 'result' below
     * Always there: 'right' (solved so far), 'wrong' (wrong answers so far) and 'penalty_ms' (what they have added).
     * When done, 'result' is what the level came to: skills, time_ms, elapsed_ms, wrong, guest, and
     * what LightningManagement::recordRound() gives (saved, is_best, previous_best_ms, place, trophies, round_id).
     *
     * @throws InvalidArgumentException when the round cannot go on (the message says why)
     */
    public static function answer(?UserContext $ctx, string $token, string $given, array &$store, ?float $now = null): array {
        $now = $now ?? microtime(true);
        $round = $store[self::STORE_KEY] ?? null;
        if (!is_array($round) || !hash_equals((string)$round['token'], $token) || (int)$round['user_id'] !== ($ctx->id ?? 0)) {
            throw new InvalidArgumentException('That level is not under way any more. Start it again.');
        }
        if ($now - (float)$round['started'] > self::ROUND_EXPIRES_SECONDS) {
            unset($store[self::STORE_KEY]);
            throw new InvalidArgumentException('That level was started too long ago. Start it again.');
        }
        $skill = (string)$round['skill'];
        $state = static fn(array $r): array => ['right' => (int)$r['right'], 'wrong' => (int)$r['wrong'], 'penalty_ms' => (int)($r['penalty_ms'] ?? 0)];

        $tries = (int)($round['puzzle']['tries'] ?? PuzzleGameSkills::TRIES);
        if (PuzzleGameSkills::read($round['puzzle'], $given) === '') {
            return ['status' => 'unread'] + $state($round);
        }

        if (!PuzzleGameSkills::isRight($round['puzzle'], $given)) {
            // The first miss at a puzzle costs less than the ones after it.
            $added = (int)$round['tries'] === 0 ? self::firstPenaltyMsFor($skill) : self::penaltyMsFor($skill);
            $round['penalty_ms'] = (int)($round['penalty_ms'] ?? 0) + $added;
            $round['wrong']++;
            $round['tries']++;
            if ($round['tries'] < $tries) {
                $store[self::STORE_KEY] = $round;
                return ['status' => 'wrong', 'tries_left' => $tries - $round['tries'], 'added_ms' => $added] + $state($round);
            }
            // Out of tries: show the answer, and put another puzzle in its place.
            $answer = (string)$round['puzzle']['show'];
            if ($round['dealt'] >= self::MAX_PUZZLES) {
                unset($store[self::STORE_KEY]);
                throw new InvalidArgumentException('The answer was ' . $answer . '. That is a lot of puzzles for one go. Have a look at what to know, and start the level again.');
            }
            $round['tries'] = 0;
            $round['dealt']++;
            $round['puzzle'] = PuzzleGameSkills::unseenPuzzle($skill, $round['seen']);
            $store[self::STORE_KEY] = $round;
            return ['status' => 'out', 'answer' => $answer, 'added_ms' => $added] + self::shown($round['puzzle']) + $state($round);
        }

        $round['right']++;
        if ($round['right'] < PuzzleGameSkills::goalFor($skill)) {
            $round['tries'] = 0;
            $round['dealt']++;
            $round['puzzle'] = PuzzleGameSkills::unseenPuzzle($skill, $round['seen']);
            $store[self::STORE_KEY] = $round;
            return ['status' => 'right'] + self::shown($round['puzzle']) + $state($round);
        }

        // The last one needed.
        $elapsedMs = (int)round(($now - (float)$round['started']) * 1000);
        unset($store[self::STORE_KEY]);         // a level is finished once
        if ($elapsedMs < self::FASTEST_BELIEVABLE_MS) {
            throw new InvalidArgumentException('That was too fast to be true, so it does not count.');
        }
        $wrong = (int)$round['wrong'];
        $penaltyMs = (int)($round['penalty_ms'] ?? 0);
        $timeMs = $elapsedMs + $penaltyMs;
        $result = [
            'skills' => $skill, 'time_ms' => $timeMs, 'elapsed_ms' => $elapsedMs, 'wrong' => $wrong, 'penalty_ms' => $penaltyMs, 'guest' => $ctx === null,
            'saved' => false, 'round_id' => 0, 'is_best' => false, 'previous_best_ms' => null, 'place' => null, 'trophies' => [],
        ];
        if ($ctx !== null) {
            $result = LightningManagement::recordRound($ctx, $skill, $timeMs, $wrong) + $result;
        }
        return ['status' => 'done', 'result' => $result] + $state($round);
    }
}
