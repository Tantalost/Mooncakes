<?php
require 'db_connection.php';

try {
    $stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($comments) {
        foreach ($comments as $comment) {
            echo '<div class="comment">';
            echo '<div class="comment-name">' . htmlspecialchars($comment['name']) . '</div>';
            echo '<div class="comment-text">' . htmlspecialchars($comment['comment']) . '</div>';
            echo '</div>';
        }
    } else {
        echo '<p>No comments yet. Be the first to comment!</p>';
    }
} catch (PDOException $e) {
    echo '<p>Error loading comments.</p>';
}
?>