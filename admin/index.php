<?php
ob_start();
require_once 'database/connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<?php include 'partials/head.php'; ?>

<body>
    <div class="admin-shell">
        <!-- Sidebar Start -->
        <?php include('components/sidebar.php') ?>
        <!-- Sidebar End -->

        <div class="admin-main">
            <!-- Header Start -->
            <?php include('components/header.php') ?>
            <!-- Header End -->

            <main class="dashboard-content">
                <?php
                $page = $_GET['page'] ?? 'dashboard';
                $base = 'pages'; // jika index.php ada di dalam folder admin/
                // $base = 'admin/pages'; // pakai baris ini jika index.php ada di root project

                switch ($page) {
                    case 'dashboard':
                        include $base . '/dashboard.php';
                        break;

                    // Buku
                    case 'buku':
                        include $base . '/buku/buku.php';
                        break;
                    case 'buku-tambah':
                        include $base . '/buku/tambah.php';
                        break;
                    case 'buku-update':
                        include $base . '/buku/update.php';
                        break;

                    // Denda (otomatis & lunas saat pengembalian -> cukup rekap)
                    case 'denda':
                        include $base . '/denda/denda.php';
                        break;

                    // Kategori
                    case 'kategori':
                        include $base . '/kategori/kategori.php';
                        break;
                    case 'kategori-tambah':
                        include $base . '/kategori/tambah.php';
                        break;
                    case 'kategori-update':
                        include $base . '/kategori/update.php';
                        break;

                    // Transaksi
                    case 'transaksi':
                        include $base . '/transaksi/transaksi.php';
                        break;
                    case 'transaksi-tambah':
                        include $base . '/transaksi/tambah.php';
                        break;
                    case 'transaksi-kembali':
                        include $base . '/transaksi/kembali.php';
                        break;

                    // User
                    case 'user':
                        include $base . '/user/user.php';
                        break;
                    case 'user-tambah':
                        include $base . '/user/tambah.php';
                        break;
                    case 'user-update':
                        include $base . '/user/update.php';
                        break;

                    // kontak
                    case 'kontak':
                        include $base . '/kontak/kontak.php';
                        break;
                    case 'kontak-update':
                        include $base . '/kontak/kontak.php';
                        break;

                    default:
                        include $base . '/dashboard.php';
                        break;
                }
                ?>
            </main>

            <!-- Footer Start -->
            <?php include('components/footer.php') ?>
            <!-- Footer End -->
        </div>
    </div>

    <!-- Script Start -->
    <?php include 'partials/script.php'; ?>
    <!-- Script End -->
</body>

</html>