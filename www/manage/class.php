<?php
// A class's roster, for its teachers (and for admins, who can open any class
// with ?class_id=): who is in it, add a student or another teacher, and set a
// student's name, grade and password. Evaluates to manage/class_eval.php.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/Avatars.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$msg = $_GET['msg'] ?? null;
$err = $_GET['err'] ?? null;

// A teacher sees the class they teach; an admin, the class asked for, else their own.
$classId = $ctx->admin && isset($_GET['class_id']) ? (int)$_GET['class_id'] : (ClassManagement::classTaughtBy($ctx->id) ?? ($ctx->admin ? ClassManagement::classIdOf($ctx->id) : null));
$class = $classId !== null ? ClassManagement::findById((int)$classId) : null;

if ($class === null || !ClassManagement::canManage($ctx, (int)$class['id'])) {
    header_html('My class'); ?>
    <div class="page-head"><h2>My class</h2></div>
    <?php if (!ClassManagement::isAvailable()): ?>
      <p class="error">Classes are not set up yet.</p>
    <?php else: ?>
      <p class="error">This page is for the teachers of a class.</p>
    <?php endif;
    footer_html();
    return;
}

$classId = (int)$class['id'];
$members = ClassManagement::membersOf($classId);
$students = array_values(array_filter($members, static fn(array $m): bool => !$m['is_teacher']));
$teachers = array_values(array_filter($members, static fn(array $m): bool => $m['is_teacher']));
$room = ClassManagement::MAX_STUDENTS - count($students);
$back = '/manage/class.php' . ($ctx->admin ? '?class_id=' . $classId : '');

header_html($class['name']);
?>
<div class="page-head">
  <h2><?=h($class['name'])?></h2>
  <?php if ($ctx->admin): ?><a class="button" href="/admin/classes.php">All classes</a><?php endif; ?>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>
<p class="small">Class code: <b><?=h($class['code'])?></b>. To sign in, a student picks <b><?=h($class['name'])?></b>, then their name, and types their password.</p>

<div class="card">
  <h3>Add someone</h3>
  <form method="post" action="/manage/class_eval.php" class="stack" autocomplete="off">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <div class="grid form-grid">
      <label>First name
        <input type="text" name="first_name" maxlength="100" required>
      </label>
      <label>Last name
        <input type="text" name="last_name" maxlength="100" required>
      </label>
      <label>Grade
        <select name="grade">
          <?php foreach (UserManagement::GRADES as $g => $gradeName): ?>
            <option value="<?= $g ?>" <?= $g === UserManagement::DEFAULT_GRADE ? 'selected' : '' ?>><?=h($gradeName)?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Password <span class="hint">at least <?= ClassManagement::MIN_PASSWORD_CHARS ?> characters; you can see it as you type</span>
        <input type="text" name="password" minlength="<?= ClassManagement::MIN_PASSWORD_CHARS ?>" maxlength="200" required autocomplete="off" autocapitalize="off" spellcheck="false">
      </label>
    </div>
    <label class="inline">
      <input type="checkbox" name="is_teacher" value="1">
      This is another teacher of the class (they will be able to add students and set passwords too)
    </label>
    <p class="small"><?= $room > 0
        ? 'Room for ' . $room . ' more ' . ($room === 1 ? 'student' : 'students') . ' (a class holds ' . ClassManagement::MAX_STUDENTS . ').'
        : 'The class is full: it has ' . ClassManagement::MAX_STUDENTS . ' students. You can still add a teacher.' ?></p>
    <div class="actions"><button type="submit" class="button primary">Add to the class</button></div>
  </form>
</div>

<div class="card">
  <h3>Students (<?= count($students) ?>)</h3>
  <?php if ($students === []): ?>
    <p class="small">No students yet. Add the first one above.</p>
  <?php else: ?>
    <div class="table-scroll"><table class="list">
      <thead><tr><th></th><th>Name and grade</th><th>New password</th></tr></thead>
      <tbody>
        <?php foreach ($students as $s): $mine = ClassManagement::canManageStudent($ctx, $s['id']); ?>
          <tr>
            <td><?= Avatars::svg($s['avatar'], 36, $s['first_name']) ?></td>
            <td>
              <?php if ($mine): ?>
              <form method="post" action="/manage/class_eval.php" class="inline-form">
                <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="class_id" value="<?= $classId ?>">
                <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
                <input type="text" name="first_name" value="<?=h($s['first_name'])?>" maxlength="100" required aria-label="First name" style="max-width:140px">
                <input type="text" name="last_name" value="<?=h($s['last_name'])?>" maxlength="100" required aria-label="Last name" style="max-width:140px">
                <select name="grade" aria-label="Grade">
                  <?php foreach (UserManagement::GRADES as $g => $gradeName): ?>
                    <option value="<?= $g ?>" <?= $g === $s['grade'] ? 'selected' : '' ?>><?=h($gradeName)?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="button small">Save</button>
              </form>
              <?php else: ?>
                <?=h($s['first_name'] . ' ' . $s['last_name'])?><?= $s['is_admin'] ? ' <span class="small">(admin)</span>' : '' ?>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($mine): ?>
              <form method="post" action="/manage/class_eval.php" class="inline-form" autocomplete="off">
                <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                <input type="hidden" name="action" value="password">
                <input type="hidden" name="class_id" value="<?= $classId ?>">
                <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
                <input type="text" name="password" minlength="<?= ClassManagement::MIN_PASSWORD_CHARS ?>" maxlength="200" required placeholder="<?= $s['has_password'] ? 'New password' : 'No password yet' ?>" aria-label="New password for <?=h($s['first_name'])?>" autocomplete="off" autocapitalize="off" spellcheck="false" style="max-width:170px">
                <button type="submit" class="button small">Set password</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <p class="small">A password is never shown again after it is set. If a student forgets theirs, give them a new one here.</p>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Teachers (<?= count($teachers) ?>)</h3>
  <?php if ($teachers === []): ?>
    <p class="small">This class has no teacher yet.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($teachers as $t): ?>
        <li><?=h($t['first_name'] . ' ' . $t['last_name'])?><?= $t['id'] === $ctx->id ? ' <span class="small">(you)</span>' : '' ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <p class="small">A teacher changes their own name and password under their profile. Only an admin can remove someone from the class.</p>
</div>
<?php footer_html();
