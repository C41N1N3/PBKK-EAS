<?php
use App\Controllers\BaseFoodController;

$qs = http_build_query(array_filter($filter ?? []));
$suffix = $qs !== '' ? '?' . $qs : '';
$statusOpts = [
    'pending_payment' => 'Menunggu Bayar',
    'confirmed'       => 'Dikonfirmasi',
    'preparing'       => 'Sedang Dimasak',
    'ready'           => 'Siap Diantar/Ambil',
    'delivering'      => 'Dalam Pengantaran',
    'completed'       => 'Selesai',
    'cancelled'       => 'Dibatalkan',
];
?>
<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1">Laporan Transaksi Penjualan</h1>
        <p class="fo-muted mb-0">Filter berdasarkan rentang tanggal atau status, lalu ekspor ke PDF atau Excel (.xls).</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="/admin/reports/pdf<?= esc($suffix) ?>" target="_blank" rel="noopener" class="btn-fo-primary">Ekspor PDF</a>
        <a href="/admin/reports/excel<?= esc($suffix) ?>" class="btn-fo-outline">Ekspor Excel (.xls)</a>
    </div>
</div>

<search>
    <form method="get" action="/admin/reports" class="fo-card p-3 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-sm-4 col-md-3">
                <label for="rep-status" class="fo-label">Status Pesanan</label>
                <select id="rep-status" name="status" class="fo-select">
                    <option value="">Semua Status</option>
                    <?php foreach ($statusOpts as $k => $lbl) : ?>
                        <option value="<?= esc($k) ?>" <?= ($filter['status'] ?? '') === $k ? 'selected' : '' ?>><?= esc($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-4 col-md-3">
                <label for="rep-from" class="fo-label">Dari Tanggal</label>
                <input type="date" id="rep-from" name="from" value="<?= esc((string) ($filter['from'] ?? '')) ?>" class="fo-input">
            </div>
            <div class="col-sm-4 col-md-3">
                <label for="rep-to" class="fo-label">Sampai Tanggal</label>
                <input type="date" id="rep-to" name="to" value="<?= esc((string) ($filter['to'] ?? '')) ?>" class="fo-input">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn-fo-primary">Tampilkan</button>
                <a href="/admin/reports" class="btn-fo-outline">Reset</a>
            </div>
        </div>
    </form>
</search>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="fo-card p-3">
            <div class="small fo-muted">Total Transaksi Ditemukan</div>
            <div class="fs-4 fw-bold fo-num"><?= (int) ($totals['count'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="fo-card p-3">
            <div class="small fo-muted">Transaksi Lunas (Paid)</div>
            <div class="fs-4 fw-bold fo-num"><?= (int) ($totals['paid'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="fo-card p-3">
            <div class="small fo-muted">Total Pendapatan Lunas</div>
            <div class="fs-4 fw-bold fo-price"><?= esc(BaseFoodController::rupiah((int) ($totals['revenue'] ?? 0))) ?></div>
        </div>
    </div>
</div>

<div class="fo-table-wrap" tabindex="0" role="region" aria-label="Tabel laporan transaksi">
    <table class="fo-table fo-table-resp">
        <thead>
            <tr>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Status</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []) : ?>
                <tr>
                    <td colspan="7" class="text-center fo-muted py-4">Tidak ada data transaksi untuk rentang filter ini.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($rows as $r) : ?>
                    <?php $meta = BaseFoodController::statusMeta((string) $r['status']); ?>
                    <tr>
                        <td data-label="Kode" class="fw-bold font-monospace"><?= esc($r['order_code']) ?></td>
                        <td data-label="Pelanggan"><?= esc($r['customer_name']) ?></td>
                        <td data-label="Layanan"><?= esc(BaseFoodController::orderTypeLabel((string) $r['order_type'])) ?></td>
                        <td data-label="Status"><span class="fo-badge <?= esc($meta['class']) ?>"><?= esc($meta['label']) ?></span></td>
                        <td data-label="Metode">
                            <?= esc((string) ($r['channel_name'] ?: strtoupper((string) ($r['payment_method'] ?? '-')))) ?>
                            <span class="small fo-muted">(<?= esc(strtoupper((string) ($r['payment_status'] ?? 'pending'))) ?>)</span>
                        </td>
                        <td data-label="Total" class="fw-bold fo-price"><?= esc(BaseFoodController::rupiah((int) $r['total_amount'])) ?></td>
                        <td data-label="Tanggal" class="small fo-muted fo-num"><?= esc((string) $r['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
