<?php
// Evaluates profile/strong_password.php: emails the signed-in person the link
// to set a strong password.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/UserManagement.php';
Application::init();
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /profile/strong_password.php');
    exit;
}
require_csrf();

try {
    $to = UserManagement::sendStrongPasswordLink(UserContext::getLoggedInUserContext(), (string)($_POST['email'] ?? ''));
    $_SESSION['strong_password_msg'] = 'A link is on its way to ' . $to . '. Open it within 30 minutes and choose your new password.';
} catch (InvalidArgumentException $e) {
    $_SESSION['strong_password_err'] = $e->getMessage();
} catch (Throwable $e) {
    error_log('Strong password link: ' . $e->getMessage());
    $_SESSION['strong_password_err'] = 'The link could not be sent. Please try again.';
}
header('Location: /profile/strong_password.php');
exit;
