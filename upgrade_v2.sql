USE apk_kesehatan_mental;

-- Upgrade v2: Add new features and enhancements

-- Add columns to moods table
ALTER TABLE moods ADD color_hex VARCHAR(10);
ALTER TABLE moods ADD animation_type VARCHAR(50); -- bounce / glow / pulse

-- Add columns to issues table
ALTER TABLE issues ADD color_hex VARCHAR(10);
ALTER TABLE issues ADD gradient_start VARCHAR(10);
ALTER TABLE issues ADD gradient_end VARCHAR(10);
ALTER TABLE issues ADD common_moods VARCHAR(255); -- contoh: "sad, anxious"
ALTER TABLE issues ADD tags VARCHAR(255);

-- Create stickers table
CREATE TABLE stickers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  image_id INT,
  FOREIGN KEY (image_id) REFERENCES images(id)
);

-- Create treatment_categories table
CREATE TABLE treatment_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  color_hex VARCHAR(10)
);

-- Create journal_templates table
CREATE TABLE journal_templates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150),
  content TEXT,
  color_hex VARCHAR(10)
);

-- Create animations table
CREATE TABLE animations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  type ENUM('bounce','pulse','glow','wiggle'),
  intensity VARCHAR(20)
);

-- Create user_preferences table
CREATE TABLE user_preferences (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  theme_color VARCHAR(20),
  default_mood_id INT,
  FOREIGN KEY (user_id) REFERENCES users(id)
);