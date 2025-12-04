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

$treatment_id = $data['treatment_id'] ?? null;
$action = $data['action'] ?? null; // 'checked' or 'unchecked'

if (empty($treatment_id) || empty($action)) {
    $response["message"] = "Treatment ID and action are required.";
    echo json_encode($response);
    exit;
}

// Start a transaction
$conn->begin_transaction();

try {
    if ($action === 'checked') {
        // Insert activity
        $sql = "INSERT INTO user_activities (user_id, treatment_id, performed_at) VALUES (?, ?, NOW())";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ii", $user_id, $treatment_id);
            if (!$stmt->execute()) {
                throw new Exception("Error inserting user activity: " . $stmt->error);
            }
            $stmt->close();
        } else {
            throw new Exception("Error preparing insert statement: " . $conn->error);
        }
    } else if ($action === 'unchecked') {
        // Delete most recent activity for today
        $sql = "DELETE FROM user_activities WHERE user_id = ? AND treatment_id = ? AND DATE(performed_at) = CURDATE() ORDER BY performed_at DESC LIMIT 1";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ii", $user_id, $treatment_id);
            if (!$stmt->execute()) {
                throw new Exception("Error deleting user activity: " . $stmt->error);
            }
            $stmt->close();
        } else {
            throw new Exception("Error preparing delete statement: " . $conn->error);
        }
    } else {
        throw new Exception("Invalid action provided.");
    }

    // Get updated weekly count for the treatment
    $weekly_count = 0;
    $sql_count = "SELECT COUNT(*) FROM user_activities WHERE user_id = ? AND treatment_id = ? AND performed_at >= CURDATE() - INTERVAL (WEEKDAY(CURDATE()) + 7) DAY"; // Activities in the last 7 days starting from Monday
    if ($stmt_count = $conn->prepare($sql_count)) {
        $stmt_count->bind_param("ii", $user_id, $treatment_id);
        $stmt_count->execute();
        $stmt_count->bind_result($weekly_count);
        $stmt_count->fetch();
        $stmt_count->close();
    } else {
        throw new Exception("Error preparing count statement: " . $conn->error);
    }

    $conn->commit();
    $response["success"] = true;
    $response["message"] = "Activity updated successfully.";
    $response["updated_count"] = $weekly_count;

} catch (Exception $e) {
    $conn->rollback();
    $response["message"] = "Transaction failed: " . $e->getMessage();
}

$conn->close();
echo json_encode($response);
exit;
?>