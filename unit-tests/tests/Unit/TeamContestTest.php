<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** Team competitions inside a class: setting one up, who may, what counts, the score, and the pages (TeamContestManagement, TeamContestUI). */
final class TeamContestTest extends TestCase
{
    private UserContext $admin;
    private UserContext $teacher;
    private UserContext $eve;
    private UserContext $dean;
    private UserContext $nia;
    private UserContext $omar;
    private int $classId;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        $this->admin = test_seed_admin();
        $this->teacher = test_seed_user('teacher@example.com', 'Tess');
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        $this->nia = test_seed_user('nia@example.com', 'Nia');
        $this->omar = test_seed_user('omar@example.com', 'Omar');
        $this->classId = ClassManagement::create($this->admin, 'Room 5', 'ROOM5');
        foreach ([$this->teacher, $this->eve, $this->dean, $this->nia, $this->omar] as $who) {
            pdo()->prepare('INSERT INTO class_members (user_id, class_id) VALUES (?, ?)')->execute([$who->id, $this->classId]);
        }
        ClassManagement::forget();
        ClassManagement::addTeacher($this->admin, $this->classId, $this->teacher->id);
        UserContext::set($this->eve);
    }

    /** A round finished just now. */
    private function round(UserContext $who, string $key, int $ms, int $wrong = 0): void
    {
        pdo()->prepare('INSERT INTO lightning_rounds (user_id, skills, skill_count, is_all, time_ms, wrong_count) VALUES (?, ?, 1, 0, ?, ?)')
            ->execute([$who->id, $key, $ms, $wrong]);
    }

    /** A contest with Red (Eve, Dean) and Blue (Nia), Omar on no team, and the given levels. Returns its id. */
    private function contest(array $levels, bool $start = true): int
    {
        $id = TeamContestManagement::create($this->teacher, $this->classId, 'Winter Cup');
        TeamContestManagement::saveTeams($this->teacher, $id, [['name' => 'Red'], ['name' => 'Blue'], ['name' => '']],
            [$this->eve->id => 0, $this->dean->id => 0, $this->nia->id => 1, $this->omar->id => -1]);
        foreach ($levels as $key) {
            TeamContestManagement::addLevel($this->teacher, $id, $key);
        }
        if ($start) {
            TeamContestManagement::start($this->teacher, $id);
        }
        return $id;
    }

    public function testEveryLevelOnOfferCanBeLookedUpAndHasAPlaceToPlayIt(): void
    {
        $seen = [];
        foreach (TeamContestManagement::sections() as $id => $section) {
            $this->assertNotSame([], $section['levels'], $id);
            foreach ($section['levels'] as $i => $key) {
                $info = TeamContestManagement::levelInfo($key);
                $this->assertNotNull($info, $key);
                $this->assertSame([$id, $i + 1, $section['kind']], [$info['section'], $info['number'], $info['kind']], $key);
                $this->assertNotSame('', $info['title']);
                $this->assertLessThanOrEqual(64, strlen($key));
                $this->assertStringContainsString('level=' . ($i + 1), TeamContestUI::levelUrl('/eve', $info));
                $this->assertArrayNotHasKey($key, $seen);
                $seen[$key] = true;
            }
        }
        $this->assertArrayHasKey('lightning', TeamContestManagement::sections());
        $this->assertArrayHasKey('puzzle_g4', TeamContestManagement::sections());
        $this->assertNull(TeamContestManagement::levelInfo('alg_one_step_add') ?? null);     // Algebra is not on offer
        $this->assertNull(TeamContestManagement::levelInfo('nonsense'));
    }

    public function testOnlyTheClassesTeachersSetOneUp(): void
    {
        foreach ([$this->eve, null] as $who) {
            try {
                TeamContestManagement::create($who, $this->classId, 'Mine');
                $this->fail('a student started a competition');
            } catch (RuntimeException $e) {
                $this->assertStringContainsString('teacher', $e->getMessage());
            }
        }
        $id = $this->contest([], false);
        $this->assertSame('setup', TeamContestManagement::currentOf($this->classId)['status']);
        try {
            TeamContestManagement::create($this->teacher, $this->classId, 'A second one');
            $this->fail('two at once');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('already', $e->getMessage());
        }
        foreach (['saveTeams' => [[], []], 'addLevel' => ['times_11'], 'start' => [], 'delete' => []] as $method => $args) {
            try {
                TeamContestManagement::$method($this->eve, $id, ...$args);
                $this->fail("a student called $method");
            } catch (RuntimeException $e) {
                $this->assertStringContainsString('teacher', $e->getMessage());
            }
        }
        // An admin may too.
        TeamContestManagement::delete($this->admin, $id);
        $this->assertNull(TeamContestManagement::currentOf($this->classId));
    }

    public function testTeamsAreNamedAndFilledAndChangedInOneGo(): void
    {
        $id = $this->contest([], false);
        $teams = TeamContestManagement::teamsOf($id);
        $this->assertSame(['Red', 'Blue'], array_column($teams, 'name'));
        $this->assertSame([['Dean', 'Eve'], ['Nia']], array_map(static fn(array $t): array => array_column($t['members'], 'first_name'), $teams));

        // Rename Red, drop Blue (its name cleared), make Green with Nia and Omar; the teacher cannot be put on a team.
        TeamContestManagement::saveTeams($this->teacher, $id,
            [['id' => $teams[0]['id'], 'name' => 'Crimson'], ['id' => $teams[1]['id'], 'name' => ''], ['id' => 0, 'name' => 'Green']],
            [$this->eve->id => 0, $this->nia->id => 2, $this->omar->id => 2, $this->dean->id => 1, $this->teacher->id => 0]);
        $teams = TeamContestManagement::teamsOf($id);
        $this->assertSame(['Crimson', 'Green'], array_column($teams, 'name'));
        $this->assertSame([['Eve'], ['Nia', 'Omar']], array_map(static fn(array $t): array => array_column($t['members'], 'first_name'), $teams));

        try {
            TeamContestManagement::saveTeams($this->teacher, $id, [['name' => 'Same'], ['name' => 'same']], []);
            $this->fail('two teams with one name');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('own name', $e->getMessage());
        }
        $this->assertSame(['Crimson', 'Green'], array_column(TeamContestManagement::teamsOf($id), 'name'), 'a refused save changes nothing');
    }

    public function testLevelsAreAddedOneAtATimeAndItStartsOnlyWhenReady(): void
    {
        $id = TeamContestManagement::create($this->teacher, $this->classId, 'Cup');
        $this->assertStringContainsString('two teams', TeamContestManagement::notReadyBecause($id));
        TeamContestManagement::saveTeams($this->teacher, $id, [['name' => 'Red'], ['name' => 'Blue']], [$this->eve->id => 0, $this->nia->id => 1]);
        $this->assertStringContainsString('level', TeamContestManagement::notReadyBecause($id));
        try {
            TeamContestManagement::start($this->teacher, $id);
            $this->fail('started with no levels');
        } catch (InvalidArgumentException $e) {
        }
        $puzzle = PuzzleGameSkills::levels('g4')[2];
        TeamContestManagement::addLevel($this->teacher, $id, $puzzle);
        TeamContestManagement::addLevel($this->teacher, $id, 'times_11');
        TeamContestManagement::addLevel($this->teacher, $id, 'times_11');           // twice is once
        $this->assertSame(['times_11', $puzzle], TeamContestManagement::levelsOf($id));
        TeamContestManagement::removeLevel($this->teacher, $id, $puzzle);
        $this->assertSame(['times_11'], TeamContestManagement::levelsOf($id));
        try {
            TeamContestManagement::addLevel($this->teacher, $id, 'nonsense');
            $this->fail('a level that does not exist');
        } catch (InvalidArgumentException $e) {
        }
        $this->assertSame('', TeamContestManagement::notReadyBecause($id));
        TeamContestManagement::start($this->teacher, $id);
        $this->assertSame('running', TeamContestManagement::find($id)['status']);
        $this->assertSame($id, (int)TeamContestManagement::runningFor($this->eve->id)['id']);
        $this->assertNull(TeamContestManagement::runningFor($this->omar->id));
    }

    public function testTenALevelFiveForTheFastestAndFiveMoreWithNoMisses(): void
    {
        $second = LightningSkills::gameLevels()[1];
        // Played before the competition: does not count.
        pdo()->prepare("INSERT INTO lightning_rounds (user_id, skills, skill_count, is_all, time_ms, wrong_count, created_at) VALUES (?, 'times_11', 1, 0, 1000, 0, NOW() - INTERVAL 1 DAY)")
            ->execute([$this->eve->id]);
        $id = $this->contest(['times_11', $second]);
        $none = TeamContestManagement::standings($id);
        $this->assertSame([0, 0], array_column($none['teams'], 'points'));

        $this->round($this->eve, 'times_11', 30000, 1);      // finishes it
        $this->round($this->nia, 'times_11', 20000, 2);      // fastest, with misses
        $this->round($this->dean, 'times_11', 25000);
        $this->round($this->dean, $second, 40000);           // alone on it, no misses
        $this->round($this->dean, $second, 50000, 3);        // a slower round changes nothing
        $this->round($this->omar, 'times_11', 5000);         // on no team
        $this->round($this->nia, 'divisible_3', 5000);       // not a level of the competition

        $s = TeamContestManagement::standings($id);
        $teams = array_column($s['teams'], null, 'name');
        $people = array_column($s['people'], null, 'first_name');
        $this->assertSame([10, 1, 0], [$people['Eve']['points'], $people['Eve']['levels'], $people['Eve']['firsts']]);
        $this->assertSame([15, 1, 1, 0], [$people['Nia']['points'], $people['Nia']['levels'], $people['Nia']['firsts'], $people['Nia']['clean_firsts']]);
        $this->assertSame([30, 2, 1, 1], [$people['Dean']['points'], $people['Dean']['levels'], $people['Dean']['firsts'], $people['Dean']['clean_firsts']]);
        $this->assertArrayNotHasKey('Omar', $people);
        $this->assertSame([40, 3, 1], [$teams['Red']['points'], $teams['Red']['levels'], $teams['Red']['firsts']]);
        $this->assertSame(15, $teams['Blue']['points']);
        $this->assertSame(['Red', 'Blue'], array_column($s['teams'], 'name'));
        $this->assertSame([1, 2], array_column($s['teams'], 'rank'));
        $this->assertSame(['Dean', 'Nia', 'Eve'], array_column($s['people'], 'first_name'));
        $this->assertSame([$this->nia->id, 20000, false], [$s['levels']['times_11']['first_user'], $s['levels']['times_11']['first_ms'], $s['levels']['times_11']['clean']]);
        $this->assertSame(40000, $s['levels'][$second]['done'][$this->dean->id]);

        // A faster, clean round takes first place and its bonus.
        $this->round($this->eve, 'times_11', 15000);
        $people = array_column(TeamContestManagement::standings($id)['people'], null, 'first_name');
        $this->assertSame([20, 10], [$people['Eve']['points'], $people['Nia']['points']]);

        // Once it is over, later rounds do not count.
        TeamContestManagement::end($this->teacher, $id);
        pdo()->prepare("INSERT INTO lightning_rounds (user_id, skills, skill_count, is_all, time_ms, wrong_count, created_at) VALUES (?, 'times_11', 1, 0, 1000, 0, NOW() + INTERVAL 1 HOUR)")
            ->execute([$this->nia->id]);
        $after = array_column(TeamContestManagement::standings($id)['teams'], 'points', 'name');
        $this->assertSame(['Red' => 50, 'Blue' => 10], $after);
        $this->assertNull(TeamContestManagement::currentOf($this->classId));
        $this->assertSame([$id], array_map('intval', array_column(TeamContestManagement::shownFor($this->classId), 'id')));
        $this->assertTrue(TeamContestManagement::hasBoard($this->classId));
    }

    public function testItsLevelsAreOpenToItsMembersWhileItRuns(): void
    {
        $far = LightningSkills::gameLevels()[20];
        $course = AlgebraCourses::levels('lightning2')[10];
        $amc = PuzzleGameSkills::levels('amc')[5];
        $g4 = PuzzleGameSkills::levels('g4')[9];
        $open = fn(UserContext $who): array => [
            LightningManagement::gameProgress($who->id)['levels'][20]['open'],
            LightningManagement::algebraProgress($who->id, 'lightning2')['levels'][10]['open'],
            LightningManagement::puzzleGameProgress($who->id, 'g4')['levels'][9]['open'],
            in_array('amc', PuzzleGameManagement::curriculaFor(UserManagement::findById($who->id)), true),
        ];
        $this->assertSame([false, false, false, false], $open($this->eve));
        $id = $this->contest([$far, $course, $amc, $g4], false);
        $this->assertSame([false, false, false, false], $open($this->eve), 'not before it starts');
        TeamContestManagement::start($this->teacher, $id);
        $this->assertSame([true, true, true, true], $open($this->eve));
        $this->assertSame([false, false, false, false], $open($this->omar), 'not for someone on no team');
        // And they can really be started.
        $store = [];
        $this->assertNotSame('', PuzzleGameManagement::start($this->eve, $amc, $store)['token']);
        $this->assertNotSame('', LightningManagement::startRound($this->eve, [$course], $store)['token']);
        TeamContestManagement::end($this->teacher, $id);
        $this->assertSame([false, false, false, false], $open($this->eve), 'not after it ends');
    }

    public function testTheBoardTheHeaderAndTheFrontPageShowIt(): void
    {
        $this->assertStringContainsString('no team competition yet', TeamContestUI::boardHtml('/eve', $this->eve->id));
        $this->assertSame('', TeamContestUI::stripHtml('/eve'));
        $this->assertStringNotContainsString('Team Contests', SiteUI::leaderboardTabsHtml('/eve', 'levels'));

        $id = $this->contest(['times_11']);
        $this->round($this->eve, 'times_11', 30000);
        $this->round($this->nia, 'times_11', 20000, 1);

        $board = TeamContestUI::boardHtml('/eve', $this->eve->id);
        foreach (['Winter Cup', 'On now', 'Red', 'Blue', '(your team)', 'Multiply by 11', '/eve/lightning/game/?level=', 'Play again', '<b>15</b> points', '<b>10</b> points', 'How to get points'] as $part) {
            $this->assertStringContainsString($part, $board, $part);
        }
        $this->assertStringNotContainsString('Set up the team competition', $board);
        $this->assertStringContainsString('Team Contests', SiteUI::leaderboardTabsHtml('/eve', 'levels'));

        $strip = TeamContestUI::stripHtml('/eve');
        $this->assertStringContainsString('Winter Cup', $strip);
        $this->assertStringContainsString('<span class="contest-strip-team mine">Red <b>10</b></span>', $strip);
        $this->assertStringContainsString('<span class="contest-strip-team">Blue <b>15</b></span>', $strip);
        $this->assertStringContainsString('/eve/leaderboard/teams/', $strip);
        $this->assertStringContainsString('Winter Cup', TeamContestUI::noticeHtml($this->eve->id, '/eve'));

        // Someone on no team sees the board, with no way in and nothing in their header.
        UserContext::set($this->omar);
        $this->assertStringNotContainsString('Play', TeamContestUI::boardHtml('/omar', $this->omar->id));
        $this->assertSame('', TeamContestUI::noticeHtml($this->omar->id, '/omar'));

        // The teacher gets the way to the set-up page.
        UserContext::set($this->teacher);
        $this->assertStringContainsString('/manage/contest.php?class_id=' . $this->classId, TeamContestUI::boardHtml('', $this->teacher->id));

        // Over: still shown, nothing to play, no header row.
        TeamContestManagement::end($this->teacher, $id);
        UserContext::set($this->eve);
        $board = TeamContestUI::boardHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('Over', $board);
        $this->assertStringNotContainsString('Play again', $board);
        $this->assertSame('', TeamContestUI::stripHtml('/eve'));
    }
}
