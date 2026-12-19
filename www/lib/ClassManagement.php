<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/ActivityLog.php';

/**
 * Classes: every account belongs to one class (its "home" class,
 * class_members), and a class has teachers (class_teachers). All SQL for
 * classes, class_members and class_teachers lives here.
 *
 *   - A person can teach several classes, and need not belong to a class
 *     they teach. Whoever teaches at least one class is a teacher, everywhere:
 *     never counted or managed as a student, and left off every leaderboard.
 *     Everyone else is a student of their home class.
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
 *   - Leaderboards show the students of the class being looked at
 *     (viewingClassId(): the class whose address the viewer is on, if it is
 *     one of theirs, else their home class): LightningManagement and
 *     LeaderboardManagement add scopeSql() to their queries.
 *
 * The tables arrive with migration 007. Until it has been applied
 * isAvailable() is false: login lists everyone and the boards show everyone,
 * as they did before there were classes. Someone in no class (there should
 * be nobody, but an account can be made outside these pages) is listed under
 * the first class at login and sees everyone on the boards.
 * class_teachers arrives with migration 009; until then teachers are read
 * from class_members.is_teacher, one class each, as they were before it.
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
    private static ?bool $teachersTable = null;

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
        self::$teachersTable = null;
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

    /** True when class_teachers exists (migration 009 has been applied). */
    private static function hasTeachersTable(): bool {
        if (self::$teachersTable === null) {
            try {
                self::pdo()->query('SELECT 1 FROM class_teachers LIMIT 1');
                self::$teachersTable = true;
            } catch (\Throwable $e) {
                self::$teachersTable = false;
            }
        }
        return self::$teachersTable;
    }

    /**
     * Who teaches which class, as something to SELECT class_id, user_id FROM:
     * the class_teachers table, or before migration 009 the ticked rows of class_members.
     */
    private static function teachersSql(): string {
        return self::hasTeachersTable() ? 'class_teachers' : '(SELECT class_id, user_id FROM class_members WHERE is_teacher = 1)';
    }

    /** SQL true for a column holding the user id of someone who teaches no class and whose grade is neither "Teacher" nor "Parent": a student. */
    private static function isStudentSql(string $column): string {
        require_once __DIR__ . '/UserManagement.php';
        return $column . ' NOT IN (SELECT user_id FROM ' . self::teachersSql() . ' every_teacher)'
             . ' AND ' . $column . ' NOT IN (SELECT id FROM users WHERE grade IN (' . implode(', ', UserManagement::GROWN_UP_GRADES) . '))';
    }

    /** SQL to add to a WHERE: " AND {column} is a student's id" (no teacher of any class, no "Teacher" or "Parent" account). '' before migration 007. */
    public static function studentsOnlySql(string $column): string {
        return self::isAvailable() ? ' AND ' . self::isStudentSql($column) : '';
    }

    /** SQL to add to a WHERE: " OR {column} IN (the teachers of class $classId)". For UserManagement's login list. */
    public static function orTeachesSql(string $column, int $classId): string {
        return 'OR ' . $column . ' IN (SELECT user_id FROM ' . self::teachersSql() . ' class_teacher WHERE class_id = ' . $classId . ')';
    }

    /** Every class by name, with how many students and teachers it has. Empty before migration 007. */
    public static function listClasses(): array {
        if (!self::isAvailable()) {
            return [];
        }
        return self::pdo()->query(
            'SELECT c.*,
                    (SELECT COUNT(*) FROM class_members m WHERE m.class_id = c.id AND ' . self::isStudentSql('m.user_id') . ') AS student_count,
                    (SELECT COUNT(*) FROM ' . self::teachersSql() . ' t WHERE t.class_id = c.id) AS teacher_count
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

    /** A person's home class (the one they belong to), or null (no class, or no classes yet). */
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

    /** The classes a person teaches, by name: class ids. Empty for a student. */
    public static function classesTaughtBy(int $userId): array {
        if ($userId <= 0 || !self::isAvailable()) {
            return [];
        }
        $st = self::pdo()->prepare('SELECT t.class_id FROM ' . self::teachersSql() . ' t JOIN classes c ON c.id = t.class_id WHERE t.user_id = ? ORDER BY c.name');
        $st->execute([$userId]);
        return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
    }

    public static function teaches(int $userId, int $classId): bool {
        return in_array($classId, self::classesTaughtBy($userId), true);
    }

    /** Does this person teach any class? Then they are a teacher everywhere: no student, and on no leaderboard. */
    public static function isTeacher(int $userId): bool {
        return self::classesTaughtBy($userId) !== [];
    }

    /**
     * May SUPER_PASSWORD sign in as this users row? Only as a student: not as an admin, a teacher of any
     * class, or an account whose grade is "Teacher" or "Parent". Those accounts can see and change other
     * people's, so they are entered with their own password only.
     */
    public static function superPasswordMayEnter(?array $user): bool {
        require_once __DIR__ . '/UserManagement.php';
        return $user !== null
            && empty($user['is_admin'])
            && !UserManagement::isTeacherGrade($user)
            && !self::isTeacher((int)$user['id']);
    }

    /** May $ctx run this class (add people, see its roster)? Its teachers and admins may. */
    public static function canManage(?UserContext $ctx, int $classId): bool {
        return $ctx !== null && $classId > 0 && ($ctx->admin || self::teaches($ctx->id, $classId));
    }

    /**
     * May $ctx change this person's name, grade and password? An admin may
     * change anyone. A teacher may change the students of a class they teach:
     * not a teacher (of any class), not an admin, not themself (that is the profile page).
     */
    public static function canManageStudent(?UserContext $ctx, int $userId): bool {
        if ($ctx === null || !self::isAvailable()) {
            return false;
        }
        if ($ctx->admin) {
            return true;
        }
        $st = self::pdo()->prepare('SELECT m.class_id, u.is_admin FROM class_members m JOIN users u ON u.id = m.user_id WHERE m.user_id = ?');
        $st->execute([$userId]);
        $row = $st->fetch();
        return $row && (int)$row['is_admin'] === 0 && !self::isTeacher($userId) && self::teaches($ctx->id, (int)$row['class_id']);
    }

    /**
     * The people of a class: its teachers first (wherever their home class
     * is), then its students by name. 'is_teacher' = teaches THIS class;
     * 'home' = this is their home class. Someone whose home class this is but
     * who teaches only other classes is listed too, with 'is_teacher' false
     * and 'teaches_elsewhere' true: they are not a student here.
     * @return array<int,array{id:int,first_name:string,last_name:string,avatar:string,grade:int,is_parent:bool,is_teacher:bool,home:bool,teaches_elsewhere:bool,is_admin:bool,has_password:bool,created_at:string}>
     */
    public static function membersOf(int $classId): array {
        if (!self::isAvailable()) {
            return [];
        }
        require_once __DIR__ . '/UserManagement.php';
        $teachers = self::teachersSql();
        $st = self::pdo()->prepare(
            "SELECT u.*, (u.password_hash <> '') AS has_password,
                    (m.class_id IS NOT NULL AND m.class_id = ?) AS home,
                    EXISTS (SELECT 1 FROM $teachers t WHERE t.user_id = u.id AND t.class_id = ?) AS teaches_this,
                    EXISTS (SELECT 1 FROM $teachers t WHERE t.user_id = u.id) AS teaches_any
             FROM users u LEFT JOIN class_members m ON m.user_id = u.id
             WHERE m.class_id = ? OR u.id IN (SELECT user_id FROM $teachers t WHERE t.class_id = ?)
             ORDER BY teaches_this DESC, u.first_name, u.last_name, u.id"
        );
        $st->execute([$classId, $classId, $classId, $classId]);
        $members = [];
        foreach ($st->fetchAll() as $row) {
            $members[] = [
                'id' => (int)$row['id'], 'first_name' => (string)$row['first_name'], 'last_name' => (string)$row['last_name'],
                'avatar' => (string)($row['avatar'] ?? ''), 'grade' => (int)($row['grade'] ?? 4),
                'is_teacher' => (int)$row['teaches_this'] === 1, 'home' => (int)$row['home'] === 1,
                'teaches_elsewhere' => (int)$row['teaches_this'] === 0 && (int)$row['teaches_any'] === 1,
                'is_admin' => (int)$row['is_admin'] === 1,
                'is_parent' => (int)($row['grade'] ?? 4) === UserManagement::PARENT_GRADE,
                'has_password' => (int)$row['has_password'] === 1, 'created_at' => (string)$row['created_at'],
            ];
        }
        return $members;
    }

    /** The grade most of a class's students are in (the lower one of a tie), or null when it has no students. */
    public static function commonGradeOf(?int $classId): ?int {
        if ($classId === null || !self::isAvailable()) {
            return null;
        }
        try {
            $st = self::pdo()->prepare(
                'SELECT u.grade FROM class_members m JOIN users u ON u.id = m.user_id
                 WHERE m.class_id = ? AND ' . self::isStudentSql('m.user_id') . '
                 GROUP BY u.grade ORDER BY COUNT(*) DESC, u.grade LIMIT 1'
            );
            $st->execute([$classId]);
            $grade = $st->fetchColumn();
            return $grade === false || $grade === null ? null : (int)$grade;
        } catch (\Throwable $e) {
            return null;                    // no grade column yet
        }
    }

    /** How many students a class has: the people whose home class it is and who teach nothing. */
    public static function studentCount(int $classId): int {
        $st = self::pdo()->prepare('SELECT COUNT(*) FROM class_members m WHERE m.class_id = ? AND ' . self::isStudentSql('m.user_id'));
        $st->execute([$classId]);
        return (int)$st->fetchColumn();
    }

    /** For the admin's list of users: user id => ['class_id', 'name' (home class), 'is_teacher' (of any class)]. People in no class are left out. */
    public static function classesByUser(): array {
        if (!self::isAvailable()) {
            return [];
        }
        $teachers = array_flip(self::pdo()->query('SELECT DISTINCT user_id FROM ' . self::teachersSql() . ' t')->fetchAll(PDO::FETCH_COLUMN));
        $byUser = [];
        foreach (self::pdo()->query('SELECT m.user_id, m.class_id, c.name FROM class_members m JOIN classes c ON c.id = m.class_id')->fetchAll() as $row) {
            $byUser[(int)$row['user_id']] = ['class_id' => (int)$row['class_id'], 'name' => (string)$row['name'], 'is_teacher' => isset($teachers[$row['user_id']])];
        }
        return $byUser;
    }

    // ---- parents and their children -----------------------------------------------

    /** True when parent_children exists (migration 012 has been applied). */
    public static function hasParents(): bool {
        static $there = null;
        if ($there === null) {
            try {
                self::pdo()->query('SELECT 1 FROM parent_children LIMIT 1');
                $there = true;
            } catch (\Throwable $e) {
                $there = false;
            }
        }
        return $there;
    }

    /** A person's children, by first name: users rows. Empty for most people, and before migration 012. */
    public static function childrenOf(int $parentId): array {
        if ($parentId <= 0 || !self::hasParents()) {
            return [];
        }
        $st = self::pdo()->prepare('SELECT u.* FROM parent_children p JOIN users u ON u.id = p.child_id WHERE p.parent_id = ? ORDER BY u.first_name, u.last_name, u.id');
        $st->execute([$parentId]);
        return $st->fetchAll();
    }

    /** A student's parents, by first name: users rows. */
    public static function parentsOf(int $childId): array {
        if ($childId <= 0 || !self::hasParents()) {
            return [];
        }
        $st = self::pdo()->prepare('SELECT u.* FROM parent_children p JOIN users u ON u.id = p.parent_id WHERE p.child_id = ? ORDER BY u.first_name, u.last_name, u.id');
        $st->execute([$childId]);
        return $st->fetchAll();
    }

    /**
     * The parents of a class, by name: every parent's account that belongs to it (with or without children
     * yet), and everyone, a teacher or a parent of another class included, who has a child among its students.
     * @return array<int,array{id:int,first_name:string,last_name:string,has_password:bool,is_parent:bool,home:bool,children:string[]}>
     *         children = the first names of their children in this class
     */
    public static function parentsOfClass(int $classId): array {
        if (!self::isAvailable()) {
            return [];
        }
        require_once __DIR__ . '/UserManagement.php';
        $links = self::hasParents()
            ? ' OR u.id IN (SELECT p.parent_id FROM parent_children p JOIN class_members cm ON cm.user_id = p.child_id WHERE cm.class_id = ?)' : '';
        $st = self::pdo()->prepare(
            "SELECT u.id, u.first_name, u.last_name, u.grade, (u.password_hash <> '') AS has_password, (m.class_id IS NOT NULL AND m.class_id = ?) AS home
             FROM users u LEFT JOIN class_members m ON m.user_id = u.id
             WHERE (m.class_id = ? AND u.grade = " . UserManagement::PARENT_GRADE . ")$links
             ORDER BY u.first_name, u.last_name, u.id"
        );
        $st->execute($links !== '' ? [$classId, $classId, $classId] : [$classId, $classId]);
        $parents = [];
        foreach ($st->fetchAll() as $row) {
            $children = [];
            foreach (self::childrenOf((int)$row['id']) as $child) {
                if (self::classIdOf((int)$child['id']) === $classId) {
                    $children[] = (string)$child['first_name'];
                }
            }
            $parents[] = ['id' => (int)$row['id'], 'first_name' => (string)$row['first_name'], 'last_name' => (string)$row['last_name'],
                          'has_password' => (int)$row['has_password'] === 1, 'is_parent' => (int)$row['grade'] === UserManagement::PARENT_GRADE,
                          'home' => (int)$row['home'] === 1, 'children' => $children];
        }
        return $parents;
    }

    public static function isParentOf(int $parentId, int $childId): bool {
        return in_array($childId, array_map(static fn(array $c): int => (int)$c['id'], self::childrenOf($parentId)), true);
    }

    /**
     * May $ctx see what this person has done (every round and its time)? Themself, an admin, a teacher of
     * their class, and their parent.
     */
    public static function canSeeWorkOf(?UserContext $ctx, int $userId): bool {
        if ($ctx === null || $userId <= 0) {
            return false;
        }
        return $ctx->id === $userId || $ctx->admin || self::canManageStudent($ctx, $userId) || self::isParentOf($ctx->id, $userId);
    }

    /**
     * Link a student to a parent. For an admin, and for a teacher of the student's class
     * (canManageStudent() on the child): the parent can be any parent or teacher in the system, of any class,
     * since a teacher can be a parent too. A parent cannot do this themself.
     */
    public static function addChild(?UserContext $ctx, int $parentId, int $childId): void {
        require_once __DIR__ . '/UserManagement.php';
        if (!self::hasParents()) {
            throw new InvalidArgumentException('Linking children to a parent needs a database update: apply 012_parents_and_defaults.sql under Admin → Migrations.');
        }
        $parent = UserManagement::findById($parentId);
        $child = UserManagement::findById($childId);
        if ($parent === null || (!UserManagement::isTeacherGrade($parent) && !self::isTeacher($parentId))) {
            throw new InvalidArgumentException('Only a parent or a teacher can be given children.');
        }
        if ($child === null || $childId === $parentId || UserManagement::isTeacherGrade($child) || self::isTeacher($childId)) {
            throw new InvalidArgumentException('A parent\'s children are students.');
        }
        if (!self::canManageStudent($ctx, $childId)) {
            throw new RuntimeException('Only a teacher of the student\'s class can say who their parents are.');
        }
        $st = self::pdo()->prepare('INSERT IGNORE INTO parent_children (parent_id, child_id) VALUES (?, ?)');
        $st->execute([$parentId, $childId]);
        self::log($ctx, 'class.add_child', ['parent_id' => $parentId, 'child_id' => $childId]);
    }

    /** Unlink a child from a parent: an admin, or a teacher of the child's class. */
    public static function removeChild(?UserContext $ctx, int $parentId, int $childId): void {
        if (!self::canManageStudent($ctx, $childId)) {
            throw new RuntimeException('Only a teacher of the student\'s class can say who their parents are.');
        }
        if (!self::hasParents()) {
            return;
        }
        $st = self::pdo()->prepare('DELETE FROM parent_children WHERE parent_id = ? AND child_id = ?');
        $st->execute([$parentId, $childId]);
        self::log($ctx, 'class.remove_child', ['parent_id' => $parentId, 'child_id' => $childId]);
    }

    /**
     * Say who a parent's children are, all at once: each one is linked (addChild()), and a child left out is
     * unlinked, unless they are not the caller's to manage, in which case they stay.
     * @param int[] $childIds
     */
    public static function setChildren(?UserContext $ctx, int $parentId, array $childIds): void {
        $childIds = array_values(array_unique(array_filter(array_map('intval', $childIds), static fn(int $id): bool => $id > 0 && $id !== $parentId)));
        foreach ($childIds as $childId) {
            self::addChild($ctx, $parentId, $childId);
        }
        foreach (self::childrenOf($parentId) as $child) {
            if (!in_array((int)$child['id'], $childIds, true) && self::canManageStudent($ctx, (int)$child['id'])) {
                self::removeChild($ctx, $parentId, (int)$child['id']);
            }
        }
    }

    /**
     * The parents and teachers of the whole system whose name has every word of $query in it, for "Add a
     * parent" on a student's page: for admins and for anyone who teaches a class. $notChildId leaves out the
     * people who are that student's parents already.
     * @return array<int,array{id:int,name:string,detail:string}> detail = their class, and "teacher" or "parent"
     */
    public static function searchParents(?UserContext $ctx, string $query, int $notChildId = 0, int $limit = 200): array {
        require_once __DIR__ . '/UserManagement.php';
        if ($ctx === null || (!$ctx->admin && !self::isTeacher($ctx->id))) {
            throw new RuntimeException('Only a teacher can look for a parent.');
        }
        if (!self::isAvailable()) {
            return [];
        }
        $where = ['(u.grade IN (' . implode(', ', UserManagement::GROWN_UP_GRADES) . ') OR u.id IN (SELECT user_id FROM ' . self::teachersSql() . ' t))', 'u.id <> ?'];
        $params = [$notChildId];
        foreach (array_slice(preg_split('/\s+/', trim(mb_substr($query, 0, 100)), -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 4) as $word) {
            $word = addcslashes($word, '%_\\');
            $where[] = '(u.first_name LIKE ? OR u.last_name LIKE ?)';
            array_push($params, '%' . $word . '%', '%' . $word . '%');
        }
        if ($notChildId > 0 && self::hasParents()) {
            $where[] = 'u.id NOT IN (SELECT parent_id FROM parent_children WHERE child_id = ?)';
            $params[] = $notChildId;
        }
        $st = self::pdo()->prepare(
            'SELECT u.id, u.first_name, u.last_name, u.grade, c.name AS class_name
             FROM users u LEFT JOIN class_members m ON m.user_id = u.id LEFT JOIN classes c ON c.id = m.class_id
             WHERE ' . implode(' AND ', $where) . ' ORDER BY u.first_name, u.last_name, u.id LIMIT ' . max(1, min(500, $limit))
        );
        $st->execute($params);
        $people = [];
        foreach ($st->fetchAll() as $row) {
            $people[] = ['id' => (int)$row['id'], 'name' => trim($row['first_name'] . ' ' . $row['last_name']),
                         'detail' => ($row['class_name'] ?? 'no class') . ' · ' . ((int)$row['grade'] === UserManagement::PARENT_GRADE ? 'parent' : 'teacher')];
        }
        return $people;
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
     * The class the signed-in person is looking at: the class whose address
     * this request is on, when it is theirs (their home class, one they
     * teach, or any class for an admin); else their home class. Null for
     * nobody, and for someone with neither.
     */
    public static function viewingClassId(): ?int {
        $ctx = UserContext::getLoggedInUserContext();
        if ($ctx === null || !self::isAvailable()) {
            return null;
        }
        $home = self::classIdOf($ctx->id);
        $here = self::ofRequestHost();
        if ($here !== null) {
            $hereId = (int)$here['id'];
            if ($ctx->admin || $hereId === $home || self::teaches($ctx->id, $hereId)) {
                return $hereId;
            }
        }
        return $home;
    }

    /**
     * SQL that keeps a leaderboard to the students of one class, for the
     * column $column holding a user id: " AND r.user_id IN (...) AND ...".
     * Without $userId it is the class the signed-in viewer is looking at
     * (viewingClassId()); with it, that person's home class (their own place
     * on their own board, whoever asks). Teachers are left off every board,
     * also for a viewer with no class, who otherwise sees everyone. ''
     * before migration 007.
     */
    public static function scopeSql(string $column, ?int $userId = null): string {
        if (!self::isAvailable()) {
            return '';
        }
        $classId = $userId === null ? self::viewingClassId() : self::classIdOf($userId);
        return ($classId === null ? '' : ' AND ' . $column . ' IN (SELECT user_id FROM class_members WHERE class_id = ' . $classId . ')')
             . ' AND ' . self::isStudentSql($column);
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

    /**
     * Change a class's name and code, and with $curriculum (not null) which
     * Puzzle Game curriculum its students play: an id of
     * PuzzleGameSkills::CURRICULA, or '' for "by each student's grade".
     */
    public static function update(?UserContext $ctx, int $id, string $name, string $code, ?string $curriculum = null): void {
        self::assertAdmin($ctx);
        if (self::findById($id) === null) {
            throw new InvalidArgumentException('That class is not there any more.');
        }
        $name = self::cleanName($name);
        $code = self::cleanCode(trim($code), $name);
        self::assertFree($name, $code, $id);
        require_once __DIR__ . '/PuzzleGameSkills.php';
        if ($curriculum !== null && $curriculum !== '' && !PuzzleGameSkills::isCurriculum($curriculum)) {
            throw new InvalidArgumentException('That is not one of the Puzzle Game\'s curricula.');
        }
        $st = self::pdo()->prepare('UPDATE classes SET name = ?, code = ? WHERE id = ?');
        $st->execute([$name, $code, $id]);
        self::log($ctx, 'class.update', ['class_id' => $id, 'name' => $name, 'code' => $code]);
        if ($curriculum !== null && $curriculum !== self::curriculumOf($id)) {
            try {
                $st = self::pdo()->prepare('UPDATE classes SET curriculum = ? WHERE id = ?');
                $st->execute([$curriculum, $id]);
            } catch (\PDOException $e) {
                throw new InvalidArgumentException('Choosing a class\'s puzzles needs a database update: apply 010_class_curriculum.sql under Admin → Migrations.');
            }
            self::forget();
            self::log($ctx, 'class.set_curriculum', ['class_id' => $id, 'curriculum' => $curriculum]);
        }
    }

    /**
     * The Puzzle Game curriculum a class has been given ('g4', 'amc'), or ''
     * when it goes by each student's own grade (also before migration 010,
     * and for no class).
     */
    public static function curriculumOf(?int $classId): string {
        $class = $classId !== null ? self::findById($classId) : null;
        return $class !== null ? (string)($class['curriculum'] ?? '') : '';
    }

    /** Delete a class that has nobody in it and nobody teaching it. */
    public static function delete(?UserContext $ctx, int $id): void {
        self::assertAdmin($ctx);
        $class = self::findById($id);
        if ($class === null) {
            throw new InvalidArgumentException('That class is not there any more.');
        }
        $st = self::pdo()->prepare('SELECT (SELECT COUNT(*) FROM class_members WHERE class_id = ?) + (SELECT COUNT(*) FROM ' . self::teachersSql() . ' t WHERE t.class_id = ?)');
        $st->execute([$id, $id]);
        if ((int)$st->fetchColumn() > 0) {
            throw new InvalidArgumentException('Move the people of ' . $class['name'] . ' to another class, and take its teachers off it, before deleting it.');
        }
        $st = self::pdo()->prepare('DELETE FROM classes WHERE id = ?');
        $st->execute([$id]);
        self::forget();
        self::log($ctx, 'class.delete', ['class_id' => $id, 'name' => (string)$class['name']]);
    }

    /**
     * Make a class a person's home class (moving them out of the one they
     * were in). With $asTeacher they are also made a teacher of it. Admins only.
     */
    public static function move(?UserContext $ctx, int $userId, int $classId, bool $asTeacher = false): void {
        self::assertAdmin($ctx);
        self::place($ctx, $userId, $classId, $asTeacher);
    }

    /** Make a person a teacher of a class. They need not belong to it, and may teach others. Admins only. */
    public static function addTeacher(?UserContext $ctx, int $classId, int $userId): void {
        self::assertAdmin($ctx);
        if (self::findById($classId) === null) {
            throw new InvalidArgumentException('That class is not there.');
        }
        self::writeTeacher($classId, $userId);
        // A parent who becomes a teacher is called a teacher from then on.
        require_once __DIR__ . '/UserManagement.php';
        if (UserManagement::isParent(UserManagement::findById($userId))) {
            UserManagement::setGrade($ctx, $userId, UserManagement::TEACHER_GRADE);
        }
        self::log($ctx, 'class.add_teacher', ['user_id' => $userId, 'class_id' => $classId]);
    }

    /**
     * Take a person off a class's teachers. If it was the only class they
     * taught they are a student of their home class again, which must have
     * room for one. Admins only.
     */
    public static function removeTeacher(?UserContext $ctx, int $classId, int $userId): void {
        self::assertAdmin($ctx);
        $taught = self::classesTaughtBy($userId);
        if (!in_array($classId, $taught, true)) {
            return;
        }
        $home = self::classIdOf($userId);
        if (count($taught) === 1 && $home !== null && self::studentCount($home) >= self::MAX_STUDENTS) {
            throw new InvalidArgumentException('They would become a student of their own class, which already has ' . self::MAX_STUDENTS . ' students.');
        }
        if (self::hasTeachersTable()) {
            $st = self::pdo()->prepare('DELETE FROM class_teachers WHERE class_id = ? AND user_id = ?');
            $st->execute([$classId, $userId]);
        } else {
            $st = self::pdo()->prepare('UPDATE class_members SET is_teacher = 0 WHERE class_id = ? AND user_id = ?');
            $st->execute([$classId, $userId]);
        }
        self::log($ctx, 'class.remove_teacher', ['user_id' => $userId, 'class_id' => $classId]);
    }

    /**
     * Make a teacher a parent instead: they are taken off the teachers of every class they teach, and their
     * grade becomes "Parent" (so they stay off the leaderboards and are still no student). Their children are
     * then chosen on their page. Admins only.
     */
    public static function makeParent(?UserContext $ctx, int $userId): void {
        self::assertAdmin($ctx);
        require_once __DIR__ . '/UserManagement.php';
        if (self::hasTeachersTable()) {
            $st = self::pdo()->prepare('DELETE FROM class_teachers WHERE user_id = ?');
        } else {
            $st = self::pdo()->prepare('UPDATE class_members SET is_teacher = 0 WHERE user_id = ?');
        }
        $st->execute([$userId]);
        UserManagement::setGrade($ctx, $userId, UserManagement::PARENT_GRADE);
        self::log($ctx, 'class.make_parent', ['user_id' => $userId]);
    }

    /** Record that a person teaches a class. No permission check: the callers have made theirs. */
    private static function writeTeacher(int $classId, int $userId): void {
        if (self::hasTeachersTable()) {
            $st = self::pdo()->prepare('INSERT IGNORE INTO class_teachers (class_id, user_id) VALUES (?, ?)');
            $st->execute([$classId, $userId]);
            return;
        }
        // Before migration 009 a person can only teach the class they are in.
        if (self::classIdOf($userId) !== $classId) {
            throw new InvalidArgumentException('Teaching a second class needs a database update: apply 009_class_teachers.sql under Admin → Migrations.');
        }
        $st = self::pdo()->prepare('UPDATE class_members SET is_teacher = 1 WHERE user_id = ?');
        $st->execute([$userId]);
    }

    /**
     * Write a person's home class, and with $asTeacher make them a teacher of
     * it. No permission check of its own: the callers (move(), and
     * UserManagement when it makes an account for a class) have made theirs.
     * A class holds MAX_STUDENTS students; a teacher is not one.
     */
    public static function place(?UserContext $ctx, int $userId, int $classId, bool $asTeacher): void {
        $class = self::findById($classId);
        if ($class === null) {
            throw new InvalidArgumentException('That class is not there.');
        }
        $arrivesAsStudent = !$asTeacher && !self::isTeacher($userId);
        if ($arrivesAsStudent && self::classIdOf($userId) !== $classId && self::studentCount($classId) >= self::MAX_STUDENTS) {
            throw new InvalidArgumentException($class['name'] . ' already has ' . self::MAX_STUDENTS . ' students, which is as many as a class can hold.');
        }
        $st = self::pdo()->prepare(
            'INSERT INTO class_members (user_id, class_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE class_id = VALUES(class_id)'
        );
        $st->execute([$userId, $classId]);
        self::forget();
        if ($asTeacher) {
            self::writeTeacher($classId, $userId);
        }
        // Their site's name must be unlike the others in the class they are now in.
        require_once __DIR__ . '/SiteManagement.php';
        SiteManagement::fitSlugToClass($userId);
        self::log($ctx, 'class.place', ['user_id' => $userId, 'class_id' => $classId, 'is_teacher' => $asTeacher]);
    }
}
