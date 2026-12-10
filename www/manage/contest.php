<?php
// A class's team competition, for its teachers (and admins): a wizard that
// names the teams, puts people on them, adds its levels one at a time, then
// starts it and later ends it (TeamContestManagement). The wizard is drawn by
// TeamContestSetupUI::wizardHtml(); every button in it is sent by
// manage/contest.js to manage/contest_ajax.php, which sends the next step back,
// so the page never reloads. How a competition stands is on /leaderboard/teams/.
// Which class: as on manage/class.php (?class_id=, else the class whose address
// the request is on, else the first class they teach).
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/TeamContestSetupUI.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$taught = ClassManagement::classesTaughtBy($ctx->id);
$hostClass = ClassManagement::ofRequestHost();
if (isset($_GET['class_id'])) {
    $classId = (int)$_GET['class_id'];
} elseif ($hostClass !== null && ClassManagement::canManage($ctx, (int)$hostClass['id'])) {
    $classId = (int)$hostClass['id'];
} else {
    $classId = $taught[0] ?? ($ctx->admin ? ClassManagement::classIdOf($ctx->id) : null);
}
$class = $classId !== null ? ClassManagement::findById((int)$classId) : null;
$mine = $class !== null && ClassManagement::canManage($ctx, (int)$class['id']);

header_html('Team competition');
if (!$mine || !TeamContestManagement::isAvailable()): ?>
  <div class="page-head"><h2>Team competition</h2></div>
  <?php if ($mine): ?>
    <p class="error">Team competitions are not set up yet: migration 011 has to be applied first.</p>
  <?php else: ?>
    <p class="error">This page is for the teachers of a class.</p>
  <?php endif;
  footer_html();
  return;
endif;
?>
<div class="page-head">
  <h2>Team competition: <?=h($class['name'])?></h2>
  <a class="button" href="/manage/class.php?class_id=<?= (int)$class['id'] ?>">The class</a>
</div>
<noscript><p class="error">Setting up a team competition needs JavaScript to be turned on.</p></noscript>
<div id="contest-wizard"><?= TeamContestSetupUI::wizardHtml($class) ?></div>
<?= ApplicationUI::jsScript('/manage/contest.js') ?>
<?php footer_html(); ?>
