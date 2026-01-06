-- Update schema to support new exam types
-- Run this after the initial schema

USE pastquestions_db;

-- Update categories table to support new exam types
ALTER TABLE categories MODIFY COLUMN type ENUM('HND', 'BTS', 'GCE_A_Level', 'GCE_O_Level', 'BAC', 'Probatoire', 'CAP', 'BEPC', 'FSLC', 'CEP') NOT NULL;

-- Update past_questions to support exam_type
ALTER TABLE past_questions ADD COLUMN exam_type VARCHAR(50) AFTER category_id;

-- Update mock_questions to support exam_type
ALTER TABLE mock_questions ADD COLUMN exam_type VARCHAR(50) AFTER category_id;

-- Update course_notes to support exam_type
ALTER TABLE course_notes ADD COLUMN exam_type VARCHAR(50) AFTER category_id;

-- Insert new exam type categories
INSERT INTO categories (name, type, description) VALUES
('HND', 'HND', 'Higher National Diploma past questions'),
('BTS', 'BTS', 'Brevet de Technicien Supérieur past questions'),
('GCE A-Level', 'GCE_A_Level', 'GCE Advanced Level past questions'),
('GCE O-Level', 'GCE_O_Level', 'GCE Ordinary Level past questions'),
('BAC', 'BAC', 'Baccalauréat past questions'),
('Probatoire', 'Probatoire', 'Probatoire past questions'),
('CAP', 'CAP', 'Certificat d\'Aptitude Professionnelle past questions'),
('BEPC', 'BEPC', 'Brevet d\'Études du Premier Cycle past questions'),
('FSLC', 'FSLC', 'First School Leaving Certificate past questions'),
('CEP', 'CEP', 'Certificat d\'Études Primaires past questions')
ON DUPLICATE KEY UPDATE name=name;
