<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/ApplicationUI.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/AlgebraSkills.php';
require_once __DIR__ . '/AlgebraLessons.php';
require_once __DIR__ . '/AlgebraCourses.php';
require_once __DIR__ . '/LightningManagement.php';
require_once __DIR__ . '/LightningUI.php';
require_once __DIR__ . '/LightningWorksheet.php';

/**
 * The pages of the algebra courses (AlgebraCourses: Algebra at /algebra/ and
 * Algebra II at /algebra2/), as HTML fragments (SitePages puts them inside a
 * site's chrome or the main site's). A page is told its course, or works it
 * out from the level it is about. A course is a game of levels like the Lightning
 * Skills Game and is played in the same box, by the same lightning.js, against
 * the same two endpoints; lightning_finish_eval.php sends resultHtml() back
 * when the round was an algebra level. $basePath is the site's base path, for
 * building links. A guest (nobody signed in, $userId 0) may play any level
 * and read any lesson; nothing of theirs is saved.
 */
final class AlgebraUI {

    private static function h($s): string {
        return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** "Levels | Leaderboard", under the heading of every algebra page. */
    private static function navHtml(string $basePath, string $current, string $course): string {
        $links = [
            'levels' => ['Levels', SiteResolver::algebraUrl($basePath, 0, $course)],
            'leaderboard' => ['Leaderboard', SiteResolver::algebraLevelsUrl($basePath, 0, $course)],
        ];
        $html = '<nav class="lb-tabs" aria-label="' . self::h(AlgebraCourses::name($course)) . '">';
        foreach ($links as $key => [$label, $url]) {
            $html .= '<a href="' . self::h($url) . '"' . ($key === $current ? ' aria-current="page"' : '') . '>' . $label . '</a>';
        }
        return $html . '</nav>';
    }

    private static function guestNoticeHtml(string $basePath, string $course, int $level = 0): string {
        return '<p class="notice">You are playing without signing in, so your times are not saved. '
             . '<a href="/login.php?next=' . self::h(urlencode(SiteResolver::algebraUrl($basePath, $level, $course))) . '">Sign in</a>'
             . ' to keep your times and get on the leaderboard.</p>';
    }

    private static function title(string $skill): string {
        return self::h(AlgebraCourses::info($skill)['title']);
    }

    /** "Unit 3: Two-step equations" */
    private static function unitHeading(string $course, string $unit): string {
        return 'Unit ' . AlgebraCourses::unitNumber($course, $unit) . ': ' . self::h(AlgebraCourses::units($course)[$unit]);
    }

    /**
     * A line under a course's levels that leads to the other course, and under
     * the algebra courses one more each to Hard Algebra II and Honors Geometry
     * (sets of the Puzzle Game), for whoever may open them: 7th grade and up,
     * teachers, admins and guests.
     */
    private static function otherCourseHtml(string $basePath, string $course, int $userId = 0): string {
        if ($course === 'lightning1') {
            return '<p class="small">Ready for more? <a href="' . self::h(SiteResolver::algebraUrl($basePath, 0, 'lightning2')) . '">Go on to Second Grade Lightning</a>.</p>';
        }
        if ($course === 'lightning2') {
            return '<p class="small">Ready for more? <a href="' . self::h(SiteResolver::algebraUrl($basePath, 0, 'lightning3')) . '">Go on to Third Grade Lightning</a>.</p>';
        }
        if ($course === 'lightning3') {
            return '<p class="small">Ready for more? <a href="' . self::h(SiteResolver::lightningGameUrl($basePath)) . '">Go on to the Lightning Skills Game</a>.</p>';
        }
        require_once __DIR__ . '/PuzzleGameManagement.php';
        $viewer = $userId > 0 ? UserManagement::findById($userId) : null;
        $geometry = $userId > 0 && $viewer === null ? [] : PuzzleGameManagement::curriculaFor($viewer);
        $geometryHtml = in_array('geo', $geometry, true)
            ? '<p class="small">Geometry next? <a href="' . self::h(SiteResolver::puzzleGameUrl($basePath, 0, 'geo')) . '">Go to ' . self::h(PuzzleGameSkills::CURRICULA['geo']['title']) . '</a>.</p>'
            : '';
        if (in_array('ha2', $geometry, true)) {
            $geometryHtml = '<p class="small">Placing out of Algebra II? <a href="' . self::h(SiteResolver::puzzleGameUrl($basePath, 0, 'ha2')) . '">Go to ' . self::h(PuzzleGameSkills::CURRICULA['ha2']['title']) . '</a>.</p>' . $geometryHtml;
        }
        return ($course === 'algebra2'
            ? '<p class="small">Want the basics first, from your first x to the quadratic formula? <a href="' . self::h(SiteResolver::algebraUrl($basePath)) . '">Go to Algebra</a>.</p>'
            : '<p class="small">Ready for more? <a href="' . self::h(SiteResolver::algebraUrl($basePath, 0, 'algebra2')) . '">Go on to Algebra II</a>.</p>') . $geometryHtml;
    }

    // ---- the game ---------------------------------------------------------------

    /**
     * A course. Without $level: where the person is, and every level under its
     * unit with their best time and a way in (in Algebra, levels not reached
     * yet are shut). With $level: that level, ready to play, if it is open to them.
     */
    public static function gameHtml(string $basePath, int $userId, int $level = 0, string $course = AlgebraCourses::DEFAULT_COURSE): string {
        $guest = $userId <= 0;
        $name = AlgebraCourses::name($course);
        $allOpen = $guest ? AlgebraCourses::allOpen($course) : LightningManagement::courseAllOpenFor($userId, $course);
        if ($guest) {
            // Every level is open to a guest.
            $levels = [];
            foreach (AlgebraCourses::levels($course) as $i => $key) {
                $levels[] = ['level' => $i + 1, 'skill' => $key, 'done' => false, 'open' => true, 'rounds' => 0, 'best_ms' => null];
            }
            $progress = ['current' => 1, 'done' => 0, 'levels' => $levels];
        } else {
            $progress = LightningManagement::algebraProgress($userId, $course);
            $levels = $progress['levels'];
        }
        $total = count($levels);
        $notice = '';
        if ($level > 0) {
            if ($level <= $total && $levels[$level - 1]['open']) {
                return self::levelHtml($basePath, $levels[$level - 1], $total, $guest, $course, $allOpen);
            }
            $notice = $level > $total ? '<p class="notice">There is no level ' . $level . '.</p>'
                : '<p class="notice">Level ' . $level . ' opens when you have finished level ' . $progress['current'] . '.</p>';
        }

        $html = '<h1>' . self::h($name) . '</h1>' . ($guest ? self::guestNoticeHtml($basePath, $course) : self::navHtml($basePath, 'levels', $course) . SiteUI::sectionsHtml($basePath, $course) . LightningUI::notSavedYetHtml()) . $notice
              . '<p>' . $total . ' levels, ' . self::h(AlgebraCourses::COURSES[$course]['about']) . '. Each level is ' . AlgebraCourses::roundLength($course) . ' problems against the clock.'
              . ($allOpen ? ' Every level is open: start at the beginning, or play any level you like.'
                    : ($guest ? ' Start at the beginning, or play any level you like.' : ' Finish a level to open the next one.')) . '</p>'
              . self::otherCourseHtml($basePath, $course, $userId);
        if ($progress['current'] > $total) {
            $html .= '<div class="lt-level-card"><p class="lt-level-number">All ' . $total . ' levels done!</p>'
                   . '<h2>You finished ' . self::h($name) . '.</h2><p>Go back to any level below to beat your time.</p></div>';
        } else {
            $now = $levels[$progress['current'] - 1];
            if (!$allOpen && $progress['done'] >= $progress['current']) {      // levels done beyond this one: it was added after they passed here
                $html .= '<p class="notice">New levels have been added. Level ' . $now['level'] . ' is the first one you have not done; the levels you already finished are still open below.</p>';
            }
            $html .= '<div class="lt-level-card"><p class="lt-level-number">Level ' . $now['level'] . ' of ' . $total
                   . ' · ' . self::unitHeading($course, AlgebraCourses::info($now['skill'])['unit']) . '</p>'
                   . '<h2>' . self::title($now['skill']) . '</h2>'
                   . '<p class="lt-start-row"><a class="big-button" href="' . self::h(SiteResolver::algebraUrl($basePath, $now['level'], $course)) . '">'
                   . ($progress['done'] === 0 ? 'Start ' . self::h($name) : 'Play level ' . $now['level']) . '</a>'
                   . '<a class="big-button plain" href="' . self::h(SiteResolver::algebraLearnUrl($basePath, $now['skill'])) . '">Learn this skill</a>'
                   . '</p></div>';
        }

        foreach (AlgebraCourses::byUnit($course) as $unit => $unitLevels) {
            $html .= '<h2>' . self::unitHeading($course, $unit) . '</h2>'
                   . '<div class="lt-table-wrap"><table class="lt-table alg-levels"><thead><tr><th>Level</th><th>Skill</th><th>Best time</th><th></th></tr></thead><tbody>';
            foreach ($unitLevels as $number => $key) {
                $l = $levels[$number - 1];
                $play = SiteResolver::algebraUrl($basePath, $number, $course);
                $html .= '<tr' . ($l['open'] ? '' : ' class="alg-shut"') . '><td>' . $number . '</td><td>' . self::title($key) . '</td><td>'
                       . ($l['best_ms'] !== null ? '<b>' . LightningUI::timeLabel($l['best_ms']) . '</b>'
                            : ($l['done'] ? '<span class="small">none since the boards were emptied</span>' : ''))
                       . '</td><td>'
                       . ($l['open'] ? '<a href="' . self::h($play) . '">' . ($l['done'] ? 'Play again' : 'Play') . '</a>' : '<span class="small">Not open yet</span>')
                       . '</td></tr>';
            }
            $html .= '</tbody></table></div>';
        }
        return $html;
    }

    /** One level, ready to play: what to know, and Start. $level is a row of algebraProgress()['levels']. */
    private static function levelHtml(string $basePath, array $level, int $total, bool $guest, string $course, bool $allOpen = false): string {
        $key = $level['skill'];
        $skill = AlgebraCourses::info($key);
        $learn = SiteResolver::algebraLearnUrl($basePath, $key);
        $penalty = intdiv(AlgebraCourses::penaltyMs($course), 1000);
        return '<h1>Level ' . $level['level'] . ': ' . self::h($skill['title']) . '</h1>' . ($guest ? '' : self::navHtml($basePath, '', $course))
             . LightningUI::roundOpenHtml($basePath, 'algebra', AlgebraCourses::penaltyMs($course))
             . '<form class="lt-pick" data-lt-pick>' . ($guest ? self::guestNoticeHtml($basePath, $course, $level['level']) : LightningUI::notSavedYetHtml())
             . '<p class="lt-level-number">Level ' . $level['level'] . ' of ' . $total . ' · ' . self::unitHeading($course, $skill['unit'])
             . ($level['best_ms'] !== null ? ' · Your best: <b>' . LightningUI::timeLabel($level['best_ms']) . '</b>' : '') . '</p>'
             . '<div class="lt-trick"><h2>What to know</h2><p>' . self::h($skill['trick']) . '</p></div>'
             . '<p>' . AlgebraCourses::roundLength($course) . ' problems, as fast as you can.' . ($penalty > 0 ? ' Every wrong answer adds ' . $penalty . ' seconds.' : ' If you get one wrong, just try again.')
             . ($level['done'] || $guest || $allOpen ? '' : ' Finish them all to open the next level.') . '</p>'
             // What lightning.js reads on the practice page, here fixed to this level's one skill.
             . '<div hidden><ul><li><input type="checkbox" name="skills[]" value="' . self::h($key) . '" checked>'
             . '<span class="lt-skill-name">' . self::h($skill['title']) . '</span></li></ul>'
             . '<p data-lt-chosen></p><a data-lt-learn hidden href="#"></a><button type="button" data-lt-clear hidden></button></div>'
             . '<p class="lt-start-row"><button type="submit" class="big-button">Start</button>'
             . '<a class="big-button plain" href="' . self::h($learn) . '">Learn this skill first</a>'
             . ($guest ? '' : '<a class="big-button plain" href="' . self::h(SiteResolver::algebraWorksheetUrl($basePath, $key)) . '">Print a worksheet</a>')
             . '<a class="big-button plain" href="' . self::h(SiteResolver::algebraUrl($basePath, 0, $course)) . '">All levels</a></p>'
             . '<p class="lt-error" data-lt-pick-error role="alert"></p></form>'
             . LightningUI::roundCloseHtml();
    }

    /**
     * What a finished level came to, with "Repeat level" and "Next level: ...".
     * Put into the page by lightning.js.
     * @param array $result from LightningManagement::finishRound(), of an algebra level
     */
    public static function resultHtml(string $basePath, array $result, int $userId): string {
        $key = (string)$result['skills'];
        $course = (string)AlgebraCourses::of($key);
        $number = AlgebraCourses::levelOf($key);
        $levels = AlgebraCourses::levels($course);
        $wrong = (int)$result['wrong'];
        $html = '<p class="lt-result-label">Level ' . $number . ': ' . self::title($key) . '</p>'
              . '<p class="lt-result-time">' . LightningUI::timeLabel((int)$result['time_ms']) . '</p>'
              . '<p>' . ($wrong === 0
                    ? 'No wrong answers!'
                    : (AlgebraCourses::penaltyMs($course) > 0
                        ? 'That includes ' . ($wrong === 1 ? '1 wrong answer' : $wrong . ' wrong answers') . ': +' . intdiv($wrong * AlgebraCourses::penaltyMs($course), 1000) . ' seconds.'
                        : ($wrong === 1 ? '1 wrong answer' : $wrong . ' wrong answers') . ' on the way.')) . '</p>';
        $guest = !empty($result['guest']);
        $nextOpen = false;
        if ($guest) {
            $html .= self::guestNoticeHtml($basePath, $course, $number);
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
            $html .= LightningUI::placeHtml($result);
            $nextOpen = $number < count($levels) && LightningManagement::algebraProgress($userId, $course)['levels'][$number]['open'];
        }
        if ($number === count($levels)) {
            $html .= '<p class="lt-best">That was the last level' . ($guest || empty($result['saved']) ? '!' : '. You finished ' . self::h(AlgebraCourses::name($course)) . '!') . '</p>';
        }
        $next = $nextOpen
            ? '<a class="big-button" href="' . self::h(SiteResolver::algebraUrl($basePath, $number + 1, $course)) . '">Next level: ' . self::title($levels[$number]) . '</a>'
            : '';
        return $html . '<p class="lt-start-row">' . $next
             . '<button type="button" class="big-button' . ($next !== '' ? ' plain' : '') . '" data-lt-again>Repeat level</button>'
             . '<a class="big-button plain" href="' . self::h(SiteResolver::algebraUrl($basePath, 0, $course)) . '">All levels</a></p>';
    }

    // ---- learning a level ---------------------------------------------------------

    /** The page that teaches one level: what to know, and worked examples. */
    public static function learnHtml(string $basePath, string $skill, int $userId = 0, string $course = AlgebraCourses::DEFAULT_COURSE): string {
        if (!AlgebraCourses::isSkill($skill)) {
            return self::noSuchLevelHtml($basePath, $course);
        }
        $course = (string)AlgebraCourses::of($skill);
        $about = AlgebraCourses::info($skill);
        $level = AlgebraCourses::levelOf($skill);
        $html = '<h1>' . self::h($about['title']) . '</h1>' . ($userId > 0 ? self::navHtml($basePath, '', $course) : '')
              . '<p class="lt-level-number">' . self::h(AlgebraCourses::name($course)) . ' · Level ' . $level . ' · ' . self::unitHeading($course, $about['unit']) . '</p>'
              . '<section class="lt-lesson"><div class="lt-trick"><h2>What to know</h2><p>' . self::h($about['trick']) . '</p></div>';
        foreach (AlgebraCourses::examplesFor($skill) as $n => $example) {
            $html .= '<h3>Example ' . ($n + 1) . ': ' . self::h($example['question']) . '</h3><div class="lt-example">';
            foreach ($example['steps'] as $step) {
                $html .= '<p>' . self::h($step) . '</p>';
            }
            $html .= '<p class="lt-example-answer">' . self::h($example['answer']) . '</p></div>';
        }
        // A level still shut would be a dead end, so then the way on is back to the levels.
        $open = $userId <= 0 || LightningManagement::algebraProgress($userId, $course)['levels'][$level - 1]['open'];
        return $html . '</section><p class="lt-start-row">'
             . ($open ? '<a class="big-button" href="' . self::h(SiteResolver::algebraUrl($basePath, $level, $course)) . '">Play this level</a>' : '')
             // The worksheet is made for people with an account (lightning_worksheet_pdf.php), so a guest is not offered it.
             . ($userId > 0 ? '<a class="big-button plain" href="' . self::h(SiteResolver::algebraWorksheetUrl($basePath, $skill)) . '">Print a worksheet</a>' : '')
             . '<a class="big-button' . ($open ? ' plain' : '') . '" href="' . self::h(SiteResolver::algebraUrl($basePath, 0, $course)) . '">All levels</a></p>';
    }

    private static function noSuchLevelHtml(string $basePath, string $course): string {
        return '<h1>' . self::h(AlgebraCourses::name($course)) . '</h1><p class="empty">There is no level by that name.</p>'
             . '<p><a href="' . self::h(SiteResolver::algebraUrl($basePath, 0, $course)) . '">See all the levels</a></p>';
    }

    /** The page before a level's worksheet: how many problems, and whether to add the answers. Any level, reached or not. */
    public static function worksheetFormHtml(string $basePath, string $skill, string $course = AlgebraCourses::DEFAULT_COURSE): string {
        if (!AlgebraCourses::isSkill($skill)) {
            return self::noSuchLevelHtml($basePath, $course);
        }
        $course = (string)AlgebraCourses::of($skill);
        $html = '<h1>Worksheet: ' . self::title($skill) . '</h1>' . self::navHtml($basePath, '', $course)
              . '<p class="lt-level-number">' . self::h(AlgebraCourses::name($course)) . ' · Level ' . AlgebraCourses::levelOf($skill) . ' · ' . self::unitHeading($course, AlgebraCourses::info($skill)['unit']) . '</p>'
              . '<p>A page of practice to print, made new every time, with room to show your work.</p>'
              . '<form class="lt-worksheet-form" method="get" action="/lightning_worksheet_pdf.php" target="_blank">'
              . '<input type="hidden" name="skill" value="' . self::h($skill) . '">'
              . '<p><label>How many problems? <select name="count">';
        $counts = LightningUI::WORKSHEET_COUNTS;
        sort($counts);
        foreach ($counts as $count) {
            $html .= '<option value="' . $count . '"' . ($count === LightningUI::WORKSHEET_COUNTS[0] ? ' selected' : '') . '>' . $count . '</option>';
        }
        return $html . '</select></label></p>'
             . '<p><label><input type="checkbox" name="answers" value="1" checked> Add a page of answers at the end</label></p>'
             . '<p class="lt-start-row"><button type="submit" class="big-button">Make the PDF</button>'
             . '<a class="big-button plain" href="' . self::h(SiteResolver::algebraLearnUrl($basePath, $skill)) . '">Learn this skill</a>'
             . '<a class="big-button plain" href="' . self::h(SiteResolver::algebraUrl($basePath, 0, $course)) . '">All levels</a></p>'
             . '</form>';
    }

    // ---- the boards ---------------------------------------------------------------

    /**
     * The "Algebra Levels" leaderboard: every level with its top three, under
     * its unit; with $level, that level's top ten.
     * $tabsHtml is the row of leaderboard tabs this page sits in (SiteUI).
     */
    public static function boardHtml(string $basePath, int $viewerId, string $tabsHtml = '', int $level = 0, string $course = AlgebraCourses::DEFAULT_COURSE): string {
        $levels = AlgebraCourses::levels($course);
        $html = '<h1>' . self::h(AlgebraCourses::name($course)) . ' Levels</h1>' . $tabsHtml . LightningUI::notSavedYetHtml();

        if ($level >= 1 && $level <= count($levels)) {
            $key = $levels[$level - 1];
            $rows = LightningManagement::board($key, 10);
            $mayPlay = LightningManagement::algebraProgress($viewerId, $course)['levels'][$level - 1]['open'];
            return $html . '<h2>Level ' . $level . ': ' . self::title($key) . '</h2>'
                 . ($rows === [] ? '<p class="empty">Nobody has a time for this level yet. Be the first!</p>' : LightningUI::boardRowsHtml($rows, $basePath, $viewerId, true))
                 . LightningUI::ownStandingHtml($rows, $key, $viewerId)
                 . '<p class="lt-start-row">'
                 . ($mayPlay ? '<a class="big-button" href="' . self::h(SiteResolver::algebraUrl($basePath, $level, $course)) . '">Play this level</a>' : '')
                 . '<a class="big-button plain" href="' . self::h(SiteResolver::algebraLevelsUrl($basePath, 0, $course)) . '">All the levels</a></p>';
        }

        $boards = LightningManagement::boards($levels, 3);
        $html .= '<p class="small">The fastest times for each level of <a href="' . self::h(SiteResolver::algebraUrl($basePath, 0, $course)) . '">' . self::h(AlgebraCourses::name($course)) . '</a>.</p>';
        foreach (AlgebraCourses::byUnit($course) as $unit => $unitLevels) {
            $html .= '<h2>' . self::unitHeading($course, $unit) . '</h2><ul class="lt-skill-boards">';
            foreach ($unitLevels as $number => $key) {
                $url = SiteResolver::algebraLevelsUrl($basePath, $number, $course);
                $html .= '<li><h3><a href="' . self::h($url) . '"><small>Level ' . $number . '</small> ' . self::title($key) . '</a></h3>'
                       . ($boards[$key] === [] ? '<p class="empty">No times yet.</p>'
                            : LightningUI::boardRowsHtml($boards[$key], $basePath, $viewerId, false, 'lt-mini') . '<p class="small"><a href="' . self::h($url) . '">Top ten</a></p>')
                       . '</li>';
            }
            $html .= '</ul>';
        }
        return $html . '<p class="small">A board shows each person\'s best time.'
             . (AlgebraCourses::penaltyMs($course) > 0 ? ' Every wrong answer adds ' . intdiv(AlgebraCourses::penaltyMs($course), 1000) . ' seconds.' : '') . '</p>';
    }
}
