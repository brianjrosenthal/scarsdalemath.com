<?php
declare(strict_types=1);

require_once __DIR__ . '/TeamContestManagement.php';
require_once __DIR__ . '/ClassManagement.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/TeamContestUI.php';

/**
 * The wizard a class's teacher sets a team competition up with
 * (manage/contest.php): team names, who is on each team, the levels, and
 * starting it. wizardHtml() draws one step; the page prints it, and
 * manage/contest_ajax.php sends it back after each change so that
 * manage/contest.js can put it in the page's place without a reload.
 */
final class TeamContestSetupUI {
    /** The steps of the wizard for a contest that exists, in order: id => its name. */
    public const STEPS = ['names' => 'Team names', 'people' => 'Who is on each team', 'levels' => 'Levels', 'start' => 'Start'];

    private static function h($s): string {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }

    /** The step to open a contest's wizard at: the first one with something still to do. */
    public static function stepFor(?array $contest): string {
        if ($contest === null) {
            return 'new';
        }
        $contestId = (int)$contest['id'];
        if ((string)$contest['status'] === 'running') {
            return 'start';
        }
        $teams = TeamContestManagement::teamsOf($contestId);
        if (count($teams) < 2) {
            return 'names';
        }
        if (count(array_filter($teams, static fn(array $t): bool => $t['members'] !== [])) < 2) {
            return 'people';
        }
        return TeamContestManagement::levelsOf($contestId) === [] ? 'levels' : 'start';
    }

    /** A form of the wizard: contest.js sends it to manage/contest_ajax.php. */
    private static function formOpen(string $action, int $classId, int $contestId, string $class = 'stack'): string {
        return '<form method="post" action="/manage/contest_ajax.php" class="' . $class . '" data-contest-form autocomplete="off">'
             . '<input type="hidden" name="csrf" value="' . self::h(csrf_token()) . '">'
             . '<input type="hidden" name="action" value="' . self::h($action) . '">'
             . '<input type="hidden" name="class_id" value="' . $classId . '">'
             . '<input type="hidden" name="contest_id" value="' . $contestId . '">';
    }

    /** A button that asks for another step without saving anything. */
    private static function goButton(string $step, string $label, int $classId, string $class = 'button'): string {
        return self::formOpen('show', $classId, 0, 'inline-form') . '<input type="hidden" name="step" value="' . self::h($step) . '">'
             . '<button type="submit" class="' . $class . '">' . self::h($label) . '</button></form>';
    }

    /**
     * One step of the wizard for a class, whole: what is inside #contest-wizard.
     *
     * @param string $step   'new' or one of STEPS; anything else, or a step that cannot be shown, is stepFor()'s
     * @param string $notice something to say above it ("Teams saved.")
     */
    public static function wizardHtml(array $class, string $step = '', string $notice = ''): string {
        $classId = (int)$class['id'];
        $contest = TeamContestManagement::currentOf($classId);
        if ($contest === null) {
            $step = 'new';
        } elseif (!isset(self::STEPS[$step])) {
            $step = self::stepFor($contest);
        }
        $classHost = ClassManagement::hostFor($class);
        $boardUrl = ($classHost !== '' ? 'https://' . $classHost : '') . SiteResolver::teamLeaderboardUrl('');

        $html = '<p class="error" data-contest-error hidden></p>' . ($notice !== '' ? '<p class="flash">' . self::h($notice) . '</p>' : '');
        if ($contest === null) {
            $html .= self::newHtml($classId);
        } else {
            $contestId = (int)$contest['id'];
            $running = (string)$contest['status'] === 'running';
            $html .= '<p><b>' . self::h($contest['name']) . '</b>: '
                   . ($running ? 'running now. <a href="' . self::h($boardUrl) . '">See the scores</a>.' : 'being set up. Nobody but its teachers sees it until you start it.') . '</p>'
                   . '<nav class="wizard-steps" aria-label="Steps">';
            $number = 0;
            foreach (self::STEPS as $id => $label) {
                $number++;
                $label = $number . '. ' . ($id === 'start' && $running ? 'Running' : $label);
                $html .= $id === $step
                    ? '<span class="wizard-step current" aria-current="step">' . self::h($label) . '</span>'
                    : self::goButton($id, $label, $classId, 'wizard-step');
            }
            $html .= '</nav><div class="card">';
            switch ($step) {
                case 'names':
                    $html .= self::namesHtml($classId, $contestId);
                    break;
                case 'people':
                    $html .= self::peopleHtml($classId, $contestId);
                    break;
                case 'levels':
                    $html .= self::levelsHtml($classId, $contestId);
                    break;
                default:
                    $html .= self::startHtml($classId, $contest);
            }
            $html .= '</div>';
        }
        return $html . self::pastHtml($classId, $boardUrl);
    }

