<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

$user_id = $_SESSION['user_id'];
$post_id = (int) ($_GET['id'] ?? 0);

if ($post_id > 0) {
    $check = $conn->prepare(
        "SELECT like_id FROM likes WHERE user_id = ? AND post_id = ?"
    );
    $check->bind_param("ii", $user_id, $post_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {

        // Insert like securely
        $stmt = $conn->prepare(
            "INSERT INTO likes (user_id, post_id) VALUES (?, ?)"
        );
        $stmt->bind_param("ii", $user_id, $post_id);
        $stmt->execute();
    }
}

header("Location: ../index.php");
exit;
