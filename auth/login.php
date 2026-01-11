<?php
session_start();
include __DIR__ . "/../includes/config.php";


if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$success = $_SESSION['success'] ?? "";
unset($_SESSION['success']);



if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn,
        "SELECT user_id, username, password FROM users WHERE email = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            header("Location: ../index.php");
            exit;
        }
    }

    $error = "Invalid email or password";
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | Mini-Blog</title>
    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body class="auth-page">


<div class="auth-container">
    <h2>Welcome Back</h2>
    <p>Login to your account</p>

    <?php if (!empty($success)): ?>
        <div id="flash-msg" style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:15px;text-align:center;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button class="btn">Login</button>
    </form>

    <div class="auth-footer">
        Don’t have an account? <a href="register.php">Register</a>
    </div>
</div>

</body>
<script>
    setTimeout(() => {
        const msg = document.getElementById("flash-msg");
        if (msg) {
            msg.style.transition = "opacity 0.5s ease";
            msg.style.opacity = "0";
            setTimeout(() => msg.remove(), 500);
        }
    }, 3000); 
</script>

</html>
