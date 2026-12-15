<?php
declare(strict_types=1);

/**
 * The multi-skill problems of levels 1 to 4 (MixedSkillsPuzzles), the first
 * four of the seven Easy levels: the gentlest two-step problems. Each takes
 * one step with one skill of the earlier levels (find the other side, the
 * missing number, the price of one, the whole class) and a second step with
 * another (the area, the median, the change, how many more). Every type is
 * made from numbers drawn at random; none is a bank.
 */
final class MixedSkillsA {
    use MixedSkillsCore;

    /** name => ['level' => 1..4, 'skills' => [keys of MixedSkillsPuzzles::SKILL_NAMES], 'about' => what the two steps are] */
    public const TYPES = [
        // Level 1
        'perimeter_to_area' => ['level' => 1, 'skills' => ['area', 'equations'], 'about' => 'From the perimeter and one side of a rectangle to the other side, then the area.'],
        'mean_median' => ['level' => 1, 'skills' => ['averages', 'equations'], 'about' => 'From the mean of five numbers to the one that is missing, then the median of all five.'],
        'unit_price_change' => ['level' => 1, 'skills' => ['decimals', 'rates'], 'about' => 'From the price of a few to the price of one and of another number, then the change in cents.'],
        'pages_per_hour' => ['level' => 1, 'skills' => ['rates', 'conversion'], 'about' => 'Turn hours into minutes, then scale a rate given for a few minutes.'],
        'term_difference' => ['level' => 1, 'skills' => ['sequences', 'shortcuts'], 'about' => 'Find the step of a pattern, then count the steps between two far-off terms instead of finding them.'],
        'even_factors' => ['level' => 1, 'skills' => ['factors', 'counting'], 'about' => 'List the factors of a number in pairs, then count the even (or odd) ones.'],
        // Level 2
        'ribbon_pieces' => ['level' => 2, 'skills' => ['measurement', 'conversion', 'remainders'], 'about' => 'Turn meters into centimeters, then divide with a remainder: the pieces, or what is left over.'],
        'ratio_difference' => ['level' => 2, 'skills' => ['ratios', 'equations'], 'about' => 'From a ratio and a difference to the size of one part, then the total.'],
        'speed_minutes' => ['level' => 2, 'skills' => ['distance', 'conversion'], 'about' => 'Turn minutes into a fraction of an hour (or back), then use distance = speed × time.'],
        'fraction_of_what_is_left' => ['level' => 2, 'skills' => ['fractions', 'equations'], 'about' => 'A fraction of the money, then a fraction of what is LEFT, forwards or working backwards.'],
        'primes_in_range' => ['level' => 2, 'skills' => ['primes', 'shortcuts'], 'about' => 'Find the primes between two numbers, then add them cleverly.'],
        'multiples_between' => ['level' => 2, 'skills' => ['divisibility', 'counting'], 'about' => 'Find the first and the last multiple in a range, then count from one to the other.'],
        // Level 3
        'mean_next_score' => ['level' => 3, 'skills' => ['averages', 'equations'], 'about' => 'From a mean to a total, then the score that brings the total to what the new mean needs.'],
        'tiles_for_floor' => ['level' => 3, 'skills' => ['area', 'conversion'], 'about' => 'Turn meters into centimeters, then count the tiles along each side and multiply.'],
        'weeks_and_days' => ['level' => 3, 'skills' => ['remainders', 'measurement'], 'about' => 'Days of the week repeat every 7: a remainder gives the day, or the last date that falls on it.'],
        'multiples_of_either' => ['level' => 3, 'skills' => ['counting', 'divisibility'], 'about' => 'Count the multiples of each number, then take away the ones counted twice.'],
        'fraction_of_class' => ['level' => 3, 'skills' => ['fractions', 'ratios'], 'about' => 'The rest of the group is the other fraction: find one part, then the whole or the difference.'],
        'consecutive_sum' => ['level' => 3, 'skills' => ['shortcuts', 'averages'], 'about' => 'The middle of consecutive numbers is their mean: divide the sum, then step out to the end.'],
        // Level 4
        'percent_then_fraction' => ['level' => 4, 'skills' => ['percents', 'fractions'], 'about' => 'From a percent of a number back to the number, then a fraction of it.'],
        'ages_mean_difference' => ['level' => 4, 'skills' => ['averages', 'equations'], 'about' => 'From the mean of the ages to their sum, then a sum and a difference give each age.'],
        'handshakes_and_more' => ['level' => 4, 'skills' => ['triangular', 'counting'], 'about' => 'Count the handshakes among the children (1 + 2 + …), then add the ones with the adults.'],
        'sequence_multiples' => ['level' => 4, 'skills' => ['sequences', 'divisibility'], 'about' => 'Find the first multiple in a pattern and how often they come, then count them in the first terms.'],
        'venn_fractions' => ['level' => 4, 'skills' => ['venn', 'fractions'], 'about' => 'The two fractions overlap by the fraction in both: find it, then the whole group from the number in both.'],
        'coins_value' => ['level' => 4, 'skills' => ['decimals', 'equations'], 'about' => 'Suppose every coin is the smaller kind, then make up the missing cents by swapping coins.'],
    ];

