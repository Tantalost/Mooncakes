<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in']);
    exit;
}

// Get order ID from request
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid order ID']);
    exit;
}

try {
    // Get order tracking information
    $query = "SELECT 
        o.order_id,
        o.order_date,
        o.status,
        p.payment_status,
        p.transaction_date
    FROM 
        Orders o
        LEFT JOIN Payments p ON o.order_id = p.order_id
    WHERE 
        o.order_id = ? 
        AND o.user_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        exit;
    }

    $order = $result->fetch_assoc();
    
    // Define tracking stages
    $stages = [
        'to-pay' => [
            'title' => 'Payment Pending',
            'description' => 'Waiting for payment confirmation',
            'completed' => false
        ],
        'processing' => [
            'title' => 'Order Processing',
            'description' => 'Your order is being prepared',
            'completed' => false
        ],
        'to-receive' => [
            'title' => 'Ready for Pickup',
            'description' => 'Your order is ready for pickup',
            'completed' => false
        ],
        'completed' => [
            'title' => 'Order Completed',
            'description' => 'Order has been delivered/picked up',
            'completed' => false
        ]
    ];

    // Mark completed stages
    $currentStageFound = false;
    foreach ($stages as $key => &$stage) {
        if (!$currentStageFound) {
            $stage['completed'] = true;
        }
        if ($key === $order['status']) {
            $currentStageFound = true;
            $stage['current'] = true;
        }
    }

    // Add timestamps
    $stages['to-pay']['date'] = date('F j, Y', strtotime($order['order_date']));
    if ($order['transaction_date']) {
        $stages['processing']['date'] = date('F j, Y', strtotime($order['transaction_date']));
    }

    echo json_encode([
        'status' => 'success',
        'tracking' => [
            'order_id' => $order['order_id'],
            'current_status' => $order['status'],
            'stages' => $stages
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error tracking order: ' . $e->getMessage()]);
}

$conn->close();
?> 