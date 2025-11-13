<?php include 'admin/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pondok Pesantren Syekh Mahmud</title>
    <link rel="stylesheet" href="style.css">
    <!-- Placeholder for slider and icons CSS, will be defined in style.css -->
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo">Pesantren Syekh Mahmud</h1>
            <nav class="navbar">
                <a href="index.php" class="active">Beranda</a>
                <?php
                    $pages_result = $conn->query("SELECT slug, title FROM pages");
                    while($page = $pages_result->fetch_assoc()) {
                        echo '<a href="page.php?slug=' . $page['slug'] . '">' . htmlspecialchars($page['title']) . '</a>';
                    }
                ?>
                <a href="posts.php">Berita</a>
                <a href="psmb.php">PSMB</a>
            </nav>
        </div>
    </header>

    <main>
        <!-- 1. Image Slider Section -->
        <section class="slider">
            <!-- Simple placeholder, will be styled with CSS -->
            <div class="slide" style="background-image: url('https://via.placeholder.com/1200x400.png?text=Kegiatan+Pesantren');">
                <div class="slide-content">
                    <h2>Selamat Datang di Website Resmi</h2>
                    <p>Mencetak generasi Qur'ani yang berakhlak mulia dan berwawasan luas.</p>
                </div>
            </div>
        </section>

        <!-- 2. Features Section -->
        <section class="container features-section">
            <div class="feature-card">
                <div class="icon-placeholder">📚</div>
                <h3>KURIKULUM</h3>
                <p>Integrasi pendidikan diniyah dan formal dengan pendekatan tarbiyah islami untuk membentuk santri yang menguasai ilmu agama dan umum.</p>
            </div>
            <div class="feature-card">
                <div class="icon-placeholder">🎨</div>
                <h3>EKSTRAKULIKULER</h3>
                <p>Pengembangan minat, bakat, dan keterampilan melalui berbagai aktivitas di luar jam pelajaran untuk melengkapi pembentukan karakter holistik.</p>
            </div>
            <div class="feature-card">
                <div class="icon-placeholder">ℹ️</div>
                <h3>TENTANG KAMI</h3>
                <p>Perkenalan pondok pesantren, sejarah berdiri, visi misi, dan profil lengkap lembaga pendidikan Islam terpadu.</p>
            </div>
        </section>

        <!-- 3. Pimpinan Section -->
        <section class="container pimpinan-section">
            <h2 class="section-title">Pimpinan Pondok Pesantren</h2>
            <div class="pimpinan-grid">
                <div class="pimpinan-card">
                    <h4>Agus Samsi Munawar S.Hi.,M.Ap.</h4>
                    <p>Pengasuh Pondok Pesantren</p>
                    <a href="#">Read More</a>
                </div>
                <div class="pimpinan-card">
                    <h4>Ustad Mahmud Dimyati</h4>
                    <p>Ketua Yayasan</p>
                    <a href="#">Read More</a>
                </div>
                <div class="pimpinan-card">
                    <h4>H. Ujang Muhamah Alwi</h4>
                    <p>Penasehat Pondok Pesantren</p>
                    <a href="#">Read More</a>
                </div>
            </div>
        </section>

        <!-- 4. PSMB Section -->
        <section class="psmb-section">
            <div class="container">
                <h2>Penerimaan Santri Murid Baru (PSMB) 2026</h2>
                <p>Pendaftaran telah dibuka! Segera daftarkan diri Anda dan jadilah bagian dari keluarga besar kami.</p>
                <p>Informasi lebih lanjut: <b>081211807407</b> | <b>ponpessyekhmahmudsubang@gmail.com</b></p>
                <a href="psmb.php" class="button-primary">Lihat Detail PSMB</a>
            </div>
        </section>

        <!-- 5. Latest Posts Section (Existing) -->
        <section class="container latest-posts">
            <h2 class="section-title">Berita Terbaru</h2>
            <div class="posts-grid">
                <?php
                    $posts_result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 3");
                    while($post = $posts_result->fetch_assoc()) {
                        echo '<article class="post-card">';
                        echo '<img src="' . htmlspecialchars($post['cover_image_url']) . '" alt="' . htmlspecialchars($post['title']) . '" class="post-card-img">';
                        echo '<div class="post-card-content">';
                        echo '<h4><a href="post.php?id=' . $post['id'] . '">' . htmlspecialchars($post['title']) . '</a></h4>';
                        echo '<p>' . htmlspecialchars(substr($post['content'], 0, 100)) . '...</p>';
                        echo '<a href="post.php?id=' . $post['id'] . '" class="read-more">Baca Selengkapnya</a>';
                        echo '</div>';
                        echo '</article>';
                    }
                ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Pondok Pesantren Syekh Mahmud. By Ari Ardiansyah</p>
        <p>Kp. Werasari RT 33 RW 11 Kel. Dangdeur Kab. Subang | Telp: 081211807407 | Email: ponpessyekhmahmudsubang@gmail.com</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
