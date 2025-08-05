<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in']);
    exit;
}

// Get the POST data
$cart_item_id = isset($_POST['cart_item_id']) ? (int)$_POST['cart_item_id'] : 0;

if ($cart_item_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid cart item']);
    exit;
}

try {
    // Start transaction
    $conn->begin_transaction();

    // Delete the cart item
    $delete_query = "DELETE FROM cart_items WHERE cart_item_id = ? AND cart_id IN (SELECT cart_id FROM cart WHERE user_id = ?)";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("ii", $cart_item_id, $_SESSION['user_id']);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Commit transaction
        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Item removed from cart']);
    } else {
        throw new Exception('Item not found or unauthorized');
    }

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => 'Error removing item: ' . $e->getMessage()]);
}

$conn->close();
?> 