<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'AUTHOR';

    // Validate required fields
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($role)) {
        header('Location: ../view/register.php?error=required');
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ../view/register.php?error=invalid_email');
        exit();
    }

    // Validate password match
    if ($password !== $confirm_password) {
        header('Location: ../view/register.php?error=password_mismatch');
        exit();
    }

    // Validate password length
    if (strlen($password) < 6) {
        header('Location: ../view/register.php?error=password_length');
        exit();
    }

    // Validate role
    $valid_roles = ['ADMIN', 'CHEF', 'STUDENT'];
    if (!in_array($role, $valid_roles)) {
        $role = 'STUDENT'; // Default to STUDENT if invalid role
    }

    try {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM User WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $stmt->close();
            header('Location: ../view/register.php?error=email_exists');
            exit();
        }
        $stmt->close();

        // Store password as plain text (no hashing)
        $plain_password = $password;

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO User (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $plain_password, $role);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            
            // Registration successful
            header('Location: ../view/login.php?success=registered');
            exit();
        } else {
            $stmt->close();
            $conn->close();
            header('Location: ../view/register.php?error=database');
            exit();
        }

    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        if (isset($stmt)) $stmt->close();
        $conn->close();
        header('Location: ../view/register.php?error=system');
        exit();
    }
} else {
    // If not POST request, redirect to register page
    header('Location: ../view/register.php');
    exit();
}
?>