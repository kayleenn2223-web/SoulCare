<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

// Ensure only logged-in users can access chat history
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Authentication required."]);
    exit;
}

$user_id = $_SESSION["user_id"];
$response_data = ["success" => false, "message" => ""];

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$session_id = $data['session_id'] ?? null;

if (empty($session_id)) {
    $response_data["message"] = "Session ID is required.";
    echo json_encode($response_data);
    exit;
}

// Ensure session belongs to user and is valid
$sql_check_session = "SELECT id FROM chatbot_session WHERE id = ? AND user_id = ?";
if ($stmt = $conn->prepare($sql_check_session)) {
    $stmt->bind_param("ii", $session_id, $user_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 0) {
        $response_data["message"] = "Invalid chat session ID.";
        echo json_encode($response_data);
        exit;
    }
    $stmt->close();
} else {
    $response_data["message"] = "Error checking chat session: " . $conn->error;
    echo json_encode($response_data);
    exit;
}

// Fetch messages from the session
$sql_messages = "SELECT sender, content, timestamp FROM chat_message WHERE session_id = ? ORDER BY timestamp ASC";
if ($stmt = $conn->prepare($sql_messages)) {
    $stmt->bind_param("i", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'sender' => $row['sender'],
            'content' => $row['content'],
            'timestamp' => $row['timestamp']
        ];
    }
    
    $stmt->close();
    
    $response_data["success"] = true;
    $response_data["messages"] = $messages;
} else {
    $response_data["message"] = "Error fetching messages: " . $conn->error;
}

$conn->close();
echo json_encode($response_data);
exit;
?>