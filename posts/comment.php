<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $comment = trim($_POST['comment']);
    $post_id = (int) $_POST['post_id'];
    $user_id = $_SESSION['user_id'];

    if (!empty($comment)) {

        // Prepared statement prevents SQL Injection
        $stmt = $conn->prepare(
            "INSERT INTO comments (user_id, post_id, comment) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iis", $user_id, $post_id, $comment);
        $stmt->execute();
    }
}


header("Location: ../index.php");
exit;
