<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/ApplicationUI.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/Avatars.php';
require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/LightningLessons.php';
require_once __DIR__ . '/LightningManagement.php';

/**
 * The lightning arithmetic pages, as HTML fragments: SitePages puts them
 * inside whichever site is being looked at (or the main site's chrome), and
 * lightning_finish_eval.php sends resultHtml() back to the page a round was
 * played on. $basePath is that site's base path ('' on the main host and on a
 * site's own domain), for building links.
 */
final class LightningUI {

    /** Problem counts offered for a worksheet; the first is the default. */
    public const WORKSHEET_COUNTS = [24, 12, 36, 48];

    private static function h($s): string {
        return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** A time as people read it: "23.4 s", or "1:05.2" from a minute up. lightning.js: timeLabel. */
    public static function timeLabel(int $ms): string {
        $tenths = intdiv(max(0, $ms) + 50, 100);
        $seconds = intdiv($tenths, 10);
        if ($seconds < 60) {
            return $seconds . '.' . ($tenths % 10) . ' s';
        }
        return intdiv($seconds, 60) . ':' . str_pad((string)($seconds % 60), 2, '0', STR_PAD_LEFT) . '.' . ($tenths % 10);
    }

    private static function ordinal(int $n): string {
        $ends = ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'];
        return $n . (($n % 100 >= 11 && $n % 100 <= 13) ? 'th' : $ends[$n % 10]);
    }

    private static function wrongLabel(int $wrong): string {
        return $wrong === 0 ? 'no wrong answers' : ($wrong === 1 ? '1 wrong answer' : $wrong . ' wrong answers');
    }

    /**
     * "Game | Practice | Leaderboard | My history", under the heading of every lightning page.
     * On a level of the game, $learnUrl is given and "Learn this skill" (that
     * level's lesson) takes the place of Practice; '' (a level with no lesson, and the game's own page,
     * whose level card has the link instead): neither is shown.
     */
    private static function navHtml(string $basePath, string $current, ?string $learnUrl = null): string {
        $links = [
            'game' => ['Game', SiteResolver::lightningGameUrl($basePath)],
            'play' => $learnUrl === null ? ['Practice', SiteResolver::lightningUrl($basePath)] : ['Learn this skill', $learnUrl],
            // The Lightning Levels board; the Lightning Practice one (lightningLeaderboardUrl()) is hidden for now, SiteUI::HIDDEN_LINKS.
            'leaderboard' => ['Leaderboard', in_array('lightning', SiteUI::HIDDEN_LINKS, true) ? SiteResolver::lightningLevelsUrl($basePath) : SiteResolver::lightningLeaderboardUrl($basePath)],
            'history' => ['My history', SiteResolver::lightningHistoryUrl($basePath)],
        ];
        if ($learnUrl === '') {
            unset($links['play']);
        }
        $html = '<nav class="lb-tabs" aria-label="Lightning arithmetic">';
        foreach ($links as $key => [$label, $url]) {
            $html .= '<a href="' . self::h($url) . '"' . ($key === $current ? ' aria-current="page"' : '') . '>' . $label . '</a>';
        }
        return $html . '</nav>';
    }

    /** Shown to a guest (nobody signed in) in the game, in place of the links to pages that need an account. */
    private static function guestNoticeHtml(string $basePath, int $level = 0): string {
        return '<p class="notice">You are playing without signing in, so your times are not saved. '
             . '<a href="/login.php?next=' . self::h(urlencode(SiteResolver::lightningGameUrl($basePath, $level))) . '">Sign in</a>'
             . ' to keep your times and get on the leaderboard.</p>';
    }

    public static function notSavedYetHtml(): string {
        return LightningManagement::isAvailable() ? ''
            : '<p class="notice">Times are not being saved yet, so the boards are empty for now. You can still play.</p>';
    }

    // ---- the page a round is played on ----------------------------------------

    /** Where to play a set of skills again: by its group's id when it is one (a short link), else by its skills. */
    private static function playUrl(string $basePath, string $setKey): string {
        $group = LightningSkills::groupOf($setKey);
        return SiteResolver::lightningUrl($basePath, $group !== null ? [$group] : LightningSkills::selection($setKey));
    }

    /** One button of the pick page that chooses a whole group of skills: its name, how many, your best. */
    private static function groupButtonHtml(string $id, array $bests): string {
        $group = LightningSkills::groups()[$id];
        $count = count($group['skills']);
        return '<button type="button" class="lt-group" data-lt-group="' . self::h(implode(',', $group['skills'])) . '"'
             . ' data-title="' . self::h($group['title']) . '"' . ($group['board'] ? ' data-board="' . self::h(LightningSkills::BOARDS[$id]) . '"' : '')
             . ' aria-pressed="false"><b>' . self::h($group['title']) . '</b>'
             . '<small>' . $count . ($count === 1 ? ' skill' : ' skills') . '</small>'
             . (isset($bests[$group['key']]) ? '<span class="lt-skill-best">Best ' . self::timeLabel($bests[$group['key']]) . '</span>' : '')
             . '</button>';
    }

    /**
     * Choose what to play, and play it. lightning.js runs the round inside
     * [data-lightning]. The choice is a level, a category, or particular
     * skills; all of them are ticks in the one list of skills.
     * @param string[] $ticked skills ticked to begin with; none = nothing chosen yet
     */
    public static function playHtml(string $basePath, array $ticked, int $userId): string {
        $ticked = LightningSkills::selection($ticked);
        $bests = LightningManagement::personalBests($userId);
        $penalty = intdiv(LightningManagement::WRONG_PENALTY_MS, 1000);
        $groups = LightningSkills::groups();

        $html = '<h1>Lightning Skills Practice</h1>' . self::navHtml($basePath, 'play') . self::roundOpenHtml($basePath, '');

        // 1. Pick.
        $html .= '<form class="lt-pick" data-lt-pick>'
               . '<p>' . LightningSkills::ROUND_LENGTH . ' problems, as fast as you can. Every wrong answer adds ' . $penalty . ' seconds. '
               . 'Choose Beginning, Medium or Hard, a category, or the skills you want, then press Start.</p>'
               . self::notSavedYetHtml();

        $html .= '<h2>Play for the leaderboard</h2><div class="lt-groups">';
        foreach (array_keys(LightningSkills::BOARDS) as $id) {
            $html .= isset($groups[$id]) ? self::groupButtonHtml($id, $bests) : '';
        }
        $html .= '</div><h2>Practice a category</h2><div class="lt-groups">';
        foreach (array_keys(LightningSkills::CATEGORIES) as $id) {
            // not a category that is exactly a difficulty (the basic facts are Beginning): that has its button above
            $html .= isset($groups[$id]) && LightningSkills::groupOf($groups[$id]['key']) === $id ? self::groupButtonHtml($id, $bests) : '';
        }
        $html .= '</div><h2>Or pick the skills yourself</h2>';
        foreach (LightningSkills::byCategory() as $category => $skills) {
            $html .= '<h3 class="lt-category-title">' . self::h(LightningSkills::CATEGORIES[$category]) . '</h3><ul class="lt-skills">';
            foreach ($skills as $key => $skill) {
                $learn = LightningLessons::hasLesson($key) ? SiteResolver::lightningLearnUrl($basePath, $key) : '';
                $html .= '<li' . ($learn !== '' ? ' data-learn-url="' . self::h($learn) . '"' : '') . '>'
                       . '<label><input type="checkbox" name="skills[]" value="' . self::h($key) . '"' . (in_array($key, $ticked, true) ? ' checked' : '') . '>'
                       . '<span class="lt-skill-name">' . self::h($skill['title']) . '</span>'
                       . '<span class="lt-level lt-level-' . (int)$skill['level'] . '">' . self::h(LightningSkills::LEVELS[$skill['level']]) . '</span></label>'
                       . '<span class="lt-skill-more">'
                       . (isset($bests[$key]) ? '<span class="lt-skill-best">Best ' . self::timeLabel($bests[$key]) . '</span>' : '')
                       . ($learn !== '' ? '<a href="' . self::h($learn) . '">Learn it</a>' : '')
                       . '<a href="' . self::h(SiteResolver::lightningWorksheetUrl($basePath, $key)) . '">Worksheet</a>'
                       . '</span></li>';
            }
            $html .= '</ul>';
        }
        $html .= '<div class="lt-start-bar"><p class="lt-chosen" data-lt-chosen role="status"></p>'
               . '<p class="lt-start-row"><button type="submit" class="big-button">Start</button>'
               . '<a class="big-button plain" data-lt-learn hidden href="#">Learn this trick first</a>'
               . '<button type="button" class="lt-clear" data-lt-clear hidden>Clear</button></p>'
               . '<p class="lt-error" data-lt-pick-error role="alert"></p></div></form>';

        return $html . self::roundCloseHtml();
    }

    /**
     * For the box a round is played in, when nobody is signed in: data-guest and where to sign in (and come back to
     * this page). main.js then asks, every time a round is started, whether to sign in first (loggedOutGate()).
     */
    public static function guestAttrs(): string {
        if (UserContext::getLoggedInUserContext() !== null) {
            return '';
        }
        $here = validate_relative_next_path((string)($_SERVER['REQUEST_URI'] ?? ''));
        return ' data-guest="1" data-login-url="' . self::h('/login.php' . ($here !== '' && $here !== '/' ? '?next=' . urlencode($here) : '')) . '"';
    }

    /** Opens the box lightning.js runs a round in. $mode is '' (practice) or 'game'. Then comes the form [data-lt-pick]. */
    public static function roundOpenHtml(string $basePath, string $mode, int $penaltyMs = LightningManagement::WRONG_PENALTY_MS): string {
        return '<div class="lt" data-lightning data-start-url="/lightning_start_eval.php" data-finish-url="/lightning_finish_eval.php"'
             . ' data-csrf="' . self::h(csrf_token()) . '" data-base="' . self::h($basePath) . '" data-mode="' . self::h($mode) . '"'
             . ' data-penalty="' . intdiv($penaltyMs, 1000) . '"' . self::guestAttrs() . '>'
             . '<noscript><p class="notice">Lightning arithmetic needs JavaScript to be turned on.</p></noscript>';
    }

    /** The rest of that box: where the problems are shown, and where the result goes. */
    public static function roundCloseHtml(): string {
        return '<div class="lt-play" data-lt-play hidden>'
             . '<p class="lt-status"><span data-lt-count></span><span class="lt-clock" data-lt-clock>0.0 s</span></p>'
             . '<form class="lt-card" data-lt-card autocomplete="off">'
             . '<p class="lt-prompt" data-lt-prompt></p>'
             . '<div class="lt-tiles" data-lt-tiles hidden></div>'
             . '<p class="lt-answer-row"><input type="text" data-lt-input inputmode="decimal" autocomplete="off" autocapitalize="off" spellcheck="false" aria-label="Your answer">'
             . '<button type="button" class="lt-root-key" data-lt-root hidden aria-label="Square root sign">√</button>'
             . '<button type="submit">Answer</button></p>'
             . '<p class="lt-feedback" data-lt-feedback role="status"></p>'
             . '</form>'
             . '<p class="lt-quit"><button type="button" data-lt-quit>Stop this round</button></p>'
             . '</div>'
             // the result: resultHtml() or gameResultHtml(), sent by lightning_finish_eval.php
             . '<div class="lt-result" data-lt-result hidden></div>'
             . '</div>' . ApplicationUI::jsScript('/icecream.js') . ApplicationUI::jsScript('/lightning.js');
    }

    /** "My trophies": every trophy there is, the signed-in person's own won ones lit up. Linked from the game's header. */
    public static function trophiesHtml(string $basePath, int $userId): string {
        return '<h1>My trophies</h1>' . self::navHtml($basePath, '', '')
             . '<p>Every trophy there is. The grey ones say what it takes to win them.</p>'
             . SiteUI::trophyShelfHtml(TrophyManagement::shelfFor($userId), 'Trophies')
             . '<p class="lt-start-row"><a class="big-button" href="' . self::h(SiteResolver::lightningGameUrl($basePath)) . '">Back to the game</a></p>';
    }

    // ---- the game: a level per skill ---------------------------------------------

    /**
     * The Lightning Skills Game. Without $level: where the person is, their
     * times for the levels they have done ("My lightning times", each with a
     * way back in), and what is still to come. With $level: that level, ready
     * to play, if they have reached it.
     */
    public static function gameHtml(string $basePath, int $userId, int $level = 0): string {
        if ($userId <= 0) {
            return self::guestGameHtml($basePath, $level);
        }
        $progress = LightningManagement::gameProgress($userId);
        $levels = $progress['levels'];
        $total = count($levels);
        $notice = '';
        if ($level > 0) {
            if ($level <= $total && $levels[$level - 1]['open']) {
                return self::gameLevelHtml($basePath, $levels[$level - 1] + ['skips' => LightningManagement::maySkipLevels($userId)], $total);
            }
            $notice = $level > $total ? '<p class="notice">There is no level ' . $level . '.</p>'
                : '<p class="notice">Level ' . $level . ' opens when you have finished level ' . $progress['current'] . '.</p>';
        }

        // Someone who may play in any order (sixth grade and up, teachers, admins) gets the levels not done yet as a list to pick from.
        $notDone = array_values(array_filter($levels, static fn(array $l): bool => !$l['done'] && $l['open']));
        $skips = count($notDone) > 1;
        $html = '<h1>Lightning Skills Game</h1>' . self::navHtml($basePath, 'game', '') . SiteUI::sectionsHtml($basePath, 'lightning') . self::notSavedYetHtml() . $notice
              . ($skips ? '<p>One level for each skill, ' . LightningSkills::ROUND_LENGTH . ' problems a level. Go in order, or <a href="#all-levels">jump to any level</a>.</p>'
                        : '<p>One level for each skill. Finish a level\'s ' . LightningSkills::ROUND_LENGTH . ' problems to open the next one.</p>');
        if ($progress['current'] > $total) {
            $html .= '<div class="lt-level-card"><p class="lt-level-number">All ' . $total . ' levels done!</p>'
                   . '<h2>You finished the game.</h2><p>Go back to any level below to beat your time.</p></div>';
        } else {
            $now = $levels[$progress['current'] - 1];
            $skill = LightningSkills::SKILLS[$now['skill']];
            if (!$skips && $progress['done'] >= $progress['current']) {      // levels done beyond this one: it was added after they passed here
                $html .= '<p class="notice">New levels have been added. Level ' . $now['level'] . ' is the first one you have not done; the levels you already finished are still open below.</p>';
            }
            $html .= '<div class="lt-level-card"><p class="lt-level-number">Level ' . $now['level'] . ' of ' . $total . '</p>'
                   . '<h2>' . self::h($skill['title']) . '</h2>'
                   . '<p class="lt-start-row"><a class="big-button" href="' . self::h(SiteResolver::lightningGameUrl($basePath, $now['level'])) . '">'
                   . ($progress['done'] === 0 ? 'Start the game' : 'Play level ' . $now['level']) . '</a>'
                   . (LightningLessons::hasLesson($now['skill'])
                        ? '<a class="big-button plain" href="' . self::h(SiteResolver::lightningLearnUrl($basePath, $now['skill'])) . '">Learn this skill</a>' : '')
                   . '</p></div>';
        }

        $html .= '<h2 id="my-times">My lightning times</h2>';
        $done = array_values(array_filter($levels, static fn(array $l): bool => $l['done']));
        if ($done === []) {
            $html .= '<p class="empty">No levels finished yet. Your time for each level will be here, with a way to play it again.</p>';
        } else {
            $html .= '<div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>Level</th><th>Skill</th><th>Best time</th><th>Rounds</th><th></th></tr></thead><tbody>';
            // A first, second or third place in their class for a level goes beside its time.
            $places = LightningManagement::placesOf($userId, array_column($done, 'skill'));
            // Under a heading for each difficulty (Beginning, Medium, Hard), with how many of its levels are done.
            $inAll = array_count_values(array_map(static fn(array $l): int => (int)LightningSkills::SKILLS[$l['skill']]['level'], $levels));
            $doneIn = array_count_values(array_map(static fn(array $l): int => (int)LightningSkills::SKILLS[$l['skill']]['level'], $done));
            $difficulty = null;
            foreach ($done as $l) {
                $its = (int)LightningSkills::SKILLS[$l['skill']]['level'];
                if ($its !== $difficulty) {
                    $difficulty = $its;
                    $html .= '<tr class="lt-table-heading"><th colspan="5" scope="colgroup">' . self::h(LightningSkills::LEVELS[$its])
                           . ' <span>' . $doneIn[$its] . ' of ' . $inAll[$its] . ' done</span></th></tr>';
                }
                $place = $places[$l['skill']] ?? 0;
                $html .= '<tr><td>' . $l['level'] . '</td><td>' . self::h(LightningSkills::SKILLS[$l['skill']]['title']) . '</td>'
                       . '<td>' . ($l['best_ms'] !== null ? '<b>' . self::timeLabel($l['best_ms']) . '</b>' : '<span class="small">none since the boards were emptied</span>')
                       . ($l['best_ms'] !== null && $place >= 1 && $place <= 3
                            ? ' <span class="lt-place lt-place-' . $place . '">' . [1 => '🥇 1st place', 2 => '🥈 2nd place', 3 => '🥉 3rd place'][$place] . '</span>' : '') . '</td>'
                       . '<td>' . $l['rounds'] . '</td>'
                       . '<td><a href="' . self::h(SiteResolver::lightningGameUrl($basePath, $l['level'])) . '">Play again</a></td></tr>';
            }
            $html .= '</tbody></table></div>';
        }

        if ($skips) {
            $html .= '<h2 id="all-levels">Levels to play</h2><div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>Level</th><th>Skill</th><th></th><th></th></tr></thead><tbody>';
            foreach ($notDone as $l) {
                $skill = LightningSkills::SKILLS[$l['skill']];
                $html .= '<tr><td>' . $l['level'] . '</td><td>' . self::h($skill['title']) . '</td>'
                       . '<td class="small">' . self::h(LightningSkills::LEVELS[$skill['level']]) . '</td>'
                       . '<td><a href="' . self::h(SiteResolver::lightningGameUrl($basePath, $l['level'])) . '">Play</a></td></tr>';
            }
            $html .= '</tbody></table></div>';
        }

        $ahead = array_values(array_filter($levels, static fn(array $l): bool => !$l['open']));
        if ($ahead !== []) {
            $html .= '<h2>Still to come</h2><ol class="lt-levels-ahead">';
            foreach ($ahead as $l) {
                $html .= '<li value="' . $l['level'] . '">' . self::h(LightningSkills::SKILLS[$l['skill']]['title']) . '</li>';
            }
            $html .= '</ol>';
        }
        return $html;
    }

    /**
     * The game for a guest (nobody signed in): every level is open, and no
     * time is kept (LightningManagement::finishRound() saves nothing for them).
     */
    private static function guestGameHtml(string $basePath, int $level): string {
        $levels = LightningSkills::gameLevels();
        $total = count($levels);
        if ($level >= 1 && $level <= $total) {
            return self::gameLevelHtml($basePath, ['level' => $level, 'skill' => $levels[$level - 1], 'done' => true, 'rounds' => 0, 'best_ms' => null], $total, true);
        }
        $html = '<h1>Lightning Skills Game</h1>' . self::guestNoticeHtml($basePath)
              . ($level > 0 ? '<p class="notice">There is no level ' . $level . '.</p>' : '')
              . '<p>One level for each skill, ' . LightningSkills::ROUND_LENGTH . ' problems a level. Start at the beginning, or play any level you like.</p>'
              . '<div class="lt-level-card"><p class="lt-level-number">Level 1 of ' . $total . '</p>'
              . '<h2>' . self::h(LightningSkills::SKILLS[$levels[0]]['title']) . '</h2>'
              . '<p class="lt-start-row"><a class="big-button" href="' . self::h(SiteResolver::lightningGameUrl($basePath, 1)) . '">Start the game</a></p></div>'
              . '<h2>All levels</h2><div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>Level</th><th>Skill</th><th></th><th></th></tr></thead><tbody>';
        foreach ($levels as $i => $key) {
            $skill = LightningSkills::SKILLS[$key];
            $html .= '<tr><td>' . ($i + 1) . '</td><td>' . self::h($skill['title']) . '</td>'
                   . '<td class="small">' . self::h(LightningSkills::LEVELS[$skill['level']]) . '</td>'
                   . '<td><a href="' . self::h(SiteResolver::lightningGameUrl($basePath, $i + 1)) . '">Play</a></td></tr>';
        }
        return $html . '</tbody></table></div>';
    }

    /**
     * One level of the game, ready to play: its trick, and Start. $level is a row of gameProgress()['levels'].
     * A guest gets no links to the pages that need an account (the lesson, the other lightning pages).
     */
    private static function gameLevelHtml(string $basePath, array $level, int $total, bool $guest = false): string {
        $key = $level['skill'];
        $skill = LightningSkills::SKILLS[$key];
        $learn = !$guest && LightningLessons::hasLesson($key) ? SiteResolver::lightningLearnUrl($basePath, $key) : '';
        $penalty = intdiv(LightningManagement::WRONG_PENALTY_MS, 1000);
        return '<h1>Level ' . $level['level'] . ': ' . self::h($skill['title']) . '</h1>' . ($guest ? '' : self::navHtml($basePath, 'game', $learn))
             . self::roundOpenHtml($basePath, 'game')
             . '<form class="lt-pick" data-lt-pick>' . ($guest ? self::guestNoticeHtml($basePath, $level['level']) : self::notSavedYetHtml())
             . '<p class="lt-level-number">Level ' . $level['level'] . ' of ' . $total
             . ($level['best_ms'] !== null ? ' · Your best: <b>' . self::timeLabel($level['best_ms']) . '</b>' : '') . '</p>'
             . '<div class="lt-trick"><h2>' . ($learn !== '' ? 'The trick' : 'What to know') . '</h2><p>' . self::h($skill['trick']) . '</p></div>'
             . '<p>' . LightningSkills::ROUND_LENGTH . ' problems, as fast as you can. Every wrong answer adds ' . $penalty . ' seconds.'
             . ($level['done'] || !empty($level['skips']) ? '' : ' Finish them all to open the next level.') . '</p>'
             // What lightning.js reads on the practice page, here fixed to this level's one skill.
             . '<div hidden><ul><li><input type="checkbox" name="skills[]" value="' . self::h($key) . '" checked>'
             . '<span class="lt-skill-name">' . self::h($skill['title']) . '</span></li></ul>'
             . '<p data-lt-chosen></p><a data-lt-learn hidden href="#"></a><button type="button" data-lt-clear hidden></button></div>'
             . '<p class="lt-start-row"><button type="submit" class="big-button">Start</button>'
             . ($learn !== '' ? '<a class="big-button plain" href="' . self::h($learn) . '">Learn this trick first</a>' : '')
             . '<a class="big-button plain" href="' . self::h(SiteResolver::lightningGameUrl($basePath)) . '">All levels</a></p>'
             . '<p class="lt-error" data-lt-pick-error role="alert"></p></form>'
             . self::roundCloseHtml();
    }

    /**
     * What a finished level of the game came to, with "Repeat level" and
     * "Next level: ...". Put into the page by lightning.js, in place of
     * resultHtml(). A round that was not one skill is shown as practice.
     * @param array $result from LightningManagement::finishRound()
     */
    public static function gameResultHtml(string $basePath, array $result, int $userId): string {
        $skills = LightningSkills::selection((string)$result['skills']);
        $number = count($skills) === 1 ? LightningSkills::gameLevelOf($skills[0]) : 0;
        if ($number === 0) {
            return self::resultHtml($basePath, $result, $userId);
        }
        $levels = LightningSkills::gameLevels();
        $wrong = (int)$result['wrong'];
        $html = '<p class="lt-result-label">Level ' . $number . ': ' . self::h(LightningSkills::SKILLS[$skills[0]]['title']) . '</p>'
              . '<p class="lt-result-time">' . self::timeLabel((int)$result['time_ms']) . '</p>'
              . '<p>' . ($wrong === 0
                    ? 'No wrong answers!'
                    : 'That includes ' . self::wrongLabel($wrong) . ': +' . intdiv($wrong * LightningManagement::WRONG_PENALTY_MS, 1000) . ' seconds.') . '</p>';
        $next = '';
        $guest = !empty($result['guest']);
        if ($guest) {
            // Every level is open to a guest, so the next one always is.
            $html .= self::guestNoticeHtml($basePath, $number);
            if ($number < count($levels)) {
                $next = '<a class="big-button" href="' . self::h(SiteResolver::lightningGameUrl($basePath, $number + 1)) . '">Next level: '
                      . self::h(LightningSkills::SKILLS[$levels[$number]]['title']) . '</a>';
            } else {
                $html .= '<p class="lt-best">That was the last level!</p>';
            }
        } elseif (empty($result['saved'])) {
            $html .= self::notSavedYetHtml();
        } else {
            $previous = $result['previous_best_ms'];
            if ($previous === null) {
                $html .= '<p class="lt-best">Level ' . $number . ' complete!</p>';
            } elseif (!empty($result['is_best'])) {
                $html .= '<p class="lt-best">A new best! Your old best was ' . self::timeLabel((int)$previous) . '.</p>';
            } else {
                $html .= '<p>Your best is still ' . self::timeLabel((int)$previous) . '.</p>';
            }
            $html .= self::placeHtml($result);
            // The next level is open if every level up to this one is done (this one now is), or it was done before.
            if ($number < count($levels) && LightningManagement::gameProgress($userId)['levels'][$number]['open']) {
                $next = '<a class="big-button" href="' . self::h(SiteResolver::lightningGameUrl($basePath, $number + 1)) . '">Next level: '
                      . self::h(LightningSkills::SKILLS[$levels[$number]]['title']) . '</a>';
            } elseif ($number === count($levels)) {
                $html .= '<p class="lt-best">That was the last level. You finished the game!</p>';
            }
        }
        return $html . '<p class="lt-start-row">' . $next
             . '<button type="button" class="big-button' . ($next !== '' ? ' plain' : '') . '" data-lt-again>Repeat level</button>'
             . ($guest
                ? '<a class="big-button plain" href="' . self::h(SiteResolver::lightningGameUrl($basePath)) . '">All levels</a></p>'
                : '<a class="big-button plain" href="' . self::h(SiteResolver::lightningGameUrl($basePath) . '#my-times') . '">My lightning times</a></p>');
    }

    /**
     * "That puts you in first place." after a level's round that moved someone up into the top three of their
     * class for that level; '' when they were already that high or higher, and for a teacher (on no board).
     * @param array $result from LightningManagement::recordRound()
     */
    public static function placeHtml(array $result): string {
        $place = $result['place'] ?? null;
        $before = $result['previous_place'] ?? null;
        if ($place === null || $place > 3 || ($before !== null && $before <= $place)) {
            return '';
        }
        return '<p class="lt-best">That puts you in ' . [1 => 'first', 2 => 'second', 3 => 'third'][$place] . ' place.</p>';
    }

    /**
     * What a finished round came to: the time, whether it is a best, the
     * board it is on. Put into the page by lightning.js.
     * @param array $result from LightningManagement::finishRound()
     */
    public static function resultHtml(string $basePath, array $result, int $userId): string {
        $setKey = (string)$result['skills'];
        $skills = LightningSkills::selection($setKey);
        $wrong = (int)$result['wrong'];
        $html = '<p class="lt-result-label">' . self::h(LightningSkills::label($setKey)) . '</p>'
              . '<p class="lt-result-time">' . self::timeLabel((int)$result['time_ms']) . '</p>'
              . '<p>' . ($wrong === 0
                    ? 'No wrong answers!'
                    : 'That includes ' . self::wrongLabel($wrong) . ': +' . intdiv($wrong * LightningManagement::WRONG_PENALTY_MS, 1000) . ' seconds.') . '</p>';
        if (empty($result['saved'])) {
            $html .= self::notSavedYetHtml();
        } else {
            $previous = $result['previous_best_ms'];
            if ($previous === null) {
                $html .= '<p class="lt-best">Your first time for this. That is your best to beat!</p>';
            } elseif (!empty($result['is_best'])) {
                $html .= '<p class="lt-best">A new best! Your old best was ' . self::timeLabel((int)$previous) . '.</p>';
            } else {
                $html .= '<p>Your best is still ' . self::timeLabel((int)$previous) . '.</p>';
            }
            $boardId = LightningSkills::boardOf($setKey);
            if ($boardId !== null) {
                $name = LightningSkills::BOARDS[$boardId];
                if ($result['place'] !== null) {
                    $html .= '<p>You are <b>' . self::ordinal((int)$result['place']) . '</b> on the ' . self::h($name) . ' leaderboard.</p>';
                }
                $html .= self::boardRowsHtml(LightningManagement::board($setKey, 5), $basePath, $userId, false)
                       . '<p class="small"><a href="' . self::h(SiteResolver::lightningLeaderboardUrl($basePath)) . '">See the leaderboards</a></p>';
            } else {
                $html .= '<p class="small">This one is practice: your best time is kept, and the leaderboards are for all skills, Beginning, Medium and Hard.</p>';
            }
        }
        $html .= '<p class="lt-start-row"><button type="button" class="big-button" data-lt-again>Go again</button>'
               . '<a class="big-button plain" href="' . self::h(self::playUrl($basePath, $setKey)) . '">Choose again</a>'
               . (count($skills) === 1 && LightningLessons::hasLesson($skills[0]) ? '<a class="big-button plain" href="' . self::h(SiteResolver::lightningLearnUrl($basePath, $skills[0])) . '">Learn the trick</a>' : '')
               . '</p>';
        return $html;
    }

    // ---- boards ---------------------------------------------------------------

    /**
     * The rows of one board, as a list. '' when the board is empty.
     * @param array $rows   from LightningManagement::board()
     * @param bool  $remove give an admin a button to take a time away
     */
    public static function boardRowsHtml(array $rows, string $basePath, int $viewerId, bool $remove, string $extraClass = ''): string {
        if ($rows === []) {
            return '';
        }
        $admin = $remove && !empty(current_user()['is_admin']);
        $here = (string)($_SERVER['REQUEST_URI'] ?? '/');
        $html = '<ol class="leaderboard lt-board' . ($extraClass !== '' ? ' ' . $extraClass : '') . '">';
        foreach ($rows as $row) {
            $mine = $row['user_id'] === $viewerId;
            $html .= '<li class="' . ($row['place'] <= 3 ? 'top top-' . $row['place'] : '') . ($mine ? ' me' : '') . '">'
                   . '<span class="lb-rank">' . $row['place'] . '</span>'
                   . Avatars::svg($row['avatar'], $extraClass === 'lt-mini' ? 30 : 48, $row['first_name'])
                   . '<span class="lb-who"><a href="' . self::h(SiteResolver::lightningHistoryUrl($basePath, $row['user_id'])) . '">' . self::h($row['first_name']) . '</a>'
                   . ($mine ? ' <i>(you)</i>' : '')
                   . ($extraClass === 'lt-mini' ? '' : '<small>' . self::wrongLabel($row['wrong_count']) . ' · ' . self::h(date('M j', (int)strtotime($row['created_at']))) . '</small>')
                   . '</span>'
                   . '<span class="lb-points"><b>' . self::timeLabel($row['time_ms']) . '</b></span>';
            if ($admin) {
                $html .= '<form method="post" action="/admin/lightning_delete_eval.php" class="lt-remove">'
                       . '<input type="hidden" name="csrf" value="' . self::h(csrf_token()) . '">'
                       . '<input type="hidden" name="id" value="' . (int)$row['round_id'] . '">'
                       . '<input type="hidden" name="back" value="' . self::h($here) . '">'
                       . '<button type="submit" title="Take this time off the board" data-confirm="Take ' . self::h($row['first_name']) . '\'s time of '
                       . self::timeLabel($row['time_ms']) . ' away for good?">Remove</button></form>';
            }
            $html .= '</li>';
        }
        return $html . '</ol>';
    }

    /** "Your best: 23.4 s (4th of 9)" for someone the rows shown do not include; '' otherwise. */
    public static function ownStandingHtml(array $shownRows, string $setKey, int $viewerId): string {
        if (in_array($viewerId, array_column($shownRows, 'user_id'), true)) {
            return '';
        }
        $standing = LightningManagement::standingOf($viewerId, $setKey);
        return $standing['place'] === null ? ''
            : '<p class="lt-own">Your best: <b>' . self::timeLabel((int)$standing['best_ms']) . '</b> (' . self::ordinal((int)$standing['place']) . ' of ' . (int)$standing['of'] . ')</p>';
    }

    /**
     * The lightning leaderboards: overall (every skill) and one for each
     * level. Only those sets of skills have a board; anything else someone
     * plays is practice, with their own best kept.
     * $tabsHtml is the row of leaderboard tabs this page sits in (SiteUI).
     */
    public static function leaderboardHtml(string $basePath, int $viewerId, string $tabsHtml = ''): string {
        $html = '<h1>Lightning leaderboard</h1>' . $tabsHtml . self::notSavedYetHtml();
        $groups = LightningSkills::groups();
        $ids = array_values(array_filter(array_keys(LightningSkills::BOARDS), static fn(string $id): bool => isset($groups[$id])));
        $boards = LightningManagement::boards(array_map(static fn(string $id): string => $groups[$id]['key'], $ids), 10);
        foreach ($ids as $id) {
            $group = $groups[$id];
            $rows = $boards[$group['key']];
            $count = count($group['skills']);
            $html .= '<section class="lt-board-section"><h2>' . self::h(LightningSkills::BOARDS[$id]) . '</h2>'
                   . '<p class="small">The fastest times with ' . ($id === 'all' ? 'every skill' : 'the ' . $count . ' ' . self::h($group['title']) . ' skills')
                   . '. <a href="' . self::h(SiteResolver::lightningUrl($basePath, [$id])) . '">Play this</a></p>'
                   . ($rows === [] ? '<p class="empty">Nobody has a time here yet. Be the first!</p>' : self::boardRowsHtml($rows, $basePath, $viewerId, true))
                   . self::ownStandingHtml($rows, $group['key'], $viewerId) . '</section>';
        }
        return $html . '<p class="small">A board shows each person\'s best time. Every wrong answer adds '
             . intdiv(LightningManagement::WRONG_PENALTY_MS, 1000) . ' seconds. Single skills and categories are practice: your own best is kept on the Play page and in your history.</p>';
    }

    /**
     * "Lightning Levels": the fastest times for each level of the game (a
     * level is one skill, so these are the times for rounds of just that
     * skill, wherever they were played). Every level with its top three, under
     * its difficulty; with $level, that level's top ten.
     * $tabsHtml is the row of leaderboard tabs this page sits in (SiteUI).
     */
    public static function levelsBoardHtml(string $basePath, int $viewerId, string $tabsHtml = '', int $level = 0): string {
        $levels = LightningSkills::gameLevels();
        $html = '<h1>Lightning Levels</h1>' . $tabsHtml . self::notSavedYetHtml();
        $mayPlay = LightningManagement::gameProgress($viewerId)['levels'];

        if ($level >= 1 && $level <= count($levels)) {
            $key = $levels[$level - 1];
            $rows = LightningManagement::board($key, 10);
            return $html . '<h2>Level ' . $level . ': ' . self::h(LightningSkills::SKILLS[$key]['title']) . '</h2>'
                 . ($rows === [] ? '<p class="empty">Nobody has a time for this level yet. Be the first!</p>' : self::boardRowsHtml($rows, $basePath, $viewerId, true))
                 . self::ownStandingHtml($rows, $key, $viewerId)
                 . '<p class="lt-start-row">'
                 . (!empty($mayPlay[$level - 1]['open']) ? '<a class="big-button" href="' . self::h(SiteResolver::lightningGameUrl($basePath, $level)) . '">Play this level</a>' : '')
                 . '<a class="big-button plain" href="' . self::h(SiteResolver::lightningLevelsUrl($basePath)) . '">All the levels</a></p>';
        }

        $boards = LightningManagement::boards($levels, 3);
        $html .= '<p class="small">The fastest times for each level of the <a href="' . self::h(SiteResolver::lightningGameUrl($basePath)) . '">Lightning Skills Game</a>.</p>';
        $difficulty = null;
        foreach ($levels as $i => $key) {
            $skill = LightningSkills::SKILLS[$key];
            if ($skill['level'] !== $difficulty) {
                $html .= ($difficulty !== null ? '</ul>' : '') . '<h2>' . self::h(LightningSkills::LEVELS[$skill['level']]) . '</h2><ul class="lt-skill-boards">';
                $difficulty = $skill['level'];
            }
            $url = SiteResolver::lightningLevelsUrl($basePath, $i + 1);
            $html .= '<li><h3><a href="' . self::h($url) . '"><small>Level ' . ($i + 1) . '</small> ' . self::h($skill['title']) . '</a></h3>'
                   . ($boards[$key] === [] ? '<p class="empty">No times yet.</p>'
                        : self::boardRowsHtml($boards[$key], $basePath, $viewerId, false, 'lt-mini') . '<p class="small"><a href="' . self::h($url) . '">Top ten</a></p>')
                   . '</li>';
        }
        return $html . ($difficulty !== null ? '</ul>' : '') . '<p class="small">A board shows each person\'s best time. Every wrong answer adds '
             . intdiv(LightningManagement::WRONG_PENALTY_MS, 1000) . ' seconds.</p>';
    }

    // ---- one person's history -------------------------------------------------

    /** A round's set of skills in words; an algebra or Puzzle Game level (their rounds are in the same history) by its name. */
    private static function setLabel(string $setKey): string {
        if (PuzzleGameSkills::isSkill($setKey)) {
            $set = (string)PuzzleGameSkills::curriculumOf($setKey);
            return ($set === 'g4' ? 'Puzzle Game' : PuzzleGameSkills::CURRICULA[$set]['title']) . ' level ' . PuzzleGameSkills::levelOf($setKey) . ': ' . PuzzleGameSkills::info($setKey)['title'];
        }
        return AlgebraCourses::isSkill($setKey) ? AlgebraCourses::label($setKey) : LightningSkills::label($setKey);
    }

    /**
     * A round's level or set of skills by name, as a link to where it is played: its level of the Puzzle Game,
     * of a course or of the Lightning Skills Game, or for a set of several skills the practice page with them
     * chosen. Plain words when it can no longer be played (a skill that has gone).
     */
    private static function levelLinkHtml(string $setKey): string {
        $label = self::h(self::setLabel($setKey));
        if (PuzzleGameSkills::isSkill($setKey)) {
            $url = SiteResolver::puzzleGameUrl('', PuzzleGameSkills::levelOf($setKey), (string)PuzzleGameSkills::curriculumOf($setKey));
        } elseif (AlgebraCourses::isSkill($setKey)) {
            $url = SiteResolver::algebraUrl('', AlgebraCourses::levelOf($setKey), (string)AlgebraCourses::of($setKey));
        } elseif (LightningSkills::isSkill($setKey) && LightningSkills::gameLevelOf($setKey) > 0) {
            $url = SiteResolver::lightningGameUrl('', LightningSkills::gameLevelOf($setKey));
        } elseif (LightningSkills::selection($setKey) !== []) {
            $url = self::playUrl('', $setKey);
        } else {
            return $label;
        }
        return '<a href="' . self::h($url) . '">' . $label . '</a>';
    }

    /** @param array $person users row of whose history it is */
    public static function historyHtml(string $basePath, array $person, int $viewerId): string {
        $userId = (int)$person['id'];
        $mine = $userId === $viewerId;
        $summary = LightningManagement::summaryOf($userId);
        $html = '<h1>' . ($mine ? 'My lightning history' : self::h($person['first_name']) . '\'s lightning history') . '</h1>'
              . self::navHtml($basePath, $mine ? 'history' : '') . self::notSavedYetHtml();
        if ($summary['rounds'] === 0) {
            return $html . '<p class="empty">' . ($mine ? 'You have not finished a round yet.' : 'No rounds yet.') . '</p>'
                 . ($mine ? '<p class="lt-start-row"><a class="big-button" href="' . self::h(SiteResolver::lightningUrl($basePath)) . '">Play</a></p>' : '');
        }
        $html .= '<p>' . ($summary['rounds'] === 1 ? '1 round' : $summary['rounds'] . ' rounds') . ' finished, '
               . $summary['clean'] . ' with no wrong answers.</p>';

        $html .= '<h2>Best times</h2><div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>Skills</th><th>Rounds</th><th>Best</th><th>Latest</th><th></th></tr></thead><tbody>';
        foreach ($summary['sets'] as $set) {
            $skills = LightningSkills::selection($set['skills']);
            $html .= '<tr><td>' . self::h(self::setLabel($set['skills'])) . '</td><td>' . $set['rounds'] . '</td>'
                   . '<td><b>' . self::timeLabel($set['best_ms']) . '</b></td><td>' . self::timeLabel($set['latest_ms']) . '</td>'
                   . '<td>' . (PuzzleGameSkills::isSkill($set['skills'])
                        ? '<a href="' . self::h(SiteResolver::puzzleGameUrl($basePath, PuzzleGameSkills::levelOf($set['skills']), (string)PuzzleGameSkills::curriculumOf($set['skills']))) . '">Play</a>'
                        : (AlgebraCourses::isSkill($set['skills'])
                        ? '<a href="' . self::h(SiteResolver::algebraUrl($basePath, AlgebraCourses::levelOf($set['skills']), (string)AlgebraCourses::of($set['skills']))) . '">Play</a>'
                        : ($skills !== [] ? '<a href="' . self::h(self::playUrl($basePath, $set['skills'])) . '">Play</a>' : ''))) . '</td></tr>';
        }
        $html .= '</tbody></table></div>';

        $rounds = LightningManagement::history($userId, 100);
        $html .= '<h2>' . (count($rounds) < $summary['rounds'] ? 'The last ' . count($rounds) . ' rounds' : 'Every round') . '</h2>'
               . '<div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>When</th><th>Skills</th><th>Time</th><th>Wrong</th></tr></thead><tbody>';
        foreach ($rounds as $round) {
            $html .= '<tr><td>' . self::h(date('M j, g:i a', (int)strtotime($round['created_at']))) . '</td>'
                   . '<td>' . self::h(self::setLabel($round['skills'])) . '</td>'
                   . '<td><b>' . self::timeLabel($round['time_ms']) . '</b></td><td>' . $round['wrong_count'] . '</td></tr>';
        }
        return $html . '</tbody></table></div>';
    }

    /**
     * Everything one person has done, for a teacher of their class or their parent (manage/student_history.php,
     * manage/children.php): every level and set they have played, in every game, with how often, their best time
     * and their latest; then their rounds one by one, newest first. No headings of its own above the tables' and
     * no links to play.
     */
    public static function workHtml(array $person): string {
        $userId = (int)$person['id'];
        $summary = LightningManagement::summaryOf($userId);
        if ($summary['rounds'] === 0) {
            return '<p class="empty">' . self::h($person['first_name']) . ' has not finished a round yet.</p>';
        }
        $last = LightningManagement::lastRoundAt($userId);
        $html = '<p>' . ($summary['rounds'] === 1 ? '1 round' : $summary['rounds'] . ' rounds') . ' finished, ' . $summary['clean'] . ' with no wrong answers'
              . ($last !== null ? '. Last played ' . self::h(date('M j, Y', (int)strtotime($last))) : '') . '.</p>';
        $html .= '<h3>What they have played</h3><div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>Level</th><th>Rounds</th><th>Best</th><th>Latest</th></tr></thead><tbody>';
        foreach ($summary['sets'] as $set) {
            $html .= '<tr><td>' . self::levelLinkHtml($set['skills']) . '</td><td>' . $set['rounds'] . '</td>'
                   . '<td><b>' . self::timeLabel($set['best_ms']) . '</b></td><td>' . self::timeLabel($set['latest_ms']) . '</td></tr>';
        }
        $html .= '</tbody></table></div>';
        $rounds = LightningManagement::history($userId, 200);
        $html .= '<h3>' . (count($rounds) < $summary['rounds'] ? 'The last ' . count($rounds) . ' rounds' : 'Every round') . '</h3>'
               . '<div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>When</th><th>Level</th><th>Time</th><th>Wrong</th></tr></thead><tbody>';
        foreach ($rounds as $round) {
            $html .= '<tr><td>' . self::h(date('M j, g:i a', (int)strtotime($round['created_at']))) . '</td>'
                   . '<td>' . self::levelLinkHtml($round['skills']) . '</td>'
                   . '<td><b>' . self::timeLabel($round['time_ms']) . '</b></td><td>' . $round['wrong_count'] . '</td></tr>';
        }
        return $html . '</tbody></table></div>';
    }

    /**
     * "Recent activity" (admin/recent_activity.php for the whole site, manage/class_activity.php for a class):
     * the rounds of LightningManagement::recentActivity(), each with who, what level, the time and the wrong
     * answers; a name leads to that person's history. $showClass adds whose class they are in.
     */
    /**
     * The switch above an activity table: "Hide parents and teachers", or once they are hidden a line saying so
     * with "Show them". $url is the page's address without the choice, which it adds as students=1.
     */
    public static function activityFilterHtml(string $url, bool $studentsOnly): string {
        return $studentsOnly
            ? '<p class="small">Showing students only. <a href="' . self::h($url) . '">Show parents and teachers too</a></p>'
            : '<p class="small"><a href="' . self::h($url . (strpos($url, '?') === false ? '?' : '&') . 'students=1') . '">Hide parents and teachers</a></p>';
    }

    public static function activityHtml(array $rounds, bool $showClass): string {
        if ($rounds === []) {
            return '<p class="empty">Nothing has been finished yet.</p>';
        }
        $html = '<div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>When</th><th>Who</th>' . ($showClass ? '<th>Class</th>' : '')
              . '<th>Level</th><th>Time</th><th>Wrong</th></tr></thead><tbody>';
        foreach ($rounds as $round) {
            $html .= '<tr><td>' . self::h(date('M j, g:i a', (int)strtotime($round['created_at']))) . '</td>'
                   . '<td><a href="/manage/student_history.php?user_id=' . (int)$round['user_id'] . '">' . self::h(trim($round['first_name'] . ' ' . $round['last_name'])) . '</a></td>'
                   . ($showClass ? '<td>' . self::h($round['class_name']) . '</td>' : '')
                   . '<td>' . self::levelLinkHtml($round['skills']) . '</td>'
                   . '<td><b>' . self::timeLabel($round['time_ms']) . '</b></td><td>' . $round['wrong_count'] . '</td></tr>';
        }
        return $html . '</tbody></table></div>';
    }

    // ---- learning a skill, and its worksheet ----------------------------------

    private static function noSuchSkillHtml(string $basePath): string {
        return '<h1>Lightning arithmetic</h1><p class="empty">There is no skill by that name.</p>'
             . '<p><a href="' . self::h(SiteResolver::lightningUrl($basePath)) . '">See all the skills</a></p>';
    }

    /** The page that teaches one skill's trick: the trick, worked examples, a speed tip, why it works. */
    public static function learnHtml(string $basePath, string $skill, int $userId = 0): string {
        if (!LightningSkills::isSkill($skill)) {
            return self::noSuchSkillHtml($basePath);
        }
        $about = LightningSkills::SKILLS[$skill];
        $lesson = LightningLessons::lessonFor($skill);
        $html = '<h1>' . self::h($about['title']) . '</h1>' . self::navHtml($basePath, '', '')
              . '<section class="lt-lesson"><div class="lt-trick"><h2>The trick</h2><p>' . self::h($about['trick']) . '</p></div>';
        if ($lesson !== null) {
            foreach ($lesson['examples'] as $n => $example) {
                $html .= '<h3>Example ' . ($n + 1) . ': ' . self::h($example['question']) . '</h3><div class="lt-example">';
                foreach ($example['steps'] as $step) {
                    $html .= '<p>' . self::h($step) . '</p>';
                }
                $html .= '<p class="lt-example-answer">' . self::h($example['answer']) . '</p>'
                       . (isset($example['note']) ? '<p class="small"><em>' . self::h($example['note']) . '</em></p>' : '') . '</div>';
            }
            $html .= '<h3>Super speed tip: ' . self::h($lesson['tip']['title']) . '</h3><div class="lt-example lt-tip">';
            foreach ($lesson['tip']['lines'] as $line) {
                $html .= '<p>' . self::h($line) . '</p>';
            }
            $html .= '</div><div class="lt-why"><h3>Why does it work?</h3><p>' . self::h($lesson['why']) . '</p></div>';
        }
        // On to the skill's level of the game, when the reader has reached it; a level still shut would be a dead end, so then to practice.
        $level = LightningSkills::gameLevelOf($skill);
        $open = $userId > 0 && $level > 0 && LightningManagement::gameProgress($userId)['levels'][$level - 1]['open'];
        return $html . '</section><p class="lt-start-row">'
             . ($open
                ? '<a class="big-button" href="' . self::h(SiteResolver::lightningGameUrl($basePath, $level)) . '">Play this skill in the Lightning Game</a>'
                : '<a class="big-button" href="' . self::h(SiteResolver::lightningUrl($basePath, [$skill])) . '">Practice this</a>')
             . '<a class="big-button plain" href="' . self::h(SiteResolver::lightningWorksheetUrl($basePath, $skill)) . '">Print a worksheet</a></p>';
    }

    /** The page before a worksheet: how many problems, and whether to add the answers. */
    public static function worksheetFormHtml(string $basePath, string $skill): string {
        if (!LightningSkills::isSkill($skill)) {
            return self::noSuchSkillHtml($basePath);
        }
        $about = LightningSkills::SKILLS[$skill];
        $unit = $about['type'] === 'pick' ? 'numbers' : 'problems';
        $html = '<h1>Worksheet: ' . self::h($about['title']) . '</h1>' . self::navHtml($basePath, '')
              . '<p>A page of practice to print, made new every time.</p>'
              . '<form class="lt-worksheet-form" method="get" action="/lightning_worksheet_pdf.php" target="_blank">'
              . '<input type="hidden" name="skill" value="' . self::h($skill) . '">'
              . '<p><label>How many ' . $unit . '? <select name="count">';
        $sorted = [];
        foreach (self::WORKSHEET_COUNTS as $i => $count) {
            $sorted[$count] = $i === 0;
        }
        ksort($sorted);
        foreach ($sorted as $count => $default) {
            $html .= '<option value="' . $count . '"' . ($default ? ' selected' : '') . '>' . $count . '</option>';
        }
        $html .= '</select></label></p>'
               . '<p><label><input type="checkbox" name="answers" value="1" checked> Add a page of answers at the end</label></p>'
               . '<p class="lt-start-row"><button type="submit" class="big-button">Make the PDF</button>'
               . (LightningLessons::hasLesson($skill) ? '<a class="big-button plain" href="' . self::h(SiteResolver::lightningLearnUrl($basePath, $skill)) . '">Learn the trick</a>' : '')
               . '<a class="big-button plain" href="' . self::h(SiteResolver::lightningUrl($basePath, [$skill])) . '">Practice on screen</a></p>'
               . '</form>';
        return $html;
    }
}
