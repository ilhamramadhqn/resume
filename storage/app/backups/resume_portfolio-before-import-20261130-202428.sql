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
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('ilham-ramadhan-portfolio-cache-356a192b7913b04c54574d18c28d46e6395428ab','i:1;',1786531800),('ilham-ramadhan-portfolio-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer','i:1786531800;',1786531800);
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
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificates`
--

LOCK TABLES `certificates` WRITE;
/*!40000 ALTER TABLE `certificates` DISABLE KEYS */;
INSERT INTO `certificates` VALUES (1,'TOEFL','English Proficiency Certification',NULL,NULL,NULL,1,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(2,'TOEIC','English Proficiency Certification',NULL,NULL,NULL,2,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(3,'Database Administration Fundamentals','Microsoft',NULL,NULL,NULL,3,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(4,'MikroTik Certified Network Associate (MTCNA)','MikroTik',NULL,NULL,NULL,4,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(5,'Java Programming Fundamentals','Oracle',NULL,NULL,NULL,5,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(6,'Pelatihan Peningkatan Kemampuan Kewirausahaan Pemuda Tingkat Provinsi Jawa Barat','DISPORA Jawa Barat',NULL,NULL,NULL,6,1,'2026-07-17 10:50:59','2026-07-17 10:50:59');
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
  `coursework` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`coursework`)),
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `educations`
--

LOCK TABLES `educations` WRITE;
/*!40000 ALTER TABLE `educations` DISABLE KEYS */;
INSERT INTO `educations` VALUES (1,'Institut Teknologi Nasional','Bandung, Indonesia','Bachelor','Informatics',2021,2024,3.52,'[\"Algorithms\",\"Machine Learning\",\"Data Mining\",\"Data Science\"]',1,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(2,'Institut Digital Ekonomi LPKIA','Bandung, Indonesia','Diploma','Information Systems',2017,2020,3.59,'[\"Algorithms\",\"Data Structures\",\"Clean Code & Design Pattern\",\"Object-Oriented Programming\",\"Database\"]',2,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(3,'SMA Negeri 1 Majalaya','Kabupaten Bandung, Indonesia','High School','Mathematics and Natural Sciences',2014,2017,NULL,'[\"Mathematics\",\"Physics\",\"Chemistry\",\"Biology\"]',3,1,'2026-07-17 10:50:59','2026-07-17 10:50:59');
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
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`description`)),
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `experiences`
--

LOCK TABLES `experiences` WRITE;
/*!40000 ALTER TABLE `experiences` DISABLE KEYS */;
INSERT INTO `experiences` VALUES (1,'PT. Hardan Teknologi Integra','Bandung, Indonesia','IT Developer','Full-time','2023-09-01',NULL,1,'[\"Develop and maintain full-stack web applications for shipping management, shipbuilding management, and cooperative systems using CodeIgniter.\",\"Design and implement end-to-end modules based on client business requirements, from database design to frontend delivery.\",\"Translate client customization requests into scalable technical solutions and propose system improvements.\",\"Perform bug fixing, debugging, performance optimization, estimation, planning, quality testing, deployment, and production maintenance.\"]',1,1,'2026-07-17 10:50:59','2026-07-17 11:36:21'),(2,'CV. Tirta Haderi','Bandung, Indonesia','Full-Stack Developer','Part-time','2022-01-01','2023-02-01',0,'[\"Developed a blog feature with dynamic site rendering to improve web performance.\",\"Configured frontend reporting and monitoring to improve website quality.\",\"Created promotional content for social media and e-commerce channels.\",\"Proposed solutions to identified business problems and coordinated quality testing activities.\"]',2,1,'2026-07-17 10:50:59','2026-07-17 11:36:21'),(3,'PT Pos Indonesia (Persero)','Bandung, Indonesia','Web Platform Engineer','Internship','2020-02-01','2020-04-01',0,'[\"Entered employee assessment data and reported data-entry error records.\",\"Assisted with prospective employee assessments.\",\"Monitored and inspected the company application and proposed corrective improvements.\"]',3,1,'2026-07-17 10:50:59','2026-07-17 11:36:21'),(4,'Bandung Creative Hub','Bandung, Indonesia','Full-Stack Developer','Internship','2019-09-01','2019-11-01',0,'[\"Helped brainstorm, design, develop, test, deploy, and launch backend features for a scheduling information system across four teams.\",\"Assisted software testing and maintained SQL stored procedures.\",\"Wrote technical content for the company website.\"]',4,1,'2026-07-17 10:50:59','2026-07-17 11:36:21');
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
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles`
--

