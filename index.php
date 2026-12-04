<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php'; // Mengambil konfigurasi koneksi

// 1. Pengaturan Pagination
$batas = 10; // Jumlah data per halaman
$halaman = isset($_GET['halaman']) ? (int) $_GET['halaman'] : 1;
if ($halaman < 1) {
    $halaman = 1;
}
$awal_data = ($halaman - 1) * $batas;

// 2. Hitung total seluruh data produk untuk menentukan jumlah halaman
$query_total = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM produk');
$data_total = mysqli_fetch_assoc($query_total);
$total_data = (int) $data_total['total'];
$total_halaman = ceil($total_data / $batas);

// 3. Query mengambil data produk sesuai batas halaman (LIMIT)
$sql = "SELECT p.id_produk, p.nama_produk, p.harga, p.stok, k.nama_kategori
        FROM produk AS p
        INNER JOIN kategori AS k ON k.id_kategori = p.id_kategori
        ORDER BY p.id_produk
        LIMIT $awal_data, $batas";

$hasil = mysqli_query($koneksi, $sql);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Produk</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f5f6f8;
            color: #1f2937;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 32px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }
        h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #111827;
        }
        .nav-menu {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            color: #374151;
            transition: all 0.15s ease;
        }
        .btn:hover {
            background-color: #f3f4f6;
            border-color: #9ca3af;
        }
        .btn-primary {
            background-color: #1f2937;
            color: #ffffff;
            border-color: #1f2937;
        }
        .btn-primary:hover {
            background-color: #111827;
            border-color: #111827;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f9fafb;
            color: #374151;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            text-align: left;
            padding: 12px 14px;
            border-top: 1px solid #e5e7eb;
            border-bottom: 2px solid #e5e7eb;
        }
        td {
            padding: 12px 14px;
            font-size: 14px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }
        tbody tr:hover {
            background-color: #f9fafb;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .aksi-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-sm {
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 4px;
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            color: #374151;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-sm:hover {
            background-color: #f3f4f6;
        }
        .btn-hapus:hover {
            border-color: #9ca3af;
            color: #111827;
            background-color: #e5e7eb;
        }
        .pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 8px;
            font-size: 13px;
            color: #6b7280;
        }
        .pagination {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }
        .page-link {
            padding: 6px 11px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            text-decoration: none;
            color: #374151;
            background-color: #ffffff;
            font-size: 13px;
        }
        .page-link:hover {
            background-color: #f3f4f6;
        }
        .page-link.active {
            background-color: #1f2937;
            color: #ffffff;
            border-color: #1f2937;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-bar">
            <h1>Daftar Produk</h1>
            <div class="nav-menu">
                <a href="tambah.php" class="btn btn-primary">+ Tambah Produk</a>
                <a href="pelanggan.php" class="btn">Data Pelanggan</a>
                <a href="jenis_pelanggan.php" class="btn">Jenis Pelanggan</a>
                <a href="logout.php" class="btn" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-right">Harga</th>
                    <th class="text-center">Stok</th>
                    <th style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = $awal_data + 1;
                while ($baris = mysqli_fetch_assoc($hasil)): 
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= e($baris['nama_produk']) ?></td>
                    <td><?= e($baris['nama_kategori']) ?></td>
                    <td class="text-right">Rp <?= e(number_format((float) $baris['harga'], 0, ',', '.')) ?></td>
                    <td class="text-center"><?= e($baris['stok']) ?></td>
                    <td>
                        <div class="aksi-group">
                            <a href="edit.php?id=<?= e($baris['id_produk']) ?>" class="btn-sm">Edit</a>
                            <form method="post" action="hapus.php" style="margin:0;" onsubmit="return confirm('Yakin hapus produk ini?')">
                                <input type="hidden" name="id" value="<?= e($baris['id_produk']) ?>">
                                <button type="submit" class="btn-sm btn-hapus">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php if ($total_data === 0): ?>
            <p class="text-center" style="color: #6b7280;">Belum ada produk.</p>
        <?php else: ?>
            <div class="pagination-wrap">
                <div>
                    Menampilkan halaman <strong><?= $halaman ?></strong> dari <strong><?= $total_halaman ?></strong> (Total <?= $total_data ?> data)
                </div>
                <div class="pagination">
                    <?php if ($halaman > 1): ?>
                        <a href="?halaman=<?= $halaman - 1 ?>" class="page-link">&laquo; Sebelumnya</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                        <?php if ($i === $halaman): ?>
                            <span class="page-link active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?halaman=<?= $i ?>" class="page-link"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($halaman < $total_halaman): ?>
                        <a href="?halaman=<?= $halaman + 1 ?>" class="page-link">Selanjutnya &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
