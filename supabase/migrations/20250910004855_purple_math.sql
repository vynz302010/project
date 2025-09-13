-- X PPLG 1 Class Website Database
-- Complete database structure with initial data

CREATE DATABASE IF NOT EXISTS xppc9984_x_pplg_1_website;
USE xppc9984_x_pplg_1_website;

-- Admin table for secure authentication
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user with hashed password 'pplg1'
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Students table
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    profile_image VARCHAR(255) NULL,
    github_url VARCHAR(255) NULL,
    portfolio_url VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample students data
INSERT INTO students (name, github_url, portfolio_url) VALUES
('Ahmad Rizky Pratama', 'https://github.com/ahmadrizky', 'https://ahmadrizky.dev'),
('Siti Nurhaliza', 'https://github.com/sitinur', 'https://sitinur.portfolio.com'),
('Budi Santoso', 'https://github.com/budisantoso', 'https://budisantoso.me'),
('Maya Dewi', 'https://github.com/mayadewi', 'https://mayadewi.dev'),
('Rendi Kurniawan', 'https://github.com/rendikur', 'https://rendikur.com'),
('Dewi Sartika', 'https://github.com/dewisartika', 'https://dewisartika.portfolio.com');

-- Gallery table for class memories
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects table for student projects
CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_name VARCHAR(150) NOT NULL,
    project_image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    github_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample projects data
INSERT INTO projects (project_name, project_image, description, github_url) VALUES
('E-Commerce Website', 'uploads/projects/ecommerce.jpg', 'A modern e-commerce platform built with PHP and MySQL featuring user authentication, shopping cart, and payment integration.', 'https://github.com/xpplg1/ecommerce-project'),
('Task Management App', 'uploads/projects/taskmanager.jpg', 'A collaborative task management application with real-time updates, built using modern web technologies.', 'https://github.com/xpplg1/task-manager'),
('School Information System', 'uploads/projects/school-system.jpg', 'Comprehensive school management system handling student data, grades, attendance, and reporting.', 'https://github.com/xpplg1/school-system');

-- Assignments table
CREATE TABLE assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    deadline DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample assignments data
INSERT INTO assignments (title, description, deadline) VALUES
('Web Development Project', 'Create a responsive website using HTML, CSS, and JavaScript. Include at least 5 pages and implement modern design principles.', '2025-02-15 23:59:59'),
('Database Design Assignment', 'Design and implement a normalized database for a small business. Include ERD, SQL scripts, and sample data.', '2025-02-20 17:00:00'),
('Mobile App Prototype', 'Create a mobile app prototype using Figma or Adobe XD. Focus on user experience and modern UI design patterns.', '2025-02-25 23:59:59');

-- Site settings table for editable content
CREATE TABLE site_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_name VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default welcome message
INSERT INTO site_settings (setting_name, setting_value) VALUES
('welcome_message', 'Welcome to the official website of X PPLG 1! We are a dynamic class of aspiring software developers, passionate about creating innovative solutions and pushing the boundaries of technology. Here you can explore our projects, meet our talented students, and stay updated with our latest assignments and achievements.');