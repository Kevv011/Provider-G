-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: provider_g
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `attribute_changes` json DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB AUTO_INCREMENT=189 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES (168,'catalog','created','App\\Models\\OrganizationalUnit',31,'created','App\\Models\\User',105,'{\"attributes\": {\"code\": \"EXA1\", \"name\": \"Unidad EJEMPLO 1\", \"is_active\": true}}','[]','2026-12-05 05:49:52','2026-12-05 05:49:52'),(169,'purchase_plans','created','App\\Models\\PurchasePlan',21,'created','App\\Models\\User',108,'{\"attributes\": {\"status\": \"draft\", \"fiscal_year\": 2027, \"submitted_at\": null, \"organizational_unit_id\": 28}}','[]','2026-12-05 05:52:47','2026-12-05 05:52:47'),(170,'purchase_plans','created','App\\Models\\PurchasePlanItem',6,'created','App\\Models\\User',108,'{\"attributes\": {\"quantity\": 25, \"product_id\": 14, \"unit_price\": \"1.50\", \"purchase_plan_id\": 21}}','[]','2026-12-05 05:53:29','2026-12-05 05:53:29'),(171,'purchase_plans','created','App\\Models\\PurchasePlanItem',7,'created','App\\Models\\User',108,'{\"attributes\": {\"quantity\": 100, \"product_id\": 13, \"unit_price\": \"2.00\", \"purchase_plan_id\": 21}}','[]','2026-12-05 05:53:44','2026-12-05 05:53:44'),(172,'purchase_plans','updated','App\\Models\\PurchasePlanItem',7,'updated','App\\Models\\User',108,'{\"old\": {\"quantity\": 100, \"unit_price\": \"2.00\"}, \"attributes\": {\"quantity\": 75, \"unit_price\": \"4.00\"}}','[]','2026-12-05 05:54:02','2026-12-05 05:54:02'),(173,'purchase_plans','updated','App\\Models\\PurchasePlan',21,'updated','App\\Models\\User',108,'{\"old\": {\"status\": \"draft\", \"submitted_at\": null}, \"attributes\": {\"status\": \"submitted\", \"submitted_at\": \"2026-12-04T23:54:12.000000Z\"}}','[]','2026-12-05 05:54:12','2026-12-05 05:54:12'),(174,'purchase_plans','created','App\\Models\\PurchasePlan',22,'created','App\\Models\\User',108,'{\"attributes\": {\"status\": \"draft\", \"fiscal_year\": 2028, \"submitted_at\": null, \"organizational_unit_id\": 28}}','[]','2026-12-05 05:55:01','2026-12-05 05:55:01'),(175,'purchase_plans','deleted','App\\Models\\PurchasePlan',22,'deleted','App\\Models\\User',108,'{\"old\": {\"status\": \"draft\", \"fiscal_year\": 2028, \"submitted_at\": null, \"organizational_unit_id\": 28}}','[]','2026-12-05 05:55:32','2026-12-05 05:55:32'),(176,'purchase_plans','created','App\\Models\\PurchasePlan',23,'created','App\\Models\\User',105,'{\"attributes\": {\"status\": \"draft\", \"fiscal_year\": 2027, \"submitted_at\": null, \"organizational_unit_id\": 27}}','[]','2026-12-05 05:58:14','2026-12-05 05:58:14'),(177,'users','created','App\\Models\\User',111,'created','App\\Models\\User',105,'{\"attributes\": {\"name\": \"Julio Cesar\", \"email\": \"julio.cesar@provider.com\", \"email_verified_at\": null, \"organizational_unit_id\": 28}}','[]','2026-12-05 05:59:52','2026-12-05 05:59:52'),(178,'users','updated','App\\Models\\User',111,'updated','App\\Models\\User',105,'{\"old\": {\"email_verified_at\": null}, \"attributes\": {\"email_verified_at\": \"2026-12-04T23:59:52.000000Z\"}}','[]','2026-12-05 05:59:52','2026-12-05 05:59:52'),(179,'purchase_plans','created','App\\Models\\PurchasePlan',27,'created','App\\Models\\User',105,'{\"attributes\": {\"status\": \"draft\", \"fiscal_year\": 2027, \"delivered_at\": null, \"submitted_at\": null, \"organizational_unit_id\": 27}}','[]','2026-12-05 06:16:47','2026-12-05 06:16:47'),(180,'purchase_plans','created','App\\Models\\PurchasePlanItem',8,'created','App\\Models\\User',105,'{\"attributes\": {\"quantity\": 25, \"product_id\": 14, \"unit_price\": \"2.50\", \"purchase_plan_id\": 23}}','[]','2026-12-05 06:17:16','2026-12-05 06:17:16'),(181,'purchase_plans','created','App\\Models\\PurchasePlanItem',9,'created','App\\Models\\User',105,'{\"attributes\": {\"quantity\": 15, \"product_id\": 29, \"unit_price\": \"4.00\", \"purchase_plan_id\": 23}}','[]','2026-12-05 06:17:26','2026-12-05 06:17:26'),(182,'purchase_plans','updated','App\\Models\\PurchasePlan',23,'updated','App\\Models\\User',105,'{\"old\": {\"status\": \"draft\", \"submitted_at\": null}, \"attributes\": {\"status\": \"submitted\", \"submitted_at\": \"2026-12-05T00:17:29.000000Z\"}}','[]','2026-12-05 06:17:29','2026-12-05 06:17:29'),(183,'purchase_plans','created','App\\Models\\PurchasePlanItem',10,'created','App\\Models\\User',105,'{\"attributes\": {\"quantity\": 500, \"product_id\": 15, \"unit_price\": \"0.50\", \"purchase_plan_id\": 27}}','[]','2026-12-05 06:17:59','2026-12-05 06:17:59'),(184,'purchase_plans','updated','App\\Models\\PurchasePlan',27,'updated','App\\Models\\User',105,'{\"old\": {\"status\": \"draft\", \"submitted_at\": null}, \"attributes\": {\"status\": \"submitted\", \"submitted_at\": \"2026-12-05T00:18:03.000000Z\"}}','[]','2026-12-05 06:18:03','2026-12-05 06:18:03'),(185,'purchase_plans','created','App\\Models\\PurchasePlan',28,'created','App\\Models\\User',107,'{\"attributes\": {\"status\": \"draft\", \"fiscal_year\": 2027, \"delivered_at\": null, \"submitted_at\": null, \"organizational_unit_id\": 27}}','[]','2026-12-05 06:18:44','2026-12-05 06:18:44'),(186,'purchase_plans','updated','App\\Models\\PurchasePlan',27,'updated','App\\Models\\User',106,'{\"old\": {\"status\": \"submitted\", \"delivered_at\": null}, \"attributes\": {\"status\": \"delivered\", \"delivered_at\": \"2026-12-05T00:19:21.000000Z\"}}','[]','2026-12-05 06:19:21','2026-12-05 06:19:21'),(187,'purchase_plans','updated','App\\Models\\PurchasePlan',23,'updated','App\\Models\\User',106,'{\"old\": {\"status\": \"submitted\", \"delivered_at\": null}, \"attributes\": {\"status\": \"delivered\", \"delivered_at\": \"2026-12-05T00:19:24.000000Z\"}}','[]','2026-12-05 06:19:24','2026-12-05 06:19:24'),(188,'purchase_plans','created','App\\Models\\PurchasePlan',29,'created','App\\Models\\User',105,'{\"attributes\": {\"status\": \"draft\", \"fiscal_year\": 2027, \"delivered_at\": null, \"submitted_at\": null, \"organizational_unit_id\": 29}}','[]','2026-12-05 06:39:54','2026-12-05 06:39:54');
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('provider-g-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:16:{i:0;a:4:{s:1:\"a\";i:109;s:1:\"b\";s:25:\"organizational_units.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:50;}}i:1;a:4:{s:1:\"a\";i:110;s:1:\"b\";s:27:\"organizational_units.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:50;}}i:2;a:4:{s:1:\"a\";i:111;s:1:\"b\";s:13:\"products.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:50;}}i:3;a:4:{s:1:\"a\";i:112;s:1:\"b\";s:15:\"products.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:50;}}i:4;a:4:{s:1:\"a\";i:113;s:1:\"b\";s:23:\"purchase_plans.view_all\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:50;}}i:5;a:4:{s:1:\"a\";i:114;s:1:\"b\";s:25:\"purchase_plans.manage_own\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:51;}}i:6;a:4:{s:1:\"a\";i:115;s:1:\"b\";s:21:\"purchase_plans.submit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:51;}}i:7;a:4:{s:1:\"a\";i:116;s:1:\"b\";s:12:\"reports.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:50;i:1;i:51;}}i:8;a:3:{s:1:\"a\";i:117;s:1:\"b\";s:10:\"users.view\";s:1:\"c\";s:3:\"web\";}i:9;a:3:{s:1:\"a\";i:118;s:1:\"b\";s:12:\"users.manage\";s:1:\"c\";s:3:\"web\";}i:10;a:3:{s:1:\"a\";i:119;s:1:\"b\";s:10:\"roles.view\";s:1:\"c\";s:3:\"web\";}i:11;a:3:{s:1:\"a\";i:120;s:1:\"b\";s:12:\"roles.manage\";s:1:\"c\";s:3:\"web\";}i:12;a:3:{s:1:\"a\";i:121;s:1:\"b\";s:16:\"permissions.view\";s:1:\"c\";s:3:\"web\";}i:13;a:3:{s:1:\"a\";i:122;s:1:\"b\";s:18:\"permissions.manage\";s:1:\"c\";s:3:\"web\";}i:14;a:4:{s:1:\"a\";i:123;s:1:\"b\";s:17:\"activity_log.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:50;}}i:15;a:4:{s:1:\"a\";i:124;s:1:\"b\";s:22:\"purchase_plans.deliver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:50;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:50;s:1:\"b\";s:16:\"purchasing_admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:51;s:1:\"b\";s:9:\"requester\";s:1:\"c\";s:3:\"web\";}}}',1796517128);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collection_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `conversions_disk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint unsigned NOT NULL,
  `manipulations` json NOT NULL,
  `custom_properties` json NOT NULL,
  `generated_conversions` json NOT NULL,
  `responsive_images` json NOT NULL,
  `order_column` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (1,'App\\Models\\Product',14,'e648aa2d-99f0-47f1-858f-3ca1ad6ad7ee','product_image','azucar','azucar.webp','image/webp','public','public',50328,'[]','[]','[]','[]',1,'2026-12-05 05:47:49','2026-12-05 05:47:49'),(2,'App\\Models\\Product',14,'1853712f-1cf7-4db6-a233-a7becb1366ce','product_image','azucar','azucar.jpg','image/jpeg','public','public',22483,'[]','[]','[]','[]',2,'2026-12-05 05:49:09','2026-12-05 05:49:09');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000000_create_passkeys_table',1),(5,'2025_08_14_170933_add_two_factor_columns_to_users_table',1),(6,'2026_12_04_214212_create_permission_tables',1),(7,'2026_12_04_214451_create_media_table',1),(8,'2026_12_04_215250_create_activity_log_table',1),(9,'2026_12_04_221811_create_organizational_units_table',1),(10,'2026_12_04_221812_create_products_table',1),(11,'2026_12_04_221813_create_purchase_plans_table',1),(12,'2026_12_04_221814_create_purchase_plan_items_table',1),(13,'2026_12_04_221815_add_organizational_unit_id_to_users_table',1),(14,'2026_12_05_000357_allow_multiple_purchase_plans_per_year',2),(15,'2026_12_05_000359_add_delivered_at_to_purchase_plans_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (49,'App\\Models\\User',105),(50,'App\\Models\\User',106),(51,'App\\Models\\User',107),(51,'App\\Models\\User',108),(51,'App\\Models\\User',109),(51,'App\\Models\\User',110),(51,'App\\Models\\User',111),(51,'App\\Models\\User',112);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `organizational_units`
--

DROP TABLE IF EXISTS `organizational_units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `organizational_units` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `organizational_units_name_unique` (`name`),
  UNIQUE KEY `organizational_units_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `organizational_units`
--

LOCK TABLES `organizational_units` WRITE;
/*!40000 ALTER TABLE `organizational_units` DISABLE KEYS */;
INSERT INTO `organizational_units` VALUES (27,'Dirección de Inteligencia de Políticas Económicas','DIPE',1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(28,'Dirección de Innovación y Competitividad','DIC',1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(29,'Dirección de Política Comercial','DPC',1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(30,'Dirección de Planificación y Gestión de Calidad','DPGC',1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(31,'Unidad EJEMPLO 1','EXA1',1,'2026-12-05 05:49:51','2026-12-05 05:49:51',NULL);
/*!40000 ALTER TABLE `organizational_units` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `passkeys`
--

DROP TABLE IF EXISTS `passkeys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `passkeys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credential_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credential` json NOT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passkeys_credential_id_unique` (`credential_id`),
  KEY `passkeys_user_id_index` (`user_id`),
  CONSTRAINT `passkeys_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `passkeys`
