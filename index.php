<?php include 'includes/header.php'; ?>
<?php include 'config/database.php'; ?>

<a href="pages/barang_form.php" class="btn btn-primary mb-3">+ Tambah Barang</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM barang");
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
        <td>{$no}</td>
        <td>{$row['kode_barang']}</td>
        <td>{$row['nama_barang']}</td>
        <td>{$row['kategori']}</td>
        <td>
          <a href='pages/barang_detail.php?id={$row['id']}' class='btn btn-info btn-sm'>Detail</a>
          <a href='pages/barang_form.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
          <a href='process/barang_delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
        </td>
      </tr>";
            $no++;
        }
        ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>