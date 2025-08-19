-- Create Database
CREATE DATABASE IF NOT EXISTS matrimonial_biodata_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE matrimonial_biodata_db;

-- ----------------------------
-- Table: users
-- ----------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- Table: biodata
-- ----------------------------
CREATE TABLE IF NOT EXISTS biodata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    dob DATE,
    gender ENUM('Male','Female','Other') DEFAULT 'Male',
    height VARCHAR(20),
    blood_group VARCHAR(10),
    father_name VARCHAR(100),
    father_occupation VARCHAR(100),
    mother_name VARCHAR(100),
    mother_occupation VARCHAR(100),
    education VARCHAR(100),
    institution VARCHAR(100),
    profession VARCHAR(100),
    income_range VARCHAR(50),
    email VARCHAR(150),
    phone VARCHAR(20),
    address TEXT,
    pref_age_from INT,
    pref_age_to INT,
    pref_religion VARCHAR(50),
    pref_profession VARCHAR(100),
    profile_photo VARCHAR(255) DEFAULT 'default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Indexes
-- ----------------------------
CREATE INDEX idx_user_id ON biodata(user_id);
CREATE INDEX idx_full_name ON biodata(full_name);

-- ----------------------------
-- Sample Users
-- ----------------------------
INSERT INTO users (name, email, password_hash) VALUES
('Rakib Talukder', 'rakib@example.com', '$2y$10$e0NRQyVtT6YF1yxz2s6HeeLZZpG3X9EvVvqCmssHwz7RZ7h/q8R3G'); 
-- password_hash corresponds to: "password123"

-- ----------------------------
-- Sample Biodata
-- ----------------------------
INSERT INTO biodata (user_id, full_name, dob, gender, height, blood_group, father_name, father_occupation, mother_name, mother_occupation, education, institution, profession, income_range, email, phone, address, pref_age_from, pref_age_to, pref_religion, pref_profession, profile_photo)
VALUES
(1, 'Rakib Talukder', '1995-08-19', 'Male', '5ft 10in', 'O+', 'Abdul Talukder', 'Businessman', 'Amina Talukder', 'Teacher', 'BSc in CSE', 'DIU', 'Software Engineer', '$500-$1000', 'rakib@example.com', '01712345678', 'Dhaka, Bangladesh', 25, 30, 'Islam', 'Software Engineer', 'default-avatar.png');
