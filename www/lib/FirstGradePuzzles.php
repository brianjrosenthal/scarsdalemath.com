<?php
declare(strict_types=1);

require_once __DIR__ . '/FirstGradeFigures.php';

/**
 * The first grade curriculum of the Puzzle Game ('g1' in
 * PuzzleGameSkills::CURRICULA): its levels, and the puzzles made for them.
 *
 * Most first graders cannot read a word problem alone, so nearly every puzzle
 * here is a picture (FirstGradeFigures) with one short sentence, and many are
 * answered by tapping one of a few answers. The rules are gentler than the
 * other curricula's, and are set in CURRICULA: three right answers finish a
 * level, a wrong answer adds no time, and every puzzle here gets two tries
 * ('tries' => 2) before its answer is shown.
 *
 * TO ADD A LEVEL: add it to SKILLS and write gen_{key without the prefix}().
 * Never rename or reuse a key: recorded times are filed under it. A level
 * needs a good many different puzzles (a round can hand out several).
 *
 * A puzzle is what PuzzleGameSkills describes: ['prompt', 'answer', 'show',
 * 'tries', and often 'figure' and 'choices']. With 'choices' the answer is
 * the letter of the right one (A, B, ...), though the page shows the choices
 * without their letters; 'choice_figures', where a puzzle has them, are small
 * pictures to show on the answers in place of their words. 'kind' names the sort of question, so that a round
 * mixes the sorts a level has.
 */
final class FirstGradePuzzles {

    /** Every key starts with this, which no other skill's key does. */
    public const PREFIX = 'p1_';

    /** Tries at one puzzle. */
    public const TRIES = 2;

    /**
     * key => what it is, in the order the levels are played. 'trick' is the one thing to know, shown on the level's page.
     * @var array<string,array{title:string,trick:string}>
     */
    public const SKILLS = [
        'p1_pattern_shapes' => ['title' => 'What comes next', 'trick' => 'Find the part that repeats. Say it out loud: circle, square, circle, square...'],
        'p1_pattern_numbers' => ['title' => 'The missing number', 'trick' => 'See how much the numbers go up or down each time. The missing one follows the same step.'],
        'p1_odd_one' => ['title' => 'Which one does not belong', 'trick' => 'Three of them are alike in some way: the same shape, the same color or the same size. Find the one that is different.'],
        'p1_more_fewer' => ['title' => 'More and fewer', 'trick' => 'Count each side. The bigger number is more, the smaller number is fewer.'],
        'p1_order' => ['title' => 'Biggest and smallest', 'trick' => 'Look at the tens first. If the tens are the same, look at the ones.'],
        'p1_pairs' => ['title' => 'Partners', 'trick' => 'Put the dots in twos. Each two is one pair. Sometimes one dot is left over.'],
        'p1_balance' => ['title' => 'Balance scales', 'trick' => 'When the scale is level, both sides add up to the same number.'],
        'p1_bonds' => ['title' => 'Number bonds', 'trick' => 'The two parts on the bottom add up to the whole on top.'],
        'p1_shape_number' => ['title' => 'Secret numbers', 'trick' => 'A shape stands for a number. The same shape is always the same number.'],
        'p1_number_line' => ['title' => 'Frog hops', 'trick' => 'Forward is toward the bigger numbers. Back is toward 0. Count one hop for each number.'],
        'p1_sides' => ['title' => 'Sides and corners', 'trick' => 'Put your finger on one corner and go around, counting each straight side until you are back.'],
        'p1_count_shapes' => ['title' => 'Count the shapes', 'trick' => 'Count slowly and go in order, row by row, so you do not count one twice.'],
        'p1_cubes' => ['title' => 'Cube towers', 'trick' => 'Count each tower, then add them up.'],
        'p1_grid_path' => ['title' => 'Ladybug walk', 'trick' => 'Count the steps across, then the steps up or down, and add them.'],
        'p1_coins' => ['title' => 'Coins', 'trick' => 'Start with the coins worth the most. Count by 10s for dimes, by 5s for nickels, then by 1s for pennies.'],
        'p1_clock' => ['title' => 'Tell the time', 'trick' => 'The short hand tells the hour. When the long hand points to 12 it is o\'clock; when it points to 6 it is half past.'],
        'p1_longer' => ['title' => 'Longer and shorter', 'trick' => 'Count the squares in each bar.'],
        'p1_who_where' => ['title' => 'Who is where', 'trick' => 'Draw it. Put the names in a row as you read each clue.'],
        'p1_ways' => ['title' => 'How many ways', 'trick' => 'Take the first top one and try it with every bottom one. Then do the same for the next.'],
    ];

