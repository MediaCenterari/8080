<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin']) || !isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_id = $_SESSION['admin_id'];
    $display_name = $_POST['display_name'];
    $profile_picture_url = '';

    // Handle file upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);

        // Basic validation (size, type) would go here

        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $profile_picture_url = "/uploads/" . basename($_FILES["profile_picture"]["name"]);
        } else {
            // Handle upload error
            // For now, we'll just ignore it and not update the picture
        }
    }

    // Update database
    if (!empty($profile_picture_url)) {
        // Update both name and picture
        $stmt = $conn->prepare("UPDATE admins SET display_name = ?, profile_picture_url = ? WHERE id = ?");
        $stmt->bind_param("ssi", $display_name, $profile_picture_url, $admin_id);
    } else {
        // Update only the name
        $stmt = $conn->prepare("UPDATE admins SET display_name = ? WHERE id = ?");
        $stmt->bind_param("si", $display_name, $admin_id);
    }

    if ($stmt->execute()) {
        header("Location: profile.php?success=1");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
