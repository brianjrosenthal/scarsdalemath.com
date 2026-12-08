<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/ActivityLog.php';

/**
 * Classes: every account belongs to one class, and some members of a class
 * are its teachers. All SQL for classes and class_members lives here.
 *
 *   - An admin makes classes, says who teaches them, and moves people between them.
 *   - A teacher (and an admin) adds accounts to the class, students or other
 *     teachers, and sets a student's name, grade and password. A teacher
 *     cannot change another teacher or an admin, and nobody but an admin
 *     deletes an account. The accounts themselves are written by
 *     UserManagement, which asks here whether it is allowed.
 *   - Every class has its own address, its code in front of the main host:
 *     the class with code SCARSDALE4 is at scarsdale4.<main host> (hostFor(),
 *     findByHost()). The whole site answers there as it does on the main
 *     host; what differs is that signing in there lists only that class.
 *     On the main host the login form asks which class, and goes to its
 *     address. (config.local.php can switch the addresses off with
 *     define('CLASS_DOMAINS', false): the class is then chosen on the main
 *     host's own login form, and nobody is sent to another hostname.)
 *   - Leaderboards show the viewer's own class: LightningManagement and
 *     LeaderboardManagement add scopeSql() to their queries.
 *
 * The tables arrive with migration 007. Until it has been applied
 * isAvailable() is false: login lists everyone and the boards show everyone,
 * as they did before there were classes. Someone in no class (there should
 * be nobody, but an account can be made outside these pages) is listed under
 * the first class at login and sees everyone on the boards.
 */
final class ClassManagement {

    public const MAX_NAME_CHARS = 60;
    public const MAX_CODE_CHARS = 20;
    /** Students a class can hold (its teachers are not counted). */
    public const MAX_STUDENTS = 40;
    /** The shortest password a teacher can give a student. */
    public const MIN_PASSWORD_CHARS = 4;

    /** @var array<int,?int> user id => class id, remembered for the request */
    private static array $classOf = [];
    private static ?bool $available = null;

    private static function pdo(): PDO {
        return pdo();
    }

    private static function log(?UserContext $ctx, string $action, array $meta): void {
        try {
            ActivityLog::log($ctx, $action, $meta);
        } catch (\Throwable $e) {
            // Best-effort logging; never disrupt the main flow.
        }
    }

    private static function assertAdmin(?UserContext $ctx): void {
        if (!$ctx || !$ctx->admin) {
            throw new RuntimeException('Admins only');
        }
    }

    /** Forget what was remembered about who is in which class. Called after every change; tests call it after seeding by hand. */
    public static function forget(): void {
        self::$classOf = [];
        self::$available = null;
    }

    // ---- lookups --------------------------------------------------------------

    /** True when the classes tables exist (migration 007 has been applied). */
    public static function isAvailable(): bool {
        if (self::$available === null) {
            try {
                self::pdo()->query('SELECT 1 FROM class_members LIMIT 1');
                self::$available = true;
            } catch (\Throwable $e) {
                self::$available = false;
            }
        }
        return self::$available;
    }