    // ───────────────────────── Level 1 ─────────────────────────

    public static function t_perimeter_to_area(): ?array {
        [$length, $width] = [self::r(6, 16), self::r(2, 11)];
        if ($length <= $width) {
            return null;
        }
        [$thing, $unit] = self::pick([['rectangle', 'cm'], ['rectangular garden', 'meters'], ['rectangular rug', 'feet'], ['rectangular poster', 'inches'], ['rectangular field', 'meters'], ['rectangular card', 'cm']]);
        $side = self::pick([$length, $width]);
        $perimeter = 2 * ($length + $width);
        $square = ['cm' => 'square centimeters', 'meters' => 'square meters', 'feet' => 'square feet', 'inches' => 'square inches'][$unit];
        return [
            'prompt' => "A $thing has a perimeter of $perimeter $unit. One of its sides is $side $unit long. What is its area, in $square?",
            'answer' => $length * $width,
            'given' => ['perimeter' => $perimeter, 'side' => $side, 'unit' => $unit],
        ];
    }

    public static function t_mean_median(): ?array {
        $four = [];
        while (count($four) < 4) {
            $four[self::r(2, 22)] = true;
        }
        $four = self::shuffled(array_keys($four));
        $mean = self::r(6, 16);
        $fifth = 5 * $mean - array_sum($four);
        if ($fifth < 1 || $fifth > 30 || in_array($fifth, $four, true)) {
            return null;
        }
        $all = [...$four, $fifth];
        sort($all);
        return [
            'prompt' => "The mean of five numbers is $mean. Four of the numbers are {$four[0]}, {$four[1]}, {$four[2]} and {$four[3]}. What is the median of all five numbers?",
            'answer' => $all[2],
            'given' => ['mean' => $mean, 'four' => $four],
        ];
    }

    public static function t_unit_price_change(): ?array {
        [$a] = self::names(1);
        $thing = self::pick(['pencils', 'erasers', 'stickers', 'apples', 'muffins', 'pens', 'markers', 'oranges']);
        $pack = self::r(2, 5);
        $each = 5 * self::r(6, 24);                 // 30 cents to $1.20
        $buys = self::r(3, 9);
        if ($buys === $pack || $buys % $pack === 0) {
            return null;                            // twice as many is one step, not two
        }
        $cost = $buys * $each;
        $bill = $cost < 500 ? 5 : ($cost < 1000 ? 10 : 20);
        return [
            'prompt' => "At a shop, $pack $thing cost " . self::money($pack * $each) . ". $a buys $buys $thing at that price and pays with a \$$bill bill. How many cents does $a get back in change?",
            'answer' => $bill * 100 - $cost,
            'given' => ['pack' => $pack, 'pack_cents' => $pack * $each, 'buys' => $buys, 'bill' => $bill],
        ];
    }

