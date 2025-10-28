<?php
include '../includes/header.php';
include '../config/database.php';

// Jika ada parameter id (edit)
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

<form action="../process/<?php echo $id_barang ? 'barang_edit.php' : 'barang_add.php'; ?>" method="POST">
    <?php if ($id_barang): ?>
        <input type="hidden" name="id" value="<?php echo $barang['id']; ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label>Kode Barang</label>
        <input type="text" name="kode_barang" class="form-control" value="<?php echo $barang['kode_barang'] ?? ''; ?>" required>
    </div>

    <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control" value="<?php echo $barang['nama_barang'] ?? ''; ?>" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <input type="text" name="kategori" class="form-control" value="<?php echo $barang['kategori'] ?? ''; ?>" required>
    </div>

    <hr>
    <h5>Bahan Baku</h5>

    <div id="bahanContainer">
        <?php if ($bahan_baku): ?>
            <?php foreach ($bahan_baku as $i => $b): ?>
                <div class="row mb-2 bahan-item">
                    <div class="col-md-4">
                        <input type="text" name="kode_bahan[]" class="form-control" value="<?php echo $b['kode_bahan']; ?>" placeholder="Kode Bahan" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="nama_bahan[]" class="form-control" value="<?php echo $b['nama_bahan']; ?>" placeholder="Nama Bahan" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger" onclick="removeRow(this)">X</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="row mb-2 bahan-item">
                <div class="col-md-4">
                    <input type="text" name="kode_bahan[]" class="form-control" placeholder="Kode Bahan" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="nama_bahan[]" class="form-control" placeholder="Nama Bahan" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger" onclick="removeRow(this)">X</button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <button type="button" class="btn btn-secondary mb-3" onclick="addRow()">+ Tambah Bahan</button>

    <div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="../index.php" class="btn btn-secondary">Kembali</a>
    </div>
</form>

<script>
    function addRow() {
        const container = document.getElementById('bahanContainer');
        const row = document.createElement('div');
        row.classList.add('row', 'mb-2', 'bahan-item');
        row.innerHTML = `
    <div class="col-md-4">
      <input type="text" name="kode_bahan[]" class="form-control" placeholder="Kode Bahan" required>
    </div>
    <div class="col-md-6">
      <input type="text" name="nama_bahan[]" class="form-control" placeholder="Nama Bahan" required>
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-danger" onclick="removeRow(this)">X</button>
    </div>`;
        container.appendChild(row);
    }

    function removeRow(btn) {
        btn.closest('.bahan-item').remove();
    }
</script>

<?php include '../includes/footer.php'; ?>