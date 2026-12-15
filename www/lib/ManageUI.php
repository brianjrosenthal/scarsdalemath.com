<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/UserManagement.php';
require_once __DIR__ . '/SiteManagement.php';
require_once __DIR__ . '/SiteResolver.php';
require_once __DIR__ . '/Avatars.php';

/**
 * Helpers shared by the pages about a person's home page and look: whose it
 * is, form round-tripping, and the reusable fragments (Markdown editor, the
 * colour and picture pickers).
 */
final class ManageUI {

    /**
     * The user whose content this page manages. Admins may pass ?user_id= to
     * work on someone else's site; everyone else always gets themselves.
     * Exits with 403/404 when the request is not allowed.
     */
    public static function targetUser(?string $requestedUserId): array {
        $me = current_user();
        $requested = (int)($requestedUserId ?? 0);
        if ($requested <= 0 || $requested === (int)$me['id']) {
            return $me;
        }
        if (empty($me['is_admin'])) {
            http_response_code(403);
            die('You can only change your own pages.');
        }
        $user = UserManagement::findById($requested);
        if (!$user) {
            http_response_code(404);
            die('User not found.');
        }
        return $user;
    }

    /** "?user_id=N" when managing someone other than the current user, else ''. */
    public static function userParam(int $userId): string {
        $me = current_user();
        return ((int)$me['id'] === $userId) ? '' : '?user_id=' . $userId;
    }

    /** Where the pages about one person's home page go back to: the account's admin page, or for the person themself the front page. */
    public static function dashboardUrl(int $userId): string {
        $me = current_user();
        return !empty($me['is_admin']) ? '/admin/user_edit.php?id=' . $userId : '/';
    }

    // ---- form round-tripping ---------------------------------------------

    /**
     * Keep a failed form's data (which may include long Markdown) in the
     * session for the redirect back, instead of the query string.
     */
    public static function stashForm(string $key, array $data, string $error): void {
        $_SESSION['form_' . $key] = ['data' => $data, 'err' => $error];
    }

    /** @return array{data:array,err:?string} */
    public static function takeForm(string $key): array {
        $stash = $_SESSION['form_' . $key] ?? null;
        unset($_SESSION['form_' . $key]);
        if (!is_array($stash)) {
            return ['data' => [], 'err' => null];
        }
        return ['data' => (array)($stash['data'] ?? []), 'err' => (string)($stash['err'] ?? '') ?: null];
    }

    /** The validated in-context return URL from ?next= / POST next, or $default. */
    public static function nextOr(string $default): string {
        $next = validate_relative_next_path($_POST['next'] ?? $_GET['next'] ?? '');
        return $next !== '' ? $next : $default;
    }

    public static function nextInputHtml(): string {
        $next = validate_relative_next_path($_GET['next'] ?? '');
        return $next !== '' ? '<input type="hidden" name="next" value="' . h($next) . '">' : '';
    }

    /** "&next=..." to forward the current next= to another page's link. */
    public static function nextParam(): string {
        $next = validate_relative_next_path($_GET['next'] ?? '');
        return $next !== '' ? '&next=' . urlencode($next) : '';
    }

    /** $url with query parameters appended (after any it already has) and an optional #fragment. */
    public static function urlWith(string $url, array $params, string $fragment = ''): string {
        $query = http_build_query($params);
        if ($query !== '') {
            $url .= (strpos($url, '?') === false ? '?' : '&') . $query;
        }
        return $fragment !== '' ? $url . '#' . $fragment : $url;
    }

    // ---- fragments --------------------------------------------------------

    public static function markdownFieldHtml(string $name, string $label, string $value, string $hint = '', ?string $id = null, int $rows = 10): string {
        // $id must be unique per page; pass one when several fields share $name.
        $id = 'md_' . preg_replace('/[^a-z0-9_]/i', '_', $id ?? $name);
        return '<div class="md-field"><label for="' . h($id) . '">' . h($label)
             . ($hint !== '' ? ' <span class="hint">' . h($hint) . '</span>' : '') . '</label>'
             . '<textarea class="markdown" id="' . h($id) . '" name="' . h($name) . '" rows="' . $rows . '" data-markdown-field>' . h($value) . '</textarea>'
             . '<div class="md-toolbar"><button type="button" class="button small" data-md-preview-for="' . h($id) . '">Preview</button>'
             . '<span class="small">Markdown: **bold**, *italics*, # headings, - lists, [links](https://…)</span></div>'
             . '<div class="md-preview prose" id="' . h($id) . '_preview" aria-live="polite"></div></div>';
    }

    /**
     * Radio buttons for the site's colour scheme (SiteManagement::ACCENTS),
     * each a small sample of the page: its paper, its ink and its accent.
     */
    public static function schemePickerHtml(string $selected): string {
        $html = '<div class="scheme-picker">';
        foreach (SiteManagement::ACCENTS as $key => $scheme) {
            $html .= '<label class="scheme-option" style="--swatch:' . h($scheme['color'][0]) . ';--swatch-paper:' . h($scheme['paper'][0]) . ';--swatch-ink:' . h($scheme['ink'][0]) . '">'
                   . '<input type="radio" name="accent_color" value="' . h($key) . '"' . ($selected === $key ? ' checked' : '') . '>'
                   . '<span class="scheme-swatch" aria-hidden="true"><b>&#10022;</b> Aa</span>'
                   . '<span class="scheme-label">' . h($scheme['label']) . '</span></label>';
        }
        return $html . '</div>';
    }

    /** Radio buttons for the user's picture (Avatars::OPTIONS). */
    public static function avatarPickerHtml(string $selected): string {
        $html = '<div class="avatar-picker">';
        foreach (array_keys(Avatars::OPTIONS) as $key) {
            $html .= '<label class="avatar-option" title="' . h(Avatars::label($key)) . '">'
                   . '<input type="radio" name="avatar" value="' . h($key) . '"' . ($selected === $key ? ' checked' : '') . ' required>'
                   . Avatars::svg($key, 84, '', Avatars::label($key)) . '</label>';
        }
        return $html . '</div>';
    }
}
