<?php
declare(strict_types=1);

require_once __DIR__ . '/SecondGradeSkills.php';

/**
 * Second Grade Lightning: what the "Learn this skill" page of each level says,
 * under the skill's own 'trick' (SecondGradeSkills::SKILLS). Every level has
 * an entry, in short sentences.
 *
 * key => worked examples, each [the question, the steps one line each, the answer].
 */
final class SecondGradeLessons {

    public const LESSONS = [
        // ---- Facts to 20 ----
        'g2_add_20' => [
            ['8 + 6', ['8 needs 2 more to make 10.', 'Take 2 from the 6. That leaves 4.', '10 + 4.'], '14'],
        ],
        'g2_sub_20' => [
            ['14 − 6', ['Ask: 6 and how many more make 14?', '6 and 4 make 10, and 4 more make 14. That is 8.'], '8'],
        ],
        'g2_missing_20' => [
            ['8 + ? = 15', ['From 8 up to 10 is 2.', 'From 10 up to 15 is 5.', '2 + 5.'], '7'],
            ['17 − ? = 9', ['How far is it from 9 up to 17? 1 to get to 10, then 7 more.'], '8'],
        ],
        'g2_three_numbers' => [
            ['7 + 5 + 3', ['7 and 3 make 10. Add those first.', '10 + 5.'], '15'],
            ['6 + 4 + 6', ['Two ways: 6 + 4 is 10, then 6 more. Or 6 + 6 is 12, then 4 more.'], '16'],
        ],
        'g2_doubles_halves' => [
            ['Double 13?', ['Double the ten: 20. Double the 3: 6.', '20 + 6.'], '26'],
            ['Half of 26?', ['Half of 20 is 10. Half of 6 is 3.'], '13'],
        ],

        // ---- Tens and ones ----
        'g2_add_tens' => [
            ['34 + 20', ['34 is 3 tens and 4 ones. Add 2 more tens: 5 tens and 4 ones.'], '54'],
        ],
        'g2_sub_tens' => [
            ['67 − 30', ['6 tens take away 3 tens is 3 tens. The 7 ones stay.'], '37'],
        ],
        'g2_add_ones' => [
            ['34 + 5', ['4 ones and 5 ones make 9 ones. The 3 tens stay.'], '39'],
        ],
        'g2_next_ten' => [
            ['37 + ? = 40', ['Look at the 7. It needs 3 to make 10.'], '3'],
        ],
        'g2_to_100' => [
            ['60 + ? = 100', ['6 tens need 4 more tens to make 10 tens.'], '40'],
            ['100 − 35', ['From 35 up to 40 is 5. From 40 up to 100 is 60.'], '65'],
        ],

        // ---- Two-digit numbers ----
        'g2_add_easy' => [
            ['34 + 25', ['Tens: 30 + 20 = 50.', 'Ones: 4 + 5 = 9.'], '59'],
        ],
        'g2_add_cross' => [
            ['47 + 8', ['47 needs 3 to get to 50.', 'Take 3 from the 8. That leaves 5.', '50 + 5.'], '55'],
        ],
        'g2_add_regroup' => [
            ['47 + 28', ['Tens: 40 + 20 = 60.', 'Ones: 7 + 8 = 15, which is one more ten and 5.', '60 + 15.'], '75'],
        ],
        'g2_sub_easy' => [
            ['68 − 23', ['Take away the tens: 68 − 20 = 48.', 'Take away the ones: 48 − 3.'], '45'],
        ],
        'g2_sub_cross' => [
            ['52 − 7', ['Take away 2 to get down to 50.', 'There are 5 more to take away: 50 − 5.'], '45'],
        ],
        'g2_sub_regroup' => [
            ['52 − 27', ['Take away the tens: 52 − 20 = 32.', 'Take away the ones: 32 − 7. Down 2 to 30, then 5 more.'], '25'],
        ],

        // ---- Counting to 1,000 ----
        'g2_skip_count' => [
            ['41, 46, 51, ?', ['Each number is 5 more.', '51 + 5.'], '56'],
        ],
        'g2_count_100s' => [
            ['250, 350, 450, ?', ['Each number is 100 more. Only the hundreds digit changes: 2, 3, 4, 5.'], '550'],
        ],
        'g2_count_back' => [
            ['124, 114, 104, ?', ['Each number is 10 less.', 'One ten less than 104: the hundred has to be broken.'], '94'],
        ],
        'g2_hundreds' => [
            ['3 hundreds, 4 tens, 5 ones', ['Write the digits in that order.'], '345'],
            ['400 + 7', ['4 hundreds, no tens, 7 ones. The 0 holds the tens place.'], '407'],
        ],
        'g2_more_less' => [
            ['10 less than 402?', ['402 has no tens to take from, so a hundred is broken into ten tens.', '39 tens and 2 ones.'], '392'],
            ['100 more than 345?', ['Only the hundreds digit changes.'], '445'],
        ],
        'g2_compare' => [
            ['Bigger: 345 or 354?', ['The hundreds are the same: 3 and 3.', 'Look at the tens: 4 and 5. Five tens is more.'], '354'],
        ],

        // ---- Equal groups ----
        'g2_repeated' => [
            ['5 + 5 + 5', ['Count by fives, once for each 5: 5, 10, 15.'], '15'],
        ],
        'g2_groups' => [
            ['3 groups of 4?', ['Draw 3 circles with 4 dots in each.', '4 + 4 + 4.'], '12'],
        ],
        'g2_twos_fives_tens' => [
            ['6 fives?', ['Count by fives six times: 5, 10, 15, 20, 25, 30.'], '30'],
        ],
        'g2_halves' => [
            ['Half of 16?', ['What number doubled makes 16? 8 + 8.'], '8'],
            ['Half of 50?', ['Half of 40 is 20. Half of 10 is 5.'], '25'],
        ],

        // ---- Coins ----
        'g2_coins' => [
            ['2 dimes and 3 pennies?', ['Dimes first: 10, 20.', 'Then pennies: 21, 22, 23.'], '23 cents'],
            ['1 quarter and 2 nickels?', ['25, then by fives: 30, 35.'], '35 cents'],
        ],
        'g2_change' => [
            ['Pay 50¢ for 35¢. Change?', ['Count up from 35 to 50: 5 gets you to 40, then 10 more.'], '15 cents'],
        ],
    ];

    /** @return array<int,array{question:string,steps:string[],answer:string}> none for a key that is not a level */
    public static function examplesFor(string $skill): array {
        return array_map(
            static fn(array $example): array => ['question' => $example[0], 'steps' => $example[1], 'answer' => $example[2]],
            self::LESSONS[$skill] ?? []
        );
    }
}
