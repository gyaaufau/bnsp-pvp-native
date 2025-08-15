<?php
session_start();
require_once 'db_connection.php';

header('Content-Type: application/json');

try {
    // Get activities data using MySQLi
    $sql = "SELECT a.*, u.name as host_name, c.name as category_name 
            FROM Activity a 
            JOIN User u ON a.chefId = u.id 
            JOIN Category c ON a.categoryId = c.id 
            ORDER BY a.schedule ASC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $activities = [];
    while ($row = $result->fetch_assoc()) {
        // Format the data
        $row['formatted_schedule'] = date('d M Y, H:i', strtotime($row['schedule']));
        $row['formatted_price'] = 'Rp ' . number_format($row['price'], 0, ',', '.');
        $activities[] = $row;
    }

    echo json_encode([
        'success' => true,
        'data' => $activities
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'data' => []
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
