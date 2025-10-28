<?php
include '../includes/header.php';
include '../config/database.php';

$id_barang = isset($_GET['id']) ? $_GET['id'] : '';
$barang = null;
$bahan_baku = [];

if ($id_barang) {
    $barang_q = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id_barang'");
    $barang = mysqli_fetch_assoc($barang_q);

    $bahan_q = mysqli_query($conn, "SELECT * FROM bahan_baku WHERE id_barang='$id_barang'");
    while ($row = mysqli_fetch_assoc($bahan_q)) {
        $bahan_baku[] = $row;
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Card Utama -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square"></i>
                        <?php echo $id_barang ? 'Edit Barang' : 'Tambah Barang'; ?>
                    </h5>
                </div>

                <div class="card-body">
                    <form action="../process/<?php echo $id_barang ? 'barang_edit.php' : 'barang_add.php'; ?>" method="POST">
                        <?php if ($id_barang): ?>
                            <input type="hidden" name="id" value="<?php echo $barang['id']; ?>">
                        <?php endif; ?>

                        <!-- Input Barang -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Barang</label>
                            <input type="text" name="kode_barang" class="form-control"
                                value="<?php echo $barang['kode_barang'] ?? ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control"
                                value="<?php echo $barang['nama_barang'] ?? ''; ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Kategori</label>
                            <input type="text" name="kategori" class="form-control"
                                value="<?php echo $barang['kategori'] ?? ''; ?>" required>
                        </div>

                        <hr class="mb-4">

                        <!-- Input Bahan Baku -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold text-secondary">
                                <i class="bi bi-tools"></i> Bahan Baku
                            </h6>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow()">
                                + Tambah Bahan
                            </button>
                        </div>

                        <div id="bahanContainer">
                            <?php if ($bahan_baku): ?>
                                <?php foreach ($bahan_baku as $b): ?>
                                    <div class="row g-2 mb-2 bahan-item align-items-center">
                                        <div class="col-md-4">
                                            <input type="text" name="kode_bahan[]" class="form-control"
                                                value="<?php echo $b['kode_bahan']; ?>" placeholder="Kode Bahan" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="nama_bahan[]" class="form-control"
                                                value="<?php echo $b['nama_bahan']; ?>" placeholder="Nama Bahan" required>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="row g-2 mb-2 bahan-item align-items-center">
                                    <div class="col-md-4">
                                        <input type="text" name="kode_bahan[]" class="form-control" placeholder="Kode Bahan" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="nama_bahan[]" class="form-control" placeholder="Nama Bahan" required>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <hr class="mt-4 mb-3">

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="../index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<script>
    function addRow() {
        const container = document.getElementById('bahanContainer');
        const row = document.createElement('div');
        row.classList.add('row', 'g-2', 'mb-2', 'bahan-item', 'align-items-center');
        row.innerHTML = `
    <div class="col-md-4">
      <input type="text" name="kode_bahan[]" class="form-control" placeholder="Kode Bahan" required>
    </div>
    <div class="col-md-6">
      <input type="text" name="nama_bahan[]" class="form-control" placeholder="Nama Bahan" required>
    </div>
    <div class="col-md-2 text-center">
      <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">
        <i class="bi bi-x-circle"></i>
      </button>
    </div>`;
        container.appendChild(row);
    }

    function removeRow(btn) {
        btn.closest('.bahan-item').remove();
    }
</script>

<?php include '../includes/footer.php'; ?>