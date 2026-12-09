<?php
use App\Controllers\BaseFoodController;
?>
<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Konsol Kurir &amp; Penyerahan Pesanan</h1>
        <p class="fo-muted mb-0">Ambil hidangan yang sudah siap dari dapur, antar ke alamat tujuan, lalu selesaikan pengiriman.</p>
    </div>
    <span class="fo-badge is-info fo-num"><?= count($deliveries) ?> daftar pengiriman</span>
</div>

<?php if ($deliveries === []) : ?>
    <div class="fo-card p-5 text-center fo-muted">Belum ada pesanan siap antar saat ini.</div>
<?php else : ?>
    <div class="row g-3">
        <?php foreach ($deliveries as $d) : ?>
            <?php $meta = BaseFoodController::statusMeta((string) $d['status']); ?>
            <div class="col-12 col-xl-6">
                <article class="fo-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <div class="fw-bold font-monospace fs-5"><?= esc($d['order_code']) ?></div>
                            <div class="small fo-muted">
                                <?= esc($d['customer_name']) ?> &middot; <?= esc((string) ($d['customer_phone'] ?: '-')) ?>
                            </div>
                        </div>
                        <span class="fo-badge <?= esc($meta['class']) ?>"><?= esc($meta['label']) ?></span>
                    </div>

                    <div class="fo-card-alt p-3 small mb-3 flex-grow-1">
                        <div class="mb-1"><strong>Layanan:</strong> <?= esc(BaseFoodController::orderTypeLabel((string) $d['order_type'])) ?></div>
                        <div class="mb-1"><strong>Tujuan:</strong> <?= esc((string) $d['delivery_address']) ?></div>
                        <?php if (! empty($d['table_number'])) : ?>
                            <div class="mb-1"><strong>Meja:</strong> <?= esc($d['table_number']) ?></div>
                        <?php endif; ?>
                        <?php if (! empty($d['delivery_notes'])) : ?>
                            <div class="mb-1"><strong>Catatan:</strong> <?= esc($d['delivery_notes']) ?></div>
                        <?php endif; ?>
                        <div class="mb-2">
                            <strong>Total &amp; Bayar:</strong>
                            <span class="fo-num fw-bold"><?= esc(BaseFoodController::rupiah((int) $d['total_amount'])) ?></span>
                            (<?= esc(strtoupper((string) ($d['payment_method'] ?? '-'))) ?> - <?= esc(strtoupper((string) ($d['payment_status'] ?? '-'))) ?>)
                        </div>
                        <ul class="list-unstyled mb-0 border-top pt-2">
                            <?php foreach ($d['items'] as $it) : ?>
                                <li><span class="fo-num fw-bold"><?= (int) $it['quantity'] ?>&times;</span> <?= esc($it['menu_name_snapshot']) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($d['status'] === 'ready') : ?>
                            <?php if ($d['order_type'] === 'delivery') : ?>
                                <form method="post" action="/courier/deliveries/<?= (int) $d['id'] ?>/status" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="delivering">
                                    <input type="hidden" name="note" value="Kurir berangkat mengantar pesanan ke alamat tujuan">
                                    <button type="submit" class="btn-fo-primary">Mulai Pengantaran</button>
                                </form>
                            <?php else : ?>
                                <form method="post" action="/courier/deliveries/<?= (int) $d['id'] ?>/status" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="completed">
                                    <input type="hidden" name="note" value="Pesanan diserahkan langsung kepada pelanggan">
                                    <button type="submit" class="btn-fo-success">Serahkan &amp; Selesai</button>
                                </form>
                            <?php endif; ?>
                        <?php elseif ($d['status'] === 'delivering') : ?>
                            <form
                                method="post"
                                action="/courier/deliveries/<?= (int) $d['id'] ?>/status"
                                data-confirm="Konfirmasi bahwa pesanan <?= esc($d['order_code']) ?> telah diterima pelanggan?"
                                data-confirm-title="Selesaikan Pengantaran"
                                class="d-inline"
                            >
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="completed">
                                <input type="hidden" name="note" value="Pesanan telah diterima dengan baik oleh pelanggan">
                                <button type="submit" class="btn-fo-success">Selesaikan Pengantaran</button>
                            </form>
                        <?php else : ?>
                            <span class="small fo-muted fw-semibold">Pengantaran telah selesai.</span>
                        <?php endif; ?>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
