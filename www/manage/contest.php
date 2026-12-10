<?php
// A class's team competition, for its teachers (and admins): start one, put
// the students on teams and name the teams, add its levels one at a time, then
// start it and later end it (TeamContestManagement). How it stands is on
// /leaderboard/teams/. Evaluates to manage/contest_eval.php.
// Which class: as on manage/class.php (?class_id=, else the class whose address
// the request is on, else the first class they teach).
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
require_once __DIR__ . '/../lib/TeamContestManagement.php';
require_once __DIR__ . '/../lib/SiteResolver.php';
Application::init();
require_login();

$ctx = UserContext::getLoggedInUserContext();
$msg = $_GET['msg'] ?? null;
$err = $_GET['err'] ?? null;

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

if ($class === null || !ClassManagement::canManage($ctx, (int)$class['id']) || !TeamContestManagement::isAvailable()) {
    header_html('Team competition'); ?>
    <div class="page-head"><h2>Team competition</h2></div>
    <?php if ($class !== null && ClassManagement::canManage($ctx, (int)$class['id'])): ?>
      <p class="error">Team competitions are not set up yet: migration 011 has to be applied first.</p>
    <?php else: ?>
      <p class="error">This page is for the teachers of a class.</p>
    <?php endif;
    footer_html();
    return;
}

$classId = (int)$class['id'];
$contest = TeamContestManagement::currentOf($classId);
$past = array_values(array_filter(TeamContestManagement::shownFor($classId), static fn(array $c): bool => (string)$c['status'] === 'ended'));
// The board is the class's own: on its address when it has one.
$classHost = ClassManagement::hostFor($class);
$boardUrl = ($classHost !== '' ? 'https://' . $classHost : '') . SiteResolver::teamLeaderboardUrl('');

header_html('Team competition');
?>
<div class="page-head">
  <h2>Team competition: <?=h($class['name'])?></h2>
  <a class="button" href="/manage/class.php?class_id=<?= $classId ?>">The class</a>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>

<?php if ($contest === null): ?>
<div class="card">
  <h3>Start a team competition</h3>
  <p class="small">You will put the students on teams, choose the levels, and then start it. Every level a student finishes is <?= TeamContestManagement::LEVEL_POINTS ?> points for their team; the fastest time on a level is <?= TeamContestManagement::FIRST_POINTS ?> more, and <?= TeamContestManagement::CLEAN_POINTS ?> more again with no wrong answer.</p>
  <form method="post" action="/manage/contest_eval.php" class="stack" autocomplete="off">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="create">
    <input type="hidden" name="class_id" value="<?= $classId ?>">
    <label>Its name
      <input type="text" name="name" maxlength="<?= TeamContestManagement::MAX_NAME_CHARS ?>" required placeholder="Winter team competition">
    </label>
    <div class="actions"><button type="submit" class="button primary">Set it up</button></div>
  </form>
</div>
<?php else:
    $contestId = (int)$contest['id'];
    $running = (string)$contest['status'] === 'running';
    $teams = TeamContestManagement::teamsOf($contestId);
    $students = TeamContestManagement::studentsOf($classId);
    $levels = TeamContestManagement::levelsOf($contestId);
    // The rows of the teams form: the teams there are, then empty ones to name (four to begin with, two more after that).
    $rows = [];
    foreach ($teams as $t) {
        $rows[] = ['id' => $t['id'], 'name' => $t['name']];
    }
    $blank = $teams === [] ? 4 : 2;
    for ($i = 0; $i < $blank && count($rows) < TeamContestManagement::MAX_TEAMS; $i++) {
        $rows[] = ['id' => 0, 'name' => ''];
    }
    $rowOf = [];                // user id => the number of the row of their team
    foreach ($teams as $number => $t) {
        foreach ($t['members'] as $m) {
            $rowOf[$m['user_id']] = $number;
        }
    }
    $notReady = TeamContestManagement::notReadyBecause($contestId);
?>
<p><b><?=h($contest['name'])?></b>:
  <?= $running ? 'running now. <a href="' . h($boardUrl) . '">See the scores</a>.' : 'being set up. Nobody but its teachers sees it until you start it.' ?></p>

