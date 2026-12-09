<?php
use App\Controllers\BaseFoodController;

$isEdit = is_array($menu);
$action = $isEdit ? '/admin/menus/' . (int) $menu['id'] : '/admin/menus';
$catVal = old('category_id') ?? ($menu['category_id'] ?? '');
$spicyVal = old('spicy_level') ?? ($menu['spicy_level'] ?? 'none');
$statusVal = old('status') ?? ($menu['status'] ?? 'available');
$featuredVal = old('is_featured') !== null ? (bool) old('is_featured') : (bool) ($menu['is_featured'] ?? false);
?>
<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3 small">
    <a href="/admin/menus">Manajemen Menu</a> / <span class="fo-muted"><?= $isEdit ? 'Edit Menu' : 'Tambah Menu Baru' ?></span>
</nav>

<div class="fo-card p-4" style="max-width: 780px;">
    <h1 class="h3 fw-bold mb-1"><?= $isEdit ? 'Ubah Data Menu' : 'Tambah Menu Hidangan Baru' ?></h1>
    <p class="fo-muted mb-4">Lengkapi rincian harga, stok porsi, foto hidangan, dan status ketersediaan.</p>

    <form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-8">
                <label for="menu-name" class="fo-label">Nama Menu</label>
                <input type="text" id="menu-name" name="name" value="<?= esc(old('name') ?? ($menu['name'] ?? '')) ?>" minlength="3" maxlength="140" required class="fo-input" placeholder="Misal: Ayam Bakar Taliwang">
            </div>

            <div class="col-md-4">
                <label for="menu-cat" class="fo-label">Kategori</label>
                <select id="menu-cat" name="category_id" required class="fo-select">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $c) : ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (string) $catVal === (string) $c['id'] ? 'selected' : '' ?>>
                            <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="menu-price" class="fo-label">Harga (Rp)</label>
                <input type="number" id="menu-price" name="price" value="<?= esc((string) (old('price') ?? ($menu['price'] ?? '25000'))) ?>" min="1000" step="500" required class="fo-input fo-num">
            </div>

            <div class="col-md-4">
                <label for="menu-stock" class="fo-label">Stok Porsi</label>
                <input type="number" id="menu-stock" name="stock" value="<?= esc((string) (old('stock') ?? ($menu['stock'] ?? '20'))) ?>" min="0" required class="fo-input fo-num">
            </div>

            <div class="col-md-4">
                <label for="menu-prep" class="fo-label">Estimasi Masak (Menit)</label>
                <input type="number" id="menu-prep" name="prep_minutes" value="<?= esc((string) (old('prep_minutes') ?? ($menu['prep_minutes'] ?? '15'))) ?>" min="1" required class="fo-input fo-num">
            </div>

            <div class="col-md-6">
                <label for="menu-spicy" class="fo-label">Tingkat Pedas</label>
                <select id="menu-spicy" name="spicy_level" required class="fo-select">
                    <option value="none" <?= $spicyVal === 'none' ? 'selected' : '' ?>>Tidak Pedas</option>
                    <option value="mild" <?= $spicyVal === 'mild' ? 'selected' : '' ?>>Sedikit Pedas</option>
                    <option value="medium" <?= $spicyVal === 'medium' ? 'selected' : '' ?>>Pedas Sedang</option>
                    <option value="hot" <?= $spicyVal === 'hot' ? 'selected' : '' ?>>Pedas Ekstra</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="menu-status" class="fo-label">Status Ketersediaan</label>
                <select id="menu-status" name="status" required class="fo-select">
                    <option value="available" <?= $statusVal === 'available' ? 'selected' : '' ?>>Tersedia di Katalog</option>
                    <option value="unavailable" <?= $statusVal === 'unavailable' ? 'selected' : '' ?>>Nonaktif / Habis</option>
                </select>
            </div>

            <div class="col-12">
                <label for="menu-desc" class="fo-label">Deskripsi Hidangan</label>
                <textarea id="menu-desc" name="description" rows="3" class="fo-textarea" placeholder="Komposisi bahan utama dan pelengkap sajian..."><?= esc(old('description') ?? ($menu['description'] ?? '')) ?></textarea>
            </div>

            <div class="col-12">
                <label for="menu-image" class="fo-label">Foto Hidangan (JPG/PNG/WEBP, Maks 3 MB<?= $isEdit ? ', kosongkan jika tetap' : '' ?>)</label>
                <input type="file" id="menu-image" name="image" accept="image/jpeg,image/png,image/webp" class="fo-input pt-2">
                <?php if ($isEdit && ! empty($menu['image'])) : ?>
                    <div class="mt-2 d-flex align-items-center gap-2 small fo-muted">
                        <img src="<?= esc(BaseFoodController::menuImageUrl($menu['image'])) ?>" alt="Foto saat ini" width="72" height="54" style="width: 72px; height: 54px; object-fit: cover; border-radius: 8px;">
                        <span>Foto tersimpan saat ini</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label class="d-inline-flex align-items-center gap-2 fw-semibold">
                    <input type="checkbox" name="is_featured" value="1" <?= $featuredVal ? 'checked' : '' ?> style="width: 18px; height: 18px;">
                    <span>Tampilkan di Menu Unggulan Beranda</span>
                </label>
            </div>
        </div>

        <div class="mt-4 d-flex flex-wrap gap-2">
            <button type="submit" class="btn-fo-primary"><?= $isEdit ? 'Simpan Perubahan Menu' : 'Simpan Menu Baru' ?></button>
            <a href="/admin/menus" class="btn-fo-outline">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
