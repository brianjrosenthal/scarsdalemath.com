<?php
// A class's roster, for its teachers (and for admins, who can open any class):
// who is in it, and add a student, a parent or another teacher. A student's
// name, grade, password and games are changed on manage/student_edit.php, a
// parent's children too; what a student has done is manage/student_history.php. An admin also says here
// who teaches the class, and moves an account in from another class.
// Evaluates to manage/class_eval.php.
// Which class: ?class_id= if it is one of theirs; else the class whose address
// the request is on; else the first class they teach. Someone who teaches
// several gets links to the others.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/Avatars.php';
require_once __DIR__ . '/../lib/TeamContestManagement.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$msg = $_GET['msg'] ?? null;
$err = $_GET['err'] ?? null;

$taught = ClassManagement::classesTaughtBy($ctx->id);
$hostClass = ClassManagement::ofRequestHost();
$classId = null;
if (isset($_GET['class_id'])) {
    $classId = (int)$_GET['class_id'];
} elseif ($hostClass !== null && ClassManagement::canManage($ctx, (int)$hostClass['id'])) {
    $classId = (int)$hostClass['id'];
} else {
    $classId = $taught[0] ?? ($ctx->admin ? ClassManagement::classIdOf($ctx->id) : null);
}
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
// An account whose grade is "Teacher" is a teacher, whether or not it has been given this class to run.
$students = array_values(array_filter($members, static fn(array $m): bool => !$m['is_teacher'] && !$m['teaches_elsewhere'] && !$m['is_parent'] && $m['grade'] !== UserManagement::TEACHER_GRADE));
$teacherAccounts = array_values(array_filter($members, static fn(array $m): bool => !$m['is_teacher'] && !$m['teaches_elsewhere'] && $m['grade'] === UserManagement::TEACHER_GRADE));
// Everyone who is a parent here: the class's parent accounts, and whoever has a child among its students (a teacher, a parent of another class).
$parents = ClassManagement::parentsOfClass($classId);
$teachers = array_values(array_filter($members, static fn(array $m): bool => $m['is_teacher']));
// Their home class is this one, but they teach only other classes: not students here.
$elsewhere = array_values(array_filter($members, static fn(array $m): bool => $m['teaches_elsewhere']));
$room = ClassManagement::MAX_STUDENTS - count($students);

header_html($class['name']);
?>
<?php $classHost = ClassManagement::hostFor($class); ?>
<div class="page-head">
  <h2><?=h($class['name'])?></h2>
  <div class="actions">
    <button type="button" class="button primary" data-open-dialog="add-someone">Add someone</button>
    <?php if ($classHost !== ''): ?><a class="button" href="https://<?=h($classHost)?>/">View Class Site</a><?php endif; ?>
    <a class="button" href="/manage/class_activity.php?class_id=<?= $classId ?>">Recent Activity</a>
    <?php if (TeamContestManagement::isAvailable()): ?><a class="button" href="/manage/contest.php?class_id=<?= $classId ?>">Team competition</a><?php endif; ?>
    <?php if (count($taught) > 1): ?><a class="button" href="/manage/classes.php">My Classes</a><?php endif; ?>
    <?php if ($ctx->admin): ?><a class="button" href="/admin/classes.php">All classes</a><?php endif; ?>
  </div>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>
<?php if ($classHost !== ''): ?>
<p class="small">This class's address is <b><a href="https://<?=h($classHost)?>/"><?=h($classHost)?></a></b>. To sign in, a student goes there, picks their name, and types their password.</p>
<?php else: ?>
<p class="small">Class code: <b><?=h($class['code'])?></b>. To sign in, a student picks <b><?=h($class['name'])?></b>, then their name, and types their password.</p>
<?php endif; ?>

