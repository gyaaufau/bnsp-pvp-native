<?php
// Database configuration for Cooking School
// Auto-detect environment (Docker container vs local)
if (getenv('DOCKER_ENV') === 'true' || file_exists('/.dockerenv')) {
    // Running inside Docker container
    $servername = "db";
} else {
    // Running on host system
    $servername = "127.0.0.1";
}

$username = "root";          // Database username
$password = "password";      // Database password
$dbname = "cooking_school";  // Database name
$port = 3306;               // Database port

// Create MySQLi connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

// Note: PDO removed to avoid driver issues
// Using only MySQLi for all database operations
?>