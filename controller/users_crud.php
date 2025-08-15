<?php
// This file is now intended to be included by another script, not executed directly.
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(403);
    die('Forbidden: This script is meant to be included and not called directly.');
}

// Ensure db_connection is only required once if this file is included multiple times.
if (!isset($conn)) {
    require_once 'db_connection.php';
}

/**
 * Fetches all users from the database.
 * @global mysqli $conn
 * @return array
 */
function getAllUsers($searchTerm = '') {
    global $conn;
    $sql = "SELECT id, name, email, role, bio FROM User";

    if (!empty($searchTerm)) {
        $sql .= " WHERE name LIKE ? OR email LIKE ?";
        $searchTerm = "%{$searchTerm}%";
    }

    $sql .= " ORDER BY name";
    
    $stmt = $conn->prepare($sql);

    if (!empty($searchTerm)) {
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Fetches a single user by their ID.
 * @global mysqli $conn
 * @param int $id
 * @return array|null
 */
function getUserById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, name, email, role, bio FROM User WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

/**
 * Handles the creation of a new user from form data.
 * @global mysqli $conn
 * @param array $data Form data (e.g., $_POST)
 * @return int|bool The new user's ID on success, false on failure.
 */
function handlePost($data) {
    global $conn;

    // Basic validation
    if (empty($data['name']) || empty($data['email']) || empty($data['password']) || empty($data['role'])) {
        error_log("Validation failed: Missing required fields for user creation.");
        return false;
    }
    
    $password_hash = $data['password'];
    $bio = $data['bio'] ?? '';

    $sql = "INSERT INTO User (name, email, password, role, bio) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $data['name'], $data['email'], $password_hash, $data['role'], $bio);
    
    if ($stmt->execute()) {
        $userId = $conn->insert_id;

        // If the user is a student and activities are selected, enroll them
        if ($data['role'] === 'STUDENT' && !empty($data['activities']) && is_array($data['activities'])) {
            $enrollStmt = $conn->prepare("INSERT INTO Enrollment (studentId, activityId) VALUES (?, ?)");
            foreach ($data['activities'] as $activityId) {
                $enrollStmt->bind_param("ii", $userId, $activityId);
                $enrollStmt->execute();
            }
        }

        return $userId;
    } else {
        error_log("User creation failed: " . $stmt->error);
        return false;
    }
}

/**
 * Handles updating a user from form data.
 * @global mysqli $conn
 * @param array $data Form data (e.g., $_POST)
 * @return bool True on success, false on failure.
 */
function handlePut($data) {
    global $conn;
    
    if (empty($data['id'])) {
        error_log("Update failed: Missing user ID.");
        return false;
    }
    
    $id = intval($data['id']);
    
    $updateFields = [];
    $params = [];
    $types = '';
    
    $allowedFields = ['name', 'email', 'role', 'bio'];
    foreach ($allowedFields as $field) {
        if (!empty($data[$field])) {
            $updateFields[] = "$field = ?";
            $params[] = $data[$field];
            $types .= 's';
        }
    }
    
    // Update password only if it's provided and not empty
    if (!empty($data['password'])) {
        $password_hash = $data['password'];
        $updateFields[] = "password = ?";
        $params[] = $password_hash;
        $types .= 's';
    }
    
    if (empty($updateFields)) {
        return true; // Nothing to update
    }
    
    $params[] = $id;
    $types .= 'i';
    
    $sql = "UPDATE User SET " . implode(', ', $updateFields) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }

    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        // Handle enrollment changes if the user is a student
        if ($data['role'] === 'STUDENT') {
            // First, remove all existing enrollments for this student
            $deleteEnrollments = $conn->prepare("DELETE FROM Enrollment WHERE studentId = ?");
            $deleteEnrollments->bind_param("i", $id);
            $deleteEnrollments->execute();

            // Then, add the new enrollments
            if (!empty($data['activities']) && is_array($data['activities'])) {
                $enrollStmt = $conn->prepare("INSERT INTO Enrollment (studentId, activityId) VALUES (?, ?)");
                foreach ($data['activities'] as $activityId) {
                    $enrollStmt->bind_param("ii", $id, $activityId);
                    $enrollStmt->execute();
                }
            }
        }
        return true;
    } else {
        error_log("User update failed for ID $id: " . $stmt->error);
        return false;
    }
}

/**
 * Handles deleting a user by their ID.
 * @global mysqli $conn
 * @param array $data Must contain 'id' key
 * @return bool True on success, false on failure.
 */
function handleDelete($data) {
    global $conn;

    if (empty($data['id'])) {
        error_log("Delete failed: Missing user ID.");
        return false;
    }
    
    $id = intval($data['id']);
    
    // Optional: Check for dependencies before deleting
    // For simplicity, this is omitted here but is good practice.

    $sql = "DELETE FROM User WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        return $stmt->affected_rows > 0;
    } else {
        error_log("User deletion failed for ID $id: " . $stmt->error);
        return false;
    }
}
