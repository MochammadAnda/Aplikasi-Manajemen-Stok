<?php
include '../config/database.php';

$id          = $_POST['id'];
$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$kategori    = $_POST['kategori'];

// Update data barang
mysqli_query($conn, "UPDATE barang SET kode_barang='$kode_barang', nama_barang='$nama_barang', kategori='$kategori' WHERE id='$id'");

// Hapus bahan baku lama dulu
mysqli_query($conn, "DELETE FROM bahan_baku WHERE id_barang='$id'");

// Tambah bahan baku baru dari form
for ($i = 0; $i < count($_POST['kode_bahan']); $i++) {
    $kode_bahan = $_POST['kode_bahan'][$i];
    $nama_bahan = $_POST['nama_bahan'][$i];
    mysqli_query($conn, "INSERT INTO bahan_baku (id_barang, kode_bahan, nama_bahan) VALUES ('$id', '$kode_bahan', '$nama_bahan')");
}

header("Location: ../index.php");
exit;