    public static function t_pages_per_hour(): ?array {
        [$a] = self::names(1);
        $minutes = self::pick([10, 12, 15, 20, 30]);
        $hours = self::r(2, 5);
        [$start, $made, $low, $high, $question] = self::pick([
            ["$a reads", 'pages', 6, 16, "how many pages does $a read"],
            ['A machine fills', 'bottles', 20, 60, 'how many bottles does the machine fill'],
            ['A printer prints', 'pages', 12, 40, 'how many pages does the printer print'],
            ["$a folds", 'paper cranes', 3, 9, "how many paper cranes does $a fold"],
            ['A baker makes', 'rolls', 15, 45, 'how many rolls does the baker make'],
            ["$a knits", 'rows', 4, 12, "how many rows does $a knit"],
        ]);
        $amount = self::r($low, $high);
        return [
            'prompt' => "$start $amount $made every $minutes minutes. At that rate, $question in " . self::count($hours, 'hour') . '?',
            'answer' => intdiv(60, $minutes) * $hours * $amount,
            'given' => ['amount' => $amount, 'minutes' => $minutes, 'hours' => $hours],
        ];
    }

    public static function t_term_difference(): ?array {
        [$start, $step] = [self::r(2, 15), self::r(3, 12)];
        [$early, $late] = self::pick([[20, 30], [10, 20], [15, 25], [30, 50], [10, 30], [25, 40], [12, 20], [40, 60], [20, 50], [35, 45]]);
        $shown = [$start, $start + $step, $start + 2 * $step, $start + 3 * $step];
        return [
            'prompt' => 'A pattern starts ' . implode(', ', $shown) . ', … and goes on adding the same amount each time. How much bigger is the ' . self::ordinal($late)
                . ' number of the pattern than the ' . self::ordinal($early) . ' number?',
            'answer' => ($late - $early) * $step,
            'given' => ['shown' => $shown, 'early' => $early, 'late' => $late],
        ];
    }

    public static function t_even_factors(): ?array {
        $number = 2 * self::r(6, 60);
        $want = self::pick(['even', 'odd']);
        [$all, $odd] = [0, 0];
        for ($f = 1; $f <= $number; $f++) {
            if ($number % $f === 0) {
                $all++;
                $odd += $f % 2;
            }
        }
        if ($all < 6 || $all > 16 || $odd < 2) {
            return null;                            // too few to be worth listing, or too many; a power of 2 has one odd factor
        }
        return [
            'prompt' => "The factors of $number include 1 and $number itself. How many of the factors of $number are $want numbers?",
            'answer' => $want === 'odd' ? $odd : $all - $odd,
            'given' => ['number' => $number, 'want' => $want],
        ];
    }

    // ───────────────────────── Level 2 ─────────────────────────

    public static function t_ribbon_pieces(): ?array {
        [$a] = self::names(1);
        $thing = self::pick(['ribbon', 'rope', 'wire', 'string', 'tape']);
        $halves = self::r(4, 18);                   // 2 to 9 meters, by halves
        $total = 50 * $halves;
        $piece = self::pick([15, 30, 35, 40, 45, 60, 70, 75, 80, 90, 120]);
        $pieces = intdiv($total, $piece);
        $left = $total % $piece;
        if ($left === 0 || $pieces < 3) {
            return null;
        }
        $meters = $halves % 2 === 0 ? (string)intdiv($halves, 2) : intdiv($halves, 2) . '.5';
        $asks = self::pick(['pieces', 'left']);
        return [
            'prompt' => "A piece of $thing is $meters meters long. $a cuts as many pieces as possible from it, each exactly $piece cm long. "
                . ($asks === 'pieces' ? "How many pieces does $a cut?" : "How many centimeters of $thing are left over?"),
            'answer' => $asks === 'pieces' ? $pieces : $left,
            'given' => ['meters' => $meters, 'piece' => $piece, 'asks' => $asks],
        ];
    }

    public static function t_ratio_difference(): ?array {
        [$small, $big] = self::pick([[1, 3], [1, 4], [2, 5], [3, 5], [1, 5], [2, 7], [3, 7], [4, 7], [1, 6], [3, 8], [5, 8], [2, 9], [5, 7], [4, 9]]);
        $unit = self::r(2, 12);
        $more = ($big - $small) * $unit;
        [$where, $first, $second, $question] = self::pick([
            ['In a bag, the numbers of red marbles and blue marbles', 'red marbles', 'blue marbles', 'How many marbles are in the bag altogether?'],
            ['At a shelter, the numbers of cats and dogs', 'cats', 'dogs', 'How many cats and dogs are at the shelter altogether?'],
            ['In a pond, the numbers of frogs and fish', 'frogs', 'fish', 'How many frogs and fish are in the pond altogether?'],
            ['In a box, the numbers of pens and pencils', 'pens', 'pencils', 'How many pens and pencils are in the box altogether?'],
            ['On a farm, the numbers of goats and sheep', 'goats', 'sheep', 'How many goats and sheep are on the farm altogether?'],
        ]);
        return [
            'prompt' => "$where are in the ratio $small : $big. There are $more more $second than $first. $question",
            'answer' => ($small + $big) * $unit,
            'given' => ['small' => $small, 'big' => $big, 'more' => $more],
        ];
    }

