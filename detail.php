<?php include 'koneksi.php';
$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'"));
?>
<link rel="stylesheet" href="style.css">
<h2><?php echo $d['nama']; ?></h2>
<img src="assets/img/<?php echo $d['gambar']; ?>" width="250">
<p><?php echo $d['deskripsi']; ?></p>
<p>Rp <?php echo number_format($d['harga']); ?></p>
<a href="index.php">Kembali</a>