    private static function newHtml(int $classId): string {
        return '<div class="card"><h3>Start a team competition</h3>'
             . '<p class="small">You will name the teams, put the students on them, choose the levels, and then start it. Every level a student finishes is '
             . TeamContestManagement::LEVEL_POINTS . ' points for their team; the fastest time on a level is ' . TeamContestManagement::FIRST_POINTS
             . ' more, and ' . TeamContestManagement::CLEAN_POINTS . ' more again with no wrong answer.</p>'
             . self::formOpen('create', $classId, 0)
             . '<label>Its name <input type="text" name="name" maxlength="' . TeamContestManagement::MAX_NAME_CHARS . '" required placeholder="Winter team competition"></label>'
             . '<div class="actions"><button type="submit" class="button primary">Set it up</button></div></form></div>';
    }

    /** Step 1: a name for each team. */
    private static function namesHtml(int $classId, int $contestId): string {
        $teams = TeamContestManagement::teamsOf($contestId);
        $row = static fn(int $id, string $name): string =>
            '<div class="wizard-team" data-contest-team><input type="hidden" name="team_id[]" value="' . $id . '">'
            . '<input type="text" name="team_name[]" maxlength="' . TeamContestManagement::MAX_NAME_CHARS . '" value="' . self::h($name) . '" placeholder="Team name" aria-label="Team name"></div>';
        $html = '<h3>1. Name the teams</h3><p class="small">One name for each team. To remove a team, clear its name.</p>'
              . self::formOpen('names', $classId, $contestId) . '<div class="wizard-teams" data-contest-teams>';
        foreach ($teams as $t) {
            $html .= $row($t['id'], $t['name']);
        }
        for ($i = count($teams); $i < max(2, count($teams)); $i++) {       // two to begin with
            $html .= $row(0, '');
        }
        return $html . '</div><div class="actions">'
             . '<button type="button" class="button" data-contest-add-team data-max="' . TeamContestManagement::MAX_TEAMS . '">Add another team</button>'
             . '<button type="submit" class="button primary">Save and continue</button></div></form>';
    }

