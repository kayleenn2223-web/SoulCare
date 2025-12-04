-- Final Consolidated Database Schema for Mental Health APK
-- Version: 2.0
-- Date: 2025-12-02

-- Step 1: Create and select the database
CREATE DATABASE IF NOT EXISTS apk_kesehatan_mental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE apk_kesehatan_mental;

-- Step 2: Define table structures

-- users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  email VARCHAR(150) UNIQUE,
  password_hash VARCHAR(255),
  display_name VARCHAR(150),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- images table with UNIQUE constraint
CREATE TABLE images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  file_name VARCHAR(255) NOT NULL,
  path VARCHAR(500) NOT NULL,
  alt_text VARCHAR(255),
  `usage` ENUM('icon','treatment','banner','avatar','other') DEFAULT 'other',
  uploaded_by INT NULL,
  uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
  UNIQUE (file_name)
);

-- moods table with new columns
CREATE TABLE moods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  emoji VARCHAR(10),
  image_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  color_hex VARCHAR(10),
  animation_type VARCHAR(50),
  FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE SET NULL
);

-- issues table with new columns
CREATE TABLE issues (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) UNIQUE NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  image_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  color_hex VARCHAR(10),
  gradient_start VARCHAR(10),
  gradient_end VARCHAR(10),
  common_moods VARCHAR(255),
  tags VARCHAR(255),
  FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE SET NULL
);

-- treatment_categories table
CREATE TABLE treatment_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  color_hex VARCHAR(10)
);

-- treatments table with category_id
CREATE TABLE treatments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  issue_id INT NULL,
  category_id INT NULL,
  title VARCHAR(150) NOT NULL,
  summary TEXT,
  details TEXT,
  image_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (issue_id) REFERENCES issues(id) ON DELETE SET NULL,
  FOREIGN KEY (category_id) REFERENCES treatment_categories(id) ON DELETE SET NULL,
  FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE SET NULL
);

-- entries (journal) table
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

-- user_activities table
CREATE TABLE user_activities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  treatment_id INT,
  notes VARCHAR(255),
  performed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (treatment_id) REFERENCES treatments(id) ON DELETE SET NULL
);

-- stickers table
CREATE TABLE stickers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  image_id INT,
  FOREIGN KEY (image_id) REFERENCES images(id)
);

-- journal_templates table
CREATE TABLE journal_templates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150),
  content TEXT,
  color_hex VARCHAR(10)
);

-- animations table
CREATE TABLE animations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  `type` ENUM('bounce','pulse','glow','wiggle'),
  intensity VARCHAR(20)
);

