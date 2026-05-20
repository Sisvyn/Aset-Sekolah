<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM aset WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){

    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi_barang'];

    mysqli_query($conn, "UPDATE aset SET
        nama_barang='$nama',
        jumlah='$jumlah',
        kondisi_barang='$kondisi'
        WHERE id='$id'
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Aset</h2>

    <form method="POST">

        <input type="text" name="nama_barang"
        value="<?= $row['nama_barang']; ?>" required>

        <input type="number" name="jumlah"
        value="<?= $row['jumlah']; ?>" required>

        <input type="text" name="kondisi_barang"
        value="<?= $row['kondisi_barang']; ?>" required>

        <button type="submit" name="submit">Update</button>
    </form>
</div>

</body>
</html>