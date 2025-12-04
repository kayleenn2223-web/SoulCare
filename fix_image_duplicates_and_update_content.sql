USE apk_kesehatan_mental;

-- LANGKAH 1: Hapus duplikat gambar, pertahankan entri pertama (ID terendah).
DELETE i1 FROM images i1
INNER JOIN images i2 
WHERE 
    i1.id > i2.id AND 
    i1.file_name = i2.file_name;

-- LANGKAH 2: Tambahkan batasan unik untuk mencegah duplikat di masa mendatang.
-- (Perintah ini mungkin gagal jika duplikat sudah terhapus, dan itu tidak apa-apa).
ALTER TABLE images ADD UNIQUE (file_name);

-- LANGKAH 3: Jalankan kembali perintah UPDATE yang sebelumnya gagal.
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

UPDATE treatments SET 
    details = 'Lakukan pose-pose yoga sederhana seperti "child''s pose" dan "cat-cow" selama 15 menit setiap pagi untuk meregangkan tubuh dan menenangkan pikiran. Fokus pada napas dalam dan pergerakan yang lembut.',
    image_id = (SELECT id FROM images WHERE file_name = 'treatment_yoga.png')
WHERE title = 'Yoga Exercises';
