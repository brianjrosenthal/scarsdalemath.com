<?php
declare(strict_types=1);

require_once __DIR__ . '/TeamContestManagement.php';
require_once __DIR__ . '/ClassManagement.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/Avatars.php';
require_once __DIR__ . '/LightningUI.php';

/**
 * "Team Contests" (/leaderboard/teams/, on every site): how the team
 * competition of the class being looked at stands (TeamContestManagement):
 * the teams, the people, and the levels, each with a way in for someone who is
 * on a team. A contest is set up on manage/contest.php.
 */
final class TeamContestUI {
    private static function h($s): string {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }

    private static function points(int $n): string {
        return '<b>' . $n . '</b> ' . ($n === 1 ? 'point' : 'points');
    }

    private static function count(int $n, string $one, string $many): string {
        return $n . ' ' . ($n === 1 ? $one : $many);
    }

    /** Where a level is played. */
    public static function levelUrl(string $basePath, array $info): string {
        if ($info['kind'] === 'puzzle') {
            return SiteResolver::puzzleGameUrl($basePath, $info['number'], (string)$info['set']);
        }
        return $info['course'] !== null
            ? SiteResolver::algebraUrl($basePath, $info['number'], (string)$info['course'])
            : SiteResolver::lightningGameUrl($basePath, $info['number']);
    }

    /**
     * For someone's own front page while a contest they are on a team of is running: a wide button with its name,
     * the time left and each team's points, leading to its page (pageHtml()). '' otherwise.
     */
    public static function noticeHtml(int $userId, string $basePath): string {
        $contest = TeamContestManagement::runningFor($userId);
        if ($contest === null) {
            return '';
        }
        $html = '<a class="contest-card" href="' . self::h(SiteResolver::contestUrl($basePath)) . '">'
              . '<span class="contest-card-name">🏆 ' . self::h($contest['name']) . ' ' . self::timeLeftHtml($contest) . '</span><span class="contest-card-teams">';
        foreach (TeamContestManagement::standings((int)$contest['id'])['teams'] as $team) {
            $mine = in_array($userId, array_column($team['members'], 'user_id'), true);
            $html .= '<span class="contest-strip-team' . ($mine ? ' mine' : '') . '">' . self::h($team['name']) . ' <b>' . $team['points'] . '</b></span>';
        }
        return $html . '</span><span class="contest-card-go">Play the team competition</span></a>';
    }

    /** The teams of a contest, best first, each with its points; the viewer's own marked. $members: with who is on each. */
    private static function teamsHtml(array $teams, int $viewerId, bool $members): string {
        $html = '<ol class="leaderboard team-board">';
        foreach ($teams as $team) {
            $mine = in_array($viewerId, array_column($team['members'], 'user_id'), true);
            $html .= '<li class="' . ($team['rank'] <= 3 && $team['points'] > 0 ? 'top top-' . $team['rank'] : '') . ($mine ? ' me' : '') . '">'
                   . '<span class="lb-rank">' . $team['rank'] . '</span>'
                   . '<span class="lb-who">' . self::h($team['name']) . ($mine ? ' <i>(your team)</i>' : '')
                   . '<small>' . self::count(count($team['members']), 'person', 'people') . ' · ' . self::count($team['levels'], 'level', 'levels') . ' finished · '
                   . self::count($team['firsts'], 'first place', 'first places') . '</small>';
            if ($members && $team['members'] !== []) {
                $html .= '<span class="team-members">';
                foreach ($team['members'] as $m) {
                    $html .= '<span class="team-member' . ($m['user_id'] === $viewerId ? ' you' : '') . '">' . Avatars::svg($m['avatar'], 26, $m['first_name'])
                           . self::h($m['first_name']) . ' <b>' . $m['points'] . '</b></span>';
                }
                $html .= '</span>';
            }
            $html .= '</span><span class="lb-points">' . self::points($team['points']) . '</span></li>';
        }
        return $html . '</ol>';
    }

