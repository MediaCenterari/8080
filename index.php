<?php include 'admin/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pondok Pesantren Syekh Mahmud</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo">Pesantren Syekh Mahmud</h1>
            <nav class="navbar">
                <a href="index.php">Beranda</a>
                <?php
                    // Ambil halaman dinamis untuk navigasi
                    $pages_result = $conn->query("SELECT slug, title FROM pages");
                    while($page = $pages_result->fetch_assoc()) {
                        echo '<a href="page.php?slug=' . $page['slug'] . '">' . htmlspecialchars($page['title']) . '</a>';
                    }
                ?>
                 <a href="posts.php">Berita</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <h2>Selamat Datang di Website Resmi</h2>
            <p>Mencetak generasi Qur'ani yang berakhlak mulia dan berwawasan luas.</p>
        </section>

        <section class="latest-posts">
            <h3>Berita Terbaru</h3>
            <div class="posts-grid">
                <?php
                    $posts_result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 3");
                    while($post = $posts_result->fetch_assoc()) {
                        echo '<article class="post-card">';
                        echo '<h4><a href="post.php?id=' . $post['id'] . '">' . htmlspecialchars($post['title']) . '</a></h4>';
                        // Tampilkan ringkasan konten, misal 150 karakter
                        echo '<p>' . htmlspecialchars(substr($post['content'], 0, 150)) . '...</p>';
                        echo '<a href="post.php?id=' . $post['id'] . '" class="read-more">Baca Selengkapnya</a>';
                        echo '</article>';
                    }
                ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Pondok Pesantren Syekh Mahmud. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
