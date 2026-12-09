<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h2 class="h5 fw-bold mb-0"><?= esc($assignment['title']) ?></h2>
    <p class="small text-body-secondary mb-0"><?= esc($course['code']) ?> &bull; Tenggat: <?= esc($assignment['due_date']) ?> &bull; Maks: <?= esc((string) $assignment['max_score']) ?></p>
  </div>
  <a href="<?= base_url('dosen/courses/' . $course['id']) ?>" class="btn btn-outline-secondary btn-sm">Kembali ke Kelas</a>
</div>

<?php if ($submissions === []): ?>
  <div class="lh-card p-4 text-center text-body-secondary">Belum ada mahasiswa yang mengumpulkan tugas ini.</div>
<?php else: ?>
  <div class="d-grid gap-3">
    <?php foreach ($submissions as $s): ?>
      <div class="lh-card p-3">
        <div class="row g-3 align-items-start">
          <div class="col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
              <span class="fw-bold"><?= esc($s['student_name']) ?></span>
              <span class="small text-body-secondary">(<?= esc($s['student_nrp']) ?>)</span>
              <span class="badge <?= (int) $s['is_late'] === 1 ? 'text-bg-danger' : 'text-bg-success' ?>">
                <?= (int) $s['is_late'] === 1 ? 'Terlambat' : 'Tepat Waktu' ?>
              </span>
              <?php if ($s['score'] !== null): ?>
                <span class="badge text-bg-primary">Nilai: <?= number_format((float) $s['score'], 2) ?></span>
              <?php else: ?>
                <span class="badge text-bg-warning text-dark">Belum Dinilai</span>
              <?php endif; ?>
            </div>
            <div class="small text-body-secondary mb-2">Dikumpulkan pada: <?= esc($s['submitted_at']) ?></div>
            <?php if (! empty($s['answer_text'])): ?>
              <div class="p-2 rounded bg-body-tertiary small mb-2"><?= nl2br(esc($s['answer_text'])) ?></div>
            <?php endif; ?>
            <?php if (! empty($s['file_path'])): ?>
              <a href="<?= base_url('submissions/' . $s['id'] . '/download') ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-download me-1"></i> Unduh <?= esc((string) $s['original_name']) ?>
              </a>
            <?php endif; ?>
          </div>
          <div class="col-lg-5">
            <form action="<?= base_url('dosen/submissions/' . $s['id'] . '/grade') ?>" method="post" class="border rounded-3 p-3 bg-body-tertiary">
              <?= csrf_field() ?>
              <div class="row g-2">
                <div class="col-4">
                  <label class="form-label small fw-semibold mb-1">Nilai (0–<?= esc((string) $assignment['max_score']) ?>)</label>
                  <input type="number" name="score" step="0.5" min="0" max="<?= esc((string) $assignment['max_score']) ?>" class="form-control form-control-sm" value="<?= esc($s['score'] !== null ? (string) $s['score'] : '') ?>" required>
                </div>
                <div class="col-8">
                  <label class="form-label small fw-semibold mb-1">Feedback Dosen</label>
                  <input type="text" name="feedback" class="form-control form-control-sm" value="<?= esc((string) ($s['feedback'] ?? '')) ?>" placeholder="Catatan evaluasi...">
                </div>
                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-sm btn-lh-primary">Simpan Nilai</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
