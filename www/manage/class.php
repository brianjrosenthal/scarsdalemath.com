<?php
// A class's roster, for its teachers (and for admins, who can open any class
// with ?class_id=): who is in it, add a student or another teacher, and set a
// student's name, grade and password. An admin also says here who is a
// teacher, and moves an account in from another class. Evaluates to manage/class_eval.php.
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
<?php $classHost = ClassManagement::hostFor($class); ?>
<?php if ($classHost !== ''): ?>
<p class="small">This class's address is <b><a href="https://<?=h($classHost)?>/"><?=h($classHost)?></a></b>. To sign in, a student goes there, picks their name, and types their password.</p>
<?php else: ?>
<p class="small">Class code: <b><?=h($class['code'])?></b>. To sign in, a student picks <b><?=h($class['name'])?></b>, then their name, and types their password.</p>
<?php endif; ?>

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
      <thead><tr><th></th><th>Name and grade</th><th>Actions</th></tr></thead>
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
              <div class="row-actions">
              <?php if ($ctx->admin): ?>
              <form method="post" action="/manage/class_eval.php">
                <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                <input type="hidden" name="action" value="teacher">
                <input type="hidden" name="class_id" value="<?= $classId ?>">
                <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
                <input type="hidden" name="is_teacher" value="1">
                <button type="submit" class="button small">Make a teacher</button>
              </form>
              <?php endif; ?>
              <?php if ($mine): ?>
              <?php // "Set password" opens the box to type it in: a <details>, so it needs no script. ?>
              <details class="reveal">
                <summary class="button small"><?= $s['has_password'] ? 'Set password' : 'Set password (none yet)' ?></summary>
                <form method="post" action="/manage/class_eval.php" class="inline-form" autocomplete="off">
                  <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                  <input type="hidden" name="action" value="password">
                  <input type="hidden" name="class_id" value="<?= $classId ?>">
                  <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
                  <input type="text" name="password" minlength="<?= ClassManagement::MIN_PASSWORD_CHARS ?>" maxlength="200" required placeholder="New password" aria-label="New password for <?=h($s['first_name'])?>" autocomplete="off" autocapitalize="off" spellcheck="false" style="max-width:170px">
                  <button type="submit" class="button small primary">Save password</button>
                </form>
              </details>
              <?php endif; ?>
              </div>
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
    <div class="table-scroll"><table class="list">
      <tbody>
      <?php foreach ($teachers as $t): ?>
        <tr>
          <td><?=h($t['first_name'] . ' ' . $t['last_name'])?><?= $t['id'] === $ctx->id ? ' <span class="small">(you)</span>' : '' ?><?= $t['is_admin'] ? ' <span class="small">(admin)</span>' : '' ?></td>
          <?php if ($ctx->admin): ?>
          <td>
            <form method="post" action="/manage/class_eval.php">
              <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
              <input type="hidden" name="action" value="teacher">
              <input type="hidden" name="class_id" value="<?= $classId ?>">
              <input type="hidden" name="user_id" value="<?= $t['id'] ?>">
              <input type="hidden" name="is_teacher" value="0">
              <button type="submit" class="button small">Make a student</button>
            </form>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
  <p class="small">A teacher changes their own name and password under their profile. <?= $ctx->admin ? 'Only an admin (you) can say who is a teacher.' : 'Only an admin can say who is a teacher, or move someone out of the class.' ?></p>
</div>

<?php if ($ctx->admin):
    $inClass = array_column($members, 'id');
    $classOfUser = ClassManagement::classesByUser();
    $others = array_values(array_filter(UserManagement::listUsers(), static fn(array $u): bool => !in_array((int)$u['id'], $inClass, true)));
    usort($others, static fn(array $a, array $b): int => strcasecmp($a['first_name'] . ' ' . $a['last_name'], $b['first_name'] . ' ' . $b['last_name']));
    if ($others !== []): ?>
<div class="card">
  <h3>Move someone into this class</h3>
  <form method="post" action="/manage/class_eval.php" class="inline-form">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="move">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <select name="user_id" required aria-label="Who to move">
      <option value="">Choose an account</option>
      <?php foreach ($others as $o): ?>
        <option value="<?= (int)$o['id'] ?>"><?=h(trim($o['first_name'] . ' ' . $o['last_name']))?> (<?=h($classOfUser[(int)$o['id']]['name'] ?? 'no class')?>)</option>
      <?php endforeach; ?>
    </select>
    <label class="inline"><input type="checkbox" name="is_teacher" value="1"> as a teacher</label>
    <button type="submit" class="button">Move here</button>
  </form>
  <p class="small">An account is in one class at a time, so this takes them out of the class they are in now. Their puzzles, times and trophies come with them.</p>
</div>
<?php endif; endif; ?>
<?php footer_html();
