<?php
include '../koneksi.php';

$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$stok = $_POST['stok'];
$harga = $_POST['harga'];
$id_kategori = $_POST['id_kategori'];

$query = mysqli_query($koneksi, "INSERT INTO barang
(kode_barang, nama_barang, stok, harga, id_kategori)
VALUES
('$kode_barang','$nama_barang','$stok','$harga','$id_kategori')");

if($query){
    header("Location: ../pages/barang/");
}else{
    echo "Data gagal disimpan!";
}
?>