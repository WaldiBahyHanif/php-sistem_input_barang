<?php
include 'koneksi.php';

// Cek apakah tombol simpan ditekan
if (isset($_POST['simpan'])) {
    
    // Ambil data dari form
    $kode   = $_POST['kode_barang'];
    $nama   = $_POST['nama_barang'];
    $kat    = $_POST['kategori'];
    $jml    = $_POST['jumlah'];
    $harga  = $_POST['harga_satuan'];

    // Query Simpan
    $query = "INSERT INTO barang (kode_barang, nama_barang, kategori, jumlah, harga_satuan) 
              VALUES ('$kode', '$nama', '$kat', '$jml', '$harga')";

    // Eksekusi Query
    if (mysqli_query($conn, $query)) {
        // BERHASIL
        echo "<script>
                alert('Berhasil Simpan Data!');
                window.location = 'daftar_barang.php';
              </script>";
    } else {
        // GAGAL (Akan memunculkan pesan error spesifik)
        echo "<h1>GAGAL MENYIMPAN!</h1>";
        echo "<p>Pesan Error MySQL: " . mysqli_error($conn) . "</p>";
        echo "<a href='tambah_barang.php'>Kembali ke Form</a>";
    }

} else {
    // Jika akses file ini langsung tanpa lewat form
    echo "Akses dilarang.";
}
?>