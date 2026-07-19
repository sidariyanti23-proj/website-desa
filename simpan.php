<?php
include "koneksi.php";

$nama = $_POST['nama_desa'];
$kecamatan = $_POST['kecamatan'];
$domain = $_POST['domain'];
$aktif = $_POST['tanggal_aktif'];
$kedaluwarsa = $_POST['tanggal_kedaluwarsa'];

mysqli_query($conn, "INSERT INTO desa
(nama_desa, kecamatan, domain, tanggal_aktif, tanggal_kedaluwarsa)
VALUES
('$nama','$kecamatan','$domain','$aktif','$kedaluwarsa')");

header("Location: index.php?page=data_desa");
?>