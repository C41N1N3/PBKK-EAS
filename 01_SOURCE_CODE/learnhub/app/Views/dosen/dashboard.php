<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="small text-body-secondary">Kelas Diampu</div>
      <div class="h3 fw-bold mb-0"><?= count($courses) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="small text-body-secondary">Total Mahasiswa</div>
      <div class="h3 fw-bold mb-0"><?= esc((string) $totalStudents) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="small text-body-secondary">Materi Terunggah</div>
      <div class="h3 fw-bold mb-0"><?= esc((string) $totalMaterials) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="small text-body-secondary">Menunggu Penilaian</div>
      <div class="h3 fw-bold text-warning mb-0"><?= count($pendingSubs) ?></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="lh-card p-3 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Kelas yang Anda Ampu</h2>
        <a href="<?= base_url('dosen/courses') ?>" class="btn btn-sm btn-outline-primary">Kelola Semua</a>
      </div>
      <div class="d-grid gap-2">
        <?php foreach ($courses as $c): ?>
          <div class="border rounded-3 p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <span class="badge text-bg-primary mb-1"><?= esc($c['code']) ?></span>
              <span class="badge text-bg-light border text-dark ms-1">Kode: <?= esc($c['enrollment_key']) ?></span>
              <div class="fw-bold"><?= esc($c['title']) ?></div>
              <div class="small text-body-secondary">
                <?= esc((string) $c['student_count']) ?> mahasiswa &bull; <?= esc((string) $c['material_count']) ?> materi &bull; <?= esc((string) $c['assignment_count']) ?> tugas
              </div>
            </div>
            <div class="d-flex gap-2">
              <a href="<?= base_url('dosen/courses/' . $c['id']) ?>" class="btn btn-sm btn-lh-primary">Buka Kelas</a>
              <a href="<?= base_url('dosen/courses/' . $c['id'] . '/gradebook') ?>" class="btn btn-sm btn-outline-secondary">Rekap Nilai</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="lh-card p-3 h-100">
      <h2 class="h6 fw-bold mb-3">Pengumpulan Tugas Perlu Dinilai</h2>
      <?php if ($pendingSubs === []): ?>
        <p class="small text-body-secondary mb-0">Seluruh pengumpulan tugas sudah dinilai.</p>
      <?php else: ?>
        <div class="list-group list-group-flush">
          <?php foreach ($pendingSubs as $ps): ?>
            <a href="<?= base_url('dosen/assignments/' . $ps['assignment_id'] . '/submissions') ?>" class="list-group-item list-group-item-action px-0">
              <div class="d-flex justify-content-between">
                <span class="fw-semibold small"><?= esc($ps['student_name']) ?></span>
                <span class="badge <?= (int) $ps['is_late'] === 1 ? 'text-bg-danger' : 'text-bg-success' ?>">
                  <?= (int) $ps['is_late'] === 1 ? 'Terlambat' : 'Tepat Waktu' ?>
                </span>
              </div>
              <div class="small text-body-secondary"><?= esc($ps['course_code']) ?> — <?= esc($ps['assignment_title']) ?></div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