<div class="card">
  <h3>1. The teams</h3>
  <p class="small">Name the teams, then say which team each student is on. Leave a student on "No team" if they are not taking part. To remove a team, clear its name.</p>
  <form method="post" action="/manage/contest_eval.php" class="stack" autocomplete="off">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="teams">
    <input type="hidden" name="contest_id" value="<?= $contestId ?>">
    <div class="grid form-grid">
      <?php foreach ($rows as $number => $row): ?>
        <label>Team <?= $number + 1 ?>
          <input type="hidden" name="team_id[<?= $number ?>]" value="<?= (int)$row['id'] ?>">
          <input type="text" name="team_name[<?= $number ?>]" maxlength="<?= TeamContestManagement::MAX_NAME_CHARS ?>" value="<?=h($row['name'])?>"<?= $row['id'] === 0 ? ' placeholder="(not used)"' : '' ?>>
        </label>
      <?php endforeach; ?>
    </div>
    <?php if ($students === []): ?>
      <p class="small">This class has no students yet.</p>
    <?php else: ?>
    <div class="table-scroll"><table class="list">
      <thead><tr><th>Student</th><th>Team</th></tr></thead>
      <tbody>
        <?php foreach ($students as $s): $on = $rowOf[$s['id']] ?? -1; ?>
          <tr>
            <td><?=h($s['first_name'] . ' ' . $s['last_name'])?></td>
            <td>
              <select name="team_of[<?= (int)$s['id'] ?>]">
                <option value="-1">No team</option>
                <?php foreach ($rows as $number => $row): ?>
                  <option value="<?= $number ?>" <?= $number === $on ? 'selected' : '' ?>>Team <?= $number + 1 ?><?= $row['name'] !== '' ? ': ' . h($row['name']) : '' ?></option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
    <div class="actions"><button type="submit" class="button primary">Save the teams</button></div>
  </form>
</div>

<div class="card">
  <h3>2. The levels (<?= count($levels) ?>)</h3>
  <?php if ($levels === []): ?>
    <p class="small">No levels yet. Add the first one below.</p>
  <?php else: ?>
    <div class="table-scroll"><table class="list">
      <tbody>
        <?php foreach ($levels as $key): $info = TeamContestManagement::levelInfo($key); ?>
          <tr>
            <td><b><?=h($info['title'])?></b> <span class="small"><?=h($info['section_title'])?>, level <?= $info['number'] ?></span></td>
            <td>
              <form method="post" action="/manage/contest_eval.php" class="inline-form">
                <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
                <input type="hidden" name="action" value="level_remove">
                <input type="hidden" name="contest_id" value="<?= $contestId ?>">
                <input type="hidden" name="level" value="<?=h($key)?>">
                <button type="submit" class="button small">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
  <form method="post" action="/manage/contest_eval.php" class="inline-form">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="level_add">
    <input type="hidden" name="contest_id" value="<?= $contestId ?>">
    <select name="level" required aria-label="A level to add">
      <option value="">Choose a level…</option>
      <?php foreach (TeamContestManagement::sections() as $section): ?>
        <optgroup label="<?=h($section['title'])?>">
          <?php foreach ($section['levels'] as $i => $key): if (in_array($key, $levels, true)) { continue; } $info = TeamContestManagement::levelInfo($key); ?>
            <option value="<?=h($key)?>"><?= $i + 1 ?>. <?=h($info['title'] ?? $key)?></option>
          <?php endforeach; ?>
        </optgroup>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="button primary">Add level</button>
  </form>
  <p class="small">While the competition runs, these levels are open to everyone on a team, whatever their grade and however far they have got.</p>
</div>

<div class="card">
  <?php if ($running): ?>
    <h3>3. It is running</h3>
    <p class="small">Students find its levels and the scores under Leaderboard → Team Contests. Ending it keeps the scores as they are.</p>
    <form method="post" action="/manage/contest_eval.php" class="stack">
      <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
      <input type="hidden" name="action" value="end">
      <input type="hidden" name="contest_id" value="<?= $contestId ?>">
      <div class="actions"><button type="submit" class="button primary" data-confirm="End the competition now? Rounds played after this will not count.">End the competition</button></div>
    </form>
  <?php else: ?>
    <h3>3. Start it</h3>
    <?php if ($notReady !== ''): ?><p class="small"><?=h($notReady)?></p><?php else: ?>
      <p class="small">Only rounds played from the moment you start it count.</p><?php endif; ?>
    <div class="row-actions">
      <form method="post" action="/manage/contest_eval.php">
        <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
        <input type="hidden" name="action" value="start">
        <input type="hidden" name="contest_id" value="<?= $contestId ?>">
        <button type="submit" class="button primary" <?= $notReady !== '' ? 'disabled' : '' ?>>Start the competition</button>
      </form>
      <form method="post" action="/manage/contest_eval.php">
        <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="contest_id" value="<?= $contestId ?>">
        <button type="submit" class="button danger" data-confirm="Delete this competition and its teams?">Delete it</button>
      </form>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($past !== []): ?>
<div class="card">
  <h3>Earlier competitions</h3>
  <div class="table-scroll"><table class="list">
    <tbody>
      <?php foreach ($past as $c): ?>
        <tr>
          <td><a href="<?=h($boardUrl . '?contest=' . (int)$c['id'])?>"><b><?=h($c['name'])?></b></a> <span class="small">ended <?=h(substr((string)$c['ended_at'], 0, 10))?></span></td>
          <td>
            <form method="post" action="/manage/contest_eval.php" class="inline-form">
              <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="contest_id" value="<?= (int)$c['id'] ?>">
              <button type="submit" class="button small danger" data-confirm="Delete the competition &quot;<?=h($c['name'])?>&quot; and its scores?">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php footer_html(); ?>
