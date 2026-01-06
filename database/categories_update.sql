-- Update Categories with Cameroon Exam Subjects
-- Run this after the initial schema

USE pastquestions_db;

-- Clear existing categories (optional - comment out if you want to keep existing)
-- DELETE FROM categories;

-- Insert HND Specialities
INSERT INTO categories (name, type, description) VALUES
-- Business & Management
('Accountancy', 'HND', 'HND Accountancy speciality'),
('Accounting & Finance', 'HND', 'HND Accounting & Finance'),
('Banking and Finance', 'HND', 'HND Banking and Finance'),
('Marketing Management', 'HND', 'HND Marketing Management'),
('International Trade', 'HND', 'HND International Trade'),
('Human Resource Management', 'HND', 'HND Human Resource Management'),
('Logistics & Transport Management', 'HND', 'HND Logistics & Transport Management'),
('Assistant Manager', 'HND', 'HND Assistant Manager'),
('Project Management', 'HND', 'HND Project Management'),
('Micro Finance', 'HND', 'HND Micro Finance'),
('Entrepreneurship', 'HND', 'HND Entrepreneurship'),
('Business Management', 'HND', 'HND Business Management'),

-- Engineering & Technology
('Electrical and Electronics Engineering', 'HND', 'HND Electrical and Electronics Engineering'),
('Electrotechnics', 'HND', 'HND Electrotechnics'),
('Electrical Power Systems', 'HND', 'HND Electrical Power Systems'),
('Maintenance of Industrial Systems', 'HND', 'HND Maintenance of Industrial Systems'),
('Mechanical Fabrication/Manufacturing', 'HND', 'HND Mechanical Fabrication/Manufacturing'),
('Boiler Making & Welding', 'HND', 'HND Boiler Making & Welding'),
('Civil Engineering Technology', 'HND', 'HND Civil Engineering Technology'),
('Petroleum System & Exploitation', 'HND', 'HND Petroleum System & Exploitation'),
('Telecommunications', 'HND', 'HND Telecommunications'),
('Networks & Security', 'HND', 'HND Networks & Security'),
('Computer Science & Networks', 'HND', 'HND Computer Science & Networks'),
('Hardware Maintenance', 'HND', 'HND Hardware Maintenance'),
('Software Engineering & Computing', 'HND', 'HND Software Engineering & Computing'),

-- Health & Biomedical Sciences
('Medical Laboratory Sciences', 'HND', 'HND Medical Laboratory Sciences'),
('Nursing', 'HND', 'HND Nursing'),
('Midwifery', 'HND', 'HND Midwifery'),
('Medical Imaging Technology', 'HND', 'HND Medical Imaging Technology'),
('Nutrition and Dietetics', 'HND', 'HND Nutrition and Dietetics'),
('Ophthalmic Technician / Optician', 'HND', 'HND Ophthalmic Technician / Optician'),
('Pharmacy Technology', 'HND', 'HND Pharmacy Technology'),
('Physiotherapy', 'HND', 'HND Physiotherapy'),
('Ultra-sonography', 'HND', 'HND Ultra-sonography'),
('Health Care Management', 'HND', 'HND Health Care Management'),

-- Hospitality, Design & Media
('Hotel Management & Catering', 'HND', 'HND Hotel Management & Catering'),
('Fashion, Clothing & Textiles', 'HND', 'HND Fashion, Clothing & Textiles'),
('Bakery & Food Processing', 'HND', 'HND Bakery & Food Processing'),
('Print-Journalism', 'HND', 'HND Print-Journalism'),
('Corporate Communication', 'HND', 'HND Corporate Communication'),
('Computer Graphics & Web Design', 'HND', 'HND Computer Graphics & Web Design'),

-- GCE O Level Subjects
('Accounting', 'GCE_O_Level', 'GCE O Level Accounting'),
('Biology', 'GCE_O_Level', 'GCE O Level Biology'),
('Chemistry', 'GCE_O_Level', 'GCE O Level Chemistry'),
('Commerce', 'GCE_O_Level', 'GCE O Level Commerce'),
('Economics', 'GCE_O_Level', 'GCE O Level Economics'),
('English Language', 'GCE_O_Level', 'GCE O Level English Language'),
('Literature in English', 'GCE_O_Level', 'GCE O Level Literature in English'),
('Food and Nutrition', 'GCE_O_Level', 'GCE O Level Food and Nutrition'),
('French', 'GCE_O_Level', 'GCE O Level French'),
('Special Bilingual Education French', 'GCE_O_Level', 'GCE O Level Special Bilingual Education French'),
('Geography', 'GCE_O_Level', 'GCE O Level Geography'),
('Geology', 'GCE_O_Level', 'GCE O Level Geology'),
('History', 'GCE_O_Level', 'GCE O Level History'),
('Citizenship Education', 'GCE_O_Level', 'GCE O Level Citizenship Education'),
('Human Biology', 'GCE_O_Level', 'GCE O Level Human Biology'),
('Mathematics', 'GCE_O_Level', 'GCE O Level Mathematics'),
('Additional Mathematics', 'GCE_O_Level', 'GCE O Level Additional Mathematics'),
('Physics', 'GCE_O_Level', 'GCE O Level Physics'),
('Religious Studies', 'GCE_O_Level', 'GCE O Level Religious Studies'),
('Logic', 'GCE_O_Level', 'GCE O Level Logic'),
('Computer Science', 'GCE_O_Level', 'GCE O Level Computer Science'),

