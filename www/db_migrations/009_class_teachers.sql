-- A person can teach more than one class. Until now "teacher" was a tick on
-- the one class an account is in (class_members.is_teacher); it becomes a
-- table of its own, one row per class a person teaches. class_members keeps
-- meaning what it meant: the one class an account belongs to (its "home"
-- class, where its puzzle site lives). is_teacher is no longer read once
-- this is applied.
--
-- The site keeps working before this is applied: teachers are then read
-- from is_teacher, one class each, as before.

CREATE TABLE IF NOT EXISTS class_teachers (
  class_id INT NOT NULL,
  user_id INT NOT NULL,
  added_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (class_id, user_id),
  KEY idx_ct_user (user_id),
  CONSTRAINT fk_ct_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  CONSTRAINT fk_ct_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO class_teachers (class_id, user_id)
  SELECT class_id, user_id FROM class_members WHERE is_teacher = 1;
