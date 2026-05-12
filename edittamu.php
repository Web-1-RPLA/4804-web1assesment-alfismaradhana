<?php
include 'koneksi(1).php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM hotel WHERE id=$id");
$data = mysqli_fetch_assoc($query);
?>
<title>4904 607062530012 Alfi Smaradhana</title>
<h2>Edit Data tamu</h2>

<form method="POST" action="Tambahtamu.php">
    Nama<br>
    <input type="text" name="nama"><br>

    No.ktp:<br>
    <input type="text" name="no_ktp"><br>

    No HP:<br>
    <input type="text" name="no_hp"><br>
    Alamat<br>
    <input type="text" name="Alamat"><br>

    <button type="submit">Simpan Tamu</button>
    <a href="index(2).php">batal</a>
    
</center>
</form>
   
<
<?php
if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    mysqli_query($conn, "UPDATE berita 
                         SET judul='$judul', isi='$isi' 
                         WHERE id=$id");

    header("Location: kategori.php?kategori=Olahraga");
}