<?php
session_start();
include "config.php";

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil keyword pencarian jika ada
$keyword = isset($_GET['keyword']) ? $conn->real_escape_string($_GET['keyword']) : "";

// Query produk dengan pencarian
if ($keyword != "") {
    $sql = "SELECT * FROM produk 
            WHERE nama_produk LIKE '%$keyword%' 
               OR kategori LIKE '%$keyword%' 
            ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM produk ORDER BY id ASC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Produk Skincare</title>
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
            padding: 20px;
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
            background: #4CAF50;
            color: white;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
        }
        .btn:hover { background: #43a047; }
        .logout { color: #e53935; }
        /* Pencarian */
        .search-box {
            margin: 15px 0;
            display: flex;
            gap: 8px;
        }
        .search-input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        .btn-search {
            padding: 8px 14px;
            background: #2196F3;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-search:hover { background: #1976D2; }
        .btn-reset {
            padding: 8px 14px;
            background: #e53935;
            color: #fff;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        table th, table td {
            border: 1px solid #eee;
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }
        table th {
            background: #f1f1f1;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .btn-edit {
            padding: 5px 10px;
            background: #03a9f4;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-hapus {
            padding: 5px 10px;
            background: #f44336;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-edit:hover { background: #0288d1; }
        .btn-hapus:hover { background: #d32f2f; }
    </style>
</head>
<body>
<div class="container">
    <h2>Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <p><a href="logout.php" class="logout">Logout</a></p>

    <h3>Daftar Produk</h3>
    <a href="produk_add.php" class="btn">+ Tambah Produk Baru</a>

    <!-- Form pencarian -->
    <form method="get" action="" class="search-box">
        <input type="text" name="keyword" placeholder="Cari produk..." 
               value="<?= htmlspecialchars($keyword) ?>" class="search-input">
        <button type="submit" class="btn-search">Cari</button>
        <?php if($keyword != ""): ?>
            <a href="index.php" class="btn-reset">Reset</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stock</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $no = 1;
        if ($result->num_rows > 0): 
            while($row = $result->fetch_assoc()): 
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td>Rp<?= number_format($row['harga'],0,',','.') ?></td>
            <td><?= $row['stock'] ?></td>
            <td>
                <a href="produk_edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a> 
                <a href="produk_delete.php?id=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr>
            <td colspan="6">Produk tidak ditemukan</td>
        </tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
