<?php
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/activities_crud.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_activity'])) {
    updateActivity($_POST);
    header("Location: dashboard-cooking.php?page=activities&status=updated");
    exit;
}