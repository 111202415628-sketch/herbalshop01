<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Toko Herbal</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>
<button class="toggle" onclick="toggleMode()">🌓</button>
<h1>Toko Herbal</h1>
<div class="container">
<?php
$data = mysqli_query($conn,"SELECT * FROM produk");
while($d = mysqli_fetch_array($data)){
?>
<div class="card">
<img src="assets/img/<?php echo $d['gambar']; ?>">
<h3><?php echo $d['nama']; ?></h3>
<p>Rp <?php echo number_format($d['harga']); ?></p>
<a href="detail.php?id=<?php echo $d['id']; ?>">Detail</a>
</div>
<?php } ?>
</div>
</body>
</html>