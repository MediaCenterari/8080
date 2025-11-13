<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}
require_once '../db.php';

if (!isset($_GET['id'])) {
    header('Location: pendaftar.php');
    exit;
}

$stmt = $db->prepare('SELECT * FROM pendaftar WHERE id = ?');
$stmt->execute([$_GET['id']]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    header('Location: pendaftar.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Pendaftar</title>
</head>
<body>
    <h1>View Pendaftar</h1>
    <a href="pendaftar.php">Back to Pendaftar</a>

    <h2>Data Calon Santri</h2>
    <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($p['nama_lengkap']); ?></p>
    <p><strong>Jenis Kelamin:</strong> <?php echo htmlspecialchars($p['jenis_kelamin']); ?></p>
    <p><strong>NISN:</strong> <?php echo htmlspecialchars($p['nisn']); ?></p>
    <p><strong>NIK:</strong> <?php echo htmlspecialchars($p['nik']); ?></p>
    <p><strong>Tempat Lahir:</strong> <?php echo htmlspecialchars($p['tempat_lahir']); ?></p>
    <p><strong>Tanggal Lahir:</strong> <?php echo $p['tanggal_lahir']; ?></p>
    <p><strong>Berkebutuhan Khusus:</strong> <?php echo htmlspecialchars($p['berkebutuhan_khusus']); ?></p>
    <p><strong>Alamat Jalan:</strong> <?php echo htmlspecialchars($p['alamat_jalan']); ?></p>
    <p><strong>RT:</strong> <?php echo htmlspecialchars($p['rt']); ?></p>
    <p><strong>RW:</strong> <?php echo htmlspecialchars($p['rw']); ?></p>
    <p><strong>Dusun:</strong> <?php echo htmlspecialchars($p['dusun']); ?></p>
    <p><strong>Desa/Kelurahan:</strong> <?php echo htmlspecialchars($p['desa_kelurahan']); ?></p>
    <p><strong>Kecamatan:</strong> <?php echo htmlspecialchars($p['kecamatan']); ?></p>
    <p><strong>Kode Pos:</strong> <?php echo htmlspecialchars($p['kode_pos']); ?></p>
    <p><strong>No. Telepon/HP:</strong> <?php echo htmlspecialchars($p['no_telepon']); ?></p>
    <p><strong>Asal Sekolah:</strong> <?php echo htmlspecialchars($p['asal_sekolah']); ?></p>
    <p><strong>Pilihan Sekolah:</strong> <?php echo htmlspecialchars($p['pilihan_sekolah']); ?></p>

    <h2>Data Ayah</h2>
    <p><strong>Nama Ayah:</strong> <?php echo htmlspecialchars($p['nama_ayah']); ?></p>
    <p><strong>Tempat Lahir Ayah:</strong> <?php echo htmlspecialchars($p['tempat_lahir_ayah']); ?></p>
    <p><strong>Tanggal Lahir Ayah:</strong> <?php echo $p['tanggal_lahir_ayah']; ?></p>
    <p><strong>Pendidikan Ayah:</strong> <?php echo htmlspecialchars($p['pendidikan_ayah']); ?></p>
    <p><strong>Pekerjaan Ayah:</strong> <?php echo htmlspecialchars($p['pekerjaan_ayah']); ?></p>
    <p><strong>Penghasilan Ayah:</strong> <?php echo htmlspecialchars($p['penghasilan_ayah']); ?></p>

    <h2>Data Ibu</h2>
    <p><strong>Nama Ibu:</strong> <?php echo htmlspecialchars($p['nama_ibu']); ?></p>
    <p><strong>Tempat Lahir Ibu:</strong> <?php echo htmlspecialchars($p['tempat_lahir_ibu']); ?></p>
    <p><strong>Tanggal Lahir Ibu:</strong> <?php echo $p['tanggal_lahir_ibu']; ?></p>
    <p><strong>Pendidikan Ibu:</strong> <?php echo htmlspecialchars($p['pendidikan_ibu']); ?></p>
    <p><strong>Pekerjaan Ibu:</strong> <?php echo htmlspecialchars($p['pekerjaan_ibu']); ?></p>
    <p><strong>Penghasilan Ibu:</strong> <?php echo htmlspecialchars($p['penghasilan_ibu']); ?></p>
</body>
</html>
