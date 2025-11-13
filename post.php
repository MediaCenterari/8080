<?php
include 'admin/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT title, content, created_at FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit;
}

$post = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - Pesantren Syekh Mahmud</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .post-content {
            background: #fff;
            padding: 2rem;
            margin-top: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .post-content h2 {
            margin-top: 0;
        }
        .post-meta {
            color: #666;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        .post-content .content {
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
                    $pages_result_nav = $conn->query("SELECT slug, title FROM pages");
                    while($page_nav = $pages_result_nav->fetch_assoc()) {
                        echo '<a href="page.php?slug=' . $page_nav['slug'] . '">' . htmlspecialchars($page_nav['title']) . '</a>';
                    }
                ?>
                 <a href="posts.php" class="active">Berita</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <article class="post-content">
            <h2><?php echo htmlspecialchars($post['title']); ?></h2>
            <p class="post-meta">Dipublikasikan pada: <?php echo date("d F Y", strtotime($post['created_at'])); ?></p>
            <div class="content">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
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
