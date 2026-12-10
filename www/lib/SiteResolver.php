<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/SiteManagement.php';
require_once __DIR__ . '/Slugger.php';

/**
 * Decides which child's public site a request is for, and builds that site's
 * public URLs. Two ways in:
 *
 *   - path form    : scarsdalemath.com/eve/...        (the main host)
 *   - custom domain: puzzles.example.org/...          (sites.domain)
 *
 * A hostname that is a site's custom domain serves that site at /. Every
 * other hostname (the main host, localhost, a name nobody has claimed)
 * behaves as the main host: the first path segment names the site, and an
 * empty path is the front page.
 *
 * Sites were once also served at {slug}.<main host>. They are not any more:
 * a request on such a hostname is redirected to the main host
 * (retiredSubdomainUrl(), from Application::init()), and no link points at one.
 *
 * The result is a "resolved site" array used by every public page:
 *   ['site' => row|null, 'base_path' => '' | '/{slug}', 'is_custom_domain' => bool, 'path' => string]
 * where is_custom_domain means "this site is served at / on the request's
 * hostname", and 'path' is what is left of the request path inside the site
 * ("puzzles/the-ribbon-loop").
 *
 * The request's hostname comes from request_host() (config.php), which honours
 * the X-Forwarded-Host set by the Cloudflare Worker when its secret matches
 * (the Worker is how the site's other names, MAIN_HOST_ALIASES, reach the server).
 *
 * resolve() takes the lookups as callables so the routing rules are unit
 * testable without a database.
 */
final class SiteResolver {

    /** The main host for this request: MAIN_HOST, or the one of MAIN_HOST_ALIASES the visitor is on (main_host() in config.php). */
    public static function mainHost(): string {
        return function_exists('main_host') ? main_host() : (defined('MAIN_HOST') ? strtolower(trim((string)MAIN_HOST)) : '');
    }

    /** True when {slug}.$mainHost can exist at all: a real main host is configured. */
    private static function mainHostSupportsSubdomains(string $mainHost): bool {
        return $mainHost !== '' && $mainHost !== 'localhost' && $mainHost !== '127.0.0.1';
    }

    /** "Puzzles.Example.org:8080" -> "puzzles.example.org" */
    public static function normalizeHost(string $host): string {
        $h = strtolower(trim($host));
        return explode(':', $h, 2)[0];
    }

    /**
     * (Subdomains are not served any more: see retiredSubdomainUrl(). This is still what recognises one.)
     * The slug a hostname of the form {slug}.{mainHost} names, or null when the
     * host is anything else (the main host itself, www., a deeper label, an
     * unrelated domain, or a label that is not a valid slug).
     */
    public static function subdomainSlug(string $host, string $mainHost): ?string {
        $h = self::normalizeHost($host);
        $main = strtolower(trim($mainHost));
        if (!self::mainHostSupportsSubdomains($main)) {
            return null;
        }
        $suffix = '.' . $main;
        if (strlen($h) <= strlen($suffix) || substr($h, -strlen($suffix)) !== $suffix) {
            return null;
        }
        $label = substr($h, 0, -strlen($suffix));
        if ($label === 'www' || strpos($label, '.') !== false || !Slugger::isValid($label)) {
            return null;
        }
        return $label;
    }

    /**
     * Sites used to be served at {slug}.{mainHost} as well as at
     * {mainHost}/{slug}/. They no longer are: a request that still arrives on
     * such a hostname is sent to the same page on the main host
     * (Application::init() does the redirect), so old links and bookmarks
     * keep working. Returns the address to go to, or null for any other host.
     *
     * @param ?string $sitePath   the path the site router was given (public_site.php's ?path=): it was a
     *                            page of that child's site, so it goes under /{slug}/. Null for any other
     *                            script (login.php, /manage/...), which keeps its own address.
     * @param string  $requestUri the path and query asked for, used when $sitePath is null
     */
    public static function retiredSubdomainUrl(string $host, string $mainHost, ?string $sitePath, string $requestUri): ?string {
        $slug = self::subdomainSlug($host, $mainHost);
        if ($slug === null) {
            return null;
        }
        $main = 'https://' . strtolower(trim($mainHost));
        if ($sitePath === null) {
            return $main . '/' . ltrim($requestUri, '/');
        }
        $sitePath = trim($sitePath, '/');
        $query = (string)parse_url($requestUri, PHP_URL_QUERY);
        return $main . '/' . $slug . '/' . ($sitePath !== '' ? $sitePath . '/' : '') . ($query !== '' ? '?' . $query : '');
    }

