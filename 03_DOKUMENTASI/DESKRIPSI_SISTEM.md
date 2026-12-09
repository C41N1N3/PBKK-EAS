# Deskripsi Sistem — LEARNHUB (Learning Management System)

## 1. Gambaran Umum
**LEARNHUB** adalah aplikasi web Learning Management System (LMS) yang dibangun menggunakan kerangka kerja **CodeIgniter 4 (PHP 8.2)**, **MySQL 8 / MariaDB**, dan **Bootstrap 5** sebagai Final Project Evaluasi Akhir Semester (EAS) mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas D — Kelompok 15**.

Aplikasi ini dirancang untuk memfasilitasi pengelolaan perkuliahan digital secara terstruktur meliputi manajemen akun & peran (RBAC), pengelolaan mata kuliah, distribusi materi pembelajaran yang aman, penugasan bertenggat dengan deteksi keterlambatan otomatis, penilaian disertai umpan balik dosen, serta pelaporan akademik dalam format PDF, Excel, dan CSV.

## 2. Identitas Tim Pengembang
- **Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) — Kelas D
- **Dosen Pengampu:** Fajar Baskoro, S.Kom., M.T.
- **Kelompok 15:**
  1. Nabilah Bunga Sulistia (5025241073)
  2. Callista Fidelya Roba Gultom (5025241086)
  3. Muhammad Akhdan Alwaafy (5025241223)

## 3. Analisis Kebutuhan Fungsional

| Peran | Kode | Kebutuhan Fungsional |
|---|---|---|
| **Publik / Umum** | F-01 | Menampilkan halaman beranda, statistik ringkas, dan katalog mata kuliah aktif. |
| **Publik / Umum** | F-02 | Autentikasi masuk (login) dengan verifikasi `bcrypt` dan validasi status akun aktif. |
| **Publik / Umum** | F-03 | Registrasi mandiri akun Mahasiswa baru dengan validasi server-side dan proteksi CSRF. |
| **Administrator** | F-04 | Dashboard KPI dan visualisasi grafik Chart.js (peserta/pengumpulan per kelas & distribusi peran). |
| **Administrator** | F-05 | CRUD pengguna (Admin/Dosen/Mahasiswa), filter peran, pencarian, serta aktivasi/nonaktivasi akun. |
| **Administrator** | F-06 | CRUD mata kuliah/kelas, pengaturan kode gabung (`enrollment_key`), dan penugasan dosen pengampu. |
| **Administrator** | F-07 | Monitoring seluruh kelas, audit log aktivitas, serta ekspor laporan rekap ke PDF, Excel (`.xls`), dan CSV. |
| **Dosen** | F-08 | Dashboard kelas yang diampu dan daftar pengumpulan tugas yang menunggu penilaian. |
| **Dosen** | F-09 | CRUD & unggah materi (PDF/DOCX/PPTX/TXT/ZIP maks 10 MB atau tautan eksternal) dan pengumuman kelas. |
| **Dosen** | F-10 | CRUD tugas lengkap dengan tenggat waktu (`due_date`), nilai maksimal, dan kebijakan pengumpulan terlambat. |
| **Dosen** | F-11 | Evaluasi pengumpulan tugas mahasiswa, input nilai 0–100 + feedback, serta rekap nilai kelas (gradebook + CSV). |
| **Mahasiswa** | F-12 | Dashboard kelas aktif, ringkasan tenggat tugas, pengumuman terbaru, dan rata-rata nilai. |
| **Mahasiswa** | F-13 | Bergabung ke kelas melalui kode kelas (`enrollment_key`) maupun katalog mata kuliah. |
| **Mahasiswa** | F-14 | Mengakses dan mengunduh materi pembelajaran secara aman dari penyimpanan di luar `public/`. |
| **Mahasiswa** | F-15 | Mengumpulkan tugas (berkas/catatan jawaban) dengan deteksi otomatis Tepat Waktu vs Terlambat. |
| **Mahasiswa** | F-16 | Memantau transkrip nilai akhir dan feedback dosen untuk seluruh tugas yang dikumpulkan. |

## 4. Analisis Kebutuhan Non-Fungsional & Keamanan
1. **Proteksi CSRF Global:** Filter `csrf` aktif secara global pada seluruh permintaan `POST` menggunakan proteksi berbasis sesi (`security.csrfProtection = 'session'`).
2. **Enkripsi Kata Sandi:** Seluruh kata sandi di-hash menggunakan `password_hash($password, PASSWORD_BCRYPT)` dan diverifikasi dengan `password_verify()`.
3. **Otorisasi RBAC & HTTP 403:** `AuthFilter` memverifikasi sesi serta status aktif pengguna di database, sedangkan `RoleFilter` mengembalikan respons `HTTP 403 Forbidden` saat pengguna mengakses rute lintas peran.
4. **Penyimpanan Unggahan Aman:** Seluruh berkas materi dan tugas disimpan di `writable/uploads/materials/` dan `writable/uploads/submissions/` (di luar web root `public/`) dengan nama acak (`getRandomName()`), validasi ekstensi/ukuran, serta hanya dapat diunduh melalui `DownloadController` setelah lolos cek otorisasi peran dan keanggotaan kelas.
5. **Antarmuka Responsif & Aksesibel:** Mendukung viewport Desktop dan Mobile (Bootstrap 5.3), mode terang/gelap (Light/Dark Mode tersimpan di `localStorage`), kontras warna WCAG AA, serta seluruh aset CSS/JS/ikon/Chart.js tersedia lokal di `public/assets/vendor/`.

## 5. Arsitektur MVC CodeIgniter 4
- **Routing & Filters (`app/Config/Routes.php`, `app/Config/Filters.php`, `app/Filters/`):** Mengelompokkan endpoint ke grup `/admin`, `/dosen`, dan `/mahasiswa` yang dilindungi filter `auth` dan `role:<peran>`.
- **Controllers (`app/Controllers/`):** `Home`, `AuthController`, `ProfileController`, `AdminController`, `DosenController`, `MahasiswaController`, dan `DownloadController`.
- **Models (`app/Models/`):** `UserModel`, `CourseModel`, `EnrollmentModel`, `MaterialModel`, `AssignmentModel`, `SubmissionModel`, `GradeModel`, `AnnouncementModel`.
- **Libraries (`app/Libraries/`):** `ActivityLogger`, `SpreadsheetExport` (Excel XML & CSV), dan `PdfExport` (Dompdf).
- **Database (`app/Database/`):** Skema ternormalisasi 10 tabel relasional (`roles`, `users`, `courses`, `course_enrollments`, `materials`, `assignments`, `submissions`, `grades`, `announcements`, `activity_logs`) dengan Foreign Key constraints dan `LearnHubSeeder` yang idempoten.
