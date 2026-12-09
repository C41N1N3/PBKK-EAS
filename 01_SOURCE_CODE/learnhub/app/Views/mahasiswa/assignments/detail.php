<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="mb-3">
  <a href="<?= base_url('mahasiswa/courses/' . $course['id']) ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke <?= esc($course['code']) ?>
  </a>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="lh-card p-4 mb-4">
      <span class="badge text-bg-primary mb-2"><?= esc($course['code']) ?> — <?= esc($course['title']) ?></span>
      <h2 class="h4 fw-bold mb-2"><?= esc($assignment['title']) ?></h2>
      <div class="small text-body-secondary mb-3">
        Tenggat: <strong><?= esc($assignment['due_date']) ?></strong> &bull; Nilai Maks: <strong><?= esc((string) $assignment['max_score']) ?></strong>
      </div>
      <div class="p-3 rounded bg-body-tertiary small"><?= nl2br(esc($assignment['instructions'])) ?></div>
    </div>

    <div class="lh-card p-4">
      <h3 class="h6 fw-bold mb-3"><?= $submission ? 'Perbarui Pengumpulan Tugas' : 'Formulir Pengumpulan Tugas' ?></h3>
      <form action="<?= base_url('mahasiswa/assignments/' . $assignment['id'] . '/submit') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="answer_text" class="form-label fw-semibold">Catatan / Ringkasan Jawaban</label>
          <textarea id="answer_text" name="answer_text" rows="4" class="form-control" placeholder="Tuliskan jawaban atau tautan repositori proyek Anda..."><?= esc((string) old('answer_text', $submission['answer_text'] ?? '')) ?></textarea>
        </div>
        <div class="mb-3">
          <label for="submission_file" class="form-label fw-semibold">Lampiran Berkas (PDF/DOCX/PPTX/TXT/ZIP, maks 10MB)</label>
          <input type="file" id="submission_file" name="submission_file" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.zip">
        </div>
        <button type="submit" class="btn btn-lh-primary px-4">
          <i class="bi bi-send-fill me-1"></i> <?= $submission ? 'Simpan Pembaruan' : 'Kumpulkan Tugas' ?>
        </button>
      </form>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="lh-card p-4">
      <h3 class="h6 fw-bold mb-3">Status Pengumpulan &amp; Penilaian</h3>
      <?php if (! $submission): ?>
        <p class="small text-body-secondary mb-0">Anda belum mengumpulkan tugas ini. Sistem akan mendeteksi otomatis apakah pengumpulan Anda tepat waktu atau terlambat.</p>
      <?php else: ?>
        <div class="mb-2">
          <span class="badge <?= (int) $submission['is_late'] === 1 ? 'text-bg-danger' : 'text-bg-success' ?> px-3 py-2">
            <?= (int) $submission['is_late'] === 1 ? 'Dikumpulkan Terlambat' : 'Dikumpulkan Tepat Waktu' ?>
          </span>
        </div>
        <div class="small text-body-secondary mb-2">Waktu pengumpulan: <strong><?= esc($submission['submitted_at']) ?></strong></div>
        <?php if (! empty($submission['file_path'])): ?>
          <div class="mb-3">
            <a href="<?= base_url('submissions/' . $submission['id'] . '/download') ?>" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-download me-1"></i> <?= esc((string) $submission['original_name']) ?>
            </a>
          </div>
        <?php endif; ?>

        <hr>
        <?php if ($submission['score'] !== null): ?>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-semibold">Nilai Dosen:</span>
            <span class="h4 fw-bold text-success mb-0"><?= number_format((float) $submission['score'], 2) ?> / <?= esc((string) $assignment['max_score']) ?></span>
          </div>
          <div class="small text-body-secondary mb-1">Dinilai pada: <?= esc((string) $submission['graded_at']) ?></div>
          <div class="p-3 rounded bg-body-tertiary small">
            <strong>Feedback:</strong><br><?= nl2br(esc((string) ($submission['feedback'] ?: 'Tidak ada catatan tambahan.'))) ?>
          </div>
        <?php else: ?>
          <div class="alert alert-info small mb-0">Pengumpulan Anda sedang menunggu penilaian dari dosen pengampu.</div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
