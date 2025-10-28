<?php
include '../includes/header.php';
include '../config/database.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <!-- Card Utama -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-box-seam"></i> Daftar Barang
                    </h5>
                    <a href="barang_form.php" class="btn btn-light btn-sm fw-semibold">
                        <i class="bi bi-plus-circle"></i> Tambah Barang
                    </a>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Kode Barang</th>
                                <th width="30%">Nama Barang</th>
                                <th width="20%">Kategori</th>
                                <th width="30%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
                            $no = 1;

                            if (mysqli_num_rows($query) > 0) {
                                while ($data = mysqli_fetch_assoc($query)) {
                                    echo "
                    <tr>
                      <td class='text-center'>{$no}</td>
                      <td>{$data['kode_barang']}</td>
                      <td>{$data['nama_barang']}</td>
                      <td>{$data['kategori']}</td>
                      <td class='text-center'>
                        <a href='barang_detail.php?id={$data['id']}' class='btn btn-info btn-sm me-1'>
                          <i class='bi bi-eye'></i> Detail
                        </a>
                        <a href='barang_form.php?id={$data['id']}' class='btn btn-warning btn-sm me-1'>
                          <i class='bi bi-pencil-square'></i> Edit
                        </a>
                        <a href='../process/barang_delete.php?id={$data['id']}' 
                           class='btn btn-danger btn-sm'
                           onclick='return confirm(\"Yakin ingin menghapus barang ini?\")'>
                          <i class='bi bi-trash'></i> Hapus
                        </a>
                      </td>
                    </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted py-3'>Belum ada data barang</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer text-end bg-light">
                    <small class="text-muted">Total Barang: <?php echo mysqli_num_rows($query); ?></small>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<?php include '../includes/footer.php'; ?>