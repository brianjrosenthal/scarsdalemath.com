<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../settings.php';
require_once __DIR__ . '/SiteManagement.php';
require_once __DIR__ . '/SiteResolver.php';

/**
 * Page chrome for the class, parent, profile and admin pages: the same header
 * as the rest of the site (SiteUI's), and the form pieces they share.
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
     *   'url'          who to ask in place of admin/user_search_eval.php (same answer: {ok, people: [{id, name, detail}]})
     *   'submit'       true: send the form as soon as someone is chosen (or the box is emptied)
     */
    public static function userPickerHtml(string $name, array $options = []): string {
        $placeholder = (string)($options['placeholder'] ?? 'Type a name');
        $selected = $options['selected'] ?? null;
        $query = array_filter([
            'not_teaching' => (int)($options['not_teaching'] ?? 0),
            'not_home' => (int)($options['not_home'] ?? 0),
        ]);
        $url = (string)($options['url'] ?? '/admin/user_search_eval.php' . ($query !== [] ? '?' . http_build_query($query) : ''));
        return '<span class="user-picker" data-user-picker data-url="' . h($url) . '"'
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

    /** The pages of the Admin menu, in the row under the header of every admin page. */
    private const ADMIN_PAGES = [
        ['path' => '/admin/users.php', 'label' => 'Users', 'also' => ['user_add.php', 'user_edit.php']],
        ['path' => '/admin/classes.php', 'label' => 'Classes', 'also' => ['class_edit.php']],
        ['path' => '/admin/recent_activity.php', 'label' => 'Recent Activity', 'also' => []],
        ['path' => '/admin/sites.php', 'label' => 'Home pages', 'also' => []],
        ['path' => '/admin/party_preview.php', 'label' => 'End-of-level party', 'also' => []],
        ['path' => '/admin/settings.php', 'label' => 'Settings', 'also' => []],
        ['path' => '/admin/migrations.php', 'label' => 'Migrations', 'also' => []],
        ['path' => '/admin/activity_log.php', 'label' => 'Activity Log', 'also' => []],
        ['path' => '/admin/email_log.php', 'label' => 'Email Log', 'also' => []],
    ];

    /**
     * Page shell of the class, parent, profile and admin pages: the same header as every other page of the site
     * (SiteUI: the name, which goes to the front page of the address we are on; the account links; the games),
     * and on an admin page a row of the admin pages under it. Content renders inside <main>.
     */
    public static function headerHtml(string $title): void {
        require_once __DIR__ . '/SiteUI.php';
        $u = current_user();
        $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
        $siteTitle = Settings::siteTitle();

        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
        echo '<title>' . h($title) . ' · ' . h($siteTitle) . '</title>';
        echo self::cssLink('/site.css') . self::cssLink('/manage.css');
        echo '</head><body class="site manage">';
        echo '<header class="site-header"><a class="brand" href="/"><b aria-hidden="true">✦</b> ' . h($siteTitle) . '</a>';
        if ($u) {
            echo SiteUI::accountLinksHtml();
            echo SiteUI::navHtml();
            if (!empty($u['is_admin']) && strpos($script, '/admin/') === 0) {
                echo '<nav class="admin-nav" aria-label="Admin">';
                foreach (self::ADMIN_PAGES as $item) {
                    $active = in_array(basename($script), [basename($item['path']), ...$item['also']], true);
                    echo '<a href="' . h($item['path']) . '"' . ($active ? ' aria-current="page"' : '') . '>' . h($item['label']) . '</a>';
                }
                echo '</nav>';
            }
        }
        echo '</header><main class="site-main">';
        // Someone who cannot send these pages' forms yet is told so before they fill one in.
        if ($u && (strpos($script, '/manage/') === 0 || strpos($script, '/admin/') === 0)) {
            require_once __DIR__ . '/UserManagement.php';
            if (!UserManagement::hasStrongPassword($u)) {
                echo '<p class="notice">You can look around, but before you can change anything here you need a stronger password. '
                   . '<a href="/profile/strong_password.php"><b>Create a stronger password</b></a></p>';
            }
        }
    }

    public static function footerHtml(): void {
        echo '</main><footer class="site-footer"><span>' . h(Settings::siteTitle()) . '</span><span class="site-footer-links">'
           . (current_user() ? '<a href="/profile/look.php">My look</a><a href="/profile/change_password.php">Change password</a><a href="/logout.php">Log out</a>' : '<a href="/login.php">Log in</a>')
           . '</span></footer>' . self::jsScript('/main.js') . '</body></html>';
    }
}
