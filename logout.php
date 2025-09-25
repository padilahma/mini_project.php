<?php
session_start();
session_destroy(); // hapus semua session
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Logout - Dashboard Produk Skincare</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 90%;
            max-width: 400px;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        h2 {
            margin: 0 0 10px;
            color: #333;
        }
        p {
            color: #555;
            font-size: 15px;
        }
        .emoji {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .btn-login {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #2196F3;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-login:hover {
            background: #1976D2;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="emoji">👋</div>
    <h2>Anda telah Logout</h2>
    <p>Terima kasih sudah menggunakan Dashboard Produk Skincare dan Makeup.</p>
    <a href="login.php" class="btn-login">🔑 Login Kembali</a>
</div>
</body>
</html>
