<?php
// Starts a level of the Puzzle Game (POST from puzzlegame.js; see
// PuzzleGameUI::gameHtml). Replies with JSON:
//   {ok, token, prompt, right, goal, tries}   or   {ok: false, message}
// Only the first puzzle's words are sent: answers stay on the server
// (PuzzleGameManagement::start). Someone not signed in may play; nothing of theirs is saved.
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/Application.php';
require_once __DIR__ . '/lib/PuzzleGameManagement.php';
Application::init();

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Start a level from the Puzzle Game page.']);
    exit;
}
require_csrf();

try {
    $ctx = current_user() ? UserContext::getLoggedInUserContext() : null;
    $round = PuzzleGameManagement::start($ctx, is_string($_POST['skill'] ?? null) ? $_POST['skill'] : '', $_SESSION);
    echo json_encode(['ok' => true] + $round);
} catch (InvalidArgumentException $e) {
    echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Something went wrong. Please try again.']);
}
