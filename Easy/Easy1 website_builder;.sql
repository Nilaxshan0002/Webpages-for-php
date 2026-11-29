CREATE DATABASE website_builder;
USE website_builder;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE websites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    template VARCHAR(50) NOT NULL,
    content LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL,
    thumbnail VARCHAR(255) NOT NULL,
    structure LONGTEXT NOT NULL
);

-- Insert some default templates
INSERT INTO templates (name, category, thumbnail, structure) VALUES
('Business Pro', 'Business', 'business-thumb.jpg', '{"sections": ["hero", "about", "services", "contact"]}'),
('Creative Portfolio', 'Portfolio', 'portfolio-thumb.jpg', '{"sections": ["gallery", "about", "testimonials", "contact"]}'),
('E-commerce', 'Business', 'ecommerce-thumb.jpg', '{"sections": ["products", "categories", "testimonials", "contact"]}');