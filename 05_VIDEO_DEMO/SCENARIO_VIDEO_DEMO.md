# Naskah Skenario Video Demo — LEARNHUB LMS

- **Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) — Kelas D
- **Dosen Pengampu:** Fajar Baskoro, S.Kom., M.T.
- **Kelompok 15:**
  1. **Nabilah Bunga Sulistia (5025241073)** — Segmen Pembukaan, Arsitektur & Portal Administrator
  2. **Callista Fidelya Roba Gultom (5025241086)** — Segmen Portal Dosen Pengampu & Pengelolaan Kelas
  3. **Muhammad Akhdan Alwaafy (5025241223)** — Segmen Portal Mahasiswa, Keamanan RBAC/CSRF & Pengujian PHPUnit
- **Target Durasi:** 8 menit (rentang wajib 5–10 menit)

---

## Pembagian Skenario & Linimasa Demo

### Segmen 1 — Pembukaan, Arsitektur & Portal Admin (00:00 – 02:45)
**Presenter:** Nabilah Bunga Sulistia (5025241073)

| Waktu | Halaman / Aksi di Layar | Poin Narasi |
|---|---|---|
| 00:00 – 00:35 | Landing Page (`/`) & Toggle Light/Dark Mode | Memperkenalkan Kelompok 15, tema proyek **LEARNHUB LMS**, stack CodeIgniter 4 + MySQL 8 + Bootstrap 5, serta mendemonstrasikan toggle Light/Dark Mode dan desain responsif. |
| 00:35 – 01:05 | Halaman Login (`/login`) | Menunjukkan fitur quick-fill akun demo, masuk sebagai **Admin** (`admin@learnhub.ac.id`), dan menjelaskan autentikasi `bcrypt` + proteksi CSRF aktif di seluruh form POST. |
| 01:05 – 01:45 | Dashboard Admin (`/admin/dashboard`) | Memaparkan 4 kartu KPI real-time, grafik Chart.js (peserta vs pengumpulan per kelas & distribusi peran), serta tabel aktivitas audit terbaru. |
| 01:45 – 02:15 | Manajemen Pengguna (`/admin/users`) & Mata Kuliah (`/admin/courses`) | Mendemonstrasikan pencarian/filter peran, tombol aktivasi akun nonaktif (`Siti Rahmawati`), serta CRUD mata kuliah dan penugasan dosen pengampu. |
| 02:15 – 02:45 | Monitoring & Laporan (`/admin/reports`) | Menunjukkan tabel rekap seluruh kelas, lalu mengklik **Export PDF**, **Export Excel**, dan **Export CSV** serta membuka hasil unduhan laporan. |

### Segmen 2 — Portal Dosen Pengampu (02:45 – 05:20)
**Presenter:** Callista Fidelya Roba Gultom (5025241086)

| Waktu | Halaman / Aksi di Layar | Poin Narasi |
|---|---|---|
| 02:45 – 03:15 | Login Dosen & Dashboard (`/dosen/dashboard`) | Masuk sebagai **Fajar Baskoro, S.Kom., M.T.** (`fajar.baskoro@learnhub.ac.id`), menampilkan ringkasan kelas yang diampu serta daftar pengumpulan tugas yang menunggu penilaian. |
| 03:15 – 04:00 | Detail Kelas PBKK (`/dosen/courses/1`) & Tambah Materi | Membuka kelas `EF234501-D`, memublikasikan pengumuman kelas baru, lalu mengunggah materi PDF/tautan sambil menjelaskan penyimpanan aman di `writable/uploads/materials/` di luar `public/`. |
| 04:00 – 04:35 | Buat / Edit Tugas (`/dosen/courses/1/assignments/create`) | Mendemonstrasikan pembuatan tugas baru dengan tenggat waktu (`due_date`), nilai maksimal 100, dan opsi deteksi keterlambatan. |
| 04:35 – 05:20 | Penilaian Tugas (`/dosen/assignments/1/submissions`) & Gradebook (`/dosen/courses/1/gradebook`) | Membuka daftar pengumpulan mahasiswa, membedakan badge **Tepat Waktu** vs **Terlambat**, memberikan nilai + feedback pada pengumpulan `Budi Santoso`, lalu menampilkan Rekap Nilai Kelas dan ekspor CSV. |

### Segmen 3 — Portal Mahasiswa, Keamanan & Pengujian PHPUnit (05:20 – 08:00)
**Presenter:** Muhammad Akhdan Alwaafy (5025241223)

| Waktu | Halaman / Aksi di Layar | Poin Narasi |
|---|---|---|
| 05:20 – 05:55 | Login Mahasiswa & Dashboard (`/mahasiswa/dashboard`) | Masuk sebagai **Nabilah Bunga Sulistia** (`nabilah@learnhub.ac.id`), menampilkan kelas aktif, tenggat tugas, pengumuman, dan rata-rata nilai. |
| 05:55 – 06:25 | Katalog & Gabung Kelas (`/mahasiswa/courses`) | Mendemonstrasikan bergabung ke kelas `Rekayasa Perangkat Lunak` menggunakan kode gabung `RPL2026C`, lalu masuk ke detail kelas PBKK untuk mengunduh materi melalui endpoint aman `/materials/1/download`. |
| 06:25 – 07:05 | Pengumpulan Tugas (`/mahasiswa/assignments/2`) & Transkrip Nilai (`/mahasiswa/grades`) | Mengumpulkan tugas dengan catatan jawaban dan lampiran berkas, menunjukkan deteksi otomatis **Tepat Waktu**, lalu membuka halaman **Nilai & Feedback** untuk melihat nilai 95.00 dan komentar dosen. |
| 07:05 – 07:45 | Uji Keamanan RBAC 403 & Terminal PHPUnit | Mencoba mengakses `/admin/dashboard` saat login sebagai Mahasiswa untuk membuktikan blokir **HTTP 403 Akses Ditolak**, lalu menjalankan `./vendor/bin/phpunit --no-coverage --testdox` di terminal hingga tampil **OK (10 tests, 59 assertions)**. |
| 07:45 – 08:00 | Penutup | Merangkum pencapaian proyek LEARNHUB LMS dan menutup presentasi demo Kelompok 15. |
