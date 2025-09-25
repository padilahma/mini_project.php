<?php
include "config.php";

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data produk sesuai ID
$result = $conn->query("SELECT * FROM produk WHERE id=$id");
$row = $result->fetch_assoc();

// Jika form disubmit, update data
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "UPDATE produk SET 
            nama='$nama', 
            kategori='$kategori', 
            harga='$harga', 
            stok='$stok' 
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: index.php"); // kembali ke daftar produk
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
        <input type="text" name="nama" value="<?= $row['nama'] ?>" required><br><br>
        <input type="text" name="kategori" value="<?= $row['kategori'] ?>" required><br><br>
        <input type="number" name="harga" value="<?= $row['harga'] ?>" required><br><br>
        <input type="number" name="stok" value="<?= $row['stok'] ?>" required><br><br>
        <button type="submit" name="update" class="btn">Update</button>
    </form>
</div>
</body>
</html>