    /** Step 2: the team each person is on. */
    private static function peopleHtml(int $classId, int $contestId): string {
        $teams = TeamContestManagement::teamsOf($contestId);
        $html = '<h3>2. Who is on each team</h3>';
        if (count($teams) < 2) {
            return $html . '<p class="small">Name the teams first.</p>' . self::goButton('names', 'Name the teams', $classId, 'button primary');
        }
        $teamOf = [];
        foreach ($teams as $t) {
            foreach ($t['members'] as $m) {
                $teamOf[$m['user_id']] = $t['id'];
            }
        }
        $people = TeamContestManagement::eligibleOf($classId);
        $teachers = array_values(array_filter($people, static fn(array $p): bool => $p['is_teacher']));
        // Teachers are out of sight unless one of them is on a team already.
        $showTeachers = array_filter($teachers, static fn(array $p): bool => isset($teamOf[$p['id']])) !== [];
        $html .= '<p class="small">Pick a team for each student. Leave someone on "No team" if they are not taking part.</p>'
               . self::formOpen('people', $classId, $contestId);
        if ($teachers !== []) {
            $html .= '<label class="inline"><input type="checkbox" data-contest-show-teachers' . ($showTeachers ? ' checked' : '') . '> Show teachers '
                   . '<span class="hint">a teacher can be on a team too</span></label>';
        }
        if ($people === []) {
            $html .= '<p class="small">This class has nobody in it yet.</p>';
        } else {
            $html .= '<div class="table-scroll"><table class="list"><thead><tr><th>Name</th><th>Team</th></tr></thead><tbody>';
            foreach ($people as $p) {
                $on = $teamOf[$p['id']] ?? 0;
                $html .= '<tr' . ($p['is_teacher'] ? ' data-contest-teacher' . ($showTeachers ? '' : ' hidden') : '') . '>'
                       . '<td>' . self::h($p['first_name'] . ' ' . $p['last_name']) . ($p['is_teacher'] ? ' <span class="small">(teacher)</span>' : '') . '</td>'
                       . '<td><select name="team_of[' . $p['id'] . ']" aria-label="Team of ' . self::h($p['first_name']) . '"><option value="0">No team</option>';
                foreach ($teams as $t) {
                    $html .= '<option value="' . $t['id'] . '"' . ($t['id'] === $on ? ' selected' : '') . '>' . self::h($t['name']) . '</option>';
                }
                $html .= '</select></td></tr>';
            }
            $html .= '</tbody></table></div>';
        }
        return $html . '<div class="actions"><button type="submit" class="button primary">Save and continue</button></div></form>';
    }

    /** Step 3: the levels, added one at a time. */
    private static function levelsHtml(int $classId, int $contestId): string {
        $levels = TeamContestManagement::levelsOf($contestId);
        $html = '<h3>3. Choose the levels (' . count($levels) . ')</h3>';
        if ($levels === []) {
            $html .= '<p class="small">No levels yet. Add the first one below.</p>';
        } else {
            $html .= '<div class="table-scroll"><table class="list"><tbody>';
            foreach ($levels as $key) {
                $info = TeamContestManagement::levelInfo($key);
                $html .= '<tr><td><b>' . self::h($info['title']) . '</b> <span class="small">' . self::h($info['section_title']) . ', level ' . $info['number'] . '</span></td><td>'
                       . self::formOpen('level_remove', $classId, $contestId, 'inline-form') . '<input type="hidden" name="level" value="' . self::h($key) . '">'
                       . '<button type="submit" class="button small">Remove</button></form></td></tr>';
            }
            $html .= '</tbody></table></div>';
        }
        $html .= self::formOpen('level_add', $classId, $contestId, 'inline-form')
               . '<select name="level" required aria-label="A level or a group of levels to add"><option value="">Choose a level or a group…</option>';
        $groupOptions = '';
        foreach (TeamContestManagement::groups($classId) as $id => $group) {
            $new = count(array_diff($group['levels'], $levels));
            if ($new > 0) {
                $groupOptions .= '<option value="' . self::h($id) . '">' . self::h($group['title']) . ' (' . $new . ' ' . ($new === 1 ? 'level' : 'levels') . ')</option>';
            }
        }
        $html .= $groupOptions !== '' ? '<optgroup label="Add a whole group">' . $groupOptions . '</optgroup>' : '';
        foreach (TeamContestManagement::sections($classId) as $section) {
            $html .= '<optgroup label="' . self::h($section['title']) . '">';
            foreach ($section['levels'] as $i => $key) {
                if (!in_array($key, $levels, true)) {
                    $html .= '<option value="' . self::h($key) . '">' . ($i + 1) . '. ' . self::h(TeamContestManagement::levelInfo($key)['title'] ?? $key) . '</option>';
                }
            }
            $html .= '</optgroup>';
        }
        return $html . '</select><button type="submit" class="button primary">Add</button></form>'
             . '<p class="small">While the competition runs, these levels are open to everyone on a team, whatever their grade and however far they have got.</p>'
             . '<div class="actions">' . self::goButton('start', 'Continue', $classId, 'button' . ($levels !== [] ? ' primary' : '')) . '</div>';
    }

