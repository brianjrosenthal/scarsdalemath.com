<?php
// Admin: make, rename and delete classes. Everything about a class's people
// (students, teachers, passwords, moving someone in) is on its own page,
// manage/class.php ("Open the class").
// Evaluates to admin/classes_eval.php.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
Application::init();
require_admin();

$msg = $_GET['msg'] ?? null;
$err = $_GET['err'] ?? null;

header_html('Classes');

if (!ClassManagement::isAvailable()): ?>
  <div class="page-head"><h2>Classes</h2></div>
  <p class="error">Classes need a database update that has not been applied yet. Apply <code>007_classes.sql</code> under <a href="/admin/migrations.php">Admin → Migrations</a>, then come back.</p>
<?php footer_html(); return; endif;

$classes = ClassManagement::listClasses();
$unplaced = count(UserManagement::listUsers()) - count(ClassManagement::classesByUser());
?>
<div class="page-head"><h2>Classes</h2></div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>
<p class="small">Everyone is in one class. People sign in by picking their class and then their name, and the leaderboards show only their own class. A class's teachers can add students to it and set their passwords.</p>

<div class="card">
  <h3>Classes</h3>
  <div class="table-scroll"><table class="list">
    <thead><tr><th>Name and class code</th><th>Students</th><th>Teachers</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($classes as $c): ?>
        <tr>
          <td>
            <form method="post" action="/admin/classes_eval.php" class="inline-form">
              <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <input type="text" name="name" value="<?=h($c['name'])?>" maxlength="<?= ClassManagement::MAX_NAME_CHARS ?>" required aria-label="Class name">
              <input type="text" name="code" value="<?=h($c['code'])?>" maxlength="<?= ClassManagement::MAX_CODE_CHARS ?>" required aria-label="Class code" style="max-width:200px">
              <button type="submit" class="button small">Save</button>
            </form>
          </td>
          <td><?= (int)$c['student_count'] ?> of <?= ClassManagement::MAX_STUDENTS ?></td>
          <td><?= (int)$c['teacher_count'] ?></td>
          <td class="small">
            <a class="button small" href="/manage/class.php?class_id=<?= (int)$c['id'] ?>">Open the class</a>
            <?php if ((int)$c['student_count'] + (int)$c['teacher_count'] === 0): ?>
              <form method="post" action="/admin/classes_eval.php" style="display:inline">
                <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button type="submit" class="button small danger" data-confirm="Delete the class &quot;<?=h($c['name'])?>&quot;?">Delete</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <p class="small">"Open the class" is where its students and teachers are: adding them, passwords, who teaches, and moving someone in from another class. A class can be deleted once nobody is in it.</p>
  <?php if ($unplaced > 0): ?>
    <p class="error"><?= $unplaced === 1 ? '1 account is' : $unplaced . ' accounts are' ?> in no class. Open a class and use "Move someone into this class" to place them.</p>
  <?php endif; ?>

  <form method="post" action="/admin/classes_eval.php" class="inline-form" style="margin-top:14px">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="create">
    <input type="text" name="name" maxlength="<?= ClassManagement::MAX_NAME_CHARS ?>" required placeholder="New class name" aria-label="New class name">
    <input type="text" name="code" maxlength="<?= ClassManagement::MAX_CODE_CHARS ?>" placeholder="Class code (optional)" aria-label="Class code" style="max-width:190px">
    <button type="submit" class="button primary">Add class</button>
  </form>
</div>

<?php footer_html(); return; endif;

$classes = ClassManagement::listClasses();
$unplaced = count(UserManagement::listUsers()) - count(ClassManagement::classesByUser());
?>
<div class="page-head"><h2>Classes</h2></div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>
<p class="small">Everyone is in one class. People sign in by picking their class and then their name, and the leaderboards show only their own class. A class's teachers can add students to it and set their passwords.</p>

<div class="card">
  <h3>Classes</h3>
  <div class="table-scroll"><table class="list">
    <thead><tr><th>Name and class code</th><th>Students</th><th>Teachers</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($classes as $c): ?>
        <tr>
          <td>
            <form method="post" action="/admin/classes_eval.php" class="inline-form">
              <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <input type="text" name="name" value="<?=h($c['name'])?>" maxlength="<?= ClassManagement::MAX_NAME_CHARS ?>" required aria-label="Class name">
              <input type="text" name="code" value="<?=h($c['code'])?>" maxlength="<?= ClassManagement::MAX_CODE_CHARS ?>" required aria-label="Class code" style="max-width:200px">
              <button type="submit" class="button small">Save</button>
            </form>
          </td>
          <td><?= (int)$c['student_count'] ?> of <?= ClassManagement::MAX_STUDENTS ?></td>
          <td><?= (int)$c['teacher_count'] ?></td>
          <td class="small">
            <a class="button small" href="/manage/class.php?class_id=<?= (int)$c['id'] ?>">Open the class</a>
            <?php if ((int)$c['student_count'] + (int)$c['teacher_count'] === 0): ?>
              <form method="post" action="/admin/classes_eval.php" style="display:inline">
                <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button type="submit" class="button small danger" data-confirm="Delete the class &quot;<?=h($c['name'])?>&quot;?">Delete</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <p class="small">"Open the class" is where its students and teachers are: adding them, passwords, who teaches, and moving someone in from another class. A class can be deleted once nobody is in it.</p>
  <?php if ($unplaced > 0): ?>
    <p class="error"><?= $unplaced === 1 ? '1 account is' : $unplaced . ' accounts are' ?> in no class. Open a class and use "Move someone into this class" to place them.</p>
  <?php endif; ?>

  <form method="post" action="/admin/classes_eval.php" class="inline-form" style="margin-top:14px">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="create">
    <input type="text" name="name" maxlength="<?= ClassManagement::MAX_NAME_CHARS ?>" required placeholder="New class name" aria-label="New class name">
    <input type="text" name="code" maxlength="<?= ClassManagement::MAX_CODE_CHARS ?>" placeholder="Class code (optional)" aria-label="Class code" style="max-width:190px">
    <button type="submit" class="button primary">Add class</button>
  </form>
</div>

<div class="card">
  <h3>Who is in which class, and who teaches</h3>
  <?php if ($classes === []): ?>
    <p class="small">Add a class first.</p>
  <?php else: ?>
  <form method="post" action="/admin/classes_eval.php">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="assign">
    <div class="table-scroll"><table class="list">
      <thead><tr><th>Person</th><th>Class</th><th>Teacher of it</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): $uid = (int)$u['id']; $in = $byUser[$uid] ?? null; ?>
          <tr>
            <td><?=h(trim($u['first_name'] . ' ' . $u['last_name']))?><?= !empty($u['is_admin']) ? ' <span class="small">(admin)</span>' : '' ?></td>
            <td>
              <select name="class[<?= $uid ?>]" aria-label="Class of <?=h($u['first_name'])?>">
                <?php if ($in === null): ?><option value="0" selected>(no class)</option><?php endif; ?>
                <?php foreach ($classes as $c): ?>
                  <option value="<?= (int)$c['id'] ?>" <?= $in !== null && $in['class_id'] === (int)$c['id'] ? 'selected' : '' ?>><?=h($c['name'])?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td><label class="inline"><input type="checkbox" name="teacher[<?= $uid ?>]" value="1" <?= $in !== null && $in['is_teacher'] ? 'checked' : '' ?>> Teacher</label></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <div class="actions" style="margin-top:14px"><button type="submit" class="button primary">Save classes and teachers</button></div>
  </form>
  <?php endif; ?>
</div>
<?php footer_html();
