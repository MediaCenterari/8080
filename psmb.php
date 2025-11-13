<?php include 'admin/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSMB 2026 - Pondok Pesantren Syekh Mahmud</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo">Pesantren Syekh Mahmud</h1>
            <nav class="navbar">
                <a href="index.php">Beranda</a>
                <?php
                    $pages_result = $conn->query("SELECT slug, title FROM pages");
                    while($page = $pages_result->fetch_assoc()) {
                        echo '<a href="page.php?slug=' . $page['slug'] . '">' . htmlspecialchars($page['title']) . '</a>';
                    }
                ?>
                <a href="posts.php">Berita</a>
                <a href="psmb.php" class="active">PSMB</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-content" style="margin-top: 2rem;">
            <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 2rem;">Penerimaan Santri Murid Baru 2026/2027</h2>

            <div class="info-section">
                <h3>Informasi Penting</h3>
                <p>Pondok Pesantren Syekh Mahmud membuka pendaftaran santri murid baru untuk tahun ajaran 2026/2027. Kami mengundang calon santri-santri terbaik untuk bergabung dengan kami dalam rangka mencetak generasi yang berilmu, berakhlak, dan berprestasi.</p>
            </div>

            <div class="info-section">
                <h3>Jadwal Pendaftaran</h3>
                <ul>
                    <li><b>Pendaftaran Online Gelombang 1:</b> 1 Oktober - 18 Desember 2025</li>
                    <li><b>Pendaftaran Online Gelombang 2:</b> 5 Januari - 18 Maret 2026</li>
                    <li><b>Pendaftaran Online Gelombang 3:</b> 10 April - 30 Mei 2026</li>
                    <li><b>Daftar Ulang & Tes:</b> 3 Juni 2026</li>
                    <li><b>Keberangkatan Santri Baru & Masa Ta'aruf:</b> 10 - 15 Juli 2026</li>
                </ul>
            </div>

            <div class="info-section">
                <h3>Persyaratan Pendaftaran</h3>
                <ol>
                    <li>Fotokopi Ijazah/SKL SD/MI yang dilegalisir</li>
                    <li>Fotokopi akta kelahiran yang dilegalisir</li>
                    <li>Fotokopi Kartu Keluarga (KK)</li>
                    <li>Pas foto terbaru ukuran 3x4 (4 lembar)</li>
                    <li>Surat keterangan sehat dari dokter/Puskesmas</li>
                    <li>Surat keterangan berkelakuan baik dari sekolah asal</li>
                    <li>Mengisi formulir pendaftaran online</li>
                    <li>Membayar biaya pendaftaran</li>
                </ol>
            </div>

             <div class="info-section">
                <h3>Prosedur Pendaftaran</h3>
                <ol>
                    <li>Akses website PSMB Pondok Pesantren Syekh Mahmud</li>
                    <li>Isi formulir pendaftaran dengan lengkap</li>
                    <li>Upload dokumen persyaratan yang dibutuhkan</li>
                    <li>Bayar biaya pendaftaran melalui transfer</li>
                    <li>Hadir pada jadwal tes seleksi</li>
                    <li>Tunggu pengumuman hasil seleksi</li>
                </ol>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <a href="daftar.php" class="button-primary">Daftar Online Sekarang</a>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Pondok Pesantren Syekh Mahmud. By Ari Ardiansyah</p>
    </footer>
</body>
</html>
