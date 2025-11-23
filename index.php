<?php

include ('koneksi.php');

$data_produk = [];
$pesan_error = '';

$sql = "SELECT id_produk, nama_produk, kategori, harga, stok, gambar FROM produk";

$hasil=$koneksi->query($sql);

if ($hasil->num_rows > 0) {
    while($row = $hasil->fetch_assoc()) {
        $data_produk[] = $baris;
    }
} else {
    $pesan_error = "Tidak ada data produk ditemukan.";
}  else {
    $pesan_error = "Error dalam menjalankan query: " . $koneksi->error;
}

$koneksi->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

<h1>Daftar Produk dari Database</h1>

  <table>
    <thead>
      <tr>
        <th>ID Produk</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Gambar</th>
      </tr>
    </thead>
    <tbody id="dataTabelBody">
}
elseif (!empty($data_produk)) {
      foreach ($data_produk as $produk) {
        echo ""
    </tbody>
  </table>
</body>
</html>