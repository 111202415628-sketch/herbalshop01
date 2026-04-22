<?php include '../koneksi.php';
$id=$_GET['id'];
$d=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'"));
if(isset($_POST['u'])){
mysqli_query($conn,"UPDATE produk SET nama='$_POST[nama]',deskripsi='$_POST[deskripsi]',harga='$_POST[harga]' WHERE id='$id'");
header('Location:dashboard.php');}
?>
<form method="post">
<input name="nama" value="<?php echo $d['nama']; ?>"><br>
<textarea name="deskripsi"><?php echo $d['deskripsi']; ?></textarea><br>
<input name="harga" value="<?php echo $d['harga']; ?>"><br>
<button name="u">Update</button>
</form>