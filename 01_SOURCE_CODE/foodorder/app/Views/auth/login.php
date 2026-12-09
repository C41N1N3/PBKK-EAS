<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4 justify-content-center align-items-start">
    <div class="col-lg-5">
        <div class="fo-card p-4">
            <h1 class="h3 fw-bold mb-1">Masuk ke FOODORDER</h1>
            <p class="fo-muted mb-4">Gunakan akun pelanggan, staf dapur, kurir, atau administrator.</p>

            <form method="post" action="/auth/login">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="login-email" class="fo-label">Alamat Email</label>
                    <input
                        type="email"
                        id="login-email"
                        name="email"
                        value="<?= esc(old('email') ?? '') ?>"
                        autocomplete="email"
                        required
                        class="fo-input"
                        placeholder="nama@contoh.com"
                    >
                </div>

                <div class="mb-4">
                    <label for="login-password" class="fo-label">Kata Sandi</label>
                    <div class="fo-pwd-wrap">
                        <input
                            type="password"
                            id="login-password"
                            name="password"
                            autocomplete="current-password"
                            required
                            class="fo-input"
                            placeholder="Masukkan kata sandi"
                        >
                        <button type="button" class="fo-pwd-toggle" data-pwd-toggle="login-password" aria-pressed="false">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn-fo-primary w-100">Masuk Sekarang</button>
            </form>

            <p class="text-center small fo-muted mt-3 mb-0">
                Belum memiliki akun pelanggan? <a href="/register" class="fw-semibold">Daftar di sini</a>
            </p>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="fo-card p-4">
            <h2 class="h5 fw-bold mb-2">Akun Uji Coba Multi-Peran</h2>
            <p class="small fo-muted mb-3">Klik tombol isi cepat di bawah atau ketik kredensial secara manual untuk mencoba setiap portal peran.</p>

            <div class="vstack gap-2">
                <?php
                $demos = [
                    ['role' => 'Pelanggan', 'email' => 'customer@foodorder.test', 'pass' => 'Customer2026!'],
                    ['role' => 'Dapur (Kitchen)', 'email' => 'kitchen@foodorder.test', 'pass' => 'Kitchen2026!'],
                    ['role' => 'Kurir (Courier)', 'email' => 'courier@foodorder.test', 'pass' => 'Courier2026!'],
                    ['role' => 'Administrator', 'email' => 'admin@foodorder.test', 'pass' => 'AdminFood2026!'],
                ];
                ?>
                <?php foreach ($demos as $d) : ?>
                    <div class="fo-card-alt p-2 px-3 d-flex justify-content-between align-items-center gap-2">
                        <div class="small">
                            <div class="fw-bold"><?= esc($d['role']) ?></div>
                            <div class="fo-muted font-monospace"><?= esc($d['email']) ?></div>
                        </div>
                        <button
                            type="button"
                            class="btn-fo-outline"
                            data-demo-email="<?= esc($d['email']) ?>"
                            data-demo-pass="<?= esc($d['pass']) ?>"
                        >Isi</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-demo-email]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var e = document.getElementById('login-email');
            var p = document.getElementById('login-password');
            if (e) e.value = btn.getAttribute('data-demo-email') || '';
            if (p) p.value = btn.getAttribute('data-demo-pass') || '';
        });
    });
});
</script>
<?= $this->endSection() ?>
