<?php
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/users_crud.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    handlePost($_POST);
    header("Location: dashboard-cooking.php?page=users&status=added");
    exit;
}