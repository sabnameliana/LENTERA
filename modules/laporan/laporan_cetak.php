<?php
session_start();
require_once "../../config/koneksi.php";
require_once "../../config/fungsi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$jenis_laporan = isset($_GET['jenis_laporan']) ? $_GET['jenis_laporan'] : 'siswa';

$where = "WHERE 1=1";
$info_periode = "Semua Periode";

if ($jenis_laporan == 'siswa') {
    if (isset($_GET['bulan']) && $_GET['bulan'] != "") {
        $bulan = mysqli_real_escape_string($conn, $_GET['bulan']);
        $where .= " AND p.bulan = '$bulan'";
        $info_periode = $bulan . " " . date('Y');
    }

    if (isset($_GET['from']) && $_GET['from'] != "" && isset($_GET['to']) && $_GET['to'] != "") {
        $from = mysqli_real_escape_string($conn, $_GET['from']);
        $to = mysqli_real_escape_string($conn, $_GET['to']);
        $where .= " AND p.tgl_bayar BETWEEN '$from' AND '$to'";
        $info_periode = date('d/m/Y', strtotime($from)) . " s/d " . date('d/m/Y', strtotime($to));
    }

    if (isset($_GET['search_nama']) && $_GET['search_nama'] != "") {
        $search_nama = mysqli_real_escape_string($conn, $_GET['search_nama']);
        $where .= " AND s.nama_siswa LIKE '%$search_nama%'";
    }
} else {
    if (isset($_GET['from']) && $_GET['from'] != "" && isset($_GET['to']) && $_GET['to'] != "") {
        $from = mysqli_real_escape_string($conn, $_GET['from']);
        $to = mysqli_real_escape_string($conn, $_GET['to']);
        $where .= " AND tgl_sewa BETWEEN '$from' AND '$to'";
        $info_periode = date('d/m/Y', strtotime($from)) . " s/d " . date('d/m/Y', strtotime($to));
    }

    if (isset($_GET['search_nama']) && $_GET['search_nama'] != "") {
        $search_nama = mysqli_real_escape_string($conn, $_GET['search_nama']);
        $where .= " AND nama_penyewa LIKE '%$search_nama%'";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - <?php echo $jenis_laporan == 'siswa' ? 'Pembayaran Siswa' : 'Keuangan Sewa'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f4;
            color: #1c1917;
        }

        .nota-box {
            max-width: 800px;
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 20px;
        }

        .header-nota {
            border-bottom: 2px solid #8B5A2B;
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

    <div class="no-print text-center mb-4 d-flex justify-content-center gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-success rounded-pill px-4 py-2">
            <i class="fa-solid fa-print me-1"></i> CETAK
        </button>
        <a href="laporan.php?jenis_laporan=<?php echo $jenis_laporan; ?>" class="btn btn-sm btn-secondary rounded-pill px-4 py-2">Kembali</a>
    </div>

    <div class="nota-box mx-auto p-4 p-sm-5">
        <div class="header-nota text-center pb-3 mb-4">
            <h2 class="h4 fw-bold mb-1" style="color: #8B5A2B;">SANGGAR LENTERA</h2>
            <p class="text-muted small mb-1">Desa Kertosari, Kec. Singorojo, Kab. Kendal</p>
            <p class="fw-bold mb-0 text-uppercase small">LAPORAN <?php echo $jenis_laporan == 'siswa' ? 'PEMBAYARAN SISWA' : 'KEUANGAN SEWA'; ?></p>
        </div>

        <div class="row g-2 small mb-4">
            <div class="col-6">
                <strong>Dicetak Oleh:</strong> <?php echo htmlspecialchars($_SESSION['nama_admin'] ?? 'Admin'); ?>
            </div>
            <div class="col-6 text-end">
                <strong>Periode Laporan:</strong> <?php echo htmlspecialchars($info_periode); ?>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle small mb-4">
                <?php if ($jenis_laporan == 'siswa') : ?>
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Bayar</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Bulan</th>
                            <th class="text-end">Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $total_terbayar = 0;
                        $total_belum = 0;

                        $query = mysqli_query($conn, "SELECT p.*, s.nama_siswa, k.nama_kelas 
                                                        FROM t_pembayaran_siswa p 
                                                        JOIN t_siswa s ON p.id_siswa = s.id_siswa 
                                                        JOIN t_kelas k ON s.id_kelas = k.id_kelas 
                                                        $where 
                                                        ORDER BY p.tgl_bayar DESC");

                        if ($query && mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                if (strtolower($row['status']) == 'lunas') {
                                    $total_terbayar += (int) $row['jumlah'];
                                } else {
                                    $total_belum += (int) $row['jumlah'];
                                }
                        ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tgl_bayar'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                                    <td><?php echo htmlspecialchars($row['bulan']); ?></td>
                                    <td class="text-end">Rp <?php echo number_format((int) $row['jumlah'], 0, ',', '.'); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center text-muted py-3'>Data tidak ditemukan untuk periode ini.</td></tr>";
                        }
                        ?>
                    </tbody>
                <?php else : ?>
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tgl Sewa</th>
                            <th>Tgl Kembali</th>
                            <th>Nama Penyewa</th>
                            <th>No. HP</th>
                            <th class="text-end">Total Bayar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $total_terbayar = 0;
                        $total_belum = 0;

                        $query_sewa = mysqli_query($conn, "SELECT * FROM t_sewa $where ORDER BY tgl_sewa DESC");

                        if ($query_sewa && mysqli_num_rows($query_sewa) > 0) {
                            while ($row = mysqli_fetch_assoc($query_sewa)) {
                                if ($row['status'] == 'Kembali' || $row['status'] == 'Lunas') {
                                    $total_terbayar += (int) $row['total_bayar'];
                                } else {
                                    $total_belum += (int) $row['total_bayar'];
                                }
                        ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tgl_sewa'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_penyewa']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nomor_hp']); ?></td>
                                    <td class="text-end">Rp <?php echo number_format((int) $row['total_bayar'], 0, ',', '.'); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center text-muted py-3'>Data tidak ditemukan untuk periode ini.</td></tr>";
                        }
                        ?>
                    </tbody>
                <?php endif; ?>
            </table>
        </div>

        <div class="p-3 rounded-4 bg-light border small">
            <div class="d-flex justify-content-between text-success fw-semibold mb-1">
                <span>Total Terbayar/Selesai:</span>
                <span>Rp <?php echo number_format($total_terbayar, 0, ',', '.'); ?></span>
            </div>
            <div class="d-flex justify-content-between text-danger fw-semibold mb-2">
                <span>Total Belum/Tertunggak:</span>
                <span>Rp <?php echo number_format($total_belum, 0, ',', '.'); ?></span>
            </div>
            <div class="d-flex justify-content-between fw-bold pt-2 border-top fs-6 text-dark">
                <span>GRAND TOTAL:</span>
                <span>Rp <?php echo number_format($total_terbayar + $total_belum, 0, ',', '.'); ?></span>
            </div>
        </div>
    </div>

</body>

</html>