<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: manage_pendaftar.php');
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM pendaftar WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$pendaftar = $result->fetch_assoc();
$stmt->close();

if (!$pendaftar) {
    header('Location: manage_pendaftar.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar</title>
    <style>
        body { font-family: sans-serif; margin: 0; background-color: #f4f4f4; }
        .header { background-color: #333; color: white; padding: 1rem; }
        .container { padding: 2rem; max-width: 800px; margin: 2rem auto; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #eee; padding-bottom: 0.5rem; margin-top: 0; }
        .detail-group { margin-bottom: 1.5rem; }
        .detail-group h3 { font-size: 1.2rem; color: #333; margin-bottom: 1rem; border-left: 4px solid #1976d2; padding-left: 10px; }
        .detail-item { display: flex; padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0; }
        .detail-item strong { width: 200px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Detail Pendaftar</h1>
    </div>
    <div class="container">
        <a href="manage_pendaftar.php">&larr; Kembali ke Daftar Pendaftar</a>

        <div class="detail-group">
            <h2>Data Calon Santri</h2>
            <div class="detail-item"><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></div>
            <!-- ... Add all other fields similarly ... -->
            <div class="detail-item"><strong>Jenis Kelamin:</strong> <?php echo htmlspecialchars($pendaftar['jenis_kelamin']); ?></div>
            <div class="detail-item"><strong>NISN:</strong> <?php echo htmlspecialchars($pendaftar['nisn']); ?></div>
            <div class="detail-item"><strong>NIK:</strong> <?php echo htmlspecialchars($pendaftar['nik']); ?></div>
            <div class="detail-item"><strong>Asal Sekolah:</strong> <?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?></div>
             <div class="detail-item"><strong>Pilihan Sekolah:</strong> <?php echo htmlspecialchars($pendaftar['pilihan_sekolah']); ?></div>
        </div>

        <div class="detail-group">
            <h3>Data Ayah</h3>
            <div class="detail-item"><strong>Nama Ayah:</strong> <?php echo htmlspecialchars($pendaftar['nama_ayah']); ?></div>
            <!-- ... other father fields ... -->
        </div>

        <div class="detail-group">
            <h3>Data Ibu</h3>
            <div class="detail-item"><strong>Nama Ibu:</strong> <?php echo htmlspecialchars($pendaftar['nama_ibu']); ?></div>
            <!-- ... other mother fields ... -->
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>
