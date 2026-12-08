<?php
declare(strict_types=1);

require_once __DIR__ . '/AmcSkills.php';

/**
 * The "Learn this skill" page of each AMC 8–10 level, under the level's own
 * 'trick' (AmcSkills::SKILLS). Every level that is not a mixed set has one.
 *
 * key => worked examples, each [the question, the steps one line each, the answer].
 */
final class AmcLessons {

    public const LESSONS = [
        // ---- Stage 1: Foundations ----
        'amc_compute' => [
            ['2,025 × 17 − 2,025 × 7', ['Both parts have 2,025 in them. Pull it out: 2,025 × (17 − 7).', 'That is 2,025 × 10.'], '20,250'],
            ['99 × 43', ['99 is 100 − 1, so this is 43 × 100 − 43.', '4,300 − 43.'], '4,257'],
            ['(28 + 9)² − (28 − 9)²', ['A difference of two squares is (sum) × (difference). The sum is 2 × 28 and the difference is 2 × 9.', '56 × 18, which is 4 × 28 × 9.'], '1,008'],
        ],
        'amc_fractions' => [
            ['Mia spent 1/3 of her money, then 1/4 of what was left, and had $30. How much did she start with?', ['After the first purchase 2/3 is left.', 'She then spends 1/4 of that, keeping 3/4 of it: 2/3 × 3/4 = 1/2 of the original.', 'Half of the original is $30.'], '$60'],
            ['What number is 3/5 of the way from 4 to 34?', ['The gap is 30.', '3/5 of 30 is 18. Add that to where you start: 4 + 18.'], '22'],
        ],
        'amc_percents' => [
            ['A $40 jacket is 25% off, then 10% tax is added. Final cost?', ['25% off leaves 75%: 40 × 0.75 = $30.', '10% tax on $30 is $3.'], '$33'],
            ['15% of a number is 12. What is the number?', ['If 15% is 12, then 5% is 4.', '100% is twenty lots of 5%: 20 × 4.'], '80'],
        ],
        'amc_ratios' => [
            ['Red to blue is 3 : 5 and there are 40 marbles. How many are blue?', ['3 parts + 5 parts = 8 parts.', 'One part is 40 ÷ 8 = 5 marbles.', 'Blue is 5 parts.'], '25'],
            ['Boys to girls is 2 : 5, and there are 12 more girls than boys. How many children?', ['The difference is 5 − 2 = 3 parts, and that is 12, so one part is 4.', 'There are 7 parts in all.'], '28'],
        ],
        'amc_averages' => [
            ['Four tests average 85. What score on the fifth makes the average 87?', ['Total so far: 4 × 85 = 340.', 'Total needed for five tests: 5 × 87 = 435.', 'The fifth test must supply the difference.'], '95'],
        ],
        'amc_prime_factors' => [
            ['What is the sum of the different prime factors of 2,310?', ['2,310 = 2 × 1,155 = 2 × 3 × 385 = 2 × 3 × 5 × 77 = 2 × 3 × 5 × 7 × 11.', 'Add the primes: 2 + 3 + 5 + 7 + 11.'], '28'],
            ['221 is the product of two primes. What is their sum?', ['Try primes in turn: 221 is not divisible by 2, 3, 5, 7 or 11.', '221 ÷ 13 = 17, and 17 is prime.'], '13 + 17 = 30'],
        ],
        'amc_divisibility' => [
            ['The number 4_6,432 is divisible by 9. Find the missing digit.', ['The digits you can see add to 4 + 6 + 4 + 3 + 2 = 19.', 'The total must be a multiple of 9. The next one after 19 is 27.'], 'The digit is 8'],
            ['What is the largest digit that makes 73_ divisible by 4?', ['Only the last two digits matter: 3_ must be divisible by 4.', '32 and 36 work.'], '6'],
        ],
        'amc_word_equations' => [
            ['A number tripled is 14 more than the number. Find it.', ['Call it x. Then 3x = x + 14.', '2x = 14.'], 'x = 7'],
            ['Ana has $6 more than twice what Ben has. Together they have $60. How much does Ben have?', ['Ben has x and Ana has 2x + 6.', 'x + 2x + 6 = 60, so 3x = 54.'], '$18'],
        ],
        'amc_backwards' => [
            ['After spending half his money and then $6 more, Raj has $9. How much did he start with?', ['Undo the last step: before spending $6 he had 9 + 6 = $15.', 'Before that he spent half, so $15 is half of what he started with.'], '$30'],
        ],
        'amc_angles' => [
            ['Two angles of a triangle are 47° and 68°. What is the exterior angle at the third corner?', ['The third angle is 180 − 47 − 68 = 65°.', 'The exterior angle is 180 − 65 = 115°.', 'Quicker: an exterior angle equals the two far angles added, 47 + 68.'], '115°'],
            ['The angles of a triangle are in the ratio 2 : 3 : 4. Find the largest.', ['9 parts make 180°, so one part is 20°.', 'The largest is 4 parts.'], '80°'],
        ],
        'amc_perimeter_area' => [
            ['A rectangle with perimeter 36 is twice as long as it is wide. What is its area?', ['Call the width w. The length is 2w.', 'Perimeter: 2w + 2w + w + w = 6w = 36, so w = 6 and the length is 12.'], '6 × 12 = 72'],
        ],
        'amc_multiply_choices' => [
            ['4 shirts, 3 pants, 2 hats. How many outfits?', ['Each shirt can go with each pair of pants, and each of those with each hat.', '4 × 3 × 2.'], '24'],
            ['A main dish (5 choices) with either a soup (3) or a salad (4). How many lunches?', ['"Either a soup or a salad" is 3 + 4 = 7 choices of side.', 'Main AND side: multiply.'], '5 × 7 = 35'],
        ],
        'amc_single_events' => [
            ['A bag has 3 red, 5 blue and 2 green marbles. What is the probability a marble drawn is not red?', ['There are 10 marbles, and 7 of them are not red.'], '7/10'],
            ['A number from 1 to 30 is chosen at random. What is the probability it is a multiple of 4?', ['The multiples of 4 up to 30 are 4, 8, …, 28: there are 7.'], '7/30'],
        ],

        // ---- Stage 2: Core ----
        'amc_percent_change' => [
            ['A price goes up 20% and then down 20%. What percent of the original is it?', ['Up 20% is × 1.2. Down 20% is × 0.8.', '1.2 × 0.8 = 0.96.', 'It is not back to 100%, because the 20% off is taken from the bigger price.'], '96%'],
            ['A population grows from 400 to 500. By what percent?', ['The increase is 100.', 'Compare it with where you STARTED: 100 ÷ 400.'], '25%'],
        ],
        'amc_reverse_percents' => [
            ['After a 20% discount a bike costs $48. What did it cost before?', ['$48 is 80% of the original price.', 'So 10% is $6, and 100% is $60.', 'A common mistake is adding 20% of 48, which gives $57.60.'], '$60'],
        ],
        'amc_rates' => [
            ['60 miles per hour is how many feet per second?', ['60 miles in an hour is 1 mile a minute, which is 5,280 feet in 60 seconds.', '5,280 ÷ 60.'], '88 feet per second'],
            ['6 workers build a wall in 8 days. How long would 12 workers take?', ['The job is 6 × 8 = 48 worker-days.', '48 worker-days shared among 12 workers.'], '4 days'],
        ],
        'amc_changing_averages' => [
            ['Six numbers average 20. One is removed and the rest average 18. Which was removed?', ['Total before: 6 × 20 = 120.', 'Total after: 5 × 18 = 90.', 'The number removed is the difference.'], '30'],
            ['12 boys averaged 80 and 8 girls averaged 90. What is the class average?', ['Total: 12 × 80 + 8 × 90 = 960 + 720 = 1,680.', 'Divide by all 20 students. It is not simply halfway between 80 and 90, because there are more boys.'], '84'],
        ],
        'amc_divisors' => [
            ['How many positive divisors does 360 have?', ['360 = 2³ × 3² × 5¹.', 'A divisor picks how many 2s (0 to 3: four ways), how many 3s (three ways) and how many 5s (two ways).', '4 × 3 × 2.'], '24'],
            ['How many of them are perfect squares?', ['A square needs an even number of each prime: 2⁰ or 2² (two ways), 3⁰ or 3² (two ways), 5⁰ (one way).'], '2 × 2 × 1 = 4'],
        ],
        'amc_gcd_lcm' => [
            ['Gears with 24 and 36 teeth mesh. How many turns of the 24-tooth gear until both are back at the start?', ['They are back together after a number of teeth that is a multiple of both 24 and 36.', 'The least common multiple is 72 teeth.', '72 ÷ 24.'], '3 turns'],
            ['The largest square tiles that cover an 18 by 30 floor exactly. How many are needed?', ['The tile side must divide both: the GCD of 18 and 30 is 6.', 'That is 3 tiles one way and 5 the other.'], '15 tiles'],
        ],
        'amc_units_digits' => [
            ['What is the units digit of 7²⁰²⁵?', ['The units digits of 7¹, 7², 7³, 7⁴ are 7, 9, 3, 1, and then they repeat.', '2,025 ÷ 4 leaves remainder 1, so it is the same as the 1st in the cycle.'], '7'],
        ],
        'amc_digits' => [
            ['The digits of a two-digit number add to 11. Reversing them makes the number 45 larger. What is it?', ['Reversing changes the number by 9 × (the difference of the digits). 45 ÷ 9 = 5.', 'Two digits that add to 11 and differ by 5: 3 and 8.', 'Reversing made it larger, so the smaller digit comes first.'], '38'],
            ['What is the sum of the digits of 10⁶ − 3?', ['10⁶ − 3 = 999,997: five 9s and a 7.'], '5 × 9 + 7 = 52'],
        ],
        'amc_consecutive' => [
            ['Five consecutive odd numbers add to 185. What is the largest?', ['The middle one is the average: 185 ÷ 5 = 37.', 'The numbers are 33, 35, 37, 39, 41.'], '41'],
        ],
        'amc_two_unknowns' => [
            ['Tickets cost $5 and $8. 30 tickets brought in $195. How many were $8?', ['If all 30 were $5 tickets, that would be $150.', 'The real total is $45 more. Each $8 ticket adds $3 extra.', '45 ÷ 3.'], '15'],
        ],
        'amc_ages_mixtures' => [
            ['In 6 years Ana will be twice as old as she was 4 years ago. How old is she?', ['Call her age x. In 6 years: x + 6. Four years ago: x − 4.', 'x + 6 = 2(x − 4) = 2x − 8.', 'So x = 14.'], '14'],
            ['How much water must be added to 6 liters of 50% juice to make 30% juice?', ['There are 3 liters of pure juice, and adding water does not change that.', '3 liters must be 30% of the new total, so the total is 10 liters.'], '4 liters'],
        ],
        'amc_distance' => [
            ['Out at 30 mph, back at 60 mph. What is the average speed?', ['Pick a distance that is easy: say 60 miles each way.', 'Out takes 2 hours and back takes 1 hour: 120 miles in 3 hours.', 'It is NOT 45. More time is spent at the slower speed.'], '40 mph'],
        ],
        'amc_work' => [
            ['Pipe A fills a pool in 6 hours and pipe B in 3. How long together?', ['In one hour A fills 1/6 and B fills 1/3 = 2/6.', 'Together they fill 3/6 = 1/2 of the pool each hour.'], '2 hours'],
        ],
        'amc_sequences' => [
            ['The 3rd term of an arithmetic sequence is 11 and the 7th is 27. What is the 20th?', ['From the 3rd to the 7th is 4 steps, and the terms rise by 16, so one step is 4.', 'From the 7th to the 20th is 13 steps: 27 + 13 × 4.'], '79'],
        ],
        'amc_exponents' => [
            ['√(3⁴ × 2⁶)', ['A square root halves each exponent: 3² × 2³.', '9 × 8.'], '72'],
            ['2³ × 4² × 8 = 2ⁿ', ['4 = 2² and 8 = 2³. So this is 2³ × 2⁴ × 2³.', 'Add the exponents.'], 'n = 10'],
        ],
        'amc_inequalities' => [
            ['How many whole numbers n satisfy 2n + 3 < 40 < 5n?', ['From 2n + 3 < 40: n < 18.5, so n is at most 18.', 'From 40 < 5n: n > 8, so n is at least 9.', 'Count from 9 to 18: that is 18 − 9 + 1.'], '10'],
        ],
        'amc_polygons' => [
            ['Each interior angle of a regular polygon is 150°. How many sides?', ['Each exterior angle is 180 − 150 = 30°.', 'The exterior angles add to 360°, so there are 360 ÷ 30 of them.'], '12 sides'],
            ['How many diagonals does an octagon have?', ['From each of the 8 corners a diagonal goes to 5 others (not itself or its two neighbours): 8 × 5 = 40.', 'That counts every diagonal twice, once from each end.'], '20'],
        ],
        'amc_triangles' => [
            ['What is the area of the triangle with corners (0, 0), (6, 0) and (2, 5)?', ['Use the side along the x-axis as the base: its length is 6.', 'The height is how far the third corner is above it: 5.', '½ × 6 × 5.'], '15'],
        ],
        'amc_pythagoras' => [
            ['A 13-foot ladder reaches 12 feet up a wall. How far is its foot from the wall?', ['The ladder is the hypotenuse: distance² + 12² = 13².', 'distance² = 169 − 144 = 25.', 'This is the 5-12-13 triangle.'], '5 feet'],
        ],
        'amc_circles' => [
            ['A circle has circumference 10π. Its area is kπ. Find k.', ['Circumference = 2πr = 10π, so r = 5.', 'Area = πr² = 25π.'], 'k = 25'],
        ],
        'amc_volume' => [
            ['What is the surface area of a 3 by 4 by 5 box?', ['Three pairs of faces: 3 × 4 = 12, 4 × 5 = 20, 3 × 5 = 15.', 'Add them and double: 2 × (12 + 20 + 15).'], '94'],
            ['A cube has surface area 150. What is its volume?', ['Six equal faces: each is 150 ÷ 6 = 25, so the edge is 5.'], '5³ = 125'],
        ],
        'amc_coordinates' => [
            ['What is the distance from (−2, 3) to (4, −5)?', ['The change in x is 6 and the change in y is 8.', 'These are the legs of a right triangle: 6-8-10.'], '10'],
        ],
        'amc_permutations' => [
            ['5 runners race. In how many ways can 1st, 2nd and 3rd be awarded?', ['5 choices for 1st, then 4 left for 2nd, then 3 for 3rd.'], '5 × 4 × 3 = 60'],
        ],
        'amc_combinations' => [
            ['How many committees of 3 can be chosen from 8 people?', ['If order mattered there would be 8 × 7 × 6 = 336.', 'But each committee of 3 has been counted in all 3 × 2 × 1 = 6 of its orders.', '336 ÷ 6.'], '56'],
        ],
        'amc_two_step_counting' => [
            ['Five friends line up, but Ana and Ben will not stand together. How many line-ups?', ['Count all the line-ups: 5! = 120.', 'Count the ones where they ARE together: glue them into one block, so 4 things to arrange (24 ways), times 2 for who is first: 48.', 'Subtract.'], '120 − 48 = 72'],
            ['How many three-digit numbers contain the digit 7 at least once?', ['There are 900 three-digit numbers.', 'With no 7 at all: 8 choices for the first digit (not 0 or 7) and 9 for each of the others: 8 × 9 × 9 = 648.'], '900 − 648 = 252'],
        ],
        'amc_sets' => [
            ['Of 40 students, 25 take art, 20 take music and 8 take both. How many take neither?', ['In at least one: 25 + 20 − 8 = 37. (The 8 were counted twice.)', 'The rest take neither.'], '40 − 37 = 3'],
        ],
        'amc_two_events' => [
            ['Two dice are rolled. What is the probability the sum is 8?', ['There are 36 equally likely outcomes.', 'The ones that add to 8: 2+6, 3+5, 4+4, 5+3, 6+2. That is 5.'], '5/36'],
        ],
        'amc_at_least_one' => [
            ['Three coins are flipped. What is the probability of at least one head?', ['The only way to fail is three tails: ½ × ½ × ½ = 1/8.', 'Everything else has at least one head.'], '1 − 1/8 = 7/8'],
        ],
        'amc_clocks_calendars' => [
            ['Today is Tuesday. What day is it 100 days from now?', ['100 ÷ 7 = 14 weeks and 2 days left over.', 'Whole weeks change nothing. Two days after Tuesday.'], 'Thursday'],
            ['What is the angle between the hands of a clock at 4:30?', ['The minute hand is at the 6: 180° round from the 12.', 'The hour hand is halfway between the 4 and the 5: 4.5 × 30 = 135°.'], '180 − 135 = 45°'],
        ],
    ];

    public static function hasLesson(string $skill): bool {
        return isset(self::LESSONS[$skill]);
    }

    /** @return array<int,array{question:string,steps:string[],answer:string}> none for a key with no lesson */
    public static function examplesFor(string $skill): array {
        return array_map(
            static fn(array $example): array => ['question' => $example[0], 'steps' => $example[1], 'answer' => $example[2]],
            self::LESSONS[$skill] ?? []
        );
    }
}
