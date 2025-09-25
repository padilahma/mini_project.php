<?php
session_start();
include "config.php";

// cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM produk WHERE id=$id");
$produk = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $nama = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stock = $_POST['stock'];

    $sql = "UPDATE produk SET 
                nama_produk='$nama', 
                kategori='$kategori', 
                harga='$harga', 
                stock='$stock' 
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="form-container">
    <h2>Edit Produk</h2>
    <form method="post">
        <input type="text" name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
        <input type="text" name="kategori" value="<?= htmlspecialchars($produk['kategori']) ?>" required>
        <input type="number" name="harga" value="<?= $produk['harga'] ?>" required>
        <input type="number" name="stock" value="<?= $produk['stock'] ?>" required>
        <button type="submit" name="update" class="btn">Update</button>
    </form>
</div>
</body>
</html>
