<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$query_sewa = mysqli_query($conn, "SELECT * FROM t_sewa WHERE id_sewa = $id");
$data = $query_sewa ? mysqli_fetch_assoc($query_sewa) : null;

if (!$data) {
    header("Location: sewa.php");
    exit();
}

$query_detail = mysqli_query($conn, "SELECT * FROM t_detail_sewa WHERE id_sewa = $id");

$aset_result = mysqli_query($conn, "SELECT * FROM t_aset");
$list_aset = [];
$harga_map = [];
while ($row = mysqli_fetch_assoc($aset_result)) {
    $list_aset[] = $row;
    $harga_map[(int) $row['id_aset']] = (int) $row['harga_sewa'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi Sewa #<?php echo str_pad($id, 3, '0', STR_PAD_LEFT); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f4;
            color: #1c1917;
        }

        .form-card {
            max-width: 860px;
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
            <h3 class="h5 fw-bold mb-1">Edit Transaksi Sewa #<?php echo str_pad($id, 3, '0', STR_PAD_LEFT); ?></h3>
            <p class="text-muted small mb-0">Perbarui detail penyewaan dan daftar aset sanggar.</p>
        </div>

        <form action="sewa_aksi.php" method="POST">
            <input type="hidden" name="aksi" value="update">
            <input type="hidden" name="id_sewa" value="<?php echo $id; ?>">

            <h4 class="h6 fw-semibold text-secondary mb-3">Informasi Transaksi</h4>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Nama Penyewa</label>
                    <input type="text" name="nama_penyewa" class="form-control form-control-sm" value="<?php echo htmlspecialchars($data['nama_penyewa']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Total Bayar</label>
                    <input type="text" id="total_bayar_display" class="form-control form-control-sm bg-light fw-semibold" value="Rp <?php echo number_format((int) $data['total_bayar'], 0, ',', '.'); ?>" readonly>
                    <input type="hidden" name="total_bayar" id="total_bayar_input" value="<?php echo (int) $data['total_bayar']; ?>">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Tanggal Sewa</label>
                    <input type="date" name="tgl_sewa" class="form-control form-control-sm" value="<?php echo htmlspecialchars($data['tgl_sewa']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm" required>
                        <option value="Belum Kembali" <?php echo ($data['status'] == 'Belum Kembali') ? 'selected' : ''; ?>>Belum Kembali</option>
                        <option value="Kembali" <?php echo ($data['status'] == 'Kembali') ? 'selected' : ''; ?>>Sudah Kembali</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small">Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control form-control-sm" value="<?php echo htmlspecialchars($data['tgl_kembali']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Nomor HP</label>
                    <input type="tel" name="no_hp" class="form-control form-control-sm" value="<?php echo htmlspecialchars($data['nomor_hp']); ?>" placeholder="Masukkan Nomor HP" required>
                </div>
            </div>

            <div class="p-3 rounded-4 border mb-4" style="background-color: #fafaf9;">
                <div class="table-responsive">
                    <table class="table table-bordered bg-white align-middle mb-2">
                        <thead>
                            <tr>
                                <th>Nama Aset</th>
                                <th style="width: 100px;">Qty</th>
                                <th style="width: 160px;">Subtotal</th>
                                <th style="width: 60px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="itemRows">
                            <?php while ($d = mysqli_fetch_assoc($query_detail)) {
                                $id_aset_d = (int) $d['id_aset'];
                                $qty_d = (int) $d['qty'];
                                $sub_d = ($harga_map[$id_aset_d] ?? 0) * $qty_d;
                            ?>
                                <tr>
                                    <td>
                                        <select name="id_aset[]" class="form-select form-select-sm select-aset" onchange="hitungSubtotal(this)">
                                            <option value="">-- Pilih --</option>
                                            <?php foreach ($list_aset as $a) { ?>
                                                <option value="<?php echo (int) $a['id_aset']; ?>" data-harga="<?php echo (int) $a['harga_sewa']; ?>" <?php echo ($a['id_aset'] == $d['id_aset']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($a['nama_aset']); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]" value="<?php echo $qty_d; ?>" min="1" oninput="hitungSubtotal(this)" class="form-control form-control-sm text-center">
                                    </td>
                                    <td>
                                        <span class="subtotal-label small fw-medium">Rp <?php echo number_format($sub_d, 0, ',', '.'); ?></span>
                                        <input type="hidden" class="subtotal-input" value="<?php echo $sub_d; ?>">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" onclick="this.closest('tr').remove(); updateGrandTotal();" class="btn btn-sm btn-danger" style="border-radius: 10px;">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <button type="button" onclick="addRow()" class="btn btn-sm btn-light border btn-modern px-3">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Aset
                </button>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="sewa.php" class="btn btn-sm btn-secondary btn-modern px-4 py-2">BATAL</a>
                <button type="submit" class="btn btn-sm btn-success btn-modern px-4 py-2">UPDATE</button>
            </div>
        </form>
    </div>

    <script>
        const dataAset = <?php echo json_encode($list_aset); ?>;

        function addRow() {
            const tbody = document.getElementById('itemRows');
            const tr = document.createElement('tr');

            let options = '<option value="">-- Pilih --</option>';
            dataAset.forEach(aset => {
                options += `<option value="${aset.id_aset}" data-harga="${aset.harga_sewa}">${aset.nama_aset}</option>`;
            });

            tr.innerHTML = `
                <td>
                    <select name="id_aset[]" class="form-select form-select-sm select-aset" onchange="hitungSubtotal(this)">
                        ${options}
                    </select>
                </td>
                <td>
                    <input type="number" name="qty[]" value="1" min="1" oninput="hitungSubtotal(this)" class="form-control form-control-sm text-center">
                </td>
                <td>
                    <span class="subtotal-label small fw-medium">Rp 0</span>
                    <input type="hidden" class="subtotal-input" value="0">
                </td>
                <td class="text-center">
                    <button type="button" onclick="this.closest('tr').remove(); updateGrandTotal();" class="btn btn-sm btn-danger" style="border-radius: 10px;">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        }

        function hitungSubtotal(element) {
            const row = element.closest('tr');
            const select = row.querySelector('.select-aset');
            const qty = parseInt(row.querySelector('input[name="qty[]"]').value) || 0;
            const harga = parseInt(select.options[select.selectedIndex]?.getAttribute('data-harga')) || 0;

            const subtotal = harga * qty;
            row.querySelector('.subtotal-label').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
            row.querySelector('.subtotal-input').value = subtotal;

            updateGrandTotal();
        }

        function updateGrandTotal() {
            let total = 0;
            document.querySelectorAll('.subtotal-input').forEach(input => {
                total += parseInt(input.value) || 0;
            });

            const formatted = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
            document.getElementById('total_bayar_display').value = formatted;
            document.getElementById('total_bayar_input').value = total;
        }
    </script>
</body>

</html>