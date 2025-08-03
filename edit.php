<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id=$id");
$d = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post">
        <h2>Edit Barang</h2>
        <label for="nama">Nama Barang:</label>
        <input type="text" name="nama" id="nama" value="<?= $d['nama_barang'] ?>" required>

        <label for="harga">Harga:</label>
        <input type="number" name="harga" id="harga" value="<?= $d['harga'] ?>" required>

        <label for="stok">Stok:</label>
        <input type="number" name="stok" id="stok" value="<?= $d['stok'] ?>" required>

        <input type="submit" name="update" value="Update">
    </form>

    <?php
    if (isset($_POST['update'])) {
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];
        mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', harga='$harga', stok='$stok' WHERE id=$id");
        echo "<p style='text-align:center;margin-top:20px;'>Data berhasil diupdate. <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>
</html>
