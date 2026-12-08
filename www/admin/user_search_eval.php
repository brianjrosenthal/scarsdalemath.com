<?php
// The accounts a "find a person" box offers as someone types
// (ApplicationUI::userPickerHtml, user-picker in main.js). Admins only. GET:
//   q             what has been typed (part of a name or email; '' = the first few by name)
//   not_teaching  a class id: leave out the people who already teach it
//   not_home      a class id: leave out the people whose own class it is
// Replies with JSON: {ok, people: [{id, name, detail}]}   detail = their class, and "teacher" if they teach
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/Application.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
Application::init();

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

$me = current_user();
if (!$me || empty($me['is_admin'])) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Admins only.']);
    exit;
}

const USER_SEARCH_SHOWN = 12;

try {
    $ctx = UserContext::getLoggedInUserContext();
    // Who to leave out: looked up once, then taken from what the search finds.
    $leaveOut = [];
    foreach (['not_teaching' => static fn(array $m): bool => $m['is_teacher'], 'not_home' => static fn(array $m): bool => $m['home']] as $param => $is) {
        $classId = (int)($_GET[$param] ?? 0);
        if ($classId > 0) {
            foreach (ClassManagement::membersOf($classId) as $member) {
                if ($is($member)) {
                    $leaveOut[$member['id']] = true;
                }
            }
        }
    }
    $classOf = ClassManagement::classesByUser();
    $people = [];
    foreach (UserManagement::search($ctx, is_string($_GET['q'] ?? null) ? $_GET['q'] : '', USER_SEARCH_SHOWN + count($leaveOut)) as $u) {
        $id = (int)$u['id'];
        if (isset($leaveOut[$id]) || count($people) >= USER_SEARCH_SHOWN) {
            continue;
        }
        $in = $classOf[$id] ?? null;
        $detail = ClassManagement::isAvailable() ? ($in['name'] ?? 'no class') . (!empty($in['is_teacher']) ? ' · teacher' : '') : (string)($u['email'] ?? '');
        $people[] = ['id' => $id, 'name' => trim($u['first_name'] . ' ' . $u['last_name']), 'detail' => $detail . (!empty($u['is_admin']) ? ' · admin' : '')];
    }
    echo json_encode(['ok' => true, 'people' => $people]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'The search did not work. Please try again.']);
}
