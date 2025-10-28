<?php
include '../config/database.php';

$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$kategori    = $_POST['kategori'];

mysqli_query($conn, "INSERT INTO barang (kode_barang, nama_barang, kategori) VALUES ('$kode_barang', '$nama_barang', '$kategori')");
$id_barang = mysqli_insert_id($conn);

// Simpan bahan baku
if (!empty($_POST['kode_bahan'])) {
    for ($i = 0; $i < count($_POST['kode_bahan']); $i++) {
        $kode_bahan = $_POST['kode_bahan'][$i];
        $nama_bahan = $_POST['nama_bahan'][$i];
        mysqli_query($conn, "INSERT INTO bahan_baku (id_barang, kode_bahan, nama_bahan) VALUES ('$id_barang', '$kode_bahan', '$nama_bahan')");
    }
}

header("Location: ../index.php");
exit;