    /**
     * A contest's levels: who is fastest on each, and for someone on a team ($onATeam) their own time and, while it
     * runs ($running), the way in.
     */
    private static function levelsHtml(array $standings, string $basePath, int $viewerId, bool $onATeam, bool $running): string {
        $names = array_column($standings['people'], 'first_name', 'user_id');
        $html = '<div class="lt-table-wrap"><table class="lt-table"><thead><tr><th>Level</th><th>Fastest</th>'
              . ($onATeam ? '<th>Your time</th><th></th>' : '') . '</tr></thead><tbody>';
        foreach ($standings['levels'] as $key => $level) {
            $info = TeamContestManagement::levelInfo((string)$key);
            if ($info === null) {
                continue;
            }
            $html .= '<tr><td><b>' . self::h($info['title']) . '</b><br><span class="small">' . self::h($info['section_title']) . ', level ' . $info['number'] . '</span></td>'
                   . '<td>' . ($level['first_user'] !== null
                        ? self::h($names[$level['first_user']] ?? '') . ' · <b>' . LightningUI::timeLabel((int)$level['first_ms']) . '</b>'
                          . ($level['clean'] ? ' <span class="small">no misses</span>' : '')
                        : '<span class="small">nobody yet</span>') . '</td>';
            if ($onATeam) {
                $own = $level['done'][$viewerId] ?? null;
                $html .= '<td>' . ($own !== null ? LightningUI::timeLabel($own) . ($level['first_user'] === $viewerId ? ' 🥇' : '') : '<span class="small">not yet</span>') . '</td>'
                       . '<td>' . ($running ? '<a class="contest-play" href="' . self::h(self::levelUrl($basePath, $info)) . '">' . ($own !== null ? 'Play again' : 'Play') . '</a>' : '') . '</td>';
            }
            $html .= '</tr>';
        }
        return $html . '</tbody></table></div>';
    }

    private static function rulesHtml(bool $running): string {
        return '<section class="lb-rules"><h2>How to get points</h2><ul>'
             . '<li>Finish one of the levels: <b>' . TeamContestManagement::LEVEL_POINTS . '</b> for your team, once for each level.</li>'
             . '<li>Have the fastest time of anyone on a level: <b>' . TeamContestManagement::FIRST_POINTS . '</b> more.</li>'
             . '<li>And if that fastest round had no wrong answer: another <b>' . TeamContestManagement::CLEAN_POINTS . '</b>.</li>'
             . '</ul><p class="small">A team\'s points are its members\' points added together. '
             . ($running ? 'Only rounds played since the competition started count.' : 'Only rounds played while the competition was on count.') . '</p></section>';
    }

    /**
     * The page of the team competition the viewer is playing in (/contest/): the teams' scores on top, then its
     * levels to jump into. With none running for them, a note and the way to Team Contests.
     */
    public static function pageHtml(string $basePath, int $viewerId): string {
        $contest = $viewerId > 0 ? TeamContestManagement::runningFor($viewerId) : null;
        $board = '<a href="' . self::h(SiteResolver::teamLeaderboardUrl($basePath)) . '">';
        if ($contest === null) {
            return '<h1>Team competition</h1><p class="empty">You are not in a team competition right now.</p>'
                 . (TeamContestManagement::hasBoard(ClassManagement::viewingClassId()) ? '<p>' . $board . 'See how the last one went</a>.</p>' : '');
        }
        $standings = TeamContestManagement::standings((int)$contest['id']);
        return '<h1>' . self::h($contest['name']) . '</h1>'
             . '<p class="contest-clock">' . self::timeLeftHtml($contest) . '</p>'
             . self::teamsHtml($standings['teams'], $viewerId, false)
             . '<h2>The levels</h2>'
             . '<p>Finish as many as you can. Each one is ' . TeamContestManagement::LEVEL_POINTS . ' points for your team, and the fastest time on a level gets more.</p>'
             . self::levelsHtml($standings, $basePath, $viewerId, true, true)
             . '<p class="small">' . $board . 'Everyone\'s scores</a></p>'
             . self::rulesHtml(true);
    }

