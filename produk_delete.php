<?php
session_start();
include "config.php";

// cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$conn->query("DELETE FROM produk WHERE id=$id");

header("Location: dashboard.php");
exit;
?>
