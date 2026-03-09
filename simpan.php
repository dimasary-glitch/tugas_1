<?php
include 'koneksi.php';

$nama = $_POST['nama_barang'];
$jumlah = $_POST['jumlah'];
$kondisi = $_POST['kondisi'];

mysqli_query($conn,"INSERT INTO inventaris VALUES('', '$nama', '$jumlah', '$kondisi')");

header("location:index.php");
?>  