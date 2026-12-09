<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="small text-body-secondary">Kelas Aktif</div>
      <div class="h3 fw-bold mb-0"><?= count($myCourses) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="small text-body-secondary">Total Tugas</div>
      <div class="h3 fw-bold mb-0"><?= count($assignments) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="small text-body-secondary">Belum Dikumpulkan</div>
      <div class="h3 fw-bold text-warning mb-0">
        <?= count(array_filter($assignments, static fn (array $a): bool => $a['submission_id'] === null)) ?>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="small text-body-secondary">Rata-Rata Nilai</div>
      <div class="h3 fw-bold text-success mb-0"><?= number_format((float) $avgScore, 1) ?></div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="lh-card p-3 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Kelas Aktif Saya</h2>
        <a href="<?= base_url('mahasiswa/courses') ?>" class="btn btn-sm btn-outline-primary">Katalog / Gabung Kelas</a>
      </div>
      <div class="row g-2">
        <?php foreach ($myCourses as $c): ?>
          <div class="col-md-6">
            <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between">
              <div>
                <span class="badge text-bg-primary mb-1"><?= esc($c['code']) ?></span>
                <div class="fw-bold small"><?= esc($c['title']) ?></div>
                <div class="small text-body-secondary mb-2"><?= esc($c['instructor_name']) ?></div>
              </div>
              <a href="<?= base_url('mahasiswa/courses/' . $c['id']) ?>" class="btn btn-sm btn-lh-primary w-100">Masuk Kelas</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="lh-card p-3">
      <h2 class="h6 fw-bold mb-3">Daftar &amp; Tenggat Tugas</h2>
      <div class="list-group list-group-flush">
        <?php foreach ($assignments as $a): ?>
          <a href="<?= base_url('mahasiswa/assignments/' . $a['id']) ?>" class="list-group-item list-group-item-action px-0">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div>
                <div class="fw-semibold small"><?= esc($a['course_code']) ?> — <?= esc($a['title']) ?></div>
                <div class="small text-body-secondary">Tenggat: <?= esc($a['due_date']) ?></div>
              </div>
              <div>
                <?php if ($a['score'] !== null): ?>
                  <span class="badge text-bg-success">Nilai <?= number_format((float) $a['score'], 1) ?></span>
                <?php elseif ($a['submission_id'] !== null): ?>
                  <span class="badge <?= (int) $a['is_late'] === 1 ? 'text-bg-danger' : 'text-bg-info' ?>">
                    <?= (int) $a['is_late'] === 1 ? 'Dikumpulkan (Terlambat)' : 'Dikumpulkan' ?>
                  </span>
                <?php else: ?>
                  <span class="badge text-bg-warning text-dark">Belum Dikumpulkan</span>
                <?php endif; ?>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="lh-card p-3">
      <h2 class="h6 fw-bold mb-3"><i class="bi bi-megaphone-fill text-warning me-1"></i> Pengumuman Terbaru</h2>
      <?php foreach ($announcements as $ann): ?>
        <div class="border-bottom pb-2 mb-2">
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-semibold small"><?= esc($ann['title']) ?></span>
            <span class="badge text-bg-light border text-dark"><?= esc($ann['course_code'] ?? 'Umum') ?></span>
          </div>
          <p class="small text-body-secondary mb-1 mt-1"><?= esc($ann['content']) ?></p>
          <div class="small text-body-secondary">Oleh <?= esc($ann['author_name']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