    public static function t_speed_minutes(): ?array {
        [$who, $again, $verb, $low, $high, $by] = self::pick([
            ['A train', 'the train', 'travel', 12, 36, 5],          // 60 to 180 km per hour
            ['A car', 'the car', 'travel', 8, 18, 5],               // 40 to 90
            ['A cyclist', 'the cyclist', 'ride', 4, 10, 3],         // 12 to 30
            ['A bus', 'the bus', 'travel', 6, 12, 6],               // 36 to 72
            ['A boat', 'the boat', 'travel', 3, 8, 6],              // 18 to 48
        ]);
        $speed = $by * self::r($low, $high);
        $minutes = self::pick([10, 12, 15, 20, 24, 30, 36, 40, 45, 48, 50, 75, 80, 90]);
        if ($speed === 60 || $speed * $minutes % 60 !== 0) {     // at 60 km per hour there is nothing to convert
            return null;
        }
        $distance = intdiv($speed * $minutes, 60);
        if ($distance < 3) {
            return null;
        }
        $asks = self::pick(['distance', 'minutes']);
        return [
            'prompt' => "$who moves at a steady speed of $speed km per hour. "
                . ($asks === 'distance' ? "How many kilometers does $again $verb in $minutes minutes?" : "How many minutes does $again take to $verb $distance km?"),
            'answer' => $asks === 'distance' ? $distance : $minutes,
            'given' => ['speed' => $speed, 'asks' => $asks, 'known' => $asks === 'distance' ? $minutes : $distance],
        ];
    }

    public static function t_fraction_of_what_is_left(): ?array {
        [$a] = self::names(1);
        [$one, $two] = self::pick([['a book', 'lunch'], ['a game', 'a snack'], ['a kite', 'a drink'], ['a puzzle', 'stickers'], ['a ball', 'a comic']]);
        $backwards = self::r(1, 2) === 1;
        [$first, $second] = $backwards ? [self::r(2, 3), self::r(2, 4)] : [self::r(2, 5), self::r(2, 5)];
        $money = $first * $second * self::r(1, 8);
        if ($money < 12 || $money > 120) {
            return null;
        }
        $left = intdiv($money, $first) * ($first - 1);
        $left = intdiv($left, $second) * ($second - 1);
        if ($backwards) {
            return [
                'prompt' => "$a had some money. $a spent 1/$first of it on $one, and then spent 1/$second of what was LEFT on $two. After that, $a had \$$left. How many dollars did $a have at first?",
                'answer' => $money,
                'given' => ['backwards' => true, 'first' => $first, 'second' => $second, 'dollars' => $left],
            ];
        }
        return [
            'prompt' => "$a has \$$money. $a spends 1/$first of it on $one, and then spends 1/$second of what is LEFT on $two. How many dollars does $a have now?",
            'answer' => $left,
            'given' => ['backwards' => false, 'first' => $first, 'second' => $second, 'dollars' => $money],
        ];
    }

    public static function t_primes_in_range(): ?array {
        $low = self::r(8, 88);
        $high = $low + self::r(8, 24);
        if (self::isPrime($low) || self::isPrime($high) || $high > 100) {
            return null;
        }
        $primes = [];
        for ($p = $low + 1; $p < $high; $p++) {
            if (self::isPrime($p)) {
                $primes[] = $p;
            }
        }
        if (count($primes) < 3 || count($primes) > 5) {
            return null;
        }
        return [
            'prompt' => "What is the sum of all the prime numbers between $low and $high?",
            'answer' => array_sum($primes),
            'given' => ['low' => $low, 'high' => $high],
        ];
    }

