<?php
session_start();
require_once 'db_connection.php';

header('Content-Type: application/json');

try {
    // Get articles data
    $stmt = $pdo->prepare("
        SELECT na.*, u.name as author_name, c.name as category_name 
        FROM NewsArticle na 
        JOIN User u ON na.authorId = u.id 
        JOIN Category c ON na.categoryId = c.id 
        ORDER BY na.publishedAt DESC
    ");
    $stmt->execute();
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format the data
    foreach ($articles as &$article) {
        $article['formatted_date'] = date('d M Y', strtotime($article['publishedAt']));
        $article['excerpt'] = substr(strip_tags($article['content']), 0, 150) . '...';
    }

    echo json_encode([
        'success' => true,
        'data' => $articles
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
