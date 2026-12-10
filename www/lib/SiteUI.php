<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../settings.php';
require_once __DIR__ . '/ApplicationUI.php';
require_once __DIR__ . '/SiteManagement.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/MarkdownRenderer.php';
require_once __DIR__ . '/PuzzleManagement.php';
require_once __DIR__ . '/PuzzleAnswerManagement.php';
require_once __DIR__ . '/TrophyManagement.php';
require_once __DIR__ . '/LeaderboardManagement.php';
require_once __DIR__ . '/TeamManagement.php';
require_once __DIR__ . '/PuzzleGenerationManagement.php';
require_once __DIR__ . '/UserManagement.php';
require_once __DIR__ . '/ClassManagement.php';
require_once __DIR__ . '/Avatars.php';
require_once __DIR__ . '/LightningUI.php';
require_once __DIR__ . '/AlgebraUI.php';
require_once __DIR__ . '/PuzzleGameManagement.php';
require_once __DIR__ . '/PuzzleGameUI.php';

/**
 * Chrome and reusable fragments for the PUBLIC pages: a child's puzzle site
 * and the directory of sites on the main host. Distinct from ApplicationUI,
 * which is the authoring/admin chrome. Every fragment is a function returning
 * HTML so the same markup can be reused across pages.
 */
final class SiteUI {

    /**
     * Links that are switched off for now: the pages are all still there and still work, only the way to them
     * is not shown. 'practice' is the header's Practice menu (Puzzle Practice, Lightning Skills Practice); the
     * rest are leaderboard tabs, by their keys in leaderboardTabsHtml(). Take a name out to bring its link back.
     */
    public const HIDDEN_LINKS = ['practice', 'lightning', 'everyone', 'teams'];

    /** The grades whose students are shown the way to Algebra; everyone above them is shown the way to Algebra II (see algebraCourseFor()). */
    public const ALGEBRA_GRADES = [4, 5, 6, 7];
    /** From this grade up, Algebra II. Below ALGEBRA_GRADES (kindergarten to third grade), neither course is offered. */
    public const ALGEBRA_2_FROM_GRADE = 8;

