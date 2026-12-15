<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** The Puzzle Game: its levels and puzzles (PuzzleGameSkills), playing a level (PuzzleGameManagement) and its pages (PuzzleGameUI). */
final class PuzzleGameTest extends TestCase
{
    private const TRIES = 300;

    private UserContext $eve;
    private UserContext $dean;

    protected function setUp(): void
    {
        test_reset_all();
        $_SESSION = ['csrf_token' => 'token'];
        test_seed_admin();
        $this->eve = test_seed_user('eve@example.com', 'Eve');
        $this->dean = test_seed_user('dean@example.com', 'Dean');
        mt_srand(20261209);
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    /** @return array<int,array> TRIES puzzles of a level */
    private function many(string $topic): array
    {
        $puzzles = [];
        for ($i = 0; $i < self::TRIES; $i++) {
            $puzzles[] = PuzzleGameSkills::puzzle('pz_' . $topic);
        }
        return $puzzles;
    }

    public function testThereIsALevelForEveryFourthGradeTopic(): void
    {
        // The fourth-grade puzzle topics (once the topics of the puzzles Claude wrote for each child's site).
        $topics = ['shortcuts', 'divisibility', 'factors', 'remainders', 'fractions', 'decimals', 'distance', 'rates', 'ratios', 'percents', 'work', 'venn',
                   'equations', 'area', 'sequences', 'triangular', 'counting', 'primes', 'measurement', 'averages', 'conversion', 'puzzles', 'cryptarithms'];
        $levels = array_map(static fn(string $key): string => substr($key, strlen(PuzzleGameSkills::PREFIX)), array_values(array_filter(PuzzleGameSkills::levels(), static fn(string $key): bool => !MixedSkillsPuzzles::isSkill($key))));
        $this->assertCount(43, PuzzleGameSkills::levels(), 'and then the twenty multi-skill levels');
        $this->assertSame(array_keys(MixedSkillsPuzzles::SKILLS), array_slice(PuzzleGameSkills::levels(), 23));
        sort($topics);
        $sortedLevels = $levels;
        sort($sortedLevels);
        $this->assertSame($topics, $sortedLevels);
        $this->assertCount(23, $levels);
        $this->assertSame(['counting', 'shortcuts'], array_slice($levels, 12, 2), 'Clever computation (the first level of AMC 8–10, played here too) comes after Counting');
        $this->assertSame(['cryptarithms', 'remainders'], array_slice($levels, 15, 2), 'Cryptarithms is level 16 and Remainders level 17');
        $this->assertSame('puzzles', $levels[22]);

        foreach (PuzzleGameSkills::SKILLS as $key => $skill) {
            $this->assertFalse(LightningSkills::isSkill($key));
            $this->assertFalse(AlgebraSkills::isSkill($key));
            $this->assertNotSame('', $skill['trick']);
            $prompts = [];
            foreach ($this->many(substr($key, 3)) as $puzzle) {
                $this->assertSame($key, $puzzle['skill']);
                $this->assertNotSame('', $puzzle['answer'], $puzzle['prompt']);
                $this->assertSame($puzzle['answer'], PuzzleGameSkills::normalize($puzzle['show']), $puzzle['prompt']);
                $this->assertTrue(PuzzleGameSkills::isRight($puzzle, $puzzle['show']), $puzzle['prompt']);
                $this->assertFalse(PuzzleGameSkills::isRight($puzzle, '987654321'), $puzzle['prompt']);
                $this->assertFalse(PuzzleGameSkills::isRight($puzzle, 'seven'), $puzzle['prompt']);
                $this->assertStringNotContainsString('-', $puzzle['answer'], $puzzle['prompt'] . ': no answer is below zero');
                $prompts[$puzzle['prompt']] = true;
            }
            $this->assertGreaterThanOrEqual(25, count($prompts), "$key has enough different puzzles for a round");
        }
        // Money and fractions are read however they are typed.
        $this->assertSame('4.5', PuzzleGameSkills::normalize('$4.50'));
        $this->assertSame('3/4', PuzzleGameSkills::normalize(' 6/8 '));
        $this->assertSame('14500', PuzzleGameSkills::normalize('14,500'));
        $this->assertSame('', PuzzleGameSkills::normalize('lots'));
        // Words after a number are ignored; words alone, or before it, are still not a number.
        $this->assertSame('5', PuzzleGameSkills::normalize('5 miles'));
        $this->assertSame('12', PuzzleGameSkills::normalize('12cm'));
        $this->assertSame('3/4', PuzzleGameSkills::normalize('6/8 of a cup'));
        $this->assertSame('4.5', PuzzleGameSkills::normalize('$4.50 each.'));
        $this->assertSame('-3', PuzzleGameSkills::normalize('−3 degrees'));
        $this->assertSame('90', PuzzleGameSkills::normalize('90°'));
        $this->assertSame('1500', PuzzleGameSkills::normalize('1,500 mL'));
        $this->assertSame('', PuzzleGameSkills::normalize('about 5'));
        $this->assertSame('', PuzzleGameSkills::normalize('five miles'));
        $this->assertTrue(PuzzleGameSkills::isRight(['prompt' => 'How far?', 'answer' => '5'], '5 miles'));
        $this->assertFalse(PuzzleGameSkills::isRight(['prompt' => 'How far?', 'answer' => '5'], '6 miles'));
    }

    /** Every way of putting digits for the letters of a cryptarithm that makes it true: letter => digit, one array each. */
    private function solutions(string $sum): array
    {
        [$left, $right] = explode(' = ', $sum);
        $times = str_contains($left, '×');
        $terms = explode($times ? ' × ' : ' + ', $left);
        $letters = array_values(array_unique(str_split((string)preg_replace('/[^A-Z]/', '', $sum))));
        $leading = [];
        foreach (array_merge($terms, [$right]) as $word) {
            if (strlen($word) > 1 && ctype_alpha($word[0])) {
                $leading[$word[0]] = true;
            }
        }
        $found = [];
        $assign = function (int $at, array $map, int $used) use (&$assign, &$found, $letters, $leading, $terms, $right, $times): void {
            if ($at === count($letters)) {
                $values = array_map(static fn(string $word): int => (int)strtr($word, $map), $terms);
                if (($times ? array_product($values) : array_sum($values)) === (int)strtr($right, $map)) {
                    $found[] = $map;
                }
                return;
            }
            for ($d = isset($leading[$letters[$at]]) ? 1 : 0; $d <= 9; $d++) {
                if (($used >> $d) & 1) {
                    continue;
                }
                $assign($at + 1, $map + [$letters[$at] => (string)$d], $used | (1 << $d));
            }
        };
        $assign(0, [], 0);
        return $found;
    }

    public function testEveryCryptarithmInTheBankHasOnlyTheAnswerGiven(): void
    {
        $this->assertGreaterThanOrEqual(30, count(PuzzleGameSkills::CRYPTARITHMS));
        $seen = [];
        foreach (PuzzleGameSkills::CRYPTARITHMS as [$sum, $letter, $digit]) {
            $this->assertArrayNotHasKey($sum, $seen, "$sum is in the bank twice");
            $seen[$sum] = true;
            $solutions = $this->solutions($sum);
            $this->assertNotSame([], $solutions, "$sum can be solved");
            $this->assertSame([(string)$digit], array_values(array_unique(array_column($solutions, $letter))), "$sum: $letter");
        }
        // The puzzles bank: no puzzle twice, every answer a whole number that is not negative.
        $prompts = array_column(PuzzleGameSkills::LOGIC_BANK, 0);
        $this->assertGreaterThanOrEqual(30, count($prompts));
        $this->assertSame(count($prompts), count(array_unique($prompts)));
        foreach (PuzzleGameSkills::LOGIC_BANK as [$prompt, $answer]) {
            $this->assertIsInt($answer);
            $this->assertGreaterThanOrEqual(0, $answer, $prompt);
            $this->assertStringEndsWith('?', $prompt);
        }
    }

    public function testThePuzzlesMadeByPatternAreSolvedByTheirAnswers(): void
    {
        $checked = [];
        $check = function (string $topic, string $pattern, callable $expected) use (&$checked): void {
            foreach ($this->many($topic) as $puzzle) {
                if (preg_match($pattern, $puzzle['prompt'], $m) === 1) {
                    $numbers = array_map(static fn(string $s): int => (int)str_replace(',', '', $s), array_slice($m, 1));
                    $this->assertSame((string)$expected(...$numbers), $puzzle['answer'], $puzzle['prompt']);
                    $checked[$topic . $pattern] = true;
                }
            }
            $this->assertArrayHasKey($topic . $pattern, $checked, "no $topic puzzle matched $pattern");
        };
        $gcd = static function (int $a, int $b) use (&$gcd): int {
            return $b === 0 ? $a : $gcd($b, $a % $b);
        };
        $lcm = static fn(int $a, int $b): int => intdiv($a * $b, $gcd($a, $b));

        $check('venn', '/^In a group of (\d+) kids, (\d+) .+, (\d+) .+ and (\d+) do both\. How many do neither\?$/', fn($t, $a, $b, $both) => $t - ($a + $b - $both));
        $check('venn', '/^In a group of (\d+) kids, (\d+) .+ and (\d+) .+\. (\d+) do neither\. How many do both\?$/', fn($t, $a, $b, $n) => $a + $b - ($t - $n));
        $check('venn', '/^(\d+) kids .+ and (\d+) kids .+\. (\d+) of them do both\. How many .+ but not the other\?$/', fn($a, $b, $both) => $a - $both);
        $check('venn', '/^(\d+) kids .+, (\d+) kids .+, (\d+) do both, and (\d+) do neither\. How many kids/', fn($a, $b, $both, $n) => $a + $b - $both + $n);
        $check('venn', '/^In a group of (\d+) kids, (\d+) .+, (\d+) .+ and (\d+) do both\. How many do exactly one/', fn($t, $a, $b, $both) => $a + $b - 2 * $both);

        // Percents and ratios: each worked out with a division that must come out whole.
        $exact = function (int $top, int $bottom): int {
            $this->assertSame(0, $top % $bottom, "$top / $bottom is not whole");
            return intdiv($top, $bottom);
        };
        $check('percents', '/^What is (\d+)% of (\d+)\?$/', fn($p, $n) => $exact($p * $n, 100));
        $check('percents', '/costs \$(\d+) is on sale for (\d+)% off/', fn($price, $p) => $exact($price * (100 - $p), 100));
        $check('percents', '/got (\d+) of the (\d+) questions/', fn($right, $all) => $exact(100 * $right, $all));
        $check('percents', '/^(\d+)% of a number is (\d+)\./', fn($p, $part) => $exact(100 * $part, $p));
        $check('percents', '/had (\d+) members\. This year it has (\d+)% more/', fn($n, $p) => $exact($n * (100 + $p), 100));
        $check('ratios', '/ratio (\d+) : (\d+)\. There are (\d+) marbles in all\. How many are red/', fn($a, $b, $all) => $a * $exact($all, $a + $b));
        $check('ratios', '/ratio (\d+) : (\d+)\. There are (\d+) marbles in all\. How many are blue/', fn($a, $b, $all) => $b * $exact($all, $a + $b));
        $check('ratios', '/(\d+) cats for every (\d+) dogs\. There are (\d+) cats/', fn($a, $b, $cats) => $b * $exact($cats, $a));
        $check('ratios', '/^The ratio (\d+) : (\d+) in simplest form is (\d+) : what/', function ($x, $y, $a) use ($exact, $gcd) {
            $this->assertSame($a, intdiv($x, $gcd($x, $y)), 'the first number given is the simplest');
            return $exact($y, $gcd($x, $y));
        });
        $check('ratios', '/is (\d+) : (\d+)\. There are (\d+) more boys than girls/', fn($boys, $girls, $more) => ($boys + $girls) * $exact($more, $boys - $girls));
        $check('ratios', '/(\d+) cups of blue for every (\d+) cups of yellow\. .+ make (\d+) cups/', fn($a, $b, $all) => $a * $exact($all, $a + $b));

        $check('work', '/in (\d+) hours\. \w+ can do it in (\d+) hours\. Working together/', function ($x, $y) {
            $this->assertSame(0, ($x * $y) % ($x + $y));
            return intdiv($x * $y, $x + $y);
        });
        $check('work', '/^Working together, .+ in (\d+) hours\. Alone, \w+ takes (\d+) hours\./', function ($t, $x) {
            $this->assertSame(0, ($t * $x) % ($x - $t));
            return intdiv($t * $x, $x - $t);
        });
        $check('work', '/fills a tub in (\d+) minutes\. .+ drains in (\d+) minutes\./', function ($f, $d) {
            $this->assertSame(0, ($f * $d) % ($d - $f));
            return intdiv($f * $d, $d - $f);
        });
        $check('work', '/^(\d+) painters paint a wall in (\d+) hours\. .+ do (\d+) painters take\?$/', function ($w, $h, $more) {
            $this->assertSame(0, ($w * $h) % $more);
            return intdiv($w * $h, $more);
        });

        $check('triangular', '/^At a party, (\d+) people/', fn($n) => intdiv($n * ($n - 1), 2));
        $check('triangular', '/The stack has (\d+) rows/', fn($n) => array_sum(range(1, $n)));
        $check('triangular', '/from (\d+) to (\d+)\?$/', fn($a, $b) => array_sum(range($a, $b)));
        $check('triangular', '/n = (\d+)\. What is n\?$/', function ($total) {
            for ($n = 1; array_sum(range(1, $n)) < $total; $n++);
            $this->assertSame($total, array_sum(range(1, $n)));
            return $n;
        });

        $check('sequences', '/^(\d+), (\d+), .+ What is the (\d+)th number/u', fn($a, $b, $n) => $a + ($n - 1) * ($b - $a));
        $check('sequences', '/^(\d+), (\d+), .+ The number (\d+) is in this pattern/u', function ($a, $b, $v) {
            $this->assertSame(0, ($v - $a) % ($b - $a));
            return intdiv($v - $a, $b - $a) + 1;
        });
        $check('sequences', '/^(\d+), (\d+), .+ sum of the first (\d+) numbers/u', fn($a, $b, $n) => array_sum(range($a, $a + ($n - 1) * ($b - $a), $b - $a)));
        $check('sequences', '/has (\d+) seats in its first row, and each row has (\d+) more .+ in row (\d+)\?$/', fn($a, $d, $n) => $a + ($n - 1) * $d);

        // How many three-digit numbers: from the first that is at least 100 to the last that is at most 999, by division.
        $check('sequences', '/^In the sequence (\d+), (\d+), (\d+), and so on, each number is (\d+) more .+ The last number in the list is ([\d,]+)\. How many three-digit numbers/', function ($a, $b, $c, $d, $last) {
            $last = (int)str_replace(',', '', (string)$last);
            $this->assertSame([$d, $d], [$b - $a, $c - $b]);
            $this->assertSame(0, ($last - $a) % $d, 'the last number is in the list');
            $this->assertGreaterThan(999, $last);
            $firstThree = $a + $d * (int)ceil((100 - $a) / $d);
            $lastThree = $a + $d * intdiv(999 - $a, $d);
            return intdiv($lastThree - $firstThree, $d) + 1;
        });
        $check('sequences', '/^The list (\d+), (\d+), (\d+), …, (\d+) goes up by (\d+) each time\. How many numbers are in the list\?$/u', function ($a, $b, $c, $last, $d) {
            $this->assertSame([$d, $d], [$b - $a, $c - $b]);
            return count(range($a, $last, $d));
        });
        // Arithmetic sequences is six right answers, so that a round has each of its six kinds of problem once.
        $this->assertSame(6, PuzzleGameSkills::goalFor('pz_sequences'));
        $this->assertSame(5, PuzzleGameSkills::goalFor('pz_counting'));
        $seen = [];
        $shapes = [];
        for ($i = 0; $i < 6; $i++) {
            $prompt = PuzzleGameSkills::unseenPuzzle('pz_sequences', $seen)['prompt'];
            $shapes[PuzzleGameSkills::shapeOf($prompt)] = $prompt;
        }
        $this->assertCount(6, $shapes, 'a round of Arithmetic sequences has six different kinds of problem');
        $this->assertCount(1, array_filter($shapes, static fn(string $prompt): bool => str_contains($prompt, 'three-digit numbers')));

        $check('factors', '/packs of (\d+) and buns in packs of (\d+)/', $lcm);
        $check('factors', '/every (\d+) minutes and another every (\d+) minutes/', $lcm);
        $check('factors', '/has (\d+) pencils and (\d+) erasers/', $gcd);
        $check('factors', '/^How many factors does (\d+) have/', fn($n) => count(array_filter(range(1, $n), fn($d) => $n % $d === 0)));
        $check('factors', '/^How many multiples of (\d+) are there from 1 to (\d+)\?$/', fn($k, $top) => count(array_filter(range(1, $top), fn($n) => $n % $k === 0)));

        $check('primes', '/^What is the largest prime factor of (\d+)\?$/', function ($n) {
            $this->assertFalse(PuzzleGameSkills::isPrime($n));
            return max(array_filter(range(2, $n), fn($d) => $n % $d === 0 && PuzzleGameSkills::isPrime($d)));
        });
        $check('primes', '/sum of all the prime numbers between (\d+) and (\d+)\?$/', fn($a, $b) => array_sum(array_filter(range($a + 1, $b - 1), [PuzzleGameSkills::class, 'isPrime'])));
        $check('primes', '/^How many prime numbers are there between (\d+) and (\d+)\?$/', fn($a, $b) => count(array_filter(range($a + 1, $b - 1), [PuzzleGameSkills::class, 'isPrime'])));
        $check('primes', '/smallest prime number greater than (\d+)\?$/', fn($n) => min(array_filter(range($n + 1, $n + 30), [PuzzleGameSkills::class, 'isPrime'])));
        $this->assertSame([2, 3, 5, 7, 11, 13], array_values(array_filter(range(-3, 16), [PuzzleGameSkills::class, 'isPrime'])));

        $check('remainders', '/shares (\d+) stickers equally among (\d+) friends/', fn($n, $k) => $n % $k);
        $check('remainders', '/greater than (\d+) that leaves a remainder of (\d+) when it is divided by (\d+) and also when it is divided by (\d+)\?$/', function ($above, $r, $x, $y) {
            for ($n = $above + 1; $n % $x !== $r || $n % $y !== $r; $n++);
            return $n;
        });
        $check('remainders', '/^It is (\d+) o\'clock now\. What hour will the clock show (\d+) hours from now\?$/', fn($now, $h) => (($now + $h - 1) % 12) + 1);
        $check('remainders', '/divided by (\d+)\. The answer is (\d+) with a remainder of (\d+)\./', fn($k, $q, $r) => $k * $q + $r);
        $check('remainders', '/^(\d+) children .+ hold (\d+) children each/', fn($n, $per) => (int)ceil($n / $per));

        $check('equations', '/multiplies it by (\d+) and adds (\d+)\. The answer is (\d+)\./', fn($t, $p, $v) => intdiv($v - $p, $t));
        $check('equations', '/have (\d+) heads and (\d+) legs\. How many cows/', fn($heads, $legs) => intdiv($legs - 2 * $heads, 2));
        $check('equations', '/have (\d+) heads and (\d+) legs\. How many chickens/', fn($heads, $legs) => $heads - intdiv($legs - 2 * $heads, 2));
        $check('equations', '/charges \$(\d+) to start and \$(\d+) for every mile\. A ride cost \$(\d+)\./', fn($flat, $per, $cost) => intdiv($cost - $flat, $per));

        $check('area', '/perimeter of (\d+) cm and is (\d+) cm long/', fn($p, $l) => $l * (intdiv($p, 2) - $l));
        $check('area', '/is (\d+) m by (\d+) m, but a (\d+) m by (\d+) m rectangle is cut out/', fn($l, $w, $a, $b) => $l * $w - $a * $b);
        $check('area', '/garden is (\d+) m by (\d+) m\. A path (\d+) m wide/', fn($l, $w, $p) => ($l + 2 * $p) * ($w + 2 * $p) - $l * $w);

        $check('distance', '/start (\d+) miles apart .+ at (\d+) miles per hour and \w+ at (\d+) miles per hour/', fn($gap, $a, $b) => intdiv($gap, $a + $b));
        $check('distance', '/walks at (\d+) miles per hour\. \w+ sets off from the same place (\d+) hours? later, jogging at (\d+) miles/', function ($slow, $head, $fast) {
            $this->assertSame(0, ($slow * $head) % ($fast - $slow));
            return intdiv($slow * $head, $fast - $slow);
        });

        $check('counting', '/^How many (\d+)-digit numbers can be made from the digits (?:\d, )+(\d) if no digit is used twice\?$/', fn($k, $n) => (int)array_product(range($n - $k + 1, $n)));
        $check('counting', '/^In how many different orders can (\d+) friends stand in a line\?$/', fn($n) => (int)array_product(range(1, $n)));

        // A missing digit: the answer makes the number divisible, and is the only, the largest or the smallest digit that does.
        $seen = [];
        foreach ($this->many('divisibility') as $puzzle) {
            if (preg_match('/([\d_]+) (?:is )?divisible by (\d)/', $puzzle['prompt'], $m) !== 1) {
                $this->assertSame(1, preg_match('/^How many of these numbers are divisible by (\d)\?  (.+)$/', $puzzle['prompt'], $m), $puzzle['prompt']);
                $this->assertSame((string)count(array_filter(explode(', ', $m[2]), fn($n) => (int)$n % (int)$m[1] === 0)), $puzzle['answer']);
                continue;
            }
            $works = array_values(array_filter(range(0, 9), fn(int $d): bool => (int)str_replace('_', (string)$d, $m[1]) % (int)$m[2] === 0
                && !($d === 0 && $m[1][0] === '_')));
            $kind = str_contains($puzzle['prompt'], 'largest') ? 'largest' : (str_contains($puzzle['prompt'], 'smallest') ? 'smallest' : 'only');
            $seen[$kind] = true;
            if ($kind === 'only') {
                $this->assertSame([(int)$puzzle['answer']], $works, $puzzle['prompt']);
            } else {
                $this->assertGreaterThan(1, count($works), $puzzle['prompt']);
                $this->assertSame($kind === 'largest' ? max($works) : min($works), (int)$puzzle['answer'], $puzzle['prompt']);
            }
        }
        $this->assertCount(3, $seen);
    }

    /** A wrong answer for the puzzle now showing. */
    private const WRONG = '987654321';

    /** The right answer to the puzzle now showing in $store, as someone would type it. */
    private function rightAnswer(array $store): string
    {
        return (string)$store['puzzle_game_round']['puzzle']['show'];
    }

    public function testALevelIsFiveRightAnswersWithThreeTriesAtEachPuzzleAndAMinuteForEveryWrongOne(): void
    {
        $levels = PuzzleGameSkills::levels();
        $store = [];
        $round = PuzzleGameManagement::start($this->eve, $levels[0], $store, 1000.0);
        $this->assertSame(['token', 'skill', 'prompt', 'tries', 'right', 'goal'], array_keys($round));
        $this->assertSame([0, 5, 3], [$round['right'], $round['goal'], $round['tries']]);
        $first = $round['prompt'];

        // Something that is not a number costs nothing.
        $this->assertSame(['status' => 'unread', 'right' => 0, 'wrong' => 0, 'penalty_ms' => 0], PuzzleGameManagement::answer($this->eve, $round['token'], 'no idea', $store, 1005.0));

        // Two wrong answers: the same puzzle, fewer tries, and never the answer. The first costs 20 seconds, the next a minute.
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], self::WRONG, $store, 1010.0);
        $this->assertSame(['status' => 'wrong', 'tries_left' => 2, 'added_ms' => 20000, 'right' => 0, 'wrong' => 1, 'penalty_ms' => 20000], $reply);
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], self::WRONG, $store, 1020.0);
        $this->assertSame(['status' => 'wrong', 'tries_left' => 1, 'added_ms' => 60000, 'right' => 0, 'wrong' => 2, 'penalty_ms' => 80000], $reply);
        $this->assertSame($first, $store['puzzle_game_round']['puzzle']['prompt']);

        // The third: the answer is shown, and another puzzle takes its place. Nothing has been solved.
        $shown = $this->rightAnswer($store);
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], self::WRONG, $store, 1030.0);
        $this->assertSame(['status', 'answer', 'added_ms', 'prompt', 'tries', 'right', 'wrong', 'penalty_ms'], array_keys($reply));
        $this->assertSame(['out', $shown, 0, 3, 60000, 140000], [$reply['status'], $reply['answer'], $reply['right'], $reply['wrong'], $reply['added_ms'], $reply['penalty_ms']]);
        $this->assertNotSame($first, $reply['prompt']);
        $this->assertSame($reply['prompt'], $store['puzzle_game_round']['puzzle']['prompt']);

        // Right on the second try at the next one: the try count starts again for each puzzle.
        PuzzleGameManagement::answer($this->eve, $round['token'], self::WRONG, $store, 1040.0);
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], $this->rightAnswer($store), $store, 1050.0);
        $this->assertSame(['status', 'prompt', 'tries', 'right', 'wrong', 'penalty_ms'], array_keys($reply));
        // (the first miss at the new puzzle is 20 seconds again)
        $this->assertSame(['right', 1, 4, 160000], [$reply['status'], $reply['right'], $reply['wrong'], $reply['penalty_ms']]);
        $this->assertSame(2, PuzzleGameManagement::answer($this->eve, $round['token'], self::WRONG, $store, 1055.0)['tries_left']);

        // Somebody else, or a made-up token, cannot answer it.
        foreach ([[$this->dean, $round['token']], [null, $round['token']], [$this->eve, 'nope']] as [$who, $token]) {
            try {
                PuzzleGameManagement::answer($who, $token, $this->rightAnswer($store), $store, 1056.0);
                $this->fail('that was not their round');
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('not under way', $e->getMessage());
            }
        }

        // Four more right answers finish it: five solved in all, five wrong answers (three first misses at 20 seconds, two
        // more at a minute), 100 seconds on the clock.
        for ($i = 2; $i <= 4; $i++) {
            $this->assertSame($i, PuzzleGameManagement::answer($this->eve, $round['token'], $this->rightAnswer($store), $store, 1060.0)['right']);
        }
        $reply = PuzzleGameManagement::answer($this->eve, $round['token'], $this->rightAnswer($store), $store, 1100.0);
        $this->assertSame('done', $reply['status']);
        $result = $reply['result'];
        $this->assertSame([$levels[0], 100000 + 3 * 20000 + 2 * 60000, 100000, 5, 180000, true, true, 1], [
            $result['skills'], $result['time_ms'], $result['elapsed_ms'], $result['wrong'], $result['penalty_ms'], $result['saved'], $result['is_best'], $result['place'],
        ]);
        $this->assertArrayNotHasKey('puzzle_game_round', $store);
        $row = pdo()->query('SELECT skills, skill_count, is_all, time_ms, wrong_count FROM lightning_rounds')->fetch();
        $this->assertSame([$levels[0], 1, 0, 280000, 5], [$row['skills'], (int)$row['skill_count'], (int)$row['is_all'], (int)$row['time_ms'], (int)$row['wrong_count']]);
        $this->assertSame(['pzgame_first'], array_column($result['trophies'], 'key'));

        // A puzzle is not handed out twice in a round.
        $store = [];
        $round = PuzzleGameManagement::start($this->eve, 'pz_measurement', $store, 1000.0);
        $prompts = [$round['prompt']];
        for ($i = 0; $i < 4; $i++) {
            $prompts[] = PuzzleGameManagement::answer($this->eve, $round['token'], $this->rightAnswer($store), $store, 1010.0)['prompt'];
        }
        $this->assertCount(5, array_unique($prompts));
        // ...and a level finished too fast to be true is not counted.
        $this->expectExceptionMessage('too fast');
        PuzzleGameManagement::answer($this->eve, $round['token'], $this->rightAnswer($store), $store, 1001.0);
    }

    /** Play a whole level with no wrong answers, taking $seconds. Returns the result. */
    private function play(?UserContext $who, string $skill, float $seconds): array
    {
        $store = [];
        $round = PuzzleGameManagement::start($who, $skill, $store, 1000.0);
        for ($i = 1; ; $i++) {
            $reply = PuzzleGameManagement::answer($who, $round['token'], $this->rightAnswer($store), $store, 1000.0 + $seconds);
            if ($reply['status'] === 'done') {
                $this->assertSame(PuzzleGameSkills::ROUND_GOAL, $i);
                return $reply['result'];
            }
        }
    }

    public function testLevelsOpenInOrderAndTheGameKeepsItsOwnProgressBoardsAndTrophies(): void
    {
        $levels = PuzzleGameSkills::levels();
        $store = [];
        try {
            PuzzleGameManagement::start($this->eve, $levels[1], $store, 1000.0);
            $this->fail('level 2 was not open');
        } catch (InvalidArgumentException $e) {
            $this->assertSame('That level is not open yet.', $e->getMessage());
        }
        try {
            PuzzleGameManagement::start($this->eve, 'times_11', $store, 1000.0);
            $this->fail('not a level');
        } catch (InvalidArgumentException $e) {
        }

        $result = $this->play($this->eve, $levels[0], 200.0);
        $this->assertSame([200000, 0], [$result['time_ms'], $result['wrong']]);
        $won = array_column($result['trophies'], 'key');
        sort($won);
        $this->assertSame(['pzgame_clean', 'pzgame_first'], $won);

        $progress = LightningManagement::puzzleGameProgress($this->eve->id);
        $this->assertSame([2, 1, 43], [$progress['current'], $progress['done'], count($progress['levels'])]);
        $this->assertSame([true, true, false], [$progress['levels'][0]['open'], $progress['levels'][1]['open'], $progress['levels'][2]['open']]);

        // Neither lightning nor algebra counts these rounds.
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([0, 0, 0, 1, 43, 1], [
            $counts['lightning_rounds'], $counts['game_levels'], $counts['algebra_levels'],
            $counts['pzgame_levels'], $counts['pzgame_levels_of'], $counts['pzgame_clean_levels'],
        ]);
        $this->assertSame(1, LightningManagement::gameProgress($this->eve->id)['current']);
        $this->assertSame(1, LightningManagement::algebraProgress($this->eve->id)['current']);

        $this->play($this->dean, $levels[0], 150.0);
        $this->assertSame(['Dean', 'Eve'], array_column(LightningManagement::board($levels[0]), 'first_name'));
        $this->assertStringContainsString('Puzzle Game level 1: Measurement', LightningUI::historyHtml('', (array)UserManagement::findById($this->eve->id), $this->eve->id));

        // A guest plays any level, and nothing is saved.
        $before = (int)pdo()->query('SELECT COUNT(*) FROM lightning_rounds')->fetchColumn();
        $guest = $this->play(null, 'pz_mix_20', 90.0);
        $this->assertSame([90000, false, true], [$guest['time_ms'], $guest['saved'], $guest['guest']]);
        $this->assertSame($before, (int)pdo()->query('SELECT COUNT(*) FROM lightning_rounds')->fetchColumn());
        $html = PuzzleGameUI::resultHtml('', $guest, 0);
        $this->assertStringContainsString('1:30.0', $html);
        $this->assertStringContainsString('not saved', $html);
        $this->assertStringContainsString('That was the last level!', $html);
    }

    public function testThePagesShowLevelsAndTimesAndNeverAnAnswer(): void
    {
        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<h1>Puzzle Game</h1>', $map);
        $this->assertStringContainsString('Level 1 of 43', $map);
        $this->assertStringContainsString('href="/eve/puzzle-game/?level=1">Start</a>', $map);
        $this->assertStringContainsString('The first wrong answer at a puzzle adds 20 seconds, and each one after it 1 minute.', $map);
        $this->assertSame(42, substr_count($map, 'Not open yet'));
        foreach (['One skill at a time', 'Multi-skill problems: Easy', 'Multi-skill problems: Medium', 'Multi-skill problems: Hard'] as $heading) {
            $this->assertStringContainsString('<h2>' . $heading . '</h2>', $map);
        }
        $this->assertStringContainsString('It opens when you have finished level 1', PuzzleGameUI::gameHtml('/eve', $this->eve->id, 5));
        $this->assertStringContainsString('There is no level 44', PuzzleGameUI::gameHtml('/eve', $this->eve->id, 44));

        $level = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 1);
        $this->assertStringContainsString('<h1>Level 1: Measurement</h1>', $level);
        $this->assertStringContainsString('data-puzzle-game', $level);
        $this->assertStringContainsString('data-skill="pz_measurement"', $level);
        $this->assertStringContainsString('data-penalty="60"', $level);
        $this->assertStringContainsString('/puzzlegame.js', $level);

        $result = $this->play($this->eve, 'pz_measurement', 200.0);
        $html = PuzzleGameUI::resultHtml('/eve', $result, $this->eve->id);
        $this->assertStringContainsString('3:20.0', $html);
        $this->assertStringContainsString('No wrong answers!', $html);
        $this->assertStringContainsString('Level 1 complete!', $html);
        $this->assertStringContainsString('href="/eve/puzzle-game/?level=2">Next level: Decimals</a>', $html);
        $this->assertStringContainsString('3 wrong answers: +1 minute 40 seconds.', PuzzleGameUI::resultHtml('/eve', ['wrong' => 3, 'time_ms' => 300000, 'penalty_ms' => 100000] + $result, $this->eve->id));
        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<b>3:20.0</b>', $map);
        $this->assertStringContainsString('>Play again</a>', $map);

        $board = PuzzleGameUI::boardHtml('/eve', $this->dean->id, SiteUI::leaderboardTabsHtml('/eve', 'puzzle_game'));
        $this->assertStringContainsString('<h1>Puzzle Levels</h1>', $board);
        $this->assertStringContainsString('href="/eve/puzzle-game/levels/" aria-current="page">Puzzle Levels</a>', $board);
        $this->assertStringContainsString('Eve', $board);
        $this->assertStringContainsString('<h2>Level 1: Measurement</h2>', PuzzleGameUI::boardHtml('/eve', $this->dean->id, '', 1));

        $guestMap = PuzzleGameUI::gameHtml('', 0);
        $this->assertStringContainsString('without signing in', $guestMap);
        $this->assertSame(43, substr_count($guestMap, '>Play</a>'));
        $this->assertStringContainsString('<h1>Level 23: Puzzles</h1>', PuzzleGameUI::gameHtml('', 0, 23));

        $this->assertSame(['page' => 'puzzle_game'], SiteResolver::parseSitePath('puzzle-game/'));
        $this->assertSame(['page' => 'puzzle_game_levels'], SiteResolver::parseSitePath('puzzle-game/levels'));
        $this->assertSame(['page' => 'puzzle_game_learn'], SiteResolver::parseSitePath('puzzle-game/learn'));
        $this->assertNull(SiteResolver::parseSitePath('puzzle-game/worksheet'));
        $this->assertSame('/eve/puzzle-game/?level=3', SiteResolver::puzzleGameUrl('/eve', 3));
        $this->assertTrue(Slugger::isReserved('puzzle-game'));
    }

    public function testCleverComputationIsOneLevelInBothSets(): void
    {
        // The level is in the 4th–6th Grade Puzzles as pz_shortcuts and in AMC 8–10 as amc_compute.
        $this->assertSame(['pz_shortcuts', 'amc_compute'], PuzzleGameSkills::sameLevelAs('pz_shortcuts'));
        $this->assertSame(['amc_compute', 'pz_shortcuts'], PuzzleGameSkills::sameLevelAs('amc_compute'));
        $this->assertSame(['pz_area'], PuzzleGameSkills::sameLevelAs('pz_area'));
        $level = static function (array $progress, string $skill): array {
            return array_values(array_filter($progress['levels'], static fn(array $l): bool => $l['skill'] === $skill))[0];
        };
        $this->assertFalse($level(LightningManagement::puzzleGameProgress($this->eve->id, 'g4'), 'pz_shortcuts')['done']);
        $this->assertFalse($level(LightningManagement::puzzleGameProgress($this->eve->id, 'amc'), 'amc_compute')['done']);

        // Finished in the 4th–6th grade set: finished in AMC 8–10 too, with the same time.
        LightningManagement::recordRound($this->eve, 'pz_shortcuts', 90000, 1);
        $amc = $level(LightningManagement::puzzleGameProgress($this->eve->id, 'amc'), 'amc_compute');
        $this->assertSame([true, 1, 90000], [$amc['done'], $amc['rounds'], $amc['best_ms']]);
        $this->assertSame(2, LightningManagement::puzzleGameProgress($this->eve->id, 'amc')['current'], 'so AMC 8–10 goes on from its second level');
        $counts = LightningManagement::puzzleGameTrophyCounts($this->eve->id);
        $this->assertSame([1, 1], [$counts['pzgame_levels'], $counts['amc_levels']]);

        // And the other way round; the better of the two times is the best in both.
        LightningManagement::recordRound($this->dean, 'amc_compute', 70000, 0);
        $g4 = $level(LightningManagement::puzzleGameProgress($this->dean->id, 'g4'), 'pz_shortcuts');
        $this->assertSame([true, 70000], [$g4['done'], $g4['best_ms']]);
        LightningManagement::recordRound($this->dean, 'pz_shortcuts', 60000, 0);
        $this->assertSame(60000, $level(LightningManagement::puzzleGameProgress($this->dean->id, 'amc'), 'amc_compute')['best_ms']);
        $this->assertSame(2, $level(LightningManagement::puzzleGameProgress($this->dean->id, 'g4'), 'pz_shortcuts')['rounds']);
    }
}