--

LOCK TABLES `passkeys` WRITE;
/*!40000 ALTER TABLE `passkeys` DISABLE KEYS */;
/*!40000 ALTER TABLE `passkeys` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=125 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (109,'organizational_units.view','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(110,'organizational_units.manage','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(111,'products.view','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(112,'products.manage','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(113,'purchase_plans.view_all','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(114,'purchase_plans.manage_own','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(115,'purchase_plans.submit','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(116,'reports.view','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(117,'users.view','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(118,'users.manage','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(119,'roles.view','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(120,'roles.manage','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(121,'permissions.view','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(122,'permissions.manage','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(123,'activity_log.view','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(124,'purchase_plans.deliver','web','2026-12-05 06:16:37','2026-12-05 06:16:37');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_of_measure` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_price` decimal(12,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (13,'CAFÉ POR LIBRA','LIBRA',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(14,'AZUCAR','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(15,'BOLSA MANILA GRANDE 12*15 UNIDAD','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(16,'CAJA DE CARTON','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(17,'CARTULINA CORRIENTE BLANCA PLIEGO','PLIEGO',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(18,'FOLDER DE GUSANO TAMAÑO OFICIO UNIDAD','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(19,'PAPEL BLANCO GRANITO RESMA','RESMA',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(20,'PAPEL BOND T/CARTA B-20 RESMA','RESMA',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(21,'CLIP #1 CAJA','CAJA',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(22,'FOLDER PLASTICO DE COLOR T. CARTA UNIDAD','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(23,'PLUMON GRUESO PERMANENTE DE 90/AZUL UNIDAD','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(24,'TIRRO DE 3/4 ROLLO','ROLLO',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(25,'TAMBOR AMARILLO P/XEROX PH6700 108R00973','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(26,'TINTA C9388A AMARILLO P/IMPRESOR HP L7590','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(27,'TONER 106R01604 NEG.ALTO R. P/IMP.XEROX 6505','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(28,'TONER P/MULTIFUNCIONAL HP M5035 Q7570A','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL),(29,'BATERIAS CR 2032','UNIDAD',NULL,1,'2026-12-05 05:46:34','2026-12-05 05:46:34',NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_plan_items`
--

DROP TABLE IF EXISTS `purchase_plan_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_plan_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_plan_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `quantity` int unsigned NOT NULL,
  `total` decimal(14,2) GENERATED ALWAYS AS ((`unit_price` * `quantity`)) STORED,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_plan_items_purchase_plan_id_product_id_unique` (`purchase_plan_id`,`product_id`),
  KEY `purchase_plan_items_product_id_foreign` (`product_id`),
  CONSTRAINT `purchase_plan_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_plan_items_purchase_plan_id_foreign` FOREIGN KEY (`purchase_plan_id`) REFERENCES `purchase_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_plan_items`
--

LOCK TABLES `purchase_plan_items` WRITE;
/*!40000 ALTER TABLE `purchase_plan_items` DISABLE KEYS */;
INSERT INTO `purchase_plan_items` (`id`, `purchase_plan_id`, `product_id`, `unit_price`, `quantity`, `created_at`, `updated_at`) VALUES (6,21,14,1.50,25,'2026-12-05 05:53:29','2026-12-05 05:53:29'),(7,21,13,4.00,75,'2026-12-05 05:53:44','2026-12-05 05:54:02'),(8,23,14,2.50,25,'2026-12-05 06:17:16','2026-12-05 06:17:16'),(9,23,29,4.00,15,'2026-12-05 06:17:26','2026-12-05 06:17:26'),(10,27,15,0.50,500,'2026-12-05 06:17:59','2026-12-05 06:17:59');
/*!40000 ALTER TABLE `purchase_plan_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_plans`
--

DROP TABLE IF EXISTS `purchase_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_plans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organizational_unit_id` bigint unsigned NOT NULL,
  `fiscal_year` smallint unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_plans_created_by_foreign` (`created_by`),
  KEY `purchase_plans_fiscal_year_index` (`fiscal_year`),
  KEY `purchase_plans_organizational_unit_id_fiscal_year_index` (`organizational_unit_id`,`fiscal_year`),
  CONSTRAINT `purchase_plans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_plans_organizational_unit_id_foreign` FOREIGN KEY (`organizational_unit_id`) REFERENCES `organizational_units` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_plans`
--

LOCK TABLES `purchase_plans` WRITE;
/*!40000 ALTER TABLE `purchase_plans` DISABLE KEYS */;
INSERT INTO `purchase_plans` VALUES (21,28,2027,'submitted','2026-12-05 05:54:12',NULL,108,'2026-12-05 05:52:47','2026-12-05 05:54:12'),(23,27,2027,'delivered','2026-12-05 06:17:29','2026-12-05 06:19:24',105,'2026-12-05 05:58:14','2026-12-05 06:19:24'),(27,27,2027,'delivered','2026-12-05 06:18:03','2026-12-05 06:19:21',105,'2026-12-05 06:16:47','2026-12-05 06:19:21'),(28,27,2027,'draft',NULL,NULL,107,'2026-12-05 06:18:44','2026-12-05 06:18:44'),(29,29,2027,'draft',NULL,NULL,105,'2026-12-05 06:39:54','2026-12-05 06:39:54');
/*!40000 ALTER TABLE `purchase_plans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (109,50),(110,50),(111,50),(112,50),(113,50),(116,50),(123,50),(124,50),(114,51),(115,51),(116,51);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (49,'superadmin','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(50,'purchasing_admin','web','2026-12-05 05:46:34','2026-12-05 05:46:34'),(51,'requester','web','2026-12-05 05:46:34','2026-12-05 05:46:34');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
INSERT INTO `sessions` VALUES ('BLIkpvgrAqaWCQ4ej5ORIzCYGAa2ZOvV7LxkXD2b',105,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJFcE9EZU1EejBOV3gxa2NaSkZ6NWZ6RVFmUjVSdkFSNFJuUkxOMXE5IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOltdLCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MTA1LCJwYXNzd29yZF9oYXNoX3dlYiI6ImUxMTJjNzYzMjM5YzNmMzZmZjY5OGJiNmRmMWUzYjNhNmZhNzNlN2VhMGYzOTk5NzIyYjdkOGRmNzE0YzY3MGMiLCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL3JlcG9ydHNcL3BkZj9kYXRlX2Zyb209MjAyNi0wMS0wMSZkYXRlX3RvPTIwMjYtMTItMDUmaW5jbHVkZV9kcmFmdHM9MCZvcmdhbml6YXRpb25hbF91bml0X2lkcyU1QjAlNUQ9Mjgmb3JnYW5pemF0aW9uYWxfdW5pdF9pZHMlNUIxJTVEPTI3Jm9yZ2FuaXphdGlvbmFsX3VuaXRfaWRzJTVCMiU1RD0zMCZvcmdhbml6YXRpb25hbF91bml0X2lkcyU1QjMlNUQ9Mjkmb3JnYW5pemF0aW9uYWxfdW5pdF9pZHMlNUI0JTVEPTMxIiwicm91dGUiOiJyZXBvcnRzLnBkZiJ9LCJpbmVydGlhIjpbXX0=',1796431341),('zl8Coq3hulKyi8CWLT0mOCPtRJXN0Acjz5XGpx36',106,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI0OXFWNUJDV1pCREJUOTFIZ2NWaWRiQnFEcFIxeDNKaEpBOHJSUTIxIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MTA2LCJwYXNzd29yZF9oYXNoX3dlYiI6ImZkYTQzMzM4OThhYjcyYWRjZTg2ZTQ0NTZkYjBkMWI1ZmJjZWFkNWM1ZmYxNjliNDZjNzU0NzI0ZmRmMDk3ZTUiLCJpbmVydGlhIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9wdXJjaGFzZS1wbGFucyIsInJvdXRlIjoicHVyY2hhc2UtcGxhbnMuaW5kZXgifX0=',1796430750);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organizational_unit_id` bigint unsigned DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_organizational_unit_id_foreign` (`organizational_unit_id`),
  CONSTRAINT `users_organizational_unit_id_foreign` FOREIGN KEY (`organizational_unit_id`) REFERENCES `organizational_units` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=113 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (105,'Superadministrador','superadmin@provider.com',NULL,'2026-12-05 05:46:35','$2y$12$n5.c9kUnPC9jiT2vR3.hO.tRlexAf6c972mQzLa63voTmiorbJUx.',NULL,NULL,NULL,NULL,'2026-12-05 05:46:35','2026-12-05 06:32:00'),(106,'Administrador de Compras','compras@provider.com',NULL,'2026-12-05 05:46:35','$2y$12$/RvCuv/igN2eGH6vpkicb.j5gB/Ydc/rPwbSwz6zC5Ide/4XGAUd2',NULL,NULL,NULL,NULL,'2026-12-05 05:46:35','2026-12-05 06:32:00'),(107,'Solicitante DIPE','solicitante.dipe@provider.com',27,'2026-12-05 05:46:36','$2y$12$cxbxt4vcejTtG2Pw/MeKCuDv1NRjfm.Ed3OLPcMFepXY9PV1uh28K',NULL,NULL,NULL,NULL,'2026-12-05 05:46:36','2026-12-05 06:32:01'),(108,'Solicitante DIC','solicitante.dic@provider.com',28,'2026-12-05 05:46:36','$2y$12$LogJ7nBNr7UlpmNqCraCXuYjZz84j.4ltvxil6r3TPd7ZsDl8zUga',NULL,NULL,NULL,NULL,'2026-12-05 05:46:36','2026-12-05 06:32:01'),(109,'Solicitante DPC','solicitante.dpc@provider.com',29,'2026-12-05 05:46:37','$2y$12$SAfBDOLTYodaCxXJjj1CH.3zuffe6bqMOM8gv72su3QgWV7ObYSVa',NULL,NULL,NULL,NULL,'2026-12-05 05:46:37','2026-12-05 06:32:01'),(110,'Solicitante DPGC','solicitante.dpgc@provider.com',30,'2026-12-05 05:46:37','$2y$12$tqXHad5111WqZABb9oMuUOSPs/HbG7c6ScXf6S8qWAfYYUHFy9hSe',NULL,NULL,NULL,NULL,'2026-12-05 05:46:37','2026-12-05 06:32:01'),(111,'Julio Cesar','julio.cesar@provider.com',28,'2026-12-05 05:59:52','$2y$12$gunqA6jXrUD43qPkQm6YB.afS1tMiz2cCM.dyd8lJo5C7YuYtSA9u',NULL,NULL,NULL,NULL,'2026-12-05 05:59:52','2026-12-05 05:59:52'),(112,'Solicitante EXA1','solicitante.exa1@provider.com',31,'2026-12-05 06:16:39','$2y$12$ugYe6z85qQDTp2Xxlz1bE.Vth1nC8FCB0/YcO7zN547VwsqnyixGG',NULL,NULL,NULL,NULL,'2026-12-05 06:16:39','2026-12-05 06:32:01');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'provider_g'
--

--
-- Dumping routines for database 'provider_g'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-04 18:53:16
