<?php
use App\Controllers\BaseFoodController;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan FOODORDER</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #231912; margin: 18px; }
        .hdr { border-bottom: 2px solid #C2410C; padding-bottom: 8px; margin-bottom: 12px; }
        .brand { font-size: 16px; font-weight: bold; color: #C2410C; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .summary td { border: 1px solid #D6C9BA; padding: 6px 8px; background: #FAF3EA; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #D6C9BA; padding: 5px 6px; text-align: left; }
        table.data th { background: #FAF3EA; font-weight: bold; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <div class="hdr">
        <div class="brand">LAPORAN PENJUALAN FOODORDER</div>
        <div>
            Filter Status: <?= esc(($filter['status'] ?? '') !== '' ? $filter['status'] : 'Semua') ?> |
            Periode: <?= esc(($filter['from'] ?? '') !== '' ? $filter['from'] : 'Awal') ?> s/d <?= esc(($filter['to'] ?? '') !== '' ? $filter['to'] : 'Terbaru') ?> |
            Dicetak: <?= date('Y-m-d H:i:s') ?>
        </div>
    </div>

    <table class="summary">
        <tr>
            <td><strong>Total Pesanan:</strong> <?= (int) ($totals['count'] ?? 0) ?></td>
            <td><strong>Pesanan Lunas:</strong> <?= (int) ($totals['paid'] ?? 0) ?></td>
            <td><strong>Total Omzet Lunas:</strong> <?= esc(BaseFoodController::rupiah((int) ($totals['revenue'] ?? 0))) ?></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Status</th>
                <th>Metode Bayar</th>
                <th class="num">Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []) : ?>
                <tr><td colspan="7" style="text-align:center;">Tidak ada data transaksi.</td></tr>
            <?php else : ?>
                <?php foreach ($rows as $r) : ?>
                    <tr>
                        <td><?= esc($r['order_code']) ?></td>
                        <td><?= esc($r['customer_name']) ?></td>
                        <td><?= esc(BaseFoodController::orderTypeLabel((string) $r['order_type'])) ?></td>
                        <td><?= esc(BaseFoodController::statusMeta((string) $r['status'])['label']) ?></td>
                        <td><?= esc((string) ($r['channel_name'] ?: ($r['payment_method'] ?? '-'))) ?> (<?= esc(strtoupper((string) ($r['payment_status'] ?? '-'))) ?>)</td>
                        <td class="num"><?= esc(BaseFoodController::rupiah((int) $r['total_amount'])) ?></td>
                        <td><?= esc((string) $r['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
