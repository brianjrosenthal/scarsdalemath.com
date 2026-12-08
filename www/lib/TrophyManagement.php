<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/ActivityLog.php';
require_once __DIR__ . '/LightningManagement.php';

/**
 * Trophies: small prizes for posting puzzles, for solving them, for
 * solving ones on other people's sites, and for lightning arithmetic. A trophy is
 * won the moment its count is reached and is kept for good (unpublishing a
 * puzzle later does not take it back). A few trophies count instead (COUNTED):
 * one place on the shelf with a number that goes up. All SQL for user_trophies lives here.
 *
 * award() is called wherever a count can go up (a puzzle is published, an
 * answer is right, someone signs in); it gives out whatever has been earned
 * and returns the new ones so the page can celebrate them.
 */
final class TrophyManagement {

    /**
     * key => what it is. 'counts' is which number it watches: 'posted' = the
     * user's published puzzles, 'solved' = different puzzles they have answered
     * correctly (their own included), 'visited' = the ones among those that are
     * on someone else's site, and the 'lightning_...' ones are the numbers
     * LightningManagement::trophyCounts() gives (rounds finished, rounds with
     * no wrong answer, rounds under a time), and the 'game_...' ones those of
     * LightningManagement::gameTrophyCounts(). 'needs' => 0 means "all of
     * them": the total is the count named {counts}_of (so it follows the
     * number of skills). 'keep' => true marks a trophy for something that can
     * be lost again (a place on a board): once won it is kept for good, and
     * recalculateAll() leaves it alone. Listed in the order they sit on the shelf.
     * @var array<string,array{title:string,how:string,counts:string,needs:int,icon:string,keep?:bool}>
     */
    public const TROPHIES = [
        'posted_1'  => ['title' => 'First Puzzle',    'how' => 'Post your first puzzle',  'counts' => 'posted', 'needs' => 1,  'icon' => 'star'],
        'posted_2'  => ['title' => 'Double Trouble',  'how' => 'Post 2 puzzles',          'counts' => 'posted', 'needs' => 2,  'icon' => 'medal'],
        'posted_5'  => ['title' => 'High Five',       'how' => 'Post 5 puzzles',          'counts' => 'posted', 'needs' => 5,  'icon' => 'cup'],
        'posted_10' => ['title' => 'Puzzle Master',   'how' => 'Post 10 puzzles',         'counts' => 'posted', 'needs' => 10, 'icon' => 'crown'],
        'solved_1'  => ['title' => 'Solver',          'how' => 'Solve your first puzzle', 'counts' => 'solved', 'needs' => 1,  'icon' => 'star'],
        'solved_5'  => ['title' => 'Sharp Thinker',   'how' => 'Solve 5 puzzles',         'counts' => 'solved', 'needs' => 5,  'icon' => 'medal'],
        'solved_10' => ['title' => 'Brainiac',        'how' => 'Solve 10 puzzles',        'counts' => 'solved', 'needs' => 10, 'icon' => 'cup'],
        'solved_25' => ['title' => 'Unstoppable',     'how' => 'Solve 25 puzzles',        'counts' => 'solved', 'needs' => 25, 'icon' => 'crown'],
        'visited_1' => ['title' => 'Explorer',        'how' => "Solve someone else's puzzle",   'counts' => 'visited', 'needs' => 1, 'icon' => 'rosette'],
        'visited_5' => ['title' => 'Globetrotter',    'how' => "Solve 5 of other people's puzzles", 'counts' => 'visited', 'needs' => 5, 'icon' => 'rosette'],
        'lightning_1'    => ['title' => 'First Spark',     'how' => 'Finish a lightning round',     'counts' => 'lightning_rounds', 'needs' => 1,  'icon' => 'bolt'],
        'lightning_10'   => ['title' => 'Warmed Up',       'how' => 'Finish 10 lightning rounds',   'counts' => 'lightning_rounds', 'needs' => 10, 'icon' => 'bolt'],
        'lightning_50'   => ['title' => 'Storm Chaser',    'how' => 'Finish 50 lightning rounds',   'counts' => 'lightning_rounds', 'needs' => 50, 'icon' => 'bolt'],
        'lightning_clean' => ['title' => 'Flawless',       'how' => 'A lightning round with no wrong answers', 'counts' => 'lightning_clean', 'needs' => 1, 'icon' => 'rosette'],
        'lightning_quick' => ['title' => 'Quick Thinker',  'how' => 'A lightning round in under 60 seconds',   'counts' => 'lightning_quick', 'needs' => 1, 'icon' => 'medal'],
        'lightning_very_quick' => ['title' => 'Lightning Fast', 'how' => 'A lightning round in under 30 seconds', 'counts' => 'lightning_very_quick', 'needs' => 1, 'icon' => 'cup'],
        'lightning_all_quick'  => ['title' => 'Thunderbolt',    'how' => 'All the lightning skills in under 2 minutes', 'counts' => 'lightning_all_quick', 'needs' => 1, 'icon' => 'crown'],
        // The Lightning Skills Game (LightningManagement::gameTrophyCounts()). A level is a round of one skill.
        'game_first'     => ['title' => 'Level Up',         'how' => 'Finish a level of the Lightning Skills Game', 'counts' => 'game_levels',  'needs' => 1, 'icon' => 'star'],
        'game_beginning' => ['title' => 'Fact Master',      'how' => 'Finish every Beginning level',  'counts' => 'game_level_0', 'needs' => 0, 'icon' => 'medal'],
        'game_medium'    => ['title' => 'Trick Apprentice', 'how' => 'Finish every Medium level',     'counts' => 'game_level_1', 'needs' => 0, 'icon' => 'cup'],
        'game_hard'      => ['title' => 'Trick Wizard',     'how' => 'Finish every Hard level',       'counts' => 'game_level_2', 'needs' => 0, 'icon' => 'cup'],
        'game_all'       => ['title' => 'Game Champion',    'how' => 'Finish every level of the game', 'counts' => 'game_levels', 'needs' => 0, 'icon' => 'crown'],
        'game_divisibility'   => ['title' => 'Divisibility Detective',  'how' => 'Finish every Divisible-by level',          'counts' => 'game_cat_divisibility',   'needs' => 0, 'icon' => 'rosette'],
        'game_squaring'       => ['title' => 'Square Dancer',           'how' => 'Finish every squaring level',              'counts' => 'game_cat_squaring',       'needs' => 0, 'icon' => 'rosette'],
        'game_multiplication' => ['title' => 'Multiplication Magician', 'how' => 'Finish every multiplication trick level',  'counts' => 'game_cat_multiplication', 'needs' => 0, 'icon' => 'rosette'],
        'game_division'       => ['title' => 'Division Ace',            'how' => 'Finish every division trick level',        'counts' => 'game_cat_division',       'needs' => 0, 'icon' => 'rosette'],
        'game_clean_10'  => ['title' => 'Perfect Ten',  'how' => 'Finish 10 different levels with no wrong answers', 'counts' => 'game_clean_levels', 'needs' => 10, 'icon' => 'rosette'],
        'game_clean_25'  => ['title' => 'Spotless',     'how' => 'Finish 25 different levels with no wrong answers', 'counts' => 'game_clean_levels', 'needs' => 25, 'icon' => 'crown'],
        'game_fast_10'   => ['title' => 'Speed Demon',  'how' => 'Finish 10 different levels in under 30 seconds each', 'counts' => 'game_fast_levels', 'needs' => 10, 'icon' => 'bolt'],
        'game_hard_fast' => ['title' => 'Hard and Fast', 'how' => 'Finish a Hard level in under 30 seconds',  'counts' => 'game_hard_fast',  'needs' => 1,  'icon' => 'bolt'],
        'game_comeback'  => ['title' => 'Comeback Kid', 'how' => 'Beat your best time on a level by 10 seconds or more', 'counts' => 'game_comebacks', 'needs' => 1, 'icon' => 'medal'],
        'game_bests_10'  => ['title' => 'Personal Best ×10', 'how' => 'Beat your own best time on a level 10 times', 'counts' => 'game_bests', 'needs' => 10, 'icon' => 'cup'],
        'game_streak_3'  => ['title' => 'Three-Day Streak',  'how' => 'Finish a level on 3 days in a row', 'counts' => 'game_streak', 'needs' => 3, 'icon' => 'star'],
        'game_streak_7'  => ['title' => 'Week of Lightning', 'how' => 'Finish a level on 7 days in a row', 'counts' => 'game_streak', 'needs' => 7, 'icon' => 'cup'],
        'game_early'     => ['title' => 'Early Bird',   'how' => 'Finish a level before 8 in the morning', 'counts' => 'game_early', 'needs' => 1, 'icon' => 'star'],
        'game_podium'    => ['title' => 'Podium',           'how' => "Be in the top three on a level's leaderboard", 'counts' => 'game_podiums', 'needs' => 1, 'icon' => 'medal',  'keep' => true],
        'game_record'    => ['title' => 'Record Holder',    'how' => "Be first on a level's leaderboard",            'counts' => 'game_firsts',  'needs' => 1, 'icon' => 'cup',    'keep' => true],
        'game_records_5' => ['title' => 'Record Collector', 'how' => 'Be first on 5 level leaderboards at once',     'counts' => 'game_firsts',  'needs' => 5, 'icon' => 'crown',  'keep' => true],
        // Algebra (LightningManagement::algebraTrophyCounts()): the first level, each unit, and all of it.
        'algebra_first' => ['title' => 'X Marks the Spot', 'how' => 'Finish a level of Algebra', 'counts' => 'algebra_levels', 'needs' => 1, 'icon' => 'star'],
        'algebra_expressions' => ['title' => 'Expression Expert', 'how' => 'Finish every level of the Algebra unit "Expressions"', 'counts' => 'algebra_unit_expressions', 'needs' => 0, 'icon' => 'medal'],
        'algebra_one_step' => ['title' => 'Equation Solver', 'how' => 'Finish every level of the Algebra unit "One-step equations"', 'counts' => 'algebra_unit_one_step', 'needs' => 0, 'icon' => 'medal'],
        'algebra_two_step' => ['title' => 'Two-Step Champ', 'how' => 'Finish every level of the Algebra unit "Two-step equations"', 'counts' => 'algebra_unit_two_step', 'needs' => 0, 'icon' => 'medal'],
        'algebra_negatives' => ['title' => 'Below Zero Hero', 'how' => 'Finish every level of the Algebra unit "Negative numbers"', 'counts' => 'algebra_unit_negatives', 'needs' => 0, 'icon' => 'rosette'],
        'algebra_harder' => ['title' => 'Balance Master', 'how' => 'Finish every level of the Algebra unit "Harder equations"', 'counts' => 'algebra_unit_harder', 'needs' => 0, 'icon' => 'rosette'],
        'algebra_rules' => ['title' => 'Rule Finder', 'how' => 'Finish every level of the Algebra unit "Rules and lines"', 'counts' => 'algebra_unit_rules', 'needs' => 0, 'icon' => 'rosette'],
        'algebra_exponents' => ['title' => 'Power Player', 'how' => 'Finish every level of the Algebra unit "Exponents"', 'counts' => 'algebra_unit_exponents', 'needs' => 0, 'icon' => 'rosette'],
        'algebra_systems' => ['title' => 'Double Agent', 'how' => 'Finish every level of the Algebra unit "Two unknowns"', 'counts' => 'algebra_unit_systems', 'needs' => 0, 'icon' => 'cup'],
        'algebra_quad_factor' => ['title' => 'Factor Finder', 'how' => 'Finish every level of the Algebra unit "Quadratics: multiplying and factoring"', 'counts' => 'algebra_unit_quad_factor', 'needs' => 0, 'icon' => 'cup'],
        'algebra_grouping' => ['title' => 'Group Leader', 'how' => 'Finish every level of the Algebra unit "Factoring by grouping"', 'counts' => 'algebra_unit_grouping', 'needs' => 0, 'icon' => 'cup'],
        'algebra_solving' => ['title' => 'Root Hunter', 'how' => 'Finish every level of the Algebra unit "Quadratics: solving"', 'counts' => 'algebra_unit_solving', 'needs' => 0, 'icon' => 'cup'],
        'algebra_formula' => ['title' => 'Formula Master', 'how' => 'Finish every level of the Algebra unit "The quadratic formula"', 'counts' => 'algebra_unit_formula', 'needs' => 0, 'icon' => 'crown'],
        'algebra_all' => ['title' => 'Algebra Ace', 'how' => 'Finish every level of Algebra', 'counts' => 'algebra_levels', 'needs' => 0, 'icon' => 'crown'],
        // Algebra II (the same counts, under algebra2_): the first level, so many levels, and all of it.
        'algebra2_first' => ['title' => 'Second Course', 'how' => 'Finish a level of Algebra II', 'counts' => 'algebra2_levels', 'needs' => 1, 'icon' => 'star'],
        'algebra2_10' => ['title' => 'Function Machine', 'how' => 'Finish 10 levels of Algebra II', 'counts' => 'algebra2_levels', 'needs' => 10, 'icon' => 'medal'],
        'algebra2_25' => ['title' => 'Log Roller', 'how' => 'Finish 25 levels of Algebra II', 'counts' => 'algebra2_levels', 'needs' => 25, 'icon' => 'rosette'],
        'algebra2_50' => ['title' => 'Imaginary Friend', 'how' => 'Finish 50 levels of Algebra II', 'counts' => 'algebra2_levels', 'needs' => 50, 'icon' => 'cup'],
        'algebra2_75' => ['title' => 'Conic Collector', 'how' => 'Finish 75 levels of Algebra II', 'counts' => 'algebra2_levels', 'needs' => 75, 'icon' => 'cup'],
        'algebra2_all' => ['title' => 'Algebra II Ace', 'how' => 'Finish every level of Algebra II', 'counts' => 'algebra2_levels', 'needs' => 0, 'icon' => 'crown'],
        // First Grade Lightning (the same counts, under lightning1_).
        'lightning1_first' => ['title' => 'Counting Star', 'how' => 'Finish a level of First Grade Lightning', 'counts' => 'lightning1_levels', 'needs' => 1, 'icon' => 'star'],
        'lightning1_10' => ['title' => 'Ten Frame', 'how' => 'Finish 10 levels of First Grade Lightning', 'counts' => 'lightning1_levels', 'needs' => 10, 'icon' => 'medal'],
        'lightning1_all' => ['title' => 'First Grade Flash', 'how' => 'Finish every level of First Grade Lightning', 'counts' => 'lightning1_levels', 'needs' => 0, 'icon' => 'cup'],
        // Second Grade Lightning (the same counts, under lightning2_).
        'lightning2_first' => ['title' => 'Quick Thinker', 'how' => 'Finish a level of Second Grade Lightning', 'counts' => 'lightning2_levels', 'needs' => 1, 'icon' => 'star'],
        'lightning2_10' => ['title' => 'Tens Machine', 'how' => 'Finish 10 levels of Second Grade Lightning', 'counts' => 'lightning2_levels', 'needs' => 10, 'icon' => 'medal'],
        'lightning2_all' => ['title' => 'Second Grade Flash', 'how' => 'Finish every level of Second Grade Lightning', 'counts' => 'lightning2_levels', 'needs' => 0, 'icon' => 'cup'],
        // Third Grade Lightning (the same counts, under lightning3_).
        'lightning3_first' => ['title' => 'Table Setter', 'how' => 'Finish a level of Third Grade Lightning', 'counts' => 'lightning3_levels', 'needs' => 1, 'icon' => 'star'],
        'lightning3_tables' => ['title' => 'Times Table Master', 'how' => 'Finish every times table level of Third Grade Lightning', 'counts' => 'lightning3_unit_tables', 'needs' => 0, 'icon' => 'rosette'],
        'lightning3_all' => ['title' => 'Third Grade Flash', 'how' => 'Finish every level of Third Grade Lightning', 'counts' => 'lightning3_levels', 'needs' => 0, 'icon' => 'cup'],
        // The first grade picture puzzles (LightningManagement::puzzleGameTrophyCounts()).
        'pzgame1_first' => ['title' => 'Picture Detective', 'how' => 'Finish a level of the first grade puzzles', 'counts' => 'pzgame1_levels', 'needs' => 1, 'icon' => 'star'],
        'pzgame1_all' => ['title' => 'Puzzle Whiz', 'how' => 'Finish every level of the first grade puzzles', 'counts' => 'pzgame1_levels', 'needs' => 0, 'icon' => 'cup'],
        // The second grade puzzles.
        'pzgame2_first' => ['title' => 'Puzzle Starter', 'how' => 'Finish a level of the second grade puzzles', 'counts' => 'pzgame2_levels', 'needs' => 1, 'icon' => 'star'],
        'pzgame2_all' => ['title' => 'Puzzle Pro', 'how' => 'Finish every level of the second grade puzzles', 'counts' => 'pzgame2_levels', 'needs' => 0, 'icon' => 'cup'],
        // The third grade puzzles.
        'pzgame3_first' => ['title' => 'Problem Solver', 'how' => 'Finish a level of the third grade puzzles', 'counts' => 'pzgame3_levels', 'needs' => 1, 'icon' => 'star'],
        'pzgame3_all' => ['title' => 'Puzzle Expert', 'how' => 'Finish every level of the third grade puzzles', 'counts' => 'pzgame3_levels', 'needs' => 0, 'icon' => 'cup'],
        // The Pre-AMC8 Puzzles, the bridge to AMC 8–10.
        'pzgame6_first' => ['title' => 'Bridge Builder', 'how' => 'Finish a level of the Pre-AMC8 Puzzles', 'counts' => 'pzgame6_levels', 'needs' => 1, 'icon' => 'star'],
        'pzgame6_all' => ['title' => 'Across the Bridge', 'how' => 'Finish every level of the Pre-AMC8 Puzzles', 'counts' => 'pzgame6_levels', 'needs' => 0, 'icon' => 'cup'],
        // The Puzzle Game (LightningManagement::puzzleGameTrophyCounts()).
        'pzgame_first' => ['title' => 'Puzzle Pioneer',  'how' => 'Finish a level of the Puzzle Game',                      'counts' => 'pzgame_levels',       'needs' => 1,  'icon' => 'star'],
        'pzgame_clean' => ['title' => 'Sharp Eyes',      'how' => 'Finish a Puzzle Game level with no wrong answers',       'counts' => 'pzgame_clean_levels', 'needs' => 1,  'icon' => 'rosette'],
        'pzgame_10'    => ['title' => 'Halfway Hero',    'how' => 'Finish 10 levels of the Puzzle Game',                    'counts' => 'pzgame_levels',       'needs' => 10, 'icon' => 'cup'],
        'pzgame_all'   => ['title' => 'Puzzle Champion', 'how' => 'Finish every level of the Puzzle Game',                  'counts' => 'pzgame_levels',       'needs' => 0,  'icon' => 'crown'],
        // The Puzzle Game's AMC 8–10 curriculum: the first level, each stage, and all of it.
        'amc_first'   => ['title' => 'Contest Rookie',   'how' => 'Finish a level of AMC 8–10',                 'counts' => 'amc_levels',  'needs' => 1, 'icon' => 'star'],
        'amc_stage_1' => ['title' => 'Solid Foundations', 'how' => 'Finish every Foundations level of AMC 8–10', 'counts' => 'amc_stage_1', 'needs' => 0, 'icon' => 'medal'],
        'amc_stage_2' => ['title' => 'Core Strength',    'how' => 'Finish every Core level of AMC 8–10',        'counts' => 'amc_stage_2', 'needs' => 0, 'icon' => 'cup'],
        'amc_stage_3' => ['title' => 'Challenger',       'how' => 'Finish every Challenge level of AMC 8–10',   'counts' => 'amc_stage_3', 'needs' => 0, 'icon' => 'cup'],
        'amc_stage_4' => ['title' => 'Advanced Standing', 'how' => 'Finish every Advanced level of AMC 8–10',   'counts' => 'amc_stage_4', 'needs' => 0, 'icon' => 'crown'],
        'amc_stage_5' => ['title' => 'Expert',            'how' => 'Finish every Expert level of AMC 8–10',     'counts' => 'amc_stage_5', 'needs' => 0, 'icon' => 'crown'],
        'amc_all'     => ['title' => 'Contest Ready',    'how' => 'Finish every level of AMC 8–10',             'counts' => 'amc_levels',  'needs' => 0, 'icon' => 'crown'],
    ];

