<?php
declare(strict_types=1);

require_once __DIR__ . '/SixthGradeFigures.php';
require_once __DIR__ . '/AmcFigures.php';

/**
 * The "6th Grade Puzzles" of the Puzzle Game ('g6' in
 * PuzzleGameSkills::CURRICULA): a short bridge between the 4th–6th Grade
 * Puzzles and AMC 8–10, holding what the first assumes too little of and
 * the second takes for granted: probability, angles, solid shapes, counting
 * by careful lists and with conditions, and reading charts. It ends with a
 * bank of harder hand-written problems and a mixed set with five answers to
 * choose from. Every level is open from the start.
 *
 * The rules are the game's usual ones (five right answers, three tries, a
 * minute for a wrong answer), except: the challenge level is three right
 * answers ('goal'), and a mixed-set problem gets one try.
 *
 * TO ADD A LEVEL: add it to SKILLS and write gen_{key without the prefix}().
 * Never rename or reuse a key. PuzzleGameSkills supplies the dice and the
 * helpers (r(), pick(), names(), whole(), fraction()).
 * CHALLENGES is written by hand and nothing re-derives it in general (the
 * tests re-count the ones that can be counted): work a new one out twice.
 */
final class SixthGradePuzzles {

    /** Every key starts with this, which no other skill's key does. */
    public const PREFIX = 'g6_';

    /**
     * key => what it is, in the order the levels are listed. 'trick' is the one thing to know.
     * 'mixed': a set drawn from the other levels, with five answers to choose from. 'goal': right answers that finish it, where not the usual five.
     * @var array<string,array{title:string,trick:string,mixed?:bool,goal?:int}>
     */
    public const SKILLS = [
        'g6_probability' => ['title' => 'Probability', 'trick' => 'Probability is the number of ways it can happen over the number of things that can happen, when each is as likely as the next. Write it as a fraction.'],
        'g6_angles' => ['title' => 'Angles', 'trick' => 'The angles on a straight line add to 180°, and so do the three angles of a triangle. The angles all the way around a point add to 360°.'],
        'g6_solids' => ['title' => 'Solid shapes', 'trick' => 'The volume of a box is length × width × height. On a painted cube, the corner cubes have 3 painted faces, the other edge cubes 2, the other face cubes 1.'],
        'g6_lists' => ['title' => 'Organized lists', 'trick' => 'When you cannot just multiply, make a list, and go in order (smallest first) so that you miss none and count none twice.'],
        'g6_conditions' => ['title' => 'Counting with a condition', 'trick' => 'Fill the place with the condition first, then the rest. For "at least one", count all of them and take away the ones with none.'],
        'g6_graphs' => ['title' => 'Tables and graphs', 'trick' => 'Read the title, the labels and the scale before the numbers. On a pictograph, look at what one picture stands for.'],
        'g6_challenge' => ['title' => 'Challenge', 'trick' => 'These take longer. Try a small case, make a list, or work backwards, and check your answer against the question before you type it.', 'goal' => 3],
        'g6_mixed' => ['title' => 'Mixed set', 'trick' => 'Problems from every level, each with five answers to choose from. You get one try at each, so check before you choose.', 'mixed' => true],
    ];

