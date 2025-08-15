<?php
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(403);
    die('Forbidden');
}

if (!isset($conn)) {
    require_once 'db_connection.php';
}

function getEnrollmentCurrentUser() {
    global $conn;
    $current_user_id = $_SESSION['user_id']; // Assuming user ID is stored in session
    // $sql = "SELECT a.*, c.name as category_name, u.name as author_name
    //         FROM NewsArticle a
    //         LEFT JOIN Category c ON a.categoryId = c.id
    //         LEFT JOIN User u ON a.authorId = u.id";

    // $sql = "SELECT 
    // siswa.name AS student_name, 
    // act.title AS activity_title,
    // enroll.enrolledAt  AS enrollment_date
    // FROM `Enrollment` AS enroll
    // JOIN `User` AS siswa ON enroll.studentId = siswa.id
    // JOIN `Activity` AS act ON enroll.activityId = act.id
    // WHERE siswa.role = 'STUDENT' 
    // WHERE siswa.name LIKE ? OR act.title LIKE ?
    // ORDER BY student_name ASC, enrollment_date DESC;";

    $sql = "SELECT
            siswa.name AS student_name,
            act.title AS activity_title,
            enroll.enrolledAt AS enrollment_date
        FROM `Enrollment` AS enroll
        JOIN `User` AS siswa ON enroll.studentId = siswa.id
        JOIN `Activity` AS act ON enroll.activityId = act.id
        WHERE enroll.studentId = ?
        ORDER BY enroll.enrolledAt DESC;";

// Siapkan dan eksekusi statement

// Bind parameter
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $current_user_id); // "i" untuk integer
        // Eksekusi statement
    $stmt->execute();


    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);

    return $data;

}
?>