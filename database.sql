CREATE DATABASE shree_ab_academy;
USE shree_ab_academy;

-- Users table (for students and admins)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- Hashed
    role ENUM('student', 'admin') NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100),
    address VARCHAR(255),
    phone VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Faculty table
CREATE TABLE faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    subject VARCHAR(100),
    email VARCHAR(100)
);

-- Courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    description TEXT,
    faculty_id INT,
    FOREIGN KEY (faculty_id) REFERENCES faculty(id)
);

-- Enrollments table
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    course_id INT,
    grade VARCHAR(10),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- Announcements table
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO users (username, password, role, email) VALUES 
('admin', '$2y$10$examplehashedpassword', 'admin', 'admin@academy.com'), -- Hash a real password
('student1', '$2y$10$examplehashedpassword', 'student', 'student1@example.com');

INSERT INTO students (user_id, name, address, phone) VALUES (2, 'John Doe', 'Krishnapur 1, Domilla, Kanchanpur', '1234567890');
INSERT INTO faculty (name, subject, email) VALUES ('Jane Smith', 'English Grammar', 'jane@academy.com');
INSERT INTO courses (name, description, faculty_id) VALUES ('Beginner English', 'Basic skills', 1);
INSERT INTO announcements (title, content) VALUES ('Welcome', 'New term starts soon!');