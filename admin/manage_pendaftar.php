<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$result = $conn->query("SELECT id, nama_lengkap, asal_sekolah, pilihan_sekolah, tanggal_pendaftaran FROM pendaftar ORDER BY tanggal_pendaftaran DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar</title>
    <style>
        body { font-family: sans-serif; margin: 0; background-color: #f4f4f4; }
        .header { background-color: #333; color: white; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; }
        .header a { color: white; text-decoration: none; }
        .container { padding: 2rem; }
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
        <h1>Data Pendaftar Santri Baru</h1>
        <a href="dashboard.php">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Asal Sekolah</th>
                    <th>Pilihan Sekolah</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                        <td><?php echo htmlspecialchars($row['pilihan_sekolah']); ?></td>
                        <td><?php echo date("d M Y H:i", strtotime($row['tanggal_pendaftaran'])); ?></td>
                        <td class="actions">
                            <a href="view_pendaftar.php?id=<?php echo $row['id']; ?>">Detail</a>
                            <a href="delete_pendaftar.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Anda yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Belum ada pendaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
$conn->close();
?>
