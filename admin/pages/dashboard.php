<?php
$totalBuku      = (int) ($conn->query("SELECT COUNT(*) AS total FROM buku")->fetch_assoc()['total'] ?? 0);
$totalTransaksi = (int) ($conn->query("SELECT COUNT(*) AS total FROM transaksi_peminjaman")->fetch_assoc()['total'] ?? 0);
$totalAnggota   = (int) ($conn->query("SELECT COUNT(*) AS total FROM user")->fetch_assoc()['total'] ?? 0);
$totalDenda     = (int) ($conn->query("SELECT COALESCE(SUM(total_denda), 0) AS total FROM denda")->fetch_assoc()['total'] ?? 0);
?>

<?php
// Siapkan 6 bulan (1 = Jan .. 6 = Jun) dengan nilai awal 0
$bulanan = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];
$kolomTanggal = 'tanggal_pinjam';

if (isset($conn) && $conn instanceof mysqli) {
    try {
        $sqlChart = "SELECT MONTH($kolomTanggal) AS bln, COUNT(*) AS jml
                     FROM transaksi_peminjaman
                     WHERE MONTH($kolomTanggal) BETWEEN 1 AND 6
                     GROUP BY MONTH($kolomTanggal)";
        if ($resChart = $conn->query($sqlChart)) {
            while ($row = $resChart->fetch_assoc()) {
                $bln = (int) ($row['bln'] ?? 0);
                if (isset($bulanan[$bln])) {
                    $bulanan[$bln] = (int) ($row['jml'] ?? 0);
                }
            }
        }
    } catch (Throwable $e) {
    }
}

$maxChart = max($bulanan);
$labelBulan = [
    1 => 'Jan',
    2 => 'Feb',
    3 => 'Mar',
    4 => 'Apr',
    5 => 'May',
    6 => 'Jun',
];
?>

<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-4">Ringkasan</p>
                <h1 class="h3 mb-1">Dashboard Perpustakaan</h1>
                <p class="text-muted mb-0">
                    Pantau koleksi buku, peminjaman aktif, anggota, dan denda dalam satu layar.
                </p>
            </div>
        </div>
        <div class="heading-actions">
            <button class="btn btn-outline-secondary btn-sm" type="button">
                <i class="bi bi-download" aria-hidden="true"></i>
                Rekap Denda</button><button class="btn btn-primary btn-sm" type="button">
                <i class="bi bi-file-earmark-plus" aria-hidden="true"></i>
                Pinjam Buku
            </button>
        </div>
    </div>

    <section class="row g-3 mt-1" aria-label="Dashboard metrics">
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="metric-card metric-primary">
                <div class="metric-top">
                    <span class="metric-label">Total Buku</span>
                    <span class="metric-icon"><i class="bi bi-book" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value"><?= number_format($totalBuku, 0, ',', '.') ?></div>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="metric-card metric-success">
                <div class="metric-top">
                    <span class="metric-label">Transaksi</span>
                    <span class="metric-icon"><i class="bi bi-arrow-left-right" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value"><?= number_format($totalTransaksi, 0, ',', '.') ?></div>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="metric-card metric-warning">
                <div class="metric-top">
                    <span class="metric-label">Anggota</span>
                    <span class="metric-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value"><?= number_format($totalAnggota, 0, ',', '.') ?></div>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="metric-card metric-danger">
                <div class="metric-top">
                    <span class="metric-label">Total Denda</span>
                    <span class="metric-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value">Rp <?= number_format($totalDenda, 0, ',', '.') ?></div>
            </article>
        </div>
    </section>

    <section class="row g-3 mt-1">
        <div class="col-12 col-xl-12">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="h5 mb-1 section-title">
                            <i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span>Statistik Peminjaman</span>
                        </h2>
                        <p class="text-muted mb-0">
                            Jumlah peminjaman buku per bulan dibanding target sirkulasi.
                        </p>
                    </div>
                    <a class="btn btn-light btn-sm" href="index.php?page=transaksi">Lihat Detail</a>
                </div>

                <div class="chart-bars" aria-label="Sales performance chart">
                    <?php foreach ($bulanan as $bln => $jml): ?>
                        <?php
                        $persen = $maxChart > 0 ? (int) round(($jml / $maxChart) * 100) : 0;
                        $tinggi = $jml > 0 ? max(12, $persen) : 4;
                        ?>
                        <div class="chart-column" title="<?= htmlspecialchars($labelBulan[$bln]) ?>: <?= $jml ?> transaksi">
                            <span style="height: <?= $tinggi ?>%;"></span>
                            <small><?= htmlspecialchars($labelBulan[$bln]) ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </section>


</div>