<?php
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/categories_crud.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_category'])) {
    if (!updateCategory($_POST)) {
        header("Location: dashboard-cooking.php?page=categories&status=error_duplicate");
    } else {
        header("Location: dashboard-cooking.php?page=categories&status=updated");
    }
    exit;
}