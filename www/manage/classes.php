<?php
// "My Classes": the classes the signed-in person teaches, each a link to its
// page (manage/class.php). Someone who teaches one class never sees this: the
// header takes them straight to it, and so does this page.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$taught = ClassManagement::classesTaughtBy($ctx->id);
if (count($taught) === 1) {
    header('Location: /manage/class.php?class_id=' . $taught[0]);
    exit;
}
$classes = array_values(array_filter(ClassManagement::listClasses(), static fn(array $c): bool => in_array((int)$c['id'], $taught, true)));

header_html('My Classes');
?>
<div class="page-head">
  <h2>My Classes</h2>
  <?php if ($ctx->admin): ?><a class="button" href="/admin/classes.php">All classes</a><?php endif; ?>
</div>
<?php if ($classes === []): ?>
  <p class="error"><?= ClassManagement::isAvailable() ? 'You do not teach a class.' : 'Classes are not set up yet.' ?></p>
<?php else: ?>
  <ul class="pick-list">
    <?php foreach ($classes as $c): $n = (int)$c['student_count']; ?>
      <li>
        <a class="pick-name" href="/manage/class.php?class_id=<?= (int)$c['id'] ?>"><?=h($c['name'])?></a>
        <span class="small"><?= $n ?> <?= $n === 1 ? 'student' : 'students' ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php footer_html();
