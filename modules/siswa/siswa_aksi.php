<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

// SIMPAN DATA SISWA BARU + PEMBAYARAN AWAL
if (isset($_POST['aksi']) && $_POST['aksi'] == 'simpan') {
    $nama_siswa   = mysqli_real_escape_string($conn, trim($_POST['nama_siswa']));
    $alamat       = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $tgl_daftar   = mysqli_real_escape_string($conn, $_POST['tgl_daftar']);
    $id_kelas     = (int) $_POST['id_kelas'];
    $bulan        = mysqli_real_escape_string($conn, $_POST['bulan_spp']);
    $jumlah_angka = (int) str_replace(['.', ',', ' '], '', $_POST['jumlah_bayar'] ?? 0);

    $query_siswa = "INSERT INTO t_siswa (id_kelas, nama_siswa, alamat, no_hp, tgl_daftar)
                    VALUES ($id_kelas, '$nama_siswa', '$alamat', '$no_hp', '$tgl_daftar')";

    if (mysqli_query($conn, $query_siswa)) {
        $id_siswa_baru = mysqli_insert_id($conn);

        if ($jumlah_angka > 0) {
            mysqli_query(
                $conn,
                "INSERT INTO t_pembayaran_siswa (id_siswa, bulan, jumlah, tgl_bayar, status)
                 VALUES ($id_siswa_baru, '$bulan', $jumlah_angka, '$tgl_daftar', 'Lunas')"
            );
        }

        echo "<script>
                alert('Data Siswa dan Pembayaran Berhasil Disimpan!');
                window.location='siswa.php';
              </script>";
    } else {
        echo "Error Siswa: " . mysqli_error($conn);
    }
    exit();
}

// UPDATE DATA SISWA
if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
    $id_siswa   = (int) $_POST['id_siswa'];
    $nama_siswa = mysqli_real_escape_string($conn, trim($_POST['nama_siswa']));
    $alamat     = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $no_hp      = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $tgl_daftar = mysqli_real_escape_string($conn, $_POST['tgl_daftar']);
    $id_kelas   = (int) $_POST['id_kelas'];

    $query = "UPDATE t_siswa SET
                id_kelas = $id_kelas,
                nama_siswa = '$nama_siswa',
                alamat = '$alamat',
                no_hp = '$no_hp',
                tgl_daftar = '$tgl_daftar'
              WHERE id_siswa = $id_siswa";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data Siswa Berhasil Diperbarui!');
                window.location='siswa.php';
              </script>";
    } else {
        echo "Error Update: " . mysqli_error($conn);
    }
    exit();
}

// HAPUS DATA SISWA
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    mysqli_query($conn, "DELETE FROM t_pembayaran_siswa WHERE id_siswa = $id");
    $query_hapus = mysqli_query($conn, "DELETE FROM t_siswa WHERE id_siswa = $id");

    if ($query_hapus) {
        echo "<script>
                alert('Data Siswa Berhasil Dihapus!');
                window.location='siswa.php';
              </script>";
    } else {
        echo "Error Hapus: " . mysqli_error($conn);
    }
    exit();
}

header("Location: siswa.php");
exit();