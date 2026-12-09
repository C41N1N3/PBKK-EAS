<?= $this->extend('layouts/guest') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center my-2">
  <div class="col-md-7 col-lg-5">
    <div class="lh-card p-4">
      <h1 class="h4 fw-bold mb-1">Pendaftaran Akun Mahasiswa</h1>
      <p class="text-body-secondary small mb-3">Buat akun mahasiswa untuk bergabung ke kelas dan mengakses materi pembelajaran.</p>

      <form action="<?= base_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
          <input type="text" id="name" name="name" class="form-control" value="<?= esc((string) old('name')) ?>" required>
        </div>
        <div class="mb-3">
          <label for="identifier_code" class="form-label fw-semibold">NRP / NIM</label>
          <input type="text" id="identifier_code" name="identifier_code" class="form-control" value="<?= esc((string) old('identifier_code')) ?>" placeholder="Contoh: 5025241099" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Email Akademik</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= esc((string) old('email')) ?>" placeholder="nama@learnhub.ac.id" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Kata Sandi (min. 8 karakter)</label>
          <input type="password" id="password" name="password" class="form-control" minlength="8" required>
        </div>
        <div class="mb-3">
          <label for="password_confirm" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
          <input type="password" id="password_confirm" name="password_confirm" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-lh-primary w-100 py-2">Daftar Sekarang</button>
      </form>

      <div class="text-center mt-3 small text-body-secondary">
        Sudah memiliki akun? <a href="<?= base_url('login') ?>" class="fw-semibold">Masuk</a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
