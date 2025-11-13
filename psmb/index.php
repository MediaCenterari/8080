<?php
require_once '../db.php';

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic validation
    if (empty($_POST['nama_lengkap']) || empty($_POST['jenis_kelamin']) || empty($_POST['tempat_lahir']) || empty($_POST['tanggal_lahir']) || empty($_POST['alamat_jalan']) || empty($_POST['desa_kelurahan']) || empty($_POST['kecamatan']) || empty($_POST['asal_sekolah']) || empty($_POST['pilihan_sekolah']) || empty($_POST['nama_ayah']) || empty($_POST['nama_ibu'])) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $db->prepare('INSERT INTO pendaftar (nama_lengkap, jenis_kelamin, nisn, nik, tempat_lahir, tanggal_lahir, berkebutuhan_khusus, alamat_jalan, rt, rw, dusun, desa_kelurahan, kecamatan, kode_pos, no_telepon, asal_sekolah, pilihan_sekolah, nama_ayah, tempat_lahir_ayah, tanggal_lahir_ayah, pendidikan_ayah, pekerjaan_ayah, penghasilan_ayah, nama_ibu, tempat_lahir_ibu, tanggal_lahir_ibu, pendidikan_ibu, pekerjaan_ibu, penghasilan_ibu) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

        $stmt->execute([
            $_POST['nama_lengkap'],
            $_POST['jenis_kelamin'],
            $_POST['nisn'],
            $_POST['nik'],
            $_POST['tempat_lahir'],
            $_POST['tanggal_lahir'],
            $_POST['berkebutuhan_khusus'],
            $_POST['alamat_jalan'],
            $_POST['rt'],
            $_POST['rw'],
            $_POST['dusun'],
            $_POST['desa_kelurahan'],
            $_POST['kecamatan'],
            $_POST['kode_pos'],
            $_POST['no_telepon'],
            $_POST['asal_sekolah'],
            $_POST['pilihan_sekolah'],
            $_POST['nama_ayah'],
            $_POST['tempat_lahir_ayah'],
            $_POST['tanggal_lahir_ayah'],
            $_POST['pendidikan_ayah'],
            $_POST['pekerjaan_ayah'],
            $_POST['penghasilan_ayah'],
            $_POST['nama_ibu'],
            $_POST['tempat_lahir_ibu'],
            $_POST['tanggal_lahir_ibu'],
            $_POST['pendidikan_ibu'],
            $_POST['pekerjaan_ibu'],
            $_POST['penghasilan_ibu']
        ]);

        $success = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Santri Baru</title>
</head>
<body>
    <h1>Formulir Pendaftaran Santri Baru</h1>
    <h2>Tahun Ajaran 2026/2027</h2>

    <?php if ($success): ?>
        <p>Pendaftaran berhasil! Terima kasih telah mendaftar.</p>
    <?php else: ?>
        <?php if (isset($error)): ?>
            <p><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="post">
            <h3>Data Calon Santri</h3>
            <label>Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" required><br>
            <label>Jenis Kelamin:</label>
            <select name="jenis_kelamin" required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select><br>
            <label>NISN:</label>
            <input type="text" name="nisn"><br>
            <label>NIK:</label>
            <input type="text" name="nik"><br>
            <label>Tempat Lahir:</label>
            <input type="text" name="tempat_lahir" required><br>
            <label>Tanggal Lahir:</label>
            <input type="date" name="tanggal_lahir" required><br>
            <label>Berkebutuhan Khusus:</label>
            <input type="text" name="berkebutuhan_khusus"><br>
            <label>Alamat Jalan:</label>
            <textarea name="alamat_jalan" required></textarea><br>
            <label>RT:</label>
            <input type="text" name="rt"><br>
            <label>RW:</label>
            <input type="text" name="rw"><br>
            <label>Dusun:</label>
            <input type="text" name="dusun"><br>
            <label>Desa/Kelurahan:</label>
            <input type="text" name="desa_kelurahan" required><br>
            <label>Kecamatan:</label>
            <input type="text" name="kecamatan" required><br>
            <label>Kode Pos:</label>
            <input type="text" name="kode_pos"><br>
            <label>No. Telepon/HP:</label>
            <input type="text" name="no_telepon"><br>
            <label>Asal Sekolah:</label>
            <input type="text" name="asal_sekolah" required><br>
            <label>Pilihan Sekolah:</label>
            <select name="pilihan_sekolah" required>
                <option value="">Pilih Sekolah</option>
                <option value="SDN LIGARMANAH">SDN LIGARMANAH</option>
                <option value="SMP TERPADU DIPONEGORO">SMP TERPADU DIPONEGORO</option>
                <option value="SMK TERPADU DIPONEGORO">SMK TERPADU DIPONEGORO</option>
                <option value="MADRASAH SALAFIYAH SYEKH MAHMUD">MADRASAH SALAFIYAH SYEKH MAHMUD</option>
            </select><br>

            <h3>Data Ayah</h3>
            <label>Nama Ayah:</label>
            <input type="text" name="nama_ayah" required><br>
            <label>Tempat Lahir Ayah:</label>
            <input type="text" name="tempat_lahir_ayah"><br>
            <label>Tanggal Lahir Ayah:</label>
            <input type="date" name="tanggal_lahir_ayah"><br>
            <label>Pendidikan Ayah:</label>
            <input type="text" name="pendidikan_ayah"><br>
            <label>Pekerjaan Ayah:</label>
            <input type="text" name="pekerjaan_ayah"><br>
            <label>Penghasilan Perbulan Ayah:</label>
            <input type="text" name="penghasilan_ayah"><br>

            <h3>Data Ibu</h3>
            <label>Nama Ibu:</label>
            <input type="text" name="nama_ibu" required><br>
            <label>Tempat Lahir Ibu:</label>
            <input type="text" name="tempat_lahir_ibu"><br>
            <label>Tanggal Lahir Ibu:</label>
            <input type="date" name="tanggal_lahir_ibu"><br>
            <label>Pendidikan Ibu:</label>
            <input type="text" name="pendidikan_ibu"><br>
            <label>Pekerjaan Ibu:</label>
            <input type="text" name="pekerjaan_ibu"><br>
            <label>Penghasilan Perbulan Ibu:</label>
            <input type="text" name="penghasilan_ibu"><br>

            <button type="submit">Daftar</button>
        </form>
    <?php endif; ?>
</body>
</html>
