-- Team competitions: a contest inside one class, set up and run by its
-- teachers (lib/TeamContestManagement.php, manage/contest.php). A contest has
-- teams, each student of the class on one of them or on none, and levels chosen
-- from the lightning games and the Puzzle Game. Points are computed from
-- lightning_rounds, never stored. The site keeps working before this is
-- applied (there are then no team competitions).
--
-- This replaces the site-wide teams of migration 004 (Admin -> Teams and the
-- team leaderboard), which are gone from the code: their two tables, and the
-- teams in them, are dropped here.

CREATE TABLE IF NOT EXISTS team_contests (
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

CREATE TABLE IF NOT EXISTS team_contest_teams (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contest_id INT NOT NULL,
  name VARCHAR(60) NOT NULL,
  KEY idx_tct_contest (contest_id),
  CONSTRAINT fk_tct_contest FOREIGN KEY (contest_id) REFERENCES team_contests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS team_contest_members (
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

CREATE TABLE IF NOT EXISTS team_contest_levels (
  contest_id INT NOT NULL,
  skill VARCHAR(64) CHARACTER SET ascii NOT NULL COMMENT 'A level key, as in lightning_rounds.skills (TeamContestManagement::levelInfo)',
  PRIMARY KEY (contest_id, skill),
  CONSTRAINT fk_tcl_contest FOREIGN KEY (contest_id) REFERENCES team_contests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

DROP TABLE IF EXISTS team_members;
DROP TABLE IF EXISTS teams;
