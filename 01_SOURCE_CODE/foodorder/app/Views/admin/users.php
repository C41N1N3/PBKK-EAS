<?= $this->extend('layouts/portal') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Manajemen Pengguna &amp; Staf</h1>
    <p class="fo-muted mb-0">Tambahkan akun pelanggan, staf dapur, kurir, atau administrator, serta aktif/nonaktifkan akun.</p>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-4">
        <section class="fo-card p-4">
            <h2 class="h5 fw-bold mb-3">Tambah Akun Baru</h2>
            <form method="post" action="/admin/users">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="u-name" class="fo-label">Nama Lengkap</label>
                    <input type="text" id="u-name" name="name" value="<?= esc(old('name') ?? '') ?>" minlength="3" maxlength="120" required class="fo-input">
                </div>
                <div class="mb-3">
                    <label for="u-email" class="fo-label">Email</label>
                    <input type="email" id="u-email" name="email" value="<?= esc(old('email') ?? '') ?>" required class="fo-input">
                </div>
                <div class="mb-3">
                    <label for="u-role" class="fo-label">Peran (Role)</label>
                    <select id="u-role" name="role_id" required class="fo-select">
                        <?php foreach ($roles as $r) : ?>
                            <option value="<?= (int) $r['id'] ?>" <?= (string) old('role_id') === (string) $r['id'] ? 'selected' : '' ?>>
                                <?= esc(strtoupper((string) $r['name'])) ?> &middot; <?= esc((string) $r['description']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="u-phone" class="fo-label">Nomor Telepon (Opsional)</label>
                    <input type="tel" id="u-phone" name="phone" value="<?= esc(old('phone') ?? '') ?>" class="fo-input">
                </div>
                <div class="mb-4">
                    <label for="u-pwd" class="fo-label">Kata Sandi Awal (Minimal 6 Karakter)</label>
                    <div class="fo-pwd-wrap">
                        <input type="password" id="u-pwd" name="password" minlength="6" required class="fo-input">
                        <button type="button" class="fo-pwd-toggle" data-pwd-toggle="u-pwd" aria-pressed="false">Lihat</button>
                    </div>
                </div>
                <button type="submit" class="btn-fo-primary w-100">Buat Akun Pengguna</button>
            </form>
        </section>
    </div>

    <div class="col-lg-8">
        <div class="fo-table-wrap" tabindex="0" role="region" aria-label="Daftar pengguna terdaftar">
            <table class="fo-table fo-table-resp">
                <thead>
                    <tr>
                        <th>Nama &amp; Email</th>
                        <th>Peran</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u) : ?>
                        <?php $isAct = (int) $u['status'] === 1; ?>
                        <tr>
                            <td data-label="Pengguna">
                                <div class="fw-bold"><?= esc($u['name']) ?></div>
                                <div class="small fo-muted font-monospace"><?= esc($u['email']) ?></div>
                            </td>
                            <td data-label="Peran"><span class="fo-badge is-info"><?= esc(strtoupper((string) $u['role_name'])) ?></span></td>
                            <td data-label="Telepon" class="small fo-num"><?= esc((string) ($u['phone'] ?: '-')) ?></td>
                            <td data-label="Status">
                                <span class="fo-badge <?= $isAct ? 'is-ok' : 'is-danger' ?>">
                                    <?= $isAct ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td data-label="Aksi">
                                <?php if ((int) $u['id'] === (int) ($currentUser['id'] ?? 0)) : ?>
                                    <span class="small fo-muted">Sedang Login</span>
                                <?php else : ?>
                                    <form method="post" action="/admin/users/<?= (int) $u['id'] ?>/toggle">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="<?= $isAct ? 'btn-fo-danger' : 'btn-fo-success' ?>">
                                            <?= $isAct ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
