<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query_bayar = mysqli_query($conn, "SELECT t_pembayaran_siswa.*, t_siswa.nama_siswa 
                                    FROM t_pembayaran_siswa 
                                    JOIN t_siswa ON t_pembayaran_siswa.id_siswa = t_siswa.id_siswa 
                                    WHERE t_pembayaran_siswa.id_bayar = $id");
$data = $query_bayar ? mysqli_fetch_assoc($query_bayar) : null;

if (!$data) {
    header("Location: keuangan.php");
    exit();
}

$siswa_result = mysqli_query($conn, "SELECT * FROM t_siswa");
$list_siswa = [];
while($row = mysqli_fetch_assoc($siswa_result)) {
    $list_siswa[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pembayaran Siswa #<?php echo str_pad($id, 3, '0', STR_PAD_LEFT); ?></title>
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
            <h3 class="h5 fw-bold mb-1">Edit Pembayaran Siswa #<?php echo str_pad($id, 3, '0', STR_PAD_LEFT); ?></h3>
            <p class="text-muted small mb-0">Perbarui informasi pembayaran iuran di bawah ini.</p>
        </div>

        <form action="keuangan_aksi.php" method="POST">
            <input type="hidden" name="aksi" value="update">
            <input type="hidden" name="id_bayar" value="<?php echo $id; ?>">
            
            <h4 class="h6 fw-semibold text-secondary mb-3">Informasi Pembayaran</h4>
            
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Nama Siswa</label>
                    <select name="id_siswa" class="form-select form-select-sm" required>
                        <?php foreach($list_siswa as $s) { ?>
                            <option value="<?php echo (int) $s['id_siswa']; ?>" <?php echo ($s['id_siswa'] == $data['id_siswa']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s['nama_siswa']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Tanggal Bayar</label>
                    <input type="date" name="tgl_bayar" class="form-control form-control-sm" value="<?php echo htmlspecialchars($data['tgl_bayar']); ?>" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Bulan</label>
                    <input type="text" name="bulan" class="form-control form-control-sm" value="<?php echo htmlspecialchars($data['bulan']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm" required>
                        <option value="Lunas" <?php echo ($data['status'] == 'Lunas') ? 'selected' : ''; ?>>Lunas</option>
                        <option value="Belum Lunas" <?php echo ($data['status'] == 'Belum Lunas') ? 'selected' : ''; ?>>Belum Lunas</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small">Total Pembayaran</label>
                    <input type="number" name="jumlah" class="form-control form-control-sm" value="<?php echo (int) $data['jumlah']; ?>" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="keuangan.php" class="btn btn-sm btn-secondary btn-modern px-4 py-2">BATAL</a>
                <button type="submit" class="btn btn-sm btn-success btn-modern px-4 py-2">SIMPAN</button>
            </div>
        </form>
    </div>

</body>