<div class="card">
  <h3>Students (<?= count($students) ?>)</h3>
  <?php if ($students === []): ?>
    <p class="small">No students yet. "Add someone" adds the first one.</p>
  <?php else: ?>
    <div class="table-scroll"><table class="list">
      <thead><tr><th></th><th>Name</th><th>Grade</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($students as $s): $edit = '/manage/student_edit.php?class_id=' . $classId . '&user_id=' . $s['id']; ?>
          <tr>
            <td><?= Avatars::svg($s['avatar'], 36, $s['first_name']) ?></td>
            <td>
              <?php if (ClassManagement::canManageStudent($ctx, $s['id'])): ?><a href="<?=h($edit)?>"><b><?=h($s['first_name'] . ' ' . $s['last_name'])?></b></a><?php else: ?><?=h($s['first_name'] . ' ' . $s['last_name'])?><?php endif; ?>
              <?= $s['is_admin'] ? ' <span class="small">(admin)</span>' : '' ?><?= !$s['has_password'] ? ' <span class="small">(no password yet)</span>' : '' ?>
            </td>
            <td><?=h(UserManagement::gradeLabel($s['grade']))?></td>
            <td><a href="/manage/student_history.php?user_id=<?= $s['id'] ?>">History</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <p class="small">A student's name leads to their page: name, grade, password, and which games they are given. "History" is everything they have done, with their times.</p>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Parents (<?= count($parents) ?>)</h3>
  <?php if ($parents === []): ?>
    <p class="small">No parents yet. "Add someone" adds one; or add a parent from a student's page.</p>
  <?php else: ?>
    <div class="table-scroll"><table class="list">
      <thead><tr><th>Name</th><th>Children</th></tr></thead>
      <tbody>
        <?php foreach ($parents as $p): $children = $p['children']; ?>
          <tr>
            <td><?php if (ClassManagement::canManageStudent($ctx, $p['id'])): ?><a href="/manage/student_edit.php?user_id=<?= $p['id'] ?>"><b><?=h($p['first_name'] . ' ' . $p['last_name'])?></b></a><?php else: ?><b><?=h($p['first_name'] . ' ' . $p['last_name'])?></b><?php endif; ?><?= $p['id'] === $ctx->id ? ' <span class="small">(you)</span>' : '' ?><?= !$p['is_parent'] ? ' <span class="small">(teacher)</span>' : '' ?><?= !$p['home'] ? ' <span class="small">(from another class)</span>' : '' ?><?= !$p['has_password'] ? ' <span class="small">(no password yet)</span>' : '' ?></td>
            <td><?= $children === [] ? '<span class="small">none chosen yet</span>' : h(implode(', ', $children)) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Teachers (<?= count($teachers) + count($teacherAccounts) ?>)</h3>
  <?php if ($teachers === [] && $teacherAccounts === []): ?>
    <p class="small">This class has no teacher yet.</p>
  <?php else: ?>
    <div class="table-scroll"><table class="list">
      <tbody>
      <?php foreach ($teachers as $t): ?>
        <tr>
          <td><?php if ($ctx->admin): ?><a href="/manage/student_edit.php?user_id=<?= $t['id'] ?>"><b><?=h($t['first_name'] . ' ' . $t['last_name'])?></b></a><?php else: ?><?=h($t['first_name'] . ' ' . $t['last_name'])?><?php endif; ?><?= $t['id'] === $ctx->id ? ' <span class="small">(you)</span>' : '' ?><?= $t['is_admin'] ? ' <span class="small">(admin)</span>' : '' ?><?= !$t['home'] ? ' <span class="small">(from another class)</span>' : '' ?></td>
          <?php if ($ctx->admin): ?>
          <td>
            <form method="post" action="/manage/class_eval.php">
              <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
              <input type="hidden" name="action" value="teacher">
              <input type="hidden" name="class_id" value="<?= $classId ?>">
              <input type="hidden" name="user_id" value="<?= $t['id'] ?>">
              <input type="hidden" name="is_teacher" value="0">
              <button type="submit" class="button small">Remove as a teacher of this class</button>
            </form>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      <?php foreach ($teacherAccounts as $t): ?>
        <tr>
          <td><?php if (ClassManagement::canManageStudent($ctx, $t['id'])): ?><a href="/manage/student_edit.php?user_id=<?= $t['id'] ?>"><b><?=h($t['first_name'] . ' ' . $t['last_name'])?></b></a><?php else: ?><?=h($t['first_name'] . ' ' . $t['last_name'])?><?php endif; ?>
            <span class="small">(does not run this class<?= !$t['has_password'] ? '; no password yet' : '' ?>)</span></td>
          <?php if ($ctx->admin): ?>
          <td>
            <form method="post" action="/manage/class_eval.php">
              <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
              <input type="hidden" name="action" value="teacher">
              <input type="hidden" name="class_id" value="<?= $classId ?>">
              <input type="hidden" name="user_id" value="<?= $t['id'] ?>">
              <input type="hidden" name="is_teacher" value="1">
              <button type="submit" class="button small">Let them run this class</button>
            </form>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
  <?php if ($elsewhere !== []): ?>
    <p class="small">Also in this class, and teaching another one (so not counted as students here): <?=h(implode(', ', array_map(static fn(array $m): string => $m['first_name'] . ' ' . $m['last_name'], $elsewhere)))?>.</p>
  <?php endif; ?>
  <?php if ($ctx->admin): ?>
    <form method="post" action="/manage/class_eval.php" class="inline-form" style="margin-top:10px">
      <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
      <input type="hidden" name="action" value="teacher">
      <input type="hidden" name="class_id" value="<?= $classId ?>">
      <input type="hidden" name="is_teacher" value="1">
      <?= ApplicationUI::userPickerHtml('user_id', ['placeholder' => 'Add a teacher: type a name', 'required' => true, 'not_teaching' => $classId]) ?>
      <button type="submit" class="button">Add as a teacher</button>
    </form>
    <p class="small">Someone can teach several classes, and stays in their own class when they are added here. A teacher of any class is left off the leaderboards.</p>
  <?php endif; ?>
  <p class="small">A teacher changes their own name and password under their profile. <?= $ctx->admin ? 'Only an admin (you) can say who teaches a class; a teacher\'s name leads to their page, where you can make them a parent instead.' : 'Only an admin can say who teaches a class, or move someone out of it.' ?></p>
