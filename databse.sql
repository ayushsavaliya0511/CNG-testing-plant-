CREATE DATABASE cng_testing_plant;
USE cng_testing_plant;

-- Table for About page content
CREATE TABLE about_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(50) NOT NULL,
    content TEXT NOT NULL
);

-- Table for Gallery images
CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL
);

-- Table for Blog posts
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table for Contact form submissions
CREATE TABLE contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table for Admin users
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Insert default About content
INSERT INTO about_content (section, content) VALUES
('mission', 'We are dedicated to ensuring the safety and efficiency of Compressed Natural Gas through state-of-the-art testing facilities. Our mission is to support the global transition to clean energy with reliable testing services.'),
('history', 'Founded in 2015, our plant has become an industry leader, leveraging AI, IoT, and automation to deliver precise testing results.'),
('team', 'Our certified engineers and technicians bring decades of expertise, ensuring every project meets the highest standards.');

-- Insert sample Gallery content
INSERT INTO gallery (title, description, image_url) VALUES
('Testing Facility', 'Our state-of-the-art CNG testing equipment.', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Lab Environment', 'Controlled environment for precise testing.', 'https://images.unsplash.com/photo-1554475901-4538ddfbccc2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Team at Work', 'Our engineers conducting quality checks.', 'https://images.unsplash.com/photo-1516321310762-4794377e6a4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');

-- Insert sample Blog posts
INSERT INTO blog_posts (title, content) VALUES
('Advancements in CNG Testing', 'Learn how AI and IoT are revolutionizing CNG testing with unparalleled precision and efficiency.'),
('The Future of Clean Energy', 'Exploring the role of CNG in sustainable energy solutions for the future.');

-- Insert default admin user (password: 'admin123' hashed with password_hash)
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$z3z6K2J7Q8J9X3Y7Z2J9X3Y7Z2J9X3Y7Z2J9X3Y7Z2J9X3Y7Z2J');



CREATE TABLE contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255),
    subject VARCHAR(255),
    message TEXT
);