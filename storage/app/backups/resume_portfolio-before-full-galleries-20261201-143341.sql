-- MariaDB dump 10.19  Distrib 10.4.25-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: resume_portfolio
-- ------------------------------------------------------
-- Server version	10.4.25-MariaDB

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`) USING BTREE,
  KEY `cache_expiration_index` (`expiration`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`) USING BTREE,
  KEY `cache_locks_expiration_index` (`expiration`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificates`
--

DROP TABLE IF EXISTS `certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `certificates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `issuer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issued_at` date DEFAULT NULL,
  `credential_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificates`
--

LOCK TABLES `certificates` WRITE;
/*!40000 ALTER TABLE `certificates` DISABLE KEYS */;
INSERT INTO `certificates` VALUES (1,'TOEFL','English Proficiency Certification',NULL,NULL,NULL,1,1,'2026-11-26 08:56:13','2026-11-26 08:56:13'),(2,'TOEIC','English Proficiency Certification',NULL,NULL,NULL,2,1,'2026-11-26 08:56:13','2026-11-26 08:56:13'),(3,'Database Administration Fundamentals','Microsoft',NULL,NULL,NULL,3,1,'2026-11-26 08:56:13','2026-11-26 08:56:13'),(4,'MikroTik Certified Network Associate (MTCNA)','MikroTik',NULL,NULL,NULL,4,1,'2026-11-26 08:56:13','2026-11-26 08:56:13'),(5,'Java Programming Fundamentals','Oracle',NULL,NULL,NULL,5,1,'2026-11-26 08:56:13','2026-11-26 08:56:13'),(6,'Pelatihan Peningkatan Kemampuan Kewirausahaan Pemuda Tingkat Provinsi Jawa Barat','DISPORA Jawa Barat',NULL,NULL,NULL,6,1,'2026-11-26 08:56:13','2026-11-26 08:56:13');
/*!40000 ALTER TABLE `certificates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `educations`
--

DROP TABLE IF EXISTS `educations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `educations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institution` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `degree` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `field_of_study` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_year` smallint(5) unsigned NOT NULL,
  `end_year` smallint(5) unsigned DEFAULT NULL,
  `gpa` decimal(3,2) DEFAULT NULL,
  `coursework` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `educations`
--

LOCK TABLES `educations` WRITE;
/*!40000 ALTER TABLE `educations` DISABLE KEYS */;
INSERT INTO `educations` VALUES (1,'Institut Teknologi Nasional','Bandung, Indonesia','Bachelor','Informatics',2021,2024,3.52,'[\"Algorithms\",\"Machine Learning\",\"Data Mining\",\"Data Science\"]',1,1,'2026-11-26 08:56:13','2026-11-26 08:56:13'),(2,'Institut Digital Ekonomi LPKIA','Bandung, Indonesia','Diploma','Information Systems',2017,2020,3.59,'[\"Algorithms\",\"Data Structures\",\"Clean Code & Design Pattern\",\"Object-Oriented Programming\",\"Database\"]',2,1,'2026-11-26 08:56:13','2026-11-26 08:56:13'),(3,'SMA Negeri 1 Majalaya','Kabupaten Bandung, Indonesia','High School','Mathematics and Natural Sciences',2014,2017,NULL,'[\"Mathematics\",\"Physics\",\"Chemistry\",\"Biology\"]',3,1,'2026-11-26 08:56:13','2026-11-26 08:56:13');
/*!40000 ALTER TABLE `educations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `experiences`
--

DROP TABLE IF EXISTS `experiences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `experiences` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `experiences`
--

LOCK TABLES `experiences` WRITE;
/*!40000 ALTER TABLE `experiences` DISABLE KEYS */;
INSERT INTO `experiences` VALUES (1,'PT. Hardan Teknologi Integra','Bandung, Indonesia','IT Developer','Full-time','2023-09-01',NULL,1,'[\"Develop and maintain full-stack web applications for shipping management, shipbuilding management, and cooperative systems using CodeIgniter.\",\"Design and implement end-to-end modules based on client business requirements, from database design to frontend delivery.\",\"Translate client customization requests into scalable technical solutions and propose system improvements.\",\"Perform bug fixing, debugging, performance optimization, estimation, planning, quality testing, deployment, and production maintenance.\"]',1,1,'2026-11-26 08:56:13','2026-11-27 15:16:12'),(2,'CV. Tirta Haderi','Bandung, Indonesia','Full-Stack Developer','Part-time','2022-01-01','2023-02-01',0,'[\"Developed a blog feature with dynamic site rendering to improve web performance.\",\"Configured frontend reporting and monitoring to improve website quality.\",\"Created promotional content for social media and e-commerce channels.\",\"Proposed solutions to identified business problems and coordinated quality testing activities.\"]',3,1,'2026-11-26 08:56:13','2026-11-27 15:16:12'),(3,'PT Pos Indonesia (Persero)','Bandung, Indonesia','Web Platform Engineer','Internship','2020-02-01','2020-04-01',0,'[\"Entered employee assessment data and reported data-entry error records.\",\"Assisted with prospective employee assessments.\",\"Monitored and inspected the company application and proposed corrective improvements.\"]',4,1,'2026-11-26 08:56:13','2026-11-27 15:16:12'),(4,'Bandung Creative Hub','Bandung, Indonesia','Full-Stack Developer','Internship','2019-09-01','2019-11-01',0,'[\"Helped brainstorm, design, develop, test, deploy, and launch backend features for a scheduling information system across four teams.\",\"Assisted software testing and maintained SQL stored procedures.\",\"Wrote technical content for the company website.\"]',5,1,'2026-11-26 08:56:13','2026-11-27 15:16:12'),(5,'CV. Arsa Samudra Pratama','Kabupaten Bandung, Indonesia','Fullstack Developer','Contract','2025-04-01','2026-07-31',0,'[\"\\u25cf Designed and developed an integrated Enterprise Resource Planning (ERP) system to support company operations across\",\"multiple departments.\",\"\\u25cf Built and maintained inventory management modules, including Item Management, Stock In, Stock Out, Stock Transfer,\",\"Stock Return, and Stock Opname.\",\"\\u25cf Developed Procurement and Warehouse Management modules to streamline purchasing and inventory workflows.\",\"\\u25cf Implemented Finance modules covering Accounts Receivable, Accounts Payable, Invoice Management, and financial\",\"reporting.\",\"\\u25cf Developed a Project Management Office (PMO) application to manage project planning, task tracking, and operational\",\"monitoring.\",\"\\u25cf Designed and developed the company\'s e-commerce platform, Latela, including product management, order processing,\",\"payment integration, and customer management features.\",\"\\u25cf Managed application deployment, maintenance, database optimization, and system enhancements.\"]',2,1,'2026-11-27 15:16:06','2026-11-27 15:16:12');
/*!40000 ALTER TABLE `experiences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `jobs_queue_index` (`queue`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_07_17_103552_create_resume_content_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profiles`
--

DROP TABLE IF EXISTS `profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `job_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `available_for_work` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles`
--

LOCK TABLES `profiles` WRITE;
/*!40000 ALTER TABLE `profiles` DISABLE KEYS */;
INSERT INTO `profiles` VALUES (1,'Ilham Ramadhan','IT Developer & Full-Stack Developer','Information Systems graduate and Informatics alumnus with hands-on experience building full-stack web applications, enterprise systems, and responsive digital products.','I am an Information Systems graduate from Institut Digital Ekonomi LPKIA (GPA 3.59) and an Informatics graduate from Institut Teknologi Nasional Bandung (GPA 3.52). I enjoy learning new things, taking on technical challenges, and collaborating with teams to solve real business problems. My professional focus is programming, application development, system architecture, and dependable project delivery.','ilhamramadhqn@gmail.com','+62 898 8401 498','Kabupaten Bandung, Indonesia','Bandung','profile/YYH5CgpyqFqNL79wOEBYH7CiOcKWvaWN1bU2ivPG.webp','Portfolio of Ilham Ramadhan, an IT Developer and Full-Stack Developer based in Bandung, Indonesia.',1,'2026-11-26 08:56:13','2026-12-01 07:30:15');
/*!40000 ALTER TABLE `profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_images`
--

DROP TABLE IF EXISTS `project_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `project_images_project_id_foreign` (`project_id`) USING BTREE,
  CONSTRAINT `project_images_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_images`
--

LOCK TABLES `project_images` WRITE;
/*!40000 ALTER TABLE `project_images` DISABLE KEYS */;
INSERT INTO `project_images` VALUES (1,1,'projects/gallery/latela-company-profile-01.jpg','Our Story and brand narrative',1,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(2,1,'projects/gallery/latela-company-profile-02.jpg','Commitment and ecosystem overview',2,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(3,1,'projects/gallery/latela-company-profile-03.jpg','Scholarship and CSR program',3,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(4,1,'projects/gallery/latela-company-profile-04.jpg','Milestone and community activity gallery',4,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(5,1,'projects/gallery/latela-company-profile-05.jpg','Creator community call to action',5,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(6,1,'projects/gallery/latela-company-profile-06.jpg','Content management dashboard',6,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(7,2,'projects/gallery/arshi-technical-company-profile-01.jpg','Service portfolio',1,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(8,2,'projects/gallery/arshi-technical-company-profile-02.jpg','Furniture and decoration product collection',2,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(9,2,'projects/gallery/arshi-technical-company-profile-03.jpg','Contact and consultation experience',3,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(10,2,'projects/gallery/arshi-technical-company-profile-04.jpg','Content management dashboard',4,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(11,2,'projects/gallery/arshi-technical-company-profile-05.jpg','Product management',5,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(12,2,'projects/gallery/arshi-technical-company-profile-06.jpg','Portfolio content management',6,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(13,3,'projects/gallery/shipping-management-01.jpg','Vessel and operational overview',1,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(14,3,'projects/gallery/shipping-management-02.jpg','Project cost and cargo detail',2,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(15,3,'projects/gallery/shipping-management-03.jpg','Operational report table',3,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(16,3,'projects/gallery/shipping-management-04.jpg','Printable purchase order report',4,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(17,3,'projects/gallery/shipping-management-05.jpg','Project workflow and activity tracking',5,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(18,3,'projects/gallery/shipping-management-06.jpg','Generated company document',6,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(19,4,'projects/gallery/manajemen-koperasi-kas-01.jpg','Cooperative application records',1,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(20,4,'projects/gallery/manajemen-koperasi-kas-02.jpg','Member application and financial summary',2,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(21,4,'projects/gallery/manajemen-koperasi-kas-03.jpg','Approval and document workflow',3,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(22,4,'projects/gallery/manajemen-koperasi-kas-04.jpg','Application activity timeline',4,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(23,4,'projects/gallery/manajemen-koperasi-kas-05.jpg','User and role management',5,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(24,4,'projects/gallery/manajemen-koperasi-kas-06.jpg','Application configuration',6,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(25,5,'projects/gallery/manajemen-koperasi-ams-01.jpg','Cooperative application records',1,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(26,5,'projects/gallery/manajemen-koperasi-ams-02.jpg','Member and financing detail',2,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(27,5,'projects/gallery/manajemen-koperasi-ams-03.jpg','Insurance and member information',3,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(28,5,'projects/gallery/manajemen-koperasi-ams-04.jpg','Application workflow timeline',4,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(29,5,'projects/gallery/manajemen-koperasi-ams-05.jpg','Printable operational report',5,'2026-12-01 04:45:44','2026-12-01 04:45:44'),(30,5,'projects/gallery/manajemen-koperasi-ams-06.jpg','General application settings',6,'2026-12-01 04:45:44','2026-12-01 04:45:44');
/*!40000 ALTER TABLE `project_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `completed_at` date DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `technology_stack` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `thumbnail_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `demo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `projects_slug_unique` (`slug`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'Latela Company Profile','latela-company-profile','Latela Hijab','Full-Stack Developer',NULL,'A responsive company profile and content management website that presents Latela’s brand story, values, milestones, CSR programs, creator community, and career opportunities.','[\"Built a responsive company profile that translates Latela\\u2019s brand identity into a clear public experience across desktop and mobile.\",\"Developed structured sections for company commitments, milestones, scholarship and CSR initiatives, creators, and career opportunities.\",\"Implemented an admin dashboard for managing homepage content, site identity, career information, and creator program content.\",\"Added reusable content controls so the team can update key pages without changing application code.\"]','[\"Laravel\",\"PHP\",\"MySQL\",\"Tailwind CSS\",\"JavaScript\"]','projects/thumbnails/I5E8eyRngy0T2wP2Q66wVvyNtkz3VuHCf47jlE1E.webp',NULL,NULL,1,1,1,'2026-12-01 04:45:43','2026-12-01 07:30:58'),(2,'Arshi Technical Company Profile','arshi-technical-company-profile','PT. Arshi Technical Solution','Full-Stack Developer',NULL,'A premium company profile and CMS for PT. Arshi Technical Solution, showcasing interior, furniture, and construction services, product collections, portfolio, testimonials, and consultation channels.','[\"Designed and developed a premium responsive company profile aligned with Arshi\\u2019s interior and furniture visual identity.\",\"Created service, product, portfolio, testimonial, about, and contact experiences with clear conversion paths.\",\"Built an admin workspace for managing products, categories, services, portfolio items, testimonials, and company information.\",\"Integrated configurable website settings so business content can be maintained from one dashboard.\"]','[\"Laravel\",\"PHP\",\"MySQL\",\"Tailwind CSS\",\"JavaScript\"]','projects/thumbnails/1uTYOFp1nVFrT6QcRsF7k0muOZl28v8TSqYsECdT.webp',NULL,NULL,1,1,2,'2026-12-01 04:45:44','2026-12-01 07:31:16'),(3,'Shipping Management','shipping-management','PT. Pelnas Wibowo Bersaudara','Full-Stack Developer',NULL,'An integrated shipping operations platform for managing vessels, clients, projects, estimates, procurement, warehouse activity, finance, maintenance, crew, documents, and operational reporting.','[\"Centralized vessel and shipping project data across clients, estimates, procurement, warehouse, finance, and maintenance workflows.\",\"Built operational dashboards for invoice status, document expirations, vessel availability, and active voyages.\",\"Implemented structured modules for boat crews, agents, inventory movement, stock opname, payment requests, and project costs.\",\"Produced printable reports and company documents to support daily operations and management review.\"]','[\"CodeIgniter\",\"PHP\",\"MySQL\",\"Bootstrap\",\"JavaScript\"]','projects/thumbnails/0rHa4opbup85aKGDwv6Oj5K7KZPfWZwjnAgy1Sen.webp',NULL,NULL,1,1,3,'2026-12-01 04:45:44','2026-12-01 07:31:44'),(4,'Manajemen Koperasi KAS','manajemen-koperasi-kas','Koperasi KAS','Full-Stack Developer',NULL,'A cooperative credit management system that tracks member applications, funding limits, document verification, approvals, insurance, custody, collections, financial activity, and branch transfers.','[\"Built an operational dashboard that summarizes credit applications, funding limits, document status, and monthly trends.\",\"Developed workflows for member submissions, document verification, insurance, custody, collections, and credit approval stages.\",\"Added timeline views and status tracking so teams can monitor each application from submission through disbursement.\",\"Implemented user, role, branch, funding bank, and application configuration for controlled day-to-day operations.\"]','[\"CodeIgniter\",\"PHP\",\"MySQL\",\"Bootstrap\",\"JavaScript\"]','projects/thumbnails/45zNM5SuHS2wOqyoqqlywHDDNr9uLxI5fLK54Qwg.webp',NULL,NULL,0,1,4,'2026-12-01 04:45:44','2026-12-01 07:32:12'),(5,'Manajemen Koperasi AMS','manajemen-koperasi-ams','Asia Madani Sejahtera','Full-Stack Developer',NULL,'A cooperative credit management platform for high-volume member applications, financing limits, document workflows, approvals, collections, insurance, custody, and operational reporting.','[\"Created a centralized dashboard for monitoring application volume, approved financing, successful mutations, document completeness, and monthly performance.\",\"Implemented detailed member application records with credit, insurance, custody, collection, and disbursement workflows.\",\"Built status timelines and assignment views to help operational teams coordinate reviews and approvals.\",\"Added reporting, configuration, and role management features to support scalable cooperative operations.\"]','[\"CodeIgniter\",\"PHP\",\"MySQL\",\"Bootstrap\",\"JavaScript\"]','projects/thumbnails/8TNqzV3hRRCucxOXx43fEOOeCRqUUD1zjuRTXtxD.webp',NULL,NULL,0,1,5,'2026-12-01 04:45:44','2026-12-01 07:32:42');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `sessions_user_id_index` (`user_id`) USING BTREE,
  KEY `sessions_last_activity_index` (`last_activity`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('1kPksi29nZHwHqUEGEWZOKJHEwOxjIIpLRJDez6p',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOU14eHQ3QmVyUll0bExjeU9icnFLY0tBWUNVc0RVOVpqWFpIaXRDVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbiI7czo1OiJyb3V0ZSI7czoxNToiYWRtaW4uZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNWJlNTI0YjBjMzc4NWEzMWQzZTgzOGNmN2YxNjU1MTZmMTRmMzFlOTBkOGE0M2ZlOTM0YWNiOGFlNjdkYzg2ZSI7fQ==',1796110152),('6sKoyOqCCqvC0UzwMXkN1tDkT63jgDRxhdeB60oC',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26300; en-US) PowerShell/7.6.9','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiWDdiOWk0SGx3VDB0aGhET0VRcng4ZEtocFpRbU1aQkhBMkY2Y0RxaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbiI7czo1OiJyb3V0ZSI7czoxNToiYWRtaW4uZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNWJlNTI0YjBjMzc4NWEzMWQzZTgzOGNmN2YxNjU1MTZmMTRmMzFlOTBkOGE0M2ZlOTM0YWNiOGFlNjdkYzg2ZSI7fQ==',1796110116),('iCeyujzQceW2qqGfN57MjXp3xD69idpFQpZge2Pp',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26300; en-US) PowerShell/7.6.9','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSUpXQW1Jbnk2Z0FyMzA3ZWVzMzJ4Zk1NNXFIaTc0eXdSbHhEdXpnZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1796110072),('smFKPvmL9xkzlzQpAnTgzvrMplQ8qTaiUWENOryE',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUzJHcDRha2cyOXRleVdCWk9LbWRKdHF0a3p2MVVsYUNHakhhNTBueiI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNWJlNTI0YjBjMzc4NWEzMWQzZTgzOGNmN2YxNjU1MTZmMTRmMzFlOTBkOGE0M2ZlOTM0YWNiOGFlNjdkYzg2ZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9wcm9qZWN0cy9sYXRlbGEtY29tcGFueS1wcm9maWxlL2ltYWdlcyI7czo1OiJyb3V0ZSI7czoyNzoiYWRtaW4ucHJvamVjdHMuaW1hZ2VzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1796110365);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `settings_key_unique` (`key`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'resume_pdf_path','resume/ilham-ramadhan-cv.pdf','file','resume','2026-11-26 08:56:13','2026-11-26 08:56:13'),(2,'site_name','Ilham Ramadhan','text','general','2026-11-30 05:58:57','2026-11-30 05:58:57'),(3,'site_initials','IR','text','general','2026-11-30 05:58:57','2026-11-30 05:58:57'),(4,'site_tagline','Building dependable web products that turn complex operational needs into clear, useful experiences.','text','general','2026-11-30 05:58:57','2026-11-30 05:58:57'),(5,'footer_note','Designed and built with Laravel.','text','general','2026-11-30 05:58:57','2026-11-30 05:58:57'),(6,'contact_recipient_email','ilhamramadhqn@gmail.com','text','general','2026-11-30 05:58:57','2026-11-30 05:58:57');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `skills`
--

DROP TABLE IF EXISTS `skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `skills` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `skills`
--

LOCK TABLES `skills` WRITE;
/*!40000 ALTER TABLE `skills` DISABLE KEYS */;
INSERT INTO `skills` VALUES (1,'PHP','programming_language','Advanced',1,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(2,'JavaScript','programming_language','Advanced',2,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(3,'HTML','programming_language','Advanced',4,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(4,'CSS','programming_language','Advanced',5,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(5,'Laravel','framework','Advanced',6,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(6,'CodeIgniter','framework','Advanced',7,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(7,'Node.js','framework','Advanced',8,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(8,'Express.js','framework','Advanced',9,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(9,'MySQL','database',NULL,10,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(10,'SQLServer','database',NULL,12,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(11,'Git','tool',NULL,13,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(12,'Docker','tool',NULL,14,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(13,'Termius','tool',NULL,15,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(14,'Navicat','tool',NULL,16,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(15,'IBM Rational Rose','tool',NULL,17,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(16,'Microsoft Office','tool',NULL,18,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(17,'Adobe','tool',NULL,19,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(18,'CorelDRAW','tool',NULL,20,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(19,'Postgree','database',NULL,11,1,'2026-11-26 08:56:13','2026-11-30 05:57:37'),(20,'TypeScript','programming_language','Advance',3,1,'2026-11-30 05:52:56','2026-11-30 05:57:37'),(21,'Vue.js','framework','Advanced',21,1,'2026-11-30 05:53:25','2026-11-30 05:53:25'),(22,'Tailwind CSS','programming_language','Advance',22,1,'2026-11-30 05:55:51','2026-11-30 05:55:51');
/*!40000 ALTER TABLE `skills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `social_links`
--

DROP TABLE IF EXISTS `social_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `social_links` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `social_links`
--

LOCK TABLES `social_links` WRITE;
/*!40000 ALTER TABLE `social_links` DISABLE KEYS */;
INSERT INTO `social_links` VALUES (1,'LinkedIn','ilhamramadhqn','https://www.linkedin.com/in/ilhamramadhqn',1,1,'2026-11-26 08:56:13','2026-11-26 08:56:13'),(2,'GitHub','ilhamramadhqn','https://github.com/ilhamramadhqn',2,1,'2026-11-26 08:56:13','2026-11-26 08:56:13');
/*!40000 ALTER TABLE `social_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `users_email_unique` (`email`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ilham Ramadhan','ilhamramadhqn@gmail.com',NULL,'$2y$12$n95tgE4hjb2MvDZLkP4CJub3ExuLiTVM53NoZVmG/8Qq1Au2m1gLS',1,'sIw9CpLFT0UcIjdWb2zsQyXAbKV3tgJslPhJSLs3OW5iYz3ATvp5KLrnWUiW','2026-11-26 08:56:13','2026-11-26 08:56:13');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'resume_portfolio'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-01 14:33:41
