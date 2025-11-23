<?php

$host = 'localhost';
$user_db = 'root';
$pass_db = '';
$nama_db = 'db_toko';

$koneksi = new mysqli($host, $user_db, $pass_db, $nama_db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
} 
echo "koneksi berhasil";
$koneksi->close();

?>