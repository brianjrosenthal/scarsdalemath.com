<?php
// The AJAX endpoint of the team competition wizard (manage/contest.php, sent
// by manage/contest.js): does one thing to a class's competition (POST, with
// the CSRF token) and answers in JSON with the wizard's next step as an HTML
// fragment, drawn by the same TeamContestSetupUI::wizardHtml() as the page:
//   {"ok": true, "html": "..."}   or   {"ok": false, "error": "..."}
// TeamContestManagement checks that the person teaches the class.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/TeamContestSetupUI.php';
Application::init();
header('Content-Type: application/json; charset=UTF-8');

$fail = static function (string $message, int $status = 200): void {
    http_response_code($status);
    echo json_encode(['ok' => false, 'error' => $message]);
    exit;
};

$ctx = UserContext::getLoggedInUserContext();
if ($ctx === null) {
    $fail('Please sign in again.', 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals((string)($_SESSION['csrf_token'] ?? ''), (string)($_POST['csrf'] ?? ''))) {
    $fail('This page has been open too long. Reload it and try again.', 403);
}

$contestId = (int)($_POST['contest_id'] ?? 0);
$contest = $contestId > 0 ? TeamContestManagement::find($contestId) : null;
$classId = $contest !== null ? (int)$contest['class_id'] : (int)($_POST['class_id'] ?? 0);
$class = ClassManagement::findById($classId);
if ($class === null || !ClassManagement::canManage($ctx, $classId)) {
    $fail('This page is for the teachers of a class.', 403);
}

try {
    $step = '';
    $notice = '';
    switch ((string)($_POST['action'] ?? '')) {
        case 'show':
            $step = (string)($_POST['step'] ?? '');
            break;
        case 'create':
            TeamContestManagement::create($ctx, $classId, (string)($_POST['name'] ?? ''));
            $step = 'names';
            break;
        case 'names':
            $ids = array_values((array)($_POST['team_id'] ?? []));
            $teams = [];
            foreach (array_values((array)($_POST['team_name'] ?? [])) as $i => $name) {
                $teams[] = ['id' => (int)($ids[$i] ?? 0), 'name' => (string)$name];
            }
            TeamContestManagement::saveTeamNames($ctx, $contestId, $teams);
            $step = 'people';
            $notice = 'Team names saved.';
            break;
        case 'people':
            $placing = [];
            foreach ((array)($_POST['team_of'] ?? []) as $userId => $teamId) {
                $placing[(int)$userId] = (int)$teamId;
            }
            TeamContestManagement::savePlacing($ctx, $contestId, $placing);
            $step = 'levels';
            $notice = 'Teams saved.';
            break;
        case 'level_add':
            TeamContestManagement::addLevel($ctx, $contestId, (string)($_POST['level'] ?? ''));
            $step = 'levels';
            break;
        case 'level_remove':
            TeamContestManagement::removeLevel($ctx, $contestId, (string)($_POST['level'] ?? ''));
            $step = 'levels';
            break;
        case 'start':
            TeamContestManagement::start($ctx, $contestId, (int)($_POST['minutes'] ?? TeamContestManagement::DEFAULT_MINUTES));
            $step = 'start';
            $notice = 'The competition has started.';
            break;
        case 'end':
            TeamContestManagement::end($ctx, $contestId);
            $notice = 'The competition is over. Its scores are under Leaderboard, Team Contests.';
            break;
        case 'delete':
            TeamContestManagement::delete($ctx, $contestId);
            $notice = 'Competition deleted.';
            break;
        default:
            throw new InvalidArgumentException('Unknown action.');
    }
    echo json_encode(['ok' => true, 'html' => TeamContestSetupUI::wizardHtml($class, $step, $notice)]);
} catch (Throwable $e) {
    $fail($e->getMessage());
}
