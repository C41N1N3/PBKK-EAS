<?php
use App\Controllers\BaseFoodController;
$defaultType = old('order_type') ?: 'delivery';
$defaultMethod = old('payment_method') ?: 'qris';
$initialDelivery = $defaultType === 'delivery' ? (int) $deliveryFee : 0;
$initialGrand = (int) $subtotal + $initialDelivery + (int) $serviceFee;
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Checkout Pesanan</h1>
        <p class="fo-muted mb-0">Pilih tipe layanan dan metode pembayaran sebelum mengirim pesanan ke dapur.</p>
    </div>
    <a href="/cart" class="btn-fo-outline">Kembali ke Keranjang</a>
</div>

<form
    id="checkout-form"
    method="post"
    action="/checkout"
    data-subtotal="<?= (int) $subtotal ?>"
    data-delivery-fee="<?= (int) $deliveryFee ?>"
    data-service-fee="<?= (int) $serviceFee ?>"
>
    <?= csrf_field() ?>

    <div class="row g-4 align-items-start">
        <div class="col-lg-7">
            <div class="fo-card p-4 mb-3">
                <fieldset class="fo-fieldset">
                    <legend>Tipe Layanan Pesanan</legend>
                    <div class="fo-radio-grid">
                        <label class="fo-radio-card">
                            <input type="radio" name="order_type" value="delivery" <?= $defaultType === 'delivery' ? 'checked' : '' ?>>
                            <span>
                                <strong class="d-block">Pesan Antar</strong>
                                <span class="small fo-muted">Ongkir <?= esc(BaseFoodController::rupiah((int) $deliveryFee)) ?></span>
                            </span>
                        </label>
                        <label class="fo-radio-card">
                            <input type="radio" name="order_type" value="pickup" <?= $defaultType === 'pickup' ? 'checked' : '' ?>>
                            <span>
                                <strong class="d-block">Ambil di Restoran</strong>
                                <span class="small fo-muted">Bebas ongkir (Rp 0)</span>
                            </span>
                        </label>
                        <label class="fo-radio-card">
                            <input type="radio" name="order_type" value="dine_in" <?= $defaultType === 'dine_in' ? 'checked' : '' ?>>
                            <span>
                                <strong class="d-block">Makan di Tempat</strong>
                                <span class="small fo-muted">Diantar ke meja Anda</span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <div id="wrap-delivery-address" class="mb-3">
                    <label for="delivery_address" class="fo-label">Alamat Lengkap Pengantaran</label>
                    <textarea
                        id="delivery_address"
                        name="delivery_address"
                        autocomplete="street-address"
                        class="fo-textarea"
                        placeholder="Jalan, nomor rumah/kos, patokan terdekat..."
                    ><?= esc(old('delivery_address') ?? ($user['address'] ?? '')) ?></textarea>
                </div>

                <div id="wrap-table-number" class="mb-3" hidden>
                    <label for="table_number" class="fo-label">Nomor Meja</label>
                    <input type="text" id="table_number" name="table_number" value="<?= esc(old('table_number') ?? '') ?>" maxlength="20" class="fo-input" placeholder="Contoh: A-04">
                </div>

                <div class="mb-3">
                    <label for="delivery_notes" class="fo-label">Catatan Kurir / Dapur (Opsional)</label>
                    <input type="text" id="delivery_notes" name="delivery_notes" value="<?= esc(old('delivery_notes') ?? '') ?>" maxlength="255" class="fo-input" placeholder="Contoh: Titip di pos satpam atau tanpa sendok plastik">
                </div>

                <fieldset class="fo-fieldset mb-0">
                    <legend>Metode Pembayaran Pilihan</legend>
                    <div class="fo-radio-grid">
                        <label class="fo-radio-card">
                            <input type="radio" name="payment_method" value="qris" <?= $defaultMethod === 'qris' ? 'checked' : '' ?>>
                            <span>
                                <strong class="d-block">QRIS Dinamis</strong>
                                <span class="small fo-muted">Pindai QR otomatis</span>
                            </span>
                        </label>
                        <label class="fo-radio-card">
                            <input type="radio" name="payment_method" value="bank_va" <?= $defaultMethod === 'bank_va' ? 'checked' : '' ?>>
                            <span>
                                <strong class="d-block">Virtual Account Bank</strong>
                                <span class="small fo-muted">BCA, BNI, BRI, Mandiri</span>
                            </span>
                        </label>
                        <label class="fo-radio-card">
                            <input type="radio" name="payment_method" value="e_wallet" <?= $defaultMethod === 'e_wallet' ? 'checked' : '' ?>>
                            <span>
                                <strong class="d-block">E-Wallet</strong>
                                <span class="small fo-muted">GoPay, OVO, DANA, ShopeePay</span>
                            </span>
                        </label>
                        <label class="fo-radio-card">
                            <input type="radio" name="payment_method" value="cod" <?= $defaultMethod === 'cod' ? 'checked' : '' ?>>
                            <span>
                                <strong class="d-block">Bayar di Tempat (COD)</strong>
                                <span class="small fo-muted">Bayar tunai saat tiba</span>
                            </span>
                        </label>
                    </div>
                </fieldset>
            </div>
        </div>

        <div class="col-lg-5">
            <aside class="fo-card p-4">
                <h2 class="h5 fw-bold mb-3">Rincian Pesanan</h2>
                <ul class="list-unstyled mb-3 vstack gap-2">
                    <?php foreach ($items as $it) : ?>
                        <li class="d-flex justify-content-between align-items-start gap-2 small pb-2 border-bottom">
                            <div>
                                <div class="fw-semibold"><?= esc($it['menu_name']) ?> &times; <span class="fo-num"><?= (int) $it['quantity'] ?></span></div>
                                <?php if (! empty($it['notes'])) : ?>
                                    <div class="fo-muted">Catatan: <?= esc($it['notes']) ?></div>
                                <?php endif; ?>
                            </div>
                            <strong class="fo-num text-nowrap"><?= esc(BaseFoodController::rupiah((int) $it['line_total'])) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="d-flex justify-content-between mb-2">
                    <span class="fo-muted">Subtotal Hidangan</span>
                    <strong class="fo-num"><?= esc(BaseFoodController::rupiah((int) $subtotal)) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="fo-muted">Biaya Pengantaran</span>
                    <strong id="checkout-delivery-fee" class="fo-num"><?= esc(BaseFoodController::rupiah($initialDelivery)) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="fo-muted">Biaya Layanan Aplikasi</span>
                    <strong class="fo-num"><?= esc(BaseFoodController::rupiah((int) $serviceFee)) ?></strong>
                </div>

                <div class="d-flex justify-content-between border-top pt-3 mb-4">
                    <span class="fw-bold">Total Pembayaran</span>
                    <strong id="checkout-grand-total" class="fs-4 fo-price"><?= esc(BaseFoodController::rupiah($initialGrand)) ?></strong>
                </div>

                <button type="submit" class="btn-fo-primary w-100">Buat Pesanan Sekarang</button>
                <p class="small fo-muted text-center mt-2 mb-0">Batas waktu pembayaran adalah 15 menit setelah pesanan dibuat.</p>
            </aside>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
