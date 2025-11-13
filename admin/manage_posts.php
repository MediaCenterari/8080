<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Postingan</title>
    <style>
        body { font-family: sans-serif; margin: 0; background-color: #f4f4f4; }
        .header { background-color: #333; color: white; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; }
        .header a { color: white; text-decoration: none; }
        .container { padding: 2rem; }
        .toolbar { margin-bottom: 1rem; }
        .toolbar a { background-color: #28a745; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 5px; }
        .toolbar a:hover { background-color: #218838; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        th, td { padding: 1rem; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { text-decoration: none; color: #007bff; margin-right: 10px; }
        .actions a.delete { color: #dc3545; }
        .actions a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Kelola Postingan</h1>
        <a href="dashboard.php">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="toolbar">
            <a href="add_post.php">Tambah Postingan Baru</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Judul Postingan</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td class="actions">
                        <a href="edit_post.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="delete_post.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Anda yakin ingin menghapus postingan ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
$conn->close();
?>