    /** The colour each shape is drawn in. */
    private const SHAPE_COLORS = ['circle' => 'red', 'square' => 'blue', 'triangle' => 'green', 'star' => 'yellow', 'diamond' => 'purple'];

    private const NAMES = ['Ana', 'Ben', 'Cal', 'Dee', 'Eli', 'Fay', 'Gus', 'Ivy', 'Jon', 'Kim', 'Leo', 'Mia', 'Ned', 'Pia', 'Sam', 'Zoe'];

    /** @var ?callable(int,int):int the dice; tests swap in a seeded one */
    private static $random = null;

    /** Use $random(min, max) for every choice from now on; null goes back to real dice. For tests. */
    public static function useRandom(?callable $random): void {
        self::$random = $random;
    }

    private static function r(int $min, int $max): int {
        return self::$random !== null ? (int)(self::$random)($min, $max) : random_int($min, $max);
    }

    private static function pick(array $items) {
        return $items[self::r(0, count($items) - 1)];
    }

    /** $items in a new order. */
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

    /** The levels in order. @return string[] */
    public static function levels(): array {
        return array_keys(self::SKILLS);
    }

    /** One new puzzle for a level. */
    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no first grade puzzle level called ' . $skill . '.');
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

    // ---- Patterns ---------------------------------------------------------------

    private static function gen_pattern_shapes(): array {
        $unit = self::pick(['AB', 'AB', 'AAB', 'ABB', 'ABC', 'AABB']);
        $kinds = array_slice(self::shuffled(array_keys(self::SHAPE_COLORS)), 0, 3);      // what A, B and C are
        $shown = self::r(max(5, strlen($unit) + 2), 8);
        $at = static fn(int $i): string => $kinds[ord($unit[$i % strlen($unit)]) - 65];
        $row = [];
        for ($i = 0; $i < $shown; $i++) {
            $row[] = [$at($i), self::SHAPE_COLORS[$at($i)]];
        }
        // The answers to choose from: the three shapes, in the order SHAPES lists them.
        $options = array_values(array_intersect(array_keys(FirstGradeFigures::SHAPES), $kinds));
        // Each answer is a picture of the shape; its sign is what is read out and what "The answer was ..." says.
        return self::choose($unit, 'What comes next?', array_map(static fn(string $k): string => FirstGradeFigures::SHAPES[$k], $options),
            (int)array_search($at($shown), $options, true), FirstGradeFigures::patternRow($row))
            + ['choice_figures' => array_map(static fn(string $k): string => FirstGradeFigures::one($k, self::SHAPE_COLORS[$k]), $options)];
    }

    private static function gen_pattern_numbers(): array {
        $step = self::pick([1, 2, 5, 10, -1, -2, -10]);
        $first = $step > 0 ? self::r(0, 100 - 4 * $step) : self::r(-4 * $step, 100);
        if (abs($step) === 10 || abs($step) === 5) {
            $first -= $first % abs($step);         // count by fives and tens from a five or a ten
            $first = max($first, $step < 0 ? -4 * $step : 0);
        }
        $hidden = self::r(2, 4);
        $cells = [];
        for ($i = 0; $i < 5; $i++) {
            $cells[] = $i === $hidden ? '?' : (string)($first + $i * $step);
        }
        return self::typed('step ' . $step, 'What number is missing?', $first + $hidden * $step, FirstGradeFigures::numberBoxes($cells));
    }

