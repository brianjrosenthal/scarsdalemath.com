<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/ApplicationUI.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/PuzzleGameSkills.php';
require_once __DIR__ . '/PuzzleGameManagement.php';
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
 */
final class PuzzleGameUI {

    private static function h($s): string {
        return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** "Levels | Leaderboard", under the heading of every Puzzle Game page. */
    private static function navHtml(string $basePath, string $current): string {
        $links = [
            'levels' => ['Levels', SiteResolver::puzzleGameUrl($basePath)],
            'leaderboard' => ['Leaderboard', SiteResolver::puzzleGameLevelsUrl($basePath)],
        ];
        $html = '<nav class="lb-tabs" aria-label="Puzzle Game">';
        foreach ($links as $key => [$label, $url]) {
            $html .= '<a href="' . self::h($url) . '"' . ($key === $current ? ' aria-current="page"' : '') . '>' . $label . '</a>';
        }
        return $html . '</nav>';
    }

    private static function guestNoticeHtml(string $basePath, int $level = 0): string {
        return '<p class="notice">You are playing without signing in, so your times are not saved. '
             . '<a href="/login.php?next=' . self::h(urlencode(SiteResolver::puzzleGameUrl($basePath, $level))) . '">Sign in</a>'
             . ' to keep your times and get on the leaderboard.</p>';
    }

    private static function title(string $skill): string {
        return self::h(PuzzleGameSkills::SKILLS[$skill]['title']);
    }

    /** "Solve 5 puzzles. You get 3 tries at each one, and every wrong answer adds 1 minute..." */
    private static function rulesHtml(): string {
        return 'Solve ' . PuzzleGameSkills::ROUND_GOAL . ' puzzles against the clock. You get ' . PuzzleGameSkills::TRIES
             . ' tries at each one, and every wrong answer adds ' . intdiv(PuzzleGameManagement::WRONG_PENALTY_MS, 60000) . ' minute. After '
             . PuzzleGameSkills::TRIES . ' wrong answers you are shown the answer and get a different puzzle instead.';
    }

    // ---- the game ---------------------------------------------------------------

    /**
     * The Puzzle Game. Without $level: where the person is, and every level
     * with their best time and a way in (levels not reached yet are shut).
     * With $level: that level, ready to play, if they have reached it.
     */
    public static function gameHtml(string $basePath, int $userId, int $level = 0): string {
        $guest = $userId <= 0;
        if ($guest) {
            // Every level is open to a guest.
            $levels = [];
            foreach (PuzzleGameSkills::levels() as $i => $key) {
                $levels[] = ['level' => $i + 1, 'skill' => $key, 'done' => false, 'open' => true, 'rounds' => 0, 'best_ms' => null];
            }
            $progress = ['current' => 1, 'done' => 0, 'levels' => $levels];
        } else {
            $progress = LightningManagement::puzzleGameProgress($userId);
            $levels = $progress['levels'];
        }
        $total = count($levels);
        $notice = '';
        if ($level > 0) {
            if ($level <= $total && $levels[$level - 1]['open']) {
                return self::levelHtml($basePath, $levels[$level - 1], $total, $guest);
            }
            $notice = $level > $total ? '<p class="notice">There is no level ' . $level . '.</p>'
                : '<p class="notice">Level ' . $level . ' opens when you have finished level ' . $progress['current'] . '.</p>';
        }

        $html = '<h1>Puzzle Game</h1>' . ($guest ? self::guestNoticeHtml($basePath) : self::navHtml($basePath, 'levels') . LightningUI::notSavedYetHtml()) . $notice
              . '<p>' . $total . ' levels, each a different kind of puzzle. ' . self::rulesHtml()
              . ($guest ? ' Start at the beginning, or play any level you like.' : ' Finish a level to open the next one.') . '</p>';
        if ($progress['current'] > $total) {
            $html .= '<div class="lt-level-card"><p class="lt-level-number">All ' . $total . ' levels done!</p>'
                   . '<h2>You finished the Puzzle Game.</h2><p>Go back to any level below to beat your time.</p></div>';
        } else {
            $now = $levels[$progress['current'] - 1];
            if ($progress['done'] >= $progress['current']) {      // levels done beyond this one: it was added after they passed here
                $html .= '<p class="notice">New levels have been added. Level ' . $now['level'] . ' is the first one you have not done; the levels you already finished are still open below.</p>';
            }
            $html .= '<div class="lt-level-card"><p class="lt-level-number">Level ' . $now['level'] . ' of ' . $total . '</p>'
                   . '<h2>' . self::title($now['skill']) . '</h2>'
                   . '<p class="lt-start-row"><a class="big-button" href="' . self::h(SiteResolver::puzzleGameUrl($basePath, $now['level'])) . '">'
                   . ($progress['done'] === 0 ? 'Start the Puzzle Game' : 'Play level ' . $now['level']) . '</a></p></div>';
        }

        $html .= '<h2>All levels</h2><div class="lt-table-wrap"><table class="lt-table alg-levels"><thead><tr><th>Level</th><th>Kind of puzzle</th><th>Best time</th><th></th></tr></thead><tbody>';
        foreach ($levels as $l) {
            $html .= '<tr' . ($l['open'] ? '' : ' class="alg-shut"') . '><td>' . $l['level'] . '</td><td>' . self::title($l['skill']) . '</td><td>'
                   . ($l['best_ms'] !== null ? '<b>' . LightningUI::timeLabel($l['best_ms']) . '</b>'
                        : ($l['done'] ? '<span class="small">none since the boards were emptied</span>' : ''))
                   . '</td><td>'
                   . ($l['open'] ? '<a href="' . self::h(SiteResolver::puzzleGameUrl($basePath, $l['level'])) . '">' . ($l['done'] ? 'Play again' : 'Play') . '</a>' : '<span class="small">Not open yet</span>')
                   . '</td></tr>';
        }
        return $html . '</tbody></table></div>';
    }

    /** One level, ready to play: what to know, the rules, and Start. $level is a row of puzzleGameProgress()['levels']. */
    private static function levelHtml(string $basePath, array $level, int $total, bool $guest): string {
        $key = $level['skill'];
        $skill = PuzzleGameSkills::SKILLS[$key];
        return '<h1>Level ' . $level['level'] . ': ' . self::h($skill['title']) . '</h1>' . ($guest ? '' : self::navHtml($basePath, ''))
             . '<div class="lt pg" data-puzzle-game data-start-url="/puzzlegame_start_eval.php" data-answer-url="/puzzlegame_answer_eval.php"'
             . ' data-csrf="' . self::h(csrf_token()) . '" data-base="' . self::h($basePath) . '" data-skill="' . self::h($key) . '"'
             . ' data-penalty="' . intdiv(PuzzleGameManagement::WRONG_PENALTY_MS, 1000) . '" data-goal="' . PuzzleGameSkills::ROUND_GOAL . '">'
             . '<noscript><p class="notice">The Puzzle Game needs JavaScript to be turned on.</p></noscript>'
             . '<div class="lt-pick" data-pg-intro>' . ($guest ? self::guestNoticeHtml($basePath, $level['level']) : LightningUI::notSavedYetHtml())
             . '<p class="lt-level-number">Level ' . $level['level'] . ' of ' . $total
             . ($level['best_ms'] !== null ? ' · Your best: <b>' . LightningUI::timeLabel($level['best_ms']) . '</b>' : '') . '</p>'
             . '<div class="lt-trick"><h2>What to know</h2><p>' . self::h($skill['trick']) . '</p></div>'
             . '<p>' . self::rulesHtml() . ($level['done'] || $guest ? '' : ' Finish the level to open the next one.') . '</p>'
             . '<p>Have a pencil and paper ready.</p>'
             . '<p class="lt-start-row"><button type="button" class="big-button" data-pg-start>Start</button>'
             . '<a class="big-button plain" href="' . self::h(SiteResolver::puzzleGameUrl($basePath)) . '">All levels</a></p>'
             . '<p class="lt-error" data-pg-error role="alert"></p></div>'
             . '<div class="lt-play" data-pg-play hidden>'
             . '<p class="lt-status"><span data-pg-count></span><span class="lt-clock" data-pg-clock>0.0 s</span></p>'
             . '<form class="lt-card pg-card" data-pg-card autocomplete="off">'
             . '<p class="pg-prompt" data-pg-prompt></p>'
             . '<p class="lt-answer-row" data-pg-answer-row><input type="text" data-pg-input inputmode="text" autocomplete="off" autocapitalize="off" spellcheck="false" aria-label="Your answer">'
             . '<button type="submit">Answer</button></p>'
             . '<p class="lt-feedback" data-pg-feedback role="status"></p>'
             . '<p class="lt-start-row pg-next" data-pg-next-row hidden><button type="button" class="big-button" data-pg-next>Next puzzle</button></p>'
             . '</form>'
             . '<p class="lt-quit"><button type="button" data-pg-quit>Stop this level</button></p>'
             . '</div>'
             . '<div class="lt-result" data-pg-result hidden></div>'
             . '</div>' . ApplicationUI::jsScript('/puzzlegame.js');
    }

    /**
     * What a finished level came to, with "Repeat level" and "Next level: ...".
     * Put into the page by puzzlegame.js.
     * @param array $result the 'result' of PuzzleGameManagement::answer() when a level is done
     */
    public static function resultHtml(string $basePath, array $result, int $userId): string {
        $key = (string)$result['skills'];
        $number = PuzzleGameSkills::levelOf($key);
        $levels = PuzzleGameSkills::levels();
        $wrong = (int)$result['wrong'];
        $minutes = intdiv($wrong * PuzzleGameManagement::WRONG_PENALTY_MS, 60000);
        $html = '<p class="lt-result-label">Level ' . $number . ': ' . self::title($key) . '</p>'
              . '<p class="lt-result-time">' . LightningUI::timeLabel((int)$result['time_ms']) . '</p>'
              . '<p>' . ($wrong === 0
                    ? 'No wrong answers!'
                    : 'That includes ' . ($wrong === 1 ? '1 wrong answer' : $wrong . ' wrong answers') . ': +' . $minutes . ($minutes === 1 ? ' minute.' : ' minutes.')) . '</p>';
        $guest = !empty($result['guest']);
        $nextOpen = false;
        if ($guest) {
            $html .= self::guestNoticeHtml($basePath, $number);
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
            $nextOpen = $number < count($levels) && LightningManagement::puzzleGameProgress($userId)['levels'][$number]['open'];
        }
        if ($number === count($levels)) {
            $html .= '<p class="lt-best">That was the last level' . ($guest || empty($result['saved']) ? '!' : '. You finished the Puzzle Game!') . '</p>';
        }
        $next = $nextOpen
            ? '<a class="big-button" href="' . self::h(SiteResolver::puzzleGameUrl($basePath, $number + 1)) . '">Next level: ' . self::title($levels[$number]) . '</a>'
            : '';
        return $html . '<p class="lt-start-row">' . $next
             . '<button type="button" class="big-button' . ($next !== '' ? ' plain' : '') . '" data-pg-again>Repeat level</button>'
             . '<a class="big-button plain" href="' . self::h(SiteResolver::puzzleGameUrl($basePath)) . '">All levels</a></p>';
    }

    // ---- the boards ---------------------------------------------------------------

    /**
     * The "Puzzle Levels" leaderboard: every level with its top three; with $level, that level's top ten.
     * $tabsHtml is the row of leaderboard tabs this page sits in (SiteUI).
     */
    public static function boardHtml(string $basePath, int $viewerId, string $tabsHtml = '', int $level = 0): string {
        $levels = PuzzleGameSkills::levels();
        $html = '<h1>Puzzle Levels</h1>' . $tabsHtml . LightningUI::notSavedYetHtml();
        $minute = intdiv(PuzzleGameManagement::WRONG_PENALTY_MS, 60000);

        if ($level >= 1 && $level <= count($levels)) {
            $key = $levels[$level - 1];
            $rows = LightningManagement::board($key, 10);
            $mayPlay = LightningManagement::puzzleGameProgress($viewerId)['levels'][$level - 1]['open'];
            return $html . '<h2>Level ' . $level . ': ' . self::title($key) . '</h2>'
                 . ($rows === [] ? '<p class="empty">Nobody has a time for this level yet. Be the first!</p>' : LightningUI::boardRowsHtml($rows, $basePath, $viewerId, true))
                 . LightningUI::ownStandingHtml($rows, $key, $viewerId)
                 . '<p class="lt-start-row">'
                 . ($mayPlay ? '<a class="big-button" href="' . self::h(SiteResolver::puzzleGameUrl($basePath, $level)) . '">Play this level</a>' : '')
                 . '<a class="big-button plain" href="' . self::h(SiteResolver::puzzleGameLevelsUrl($basePath)) . '">All the levels</a></p>';
        }

        $boards = LightningManagement::boards($levels, 3);
        $html .= '<p class="small">The fastest times for each level of the <a href="' . self::h(SiteResolver::puzzleGameUrl($basePath)) . '">Puzzle Game</a>.</p>'
               . '<ul class="lt-skill-boards">';
        foreach ($levels as $i => $key) {
            $url = SiteResolver::puzzleGameLevelsUrl($basePath, $i + 1);
            $html .= '<li><h3><a href="' . self::h($url) . '"><small>Level ' . ($i + 1) . '</small> ' . self::title($key) . '</a></h3>'
                   . ($boards[$key] === [] ? '<p class="empty">No times yet.</p>'
                        : LightningUI::boardRowsHtml($boards[$key], $basePath, $viewerId, false, 'lt-mini') . '<p class="small"><a href="' . self::h($url) . '">Top ten</a></p>')
                   . '</li>';
        }
        return $html . '</ul><p class="small">A board shows each person\'s best time. Every wrong answer adds ' . $minute . ' minute.</p>';
    }
}
