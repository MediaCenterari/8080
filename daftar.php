<?php include 'admin/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Santri Baru - Pondok Pesantren Syekh Mahmud</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container { max-width: 800px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .form-section { margin-bottom: 2rem; }
        .form-section h3 { border-bottom: 2px solid #eee; padding-bottom: 0.5rem; margin-bottom: 1.5rem; color: #1976d2; }
        .form-grid { display: grid; grid-template-columns: 1fr; gap: 1rem; }
        @media (min-width: 768px) { .form-grid { grid-template-columns: 1fr 1fr; } }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full-width { grid-column: 1 / -1; }
        .form-group label { margin-bottom: 0.5rem; font-weight: bold; color: #555; }
        .form-group input, .form-group select, .form-group textarea { padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px; font-size: 1rem; }
        .button-primary { display: inline-block; padding: 1rem 2rem; background-color: #1976d2; color: white; text-align: center; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 1.1rem; }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo">Pendaftaran Santri Baru</h1>
            <nav class="navbar"><a href="psmb.php">&larr; Kembali ke Informasi PSMB</a></nav>
        </div>
    </header>
    <main>
        <div class="form-container">
            <form action="proses_pendaftaran.php" method="post">
                <div class="form-section">
                    <h3>Data Calon Santri</h3>
                    <div class="form-grid">
                        <div class="form-group full-width"><label for="nama_lengkap">Nama Lengkap</label><input type="text" id="nama_lengkap" name="nama_lengkap" required></div>
                        <div class="form-group"><label for="jenis_kelamin">Jenis Kelamin</label><select id="jenis_kelamin" name="jenis_kelamin"><option>Pilih Jenis Kelamin</option><option>Laki-laki</option><option>Perempuan</option></select></div>
                        <div class="form-group"><label for="nisn">NISN</label><input type="text" id="nisn" name="nisn"></div>
                        <div class="form-group"><label for="nik">NIK</label><input type="text" id="nik" name="nik"></div>
                        <div class="form-group"><label for="tempat_lahir">Tempat Lahir</label><input type="text" id="tempat_lahir" name="tempat_lahir"></div>
                        <div class="form-group"><label for="tanggal_lahir">Tanggal Lahir</label><input type="date" id="tanggal_lahir" name="tanggal_lahir"></div>
                        <div class="form-group full-width"><label for="berkebutuhan_khusus">Berkebutuhan Khusus</label><input type="text" id="berkebutuhan_khusus" name="berkebutuhan_khusus"></div>
                        <div class="form-group full-width"><label for="alamat_jalan">Alamat Jalan</label><textarea id="alamat_jalan" name="alamat_jalan"></textarea></div>
                        <div class="form-group"><label for="rt">RT</label><input type="text" id="rt" name="rt"></div>
                        <div class="form-group"><label for="rw">RW</label><input type="text" id="rw" name="rw"></div>
                        <div class="form-group"><label for="dusun">Dusun</label><input type="text" id="dusun" name="dusun"></div>
                        <div class="form-group"><label for="desa_kelurahan">Desa/Kelurahan</label><input type="text" id="desa_kelurahan" name="desa_kelurahan"></div>
                        <div class="form-group"><label for="kecamatan">Kecamatan</label><input type="text" id="kecamatan" name="kecamatan"></div>
                        <div class="form-group"><label for="kode_pos">Kode Pos</label><input type="text" id="kode_pos" name="kode_pos"></div>
                        <div class="form-group"><label for="no_telepon">No. Telepon/HP</label><input type="text" id="no_telepon" name="no_telepon"></div>
                        <div class="form-group"><label for="asal_sekolah">Asal Sekolah</label><input type="text" id="asal_sekolah" name="asal_sekolah"></div>
                        <div class="form-group full-width"><label for="pilihan_sekolah">Pilihan Sekolah</label><select id="pilihan_sekolah" name="pilihan_sekolah"><option>Pilih Sekolah</option><option>SMP Terpadu Diponegoro</option><option>SMK Terpadu Diponegoro</option></select></div>
                    </div>
                </div>
                <div class="form-section">
                    <h3>Data Ayah</h3>
                    <div class="form-grid">
                        <div class="form-group full-width"><label for="nama_ayah">Nama Ayah</label><input type="text" id="nama_ayah" name="nama_ayah"></div>
                        <div class="form-group"><label for="tempat_lahir_ayah">Tempat Lahir</label><input type="text" id="tempat_lahir_ayah" name="tempat_lahir_ayah"></div>
                        <div class="form-group"><label for="tanggal_lahir_ayah">Tanggal Lahir</label><input type="date" id="tanggal_lahir_ayah" name="tanggal_lahir_ayah"></div>
                        <div class="form-group"><label for="pendidikan_ayah">Pendidikan</label><input type="text" id="pendidikan_ayah" name="pendidikan_ayah"></div>
                        <div class="form-group"><label for="pekerjaan_ayah">Pekerjaan</label><input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah"></div>
                        <div class="form-group full-width"><label for="penghasilan_ayah">Penghasilan Perbulan</label><input type="text" id="penghasilan_ayah" name="penghasilan_ayah"></div>
                    </div>
                </div>
                <div class="form-section">
                    <h3>Data Ibu</h3>
                    <div class="form-grid">
                        <div class="form-group full-width"><label for="nama_ibu">Nama Ibu</label><input type="text" id="nama_ibu" name="nama_ibu"></div>
                        <div class="form-group"><label for="tempat_lahir_ibu">Tempat Lahir</label><input type="text" id="tempat_lahir_ibu" name="tempat_lahir_ibu"></div>
                        <div class="form-group"><label for="tanggal_lahir_ibu">Tanggal Lahir</label><input type="date" id="tanggal_lahir_ibu" name="tanggal_lahir_ibu"></div>
                        <div class="form-group"><label for="pendidikan_ibu">Pendidikan</label><input type="text" id="pendidikan_ibu" name="pendidikan_ibu"></div>
                        <div class="form-group"><label for="pekerjaan_ibu">Pekerjaan</label><input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu"></div>
                        <div class="form-group full-width"><label for="penghasilan_ibu">Penghasilan Perbulan</label><input type="text" id="penghasilan_ibu" name="penghasilan_ibu"></div>
                    </div>
                </div>
                <div style="text-align: center;"><button type="submit" class="button-primary">Kirim Pendaftaran</button></div>
            </form>
        </div>
    </main>
    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Pondok Pesantren Syekh Mahmud. By Ari Ardiansyah</p>
    </footer>
</body>
</html>
