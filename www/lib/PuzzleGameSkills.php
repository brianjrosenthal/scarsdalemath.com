<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/MathAnswer.php';
require_once __DIR__ . '/FirstGradePuzzles.php';
require_once __DIR__ . '/SixthGradePuzzles.php';
require_once __DIR__ . '/SecondGradePuzzles.php';
require_once __DIR__ . '/ThirdGradePuzzles.php';
require_once __DIR__ . '/BcCalcPuzzles.php';
require_once __DIR__ . '/GeometryPuzzles.php';
require_once __DIR__ . '/HardAlgebra2Puzzles.php';
require_once __DIR__ . '/MixedSkillsPuzzles.php';

/**
 * The Puzzle Game: its levels, and the puzzles made for them.
 *
 * One level per kind of fourth-grade puzzle (the topics a fourth grader can
 * ask Claude for, PuzzleGenerationManagement::TOPICS, less the arithmetic
 * shortcuts, which the lightning game covers). The puzzles here are NOT
 * written by Claude: each level has a gen_{topic}() that makes a word problem
 * from a handful of patterns, with new names and numbers every time. Two
 * levels, Puzzles and Cryptarithms, draw from a bank written out below
 * (LOGIC_BANK, CRYPTARITHMS) because a pattern cannot make those.
 *
 * A level is played by PuzzleGameManagement: solve ROUND_GOAL puzzles, three
 * tries each. Its time is saved in lightning_rounds under the level's key,
 * so every key starts with PREFIX, which no lightning or algebra skill does.
 *
 * TO ADD A LEVEL: add it to SKILLS and write gen_{key without the prefix}().
 * Never rename or reuse a key: recorded times are filed under it.
 *
 * A puzzle is ['skill', 'prompt', 'answer', 'show']: 'answer' is the right
 * answer as LightningSkills::normalizeNumber() gives it (a whole number, a
 * decimal, or a fraction in lowest terms), 'show' is how it is told to
 * someone who used up their tries ("$4.50", "3/4"). Neither is ever sent to
 * the browser before then.
 */
final class PuzzleGameSkills {

    /** Every key starts with this. */
    public const PREFIX = 'pz_';
    /** Puzzles to solve to finish a level. */
    public const ROUND_GOAL = 5;
    /** ... but only this many on the long, hard levels (the AMC curriculum's stages from HARD_FROM_STAGE on), where one problem can take three minutes. */
    public const HARD_ROUND_GOAL = 3;
    public const HARD_FROM_STAGE = 4;
    /** Tries at one puzzle; after the last wrong one its answer is shown and another puzzle takes its place. */
    public const TRIES = 3;

    /**
     * key => what it is, in the order the levels are played. 'trick' is the one thing to know, shown on the level's page.
     * @var array<string,array{title:string,trick:string}>
     */
    public const SKILLS = [
        'pz_measurement' => ['title' => 'Measurement', 'trick' => 'Change everything into the same unit first: 1 m = 100 cm, 1 kg = 1,000 g, 1 L = 1,000 mL, 1 hour = 60 minutes, 1 foot = 12 inches.'],
        'pz_decimals' => ['title' => 'Decimals', 'trick' => 'Line up the decimal points. With money, it can help to work in cents and put the point back at the end.'],
        'pz_fractions' => ['title' => 'Fractions', 'trick' => 'To find a fraction of a number, divide by the bottom and multiply by the top. To add fractions, give them the same bottom number first.'],
        'pz_conversion' => ['title' => 'Fractions to decimals', 'trick' => 'A fraction is a division: 3/8 is 3 ÷ 8. Know the common ones by heart: 1/4 = 0.25, 1/5 = 0.2, 1/8 = 0.125.'],
        'pz_percents' => ['title' => 'Percents', 'trick' => 'Percent means out of 100. 10% is one tenth, 25% is one quarter, 50% is one half: find one of those and build the rest from it.'],
        'pz_rates' => ['title' => 'Rates', 'trick' => 'Find how much for ONE (one minute, one apple, one hour) and then multiply.'],
        'pz_ratios' => ['title' => 'Ratios', 'trick' => 'A ratio of 3 : 2 means 3 parts of one for every 2 parts of the other, 5 parts in all. Find how much one part is.'],
        'pz_distance' => ['title' => 'Distance, speed and time', 'trick' => 'Distance = speed × time. Two people moving toward each other close the gap at their speeds added together.'],
        'pz_area' => ['title' => 'Area', 'trick' => 'Rectangle: length × width. Triangle: half of base × height. For an odd shape, cut it into rectangles or take a piece away from a bigger one.'],
        'pz_averages' => ['title' => 'Mean, median and mode', 'trick' => 'Mean: add them all and divide by how many. Median: the middle one when they are in order. Mode: the one that turns up most.'],
        'pz_sequences' => ['title' => 'Arithmetic sequences', 'goal' => 6, 'trick' => 'To get to the nth number you take n − 1 steps: first number + (n − 1) × step. To add them up: (first + last) × how many ÷ 2.'],
        'pz_factors' => ['title' => 'Factors and multiples', 'trick' => '"The biggest that divides both" is the greatest common factor. "The first time they match up" is the least common multiple.'],
        'pz_counting' => ['title' => 'Counting', 'trick' => 'When you make one choice and then another, multiply the numbers of choices. When the order does not matter, divide out the repeats.'],
        // The first level of AMC 8–10 (AmcSkills 'amc_compute'), played here too: its problems are made there.
        'pz_shortcuts' => ['title' => 'Clever computation', 'trick' => 'Look for a shortcut before you multiply: a common factor to pull out, or a number that is nearly 100.'],
        'pz_venn' => ['title' => 'Venn diagrams', 'trick' => 'Draw two overlapping circles and fill in the overlap first. People in both groups are counted twice if you just add the two groups.'],
        'pz_cryptarithms' => ['title' => 'Cryptarithms', 'trick' => 'Each letter is one digit, different letters are different digits, and no number starts with 0. Start where a carry forces a digit.'],
        'pz_remainders' => ['title' => 'Remainders', 'trick' => 'The remainder is what is left after taking out as many whole groups as you can. Things that repeat (clocks, days) only care about the remainder.'],
        'pz_divisibility' => ['title' => 'Divisibility rules', 'trick' => 'By 3 or 9: add the digits. By 4: look at the last two digits. By 6: it must pass the tests for both 2 and 3.'],
        'pz_primes' => ['title' => 'Primes', 'trick' => 'A prime has exactly two factors, 1 and itself. The primes to 50: 2, 3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47.'],
        'pz_triangular' => ['title' => 'Triangular numbers', 'trick' => '1 + 2 + 3 + … + n = n × (n + 1) ÷ 2. Handshakes among n people: n × (n − 1) ÷ 2.'],
        'pz_equations' => ['title' => 'Equations', 'trick' => 'Work backwards: undo the last thing that was done first.'],
        'pz_work' => ['title' => 'Work problems', 'trick' => 'Think about how much of the job each one does in ONE hour, add those, and see how many hours the whole job takes.'],
        'pz_puzzles' => ['title' => 'Puzzles', 'trick' => 'Read it twice. Try a small case, draw a picture, or work backwards from the end.'],
    ] + MixedSkillsPuzzles::SKILLS;       // and then the twenty multi-skill levels, whose problems are made there

    private const NAMES = ['Ava', 'Ben', 'Cal', 'Dia', 'Eli', 'Fay', 'Gus', 'Hana', 'Ivy', 'Jack', 'Kai', 'Lena', 'Max', 'Nora', 'Omar', 'Priya', 'Quinn', 'Rosa', 'Sam', 'Tess', 'Uma', 'Vik', 'Wren', 'Zoe'];