    /**
     * @param string $path the request path below the web root ("eve/puzzles/x/")
     * @param callable(string):?array $findBySlug
     * @param callable(string):?array $findByDomain
     * @param ?string $mainHost defaults to MAIN_HOST; tests pass it explicitly
     * @return array{site:?array,base_path:string,is_custom_domain:bool,path:string}
     */
    public static function resolve(string $host, string $path, callable $findBySlug, callable $findByDomain, ?string $mainHost = null): array {
        $path = trim($path, '/');
        $main = strtolower(trim($mainHost ?? self::mainHost()));
        $h = self::normalizeHost($host);

        // A site's own custom domain serves it at /. ({slug}.<main host> is not such a domain:
        // those hostnames are no longer served, and are read like the main host, by path.)
        if ($h !== '' && $h !== $main && $h !== 'www.' . $main && self::subdomainSlug($h, $main) === null) {
            // A host's "Add WWW" option can serve the site as www.<domain>;
            // treat that as the same site.
            $site = $findByDomain($h);
            if ($site === null && strpos($h, 'www.') === 0) {
                $site = $findByDomain(substr($h, 4));
            }
            if ($site !== null) {
                return ['site' => $site, 'base_path' => '', 'is_custom_domain' => true, 'path' => $path];
            }
        }

        $segments = explode('/', $path, 2);
        $slug = strtolower($segments[0]);
        $site = Slugger::isValid($slug) ? $findBySlug($slug) : null;
        if ($site === null) {
            return ['site' => null, 'base_path' => '', 'is_custom_domain' => false, 'path' => $path];
        }
        return ['site' => $site, 'base_path' => '/' . $site['slug'], 'is_custom_domain' => false, 'path' => trim($segments[1] ?? '', '/')];
    }

    /** Resolve from the live request: the hostname and ?path= (set by the rewrite). */
    public static function resolveFromRequest(): array {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        // On a class's own address a name means the site of that name in that class.
        require_once __DIR__ . '/ClassManagement.php';
        $hostClass = ClassManagement::ofRequestHost();
        $cached = self::resolve(
            request_host(),
            (string)($_GET['path'] ?? ''),
            static fn(string $slug): ?array => SiteManagement::findBySlug($slug, $hostClass !== null ? (int)$hostClass['id'] : null),
            [SiteManagement::class, 'findByDomain']
        );
        return $cached;
    }

    /** True when the current request's host is the site's own custom domain. */
    public static function requestIsOnDomainOf(array $site): bool {
        $h = request_host();
        $domain = (string)($site['domain'] ?? '');
        return $domain !== '' && ($h === $domain || $h === 'www.' . $domain);
    }

    /**
     * Prefix for a site's URLs as seen from the current request:
     *   - '' on the site's own custom domain;
     *   - 'https://{class code}.MAIN_HOST/{slug}' when the site's class has an
     *     address of its own (ClassManagement::hostOfUser) and this request is
     *     not on it: that is where the site lives, and where its name is unique;
     *   - otherwise '/{slug}', made absolute on some other site's custom
     *     domain, where '/{slug}' would be read as a page of that other site.
     */
    public static function basePathFor(array $site): string {
        if (self::requestIsOnDomainOf($site)) {
            return '';
        }
        $main = self::mainHost();
        $classHost = self::classHostOf($site);
        if ($classHost !== '' && $classHost !== request_host()) {
            return 'https://' . $classHost . '/' . $site['slug'];
        }
        if (PHP_SAPI !== 'cli' && $main !== '' && self::resolveFromRequest()['is_custom_domain']) {
            return 'https://' . $main . '/' . $site['slug'];
        }
        return '/' . $site['slug'];
    }

    /** The address of the class the site's owner is in, or '' (none, or not a real web request). */
    public static function classHostOf(array $site): string {
        if (PHP_SAPI === 'cli') {
            return '';
        }
        require_once __DIR__ . '/ClassManagement.php';
        return ClassManagement::hostOfUser((int)($site['user_id'] ?? 0));
    }

