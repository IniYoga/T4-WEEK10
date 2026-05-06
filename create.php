<?php
include 'config/database.php';
if(isset($_POST['simpan'])){
    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $jumlah      = $_POST['jumlah'];
    $harga       = $_POST['harga'];
    $lokasi      = $_POST['lokasi'];
    $query = "INSERT INTO barang(nama_barang, kategori, jumlah, harga, lokasi) VALUES ('$nama_barang', '$kategori', '$jumlah', '$harga', '$lokasi')";
    $insert = mysqli_query($conn, $query);

    if($insert){
        header("Location: index.php");
    } else {
        echo "Gagal menambahkan data";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
            background: #f4f4f4;
        }
        .container {
            width: 500px;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        button {
            padding: 10px 15px;
            background: green;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Barang</h2>
    <form method="POST">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required>
        <label>Kategori</label>
        <input type="text" name="kategori" required>
        <label>Jumlah</label>
        <input type="number" name="jumlah" required>
        <label>Harga</label>
        <input type="number" step="0.01" name="harga" required>
        <label>Lokasi</label>
        <input type="text" name="lokasi" required>
        <button type="submit" name="simpan">Simpan
        </button>
</form>
</div>
</body>
</html>