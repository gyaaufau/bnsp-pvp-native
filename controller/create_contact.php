<?php
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/contacts_crud.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_contact'])) {
    createContact($_POST);
    header("Location: dashboard-cooking.php?page=contacts&status=added");
    exit;
}