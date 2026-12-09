<?php
use App\Controllers\BaseFoodController;
$heroMenu = $featured[0] ?? null;
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="fo-hero mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="fo-badge is-warn mb-3">Dapur Segar Nusantara &middot; Pesan Antar &amp; Ambil</span>
            <h1 class="display-6 fw-bold mb-3">Hidangan Nusantara Hangat, Dipesan Langsung dari Dapur Pusat</h1>
            <p class="fo-muted fs-6 mb-4">
                Pilih sajian nasi, sate bakaran, soto berkuah, hingga kopi gula aren dingin. Pantau proses masak di dapur hingga pengantaran kurir secara langsung dalam satu aplikasi.
            </p>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="/menu" class="btn-fo-primary">Jelajahi Katalog Menu</a>
                <?php if (session()->get('logged_in')) : ?>
                    <a href="/orders" class="btn-fo-outline">Pantau Pesanan Saya</a>
                <?php else : ?>
                    <a href="/register" class="btn-fo-outline">Buat Akun Pelanggan</a>
                <?php endif; ?>
            </div>

            <div class="row g-3 pt-2">
                <div class="col-4">
                    <div class="fo-card p-3">
                        <div class="fs-4 fw-bold fo-num"><?= (int) ($stats['menus'] ?? 0) ?></div>
                        <div class="small fo-muted">Menu Tersedia</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="fo-card p-3">
                        <div class="fs-4 fw-bold fo-num"><?= (int) ($stats['categories'] ?? 0) ?></div>
                        <div class="small fo-muted">Kategori Sajian</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="fo-card p-3">
                        <div class="fs-4 fw-bold fo-num"><?= (int) ($stats['orders'] ?? 0) ?></div>
                        <div class="small fo-muted">Pesanan Diproses</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <img
                src="<?= esc($heroMenu ? BaseFoodController::menuImageUrl($heroMenu['image']) : '/assets/menus/rendang-padang.jpg') ?>"
                alt="<?= esc($heroMenu['name'] ?? 'Sajian Nusantara FOODORDER') ?>"
                width="640"
                height="480"
                fetchpriority="high"
                loading="eager"
                class="fo-hero-img"
            >
        </div>
    </div>
</section>

<section class="mb-4" aria-labelledby="cat-heading">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 id="cat-heading" class="h4 fw-bold mb-0">Kategori Hidangan</h2>
        <a href="/menu" class="fw-semibold text-decoration-none">Lihat Semua Menu</a>
    </div>
    <div class="row g-3">
        <?php foreach ($categories as $cat) : ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="/menu?kategori=<?= esc($cat['slug']) ?>" class="fo-card p-3 d-block text-decoration-none h-100">
                    <div class="fw-bold mb-1"><?= esc($cat['name']) ?></div>
                    <div class="small fo-muted"><?= esc($cat['description'] ?? 'Aneka pilihan segar') ?></div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="mb-4" aria-labelledby="featured-heading">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 id="featured-heading" class="h4 fw-bold mb-0">Menu Unggulan Hari Ini</h2>
        <span class="small fo-muted"><?= count($featured) ?> pilihan terpopuler</span>
    </div>
    <div class="row g-3">
        <?php foreach ($featured as $menu) : ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <article class="fo-menu-card">
                    <img
                        src="<?= esc(BaseFoodController::menuImageUrl($menu['image'])) ?>"
                        alt="<?= esc($menu['name']) ?>"
                        width="640"
                        height="480"
                        loading="lazy"
                        class="fo-menu-thumb"
                    >
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="fo-badge is-neutral"><?= esc($menu['category_name']) ?></span>
                            <span class="small fo-muted fo-num"><?= (int) $menu['prep_minutes'] ?> mnt</span>
                        </div>
                        <h3 class="h6 fw-bold mb-1">
                            <a href="/menu/<?= esc($menu['slug']) ?>" class="text-decoration-none">
                                <?= esc($menu['name']) ?>
                            </a>
                        </h3>
                        <p class="small fo-muted mb-3 flex-grow-1"><?= esc(mb_strimwidth((string) ($menu['description'] ?? ''), 0, 105, '...')) ?></p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <div>
                                <div class="fo-price"><?= esc(BaseFoodController::rupiah((int) $menu['price'])) ?></div>
                                <div class="small fo-muted fo-num">Stok: <?= (int) $menu['stock'] ?></div>
                            </div>
                            <a href="/menu/<?= esc($menu['slug']) ?>" class="btn-fo-primary">Pesan</a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php if (! empty($recentReviews)) : ?>
<section aria-labelledby="review-heading">
    <h2 id="review-heading" class="h4 fw-bold mb-3">Ulasan Pelanggan Terbaru</h2>
    <div class="row g-3">
        <?php foreach ($recentReviews as $rev) : ?>
            <div class="col-md-4">
                <div class="fo-card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong><?= esc($rev['customer_name']) ?></strong>
                        <span class="fo-badge is-ok fo-num"><?= (int) $rev['rating'] ?>/5 Bintang</span>
                    </div>
                    <p class="small mb-2"><?= esc($rev['comment']) ?></p>
                    <div class="small fo-muted">Menu: <a href="/menu/<?= esc($rev['menu_slug']) ?>"><?= esc($rev['menu_name']) ?></a></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?= $this->endSection() ?>
