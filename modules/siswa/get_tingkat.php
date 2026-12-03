<?php
include "../../config/koneksi.php";

if (isset($_GET['id_kelas'])) {
    $id_kelas = (int) $_GET['id_kelas'];
    $query = mysqli_query($conn, "SELECT tingkat FROM t_kelas WHERE id_kelas = $id_kelas");
    $data = $query ? mysqli_fetch_assoc($query) : null;

    echo $data ? htmlspecialchars($data['tingkat']) : "Tingkat tidak ditemukan";
}
?>