<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in to view cart']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Get cart items with product details
    $query = "SELECT c.cart_id, c.quantity, p.product_id, p.product_name, p.price, p.description,
              (c.quantity * p.price) as subtotal
              FROM cart c
              JOIN products p ON c.product_id = p.product_id
              WHERE c.user_id = ?";
              
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $cart_items = [];
    $total = 0;
    
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = [
            'cart_id' => $row['cart_id'],
            'product_id' => $row['product_id'],
            'product_name' => $row['product_name'],
            'quantity' => $row['quantity'],
            'price' => $row['price'],
            'subtotal' => $row['subtotal'],
            'description' => $row['description']
        ];
        $total += $row['subtotal'];
    }
    
    echo json_encode([
        'status' => 'success',
        'cart_items' => $cart_items,
        'total' => $total
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error retrieving cart items: ' . $e->getMessage()
    ]);
}
?> 