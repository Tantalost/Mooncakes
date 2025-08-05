<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in to update cart']);
    exit;
}

// Get the POST data
$item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

if ($item_id <= 0 || $quantity <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit;
}

try {
    // Start transaction
    $conn->begin_transaction();

    // Get product price and verify cart item belongs to user
    $query = "SELECT p.price, ci.cart_id 
              FROM cart_items ci 
              JOIN products p ON ci.product_id = p.product_id 
              JOIN cart c ON ci.cart_id = c.cart_id 
              WHERE ci.cart_item_id = ? AND c.user_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $item_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Cart item not found or does not belong to user');
    }

    $item = $result->fetch_assoc();
    $subtotal = $item['price'] * $quantity;

    // Update cart item
    $update = "UPDATE cart_items SET quantity = ?, subtotal_price = ? WHERE cart_item_id = ?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("idi", $quantity, $subtotal, $item_id);
    $stmt->execute();

    // Commit transaction
    $conn->commit();
    
    echo json_encode(['status' => 'success', 'message' => 'Cart updated successfully']);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => 'Error updating cart: ' . $e->getMessage()]);
}

$conn->close();
?> 