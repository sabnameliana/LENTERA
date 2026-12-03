<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

// 1. SIMPAN TRANSAKSI SEWA BARU
if (isset($_POST['aksi']) && $_POST['aksi'] == 'simpan') {
    $nama_penyewa = mysqli_real_escape_string($conn, trim($_POST['nama_penyewa']));
    $tgl_sewa     = mysqli_real_escape_string($conn, $_POST['tgl_sewa']);
    $tgl_kembali  = mysqli_real_escape_string($conn, $_POST['tgl_kembali']);
    $total_bayar  = (int) $_POST['total_bayar'];
    $status       = mysqli_real_escape_string($conn, $_POST['status']);
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));

    $id_aset_array = $_POST['id_aset'] ?? [];
    $qty_array     = $_POST['qty'] ?? [];

    $query_sewa = "INSERT INTO t_sewa (tgl_sewa, tgl_kembali, nama_penyewa, total_bayar, status, nomor_hp)
                   VALUES ('$tgl_sewa', '$tgl_kembali', '$nama_penyewa', $total_bayar, '$status', '$no_hp')";

    if (mysqli_query($conn, $query_sewa)) {
        $id_sewa_baru = mysqli_insert_id($conn);

        foreach ($id_aset_array as $key => $id_aset) {
            $id_aset_clean = (int) $id_aset;
            if ($id_aset_clean > 0) {
                $qty = max(1, (int) ($qty_array[$key] ?? 1));

                mysqli_query(
                    $conn,
                    "INSERT INTO t_detail_sewa (id_sewa, id_aset, qty)
                     VALUES ($id_sewa_baru, $id_aset_clean, $qty)"
                );

                mysqli_query(
                    $conn,
                    "UPDATE t_aset SET stok = stok - $qty WHERE id_aset = $id_aset_clean"
                );
            }
        }

        echo "<script>
                alert('Berhasil! Data tersimpan. Stok juga berkurang.');
                window.location='sewa.php';
              </script>";
    } else {
        echo "Error t_sewa: " . mysqli_error($conn);
    }
    exit();
}

// 2. PROSES PENGEMBALIAN SEWA + HITUNG DENDA OTOMATIS (Rp 5.000 / Hari)
if (isset($_POST['proses_kembali'])) {
    $id_sewa = (int) $_POST['id_sewa'];
    $tgl_kembali_asli = date('Y-m-d');

    $query_sewa = mysqli_query($conn, "SELECT tgl_kembali, total_bayar FROM t_sewa WHERE id_sewa = $id_sewa");
    $data_sewa  = $query_sewa ? mysqli_fetch_assoc($query_sewa) : null;

    if (!$data_sewa) {
        header("Location: sewa.php");
        exit();
    }

    $tgl_harus_kembali = $data_sewa['tgl_kembali'];
    $total_bayar_awal  = (int) $data_sewa['total_bayar'];

    $tarif_denda = 5000;
    $total_denda = 0;
    $jumlah_hari_telat = 0;

    if (strtotime($tgl_kembali_asli) > strtotime($tgl_harus_kembali)) {
        $tanggal1 = new DateTime($tgl_harus_kembali);
        $tanggal2 = new DateTime($tgl_kembali_asli);

        $selisih = $tanggal1->diff($tanggal2);
        $jumlah_hari_telat = $selisih->days;
        $total_denda = $jumlah_hari_telat * $tarif_denda;
    }

    $total_bayar_baru = $total_bayar_awal + $total_denda;

    $update = mysqli_query(
        $conn,
        "UPDATE t_sewa SET
            total_bayar = $total_bayar_baru,
            status = 'Kembali'
         WHERE id_sewa = $id_sewa"
    );

    if ($update) {
        $query_detail = mysqli_query($conn, "SELECT id_aset, qty FROM t_detail_sewa WHERE id_sewa = $id_sewa");
        while ($detail = mysqli_fetch_assoc($query_detail)) {
            $id_aset_clean = (int) $detail['id_aset'];
            $qty_sewa      = (int) $detail['qty'];
            mysqli_query($conn, "UPDATE t_aset SET stok = stok + $qty_sewa WHERE id_aset = $id_aset_clean");
        }

        if ($total_denda > 0) {
            echo "<script>
                    alert('Pengembalian Berhasil! Terlambat $jumlah_hari_telat hari. Denda Rp " . number_format($total_denda, 0, ',', '.') . " (Rp 5.000/hari) otomatis ditambahkan ke Total Bayar. Stok aset telah dikembalikan.');
                    window.location='sewa.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Pengembalian Berhasil! Tepat waktu, status diperbarui dan stok aset telah dikembalikan.');
                    window.location='sewa.php';
                  </script>";
        }
    } else {
        echo "Error saat update pengembalian: " . mysqli_error($conn);
    }
    exit();
}

