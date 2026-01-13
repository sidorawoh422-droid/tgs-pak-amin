<?php
require 'config.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM sembako WHERE id=$id")->fetch_assoc();


if ($_POST) {
$nama = $_POST['nama'];
$jenis = $_POST['jenis'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$conn->query("UPDATE sembako SET nama_barang='$nama', jenis_barang='$jenis', harga_barang='$harga', stok_barang='$stok' WHERE id=$id");
header('Location: index.php');
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Edit Barang</h2>
<form method="POST">
Nama: <input type="text" name="nama" value="<?= $data['nama_barang'] ?>" required><br>
Jenis: <input type="text" name="jenis" value="<?= $data['jenis_barang'] ?>" required><br>
Harga: <input type="number" name="harga" value="<?= $data['harga_barang'] ?>" required><br>
Stok: <input type="number" name="stok" value="<?= $data['stok_barang'] ?>" required><br>
<button type="submit">Update</button>
</form>
</body>
</html>