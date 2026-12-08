-- TakaTrack schema (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS takatrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE takatrack;

CREATE TABLE IF NOT EXISTS users (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(191) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO users(name, email, password) VALUES
('Demo User', 'ayshi.dhali.cse@ulab.edu.bd', '$2y$10$v8909L6Wl8fDh.ByBlT1LunAinv1DIlYAANCOzkaX6CqpOIwKAwvC');

CREATE TABLE IF NOT EXISTS categories (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS expenses (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(100) NOT NULL,
  amount      DECIMAL(10,2) NOT NULL CHECK (amount > 0),
  category_id INT UNSIGNED NOT NULL,
  spent_on    DATE NOT NULL,
  note        VARCHAR(300) NOT NULL DEFAULT '',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_date (spent_on),
  INDEX idx_cat (category_id),
  CONSTRAINT fk_exp_cat FOREIGN KEY (category_id) REFERENCES categories(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT IGNORE INTO categories(name) VALUES
('Food'),('Transport'),('Rent'),('Education'),('Health'),
('Shopping'),('Bills'),('Entertainment'),('Other');
