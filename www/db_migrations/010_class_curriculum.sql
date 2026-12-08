-- A class can say which Puzzle Game curriculum its students play
-- (PuzzleGameSkills::CURRICULA: 'g4', 'amc'), so that a Grade 8 class gets
-- AMC 8–10 whatever grade is written on each account. '' = by each student's
-- own grade, as before. The site keeps working before this is applied
-- (every class then goes by its students' grades).

ALTER TABLE classes ADD COLUMN curriculum VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'Puzzle Game curriculum for the class (PuzzleGameSkills::CURRICULA); empty = by each student''s grade' AFTER code;