    private static function gen_odd_one(): array {
        $kinds = self::shuffled(array_keys(self::SHAPE_COLORS));
        $colors = self::shuffled(array_keys(FirstGradeFigures::COLORS));
        $odd = self::r(0, 3);
        $way = self::pick(['kind', 'color', 'size']);
        $shapes = [];
        for ($i = 0; $i < 4; $i++) {
            $different = $i === $odd;
            $shapes[] = [
                $way === 'kind' && $different ? $kinds[1] : $kinds[0],
                $way === 'color' && $different ? $colors[1] : $colors[0],
                $way === 'size' && $different ? 'small' : 'big',
            ];
        }
        return self::choose($way, 'Which one does not belong?', ['1', '2', '3', '4'], $odd, FirstGradeFigures::numbered($shapes));
    }

    // ---- Number sense -----------------------------------------------------------

    private static function gen_more_fewer(): array {
        do {
            $left = self::r(1, 10);
            $right = self::r(1, 10);
        } while ($left === $right);
        $figure = FirstGradeFigures::twoGroups($left, $right);
        switch (self::r(1, 4)) {
            case 1:
                return self::choose('more', 'Which side has more dots?', ['Left', 'Right'], $left > $right ? 0 : 1, $figure);
            case 2:
                return self::choose('fewer', 'Which side has fewer dots?', ['Left', 'Right'], $left < $right ? 0 : 1, $figure);
            case 3:
                return self::typed('how many more', 'How many more dots does the bigger side have?', abs($left - $right), $figure);
            default:
                return self::typed('in all', 'How many dots are there in all?', $left + $right, $figure);
        }
    }

    private static function gen_order(): array {
        if (self::r(1, 4) === 1) {
            $n = self::r(2, 98);
            $options = self::shuffled([$n, $n + self::pick([2, 3, 10]), $n - self::pick([1, 2])]);
            return self::choose('between', 'Which number comes between ' . ($n - 1) . ' and ' . ($n + 1) . '?', array_map('strval', $options), (int)array_search($n, $options, true));
        }
        // Three numbers; often two of them are each other's digits turned around (14 and 41).
        $a = self::r(1, 8);
        $b = self::r($a + 1, 9);
        $numbers = self::r(1, 2) === 1 ? [10 * $a + $b, 10 * $b + $a] : [self::r(10, 99)];
        while (count($numbers) < 3) {
            $n = self::r(3, 99);
            if (!in_array($n, $numbers, true)) {
                $numbers[] = $n;
            }
        }
        $numbers = self::shuffled($numbers);
        $biggest = self::r(1, 2) === 1;
        return self::choose($biggest ? 'biggest' : 'smallest', 'Which number is the ' . ($biggest ? 'biggest' : 'smallest') . '?', array_map('strval', $numbers),
            (int)array_search($biggest ? max($numbers) : min($numbers), $numbers, true));
    }

    private static function gen_pairs(): array {
        $n = self::r(3, 15);
        $figure = FirstGradeFigures::dots($n);
        return self::r(1, 2) === 1
            ? self::typed('pairs', 'Put the dots in twos. How many pairs can you make?', intdiv($n, 2), $figure)
            : self::choose('left over', 'Put the dots in twos. How many dots are left over?', ['0', '1'], $n % 2, $figure);
    }

    // ---- Number puzzles ---------------------------------------------------------

