<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../../login.php?pesan=belum_login");
    exit();
}

$aset_result = mysqli_query($conn, "SELECT * FROM t_aset WHERE stok > 0");
$list_aset = [];
while ($row = mysqli_fetch_assoc($aset_result)) {
    $list_aset[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi Sewa - Sanggar Lentera</title>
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
            <h3 class="h5 fw-bold mb-1">Tambah Transaksi Sewa</h3>
            <p class="text-muted small mb-0">Silakan isi formulir di bawah ini untuk menambah transaksi sewa baru.</p>
        </div>

        <form action="sewa_aksi.php" method="POST">
            <input type="hidden" name="aksi" value="simpan">

            <h4 class="h6 fw-semibold text-secondary mb-3">Informasi Transaksi</h4>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Nama Penyewa</label>
                    <input type="text" name="nama_penyewa" class="form-control form-control-sm" placeholder="Nama Penyewa" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Total Bayar</label>
                    <input type="text" id="total_bayar_display" name="total_bayar_view" class="form-control form-control-sm bg-light fw-semibold" value="Rp 0" readonly>
                    <input type="hidden" name="total_bayar" id="total_bayar_input" value="0">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Tanggal Sewa</label>
                    <input type="date" name="tgl_sewa" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm" required>
                        <option value="Belum Kembali">Belum Kembali</option>
                        <option value="Kembali">Sudah Kembali</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small">Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Nomor HP</label>
                    <input type="tel" name="no_hp" class="form-control form-control-sm" placeholder="Masukkan Nomor HP" required>
                </div>
            </div>

            <div class="p-3 rounded-4 border mb-3" style="background-color: #fafaf9;">
                <div class="table-responsive">
                    <table class="table table-bordered bg-white align-middle mb-2" id="tabelAset">
                        <thead>
                            <tr>
                                <th>Nama Aset</th>
                                <th style="width: 100px;">Qty</th>
                                <th style="width: 160px;">Subtotal</th>
                                <th style="width: 60px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="itemRows"></tbody>
                    </table>
                </div>
                <button type="button" onclick="addRow()" class="btn btn-sm btn-light border btn-modern px-3">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Aset
                </button>
            </div>

            <div class="d-flex justify-content-end mb-3">
                <div class="fw-bold fs-6">
                    Total: <span id="grandTotalLabel">Rp 0</span>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="sewa.php" class="btn btn-sm btn-secondary btn-modern px-4 py-2">BATAL</a>
                <button type="submit" class="btn btn-sm btn-success btn-modern px-4 py-2">SIMPAN</button>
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
                options += `<option value="${aset.id_aset}" data-harga="${aset.harga_sewa}">${aset.nama_aset} (Stok: ${aset.stok})</option>`;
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
            document.getElementById('grandTotalLabel').innerText = formatted;

            const displayTotal = document.getElementById('total_bayar_display');
            if (displayTotal) {
                displayTotal.value = formatted;
            }
            document.getElementById('total_bayar_input').value = total;
        }

        addRow();
    </script>
</body>

</html>