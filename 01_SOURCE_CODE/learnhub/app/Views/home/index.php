<?= $this->extend('layouts/guest') ?>
<?= $this->section('content') ?>

<section class="lh-hero mb-4 shadow-sm">
  <div class="row align-items-center g-4">
    <div class="col-lg-8">
      <span class="badge bg-warning text-dark fw-semibold mb-3 px-3 py-2">PBKK Kelas D &bull; Kelompok 15</span>
      <h1 class="display-5 fw-bold mb-3">LEARNHUB — Learning Management System Terpadu</h1>
      <p class="lead opacity-90 mb-4">
        Kelola mata kuliah, distribusi materi pembelajaran, pengumpulan tugas otomatis, dan penilaian akademik secara terstruktur dengan kontrol akses berbasis peran (Admin, Dosen, Mahasiswa).
      </p>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('login') ?>" class="btn btn-light btn-lg fw-semibold text-primary px-4">
          <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Portal
        </a>
        <a href="<?= base_url('register') ?>" class="btn btn-outline-light btn-lg px-4">
          <i class="bi bi-person-plus me-2"></i>Daftar Mahasiswa
        </a>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="row g-3 text-center">
        <div class="col-6">
          <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-25">
            <div class="h2 fw-bold mb-0"><?= esc((string) $stats['courses']) ?></div>
            <div class="small opacity-75">Mata Kuliah Aktif</div>
          </div>
        </div>
        <div class="col-6">
          <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-25">
            <div class="h2 fw-bold mb-0"><?= esc((string) $stats['students']) ?></div>
            <div class="small opacity-75">Mahasiswa</div>
          </div>
        </div>
        <div class="col-6">
          <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-25">
            <div class="h2 fw-bold mb-0"><?= esc((string) $stats['instructors']) ?></div>
            <div class="small opacity-75">Dosen Pengampu</div>
          </div>
        </div>
        <div class="col-6">
          <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-25">
            <div class="h2 fw-bold mb-0"><?= esc((string) $stats['materials']) ?></div>
            <div class="small opacity-75">Materi Modul</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="mb-5">
  <h2 class="h4 fw-bold mb-3">Tiga Portal Terintegrasi</h2>
  <div class="row g-3">
    <div class="col-md-4">
      <div class="lh-kpi-card">
        <div class="lh-kpi-icon bg-primary bg-opacity-10 text-primary mb-3"><i class="bi bi-shield-check"></i></div>
        <h3 class="h5 fw-bold">Administrator</h3>
        <p class="text-body-secondary small mb-0">Dashboard KPI &amp; grafik analitik, manajemen akun lintas peran, pengaturan mata kuliah, serta ekspor laporan PDF, Excel, dan CSV.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="lh-kpi-card">
        <div class="lh-kpi-icon bg-success bg-opacity-10 text-success mb-3"><i class="bi bi-easel2"></i></div>
        <h3 class="h5 fw-bold">Dosen Pengampu</h3>
        <p class="text-body-secondary small mb-0">Unggah materi PDF/DOCX/PPTX atau tautan, kelola tugas bertenggat, evaluasi pengumpulan mahasiswa dengan nilai 0–100 &amp; feedback, serta rekap nilai kelas.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="lh-kpi-card">
        <div class="lh-kpi-icon bg-warning bg-opacity-10 text-warning mb-3"><i class="bi bi-mortarboard"></i></div>
        <h3 class="h5 fw-bold">Mahasiswa</h3>
        <p class="text-body-secondary small mb-0">Gabung kelas via kode kelas atau katalog, unduh materi dengan aman, kumpulkan tugas dengan deteksi tepat waktu/terlambat, dan pantau transkrip nilai.</p>
      </div>
    </div>
  </div>
</section>

<section class="mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold mb-0">Mata Kuliah Semester Gasal 2026/2027</h2>
    <a href="<?= base_url('login') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
  </div>
  <div class="row g-3">
    <?php foreach ($courses as $c): ?>
      <div class="col-md-6">
        <div class="lh-card p-3 h-100 d-flex flex-column justify-content-between">
          <div>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge text-bg-primary"><?= esc($c['code']) ?></span>
              <span class="small text-body-secondary"><?= esc((string) $c['credits']) ?> SKS &bull; <?= esc($c['semester']) ?></span>
            </div>
            <h3 class="h6 fw-bold mb-1"><?= esc($c['title']) ?></h3>
            <p class="small text-body-secondary mb-2"><?= esc(mb_strimwidth((string) $c['description'], 0, 140, '...')) ?></p>
          </div>
          <div class="d-flex justify-content-between align-items-center pt-2 border-top small text-body-secondary">
            <span><i class="bi bi-person-badge me-1"></i><?= esc($c['instructor_name']) ?></span>
            <span><i class="bi bi-people me-1"></i><?= esc((string) $c['student_count']) ?> mhs</span>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?= $this->endSection() ?>
