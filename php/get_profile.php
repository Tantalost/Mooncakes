<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in to view profile']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Get fresh user data from database
    $stmt = $conn->prepare("SELECT username, email, phone, profile_photo FROM profile WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('User not found');
    }
    
    $user = $result->fetch_assoc();
    
    // Update session with fresh data
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    
    echo json_encode([
        'status' => 'success',
        'user' => [
            'username' => $user['username'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'profile_photo' => $user['profile_photo']
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?> 