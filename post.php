<?php
include 'admin/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
// Query to join posts and admins table to get author info
$sql = "SELECT p.title, p.content, p.created_at, p.cover_image_url, a.display_name, a.profile_picture_url
        FROM posts p
        JOIN admins a ON p.author_id = a.id
        WHERE p.id = ?";
$stmt = $conn->prepare($sql);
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
    <title><?php echo htmlspecialchars($post['title']); ?> - Pesantren Syekh Mahmud</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .post-full-content { padding: 2rem; background: #fff; margin-top: 2rem; border-radius: 8px; }
        .post-cover-image { width: 100%; height: 400px; object-fit: cover; border-radius: 8px; margin-bottom: 2rem; }
        .author-box { display: flex; align-items: center; margin-bottom: 1.5rem; }
        .author-img { width: 50px; height: 50px; border-radius: 50%; margin-right: 1rem; }
    </style>
</head>
<body>
    <header class="header"><!-- Navigation --></header>
    <main class="container">
        <article class="post-full-content">
            <img src="<?php echo htmlspecialchars($post['cover_image_url']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="post-cover-image">
            <h2><?php echo htmlspecialchars($post['title']); ?></h2>
            <div class="author-box">
                <img src="<?php echo htmlspecialchars($post['profile_picture_url']); ?>" alt="<?php echo htmlspecialchars($post['display_name']); ?>" class="author-img">
                <div>
                    <strong><?php echo htmlspecialchars($post['display_name']); ?></strong><br>
                    <small>Dipublikasikan pada: <?php echo date("d F Y", strtotime($post['created_at'])); ?></small>
                </div>
            </div>
            <div><?php echo nl2br(htmlspecialchars($post['content'])); ?></div>
        </article>
    </main>
    <footer class="footer"><!-- Footer --></footer>
</body>
</html>
<?php $conn->close(); ?>
