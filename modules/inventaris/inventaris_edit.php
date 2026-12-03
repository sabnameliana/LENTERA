<?php
session_start();
include "../../config/koneksi.php";
include "../../config/fungsi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$query = mysqli_query($conn, "SELECT * FROM t_aset WHERE id_aset = $id");
$d = $query ? mysqli_fetch_assoc($query) : null;

if (!$d) {
    header("Location: inventaris.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Aset - Sanggar Lentera</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f4;
            color: #1c1917;
        }

        .form-card {
            max-width: 720px;
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 20px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            border-color: #d6d3d1;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #8B5A2B;
            box-shadow: 0 0 0 0.2rem rgba(139, 90, 43, 0.14);
        }

        .btn-modern {
            border-radius: 999px;
            font-weight: 500;
            transition: transform 0.15s ease;
        }

        .btn-modern:hover {
            transform: translateY(-1px);
        }
    </style>
</head>

<body class="py-4 px-3">

    <div class="form-card mx-auto p-4">
        <div class="border-bottom pb-3 mb-4">
            <h3 class="h5 fw-bold mb-1">Edit Data Aset</h3>
            <p class="text-muted small mb-0">Perbarui informasi inventaris sanggar di bawah ini.</p>
        </div>

        <form action="inventaris_aksi.php" method="POST">
            <input type="hidden" name="aksi" value="update">
            <input type="hidden" name="id_aset" value="<?php echo (int) $d['id_aset']; ?>">

            <h4 class="h6 fw-semibold text-secondary mb-3">Informasi Barang</h4>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Nama Aset / Barang</label>
                    <input type="text" name="nama_aset" class="form-control form-control-sm" value="<?php echo htmlspecialchars($d['nama_aset']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm" required>
                        <option value="Paket" <?php if ($d['kategori'] == 'Paket') echo 'selected'; ?>>Paket</option>
                        <option value="Satuan" <?php if ($d['kategori'] == 'Satuan') echo 'selected'; ?>>Satuan</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small">Jumlah Stok</label>
                    <input type="number" name="stok" class="form-control form-control-sm" value="<?php echo (int) $d['stok']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Harga Sewa (Rp)</label>
                    <input type="number" name="harga_sewa" class="form-control form-control-sm" value="<?php echo (int) $d['harga_sewa']; ?>" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="inventaris.php" class="btn btn-sm btn-secondary btn-modern px-4 py-2">BATAL</a>
                <button type="submit" class="btn btn-sm btn-success btn-modern px-4 py-2">SIMPAN PERUBAHAN</button>
            </div>
        </form>
    </div>

</body>

</html>