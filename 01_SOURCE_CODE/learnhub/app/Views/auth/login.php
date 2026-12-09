<?= $this->extend('layouts/guest') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center g-4 my-2">
  <div class="col-lg-5">
    <div class="lh-card p-4">
      <div class="mb-3">
        <h1 class="h4 fw-bold mb-1">Masuk ke LEARNHUB</h1>
        <p class="text-body-secondary small mb-0">Gunakan akun akademik Anda untuk mengakses portal pembelajaran.</p>
      </div>

      <form action="<?= base_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Email Akademik</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= esc((string) old('email')) ?>" placeholder="nama@learnhub.ac.id" required autofocus>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Kata Sandi</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-lh-primary w-100 py-2">
          <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>
      </form>

      <div class="text-center mt-3 small text-body-secondary">
        Belum punya akun mahasiswa? <a href="<?= base_url('register') ?>" class="fw-semibold">Daftar di sini</a>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="lh-card p-4 h-100">
      <h2 class="h6 fw-bold mb-2"><i class="bi bi-key-fill text-primary me-1"></i> Akun Demo Cepat (PBKK Kelas D)</h2>
      <p class="small text-body-secondary mb-3">Klik tombol peran di bawah untuk mengisi email &amp; kata sandi demo secara otomatis:</p>
      <div class="d-grid gap-2">
        <button type="button" class="btn btn-outline-primary text-start" data-demo-email="admin@learnhub.ac.id" data-demo-password="Admin123!">
          <div class="fw-semibold">Admin — Administrator LearnHub</div>
          <div class="small opacity-75">admin@learnhub.ac.id / Admin123!</div>
        </button>
        <button type="button" class="btn btn-outline-success text-start" data-demo-email="fajar.baskoro@learnhub.ac.id" data-demo-password="Dosen123!">
          <div class="fw-semibold">Dosen — Fajar Baskoro, S.Kom., M.T.</div>
          <div class="small opacity-75">fajar.baskoro@learnhub.ac.id / Dosen123!</div>
        </button>
        <button type="button" class="btn btn-outline-warning text-start" data-demo-email="nabilah@learnhub.ac.id" data-demo-password="Mahasiswa123!">
          <div class="fw-semibold">Mahasiswa — Nabilah Bunga Sulistia (5025241073)</div>
          <div class="small opacity-75">nabilah@learnhub.ac.id / Mahasiswa123!</div>
        </button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
