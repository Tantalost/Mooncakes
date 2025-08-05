<?php
// Database configuration
include 'database.php'; 

// Ensure $conn is a valid mysqli object
if (!isset($conn) || !$conn instanceof mysqli) {
    die("Database connection not properly initialized.");
}

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']); // Changed to match the profile table column name
    $password = $_POST['password']; // Store password as is to match the VARCHAR(50) in profile table

    // Check if username or email already exists
    $check_existing = "SELECT * FROM profile WHERE username = '$username' OR email = '$email' OR phone = '$phone'";
    $result = $conn->query($check_existing);
    
    if ($result->num_rows > 0) {
        $existing = $result->fetch_assoc();
        if ($existing['username'] === $username) {
            echo "<script>alert('Username already exists. Please choose a different username.');</script>";
        } else if ($existing['email'] === $email) {
            echo "<script>alert('Email already exists. Please use a different email.');</script>";
        } else {
            echo "<script>alert('Phone number already exists. Please use a different phone number.');</script>";
        }
    } else {
        // Insert user into the database 
        $sql = "INSERT INTO profile (username, email, phone, password) 
                VALUES ('$username', '$email', '$phone', '$password')";

        if ($conn->query($sql) === TRUE) {
            // Redirect to login page after successful registration
            header("Location: logIN.php");
            exit();
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}

// Close the connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/registration.css">
    <title>Registration</title>
</head>
<body>
    <div class="container">
        <h2>Customer Registration</h2>
        <form method="POST" action="">
            <div class="form">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
               
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>

                <label for="phone">Contact Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your contact number" pattern="[0-9]{10,11}" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn">Sign Up</button>
        </form>

        <div>
    <p class="login-text">Already have an account? <a href="http://localhost:3000/php/logIN.php">Login here</a></p>
</div>
    </div>

</body>
</html>