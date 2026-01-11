<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

$post_id = (int) ($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Fetch post (only if owned by user)
$stmt = $conn->prepare(
    "SELECT post_id, content FROM posts WHERE post_id = ? AND user_id = ?"
);
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    // Authorization check failed
    header("Location: ../index.php");
    exit;
}

// Update post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content']);

    if (!empty($content)) {
        $update = $conn->prepare(
            "UPDATE posts SET content = ? WHERE post_id = ? AND user_id = ?"
        );
        $update->bind_param("sii", $content, $post_id, $user_id);
        $update->execute();
    }

    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">

<div class="auth-container">
    <h2>Edit Post</h2>

    <form method="POST">
        <textarea name="content" required><?= htmlspecialchars($post['content']) ?></textarea>
        <button class="btn" style="margin-top:10px;">Update</button>
    </form>
</div>

</body>
</html>
