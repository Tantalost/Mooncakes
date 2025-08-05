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
    $category_id = (int)$_POST['category_id'];
    
    if ($category_id <= 0) {
        throw new Exception('Invalid category ID');
    }

    // Check if category has products
    $check = "SELECT COUNT(*) as count FROM products WHERE category_id = ?";
    $stmt = $conn->prepare($check);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if ($result['count'] > 0) {
        throw new Exception('Cannot delete category: Products exist in this category');
    }

    // Delete category
    $query = "DELETE FROM categories WHERE category_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $category_id);
    
    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'Category deleted successfully';
    } else {
        throw new Exception('Failed to delete category');
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
$conn->close();
?> 