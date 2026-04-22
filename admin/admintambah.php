<?php include '../koneksi.php';
if(isset($_POST['simpan'])){
$g=$_FILES['gambar']['name'];
move_uploaded_file($_FILES['gambar']['tmp_name'],"../assets/img/".$g);
mysqli_query($conn,"INSERT INTO produk VALUES(NULL,'$_POST[nama]','$_POST[deskripsi]','$_POST[harga]','$g')");
header('Location:dashboard.php');
}
?>
<form method="post" enctype="multipart/form-data">
<input name="nama" placeholder="Nama"><br>
<textarea name="deskripsi"></textarea><br>
<input name="harga" placeholder="Harga"><br>
<input type="file" name="gambar"><br>
<button name="simpan">Simpan</button>
</form>