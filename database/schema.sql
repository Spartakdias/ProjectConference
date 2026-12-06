-- Import in phpMyAdmin. 9 connected tables, InnoDB foreign keys.
CREATE DATABASE IF NOT EXISTS confhub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE confhub;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(70) NOT NULL,
 last_name VARCHAR(70) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, role ENUM('user','admin') NOT NULL DEFAULT 'user',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS categories (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(70) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS venues (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL,
 city VARCHAR(100) NOT NULL, address VARCHAR(200) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS speakers (
 id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(130) NOT NULL,
 bio TEXT NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS conferences (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL,
 description TEXT NOT NULL, category_id INT NOT NULL, venue_id INT NOT NULL,
 starts_at DATETIME NOT NULL, capacity INT NOT NULL, status ENUM('published','cancelled') NOT NULL DEFAULT 'published',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT chk_capacity CHECK(capacity > 0),
 FOREIGN KEY(category_id) REFERENCES categories(id), FOREIGN KEY(venue_id) REFERENCES venues(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS conference_speakers (
 conference_id INT NOT NULL, speaker_id INT NOT NULL,
 PRIMARY KEY(conference_id,speaker_id),
 FOREIGN KEY(conference_id) REFERENCES conferences(id) ON DELETE CASCADE,
 FOREIGN KEY(speaker_id) REFERENCES speakers(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS sessions (
 id INT AUTO_INCREMENT PRIMARY KEY, conference_id INT NOT NULL,
 title VARCHAR(150) NOT NULL, starts_at DATETIME NOT NULL,
 FOREIGN KEY(conference_id) REFERENCES conferences(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS registrations (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, conference_id INT NOT NULL,
 status ENUM('active','cancelled') NOT NULL DEFAULT 'active', created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_registration(user_id,conference_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(conference_id) REFERENCES conferences(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS feedback (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, conference_id INT NOT NULL,
 rating TINYINT NOT NULL, comment TEXT NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT chk_rating CHECK(rating BETWEEN 1 AND 5),
 UNIQUE KEY unique_feedback(user_id,conference_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(conference_id) REFERENCES conferences(id) ON DELETE CASCADE
) ENGINE=InnoDB;
