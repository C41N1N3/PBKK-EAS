<?php
use App\Controllers\BaseFoodController;

$allStatuses = [
    'pending_payment' => 'Menunggu Bayar',
    'confirmed'       => 'Dikonfirmasi',
    'preparing'       => 'Sedang Dimasak',
    'ready'           => 'Siap Diantar/Ambil',
    'delivering'      => 'Dalam Pengantaran',
    'completed'       => 'Selesai',
    'cancelled'       => 'Dibatalkan',
];
$transitions = [
    'confirmed'  => ['preparing', 'ready', 'cancelled'],
    'preparing'  => ['ready', 'cancelled'],
    'ready'      => ['delivering', 'completed'],
    'delivering' => ['completed'],
];
?>
<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Kelola Seluruh Pesanan</h1>
        <p class="fo-muted mb-0">Filter transaksi berdasarkan status dan perbarui alur proses jika diperlukan.</p>
    </div>
    <span class="fo-badge is-neutral fo-num"><?= count($orders) ?> pesanan ditampilkan</span>
</div>

<search>
    <form method="get" action="/admin/orders" class="fo-card p-3 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-sm-6 col-md-4">
                <label for="ord-filter-status" class="fo-label">Filter Status Pesanan</label>
                <select id="ord-filter-status" name="status" class="fo-select">
                    <option value="">Semua Status</option>
                    <?php foreach ($allStatuses as $k => $lbl) : ?>
                        <option value="<?= esc($k) ?>" <?= $filterStatus === $k ? 'selected' : '' ?>><?= esc($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn-fo-primary">Terapkan</button>
                <a href="/admin/orders" class="btn-fo-outline">Reset</a>
            </div>
        </div>
    </form>
</search>

<div class="fo-table-wrap" tabindex="0" role="region" aria-label="Tabel manajemen pesanan">
    <table class="fo-table fo-table-resp">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Layanan &amp; Bayar</th>
                <th>Total</th>
                <th>Status Saat Ini</th>
                <th>Perbarui Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders === []) : ?>
                <tr>
                    <td colspan="6" class="text-center fo-muted py-4">Tidak ada pesanan dengan filter tersebut.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($orders as $o) : ?>
                    <?php
                    $meta = BaseFoodController::statusMeta((string) $o['status']);
                    $nextList = $transitions[$o['status']] ?? [];
                    ?>
                    <tr>
                        <td data-label="Kode">
                            <a href="/orders/<?= esc($o['order_code']) ?>" class="fw-bold font-monospace text-decoration-none"><?= esc($o['order_code']) ?></a>
                            <div class="small fo-muted fo-num"><?= esc((string) $o['created_at']) ?></div>
                        </td>
                        <td data-label="Pelanggan">
                            <div class="fw-semibold"><?= esc($o['customer_name']) ?></div>
                            <div class="small fo-muted"><?= esc($o['customer_email']) ?></div>
                        </td>
                        <td data-label="Layanan &amp; Bayar">
                            <div><?= esc(BaseFoodController::orderTypeLabel((string) $o['order_type'])) ?></div>
                            <div class="small fo-muted"><?= esc((string) ($o['channel_name'] ?: strtoupper((string) ($o['payment_method'] ?? '-')))) ?> (<?= esc(strtoupper((string) ($o['payment_status'] ?? 'pending'))) ?>)</div>
                        </td>
                        <td data-label="Total" class="fw-bold fo-price"><?= esc(BaseFoodController::rupiah((int) $o['total_amount'])) ?></td>
                        <td data-label="Status">
                            <span class="fo-badge <?= esc($meta['class']) ?>"><?= esc($meta['label']) ?></span>
                        </td>
                        <td data-label="Aksi Status">
                            <?php if ($nextList === []) : ?>
                                <span class="small fo-muted">Status final / tunggu bayar</span>
                            <?php else : ?>
                                <form method="post" action="/admin/orders/<?= (int) $o['id'] ?>/status" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <select name="status" class="fo-select" aria-label="Status baru untuk <?= esc($o['order_code']) ?>">
                                        <?php foreach ($nextList as $nxt) : ?>
                                            <option value="<?= esc($nxt) ?>"><?= esc($allStatuses[$nxt] ?? $nxt) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn-fo-outline">Ubah</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
