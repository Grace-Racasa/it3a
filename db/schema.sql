-- CREATE DATABASE IF NOT EXISTS dog_sighting_db
-- CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE dog_sighting_db;
-- sighting and location  details only 
-- importanti ang transactions

-- 1. USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff','reporter') NOT NULL DEFAULT 'reporter',
    account_status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- 2. LOCATIONS TABLE
CREATE TABLE IF NOT EXISTS locations (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    location_name VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- 3. SIGHTINGS TABLE
CREATE TABLE IF NOT EXISTS sightings (
    sighting_id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT NOT NULL,
    location_id INT NOT NULL,
    dog_description TEXT NOT NULL,
    number_of_dogs INT NOT NULL DEFAULT 1,
    sighting_date DATETIME NOT NULL,
    status ENUM('Pending','Verified','Investigating','Resolved','Rejected')
        NOT NULL DEFAULT 'Pending',
    reviewed_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (reporter_id)
        REFERENCES users(user_id),

    FOREIGN KEY (location_id)
        REFERENCES locations(location_id),

    FOREIGN KEY (reviewed_by)
        REFERENCES users(user_id)
        ON DELETE SET NULL
);

ALTER TABLE users
    ADD COLUMN user_google_id     VARCHAR(255) UNIQUE NULL AFTER password,
    ADD COLUMN user_auth_provider ENUM('local','google') NOT NULL DEFAULT 'local' AFTER role,
    ADD COLUMN user_avatar_url    VARCHAR(255) NULL AFTER user_auth_provider;

ALTER TABLE users MODIFY password VARCHAR(255) NULL;