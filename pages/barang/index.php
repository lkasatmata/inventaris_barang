<?php
include '../../koneksi.php';

$query = mysqli_query($koneksi, "
SELECT barang.*, kategori.nama_kategori
FROM barang
LEFT JOIN kategori
ON barang.id_kategori = kategori.id_kategori
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Data Barang</h2>

    <a href="tambah.php" class="btn btn-primary">
        + Tambah Barang
    </a>

    </div>

    <hr>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;

        while($row = mysqli_fetch_assoc($query)){
        ?>

        <tr>

            <td><?= $no++; ?></td>
            <td><?= $row['kode_barang']; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['stok']; ?></td>
            <td>Rp <?= number_format($row['harga'],0,',','.'); ?></td>
            <td><?= $row['nama_kategori']; ?></td>
            <td>
                <a href="../../proses/hapus_barang.php?id=<?= $row['id_barang']; ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
                </a>
            </td>

        </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>