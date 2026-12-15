<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/ApplicationUI.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/PuzzleGameSkills.php';
require_once __DIR__ . '/AmcSkills.php';
require_once __DIR__ . '/AmcLessons.php';
require_once __DIR__ . '/PuzzleGameManagement.php';
require_once __DIR__ . '/UserManagement.php';
require_once __DIR__ . '/ClassManagement.php';
require_once __DIR__ . '/LightningManagement.php';
require_once __DIR__ . '/LightningUI.php';

/**
 * The Puzzle Game's pages, as HTML fragments (SitePages puts them inside a
 * site's chrome or the main site's). A level is played inside
 * [data-puzzle-game] by puzzlegame.js, which sends every answer to
 * puzzlegame_answer_eval.php; that endpoint sends resultHtml() back when the
 * level is finished. $basePath is the site's base path, for building links.
 * A guest (nobody signed in, $userId 0) may play any level; nothing of
 * theirs is saved.
 *
 * The game has a curriculum per stretch of grades (PuzzleGameSkills::CURRICULA).
 * Each page is of one curriculum, $set: the viewer's own grade's unless they
 * ask for another they may open (PuzzleGameManagement::curriculaFor(): a
 * teacher, an admin or a guest). A link names its curriculum (?set=) only
 * when it is not the viewer's own.
 */
final class PuzzleGameUI {