    /** The site's homepage as a URL usable from the current host. */
    public static function publicHomeUrl(array $site): string {
        return self::basePathFor($site) . '/';
    }

    /**
     * The directory of all sites ("Puzzles", at /puzzles/ on the main host;
     * the main host's front page is the three-button menu), as a URL usable
     * from the current host.
     */
    public static function directoryUrl(): string {
        $onSitesOwnHost = PHP_SAPI !== 'cli' && self::resolveFromRequest()['is_custom_domain'];
        return ($onSitesOwnHost && self::mainHost() !== '' ? 'https://' . self::mainHost() : '') . '/puzzles/';
    }

    /**
     * The site's canonical absolute homepage: its custom domain when set, else its place on its class's address, else the path form on the main site.
     */
    public static function canonicalHomeUrl(array $site): string {
        $domain = (string)($site['domain'] ?? '');
        if ($domain !== '') {
            return 'https://' . $domain . '/';
        }
        $classHost = self::classHostOf($site);
        if ($classHost !== '') {
            return 'https://' . $classHost . '/' . $site['slug'] . '/';
        }
        require_once __DIR__ . '/../settings.php';
        return Settings::siteBaseUrl() . '/' . $site['slug'] . '/';
    }

    // ---- URLs inside a site ($basePath as basePathFor() gives it) -------------------

    public static function homeUrl(string $basePath): string {
        return $basePath . '/';
    }

    /** A site's puzzles as its front page used to show them: the newest, the earlier ones, the owner's drafts. */
    public static function myPuzzlesUrl(string $basePath): string {
        return $basePath . '/my_puzzles/';
    }

    public static function archiveUrl(string $basePath): string {
        return $basePath . '/puzzles/';
    }

    public static function puzzleUrl(string $basePath, string $puzzleSlug): string {
        return $basePath . '/puzzles/' . rawurlencode($puzzleSlug) . '/';
    }

    public static function aboutUrl(string $basePath): string {
        return $basePath . '/about/';
    }

    /** The leaderboard: one board for all the sites, shown inside whichever site you are on. */
    public static function leaderboardUrl(string $basePath): string {
        return $basePath . '/leaderboard/';
    }

    /** The puzzle points board ("Individual Puzzles"). /leaderboard/ itself shows the first of the boards, Lightning Levels. */
    public static function puzzleLeaderboardUrl(string $basePath): string {
        return $basePath . '/leaderboard/puzzles/';
    }

    public static function teamLeaderboardUrl(string $basePath): string {
        return $basePath . '/leaderboard/teams/';
    }

    /** The page of the team competition someone is playing in: its scores and its levels (TeamContestUI::pageHtml()). */
    public static function contestUrl(string $basePath): string {
        return $basePath . '/contest/';
    }

    // Lightning arithmetic: like the leaderboard, the same pages inside every site.

    /** The page a round is played on; $skills ticks those skills to begin with. */
    public static function lightningUrl(string $basePath, array $skills = []): string {
        return $basePath . '/lightning/' . ($skills !== [] ? '?skills=' . rawurlencode(implode(',', $skills)) : '');
    }

    /** The Lightning Skills Game: its page of levels, or with $level that level, ready to play. */
    public static function lightningGameUrl(string $basePath, int $level = 0): string {
        return $basePath . '/lightning/game/' . ($level > 0 ? '?level=' . $level : '');
    }

    /** The "Lightning Levels" leaderboard: the best times for each level of the game, or with $level that level's whole board. */
    public static function lightningLevelsUrl(string $basePath, int $level = 0): string {
        return $basePath . '/lightning/levels/' . ($level > 0 ? '?level=' . $level : '');
    }

    /** "My trophies": the signed-in person's whole trophy shelf. */
    public static function lightningTrophiesUrl(string $basePath): string {
        return $basePath . '/lightning/trophies/';
    }

    /** The lightning leaderboards (overall, and one for each difficulty). */
    public static function lightningLeaderboardUrl(string $basePath): string {
        return $basePath . '/lightning/leaderboard/';
    }

    /** A person's lightning rounds: the viewer's own, or with $userId that person's. */
    public static function lightningHistoryUrl(string $basePath, int $userId = 0): string {
        return $basePath . '/lightning/history/' . ($userId > 0 ? '?who=' . $userId : '');
    }

