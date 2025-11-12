<?php
include_once 'koneksi.php';
$db = new database(); // Membuat objek database

$username = $_POST['username'];
$password = $_POST['password'];

if ($db->login($username, $password)) {
    // Login berhasil, arahkan ke halaman utama
    header("location:halaman_barang.php");
} else {
    // Login gagal
    header("location:index.php?pesan=gagal");
}
?>
