<?php
include '../includes/header.php';
include '../config/database.php';

$id_barang = $_GET['id'];

$barang = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id_barang'");
$barang = mysqli_fetch_assoc($barang);

$bahan = mysqli_query($conn, "SELECT * FROM bahan_baku WHERE id_barang='$id_barang'");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Card Informasi Barang -->
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-box-seam"></i> Detail Barang</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Kode Barang</th>
                            <td>: <?php echo $barang['kode_barang']; ?></td>
                        </tr>
                        <tr>
                            <th>Nama Barang</th>
                            <td>: <?php echo $barang['nama_barang']; ?></td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>: <?php echo $barang['kategori']; ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Card Bahan Baku -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-tools"></i> Daftar Bahan Baku</h5>
                    <span class="badge bg-light text-dark">
                        Total: <?php echo mysqli_num_rows($bahan); ?> item
                    </span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="10%">No</th>
                                <th width="20%">Kode Bahan</th>
                                <th>Nama Bahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($bahan) > 0) {
                                while ($row = mysqli_fetch_assoc($bahan)) {
                                    echo "<tr>
                          <td>{$no}</td>
                          <td>{$row['kode_bahan']}</td>
                          <td>{$row['nama_bahan']}</td>
                        </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center text-muted py-3'>Tidak ada bahan baku</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tombol Kembali -->
            <div class="mt-4 text-end">
                <a href="../index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

        </div>
    </div>
</div>

<!-- Tambahkan Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<?php include '../includes/footer.php'; ?>