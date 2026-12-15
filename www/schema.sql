-- Math Puzzles (scarsdalemath.com) application schema
-- Create the database, then load this file. This file always represents the
-- complete current schema; migrations in db_migrations/ exist only to upgrade
-- older production installations.
SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- ===== Users =====
-- Email is the login identifier. An empty password_hash means the user cannot
-- sign in yet (admin-created accounts gain a password via the emailed
-- activation link). A NULL email marks an account that exists only to own a
-- site until an admin gives it an address (see deploy/seed-eve.sql).
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(255) DEFAULT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL DEFAULT '',
  strong_password_at DATETIME DEFAULT NULL COMMENT 'When a strong password was last set through an emailed link; NULL = not yet',
  is_admin TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'App administrator',
  email_verify_token VARCHAR(64) DEFAULT NULL,
  email_verified_at DATETIME DEFAULT NULL,
  avatar VARCHAR(30) NOT NULL DEFAULT '' COMMENT 'Key of the picture the user chose (lib/Avatars.php); empty = not chosen yet',
  grade TINYINT NOT NULL DEFAULT 4 COMMENT 'School grade: 0 = kindergarten, 1-12, 13 = Teacher, 14 = Parent (UserManagement::GRADES)',
  lightning_course VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'Which lightning game the header leads to; empty = by grade',
  puzzle_curriculum VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'Which Puzzle Game set is theirs (PuzzleGameSkills::CURRICULA); empty = by class, then grade',
  algebra_course VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'algebra, algebra2 or none; empty = by grade',
  password_reset_token_hash CHAR(64) DEFAULT NULL,
  password_reset_expires_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE INDEX idx_users_email_verify_token ON users(email_verify_token);
CREATE INDEX idx_users_pwreset_expires ON users(password_reset_expires_at);

-- ===== Settings key-value table =====
CREATE TABLE settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  key_name VARCHAR(191) NOT NULL UNIQUE,
  value LONGTEXT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO settings (key_name, value) VALUES
  ('site_title', 'Math Puzzles'),
  ('timezone', 'America/New_York'),
  ('site_base_url', 'https://scarsdalemath.com')
ON DUPLICATE KEY UPDATE value=VALUES(value);

-- ===== Activity Log =====
-- Every write action and login is recorded here (see docs/php-guidelines.md).
CREATE TABLE activity_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  user_id INT NULL,
  action_type VARCHAR(64) NOT NULL,
  json_metadata LONGTEXT NULL,
  CONSTRAINT fk_activity_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE INDEX idx_al_created_at ON activity_log(created_at);
CREATE INDEX idx_al_user_id ON activity_log(user_id);
CREATE INDEX idx_al_action_type ON activity_log(action_type);

