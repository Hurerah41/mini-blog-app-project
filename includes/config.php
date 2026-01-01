<?php
$conn = mysqli_connect("localhost", "root", "", "mini_blog");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>