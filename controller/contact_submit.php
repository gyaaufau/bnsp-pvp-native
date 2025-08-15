<?php
require_once 'db_connection.php';

// Use the correct connection variable name
$connection = $conn;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($connection, trim($_POST['name'] ?? ''));
    $email = mysqli_real_escape_string($connection, trim($_POST['email'] ?? ''));
    $message = mysqli_real_escape_string($connection, trim($_POST['message'] ?? ''));

    // Validate input
    if (empty($name) || empty($email) || empty($message)) {
        echo "<script>alert('Semua field harus diisi!'); window.location.href = '../landing-dynamic.php';</script>";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ../landing-dynamic.php?error=invalid_email');
        exit();
    }

    try {
        // Insert contact submission
        $query = "INSERT INTO ContactSubmission (name, email, message, status, submittedAt) 
                  VALUES (?, ?, ?, 'PENDING', NOW())";
        
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Pesan berhasil dikirim!'); window.location.href = '../view/index.php';</script>";
        } else {
            header('Location: ../index.php?error=submit_failed');
        }
        
        mysqli_stmt_close($stmt);

    } catch (Exception $e) {
        error_log("Contact form error: " . $e->getMessage());
        header('Location: ../landing-dynamic.php?error=system_error');
    }

} else {
    header('Location: ../view/index.php');
}

mysqli_close($connection);
?>
