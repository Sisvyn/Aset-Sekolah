<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM aset");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Aset Sekolah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h1>Manajemen Aset Kantor Sekolah</h1>

    <a href="tambah.php" class="btn">+ Tambah Data</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while($row = mysqli_fetch_assoc($data)){
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['kondisi_barang']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return konfirmasiHapus()">Hapus</a>
            </td>
        </tr>

        <?php } ?>
    </table>
</div>

<script src="js/script.js"></script>
</body>
</html>