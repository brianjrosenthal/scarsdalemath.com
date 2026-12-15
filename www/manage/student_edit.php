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
// A grown-up who runs no class (grade "Teacher"): no games to choose and no history, like a teacher.
$teacherAccount = !$isParent && UserManagement::isTeacherGrade($student);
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
    <?php if (!$isParent && !$isTeacher && !$teacherAccount): ?><a class="button" href="/manage/student_history.php?user_id=<?= $userId ?>">History</a><?php endif; ?>
    <a class="button" href="<?=h($back)?>">Back to <?=h($class['name'])?></a>
  </div>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>

<div class="card">
  <h3><?= $isParent || $isTeacher ? 'Name and email' : ($teacherAccount ? 'Name, email and grade' : 'Name and grade') ?></h3>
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
      <?php if ($isParent || $isTeacher || $teacherAccount): ?>
      <label>Email
        <input type="email" name="email" value="<?=h((string)($student['email'] ?? ''))?>" maxlength="255" autocomplete="off" placeholder="optional">
      </label>
      <?php endif; ?>
      <?php if ($isParent || $isTeacher): ?>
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

<?php if ($ctx->admin && $isTeacher): ?>
<div class="card">
  <h3>Teacher</h3>
  <p class="small"><?=h($student['first_name'])?> teaches <?=h(implode(', ', array_map(static fn(int $id): string => (string)(ClassManagement::findById($id)['name'] ?? ''), ClassManagement::classesTaughtBy($userId))))?>.
    Making them a parent takes them off the teachers of every class: they keep their account and stay off the leaderboards, and can no longer add people or set passwords. (A teacher can have children too, below, without this.)</p>
  <form method="post" action="/manage/class_eval.php">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="make_parent">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <input type="hidden" name="user_id" value="<?= $userId ?>">
    <input type="hidden" name="from" value="student">
    <button type="submit" class="button" data-confirm="Make <?=h($student['first_name'])?> a parent, and no longer a teacher?">Make a parent instead</button>
  </form>
</div>
<?php endif; ?>
<?php if ($isParent || $isTeacher || $teacherAccount):       // any grown-up can have children: a teacher can be a parent too
    $children = ClassManagement::childrenOf($userId);
    $childIds = array_map(static fn(array $c): int => (int)$c['id'], $children);
    // Who can still be added: the students, not theirs yet, of every class the viewer teaches and of this one. By class.
    $canAdd = [];
    foreach (array_unique([$classId, ...ClassManagement::classesTaughtBy($ctx->id)]) as $ofClass) {
        $theClass = ClassManagement::findById((int)$ofClass);
        if ($theClass === null || !ClassManagement::canManage($ctx, (int)$ofClass)) {
            continue;
        }
        $there = array_values(array_filter(ClassManagement::membersOf((int)$ofClass), static fn(array $m): bool =>
            $m['home'] && !$m['is_teacher'] && !$m['teaches_elsewhere'] && !$m['is_parent'] && $m['grade'] !== UserManagement::TEACHER_GRADE && !in_array($m['id'], $childIds, true)));
        if ($there !== []) {
            $canAdd[(string)$theClass['name']] = $there;
        }
    }
    ksort($canAdd); ?>
<div class="card">
  <div class="page-head">
    <h3>Children</h3>
    <?php if ($canAdd !== []): ?><button type="button" class="button primary" data-open-dialog="add-child">Add a child</button><?php endif; ?>
  </div>
  <?php if ($children === []): ?>
    <p class="small">None yet. <?=h($student['first_name'])?> will see what their children have done, under "My Children".</p>
  <?php else: ?>
    <div class="table-scroll"><table class="list">
      <tbody>
        <?php foreach ($children as $c): $childName = trim($c['first_name'] . ' ' . $c['last_name']); ?>
          <tr>
            <td><?= Avatars::svg((string)($c['avatar'] ?? ''), 32, $c['first_name']) ?> <a href="/manage/student_edit.php?user_id=<?= (int)$c['id'] ?>"><b><?=h($childName)?></b></a>
              <span class="small"><?=h(UserManagement::gradeLabel(UserManagement::gradeOf($c)))?></span></td>
            <td>
              <?php if (ClassManagement::canManageStudent($ctx, (int)$c['id'])): ?>
              <form method="post" action="/manage/parent_child_ajax.php" data-ajax-form>
                <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="parent_id" value="<?= $userId ?>">
                <input type="hidden" name="child_id" value="<?= (int)$c['id'] ?>">
                <button type="submit" class="button small danger" data-confirm="Are you sure? <?=h($childName)?> will no longer be listed as <?=h($student['first_name'])?>'s child.">Remove</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>
