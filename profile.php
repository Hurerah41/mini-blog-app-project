<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];

$userStmt = $conn->prepare(
    "SELECT username, profile_pic, created_at FROM users WHERE user_id = ?"
);
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc();

$postStmt = $conn->prepare(
    "SELECT * FROM posts WHERE user_id = ? ORDER BY post_id DESC"
);
$postStmt->bind_param("i", $user_id);
$postStmt->execute();
$posts = $postStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Mini-Blog</title>
    <link rel="stylesheet" href="assets/css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

</head>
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
    margin: 0 auto;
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


    /* ===== PROFILE PAGE ===== */

.profile-header {
    margin-bottom: 40px;
}

.profile-cover {
    height: 180px;
    background: linear-gradient(135deg, #d1d5db, #9ca3af);
    border-radius: 4px;
}

/* Profile info wrapper */
.profile-info {
    text-align: center;
    margin-top: -70px;
    padding: 0 16px;
}

/* Avatar */
.profile-avatar {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    border: 5px solid #fff;
    object-fit: cover;
    background: #fff;
}

/* Name */
.profile-info h2 {
    margin: 12px 0 4px;
    font-size: 26px;
}

/* Meta text */
.profile-info p {
    margin: 0;
    font-size: 14px;
    color: #666;
}

/* Upload form */
.profile-info form {
    margin-top: 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.profile-info input[type="file"] {
    font-size: 13px;
}

.profile-info button {
    padding: 6px 16px;
    font-size: 13px;
    background: #111;
    color: #fff;
    border: none;
    cursor: pointer;
}

/* ===== RESPONSIVE PROFILE ===== */

@media (max-width: 768px) {

    .profile-cover {
        height: 150px;
    }

    .profile-info {
        margin-top: -60px;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
    }

    .profile-info h2 {
        font-size: 22px;
    }
}

@media (max-width: 480px) {

    .profile-cover {
        height: 120px;
    }

    .profile-info {
        margin-top: -50px;
    }

    .profile-avatar {
        width: 95px;
        height: 95px;
        border-width: 4px;
    }

    .profile-info h2 {
        font-size: 20px;
    }

    .profile-info p {
        font-size: 13px;
    }

    .profile-info button {
        width: 100%;
        max-width: 220px;
    }
}

}
</style>
<body>
    <div class="blog-wrapper">
<div class="blog-container">

<!-- PROFILE HEADER -->
<div class="profile-header">

    <div class="profile-cover"></div>

    <div class="profile-info">
        <img class="profile-avatar"
             src="uploads/<?= htmlspecialchars($user['profile_pic']) ?>"
             alt="Profile">

        <h2><?= htmlspecialchars($user['username']) ?></h2>
        <p>Member since <?= date("F Y", strtotime($user['created_at'])) ?></p>

        <form method="POST" action="profile_upload.php"
              enctype="multipart/form-data">
            <input type="file" name="profile_pic" required>
            <button style="margin-top: 10px;">Update Picture</button>
        </form>
    </div>
</div>

<hr>

<!-- USER POSTS -->
<?php while ($post = $posts->fetch_assoc()): ?>
    <article class="post">
        <div class="post-title"><?= htmlspecialchars($post['title']) ?></div>
        <div class="post-meta">
            <?= date("F d, Y", strtotime($post['created_at'])) ?>
        </div>
        <div class="post-content">
            <?= nl2br(htmlspecialchars($post['content'])) ?>
        </div>
    </article>
<?php endwhile; ?>

</div>
</div>

</body>
</html>