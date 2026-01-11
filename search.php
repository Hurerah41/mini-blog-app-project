<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';

$q = trim($_GET['q'] ?? '');

$stmt = $conn->prepare("
    SELECT posts.*, users.username
    FROM posts
    JOIN users ON posts.user_id = users.user_id
    WHERE posts.title LIKE CONCAT('%', ?, '%')
       OR posts.content LIKE CONCAT('%', ?, '%')
       OR users.username LIKE CONCAT('%', ?, '%')
    ORDER BY posts.post_id DESC
");
$stmt->bind_param("sss", $q, $q, $q);
$stmt->execute();
$results = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Search</title>
<link rel="stylesheet" href="assets/css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

</head>

<body>

<div class="blog-wrapper">
<div class="blog-container">

    <h2 style="margin-bottom:30px;">
        Search results for “<?= htmlspecialchars($q) ?>”
    </h2>

    <?php if ($results->num_rows === 0): ?>
        <p style="color:#666;">No posts found.</p>
    <?php endif; ?>

    <?php while ($post = $results->fetch_assoc()): ?>
        <article class="post">
            <div class="post-title">
                <?= htmlspecialchars($post['title']) ?>
            </div>

            <div class="post-meta">
                By <?= htmlspecialchars($post['username']) ?> ·
                <?= date("F d, Y", strtotime($post['created_at'])) ?>
            </div>

            <div class="post-content">
                <?= nl2br(htmlspecialchars(substr($post['content'], 0, 220))) ?>…
            </div>

            <div class="post-actions">
                <a href="index.php#post<?= $post['post_id'] ?>">Read</a>
            </div>
        </article>
    <?php endwhile; ?>

</div>
</div>

</body>
</html>
