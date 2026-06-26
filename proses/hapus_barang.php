<?php
include '../koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");

if($query){
    header("Location: ../pages/barang/");
}else{
    echo "Data gagal dihapus!";
}
?>