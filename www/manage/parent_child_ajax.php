<?php
// The AJAX endpoint of the "Children" card on a parent's page and the
// "Parents" card on a student's (manage/student_edit.php; the forms are sent by "ajax forms" in main.js):
// links one student to a parent (parent_id, or first_name, last_name and password
// of a parent who has no account yet, which is then made in the student's class),
// or unlinks one (POST, with the CSRF token),
// and answers in JSON:   {"ok": true}   or   {"ok": false, "error": "..."}
// ClassManagement checks that the person teaches the class (or is an admin).
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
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

$parentId = (int)($_POST['parent_id'] ?? 0);
$childId = (int)($_POST['child_id'] ?? 0);
try {
    switch ((string)($_POST['action'] ?? '')) {
        case 'add':
            if ($childId <= 0) {
                throw new InvalidArgumentException('Choose a student.');
            }
            $first = trim((string)($_POST['first_name'] ?? ''));
            if ($parentId <= 0 && $first !== '') {
                // A parent who has no account yet: one is made in the student's class, then linked.
                if (!ClassManagement::canManageStudent($ctx, $childId)) {
                    throw new RuntimeException('Only a teacher of the student\'s class can say who their parents are.');
                }
                $parentId = UserManagement::createInClass($ctx, (int)ClassManagement::classIdOf($childId), [
                    'first_name' => $first, 'last_name' => (string)($_POST['last_name'] ?? ''),
                    'password' => (string)($_POST['password'] ?? ''), 'email' => (string)($_POST['email'] ?? ''), 'is_parent' => true,
                ]);
            }
            if ($parentId <= 0) {
                throw new InvalidArgumentException('Choose a parent, or fill in the name and password of a new one.');
            }
            ClassManagement::addChild($ctx, $parentId, $childId);
            break;
        case 'remove':
            ClassManagement::removeChild($ctx, $parentId, $childId);
            break;
        default:
            throw new InvalidArgumentException('Unknown action.');
    }
    echo json_encode(['ok' => true]);
} catch (Throwable $e) {
    $fail($e->getMessage());
}
