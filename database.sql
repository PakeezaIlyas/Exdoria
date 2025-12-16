CREATE DATABASE IF NOT EXISTS edixora_db;
USE edixora_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
);

CREATE TABLE portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    category VARCHAR(50),
    image_url VARCHAR(255)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    requirements TEXT,
    file_path VARCHAR(255),
    payment_proof VARCHAR(255),
    status ENUM('Pending', 'In Progress', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin User (Email: admin@edixora.com | Password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Edixora Admin', 'admin@edixora.com', '$2y$10$8K1p/a0d1.9j.ad/a.a.a.a.a.a.a.a.a.a.a.a', 'admin');

INSERT INTO services (title, description, price, image) VALUES 
('Video Editing', 'Professional cuts, color grading, and VFX.', 50.00, 'video.jpg'),
('Neon Logo Design', 'Futuristic 3D and Neon branding.', 30.00, 'logo.jpg'),
('Social Media Kit', 'Banners, posts, and story templates.', 45.00, 'social.jpg');

INSERT INTO portfolio (title, category, image_url) VALUES 
('Gaming Montage', 'Video', 'p1.jpg'),
('Cyberpunk Logo', 'Graphic', 'p2.jpg');