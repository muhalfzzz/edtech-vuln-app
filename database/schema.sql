CREATE DATABASE IF NOT EXISTS edtech_exam;
USE edtech_exam;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    phone VARCHAR(20),
    bio TEXT,
    role ENUM('student', 'teacher', 'admin') DEFAULT 'student',
    reset_token VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subject VARCHAR(100),
    description TEXT,
    duration_minutes INT DEFAULT 60,
    created_by INT,
    status ENUM('draft', 'published', 'closed') DEFAULT 'draft',
    scheduled_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT,
    question_text TEXT,
    option_a TEXT,
    option_b TEXT,
    option_c TEXT,
    option_d TEXT,
    correct_answer CHAR(1),
    question_order INT,
    FOREIGN KEY (exam_id) REFERENCES exams(id)
);

CREATE TABLE exam_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT,
    student_id INT,
    score DECIMAL(5,2),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id),
    FOREIGN KEY (student_id) REFERENCES users(id)
);

CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT,
    student_id INT,
    file_path VARCHAR(500),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id),
    FOREIGN KEY (student_id) REFERENCES users(id)
);

CREATE TABLE exam_discussions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT,
    user_id INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Sample Data
INSERT INTO users (username, password, email, full_name, phone, role) VALUES
('admin', 'admin123', 'admin@eduexam.id', 'Administrator', '08123456789', 'admin'),
('guru_math', 'guru123', 'budi.s@eduexam.id', 'Budi Santoso', '08234567890', 'teacher'),
('guru_ipa', 'guru123', 'siti.r@eduexam.id', 'Siti Rahayu', '08345678901', 'teacher'),
('siswa01', 'siswa123', 'andi@student.eduexam.id', 'Andi Pratama', '08456789012', 'student'),
('siswa02', 'siswa123', 'bela@student.eduexam.id', 'Bela Kusuma', '08567890123', 'student'),
('siswa03', 'siswa123', 'citra@student.eduexam.id', 'Citra Dewi', '08678901234', 'student');

INSERT INTO exams (title, subject, description, duration_minutes, created_by, status, scheduled_at) VALUES
('Ujian Tengah Semester Matematika', 'Matematika', 'UTS Matematika Kelas 10', 90, 2, 'published', '2026-03-01 08:00:00'),
('Quiz Fisika - Hukum Newton', 'IPA', 'Quiz tentang Hukum Newton', 30, 3, 'published', '2026-03-15 10:00:00'),
('Ujian Akhir Semester Matematika', 'Matematika', 'UAS Matematika Kelas 10', 120, 2, 'draft', '2026-06-01 08:00:00');

INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer, question_order) VALUES
(1, 'Berapakah hasil dari 15 x 8?', '100', '120', '130', '110', 'B', 1),
(1, 'Akar kuadrat dari 144 adalah...', '10', '11', '12', '14', 'C', 2),
(1, 'Jika x + 5 = 12, maka x = ...', '5', '6', '7', '8', 'C', 3),
(1, 'Hasil dari 256 / 16 adalah...', '14', '15', '16', '18', 'C', 4),
(2, 'Hukum Newton pertama disebut juga...', 'Hukum Inersia', 'Hukum Aksi-Reaksi', 'Hukum Gravitasi', 'Hukum Percepatan', 'A', 1),
(2, 'Satuan gaya dalam SI adalah...', 'Joule', 'Newton', 'Watt', 'Pascal', 'B', 2),
(2, 'F = m x a adalah rumus dari Hukum Newton ke...', 'Pertama', 'Kedua', 'Ketiga', 'Keempat', 'B', 3);

INSERT INTO exam_results (exam_id, student_id, score, submitted_at) VALUES
(1, 4, 85.00, '2026-03-01 09:15:00'),
(1, 5, 72.50, '2026-03-01 09:20:00'),
(1, 6, 90.00, '2026-03-01 09:10:00');
