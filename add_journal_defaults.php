<?php
require_once 'config.php';

echo "Adding default journal templates and stickers...\n";

// Add default journal templates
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
    echo "Added template: " . $template['title'] . "\n";
}

// Add default stickers
$sticker_sql = "SELECT COUNT(*) as count FROM stickers";
$result = $conn->query($sticker_sql);
$count = $result->fetch_assoc()['count'];

if ($count == 0) {
    // Create default image entries for stickers
    $images = [
        ['file_name' => 'heart.png', 'path' => 'images/stickers/heart.png', 'alt_text' => 'Love Heart', 'usage' => 'icon'],
        ['file_name' => 'star.png', 'path' => 'images/stickers/star.png', 'alt_text' => 'Star', 'usage' => 'icon'],
        ['file_name' => 'smile.png', 'path' => 'images/stickers/smile.png', 'alt_text' => 'Smile', 'usage' => 'icon'],
        ['file_name' => 'sun.png', 'path' => 'images/stickers/sun.png', 'alt_text' => 'Sun', 'usage' => 'icon']
    ];
    
    foreach ($images as $img) {
        $sql = "INSERT INTO images (file_name, path, alt_text, `usage`) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $img['file_name'], $img['path'], $img['alt_text'], $img['usage']);
        $stmt->execute();
    }
    
    // Now insert stickers
    $last_id = $conn->insert_id;
    for ($i = 0; $i < 4; $i++) {
        $name = ["Love", "Star", "Smile", "Sun"][$i];
        $image_id = $last_id - 3 + $i; // Adjust based on how many were added
        
        $sql = "INSERT INTO stickers (name, image_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $name, $image_id);
        $stmt->execute();
        echo "Added sticker: " . $name . "\n";
    }
}

echo "Default journal templates and stickers added successfully!\n";

$conn->close();
?>