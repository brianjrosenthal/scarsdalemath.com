<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/UserContext.php';
require_once __DIR__ . '/UserManagement.php';
require_once __DIR__ . '/ContentAccess.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/SiteUI.php';
require_once __DIR__ . '/PuzzleManagement.php';
require_once __DIR__ . '/PuzzleAnswerManagement.php';
require_once __DIR__ . '/TrophyManagement.php';
require_once __DIR__ . '/LeaderboardManagement.php';
require_once __DIR__ . '/TeamContestUI.php';

/**
 * Renders a person's pages from a resolved site (SiteResolver): their own
 * front page (a welcome and their games) and every game and board under it.
 * (A site used to be a child's own puzzle site, with puzzles written for it;
 * those pages are gone, and their addresses lead to the front page.) With no
 * site resolved it renders the main host's pages instead: the front page at
 * /, the shared game pages, a 404 anywhere else. Called by public_site.php
 * and index.php.
 *
 * Visibility: a person's pages need a signed-in user.
 */
final class SitePages {

    public static function render(array $resolved): void {
        $site = $resolved['site'];
        $basePath = (string)$resolved['base_path'];
        if ($site === null) {
            if ((string)$resolved['path'] === '') {
                // The front page: three buttons (Puzzles, the lightning game, lightning practice).
                SiteUI::frontPage();
            } elseif (trim((string)$resolved['path'], '/') === 'puzzles') {
                // "Puzzles": every public site. ('puzzles' is a reserved slug, so no site can be called that.)
                // There was a directory of everyone's puzzle sites here; they are gone.
                header('Location: /');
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
        ];

        switch ($route['page']) {
            case 'home':
                self::home($view);
                return;
            case 'my_puzzles':
            case 'archive':
            case 'about':
            case 'feed':
            case 'puzzle':
                // Each person used to have a site of puzzles here. What is left of it is their own front page.
                header('Location: ' . SiteResolver::homeUrl($basePath));
                return;
            case 'leaderboard':
            case 'puzzle_leaderboard':
            case 'team_leaderboard':
            case 'contest':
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
        }
    }

    private static function h($s): string {
        return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** Pages that are the same inside every site and on the main host (SiteResolver::parseSitePath names). */
    private const SHARED_PAGES = [
        'leaderboard', 'puzzle_leaderboard', 'team_leaderboard', 'contest',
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
                return ['title' => 'Team Contests', 'path' => '/leaderboard/teams/', 'html' => TeamContestUI::boardHtml($basePath, $me, (int)($_GET['contest'] ?? 0))];
            case 'contest':
                return ['title' => 'Team competition', 'path' => '/contest/', 'html' => TeamContestUI::pageHtml($basePath, $me)];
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

    /**
     * A person's front page. To them: a welcome, their games and what they have done (SiteUI::welcomeHtml()).
     * To a teacher of their class, their parent and an admin: the same, about them. Anyone else has nothing to
     * see here and is sent to the front page.
     */
    private static function home(array $view): void {
        $ownerId = (int)($view['owner']['id'] ?? 0);
        if ($view['owner'] === null || !ClassManagement::canSeeWorkOf(UserContext::getLoggedInUserContext(), $ownerId)) {
            header('Location: /');
            return;
        }
        $mine = $ownerId === (int)(current_user()['id'] ?? -1);
        self::open($view, $mine ? '' : (string)$view['owner']['first_name'], '/', []);
        echo SiteUI::welcomeHtml($view['owner'], $view['base']);
        echo SiteUI::trophyShelfHtml(TrophyManagement::shelfFor($ownerId), $mine ? 'My trophies' : $view['owner']['first_name'] . "'s trophies");
        self::close($view);
    }
}
