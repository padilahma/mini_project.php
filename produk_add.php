<?php
session_start();
include "config.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$err = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $kategori = trim($_POST['kategori']);
    $harga = floatval($_POST['harga']);
    $stock = intval($_POST['stock']);

    if ($nama == "" || $kategori == "" || $harga <= 0 || $stock < 0) {
        $err = "Semua field wajib diisi dengan benar.";
    } else {
        $stmt = $conn->prepare("INSERT INTO produk (nama_produk, kategori, harga, stock) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $nama, $kategori, $harga, $stock);
        if ($stmt->execute()) {
            header("Location: index.php"); // balik ke dashboard
            exit;
        } else {
            $err = "Gagal menambahkan produk.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        h2, h3 {
            margin-top: 0;
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            background: #2196F3;
            color: white;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
        }
        .btn:hover { background: #1976D2; }
        .btn-save {
            background: #4CAF50;
        }
        .btn-save:hover {
            background: #43a047;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            font-size: 14px;
        }
        form {
            margin-top: 20px;
        }
        form input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        .form-actions {
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Produk Skincare</h2>
    <p><a href="index.php" class="btn">⬅ Kembali ke Dashboard</a></p>

    <?php if($err): ?><div class="error"><?= $err ?></div><?php endif; ?>

    <form method="post">
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <input type="text" name="kategori" placeholder="Kategori" required>
        <input type="number" step="0.01" name="harga" placeholder="Harga (Rp)" required>
        <input type="number" name="stock" placeholder="Stock" required>

        <div class="form-actions">
            <button type="submit" class="btn btn-save">💾 Simpan Produk</button>
        </div>
    </form>
</div>
</body>
</html>
