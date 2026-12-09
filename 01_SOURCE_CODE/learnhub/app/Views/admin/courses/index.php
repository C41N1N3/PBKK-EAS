<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h2 class="h5 fw-bold mb-0">Manajemen Mata Kuliah &amp; Kelas</h2>
    <p class="small text-body-secondary mb-0">Atur daftar mata kuliah, dosen pengampu, dan kode pendaftaran kelas.</p>
  </div>
  <a href="<?= base_url('admin/courses/create') ?>" class="btn btn-lh-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i> Tambah Mata Kuliah
  </a>
</div>

<div class="lh-card p-3 mb-3">
  <form method="get" action="<?= base_url('admin/courses') ?>" class="row g-2">
    <div class="col-md-6">
      <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($search) ?>" placeholder="Cari kode, nama mata kuliah, atau dosen...">
    </div>
    <div class="col-md-6 d-flex gap-2">
      <button type="submit" class="btn btn-primary btn-sm">Cari</button>
      <a href="<?= base_url('admin/courses') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
    </div>
  </form>
</div>

<div class="lh-card p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Kode &amp; Mata Kuliah</th>
          <th>Dosen Pengampu</th>
          <th>Kode Gabung</th>
          <th>Statistik</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td>
              <div class="fw-semibold"><?= esc($c['code']) ?> — <?= esc($c['title']) ?></div>
              <div class="small text-body-secondary"><?= esc($c['semester']) ?> &bull; <?= esc((string) $c['credits']) ?> SKS</div>
            </td>
            <td class="small"><?= esc($c['instructor_name']) ?></td>
            <td><code><?= esc($c['enrollment_key']) ?></code></td>
            <td class="small text-nowrap">
              <?= esc((string) $c['student_count']) ?> mhs &bull;
              <?= esc((string) $c['material_count']) ?> materi &bull;
              <?= esc((string) $c['assignment_count']) ?> tugas
            </td>
            <td>
              <span class="badge <?= $c['status'] === 'active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                <?= $c['status'] === 'active' ? 'Aktif' : 'Arsip' ?>
              </span>
            </td>
            <td class="text-end text-nowrap">
              <a href="<?= base_url('admin/courses/' . $c['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <form action="<?= base_url('admin/courses/' . $c['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus mata kuliah ini beserta seluruh materi dan tugasnya?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
