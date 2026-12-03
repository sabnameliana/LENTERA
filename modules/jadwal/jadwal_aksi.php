<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$role = $_SESSION['role'] ?? 'admin';

// SIMPAN JADWAL BARU
if (isset($_POST['aksi']) && $_POST['aksi'] == 'simpan') {
    $hari     = mysqli_real_escape_string($conn, trim($_POST['hari']));
    $jam      = mysqli_real_escape_string($conn, trim($_POST['jam']));
    $id_kelas = (int) $_POST['id_kelas'];

    if ($role == 'guru') {
        $nama_login = mysqli_real_escape_string($conn, $_SESSION['username'] ?? '');
        $cari_id = mysqli_query($conn, "SELECT id_pelatih FROM t_pelatih WHERE nama_pelatih = '$nama_login' LIMIT 1");
        $ketemu = $cari_id ? mysqli_fetch_assoc($cari_id) : null;

        if ($ketemu) {
            $id_pelatih = (int) $ketemu['id_pelatih'];
        } elseif (!empty($_SESSION['id_pelatih'])) {
            $id_pelatih = (int) $_SESSION['id_pelatih'];
        } else {
            $ambil_default = mysqli_query($conn, "SELECT id_pelatih FROM t_pelatih LIMIT 1");
            $default = $ambil_default ? mysqli_fetch_assoc($ambil_default) : null;
            $id_pelatih = $default ? (int) $default['id_pelatih'] : 0;
        }
    } else {
        $id_pelatih = (int) $_POST['id_pelatih'];
    }

    $query = "INSERT INTO t_jadwal (id_kelas, id_pelatih, hari, jam)
              VALUES ($id_kelas, $id_pelatih, '$hari', '$jam')";

    if (mysqli_query($conn, $query)) {
        $tujuan = ($role == 'guru') ? "../../index_guru.php" : "jadwal.php";
        echo "<script>
                alert('Jadwal Latihan Baru Berhasil Ditambahkan!');
                window.location='$tujuan';
              </script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}

// UPDATE JADWAL
if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
    $id_jadwal  = (int) $_POST['id_jadwal'];
    $hari       = mysqli_real_escape_string($conn, trim($_POST['hari']));
    $jam        = mysqli_real_escape_string($conn, trim($_POST['jam']));
    $id_kelas   = (int) $_POST['id_kelas'];
    $id_pelatih = (int) $_POST['id_pelatih'];

    $query = "UPDATE t_jadwal SET
                id_kelas   = $id_kelas,
                id_pelatih = $id_pelatih,
                hari       = '$hari',
                jam        = '$jam'
              WHERE id_jadwal = $id_jadwal";

    if (mysqli_query($conn, $query)) {
        $tujuan = ($role == 'guru') ? "../../dashboard_guru.php" : "jadwal.php";
        echo "<script>
                alert('Jadwal Latihan Berhasil Diperbarui!');
                window.location='$tujuan';
              </script>";
        exit();
    } else {
        echo "Error Update Jadwal: " . mysqli_error($conn);
    }
    exit();
}

// HAPUS JADWAL
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $query = "DELETE FROM t_jadwal WHERE id_jadwal = $id";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Jadwal Latihan Berhasil Dihapus!');
                window.location='jadwal.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Menghapus: Data ini masih terhubung dengan tabel lain!');
                window.location='jadwal.php';
              </script>";
    }
    exit();
}

header("Location: jadwal.php");
exit();