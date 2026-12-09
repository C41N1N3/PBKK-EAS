<?php
use App\Controllers\BaseFoodController;
$avatarSrc = BaseFoodController::avatarUrl($user['avatar'] ?? null);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <h1 class="h3 fw-bold mb-1">Profil &amp; Keamanan Akun</h1>
    <p class="fo-muted mb-0">Perbarui biodata pengiriman default, foto profil, serta kata sandi akun Anda.</p>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-7">
        <section class="fo-card p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <?php if ($avatarSrc !== '') : ?>
                    <img src="<?= esc($avatarSrc) ?>" alt="Foto profil <?= esc($user['name'] ?? '') ?>" width="68" height="68" style="width: 68px; height: 68px; border-radius: 50%; object-fit: cover; border: 2px solid var(--fo-border);">
                <?php else : ?>
                    <div class="fo-card-alt d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 68px; height: 68px; border-radius: 50%;">
                        <?= esc(strtoupper(substr((string) ($user['name'] ?? 'U'), 0, 1))) ?>
                    </div>
                <?php endif; ?>
                <div>
                    <h2 class="h5 fw-bold mb-0"><?= esc((string) ($user['name'] ?? '')) ?></h2>
                    <span class="fo-badge is-info mt-1"><?= esc(strtoupper((string) ($user['role_name'] ?? 'customer'))) ?></span>
                </div>
            </div>

            <form method="post" action="/profile" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="prof-name" class="fo-label">Nama Lengkap</label>
                    <input type="text" id="prof-name" name="name" value="<?= esc(old('name') ?? ($user['name'] ?? '')) ?>" autocomplete="name" minlength="3" maxlength="120" required class="fo-input">
                </div>

                <div class="mb-3">
                    <label for="prof-email" class="fo-label">Alamat Email</label>
                    <input type="email" id="prof-email" name="email" value="<?= esc(old('email') ?? ($user['email'] ?? '')) ?>" autocomplete="email" maxlength="160" required class="fo-input">
                </div>

                <div class="mb-3">
                    <label for="prof-phone" class="fo-label">Nomor Telepon</label>
                    <input type="tel" id="prof-phone" name="phone" value="<?= esc(old('phone') ?? ($user['phone'] ?? '')) ?>" autocomplete="tel" maxlength="32" class="fo-input">
                </div>

                <div class="mb-3">
                    <label for="prof-address" class="fo-label">Alamat Pengantaran Utama</label>
                    <textarea id="prof-address" name="address" autocomplete="street-address" maxlength="500" class="fo-textarea"><?= esc(old('address') ?? ($user['address'] ?? '')) ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="prof-avatar" class="fo-label">Unggah Foto Profil Baru (JPG/PNG/WEBP, Maks 2 MB)</label>
                    <input type="file" id="prof-avatar" name="avatar" accept="image/jpeg,image/png,image/webp" class="fo-input pt-2">
                </div>

                <button type="submit" class="btn-fo-primary">Simpan Perubahan Profil</button>
            </form>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="fo-card p-4">
            <h2 class="h5 fw-bold mb-3">Ubah Kata Sandi</h2>
            <form method="post" action="/profile/password">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="cur-pwd" class="fo-label">Kata Sandi Saat Ini</label>
                    <div class="fo-pwd-wrap">
                        <input type="password" id="cur-pwd" name="current_password" autocomplete="current-password" required class="fo-input">
                        <button type="button" class="fo-pwd-toggle" data-pwd-toggle="cur-pwd" aria-pressed="false">Lihat</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="new-pwd" class="fo-label">Kata Sandi Baru (Minimal 6 Karakter)</label>
                    <div class="fo-pwd-wrap">
                        <input type="password" id="new-pwd" name="new_password" autocomplete="new-password" minlength="6" maxlength="72" required class="fo-input">
                        <button type="button" class="fo-pwd-toggle" data-pwd-toggle="new-pwd" aria-pressed="false">Lihat</button>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="cfm-pwd" class="fo-label">Konfirmasi Kata Sandi Baru</label>
                    <div class="fo-pwd-wrap">
                        <input type="password" id="cfm-pwd" name="confirm_password" autocomplete="new-password" minlength="6" maxlength="72" required class="fo-input">
                        <button type="button" class="fo-pwd-toggle" data-pwd-toggle="cfm-pwd" aria-pressed="false">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn-fo-outline w-100">Perbarui Kata Sandi</button>
            </form>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
