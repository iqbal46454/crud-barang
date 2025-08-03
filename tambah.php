<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post">
        <h2>Tambah Barang</h2>
        <label for="nama">Nama Barang:</label>
        <input type="text" name="nama" id="nama" required>

        <label for="harga">Harga:</label>
        <input type="number" name="harga" id="harga" required>

        <label for="stok">Stok:</label>
        <input type="number" name="stok" id="stok" required>

        <input type="submit" name="simpan" value="Simpan">
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];
        mysqli_query($koneksi, "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama', '$harga', '$stok')");
        echo "<p style='text-align:center;margin-top:20px;'>Data berhasil ditambahkan. <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>
</html>