LOCK TABLES `profiles` WRITE;
/*!40000 ALTER TABLE `profiles` DISABLE KEYS */;
INSERT INTO `profiles` VALUES (1,'Ilham Ramadhan','IT Developer & Full-Stack Developer','Information Systems graduate and Informatics alumnus with hands-on experience building full-stack web applications, enterprise systems, and responsive digital products.','I am an Information Systems graduate from Institut Digital Ekonomi LPKIA (GPA 3.59) and an Informatics graduate from Institut Teknologi Nasional Bandung (GPA 3.52). I enjoy learning new things, taking on technical challenges, and collaborating with teams to solve real business problems. My professional focus is programming, application development, system architecture, and dependable project delivery.','ilhamramadhqn@gmail.com','+62 898 8401 498','Kabupaten Bandung, Indonesia','Bandung','profile/NIcJLH7AlaZv4X02oTMkyQjrrboPYYGWVLeciEbP.png','Portfolio of Ilham Ramadhan, an IT Developer and Full-Stack Developer based in Bandung, Indonesia.',1,'2026-07-17 10:50:59','2026-07-17 11:11:39');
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
  PRIMARY KEY (`id`),
  KEY `project_images_project_id_foreign` (`project_id`),
  CONSTRAINT `project_images_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_images`
--

