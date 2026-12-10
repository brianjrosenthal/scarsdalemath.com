<?php
// Finishes a lightning arithmetic round (POST from lightning.js when the last
// problem is answered). It is sent the round's token and every answer given,
// wrong ones too, as JSON in `attempts` (and `mode` = game when it was a level
// of the Lightning Skills Game, which only changes the buttons in the reply); the server checks them and works out
// the time itself (LightningManagement::finishRound). Replies with JSON:
//   {ok, time_ms, is_best, result_html, trophies: [{title, how, icon_svg}]}   or   {ok: false, message}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/Application.php';
require_once __DIR__ . '/lib/LightningManagement.php';
require_once __DIR__ . '/lib/LightningUI.php';
require_once __DIR__ . '/lib/AlgebraUI.php';
require_once __DIR__ . '/lib/SiteUI.php';
require_once __DIR__ . '/lib/TeamContestUI.php';
Application::init();

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Finish a round from the lightning page.']);
    exit;
}
require_csrf();

// The site the round was played inside ('' or '/{slug}'), for the links in the result.
$basePath = (string)($_POST['base'] ?? '');
if (preg_match('#^(/[a-z0-9-]+)?$#', $basePath) !== 1) {
    $basePath = '';
}
$attempts = json_decode((string)($_POST['attempts'] ?? ''), true);

try {
    // No one signed in: a guest's level of the game (lightning_start_eval.php let it start). Checked the same, not saved.
    $ctx = current_user() ? UserContext::getLoggedInUserContext() : null;
    $me = $ctx->id ?? 0;
    $result = LightningManagement::finishRound($ctx, (string)($_POST['token'] ?? ''), is_array($attempts) ? $attempts : [], $_SESSION);
    echo json_encode([
        'ok' => true,
        // the header's team competition row as it now stands (main.js: contestStrip)
        'contest_strip' => TeamContestUI::stripHtml($basePath),
        'time_ms' => $result['time_ms'],
        'is_best' => $result['saved'] && $result['is_best'],
        // An algebra level has its own result (and its own "Next level"), whoever played it.
        'result_html' => AlgebraCourses::isSkill($result['skills'])
            ? AlgebraUI::resultHtml($basePath, $result, $me)
            : (($_POST['mode'] ?? '') === 'game' || $ctx === null
                ? LightningUI::gameResultHtml($basePath, $result, $me)
                : LightningUI::resultHtml($basePath, $result, $me)),
        'trophies' => array_map(static fn(array $t): array => [
            'title' => $t['title'], 'how' => $t['how'], 'icon_svg' => SiteUI::trophyIconSvg($t['icon'], (int)($t['number'] ?? 0)),
        ], $result['trophies']),
    ]);
} catch (InvalidArgumentException $e) {
    echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Something went wrong, so this round could not be saved. Please try again.']);
}