    private static function h($s): string {
        return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** Inline CSS variables for the site's colour scheme (light and dark theme). */
    public static function accentStyle(array $site): string {
        $scheme = SiteManagement::ACCENTS[$site['accent_color']] ?? SiteManagement::ACCENTS[SiteManagement::DEFAULT_ACCENT];
        $css = ':root{';
        foreach (['color' => 'accent', 'paper' => 'paper', 'ink' => 'ink', 'muted' => 'muted', 'line' => 'line', 'soft' => 'soft'] as $key => $variable) {
            $css .= '--' . $variable . ':light-dark(' . $scheme[$key][0] . ',' . $scheme[$key][1] . ');';
        }
        return $css . '}';
    }

    /** <head> shared by every public page. $extraHead is trusted HTML. */
    private static function headHtml(string $fullTitle, string $extraHead = ''): string {
        return '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
             . '<title>' . self::h($fullTitle) . '</title>'
             . ApplicationUI::cssLink('/site.css')
             . $extraHead
             . '</head><body class="site">';
    }

    /**
     * Open a page of a child's site.
     *
     * @param array  $site         sites row
     * @param string $basePath     '' or '/{slug}'
     * @param bool   $canEdit      viewer is the owner or an admin
     * @param string $title        page title (without the site name); '' on the homepage
     * @param string $canonicalUrl absolute URL of this page at the site's canonical address
     * @param array  $ownerActions [['label' => ..., 'url' => ..., 'method' => 'get'|'post', 'fields' => [...], 'confirm' => ?, 'danger' => bool], ...]
     */
    public static function headerHtml(array $site, string $basePath, bool $canEdit, string $title, string $canonicalUrl, array $ownerActions, string $headerExtraHtml = ''): void {
        $siteTitle = (string)$site['title'];
        $extraHead = '<style>' . self::accentStyle($site) . '</style>'
                   . '<link rel="canonical" href="' . self::h($canonicalUrl) . '">'
                   . '<link rel="alternate" type="application/rss+xml" title="' . self::h($siteTitle) . '" href="' . self::h(SiteResolver::feedUrl($basePath)) . '">';
        echo self::headHtml($title === '' ? $siteTitle : $title . ' · ' . $siteTitle, $extraHead);

        $owner = UserManagement::findById((int)$site['user_id']);
        echo '<header class="site-header">';
        // The name goes to the front page of the address we are on (a class's, or the main one), not to this site's puzzles.
        echo '<a class="brand" href="/">'
           . Avatars::svg((string)($owner['avatar'] ?? ''), 44, (string)($owner['first_name'] ?? ''))
           . '<span>' . self::h($siteTitle)
           . '<small class="brand-grade">' . self::h(UserManagement::gradeLabel(UserManagement::gradeOf($owner))) . '</small></span></a>';
        echo self::accountLinksHtml($canEdit ? $ownerActions : []);
        echo '<nav class="site-nav">'
           . self::gamesNavHtml($basePath, SiteResolver::myPuzzlesUrl($basePath))
           . '<a href="' . self::h(SiteResolver::leaderboardUrl($basePath)) . '">Leaderboard</a>'
           . '</nav>' . $headerExtraHtml;      // e.g. trophyStripHtml(), a row of its own above the header's line
        echo '</header>';
        echo '<main class="site-main">';
        echo self::newTrophiesHtml(TrophyManagement::takeFlash());
        if (empty($site['is_public'])) {
            echo '<p class="notice">This site is not public yet. Only you and the admins can see it.</p>';
        }
    }

    /** True when the person looking can ask for a puzzle to be written for their own site. */
    private static function viewerCanAskForPuzzles(): bool {
        $me = current_user();
        return $me !== null && PuzzleGenerationManagement::isEnabled() && SiteManagement::findByUserId((int)$me['id']) !== null;
    }

    /**
     * The same request as a small form, shown inside the answer box once a
     * puzzle has been solved, so the next one is a click away. The new puzzle
     * goes on the visitor's own site. Posts to manage/puzzle_generate_eval.php
     * like the full form on My Puzzles. '' when they cannot ask for one.
     */
    public static function writeMeAPuzzleInlineHtml(): string {
        if (!self::viewerCanAskForPuzzles()) {
            return '';
        }
        $html = '<div class="write-next"><h3>Ready for another? Get a new puzzle written for your site</h3>'
              . '<form method="post" action="/manage/puzzle_generate_eval.php" class="write-next-form">'
              . '<input type="hidden" name="csrf" value="' . self::h(csrf_token()) . '">'
              . '<input type="hidden" name="user_id" value="' . (int)current_user()['id'] . '">'
              . '<span class="write-next-levels" role="group" aria-label="How hard?">';
        foreach (PuzzleGenerationManagement::LEVELS as $level => $stars) {
            $html .= '<label><input type="radio" name="level" value="' . self::h($level) . '"'
                   . ($level === PuzzleGenerationManagement::DEFAULT_LEVEL ? ' checked' : '') . '><span>' . self::h(ucfirst($level)) . '</span></label>';
        }
        $html .= '</span>';
        // Fourth and fifth graders choose a topic; for other grades one is chosen for them.
        $grade = UserManagement::gradeOf(current_user());
        if (PuzzleGenerationManagement::gradeChoosesTopic($grade)) {
            $html .= '<label class="visually-hidden" for="write-next-topic">About what?</label>'
                   . '<select name="topic" id="write-next-topic"><option value="">Surprise me</option>';
            foreach (PuzzleGenerationManagement::topicsForGrade($grade) as $key => $topic) {
                $from = $topic['from'] ?? 'easy';
                $html .= '<option value="' . self::h($key) . '">' . self::h($topic['label']) . ($from !== 'easy' ? ' (' . self::h($from) . ' or harder)' : '') . '</option>';
            }
            $html .= '</select>';
        }
        return $html . '<button type="submit">✦ Write me a puzzle</button></form></div>';
    }

    /**
     * "Generate another puzzle like this one", under a puzzle: a new puzzle of
     * the same kind and level is written for the visitor's own site. '' when
     * they cannot ask for one.
     */
    public static function anotherLikeThisHtml(array $puzzle): string {
        if (!self::viewerCanAskForPuzzles()) {
            return '';
        }
        return '<form method="post" action="/manage/puzzle_generate_eval.php" class="another-like-this">'
             . '<input type="hidden" name="csrf" value="' . self::h(csrf_token()) . '">'
             . '<input type="hidden" name="user_id" value="' . (int)current_user()['id'] . '">'
             . '<input type="hidden" name="like" value="' . (int)$puzzle['id'] . '">'
             . '<button type="submit">✦ Generate another puzzle like this one</button>'
             . '<span>It goes on your own site.</span>'
             . '</form>';
    }

    /**
     * The signed-in visitor, shown at the end of the navigation: their picture
     * and name, leading to their own site (or to choosing a picture, on their
     * own site). '' when nobody is signed in.
     */
    private static function viewerChipHtml(array $site): string {
        $me = current_user();
        if (!$me) {
            return '';
        }
        $onOwnSite = (int)$me['id'] === (int)$site['user_id'];
        $mine = $onOwnSite ? null : SiteManagement::findByUserId((int)$me['id']);
        $url = $mine !== null ? SiteResolver::publicHomeUrl($mine) : '/profile/look.php';
        $title = $mine !== null ? 'Go to my site' : 'Change my picture and colours';
        return '<a class="viewer-chip" href="' . self::h($url) . '" title="' . self::h($title) . '">'
             . Avatars::svg((string)($me['avatar'] ?? ''), 28, (string)$me['first_name'])
             . '<span>' . self::h($me['first_name']) . '</span></a>';
    }

    // ---- trophies ---------------------------------------------------------

    /**
     * One trophy's picture. Not-yet-won trophies are drawn grey by the
     * stylesheet. With $number (a counting trophy, TrophyManagement::COUNTED),
     * the number sits in a circle over the picture's lower right corner.
     */
    public static function trophyIconSvg(string $icon, int $number = 0): string {
        $shapes = [
            'star'  => '<path d="M32 6 L39.6 22.6 L57.7 24.7 L44.3 37.1 L47.9 55 L32 46 L16.1 55 L19.7 37.1 L6.3 24.7 L24.4 22.6 Z" class="t-main"/>'
                     . '<path d="M32 17 L36 26.5 L46 27.6 L38.6 34.3 L40.6 44 L32 39 Z" class="t-shine"/>',
            'medal' => '<path d="M20 4 H30 L36 24 H26 Z M44 4 H34 L28 24 H38 Z" class="t-ribbon"/>'
                     . '<circle cx="32" cy="40" r="18" class="t-main"/><circle cx="32" cy="40" r="12" class="t-shine"/>'
                     . '<path d="M32 31 L34.6 36.8 L41 37.5 L36.2 41.8 L37.6 48 L32 44.8 L26.4 48 L27.8 41.8 L23 37.5 L29.4 36.8 Z" class="t-main"/>',
            'cup'   => '<path d="M17 10 H47 V22 Q47 38 32 40 Q17 38 17 22 Z" class="t-main"/>'
                     . '<path d="M17 14 H9 Q8 28 20 30 M47 14 H55 Q56 28 44 30" class="t-handle"/>'
                     . '<path d="M22 14 H29 V30 Q23 27 22 20 Z" class="t-shine"/>'
                     . '<path d="M28 40 H36 V48 H28 Z M20 48 H44 V56 H20 Z" class="t-main"/>',
            'rosette' => '<path d="M22 36 L14 60 L24 54 L30 62 L34 40 Z M42 36 L50 60 L40 54 L34 62 L30 40 Z" class="t-ribbon"/>'
                     . '<path d="M32 4 L37 9 L44 7 L46 14 L53 16 L51 23 L56 28 L51 33 L53 40 L46 42 L44 49 L37 47 L32 52 L27 47 L20 49 L18 42 L11 40 L13 33 L8 28 L13 23 L11 16 L18 14 L20 7 L27 9 Z" class="t-main"/>'
                     . '<circle cx="32" cy="28" r="12" class="t-shine"/>'
                     . '<path d="M26 28 L30.5 32.5 L39 23.5" fill="none" class="t-tick"/>',
            'bolt'  => '<circle cx="32" cy="32" r="27" class="t-main"/><circle cx="32" cy="32" r="21" class="t-shine"/>'
                     . '<path d="M36 10 L18 35 H29 L26 54 L46 27 H34 Z" class="t-main"/>',
            'crown' => '<path d="M8 46 L6 18 L20 30 L32 10 L44 30 L58 18 L56 46 Z" class="t-main"/>'
                     . '<path d="M8 48 H56 V56 H8 Z" class="t-main"/>'
                     . '<circle cx="32" cy="38" r="4.5" class="t-shine"/><circle cx="18" cy="40" r="3" class="t-shine"/><circle cx="46" cy="40" r="3" class="t-shine"/>',
        ];
        $badge = '';
        if ($number > 0) {
            $digits = strlen((string)$number);
            $badge = '<circle cx="47" cy="47" r="16" class="t-number-ring"/>'
                   . '<text x="47" y="' . ($digits >= 4 ? 51 : ($digits === 3 ? 52 : 53.5)) . '" text-anchor="middle" class="t-number" font-size="'
                   . ($digits >= 4 ? 11 : ($digits === 3 ? 14 : 18)) . '">' . $number . '</text>';
        }
        return '<svg class="trophy-icon' . ($number > 0 ? ' numbered' : '') . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="48" height="48" aria-hidden="true">'
             . ($shapes[$icon] ?? $shapes['star']) . $badge . '</svg>';
    }

    /**
     * The trophies someone has won, small and in a row, with how many of them
     * there are and a link to the whole shelf: shown in the header of the
     * Lightning Skills Game, above the header's line.
     * @param array $shelf rows from TrophyManagement::shelfFor()
     */
    public static function trophyStripHtml(array $shelf, string $allUrl): string {
        $won = array_values(array_filter($shelf, static fn(array $t): bool => $t['won']));
        $html = '<div class="trophy-strip"><span class="trophy-strip-label">My trophies</span>';
        if ($won === []) {
            $html .= '<span class="trophy-strip-none">None yet. Finish a level to win your first!</span>';
        } else {
            $html .= '<span class="trophy-strip-icons">';
            foreach ($won as $t) {
                $html .= '<span class="trophy won" tabindex="0" data-tip="' . self::h($t['title'] . ': ' . $t['how']) . '">' . self::trophyIconSvg($t['icon'], (int)($t['number'] ?? 0))
                       . '<span class="visually-hidden">' . self::h($t['title']) . '</span></span>';
            }
            $html .= '</span><span class="trophy-count">' . count($won) . ' of ' . count($shelf) . '</span>';
        }
        return $html . '<a class="trophy-strip-all" href="' . self::h($allUrl) . '">View All Trophies</a></div>';
    }

    /**
     * A user's trophy shelf: every trophy there is, the ones not won yet
     * greyed out with what it takes to win them.
     * @param array $shelf rows from TrophyManagement::shelfFor()
     */
    public static function trophyShelfHtml(array $shelf, string $heading): string {
        $won = count(array_filter($shelf, static fn(array $t): bool => $t['won']));
        $html = '<section class="trophies"><h2>' . self::h($heading) . ' <span class="trophy-count">' . $won . ' of ' . count($shelf) . '</span></h2><ul class="trophy-shelf">';
        foreach ($shelf as $t) {
            $number = (int)($t['number'] ?? 0);
            $html .= '<li class="trophy' . ($t['won'] ? ' won' : '') . '">' . self::trophyIconSvg($t['icon'], $number)
                   . '<b>' . self::h($t['title']) . '</b>'
                   . '<span>' . ($number > 0
                        // a counting trophy: what it stands at, and how far to the next number
                        ? self::h($t['how']) . ' <i>(' . (int)$t['progress'] . ' of ' . (int)$t['needs'] . ' to the next)</i>'
                        : ($t['won'] ? 'Won!' : self::h($t['how']) . ' <i>(' . (int)$t['progress'] . ' of ' . (int)$t['needs'] . ')</i>')) . '</span></li>';
        }
        return $html . '</ul></section>';
    }

    /** The banner (and fireworks, see main.js) for trophies just won. '' when there are none. */
    public static function newTrophiesHtml(array $trophies): string {
        if ($trophies === []) {
            return '';
        }
        $html = '<div class="trophy-banner" data-celebrate role="status"><p class="trophy-banner-title">You won '
              . (count($trophies) === 1 ? 'a trophy' : count($trophies) . ' trophies') . '!</p><ul class="trophy-shelf">';
        foreach ($trophies as $t) {
            $html .= '<li class="trophy won">' . self::trophyIconSvg((string)$t['icon'], (int)($t['number'] ?? 0)) . '<b>' . self::h($t['title']) . '</b><span>' . self::h($t['how']) . '</span></li>';
        }
        return $html . '</ul></div>';
    }

    /**
     * Close a page of a child's site.
     * @param bool $canEdit        viewer is the owner or an admin
     * @param ?string $directoryUrl where the list of all sites is, or null to
     *                              leave it out (on a site's custom domain)
     */
    public static function footerHtml(array $site, string $basePath, ?array $owner, bool $canEdit, ?string $directoryUrl): void {
        $by = $owner ? trim((string)($owner['first_name'] ?? '')) : '';
        $here = (string)($_SERVER['REQUEST_URI'] ?? '/');
        echo '</main>';
        echo '<footer class="site-footer">';
        // "Eve's Math Puzzles" already says whose it is; "Number Fun by Eve" needs the name.
        $titleNamesOwner = $by !== '' && mb_stripos((string)$site['title'], $by) !== false;
        echo '<span>' . self::h($site['title']) . ($by !== '' && !$titleNamesOwner ? ' by ' . self::h($by) : '') . '</span>';
        echo '<span class="site-footer-links">';
        // No "RSS" and no "More puzzle sites" here any more ($directoryUrl is unused): the feed is still in the page's <head>.
        if (current_user()) {
            if ($canEdit) {
                echo '<a href="/manage/?user_id=' . (int)$site['user_id'] . '">Manage</a>';
                echo '<a href="/manage/site_settings.php?site_id=' . (int)$site['id'] . '&amp;next=' . self::h(urlencode($here)) . '">Site settings</a>';
            }
            echo '<a href="/profile/look.php">My look</a>';
            echo '<a href="/logout.php">Log out</a>';
        } else {
            // Cookies are per hostname, so the owner may be signed in on the
            // main site yet anonymous on their own domain; this is their way in.
            echo '<a href="/login.php?next=' . self::h(urlencode($here)) . '">Log in</a>';
        }
        echo '</span>';
        echo '</footer>';
        echo ApplicationUI::jsScript('/main.js');
        echo '</body></html>';
    }

    /**
     * The top right of the header for someone signed in: on their own site the things they can do to
     * this page: their first name, ($actions: "Site settings", "Publish"...), then "Admin" for an administrator, then
     * "Log out". For a visitor who is not signed in, "Log in". ("Manage" is in the footer.)
     * @param array $actions [['label' => ..., 'url' => ..., 'method' => 'get'|'post', 'fields' => [...], 'confirm' => ?, 'danger' => bool], ...]
     */
    public static function accountLinksHtml(array $actions = []): string {
        $user = current_user();
        if (!$user) {
            // A guest (the front page, a game a guest may play): a filled "Log in", which comes back to this page.
            $here = validate_relative_next_path((string)($_SERVER['REQUEST_URI'] ?? ''));
            return '<div class="site-account"><a class="site-account-link login" href="/login.php'
                 . ($here !== '' && $here !== '/' ? '?next=' . self::h(urlencode($here)) : '') . '">Log in</a></div>';
        }
        $html = '<div class="site-account">';
        $name = trim((string)($user['first_name'] ?? ''));
        if ($name !== '') {
            $html .= '<span class="site-account-name">' . self::h($name) . '</span>';
        }
        foreach ($actions as $a) {
            $label = self::h($a['label']);
            $cls = 'site-account-link' . (!empty($a['danger']) ? ' danger' : '');
            if (($a['method'] ?? 'get') === 'post') {
                $html .= '<form method="post" action="' . self::h($a['url']) . '" class="site-account-form">'
                       . '<input type="hidden" name="csrf" value="' . self::h(csrf_token()) . '">';
                foreach ($a['fields'] ?? [] as $name => $value) {
                    $html .= '<input type="hidden" name="' . self::h($name) . '" value="' . self::h($value) . '">';
                }
                $html .= '<button type="submit" class="' . $cls . '"' . (!empty($a['confirm']) ? ' data-confirm="' . self::h($a['confirm']) . '"' : '') . '>' . $label . '</button></form>';
            } else {
                $html .= '<a class="' . $cls . '" href="' . self::h($a['url']) . '">' . $label . '</a>';
            }
        }
        if (!empty($user['is_admin'])) {
            $html .= '<a class="site-account-link" href="/admin/users.php">Admin</a>';
        }
        return $html . '<a class="site-account-link" href="/logout.php">Log out</a></div>';
    }

    /** Rendered Markdown, or '' when empty. $extraClass adds to the wrapper's class. */
    public static function proseHtml(string $markdown, string $extraClass = ''): string {
        $html = MarkdownRenderer::toHtml($markdown);
        return $html === '' ? '' : '<div class="prose' . ($extraClass !== '' ? ' ' . self::h($extraClass) : '') . '">' . $html . '</div>';
    }

    /** "★★" with a spoken label, for a 1-3 difficulty. */
    public static function starsHtml(int $difficulty): string {
        $n = max(PuzzleManagement::MIN_DIFFICULTY, min(PuzzleManagement::MAX_DIFFICULTY, $difficulty));
        return '<span class="stars" role="img" aria-label="' . $n . ' out of ' . PuzzleManagement::MAX_DIFFICULTY . ' stars">' . str_repeat('★', $n) . '</span>';
    }

    /**
     * A whole puzzle: topics and stars, title, the question, the solution
     * folded away, the "Your answer" box, and the "go further"
     * follow-up. Parts the author left empty are skipped.
     *
     * @param ?array $answering null = no answer box (nobody signed in, or the
     *        puzzle has no answer to check); otherwise ['solved' => bool,
     *        'can_edit' => bool, 'solvers' => int, 'explanations' => rows|null] for the signed-in
     *        reader, from SitePages. 'explanations' is null for a reader who
     *        may not see them yet (they have not solved the puzzle).
     */
    public static function puzzleArticleHtml(array $puzzle, ?array $answering = null): string {
        $topics = PuzzleManagement::topicsOf($puzzle);
        $html = '<article class="puzzle">';
        $html .= '<div class="meta">' . self::h(implode(' · ', $topics)) . self::starsHtml((int)$puzzle['difficulty'])
               . ' <span class="level">' . self::h(PuzzleManagement::DIFFICULTY_LABELS[(int)$puzzle['difficulty']] ?? '') . '</span></div>';
        $html .= '<h1>' . self::h($puzzle['title'])
               . (empty($puzzle['is_published']) ? ' <span class="badge-draft">Draft</span>' : '') . '</h1>';
        $html .= self::proseHtml((string)$puzzle['question_markdown'], 'puzzle-question');
        // Hints are switched off: a puzzle's hint_markdown, where an older one
        // has it, is not shown to anyone.
        // A puzzle readers can answer keeps its solution back until they have
        // solved it (answer_eval.php hands it over then); otherwise it is there
        // to open, as before.
        $holdSolution = $answering !== null && empty($answering['solved']) && empty($answering['can_edit']);
        $html .= '<div data-answer-solution>' . ($holdSolution ? '' : self::solutionHtml($puzzle)) . '</div>';
        if ($answering !== null) {
            $html .= self::answerBoxHtml($puzzle, $answering);
        }
        $further = MarkdownRenderer::toHtml((string)$puzzle['further_markdown']);
        if ($further !== '') {
            $html .= '<section><h2>Go further</h2><div class="prose">' . $further . '</div></section>';
        }
        return $html . '</article>';
    }

    /** The folded-away solution of a puzzle, or '' when it has none. */
    public static function solutionHtml(array $puzzle): string {
        $solution = MarkdownRenderer::toHtml((string)$puzzle['solution_markdown']);
        return $solution === '' ? '' : '<details><summary>Solution</summary><div class="prose">' . $solution . '</div></details>';
    }

    /**
     * Where a reader types their answer. main.js posts it to /answer_eval.php
     * and shows the verdict (and the fireworks); without JavaScript the form
     * posts normally and the verdict comes back in ?answer=.
     */
    private static function answerBoxHtml(array $puzzle, array $answering): string {
        $solved = !empty($answering['solved']);
        $solvers = (int)($answering['solvers'] ?? 0);
        $verdict = (string)($_GET['answer'] ?? '');
        $message = $solved ? 'You solved this one!' : '';
        $state = $solved ? 'right' : '';
        if ($verdict === 'wrong' && !$solved) {
            $message = 'Not quite. Have another think and try again.';
            $state = 'wrong';
        }
        return '<section class="answer-box' . ($solved ? ' solved' : '') . '" id="answer">'
             . '<h2>Your answer</h2>'
             . '<form method="post" action="/answer_eval.php" class="answer-form" data-answer-form>'
             . '<input type="hidden" name="csrf" value="' . self::h(csrf_token()) . '">'
             . '<input type="hidden" name="id" value="' . (int)$puzzle['id'] . '">'
             . '<input type="hidden" name="back" value="' . self::h((string)($_SERVER['REQUEST_URI'] ?? '/')) . '">'
             . '<label class="visually-hidden" for="answer-input">Your answer</label>'
             . '<input type="text" id="answer-input" name="answer" maxlength="' . AnswerChecker::MAX_LENGTH . '" autocomplete="off" inputmode="text" placeholder="Type your answer" required>'
             . '<button type="submit">Check my answer</button>'
             . '<label class="answer-explain" for="answer-explanation">How did you work it out? <span>(if you like)</span></label>'
             . '<textarea id="answer-explanation" name="explanation" rows="3" maxlength="' . PuzzleAnswerManagement::MAX_EXPLANATION . '" placeholder="Tell everyone your thinking"></textarea>'
             . '</form>'
             . '<p class="answer-verdict' . ($state !== '' ? ' ' . $state : '') . '" data-answer-verdict role="status" aria-live="polite">' . self::h($message) . '</p>'
             . '<p class="answer-solvers" data-answer-solvers>' . self::h(self::solversLabel($solvers)) . '</p>'
             . '<div data-answer-next>' . ($solved ? self::writeMeAPuzzleInlineHtml() : '') . '</div>'
             . '<div data-answer-explanations>' . (isset($answering['explanations']) ? self::explanationsHtml($answering['explanations']) : '') . '</div>'
             . '</section>';
    }

    /**
     * How the people who solved a puzzle say they worked it out: each one's
     * picture, first name and explanation. Only shown to readers who have
     * solved it themselves (and the owner), so it does not give the answer
     * away; for them it is always there, saying so when nobody has explained
     * yet. Explanations are children's own words: shown as plain text.
     * @param array $explanations rows from PuzzleAnswerManagement::explanationsFor()
     */
    public static function explanationsHtml(array $explanations): string {
        $me = (int)(current_user()['id'] ?? 0);
        $html = '<h3>How people worked it out</h3>';
        $mine = array_filter($explanations, static fn(array $e): bool => (int)$e['user_id'] === $me);
        if ($explanations === []) {
            return $html . '<p class="explanations-empty">Nobody has explained how they did it yet. Be the first: write yours in the box above and check your answer again.</p>';
        }
        $html .= '<ul class="explanations">';
        foreach ($explanations as $e) {
            $own = (int)$e['user_id'] === $me;
            $html .= '<li>' . Avatars::svg((string)$e['avatar'], 36, (string)$e['first_name'])
                   . '<div><b>' . self::h($e['first_name']) . ($own ? ' <span class="you">(you)</span>' : '') . '</b>'
                   . '<p>' . nl2br(self::h($e['explanation'])) . '</p></div></li>';
        }
        $html .= '</ul>';
        if ($mine === [] && $me > 0) {
            $html .= '<p class="explanations-empty">Want to add yours? Write it in the box above and check your answer again.</p>';
        }
        return $html;
    }

    public static function solversLabel(int $n): string {
        if ($n === 0) {
            return 'Nobody has solved this yet. Be the first!';
        }
        return $n === 1 ? '1 person has solved this.' : $n . ' people have solved this.';
    }

    /** The one or two sentences shown under a puzzle's title in lists. */
    public static function teaserOf(array $puzzle): string {
        $teaser = trim((string)($puzzle['teaser'] ?? ''));
        return $teaser !== '' ? $teaser : MarkdownRenderer::excerpt((string)$puzzle['question_markdown'], 160);
    }

    /**
     * Puzzles as linked titles with their teasers. Drafts (owner only) get a
     * badge; the ones the reader has solved ($solvedIds: id => true) get a tick.
     */
    public static function puzzleListHtml(array $puzzles, string $basePath, array $solvedIds = []): string {
        $html = '<div class="puzzle-list">';
        foreach ($puzzles as $p) {
            $html .= '<p><a href="' . self::h(SiteResolver::puzzleUrl($basePath, (string)$p['slug'])) . '">' . self::h($p['title']) . '</a>'
                   . self::starsHtml((int)$p['difficulty'])
                   . (isset($solvedIds[(int)$p['id']]) ? ' <span class="solved-tick" title="You solved this">✓ solved</span>' : '')
                   . (empty($p['is_published']) ? ' <span class="badge-draft">Draft</span>' : '')
                   . '<br>' . self::h(self::teaserOf($p)) . '</p>';
        }
        return $html . '</div>';
    }

    /** "Newer" / "older" links at the bottom of a puzzle page. */
    public static function olderNewerHtml(?array $older, ?array $newer, string $basePath): string {
        if ($older === null && $newer === null) {
            return '';
        }
        $html = '<nav class="older-newer" aria-label="More puzzles">';
        if ($older !== null) {
            $html .= '<a class="older" href="' . self::h(SiteResolver::puzzleUrl($basePath, (string)$older['slug'])) . '"><span>Earlier puzzle</span>' . self::h($older['title']) . '</a>';
        }
        if ($newer !== null) {
            $html .= '<a class="newer" href="' . self::h(SiteResolver::puzzleUrl($basePath, (string)$newer['slug'])) . '"><span>Next puzzle</span>' . self::h($newer['title']) . '</a>';
        }
        return $html . '</nav>';
    }

    public static function countLabel(int $n, string $noun): string {
        $plural = $noun === 'person' ? 'people' : (substr($noun, -1) === 'y' ? substr($noun, 0, -1) . 'ies' : $noun . 's');
        return $n . ' ' . ($n === 1 ? $noun : $plural);
    }

    /**
     * "Lightning Levels | Puzzle Levels | Algebra Levels | Lightning Practice | Individual Puzzles | Team Leaderboard": the boards, with the one being shown
     * ($current: 'everyone', 'teams', 'puzzle_game', 'lightning', 'levels', 'algebra' or 'algebra2') marked. Of the two algebra
     * boards a person sees their own course's (algebraCourseFor()), and the one they are on. Teams is there
     * only once there is a team to have a board for.
     */
    public static function leaderboardTabsHtml(string $basePath, string $current): string {
        $tabs = [
            'levels' => ['Lightning Levels', SiteResolver::lightningLevelsUrl($basePath)],
            'lightning1' => ['Lightning Levels', SiteResolver::algebraLevelsUrl($basePath, 0, 'lightning1')],
            'lightning2' => ['Lightning Levels', SiteResolver::algebraLevelsUrl($basePath, 0, 'lightning2')],
            'lightning3' => ['Lightning Levels', SiteResolver::algebraLevelsUrl($basePath, 0, 'lightning3')],
            'puzzle_game' => ['Puzzle Levels', SiteResolver::puzzleGameLevelsUrl($basePath)],
            'algebra' => ['Algebra Levels', SiteResolver::algebraLevelsUrl($basePath)],
            'algebra2' => ['Algebra II Levels', SiteResolver::algebraLevelsUrl($basePath, 0, 'algebra2')],
            'lightning' => ['Lightning Practice', SiteResolver::lightningLeaderboardUrl($basePath)],
            'everyone' => ['Individual Puzzles', SiteResolver::puzzleLeaderboardUrl($basePath)],
        ];
        foreach (['algebra', 'algebra2'] as $course) {
            if ($current !== $course && self::algebraCourseFor(current_user()) !== $course) {
                unset($tabs[$course]);
            }
        }
        // A first or second grader's lightning levels are their grade's course's; everyone else's are the Lightning Skills Game's.
        $own = self::lightningCourseFor(current_user());
        $onACourse = in_array($current, ['lightning1', 'lightning2', 'lightning3'], true);
        foreach (['lightning1', 'lightning2', 'lightning3'] as $course) {
            if ($current !== $course && ($own !== $course || $onACourse)) {
                unset($tabs[$course]);
            }
        }
        if ($current !== 'levels' && ($own !== null || $onACourse)) {
            unset($tabs['levels']);
        }
        if (TeamManagement::hasTeams()) {
            $tabs['teams'] = ['Team Leaderboard', SiteResolver::teamLeaderboardUrl($basePath)];
        }
        foreach (self::HIDDEN_LINKS as $hidden) {
            if ($hidden !== $current) {          // someone who is on a hidden board still sees where they are
                unset($tabs[$hidden]);
            }
        }
        $html = '<nav class="lb-tabs" aria-label="Leaderboards">';
        foreach ($tabs as $key => [$label, $url]) {
            $html .= '<a href="' . self::h($url) . '"' . ($key === $current ? ' aria-current="page"' : '') . '>' . $label . '</a>';
        }
        return $html . '</nav>';
    }

    /** How points are won, printed under both boards. */
    private static function pointsRulesHtml(): string {
        $worth = LeaderboardManagement::SOLVE_POINTS;
        return '<section class="lb-rules"><h2>How to get points</h2><ul>'
             . '<li>Solve a puzzle, on your own site or anyone else\'s: <b>' . $worth[1] . '</b> for an easy one, <b>' . $worth[2] . '</b> for a medium one, <b>' . $worth[3] . '</b> for a hard one.</li>'
             . '<li>Every time someone else solves one of <em>your</em> puzzles: <b>' . LeaderboardManagement::AUTHOR_POINTS . '</b> for you.</li>'
             . '</ul><p class="small">Each puzzle counts once. This is one board for all the sites.</p></section>';
    }

    /**
     * The leaderboard table and how points are won. The same on every site;
     * the row of whoever is looking is marked. $basePath is the site it is
     * being shown inside ('' on the main site), for the link to the team board.
     * @param array $standings rows from LeaderboardManagement::standings()
     */
    public static function leaderboardHtml(array $standings, string $basePath = ''): string {
        $me = (int)(current_user()['id'] ?? 0);
        $html = '<h1>Leaderboard</h1>' . self::leaderboardTabsHtml($basePath, 'everyone');
        if ($standings === []) {
            return $html . '<p class="empty">Nobody is on the board yet.</p>';
        }
        $teamNames = TeamManagement::teamNamesByUser();
        $grades = UserManagement::gradesByUser();
        $html .= '<ol class="leaderboard">';
        foreach ($standings as $row) {
            $mine = $row['user_id'] === $me;
            $home = SiteResolver::publicHomeUrl(['slug' => $row['slug'], 'domain' => $row['domain']]);
            $html .= '<li class="' . ($row['rank'] <= 3 && $row['points'] > 0 ? 'top top-' . $row['rank'] : '') . ($mine ? ' me' : '') . '">'
                   . '<span class="lb-rank">' . $row['rank'] . '</span>'
                   . Avatars::svg($row['avatar'], 48, $row['first_name'])
                   . '<span class="lb-who"><a href="' . self::h($home) . '">' . self::h($row['first_name']) . '</a>' . ($mine ? ' <i>(you)</i>' : '')
                   . '<small>' . self::h(UserManagement::gradeLabel($grades[$row['user_id']] ?? UserManagement::DEFAULT_GRADE))
                   . ' · ' . self::countLabel($row['solved'], 'puzzle') . ' solved'
                   . ($row['trophies'] > 0 ? ' · ' . self::countLabel($row['trophies'], 'trophy') : '')
                   . (isset($teamNames[$row['user_id']]) ? ' · ' . self::h($teamNames[$row['user_id']]) : '') . '</small></span>'
                   . '<span class="lb-points"><b>' . $row['points'] . '</b> ' . ($row['points'] === 1 ? 'point' : 'points') . '</span>'
                   . '</li>';
        }
        return $html . '</ol>' . self::pointsRulesHtml();
    }

    /**
     * The team leaderboard: each team's points are the sum of its members',
     * who are listed under it with what each brings. The team of whoever is
     * looking is marked.
     * @param array $standings rows from TeamManagement::standings()
     */
    public static function teamLeaderboardHtml(array $standings, string $basePath = ''): string {
        $me = (int)(current_user()['id'] ?? 0);
        $html = '<h1>Team leaderboard</h1>' . self::leaderboardTabsHtml($basePath, 'teams');
        if ($standings === []) {
            return $html . '<p class="empty">There are no teams yet.</p>'
                 . '<p><a href="' . self::h(SiteResolver::leaderboardUrl($basePath)) . '">Back to the leaderboard</a></p>';
        }
        $html .= '<ol class="leaderboard team-board">';
        foreach ($standings as $team) {
            $mine = in_array($me, array_column($team['members'], 'user_id'), true);
            $html .= '<li class="' . ($team['rank'] <= 3 && $team['points'] > 0 ? 'top top-' . $team['rank'] : '') . ($mine ? ' me' : '') . '">'
                   . '<span class="lb-rank">' . $team['rank'] . '</span>'
                   . '<span class="lb-who">' . self::h($team['name']) . ($mine ? ' <i>(your team)</i>' : '')
                   . '<small>' . self::countLabel(count($team['members']), 'person') . ' · ' . self::countLabel($team['solved'], 'puzzle') . ' solved</small>';
            if ($team['members'] !== []) {
                $html .= '<span class="team-members">';
                foreach ($team['members'] as $m) {
                    $html .= '<span class="team-member' . ($m['user_id'] === $me ? ' you' : '') . '">' . Avatars::svg($m['avatar'], 26, $m['first_name'])
                           . self::h($m['first_name']) . ' <b>' . $m['points'] . '</b></span>';
                }
                $html .= '</span>';
            }
            $html .= '</span>'
                   . '<span class="lb-points"><b>' . $team['points'] . '</b> ' . ($team['points'] === 1 ? 'point' : 'points') . '</span>'
                   . '</li>';
        }
        return $html . '</ol><p class="small">A team\'s points are its members\' points added together.</p>' . self::pointsRulesHtml();
    }

    /**
     * What every header's menu starts with: the three games, then "Practice",
     * which opens to the two places to practice. $puzzlesUrl is where "Puzzle
     * Practice" goes: a site's own puzzles, or on the main host the list of
     * everyone's sites. (A <details>, so it opens without JavaScript; main.js
     * closes it on a click elsewhere.)
     */
    /**
     * Which algebra course (AlgebraCourses) a person is shown the way to, in the header and among the
     * leaderboards: 'algebra', 'algebra2', or null for neither. A guest ($user null) gets Algebra. Someone signed in gets
     * Algebra when the grade on their account is one of ALGEBRA_GRADES (4th to 7th), whether they are a
     * student, a teacher or an admin, Algebra II above that, and nothing below it (kindergarten to 3rd grade,
     * who are not ready for either); and Algebra II whatever their grade when
     * the class they are looking at has been given the AMC curriculum (which says "eighth grade and up").
     * Both courses stay open to everyone, and each links to the other: this only chooses the link.
     */
    public static function algebraCourseFor(?array $user): ?string {
        if (!$user) {
            return 'algebra';
        }
        $userId = (int)$user['id'];
        $signedIn = UserContext::getLoggedInUserContext();
        $classId = $signedIn !== null && $signedIn->id === $userId ? ClassManagement::viewingClassId() : ClassManagement::classIdOf($userId);
        if (ClassManagement::curriculumOf($classId) === 'amc') {
            return 'algebra2';
        }
        $grade = UserManagement::gradeOf($user);
        return in_array($grade, self::ALGEBRA_GRADES, true) ? 'algebra' : ($grade >= self::ALGEBRA_2_FROM_GRADE ? 'algebra2' : null);
    }

    /**
     * The course that is a person's Lightning Skills Game, where the header's "Lightning Skills" and the
     * "Lightning Levels" board lead: 'lightning1' (First Grade Lightning) for an account in first grade,
     * 'lightning2' (Second Grade Lightning) for one in second, 'lightning3' for one in third, and null for everyone else and for a guest, who get the Lightning Skills Game itself.
     */
    /**
     * For an account whose grade is "Teacher": a button for every game on the lightning engine (the Lightning
     * Skills Game, each grade's Lightning, both Algebras), the one being shown ($current: 'lightning' or a course) marked.
     * '' for everyone else, who have their own grade's.
     */
    public static function sectionsHtml(string $basePath, string $current): string {
        if (!UserManagement::isTeacherGrade(current_user())) {
            return '';
        }
        $sections = ['lightning1' => 0, 'lightning2' => 0, 'lightning3' => 0, 'lightning' => 0, 'algebra' => 0, 'algebra2' => 0];
        $html = '<p class="pg-sets">';
        foreach (array_keys($sections) as $key) {
            $url = $key === 'lightning' ? SiteResolver::lightningGameUrl($basePath) : SiteResolver::algebraUrl($basePath, 0, $key);
            $html .= '<a href="' . self::h($url) . '"' . ($key === $current ? ' aria-current="page"' : '') . '>'
                   . self::h($key === 'lightning' ? 'Lightning Skills Game' : AlgebraCourses::name($key)) . '</a>';
        }
        return $html . '</p>';
    }

    public static function lightningCourseFor(?array $user): ?string {
        return $user ? ([1 => 'lightning1', 2 => 'lightning2', 3 => 'lightning3'][UserManagement::gradeOf($user)] ?? null) : null;
    }

    /** Whether the person looking is shown the way to Algebra (and not to Algebra II). */
    public static function algebraOffered(): bool {
        return self::algebraOfferedTo(current_user());
    }

    /** algebraOffered() for a users row (null: a guest). */
    public static function algebraOfferedTo(?array $user): bool {
        return self::algebraCourseFor($user) === 'algebra';
    }

    private static function gamesNavHtml(string $basePath, string $puzzlesUrl): string {
        $lightning = self::lightningCourseFor(current_user());
        return '<a href="' . self::h($lightning !== null ? SiteResolver::algebraUrl($basePath, 0, $lightning) : SiteResolver::lightningGameUrl($basePath)) . '">Lightning Skills</a>'
             . '<a href="' . self::h(SiteResolver::puzzleGameUrl($basePath)) . '">Puzzles</a>'
             . (self::algebraCourseFor(current_user()) === null ? ''
                : '<a href="' . self::h(SiteResolver::algebraUrl($basePath, 0, self::algebraCourseFor(current_user()))) . '">' . AlgebraCourses::name(self::algebraCourseFor(current_user())) . '</a>')
             . (in_array('practice', self::HIDDEN_LINKS, true) ? ''
                : '<details class="nav-menu"><summary>Practice</summary><div class="nav-menu-list">'
                . '<a href="' . self::h($puzzlesUrl) . '">Puzzle Practice</a>'
                . '<a href="' . self::h(SiteResolver::lightningUrl($basePath)) . '">Lightning Skills Practice</a>'
                . '</div></details>');
    }

    /**
     * A page that is the same on every site (a leaderboard, lightning
     * arithmetic), shown on the main site outside any child's site.
     * $boardHtml is the page's content.
     */
    public static function leaderboardPage(string $boardHtml, string $title = 'Leaderboard', string $headerExtraHtml = ''): void {
        $appTitle = Settings::siteTitle();
        echo self::headHtml($title . ' · ' . $appTitle);
        echo '<header class="site-header"><a class="brand" href="/"><b aria-hidden="true">✦</b> ' . self::h($appTitle) . '</a>'
           . self::accountLinksHtml()
           . '<nav class="site-nav">' . self::gamesNavHtml('', '/puzzles/') . '<a href="/leaderboard/">Leaderboard</a></nav>' . $headerExtraHtml . '</header>';
        echo '<main class="site-main">' . self::newTrophiesHtml(TrophyManagement::takeFlash()) . $boardHtml . '</main>';
        // Signed out here only on the games a guest may play (the Lightning Skills Game, Algebra, the Puzzle Game).
        echo '<footer class="site-footer"><span>' . self::h($appTitle) . '</span><span class="site-footer-links">'
           . (current_user() ? '<a href="/manage/">Manage</a><a href="/logout.php">Log out</a>' : '<a href="/login.php">Log in</a>') . '</span></footer>';
        echo ApplicationUI::jsScript('/main.js') . '</body></html>';
    }

    /**
     * The main site's front page: just three big buttons, to the three games:
     * "Lightning Math" (the Lightning Skills Game), "Puzzle Math" (the Puzzle Game) and "Algebra".
     * Practice (the children's puzzle sites, lightning practice) is reached from the header of any game page.
     * No links in the header: the buttons are the page.
     */
    public static function frontPage(): void {
        $appTitle = Settings::siteTitle();
        echo self::headHtml($appTitle);
        echo '<header class="site-header"><a class="brand" href="/"><b aria-hidden="true">✦</b> ' . self::h($appTitle) . '</a>' . self::accountLinksHtml() . '</header>';
        echo '<main class="site-main front">' . self::newTrophiesHtml(TrophyManagement::takeFlash());
        // The storm: a dragon, a unicorn and a bolt of lightning behind the title, an ice cream in each bottom corner
        // (the stars are sprinkles). Decoration only.
        echo '<div class="front-hero"><div class="front-sky" aria-hidden="true">'
           . '<svg class="front-bolt" viewBox="0 0 120 260"><path d="M78 0 18 138h38L30 260l76-156H66L96 0z"/></svg>'
           . '<span class="front-dragon">🐉</span><span class="front-unicorn">🦄</span>'
           . '<span class="front-ice front-ice-left">🍦</span><span class="front-ice front-ice-right">🍨</span>'
           . '<i></i><i></i><i></i><i></i><i></i><i></i></div>'
           . '<h1>' . self::h($appTitle) . '</h1>'
           . '<p class="front-tagline">A scoop of puzzles. A bolt of lightning.</p></div>';
        echo '<nav class="front-buttons" aria-label="Where to go">'
           . '<a class="front-game" href="' . self::h(SiteResolver::lightningGameUrl('')) . '"><em aria-hidden="true">⚡</em><b>Lightning Math</b><span>Learn the tricks one level at a time.</span></a>'
           . '<a class="front-puzzle-game" href="' . self::h(SiteResolver::puzzleGameUrl('')) . '"><em aria-hidden="true">🧩</em><b>Puzzle Math</b><span>A new kind of puzzle on every level.</span></a>'
           . '<a class="front-algebra" href="' . self::h(SiteResolver::algebraUrl('')) . '"><em aria-hidden="true">🧮</em><b>Algebra</b><span>From your first x to the quadratic formula.</span></a>'
           . '</nav>';
        echo '</main>';
        echo '<footer class="site-footer"><span>' . self::h($appTitle) . '</span><span class="site-footer-links">';
        if (current_user()) {
            echo '<a href="/leaderboard/">Leaderboard</a><a href="/manage/">Manage</a><a href="/logout.php">Log out</a>';
        } else {
            echo '<a href="/login.php">Log in</a>';
        }
        echo '</span></footer>' . ApplicationUI::jsScript('/main.js') . '</body></html>';
    }

    /**
     * What someone sees on their own site's front page: "Welcome, Mika!" over the storm of the main front page,
     * a button for each of their games saying how far they are in it (their own: First Grade Lightning for a
     * first grader, their grade's puzzles, Algebra or Algebra II), and what they have done so far in numbers.
     * @param array $user their users row
     */
    public static function welcomeHtml(array $user, string $basePath): string {
        $userId = (int)$user['id'];
        $lightningCourse = self::lightningCourseFor($user);
        $lightning = $lightningCourse !== null ? LightningManagement::algebraProgress($userId, $lightningCourse) : LightningManagement::gameProgress($userId);
        $puzzleSet = PuzzleGameManagement::curriculaFor($user)[0];
        $puzzles = LightningManagement::puzzleGameProgress($userId, $puzzleSet);
        $algebraCourse = self::algebraCourseFor($user);
        $algebra = $algebraCourse !== null ? LightningManagement::algebraProgress($userId, $algebraCourse) : null;      // none below 4th grade
        $rounds = LightningManagement::roundsFinished($userId, $lightningCourse);
        $trophies = count(array_filter(TrophyManagement::shelfFor($userId), static fn(array $t): bool => !empty($t['won'])));

        $done = static fn(array $progress): string => $progress['done'] . ' of ' . count($progress['levels']) . ' levels done';
        $button = static fn(string $class, string $url, string $sign, string $name, array $progress): string =>
            '<a class="' . $class . '" href="' . self::h($url) . '"><em aria-hidden="true">' . $sign . '</em><b>' . self::h($name) . '</b><span>' . $done($progress) . '</span></a>';
        $stat = static fn(int $n, string $one, string $many): string => '<li><b>' . $n . '</b> ' . ($n === 1 ? $one : $many) . '</li>';

        return '<div class="front welcome">'
             . '<div class="front-hero"><div class="front-sky" aria-hidden="true">'
             . '<svg class="front-bolt" viewBox="0 0 120 260"><path d="M78 0 18 138h38L30 260l76-156H66L96 0z"/></svg>'
             . '<span class="front-dragon">🐉</span><span class="front-unicorn">🦄</span>'
             . '<span class="front-ice front-ice-left">🍦</span><span class="front-ice front-ice-right">🍨</span>'
             . '<i></i><i></i><i></i><i></i><i></i><i></i></div>'
             . '<h1>Welcome, ' . self::h($user['first_name'] ?? '') . '!</h1>'
             . '<p class="front-tagline">What will you play today?</p></div>'
             . '<nav class="front-buttons' . ($algebra === null ? ' front-buttons-two' : '') . '" aria-label="Your games">'
             . $button('front-game', $lightningCourse !== null ? SiteResolver::algebraUrl($basePath, 0, $lightningCourse) : SiteResolver::lightningGameUrl($basePath), '⚡', 'Lightning Math', $lightning)
             . $button('front-puzzle-game', SiteResolver::puzzleGameUrl($basePath), '🧩', 'Puzzle Math', $puzzles)
             . ($algebra !== null ? $button('front-algebra', SiteResolver::algebraUrl($basePath, 0, $algebraCourse), '🧮', AlgebraCourses::name($algebraCourse), $algebra) : '')
             . '</nav>'
             . '<section class="welcome-stats" aria-label="What you have done so far"><h2>So far</h2><ul>'
             . $stat($rounds, 'lightning round finished', 'lightning rounds finished')
             . $stat($lightning['done'], 'lightning level done', 'lightning levels done')
             . $stat($puzzles['done'], 'puzzle level done', 'puzzle levels done')
             . ($algebra !== null ? $stat($algebra['done'], 'algebra level done', 'algebra levels done') : '')
             . $stat($trophies, 'trophy won', 'trophies won')
             . '</ul></section>'
             . '<p class="welcome-more"><a href="' . self::h(SiteResolver::myPuzzlesUrl($basePath)) . '">My puzzles</a></p></div>';
    }

    /**
     * "Puzzles" on the main site (/puzzles/): a link to every public site.
     * @param array $sites rows from SiteManagement::listPublicSitesForDirectory()
     */
    public static function directoryPage(array $sites): void {
        $appTitle = Settings::siteTitle();
        echo self::headHtml($appTitle);
        echo '<header class="site-header"><a class="brand" href="/"><b aria-hidden="true">✦</b> ' . self::h($appTitle) . '</a>'
           . self::accountLinksHtml()
           . '<nav class="site-nav">' . self::gamesNavHtml('', '/puzzles/') . '<a href="/leaderboard/">Leaderboard</a></nav>' . $headerExtraHtml . '</header>';
        echo '<main class="site-main">';
        echo '<h1>' . self::h($appTitle) . '</h1>';
        echo '<p>Puzzles written by kids, for anyone who enjoys figuring things out. Pick a site, grab a pencil and some scrap paper, and try one.</p>';
        if ($sites === []) {
            echo '<p class="empty">The first puzzles are on their way.</p>';
        } else {
            $grades = UserManagement::gradesByUser();
            echo '<ul class="site-list">';
            foreach ($sites as $s) {
                $by = trim((string)($s['first_name'] ?? ''));
                $count = (int)$s['published_count'];
                $trophies = (int)($s['trophy_count'] ?? 0);
                $grade = UserManagement::gradeLabel($grades[(int)$s['user_id']] ?? UserManagement::DEFAULT_GRADE);
                echo '<li class="site-card">' . Avatars::svg((string)($s['avatar'] ?? ''), 64, $by)
                   . '<p><a class="site-name" href="' . self::h(SiteResolver::publicHomeUrl($s)) . '">' . self::h($s['title']) . '</a><br>'
                   . '<span class="site-by">' . ($by !== '' ? 'by ' . self::h($by) . ' · ' : '') . self::h($grade) . ' · '
                   . ($count > 0 ? self::countLabel($count, 'puzzle') : 'no puzzles yet')
                   . ($trophies > 0 ? ' · ' . self::countLabel($trophies, 'trophy') : '') . '</span>'
                   . (trim((string)$s['tagline']) !== '' ? '<br>' . self::h($s['tagline']) : '')
                   . '</p></li>';
            }
            echo '</ul>';
        }
        echo '</main>';
        echo '<footer class="site-footer"><span>' . self::h($appTitle) . '</span><span class="site-footer-links">';
        if (current_user()) {
            echo '<a href="/manage/">Manage</a><a href="/logout.php">Log out</a>';
        } else {
            echo '<a href="/login.php">Log in</a>';
        }
        echo '</span></footer></body></html>';
    }

    /** A complete, styled "not found" page (also used for private sites). */
    public static function notFoundPage(?array $site, string $basePath, string $message): void {
        http_response_code(404);
        $title = $site ? (string)$site['title'] : Settings::siteTitle();
        echo self::headHtml('Not found · ' . $title, $site ? '<style>' . self::accentStyle($site) . '</style>' : '');
        echo '<main class="site-main not-found">';
        echo '<p class="not-found-code">404</p><h1>' . self::h($message) . '</h1>';
        echo '<p><a href="' . self::h($site ? SiteResolver::homeUrl($basePath) : SiteResolver::directoryUrl()) . '">' . ($site ? 'Back to ' . self::h($title) : 'See all the puzzle sites') . '</a></p>';
        echo '</main></body></html>';
    }
}