    /**
     * The Puzzles level: [the puzzle, its answer]. Every answer is a whole number.
     * @var array<int,array{0:string,1:int}>
     */
    public const LOGIC_BANK = [
        ['Mia thought of a number, doubled it, added 6, then halved the result and got 11. What was her number?', 8],
        ['Tom is 3 times as old as Sam. In 4 years Tom will be twice as old as Sam. How old is Sam now?', 4],
        ['Twelve coins, all nickels and dimes, are worth 85 cents. How many of them are dimes?', 5],
        ['You have 9 coins that look the same, but one is heavier. With a balance scale, what is the fewest weighings that is sure to find it?', 2],
        ['You have 8 coins that look the same, but one is lighter. With a balance scale, what is the fewest weighings that is sure to find it?', 2],
        ['A farmer must take a wolf, a goat and a cabbage across a river. The boat holds the farmer and one of them. The wolf cannot be left with the goat, nor the goat with the cabbage. What is the fewest crossings of the river?', 7],
        ['The sum of three numbers in a row (like 4, 5, 6) is 72. What is the largest of them?', 25],
        ['A snail is at the bottom of a 10-meter well. Each day it climbs 3 meters, and each night it slips back 2. On which day does it reach the top?', 8],
        ['A drawer holds 10 red socks and 10 blue socks. In the dark, how many socks must you take out to be sure of having two of the same color?', 3],
        ['A lily pad doubles in size every day. On day 30 it covers the whole pond. On which day did it cover half the pond?', 29],
        ['A bat and a ball cost $1.10 together. The bat costs $1 more than the ball. How many cents does the ball cost?', 5],
        ['Three hens lay three eggs in three days. How many eggs do 12 hens lay in 12 days?', 48],
        ['It takes 12 minutes to saw a log into 4 pieces. How many minutes does it take to saw a log into 7 pieces?', 24],
        ['A clock takes 5 seconds to strike 6 o\'clock (six chimes). How many seconds does it take to strike 12 o\'clock?', 11],
        ['Four kids ran a race. Ava finished before Ben. Cal finished right after Ava. Dan finished last. In which place did Ben finish?', 3],
        ['I am a two-digit number. My digits add up to 11, and my tens digit is 3 more than my ones digit. What number am I?', 74],
        ['The numbers 1 to 9 are put in a 3-by-3 square so that every row, column and diagonal adds up to the same total. What is that total?', 15],
        ['The numbers 1 to 9 are put in a 3-by-3 square so that every row, column and diagonal adds up to the same total. What number is in the middle?', 5],
        ['A straight fence is 30 meters long and has a post every 5 meters, including one at each end. How many posts are there?', 7],
        ['The pages of a book are numbered from 1 to 30. How many digits were printed altogether?', 51],
        ['Zoe stands on the middle step of a staircase. She goes up 3 steps, down 5, then up 10, and is on the top step. How many steps does the staircase have?', 17],
        ['Each of 4 brothers has one sister. How many children are in the family?', 5],
        ['A brick weighs 1 kilogram plus half a brick. How many kilograms does the brick weigh?', 2],
        ['Two fathers and two sons went fishing. Each caught exactly one fish, and they caught 3 fish in all. How many people went fishing?', 3],
        ['Leo thought of a number, subtracted 7, multiplied by 3, added 5 and got 50. What was his number?', 22],
        ['Ann has twice as much money as Bob. Together they have $36. How many dollars does Ann have?', 24],
        ['In a line of people, Kim is 7th from the front and 12th from the back. How many people are in the line?', 18],
        ['If you write out every number from 1 to 100, how many times do you write the digit 7?', 20],
        ['Ella says: "In 6 years I will be 3 times as old as I was 10 years ago." How old is Ella?', 18],
        ['Three boxes are weighed two at a time. A and B together weigh 10 kg, B and C weigh 14 kg, and A and C weigh 12 kg. How many kilograms does A weigh?', 4],
        ['You fill a 5-liter jug, pour from it into an empty 3-liter jug until that is full, and empty the 3-liter jug. You pour what is left in the 5-liter jug into the 3-liter jug, fill the 5-liter jug again, and top up the 3-liter jug from it. How many liters are now in the 5-liter jug?', 4],
        ['A frog jumps along a number line. It starts at 0 and jumps forward 5, back 2, forward 5, back 2, and so on. After how many jumps does it first land on 14?', 7],
        ['Six friends each give a card to every one of the other friends. How many cards are given?', 30],
        ['A rope ladder hangs over the side of a ship with its bottom rung touching the water. The rungs are 30 cm apart. The tide rises 90 cm. How many rungs are now under water?', 0],
        ['Ben has as many sisters as brothers. His sister Amy has twice as many brothers as sisters. How many children are in the family?', 7],
        ['A number is multiplied by itself and the answer is 30 more than the number. The number is bigger than 0. What is it?', 6],
    ];

    /**
     * The Cryptarithms level: [the sum, the letter asked for, its digit].
     * In every one that letter can only be that digit (checked by the tests, which solve them all).
     * @var array<int,array{0:string,1:string,2:int}>
     */
    public const CRYPTARITHMS = [
        ['A + A + A = 1A', 'A', 5], ['AB + BA = CAC', 'B', 9], ['TO + GO = OUT', 'G', 8], ['I + BB = ILL', 'B', 9],
        ['ME + ME = BEE', 'M', 5], ['AS + A = MOM', 'S', 2], ['XX + YY + ZZ = XYZ', 'Z', 8], ['AB × A = CCC', 'B', 7],
        ['TWO + TWO = FOUR', 'F', 1], ['A5 + 5A = 99', 'A', 4], ['A7 + 7A = 1B1', 'B', 2], ['AB + B = BA', 'A', 8],
        ['A × A × A = BA', 'B', 6], ['BE × BE = BEE', 'B', 1], ['HE × HE = SHE', 'S', 6], ['SO + SO = TOO', 'S', 5],
        ['A + AA + AAA = 4B2', 'B', 9], ['AAA + B = BCCC', 'A', 9], ['OH + OH + OH + OH = NO', 'N', 9], ['US + AS = ALL', 'U', 8],
        ['AA + BB = CBC', 'A', 9], ['AB × B = CAB', 'B', 5], ['ON + ON + ON + ON = GO', 'G', 9], ['A3 + 3A = 1B0', 'A', 7],
        ['AB × 6 = BBB', 'A', 7], ['NO + NO = YES', 'Y', 1], ['IS + IT = TOO', 'T', 1], ['A4 × A = 1B2', 'A', 3],
        ['AA + A = B0', 'B', 6], ['AB × AB = CAB', 'C', 6], ['EAT + THAT = APPLE', 'T', 9], ['DAD + DAD = BOYS', 'B', 1],
        ['AB × 5 = B5', 'B', 9],
    ];

    /** @var ?callable(int,int):int the dice; tests swap in a seeded one */
    private static $random = null;

    /** Use $random(min, max) for every choice from now on; null goes back to real dice. For tests. */
    public static function useRandom(?callable $random): void {
        self::$random = $random;
    }

    public static function r(int $min, int $max): int {
        return self::$random !== null ? (int)(self::$random)($min, $max) : random_int($min, $max);
    }

    public static function pick(array $items) {
        return $items[self::r(0, count($items) - 1)];
    }

    /** $count different names. @return string[] */
    public static function names(int $count): array {
        $names = self::NAMES;
        $chosen = [];
        for ($i = 0; $i < $count; $i++) {
            $at = self::r(0, count($names) - 1);
            $chosen[] = $names[$at];
            array_splice($names, $at, 1);
        }
        return $chosen;
    }

    public static function gcd(int $a, int $b): int {
        for (; $b !== 0; [$a, $b] = [$b, $a % $b]);
        return $a;
    }

    public static function lcm(int $a, int $b): int {
        return intdiv($a * $b, self::gcd($a, $b));
    }

    public static function isPrime(int $n): bool {
        if ($n < 2) {
            return false;
        }
        for ($d = 2; $d * $d <= $n; $d++) {
            if ($n % $d === 0) {
                return false;
            }
        }
        return true;
    }

    // ---- curricula: which levels, for which grade ---------------------------------