-- GCE A Level Subjects
('Accounting', 'GCE_A_Level', 'GCE A Level Accounting'),
('Biology', 'GCE_A_Level', 'GCE A Level Biology'),
('Chemistry', 'GCE_A_Level', 'GCE A Level Chemistry'),
('Economics', 'GCE_A_Level', 'GCE A Level Economics'),
('English Language', 'GCE_A_Level', 'GCE A Level English Language'),
('Literature in English', 'GCE_A_Level', 'GCE A Level Literature in English'),
('Food Science & Nutrition', 'GCE_A_Level', 'GCE A Level Food Science & Nutrition'),
('French', 'GCE_A_Level', 'GCE A Level French'),
('Special Bilingual Education French', 'GCE_A_Level', 'GCE A Level Special Bilingual Education French'),
('Geography', 'GCE_A_Level', 'GCE A Level Geography'),
('Geology', 'GCE_A_Level', 'GCE A Level Geology'),
('History', 'GCE_A_Level', 'GCE A Level History'),
('Pure Mathematics with Mechanics', 'GCE_A_Level', 'GCE A Level Pure Mathematics with Mechanics'),
('Pure Mathematics with Statistics', 'GCE_A_Level', 'GCE A Level Pure Mathematics with Statistics'),
('Further Mathematics', 'GCE_A_Level', 'GCE A Level Further Mathematics'),
('Physics', 'GCE_A_Level', 'GCE A Level Physics'),
('Religious Studies', 'GCE_A_Level', 'GCE A Level Religious Studies'),
('Philosophy', 'GCE_A_Level', 'GCE A Level Philosophy'),
('Computer Science', 'GCE_A_Level', 'GCE A Level Computer Science'),
('Information and Communication Technology', 'GCE_A_Level', 'GCE A Level Information and Communication Technology'),

-- BAC Streams
('BAC Série A - Humanities & Literature', 'BAC', 'Baccalauréat Série A - Humanities & Literature'),
('BAC Série B - Economics & Social Sciences', 'BAC', 'Baccalauréat Série B - Economics & Social Sciences'),
('BAC Série C - Mathematics & Physical Sciences', 'BAC', 'Baccalauréat Série C - Mathematics & Physical Sciences'),
('BAC Série D - Mathematics & Life & Earth Sciences', 'BAC', 'Baccalauréat Série D - Mathematics & Life & Earth Sciences'),
('BAC Série E - Technology', 'BAC', 'Baccalauréat Série E - Technology'),
('BAC Série TI - Information Technology', 'BAC', 'Baccalauréat Série TI - Information Technology'),

-- BEPC Subjects
('French', 'BEPC', 'BEPC French'),
('Mathematics', 'BEPC', 'BEPC Mathematics'),
('History & Geography', 'BEPC', 'BEPC History & Geography'),
('Sciences', 'BEPC', 'BEPC Sciences (Biology/Physics/Chemistry)'),
('English', 'BEPC', 'BEPC English'),

-- Probatoire Subjects
('French', 'Probatoire', 'Probatoire French'),
('Mathematics', 'Probatoire', 'Probatoire Mathematics'),
('History & Geography', 'Probatoire', 'Probatoire History & Geography'),
('Sciences', 'Probatoire', 'Probatoire Sciences'),
('English', 'Probatoire', 'Probatoire English'),

-- FSLC/CEP Subjects
('French', 'FSLC', 'FSLC French'),
('English', 'FSLC', 'FSLC English'),
('Mathematics', 'FSLC', 'FSLC Mathematics'),
('Environmental Studies', 'FSLC', 'FSLC Environmental Studies'),
('Basic Sciences', 'FSLC', 'FSLC Basic Sciences'),
('Local Language / Culture', 'FSLC', 'FSLC Local Language / Culture'),
('Life and Social Studies', 'FSLC', 'FSLC Life and Social Studies'),

-- CAP (Vocational - examples)
('CAP Mechanics', 'CAP', 'CAP Mechanics'),
('CAP Carpentry', 'CAP', 'CAP Carpentry'),
('CAP Tailoring', 'CAP', 'CAP Tailoring'),
('CAP General', 'CAP', 'CAP General Subjects')

ON DUPLICATE KEY UPDATE name=name;