-- user_preferences table
CREATE TABLE user_preferences (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  theme_color VARCHAR(20),
  default_mood_id INT,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Chatbot Tables
CREATE TABLE chatbot_session (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  start_time DATETIME NOT NULL,
  end_time DATETIME DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE chat_message (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_id INT DEFAULT NULL,
  sender VARCHAR(50) NOT NULL,
  content TEXT NOT NULL,
  timestamp DATETIME DEFAULT CURRENT_TIMESTAMP(),
  FOREIGN KEY (session_id) REFERENCES chatbot_session(id) ON DELETE CASCADE
);

-- Step 3: Insert initial data

-- Admin user
INSERT INTO users (username, email, password_hash, display_name)
VALUES ('admin','admin@example.com','$2y$10$N.xO7.eC/3s.n3u5a4r3F.5t2w.8X4A.L2W.g3T4j.9o7b6k5l4M','Admin Yuli'); -- Password is admin123

-- Placeholder images
INSERT INTO images (file_name, path, alt_text, `usage`) VALUES
('issue_anxiety.png', 'https://placehold.co/100x100/C8B6E2/5D646D?text=Kecemasan', 'Ilustrasi Kecemasan', 'banner'),
('issue_depression.png', 'https://placehold.co/100x100/A3C7E6/5D646D?text=Depresi', 'Ilustrasi Depresi', 'banner'),
('issue_insomnia.png', 'https://placehold.co/100x100/F5E6CC/5D646D?text=Insomnia', 'Ilustrasi Insomnia', 'banner'),
('issue_stress.png', 'https://placehold.co/100x100/FFDFD3/5D646D?text=Stres', 'Ilustrasi Stres', 'banner'),
('issue_overthinking.png', 'https://placehold.co/100x100/EED7F0/5D646D?text=Overthinking', 'Ilustrasi Overthinking', 'banner'),
('issue_loneliness.png', 'https://placehold.co/100x100/E8F7F2/5D646D?text=Kesepian', 'Ilustrasi Kesepian', 'banner'),
('issue_anger.png', 'https://placehold.co/100x100/FFB4A2/5D646D?text=Kemarahan', 'Ilustrasi Kemarahan', 'banner'),
('issue_appetite.png', 'https://placehold.co/100x100/F6EAC2/5D646D?text=Nafsu+Makan', 'Ilustrasi Masalah Nafsu Makan', 'banner'),
('issue_burnout.png', 'https://placehold.co/100x100/D0E6A5/5D646D?text=Burnout', 'Ilustrasi Burnout', 'banner'),
('issue_low_self_esteem.png', 'https://placehold.co/100x100/F7DDE2/5D646D?text=Harga+Diri', 'Ilustrasi Harga Diri Rendah', 'banner'),
('treatment_yoga.png', 'https://placehold.co/100x100/B8E0D2/5D646D?text=Yoga', 'Ilustrasi Yoga', 'treatment'),
('treatment_breathing.png', 'https://placehold.co/100x100/DDEBFF/5D646D?text=Pernapasan', 'Ilustrasi Latihan Pernapasan', 'treatment'),
('treatment_journaling.png', 'https://placehold.co/100x100/FFF6D1/5D646D?text=Menulis', 'Ilustrasi Menulis Jurnal', 'treatment');

-- Moods
INSERT INTO moods (name, emoji, color_hex, animation_type) VALUES
('Tenang', '😌', '#B8E0D2', 'glow'),
('Bahagia', '😊', '#FFEAA7', 'bounce'),
('Netral', '😐', '#F9F9F9', 'bounce'),
('Lelah', '😪', '#C8B6E2', 'pulse'),
('Bosan', '😑', '#FFF6D1', 'bounce'),
('Tidak Fokus', '😵‍💫', '#ECE6F8', 'pulse'),
('Overthinking', '🤯', '#C8B6E2', 'pulse'),
('Sedih', '😢', '#A3C7E6', 'bounce'),
('Kesepian', '🥺', '#A3C7E6', 'bounce'),
('Cemas', '😟', '#C8B6E2', 'pulse'),
('Gelisah', '😬', '#C8B6E2', 'pulse'),
('Takut', '😨', '#FFB4A2', 'pulse'),
('Marah', '😡', '#FFB4A2', 'pulse'),
('Tertekan', '😣', '#FFB4A2', 'pulse'),
('Putus Asa', '😔', '#A3C7E6', 'pulse'),
('Stress Berat', '😖', '#FFB4A2', 'pulse');

-- Issues
INSERT INTO issues (slug, title, description, color_hex, common_moods, tags, image_id) VALUES
('kecemasan', 'Kecemasan', 'Perasaan khawatir atau takut yang intens dan terus-menerus tentang situasi sehari-hari.', '#C8B6E2', 'Cemas, Gelisah, Takut', 'cemas, khawatir, panik', (SELECT id FROM images WHERE file_name = 'issue_anxiety.png')),
('depresi', 'Depresi', 'Suasana hati yang sangat rendah, kehilangan minat, dan perasaan hampa yang berlangsung lebih lama dari biasanya.', '#A3C7E6', 'Sedih, Hampa, Putus Asa', 'depresi, kesedihan, suasana hati yang buruk', (SELECT id FROM images WHERE file_name = 'issue_depression.png')),
('insomnia', 'Insomnia', 'Sulit untuk tidur, sering terbangun, atau tidur tidak berkualitas yang mempengaruhi energi dan emosi.', '#F5E6CC', 'Lelah, Tidak Fokus, Lesu', 'insomnia, tidur, istirahat', (SELECT id FROM images WHERE file_name = 'issue_insomnia.png')),
('stres', 'Stres', 'Ketegangan mental atau emosional akibat tekanan yang berlebihan dalam aktivitas sehari-hari.', '#FFDFD3', 'Tegang, Overthinking, Marah', 'stress, kewalahan, ketegangan', (SELECT id FROM images WHERE file_name = 'issue_stress.png')),
('overthinking', 'Overthinking', 'Memikirkan suatu situasi secara berlebihan hingga sulit fokus dan menimbulkan kecemasan.', '#EED7F0', 'Overthinking, Cemas, Tidak Fokus', 'overthinking, thought, rumination', (SELECT id FROM images WHERE file_name = 'issue_overthinking.png')),
('kesepian', 'Kesepian', 'Perasaan kesepian atau tidak terhubung dengan orang lain meskipun berada di sekitar banyak orang.', '#E8F7F2', 'Kesepian, Sedih, Hampa', 'kesepian, sendirian, terputus', (SELECT id FROM images WHERE file_name = 'issue_loneliness.png')),
('kemarahan', 'Masalah Kemarahan', 'Kesulitan mengendalikan emosi marah sehingga mudah meledak atau mengecewakan.', '#FFB4A2', 'Marah, Gelisah, Stress', 'marah, lekas marah, frustasi', (SELECT id FROM images WHERE file_name = 'issue_anger.png')),
('nafsu-makan', 'Masalah Nafsu Makan', 'Perubahan pola makan akibat stres atau emosi, seperti tidak nafsu makan atau makan berlebihan.', '#F6EAC2', 'Lelah, Sedih, Cemas', 'nafsu makan, makan, stres makan', (SELECT id FROM images WHERE file_name = 'issue_appetite.png')),
('burnout', 'Burnout', 'Kelelahan emosional dan mental yang membuat kehilangan motivasi serta energi untuk melakukan aktivitas.', '#D0E6A5', 'Lelah, Stres Berat, Tidak Fokus', 'burnout, exhaustion, keletihan', (SELECT id FROM images WHERE file_name = 'issue_burnout.png')),
('harga-diri-rendah', 'Harga Diri Rendah', 'Perasaan tidak cukup baik, kurang percaya diri, dan sering membandingkan diri dengan orang lain.', '#F7DDE2', 'Cemas, Hampa, Kecewa pada diri sendiri', 'harga diri, percaya diri, jati diri', (SELECT id FROM images WHERE file_name = 'issue_low_self_esteem.png'));

-- Treatments
INSERT INTO treatments (issue_id, title, summary, details, image_id) VALUES
((SELECT id FROM issues WHERE slug = 'depresi'), 'Yoga Exercises', 'Latihan yoga ringan untuk membantu relaksasi', 'Lakukan pose-pose yoga sederhana seperti "child''s pose" dan "cat-cow" selama 15 menit setiap pagi untuk meregangkan tubuh dan menenangkan pikiran. Fokus pada napas dalam dan pergerakan yang lembut.', (SELECT id FROM images WHERE file_name = 'treatment_yoga.png')),
((SELECT id FROM issues WHERE slug = 'kecemasan'), 'Latihan Pernapasan 4-7-8', 'Teknik pernapasan sederhana untuk menenangkan sistem saraf.', 'Duduk dengan nyaman. Tarik napas melalui hidung selama 4 detik, tahan napas selama 7 detik, lalu hembuskan perlahan melalui mulut selama 8 detik. Ulangi 3-5 kali.', (SELECT id FROM images WHERE file_name = 'treatment_breathing.png')),
((SELECT id FROM issues WHERE slug = 'depresi'), 'Jurnal Rasa Syukur', 'Menulis tiga hal yang Anda syukuri setiap hari.', 'Setiap malam sebelum tidur, luangkan waktu 5 menit untuk menulis tiga hal spesifik yang berjalan dengan baik hari ini dan peran Anda di dalamnya. Ini membantu mengalihkan fokus ke hal-hal positif.', (SELECT id FROM images WHERE file_name = 'treatment_journaling.png'));

-- Step 4: Create indexes for performance
CREATE INDEX idx_entries_user_created ON entries(user_id, created_at);
CREATE INDEX idx_entries_mood ON entries(mood_id);
CREATE INDEX idx_user_activities_user_treatment ON user_activities(user_id, treatment_id);
