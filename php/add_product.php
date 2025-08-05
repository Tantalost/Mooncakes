<?php
session_start();
include 'database.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if admin is logged in (you should implement proper admin authentication)
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

// Handle file upload
$target_dir = "../img/products/";
if (!file_exists($target_dir)) {
    if (!mkdir($target_dir, 0777, true)) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to create upload directory']);
        exit;
    }
}

$response = ['status' => 'error', 'message' => ''];

try {
    // Validate form data
    if (!isset($_POST['name']) || empty($_POST['name'])) {
        throw new Exception('Product name is required');
    }
    if (!isset($_POST['category']) || empty($_POST['category'])) {
        throw new Exception('Category is required');
    }
    if (!isset($_POST['price']) || empty($_POST['price'])) {
        throw new Exception('Price is required');
    }

    // Start transaction
    $conn->begin_transaction();

    // Get product data
    $name = $_POST['name'];
    $description = $_POST['description'] ?? '';
    $category_id = $_POST['category'];
    $price = $_POST['price'];
    $status = $_POST['status'] ?? 'available';

    // Insert product
    $query = "INSERT INTO products (category_id, product_name, description, price) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issd", $category_id, $name, $description, $price);

    if (!$stmt->execute()) {
        throw new Exception('Failed to add product: ' . $stmt->error);
    }

    $product_id = $conn->insert_id;

    // Handle image upload if provided
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");

        if (!in_array($file_extension, $allowed_extensions)) {
            throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed.");
        }

        // Use product ID as filename
        $target_file = $target_dir . $product_id . "." . $file_extension;
        
        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $upload_error = error_get_last();
            throw new Exception("Failed to upload image. Error: " . ($upload_error['message'] ?? 'Unknown error'));
        }
    }

    // Handle flavors if provided
    if (!empty($_POST['flavors'])) {
        $flavors = explode(',', $_POST['flavors']);
        foreach ($flavors as $flavor) {
            $flavor = trim($flavor);
            if (empty($flavor)) continue;

            // Check if flavor exists
            $check_flavor = "SELECT flavor_id FROM flavors WHERE flavor_name = ?";
            $stmt = $conn->prepare($check_flavor);
            $stmt->bind_param("s", $flavor);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 0) {
                // Add new flavor
                $add_flavor = "INSERT INTO flavors (flavor_name) VALUES (?)";
                $stmt = $conn->prepare($add_flavor);
                $stmt->bind_param("s", $flavor);
                if (!$stmt->execute()) {
                    throw new Exception('Failed to add flavor: ' . $stmt->error);
                }
            }
        }
    }

    // Commit transaction
    $conn->commit();

    $response['status'] = 'success';
    $response['message'] = 'Product added successfully';
    $response['product_id'] = $product_id;

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    $response['message'] = $e->getMessage();
    error_log("Error in add_product.php: " . $e->getMessage());
}

// Send response
header('Content-Type: application/json');
echo json_encode($response);
$conn->close();
?> 