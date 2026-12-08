<?php
// Evaluates the forms on admin/classes.php: add, change or delete a class,
// and save who is in which class and who teaches.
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
            $msg = 'Class added. Open it to add students, or tick its teacher below.';
            break;
        case 'update':
            ClassManagement::update($ctx, $id, (string)($_POST['name'] ?? ''), (string)($_POST['code'] ?? ''));
            $msg = 'Class saved.';
            break;
        case 'delete':
            ClassManagement::delete($ctx, $id);
            $msg = 'Class deleted.';
            break;
        case 'assign':
            $changed = ClassManagement::assignMany($ctx,
                is_array($_POST['class'] ?? null) ? $_POST['class'] : [],
                is_array($_POST['teacher'] ?? null) ? $_POST['teacher'] : []);
            $msg = $changed === 0 ? 'Nothing changed.' : ($changed === 1 ? '1 person changed.' : $changed . ' people changed.');
            break;
        default:
            throw new InvalidArgumentException('Unknown action.');
    }
    header('Location: /admin/classes.php?msg=' . urlencode($msg));
} catch (Throwable $e) {
    header('Location: /admin/classes.php?err=' . urlencode($e->getMessage()));
}
exit;
