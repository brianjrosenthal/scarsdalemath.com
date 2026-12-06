<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';

/**
 * Lightning arithmetic: the page that teaches each skill's trick. Words only,
 * no database. One entry per key of LightningSkills::SKILLS (a test checks
 * none is missing); the trick itself, in a line, is that skill's 'trick'.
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
    ];

    /** The lesson for a skill, or null when nobody has written one yet. */
    public static function lessonFor(string $skill): ?array {
        return self::LESSONS[$skill] ?? null;
    }
}
