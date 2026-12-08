<?php
// Evaluates the forms on manage/class.php and manage/student_edit.php: add someone to the class, save a
// student's name and grade, or give a student a new password (the class's
// teachers and admins; UserManagement checks each one); and, for admins only,
// add or remove a teacher of the class, or move an account into the class
// (ClassManagement checks those).
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/UserManagement.php';
Application::init();
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /manage/class.php');
    exit;
}
require_csrf();

$ctx = UserContext::getLoggedInUserContext();
$classId = (int)($_POST['class_id'] ?? 0);
$userId = (int)($_POST['user_id'] ?? 0);
// Back to where the form was: a student's own page (from=student), else the class's.
$back = ($_POST['from'] ?? '') === 'student' && $userId > 0
    ? '/manage/student_edit.php?class_id=' . $classId . '&user_id=' . $userId . '&'
    : '/manage/class.php?class_id=' . $classId . '&';

try {
    switch ((string)($_POST['action'] ?? '')) {
        case 'add':
            $first = trim((string)($_POST['first_name'] ?? ''));
            UserManagement::createInClass($ctx, $classId, [
                'first_name' => $first,
                'last_name' => (string)($_POST['last_name'] ?? ''),
                'grade' => (int)($_POST['grade'] ?? UserManagement::DEFAULT_GRADE),
                'password' => (string)($_POST['password'] ?? ''),
                'is_teacher' => !empty($_POST['is_teacher']),
            ]);
            $msg = $first . ' has been added' . (!empty($_POST['is_teacher']) ? ' as a teacher' : '') . ' and can sign in now.';
            break;
        case 'update':
            UserManagement::updateStudent($ctx, $userId, (string)($_POST['first_name'] ?? ''), (string)($_POST['last_name'] ?? ''), (int)($_POST['grade'] ?? -1));
            $msg = 'Saved.';
            break;
        case 'password':
            UserManagement::setStudentPassword($ctx, $userId, (string)($_POST['password'] ?? ''));
            $student = UserManagement::findById($userId);
            $msg = 'New password set for ' . ($student['first_name'] ?? 'the student') . '.';
            break;
        case 'teacher':
            if (!empty($_POST['is_teacher'])) {
                ClassManagement::addTeacher($ctx, $classId, $userId);
            } else {
                ClassManagement::removeTeacher($ctx, $classId, $userId);
            }
            $person = UserManagement::findById($userId);
            $msg = ($person['first_name'] ?? 'They') . (!empty($_POST['is_teacher']) ? ' is now a teacher of this class.' : ' no longer teaches this class.');
            break;
        case 'move':
            ClassManagement::move($ctx, $userId, $classId, !empty($_POST['is_teacher']));
            $person = UserManagement::findById($userId);
            $msg = ($person['first_name'] ?? 'They') . ' is now in this class.';
            break;
        default:
            throw new InvalidArgumentException('Unknown action.');
    }
    header('Location: ' . $back . 'msg=' . urlencode($msg));
} catch (Throwable $e) {
    header('Location: ' . $back . 'err=' . urlencode($e->getMessage()));
}
exit;