    private static function gen_balance(): array {
        $prompt = 'The scale is level. What number is hiding?';
        switch (self::r(1, 3)) {
            case 1:     // a + ? = c
                $a = self::r(1, 9);
                $x = self::r(1, 9);
                return self::typed('part', $prompt, $x, FirstGradeFigures::balance(self::shuffled([(string)$a, '?']), [(string)($a + $x)]));
            case 2:     // a + b = ?
                $a = self::r(1, 9);
                $b = self::r(1, 9);
                return self::typed('whole', $prompt, $a + $b, FirstGradeFigures::balance([(string)$a, (string)$b], ['?']));
            default:    // a + b = c + ?
                $a = self::r(2, 9);
                $b = self::r(2, 9);
                $c = self::r(1, $a + $b - 1);
                return self::typed('both sides', $prompt, $a + $b - $c, FirstGradeFigures::balance([(string)$a, (string)$b], self::shuffled([(string)$c, '?'])));
        }
    }

    private static function gen_bonds(): array {
        $a = self::r(1, 10);
        $b = self::r(1, 10);
        if (self::r(1, 3) === 1) {
            return self::typed('whole', 'What number is missing?', $a + $b, FirstGradeFigures::bond('?', (string)$a, (string)$b));
        }
        return self::typed('part', 'What number is missing?', $b, self::r(1, 2) === 1
            ? FirstGradeFigures::bond((string)($a + $b), (string)$a, '?')
            : FirstGradeFigures::bond((string)($a + $b), '?', (string)$a));
    }

