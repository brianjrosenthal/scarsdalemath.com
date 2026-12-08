<?php
// Admin: make, rename and delete classes. Everything about a class's people
// (students, teachers, passwords, moving someone in) is on its own page,
// manage/class.php ("Open the class").
// Evaluates to admin/classes_eval.php.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/SiteResolver.php';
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
<p class="small">Everyone is in one class. A class's code is also its address: the class with code <b>HACKLEY1</b> is at <b>hackley1.<?=h(SiteResolver::mainHost())?></b>, where its students sign in and where their sites are (<b>hackley1.<?=h(SiteResolver::mainHost())?>/eve/</b>). The leaderboards show only one's own class. A class's teachers can add students to it and set their passwords.</p>

<div class="card">
  <h3>Classes</h3>
  <div class="table-scroll"><table class="list">
    <thead><tr><th>Name and class code</th><th>Address</th><th>Students</th><th>Teachers</th><th></th></tr></thead>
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
          <td class="small"><?php $ch = ClassManagement::hostFor($c); if ($ch !== ''): ?><a href="https://<?=h($ch)?>/"><?=h($ch)?></a><?php endif; ?></td>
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
  <p class="small">"Open the class" is where its students and teachers are: adding them, passwords, who teaches, and moving someone in from another class. A class can be deleted once nobody is in it. Changing a class's code changes its address, so tell the class if you do.</p>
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

<?php footer_html();
