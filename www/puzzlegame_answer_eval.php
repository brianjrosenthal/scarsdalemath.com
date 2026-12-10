<?php
// Checks one answer in a level of the Puzzle Game (POST from puzzlegame.js):
// the round's token and what was typed. The server does all the checking and
// timing (PuzzleGameManagement::answer). Replies with JSON:
//   {ok, status: unread | wrong | out | right | done, right, wrong,
//    tries_left?, answer? (only when the tries are used up), prompt? (the next puzzle),
//    result_html?, time_ms?, is_best?, trophies? (when the level is done)}
//   or   {ok: false, message}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/Application.php';
require_once __DIR__ . '/lib/PuzzleGameManagement.php';
require_once __DIR__ . '/lib/PuzzleGameUI.php';
require_once __DIR__ . '/lib/TeamContestUI.php';
require_once __DIR__ . '/lib/SiteUI.php';
Application::init();

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Answer from the Puzzle Game page.']);
    exit;
}
require_csrf();

// The site the level is being played inside ('' or '/{slug}'), for the links in the result.
$basePath = (string)($_POST['base'] ?? '');
if (preg_match('#^(/[a-z0-9-]+)?$#', $basePath) !== 1) {
    $basePath = '';
}

try {
    $ctx = current_user() ? UserContext::getLoggedInUserContext() : null;
    $reply = PuzzleGameManagement::answer($ctx, (string)($_POST['token'] ?? ''), is_string($_POST['answer'] ?? null) ? $_POST['answer'] : '', $_SESSION);
    if ($reply['status'] === 'done') {
        $result = $reply['result'];
        unset($reply['result']);
        $reply += [
            'time_ms' => $result['time_ms'],
            'is_best' => $result['saved'] && $result['is_best'],
            'result_html' => PuzzleGameUI::resultHtml($basePath, $result, $ctx->id ?? 0),
            'trophies' => array_map(static fn(array $t): array => [
                'title' => $t['title'], 'how' => $t['how'], 'icon_svg' => SiteUI::trophyIconSvg($t['icon'], (int)($t['number'] ?? 0)),
            ], $result['trophies']),
        ];
    }
    // With every answer, the header's team competition row as it now stands (main.js: contestStrip).
    echo json_encode(['ok' => true, 'contest_strip' => TeamContestUI::stripHtml($basePath)] + $reply);
} catch (InvalidArgumentException $e) {
    echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Something went wrong. Please try again.']);
}
