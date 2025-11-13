<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $new_cover_image_url = '';

    // Handle file upload
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $target_dir = "../uploads/";
        $filename = basename($_FILES["cover_image"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["cover_image"]["tmp_name"], $target_file)) {
            $new_cover_image_url = "/uploads/" . $filename;
        }
    }

    // Update database
    if (!empty($new_cover_image_url)) {
        // Update title, content, and cover image
        $stmt = $conn->prepare("UPDATE posts SET title = ?, content = ?, cover_image_url = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $content, $new_cover_image_url, $id);
    } else {
        // Update only title and content
        $stmt = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $content, $id);
    }

    if ($stmt->execute()) {
        header("Location: manage_posts.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
