<?php
declare(strict_types=1);

require_once __DIR__ . '/ThirdGradeSkills.php';

/**
 * Third Grade Lightning: what the "Learn this skill" page of each level says,
 * under the skill's own 'trick' (ThirdGradeSkills::SKILLS). Every level has
 * an entry.
 *
 * key => worked examples, each [the question, the steps one line each, the answer].
 */
final class ThirdGradeLessons {

    public const LESSONS = [
        // ---- Adding and taking away to 1,000 ----
        'g3_add_round' => [
            ['340 + 200', ['3 hundreds and 2 hundreds make 5 hundreds. The 40 stays.'], '540'],
            ['340 + 50', ['4 tens and 5 tens make 9 tens.'], '390'],
        ],
        'g3_add_easy' => [
            ['234 + 152', ['Hundreds: 200 + 100 = 300.', 'Tens: 30 + 50 = 80.', 'Ones: 4 + 2 = 6.'], '386'],
        ],
        'g3_add_regroup' => [
            ['247 + 185', ['Hundreds: 200 + 100 = 300.', 'Tens: 40 + 80 = 120.', 'Ones: 7 + 5 = 12.', '300 + 120 + 12.'], '432'],
        ],
        'g3_sub_easy' => [
            ['568 − 243', ['Take away 200: 368.', 'Take away 40: 328.', 'Take away 3.'], '325'],
        ],
        'g3_sub_regroup' => [
            ['532 − 178', ['Count up from 178. To 180 is 2.', 'From 180 to 200 is 20.', 'From 200 to 532 is 332.', '2 + 20 + 332.'], '354'],
        ],
        'g3_sub_round' => [
            ['100 − 37', ['From 37 to 40 is 3. From 40 to 100 is 60.'], '63'],
            ['1,000 − 250', ['From 250 to 300 is 50. From 300 to 1,000 is 700.'], '750'],
        ],

        // ---- Times tables: the easy ones ----
        'g3_times_2' => [
            ['2 × 7', ['Double 7: 7 + 7.'], '14'],
        ],
        'g3_times_10' => [
            ['10 × 6', ['6 tens. Write 6, then a 0.'], '60'],
        ],
        'g3_times_5' => [
            ['5 × 8', ['10 × 8 = 80.', 'Half of 80.'], '40'],
            ['5 × 7', ['Or count by fives seven times: 5, 10, 15, 20, 25, 30, 35.'], '35'],
        ],
        'g3_times_0_1' => [
            ['9 × 0', ['Nine groups with nothing in them is nothing.'], '0'],
            ['1 × 8', ['One group of 8.'], '8'],
        ],
        'g3_times_easy_mix' => [
            ['6 × 5', ['Half of 6 × 10 = 60.'], '30'],
        ],

        // ---- Times tables: the rest ----
        'g3_times_3' => [
            ['3 × 7', ['Double 7 is 14.', 'One more 7: 14 + 7.'], '21'],
        ],
        'g3_times_4' => [
            ['4 × 7', ['Double 7 is 14.', 'Double 14.'], '28'],
        ],
        'g3_times_6' => [
            ['6 × 7', ['5 × 7 = 35.', 'One more 7: 35 + 7.'], '42'],
        ],
        'g3_times_9' => [
            ['9 × 7', ['10 × 7 = 70.', 'Take one 7 away: 70 − 7.', 'Check: 6 + 3 = 9.'], '63'],
        ],
        'g3_times_7' => [
            ['7 × 8', ['5, 6, 7, 8: fifty-six is seven times eight.'], '56'],
            ['7 × 6', ['Turn it around: 6 × 7, which is 5 × 7 = 35 and one more 7.'], '42'],
        ],
        'g3_times_8' => [
            ['8 × 6', ['Double 6 is 12. Double 12 is 24. Double 24.'], '48'],
        ],
        'g3_squares' => [
            ['7 × 7', ['One to know by heart.'], '49'],
            ['8 × 8', ['Double 8 three times: 16, 32, 64.'], '64'],
        ],
        'g3_times_all' => [
            ['6 × 8', ['5 × 8 = 40, and one more 8.'], '48'],
        ],

        // ---- Division ----
        'g3_divide_easy' => [
            ['40 ÷ 5', ['5 times what is 40? 5 × 8 = 40.'], '8'],
            ['18 ÷ 2', ['Half of 18.'], '9'],
        ],
        'g3_divide_3_4' => [
            ['28 ÷ 4', ['4 times what is 28? 4 × 7 = 28.', 'Or halve it twice: 14, then 7.'], '7'],
        ],
        'g3_divide_hard' => [
            ['56 ÷ 7', ['7 times what is 56? 7 × 8 = 56.'], '8'],
        ],
        'g3_missing_factor' => [
            ['6 × ? = 42', ['Say the 6 times table until you reach 42: 6, 12, 18, 24, 30, 36, 42. That is seven of them.'], '7'],
            ['54 ÷ ? = 6', ['6 times what is 54?'], '9'],
        ],
        'g3_fact_family' => [
            ['7 × 8 = 56, so 56 ÷ 7 = ?', ['56 split into 7 equal groups gives 8 in each, because 7 groups of 8 make 56.'], '8'],
        ],

        // ---- Multiplying bigger ----
        'g3_times_tens' => [
            ['4 × 30', ['4 × 3 = 12.', '30 is 3 tens, so the answer is 12 tens.'], '120'],
        ],
        'g3_two_steps' => [
            ['3 × 4 + 5', ['Multiply first: 12.', 'Then add 5.'], '17'],
            ['5 + 4 × 3', ['Still multiply first, even though it comes second: 4 × 3 = 12.', '5 + 12.'], '17'],
        ],
        'g3_double_halve' => [
            ['Double 37?', ['Double 30 is 60. Double 7 is 14.', '60 + 14.'], '74'],
            ['Half of 74?', ['Half of 60 is 30. Half of 14 is 7.'], '37'],
        ],

        // ---- Rounding and place value ----
        'g3_round_10' => [
            ['47 to the nearest 10?', ['47 is between 40 and 50. The ones digit is 7, which is 5 or more.'], '50'],
            ['432 to the nearest 10?', ['Between 430 and 440. The ones digit is 2.'], '430'],
        ],
        'g3_round_100' => [
            ['364 to the nearest 100?', ['Between 300 and 400. The tens digit is 6, which is 5 or more.'], '400'],
        ],
        'g3_thousands' => [
            ['100 more than 2,940?', ['9 hundreds and one more make 10 hundreds, which is another thousand.'], '3,040'],
            ['1,000 less than 4,510?', ['Only the thousands digit changes.'], '3,510'],
        ],

        // ---- Fractions ----
        'g3_fraction_of' => [
            ['1/4 of 20?', ['Split 20 into 4 equal parts: 20 ÷ 4.'], '5'],
        ],
        'g3_fraction_bigger' => [
            ['Bigger: 1/3 or 1/4?', ['Share one pizza among 3, or among 4. With fewer people each slice is bigger.'], '1/3'],
            ['Bigger: 2/5 or 4/5?', ['The slices are the same size (fifths). Four of them is more than two.'], '4/5'],
        ],

        // ---- Time ----
        'g3_time_facts' => [
            ['Minutes in 3 hours?', ['60 + 60 + 60.'], '180'],
            ['Days in 4 weeks?', ['4 × 7.'], '28'],
        ],
        'g3_elapsed' => [
            ['Minutes from 2:40 to 3:15?', ['From 2:40 to 3:00 is 20 minutes.', 'From 3:00 to 3:15 is 15 more.'], '35'],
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