LOCK TABLES `project_images` WRITE;
/*!40000 ALTER TABLE `project_images` DISABLE KEYS */;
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
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`description`)),
  `technology_stack` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technology_stack`)),
  `thumbnail_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `demo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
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
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('181hNKMxnnbfZSaJJRp1sOCLQj4ylAVT2AWVtJ8f',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoieW1kTzFtaURaRGlIMk12Mkd3dEc0MXVRZHZGZ0RZa2tOaEJwVTlCbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9jb250YWN0IjtzOjU6InJvdXRlIjtzOjc6ImNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1786531730),('2aEuboOY1H8FDtWL2nqIOgxT10vz3fcA26JZT40d',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQzVWNTlXOXZER3h6cjJ4R0Njdk42Yk4xNUV3eXhtVUtHT0hyWjVNRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9mYXZpY29uLnN2ZyI7czo1OiJyb3V0ZSI7czo3OiJmYXZpY29uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786530245),('2VWlSxXWv1dFki5e7HcLCzo4OZLcWuqQI4bAbyGD',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoicEFWMUNWMmFsRFRoWUZyUTJvY3ZLbVk4dUxjZ1pGY2Q4emdYRm01dCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786529395),('2XeXZTzjW3n7g134EOax13eNV8JAceZHMSjrGOkn',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoienV2MEhpMXB6Z0c0ek4xd0gzU3l1RlBOeGM3dm1DbXh4Q3pxVzZDdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9leHBlcmllbmNlIjtzOjU6InJvdXRlIjtzOjEwOiJleHBlcmllbmNlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531729),('3J25xLfCqn8LEiGravJxEKS1YCiogsUjHjwaBSVt',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNUJDTmxKZ09FS1pxU2ljbFEwZzN4aFlpc1F5Wm1PSHJzVXhTUk5TUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531471),('5tkUj3hRH87wCYFA8hnd2Voi106J1cBuNLvh8i1y',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoidm1GY3MwWFo2YjBEaDRuSVU4OXJNYzdWcFpSQUt6MGdpZ2hVUTFoVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786529392),('5ukz5tEFpLqZ1TYHdhtuelMWJ6AuhxHTe5F7CvtE',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiU3NOM2ozb1p6TEhhSlExeFN1Wk91SGtUQUY2VnpSc3pXRjVXMnZRaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9jb250YWN0IjtzOjU6InJvdXRlIjtzOjc6ImNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1786529394),('6m38LBeM1XkzEQwjaAw5AQeEFNWIJIn9TgUjPHoK',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1ZzT1NtV01WblBIaTFYTUZ5eVl0OGl1aHhQTmRuQ0dlaGh0WE1odSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531912),('6NuXAD0GC3f0umhfzieHPBPZEygMDWDmBNKQxgDH',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUEV3OWlZemhubUVWdnliR1MyYVRoU3BJcXAyVzIyRVVwY0c3ckFONiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hYm91dCI7czo1OiJyb3V0ZSI7czo1OiJhYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786529393),('8Rqqf6PZF9o5j5201dkb84hUOXaQOuJh5ZPbanLW',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoidldSUmNteWQ2TUQ4QVJ4UHdvNVJWWllYNVdDOUNKZ3RYcmNoM2ZZYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786518185),('9XQOKZ68bz0XwtbWnORl3uBb2v6JADGKGRHC6uPP',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSXU4QWpRSzg2cGszWWNpQllTRDl2T01BcjFaOGR2V3piREdEdUFQTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531728),('a7xiPH6PNiKnM9gKg6vmQ5U2kdfglDUsSRFAHp2l',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiandqc2t1SUpSRnJYN0NlVmt3OUpLV3JySzRNRk5iVVB1Y2Q1SFFEViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786529394),('AAYckAINGZfK1UKJryMMluBkWHCQnrEfAu7XvVkf',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2JXTmF1VUx0RDRYMXdLd0Z1VFg3ZmxvWURpQjRtMWRiUzZxNXRsViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9za2lsbHMiO3M6NToicm91dGUiO3M6Njoic2tpbGxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531729),('BFQJOc395ZymmRWRVz2eKbzTakWQlZppe77VztNK',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiY3hBaHRaMjFJMnJ5S3lBS3hJV1BMWjc2VDV3dURIUEZCZ1FaR00zdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9leHBlcmllbmNlIjtzOjU6InJvdXRlIjtzOjEwOiJleHBlcmllbmNlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786529393),('Cau6HxW2lk76RBAwqc80TKUhqu4SrZ2UARA9hVdK',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVGZ1c3kxS3hpZEZFMWJwUVJyUEZIOE5oU2lGR2EwY0ZDeHVpdG5UQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9leHBlcmllbmNlIjtzOjU6InJvdXRlIjtzOjEwOiJleHBlcmllbmNlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786522712),('dHsUojgsflJmYgCmiSBi6Fsv4CU68Yxc0BLWr990',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiS2YwNlN1T3JielhqNTJzMnBhdnFXVTB3YThJY3VGRmxHY0gyT0xpUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hYm91dCI7czo1OiJyb3V0ZSI7czo1OiJhYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786522712),('Eh5PHORAPEwGqCJr18iCfZ93etsgqvtJ3Jz5tBVK',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSm5hazBESzhGaWlFUlBkN1B3ZkRzYVBiWHUxQVB6ZWdKbEpVcmJaUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786522713),('EOiEB0Pt1YPKywrW4yXSjeQ0JC3A00drHC0jBddG',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/1.28929.0 Chrome/148.0.7778.280 Electron/42.7.0 Safari/537.36 MSIX','YTozOntzOjY6Il90b2tlbiI7czo0MDoiR2xabDN2ejhocWpnTFQySEJzdVBVME9QOHJNcnR1U2p5bzRiOXpJSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531918),('fPQWjd6ujuZOU2lq6jnfFKfkgF8xLkKh5ULjS2m8',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMkZvZURFaW01bU5NYU93ZzM3NWFYTno3OWRpSEZqQ0VDMzVkd3cwdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9mYXZpY29uLnN2ZyI7czo1OiJyb3V0ZSI7czo3OiJmYXZpY29uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786530245),('Hgfqbu11a1g7opyBg27BTytD304mdLEQbrzq134F',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiS1c2cnMzdUxwZHRZcmVlakZIRE1YbjV4VHk0ZUFCWXp5TFhERFpyViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786522712),('hgV1UDQvzFF9qGNF9FjxUDefI1nkuUkKtpQzANN3',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOU5nY0dyM1FhRmw1SlgxQUFyS3I3RjRQc2dQM0I2b1FxbzNRWkJycSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9wb3J0Zm9saW8iO3M6NToicm91dGUiO3M6MTU6InBvcnRmb2xpby5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786522712),('HTHdfvGUMPTS6QwIM1LqUg3DGN8iVCDfz8wXclDo',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSHJNYW1MTWRTeXpuczNFR0t2eTljeWZaWEltSXZlRWNCUTB2Zkg4UyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9jb250YWN0IjtzOjU6InJvdXRlIjtzOjc6ImNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1786522713),('hUV12Vxwletwb7CF366PLIU6WmDAIBiRJaB3SPdz',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSXM2d3lwQ3J1UnB1cGpTSERwekRNQmJhZEoxSWplNnJ0Y3ZmOXdkRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786529394),('i4MsOY6WkEuhHUSZweMJ7v8eUcNPE0KNX1cBl98h',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiYlZVdXJnQW9GMkhjdnNLOHJvQVZ0RWNDS3QwMm92Ykc2U0xKMFhudSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531470),('IM669NQuYfx56Egxn35Bq3vqJWTRdJp8ayY9pgLi',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoibFoyMmJjR2ZYZGF5Y1lIMWU1N0xxQ3lLaEkyVVlKMHZFWDhObVMxbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9leHBlcmllbmNlIjtzOjU6InJvdXRlIjtzOjEwOiJleHBlcmllbmNlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786530807),('iP0PlM1TZ16bahomZhFsvTsrN7CqVzR4DKSXjtIv',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWFVUVWZKWWRvdUwwd3E4MTM5RVBjc0JMVTVkdms4ZlZORldvZFZNdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531479),('kAjymFVWduGJp9Ab41SeLwqO14plWcIplw648WPv',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoidEdaNHphWW5JekFwWXhVVDNVMnNyTmhDM1ZiSnhVNFh6UlJoUnJnYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1796045061),('lRycwcAOVC6iUSz48nSeEnDinkAqMsGPDdd0Iloq',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/1.28929.0 Chrome/148.0.7778.280 Electron/42.7.0 Safari/537.36 MSIX','YTozOntzOjY6Il90b2tlbiI7czo0MDoic2pOVjIyenFWT2JqdW9FSUN6bFhpVjVGdDNzQjh1MUl3Y08wV0Y3MSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9mYXZpY29uLnN2ZyI7czo1OiJyb3V0ZSI7czo3OiJmYXZpY29uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786516737),('MCa5Qs0ydfet6xgltauERBOqAkMqm9RmMKqxHubs',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSFpjMGNkWHdIWVZHMUFNRjlodmtKY0dMWlpydGV6NFRjWmJrMUtpNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9jZXJ0aWZpY2F0ZXMiO3M6NToicm91dGUiO3M6MTI6ImNlcnRpZmljYXRlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786531729),('mD2WMOQfMlJN1SJ0g4GWOmvd5AssQkTabwI2QU22',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26300; en-US) PowerShell/7.6.9','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNUJyVGtTc0xtT1p1VUs0NE51MGNXTjJobXVNNTg5TGpyOEdrYlVSRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1796044850),('Mte1nVQnZhLl0CIJwRny7SvaVzShqGqR105qbTJh',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/1.28929.0 Chrome/148.0.7778.280 Electron/42.7.0 Safari/537.36 MSIX','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWWJXTjY5U3pxOXRpZ29oaGpkMEE3T3llZUJtdE9HcWF2dGtQd1A5OSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9mYXZpY29uLnN2ZyI7czo1OiJyb3V0ZSI7czo3OiJmYXZpY29uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786530543),('MzYlxqlN5APYf4P6xlNuRXxpCCscjdft8fF8Odqx',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWk3dG9mRzdOdTJWajBKWld5b2t1R3Vpb3d1Q2I2N1IzS1BzY2lYeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786531730),('niybI0OLKgcRRSnPYWz7mXnkxOlkhBihf9AwJD59',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoidDY1T3BSb2hCSmNYR25IRWV4RTJFelRLTHh2OUxFb1hFR2lVcXlRcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531479),('NQxPpVSFiDCCkhpVnIzMdnkV44sL0xAxWFtKO4Rg',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiaGI1Zk12TVU0NnhhUzZpeVBBOFprWFo1c0c2VHJrQWJQckpaUG41VSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9wb3J0Zm9saW8iO3M6NToicm91dGUiO3M6MTU6InBvcnRmb2xpby5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786529393),('nv3N00vdjspaOimpbWmlgLsfOq3JIvMSghhIhHsz',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUVpkOWROaGpLS3hwWlJrUVdZQWNINm5UNnZBRU90bzhCVklHcTl5QyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786522714),('Nyx91lmaGFLYWSnsU9QeRninmzdScfXlZloCHZ9H',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNlZLRkV2QVNXZWhobjNoQ1k0TUY1WXE3NUE4bHU5S2hUZkFjekI4QyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9wb3J0Zm9saW8iO3M6NToicm91dGUiO3M6MTU6InBvcnRmb2xpby5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786531729),('o2Ze9XNsXweCAGfzAUWMzqvjEzzqcafwQq6pu4Mr',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiY3JtZUdKSkNNMXdhdHdFc3RBVDIybnhDZzhkalJsZWdOdU1sWWFaQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9jZXJ0aWZpY2F0ZXMiO3M6NToicm91dGUiO3M6MTI6ImNlcnRpZmljYXRlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786529394),('OgMRByaGKornLTo7NjyXX8IW5Ow81Ol8GAWS8pBj',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiY3BRalFmUGN3R1hqY3R5RHlwSTVBR0dXUHA5aFc0a3FnU2ZoZ1hlMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAxMS9wb3J0Zm9saW8iO3M6NToicm91dGUiO3M6MTU6InBvcnRmb2xpby5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjllZGE1N2QyNGMyNjRkOGE2NTI3ZDA5YWMzM2RiNmZjYTNiYTg4NGRiMTJjMTdhZWQzZGEwZGVlNTBmYTExMWUiO30=',1786532089),('P25HJBNI8w9AeQmTjymNcgfK6HRjU3ls4AYqLlQr',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoibERIRk9yN0pkRXVHaTdablN1NGxoVFRSclhzaVQ3emxXQWpkQ2JCZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786531487),('p274p3cBHnPrap737m31nkuhoebTylg0NiaHLqv5',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNGJ3QVExdUk3dTJ3MUlKckVhQTNKVVFZWVhndU5MWDZBcm9waTdZTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAxMS9za2lsbHMiO3M6NToicm91dGUiO3M6Njoic2tpbGxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786549349),('poD52caRPdn7ZD97p9wX8M7CEhBYGGW2AI6wak2K',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiT3pydE55MjYwdlJ0ekVZNDRrcnlZZ0p5RFlUaWFuZTBjYVBIMHFIQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786522714),('s0LWTjRBwY8ZzBiVGTaCEeSXWqpPPl0k5iCPTmho',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOVBmRWNjWGJudXlUS0NJMGlZZTZ1Nm9PcFFLc01CNkw4RTZsNEc4cCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9jZXJ0aWZpY2F0ZXMiO3M6NToicm91dGUiO3M6MTI6ImNlcnRpZmljYXRlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786522713),('sMDJ0IrUIGnr2KX8rmyipUIpM57YWj9kxFFXX5Uj',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoia09aVUgxajJ3d3FmUU0yS0ZaOTlYMzVRSkxxZUtTRmhNNkZBd2lwSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786549171),('sqwA2WuX3jBjZpdtQpFGjuFaev37A73gj4DRsKHN',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQWUxYW11VzBRZWJvVFZsaktnUkt2TnNnckJCQjI2R3FTcFlXVUZlNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hZG1pbi9zZXR0aW5ncyI7czo1OiJyb3V0ZSI7czoxOToiYWRtaW4uc2V0dGluZ3MuZWRpdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjllZGE1N2QyNGMyNjRkOGE2NTI3ZDA5YWMzM2RiNmZjYTNiYTg4NGRiMTJjMTdhZWQzZGEwZGVlNTBmYTExMWUiO30=',1786516671),('tGuXzffYvLvsYpgeZ3XQ287SiBnM2B3EqjPdHiyx',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoia3JWSmVIOEIzTFFpRUEyeFVhMjJkTE1JWnBPaHVCRnloYWVrNjdjOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9wb3J0Zm9saW8iO3M6NToicm91dGUiO3M6MTU6InBvcnRmb2xpby5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786552570),('vp2EnRceIPwX46xSqjaEP4WLokysIeRgqzeJVACS',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNDZHdENFa1JIZFhjaTM1QVZsb2JtRlZtaGNtcU1xVWZQTmZtbVFNSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9za2lsbHMiO3M6NToicm91dGUiO3M6Njoic2tpbGxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786529393),('w9sBT6DfllWXp7cmwkCR9BeceDxXrYHqmjyYmhsG',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTXBQWXlVWkF3QWIybHJmaDZja3NHbjM5RWhVNGtFenF0bUdhclhDTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786518172),('wVJL1OQdZOr3uEkSnR21LS6dr4gerropHnS0y30u',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNDlvc05FaGs3R2pUNVFSeUxNcHRWcnRFVDNocWljVVRSdm1FSllHbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9za2lsbHMiO3M6NToicm91dGUiO3M6Njoic2tpbGxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786522713),('wzgPCIw1ds4N14omrktanom7rHI7YVItYAytdpns',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMjJPM0xYS2k5QmZGRGF4TkM2ZjJ3ekZVTmxXZVB1NXN3bnphU2RRVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9mYXZpY29uLnN2ZyI7czo1OiJyb3V0ZSI7czo3OiJmYXZpY29uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1796044852),('YW9Qh5DVyr7DdZOLBP9xY8U1chgmPBJrVSQ038kr',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiaE9jMnVMaHRyNHVTQm1VS0JneGh0NDg3TUg4TDFMU1JqVXM4Wk03QyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9hYm91dCI7czo1OiJyb3V0ZSI7czo1OiJhYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786531728),('zH1w1lbtOhBk0ReSIfNlDwKGpOl99YXtAstmmTKV',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiODJxQmJIeUwyV3o1RVkySFd3T2dzQVBOU2hMRjJHZUx1Ym5ueGJ2biI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMS9jb250YWN0IjtzOjU6InJvdXRlIjtzOjc6ImNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1786518186),('zVGhBvPeUMCwLfNRahEPox3F86r5zSaqdgpg3zse',NULL,'127.0.0.1','curl/8.16.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoidTBYM2UzN0M4WTVTeG11M3hZMVBtd1UySHB0ZXdnSzBQVUJuQ1hQaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAxMSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1786518171);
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
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'resume_pdf_path','resume/ilham-ramadhan-cv.pdf','file','resume','2026-07-17 10:50:59','2026-07-17 10:50:59');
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `skills`
--

LOCK TABLES `skills` WRITE;
/*!40000 ALTER TABLE `skills` DISABLE KEYS */;
INSERT INTO `skills` VALUES (1,'PHP','programming_language','Advanced',1,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(2,'JavaScript','programming_language','Advanced',2,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(3,'HTML','programming_language','Advanced',3,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(4,'CSS','programming_language','Advanced',4,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(5,'Laravel','framework','Advanced',5,1,'2026-07-17 10:50:59','2026-07-18 09:02:38'),(6,'CodeIgniter','framework','Advanced',6,1,'2026-07-17 10:50:59','2026-07-18 09:02:34'),(7,'Node.js','framework','Advanced',7,1,'2026-07-17 10:50:59','2026-07-18 09:02:47'),(8,'Express.js','framework','Advanced',8,1,'2026-07-17 10:50:59','2026-08-12 10:37:19'),(9,'MySQL','database',NULL,9,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(10,'SQLServer','database',NULL,10,1,'2026-07-17 10:50:59','2026-08-12 10:37:00'),(11,'Git','tool',NULL,11,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(12,'Docker','tool',NULL,12,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(13,'Termius','tool',NULL,13,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(14,'Navicat','tool',NULL,14,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(15,'IBM Rational Rose','tool',NULL,15,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(16,'Microsoft Office','tool',NULL,16,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(17,'Adobe','tool',NULL,17,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(18,'CorelDRAW','tool',NULL,18,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(19,'Postgree','database',NULL,19,1,'2026-07-18 09:02:12','2026-07-18 09:02:21');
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `social_links`
--

LOCK TABLES `social_links` WRITE;
/*!40000 ALTER TABLE `social_links` DISABLE KEYS */;
INSERT INTO `social_links` VALUES (1,'LinkedIn','ilhamramadhqn','https://www.linkedin.com/in/ilhamramadhqn',1,1,'2026-07-17 10:50:59','2026-07-17 10:50:59'),(2,'GitHub','ilhamramadhqn','https://github.com/ilhamramadhqn',2,1,'2026-07-17 10:50:59','2026-07-17 10:50:59');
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
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ilham Ramadhan','ilhamramadhqn@gmail.com',NULL,'$2y$12$groekxzNJcwCUpBjE1woZ.jtCG3RXrn7jlXAk69V.7zbjr4tm7PMi',1,NULL,'2026-07-17 10:50:59','2026-08-12 05:09:42');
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

-- Dump completed on 2026-11-30 20:24:28
