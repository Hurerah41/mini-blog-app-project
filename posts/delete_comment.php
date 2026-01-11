<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

$comment_id = (int) ($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($comment_id > 0) {

    // Authorization: only comment owner can delete
    $stmt = $conn->prepare(
        "DELETE FROM comments WHERE comment_id = ? AND user_id = ?"
    );
    $stmt->bind_param("ii", $comment_id, $user_id);
    $stmt->execute();
}

header("Location: ../index.php");
exit;
