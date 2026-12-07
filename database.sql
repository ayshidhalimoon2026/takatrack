-- TakaTrack schema (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS takatrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE takatrack;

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
