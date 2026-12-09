<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h2 class="h5 fw-bold mb-0">Transkrip Nilai &amp; Feedback Dosen</h2>
    <p class="small text-body-secondary mb-0">Riwayat pengumpulan tugas, ketepatan waktu, nilai akhir, dan evaluasi dosen.</p>
  </div>
  <div class="lh-card px-3 py-2">
    <span class="small text-body-secondary">Rata-Rata Nilai:</span>
    <span class="h5 fw-bold text-success ms-1 mb-0"><?= number_format((float) $avg, 2) ?></span>
  </div>
</div>

<div class="lh-card p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Mata Kuliah</th>
          <th>Tugas</th>
          <th>Ketepatan</th>
          <th>Nilai</th>
          <th>Feedback Dosen</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows === []): ?>
          <tr><td colspan="5" class="text-center text-body-secondary py-4">Belum ada tugas yang dikumpulkan.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="small fw-semibold"><?= esc($r['course_code']) ?></td>
              <td>
                <div class="fw-semibold small"><?= esc($r['assignment_title']) ?></div>
                <div class="small text-body-secondary">Dikumpulkan: <?= esc($r['submitted_at']) ?></div>
              </td>
              <td>
                <span class="badge <?= (int) $r['is_late'] === 1 ? 'text-bg-danger' : 'text-bg-success' ?>">
                  <?= (int) $r['is_late'] === 1 ? 'Terlambat' : 'Tepat Waktu' ?>
                </span>
              </td>
              <td class="fw-bold">
                <?php if ($r['score'] !== null): ?>
                  <span class="text-success"><?= number_format((float) $r['score'], 2) ?></span>
                <?php else: ?>
                  <span class="badge text-bg-warning text-dark">Menunggu</span>
                <?php endif; ?>
              </td>
              <td class="small"><?= esc((string) ($r['feedback'] ?: '—')) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
