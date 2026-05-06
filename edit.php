<?php
include 'config/database.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'"
);
$row = mysqli_fetch_assoc($data);
if(isset($_POST['update'])){
    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $jumlah      = $_POST['jumlah'];
    $harga       = $_POST['harga'];
    $lokasi      = $_POST['lokasi'];
    $update = mysqli_query($conn,"UPDATE barang SET nama_barang='$nama_barang',kategori='$kategori',jumlah='$jumlah',harga='$harga',lokasi='$lokasi' WHERE id='$id'");
    if($update){
        header("Location: index.php");
    } else {
        echo "Gagal update data";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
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
            background: orange;
            color: white;
            border: none;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Barang</h2>
    <form method="POST">
        <label>Nama Barang</label>
        <input type="text"
        name="nama_barang"
        value="<?= $row['nama_barang']; ?>"
        required>
        
        <label>Kategori</label>
        <input type="text"
        name="kategori"
        value="<?= $row['kategori']; ?>"
        required>

        <label>Jumlah</label>
        <input type="number"
        name="jumlah"
        value="<?= $row['jumlah']; ?>"
        required>

        <label>Harga</label>
        <input type="number"
        step="0.01"
        name="harga"
        value="<?= $row['harga']; ?>"
        required>
        <label>Lokasi</label>
        <input type="text"
               name="lokasi"
               value="<?= $row['lokasi']; ?>"
               required>
        <button type="submit" name="update">Update
        </button>
    </form>
</div>
</body>
</html>