<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';

/**
 * Lightning arithmetic: the page that teaches each skill's trick. Words only,
 * no database. One entry per key of LightningSkills::SKILLS that has a trick
 * to teach (a test checks none is missing); the trick itself, in a line, is
 * that skill's 'trick'. The plain facts (a skill with 'lesson' => false: the
 * tables to 12, the squares to 20) have no lesson and no "Learn it" link.
 *
 *   'examples' => worked examples: ['question', 'steps' => [...], 'answer', 'note' => optional]
 *   'tip'      => the "super speed tip": ['title', 'lines' => [...]]
 *   'why'      => why the trick works
 */
final class LightningLessons {

    /** @var array<string,array{examples:array<int,array{question:string,steps:string[],answer:string,note?:string}>,tip:array{title:string,lines:string[]},why:string}> */
    public const LESSONS = [
        'times_10s' => [
            'examples' => [
                ['question' => 'What is 47 × 10?', 'steps' => ['10 has one zero. Attach it: 47 → 470'], 'answer' => '47 × 10 = 470'],
                ['question' => 'What is 36 × 1000?', 'steps' => ['1000 has three zeros. Attach all three: 36 → 36,000'], 'answer' => '36 × 1000 = 36,000',
                 'note' => 'Watch out: 60 × 10 = 600. Keep the zero 60 already had, then attach one more.'],
            ],
            'tip' => ['title' => 'Zeros on both sides? Collect them all!', 'lines' => [
                'Multiply the front numbers, then attach every zero from both sides.',
                '40 × 300? Fronts: 4 × 3 = 12. Zeros: one + two = three.',
                '12 with three zeros attached → 12,000. So 40 × 300 = 12,000.',
            ]],
            'why' => 'Multiplying by 10 slides every digit one place bigger: in 47 × 10, the 4 tens become 4 hundreds and the 7 ones become 7 tens, which makes 470. And × 100 is just × 10 twice, × 1000 is × 10 three times.',
        ],
        'decimal_times_10s' => [
            'examples' => [
                ['question' => 'What is 3.47 × 10?', 'steps' => ['10 has one zero, so hop once: 3.47 → 34.7'], 'answer' => '3.47 × 10 = 34.7'],
                ['question' => 'What is 2.6 × 1000?', 'steps' => ['1000 has three zeros, so hop three times:', '2.6 → 26. → 260. → 2600. (Zeros fill the empty spots!)'], 'answer' => '2.6 × 1000 = 2,600'],
            ],
            'tip' => ['title' => 'Every number has a decimal point!', 'lines' => [
                'Whole numbers hide their decimal point at the end: 47 is really 47.',
                'So 47 × 100 → hop twice: 47. → 470. → 4700.',
                'Attaching zeros and hopping the point are two views of one idea.',
            ]],
            'why' => 'Multiplying by 10 makes every digit worth ten times more, so each digit slides one place bigger. The digits and the point pass each other: digits sliding left looks exactly like the point hopping right.',
        ],
        'divide_10s' => [
            'examples' => [
                ['question' => 'What is 470 ÷ 10?', 'steps' => ['One zero, so hop once to the left: 470. → 47.0'], 'answer' => '470 ÷ 10 = 47', 'note' => 'It undoes 47 × 10 = 470.'],
                ['question' => 'What is 26 ÷ 100?', 'steps' => ['Two zeros, so hop twice. Remember 26 is really 26.', '26. → 2.6 → 0.26 (A zero fills in at the front!)'], 'answer' => '26 ÷ 100 = 0.26'],
            ],
            'tip' => ['title' => 'Run out of digits? Zeros to the rescue!', 'lines' => [
                'When the point hops past the front, zeros fill the empty spots.',
                '3.5 ÷ 100? Hop twice: 3.5 → 0.35 → 0.035',
                'Always write a zero before the point: 0.035, never just .035',
            ]],
            'why' => 'Dividing by 10 makes every digit worth ten times less, so each digit slides one place smaller, which looks like the point hopping left. Division undoes multiplication: × 10 hops right, ÷ 10 hops back left.',
        ],
        'divisible_3' => [
            'examples' => [
                ['question' => 'Is 852 divisible by 3?', 'steps' => ['Add the digits: 8 + 5 + 2 = 15', 'Is 15 divisible by 3? Yes! (3 × 5 = 15)'], 'answer' => 'So 852 IS divisible by 3. (852 ÷ 3 = 284)'],
                ['question' => 'Is 1,000 divisible by 3?', 'steps' => ['Add the digits: 1 + 0 + 0 + 0 = 1'], 'answer' => '1 is NOT divisible by 3, so 1,000 is NOT divisible by 3.'],
            ],
            'tip' => ['title' => 'Keep adding!', 'lines' => [
                'If the digit sum is still big, add its digits again.',
                'Is 78,996 divisible by 3? 7 + 8 + 9 + 9 + 6 = 39',
                'Add again: 3 + 9 = 12, and 12 = 3 × 4. Yes!',
            ]],
            'why' => 'Every 10 is a 9 plus 1, and every 100 is a 99 plus 1. The 9s and 99s are always divisible by 3, so all that is left to check is the leftover digits. For 852 = (8 × 99 + 8) + (5 × 9 + 5) + 2, just check 8 + 5 + 2.',
        ],
        'divisible_9' => [
            'examples' => [
                ['question' => 'Is 738 divisible by 9?', 'steps' => ['Add the digits: 7 + 3 + 8 = 18', 'Is 18 divisible by 9? Yes! (9 × 2 = 18)'], 'answer' => 'So 738 IS divisible by 9. (738 ÷ 9 = 82)'],
                ['question' => 'Is 561 divisible by 9?', 'steps' => ['Add the digits: 5 + 6 + 1 = 12'], 'answer' => '12 is NOT divisible by 9, so 561 is NOT divisible by 9.',
                 'note' => 'But 12 IS divisible by 3, so 561 is divisible by 3. Two tricks in one!'],
            ],
            'tip' => ['title' => 'Keep adding!', 'lines' => [
                'If the digit sum is still big, add its digits again.',
                'Is 89,991 divisible by 9? 8 + 9 + 9 + 9 + 1 = 36',
                'Add again: 3 + 6 = 9, and that is 9 itself. Yes!',
            ]],
            'why' => 'The same secret as the rule for 3. Every 10 is a 9 plus 1, and every 100 is a 99 plus 1. The 9s and 99s are divisible by 9, so just check the leftovers. For 738 = (7 × 99 + 7) + (3 × 9 + 3) + 8, just check 7 + 3 + 8.',
        ],
        'divisible_6' => [
            'examples' => [
                ['question' => 'Is 234 divisible by 6?', 'steps' => ['Check 1: it ends in 4, so it is even. Passed!', 'Check 2: 2 + 3 + 4 = 9, a multiple of 3. Passed!'], 'answer' => 'So 234 IS divisible by 6. (234 ÷ 6 = 39)'],
                ['question' => 'Is 261 divisible by 6?', 'steps' => ['Check 2: 2 + 6 + 1 = 9, a multiple of 3. Passed...', 'Check 1: it ends in 1, and that is ODD. Failed.'], 'answer' => 'So 261 is NOT divisible by 6. You need BOTH checks!'],
            ],
            'tip' => ['title' => 'Do the easy check first!', 'lines' => [
                'Glancing at the last digit is instant, so do it before any adding.',
                'Is 1,357,911 divisible by 6? It ends in 1 → odd. No, done in one second!',
                'Only if it is even do you bother adding the digits.',
            ]],
            'why' => 'Because 6 = 2 × 3. To be divisible by 6, a number needs a 2 AND a 3 hiding inside it. Being even proves the 2 is there; the digit-sum trick proves the 3 is there. Both hiding inside? Then 6 is hiding inside too.',
        ],
        'divisible_4' => [
            'examples' => [
                ['question' => 'Is 316 divisible by 4?', 'steps' => ['Look at the last two digits: 3 | 16 → 16', 'Is 16 divisible by 4? Yes! (4 × 4 = 16)'], 'answer' => 'So 316 IS divisible by 4. (316 ÷ 4 = 79)'],
                ['question' => 'Is 1,254 divisible by 4?', 'steps' => ['Last two digits: 12 | 54 → 54', '54 is NOT divisible by 4 (52 works, 56 works, but not 54).'], 'answer' => 'So 1,254 is NOT divisible by 4, even though it is even!'],
            ],
            'tip' => ['title' => 'Do not even divide!', 'lines' => [
                'Just peek at the tens digit, then the ones digit:',
                'Tens digit ODD → the ones digit must be 2 or 6. (76 works, 92 works, 58 does not.)',
                'Tens digit EVEN (or 0) → the ones digit must be 0, 4 or 8.',
            ]],
            'why' => 'Because 100 = 4 × 25, every hundred is divisible by 4. So the hundreds, thousands and millions take care of themselves. For 316 = 300 + 16, the 300 is 3 hundreds (all fine), so just check 16.',
        ],
        'square_5' => [
            'examples' => [
                ['question' => 'What is 45 × 45?', 'steps' => ['The tens digit is 4. The next number up is 5.', '4 × 5 = 20. Now write 25 after it: 20 → 2025'], 'answer' => '45 × 45 = 2,025'],
                ['question' => 'What is 85 × 85?', 'steps' => ['The tens digit is 8. The next number up is 9.', '8 × 9 = 72. Write 25 after it: 72 → 7225'], 'answer' => '85 × 85 = 7,225'],
            ],
            'tip' => ['title' => 'It works for BIG numbers too!', 'lines' => [
                'Use everything in front of the 5 as your "tens digit".',
                '105 × 105? The front part is 10. 10 × 11 = 110.',
                'Write 25 after it: 110 → 11025. So 105 × 105 = 11,025.',
            ]],
            'why' => 'Slide a 5 from one 45 to the other: 45 × 45 = (40 × 50) + (5 × 5). 40 × 50 = 2,000, which is just 4 × 5 with two zeros stuck on. Then 5 × 5 adds the 25 at the end: 2,000 + 25 = 2,025.',
        ],
        'even_times_5' => [
            'examples' => [
                ['question' => 'What is 48 × 5?', 'steps' => ['Half of 48 is 24.', 'Attach a zero: 24 → 240'], 'answer' => '48 × 5 = 240'],
                ['question' => 'What is 86 × 5?', 'steps' => ['Half of 86 is 43.', 'Attach a zero: 43 → 430'], 'answer' => '86 × 5 = 430'],
            ],
            'tip' => ['title' => 'Halve big numbers piece by piece!', 'lines' => [
                'For a long number, halve it chunk by chunk from the left.',
                '246 × 5? Half of 200 is 100, half of 46 is 23 → 123',
                'Attach a zero: 123 → 1,230. So 246 × 5 = 1,230.',
            ]],
            'why' => 'Because 5 is exactly HALF of 10. So multiplying by 5 is the same as multiplying by 10 and cutting in half, in whichever order you like. 48 × 5 = 48 × 10 ÷ 2 = 480 ÷ 2 = 240. Halving first is easier.',
        ],
        'tens_same_ones_10' => [
            'examples' => [
                ['question' => 'What is 43 × 47? (Same tens: 4. Ones: 3 + 7 = 10.)', 'steps' => ['Front: 4 × 5 = 20', 'Back: 3 × 7 = 21', 'Put them together: 20 | 21'], 'answer' => '43 × 47 = 2,021'],
                ['question' => 'What is 62 × 68? (Same tens: 6. Ones: 2 + 8 = 10.)', 'steps' => ['Front: 6 × 7 = 42', 'Back: 2 × 8 = 16', 'Put them together: 42 | 16'], 'answer' => '62 × 68 = 4,216'],
            ],
            'tip' => ['title' => 'The back must be TWO digits!', 'lines' => [
                '91 × 99? Front: 9 × 10 = 90. Back: 1 × 9 = 9 ...',
                'Write the back as 09, not 9: 90 | 09',
                '91 × 99 = 9,009 (NOT 909). Whenever ones × ones is less than 10, sneak a zero in front of it.',
            ]],
            'why' => 'The same slide as the 5s trick, which was this trick all along (45 × 45: same tens, and 5 + 5 = 10). Because 3 + 7 = 10, you can trade the ones for one extra ten: 43 × 47 = (40 × 50) + (3 × 7) = 2,000 + 21 = 2,021. The trade only balances when the ones digits add to exactly 10.',
        ],
        'chunk_division' => [
            'examples' => [
                ['question' => 'What is 648 ÷ 2?', 'steps' => ['Every digit divides by 2! Chunk it: 6 | 4 | 8', 'Divide each chunk: 6 ÷ 2 = 3, 4 ÷ 2 = 2, 8 ÷ 2 = 4 → 3 | 2 | 4'], 'answer' => '648 ÷ 2 = 324'],
                ['question' => 'What is 2,412 ÷ 4?', 'steps' => ['Single digits do not all work, so use bigger chunks: 24 | 12', '24 ÷ 4 = 6, 12 ÷ 4 = 3. But 12 was TWO digits wide → write 03!', '6 | 03'], 'answer' => '2,412 ÷ 4 = 603 (not 63!)'],
            ],
            'tip' => ['title' => 'Mix and match your chunks!', 'lines' => [
                '270,315 ÷ 3? Chunk it: 27 | 0 | 3 | 15',
                '27 ÷ 3 = 9, 0 ÷ 3 = 0, 3 ÷ 3 = 1, 15 ÷ 3 = 5 → written as 05',
                '9 | 0 | 1 | 05 → 270,315 ÷ 3 = 90,105. If a chunk does not divide evenly, try different chunk sizes.',
            ]],
            'why' => 'Each chunk lives in its own place-value "room": 2,412 = 2,400 + 12. Dividing the whole number just divides each room: 600 + 3 = 603. The zero-padding keeps every answer in its correct room.',
        ],
        'times_11' => [
            'examples' => [
                ['question' => 'What is 43 × 11?', 'steps' => ['Pull the digits apart: 4 __ 3', 'Add them: 4 + 3 = 7. Drop it in the middle: 4 7 3'], 'answer' => '43 × 11 = 473'],
                ['question' => 'What is 68 × 11? (The sum is too big to fit!)', 'steps' => ['Pull apart: 6 __ 8. Add: 6 + 8 = 14, two digits!', 'Drop in the 4, and CARRY the 1 onto the 6: (6+1) 4 8 → 7 4 8'], 'answer' => '68 × 11 = 748'],
            ],
            'tip' => ['title' => 'Three digits? Add NEIGHBORS!', 'lines' => [
                'Keep the outside digits, and fill the middle with neighbor sums.',
                '132 × 11? 1 | 1+3 | 3+2 | 2 → 1 | 4 | 5 | 2',
                '132 × 11 = 1,452. Carries work the same way: pass the extra 1 to the left.',
            ]],
            'why' => 'Multiplying by 11 is × 10 plus one more copy: 43 × 11 = 430 + 43. Stack them up: the 4 keeps its spot, the last 3 keeps its spot, and the middle column adds 3 + 4. The digits meet in the middle.',
        ],

        // ---- fractions and decimals ----
        'fraction_to_decimal' => [
            'examples' => [
                ['question' => 'What is 3/4 as a decimal?', 'steps' => ['One quarter is 0.25.', 'Three quarters: 3 × 0.25 = 0.75'], 'answer' => '3/4 = 0.75'],
                ['question' => 'What is 5/8 as a decimal?', 'steps' => ['One eighth is 0.125 (half of a quarter).', 'Five eighths: 5 × 0.125 = 0.625', 'Or: 4/8 is 0.5, plus one more eighth: 0.5 + 0.125'], 'answer' => '5/8 = 0.625'],
                ['question' => 'What is 7/20 as a decimal?', 'steps' => ['Make the bottom 100: multiply top and bottom by 5.', '7/20 = 35/100'], 'answer' => '7/20 = 0.35'],
            ],
            'tip' => ['title' => 'Make the bottom 10 or 100!', 'lines' => [
                'Fifths: double the top to get tenths. 3/5 = 6/10 = 0.6',
                'Twentieths: multiply the top by 5 to get hundredths. 9/20 = 45/100 = 0.45',
                'Twenty-fifths: multiply the top by 4. 6/25 = 24/100 = 0.24',
            ]],
            'why' => 'A decimal is a fraction whose bottom is 10, 100 or 1,000: 0.75 means 75 hundredths. Multiplying the top and bottom of a fraction by the same number does not change it, so 3/4 = 75/100 = 0.75.',
        ],
        'decimal_to_fraction' => [
            'examples' => [
                ['question' => 'What is 0.75 as a fraction?', 'steps' => ['Read it out: 75 hundredths, 75/100.', 'Simplify: divide top and bottom by 25.'], 'answer' => '0.75 = 3/4'],
                ['question' => 'What is 0.6 as a fraction?', 'steps' => ['Read it out: 6 tenths, 6/10.', 'Simplify: divide top and bottom by 2.'], 'answer' => '0.6 = 3/5'],
                ['question' => 'What is 0.375 as a fraction?', 'steps' => ['Three places means thousandths, and those are the eighths: 0.125 is 1/8.', '0.375 = 3 × 0.125'], 'answer' => '0.375 = 3/8'],
            ],
            'tip' => ['title' => 'Spot the family!', 'lines' => [
                'Ends in 5 with two places (0.25, 0.75)? Quarters, or twentieths (0.35 = 7/20).',
                'One place (0.2, 0.4, 0.7)? Fifths if the digit is even, otherwise tenths.',
                'Three places (0.125, 0.625, 0.875)? Eighths.',
                'The simplest form is neatest (3/4), but 6/8 and 75/100 count too.',
            ]],
            'why' => 'The places after the point are tenths, hundredths and thousandths, so every decimal is already a fraction: 0.75 is 75/100. Dividing the top and bottom by the same number gives the same amount with smaller numbers.',
        ],

        // ---- Set 2 ----
        'round_fix' => [
            'examples' => [
                ['question' => 'What is 298 + 457?', 'steps' => ['298 is just 2 less than 300.', '300 + 457 = 757', 'We added 2 too many, so take 2 back.'], 'answer' => '298 + 457 = 755'],
                ['question' => 'What is 503 − 198?', 'steps' => ['198 is just 2 less than 200.', '503 − 200 = 303', 'We took away 2 too many, so give 2 back.'], 'answer' => '503 − 198 = 305'],
                ['question' => 'What is 81 − 47?', 'steps' => ['47 is 3 less than 50.', '81 − 50 = 31', 'Give 3 back.'], 'answer' => '81 − 47 = 34'],
            ],
            'tip' => ['title' => 'Too big or too small?', 'lines' => [
                'When you add too much, take the extra back.',
                'When you subtract too much, give the extra back.',
                'Ask yourself: is my answer too big or too small?',
            ]],
            'why' => '300 is 2 more than 298, so 300 + 457 comes out 2 too big. Subtracting 2 fixes it. In 503 − 200 you took away 2 more than you were supposed to, so the answer is 2 too small. Adding 2 fixes it.',
        ],
        'add_9' => [
            'examples' => [
                ['question' => 'What is 47 + 9?', 'steps' => ['47 + 10 = 57', 'Take 1 away.'], 'answer' => '47 + 9 = 56'],
                ['question' => 'What is 85 + 9?', 'steps' => ['85 + 10 = 95', 'Take 1 away.'], 'answer' => '85 + 9 = 94'],
            ],
            'tip' => ['title' => 'Watch the digits!', 'lines' => [
                'The tens digit goes up by 1 and the ones digit goes down by 1.',
                '36 + 9 = 45. The 3 became 4 and the 6 became 5.',
                'If the number ends in 0, the ones digit is just 9: 40 + 9 = 49.',
            ]],
            'why' => '9 is 10 − 1. Adding 10 is easy because only the tens digit changes. But you added 1 too many, so you take it back.',
        ],
        'subtract_9' => [
            'examples' => [
                ['question' => 'What is 53 − 9?', 'steps' => ['53 − 10 = 43', 'Add 1 back.'], 'answer' => '53 − 9 = 44'],
                ['question' => 'What is 70 − 9?', 'steps' => ['70 − 10 = 60', 'Add 1 back.'], 'answer' => '70 − 9 = 61'],
            ],
            'tip' => ['title' => 'Watch the digits!', 'lines' => [
                'The tens digit goes down by 1 and the ones digit goes up by 1.',
                '82 − 9 = 73. The 8 became 7 and the 2 became 3.',
                'If the number ends in 9, only the ones change: 59 − 9 = 50.',
            ]],
            'why' => '9 is 10 − 1. Taking away 10 is easy because only the tens digit changes. But you took away 1 too many, so you give it back.',
        ],
        'make_100' => [
            'examples' => [
                ['question' => 'What makes 100 with 64?', 'steps' => ['Tens: 9 − 6 = 3', 'Ones: 10 − 4 = 6'], 'answer' => '64 + 36 = 100'],
                ['question' => 'What makes 100 with 27?', 'steps' => ['Tens: 9 − 2 = 7', 'Ones: 10 − 7 = 3'], 'answer' => '27 + 73 = 100'],
            ],
            'tip' => ['title' => 'Ends in zero?', 'lines' => [
                'Then it is just Make 10 with the tens digit.',
                'What makes 100 with 30? 3 and 7 make 10, so the answer is 70.',
            ]],
            'why' => '100 is 99 + 1. Taking each digit from 9 gets you to 99 with no borrowing: 99 − 64 = 35. Using 10 for the ones digit adds the extra 1, giving 36.',
        ],
        'divide_5' => [
            'examples' => [
                ['question' => 'What is 130 ÷ 5?', 'steps' => ['Double 130 to get 260.', 'Divide by 10: drop the zero.'], 'answer' => '130 ÷ 5 = 26'],
                ['question' => 'What is 85 ÷ 5?', 'steps' => ['Double 85 to get 170.', 'Divide by 10: drop the zero.'], 'answer' => '85 ÷ 5 = 17'],
            ],
            'tip' => ['title' => 'It works on any number!', 'lines' => [
                'If the number does not end in 0 or 5, the answer has a decimal.',
                'For 43 ÷ 5: double 43 to get 86.',
                'Divide by 10: move the point one place. The answer is 8.6.',
            ]],
            'why' => '5 is 10 ÷ 2. Dividing by 5 is the same as dividing by 10 and then doubling, and you can do those two steps in either order. Doubling first keeps the numbers whole.',
        ],
        'divisible_11' => [
            'examples' => [
                ['question' => 'Is 2,728 divisible by 11?', 'steps' => ['2 − 7 + 2 − 8 = −11', '−11 is a multiple of 11.'], 'answer' => 'Yes! 2,728 IS divisible by 11.'],
                ['question' => 'Is 4,193 divisible by 11?', 'steps' => ['4 − 1 + 9 − 3 = 9', '9 is not a multiple of 11.'], 'answer' => 'No! 4,193 is NOT divisible by 11.'],
                ['question' => 'Is 583 divisible by 11?', 'steps' => ['5 − 8 + 3 = 0', '0 counts!'], 'answer' => 'Yes! 583 IS divisible by 11.'],
            ],
            'tip' => ['title' => 'Two piles!', 'lines' => [
                'Add every other digit into one pile and the rest into another pile.',
                'For 2,728: one pile is 2 + 2 = 4, the other is 7 + 8 = 15.',
                'The piles are 11 apart, so 11 goes in. A difference of 0, 11 or 22 means yes.',
            ]],
            'why' => '10 is one less than 11, 100 is one more than a multiple of 11 (99), 1,000 is one less than a multiple of 11 (1,001), and so on. So the places take turns counting as −1 and +1 when you divide by 11.',
        ],
        'times_101' => [
            'examples' => [
                ['question' => 'What is 47 × 101?', 'steps' => ['Write 47 twice.'], 'answer' => '47 × 101 = 4,747'],
                ['question' => 'What is 60 × 101?', 'steps' => ['Write 60 twice.'], 'answer' => '60 × 101 = 6,060'],
            ],
            'tip' => ['title' => 'Three digits?', 'lines' => [
                'Then the two copies overlap, so add: 100 times the number plus the number.',
                'For 123 × 101: 12,300 + 123.',
                'The answer is 12,423.',
            ]],
            'why' => '101 is 100 + 1. So 47 × 101 is 4,700 + 47. The 47 fits exactly in the two empty places at the end of 4,700.',
        ],
        'times_1001' => [
            'examples' => [
                ['question' => 'What is 347 × 1,001?', 'steps' => ['Write 347 twice.'], 'answer' => '347 × 1,001 = 347,347'],
                ['question' => 'What is 580 × 1,001?', 'steps' => ['Write 580 twice.'], 'answer' => '580 × 1,001 = 580,580'],
            ],
            'tip' => ['title' => 'Only two digits?', 'lines' => [
                'Put a zero in front of the second copy so it fills three places.',
                'For 47 × 1,001: think of 47 as 047.',
                'The answer is 47,047.',
            ]],
            'why' => '1,001 is 1,000 + 1. So 347 × 1,001 is 347,000 + 347. The 347 fits exactly in the three empty places at the end of 347,000.',
        ],
        'difference_squares' => [
            'examples' => [
                ['question' => 'What is 31² − 29²?', 'steps' => ['Add: 31 + 29 = 60', 'Subtract: 31 − 29 = 2', 'Multiply: 60 × 2'], 'answer' => '31² − 29² = 120'],
                ['question' => 'What is 55² − 45²?', 'steps' => ['Add: 55 + 45 = 100', 'Subtract: 55 − 45 = 10', 'Multiply: 100 × 10'], 'answer' => '55² − 45² = 1,000'],
            ],
            'tip' => ['title' => 'One apart? Just add!', 'lines' => [
                'When the numbers are next to each other, the difference is 1.',
                'So the answer is just the two numbers added together.',
                '24² − 23² = 24 + 23 = 47.',
            ]],
            'why' => 'Picture a big square with a smaller square cut out of its corner. The L shape that is left can be cut and straightened into one rectangle. Its long side is the two numbers added, and its short side is their difference.',
        ],
        'triangular' => [
            'examples' => [
                ['question' => 'What is 1 + 2 + 3 + … + 10?', 'steps' => ['10 × 11 = 110', 'Half of 110'], 'answer' => '1 + 2 + 3 + … + 10 = 55'],
                ['question' => 'What is 1 + 2 + 3 + … + 20?', 'steps' => ['20 × 21 = 420', 'Half of 420'], 'answer' => '1 + 2 + 3 + … + 20 = 210'],
            ],
            'tip' => ['title' => 'Halve first!', 'lines' => [
                'One of the two numbers is always even. Halve that one before you multiply.',
                'For 1 to 15: the next number is 16, and half of 16 is 8.',
                '15 × 8 = 120.',
            ]],
            'why' => 'Write the numbers 1 to 10 in a row, and again backwards underneath. Each pair adds to 11, and there are 10 pairs, so both rows together make 10 × 11. One row is half of that.',
        ],
        'subtract_1000' => [
            'examples' => [
                ['question' => 'What is 1,000 − 637?', 'steps' => ['9 − 6 = 3', '9 − 3 = 6', '10 − 7 = 3'], 'answer' => '1,000 − 637 = 363'],
                ['question' => 'What is 1,000 − 85?', 'steps' => ['Think of 85 as 085.', '9 − 0 = 9', '9 − 8 = 1', '10 − 5 = 5'], 'answer' => '1,000 − 85 = 915'],
                ['question' => 'What is 10,000 − 2,746?', 'steps' => ['9 − 2 = 7', '9 − 7 = 2', '9 − 4 = 5', '10 − 6 = 4'], 'answer' => '10,000 − 2,746 = 7,254'],
            ],
            'tip' => ['title' => 'Ends in zero?', 'lines' => [
                'Zeros at the end stay zeros. Use 10 for the last digit that is not zero.',
                'For 1,000 − 460: 9 − 4 = 5, then 10 − 6 = 4, then 0.',
                'The answer is 540.',
            ]],
            'why' => '1,000 is 999 + 1. Subtracting from 999 is easy because you never have to borrow: 999 − 637 = 362. Then add the 1 back to get 363. Taking the last digit from 10 instead of 9 is how that extra 1 sneaks in.',
        ],
        'double_halve' => [
            'examples' => [
                ['question' => 'What is 16 × 35?', 'steps' => ['Half of 16 is 8. Double 35 is 70.', '8 × 70 = 560'], 'answer' => '16 × 35 = 560'],
                ['question' => 'What is 32 × 25?', 'steps' => ['Halve and double: 16 × 50', 'Do it again: 8 × 100 = 800'], 'answer' => '32 × 25 = 800'],
            ],
            'tip' => ['title' => 'Look for a 5 and an even number!', 'lines' => [
                'It works best when one number ends in 5 and the other is even.',
                'Doubling a number that ends in 5 gives a number that ends in 0, and those are easy.',
                'Still hard? Halve and double again.',
            ]],
            'why' => 'Halving one number makes the answer half as big. Doubling the other makes it twice as big again, so the two changes cancel out. Picture 16 rows of 35 chairs. Push the rows together in pairs and you get 8 rows of 70 chairs. Same chairs!',
        ],
        'times_4_8' => [
            'examples' => [
                ['question' => 'What is 37 × 4?', 'steps' => ['Double 37 is 74.', 'Double 74 is 148.'], 'answer' => '37 × 4 = 148'],
                ['question' => 'What is 26 × 8?', 'steps' => ['Double: 52', 'Double: 104', 'Double: 208'], 'answer' => '26 × 8 = 208'],
                ['question' => 'What is 364 ÷ 4?', 'steps' => ['Half of 364 is 182.', 'Half of 182 is 91.'], 'answer' => '364 ÷ 4 = 91'],
                ['question' => 'What is 600 ÷ 8?', 'steps' => ['Half: 300', 'Half: 150', 'Half: 75'], 'answer' => '600 ÷ 8 = 75'],
            ],
            'tip' => ['title' => 'Double from the left!', 'lines' => [
                'Double big numbers from the left.',
                'To double 37: double 30 is 60, double 7 is 14, and 60 + 14 = 74.',
            ]],
            'why' => '4 is 2 × 2, and 8 is 2 × 2 × 2. Multiplying by 2 twice is the same as multiplying by 4. Dividing by 2 three times is the same as dividing by 8.',
        ],
        'times_9_99' => [
            'examples' => [
                ['question' => 'What is 9 × 37?', 'steps' => ['37 × 10 = 370', '370 − 37 = 333'], 'answer' => '9 × 37 = 333'],
                ['question' => 'What is 46 × 99?', 'steps' => ['46 × 100 = 4,600', '4,600 − 46 = 4,554'], 'answer' => '46 × 99 = 4,554'],
                ['question' => 'What is 999 × 8?', 'steps' => ['8 × 1,000 = 8,000', '8,000 − 8 = 7,992'], 'answer' => '999 × 8 = 7,992'],
            ],
            'tip' => ['title' => 'Team it up with Round and Fix!', 'lines' => [
                'Use Round and Fix for the subtraction.',
                'For 4,600 − 46: take away 50 to get 4,550, then give 4 back to get 4,554.',
            ]],
            'why' => 'Nine 37s is ten 37s with one 37 taken away. In the same way, ninety-nine 46s is a hundred 46s with one 46 taken away.',
        ],
        'times_25_50' => [
            'examples' => [
                ['question' => 'What is 36 × 25?', 'steps' => ['36 ÷ 4 = 9', '9 × 100 = 900'], 'answer' => '36 × 25 = 900'],
                ['question' => 'What is 14 × 50?', 'steps' => ['14 ÷ 2 = 7', '7 × 100 = 700'], 'answer' => '14 × 50 = 700'],
                ['question' => 'What is 13 × 25?', 'steps' => ['13 ÷ 4 is 3 with 1 left over.', '3 hundreds, plus one more 25.', '300 + 25 = 325'], 'answer' => '13 × 25 = 325'],
                ['question' => 'What is 300 ÷ 25?', 'steps' => ['300 × 4 = 1,200', '1,200 ÷ 100 = 12'], 'answer' => '300 ÷ 25 = 12'],
            ],
            'tip' => ['title' => 'What about leftovers?', 'lines' => [
                'After dividing by 4, a remainder of 1 adds 25,',
                'a remainder of 2 adds 50,',
                'and a remainder of 3 adds 75.',
            ]],
            'why' => 'Think of quarters. A quarter is 25¢, and four quarters make a dollar (100¢). So every group of four 25s makes 100. If you have 36 quarters, you have 9 dollars, which is 900 cents.',
        ],
        'times_15' => [
            'examples' => [
                ['question' => 'What is 18 × 15?', 'steps' => ['18 × 10 = 180', 'Half of 180 is 90.', '180 + 90 = 270'], 'answer' => '18 × 15 = 270'],
                ['question' => 'What is 7 × 15?', 'steps' => ['7 × 10 = 70', 'Half of 70 is 35.', '70 + 35 = 105'], 'answer' => '7 × 15 = 105'],
            ],
            'tip' => ['title' => '15s are all over the clock!', 'lines' => [
                '15 minutes is a quarter of an hour, so 15s are all over the clock.',
                'How many minutes are in 8 quarter-hours? 80 + 40 = 120.',
            ]],
            'why' => '15 is 10 + 5, and 5 is half of 10. So fifteen 18s is ten 18s plus five 18s, and five 18s is exactly half of ten 18s.',
        ],
        'times_12' => [
            'examples' => [
                ['question' => 'What is 12 × 14?', 'steps' => ['14 × 10 = 140', 'Double 14 is 28.', '140 + 28 = 168'], 'answer' => '12 × 14 = 168'],
                ['question' => 'What is 12 × 35?', 'steps' => ['35 × 10 = 350', 'Double 35 is 70.', '350 + 70 = 420'], 'answer' => '12 × 35 = 420'],
            ],
            'tip' => ['title' => 'Twelves are everywhere!', 'lines' => [
                'A dozen is 12, a foot is 12 inches, and a year is 12 months.',
                'Twelves come up all the time.',
            ]],
            'why' => '12 is 10 + 2. So twelve 14s is ten 14s plus two 14s.',
        ],
        'ones_same_tens_10' => [
            'examples' => [
                ['question' => 'What is 37 × 77? (Same ones: 7. Tens: 3 + 7 = 10.)', 'steps' => ['3 × 7 = 21', '21 + 7 = 28. That is the front.', '7 × 7 = 49. That is the back.'], 'answer' => '37 × 77 = 2,849'],
                ['question' => 'What is 82 × 22?', 'steps' => ['8 × 2 = 16', '16 + 2 = 18', '2 × 2 = 4, so write 04'], 'answer' => '82 × 22 = 1,804'],
            ],
            'tip' => ['title' => 'Check the pattern first!', 'lines' => [
                'The ones digits must match, and the tens digits must add to 10.',
                'If not, this trick does not apply.',
                'It is the mirror image of the trick for the same tens with ones that add to 10 (like 43 × 47).',
            ]],
            'why' => 'Break 37 × 77 into pieces. First, 30 × 70 = 2,100. Next, 30 sevens and 70 sevens together make 100 sevens, which is 700. Last, 7 × 7 = 49. Add them: 2,100 + 700 + 49 = 2,849. That 700 is why you add the ones digit to the front.',
        ],
        'middle_number' => [
            'examples' => [
                ['question' => 'What is 19 × 21?', 'steps' => ['Middle is 20. Distance is 1.', '20 × 20 = 400', '1 × 1 = 1', '400 − 1 = 399'], 'answer' => '19 × 21 = 399'],
                ['question' => 'What is 48 × 52?', 'steps' => ['Middle is 50. Distance is 2.', '50 × 50 = 2,500', '2 × 2 = 4', '2,500 − 4 = 2,496'], 'answer' => '48 × 52 = 2,496'],
                ['question' => 'What is 95 × 105?', 'steps' => ['Middle is 100. Distance is 5.', '10,000 − 25 = 9,975'], 'answer' => '95 × 105 = 9,975'],
            ],
            'tip' => ['title' => 'Use the squares you know!', 'lines' => [
                'The middle of 24 and 26 is 25, and 25 × 25 = 625 from your ends-in-5 trick.',
                'So 24 × 26 = 625 − 1 = 624.',
            ]],
            'why' => 'Start with 20 × 20 = 400. Change one 20 into a 19, and you have 19 × 20 = 380, which is 20 less. Now change the other 20 into a 21, and you gain one more 19. You lost 20 and gained 19, so you end up 1 below 400.',
        ],
        'squares_near_50' => [
            'examples' => [
                ['question' => 'What is 53²?', 'steps' => ['53 is 3 above 50.', '25 + 3 = 28', '3 × 3 = 9, so write 09'], 'answer' => '53² = 2,809'],
                ['question' => 'What is 46²?', 'steps' => ['46 is 4 below 50.', '25 − 4 = 21', '4 × 4 = 16'], 'answer' => '46² = 2,116'],
            ],
            'tip' => ['title' => 'More than 9 away? Carry!', 'lines' => [
                'Then the distance squared has three digits, so carry.',
                'For 62²: 25 + 12 = 37, and 12 × 12 = 144.',
                'That is 3,700 + 144 = 3,844.',
            ]],
            'why' => 'It is the Middle Number Trick run backwards. 53 × 53 has the same middle as 50 × 56, and the distance is 3. So 53 × 53 = 50 × 56 + 3 × 3. Now 50 × 56 is half of 56 hundreds, which is 28 hundreds. Add 9 and you get 2,809.',
        ],
        'squares_near_100' => [
            'examples' => [
                ['question' => 'What is 97²?', 'steps' => ['97 is 3 below 100.', '97 − 3 = 94', '3 × 3 = 9, so write 09'], 'answer' => '97² = 9,409'],
                ['question' => 'What is 108²?', 'steps' => ['108 is 8 above 100.', '108 + 8 = 116', '8 × 8 = 64'], 'answer' => '108² = 11,664'],
            ],
            'tip' => ['title' => 'More than 9 away? Carry!', 'lines' => [
                'Carry, just like near 50.',
                'For 88²: 88 − 12 = 76, and 12 × 12 = 144.',
                'That is 7,600 + 144 = 7,744.',
            ]],
            'why' => 'It is the Middle Number Trick run backwards again. 97 × 97 has the same middle as 94 × 100, and the distance is 3. So 97 × 97 = 94 × 100 + 3 × 3, which is 9,400 + 9.',
        ],
        'near_100' => [
            'examples' => [
                ['question' => 'What is 96 × 97?', 'steps' => ['96 is 4 below. 97 is 3 below.', '96 − 3 = 93 (and 97 − 4 = 93 too)', '4 × 3 = 12'], 'answer' => '96 × 97 = 9,312'],
                ['question' => 'What is 99 × 95?', 'steps' => ['99 is 1 below. 95 is 5 below.', '99 − 5 = 94', '1 × 5 = 5, so write 05'], 'answer' => '99 × 95 = 9,405'],
                ['question' => 'What is 103 × 104?', 'steps' => ['Both above 100? Add instead.', '103 + 4 = 107', '3 × 4 = 12'], 'answer' => '103 × 104 = 10,712'],
            ],
            'tip' => ['title' => 'Look familiar?', 'lines' => [
                'Squares Near 100 is this same trick with both numbers equal.',
                'For 97 × 97: 97 − 3 = 94, and 3 × 3 = 9, so 9,409.',
            ]],
            'why' => '96 × 97 is (100 − 4) × (100 − 3). Multiplied out, that is four pieces: 10,000 − 400 − 300 + 12. The first three pieces make 9,300, which is 93 hundreds. The last piece is 4 × 3 = 12.',
        ],
        'next_square' => [
            'examples' => [
                ['question' => 'What is 31²?', 'steps' => ['30² = 900', '900 + 30 + 31 = 961'], 'answer' => '31² = 961'],
                ['question' => 'What is 29²?', 'steps' => ['30² = 900', '900 − 30 − 29 = 841'], 'answer' => '29² = 841'],
                ['question' => 'What is 26²?', 'steps' => ['25² = 625, from your ends-in-5 trick', '625 + 25 + 26 = 676'], 'answer' => '26² = 676'],
            ],
            'tip' => ['title' => 'Two steps work too!', 'lines' => [
                'For 32²: start at 900,',
                'add 30 + 31 to reach 961,',
                'then add 31 + 32 to reach 1,024.',
            ]],
            'why' => 'Picture a 30 × 30 square of tiles. To grow it into a 31 × 31 square, add a strip of 30 down the side, a strip of 30 along the bottom, and 1 corner tile. That is 30 + 30 + 1, which is the same as 30 + 31.',
        ],
        'teens' => [
            'examples' => [
                ['question' => 'What is 13 × 14?', 'steps' => ['13 + 4 = 17, so 170', '3 × 4 = 12', '170 + 12 = 182'], 'answer' => '13 × 14 = 182'],
                ['question' => 'What is 16 × 17?', 'steps' => ['16 + 7 = 23, so 230', '6 × 7 = 42', '230 + 42 = 272'], 'answer' => '16 × 17 = 272'],
            ],
            'tip' => ['title' => 'Start with either number!', 'lines' => [
                'It does not matter which number you start with.',
                '13 + 4 and 14 + 3 are both 17.',
            ]],
            'why' => '13 × 14 is (10 + 3) × (10 + 4). The four pieces are 100, 40, 30 and 12. The first three add up to 170, which is ten 17s. And 17 is just 13 + 4.',
        ],
        'times_11_3digit' => [
            'examples' => [
                ['question' => 'What is 234 × 11?', 'steps' => ['Ends: 2 and 4', 'Neighbors: 2 + 3 = 5 and 3 + 4 = 7'], 'answer' => '234 × 11 = 2,574'],
                ['question' => 'What is 478 × 11? (with carrying)', 'steps' => ['Last digit: 8', '7 + 8 = 15. Write 5, carry 1.', '4 + 7 = 11, plus the carried 1 is 12. Write 2, carry 1.', 'First digit: 4, plus the carried 1 is 5.'], 'answer' => '478 × 11 = 5,258'],
            ],
            'tip' => ['title' => 'Work right to left!', 'lines' => [
                'Always work from the right so the carries are ready when you need them.',
            ]],
            'why' => '× 11 is × 10 plus × 1. Line the two up and add: 2,340 + 234 = 2,574. Each column adds a digit to its neighbor.',
        ],
        'digit_root' => [
            'examples' => [
                ['question' => 'What is the digit root of 47?', 'steps' => ['4 + 7 = 11', 'Still two digits, so add again: 1 + 1 = 2'], 'answer' => 'The digit root of 47 is 2.'],
                ['question' => 'What is the digit root of 468?', 'steps' => ['4 + 6 + 8 = 18', '1 + 8 = 9, so call it 0.'], 'answer' => 'The digit root of 468 is 0.'],
                ['question' => 'Use it to check: is 47 × 23 = 1,081?', 'steps' => ['47 has digit root 2. 23 has digit root 5.', '2 × 5 = 10, then 1 + 0 = 1', '1,081: 1 + 0 + 8 + 1 = 10, then 1'], 'answer' => 'Match! 1,081 is probably right.',
                 'note' => 'Is 64 × 27 = 1,718? The digit roots are 1 and 0, and 1 × 0 = 0. But 1,718 has digit root 8. No match, so there is a mistake (the real answer is 1,728).'],
            ],
            'tip' => ['title' => 'A match means PROBABLY right!', 'lines' => [
                'A match means probably right, not definitely right.',
                'The check cannot catch swapped digits (1,081 and 1,810 have the same digit root)',
                'or an answer that is off by exactly 9.',
            ]],
            'why' => 'A number\'s digit root is its remainder when you divide by 9. (That is why your divisibility rule for 9 works.) When you add or multiply numbers, their remainders add or multiply in the same way.',
        ],
        'last_digit' => [
            'examples' => [
                ['question' => 'Is 47 × 23 = 1,081?', 'steps' => ['Last digit: 7 × 3 = 21, so it should end in 1. Yes.', 'Size: 50 × 20 = 1,000. That is close to 1,081.'], 'answer' => 'Looks right!'],
                ['question' => 'Is 38 × 62 = 2,354?', 'steps' => ['Last digit: 8 × 2 = 16, so it should end in 6.', 'But it ends in 4.'], 'answer' => 'Wrong! (It is 2,356.)'],
                ['question' => 'Is 52 × 79 = 41,080?', 'steps' => ['Last digit: 2 × 9 = 18, so it should end in 8. It ends in 0.', 'Size: 50 × 80 = 4,000. This answer is ten times too big!'], 'answer' => 'Wrong! (The real answer is 4,108.)'],
            ],
            'tip' => ['title' => 'Use all three checks together!', 'lines' => [
                'Size check: round each number to something easy and do the easy problem. Your answer should be close.',
                'Use the last-digit check, the size check and casting out nines together.',
                'An answer that passes all three is almost certainly right.',
            ]],
            'why' => 'The tens, hundreds and thousands can only make numbers that end in 0, so they never change the last digit. Only the ones digits can.',
        ],
        'divisible_8' => [
            'examples' => [
                ['question' => 'Is 5,136 divisible by 8?', 'steps' => ['Last three digits: 136', 'Halve: 68, then 34, then 17.', 'Three halvings worked.'], 'answer' => 'Yes! 5,136 IS divisible by 8.'],
                ['question' => 'Is 2,348 divisible by 8?', 'steps' => ['Last three digits: 348', 'Halve: 174, then 87.', '87 is odd, so we are stuck.'], 'answer' => 'No! 2,348 is NOT divisible by 8.'],
            ],
            'tip' => ['title' => 'Only the last three digits!', 'lines' => [
                'However long the number is, ignore everything in front of the last three digits.',
                'Is 12,480 divisible by 8? Just check 480: 240, 120, 60. Yes!',
                'And 10 is the easiest rule of all: the number ends in 0.',
            ]],
            'why' => '1,000 is 8 × 125, so every thousand is divisible by 8 and only the last three digits matter. Cutting in half three times is dividing by 2 × 2 × 2, which is 8.',
        ],
        'divisible_12' => [
            'examples' => [
                ['question' => 'Is 432 divisible by 12?', 'steps' => ['By 3? 4 + 3 + 2 = 9. Yes.', 'By 4? The last two digits are 32. Yes.'], 'answer' => 'Yes! 432 IS divisible by 12.'],
                ['question' => 'Is 318 divisible by 12?', 'steps' => ['By 3? 3 + 1 + 8 = 12. Yes.', 'By 4? The last two digits are 18. No.'], 'answer' => 'No! 318 is NOT divisible by 12. You need BOTH checks.'],
            ],
            'tip' => ['title' => '12 is NOT "2 and 6"!', 'lines' => [
                'The number 18 passes the tests for 2 and for 6, but it is not divisible by 12.',
                'Always use 3 and 4.',
            ]],
            'why' => 'A number divisible by both 3 and 4 must be divisible by 3 × 4. That works because 3 and 4 share no factors; 2 and 6 share a 2, so they do not prove a 12 is hiding inside.',
        ],
        'divisible_15' => [
            'examples' => [
                ['question' => 'Is 345 divisible by 15?', 'steps' => ['By 3? 3 + 4 + 5 = 12. Yes.', 'By 5? It ends in 5. Yes.'], 'answer' => 'Yes! 345 IS divisible by 15.'],
                ['question' => 'Is 250 divisible by 15?', 'steps' => ['By 5? It ends in 0. Yes.', 'By 3? 2 + 5 + 0 = 7. No.'], 'answer' => 'No! 250 is NOT divisible by 15. You need BOTH checks.'],
            ],
            'tip' => ['title' => 'Do the easy check first!', 'lines' => [
                'Glance at the last digit before any adding.',
                'If it is not 0 or 5, the answer is no, and you are done.',
                'Only then add the digits to test for 3.',
            ]],
            'why' => 'A number divisible by both 3 and 5 must be divisible by 3 × 5, because 3 and 5 share no factors.',
        ],
        'percent_swap' => [
            'examples' => [
                ['question' => 'What is 8% of 50?', 'steps' => ['Swap: 50% of 8', 'Half of 8 is 4.'], 'answer' => '8% of 50 = 4'],
                ['question' => 'What is 16% of 25?', 'steps' => ['Swap: 25% of 16', 'A quarter of 16 is 4.'], 'answer' => '16% of 25 = 4'],
                ['question' => 'What is 12% of 75?', 'steps' => ['Swap: 75% of 12', 'A quarter of 12 is 3, so three quarters is 9.'], 'answer' => '12% of 75 = 9'],
                ['question' => 'What is 35% of 20?', 'steps' => ['Swap: 20% of 35', 'A fifth of 35 is 7.'], 'answer' => '35% of 20 = 7'],
            ],
            'tip' => ['title' => 'Know when to swap!', 'lines' => [
                'Percent means "out of 100". So 50% is half, 25% is a quarter, 75% is three quarters, and 20% is a fifth.',
                'The swap only helps when one of the numbers makes an easy percent.',
                'Look for 50, 25, 75, 20 and 10.',
            ]],
            'why' => '8% of 50 means 8 × 50 ÷ 100. And 50% of 8 means 50 × 8 ÷ 100. Since 8 × 50 and 50 × 8 are the same, both answers are the same.',
        ],
        'percent_10' => [
            'examples' => [
                ['question' => 'What is 15% of 60?', 'steps' => ['10% is 6.', '5% is 3.', '6 + 3 = 9'], 'answer' => '15% of 60 = 9'],
                ['question' => 'What is a 20% tip on $40?', 'steps' => ['10% of $40 is $4.', 'Double it.'], 'answer' => 'A 20% tip on $40 = $8'],
                ['question' => 'What is 30% of 90?', 'steps' => ['10% is 9.', '3 × 9 = 27'], 'answer' => '30% of 90 = 27'],
            ],
            'tip' => ['title' => 'Use it for sale prices!', 'lines' => [
                'Find the discount, then subtract.',
                'For 20% off a $45 game: 10% is $4.50, so 20% is $9.',
                'You pay $36.',
            ]],
            'why' => 'Percent means "out of 100", so 10% is 10 out of 100, which is one tenth. Once you have a tenth, halving, doubling and adding get you everywhere else.',
        ],
    ];

    /** Is there a page that teaches this skill? Not for the plain facts. */
    public static function hasLesson(string $skill): bool {
        return isset(self::LESSONS[$skill]);
    }

    /** The lesson for a skill, or null when there is none. */
    public static function lessonFor(string $skill): ?array {
        return self::LESSONS[$skill] ?? null;
    }
}
