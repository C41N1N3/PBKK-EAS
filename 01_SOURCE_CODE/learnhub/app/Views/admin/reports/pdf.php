<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #1e293b; }
    .header { border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 16px; }
    .header h1 { margin: 0; color: #1e1b4b; font-size: 16pt; }
    .meta { font-size: 9pt; color: #475569; margin-top: 4px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th { background: #1e293b; color: #ffffff; padding: 7px 8px; text-align: left; font-size: 9pt; }
    td { border-bottom: 1px solid #cbd5e1; padding: 7px 8px; font-size: 9pt; }
    tr:nth-child(even) td { background: #f8fafc; }
    .num { text-align: right; }
    .footer { margin-top: 18px; font-size: 8.5pt; color: #64748b; }
  </style>
</head>
<body>
  <div class="header">
    <h1>LEARNHUB LMS — Laporan Rekapitulasi Monitoring Kelas &amp; Nilai</h1>
    <div class="meta">PBKK Kelas D (Kelompok 15) &bull; Dicetak pada: <?= esc($generatedAt) ?></div>
  </div>
  <table>
    <thead>
      <tr>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>Semester</th>
        <th>Dosen Pengampu</th>
        <th class="num">Mahasiswa</th>
        <th class="num">Materi</th>
        <th class="num">Tugas</th>
        <th class="num">Pengumpulan</th>
        <th class="num">Rata-Rata</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?= esc($r['code']) ?></strong></td>
          <td><?= esc($r['title']) ?></td>
          <td><?= esc($r['semester']) ?></td>
          <td><?= esc($r['instructor_name']) ?></td>
          <td class="num"><?= esc((string) $r['student_count']) ?></td>
          <td class="num"><?= esc((string) $r['material_count']) ?></td>
          <td class="num"><?= esc((string) $r['assignment_count']) ?></td>
          <td class="num"><?= esc((string) $r['submission_count']) ?></td>
          <td class="num"><strong><?= number_format((float) $r['avg_score'], 2) ?></strong></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="footer">Dokumen ini dihasilkan otomatis oleh sistem LEARNHUB LMS (CodeIgniter 4 + Dompdf).</div>
</body>
</html>
