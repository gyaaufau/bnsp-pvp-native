<?php
// Prevent direct execution
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(403);
    die('Forbidden');
}

if (!isset($conn)) {
    require_once 'db_connection.php';
}

function getAllActivities($searchTerm = '') {
    global $conn;
    $sql = "SELECT a.*, c.name as category_name, u.name as chef_name
            FROM Activity a
            LEFT JOIN Category c ON a.categoryId = c.id
            LEFT JOIN User u ON a.chefId = u.id";

    if (!empty($searchTerm)) {
        $sql .= " WHERE a.title LIKE ?";
        $searchTerm = "%{$searchTerm}%";
    }

    $sql .= " ORDER BY a.schedule DESC";
    
    $stmt = $conn->prepare($sql);

    if (!empty($searchTerm)) {
        $stmt->bind_param("s", $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getActivityById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM Activity WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function createActivity($data) {
    global $conn;
    
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']));
    $checkSlug = $conn->prepare("SELECT id FROM Activity WHERE slug = ?");
    $checkSlug->bind_param("s", $slug);
    $checkSlug->execute();
    if ($checkSlug->get_result()->num_rows > 0) {
        $slug .= '-' . time();
    }

    $sql = "INSERT INTO Activity (title, slug, description, schedule, price, quota, categoryId, chefId)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdiii",
        $data['title'],
        $slug,
        $data['description'],
        $data['schedule'],
        $data['price'],
        $data['quota'],
        $data['categoryId'],
        $data['chefId']
    );

    return $stmt->execute();
}

function updateActivity($data) {
    global $conn;

    $id = intval($data['id']);
    
    $updateFields = [];
    $params = [];
    $types = '';
    
    $allowedFields = ['title', 'description', 'schedule', 'price', 'quota', 'categoryId', 'chefId'];
    
    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $updateFields[] = "$field = ?";
            $params[] = $data[$field];
            switch ($field) {
                case 'price': $types .= 'd'; break;
                case 'quota':
                case 'categoryId':
                case 'chefId': $types .= 'i'; break;
                default: $types .= 's';
            }
        }
    }
    
    if (isset($data['title'])) {
        $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']));
        $updateFields[] = "slug = ?";
        $params[] = $slug;
        $types .= 's';
    }
    
    if (empty($updateFields)) return true;

    $params[] = $id;
    $types .= 'i';
    
    $sql = "UPDATE Activity SET " . implode(', ', $updateFields) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    return $stmt->execute();
}

function deleteActivity($id) {
    global $conn;
    $sql = "DELETE FROM Activity WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