    /**
     * The Puzzle Game has a curriculum for each stretch of grades, and a
     * player gets the one for their grade (users.grade). id => its name, the
     * grades it is for, and a line about it. SKILLS above is 'g4'; 'amc' is
     * AmcSkills (levels in stages, with lessons and mixed sets); 'g1' is
     * FirstGradePuzzles (picture puzzles, for first grade only).
     * A curriculum may set its own rules: 'goal' (right answers that finish a
     * level, read with goalFor()), 'penalty_ms' (what a wrong answer adds to
     * the time, read with penaltyMsFor()), 'tries' (at one puzzle, for the
     * words on the page; each puzzle carries its own), and 'young' (the page
     * is laid out for a small child: big pictures, answers without letters,
     * a button that reads the puzzle aloud). 'speak' gives an ordinary page that button too.
     */
    public const CURRICULA = [
        'g4' => ['title' => '4th–6th Grade Puzzles', 'grades' => [0, 4, 5, 6], 'about' => 'A different kind of puzzle on every level.'],
        'g6' => ['title' => 'Pre-AMC8 Puzzles', 'grades' => [], 'about' => 'A bridge to the contest problems: probability, angles, solid shapes, careful counting and reading charts.', 'all_open' => true],
        'bc' => ['title' => 'Ad Hoc BC Calculus Review', 'grades' => [], 'about' => 'Review sets for a BC Calculus class, a unit at a time: trig equations, polar coordinates, and the calculus of polar curves.', 'all_open' => true],
        'geo' => ['title' => 'Honors Geometry: Hardest Parts', 'grades' => [], 'about' => 'The hard parts of an honors geometry course, for placing out of it: logic and its named laws, groups and fields, axiomatic systems, circles, solids, coordinate proofs, locus and construction.', 'all_open' => true],
        'ha2' => ['title' => 'Hard Algebra II', 'grades' => [], 'about' => 'Drill on a whole honors Algebra II and Trigonometry course, for placing out of it: inequalities and rational expressions, radicals and complex numbers, quadratics and polynomials, functions, conics, transformations, logarithms, trigonometry, probability and statistics.', 'all_open' => true],
        'amc' => ['title' => 'AMC 8–10', 'grades' => [7, 8, 9, 10, 11, 12], 'about' => 'Problems in the style of the AMC 8 and AMC 10 contests, from the first questions to the last.'],
        // Last, so that a guest, who may open them all, starts on the first of the others.
        'g1' => ['title' => 'First grade puzzles', 'grades' => [1], 'about' => 'Picture puzzles: look, count and think.',
                 'goal' => 3, 'penalty_ms' => 0, 'tries' => FirstGradePuzzles::TRIES, 'young' => true],
        'g2' => ['title' => 'Second grade puzzles', 'grades' => [2], 'about' => 'Pictures to read and short stories to work out.',
                 'goal' => 3, 'penalty_ms' => 0, 'tries' => SecondGradePuzzles::TRIES, 'young' => true],
        'g3' => ['title' => 'Third grade puzzles', 'grades' => [3], 'about' => 'Arrays, fractions, measuring and graphs, and stories with more than one step.',
                 'goal' => 4, 'penalty_ms' => 15000, 'speak' => true],
    ];
    public const DEFAULT_CURRICULUM = 'g4';

    /**
     * How hard each level of the 4th–6th Grade Puzzles is, as LightningSkills::LEVELS counts it (0 Beginning,
     * 1 Medium, 2 Hard). Used where levels are picked by difficulty (a team competition's groups); the game itself
     * goes by the order of SKILLS. A new level of that set needs a line here.
     */
    public const G4_DIFFICULTY = [
        'pz_measurement' => 0, 'pz_decimals' => 0, 'pz_fractions' => 0, 'pz_conversion' => 0, 'pz_area' => 0, 'pz_averages' => 0, 'pz_divisibility' => 0,
        'pz_percents' => 1, 'pz_rates' => 1, 'pz_ratios' => 1, 'pz_distance' => 1, 'pz_factors' => 1, 'pz_primes' => 1, 'pz_remainders' => 1, 'pz_sequences' => 1, 'pz_shortcuts' => 1,
        'pz_triangular' => 2, 'pz_equations' => 2, 'pz_venn' => 2, 'pz_counting' => 2, 'pz_work' => 2, 'pz_puzzles' => 2, 'pz_cryptarithms' => 2,
        'pz_mix_01' => 1, 'pz_mix_02' => 1, 'pz_mix_03' => 1, 'pz_mix_04' => 1, 'pz_mix_05' => 1, 'pz_mix_06' => 1, 'pz_mix_07' => 1, 'pz_mix_08' => 2, 'pz_mix_09' => 2, 'pz_mix_10' => 2, 'pz_mix_11' => 2, 'pz_mix_12' => 2, 'pz_mix_13' => 2, 'pz_mix_14' => 2, 'pz_mix_15' => 2, 'pz_mix_16' => 2, 'pz_mix_17' => 2, 'pz_mix_18' => 2, 'pz_mix_19' => 2, 'pz_mix_20' => 2,
    ];

    /**
     * What a student of a grade may open besides the curriculum that is their grade's own ('grades' above), in the
     * order it is offered: a sixth grader plays the 4th–6th Grade Puzzles, then the Pre-AMC8 Puzzles (the bridge),
     * then AMC 8–10; from seventh grade the bridge is there to go back to.
     */
    public const ALSO_FOR_GRADE = [6 => ['g6', 'amc'], 7 => ['geo', 'ha2', 'g6'], 8 => ['geo', 'ha2', 'g6'], 9 => ['geo', 'ha2', 'g6'], 10 => ['geo', 'ha2', 'g6'], 11 => ['geo', 'ha2', 'g6'], 12 => ['bc', 'geo', 'ha2', 'g6']];

    /**
     * Levels that are in two sets under two keys and are one level: finish it in either set and it is finished in
     * both, with the better of the two times (LightningManagement::progressThrough()). Each round stays saved under
     * the key it was played with.
     */
    public const SAME_LEVEL = [['pz_shortcuts', 'amc_compute']];

    /** A level's key and the keys of the same level in other sets, itself first. @return string[] */
    public static function sameLevelAs(string $skill): array {
        foreach (self::SAME_LEVEL as $group) {
            if (in_array($skill, $group, true)) {
                return array_values(array_unique([$skill, ...$group]));
            }
        }
        return [$skill];
    }

    /** Every curriculum a student of a grade may open, their grade's own first. @return string[] */
    public static function curriculaForGrade(int $grade): array {
        return array_merge([self::curriculumForGrade($grade)], self::ALSO_FOR_GRADE[$grade] ?? []);
    }

    /** Whether every level of a curriculum is open from the start (else a level opens when the one before is finished). */
    public static function isAllOpen(string $curriculum): bool {
        return $curriculum === 'amc' || !empty(self::CURRICULA[$curriculum]['all_open']);
    }

    public static function isCurriculum(string $id): bool {
        return isset(self::CURRICULA[$id]);
    }

    /** The curriculum for a school grade. */
    public static function curriculumForGrade(int $grade): string {
        foreach (self::CURRICULA as $id => $curriculum) {
            if (in_array($grade, $curriculum['grades'], true)) {
                return $id;
            }
        }
        return self::DEFAULT_CURRICULUM;
    }

    /** The curriculum a level belongs to, or null if it is not a level. */
    public static function curriculumOf(string $skill): ?string {
        require_once __DIR__ . '/AmcSkills.php';
        return isset(self::SKILLS[$skill]) ? 'g4' : (AmcSkills::isSkill($skill) ? 'amc' : (FirstGradePuzzles::isSkill($skill) ? 'g1' : (SixthGradePuzzles::isSkill($skill) ? 'g6' : (SecondGradePuzzles::isSkill($skill) ? 'g2' : (ThirdGradePuzzles::isSkill($skill) ? 'g3' : (BcCalcPuzzles::isSkill($skill) ? 'bc' : (GeometryPuzzles::isSkill($skill) ? 'geo' : (HardAlgebra2Puzzles::isSkill($skill) ? 'ha2' : null))))))));
    }

    /** True for a level of any curriculum. */
    public static function isSkill(string $key): bool {
        return self::curriculumOf($key) !== null;
    }

    /** How many puzzles must be solved to finish a level: ROUND_GOAL, or HARD_ROUND_GOAL on the hardest stages. */
    public static function goalFor(string $skill): int {
        $ofCurriculum = self::info($skill)['goal'] ?? self::CURRICULA[(string)self::curriculumOf($skill)]['goal'] ?? null;
        if ($ofCurriculum !== null) {
            return $ofCurriculum;
        }
        return (int)(self::info($skill)['stage'] ?? 0) >= self::HARD_FROM_STAGE ? self::HARD_ROUND_GOAL : self::ROUND_GOAL;
    }

    /** What a wrong answer adds to the time in a curriculum, in ms: its own 'penalty_ms', else $usual (PuzzleGameManagement::WRONG_PENALTY_MS). */
    public static function penaltyMsIn(string $curriculum, int $usual): int {
        return self::CURRICULA[$curriculum]['penalty_ms'] ?? $usual;
    }

