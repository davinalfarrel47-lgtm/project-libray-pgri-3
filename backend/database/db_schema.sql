-- ============================================
-- DATABASE SCHEMA - Perpustakaan SMP PGRI 3
-- Updated: 2026-02-18
-- ============================================

CREATE DATABASE IF NOT EXISTS perpus_db;
USE perpus_db;

-- 1. Table Users (Siswa/Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    class VARCHAR(20) DEFAULT NULL,
    gender ENUM('Male', 'Female') DEFAULT NULL,
    role ENUM('admin', 'student') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table Books (Buku)
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100),
    publisher VARCHAR(100),
    category VARCHAR(50),
    description TEXT DEFAULT NULL,
    stock INT DEFAULT 0,
    cover_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table Loans (Peminjaman)
CREATE TABLE IF NOT EXISTS loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    book_id INT,
    borrow_date DATE,
    return_date DATE,
    actual_return_date DATE DEFAULT NULL,
    status ENUM('pending', 'borrowed', 'pending_return', 'returned', 'rejected', 'overdue') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- 4. Table Warnings (Peringatan)
CREATE TABLE IF NOT EXISTS warnings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT,
    user_id INT,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Table Admins (Akun Admin Terpisah)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Table Teachers (Akun Guru)
CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(100) DEFAULT NULL,
    gender ENUM('Male', 'Female') DEFAULT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    is_approved TINYINT(1) NOT NULL DEFAULT 1, -- 0 = menunggu ACC admin, 1 = sudah aktif
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin Account (Password: admin123 - plain text)
INSERT INTO admins (username, password, full_name, email) VALUES 
('admin', 'admin123', 'Administrator', 'admin@school.sch.id');
