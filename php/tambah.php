<?php
require 'config.php';


if ($_POST) {
$nama = $_POST['nama'];
$jenis = $_POST['jenis'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];


$conn->query("INSERT INTO sembako (nama_barang, jenis_barang, harga_barang, stok_barang) VALUES ('$nama','$jenis','$harga','$stok')");
header('Location: index.php');
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Tambah Barang</h2>
<form method="POST">
Nama: <input type="text" name="nama" required><br>
Jenis: <input type="text" name="jenis" required><br>
Harga: <input type="number" name="harga" required><br>
Stok: <input type="number" name="stok" required><br>
<button type="submit">Simpan</button>
</form>
</body>
</html>