<?php
session_start();
include "../../config/koneksi.php";
include "../../config/fungsi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$role = $_SESSION['role'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Baru - Sanggar Lentera</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f4;
            color: #1c1917;
        }

        .form-card {
            max-width: 740px;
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
            <h3 class="h5 fw-bold mb-1">Tambah Jadwal Baru</h3>
            <p class="text-muted small mb-0">Silakan tentukan waktu latihan dan pengajar untuk sesi baru.</p>
        </div>

        <form action="jadwal_aksi.php" method="POST">
            <input type="hidden" name="aksi" value="simpan">

            <h4 class="h6 fw-semibold text-secondary mb-3">Waktu Latihan</h4>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Hari Latihan</label>
                    <select name="hari" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Hari --</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Jam Mulai</label>
                    <input type="time" name="jam" class="form-control form-control-sm" required>
                </div>
            </div>

            <h4 class="h6 fw-semibold text-secondary mb-3">Informasi Kelas &amp; Pelatih</h4>
            <div class="row g-3 mb-3">
                <div class="col-md-7">
                    <label class="form-label small">Pilih Kelas</label>
                    <select name="id_kelas" id="id_kelas" class="form-select form-select-sm" onchange="isiTingkatJadwal()" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php
                        $kelas = mysqli_query($conn, "SELECT * FROM t_kelas");
                        while ($k = mysqli_fetch_assoc($kelas)) {
                            echo "<option value='" . (int) $k['id_kelas'] . "'>" . htmlspecialchars($k['nama_kelas']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small">Tingkat</label>
                    <input type="text" id="tingkat" name="tingkat" class="form-control form-control-sm bg-light" placeholder="Otomatis..." readonly>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label small">Pilih Pelatih / Instruktur</label>
                    <?php if ($role == 'guru') : ?>
                        <input type="text" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" class="form-control form-control-sm bg-light fw-semibold" disabled>
                        <input type="hidden" name="id_pelatih" value="<?php echo htmlspecialchars($_SESSION['id_pelatih'] ?? ''); ?>">
                    <?php else : ?>
                        <select name="id_pelatih" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Pelatih --</option>
                            <?php
                            $pelatih = mysqli_query($conn, "SELECT * FROM t_pelatih");
                            while ($p = mysqli_fetch_assoc($pelatih)) {
                                echo "<option value='" . (int) $p['id_pelatih'] . "'>" . htmlspecialchars($p['nama_pelatih']) . "</option>";
                            }
                            ?>
                        </select>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <?php $link_batal = ($role == 'guru') ? "../../index_guru.php" : "jadwal.php"; ?>
                <a href="<?php echo $link_batal; ?>" class="btn btn-sm btn-secondary btn-modern px-4 py-2">Batal</a>
                <button type="submit" class="btn btn-sm btn-success btn-modern px-4 py-2">Simpan Jadwal</button>
            </div>
        </form>
    </div>

    <script>
        function isiTingkatJadwal() {
            var id_kelas = document.getElementById("id_kelas").value;
            var tingkatInput = document.getElementById("tingkat");

            if (id_kelas === "") {
                tingkatInput.value = "";
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_tingkat.php?id_kelas=" + encodeURIComponent(id_kelas), true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var hasil = xhr.responseText.trim();
                    tingkatInput.value = hasil !== "" ? hasil : "Tingkat tidak ditemukan";
                }
            };
            xhr.send();
        }
    </script>
</body>

</html>