    /**
     * Trophies that count: one place on the shelf, with a number on it that
     * goes up. key => what it is; 'counts' is the number it watches (as for
     * TROPHIES) and 'every' is how often it is won again. "Lightning Kid" is
     * won at 5 lightning rounds with a 5 on it, again at 10 with a 10, and so
     * on; each new one takes the old one's place. In user_trophies it is one
     * row, whose trophy_key is the key and the number: "lightning_kid_35".
     * 'how' is what an unwon one says; 'unit' names what the number counts.
     * @var array<string,array{title:string,how:string,unit:string,counts:string,every:int,icon:string}>
     */
    public const COUNTED = [
        'lightning_kid' => ['title' => 'Lightning Kid', 'how' => 'Finish 5 lightning rounds', 'unit' => 'lightning rounds',
                            'counts' => 'lightning_rounds', 'every' => 5, 'icon' => 'bolt'],
        'level_climber' => ['title' => 'Level Climber', 'how' => 'Finish 5 levels of the Lightning Skills Game', 'unit' => 'levels finished',
                            'counts' => 'game_levels', 'every' => 5, 'icon' => 'star'],
    ];

    /** How many a trophy needs: its own number, or for "all of them" ('needs' => 0) the total among the counts. */
    private static function needsOf(array $trophy, array $counts): int {
        return max(1, (int)$trophy['needs'] ?: (int)($counts[$trophy['counts'] . '_of'] ?? 0));
    }

