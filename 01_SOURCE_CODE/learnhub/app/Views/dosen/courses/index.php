<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="mb-3">
  <h2 class="h5 fw-bold mb-0">Kelas yang Diampu</h2>
  <p class="small text-body-secondary mb-0">Pilih kelas untuk mengelola materi pembelajaran, tugas, pengumuman, dan rekap nilai.</p>
</div>

<div class="row g-3">
  <?php foreach ($courses as $c): ?>
    <div class="col-md-6">
      <div class="lh-card p-4 h-100 d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge text-bg-primary"><?= esc($c['code']) ?></span>
            <span class="small text-body-secondary"><?= esc($c['semester']) ?> &bull; <?= esc((string) $c['credits']) ?> SKS</span>
          </div>
          <h3 class="h5 fw-bold mb-2"><?= esc($c['title']) ?></h3>
          <p class="small text-body-secondary mb-3"><?= esc((string) $c['description']) ?></p>
          <div class="small mb-3">
            <strong>Kode Gabung:</strong> <code><?= esc($c['enrollment_key']) ?></code>
          </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
          <span class="small text-body-secondary">
            <?= esc((string) $c['student_count']) ?> mhs &bull; <?= esc((string) $c['material_count']) ?> materi &bull; <?= esc((string) $c['assignment_count']) ?> tugas
          </span>
          <div class="d-flex gap-2">
            <a href="<?= base_url('dosen/courses/' . $c['id']) ?>" class="btn btn-sm btn-lh-primary">Kelola Kelas</a>
            <a href="<?= base_url('dosen/courses/' . $c['id'] . '/gradebook') ?>" class="btn btn-sm btn-outline-primary">Rekap Nilai</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
