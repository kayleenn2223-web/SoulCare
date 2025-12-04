<?php
// Database configuration for mood_tracker
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Assuming XAMPP default user
define('DB_PASSWORD', '');     // Assuming XAMPP default password
define('DB_NAME', 'apk_kesehatan_mental');

// Gemini API configuration
// define('GEMINI_API_KEY', 'AIzaSyDjLZMnHqwo9xV3ndq5FTm8kor8xB7kP-c');
define('OPENROUTER_API_KEY', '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');

// Attempt to connect to MySQL database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

?>