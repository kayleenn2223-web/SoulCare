<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

// Check database connection
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

// Ensure only logged-in users can use the chatbot
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Authentication required."]);
    exit;
}

$user_id = $_SESSION["user_id"];
$response_data = ["success" => false, "message" => ""];

// Check if OpenRouter API key is defined
if (!defined('OPENROUTER_API_KEY') || empty(OPENROUTER_API_KEY)) {
    error_log("OPENROUTER_API_KEY is not properly configured in config.php!");
    $response_data["message"] = "Chatbot is not configured. Please add your OpenRouter API key to config.php file.";
    echo json_encode($response_data);
    exit;
}

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$user_message = $data['message'] ?? '';
$session_id = $data['session_id'] ?? null; // For continuing a conversation

if (empty($user_message)) {
    $response_data["message"] = "Message cannot be empty.";
    echo json_encode($response_data);
    exit;
}

$conn->begin_transaction();

try {
    // 1. Manage Chat Session
    if (!$session_id) {
        // Create new session
        $sql_new_session = "INSERT INTO chatbot_session (user_id, start_time) VALUES (?, NOW())";
        if ($stmt = $conn->prepare($sql_new_session)) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $session_id = $conn->insert_id;
            $stmt->close();
        } else {
            throw new Exception("Error creating new chat session: " . $conn->error);
        }
    } else {
        // Ensure session belongs to user and is valid
        $sql_check_session = "SELECT id FROM chatbot_session WHERE id = ? AND user_id = ?";
        if ($stmt = $conn->prepare($sql_check_session)) {
            $stmt->bind_param("ii", $session_id, $user_id);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows === 0) {
                throw new Exception("Invalid chat session ID.");
            }
            $stmt->close();
        } else {
            throw new Exception("Error checking chat session: " . $conn->error);
        }
    }

    // 2. Save User Message
    $sql_save_user_msg = "INSERT INTO chat_message (session_id, sender, content) VALUES (?, 'user', ?)";
    if ($stmt = $conn->prepare($sql_save_user_msg)) {
        $stmt->bind_param("is", $session_id, $user_message);
        $stmt->execute();
        $stmt->close();
    } else {
        throw new Exception("Error saving user message: " . $conn->error);
    }

    // 3. Prepare conversation history for OpenRouter (limited to last few messages for context)
    $conversation_history = [];
    $sql_history = "SELECT sender, content FROM chat_message WHERE session_id = ? ORDER BY timestamp DESC LIMIT 10"; // Last 10 messages for context
    if ($stmt_history = $conn->prepare($sql_history)) {
        $stmt_history->bind_param("i", $session_id);
        $stmt_history->execute();
        $result_history = $stmt_history->get_result();
        while ($row = $result_history->fetch_assoc()) {
            $conversation_history[] = [
                'role' => ($row['sender'] === 'user') ? 'user' : 'assistant',
                'content' => $row['content']
            ];
        }
        $stmt_history->close();
    }
    // Reverse history to be chronological
    $conversation_history = array_reverse($conversation_history);

    // Add current user message to history
    $conversation_history[] = [
        'role' => 'user',
        'content' => $user_message
    ];

    // 4. Call OpenRouter API
    $openrouter_api_url = "https://openrouter.ai/api/v1/chat/completions";

    // Prepare request in the correct format for OpenRouter
    $payload = [
        "model" => "openai/gpt-3.5-turbo", // Or any other model available on OpenRouter
        "messages" => $conversation_history
    ];

    $ch = curl_init($openrouter_api_url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . OPENROUTER_API_KEY,
        'HTTP-Referer: http://localhost', // Replace with your actual domain
        'X-Title: Mental Health Chatbot' // Replace with your actual app name
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local testing, remove in production!
    curl_setopt($ch, CURLOPT_TIMEOUT, 45); // Increase timeout for AI processing
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow redirects
    curl_setopt($ch, CURLOPT_MAXREDIRS, 3);

    $openrouter_response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    $error_no = curl_errno($ch);
    curl_close($ch);

    if ($curl_error) {
        error_log("cURL Error: " . $curl_error . " (Error No: $error_no)");
        throw new Exception("cURL Error: " . $curl_error . " (Error No: $error_no)");
    }

    if ($http_code === 401) {
        error_log("OpenRouter API 401 Error - Invalid API key: " . $openrouter_response);
        throw new Exception("Invalid API key. Please check your OpenRouter API key configuration.");
    } else if ($http_code === 404) {
        error_log("OpenRouter API 404 Error - Endpoint not found: " . $openrouter_response);
        error_log("API URL attempted: " . $openrouter_api_url);
        throw new Exception("API endpoint not found. Please verify the OpenRouter API endpoint.");
    } else if ($http_code === 429) {
        error_log("OpenRouter API 429 Error - Quota exceeded: " . $openrouter_response);
        $chatbot_reply = "Maaf, kuota percakapan gratis hari ini sudah habis. Silakan coba kembali besok.";
    } else if ($http_code === 500 || $http_code === 503) {
        error_log("OpenRouter API $http_code Error - Service unavailable: " . $openrouter_response);
        throw new Exception("Layanan OpenRouter sedang tidak tersedia. Silakan coba beberapa saat lagi.");
    } else if ($http_code !== 200) {
        error_log("OpenRouter API Error (HTTP $http_code): " . ($openrouter_response ?? 'No response'));
        error_log("Response body: " . $openrouter_response);
        throw new Exception("OpenRouter API call failed. HTTP Code: $http_code. Response: " . substr($openrouter_response, 0, 300));
    } else {
        $openrouter_response_data = json_decode($openrouter_response, true);

        if (!isset($openrouter_response_data['choices'][0]['message']['content'])) {
            error_log("OpenRouter API response missing expected structure: " . $openrouter_response);
            throw new Exception("OpenRouter API returned unexpected response structure.");
        }

        $chatbot_reply = $openrouter_response_data['choices'][0]['message']['content'];
    }

    // 5. Save Chatbot Reply
    $sql_save_bot_msg = "INSERT INTO chat_message (session_id, sender, content) VALUES (?, 'model', ?)";
    if ($stmt = $conn->prepare($sql_save_bot_msg)) {
        $stmt->bind_param("is", $session_id, $chatbot_reply);
        $stmt->execute();
        $stmt->close();
    } else {
        throw new Exception("Error saving bot message: " . $conn->error);
    }

    $conn->commit();
    $response_data["success"] = true;
    $response_data["message"] = "Message processed.";
    $response_data["reply"] = $chatbot_reply;
    $response_data["session_id"] = $session_id;

} catch (Exception $e) {
    $conn->rollback();
    $response_data["message"] = "Transaction failed: " . $e->getMessage();
    error_log("Chatbot API Error for user $user_id: ". $e->getMessage());
}

$conn->close();
echo json_encode($response_data);
exit;
?>