    /** Session key holding trophies won since the last page that showed them. */
    private const FLASH = 'new_trophies';

    private static function pdo(): PDO {
        return pdo();
    }

    // ---- lookups --------------------------------------------------------------

    /** The numbers trophies watch for one user: posted, solved, visited, and the lightning ones. @return array<string,int> */
    public static function countsFor(int $userId): array {
        $st = self::pdo()->prepare(
            'SELECT (SELECT COUNT(*) FROM puzzles WHERE user_id = ? AND is_published = 1) AS posted,
                    (SELECT COUNT(DISTINCT puzzle_id) FROM puzzle_answers WHERE user_id = ? AND is_correct = 1) AS solved,
                    (SELECT COUNT(DISTINCT a.puzzle_id) FROM puzzle_answers a JOIN puzzles p ON p.id = a.puzzle_id
                      WHERE a.user_id = ? AND a.is_correct = 1 AND p.user_id <> a.user_id) AS visited'
        );
        $st->execute([$userId, $userId, $userId]);
        $row = $st->fetch() ?: ['posted' => 0, 'solved' => 0, 'visited' => 0];
        return ['posted' => (int)$row['posted'], 'solved' => (int)$row['solved'], 'visited' => (int)$row['visited']]
             + LightningManagement::trophyCounts($userId) + LightningManagement::gameTrophyCounts($userId)
             + LightningManagement::algebraTrophyCounts($userId) + LightningManagement::puzzleGameTrophyCounts($userId);
    }

