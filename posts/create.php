<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    // Validate input
    if (!empty($content)) {

        // Prepared statement prevents SQL Injection
        $stmt = $conn->prepare(
            "INSERT INTO posts (user_id, content) VALUES (?, ?)"
        );
        $stmt->bind_param("is", $user_id, $content);
        $stmt->execute();
    }
}

// Redirect back to dashboard
header("Location: ../index.php");
exit;
