<?php
header('Content-Type: application/json');
require_once 'db_connection.php';

try {
    // Simple query without complex parameters
    $sql = "SELECT a.*, c.name as category_name, u.name as author_name 
            FROM NewsArticle a 
            LEFT JOIN Category c ON a.categoryId = c.id 
            LEFT JOIN User u ON a.authorId = u.id 
            ORDER BY a.publishedAt DESC 
            LIMIT 10";
    
    $result = $conn->query($sql);
    
    $articles = [];
    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
    
    $response = [
        'success' => true,
        'message' => 'Articles retrieved successfully',
        'data' => [
            'articles' => $articles,
            'total' => count($articles),
            'page' => 1,
            'totalPages' => 1
        ]
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'data' => null
    ]);
}
?>
