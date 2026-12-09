<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<?php $isEdit = $user !== null; ?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="lh-card p-4">
      <h2 class="h5 fw-bold mb-3"><?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' ?></h2>
      <form action="<?= $isEdit ? base_url('admin/users/' . $user['id'] . '/update') : base_url('admin/users') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control" value="<?= esc((string) old('name', $user['name'] ?? '')) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= esc((string) old('email', $user['email'] ?? '')) ?>" required>
          </div>
          <div class="col-md-4">
            <label for="role_id" class="form-label fw-semibold">Peran</label>
            <select id="role_id" name="role_id" class="form-select" required>
              <?php foreach ($roles as $r): ?>
                <option value="<?= esc((string) $r['id']) ?>" <?= (string) old('role_id', $user['role_id'] ?? '') === (string) $r['id'] ? 'selected' : '' ?>>
                  <?= esc($r['label']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="identifier_code" class="form-label fw-semibold">NIP / NRP</label>
            <input type="text" id="identifier_code" name="identifier_code" class="form-control" value="<?= esc((string) old('identifier_code', $user['identifier_code'] ?? '')) ?>">
          </div>
          <div class="col-md-4">
            <label for="is_active" class="form-label fw-semibold">Status Akun</label>
            <select id="is_active" name="is_active" class="form-select">
              <option value="1" <?= (string) old('is_active', $user['is_active'] ?? '1') === '1' ? 'selected' : '' ?>>Aktif</option>
              <option value="0" <?= (string) old('is_active', $user['is_active'] ?? '1') === '0' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
          </div>
          <div class="col-12">
            <label for="password" class="form-label fw-semibold">Kata Sandi <?= $isEdit ? '(kosongkan jika tidak diubah)' : '(min. 8 karakter)' ?></label>
            <input type="password" id="password" name="password" class="form-control" <?= $isEdit ? '' : 'required minlength="8"' ?>>
          </div>
          <div class="col-12">
            <label for="bio" class="form-label fw-semibold">Bio / Keterangan</label>
            <textarea id="bio" name="bio" rows="2" class="form-control"><?= esc((string) old('bio', $user['bio'] ?? '')) ?></textarea>
          </div>
        </div>
        <div class="mt-4 d-flex justify-content-between">
          <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary">Batal</a>
          <button type="submit" class="btn btn-lh-primary px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Buat Pengguna' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
