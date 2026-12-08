<?php
// Starts a lightning arithmetic round (POST from lightning.js on the
// /lightning/ page; see LightningUI::playHtml). Replies with JSON:
//   {ok, token, salt, problems: [{type, prompt, choices?, hash}]}   or   {ok: false, message}
// The problems come without their answers: each has a salted hash the
// browser checks a typed answer against (LightningManagement::startRound).
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/Application.php';
require_once __DIR__ . '/lib/LightningManagement.php';
Application::init();

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Start a round from the lightning page.']);
    exit;
}
// What was asked for: lightning skills, or one level of Algebra (LightningManagement::startRound sorts out which).
$asked = is_array($_POST['skills'] ?? null) ? $_POST['skills'] : [];
// Signed out, only a level of the Lightning Skills Game or of Algebra can be played (and its time is not saved).
if (!current_user() && !LightningManagement::guestMayPlay($asked)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Please sign in to play that.']);
    exit;
}
require_csrf();

try {
    $round = LightningManagement::startRound(UserContext::getLoggedInUserContext(), $asked, $_SESSION);
    echo json_encode(['ok' => true] + $round);
} catch (InvalidArgumentException $e) {
    echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Something went wrong. Please try again.']);
}
