<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../settings.php';
require_once __DIR__ . '/SiteManagement.php';
require_once __DIR__ . '/SiteResolver.php';

/**
 * Page chrome for the authoring/admin side of the app (everything except the
 * public sites, which SiteUI renders): the top bar with brand, nav, the Admin
 * dropdown and the profile menu, and the <main> wrapper.
 */
class ApplicationUI {

    /**
     * Generate a cache-busted URL for a static resource
     */
    public static function staticResourceUrl(string $path): string {
        $filePath = __DIR__ . '/../' . ltrim($path, '/');
        $version = @filemtime($filePath);
        if (!$version) {
            $version = date('Ymd');
        }
        return $path . '?v=' . $version;
    }

    /**
     * Generate a complete CSS link tag with cache-busting
     */
    public static function cssLink(string $path): string {
        $url = self::staticResourceUrl($path);
        return '<link rel="stylesheet" href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Generate a complete JS script tag with cache-busting
     */
    /**
     * A box to find one person by typing part of their name, in place of a
     * list of every account: it sets a hidden field named $name to the
     * person's id. Admin pages only (it asks admin/user_search_eval.php as
     * the admin types; the script is "user picker" in main.js).
     *
     * @param array $options
     *   'placeholder'  the words in the empty box
     *   'label'        its name for screen readers (default: the placeholder)
     *   'required'     true: the form cannot be sent without someone chosen
     *   'selected'     ['id' => int, 'name' => string]: who is chosen to begin with
     *   'not_teaching' a class id: do not offer the people who already teach it
     *   'not_home'     a class id: do not offer the people whose own class it is
     *   'submit'       true: send the form as soon as someone is chosen (or the box is emptied)
     */
    public static function userPickerHtml(string $name, array $options = []): string {
        $placeholder = (string)($options['placeholder'] ?? 'Type a name');
        $selected = $options['selected'] ?? null;
        $query = array_filter([
            'not_teaching' => (int)($options['not_teaching'] ?? 0),
            'not_home' => (int)($options['not_home'] ?? 0),
        ]);
        return '<span class="user-picker" data-user-picker data-url="/admin/user_search_eval.php' . ($query !== [] ? '?' . h(http_build_query($query)) : '') . '"'
             . (!empty($options['required']) ? ' data-required' : '') . (!empty($options['submit']) ? ' data-submit' : '') . '>'
             . '<input type="text" class="user-picker-text" value="' . h((string)($selected['name'] ?? '')) . '" placeholder="' . h($placeholder) . '"'
             . ' aria-label="' . h((string)($options['label'] ?? $placeholder)) . '" autocomplete="off" autocapitalize="off" spellcheck="false" role="combobox" aria-expanded="false" aria-autocomplete="list">'
             . '<input type="hidden" name="' . h($name) . '" value="' . (isset($selected['id']) ? (int)$selected['id'] : '') . '">'
             . '<ul class="user-picker-list" role="listbox" hidden></ul>'
             . '</span>';
    }

    public static function jsScript(string $path): string {
        $url = self::staticResourceUrl($path);
        return '<script src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"></script>';
    }

    /**
     * Page shell: top bar with the brand, main nav, admin menu and profile
     * menu; content renders inside <main>.
     */
    public static function headerHtml(string $title): void {
        $u = current_user();
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $siteTitle = Settings::siteTitle();

        $mySite = $u ? SiteManagement::findByUserId((int)$u['id']) : null;

        echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
        echo '<title>' . h($title) . ' - ' . h($siteTitle) . '</title>';
        echo self::cssLink('/styles.css');
        echo '</head><body>';

        if ($u) {
            $navItems = [
                ['path' => '/manage/', 'label' => 'My Puzzles', 'prefixes' => ['/manage/']],
            ];
            // A teacher's way to their class: its students and their passwords.
            require_once __DIR__ . '/ClassManagement.php';
            $teaching = count(ClassManagement::classesTaughtBy((int)$u['id']));
            if ($teaching > 0) {
                $navItems[] = ['path' => '/manage/class.php', 'label' => $teaching > 1 ? 'My Classes' : 'My Class', 'prefixes' => ['/manage/class', '/manage/student_edit', '/manage/contest']];
            }
            if ($mySite) {
                $navItems[] = ['path' => SiteResolver::publicHomeUrl($mySite), 'label' => 'View My Site', 'prefixes' => []];
            }

            echo '<header class="topbar">';
            echo '<a class="brand" href="/manage/"><span class="brand-mark" aria-hidden="true">&#10022;</span> ' . h($siteTitle) . '</a>';

            echo '<nav class="topnav">';
            foreach ($navItems as $item) {
                $active = false;
                foreach ($item['prefixes'] as $prefix) {
                    if (strpos($script, $prefix) === 0) { $active = true; break; }
                }
                echo '<a href="' . h($item['path']) . '"' . ($active ? ' class="active"' : '') . '>' . h($item['label']) . '</a>';
            }

            if (!empty($u['is_admin'])) {
                $inAdmin = strpos($script, '/admin/') === 0;
                $adminItems = [
                    ['path' => '/admin/users.php', 'label' => 'Users'],
                    ['path' => '/admin/sites.php', 'label' => 'Sites'],
                    ['path' => '/admin/classes.php', 'label' => 'Classes'],
                    ['path' => '/admin/reset.php', 'label' => 'Reset points and leaderboards'],
                    ['path' => '/admin/puzzle_requests.php', 'label' => 'Puzzle requests'],
                    ['path' => '/admin/cleanup.php', 'label' => 'Clean up puzzles'],
                    ['path' => '/admin/party_preview.php', 'label' => 'End-of-level party'],
                    ['path' => '/admin/settings.php', 'label' => 'Settings'],
                    ['path' => '/admin/migrations.php', 'label' => 'Migrations'],
                    ['path' => '/admin/activity_log.php', 'label' => 'Activity Log'],
                    ['path' => '/admin/email_log.php', 'label' => 'Email Log'],
                ];
                $adminLinks = '';
                foreach ($adminItems as $item) {
                    $active = $inAdmin && basename(parse_url($item['path'], PHP_URL_PATH)) === basename($script);
                    $adminLinks .= '<a href="' . h($item['path']) . '" role="menuitem"' . ($active ? ' class="active"' : '') . '>' . h($item['label']) . '</a>';
                }
                echo '<span class="menu-wrap">'
                   . '<button type="button" id="adminToggle" class="topnav-toggle' . ($inAdmin ? ' active' : '') . '" aria-expanded="false" aria-controls="adminMenu">Admin &#9662;</button>'
                   . '<span id="adminMenu" class="popup-menu hidden" role="menu" aria-hidden="true">' . $adminLinks . '</span>'
                   . '</span>';
            }
            echo '</nav>';

            echo '<div class="topbar-right">';
            $initials = strtoupper((string)substr((string)($u['first_name'] ?? ''), 0, 1) . (string)substr((string)($u['last_name'] ?? ''), 0, 1));
            $name = trim((string)($u['first_name'] ?? '') . ' ' . (string)($u['last_name'] ?? ''));
            echo '<span class="menu-wrap">'
               . '<button type="button" id="profileToggle" class="avatar" aria-expanded="false" aria-controls="profileMenu" title="' . h($name) . '" aria-label="Account menu for ' . h($name) . '">' . h($initials) . '</button>'
               . '<span id="profileMenu" class="popup-menu popup-menu-right hidden" role="menu" aria-hidden="true">'
               .   '<a href="/profile/look.php" role="menuitem">My look</a>'
               .   '<a href="/profile/change_password.php" role="menuitem">Change Password</a>'
               .   '<a href="/logout.php" role="menuitem">Logout</a>'
               . '</span>'
               . '</span>';
            echo '</div>';
            echo '</header>';

            echo '<div class="content"><main>';
        } else {
            echo '<header class="topbar"><a class="brand" href="/"><span class="brand-mark" aria-hidden="true">&#10022;</span> ' . h($siteTitle) . '</a></header>';
            echo '<div class="content"><main>';
        }
    }

    public static function footerHtml(): void {
        echo '</main></div>' . self::jsScript('/main.js') . '</body></html>';
    }
}
