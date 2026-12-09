<?php
use App\Controllers\BaseFoodController;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk Pesanan <?= esc($order['order_code']) ?></title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #231912; margin: 20px; }
        .hdr { border-bottom: 2px solid #C2410C; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; color: #C2410C; }
        .sub { color: #5E4E43; font-size: 10px; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .meta td { padding: 4px 6px; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.items th, table.items td { border: 1px solid #D6C9BA; padding: 6px 8px; text-align: left; }
        table.items th { background-color: #FAF3EA; color: #231912; }
        .num { text-align: right; }
        .total-box { width: 55%; margin-left: auto; border-collapse: collapse; }
        .total-box td { padding: 4px 6px; }
        .grand { font-size: 13px; font-weight: bold; border-top: 2px solid #231912; color: #9A3412; }
        .ft { margin-top: 24px; border-top: 1px solid #D6C9BA; padding-top: 8px; font-size: 9px; color: #5E4E43; text-align: center; }
    </style>
</head>
<body>
    <div class="hdr">
        <div class="brand">FOODORDER NUSANTARA</div>
        <div class="sub">Struk Resmi Pemesanan Makanan &middot; Dapur Pusat Jl. Teknik Kimia, Surabaya</div>
    </div>

    <table class="meta">
        <tr>
            <td width="50%">
                <strong>Kode Pesanan:</strong> <?= esc($order['order_code']) ?><br>
                <strong>Tanggal:</strong> <?= esc((string) $order['created_at']) ?><br>
                <strong>Layanan:</strong> <?= esc(BaseFoodController::orderTypeLabel((string) $order['order_type'])) ?>
                <?php if (! empty($order['table_number'])) : ?> (Meja <?= esc($order['table_number']) ?>)<?php endif; ?>
            </td>
            <td width="50%">
                <strong>Pelanggan:</strong> <?= esc($order['customer_name']) ?><br>
                <strong>Status:</strong> <?= esc(BaseFoodController::statusMeta((string) $order['status'])['label']) ?><br>
                <strong>Pembayaran:</strong> <?= esc((string) ($order['channel_name'] ?: strtoupper((string) ($order['payment_method'] ?? '-')))) ?> (<?= esc(strtoupper((string) ($order['payment_status'] ?? '-'))) ?>)<br>
                <strong>Ref Bayar:</strong> <?= esc((string) ($order['payment_reference'] ?? '-')) ?>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <strong>Alamat / Tujuan:</strong> <?= esc((string) $order['delivery_address']) ?>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Menu Hidangan</th>
                <th class="num" width="18%">Harga Satuan</th>
                <th class="num" width="10%">Qty</th>
                <th class="num" width="20%">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order['items'] as $it) : ?>
                <tr>
                    <td>
                        <strong><?= esc($it['menu_name_snapshot']) ?></strong>
                        <?php if (! empty($it['notes'])) : ?>
                            <br><span style="color:#5E4E43; font-size:9.5px;">Catatan: <?= esc($it['notes']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="num"><?= esc(BaseFoodController::rupiah((int) $it['unit_price_snapshot'])) ?></td>
                    <td class="num"><?= (int) $it['quantity'] ?></td>
                    <td class="num"><?= esc(BaseFoodController::rupiah((int) $it['subtotal'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table class="total-box">
        <tr>
            <td>Subtotal Menu</td>
            <td class="num"><?= esc(BaseFoodController::rupiah((int) $order['subtotal'])) ?></td>
        </tr>
        <tr>
            <td>Ongkos Kirim</td>
            <td class="num"><?= esc(BaseFoodController::rupiah((int) $order['delivery_fee'])) ?></td>
        </tr>
        <tr>
            <td>Biaya Layanan</td>
            <td class="num"><?= esc(BaseFoodController::rupiah((int) $order['service_fee'])) ?></td>
        </tr>
        <tr>
            <td class="grand">TOTAL PEMBAYARAN</td>
            <td class="num grand"><?= esc(BaseFoodController::rupiah((int) $order['total_amount'])) ?></td>
        </tr>
    </table>

    <div class="ft">
        Terima kasih telah memesan di FOODORDER. Struk ini dibuat otomatis oleh sistem CodeIgniter 4 pada <?= date('Y-m-d H:i:s') ?>.
    </div>
</body>
</html>