    /** Keys of the trophies a user has won, as key => awarded_at. */
    public static function wonBy(int $userId): array {
        $st = self::pdo()->prepare('SELECT trophy_key, awarded_at FROM user_trophies WHERE user_id = ?');
        $st->execute([$userId]);
        return array_column($st->fetchAll(), 'awarded_at', 'trophy_key');
    }

    /**
     * The number on each counting trophy a user holds: COUNTED key => number
     * (the highest, should two rows ever be there). None held = not in the array.
     * @param array $won from wonBy()
     * @return array<string,int>
     */
    private static function numbersHeld(array $won): array {
        $held = [];
        foreach (array_keys($won) as $key) {
            if (preg_match('/^(.+)_(\d+)$/', (string)$key, $m) === 1 && isset(self::COUNTED[$m[1]])) {
                $held[$m[1]] = max($held[$m[1]] ?? 0, (int)$m[2]);
            }
        }
        return $held;
    }

    /** How many trophies each of several users has won: user_id => count. */
    public static function countsWonByUsers(array $userIds): array {
        $userIds = array_values(array_unique(array_map('intval', $userIds)));
        if ($userIds === []) {
            return [];
        }
        $st = self::pdo()->prepare(
            'SELECT user_id, COUNT(*) AS n FROM user_trophies WHERE user_id IN (' . implode(',', array_fill(0, count($userIds), '?')) . ') GROUP BY user_id'
        );
        $st->execute($userIds);
        return array_map('intval', array_column($st->fetchAll(), 'n', 'user_id'));
    }

