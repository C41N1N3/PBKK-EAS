<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="lh-card p-4 mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
    <div>
      <span class="badge text-bg-primary mb-2"><?= esc($course['code']) ?></span>
      <span class="badge text-bg-light border text-dark ms-1">Kode Gabung: <?= esc($course['enrollment_key']) ?></span>
      <h2 class="h4 fw-bold mb-1"><?= esc($course['title']) ?></h2>
      <p class="small text-body-secondary mb-0"><?= esc((string) $course['description']) ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="<?= base_url('dosen/courses/' . $course['id'] . '/materials/create') ?>" class="btn btn-sm btn-lh-primary">
        <i class="bi bi-upload me-1"></i> Tambah Materi
      </a>
      <a href="<?= base_url('dosen/courses/' . $course['id'] . '/assignments/create') ?>" class="btn btn-sm btn-success">
        <i class="bi bi-clipboard-plus me-1"></i> Buat Tugas
      </a>
      <a href="<?= base_url('dosen/courses/' . $course['id'] . '/gradebook') ?>" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-table me-1"></i> Rekap Nilai
      </a>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="lh-card p-3 mb-4">
      <h3 class="h6 fw-bold mb-3"><i class="bi bi-folder2-open text-primary me-1"></i> Materi Pembelajaran (<?= count($materials) ?>)</h3>
      <?php if ($materials === []): ?>
        <p class="small text-body-secondary mb-0">Belum ada materi yang diunggah.</p>
      <?php else: ?>
        <div class="list-group list-group-flush">
          <?php foreach ($materials as $m): ?>
            <div class="list-group-item px-0 py-3">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <span class="badge text-bg-secondary me-1">Pekan <?= esc((string) $m['week_number']) ?></span>
                  <span class="fw-semibold"><?= esc($m['title']) ?></span>
                  <p class="small text-body-secondary mb-1 mt-1"><?= esc((string) $m['description']) ?></p>
                  <?php if ($m['type'] === 'link'): ?>
                    <a href="<?= esc((string) $m['external_url']) ?>" target="_blank" rel="noopener" class="small"><i class="bi bi-link-45deg"></i> Buka Tautan Eksternal</a>
                  <?php else: ?>
                    <a href="<?= base_url('materials/' . $m['id'] . '/download') ?>" class="small"><i class="bi bi-download"></i> <?= esc((string) $m['original_name']) ?></a>
                  <?php endif; ?>
                </div>
                <div class="text-nowrap">
                  <a href="<?= base_url('dosen/materials/' . $m['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <form action="<?= base_url('dosen/materials/' . $m['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus materi ini?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="lh-card p-3">
      <h3 class="h6 fw-bold mb-3"><i class="bi bi-list-task text-success me-1"></i> Daftar Tugas (<?= count($assignments) ?>)</h3>
      <?php if ($assignments === []): ?>
        <p class="small text-body-secondary mb-0">Belum ada tugas pada kelas ini.</p>
      <?php else: ?>
        <div class="list-group list-group-flush">
          <?php foreach ($assignments as $a): ?>
            <div class="list-group-item px-0 py-3">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <div>
                  <div class="fw-semibold"><?= esc($a['title']) ?></div>
                  <div class="small text-body-secondary">
                    Tenggat: <strong><?= esc($a['due_date']) ?></strong> &bull; Maks: <?= esc((string) $a['max_score']) ?> &bull;
                    Dikumpulkan: <?= esc((string) $a['submission_count']) ?> (<?= esc((string) $a['graded_count']) ?> dinilai)
                  </div>
                </div>
                <div class="d-flex gap-1">
                  <a href="<?= base_url('dosen/assignments/' . $a['id'] . '/submissions') ?>" class="btn btn-sm btn-lh-primary">Nilai Tugas</a>
                  <a href="<?= base_url('dosen/assignments/' . $a['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <form action="<?= base_url('dosen/assignments/' . $a['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus tugas ini?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="lh-card p-3 mb-4">
      <h3 class="h6 fw-bold mb-3"><i class="bi bi-megaphone-fill text-warning me-1"></i> Pengumuman Kelas</h3>
      <form action="<?= base_url('dosen/courses/' . $course['id'] . '/announcements') ?>" method="post" class="mb-3">
        <?= csrf_field() ?>
        <div class="mb-2">
          <input type="text" name="title" class="form-control form-control-sm" placeholder="Judul pengumuman..." required>
        </div>
        <div class="mb-2">
          <textarea name="content" rows="2" class="form-control form-control-sm" placeholder="Isi pengumuman kelas..." required></textarea>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <div class="form-check small">
            <input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="pinAnn">
            <label class="form-check-label" for="pinAnn">Sematkan</label>
          </div>
          <button type="submit" class="btn btn-sm btn-primary">Publikasikan</button>
        </div>
      </form>
      <?php foreach ($announcements as $ann): ?>
        <div class="border-top pt-2 mt-2">
          <div class="fw-semibold small"><?= esc($ann['title']) ?></div>
          <div class="small text-body-secondary"><?= esc($ann['content']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="lh-card p-3">
      <h3 class="h6 fw-bold mb-3"><i class="bi bi-people-fill text-info me-1"></i> Mahasiswa Terdaftar (<?= count($students) ?>)</h3>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead><tr><th>NRP</th><th>Nama</th></tr></thead>
          <tbody>
            <?php foreach ($students as $st): ?>
              <tr>
                <td class="small"><?= esc($st['identifier_code']) ?></td>
                <td class="small fw-semibold"><?= esc($st['name']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
