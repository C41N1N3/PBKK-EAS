<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>403 Akses Ditolak — LEARNHUB</title>
  <link href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex align-items-center min-vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm border-0 p-4 text-center">
          <div class="display-4 text-danger mb-2"><i class="bi bi-shield-lock-fill"></i></div>
          <h1 class="h3 fw-bold">403 — Akses Ditolak</h1>
          <p class="text-body-secondary">
            Peran Anda saat ini (<strong><?= esc((string) ($role ?? 'tidak diketahui')) ?></strong>) tidak memiliki izin untuk mengakses halaman atau sumber daya ini.
          </p>
          <div class="d-flex justify-content-center gap-2 mt-3">
            <a href="<?= base_url('dashboard') ?>" class="btn btn-primary">Kembali ke Dashboard</a>
            <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary">Beranda</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
