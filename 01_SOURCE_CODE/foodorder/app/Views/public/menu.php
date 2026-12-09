<?php
use App\Controllers\BaseFoodController;
$q = (string) ($filters['q'] ?? '');
$catSlug = (string) ($filters['kategori'] ?? '');
$spicy = (string) ($filters['pedas'] ?? '');
$sort = (string) ($filters['urutkan'] ?? '');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Katalog Menu Nusantara</h1>
        <p class="fo-muted mb-0">Cari makanan, filter kategori atau tingkat pedas, dan tambah ke keranjang pesanan Anda.</p>
    </div>
    <span class="fo-badge is-neutral fo-num"><?= count($menus) ?> menu ditemukan</span>
</div>

<search>
    <form method="get" action="/menu" class="fo-card p-3 mb-4" aria-label="Filter katalog menu">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="filter-q" class="fo-label">Cari Menu</label>
                <input type="search" id="filter-q" name="q" value="<?= esc($q) ?>" class="fo-input" placeholder="Misal: rendang, sate, kopi">
            </div>
            <div class="col-6 col-md-3">
                <label for="filter-kategori" class="fo-label">Kategori</label>
                <select id="filter-kategori" name="kategori" class="fo-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $c) : ?>
                        <option value="<?= esc($c['slug']) ?>" <?= $catSlug === $c['slug'] ? 'selected' : '' ?>>
                            <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="filter-pedas" class="fo-label">Tingkat Pedas</label>
                <select id="filter-pedas" name="pedas" class="fo-select">
                    <option value="">Semua</option>
                    <option value="none" <?= $spicy === 'none' ? 'selected' : '' ?>>Tidak Pedas</option>
                    <option value="mild" <?= $spicy === 'mild' ? 'selected' : '' ?>>Sedikit Pedas</option>
                    <option value="medium" <?= $spicy === 'medium' ? 'selected' : '' ?>>Pedas Sedang</option>
                    <option value="hot" <?= $spicy === 'hot' ? 'selected' : '' ?>>Pedas Ekstra</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label for="filter-urutkan" class="fo-label">Urutkan</label>
                <div class="d-flex gap-2">
                    <select id="filter-urutkan" name="urutkan" class="fo-select">
                        <option value="">Rekomendasi</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga Termurah</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                    </select>
                    <button type="submit" class="btn-fo-primary">Filter</button>
                </div>
            </div>
        </div>
        <?php if ($q !== '' || $catSlug !== '' || $spicy !== '' || $sort !== '') : ?>
            <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small">
                <span class="fo-muted">Filter aktif sedang diterapkan.</span>
                <a href="/menu" class="fw-semibold text-decoration-none">Atur Ulang Filter</a>
            </div>
        <?php endif; ?>
    </form>
</search>

<?php if ($menus === []) : ?>
    <div class="fo-card p-4 text-center">
        <h2 class="h5 fw-bold mb-2">Menu Tidak Ditemukan</h2>
        <p class="fo-muted mb-3">Tidak ada hidangan yang sesuai dengan kata kunci atau filter pilihan Anda.</p>
        <a href="/menu" class="btn-fo-primary">Tampilkan Semua Menu</a>
    </div>
<?php else : ?>
    <div class="row g-3">
        <?php foreach ($menus as $m) : ?>
            <?php $isAvail = $m['status'] === 'available' && (int) $m['stock'] > 0; ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <article class="fo-menu-card">
                    <img
                        src="<?= esc(BaseFoodController::menuImageUrl($m['image'])) ?>"
                        alt="<?= esc($m['name']) ?>"
                        width="640"
                        height="480"
                        loading="lazy"
                        class="fo-menu-thumb"
                    >
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                            <span class="fo-badge is-neutral"><?= esc($m['category_name']) ?></span>
                            <span class="fo-badge <?= $isAvail ? 'is-ok' : 'is-danger' ?>">
                                <?= $isAvail ? 'Stok ' . (int) $m['stock'] : 'Habis / Nonaktif' ?>
                            </span>
                        </div>
                        <h2 class="h6 fw-bold mb-1">
                            <a href="/menu/<?= esc($m['slug']) ?>" class="text-decoration-none"><?= esc($m['name']) ?></a>
                        </h2>
                        <div class="small fo-muted mb-2">
                            <?= esc(BaseFoodController::spicyLabel((string) $m['spicy_level'])) ?> &middot; <span class="fo-num"><?= (int) $m['prep_minutes'] ?> menit</span>
                        </div>
                        <p class="small fo-muted mb-3 flex-grow-1"><?= esc(mb_strimwidth((string) ($m['description'] ?? ''), 0, 100, '...')) ?></p>
                        <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top">
                            <span class="fo-price"><?= esc(BaseFoodController::rupiah((int) $m['price'])) ?></span>
                            <div class="d-flex gap-2">
                                <a href="/menu/<?= esc($m['slug']) ?>" class="btn-fo-outline">Detail</a>
                                <?php if (session()->get('logged_in') && $isAvail) : ?>
                                    <form method="post" action="/cart/add" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="menu_id" value="<?= (int) $m['id'] ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn-fo-primary">+ Keranjang</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