    private static function gen_shape_number(): array {
        [$one, $two] = self::shuffled(array_values(FirstGradeFigures::SHAPES));
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(1, 10);
                return self::typed('double', "$one + $one = " . 2 * $n . "\nWhat number is $one?", $n);
            case 2:
                $n = self::r(1, 9);
                $a = self::r(1, 9);
                return self::typed('one', "$one + $a = " . ($n + $a) . "\nWhat number is $one?", $n);
            case 3:
                $n = self::r(1, 9);
                $a = self::r($n + 1, 12);
                return self::typed('take away', "$a − $one = " . ($a - $n) . "\nWhat number is $one?", $n);
            default:
                $n = self::r(1, 6);
                $m = self::r(1, 9);
                return self::typed('two shapes', "$one + $one = " . 2 * $n . "\n$one + $two = " . ($n + $m) . "\nWhat number is $two?", $m);
        }
    }

    private static function gen_number_line(): array {
        $max = 20;
        switch (self::r(1, 3)) {
            case 1:
                $at = self::r(0, 14);
                $hops = self::r(2, min(6, $max - $at));
                return self::typed('forward', "The frog hops forward $hops. Where does it land?", $at + $hops, FirstGradeFigures::numberLine($max, $at));
            case 2:
                $at = self::r(5, 20);
                $hops = self::r(2, min(6, $at));
                return self::typed('back', "The frog hops back $hops. Where does it land?", $at - $hops, FirstGradeFigures::numberLine($max, $at));
            default:
                $at = self::r(2, 12);
                $forward = self::r(3, 6);
                $back = self::r(1, $forward - 1);
                return self::typed('both', "The frog hops forward $forward, then back $back. Where does it land?", $at + $forward - $back, FirstGradeFigures::numberLine($max, $at));
        }
    }

    // ---- Shapes and space -------------------------------------------------------

    /** How many sides (and corners) each shape with straight sides has. */
    public const SIDES = ['triangle' => 3, 'square' => 4, 'rectangle' => 4, 'diamond' => 4, 'pentagon' => 5, 'hexagon' => 6, 'octagon' => 8];

    private static function gen_sides(): array {
        $kinds = array_keys(self::SIDES);
        if (self::r(1, 3) === 1) {
            [$one, $two] = self::shuffled($kinds);
            return self::typed('two shapes', 'How many sides do the two shapes have in all?', self::SIDES[$one] + self::SIDES[$two], FirstGradeFigures::polygons([$one, $two]));
        }
        $kind = self::pick($kinds);
        return self::r(1, 2) === 1
            ? self::typed('sides', 'How many sides does this shape have?', self::SIDES[$kind], FirstGradeFigures::polygons([$kind]))
            : self::typed('corners', 'How many corners does this shape have?', self::SIDES[$kind], FirstGradeFigures::polygons([$kind]));
    }

    private static function gen_count_shapes(): array {
        $kinds = array_slice(self::shuffled(array_keys(self::SHAPE_COLORS)), 0, 3);
        $colors = array_slice(self::shuffled(array_keys(FirstGradeFigures::COLORS)), 0, 3);
        $shapes = [];
        $total = self::r(6, 12);
        for ($i = 0; $i < $total; $i++) {
            $shapes[] = [self::pick($kinds), self::pick($colors)];
        }
        $figure = FirstGradeFigures::scatter($shapes, array_slice(self::shuffled(range(0, 14)), 0, $total));
        $count = static fn(int $part, string $what): int => count(array_filter($shapes, static fn(array $s): bool => $s[$part] === $what));
        switch (self::r(1, 3)) {
            case 1:
                $kind = $shapes[0][0];
                return self::typed('kind', 'How many ' . ($kind === 'square' ? 'squares' : $kind . 's') . ' are there?', $count(0, $kind), $figure);
            case 2:
                $color = $shapes[0][1];
                return self::typed('color', "How many shapes are $color?", $count(1, $color), $figure);
            default:
                $kind = $shapes[0][0];
                return self::typed('not', 'How many shapes are NOT ' . ($kind === 'square' ? 'squares' : $kind . 's') . '?', $total - $count(0, $kind), $figure);
        }
    }

    private static function gen_cubes(): array {
        $heights = [];
        for ($i = self::r(3, 4); $i > 0; $i--) {
            $heights[] = self::r(1, 5);
        }
        $figure = FirstGradeFigures::towers($heights);
        switch (max($heights) === min($heights) ? 1 : self::r(1, 3)) {
            case 1:
                return self::typed('in all', 'How many cubes are there in all?', array_sum($heights), $figure);
            case 2:
                return self::typed('difference', 'How many more cubes does the tallest tower have than the shortest?', max($heights) - min($heights), $figure);
            default:
                return self::typed('fill up', 'How many more cubes do you need to make every tower as tall as the tallest?', max($heights) * count($heights) - array_sum($heights), $figure);
        }
    }

    private static function gen_grid_path(): array {
        do {
            $bug = [self::r(0, 5), self::r(0, 3)];
            $house = [self::r(0, 5), self::r(0, 3)];
            $steps = abs($bug[0] - $house[0]) + abs($bug[1] - $house[1]);
        } while ($steps < 2);
        return self::typed($bug[0] === $house[0] || $bug[1] === $house[1] ? 'straight' : 'turn',
            'The ladybug walks home one square at a time: across, up or down. What is the fewest steps she can take?', $steps, FirstGradeFigures::grid(6, 4, $bug, $house));
    }

    // ---- Everyday math ----------------------------------------------------------

    private static function gen_coins(): array {
        do {
            $coins = [];
            for ($i = self::r(2, 5); $i > 0; $i--) {
                $coins[] = self::pick([1, 1, 5, 5, 10]);
            }
        } while (array_sum($coins) > 40 || count(array_unique($coins)) === 1 && $coins[0] === 1 && count($coins) < 3);
        rsort($coins);
        return self::typed(implode('+', array_unique($coins)), 'How many cents is this?', array_sum($coins), FirstGradeFigures::coins(self::r(1, 3) === 1 ? self::shuffled($coins) : $coins));
    }

    /** "3:00", "3:30" */
    private static function time(int $hour, int $minute): string {
        return $hour . ':' . ($minute === 0 ? '00' : '30');
    }

    private static function gen_clock(): array {
        $hour = self::r(1, 12);
        $minute = self::pick([0, 0, 30]);
        // The other answers are the mistakes children make: the wrong half, and the hour next door.
        $next = $hour % 12 + 1;
        $before = ($hour + 10) % 12 + 1;
        $options = self::shuffled([self::time($hour, $minute), self::time($hour, 30 - $minute), self::time($minute === 30 ? $next : $before, $minute)]);
        return self::choose($minute === 0 ? 'o\'clock' : 'half past', 'What time is it?', $options, (int)array_search(self::time($hour, $minute), $options, true), FirstGradeFigures::clock($hour, $minute));
    }

    private static function gen_longer(): array {
        $lengths = array_slice(self::shuffled(range(2, 9)), 0, 3);
        $figure = FirstGradeFigures::bars($lengths);
        $letters = ['A', 'B', 'C'];
        switch (self::r(1, 4)) {
            case 1:
                return self::choose('longest', 'Which bar is the longest?', $letters, (int)array_search(max($lengths), $lengths, true), $figure);
            case 2:
                return self::choose('shortest', 'Which bar is the shortest?', $letters, (int)array_search(min($lengths), $lengths, true), $figure);
            case 3:
                $i = self::r(0, 2);
                return self::typed('how long', 'How many squares long is bar ' . $letters[$i] . '?', $lengths[$i], $figure);
            default:
                [$i, $j] = array_slice(self::shuffled([0, 1, 2]), 0, 2);
                if ($lengths[$i] < $lengths[$j]) {
                    [$i, $j] = [$j, $i];
                }
                return self::typed('how much longer', 'How many squares longer is bar ' . $letters[$i] . ' than bar ' . $letters[$j] . '?', $lengths[$i] - $lengths[$j], $figure);
        }
    }

    // ---- Logic ------------------------------------------------------------------

    private static function gen_who_where(): array {
        // Three children in order: $top, $middle, $bottom (first in line / tallest / oldest comes first).
        [$top, $middle, $bottom] = array_slice(self::shuffled(self::NAMES), 0, 3);
        [$over, $under, $asks] = self::pick([
            ['is in front of', 'is behind', ['top' => 'Who is first in line?', 'middle' => 'Who is in the middle of the line?', 'bottom' => 'Who is last in line?']],
            ['is taller than', 'is shorter than', ['top' => 'Who is the tallest?', 'middle' => 'Who is in the middle?', 'bottom' => 'Who is the shortest?']],
            ['is older than', 'is younger than', ['top' => 'Who is the oldest?', 'middle' => 'Who is in the middle?', 'bottom' => 'Who is the youngest?']],
        ]);
        // Each clue is said one of two ways, and the two clues come in either order.
        $first = self::r(1, 2) === 1 ? "$top $over $middle." : "$middle $under $top.";
        $second = self::r(1, 2) === 1 ? "$middle $over $bottom." : "$bottom $under $middle.";
        $clues = self::r(1, 2) === 1 ? "$first $second" : "$second $first";
        $asked = self::pick(['top', 'top', 'middle', 'bottom', 'bottom']);
        $options = [$top, $middle, $bottom];
        sort($options);
        return self::choose($over . ' ' . $asked, $clues . ' ' . $asks[$asked], $options, (int)array_search(['top' => $top, 'middle' => $middle, 'bottom' => $bottom][$asked], $options, true));
    }

    private static function gen_ways(): array {
        [$top, $bottom] = self::pick([[2, 2], [2, 3], [3, 2], [3, 2], [2, 3], [2, 4], [4, 2], [3, 3]]);
        [$tops, $bottoms, $ask] = self::pick([
            ['hats', 'shirts', 'You wear one hat and one shirt. How many different ways can you dress?'],
            ['cones', 'scoops', 'You pick one cone and one scoop. How many different ice creams can you make?'],
            ['kites', 'strings', 'You pick one kite and one string. How many different ways can you pick?'],
        ]);
        return self::typed("$top by $bottom", "The top row is $top $tops. The bottom row is $bottom $bottoms. $ask", $top * $bottom, FirstGradeFigures::twoRows($top, $bottom));
    }
}
