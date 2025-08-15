<?php
// Prevent direct execution
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(403);
    die('Forbidden');
}

if (!isset($conn)) {
    require_once 'db_connection.php';
}

function getAllContacts($searchTerm = '') {
    global $conn;
    $sql = "SELECT * FROM ContactSubmission";

    if (!empty($searchTerm)) {
        $sql .= " WHERE name LIKE ? OR email LIKE ?";
        $searchTerm = "%{$searchTerm}%";
    }

    $sql .= " ORDER BY submittedAt DESC";
    
    $stmt = $conn->prepare($sql);

    if (!empty($searchTerm)) {
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function updateContactStatus($id, $status) {
    global $conn;
    $validStatuses = ['PENDING', 'REPLIED', 'ARCHIVED'];
    if (!in_array($status, $validStatuses)) {
        return false;
    }

    $sql = "UPDATE ContactSubmission SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);
    return $stmt->execute();
}

function deleteContact($id) {
    global $conn;
    $sql = "DELETE FROM ContactSubmission WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
