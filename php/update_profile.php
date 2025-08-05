<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in to update profile']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $username = isset($_POST['name']) ? trim($_POST['name']) : null;
    $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    $phone = isset($_POST['contact']) ? trim($_POST['contact']) : null;

    // Validate inputs
    if (!$username || !$email || !$phone) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }

    try {
        // Begin transaction
        $conn->begin_transaction();

        // Check if username already exists for another user
        $stmt = $conn->prepare("SELECT user_id FROM profile WHERE username = ? AND user_id != ?");
        $stmt->bind_param("si", $username, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Username already in use');
        }

        // Check if email already exists for another user
        $stmt = $conn->prepare("SELECT user_id FROM profile WHERE email = ? AND user_id != ?");
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Email already in use');
        }

        // Check if phone already exists for another user
        $stmt = $conn->prepare("SELECT user_id FROM profile WHERE phone = ? AND user_id != ?");
        $stmt->bind_param("si", $phone, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Phone number already in use');
        }

        // Update user profile
        $stmt = $conn->prepare("UPDATE profile SET username = ?, email = ?, phone = ? WHERE user_id = ?");
        $stmt->bind_param("sssi", $username, $email, $phone, $user_id);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            throw new Exception('No changes made to profile');
        }

        // Update session data
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;

        // Commit transaction
        $conn->commit();

        echo json_encode([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'user' => [
                'user_id' => $user_id,
                'username' => $username,
                'email' => $email,
                'phone' => $phone
            ]
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?> 