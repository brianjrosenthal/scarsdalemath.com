<?php
// Evaluates the forms on manage/contest.php: start setting up a class's team
// competition, save its teams, add or remove a level, start it, end it, delete
// it. TeamContestManagement checks that the person teaches the class.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/TeamContestManagement.php';
Application::init();
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /manage/contest.php');
    exit;
}
require_csrf();

$ctx = UserContext::getLoggedInUserContext();
$contestId = (int)($_POST['contest_id'] ?? 0);
$contest = $contestId > 0 ? TeamContestManagement::find($contestId) : null;
$classId = $contest !== null ? (int)$contest['class_id'] : (int)($_POST['class_id'] ?? 0);
$back = '/manage/contest.php?class_id=' . $classId . '&';

try {
    switch ((string)($_POST['action'] ?? '')) {
        case 'create':
            TeamContestManagement::create($ctx, $classId, (string)($_POST['name'] ?? ''));
            $msg = 'Now name the teams and put the students on them.';
            break;
        case 'teams':
            $teams = [];
            foreach ((array)($_POST['team_name'] ?? []) as $number => $name) {
                $teams[(int)$number] = ['id' => (int)(((array)($_POST['team_id'] ?? []))[$number] ?? 0), 'name' => (string)$name];
            }
            $placing = [];
            foreach ((array)($_POST['team_of'] ?? []) as $userId => $number) {
                $placing[(int)$userId] = (int)$number;
            }
            TeamContestManagement::saveTeams($ctx, $contestId, $teams, $placing);
            $msg = 'Teams saved.';
            break;
        case 'level_add':
            TeamContestManagement::addLevel($ctx, $contestId, (string)($_POST['level'] ?? ''));
            $msg = 'Level added.';
            break;
        case 'level_remove':
            TeamContestManagement::removeLevel($ctx, $contestId, (string)($_POST['level'] ?? ''));
            $msg = 'Level removed.';
            break;
        case 'start':
            TeamContestManagement::start($ctx, $contestId);
            $msg = 'The competition has started.';
            break;
        case 'end':
            TeamContestManagement::end($ctx, $contestId);
            $msg = 'The competition is over. Its scores are under Leaderboard, Team Contests.';
            break;
        case 'delete':
            TeamContestManagement::delete($ctx, $contestId);
            $msg = 'Competition deleted.';
            break;
        default:
            throw new InvalidArgumentException('Unknown action.');
    }
    header('Location: ' . $back . 'msg=' . urlencode($msg));
} catch (Throwable $e) {
    header('Location: ' . $back . 'err=' . urlencode($e->getMessage()));
}
exit;
