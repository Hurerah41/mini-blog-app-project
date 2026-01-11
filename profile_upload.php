<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {

    $user_id = $_SESSION['user_id'];
    $file = $_FILES['profile_pic'];

    $allowed = ['image/jpeg', 'image/png'];
    if (!in_array($file['type'], $allowed)) {
        header("Location: profile.php");
        exit;
    }

    if ($file['size'] > 2 * 1024 * 1024) { // 2MB limit
        header("Location: profile.php");
        exit;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'user_' . $user_id . '.' . $ext;
    $path = 'uploads/' . $filename;

    move_uploaded_file($file['tmp_name'], $path);

    $stmt = $conn->prepare(
        "UPDATE users SET profile_pic = ? WHERE user_id = ?"
    );
    $stmt->bind_param("si", $filename, $user_id);
    $stmt->execute();
}

header("Location: profile.php");
exit;
