<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="lh-card p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h2 class="h5 fw-bold mb-0">Profil Akun</h2>
          <p class="small text-body-secondary mb-0">Perbarui identitas dan kata sandi akun Anda.</p>
        </div>
        <span class="badge badge-role-<?= esc($user['role_name']) ?> px-3 py-2"><?= esc($user['role_label']) ?></span>
      </div>

      <form action="<?= base_url('profile') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control" value="<?= esc((string) old('name', $user['name'])) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="identifier_code" class="form-label fw-semibold">NIP / NRP / Kode</label>
            <input type="text" id="identifier_code" name="identifier_code" class="form-control" value="<?= esc((string) old('identifier_code', $user['identifier_code'])) ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" class="form-control" value="<?= esc($user['email']) ?>" disabled>
          </div>
          <div class="col-md-6">
            <label for="new_password" class="form-label fw-semibold">Kata Sandi Baru (opsional)</label>
            <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
          </div>
          <div class="col-12">
            <label for="bio" class="form-label fw-semibold">Bio Singkat</label>
            <textarea id="bio" name="bio" rows="3" class="form-control"><?= esc((string) old('bio', $user['bio'])) ?></textarea>
          </div>
        </div>
        <div class="mt-4 d-flex justify-content-end">
          <button type="submit" class="btn btn-lh-primary px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
