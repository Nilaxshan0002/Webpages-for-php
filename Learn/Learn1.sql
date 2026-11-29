-- Create database
CREATE DATABASE skwela_db;
USE skwela_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    plan_id INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    duration INT,
    image_url VARCHAR(500),
    rating DECIMAL(3, 1) DEFAULT 4.5,
    enrollment_count INT DEFAULT 0
);

-- User courses (enrollment) table
CREATE TABLE user_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    course_id INT,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progress INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Testimonials table
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(100) NOT NULL,
    position VARCHAR(100),
    content TEXT NOT NULL,
    avatar_url VARCHAR(500)
);

-- Newsletter subscribers table
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample courses
INSERT INTO courses (title, description, category, duration, image_url, rating, enrollment_count) VALUES
('Complete Web Development Bootcamp', 'Learn to build modern web applications from scratch using the latest technologies.', 'Web Development', 60, 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80', 4.8, 1200),
('Data Science Fundamentals', 'Master data analysis, visualization, and machine learning techniques.', 'Data Science', 45, 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80', 4.7, 950),
('Digital Marketing Mastery', 'Learn SEO, social media marketing, email campaigns, and analytics.', 'Digital Marketing', 40, 'https://images.unsplash.com/photo-1432888622747-4eb9a8f5a07a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1174&q=80', 4.6, 870),
('Mobile App Development with Flutter', 'Build cross-platform mobile applications with Flutter framework.', 'Mobile Development', 50, 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80', 4.5, 780),
('UX/UI Design Principles', 'Learn the fundamentals of user experience and interface design.', 'Design', 35, 'https://images.unsplash.com/photo-1545235617-9465d2a55698?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1080&q=80', 4.7, 920),
('Python for Beginners', 'Start your programming journey with Python, the versatile language.', 'Programming', 30, 'https://images.unsplash.com/photo-1526318472351-c75fcf070305?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1035&q=80', 4.9, 1500);

-- Insert sample testimonials
INSERT INTO testimonials (author, position, content, avatar_url) VALUES
('John Doe', 'Web Developer', 'The courses on Skwela have transformed my career. I went from beginner to landing a job in web development in just 6 months!', 'https://randomuser.me/api/portraits/men/32.jpg'),
('Sarah Miller', 'Data Analyst', 'The video lessons are engaging and the instructors are knowledgeable. I''ve recommended Skwela to all my colleagues.', 'https://randomuser.me/api/portraits/women/44.jpg'),
('Robert Johnson', 'Marketing Manager', 'As a busy professional, the audio lessons have been a game-changer. I can learn during my commute and stay productive.', 'https://randomuser.me/api/portraits/men/68.jpg');