    public static function findById(int $id): ?array {
        if (!self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare('SELECT * FROM classes WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Every class by name, with how many students and teachers it has. Empty before migration 007. */
    public static function listClasses(): array {
        if (!self::isAvailable()) {
            return [];
        }
        return self::pdo()->query(
            'SELECT c.*,
                    (SELECT COUNT(*) FROM class_members m WHERE m.class_id = c.id AND m.is_teacher = 0) AS student_count,
                    (SELECT COUNT(*) FROM class_members m WHERE m.class_id = c.id AND m.is_teacher = 1) AS teacher_count
             FROM classes c ORDER BY c.name'
        )->fetchAll();
    }

    /** The class new accounts go into when nobody says which: the first one made. Null if there is none. */
    public static function defaultClassId(): ?int {
        if (!self::isAvailable()) {
            return null;
        }
        $id = self::pdo()->query('SELECT id FROM classes ORDER BY id LIMIT 1')->fetchColumn();
        return $id === false ? null : (int)$id;
    }

    /** The class a person is in, or null (no class, or no classes yet). */
    public static function classIdOf(int $userId): ?int {
        if ($userId <= 0 || !self::isAvailable()) {
            return null;
        }
        if (!array_key_exists($userId, self::$classOf)) {
            $st = self::pdo()->prepare('SELECT class_id FROM class_members WHERE user_id = ?');
            $st->execute([$userId]);
            $id = $st->fetchColumn();
            self::$classOf[$userId] = $id === false ? null : (int)$id;
        }
        return self::$classOf[$userId];
    }

    /** The class a person teaches (the one they are in, if they are a teacher of it), or null. */
    public static function classTaughtBy(int $userId): ?int {
        if ($userId <= 0 || !self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare('SELECT class_id FROM class_members WHERE user_id = ? AND is_teacher = 1');
        $st->execute([$userId]);
        $id = $st->fetchColumn();
        return $id === false ? null : (int)$id;
    }

    /** May $ctx run this class (add people, see its roster)? Its teachers and admins may. */
    public static function canManage(?UserContext $ctx, int $classId): bool {
        return $ctx !== null && $classId > 0 && ($ctx->admin || self::classTaughtBy($ctx->id) === $classId);
    }

    /**
     * May $ctx change this person's name, grade and password? An admin may
     * change anyone. A teacher may change the students of their class: not
     * another teacher, not an admin, not themself (that is the profile page).
     */
    public static function canManageStudent(?UserContext $ctx, int $userId): bool {
        if ($ctx === null || !self::isAvailable()) {
            return false;
        }
        if ($ctx->admin) {
            return true;
        }
        $st = self::pdo()->prepare(
            'SELECT m.class_id, m.is_teacher, u.is_admin FROM class_members m JOIN users u ON u.id = m.user_id WHERE m.user_id = ?'
        );
        $st->execute([$userId]);
        $row = $st->fetch();
        return $row && (int)$row['is_teacher'] === 0 && (int)$row['is_admin'] === 0
            && self::classTaughtBy($ctx->id) === (int)$row['class_id'];
    }

    /**
     * The people of a class: teachers first, then by name.
     * @return array<int,array{id:int,first_name:string,last_name:string,avatar:string,grade:int,is_teacher:bool,is_admin:bool,has_password:bool,created_at:string}>
     */
    public static function membersOf(int $classId): array {
        if (!self::isAvailable()) {
            return [];
        }
        $st = self::pdo()->prepare(
            "SELECT u.*, m.is_teacher, (u.password_hash <> '') AS has_password
             FROM class_members m JOIN users u ON u.id = m.user_id
             WHERE m.class_id = ? ORDER BY m.is_teacher DESC, u.first_name, u.last_name, u.id"
        );
        $st->execute([$classId]);
        $members = [];
        foreach ($st->fetchAll() as $row) {
            $members[] = [
                'id' => (int)$row['id'], 'first_name' => (string)$row['first_name'], 'last_name' => (string)$row['last_name'],
                'avatar' => (string)($row['avatar'] ?? ''), 'grade' => (int)($row['grade'] ?? 4),
                'is_teacher' => (int)$row['is_teacher'] === 1, 'is_admin' => (int)$row['is_admin'] === 1,
                'has_password' => (int)$row['has_password'] === 1, 'created_at' => (string)$row['created_at'],
            ];
        }
        return $members;
    }

    public static function studentCount(int $classId): int {
        $st = self::pdo()->prepare('SELECT COUNT(*) FROM class_members WHERE class_id = ? AND is_teacher = 0');
        $st->execute([$classId]);
        return (int)$st->fetchColumn();
    }

    /** For the admin's list of users: user id => ['class_id', 'name', 'is_teacher']. People in no class are left out. */
    public static function classesByUser(): array {
        if (!self::isAvailable()) {
            return [];
        }
        $byUser = [];
        foreach (self::pdo()->query('SELECT m.user_id, m.class_id, m.is_teacher, c.name FROM class_members m JOIN classes c ON c.id = m.class_id')->fetchAll() as $row) {
            $byUser[(int)$row['user_id']] = ['class_id' => (int)$row['class_id'], 'name' => (string)$row['name'], 'is_teacher' => (int)$row['is_teacher'] === 1];
        }
        return $byUser;
    }

    // ---- a class's own address ---------------------------------------------------

    /** True when classes have addresses of their own: on unless config.local.php says define('CLASS_DOMAINS', false). */
    public static function domainsEnabled(): bool {
        return !defined('CLASS_DOMAINS') || (bool)CLASS_DOMAINS;
    }

    /**
     * A class's own hostname, "scarsdale4.icecreammath.com": its code, in
     * small letters, in front of the main host. '' when there is no real
     * main host to put it in front of (localhost) or the addresses are off.
     * $mainHost defaults to the one this request is on.
     */
    public static function hostFor(array $class, ?string $mainHost = null): string {
        require_once __DIR__ . '/SiteResolver.php';
        $main = strtolower(trim($mainHost ?? SiteResolver::mainHost()));
        if (!self::domainsEnabled() || $main === '' || $main === 'localhost' || $main === '127.0.0.1') {
            return '';
        }
        return strtolower((string)$class['code']) . '.' . $main;
    }

    /** The class whose own address $host is ("Scarsdale4.icecreammath.com" under the main host "icecreammath.com"), or null. */
    public static function findByHost(string $host, ?string $mainHost = null): ?array {
        require_once __DIR__ . '/SiteResolver.php';
        $main = $mainHost ?? SiteResolver::mainHost();
        $label = SiteResolver::subdomainSlug($host, $main);
        if ($label === null || !self::domainsEnabled() || !self::isAvailable()) {
            return null;
        }
        $st = self::pdo()->prepare('SELECT * FROM classes WHERE code = ? LIMIT 1');
        $st->execute([strtoupper($label)]);
        return $st->fetch() ?: null;
    }

    /** The address of the class a person is in, or '' (no class, or classes have no addresses here). */
    public static function hostOfUser(int $userId, ?string $mainHost = null): string {
        static $classes = null;
        $classId = self::classIdOf($userId);
        if ($classId === null) {
            return '';
        }
        if ($classes === null || !isset($classes[$classId])) {
            $classes = array_column(self::listClasses(), null, 'id');
        }
        return isset($classes[$classId]) ? self::hostFor($classes[$classId], $mainHost) : '';
    }

    /** The class whose address this request is on, or null (the main host, a child's custom domain, the command line). */
    public static function ofRequestHost(): ?array {
        static $found = false;
        if ($found === false) {
            $found = PHP_SAPI === 'cli' ? null : self::findByHost(request_host());
        }
        return $found;
    }

    // ---- who is on the boards ---------------------------------------------------

    /**
     * SQL that keeps a leaderboard to one person's class, for the column
     * $column holding a user id: " AND r.user_id IN (...)". $userId is whose
     * boards they are: the signed-in viewer by default. '' (no narrowing)
     * before migration 007, for nobody, and for someone in no class.
     */
    public static function scopeSql(string $column, ?int $userId = null): string {
        $userId = $userId ?? (UserContext::getLoggedInUserContext()->id ?? 0);
        $classId = self::classIdOf((int)$userId);
        return $classId === null ? '' : ' AND ' . $column . ' IN (SELECT user_id FROM class_members WHERE class_id = ' . $classId . ')';
    }

    // ---- classes (admins) -------------------------------------------------------

    private static function cleanName(string $name): string {
        $name = trim((string)preg_replace('/\s+/', ' ', $name));
        if ($name === '') {
            throw new InvalidArgumentException('Give the class a name.');
        }
        if (mb_strlen($name) > self::MAX_NAME_CHARS) {
            throw new InvalidArgumentException('A class name can be ' . self::MAX_NAME_CHARS . ' characters at most.');
        }
        return $name;
    }

    /** A class code as it is kept: capital letters and digits. Made from the name when none is given. */
    private static function cleanCode(string $code, string $name): string {
        $code = strtoupper((string)preg_replace('/[^A-Za-z0-9]/', '', $code !== '' ? $code : $name));
        $code = substr($code, 0, self::MAX_CODE_CHARS);
        if (strlen($code) < 3) {
            throw new InvalidArgumentException('A class code needs at least 3 letters or digits.');
        }
        // The code is also the class's address ({code}.<main host>), so not a name that means something else there.
        require_once __DIR__ . '/Slugger.php';
        if (in_array(strtolower($code), Slugger::RESERVED, true)) {
            throw new InvalidArgumentException('The class code ' . $code . ' cannot be used. Choose another.');
        }
        return $code;
    }

    private static function assertFree(string $name, string $code, int $exceptId = 0): void {
        $st = self::pdo()->prepare('SELECT name, code FROM classes WHERE (name = ? OR code = ?) AND id <> ?');
        $st->execute([$name, $code, $exceptId]);
        $taken = $st->fetch();
        if ($taken) {
            throw new InvalidArgumentException(strcasecmp((string)$taken['name'], $name) === 0
                ? 'There is already a class called ' . $name . '.' : 'The class code ' . $code . ' is already used by ' . $taken['name'] . '.');
        }
    }

    /** Make a class. $code may be '' (it is then made from the name). Returns its id. */
    public static function create(?UserContext $ctx, string $name, string $code = ''): int {
        self::assertAdmin($ctx);
        $name = self::cleanName($name);
        $code = self::cleanCode(trim($code), $name);
        self::assertFree($name, $code);
        $st = self::pdo()->prepare('INSERT INTO classes (name, code) VALUES (?, ?)');
        $st->execute([$name, $code]);
        $id = (int)self::pdo()->lastInsertId();
        self::log($ctx, 'class.create', ['class_id' => $id, 'name' => $name, 'code' => $code]);
        return $id;
    }

    public static function update(?UserContext $ctx, int $id, string $name, string $code): void {
        self::assertAdmin($ctx);
        if (self::findById($id) === null) {
            throw new InvalidArgumentException('That class is not there any more.');
        }
        $name = self::cleanName($name);
        $code = self::cleanCode(trim($code), $name);
        self::assertFree($name, $code, $id);
        $st = self::pdo()->prepare('UPDATE classes SET name = ?, code = ? WHERE id = ?');
        $st->execute([$name, $code, $id]);
        self::log($ctx, 'class.update', ['class_id' => $id, 'name' => $name, 'code' => $code]);
    }

    /** Delete a class that has nobody in it. (Move its people to another class first.) */
    public static function delete(?UserContext $ctx, int $id): void {
        self::assertAdmin($ctx);
        $class = self::findById($id);
        if ($class === null) {
            throw new InvalidArgumentException('That class is not there any more.');
        }
        $st = self::pdo()->prepare('SELECT COUNT(*) FROM class_members WHERE class_id = ?');
        $st->execute([$id]);
        if ((int)$st->fetchColumn() > 0) {
            throw new InvalidArgumentException('Move the people of ' . $class['name'] . ' to another class before deleting it.');
        }
        $st = self::pdo()->prepare('DELETE FROM classes WHERE id = ?');
        $st->execute([$id]);
        self::forget();
        self::log($ctx, 'class.delete', ['class_id' => $id, 'name' => (string)$class['name']]);
    }

    /** Put a person in a class (moving them out of the one they were in). They arrive as a student unless $asTeacher. Admins only. */
    public static function move(?UserContext $ctx, int $userId, int $classId, bool $asTeacher = false): void {
        self::assertAdmin($ctx);
        self::place($ctx, $userId, $classId, $asTeacher);
    }

    /** Make a member of a class one of its teachers, or a student again. Admins only. */
    public static function setTeacher(?UserContext $ctx, int $userId, bool $isTeacher): void {
        self::assertAdmin($ctx);
        $classId = self::classIdOf($userId);
        if ($classId === null) {
            throw new InvalidArgumentException('Put that person in a class first.');
        }
        if (!$isTeacher && self::studentCount($classId) >= self::MAX_STUDENTS) {
            throw new InvalidArgumentException('That class already has ' . self::MAX_STUDENTS . ' students.');
        }
        $st = self::pdo()->prepare('UPDATE class_members SET is_teacher = ? WHERE user_id = ?');
        $st->execute([$isTeacher ? 1 : 0, $userId]);
        self::log($ctx, 'class.set_teacher', ['user_id' => $userId, 'class_id' => $classId, 'is_teacher' => $isTeacher]);
    }

    /**
     * Write a person's place in a class. No permission check of its own: the
     * callers (move(), and UserManagement when it makes an account for a
     * class) have made theirs. A class holds MAX_STUDENTS students.
     */
    public static function place(?UserContext $ctx, int $userId, int $classId, bool $asTeacher): void {
        $class = self::findById($classId);
        if ($class === null) {
            throw new InvalidArgumentException('That class is not there.');
        }
        if (!$asTeacher && self::classIdOf($userId) !== $classId && self::studentCount($classId) >= self::MAX_STUDENTS) {
            throw new InvalidArgumentException($class['name'] . ' already has ' . self::MAX_STUDENTS . ' students, which is as many as a class can hold.');
        }
        $st = self::pdo()->prepare(
            'INSERT INTO class_members (user_id, class_id, is_teacher) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE class_id = VALUES(class_id), is_teacher = VALUES(is_teacher)'
        );
        $st->execute([$userId, $classId, $asTeacher ? 1 : 0]);
        self::forget();
        // Their site's name must be unlike the others in the class they are now in.
        require_once __DIR__ . '/SiteManagement.php';
        SiteManagement::fitSlugToClass($userId);
        self::log($ctx, 'class.place', ['user_id' => $userId, 'class_id' => $classId, 'is_teacher' => $asTeacher]);
    }
}
