-- Stronger passwords for the people who can change things.
--
-- users.strong_password_at: when the account last set a strong password
-- (UserManagement::strongPasswordProblem) through a link sent to its email
-- address; NULL = never, or a weaker one has been set since. Until it is set,
-- the account cannot send a form on the class, parent and admin pages
-- (Application::init() stops every POST under /manage/ and /admin/ and sends
-- the person to /profile/strong_password.php).
--
-- Before this is applied nothing is stopped: the site works as it did.

ALTER TABLE users
  ADD COLUMN strong_password_at DATETIME DEFAULT NULL COMMENT 'When a strong password was last set through an emailed link; NULL = not yet' AFTER password_hash;
