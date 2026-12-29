<?php
// Hapus buku via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $id = (int) $_POST['hapus_id'];

    $stmt = $conn->prepare("SELECT sampul FROM buku WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $old = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $del = $conn->prepare("DELETE FROM buku WHERE id = ?");
    $del->bind_param("i", $id);
    if ($del->execute() && $old && !empty($old['sampul'])) {
        $filePath = '../uploads/buku/' . basename($old['sampul']);
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }
    $del->close();

    header("Location: index.php?page=buku&msg=deleted");
    exit;
}

// Query daftar buku
$sql = "SELECT
            b.id AS id_buku,
            b.judul,
            b.penulis,
            b.sampul AS cover,
            b.stok,
            b.deskripsi,
            b.kategori AS id_kategori,
            k.nama_kategori
        FROM buku b
        LEFT JOIN kategori k ON b.kategori = k.id
        ORDER BY b.id DESC";
$result = $conn->query($sql);

if (!$result) {
    echo '<div class="alert alert-danger">Query error: ' . htmlspecialchars($conn->error) . '</div>';
    return;
}

$pesanMap = [
    'added'   => 'Buku berhasil ditambahkan.',
    'updated' => 'Buku berhasil diperbarui.',
    'deleted' => 'Buku berhasil dihapus.',
];
$msgKey = $_GET['msg'] ?? '';
?>

<div class="buku-page-wrap">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Buku</h4>
        <a href="index.php?page=buku-tambah" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <?php if ($msgKey !== ''): ?>
        <div id="alertBuku" class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($pesanMap[$msgKey] ?? 'Data buku berhasil diperbarui.') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th style="width:85px;">Sampul</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th style="width:80px;">Stok</th>
                    <th style="width:155px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if (!empty($row['cover'])): ?>
                                <img src="../uploads/buku/<?= htmlspecialchars($row['cover']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" style="width:46px;height:62px;object-fit:cover;border-radius:4px;">
                            <?php else: ?>
                                <span>-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= htmlspecialchars($row['penulis']) ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                        <td><?= (int) $row['stok'] ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="index.php?page=buku-update&id=<?= (int) $row['id_buku'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" class="m-0" onsubmit="return confirm('Hapus buku ini?');">
                                    <input type="hidden" name="hapus_id" value="<?= (int) $row['id_buku'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    (() => {
        const alertEl = document.getElementById('alertBuku');
        if (!alertEl) return;

        const url = new URL(window.location.href);
        if (url.searchParams.has('msg')) {
            url.searchParams.delete('msg');
            window.history.replaceState({}, document.title, url.toString());
        }

        setTimeout(() => {
            alertEl.classList.remove('show');
            setTimeout(() => alertEl.remove(), 250);
        }, 3000);
    })();
</script>