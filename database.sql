DROP DATABASE IF EXISTS quiz_db;
CREATE DATABASE quiz_db;
USE quiz_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_name VARCHAR(200) NOT NULL,
    timer_duration INT NOT NULL,
    teacher_id INT NOT NULL,
    negative_marking TINYINT(1) DEFAULT 0,
    correct_marks DECIMAL(5,2) DEFAULT 1.00,
    incorrect_marks DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    
    question TEXT NOT NULL,
    option1 VARCHAR(255) NOT NULL,
    option2 VARCHAR(255) NOT NULL,
    option3 VARCHAR(255) NOT NULL,
    option4 VARCHAR(255) NOT NULL,
    correct_answer VARCHAR(10) NOT NULL,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL,
    quiz_name VARCHAR(200) NOT NULL,
    quiz_id INT NOT NULL,
    score INT NOT NULL,
    attempted INT DEFAULT 0,
    incorrect_answers INT DEFAULT 0,
    total_questions INT NOT NULL,
    total_marks DECIMAL(8,2) DEFAULT 0.00,
    positive_score DECIMAL(8,2) DEFAULT 0.00,
    is_auto_submitted TINYINT(1) DEFAULT 0,
    submission_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);
CREATE TABLE live_quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_name VARCHAR(200) NOT NULL,
    quiz_code VARCHAR(50) UNIQUE NOT NULL,
    timer_duration INT NOT NULL,
    teacher_id INT NOT NULL,
    required_students INT NOT NULL,
    status ENUM('waiting','started','ended') DEFAULT 'waiting',
    negative_marking TINYINT(1) DEFAULT 0,
    correct_marks DECIMAL(5,2) DEFAULT 1.00,
    incorrect_marks DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

CREATE TABLE live_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    live_quiz_id INT NOT NULL,
    question TEXT NOT NULL,
    option1 VARCHAR(255) NOT NULL,
    option2 VARCHAR(255) NOT NULL,
    option3 VARCHAR(255) NOT NULL,
    option4 VARCHAR(255) NOT NULL,
    correct_answer VARCHAR(20) NOT NULL,
    FOREIGN KEY (live_quiz_id) REFERENCES live_quizzes(id) ON DELETE CASCADE
);

CREATE TABLE live_participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    live_quiz_id INT NOT NULL,
    student_id INT NOT NULL,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_join (live_quiz_id, student_id),
    FOREIGN KEY (live_quiz_id) REFERENCES live_quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE live_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    live_quiz_id INT NOT NULL,
    student_id INT NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL,
    quiz_name VARCHAR(200) NOT NULL,
    score INT NOT NULL,
    attempted INT DEFAULT 0,
    incorrect_answers INT DEFAULT 0,
    total_questions INT NOT NULL,
    total_marks DECIMAL(8,2) DEFAULT 0.00,
    positive_score DECIMAL(8,2) DEFAULT 0.00,
    rank_position INT DEFAULT NULL,
    is_auto_submitted TINYINT(1) DEFAULT 0,
    submission_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (live_quiz_id) REFERENCES live_quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

INSERT INTO teachers (email, password) VALUES 
('teacher@quiz.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO students (name, email, password) VALUES 
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
