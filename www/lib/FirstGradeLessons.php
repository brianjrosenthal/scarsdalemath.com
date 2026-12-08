<?php
declare(strict_types=1);

require_once __DIR__ . '/FirstGradeSkills.php';

/**
 * First Grade Lightning: what the "Learn this skill" page of each level says,
 * under the skill's own 'trick' (FirstGradeSkills::SKILLS). Every level has an
 * entry. The sentences are short, for a child to read or to be read to.
 *
 * key => worked examples, each [the question, the steps one line each, the answer].
 */
final class FirstGradeLessons {

    public const LESSONS = [
        // ---- Counting ----
        'g1_one_more' => [
            ['One more than 7?', ['Count: 5, 6, 7, and then comes 8.'], '8'],
            ['One more than 19?', ['After 19 comes the next ten.'], '20'],
        ],
        'g1_one_less' => [
            ['One less than 13?', ['Count back one: 13, then 12.'], '12'],
            ['One less than 10?', ['Just before 10 comes 9.'], '9'],
        ],
        'g1_count_on' => [
            ['37, 38, 39, ?', ['The ones go 7, 8, 9. After 9 the ones start again at 0, and the tens go up by one.'], '40'],
            ['61, 62, 63, ?', ['Keep counting.'], '64'],
        ],
        'g1_count_back' => [
            ['52, 51, 50, ?', ['The numbers are going down by one.', 'Just before 50 comes 49.'], '49'],
        ],
        'g1_count_10s' => [
            ['20, 30, 40, ?', ['Count the tens: 2 tens, 3 tens, 4 tens, 5 tens.'], '50'],
            ['80, 90, 100, ?', ['After one hundred comes one hundred ten.'], '110'],
        ],
        'g1_count_5s' => [
            ['15, 20, 25, ?', ['Each number is 5 more. The endings go 5, 0, 5, 0.'], '30'],
        ],
        'g1_count_2s' => [
            ['6, 8, 10, ?', ['Each number is 2 more. After 10, skip 11.'], '12'],
        ],

        // ---- Adding to 10 ----
        'g1_plus_1_2' => [
            ['6 + 2', ['Start at 6. Count on two: 7, 8.'], '8'],
            ['1 + 8', ['You can turn it around: 8 + 1. Start at 8 and count on one.'], '9'],
        ],
        'g1_plus_0' => [
            ['7 + 0', ['You have 7 and you add nothing. You still have 7.'], '7'],
            ['5 − 0', ['You have 5 and you take nothing away.'], '5'],
        ],
        'g1_doubles' => [
            ['4 + 4', ['Hold up 4 fingers on each hand. Count them all.'], '8'],
            ['Double 3?', ['Double means two of the same: 3 + 3.'], '6'],
        ],
        'g1_make_10' => [
            ['7 + ? = 10', ['Hold up 7 fingers. How many are still down?'], '3'],
            ['The pairs that make 10', ['1 and 9. 2 and 8. 3 and 7. 4 and 6. 5 and 5.'], 'Know them by heart'],
        ],
        'g1_add_10' => [
            ['3 + 6', ['Start at the bigger number, 6. Count on three: 7, 8, 9.'], '9'],
        ],

        // ---- Taking away to 10 ----
        'g1_minus_1_2' => [
            ['9 − 2', ['Start at 9. Count back two: 8, 7.'], '7'],
        ],
        'g1_from_10' => [
            ['10 − 3', ['3 and 7 make 10. So when 3 are taken away, 7 are left.'], '7'],
        ],
        'g1_subtract_10' => [
            ['8 − 5', ['Ask: 5 and how many more make 8?', 'Count up from 5: 6, 7, 8. That is three.'], '3'],
        ],
        'g1_missing' => [
            ['5 + ? = 8', ['Start at 5 and count up to 8: 6, 7, 8.', 'You counted three numbers.'], '3'],
            ['9 − ? = 6', ['How far is it from 6 up to 9? Count: 7, 8, 9.'], '3'],
        ],

        // ---- Up to 20 ----
        'g1_ten_plus' => [
            ['10 + 6', ['One ten and 6 ones is sixteen.'], '16'],
        ],
        'g1_doubles_20' => [
            ['7 + 7', ['7 is 5 and 2. Two 5s make 10, and two 2s make 4.'], '14'],
        ],
        'g1_near_doubles' => [
            ['6 + 7', ['You know 6 + 6 = 12.', '7 is one more than 6, so the answer is one more than 12.'], '13'],
        ],
        'g1_make_a_ten' => [
            ['8 + 5', ['8 needs 2 more to make 10.', 'Take 2 from the 5. That leaves 3.', '10 + 3.'], '13'],
            ['9 + 4', ['9 needs 1 more to make 10. That leaves 3.', '10 + 3.'], '13'],
        ],
        'g1_subtract_20' => [
            ['15 − 7', ['Take away 5 to get down to 10.', 'You still have 2 more to take away: 10 − 2.'], '8'],
        ],

        // ---- Tens and ones ----
        'g1_tens_ones' => [
            ['3 tens and 4 ones', ['3 tens is 30. 4 more is 34.'], '34'],
            ['How many tens in 52?', ['The first digit is the tens.'], '5'],
        ],
        'g1_ten_more_less' => [
            ['10 more than 34?', ['34 is 3 tens and 4 ones. One more ten makes 4 tens.'], '44'],
            ['10 less than 52?', ['One ten fewer: 4 tens and 2 ones.'], '42'],
        ],
        'g1_add_tens' => [
            ['30 + 40', ['3 tens and 4 tens make 7 tens.'], '70'],
            ['70 − 20', ['7 tens take away 2 tens leaves 5 tens.'], '50'],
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
