<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get all orders for the user with product details
$query = "SELECT 
    o.order_id,
    o.order_date,
    o.total_amount,
    o.status,
    oi.quantity,
    oi.subtotal_price,
    oi.customization_info,
    p.product_name,
    p.product_id,
    f.flavor_name,
    pay.payment_method,
    pay.payment_status,
    pay.transaction_date
FROM 
    Orders o
    LEFT JOIN Order_Items oi ON o.order_id = oi.order_id
    LEFT JOIN products p ON oi.product_id = p.product_id
    LEFT JOIN flavors f ON oi.flavor_id = f.flavor_id
    LEFT JOIN Payments pay ON o.order_id = pay.order_id
WHERE 
    o.user_id = ?
ORDER BY 
    o.order_date DESC";

try {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        // Format dates
        $row['order_date'] = date('Y-m-d H:i:s', strtotime($row['order_date']));
        if (!empty($row['transaction_date'])) {
            $row['transaction_date'] = date('Y-m-d H:i:s', strtotime($row['transaction_date']));
        }

        // Decode customization info
        if (!empty($row['customization_info'])) {
            $row['customization_info'] = json_decode($row['customization_info'], true);
        }

        // Format prices
        $row['total_amount'] = number_format($row['total_amount'], 2, '.', '');
        if (!empty($row['subtotal_price'])) {
            $row['subtotal_price'] = number_format($row['subtotal_price'], 2, '.', '');
        }

        $orders[] = $row;
    }
    
    echo json_encode(['status' => 'success', 'orders' => $orders]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error fetching orders: ' . $e->getMessage()]);
}

$conn->close();
?> 