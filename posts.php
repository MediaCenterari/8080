<?php include 'admin/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - Pondok Pesantren Syekh Mahmud</title>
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
                 <a href="posts.php" class="active">Berita</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="all-posts" style="padding-top: 2rem;">
            <h2 style="text-align: center; margin-bottom: 2rem; font-size: 2.5rem;">Arsip Berita</h2>
            <div class="posts-grid">
                <?php
                    // Mengambil semua postingan, bukan hanya 3
                    $posts_result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
                    if ($posts_result->num_rows > 0) {
                        while($post = $posts_result->fetch_assoc()) {
                            echo '<article class="post-card">';
                            echo '<img src="' . htmlspecialchars($post['cover_image_url']) . '" alt="' . htmlspecialchars($post['title']) . '" class="post-card-img">';
                            echo '<div class="post-card-content">';
                            echo '<h4><a href="post.php?id=' . $post['id'] . '">' . htmlspecialchars($post['title']) . '</a></h4>';
                            echo '<p>' . htmlspecialchars(substr($post['content'], 0, 150)) . '...</p>';
                            echo '<a href="post.php?id=' . $post['id'] . '" class="read-more">Baca Selengkapnya</a>';
                            echo '</div>';
                            echo '</article>';
                        }
                    } else {
                        echo "<p>Belum ada berita yang dipublikasikan.</p>";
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
