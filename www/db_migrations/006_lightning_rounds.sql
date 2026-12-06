-- Lightning arithmetic: timed rounds of ten pattern-made problems
-- (lib/LightningSkills.php, lib/LightningManagement.php). One new table;
-- nothing that already exists changes, so the site keeps working before this
-- is applied (people can play, but no time is saved and the boards are empty).

-- ===== Lightning rounds =====
-- Every finished lightning round. A board is each person's best time_ms for
-- one exact set of skills; unfinished rounds are never written.
CREATE TABLE IF NOT EXISTS lightning_rounds (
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
