<!DOCTYPE html>
<html>
<head>
    <title>4904 607062530012 Alfi Smaradhana</title>
</head>
<body>

<h2>Tambah Kamar</h2>

<form method="POST" action="kamar.php">

    Nomor Kamar<br>
    <input type="text" name="nomor"><br>

    Tipe kamar<br>
    <select name="tipe">
        <option value="1">single</option>
        <option value="2">double</option>
    </select><br>
    
    Harga per malam<br>
    <input type="text" name="harga"><br>


    <button type="submit">Simpan kamar</button>
    <a href="kamar.php">kembali</a>

</form>

</body>
</html>