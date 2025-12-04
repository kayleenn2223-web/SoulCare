<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

// Check if the user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "User not logged in."]);
    exit;
}

$user_id = $_SESSION["user_id"];
$response = ["success" => false, "message" => "An unknown error occurred."];

// Get the POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if ($data === null) {
    $response["message"] = "Invalid JSON input.";
    echo json_encode($response);
    exit;
}

$mood_name = $data['mood'] ?? '';
$issue_ids = $data['issues'] ?? [];

if (empty($mood_name)) {
    $response["message"] = "Mood cannot be empty.";
    echo json_encode($response);
    exit;
}

// Start a transaction
$conn->begin_transaction();

try {
    // 1. Get the mood_id from the mood_name
    $mood_id = null;
    $sql_get_mood = "SELECT id FROM moods WHERE name = ?";
    if ($stmt_get_mood = $conn->prepare($sql_get_mood)) {
        $stmt_get_mood->bind_param("s", $mood_name);
        $stmt_get_mood->execute();
        $result_mood = $stmt_get_mood->get_result();
        if ($row_mood = $result_mood->fetch_assoc()) {
            $mood_id = $row_mood['id'];
        }
        $stmt_get_mood->close();
    }
    
    if (is_null($mood_id)) {
        throw new Exception("Invalid mood name provided.");
    }

    // 2. Prepare the issue_id.
    // The schema only allows one issue_id per entry, so we'll take the first one if multiple are selected.
    $issue_id_to_save = !empty($issue_ids) ? (int)$issue_ids[0] : null;

    // 3. Save the mood and optional issue as a new entry
    // A mood tracking entry is a journal entry with no title or content for now.
    $sql_entry = "INSERT INTO entries (user_id, mood_id, issue_id, title, content) VALUES (?, ?, ?, ?, ?)";
    if ($stmt_entry = $conn->prepare($sql_entry)) {
        $title = "Mood Entry for " . date("Y-m-d");
        $content = "Mood tracked: " . $mood_name;
        
        $stmt_entry->bind_param("iiiss", $user_id, $mood_id, $issue_id_to_save, $title, $content);
        
        if (!$stmt_entry->execute()) {
            throw new Exception("Error saving mood entry: " . $stmt_entry->error);
        }
        $stmt_entry->close();
    } else {
        throw new Exception("Error preparing entry statement: " . $conn->error);
    }

    $conn->commit();
    $response["success"] = true;
    $response["message"] = "Mood saved successfully.";

} catch (Exception $e) {
    $conn->rollback();
    $response["message"] = "Transaction failed: " . $e->getMessage();
}

$conn->close();
echo json_encode($response);
exit;
?>