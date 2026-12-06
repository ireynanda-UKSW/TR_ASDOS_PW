-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: simakomputer
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Current Database: `simakomputer`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `simakomputer` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `simakomputer`;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(320) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hero',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `banners_placement_index` (`placement`),
  KEY `banners_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (59,'ASUS ProArt P16 (H7607)','NVIDIA RTX Spark N1X 128GB','ASUS ProArt','Cek Spesifikasi','/produk/asus-proart-p16-h7607-rtx-spark-128gb','/images/catalog/asus-proart-p16-rtx-spark.png','/videos/banner-proart-rtx-spark.mp4','top_ad',1,1,'2026-12-05 12:07:51','2026-12-05 12:07:51'),(60,'simakomputer. GTR ONE PLUS: Rakitan RTX 5060 Ti 16GB Siap Pakai','Konfigurasi desktop gaming 2K dengan Ryzen 7 7800X3D, RAM 32GB DDR5, dan SSD 1TB NVMe. Bergaransi komponen resmi Indonesia dengan uji beban sebelum pengiriman.','simakomputer. Custom Rig','Lihat PC Rakitan','/?category=PC+Rakitan#katalog','/images/banner-simakomputer.jpg',NULL,'hero',1,1,'2026-12-05 12:07:51','2026-12-05 12:07:51'),(61,'ASUS ROG Strix G16 & VGA PRIME RTX 5060 GDDR7','Lini laptop gaming Ryzen 9 8940HX dan kartu grafis ASUS PRIME PCIe 5.0 kini tersedia dengan stok langsung serta garansi distributor resmi.','ASUS ROG Partner','Lihat Produk ASUS','/?brand=ASUS+ROG#katalog','/images/banner-asus-rog.jpg',NULL,'hero',2,1,'2026-12-05 12:07:51','2026-12-05 12:07:51'),(62,'Acer Predator Triton 14 OLED & Nitro 260Hz Lebih Hemat','Potongan harga langsung untuk seri Predator OLED Touch RTX 5070 dan monitor esports Acer Nitro 260Hz mulai Rp 1,95 juta.','Acer Predator Promo','Lihat Katalog Acer','/?brand=Acer#katalog','/images/banner-acer-predator.jpg',NULL,'hero',3,1,'2026-12-05 12:07:51','2026-12-05 12:07:51'),(63,'Monitor OLED 4K 240Hz: ROG Swift PG32UCDM3 & Odyssey G8','Panel OLED 0.03ms dan pilihan monitor IPS 260Hz hingga 320Hz dari ASUS, Samsung, Acer, dan Lenovo siap lengkapi meja kerja Anda.','Katalog Monitor Gaming','Lihat Semua Monitor','/?category=Monitor#katalog','/images/product-monitor-oled.jpg',NULL,'hero',4,1,'2026-12-05 12:07:51','2026-12-05 12:07:51'),(64,'PC Rakitan ONE FOR ALL Mulai Rp 17,9 Juta','Intel Core i5-13400F, RTX 5050 8GB, RAM 32GB, SSD 1TB, dan WiFi+BT siap pakai untuk gaming dan produktivitas.','Promo PC Rakitan','Cek ONE FOR ALL','/produk/simakomputer-one-for-all-i5-13400f-rtx-5050','/images/product-pc-rakitan.jpg',NULL,'spotlight',1,1,'2026-12-05 12:07:51','2026-12-05 12:07:51'),(65,'VGA RTX 5060 & RX 9070 XT Ready Stock','Upgrade GPU generasi baru ASUS PRIME PCIe 5.0 dan komponen PSU 80+ Gold bergaransi resmi 3 tahun.','Komponen & VGA','Lihat Graphic Card','/?category=Graphic+Card+%28VGA%29#katalog','/images/product-vga-rtx5060.jpg',NULL,'spotlight',2,1,'2026-12-05 12:07:51','2026-12-05 12:07:51'),(66,'Komponen PC & Monitor Esports Mulai Rp 1 Jutaan','Motherboard ASUS PRIME, PSU ADATA XPG 750W Gold, hingga monitor 260Hz-320Hz tersedia dengan filter harga cepat di katalog.','Katalog Komponen simakomputer.','Filter di Bawah Rp 2,5 Jt','/?price_range=under_2_5#katalog','/images/product-components.jpg',NULL,'promo_strip',1,1,'2026-12-05 12:07:51','2026-12-05 12:07:51'),(67,'MSI Raider 16 HX, Lenovo Legion Pro 7i & MacBook Pro M4 Max','Pilihan laptop performa tinggi untuk rendering 3D, pemrograman, dan gaming kompetitif dengan stok siap kirim hari ini.','Partner Laptop Resmi','Lihat Laptop Gaming','/?category=Laptop+Gaming#katalog','/images/banner-asus-rog.jpg',NULL,'promo_strip',2,1,'2026-12-05 12:07:51','2026-12-05 12:07:51');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_05_000001_add_role_to_users_table',1),(5,'2026_12_06_000001_create_products_table',1),(6,'2026_12_06_000002_create_banners_table',1),(7,'2026_12_06_000003_create_orders_table',1),(8,'2026_12_06_000004_add_video_url_to_banners_table',2),(9,'2026_12_06_000005_add_payment_fields_to_orders_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  `subtotal` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,21,'Acer Nitro Gaming Monitor 24\" VG240Y W5 IPS FHD 260Hz 0.5ms 3Y + 1Y ADP',1950000,1,1950000,'2026-12-05 12:31:41','2026-12-05 12:31:41'),(2,2,10,'ASUS ROG Strix G16 (G614PM) Ryzen 9 8940HX / RTX 5060 / 16GB / 1TB 2Y',37000000,1,37000000,'2026-12-05 12:34:02','2026-12-05 12:34:02'),(3,3,21,'Acer Nitro Gaming Monitor 24\" VG240Y W5 IPS FHD 260Hz 0.5ms 3Y + 1Y ADP',1950000,1,1950000,'2026-12-05 21:52:06','2026-12-05 21:52:06');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'transfer_bca',
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_bayar',
  `payment_reference` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `total_amount` bigint unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_status_index` (`status`),
  KEY `orders_payment_status_index` (`payment_status`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'SMK-20261205-LDNQ',2,'Pelanggan Demo','081234567890','Jl. Diponegoro No. 52, Salatiga','gopay','terbayar','0812-8800-5160','2026-12-05 12:32:09',NULL,1950000,'selesai','2026-12-05 12:31:41','2026-12-05 12:37:32'),(2,'SMK-20261205-BJJI',2,'Pelanggan Demo','45636343562532','535252','qris','terbayar','QRIS-SMK-20261205-BJJI','2026-12-05 12:34:13',NULL,37000000,'selesai','2026-12-05 12:34:02','2026-12-05 12:37:29'),(3,'SMK-20261206-MZLS',2,'Pelanggan Demo','081234567890','Jl. Diponegoro No. 52, Salatiga','qris','terbayar','QRIS-SMK-20261206-MZLS','2026-12-05 21:55:50',NULL,1950000,'menunggu','2026-12-05 21:52:06','2026-12-05 21:55:50');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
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
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `generation` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `processor` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gpu` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ram` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `storage` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` bigint unsigned NOT NULL,
  `original_price` bigint unsigned DEFAULT NULL,
  `stock` int unsigned NOT NULL DEFAULT '0',
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_brand_index` (`brand`),
  KEY `products_category_index` (`category`),
  KEY `products_is_featured_index` (`is_featured`),
  KEY `products_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (3,'Acer Swift 14 OLED Copilot+ Ultra 7 258V / 32GB / 1TB 2Y','acer-swift-14-lunar-lake-oled','Acer','Ultrabook & Kreator','Intel Core Ultra Series 2 (Lunar Lake)','Intel Core Ultra 7 258V (NPU 47 TOPS)','Intel Arc 140V Graphics','32GB LPDDR5X On-Package','1TB PCIe Gen 4 NVMe SSD','14\" 2.8K OLED 90Hz TrueBlack 500',17899000,19299000,12,'/images/product-acer-swift.jpg','Ultrabook aluminium ringan 1.26 kg untuk kerja mobile, coding, dan desain grafis dengan baterai awet seharian serta panel OLED tajam.',0,1,'2026-12-05 10:08:00','2026-12-05 10:40:54'),(5,'Lenovo Legion Pro 7i Gen 10 Ultra 9 275HX / RTX 5080 / 32GB / 2TB 3Y','lenovo-legion-pro-7i-gen-10-rtx-5080','Lenovo','Laptop Gaming','Intel Core Ultra 200HX + RTX 5080','Intel Core Ultra 9 275HX','NVIDIA GeForce RTX 5080 Laptop 16GB GDDR7','32GB DDR5-6400 CSODIMM','2TB PCIe Gen 5 NVMe SSD','16\" WQXGA PureSight OLED 240Hz',43499000,45999000,5,'/images/catalog/lenovo-legion-pro-7i.png','Pendinginan Coldfront Hyper hingga 250W TDP dengan layar PureSight OLED 240Hz dan garansi resmi Lenovo Legion Ultimate Support 3 tahun.',0,1,'2026-12-05 10:08:00','2026-12-05 11:00:54'),(6,'Apple MacBook Pro 16 M4 Max 16-Core / 48GB / 1TB Space Black 1Y','apple-macbook-pro-16-m4-max-48gb','Apple','Ultrabook & Kreator','Apple Silicon M4 Max','Apple M4 Max 16-Core CPU','40-Core GPU + Hardware Ray Tracing','48GB Unified Memory (546 GB/s)','1TB NVMe SSD','16.2\" Liquid Retina XDR ProMotion 120Hz',58999000,NULL,4,'/images/catalog/apple-macbook-pro-16.png','Workstation kreator dengan memori terpadu 48GB dan tiga port Thunderbolt 5 untuk editing ProRes 8K, pengembangan aplikasi iOS, dan pemrosesan lokal.',0,1,'2026-12-05 10:08:00','2026-12-05 11:00:54'),(10,'ASUS ROG Strix G16 (G614PM) Ryzen 9 8940HX / RTX 5060 / 16GB / 1TB 2Y','asus-rog-strix-g16-g614pm-rtx-5060','ASUS ROG','Laptop Gaming','AMD Ryzen 9 8940HX + RTX 50-Series','AMD Ryzen 9 8940HX (16-Core)','NVIDIA GeForce RTX 5060 Laptop 8GB GDDR7','16GB DDR5-5600 (Upgradeable)','1TB PCIe Gen 4 NVMe SSD','16\" WQXGA 240Hz ROG Nebula Display',37000000,38500000,5,'/images/catalog/asus-rog-strix-g16.png','Laptop gaming ASUS ROG Strix G16 seri 2026 dengan prosesor Ryzen 9 8940HX dan GPU RTX 5060 GDDR7, layar 240Hz, serta garansi resmi 2 tahun.',1,1,'2026-12-05 10:40:54','2026-12-05 12:34:02'),(11,'ASUS ROG Strix G16 (G614PH) Ryzen 9 8940HX / RTX 5050 / 16GB / 512GB 2Y','asus-rog-strix-g16-g614ph-rtx-5050','ASUS ROG','Laptop Gaming','AMD Ryzen 9 8940HX + RTX 50-Series','AMD Ryzen 9 8940HX','NVIDIA GeForce RTX 5050 Laptop 8GB GDDR7','16GB DDR5-5600','512GB PCIe Gen 4 NVMe SSD','16\" WUXGA IPS 165Hz 100% sRGB',31850000,33000000,8,'/images/product-rog-scar.jpg','Varian ROG Strix G16 yang seimbang untuk kuliah teknik, rendering, dan gaming 1080p-1440p dengan pendinginan tri-fan dan garansi resmi 2 tahun.',0,1,'2026-12-05 10:40:54','2026-12-05 10:40:54'),(12,'Acer Predator Triton 14 AI OLED Touch Ultra 9 288V / RTX 5070 / 32GB / 1TB 3Y','acer-predator-triton-14-oled-rtx-5070','Acer','Laptop Gaming','Intel Core Ultra Series 2 + RTX 5070','Intel Core Ultra 9 288V','NVIDIA GeForce RTX 5070 Laptop 8GB GDDR7','32GB LPDDR5X','1TB PCIe Gen 4 NVMe SSD','14.5\" 2.8K OLED Touch 120Hz 100% DCI-P3',41500000,50500000,5,'/images/catalog/acer-predator-triton-14.jpg','Laptop gaming dan kreator ringkas 14.5 inci berpanel OLED sentuh dengan Core Ultra 9 288V, GPU RTX 5070, serta perlindungan garansi resmi Acer 3 tahun.',1,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(13,'MSI Raider 16 HX Ultra 7 255HX / RTX 5070 Ti / 16GB / 1TB 2Y','msi-raider-16-hx-rtx-5070-ti','MSI','Laptop Gaming','Intel Core Ultra 200HX + RTX 5070 Ti','Intel Core Ultra 7 255HX','NVIDIA GeForce RTX 5070 Ti Laptop 12GB GDDR7','16GB DDR5-5600','1TB PCIe Gen 5 NVMe SSD','16\" WQHD 240Hz 100% DCI-P3',41900000,43000000,4,'/images/catalog/msi-raider-16-hx.webp','Seri MSI Raider 16 HX dengan GPU RTX 5070 Ti 12GB GDDR7 dan sistem pendingin Cooler Boost 5 untuk performa stabil pada beban grafis berat.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(14,'MSI Katana 15 HX Core i7-14650HX / RTX 5070 / 16GB / 512GB 2Y','msi-katana-15-hx-rtx-5070','MSI','Laptop Gaming','Intel Core HX + RTX 5070','Intel Core i7-14650HX (16-Core)','NVIDIA GeForce RTX 5070 Laptop 8GB GDDR7','16GB DDR5-5600','512GB PCIe Gen 4 NVMe SSD','15.6\" FHD IPS-Level 144Hz',34280000,39999000,7,'/images/catalog/msi-katana-15-hx.webp','Laptop gaming MSI Katana 15 HX berprosesor HX-series dan RTX 5070 dengan potongan promo langsung serta slot upgrade RAM dan SSD.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(15,'simakomputer. GTR ONE PLUS Ryzen 7 7800X3D / RTX 5060 Ti 16GB / 32GB / 1TB','simakomputer-gtr-one-plus-7800x3d-rtx-5060-ti','simakomputer.','PC Rakitan','AMD Ryzen 7 7800X3D + RTX 5060 Ti 16GB','AMD Ryzen 7 7800X3D (8-Core 3D V-Cache)','NVIDIA GeForce RTX 5060 Ti 16GB GDDR7','32GB (2x16GB) DDR5-6000 Dual Channel','1TB PCIe Gen 4 NVMe SSD','Casing Panoramic Glass + AIO Liquid Cooler + WiFi & BT',22490000,23446000,6,'/images/product-pc-rakitan.jpg','Paket PC rakitan gaming siap pakai terinspirasi konfigurasi flagship 2K Quad HD dengan Ryzen 7 7800X3D, RTX 5060 Ti 16GB, manajemen kabel rapi, dan uji beban sebelum kirim.',1,1,'2026-12-05 10:40:54','2026-12-05 10:40:54'),(16,'simakomputer. ONE FOR ALL Intel Core i5-13400F / RTX 5050 8GB / 32GB / 1TB','simakomputer-one-for-all-i5-13400f-rtx-5050','simakomputer.','PC Rakitan','Intel Core i5-13400F + RTX 5050 8GB','Intel Core i5-13400F (10-Core / 16-Thread)','NVIDIA GeForce RTX 5050 8GB GDDR7','32GB Dual Channel RAM','1TB NVMe SSD + WiFi 6E & Bluetooth','Casing Airflow Tempered Glass + PSU 80+ Certified',17900000,19200000,9,'/images/banner-simakomputer.jpg','Paket PC rakitan serba guna untuk gaming kompetitif, streaming, dan tugas kuliah dengan RAM 32GB, SSD 1TB, dan konektivitas WiFi serta Bluetooth bawaan.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(17,'ASUS VGA NVIDIA GeForce PRIME RTX 5060 8GB GDDR7 OC PCIe 5.0 3Y','asus-vga-prime-rtx-5060-8gb-gddr7-oc','ASUS','Graphic Card (VGA)','NVIDIA Blackwell RTX 50-Series (PCIe 5.0)','3840 CUDA Cores (614 TOPs AI)','NVIDIA GeForce RTX 5060 8GB GDDR7 OC','8GB GDDR7 128-bit','Output: 1x HDMI 2.1b + 3x DisplayPort 2.1b','Triple-Fan Axial-Tech (Rekomendasi PSU 550W)',11950000,NULL,10,'/images/catalog/asus-vga-prime-rtx5060.jpg','Kartu grafis ASUS PRIME RTX 5060 OC 8GB GDDR7 berdesain 2.5-slot kompatibel SFF dengan PCIe 5.0 dan garansi distributor resmi 3 tahun.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(18,'ASUS VGA AMD Radeon PRIME RX 9070 XT 16GB GDDR6 OC 3Y','asus-vga-prime-rx-9070-xt-16gb-oc','ASUS','Graphic Card (VGA)','AMD RDNA 4 RX 9000 Series','AMD RDNA 4 Compute Architecture','AMD Radeon RX 9070 XT 16GB GDDR6 OC','16GB GDDR6','Output: HDMI 2.1b + DisplayPort 2.1','Triple-Fan Cooling Shroud + Backplate Logam',24000000,NULL,3,'/images/catalog/asus-vga-prime-rx9070xt.jpg','Kartu grafis VRAM 16GB untuk gaming 1440p dan 4K dengan pendingin triple-fan ASUS PRIME serta garansi resmi Indonesia 3 tahun.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(19,'ASUS ROG Swift OLED 32\" PG32UCDM3 QD-OLED 4K 240Hz 0.03ms USB-C 3Y','asus-rog-swift-oled-32-pg32ucdm3-4k-240hz','ASUS ROG','Monitor','QD-OLED Gen 3 4K 240Hz','Custom Heatsink + OLED Care Protection','G-Sync Compatible & FreeSync Premium Pro','HDR10 / TrueBlack 400','HDMI 2.1 + DisplayPort + USB-C Power Delivery','32\" UHD 4K (3840x2160) QD-OLED 240Hz 0.03ms',30300000,31000000,4,'/images/catalog/asus-rog-swift-pg32ucdm3.jpg','Monitor gaming flagship 32 inci QD-OLED 4K 240Hz dengan waktu respons 0.03ms, stand ergonomis penuh, dan garansi resmi ASUS 3 tahun.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(20,'Samsung Odyssey OLED G8 32\" G80SD UHD 4K 240Hz 0.03ms HDR10 3Y','samsung-odyssey-oled-g8-32-g80sd-4k-240hz','Samsung','Monitor','Samsung OLED Glare-Free 4K 240Hz','NQ8 AI Gen3 Processor (Smart Hub Built-in)','FreeSync Premium Pro / VRR 240Hz','HDR10+ Gaming','2x HDMI 2.1 + 1x DisplayPort 1.4 + Speaker','32\" UHD 4K OLED 240Hz 0.03ms Anti-Glare',15300000,17000000,7,'/images/catalog/samsung-odyssey-g80sd.jpg','Monitor 4K OLED 240Hz dengan lapisan bebas silau, speaker bawaan, stand ergonomis, serta garansi resmi Samsung Indonesia.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(21,'Acer Nitro Gaming Monitor 24\" VG240Y W5 IPS FHD 260Hz 0.5ms 3Y + 1Y ADP','acer-nitro-monitor-24-vg240y-w5-260hz','Acer','Monitor','Fast IPS 260Hz Esports Series','ZeroFrame Ergonomic Tilt Design','AMD FreeSync Premium','HDR10 Support','HDMI + DisplayPort','24\" FHD (1920x1080) IPS 260Hz 0.5ms',1950000,2100000,16,'/images/catalog/acer-nitro-vg240y.jpg','Monitor esports ekonomis 260Hz berpanel IPS cepat 0.5ms untuk FPS kompetitif, lengkap dengan garansi servis 3 tahun plus 1 tahun perlindungan kerusakan tidak sengaja.',0,1,'2026-12-05 10:40:54','2026-12-05 21:52:06'),(22,'Lenovo Legion Gaming Monitor 25\" 25-10 IPS FHD 320Hz 0.5ms 3Y','lenovo-legion-monitor-25-10-320hz','Lenovo','Monitor','Esports 320Hz Fast IPS','Full Ergonomic Lift / Pivot / Swivel Stand','Adaptive Sync 320Hz','99% sRGB Color Gamut','HDMI 2.1 + DisplayPort 1.4','24.5\" FHD IPS 320Hz 0.5ms MPRT',2800000,NULL,14,'/images/catalog/lenovo-legion-25-10.jpg','Monitor kompetitif 320Hz dengan penyangga ergonomis penuh yang mudah diatur tinggi serta orientasinya, bergaransi resmi Lenovo 3 tahun.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(23,'ASUS Motherboard mATX PRIME A520M-K DDR4 AM4 3Y','asus-motherboard-prime-a520m-k-am4','ASUS','Komponen PC','AMD AM4 Micro-ATX','Mendukung AMD Ryzen 5000 / 4000G / 3000 Series','1x PCIe 3.0 x16 SafeSlot Core','2x DIMM DDR4 hingga 64GB (OC 4600MHz)','1x M.2 NVMe + 4x SATA 6Gb/s','Form Factor Micro-ATX + 5X Protection III',1050000,1200000,20,'/images/catalog/asus-mobo-prime-a520mk.jpg','Motherboard mATX andalan untuk rakitan PC Ryzen hemat dengan perlindungan komponen ASUS 5X Protection III dan garansi resmi 3 tahun.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(24,'ADATA XPG PSU Power Supply Kyber II 750W 80+ Gold Black','adata-xpg-psu-kyber-ii-750w-gold','ADATA','Komponen PC','ATX 3.1 / PCIe 5.1 Ready','Efisiensi 80 PLUS Gold & Cybenetics Gold','Mendukung Konektor 12V-2x6 untuk RTX 50-Series','Daya Kontinu 750W Single Rail +12V','Proteksi OCP / OVP / UVP / SCP / OTP','Kipas 120mm Low-Noise Kurva Cerdas',1300000,NULL,15,'/images/catalog/adata-xpg-kyber-750w.jpg','Power supply 750W bersertifikat 80+ Gold yang siap menopang kartu grafis RTX 50-Series dengan kestabilan tegangan tinggi.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(25,'Sony WH-1000XM6 Wireless Noise Cancelling Headphones (Sandstone)','sony-wh-1000xm6-sandstone','Sony','Audio & Software','Flagship ANC Wireless Series','Multipoint Bluetooth + Low-Latency Audio','Active Noise Cancellation Adaptif Multi-Mic','Daya Baterai hingga 30+ Jam','USB-C Fast Charging + Hard Carrying Case','Over-Ear Sandstone Finishing Ringan',5700000,7000000,11,'/images/catalog/sony-wh1000xm6-sandstone.jpg','Headphone peredam bising nirkabel warna Sandstone untuk fokus bekerja, editing audio, maupun mendengarkan musik dengan potongan hemat 18%.',0,1,'2026-12-05 10:40:54','2026-12-05 11:00:54'),(26,'ASUS ProArt P16 (H7607) NVIDIA RTX Spark N1X / 128GB / 2TB / 4K OLED 120Hz 2Y','asus-proart-p16-h7607-rtx-spark-128gb','ASUS','Ultrabook & Kreator','NVIDIA RTX Spark N1X (Grace + Blackwell RTX)','NVIDIA Grace 20-Core CPU (hingga 4.1 GHz)','NVIDIA Blackwell RTX 6.144 CUDA Cores (1 PetaFLOP FP4)','128GB LPDDR5X Unified Memory','2TB PCIe 4.0 NVMe M.2 SSD','16\" 4K (3840x2400) ASUS Lumina Pro OLED Touch 120Hz 1600 nits',112999000,115999000,3,'/images/catalog/asus-proart-p16-rtx-spark.png','Workstation kreator ultra-tipis 12.9 mm (1.77 kg) bertenaga NVIDIA RTX Spark N1X dengan 128GB Unified Memory, layar 4K Lumina Pro OLED terkalibrasi Pantone, baterai 99.9 Wh, dan ketahanan MIL-STD-810H untuk workflow lokal 3D, video 8K, dan pemrosesan model besar.',0,1,'2026-12-05 11:27:59','2026-12-05 11:27:59');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('1vfUVcILMwrf8ooyuHA4ubAUie8bhfGJqdBiaolF',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.38.0','eyJfdG9rZW4iOiJacDFIZW1DRDdHaGplcG9BN251c2JsMG1WWUhGeEdXVnVnZGpHVE1hIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796547909),('2BySvz6aQQvagp0ZopssYcobYCSTEZAkzivncTzy',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.38.0','eyJfdG9rZW4iOiJyOUdycDRzQm5XdWJnYUlvOURlajBnRVc5T1ZWUUZBQ3BRUW0zWFpuIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9wZXNhbmFuIiwicm91dGUiOiJhZG1pbi5vcmRlcnMuaW5kZXgifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiMjFlYWJhNWE3ZjBkMjEyZWRmOTBkMDAyNWJmNGUyZWFlNzVjMGI2MDk1Njg1OTQ1YWUzOTc1MDk1MTFmYzQyMCJ9',1796499129),('jOLS9MGn8wq4HPfbgszBvcTDGHmM5BoWvxgJPaAO',2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.38.0','eyJfdG9rZW4iOiJ5YW91cEMyRVlyUmNEd09TMkNuOWV1aG11ZllFR0F0eHBwcEl1NzFlIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcLyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiI1MzNiODEzYzU3YmI2M2RkZmMzZjQ0ZDkwNWE4ZmExZDA3YzJmZmQ5MzgyNjQxODliNGMxNmNjMDUzYjM0ZGFiIn0=',1796532809),('m13upZmvtogZALz3AeDxONYXTvULFB9pt4PoBm4e',2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJIanl4dE10WUdNeTh4Tld3bE82enlKbFVUWXpQZ29Sa0FtaFpDUXMzIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiNTMzYjgxM2M1N2JiNjNkZGZjM2Y0NGQ5MDVhOGZhMWQwN2MyZmZkOTM4MjY0MTg5YjRjMTZjYzA1M2IzNGRhYiJ9',1796499528),('Twomj6bdQaS9oxigUobmooO8upYSLAXnAc2uCi1s',2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJPV3plNnFMUFhTNWptVGR2c1dDWTcyQWRLWUFjUmJ6QzJxQ1QydFR0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2tlcmFuamFuZyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiI1MzNiODEzYzU3YmI2M2RkZmMzZjQ0ZDkwNWE4ZmExZDA3YzJmZmQ5MzgyNjQxODliNGMxNmNjMDUzYjM0ZGFiIn0=',1796533108);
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
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pelanggan',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@simakomputer.test','admin','2026-12-05 12:07:51','$2y$12$9NmDWyaFkQCVl084Nz5ejuRHFGHACWN9cNlureI6r6Hjfsa/PG5O6',NULL,'2026-12-05 10:08:00','2026-12-05 12:07:51'),(2,'Pelanggan Demo','pelanggan@simakomputer.test','pelanggan','2026-12-05 12:07:51','$2y$12$1ENX.iIgcAPsAOMvsXn03..64IpUhru6KKIXijqLDgom/qAGTs/7a',NULL,'2026-12-05 10:08:00','2026-12-05 12:07:51');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'simakomputer'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 16:13:15
