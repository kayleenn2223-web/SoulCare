USE apk_kesehatan_mental;

INSERT INTO issues (slug, title, description, color_hex, common_moods, tags, image_id, gradient_start, gradient_end) VALUES
('kecemasan', 'Kecemasan', 'Perasaan khawatir atau takut yang intens dan terus-menerus tentang situasi sehari-hari.', '#C8B6E2', 'Cemas, Gelisah, Takut', 'cemas, khawatir, panik', NULL, NULL, NULL),
('depresi', 'Depresi', 'Suasana hati yang sangat rendah, kehilangan minat, dan perasaan hampa yang berlangsung lebih lama dari biasanya.', '#A3C7E6', 'Sedih, Hampa, Putus Asa', 'depresi, kesedihan, suasana hati yang buruk', NULL, NULL, NULL),
('insomnia', 'Insomnia', 'membantu tidur, sering terbangun, atau tidur tidak berkualitas yang mempengaruhi energi dan emosi.', '#F5E6CC', 'Lelah, Tidak Fokus, Lesu', 'insomnia, tidur, istirahat', NULL, NULL, NULL),
('stres', 'Stres', 'Ketegangan mental atau emosional akibat tekanan yang berlebihan dalam aktivitas sehari-hari.', '#FFDFD3', 'Tegang, Overthinking, Marah', 'stress, kewalahan, ketegangan', NULL, NULL, NULL),
('overthinking', 'Overthinking', 'Memikirkan secara situasi berlebihan hingga sulit fokus dan menimbulkan kecemasan.', '#EED7F0', 'Overthinking, Cemas, Tidak Fokus', 'overthinking, thought, rumination', NULL, NULL, NULL),
('kesepian', 'Kesepian', 'Perasaan kesepian atau tidak terhubung dengan orang lain meskipun berada di sekitar banyak orang.', '#E8F7F2', 'Kesepian, Sedih, Hampa', 'kesepian, sendirian, terputus', NULL, NULL, NULL),
('kemarahan', 'Masalah Kemarahan', 'berfungsi mengendalikan emosi marah sehingga mudah mengecewakan atau mengecewakan.', '#FFB4A2', 'Marah, Gelisah, Stress', 'marah, lekas marah, frustasi', NULL, NULL, NULL),
('nafsu-makan', 'Masalah Nafsu Makan', 'Perubahan pola makan akibat stres atau emosi, seperti tidak nafsu makan atau makan berlebihan.', '#F6EAC2', 'Lelah, Sedih, Cemas', 'nafsu makan, makan, stres makan', NULL, NULL, NULL),
('burnout', 'Burnout', 'Kelelahan emosional dan mental yang membuat kehilangan motivasi serta energi untuk melakukan aktivitas.', '#D0E6A5', 'Lelah, Stres Berat, Tidak Fokus', 'burnout, exhaustion, keletihan', NULL, NULL, NULL),
('harga-diri-rendah', 'Harga Diri Rendah', 'Perasaan tidak cukup baik, kurang percaya diri, dan sering membandingkan diri dengan orang lain.', '#F7DDE2', 'Cemas, Hampa, Kecewa pada diri sendiri', 'harga diri, percaya diri, jati diri', NULL, NULL, NULL);
