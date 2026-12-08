<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/UserManagement.php';
require_once __DIR__ . '/ContentAccess.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/SiteUI.php';
require_once __DIR__ . '/PuzzleManagement.php';
require_once __DIR__ . '/PuzzleGenerationManagement.php';
require_once __DIR__ . '/PuzzleAnswerManagement.php';
require_once __DIR__ . '/TrophyManagement.php';
require_once __DIR__ . '/LeaderboardManagement.php';
require_once __DIR__ . '/TeamManagement.php';

/**
 * Renders the public pages of a child's site from a resolved site
 * (SiteResolver): the homepage with the newest puzzle, the list of all
 * puzzles by topic, one puzzle, the About page and the RSS feed. With no site
 * resolved it renders the main host's pages instead: the directory of sites
 * at /, a 404 anywhere else. Called by public_site.php and index.php.
 *
 * Visibility: a site's pages (the feed included) need a signed-in user, any
 * user. Drafts are shown only to the owner (or an admin), with a Draft badge,
 * plus an owner bar whose actions are specific
 * to the page being viewed.
 */
final class SitePages {

    /** How many earlier puzzles the homepage lists under the newest one. */
    private const HOME_EARLIER_COUNT = 6;

    public static function render(array $resolved): void {
        $site = $resolved['site'];
        $basePath = (string)$resolved['base_path'];
        if ($site === null) {
            if ((string)$resolved['path'] === '') {
                // The front page: three buttons (Puzzles, the lightning game, lightning practice).
                SiteUI::frontPage();
            } elseif (trim((string)$resolved['path'], '/') === 'puzzles') {
                // "Puzzles": every public site. ('puzzles' is a reserved slug, so no site can be called that.)
                SiteUI::directoryPage(SiteManagement::listPublicSitesForDirectory());
            } elseif (in_array(SiteResolver::parseSitePath((string)$resolved['path'])['page'] ?? '', self::SHARED_PAGES, true)) {
                // The same boards and lightning pages as on every site; like the sites, for signed-in people only,
                // except the Lightning Skills Game, Algebra and the Puzzle Game, which a guest may play (every level open, no time saved).
                $sharedPage = SiteResolver::parseSitePath((string)$resolved['path'])['page'];
                if (!current_user() && $sharedPage === 'lightning') {
                    // Practice needs an account; signed out, /lightning/ goes to the game instead of the login form.
                    header('Location: ' . SiteResolver::lightningGameUrl(''));
                    return;
                }
                if (!current_user() && !in_array($sharedPage, ['lightning_game', 'algebra', 'algebra_learn', 'algebra2', 'algebra2_learn', 'lightning1', 'lightning1_learn', 'lightning2', 'lightning2_learn', 'lightning3', 'lightning3_learn', 'puzzle_game', 'puzzle_game_learn'], true)) {
                    header('Location: /login.php?next=' . urlencode((string)($_SERVER['REQUEST_URI'] ?? '/' . trim((string)$resolved['path'], '/') . '/')));
                    return;
                }
                $shared = self::sharedPage(SiteResolver::parseSitePath((string)$resolved['path'])['page'], '');
                SiteUI::leaderboardPage($shared['html'], $shared['title'], $shared['header'] ?? '');
            } else {
                SiteUI::notFoundPage(null, '', 'There is no page here.');
            }
            return;
        }

        // A site lives on its class's own address ({class code}.<main host>/{name}/). Asked for on the main host
        // (an old link, or one that went through the main host), it is sent there.
        $classHost = empty($resolved['is_custom_domain']) ? SiteResolver::classHostOf($site) : '';
        if ($classHost !== '' && $classHost !== request_host()) {
            $query = (string)parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_QUERY);
            $path = trim((string)$resolved['path'], '/');
            header('Location: https://' . $classHost . '/' . $site['slug'] . '/' . ($path !== '' ? $path . '/' : '') . ($query !== '' ? '?' . $query : ''));
            return;
        }

