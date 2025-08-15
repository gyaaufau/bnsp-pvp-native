<?php
// Prevent direct execution
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(403);
    die('Forbidden');
}

if (!isset($conn)) {
    require_once 'db_connection.php';
}

/**
 * Fetches all activities along with the students enrolled in them.
 * @global mysqli $conn
 * @return array
 */
function getActivitiesWithEnrolledStudents($searchTerm = '') {
    global $conn;
    $sql = "SELECT
                a.id as activity_id,
                a.title as activity_title,
                a.schedule,
                u.id as student_id,
                u.name as student_name,
                u.email as student_email,
                e.enrolledAt
            FROM Enrollment e
            JOIN User u ON e.studentId = u.id
            JOIN Activity a ON e.activityId = a.id
            WHERE u.role = 'STUDENT'";

    if (!empty($searchTerm)) {
        $sql .= " AND (u.name LIKE ? OR u.email LIKE ?)";
        $searchTerm = "%{$searchTerm}%";
    }

    $sql .= " ORDER BY a.schedule DESC, u.name ASC";
    
    $stmt = $conn->prepare($sql);

    if (!empty($searchTerm)) {
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $enrollments = $result->fetch_all(MYSQLI_ASSOC);

    // Group students by activity
    $activities = [];
    foreach ($enrollments as $enrollment) {
        $activityId = $enrollment['activity_id'];
        if (!isset($activities[$activityId])) {
            $activities[$activityId] = [
                'id' => $activityId,
                'title' => $enrollment['activity_title'],
                'schedule' => $enrollment['schedule'],
                'students' => []
            ];
        }
        $activities[$activityId]['students'][] = [
            'id' => $enrollment['student_id'],
            'name' => $enrollment['student_name'],
            'email' => $enrollment['student_email'],
            'enrolledAt' => $enrollment['enrolledAt']
        ];
    }

    return $activities;
}

function getAllStudents(){
    global $conn;
    $sql = "SELECT * FROM User WHERE role = 'STUDENT'";
    $result = $conn->query($sql);
    
    if ($result) {
        return $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return [];
    }
}

function enrollStudent($data)
{   
    $studentId = $data['studentId'] ?? 0;
    $activityId = $data['activityId'] ?? 0;

    global $conn;

    $sql = "INSERT INTO `Enrollment` (studentId, activityId) VALUES (?, ?)";

    // Siapkan statement untuk keamanan (mencegah SQL Injection)
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        // Opsional: catat error untuk debugging
        // error_log('Prepare failed: ' . $conn->error);
        return false;
    }

    $stmt->bind_param("ii", $studentId, $activityId);

    // Eksekusi statement
    if ($stmt->execute()) {
        $stmt->close();
        return true;
    } else {
        $stmt->close();
        return false;
    }

}