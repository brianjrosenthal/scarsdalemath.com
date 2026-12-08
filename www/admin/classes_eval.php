<?php
// Evaluates the forms on admin/classes.php: add, change or delete a class.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
Application::init();
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/classes.php');
    exit;
}
require_csrf();

$ctx = UserContext::getLoggedInUserContext();
$id = (int)($_POST['id'] ?? 0);

try {
    switch ((string)($_POST['action'] ?? '')) {
        case 'create':
            ClassManagement::create($ctx, (string)($_POST['name'] ?? ''), (string)($_POST['code'] ?? ''));
            $msg = 'Class added. Open it to add its teacher and students.';
            break;
        case 'update':
            ClassManagement::update($ctx, $id, (string)($_POST['name'] ?? ''), (string)($_POST['code'] ?? ''));
            $msg = 'Class saved.';
            break;
        case 'delete':
            ClassManagement::delete($ctx, $id);
            $msg = 'Class deleted.';
            break;
        default:
            throw new InvalidArgumentException('Unknown action.');
    }
    header('Location: /admin/classes.php?msg=' . urlencode($msg));
} catch (Throwable $e) {
    header('Location: /admin/classes.php?err=' . urlencode($e->getMessage()));
}
exit;