    /**
     * The whole shelf for one user, won or not, in TROPHIES order.
     * A counting trophy (COUNTED) is one row: 'number' is what is on it (0
     * for every other trophy, and for one not won yet), and 'progress' of
     * 'needs' is how far along the user is to the next number.
     * @return array<int,array{key:string,title:string,how:string,icon:string,won:bool,progress:int,needs:int,number:int}>
     */
    public static function shelfFor(int $userId): array {
        $won = self::wonBy($userId);
        $counts = self::countsFor($userId);
        $shelf = [];
        foreach (self::TROPHIES as $key => $t) {
            $shelf[] = [
                'key' => $key, 'title' => $t['title'], 'how' => $t['how'], 'icon' => $t['icon'],
                'won' => isset($won[$key]),
                'progress' => min($counts[$t['counts']] ?? 0, self::needsOf($t, $counts)),
                'needs' => self::needsOf($t, $counts),
                'number' => 0,
            ];
        }
        $held = self::numbersHeld($won);
        foreach (self::COUNTED as $key => $t) {
            $count = $counts[$t['counts']] ?? 0;
            $number = $held[$key] ?? 0;
            $shelf[] = [
                'key' => $key, 'title' => $t['title'], 'icon' => $t['icon'],
                'how' => $number > 0 ? $count . ' ' . $t['unit'] . ' so far' : $t['how'],
                'won' => $number > 0,
                'progress' => max(0, min($count - $number, $t['every'])),
                'needs' => $t['every'],
                'number' => $number,
            ];
        }
        return $shelf;
    }

