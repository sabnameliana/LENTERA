<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

// SIMPAN ASET BARU
if (isset($_POST['aksi']) && $_POST['aksi'] == 'simpan') {
    $nama_aset  = mysqli_real_escape_string($conn, trim($_POST['nama_aset']));
    $kategori   = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $stok       = (int) $_POST['stok'];
    $harga_sewa = (int) str_replace(['.', ',', ' '], '', $_POST['harga_sewa'] ?? 0);

    $query = "INSERT INTO t_aset (nama_aset, kategori, stok, harga_sewa)
              VALUES ('$nama_aset', '$kategori', $stok, $harga_sewa)";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data Aset Berhasil Ditambahkan!');
                window.location='inventaris.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}

// UPDATE DATA ASET
if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
    $id_aset    = (int) $_POST['id_aset'];
    $nama_aset  = mysqli_real_escape_string($conn, trim($_POST['nama_aset']));
    $kategori   = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $stok       = (int) $_POST['stok'];
    $harga_sewa = (int) str_replace(['.', ',', ' '], '', $_POST['harga_sewa'] ?? 0);

    $query = "UPDATE t_aset SET
                nama_aset = '$nama_aset',
                kategori = '$kategori',
                stok = $stok,
                harga_sewa = $harga_sewa
              WHERE id_aset = $id_aset";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data Aset Berhasil Diperbarui!');
                window.location='inventaris.php';
              </script>";
    } else {
        echo "Error Update: " . mysqli_error($conn);
    }
    exit();
}

// HAPUS DATA ASET
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $query = "DELETE FROM t_aset WHERE id_aset = $id";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data Aset Berhasil Dihapus!');
                window.location='inventaris.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Menghapus: Aset ini mungkin sedang digunakan dalam data penyewaan!');
                window.location='inventaris.php';
              </script>";
    }
    exit();
}

header("Location: inventaris.php");
exit();