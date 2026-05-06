<?php
include 'config/database.php';

$data = mysqli_query ($conn, "SELECT * FROM barang ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body{
            font : Arial;
            margin:40px;
            background:#f4f4f4;
        
        }
        h2{
            color: #333;
        }
        table{
            width : 100%;
            border-collapse: collapse;
            background: white;
            
        }
        table,th,td{
            border: 1px solid #ccc;
        }
        th {
            Background : #007bff;
            color: white;
            padding:10px
        }
        td{
            padding : 10px;
            text-align: center;
        }
        a{
            text-decoration: none;
        }
        .tombol{
            padding:8px 12px;
            color:black;
            border-radius:5px;
            display:inline-block;
            margin-right:5px;
        }
        .create{
            background : green;
        }
        .edit{
            background: orange;
        }
        .delete{
            background: red;
        }
        </style>
        </head>
    <body>
<h2>CRUD data barang</h2>

<br>
<a href="create.php" class="tombol tambah">+ Tambah Barang</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Lokasi</th>
        <th>Created At</th>
        <th>Aksi</th>
</tr>
<?php
$no = 1;
while($row = mysqli_fetch_assoc($data)) {
?>
 <tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_barang']; ?></td>
    <td><?= $row['kategori']; ?></td>
    <td><?= $row['jumlah']; ?></td>
    <td>Rp <?= number_format($row['harga'],2,',','.'); ?></td>
    <td><?= $row['lokasi']; ?></td>
    <td><?= $row['created_at']; ?></td>
    <td>
        <a class="tombol edit" href="edit.php?id=<?= $row['id']; ?>">Edit</a>
        <br><br>
        <a class="tombol delete" 
        href="delete.php?id=<?= $row['id']; ?>"onclick="return confirm('Yakin ingin hapus data?')">Hapus
        </a>   
    </td>
</tr>
    <?php }
?>
</table>
</body>
</html>