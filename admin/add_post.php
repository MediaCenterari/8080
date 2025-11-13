<?php
session_start();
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
    <title>Tambah Postingan Baru</title>
    <style>
        body { font-family: sans-serif; margin: 0; background-color: #f4f4f4; }
        .header { background-color: #333; color: white; padding: 1rem; }
        .header h1 { margin: 0; }
        .container { padding: 2rem; max-width: 800px; margin: auto; background: white; margin-top: 2rem; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        textarea { height: 250px; }
        button { padding: 0.75rem 1.5rem; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #218838; }
        .back-link { display: inline-block; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Tambah Postingan Baru</h1>
    </div>

    <div class="container">
        <a class="back-link" href="manage_posts.php">&larr; Kembali ke Daftar Postingan</a>
        <form action="create_post.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Judul</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="cover_image">Foto Sampul</label>
                <input type="file" id="cover_image" name="cover_image" accept="image/*" required>
            </div>
            <div class="form-group">
                <label for="content">Konten</label>
                <textarea id="content" name="content" required></textarea>
            </div>
            <button type="submit">Simpan Postingan</button>
        </form>
    </div>
</body>
</html>
