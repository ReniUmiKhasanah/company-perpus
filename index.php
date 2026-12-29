<!doctype html>
<html lang="en">

<!-- Head Start -->
<?php include('user/partials/head.php') ?>
<!-- Head End -->

<body class="index-page">
    <!-- Header Start -->
    <?php include('user/components/header.php') ?>
    <!-- Header End -->

    <main class="main">
        <!-- Hero Section -->
        <?php include('user/pages/beranda.php') ?>
        <!-- /Hero Section -->

        <!-- About Section -->
        <?php include('user/pages/katalog.php') ?>
        <!-- /About Section -->

        <!-- Portfolio Section -->
        <?php include('user/pages/layanan.php') ?>
        <!-- /Portfolio Section -->

        <!-- Contact Section -->
        <?php include('user/pages/kontak.php') ?>
        <!-- /Contact Section -->
    </main>

    <!-- Footer Start -->
    <?php include('user/components/footer.php') ?>
    <!-- Footer End -->

    <!-- Scroll Top -->
    <a
        href="#"
        id="scroll-top"
        class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Script Start -->
    <?php include('user/partials/script.php') ?>
    <!-- Script End -->
</body>

</html>