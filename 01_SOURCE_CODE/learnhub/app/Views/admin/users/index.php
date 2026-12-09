<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h2 class="h5 fw-bold mb-0">Manajemen Pengguna</h2>
    <p class="small text-body-secondary mb-0">Kelola akun Admin, Dosen, dan Mahasiswa serta status aktivasi.</p>
  </div>
  <a href="<?= base_url('admin/users/create') ?>" class="btn btn-lh-primary btn-sm">
    <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna
  </a>
</div>

<div class="lh-card p-3 mb-3">
  <form method="get" action="<?= base_url('admin/users') ?>" class="row g-2 align-items-center">
    <div class="col-md-5">
      <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($search) ?>" placeholder="Cari nama, email, atau NIP/NRP...">
    </div>
    <div class="col-md-3">
      <select name="role" class="form-select form-select-sm">
        <option value="">Semua Peran</option>
        <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Administrator</option>
        <option value="dosen" <?= $roleFilter === 'dosen' ? 'selected' : '' ?>>Dosen</option>
        <option value="mahasiswa" <?= $roleFilter === 'mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
      </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
      <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
    </div>
  </form>
</div>

<div class="lh-card p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Nama &amp; Email</th>
          <th>NIP / NRP</th>
          <th>Peran</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td>
              <div class="fw-semibold"><?= esc($u['name']) ?></div>
              <div class="small text-body-secondary"><?= esc($u['email']) ?></div>
            </td>
            <td class="small"><?= esc($u['identifier_code'] ?: '-') ?></td>
            <td><span class="badge badge-role-<?= esc($u['role_name']) ?>"><?= esc($u['role_label']) ?></span></td>
            <td>
              <?php if ((int) $u['is_active'] === 1): ?>
                <span class="badge text-bg-success">Aktif</span>
              <?php else: ?>
                <span class="badge text-bg-secondary">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td class="text-end text-nowrap">
              <a href="<?= base_url('admin/users/' . $u['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                <form action="<?= base_url('admin/users/' . $u['id'] . '/toggle-status') ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-warning">
                    <?= (int) $u['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                  </button>
                </form>
                <form action="<?= base_url('admin/users/' . $u['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
