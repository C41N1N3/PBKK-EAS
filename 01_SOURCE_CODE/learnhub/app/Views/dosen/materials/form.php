<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<?php $isEdit = $material !== null; ?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="lh-card p-4">
      <h2 class="h5 fw-bold mb-1"><?= $isEdit ? 'Edit Materi Pembelajaran' : 'Tambah Materi Pembelajaran' ?></h2>
      <p class="small text-body-secondary mb-3"><?= esc($course['code']) ?> — <?= esc($course['title']) ?></p>

      <form action="<?= $isEdit ? base_url('dosen/materials/' . $material['id'] . '/update') : base_url('dosen/courses/' . $course['id'] . '/materials') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-8">
            <label for="title" class="form-label fw-semibold">Judul Materi</label>
            <input type="text" id="title" name="title" class="form-control" value="<?= esc((string) old('title', $material['title'] ?? '')) ?>" required>
          </div>
          <div class="col-md-4">
            <label for="week_number" class="form-label fw-semibold">Pekan Ke-</label>
            <input type="number" id="week_number" name="week_number" min="1" max="16" class="form-control" value="<?= esc((string) old('week_number', $material['week_number'] ?? '1')) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="materialType" class="form-label fw-semibold">Jenis Materi</label>
            <select id="materialType" name="type" class="form-select">
              <option value="file" <?= old('type', $material['type'] ?? 'file') === 'file' ? 'selected' : '' ?>>Unggah Berkas (PDF/DOCX/PPTX/TXT/ZIP, maks 10MB)</option>
              <option value="link" <?= old('type', $material['type'] ?? 'file') === 'link' ? 'selected' : '' ?>>Tautan Eksternal (URL)</option>
            </select>
          </div>
          <div class="col-12" id="materialFileGroup">
            <label for="material_file" class="form-label fw-semibold">Berkas Materi <?= $isEdit ? '(kosongkan jika tidak diganti)' : '' ?></label>
            <input type="file" id="material_file" name="material_file" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.zip">
            <div class="form-text">Berkas disimpan aman di luar direktori <code>public/</code> dan hanya dapat diunduh peserta terdaftar.</div>
          </div>
          <div class="col-12" id="materialLinkGroup" style="display:none;">
            <label for="external_url" class="form-label fw-semibold">URL Materi Eksternal</label>
            <input type="url" id="external_url" name="external_url" class="form-control" value="<?= esc((string) old('external_url', $material['external_url'] ?? '')) ?>" placeholder="https://...">
          </div>
          <div class="col-12">
            <label for="description" class="form-label fw-semibold">Deskripsi Singkat</label>
            <textarea id="description" name="description" rows="3" class="form-control"><?= esc((string) old('description', $material['description'] ?? '')) ?></textarea>
          </div>
        </div>

        <div class="mt-4 d-flex justify-content-between">
          <a href="<?= base_url('dosen/courses/' . $course['id']) ?>" class="btn btn-outline-secondary">Kembali</a>
          <button type="submit" class="btn btn-lh-primary px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Unggah Materi' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
