<?php
require_once 'config.php';

echo "<h2>Adding default journal templates and stickers...</h2>\n";

// Add default journal templates if they don't exist
$template_count_sql = "SELECT COUNT(*) as count FROM journal_templates";
$template_count = $conn->query($template_count_sql)->fetch_assoc()['count'];

if ($template_count == 0) {
    $templates = [
        ['title' => 'Gratitude Journal', 'content' => 'Today I am grateful for:
- 
- 
- 

What made me smile today:
- 

One thing I learned today:
- ', 'color_hex' => '#FFEAA7'],
        
        ['title' => 'Daily Reflection', 'content' => 'How was my day overall?
- 
    
What challenged me today?
- 

What did I do well?
- 

How can I improve tomorrow?
- ', 'color_hex' => '#DDEBFF'],
        
        ['title' => 'Emotion Check-In', 'content' => 'My mood today: 

Emotions I experienced:
- 
- 
- 

What triggered these emotions?
- 

How did I cope with difficult emotions?
- ', 'color_hex' => '#FDECEF']
    ];

    foreach ($templates as $template) {
        $sql = "INSERT INTO journal_templates (title, content, color_hex) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $template['title'], $template['content'], $template['color_hex']);
        $stmt->execute();
        echo "Added template: " . htmlspecialchars($template['title']) . "<br>\n";
    }
    echo "<p style='color: green;'>All templates added successfully!</p>\n";
} else {
    echo "<p>Templates already exist in database.</p>\n";
}

// Add default sticker images if they don't exist
$image_check_sql = "SELECT COUNT(*) as count FROM images WHERE path LIKE 'images/stickers/%'";
$image_count = $conn->query($image_check_sql)->fetch_assoc()['count'];

if ($image_count == 0) {
    $sticker_images = [
        ['file_name' => 'heart.png', 'path' => 'images/stickers/heart.png', 'alt_text' => 'Love Heart', 'usage' => 'icon'],
        ['file_name' => 'star.png', 'path' => 'images/stickers/star.png', 'alt_text' => 'Star', 'usage' => 'icon'],
        ['file_name' => 'smile.png', 'path' => 'images/stickers/smile.png', 'alt_text' => 'Smile', 'usage' => 'icon'],
        ['file_name' => 'sun.png', 'path' => 'images/stickers/sun.png', 'alt_text' => 'Sun', 'usage' => 'icon']
    ];
    
    foreach ($sticker_images as $img) {
        $sql = "INSERT INTO images (file_name, path, alt_text, `usage`) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $img['file_name'], $img['path'], $img['alt_text'], $img['usage']);
        $stmt->execute();
    }
    
    echo "<p>Added sticker images to images table.</p>\n";
} else {
    echo "<p>Sticker images already exist in database.</p>\n";
}

// Get the image IDs for stickers
$sticker_count_sql = "SELECT COUNT(*) as count FROM stickers";
$sticker_count = $conn->query($sticker_count_sql)->fetch_assoc()['count'];

if ($sticker_count == 0) {
    // Get the IDs of our new images
    $last_id_result = $conn->query("SELECT id FROM images WHERE path LIKE 'images/stickers/%' ORDER BY id DESC LIMIT 4");
    $image_ids = [];
    while ($row = $last_id_result->fetch_assoc()) {
        array_unshift($image_ids, $row['id']); // Add to beginning to maintain order
    }
    
    $sticker_names = ["Love", "Star", "Smile", "Sun"];
    
    // Insert stickers using the last 4 image IDs (in correct order)
    for ($i = 0; $i < min(count($sticker_names), count($image_ids)); $i++) {
        $name = $sticker_names[$i];
        $image_id = $image_ids[$i];
        
        $sql = "INSERT INTO stickers (name, image_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $name, $image_id);
        $stmt->execute();
        echo "Added sticker: " . htmlspecialchars($name) . "<br>\n";
    }
    echo "<p style='color: green;'>All stickers added successfully!</p>\n";
} else {
    echo "<p>Stickers already exist in database.</p>\n";
}

echo "<h3>Process completed!</h3>\n";
echo "<p><a href='jurnal.php'>Go to Journal Page</a> | <a href='chatbot.php'>Go to Chatbot</a></p>\n";

$conn->close();
?>