<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="small text-body-secondary">Total Pengguna</div>
          <div class="h3 fw-bold mb-0"><?= esc((string) $kpis['total_users']) ?></div>
          <div class="small text-success"><?= esc((string) $kpis['active_users']) ?> akun aktif</div>
        </div>
        <div class="lh-kpi-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill"></i></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="small text-body-secondary">Mata Kuliah</div>
          <div class="h3 fw-bold mb-0"><?= esc((string) $kpis['total_courses']) ?></div>
          <div class="small text-primary"><?= esc((string) $kpis['active_courses']) ?> kelas aktif</div>
        </div>
        <div class="lh-kpi-icon bg-info bg-opacity-10 text-info"><i class="bi bi-journal-bookmark-fill"></i></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="small text-body-secondary">Pengumpulan Tugas</div>
          <div class="h3 fw-bold mb-0"><?= esc((string) $kpis['total_submissions']) ?></div>
          <div class="small text-body-secondary">dari <?= esc((string) $kpis['total_assignments']) ?> tugas</div>
        </div>
        <div class="lh-kpi-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-file-earmark-check-fill"></i></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="lh-kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="small text-body-secondary">Rata-Rata Nilai</div>
          <div class="h3 fw-bold mb-0"><?= number_format((float) $kpis['avg_score'], 1) ?></div>
          <div class="small text-success">Skala 0–100</div>
        </div>
        <div class="lh-kpi-icon bg-success bg-opacity-10 text-success"><i class="bi bi-award-fill"></i></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-7">
    <div class="lh-card p-3 h-100">
      <h2 class="h6 fw-bold mb-3">Statistik Peserta &amp; Pengumpulan per Mata Kuliah</h2>
      <div style="height: 260px;"><canvas id="courseBarChart"></canvas></div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="lh-card p-3 h-100">
      <h2 class="h6 fw-bold mb-3">Distribusi Pengguna Berdasarkan Peran</h2>
      <div style="height: 260px;"><canvas id="roleDoughnutChart"></canvas></div>
    </div>
  </div>
</div>

<div class="lh-card p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h6 fw-bold mb-0">Aktivitas Sistem Terbaru</h2>
    <a href="<?= base_url('admin/reports') ?>" class="btn btn-sm btn-outline-primary">Lihat Laporan Lengkap</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Pengguna</th>
          <th>Aksi</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentLogs as $log): ?>
          <tr>
            <td class="small text-nowrap"><?= esc($log['created_at']) ?></td>
            <td class="fw-semibold"><?= esc($log['user_name'] ?? 'Sistem') ?></td>
            <td><span class="badge text-bg-secondary"><?= esc($log['action']) ?></span></td>
            <td class="small"><?= esc($log['description']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/chartjs/chart.umd.min.js') ?>"></script>
<script>
(function () {
  if (typeof Chart === 'undefined') return;
  const courseData = <?= json_encode($courseStats) ?>;
  const roleData = <?= json_encode($roleDistribution) ?>;

  const barCtx = document.getElementById('courseBarChart');
  if (barCtx) {
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: courseData.map(c => c.code),
        datasets: [
          { label: 'Mahasiswa Terdaftar', data: courseData.map(c => Number(c.students)), backgroundColor: '#4f46e5', borderRadius: 6 },
          { label: 'Tugas Dikumpulkan', data: courseData.map(c => Number(c.submissions)), backgroundColor: '#0ea5e9', borderRadius: 6 }
        ]
      },
      options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
  }

  const doughnutCtx = document.getElementById('roleDoughnutChart');
  if (doughnutCtx) {
    new Chart(doughnutCtx, {
      type: 'doughnut',
      data: {
        labels: roleData.map(r => r.label),
        datasets: [{ data: roleData.map(r => Number(r.total)), backgroundColor: ['#4f46e5', '#0f766e', '#d97706'] }]
      },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
  }
})();
</script>
<?= $this->endSection() ?>
