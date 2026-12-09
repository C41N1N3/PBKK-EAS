<?php
use App\Controllers\BaseFoodController;
$isAvail = $menu['status'] === 'available' && (int) $menu['stock'] > 0;
$maxQty  = min(20, max(1, (int) $menu['stock']));
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3 small">
    <a href="/">Beranda</a> / <a href="/menu">Katalog Menu</a> / <span class="fo-muted"><?= esc($menu['name']) ?></span>
</nav>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="fo-card overflow-hidden">
            <img
                src="<?= esc(BaseFoodController::menuImageUrl($menu['image'])) ?>"
                alt="<?= esc($menu['name']) ?>"
                width="640"
                height="480"
                fetchpriority="high"
                loading="eager"
                class="fo-menu-thumb"
            >
        </div>
    </div>

    <div class="col-lg-7">
        <div class="fo-card p-4 h-100">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="fo-badge is-neutral"><?= esc($menu['category_name']) ?></span>
                <span class="fo-badge is-info"><?= esc(BaseFoodController::spicyLabel((string) $menu['spicy_level'])) ?></span>
                <span class="fo-badge <?= $isAvail ? 'is-ok' : 'is-danger' ?>">
                    <?= $isAvail ? 'Tersedia (' . (int) $menu['stock'] . ' porsi)' : 'Sedang Tidak Tersedia' ?>
                </span>
            </div>

            <h1 class="h2 fw-bold mb-2"><?= esc($menu['name']) ?></h1>
            <div class="fs-3 fw-bold mb-2 fo-price"><?= esc(BaseFoodController::rupiah((int) $menu['price'])) ?></div>
            <div class="small fo-muted mb-3">
                Estimasi penyajian: <strong class="fo-num"><?= (int) $menu['prep_minutes'] ?> menit</strong> &middot;
                Rating: <strong class="fo-num"><?= (int) $reviewCount > 0 ? esc(number_format((float) $avgRating, 1)) . '/5 (' . (int) $reviewCount . ' ulasan)' : 'Belum ada ulasan' ?></strong>
            </div>

            <p class="mb-4"><?= esc($menu['description'] ?? '') ?></p>

            <?php if (! $isAvail) : ?>
                <div class="fo-alert is-danger mb-0">
                    Menu ini sedang habis atau dinonaktifkan sementara oleh tim dapur.
                </div>
            <?php elseif (! session()->get('logged_in')) : ?>
                <div class="fo-card-alt p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>Masuk dengan akun Anda untuk menambahkan menu ini ke keranjang.</div>
                    <a href="/login" class="btn-fo-primary">Masuk untuk Memesan</a>
                </div>
            <?php else : ?>
                <form method="post" action="/cart/add" class="fo-card-alt p-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="menu_id" value="<?= (int) $menu['id'] ?>">

                    <div class="row g-3 align-items-end">
                        <div class="col-sm-4">
                            <label for="detail-qty" class="fo-label">Jumlah Porsi</label>
                            <div class="fo-qty-stepper" data-qty-stepper>
                                <button type="button" data-qty-dec aria-label="Kurangi jumlah">&minus;</button>
                                <input type="number" id="detail-qty" name="quantity" value="1" min="1" max="<?= $maxQty ?>" required>
                                <button type="button" data-qty-inc aria-label="Tambah jumlah">+</button>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <label for="detail-notes" class="fo-label">Catatan Dapur (Opsional)</label>
                            <input type="text" id="detail-notes" name="notes" class="fo-input" maxlength="200" placeholder="Contoh: sambal dipisah, kurangi es">
                        </div>
                    </div>

                    <div class="mt-3 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn-fo-primary">Tambah ke Keranjang</button>
                        <a href="/cart" class="btn-fo-outline">Lihat Keranjang</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="fo-card p-4" aria-labelledby="detail-reviews">
    <h2 id="detail-reviews" class="h5 fw-bold mb-3">Ulasan Pelanggan (<?= (int) $reviewCount ?>)</h2>
    <?php if ($reviews === []) : ?>
        <p class="fo-muted mb-0">Belum ada ulasan untuk hidangan ini. Ulasan dapat ditulis pelanggan setelah pesanan berstatus Selesai.</p>
    <?php else : ?>
        <div class="vstack gap-3">
            <?php foreach ($reviews as $r) : ?>
                <div class="fo-card-alt p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong><?= esc($r['customer_name']) ?></strong>
                        <span class="fo-badge is-ok fo-num"><?= (int) $r['rating'] ?>/5</span>
                    </div>
                    <p class="mb-1"><?= esc($r['comment']) ?></p>
                    <small class="fo-muted"><?= esc((string) $r['created_at']) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
