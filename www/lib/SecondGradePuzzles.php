<?php
declare(strict_types=1);

require_once __DIR__ . '/FirstGradeFigures.php';

/**
 * The second grade curriculum of the Puzzle Game ('g2' in
 * PuzzleGameSkills::CURRICULA): its levels, and the puzzles made for them.
 *
 * Like the first grade set (FirstGradePuzzles) it is laid out for a small
 * child and plays by the gentle rules set on the curriculum: three right
 * answers a level, two tries a puzzle, no time added for a wrong answer.
 * About three quarters of its levels are pictures (FirstGradeFigures: arrays,
 * base-ten blocks, rulers, bar graphs, fraction shapes, clocks to five
 * minutes); the last few are short word problems, which a second grader can
 * read, or have read to them by the page's "Read it to me".
 *
 * TO ADD A LEVEL: add it to SKILLS and write gen_{key without the prefix}().
 * Never rename or reuse a key. A puzzle is what FirstGradePuzzles describes.
 */
final class SecondGradePuzzles {

    /** Every key starts with this, which no other skill's key does. */
    public const PREFIX = 'p2_';

    /** Tries at one puzzle. */
    public const TRIES = 2;

    /** @var array<string,array{title:string,trick:string}> */
    public const SKILLS = [
        'p2_arrays' => ['title' => 'Rows and columns', 'trick' => 'Count how many are in one row, then count by that number once for each row.'],
        'p2_equal_groups' => ['title' => 'Equal groups', 'trick' => 'Equal groups all have the same number. To share fairly, deal them out one at a time, like cards.'],
        'p2_odd_even' => ['title' => 'Odd and even', 'trick' => 'Even numbers can be split into pairs with none left over. Look at the ones digit: 0, 2, 4, 6, 8 are even.'],
        'p2_place_value' => ['title' => 'Hundreds, tens and ones', 'trick' => 'A big square is 100, a rod is 10, a small cube is 1. Count the hundreds, then the tens, then the ones.'],
        'p2_compare' => ['title' => 'Biggest and smallest', 'trick' => 'Look at the hundreds first. If they are the same look at the tens, then the ones.'],
        'p2_number_line' => ['title' => 'Jumps of ten', 'trick' => 'A jump of ten lands on the same ones digit, one ten further along.'],
        'p2_patterns' => ['title' => 'The missing number', 'trick' => 'Find two numbers side by side. How far apart are they? Every step is the same size.'],
        'p2_balance' => ['title' => 'Balance scales', 'trick' => 'When the scale is level, both sides add up to the same number.'],
        'p2_coins' => ['title' => 'Coins', 'trick' => 'Start with the quarters (25), then the dimes (10), then the nickels (5), then the pennies (1).'],
        'p2_clock' => ['title' => 'Tell the time', 'trick' => 'The long hand counts minutes by fives: at the 1 it is 5 minutes, at the 2 it is 10. The short hand shows the hour it has passed.'],
        'p2_ruler' => ['title' => 'Measuring', 'trick' => 'Count the spaces between the two ends, not the marks. If a bar does not start at 0, take the start away from the end.'],
        'p2_bar_graph' => ['title' => 'Bar graphs', 'trick' => 'Read the top of each bar across to the number at the side.'],
        'p2_fractions' => ['title' => 'Halves, thirds and fourths', 'trick' => '2 equal parts are halves, 3 are thirds, 4 are fourths. The parts must all be the same size.'],
        'p2_shapes' => ['title' => 'Sides and corners', 'trick' => 'Count the sides of one shape, then add that number once for each shape.'],
        'p2_cubes' => ['title' => 'Cube towers', 'trick' => 'Find the tallest tower first, then see how far each other tower is from it.'],
        'p2_stories' => ['title' => 'Story problems', 'trick' => 'Do one step at a time. Write down the number you have after each step.'],
        'p2_how_many_more' => ['title' => 'How many more', 'trick' => '"How many more" means: find the difference. Count up from the smaller number to the bigger one.'],
        'p2_logic' => ['title' => 'Who has what', 'trick' => 'Start with what you know for sure. Then cross out what is no longer possible.'],
        'p2_ways' => ['title' => 'How many ways', 'trick' => 'Make a list, in order, so that you miss none and count none twice.'],
        'p2_mystery' => ['title' => 'Mystery number', 'trick' => 'Use one clue to make a short list of numbers. Use the next clue to choose from the list.'],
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
            throw new InvalidArgumentException('There is no second grade puzzle level called ' . $skill . '.');
        }
        $puzzle = self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
        $puzzle['skill'] = $skill;
        return $puzzle;
    }

    /** A puzzle answered by typing a number. */
    private static function typed(string $kind, string $prompt, int $answer, ?string $figure = null): array {
        return ['prompt' => $prompt, 'answer' => (string)$answer, 'show' => (string)$answer, 'tries' => self::TRIES, 'kind' => $kind]
             + ($figure !== null ? ['figure' => $figure] : []);
    }

    /** A puzzle answered by tapping one of $options; $right is the place of the right one, from 0. @param string[] $options */
    private static function choose(string $kind, string $prompt, array $options, int $right, ?string $figure = null): array {
        return ['prompt' => $prompt, 'answer' => chr(65 + $right), 'show' => $options[$right], 'tries' => self::TRIES, 'kind' => $kind, 'choices' => array_values($options)]
             + ($figure !== null ? ['figure' => $figure] : []);
    }

    // ---- Groups and numbers -------------------------------------------------------

    private static function gen_arrays(): array {
        $rows = self::r(2, 5);
        $cols = self::r(2, 6);
        $figure = FirstGradeFigures::dotArray($rows, $cols);
        switch ($rows >= 3 ? self::r(1, 3) : self::r(1, 2)) {
            case 1:
                return self::typed('total', 'How many dots are there?', $rows * $cols, $figure);
            case 2:
                return self::typed('one more row', 'One more row of dots is added. How many dots are there then?', ($rows + 1) * $cols, $figure);
            default:
                return self::typed('two rows', 'How many dots are in the top 2 rows?', 2 * $cols, $figure);
        }
    }

    private static function gen_equal_groups(): array {
        $groups = self::r(2, 5);
        $each = self::r(2, 5);
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('in all', 'How many dots are there in all?', $groups * $each, FirstGradeFigures::groups($groups, $each));
            case 2:
                return self::typed('share', "Share these dots fairly among $groups children. How many dots does each child get?", $each, FirstGradeFigures::dots($groups * $each));
            default:
                return self::typed('make groups', "Put these dots in groups of $each. How many groups can you make?", $groups, FirstGradeFigures::dots($groups * $each));
        }
    }

    private static function gen_odd_even(): array {
        if (self::r(1, 3) === 1) {
            $n = self::r(5, 19);
            return self::choose('dots', 'Is the number of dots odd or even?', ['Odd', 'Even'], $n % 2 === 1 ? 0 : 1, FirstGradeFigures::dots($n));
        }
        $odd = self::r(1, 2) === 1;
        // Three numbers, one of them of the kind asked for.
        $numbers = [2 * self::r(5, 49) + (int)$odd];
        while (count($numbers) < 3) {
            $n = 2 * self::r(5, 49) + (int)!$odd;
            if (!in_array($n, $numbers, true)) {
                $numbers[] = $n;
            }
        }
        $right = $numbers[0];
        $numbers = self::shuffled($numbers);
        return self::choose($odd ? 'odd' : 'even', 'Which of these numbers is ' . ($odd ? 'odd' : 'even') . '?', array_map('strval', $numbers), (int)array_search($right, $numbers, true));
    }

    private static function gen_place_value(): array {
        $kind = self::pick(['two digits', 'three digits', 'three digits', 'no tens', 'no ones']);
        $h = $kind === 'two digits' ? 0 : self::r(1, 3);
        $t = $kind === 'no tens' ? 0 : self::r(1, 9);
        $o = $kind === 'no ones' ? 0 : self::r(1, 9);
        return self::typed($kind, 'What number do the blocks show?', 100 * $h + 10 * $t + $o, FirstGradeFigures::baseTen($h, $t, $o));
    }

    private static function gen_compare(): array {
        // Three numbers made of the same three digits.
        do {
            $digits = [self::r(1, 9), self::r(1, 9), self::r(0, 9)];
        } while (count(array_unique($digits)) < 3);
        [$a, $b, $c] = $digits;
        $numbers = array_slice(self::shuffled([100 * $a + 10 * $b + $c, 100 * $a + 10 * $c + $b, 100 * $b + 10 * $a + $c, 100 * $b + 10 * $c + $a]), 0, 3);
        $sorted = $numbers;
        sort($sorted);
        [$kind, $ask, $right] = self::pick([
            ['biggest', 'Which number is the biggest?', $sorted[2]], ['smallest', 'Which number is the smallest?', $sorted[0]],
            ['middle', 'Put the numbers in order. Which one is in the middle?', $sorted[1]],
        ]);
        return self::choose($kind, $ask, array_map('strval', $numbers), (int)array_search($right, $numbers, true));
    }

    private static function gen_number_line(): array {
        switch (self::r(1, 3)) {
            case 1:
                $at = 5 * self::r(0, 12);
                $tens = self::r(2, intdiv(100 - $at, 10));
                return self::typed('forward', "The frog makes $tens jumps of ten forward. Where does it land?", $at + 10 * $tens, FirstGradeFigures::numberLineTens($at));
            case 2:
                $at = 5 * self::r(8, 20);
                $tens = self::r(2, min(6, intdiv($at, 10)));
                return self::typed('back', "The frog makes $tens jumps of ten back. Where does it land?", $at - 10 * $tens, FirstGradeFigures::numberLineTens($at));
            default:
                $at = 10 * self::r(1, 6);
                $forward = 10 * self::r(2, 3);
                return self::typed('both', "The frog jumps forward $forward, then back 5. Where does it land?", $at + $forward - 5, FirstGradeFigures::numberLineTens($at));
        }
    }

    private static function gen_patterns(): array {
        $step = self::pick([2, 3, 4, 5, 10, 25, 100, -2, -3, -5, -10, -100]);
        $first = $step > 0 ? self::r(1, abs($step) >= 25 ? 500 : 120) : self::r(-4 * $step + 1, abs($step) === 100 ? 990 : 200);
        if (abs($step) === 25) {
            $first -= $first % 25;
        }
        $hidden = self::r(2, 4);
        $cells = [];
        for ($i = 0; $i < 5; $i++) {
            $cells[] = $i === $hidden ? '?' : (string)($first + $i * $step);
        }
        return self::typed('step ' . $step, 'What number is missing?', $first + $hidden * $step, FirstGradeFigures::numberBoxes($cells));
    }

    private static function gen_balance(): array {
        $prompt = 'The scale is level. What number is hiding?';
        $n = static fn(): int => self::pick([5 * self::r(2, 9), self::r(11, 45)]);
        switch (self::r(1, 3)) {
            case 1:
                $a = $n();
                $x = $n();
                return self::typed('part', $prompt, $x, FirstGradeFigures::balance(self::shuffled([(string)$a, '?']), [(string)($a + $x)]));
            case 2:
                $a = $n();
                $b = $n();
                return self::typed('whole', $prompt, $a + $b, FirstGradeFigures::balance([(string)$a, (string)$b], ['?']));
            default:
                $a = $n();
                $b = $n();
                $c = self::r(5, $a + $b - 5);
                return self::typed('both sides', $prompt, $a + $b - $c, FirstGradeFigures::balance([(string)$a, (string)$b], self::shuffled([(string)$c, '?'])));
        }
    }

    // ---- Money, time and measuring ------------------------------------------------

    private static function gen_coins(): array {
        do {
            $coins = [];
            for ($i = self::r(3, 6); $i > 0; $i--) {
                $coins[] = self::pick([25, 25, 10, 10, 5, 1]);
            }
        } while (array_sum($coins) > 100 || max($coins) < 10);
        rsort($coins);
        $figure = FirstGradeFigures::coins($coins);
        $total = array_sum($coins);
        if ($total >= 20 && self::r(1, 3) === 1) {
            $price = self::r(5, $total - 3);
            return self::typed('left over', "You have these coins and spend {$price}¢. How many cents do you have left?", $total - $price, $figure);
        }
        return self::typed(in_array(25, $coins, true) ? 'with quarters' : 'no quarters', 'How many cents is this?', $total, $figure);
    }

    private static function time(int $hour, int $minute): string {
        return $hour . ':' . str_pad((string)$minute, 2, '0', STR_PAD_LEFT);
    }

    private static function gen_clock(): array {
        $hour = self::r(1, 12);
        $minute = 5 * self::r(0, 11);
        $right = self::time($hour, $minute);
        // The mistakes children make: reading the long hand's number as minutes, taking the hour the short hand is nearest, swapping the hands.
        $wrong = [self::time($hour % 12 + 1, $minute), self::time(($hour + 10) % 12 + 1, $minute), self::time($hour, ($minute + 30) % 60)];
        if ($minute > 0) {
            $wrong[] = self::time(intdiv($minute, 5), 5 * ($hour % 12));
        }
        $options = [$right];
        foreach (self::shuffled($wrong) as $time) {
            if (count($options) < 3 && !in_array($time, $options, true)) {
                $options[] = $time;
            }
        }
        $options = self::shuffled($options);
        return self::choose(in_array($minute, [0, 30], true) ? 'hour or half' : (in_array($minute, [15, 45], true) ? 'quarter' : 'five minutes'),
            'What time is it?', $options, (int)array_search($right, $options, true), FirstGradeFigures::clock($hour, $minute));
    }

    private static function gen_ruler(): array {
        switch (self::r(1, 3)) {
            case 1:
                $to = self::r(3, 12);
                return self::typed('from zero', 'How many units long is the red bar?', $to, FirstGradeFigures::ruler([[0, $to]]));
            case 2:
                $from = self::r(1, 6);
                $to = self::r($from + 2, 12);
                return self::typed('not from zero', 'How many units long is the red bar?', $to - $from, FirstGradeFigures::ruler([[$from, $to]]));
            default:
                do {
                    $red = [self::r(0, 4), self::r(6, 12)];
                    $blue = [self::r(0, 6), self::r(5, 12)];
                    $difference = ($red[1] - $red[0]) - ($blue[1] - $blue[0]);
                } while ($blue[1] - $blue[0] < 2 || $difference === 0);
                return self::typed('two bars', 'How many units longer is the ' . ($difference > 0 ? 'red bar than the blue' : 'blue bar than the red') . ' bar?', abs($difference), FirstGradeFigures::ruler([$red, $blue]));
        }
    }

    private static function gen_bar_graph(): array {
        $labels = self::pick([['Apples', 'Pears', 'Plums', 'Kiwis'], ['Cats', 'Dogs', 'Fish', 'Birds'], ['Red', 'Blue', 'Green', 'Pink'], ['Soccer', 'Tag', 'Chess', 'Swim']]);
        do {
            $values = [self::r(1, 9), self::r(1, 9), self::r(1, 9), self::r(1, 9)];
        } while (count(array_unique($values)) < 4);
        $figure = FirstGradeFigures::barGraph($labels, $values);
        [$i, $j] = array_slice(self::shuffled([0, 1, 2, 3]), 0, 2);
        switch (self::r(1, 4)) {
            case 1:
                $most = self::r(1, 2) === 1;
                return self::choose($most ? 'most' : 'fewest', 'Which bar shows the ' . ($most ? 'most' : 'fewest') . '?', $labels, (int)array_search($most ? max($values) : min($values), $values, true), $figure);
            case 2:
                if ($values[$i] < $values[$j]) {
                    [$i, $j] = [$j, $i];
                }
                return self::typed('how many more', "How many more is the bar for {$labels[$i]} than the bar for {$labels[$j]}?", $values[$i] - $values[$j], $figure);
            case 3:
                return self::typed('two bars', "How many do the bars for {$labels[$i]} and {$labels[$j]} show together?", $values[$i] + $values[$j], $figure);
            default:
                return self::typed('all', 'How many do all four bars show together?', array_sum($values), $figure);
        }
    }

    // ---- Shapes -------------------------------------------------------------------

    private static function gen_fractions(): array {
        $shape = self::pick(['circle', 'bar']);
        $parts = self::r(2, 4);
        $names = [2 => 'one half', 3 => 'one third', 4 => 'one fourth'];
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('parts', 'How many equal parts is the shape cut into?', $parts, FirstGradeFigures::fraction($shape, $parts, self::r(0, $parts - 1)));
            case 2:
                return self::choose('name', 'How much of the shape is colored?', array_values($names), $parts - 2, FirstGradeFigures::fraction($shape, $parts, 1));
            default:
                $parts = self::r(3, 4);
                $shaded = self::r(1, $parts - 1);
                return self::typed('how many', 'How many ' . ($parts === 3 ? 'thirds' : 'fourths') . ' of the shape are colored?', $shaded, FirstGradeFigures::fraction($shape, $parts, $shaded));
        }
    }

    /** How many sides (and corners) each shape has, and what several of them are called. */
    public const SIDES = ['triangle' => [3, 'triangles'], 'square' => [4, 'squares'], 'rectangle' => [4, 'rectangles'], 'pentagon' => [5, 'pentagons'], 'hexagon' => [6, 'hexagons'], 'octagon' => [8, 'octagons']];

    private static function gen_shapes(): array {
        $kinds = array_keys(self::SIDES);
        if (self::r(1, 3) === 1) {
            [$one, $two, $three] = self::shuffled($kinds);
            return self::typed('different', 'How many sides do the three shapes have in all?', self::SIDES[$one][0] + self::SIDES[$two][0] + self::SIDES[$three][0], FirstGradeFigures::polygons([$one, $two, $three]));
        }
        $kind = self::pick($kinds);
        $n = self::r(2, 4);
        $what = self::r(1, 2) === 1 ? 'sides' : 'corners';
        return self::typed($what, "How many $what do these $n " . self::SIDES[$kind][1] . ' have in all?', $n * self::SIDES[$kind][0], FirstGradeFigures::polygons(array_fill(0, $n, $kind)));
    }

    private static function gen_cubes(): array {
        do {
            $heights = [];
            for ($i = self::r(4, 5); $i > 0; $i--) {
                $heights[] = self::r(1, 6);
            }
        } while (max($heights) === min($heights));
        $figure = FirstGradeFigures::towers($heights);
        switch (self::r(1, 3)) {
            case 1:
                return self::typed('fill up', 'How many more cubes do you need to make every tower as tall as the tallest?', max($heights) * count($heights) - array_sum($heights), $figure);
            case 2:
                return self::typed('take away', 'How many cubes must you take away to make every tower as short as the shortest?', array_sum($heights) - min($heights) * count($heights), $figure);
            default:
                return self::typed('in all', 'How many cubes are there in all?', array_sum($heights), $figure);
        }
    }

    // ---- Stories and logic --------------------------------------------------------

    private static function gen_stories(): array {
        [$a, $b] = array_slice(self::shuffled(self::NAMES), 0, 2);
        switch (self::r(1, 4)) {
            case 1:
                $start = self::r(25, 70);
                $away = self::r(5, 20);
                $more = self::r(3, 25);
                return self::typed('gave and got', "$a had $start stickers. $a gave away $away and then got $more more. How many stickers does $a have now?", $start - $away + $more);
            case 2:
                $start = self::r(30, 80);
                $first = self::r(5, 15);
                $second = self::r(4, 14);
                return self::typed('two away', "There were $start birds in a tree. $first flew away, and then $second more flew away. How many birds are left?", $start - $first - $second);
            case 3:
                $has = self::r(12, 40);
                $more = self::r(3, 15);
                return self::typed('together', "$a has $has marbles. $b has $more more marbles than $a. How many marbles do they have together?", 2 * $has + $more);
            default:
                $start = self::r(20, 50);
                $off = self::r(4, 18);
                $on = self::r(3, 20);
                return self::typed('bus', "A bus had $start people on it. At a stop $off people got off and $on got on. How many people are on the bus now?", $start - $off + $on);
        }
    }

    private static function gen_how_many_more(): array {
        [$a, $b] = array_slice(self::shuffled(self::NAMES), 0, 2);
        switch (self::r(1, 3)) {
            case 1:
                $less = self::r(12, 60);
                $more = $less + self::r(4, 30);
                return self::typed('more', "$a read $more pages and $b read $less pages. How many more pages did $a read than $b?", $more - $less);
            case 2:
                $has = 5 * self::r(3, 14);
                $costs = $has + 5 * self::r(1, 8);
                return self::typed('needs', "$a has {$has}¢. A toy costs {$costs}¢. How many more cents does $a need?", $costs - $has);
            default:
                $has = self::r(15, 60);
                $fewer = self::r(4, 20);
                return self::typed('fewer', "$a has $has cards. That is $fewer fewer than $b has. How many cards does $b have?", $has + $fewer);
        }
    }

    private static function gen_logic(): array {
        [$one, $two, $three] = array_slice(self::shuffled(self::NAMES), 0, 3);
        if (self::r(1, 3) === 1) {
            // Three children in order; the two clues come in either order.
            [$over, $under, $asks] = self::pick([
                ['is taller than', 'is shorter than', ['Who is the tallest?', 'Who is in the middle?', 'Who is the shortest?']],
                ['is older than', 'is younger than', ['Who is the oldest?', 'Who is in the middle?', 'Who is the youngest?']],
                ['finished before', 'finished after', ['Who won the race?', 'Who came second?', 'Who came last?']],
            ]);
            $first = self::r(1, 2) === 1 ? "$one $over $two." : "$two $under $one.";
            $second = self::r(1, 2) === 1 ? "$two $over $three." : "$three $under $two.";
            $asked = self::r(0, 2);
            $options = [$one, $two, $three];
            sort($options);
            return self::choose('order ' . $asked, (self::r(1, 2) === 1 ? "$second $first" : "$first $second") . ' ' . $asks[$asked], $options, (int)array_search([$one, $two, $three][$asked], $options, true));
        }
        // Three children, three things, one each: $one has $x, $two has $y, $three has $z.
        [$things, $has, $lead] = self::pick([
            [['cat', 'dog', 'fish'], 'has the', 'each have a different pet: a cat, a dog and a fish'],
            [['apple', 'pear', 'plum'], 'has the', 'each have a different fruit: an apple, a pear and a plum'],
            [['red', 'blue', 'green'], 'has the', 'each have a hat of a different color: red, blue and green'],
        ]);
        [$x, $y, $z] = self::shuffled($things);
        $noun = $things[0] === 'red' ? ' hat' : '';
        $names = [$one, $two, $three];
        sort($names);
        $start = implode(', ', array_slice($names, 0, 2)) . ' and ' . $names[2] . " $lead. $two $has $y$noun. $one does not have the $z$noun. ";
        if (self::r(1, 2) === 1) {
            return self::choose('who', $start . "Who $has $z$noun?", $names, (int)array_search($three, $names, true));
        }
        return self::choose('what', $start . "What does $one have?", $things, (int)array_search($x, $things, true));
    }

    private static function gen_ways(): array {
        switch (self::r(1, 3)) {
            case 1:
                [$top, $bottom] = self::pick([[2, 3], [3, 2], [3, 3], [2, 4], [4, 2], [3, 4], [4, 3]]);
                [$tops, $bottoms, $ask] = self::pick([
                    ['hats', 'shirts', 'You wear one hat and one shirt. How many different ways can you dress?'],
                    ['cones', 'scoops', 'You pick one cone and one scoop. How many different ice creams can you make?'],
                    ['kites', 'strings', 'You pick one kite and one string. How many different ways can you pick?'],
                ]);
                return self::typed('rows', "The top row is $top $tops. The bottom row is $bottom $bottoms. $ask", $top * $bottom, FirstGradeFigures::twoRows($top, $bottom));
            case 2:
                $cards = array_slice(self::shuffled([1, 2, 3, 4, 5, 6, 7, 8, 9]), 0, self::r(2, 3));
                sort($cards);
                return self::typed('cards', 'You have cards with the digits ' . implode(', ', array_slice($cards, 0, -1)) . ' and ' . end($cards) . '. How many different two-digit numbers can you make? (Use a card only once in a number.)',
                    count($cards) * (count($cards) - 1));
            default:
                $cents = 5 * self::r(2, 6);
                return self::typed('coins', "In how many different ways can you make {$cents}¢ using only nickels and pennies?", intdiv($cents, 5) + 1);
        }
    }

    private static function gen_mystery(): array {
        switch (self::r(1, 3)) {
            case 1:
                $tens = self::r(1, 9);
                $ones = self::r(1, 9);
                return self::typed('digit sum', 'I am a number between ' . 10 * $tens . ' and ' . 10 * ($tens + 1) . '. My two digits add up to ' . ($tens + $ones) . '. What number am I?', 10 * $tens + $ones);
            case 2:
                $from = self::r(10, 95);
                $even = self::r(1, 2) === 1;
                $answer = ($from + 1) % 2 === ($even ? 0 : 1) ? $from + 1 : $from + 2;
                return self::typed('odd or even', 'I am an ' . ($even ? 'even' : 'odd') . " number. I am bigger than $from and smaller than " . ($from + 3) . '. What number am I?', $answer);
            default:
                $tens = self::r(1, 4);
                return self::r(1, 2) === 1
                    ? self::typed('double', "I am a two-digit number. My tens digit is $tens. My ones digit is double my tens digit. What number am I?", 12 * $tens)
                    : self::typed('same', 'I am a two-digit number. Both my digits are the same, and they add up to ' . 2 * $tens . '. What number am I?', 11 * $tens);
        }
    }
}