</div>

<?php if ($ctx->admin): ?>
<div class="card">
  <h3>Move someone into this class</h3>
  <form method="post" action="/manage/class_eval.php" class="inline-form">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="move">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <?= ApplicationUI::userPickerHtml('user_id', ['placeholder' => 'Type a name', 'label' => 'Who to move', 'required' => true, 'not_home' => $classId]) ?>
    <label class="inline"><input type="checkbox" name="is_teacher" value="1"> as a teacher</label>
    <button type="submit" class="button">Move here</button>
  </form>
  <p class="small">This changes which class the account belongs to: it takes them out of the class they are in now. Their puzzles, times and trophies come with them. (To have a teacher teach this class as well as their own, use "Add as a teacher" above instead.)</p>
</div>
<?php endif; ?>
<dialog id="add-someone" class="modal wide">
  
  <form method="post" action="/manage/class_eval.php" class="stack" autocomplete="off">
    <h3>Add someone to <?=h($class['name'])?></h3>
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
      <label>Who is it?
        <select name="role">
          <option value="student" selected>A student</option>
          <option value="parent">A parent (the grade is not used)</option>
          <option value="teacher">Another teacher of the class</option>
        </select>
      </label>
    </div>
    <p class="small"><?= $room > 0
        ? 'Room for ' . $room . ' more ' . ($room === 1 ? 'student' : 'students') . ' (a class holds ' . ClassManagement::MAX_STUDENTS . ').'
        : 'The class is full: it has ' . ClassManagement::MAX_STUDENTS . ' students. You can still add a parent or a teacher.' ?>
      A parent is on no leaderboard and sees what their children have done; another teacher can add people and set passwords too.</p>
    <div class="actions"><button type="submit" class="button primary">Add to the class</button><button type="button" class="button" data-close-dialog>Cancel</button></div>
  </form>
</dialog>
<?php footer_html();
