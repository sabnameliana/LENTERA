<?php
session_start();
require_once "../../config/koneksi.php";
require_once "../../config/fungsi.php";

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$base_url = $protocol . $_SERVER['HTTP_HOST'] . str_replace('/modules/sewa', '', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\')) . '/';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$tgl_hari_ini = date('Y-m-d');
$query_hitung_telat = mysqli_query($conn, "SELECT COUNT(*) as total_telat FROM t_sewa WHERE status = 'Belum Kembali' AND tgl_kembali < '$tgl_hari_ini'");
$data_telat = $query_hitung_telat ? mysqli_fetch_assoc($query_hitung_telat) : ['total_telat' => 0];
$jumlah_telat = (int) ($data_telat['total_telat'] ?? 0);

// Logika pencarian nama penyewa / no HP & filter status
$cari_val = isset($_GET['cari']) ? trim($_GET['cari']) : "";
$status_val = isset($_GET['status']) ? trim($_GET['status']) : "";

$where = "WHERE 1=1";
if ($cari_val !== "") {
    $cari_aman = mysqli_real_escape_string($conn, $cari_val);
    $where .= " AND (nama_penyewa LIKE '%$cari_aman%' OR nomor_hp LIKE '%$cari_aman%')";
}
if ($status_val !== "") {
    $status_aman = mysqli_real_escape_string($conn, $status_val);
    $where .= " AND status = '$status_aman'";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa - Sanggar Lentera</title>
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
        <!-- Sidebar Desktop -->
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

                <a href="<?php echo $base_url; ?>modules/jadwal/jadwal.php" class="nav-link">
                    <i class="fa-solid fa-calendar-days fa-fw"></i> Jadwal
                </a>

                <a href="<?php echo $base_url; ?>modules/inventaris/inventaris.php" class="nav-link">
                    <i class="fa-solid fa-box fa-fw"></i> Inventaris
                </a>

                <a href="<?php echo $base_url; ?>modules/sewa/sewa.php" class="nav-link active">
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
                    <a href="<?php echo $base_url; ?>dashboard_admin.php" class="nav-link">
                        <i class="fa-solid fa-house fa-fw"></i> Dashboard
                    </a>
                    <div class="nav-link text-muted">
                        <i class="fa-solid fa-database fa-fw"></i> Master Data
                    </div>
                    <a href="<?php echo $base_url; ?>modules/siswa/siswa.php" class="nav-link sub">
                        <i class="fa-solid fa-user-group fa-fw"></i> Siswa
                    </a>
                    <a href="<?php echo $base_url; ?>modules/jadwal/jadwal.php" class="nav-link">
                        <i class="fa-solid fa-calendar-days fa-fw"></i> Jadwal
                    </a>
                    <a href="<?php echo $base_url; ?>modules/inventaris/inventaris.php" class="nav-link">
                        <i class="fa-solid fa-box fa-fw"></i> Inventaris
                    </a>
                    <a href="<?php echo $base_url; ?>modules/sewa/sewa.php" class="nav-link active">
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
                    <span>Halo, <strong><?php echo htmlspecialchars($_SESSION['nama_admin'] ?? 'Admin'); ?> !</strong></span>
                </div>
                <a href="../../logout.php" class="btn btn-sm btn-outline-danger btn-modern" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            </div>

            <?php if ($jumlah_telat > 0) : ?>
                <div class="alert alert-danger rounded-4 d-flex align-items-center gap-2 small mb-4" role="alert">
                    <i class="fa-solid fa-triangle-exclamation flex-shrink-0"></i>
                    <div>
                        <strong>Perhatian!</strong> Ada <strong><?php echo $jumlah_telat; ?></strong> transaksi penyewaan yang <strong>Terlambat</strong> dikembalikan. Mohon segera hubungi penyewa!
                    </div>
                </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Kelola Transaksi Sewa</h2>
                <a href="sewa_tambah.php" class="btn btn-sm btn-success btn-pill-modern py-2">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Sewa Baru
                </a>
            </div>

            <!-- Form Pencarian & Filter Status -->
            <div class="box mb-3">
                <form method="GET" action="" class="row g-2 align-items-center">
                    <div class="col-12 col-sm-6 col-md-4">
                        <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama penyewa atau no. HP..."
                               value="<?php echo htmlspecialchars($cari_val); ?>">
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">-- Semua Status --</option>
                            <option value="Belum Kembali" <?php echo ($status_val == 'Belum Kembali') ? 'selected' : ''; ?>>Belum Kembali</option>
                            <option value="Kembali" <?php echo ($status_val == 'Kembali') ? 'selected' : ''; ?>>Sudah Kembali</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-dark btn-modern px-3 py-1">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> CARI
                        </button>
                    </div>
                    <?php if ($cari_val !== "" || $status_val !== "") : ?>
                        <div class="col-auto">
                            <a href="sewa.php" class="btn btn-sm btn-secondary btn-modern px-3 py-1">RESET</a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

            <div class="box">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                                <th>Tgl Kembali</th>
                                <th>Penyewa</th>
                                <th>Nomor HP</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($conn, "SELECT * FROM t_sewa $where ORDER BY id_sewa DESC");
                            if ($query && mysqli_num_rows($query) > 0) {
                                while ($row = mysqli_fetch_assoc($query)) {
                                    $status = $row['status'];
                                    $tgl_kembali = $row['tgl_kembali'];
                                    $is_telat = ($status == 'Belum Kembali' && $tgl_hari_ini > $tgl_kembali);
                                    $hari_telat = 0;
                                    $link_wa = "";

                                    if ($is_telat) {
                                        $t1 = new DateTime($tgl_kembali);
                                        $t2 = new DateTime($tgl_hari_ini);
                                        $hari_telat = $t1->diff($t2)->days;

                                        $no_hp_wa = preg_replace('/[^0-9]/', '', $row['nomor_hp']);
                                        if (substr($no_hp_wa, 0, 1) === '0') {
                                            $no_hp_wa = '62' . substr($no_hp_wa, 1);
                                        }

                                        $pesan_wa = "Halo *" . $row['nama_penyewa'] . "*, kami dari *Sanggar Lentera* ingin mengingatkan bahwa masa sewa aset/kostum Anda telah *terlambat " . $hari_telat . " hari* (jatuh tempo pada " . $row['tgl_kembali'] . "). Mohon untuk segera melakukan pengembalian ya. Terima kasih!";
                                        $link_wa = "https://wa.me/" . $no_hp_wa . "?text=" . urlencode($pesan_wa);
                                    }
                            ?>
                                    <tr>
                                        <td><?php echo str_pad($row['id_sewa'], 3, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo htmlspecialchars($row['tgl_sewa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['tgl_kembali']); ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['nama_penyewa']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['nomor_hp']); ?></td>
                                        <td>Rp <?php echo number_format((int) $row['total_bayar'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if ($is_telat) : ?>
                                                <div class="mb-1">
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">
                                                        <i class="fa-solid fa-clock me-1"></i> Terlambat (<?php echo $hari_telat; ?> Hari)
                                                    </span>
                                                    <a href="<?php echo htmlspecialchars($link_wa); ?>" target="_blank" class="btn btn-sm btn-success btn-pill-modern py-0 px-2 ms-1" style="font-size: 0.75rem;">
                                                        <i class="fa-brands fa-whatsapp"></i> WA
                                                    </a>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($status == 'Belum Kembali') : ?>
                                                <form action="sewa_aksi.php" method="POST" class="d-inline" onsubmit="return confirm('Apakah barang sudah kembali? Stok akan otomatis bertambah dan denda dihitung.')">
                                                    <input type="hidden" name="id_sewa" value="<?php echo (int) $row['id_sewa']; ?>">
                                                    <button type="submit" name="proses_kembali" class="btn btn-sm btn-light border btn-modern py-1 px-2" style="font-size: 0.8rem;">
                                                        <i class="fa-solid fa-rotate-left me-1"></i> Set Kembali
                                                    </button>
                                                </form>
                                            <?php else : ?>
                                                <span class="text-success fw-semibold small">
                                                    <i class="fa-solid fa-check me-1"></i> Sudah Kembali
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <a href="sewa_edit.php?id=<?php echo (int) $row['id_sewa']; ?>" class="btn btn-sm btn-warning text-dark btn-modern me-1" title="Edit">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                            <a href="sewa_aksi.php?aksi=hapus&id=<?php echo (int) $row['id_sewa']; ?>" class="btn btn-sm btn-danger btn-modern me-1" title="Hapus" onclick="return confirm('Hapus data sewa?')">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </a>
                                            <a href="sewa_cetak.php?id=<?php echo (int) $row['id_sewa']; ?>" target="_blank" class="btn btn-sm btn-secondary btn-modern" title="Cetak Nota">
                                                <i class="fa-solid fa-print"></i> Cetak
                                            </a>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center text-muted py-4'>Data transaksi sewa tidak ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>