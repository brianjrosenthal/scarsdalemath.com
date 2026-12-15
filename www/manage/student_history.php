<?php
// Everything one student has done, with their times: for a teacher of their
// class, their parent, and admins (ClassManagement::canSeeWorkOf()). Reached
// from the class's roster and from the student's page.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/Avatars.php';
require_once __DIR__ . '/../lib/SiteUI.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$userId = (int)($_GET['user_id'] ?? 0);
$student = $userId > 0 ? UserManagement::findById($userId) : null;

if ($student === null || !ClassManagement::canSeeWorkOf($ctx, $userId)) {
    header_html('History'); ?>
    <div class="page-head"><h2>History</h2></div>
    <p class="error">You can see the history of the students of a class you teach, and of your own children.</p>
    <?php footer_html();
    return;
}
$classId = (int)ClassManagement::classIdOf($userId);
$class = $classId > 0 ? ClassManagement::findById($classId) : null;
$name = trim($student['first_name'] . ' ' . $student['last_name']);

header_html($name);
?>
<div class="page-head">
  <h2><?= Avatars::svg((string)($student['avatar'] ?? ''), 40, $student['first_name']) ?> <?=h($name)?></h2>
  <div class="actions">
    <?php if (ClassManagement::canManageStudent($ctx, $userId) && $userId !== $ctx->id): ?><a class="button" href="/manage/student_edit.php?user_id=<?= $userId ?>">Edit</a><?php endif; ?>
    <?php if ($class !== null && ClassManagement::canManage($ctx, $classId)): ?><a class="button" href="/manage/class.php?class_id=<?= $classId ?>">Back to <?=h($class['name'])?></a><?php endif; ?>
  </div>
</div>
<p class="small"><?=h(UserManagement::gradeLabel(UserManagement::gradeOf($student)))?></p>
<?= LightningUI::workHtml($student) ?>
<?php footer_html();
