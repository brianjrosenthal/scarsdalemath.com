<?php
// Recent activity in one class: the levels and rounds its people finished most
// recently, in any game. For the class's teachers and for admins; linked from
// the class's page (manage/class.php). ?class_id= says which class.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/SiteUI.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$classId = (int)($_GET['class_id'] ?? 0);
$class = $classId > 0 ? ClassManagement::findById($classId) : null;

if ($class === null || !ClassManagement::canManage($ctx, $classId)) {
    header_html('Recent Activity'); ?>
    <div class="page-head"><h2>Recent Activity</h2></div>
    <p class="error">This page is for the teachers of a class.</p>
    <?php footer_html();
    return;
}

$studentsOnly = !empty($_GET['students']);

header_html('Recent Activity · ' . $class['name']);
?>
<div class="page-head">
  <h2>Recent Activity</h2>
  <a class="button" href="/manage/class.php?class_id=<?= $classId ?>">Back to <?=h($class['name'])?></a>
</div>
<p class="small">The last 200 rounds finished by the people of <?=h($class['name'])?>, newest first. A name leads to everything that person has done.</p>
<?= LightningUI::activityFilterHtml('/manage/class_activity.php?class_id=' . $classId, $studentsOnly) ?>
<?= LightningUI::activityHtml(LightningManagement::recentActivity($classId, 200, $studentsOnly), false) ?>
<?php footer_html();