        // A child's site is only for people with an account: everyone else is
        // sent to sign in (and then lands back on the page they asked for: login_eval.php). (The
        // directory on the main host stays open.) current_user() may sign the
        // visitor in from the remember cookie.
        if (!current_user()) {
            header('Location: /login.php?next=' . urlencode((string)($_SERVER['REQUEST_URI'] ?? '/')));
            return;
        }
        // Whichever way they came in (a remembered sign-in skips the login
        // form), nobody looks around before they have chosen their picture.
        if ((string)(current_user()['avatar'] ?? '') === '') {
            header('Location: /profile/look.php?welcome=1');
            return;
        }
        $ctx = UserContext::getLoggedInUserContext();
        $canEdit = ContentAccess::canEdit($ctx, (int)$site['user_id']);

        if (empty($site['is_public']) && !$canEdit) {
            SiteUI::notFoundPage(null, '', 'This site is not public yet.');
            return;
        }

        $route = SiteResolver::parseSitePath((string)$resolved['path']);
        if ($route === null) {
            SiteUI::notFoundPage($site, $basePath, 'That page does not exist.');
            return;
        }

        $view = [
            'site' => $site,
            'base' => $basePath,
            'can_edit' => $canEdit,
            'owner' => UserManagement::findById((int)$site['user_id']),
            // A custom domain is the child's own place: no link back to the directory.
            'directory_url' => empty($resolved['is_custom_domain']) ? SiteResolver::directoryUrl() : null,
            'canonical' => rtrim(SiteResolver::canonicalHomeUrl($site), '/'),
            // Which puzzles the signed-in reader has already solved: id => true.
            'solved' => PuzzleAnswerManagement::solvedPuzzleIds($ctx->id),
        ];

