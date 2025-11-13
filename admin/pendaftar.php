<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}
require_once '../db.php';

// Handle delete
if (isset($_GET['delete'])) {
    $stmt = $db->prepare('DELETE FROM pendaftar WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
    header('Location: pendaftar.php');
    exit;
}

$stmt = $db->query('SELECT * FROM pendaftar ORDER BY tanggal_pendaftaran DESC');
$pendaftar = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Pendaftar</title>
</head>
<body>
    <h1>Manage Pendaftar</h1>
    <a href="dashboard.php">Back to Dashboard</a>
    <table border="1">
        <thead>
            <tr>
                <th>Nama Lengkap</th>
                <th>Jenis Kelamin</th>
                <th>Asal Sekolah</th>
                <th>Pilihan Sekolah</th>
                <th>Tanggal Pendaftaran</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pendaftar as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($p['jenis_kelamin']); ?></td>
                    <td><?php echo htmlspecialchars($p['asal_sekolah']); ?></td>
                    <td><?php echo htmlspecialchars($p['pilihan_sekolah']); ?></td>
                    <td><?php echo $p['tanggal_pendaftaran']; ?></td>
                    <td>
                        <a href="view_pendaftar.php?id=<?php echo $p['id']; ?>">View</a>
                        <a href="pendaftar.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
