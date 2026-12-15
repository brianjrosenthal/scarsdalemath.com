<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * The Pre-AMC8 Puzzles ('g6', SixthGradePuzzles): the bridge between the
 * 4th–6th Grade Puzzles and AMC 8–10. Every problem made by pattern is
 * worked out again here from its words (and its chart) by counting things
 * one at a time, not by the formula the generator used; who is offered the
 * set is checked too.
 */
final class SixthGradePuzzlesTest extends TestCase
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
        pdo()->prepare('UPDATE users SET grade = 6 WHERE id = ?')->execute([$this->eve->id]);
        mt_srand(20261212);
        PuzzleGameSkills::useRandom(static fn(int $min, int $max): int => mt_rand($min, $max));
    }

    protected function tearDown(): void
    {
        PuzzleGameSkills::useRandom(null);
    }

    /** Every whole number in a piece of text. @return int[] */
    private function numbers(string $text): array
    {
        preg_match_all('/\d+/', $text, $m);
        return array_map('intval', $m[0]);
    }

    /** The things in a chart marked data-g6="$name", each as its attributes. */
    private function drawn(string $svg, string $name): array
    {
        $doc = new DOMDocument();
        $this->assertTrue($doc->loadXML($svg));
        $found = [];
        foreach ((new DOMXPath($doc))->query('//*[@data-g6="' . $name . '"]') as $node) {
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                $attributes[str_replace('data-', '', $attribute->name)] = $attribute->value;
            }
            $found[] = $attributes;
        }
        return $found;
    }

    /** "favourable out of possible" as the game keeps a fraction. */
    private function chance(int $good, int $all): string
    {
        return LightningSkills::normalizeNumber($good . '/' . $all);
    }

    /** Every order $items can stand in. @return array<int,array> */
    private function orders(array $items): array
    {
        if (count($items) <= 1) {
            return [$items];
        }
        $all = [];
        foreach ($items as $i => $first) {
            $rest = $items;
            unset($rest[$i]);
            foreach ($this->orders(array_values($rest)) as $order) {
                $all[] = [$first, ...$order];
            }
        }
        return $all;
    }

    /** The cubes of a block $l by $w by $h, each with how many of its faces are on the outside. @return int[] */
    private function outsideFaces(int $l, int $w, int $h): array
    {
        $faces = [];
        for ($x = 0; $x < $l; $x++) {
            for ($y = 0; $y < $w; $y++) {
                for ($z = 0; $z < $h; $z++) {
                    $faces[] = (int)($x === 0) + (int)($x === $l - 1) + (int)($y === 0) + (int)($y === $w - 1) + (int)($z === 0) + (int)($z === $h - 1);
                }
            }
        }
        return $faces;
    }

    /** The answer to a problem of a level made by pattern, counted out from its words and its chart. */
    private function workedOut(array $p): string
    {
        $q = $p['prompt'];
        $n = $this->numbers($q);
        $count = static fn(int $from, int $to, callable $test): int => count(array_filter(range($from, $to), $test));

        // ---- probability ----
        if (preg_match('/A bag holds (\d+) red, (\d+) blue and (\d+) green marbles.+that it is (NOT )?(\w+)\?/', $q, $m) === 1) {
            $bag = array_merge(array_fill(0, (int)$m[1], 'red'), array_fill(0, (int)$m[2], 'blue'), array_fill(0, (int)$m[3], 'green'));
            return $this->chance(count(array_filter($bag, static fn(string $c): bool => ($c === $m[5]) === ($m[4] === ''))), count($bag));
        }
        if (str_starts_with($q, 'Two dice are rolled. What is the probability')) {
            $good = 0;
            for ($a = 1; $a <= 6; $a++) {
                for ($b = 1; $b <= 6; $b++) {
                    $good += (int)($a + $b === $n[0]);
                }
            }
            return $this->chance($good, 36);
        }
        if (str_starts_with($q, 'Cards numbered')) {
            return $this->chance($count(1, $n[1], static fn(int $c): bool => $c % $n[2] === 0), $n[1]);
        }
        if (preg_match('/^(Two|Three|Four) coins are flipped.+exactly (\d+) heads?\?/', $q, $m) === 1) {
            $coins = ['Two' => 2, 'Three' => 3, 'Four' => 4][$m[1]];
            return $this->chance($count(0, 2 ** $coins - 1, static fn(int $flips): bool => substr_count(decbin($flips), '1') === (int)$m[2]), 2 ** $coins);
        }

        // ---- angles ----
        if (str_starts_with($q, 'Two angles of a triangle are')) {
            return (string)(180 - $n[0] - $n[1]);
        }
        if (str_contains($q, 'top angle of')) {
            $this->assertSame(0, (180 - $n[0]) % 2);
            return (string)intdiv(180 - $n[0], 2);
        }
        if (str_starts_with($q, 'The two equal angles')) {
            return (string)(180 - $n[0] - $n[0]);
        }
        if (str_contains($q, 'along a straight line')) {
            return (string)(180 - $n[0] - $n[1]);
        }
        if (str_contains($q, 'all the way around a point')) {
            return (string)(360 - $n[0] - $n[1] - $n[2]);
        }
        if (str_contains($q, 'add up to?') && str_contains($q, 'polygon')) {
            // Cut it into triangles from one corner: one for each side but the two that meet there.
            return (string)(180 * count(range(1, $n[0] - 2)));
        }
        if (str_starts_with($q, 'A regular polygon')) {
            // Walking around it you turn 360° in all, the same at each corner; the inside angle is what is left of a straight line.
            $this->assertSame(0, 360 % $n[0]);
            return (string)(180 - intdiv(360, $n[0]));
        }
        if (str_contains($q, 'carried on past the third corner')) {
            $this->assertStringContainsString('<svg', $p['figure']);
            return (string)(180 - (180 - $n[0] - $n[1]));
        }

        // ---- solid shapes ----
        if (str_contains($q, 'What is its volume')) {
            return (string)count($this->outsideFaces($n[0], $n[1], $n[2]));
        }
        if (str_contains($q, 'total area of its six faces')) {
            return (string)array_sum($this->outsideFaces($n[0], $n[1], $n[2]));
        }
        if (str_contains($q, 'painted on the outside')) {
            $this->assertSame($n[0] ** 3, $n[1]);
            $wanted = str_contains($q, 'no painted faces') ? 0 : $n[2];
            return (string)count(array_filter($this->outsideFaces($n[0], $n[0], $n[0]), static fn(int $f): bool => $f === $wanted));
        }
        if (str_starts_with($q, 'How many cubes with edges of')) {
            $fit = 0;
            for ($x = $n[0]; $x <= $n[1]; $x += $n[0]) {
                for ($y = $n[0]; $y <= $n[2]; $y += $n[0]) {
                    for ($z = $n[0]; $z <= $n[3]; $z += $n[0]) {
                        $fit++;
                    }
                }
            }
            return (string)$fit;
        }
        if (str_starts_with($q, 'A box has a volume of')) {
            $this->assertSame(0, $n[0] % ($n[1] * $n[2]));
            return (string)intdiv($n[0], $n[1] * $n[2]);
        }
        if (str_starts_with($q, 'A staircase is built from cubes')) {
            $cubes = 0;
            for ($step = 1; $step <= $n[2]; $step++) {
                $cubes += $step * $n[3];
            }
            $this->assertSame([1, 2], [$n[0], $n[1]]);
            return (string)$cubes;
        }

        // ---- organized lists ----
        $digits = static fn(int $v): array => array_map('intval', str_split((string)$v));
        if (str_starts_with($q, 'How many three-digit numbers have digits that add up to')) {
            return (string)$count(100, 999, static fn(int $v): bool => array_sum($digits($v)) === $n[0]);
        }
        if (str_contains($q, 'using only nickels, dimes and quarters')) {
            $ways = 0;
            for ($nickels = 0; $nickels <= 20; $nickels++) {
                for ($dimes = 0; $dimes <= 10; $dimes++) {
                    for ($quarters = 0; $quarters <= 4; $quarters++) {
                        $ways += (int)(5 * $nickels + 10 * $dimes + 25 * $quarters === $n[0]);
                    }
                }
            }
            return (string)$ways;
        }
        if (str_starts_with($q, 'How many different rectangles with whole-number sides')) {
            $found = 0;
            for ($short = 1; $short <= 40; $short++) {
                for ($long = $short; $long <= 40; $long++) {
                    $found += (int)(2 * ($short + $long) === $n[0]);
                }
            }
            return (string)$found;
        }
        if (str_contains($q, 'tens digit that is exactly')) {
            return (string)$count(10, 99, static fn(int $v): bool => $digits($v)[0] === $digits($v)[1] + $n[0]);
        }
        if (str_starts_with($q, 'How many two-digit numbers have digits that multiply to')) {
            return (string)$count(10, 99, static fn(int $v): bool => array_product($digits($v)) === $n[0]);
        }
        if (preg_match('/from 1 to (\d+) have the digit (\d) in them/', $q, $m) === 1) {
            return (string)$count(1, (int)$m[1], static fn(int $v): bool => str_contains((string)$v, $m[2]));
        }

        // ---- counting with a condition ----
        if (preg_match('/^Three-digit numbers are made from the digits ([\d, ]+) and (\d),/', $q, $m) === 1) {
            $allowed = [...$this->numbers($m[1]), (int)$m[2]];
            return (string)$count(100, 999, static function (int $v) use ($allowed, $digits, $q): bool {
                $d = $digits($v);
                return array_diff($d, $allowed) === [] && count(array_unique($d)) === 3 && (!str_contains($q, 'are even') || $v % 2 === 0);
            });
        }
        if (preg_match('/^(\w+), (\w+) and (\d) other friends stand in a line/', $q, $m) === 1) {
            $line = ['A', 'B', ...array_slice(['c', 'd', 'e'], 0, (int)$m[3])];
            return (string)count(array_filter($this->orders($line), static function (array $order) use ($q): bool {
                $a = array_search('A', $order, true);
                $b = array_search('B', $order, true);
                return str_contains($q, 'must be first') ? $a === 0 : (str_contains($q, 'NOT be first') ? $a !== 0 : abs($a - $b) === 1);
            }));
        }
        if (preg_match('/A park is (\d) blocks? east and (\d) blocks north/', $q, $m) === 1) {
            // The number of routes to a corner is the routes to the corner west of it plus those to the corner south of it.
            $routes = [];
            for ($e = 0; $e <= (int)$m[1]; $e++) {
                for ($north = 0; $north <= (int)$m[2]; $north++) {
                    $routes[$e][$north] = $e === 0 || $north === 0 ? 1 : $routes[$e - 1][$north] + $routes[$e][$north - 1];
                }
            }
            return (string)$routes[(int)$m[1]][(int)$m[2]];
        }
        if (preg_match('/^A team of (\d) is chosen from (\d) students/', $q, $m) === 1) {
            return (string)$count(0, 2 ** (int)$m[2] - 1, static fn(int $team): bool => substr_count(decbin($team), '1') === (int)$m[1]);
        }
        if (preg_match('/^Codes (\d) letters long are made from the first (\d) letters/', $q, $m) === 1) {
            // Every code is a number written in base "how many letters", and A is its digit 0.
            return (string)$count(0, (int)$m[2] ** (int)$m[1] - 1, static fn(int $code): bool =>
                str_contains(str_pad(base_convert((string)$code, 10, (int)$m[2]), (int)$m[1], '0', STR_PAD_LEFT), '0'));
        }

        // ---- tables and graphs ----
        if (isset($p['figure']) && str_contains($q, 'bar')) {
            $bars = array_column($this->drawn($p['figure'], 'bar'), 'n', 'label');
            $this->assertCount(4, $bars);
            if (preg_match('/the bar for (\w+) than the bar for (\w+)\?/', $q, $m) === 1) {
                $this->assertSame([max($bars), min($bars)], [$bars[$m[1]], $bars[$m[2]]]);
                return (string)($bars[$m[1]] - $bars[$m[2]]);
            }
            if (preg_match('/the bars for (\w+) and (\w+) add up to/', $q, $m) === 1) {
                return (string)($bars[$m[1]] + $bars[$m[2]]);
            }
            return str_contains($q, 'taller than') ? (string)count(array_filter($bars, static fn($v): bool => $v > $n[0])) : (string)array_sum($bars);
        }
        if (str_starts_with($q, 'The table shows')) {
            $cells = $this->drawn($p['figure'], 'cell');
            $this->assertCount(6, $cells);
            $keep = static fn(string $part, string $which): array => array_filter($cells, static fn(array $c): bool => $c[$part] === $which);
            if (preg_match('/How many (Grade \d) students/', $q, $m) === 1) {
                $cells = $keep('row', $m[1]);
            } elseif (preg_match('/in all (walk|take the bus|come by car)\?/', $q, $m) === 1) {
                $cells = $keep('column', ['walk' => 'Walk', 'take the bus' => 'Bus', 'come by car' => 'Car'][$m[1]]);
            }
            return (string)array_sum(array_column($cells, 'n'));
        }
        if (str_starts_with($q, 'The pictograph shows')) {
            $each = (int)$this->drawn($p['figure'], 'key')[0]['n'];
            $rows = array_count_values(array_column($this->drawn($p['figure'], 'symbol'), 'label'));
            $this->assertCount(3, $rows);
            if (preg_match('/sold on (\w+day)\?/', $q, $m) === 1) {
                return (string)($each * $rows[$m[1]]);
            }
            return (string)($each * (str_contains($q, 'together') ? array_sum($rows) : max($rows) - min($rows)));
        }
        $this->fail("no way of working out: $q");
    }

    public function testEveryProblemMadeByPatternIsRightWhenCountedOut(): void
    {
        $this->assertSame(['g6_probability', 'g6_angles', 'g6_solids', 'g6_lists', 'g6_conditions', 'g6_graphs', 'g6_challenge', 'g6_mixed'], PuzzleGameSkills::levels('g6'));
        foreach (array_slice(SixthGradePuzzles::levels(), 0, 6) as $key) {
            $this->assertSame('g6', PuzzleGameSkills::curriculumOf($key));
            $this->assertFalse(LightningSkills::isSkill($key) || AlgebraCourses::isSkill($key) || isset(PuzzleGameSkills::SKILLS[$key]) || AmcSkills::isSkill($key) || FirstGradePuzzles::isSkill($key));
            $kinds = [];
            $different = [];
            for ($i = 0; $i < self::TRIES; $i++) {
                $p = PuzzleGameSkills::puzzle($key);
                $kinds[$p['kind']] = true;
                $different[$p['prompt'] . ($p['figure'] ?? '')] = true;
                $this->assertSame($this->workedOut($p), $p['answer'], $p['prompt']);
                $this->assertTrue(PuzzleGameSkills::isRight($p, $p['show']), $p['prompt']);
                $this->assertNotSame('0', $p['answer'] === '0' && $key !== 'g6_solids' && $key !== 'g6_graphs' ? '0' : '', $p['prompt']);
                $this->assertSame($key === 'g6_graphs', !empty($p['exact']), 'only a chart is exact');
                if (preg_match('/^(\d+)\/(\d+)$/', $p['answer'], $f) === 1) {
                    $this->assertLessThan((int)$f[2], (int)$f[1], 'a probability is less than 1');
                    $this->assertStringEndsWith('Give a fraction.', $p['prompt']);
                }
            }
            $this->assertGreaterThanOrEqual(4, count($kinds), "$key has too few sorts of problem");
            $this->assertGreaterThanOrEqual(40, count($different), "$key has too few different problems");
        }
    }

    public function testTheHandWrittenChallengesThatCanBeCountedAreRight(): void
    {
        $answers = array_column(SixthGradePuzzles::CHALLENGES, 1, 0);
        $this->assertGreaterThanOrEqual(15, count($answers));
        $this->assertCount(count(SixthGradePuzzles::CHALLENGES), $answers, 'no problem is there twice');
        $of = function (string $start) use ($answers): int {
            foreach ($answers as $prompt => $answer) {
                if (str_starts_with($prompt, $start)) {
                    return $answer;
                }
            }
            $this->fail("no challenge starts '$start'");
        };
        $count = static fn(int $from, int $to, callable $test): int => count(array_filter(range($from, $to), $test));
        $digits = static fn(int $v): array => array_map('intval', str_split((string)$v));

        $sums = [];
        $triangles = 0;
        for ($a = 1; $a <= 72; $a++) {
            for ($b = $a; $b <= 72; $b++) {
                for ($c = $b; $c <= 72; $c++) {
                    if ($a * $b * $c === 72 && $a < $b && $b < $c) {
                        $sums[] = $a + $b + $c;
                    }
                    $triangles += (int)($a + $b + $c === 12 && $a + $b > $c);
                }
            }
        }
        $this->assertSame(min($sums), $of('The product of three different'));
        $this->assertSame($triangles, $of('How many different triangles'));
        $climbs = [0 => 1, 1 => 1];
        for ($step = 2; $step <= 6; $step++) {
            $climbs[$step] = $climbs[$step - 1] + $climbs[$step - 2];
        }
        $this->assertSame($climbs[6], $of('How many different ways can you climb'));
        $this->assertSame($count(1, 100, static fn(int $v): bool => $v % 2 === 0 || $v % 3 === 0), $of('How many of the whole numbers from 1 to 100 are multiples'));
        $this->assertSame(array_values(array_filter(range(2, 500), static fn(int $v): bool => [$v % 2, $v % 3, $v % 4, $v % 5, $v % 6] === [1, 1, 1, 1, 1]))[0], $of('What is the smallest whole number bigger than 1'));
        $this->assertSame(count(array_filter($this->orders([1, 2, 3, 4]), static fn(array $o): bool => (int)implode('', $o) > 3000)), $of('The digits 1, 2, 3 and 4'));
        $this->assertSame(count(array_filter($this->outsideFaces(4, 4, 4))), $of('A cube 4 small cubes long'));
        $this->assertSame(array_values(array_filter(range(1, 100), static fn(int $v): bool => $v + ($v + 1) + ($v + 2) + ($v + 3) + ($v + 4) === 100))[0] + 4, $of('Five whole numbers in a row'));
        $squares = 0;
        for ($size = 1; $size <= 4; $size++) {
            for ($x = 0; $x + $size <= 4; $x++) {
                for ($y = 0; $y + $size <= 4; $y++) {
                    $squares++;
                }
            }
        }
        $this->assertSame($squares, $of('How many squares of all sizes'));
        $threeFactors = array_values(array_filter(range(31, 59), static fn(int $v): bool => count(array_filter(range(1, $v), static fn(int $d): bool => $v % $d === 0)) === 3));
        $this->assertSame([$of('A whole number between 30 and 60')], $threeFactors);
        $this->assertSame(5 * 12 - 4 * 10, $of('The average of 5 numbers is 12'));
        $this->assertSame(array_sum(range(1, 12)), $of('A clock strikes once'));
        $last = 1;
        for ($i = 0; $i < 20; $i++) {
            $last = $last * 3 % 10;
        }
        $this->assertSame($last, $of('3 is multiplied by itself'));
        $products = [];
        for ($a = 1; $a <= 6; $a++) {
            for ($b = 1; $b <= 6; $b++) {
                $products[$a * $b] = true;
            }
        }
        $this->assertSame(count($products), $of('Two dice are rolled and the two numbers are multiplied'));
        $this->assertSame($count(1, 1000, static fn(int $v): bool => array_sum($digits($v)) === 3), $of('How many of the whole numbers from 1 to 1000'));
        for ($day = 1, $height = 0; ; $day++) {
            $height += 5;
            if ($height >= 20) {
                break;
            }
            $height -= 3;
        }
        $this->assertSame($day, $of('A snail climbs 5 feet'));
        $this->assertSame(18 + 15 - 7 + 4, $of('In a class, 18 students'));
        // The rectangle: with sides a, b across and c, d down, the corner pieces are ac and bd, the others ad and bc.
        $fourth = [];
        foreach ([[1, 2, 6, 4], [2, 3, 3, 4], [1, 1.5, 6, 8]] as [$a, $b, $c, $d]) {
            if ($a * $c == 6 && $b * $d == 12 && $a * $d == 8) {
                $fourth[] = $b * $c;
            }
        }
        $this->assertSame([(float)$of('Two straight cuts divide a rectangle')], array_values(array_unique(array_map('floatval', $fourth))));

        foreach (range(1, 40) as $i) {
            $p = PuzzleGameSkills::puzzle('g6_challenge');
            $this->assertSame((string)$answers[$p['prompt']], $p['answer']);
        }
        $this->assertSame(3, PuzzleGameSkills::goalFor('g6_challenge'));
        $this->assertSame(5, PuzzleGameSkills::goalFor('g6_angles'));
    }

    public function testTheMixedSetGivesFiveAnswersAndOneTry(): void
    {
        $from = [];
        for ($i = 0; $i < 200; $i++) {
            $p = PuzzleGameSkills::puzzle('g6_mixed');
            $from[$p['from']] = true;
            $this->assertCount(5, $p['choices']);
            $this->assertCount(5, array_unique($p['choices']));
            $this->assertSame(1, $p['tries']);
            $this->assertMatchesRegularExpression('/^[A-E]$/', $p['answer']);
            // The answer that is marked right is the one that counting gives.
            $chosen = PuzzleGameSkills::normalize($p['choices'][ord($p['answer']) - 65]);
            $this->assertSame($this->workedOut($p), $chosen, $p['prompt']);
        }
        $this->assertCount(6, $from, 'it draws from every level made by pattern');
        $this->assertStringContainsString('five answers to choose from', PuzzleGameUI::gameHtml('', 0, 8, 'g6'));
    }

    public function testASixthGraderHasThreeSetsAndEveryLevelOfTheBridgeIsOpen(): void
    {
        $user = static fn(UserContext $ctx): array => (array)UserManagement::findById($ctx->id);
        $this->assertSame(['g4', 'g6', 'amc'], PuzzleGameManagement::curriculaFor($user($this->eve)), 'a sixth grader');
        $this->assertSame(['g4'], PuzzleGameManagement::curriculaFor($user($this->dean)), 'a fourth grader');
        foreach ([5 => ['g4'], 7 => ['amc', 'geo', 'ha2', 'g6'], 10 => ['amc', 'geo', 'ha2', 'g6'], 12 => ['amc', 'bc', 'geo', 'ha2', 'g6'], 11 => ['amc', 'geo', 'ha2', 'g6'], 1 => ['g1'], 2 => ['g2'], 3 => ['g3'], 0 => ['g4']] as $grade => $sets) {
            pdo()->prepare('UPDATE users SET grade = ? WHERE id = ?')->execute([$grade, $this->dean->id]);
            $this->assertSame($sets, PuzzleGameManagement::curriculaFor($user($this->dean)), "grade $grade");
        }
        pdo()->prepare('UPDATE users SET grade = 4 WHERE id = ?')->execute([$this->dean->id]);

        // Her own set first, with buttons for the other two.
        $map = PuzzleGameUI::gameHtml('/eve', $this->eve->id);
        $this->assertStringContainsString('<b>4th–6th Grade Puzzles.</b>', $map);
        $this->assertStringContainsString('<p class="pg-sets"><a href="/eve/puzzle-game/" aria-current="page">4th–6th Grade Puzzles</a><a href="/eve/puzzle-game/?set=g6">Pre-AMC8 Puzzles</a><a href="/eve/puzzle-game/?set=amc">AMC 8–10</a></p>', $map);
        $this->assertStringNotContainsString('pg-sets', PuzzleGameUI::gameHtml('/dean', $this->dean->id));

        $bridge = PuzzleGameUI::gameHtml('/eve', $this->eve->id, 0, 'g6');
        $this->assertStringContainsString('<b>Pre-AMC8 Puzzles.</b>', $bridge);
        $this->assertStringContainsString('8 levels', $bridge);
        $this->assertStringNotContainsString('Not open yet', $bridge);
        $this->assertStringContainsString('play any level you like', $bridge);
        $this->assertSame(8, substr_count($bridge, '>Play</a>'));
        $this->assertStringContainsString('href="/eve/puzzle-game/?set=g6&amp;level=1">Start</a>', $bridge);
        $this->assertStringContainsString('<h1>Level 6: Tables and graphs</h1>', PuzzleGameUI::gameHtml('/eve', $this->eve->id, 6, 'g6'));

        // She plays the last level first; a fourth grader may not play it at all.
        $store = [];
        $round = PuzzleGameManagement::start($this->eve, 'g6_graphs', $store, 1000.0);
        $this->assertSame([5, 3], [$round['goal'], $round['tries']]);
        $this->assertTrue($round['exact']);
        $this->assertArrayHasKey('figure', $round);
        try {
            PuzzleGameManagement::start($this->dean, 'g6_graphs', $store, 1000.0);
            $this->fail('a fourth grader played the 6th grade puzzles');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('not part of your grade', $e->getMessage());
        }
        LightningManagement::recordRound($this->eve, 'g6_graphs', 90000, 0);
        $counts = TrophyManagement::countsFor($this->eve->id);
        $this->assertSame([1, 8, 0, 0, 0], [$counts['pzgame6_levels'], $counts['pzgame6_levels_of'], $counts['pzgame_levels'], $counts['amc_levels'], $counts['lightning_rounds']]);
        $this->assertArrayHasKey('pzgame6_first', TrophyManagement::wonBy($this->eve->id));
        $this->assertSame(60000, PuzzleGameManagement::penaltyMsFor('g6_graphs'));
    }
}
