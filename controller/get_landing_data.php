<?php
require_once 'db_connection.php';

// Use the correct connection variable name
$connection = $conn;

header('Content-Type: application/json');

try {
    // Get latest activities/programs
    $activities_query = "SELECT a.*, c.name as category_name, u.name as chef_name 
                        FROM Activity a 
                        JOIN Category c ON a.categoryId = c.id 
                        JOIN User u ON a.chefId = u.id 
                        ORDER BY a.schedule ASC 
                        LIMIT 6";
    $activities_result = mysqli_query($connection, $activities_query);
    $activities = [];
    if ($activities_result) {
        while ($row = mysqli_fetch_assoc($activities_result)) {
            $activities[] = $row;
        }
    }

    // Get chef instructors
    $chefs_query = "SELECT * FROM User WHERE role = 'CHEF' ORDER BY name ASC";
    $chefs_result = mysqli_query($connection, $chefs_query);
    $chefs = [];
    if ($chefs_result) {
        while ($row = mysqli_fetch_assoc($chefs_result)) {
            $chefs[] = $row;
        }
    }

    // Get latest news articles
    $news_query = "SELECT n.*, u.name as author_name, c.name as category_name 
                   FROM NewsArticle n 
                   JOIN User u ON n.authorId = u.id 
                   JOIN Category c ON n.categoryId = c.id 
                   ORDER BY n.publishedAt DESC 
                   LIMIT 3";
    $news_result = mysqli_query($connection, $news_query);
    $news = [];
    if ($news_result) {
        while ($row = mysqli_fetch_assoc($news_result)) {
            $news[] = $row;
        }
    }

    // Get statistics
    $activity_count_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM Activity");
    $chef_count_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM User WHERE role = 'CHEF'");
    $category_count_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM Category");
    $article_count_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM NewsArticle");
    
    $stats = [
        'total_activities' => $activity_count_result ? mysqli_fetch_assoc($activity_count_result)['count'] : 0,
        'total_chefs' => $chef_count_result ? mysqli_fetch_assoc($chef_count_result)['count'] : 0,
        'total_categories' => $category_count_result ? mysqli_fetch_assoc($category_count_result)['count'] : 0,
        'total_articles' => $article_count_result ? mysqli_fetch_assoc($article_count_result)['count'] : 0
    ];

    // Return JSON response
    echo json_encode([
        'success' => true,
        'data' => [
            'activities' => $activities,
            'chefs' => $chefs,
            'news' => $news,
            'stats' => $stats
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

mysqli_close($connection);
?>