    /** The page that teaches one skill's trick. */
    public static function lightningLearnUrl(string $basePath, string $skill): string {
        return $basePath . '/lightning/learn/?skill=' . rawurlencode($skill);
    }

    /** The page that asks how big a printable worksheet for one skill should be. */
    public static function lightningWorksheetUrl(string $basePath, string $skill): string {
        return $basePath . '/lightning/worksheet/?skill=' . rawurlencode($skill);
    }

    // The Puzzle Game: a level per kind of puzzle, the same pages inside every site.

    /**
     * The Puzzle Game: its page of levels, or with $level that level, ready to play.
     * $set names a curriculum (PuzzleGameSkills::CURRICULA); '' is the viewer's own grade's.
     */
    public static function puzzleGameUrl(string $basePath, int $level = 0, string $set = ''): string {
        $query = http_build_query(array_filter(['set' => $set, 'level' => $level > 0 ? $level : null]));
        return $basePath . '/puzzle-game/' . ($query !== '' ? '?' . $query : '');
    }

    /** The "Puzzle Levels" leaderboard: the best times for each level, or with $level that level's whole board. $set as for puzzleGameUrl(). */
    public static function puzzleGameLevelsUrl(string $basePath, int $level = 0, string $set = ''): string {
        $query = http_build_query(array_filter(['set' => $set, 'level' => $level > 0 ? $level : null]));
        return $basePath . '/puzzle-game/levels/' . ($query !== '' ? '?' . $query : '');
    }

    /** The page that teaches one level of the Puzzle Game (the AMC 8–10 levels have one). */
    public static function puzzleGameLearnUrl(string $basePath, string $skill): string {
        return $basePath . '/puzzle-game/learn/?skill=' . rawurlencode($skill);
    }

    // Algebra and Algebra II (AlgebraCourses): games of levels like the Lightning Skills Game, the same pages
    // inside every site. A course's key is its folder: /algebra/, /algebra2/.

    /** The folders of the courses (AlgebraCourses::COURSES keys; this file does not load that class). */
    public const COURSE_FOLDERS = ['algebra', 'algebra2', 'lightning1', 'lightning2', 'lightning3'];

    /** The folder of the course a level's key belongs to: Algebra II's keys start "alg2_", First Grade Lightning's "g1_". */
    private static function algebraFolderOf(string $skill): string {
        return strncmp($skill, 'alg2_', 5) === 0 ? 'algebra2' : (strncmp($skill, 'g1_', 3) === 0 ? 'lightning1' : (strncmp($skill, 'g2_', 3) === 0 ? 'lightning2' : (strncmp($skill, 'g3_', 3) === 0 ? 'lightning3' : 'algebra')));
    }

    private static function courseFolder(string $course): string {
        return in_array($course, self::COURSE_FOLDERS, true) ? $course : 'algebra';
    }

    /** A course ($course: one of COURSE_FOLDERS): its page of levels, or with $level that level, ready to play. */
    public static function algebraUrl(string $basePath, int $level = 0, string $course = 'algebra'): string {
        return $basePath . '/' . self::courseFolder($course) . '/' . ($level > 0 ? '?level=' . $level : '');
    }

    /** The page that teaches one level of an algebra course. */
    public static function algebraLearnUrl(string $basePath, string $skill): string {
        return $basePath . '/' . self::algebraFolderOf($skill) . '/learn/?skill=' . rawurlencode($skill);
    }

    /** The page before an algebra level's printable worksheet. */
    public static function algebraWorksheetUrl(string $basePath, string $skill): string {
        return $basePath . '/' . self::algebraFolderOf($skill) . '/worksheet/?skill=' . rawurlencode($skill);
    }

    /** The "Algebra Levels" (or "Algebra II Levels") leaderboard: the best times for each level, or with $level that level's whole board. */
    public static function algebraLevelsUrl(string $basePath, int $level = 0, string $course = 'algebra'): string {
        return $basePath . '/' . self::courseFolder($course) . '/levels/' . ($level > 0 ? '?level=' . $level : '');
    }

    public static function feedUrl(string $basePath): string {
        return $basePath . '/rss.xml';
    }