// 3. UPDATE TRANSAKSI SEWA
if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
    $id_sewa      = (int) $_POST['id_sewa'];
    $nama_penyewa = mysqli_real_escape_string($conn, trim($_POST['nama_penyewa']));
    $tgl_sewa     = mysqli_real_escape_string($conn, $_POST['tgl_sewa']);
    $tgl_kembali  = mysqli_real_escape_string($conn, $_POST['tgl_kembali']);
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $total_bayar  = (int) $_POST['total_bayar'];
    $status       = mysqli_real_escape_string($conn, $_POST['status']);

    $query_lama = mysqli_query($conn, "SELECT * FROM t_detail_sewa WHERE id_sewa = $id_sewa");
    while ($lama = mysqli_fetch_assoc($query_lama)) {
        $id_aset_lama = (int) $lama['id_aset'];
        $qty_lama     = (int) $lama['qty'];
        mysqli_query($conn, "UPDATE t_aset SET stok = stok + $qty_lama WHERE id_aset = $id_aset_lama");
    }

    mysqli_query($conn, "DELETE FROM t_detail_sewa WHERE id_sewa = $id_sewa");

    mysqli_query(
        $conn,
        "UPDATE t_sewa SET
            nama_penyewa = '$nama_penyewa',
            tgl_sewa = '$tgl_sewa',
            tgl_kembali = '$tgl_kembali',
            nomor_hp = '$no_hp',
            total_bayar = $total_bayar,
            status = '$status'
         WHERE id_sewa = $id_sewa"
    );

    $id_aset_array = $_POST['id_aset'] ?? [];
    $qty_array     = $_POST['qty'] ?? [];

    foreach ($id_aset_array as $key => $id_aset) {
        $id_aset_clean = (int) $id_aset;
        if ($id_aset_clean > 0) {
            $qty = max(1, (int) ($qty_array[$key] ?? 1));
            mysqli_query(
                $conn,
                "INSERT INTO t_detail_sewa (id_sewa, id_aset, qty)
                 VALUES ($id_sewa, $id_aset_clean, $qty)"
            );
            mysqli_query(
                $conn,
                "UPDATE t_aset SET stok = stok - $qty WHERE id_aset = $id_aset_clean"
            );
        }
    }

    echo "<script>alert('Data Sewa Berhasil Diperbarui!'); window.location='sewa.php';</script>";
    exit();
}

// 4. HAPUS TRANSAKSI SEWA
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id_sewa = (int) $_GET['id'];

    $cek_sewa = mysqli_query($conn, "SELECT status FROM t_sewa WHERE id_sewa = $id_sewa");
    $data = $cek_sewa ? mysqli_fetch_assoc($cek_sewa) : null;

    if ($data && $data['status'] == 'Belum Kembali') {
        $query_detail = mysqli_query($conn, "SELECT * FROM t_detail_sewa WHERE id_sewa = $id_sewa");
        while ($detail = mysqli_fetch_assoc($query_detail)) {
            $id_aset_clean = (int) $detail['id_aset'];
            $qty           = (int) $detail['qty'];
            mysqli_query($conn, "UPDATE t_aset SET stok = stok + $qty WHERE id_aset = $id_aset_clean");
        }
    }

    mysqli_query($conn, "DELETE FROM t_detail_sewa WHERE id_sewa = $id_sewa");
    $hapus = mysqli_query($conn, "DELETE FROM t_sewa WHERE id_sewa = $id_sewa");

    if ($hapus) {
        echo "<script>
                alert('Data sewa berhasil dihapus dan stok telah disesuaikan!');
                window.location='sewa.php';
              </script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
    exit();
}

header("Location: sewa.php");
exit();