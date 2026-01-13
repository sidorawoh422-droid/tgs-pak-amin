<?php
require 'config.php';
$result = $conn->query('SELECT * FROM sembako');
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Data Sembako</h2>
<a href="tambah.php">Tambah Barang</a>
<table>
<tr>
<th>ID</th><th>Nama</th><th>Jenis</th><th>Harga</th><th>Stok</th><th>Aksi</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nama_barang'] ?></td>
<td><?= $row['jenis_barang'] ?></td>
<td><?= $row['harga_barang'] ?></td>
<td><?= $row['stok_barang'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
<a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirmDelete()">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<script src="script.js"></script>
</body>
</html>