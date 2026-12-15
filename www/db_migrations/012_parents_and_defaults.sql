-- Parents, and what each student is shown.
--
-- A parent is an account whose grade is 14, "Parent" (UserManagement::PARENT_GRADE):
-- like a teacher's it is on no leaderboard, but it has no power over a class.
-- parent_children says whose children are whose; a parent sees what their
-- children have done on "My Children". A class's teachers make the links.
--
-- users.lightning_course / puzzle_curriculum / algebra_course: what a
-- student's header leads to, set by a teacher of their class on the student's
-- page. '' = by the grade on the account, as before. lightning_course is
-- 'lightning' (the 4th-6th grade game), 'lightning1', 'lightning2' or
-- 'lightning3'; puzzle_curriculum is an id of PuzzleGameSkills::CURRICULA;
-- algebra_course is 'algebra', 'algebra2' or 'none'.
--
-- The site keeps working before this is applied: nobody has children, and
-- everyone goes by their grade.

ALTER TABLE users
  ADD COLUMN lightning_course VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'Which lightning game the header leads to; empty = by grade' AFTER grade,
  ADD COLUMN puzzle_curriculum VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'Which Puzzle Game set is theirs (PuzzleGameSkills::CURRICULA); empty = by class, then grade' AFTER lightning_course,
  ADD COLUMN algebra_course VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'algebra, algebra2 or none; empty = by grade' AFTER puzzle_curriculum;

CREATE TABLE parent_children (
  parent_id INT NOT NULL,
  child_id INT NOT NULL,
  added_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (parent_id, child_id),
  KEY idx_pc_child (child_id),
  CONSTRAINT fk_pc_parent FOREIGN KEY (parent_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_pc_child FOREIGN KEY (child_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
