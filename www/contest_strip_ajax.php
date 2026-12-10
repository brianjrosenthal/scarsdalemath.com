<?php
// The header's team competition row, for main.js to keep up to date while a
// page stays open (TeamContestUI::stripHtml(): each team's points and the time
// left, for someone on a team of a running competition). Read only: a GET that
// answers {"ok": true, "html": "..."}; "html" is empty when there is nothing
// to show.
require_once __DIR__ . '/partials.php';
require_once __DIR__ . '/lib/TeamContestUI.php';
Application::init();
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

// The site the page is inside ('' or '/{slug}'), for the row's link.
$basePath = (string)($_GET['base'] ?? '');
if (preg_match('#^(/[a-z0-9-]+)?$#', $basePath) !== 1) {
    $basePath = '';
}
try {
    echo json_encode(['ok' => true, 'html' => current_user() ? TeamContestUI::stripHtml($basePath) : '']);
} catch (Throwable $e) {
    echo json_encode(['ok' => false]);
}
