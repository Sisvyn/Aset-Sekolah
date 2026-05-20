<?php
include 'koneksi.php';

if(isset($_POST['submit'])){

    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi_barang'];

    mysqli_query($conn, "INSERT INTO aset VALUES(
        '',
        '$nama',
        '$jumlah',
        '$kondisi'
    )");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Tambah Aset</h2>

    <form method="POST">
        <input type="text" name="nama_barang" placeholder="Nama Barang" required>


        <input type="number" name="jumlah" placeholder="Jumlah" required>

        <input type="text" name="kondisi_barang" placeholder="Kondisi Barang" required>

        <button type="submit" name="submit">Simpan</button>
    </form>
</div>

</body>
</html>