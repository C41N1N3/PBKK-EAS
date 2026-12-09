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
<body>
<?php
$role = (string) session()->get('role');
$uri  = trim((string) service('uri')->getPath(), '/');
?>
<div class="lh-shell">
  <aside id="lhSidebar" class="lh-sidebar">
    <a href="<?= base_url('dashboard') ?>" class="lh-brand">
      <span class="lh-brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
      <span>LEARNHUB</span>
    </a>

    <nav class="lh-nav" aria-label="Menu Utama">
      <?php if ($role === 'admin'): ?>
        <div class="lh-nav-label">Administrator</div>
        <a href="<?= base_url('admin/dashboard') ?>" class="lh-nav-link <?= str_starts_with($uri, 'admin/dashboard') ? 'active' : '' ?>">
          <i class="bi bi-speedometer2"></i> Dashboard KPI
        </a>
        <a href="<?= base_url('admin/users') ?>" class="lh-nav-link <?= str_starts_with($uri, 'admin/users') ? 'active' : '' ?>">
          <i class="bi bi-people-fill"></i> Manajemen Pengguna
        </a>
        <a href="<?= base_url('admin/courses') ?>" class="lh-nav-link <?= str_starts_with($uri, 'admin/courses') ? 'active' : '' ?>">
          <i class="bi bi-journal-bookmark-fill"></i> Mata Kuliah &amp; Kelas
        </a>
        <a href="<?= base_url('admin/reports') ?>" class="lh-nav-link <?= str_starts_with($uri, 'admin/reports') ? 'active' : '' ?>">
          <i class="bi bi-file-earmark-bar-graph-fill"></i> Monitoring &amp; Laporan
        </a>
      <?php elseif ($role === 'dosen'): ?>
        <div class="lh-nav-label">Portal Dosen</div>
        <a href="<?= base_url('dosen/dashboard') ?>" class="lh-nav-link <?= str_starts_with($uri, 'dosen/dashboard') ? 'active' : '' ?>">
          <i class="bi bi-grid-1x2-fill"></i> Dashboard Dosen
        </a>
        <a href="<?= base_url('dosen/courses') ?>" class="lh-nav-link <?= str_starts_with($uri, 'dosen/courses') || str_starts_with($uri, 'dosen/materials') || str_starts_with($uri, 'dosen/assignments') ? 'active' : '' ?>">
          <i class="bi bi-easel2-fill"></i> Kelas yang Diampu
        </a>
      <?php elseif ($role === 'mahasiswa'): ?>
        <div class="lh-nav-label">Portal Mahasiswa</div>
        <a href="<?= base_url('mahasiswa/dashboard') ?>" class="lh-nav-link <?= str_starts_with($uri, 'mahasiswa/dashboard') ? 'active' : '' ?>">
          <i class="bi bi-house-door-fill"></i> Dashboard Saya
        </a>
        <a href="<?= base_url('mahasiswa/courses') ?>" class="lh-nav-link <?= str_starts_with($uri, 'mahasiswa/courses') || str_starts_with($uri, 'mahasiswa/assignments') ? 'active' : '' ?>">
          <i class="bi bi-book-half"></i> Kelas &amp; Katalog
        </a>
        <a href="<?= base_url('mahasiswa/grades') ?>" class="lh-nav-link <?= str_starts_with($uri, 'mahasiswa/grades') ? 'active' : '' ?>">
          <i class="bi bi-award-fill"></i> Nilai &amp; Feedback
        </a>
      <?php endif; ?>

      <div class="lh-nav-label mt-3">Akun</div>
      <a href="<?= base_url('profile') ?>" class="lh-nav-link <?= $uri === 'profile' ? 'active' : '' ?>">
        <i class="bi bi-person-circle"></i> Profil Saya
      </a>
    </nav>

    <div class="p-3 border-top border-secondary border-opacity-25">
      <div class="small text-white fw-semibold text-truncate"><?= esc((string) session()->get('name')) ?></div>
      <div class="small text-secondary mb-2 text-truncate"><?= esc((string) session()->get('role_label')) ?></div>
      <form action="<?= base_url('logout') ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline-light btn-sm w-100">
          <i class="bi bi-box-arrow-right me-1"></i> Keluar
        </button>
      </form>
    </div>
  </aside>

  <div class="lh-main">
    <header class="lh-topbar">
      <div class="d-flex align-items-center gap-2">
        <button id="lhSidebarToggle" class="btn btn-outline-secondary btn-sm d-lg-none" type="button" aria-label="Toggle menu">
          <i class="bi bi-list fs-5"></i>
        </button>
        <h1 class="h6 mb-0 fw-bold text-truncate"><?= esc($pageHeading ?? $title ?? 'LEARNHUB') ?></h1>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-toggle-theme aria-label="Ubah mode tampilan">
          <i data-theme-icon class="bi bi-moon-stars-fill"></i>
        </button>
        <span class="badge badge-role-<?= esc($role) ?> d-none d-sm-inline-block px-2 py-2">
          <?= esc((string) session()->get('role_label')) ?>
        </span>
      </div>
    </header>

    <main class="lh-content">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i><?= esc((string) session()->getFlashdata('success')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('info')): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
          <i class="bi bi-info-circle-fill me-2"></i><?= esc((string) session()->getFlashdata('info')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc((string) session()->getFlashdata('error')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Periksa kembali isian formulir:</div>
          <ul class="mb-0 ps-3">
            <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
              <li><?= esc((string) $err) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </main>

    <footer class="border-top py-3 px-4 small text-body-secondary d-flex flex-wrap justify-content-between gap-2">
      <span><strong>LEARNHUB LMS</strong> — Final Project EAS PBKK Kelas D (Kelompok 15)</span>
      <span>CodeIgniter 4 &bull; MySQL 8 &bull; Bootstrap 5</span>
    </footer>
  </div>
</div>

<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/learnhub.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
