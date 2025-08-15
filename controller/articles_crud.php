<?php
// Prevent direct execution
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(403);
    die('Forbidden');
}

if (!isset($conn)) {
    require_once 'db_connection.php';
}

function getAllArticles($searchTerm = '') {
    global $conn;
    $sql = "SELECT a.*, c.name as category_name, u.name as author_name
            FROM NewsArticle a
            LEFT JOIN Category c ON a.categoryId = c.id
            LEFT JOIN User u ON a.authorId = u.id";

    if (!empty($searchTerm)) {
        $sql .= " WHERE a.title LIKE ?";
        $searchTerm = "%{$searchTerm}%";
    }

    $sql .= " ORDER BY a.publishedAt DESC";
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($searchTerm)) {
        $stmt->bind_param("s", $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getArticleById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM NewsArticle WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function createArticle($data) {
    global $conn;
    
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']));
    $checkSlug = $conn->prepare("SELECT id FROM NewsArticle WHERE slug = ?");
    $checkSlug->bind_param("s", $slug);
    $checkSlug->execute();
    if ($checkSlug->get_result()->num_rows > 0) {
        $slug .= '-' . time();
    }

    $sql = "INSERT INTO NewsArticle (title, slug, content, categoryId, authorId, imageUrl) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiis",
        $data['title'],
        $slug,
        $data['content'],
        $data['categoryId'],
        $data['authorId'],
        $data['imageUrl'] ?? null
    );

    return $stmt->execute();
}

function updateArticle($data) {
    global $conn;

    $id = intval($data['id']);
    
    $updateFields = [];
    $params = [];
    $types = '';
    
    $allowedFields = ['title', 'content', 'categoryId', 'authorId', 'imageUrl'];
    
    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $updateFields[] = "$field = ?";
            $params[] = $data[$field];
            if ($field === 'categoryId' || $field === 'authorId') {
                 $types .= 'i';
            } else {
                 $types .= 's';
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
    
    $sql = "UPDATE NewsArticle SET " . implode(', ', $updateFields) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    return $stmt->execute();
}

function deleteArticle($id) {
    global $conn;
    $sql = "DELETE FROM NewsArticle WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
