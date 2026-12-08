<?php
// Admin: the list of classes. A class's properties are edited on
// admin/class_edit.php (also where a new one is made), and its people
// (students, teachers, passwords, moving someone in) are on its own page,
// manage/class.php ("Open the class").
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
<div class="page-head">
  <h2>Classes</h2>
  <a class="button primary" href="/admin/class_edit.php">Add a class</a>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>
<?php if ($unplaced > 0): ?>
  <p class="error"><?= $unplaced === 1 ? '1 account is' : $unplaced . ' accounts are' ?> in no class. Open a class and use "Move someone into this class" to place them.</p>
<?php endif; ?>

<div class="card">
  <?php if ($classes === []): ?>
    <p class="small">No classes yet. Add the first one.</p>
  <?php else: ?>
  <div class="table-scroll"><table class="list">
    <thead><tr><th>Class</th><th>Address</th><th>Students</th><th>Teachers</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($classes as $c): $host = ClassManagement::hostFor($c); ?>
        <tr>
          <td><a href="/manage/class.php?class_id=<?= (int)$c['id'] ?>"><b><?=h($c['name'])?></b></a></td>
          <td><?php if ($host !== ''): ?><a href="https://<?=h($host)?>/"><?=h($host)?></a><?php else: ?><span class="small">code <?=h($c['code'])?></span><?php endif; ?></td>
          <td><?= (int)$c['student_count'] ?></td>
          <td><?= (int)$c['teacher_count'] ?></td>
          <td class="small">
            <a class="button small" href="/manage/class.php?class_id=<?= (int)$c['id'] ?>">Open the class</a>
            <a class="button small" href="/admin/class_edit.php?id=<?= (int)$c['id'] ?>">Edit</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<p class="small">"Open the class" is where its students and teachers are. "Edit" changes the class itself: its name and its code.</p>
<?php footer_html();