    public static function t_multiples_between(): ?array {
        if (self::r(1, 4) === 1) {
            // every two-digit (or three-digit) multiple
            if (self::r(1, 2) === 1) {
                $of = self::pick([4, 6, 7, 8, 9, 11, 12, 13, 14, 15, 16]);
                [$digits, $low, $high] = ['two-digit', 10, 99];
            } else {
                $of = self::pick([20, 25, 30, 40, 45, 50, 60, 75, 90]);
                [$digits, $low, $high] = ['three-digit', 100, 999];
            }
            return [
                'prompt' => "How many $digits numbers are multiples of $of?",
                'answer' => intdiv($high, $of) - intdiv($low - 1, $of),
                'given' => ['of' => $of, 'low' => $low, 'high' => $high],
            ];
        }
        $of = self::r(6, 15);
        $low = self::r(20, 150);
        $high = $low + self::r(40, 120);
        if ($low % $of === 0 || $high % $of === 0) {
            return null;                            // so that "between" cannot be read two ways
        }
        return [
            'prompt' => "How many multiples of $of are there between $low and $high?",
            'answer' => intdiv($high, $of) - intdiv($low, $of),
            'given' => ['of' => $of, 'low' => $low, 'high' => $high],
        ];
    }

    // ───────────────────────── Level 3 ─────────────────────────

    public static function t_mean_next_score(): ?array {
        [$a] = self::names(1);
        [$tests, $mean, $up] = [self::r(3, 7), self::r(68, 90), self::r(1, 3)];
        $next = $mean + $up * ($tests + 1);
        if ($next > 100) {
            return null;
        }
        [$what, $each] = self::pick([['tests', 'test'], ['quizzes', 'quiz'], ['spelling tests', 'spelling test']]);
        return [
            'prompt' => "After $tests $what, $a's mean score is $mean. What score does $a need on the next $each to bring the mean of all " . ($tests + 1) . " scores up to exactly " . ($mean + $up) . '?',
            'answer' => $next,
            'given' => ['tests' => $tests, 'mean' => $mean, 'target' => $mean + $up],
        ];
    }

    public static function t_tiles_for_floor(): ?array {
        [$length, $width] = [self::r(3, 8), self::r(2, 6)];
        $tile = self::pick([20, 25, 50, 40]);
        if ($length <= $width || $length * 100 % $tile !== 0 || $width * 100 % $tile !== 0) {
            return null;
        }
        [$floor, $tiles, $verb] = self::pick([['A kitchen floor', 'tiles', 'cover the floor'], ['A patio', 'paving stones', 'cover the patio'], ['A hallway floor', 'tiles', 'cover the floor'], ['A wall', 'tiles', 'cover the wall']]);
        $is = $floor === 'A wall' ? "is a rectangle $length meters long and $width meters high" : "is a rectangle $length meters long and $width meters wide";
        return [
            'prompt' => "$floor $is. It is to be covered with square $tiles that are $tile cm on each side. How many $tiles are needed to $verb?",
            'answer' => intdiv($length * 100, $tile) * intdiv($width * 100, $tile),
            'given' => ['length' => $length, 'width' => $width, 'tile' => $tile],
        ];
    }

    public const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    public static function t_weeks_and_days(): ?array {
        $today = self::r(0, 6);
        if (self::r(1, 2) === 1) {
            $after = self::r(20, 100);
            if ($after % 7 === 0) {
                return null;
            }
            return [
                'prompt' => 'Number the days of the week so that Monday is 1, Tuesday is 2, and so on up to Sunday, which is 7. Today is a ' . self::DAYS[$today]
                    . ". What is the number of the day of the week that it will be $after days from today?",
                'answer' => ($today + $after) % 7 + 1,
                'given' => ['asks' => 'number', 'today' => self::DAYS[$today], 'after' => $after],
            ];
        }
        [$month, $days] = self::pick([['January', 31], ['March', 31], ['April', 30], ['May', 31], ['June', 30], ['September', 30], ['October', 31], ['November', 30]]);
        $date = self::r(1, 7);
        $wanted = self::r(1, 3) === 1 ? $today : self::r(0, 6);
        $first = ($date - 1 + ($wanted - $today + 7) % 7) % 7 + 1;     // the first date of the month that is the wanted day
        $last = $first + 7 * intdiv($days - $first, 7);
        return [
            'prompt' => "$month has $days days. One year, $month $date is a " . self::DAYS[$today] . ". What is the date (the number of the day in the month) of the last "
                . self::DAYS[$wanted] . " of $month that year?",
            'answer' => $last,
            'given' => ['asks' => 'date', 'month' => $month, 'days' => $days, 'date' => $date, 'today' => self::DAYS[$today], 'wanted' => self::DAYS[$wanted]],
        ];
    }

