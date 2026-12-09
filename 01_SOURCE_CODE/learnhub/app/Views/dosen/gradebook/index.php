<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h2 class="h5 fw-bold mb-0">Rekap Nilai Kelas — <?= esc($course['code']) ?></h2>
    <p class="small text-body-secondary mb-0"><?= esc($course['title']) ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('dosen/courses/' . $course['id'] . '/gradebook/csv') ?>" class="btn btn-success btn-sm">
      <i class="bi bi-filetype-csv me-1"></i> Export CSV
    </a>
    <a href="<?= base_url('dosen/courses/' . $course['id']) ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
  </div>
</div>

<div class="lh-card p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>NRP</th>
          <th>Nama Mahasiswa</th>
          <?php foreach ($assignments as $a): ?>
            <th class="text-center"><?= esc(mb_strimwidth($a['title'], 0, 26, '...')) ?></th>
          <?php endforeach; ?>
          <th class="text-end">Rata-Rata</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $st): ?>
          <?php $scores = []; ?>
          <tr>
            <td class="small"><?= esc($st['identifier_code']) ?></td>
            <td class="fw-semibold"><?= esc($st['name']) ?></td>
            <?php foreach ($assignments as $a): ?>
              <?php $cell = $scoreMap[(int) $st['id']][(int) $a['id']] ?? null; ?>
              <td class="text-center">
                <?php if ($cell && $cell['score'] !== null): ?>
                  <?php $scores[] = $cell['score']; ?>
                  <span class="fw-semibold"><?= number_format($cell['score'], 1) ?></span>
                  <?php if ($cell['is_late'] === 1): ?>
                    <span class="badge text-bg-danger ms-1">L</span>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="text-body-secondary">—</span>
                <?php endif; ?>
              </td>
            <?php endforeach; ?>
            <td class="text-end fw-bold">
              <?= $scores !== [] ? number_format(array_sum($scores) / count($scores), 2) : '0.00' ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
