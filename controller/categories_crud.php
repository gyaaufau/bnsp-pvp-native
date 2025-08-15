<?php
// Prevent direct execution
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(403);
    die('Forbidden');
}

if (!isset($conn)) {
    require_once 'db_connection.php';
}

function getAllCategories($searchTerm = '') {
    global $conn;
    $sql = "SELECT c.*,
            (SELECT COUNT(*) FROM Activity WHERE categoryId = c.id) as activity_count,
            (SELECT COUNT(*) FROM NewsArticle WHERE categoryId = c.id) as article_count
            FROM Category c";

    if (!empty($searchTerm)) {
        $sql .= " WHERE c.name LIKE ?";
        $searchTerm = "%{$searchTerm}%";
    }

    $sql .= " ORDER BY c.name ASC";
    
    $stmt = $conn->prepare($sql);

    if (!empty($searchTerm)) {
        $stmt->bind_param("s", $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getCategoryById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM Category WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function createCategory($data) {
    global $conn;
    
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name']));
    
    $checkExisting = $conn->prepare("SELECT id FROM Category WHERE name = ? OR slug = ?");
    $checkExisting->bind_param("ss", $data['name'], $slug);
    $checkExisting->execute();
    if ($checkExisting->get_result()->num_rows > 0) {
        return false; // Already exists
    }

    $sql = "INSERT INTO Category (name, slug) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $data['name'], $slug);
    return $stmt->execute();
}

function updateCategory($data) {
    global $conn;
    $id = intval($data['id']);
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name']));

    $checkExisting = $conn->prepare("SELECT id FROM Category WHERE (name = ? OR slug = ?) AND id != ?");
    $checkExisting->bind_param("ssi", $data['name'], $slug, $id);
    $checkExisting->execute();
    if ($checkExisting->get_result()->num_rows > 0) {
        return false; // Already exists
    }

    $sql = "UPDATE Category SET name = ?, slug = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $data['name'], $slug, $id);
    return $stmt->execute();
}

function deleteCategory($id) {
    global $conn;
    
    // Check if category is being used
    $checkUsage = $conn->prepare("SELECT 
        (SELECT COUNT(*) FROM Activity WHERE categoryId = ?) as activity_count,
        (SELECT COUNT(*) FROM NewsArticle WHERE categoryId = ?) as article_count");
    $checkUsage->bind_param("ii", $id, $id);
    $checkUsage->execute();
    $usage = $checkUsage->get_result()->fetch_assoc();
    
    if ($usage['activity_count'] > 0 || $usage['article_count'] > 0) {
        return false; // Category in use
    }
    
    $sql = "DELETE FROM Category WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
