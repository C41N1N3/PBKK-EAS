<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="lh-card p-3 mb-4">
  <form action="<?= base_url('mahasiswa/courses/join-code') ?>" method="post" class="row g-2 align-items-center">
    <?= csrf_field() ?>
    <div class="col-md-5">
      <label for="enrollment_key" class="form-label small fw-bold mb-1">Gabung Kelas Menggunakan Kode Kelas</label>
      <input type="text" id="enrollment_key" name="enrollment_key" class="form-control form-control-sm" placeholder="Contoh: RPL2026C" required>
    </div>
    <div class="col-md-3 align-self-end">
      <button type="submit" class="btn btn-lh-primary btn-sm w-100">
        <i class="bi bi-key-fill me-1"></i> Gabung dengan Kode
      </button>
    </div>
  </form>
</div>

<h2 class="h5 fw-bold mb-3">Katalog Mata Kuliah Tersedia</h2>
<div class="row g-3">
  <?php foreach ($courses as $c): ?>
    <?php $isEnrolled = in_array((int) $c['id'], $enrolledIds, true); ?>
    <div class="col-md-6">
      <div class="lh-card p-4 h-100 d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge text-bg-primary"><?= esc($c['code']) ?></span>
            <?php if ($isEnrolled): ?>
              <span class="badge text-bg-success">Terdaftar</span>
            <?php endif; ?>
          </div>
          <h3 class="h5 fw-bold mb-1"><?= esc($c['title']) ?></h3>
          <div class="small text-body-secondary mb-2"><i class="bi bi-person-badge me-1"></i><?= esc($c['instructor_name']) ?> &bull; <?= esc((string) $c['credits']) ?> SKS</div>
          <p class="small text-body-secondary mb-3"><?= esc((string) $c['description']) ?></p>
        </div>
        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
          <span class="small text-body-secondary"><?= esc((string) $c['material_count']) ?> materi &bull; <?= esc((string) $c['assignment_count']) ?> tugas</span>
          <?php if ($isEnrolled): ?>
            <a href="<?= base_url('mahasiswa/courses/' . $c['id']) ?>" class="btn btn-sm btn-lh-primary">Masuk Kelas</a>
          <?php else: ?>
            <form action="<?= base_url('mahasiswa/courses/' . $c['id'] . '/enroll') ?>" method="post">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm btn-outline-primary">Gabung Kelas</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
