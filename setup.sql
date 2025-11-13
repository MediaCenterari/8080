CREATE DATABASE pesantren_db;
USE pesantren_db;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Note: In a real application, the password should be hashed.
-- Inserting a plain text password here for simplicity of setup.
INSERT INTO admins (username, password) VALUES ('admin', 'password');

-- Insert sample pages
INSERT INTO pages (slug, title, content) VALUES
('tentang-kami', 'Tentang Kami', 'Ini adalah halaman tentang Pondok Pesantren Syekh Mahmud.'),
('visi-misi', 'Visi & Misi', 'Ini adalah halaman visi dan misi kami.'),
('kontak', 'Kontak', 'Anda dapat menghubungi kami di...');
