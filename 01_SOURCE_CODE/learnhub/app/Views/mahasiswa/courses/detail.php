<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="lh-card p-4 mb-4">
  <span class="badge text-bg-primary mb-2"><?= esc($course['code']) ?></span>
  <h2 class="h4 fw-bold mb-1"><?= esc($course['title']) ?></h2>
  <p class="small text-body-secondary mb-1">Dosen Pengampu: <strong><?= esc($course['instructor_name']) ?></strong> &bull; <?= esc($course['semester']) ?></p>
  <p class="small text-body-secondary mb-0"><?= esc((string) $course['description']) ?></p>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="lh-card p-3 mb-4">
      <h3 class="h6 fw-bold mb-3"><i class="bi bi-folder2-open text-primary me-1"></i> Materi Pembelajaran</h3>
      <?php if ($materials === []): ?>
        <p class="small text-body-secondary mb-0">Belum ada materi pada mata kuliah ini.</p>
      <?php else: ?>
        <div class="list-group list-group-flush">
          <?php foreach ($materials as $m): ?>
            <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-start gap-3">
              <div>
                <span class="badge text-bg-secondary me-1">Pekan <?= esc((string) $m['week_number']) ?></span>
                <span class="fw-semibold"><?= esc($m['title']) ?></span>
                <p class="small text-body-secondary mb-0 mt-1"><?= esc((string) $m['description']) ?></p>
              </div>
              <div class="text-nowrap">
                <?php if ($m['type'] === 'link'): ?>
                  <a href="<?= esc((string) $m['external_url']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka
                  </a>
                <?php else: ?>
                  <a href="<?= base_url('materials/' . $m['id'] . '/download') ?>" class="btn btn-sm btn-lh-primary">
                    <i class="bi bi-download me-1"></i> Unduh
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="lh-card p-3">
      <h3 class="h6 fw-bold mb-3"><i class="bi bi-clipboard-check text-success me-1"></i> Tugas Mata Kuliah</h3>
      <?php if ($assignments === []): ?>
        <p class="small text-body-secondary mb-0">Belum ada tugas pada mata kuliah ini.</p>
      <?php else: ?>
        <div class="list-group list-group-flush">
          <?php foreach ($assignments as $a): ?>
            <div class="list-group-item px-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
              <div>
                <div class="fw-semibold"><?= esc($a['title']) ?></div>
                <div class="small text-body-secondary">Tenggat: <?= esc($a['due_date']) ?> &bull; Maks: <?= esc((string) $a['max_score']) ?></div>
              </div>
              <div class="d-flex align-items-center gap-2">
                <?php if ($a['score'] !== null): ?>
                  <span class="badge text-bg-success">Nilai: <?= number_format((float) $a['score'], 1) ?></span>
                <?php elseif ($a['submission_id'] !== null): ?>
                  <span class="badge <?= (int) $a['is_late'] === 1 ? 'text-bg-danger' : 'text-bg-info' ?>">
                    <?= (int) $a['is_late'] === 1 ? 'Terlambat' : 'Tepat Waktu' ?>
                  </span>
                <?php else: ?>
                  <span class="badge text-bg-warning text-dark">Belum</span>
                <?php endif; ?>
                <a href="<?= base_url('mahasiswa/assignments/' . $a['id']) ?>" class="btn btn-sm btn-outline-primary">Buka Tugas</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="lh-card p-3">
      <h3 class="h6 fw-bold mb-3"><i class="bi bi-megaphone-fill text-warning me-1"></i> Pengumuman Kelas</h3>
      <?php if ($announcements === []): ?>
        <p class="small text-body-secondary mb-0">Belum ada pengumuman di kelas ini.</p>
      <?php else: ?>
        <?php foreach ($announcements as $ann): ?>
          <div class="border-bottom pb-2 mb-2">
            <div class="fw-semibold small"><?= esc($ann['title']) ?></div>
            <div class="small text-body-secondary"><?= esc($ann['content']) ?></div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
