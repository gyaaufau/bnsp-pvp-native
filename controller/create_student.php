<?php
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/students_crud.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll_student'])) {
    $result = enrollStudent($_POST);
    if ($result === true) {
        header("Location: dashboard-cooking.php?page=students&status=enrolled");
    } else {
        header("Location: dashboard-cooking.php?page=add_student&status=error&message=" . urlencode($result));
    }
    exit;
}