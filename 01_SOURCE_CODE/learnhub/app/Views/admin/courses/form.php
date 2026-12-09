<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<?php $isEdit = $course !== null; ?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="lh-card p-4">
      <h2 class="h5 fw-bold mb-3"><?= $isEdit ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah Baru' ?></h2>
      <form action="<?= $isEdit ? base_url('admin/courses/' . $course['id'] . '/update') : base_url('admin/courses') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-4">
            <label for="code" class="form-label fw-semibold">Kode Mata Kuliah</label>
            <input type="text" id="code" name="code" class="form-control" value="<?= esc((string) old('code', $course['code'] ?? '')) ?>" placeholder="EF234501-D" required>
          </div>
          <div class="col-md-8">
            <label for="title" class="form-label fw-semibold">Nama Mata Kuliah</label>
            <input type="text" id="title" name="title" class="form-control" value="<?= esc((string) old('title', $course['title'] ?? '')) ?>" required>
          </div>
          <div class="col-md-4">
            <label for="semester" class="form-label fw-semibold">Semester</label>
            <input type="text" id="semester" name="semester" class="form-control" value="<?= esc((string) old('semester', $course['semester'] ?? 'Gasal 2026/2027')) ?>" required>
          </div>
          <div class="col-md-4">
            <label for="credits" class="form-label fw-semibold">SKS</label>
            <input type="number" id="credits" name="credits" min="1" max="6" class="form-control" value="<?= esc((string) old('credits', $course['credits'] ?? '3')) ?>" required>
          </div>
          <div class="col-md-4">
            <label for="enrollment_key" class="form-label fw-semibold">Kode Gabung Kelas</label>
            <input type="text" id="enrollment_key" name="enrollment_key" class="form-control" value="<?= esc((string) old('enrollment_key', $course['enrollment_key'] ?? '')) ?>" placeholder="PBKK2026D" required>
          </div>
          <div class="col-md-8">
            <label for="instructor_id" class="form-label fw-semibold">Dosen Pengampu</label>
            <select id="instructor_id" name="instructor_id" class="form-select" required>
              <?php foreach ($instructors as $inst): ?>
                <option value="<?= esc((string) $inst['id']) ?>" <?= (string) old('instructor_id', $course['instructor_id'] ?? '') === (string) $inst['id'] ? 'selected' : '' ?>>
                  <?= esc($inst['name']) ?> (<?= esc($inst['email']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="status" class="form-label fw-semibold">Status</label>
            <select id="status" name="status" class="form-select">
              <option value="active" <?= old('status', $course['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
              <option value="archived" <?= old('status', $course['status'] ?? 'active') === 'archived' ? 'selected' : '' ?>>Arsip</option>
            </select>
          </div>
          <div class="col-12">
            <label for="description" class="form-label fw-semibold">Deskripsi Mata Kuliah</label>
            <textarea id="description" name="description" rows="3" class="form-control"><?= esc((string) old('description', $course['description'] ?? '')) ?></textarea>
          </div>
        </div>
        <div class="mt-4 d-flex justify-content-between">
          <a href="<?= base_url('admin/courses') ?>" class="btn btn-outline-secondary">Batal</a>
          <button type="submit" class="btn btn-lh-primary px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Buat Mata Kuliah' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
