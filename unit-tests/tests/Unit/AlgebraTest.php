<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Algebra: the levels and their problems (AlgebraSkills, AlgebraLessons), reading
 * the answers (LightningSkills::normalizeNumber/normalizeValue), and playing
 * levels on the lightning engine (LightningManagement, AlgebraUI).
 */
final class AlgebraTest extends TestCase
{
    private const TRIES = 150;

    private UserContext $eve;
    private UserContext $dean;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        mt_srand(20261208);
        AlgebraSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        AlgebraSkills::useRandom(null);
    }

    /**
     * What a piece of algebra is worth with numbers put in for its letters,
     * worked out by PHP itself and not by the code under test.
     * @param array<string,int|float> $vars 'x' => 3, '?' => 5, ...
     */
    private function value(string $expr, array $vars = []): float
    {
        $e = strtr($expr, ['−' => '-', '×' => '*', '÷' => '/']);
        $e = (string)preg_replace('/(\([^()]*\))²/u', '$1$1', $e);
        $e = strtr($e, ['x³' => 'xxx', 'x²' => 'xx']);
        foreach ($vars as $name => $v) {
            $e = str_replace((string)$name, '(' . $v . ')', $e);
        }
        $e = (string)preg_replace('/(?<=[0-9)])\(/', '*(', $e);
        $this->assertMatchesRegularExpression('/^[0-9+\-*\/(). ]+$/', $e, "cannot read '$expr'");
        return (float)eval('return ' . $e . ';');
    }

    /** @return array<int,array> TRIES problems of a skill */
    private function many(string $skill): array
    {
        $problems = [];
        for ($i = 0; $i < self::TRIES; $i++) {
            $problems[] = AlgebraSkills::problem($skill);
        }
        return $problems;
    }

    /** The two sides of the first line of a prompt. @return array{0:string,1:string} */
    private function sides(string $line): array
    {
        $parts = explode(' = ', $line);
        $this->assertCount(2, $parts, "'$line' is not an equation");
        return $parts;
    }

    public function testEveryLevelHasAUnitALessonAndProblemsThatItsOwnAnswerSolves(): void
    {
        $this->assertCount(69, AlgebraSkills::SKILLS);
        $this->assertSame(array_keys(AlgebraSkills::SKILLS), array_keys(AlgebraLessons::LESSONS), 'a lesson for every level, in the same order');
        $unitOrder = [];
        foreach (AlgebraSkills::SKILLS as $key => $skill) {
            $this->assertStringStartsWith(AlgebraSkills::PREFIX, $key);
            $this->assertFalse(LightningSkills::isSkill($key));
            $this->assertArrayHasKey($skill['unit'], AlgebraSkills::UNITS);
            $this->assertNotSame('', $skill['trick']);
            $this->assertNotSame([], AlgebraLessons::examplesFor($key));
            $unitOrder[] = $skill['unit'];
            foreach ($this->many($key) as $problem) {
                $this->assertSame($key, $problem['skill']);
                $this->assertNotSame('', $problem['answer'], $problem['prompt']);
                $this->assertTrue(LightningSkills::isRight($problem, $problem['typed']), $problem['prompt'] . ' -> ' . $problem['typed']);
                $this->assertFalse(LightningSkills::isRight($problem, '987654'), $problem['prompt']);
                $this->assertFalse(LightningSkills::isRight($problem, ''), $problem['prompt']);
            }
            $prompts = array_column(AlgebraSkills::dealRound($key), 'prompt');
            $this->assertCount(LightningSkills::ROUND_LENGTH, $prompts);
        }
        // A unit's levels are together, and the units come in the order of UNITS.
        $this->assertSame(array_keys(AlgebraSkills::UNITS), array_values(array_unique($unitOrder)));
        $this->assertSame(count(AlgebraSkills::UNITS), count(array_filter($unitOrder, static fn($u, $i) => $i === 0 || $unitOrder[$i - 1] !== $u, ARRAY_FILTER_USE_BOTH)));
        $this->assertSame(1, AlgebraSkills::levelOf('alg_plug_in'));
        $this->assertSame(69, AlgebraSkills::levelOf('alg_formula_full'));
        $this->assertSame(0, AlgebraSkills::levelOf('times_11'));
    }

    public function testEquationsInOneUnknownAreSolvedByTheirAnswer(): void
    {
        $skills = ['undo_add', 'undo_subtract', 'undo_multiply', 'undo_divide', 'one_step_mix', 'times_plus', 'times_minus', 'divide_plus',
                   'brackets', 'negative_answers', 'combine_solve', 'both_sides', 'both_sides_two', 'square_equations'];
        foreach ($skills as $skill) {
            foreach ($this->many('alg_' . $skill) as $problem) {
                $lines = explode("\n", $problem['prompt']);
                $this->assertContains($lines[1], ['x = ?', 'Positive x = ?'], $problem['prompt']);
                [$left, $right] = $this->sides($lines[0]);
                $x = (int)$problem['answer'];
                $this->assertEqualsWithDelta($this->value($left, ['x' => $x]), $this->value($right, ['x' => $x]), 1e-9, $problem['prompt'] . ' with x = ' . $x);
                if ($skill !== 'negative_answers') {
                    $this->assertGreaterThan(0, $x, $problem['prompt']);
                } else {
                    $this->assertLessThan(0, $x, $problem['prompt']);
                }
            }
        }
    }

    public function testFillInTheBlankIdentitiesHoldForEveryX(): void
    {
        $skills = ['like_terms', 'distribute', 'foil', 'square_bracket', 'diff_squares_expand', 'factor', 'factor_signs', 'factor_diff_squares',
                   'common_factor', 'factor_x', 'group_four', 'group_two_letters', 'factor_leading', 'factor_harder'];
        foreach ($skills as $skill) {
            foreach ($this->many('alg_' . $skill) as $problem) {
                $this->assertStringContainsString('?', $problem['prompt']);
                [$left, $right] = $this->sides($problem['prompt']);
                $this->assertGreaterThan(0, (int)$problem['answer'], $problem['prompt']);
                foreach ([2, 3, -1, 5, 11] as $x) {
                    $vars = ['?' => (int)$problem['answer'], 'x' => $x, 'y' => 7 - $x];
                    $this->assertEqualsWithDelta($this->value($left, $vars), $this->value($right, $vars), 1e-9, $problem['prompt'] . ' with ? = ' . $problem['answer']);
                }
            }
        }
    }

    public function testPluggingInRulesAndNegativeArithmetic(): void
    {
        foreach (['plug_in', 'coefficient', 'two_step_plug', 'square_plug'] as $skill) {
            foreach ($this->many('alg_' . $skill) as $problem) {
                $this->assertSame(1, preg_match('/^If x = (\d+),\n(.+) = \?$/u', $problem['prompt'], $m), $problem['prompt']);
                $this->assertEqualsWithDelta($this->value($m[2], ['x' => (int)$m[1]]), (int)$problem['answer'], 1e-9, $problem['prompt']);
                $this->assertGreaterThanOrEqual(0, (int)$problem['answer']);
            }
        }
        foreach ($this->many('alg_machine') as $problem) {
            $this->assertSame(1, preg_match('/^y = (.+)\nWhen x = (\d+), y = \?$/u', $problem['prompt'], $m), $problem['prompt']);
            $this->assertEqualsWithDelta($this->value($m[1], ['x' => (int)$m[2]]), (int)$problem['answer'], 1e-9, $problem['prompt']);
        }
        foreach ($this->many('alg_machine_back') as $problem) {
            $this->assertSame(1, preg_match('/^y = (.+)\nWhen y = (−?\d+), x = \?$/u', $problem['prompt'], $m), $problem['prompt']);
            $this->assertEqualsWithDelta($this->value($m[1], ['x' => (int)$problem['answer']]), $this->value($m[2]), 1e-9, $problem['prompt']);
        }
        foreach (['below_zero', 'add_negatives', 'multiply_negatives'] as $skill) {
            foreach ($this->many('alg_' . $skill) as $problem) {
                $this->assertEqualsWithDelta($this->value($problem['prompt']), (int)$problem['answer'], 1e-9, $problem['prompt']);
            }
        }
        foreach ($this->many('alg_below_zero') as $problem) {
            $this->assertLessThan(0, (int)$problem['answer']);
        }
        foreach ($this->many('alg_slope') as $problem) {
            $this->assertSame(1, preg_match('/^From \((\d+), (\d+)\) to \((\d+), (−?\d+)\)\nslope = \?$/u', $problem['prompt'], $m), $problem['prompt']);
            $this->assertSame((int)$problem['answer'] * ((int)$m[3] - (int)$m[1]), (int)str_replace('−', '-', $m[4]) - (int)$m[2], $problem['prompt']);
        }
        foreach ($this->many('alg_inequality') as $problem) {
            $this->assertSame(1, preg_match('/^(.+) ([<>≤≥]) (\d+)\n(Smallest|Largest) whole number x\?$/u', $problem['prompt'], $m), $problem['prompt']);
            $holds = function (int $x) use ($m): bool {
                $left = $this->value($m[1], ['x' => $x]);
                $right = (int)$m[3];
                return ['<' => $left < $right, '>' => $left > $right, '≤' => $left <= $right, '≥' => $left >= $right][$m[2]];
            };
            $x = (int)$problem['answer'];
            $this->assertTrue($holds($x), $problem['prompt'] . ' at ' . $x);
            $this->assertFalse($holds($m[4] === 'Smallest' ? $x - 1 : $x + 1), $problem['prompt'] . ' next to ' . $x);
        }
    }

    public function testTwoUnknownsHaveExactlyTheAnswerGiven(): void
    {
        foreach (['sum_difference', 'substitution', 'substitution_two', 'elimination_add', 'elimination_subtract'] as $skill) {
            foreach ($this->many('alg_' . $skill) as $problem) {
                $lines = explode("\n", $problem['prompt']);
                $this->assertCount(3, $lines, $problem['prompt']);
                $this->assertContains($lines[2], ['x = ?', 'y = ?']);
                $solutions = [];
                for ($x = -30; $x <= 30; $x++) {
                    for ($y = -60; $y <= 60; $y++) {
                        $ok = true;
                        foreach ([$lines[0], $lines[1]] as $line) {
                            [$left, $right] = $this->sides($line);
                            $ok = $ok && abs($this->value($left, ['x' => $x, 'y' => $y]) - $this->value($right, ['x' => $x, 'y' => $y])) < 1e-9;
                        }
                        if ($ok) {
                            $solutions[] = $lines[2] === 'x = ?' ? $x : $y;
                        }
                    }
                }
                $this->assertSame([(int)$problem['answer']], $solutions, $problem['prompt']);
            }
        }
    }

    public function testQuadraticsAreSolvedByTheirAnswers(): void
    {
        foreach (['zero_product', 'solve_factoring', 'solve_negative', 'formula_whole'] as $skill) {
            foreach ($this->many('alg_' . $skill) as $problem) {
                [$equation, $ask] = explode("\n", $problem['prompt']);
                [$left] = $this->sides($equation);
                $roots = array_values(array_filter(range(-40, 40), fn(int $x): bool => abs($this->value($left, ['x' => $x])) < 1e-9));
                $this->assertCount(2, $roots, $problem['prompt']);
                $this->assertSame($ask === 'Larger solution?' ? max($roots) : min($roots), (int)$problem['answer'], $problem['prompt']);
                $this->assertContains($ask, ['Larger solution?', 'Smaller solution?']);
            }
        }
        // The ones answered with a fraction or a square root: the value typed makes the equation true.
        foreach (['formula_fractions', 'formula_roots', 'formula_full'] as $skill) {
            foreach ($this->many('alg_' . $skill) as $problem) {
                $this->assertSame('value', $problem['type']);
                [$equation, $ask] = explode("\n", $problem['prompt']);
                [$left] = $this->sides($equation);
                $this->assertMatchesRegularExpression('/^[0-9+\-\/()sqrt]+$/', $problem['typed']);
                $x = (float)eval('return ' . $problem['typed'] . ';');
                $c = $this->value($left, ['x' => 0]);
                $a = ($this->value($left, ['x' => 1]) + $this->value($left, ['x' => -1])) / 2 - $c;
                $b = ($this->value($left, ['x' => 1]) - $this->value($left, ['x' => -1])) / 2;
                $this->assertEqualsWithDelta(0.0, $a * $x * $x + $b * $x + $c, 1e-9, $problem['prompt'] . ' at ' . $problem['typed']);
                $this->assertSame((string)(int)floor($x * 1000 + 0.5), $problem['answer']);
                // The other solution is on the other side of the middle, −b/2a, and is not a whole number here.
                $other = -$b / $a - $x;
                if ($skill === 'formula_fractions') {
                    $this->assertNotEqualsWithDelta(round($x), $x, 1e-6, $problem['prompt'] . ': the answer is a fraction');
                    $this->assertEqualsWithDelta(round($other), $other, 1e-9, $problem['prompt'] . ': the other one is whole');
                } else {
                    $this->assertSame($ask === 'Larger solution?', $x > $other, $problem['prompt']);
                    $this->assertNotEqualsWithDelta(round($x * 12), $x * 12, 1e-6, $problem['prompt'] . ': the answer keeps its root');
                }
            }
        }
        // a, b, c read off the equation, and what is made from them.
        foreach (['abc', 'discriminant', 'how_many', 'sum_product'] as $skill) {
            foreach ($this->many('alg_' . $skill) as $problem) {
                [$equation, $ask] = explode("\n", $problem['prompt']);
                [$left] = $this->sides($equation);
                $c = (int)$this->value($left, ['x' => 0]);
                $a = (int)(($this->value($left, ['x' => 1]) + $this->value($left, ['x' => -1])) / 2) - $c;
                $b = (int)(($this->value($left, ['x' => 1]) - $this->value($left, ['x' => -1])) / 2);
                $d = $b * $b - 4 * $a * $c;
                $expected = [
                    'a = ?' => $a, 'b = ?' => $b, 'c = ?' => $c, 'b² − 4ac = ?' => $d,
                    'How many solutions?' => $d > 0 ? 2 : ($d === 0 ? 1 : 0),
                    'Sum of the solutions?' => -$b, 'Product of the solutions?' => $c,
                ];
                $this->assertArrayHasKey($ask, $expected, $problem['prompt']);
                $this->assertSame($expected[$ask], (int)$problem['answer'], $problem['prompt']);
            }
        }
        $seen = [];
        foreach ($this->many('alg_how_many') as $problem) {
            $seen[$problem['answer']] = true;
        }
        $this->assertCount(3, $seen, 'none, one and two solutions all turn up');
    }

    public function testAnswersBelowZeroAndAnswersWrittenAsExpressionsAreRead(): void
    {
        // A minus sign, typed either way, is kept; the forms lightning forgives still are.
        $this->assertSame('-5', LightningSkills::normalizeNumber('-5'));
        $this->assertSame('-5', LightningSkills::normalizeNumber(' −5 '));
        $this->assertSame('0', LightningSkills::normalizeNumber('-0'));
        $this->assertSame('-1/2', LightningSkills::normalizeNumber('-3/6'));
        $this->assertSame('4700', LightningSkills::normalizeNumber('4,700.0'));
        $this->assertSame('', LightningSkills::normalizeNumber('--5'));
        $this->assertSame('', LightningSkills::normalizeNumber('5-'));

        // Any way of writing the value is the same answer.
        foreach (['2+sqrt(3)', 'sqrt(3) + 2', '2 + √3', '(4+sqrt(12))/2', '2+SQRT(3)', '3.732', '(4 + 2√3) ÷ 2'] as $typed) {
            $this->assertSame('3732', LightningSkills::normalizeValue($typed), $typed);
        }
        $this->assertSame('-2618', LightningSkills::normalizeValue('(-3-sqrt(5))/2'));
        $this->assertSame('-2618', LightningSkills::normalizeValue('(−3 − √5)/2'));
        $this->assertSame('3464', LightningSkills::normalizeValue('2sqrt(3)'));
        $this->assertSame('500', LightningSkills::normalizeValue('1/2'));
        $this->assertSame('500', LightningSkills::normalizeValue('0.5'));
        $this->assertSame('500', LightningSkills::normalizeValue('2/4'));
        $this->assertSame('-1250', LightningSkills::normalizeValue('-5/4'));
        $this->assertSame('0', LightningSkills::normalizeValue('-0.0001'));
        foreach (['', 'abc', '1/0', 'sqrt(-4)', '2+', '(2+3', '2)', 'sqrt', '1e5', str_repeat('(', 30) . '1' . str_repeat(')', 30), 'system("ls")'] as $junk) {
            $this->assertSame('', LightningSkills::normalizeValue($junk), $junk);
        }
        // A problem of that kind is right for any of them, and wrong for the other solution.
        $problem = ['type' => 'value', 'prompt' => 'x² − 4x + 1 = 0', 'answer' => LightningSkills::normalizeValue('2+sqrt(3)')];
        $this->assertTrue(LightningSkills::isRight($problem, '√3+2'));
        $this->assertFalse(LightningSkills::isRight($problem, '2-sqrt(3)'));
        $this->assertFalse(LightningSkills::isRight($problem, 'two'));
    }

    /** Play a whole level that took $seconds. Returns finishRound()'s result. */
    private function play(?UserContext $who, string $skill, float $seconds, int $wrong = 0): array
    {
        $store = [];
        $round = LightningManagement::startRound($who, [$skill], $store, 1000.0);
        $attempts = array_fill(0, $wrong, ['i' => 0, 'a' => '987654']);
        foreach ($store['lightning_rounds'][$round['token']]['problems'] as $i => $problem) {
            $attempts[] = ['i' => $i, 'a' => $problem['typed']];
        }
        return LightningManagement::finishRound($who, $round['token'], $attempts, $store, 1000.0 + $seconds);
    }

    public function testALevelIsARoundOfOneAlgebraSkillAndLevelsOpenInOrder(): void
    {
        $levels = AlgebraSkills::levels();
        $this->assertSame('alg_plug_in', AlgebraSkills::only(['alg_plug_in']));
        $this->assertSame('alg_plug_in', AlgebraSkills::only(['alg_plug_in', 'bogus']));
        $this->assertNull(AlgebraSkills::only(['alg_plug_in', 'alg_coefficient']));
        $this->assertNull(AlgebraSkills::only(['alg_plug_in', 'times_11']));
        $this->assertNull(AlgebraSkills::only(['times_11']));

        // The browser is told what to type with, and never the answer or a way of typing it.
        $store = [];
        $round = LightningManagement::startRound($this->eve, ['alg_plug_in'], $store, 1000.0);
        $this->assertSame('alg_plug_in', $round['skills']);
        $this->assertCount(LightningSkills::ROUND_LENGTH, $round['problems']);
        foreach ($round['problems'] as $shown) {
            $this->assertSame(['type', 'prompt', 'hash', 'input'], array_keys($shown));
        }

        // Level 2 is shut until level 1 is done.
        try {
            LightningManagement::startRound($this->eve, [$levels[1]], $store, 1000.0);
            $this->fail('level 2 was not open');
        } catch (InvalidArgumentException $e) {
            $this->assertSame('That level is not open yet.', $e->getMessage());
        }

        $result = $this->play($this->eve, $levels[0], 40.0, 1);
        $this->assertSame([45000, 1, true, true], [$result['time_ms'], $result['wrong'], $result['saved'], $result['is_best']]);
        $row = pdo()->query('SELECT skills, skill_count, is_all FROM lightning_rounds')->fetch();
        $this->assertSame(['alg_plug_in', 1, 0], [$row['skills'], (int)$row['skill_count'], (int)$row['is_all']]);

        $progress = LightningManagement::algebraProgress($this->eve->id);
        $this->assertSame([2, 1, 69], [$progress['current'], $progress['done'], count($progress['levels'])]);
        $this->assertSame([true, true, false], [$progress['levels'][0]['open'], $progress['levels'][1]['open'], $progress['levels'][2]['open']]);
        $this->assertSame(45000, $progress['levels'][0]['best_ms']);
        $this->assertSame(1, $this->play($this->eve, $levels[1], 30.0)['place']);

        // The Lightning Skills Game and the lightning trophies do not see algebra's rounds; algebra's own trophy is won.
        $this->assertSame([1, 0], [LightningManagement::gameProgress($this->eve->id)['current'], LightningManagement::gameProgress($this->eve->id)['done']]);
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([0, 0, 0, 2, 69, 2, 5], [
            $counts['lightning_rounds'], $counts['lightning_clean'], $counts['game_levels'],
            $counts['algebra_levels'], $counts['algebra_levels_of'], $counts['algebra_unit_expressions'], $counts['algebra_unit_expressions_of'],
        ]);
        $this->assertSame(['algebra_first'], array_column($result['trophies'], 'key'));
        foreach (array_slice($levels, 2, 3) as $skill) {
            $last = $this->play($this->eve, $skill, 30.0);
        }
        $this->assertSame(['algebra_expressions'], array_column($last['trophies'], 'key'));
        $won = array_keys(TrophyManagement::wonBy($this->eve->id));
        sort($won);
        $this->assertSame(['algebra_expressions', 'algebra_first'], $won);

        // The board of a level, and the history, which names the level.
        $this->play($this->dean, $levels[0], 20.0);
        $this->assertSame(['Dean', 'Eve'], array_column(LightningManagement::board($levels[0]), 'first_name'));
        $this->assertStringContainsString('Algebra level 1: Plug in', LightningUI::historyHtml('', (array)UserManagement::findById($this->eve->id), $this->eve->id));
    }

    public function testThePagesShowLevelsTimesAndLessonsAndNeverAnAnswer(): void
    {
        $levels = AlgebraSkills::levels();
        $map = AlgebraUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<h1>Algebra</h1>', $map);
        $this->assertStringContainsString('Level 1 of 69', $map);
        $this->assertStringContainsString('href="/eve/algebra/?level=1">Start Algebra</a>', $map);
        $this->assertStringContainsString('href="/eve/algebra/learn/?skill=alg_plug_in">Learn this skill</a>', $map);
        $this->assertStringContainsString('Unit 12: The quadratic formula', $map);
        $this->assertSame(68, substr_count($map, 'Not open yet'));
        $this->assertStringContainsString('Level 5 opens when you have finished level 1', AlgebraUI::gameHtml('/eve', $this->eve->id, 5));
        $this->assertStringContainsString('There is no level 70', AlgebraUI::gameHtml('/eve', $this->eve->id, 70));

        $level = AlgebraUI::gameHtml('/eve', $this->eve->id, 1);
        $this->assertStringContainsString('<h1>Level 1: Plug in</h1>', $level);
        $this->assertStringContainsString('data-lightning', $level);
        $this->assertStringContainsString('data-mode="algebra"', $level);
        $this->assertStringContainsString('name="skills[]" value="alg_plug_in" checked', $level);
        $this->assertStringContainsString('data-lt-root hidden', $level);

        $result = $this->play($this->eve, $levels[0], 40.0);
        $html = AlgebraUI::resultHtml('/eve', $result, $this->eve->id);
        $this->assertStringContainsString('40.0 s', $html);
        $this->assertStringContainsString('Level 1 complete!', $html);
        $this->assertStringContainsString('href="/eve/algebra/?level=2">Next level: 3x means 3 times x</a>', $html);
        $map = AlgebraUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<b>40.0 s</b>', $map);
        $this->assertStringContainsString('>Play again</a>', $map);
        $this->assertSame(67, substr_count($map, 'Not open yet'));

        $lesson = AlgebraUI::learnHtml('/eve', 'alg_formula_full', $this->eve->id);
        $this->assertStringContainsString('<h1>Formula, the full thing</h1>', $lesson);
        $this->assertStringContainsString('Example 1: x² + 3x + 1 = 0', $lesson);
        $this->assertStringNotContainsString('Play this level', $lesson);           // not reached yet
        $this->assertStringContainsString('Play this level', AlgebraUI::learnHtml('/eve', 'alg_coefficient', $this->eve->id));
        $this->assertStringContainsString('no level by that name', AlgebraUI::learnHtml('/eve', 'times_11', $this->eve->id));

        $board = AlgebraUI::boardHtml('/eve', $this->dean->id, SiteUI::leaderboardTabsHtml('/eve', 'algebra'));
        $this->assertStringContainsString('<h1>Algebra Levels</h1>', $board);
        $this->assertStringContainsString('href="/eve/algebra/levels/" aria-current="page">Algebra Levels</a>', $board);
        $this->assertStringContainsString('Eve', $board);
        $one = AlgebraUI::boardHtml('/eve', $this->dean->id, '', 1);
        $this->assertStringContainsString('<h2>Level 1: Plug in</h2>', $one);
        $this->assertStringContainsString('Play this level', $one);
        $this->assertStringNotContainsString('Play this level', AlgebraUI::boardHtml('/eve', $this->dean->id, '', 2));

        $this->assertSame(['page' => 'algebra'], SiteResolver::parseSitePath('algebra/'));
        $this->assertSame(['page' => 'algebra_learn'], SiteResolver::parseSitePath('algebra/learn'));
        $this->assertSame(['page' => 'algebra_levels'], SiteResolver::parseSitePath('algebra/levels/'));
        $this->assertSame(['page' => 'algebra_worksheet'], SiteResolver::parseSitePath('algebra/worksheet'));
        $this->assertNull(SiteResolver::parseSitePath('algebra/history'));
        $this->assertSame('/eve/algebra/?level=3', SiteResolver::algebraUrl('/eve', 3));
        $this->assertTrue(Slugger::isReserved('algebra'));
    }

    public function testEveryLevelHasAWorksheetThatIsARealPdf(): void
    {
        foreach (array_keys(AlgebraSkills::SKILLS) as $key) {
            $pdf = LightningWorksheet::pdf($key, 12, true);
            $this->assertStringStartsWith('%PDF-', $pdf, $key);
            $this->assertGreaterThan(1500, strlen($pdf), $key);
            // Every problem is either a blank to fill in or has a line under it for the answer; none still shows a "?" for the answer.
            foreach (AlgebraSkills::problems($key, 30) as $problem) {
                [$printed, $answerLine] = LightningWorksheet::algebraPrinted($problem['prompt']);
                $this->assertSame(!str_contains($printed, '____'), $answerLine, $problem['prompt']);
                $this->assertDoesNotMatchRegularExpression('/(= |\(x [+−] |→ )\?/u', $printed, $problem['prompt']);
                $this->assertNotSame('', LightningWorksheet::algebraAnswer($problem));
            }
        }
        $this->assertStringStartsWith('%PDF-', LightningWorksheet::pdf('alg_think_number', 100000, false), 'a silly count is brought back within bounds');

        $this->assertSame(['x = ____', false], LightningWorksheet::algebraPrinted('x = ?'));
        $this->assertSame(['(x + ____)(x − ____)', false], LightningWorksheet::algebraPrinted('(x + ?)(x − ?)'));
        $this->assertSame(["x² − 5x + 6 = 0\nLarger solution?", true], LightningWorksheet::algebraPrinted("x² − 5x + 6 = 0\nLarger solution?"));
        $this->assertSame(["x² − 6x = 0\nThe solution that is not 0?", true], LightningWorksheet::algebraPrinted("x² − 6x = 0\nThe solution that is not 0?"));
        $this->assertSame(['3 − 7 =', true], LightningWorksheet::algebraPrinted('3 − 7'));
        $this->assertSame('x = −5', LightningWorksheet::algebraAnswer(['prompt' => "x + 9 = 4\nx = ?", 'typed' => '-5']));
        $this->assertSame('y = 9', LightningWorksheet::algebraAnswer(['prompt' => "y = 2x + 1\nWhen x = 4, y = ?", 'typed' => '9']));
        $this->assertSame('13', LightningWorksheet::algebraAnswer(['prompt' => "If x = 4,\nx + 9 = ?", 'typed' => '13']));
        $this->assertSame('(−3 + √5)/2', LightningWorksheet::algebraAnswer(['prompt' => "x² + 3x + 1 = 0\nLarger solution?", 'typed' => '(-3+sqrt(5))/2']));
        $this->assertSame('−5/4', LightningWorksheet::algebraAnswer(['prompt' => "q\nThe solution that is a fraction?", 'typed' => '-5/4']));

        $form = AlgebraUI::worksheetFormHtml('/eve', 'alg_formula_full');
        $this->assertStringContainsString('<h1>Worksheet: Formula, the full thing</h1>', $form);
        $this->assertStringContainsString('action="/lightning_worksheet_pdf.php"', $form);
        $this->assertStringContainsString('name="skill" value="alg_formula_full"', $form);
        $this->assertStringContainsString('no level by that name', AlgebraUI::worksheetFormHtml('/eve', 'times_11'));
        $this->assertStringContainsString('href="/eve/algebra/worksheet/?skill=alg_abc">Print a worksheet</a>', AlgebraUI::learnHtml('/eve', 'alg_abc', $this->eve->id));
        $this->assertStringNotContainsString('worksheet', AlgebraUI::learnHtml('', 'alg_abc', 0));          // a guest cannot make one
        $this->assertStringNotContainsString('worksheet', AlgebraUI::gameHtml('', 0, 1));
        $this->assertStringContainsString('algebra/worksheet/?skill=alg_plug_in', AlgebraUI::gameHtml('/eve', $this->eve->id, 1));
    }

    public function testAGuestPlaysAnyLevelAndNothingIsSaved(): void
    {
        $this->assertTrue(LightningManagement::guestMayPlay(['alg_formula_full']));
        $this->assertFalse(LightningManagement::guestMayPlay(['alg_formula_full', 'alg_abc']));

        $map = AlgebraUI::gameHtml('', 0);
        $this->assertStringContainsString('without signing in', $map);
        $this->assertStringContainsString('href="/login.php?next=%2Falgebra%2F"', $map);
        $this->assertSame(69, substr_count($map, '>Play</a>'));
        $this->assertStringNotContainsString('Not open yet', $map);
        $this->assertStringContainsString('<h1>Level 69: Formula, the full thing</h1>', AlgebraUI::gameHtml('', 0, 69));
        $this->assertStringContainsString('Play this level', AlgebraUI::learnHtml('', 'alg_formula_full', 0));

        $result = $this->play(null, 'alg_formula_full', 90.0, 2);
        $this->assertSame([100000, 2, false, true], [$result['time_ms'], $result['wrong'], $result['saved'], $result['guest']]);
        $this->assertSame(0, (int)pdo()->query('SELECT COUNT(*) FROM lightning_rounds')->fetchColumn());
        $html = AlgebraUI::resultHtml('', $result, 0);
        $this->assertStringContainsString('1:40.0', $html);
        $this->assertStringContainsString('not saved', $html);
        $this->assertStringContainsString('That was the last level!', $html);
        $this->assertStringNotContainsString('Next level', $html);
        $this->assertStringContainsString('Next level: The discriminant', AlgebraUI::resultHtml('', $this->play(null, 'alg_abc', 30.0), 0));
    }
}
