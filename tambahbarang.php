<?php
require_once 'anatomykoneksi.php';
require_once 'func\function.php';

$error = "";

// Cek jika tombol Simpan ditekan (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaitem = trim($_POST['namaitem'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $expired  = trim($_POST['expired'] ?? '');
    $stok     = (int) ($_POST['stok'] ?? 0);

    // Validasi sederhana agar tidak ada kolom kosong
    if ($namaitem === '' || $kategori === '' || $expired === '') {
        $error = "Nama item, kategori, dan expired wajib diisi!";
    } else {
        try {
            $sql  = "INSERT INTO Items (namaitem, kategori, expired, stok) VALUES (:namaitem, :kategori, :expired, :stok)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':namaitem' => $namaitem,
                ':kategori' => $kategori,
                ':expired'  => $expired,
                ':stok'     => $stok,
            ]);

            // Kembali ke index.php dengan status sukses
            header("Location: index.php?status=sukses");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Toko Hoenn</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        .container { max-width: 500px; background: #fff; padding: 25px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .btn { padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-simpan { background-color: #0d6efd; color: white; }
        .btn-batal { background-color: #6c757d; color: white; margin-left: 8px; }
        .alert-error { background: #f8d7da; color: #842029; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Barang Baru</h2>

    <?php if ($error !== ""): ?>
        <div class="alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="namaitem">Nama Item</label>
            <input type="text" id="namaitem" name="namaitem" placeholder="Contoh: Potion" value="<?= e($_POST['namaitem'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" placeholder="Contoh: Medicine" value="<?= e($_POST['kategori'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="expired">Expired</label>
            <input type="text" id="expired" name="expired" placeholder="Contoh: Tidak Ada EXP! atau 7 Hari" value="<?= e($_POST['expired'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" value="<?= e((string)($_POST['stok'] ?? 0)) ?>" required>
        </div>

        <button type="submit" class="btn btn-simpan">Simpan Barang</button>
        <a href="index.php" class="btn btn-batal">Batal</a>
    </form>
</div>

</body>
</html>