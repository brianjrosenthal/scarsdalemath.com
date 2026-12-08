<?php
// One student of a class: their name, grade and password, for a teacher of
// the class (and for admins, who can also make them a teacher of it).
// Reached from the class's roster (manage/class.php); evaluates to
// manage/class_eval.php.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/Avatars.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$msg = $_GET['msg'] ?? null;
$err = $_GET['err'] ?? null;
$userId = (int)($_GET['user_id'] ?? 0);
$student = $userId > 0 ? UserManagement::findById($userId) : null;
// The class they are being looked at from: their own, whatever the link says.
$classId = $student !== null ? (int)ClassManagement::classIdOf($userId) : 0;
$class = $classId > 0 ? ClassManagement::findById($classId) : null;
$back = '/manage/class.php' . ($classId > 0 ? '?class_id=' . $classId : '');

if ($student === null || $class === null || !ClassManagement::canManageStudent($ctx, $userId)
    || (!$ctx->admin && !ClassManagement::canManage($ctx, $classId))) {
    header_html('Student'); ?>
    <div class="page-head"><h2>Student</h2><a class="button" href="/manage/class.php">Back to the class</a></div>
    <p class="error">You can only change the students of a class you teach.</p>
    <?php footer_html();
    return;
}

$name = trim($student['first_name'] . ' ' . $student['last_name']);
$hasPassword = (string)$student['password_hash'] !== '';
$isTeacher = ClassManagement::isTeacher($userId);
$grade = UserManagement::gradeOf($student);

header_html($name);
?>
<div class="page-head">
  <h2><?= Avatars::svg((string)($student['avatar'] ?? ''), 40, $student['first_name']) ?> <?=h($name)?></h2>
  <a class="button" href="<?=h($back)?>">Back to <?=h($class['name'])?></a>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>

<div class="card">
  <h3>Name and grade</h3>
  <form method="post" action="/manage/class_eval.php" class="stack">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <input type="hidden" name="user_id" value="<?= $userId ?>">
    <input type="hidden" name="from" value="student">
    <div class="grid form-grid">
      <label>First name
        <input type="text" name="first_name" value="<?=h($student['first_name'])?>" maxlength="100" required>
      </label>
      <label>Last name
        <input type="text" name="last_name" value="<?=h($student['last_name'])?>" maxlength="100" required>
      </label>
      <label>Grade
        <select name="grade">
          <?php foreach (UserManagement::GRADES as $g => $gradeName): ?>
            <option value="<?= $g ?>" <?= $g === $grade ? 'selected' : '' ?>><?=h($gradeName)?></option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>
    <div class="actions"><button type="submit" class="button primary">Save</button></div>
  </form>
</div>

<div class="card">
  <h3>Password</h3>
  <p class="small"><?= $hasPassword
      ? 'A password is never shown again after it is set. If ' . h($student['first_name']) . ' has forgotten theirs, give them a new one here.'
      : h($student['first_name']) . ' has no password yet, so cannot sign in. Set one here.' ?></p>
  <form method="post" action="/manage/class_eval.php" class="inline-form" autocomplete="off">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="password">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <input type="hidden" name="user_id" value="<?= $userId ?>">
    <input type="hidden" name="from" value="student">
    <input type="text" name="password" minlength="<?= ClassManagement::MIN_PASSWORD_CHARS ?>" maxlength="200" required placeholder="New password" aria-label="New password" autocomplete="off" autocapitalize="off" spellcheck="false">
    <button type="submit" class="button primary">Set password</button>
  </form>
  <p class="small">At least <?= ClassManagement::MIN_PASSWORD_CHARS ?> characters. You can see it as you type.</p>
</div>

<?php if ($ctx->admin && !$isTeacher): ?>
<div class="card">
  <h3>Teacher</h3>
  <p class="small">Make <?=h($student['first_name'])?> a teacher of <?=h($class['name'])?>: they will be able to add students and set passwords, and will be left off the leaderboards.</p>
  <form method="post" action="/manage/class_eval.php">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="teacher">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <input type="hidden" name="user_id" value="<?= $userId ?>">
    <input type="hidden" name="is_teacher" value="1">
    <button type="submit" class="button">Make a teacher of this class</button>
  </form>
</div>
<?php endif; ?>
<?php footer_html();
