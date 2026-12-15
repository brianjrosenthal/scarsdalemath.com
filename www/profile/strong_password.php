<?php
// "Create a stronger password": the signed-in person asks for a link, sent to
// their email address, that lets them set a strong password
// (UserManagement::sendStrongPasswordLink; the link is the password-reset
// link, reset_password.php, which takes only a strong password). Until they
// have, Application::init() stops every form they send on the class, parent
// and admin pages and sends them here (?stopped=1).
// Evaluates to profile/strong_password_eval.php.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/UserManagement.php';
Application::init();
require_login();

$me = current_user();
$msg = $_SESSION['strong_password_msg'] ?? null;
$err = $_SESSION['strong_password_err'] ?? null;
unset($_SESSION['strong_password_msg'], $_SESSION['strong_password_err']);
$email = trim((string)($me['email'] ?? ''));
$done = UserManagement::hasStrongPassword($me) && array_key_exists('strong_password_at', $me);

header_html('Create a stronger password');
?>
<div class="page-head"><h2>Create a stronger password</h2></div>
<?php if (!empty($_GET['stopped']) && !$done && !$msg): ?><p class="error">That was not saved: you need a stronger password before you can change anything.</p><?php endif; ?>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>

<?php if ($done): ?>
  <p class="flash">Your password is a strong one. You can make changes.</p>
  <p><a class="button" href="/manage/">Continue</a></p>
<?php else: ?>
<div class="card">
  <p>Teachers, parents and admins can see and change children's accounts, so they need a password that is hard to guess:
    at least <?= UserManagement::STRONG_MIN_CHARS ?> characters, with a letter and a number.</p>
  <p>We send a link to your email address. Open it and choose your new password there. The link works for 30 minutes.</p>
  <form method="post" action="/profile/strong_password_eval.php" class="stack">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <?php if ($email !== ''): ?>
      <p>The link goes to <b><?=h($email)?></b>.</p>
    <?php else: ?>
      <label>Your email address
        <input type="email" name="email" required maxlength="255" autocomplete="email">
      </label>
    <?php endif; ?>
    <div class="actions"><button type="submit" class="button primary"><?= $msg ? 'Send it again' : 'Email me the link' ?></button></div>
  </form>
</div>
<?php endif; ?>
<?php footer_html();
