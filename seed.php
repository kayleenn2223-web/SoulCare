<?php
require_once 'config.php';

// Function to generate a UUID (for user_id, entry_id, issue_id, tag_id, activity_id)
function generate_uuid() {
    return sprintf( '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ),
        mt_rand( 0, 0xffff ),
        mt_rand( 0, 0x0fff ) | 0x4000,
        mt_rand( 0, 0x3fff ) | 0x8000,
        mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff )
    );
}

// Seed Main Issues
$main_issues = [
    ['Depression', 'Feeling persistently sad, empty, or irritable, accompanied by physical and cognitive changes that significantly affect the ability to function.'],
    ['Insomnia', 'Difficulty falling or staying asleep, or having poor quality sleep despite adequate opportunity to sleep, leading to daytime impairment.'],
    ['Anxiety', 'Excessive worry, fear, or apprehension that is difficult to control and causes significant distress or impairment in social, occupational, or other important areas of functioning.'],
    ['Appetite', 'Significant changes in appetite or eating habits, including increased or decreased appetite, weight gain or loss, or preoccupation with food or body image.'],
    ['Angry', 'Frequent or intense feelings of anger, irritability, or rage that are disproportionate to the situation and cause distress or impair functioning.'],
    ['Distracted', 'Difficulty concentrating, maintaining attention, or easily being sidetracked, leading to problems with productivity, learning, or daily tasks.']
];

foreach ($main_issues as $issue) {
    $issue_id = generate_uuid();
    $name = $issue[0];
    $description = $issue[1];
    $sql = "INSERT INTO main_issue (issue_id, name, description) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE description=VALUES(description)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sss", $issue_id, $name, $description);
        $stmt->execute();
        $stmt->close();
    }
}
echo "Main issues seeded.<br>";

// Seed Hashtags
$hashtags = ['Lonely', 'Sad', 'Grateful', 'Productive', 'Happy', 'Excited', 'Tired', 'Stressed', 'Relaxed', 'Motivated'];
foreach ($hashtags as $tag_name) {
    $tag_id = generate_uuid();
    $sql = "INSERT INTO hashtag (tag_id, tag_name) VALUES (?, ?) ON DUPLICATE KEY UPDATE tag_name=VALUES(tag_name)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ss", $tag_id, $tag_name);
        $stmt->execute();
        $stmt->close();
    }
}
echo "Hashtags seeded.<br>";

// Seed Treatment Activities
$treatment_activities = [
    ['Yoga Exercises', 'Meningkatkan fleksibilitas dan menenangkan pikiran.', 'assets/yoga-icon.svg'],
    ['Guided Imagery', 'Menggunakan imajinasi untuk relaksasi dan visualisasi positif.', 'assets/mountain-icon.svg'],
    ['Deep Breathing', 'Meredakan stres dan kecemasan dengan pernapasan dalam.', 'assets/lungs-icon.svg'],
    ['Running', 'Melepaskan endorfin untuk meningkatkan suasana hati.', 'assets/running-icon.svg'],
    ['Cycling', 'Aktivitas kardio yang baik untuk kesehatan fisik dan mental.', 'assets/cycling-icon.svg'],
    ['Meditation', 'Meningkatkan kesadaran diri dan mengurangi stres.', 'assets/meditation-icon.svg'],
    ['Talk Therapy', 'Membantu memproses emosi dan mengembangkan strategi koping.', 'assets/talk-therapy-icon.svg']
];

foreach ($treatment_activities as $activity) {
    $activity_id = generate_uuid();
    $title = $activity[0];
    $description = $activity[1];
    $icon_path = $activity[2];
    $sql = "INSERT INTO treatment_activity (activity_id, title, description, icon_path) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE description=VALUES(description), icon_path=VALUES(icon_path)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssss", $activity_id, $title, $description, $icon_path);
        $stmt->execute();
        $stmt->close();
    }
}
echo "Treatment activities seeded.<br>";

$conn->close();
echo "Database seeding complete.";
?>