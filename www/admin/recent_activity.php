<?php
// Recent activity across the whole site: the levels and rounds finished most
// recently, by anyone, in any game. Admins only. (A class's own is
// manage/class_activity.php.)
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/SiteUI.php';
Application::init();
require_admin();

$studentsOnly = !empty($_GET['students']);

header_html('Recent Activity');
?>
<div class="page-head"><h2>Recent Activity</h2></div>
<p class="small">The last 200 rounds finished on the whole site, newest first. A name leads to everything that person has done.</p>
<?= LightningUI::activityFilterHtml('/admin/recent_activity.php', $studentsOnly) ?>
<?= LightningUI::activityHtml(LightningManagement::recentActivity(null, 200, $studentsOnly), true) ?>
<?php footer_html();
