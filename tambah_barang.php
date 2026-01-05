<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.2rem rgba(13,110,253, 0.15); }
    </style>
</head>
<body class="py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="mb-4 fw-bold text-center">Input Barang Baru</h4>
                        
                        <form action="proses_tambah.php" method="POST">
                            
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Kode Barang</label>
                                <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: A001" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" placeholder="Nama produk..." required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="ATK">Alat Tulis Kantor</option>
                                    <option value="Makanan">Makanan & Minuman</option>
                                    <option value="Perabot">Perabot</option>
                                </select>
                            </div>

                            <div class="row mb-4">
                                <div class="col-6">
                                    <label class="form-label text-muted small fw-bold">Jumlah</label>
                                    <input type="number" name="jumlah" class="form-control" min="1" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-muted small fw-bold">Harga (Rp)</label>
                                    <input type="number" name="harga_satuan" class="form-control" min="0" required>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="simpan" class="btn btn-primary py-2 fw-bold">Simpan Data</button>
                                <a href="daftar_barang.php" class="btn btn-outline-secondary py-2">Batal</a>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>