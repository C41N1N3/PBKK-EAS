<?php
use App\Controllers\BaseFoodController;
?>
<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Antrean Dapur &amp; Ketersediaan Stok</h1>
        <p class="fo-muted mb-0">Kelola pesanan terkonfirmasi hingga siap disajikan, serta atur ketersediaan menu harian.</p>
    </div>
    <span class="fo-badge is-info fo-num"><?= count($orders) ?> pesanan dalam antrean</span>
</div>

<section class="mb-5" aria-labelledby="kitchen-queue-h">
    <h2 id="kitchen-queue-h" class="h5 fw-bold mb-3">Antrean Pesanan Aktif</h2>
    <?php if ($orders === []) : ?>
        <div class="fo-card p-4 text-center fo-muted">Belum ada pesanan yang perlu diproses dapur saat ini.</div>
    <?php else : ?>
        <div class="row g-3">
            <?php foreach ($orders as $ord) : ?>
                <?php $meta = BaseFoodController::statusMeta((string) $ord['status']); ?>
                <div class="col-12 col-xl-6">
                    <article class="fo-card p-4 h-100 d-flex flex-column">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <div class="fw-bold font-monospace fs-5"><?= esc($ord['order_code']) ?></div>
                                <div class="small fo-muted">
                                    <?= esc($ord['customer_name']) ?> &middot; <?= esc((string) ($ord['customer_phone'] ?: '-')) ?> &middot;
                                    <strong><?= esc(BaseFoodController::orderTypeLabel((string) $ord['order_type'])) ?></strong>
                                    <?php if (! empty($ord['table_number'])) : ?>
                                        (Meja <?= esc($ord['table_number']) ?>)
                                    <?php endif; ?>
                                </div>
                            </div>
                            <span class="fo-badge <?= esc($meta['class']) ?>"><?= esc($meta['label']) ?></span>
                        </div>

                        <?php if (! empty($ord['delivery_notes'])) : ?>
                            <div class="fo-card-alt p-2 px-3 small mb-2">
                                <strong>Catatan Pesanan:</strong> <?= esc($ord['delivery_notes']) ?>
                            </div>
                        <?php endif; ?>

                        <ul class="list-unstyled fo-card-alt p-3 mb-3 vstack gap-1 flex-grow-1">
                            <?php foreach ($ord['items'] as $it) : ?>
                                <li class="small d-flex justify-content-between gap-2">
                                    <span>
                                        <strong class="fo-num"><?= (int) $it['quantity'] ?>&times;</strong>
                                        <?= esc($it['menu_name_snapshot']) ?>
                                        <?php if (! empty($it['notes'])) : ?>
                                            <em class="fo-muted">(<?= esc($it['notes']) ?>)</em>
                                        <?php endif; ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="d-flex flex-wrap gap-2">
                            <?php if ($ord['status'] === 'confirmed') : ?>
                                <form method="post" action="/kitchen/orders/<?= (int) $ord['id'] ?>/status" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="preparing">
                                    <input type="hidden" name="note" value="Mulai dimasak oleh tim dapur">
                                    <button type="submit" class="btn-fo-primary">Mulai Masak</button>
                                </form>
                                <form method="post" action="/kitchen/orders/<?= (int) $ord['id'] ?>/status" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="ready">
                                    <input type="hidden" name="note" value="Hidangan selesai dimasak dan siap">
                                    <button type="submit" class="btn-fo-success">Tandai Siap</button>
                                </form>
                            <?php elseif ($ord['status'] === 'preparing') : ?>
                                <form method="post" action="/kitchen/orders/<?= (int) $ord['id'] ?>/status" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="ready">
                                    <input type="hidden" name="note" value="Masakan selesai dan siap dikemas">
                                    <button type="submit" class="btn-fo-success">Tandai Siap Diantar / Ambil</button>
                                </form>
                            <?php else : ?>
                                <span class="small fo-muted fw-semibold">Menunggu kurir atau pelanggan mengambil pesanan.</span>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section aria-labelledby="kitchen-stock-h">
    <h2 id="kitchen-stock-h" class="h5 fw-bold mb-3">Kontrol Ketersediaan Menu Harian</h2>
    <div class="fo-table-wrap" tabindex="0" role="region" aria-labelledby="kitchen-stock-h">
        <table class="fo-table fo-table-resp">
            <thead>
                <tr>
                    <th>Nama Hidangan</th>
                    <th>Kategori</th>
                    <th>Sisa Stok</th>
                    <th>Status</th>
                    <th>Aksi Cepat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($menus as $m) : ?>
                    <?php $isOn = $m['status'] === 'available'; ?>
                    <tr>
                        <td data-label="Menu" class="fw-semibold"><?= esc($m['name']) ?></td>
                        <td data-label="Kategori"><?= esc($m['category_name']) ?></td>
                        <td data-label="Stok" class="fo-num"><?= (int) $m['stock'] ?> porsi</td>
                        <td data-label="Status">
                            <span class="fo-badge <?= $isOn ? 'is-ok' : 'is-danger' ?>">
                                <?= $isOn ? 'Tersedia' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td data-label="Aksi">
                            <form method="post" action="/kitchen/menus/<?= (int) $m['id'] ?>/toggle">
                                <?= csrf_field() ?>
                                <button type="submit" class="<?= $isOn ? 'btn-fo-danger' : 'btn-fo-success' ?>">
                                    <?= $isOn ? 'Tandai Habis' : 'Aktifkan Kembali' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
