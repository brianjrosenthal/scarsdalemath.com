<?php
// /manage/ used to be "My Puzzles". There are no puzzle sites any more, so it
// only sends people on: a teacher to their class (or the list of their
// classes), a parent to their children, everyone else to the front page.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
Application::init();
require_login();

$me = current_user();
$teaching = count(ClassManagement::classesTaughtBy((int)$me['id']));
if ($teaching > 0) {
    header('Location: ' . ($teaching > 1 ? '/manage/classes.php' : '/manage/class.php'));
} elseif (UserManagement::isParent($me) || ClassManagement::childrenOf((int)$me['id']) !== []) {
    header('Location: /manage/children.php');
} else {
    header('Location: /');
}
exit;
