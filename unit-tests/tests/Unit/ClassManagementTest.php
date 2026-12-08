<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** Classes: who is in them, who teaches, what a teacher may do, who is listed at login, and who is on the boards. */
final class ClassManagementTest extends TestCase
{
    private UserContext $admin;
    private UserContext $eve;
    private UserContext $dean;
    private int $scarsdale;
    private int $harbor;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = [];
        $this->admin = test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        $this->scarsdale = ClassManagement::create($this->admin, 'Scarsdale Math', 'SCARSDALE');
        $this->harbor = ClassManagement::create($this->admin, 'Harbor School');
    }

    protected function tearDown(): void
    {
        UserContext::set($this->admin);
    }

    public function testAnAdminMakesClassesAndSaysWhoIsInThemAndWhoTeaches(): void
    {
        $this->assertSame('HARBORSCHOOL', ClassManagement::findById($this->harbor)['code'], 'a code is made from the name');
        foreach ([['Scarsdale Math', 'OTHER'], ['Another', 'scarsdale'], ['', 'ABC'], ['Fine name', 'x!']] as [$name, $code]) {
            try {
                ClassManagement::create($this->admin, $name, $code);
                $this->fail("'$name' / '$code' should have been refused");
            } catch (InvalidArgumentException $e) {
            }
        }
        try {
            ClassManagement::create($this->eve, 'Sneaky');
            $this->fail('only an admin makes a class');
        } catch (RuntimeException $e) {
        }

        $this->assertNull(ClassManagement::classIdOf($this->eve->id));
        ClassManagement::move($this->admin, $this->eve->id, $this->scarsdale);
        ClassManagement::move($this->admin, $this->dean->id, $this->harbor, true);
        $this->assertSame($this->scarsdale, ClassManagement::classIdOf($this->eve->id));
        $this->assertNull(ClassManagement::classTaughtBy($this->eve->id));
        $this->assertSame($this->harbor, ClassManagement::classTaughtBy($this->dean->id));

        // A member becomes a teacher of the class they are in, or a student again; moving someone makes them a student.
        ClassManagement::setTeacher($this->admin, $this->eve->id, true);
        ClassManagement::move($this->admin, $this->dean->id, $this->scarsdale);
        $this->assertSame($this->scarsdale, ClassManagement::classTaughtBy($this->eve->id));
        $this->assertSame($this->scarsdale, ClassManagement::classIdOf($this->dean->id));
        $this->assertNull(ClassManagement::classTaughtBy($this->dean->id));
        ClassManagement::setTeacher($this->admin, $this->dean->id, true);
        ClassManagement::setTeacher($this->admin, $this->dean->id, false);
        $this->assertNull(ClassManagement::classTaughtBy($this->dean->id));
        try {
            ClassManagement::setTeacher($this->admin, $this->admin->id, true);
            $this->fail('someone in no class cannot teach one');
        } catch (InvalidArgumentException $e) {
        }

        $byName = array_column(ClassManagement::listClasses(), null, 'name');
        $this->assertSame([1, 1], [(int)$byName['Scarsdale Math']['student_count'], (int)$byName['Scarsdale Math']['teacher_count']]);
        $this->assertSame(['Eve', 'Dean'], array_column(ClassManagement::membersOf($this->scarsdale), 'first_name'), 'teachers first');

        // A class with people in it stays; an empty one can go.
        try {
            ClassManagement::delete($this->admin, $this->scarsdale);
            $this->fail('a class with people in it cannot be deleted');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('Move the people', $e->getMessage());
        }
        ClassManagement::delete($this->admin, $this->harbor);
        $this->assertNull(ClassManagement::findById($this->harbor));
        ClassManagement::update($this->admin, $this->scarsdale, 'Scarsdale Maths', 'SM1');
        $this->assertSame(['Scarsdale Maths', 'SM1'], [ClassManagement::findById($this->scarsdale)['name'], ClassManagement::findById($this->scarsdale)['code']]);
    }

    public function testATeacherAddsStudentsAndTeachersToTheirOwnClassAndSetsStudentPasswords(): void
    {
        ClassManagement::move($this->admin, $this->eve->id, $this->harbor, true);       // Eve teaches Harbor
        ClassManagement::move($this->admin, $this->dean->id, $this->scarsdale);         // Dean is a student elsewhere

        $noa = UserManagement::createInClass($this->eve, $this->harbor, ['first_name' => ' Noa ', 'last_name' => 'Reyes', 'grade' => 5, 'password' => 'tiger42']);
        $row = UserManagement::findById($noa);
        $this->assertSame(['Noa', 'Reyes', null, 5, 0], [$row['first_name'], $row['last_name'], $row['email'], (int)$row['grade'], (int)$row['is_admin']]);
        $this->assertNotEmpty($row['email_verified_at'], 'they can sign in straight away');
        $this->assertTrue(password_verify('tiger42', (string)$row['password_hash']));
        $this->assertSame($this->harbor, ClassManagement::classIdOf($noa));
        $this->assertNull(ClassManagement::classTaughtBy($noa));
        $this->assertNotNull(SiteManagement::findByUserId($noa), 'and they have a site');

        // Another teacher for the same class, who can then do the same.
        $kim = UserManagement::createInClass($this->eve, $this->harbor, ['first_name' => 'Kim', 'last_name' => 'Ito', 'password' => 'chalk', 'is_teacher' => true]);
        $this->assertSame($this->harbor, ClassManagement::classTaughtBy($kim));
        $kimCtx = new UserContext($kim, false);
        UserManagement::setStudentPassword($kimCtx, $noa, 'panda77');
        $this->assertTrue(password_verify('panda77', (string)UserManagement::findById($noa)['password_hash']));
        UserManagement::updateStudent($this->eve, $noa, 'Noah', 'Reyes', 4);
        $this->assertSame(['Noah', 4], [UserManagement::findById($noa)['first_name'], (int)UserManagement::findById($noa)['grade']]);

        // What a teacher may not do: another class, another teacher, an admin, a short password, an account for themself.
        $refused = [
            fn() => UserManagement::createInClass($this->eve, $this->scarsdale, ['first_name' => 'A', 'last_name' => 'B', 'password' => 'abcd']),
            fn() => UserManagement::setStudentPassword($this->eve, $this->dean->id, 'abcd'),
            fn() => UserManagement::updateStudent($this->eve, $this->dean->id, 'X', 'Y', 4),
            fn() => UserManagement::setStudentPassword($this->eve, $kim, 'abcd'),
            fn() => UserManagement::setStudentPassword($this->eve, $this->admin->id, 'abcd'),
            fn() => UserManagement::setStudentPassword($this->eve, $this->eve->id, 'abcd'),
            fn() => UserManagement::setStudentPassword(new UserContext($noa, false), $noa, 'abcd'),
            fn() => UserManagement::createInClass(new UserContext($noa, false), $this->harbor, ['first_name' => 'A', 'last_name' => 'B', 'password' => 'abcd']),
            fn() => ClassManagement::move($this->eve, $this->dean->id, $this->harbor),
            fn() => ClassManagement::setTeacher($this->eve, $noa, true),
        ];
        foreach ($refused as $i => $attempt) {
            try {
                $attempt();
                $this->fail("attempt $i should have been refused");
            } catch (RuntimeException $e) {
                $this->assertNotInstanceOf(InvalidArgumentException::class, $e, "attempt $i");
            }
        }
        foreach ([['first_name' => 'A', 'last_name' => 'B', 'password' => 'abc'], ['first_name' => '', 'last_name' => 'B', 'password' => 'abcd'],
                  ['first_name' => 'A', 'last_name' => 'B', 'password' => 'abcd', 'grade' => 99]] as $bad) {
            try {
                UserManagement::createInClass($this->eve, $this->harbor, $bad);
                $this->fail('that account should have been refused');
            } catch (InvalidArgumentException $e) {
            }
        }
        $this->assertTrue(password_verify('chalk', (string)UserManagement::findById($kim)['password_hash']), 'nothing was changed by the refused tries');

        // An admin may do all of it, in any class.
        UserManagement::setStudentPassword($this->admin, $kim, 'newchalk');
        $this->assertTrue(password_verify('newchalk', (string)UserManagement::findById($kim)['password_hash']));
        UserManagement::createInClass($this->admin, $this->scarsdale, ['first_name' => 'Zed', 'last_name' => 'Q', 'password' => 'abcd']);

        // Everything is in the activity log, by whoever did it.
        $actions = array_column(pdo()->query("SELECT action_type FROM activity_log WHERE user_id = {$this->eve->id}")->fetchAll(), 'action_type');
        $this->assertContains('user.create_in_class', $actions);
        $this->assertContains('user.update_student', $actions);
    }

    public function testAClassHoldsFortyStudents(): void
    {
        ClassManagement::move($this->admin, $this->eve->id, $this->harbor, true);
        $st = pdo()->prepare("INSERT INTO users (first_name, last_name, password_hash, email_verified_at) VALUES (?, 'Kid', 'hash', NOW())");
        for ($i = 1; $i <= ClassManagement::MAX_STUDENTS; $i++) {
            $st->execute(['Kid' . $i]);
            ClassManagement::place($this->admin, (int)pdo()->lastInsertId(), $this->harbor, false);
        }
        $this->assertSame(40, ClassManagement::studentCount($this->harbor));
        try {
            UserManagement::createInClass($this->eve, $this->harbor, ['first_name' => 'One', 'last_name' => 'More', 'password' => 'abcd']);
            $this->fail('the class is full');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('40 students', $e->getMessage());
        }
        try {
            ClassManagement::move($this->admin, $this->dean->id, $this->harbor);
            $this->fail('the class is full for an admin too');
        } catch (InvalidArgumentException $e) {
        }
        // A teacher is not a student: there is still room for one.
        UserManagement::createInClass($this->eve, $this->harbor, ['first_name' => 'Co', 'last_name' => 'Teacher', 'password' => 'abcd', 'is_teacher' => true]);
        $this->assertSame(40, ClassManagement::studentCount($this->harbor));
    }

    public function testLoginListsOnlyTheClassChosen(): void
    {
        // Nobody placed yet: the first class lists everyone who is in no class, so nobody is locked out.
        $this->assertSame(['Admin', 'Dean', 'Eve'], array_column(UserManagement::listForLogin($this->scarsdale), 'label'));
        $this->assertSame([], UserManagement::listForLogin($this->harbor));
        $this->assertCount(3, UserManagement::listForLogin(), 'and with no class asked for, everyone, as before there were classes');

        ClassManagement::move($this->admin, $this->eve->id, $this->harbor, true);
        ClassManagement::move($this->admin, $this->dean->id, $this->scarsdale);
        UserManagement::createInClass($this->eve, $this->harbor, ['first_name' => 'Eve', 'last_name' => 'Brown', 'password' => 'abcd']);
        $this->assertSame(['Eve B.', 'Eve U.'], array_column(UserManagement::listForLogin($this->harbor), 'label'), 'two of a name in one class get their initial');
        $this->assertSame(['Admin', 'Dean'], array_column(UserManagement::listForLogin($this->scarsdale), 'label'));
    }

    public function testLeaderboardsShowOnlyTheViewersClass(): void
    {
        $nia = test_seed_user('nia@example.com', 'Nia');
        ClassManagement::move($this->admin, $this->eve->id, $this->scarsdale);
        ClassManagement::move($this->admin, $this->dean->id, $this->scarsdale);
        ClassManagement::move($this->admin, $nia->id, $this->harbor);
        $st = pdo()->prepare('INSERT INTO lightning_rounds (user_id, skills, skill_count, is_all, time_ms, wrong_count) VALUES (?, ?, 1, 0, ?, 0)');
        $st->execute([$nia->id, 'times_11', 20000]);        // the fastest of all, in the other class
        $st->execute([$this->eve->id, 'times_11', 30000]);
        $st->execute([$this->dean->id, 'times_11', 40000]);

        // The admin is in no class, and sees everyone.
        $this->assertSame(['Nia', 'Eve', 'Dean'], array_column(LightningManagement::board('times_11'), 'first_name'));

        UserContext::set($this->eve);
        $board = LightningManagement::board('times_11');
        $this->assertSame(['Eve', 'Dean'], array_column($board, 'first_name'));
        $this->assertSame([1, 2], array_column($board, 'place'));
        UserContext::set($nia);
        $this->assertSame(['Nia'], array_column(LightningManagement::board('times_11'), 'first_name'));

        // A place is a place in one's own class, whoever asks; and so are the trophies for places.
        $this->assertSame(['place' => 2, 'of' => 2], array_intersect_key(LightningManagement::standingOf($this->dean->id, 'times_11'), ['place' => 1, 'of' => 1]));
        $this->assertSame(1, LightningManagement::gameTrophyCounts($this->eve->id)['game_firsts']);
        $this->assertSame(1, LightningManagement::gameTrophyCounts($nia->id)['game_firsts']);
        $this->assertSame(0, LightningManagement::gameTrophyCounts($this->dean->id)['game_firsts']);

        // The puzzle points board too; the team board still adds up the whole site.
        test_seed_site_with_puzzle($this->eve, 'eve');
        test_seed_site_with_puzzle($nia, 'nia');
        UserContext::set($this->eve);
        $this->assertSame(['Eve'], array_column(LeaderboardManagement::standings(), 'first_name'));
        $everyone = array_column(LeaderboardManagement::standings(true), 'first_name');
        sort($everyone);
        $this->assertSame(['Eve', 'Nia'], $everyone);
        $this->assertSame('', ClassManagement::scopeSql('u.id', $this->admin->id));
    }

    public function testAClassHasItsOwnAddressMadeFromItsCode(): void
    {
        $harbor = ClassManagement::findById($this->harbor);
        $this->assertSame('harborschool.icecreammath.com', ClassManagement::hostFor($harbor, 'IceCreamMath.com'));
        $this->assertSame('', ClassManagement::hostFor($harbor, 'localhost'), 'nothing to put the code in front of');
        $this->assertSame('', ClassManagement::hostFor($harbor, ''));

        $this->assertSame($this->harbor, (int)ClassManagement::findByHost('HarborSchool.icecreammath.com:443', 'icecreammath.com')['id']);
        $this->assertSame($this->scarsdale, (int)ClassManagement::findByHost('scarsdale.scarsdalemath.com', 'scarsdalemath.com')['id']);
        foreach (['icecreammath.com', 'www.icecreammath.com', 'eve.icecreammath.com', 'harborschool.example.org', 'a.harborschool.icecreammath.com'] as $host) {
            $this->assertNull(ClassManagement::findByHost($host, 'icecreammath.com'), $host);
        }

        // A code is an address too, so not a name that means something else there.
        foreach (['www', 'mail', 'admin'] as $code) {
            try {
                ClassManagement::create($this->admin, 'Class ' . $code, $code);
                $this->fail("the code $code should have been refused");
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('cannot be used', $e->getMessage());
            }
        }
    }

    public function testASitesNameIsUniqueWithinItsClassAndFoundByItsClass(): void
    {
        ClassManagement::move($this->admin, $this->eve->id, $this->scarsdale);
        ClassManagement::move($this->admin, $this->dean->id, $this->harbor, true);
        $eveSite = SiteManagement::createForUser($this->eve, $this->eve->id, 'Eve', 'Eve one');

        // Another Eve in the other class takes the same name there; a second one in the same class gets a number.
        $other = UserManagement::createInClass($this->dean, $this->harbor, ['first_name' => 'Eve', 'last_name' => 'Brown', 'password' => 'abcd']);
        $third = UserManagement::createInClass($this->dean, $this->harbor, ['first_name' => 'Eve', 'last_name' => 'Chan', 'password' => 'abcd']);
        $this->assertSame('eve', SiteManagement::findByUserId($other)['slug']);
        $this->assertSame('eve-2', SiteManagement::findByUserId($third)['slug']);

        // On a class's own address the name means that class's site, and nobody else's.
        $this->assertSame($eveSite, (int)SiteManagement::findBySlug('eve', $this->scarsdale)['id']);
        $this->assertSame($other, (int)SiteManagement::findBySlug('EVE ', $this->harbor)['user_id']);
        $this->assertNull(SiteManagement::findBySlug('eve-2', $this->scarsdale));
        $this->assertNull(SiteManagement::findBySlug('nobody', $this->harbor));

        // On the main host: the only one of that name; of several, the viewer's class's, else the first class's.
        $this->assertSame($third, (int)SiteManagement::findBySlug('eve-2')['user_id']);
        UserContext::set(new UserContext($third, false));
        $this->assertSame($other, (int)SiteManagement::findBySlug('eve')['user_id']);
        UserContext::set($this->admin);                 // in no class
        $this->assertSame($eveSite, (int)SiteManagement::findBySlug('eve')['id'], 'Scarsdale Math is the first class');

        // An admin renaming a site: free in its class is enough.
        $thirdSite = (int)SiteManagement::findByUserId($third)['id'];
        try {
            SiteManagement::updateSiteRouting($this->admin, $thirdSite, 'eve', '');
            $this->fail('taken in the same class');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('same class', $e->getMessage());
        }
        SiteManagement::updateSiteRouting($this->admin, $thirdSite, 'evie', '');

        // Moving to a class where the name is taken gives the site the next free one.
        ClassManagement::move($this->admin, $other, $this->scarsdale);
        $this->assertSame('eve-2', SiteManagement::findByUserId($other)['slug']);
        $this->assertSame($eveSite, (int)SiteManagement::findBySlug('eve', $this->scarsdale)['id']);
        $this->assertNull(SiteManagement::findBySlug('eve', $this->harbor));
    }
}
