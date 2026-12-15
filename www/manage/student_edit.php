<?php
// One student of a class: their name, grade and password, and which lightning
// game, puzzles and algebra course they are given, for a teacher of the class
// (and for admins, who can also make them a teacher of it). A parent of the
// class has the same page, with their children on it in place of the games.
// Reached from the class's roster (manage/class.php); evaluates to
// manage/class_eval.php.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/Avatars.php';
require_once __DIR__ . '/../lib/SiteUI.php';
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
$isParent = UserManagement::isParent($student);
$defaults = UserManagement::defaultsOf($student);
// "By grade" says what that comes to for this student.
$plain = ['lightning_course' => '', 'puzzle_curriculum' => '', 'algebra_course' => ''] + $student;
$byGradeLightning = SiteUI::lightningCourseFor($plain);
$byGradeAlgebra = SiteUI::algebraCourseFor($plain);
$byGradePuzzles = PuzzleGameManagement::curriculaFor($plain)[0];
$lightningName = static fn(string $key): string => $key === 'lightning' ? SiteUI::LIGHTNING_SECTION_NAME : AlgebraCourses::name($key);

header_html($name);
?>
<div class="page-head">
  <h2><?= Avatars::svg((string)($student['avatar'] ?? ''), 40, $student['first_name']) ?> <?=h($name)?></h2>
  <div class="actions">
    <?php if (!$isParent): ?><a class="button" href="/manage/student_history.php?user_id=<?= $userId ?>">History</a><?php endif; ?>
    <a class="button" href="<?=h($back)?>">Back to <?=h($class['name'])?></a>
  </div>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>

<div class="card">
  <h3><?= $isParent ? 'Name' : 'Name and grade' ?></h3>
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
      <?php if ($isParent): ?>
        <input type="hidden" name="grade" value="<?= $grade ?>">
      <?php else: ?>
      <label>Grade
        <select name="grade">
          <?php foreach (UserManagement::GRADES as $g => $gradeName): ?>
            <option value="<?= $g ?>" <?= $g === $grade ? 'selected' : '' ?>><?=h($gradeName)?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php endif; ?>
    </div>
    <div class="actions"><button type="submit" class="button primary">Save</button></div>
  </form>
</div>

<?php if ($isParent):
    $children = array_map(static fn(array $c): int => (int)$c['id'], ClassManagement::childrenOf($userId));
    $students = array_values(array_filter(ClassManagement::membersOf($classId), static fn(array $m): bool => !$m['is_teacher'] && !$m['teaches_elsewhere'] && !$m['is_parent'] && $m['grade'] !== UserManagement::TEACHER_GRADE)); ?>
<div class="card">
  <h3>Children</h3>
  <p class="small"><?=h($student['first_name'])?> sees what these students have done, under "My Children".</p>
  <?php if ($students === []): ?>
    <p class="small">This class has no students yet.</p>
  <?php else: ?>
  <form method="post" action="/manage/class_eval.php" class="stack">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="children">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <input type="hidden" name="user_id" value="<?= $userId ?>">
    <input type="hidden" name="from" value="student">
    <div class="check-list">
      <?php foreach ($students as $s): ?>
        <label><input type="checkbox" name="children[]" value="<?= $s['id'] ?>" <?= in_array($s['id'], $children, true) ? 'checked' : '' ?>> <?=h($s['first_name'] . ' ' . $s['last_name'])?></label>
      <?php endforeach; ?>
    </div>
    <div class="actions"><button type="submit" class="button primary">Save</button></div>
  </form>
  <?php endif; ?>
</div>
<?php else: ?>
<div class="card">
  <h3>Games</h3>
  <p class="small">What <?=h($student['first_name'])?>'s "Lightning Skills", "Puzzles" and algebra links lead to. "By grade" is what their grade gives them.</p>
  <form method="post" action="/manage/class_eval.php" class="stack">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="defaults">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <input type="hidden" name="user_id" value="<?= $userId ?>">
    <input type="hidden" name="from" value="student">
    <div class="grid form-grid">
      <label>Default lightning
        <select name="lightning">
          <option value="">By grade (<?=h($lightningName($byGradeLightning ?? 'lightning'))?>)</option>
          <?php foreach (UserManagement::LIGHTNING_CHOICES as $key): ?>
            <option value="<?=h($key)?>" <?= $defaults['lightning'] === $key ? 'selected' : '' ?>><?=h($lightningName($key))?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Default puzzles
        <select name="puzzles">
          <option value="">By grade (<?=h(PuzzleGameSkills::CURRICULA[$byGradePuzzles]['title'])?>)</option>
          <?php foreach (PuzzleGameSkills::CURRICULA as $key => $curriculum): ?>
            <option value="<?=h($key)?>" <?= $defaults['puzzles'] === $key ? 'selected' : '' ?>><?=h($curriculum['title'])?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Default algebra
        <select name="algebra">
          <option value="">By grade (<?=h($byGradeAlgebra !== null ? AlgebraCourses::name($byGradeAlgebra) : 'none')?>)</option>
          <?php foreach (UserManagement::ALGEBRA_CHOICES as $key): ?>
            <option value="<?=h($key)?>" <?= $defaults['algebra'] === $key ? 'selected' : '' ?>><?=h($key === 'none' ? 'None' : AlgebraCourses::name($key))?></option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>
    <div class="actions"><button type="submit" class="button primary">Save</button></div>
  </form>
</div>
<?php
    $parents = ClassManagement::parentsOf($userId);
    if ($parents !== []): ?>
<p class="small">Parents: <?php foreach ($parents as $i => $p): ?><?= $i > 0 ? ', ' : '' ?><a href="/manage/student_edit.php?user_id=<?= (int)$p['id'] ?>"><?=h(trim($p['first_name'] . ' ' . $p['last_name']))?></a><?php endforeach; ?></p>
<?php endif; endif; ?>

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

<?php if ($ctx->admin && !$isTeacher && !$isParent): ?>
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
