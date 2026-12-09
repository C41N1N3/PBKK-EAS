<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'LEARNHUB — LMS') ?></title>
  <link href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/learnhub.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg border-bottom bg-body sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
      <span class="lh-brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
      <span>LEARNHUB</span>
    </a>
    <div class="d-flex align-items-center gap-2">
      <button type="button" class="btn btn-outline-secondary btn-sm" data-toggle-theme aria-label="Ubah mode tampilan">
        <i data-theme-icon class="bi bi-moon-stars-fill"></i>
      </button>
      <?php if (session()->get('logged_in')): ?>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-lh-primary btn-sm">Ke Dashboard</a>
      <?php else: ?>
        <a href="<?= base_url('login') ?>" class="btn btn-outline-primary btn-sm">Masuk</a>
        <a href="<?= base_url('register') ?>" class="btn btn-lh-primary btn-sm">Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="flex-grow-1">
  <div class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
          <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
            <li><?= esc((string) $err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
  </div>
</main>

<footer class="border-top py-3 small text-body-secondary">
  <div class="container d-flex flex-wrap justify-content-between gap-2">
    <span><strong>LEARNHUB</strong> — Learning Management System &bull; PBKK Kelas D Kelompok 15</span>
    <span>Dosen Pengampu: Fajar Baskoro, S.Kom., M.T.</span>
  </div>
</footer>

<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/learnhub.js') ?>"></script>
</body>
</html>
