/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: 127.0.0.1    Database: learnhub
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB-0+deb12u1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(60) DEFAULT NULL,
  `entity_id` int(11) unsigned DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `action` (`action`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES
(1,1,'SYSTEM_INIT','course',1,'Inisialisasi kelas Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas D.','127.0.0.1','2026-12-04 13:31:29'),
(2,2,'MATERIAL_UPLOAD','material',1,'Mengunggah materi Modul 1: Arsitektur MVC & Routing CodeIgniter 4.','127.0.0.1','2026-12-05 13:31:29'),
(3,4,'ASSIGNMENT_SUBMIT','submission',1,'Mengumpulkan Tugas 1: Implementasi Autentikasi & RBAC CodeIgniter 4 tepat waktu.','127.0.0.1','2026-12-06 13:31:29'),
(4,2,'SUBMISSION_GRADE','grade',1,'Memberikan nilai 95.00 untuk pengumpulan Nabilah Bunga Sulistia.','127.0.0.1','2026-12-08 13:31:29');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcements` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` int(11) unsigned DEFAULT NULL,
  `author_id` int(11) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `content` text NOT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  KEY `author_id` (`author_id`),
  CONSTRAINT `announcements_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `announcements_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES
(1,NULL,1,'Jadwal Evaluasi Akhir Semester (EAS) Gasal 2026/2027','Seluruh mahasiswa diharapkan memeriksa tenggat pengumpulan proyek akhir pada masing-masing mata kuliah di LEARNHUB sebelum pekan EAS berakhir.',1,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,1,2,'Ketentuan Presentasi & Demo Final Project PBKK Kelas D','Pastikan repositori GitHub sudah memuat source code lengkap, dump database.sql, diagram sistem, laporan PDF BAB I–VI, dan skenario video demo.',1,'2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assignments`
--

DROP TABLE IF EXISTS `assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `assignments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` int(11) unsigned NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `instructions` text NOT NULL,
  `due_date` datetime NOT NULL,
  `max_score` int(3) unsigned NOT NULL DEFAULT 100,
  `allow_late` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assignments_created_by_foreign` (`created_by`),
  KEY `course_id` (`course_id`),
  KEY `due_date` (`due_date`),
  CONSTRAINT `assignments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `assignments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assignments`
--

LOCK TABLES `assignments` WRITE;
/*!40000 ALTER TABLE `assignments` DISABLE KEYS */;
INSERT INTO `assignments` VALUES
(1,1,2,'Tugas 1: Implementasi Autentikasi & RBAC CodeIgniter 4','Bangun modul login/register dengan hashing bcrypt, AuthFilter, dan RoleFilter yang mengembalikan HTTP 403 untuk akses lintas peran. Lampirkan laporan singkat atau ringkasan implementasi.','2026-12-06 23:59:00',100,1,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,1,2,'Tugas 2: Final Project EAS — Aplikasi Web LEARNHUB LMS','Selesaikan pengembangan penuh LMS LEARNHUB meliputi 10 tabel relasional, CRUD lengkap untuk Admin/Dosen/Mahasiswa, proteksi CSRF, pengujian PHPUnit, serta laporan BAB I–VI.','2026-12-14 23:59:00',100,1,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(3,2,2,'Tugas 1: Antarmuka Dashboard Responsif Light/Dark Mode','Rancang dashboard akademik menggunakan Bootstrap 5 dengan dukungan toggle Light/Dark Mode serta kontras warna WCAG AA.','2026-12-16 23:59:00',100,1,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(4,3,3,'Tugas 1: Desain ERD 3NF & Query Optimasi Akademik','Buat rancangan ERD minimal 8 tabel ternormalisasi lengkap dengan analisis indeks komposit dan uji eksekusi query JOIN.','2026-12-08 23:59:00',100,1,'2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_enrollments`
--

DROP TABLE IF EXISTS `course_enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_enrollments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` int(11) unsigned NOT NULL,
  `student_id` int(11) unsigned NOT NULL,
  `status` enum('active','dropped') NOT NULL DEFAULT 'active',
  `enrolled_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_id_student_id` (`course_id`,`student_id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `course_enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `course_enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_enrollments`
--

LOCK TABLES `course_enrollments` WRITE;
/*!40000 ALTER TABLE `course_enrollments` DISABLE KEYS */;
INSERT INTO `course_enrollments` VALUES
(1,1,4,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,1,5,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(3,1,6,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(4,1,7,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(5,2,4,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(6,2,5,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(7,3,4,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(8,3,6,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(9,3,7,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(10,4,5,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(11,4,6,'active','2026-11-09 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `course_enrollments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `courses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(24) NOT NULL,
  `title` varchar(160) NOT NULL,
  `description` text DEFAULT NULL,
  `semester` varchar(40) NOT NULL DEFAULT 'Gasal 2026/2027',
  `credits` tinyint(2) unsigned NOT NULL DEFAULT 3,
  `enrollment_key` varchar(32) NOT NULL,
  `instructor_id` int(11) unsigned NOT NULL,
  `status` enum('active','archived') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  UNIQUE KEY `enrollment_key` (`enrollment_key`),
  KEY `instructor_id` (`instructor_id`),
  CONSTRAINT `courses_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES
(1,'EF234501-D','Pemrograman Berbasis Kerangka Kerja (PBKK)','Pengembangan aplikasi web modern berbasis MVC menggunakan CodeIgniter 4, autentikasi, RBAC, keamanan CSRF, migrasi database, pengujian otomatis, dan deployment.','Gasal 2026/2027',3,'PBKK2026D',2,'active','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,'EF234302-A','Pemrograman Web Lanjut','Arsitektur REST API, frontend responsif Bootstrap 5, optimasi performa web, dan integrasi layanan eksternal.','Gasal 2026/2027',3,'PWEB2026A',2,'active','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(3,'EF234401-B','Sistem Basis Data Lanjut','Normalisasi lanjutan, indexing, query optimization, transaksi ACID, serta integritas referensial pada MySQL 8.','Gasal 2026/2027',3,'SBDL2026B',3,'active','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(4,'EF234605-C','Rekayasa Perangkat Lunak','Analisis kebutuhan, pemodelan UML (Use Case, Activity, ERD), manajemen proyek Agile, serta penjaminan mutu perangkat lunak.','Gasal 2026/2027',3,'RPL2026C',3,'active','2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grades`
--

DROP TABLE IF EXISTS `grades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `grades` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` int(11) unsigned NOT NULL,
  `graded_by` int(11) unsigned NOT NULL,
  `score` decimal(5,2) NOT NULL,
  `feedback` text DEFAULT NULL,
  `graded_at` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `submission_id` (`submission_id`),
  KEY `graded_by` (`graded_by`),
  CONSTRAINT `grades_graded_by_foreign` FOREIGN KEY (`graded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grades_submission_id_foreign` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grades`
--

LOCK TABLES `grades` WRITE;
/*!40000 ALTER TABLE `grades` DISABLE KEYS */;
INSERT INTO `grades` VALUES
(1,1,2,95.00,'Implementasi sangat rapi, validasi server-side dan proteksi 403 berjalan baik.','2026-12-08 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,2,2,92.00,'Struktur kode bersih dan mudah dibaca. Pertahankan konsistensi validasi.','2026-12-08 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(3,3,2,86.00,'Fungsionalitas lengkap dan akurat, namun pengumpulan sedikit melewati tenggat.','2026-12-08 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(4,5,3,94.00,'Normalisasi tepat dan pemilihan indeks komposit sangat efektif.','2026-12-08 13:31:29','2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `grades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `materials`
--

DROP TABLE IF EXISTS `materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `materials` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` int(11) unsigned NOT NULL,
  `uploaded_by` int(11) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `week_number` tinyint(2) unsigned NOT NULL DEFAULT 1,
  `type` enum('file','link') NOT NULL DEFAULT 'file',
  `file_path` varchar(255) DEFAULT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `mime_type` varchar(120) DEFAULT NULL,
  `file_size` int(11) unsigned DEFAULT NULL,
  `external_url` varchar(500) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  KEY `uploaded_by` (`uploaded_by`),
  CONSTRAINT `materials_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `materials_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `materials`
--

LOCK TABLES `materials` WRITE;
/*!40000 ALTER TABLE `materials` DISABLE KEYS */;
INSERT INTO `materials` VALUES
(1,1,2,'Modul 1: Arsitektur MVC & Routing CodeIgniter 4','Pengenalan struktur proyek CodeIgniter 4, konfigurasi routes, controller, model, dan view layout.',1,'file','modul_ci4_mvc.txt','Modul_01_CI4_MVC.txt','text/plain',257,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,1,2,'Dokumentasi Resmi CodeIgniter 4 — Security & CSRF','Referensi resmi mengenai proteksi CSRF, filter autentikasi, dan validasi input pada CI4.',3,'link',NULL,NULL,NULL,NULL,'https://codeigniter.com/user_guide/libraries/security.html','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(3,2,2,'Panduan Responsive UI Bootstrap 5 & Aksesibilitas WCAG AA','Praktik terbaik grid system Bootstrap 5, mode terang/gelap, dan kontras warna aksesibel.',2,'link',NULL,NULL,NULL,NULL,'https://getbootstrap.com/docs/5.3/getting-started/introduction/','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(4,3,3,'Modul 2: Normalisasi & Integritas Referensial MySQL 8','Perancangan skema relasional 3NF dan implementasi Foreign Key pada InnoDB.',2,'file','panduan_normalisasi_mysql.txt','Modul_02_Normalisasi_MySQL8.txt','text/plain',246,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026-12-09-000001','App\\Database\\Migrations\\CreateLearnHubSchema','default','App',1796797889,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `label` varchar(60) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(1,'admin','Administrator','Pengelola penuh sistem akademik, pengguna, kelas, dan laporan.','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,'dosen','Dosen','Pengampu mata kuliah, pengelola materi, tugas, dan penilaian.','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(3,'mahasiswa','Mahasiswa','Peserta didik yang mengakses materi, mengumpulkan tugas, dan memantau nilai.','2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `submissions`
--

DROP TABLE IF EXISTS `submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `submissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `assignment_id` int(11) unsigned NOT NULL,
  `student_id` int(11) unsigned NOT NULL,
  `answer_text` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `mime_type` varchar(120) DEFAULT NULL,
  `file_size` int(11) unsigned DEFAULT NULL,
  `submitted_at` datetime NOT NULL,
  `is_late` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('submitted','graded') NOT NULL DEFAULT 'submitted',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `assignment_id_student_id` (`assignment_id`,`student_id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `submissions_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `submissions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submissions`
--

LOCK TABLES `submissions` WRITE;
/*!40000 ALTER TABLE `submissions` DISABLE KEYS */;
INSERT INTO `submissions` VALUES
(1,1,4,'AuthFilter dan RoleFilter telah diimplementasikan lengkap dengan hashing bcrypt dan pengujian PHPUnit untuk skenario 403 lintas peran.',NULL,NULL,NULL,NULL,'2026-12-05 19:20:00',0,'graded','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,1,5,'Modul autentikasi, registrasi mahasiswa, serta CSRF token pada seluruh form POST telah selesai diuji.',NULL,NULL,NULL,NULL,'2026-12-05 21:45:00',0,'graded','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(3,1,6,'Implementasi RBAC dan pengujian fitur selesai, sempat terkendala konfigurasi session namun sudah teratasi.',NULL,NULL,NULL,NULL,'2026-12-07 08:15:00',1,'graded','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(4,1,7,'Pengumpulan implementasi dasar AuthController dan migrasi tabel users.',NULL,NULL,NULL,NULL,'2026-12-05 22:10:00',0,'submitted','2026-12-09 13:31:29','2026-12-09 13:31:29'),
(5,4,4,'ERD 10 tabel 3NF telah dirancang lengkap dengan foreign key ON DELETE CASCADE dan RESTRICT sesuai kebutuhan integritas data.',NULL,NULL,NULL,NULL,'2026-12-07 16:00:00',0,'graded','2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `submissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(11) unsigned NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `identifier_code` varchar(32) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `bio` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,1,'Administrator LearnHub','admin@learnhub.ac.id','ADM-0001','$2y$10$3VJIYRt/VPc3UsVMQlcTv.K65YQwA7zxaZATSh2kQjlL3gVXolIHa','Pengelola infrastruktur LMS Departemen Teknik Informatika.',1,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(2,2,'Fajar Baskoro, S.Kom., M.T.','fajar.baskoro@learnhub.ac.id','198504122010121001','$2y$10$G.CDB0UWtyGBHHAPFz9no.EvKtkcmwAIMkfXu4JLrR/SaJG/sanxe','Dosen pengampu Pemrograman Berbasis Kerangka Kerja & Rekayasa Web.',1,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(3,2,'Dr. Ratna Wijaya, S.Kom., M.Sc.','ratna.wijaya@learnhub.ac.id','198207182008012002','$2y$10$/fPDs0EoyUV1.1xfLVXbouwrXLCmg7T6FhQBjzueuev5Khk9ygXla','Dosen pengampu Basis Data Lanjut dan Arsitektur Perangkat Lunak.',1,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(4,3,'Nabilah Bunga Sulistia','nabilah@learnhub.ac.id','5025241073','$2y$10$CXpd8I7KP.RLwe0s5alJxuyGo3iEYrMgbwNxM6vHI1xVn//iwIY7m','Mahasiswa Teknik Informatika — Kelompok 15 PBKK Kelas D.',1,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(5,3,'Callista Fidelya Roba Gultom','callista@learnhub.ac.id','5025241086','$2y$10$H9uCV0nnr4hWPnk6.kxBg.mF2Xms/cRTMWsEIi5NOqq7A5YZAm5Ky','Mahasiswa Teknik Informatika — Kelompok 15 PBKK Kelas D.',1,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(6,3,'Muhammad Akhdan Alwaafy','akhdan@learnhub.ac.id','5025241223','$2y$10$bKwId1CfHDOVIM.Oty801.RDD.tQIwqkAlYWCRgNQ7upqcUvD5h/O','Mahasiswa Teknik Informatika — Kelompok 15 PBKK Kelas D.',1,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(7,3,'Budi Santoso','budi.santoso@learnhub.ac.id','5025241104','$2y$10$82eyYx0lFeFbR/u0QcyLouUI3P8JKXqIpUEprqfnTfl22yrjCILty','Mahasiswa Teknik Informatika angkatan 2024.',1,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29'),
(8,3,'Siti Rahmawati','siti.rahmawati@learnhub.ac.id','5025241199','$2y$10$aj1vdMoH3vjU4k.akyXFx.Z.zrzYntGM4FcHA8/01sGvMqjl5yjim','Akun menunggu verifikasi aktivasi semester.',0,NULL,'2026-12-09 13:31:29','2026-12-09 13:31:29');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'learnhub'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-09  6:31:29