<dialog id="add-child" class="modal">
  <form method="post" action="/manage/parent_child_ajax.php" class="stack" data-ajax-form>
    <h3>Add a child of <?=h($student['first_name'])?></h3>
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="parent_id" value="<?= $userId ?>">
    <label>Which student?
      <select name="child_id" required>
        <option value="">Choose a student</option>
        <?php foreach ($canAdd as $className => $there): ?>
          <?php if (count($canAdd) > 1): ?><optgroup label="<?=h($className)?>"><?php endif; ?>
          <?php foreach ($there as $s): ?>
            <option value="<?= $s['id'] ?>"><?=h($s['first_name'] . ' ' . $s['last_name'])?></option>
          <?php endforeach; ?>
          <?php if (count($canAdd) > 1): ?></optgroup><?php endif; ?>
        <?php endforeach; ?>
      </select>
    </label>
    <p class="error" data-ajax-error hidden></p>
    <div class="actions">
      <button type="submit" class="button primary">Add</button>
      <button type="button" class="button" data-close-dialog>Cancel</button>
    </div>
  </form>
</dialog>
<?php endif; ?>
<?php if (!$isParent && !$isTeacher && !$teacherAccount): ?>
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
    $parentIds = array_map(static fn(array $p): int => (int)$p['id'], $parents);
    $mayLink = ClassManagement::canManageStudent($ctx, $userId); ?>
<div class="card">
  <div class="page-head">
    <h3>Parents</h3>
    <button type="button" class="button primary" data-open-dialog="add-parent">Add a parent</button>
  </div>
  <?php if ($parents === []): ?>
    <p class="small">None yet. A parent sees what <?=h($student['first_name'])?> has done, under "My Children".</p>
  <?php else: ?>
    <div class="table-scroll"><table class="list">
      <tbody>
        <?php foreach ($parents as $p): $parentName = trim($p['first_name'] . ' ' . $p['last_name']); $mayChange = ClassManagement::canManageStudent($ctx, (int)$p['id']); ?>
          <tr>
            <td><?php if ($mayChange): ?><a href="/manage/student_edit.php?user_id=<?= (int)$p['id'] ?>"><b><?=h($parentName)?></b></a><?php else: ?><b><?=h($parentName)?></b><?php endif; ?></td>
            <td>
              <?php if ($mayLink): ?>
              <form method="post" action="/manage/parent_child_ajax.php" data-ajax-form>
                <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="parent_id" value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="child_id" value="<?= $userId ?>">
                <button type="submit" class="button small danger" data-confirm="Are you sure? <?=h($parentName)?> will no longer be listed as <?=h($student['first_name'])?>'s parent.">Remove</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>
<dialog id="add-parent" class="modal">
  <form method="post" action="/manage/parent_child_ajax.php" class="stack" data-ajax-form>
    <h3>Add a parent of <?=h($student['first_name'])?></h3>
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="child_id" value="<?= $userId ?>">
    <label>Someone who has an account
      <?= ApplicationUI::userPickerHtml('parent_id', ['placeholder' => 'Type a parent\'s name', 'url' => '/manage/parent_search_ajax.php?child=' . $userId]) ?>
    </label>
    <p class="small">Any parent or teacher, of any class. Or, for a parent who has no account yet, make one in <?=h($class['name'])?>:</p>
    <div class="grid form-grid">
      <label>First name
        <input type="text" name="first_name" maxlength="100" autocomplete="off">
      </label>
      <label>Last name
        <input type="text" name="last_name" maxlength="100" autocomplete="off">
      </label>
    </div>
    <div class="grid form-grid">
      <label>Email
        <input type="email" name="email" maxlength="255" autocomplete="off" placeholder="optional">
      </label>
      <label>Password
        <input type="text" name="password" maxlength="200" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="at least <?= ClassManagement::MIN_PASSWORD_CHARS ?> characters">
      </label>
    </div>
    <p class="error" data-ajax-error hidden></p>
    <div class="actions">
      <button type="submit" class="button primary">Add</button>
      <button type="button" class="button" data-close-dialog>Cancel</button>
    </div>
  </form>
</dialog>
<?php endif; ?>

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

<?php if ($ctx->admin && !$isTeacher && ($isParent || $teacherAccount)):     // only a grown-up's account: never a student's ?>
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
