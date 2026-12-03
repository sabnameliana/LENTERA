<?php
session_start();
require_once "config/koneksi.php";
require_once "config/fungsi.php";

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$base_url = $protocol . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php?pesan=belum_login");
    exit();
}

if (isset($_SESSION['role']) && $_SESSION['role'] == "guru") {
    header("Location: index_guru.php");
    exit();
}

$query_siswa = mysqli_query($conn, "SELECT * FROM t_siswa");
$total_siswa = $query_siswa ? mysqli_num_rows($query_siswa) : 0;

$query_pelatih = mysqli_query($conn, "SELECT * FROM t_pelatih");
$total_pelatih = $query_pelatih ? mysqli_num_rows($query_pelatih) : 0;

$query_sewa = mysqli_query($conn, "SELECT * FROM t_sewa WHERE status = 'Belum Kembali'");
$total_sewa = $query_sewa ? mysqli_num_rows($query_sewa) : 0;

$q_pemasukan_siswa = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM t_pembayaran_siswa");
$row_siswa = $q_pemasukan_siswa ? mysqli_fetch_assoc($q_pemasukan_siswa) : ['total' => 0];

$q_pemasukan_sewa = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM t_sewa");
$row_sewa = $q_pemasukan_sewa ? mysqli_fetch_assoc($q_pemasukan_sewa) : ['total' => 0];

