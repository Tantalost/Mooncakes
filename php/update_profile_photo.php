<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in']);
    exit;
}

// Check if a file was uploaded
if (!isset($_FILES['profile_photo']) || $_FILES['profile_photo']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'No file uploaded or upload error']);
    exit;
}

$file = $_FILES['profile_photo'];
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
$maxSize = 5 * 1024 * 1024; // 5MB

// Validate file type
if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid file type. Only JPG, PNG and GIF are allowed']);
    exit;
}

// Validate file size
if ($file['size'] > $maxSize) {
    echo json_encode(['status' => 'error', 'message' => 'File too large. Maximum size is 5MB']);
    exit;
}

// Create uploads directory if it doesn't exist
$uploadDir = '../uploads/profile_photos/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Generate unique filename
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
$targetPath = $uploadDir . $filename;

try {
    // Start transaction
    $conn->begin_transaction();

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new Exception('Failed to save uploaded file');
    }

    // Update profile photo path in database
    $query = "UPDATE profile SET profile_photo = ? WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $relativePath = 'uploads/profile_photos/' . $filename;
    $stmt->bind_param("si", $relativePath, $_SESSION['user_id']);
    
    if (!$stmt->execute()) {
        // If database update fails, delete the uploaded file
        unlink($targetPath);
        throw new Exception('Failed to update database');
    }

    // Delete old profile photo if exists
    $old_photo_query = "SELECT profile_photo FROM profile WHERE user_id = ?";
    $stmt = $conn->prepare($old_photo_query);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $old_photo = $result->fetch_assoc();

    if ($old_photo && $old_photo['profile_photo'] && $old_photo['profile_photo'] !== $relativePath) {
        $old_path = '../' . $old_photo['profile_photo'];
        if (file_exists($old_path)) {
            unlink($old_path);
        }
    }

    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Profile photo updated successfully',
        'photo_url' => $relativePath
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    
    // Delete uploaded file if exists
    if (file_exists($targetPath)) {
        unlink($targetPath);
    }
    
    echo json_encode(['status' => 'error', 'message' => 'Error updating profile photo: ' . $e->getMessage()]);
}

$conn->close();
?> 