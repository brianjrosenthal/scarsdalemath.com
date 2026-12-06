<?php
// Takes one lightning arithmetic time away for good (POST from the Remove
// button an admin sees on a lightning board; LightningUI::boardRowsHtml).
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/LightningManagement.php';
Application::init();
require_admin();

$back = validate_relative_next_path($_POST['back'] ?? '');
$back = $back !== '' ? $back : '/lightning/leaderboard/';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $back);
    exit;
}
require_csrf();

try {
    LightningManagement::deleteRound(UserContext::getLoggedInUserContext(), (int)($_POST['id'] ?? 0));
    header('Location: ' . $back);
} catch (Throwable $e) {
    header('Location: /admin/teams.php?err=' . urlencode('Could not take that time away: ' . $e->getMessage()));
}
exit;
