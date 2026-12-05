<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

// 1. SIMPAN PEMBAYARAN BARU
if (isset($_POST['aksi']) && $_POST['aksi'] == 'simpan') {
    $id_siswa  = (int) $_POST['id_siswa'];
    $bulan     = mysqli_real_escape_string($conn, trim($_POST['bulan']));
    $jumlah    = (int) str_replace(['.', ',', ' '], '', $_POST['jumlah'] ?? 0);
    $tgl_bayar = mysqli_real_escape_string($conn, $_POST['tgl_bayar']);
    $status    = mysqli_real_escape_string($conn, $_POST['status']);

    $query_bayar = "INSERT INTO t_pembayaran_siswa (id_siswa, bulan, jumlah, tgl_bayar, status) 
                    VALUES ($id_siswa, '$bulan', $jumlah, '$tgl_bayar', '$status')";

    if (mysqli_query($conn, $query_bayar)) {
        echo "<script>
                alert('Berhasil! Data pembayaran siswa telah tersimpan.');
                window.location='keuangan.php';
              </script>";
    } else {
        echo "Error t_pembayaran_siswa: " . mysqli_error($conn);
    }
    exit();
}

// 2. UPDATE PEMBAYARAN
if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
    $id_bayar  = (int) $_POST['id_bayar'];
    $id_siswa  = (int) $_POST['id_siswa'];
    $bulan     = mysqli_real_escape_string($conn, trim($_POST['bulan']));
    $jumlah    = (int) str_replace(['.', ',', ' '], '', $_POST['jumlah'] ?? 0);
    $tgl_bayar = mysqli_real_escape_string($conn, $_POST['tgl_bayar']);
    $status    = mysqli_real_escape_string($conn, $_POST['status']);

    $query_update = "UPDATE t_pembayaran_siswa SET 
                        id_siswa  = $id_siswa, 
                        bulan     = '$bulan', 
                        jumlah    = $jumlah, 
                        tgl_bayar = '$tgl_bayar', 
                        status    = '$status' 
                    WHERE id_bayar = $id_bayar";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>
                alert('Data Pembayaran Berhasil Diperbarui!'); 
                window.location='keuangan.php';
              </script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
    exit();
}

// 3. SET STATUS JADI LUNAS
if (isset($_GET['aksi']) && $_GET['aksi'] == 'lunas' && isset($_GET['id'])) {
    $id_bayar = (int) $_GET['id'];

    $update_status = mysqli_query($conn, "UPDATE t_pembayaran_siswa SET status = 'Lunas' WHERE id_bayar = $id_bayar");

    if ($update_status) {
        echo "<script>
                alert('Status pembayaran telah diperbarui menjadi Lunas!');
                window.location='keuangan.php';
              </script>";
    } else {
        echo "Gagal memperbarui status: " . mysqli_error($conn);
    }
    exit();
}

// 4. HAPUS PEMBAYARAN
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id_bayar = (int) $_GET['id'];

    $hapus = mysqli_query($conn, "DELETE FROM t_pembayaran_siswa WHERE id_bayar = $id_bayar");

    if ($hapus) {
        echo "<script>
                alert('Data pembayaran berhasil dihapus!');
                window.location='keuangan.php';
              </script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
    exit();
}

header("Location: keuangan.php");
exit();