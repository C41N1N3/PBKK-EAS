<?php
use App\Controllers\BaseFoodController;
?>
<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Manajemen Daftar Menu</h1>
        <p class="fo-muted mb-0">Kelola harga, stok, foto hidangan, tingkat pedas, dan status tampilan di katalog.</p>
    </div>
    <a href="/admin/menus/new" class="btn-fo-primary">+ Tambah Menu Baru</a>
</div>

<div class="fo-table-wrap" tabindex="0" role="region" aria-label="Daftar seluruh menu makanan">
    <table class="fo-table fo-table-resp">
        <thead>
            <tr>
                <th>Hidangan</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Pedas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($menus as $m) : ?>
                <tr>
                    <td data-label="Hidangan">
                        <div class="d-flex align-items-center gap-2">
                            <img
                                src="<?= esc(BaseFoodController::menuImageUrl($m['image'])) ?>"
                                alt="<?= esc($m['name']) ?>"
                                width="56"
                                height="42"
                                style="width: 56px; height: 42px; object-fit: cover; border-radius: 6px;"
                            >
                            <div>
                                <div class="fw-bold"><?= esc($m['name']) ?></div>
                                <div class="small fo-muted fo-num">Estimasi <?= (int) $m['prep_minutes'] ?> menit <?= (int) $m['is_featured'] === 1 ? '&middot; Unggulan' : '' ?></div>
                            </div>
                        </div>
                    </td>
                    <td data-label="Kategori"><?= esc($m['category_name']) ?></td>
                    <td data-label="Harga" class="fw-bold fo-price"><?= esc(BaseFoodController::rupiah((int) $m['price'])) ?></td>
                    <td data-label="Stok" class="fo-num"><?= (int) $m['stock'] ?></td>
                    <td data-label="Pedas"><?= esc(BaseFoodController::spicyLabel((string) $m['spicy_level'])) ?></td>
                    <td data-label="Status">
                        <span class="fo-badge <?= $m['status'] === 'available' ? 'is-ok' : 'is-danger' ?>">
                            <?= $m['status'] === 'available' ? 'Tersedia' : 'Nonaktif' ?>
                        </span>
                    </td>
                    <td data-label="Aksi">
                        <div class="d-flex flex-wrap gap-1 justify-content-end justify-content-md-start">
                            <a href="/admin/menus/<?= (int) $m['id'] ?>/edit" class="btn-fo-outline">Edit</a>
                            <form
                                method="post"
                                action="/admin/menus/<?= (int) $m['id'] ?>/delete"
                                data-confirm="Arsipkan menu <?= esc($m['name']) ?> dari katalog aktif?"
                                data-confirm-title="Arsipkan Menu"
                            >
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-fo-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
