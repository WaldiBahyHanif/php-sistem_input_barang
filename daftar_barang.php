<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; } /* Abu-abu muda biar tidak silau */
        .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); } /* Bayangan halus */
        .table th { background-color: #e9ecef; } /* Header tabel abu-abu soft */
    </style>
</head>
<body class="py-5">

    <div class="container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark">📦 Sistem Inventori</h3>
            <a href="tambah_barang.php" class="btn btn-primary">
                + Tambah Barang
            </a>
        </div>

        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga Satuan</th>
                            <th class="text-end">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $grand_total = 0;
                        $query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
                        
                        // Jika data kosong
                        if (mysqli_num_rows($query) == 0) {
                            echo "<tr><td colspan='7' class='text-center py-4 text-muted'>Belum ada data barang.</td></tr>";
                        }

                        while ($row = mysqli_fetch_array($query)) {
                            $subtotal = $row['jumlah'] * $row['harga_satuan'];
                            $grand_total += $subtotal;
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><span class="badge bg-light text-dark border"><?php echo $row['kode_barang']; ?></span></td>
                                <td class="fw-bold"><?php echo $row['nama_barang']; ?></td>
                                <td><?php echo $row['kategori']; ?></td>
                                <td>
                                    <?php 
                                    // Warna merah jika stok tipis
                                    if($row['jumlah'] < 5) {
                                        echo "<span class='text-danger fw-bold'>" . $row['jumlah'] . "</span>";
                                    } else {
                                        echo $row['jumlah'];
                                    }
                                    ?>
                                </td>
                                <td>Rp <?php echo number_format($row['harga_satuan']); ?></td>
                                <td class="text-end text-success fw-bold">Rp <?php echo number_format($subtotal); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="6" class="text-end fw-bold">TOTAL ASET GUDANG :</td>
                            <td class="text-end fw-bold text-primary fs-5">Rp <?php echo number_format($grand_total); ?></td>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </div>
        
        <p class="text-center text-muted mt-3 small">Tugas CPMK 4 - Sistem Inventori</p>

    </div>

</body>
</html>