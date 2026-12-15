<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../settings.php';
require_once __DIR__ . '/../mailer.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/ActivityLog.php';

class UserManagement {
    private static function pdo(): PDO {
        return pdo();
    }

    private static function str(string $v): string {
        return trim($v);
    }

    private static function normEmail(?string $email): ?string {
        if ($email === null) return null;
        $email = strtolower(trim($email));
        return $email === '' ? null : $email;
    }

    // Activity logging - do not perform extra queries, just log what's provided.
    private static function log(string $action, ?int $targetUserId, array $details = []): void {
        try {
            // Actor is the currently logged in user (if any). May be null for some flows.
            $ctx = UserContext::getLoggedInUserContext();
            $meta = $details;
            if ($targetUserId !== null && !array_key_exists('target_user_id', $meta)) {
                $meta['target_user_id'] = (int)$targetUserId;
            }
            ActivityLog::log($ctx, (string)$action, (array)$meta);
        } catch (\Throwable $e) {
            // Best-effort logging; never disrupt the main flow.
        }
    }

    private static function assertAdmin(?UserContext $ctx): void {
        if (!$ctx || !$ctx->admin) {
            throw new RuntimeException('Admins only');
        }
    }

    private static function assertCanUpdate(?UserContext $ctx, int $targetUserId): void {
        if (!$ctx) {
            throw new RuntimeException('Login required');
        }
        if (!$ctx->admin && $ctx->id !== $targetUserId) {
            throw new RuntimeException('Forbidden (assertCanUpdate)');
        }
    }

    // Find user by email for authentication
    public static function findAuthByEmail(string $email): ?array {
        $email = self::normEmail($email);
        if (!$email) return null;
        $st = self::pdo()->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
        $st->execute([$email]);
        $row = $st->fetch();
        return $row ?: null;
    }

    // Find user by ID
    /**
     * Everyone who can be picked on the login form, by first name. Two people
     * with the same first name get their last initial added ("Eve R.").
     * With $classId, only the people of that class (ClassManagement): those
     * whose class it is and those who teach it (a teacher of several classes
     * is on each one's list). With them, if it is the first class, anyone who
     * is in no class at all, so that nobody is left off every list.
     * 'grown_up' is true for a parent or a teacher: the login form shows the students first, and the grown-ups behind "Are you a parent or a teacher?".
     * @return array<int,array{id:int,label:string,avatar:string,grown_up:bool}>
     */
    public static function listForLogin(?int $classId = null): array {
        require_once __DIR__ . '/ClassManagement.php';
        if ($classId !== null && ClassManagement::isAvailable()) {
            $st = self::pdo()->prepare(
                'SELECT u.* FROM users u LEFT JOIN class_members m ON m.user_id = u.id
                 WHERE m.class_id = ? OR (m.user_id IS NULL AND ? = 1) ' . ClassManagement::orTeachesSql('u.id', $classId) . '
                 ORDER BY u.first_name, u.last_name, u.id'
            );
            $st->execute([$classId, ClassManagement::defaultClassId() === $classId ? 1 : 0]);
            $rows = $st->fetchAll();
        } else {
            $rows = self::pdo()->query('SELECT * FROM users ORDER BY first_name, last_name, id')->fetchAll();
        }
        $counts = array_count_values(array_map(static fn(array $r): string => mb_strtolower(trim((string)$r['first_name'])), $rows));
        $teaching = ClassManagement::classesByUser();
        $people = [];
        foreach ($rows as $r) {
            $first = trim((string)$r['first_name']);
            $label = $first;
            if ($counts[mb_strtolower($first)] > 1 && trim((string)$r['last_name']) !== '') {
                $label .= ' ' . mb_strtoupper(mb_substr(trim((string)$r['last_name']), 0, 1)) . '.';
            }
            // A grown-up (a parent, a teacher): the login form lists them apart from the students.
            $grownUp = self::isTeacherGrade($r) || !empty($teaching[(int)$r['id']]['is_teacher']);
            $people[] = ['id' => (int)$r['id'], 'label' => $label, 'avatar' => (string)$r['avatar'], 'grown_up' => $grownUp];
        }
        return $people;
    }

