<?php
include '../includes/header.php';
include '../config/database.php';
?>

<a href="barang_form.php" class="btn btn-primary mb-3">+ Tambah Barang</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th width="5%">No</th>
            <th width="15%">Kode Barang</th>
            <th width="30%">Nama Barang</th>
            <th width="20%">Kategori</th>
            <th width="30%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
        $no = 1;

        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_assoc($query)) {
                echo "<tr>
          <td>{$no}</td>
          <td>{$data['kode_barang']}</td>
          <td>{$data['nama_barang']}</td>
          <td>{$data['kategori']}</td>
          <td>
            <a href='barang_detail.php?id={$data['id']}' class='btn btn-info btn-sm'>Detail</a>
            <a href='barang_form.php?id={$data['id']}' class='btn btn-warning btn-sm'>Edit</a>
            <a href='../process/barang_delete.php?id={$data['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus barang ini?\")'>Hapus</a>
          </td>
        </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data barang</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>