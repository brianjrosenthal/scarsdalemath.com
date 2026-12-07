<?php
// Admin: put the puzzle points, or the lightning boards, back to zero. Two
// separate buttons; nothing is deleted by either. Evaluates to
// admin/points_reset_eval.php and admin/lightning_reset_eval.php.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/LeaderboardManagement.php';
require_once __DIR__ . '/../lib/LightningManagement.php';
Application::init();
require_admin();

$msg = $_GET['msg'] ?? null;
$err = $_GET['err'] ?? null;

header_html('Reset points and leaderboards');
?>
<div class="page-head">
  <h2>Reset points and leaderboards</h2>
  <a class="button" href="/leaderboard/">See the leaderboards</a>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>
<p class="small">Start a new round. The puzzle points (individual and team boards) and the lightning boards are zeroed separately.</p>

<div class="card">
  <h3>Zero out the points</h3>
  <p>Put everyone, and so every team, back to 0 puzzle points.</p>
  <ul class="small">
    <li>Nothing is deleted. Puzzles, answers, the ticks on solved puzzles, explanations and trophies all stay.</li>
    <li>From then on, points come only from puzzles someone solves for the first time. A puzzle they had already solved earns nothing again.</li>
    <li>It cannot be undone from here.</li>
  </ul>
  <?php $resetAt = LeaderboardManagement::pointsResetAt(); ?>
  <p class="small"><?= $resetAt !== '' ? 'Points were last zeroed on ' . h(date('F j, Y \\a\\t g:i a', strtotime($resetAt))) . ' (server time).' : 'Points have never been zeroed.' ?></p>
  <form method="post" action="/admin/points_reset_eval.php">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <button type="submit" class="button danger" data-confirm="Put everyone back to 0 points and start a new round? This cannot be undone.">Zero out the points</button>
  </form>
</div>
<div class="card">
  <h3>Zero out the lightning times</h3>
  <p>Empty every lightning arithmetic board, so everyone races for the top again.</p>
  <ul class="small">
    <li>Nothing is deleted. Each person's lightning history and their trophies stay.</li>
    <li>From then on, the boards and "your best" show only rounds played after this moment.</li>
    <li>It is separate from the points above: zeroing one leaves the other alone.</li>
    <li>It empties all four boards (Overall, Level 0, Level 1, Level 2) and everyone's bests for single skills and categories.</li>
    <li>It cannot be undone from here.</li>
  </ul>
  <?php $lightningResetAt = LightningManagement::timesResetAt(); ?>
  <p class="small"><?= $lightningResetAt !== '' ? 'The lightning boards were last emptied on ' . h(date('F j, Y \\a\\t g:i a', strtotime($lightningResetAt))) . ' (server time).' : 'The lightning boards have never been emptied.' ?></p>
  <form method="post" action="/admin/lightning_reset_eval.php">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <button type="submit" class="button danger" data-confirm="Empty every lightning board and start again? This cannot be undone.">Zero out the lightning times</button>
  </form>
</div>
<?php footer_html(); ?>
