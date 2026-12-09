<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<?php
$isEdit      = $assignment !== null;
$dueFormatted = $isEdit ? date('Y-m-d\TH:i', strtotime((string) $assignment['due_date'])) : date('Y-m-d\T23:59', strtotime('+7 days'));
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="lh-card p-4">
      <h2 class="h5 fw-bold mb-1"><?= $isEdit ? 'Edit Tugas' : 'Buat Tugas Baru' ?></h2>
      <p class="small text-body-secondary mb-3"><?= esc($course['code']) ?> — <?= esc($course['title']) ?></p>

      <form action="<?= $isEdit ? base_url('dosen/assignments/' . $assignment['id'] . '/update') : base_url('dosen/courses/' . $course['id'] . '/assignments') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-12">
            <label for="title" class="form-label fw-semibold">Judul Tugas</label>
            <input type="text" id="title" name="title" class="form-control" value="<?= esc((string) old('title', $assignment['title'] ?? '')) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="due_date" class="form-label fw-semibold">Tenggat Pengumpulan</label>
            <input type="datetime-local" id="due_date" name="due_date" class="form-control" value="<?= esc((string) old('due_date', $dueFormatted)) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="max_score" class="form-label fw-semibold">Nilai Maksimal</label>
            <input type="number" id="max_score" name="max_score" min="10" max="100" class="form-control" value="<?= esc((string) old('max_score', $assignment['max_score'] ?? '100')) ?>" required>
          </div>
          <div class="col-12">
            <label for="instructions" class="form-label fw-semibold">Instruksi &amp; Kriteria Penilaian</label>
            <textarea id="instructions" name="instructions" rows="4" class="form-control" required><?= esc((string) old('instructions', $assignment['instructions'] ?? '')) ?></textarea>
          </div>
          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="allow_late" name="allow_late" value="1" <?= (int) old('allow_late', $assignment['allow_late'] ?? 1) === 1 ? 'checked' : '' ?>>
              <label class="form-check-label" for="allow_late">Izinkan pengumpulan melewati tenggat (akan ditandai otomatis sebagai Terlambat)</label>
            </div>
          </div>
        </div>
        <div class="mt-4 d-flex justify-content-between">
          <a href="<?= base_url('dosen/courses/' . $course['id']) ?>" class="btn btn-outline-secondary">Kembali</a>
          <button type="submit" class="btn btn-lh-primary px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Publikasikan Tugas' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
