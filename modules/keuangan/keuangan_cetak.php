<?php
session_start();
include "../../config/koneksi.php";
include "../../config/fungsi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query_bayar = mysqli_query($conn, "SELECT t_pembayaran_siswa.*, t_siswa.nama_siswa 
                                    FROM t_pembayaran_siswa 
                                    JOIN t_siswa ON t_pembayaran_siswa.id_siswa = t_siswa.id_siswa 
                                    WHERE t_pembayaran_siswa.id_bayar = $id");
$data = $query_bayar ? mysqli_fetch_assoc($query_bayar) : null;

if (!$data) {
    echo "Data pembayaran tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran #<?php echo str_pad($id, 3, '0', STR_PAD_LEFT); ?></title>
    <link href="[https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap)" rel="stylesheet">
    <link rel="stylesheet" href="[https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css](https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css)">
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f4;
            color: #1c1917;
        }

        .nota-box {
            max-width: 620px;
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 20px;
            position: relative;
        }

        .header-nota {
            border-bottom: 2px solid #8B5A2B;
        }

        .stempel-lunas {
            position: absolute;
            border: 3px double #198754;
            color: #198754;
            font-weight: bold;
            padding: 5px 15px;
            transform: rotate(-15deg);
            right: 60px;
            bottom: 110px;
            font-size: 20px;
            opacity: 0.75;
            letter-spacing: 2px;
        }

        @media print {
            body {
                background: #ffffff !important;
            }

            .no-print {
                display: none !important;
            }

            .nota-box {
                border: none !important;
                box-shadow: none !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>

<body class="py-4 px-3">

    <div class="no-print text-center mb-3 d-flex justify-content-center gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-success rounded-pill px-4 py-2">
            <i class="fa-solid fa-print me-1"></i> Klik untuk Cetak Kwitansi
        </button>
        <a href="keuangan.php" class="btn btn-sm btn-secondary rounded-pill px-4 py-2">Kembali</a>
    </div>

    <div class="nota-box mx-auto p-4 p-sm-5">
        <div class="header-nota text-center pb-3 mb-4">
            <h2 class="h4 fw-bold mb-1" style="color: #8B5A2B;">SANGGAR LENTERA</h2>
            <p class="text-muted small mb-0">Kertosari, Singorojo, Kendal</p>
        </div>

        <div class="row g-2 small mb-4">
            <div class="col-6">
                <strong>Nama Siswa:</strong> <?php echo htmlspecialchars($data['nama_siswa']); ?><br>
                <strong>Bulan Iuran:</strong> <?php echo htmlspecialchars($data['bulan']); ?>
            </div>
            <div class="col-6 text-end">
                <strong>No. Kwitansi:</strong> #<?php echo str_pad($id, 3, '0', STR_PAD_LEFT); ?><br>
                <strong>Tgl Bayar:</strong> <?php echo date('d/m/Y', strtotime($data['tgl_bayar'])); ?>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle small mb-3">
                <thead class="table-light">
                    <tr>
                        <th>Keterangan</th>
                        <th class="text-end">Jumlah Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pembayaran Iuran Siswa - Bulan <?php echo htmlspecialchars($data['bulan']); ?></td>
                        <td class="text-end">Rp <?php echo number_format((int) $data['jumlah'], 0, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-end fs-5 fw-bold pt-2 border-top mb-4">
            TOTAL: Rp <?php echo number_format((int) $data['jumlah'], 0, ',', '.'); ?>
        </div>

        <?php if (strtolower($data['status']) == 'lunas') : ?>
            <div class="stempel-lunas">LUNAS</div>
        <?php endif; ?>

        <div class="text-center small text-muted pt-3 border-top">
            <p class="mb-1">Terima kasih atas dukungannya dalam melestarikan seni budaya.</p>
            <p class="mb-0"><em>Kwitansi ini adalah bukti pembayaran yang sah di Sanggar Lentera.</em></p>
        </div>
    </div>

</body>
</html>