    /** Whether a curriculum's level page has the button that reads the puzzle aloud. */
    public static function readsAloud(string $curriculum): bool {
        return self::isYoung($curriculum) || !empty(self::CURRICULA[$curriculum]['speak']);
    }

    /** Whether a curriculum's pages are laid out for a small child. */
    public static function isYoung(string $curriculum): bool {
        return !empty(self::CURRICULA[$curriculum]['young']);
    }

    /** What a level is: ['title', 'trick', and for 'amc' also 'stage', 'cat', 'mixed'?]. Null if it is not a level. */
    public static function info(string $skill): ?array {
        require_once __DIR__ . '/AmcSkills.php';
        return self::SKILLS[$skill] ?? (AmcSkills::SKILLS[$skill] ?? (FirstGradePuzzles::SKILLS[$skill] ?? (SixthGradePuzzles::SKILLS[$skill] ?? (SecondGradePuzzles::SKILLS[$skill] ?? (ThirdGradePuzzles::SKILLS[$skill] ?? (BcCalcPuzzles::SKILLS[$skill] ?? (GeometryPuzzles::SKILLS[$skill] ?? HardAlgebra2Puzzles::info($skill))))))));
    }

    /** A curriculum's levels in order: level 1 is $levels[0]. @return string[] skill keys */
    public static function levels(string $curriculum = self::DEFAULT_CURRICULUM): array {
        require_once __DIR__ . '/AmcSkills.php';
        return $curriculum === 'amc' ? AmcSkills::levels() : ($curriculum === 'g1' ? FirstGradePuzzles::levels() : ($curriculum === 'g6' ? SixthGradePuzzles::levels() : ($curriculum === 'g2' ? SecondGradePuzzles::levels() : ($curriculum === 'g3' ? ThirdGradePuzzles::levels() : ($curriculum === 'bc' ? BcCalcPuzzles::levels() : ($curriculum === 'geo' ? GeometryPuzzles::levels() : ($curriculum === 'ha2' ? HardAlgebra2Puzzles::levels() : array_keys(self::SKILLS))))))));
    }

    /** Which level of its curriculum a skill is, from 1; 0 if it is not one. */
    public static function levelOf(string $skill): int {
        $curriculum = self::curriculumOf($skill);
        $at = $curriculum === null ? false : array_search($skill, self::levels($curriculum), true);
        return $at === false ? 0 : $at + 1;
    }

    // ---- answers ----------------------------------------------------------------

    /** What was typed, as an answer is kept: "$4.50" and "4.5" are the same, and so are "6/8" and "3/4". '' if it is not a number. */
    public static function normalize(string $raw): string {
        $raw = str_replace(['$', '¢', '%', '°'], '', $raw);
        // Words after the number are not part of it: "5 miles", "12 cm", "3/4 of a cup" are 5, 12 and 3/4.
        if (preg_match('/^([^\p{L}]*\d[^\p{L}]*?)\s*\p{L}.*$/su', $raw, $m) === 1) {
            $raw = $m[1];
        }
        return LightningSkills::normalizeNumber($raw);
    }

    /**
     * What was answered to $puzzle, as its 'answer' is kept: a number
     * (normalize()), or for a puzzle with 'choices' the letter picked, A to
     * E; or for a puzzle with 'expect' (an answer typed as mathematics, checked
     * by MathAnswer) what was typed. '' when it is none of those: something that
     * cannot be an answer at all.
     */
    public static function read(array $puzzle, string $raw): string {
        if (isset($puzzle['expect'])) {
            // Typed as mathematics (MathAnswer): anything that can be read as what is expected, as it was typed.
            return MathAnswer::read($puzzle['expect'], $raw) === null ? '' : trim($raw);
        }
        if (isset($puzzle['choices'])) {
            $letter = strtoupper(trim($raw));
            return strlen($letter) === 1 && $letter >= 'A' && $letter < chr(65 + count($puzzle['choices'])) ? $letter : '';
        }
        return self::normalize($raw);
    }

    public static function isRight(array $puzzle, string $raw): bool {
        if (isset($puzzle['expect'])) {
            return MathAnswer::matches($puzzle['expect'], $raw);
        }
        $given = self::read($puzzle, $raw);
        return $given !== '' && $given === (string)$puzzle['answer'];
    }

    // ---- making puzzles ---------------------------------------------------------

