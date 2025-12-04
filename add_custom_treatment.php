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

$title = $data['title'] ?? '';
$summary = $data['summary'] ?? '';
$details = $data['details'] ?? '';
$category_id = $data['category_id'] ?? null;

if (empty($title) || empty($summary) || empty($details)) {
    $response["message"] = "Title, summary, and details are required.";
    echo json_encode($response);
    exit;
}

// Validate category_id if provided
if (!is_null($category_id)) {
    $category_id = (int)$category_id;
    $sql_check = "SELECT id FROM treatment_categories WHERE id = ?";
    if ($stmt_check = $conn->prepare($sql_check)) {
        $stmt_check->bind_param("i", $category_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        if ($result_check->num_rows == 0) {
            $response["message"] = "Invalid category ID.";
            echo json_encode($response);
            exit;
        }
        $stmt_check->close();
    }
}

// Insert the new treatment
$sql_insert = "INSERT INTO treatments (issue_id, title, summary, details, category_id) VALUES (?, ?, ?, ?, ?)";
if ($stmt = $conn->prepare($sql_insert)) {
    $issue_id = null;  // Custom treatments are not tied to specific issues
    $stmt->bind_param("isssi", $issue_id, $title, $summary, $details, $category_id);
    
    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Custom treatment added successfully.";
        $response["treatment_id"] = $conn->insert_id;
    } else {
        $response["message"] = "Error adding treatment: " . $stmt->error;
    }
    $stmt->close();
} else {
    $response["message"] = "Error preparing statement: " . $conn->error;
}

$conn->close();
echo json_encode($response);
exit;
?>