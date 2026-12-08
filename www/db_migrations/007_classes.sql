-- Classes: every account belongs to one class, and some of a class's members
-- are its teachers, who can add students and set their passwords
-- (lib/ClassManagement.php). The login form asks for the class first, and the
-- leaderboards show only the viewer's own class.
--
-- Two new tables; nothing that already exists changes, so the site keeps
-- working before this is applied (login then lists everyone, as before, and
-- the leaderboards show everyone).

CREATE TABLE IF NOT EXISTS classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE,
  code VARCHAR(20) NOT NULL UNIQUE COMMENT 'The class code: capital letters and digits. Picked from a list on the login form for now.',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS class_members (
  user_id INT NOT NULL PRIMARY KEY COMMENT 'One class per person',
  class_id INT NOT NULL,
  is_teacher TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = a teacher of the class: may add students and set their passwords',
  joined_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_cm_class (class_id),
  CONSTRAINT fk_cm_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_cm_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Everyone there is today is in the first class.
INSERT IGNORE INTO classes (name, code) VALUES ('Scarsdale Math', 'SCARSDALE');
INSERT IGNORE INTO class_members (user_id, class_id)
  SELECT u.id, c.id FROM users u JOIN classes c ON c.code = 'SCARSDALE';
