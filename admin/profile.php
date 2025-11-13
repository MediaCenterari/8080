<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Fetch current admin data
$stmt = $conn->prepare("SELECT id, username, display_name, profile_picture_url FROM admins WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$_SESSION['admin_id'] = $admin['id']; // Store admin id in session
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="../style.css"> <!-- Assuming a shared style -->
    <style>
        .profile-container { max-width: 600px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .profile-picture { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto 1rem; display: block; }
    </style>
</head>
<body>
    <header class="header"><div class="container"><h1>Edit Profil</h1><nav class="navbar"><a href="dashboard.php">Dashboard</a></nav></div></header>
    <main class="profile-container">
        <form action="update_profile.php" method="post" enctype="multipart/form-data">
            <img src="<?php echo htmlspecialchars($admin['profile_picture_url']); ?>" alt="Foto Profil" class="profile-picture">

            <div class="form-group">
                <label for="display_name">Nama Tampilan</label>
                <input type="text" id="display_name" name="display_name" value="<?php echo htmlspecialchars($admin['display_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="profile_picture">Ubah Foto Profil (Opsional)</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            </div>

            <button type="submit" class="button-primary">Simpan Perubahan</button>
        </form>
    </main>
</body>
</html>