    /** "9:58", "1:02:05": how long is left, for a [data-countdown] that main.js keeps counting down. */
    public static function clock(int $seconds): string {
        $seconds = max(0, $seconds);
        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);
        return ($h > 0 ? $h . ':' . sprintf('%02d', $m) : (string)$m) . ':' . sprintf('%02d', $seconds % 60);
    }

    /** The time a running contest has left, counting down; '' when it has no limit. */
    public static function timeLeftHtml(array $contest): string {
        return $contest['seconds_left'] === null ? ''
            : '<span class="contest-time"><span data-countdown="' . (int)$contest['seconds_left'] . '">' . self::clock((int)$contest['seconds_left']) . '</span> left</span>';
    }

    /**
     * What goes in the header's contest row while a contest the signed-in person is on a team of is running: its
     * name, the time left, and each team's points, their own team marked, all leading to the board. '' otherwise.
     * Sent again with every answer of a game and by contest_strip_ajax.php, so that main.js can keep it up to date.
     */
    public static function stripHtml(string $basePath): string {
        $viewerId = (int)(UserContext::getLoggedInUserContext()->id ?? 0);
        $contest = $viewerId > 0 ? TeamContestManagement::runningFor($viewerId) : null;
        if ($contest === null) {
            return '';
        }
        $html = '<a class="contest-strip" href="' . self::h(SiteResolver::contestUrl($basePath)) . '">'
              . '<span class="contest-strip-label">🏆 ' . self::h($contest['name']) . '</span>' . self::timeLeftHtml($contest);
        foreach (TeamContestManagement::standings((int)$contest['id'])['teams'] as $team) {
            $mine = in_array($viewerId, array_column($team['members'], 'user_id'), true);
            $html .= '<span class="contest-strip-team' . ($mine ? ' mine' : '') . '">' . self::h($team['name']) . ' <b>' . $team['points'] . '</b></span>';
        }
        return $html . '</a>';
    }

    /**
     * The header's contest row: stripHtml() inside the place main.js refreshes it in (empty, and so not seen, when
     * there is nothing to show). '' for someone not signed in.
     */
    public static function stripSlotHtml(string $basePath): string {
        if (UserContext::getLoggedInUserContext() === null) {
            return '';
        }
        return '<div class="contest-strip-slot" data-contest-strip data-url="/contest_strip_ajax.php?base=' . self::h(urlencode($basePath)) . '">'
             . self::stripHtml($basePath) . '</div>';
    }

    /**
     * The page. $asked: the contest to show (one of the class's), else the one running, else the last one over.
     */
    public static function boardHtml(string $basePath, int $viewerId, int $asked = 0): string {
        $classId = ClassManagement::viewingClassId();
        $ctx = UserContext::getLoggedInUserContext();
        $runs = $classId !== null && ClassManagement::canManage($ctx, $classId);
        $manage = $runs ? '<p><a class="big-button plain" href="/manage/contest.php?class_id=' . (int)$classId . '">Set up the team competition</a></p>' : '';
        $html = '<h1>Team Contests</h1>' . SiteUI::leaderboardTabsHtml($basePath, 'teams');
        $contests = $classId !== null ? TeamContestManagement::shownFor($classId) : [];
        if ($contests === []) {
            return $html . '<p class="empty">There is no team competition yet.</p>' . $manage;
        }
        $contest = $contests[0];
        foreach ($contests as $c) {
            if ((int)$c['id'] === $asked) {
                $contest = $c;
            }
        }
        $contestId = (int)$contest['id'];
        $running = (string)$contest['status'] === 'running';
        $standings = TeamContestManagement::standings($contestId);
        $names = array_column($standings['people'], 'first_name', 'user_id');
        $onATeam = isset($names[$viewerId]);

        $html .= '<h2>' . self::h($contest['name']) . ' <span class="contest-status' . ($running ? ' on' : '') . '">' . ($running ? 'On now' : 'Over') . '</span>'
               . ($running ? ' ' . self::timeLeftHtml($contest) : '') . '</h2>';

        $html .= self::teamsHtml($standings['teams'], $viewerId, true);

        // Each person.
        $html .= '<h2>Everyone</h2><ol class="leaderboard">';
        foreach ($standings['people'] as $p) {
            $mine = $p['user_id'] === $viewerId;
            $html .= '<li class="' . ($p['rank'] <= 3 && $p['points'] > 0 ? 'top top-' . $p['rank'] : '') . ($mine ? ' me' : '') . '">'
                   . '<span class="lb-rank">' . $p['rank'] . '</span>' . Avatars::svg($p['avatar'], 48, $p['first_name'])
                   . '<span class="lb-who">' . self::h($p['first_name']) . ($mine ? ' <i>(you)</i>' : '')
                   . '<small>' . self::h($p['team']) . ' · ' . self::count($p['levels'], 'level', 'levels') . ' finished'
                   . ($p['firsts'] > 0 ? ' · ' . self::count($p['firsts'], 'first place', 'first places') : '') . '</small></span>'
                   . '<span class="lb-points">' . self::points($p['points']) . '</span></li>';
        }
        $html .= '</ol>';

        $html .= '<h2>The levels</h2>' . self::levelsHtml($standings, $basePath, $viewerId, $onATeam, $running) . self::rulesHtml($running);
        if ($running && $onATeam) {
            $html .= '<p><a class="big-button" href="' . self::h(SiteResolver::contestUrl($basePath)) . '">Play the team competition</a></p>';
        }

        if (count($contests) > 1) {
            $html .= '<p class="small">Other competitions: ';
            $links = [];
            foreach ($contests as $c) {
                if ((int)$c['id'] !== $contestId) {
                    $links[] = '<a href="' . self::h(SiteResolver::teamLeaderboardUrl($basePath) . '?contest=' . (int)$c['id']) . '">' . self::h($c['name']) . '</a>';
                }
            }
            $html .= implode(' · ', $links) . '</p>';
        }
        return $html . $manage;
    }
}
