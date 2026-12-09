# LEARNHUB — Learning Management System (LMS)

Final Project Evaluasi Akhir Semester (EAS) Mata Kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) — Kelas D**.

- **Dosen Pengampu:** Fajar Baskoro, S.Kom., M.T.
- **Kelompok 15:**
  1. Nabilah Bunga Sulistia (5025241073)
  2. Callista Fidelya Roba Gultom (5025241086)
  3. Muhammad Akhdan Alwaafy (5025241223)

---

## Ringkasan Fitur Utama

- **Stack Teknologi:** CodeIgniter 4.7 (PHP 8.2/8.3), MySQL 8 / MariaDB, HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, Chart.js 4, Dompdf 3.1.
- **Database Ternormalisasi (10 Tabel Relasional):** `roles`, `users`, `courses`, `course_enrollments`, `materials`, `assignments`, `submissions`, `grades`, `announcements`, dan `activity_logs` lengkap dengan Foreign Key, Migrations, dan Seeder idempoten.
- **Role-Based Access Control (RBAC):**
  - **Administrator:** Dashboard KPI & grafik Chart.js, CRUD pengguna & aktivasi akun, CRUD mata kuliah & penugasan dosen, monitoring seluruh kelas, log aktivitas, serta ekspor laporan **PDF, Excel (`.xls`), dan CSV**.
  - **Dosen Pengampu:** Dashboard kelas yang diampu, CRUD & upload materi aman (PDF/DOCX/PPTX/TXT/ZIP atau tautan), CRUD tugas dengan deadline, pengumuman kelas, penilaian 0–100 + feedback, serta rekap nilai kelas (gradebook + CSV).
  - **Mahasiswa:** Dashboard kelas aktif & tenggat tugas, gabung kelas via kode kelas (`enrollment_key`) atau katalog, akses & unduh materi aman, pengumpulan tugas dengan deteksi otomatis **Tepat Waktu vs Terlambat**, serta transkrip nilai & feedback dosen.
- **Keamanan & Aksesibilitas:** Proteksi CSRF global di seluruh form `POST`, password hashing `bcrypt`, validasi server-side menyeluruh, proteksi lintas peran **HTTP 403**, penyimpanan berkas unggahan di luar `public/` (`writable/uploads/`), serta antarmuka responsif Desktop & Mobile dengan **Light/Dark Mode** (WCAG AA).

---

## Akun Demo (Hasil Seeder)

| Peran | Nama | Email | Kata Sandi |
|---|---|---|---|
| **Administrator** | Administrator LearnHub | `admin@learnhub.ac.id` | `Admin123!` |
| **Dosen** | Fajar Baskoro, S.Kom., M.T. | `fajar.baskoro@learnhub.ac.id` | `Dosen123!` |
| **Dosen** | Dr. Ratna Wijaya, S.Kom., M.Sc. | `ratna.wijaya@learnhub.ac.id` | `Dosen123!` |
| **Mahasiswa** | Nabilah Bunga Sulistia (5025241073) | `nabilah@learnhub.ac.id` | `Mahasiswa123!` |
| **Mahasiswa** | Callista Fidelya Roba Gultom (5025241086) | `callista@learnhub.ac.id` | `Mahasiswa123!` |
| **Mahasiswa** | Muhammad Akhdan Alwaafy (5025241223) | `akhdan@learnhub.ac.id` | `Mahasiswa123!` |

> Kode gabung kelas demo: `PBKK2026D`, `PWEB2026A`, `SBDL2026B`, `RPL2026C`.

---

## Struktur Repositori

```text
PBKK-EAS/
├── 01_SOURCE_CODE/
│   └── learnhub/                 # Source code lengkap CodeIgniter 4 + PHPUnit tests
├── 02_DATABASE/
│   ├── database.sql              # Dump SQL lengkap hasil migrasi & seeder
│   ├── ERD.png                   # Entity Relationship Diagram 10 tabel
│   └── ERD.mmd                   # Sumber diagram ERD (Mermaid)
├── 03_DOKUMENTASI/
│   ├── DESKRIPSI_SISTEM.md       # Analisis kebutuhan, arsitektur, dan keamanan
│   ├── UseCase.png               # Use Case Diagram (+ UseCase.mmd)
│   ├── ActivityDiagram.png       # Activity Diagram alur utama (+ ActivityDiagram.mmd)
│   └── Screenshot/               # 18 screenshot nyata seluruh peran, Dark Mode & Mobile
├── 04_LAPORAN/
│   └── Laporan_Final_Project.pdf # Laporan lengkap BAB I–VI
├── 05_VIDEO_DEMO/
│   └── SCENARIO_VIDEO_DEMO.md    # Naskah skenario demo 8 menit untuk 3 anggota tim
├── .gitignore
└── README.md
```

---

## Panduan Instalasi & Menjalankan Aplikasi

1. **Masuk ke direktori aplikasi dan pasang dependensi Composer:**
   ```bash
   cd 01_SOURCE_CODE/learnhub
   composer install
   ```
2. **Konfigurasi environment:**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan kredensial MySQL (`database.default.*` dan `database.tests.*`) di `.env`.
3. **Buat database MySQL (`learnhub` dan `learnhub_test`), lalu jalankan migrasi & seeder:**
   ```bash
   php spark migrate --all
   php spark db:seed LearnHubSeeder
   ```
   *(Atau impor langsung `02_DATABASE/database.sql` ke database `learnhub`.)*
4. **Jalankan server pengembangan:**
   ```bash
   php spark serve
   ```
   Buka browser ke `http://localhost:8080`.
5. **Jalankan pengujian otomatis PHPUnit:**
   ```bash
   ./vendor/bin/phpunit --no-coverage --testdox
   ```
   Hasil verifikasi terakhir: **OK (10 tests, 59 assertions, 0 failures, 0 errors)**.
