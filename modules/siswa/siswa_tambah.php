<?php
session_start();
include "../../config/koneksi.php";
include "../../config/fungsi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - Sanggar Lentera</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f4;
            color: #1c1917;
        }

        .form-card {
            max-width: 760px;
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
            <h3 class="h5 fw-bold mb-1">Tambah Siswa Baru</h3>
            <p class="text-muted small mb-0">Silakan isi formulir di bawah ini untuk mendaftarkan siswa baru.</p>
        </div>

        <form action="siswa_aksi.php" method="POST">
            <input type="hidden" name="aksi" value="simpan">

            <h4 class="h6 fw-semibold text-secondary mb-3">Biodata Siswa</h4>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Nama Lengkap Siswa</label>
                    <input type="text" name="nama_siswa" class="form-control form-control-sm" placeholder="Masukkan nama" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Alamat Lengkap</label>
                    <input type="text" name="alamat" class="form-control form-control-sm" placeholder="Masukkan alamat" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Nomor HP</label>
                    <input type="text" name="no_hp" class="form-control form-control-sm" placeholder="Masukkan no. telp" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control form-control-sm" required>
                </div>
            </div>

            <h4 class="h6 fw-semibold text-secondary mb-3">Informasi Kelas</h4>
            <div class="row g-3 mb-3">
                <div class="col-md-5">
                    <label class="form-label small">Pilih Kelas</label>
                    <select name="id_kelas" id="id_kelas" class="form-select form-select-sm" onchange="isiTingkat()" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php
                        $kelas = mysqli_query($conn, "SELECT * FROM t_kelas");
                        while ($k = mysqli_fetch_assoc($kelas)) {
                            echo "<option value='" . (int) $k['id_kelas'] . "'>" . htmlspecialchars($k['nama_kelas']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Tingkat</label>
                    <input type="text" id="tingkat" name="tingkat" class="form-control form-control-sm bg-light" placeholder="Otomatis..." readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Tanggal Daftar</label>
                    <input type="date" name="tgl_daftar" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>

            <h4 class="h6 fw-semibold text-secondary mb-3">Pembayaran Awal</h4>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small">Bulan Pertama SPP</label>
                    <select name="bulan_spp" class="form-select form-select-sm">
                        <option>Januari</option>
                        <option>Februari</option>
                        <option>Maret</option>
                        <option>April</option>
                        <option>Mei</option>
                        <option>Juni</option>
                        <option>Juli</option>
                        <option>Agustus</option>
                        <option>September</option>
                        <option>Oktober</option>
                        <option>November</option>
                        <option>Desember</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Jumlah Pembayaran Awal (Rp)</label>
                    <input type="number" name="jumlah_bayar" class="form-control form-control-sm" placeholder="150000">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="siswa.php" class="btn btn-sm btn-secondary btn-modern px-4 py-2">Batal</a>
                <button type="submit" class="btn btn-sm btn-success btn-modern px-4 py-2">Simpan</button>
            </div>
        </form>
    </div>

    <script>
        function isiTingkat() {
            var id_kelas = document.getElementById("id_kelas").value;
            var tingkatInput = document.getElementById("tingkat");

            if (id_kelas === "") {
                tingkatInput.value = "";
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_tingkat.php?id_kelas=" + encodeURIComponent(id_kelas), true);
            xhr.onreadystatechange = function() {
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