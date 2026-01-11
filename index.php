<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mini Blog</title>
<link rel="stylesheet" href="assets/css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

<style>
/* ===== RESET ===== */
* {
    box-sizing: border-box;
}

/* ===== BASE ===== */
body {
    margin: 0;
    background: #f4f4f4;
    color: #222;
    font-family: 'Source Serif 4', Georgia, serif;
}

/* ===== LAYOUT ===== */
.blog-wrapper {
    max-width: 820px;
    margin: 60px auto;
    padding: 0 22px;
}

.blog-container {
    background: #fff;
    padding: 40px 40px 20px;
}



.site-header {
    background: #ffffff;
    border-bottom: 1px solid #e6e6e6;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header-inner {
    max-width: 820px;
    margin: 0 auto;
    padding: 16px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    
}

.site-brand a {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 18px;
    color: #111;
    text-decoration: none;
}

.site-nav {
    display: flex;
    align-items: center;
    gap: 18px;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
     
}

.site-nav a {
    color: #333;
    text-decoration: none;
}

.site-nav a:hover {
    text-decoration: underline;
}

.nav-user {
    color: #666;
}

.nav-logout {
    color: #b00020;
}

@media (max-width: 600px) {
    .header-inner {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .site-nav {
        gap: 14px;
        flex-wrap: wrap;
    }
}


/* ===== CREATE POST ===== */
.create-post {
    margin-bottom: 50px;
    padding-bottom: 35px;
    border-bottom: 1px solid #e6e6e6;
}

.create-post input,
.create-post textarea {
    width: 100%;
    font-family: inherit;
    font-size: 18px;
    padding: 12px;
    border: 1px solid #ccc;
    margin-bottom: 12px;
}

.create-post textarea {
    min-height: 120px;
    resize: vertical;
}

.create-post button {
    background: #111;
    color: #fff;
    border: none;
    padding: 9px 20px;
    font-size: 14px;
    cursor: pointer;
}

/* ===== POST ===== */
.post {
    margin-bottom: 60px;
}

.post-title {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 6px;
}

.post-meta {
    font-size: 13px;
    color: #666;
    margin-bottom: 18px;
    font-family: 'Inter', sans-serif;
}

.post-content {
    font-size: 18px;
    line-height: 1.75;
}

/* ===== POST ACTIONS ===== */
.post-actions {
    margin-top: 18px;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
}

.post-actions a {
    margin-right: 18px;
    color: #111;
    text-decoration: none;
}

.post-actions a:hover {
    text-decoration: underline;
}

/* ===== COMMENTS ===== */
.comments {
    margin-top: 35px;
    padding-top: 25px;
    border-top: 1px solid #e6e6e6;
}

.comment-form input {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    margin-bottom: 8px;
    font-family: 'Inter', sans-serif;
}

.comment-form button {
    background: #333;
    color: #fff;
    border: none;
    padding: 6px 16px;
    font-size: 13px;
    cursor: pointer;
}

/* ===== COMMENT ===== */
.comment {
    margin-top: 18px;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
}

.comment strong {
    display: block;
    margin-bottom: 4px;
}

.comment-delete {
    font-size: 12px;
    color: #777;
    text-decoration: none;
}

.comment-delete:hover {
    text-decoration: underline;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 700px) {
    .blog-container {
        padding: 30px 22px;
    }

    .post-title {
        font-size: 22px;
    }

    .post-content {
        font-size: 16px;
    }
}
</style>
</head>
<body>
    <div class="blog-wrapper" style="margin-top: 0px;">
        <div class="blog-container">
    
        <!-- CREATE POST -->
        <form class="create-post" method="POST" action="posts/create.php">
            <textarea name="content" placeholder="Write your post content here…" required></textarea>
            <button>Publish Post</button>
        </form>

<?php
$stmt = $conn->prepare("
    SELECT posts.*, users.username, users.profile_pic
    FROM posts
    JOIN users ON posts.user_id = users.user_id
    ORDER BY posts.post_id DESC
");
$stmt->execute();
$posts = $stmt->get_result();

while ($post = $posts->fetch_assoc()):

    // Likes
    $likeStmt = $conn->prepare(
        "SELECT COUNT(*) AS total FROM likes WHERE post_id = ?"
    );
    $likeStmt->bind_param("i", $post['post_id']);
    $likeStmt->execute();
    $likes = $likeStmt->get_result()->fetch_assoc();

    // Comments
    $commentStmt = $conn->prepare("
        SELECT comments.*, users.username, users.profile_pic
        FROM comments
        JOIN users ON comments.user_id = users.user_id
        WHERE comments.post_id = ?
        ORDER BY comments.comment_id ASC
    ");
    $commentStmt->bind_param("i", $post['post_id']);
    $commentStmt->execute();
    $comments = $commentStmt->get_result();
?>

<article class="post" style="border-top: 1px solid #e5e5e5; padding-top: 20px;">
    <div class="author">
        <img class="avatar"
         src="uploads/<?= htmlspecialchars($post['profile_pic']) ?>">
        <div class="author-name"><strong><?= htmlspecialchars($post['username']) ?></strong></div>
        <div class="post-time"><?= date("F d, Y", strtotime($post['created_at'])) ?></div>
    </div>


    <div class="post-content">
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>

    <div class="post-actions" class="border-top: 1px solid #e5e5e5;">
        <a href="posts/like.php?id=<?= $post['post_id'] ?>">
            Like (<?= (int)$likes['total'] ?>)
        </a>

        <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
            <a href="posts/edit.php?id=<?= $post['post_id'] ?>">Edit</a>
            <a href="posts/delete.php?id=<?= $post['post_id'] ?>"
               onclick="return confirm('Delete this post?')">Delete</a>
        <?php endif; ?>
    </div>

    <div class="comments">
         <form class="comment-form" method="POST" action="posts/comment.php">
            <input type="hidden" name="post_id" value="<?= $post['post_id'] ?>">
            <input name="comment" placeholder="Write a comment…" required>
            <button>Comment</button>
        </form>

        <?php while ($c = $comments->fetch_assoc()): ?>
            <div class="comment">
               <img class="avatar" src="uploads/<?= htmlspecialchars($c['profile_pic']) ?>">
               <strong><?= htmlspecialchars($c['username']) ?></strong>

                <?= htmlspecialchars($c['comment']) ?>

                <?php if ($c['user_id'] == $_SESSION['user_id']): ?>
                    <br>
                    <a class="comment-delete"
                       href="posts/delete_comment.php?id=<?= $c['comment_id'] ?>">
                        Delete
                    </a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

    </div>

</article>

<?php endwhile; ?>

</div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