    public static function findById(int $id): ?array {
        $st = self::pdo()->prepare('SELECT * FROM users WHERE id=? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    // Create a new user (admin-created). Two modes:
    //  - require_password_setup (default): sends an activation email; the user
    //    verifies their address and sets their own password
    //  - password: created directly with the given password, email pre-verified
    public static function createUser(UserContext $ctx, array $data): int {
        self::assertAdmin($ctx);

        $first = self::str($data['first_name'] ?? '');
        $last = self::str($data['last_name'] ?? '');
        $email = self::normEmail($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $isAdmin = !empty($data['is_admin']) ? 1 : 0;
        $requirePasswordSetup = !empty($data['require_password_setup']);

        if ($first === '' || $last === '') {
            throw new InvalidArgumentException('First and last name are required.');
        }
        if (!$email) {
            throw new InvalidArgumentException('Email is required.');
        }
        if (self::emailExists($email)) {
            throw new InvalidArgumentException('Email already exists.');
        }

        if ($requirePasswordSetup) {
            // Create user with empty password hash and verification token for password setup
            $token = bin2hex(random_bytes(32));

            $st = self::pdo()->prepare(
                "INSERT INTO users (first_name,last_name,email,password_hash,is_admin,email_verify_token,email_verified_at)
                 VALUES (?,?,?,'',?,?,NULL)"
            );
            $st->execute([$first, $last, $email, $isAdmin, $token]);
            $id = (int)self::pdo()->lastInsertId();

            // Send verification email that will lead to password setup
            send_verification_email($email, $token, $first);

            self::log('user.create', $id, ['email' => $email, 'is_admin' => $isAdmin, 'requires_password_setup' => true]);
        } else {
            if ($password === '') {
                throw new InvalidArgumentException('Password is required when not using the password setup flow.');
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $st = self::pdo()->prepare(
                "INSERT INTO users (first_name,last_name,email,password_hash,is_admin,email_verify_token,email_verified_at)
                 VALUES (?,?,?,?,?,NULL,NOW())"
            );
            $st->execute([$first, $last, $email, $hash, $isAdmin]);
            $id = (int)self::pdo()->lastInsertId();

            self::log('user.create', $id, ['email' => $email, 'is_admin' => $isAdmin]);
        }

        return $id;
    }

    // ---- accounts in a class, made and looked after by its teachers -----------

    /**
     * Make an account in a class: a student, with 'is_teacher' another
     * teacher of it, or with 'is_parent' a parent (grade "Parent": no student, no power over the class). For the class's teachers and for admins
     * (ClassManagement::canManage). The account has no email: its password is
     * the one given here, and it can sign in straight away. It gets a puzzle
     * site like every account.
     * @param array $data first_name, last_name, password, grade?, is_teacher?, is_parent?, email?
     * @return int the new user's id
     */
    public static function createInClass(UserContext $ctx, int $classId, array $data): int {
        require_once __DIR__ . '/ClassManagement.php';
        require_once __DIR__ . '/SiteManagement.php';
        if (!ClassManagement::canManage($ctx, $classId)) {
            throw new RuntimeException('Only a teacher of the class can add people to it.');
        }
        $first = self::str($data['first_name'] ?? '');
        $last = self::str($data['last_name'] ?? '');
        $password = (string)($data['password'] ?? '');
        $asTeacher = !empty($data['is_teacher']);
        $asParent = !$asTeacher && !empty($data['is_parent']);
        // A grown-up needs no school grade: theirs is "Teacher" or "Parent".
        $grade = $asTeacher ? self::TEACHER_GRADE : ($asParent ? self::PARENT_GRADE : (int)($data['grade'] ?? self::DEFAULT_GRADE));
        if ($first === '' || $last === '') {
            throw new InvalidArgumentException('First and last name are required.');
        }
        if (mb_strlen($first) > 100 || mb_strlen($last) > 100) {
            throw new InvalidArgumentException('That name is too long.');
        }
        self::assertStudentPassword($password);
        if (!isset(self::GRADES[$grade])) {
            throw new InvalidArgumentException('Pick a grade.');
        }
        // An email address is optional (a parent's, for password-reset mail); nobody signs in with it.
        $email = self::cleanEmail((string)($data['email'] ?? ''), 0);
        if (!$asTeacher && !$asParent && ClassManagement::studentCount($classId) >= ClassManagement::MAX_STUDENTS) {
            throw new InvalidArgumentException('This class already has ' . ClassManagement::MAX_STUDENTS . ' students, which is as many as a class can hold.');
        }

        $st = self::pdo()->prepare(
            "INSERT INTO users (first_name, last_name, email, password_hash, is_admin, email_verify_token, email_verified_at, grade)
             VALUES (?, ?, ?, ?, 0, NULL, NOW(), ?)"
        );
        $st->execute([$first, $last, $email, password_hash($password, PASSWORD_DEFAULT), $grade]);
        $id = (int)self::pdo()->lastInsertId();
        ClassManagement::place($ctx, $id, $classId, $asTeacher);
        self::logAs($ctx, 'user.create_in_class', $id, ['class_id' => $classId, 'is_teacher' => $asTeacher, 'is_parent' => $asParent, 'grade' => $grade]);

        // Their site, made in their own name (a site is its owner's or an admin's to make).
        try {
            SiteManagement::createForUser(new UserContext($id, false), $id, $first, SiteManagement::defaultTitleFor($first));
        } catch (\Throwable $e) {
            // An admin can make it from the account's page.
        }
        return $id;
    }

    /**
     * Change a student's name and grade: an admin, or a teacher of the student's class (ClassManagement::canManageStudent).
     * With $email (not null) their email address too, '' for none: the page offers it for a parent or a teacher,
     * who may want password-reset mail; nobody signs in with it.
     */
    public static function updateStudent(UserContext $ctx, int $id, string $first, string $last, int $grade, ?string $email = null): void {
        require_once __DIR__ . '/ClassManagement.php';
        if (!ClassManagement::canManageStudent($ctx, $id)) {
            throw new RuntimeException('You can only change the students of your own class.');
        }
        $first = self::str($first);
        $last = self::str($last);
        if ($first === '' || $last === '' || mb_strlen($first) > 100 || mb_strlen($last) > 100) {
            throw new InvalidArgumentException('First and last name are required.');
        }
        if (!isset(self::GRADES[$grade])) {
            throw new InvalidArgumentException('Pick a grade.');
        }
        if ($email !== null) {
            $email = self::cleanEmail($email, $id);
        }
        $st = self::pdo()->prepare('UPDATE users SET first_name = ?, last_name = ?, grade = ? WHERE id = ?');
        $st->execute([$first, $last, $grade, $id]);
        if ($email !== null || func_num_args() > 5) {
            $st = self::pdo()->prepare('UPDATE users SET email = ? WHERE id = ?');
            $st->execute([$email, $id]);
        }
        self::logAs($ctx, 'user.update_student', $id, ['first_name' => $first, 'last_name' => $last, 'grade' => $grade] + (func_num_args() > 5 ? ['email_changed' => true] : []));
    }

    /** An email address typed for an account ($exceptId: the account's own id, 0 for a new one): tidied, null for none; refused when it is no address or another account's. */
    private static function cleanEmail(string $email, int $exceptId): ?string {
        $email = self::normEmail($email);
        if ($email === null) {
            return null;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            throw new InvalidArgumentException('That does not look like an email address.');
        }
        $taken = self::pdo()->prepare('SELECT 1 FROM users WHERE email = ? AND id <> ? LIMIT 1');
        $taken->execute([$email, $exceptId]);
        if ($taken->fetchColumn()) {
            throw new InvalidArgumentException('Another account already has that email address.');
        }
        return $email;
    }

    /** Give a student a new password: an admin, or a teacher of the student's class. */
    public static function setStudentPassword(UserContext $ctx, int $id, string $newPassword): void {
        require_once __DIR__ . '/ClassManagement.php';
        if (!ClassManagement::canManageStudent($ctx, $id)) {
            throw new RuntimeException('You can only set passwords for the students of your own class.');
        }
        self::assertStudentPassword($newPassword);
        // A password set by a teacher also makes the account usable if it was waiting on an email.
        $st = self::pdo()->prepare('UPDATE users SET password_hash = ?, email_verified_at = COALESCE(email_verified_at, NOW()), email_verify_token = NULL WHERE id = ?');
        $st->execute([password_hash($newPassword, PASSWORD_DEFAULT), $id]);
        // A password someone else chose is not the account's own strong one.
        self::markStrongPassword($id, false);
        self::logAs($ctx, 'user.set_student_password', $id, []);
    }

    private static function assertStudentPassword(string $password): void {
        require_once __DIR__ . '/ClassManagement.php';
        if (mb_strlen($password) < ClassManagement::MIN_PASSWORD_CHARS) {
            throw new InvalidArgumentException('A password needs at least ' . ClassManagement::MIN_PASSWORD_CHARS . ' characters.');
        }
        if (strlen($password) > 200) {
            throw new InvalidArgumentException('That password is too long.');
        }
    }

    /** An activity-log line for something $ctx did to user $id. */
    private static function logAs(UserContext $ctx, string $action, int $id, array $meta): void {
        try {
            ActivityLog::log($ctx, $action, ['target_user_id' => $id] + $meta);
        } catch (\Throwable $e) {
            // Best-effort logging; never disrupt the main flow.
        }
    }

    // Find a user by their email verification token
    public static function findByVerifyToken(string $token): ?array {
        if ($token === '') return null;
        $st = self::pdo()->prepare('SELECT * FROM users WHERE email_verify_token = ? LIMIT 1');
        $st->execute([$token]);
        $row = $st->fetch();
        return $row ?: null;
    }

    // Find a user who verified via token but still needs to set their initial password
    public static function findPendingPasswordSetupByToken(string $token): ?array {
        $user = self::findByVerifyToken($token);
        if (!$user || $user['password_hash'] !== '') return null;
        return $user;
    }

    // Complete the account-activation flow: set the initial password, mark the email
    // verified, and clear the token. Returns the updated user row, or null if the
    // token is invalid or the account already has a password.
    public static function completeInitialPasswordSetup(string $token, string $newPassword): ?array {
        $user = self::findPendingPasswordSetupByToken($token);
        if (!$user) return null;

        if ($newPassword === '') {
            throw new InvalidArgumentException('Password is required.');
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $st = self::pdo()->prepare(
            'UPDATE users SET password_hash = ?, email_verify_token = NULL, email_verified_at = NOW() WHERE id = ?'
        );
        $ok = $st->execute([$hash, (int)$user['id']]);
        if (!$ok) return null;

        ActivityLog::log(new UserContext((int)$user['id'], !empty($user['is_admin'])), 'user.initial_password_set', []);

        return self::findById((int)$user['id']);
    }

    // Verify email by token
    public static function verifyByToken(string $token): bool {
        if ($token === '') return false;
        $pdo = self::pdo();
        $st = $pdo->prepare('SELECT id FROM users WHERE email_verify_token = ? LIMIT 1');
        $st->execute([$token]);
        $row = $st->fetch();
        if (!$row) return false;

        $upd = $pdo->prepare('UPDATE users SET email_verified_at = NOW(), email_verify_token = NULL WHERE id = ?');
        return $upd->execute([(int)$row['id']]);
    }

    // Set password reset token
    // ---- strong passwords ---------------------------------------------------------

    /** The fewest characters of a strong password. */
    public const STRONG_MIN_CHARS = 10;

    /** What is wrong with a password that is not strong enough, in words for the person, or null when it is strong: at least STRONG_MIN_CHARS characters, with a letter and a digit. */
    public static function strongPasswordProblem(string $password): ?string {
        if (mb_strlen($password) < self::STRONG_MIN_CHARS) {
            return 'A strong password has at least ' . self::STRONG_MIN_CHARS . ' characters.';
        }
        if (!preg_match('/\p{L}/u', $password) || !preg_match('/\d/', $password)) {
            return 'A strong password has at least one letter and at least one number.';
        }
        if (strlen($password) > 200) {
            return 'That password is too long.';
        }
        return null;
    }

    /**
     * Whether an account may send forms on the class, parent and admin pages: it has set a strong password
     * through a link sent to its email address (users.strong_password_at). True for everyone before
     * migration 013, when nothing is asked.
     */
    public static function hasStrongPassword(?array $user): bool {
        return $user !== null && (!array_key_exists('strong_password_at', $user) || $user['strong_password_at'] !== null);
    }

    /** Record (true) or forget (false) that an account's password is a strong one set from an emailed link. Nothing before migration 013. */
    private static function markStrongPassword(int $id, bool $strong): void {
        try {
            $st = self::pdo()->prepare('UPDATE users SET strong_password_at = ' . ($strong ? 'NOW()' : 'NULL') . ' WHERE id = ?');
            $st->execute([$id]);
        } catch (\PDOException $e) {
            // the column is not there yet
        }
    }

    /**
     * "Create a stronger password": email the signed-in person a link to set one (the password-reset link,
     * which only takes a strong password). An account with no email address yet gives one here, $email, and
     * it becomes the account's; one that has an address is sent to that, whatever $email says.
     * @return string the address the link went to
     */
    public static function sendStrongPasswordLink(UserContext $ctx, string $email = ''): string {
        $user = self::findById($ctx->id);
        if (!$user) {
            throw new RuntimeException('Login required');
        }
        $address = self::normEmail((string)($user['email'] ?? ''));
        if ($address === null) {
            $address = self::cleanEmail($email, $ctx->id);
            if ($address === null) {
                throw new InvalidArgumentException('Type your email address: the link is sent there.');
            }
            $st = self::pdo()->prepare('UPDATE users SET email = ? WHERE id = ?');
            $st->execute([$address, $ctx->id]);
            self::logAs($ctx, 'user.set_own_email', $ctx->id, []);
        }
        if (self::setPasswordResetToken($address) === null) {
            throw new RuntimeException('The link could not be sent. Please try again.');
        }
        self::logAs($ctx, 'user.strong_password_link', $ctx->id, []);
        return $address;
    }

    public static function setPasswordResetToken(string $email): ?string {
        $email = self::normEmail($email);
        if (!$email) return null;

        $user = self::findAuthByEmail($email);
        if (!$user) return null;

        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + (30 * 60)); // 30 minutes

        $st = self::pdo()->prepare(
            "UPDATE users SET password_reset_token_hash=?, password_reset_expires_at=? WHERE id=?"
        );
        $st->execute([$tokenHash, $expiresAt, (int)$user['id']]);

        // Send reset email
        send_password_reset_email($email, $token, $user['first_name'] ?? '');

        return $token;
    }

    // Verify password reset token and get user
    /** How long a link made by createPasswordResetToken() works for. */
    public const RESET_LINK_HOURS = 48;

    /**
     * Make a password-reset token for a user without emailing anyone, for an
     * admin to hand over as a link (/reset_password.php?token=...). It works
     * for an account with no email or no password yet too: whoever opens the
     * link sets the password. Admins only. Like any reset token it works once,
     * replaces any earlier one for that user, and expires (RESET_LINK_HOURS).
     */
    public static function createPasswordResetToken(UserContext $ctx, int $id): string {
        if (!$ctx->admin) {
            throw new RuntimeException('Admins only');
        }
        if (!self::findById($id)) {
            throw new RuntimeException('User not found.');
        }
        $token = bin2hex(random_bytes(32));
        $st = self::pdo()->prepare(
            'UPDATE users SET password_reset_token_hash = ?, password_reset_expires_at = DATE_ADD(NOW(), INTERVAL ? HOUR) WHERE id = ?'
        );
        $st->execute([hash('sha256', $token), self::RESET_LINK_HOURS, $id]);
        self::log('user.password_reset_link_created', $id);
        return $token;
    }

    public static function getUserByResetToken(string $token): ?array {
        if ($token === '') return null;

        $tokenHash = hash('sha256', $token);
        $st = self::pdo()->prepare(
            'SELECT * FROM users WHERE password_reset_token_hash = ? AND password_reset_expires_at > NOW() LIMIT 1'
        );
        $st->execute([$tokenHash]);
        $row = $st->fetch();
        return $row ?: null;
    }

    // Complete password reset
    public static function completePasswordReset(string $token, string $newPassword): bool {
        $user = self::getUserByResetToken($token);
        if (!$user) return false;

        // A password set from an emailed link is always a strong one: this is how an account gets one.
        $problem = self::strongPasswordProblem($newPassword);
        if ($problem !== null) {
            throw new InvalidArgumentException($problem);
        }

        // Completing a reset proves control of the email address, so also mark
        // it verified.
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $st = self::pdo()->prepare(
            'UPDATE users SET password_hash=?, password_reset_token_hash=NULL, password_reset_expires_at=NULL,
                    email_verified_at=COALESCE(email_verified_at, NOW()), email_verify_token=NULL WHERE id=?'
        );
        $ok = $st->execute([$hash, (int)$user['id']]);

        if ($ok) {
            self::markStrongPassword((int)$user['id'], true);
            self::log('user.password_reset', (int)$user['id']);
        }

        return $ok;
    }

    // Check if email exists
    public static function emailExists(string $email): bool {
        $norm = self::normEmail($email);
        if (!$norm) return false;
        $st = self::pdo()->prepare('SELECT 1 FROM users WHERE email = ? LIMIT 1');
        $st->execute([$norm]);
        return (bool)$st->fetchColumn();
    }

    // List all users (admin only)
    public static function listUsers(string $search = ''): array {
        $sql = 'SELECT id, first_name, last_name, email, is_admin, email_verified_at, created_at, avatar,
                       (password_hash <> \'\') AS has_password FROM users';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ?';
            $searchTerm = '%' . $search . '%';
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }

        $sql .= ' ORDER BY last_name, first_name';

        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /**
     * Accounts whose name has every word of $query in it (or whose email starts with it), by name;
     * with nothing typed, the first by name. For the "find a person" boxes
     * (admin/user_search_eval.php). Admins only.
     * @return array<int,array{id:int,first_name:string,last_name:string,email:?string,is_admin:int}>
     */
    public static function search(UserContext $ctx, string $query, int $limit = 12): array {
        self::assertAdmin($ctx);
        $where = [];
        $params = [];
        foreach (array_slice(preg_split('/\s+/', trim(mb_substr($query, 0, 100)), -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 4) as $word) {
            $word = addcslashes($word, '%_\\');
            // Anywhere in a name; an email only from its start (or every address would match "com").
            $where[] = '(first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)';
            array_push($params, '%' . $word . '%', '%' . $word . '%', $word . '%');
        }
        $st = self::pdo()->prepare(
            'SELECT id, first_name, last_name, email, is_admin FROM users' . ($where !== [] ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY first_name, last_name, id LIMIT ' . max(1, min(200, $limit))
        );
        $st->execute($params);
        return $st->fetchAll();
    }

    // Update user profile (name/email). A non-empty email must be valid and unused.
    public static function updateProfile(UserContext $ctx, int $id, array $fields): bool {
        self::assertCanUpdate($ctx, $id);

        $allowed = ['first_name', 'last_name', 'email'];
        $set = [];
        $params = [];

        foreach ($allowed as $key) {
            if (!array_key_exists($key, $fields)) continue;

            if ($key === 'email') {
                $val = self::normEmail($fields['email']);
                if ($val === null) {
                    throw new InvalidArgumentException('Email is required.');
                }
                if (!filter_var($val, FILTER_VALIDATE_EMAIL)) {
                    throw new InvalidArgumentException('Valid email is required.');
                }
                $set[] = 'email = ?';
                $params[] = $val;
            } else {
                $val = self::str($fields[$key]);
                if ($val === '') {
                    throw new InvalidArgumentException("$key cannot be empty");
                }
                $set[] = "$key = ?";
                $params[] = $val;
            }
        }

        if (empty($set)) return false;
        $params[] = $id;

        $sql = 'UPDATE users SET ' . implode(', ', $set) . ' WHERE id = ?';
        $st = self::pdo()->prepare($sql);
        $ok = $st->execute($params);

        if ($ok) {
            $updatedFields = array_intersect_key($fields, array_flip($allowed));
            self::log('user.update', $id, $updatedFields);
        }

        return $ok;
    }

    // Delete user
    public static function deleteUser(UserContext $ctx, int $id): bool {
        self::assertAdmin($ctx);
        if ($id === $ctx->id) {
            throw new RuntimeException('You cannot delete your own account.');
        }

        $st = self::pdo()->prepare('DELETE FROM users WHERE id = ?');
        $ok = $st->execute([$id]);

        if ($ok) {
            self::log('user.delete', $id);
        }

        return $ok;
    }

    // Set admin flag
    public static function setAdminFlag(UserContext $ctx, int $id, bool $isAdmin): bool {
        self::assertAdmin($ctx);

        $st = self::pdo()->prepare('UPDATE users SET is_admin = ? WHERE id = ?');
        $ok = $st->execute([$isAdmin ? 1 : 0, $id]);

        if ($ok) {
            self::log('user.set_admin', $id, ['is_admin' => $isAdmin ? 1 : 0]);
        }

        return $ok;
    }

    /** The school grades a person can be in, and "Teacher". Stored in users.grade. */
    public const GRADES = [
        0 => 'Kindergarten', 1 => '1st grade', 2 => '2nd grade', 3 => '3rd grade', 4 => '4th grade',
        5 => '5th grade', 6 => '6th grade', 7 => '7th grade', 8 => '8th grade', 9 => '9th grade', 10 => '10th grade',
        11 => '11th grade', 12 => '12th grade', self::TEACHER_GRADE => 'Teacher', self::PARENT_GRADE => 'Parent',
    ];
    /**
     * Not a school grade: the choice for a grown-up. An account with it may open every section (each grade's
     * Lightning, both Algebras, every Puzzle Game set) and every level of them, and is on no leaderboard and
     * not counted as a student. It gives no power over a class: that is ClassManagement's class_teachers.
     */
    public const TEACHER_GRADE = 13;
    /**
     * The grade of a parent's account: everything TEACHER_GRADE is (every section open, on no leaderboard, not a
     * student), under its own name. A parent's children are ClassManagement's parent_children.
     */
    public const PARENT_GRADE = 14;
    /** The grades that are not school grades. */
    public const GROWN_UP_GRADES = [self::TEACHER_GRADE, self::PARENT_GRADE];

    /** Whether a users row has a grown-up's grade, "Teacher" or "Parent". */
    public static function isTeacherGrade(?array $user): bool {
        return $user !== null && in_array((int)($user['grade'] ?? -1), self::GROWN_UP_GRADES, true);
    }

    /** Whether a users row is a parent's account. */
    public static function isParent(?array $user): bool {
        return $user !== null && (int)($user['grade'] ?? -1) === self::PARENT_GRADE;
    }

    /** What a student's "Lightning Skills" can be set to lead to ('lightning' = the 4th to 6th grade game). */
    public const LIGHTNING_CHOICES = ['lightning1', 'lightning2', 'lightning3', 'lightning'];
    /** What a student's algebra link can be set to ('none' = no link). */
    public const ALGEBRA_CHOICES = ['algebra', 'algebra2', 'none'];

    /**
     * What a person has been given in place of their grade's games: ['lightning' => ..., 'puzzles' => ..., 'algebra' => ...],
     * each '' when it goes by grade (always, before migration 012).
     */
    public static function defaultsOf(?array $user): array {
        return [
            'lightning' => in_array($user['lightning_course'] ?? '', self::LIGHTNING_CHOICES, true) ? (string)$user['lightning_course'] : '',
            'puzzles' => (string)($user['puzzle_curriculum'] ?? ''),
            'algebra' => in_array($user['algebra_course'] ?? '', self::ALGEBRA_CHOICES, true) ? (string)$user['algebra_course'] : '',
        ];
    }

    /**
     * Say which lightning game, Puzzle Game set and algebra course a student's pages lead to ('' = by grade):
     * an admin, or a teacher of the student's class.
     */
    public static function setDefaults(UserContext $ctx, int $id, string $lightning, string $puzzles, string $algebra): void {
        require_once __DIR__ . '/ClassManagement.php';
        require_once __DIR__ . '/PuzzleGameSkills.php';
        if (!ClassManagement::canManageStudent($ctx, $id)) {
            throw new RuntimeException('You can only change the students of your own class.');
        }
        if (($lightning !== '' && !in_array($lightning, self::LIGHTNING_CHOICES, true))
            || ($puzzles !== '' && !PuzzleGameSkills::isCurriculum($puzzles))
            || ($algebra !== '' && !in_array($algebra, self::ALGEBRA_CHOICES, true))) {
            throw new InvalidArgumentException('Pick from the lists.');
        }
        try {
            $st = self::pdo()->prepare('UPDATE users SET lightning_course = ?, puzzle_curriculum = ?, algebra_course = ? WHERE id = ?');
            $st->execute([$lightning, $puzzles, $algebra, $id]);
        } catch (\PDOException $e) {
            throw new InvalidArgumentException('Choosing a student\'s games needs a database update: apply 012_parents_and_defaults.sql under Admin → Migrations.');
        }
        self::logAs($ctx, 'user.set_defaults', $id, ['lightning' => $lightning, 'puzzles' => $puzzles, 'algebra' => $algebra]);
    }
    /** What everyone is until an admin says otherwise, and what puzzles were written for before grades existed. */
    public const DEFAULT_GRADE = 4;

    /**
     * A user row's grade. Reads as DEFAULT_GRADE where the column is not there
     * yet (migration 005 not applied), so nothing breaks in the meantime.
     */
    public static function gradeOf(?array $user): int {
        $grade = $user['grade'] ?? null;
        return $grade !== null && isset(self::GRADES[(int)$grade]) ? (int)$grade : self::DEFAULT_GRADE;
    }

    public static function gradeLabel(int $grade): string {
        return self::GRADES[$grade] ?? self::GRADES[self::DEFAULT_GRADE];
    }

    /**
     * Everyone's grade: user_id => grade. Empty where the column is not there
     * yet, so callers fall back to gradeOf(null), the default.
     */
    public static function gradesByUser(): array {
        try {
            return array_map('intval', array_column(self::pdo()->query('SELECT id, grade FROM users')->fetchAll(), 'grade', 'id'));
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** Set the grade puzzles are written for. Admins only. */
    public static function setGrade(UserContext $ctx, int $id, int $grade): bool {
        self::assertAdmin($ctx);
        if (!isset(self::GRADES[$grade])) {
            throw new InvalidArgumentException('Pick a grade from the list.');
        }
        $st = self::pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?');
        $ok = $st->execute([$grade, $id]);
        if ($ok) {
            self::log('user.set_grade', $id, ['grade' => $grade]);
        }
        return $ok;
    }

    /** Choose the picture that stands for a user ('' = none). Keys: Avatars::OPTIONS. */
    public static function setAvatar(UserContext $ctx, int $id, string $avatar): bool {
        self::assertCanUpdate($ctx, $id);
        require_once __DIR__ . '/Avatars.php';
        if ($avatar !== '' && !Avatars::isValid($avatar)) {
            throw new InvalidArgumentException('Pick one of the pictures.');
        }
        $st = self::pdo()->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        $ok = $st->execute([$avatar, $id]);
        if ($ok) {
            self::log('user.set_avatar', $id, ['avatar' => $avatar]);
        }
        return $ok;
    }

    // Change password
    public static function changePassword(UserContext $ctx, int $id, string $newPassword): bool {
        self::assertCanUpdate($ctx, $id);

        if ($newPassword === '') {
            throw new InvalidArgumentException('New password is required.');
        }
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $st = self::pdo()->prepare("UPDATE users SET password_hash=? WHERE id=?");
        $ok = $st->execute([$hash, $id]);

        if ($ok) {
            // Changed to a weaker one, the account has to make a strong one again before it changes anything.
            if (self::strongPasswordProblem($newPassword) !== null) {
                self::markStrongPassword($id, false);
            }
            self::log('user.change_password', $id);
        }

        return $ok;
    }

    // Set email verification token (for re-sending activation/verification emails)
    public static function setEmailVerificationToken(UserContext $ctx, int $id): string {
        self::assertAdmin($ctx);

        $token = bin2hex(random_bytes(32));
        $st = self::pdo()->prepare('UPDATE users SET email_verify_token = ?, email_verified_at = NULL WHERE id = ?');
        $ok = $st->execute([$token, $id]);

        if (!$ok) {
            throw new RuntimeException('Failed to set email verification token.');
        }

        self::log('user.email_verification_token_set', $id);
        return $token;
    }
}
