<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama_barang'];
$jumlah = $_POST['jumlah'];
$kondisi = $_POST['kondisi'];

mysqli_query($conn,"UPDATE inventaris SET 
    nama_barang='$nama',
    jumlah='$jumlah',
    kondisi='$kondisi'
WHERE id='$id'");

header("location:index.php");
?>