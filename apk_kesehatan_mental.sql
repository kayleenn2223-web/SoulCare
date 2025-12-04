-- File: apk_kesehatan_mental.sql
-- Membuat database
CREATE DATABASE IF NOT EXISTS apk_kesehatan_mental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE apk_kesehatan_mental;

-- Tabel users (sederhana)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  email VARCHAR(150) UNIQUE,
  password_hash VARCHAR(255), -- disarankan hashed
  display_name VARCHAR(150),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel images (menyimpan path file)
CREATE TABLE images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  file_name VARCHAR(255) NOT NULL,
  path VARCHAR(500) NOT NULL, -- relative path, mis. images/mood_happy.png
  alt_text VARCHAR(255),
  `usage` ENUM('icon','treatment','banner','avatar','other') DEFAULT 'other',
  uploaded_by INT NULL,
  uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel issues (kategori masalah)
CREATE TABLE issues (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) UNIQUE NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  image_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE SET NULL
);

-- Tabel treatments (terapi / aktivitas)
CREATE TABLE treatments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  issue_id INT NULL,
  title VARCHAR(150) NOT NULL,
  summary TEXT,
  details TEXT,
  image_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (issue_id) REFERENCES issues(id) ON DELETE SET NULL,
  FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE SET NULL
);

-- Tabel moods (opsi mood/icon)
CREATE TABLE moods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  emoji VARCHAR(10),
  image_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE SET NULL
);

-- Tabel journal entries (catatan harian)
CREATE TABLE entries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(200),
  content TEXT,
  mood_id INT,
  issue_id INT,
  hashtags VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (mood_id) REFERENCES moods(id) ON DELETE SET NULL,
  FOREIGN KEY (issue_id) REFERENCES issues(id) ON DELETE SET NULL
);

-- Tabel activity logs (user melakukan treatment / activity)
CREATE TABLE user_activities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  treatment_id INT,
  notes VARCHAR(255),
  performed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (treatment_id) REFERENCES treatments(id) ON DELETE SET NULL
);

-- Index simple untuk performa
CREATE INDEX idx_entries_user_created ON entries(user_id, created_at);
CREATE INDEX idx_entries_mood ON entries(mood_id);

-- Contoh data: users (admin)
INSERT INTO users (username, email, password_hash, display_name)
VALUES ('admin','admin@example.com','{PASSWORD_HASH_PLACEHOLDER}','Admin Yuli');

-- Contoh images (path mengarah ke folder gambar)
-- Gantilah path sesuai lokasi final di server. Disarankan pakai path relatif: images/...
INSERT INTO images (file_name, path, alt_text, `usage`, uploaded_by)
VALUES
('mood_happy.png','images/mood_happy.png','Happy face icon','icon',1),
('mood_sad.png','images/mood_sad.png','Sad face icon','icon',1),
('treatment_yoga.png','images/treatment_yoga.png','Yoga illustration','treatment',1),
('issue_depression.png','images/issue_depression.png','Depression illustration','banner',1);

-- Contoh moods
INSERT INTO moods (name, emoji, image_id) VALUES
('Happy','😊',1),
('Sad','😢',2);

-- Contoh issues & treatments
INSERT INTO issues (slug, title, description, image_id) VALUES
('depression','Depression','Perasaan sedih berkepanjangan...',4);

INSERT INTO treatments (issue_id, title, summary, details, image_id) VALUES
(1,'Yoga Exercises','Latihan yoga ringan untuk membantu relaksasi','Lakukan 15 menit per hari, ...',3);

-- Contoh journal entry
INSERT INTO entries (user_id, title, content, mood_id, issue_id, hashtags)
VALUES (1,'Hari ini berat','Ada kegelapan di pikiranku...',2,1,'sad,lonely');
