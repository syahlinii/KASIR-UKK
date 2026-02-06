<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

if ($_SESSION['role'] != 'petugas') {
    header("Location: ../../auth/login.php");
    exit;
}

$produk = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Kasir - Aplikasi Kasir</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Kasir Petugas</h2>
                <p>Sistem Manajemen</p>
            </div>

            <ul class="sidebar-menu">
                <li><a href="../dashboard.php"><span class="menu-icon">📊</span>Dashboard</a></li>
                <li><a href="../produk/index.php"><span class="menu-icon">📦</span>Data Produk</a></li>
                <li><a href="index.php" class="active"><span class="menu-icon">💳</span>Transaksi</a></li>
                <li><a href="#"><span class="menu-icon">📈</span>Laporan</a></li>
            </ul>

            <div class="sidebar-footer">
                <a href="../../auth/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="topbar-title">Transaksi Kasir</div>
                <div class="topbar-user">
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?></div>
                    <div class="user-info">
                        <p class="user-name"><?php echo $_SESSION['nama']; ?></p>
                        <p class="user-role">Petugas Kasir</p>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Form Card -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Transaksi Penjualan</h3>
                    </div>

    <form action="proses.php" method="POST" style="padding: 30px;">
                        <!-- Pilih Customer -->
                        <div class="form-group" style="margin-bottom: 25px;">
                            <label for="customer_id" style="display: block; font-weight: 600; color: #334155; margin-bottom: 8px; font-size: 14px;">
                                👤 Pilih Customer (Pembeli)
                            </label>
                            <select id="customer_id" name="customer_id" required style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s; box-sizing: border-box;">
                                <option value="">-- Pilih Customer --</option>
                                <?php 
                                $customers = mysqli_query($conn, "SELECT user_id, nama FROM user WHERE role='user' ORDER BY nama ASC");
                                while ($c = mysqli_fetch_assoc($customers)) { ?>
                                    <option value="<?= $c['user_id']; ?>">
                                        <?= $c['nama']; ?> (ID: <?= $c['user_id']; ?>)
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="produk_id">Pilih Produk</label>
                            <select id="produk_id" name="produk_id" required onchange="updateHarga()">
                                <option value="">-- Pilih Produk --</option>
                                <?php 
                                $produk_reset = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");
                                while ($p = mysqli_fetch_assoc($produk_reset)) { ?>
                                    <option value="<?= $p['produk_id']; ?>" data-harga="<?= $p['harga']; ?>" data-stok="<?= $p['stok']; ?>">
                                        <?= $p['nama_produk']; ?> - Rp <?= number_format($p['harga']); ?> (Stok: <?= $p['stok']; ?> pcs)
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="harga">Harga Satuan</label>
                                <input type="text" id="harga" placeholder="Rp 0" readonly style="background-color: #f5f5f5;">
                            </div>

                            <div class="form-group">
                                <label for="qty">Jumlah (Qty)</label>
                                <input type="number" id="qty" name="qty" placeholder="Masukkan jumlah" min="1" required onchange="hitungTotal()" oninput="hitungTotal()">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="total">Total Harga</label>
                            <input type="text" id="total" placeholder="Rp 0" readonly style="background-color: #f5f5f5; font-size: 16px; font-weight: bold; color: #16a34a;">
                        </div>
                        <div style="display: flex; gap: 15px; margin-top: 30px;">
                            <button type="submit" name="bayar" class="btn btn-primary" style="flex: 1;">
                                💳 Proses Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update harga saat produk dipilih
        function updateHarga() {
            const select = document.getElementById('produk_id');
            const selected = select.options[select.selectedIndex];
            const harga = selected.getAttribute('data-harga');
            const stok = selected.getAttribute('data-stok');
            
            if (harga) {
                document.getElementById('harga').value = 'Rp ' + parseInt(harga).toLocaleString('id-ID');
                document.getElementById('qty').max = stok;
                document.getElementById('qty').value = 1;
                hitungTotal();
            }
        }

        // Hitung total harga
        function hitungTotal() {
            const select = document.getElementById('produk_id');
            const selected = select.options[select.selectedIndex];
            const harga = parseInt(selected.getAttribute('data-harga')) || 0;
            const qty = parseInt(document.getElementById('qty').value) || 0;
            const total = harga * qty;
            
            document.getElementById('total').value = 'Rp ' + total.toLocaleString('id-ID');
        }
    </script>

</body>
</html>
