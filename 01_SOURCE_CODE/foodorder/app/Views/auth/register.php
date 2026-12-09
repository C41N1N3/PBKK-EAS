<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 520px;">
    <div class="fo-card p-4">
        <h1 class="h3 fw-bold mb-1">Daftar Akun Pelanggan</h1>
        <p class="fo-muted mb-4">Buat akun untuk memesan hidangan, memantau status masakan, dan mengunduh struk PDF.</p>

        <form method="post" action="/auth/register">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="reg-name" class="fo-label">Nama Lengkap</label>
                <input type="text" id="reg-name" name="name" value="<?= esc(old('name') ?? '') ?>" autocomplete="name" minlength="3" maxlength="120" required class="fo-input" placeholder="Nama lengkap Anda">
            </div>

            <div class="mb-3">
                <label for="reg-email" class="fo-label">Alamat Email</label>
                <input type="email" id="reg-email" name="email" value="<?= esc(old('email') ?? '') ?>" autocomplete="email" maxlength="160" required class="fo-input" placeholder="nama@contoh.com">
            </div>

            <div class="mb-3">
                <label for="reg-phone" class="fo-label">Nomor Telepon / WhatsApp (Opsional)</label>
                <input type="tel" id="reg-phone" name="phone" value="<?= esc(old('phone') ?? '') ?>" autocomplete="tel" maxlength="32" class="fo-input" placeholder="0812xxxxxxxx">
            </div>

            <div class="mb-3">
                <label for="reg-password" class="fo-label">Kata Sandi (Minimal 6 karakter)</label>
                <div class="fo-pwd-wrap">
                    <input type="password" id="reg-password" name="password" autocomplete="new-password" minlength="6" maxlength="72" required class="fo-input">
                    <button type="button" class="fo-pwd-toggle" data-pwd-toggle="reg-password" aria-pressed="false">Lihat</button>
                </div>
            </div>

            <div class="mb-4">
                <label for="reg-password-confirm" class="fo-label">Konfirmasi Kata Sandi</label>
                <div class="fo-pwd-wrap">
                    <input type="password" id="reg-password-confirm" name="password_confirm" autocomplete="new-password" minlength="6" maxlength="72" required class="fo-input">
                    <button type="button" class="fo-pwd-toggle" data-pwd-toggle="reg-password-confirm" aria-pressed="false">Lihat</button>
                </div>
            </div>

            <button type="submit" class="btn-fo-primary w-100">Buat Akun Sekarang</button>
        </form>

        <p class="text-center small fo-muted mt-3 mb-0">
            Sudah punya akun? <a href="/login" class="fw-semibold">Masuk di sini</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
