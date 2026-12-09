<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Manajemen Kategori Menu</h1>
    <p class="fo-muted mb-0">Tambah, ubah, aktif/nonaktifkan, atau hapus kategori yang tidak memiliki menu aktif.</p>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-4">
        <section class="fo-card p-4">
            <h2 class="h5 fw-bold mb-3">Tambah Kategori Baru</h2>
            <form method="post" action="/admin/categories">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="cat-name" class="fo-label">Nama Kategori</label>
                    <input type="text" id="cat-name" name="name" value="<?= esc(old('name') ?? '') ?>" minlength="2" maxlength="100" required class="fo-input" placeholder="Misal: Paket Keluarga">
                </div>
                <div class="mb-3">
                    <label for="cat-desc" class="fo-label">Deskripsi Singkat</label>
                    <textarea id="cat-desc" name="description" maxlength="255" class="fo-textarea" placeholder="Penjelasan singkat kategori..."><?= esc(old('description') ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn-fo-primary w-100">Simpan Kategori</button>
            </form>
        </section>
    </div>

    <div class="col-lg-8">
        <div class="fo-table-wrap" tabindex="0" role="region" aria-label="Daftar kategori menu">
            <table class="fo-table fo-table-resp">
                <thead>
                    <tr>
                        <th>Kategori &amp; Ubah</th>
                        <th>Slug</th>
                        <th>Menu</th>
                        <th>Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $c) : ?>
                        <tr>
                            <td data-label="Kategori">
                                <form method="post" action="/admin/categories/<?= (int) $c['id'] ?>" class="row g-2 align-items-center">
                                    <?= csrf_field() ?>
                                    <div class="col-sm-5">
                                        <input type="text" name="name" value="<?= esc($c['name']) ?>" minlength="2" maxlength="100" required class="fo-input" aria-label="Nama kategori <?= esc($c['name']) ?>">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="text" name="description" value="<?= esc((string) ($c['description'] ?? '')) ?>" maxlength="255" class="fo-input" placeholder="Deskripsi" aria-label="Deskripsi kategori <?= esc($c['name']) ?>">
                                    </div>
                                    <div class="col-sm-3 d-flex gap-1">
                                        <select name="status" class="fo-select" aria-label="Status kategori <?= esc($c['name']) ?>">
                                            <option value="1" <?= (int) $c['status'] === 1 ? 'selected' : '' ?>>Aktif</option>
                                            <option value="0" <?= (int) $c['status'] === 0 ? 'selected' : '' ?>>Nonaktif</option>
                                        </select>
                                        <button type="submit" class="btn-fo-outline">Simpan</button>
                                    </div>
                                </form>
                            </td>
                            <td data-label="Slug" class="small font-monospace fo-muted"><?= esc($c['slug']) ?></td>
                            <td data-label="Jumlah Menu" class="fo-num fw-bold"><?= (int) $c['menu_count'] ?></td>
                            <td data-label="Hapus">
                                <form
                                    method="post"
                                    action="/admin/categories/<?= (int) $c['id'] ?>/delete"
                                    data-confirm="Hapus kategori <?= esc($c['name']) ?>?"
                                    data-confirm-title="Hapus Kategori"
                                >
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-fo-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
