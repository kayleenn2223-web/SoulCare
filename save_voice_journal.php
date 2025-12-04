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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle file upload if it's a multipart form
    if (isset($_FILES['audio'])) {
        $audio_file = $_FILES['audio'];
        
        // Validate file
        if ($audio_file['error'] !== UPLOAD_ERR_OK) {
            $response["message"] = "Error uploading audio file.";
            echo json_encode($response);
            exit;
        }
        
        // Create uploads directory if it doesn't exist
        $upload_dir = "uploads/voice_journals/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Generate unique filename
        $filename = $user_id . '_' . time() . '_' . basename($audio_file['name']);
        $upload_path = $upload_dir . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($audio_file['tmp_name'], $upload_path)) {
            // Save to database
            $mood_name = $_POST['mood'] ?? '';
            $content = $_POST['content'] ?? '';
            $title = $_POST['title'] ?? 'Voice Journal Entry';
            $tags = $_POST['tags'] ?? '';
            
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
            
            // Insert into entries table
            $sql_entry = "INSERT INTO entries (user_id, mood_id, title, content, hashtags) VALUES (?, ?, ?, ?, ?)";
            if ($stmt = $conn->prepare($sql_entry)) {
                $stmt->bind_param("iisss", $user_id, $mood_id, $title, $upload_path, $tags);
                
                if ($stmt->execute()) {
                    $response["success"] = true;
                    $response["message"] = "Voice journal saved successfully.";
                    $response["file_path"] = $upload_path;
                    $response["entry_id"] = $conn->insert_id;
                } else {
                    $response["message"] = "Error saving to database: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $response["message"] = "Error preparing statement: " . $conn->error;
            }
        } else {
            $response["message"] = "Failed to save audio file.";
        }
    } else {
        // Handle audio blob via POST body
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if ($data !== null) {
            // Handle the data passed from JavaScript
            $mood_name = $data['mood'] ?? '';
            $content = $data['content'] ?? '';
            $title = 'Voice Journal Entry';
            $tags = $data['tags'] ?? '';
            $audio_blob = $data['audio'] ?? null;
            
            // Save the audio blob to file
            if ($audio_blob) {
                $upload_dir = "uploads/voice_journals/";
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $filename = $user_id . '_' . time() . '.webm';
                $upload_path = $upload_dir . $filename;
                
                $audio_data = base64_decode(substr($audio_blob, strpos($audio_blob, ",") + 1));
                
                if (file_put_contents($upload_path, $audio_data)) {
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
                    
                    // Insert into entries table
                    $sql_entry = "INSERT INTO entries (user_id, mood_id, title, content, hashtags) VALUES (?, ?, ?, ?, ?)";
                    if ($stmt = $conn->prepare($sql_entry)) {
                        $stmt->bind_param("iisss", $user_id, $mood_id, $title, $upload_path, $tags);
                        
                        if ($stmt->execute()) {
                            $response["success"] = true;
                            $response["message"] = "Voice journal saved successfully.";
                            $response["file_path"] = $upload_path;
                            $response["entry_id"] = $conn->insert_id;
                        } else {
                            $response["message"] = "Error saving to database: " . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        $response["message"] = "Error preparing statement: " . $conn->error;
                    }
                } else {
                    $response["message"] = "Failed to save audio file.";
                }
            } else {
                $response["message"] = "No audio data provided.";
            }
        } else {
            $response["message"] = "Invalid data format.";
        }
    }
} else {
    $response["message"] = "Invalid request method.";
}

echo json_encode($response);
exit;
?>