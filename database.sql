CREATE DATABASE IF NOT EXISTS student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE student_management;

DROP TABLE IF EXISTS students;

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    year_level INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students
(student_number, first_name, last_name, email, course, year_level)
VALUES
('2026-0001', 'Juan', 'Dela Cruz', 'juan@example.com', 'BSIT', 1),
('2026-0002', 'Maria', 'Santos', 'maria@example.com', 'BSCS', 2),
('2026-0003', 'Pedro', 'Reyes', 'pedro@example.com', 'BSIT', 3);