    /**
     * The Challenge level: [the problem, its answer]. Every answer is a whole number.
     * @var array<int,array{0:string,1:int}>
     */
    public const CHALLENGES = [
        ['The product of three different positive whole numbers is 72. What is the smallest their sum can be?', 13],
        ['How many different ways can you climb a staircase of 6 steps, taking either 1 or 2 steps at a time?', 13],
        ['Two straight cuts divide a rectangle into four smaller rectangles. Three of them have areas 6, 8 and 12, and the ones with areas 6 and 12 touch only at a corner. What is the area of the fourth?', 9],
        ['How many of the whole numbers from 1 to 100 are multiples of 2 or of 3 (or of both)?', 67],
        ['What is the smallest whole number bigger than 1 that leaves a remainder of 1 when it is divided by 2, by 3, by 4, by 5 and by 6?', 61],
        ['The digits 1, 2, 3 and 4 are each used once to make a four-digit number. How many of these numbers are bigger than 3000?', 12],
        ['A cube 4 small cubes long, wide and high is painted on the outside and then cut into its 64 small cubes. How many of the small cubes have at least one painted face?', 56],
        ['Five whole numbers in a row (like 7, 8, 9, 10, 11) add up to 100. What is the largest of them?', 22],
        ['How many squares of all sizes can be found on a 4 by 4 checkerboard?', 30],
        ['A whole number between 30 and 60 has exactly 3 factors. What is it?', 49],
        ['How many different triangles with whole-number sides have a perimeter of 12? (Triangles with the same three side lengths count as one.)', 3],
        ['The average of 5 numbers is 12. When one of them is taken away, the average of the other four is 10. What number was taken away?', 20],
        ['A clock strikes once at 1 o\'clock, twice at 2 o\'clock, and so on. How many times does it strike in all from 1 o\'clock through 12 o\'clock?', 78],
        ['3 is multiplied by itself until there are twenty 3s in the product (3 × 3 × 3 × ... × 3). What is the last digit of the answer?', 1],
        ['Two dice are rolled and the two numbers are multiplied. How many different products are possible?', 18],
        ['How many of the whole numbers from 1 to 1000 have digits that add up to 3?', 10],
        ['A snail climbs 5 feet up a wall each day and slides 3 feet back each night. The wall is 20 feet high. On which day does the snail first reach the top?', 9],
        ['In a class, 18 students play soccer, 15 play basketball, 7 play both and 4 play neither. How many students are in the class?', 30],
    ];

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
            throw new InvalidArgumentException('There is no 6th grade puzzle level called ' . $skill . '.');
        }
        $puzzle = self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
        $puzzle['skill'] = $skill;
        return $puzzle;
    }

    private static function r(int $min, int $max): int {
        return PuzzleGameSkills::r($min, $max);
    }

    private static function pick(array $items) {
        return PuzzleGameSkills::pick($items);
    }

    private static function whole(string $kind, string $prompt, int $answer): array {
        return PuzzleGameSkills::whole($prompt, $answer) + ['kind' => $kind];
    }

    private static function fraction(string $kind, string $prompt, int $top, int $bottom): array {
        return PuzzleGameSkills::fraction($prompt . ' Give a fraction.', $top, $bottom) + ['kind' => $kind];
    }

    private static function factorial(int $n): int {
        return $n <= 1 ? 1 : $n * self::factorial($n - 1);
    }

    private static function choose(int $n, int $k): int {
        return intdiv(self::factorial($n), self::factorial($k) * self::factorial($n - $k));
    }

    // ---- Probability ------------------------------------------------------------

    private static function gen_probability(): array {
        switch (self::r(1, 5)) {
            case 1:
            case 2:
                $bag = ['red' => self::r(1, 6), 'blue' => self::r(1, 6), 'green' => self::r(1, 6)];
                $color = self::pick(array_keys($bag));
                $start = "A bag holds {$bag['red']} red, {$bag['blue']} blue and {$bag['green']} green marbles. One marble is taken out without looking. ";
                return self::r(1, 2) === 1
                    ? self::fraction('bag', $start . "What is the probability that it is $color?", $bag[$color], array_sum($bag))
                    : self::fraction('bag not', $start . "What is the probability that it is NOT $color?", array_sum($bag) - $bag[$color], array_sum($bag));
            case 3:
                $sum = self::r(3, 11);
                return self::fraction('dice', "Two dice are rolled. What is the probability that the two numbers add up to $sum?", 6 - abs(7 - $sum), 36);
            case 4:
                $n = self::pick([10, 12, 15, 20, 30]);
                $k = self::r(2, 5);
                return self::fraction('cards', "Cards numbered 1 to $n are shuffled and one is picked. What is the probability that its number is a multiple of $k?", intdiv($n, $k), $n);
            default:
                $coins = self::r(2, 4);
                $heads = self::r(1, $coins - 1);
                return self::fraction('coins', ['', '', 'Two', 'Three', 'Four'][$coins] . " coins are flipped. What is the probability of getting exactly $heads " . ($heads === 1 ? 'head' : 'heads') . '?',
                    self::choose($coins, $heads), 2 ** $coins);
        }
    }

    // ---- Angles -----------------------------------------------------------------

    private static function gen_angles(): array {
        switch (self::r(1, 6)) {
            case 1:
                $a = self::r(25, 95);
                $b = self::r(25, 150 - $a);
                return self::whole('triangle', "Two angles of a triangle are {$a}° and {$b}°. How many degrees is the third angle?", 180 - $a - $b);
            case 2:
                $base = self::r(25, 80);
                return self::r(1, 2) === 1
                    ? self::whole('isosceles', 'An isosceles triangle has a top angle of ' . (180 - 2 * $base) . '°. How many degrees is each of its two equal angles?', $base)
                    : self::whole('isosceles', "The two equal angles of an isosceles triangle are {$base}° each. How many degrees is the third angle?", 180 - 2 * $base);
            case 3:
                if (self::r(1, 2) === 1) {
                    $a = self::r(20, 80);
                    $b = self::r(20, 70);
                    return self::whole('line', "Three angles fit together along a straight line. Two of them are {$a}° and {$b}°. How many degrees is the third?", 180 - $a - $b);
                }
                $a = self::r(60, 130);
                $b = self::r(60, 120);
                $c = self::r(40, 90);
                return self::whole('point', "Four angles fit together all the way around a point. Three of them are {$a}°, {$b}° and {$c}°. How many degrees is the fourth?", 360 - $a - $b - $c);
            case 4:
                $n = self::r(4, 10);
                return self::whole('polygon sum', "How many degrees do the inside angles of a polygon with $n sides add up to?", ($n - 2) * 180);
            case 5:
                $n = self::pick([3, 4, 5, 6, 8, 9, 10, 12]);
                return self::whole('regular', "A regular polygon has $n equal sides and $n equal angles. How many degrees is each angle?", intdiv(($n - 2) * 180, $n));
            default:
                $a = self::r(30, 70);
                $b = self::r(30, 70);
                return self::whole('outside', "Two angles of the triangle are {$a}° and {$b}°. One side is carried on past the third corner, as shown. How many degrees is the angle marked \"?\"", $a + $b)
                     + ['figure' => AmcFigures::exteriorAngle($a, $b)];
        }
    }

    // ---- Solid shapes -----------------------------------------------------------

    private static function gen_solids(): array {
        $l = self::r(2, 9);
        $w = self::r(2, 8);
        $h = self::r(2, 7);
        switch (self::r(1, 6)) {
            case 1:
                return self::whole('volume', "A box is $l cm long, $w cm wide and $h cm high. What is its volume in cubic centimeters?", $l * $w * $h);
            case 2:
                return self::whole('surface', "A box is $l cm long, $w cm wide and $h cm high. What is the total area of its six faces, in square centimeters?", 2 * ($l * $w + $l * $h + $w * $h));
            case 3:
                $n = self::r(3, 5);
                $faces = self::r(0, 3);
                $counts = [($n - 2) ** 3, 6 * ($n - 2) ** 2, 12 * ($n - 2), 8];
                return self::whole("painted $faces", "A cube $n small cubes long, wide and high is painted on the outside and then cut into its " . $n ** 3 . ' small cubes. How many of the small cubes have '
                    . ($faces === 0 ? 'no painted faces' : "exactly $faces painted " . ($faces === 1 ? 'face' : 'faces')) . '?', $counts[$faces]);
            case 4:
                $edge = self::r(2, 3);
                [$a, $b, $c] = [self::r(2, 5), self::r(2, 4), self::r(1, 4)];
                return self::whole('fit', "How many cubes with edges of $edge cm fit in a box " . $a * $edge . ' cm long, ' . $b * $edge . ' cm wide and ' . $c * $edge . ' cm high?', $a * $b * $c);
            case 5:
                return self::whole('missing', 'A box has a volume of ' . $l * $w * $h . " cubic centimeters. It is $l cm long and $w cm wide. How many centimeters high is it?", $h);
            default:
                $steps = self::r(3, 7);
                $deep = self::r(2, 5);
                return self::whole('staircase', "A staircase is built from cubes. Its first step is 1 cube high, its next 2 cubes high, and so on up to $steps cubes high, and every step is $deep cubes wide. How many cubes are in the staircase?",
                    $deep * intdiv($steps * ($steps + 1), 2));
        }
    }

    // ---- Organized lists --------------------------------------------------------

    /** How many whole numbers from $from to $to pass $test. */
    private static function count(int $from, int $to, callable $test): int {
        return count(array_filter(range($from, $to), $test));
    }

    private static function digits(int $n): array {
        return array_map('intval', str_split((string)$n));
    }

    private static function gen_lists(): array {
        switch (self::r(1, 5)) {
            case 1:
                $sum = self::r(2, 7);
                return self::whole('digit sum', "How many three-digit numbers have digits that add up to $sum?", self::count(100, 999, static fn(int $n): bool => array_sum(self::digits($n)) === $sum));
            case 2:
                $cents = 5 * self::r(5, 13);
                $ways = 0;
                for ($quarters = 0; 25 * $quarters <= $cents; $quarters++) {
                    $ways += intdiv($cents - 25 * $quarters, 10) + 1;       // so many dimes, the rest in nickels
                }
                return self::whole('coins', "In how many different ways can you make $cents cents using only nickels, dimes and quarters?", $ways);
            case 3:
                $perimeter = 2 * self::r(5, 20);
                return self::whole('rectangles', "How many different rectangles with whole-number sides have a perimeter of $perimeter cm? (A 2 by 5 rectangle and a 5 by 2 rectangle are the same.)", intdiv($perimeter, 4));
            case 4:
                if (self::r(1, 2) === 1) {
                    $difference = self::r(1, 7);
                    return self::whole('two digits', "How many two-digit numbers have a tens digit that is exactly $difference more than the ones digit?",
                        self::count(10, 99, static fn(int $n): bool => intdiv($n, 10) - $n % 10 === $difference));
                }
                $product = self::pick([6, 8, 12, 16, 18, 24, 36]);
                return self::whole('two digits', "How many two-digit numbers have digits that multiply to $product?", self::count(10, 99, static fn(int $n): bool => intdiv($n, 10) * ($n % 10) === $product));
            default:
                $digit = self::r(1, 9);
                $to = self::pick([50, 100, 200]);
                return self::whole('contains', "How many of the whole numbers from 1 to $to have the digit $digit in them?", self::count(1, $to, static fn(int $n): bool => in_array($digit, self::digits($n), true)));
        }
    }

    // ---- Counting with a condition ----------------------------------------------

    private static function gen_conditions(): array {
        switch (self::r(1, 5)) {
            case 1:
                $pool = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                $digits = [];
                for ($i = self::r(4, 5); $i > 0; $i--) {
                    $at = self::r(0, count($pool) - 1);
                    $digits[] = $pool[$at];
                    array_splice($pool, $at, 1);
                }
                sort($digits);
                $n = count($digits);
                $evens = count(array_filter($digits, static fn(int $d): bool => $d % 2 === 0));
                $start = 'Three-digit numbers are made from the digits ' . implode(', ', array_slice($digits, 0, -1)) . ' and ' . end($digits) . ', using no digit more than once. ';
                return $evens > 0 && self::r(1, 2) === 1
                    ? self::whole('even numbers', $start . 'How many of these numbers are even?', $evens * ($n - 1) * ($n - 2))
                    : self::whole('no repeats', $start . 'How many such numbers are there?', $n * ($n - 1) * ($n - 2));
            case 2:
                $n = self::r(4, 5);
                [$a, $b] = PuzzleGameSkills::names(2);
                $start = "$a, $b and " . ($n - 2) . ' other friends stand in a line for a photo. ';
                switch (self::r(1, 3)) {
                    case 1:
                        return self::whole('first', $start . "In how many ways can they line up if $a must be first?", self::factorial($n - 1));
                    case 2:
                        return self::whole('together', $start . "In how many ways can they line up if $a and $b must stand next to each other?", 2 * self::factorial($n - 1));
                    default:
                        return self::whole('not first', $start . "In how many ways can they line up if $a must NOT be first?", self::factorial($n) - self::factorial($n - 1));
                }
            case 3:
                $east = self::r(1, 4);
                $north = self::r(2, 4);
                return self::whole('paths', "A park is $east " . ($east === 1 ? 'block' : 'blocks') . " east and $north blocks north of a school. Walking along the streets only east or north, how many different shortest routes lead from the school to the park?",
                    self::choose($east + $north, $east));
            case 4:
                $n = self::r(4, 8);
                $k = self::r(2, 3);
                return self::whole('choose', "A team of $k is chosen from $n students. How many different teams are possible? (The order they are chosen in does not matter.)", self::choose($n, $k));
            default:
                $letters = self::r(2, 4);
                $length = self::r(2, 3);
                return self::whole('at least one', "Codes $length letters long are made from the first $letters letters of the alphabet, and a letter may be used more than once. How many of the codes have at least one A?",
                    $letters ** $length - ($letters - 1) ** $length);
        }
    }

    // ---- Tables and graphs ------------------------------------------------------

    private static function gen_graphs(): array {
        switch (self::r(1, 3)) {
            case 1:
                [$title, $labels] = self::pick([
                    ['Books read', ['Ana', 'Ben', 'Cal', 'Dee']], ['Goals scored', ['Lions', 'Bears', 'Hawks', 'Owls']], ['Pets owned', ['Dogs', 'Cats', 'Fish', 'Birds']],
                    ['Rainy days', ['March', 'April', 'May', 'June']],
                ]);
                $step = self::pick([2, 5, 10]);
                do {
                    $values = array_map(static fn(): int => $step * self::r(1, 8), $labels);
                } while (count(array_unique($values)) < 4);
                $figure = SixthGradeFigures::barChart($title, $labels, $values, $step);
                switch (self::r(1, 4)) {
                    case 1:
                        $i = array_search(max($values), $values, true);
                        $j = array_search(min($values), $values, true);
                        $puzzle = self::whole('bar difference', "In the bar chart, how much more is the bar for {$labels[$i]} than the bar for {$labels[$j]}?", $values[$i] - $values[$j]);
                        break;
                    case 2:
                        $puzzle = self::whole('bar total', 'What do the four bars of the chart add up to?', array_sum($values));
                        break;
                    case 3:
                        $puzzle = self::whole('bar two', "What do the bars for {$labels[0]} and {$labels[3]} add up to?", $values[0] + $values[3]);
                        break;
                    default:
                        $over = $step * self::r(2, 6);
                        $puzzle = self::whole('bar count', "How many of the four bars are taller than $over?", count(array_filter($values, static fn(int $v): bool => $v > $over)));
                }
                return $puzzle + ['figure' => $figure, 'exact' => true];
            case 2:
                $rows = ['Grade 5', 'Grade 6'];
                $columns = ['Walk', 'Bus', 'Car'];
                $cells = [[self::r(4, 30), self::r(4, 30), self::r(4, 30)], [self::r(4, 30), self::r(4, 30), self::r(4, 30)]];
                $figure = SixthGradeFigures::table($rows, $columns, $cells);
                $i = self::r(0, 1);
                $j = self::r(0, 2);
                switch (self::r(1, 3)) {
                    case 1:
                        $puzzle = self::whole('table row', "The table shows how students get to school. How many {$rows[$i]} students are there in all?", array_sum($cells[$i]));
                        break;
                    case 2:
                        $puzzle = self::whole('table column', 'The table shows how students get to school. How many students in all ' . ['walk', 'take the bus', 'come by car'][$j] . '?', $cells[0][$j] + $cells[1][$j]);
                        break;
                    default:
                        $puzzle = self::whole('table all', 'The table shows how students get to school. How many students are in the table altogether?', array_sum($cells[0]) + array_sum($cells[1]));
                }
                return $puzzle + ['figure' => $figure, 'exact' => true];
            default:
                $each = self::pick([2, 4, 5, 10, 20]);
                $labels = ['Monday', 'Tuesday', 'Wednesday'];
                do {
                    $symbols = [self::r(1, 9), self::r(1, 9), self::r(1, 9)];
                } while (count(array_unique($symbols)) < 3);
                $figure = SixthGradeFigures::pictograph('cookies', $labels, $symbols, $each);
                $i = self::r(0, 2);
                switch (self::r(1, 3)) {
                    case 1:
                        $puzzle = self::whole('picture one', "The pictograph shows cookies sold. How many cookies were sold on {$labels[$i]}?", $each * $symbols[$i]);
                        break;
                    case 2:
                        $puzzle = self::whole('picture total', 'The pictograph shows cookies sold. How many cookies were sold on the three days together?', $each * array_sum($symbols));
                        break;
                    default:
                        $puzzle = self::whole('picture difference', 'The pictograph shows cookies sold. How many more cookies were sold on the best day than on the worst?', $each * (max($symbols) - min($symbols)));
                }
                return $puzzle + ['figure' => $figure, 'exact' => true];
        }
    }

    // ---- Challenge and the mixed set ---------------------------------------------

    private static function gen_challenge(): array {
        [$prompt, $answer] = self::pick(self::CHALLENGES);
        return PuzzleGameSkills::whole($prompt, $answer) + ['kind' => md5($prompt)];
    }

    /** A problem from one of the levels made by pattern, given five answers to choose from, and one try. */
    private static function gen_mixed(): array {
        require_once __DIR__ . '/AmcSkills.php';
        $from = ['g6_probability', 'g6_angles', 'g6_solids', 'g6_lists', 'g6_conditions', 'g6_graphs'];
        for ($try = 0; ; $try++) {
            $key = self::pick($from);
            $puzzle = self::puzzle($key);
            $choices = AmcSkills::choicesFor((string)$puzzle['answer']);
            if ($choices !== null || $try > 50) {
                break;
            }
        }
        if ($choices === null) {
            return $puzzle;             // cannot happen with the levels there are; a typed answer if it ever does
        }
        $letter = chr(65 + (int)array_search((string)$puzzle['answer'], $choices['answers'], true));
        return ['prompt' => $puzzle['prompt'], 'choices' => $choices['shown'], 'answer' => $letter, 'show' => $letter . ' (' . $choices['shown'][ord($letter) - 65] . ')',
                'tries' => 1, 'from' => $key, 'kind' => $key]
             + array_intersect_key($puzzle, ['figure' => 1, 'exact' => 1]);
    }
}
