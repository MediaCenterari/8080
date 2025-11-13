<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p>Welcome, admin!</p>
    <ul>
        <li><a href="pages.php">Manage Pages</a></li>
        <li><a href="posts.php">Manage Posts</a></li>
        <li><a href="pendaftar.php">Manage Pendaftar</a></li>
    </ul>
    <a href="logout.php">Logout</a>
</body>
</html>
