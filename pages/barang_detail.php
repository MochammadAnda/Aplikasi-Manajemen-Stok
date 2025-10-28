<?php
include '../includes/header.php';
include '../config/database.php';

$id_barang = $_GET['id'];

$barang = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id_barang'");
$barang = mysqli_fetch_assoc($barang);

$bahan = mysqli_query($conn, "SELECT * FROM bahan_baku WHERE id_barang='$id_barang'");
?>

<h4>Detail Barang</h4>
<table class="table table-bordered w-50">
    <tr>
        <th>Kode Barang</th>
        <td><?php echo $barang['kode_barang']; ?></td>
    </tr>
    <tr>
        <th>Nama Barang</th>
        <td><?php echo $barang['nama_barang']; ?></td>
    </tr>
    <tr>
        <th>Kategori</th>
        <td><?php echo $barang['kategori']; ?></td>
    </tr>
</table>

<h5>Bahan Baku</h5>
<table class="table table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Bahan</th>
            <th>Nama Bahan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($bahan)) {
            echo "<tr>
        <td>{$no}</td>
        <td>{$row['kode_bahan']}</td>
        <td>{$row['nama_bahan']}</td>
      </tr>";
            $no++;
        }
        ?>
    </tbody>
</table>

<a href="../index.php" class="btn btn-secondary">Kembali</a>

<?php include '../includes/footer.php'; ?>