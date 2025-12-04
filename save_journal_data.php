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
$response = ["success" => false, "message" => ""];

// Get the POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if ($data === null) {
    $response["message"] = "Invalid JSON input.";
    echo json_encode($response);
    exit;
}

$content = $data['content'] ?? ''; // Changed from 'entry_text' to 'content' to match script.js
$mood_name = $data['mood'] ?? '';
$hashtags_array = $data['tags'] ?? [];
$hashtags_string = implode(',', $hashtags_array); // Convert array to comma-separated string

// The new schema also has 'title' and 'issue_id' which are not in the current form.
$title = $data['title'] ?? null;
$issue_id = $data['issue_id'] ?? null;
$sticker_id = $data['sticker_id'] ?? null;
$background_color = $data['background_color'] ?? null;
$placed_stickers = $data['placed_stickers'] ?? null;

// Store placed stickers as JSON in the content field if they exist alongside text content
if (!empty($placed_stickers)) {
    $placed_stickers_json = json_encode($placed_stickers);
    // Append sticker information to content
    $content .= "\n[Stickers: " . $placed_stickers_json . "]";
}

if (empty($content)) {
    $response["message"] = "Journal entry cannot be empty.";
    echo json_encode($response);
    exit;
}
if (empty($mood_name)) {
    $response["message"] = "Mood cannot be empty.";
    echo json_encode($response);
    exit;
}

// Get mood_id from mood_name
$mood_id = null;
$sql_get_mood_id = "SELECT id FROM moods WHERE name = ?";
if ($stmt_get_mood_id = $conn->prepare($sql_get_mood_id)) {
    $stmt_get_mood_id->bind_param("s", $mood_name);
    $stmt_get_mood_id->execute();
    $result_mood_id = $stmt_get_mood_id->get_result();
    if ($row_mood_id = $result_mood_id->fetch_assoc()) {
        $mood_id = $row_mood_id['id'];
    }
    $stmt_get_mood_id->close();
}
if (is_null($mood_id)) {
    $response["message"] = "Invalid mood selected.";
    echo json_encode($response);
    exit;
}


// Start a transaction
$conn->begin_transaction();

try {
    // New INSERT statement for the 'entries' table
    $sql_entry = "INSERT INTO entries (user_id, mood_id, title, content, hashtags, issue_id) VALUES (?, ?, ?, ?, ?, ?)";
    
    if ($stmt = $conn->prepare($sql_entry)) {
        // Note: issue_id can be null, so we bind it as string or integer carefully.
        // For simplicity, we'll rely on MySQL to cast NULL correctly.
        // user_id, mood_id, issue_id are integers. title, content, hashtags are strings.
        $stmt->bind_param("iisssi", $user_id, $mood_id, $title, $content, $hashtags_string, $issue_id);
        
        if (!$stmt->execute()) {
            throw new Exception("Error saving journal entry: " . $stmt->error);
        }
        $stmt->close();
        
        $conn->commit();
        $response["success"] = true;
        $response["message"] = "Journal entry saved successfully.";
        $response["entry_id"] = $conn->insert_id; // Return the new entry ID

    } else {
        throw new Exception("Error preparing journal entry statement: " . $conn->error);
    }

} catch (Exception $e) {
    $conn->rollback();
    $response["message"] = "Transaction failed: " . $e->getMessage();
}

$conn->close();
echo json_encode($response);
exit;
?>