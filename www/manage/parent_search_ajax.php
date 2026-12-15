<?php
// The parents and teachers "Add a parent" offers as someone types, on a
// student's page (manage/student_edit.php; the box is
// ApplicationUI::userPickerHtml, user-picker in main.js). Everyone in the
// system who is a parent or a teacher, whatever their class; for admins and
// for people who teach a class (ClassManagement::searchParents checks). GET:
//   q      what has been typed (part of a name; '' = the first few by name)
//   child  the student's id: their parents already are left out
// Replies with JSON: {ok, people: [{id, name, detail}]}
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
Application::init();

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

try {
    $people = ClassManagement::searchParents(UserContext::getLoggedInUserContext(), is_string($_GET['q'] ?? null) ? $_GET['q'] : '', (int)($_GET['child'] ?? 0));
    echo json_encode(['ok' => true, 'people' => $people]);
} catch (RuntimeException $e) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'The search did not work. Please try again.']);
}
