<?php
use App\Controllers\BaseFoodController;
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Riwayat &amp; Status Pesanan</h1>
        <p class="fo-muted mb-0">Pantau pembayaran, proses dapur, pengantaran kurir, hingga struk PDF.</p>
    </div>
    <a href="/menu" class="btn-fo-primary">+ Pesan Lagi</a>
</div>

<?php if ($orders === []) : ?>
    <div class="fo-card p-5 text-center">
        <h2 class="h5 fw-bold mb-2">Belum Ada Pesanan</h2>
        <p class="fo-muted mb-3">Anda belum pernah membuat pesanan makanan. Mulai dari katalog menu kami.</p>
        <a href="/menu" class="btn-fo-primary">Lihat Katalog Menu</a>
    </div>
<?php else : ?>
    <div class="fo-table-wrap" tabindex="0" role="region" aria-labelledby="orders-table-cap">
        <table class="fo-table fo-table-resp">
            <caption id="orders-table-cap" class="visually-hidden">Daftar pesanan pelanggan</caption>
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Layanan</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o) : ?>
                    <?php $meta = BaseFoodController::statusMeta((string) $o['status']); ?>
                    <tr>
                        <td data-label="Kode" class="fw-bold font-monospace"><?= esc($o['order_code']) ?></td>
                        <td data-label="Layanan"><?= esc(BaseFoodController::orderTypeLabel((string) $o['order_type'])) ?></td>
                        <td data-label="Pembayaran">
                            <div><?= esc($o['channel_name'] ?: strtoupper((string) ($o['payment_method'] ?? '-'))) ?></div>
                            <span class="small fo-muted"><?= esc(strtoupper((string) ($o['payment_status'] ?? 'pending'))) ?></span>
                        </td>
                        <td data-label="Total" class="fw-bold fo-price"><?= esc(BaseFoodController::rupiah((int) $o['total_amount'])) ?></td>
                        <td data-label="Status">
                            <span class="fo-badge <?= esc($meta['class']) ?>"><?= esc($meta['label']) ?></span>
                        </td>
                        <td data-label="Tanggal" class="small fo-muted fo-num"><?= esc((string) $o['created_at']) ?></td>
                        <td data-label="Aksi">
                            <a href="/orders/<?= esc($o['order_code']) ?>" class="btn-fo-outline">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
