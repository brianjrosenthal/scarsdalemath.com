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
            ['3 × 22 + 7 × 22', ['Both parts are lots of 22: 3 lots and 7 lots make 10 lots.'], '220'],
            ['99 × 43', ['99 is 100 − 1, so this is 43 × 100 − 43.', '4,300 − 43.'], '4,257'],
            ['4 × 17 × 25', ['You may multiply in any order. 4 × 25 = 100, so do that first.'], '1,700'],
            ['25 × 36', ['36 is 4 × 9, and 25 × 4 = 100.', '100 × 9.'], '900'],
            ['198 + 199 + 200 + 201 + 202', ['The numbers are bunched evenly around 200: what 198 is short, 202 makes up.', 'Five lots of 200.'], '1,000'],
            ['1 + 3 + 5 + 7 + 9 + 11', ['The first n odd numbers always add to n × n. Here there are 6 of them.'], '36'],
            ['9 + 99 + 999 + 5', ['Each is one short of 10, 100, 1,000. Use three of the 5 to top them up.', '10 + 100 + 1,000 + 2.'], '1,112'],
            ['(2 × 4 × 6 × 8) ÷ (1 × 2 × 3 × 4)', ['Do not multiply out. Pair them: 2 ÷ 1, 4 ÷ 2, 6 ÷ 3, 8 ÷ 4 are each 2.', '2 × 2 × 2 × 2.'], '16'],
            ['1 − 2 + 3 − 4 + … − 98 + 99', ['Pair them from the left: (1 − 2), (3 − 4), … each pair is −1, and there are 49 pairs, with 99 left over.', '99 − 49.'], '50'],
            ['30 × 31 − 29 × 30', ['Both parts have 30 in them: 30 × (31 − 29).'], '60'],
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

        // ---- Stage 3: Challenge ----
        'amc_multi_step' => [
            ['A store buys a lamp for $40, marks it up 50%, then sells it at 20% off the marked price. What is the profit?', ['Marked price: 40 × 1.5 = $60.', 'Sale price: 60 × 0.8 = $48.', 'Profit is the sale price minus the cost.'], '$8'],
            ['60% of students are girls. 50% of the girls and 25% of the boys play a sport. What percent of all students play?', ['Imagine 100 students: 60 girls and 40 boys.', '50% of 60 is 30 girls. 25% of 40 is 10 boys.'], '40 of 100, so 40%'],
        ],
        'amc_power_remainders' => [
            ['What is the remainder when 2¹⁰⁰ is divided by 7?', ['The powers of 2 leave remainders 2, 4, 1, and then 2, 4, 1 again: a cycle of 3.', '100 ÷ 3 leaves remainder 1, so 2¹⁰⁰ is at the 1st place in the cycle.'], '2'],
        ],
        'amc_modular' => [
            ['What is the remainder when 123 × 456 + 789 is divided by 7?', ['Replace each number by its remainder: 123 leaves 4, 456 leaves 1, 789 leaves 5.', '4 × 1 + 5 = 9, which leaves 2.'], '2'],
            ['What are the last two digits of 7¹⁰²?', ['The last two digits of the powers of 7 are 07, 49, 43, 01, and then they repeat: a cycle of 4.', '102 ÷ 4 leaves remainder 2: the 2nd in the cycle.'], '49'],
        ],
        'amc_numbers_bank' => [
            ['How many zeros are at the end of 25!?', ['A zero at the end comes from a factor of 10 = 2 × 5, and there are plenty of 2s, so count the 5s.', 'The multiples of 5 up to 25 are 5, 10, 15, 20, 25: five of them, and 25 gives a second 5.'], '6 zeros'],
            ['How many numbers up to 50 have exactly 3 divisors?', ['Divisors come in pairs, so an odd count means a perfect square; exactly 3 means the square of a prime.', '4, 9, 25, 49.'], '4'],
        ],
        'amc_systems' => [
            ['x + y = 9, y + z = 13 and x + z = 10. What is x?', ['Add all three: 2x + 2y + 2z = 32, so x + y + z = 16.', 'Subtract the equation that does not have x: 16 − (y + z) = 16 − 13.'], 'x = 3'],
            ['3x + 2y = 31 and 2x + 3y = 29. What is x + y?', ['Add them: 5x + 5y = 60.', 'Divide by 5. There was no need to find x and y.'], 'x + y = 12'],
        ],
        'amc_radicals' => [
            ['√50 + √18 = n√2', ['√50 = √25 × √2 = 5√2.', '√18 = √9 × √2 = 3√2.', 'Add them like 5 apples and 3 apples.'], 'n = 8'],
            ['If 4ˣ = 8⁶, what is x?', ['Write both as powers of 2: 4ˣ = 2²ˣ and 8⁶ = 2¹⁸.', '2x = 18.'], 'x = 9'],
        ],
        'amc_extremes' => [
            ['Two positive whole numbers add to 20. What is their largest product?', ['Try a few: 1 × 19 = 19, 5 × 15 = 75, 9 × 11 = 99, 10 × 10 = 100.', 'The product grows as the numbers get closer together.'], '100'],
            ['What is the smallest n for which 12 × n is a perfect square?', ['12 = 2² × 3. In a square every prime appears an even number of times.', 'The 3 is alone, so it needs one more 3.'], 'n = 3'],
        ],
        'amc_algebra_bank' => [
            ['If x + y = 7 and xy = 10, what is x² + y²?', ['(x + y)² = x² + 2xy + y², so x² + y² = (x + y)² − 2xy.', '49 − 20.'], '29'],
            ['What is (1 − 1/2)(1 − 1/3)(1 − 1/4)(1 − 1/5)?', ['Write each bracket as a fraction: 1/2 × 2/3 × 3/4 × 4/5.', 'Each top cancels the bottom before it.'], '1/5'],
        ],
        'amc_angle_chasing' => [
            ['In triangle ABC, AB = AC and angle A is 40°. The bisector of angle B meets AC at D. Find angle BDC.', ['The base angles are equal: B = C = (180 − 40) ÷ 2 = 70°.', 'The bisector cuts B into two angles of 35°.', 'In triangle ABD, the exterior angle at D is the sum of the two far angles: 40 + 35.'], '75°'],
            ['In triangle ABC, angle A is 50°. The bisectors of B and C meet at I. Find angle BIC.', ['B + C = 130°, so half of B plus half of C is 65°.', 'In triangle BIC the angles add to 180: angle BIC = 180 − 65.'], '115°'],
        ],
        'amc_special_triangles' => [
            ['A square has a diagonal of 10. What is its area?', ['The diagonal of a square is side × √2, so side = 10/√2.', 'Area = side² = 100 ÷ 2. (Shortcut: half the diagonal squared.)'], '50'],
            ['An equilateral triangle has side 6. Its area is k√3. Find k.', ['Drop a height: it splits the triangle into two 30-60-90 triangles with short leg 3.', 'The height is 3√3.', 'Area = ½ × 6 × 3√3.'], 'k = 9'],
        ],
        'amc_similar' => [
            ['Two similar triangles have sides in the ratio 2 : 3. The smaller has area 20. Find the larger area.', ['Lengths are multiplied by 3/2, so areas are multiplied by (3/2)² = 9/4.', '20 × 9/4.'], '45'],
            ['A 4-foot post casts a 6-foot shadow. A tree casts a 30-foot shadow. How tall is the tree?', ['The sun makes the same angle for both, so the triangles are similar.', 'The tree\'s shadow is 5 times as long, so the tree is 5 times as tall.'], '20 feet'],
        ],
        'amc_painted_cubes' => [
            ['A 4 × 4 × 4 cube is painted and cut into 64 unit cubes. How many have exactly two painted faces?', ['Two painted faces means on an edge but not at a corner.', 'Each edge has 4 cubes, and the 2 at its ends are corners, leaving 2.', 'A cube has 12 edges.'], '12 × 2 = 24'],
            ['How many have no paint?', ['Peel off the outside layer: what is left is a 2 × 2 × 2 cube.'], '8'],
        ],
        'amc_geometry_bank' => [
            ['A right triangle has legs 6 and 8. How long is the altitude to the hypotenuse?', ['The hypotenuse is 10.', 'Work out the area two ways: ½ × 6 × 8 = 24, and ½ × 10 × altitude.', '5 × altitude = 24.'], '24/5'],
            ['A chord of a circle of radius 10 is 6 from the center. How long is the chord?', ['Draw a radius to one end of the chord: it is the hypotenuse of a right triangle with one leg 6.', 'The other leg is 8, and that is half the chord.'], '16'],
        ],
        'amc_casework' => [
            ['How many three-digit numbers have digits that add to 4?', ['Sort by the first digit. First digit 1: the other two add to 3 (03, 12, 21, 30), 4 ways.', 'First digit 2: 3 ways. First digit 3: 2 ways. First digit 4: 1 way.'], '4 + 3 + 2 + 1 = 10'],
            ['How many numbers from 1 to 100 are divisible by 4 or by 6?', ['By 4: 25. By 6: 16.', 'Numbers divisible by both (by 12) were counted twice: there are 8.'], '25 + 16 − 8 = 33'],
        ],
        'amc_complementary' => [
            ['How many three-digit numbers have at least one repeated digit?', ['Count the opposite: all digits different. 9 choices for the first, 9 for the second, 8 for the third: 648.', 'There are 900 three-digit numbers.'], '900 − 648 = 252'],
            ['A committee of 3 is chosen from 4 girls and 5 boys. How many have at least one girl and one boy?', ['All committees: 84. All girls: 4. All boys: 10.'], '84 − 4 − 10 = 70'],
        ],
        'amc_arrangements' => [
            ['In how many orders can the letters of LETTER be written?', ['If all six were different there would be 6! = 720 orders.', 'The two Es can be swapped without changing the word, and so can the two Ts: divide by 2 and by 2.'], '180'],
            ['3 math books and 2 history books go on a shelf with the math books together. How many ways?', ['Glue the math books into one block: now there are 3 things to arrange, 3! = 6 ways.', 'Inside the block the math books can be in 3! = 6 orders.'], '6 × 6 = 36'],
        ],
        'amc_grid_paths' => [
            ['The library is 3 blocks east and 2 blocks north. How many shortest routes are there?', ['Every shortest route is 5 steps: 3 east and 2 north, in some order.', 'Choose which 2 of the 5 steps go north.'], '10'],
            ['How many of them pass through the corner 1 east and 1 north of home?', ['Home to that corner: 2 routes. From there to the library is 2 east and 1 north: 3 routes.', 'Multiply.'], '6'],
        ],
        'amc_counting_bank' => [
            ['How many rectangles are in a 2-by-3 grid of unit squares?', ['A rectangle is fixed by choosing 2 of the 3 horizontal lines and 2 of the 4 vertical lines.', '3 × 6.'], '18'],
            ['How many ways can 6 identical candies go to 3 children, each getting at least one?', ['Lay the candies in a row. There are 5 gaps between them.', 'Putting 2 dividers in 2 different gaps splits them into three shares.'], '10'],
        ],
        'amc_without_replacement' => [
            ['A bag has 3 red and 5 blue marbles. Two are drawn. What is the probability both are red?', ['First is red: 3/8.', 'Then 2 red are left among 7: 2/7.', 'Multiply.'], '6/56 = 3/28'],
            ['What is the probability they are different colors?', ['Red then blue: 3/8 × 5/7 = 15/56. Blue then red: 5/8 × 3/7 = 15/56.'], '30/56 = 15/28'],
        ],
        'amc_probability_counting' => [
            ['Six people line up at random. What is the probability that Ann and Ben are next to each other?', ['All line-ups: 6! = 720.', 'Together: glue them into a block (5! = 120), times 2 for who is first: 240.'], '240/720 = 1/3'],
            ['Three dice are rolled. What is the probability all three are different?', ['All outcomes: 6 × 6 × 6 = 216.', 'All different: 6 × 5 × 4 = 120.'], '120/216 = 5/9'],
        ],
        'amc_logic_bank' => [
            ['A drawer has 10 red and 10 blue socks. How many must you take to be sure of 3 of one color?', ['Imagine the worst luck: 2 red and 2 blue, and still no three alike.', 'The next sock must make three of something.'], '5'],
            ['A says "B is lying." B says "A is lying." Can both be telling the truth?', ['If A tells the truth, B is lying. Then B\'s statement is false, so A is not lying. That fits.', 'So exactly one of them tells the truth, and you cannot tell which.'], 'No: exactly one is'],
        ],
        'amc_percent_geometry' => [
            ['Each side of a square is increased by 20%. By what percent does the area increase?', ['Each side is multiplied by 1.2.', 'The area is multiplied by 1.2 × 1.2 = 1.44.'], '44%'],
            ['A rectangle\'s length is doubled. By what percent must the width be cut to keep the area?', ['The width must be multiplied by 1/2 to undo the doubling.'], '50%'],
        ],
        'amc_numbers_counting' => [
            ['The digits 1, 2, 3 are each used once. How many of the numbers made are even?', ['An even number ends in an even digit: here only 2.', 'The other two digits can go in 2 orders.'], '2'],
            ['How many divisors of 72 are multiples of 4?', ['72 = 2³ × 3². A multiple of 4 needs at least two 2s: 2² or 2³ (2 ways), with 3⁰, 3¹ or 3² (3 ways).'], '6'],
        ],
        'amc_algebra_geometry' => [
            ['A rectangle is 4 longer than it is wide and has area 60. What is its perimeter?', ['Width w, length w + 4: w(w + 4) = 60.', 'Try values: 6 × 10 = 60. So it is 6 by 10.'], '32'],
            ['The angles of a triangle are x, 2x and 3x. Find the largest.', ['6x = 180, so x = 30.'], '90°'],
        ],
        'amc_rates_ratios' => [
            ['A drives the first 60 miles at 30 mph. How fast must the next 60 miles go to average 40 mph overall?', ['Averaging 40 mph over 120 miles means 3 hours in all.', 'The first part took 2 hours, so 1 hour is left for 60 miles.'], '60 mph'],
            ['A and B together do a job in 4 days; A alone takes 6. How long would B take alone?', ['Together they do 1/4 a day, and A does 1/6.', 'B does 1/4 − 1/6 = 1/12 a day.'], '12 days'],
        ],
        'amc_stats_algebra' => [
            ['Three different positive whole numbers have a mean of 8. How large can one of them be?', ['Their total is 24.', 'Make the other two as small as possible: 1 and 2.'], '21'],
            ['The mean of a and b is 6 and the mean of b and c is 9. What is c − a?', ['a + b = 12 and b + c = 18.', 'Subtract: c − a = 6.'], '6'],
        ],

        // ---- Stage 4: Advanced ----
        'amc_quadratics' => [
            ['Solve x² − 7x + 10 = 0.', ['Two numbers that multiply to 10 and add to −7: −2 and −5.', '(x − 2)(x − 5) = 0, so x = 2 or x = 5.'], 'x = 2 or 5'],
            ['Without solving, what is the sum of the squares of the solutions of x² − 7x + 10 = 0?', ['The solutions add to 7 and multiply to 10.', 'r² + s² = (r + s)² − 2rs = 49 − 20.'], '29'],
        ],
        'amc_quadratic_words' => [
            ['A rectangle is 3 longer than it is wide and has area 40. Find its perimeter.', ['Width w: w(w + 3) = 40, so w² + 3w − 40 = 0.', '(w + 8)(w − 5) = 0. A width cannot be −8, so w = 5.', 'It is 5 by 8.'], '26'],
        ],
        'amc_absolute_value' => [
            ['Solve |x − 4| = 7.', ['x is 7 away from 4: x = 4 + 7 or x = 4 − 7.'], 'x = 11 or −3'],
            ['How many whole numbers satisfy |x − 4| < 3?', ['x is less than 3 away from 4: between 1 and 7, not including them.', '2, 3, 4, 5, 6.'], '5'],
        ],
        'amc_geometric_series' => [
            ['1 + 2 + 4 + 8 + … + 512', ['Add 1 to the sum and everything doubles up: 1 + 1 = 2, 2 + 2 = 4, … so the sum is one less than the next power of 2.', 'The next term would be 1,024.'], '1,023'],
            ['A geometric sequence has 2nd term 6 and 4th term 54. Find the first term.', ['From the 2nd to the 4th is two steps: r² = 54 ÷ 6 = 9, so r = 3.', 'The first term is 6 ÷ 3.'], '2'],
        ],
        'amc_functions' => [
            ['If f(x) = 2x + 3, what is f(f(4))?', ['Inside first: f(4) = 2 × 4 + 3 = 11.', 'Then f(11) = 2 × 11 + 3.'], '25'],
        ],
        'amc_three_unknowns' => [
            ['x + 2y + 3z = 20 and 3x + 2y + z = 28. What is x + y + z?', ['Add the two equations: 4x + 4y + 4z = 48.', 'Divide by 4.'], '12'],
        ],
        'amc_factorizations' => [
            ['51² − 49²', ['a² − b² = (a + b)(a − b).', '(51 + 49)(51 − 49) = 100 × 2.'], '200'],
            ['If x + y = 9 and x² + y² = 45, what is xy?', ['(x + y)² = x² + y² + 2xy, so 81 = 45 + 2xy.', '2xy = 36.'], '18'],
        ],
        'amc_advanced_algebra_bank' => [
            ['If a + b = 4 and ab = 3, what is a³ + b³?', ['a³ + b³ = (a + b)³ − 3ab(a + b).', '64 − 3 × 3 × 4 = 64 − 36.'], '28'],
            ['How many pairs of positive whole numbers satisfy xy − x − y = 5?', ['Add 1 to both sides: xy − x − y + 1 = 6, which is (x − 1)(y − 1) = 6.', '6 = 1 × 6 = 2 × 3 = 3 × 2 = 6 × 1.'], '4 pairs'],
        ],
        'amc_circle_parts' => [
            ['A circle has radius 6. How long is the arc of a 60° central angle?', ['60° is 1/6 of the circle.', 'The whole circumference is 12π.'], '2π'],
            ['An angle on a circle cuts off an arc of 100°. How big is the angle?', ['An inscribed angle is half its arc.'], '50°'],
        ],
        'amc_lines' => [
            ['Where do y = 2x + 1 and y = −x + 10 cross?', ['Set them equal: 2x + 1 = −x + 10, so 3x = 9 and x = 3.', 'Then y = 2 × 3 + 1 = 7.'], '(3, 7)'],
            ['The line 3x + 4y = 24 and the axes form a triangle. Find its area.', ['It crosses the x-axis where y = 0: x = 8. It crosses the y-axis where x = 0: y = 6.', 'A right triangle with legs 8 and 6.'], '24'],
        ],
        'amc_triangle_area' => [
            ['Find the area of a triangle with sides 13, 14, 15.', ['Half the perimeter: s = 21.', 's − a, s − b, s − c are 8, 7, 6.', 'Area = √(21 × 8 × 7 × 6) = √7,056.'], '84'],
            ['What is the radius of the circle inscribed in it?', ['Area = inradius × s, so 84 = r × 21.'], '4'],
        ],
        'amc_hexagons' => [
            ['A regular hexagon has side 4. Find its area.', ['It is six equilateral triangles of side 4.', 'Each has area (√3/4) × 16 = 4√3.'], '24√3'],
        ],
        'amc_solids' => [
            ['A cone has radius 3 and height 4. Find its volume.', ['⅓ × base area × height = ⅓ × 9π × 4.'], '12π'],
            ['A sphere has radius 3. Find its volume.', ['(4/3)π × 27.'], '36π'],
        ],
        'amc_advanced_geometry_bank' => [
            ['Chords AB and CD cross at P inside a circle. AP = 3, PB = 8, CP = 4. Find PD.', ['The products of the pieces are equal: AP × PB = CP × PD.', '24 = 4 × PD.'], '6'],
            ['A tangent from a point 10 from the center of a circle of radius 6 has what length?', ['The tangent meets the radius at a right angle, so there is a right triangle with hypotenuse 10 and leg 6.'], '8'],
        ],
        'amc_bases' => [
            ['What is 1101 in base two as an ordinary number?', ['The places are worth 8, 4, 2, 1.', '1 × 8 + 1 × 4 + 0 × 2 + 1 × 1.'], '13'],
            ['Write 47 in base five.', ['The places are worth 25, 5, 1.', '47 = 1 × 25 + 4 × 5 + 2 × 1.'], '142'],
        ],
        'amc_divisor_sums' => [
            ['What is the sum of the divisors of 72?', ['72 = 2³ × 3².', '(1 + 2 + 4 + 8) × (1 + 3 + 9) = 15 × 13.'], '195'],
        ],
        'amc_factorials' => [
            ['How many zeros are at the end of 100!?', ['Count the factors of 5: 100 ÷ 5 = 20 multiples of 5.', '100 ÷ 25 = 4 of them give a second 5.'], '24'],
            ['What is the largest prime factor of 10! + 11!?', ['Pull out 10!: 10! × (1 + 11) = 10! × 12.', '12 has only 2 and 3. The largest prime in 10! is 7.'], '7'],
        ],
        'amc_pascal' => [
            ['What is the sum of the numbers in row 5 of Pascal\'s triangle?', ['Row 5 is 1, 5, 10, 10, 5, 1.', 'Each row adds to twice the one before: 2⁵.'], '32'],
        ],
        'amc_dependent_events' => [
            ['Two dice add up to 8. What is the probability that one of them shows a 6?', ['The ways to make 8: 2+6, 3+5, 4+4, 5+3, 6+2. That is 5.', 'Two of them have a 6.'], '2/5'],
        ],
        'amc_expected_value' => [
            ['You roll a die and win $6 on a six, nothing otherwise. What is the expected winning?', ['6 × 1/6 + 0 × 5/6.'], '$1'],
            ['What is the expected value of one roll of a die?', ['(1 + 2 + 3 + 4 + 5 + 6) ÷ 6.'], '7/2'],
        ],
        'amc_advanced_counting_bank' => [
            ['In how many arrangements of A, B, C, D does A come before B?', ['Pair each arrangement with the one that has A and B swapped.', 'In exactly one of each pair, A is first: half of 24.'], '12'],
            ['How many ways can 5 identical balls go into 3 boxes?', ['Line up 5 balls and 2 dividers: 7 places, choose 2 for the dividers.'], '21'],
        ],

        // ---- Stage 5: Expert ----
        'amc_vieta' => [
            ['x² − 7x + 10 = 0 has solutions r and s. Find r² + s² without solving.', ['r + s = 7 and rs = 10.', 'r² + s² = (r + s)² − 2rs = 49 − 20.'], '29'],
            ['For the same equation, find 1/r + 1/s.', ['Put them over a common bottom: (r + s)/(rs).'], '7/10'],
            ['x³ − 6x² + 11x − 6 = 0 has three solutions. Find the sum of their squares.', ['For a cubic x³ − ax² + bx − c, the solutions add to a, and the sum of their products in pairs is b.', '(sum)² − 2 × (pairs) = 36 − 22.'], '14'],
        ],
        'amc_polynomials' => [
            ['What is the remainder when x³ + 2x² + 3x + 4 is divided by x − 2?', ['The remainder is the value at x = 2.', '8 + 8 + 6 + 4.'], '26'],
            ['What is the sum of the coefficients of (2x + 1)⁴?', ['Putting x = 1 turns every term into just its coefficient.', '(2 + 1)⁴.'], '81'],
        ],
        'amc_substitutions_bank' => [
            ['What is √(2 + √(2 + √(2 + …)))?', ['Call the whole thing x. Under the first root is 2 plus the same thing again: x = √(2 + x).', 'x² = 2 + x, so x² − x − 2 = 0 and (x − 2)(x + 1) = 0. x is positive.'], '2'],
            ['If x + 1/x = 4, what is x² + 1/x²?', ['Square both sides: x² + 2 + 1/x² = 16.'], '14'],
        ],
        'amc_power_of_point' => [
            ['Chords AB and CD cross at P. AP = 3, PB = 8, CP = 4. Find PD.', ['AP × PB = CP × PD.', '24 = 4 × PD.'], '6'],
            ['A tangent from P has length 6, and a line from P cuts the circle at A then B with PA = 3. Find PB.', ['tangent² = PA × PB.', '36 = 3 × PB.'], '12'],
        ],
        'amc_triangle_centers' => [
            ['In triangle ABC, AB = 6, AC = 9, BC = 10. The bisector of angle A meets BC at D. Find BD.', ['BD : DC = AB : AC = 6 : 9 = 2 : 3.', 'BD is 2/5 of 10.'], '4'],
            ['A median is 12 long. How far is the centroid from the corner?', ['The centroid is two-thirds of the way along each median from the corner.'], '8'],
        ],
        'amc_space_geometry' => [
            ['How long is the inside diagonal of a 2 by 3 by 6 box?', ['The diagonal of the 2 by 3 base is √13.', 'That and the height 6 make a right triangle: √(13 + 36) = √49.'], '7'],
            ['Three faces of a box have areas 6, 10 and 15. What is its volume?', ['If the edges are a, b, c, the areas are ab, bc, ac, and their product is (abc)².', '6 × 10 × 15 = 900.'], '30'],
        ],
        'amc_area_ratios_bank' => [
            ['D is on side BC of triangle ABC with BD : DC = 1 : 3. The area of ABC is 40. Find the area of ABD.', ['Triangles ABD and ADC have the same height from A.', 'So their areas are in the ratio of their bases, 1 : 3. ABD is 1/4 of the whole.'], '10'],
            ['The midpoints of two sides of a triangle of area 20 are joined. Find the area of the small triangle cut off.', ['The small triangle is similar to the whole, with sides half as long.', 'Its area is (1/2)² = 1/4 of the whole.'], '5'],
        ],
        'amc_diophantine' => [
            ['How many pairs of positive whole numbers satisfy 3x + 5y = 50?', ['Find one: y = 1 gives 3x = 45, so x = 15.', 'Step: y up by 3, x down by 5. (15, 1), (10, 4), (5, 7). The next would have x = 0.'], '3'],
            ['With 5-cent and 7-cent stamps, what is the largest amount that cannot be made?', ['For two values with no common factor: a × b − a − b.', '35 − 5 − 7.'], '23'],
        ],
        'amc_crt' => [
            ['What is the smallest number that leaves remainder 2 when divided by 5 and remainder 3 when divided by 7?', ['Numbers that leave 3 when divided by 7: 3, 10, 17, 24, …', 'Check each against 5: 3 no, 10 no, 17 leaves 2. Yes.'], '17'],
            ['What is the next one?', ['The answers repeat every 5 × 7 = 35.'], '52'],
        ],
        'amc_stars_bars' => [
            ['In how many ways can 7 identical candies go to 3 children (some may get none)?', ['Lay out 7 candies and 2 dividers in a row: 9 places.', 'Choose which 2 of the 9 places are dividers.'], '36'],
            ['And if every child must get at least one?', ['Give each child one first. That leaves 4 candies to share freely: 4 candies and 2 dividers.', 'Choose 2 of 6 places.'], '15'],
        ],
        'amc_three_sets' => [
            ['How many numbers from 1 to 100 are divisible by 2, 3 or 5?', ['Singles: 50 + 33 + 20 = 103.', 'Pairs (by 6, 10, 15): 16 + 10 + 6 = 32.', 'All three (by 30): 3.'], '103 − 32 + 3 = 74'],
        ],
        'amc_recursion' => [
            ['A staircase has 5 steps; you climb 1 or 2 at a time. How many ways?', ['Your last move is 1 step (from step 4) or 2 steps (from step 3).', 'So ways(5) = ways(4) + ways(3). Build up: 1, 2, 3, 5, 8.'], '8'],
        ],
        'amc_geometric_probability' => [
            ['Two numbers are chosen between 0 and 1. What is the probability their sum is less than 1?', ['Plot the pair as a point in a 1 by 1 square.', 'x + y < 1 is the triangle below the diagonal: half the square.'], '1/2'],
            ['What is the probability they are less than 1/2 apart?', ['The points where they are 1/2 or more apart form two corner triangles with legs 1/2: total area 1/4.'], '3/4'],
        ],
        'amc_expert_algebra_geometry' => [
            ['A rectangle with whole-number sides has area 2 more than its perimeter. Find one such rectangle.', ['lw = 2l + 2w + 2. Move everything: lw − 2l − 2w = 2.', 'Add 4 to both sides to factor: (l − 2)(w − 2) = 6.', '6 = 1 × 6 gives 3 by 8; 6 = 2 × 3 gives 4 by 5.'], '3 by 8, or 4 by 5'],
        ],
        'amc_expert_numbers_counting' => [
            ['How many divisors of 2⁴ × 3² are perfect squares?', ['A square divisor uses an even number of each prime: 2⁰, 2², 2⁴ (3 ways) and 3⁰, 3² (2 ways).'], '6'],
            ['How many ordered pairs (a, b) have a × b = 12?', ['Each divisor of 12 can be a, and then b is fixed. 12 has 6 divisors.'], '6'],
        ],
        'amc_expert_probability' => [
            ['A and B take turns flipping a coin, A first. The first to flip heads wins. What is the probability A wins?', ['Call it p. A wins at once with probability 1/2.', 'Otherwise (1/2), B is now in A\'s position, so A wins with probability 1 − p.', 'p = 1/2 + 1/2 × (1 − p), so 3p/2 = 1.'], '2/3'],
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
