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
    <title>Tambah Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 0;
        }
        .form-container {
            width: 90%;
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        h2 {
            margin-top: 0;
            color: #333;
            text-align: center;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 6px;
            font-size: 14px;
        }
        form input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover {
            background: #43a047;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #2196F3;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Tambah Produk</h2>
    <?php if($err): ?><div class="error"><?= $err ?></div><?php endif; ?>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <input type="text" name="kategori" placeholder="Kategori" required>
        <input type="number" step="0.01" name="harga" placeholder="Harga" required>
        <input type="number" name="stock" placeholder="Stock" required>
        <button type="submit">Simpan</button>
    </form>
    <a href="index.php" class="back-link">⬅ Kembali ke Dashboard</a>
</div>
</body>
</html>
