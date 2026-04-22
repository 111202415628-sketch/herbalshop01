<?php session_start(); if(!isset($_SESSION['login'])) header('Location:index.php'); include '../koneksi.php'; ?>
<h2>Dashboard</h2>
<a href="tambah.php">Tambah Produk</a> | <a href="logout.php">Logout</a>
<table border="1" cellpadding="10">
<tr><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
<?php
$data=mysqli_query($conn,"SELECT * FROM produk");
while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['harga']; ?></td>
<td>
<a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a> |
<a href="hapus.php?id=<?php echo $d['id']; ?>">Hapus</a>
</td>
</tr>
<?php } ?>
</table>