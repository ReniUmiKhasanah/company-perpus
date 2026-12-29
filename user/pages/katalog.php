<?php
require_once dirname(__DIR__) . '/database/connection.php';
require_once dirname(__DIR__) . '/function/katalogFunction.php';

$bukuList = (isset($conn) && $conn instanceof mysqli) ? getKatalogBuku($conn) : [];
?>

<section id="katalog" class="container s-gallery target-section">
    <div class="row s-gallery__header">
        <div class="column xl-12 section-header-wrap">
            <div class="section-header" data-num="02">
                <h2 class="text-display-title">Katalog</h2>
            </div>
        </div>
    </div>

    <div class="gallery-items grid-cols grid-cols--wrap">
        <?php if (!empty($bukuList)): ?>
            <?php foreach ($bukuList as $buku): ?>
                <?php
                $judul = htmlspecialchars($buku['judul'], ENT_QUOTES, 'UTF-8');
                $src   = htmlspecialchars($buku['src'], ENT_QUOTES, 'UTF-8');
                ?>
                <div class="gallery-items__item grid-cols__column">
                    <a href="<?= $src ?>" class="gallery-items__item-thumb glightbox" data-glightbox="title: <?= $judul ?>">
                        <img src="<?= $src ?>" alt="<?= $judul ?>">
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Belum ada buku di katalog.</p>
        <?php endif; ?>
    </div>
</section>

</section>