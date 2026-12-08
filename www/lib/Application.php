<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

class Application {
    private static bool $initialized = false;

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

        self::$initialized = true;
    }
}
