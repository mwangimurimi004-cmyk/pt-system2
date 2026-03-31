-- ================================================================
-- SAMPLE DATA - Parent-Teacher Communication System
-- NIBS Technical College - Run AFTER schema.sql
-- ================================================================

USE nibs_pt_system;

-- Clear existing data (optional - comment out if keeping existing)
-- DELETE FROM logs; DELETE FROM complaints; DELETE FROM portfolio_notes;
-- DELETE FROM grades; DELETE FROM announcements; DELETE FROM messages;
-- DELETE FROM teacher_classes; DELETE FROM students; DELETE FROM users;

-- Users - Password for all test accounts: "password" 
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@nibs.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Teacher', 'teacher@nibs.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'),
('Mary Parent', 'parent@nibs.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent'),
('Jane Doe', 'parent2@nibs.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent');

-- Students (parent_id: 3=Mary, 4=Jane)
INSERT INTO students (name, parent_id, class) VALUES
('Alice Student', 3, 'SS1'),
('Bob Student', 3, 'SS2'),
('Charlie Doe', 4, 'SS1');

-- Teacher-class assignments
INSERT INTO teacher_classes (teacher_id, class_name, subject) VALUES
(2, 'SS1', 'Mathematics'),
(2, 'SS2', 'Mathematics'),
(2, 'SS1', 'Physics');

-- Sample messages
INSERT INTO messages (sender_id, receiver_id, subject, message, is_read) VALUES
(2, 3, 'Alice Progress', 'Dear Parent, Alice has shown great improvement in Mathematics this term.', 0),
(3, 2, 'Re: Alice Progress', 'Thank you for the update. We will encourage her at home.', 1);

-- Sample announcements
INSERT INTO announcements (teacher_id, class_name, title, message) VALUES
(2, 'SS1', 'Parent Meeting', 'There will be a parent-teacher meeting next Friday at 2pm.'),
(2, 'SS2', 'Exam Schedule', 'Second term examinations begin Monday next week.');

-- Sample grades
INSERT INTO grades (student_id, subject, score, term, academic_year, uploaded_by) VALUES
(1, 'Mathematics', 85, 'First Term', '2024/2025', 2),
(1, 'English', 78, 'First Term', '2024/2025', 2),
(2, 'Mathematics', 92, 'First Term', '2024/2025', 2);

-- Sample portfolio notes
INSERT INTO portfolio_notes (student_id, teacher_id, note, category) VALUES
(1, 2, 'Alice participated well in class discussion today.', 'Academic'),
(1, 2, 'Showed leadership in group project.', 'Achievement');

-- Sample complaints (status: Pending, In Progress, Resolved)
INSERT INTO complaints (parent_id, subject, message, status) VALUES
(3, 'Bus Schedule', 'The school bus arrives too early in the morning.', 'Pending'),
(4, 'Library Hours', 'Could the library stay open later on weekends?', 'Resolved');

UPDATE complaints SET response = 'We have extended weekend library hours. Thank you.', assigned_to = 1 WHERE id = 2;

-- Sample logs
INSERT INTO logs (activity, user_id, user_role) VALUES
('User login', 1, 'admin'),
('User login', 2, 'teacher'),
('User login', 3, 'parent'),
('Broadcast announcement', 2, 'teacher'),
('Grade uploaded', 2, 'teacher');
