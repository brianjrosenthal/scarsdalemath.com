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
        TeamContestManagement::saveTeamNames($this->teacher, $id, [['name' => 'Red'], ['name' => 'Blue'], ['name' => '']]);
        [$red, $blue] = array_column(TeamContestManagement::teamsOf($id), 'id');
        TeamContestManagement::savePlacing($this->teacher, $id, [$this->eve->id => $red, $this->dean->id => $red, $this->nia->id => $blue, $this->omar->id => 0]);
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
        foreach (['saveTeamNames' => [[]], 'savePlacing' => [[]], 'addLevel' => ['times_11'], 'start' => [], 'delete' => []] as $method => $args) {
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

        // Rename Red, drop Blue (its name cleared), make Green: whoever was on Blue is now on no team.
        TeamContestManagement::saveTeamNames($this->teacher, $id,
            [['id' => $teams[0]['id'], 'name' => 'Crimson'], ['id' => $teams[1]['id'], 'name' => ''], ['id' => 0, 'name' => 'Green']]);
        $teams = TeamContestManagement::teamsOf($id);
        $this->assertSame(['Crimson', 'Green'], array_column($teams, 'name'));
        $this->assertSame([['Dean', 'Eve'], []], array_map(static fn(array $t): array => array_column($t['members'], 'first_name'), $teams));

        // Place everyone again: a teacher of the class may be on a team (for now); someone of another class, or a team of another contest, is left out.
        $stranger = test_seed_user('zed@example.com', 'Zed');
        [$crimson, $green] = array_column($teams, 'id');
        TeamContestManagement::savePlacing($this->teacher, $id,
            [$this->eve->id => $crimson, $this->nia->id => $green, $this->omar->id => $green, $this->dean->id => 99999, $this->teacher->id => $crimson, $stranger->id => $green]);
        $this->assertSame([['Eve', 'Tess'], ['Nia', 'Omar']], array_map(static fn(array $t): array => array_column($t['members'], 'first_name'), TeamContestManagement::teamsOf($id)));
        $eligible = TeamContestManagement::eligibleOf($this->classId);
        $this->assertSame(['Dean', 'Eve', 'Nia', 'Omar', 'Tess'], array_column($eligible, 'first_name'), 'students first, then the teacher');
        $this->assertSame([false, false, false, false, true], array_column($eligible, 'is_teacher'));

        foreach ([[['name' => 'Same'], ['name' => 'same']], [['name' => 'Only one']]] as $bad) {
            try {
                TeamContestManagement::saveTeamNames($this->teacher, $id, $bad);
                $this->fail('team names that should have been refused');
            } catch (InvalidArgumentException $e) {
                $this->assertMatchesRegularExpression('/own name|at least two/', $e->getMessage());
            }
        }
        $this->assertSame(['Crimson', 'Green'], array_column(TeamContestManagement::teamsOf($id), 'name'), 'a refused save changes nothing');
    }

    public function testLevelsAreAddedOneAtATimeAndItStartsOnlyWhenReady(): void
    {
        $id = TeamContestManagement::create($this->teacher, $this->classId, 'Cup');
        $this->assertStringContainsString('two teams', TeamContestManagement::notReadyBecause($id));
        $this->assertSame('names', TeamContestSetupUI::stepFor(TeamContestManagement::find($id)));
        TeamContestManagement::saveTeamNames($this->teacher, $id, [['name' => 'Red'], ['name' => 'Blue']]);
        $this->assertSame('people', TeamContestSetupUI::stepFor(TeamContestManagement::find($id)));
        [$red, $blue] = array_column(TeamContestManagement::teamsOf($id), 'id');
        TeamContestManagement::savePlacing($this->teacher, $id, [$this->eve->id => $red, $this->nia->id => $blue]);
        $this->assertSame('levels', TeamContestSetupUI::stepFor(TeamContestManagement::find($id)));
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
        // A class of several grades: Eve and Omar in 4th (the default), Nia in 2nd, Dean in 7th. So its contest can have their games' levels too.
        pdo()->prepare('UPDATE users SET grade = 2 WHERE id = ?')->execute([$this->nia->id]);
        pdo()->prepare('UPDATE users SET grade = 7 WHERE id = ?')->execute([$this->dean->id]);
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
        $this->assertStringContainsString('href="/eve/contest/"', $strip);
        $card = TeamContestUI::noticeHtml($this->eve->id, '/eve');
        foreach (['Winter Cup', 'href="/eve/contest/"', 'Red <b>10</b>', 'Blue <b>15</b>', 'Play the team competition'] as $part) {
            $this->assertStringContainsString($part, $card, $part);
        }

        // Its own page: the scores on top, then the levels to jump into.
        $this->assertSame(['page' => 'contest'], SiteResolver::parseSitePath('contest/'));
        $this->assertSame('/eve/contest/', SiteResolver::contestUrl('/eve'));
        $this->assertFalse(Slugger::isValid('contest') && !in_array('contest', Slugger::RESERVED, true));
        $page = TeamContestUI::pageHtml('/eve', $this->eve->id);
        foreach (['<h1>Winter Cup</h1>', 'data-countdown', '(your team)', '<b>15</b> points', 'Multiply by 11', '/eve/lightning/game/?level=', 'Play again', '/eve/leaderboard/teams/'] as $part) {
            $this->assertStringContainsString($part, $page, $part);
        }
        $this->assertLessThan(strpos($page, 'The levels'), strpos($page, 'team-board'), 'scores first');
        $this->assertStringNotContainsString('team-member', $page);
        $this->assertStringNotContainsString('Everyone</h2>', $page);
        $this->assertStringContainsString('not in a team competition', TeamContestUI::pageHtml('/omar', $this->omar->id));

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
        $over = TeamContestUI::pageHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('not in a team competition', $over);
        $this->assertStringContainsString('/eve/leaderboard/teams/', $over);
    }

    public function testTheWizardDrawsEachStep(): void
    {
        $class = ClassManagement::findById($this->classId);
        $new = TeamContestSetupUI::wizardHtml($class);
        $this->assertStringContainsString('name="action" value="create"', $new);
        $this->assertStringNotContainsString('wizard-steps', $new);

        $id = $this->contest(['times_11'], false);
        $names = TeamContestSetupUI::wizardHtml($class, 'names');
        $this->assertStringContainsString('value="Red"', $names);
        $this->assertStringContainsString('data-contest-add-team', $names);
        $this->assertStringContainsString('<span class="wizard-step current" aria-current="step">1. Team names</span>', $names);

        $people = TeamContestSetupUI::wizardHtml($class, 'people', 'Team names saved.');
        $this->assertStringContainsString('Team names saved.', $people);
        $this->assertStringContainsString('>Red</option>', $people);                 // the teams by name, not "Team 1"
        $this->assertStringNotContainsString('Team 1', $people);
        $this->assertStringContainsString('name="team_of[' . $this->eve->id . ']"', $people);
        $this->assertStringContainsString('<tr data-contest-teacher hidden><td>Tess User', $people);
        $this->assertStringContainsString('data-contest-show-teachers>', $people);

        $levels = TeamContestSetupUI::wizardHtml($class, 'levels');
        $this->assertStringContainsString('Multiply by 11', $levels);
        $this->assertStringContainsString('name="action" value="level_add"', $levels);
        $this->assertStringNotContainsString('<option value="times_11">', $levels, 'a level already chosen is not offered again');

        $start = TeamContestSetupUI::wizardHtml($class);                             // where there is something still to do: nothing, so the last step
        $this->assertStringContainsString('Start the competition', $start);
        $this->assertStringContainsString('<b>Red</b>: Dean, Eve', $start);
        $this->assertStringNotContainsString('disabled', $start);

        TeamContestManagement::start($this->teacher, $id);
        $this->assertStringContainsString('End the competition', TeamContestSetupUI::wizardHtml($class));
        TeamContestManagement::end($this->teacher, $id);
        $over = TeamContestSetupUI::wizardHtml($class);
        $this->assertStringContainsString('Earlier competitions', $over);
        $this->assertStringContainsString('name="action" value="create"', $over);
    }

    public function testItLastsTenMinutesUnlessToldOtherwiseAndIsOverWhenTheTimeIsUp(): void
    {
        $id = $this->contest(['times_11'], false);
        foreach ([0, -5, TeamContestManagement::MAX_MINUTES + 1] as $bad) {
            try {
                TeamContestManagement::start($this->teacher, $id, $bad);
                $this->fail("$bad minutes");
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('minutes', $e->getMessage());
            }
        }
        TeamContestManagement::start($this->teacher, $id);
        $contest = TeamContestManagement::find($id);
        $this->assertSame('running', $contest['status']);
        $this->assertEqualsWithDelta(600, $contest['seconds_left'], 2);
        $this->assertSame('10:00', TeamContestUI::clock(600));
        $this->assertSame('1:02:05', TeamContestUI::clock(3725));
        $this->assertSame('0:07', TeamContestUI::clock(7));
        $this->assertStringContainsString('data-countdown="', TeamContestUI::stripHtml('/eve'));
        $this->assertStringContainsString('data-contest-strip', TeamContestUI::stripSlotHtml('/eve'));
        $this->round($this->eve, 'times_11', 30000);

        // Twelve minutes later (the competition moved back, rather than the clock forward): over, with nothing written.
        pdo()->exec('UPDATE team_contests SET started_at = started_at - INTERVAL 12 MINUTE, ended_at = ended_at - INTERVAL 12 MINUTE');
        pdo()->exec('UPDATE lightning_rounds SET created_at = created_at - INTERVAL 11 MINUTE');
        TeamContestManagement::forget();
        $contest = TeamContestManagement::find($id);
        $this->assertSame(['ended', null], [$contest['status'], $contest['seconds_left']]);
        $this->assertNull(TeamContestManagement::currentOf($this->classId));
        $this->assertNull(TeamContestManagement::runningFor($this->eve->id));
        $this->assertSame([], TeamContestManagement::openSkillsFor($this->eve->id));
        $this->assertSame('', TeamContestUI::stripHtml('/eve'));
        $this->assertStringContainsString('data-contest-strip', TeamContestUI::stripSlotHtml('/eve'), 'the empty place stays, for a later competition');
        $this->assertSame('ended', TeamContestManagement::shownFor($this->classId)[0]['status']);
        $this->round($this->nia, 'times_11', 1000);          // after the time was up
        $this->assertSame(['Red' => 20, 'Blue' => 0], array_column(TeamContestManagement::standings($id)['teams'], 'points', 'name'));
        try {
            TeamContestManagement::end($this->teacher, $id);
            $this->fail('ended twice');
        } catch (InvalidArgumentException $e) {
        }
        // And the class can have another one.
        $this->assertGreaterThan($id, TeamContestManagement::create($this->teacher, $this->classId, 'Spring Cup'));

        // A longer one, as the wizard's last step asks for.
        $class = ClassManagement::findById($this->classId);
        $this->assertStringContainsString('name="minutes"', TeamContestSetupUI::wizardHtml($class, 'start'));
        $this->assertStringContainsString('value="' . TeamContestManagement::DEFAULT_MINUTES . '"', TeamContestSetupUI::wizardHtml($class, 'start'));
    }

    public function testWholeGroupsCanBeAddedAndTheClassesOwnGamesComeFirst(): void
    {
        // Every 4th–6th grade puzzle level has a difficulty, and the groups cover both games exactly.
        $this->assertSame(PuzzleGameSkills::levels('g4'), array_values(array_intersect(PuzzleGameSkills::levels('g4'), array_keys(PuzzleGameSkills::G4_DIFFICULTY))));
        $this->assertCount(count(PuzzleGameSkills::levels('g4')), PuzzleGameSkills::G4_DIFFICULTY);
        $groups = TeamContestManagement::groups();
        $this->assertSame(['4th–6th Grade Lightning: Beginning', '4th–6th Grade Lightning: Medium', '4th–6th Grade Lightning: Hard',
                           '4th–6th Grade Puzzles: Beginning', '4th–6th Grade Puzzles: Medium', '4th–6th Grade Puzzles: Hard'], array_column($groups, 'title'));
        $inGroups = array_merge(...array_column($groups, 'levels'));
        $all = array_merge(LightningSkills::gameLevels(), PuzzleGameSkills::levels('g4'));
        sort($inGroups);
        sort($all);
        $this->assertSame($all, $inGroups);
        foreach ($groups as $group) {
            $this->assertNotSame([], $group['levels'], $group['title']);
        }

        $id = $this->contest(['times_11'], false);
        TeamContestManagement::addLevel($this->teacher, $id, 'group:lightning:1');
        $medium = $groups['group:lightning:1']['levels'];
        $this->assertContains('times_11', $medium);
        $this->assertSame($medium, TeamContestManagement::levelsOf($id), 'the one already there is not there twice');
        TeamContestManagement::addLevel($this->teacher, $id, 'group:puzzle:2');
        $this->assertSame(array_merge($medium, $groups['group:puzzle:2']['levels']), TeamContestManagement::levelsOf($id));

        // The list offers the groups first (only what they would still add), then the class's own lightning and puzzles.
        $class = ClassManagement::findById($this->classId);
        $list = TeamContestSetupUI::wizardHtml($class, 'levels');
        $this->assertStringNotContainsString('value="group:lightning:1"', $list);
        $this->assertStringContainsString('<option value="group:lightning:2">4th–6th Grade Lightning: Hard (' . count($groups['group:lightning:2']['levels']) . ' levels)</option>', $list);
        $at = static fn(string $label): int => (int)strpos($list, '<optgroup label="' . $label . '">');
        $this->assertSame(['lightning', 'puzzle_g4'], TeamContestManagement::sectionIdsFor($this->classId));
        $this->assertLessThan($at('4th–6th Grade Lightning'), $at('Add a whole group'));
        $this->assertLessThan($at('4th–6th Grade Puzzles'), $at('4th–6th Grade Lightning'));
        // Nothing beyond what this class's students (all in 4th grade) see, in the list or by hand.
        foreach (['First Grade Lightning', 'Third Grade Lightning', 'AMC 8–10', 'Pre-AMC8 Puzzles', 'Second grade puzzles'] as $other) {
            $this->assertStringNotContainsString('<optgroup label="' . $other . '">', $list, $other);
        }
        foreach ([AlgebraCourses::levels('lightning1')[0], PuzzleGameSkills::levels('amc')[0]] as $other) {
            try {
                TeamContestManagement::addLevel($this->teacher, $id, $other);
                $this->fail("$other is not one of this class's levels");
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('from the list', $e->getMessage());
            }
        }

        // A sixth grader joins: their sets are offered too, after the class's main two.
        pdo()->prepare('UPDATE users SET grade = 6 WHERE id = ?')->execute([$this->omar->id]);
        $this->assertSame(['lightning', 'puzzle_g4', 'puzzle_g6', 'puzzle_amc'], TeamContestManagement::sectionIdsFor($this->classId));

        // A class of second graders: only their own games, and no groups.
        pdo()->exec('UPDATE users SET grade = 2 WHERE is_admin = 0');
        $this->assertSame(['lightning2', 'puzzle_g2'], array_keys(TeamContestManagement::sections($this->classId)));
        $this->assertSame([], TeamContestManagement::groups($this->classId));
        $this->assertStringNotContainsString('Add a whole group', TeamContestSetupUI::wizardHtml($class, 'levels'));
        try {
            TeamContestManagement::addLevel($this->teacher, $id, 'group:lightning:2');
            $this->fail('a group that is not this class\'s');
        } catch (InvalidArgumentException $e) {
        }
        // A class given a curriculum: that set, whatever the grades.
        pdo()->prepare("UPDATE classes SET curriculum = 'amc' WHERE id = ?")->execute([$this->classId]);
        ClassManagement::forget();
        $this->assertSame(['lightning2', 'puzzle_amc'], TeamContestManagement::sectionIdsFor($this->classId));
        $this->assertSame('lightning', array_key_first(TeamContestManagement::sections()));
    }

    public function testATeacherGradeAccountsMenuIsItsClasses(): void
    {
        pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?')->execute([UserManagement::TEACHER_GRADE, $this->teacher->id]);
        UserContext::set($this->teacher);
        $tess = fn(): array => UserManagement::findById($this->teacher->id);
        // Four fourth graders: Algebra, and the Lightning Skills Game.
        $this->assertSame(4, ClassManagement::commonGradeOf($this->classId));
        $this->assertSame(['algebra', null], [SiteUI::algebraCourseFor($tess()), SiteUI::lightningCourseFor($tess())]);
        // Mostly second graders: no algebra, Second Grade Lightning.
        pdo()->prepare('UPDATE users SET grade = 2 WHERE id IN (?, ?, ?)')->execute([$this->eve->id, $this->dean->id, $this->nia->id]);
        $this->assertSame(2, ClassManagement::commonGradeOf($this->classId));
        $this->assertSame([null, 'lightning2'], [SiteUI::algebraCourseFor($tess()), SiteUI::lightningCourseFor($tess())]);
        // Ninth graders: Algebra II. A student's own grade still decides for the student.
        pdo()->exec('UPDATE users SET grade = 9 WHERE is_admin = 0 AND grade <> ' . UserManagement::TEACHER_GRADE);
        $this->assertSame('algebra2', SiteUI::algebraCourseFor($tess()));
        pdo()->prepare('UPDATE users SET grade = 5 WHERE id = ?')->execute([$this->eve->id]);
        $this->assertSame('algebra', SiteUI::algebraCourseFor(UserManagement::findById($this->eve->id)));
        $this->assertNull(ClassManagement::commonGradeOf(null));
    }
}
