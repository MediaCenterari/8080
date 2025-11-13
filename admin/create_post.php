<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author_id = $_SESSION['admin_id'];
    $cover_image_url = '/uploads/default-cover.png'; // Default value

    // Handle file upload
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $target_dir = "../uploads/";
        // Sanitize filename to prevent directory traversal
        $filename = basename($_FILES["cover_image"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["cover_image"]["tmp_name"], $target_file)) {
            $cover_image_url = "/uploads/" . $filename;
        }
    }

    $stmt = $conn->prepare("INSERT INTO posts (title, content, author_id, cover_image_url) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $title, $content, $author_id, $cover_image_url);

    if ($stmt->execute()) {
        header("Location: manage_posts.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
