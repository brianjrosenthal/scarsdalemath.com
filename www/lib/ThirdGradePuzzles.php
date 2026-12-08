<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/FirstGradeFigures.php';
require_once __DIR__ . '/SixthGradeFigures.php';
require_once __DIR__ . '/ThirdGradeFigures.php';

/**
 * The third grade curriculum of the Puzzle Game ('g3' in
 * PuzzleGameSkills::CURRICULA): its levels, and the puzzles made for them.
 *
 * Third grade is where the content turns to multiplying: arrays and area,
 * equal groups with leftovers, fractions as pictures and on a number line,
 * perimeter, scales and graphs whose pictures stand for more than one. About
 * half the levels are pictures and half short word problems. The page is the
 * ordinary one (not the small child's of first and second grade), with the
 * "Read it to me" button kept; the rules sit between second grade's and the
 * 4th–6th set's, and are set on the curriculum: four right answers a level,
 * three tries a puzzle, 15 seconds for a wrong answer.
 *
 * Every picture here is exact ('exact' => true), so the page does not call it
 * a sketch. An answer is a whole number, a fraction ("3/8": any equal
 * fraction is taken, as PuzzleGameSkills::normalize() puts them in lowest
 * terms) or one of a few choices.
 *
 * TO ADD A LEVEL: add it to SKILLS and write gen_{key without the prefix}().
 * Never rename or reuse a key.
 */
final class ThirdGradePuzzles {

    /** Every key starts with this, which no other skill's key does. */
    public const PREFIX = 'p3_';

    /** @var array<string,array{title:string,trick:string}> */
    public const SKILLS = [
        'p3_arrays' => ['title' => 'Arrays and area', 'trick' => 'Count the squares in one row, and multiply by the number of rows.'],
        'p3_leftovers' => ['title' => 'Leftovers', 'trick' => 'Make as many full groups as you can. What does not fill a group is left over.'],
        'p3_fraction_name' => ['title' => 'Name the fraction', 'trick' => 'The bottom number is how many equal parts there are. The top number is how many of them you mean.'],
        'p3_fraction_line' => ['title' => 'Fractions on a number line', 'trick' => 'Count the equal jumps from 0 to 1: that is the bottom number. Count the jumps to the dot: that is the top.'],
        'p3_fraction_equal' => ['title' => 'Equal fractions', 'trick' => 'Cutting every part in two makes twice as many parts, and twice as many are colored: 1/2 is the same as 2/4.'],
        'p3_fraction_compare' => ['title' => 'Which fraction is bigger', 'trick' => 'Same bottom: more parts is more. Same top: fewer, bigger parts is more.'],
        'p3_perimeter' => ['title' => 'Perimeter', 'trick' => 'Perimeter is the distance all the way around: add up every side.'],
        'p3_area' => ['title' => 'Area', 'trick' => 'Area is how many squares cover the shape. For a rectangle, multiply the two sides. Cut an L-shape into two rectangles.'],
        'p3_time' => ['title' => 'Time', 'trick' => 'The long hand counts minutes: five for each number, and one for each small mark after it.'],
        'p3_scale' => ['title' => 'Reading a scale', 'trick' => 'First work out what one small mark is worth: look at two numbers next to each other and count the spaces between them.'],
        'p3_money' => ['title' => 'Money', 'trick' => 'One dollar is 100 cents. To find change, count up from the price to what was paid.'],
        'p3_bar_graph' => ['title' => 'Bar graphs', 'trick' => 'Look at the numbers up the side first: do they go up in 2s, 5s or 10s?'],
        'p3_pictograph' => ['title' => 'Pictographs', 'trick' => 'Read the key first. Each picture may stand for more than one.'],
        'p3_tally' => ['title' => 'Tally charts', 'trick' => 'Each bundle with a line across it is 5. Count the fives, then the ones left.'],
        'p3_rounding' => ['title' => 'Rounding', 'trick' => 'A number rounds to whichever end it is closer to. Exactly half way goes up.'],
        'p3_patterns' => ['title' => 'Number patterns', 'trick' => 'Write the jump between each pair of numbers. The jumps have a pattern of their own.'],
        'p3_odd_even' => ['title' => 'Odd and even', 'trick' => 'Only the ones digits matter. Odd + odd is even; odd + even is odd. A product is even if either number is even.'],
        'p3_mystery' => ['title' => 'Mystery number', 'trick' => 'Use the clue that leaves the fewest numbers first, and write those down. Then cross off with the other clues.'],
        'p3_stories' => ['title' => 'Story problems', 'trick' => 'Find the step you can do first. Its answer is the number you need for the second step.'],
        'p3_times_as_many' => ['title' => 'Times as many', 'trick' => '"4 times as many" means multiply by 4. If you know the bigger amount, divide to get back.'],
        'p3_logic' => ['title' => 'Who has what', 'trick' => 'Make a little table of who could have what, and cross out each "does not".'],
        'p3_ways' => ['title' => 'How many ways', 'trick' => 'List them in order. Fix the first one, write every way to finish, then move the first one on.'],
    ];

