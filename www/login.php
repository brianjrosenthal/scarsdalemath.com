<?php
// Login form: pick your class, then your picture and name, and type your password.
// (The class is a list to choose from for now; each has a code, classes.code, for when it is typed instead.) Evaluates to login_eval.php
// (see docs/php-guidelines.md: one purpose per file). A child's site can only
// be seen signed in (SitePages), so visitors to it land here; the card is then
// branded with that site's title and its owner's name is already picked.
// After signing in everyone lands on their own site (login_eval.php).
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/Application.php';
require_once __DIR__ . '/lib/ApplicationUI.php';
require_once __DIR__ . '/lib/SiteResolver.php';
require_once __DIR__ . '/lib/UserManagement.php';
require_once __DIR__ . '/lib/ClassManagement.php';
require_once __DIR__ . '/lib/Avatars.php';
require_once __DIR__ . '/settings.php';

Application::init();

function h($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

$next = validate_relative_next_path($_GET['next'] ?? '');

// If already logged in, honor safe next target if present
if (current_user()) {
    header('Location: ' . after_sign_in_url(current_user(), $next));
    exit;
}

// Which site the visitor was heading for, if any: the one this hostname
// belongs to (a subdomain or custom domain), else the one named by the first
// segment of ?next= on the main host ("/eve/puzzles/").
$resolved = SiteResolver::resolveFromRequest();
$site = $resolved['is_custom_domain'] ? $resolved['site'] : null;
if ($site === null && $next !== '') {
    $site = SiteResolver::resolve(request_host(), (string)parse_url($next, PHP_URL_PATH),
        static fn(string $slug): ?array => SiteManagement::findBySlug($slug, ClassManagement::ofRequestHost()['id'] ?? null),
        [SiteManagement::class, 'findByDomain'])['site'];
}
$brandTitle = $site !== null ? (string)$site['title'] : Settings::siteTitle();
// (On a class's own address the card also names the class, below.)

// One-shot flash values set by login_eval.php on failure
$error = $_SESSION['login_error'] ?? null;
$pickedUserId = (int)($_SESSION['login_user_id'] ?? 0);
unset($_SESSION['login_error'], $_SESSION['login_user_id']);
if ($pickedUserId === 0 && $site !== null) {
    $pickedUserId = (int)$site['user_id'];
}

// Which class's people to list. On a class's own address
// (scarsdale4.icecreammath.com) it is that class, and nothing else is asked.
// Anywhere else, in order: the one just chosen (?class=), the class of whoever
// is already picked (the owner of the site being visited, or the name of a
// failed try), the one this browser chose last time (a cookie), and the only
// class when there is just one. ?class=0 asks to choose again. Once it is
// known, the visitor is sent to that class's own address to sign in, where
// there is one (ClassManagement::hostFor). With no classes yet (before
// migration 007) everyone is listed, as before.
$classes = ClassManagement::listClasses();
$classNames = array_column($classes, 'name', 'id');
$classId = null;
$hostClass = ClassManagement::ofRequestHost();
if ($hostClass !== null) {
    $classId = (int)$hostClass['id'];
} elseif ($classes !== []) {
    if (isset($_GET['class'])) {
        $classId = isset($classNames[(int)$_GET['class']]) ? (int)$_GET['class'] : null;
        if ($classId !== null) {
            setcookie('login_class', (string)$classId, time() + 365 * 86400, '/', cookie_domain(), true, true);
        }
    } elseif ($pickedUserId > 0 && ClassManagement::classIdOf($pickedUserId) !== null) {
        $classId = ClassManagement::classIdOf($pickedUserId);
    } elseif (isset($classNames[(int)($_COOKIE['login_class'] ?? 0)])) {
        $classId = (int)$_COOKIE['login_class'];
    }
    if ($classId === null && count($classes) === 1 && !isset($_GET['class'])) {
        $classId = (int)$classes[0]['id'];
    }
}
if ($hostClass === null && $classId !== null) {
    $classHost = ClassManagement::hostFor(array_column($classes, null, 'id')[$classId]);
    if ($classHost !== '') {
        header('Location: https://' . $classHost . '/login.php' . ($next !== '' ? '?next=' . urlencode($next) : ''));
        exit;
    }
}
// Where "Not your class?" goes: the main host's list of classes.
$chooseClassUrl = ($hostClass !== null ? 'https://' . SiteResolver::mainHost() : '') . '/login.php?class=0' . ($next !== '' ? '&next=' . urlencode($next) : '');
$choosingClass = $classes !== [] && $classId === null;
$people = $choosingClass ? [] : UserManagement::listForLogin($classId);
// The students first; the parents and teachers behind "Are you a parent or a teacher?" (?who=parents). Whoever
// was picked last time decides which list comes up, and a class with only one kind shows that kind.
$grownUps = array_values(array_filter($people, static fn(array $p): bool => $p['grown_up']));
$students = array_values(array_filter($people, static fn(array $p): bool => !$p['grown_up']));
$picked = array_values(array_filter($people, static fn(array $p): bool => $p['id'] === $pickedUserId));
$showGrownUps = $picked !== [] ? $picked[0]['grown_up'] : (($_GET['who'] ?? '') === 'parents');
if ($students === [] || $grownUps === []) {
    $showGrownUps = $students === [];
}
$otherListUrl = '/login.php?' . http_build_query(array_filter([
    'class' => isset($_GET['class']) ? (string)$_GET['class'] : null,
    'next' => $next !== '' ? $next : null,
    'who' => $showGrownUps ? null : 'parents',
], static fn($v): bool => $v !== null));
$people = $showGrownUps ? $grownUps : $students;

$verified = !empty($_GET['verified']);
$verifyError = !empty($_GET['verify_error']);
$resetDone = !empty($_GET['reset']);
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - <?=h($brandTitle)?></title>
<?=ApplicationUI::cssLink('/styles.css')?></head>
<body class="auth">
  <div class="card auth-card wide">
    <div class="auth-mark" aria-hidden="true">&#10022;</div>
    <h1><?=h($brandTitle)?></h1>
    <p class="subtitle">Sign in to play</p>
    <?php if (!empty($verified)): ?><p class="flash">Email verified. You can now sign in.</p><?php endif; ?>
    <?php if (!empty($resetDone)): ?><p class="flash">Your password has been reset. You can now sign in.</p><?php endif; ?>
    <?php if (!empty($verifyError)): ?><p class="error">Invalid or expired verification link.</p><?php endif; ?>

    <?php if($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>

    <?php if ($choosingClass): ?>
    <form method="get" action="/login.php" class="stack">
      <?php if (!empty($next)): ?>
        <input type="hidden" name="next" value="<?= h($next) ?>">
      <?php endif; ?>
      <label>Which class are you in?
        <select name="class" required autofocus>
          <option value="">Choose your class</option>
          <?php foreach ($classes as $class): ?>
            <option value="<?= (int)$class['id'] ?>"><?= h($class['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <div class="actions">
        <button type="submit" class="button primary">Next</button>
      </div>
    </form>
    <?php else: ?>
    <?php if ($classId !== null && count($classes) > 1): ?>
      <p class="small login-class">Class: <b><?= h($classNames[$classId]) ?></b> ·
        <a href="<?= h($chooseClassUrl) ?>">Not your class?</a></p>
    <?php endif; ?>
    <form method="post" action="/login_eval.php" class="stack">
      <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
      <?php if (!empty($next)): ?>
        <input type="hidden" name="next" value="<?= h($next) ?>">
      <?php endif; ?>
      <fieldset class="person-picker">
        <legend>Who are you?<?php if ($students !== [] && $grownUps !== []): ?>
          <a class="small" href="<?= h($otherListUrl) ?>"><?= $showGrownUps ? 'Are you a student?' : 'Are you a parent or a teacher?' ?></a><?php endif; ?></legend>
        <?php foreach ($people as $person): ?>
          <label class="person-option">
            <input type="radio" name="user_id" value="<?= $person['id'] ?>" <?= $person['id'] === $pickedUserId ? 'checked' : '' ?> required>
            <?= Avatars::svg($person['avatar'], 56, $person['label']) ?>
            <span><?=h($person['label'])?></span>
          </label>
        <?php endforeach; ?>
      </fieldset>
      <label>Password
        <input type="password" name="password" autocomplete="current-password" required <?= $pickedUserId > 0 ? 'autofocus' : '' ?>>
      </label>
      <label class="inline"><input type="checkbox" name="public_computer" value="1"> This is a public computer</label>
      <div class="actions">
        <button type="submit" class="button primary">Sign in</button>
      </div>
    </form>
    <?php endif; ?>
    <p class="small" style="margin-bottom:0;margin-top:0.75rem;"><a href="/forgot_password.php">Forgot your password?</a></p>
  </div>
</body></html>
