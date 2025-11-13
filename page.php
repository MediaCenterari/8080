<?php
include 'admin/db.php';

if (!isset($_GET['slug'])) {
    header("Location: index.php");
    exit;
}

$slug = $_GET['slug'];
$stmt = $conn->prepare("SELECT title, content FROM pages WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // No page found, redirect or show a 404 message
    header("Location: index.php"); // Simple redirect for now
    exit;
}

$page = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page['title']); ?> - Pesantren Syekh Mahmud</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .page-content {
            background: #fff;
            padding: 2rem;
            margin-top: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .page-content h2 {
            margin-top: 0;
        }
        /* Ensures that content from DB respects line breaks */
        .page-content .content {
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo">Pesantren Syekh Mahmud</h1>
            <nav class="navbar">
                <a href="index.php">Beranda</a>
                 <?php
                    // Ambil halaman dinamis untuk navigasi
                    $pages_result_nav = $conn->query("SELECT slug, title FROM pages");
                    while($page_nav = $pages_result_nav->fetch_assoc()) {
                         $active_class = ($page_nav['slug'] == $slug) ? 'active' : '';
                        echo '<a href="page.php?slug=' . $page_nav['slug'] . '" class="' . $active_class . '">' . htmlspecialchars($page_nav['title']) . '</a>';
                    }
                ?>
                 <a href="posts.php">Berita</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <article class="page-content">
            <h2><?php echo htmlspecialchars($page['title']); ?></h2>
            <div class="content">
                <?php echo nl2br(htmlspecialchars($page['content'])); ?>
            </div>
        </article>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Pondok Pesantren Syekh Mahmud. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
