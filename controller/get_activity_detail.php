<?php
require_once 'db_connection.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode([
        'success' => false,
        'error' => 'Activity ID is missing.'
    ]);
    exit;
}

$activity_id = (int)$_GET['id'];
$connection = $conn;

try {
    $query = "SELECT a.*, c.name as category_name, u.name as chef_name, u.bio as chef_bio, u.profilePicture as chef_image
              FROM Activity a 
              JOIN Category c ON a.categoryId = c.id 
              JOIN User u ON a.chefId = u.id 
              WHERE a.id = ?";
              
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, "i", $activity_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $activity = mysqli_fetch_assoc($result);
        echo json_encode([
            'success' => true,
            'data' => $activity
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Activity not found.'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

mysqli_close($connection);
?>