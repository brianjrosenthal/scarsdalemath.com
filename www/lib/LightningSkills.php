<?php
declare(strict_types=1);

/**
 * Lightning arithmetic: the skills, and the problems made for them.
 *
 * Problems are made here from patterns, with no AI and no stored bank. This
 * class knows nothing about people, times or the database (that is
 * LightningManagement); it only makes problems and says what a typed answer
 * means.
 *
 * TO ADD A SKILL: add an entry to SKILLS and a private static method named
 * gen_{key}() that returns one problem (see numberProblem()). Nothing else
 * needs to change: the pick page, the boards, the worksheet and the tests all
 * read SKILLS. Never rename or reuse a key: recorded times are filed under it.
 *
 * A problem is an array:
 *   number: ['skill', 'type' => 'number', 'prompt' => '47 × 100', 'answer' => '4700']
 *   pick:   ['skill', 'type' => 'pick', 'prompt' => 'Which of these are divisible by 3?',
 *            'numbers' => [int, ...], 'choices' => ['1,236', ...], 'answer' => '1,4']
 * 'answer' is in the form normalizeAnswer() gives: digits with no commas for
 * a number, the 1-based places of the right tiles for a pick.
 */
final class LightningSkills {

    /** Problems in a round. */
    public const ROUND_LENGTH = 10;
    /** Numbers shown in one divisibility problem. */
    public const GRID_SIZE = 6;

    /**
     * key => what it is, in the order they are listed on the page. 'type' is
     * 'number' (type the answer) or 'pick' (tick the numbers 'divisor' divides).
     * @var array<string,array{title:string,trick:string,type:string,divisor?:int}>
     */
    public const SKILLS = [
        'times_10s' => [
            'title' => 'Multiply by 10, 100 or 1000',
            'trick' => 'Count the zeros, then attach them to the end. Zeros on both sides? Multiply the front numbers, then attach every zero.',
            'type' => 'number',
        ],
        'decimal_times_10s' => [
            'title' => 'Decimals × 10, 100 or 1000',
            'trick' => 'Count the zeros, then hop the decimal point that many places to the right.',
            'type' => 'number',
        ],
        'divide_10s' => [
            'title' => 'Divide by 10, 100 or 1000',
            'trick' => 'Count the zeros, then hop the decimal point that many places to the left. Zeros fill in at the front.',
            'type' => 'number',
        ],
        'divisible_3' => [
            'title' => 'Divisible by 3',
            'trick' => 'Add up the digits. If the sum is divisible by 3, so is the number.',
            'type' => 'pick', 'divisor' => 3,
        ],
        'divisible_9' => [
            'title' => 'Divisible by 9',
            'trick' => 'Add up the digits. If the sum is divisible by 9, so is the number.',
            'type' => 'pick', 'divisor' => 9,
        ],
        'divisible_6' => [
            'title' => 'Divisible by 6',
            'trick' => 'Two checks: it is even, and its digits add to a multiple of 3.',
            'type' => 'pick', 'divisor' => 6,
        ],
        'divisible_4' => [
            'title' => 'Divisible by 4',
            'trick' => 'Look at only the last two digits. If they make a number divisible by 4, so is the whole number.',
            'type' => 'pick', 'divisor' => 4,
        ],
        'square_5' => [
            'title' => 'Squaring numbers that end in 5',
            'trick' => 'Multiply the tens digit by the next number up, then write 25 at the end.',
            'type' => 'number',
        ],
        'even_times_5' => [
            'title' => 'Even number × 5',
            'trick' => 'Cut the number in half, then attach a zero.',
            'type' => 'number',
        ],
        'tens_same_ones_10' => [
            'title' => 'Same tens, ones add to 10',
            'trick' => 'Front: tens × the next number up. Back: ones × ones, written as two digits.',
            'type' => 'number',
        ],
        'chunk_division' => [
            'title' => 'Chunk division',
            'trick' => 'Split the number into chunks that each divide evenly. After the first chunk, each answer is as wide as its chunk.',
            'type' => 'number',
        ],
        'times_11' => [
            'title' => 'Multiply by 11',
            'trick' => 'Pull the two digits apart and drop their sum in the middle. Carry if the sum is 10 or more.',
            'type' => 'number',
        ],
    ];