    // ---- writes ---------------------------------------------------------------

    /**
     * Give $userId every trophy their counts have reached and they do not have
     * yet. Returns the newly won ones (as shelfFor() rows would describe them:
     * key, title, how, icon). Safe to call as often as you like.
     *
     * $ctx is whoever caused it (the owner publishing, an admin publishing for
     * them, the solver); it is only recorded in the activity log.
     */
    public static function award(?UserContext $ctx, int $userId): array {
        $counts = self::countsFor($userId);
        $won = self::wonBy($userId);
        $new = [];
        foreach (self::TROPHIES as $key => $t) {
            if (isset($won[$key]) || ($counts[$t['counts']] ?? 0) < self::needsOf($t, $counts)) {
                continue;
            }
            $st = self::pdo()->prepare('INSERT IGNORE INTO user_trophies (user_id, trophy_key) VALUES (?, ?)');
            $st->execute([$userId, $key]);
            if ($st->rowCount() === 1) {       // 0 = another request got there first
                $new[] = ['key' => $key, 'title' => $t['title'], 'how' => $t['how'], 'icon' => $t['icon'], 'number' => 0];
                try {
                    ActivityLog::log($ctx, 'trophy.award', ['user_id' => $userId, 'trophy' => $key]);
                } catch (\Throwable $e) {
                    // Best-effort logging; never disrupt the main flow.
                }
            }
        }
        // The counting ones: the number the count has reached, if it is higher
        // than the one held, takes its place. Someone far past several numbers
        // at once (rounds played before this trophy existed) gets only the top one.
        $held = self::numbersHeld($won);
        foreach (self::COUNTED as $key => $t) {
            $count = $counts[$t['counts']] ?? 0;
            $number = $count - $count % $t['every'];
            if ($number <= ($held[$key] ?? 0)) {
                continue;
            }
            $st = self::pdo()->prepare('INSERT IGNORE INTO user_trophies (user_id, trophy_key) VALUES (?, ?)');
            $st->execute([$userId, $key . '_' . $number]);
            if ($st->rowCount() !== 1) {
                continue;
            }
            foreach (array_keys($won) as $old) {
                if (preg_match('/^' . preg_quote($key, '/') . '_\d+$/', (string)$old) === 1) {
                    $st = self::pdo()->prepare('DELETE FROM user_trophies WHERE user_id = ? AND trophy_key = ?');
                    $st->execute([$userId, $old]);
                }
            }
            $new[] = ['key' => $key, 'title' => $t['title'], 'how' => $number . ' ' . $t['unit'] . '!', 'icon' => $t['icon'], 'number' => $number];
            try {
                ActivityLog::log($ctx, 'trophy.award', ['user_id' => $userId, 'trophy' => $key . '_' . $number]);
            } catch (\Throwable $e) {
                // Best-effort logging; never disrupt the main flow.
            }
        }
        return $new;
    }

