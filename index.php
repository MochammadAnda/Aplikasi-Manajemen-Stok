<?php
include 'includes/header.php';
include 'config/database.php';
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
                    <a href="pages/barang_form.php" class="btn btn-light btn-sm fw-semibold">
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
                            $result = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
                            $no = 1;
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "
                    <tr>
                      <td class='text-center'>{$no}</td>
                      <td>{$row['kode_barang']}</td>
                      <td>{$row['nama_barang']}</td>
                      <td>{$row['kategori']}</td>
                      <td class='text-center'>
                        <a href='pages/barang_detail.php?id={$row['id']}' class='btn btn-info btn-sm me-1'>
                          <i class='bi bi-eye'></i> Detail
                        </a>
                        <a href='pages/barang_form.php?id={$row['id']}' class='btn btn-warning btn-sm me-1'>
                          <i class='bi bi-pencil-square'></i> Edit
                        </a>
                        <a href='process/barang_delete.php?id={$row['id']}' 
                           class='btn btn-danger btn-sm'
                           onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>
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
                    <small class="text-muted">
                        Total Barang: <?php echo mysqli_num_rows($result); ?>
                    </small>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- Sedikit efek hover untuk tombol -->
<style>
    .btn:hover {
        opacity: 0.9;
        transform: scale(1.03);
        transition: all 0.15s ease-in-out;
    }
</style>

<?php include 'includes/footer.php'; ?>