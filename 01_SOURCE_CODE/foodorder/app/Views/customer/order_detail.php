<?php
use App\Controllers\BaseFoodController;

$meta = BaseFoodController::statusMeta((string) $order['status']);
$isPending = $order['status'] === 'pending_payment';
$isPaid = ($order['payment_status'] ?? '') === 'paid';
$canCancel = in_array($order['status'], ['pending_payment', 'confirmed'], true);
$expiresIso = ! empty($order['expires_at']) ? date('c', strtotime((string) $order['expires_at'])) : '';
$unreviewedItems = array_values(array_filter(
    $order['items'] ?? [],
    static fn (array $it): bool => ! in_array((int) $it['menu_id'], $reviewedMenuIds ?? [], true)
));
$selectedMethod = (string) ($order['payment_method'] ?? 'qris');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3 small">
    <a href="/orders">Pesanan Saya</a> / <span class="fo-muted font-monospace"><?= esc($order['order_code']) ?></span>
</nav>

<div class="fo-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h1 class="h3 fw-bold mb-0 font-monospace"><?= esc($order['order_code']) ?></h1>
                <span class="fo-badge <?= esc($meta['class']) ?>"><?= esc($meta['label']) ?></span>
            </div>
            <div class="small fo-muted">
                <?= esc(BaseFoodController::orderTypeLabel((string) $order['order_type'])) ?> &middot; Dibuat pada <?= esc((string) $order['created_at']) ?>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <?php if ($isPaid || ! $isPending) : ?>
                <a href="/orders/<?= esc($order['order_code']) ?>/receipt-pdf" target="_blank" rel="noopener" class="btn-fo-outline">Unduh Struk PDF</a>
            <?php endif; ?>
            <?php if ($canCancel) : ?>
                <form
                    method="post"
                    action="/orders/<?= esc($order['order_code']) ?>/cancel"
                    data-confirm="Batalkan pesanan <?= esc($order['order_code']) ?>? Stok menu akan otomatis dikembalikan."
                    data-confirm-title="Konfirmasi Pembatalan"
                >
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-fo-danger">Batalkan Pesanan</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($isPending && $expiresIso !== '') : ?>
        <div class="fo-card-alt p-3 mt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>Selesaikan pembayaran sebelum batas waktu habis agar pesanan diteruskan ke dapur.</div>
            <div class="fw-bold fo-badge is-warn fo-num">
                Sisa Waktu: <span data-countdown-iso="<?= esc($expiresIso) ?>" class="ms-1">--:--</span>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-7">
        <section class="fo-card p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Item Pesanan &amp; Pengiriman</h2>
            <p class="small mb-3">
                <strong>Alamat / Lokasi:</strong> <?= esc((string) $order['delivery_address']) ?>
                <?php if (! empty($order['table_number'])) : ?>
                    <span class="fo-badge is-info ms-1">Meja <?= esc($order['table_number']) ?></span>
                <?php endif; ?>
                <?php if (! empty($order['delivery_notes'])) : ?>
                    <br><span class="fo-muted">Catatan: <?= esc($order['delivery_notes']) ?></span>
                <?php endif; ?>
            </p>

            <div class="fo-table-wrap mb-3" tabindex="0" role="region" aria-labelledby="ord-items-cap">
                <table class="fo-table fo-table-resp">
                    <caption id="ord-items-cap" class="visually-hidden">Rincian menu dalam pesanan</caption>
                    <thead>
                        <tr>
                            <th>Hidangan</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $it) : ?>
                            <tr>
                                <td data-label="Hidangan">
                                    <div class="fw-semibold"><?= esc($it['menu_name_snapshot']) ?></div>
                                    <?php if (! empty($it['notes'])) : ?>
                                        <div class="small fo-muted">Catatan: <?= esc($it['notes']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Harga" class="fo-num"><?= esc(BaseFoodController::rupiah((int) $it['unit_price_snapshot'])) ?></td>
                                <td data-label="Qty" class="fo-num"><?= (int) $it['quantity'] ?></td>
                                <td data-label="Subtotal" class="fw-bold fo-num"><?= esc(BaseFoodController::rupiah((int) $it['subtotal'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="vstack gap-1 small">
                <div class="d-flex justify-content-between"><span class="fo-muted">Subtotal</span><span class="fo-num"><?= esc(BaseFoodController::rupiah((int) $order['subtotal'])) ?></span></div>
                <div class="d-flex justify-content-between"><span class="fo-muted">Ongkos Kirim</span><span class="fo-num"><?= esc(BaseFoodController::rupiah((int) $order['delivery_fee'])) ?></span></div>
                <div class="d-flex justify-content-between"><span class="fo-muted">Biaya Layanan</span><span class="fo-num"><?= esc(BaseFoodController::rupiah((int) $order['service_fee'])) ?></span></div>
                <div class="d-flex justify-content-between border-top pt-2 mt-1 fs-6">
                    <strong>Total Tagihan</strong>
                    <strong class="fo-price"><?= esc(BaseFoodController::rupiah((int) $order['total_amount'])) ?></strong>
                </div>
            </div>
        </section>

        <section class="fo-card p-4">
            <h2 class="h5 fw-bold mb-3">Linimasa Status Pesanan</h2>
            <ol class="list-unstyled mb-0 vstack gap-2">
                <?php foreach ($order['logs'] as $log) : ?>
                    <?php $logMeta = BaseFoodController::statusMeta((string) $log['to_status']); ?>
                    <li class="fo-card-alt p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <span class="fo-badge <?= esc($logMeta['class']) ?> me-2"><?= esc($logMeta['label']) ?></span>
                            <span><?= esc((string) ($log['note'] ?: '-')) ?></span>
                            <div class="small fo-muted mt-1">Oleh: <?= esc((string) ($log['actor_name'] ?: 'Sistem')) ?></div>
                        </div>
                        <small class="fo-muted fo-num"><?= esc((string) $log['created_at']) ?></small>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="fo-card p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Pembayaran</h2>

            <?php if ($isPending) : ?>
                <form
                    id="payment-confirm-form"
                    method="post"
                    action="/orders/<?= esc($order['order_code']) ?>/pay"
                    data-va-map='<?= esc(json_encode($vaBank)) ?>'
                >
                    <?= csrf_field() ?>
                    <input type="hidden" id="pay_channel_name" name="channel_name" value="QRIS FoodOrder">
                    <input type="hidden" id="pay_account_number" name="account_number" value="QRIS">

                    <fieldset class="fo-fieldset">
                        <legend>Pilih Kanal Pembayaran</legend>
                        <div class="vstack gap-2">
                            <label class="fo-radio-card">
                                <input type="radio" name="payment_method" value="qris" <?= $selectedMethod === 'qris' ? 'checked' : '' ?>>
                                <span><strong>QRIS Dinamis</strong> &middot; Pindai instan semua bank &amp; e-wallet</span>
                            </label>
                            <label class="fo-radio-card">
                                <input type="radio" name="payment_method" value="bank_va" <?= $selectedMethod === 'bank_va' ? 'checked' : '' ?>>
                                <span><strong>Virtual Account Bank</strong> &middot; BCA / BNI / BRI / Mandiri</span>
                            </label>
                            <label class="fo-radio-card">
                                <input type="radio" name="payment_method" value="e_wallet" <?= $selectedMethod === 'e_wallet' ? 'checked' : '' ?>>
                                <span><strong>E-Wallet</strong> &middot; GoPay / OVO / DANA / ShopeePay</span>
                            </label>
                            <label class="fo-radio-card">
                                <input type="radio" name="payment_method" value="cod" <?= $selectedMethod === 'cod' ? 'checked' : '' ?>>
                                <span><strong>Bayar di Tempat (COD)</strong> &middot; Tunai saat pesanan tiba</span>
                            </label>
                        </div>
                    </fieldset>

                    <div data-pay-panel="qris" class="fo-card-alt p-3 text-center mb-3">
                        <p class="small fo-muted mb-2">Pindai kode QRIS di bawah ini sebesar <strong><?= esc(BaseFoodController::rupiah((int) $order['total_amount'])) ?></strong>:</p>
                        <img
                            src="/orders/<?= esc($order['order_code']) ?>/qris"
                            alt="Kode QRIS Pembayaran <?= esc($order['order_code']) ?>"
                            width="210"
                            height="210"
                            class="bg-white p-2 rounded border"
                        >
                    </div>

                    <div data-pay-panel="bank_va" class="fo-card-alt p-3 mb-3" hidden>
                        <label for="va_bank_select" class="fo-label">Pilih Bank Tujuan</label>
                        <select id="va_bank_select" class="fo-select mb-3">
                            <?php foreach ($vaBank as $bank => $vaNum) : ?>
                                <option value="<?= esc($bank) ?>"><?= esc($bank) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="small fo-muted">Nomor Virtual Account:</div>
                        <div id="va_number_preview" class="fs-4 fw-bold font-monospace fo-num"><?= esc($vaBank['BCA'] ?? '') ?></div>
                    </div>

                    <div data-pay-panel="e_wallet" class="fo-card-alt p-3 mb-3" hidden>
                        <div class="mb-3">
                            <label for="wallet_provider_select" class="fo-label">Penyedia E-Wallet</label>
                            <select id="wallet_provider_select" class="fo-select">
                                <option value="GoPay">GoPay</option>
                                <option value="OVO">OVO</option>
                                <option value="DANA">DANA</option>
                                <option value="ShopeePay">ShopeePay</option>
                            </select>
                        </div>
                        <div>
                            <label for="wallet_phone_input" class="fo-label">Nomor HP Terdaftar (08...)</label>
                            <input type="tel" id="wallet_phone_input" class="fo-input" placeholder="081234567890" pattern="08[0-9]{8,12}">
                        </div>
                    </div>

                    <div data-pay-panel="cod" class="fo-card-alt p-3 mb-3" hidden>
                        <p class="small mb-0">Siapkan uang pas sebesar <strong><?= esc(BaseFoodController::rupiah((int) $order['total_amount'])) ?></strong> saat kurir atau kasir menyerahkan pesanan.</p>
                    </div>

                    <button type="submit" class="btn-fo-primary w-100">Konfirmasi Pembayaran Sekarang</button>
                </form>
            <?php else : ?>
                <div class="fo-card-alt p-3 mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fo-muted small">Status Pembayaran</span>
                        <span class="fo-badge <?= $isPaid ? 'is-ok' : 'is-neutral' ?>"><?= esc(strtoupper((string) ($order['payment_status'] ?? '-'))) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="fo-muted">Kanal</span>
                        <strong><?= esc((string) ($order['channel_name'] ?: $order['payment_method'])) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="fo-muted">Nomor Referensi</span>
                        <strong class="font-monospace"><?= esc((string) ($order['payment_reference'] ?? '-')) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="fo-muted">Rekening / Akun</span>
                        <strong class="font-monospace"><?= esc((string) ($order['account_number'] ?? '-')) ?></strong>
                    </div>
                    <?php if (! empty($order['paid_at'])) : ?>
                        <div class="d-flex justify-content-between small">
                            <span class="fo-muted">Waktu Lunas</span>
                            <strong class="fo-num"><?= esc((string) $order['paid_at']) ?></strong>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="text-center">
                    <img
                        src="/orders/<?= esc($order['order_code']) ?>/qris"
                        alt="QR Verifikasi Struk <?= esc($order['order_code']) ?>"
                        width="160"
                        height="160"
                        class="bg-white p-2 rounded border mb-2"
                    >
                    <div>
                        <a href="/orders/<?= esc($order['order_code']) ?>/receipt-pdf" target="_blank" rel="noopener" class="btn-fo-primary w-100">Cetak / Unduh Struk PDF</a>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($order['status'] === 'completed') : ?>
            <section class="fo-card p-4">
                <h2 class="h5 fw-bold mb-2">Beri Ulasan Menu</h2>
                <?php if ($unreviewedItems === []) : ?>
                    <p class="small fo-muted mb-0">Semua hidangan pada pesanan ini sudah Anda ulas. Terima kasih!</p>
                <?php else : ?>
                    <form method="post" action="/orders/<?= esc($order['order_code']) ?>/review">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="rev-menu" class="fo-label">Pilih Menu</label>
                            <select id="rev-menu" name="menu_id" class="fo-select" required>
                                <?php foreach ($unreviewedItems as $uit) : ?>
                                    <option value="<?= (int) $uit['menu_id'] ?>"><?= esc($uit['menu_name_snapshot']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <fieldset class="fo-fieldset">
                            <legend>Rating Hidangan</legend>
                            <div class="d-flex flex-wrap gap-2">
                                <?php for ($star = 5; $star >= 1; $star--) : ?>
                                    <label class="fo-radio-card py-2 px-3">
                                        <input type="radio" name="rating" value="<?= $star ?>" <?= $star === 5 ? 'checked' : '' ?>>
                                        <span class="fw-bold fo-num"><?= $star ?> Bintang</span>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </fieldset>

                        <div class="mb-3">
                            <label for="rev-comment" class="fo-label">Ulasan Anda</label>
                            <textarea id="rev-comment" name="comment" required maxlength="500" class="fo-textarea" placeholder="Ceritakan cita rasa, porsi, dan pengemasan hidangan..."></textarea>
                        </div>

                        <button type="submit" class="btn-fo-primary w-100">Kirim Ulasan</button>
                    </form>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
