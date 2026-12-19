<?php
// Evaluates the login form (POST from login.php). On success goes to the
// page the person was heading for, or to their own site; on failure back to login.php with a one-shot flash error.
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/Application.php';
require_once __DIR__ . '/lib/UserManagement.php';
require_once __DIR__ . '/lib/ClassManagement.php';
require_once __DIR__ . '/lib/SiteManagement.php';
require_once __DIR__ . '/lib/SiteResolver.php';
require_once __DIR__ . '/lib/ActivityLog.php';
require_once __DIR__ . '/lib/UserContext.php';

Application::init();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /login.php');
    exit;
}

require_csrf();

$next = validate_relative_next_path($_POST['next'] ?? '');
$userId = (int)($_POST['user_id'] ?? 0);
$pass = $_POST['password'] ?? '';
$publicComputer = !empty($_POST['public_computer']);

function redirect_back_with_error(string $error, int $userId, string $next): void {
    $_SESSION['login_error'] = $error;
    $_SESSION['login_user_id'] = $userId;
    header('Location: /login.php' . ($next !== '' ? '?next=' . urlencode($next) : ''));
    exit;
}

// The person is picked by name on the form (login.php), so the row is looked up by id.
$u = $userId > 0 ? UserManagement::findById($userId) : null;

// SUPER_PASSWORD signs in as the student who was picked (config.local.php; '' = off). It is not taken
// for an admin, a teacher or a parent: for them it is just a wrong password.
$isSuper = (defined('SUPER_PASSWORD') && SUPER_PASSWORD !== '' && hash_equals(SUPER_PASSWORD, (string)$pass))
    && ClassManagement::superPasswordMayEnter($u);

// A student's account with no password yet (password_hash '') can only be entered with the super password.
$passwordOk = $u && (string)$u['password_hash'] !== '' && password_verify((string)$pass, (string)$u['password_hash']);

if (!$u || !($isSuper || $passwordOk)) {
    ActivityLog::log(null, 'user.login_failed', [
        'user_id' => $userId,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    ]);
    redirect_back_with_error($u ? 'That password is not right.' : 'Pick your name first.', $userId, $next);
}

if (!$isSuper && empty($u['email_verified_at'])) {
    redirect_back_with_error('Please verify your email before signing in. Check your inbox for the confirmation link.', $userId, $next);
}

establish_login_session($u, $isSuper, $publicComputer);

$loginContext = $isSuper ? ['using_super_password' => true] : [];
if ($publicComputer) {
    $loginContext['public_computer'] = true;
}
ActivityLog::log(UserContext::getLoggedInUserContext(), 'user.login', $loginContext);

// Anything they earned while away (or before trophies existed) is handed
// out now and celebrated on the page they land on.
require_once __DIR__ . '/lib/TrophyManagement.php';
TrophyManagement::awardAndRemember(UserContext::getLoggedInUserContext(), (int)$u['id']);

// To choosing a look (the first time), else to the page they were heading for
// when they were sent here (?next=), else to their own site.
// ... on their class's own address, if they signed in somewhere else (the main host, with the
// super password or before classes had addresses): the sign-in is shared between the two.
$to = after_sign_in_url($u, $next);
// Someone who signs in at the address of a class they teach, or an admin at any class's, stays there:
// that is the class they chose to look at.
$here = ClassManagement::ofRequestHost();
$staysHere = $here !== null && (!empty($u['is_admin']) || ClassManagement::teaches((int)$u['id'], (int)$here['id']));
$class = ClassManagement::findById((int)ClassManagement::classIdOf((int)$u['id']));
$classHost = $class !== null ? ClassManagement::hostFor($class) : '';
if (!$staysHere && $classHost !== '' && $classHost !== request_host() && strncmp($to, '/', 1) === 0
    && (request_host() === SiteResolver::mainHost() || $here !== null)) {
    $to = 'https://' . $classHost . $to;
}
if ($staysHere && strncmp($to, '/', 1) !== 0) {
    // Their own site is at their own class's address; having chosen this class, they start on its page instead.
    $to = ClassManagement::teaches((int)$u['id'], (int)$here['id']) ? '/manage/class.php' : '/';
}
header('Location: ' . $to);
exit;
