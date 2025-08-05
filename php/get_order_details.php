<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in']);
    exit;
}

// Get the order ID from the request
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid order ID']);
    exit;
}

try {
    // Query to get order details with product information
    $query = "SELECT o.*, oi.quantity, oi.subtotal_price, oi.customization_info,
                     p.product_name, p.product_id, p.price, f.flavor_name,
                     pm.payment_method, pm.payment_status, pm.transaction_date
              FROM Orders o
              LEFT JOIN Order_Items oi ON o.order_id = oi.order_id
              LEFT JOIN Products p ON oi.product_id = p.product_id
              LEFT JOIN Flavors f ON oi.flavor_id = f.flavor_id
              LEFT JOIN Payments pm ON o.order_id = pm.order_id
              WHERE o.order_id = ? AND o.user_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        exit;
    }
    
    $order = $result->fetch_assoc();
    
    // Format dates
    if ($order['order_date']) {
        $order['order_date'] = date('F j, Y', strtotime($order['order_date']));
    }
    if ($order['transaction_date']) {
        $order['transaction_date'] = date('F j, Y', strtotime($order['transaction_date']));
    }
    
    // Get customization info if exists
    $customization_query = "SELECT * FROM OrderCustomization WHERE order_id = ?";
    $stmt = $conn->prepare($customization_query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $customization_result = $stmt->get_result();
    
    if ($customization_result->num_rows > 0) {
        $order['customization_info'] = $customization_result->fetch_assoc();
    }
    
    echo json_encode([
        'status' => 'success',
        'order' => $order
    ]);

} catch (Exception $e) {
    error_log("Error fetching order details: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => 'Error fetching order details'
    ]);
}

$conn->close();
?> 