-- =============================================
-- Student Event Registration System
-- Database Setup Script
-- =============================================

CREATE DATABASE IF NOT EXISTS event_registration;
USE event_registration;

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    event VARCHAR(100) NOT NULL,
    participants INT NOT NULL DEFAULT 1,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Optional: insert sample data for testing
INSERT INTO registrations (student_name, student_id, email, phone, event, participants, registration_date)
VALUES
    ('Ali Ahmad', 'A12345', 'ali@example.com', '012-3456789', 'Web Development Workshop', 2, '2026-08-16 10:00:00'),
    ('Mei Ling', 'A12346', 'mei@example.com', '013-9876543', 'JavaScript Workshop', 1, '2026-08-16 11:30:00'),
    ('Raj Kumar', 'A12347', 'raj@example.com', '014-5551234', 'UI/UX Design Seminar', 3, '2026-08-17 09:00:00'),
    ('Siti Nurhaliza', 'A12348', 'siti@example.com', '011-2223344', 'Python for Beginners', 1, '2026-08-17 14:00:00');