        switch ($route['page']) {
            case 'home':
                self::home($view);
                return;
            case 'my_puzzles':
                self::home($view, true);
                return;
            case 'archive':
                self::archive($view);
                return;
            case 'about':
                self::about($view);
                return;
            case 'feed':
                self::feed($view);
                return;
            case 'leaderboard':
            case 'puzzle_leaderboard':
            case 'team_leaderboard':
            case 'lightning':
            case 'lightning_game':
            case 'lightning_levels':
            case 'lightning_leaderboard':
            case 'lightning_history':
            case 'lightning_learn':
            case 'lightning_worksheet':
            case 'lightning_trophies':
            case 'algebra':
            case 'algebra_learn':
            case 'algebra_levels':
            case 'algebra_worksheet':
            case 'algebra2':
            case 'algebra2_learn':
            case 'algebra2_levels':
            case 'algebra2_worksheet':
            case 'lightning1':
            case 'lightning2':
            case 'lightning3':
            case 'lightning1_learn':
            case 'lightning2_learn':
            case 'lightning3_learn':
            case 'lightning1_levels':
            case 'lightning2_levels':
            case 'lightning3_levels':
            case 'lightning1_worksheet':
            case 'lightning2_worksheet':
            case 'lightning3_worksheet':
            case 'puzzle_game':
            case 'puzzle_game_levels':
            case 'puzzle_game_learn':
                $shared = self::sharedPage($route['page'], $basePath);
                self::open($view, $shared['title'], $shared['path'], [], $shared['header'] ?? '');
                echo $shared['html'];
                self::close($view);
                return;
            case 'puzzle':
                $puzzle = PuzzleManagement::findBySlug((int)$site['user_id'], (string)$route['slug']);
                if ($puzzle === null || (!$canEdit && empty($puzzle['is_published']))) {
                    SiteUI::notFoundPage($site, $basePath, 'That puzzle does not exist.');
                    return;
                }
                self::puzzle($view, $puzzle);
                return;
        }
    }

    private static function h($s): string {
        return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** Pages that are the same inside every site and on the main host (SiteResolver::parseSitePath names). */
    private const SHARED_PAGES = [
        'leaderboard', 'puzzle_leaderboard', 'team_leaderboard',
        'lightning', 'lightning_game', 'lightning_levels', 'lightning_leaderboard', 'lightning_history', 'lightning_learn', 'lightning_worksheet', 'lightning_trophies',
        'algebra', 'algebra_learn', 'algebra_levels', 'algebra_worksheet',
        'algebra2', 'algebra2_learn', 'algebra2_levels', 'algebra2_worksheet',
        'lightning1', 'lightning1_learn', 'lightning1_levels', 'lightning1_worksheet',
        'lightning2', 'lightning2_learn', 'lightning2_levels', 'lightning2_worksheet',
        'lightning3', 'lightning3_learn', 'lightning3_levels', 'lightning3_worksheet',
        'puzzle_game', 'puzzle_game_levels', 'puzzle_game_learn',
    ];

    /**
     * One of the SHARED_PAGES for the signed-in viewer, to be put inside
     * whichever chrome it is being shown in.
     * @return array{title:string,path:string,html:string,header?:string} path = its address within a site;
     *         header = something to show in the page's header, above its line
     */
    private static function sharedPage(string $page, string $basePath): array {
        $me = (int)(current_user()['id'] ?? 0);
        switch ($page) {
            case 'puzzle_leaderboard':
                return ['title' => 'Puzzle leaderboard', 'path' => '/leaderboard/puzzles/', 'html' => SiteUI::leaderboardHtml(LeaderboardManagement::standings(), $basePath)];
            case 'team_leaderboard':
                return ['title' => 'Team leaderboard', 'path' => '/leaderboard/teams/', 'html' => self::teamBoardHtml($basePath)];
            case 'lightning':
                return ['title' => 'Lightning Skills Practice', 'path' => '/lightning/',
                        'html' => LightningUI::playHtml($basePath, LightningSkills::chosen($_GET['skills'] ?? ''), $me)];
            case 'lightning_game':
                return ['title' => 'Lightning Skills Game', 'path' => '/lightning/game/',
                        'html' => LightningUI::gameHtml($basePath, $me, (int)($_GET['level'] ?? 0)),
                        // The player's trophies, in the header above its line (nothing for a guest).
                        'header' => $me > 0 ? SiteUI::trophyStripHtml(TrophyManagement::shelfFor($me), SiteResolver::lightningTrophiesUrl($basePath)) : ''];
            case 'lightning_trophies':
                return ['title' => 'My trophies', 'path' => '/lightning/trophies/',
                        'html' => LightningUI::trophiesHtml($basePath, $me)];
            case 'lightning_levels':
                return ['title' => 'Lightning Levels', 'path' => '/lightning/levels/',
                        'html' => LightningUI::levelsBoardHtml($basePath, $me, SiteUI::leaderboardTabsHtml($basePath, 'levels'), (int)($_GET['level'] ?? 0))];
            case 'lightning_leaderboard':
                return ['title' => 'Lightning leaderboard', 'path' => '/lightning/leaderboard/',
                        'html' => LightningUI::leaderboardHtml($basePath, $me, SiteUI::leaderboardTabsHtml($basePath, 'lightning'))];
            case 'lightning_history':
                $who = (int)($_GET['who'] ?? 0);
                $person = $who > 0 && $who !== $me ? UserManagement::findById($who) : null;
                return ['title' => 'Lightning history', 'path' => '/lightning/history/',
                        'html' => LightningUI::historyHtml($basePath, $person ?? (array)current_user(), $me)];
            case 'lightning_learn':
                return ['title' => 'Learn a lightning trick', 'path' => '/lightning/learn/',
                        'html' => LightningUI::learnHtml($basePath, is_string($_GET['skill'] ?? null) ? $_GET['skill'] : '', $me)];
            case 'lightning_worksheet':
                return ['title' => 'Lightning worksheet', 'path' => '/lightning/worksheet/',
                        'html' => LightningUI::worksheetFormHtml($basePath, is_string($_GET['skill'] ?? null) ? $_GET['skill'] : '')];
            case 'algebra':
            case 'algebra2':
            case 'lightning1':
            case 'lightning2':
            case 'lightning3':
                return ['title' => AlgebraCourses::name($page), 'path' => '/' . $page . '/',
                        'html' => AlgebraUI::gameHtml($basePath, $me, (int)($_GET['level'] ?? 0), $page),
                        'header' => $me > 0 ? SiteUI::trophyStripHtml(TrophyManagement::shelfFor($me), SiteResolver::lightningTrophiesUrl($basePath)) : ''];
            case 'algebra_learn':
            case 'algebra2_learn':
            case 'lightning1_learn':
            case 'lightning2_learn':
            case 'lightning3_learn':
                $course = substr($page, 0, -strlen('_learn'));
                return ['title' => 'Learn ' . AlgebraCourses::name($course), 'path' => '/' . $course . '/learn/',
                        'html' => AlgebraUI::learnHtml($basePath, is_string($_GET['skill'] ?? null) ? $_GET['skill'] : '', $me, $course)];
            case 'puzzle_game':
                return ['title' => 'Puzzle Game', 'path' => '/puzzle-game/',
                        'html' => PuzzleGameUI::gameHtml($basePath, $me, (int)($_GET['level'] ?? 0), is_string($_GET['set'] ?? null) ? $_GET['set'] : ''),
                        'header' => $me > 0 ? SiteUI::trophyStripHtml(TrophyManagement::shelfFor($me), SiteResolver::lightningTrophiesUrl($basePath)) : ''];
            case 'puzzle_game_levels':
                return ['title' => 'Puzzle Levels', 'path' => '/puzzle-game/levels/',
                        'html' => PuzzleGameUI::boardHtml($basePath, $me, SiteUI::leaderboardTabsHtml($basePath, 'puzzle_game'), (int)($_GET['level'] ?? 0), is_string($_GET['set'] ?? null) ? $_GET['set'] : '')];
            case 'puzzle_game_learn':
                return ['title' => 'Learn a puzzle skill', 'path' => '/puzzle-game/learn/',
                        'html' => PuzzleGameUI::learnHtml($basePath, is_string($_GET['skill'] ?? null) ? $_GET['skill'] : '', $me)];
            case 'algebra_worksheet':
            case 'algebra2_worksheet':
            case 'lightning1_worksheet':
            case 'lightning2_worksheet':
            case 'lightning3_worksheet':
                $course = substr($page, 0, -strlen('_worksheet'));
                return ['title' => AlgebraCourses::name($course) . ' worksheet', 'path' => '/' . $course . '/worksheet/',
                        'html' => AlgebraUI::worksheetFormHtml($basePath, is_string($_GET['skill'] ?? null) ? $_GET['skill'] : '', $course)];
            case 'algebra_levels':
            case 'algebra2_levels':
            case 'lightning1_levels':
            case 'lightning2_levels':
            case 'lightning3_levels':
                $course = substr($page, 0, -strlen('_levels'));
                return ['title' => AlgebraCourses::name($course) . ' Levels', 'path' => '/' . $course . '/levels/',
                        'html' => AlgebraUI::boardHtml($basePath, $me, SiteUI::leaderboardTabsHtml($basePath, $course), (int)($_GET['level'] ?? 0), $course)];
            default:
                // 'leaderboard': the first of the boards (SiteUI::leaderboardTabsHtml), which is Lightning Levels:
                // for a first grader, those of First Grade Lightning.
                if (SiteUI::lightningCourseFor(current_user()) !== null) {
                    $course = (string)SiteUI::lightningCourseFor(current_user());
                    return ['title' => 'Leaderboard', 'path' => '/leaderboard/',
                            'html' => AlgebraUI::boardHtml($basePath, $me, SiteUI::leaderboardTabsHtml($basePath, $course), (int)($_GET['level'] ?? 0), $course)];
                }
                return ['title' => 'Leaderboard', 'path' => '/leaderboard/',
                        'html' => LightningUI::levelsBoardHtml($basePath, $me, SiteUI::leaderboardTabsHtml($basePath, 'levels'), (int)($_GET['level'] ?? 0))];
        }
    }

    private static function open(array $view, string $title, string $pathInSite, array $ownerActions, string $headerExtraHtml = ''): void {
        SiteUI::headerHtml($view['site'], $view['base'], $view['can_edit'], $title, $view['canonical'] . $pathInSite, $ownerActions, $headerExtraHtml);
    }

    private static function close(array $view): void {
        SiteUI::footerHtml($view['site'], $view['base'], $view['owner'], $view['can_edit'], $view['directory_url']);
    }

    /** The team board, or a plain note when there are no teams (or no teams tables) yet. */
    private static function teamBoardHtml(string $basePath): string {
        return SiteUI::teamLeaderboardHtml(TeamManagement::hasTeams() ? TeamManagement::standings() : [], $basePath);
    }

    /** What the "Your answer" box needs for one puzzle, or null when it has no answer to check. */
    private static function answering(array $view, array $puzzle): ?array {
        if (!PuzzleAnswerManagement::canBeAnswered($puzzle)) {
            return null;
        }
        $solved = isset($view['solved'][(int)$puzzle['id']]);
        return [
            'solved' => $solved,
            'can_edit' => $view['can_edit'],
            'solvers' => PuzzleAnswerManagement::solverCount((int)$puzzle['id']),
            // Other people's explanations would give the answer away, so only
            // someone who has solved it (or owns it) gets to read them.
            'explanations' => $solved || $view['can_edit'] ? PuzzleAnswerManagement::explanationsFor((int)$puzzle['id']) : null,
        ];
    }

    /**
     * What a site with no published puzzle says. Nothing is being written
     * behind the scenes, so it does not pretend one is coming: the owner is
     * shown how to make the first one, everyone else that there are none yet.
     */
    private static function noPuzzlesYetHtml(array $view, string $here): string {
        $userId = (int)$view['site']['user_id'];
        $mine = $userId === (int)(current_user()['id'] ?? -1);
        if (!$view['can_edit']) {
            return '<p class="empty">No puzzles here yet. Come back soon.</p>';
        }
        $html = '<p>' . ($mine ? 'You have not posted a puzzle yet.' : 'There are no puzzles on this site yet.') . ' Get your first one:</p><p class="first-puzzle-actions">';
        if (PuzzleGenerationManagement::isEnabled()) {
            $html .= '<a class="big-button" href="/manage/?user_id=' . $userId . '#write-me-a-puzzle">✦ Write me a puzzle</a>';
        }
        $html .= '</p>';
        return $html;
    }

    // ---- pages ------------------------------------------------------------

    /** The newest published puzzle in full, then links to the ones before it. */
    /**
     * A site's front page. To its owner: a welcome, their games and what they have done (SiteUI::welcomeHtml()).
     * To anyone else, and to everyone at /my_puzzles/ ($puzzles true): the site's puzzles.
     */
    private static function home(array $view, bool $puzzles = false): void {
        $site = $view['site'];
        $here = $puzzles ? SiteResolver::myPuzzlesUrl($view['base']) : SiteResolver::homeUrl($view['base']);
        // "Write me a puzzle" is on My Puzzles (Manage), and offered after a right answer; "Site settings" is in the footer.
        self::open($view, $puzzles ? 'Puzzles' : '', $puzzles ? '/my_puzzles/' : '/', []);

        // Your own front page welcomes you and leads to your games; your puzzles are at /my_puzzles/.
        // Anyone else who comes here sees the site's puzzles, as before.
        if (!$puzzles && (int)($view['owner']['id'] ?? 0) === (int)(current_user()['id'] ?? -1)) {
            echo SiteUI::welcomeHtml((array)current_user(), $view['base']);
            echo SiteUI::trophyShelfHtml(TrophyManagement::shelfFor((int)$site['user_id']), 'My trophies');
            self::close($view);
            return;
        }

        $all = PuzzleManagement::listForUser((int)$site['user_id'], $view['can_edit']);
        $drafts = array_values(array_filter($all, static fn(array $p): bool => empty($p['is_published'])));
        $published = array_values(array_filter($all, static fn(array $p): bool => !empty($p['is_published'])));

        if ($published === []) {
            echo '<h1>' . self::h($site['title']) . '</h1>';
            if (trim((string)$site['tagline']) !== '') {
                echo '<p class="tagline">' . self::h($site['tagline']) . '</p>';
            }
            echo self::noPuzzlesYetHtml($view, $here);
        } else {
            echo SiteUI::puzzleArticleHtml($published[0], self::answering($view, $published[0]));
        }

        echo '<section class="archive">';
        if ($drafts !== []) {
            echo '<h2>Your drafts</h2>' . SiteUI::puzzleListHtml($drafts, $view['base'], $view['solved']);
        }
        $earlier = array_slice($published, 1, self::HOME_EARLIER_COUNT);
        if ($earlier !== []) {
            echo '<h2>Earlier puzzles</h2>' . SiteUI::puzzleListHtml($earlier, $view['base'], $view['solved']);
        }
        if ($published !== []) {
            echo '<a href="' . self::h(SiteResolver::archiveUrl($view['base'])) . '">All puzzles</a>';
        }
        echo '</section>';

        $ownerName = trim((string)($view['owner']['first_name'] ?? ''));
        $mine = (int)($view['owner']['id'] ?? 0) === (int)(current_user()['id'] ?? -1);
        echo SiteUI::trophyShelfHtml(TrophyManagement::shelfFor((int)$site['user_id']),
            $mine ? 'My trophies' : ($ownerName !== '' ? $ownerName . "'s trophies" : 'Trophies'));

        self::close($view);
    }

    /** Every puzzle, grouped by topic. */
    private static function archive(array $view): void {
        $here = SiteResolver::archiveUrl($view['base']);
        self::open($view, 'All puzzles', '/puzzles/', []);

        echo '<h1>All puzzles</h1>';
        $all = PuzzleManagement::listForUser((int)$view['site']['user_id'], $view['can_edit']);
        if ($all === []) {
            echo self::noPuzzlesYetHtml($view, $here);
            self::close($view);
            return;
        }

        // ?level=easy|medium|hard shows only that level; anything else shows all.
        $levels = array_map('strtolower', PuzzleManagement::DIFFICULTY_LABELS);      // 1 => 'easy', ...
        $wanted = array_search(strtolower(trim((string)($_GET['level'] ?? ''))), $levels, true);
        $counts = array_count_values(array_map(static fn(array $p): int => (int)$p['difficulty'], $all));
        echo '<nav class="lb-tabs level-filter" aria-label="Show puzzles by level">'
           . '<a href="' . self::h($here) . '"' . ($wanted === false ? ' aria-current="page"' : '') . '>All <span>' . count($all) . '</span></a>';
        foreach (PuzzleManagement::DIFFICULTY_LABELS as $stars => $label) {
            echo '<a href="' . self::h($here . '?level=' . $levels[$stars]) . '"' . ($wanted === $stars ? ' aria-current="page"' : '') . '>'
               . self::h($label) . ' <span>' . (int)($counts[$stars] ?? 0) . '</span></a>';
        }
        echo '</nav>';

        $puzzles = $wanted === false ? $all : array_values(array_filter($all, static fn(array $p): bool => (int)$p['difficulty'] === $wanted));
        if ($puzzles === []) {
            echo '<p class="empty">No ' . self::h($levels[$wanted]) . ' puzzles here yet.</p>';
        }
        foreach (PuzzleManagement::groupByTopic($puzzles) as $topic => $group) {
            echo '<section><h2 class="topic-heading">' . self::h($topic === '' ? 'More puzzles' : $topic) . '</h2>'
               . SiteUI::puzzleListHtml($group, $view['base'], $view['solved']) . '</section>';
        }

        self::close($view);
    }

    private static function puzzle(array $view, array $puzzle): void {
        $id = (int)$puzzle['id'];
        $here = SiteResolver::puzzleUrl($view['base'], (string)$puzzle['slug']);
        $published = !empty($puzzle['is_published']);
        // The owner can take a puzzle down or delete it; only an admin can rewrite it.
        $actions = $view['can_edit'] ? array_merge(
            PuzzleManagement::canRewrite(UserContext::getLoggedInUserContext())
                ? [['label' => 'Edit', 'url' => '/manage/puzzle_edit.php?id=' . $id . '&next=' . urlencode($here)]] : [], [
            ['label' => $published ? 'Unpublish' : 'Publish', 'method' => 'post', 'url' => '/manage/puzzle_publish_eval.php',
             'fields' => ['id' => $id, 'publish' => $published ? 0 : 1, 'next' => $here]],
            ['label' => 'Delete', 'method' => 'post', 'url' => '/manage/puzzle_delete_eval.php', 'danger' => true,
             'fields' => ['id' => $id, 'next' => SiteResolver::homeUrl($view['base'])],
             'confirm' => 'Delete the puzzle "' . $puzzle['title'] . '"? This cannot be undone.'],
        ]) : [];
        self::open($view, (string)$puzzle['title'], '/puzzles/' . rawurlencode((string)$puzzle['slug']) . '/', $actions);

        echo SiteUI::puzzleArticleHtml($puzzle, self::answering($view, $puzzle));
        if (!empty($puzzle['is_published'])) {
            echo SiteUI::anotherLikeThisHtml($puzzle);
        }
        // Visitors move between published puzzles only; a draft has no neighbours.
        $neighbors = $published ? PuzzleManagement::neighbors($puzzle, false) : ['older' => null, 'newer' => null];
        echo SiteUI::olderNewerHtml($neighbors['older'], $neighbors['newer'], $view['base']);

        self::close($view);
    }

    private static function about(array $view): void {
        $site = $view['site'];
        $here = SiteResolver::aboutUrl($view['base']);
        $actions = $view['can_edit'] ? [
            ['label' => 'Edit this page', 'url' => '/manage/site_settings.php?site_id=' . (int)$site['id'] . '&next=' . urlencode($here) . '#md_about_markdown'],
        ] : [];
        self::open($view, 'About', '/about/', $actions);

        echo '<h1>About ' . self::h($site['title']) . '</h1>';
        if (trim((string)$site['tagline']) !== '') {
            echo '<p class="tagline">' . self::h($site['tagline']) . '</p>';
        }
        $about = SiteUI::proseHtml((string)$site['about_markdown']);
        echo $about !== '' ? $about : '<p class="empty">Nothing here yet.</p>';
        echo '<h2>How the stars work</h2><p>';
        foreach (PuzzleManagement::DIFFICULTY_LABELS as $stars => $label) {
            echo SiteUI::starsHtml($stars) . ' ' . self::h($label) . '<br>';
        }
        echo '</p>';

        self::close($view);
    }

    /** RSS 2.0 of the published puzzles, with absolute links at the canonical address. */
    private static function feed(array $view): void {
        $site = $view['site'];
        $x = static fn($s): string => htmlspecialchars((string)$s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $owner = trim((string)($view['owner']['first_name'] ?? ''));
        $description = trim((string)$site['tagline']) !== '' ? (string)$site['tagline'] : 'Math puzzles' . ($owner !== '' ? ' by ' . $owner : '');

        header('Content-Type: application/rss+xml; charset=UTF-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<rss version="2.0"><channel><title>' . $x($site['title']) . '</title><description>' . $x($description) . '</description>'
           . '<link>' . $x($view['canonical'] . '/') . '</link>';
        foreach (PuzzleManagement::listForUser((int)$site['user_id'], false) as $p) {
            $url = $view['canonical'] . SiteResolver::puzzleUrl('', (string)$p['slug']);
            echo '<item><title>' . $x($p['title']) . '</title><description>' . $x(SiteUI::teaserOf($p)) . '</description>'
               . '<link>' . $x($url) . '</link><guid>' . $x($url) . '</guid>'
               . '<pubDate>' . $x(date(DATE_RSS, strtotime((string)$p['published_at']))) . '</pubDate></item>';
        }
        echo '</channel></rss>';
    }
}
