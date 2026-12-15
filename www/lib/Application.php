<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

class Application {
    private static bool $initialized = false;

    /**
     * Nobody changes anything on the class, parent and admin pages with a weak password: a form sent (POST) to
     * anything under /manage/ or /admin/ by an account that has not set a strong password through an emailed
     * link (UserManagement::hasStrongPassword) is stopped here, before the page runs. An AJAX endpoint is told
     * why in JSON; anything else goes to /profile/strong_password.php, which sends the link. Looking at those
     * pages, the games and a person's own profile are not affected.
     */
    private static function requireStrongPassword(): void {
        $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
        if (PHP_SAPI === 'cli' || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
            || (strpos($script, '/manage/') !== 0 && strpos($script, '/admin/') !== 0)) {
            return;
        }
        require_once __DIR__ . '/UserManagement.php';
        $user = current_user();
        if ($user === null || UserManagement::hasStrongPassword($user)) {
            return;
        }
        if (substr($script, -9) === '_ajax.php') {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['ok' => false, 'error' => 'Before you can change anything, create a stronger password: open "Create a stronger password" at the top of the page.']);
        } else {
            header('Location: /profile/strong_password.php?stopped=1');
        }
        exit;
    }

    public static function init(): void {
        if (self::$initialized) {
            return;
        }

        // {name}.<main host> is a class's own address when {name} is a class code (ClassManagement::findByHost):
        // the site answers there as on the main host. Any other such hostname is one where a child's site used to
        // be served, and goes to the main host (SiteResolver::retiredSubdomainUrl): a page of that child's site
        // to /{slug}/..., anything else to the same address.
        require_once __DIR__ . '/ClassManagement.php';
        if (PHP_SAPI !== 'cli' && ClassManagement::ofRequestHost() === null) {
            require_once __DIR__ . '/SiteResolver.php';
            $throughSiteRouter = basename((string)($_SERVER['SCRIPT_NAME'] ?? '')) === 'public_site.php';
            $to = SiteResolver::retiredSubdomainUrl(request_host(), SiteResolver::mainHost(),
                $throughSiteRouter ? (string)($_GET['path'] ?? '') : null, (string)($_SERVER['REQUEST_URI'] ?? '/'));
            if ($to !== null) {
                header('Location: ' . $to, true, 302);
                exit;
            }
        }

        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // All "today" logic (due pills, email schedules) runs in the app's
        // timezone, not the server's (the CLI runner does the same).
        try {
            require_once __DIR__ . '/../settings.php';
            date_default_timezone_set(Settings::timezone());
        } catch (\Throwable $e) {
            // Settings table unavailable (e.g. mid-install): keep server default.
        }

        self::requireStrongPassword();

        self::$initialized = true;
    }
}