    /** @var ?callable(int,int):int the dice; tests swap in a seeded one */
    private static $random = null;

    /** Use $random(min, max) for every choice from now on; null goes back to real dice. For tests. */
    public static function useRandom(?callable $random): void {
        self::$random = $random;
    }

    private static function r(int $min, int $max): int {
        return self::$random !== null ? (int)(self::$random)($min, $max) : random_int($min, $max);
    }

    private static function shuffled(array $items): array {
        $items = array_values($items);
        for ($i = count($items) - 1; $i > 0; $i--) {
            $j = self::r(0, $i);
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]];
        }
        return $items;
    }

    // ---- which skills ---------------------------------------------------------

    public static function isSkill(string $key): bool {
        return isset(self::SKILLS[$key]);
    }

    /**
     * The skills a request asked for: the real keys among $raw (an array, or
     * 'a,b,c'), each once, sorted by name so the same choice always gives the
     * same list whatever order it was ticked in.
     * @param array|string|null $raw
     * @return string[]
     */
    public static function selection($raw): array {
        $asked = is_array($raw) ? $raw : explode(',', (string)$raw);
        $keys = [];
        foreach ($asked as $key) {
            $key = is_string($key) ? trim($key) : '';
            if (self::isSkill($key)) {
                $keys[$key] = true;
            }
        }
        $keys = array_keys($keys);
        sort($keys, SORT_STRING);
        return $keys;
    }

    /** What a set of skills is filed under: its keys, sorted, joined by commas. */
    public static function setKey(array $skills): string {
        return implode(',', self::selection($skills));
    }

    /** The set key of a round with every skill there is today. */
    public static function allKey(): string {
        return self::setKey(array_keys(self::SKILLS));
    }

    /** A set of skills in words: "All skills", one skill's title, or which ones are mixed. */
    public static function label(string $setKey): string {
        if ($setKey === self::allKey()) {
            return 'All skills';
        }
        $skills = self::selection($setKey);
        $unknown = count(array_filter(explode(',', $setKey), static fn($k) => $k !== '')) - count($skills);
        if ($skills === []) {
            return 'Skills no longer here';
        }
        if (count($skills) === 1 && $unknown === 0) {
            return self::SKILLS[$skills[0]]['title'];
        }
        if ($unknown > 0 || count($skills) > 3) {
            return 'Mix of ' . (count($skills) + $unknown) . ' skills';
        }
        return 'Mix: ' . implode(' + ', array_map(static fn($k) => self::SKILLS[$k]['title'], $skills));
    }

    // ---- answers --------------------------------------------------------------

    /**
     * A typed number in one agreed form, so "4,700", "4700" and "04700.0" are
     * the same answer, and so are ".5", "0.5" and "0.50". '' when it is not a
     * number at all. lightning.js does exactly the same (normalizeNumber).
     */
    public static function normalizeNumber(string $raw): string {
        $s = (string)preg_replace('/[\s,]/', '', $raw);
        if (strlen($s) > 30 || preg_match('/^(\d*)(?:\.(\d*))?$/', $s, $m) !== 1) {
            return '';
        }
        $int = $m[1];
        $frac = $m[2] ?? '';
        if ($int === '' && $frac === '') {
            return '';
        }
        $int = ltrim($int, '0');
        $frac = rtrim($frac, '0');
        return ($int === '' ? '0' : $int) . ($frac === '' ? '' : '.' . $frac);
    }

    /** Ticked tiles in one agreed form: their places, 1 to GRID_SIZE, each once, in order. '' for none. */
    public static function normalizePick(string $raw): string {
        $places = [];
        foreach (preg_split('/[^0-9]+/', $raw) ?: [] as $place) {
            $n = (int)$place;
            if ($place !== '' && $n >= 1 && $n <= self::GRID_SIZE) {
                $places[$n] = true;
            }
        }
        ksort($places);
        return implode(',', array_keys($places));
    }

    /** What someone answered to $problem, in the form its 'answer' is kept in. */
    public static function normalizeAnswer(array $problem, string $raw): string {
        return ($problem['type'] ?? '') === 'pick' ? self::normalizePick($raw) : self::normalizeNumber($raw);
    }

    public static function isRight(array $problem, string $raw): bool {
        $given = self::normalizeAnswer($problem, $raw);
        return $given !== '' && $given === (string)$problem['answer'];
    }

    // ---- making problems --------------------------------------------------------

    /** One new problem for a skill. */
    public static function problem(string $skill): array {
        if (!self::isSkill($skill)) {
            throw new InvalidArgumentException('There is no skill called ' . $skill . '.');
        }
        if (self::SKILLS[$skill]['type'] === 'pick') {
            return self::gridProblem($skill);
        }
        $problem = self::{'gen_' . $skill}();
        $problem['skill'] = $skill;
        return $problem;
    }

    /** What makes two problems the same problem. */
    private static function identity(array $problem): string {
        return $problem['type'] === 'pick' ? implode(' ', $problem['numbers']) : (string)$problem['prompt'];
    }

    /**
     * $count different problems for one skill (a skill with fewer than $count
     * possible problems repeats some).
     * @return array<int,array>
     */
    public static function problems(string $skill, int $count): array {
        $problems = [];
        $seen = [];
        for ($i = 0; $i < $count; $i++) {
            $problems[] = self::unseenProblem($skill, $seen);
        }
        return $problems;
    }

    private static function unseenProblem(string $skill, array &$seen): array {
        for ($try = 0; ; $try++) {
            $problem = self::problem($skill);
            $id = $skill . '|' . self::identity($problem);
            if (!isset($seen[$id]) || $try >= 40) {
                $seen[$id] = true;
                return $problem;
            }
        }
    }

    /**
     * The problems of one round: ROUND_LENGTH of them, spread over the chosen
     * skills as evenly as it can be (with more skills than problems, each
     * problem is a different skill), in a random order, none twice.
     * @param string[] $skills
     * @return array<int,array>
     */
    public static function dealRound(array $skills): array {
        $skills = self::selection($skills);
        if ($skills === []) {
            throw new InvalidArgumentException('Pick at least one skill.');
        }
        $order = self::shuffled($skills);
        $problems = [];
        $seen = [];
        for ($i = 0; $i < self::ROUND_LENGTH; $i++) {
            $problems[] = self::unseenProblem($order[$i % count($order)], $seen);
        }
        return self::shuffled($problems);
    }

    /**
     * Numbers for a divisibility worksheet: $count different ones, about half
     * of them divisible, shuffled.
     * @return array<int,array{number:int,divisible:bool}>
     */
    public static function divisibilityNumbers(string $skill, int $count): array {
        $divisor = (int)(self::SKILLS[$skill]['divisor'] ?? 0);
        if ($divisor < 2) {
            throw new InvalidArgumentException($skill . ' is not a divisibility skill.');
        }
        $yes = intdiv($count, 2) + ($count % 2 === 1 ? self::r(0, 1) : 0);
        return self::divisibilityMix($divisor, $count, $yes);
    }

    private static function divisibilityMix(int $divisor, int $count, int $yesCount): array {
        $numbers = [];
        for ($i = 0; $i < $count; $i++) {
            for ($try = 0; ; $try++) {
                $n = self::divisibilityNumber($divisor, $i < $yesCount);
                if (!isset($numbers[$n]) || $try >= 40) {
                    break;
                }
            }
            $numbers[$n] = ['number' => $n, 'divisible' => $n % $divisor === 0];
        }
        return self::shuffled($numbers);
    }

    /**
     * A number of 2 to 5 digits that $divisor does or does not divide. The
     * ones it does not divide are near misses, the kind the trick is for:
     * multiples of 3 that are not multiples of 9, even numbers 4 does not
     * divide, and for 6 both odd multiples of 3 and even non-multiples.
     */
    private static function divisibilityNumber(int $divisor, bool $divisible): int {
        $roll = self::r(1, 20);
        $digits = $roll <= 4 ? 2 : ($roll <= 13 ? 3 : ($roll <= 18 ? 4 : 5));
        $low = 10 ** ($digits - 1);
        $high = 10 ** $digits - 1;
        $n = $divisor * self::r(intdiv($low, $divisor) + 1, intdiv($high, $divisor) - 1);
        if ($divisible) {
            return $n;
        }
        switch ($divisor) {
            case 9:
                return self::r(1, 2) === 1 ? $n + 3 * self::r(1, 2) : $n + [1, 2, 4, 5, 7, 8][self::r(0, 5)];
            case 6:
                return self::r(1, 2) === 1 ? $n + 3 : $n + 2 * self::r(1, 2);
            case 4:
                return self::r(1, 4) === 1 ? $n + 1 + 2 * self::r(0, 1) : $n + 2;
            default:
                return $n + self::r(1, $divisor - 1);
        }
    }

    /** A divisibility problem: GRID_SIZE numbers of which two, three or four are divisible. */
    private static function gridProblem(string $skill): array {
        $divisor = (int)self::SKILLS[$skill]['divisor'];
        $mix = self::divisibilityMix($divisor, self::GRID_SIZE, self::r(2, 4));
        $right = [];
        foreach ($mix as $i => $entry) {
            if ($entry['divisible']) {
                $right[] = $i + 1;
            }
        }
        $numbers = array_column($mix, 'number');
        return [
            'skill' => $skill,
            'type' => 'pick',
            'prompt' => 'Which of these are divisible by ' . $divisor . '?',
            'numbers' => $numbers,
            'choices' => array_map([self::class, 'formatNumber'], $numbers),
            'answer' => implode(',', $right),
        ];
    }

    // ---- writing numbers ------------------------------------------------------

    /** 12048 -> "12,048"; "2600.5" -> "2,600.5". How numbers are printed in a problem. */
    public static function formatNumber($number): string {
        $parts = explode('.', (string)$number, 2);
        return number_format((int)$parts[0]) . (isset($parts[1]) ? '.' . $parts[1] : '');
    }

    /** $digits with the decimal point $places from the right, exactly: (35, 3) -> "0.035", (47, -2) -> "4700". */
    public static function decimalString(int $digits, int $places): string {
        if ($places <= 0) {
            return (string)($digits * 10 ** -$places);
        }
        $s = str_pad((string)$digits, $places + 1, '0', STR_PAD_LEFT);
        $frac = rtrim(substr($s, -$places), '0');
        return substr($s, 0, -$places) . ($frac === '' ? '' : '.' . $frac);
    }

    /** A type-the-answer problem. $answer is a whole number or a decimalString(). */
    private static function numberProblem(string $prompt, $answer): array {
        return ['type' => 'number', 'prompt' => $prompt, 'answer' => (string)$answer];
    }

    // ---- one generator per skill ----------------------------------------------
    // Each makes what its trick page's practice grid holds; the page's "super
    // speed tip" variant turns up as a minority.

    /** 47 × 100, and about one time in three zeros on both sides: 40 × 300. */
    private static function gen_times_10s(): array {
        if (self::r(1, 3) === 1) {
            $zerosA = self::r(1, 3);
            $a = self::r(2, 9) * 10 ** $zerosA;
            $b = self::r(2, 9) * 10 ** self::r(0, min(2, 4 - $zerosA));
            if (self::r(1, 2) === 1) {
                [$a, $b] = [$b, $a];
            }
            return self::numberProblem(self::formatNumber($a) . ' × ' . self::formatNumber($b), $a * $b);
        }
        $power = 10 ** self::r(1, 3);
        $a = self::r(1, 5) === 1 ? self::r(1, 9) * 10 ** self::r(1, 2) : self::r(2, 99);
        return self::numberProblem(self::formatNumber($a) . ' × ' . $power, $a * $power);
    }

    /** 3.47 × 10, 0.07 × 100, 2.6 × 1000. */
    private static function gen_decimal_times_10s(): array {
        $places = self::r(1, 3);
        do {
            $digits = self::r(1, $places === 3 ? 9999 : 999);
        } while ($digits % 10 === 0);
        $hops = self::r(1, 3);
        return self::numberProblem(
            self::formatNumber(self::decimalString($digits, $places)) . ' × ' . 10 ** $hops,
            self::decimalString($digits, $places - $hops)
        );
    }

    /** 470 ÷ 10, 26 ÷ 100, 3.6 ÷ 10: the answer is often a decimal. */
    private static function gen_divide_10s(): array {
        $roll = self::r(1, 20);
        if ($roll <= 5) {                       // a decimal to start with
            do {
                $digits = self::r(1, 999);
            } while ($digits % 10 === 0);
            $hops = self::r(1, 2);
            return self::numberProblem(
                self::formatNumber(self::decimalString($digits, 1)) . ' ÷ ' . 10 ** $hops,
                self::decimalString($digits, 1 + $hops)
            );
        }
        $dividend = $roll <= 12 ? self::r(1, 99) * 10 ** self::r(1, 3) : self::r(1, 999);
        $hops = self::r(1, 3);
        return self::numberProblem(self::formatNumber($dividend) . ' ÷ ' . 10 ** $hops, self::decimalString($dividend, $hops));
    }

    /** 45 × 45, from 15 to 125. */
    private static function gen_square_5(): array {
        $n = 10 * self::r(1, 12) + 5;
        return self::numberProblem($n . ' × ' . $n, $n * $n);
    }

    /** 48 × 5; about one time in three a three- or four-digit number. */
    private static function gen_even_times_5(): array {
        $roll = self::r(1, 15);
        $n = 2 * ($roll <= 10 ? self::r(6, 49) : ($roll <= 14 ? self::r(51, 499) : self::r(501, 2499)));
        return self::numberProblem(self::formatNumber($n) . ' × 5', $n * 5);
    }

    /** 43 × 47, 91 × 99. */
    private static function gen_tens_same_ones_10(): array {
        $tens = 10 * self::r(1, 9);
        $ones = self::r(1, 9);
        $a = $tens + $ones;
        $b = $tens + 10 - $ones;
        return self::numberProblem($a . ' × ' . $b, $a * $b);
    }

    /**
     * 2,412 ÷ 4: a dividend put together from chunks that each divide evenly
     * (24 | 12), so the quotient is the chunks' answers side by side, each
     * after the first as wide as its chunk (6 | 03).
     */
    private static function gen_chunk_division(): array {
        $divisor = self::r(2, 9);
        $dividend = '';
        $quotient = '';
        do {
            $first = $dividend === '';
            $q = (!$first && !str_contains($dividend, '0') && self::r(1, 8) === 1) ? 0 : self::r(1, 9);
            $chunk = (string)($q * $divisor);
            $dividend .= $chunk;
            $quotient .= $first ? (string)$q : str_pad((string)$q, strlen($chunk), '0', STR_PAD_LEFT);
            $length = strlen($dividend);
        } while ($length < 3 || ($length < 4 && self::r(1, 2) === 1));
        return self::numberProblem(self::formatNumber($dividend) . ' ÷ ' . $divisor, $quotient);
    }

    /** 43 × 11, with and without a carry; about one time in five three digits: 132 × 11. */
    private static function gen_times_11(): array {
        $threeDigits = self::r(1, 5) === 1;
        do {
            $n = $threeDigits ? self::r(101, 999) : self::r(12, 99);
        } while ($n % 10 === 0);
        return self::numberProblem($n . ' × 11', $n * 11);
    }
}
