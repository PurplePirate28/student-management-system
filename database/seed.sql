USE student_management_system;

INSERT INTO schools (id, name, code, address, phone, email, logo, created_at, updated_at) VALUES
(1, 'Demo Private Secondary School', 'SCH', '15 Learning Avenue, Lagos', '+2348000000000', 'info@example-school.test', NULL, NOW(), NOW());

INSERT INTO users (id, school_id, name, email, password_hash, role, created_at, updated_at) VALUES
(1, 1, 'System Administrator', 'admin@example-school.test', '$2y$10$lQw/OLeZRcZVEVc7u68V7.bMPkZvDHdyac445Jhf1N9RQJPMKHke.', 'administrator', NOW(), NOW()),
(2, 1, 'Grace Johnson', 'teacher@example-school.test', '$2y$10$lQw/OLeZRcZVEVc7u68V7.bMPkZvDHdyac445Jhf1N9RQJPMKHke.', 'teacher', NOW(), NOW());

INSERT INTO academic_sessions (id, school_id, name, starts_on, ends_on, is_current, created_at, updated_at) VALUES
(1, 1, '2026/2027', '2026-09-01', '2027-07-31', 1, NOW(), NOW());

INSERT INTO academic_terms (id, session_id, name, term_number, starts_on, ends_on, is_current, created_at, updated_at) VALUES
(1, 1, 'First Term', 1, '2026-09-01', '2026-12-18', 1, NOW(), NOW()),
(2, 1, 'Second Term', 2, '2027-01-11', '2027-04-09', 0, NOW(), NOW()),
(3, 1, 'Third Term', 3, '2027-05-03', '2027-07-31', 0, NOW(), NOW());

INSERT INTO classes (id, school_id, name, level, arm, capacity, created_at, updated_at) VALUES
(1, 1, 'JSS1 A', 'JSS1', 'A', 40, NOW(), NOW()),
(2, 1, 'JSS2 A', 'JSS2', 'A', 40, NOW(), NOW()),
(3, 1, 'SS1 Science', 'SS1', 'Science', 35, NOW(), NOW());

INSERT INTO subjects (id, school_id, code, name, department, created_at, updated_at) VALUES
(1, 1, 'ENG', 'English Language', 'Languages', NOW(), NOW()),
(2, 1, 'MTH', 'Mathematics', 'Sciences', NOW(), NOW()),
(3, 1, 'BST', 'Basic Science and Technology', 'Sciences', NOW(), NOW());

INSERT INTO teachers (id, school_id, user_id, employee_number, first_name, last_name, phone, qualification, department, created_at, updated_at) VALUES
(1, 1, 2, 'EMP-0001', 'Grace', 'Johnson', '+2348011111111', 'B.Ed Mathematics', 'Sciences', NOW(), NOW());

INSERT INTO teacher_assignments (teacher_id, class_id, subject_id, created_at, updated_at) VALUES
(1, 1, 2, NOW(), NOW()),
(1, 2, 2, NOW(), NOW());

INSERT INTO students (school_id, student_code, admission_number, first_name, last_name, gender, dob, class_id, guardian_name, guardian_phone, address, status, created_at, updated_at) VALUES
(1, 'SCH-2026-0001', 'ADM-2026-001', 'Amina', 'Bello', 'Female', '2014-03-08', 1, 'Mrs Bello', '+2348022222222', 'Lagos', 'Active', NOW(), NOW()),
(1, 'SCH-2026-0002', 'ADM-2026-002', 'David', 'Okafor', 'Male', '2013-11-20', 1, 'Mr Okafor', '+2348033333333', 'Lagos', 'Active', NOW(), NOW()),
(1, 'SCH-2026-0003', 'ADM-2026-003', 'Musa', 'Adamu', 'Male', '2012-06-14', 2, 'Mrs Adamu', '+2348044444444', 'Lagos', 'Active', NOW(), NOW());
    