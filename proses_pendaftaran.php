<?php
include 'admin/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic validation and sanitation should be here in a real-world app
    $stmt = $conn->prepare("INSERT INTO pendaftar (
        nama_lengkap, jenis_kelamin, nisn, nik, tempat_lahir, tanggal_lahir, berkebutuhan_khusus,
        alamat_jalan, rt, rw, dusun, desa_kelurahan, kecamatan, kode_pos, no_telepon, asal_sekolah, pilihan_sekolah,
        nama_ayah, tempat_lahir_ayah, tanggal_lahir_ayah, pendidikan_ayah, pekerjaan_ayah, penghasilan_ayah,
        nama_ibu, tempat_lahir_ibu, tanggal_lahir_ibu, pendidikan_ibu, pekerjaan_ibu, penghasilan_ibu
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // All fields are treated as strings for simplicity. In a real app, dates should be handled carefully.
    $stmt->bind_param("sssssssssssssssssssssssssssss",
        $_POST['nama_lengkap'], $_POST['jenis_kelamin'], $_POST['nisn'], $_POST['nik'], $_POST['tempat_lahir'], $_POST['tanggal_lahir'], $_POST['berkebutuhan_khusus'],
        $_POST['alamat_jalan'], $_POST['rt'], $_POST['rw'], $_POST['dusun'], $_POST['desa_kelurahan'], $_POST['kecamatan'], $_POST['kode_pos'], $_POST['no_telepon'], $_POST['asal_sekolah'], $_POST['pilihan_sekolah'],
        $_POST['nama_ayah'], $_POST['tempat_lahir_ayah'], $_POST['tanggal_lahir_ayah'], $_POST['pendidikan_ayah'], $_POST['pekerjaan_ayah'], $_POST['penghasilan_ayah'],
        $_POST['nama_ibu'], $_POST['tempat_lahir_ibu'], $_POST['tanggal_lahir_ibu'], $_POST['pendidikan_ibu'], $_POST['pekerjaan_ibu'], $_POST['penghasilan_ibu']
    );

    if ($stmt->execute()) {
        // Redirect to a success page or show a success message
        echo "<h1>Pendaftaran Berhasil!</h1><p>Terima kasih, data Anda telah kami terima.</p><a href='index.php'>Kembali ke Beranda</a>";
    } else {
        // Provide a more descriptive error for debugging
        echo "Error: Gagal menyimpan data. " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
