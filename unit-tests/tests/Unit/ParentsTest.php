<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** Parents and their children, and the games a teacher gives a student in place of their grade's. */
final class ParentsTest extends TestCase
{
    private UserContext $admin;
    private UserContext $teacher;
    private int $class;
    private int $other;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = [];
        $this->admin = test_seed_admin();
        $this->teacher = test_seed_user('teacher@example.com', 'Tess');
        $this->class = ClassManagement::create($this->admin, 'Scarsdale Math', 'SCARSDALE');
        $this->other = ClassManagement::create($this->admin, 'Harbor School');
        ClassManagement::move($this->admin, $this->teacher->id, $this->class, true);
    }

    protected function tearDown(): void
    {
        UserContext::set($this->admin);
    }

    private function add(string $first, array $more = [], ?int $classId = null, ?UserContext $by = null): int
    {
        return UserManagement::createInClass($by ?? $this->teacher, $classId ?? $this->class, ['first_name' => $first, 'last_name' => 'Test', 'password' => 'abcd', 'grade' => 4] + $more);
    }

    public function testATeacherAddsAParentWhoIsNoStudentAndHasNoPowerOverTheClass(): void
    {
        $mika = $this->add('Mika');
        $pat = $this->add('Pat', ['is_parent' => true]);
        $patRow = UserManagement::findById($pat);
        $this->assertTrue(UserManagement::isParent($patRow));
        $this->assertSame('Parent', UserManagement::gradeLabel(UserManagement::gradeOf($patRow)));
        $this->assertTrue(UserManagement::isTeacherGrade($patRow), 'every section is open to a parent, as to a teacher');
        $this->assertFalse(UserManagement::isParent(UserManagement::findById($mika)));
        $this->assertSame(1, ClassManagement::studentCount($this->class), 'a parent is not a student');
        $this->assertFalse(ClassManagement::isTeacher($pat));
        $this->assertFalse(ClassManagement::canManage(new UserContext($pat, false), $this->class));
        $byId = array_column(ClassManagement::membersOf($this->class), null, 'id');
        $this->assertTrue($byId[$pat]['is_parent']);
        $this->assertFalse($byId[$mika]['is_parent']);
        $this->assertContains($pat, array_column(UserManagement::listForLogin($this->class), 'id'), 'a parent signs in with the class');

        // A parent cannot add anyone.
        try {
            $this->add('Sneaky', [], null, new UserContext($pat, false));
            $this->fail('a parent who is not a teacher adds nobody');
        } catch (RuntimeException $e) {
        }
        try {
            $this->add('Sneaky', ['is_parent' => true], null, new UserContext($pat, false));
            $this->fail('nor another parent');
        } catch (RuntimeException $e) {
        }
    }

    public function testATeacherGivesAParentAnEmailAddress(): void
    {
        $pat = $this->add('Pat', ['is_parent' => true]);
        $mika = $this->add('Mika');
        UserManagement::updateStudent($this->teacher, $pat, 'Pat', 'Test', UserManagement::PARENT_GRADE, ' Pat@Example.com ');
        $this->assertSame('pat@example.com', UserManagement::findById($pat)['email']);
        UserManagement::updateStudent($this->teacher, $pat, 'Patricia', 'Test', UserManagement::PARENT_GRADE);
        $this->assertSame('pat@example.com', UserManagement::findById($pat)['email'], 'left alone when not given');
        foreach (['not an email', 'pat@example.com'] as $bad) {
            try {
                UserManagement::updateStudent($this->teacher, $mika, 'Mika', 'Test', 4, $bad);
                $this->fail("'$bad' should have been refused");
            } catch (InvalidArgumentException $e) {
            }
        }
        // A new parent can be given one as the account is made.
        $quinn = $this->add('Quinn', ['is_parent' => true, 'email' => 'Quinn@Example.com']);
        $this->assertSame('quinn@example.com', UserManagement::findById($quinn)['email']);
        try {
            $this->add('Rae', ['is_parent' => true, 'email' => 'quinn@example.com']);
            $this->fail('an address another account has');
        } catch (InvalidArgumentException $e) {
        }
        UserManagement::updateStudent($this->teacher, $pat, 'Pat', 'Test', UserManagement::PARENT_GRADE, '');
        $this->assertNull(UserManagement::findById($pat)['email']);
    }

    public function testNobodyChangesThingsUntilTheyHaveSetAStrongPasswordFromAnEmailedLink(): void
    {
        foreach (['short1' => false, 'longenoughbutnodigit' => false, '1234567890' => false, 'icecrm7' => false, 'icecrm26' => true, 'icecream2026' => true] as $password => $strong) {
            $this->assertSame($strong, UserManagement::strongPasswordProblem((string)$password) === null, (string)$password);
        }
        $pat = $this->add('Pat', ['is_parent' => true]);
        $patCtx = new UserContext($pat, false);
        $this->assertFalse(UserManagement::hasStrongPassword(UserManagement::findById($pat)), 'the password a teacher gave is not one');
        $this->assertFalse(UserManagement::hasStrongPassword(null));

        // No email address on the account: one is asked for, and becomes the account's.
        try {
            UserManagement::sendStrongPasswordLink($patCtx);
            $this->fail('an address is needed');
        } catch (InvalidArgumentException $e) {
        }
        $this->assertSame('pat@example.com', UserManagement::sendStrongPasswordLink($patCtx, ' Pat@Example.com '));
        $this->assertSame('pat@example.com', UserManagement::findById($pat)['email']);
        $this->assertSame('pat@example.com', UserManagement::sendStrongPasswordLink($patCtx, 'other@example.com'), 'an account that has an address is sent to that');

        // The link takes only a strong password, and setting one is what lets the account change things.
        $token = (string)UserManagement::setPasswordResetToken('pat@example.com');
        try {
            UserManagement::completePasswordReset($token, 'weak');
            $this->fail('a weak password is refused');
        } catch (InvalidArgumentException $e) {
        }
        $this->assertFalse(UserManagement::hasStrongPassword(UserManagement::findById($pat)));
        $this->assertTrue(UserManagement::completePasswordReset($token, 'icecream2026'));
        $this->assertTrue(UserManagement::hasStrongPassword(UserManagement::findById($pat)));

        // Changed to another strong one it stays; a weaker one, or one a teacher sets, and it is gone.
        UserManagement::changePassword($patCtx, $pat, 'sprinkles2027');
        $this->assertTrue(UserManagement::hasStrongPassword(UserManagement::findById($pat)));
        UserManagement::changePassword($patCtx, $pat, 'weakone');
        $this->assertFalse(UserManagement::hasStrongPassword(UserManagement::findById($pat)));
        $token = (string)UserManagement::setPasswordResetToken('pat@example.com');
        UserManagement::completePasswordReset($token, 'icecream2026');
        UserManagement::setStudentPassword($this->teacher, $pat, 'abcd');
        $this->assertFalse(UserManagement::hasStrongPassword(UserManagement::findById($pat)));
    }

    public function testAParentIsOnNoLeaderboard(): void
    {
        $mika = $this->add('Mika');
        $pat = $this->add('Pat', ['is_parent' => true]);
        $st = pdo()->query('SELECT id FROM users WHERE 1 = 1' . ClassManagement::scopeSql('id', $mika));
        $ids = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
        $this->assertContains($mika, $ids);
        $this->assertNotContains($pat, $ids);
        $this->assertNotContains($this->teacher->id, $ids);
    }

    public function testATeacherSaysWhoseChildrenAreWhoseAndTheParentSeesTheirWork(): void
    {
        $mika = $this->add('Mika');
        $noor = $this->add('Noor');
        $omar = $this->add('Omar');
        $pat = $this->add('Pat', ['is_parent' => true]);
        $patCtx = new UserContext($pat, false);
        $this->assertSame([], ClassManagement::childrenOf($pat));
        $this->assertFalse(ClassManagement::canSeeWorkOf($patCtx, $mika));

        ClassManagement::setChildren($this->teacher, $pat, [$noor, $mika, $mika]);
        $this->assertSame(['Mika', 'Noor'], array_column(ClassManagement::childrenOf($pat), 'first_name'));
        $this->assertSame(['Pat'], array_column(ClassManagement::parentsOf($mika), 'first_name'));
        $this->assertTrue(ClassManagement::canSeeWorkOf($patCtx, $mika));
        $this->assertFalse(ClassManagement::canSeeWorkOf($patCtx, $omar), 'only their own children');
        $this->assertTrue(ClassManagement::canSeeWorkOf($this->teacher, $omar), 'a teacher sees the whole class');
        $this->assertTrue(ClassManagement::canSeeWorkOf(new UserContext($omar, false), $omar));
        $this->assertFalse(ClassManagement::canSeeWorkOf(new UserContext($omar, false), $mika));

        // The list is the whole list: leaving a child out unlinks them.
        ClassManagement::setChildren($this->teacher, $pat, [$omar]);
        $this->assertSame(['Omar'], array_column(ClassManagement::childrenOf($pat), 'first_name'));

        // One at a time, as the parent's page does it.
        ClassManagement::addChild($this->teacher, $pat, $mika);
        ClassManagement::addChild($this->teacher, $pat, $mika);
        $this->assertSame(['Mika', 'Omar'], array_column(ClassManagement::childrenOf($pat), 'first_name'));
        ClassManagement::removeChild($this->teacher, $pat, $mika);
        $this->assertSame(['Omar'], array_column(ClassManagement::childrenOf($pat), 'first_name'));
        try {
            ClassManagement::removeChild($patCtx, $pat, $omar);
            $this->fail('a parent does not unlink a child either');
        } catch (RuntimeException $e) {
        }

        // Not the parent, not a student; only a grown-up has children, and only a student is one.
        foreach ([[$patCtx, $pat, [$mika]], [new UserContext($mika, false), $pat, [$mika]], [$this->teacher, $mika, [$noor]], [$this->teacher, $pat, [$this->teacher->id]]] as [$ctx, $parent, $children]) {
            try {
                ClassManagement::setChildren($ctx, $parent, $children);
                $this->fail('refused');
            } catch (RuntimeException | InvalidArgumentException $e) {
            }
        }
        // A teacher can be a parent too.
        ClassManagement::addChild($this->teacher, $this->teacher->id, $noor);
        $this->assertSame(['Noor'], array_column(ClassManagement::childrenOf($this->teacher->id), 'first_name'));

        // A parent of another class can be linked to a student of this one; a student of a class the teacher
        // does not teach cannot, and one linked by an admin is not theirs to unlink.
        $far = $this->add('Zed', [], $this->other, $this->admin);
        $farParent = $this->add('Yara', ['is_parent' => true], $this->other, $this->admin);
        ClassManagement::addChild($this->teacher, $farParent, $mika);
        $this->assertSame(['Yara'], array_column(ClassManagement::parentsOf($mika), 'first_name'));
        try {
            ClassManagement::setChildren($this->teacher, $pat, [$far]);
            $this->fail('a student of a class they do not teach');
        } catch (RuntimeException $e) {
        }

        // The class's parents: its own parent accounts, and whoever has a child in it (a teacher, a parent of another class).
        $this->assertSame([['Pat', ['Omar']], ['Tess', ['Noor']], ['Yara', ['Mika']]],
            array_map(static fn(array $p): array => [$p['first_name'], $p['children']], ClassManagement::parentsOfClass($this->class)));
        $this->assertSame([['Yara', []]], array_map(static fn(array $p): array => [$p['first_name'], $p['children']], ClassManagement::parentsOfClass($this->other)));

        // Looking for a parent finds the grown-ups of every class, not students, and not the parents the child has.
        $found = array_column(ClassManagement::searchParents($this->teacher, '', $mika), 'name');
        $this->assertSame(['Pat Test', 'Tess User'], array_values(array_intersect($found, ['Pat Test', 'Tess User', 'Yara Test', 'Mika Test', 'Zed Test'])));
        $this->assertSame(['Yara Test'], array_column(ClassManagement::searchParents($this->teacher, 'yar'), 'name'));
        $this->assertSame('Harbor School · parent', ClassManagement::searchParents($this->teacher, 'yar')[0]['detail']);
        try {
            ClassManagement::searchParents($patCtx, '');
            $this->fail('a parent does not search');
        } catch (RuntimeException $e) {
        }
        ClassManagement::setChildren($this->admin, $pat, [$far, $omar]);
        ClassManagement::setChildren($this->teacher, $pat, [$mika]);
        $this->assertSame(['Mika', 'Zed'], array_column(ClassManagement::childrenOf($pat), 'first_name'));
    }

    public function testAnAdminMakesATeacherAParentInstead(): void
    {
        $mika = $this->add('Mika');
        ClassManagement::addTeacher($this->admin, $this->other, $this->teacher->id);
        try {
            ClassManagement::makeParent($this->teacher, $this->teacher->id);
            $this->fail('admins only');
        } catch (RuntimeException $e) {
        }
        ClassManagement::makeParent($this->admin, $this->teacher->id);
        $this->assertSame([], ClassManagement::classesTaughtBy($this->teacher->id), 'off every class they taught');
        $this->assertTrue(UserManagement::isParent(UserManagement::findById($this->teacher->id)));
        $this->assertSame($this->class, ClassManagement::classIdOf($this->teacher->id), 'still in their class');
        $this->assertSame(1, ClassManagement::studentCount($this->class), 'and not a student of it');
        $this->assertFalse(ClassManagement::canManage($this->teacher, $this->class));
        ClassManagement::setChildren($this->admin, $this->teacher->id, [$mika]);
        $this->assertSame(['Mika'], array_column(ClassManagement::childrenOf($this->teacher->id), 'first_name'));

        // And back: a parent made a teacher is called a teacher again.
        ClassManagement::addTeacher($this->admin, $this->class, $this->teacher->id);
        $this->assertFalse(UserManagement::isParent(UserManagement::findById($this->teacher->id)));
        $this->assertTrue(UserManagement::isTeacherGrade(UserManagement::findById($this->teacher->id)));
    }

    public function testATeacherGivesAStudentGamesInPlaceOfTheirGrades(): void
    {
        $mika = $this->add('Mika', ['grade' => 4]);
        $row = UserManagement::findById($mika);
        $this->assertSame(['lightning' => '', 'puzzles' => '', 'algebra' => ''], UserManagement::defaultsOf($row));
        $this->assertNull(SiteUI::lightningCourseFor($row));
        $this->assertSame('algebra', SiteUI::algebraCourseFor($row));
        $this->assertSame('g4', PuzzleGameManagement::curriculaFor($row)[0]);

        UserManagement::setDefaults($this->teacher, $mika, 'lightning3', 'amc', 'algebra2');
        $row = UserManagement::findById($mika);
        $this->assertSame('lightning3', SiteUI::lightningCourseFor($row));
        $this->assertSame('algebra2', SiteUI::algebraCourseFor($row));
        $this->assertSame('amc', PuzzleGameManagement::curriculaFor($row)[0]);
        $this->assertContains('g4', PuzzleGameManagement::curriculaFor($row), 'their grade\'s puzzles stay open to them');

        UserManagement::setDefaults($this->teacher, $mika, 'lightning', '', 'none');
        $row = UserManagement::findById($mika);
        pdo()->prepare('UPDATE users SET grade = 1 WHERE id = ?')->execute([$mika]);
        $row = UserManagement::findById($mika);
        $this->assertNull(SiteUI::lightningCourseFor($row), 'the 4th to 6th grade game, though a first grader');
        $this->assertNull(SiteUI::algebraCourseFor($row));
        $this->assertSame('g1', PuzzleGameManagement::curriculaFor($row)[0]);

        foreach ([['nonsense', '', ''], ['', 'nonsense', ''], ['', '', 'nonsense']] as $bad) {
            try {
                UserManagement::setDefaults($this->teacher, $mika, ...$bad);
                $this->fail('refused');
            } catch (InvalidArgumentException $e) {
            }
        }
        try {
            UserManagement::setDefaults(new UserContext($mika, false), $mika, '', '', '');
            $this->fail('a student does not choose');
        } catch (RuntimeException $e) {
        }
    }

    public function testTheWorkPageListsWhatAChildHasDone(): void
    {
        $mika = $this->add('Mika');
        $row = UserManagement::findById($mika);
        $this->assertStringContainsString('has not finished a round yet', LightningUI::workHtml($row));
        $this->assertNull(LightningManagement::lastRoundAt($mika));
        pdo()->prepare("INSERT INTO lightning_rounds (user_id, skills, skill_count, is_all, time_ms, wrong_count, created_at) VALUES (?, 'pz_sequences', 1, 0, 61000, 1, '2026-12-01 10:00:00'), (?, 'alg_plug_in', 1, 0, 42000, 0, '2026-12-02 11:00:00')")->execute([$mika, $mika]);
        $this->assertSame('2026-12-02 11:00:00', LightningManagement::lastRoundAt($mika));
        // Recent activity: the whole site's, and one class's.
        $this->assertSame(['alg_plug_in', 'pz_sequences'], array_column(LightningManagement::recentActivity(), 'skills'), 'newest first');
        $this->assertSame('Scarsdale Math', LightningManagement::recentActivity()[0]['class_name']);
        $this->assertCount(2, LightningManagement::recentActivity($this->class));
        $this->assertSame([], LightningManagement::recentActivity($this->other));
        pdo()->prepare("INSERT INTO lightning_rounds (user_id, skills, skill_count, is_all, time_ms, wrong_count, created_at) VALUES (?, 'alg_plug_in', 1, 0, 30000, 0, '2026-12-03 09:00:00')")->execute([$this->teacher->id]);
        $this->assertCount(3, LightningManagement::recentActivity($this->class));
        $this->assertCount(2, LightningManagement::recentActivity($this->class, 100, true), 'without the teacher\'s round');
        $this->assertCount(2, LightningManagement::recentActivity(null, 100, true));
        pdo()->prepare('DELETE FROM lightning_rounds WHERE user_id = ?')->execute([$this->teacher->id]);
        $this->assertStringContainsString('Mika Test', LightningUI::activityHtml(LightningManagement::recentActivity($this->class), false));
        $html = LightningUI::workHtml($row);
        $this->assertStringContainsString('2 rounds finished, 1 with no wrong answers', $html);
        $this->assertStringContainsString('Arithmetic sequences', $html);
        $this->assertStringContainsString('Last played Dec 2, 2026', $html);
    }
}
