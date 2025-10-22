<!DOCTYPE html>
<html>
<head>
    <title>Membuat CRUD Dengan PHP Dan MySQL</title>
     <style>
        body {
            font-family: Arial, sans-serif;
        }

        /* Header */
        h2 {
            text-align: center;
            margin-bottom: 0;
        
        }
        h3 {
            text-align: center;
            margin-top: 5px;
            background-color: #7ec8c8;
        }

        /* Navigation bar */
        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #7ec8c8;
        }

        li {
            float: left;
        }

        li a, .dropbtn {
            display: inline-block;
            color: #000;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        li a:hover, .dropdown:hover .dropbtn {
            background-color: #5fb0b0;
            color: white;
        }

        li.dropdown {
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 200px;
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        /* Tabel data */
        table {
            border-collapse: collapse;
            width: 60%;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #999;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        a {
            text-decoration: none;
            color: blue;
        }

        .tambah {
            margin-top: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>
<title>Membuat CRUD Dengan PHP Dan MySQL - Menampilkan data dari database</title>
    <link rel="stylesheet" type="text/css" href="style.css">

    <div class="judul">
    <h1>Membuat CRUD Dengan PHP Dan MySQL</h1>
    <h2>Menampilkan data dari database</h2>
</div>

<!-- Navigation Bar -->
<ul>
    <li><a href="#">Home</a></li>
    <li class="dropdown">
        <a href="#" class="dropbtn">Data Master</a>
        <div class="dropdown-content">
            <a href="#">Data User</a>
            <a href="#">Data Barang</a>
            <a href="#">Data Customer</a>
            <a href="#">Data Supplier</a>
        </div>
    </li>

    <li class="dropdown">
        <a href="#" class="dropbtn">Data Transaksi</a>
        <div class="dropdown-content">
            <a href="#">Transaksi Pembelian</a>
            <a href="#">Transaksi Penjualan</a>
        </div>
    </li>

    <li class="dropdown">
        <a href="#" class="dropbtn">Laporan</a>
        <div class="dropdown-content">
            <a href="#">Laporan Data Barang</a>
            <a href="#">Laporan Data Customer</a>
            <a href="#">Laporan Data Supplier</a>
            <a href="#">Laporan Transaksi Pembelian</a>
            <a href="#">Laporan Transaksi Penjualan</a>
        </div>
    </li>
</ul>

<!-- Isi Halaman -->
<a class="tombol" href="input.php">+ Tambah Data Baru</a>

<h4>Data user</h4>
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Pekerjaan</th>
        <th>Opsi</th>
    </tr>
   <?php
include "koneksi.php";
$query_mysql = mysqli_query($koneksi, "SELECT * FROM user");
$nomor = 1;
while ($data = mysqli_fetch_array($query_mysql)) {
?>
    <tr>
        <td><?php echo $nomor++; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['alamat']; ?></td>
        <td><?php echo $data['pekerjaan']; ?></td>
        <td>
            <a class="edit" href="edit.php?id=<?php echo $data['id']; ?>">Edit</a> |
            <a class="hapus" href="hapus.php?id=<?php echo $data['id']; ?>">Hapus</a>
        </td>
    </tr>
<?php } ?>
</table>
</body>
</html>
