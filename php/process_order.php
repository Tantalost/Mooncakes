<?php
session_start();
include 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in']);
    exit;
}

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data received']);
    exit;
}

try {
    // Start transaction
    $conn->begin_transaction();

    // Create order record
    $create_order = "INSERT INTO Orders (user_id, total_amount, status) VALUES (?, ?, 'to-pay')";
    $stmt = $conn->prepare($create_order);
    $stmt->bind_param("id", $_SESSION['user_id'], $data['total_amount']);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to create order');
    }
    
    $order_id = $conn->insert_id;

    // Create order item
    $create_item = "INSERT INTO Order_Items (order_id, product_id, flavor_id, quantity, subtotal_price, customization_info) 
                    VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($create_item);
    
    // Convert customization data to JSON string
    $customization = json_encode([
        'size' => $data['size'],
        'decoration' => $data['decoration'],
        'message' => $data['message'],
        'special_instructions' => $data['special_instructions'],
        'delivery_method' => $data['delivery_method'],
        'delivery_date' => $data['delivery_date'],
        'delivery_time' => $data['delivery_time']
    ]);

    $stmt->bind_param("iiiids", 
        $order_id, 
        $data['product_id'],
        $data['flavor_id'],
        $data['quantity'],
        $data['subtotal_price'],
        $customization
    );

    if (!$stmt->execute()) {
        throw new Exception('Failed to create order item');
    }

    // If delivery is selected, store delivery address
    if ($data['delivery_method'] === 'delivery') {
        $create_delivery = "INSERT INTO Delivery_Details (order_id, address, contact_name, contact_phone) 
                           VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($create_delivery);
        $stmt->bind_param("isss", 
            $order_id,
            $data['address'],
            $data['name'],
            $data['phone']
        );
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to save delivery details');
        }
    }

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Order created successfully',
        'order_id' => $order_id
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?> 