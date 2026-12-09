<?php
use App\Controllers\BaseFoodController;
$grandEst = (int) $subtotal + (int) $serviceFee;
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Keranjang Belanja</h1>
        <p class="fo-muted mb-0">Atur jumlah porsi dan catatan dapur sebelum melakukan checkout.</p>
    </div>
    <a href="/menu" class="btn-fo-outline">+ Tambah Menu Lain</a>
</div>

<?php if ($items === []) : ?>
    <div class="fo-card p-5 text-center">
        <h2 class="h5 fw-bold mb-2">Keranjang Anda Masih Kosong</h2>
        <p class="fo-muted mb-3">Pilih hidangan Nusantara favorit Anda terlebih dahulu dari katalog menu.</p>
        <a href="/menu" class="btn-fo-primary">Jelajahi Katalog Menu</a>
    </div>
<?php else : ?>
    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="fo-table-wrap" tabindex="0" role="region" aria-labelledby="cart-table-cap">
                <table class="fo-table fo-table-resp">
                    <caption id="cart-table-cap" class="visually-hidden">Daftar menu di keranjang belanja</caption>
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Jumlah &amp; Catatan</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it) : ?>
                            <?php $maxQ = min(20, max(1, (int) $it['stock'])); ?>
                            <tr>
                                <td data-label="Menu">
                                    <div class="d-flex align-items-center gap-2">
                                        <img
                                            src="<?= esc(BaseFoodController::menuImageUrl($it['image'])) ?>"
                                            alt="<?= esc($it['menu_name']) ?>"
                                            width="64"
                                            height="48"
                                            style="width: 64px; height: 48px; object-fit: cover; border-radius: 8px;"
                                        >
                                        <div>
                                            <a href="/menu/<?= esc($it['slug']) ?>" class="fw-bold text-decoration-none d-block"><?= esc($it['menu_name']) ?></a>
                                            <span class="small fo-muted"><?= esc($it['category_name']) ?> &middot; Stok <?= (int) $it['stock'] ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Harga" class="fo-num"><?= esc(BaseFoodController::rupiah((int) $it['price'])) ?></td>
                                <td data-label="Jumlah &amp; Catatan">
                                    <form method="post" action="/cart/update/<?= (int) $it['id'] ?>" class="vstack gap-2">
                                        <?= csrf_field() ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="fo-qty-stepper" data-qty-stepper>
                                                <button type="button" data-qty-dec aria-label="Kurangi porsi">&minus;</button>
                                                <input type="number" name="quantity" value="<?= (int) $it['quantity'] ?>" min="1" max="<?= $maxQ ?>" aria-label="Jumlah <?= esc($it['menu_name']) ?>">
                                                <button type="button" data-qty-inc aria-label="Tambah porsi">+</button>
                                            </div>
                                            <button type="submit" class="btn-fo-outline">Simpan</button>
                                        </div>
                                        <input type="text" name="notes" value="<?= esc((string) ($it['notes'] ?? '')) ?>" maxlength="200" class="fo-input" placeholder="Catatan dapur (opsional)" aria-label="Catatan <?= esc($it['menu_name']) ?>">
                                    </form>
                                </td>
                                <td data-label="Subtotal" class="fw-bold fo-price"><?= esc(BaseFoodController::rupiah((int) $it['line_total'])) ?></td>
                                <td data-label="Aksi">
                                    <form
                                        method="post"
                                        action="/cart/remove/<?= (int) $it['id'] ?>"
                                        data-confirm="Hapus <?= esc($it['menu_name']) ?> dari keranjang?"
                                        data-confirm-title="Hapus Item Keranjang"
                                    >
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-fo-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <aside class="fo-card p-4">
                <h2 class="h5 fw-bold mb-3">Ringkasan Belanja</h2>
                <div class="d-flex justify-content-between mb-2">
                    <span class="fo-muted">Subtotal Hidangan</span>
                    <strong class="fo-num"><?= esc(BaseFoodController::rupiah((int) $subtotal)) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="fo-muted">Biaya Layanan</span>
                    <strong class="fo-num"><?= esc(BaseFoodController::rupiah((int) $serviceFee)) ?></strong>
                </div>
                <div class="d-flex justify-content-between border-top pt-3 mb-3">
                    <span class="fw-bold">Estimasi Awal</span>
                    <strong class="fs-5 fo-price"><?= esc(BaseFoodController::rupiah($grandEst)) ?></strong>
                </div>
                <p class="small fo-muted mb-3">Ongkos kirim (Rp 10.000 untuk Pesan Antar) akan dihitung pada halaman checkout sesuai layanan pilihan Anda.</p>
                <a href="/checkout" class="btn-fo-primary w-100">Lanjut ke Checkout</a>
            </aside>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
