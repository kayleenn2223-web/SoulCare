USE apk_kesehatan_mental;

-- Placeholder images for issues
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
('issue_low_self_esteem.png', 'https://placehold.co/100x100/F7DDE2/5D646D?text=Harga+Diri', 'Ilustrasi Harga Diri Rendah', 'banner');

-- Placeholder images for treatments
INSERT INTO images (file_name, path, alt_text, `usage`) VALUES
('treatment_yoga.png', 'https://placehold.co/100x100/B8E0D2/5D646D?text=Yoga', 'Ilustrasi Yoga', 'treatment'),
('treatment_breathing.png', 'https://placehold.co/100x100/DDEBFF/5D646D?text=Pernapasan', 'Ilustrasi Latihan Pernapasan', 'treatment'),
('treatment_journaling.png', 'https://placehold.co/100x100/FFF6D1/5D646D?text=Menulis', 'Ilustrasi Menulis Jurnal', 'treatment');

-- Link images to issues
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_anxiety.png') WHERE slug = 'kecemasan';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_depression.png') WHERE slug = 'depresi';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_insomnia.png') WHERE slug = 'insomnia';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_stress.png') WHERE slug = 'stres';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_overthinking.png') WHERE slug = 'overthinking';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_loneliness.png') WHERE slug = 'kesepian';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_anger.png') WHERE slug = 'kemarahan';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_appetite.png') WHERE slug = 'nafsu-makan';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_burnout.png') WHERE slug = 'burnout';
UPDATE issues SET image_id = (SELECT id FROM images WHERE file_name = 'issue_low_self_esteem.png') WHERE slug = 'harga-diri-rendah';

-- Add details and images to existing treatments
UPDATE treatments SET 
    details = 'Lakukan pose-pose yoga sederhana seperti "child''s pose" dan "cat-cow" selama 15 menit setiap pagi untuk meregangkan tubuh dan menenangkan pikiran. Fokus pada napas dalam dan pergerakan yang lembut.',
    image_id = (SELECT id FROM images WHERE file_name = 'treatment_yoga.png')
WHERE title = 'Yoga Exercises';

-- Insert new treatments with details and images
INSERT INTO treatments (issue_id, title, summary, details, image_id) VALUES
((SELECT id FROM issues WHERE slug = 'kecemasan'), 'Latihan Pernapasan 4-7-8', 'Teknik pernapasan sederhana untuk menenangkan sistem saraf.', 'Duduk dengan nyaman. Tarik napas melalui hidung selama 4 detik, tahan napas selama 7 detik, lalu hembuskan perlahan melalui mulut selama 8 detik. Ulangi 3-5 kali.', (SELECT id FROM images WHERE file_name = 'treatment_breathing.png')),
((SELECT id FROM issues WHERE slug = 'depresi'), 'Jurnal Rasa Syukur', 'Menulis tiga hal yang Anda syukuri setiap hari.', 'Setiap malam sebelum tidur, luangkan waktu 5 menit untuk menulis tiga hal spesifik yang berjalan dengan baik hari ini dan peran Anda di dalamnya. Ini membantu mengalihkan fokus ke hal-hal positif.', (SELECT id FROM images WHERE file_name = 'treatment_journaling.png'));