    /**
     * Work everyone's trophies out again from what is true now: a trophy whose
     * count is no longer reached (because puzzles were deleted) is taken away,
     * and the ones still earned are kept with their original dates. Nothing is
     * celebrated. Admins only; used after a clean-up (admin/cleanup.php).
     * Returns how many trophies were taken away.
     */
    public static function recalculateAll(?UserContext $ctx): int {
        if (!$ctx || !$ctx->admin) {
            throw new RuntimeException('Admins only');
        }
        $removed = 0;
        $userIds = self::pdo()->query('SELECT DISTINCT user_id FROM user_trophies')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($userIds as $userId) {
            $counts = self::countsFor((int)$userId);
            foreach (array_keys(self::wonBy((int)$userId)) as $key) {
                $t = self::TROPHIES[$key] ?? null;
                if ($t !== null && (!empty($t['keep']) || ($counts[$t['counts']] ?? 0) >= self::needsOf($t, $counts))) {
                    continue;
                }
                // A counting trophy stays while the count still reaches its number.
                if (preg_match('/^(.+)_(\d+)$/', (string)$key, $m) === 1 && isset(self::COUNTED[$m[1]])
                    && ($counts[self::COUNTED[$m[1]]['counts']] ?? 0) >= (int)$m[2]) {
                    continue;
                }
                $st = self::pdo()->prepare('DELETE FROM user_trophies WHERE user_id = ? AND trophy_key = ?');
                $st->execute([(int)$userId, $key]);
                $removed++;
            }
        }
        try {
            ActivityLog::log($ctx, 'trophy.recalculate', ['removed' => $removed]);
        } catch (\Throwable $e) {
            // Best-effort logging; never disrupt the main flow.
        }
        return $removed;
    }

    /**
     * award(), and when the trophies went to the person at the keyboard,
     * remember them so the next page they see can celebrate (takeFlash()).
     */
    public static function awardAndRemember(?UserContext $ctx, int $userId): array {
        $new = self::award($ctx, $userId);
        if ($new !== [] && $ctx !== null && $ctx->id === $userId && session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION[self::FLASH] = array_merge($_SESSION[self::FLASH] ?? [], $new);
        }
        return $new;
    }

    /** The trophies waiting to be celebrated; each is handed out once. */
    public static function takeFlash(): array {
        if (session_status() !== PHP_SESSION_ACTIVE || empty($_SESSION[self::FLASH])) {
            return [];
        }
        $new = (array)$_SESSION[self::FLASH];
        unset($_SESSION[self::FLASH]);
        return $new;
    }
}