    public static function t_multiples_of_either(): ?array {
        [$one, $two] = self::pick([[2, 3], [2, 5], [3, 4], [3, 5], [2, 7], [4, 6], [3, 7], [4, 5], [6, 9], [4, 10], [6, 8], [5, 6], [2, 9], [3, 10]]);
        $top = self::pick([30, 40, 50, 60, 70, 80, 90, 100, 120]);
        $both = self::lcm($one, $two);
        if (intdiv($top, $both) < 1) {
            return null;
        }
        return [
            'prompt' => "How many of the whole numbers from 1 to $top are multiples of $one or of $two (or of both)?",
            'answer' => intdiv($top, $one) + intdiv($top, $two) - intdiv($top, $both),
            'given' => ['one' => $one, 'two' => $two, 'top' => $top],
        ];
    }

    public static function t_fraction_of_class(): ?array {
        [$top, $bottom] = self::pick([[1, 3], [2, 3], [1, 4], [3, 4], [2, 5], [3, 5], [1, 5], [4, 5], [3, 8], [5, 8], [2, 7], [3, 7], [4, 7], [4, 9], [5, 9], [1, 6], [5, 6], [3, 10], [7, 10]]);
        [$place, $things, $first, $second, $most, $where] = self::pick([
            ['In a class', 'students', 'boys', 'girls', 40, 'in the class'],
            ['In a bag of marbles', 'marbles', 'red', 'blue', 120, 'in the bag'],
            ['On a farm', 'animals', 'sheep', 'goats', 120, 'on the farm'],
            ['On a shelf', 'books', 'novels', 'comics', 90, 'on the shelf'],
            ['In a choir', 'singers', 'adults', 'children', 80, 'in the choir'],
        ]);
        $all = $bottom * self::r(2, 12);
        if ($all < 12 || $all > $most) {
            return null;
        }
        $one = intdiv($all, $bottom) * $top;
        $other = $all - $one;
        $asks = self::pick(['all', 'more', 'first']);
        $marbles = $things === 'marbles';
        $names = $marbles ? ["$first marbles", "$second marbles"] : [$first, $second];
        [$bigger, $smaller] = $one > $other ? $names : [$names[1], $names[0]];
        $question = [
            'all' => "How many $things are $where?",
            'more' => "How many more $bigger than $smaller are $where?",
            'first' => "How many {$names[0]} are $where?",
        ][$asks];
        return [
            'prompt' => "$place, $top/$bottom of the $things are $first and the rest are $second. There are $other {$names[1]}. $question",
            'answer' => ['all' => $all, 'more' => abs($one - $other), 'first' => $one][$asks],
            'given' => ['top' => $top, 'bottom' => $bottom, 'other' => $other, 'asks' => $asks],
        ];
    }

    public static function t_consecutive_sum(): ?array {
        $count = self::pick([5, 7]);
        [$kind, $step] = self::pick([['consecutive whole numbers', 1], ['consecutive even numbers', 2], ['consecutive odd numbers', 2]]);
        $middle = self::r(9, 60);
        if (($kind === 'consecutive even numbers' && $middle % 2 !== 0) || ($kind === 'consecutive odd numbers' && $middle % 2 !== 1)) {
            return null;
        }
        $reach = $step * intdiv($count - 1, 2);
        if ($middle - $reach < 1) {
            return null;
        }
        $asks = self::pick(['largest', 'smallest']);
        $word = $count === 5 ? 'five' : 'seven';
        return [
            'prompt' => "The sum of $word $kind is " . self::n($count * $middle) . ". What is the $asks of the $word numbers?",
            'answer' => $asks === 'largest' ? $middle + $reach : $middle - $reach,
            'given' => ['count' => $count, 'step' => $step, 'odd' => $kind === 'consecutive odd numbers', 'even' => $kind === 'consecutive even numbers', 'sum' => $count * $middle, 'asks' => $asks],
        ];
    }

