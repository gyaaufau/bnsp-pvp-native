<?php
// Prevent direct execution
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(403);
    die('Forbidden');
}

if (!isset($conn)) {
    require_once 'db_connection.php';
}

function getCategories() {
    global $conn;
    $sql = "SELECT id, name FROM Category ORDER BY name ASC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getChefs() {
    global $conn;
    $sql = "SELECT id, name FROM User WHERE role = 'CHEF' ORDER BY name ASC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAuthors() {
    global $conn;
    $sql = "SELECT id, name FROM User WHERE role IN ('CHEF', 'ADMIN') ORDER BY name ASC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// The JSON response part is kept for potential legacy/JS use
if (isset($_GET['type'])) {
    header('Content-Type: application/json');

    function sendResponse($success, $message, $data = null) {
        echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
        exit;
    }

    $type = $_GET['type'];
    switch ($type) {
        case 'categories':
            sendResponse(true, 'Categories retrieved', getCategories());
            break;
        case 'chefs':
            sendResponse(true, 'Chefs retrieved', getChefs());
            break;
        case 'authors':
            sendResponse(true, 'Authors retrieved', getAuthors());
            break;
        default:
            sendResponse(false, 'Invalid type parameter.');
    }
}
