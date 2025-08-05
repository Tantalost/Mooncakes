<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in']);
    exit;
}

// Get the POST data
$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';

if ($order_id <= 0 || empty($payment_method)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid order ID or payment method']);
    exit;
}

try {
    // Start transaction
    $conn->begin_transaction();

    // Verify order belongs to user and is in 'to-pay' status
    $check_order = "SELECT status FROM Orders WHERE order_id = ? AND user_id = ? AND status = 'to-pay'";
    $stmt = $conn->prepare($check_order);
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Invalid order or payment already processed');
    }

    // Update order status to 'processing'
    $update_order = "UPDATE Orders SET status = 'processing' WHERE order_id = ?";
    $stmt = $conn->prepare($update_order);
    $stmt->bind_param("i", $order_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to update order status');
    }

    // Create payment record
    $create_payment = "INSERT INTO Payments (order_id, payment_method, payment_status, transaction_date) 
                      VALUES (?, ?, 'completed', NOW())";
    $stmt = $conn->prepare($create_payment);
    $stmt->bind_param("is", $order_id, $payment_method);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to create payment record');
    }

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Payment processed successfully',
        'order_id' => $order_id
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?> 