    /**
     * Which page of a site a site-relative path names:
     *   ''                -> ['page' => 'home']
     *   'puzzles'         -> ['page' => 'archive']
     *   'puzzles/{slug}'  -> ['page' => 'puzzle', 'slug' => ...]
     *   'about'           -> ['page' => 'about']
     *   'my_puzzles'      -> ['page' => 'my_puzzles']  (the site's puzzles, as its front page shows them to a visitor)
     *   'rss.xml'         -> ['page' => 'feed']
     *   'leaderboard'     -> ['page' => 'leaderboard']  (the boards, the same on every site: it shows the first of them, Lightning Levels)
     *   'leaderboard/puzzles' -> ['page' => 'puzzle_leaderboard']  (the puzzle points board)
     *   'leaderboard/teams' -> ['page' => 'team_leaderboard']
     *   'contest'         -> ['page' => 'contest']  (the team competition the viewer is playing in)
     *   'lightning'       -> ['page' => 'lightning']  (lightning arithmetic, the same on every site)
     *   'lightning/game' | 'lightning/levels' | 'lightning/leaderboard' | 'lightning/history' | 'lightning/learn' | 'lightning/worksheet'
     *                     -> ['page' => 'lightning_game' | 'lightning_levels' | 'lightning_leaderboard' | 'lightning_history' | 'lightning_learn' | 'lightning_worksheet' | 'lightning_trophies']
     *   'algebra' | 'algebra/learn' | 'algebra/levels' | 'algebra/worksheet' -> ['page' => 'algebra' | 'algebra_learn' | 'algebra_levels' | 'algebra_worksheet']  (Algebra, the same on every site)
     *   'algebra2' | 'algebra2/learn' | 'algebra2/levels' | 'algebra2/worksheet' -> ['page' => 'algebra2' | 'algebra2_learn' | 'algebra2_levels' | 'algebra2_worksheet']  (Algebra II, likewise; and First Grade Lightning under 'lightning1')
     *   'puzzle-game' | 'puzzle-game/levels' | 'puzzle-game/learn' -> ['page' => 'puzzle_game' | 'puzzle_game_levels' | 'puzzle_game_learn']  (the Puzzle Game, the same on every site)
     * Null for anything else, so the router can 404.
     *
     * @return ?array{page:string,slug?:string}
     */
    public static function parseSitePath(string $path): ?array {
        $segments = array_values(array_filter(explode('/', trim($path, '/')), static fn($s) => $s !== ''));
        switch (count($segments)) {
            case 0:
                return ['page' => 'home'];
            case 1:
                $pages = ['puzzles' => 'archive', 'my_puzzles' => 'my_puzzles', 'about' => 'about', 'rss.xml' => 'feed', 'leaderboard' => 'leaderboard', 'contest' => 'contest', 'lightning' => 'lightning', 'algebra' => 'algebra', 'algebra2' => 'algebra2', 'lightning1' => 'lightning1', 'lightning2' => 'lightning2', 'lightning3' => 'lightning3', 'puzzle-game' => 'puzzle_game'];
                return isset($pages[$segments[0]]) ? ['page' => $pages[$segments[0]]] : null;
            case 2:
                if ($segments[0] === 'puzzles' && Slugger::isValid($segments[1])) {
                    return ['page' => 'puzzle', 'slug' => $segments[1]];
                }
                if ($segments[0] === 'leaderboard' && $segments[1] === 'puzzles') {
                    return ['page' => 'puzzle_leaderboard'];
                }
                if ($segments[0] === 'leaderboard' && $segments[1] === 'teams') {
                    return ['page' => 'team_leaderboard'];
                }
                if ($segments[0] === 'lightning' && in_array($segments[1], ['game', 'levels', 'leaderboard', 'history', 'learn', 'worksheet', 'trophies'], true)) {
                    return ['page' => 'lightning_' . $segments[1]];
                }
                if ($segments[0] === 'puzzle-game' && in_array($segments[1], ['levels', 'learn'], true)) {
                    return ['page' => 'puzzle_game_' . $segments[1]];
                }
                if (in_array($segments[0], self::COURSE_FOLDERS, true) && in_array($segments[1], ['learn', 'levels', 'worksheet'], true)) {
                    return ['page' => $segments[0] . '_' . $segments[1]];
                }
                return null;
            default:
                return null;
        }
    }
}