-- ===== Email Log =====
CREATE TABLE emails_sent (
  id INT AUTO_INCREMENT PRIMARY KEY,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  sent_by_user_id INT NULL,
  to_email VARCHAR(255) NOT NULL,
  to_name VARCHAR(255) DEFAULT NULL,
  cc_email VARCHAR(255) DEFAULT NULL,
  subject VARCHAR(500) NOT NULL,
  body_html LONGTEXT NOT NULL,
  success TINYINT(1) NOT NULL DEFAULT 0,
  error_message TEXT DEFAULT NULL,
  CONSTRAINT fk_emails_sent_user FOREIGN KEY (sent_by_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE INDEX idx_emails_sent_created_at ON emails_sent(created_at);
CREATE INDEX idx_emails_sent_user_id ON emails_sent(sent_by_user_id);
CREATE INDEX idx_emails_sent_to_email ON emails_sent(to_email);
CREATE INDEX idx_emails_sent_success ON emails_sent(success);

-- ===== Schema migrations =====
-- Which db_migrations/*.sql files have been applied (by Admin -> Migrations or
-- db_migrations/migrate.sh). A fresh install loads this file instead, so the
-- migrations that this file already contains are recorded as applied below.
CREATE TABLE schema_migrations (
  filename VARCHAR(255) NOT NULL PRIMARY KEY,
  applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO schema_migrations (filename) VALUES
  ('001_initial_schema.sql'),
  ('002_puzzle_generations.sql'),
  ('003_answers_trophies_avatars.sql'),
  ('004_teams.sql'),
  ('005_user_grade.sql'),
  ('006_lightning_rounds.sql'),
  ('007_classes.sql'),
  ('008_site_names_per_class.sql'),
  ('009_class_teachers.sql'),
  ('010_class_curriculum.sql'),
  ('011_team_contests.sql'),
  ('012_parents_and_defaults.sql'),
  ('013_strong_password.sql');

-- ===== Sites =====
-- One public puzzle site per user: its branding and About page, the slug that
-- serves it at /{slug}/ on its class's address ({class code}.<main host>) and on the main host, and the
-- optional custom domain (e.g. puzzles.example.org) that serves it at /. Admins set slug and domain;
-- the owner edits everything else.
CREATE TABLE sites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  slug VARCHAR(50) NOT NULL COMMENT 'Unique within the owner''s class (SiteManagement), not across the table',
  domain VARCHAR(255) DEFAULT NULL UNIQUE COMMENT 'Lowercase hostname, no scheme or port; NULL = no custom domain',
  title VARCHAR(150) NOT NULL,
  tagline VARCHAR(255) NOT NULL DEFAULT '',
  about_markdown LONGTEXT NOT NULL,
  accent_color VARCHAR(20) NOT NULL DEFAULT 'rust' COMMENT 'Palette key, see SiteManagement::ACCENTS',
  is_public TINYINT(1) NOT NULL DEFAULT 1 COMMENT '0 = only the owner/admin can view the site',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_sites_slug (slug),
  CONSTRAINT fk_sites_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===== Puzzles =====
-- The posts of a child's site. A puzzle is the question plus an optional
-- hint, solution and "go further" follow-up, each in Markdown. Only published
-- puzzles appear on the public site, newest published_at first. Slugs are
-- unique per user and form the URL /puzzles/{slug}/. topics is a
-- comma-separated list of up to three lowercase labels ("strategy,patterns").
-- ON DELETE RESTRICT on users: a user with puzzles cannot be deleted until
-- the puzzles are removed.
CREATE TABLE puzzles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  slug VARCHAR(80) NOT NULL,
  title VARCHAR(150) NOT NULL,
  teaser VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'One or two sentences for lists; empty = start of the question',
  topics VARCHAR(255) NOT NULL DEFAULT '',
  difficulty TINYINT NOT NULL DEFAULT 1 COMMENT '1-3 stars',
  question_markdown LONGTEXT NOT NULL,
  hint_markdown LONGTEXT NOT NULL,
  solution_markdown LONGTEXT NOT NULL,
  further_markdown LONGTEXT NOT NULL,
  answer VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'What a reader''s answer is checked against (lib/AnswerChecker.php); empty = the puzzle cannot be answered on the site',
  is_published TINYINT(1) NOT NULL DEFAULT 0,
  published_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_puzzles_user_slug (user_id, slug),
  CONSTRAINT fk_puzzles_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE INDEX idx_puzzles_user_published ON puzzles(user_id, is_published, published_at);

-- Seed admin so a fresh install can be signed into immediately: email
-- "brian.rosenthal@gmail.com", password "mathpuzzles". Change the password
-- after first login. Regenerate the hash with:
--   php -r "echo password_hash('mathpuzzles', PASSWORD_DEFAULT);"
INSERT INTO users (first_name, last_name, email, password_hash, is_admin, email_verified_at)
VALUES ('Brian', 'Rosenthal', 'brian.rosenthal@gmail.com', '$2y$12$udBfKKOhnYSVswGMJ18TAOXVWUx9D/ZctV/yROre5rT3J9p0Z6bAG', 1, NOW());

-- ===== Puzzle generations =====
-- One row per press of "Write me a puzzle": a background job that asks Claude
-- for a puzzle (lib/puzzlegen/generate_puzzle.py) and publishes it on
-- user_id's site. status: running -> importing -> done | failed.
-- message is shown to the child when the job failed: why.
CREATE TABLE puzzle_generations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL COMMENT 'Whose site the puzzle is for',
  requested_by_user_id INT DEFAULT NULL COMMENT 'Who pressed the button (the owner or an admin)',
  requested_focus VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'What the puzzle should be about; empty = writer''s choice',
  status VARCHAR(20) NOT NULL DEFAULT 'running',
  puzzle_id INT DEFAULT NULL COMMENT 'The draft that was created',
  message TEXT DEFAULT NULL,
  model VARCHAR(100) NOT NULL DEFAULT '' COMMENT 'PUZZLEGEN_MODEL at the time; empty = the CLI default',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  finished_at DATETIME DEFAULT NULL,
  KEY idx_pg_user_created (user_id, created_at),
  CONSTRAINT fk_pg_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_pg_requested_by FOREIGN KEY (requested_by_user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_pg_puzzle FOREIGN KEY (puzzle_id) REFERENCES puzzles(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===== Puzzle answers =====
-- Every answer a signed-in reader types into a puzzle's "Your answer" box,
-- right or wrong, with the explanation they may add. A puzzle counts as
-- solved by a user once one row for the pair has is_correct = 1.
CREATE TABLE puzzle_answers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  puzzle_id INT NOT NULL,
  user_id INT NOT NULL,
  answer_text VARCHAR(255) NOT NULL,
  explanation TEXT DEFAULT NULL COMMENT 'Optional: how the reader worked it out, in their own words',
  is_correct TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_pa_user_correct (user_id, is_correct, puzzle_id),
  KEY idx_pa_puzzle (puzzle_id, is_correct),
  CONSTRAINT fk_pa_puzzle FOREIGN KEY (puzzle_id) REFERENCES puzzles(id) ON DELETE CASCADE,
  CONSTRAINT fk_pa_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===== Trophies =====
-- A trophy a user has won (keys in lib/TrophyManagement.php). Won once and
-- kept: unpublishing a puzzle later does not take a trophy away.
CREATE TABLE user_trophies (
  user_id INT NOT NULL,
  trophy_key VARCHAR(40) NOT NULL,
  awarded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, trophy_key),
  CONSTRAINT fk_ut_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===== Classes =====
-- Every account belongs to one class; a class's teachers (is_teacher) can add
-- students to it and set their passwords (lib/ClassManagement.php). The login
-- form asks for the class first, and leaderboards show the viewer's own class.
CREATE TABLE classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE,
  code VARCHAR(20) NOT NULL UNIQUE COMMENT 'The class code: capital letters and digits. Picked from a list on the login form for now.',
  curriculum VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'Puzzle Game curriculum for the class (PuzzleGameSkills::CURRICULA); empty = by each student''s grade',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE class_members (
  user_id INT NOT NULL PRIMARY KEY COMMENT 'One class per person: their home class',
  class_id INT NOT NULL,
  is_teacher TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'No longer read: who teaches is in class_teachers (migration 009)',
  joined_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_cm_class (class_id),
  CONSTRAINT fk_cm_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_cm_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Who teaches which class: a person can teach several, and need not belong to
-- (class_members) a class they teach. Anyone who teaches is left off the
-- leaderboards. class_members.is_teacher is from before this table and is not read.
CREATE TABLE class_teachers (
  class_id INT NOT NULL,
  user_id INT NOT NULL,
  added_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (class_id, user_id),
  KEY idx_ct_user (user_id),
  CONSTRAINT fk_ct_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  CONSTRAINT fk_ct_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===== Parents and their children =====
-- A parent (an account whose grade is 14) sees what their children have done.
CREATE TABLE parent_children (
  parent_id INT NOT NULL,
  child_id INT NOT NULL,
  added_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (parent_id, child_id),
  KEY idx_pc_child (child_id),
  CONSTRAINT fk_pc_parent FOREIGN KEY (parent_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_pc_child FOREIGN KEY (child_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===== Team competitions =====
-- A contest inside one class, set up and run by its teachers
-- (lib/TeamContestManagement.php): its teams, who is on each, and the levels it
-- is played on. A class has one that is not over at a time. Points are computed
-- from lightning_rounds (the rounds its members finished on its levels while it
-- ran), never stored.
CREATE TABLE team_contests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_id INT NOT NULL,
  name VARCHAR(60) NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'setup' COMMENT 'setup (teams and levels being chosen), running, or ended',
  started_at DATETIME NULL COMMENT 'Rounds finished from here on count',
  ended_at DATETIME NULL COMMENT 'Rounds finished after this do not',
  created_by INT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_tc_class (class_id, status),
  CONSTRAINT fk_tc_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  CONSTRAINT fk_tc_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE team_contest_teams (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contest_id INT NOT NULL,
  name VARCHAR(60) NOT NULL,
  KEY idx_tct_contest (contest_id),
  CONSTRAINT fk_tct_contest FOREIGN KEY (contest_id) REFERENCES team_contests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE team_contest_members (
  contest_id INT NOT NULL,
  user_id INT NOT NULL,
  team_id INT NOT NULL,
  PRIMARY KEY (contest_id, user_id) COMMENT 'One team per person in a contest',
  KEY idx_tcm_team (team_id),
  KEY idx_tcm_user (user_id),
  CONSTRAINT fk_tcm_contest FOREIGN KEY (contest_id) REFERENCES team_contests(id) ON DELETE CASCADE,
  CONSTRAINT fk_tcm_team FOREIGN KEY (team_id) REFERENCES team_contest_teams(id) ON DELETE CASCADE,
  CONSTRAINT fk_tcm_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE team_contest_levels (
  contest_id INT NOT NULL,
  skill VARCHAR(64) CHARACTER SET ascii NOT NULL COMMENT 'A level key, as in lightning_rounds.skills (TeamContestManagement::levelInfo)',
  PRIMARY KEY (contest_id, skill),
  CONSTRAINT fk_tcl_contest FOREIGN KEY (contest_id) REFERENCES team_contests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- The first class, with the seeded admin in it.
INSERT INTO classes (name, code) VALUES ('Scarsdale Math', 'SCARSDALE');
INSERT INTO class_members (user_id, class_id) SELECT u.id, c.id FROM users u JOIN classes c ON c.code = 'SCARSDALE';

-- ===== Lightning rounds =====
-- Every finished lightning arithmetic round (lib/LightningManagement.php). A
-- board is each person's best time_ms for one exact set of skills; unfinished
-- rounds are never written.
CREATE TABLE lightning_rounds (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  skills VARCHAR(700) CHARACTER SET ascii NOT NULL COMMENT 'The skill keys played, sorted, comma-joined (LightningSkills::setKey)',
  skill_count SMALLINT NOT NULL,
  is_all TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = every skill there was at the time',
  time_ms INT NOT NULL COMMENT 'Server clock from start to finish, plus the penalty for wrong answers',
  wrong_count SMALLINT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_lr_board (skills, time_ms),
  KEY idx_lr_user (user_id, skills),
  CONSTRAINT fk_lr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
