<?php
session_start();
require_once "../../config/koneksi.php";
require_once "../../config/fungsi.php";

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$base_url = $protocol . $_SERVER['HTTP_HOST'] . str_replace('/modules/laporan', '', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\')) . '/';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$jenis_laporan = isset($_GET['jenis_laporan']) ? $_GET['jenis_laporan'] : 'siswa';

$where = "WHERE 1=1";

if (isset($_GET['bulan']) && $_GET['bulan'] != "") {
    $bulan = mysqli_real_escape_string($conn, $_GET['bulan']);
    $where .= " AND p.bulan = '$bulan'";
}

if (isset($_GET['from']) && $_GET['from'] != "" && isset($_GET['to']) && $_GET['to'] != "") {
    $from = mysqli_real_escape_string($conn, $_GET['from']);
    $to = mysqli_real_escape_string($conn, $_GET['to']);
    if ($jenis_laporan == 'siswa') {
        $where .= " AND p.tgl_bayar BETWEEN '$from' AND '$to'";
    } else {
        $where .= " AND p.tgl_sewa BETWEEN '$from' AND '$to'";
    }
}

if (isset($_GET['search_nama']) && $_GET['search_nama'] != "" && $jenis_laporan == 'siswa') {
    $search_nama = mysqli_real_escape_string($conn, $_GET['search_nama']);
    $where .= " AND s.nama_siswa LIKE '%$search_nama%'";
}

$where_sewa = "WHERE 1=1";
if ($jenis_laporan == 'sewa') {
    if (isset($_GET['search_nama']) && $_GET['search_nama'] != "") {
        $search_nama_sewa = mysqli_real_escape_string($conn, $_GET['search_nama']);
        $where_sewa .= " AND nama_penyewa LIKE '%$search_nama_sewa%'";
    }
    if (isset($_GET['from']) && $_GET['from'] != "" && isset($_GET['to']) && $_GET['to'] != "") {
        $from_sewa = mysqli_real_escape_string($conn, $_GET['from']);
        $to_sewa = mysqli_real_escape_string($conn, $_GET['to']);
        $where_sewa .= " AND tgl_sewa BETWEEN '$from_sewa' AND '$to_sewa'";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Sanggar Lentera</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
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
            padding-left: 16px;
            padding-right: 16px;
            transition: transform 0.15s ease;
        }

        .btn-pill-modern:hover {
            transform: translateY(-1px);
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

        .nav-tabs .nav-link {
            border-radius: 12px 12px 0 0;
            color: #57534e;
            font-weight: 500;
            background: #e7e5e4;
            border: none;
        }

        .nav-tabs .nav-link.active {
            background: #ffffff;
            color: #8B5A2B;
            font-weight: 600;
            border-top: 3px solid #8B5A2B;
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
        <aside class="sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
            <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom">
                <img src="../../assets/img/tari_logo.png" alt="Logo" width="36" height="36" style="object-fit: contain;">
                <span class="fw-bold fs-6">Sanggar Tari</span>
            </div>

            <nav class="nav flex-column gap-1">
                <a href="<?php echo $base_url; ?>dashboard_admin.php" class="nav-link">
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

                <a href="<?php echo $base_url; ?>modules/laporan/laporan.php" class="nav-link active">
                    <i class="fa-solid fa-file-lines fa-fw"></i> Laporan
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top">
                <a href="<?php echo $base_url; ?>index.php" class="nav-link text-secondary">
                    <i class="fa-solid fa-globe fa-fw"></i> Lihat Web Publik
                </a>
            </div>
        </aside>

        <div class="offcanvas offcanvas-start rounded-end-4" tabindex="-1" id="menuMobile" style="width: 244px;">
            <div class="offcanvas-header border-bottom">
                <span class="fw-bold">Sanggar Tari</span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3 sidebar border-0">
                <nav class="nav flex-column gap-1">
                    <a href="<?php echo $base_url; ?>dashboard_admin.php" class="nav-link">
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
                    <a href="<?php echo $base_url; ?>modules/laporan/laporan.php" class="nav-link active">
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

        <main class="flex-grow-1 p-3 p-md-4">
            <div class="box py-2 px-3 mb-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-light border btn-modern d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <span>Halo, <strong><?php echo htmlspecialchars($_SESSION['nama_admin'] ?? 'Admin'); ?> !</strong></span>
                </div>
                <a href="../../logout.php" class="btn btn-sm btn-outline-danger btn-modern" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Modul Laporan Keuangan</h2>
                <a href="laporan_cetak.php?jenis_laporan=<?php echo $jenis_laporan; ?>&search_nama=<?php echo isset($_GET['search_nama']) ? urlencode($_GET['search_nama']) : ''; ?>&bulan=<?php echo isset($_GET['bulan']) ? urlencode($_GET['bulan']) : ''; ?>&from=<?php echo isset($_GET['from']) ? urlencode($_GET['from']) : ''; ?>&to=<?php echo isset($_GET['to']) ? urlencode($_GET['to']) : ''; ?>"
                   target="_blank" class="btn btn-sm btn-success btn-pill-modern py-2">
                    <i class="fa-solid fa-print me-1"></i> CETAK LAPORAN
                </a>
            </div>

            <ul class="nav nav-tabs gap-1 mb-0 border-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo $jenis_laporan == 'siswa' ? 'active' : ''; ?>" href="laporan.php?jenis_laporan=siswa">
                        <i class="fa-solid fa-user-graduate me-1"></i> Pembayaran Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $jenis_laporan == 'sewa' ? 'active' : ''; ?>" href="laporan.php?jenis_laporan=sewa">
                        <i class="fa-solid fa-receipt me-1"></i> Penyewaan Aset / Kostum
                    </a>
                </li>
            </ul>

            <div class="box rounded-top-0 mb-4">
                <form method="GET" action="" class="row g-2 align-items-center pb-3 mb-3 border-bottom">
                    <input type="hidden" name="jenis_laporan" value="<?php echo $jenis_laporan; ?>">

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Cari Nama</label>
                        <input type="text" name="search_nama" class="form-control form-control-sm" placeholder="<?php echo $jenis_laporan == 'siswa' ? 'Cari nama siswa...' : 'Cari penyewa...'; ?>" value="<?php echo isset($_GET['search_nama']) ? htmlspecialchars($_GET['search_nama']) : ''; ?>">
                    </div>

                    <?php if ($jenis_laporan == 'siswa') : ?>
                        <div class="col-12 col-sm-6 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Bulan</label>
                            <select name="bulan" class="form-select form-select-sm">
                                <option value="">-- Semua Bulan --</option>
                                <?php
                                $list_bulan = mysqli_query($conn, "SELECT DISTINCT bulan FROM t_pembayaran_siswa");
                                while ($b = mysqli_fetch_assoc($list_bulan)) {
                                    $sel = (isset($_GET['bulan']) && $_GET['bulan'] == $b['bulan']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($b['bulan']) . "' $sel>" . htmlspecialchars($b['bulan']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="col-12 col-sm-6 col-md-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
                        <input type="date" name="from" class="form-control form-control-sm" value="<?php echo isset($_GET['from']) ? htmlspecialchars($_GET['from']) : ''; ?>">
                    </div>

                    <div class="col-12 col-sm-6 col-md-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
                        <input type="date" name="to" class="form-control form-control-sm" value="<?php echo isset($_GET['to']) ? htmlspecialchars($_GET['to']) : ''; ?>">
                    </div>

                    <div class="col-12 col-md-auto d-flex gap-2 align-self-end mt-2 mt-md-0">
                        <button type="submit" class="btn btn-sm btn-dark btn-modern px-3 py-1">
                            <i class="fa-solid fa-filter me-1"></i> FILTER
                        </button>
                        <a href="laporan.php?jenis_laporan=<?php echo $jenis_laporan; ?>" class="btn btn-sm btn-secondary btn-modern px-3 py-1">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>
                </form>

                <div class="row g-3">
                    <div class="col-12 col-lg-8">
                        <div class="table-responsive border rounded-4 bg-white mb-3">
                            <?php if ($jenis_laporan == 'siswa') : ?>
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Total</th>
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
                                                    <td><?php echo date('d-m-Y', strtotime($row['tgl_bayar'])); ?></td>
                                                    <td><strong><?php echo htmlspecialchars($row['nama_siswa']); ?></strong></td>
                                                    <td><?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                                                    <td>Rp <?php echo number_format((int) $row['jumlah'], 0, ',', '.'); ?></td>
                                                    <td>
                                                        <span class="badge <?php echo strtolower($row['status']) == 'lunas' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'; ?> rounded-pill px-2 py-1">
                                                            <?php echo htmlspecialchars($row['status']); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        } else {
                                            echo "<tr><td colspan='6' class='text-center text-muted py-4'>Data tidak ditemukan.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php else : ?>
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tgl Sewa</th>
                                            <th>Tgl Kembali</th>
                                            <th>Penyewa</th>
                                            <th>No. HP</th>
                                            <th>Total Bayar</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $total_terbayar = 0;
                                        $total_belum = 0;

                                        $query_sewa = mysqli_query($conn, "SELECT * FROM t_sewa $where_sewa ORDER BY tgl_sewa DESC");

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
                                                    <td><?php echo date('d-m-Y', strtotime($row['tgl_sewa'])); ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['tgl_kembali'])); ?></td>
                                                    <td><strong><?php echo htmlspecialchars($row['nama_penyewa']); ?></strong></td>
                                                    <td><?php echo htmlspecialchars($row['nomor_hp']); ?></td>
                                                    <td>Rp <?php echo number_format((int) $row['total_bayar'], 0, ',', '.'); ?></td>
                                                    <td>
                                                        <span class="badge <?php echo ($row['status'] == 'Kembali' || $row['status'] == 'Lunas') ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'; ?> rounded-pill px-2 py-1">
                                                            <?php echo htmlspecialchars($row['status']); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        } else {
                                            echo "<tr><td colspan='7' class='text-center text-muted py-4'>Data tidak ditemukan.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>

                        <div class="p-3 rounded-4 border bg-light d-flex flex-wrap gap-4 small">
                            <div>
                                <i class="fa-solid fa-circle-check text-success me-1"></i> Total Terbayar/Selesai: 
                                <strong class="text-success">Rp <?php echo number_format($total_terbayar, 0, ',', '.'); ?></strong>
                            </div>
                            <div>
                                <i class="fa-solid fa-circle-exclamation text-danger me-1"></i> Total Belum/Tertunggak: 
                                <strong class="text-danger">Rp <?php echo number_format($total_belum, 0, ',', '.'); ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4">
                        <div class="p-4 rounded-4 border bg-light">
                            <div class="mb-3">
                                <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Terbayar</span>
                                <h3 class="h5 fw-bold text-success mb-0">Rp <?php echo number_format($total_terbayar, 0, ',', '.'); ?></h3>
                            </div>
                            <hr class="my-3">
                            <div>
                                <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Belum Dibayar</span>
                                <h3 class="h5 fw-bold text-danger mb-0">Rp <?php echo number_format($total_belum, 0, ',', '.'); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>