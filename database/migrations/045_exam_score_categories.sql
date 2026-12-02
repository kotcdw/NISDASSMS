-- NISDAS SMS — Exam score categories (30 Nov 2026)
-- The score is now made of weighted parts the school sets in Exams -> Grading setup:
-- Class Tests, Mid-term Exams, Project Work, Group Work and the End-of-term Exam.
-- Each grading scheme (Creche/KG/Basic/JHS) keeps its own weights, which must add up to 100%.

CREATE TABLE IF NOT EXISTS grading_components (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    scheme_id INT UNSIGNED NOT NULL,
    component_key VARCHAR(20) NOT NULL,
    label VARCHAR(40) NOT NULL,
    weight DECIMAL(5,2) NOT NULL DEFAULT 0,
    is_exam TINYINT(1) NOT NULL DEFAULT 0,
    sort_order SMALLINT NOT NULL DEFAULT 0,
    UNIQUE KEY uq_component (scheme_id, component_key),
    CONSTRAINT fk_gc_scheme FOREIGN KEY (scheme_id) REFERENCES grading_schemes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE assessments ADD COLUMN category VARCHAR(20) NOT NULL DEFAULT 'class_test' AFTER kind;

UPDATE assessments SET category = 'exam' WHERE kind = 'exam';
UPDATE assessments SET category = 'class_test' WHERE kind = 'class';

INSERT IGNORE INTO grading_components (scheme_id, component_key, label, weight, is_exam, sort_order) SELECT id, 'class_test', 'Class Tests', class_weight, 0, 1 FROM grading_schemes;
INSERT IGNORE INTO grading_components (scheme_id, component_key, label, weight, is_exam, sort_order) SELECT id, 'midterm', 'Mid-term Exams', 0, 0, 2 FROM grading_schemes;
INSERT IGNORE INTO grading_components (scheme_id, component_key, label, weight, is_exam, sort_order) SELECT id, 'project', 'Project Work', 0, 0, 3 FROM grading_schemes;
INSERT IGNORE INTO grading_components (scheme_id, component_key, label, weight, is_exam, sort_order) SELECT id, 'group', 'Group Work', 0, 0, 4 FROM grading_schemes;
INSERT IGNORE INTO grading_components (scheme_id, component_key, label, weight, is_exam, sort_order) SELECT id, 'exam', 'End-of-term Exam', exam_weight, 1, 5 FROM grading_schemes;
