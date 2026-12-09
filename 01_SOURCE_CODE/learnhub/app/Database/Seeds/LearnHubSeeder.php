<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LearnHubSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Roles (idempotent)
        $rolesData = [
            ['name' => 'admin', 'label' => 'Administrator', 'description' => 'Pengelola penuh sistem akademik, pengguna, kelas, dan laporan.'],
            ['name' => 'dosen', 'label' => 'Dosen', 'description' => 'Pengampu mata kuliah, pengelola materi, tugas, dan penilaian.'],
            ['name' => 'mahasiswa', 'label' => 'Mahasiswa', 'description' => 'Peserta didik yang mengakses materi, mengumpulkan tugas, dan memantau nilai.'],
        ];

        $roleIds = [];
        foreach ($rolesData as $r) {
            $existing = $this->db->table('roles')->where('name', $r['name'])->get()->getRowArray();
            if ($existing) {
                $roleIds[$r['name']] = (int) $existing['id'];
            } else {
                $this->db->table('roles')->insert([
                    'name'        => $r['name'],
                    'label'       => $r['label'],
                    'description' => $r['description'],
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $roleIds[$r['name']] = (int) $this->db->insertID();
            }
        }

        // 2. Users (idempotent by email)
        $usersData = [
            [
                'role'            => 'admin',
                'name'            => 'Administrator LearnHub',
                'email'           => 'admin@learnhub.ac.id',
                'identifier_code' => 'ADM-0001',
                'password'        => 'Admin123!',
                'bio'             => 'Pengelola infrastruktur LMS Departemen Teknik Informatika.',
                'is_active'       => 1,
            ],
            [
                'role'            => 'dosen',
                'name'            => 'Fajar Baskoro, S.Kom., M.T.',
                'email'           => 'fajar.baskoro@learnhub.ac.id',
                'identifier_code' => '198504122010121001',
                'password'        => 'Dosen123!',
                'bio'             => 'Dosen pengampu Pemrograman Berbasis Kerangka Kerja & Rekayasa Web.',
                'is_active'       => 1,
            ],
            [
                'role'            => 'dosen',
                'name'            => 'Dr. Ratna Wijaya, S.Kom., M.Sc.',
                'email'           => 'ratna.wijaya@learnhub.ac.id',
                'identifier_code' => '198207182008012002',
                'password'        => 'Dosen123!',
                'bio'             => 'Dosen pengampu Basis Data Lanjut dan Arsitektur Perangkat Lunak.',
                'is_active'       => 1,
            ],
            [
                'role'            => 'mahasiswa',
                'name'            => 'Nabilah Bunga Sulistia',
                'email'           => 'nabilah@learnhub.ac.id',
                'identifier_code' => '5025241073',
                'password'        => 'Mahasiswa123!',
                'bio'             => 'Mahasiswa Teknik Informatika — Kelompok 15 PBKK Kelas D.',
                'is_active'       => 1,
            ],
            [
                'role'            => 'mahasiswa',
                'name'            => 'Callista Fidelya Roba Gultom',
                'email'           => 'callista@learnhub.ac.id',
                'identifier_code' => '5025241086',
                'password'        => 'Mahasiswa123!',
                'bio'             => 'Mahasiswa Teknik Informatika — Kelompok 15 PBKK Kelas D.',
                'is_active'       => 1,
            ],
            [
                'role'            => 'mahasiswa',
                'name'            => 'Muhammad Akhdan Alwaafy',
                'email'           => 'akhdan@learnhub.ac.id',
                'identifier_code' => '5025241223',
                'password'        => 'Mahasiswa123!',
                'bio'             => 'Mahasiswa Teknik Informatika — Kelompok 15 PBKK Kelas D.',
                'is_active'       => 1,
            ],
            [
                'role'            => 'mahasiswa',
                'name'            => 'Budi Santoso',
                'email'           => 'budi.santoso@learnhub.ac.id',
                'identifier_code' => '5025241104',
                'password'        => 'Mahasiswa123!',
                'bio'             => 'Mahasiswa Teknik Informatika angkatan 2024.',
                'is_active'       => 1,
            ],
            [
                'role'            => 'mahasiswa',
                'name'            => 'Siti Rahmawati',
                'email'           => 'siti.rahmawati@learnhub.ac.id',
                'identifier_code' => '5025241199',
                'password'        => 'Mahasiswa123!',
                'bio'             => 'Akun menunggu verifikasi aktivasi semester.',
                'is_active'       => 0,
            ],
        ];

        $userIds = [];
        foreach ($usersData as $u) {
            $existing = $this->db->table('users')->where('email', $u['email'])->get()->getRowArray();
            if ($existing) {
                $userIds[$u['email']] = (int) $existing['id'];
            } else {
                $this->db->table('users')->insert([
                    'role_id'         => $roleIds[$u['role']],
                    'name'            => $u['name'],
                    'email'           => $u['email'],
                    'identifier_code' => $u['identifier_code'],
                    'password_hash'   => password_hash($u['password'], PASSWORD_BCRYPT),
                    'bio'             => $u['bio'],
                    'is_active'       => $u['is_active'],
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]);
                $userIds[$u['email']] = (int) $this->db->insertID();
            }
        }

        // 3. Courses (idempotent by code)
        $coursesData = [
            [
                'code'           => 'EF234501-D',
                'title'          => 'Pemrograman Berbasis Kerangka Kerja (PBKK)',
                'description'    => 'Pengembangan aplikasi web modern berbasis MVC menggunakan CodeIgniter 4, autentikasi, RBAC, keamanan CSRF, migrasi database, pengujian otomatis, dan deployment.',
                'semester'       => 'Gasal 2026/2027',
                'credits'        => 3,
                'enrollment_key' => 'PBKK2026D',
                'instructor'     => 'fajar.baskoro@learnhub.ac.id',
                'status'         => 'active',
            ],
            [
                'code'           => 'EF234302-A',
                'title'          => 'Pemrograman Web Lanjut',
                'description'    => 'Arsitektur REST API, frontend responsif Bootstrap 5, optimasi performa web, dan integrasi layanan eksternal.',
                'semester'       => 'Gasal 2026/2027',
                'credits'        => 3,
                'enrollment_key' => 'PWEB2026A',
                'instructor'     => 'fajar.baskoro@learnhub.ac.id',
                'status'         => 'active',
            ],
            [
                'code'           => 'EF234401-B',
                'title'          => 'Sistem Basis Data Lanjut',
                'description'    => 'Normalisasi lanjutan, indexing, query optimization, transaksi ACID, serta integritas referensial pada MySQL 8.',
                'semester'       => 'Gasal 2026/2027',
                'credits'        => 3,
                'enrollment_key' => 'SBDL2026B',
                'instructor'     => 'ratna.wijaya@learnhub.ac.id',
                'status'         => 'active',
            ],
            [
                'code'           => 'EF234605-C',
                'title'          => 'Rekayasa Perangkat Lunak',
                'description'    => 'Analisis kebutuhan, pemodelan UML (Use Case, Activity, ERD), manajemen proyek Agile, serta penjaminan mutu perangkat lunak.',
                'semester'       => 'Gasal 2026/2027',
                'credits'        => 3,
                'enrollment_key' => 'RPL2026C',
                'instructor'     => 'ratna.wijaya@learnhub.ac.id',
                'status'         => 'active',
            ],
        ];

        $courseIds = [];
        foreach ($coursesData as $c) {
            $existing = $this->db->table('courses')->where('code', $c['code'])->get()->getRowArray();
            if ($existing) {
                $courseIds[$c['code']] = (int) $existing['id'];
            } else {
                $this->db->table('courses')->insert([
                    'code'           => $c['code'],
                    'title'          => $c['title'],
                    'description'    => $c['description'],
                    'semester'       => $c['semester'],
                    'credits'        => $c['credits'],
                    'enrollment_key' => $c['enrollment_key'],
                    'instructor_id'  => $userIds[$c['instructor']],
                    'status'         => $c['status'],
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
                $courseIds[$c['code']] = (int) $this->db->insertID();
            }
        }

        // 4. Course Enrollments (idempotent)
        $enrollments = [
            ['EF234501-D', 'nabilah@learnhub.ac.id'],
            ['EF234501-D', 'callista@learnhub.ac.id'],
            ['EF234501-D', 'akhdan@learnhub.ac.id'],
            ['EF234501-D', 'budi.santoso@learnhub.ac.id'],
            ['EF234302-A', 'nabilah@learnhub.ac.id'],
            ['EF234302-A', 'callista@learnhub.ac.id'],
            ['EF234401-B', 'nabilah@learnhub.ac.id'],
            ['EF234401-B', 'akhdan@learnhub.ac.id'],
            ['EF234401-B', 'budi.santoso@learnhub.ac.id'],
            ['EF234605-C', 'callista@learnhub.ac.id'],
            ['EF234605-C', 'akhdan@learnhub.ac.id'],
        ];

        foreach ($enrollments as [$code, $email]) {
            $exists = $this->db->table('course_enrollments')
                ->where('course_id', $courseIds[$code])
                ->where('student_id', $userIds[$email])
                ->get()
                ->getRowArray();

            if (! $exists) {
                $this->db->table('course_enrollments')->insert([
                    'course_id'   => $courseIds[$code],
                    'student_id'  => $userIds[$email],
                    'status'      => 'active',
                    'enrolled_at' => date('Y-m-d H:i:s', strtotime('-30 days')),
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }

        // Ensure sample upload files exist in writable/uploads/materials
        $materialsDir = WRITEPATH . 'uploads/materials';
        if (! is_dir($materialsDir)) {
            mkdir($materialsDir, 0775, true);
        }
        $sampleFile1 = $materialsDir . '/modul_ci4_mvc.txt';
        if (! is_file($sampleFile1)) {
            file_put_contents($sampleFile1, "MODUL 1 — ARSITEKTUR MVC CODEIGNITER 4\nMata Kuliah: PBKK Kelas D\nDosen: Fajar Baskoro, S.Kom., M.T.\n\nTopik:\n1. Routing, Controllers, Models, Views\n2. Database Migrations & Seeders\n3. Filters (Auth, RBAC, CSRF)\n4. Validasi Server-Side & Secure File Upload\n");
        }
        $sampleFile2 = $materialsDir . '/panduan_normalisasi_mysql.txt';
        if (! is_file($sampleFile2)) {
            file_put_contents($sampleFile2, "MODUL 2 — NORMALISASI & INTEGRITAS REFERENSIAL MYSQL 8\nMata Kuliah: Sistem Basis Data Lanjut\nDosen: Dr. Ratna Wijaya, S.Kom., M.Sc.\n\nTopik:\n1. 1NF, 2NF, 3NF, dan BCNF\n2. Foreign Key Constraints (CASCADE vs RESTRICT)\n3. Composite Unique Indexes\n");
        }

        // 5. Materials (idempotent by course_id + title)
        $materialsData = [
            [
                'course'        => 'EF234501-D',
                'uploader'      => 'fajar.baskoro@learnhub.ac.id',
                'title'         => 'Modul 1: Arsitektur MVC & Routing CodeIgniter 4',
                'description'   => 'Pengenalan struktur proyek CodeIgniter 4, konfigurasi routes, controller, model, dan view layout.',
                'week_number'   => 1,
                'type'          => 'file',
                'file_path'     => 'modul_ci4_mvc.txt',
                'original_name' => 'Modul_01_CI4_MVC.txt',
                'mime_type'     => 'text/plain',
                'file_size'     => filesize($sampleFile1),
                'external_url'  => null,
            ],
            [
                'course'        => 'EF234501-D',
                'uploader'      => 'fajar.baskoro@learnhub.ac.id',
                'title'         => 'Dokumentasi Resmi CodeIgniter 4 — Security & CSRF',
                'description'   => 'Referensi resmi mengenai proteksi CSRF, filter autentikasi, dan validasi input pada CI4.',
                'week_number'   => 3,
                'type'          => 'link',
                'file_path'     => null,
                'original_name' => null,
                'mime_type'     => null,
                'file_size'     => null,
                'external_url'  => 'https://codeigniter.com/user_guide/libraries/security.html',
            ],
            [
                'course'        => 'EF234302-A',
                'uploader'      => 'fajar.baskoro@learnhub.ac.id',
                'title'         => 'Panduan Responsive UI Bootstrap 5 & Aksesibilitas WCAG AA',
                'description'   => 'Praktik terbaik grid system Bootstrap 5, mode terang/gelap, dan kontras warna aksesibel.',
                'week_number'   => 2,
                'type'          => 'link',
                'file_path'     => null,
                'original_name' => null,
                'mime_type'     => null,
                'file_size'     => null,
                'external_url'  => 'https://getbootstrap.com/docs/5.3/getting-started/introduction/',
            ],
            [
                'course'        => 'EF234401-B',
                'uploader'      => 'ratna.wijaya@learnhub.ac.id',
                'title'         => 'Modul 2: Normalisasi & Integritas Referensial MySQL 8',
                'description'   => 'Perancangan skema relasional 3NF dan implementasi Foreign Key pada InnoDB.',
                'week_number'   => 2,
                'type'          => 'file',
                'file_path'     => 'panduan_normalisasi_mysql.txt',
                'original_name' => 'Modul_02_Normalisasi_MySQL8.txt',
                'mime_type'     => 'text/plain',
                'file_size'     => filesize($sampleFile2),
                'external_url'  => null,
            ],
        ];

        foreach ($materialsData as $m) {
            $exists = $this->db->table('materials')
                ->where('course_id', $courseIds[$m['course']])
                ->where('title', $m['title'])
                ->get()
                ->getRowArray();

            if (! $exists) {
                $this->db->table('materials')->insert([
                    'course_id'     => $courseIds[$m['course']],
                    'uploaded_by'   => $userIds[$m['uploader']],
                    'title'         => $m['title'],
                    'description'   => $m['description'],
                    'week_number'   => $m['week_number'],
                    'type'          => $m['type'],
                    'file_path'     => $m['file_path'],
                    'original_name' => $m['original_name'],
                    'mime_type'     => $m['mime_type'],
                    'file_size'     => $m['file_size'],
                    'external_url'  => $m['external_url'],
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }

        // 6. Assignments (idempotent by course_id + title)
        $assignmentsData = [
            [
                'key'          => 'pbkk_t1',
                'course'       => 'EF234501-D',
                'creator'      => 'fajar.baskoro@learnhub.ac.id',
                'title'        => 'Tugas 1: Implementasi Autentikasi & RBAC CodeIgniter 4',
                'instructions' => 'Bangun modul login/register dengan hashing bcrypt, AuthFilter, dan RoleFilter yang mengembalikan HTTP 403 untuk akses lintas peran. Lampirkan laporan singkat atau ringkasan implementasi.',
                'due_date'     => date('Y-m-d 23:59:00', strtotime('-3 days')),
                'max_score'    => 100,
                'allow_late'   => 1,
            ],
            [
                'key'          => 'pbkk_t2',
                'course'       => 'EF234501-D',
                'creator'      => 'fajar.baskoro@learnhub.ac.id',
                'title'        => 'Tugas 2: Final Project EAS — Aplikasi Web LEARNHUB LMS',
                'instructions' => 'Selesaikan pengembangan penuh LMS LEARNHUB meliputi 10 tabel relasional, CRUD lengkap untuk Admin/Dosen/Mahasiswa, proteksi CSRF, pengujian PHPUnit, serta laporan BAB I–VI.',
                'due_date'     => date('Y-m-d 23:59:00', strtotime('+5 days')),
                'max_score'    => 100,
                'allow_late'   => 1,
            ],
            [
                'key'          => 'pweb_t1',
                'course'       => 'EF234302-A',
                'creator'      => 'fajar.baskoro@learnhub.ac.id',
                'title'        => 'Tugas 1: Antarmuka Dashboard Responsif Light/Dark Mode',
                'instructions' => 'Rancang dashboard akademik menggunakan Bootstrap 5 dengan dukungan toggle Light/Dark Mode serta kontras warna WCAG AA.',
                'due_date'     => date('Y-m-d 23:59:00', strtotime('+7 days')),
                'max_score'    => 100,
                'allow_late'   => 1,
            ],
            [
                'key'          => 'sbdl_t1',
                'course'       => 'EF234401-B',
                'creator'      => 'ratna.wijaya@learnhub.ac.id',
                'title'        => 'Tugas 1: Desain ERD 3NF & Query Optimasi Akademik',
                'instructions' => 'Buat rancangan ERD minimal 8 tabel ternormalisasi lengkap dengan analisis indeks komposit dan uji eksekusi query JOIN.',
                'due_date'     => date('Y-m-d 23:59:00', strtotime('-1 days')),
                'max_score'    => 100,
                'allow_late'   => 1,
            ],
        ];

        $assignmentIds = [];
        foreach ($assignmentsData as $a) {
            $existing = $this->db->table('assignments')
                ->where('course_id', $courseIds[$a['course']])
                ->where('title', $a['title'])
                ->get()
                ->getRowArray();

            if ($existing) {
                $assignmentIds[$a['key']] = (int) $existing['id'];
            } else {
                $this->db->table('assignments')->insert([
                    'course_id'    => $courseIds[$a['course']],
                    'created_by'   => $userIds[$a['creator']],
                    'title'        => $a['title'],
                    'instructions' => $a['instructions'],
                    'due_date'     => $a['due_date'],
                    'max_score'    => $a['max_score'],
                    'allow_late'   => $a['allow_late'],
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
                $assignmentIds[$a['key']] = (int) $this->db->insertID();
            }
        }

        // 7. Submissions & 8. Grades (idempotent)
        $submissionsData = [
            [
                'assignment'   => 'pbkk_t1',
                'student'      => 'nabilah@learnhub.ac.id',
                'answer_text'  => 'AuthFilter dan RoleFilter telah diimplementasikan lengkap dengan hashing bcrypt dan pengujian PHPUnit untuk skenario 403 lintas peran.',
                'submitted_at' => date('Y-m-d 19:20:00', strtotime('-4 days')),
                'is_late'      => 0,
                'grade'        => ['score' => 95.00, 'grader' => 'fajar.baskoro@learnhub.ac.id', 'feedback' => 'Implementasi sangat rapi, validasi server-side dan proteksi 403 berjalan baik.'],
            ],
            [
                'assignment'   => 'pbkk_t1',
                'student'      => 'callista@learnhub.ac.id',
                'answer_text'  => 'Modul autentikasi, registrasi mahasiswa, serta CSRF token pada seluruh form POST telah selesai diuji.',
                'submitted_at' => date('Y-m-d 21:45:00', strtotime('-4 days')),
                'is_late'      => 0,
                'grade'        => ['score' => 92.00, 'grader' => 'fajar.baskoro@learnhub.ac.id', 'feedback' => 'Struktur kode bersih dan mudah dibaca. Pertahankan konsistensi validasi.'],
            ],
            [
                'assignment'   => 'pbkk_t1',
                'student'      => 'akhdan@learnhub.ac.id',
                'answer_text'  => 'Implementasi RBAC dan pengujian fitur selesai, sempat terkendala konfigurasi session namun sudah teratasi.',
                'submitted_at' => date('Y-m-d 08:15:00', strtotime('-2 days')),
                'is_late'      => 1,
                'grade'        => ['score' => 86.00, 'grader' => 'fajar.baskoro@learnhub.ac.id', 'feedback' => 'Fungsionalitas lengkap dan akurat, namun pengumpulan sedikit melewati tenggat.'],
            ],
            [
                'assignment'   => 'pbkk_t1',
                'student'      => 'budi.santoso@learnhub.ac.id',
                'answer_text'  => 'Pengumpulan implementasi dasar AuthController dan migrasi tabel users.',
                'submitted_at' => date('Y-m-d 22:10:00', strtotime('-4 days')),
                'is_late'      => 0,
                'grade'        => null, // Pending grading for Dosen demo
            ],
            [
                'assignment'   => 'sbdl_t1',
                'student'      => 'nabilah@learnhub.ac.id',
                'answer_text'  => 'ERD 10 tabel 3NF telah dirancang lengkap dengan foreign key ON DELETE CASCADE dan RESTRICT sesuai kebutuhan integritas data.',
                'submitted_at' => date('Y-m-d 16:00:00', strtotime('-2 days')),
                'is_late'      => 0,
                'grade'        => ['score' => 94.00, 'grader' => 'ratna.wijaya@learnhub.ac.id', 'feedback' => 'Normalisasi tepat dan pemilihan indeks komposit sangat efektif.'],
            ],
        ];

        foreach ($submissionsData as $s) {
            $aid = $assignmentIds[$s['assignment']];
            $sid = $userIds[$s['student']];
            $existing = $this->db->table('submissions')
                ->where('assignment_id', $aid)
                ->where('student_id', $sid)
                ->get()
                ->getRowArray();

            if ($existing) {
                $subId = (int) $existing['id'];
            } else {
                $this->db->table('submissions')->insert([
                    'assignment_id' => $aid,
                    'student_id'    => $sid,
                    'answer_text'   => $s['answer_text'],
                    'submitted_at'  => $s['submitted_at'],
                    'is_late'       => $s['is_late'],
                    'status'        => $s['grade'] ? 'graded' : 'submitted',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
                $subId = (int) $this->db->insertID();
            }

            if ($s['grade']) {
                $gradeExists = $this->db->table('grades')->where('submission_id', $subId)->get()->getRowArray();
                if (! $gradeExists) {
                    $this->db->table('grades')->insert([
                        'submission_id' => $subId,
                        'graded_by'     => $userIds[$s['grade']['grader']],
                        'score'         => $s['grade']['score'],
                        'feedback'      => $s['grade']['feedback'],
                        'graded_at'     => date('Y-m-d H:i:s', strtotime('-1 days')),
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                }
            }
        }

        // 9. Announcements (idempotent by title)
        $announcementsData = [
            [
                'course'    => null,
                'author'    => 'admin@learnhub.ac.id',
                'title'     => 'Jadwal Evaluasi Akhir Semester (EAS) Gasal 2026/2027',
                'content'   => 'Seluruh mahasiswa diharapkan memeriksa tenggat pengumpulan proyek akhir pada masing-masing mata kuliah di LEARNHUB sebelum pekan EAS berakhir.',
                'is_pinned' => 1,
            ],
            [
                'course'    => 'EF234501-D',
                'author'    => 'fajar.baskoro@learnhub.ac.id',
                'title'     => 'Ketentuan Presentasi & Demo Final Project PBKK Kelas D',
                'content'   => 'Pastikan repositori GitHub sudah memuat source code lengkap, dump database.sql, diagram sistem, laporan PDF BAB I–VI, dan skenario video demo.',
                'is_pinned' => 1,
            ],
        ];

        foreach ($announcementsData as $ann) {
            $exists = $this->db->table('announcements')->where('title', $ann['title'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('announcements')->insert([
                    'course_id'  => $ann['course'] ? $courseIds[$ann['course']] : null,
                    'author_id'  => $userIds[$ann['author']],
                    'title'      => $ann['title'],
                    'content'    => $ann['content'],
                    'is_pinned'  => $ann['is_pinned'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 10. Activity Logs (seed initial entries if table is empty)
        if ($this->db->table('activity_logs')->countAllResults() === 0) {
            $this->db->table('activity_logs')->insertBatch([
                [
                    'user_id'     => $userIds['admin@learnhub.ac.id'],
                    'action'      => 'SYSTEM_INIT',
                    'entity_type' => 'course',
                    'entity_id'   => $courseIds['EF234501-D'],
                    'description' => 'Inisialisasi kelas Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas D.',
                    'ip_address'  => '127.0.0.1',
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-5 days')),
                ],
                [
                    'user_id'     => $userIds['fajar.baskoro@learnhub.ac.id'],
                    'action'      => 'MATERIAL_UPLOAD',
                    'entity_type' => 'material',
                    'entity_id'   => 1,
                    'description' => 'Mengunggah materi Modul 1: Arsitektur MVC & Routing CodeIgniter 4.',
                    'ip_address'  => '127.0.0.1',
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-4 days')),
                ],
                [
                    'user_id'     => $userIds['nabilah@learnhub.ac.id'],
                    'action'      => 'ASSIGNMENT_SUBMIT',
                    'entity_type' => 'submission',
                    'entity_id'   => 1,
                    'description' => 'Mengumpulkan Tugas 1: Implementasi Autentikasi & RBAC CodeIgniter 4 tepat waktu.',
                    'ip_address'  => '127.0.0.1',
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-3 days')),
                ],
                [
                    'user_id'     => $userIds['fajar.baskoro@learnhub.ac.id'],
                    'action'      => 'SUBMISSION_GRADE',
                    'entity_type' => 'grade',
                    'entity_id'   => 1,
                    'description' => 'Memberikan nilai 95.00 untuk pengumpulan Nabilah Bunga Sulistia.',
                    'ip_address'  => '127.0.0.1',
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-1 days')),
                ],
            ]);
        }
    }
}
