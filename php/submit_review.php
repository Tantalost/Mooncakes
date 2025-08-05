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
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$review_text = isset($_POST['review']) ? trim($_POST['review']) : '';

if ($order_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid order ID']);
    exit;
}

if ($rating < 1 || $rating > 5) {
    echo json_encode(['status' => 'error', 'message' => 'Rating must be between 1 and 5']);
    exit;
}

if (empty($review_text)) {
    echo json_encode(['status' => 'error', 'message' => 'Review text is required']);
    exit;
}

try {
    // Start transaction
    $conn->begin_transaction();

    // Verify order belongs to user and is completed
    $verify_query = "SELECT status FROM Orders WHERE order_id = ? AND user_id = ? AND status = 'completed'";
    $stmt = $conn->prepare($verify_query);
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Invalid order or review not allowed at this time');
    }

    // Check if review table exists, if not create it
    $create_table = "CREATE TABLE IF NOT EXISTS Reviews (
        review_id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        user_id INT NOT NULL,
        rating INT NOT NULL,
        review_text TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES Orders(order_id),
        FOREIGN KEY (user_id) REFERENCES profile(user_id)
    )";
    $conn->query($create_table);

    // Check if review already exists
    $check_review = "SELECT review_id FROM Reviews WHERE order_id = ?";
    $stmt = $conn->prepare($check_review);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        throw new Exception('Review already submitted for this order');
    }

    // Insert review
    $insert_review = "INSERT INTO Reviews (order_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_review);
    $stmt->bind_param("iiis", $order_id, $_SESSION['user_id'], $rating, $review_text);
    if (!$stmt->execute()) {
        throw new Exception('Failed to submit review');
    }

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Review submitted successfully'
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?> 