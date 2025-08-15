<?php
session_start();
require_once 'db_connection.php';

header('Content-Type: application/json');

try {
    // Get statistics using MySQLi
    
    // Total Activities
    $result = $conn->query("SELECT COUNT(*) as total FROM Activity");
    $totalActivities = $result ? $result->fetch_assoc()['total'] : 0;

    // Total Articles
    $result = $conn->query("SELECT COUNT(*) as total FROM NewsArticle");
    $totalArticles = $result ? $result->fetch_assoc()['total'] : 0;

    // Total Users
    $result = $conn->query("SELECT COUNT(*) as total FROM User");
    $totalUsers = $result ? $result->fetch_assoc()['total'] : 0;

    // Total Contact Messages (new)
    $result = $conn->query("SELECT COUNT(*) as total FROM ContactSubmission WHERE status = 'NEW'");
    $totalContacts = $result ? $result->fetch_assoc()['total'] : 0;

    echo json_encode([
        'success' => true,
        'data' => [
            'totalActivities' => (int)$totalActivities,
            'totalArticles' => (int)$totalArticles,
            'totalUsers' => (int)$totalUsers,
            'totalContacts' => (int)$totalContacts
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'data' => [
            'totalActivities' => 0,
            'totalArticles' => 0,
            'totalUsers' => 0,
            'totalContacts' => 0
        ]
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
