<?php
require_once 'anatomykoneksi.php';
require_once 'func\function.php';

$stmt  = $pdo->query("SELECT * FROM Items");
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Item Toko Hoenn</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        .header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        h2 { color: #333; margin: 0; }
        .btn-tambah { background-color: #198754; color: #fff; padding: 10px 16px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .btn-tambah:hover { background-color: #157347; }
        .alert-sukses { background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #0d6efd; color: #ffffff; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <div class="header-bar">
        <h2>Katalog Item Toko Hoenn</h2>
        <a href="tambahbarang.php" class="btn-tambah">+ Tambah Barang</a>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'sukses'): ?>
        <div class="alert-sukses">Barang baru berhasil ditambahkan ke katalog!</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Item</th>
                <th>Kategori</th>
                <th>Expired</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($items) > 0): ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e((string)$item['id']) ?></td>
                        <td><?= e($item['namaitem']) ?></td>
                        <td><?= e($item['kategori']) ?></td>
                        <td><?= e($item['expired']) ?></td>
                        <td><?= e((string)$item['stok']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data item.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>