$total_duit = ($row_siswa['total'] ?? 0) + ($row_sewa['total'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sanggar Lentera</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f4;
            color: #1c1917;
        }

        .sidebar {
            width: 244px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e7e5e4;
        }

        .sidebar .nav-link {
            color: #57534e;
            font-size: 0.9rem;
            padding: 9px 13px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.18s ease;
        }

        .sidebar .nav-link:hover {
            background: #f5f5f4;
            color: #1c1917;
        }

        .sidebar .nav-link.active {
            background: #8B5A2B;
            color: #ffffff;
            font-weight: 500;
        }

        .sidebar .nav-link.sub {
            padding-left: 36px;
            font-size: 0.86rem;
        }

        .box {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            padding: 18px 20px;
        }

        .stat-title {
            font-size: 0.84rem;
            color: #57534e;
            margin-bottom: 6px;
        }

        .stat-num {
            font-size: 1.65rem;
            font-weight: 700;
            color: #1c1917;
        }

        .btn-modern {
            border-radius: 12px;
            font-weight: 500;
            transition: transform 0.15s ease;
        }

        .btn-modern:hover {
            transform: translateY(-1px);
        }

        .btn-pill-modern {
            border-radius: 999px;
            font-weight: 500;
            padding-left: 14px;
            padding-right: 14px;
            transition: transform 0.15s ease;
        }

        .btn-pill-modern:hover {
            transform: translateY(-1px);
        }

        .table thead th {
            font-size: 0.8rem;
            font-weight: 600;
            color: #57534e;
            background-color: #fafaf9;
        }

        .table tbody td {
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <aside class="sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
            <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom">
                <img src="assets/img/tari_logo.png" alt="Logo" width="36" height="36" style="object-fit: contain;">
                <span class="fw-bold fs-6">Sanggar Tari</span>
            </div>

            <nav class="nav flex-column gap-1">
                <a href="<?php echo $base_url; ?>dashboard_admin.php" class="nav-link active">
                    <i class="fa-solid fa-house fa-fw"></i> Dashboard
                </a>

                <div class="nav-link text-muted" style="cursor: default;">
                    <i class="fa-solid fa-database fa-fw"></i> Master Data
                    <i class="fa-solid fa-chevron-down ms-auto" style="font-size: 0.7rem;"></i>
                </div>

                <a href="<?php echo $base_url; ?>modules/siswa/siswa.php" class="nav-link sub">
                    <i class="fa-solid fa-user-group fa-fw"></i> Siswa
                </a>

                <a href="<?php echo $base_url; ?>modules/jadwal/jadwal.php" class="nav-link sub">
                    <i class="fa-solid fa-calendar-days fa-fw"></i> Jadwal
                </a>

                <a href="<?php echo $base_url; ?>modules/inventaris/inventaris.php" class="nav-link">
                    <i class="fa-solid fa-box fa-fw"></i> Inventaris
                </a>

                <a href="<?php echo $base_url; ?>modules/sewa/sewa.php" class="nav-link">
                    <i class="fa-solid fa-cart-shopping fa-fw"></i> Sewa
                </a>

                <a href="<?php echo $base_url; ?>modules/keuangan/keuangan.php" class="nav-link">
                    <i class="fa-solid fa-money-bill fa-fw"></i> Keuangan
                </a>

                <a href="<?php echo $base_url; ?>modules/laporan/laporan.php" class="nav-link">
                    <i class="fa-solid fa-file-lines fa-fw"></i> Laporan
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top">
                <a href="<?php echo $base_url; ?>index.php" class="nav-link text-secondary">
                    <i class="fa-solid fa-globe fa-fw"></i> Lihat Web Publik
                </a>
            </div>
        </aside>

        <!-- Sidebar Mobile -->
        <div class="offcanvas offcanvas-start rounded-end-4" tabindex="-1" id="menuMobile" style="width: 244px;">
            <div class="offcanvas-header border-bottom">
                <span class="fw-bold">Sanggar Tari</span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3 sidebar border-0">
                <nav class="nav flex-column gap-1">
                    <a href="<?php echo $base_url; ?>dashboard_admin.php" class="nav-link active">
                        <i class="fa-solid fa-house fa-fw"></i> Dashboard
                    </a>
                    <div class="nav-link text-muted">
                        <i class="fa-solid fa-database fa-fw"></i> Master Data
                    </div>
                    <a href="<?php echo $base_url; ?>modules/siswa/siswa.php" class="nav-link sub">
                        <i class="fa-solid fa-user-group fa-fw"></i> Siswa
                    </a>
                    <a href="<?php echo $base_url; ?>modules/jadwal/jadwal.php" class="nav-link sub">
                        <i class="fa-solid fa-calendar-days fa-fw"></i> Jadwal
                    </a>
                    <a href="<?php echo $base_url; ?>modules/inventaris/inventaris.php" class="nav-link">
                        <i class="fa-solid fa-box fa-fw"></i> Inventaris
                    </a>
                    <a href="<?php echo $base_url; ?>modules/sewa/sewa.php" class="nav-link">
                        <i class="fa-solid fa-cart-shopping fa-fw"></i> Sewa
                    </a>
                    <a href="<?php echo $base_url; ?>modules/keuangan/keuangan.php" class="nav-link">
                        <i class="fa-solid fa-money-bill fa-fw"></i> Keuangan
                    </a>
                    <a href="<?php echo $base_url; ?>modules/laporan/laporan.php" class="nav-link">
                        <i class="fa-solid fa-file-lines fa-fw"></i> Laporan
                    </a>
                </nav>

                <div class="mt-auto pt-3 border-top">
                    <a href="<?php echo $base_url; ?>index.php" class="nav-link text-secondary">
                        <i class="fa-solid fa-globe fa-fw"></i> Lihat Web Publik
                    </a>
                </div>
            </div>
        </div>

        <!-- Konten Utama -->
        <main class="flex-grow-1 p-3 p-md-4">
            <div class="box py-2 px-3 mb-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-light border btn-modern d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <span>Halo, <strong><?php echo htmlspecialchars($_SESSION['nama_admin']); ?> !</strong></span>
                </div>
                <a href="logout.php" class="btn btn-sm btn-outline-danger btn-modern" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            </div>

            <h2 class="h5 fw-bold mb-3">Ringkasan Cepat</h2>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="box">
                        <div class="stat-title">Total Siswa</div>
                        <div class="stat-num"><?php echo $total_siswa; ?></div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="box">
                        <div class="stat-title">Total Pelatih</div>
                        <div class="stat-num"><?php echo $total_pelatih; ?></div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="box">
                        <div class="stat-title">Penyewaan Aktif</div>
                        <div class="stat-num"><?php echo $total_sewa; ?></div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h2 class="h5 fw-bold mb-0">Aktivitas Hari Ini &amp; Shortcut</h2>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo $base_url; ?>modules/siswa/siswa_tambah.php" class="btn btn-sm btn-success btn-pill-modern py-1">
                        <i class="fa-solid fa-plus me-1"></i> Siswa
                    </a>
                    <a href="<?php echo $base_url; ?>modules/sewa/sewa_tambah.php" class="btn btn-sm btn-success btn-pill-modern py-1">
                        <i class="fa-solid fa-plus me-1"></i> Sewa
                    </a>
                </div>
            </div>
            <hr class="mt-1 mb-3">

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="box h-100">
                        <h3 class="h6 fw-semibold mb-3">Jadwal Latihan Hari Ini</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Jam</th>
                                        <th>Kelas</th>
                                        <th>Pelatih</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql_jadwal = mysqli_query($conn, "SELECT t_jadwal.*, t_kelas.nama_kelas, t_pelatih.nama_pelatih 
                                                     FROM t_jadwal 
                                                     JOIN t_kelas ON t_jadwal.id_kelas = t_kelas.id_kelas
                                                     JOIN t_pelatih ON t_jadwal.id_pelatih = t_pelatih.id_pelatih");
                                    if ($sql_jadwal && mysqli_num_rows($sql_jadwal) > 0) {
                                        while ($d = mysqli_fetch_array($sql_jadwal)) {
                                    ?>
                                            <tr>
                                                <td><?php echo date('H:i', strtotime($d['jam'])); ?></td>
                                                <td><?php echo htmlspecialchars($d['nama_kelas']); ?></td>
                                                <td><?php echo htmlspecialchars($d['nama_pelatih']); ?></td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center text-muted py-3'>Belum ada jadwal latihan.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="box mb-3">
                        <h3 class="h6 fw-semibold mb-3">Penyewaan Belum Kembali</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Penyewa</th>
                                        <th>Aset</th>
                                        <th>Kembali</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql_sewa = mysqli_query($conn, "SELECT t_sewa.nama_penyewa, t_sewa.tgl_kembali, t_aset.nama_aset 
                                    FROM t_sewa 
                                    JOIN t_detail_sewa ON t_sewa.id_sewa = t_detail_sewa.id_sewa
                                    JOIN t_aset ON t_detail_sewa.id_aset = t_aset.id_aset
                                    WHERE t_sewa.status = 'Belum Kembali' 
                                    ORDER BY t_sewa.tgl_kembali ASC 
                                    LIMIT 5");

                                    if ($sql_sewa && mysqli_num_rows($sql_sewa) > 0) {
                                        while ($s = mysqli_fetch_array($sql_sewa)) {
                                    ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($s['nama_penyewa']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($s['nama_aset']); ?></td>
                                                <td>
                                                    <span class="text-danger fw-semibold">
                                                        <?php echo tgl_indo($s['tgl_kembali']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center py-3'>✅ Semua aset sudah kembali</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="box">
                        <h3 class="h6 fw-semibold mb-1">Pemasukan Bulan Ini</h3>
                        <div class="fs-4 fw-bold mt-2">
                            <?php echo formatRupiah($total_duit); ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>