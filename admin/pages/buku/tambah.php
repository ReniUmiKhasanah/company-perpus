<?php
$kategoriList = $conn->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = trim($_POST['judul'] ?? '');
    $penulis   = trim($_POST['penulis'] ?? '');
    $kategori  = (int) ($_POST['kategori'] ?? 0);
    $stok      = max(0, (int) ($_POST['stok'] ?? 0));
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $sampul    = null;

    if ($judul === '' || $penulis === '' || $kategori <= 0) {
        $error = 'Judul, penulis, dan kategori wajib diisi.';
    }

    if ($error === '' && isset($_FILES['sampul']) && $_FILES['sampul']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['sampul']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Upload sampul gagal.';
        } else {
            $ext = strtolower(pathinfo($_FILES['sampul']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed, true)) {
                $error = 'Format sampul harus JPG, JPEG, PNG, atau WEBP.';
            } elseif ($_FILES['sampul']['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran sampul maksimal 2 MB.';
            } else {
                $uploadDir = '../uploads/buku/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                $sampul = 'buku-' . time() . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (!move_uploaded_file($_FILES['sampul']['tmp_name'], $uploadDir . $sampul)) {
                    $error = 'Gagal memindahkan file sampul.';
                }
            }
        }
    }

    if ($error === '') {
        $stmt = $conn->prepare(
            "INSERT INTO buku (judul, penulis, sampul, stok, deskripsi, kategori) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssisi", $judul, $penulis, $sampul, $stok, $deskripsi, $kategori);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php?page=buku&msg=added");
        exit;
    }
}
?>

<h4 class="mb-3">Tambah Buku</h4>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Judul Buku</label>
        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Penulis</label>
        <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($_POST['penulis'] ?? '') ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php if ($kategoriList): ?>
                <?php while ($k = $kategoriList->fetch_assoc()): ?>
                    <option value="<?= (int) $k['id'] ?>" <?= (int) ($_POST['kategori'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" min="0" value="<?= (int) ($_POST['stok'] ?? 1) ?>" required>
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Sampul Buku</label>
        <input type="file" name="sampul" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php?page=buku" class="btn btn-secondary">Batal</a>
    </div>
</form>