    // ───────────────────────── Level 4 ─────────────────────────

    public static function t_percent_then_fraction(): ?array {
        $percent = self::pick([5, 10, 20, 25, 30, 40, 50, 60, 75]);
        [$top, $bottom] = self::pick([[3, 4], [2, 3], [3, 5], [2, 5], [5, 6], [3, 8], [7, 10], [4, 5], [5, 8], [1, 6], [1, 3]]);
        if ($top * 100 === $percent * $bottom) {
            return null;                            // 75% and 3/4: nothing to do
        }
        $number = self::lcm(intdiv(100, self::gcd(100, $percent)), $bottom) * self::r(1, 12);
        if ($number > 480) {
            return null;
        }
        $part = intdiv($number * $percent, 100);
        return [
            'prompt' => "If $percent% of a number is $part, what is $top/$bottom of that number?",
            'answer' => intdiv($number, $bottom) * $top,
            'given' => ['percent' => $percent, 'part' => $part, 'top' => $top, 'bottom' => $bottom],
        ];
    }

    public static function t_ages_mean_difference(): ?array {
        [$a, $b] = self::names(2);
        if (self::r(1, 3) === 1) {
            // twins, and one older or younger than both
            $apart = self::pick([3, 6]);
            $twins = self::r(3, 12);
            $older = self::r(1, 2) === 1;
            $age = $older ? $twins + $apart : $twins - $apart;
            if ($age < 2 || $age > 17) {
                return null;
            }
            $mean = intdiv(2 * $twins + $age, 3);
            $asks = self::pick(['one', 'twin']);
            return [
                'prompt' => "$a has twin " . self::pick(['brothers', 'sisters', 'cousins']) . " who are each $apart years " . ($older ? 'younger' : 'older') . " than $a. The mean of the three ages is $mean. "
                    . ($asks === 'one' ? "How old is $a?" : 'How old is each twin?'),
                'answer' => $asks === 'one' ? $age : $twins,
                'given' => ['twins' => true, 'apart' => $apart, 'older' => $older, 'mean' => $mean, 'asks' => $asks],
            ];
        }
        $young = self::r(4, 14);
        $apart = 2 * self::r(1, 4);
        $mean = $young + intdiv($apart, 2);
        $asks = self::pick(['older', 'younger']);
        $later = self::pick([0, 0, 3, 4, 5, 6, 7, 8, 9, 10]);
        $who = $asks === 'older' ? $a : $b;
        return [
            'prompt' => "The mean of $a's age and $b's age is $mean. $a is $apart years older than $b. " . ($later === 0 ? "How old is $who now?" : "How old will $who be in $later years?"),
            'answer' => ($asks === 'older' ? $young + $apart : $young) + $later,
            'given' => ['twins' => false, 'apart' => $apart, 'mean' => $mean, 'asks' => $asks, 'later' => $later],
        ];
    }

    public static function t_handshakes_and_more(): ?array {
        $children = self::r(5, 12);
        $adults = self::r(2, 3);
        [$place, $grown] = self::pick([['At a party', 'parents'], ['At a chess club', 'teachers'], ['After a game', 'coaches'], ['At a camp', 'leaders'], ['At a math club', 'teachers']]);
        [$shakes, $shake, $plural] = self::pick([['shakes hands', 'shake hands', 'handshakes'], ['bumps fists', 'bump fists', 'fist bumps']]);
        return [
            'prompt' => "$place there are $children children and $adults $grown. Each child $shakes once with every other child, and once with each of the $adults $grown. The $grown do not $shake with each other. How many $plural are there in all?",
            'answer' => intdiv($children * ($children - 1), 2) + $children * $adults,
            'given' => ['children' => $children, 'adults' => $adults],
        ];
    }

