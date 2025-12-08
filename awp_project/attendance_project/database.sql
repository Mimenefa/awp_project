CREATE DATABASE IF NOT EXISTS attendance_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','professor','student') NOT NULL,
  name VARCHAR(150) NOT NULL,
  matricule VARCHAR(50) DEFAULT NULL,
  phone VARCHAR(50) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS groups_tbl (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) DEFAULT NULL,
  title VARCHAR(150) DEFAULT NULL,
  description TEXT,
  professor_id INT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS course_groups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  group_id INT NOT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  FOREIGN KEY (group_id) REFERENCES groups_tbl(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS course_professors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  professor_id INT NOT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  FOREIGN KEY (professor_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS students_groups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  group_id INT,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (group_id) REFERENCES groups_tbl(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT,
  session_date DATE,
  note TEXT DEFAULT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_id INT,
  student_id INT,
  status ENUM('present','absent') DEFAULT 'absent',
  participation TINYINT DEFAULT 0,
  justification_status ENUM('none','pending','accepted','rejected') DEFAULT 'none',
  justification_file VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS imports_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  filename VARCHAR(255),
  type VARCHAR(50),
  uploaded_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- sample users (passwords are SHA2)
INSERT INTO users (email,password,role,name) VALUES
('admin@example.com', SHA2('Admin123!',256), 'admin', 'Admin User'),
('prof@example.com', SHA2('Prof123!',256), 'professor', 'Prof Ahmed'),
('student@example.com', SHA2('Stud123!',256), 'student', 'Sara Ahmed');