    private static function h($s): string {
        return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** The curricula the viewer may open, their own first. */
    private static function allowed(int $userId): array {
        return PuzzleGameManagement::curriculaFor($userId > 0 ? UserManagement::findById($userId) : null);
    }

    /** The curriculum a page is of: the one asked for if the viewer may open it, else their own. */
    public static function setFor(int $userId, string $asked = ''): string {
        $allowed = self::allowed($userId);
        return in_array($asked, $allowed, true) ? $asked : $allowed[0];
    }

    /** What to put in a link for $set: '' when it is the viewer's own curriculum (the link then needs no ?set=). */
    private static function param(int $userId, string $set): string {
        return $set === self::allowed($userId)[0] ? '' : $set;
    }

    private static function gameUrl(string $basePath, int $userId, string $set, int $level = 0): string {
        return SiteResolver::puzzleGameUrl($basePath, $level, self::param($userId, $set));
    }

    /** "Levels | Leaderboard", under the heading of every Puzzle Game page. */
    private static function navHtml(string $basePath, int $userId, string $set, string $current): string {
        $links = [
            'levels' => ['Levels', self::gameUrl($basePath, $userId, $set)],
            'leaderboard' => ['Leaderboard', SiteResolver::puzzleGameLevelsUrl($basePath, 0, self::param($userId, $set))],
        ];
        $html = '<nav class="lb-tabs" aria-label="Puzzle Game">';
        foreach ($links as $key => [$label, $url]) {
            $html .= '<a href="' . self::h($url) . '"' . ($key === $current ? ' aria-current="page"' : '') . '>' . $label . '</a>';
        }
        return $html . '</nav>';
    }

    /**
     * Whether a teacher or an admin is given buttons to switch curriculum ("Grade 4 puzzles | AMC 8–10").
     * (A guest, who has no grade, always is.) Off for now: everyone starts on their own (their class's, else their grade's; for a teacher, the one of the
     * class whose address they are on), and a teacher or admin can still open another with ?set=amc or ?set=g4.
     */
    public const CURRICULUM_BUTTONS = false;

    /** For someone who may open more than one curriculum: which one this is, and links to the others. '' for a student. */
    private static function curriculumTabsHtml(string $basePath, int $userId, string $set, bool $board = false): string {
        $allowed = self::allowed($userId);
        // A student who has more than one (a sixth grader: their grade's, the bridge, AMC) always gets the buttons.
        // An account whose grade is "Teacher" has asked for every section, so it gets them too.
        $viewer = $userId > 0 ? UserManagement::findById($userId) : null;
        $staff = $viewer !== null && !UserManagement::isTeacherGrade($viewer) && (!empty($viewer['is_admin']) || ClassManagement::isTeacher($userId));
        if (count($allowed) < 2 || ($staff && !self::CURRICULUM_BUTTONS)) {
            return '';
        }
        $html = '<p class="pg-sets">';
        foreach ($allowed as $id) {         // their own first
            $url = $board ? SiteResolver::puzzleGameLevelsUrl($basePath, 0, self::param($userId, $id)) : self::gameUrl($basePath, $userId, $id);
            $html .= '<a href="' . self::h($url) . '"' . ($id === $set ? ' aria-current="page"' : '') . '>' . self::h(PuzzleGameSkills::CURRICULA[$id]['title']) . '</a>';
        }
        return $html . '</p>';
    }

    private static function guestNoticeHtml(string $basePath, string $set, int $level = 0): string {
        return '<p class="notice">You are playing without signing in, so your times are not saved. '
             . '<a href="/login.php?next=' . self::h(urlencode(self::gameUrl($basePath, 0, $set, $level))) . '">Sign in</a>'
             . ' to keep your times and get on the leaderboard.</p>';
    }

    /** Whether a level has a page that teaches it: the AMC 8–10 levels and the BC Calculus review's do. */
    private static function hasLesson(string $skill): bool {
        return AmcLessons::hasLesson($skill) || (BcCalcPuzzles::isSkill($skill) && isset(BcCalcPuzzles::LESSONS[$skill]))
            || (GeometryPuzzles::isSkill($skill) && isset(GeometryLessons::LESSONS[$skill])) || HardAlgebra2Puzzles::hasLesson($skill);
    }

    private static function examplesFor(string $skill): array {
        return BcCalcPuzzles::isSkill($skill) ? BcCalcPuzzles::examplesFor($skill) : (GeometryPuzzles::isSkill($skill) ? GeometryPuzzles::examplesFor($skill) : (HardAlgebra2Puzzles::isSkill($skill) ? HardAlgebra2Puzzles::examplesFor($skill) : AmcLessons::examplesFor($skill)));
    }

    /** "Unit 2: Polar coordinates" for a level of a curriculum whose levels are in units (the BC Calculus review); '' otherwise. */
    private static function unitHeading(string $skill): string {
        if (isset(PuzzleGameSkills::SKILLS[$skill])) {
            // The 4th–6th Grade Puzzles: a level for each skill, and then the multi-skill levels in three sections.
            return MixedSkillsPuzzles::isSkill($skill) ? self::h(MixedSkillsPuzzles::sectionHeading($skill)) : 'One skill at a time';
        }
        $unit = PuzzleGameSkills::info($skill)['unit'] ?? null;
        $units = BcCalcPuzzles::isSkill($skill) ? BcCalcPuzzles::UNITS : (GeometryPuzzles::isSkill($skill) ? GeometryPuzzles::UNITS : (HardAlgebra2Puzzles::isSkill($skill) ? HardAlgebra2Puzzles::UNITS : null));
        return $unit === null || $units === null ? '' : 'Unit ' . ((int)array_search($unit, array_keys($units), true) + 1) . ': ' . self::h($units[$unit]);
    }

    private static function title(string $skill): string {
        return self::h(PuzzleGameSkills::info($skill)['title'] ?? '');
    }

    /** "1 minute", "20 seconds". */
    private static function span(int $ms): string {
        $minutes = intdiv($ms, 60000);
        $seconds = intdiv($ms % 60000, 1000);
        return implode(' ', array_filter([$minutes > 0 ? $minutes . ($minutes === 1 ? ' minute' : ' minutes') : '', $seconds > 0 || $minutes === 0 ? $seconds . ' seconds' : '']));
    }

    /** What wrong answers cost in a curriculum, as a sentence; '' when they cost nothing. $oneTry: a puzzle answered by choosing, which gets one try. */
    private static function penaltyWords(string $set, bool $oneTry = false): string {
        $full = PuzzleGameSkills::penaltyMsIn($set, PuzzleGameManagement::WRONG_PENALTY_MS);
        $first = min(PuzzleGameManagement::FIRST_MISS_PENALTY_MS, $full);
        if ($full <= 0) {
            return '';
        }
        return $first === $full || $oneTry ? 'Every wrong answer adds ' . self::span($first) . '.'
            : 'The first wrong answer at a puzzle adds ' . self::span($first) . ', and each one after it ' . self::span($full) . '.';
    }

    /** "Solve 5 puzzles. You get 3 tries at each one, and every wrong answer adds 1 minute..." For a mixed set: one try, five choices. For a curriculum with rules of its own (first grade), those. */
    private static function rulesHtml(bool $mixed = false, int $goal = PuzzleGameSkills::ROUND_GOAL, string $set = PuzzleGameSkills::DEFAULT_CURRICULUM): string {
        $own = PuzzleGameSkills::CURRICULA[$set];
        if (isset($own['penalty_ms']) || isset($own['tries'])) {
            $tries = $own['tries'] ?? PuzzleGameSkills::TRIES;
            $words = self::penaltyWords($set);
            return 'Solve ' . ($own['goal'] ?? $goal) . ' puzzles against the clock. You get ' . $tries . ' tries at each one.'
                 . ($words !== '' ? ' ' . $words : '')
                 . ' After ' . $tries . ' wrong answers you are shown the answer and get a different puzzle instead.';
        }
        if ($mixed) {
            return 'Solve ' . $goal . ' problems against the clock. Each has five answers to choose from, and you get one try: a wrong answer adds '
                 . self::span(PuzzleGameManagement::FIRST_MISS_PENALTY_MS) . ', shows you the right one, and gives you a different problem instead.';
        }
        return 'Solve ' . $goal . ' puzzles against the clock. You get ' . PuzzleGameSkills::TRIES
             . ' tries at each one. ' . self::penaltyWords($set) . ' After '
             . PuzzleGameSkills::TRIES . ' wrong answers you are shown the answer and get a different puzzle instead.';
    }

    /** The viewer's progress in a curriculum; for a guest, every level open and nothing done. */
    private static function progress(int $userId, string $set): array {
        if ($userId > 0) {
            return LightningManagement::puzzleGameProgress($userId, $set);
        }
        $levels = [];
        foreach (PuzzleGameSkills::levels($set) as $i => $key) {
            $levels[] = ['level' => $i + 1, 'skill' => $key, 'done' => false, 'open' => true, 'rounds' => 0, 'best_ms' => null];
        }
        return ['current' => 1, 'done' => 0, 'levels' => $levels];
    }

    // ---- the game ---------------------------------------------------------------

    /**
     * The Puzzle Game, for the curriculum $asked (or the viewer's own).
     * Without $level: where the person is, and every level with their best
     * time and a way in (levels not reached yet are shut). With $level: that
     * level, ready to play, if they have reached it.
     */
    public static function gameHtml(string $basePath, int $userId, int $level = 0, string $asked = ''): string {
        $guest = $userId <= 0;
        $set = self::setFor($userId, $asked);
        $curriculum = PuzzleGameSkills::CURRICULA[$set];
        $staged = $set === 'amc';
        $allOpen = PuzzleGameSkills::isAllOpen($set) || ($userId > 0 && LightningManagement::maySkipLevels($userId));
        $progress = self::progress($userId, $set);
        $levels = $progress['levels'];
        $total = count($levels);
        $notice = '';
        if ($level > 0) {
            if ($level <= $total && $levels[$level - 1]['open']) {
                return self::levelHtml($basePath, $userId, $set, $levels[$level - 1], $total);
            }
            $notice = $level > $total ? '<p class="notice">There is no level ' . $level . '.</p>'
                : '<p class="notice">Level ' . $level . ' is not open yet. ' . ($staged
                    ? 'Its stage opens when you pass the mixed set of the stage before it.'
                    : 'It opens when you have finished level ' . $progress['current'] . '.') . '</p>';
        }

        $html = '<h1>Puzzle Game</h1>' . ($guest ? self::guestNoticeHtml($basePath, $set) : self::navHtml($basePath, $userId, $set, 'levels') . LightningUI::notSavedYetHtml())
              . self::curriculumTabsHtml($basePath, $userId, $set) . $notice
              . '<p><b>' . self::h($curriculum['title']) . '.</b> ' . self::h($curriculum['about']) . ' ' . $total . ' levels. ' . self::rulesHtml(false, PuzzleGameSkills::ROUND_GOAL, $set) . '</p>'
              . ($staged
                    ? '<p>The levels come in stages, from the easiest questions on the tests to the hardest. Every level is open: work through them in order, or go straight to what you want to practice. Each stage ends with a mixed set, with five answers to choose from like the real test.</p>'
                    : '<p>' . ($guest || $allOpen ? 'Start at the beginning, or play any level you like.' : 'Finish a level to open the next one.') . '</p>');
        if ($progress['current'] > $total) {
            $html .= '<div class="lt-level-card"><p class="lt-level-number">All ' . $total . ' levels done!</p>'
                   . '<h2>You finished ' . self::h($curriculum['title']) . '.</h2><p>Go back to any level below to beat your time.</p></div>';
        } else {
            $now = $levels[$progress['current'] - 1];
            if (!$allOpen && $progress['done'] >= $progress['current']) {      // levels done beyond this one: it was added after they passed here
                $html .= '<p class="notice">New levels have been added. Level ' . $now['level'] . ' is the first one you have not done; the levels you already finished are still open below.</p>';
            }
            $html .= '<div class="lt-level-card"><p class="lt-level-number">Level ' . $now['level'] . ' of ' . $total
                   . ($staged ? ' · Stage ' . AmcSkills::SKILLS[$now['skill']]['stage'] . ': ' . self::h(AmcSkills::STAGES[AmcSkills::SKILLS[$now['skill']]['stage']][0]) : '') . '</p>'
                   . '<h2>' . self::title($now['skill']) . '</h2>'
                   . '<p class="lt-start-row"><a class="big-button" href="' . self::h(self::gameUrl($basePath, $userId, $set, $now['level'])) . '">'
                   . ($progress['done'] === 0 ? 'Start' : 'Play level ' . $now['level']) . '</a>'
                   . (self::hasLesson($now['skill']) ? '<a class="big-button plain" href="' . self::h(SiteResolver::puzzleGameLearnUrl($basePath, $now['skill'])) . '">Learn this skill</a>' : '')
                   . '</p></div>';
        }

        // The levels: one table, or for a curriculum in stages one table per stage.
        $groups = [];
        foreach ($levels as $l) {
            $groups[$staged ? AmcSkills::SKILLS[$l['skill']]['stage'] : self::unitHeading($l['skill'])][] = $l;
        }
        foreach ($groups as $stage => $rows) {
            $html .= $staged
                ? '<h2>Stage ' . $stage . ': ' . self::h(AmcSkills::STAGES[$stage][0]) . ' <small class="pg-pitch">' . self::h(AmcSkills::STAGES[$stage][1]) . '</small></h2>'
                : '<h2>' . ($stage !== '' ? $stage : 'All levels') . '</h2>';
            $html .= '<div class="lt-table-wrap"><table class="lt-table alg-levels"><thead><tr><th>Level</th><th>' . ($staged ? 'Skill' : 'Kind of puzzle') . '</th><th>Best time</th><th></th></tr></thead><tbody>';
            foreach ($rows as $l) {
                $mixed = $staged && !empty(AmcSkills::SKILLS[$l['skill']]['mixed']);
                $html .= '<tr class="' . ($l['open'] ? '' : 'alg-shut') . ($mixed ? ' pg-mixed' : '') . '"><td>' . $l['level'] . '</td><td>' . self::title($l['skill'])
                       . ($staged && !$mixed ? ' <span class="small">' . self::h(AmcSkills::CATEGORIES[AmcSkills::SKILLS[$l['skill']]['cat']]) . '</span>' : '') . '</td><td>'
                       . ($l['best_ms'] !== null ? '<b>' . LightningUI::timeLabel($l['best_ms']) . '</b>'
                            : ($l['done'] ? '<span class="small">none since the boards were emptied</span>' : ''))
                       . '</td><td>'
                       . ($l['open'] ? '<a href="' . self::h(self::gameUrl($basePath, $userId, $set, $l['level'])) . '">' . ($l['done'] ? 'Play again' : 'Play') . '</a>' : '<span class="small">Not open yet</span>')
                       . '</td></tr>';
            }
            $html .= '</tbody></table></div>';
        }
        return $html;
    }

    /** One level, ready to play: what to know, the rules, and Start. $level is a row of puzzleGameProgress()['levels']. */
    private static function levelHtml(string $basePath, int $userId, string $set, array $level, int $total): string {
        $guest = $userId <= 0;
        $key = $level['skill'];
        $skill = PuzzleGameSkills::info($key);
        $mixed = !empty($skill['mixed']);
        $learn = self::hasLesson($key) ? SiteResolver::puzzleGameLearnUrl($basePath, $key) : '';
        $all = self::gameUrl($basePath, $userId, $set);
        $young = PuzzleGameSkills::isYoung($set);
        return '<h1>Level ' . $level['level'] . ': ' . self::h($skill['title']) . '</h1>' . ($guest ? '' : self::navHtml($basePath, $userId, $set, ''))
             . '<div class="lt pg' . ($young ? ' pg-young' : '') . '" data-puzzle-game data-start-url="/puzzlegame_start_eval.php" data-answer-url="/puzzlegame_answer_eval.php"'
             . ' data-csrf="' . self::h(csrf_token()) . '" data-base="' . self::h($basePath) . '" data-skill="' . self::h($key) . '"'
             . ' data-penalty="' . intdiv(PuzzleGameManagement::penaltyMsFor($key), 1000) . '" data-goal="' . PuzzleGameSkills::goalFor($key) . '"' . ($young ? ' data-young="1"' : '') . LightningUI::guestAttrs() . '>'
             . '<noscript><p class="notice">The Puzzle Game needs JavaScript to be turned on.</p></noscript>'
             . '<div class="lt-pick" data-pg-intro>' . ($guest ? self::guestNoticeHtml($basePath, $set, $level['level']) : LightningUI::notSavedYetHtml())
             . '<p class="lt-level-number">Level ' . $level['level'] . ' of ' . $total
             . (isset($skill['stage']) ? ' · Stage ' . $skill['stage'] . ': ' . self::h(AmcSkills::STAGES[$skill['stage']][0]) : '')
             . ($level['best_ms'] !== null ? ' · Your best: <b>' . LightningUI::timeLabel($level['best_ms']) . '</b>' : '') . '</p>'
             . '<div class="lt-trick"><h2>What to know</h2><p>' . self::h($skill['trick']) . '</p></div>'
             . '<p>' . self::rulesHtml($mixed, PuzzleGameSkills::goalFor($key), $set)
             . ($level['done'] || $guest || PuzzleGameSkills::isAllOpen($set) || LightningManagement::maySkipLevels($userId) ? '' : ' Finish the level to open the next one.') . '</p>'
             . ($young ? '' : '<p>Have a pencil and paper ready.</p>')
             . '<p class="lt-start-row"><button type="button" class="big-button" data-pg-start>Start</button>'
             . ($learn !== '' ? '<a class="big-button plain" href="' . self::h($learn) . '">Learn this skill first</a>' : '')
             . '<a class="big-button plain" href="' . self::h($all) . '">All levels</a></p>'
             . '<p class="lt-error" data-pg-error role="alert"></p></div>'
             . '<div class="lt-play" data-pg-play hidden>'
             . '<p class="lt-status"><span data-pg-count></span><span class="pg-time"><span class="lt-clock" data-pg-clock>0.0 s</span>'
             // The clock can be put out of sight (puzzlegame.js remembers the choice on this device); the time is still kept, and shown at the end.
             . '<button type="button" class="pg-time-toggle" data-pg-time-toggle aria-pressed="false">Hide the time</button></span></p>'
             . '<form class="lt-card pg-card" data-pg-card autocomplete="off">'
             . '<p class="pg-prompt" data-pg-prompt></p>'
             // read the puzzle aloud, for a child who cannot read it yet: puzzlegame.js shows the button where the browser can speak
             . (PuzzleGameSkills::readsAloud($set) ? '<p class="pg-speak"><button type="button" data-pg-speak hidden aria-label="Read the puzzle to me">🔊 Read it to me</button></p>' : '')
             . '<figure class="pg-figure" data-pg-figure hidden><div data-pg-figure-drawing></div>' . ($young ? '' : '<figcaption data-pg-figure-note>A sketch: not drawn to scale.</figcaption>') . '</figure>'
             . '<p class="lt-answer-row" data-pg-answer-row><input type="text" data-pg-input inputmode="text" autocomplete="off" autocapitalize="off" spellcheck="false" aria-label="Your answer">'
             . '<button type="submit">Answer</button></p>'
             // keys for the signs a keyboard lacks (π, √, θ), on a puzzle answered with typed mathematics: puzzlegame.js fills this in
             . '<div class="pg-keys" data-pg-keys hidden></div>'
             // five answers to choose from, on a mixed set: puzzlegame.js fills this in
             . '<div class="pg-choices" data-pg-choices hidden></div>'
             . '<p class="lt-feedback" data-pg-feedback role="status"></p>'
             . '<p class="lt-start-row pg-next" data-pg-next-row hidden><button type="button" class="big-button" data-pg-next>Next puzzle</button></p>'
             . '</form>'
             . '<p class="lt-quit"><button type="button" data-pg-quit>Stop this level</button></p>'
             . '</div>'
             . '<div class="lt-result" data-pg-result hidden></div>'
             . '</div>' . ApplicationUI::jsScript('/icecream.js') . ApplicationUI::jsScript('/puzzlegame.js');
    }

    /**
     * What a finished level came to, with "Repeat level" and "Next level: ...".
     * Put into the page by puzzlegame.js.
     * @param array $result the 'result' of PuzzleGameManagement::answer() when a level is done
     */
    public static function resultHtml(string $basePath, array $result, int $userId): string {
        $key = (string)$result['skills'];
        $set = (string)PuzzleGameSkills::curriculumOf($key);
        $number = PuzzleGameSkills::levelOf($key);
        $levels = PuzzleGameSkills::levels($set);
        $mixed = !empty(PuzzleGameSkills::info($key)['mixed']);
        $wrong = (int)$result['wrong'];
        $penalty = PuzzleGameManagement::penaltyMsFor($key);
        $added = (int)($result['penalty_ms'] ?? $wrong * $penalty);
        $html = '<p class="lt-result-label">Level ' . $number . ': ' . self::title($key) . '</p>'
              . '<p class="lt-result-time">' . LightningUI::timeLabel((int)$result['time_ms']) . '</p>'
              . '<p>' . ($wrong === 0
                    ? 'No wrong answers!'
                    : ($penalty > 0
                        ? 'That includes ' . ($wrong === 1 ? '1 wrong answer' : $wrong . ' wrong answers') . ': +'
                            . self::span($added) . '.'
                        : ($wrong === 1 ? '1 wrong answer' : $wrong . ' wrong answers') . ' on the way.')) . '</p>';
        $guest = !empty($result['guest']);
        $nextOpen = false;
        if ($guest) {
            $html .= self::guestNoticeHtml($basePath, $set, $number);
            $nextOpen = $number < count($levels);
        } elseif (empty($result['saved'])) {
            $html .= LightningUI::notSavedYetHtml();
        } else {
            $previous = $result['previous_best_ms'];
            if ($previous === null) {
                $html .= '<p class="lt-best">Level ' . $number . ' complete!</p>';
            } elseif (!empty($result['is_best'])) {
                $html .= '<p class="lt-best">A new best! Your old best was ' . LightningUI::timeLabel((int)$previous) . '.</p>';
            } else {
                $html .= '<p>Your best is still ' . LightningUI::timeLabel((int)$previous) . '.</p>';
            }
            $nextOpen = $number < count($levels) && LightningManagement::puzzleGameProgress($userId, $set)['levels'][$number]['open'];
        }
        if ($number === count($levels)) {
            $html .= '<p class="lt-best">That was the last level' . ($guest || empty($result['saved']) ? '!' : '. You finished ' . self::h(PuzzleGameSkills::CURRICULA[$set]['title']) . '!') . '</p>';
        }
        $next = $nextOpen
            ? '<a class="big-button" href="' . self::h(self::gameUrl($basePath, $userId, $set, $number + 1)) . '">Next level: ' . self::title($levels[$number]) . '</a>'
            : '';
        return $html . '<p class="lt-start-row">' . $next
             . '<button type="button" class="big-button' . ($next !== '' ? ' plain' : '') . '" data-pg-again>Repeat level</button>'
             . '<a class="big-button plain" href="' . self::h(self::gameUrl($basePath, $userId, $set)) . '">All levels</a></p>';
    }

    // ---- learning a level ---------------------------------------------------------

    /** The page that teaches one level (the AMC 8–10 levels have one): what to know, and worked examples. */
    public static function learnHtml(string $basePath, string $skill, int $userId = 0): string {
        $about = PuzzleGameSkills::info($skill);
        $set = (string)PuzzleGameSkills::curriculumOf($skill);
        if ($about === null || !self::hasLesson($skill) || !in_array($set, self::allowed($userId), true)) {
            return '<h1>Puzzle Game</h1><p class="empty">There is no lesson by that name.</p>'
                 . '<p><a href="' . self::h(SiteResolver::puzzleGameUrl($basePath)) . '">See all the levels</a></p>';
        }
        $level = PuzzleGameSkills::levelOf($skill);
        $html = '<h1>' . self::h($about['title']) . '</h1>' . ($userId > 0 ? self::navHtml($basePath, $userId, $set, '') : '')
              . '<p class="lt-level-number">Level ' . $level . ' · ' . (isset($about['stage']) ? 'Stage ' . $about['stage'] . ': ' . self::h(AmcSkills::STAGES[$about['stage']][0]) : self::unitHeading($skill)) . '</p>'
              . '<section class="lt-lesson"><div class="lt-trick"><h2>What to know</h2><p>' . self::h($about['trick']) . '</p></div>';
        foreach (self::examplesFor($skill) as $n => $example) {
            $html .= '<h3>Example ' . ($n + 1) . ': ' . self::h($example['question']) . '</h3><div class="lt-example">';
            foreach ($example['steps'] as $step) {
                $html .= '<p>' . self::h($step) . '</p>';
            }
            $html .= '<p class="lt-example-answer">' . self::h($example['answer']) . '</p></div>';
        }
        // A level still shut would be a dead end, so then the way on is back to the levels.
        $open = self::progress($userId, $set)['levels'][$level - 1]['open'];
        return $html . '</section><p class="lt-start-row">'
             . ($open ? '<a class="big-button" href="' . self::h(self::gameUrl($basePath, $userId, $set, $level)) . '">Play this level</a>' : '')
             . '<a class="big-button' . ($open ? ' plain' : '') . '" href="' . self::h(self::gameUrl($basePath, $userId, $set)) . '">All levels</a></p>';
    }

    // ---- the boards ---------------------------------------------------------------

    /**
     * The "Puzzle Levels" leaderboard of one curriculum: every level with its top three; with $level, that level's top ten.
     * $tabsHtml is the row of leaderboard tabs this page sits in (SiteUI).
     */
    public static function boardHtml(string $basePath, int $viewerId, string $tabsHtml = '', int $level = 0, string $asked = ''): string {
        $set = self::setFor($viewerId, $asked);
        $param = self::param($viewerId, $set);
        $levels = PuzzleGameSkills::levels($set);
        $html = '<h1>Puzzle Levels</h1>' . $tabsHtml . LightningUI::notSavedYetHtml() . self::curriculumTabsHtml($basePath, $viewerId, $set, true);

        if ($level >= 1 && $level <= count($levels)) {
            $key = $levels[$level - 1];
            $rows = LightningManagement::board($key, 10);
            $mayPlay = LightningManagement::puzzleGameProgress($viewerId, $set)['levels'][$level - 1]['open'];
            return $html . '<h2>Level ' . $level . ': ' . self::title($key) . '</h2>'
                 . ($rows === [] ? '<p class="empty">Nobody has a time for this level yet. Be the first!</p>' : LightningUI::boardRowsHtml($rows, $basePath, $viewerId, true))
                 . LightningUI::ownStandingHtml($rows, $key, $viewerId)
                 . '<p class="lt-start-row">'
                 . ($mayPlay ? '<a class="big-button" href="' . self::h(self::gameUrl($basePath, $viewerId, $set, $level)) . '">Play this level</a>' : '')
                 . '<a class="big-button plain" href="' . self::h(SiteResolver::puzzleGameLevelsUrl($basePath, 0, $param)) . '">All the levels</a></p>';
        }

        $boards = LightningManagement::boards($levels, 3);
        $html .= '<p class="small">The fastest times for each level of the <a href="' . self::h(self::gameUrl($basePath, $viewerId, $set)) . '">Puzzle Game</a> ('
               . self::h(PuzzleGameSkills::CURRICULA[$set]['title']) . ').</p><ul class="lt-skill-boards">';
        foreach ($levels as $i => $key) {
            $url = SiteResolver::puzzleGameLevelsUrl($basePath, $i + 1, $param);
            $html .= '<li><h3><a href="' . self::h($url) . '"><small>Level ' . ($i + 1) . '</small> ' . self::title($key) . '</a></h3>'
                   . ($boards[$key] === [] ? '<p class="empty">No times yet.</p>'
                        : LightningUI::boardRowsHtml($boards[$key], $basePath, $viewerId, false, 'lt-mini') . '<p class="small"><a href="' . self::h($url) . '">Top ten</a></p>')
                   . '</li>';
        }
        $words = self::penaltyWords($set);
        return $html . '</ul><p class="small">A board shows each person\'s best time.' . ($words !== '' ? ' ' . $words : '') . '</p>';
    }
}
