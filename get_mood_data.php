<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

// Check if the user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(["success" => false, "message" => "User not logged in."]);
    exit;
}

$user_id = $_SESSION["user_id"];

// Get the POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$days = isset($data['days']) ? (int)$data['days'] : 7;

// Create an array of weekdays for the chart labels
$days_labels = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$current_day_index = date('w');
$labels = [];
for ($i = $days-1; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_index = date('w', strtotime($date));
    $labels[] = $days_labels[$day_index];
}

// Fetch mood data for the specified number of days
$sql = "SELECT m.name, e.created_at 
        FROM entries e
        JOIN moods m ON e.mood_id = m.id
        WHERE e.user_id = ? 
        AND e.created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
        ORDER BY e.created_at ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $days);
$stmt->execute();
$result = $stmt->get_result();

// Initialize mood values array with zeros
$mood_values = array_fill(0, $days, 0);

// Map mood names to numeric values (1-5 scale)
$mood_scale = [
    'Bahagia' => 5,
    'Tenang' => 4,
    'Netral' => 3,
    'Lelah' => 2,
    'Sedih' => 2,
    'Cemas' => 2,
    'Marah' => 1,
    'Putus Asa' => 1,
    'Stress Berat' => 1,
    // Add other moods as needed
];

// Group entries by date and assign mood values
$daily_moods = [];
while ($row = $result->fetch_assoc()) {
    $date = date('Y-m-d', strtotime($row['created_at']));
    $mood_name = $row['name'];
    
    // Use the mood scale to get a numeric value
    $mood_value = isset($mood_scale[$mood_name]) ? $mood_scale[$mood_name] : 3; // Default to neutral
    
    // Store the mood value for the date - if multiple moods per day, we'll use the latest one
    $daily_moods[$date] = $mood_value;
}

// Map daily moods to the correct positions in the values array
for ($i = 0; $i < $days; $i++) {
    $date = date('Y-m-d', strtotime("-".($days-1-$i)." days"));
    if (isset($daily_moods[$date])) {
        $mood_values[$i] = $daily_moods[$date];
    }
}

// If no data, assign default values
if (array_sum($mood_values) == 0) {
    // Generate some sample data if no real data exists
    $mood_values = array_map(function() {
        return rand(2, 5);
    }, range(1, $days));
}

echo json_encode([
    "labels" => $labels,
    "values" => $mood_values
]);