    /** Step 4: what was chosen, and Start; or, once it runs, End. */
    private static function startHtml(int $classId, array $contest): string {
        $contestId = (int)$contest['id'];
        $running = (string)$contest['status'] === 'running';
        $teams = TeamContestManagement::teamsOf($contestId);
        $levels = TeamContestManagement::levelsOf($contestId);
        $html = '<h3>' . ($running ? '4. It is running' : '4. Start it') . '</h3>';
        if ($teams !== []) {
            $html .= '<ul class="wizard-summary">';
            foreach ($teams as $t) {
                $html .= '<li><b>' . self::h($t['name']) . '</b>: '
                       . ($t['members'] === [] ? '<span class="small">nobody yet</span>' : self::h(implode(', ', array_column($t['members'], 'first_name')))) . '</li>';
            }
            $html .= '</ul>';
        }
        $html .= '<p class="small">' . count($levels) . ' ' . (count($levels) === 1 ? 'level' : 'levels') . '.</p>';
        if ($running) {
            return $html . ($contest['seconds_left'] !== null ? '<p><b>' . TeamContestUI::timeLeftHtml($contest) . '</b></p>' : '')
                 . '<p class="small">Students find its levels and the scores under Leaderboard → Team Contests. You can still change the teams and the levels. It ends by itself when the time is up; ending it now keeps the scores as they are.</p>'
                 . self::formOpen('end', $classId, $contestId)
                 . '<div class="actions"><button type="submit" class="button primary" data-contest-ask="End the competition now? Rounds played after this will not count.">End the competition</button></div></form>';
        }
        $notReady = TeamContestManagement::notReadyBecause($contestId);
        return $html . '<p class="small">' . self::h($notReady !== '' ? $notReady : 'Only rounds played from the moment you start it until the time is up count.') . '</p>'
             . '<div class="row-actions">'
             . self::formOpen('start', $classId, $contestId, 'inline-form')
             . '<label class="inline">It lasts <input type="number" name="minutes" class="wizard-minutes" min="1" max="' . TeamContestManagement::MAX_MINUTES . '" value="' . TeamContestManagement::DEFAULT_MINUTES . '" required> minutes</label>'
             . '<button type="submit" class="button primary"' . ($notReady !== '' ? ' disabled' : '') . '>Start the competition</button></form>'
             . self::formOpen('delete', $classId, $contestId, '') . '<button type="submit" class="button danger" data-contest-ask="Delete this competition and its teams?">Delete it</button></form>'
             . '</div>';
    }

    /** The class's competitions that are over, each with a way to its scores and to delete it. */
    private static function pastHtml(int $classId, string $boardUrl): string {
        $past = array_values(array_filter(TeamContestManagement::shownFor($classId), static fn(array $c): bool => (string)$c['status'] === 'ended'));
        if ($past === []) {
            return '';
        }
        $html = '<div class="card"><h3>Earlier competitions</h3><div class="table-scroll"><table class="list"><tbody>';
        foreach ($past as $c) {
            $html .= '<tr><td><a href="' . self::h($boardUrl . '?contest=' . (int)$c['id']) . '"><b>' . self::h($c['name']) . '</b></a> '
                   . '<span class="small">ended ' . self::h(substr((string)$c['ended_at'], 0, 10)) . '</span></td><td>'
                   . self::formOpen('delete', $classId, (int)$c['id'], 'inline-form')
                   . '<button type="submit" class="button small danger" data-contest-ask="Delete the competition &quot;' . self::h($c['name']) . '&quot; and its scores?">Delete</button></form></td></tr>';
        }
        return $html . '</tbody></table></div></div>';
    }
}
