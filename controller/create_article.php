<?php
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/articles_crud.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_article'])) {
    createArticle($_POST);
    header("Location: dashboard-cooking.php?page=articles&status=added");
    exit;
}