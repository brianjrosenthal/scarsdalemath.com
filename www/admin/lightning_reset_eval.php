<?php
// Empties every lightning arithmetic board to start again (POST from the
// button on admin/teams.php). Nothing is deleted: see LightningManagement.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/LightningManagement.php';
Application::init();
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/teams.php');
    exit;
}
require_csrf();

try {
    LightningManagement::resetTimes(UserContext::getLoggedInUserContext());
    header('Location: /admin/teams.php?msg=' . urlencode('The lightning boards are empty. Everyone starts again now.'));
} catch (Throwable $e) {
    header('Location: /admin/teams.php?err=' . urlencode('Could not zero the lightning times: ' . $e->getMessage()));
}
exit;
