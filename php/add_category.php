<?php
session_start();
include 'database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

$response = ['status' => 'error', 'message' => ''];

try {
    $category_name = trim($_POST['category_name']);
    
    if (empty($category_name)) {
        throw new Exception('Category name is required');
    }

    // Check if category already exists
    $check = "SELECT category_id FROM categories WHERE category_name = ?";
    $stmt = $conn->prepare($check);
    $stmt->bind_param("s", $category_name);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        throw new Exception('Category already exists');
    }

    // Insert new category
    $query = "INSERT INTO categories (category_name) VALUES (?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $category_name);
    
    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'Category added successfully';
        $response['category_id'] = $conn->insert_id;
    } else {
        throw new Exception('Failed to add category');
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
$conn->close();
?> 