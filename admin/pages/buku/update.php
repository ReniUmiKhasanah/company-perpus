<?php
$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT id, judul, penulis, sampul, stok, deskripsi, kategori FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$buku) {
    echo '<div class="alert alert-danger">Buku tidak ditemukan.</div>';
    return;
}

$kategoriList = $conn->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = trim($_POST['judul'] ?? '');
    $penulis   = trim($_POST['penulis'] ?? '');
    $kategori  = (int) ($_POST['kategori'] ?? 0);
    $stok      = max(0, (int) ($_POST['stok'] ?? 0));
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $sampul    = $buku['sampul'];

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

                $newSampul = 'buku-' . time() . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (move_uploaded_file($_FILES['sampul']['tmp_name'], $uploadDir . $newSampul)) {
                    if (!empty($buku['sampul'])) {
                        $oldPath = $uploadDir . basename($buku['sampul']);
                        if (is_file($oldPath)) {
                            unlink($oldPath);
                        }
                    }
                    $sampul = $newSampul;
                } else {
                    $error = 'Gagal memindahkan file sampul baru.';
                }
            }
        }
    }

    if ($error === '') {
        $upd = $conn->prepare(
            "UPDATE buku SET judul = ?, penulis = ?, sampul = ?, stok = ?, deskripsi = ?, kategori = ? WHERE id = ?"
        );
        $upd->bind_param("sssisii", $judul, $penulis, $sampul, $stok, $deskripsi, $kategori, $id);
        $upd->execute();
        $upd->close();

        header("Location: index.php?page=buku&msg=updated");
        exit;
    }
}
?>

<h4 class="mb-3">Edit Buku</h4>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Judul Buku</label>
        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($buku['judul']) ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Penulis</label>
        <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($buku['penulis']) ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php if ($kategoriList): ?>
                <?php while ($k = $kategoriList->fetch_assoc()): ?>
                    <option value="<?= (int) $k['id'] ?>" <?= (int) $k['id'] === (int) $buku['kategori'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" min="0" value="<?= (int) $buku['stok'] ?>" required>
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($buku['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Sampul Buku (kosongkan jika tidak diganti)</label>
        <input type="file" name="sampul" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <?php if (!empty($buku['sampul'])): ?>
            <img src="../uploads/buku/<?= htmlspecialchars($buku['sampul']) ?>" alt="" class="mt-2" style="width:72px;height:96px;object-fit:cover;border-radius:4px;">
        <?php endif; ?>
    </div>

    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php?page=buku" class="btn btn-secondary">Batal</a>
    </div>
</form>