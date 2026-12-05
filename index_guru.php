<?php
session_start();
require_once "config/koneksi.php";
require_once "config/fungsi.php";

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$base_url = $protocol . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';

// Keamanan: Kalau bukan guru (atau belum login), tendang ke login
if (!isset($_SESSION['status']) || $_SESSION['role'] != "guru") {
    header("Location: login.php?pesan=belum_login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Sanggar Lentera</title>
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
                <img src="assets/img/tari_logo.png" alt="Logo" width="36" height="36" style="object-fit: contain;">
                <span class="fw-bold fs-6">Lentera Guru</span>
            </div>

            <nav class="nav flex-column gap-1">
                <a href="index_guru.php" class="nav-link active">
                    <i class="fa-solid fa-house fa-fw"></i> Dashboard
                </a>
            </nav>
        </aside>

        <!-- Sidebar Mobile -->
        <div class="offcanvas offcanvas-start rounded-end-4" tabindex="-1" id="menuMobile" style="width: 244px;">
            <div class="offcanvas-header border-bottom">
                <span class="fw-bold">Lentera Guru</span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3 sidebar border-0">
                <nav class="nav flex-column gap-1">
                    <a href="index_guru.php" class="nav-link active">
                        <i class="fa-solid fa-house fa-fw"></i> Dashboard
                    </a>
                </nav>
            </div>
        </div>

        <!-- Konten Utama -->
        <main class="flex-grow-1 p-3 p-md-4">
            <div class="box py-2 px-3 mb-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-light border btn-modern d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <span>Halo Guru, <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Guru'); ?> !</strong></span>
                </div>
                <a href="logout.php" class="btn btn-sm btn-outline-danger btn-modern" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            </div>

            <div class="box mb-4">
                <h3 class="h6 fw-semibold text-dark mb-2">Selamat Datang di Panel Guru</h3>
                <p class="text-muted small mb-0">
                    Di sini Anda dapat mengatur jadwal melatih Anda secara mandiri dan melihat agenda sanggar yang aktif.
                </p>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Jadwal Latihan Sanggar</h2>
                <a href="modules/jadwal/jadwal_tambah.php" class="btn btn-sm btn-success btn-pill-modern py-2">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Jadwal Baru Saya
                </a>
            </div>

            <div class="box">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Kelas</th>
                                <th>Nama Pelatih</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($conn, "SELECT t_jadwal.*, t_kelas.nama_kelas, t_kelas.tingkat, t_pelatih.nama_pelatih 
                                                    FROM t_jadwal 
                                                    JOIN t_kelas ON t_jadwal.id_kelas = t_kelas.id_kelas 
                                                    JOIN t_pelatih ON t_jadwal.id_pelatih = t_pelatih.id_pelatih
                                                    ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam ASC");

                            if ($query && mysqli_num_rows($query) > 0) {
                                while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                                    <tr>
                                        <td><?php echo str_pad($row['id_jadwal'], 3, '0', STR_PAD_LEFT); ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['hari']); ?></strong></td>
                                        <td><?php echo date('H.i', strtotime($row['jam'])); ?> - Selesai</td>
                                        <td><?php echo htmlspecialchars($row['nama_kelas'] . " - " . $row['tingkat']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_pelatih']); ?></td>
                                        <td class="text-center text-nowrap">
                                            <a href="modules/jadwal/jadwal_edit.php?id=<?php echo (int) $row['id_jadwal']; ?>" class="btn btn-sm btn-warning text-dark btn-modern me-1" title="Edit">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                            <a href="modules/jadwal/jadwal_aksi.php?aksi=hapus&id=<?php echo (int) $row['id_jadwal']; ?>" class="btn btn-sm btn-danger btn-modern" title="Hapus" onclick="return confirm('Yakin hapus jadwal ini?')">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </a>
                                        </td>
                                    </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada jadwal latihan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>