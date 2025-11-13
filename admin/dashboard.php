<?php
session_start();

// If user is not logged in, redirect to login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif; margin: 0; background-color: #f4f4f4; }
        .header { background-color: #333; color: white; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 1.5rem; }
        .header a { color: white; text-decoration: none; padding: 0.5rem; }
        .container { padding: 2rem; }
        .nav-links a { display: block; background: white; padding: 1rem; margin-bottom: 1rem; text-decoration: none; color: #333; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .nav-links a:hover { background-color: #e9e9e9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
        <div>
            <a href="profile.php">Profil</a>
            <a href="logout.php" style="margin-left: 1rem;">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>Dari sini Anda dapat mengelola konten website.</p>
        <div class="nav-links">
            <a href="manage_pendaftar.php">Data Pendaftar</a>
            <a href="manage_pages.php">Kelola Halaman</a>
            <a href="manage_posts.php">Kelola Postingan</a>
        </div>
    </div>
</body>
</html>
