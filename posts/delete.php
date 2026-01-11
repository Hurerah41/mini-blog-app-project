<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

$post_id = (int) ($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Authorization: only owner can delete
$stmt = $conn->prepare(
    "DELETE FROM posts WHERE post_id = ? AND user_id = ?"
);
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();

header("Location: ../index.php");
exit;