    /** One new puzzle for a level. */
    public static function puzzle(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no puzzle level called ' . $skill . '.');
        }
        if (self::curriculumOf($skill) === 'amc') {
            return AmcSkills::puzzle($skill);
        }
        if (self::curriculumOf($skill) === 'g1') {
            return FirstGradePuzzles::puzzle($skill);
        }
        if (self::curriculumOf($skill) === 'g6') {
            return SixthGradePuzzles::puzzle($skill);
        }
        if (self::curriculumOf($skill) === 'g2') {
            return SecondGradePuzzles::puzzle($skill);
        }
        if (self::curriculumOf($skill) === 'g3') {
            return ThirdGradePuzzles::puzzle($skill);
        }
        if (self::curriculumOf($skill) === 'bc') {
            return BcCalcPuzzles::puzzle($skill);
        }
        if (self::curriculumOf($skill) === 'geo') {
            return GeometryPuzzles::puzzle($skill);
        }
        if (self::curriculumOf($skill) === 'ha2') {
            return HardAlgebra2Puzzles::puzzle($skill);
        }
        if (MixedSkillsPuzzles::isSkill($skill)) {
            return MixedSkillsPuzzles::puzzle($skill);
        }
        $puzzle = self::{'gen_' . substr($skill, strlen(self::PREFIX))}();
        $puzzle['skill'] = $skill;
        return $puzzle;
    }

    /**
     * A puzzle for a level that is none of those already seen in this round
     * ($seen: prompt => true, added to), as far as the level has others.
     * A kind of puzzle the round has not had yet is preferred too, so that a
     * round is not the same trick over and over: a puzzle's kind is its
     * 'kind' if it names one, else the shape of its wording (shapeOf()).
     * Once every kind has turned up (or after enough tries), kinds repeat.
     */
    public static function unseenPuzzle(string $skill, array &$seen): array {
        for ($try = 0; ; $try++) {
            $puzzle = self::puzzle($skill);
            $kind = "\0kind:" . ($puzzle['kind'] ?? self::shapeOf((string)$puzzle['prompt']));
            // A puzzle is its words and its picture: the first grade ones often share their words ("What comes next?").
            $itself = $puzzle['prompt'] . (isset($puzzle['figure']) ? "\0" . md5((string)$puzzle['figure']) : '')
                    . (isset($puzzle['choices']) && !isset($puzzle['from']) ? "\0" . implode('|', $puzzle['choices']) : '');     // and, where it is chosen from answers of its own, those
            $fresh = !isset($seen[$itself]) && (!isset($seen[$kind]) || $try >= 30);
            if ($fresh || $try >= 60) {
                $seen[$itself] = true;
                $seen[$kind] = true;
                return $puzzle;
            }
        }
    }

    /**
     * The shape of a puzzle's wording: the puzzle with its numbers and
     * people's names taken out, so that two puzzles made by the same pattern
     * (the same story with other numbers) have the same shape.
     */
    public static function shapeOf(string $prompt): string {
        $shape = (string)preg_replace('/\b(' . implode('|', self::NAMES) . ')\b/', '@', $prompt);
        return md5((string)preg_replace('/[\d⁰¹²³⁴⁵⁶⁷⁸⁹]+(?:[.,\/][\d]+)*/u', '#', $shape));
    }

    /** A puzzle whose answer is a whole number. */
    public static function whole(string $prompt, int $answer): array {
        return ['prompt' => $prompt, 'answer' => (string)$answer, 'show' => number_format($answer)];
    }

    /** A puzzle whose answer is a decimal: $digits with the point $places from the right (see LightningSkills::decimalString). */
    public static function decimal(string $prompt, int $digits, int $places): array {
        $answer = LightningSkills::decimalString($digits, $places);
        return ['prompt' => $prompt, 'answer' => $answer, 'show' => $answer];
    }

    /** A puzzle whose answer is an amount of money, from its cents. */
    public static function dollars(string $prompt, int $cents): array {
        return ['prompt' => $prompt, 'answer' => LightningSkills::decimalString($cents, 2), 'show' => self::money($cents)];
    }

    /** A puzzle whose answer is a fraction, given as any top and bottom; kept in lowest terms. */
    public static function fraction(string $prompt, int $top, int $bottom): array {
        $answer = LightningSkills::normalizeNumber($top . '/' . $bottom);
        return ['prompt' => $prompt, 'answer' => $answer, 'show' => $answer];
    }

    /** 475 -> "$4.75", 900 -> "$9". */
    public static function money(int $cents): string {
        return '$' . intdiv($cents, 100) . ($cents % 100 === 0 ? '' : '.' . str_pad((string)($cents % 100), 2, '0', STR_PAD_LEFT));
    }

    /** 3:05 from minutes past noon. */
    private static function clock(int $minutes): string {
        $hour = intdiv($minutes, 60) % 12;
        return ($hour === 0 ? 12 : $hour) . ':' . str_pad((string)($minutes % 60), 2, '0', STR_PAD_LEFT);
    }

    // ---- one generator per level --------------------------------------------------

    private static function gen_measurement(): array {
        [$a] = self::names(1);
        switch (self::r(1, 5)) {
            case 1:
                $piece = self::pick([10, 20, 25, 50]);
                $meters = self::r(1, 6);
                return self::whole("A ribbon $meters meters long is cut into pieces that are each $piece cm long. How many pieces are there?", intdiv($meters * 100, $piece));
            case 2:
                $start = 60 * self::r(1, 7) + 5 * self::r(0, 11);
                $long = 5 * self::r(7, 35);
                return self::whole("$a's practice runs from " . self::clock($start) . ' to ' . self::clock($start + $long) . '. How many minutes long is it?', $long);
            case 3:
                $glass = self::pick([125, 200, 250, 500]);
                $liters = self::r(1, 4);
                return self::whole("A jug holds $liters liters of juice. How many glasses of $glass mL can it fill?", intdiv($liters * 1000, $glass));
            case 4:
                $kg = self::r(1, 6);
                $g = 50 * self::r(1, 19);
                $bags = self::r(2, 5);
                return self::whole("A bag of rice weighs $kg kg $g g. How many grams do $bags of those bags weigh?", $bags * ($kg * 1000 + $g));
            default:
                $feet = self::r(3, 6);
                $inches = self::r(1, 11);
                $grew = self::r(2, 9);
                return self::whole("$a was $feet feet $inches inches tall and has grown $grew inches since then. How many inches tall is $a now?", $feet * 12 + $inches + $grew);
        }
    }

    private static function gen_decimals(): array {
        [$a] = self::names(1);
        switch (self::r(1, 5)) {
            case 1:
                $price = 5 * self::r(15, 59);
                $n = self::r(2, 4);
                $paid = $n * $price < 1000 ? 1000 : 2000;
                return self::dollars("$a buys $n notebooks that cost " . self::money($price) . ' each and pays with a $' . intdiv($paid, 100) . ' bill. How much change does ' . $a . ' get?', $paid - $n * $price);
            case 2:
                $x = 5 * self::r(60, 180);
                $y = 5 * self::r(15, 60);
                $z = 5 * self::r(10, 40);
                return self::dollars('A sandwich costs ' . self::money($x) . ', a juice costs ' . self::money($y) . ' and a cookie costs ' . self::money($z) . '. How much do all three cost together?', $x + $y + $z);
            case 3:
                $n = self::r(3, 6);
                $each = 25 * self::r(9, 39);
                return self::dollars("$n friends share a bill of " . self::money($n * $each) . ' equally. How much does each friend pay?', $each);
            case 4:
                $lap = self::r(2, 9);
                $laps = self::r(3, 15);
                return self::decimal("One lap of the track is 0.$lap km. How many kilometers is $laps laps?", $lap * $laps, 1);
            default:
                $pieces = self::pick([4, 5, 8]);
                $each = 5 * self::r(3, 25);       // hundredths of a meter
                return self::decimal('A rope ' . LightningSkills::decimalString($pieces * $each, 2) . " meters long is cut into $pieces equal pieces. How many meters long is each piece?", $each, 2);
        }
    }

    private static function gen_fractions(): array {
        [$a, $b] = self::names(2);
        switch (self::r(1, 4)) {
            case 1:
                [$d1, $d2] = self::pick([[2, 3], [2, 4], [3, 4], [2, 5], [3, 6], [4, 8], [2, 6], [3, 5], [4, 5], [2, 8]]);
                $pages = self::lcm($d1, $d2) * self::r(2, 12);
                return self::whole("$a read 1/$d1 of a $pages-page book on Monday and 1/$d2 of the book on Tuesday. How many pages are left to read?",
                    $pages - intdiv($pages, $d1) - intdiv($pages, $d2));
            case 2:
                do {
                    $d = self::r(3, 8);
                    $n = self::r(1, $d - 1);
                } while (self::gcd($n, $d) !== 1);
                $class = $d * self::r(2, 6);
                return self::whole("$n/$d of the $class students in a class walk to school. How many do not walk?", $class - intdiv($class * $n, $d));
            case 3:
                [$d1, $d2] = self::pick([[4, 8], [2, 8], [3, 6], [2, 6], [5, 10], [2, 10], [3, 12], [4, 12], [6, 12], [2, 4]]);
                $n1 = self::r(1, max(1, intdiv($d1, 2)));
                $n2 = self::r(1, max(1, intdiv($d2, 2) - 1));
                return self::fraction("$a ate $n1/$d1 of a pizza and $b ate $n2/$d2 of it. What fraction of the pizza did they eat altogether?",
                    $n1 * $d2 + $n2 * $d1, $d1 * $d2);
            default:
                $d = self::pick([2, 3, 4]);
                $n = self::r(1, $d - 1);
                $batches = $d * self::r(1, 4);
                return self::whole("One batch of muffins needs $n/$d of a cup of flour. How many cups of flour do $batches batches need?", $n * intdiv($batches, $d));
        }
    }

    private static function gen_conversion(): array {
        [$a] = self::names(1);
        $d = self::pick([2, 4, 5, 8, 10, 20, 25]);
        do {
            $n = self::r(1, $d - 1);
        } while (self::gcd($n, $d) !== 1);
        $thousandths = intdiv($n * 1000, $d);
        $asDecimal = LightningSkills::decimalString($thousandths, 3);
        switch (self::r(1, 4)) {
            case 1:
                return self::decimal("A recipe uses $n/$d of a cup of sugar. Write $n/$d as a decimal.", $thousandths, 3);
            case 2:
                return self::fraction("$a ran $asDecimal of a mile. Write $asDecimal as a fraction.", $n, $d);
            case 3:
                return self::fraction("A jar is $asDecimal full. What fraction of the jar is empty?", $d - $n, $d);
            default:
                $extra = self::r(1, 9);
                return self::decimal("$a walked $n/$d of a mile and then 0.$extra of a mile more. How many miles is that altogether, as a decimal?", $thousandths + 100 * $extra, 3);
        }
    }

    private static function gen_rates(): array {
        [$a] = self::names(1);
        switch (self::r(1, 4)) {
            case 1:
                $per = self::r(3, 12);
                $t = self::r(2, 5);
                do {
                    $later = self::r(6, 15);
                } while ($later === $t);
                return self::whole('A printer prints ' . ($per * $t) . " pages in $t minutes. At that speed, how many pages does it print in $later minutes?", $per * $later);
            case 2:
                $each = 5 * self::r(5, 30);
                $n = self::r(3, 8);
                do {
                    $m = self::r(2, 12);
                } while ($m === $n);
                return self::dollars("$n apples cost " . self::money($n * $each) . ". At that price, how much do $m apples cost?", $m * $each);
            case 3:
                $wage = self::r(7, 15);
                $hours = self::r(4, 12);
                return self::whole("$a earns \$$wage an hour. How many hours must $a work to earn \$" . ($wage * $hours) . '?', $hours);
            default:
                $drops = 5 * self::r(2, 9);
                $hours = self::r(1, 3);
                return self::whole("A tap drips $drops times a minute. How many times does it drip in $hours " . ($hours === 1 ? 'hour' : 'hours') . '?', $drops * 60 * $hours);
        }
    }

    private static function gen_percents(): array {
        [$a] = self::names(1);
        // A percent, and what a number must be a multiple of for that percent of it to be whole.
        [$p, $unit] = self::pick([[10, 10], [20, 5], [25, 4], [50, 2], [75, 4], [5, 20], [30, 10], [40, 5], [60, 5]]);
        switch (self::r(1, 5)) {
            case 1:
                $n = $unit * self::r(2, 20);
                return self::whole("What is $p% of $n?", intdiv($p * $n, 100));
            case 2:
                $price = $unit * self::r(2, 16);
                return self::whole("A jacket that costs \$$price is on sale for $p% off. How many dollars is the sale price?", $price - intdiv($p * $price, 100));
            case 3:
                $bottom = self::pick([4, 5, 10, 20, 25]);
                $top = self::r(1, $bottom - 1);
                $times = self::r(1, intdiv(60, $bottom));
                return self::whole("$a got " . $top * $times . ' of the ' . $bottom * $times . ' questions on a quiz right. What percent is that?', intdiv(100 * $top, $bottom));
            case 4:
                $whole = $unit * self::r(2, 12);
                return self::whole("$p% of a number is " . intdiv($p * $whole, 100) . '. What is the number?', $whole);
            default:
                $before = $unit * self::r(2, 15);
                return self::whole("A club had $before members. This year it has $p% more. How many members does it have now?", $before + intdiv($p * $before, 100));
        }
    }

    private static function gen_ratios(): array {
        do {
            $a = self::r(1, 7);
            $b = self::r(1, 7);
        } while ($a === $b || self::gcd($a, $b) !== 1);
        $k = self::r(2, 9);
        switch (self::r(1, 5)) {
            case 1:
                $red = self::r(1, 2) === 1;
                return self::whole("A bag holds red and blue marbles in the ratio $a : $b. There are " . ($a + $b) * $k . ' marbles in all. How many are ' . ($red ? 'red' : 'blue') . '?', ($red ? $a : $b) * $k);
            case 2:
                return self::whole("At a shelter there are $a cats for every $b dogs. There are " . $a * $k . ' cats. How many dogs are there?', $b * $k);
            case 3:
                return self::whole('The ratio ' . $a * $k . ' : ' . $b * $k . " in simplest form is $a : what number?", $b);
            case 4:
                [$more, $fewer] = [max($a, $b), min($a, $b)];
                return self::whole("The ratio of boys to girls in a club is $more : $fewer. There are " . ($more - $fewer) * $k . ' more boys than girls. How many children are in the club?', ($more + $fewer) * $k);
            default:
                return self::whole("Green paint is made from $a cups of blue for every $b cups of yellow. How many cups of blue are needed to make " . ($a + $b) * $k . ' cups of green paint?', $a * $k);
        }
    }

    private static function gen_distance(): array {
        [$a, $b] = self::names(2);
        switch (self::r(1, 5)) {
            case 1:
                $speed = 10 * self::r(3, 7);
                $halves = self::r(3, 9);           // hours, in halves
                $time = intdiv($halves, 2) . ($halves % 2 === 1 ? '.5' : '');
                return self::whole("A train travels at $speed miles per hour for $time hours. How many miles does it go?", intdiv($speed * $halves, 2));
            case 2:
                $speed = 5 * self::r(8, 13);
                $hours = self::r(2, 7);
                return self::whole('A car drives ' . ($speed * $hours) . " miles at $speed miles per hour. How many hours does the trip take?", $hours);
            case 3:
                $r1 = self::r(6, 14);
                $r2 = self::r(6, 14);
                $hours = self::r(2, 5);
                return self::whole("$a and $b start " . (($r1 + $r2) * $hours) . " miles apart and cycle toward each other, $a at $r1 miles per hour and $b at $r2 miles per hour. After how many hours do they meet?", $hours);
            case 4:
                $slow = self::r(2, 5);
                $gap = self::r(1, 3);             // how much faster
                $head = $gap * self::r(1, 3);     // hours of head start, so the answer is whole
                $fast = $slow + $gap;
                return self::whole("$a walks at $slow miles per hour. $b sets off from the same place $head " . ($head === 1 ? 'hour' : 'hours') . " later, jogging at $fast miles per hour. How many hours does $b take to catch up?",
                    intdiv($slow * $head, $gap));
            default:
                $speed = self::r(4, 12);
                $halves = self::pick([3, 4, 5, 6]);
                if (($speed * $halves) % 2 === 1) {
                    $speed++;
                }
                $time = intdiv($halves, 2) . ($halves % 2 === 1 ? '.5' : '');
                return self::whole("$a ran " . intdiv($speed * $halves, 2) . " km in $time hours. What was $a's speed in km per hour?", $speed);
        }
    }

    private static function gen_area(): array {
        switch (self::r(1, 5)) {
            case 1:
                $w = self::r(2, 9);
                $l = $w + self::r(1, 8);
                return self::whole('A rectangle has a perimeter of ' . (2 * ($l + $w)) . " cm and is $l cm long. What is its area in square centimeters?", $l * $w);
            case 2:
                $l = self::r(6, 12);
                $w = self::r(5, 10);
                $cl = self::r(2, $l - 2);
                $cw = self::r(2, $w - 2);
                return self::whole("A rectangular room is $l m by $w m, but a $cl m by $cw m rectangle is cut out of one corner. What is the area of the floor in square meters?", $l * $w - $cl * $cw);
            case 3:
                $base = 2 * self::r(2, 10);
                $height = self::r(3, 12);
                return self::whole("A triangle has a base of $base cm and a height of $height cm. What is its area in square centimeters?", intdiv($base * $height, 2));
            case 4:
                $l = self::r(5, 12);
                $w = self::r(3, 9);
                $path = self::r(1, 2);
                return self::whole("A garden is $l m by $w m. A path $path m wide goes all the way around the outside of it. What is the area of the path in square meters?",
                    ($l + 2 * $path) * ($w + 2 * $path) - $l * $w);
            default:
                $side = self::r(3, 15);
                return self::whole('A square has a perimeter of ' . (4 * $side) . ' cm. What is its area in square centimeters?', $side * $side);
        }
    }

    private static function gen_averages(): array {
        [$a] = self::names(1);
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(4, 5);
                do {
                    $scores = [];
                    for ($i = 0; $i < $n; $i++) {
                        $scores[] = self::r(4, 20);
                    }
                } while (array_sum($scores) % $n !== 0);
                return self::whole("$a scored " . implode(', ', $scores) . " points in $n games. What is the mean number of points?", intdiv(array_sum($scores), $n));
            case 2:
                do {
                    $target = self::r(80, 92);
                    $scores = [$target + self::r(-8, 5), $target + self::r(-8, 5), $target + self::r(-8, 5)];
                    $need = 4 * $target - array_sum($scores);
                } while ($need > 100);
                return self::whole("$a scored " . implode(', ', $scores) . " on three tests. What must $a score on the fourth test to have a mean of exactly $target?", $need);
            case 3:
                $count = self::pick([5, 7]);
                $numbers = [];
                while (count($numbers) < $count) {
                    $numbers[self::r(3, 40)] = true;
                }
                $numbers = array_keys($numbers);
                $sorted = $numbers;
                sort($sorted);
                return self::whole('What is the median of ' . implode(', ', $numbers) . '?', $sorted[intdiv($count, 2)]);
            default:
                $mode = self::r(2, 12);
                $numbers = [$mode, $mode, $mode];
                $others = [];
                while (count($others) < 2) {
                    $other = self::r(2, 12);
                    if ($other !== $mode) {
                        $others[$other] = true;
                    }
                }
                [$x, $y] = array_keys($others);
                array_push($numbers, $x, $x, $y);
                // mix them up
                for ($i = count($numbers) - 1; $i > 0; $i--) {
                    $j = self::r(0, $i);
                    [$numbers[$i], $numbers[$j]] = [$numbers[$j], $numbers[$i]];
                }
                return self::whole('What is the mode of ' . implode(', ', $numbers) . '?', $mode);
        }
    }

    private static function gen_divisibility(): array {
        if (self::r(1, 4) === 1) {
            $by = self::pick([3, 4, 6, 9]);
            do {
                $numbers = [];
                while (count($numbers) < 5) {
                    $numbers[self::r(100, 999)] = true;
                }
                $numbers = array_keys($numbers);
                $count = count(array_filter($numbers, static fn(int $n): bool => $n % $by === 0));
            } while ($count < 1 || $count > 4);
            return self::whole("How many of these numbers are divisible by $by?  " . implode(', ', $numbers), $count);
        }
        for (;;) {
            $by = self::pick([3, 4, 6, 9]);
            $length = self::r(3, 4);
            $at = $by === 4 ? $length - self::r(1, 2) : self::r(0, $length - 1);    // for 4 only the last two digits matter
            $digits = [];
            for ($i = 0; $i < $length; $i++) {
                $digits[] = self::r($i === 0 ? 1 : 0, 9);
            }
            $works = [];
            for ($d = ($at === 0 ? 1 : 0); $d <= 9; $d++) {
                $digits[$at] = $d;
                if ((int)implode('', $digits) % $by === 0) {
                    $works[] = $d;
                }
            }
            if ($works === []) {
                continue;
            }
            $digits[$at] = '_';
            $shown = implode('', $digits);
            if (count($works) === 1) {
                return self::whole("The number $shown is divisible by $by. What is the missing digit?", $works[0]);
            }
            return self::r(1, 2) === 1
                ? self::whole("What is the largest digit that makes $shown divisible by $by?", max($works))
                : self::whole("What is the smallest digit that makes $shown divisible by $by?", min($works));
        }
    }

    private static function gen_factors(): array {
        [$a] = self::names(1);
        do {
            $x = self::r(4, 16);
            $y = self::r(4, 16);
            $g = self::gcd($x, $y);
        } while ($x === $y || $g === 1 || $g === min($x, $y) && self::r(1, 3) !== 1);
        switch (self::r(1, 5)) {
            case 1:
                return self::whole("Hot dogs come in packs of $x and buns in packs of $y. What is the smallest number of hot dogs $a can buy to have exactly as many hot dogs as buns?", self::lcm($x, $y));
            case 2:
                return self::whole("One bell rings every $x minutes and another every $y minutes. They ring together now. In how many minutes will they next ring together?", self::lcm($x, $y));
            case 3:
                $m = self::r(2, 5);
                return self::whole("$a has " . ($x * $m) . ' pencils and ' . ($y * $m) . ' erasers and wants to make identical gift bags, using everything. What is the largest number of bags ' . $a . ' can make?', $g * $m);
            case 4:
                $n = self::pick([12, 16, 18, 20, 24, 28, 30, 32, 36, 40, 42, 45, 48, 50, 60, 64, 72, 81, 100]);
                return self::whole("How many factors does $n have? (Count 1 and $n too.)", count(array_filter(range(1, $n), static fn(int $d): bool => $n % $d === 0)));
            default:
                $k = self::r(3, 9);
                $top = 10 * self::r(5, 20);
                return self::whole("How many multiples of $k are there from 1 to $top?", intdiv($top, $k));
        }
    }

    private static function gen_primes(): array {
        switch (self::r(1, 5)) {
            case 1:
                do {
                    $n = self::r(30, 200);
                } while (self::isPrime($n));
                $largest = 1;
                for ($d = 2, $m = $n; $m > 1; $d++) {
                    while ($m % $d === 0) {
                        $largest = $d;
                        $m = intdiv($m, $d);
                    }
                }
                return self::whole("What is the largest prime factor of $n?", $largest);
            case 2:
                $low = 10 * self::r(0, 8);
                $primes = array_values(array_filter(range($low + 1, $low + 10), [self::class, 'isPrime']));
                return self::whole("What is the sum of all the prime numbers between $low and " . ($low + 10) . '?', array_sum($primes));
            case 3:
                $n = self::r(20, 100);
                for ($p = $n + 1; !self::isPrime($p); $p++);
                return self::whole("What is the smallest prime number greater than $n?", $p);
            case 4:
                $low = 10 * self::r(0, 7);
                $high = $low + 10 * self::r(2, 3);
                return self::whole("How many prime numbers are there between $low and $high?", count(array_filter(range($low + 1, $high - 1), [self::class, 'isPrime'])));
            default:
                $p = self::pick([3, 5, 7, 11, 13]);
                do {
                    $q = self::pick([5, 7, 11, 13, 17, 19, 23]);
                } while ($q <= $p);
                return self::whole('Two prime numbers multiply to make ' . ($p * $q) . '. What is the larger one?', $q);
        }
    }

    private static function gen_remainders(): array {
        [$a] = self::names(1);
        switch (self::r(1, 5)) {
            case 1:
                $k = self::r(3, 9);
                $n = $k * self::r(5, 14) + self::r(1, $k - 1);
                return self::whole("$a shares $n stickers equally among $k friends, giving out as many as possible. How many stickers are left over?", $n % $k);
            case 2:
                do {
                    $x = self::r(3, 7);
                    $y = self::r(3, 7);
                } while ($x >= $y || self::gcd($x, $y) !== 1);
                $rem = self::r(1, $x - 1);
                $above = 10 * self::r(1, 4);
                for ($n = $above + 1; $n % $x !== $rem || $n % $y !== $rem; $n++);
                return self::whole("What is the smallest number greater than $above that leaves a remainder of $rem when it is divided by $x and also when it is divided by $y?", $n);
            case 3:
                $now = self::r(1, 12);
                $hours = self::r(20, 200);
                $then = ($now + $hours) % 12;
                return self::whole("It is $now o'clock now. What hour will the clock show $hours hours from now?", $then === 0 ? 12 : $then);
            case 4:
                $k = self::r(4, 9);
                $q = self::r(6, 15);
                $rem = self::r(1, $k - 1);
                return self::whole("A number is divided by $k. The answer is $q with a remainder of $rem. What is the number?", $k * $q + $rem);
            default:
                $per = self::r(4, 8);
                $n = $per * self::r(4, 12) + self::r(1, $per - 1);
                return self::whole("$n children are going on a trip in cars that hold $per children each. What is the smallest number of cars they need?", intdiv($n, $per) + 1);
        }
    }

    private static function gen_sequences(): array {
        $first = self::r(1, 12);
        $step = self::r(2, 9);
        $start = implode(', ', [$first, $first + $step, $first + 2 * $step, $first + 3 * $step]) . ', …';
        switch (self::r(1, 6)) {
            case 5:
                // How many three-digit numbers are in a list that runs from a small number to just past 1,000.
                $start = self::r(2, 30);
                $by = self::pick([3, 4, 6, 7, 8, 9, 11, 12]);
                $last = $start + $by * (intdiv(999 - $start, $by) + self::r(1, 3));
                $count = 0;
                for ($term = $start; $term <= $last; $term += $by) {
                    $count += (int)($term >= 100 && $term <= 999);
                }
                return self::whole("In the sequence $start, " . ($start + $by) . ', ' . ($start + 2 * $by) . ", and so on, each number is $by more than the one before. The last number in the list is " . number_format($last)
                    . '. How many three-digit numbers are in the list?', $count);
            case 6:
                // How many numbers are in a list, from its first and its last.
                $terms = self::r(12, 40);
                return self::whole("The list $first, " . ($first + $step) . ', ' . ($first + 2 * $step) . ', …, ' . ($first + ($terms - 1) * $step) . " goes up by $step each time. How many numbers are in the list?", $terms);
            case 1:
                $n = self::pick([10, 12, 15, 20, 25, 30, 50]);
                return self::whole("$start  What is the {$n}th number in this pattern?", $first + ($n - 1) * $step);
            case 2:
                $n = self::r(8, 30);
                return self::whole("$start  The number " . ($first + ($n - 1) * $step) . ' is in this pattern. Which place is it in? (The first number is in place 1.)', $n);
            case 3:
                $n = self::pick([6, 8, 10, 12]);
                return self::whole("$start  What is the sum of the first $n numbers in this pattern?", intdiv($n * (2 * $first + ($n - 1) * $step), 2));
            default:
                $rows = self::r(8, 20);
                return self::whole("A theater has $first seats in its first row, and each row has $step more seats than the row in front of it. How many seats are in row $rows?", $first + ($rows - 1) * $step);
        }
    }

    private static function gen_triangular(): array {
        switch (self::r(1, 4)) {
            case 1:
                $n = self::r(5, 15);
                return self::whole("At a party, $n people each shake hands once with every other person. How many handshakes are there?", intdiv($n * ($n - 1), 2));
            case 2:
                $n = self::r(6, 20);
                return self::whole("Cans are stacked in a triangle with 1 can in the top row, 2 in the next, 3 in the next, and so on. The stack has $n rows. How many cans are in it?", intdiv($n * ($n + 1), 2));
            case 3:
                $from = self::r(3, 20);
                $to = $from + self::r(5, 20);
                return self::whole("What is the sum of all the whole numbers from $from to $to?", intdiv(($from + $to) * ($to - $from + 1), 2));
            default:
                $n = self::r(7, 20);
                return self::whole('1 + 2 + 3 + … + n = ' . intdiv($n * ($n + 1), 2) . '. What is n?', $n);
        }
    }

    private static function gen_equations(): array {
        [$a] = self::names(1);
        switch (self::r(1, 5)) {
            case 1:
                $x = self::r(3, 15);
                $times = self::r(2, 5);
                $plus = self::r(1, 12);
                return self::whole("$a thinks of a number, multiplies it by $times and adds $plus. The answer is " . ($times * $x + $plus) . ". What was $a's number?", $x);
            case 2:
                $flat = self::r(2, 5);
                $per = self::r(2, 4);
                $miles = self::r(3, 12);
                return self::whole("A taxi charges \$$flat to start and \$$per for every mile. A ride cost \$" . ($flat + $per * $miles) . '. How many miles long was the ride?', $miles);
            case 3:
                $cows = self::r(2, 12);
                $chickens = self::r(2, 15);
                return self::r(1, 2) === 1
                    ? self::whole('A farm has only chickens and cows. Together they have ' . ($cows + $chickens) . ' heads and ' . (4 * $cows + 2 * $chickens) . ' legs. How many cows are there?', $cows)
                    : self::whole('A farm has only chickens and cows. Together they have ' . ($cows + $chickens) . ' heads and ' . (4 * $cows + 2 * $chickens) . ' legs. How many chickens are there?', $chickens);
            case 4:
                $n = self::r(2, 6);
                $each = self::r(2, 9);
                $pen = self::r(1, 5);
                return self::whole("$n notebooks and a \$$pen pen cost \$" . ($n * $each + $pen) . ' altogether. How many dollars does one notebook cost?', $each);
            default:
                $middle = self::r(8, 40);
                return self::r(1, 2) === 1
                    ? self::whole('Three whole numbers in a row (like 4, 5, 6) add up to ' . (3 * $middle) . '. What is the smallest of them?', $middle - 1)
                    : self::whole('Three whole numbers in a row (like 4, 5, 6) add up to ' . (3 * $middle) . '. What is the largest of them?', $middle + 1);
        }
    }

    private static function gen_venn(): array {
        [$x, $y] = self::pick([['play soccer', 'play piano'], ['have a dog', 'have a cat'], ['like apples', 'like bananas'], ['swim', 'ski'], ['speak Spanish', 'speak French'], ['like math', 'like art']]);
        $onlyX = self::r(2, 12);
        $onlyY = self::r(2, 12);
        $both = self::r(1, 9);
        $neither = self::r(1, 9);
        $total = $onlyX + $onlyY + $both + $neither;
        $inX = $onlyX + $both;
        $inY = $onlyY + $both;
        switch (self::r(1, 5)) {
            case 1:
                return self::whole("In a group of $total kids, $inX $x, $inY $y and $both do both. How many do neither?", $neither);
            case 2:
                return self::whole("In a group of $total kids, $inX $x and $inY $y. $neither do neither. How many do both?", $both);
            case 3:
                return self::whole("$inX kids $x and $inY kids $y. $both of them do both. How many $x but not the other?", $onlyX);
            case 4:
                return self::whole("$inX kids $x, $inY kids $y, $both do both, and $neither do neither. How many kids are there altogether?", $total);
            default:
                return self::whole("In a group of $total kids, $inX $x, $inY $y and $both do both. How many do exactly one of the two?", $onlyX + $onlyY);
        }
    }

    /** Clever computation: a problem of the first level of AMC 8–10. */
    private static function gen_shortcuts(): array {
        require_once __DIR__ . '/AmcSkills.php';
        $puzzle = AmcSkills::puzzle('amc_compute');
        unset($puzzle['skill']);
        return $puzzle;
    }

    private static function gen_counting(): array {
        [$a] = self::names(1);
        switch (self::r(1, 6)) {
            case 1:
                $shirts = self::r(2, 6);
                $pants = self::r(2, 5);
                $hats = self::r(2, 4);
                return self::whole("$a has $shirts shirts, $pants pairs of pants and $hats hats. How many different outfits of one shirt, one pair of pants and one hat can $a wear?", $shirts * $pants * $hats);
            case 2:
                $n = self::r(3, 6);
                return self::whole("In how many different orders can $n friends stand in a line?", (int)array_product(range(1, $n)));
            case 3:
                $n = self::r(4, 12);
                return self::whole("An ice cream shop has $n flavors. How many ways are there to choose 2 different flavors for a bowl? (The order does not matter.)", intdiv($n * ($n - 1), 2));
            case 4:
                $n = self::r(4, 7);
                $k = self::r(2, 3);
                $digits = implode(', ', range(1, $n));
                return self::whole("How many $k-digit numbers can be made from the digits $digits if no digit is used twice?", (int)array_product(range($n - $k + 1, $n)));
            case 5:
                $n = self::r(2, 5);
                $k = self::r(2, 4);
                return self::whole("A lock has $k dials, and each dial can be set to any of $n letters. How many different settings does the lock have?", $n ** $k);
            default:
                [$word, $ways] = self::pick([['BOOK', 12], ['NOON', 6], ['BALL', 12], ['LEVEL', 30], ['APPLE', 60], ['EGG', 3], ['SEES', 6], ['MOM', 3], ['KAYAK', 30], ['PIZZA', 60], ['GEESE', 20], ['HELLO', 60]]);
                return self::whole("In how many different orders can the letters of the word $word be written?", $ways);
        }
    }

    private static function gen_work(): array {
        [$a, $b] = self::names(2);
        // Two times alone whose time together is a whole number.
        [$x, $y, $together] = self::pick([[3, 6, 2], [4, 12, 3], [6, 12, 4], [10, 15, 6], [12, 24, 8], [20, 30, 12], [10, 40, 8], [15, 30, 10], [9, 18, 6], [4, 4, 2], [20, 5, 4], [30, 6, 5], [12, 4, 3], [24, 8, 6], [6, 6, 3], [30, 20, 12], [12, 6, 4]]);
        $job = self::pick(['paint a fence', 'mow the lawn', 'rake the yard', 'wash the windows', 'shovel the driveway']);
        switch (self::r(1, 4)) {
            case 1:
                return self::whole("$a can $job in $x hours. $b can do it in $y hours. Working together, how many hours do they take?", $together);
            case 2:
                return self::whole("Working together, $a and $b can $job in $together hours. Alone, $a takes $x hours. How many hours does $b take alone?", $y);
            case 3:
                [$fill, $drain, $net] = self::pick([[3, 6, 6], [4, 12, 6], [6, 12, 12], [10, 15, 30], [2, 6, 3], [4, 6, 12], [6, 10, 15], [6, 18, 9]]);
                return self::whole("A tap fills a tub in $fill minutes. With the plug out, a full tub drains in $drain minutes. If the tap is on and the plug is out, how many minutes does the empty tub take to fill?", $net);
            default:
                $workers = self::r(2, 4);
                $times = self::r(2, 3);
                $hours = $times * self::r(2, 6);
                return self::whole("$workers painters paint a wall in $hours hours. If they all work at the same speed, how many hours do " . ($workers * $times) . ' painters take?', intdiv($hours, $times));
        }
    }

    private static function gen_puzzles(): array {
        [$prompt, $answer] = self::pick(self::LOGIC_BANK);
        return self::whole($prompt, $answer);
    }

    private static function gen_cryptarithms(): array {
        [$sum, $letter, $digit] = self::pick(self::CRYPTARITHMS);
        return self::whole("$sum\nEach letter stands for a digit. Different letters are different digits, and no number starts with 0.\nWhat digit is $letter?", $digit);
    }
}