    private const NAMES = ['Ana', 'Ben', 'Cal', 'Dee', 'Eli', 'Fay', 'Gus', 'Ivy', 'Jon', 'Kim', 'Leo', 'Mia', 'Ned', 'Pia', 'Sam', 'Zoe'];

    /** @var ?callable(int,int):int the dice; tests swap in a seeded one */
    private static $random = null;

    public static function useRandom(?callable $random): void {
        self::$random = $random;
    }

    private static function r(int $min, int $max): int {
        return self::$random !== null ? (int)(self::$random)($min, $max) : random_int($min, $max);
    }

    private static function pick(array $items) {
        return $items[self::r(0, count($items) - 1)];
    }

    private static function shuffled(array $items): array {
        $out = [];
        while ($items !== []) {
            $at = self::r(0, count($items) - 1);
            $out[] = $items[$at];
            array_splice($items, $at, 1);
        }
        return $out;
    }

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /** @return string[] */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no third grade puzzle level called ' . $skill . '.');
        }
        $puzzle = self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
        $puzzle['skill'] = $skill;
        return $puzzle;
    }

    private static function picture(?string $figure): array {
        return $figure !== null ? ['figure' => $figure, 'exact' => true] : [];
    }

    /** A puzzle answered by typing a whole number. */
    private static function typed(string $kind, string $prompt, int $answer, ?string $figure = null): array {
        return ['prompt' => $prompt, 'answer' => (string)$answer, 'show' => number_format($answer), 'kind' => $kind] + self::picture($figure);
    }

    /** A puzzle answered by typing a fraction. */
    private static function frac(string $kind, string $prompt, int $top, int $bottom, ?string $figure = null): array {
        $answer = LightningSkills::normalizeNumber($top . '/' . $bottom);
        return ['prompt' => $prompt . ' Type a fraction, like 3/4.', 'answer' => $answer, 'show' => $answer, 'kind' => $kind] + self::picture($figure);
    }

    /** A puzzle answered by choosing one of $options; $right is the place of the right one, from 0. @param string[] $options */
    private static function choose(string $kind, string $prompt, array $options, int $right, ?string $figure = null): array {
        return ['prompt' => $prompt, 'answer' => chr(65 + $right), 'show' => $options[$right], 'kind' => $kind, 'choices' => array_values($options)] + self::picture($figure);
    }

    // ---- Multiplying in pictures --------------------------------------------------

    private static function gen_arrays(): array {
        $w = self::r(3, 9);
        $h = self::r(2, 6);
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('squares', 'How many small squares make up the rectangle?', $w * $h, ThirdGradeFigures::gridShape($w, $h));
            case 2:
                return self::typed('rows', 'A rectangle is made of ' . $w * $h . " small squares in $h equal rows. How many squares are in each row?", $w);
            default:
                return self::typed('twice', 'Another rectangle is twice as wide as this one and just as high. How many small squares make it up?', 2 * $w * $h, ThirdGradeFigures::gridShape($w, $h));
        }
    }

    private static function gen_leftovers(): array {
        $size = self::r(2, 6);
        $groups = self::r(2, 5);
        $left = self::r(1, $size - 1);
        $n = $size * $groups + $left;
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('left over', "Put the dots in groups of $size. How many dots are left over?", $left, FirstGradeFigures::dots($n));
            case 2:
                return self::typed('full groups', "Put the dots in groups of $size. How many full groups can you make?", $groups, FirstGradeFigures::dots($n));
            default:
                return self::typed('share', "$n stickers are shared among $size children, so that each gets the same and as many as possible. How many stickers are left over?", $n % $size);
        }
    }

    // ---- Fractions ----------------------------------------------------------------

    private static function gen_fraction_name(): array {
        $shape = self::pick(['circle', 'bar']);
        $parts = $shape === 'circle' ? self::pick([2, 3, 4, 6, 8]) : self::r(2, 8);
        $shaded = self::r(1, max(1, $parts - 1));
        $figure = FirstGradeFigures::fraction($shape, $parts, $shaded);
        return $parts > 2 && self::r(1, 3) === 1
            ? self::frac('not colored', 'What fraction of the shape is NOT colored?', $parts - $shaded, $parts, $figure)
            : self::frac($shaded === 1 ? 'one part' : 'several parts', 'What fraction of the shape is colored?', $shaded, $parts, $figure);
    }

    private static function gen_fraction_line(): array {
        $parts = self::pick([2, 3, 4, 5, 6, 8, 10]);
        $at = self::r(1, $parts - 1);
        $figure = ThirdGradeFigures::fractionLine($parts, $at);
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('parts', 'Into how many equal parts is the line from 0 to 1 cut?', $parts, $figure);
            case 2:
                return self::frac('from one', 'How far is the dot from 1?', $parts - $at, $parts, $figure);
            default:
                return self::frac('dot', 'What fraction is the dot at?', $at, $parts, $figure);
        }
    }

    private static function gen_fraction_equal(): array {
        $bottom = self::r(2, 5);
        $top = self::r(1, $bottom - 1);
        $times = self::r(2, $bottom === 5 ? 2 : 3);
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('match', 'The bottom bar is the same length as the top one. How many of its parts must be colored to match the top bar?', $top * $times,
                    ThirdGradeFigures::fractionBars([[$bottom, $top], [$bottom * $times, 0]]));
            case 2:
                return self::typed('top', "$top/$bottom = ?/" . $bottom * $times . "\nWhat number is missing?", $top * $times);
            default:
                return self::typed('bottom', "$top/$bottom = " . $top * $times . "/?\nWhat number is missing?", $bottom * $times);
        }
    }

    private static function gen_fraction_compare(): array {
        switch (self::r(1, 3)) {
            case 1:
                $bottom = self::r(4, 10);
                $tops = array_slice(self::shuffled(range(1, $bottom - 1)), 0, 3);
                $biggest = self::r(1, 2) === 1;
                return self::choose('same bottom', 'Which fraction is the ' . ($biggest ? 'biggest' : 'smallest') . '?', array_map(static fn(int $t): string => "$t/$bottom", $tops),
                    (int)array_search($biggest ? max($tops) : min($tops), $tops, true));
            case 2:
                $top = self::pick([1, 1, 2]);
                $bottoms = array_slice(self::shuffled(range($top + 1, 10)), 0, 3);
                $biggest = self::r(1, 2) === 1;
                return self::choose('same top', 'Which fraction is the ' . ($biggest ? 'biggest' : 'smallest') . '?', array_map(static fn(int $b): string => "$top/$b", $bottoms),
                    (int)array_search($biggest ? min($bottoms) : max($bottoms), $bottoms, true));
            default:
                // One of the three is more than a half; the others are less.
                $over = self::pick([[2, 3], [3, 4], [3, 5], [4, 5], [5, 6], [5, 8], [7, 8], [7, 10], [4, 7]]);
                $under = array_slice(self::shuffled([[1, 3], [1, 4], [2, 5], [1, 5], [3, 8], [1, 6], [3, 10], [2, 7], [3, 7]]), 0, 2);
                $options = self::shuffled([$over, ...$under]);
                return self::choose('half', 'Which fraction is more than one half?', array_map(static fn(array $f): string => $f[0] . '/' . $f[1], $options), (int)array_search($over, $options, true));
        }
    }

    // ---- Measuring ----------------------------------------------------------------

    private static function gen_perimeter(): array {
        $w = self::r(3, 9);
        $h = self::r(2, 6);
        switch (self::r(1, 5)) {
            case 1:
                return self::typed('grid', 'Each small square has sides 1 unit long. How many units is it all the way around the rectangle?', 2 * ($w + $h), ThirdGradeFigures::gridShape($w, $h));
            case 2:
                $cutW = self::r(1, $w - 2);
                $cutH = self::r(1, $h - 1);
                return self::typed('L', 'Each small square has sides 1 unit long. How many units is it all the way around the shape?', 2 * ($w + $h), ThirdGradeFigures::gridShape($w, $h, $cutW, $cutH));
            case 3:
                $long = self::r(5, 20);
                $wide = self::r(2, $long - 1);
                return self::typed('rectangle', "A garden is a rectangle $long m long and $wide m wide. How many meters of fence go all the way around it?", 2 * ($long + $wide));
            case 4:
                $side = self::r(3, 25);
                return self::typed('square', "A square has sides $side cm long. What is its perimeter in centimeters?", 4 * $side);
            default:
                $long = self::r(5, 15);
                $wide = self::r(2, $long - 1);
                return self::typed('missing', 'A rectangle has a perimeter of ' . 2 * ($long + $wide) . " cm. It is $long cm long. How many centimeters wide is it?", $wide);
        }
    }

    private static function gen_area(): array {
        $w = self::r(4, 9);
        $h = self::r(3, 6);
        switch (self::r(1, 4)) {
            case 1:
                $cutW = self::r(1, $w - 2);
                $cutH = self::r(1, $h - 1);
                return self::typed('L', 'How many small squares make up the shape?', $w * $h - $cutW * $cutH, ThirdGradeFigures::gridShape($w, $h, $cutW, $cutH));
            case 2:
                return self::typed('rectangle', "A rug is a rectangle $w feet long and $h feet wide. What is its area in square feet?", $w * $h);
            case 3:
                return self::typed('missing', 'A rectangle has an area of ' . $w * $h . " square cm. One side is $h cm long. How many centimeters long is the other side?", $w);
            default:
                $w2 = self::r(2, 6);
                $h2 = self::r(2, 5);
                return self::typed('two', "One room is $w m by $h m and another is $w2 m by $h2 m. What is the area of the two rooms together, in square meters?", $w * $h + $w2 * $h2);
        }
    }

    private static function time(int $minutes): string {
        $hour = intdiv($minutes, 60) % 12;
        return ($hour === 0 ? 12 : $hour) . ':' . str_pad((string)($minutes % 60), 2, '0', STR_PAD_LEFT);
    }

    private static function gen_time(): array {
        $hour = self::r(1, 12);
        switch (self::r(1, 4)) {
            case 1:
                $minute = self::r(1, 58);
                $now = $hour * 60 + $minute;
                // The mistakes: an hour out, five minutes out, the hour the short hand is nearer.
                $options = array_values(array_unique([self::time($now), self::time($now + 60), self::time($now - 5 < $hour * 60 ? $now + 5 : $now - 5), self::time($now + 55)]));
                $options = self::shuffled(array_slice($options, 0, 3));
                return self::choose('read', 'What time is it?', $options, (int)array_search(self::time($now), $options, true), FirstGradeFigures::clock($hour, $minute));
            case 2:
                $minute = self::r(3, 57);
                return self::typed('until', 'How many minutes is it until ' . ($hour % 12 + 1) . ' o\'clock?', 60 - $minute, FirstGradeFigures::clock($hour, $minute));
            case 3:
                $start = $hour * 60 + 5 * self::r(4, 11);
                $long = 5 * self::r(5, 18);
                return self::typed('how long', 'A film starts at ' . self::time($start) . ' and ends at ' . self::time($start + $long) . '. How many minutes long is it?', $long);
            default:
                $start = $hour * 60 + 5 * self::r(6, 11);
                $later = 5 * self::r(3, 11);
                $options = self::shuffled(array_values(array_unique([self::time($start + $later), self::time($start + $later + 60), self::time($start + $later - 10), self::time($start + $later + 10)])));
                $options = array_slice($options, 0, 4);
                return self::choose('later', 'It is ' . self::time($start) . ". What time will it be in $later minutes?", $options, (int)array_search(self::time($start + $later), $options, true));
        }
    }

    private static function gen_scale(): array {
        // [the top of the scale, a number every ..., a mark every ...]
        [$max, $numbered, $marked] = self::pick([[500, 100, 50], [1000, 200, 100], [200, 50, 10], [100, 20, 10], [400, 100, 25], [1000, 500, 100], [50, 10, 5]]);
        do {
            $level = $marked * self::r(1, intdiv($max, $marked) - 1);
        } while ($level % $numbered === 0);
        $figure = ThirdGradeFigures::jug($max, $numbered, $marked, $level);
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('fill', "How many more milliliters will fill the jug up to the $max mark?", $max - $level, $figure);
            case 2:
                $out = $marked * self::r(1, intdiv($level, $marked));
                return self::typed('pour', "You pour out $out mL. How many milliliters are left in the jug?", $level - $out, $figure);
            default:
                return self::typed('read', 'How many milliliters of water are in the jug?', $level, $figure);
        }
    }

    private static function gen_money(): array {
        switch (self::r(1, 4)) {
            case 1:
                $paid = self::pick([2, 5, 5, 10]);
                $price = 5 * self::r(11, 20 * $paid - 1);
                return self::typed('change', 'You pay with a $' . $paid . ' bill for something that costs $' . intdiv($price, 100) . '.' . str_pad((string)($price % 100), 2, '0', STR_PAD_LEFT) . '. How many cents change do you get?', 100 * $paid - $price);
            case 2:
                do {
                    $coins = [];
                    for ($i = self::r(4, 7); $i > 0; $i--) {
                        $coins[] = self::pick([25, 25, 25, 10, 10, 5, 1]);
                    }
                } while (!in_array(25, $coins, true));
                rsort($coins);
                return self::typed('coins', 'How many cents is this?', array_sum($coins), FirstGradeFigures::coins($coins));
            case 3:
                [$coin, $worth] = self::pick([['quarters', 25], ['dimes', 10], ['nickels', 5]]);
                $dollars = self::r(2, $worth === 5 ? 4 : 9);
                return self::typed('how many coins', "How many $coin make \$$dollars?", intdiv(100 * $dollars, $worth));
            default:
                $pen = 5 * self::r(5, 19);
                $pad = 5 * self::r(8, 21);
                $paid = $pen + $pad > 190 ? 5 : 2;
                return self::typed('two things', "A pen costs {$pen}¢ and a pad costs {$pad}¢. You buy both and pay with a \$$paid bill. How many cents change do you get?", 100 * $paid - $pen - $pad);
        }
    }

    // ---- Data ---------------------------------------------------------------------

    private static function gen_bar_graph(): array {
        [$title, $labels] = self::pick([
            ['Books read', ['Ana', 'Ben', 'Cal', 'Dee']], ['Stickers', ['Eli', 'Fay', 'Gus', 'Ivy']], ['Pets', ['Dogs', 'Cats', 'Fish', 'Birds']], ['Votes', ['Pizza', 'Tacos', 'Soup', 'Rice']],
        ]);
        $step = self::pick([2, 5, 10]);
        do {
            $values = array_map(static fn(): int => $step * self::r(1, 8), $labels);
        } while (count(array_unique($values)) < 4);
        $figure = SixthGradeFigures::barChart($title, $labels, $values, $step);
        [$i, $j] = array_slice(self::shuffled([0, 1, 2, 3]), 0, 2);
        switch (self::r(1, 4)) {
            case 1:
                if ($values[$i] < $values[$j]) {
                    [$i, $j] = [$j, $i];
                }
                return self::typed('difference', "How much taller is the bar for {$labels[$i]} than the bar for {$labels[$j]}?", $values[$i] - $values[$j], $figure);
            case 2:
                return self::typed('all', 'What do the four bars add up to?', array_sum($values), $figure);
            case 3:
                return self::typed('two', "What do the bars for {$labels[$i]} and {$labels[$j]} add up to?", $values[$i] + $values[$j], $figure);
            default:
                $most = self::r(1, 2) === 1;
                return self::choose($most ? 'most' : 'least', 'Which bar is the ' . ($most ? 'tallest' : 'shortest') . '?', $labels, (int)array_search($most ? max($values) : min($values), $values, true), $figure);
        }
    }

    private static function gen_pictograph(): array {
        [$what, $labels] = self::pick([['cookies', ['Monday', 'Tuesday', 'Friday']], ['books', ['Room 1', 'Room 2', 'Room 3']], ['goals', ['Lions', 'Bears', 'Hawks']], ['apples', ['Ana', 'Ben', 'Cal']]]);
        $each = self::pick([2, 5, 10]);
        do {
            $symbols = [self::r(1, 9), self::r(1, 9), self::r(1, 9)];
        } while (count(array_unique($symbols)) < 3);
        $figure = SixthGradeFigures::pictograph($what, $labels, $symbols, $each);
        $i = self::r(0, 2);
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('one', "How many $what does the row for {$labels[$i]} show?", $each * $symbols[$i], $figure);
            case 2:
                return self::typed('all', "How many $what do the three rows show altogether?", $each * array_sum($symbols), $figure);
            default:
                return self::typed('difference', "How many more $what does the longest row show than the shortest?", $each * (max($symbols) - min($symbols)), $figure);
        }
    }

    private static function gen_tally(): array {
        $labels = self::pick([['Red', 'Blue', 'Green'], ['Cats', 'Dogs', 'Birds'], ['Bus', 'Car', 'Walk'], ['Apple', 'Pear', 'Plum']]);
        do {
            $counts = [self::r(3, 19), self::r(3, 19), self::r(3, 19)];
        } while (count(array_unique($counts)) < 3);
        $figure = ThirdGradeFigures::tally($labels, $counts);
        $i = self::r(0, 2);
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('one', "How many tally marks are there for {$labels[$i]}?", $counts[$i], $figure);
            case 2:
                return self::typed('all', 'How many tally marks are there in all?', array_sum($counts), $figure);
            default:
                return self::typed('difference', 'How many more tally marks does the fullest row have than the emptiest?', max($counts) - min($counts), $figure);
        }
    }

    // ---- Numbers ------------------------------------------------------------------

    private static function gen_rounding(): array {
        switch (self::r(1, 5)) {
            case 1:
                $ten = 10 * self::r(1, 98);
                $at = $ten + self::pick([1, 2, 3, 4, 6, 7, 8, 9]);
                return self::typed('line ten', 'Which of the numbered tens at the ends is the dot nearer to?', intdiv($at + 5, 10) * 10, ThirdGradeFigures::roundingLine($ten, $ten + 10, 1, $at));
            case 2:
                $hundred = 100 * self::r(1, 8);
                $at = $hundred + 10 * self::pick([1, 2, 3, 4, 6, 7, 8, 9]);
                return self::typed('line hundred', 'Which of the numbered hundreds at the ends is the dot nearer to?', intdiv($at + 50, 100) * 100, ThirdGradeFigures::roundingLine($hundred, $hundred + 100, 10, $at));
            case 3:
                $ten = 10 * self::r(2, 98);
                return self::r(1, 2) === 1
                    ? self::typed('biggest', "What is the biggest whole number that rounds to $ten when you round to the nearest ten?", $ten + 4)
                    : self::typed('smallest', "What is the smallest whole number that rounds to $ten when you round to the nearest ten?", $ten - 5);
            case 4:
                do {
                    $a = self::r(12, 88);
                    $b = self::r(12, 88);
                } while ($a % 10 === 0 || $b % 10 === 0);
                return self::typed('estimate', "Round $a and $b each to the nearest ten, then add. What do you get?", intdiv($a + 5, 10) * 10 + intdiv($b + 5, 10) * 10);
            default:
                do {
                    $n = self::r(111, 989);
                } while ($n % 100 === 0);
                return self::typed('hundred', "Round $n to the nearest hundred.", intdiv($n + 50, 100) * 100);
        }
    }

    private static function gen_patterns(): array {
        switch (self::r(1, 4)) {
            case 1:     // two jumps, turn about
                $a = self::r(1, 6);
                do {
                    $b = self::r(1, 9);
                } while ($b === $a);
                $n = self::r(1, 20);
                $terms = [$n];
                for ($i = 0; $i < 6; $i++) {
                    $terms[] = end($terms) + ($i % 2 === 0 ? $a : $b);
                }
                $kind = 'two jumps';
                break;
            case 2:     // jumps that grow by one
                $n = self::r(1, 12);
                $jump = self::r(1, 4);
                $terms = [$n];
                for ($i = 0; $i < 5; $i++) {
                    $terms[] = end($terms) + $jump + $i;
                }
                $kind = 'growing';
                break;
            case 3:     // doubling
                $n = self::r(1, 6);
                $terms = [$n, 2 * $n, 4 * $n, 8 * $n, 16 * $n, 32 * $n];
                $kind = 'doubling';
                break;
            default:    // a times table that is not at its start
                $table = self::r(6, 9);
                $from = self::r(2, 5);
                $terms = array_map(static fn(int $i): int => $table * ($from + $i), range(0, 5));
                $kind = 'table';
        }
        $cells = array_map('strval', $terms);
        $hidden = $kind === 'table' ? self::r(2, 4) : count($cells) - 1;
        $cells[$hidden] = '?';
        return self::typed($kind, 'What number is missing?', $terms[$hidden], FirstGradeFigures::numberBoxes($cells));
    }

    private static function gen_odd_even(): array {
        $options = ['Odd', 'Even'];
        $word = static fn(int $n): string => $n % 2 === 0 ? 'an even number' : 'an odd number';
        switch (self::r(1, 4)) {
            case 1:
                $a = self::r(13, 98);
                $b = self::r(13, 98);
                return self::choose('sum', "Is $a + $b odd or even?", $options, ($a + $b) % 2 === 1 ? 0 : 1);
            case 2:
                $a = self::r(3, 19);
                $b = self::r(3, 19);
                return self::choose('product', "Is $a × $b odd or even?", $options, ($a * $b) % 2 === 1 ? 0 : 1);
            case 3:
                $a = self::r(0, 1);
                $b = self::r(0, 1);
                return self::choose('rule sum', ucfirst($word($a)) . ' plus ' . $word($b) . ' is always what?', $options, ($a + $b) % 2 === 1 ? 0 : 1);
            default:
                $a = self::r(0, 1);
                $b = self::r(0, 1);
                return self::choose('rule product', ucfirst($word($a)) . ' times ' . $word($b) . ' is always what?', $options, ($a * $b) % 2 === 1 ? 0 : 1);
        }
    }

    private static function gen_mystery(): array {
        for (;;) {
            $multiple = self::r(3, 9);
            $n = $multiple * self::r(2, intdiv(99, $multiple));
            if ($n < 12) {
                continue;
            }
            $low = max(9, $n - self::r(3, 25));
            $high = min(100, $n + self::r(3, 25));
            [$third, $test] = self::pick([
                [$n % 2 === 0 ? 'I am even.' : 'I am odd.', static fn(int $v): bool => $v % 2 === $n % 2],
                ['My two digits add up to ' . (intdiv($n, 10) + $n % 10) . '.', static fn(int $v): bool => intdiv($v, 10) + $v % 10 === intdiv($n, 10) + $n % 10],
                [intdiv($n, 10) > $n % 10 ? 'My tens digit is bigger than my ones digit.' : (intdiv($n, 10) < $n % 10 ? 'My ones digit is bigger than my tens digit.' : 'My two digits are the same.'),
                    static fn(int $v): bool => (intdiv($v, 10) <=> $v % 10) === (intdiv($n, 10) <=> $n % 10)],
            ]);
            $twoClues = array_filter(range($low + 1, $high - 1), static fn(int $v): bool => $v % $multiple === 0);
            $all = array_filter($twoClues, $test);
            // The third clue must be needed, and must settle it.
            if (count($all) === 1 && count($twoClues) >= 2) {
                return self::typed(substr($third, 0, 8), "I am a whole number between $low and $high. I am in the $multiple times table. $third What number am I?", $n);
            }
        }
    }

    // ---- Stories and logic --------------------------------------------------------

    private static function gen_stories(): array {
        [$a] = self::shuffled(self::NAMES);
        switch (self::r(1, 4)) {
            case 1:
                $bags = self::r(3, 9);
                $each = self::r(3, 9);
                $gone = self::r(2, $bags * $each - 2);
                return self::typed('bags', "There are $bags bags with $each apples in each. $gone of the apples are eaten. How many apples are left?", $bags * $each - $gone);
            case 2:
                [$p, $q] = [self::r(2, 6), self::r(2, 6)];
                [$x, $y] = [self::r(3, 9), self::r(3, 9)];
                return self::typed('packs', "$a buys $p packs of $x pencils and $q packs of $y pens. How many pencils and pens is that altogether?", $p * $x + $q * $y);
            case 3:
                $tables = self::r(3, 8);
                $each = self::r(3, 9);
                $more = self::r(2, 6);
                return self::typed('share', $tables * $each . " crayons are shared equally among $tables tables. Then every table is given $more more. How many crayons does each table have now?", $each + $more);
            default:
                $weeks = self::r(3, 9);
                $saves = self::r(3, 9);
                $spends = self::r(4, $weeks * $saves - 3);
                return self::typed('saving', "$a saves \$$saves every week for $weeks weeks, and then spends \$$spends. How many dollars does $a have left?", $weeks * $saves - $spends);
        }
    }

    private static function gen_times_as_many(): array {
        [$a, $b] = array_slice(self::shuffled(self::NAMES), 0, 2);
        $n = self::r(3, 12);
        $times = self::r(2, 6);
        switch (self::r(1, 4)) {
            case 1:
                return self::typed('times', "$a has $n cards. $b has $times times as many cards as $a. How many cards does $b have?", $n * $times);
            case 2:
                return self::typed('back', "$b has " . $n * $times . " cards. That is $times times as many as $a has. How many cards does $a have?", $n);
            case 3:
                return self::typed('together', "$a has $n cards. $b has $times times as many cards as $a. How many cards do they have together?", $n + $n * $times);
            default:
                return self::typed('more', "$a has $n cards. $b has $times times as many cards as $a. How many more cards does $b have than $a?", $n * $times - $n);
        }
    }

    private static function gen_logic(): array {
        if (self::r(1, 3) === 1) {
            // Four children in order; three clues, in any order and said either way round.
            $children = array_slice(self::shuffled(self::NAMES), 0, 4);
            [$over, $under, $asks] = self::pick([
                ['is taller than', 'is shorter than', ['Who is the tallest?', 'Who is the second tallest?', 'Who is the second shortest?', 'Who is the shortest?']],
                ['is older than', 'is younger than', ['Who is the oldest?', 'Who is the second oldest?', 'Who is the second youngest?', 'Who is the youngest?']],
                ['finished before', 'finished after', ['Who came first?', 'Who came second?', 'Who came third?', 'Who came last?']],
            ]);
            $clues = [];
            for ($i = 0; $i < 3; $i++) {
                $clues[] = self::r(1, 2) === 1 ? "{$children[$i]} $over {$children[$i + 1]}." : "{$children[$i + 1]} $under {$children[$i]}.";
            }
            $asked = self::r(0, 3);
            $options = $children;
            sort($options);
            return self::choose('order ' . $asked, implode(' ', self::shuffled($clues)) . ' ' . $asks[$asked], $options, (int)array_search($children[$asked], $options, true));
        }
        // Three children, three things, one each ($one has $x, $two has $y, $three has $z), told only by who does NOT have what.
        [$one, $two, $three] = array_slice(self::shuffled(self::NAMES), 0, 3);
        [$things, $lead, $noun] = self::pick([
            [['cat', 'dog', 'fish'], 'each have a different pet: a cat, a dog and a fish', ''],
            [['kite', 'ball', 'drum'], 'each have a different toy: a kite, a ball and a drum', ''],
            [['red', 'blue', 'green'], 'each have a hat of a different color: red, blue and green', ' hat'],
        ]);
        [$x, $y, $z] = self::shuffled($things);
        $names = [$one, $two, $three];
        sort($names);
        $clues = self::shuffled(["$two does not have the $x$noun.", "$three does not have the $x$noun.", "$two does not have the $z$noun."]);
        $start = implode(', ', array_slice($names, 0, 2)) . ' and ' . $names[2] . " $lead. " . implode(' ', $clues) . ' ';
        if (self::r(1, 2) === 1) {
            [$thing, $who] = self::pick([[$x, $one], [$y, $two], [$z, $three]]);
            return self::choose('who', $start . "Who has the $thing$noun?", $names, (int)array_search($who, $names, true));
        }
        [$who, $thing] = self::pick([[$one, $x], [$two, $y], [$three, $z]]);
        return self::choose('what', $start . "What does $who have?", $things, (int)array_search($thing, $things, true));
    }

    private static function gen_ways(): array {
        switch (self::r(1, 5)) {
            case 1:
                $children = array_slice(self::shuffled(self::NAMES), 0, 3);
                sort($children);
                return self::typed('line', "{$children[0]}, {$children[1]} and {$children[2]} stand in a line. In how many different orders can they stand?", 6);
            case 2:
                $cards = array_slice(self::shuffled([0, 1, 2, 3, 4, 5, 6, 7, 8, 9]), 0, 3);
                sort($cards);
                return self::typed(in_array(0, $cards, true) ? 'cards with zero' : 'cards', "You have cards with the digits {$cards[0]}, {$cards[1]} and {$cards[2]}. How many different three-digit numbers can you make, using each card once? (A number cannot start with 0.)",
                    in_array(0, $cards, true) ? 4 : 6);
            case 3:
                $n = self::r(3, 6);
                return self::typed('pairs', "$n children play a game where every child plays every other child once. How many games are played?", intdiv($n * ($n - 1), 2));
            case 4:
                $cents = 5 * self::r(3, 10);
                return self::typed('coins', "In how many different ways can you make {$cents}¢ using only nickels and dimes?", intdiv($cents, 10) + 1);
            default:
                [$top, $bottom] = self::pick([[3, 3], [2, 4], [4, 2], [3, 4], [4, 3], [4, 4]]);
                return self::typed('rows', "The top row is $top hats. The bottom row is $bottom shirts. You wear one hat and one shirt. How many different ways can you dress?", $top * $bottom, FirstGradeFigures::twoRows($top, $bottom));
        }
    }
}
