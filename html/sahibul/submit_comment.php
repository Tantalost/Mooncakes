<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $comment = htmlspecialchars(trim($_POST['comment']));
    
    if (!empty($name) && !empty($comment)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO comments (name, comment) VALUES (:name, :comment)");
            $stmt->execute(['name' => $name, 'comment' => $comment]);
            
            header('Location: index.html');
            exit();
        } catch (PDOException $e) {
            die("Error saving comment: " . $e->getMessage());
        }
    } else {
        die("Name and comment are required.");
    }
}
?>