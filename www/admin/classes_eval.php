<?php
// Evaluates the forms of admin/class_edit.php: add, change or delete a class.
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
$action = (string)($_POST['action'] ?? '');
$name = (string)($_POST['name'] ?? '');
$code = (string)($_POST['code'] ?? '');

try {
    switch ($action) {
        case 'create':
            $id = ClassManagement::create($ctx, $name, $code);
            if (is_string($_POST['curriculum'] ?? null) && $_POST['curriculum'] !== '') {
                ClassManagement::update($ctx, $id, $name, (string)ClassManagement::findById($id)['code'], $_POST['curriculum']);
            }
            // On to the new class's own page, to add its teacher and students.
            header('Location: /manage/class.php?class_id=' . $id . '&msg=' . urlencode('Class added. Add its teacher and students here.'));
            exit;
        case 'update':
            ClassManagement::update($ctx, $id, $name, $code, is_string($_POST['curriculum'] ?? null) ? $_POST['curriculum'] : null);
            header('Location: /admin/classes.php?msg=' . urlencode('Class saved.'));
            exit;
        case 'delete':
            ClassManagement::delete($ctx, $id);
            header('Location: /admin/classes.php?msg=' . urlencode('Class deleted.'));
            exit;
        default:
            throw new InvalidArgumentException('Unknown action.');
    }
} catch (Throwable $e) {
    // Back to the form it came from, with what was typed.
    $back = $action === 'delete' ? ['id' => $id] : array_filter(['id' => $id ?: null, 'name' => $name, 'code' => $code, 'curriculum' => is_string($_POST['curriculum'] ?? null) ? $_POST['curriculum'] : null], static fn($v) => $v !== null);
    header('Location: /admin/class_edit.php?' . http_build_query($back + ['err' => $e->getMessage()]));
}
exit;
