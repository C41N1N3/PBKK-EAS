<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h2 class="h5 fw-bold mb-0">Monitoring Kelas &amp; Laporan Rekap Akademik</h2>
    <p class="small text-body-secondary mb-0">Ekspor rekap kelas, pengumpulan tugas, dan rata-rata nilai ke PDF, Excel, atau CSV.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= base_url('admin/reports/export/pdf') ?>" class="btn btn-danger btn-sm">
      <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
    </a>
    <a href="<?= base_url('admin/reports/export/excel') ?>" class="btn btn-success btn-sm">
      <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
    </a>
    <a href="<?= base_url('admin/reports/export/csv') ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-filetype-csv me-1"></i> Export CSV
    </a>
  </div>
</div>

<div class="lh-card p-3 mb-4">
  <h3 class="h6 fw-bold mb-3">Rekapitulasi Seluruh Mata Kuliah</h3>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Mata Kuliah</th>
          <th>Dosen Pengampu</th>
          <th class="text-center">Mahasiswa</th>
          <th class="text-center">Materi</th>
          <th class="text-center">Tugas</th>
          <th class="text-center">Pengumpulan</th>
          <th class="text-end">Rata-Rata Nilai</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reportRows as $row): ?>
          <tr>
            <td class="fw-semibold"><?= esc($row['code']) ?></td>
            <td><?= esc($row['title']) ?></td>
            <td class="small"><?= esc($row['instructor_name']) ?></td>
            <td class="text-center"><?= esc((string) $row['student_count']) ?></td>
            <td class="text-center"><?= esc((string) $row['material_count']) ?></td>
            <td class="text-center"><?= esc((string) $row['assignment_count']) ?></td>
            <td class="text-center"><?= esc((string) $row['submission_count']) ?></td>
            <td class="text-end fw-bold"><?= number_format((float) $row['avg_score'], 2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="lh-card p-3">
  <h3 class="h6 fw-bold mb-3">Log Aktivitas Audit (25 Terbaru)</h3>
  <div class="table-responsive">
    <table class="table table-sm table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Pengguna</th>
          <th>Aksi</th>
          <th>Keterangan</th>
          <th>IP</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td class="small text-nowrap"><?= esc($log['created_at']) ?></td>
            <td class="small fw-semibold"><?= esc($log['user_name'] ?? 'Sistem') ?></td>
            <td><span class="badge text-bg-secondary"><?= esc($log['action']) ?></span></td>
            <td class="small"><?= esc($log['description']) ?></td>
            <td class="small text-body-secondary"><?= esc($log['ip_address'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
