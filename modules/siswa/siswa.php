<?php
session_start();
require_once "../../config/koneksi.php";
require_once "../../config/fungsi.php";

/** @var mysqli $conn */

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$base_url = $protocol . $_SERVER['HTTP_HOST'] . str_replace('/modules/siswa', '', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\')) . '/';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$where = "WHERE 1=1";
$cari_val = "";
if (isset($_GET['cari']) && trim($_GET['cari']) != "") {
    $cari_val = trim($_GET['cari']);
    $cari = mysqli_real_escape_string($conn, $cari_val);
    $where .= " AND (t_siswa.nama_siswa LIKE '%$cari%' OR t_siswa.id_siswa LIKE '%$cari%')";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Sanggar Lentera</title>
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

        /* Balok sudut membulat */
        .box {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            padding: 18px 20px;
        }

        /* Tombol modern */
        .btn-modern {
            border-radius: 12px;
            font-weight: 500;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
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
            border-bottom-width: 1px;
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

                <a href="<?php echo $base_url; ?>modules/siswa/siswa.php" class="nav-link sub active">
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
        <div class="offcanvas offcanvas-start" tabindex="-1" id="menuMobile" style="width: 240px;">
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
                    <a href="<?php echo $base_url; ?>modules/siswa/siswa.php" class="nav-link sub active">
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
                    <button class="btn btn-sm btn-light border d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <span>Halo, <strong><?php echo htmlspecialchars($_SESSION['nama_admin'] ?? 'Admin'); ?> !</strong></span>
                </div>
                <a href="../../logout.php" class="btn btn-sm btn-outline-danger btn-modern" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Data Siswa Sanggar</h2>
                <a href="siswa_tambah.php" class="btn btn-sm btn-success btn-pill-modern py-2">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Siswa
                </a>
            </div>

            <div class="box mb-3">
                <form method="GET" action="" class="row g-2 align-items-center">
                    <div class="col-12 col-sm-6 col-md-4">
                        <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama atau ID siswa..."
                               value="<?php echo htmlspecialchars($cari_val); ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-dark btn-modern px-3 py-1">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                        </button>
                    </div>
                    <?php if ($cari_val != ""): ?>
                        <div class="col-auto">
                            <a href="siswa.php" class="btn btn-sm btn-outline-secondary btn-modern px-3 py-1">Reset</a>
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
                                <th>Nama Siswa</th>
                                <th>Alamat</th>
                                <th>No. HP</th>
                                <th>Kelas</th>
                                <th>Tgl. Daftar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query(
                                $conn,
                                "SELECT t_siswa.*, t_kelas.nama_kelas, t_kelas.tingkat
                                 FROM t_siswa
                                 JOIN t_kelas ON t_siswa.id_kelas = t_kelas.id_kelas
                                 $where
                                 ORDER BY t_siswa.id_siswa ASC"
                            );

                            if ($query && mysqli_num_rows($query) > 0) {
                                while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                                    <tr>
                                        <td><?php echo str_pad($row['id_siswa'], 3, '0', STR_PAD_LEFT); ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['nama_siswa']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                        <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_kelas'] . " - " . $row['tingkat']); ?></td>
                                        <td><?php echo tgl_indo($row['tgl_daftar']); ?></td>
                                        <td class="text-center text-nowrap">
                                            <a href="edit_siswa.php?id=<?php echo (int) $row['id_siswa']; ?>" class="btn btn-sm btn-warning text-dark btn-modern me-1" title="Edit">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                            <a href="siswa_aksi.php?aksi=hapus&id=<?php echo (int) $row['id_siswa']; ?>" class="btn btn-sm btn-danger btn-modern" title="Hapus" onclick="return confirm('Yakin hapus data siswa ini?')">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </a>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center text-muted py-4'>Data siswa tidak ditemukan.</td></tr>";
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