<?php
require_once 'config.php';

echo "Adding enhanced treatment activities...\n";

// Add new treatment categories if they don't exist
$categories = [
    ['name' => 'Meditation', 'color_hex' => '#B8E0D2'],
    ['name' => 'Exercise', 'color_hex' => '#D0E6A5'],
    ['name' => 'Creative', 'color_hex' => '#EED7F0'],
    ['name' => 'Mindfulness', 'color_hex' => '#F5E6CC'],
    ['name' => 'Relaxation', 'color_hex' => '#C8B6E2'],
    ['name' => 'Social', 'color_hex' => '#F7DDE2']
];

foreach ($categories as $category) {
    $sql = "INSERT INTO treatment_categories (name, color_hex) VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE color_hex=VALUES(color_hex)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $category['name'], $category['color_hex']);
    $stmt->execute();
}

// Add more self-care activities
$treatments = [
    [
        'issue_id' => null, // General activities
        'title' => 'Meditasi 5 Menit',
        'summary' => 'Latihan pernapasan dan relaksasi untuk menenangkan pikiran',
        'details' => 'Duduk dengan nyaman, fokus pada pernapasan Anda, hirup dan hembuskan secara perlahan selama 5 menit. Jika pikiran mengembara, lembut kembalikan fokus Anda ke napas.',
        'category_name' => 'Meditation'
    ],
    [
        'issue_id' => null,
        'title' => 'Jalan Kaki 10 Menit',
        'summary' => 'Aktivitas ringan untuk menyegarkan pikiran dan tubuh',
        'details' => 'Luangkan waktu untuk berjalan kaki di luar ruangan atau di tempat yang tenang. Fokus pada langkah Anda dan lingkungan sekitar untuk meningkatkan kesadaran.',
        'category_name' => 'Exercise'
    ],
    [
        'issue_id' => null,
        'title' => 'Afirmasi Positif',
        'summary' => 'Pernyataan positif untuk memperkuat harga diri',
        'details' => 'Pilih 3 afirmasi positif yang membuat Anda merasa baik tentang diri sendiri. Ucapkan dengan keras atau tuliskan di jurnal Anda, lakukan ini setiap pagi atau malam.',
        'category_name' => 'Mindfulness'
    ],
    [
        'issue_id' => null,
        'title' => 'Jurnal Cepat',
        'summary' => 'Menulis perasaan secara singkat untuk melepaskan emosi',
        'details' => 'Dalam 5 menit, tuliskan apa yang sedang Anda rasakan tanpa menyensor diri sendiri. Fokus pada perasaan, bukan pikiran logis.',
        'category_name' => 'Creative'
    ],
    [
        'issue_id' => null,
        'title' => 'Mendengarkan Musik Tenang',
        'summary' => 'Musik yang membantu relaksasi dan mengurangi stres',
        'details' => 'Pilih musik instrumental atau alam yang tenang. Fokus sepenuhnya pada suara dan biarkan tubuh Anda rileks.',
        'category_name' => 'Relaxation'
    ],
    [
        'issue_id' => null,
        'title' => 'Kontak Sosial Ringan',
        'summary' => 'Berinteraksi dengan orang yang Anda percayai',
        'details' => 'Hubungi teman atau keluarga. Bicarakan hal-hal ringan atau sekadar mengecek kabar. Koneksi sosial penting untuk kesehatan mental.',
        'category_name' => 'Social'
    ],
    [
        'issue_id' => null,
        'title' => 'Teknik Progressive Muscle Relaxation',
        'summary' => 'Relaksasi otot progresif untuk mengurangi ketegangan',
        'details' => 'Mulai dari ujung kaki hingga kepala, kencangkan otot selama 5 detik lalu lepaskan. Fokus pada perbedaan antara ketegangan dan relaksasi.',
        'category_name' => 'Relaxation'
    ],
    [
        'issue_id' => null,
        'title' => 'Gratitude List',
        'summary' => 'Mencatat hal-hal yang Anda syukuri',
        'details' => 'Tuliskan 3 hal kecil yang Anda syukuri hari ini. Fokus pada hal-hal sederhana seperti makanan, tempat tinggal, atau orang-orang di sekitar Anda.',
        'category_name' => 'Mindfulness'
    ]
];

foreach ($treatments as $treatment) {
    // Get category ID
    $category_id = null;
    $sql_cat = "SELECT id FROM treatment_categories WHERE name = ?";
    $stmt_cat = $conn->prepare($sql_cat);
    $stmt_cat->bind_param("s", $treatment['category_name']);
    $stmt_cat->execute();
    $result_cat = $stmt_cat->get_result();
    if ($row_cat = $result_cat->fetch_assoc()) {
        $category_id = $row_cat['id'];
    }
    $stmt_cat->close();
    
    // Insert treatment
    $sql = "INSERT INTO treatments (issue_id, title, summary, details, category_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $treatment['issue_id'], $treatment['title'], $treatment['summary'], $treatment['details'], $category_id);
    $stmt->execute();
    echo "Added treatment: " . $treatment['title'] . "\n";
}

echo "Enhanced treatment activities added successfully!\n";

$conn->close();
?>