    public static function t_sequence_multiples(): ?array {
        $of = self::pick([3, 4, 5, 6, 7, 9]);
        [$start, $step] = [self::r(1, 12), self::r(3, 11)];
        $terms = self::pick([20, 24, 25, 30, 32, 35, 36, 40, 45, 50]);
        if (self::gcd($step, $of) !== 1) {
            return null;                            // a multiple comes exactly once in every $of terms
        }
        $many = 0;
        for ($i = 0; $i < $terms; $i++) {
            $many += ($start + $i * $step) % $of === 0 ? 1 : 0;
        }
        $shown = [$start, $start + $step, $start + 2 * $step, $start + 3 * $step];
        return [
            'prompt' => 'A pattern starts ' . implode(', ', $shown) . ", … and goes on adding $step each time. How many of the first $terms numbers of the pattern are multiples of $of?",
            'answer' => $many,
            'given' => ['shown' => $shown, 'terms' => $terms, 'of' => $of],
        ];
    }

    public static function t_venn_fractions(): ?array {
        // two fractions that overlap by one part of the whole: [top, bottom, top, bottom, the whole is this many times the number in both]
        [$t1, $b1, $t2, $b2, $times] = self::pick([
            [1, 2, 2, 3, 6], [2, 3, 1, 2, 6], [1, 2, 3, 4, 4], [3, 4, 1, 2, 4], [2, 3, 2, 3, 3], [3, 5, 1, 2, 10], [1, 2, 3, 5, 10], [3, 4, 1, 3, 12], [1, 3, 3, 4, 12],
            [4, 5, 2, 5, 5], [3, 5, 3, 5, 5], [5, 6, 1, 2, 3], [5, 6, 1, 3, 6], [2, 3, 1, 2, 6], [3, 4, 3, 4, 2], [5, 8, 1, 2, 8], [3, 4, 3, 8, 8], [2, 3, 5, 6, 2],
        ]);
        $both = self::r(2, 9);
        $all = $both * $times;
        if ($all < 12 || $all > 48 || $all % $b1 !== 0 || $all % $b2 !== 0) {
            return null;
        }
        [$place, $people, $one, $two, $where, $doBoth] = self::pick([
            ['In a games club, every member plays chess or checkers, and some play both', 'members', 'play chess', 'play checkers', 'are in the club', 'play both'],
            ['At a camp, every camper signs up for swimming or hiking, and some sign up for both', 'campers', 'sign up for swimming', 'sign up for hiking', 'are at the camp', 'sign up for both'],
            ['In a class, every student has a cat or a dog, and some have both', 'students', 'have a cat', 'have a dog', 'are in the class', 'have both'],
            ['In a band, every member plays guitar or drums, and some play both', 'members', 'play guitar', 'play drums', 'are in the band', 'play both'],
        ]);
        if ($people === 'students' && $all > 36) {
            return null;
        }
        $asks = self::pick(['all', 'all', 'only']);
        $only = intdiv($all, $b1) * $t1 - $both;
        return [
            'prompt' => "$place. Exactly $t1/$b1 of the $people $one, exactly $t2/$b2 of the $people $two, and $both $people $doBoth. "
                . ($asks === 'all' ? "How many $people $where?" : "How many $people $one but do not $two?"),
            'answer' => $asks === 'all' ? $all : $only,
            'given' => ['t1' => $t1, 'b1' => $b1, 't2' => $t2, 'b2' => $b2, 'both' => $both, 'asks' => $asks],
        ];
    }

    public static function t_coins_value(): ?array {
        [$a] = self::names(1);
        [$small, $smallCents, $big, $bigCents] = self::pick([['dime', 10, 'quarter', 25], ['nickel', 5, 'dime', 10], ['nickel', 5, 'quarter', 25]]);
        $coins = self::r(8, 20);
        $bigs = self::r(2, $coins - 2);
        $cents = $bigs * $bigCents + ($coins - $bigs) * $smallCents;
        $asks = self::pick(['big', 'big', 'small']);
        return [
            'prompt' => "$a has $coins coins. Each one is a $small ($smallCents cents) or a $big ($bigCents cents). Together the coins are worth " . self::money($cents) . '. How many of the coins are '
                . ($asks === 'big' ? $big : $small) . 's?',
            'answer' => $asks === 'big' ? $bigs : $coins - $bigs,
            'given' => ['coins' => $coins, 'small' => $smallCents, 'big' => $bigCents, 'cents' => $cents, 'asks' => $asks],
        ];
    }
}
