<?php
// "My Children": what each of a parent's children has done, a tab per child,
// starting on the child who played most recently (?child= chooses another).
// A parent's children are chosen by a teacher of the class, on the parent's
// page (manage/student_edit.php).
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/Avatars.php';
require_once __DIR__ . '/../lib/SiteUI.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$children = ClassManagement::childrenOf($ctx->id);

header_html('My Children');
?>
<div class="page-head"><h2>My Children</h2></div>
<?php if ($children === []): ?>
  <p class="notice">No children are linked to your account yet. Ask your child's teacher to link them.</p>
<?php else:
    // Whoever played last comes up first.
    $shown = null;
    $latest = '';
    foreach ($children as $child) {
        $at = (string)LightningManagement::lastRoundAt((int)$child['id']);
        if ((int)$child['id'] === (int)($_GET['child'] ?? 0)) {
            $shown = $child;
            break;
        }
        if ($shown === null || $at > $latest) {
            $shown = $child;
            $latest = $at;
        }
    }
    if (count($children) > 1): ?>
  <nav class="lb-tabs" aria-label="My children">
    <?php foreach ($children as $child): ?>
      <a href="/manage/children.php?child=<?= (int)$child['id'] ?>"<?= (int)$child['id'] === (int)$shown['id'] ? ' aria-current="page"' : '' ?>><?=h($child['first_name'])?></a>
    <?php endforeach; ?>
  </nav>
    <?php endif; ?>
  <h3><?= Avatars::svg((string)($shown['avatar'] ?? ''), 36, $shown['first_name']) ?> <?=h(trim($shown['first_name'] . ' ' . $shown['last_name']))?>
    <span class="small"><?=h(UserManagement::gradeLabel(UserManagement::gradeOf($shown)))?></span></h3>
  <?= LightningUI::workHtml($shown) ?>
<?php endif; ?>
<?php footer_html();
