<?php
// Mengaktifkan laporan error agar muncul di layar
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Coba hubungkan ke database
    $conn = mysqli_connect("localhost", "root", "", "db_inventori");
    
    echo "<h1>✅ HORE! Koneksi Berhasil!</h1>";
    echo "<p>Laragon dan Database 'db_inventori' sudah terhubung.</p>";
    
    // Cek apakah tabel barang ada
    $result = mysqli_query($conn, "SHOW TABLES LIKE 'barang'");
    if(mysqli_num_rows($result) > 0){
        echo "<p>✅ Tabel 'barang' juga SUDAH ADA. Aman.</p>";
        echo "<a href='daftar_barang.php'>Klik disini untuk masuk ke aplikasi</a>";
    } else {
        echo "<p>❌ Tapi... Tabel 'barang' BELUM ADA di database ini.</p>";
    }

} catch (Exception $e) {
    echo "<h1>❌ KONEKSI GAGAL</h1>";
    echo "<p>Pesan Error dari Laragon:</p>";
    echo "<h3 style='color:red;'>" . $e->getMessage() . "</h3>";
    
    if (str_contains($e->getMessage(), "Unknown database")) {
        echo "<p><strong>Solusi:</strong> Anda belum membuat database 'db_inventori' di HeidiSQL/phpMyAdmin.</p>";
    }
    if (str_contains($e->getMessage(), "Access denied")) {
        echo "<p><strong>Solusi:</strong> Password di kodingan salah. Coba kosongkan password atau cek user Laragon Anda.</p>";
    }
}
?>