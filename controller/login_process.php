<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate required fields
    if (empty($email) || empty($password)) {
        header('Location: ../view/login.php?error=required');
        exit();
    }

    try {
        // Prepare SQL statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM User WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify password (plain text comparison)
            if ($password === $user['password']) {
                // Password is correct, start session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                $stmt->close();
                $conn->close();
                
                // Redirect to dashboard
                header('Location: ../view/index.php');
                exit();
            } else {
                // Invalid password
                $stmt->close();
                $conn->close();
                header('Location: ../view/login.php?error=invalid');
                exit();
            }
        } else {
            // User not found
            $stmt->close();
            $conn->close();
            header('Location: ../view/login.php?error=invalid');
            exit();
        }

    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        if (isset($stmt)) $stmt->close();
        $conn->close();
        header('Location: ../view/login.php?error=system');
        exit();
    }
} else {
    // If not POST request, redirect to login page
    header('Location: ../view/login.php');
    exit();
}
?>