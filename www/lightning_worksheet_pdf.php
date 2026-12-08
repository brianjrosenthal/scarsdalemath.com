<?php
// A printable worksheet for one lightning arithmetic skill or one algebra
// level, as a PDF, made new on every request (GET from the form of
// LightningUI::worksheetFormHtml or AlgebraUI::worksheetFormHtml):
//   ?skill={key}&count={how many problems}&answers=1 (add the answer page)
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/Application.php';
require_once __DIR__ . '/lib/LightningWorksheet.php';
Application::init();

if (!current_user()) {
    header('Location: /login.php?next=' . urlencode((string)($_SERVER['REQUEST_URI'] ?? '/')));
    exit;
}

$skill = is_string($_GET['skill'] ?? null) ? $_GET['skill'] : '';
$algebra = AlgebraCourses::isSkill($skill);
if (!$algebra && !LightningSkills::isSkill($skill)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'There is no skill by that name.';
    exit;
}

$pdf = LightningWorksheet::pdf($skill, (int)($_GET['count'] ?? LightningWorksheet::DEFAULT_COUNT), !empty($_GET['answers']));
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . ($algebra ? str_replace('_', '-', (string)preg_replace(['/^alg(2?)_/', '/^g1_/', '/^g2_/', '/^g3_/'], ['algebra$1-', 'first-grade-', 'second-grade-', 'third-grade-'], $skill)) : 'lightning-' . str_replace('_', '-', $skill)) . '.pdf"');
header('Content-Length: ' . strlen($pdf));
header('Cache-Control: no-store');
echo $pdf;
