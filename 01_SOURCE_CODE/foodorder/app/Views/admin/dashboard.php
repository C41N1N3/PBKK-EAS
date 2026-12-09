<?php
use App\Controllers\BaseFoodController;

$catLabels = array_column($catSales ?? [], 'label');
$catValues = array_map('intval', array_column($catSales ?? [], 'total_sales'));

$statusLabels = [];
$statusCounts = [];
foreach ($statusRows ?? [] as $sr) {
    $statusLabels[] = BaseFoodController::statusMeta((string) $sr['status'])['label'];
    $statusCounts[] = (int) $sr['total'];
}
?>
<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Dashboard Administrator</h1>
        <p class="fo-muted mb-0">Ringkasan pendapatan lunas, metrik menu, dan antrean transaksi terkini.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/admin/menus/new" class="btn-fo-primary">+ Tambah Menu</a>
        <a href="/admin/reports" class="btn-fo-outline">Buka Laporan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="fo-card p-3 h-100">
            <div class="small fo-muted mb-1">Menu Aktif</div>
            <div class="fs-4 fw-bold fo-num"><?= (int) ($kpis['menus'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="fo-card p-3 h-100">
            <div class="small fo-muted mb-1">Kategori</div>
            <div class="fs-4 fw-bold fo-num"><?= (int) ($kpis['categories'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="fo-card p-3 h-100">
            <div class="small fo-muted mb-1">Total Pesanan</div>
            <div class="fs-4 fw-bold fo-num"><?= (int) ($kpis['orders'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="fo-card p-3 h-100">
            <div class="small fo-muted mb-1">Pesanan Berjalan</div>
            <div class="fs-4 fw-bold fo-num"><?= (int) ($kpis['active'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="fo-card p-3 h-100">
            <div class="small fo-muted mb-1">Pengguna Aktif</div>
            <div class="fs-4 fw-bold fo-num"><?= (int) ($kpis['users'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="fo-card p-3 h-100">
            <div class="small fo-muted mb-1">Omzet Lunas</div>
            <div class="fs-6 fw-bold fo-price mt-1"><?= esc(BaseFoodController::rupiah((int) ($kpis['revenue'] ?? 0))) ?></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <section class="fo-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Penjualan per Kategori Menu (Rp)</h2>
            <div style="position: relative; height: 270px;">
                <canvas id="chartCategorySales" aria-label="Grafik penjualan per kategori menu" role="img"></canvas>
            </div>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="fo-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Distribusi Status Pesanan</h2>
            <div style="position: relative; height: 270px;">
                <canvas id="chartOrderStatus" aria-label="Grafik distribusi status pesanan" role="img"></canvas>
            </div>
        </section>
    </div>
</div>

<section>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 fw-bold mb-0">Pesanan Terbaru</h2>
        <a href="/admin/orders" class="fw-semibold text-decoration-none">Kelola Semua Pesanan</a>
    </div>
    <div class="fo-table-wrap" tabindex="0" role="region" aria-label="Pesanan terbaru">
        <table class="fo-table fo-table-resp">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $ro) : ?>
                    <?php $meta = BaseFoodController::statusMeta((string) $ro['status']); ?>
                    <tr>
                        <td data-label="Kode" class="fw-bold font-monospace"><?= esc($ro['order_code']) ?></td>
                        <td data-label="Pelanggan"><?= esc($ro['customer_name']) ?></td>
                        <td data-label="Pembayaran">
                            <?= esc((string) ($ro['channel_name'] ?: '-')) ?>
                            <span class="small fo-muted">(<?= esc(strtoupper((string) ($ro['payment_status'] ?? 'pending'))) ?>)</span>
                        </td>
                        <td data-label="Total" class="fw-bold fo-price"><?= esc(BaseFoodController::rupiah((int) $ro['total_amount'])) ?></td>
                        <td data-label="Status"><span class="fo-badge <?= esc($meta['class']) ?>"><?= esc($meta['label']) ?></span></td>
                        <td data-label="Waktu" class="small fo-muted fo-num"><?= esc((string) $ro['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="/assets/vendor/chart.umd.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    var catLabels = <?= json_encode($catLabels) ?>;
    var catValues = <?= json_encode($catValues) ?>;
    var stLabels  = <?= json_encode($statusLabels) ?>;
    var stValues  = <?= json_encode($statusCounts) ?>;

    function readColors() {
        var s = getComputedStyle(document.documentElement);
        return {
            text: s.getPropertyValue('--fo-text').trim() || '#231912',
            border: s.getPropertyValue('--fo-border').trim() || '#E7DDD1'
        };
    }

    var colors = readColors();
    var barCanvas = document.getElementById('chartCategorySales');
    var pieCanvas = document.getElementById('chartOrderStatus');
    var barChart = null;
    var pieChart = null;

    if (barCanvas) {
        barChart = new Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: catLabels.length ? catLabels : ['Belum Ada Data'],
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: catValues.length ? catValues : [0],
                    backgroundColor: '#C2410C',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: colors.text } } },
                scales: {
                    x: { ticks: { color: colors.text }, grid: { color: colors.border } },
                    y: { ticks: { color: colors.text }, grid: { color: colors.border } }
                }
            }
        });
    }

    if (pieCanvas) {
        pieChart = new Chart(pieCanvas, {
            type: 'doughnut',
            data: {
                labels: stLabels.length ? stLabels : ['Belum Ada'],
                datasets: [{
                    data: stValues.length ? stValues : [1],
                    backgroundColor: ['#B45309', '#1D4ED8', '#C2410C', '#15803D', '#0F766E', '#166534', '#991B1B']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { color: colors.text } } }
            }
        });
    }

    window.addEventListener('foodorder:themechange', function () {
        var next = readColors();
        if (barChart) {
            barChart.options.plugins.legend.labels.color = next.text;
            barChart.options.scales.x.ticks.color = next.text;
            barChart.options.scales.y.ticks.color = next.text;
            barChart.options.scales.x.grid.color = next.border;
            barChart.options.scales.y.grid.color = next.border;
            barChart.update();
        }
        if (pieChart) {
            pieChart.options.plugins.legend.labels.color = next.text;
            pieChart.update();
        }
    });
});
</script>
<?= $this->endSection() ?>
