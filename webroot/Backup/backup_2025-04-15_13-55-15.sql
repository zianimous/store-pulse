-- MySQL dump 10.13  Distrib 8.0.31, for Win64 (x86_64)
--
-- Host: localhost    Database: pos
-- ------------------------------------------------------
-- Server version	8.0.31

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
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Foreign key to stores table',
  `customer_id` int DEFAULT NULL,
  `supplier_id` int DEFAULT NULL,
  `street` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `street2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id_address` (`customer_id`),
  KEY `supplier_id_address` (`supplier_id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `store_id` (`store_id`),
  CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `addresses_ibfk_2` FOREIGN KEY (`edited_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `customer_id_address` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT,
  CONSTRAINT `supplier_id_address` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,'',1,NULL,'','Khemis Miliana','Aïn Defla',NULL,'DZ','2025-03-24 21:36:17',NULL,NULL,0,NULL,NULL,'2025-04-09 11:34:04','2025-04-09 11:34:04',NULL,NULL);
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `store_id` (`store_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `contact_id` int DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_id` (`contact_id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `store_id` (`store_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'','abdslam',NULL,'0673001563','test@g.co','2025-03-05 15:09:49','2025-03-05 15:09:49',1,1);
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_statuses`
--

DROP TABLE IF EXISTS `order_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_statuses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `status_name` varchar(255) COLLATE utf8mb3_bin NOT NULL,
  `description` text COLLATE utf8mb3_bin,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_statuses`
--

LOCK TABLES `order_statuses` WRITE;
/*!40000 ALTER TABLE `order_statuses` DISABLE KEYS */;
INSERT INTO `order_statuses` VALUES (1,'Pending','Order is pending and awaiting processing','2025-03-18 16:11:23','2025-03-18 16:11:23'),(2,'Processing','Order is being processed','2025-03-18 16:11:23','2025-03-18 16:11:23'),(3,'Shipped','Order has been shipped','2025-03-18 16:11:23','2025-03-18 16:11:23'),(4,'Delivered','Order has been delivered to the customer','2025-03-18 16:11:23','2025-03-18 16:11:23'),(5,'Completed','Order has been completed','2025-03-18 16:11:23','2025-03-18 16:11:23'),(6,'Cancelled','Order has been cancelled','2025-03-18 16:11:23','2025-03-18 16:11:23'),(7,'Refunded','Order has been refunded to the customer','2025-03-18 16:11:23','2025-03-18 16:11:23'),(8,'Returned','Order has been returned by the customer','2025-03-18 16:11:23','2025-03-18 16:11:23'),(9,'Failed','Order has failed due to payment or other issues','2025-03-18 16:11:23','2025-03-18 16:11:23'),(10,'On Hold','Order is on hold due to pending issues or verification','2025-03-18 16:11:23','2025-03-18 16:11:23'),(11,'Awaiting Payment','Order is awaiting payment from the customer','2025-03-18 16:11:23','2025-03-18 16:11:23'),(12,'Partially Shipped','Order has been partially shipped','2025-03-18 16:11:23','2025-03-18 16:11:23');
/*!40000 ALTER TABLE `order_statuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `customer_id` int DEFAULT NULL,
  `supplier_id` int DEFAULT NULL,
  `order_type` int DEFAULT NULL,
  `order_date` date NOT NULL,
  `total_quantity` decimal(10,2) NOT NULL,
  `total_ht` decimal(10,2) NOT NULL,
  `total_tva` decimal(10,2) NOT NULL,
  `total_ttc` decimal(10,2) NOT NULL,
  `remaining` decimal(10,2) DEFAULT '0.00',
  `total_discount` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  `tax_id` int DEFAULT NULL,
  `order_status_id` int unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `tax_id` (`tax_id`),
  KEY `order_status_id` (`order_status_id`),
  KEY `store_id` (`store_id`)
) ENGINE=InnoDB AUTO_INCREMENT=131 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (96,'',NULL,NULL,NULL,'2025-01-28',9.00,76800.00,0.00,76800.00,0.00,0.00,'2025-01-28 19:20:06','2025-01-28 19:20:06',NULL,NULL,NULL,7),(97,'',NULL,NULL,NULL,'2025-03-04',3.00,1650.00,0.00,1650.00,0.00,0.00,'2025-03-04 13:28:29','2025-03-04 13:28:29',NULL,NULL,NULL,5),(98,'',NULL,NULL,NULL,'2025-03-04',4.00,3550.00,0.00,3550.00,0.00,0.00,'2025-03-04 15:50:48','2025-03-04 15:50:48',NULL,NULL,NULL,5),(99,'',NULL,NULL,NULL,'2025-03-05',2.00,64500.00,0.00,64500.00,0.00,0.00,'2025-03-05 15:11:30','2025-03-05 15:11:30',NULL,NULL,NULL,5),(100,'',1,NULL,NULL,'2025-03-05',3.00,5500.00,0.00,5500.00,0.00,0.00,'2025-03-05 15:31:23','2025-03-05 15:31:23',NULL,NULL,NULL,5),(101,'',1,NULL,NULL,'2025-03-05',3.00,5500.00,0.00,5500.00,0.00,0.00,'2025-03-05 15:32:03','2025-03-05 15:32:03',NULL,NULL,NULL,5),(102,'',1,NULL,NULL,'2025-03-05',3.00,2500.00,0.00,2500.00,0.00,0.00,'2025-03-05 15:45:35','2025-03-05 15:45:35',NULL,NULL,NULL,5),(103,'',1,NULL,NULL,'2025-03-05',2.00,3000.00,0.00,3000.00,0.00,0.00,'2025-03-05 15:45:52','2025-03-05 15:45:52',NULL,NULL,NULL,5),(104,'',1,NULL,NULL,'2025-03-06',2.00,3000.00,0.00,3000.00,NULL,0.00,'2025-03-06 16:34:14','2025-03-06 16:34:14',NULL,NULL,NULL,5),(105,'',1,NULL,NULL,'2025-03-06',4.00,1250.00,0.00,1250.00,250.00,0.00,'2025-03-06 16:37:27','2025-03-06 16:37:27',NULL,NULL,NULL,5),(106,'',1,NULL,NULL,'2025-03-08',3.00,5500.00,0.00,5500.00,400.00,1.00,'2025-03-08 15:23:59','2025-03-08 15:23:59',NULL,NULL,NULL,5),(107,'',1,NULL,NULL,'2025-03-08',3.00,5500.00,0.00,5500.00,400.00,1100.00,'2025-03-08 15:37:34','2025-03-08 15:37:34',NULL,NULL,NULL,5),(108,'',NULL,NULL,NULL,'2025-03-15',7.00,22800.00,0.00,22800.00,0.00,0.00,'2025-03-15 13:41:10','2025-03-15 13:41:10',NULL,NULL,NULL,5),(109,'',1,NULL,NULL,'2025-03-15',3.00,6000.00,0.00,6000.00,0.00,0.00,'2025-03-15 13:51:42','2025-03-15 13:51:42',NULL,NULL,NULL,5),(110,'',1,NULL,NULL,'2025-03-15',3.00,6000.00,0.00,6000.00,0.00,0.00,'2025-03-15 13:52:51','2025-03-15 13:52:51',NULL,NULL,NULL,5),(111,'',1,NULL,NULL,'2025-03-15',3.00,6000.00,0.00,6000.00,0.00,0.00,'2025-03-15 13:53:30','2025-03-15 13:53:30',NULL,NULL,NULL,5),(112,'',1,NULL,NULL,'2025-03-15',3.00,6000.00,0.00,6000.00,0.00,0.00,'2025-03-15 13:54:12','2025-03-15 13:54:12',NULL,NULL,NULL,5),(113,'',1,NULL,NULL,'2025-03-15',3.00,6000.00,0.00,6000.00,0.00,0.00,'2025-03-15 13:54:44','2025-03-15 13:54:44',NULL,NULL,NULL,5),(114,'',1,NULL,NULL,'2025-03-15',3.00,6000.00,0.00,6000.00,0.00,0.00,'2025-03-15 13:55:35','2025-03-15 13:55:35',NULL,NULL,NULL,5),(115,'',NULL,NULL,NULL,'2025-03-15',3.00,5400.00,540.00,4860.00,0.00,600.00,'2025-03-15 17:47:35','2025-03-15 17:47:35',NULL,NULL,2,5),(118,'',NULL,NULL,NULL,'2025-03-15',3.00,5400.00,540.00,5940.00,940.00,600.00,'2025-03-15 17:49:31','2025-03-15 17:49:31',NULL,NULL,2,5),(119,'',1,NULL,NULL,'2025-03-16',2.00,3500.00,0.00,3500.00,0.00,350.00,'2025-03-16 15:44:43','2025-03-16 15:44:43',NULL,NULL,NULL,5),(120,'',1,NULL,2,'2025-03-18',2.00,8000.00,1520.00,9520.00,9520.00,0.00,'2025-03-18 15:46:01','2025-03-18 15:46:01',NULL,NULL,NULL,5),(121,'',1,NULL,2,'2025-03-18',1.00,650.00,123.50,773.50,773.50,0.00,'2025-03-18 15:47:17','2025-03-18 15:47:17',NULL,NULL,NULL,5),(122,'',1,NULL,2,'2025-03-18',1.00,650.00,123.50,773.50,773.50,0.00,'2025-03-18 15:48:01','2025-03-18 15:48:01',NULL,NULL,NULL,5),(123,'',1,NULL,2,'2025-03-18',2.00,1500.00,285.00,1785.00,1785.00,0.00,'2025-03-18 15:48:28','2025-03-18 15:48:28',NULL,NULL,NULL,5),(124,'',1,NULL,2,'2025-03-18',2.00,1500.00,285.00,1785.00,1785.00,0.00,'2025-03-18 15:49:00','2025-03-18 15:49:00',NULL,NULL,NULL,5),(125,'',NULL,1,1,'2025-03-18',30.00,30000.00,5700.00,35700.00,35700.00,0.00,'2025-03-18 15:51:54','2025-03-18 15:51:54',NULL,NULL,NULL,5),(126,'',NULL,1,1,'2025-03-18',15.00,30000.00,5700.00,35700.00,35700.00,0.00,'2025-03-18 15:53:54','2025-03-18 15:53:54',NULL,NULL,NULL,5),(127,'',NULL,NULL,NULL,'2025-03-19',2.00,3500.00,0.00,3500.00,0.00,0.00,'2025-03-19 12:18:18','2025-03-19 12:18:18',NULL,NULL,NULL,5),(128,'',NULL,NULL,NULL,'2025-03-19',2.00,3500.00,0.00,3500.00,0.00,0.00,'2025-03-19 12:18:32','2025-03-19 12:18:32',NULL,NULL,NULL,5),(129,'',1,NULL,NULL,'2025-03-19',2.00,550.00,0.00,550.00,0.00,0.00,'2025-03-19 12:20:16','2025-03-19 12:20:16',NULL,NULL,NULL,5),(130,'',NULL,NULL,NULL,'2025-03-22',2.00,3500.00,0.00,3500.00,325.00,175.00,'2025-03-22 13:31:21','2025-03-22 13:31:21',NULL,NULL,NULL,1);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `phinxlog`
--

DROP TABLE IF EXISTS `phinxlog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `phinxlog` (
  `version` bigint NOT NULL,
  `migration_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `phinxlog`
--

LOCK TABLES `phinxlog` WRITE;
/*!40000 ALTER TABLE `phinxlog` DISABLE KEYS */;
INSERT INTO `phinxlog` VALUES (20231117093614,'CreateProductsTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231117093848,'CreateSuppliersTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231117093933,'CreateCustomersTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231117094016,'CreateProductCategoriesTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231117094352,'CreateProductBrandsTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231117094553,'CreateUsersTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231117102433,'CreateOrdersTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231117102747,'CreateProductsOrdersTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231117104116,'CreateContactsTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231123185335,'CreateProductModelTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231123191738,'AddColorFieldToProductsTable','2023-12-12 19:41:56','2023-12-12 19:41:56',0),(20231213204408,'AddCategoryIdToModelsTable','2023-12-15 07:27:09','2023-12-15 07:27:09',0),(20231213214857,'AddPmpToProductTable','2023-12-15 07:27:09','2023-12-15 07:27:09',0),(20250110190908,'AddingCodebareAndQrCodeToProductTable','2025-01-10 18:42:36','2025-01-10 18:42:36',0),(20250131165939,'AddCreatedByAndEditedByToUserRoles','2025-01-31 16:16:14','2025-01-31 16:16:14',0),(20250131165945,'AddCreatedByAndEditedByToUsers','2025-01-31 16:16:14','2025-01-31 16:16:14',0),(20250131165953,'AddCreatedByAndEditedByToProducts','2025-01-31 16:16:15','2025-01-31 16:16:15',0),(20250131165959,'AddCreatedByAndEditedByToOrders','2025-01-31 16:16:15','2025-01-31 16:16:15',0),(20250131170017,'AddCreatedByAndEditedByToOrdersProducts','2025-01-31 16:16:15','2025-01-31 16:16:15',0),(20250131170027,'AddCreatedByAndEditedByToCategories','2025-01-31 16:16:15','2025-01-31 16:16:15',0),(20250131170037,'AddCreatedByAndEditedByToModels','2025-01-31 16:18:24','2025-01-31 16:18:24',0),(20250131170044,'AddCreatedByAndEditedByToBrands','2025-01-31 16:18:24','2025-01-31 16:18:24',0),(20250131170118,'AddCreatedByAndEditedByToCustomers','2025-01-31 16:18:24','2025-01-31 16:18:24',0),(20250131170127,'AddCreatedByAndEditedByToSuppliers','2025-01-31 16:18:24','2025-01-31 16:18:24',0),(20250131171348,'AddCreatedByAndEditedByToContacts','2025-01-31 16:18:24','2025-01-31 16:18:24',0),(20250305141323,'AddOrderTypeToOrdersTable','2025-03-05 13:15:52','2025-03-05 13:15:52',0),(20250306160145,'AddRemainingToOrdersTable','2025-03-06 15:12:52','2025-03-06 15:12:53',0),(20250308160436,'AddPhotoFieldsToProductsTable','2025-03-08 15:10:56','2025-03-08 15:10:56',0),(20250315142008,'CreateTaxesTable','2025-03-15 13:21:14','2025-03-15 13:21:15',0),(20250315142409,'AddTaxIdToOrdersTable','2025-03-15 13:25:02','2025-03-15 13:25:02',0),(20250318170543,'CreateOrderStatuses','2025-03-18 16:11:23','2025-03-18 16:11:23',0),(20250320132926,'AddOrderStatusIdToOrdersTable','2025-03-20 12:31:40','2025-03-20 12:31:41',0),(20250322135130,'CreateAddressesTable','2025-03-22 13:15:45','2025-03-22 13:15:45',0),(20250322141621,'AddConstraintsToAddressesTable','2025-03-22 13:21:32','2025-03-22 13:21:32',0),(20250325153103,'AddStreet2AndIsDefaultToAddresses','2025-04-09 09:34:04','2025-04-09 09:34:05',0),(20250414223212,'CreateStores','2025-04-14 20:37:47','2025-04-14 20:37:48',0),(20250414224253,'AddStoreIdToMultipleTables','2025-04-14 20:45:34','2025-04-14 20:45:35',0),(20250415125317,'AddTypeToStores','2025-04-15 10:53:31','2025-04-15 10:53:31',0);
/*!40000 ALTER TABLE `phinxlog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_brands`
--

DROP TABLE IF EXISTS `product_brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_brands` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `brand_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `store_id` (`store_id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_brands`
--

LOCK TABLES `product_brands` WRITE;
/*!40000 ALTER TABLE `product_brands` DISABLE KEYS */;
INSERT INTO `product_brands` VALUES (1,'','samsung','','2023-12-13 16:27:14','2023-12-13 16:27:14',NULL,NULL),(2,'','Redmi','','2023-12-13 16:31:36','2023-12-13 16:31:36',NULL,NULL),(3,'','Iphone','','2023-12-15 08:43:18','2023-12-15 08:43:18',NULL,NULL),(4,'','Oppo','','2023-12-15 08:45:32','2023-12-15 08:45:32',NULL,NULL),(5,'','smart 2030','','2023-12-15 08:50:52','2023-12-15 08:50:52',NULL,NULL),(6,'','Huawei','','2023-12-15 09:08:26','2023-12-15 09:08:26',NULL,NULL),(7,'','Lg','','2023-12-15 09:11:23','2023-12-15 09:11:23',NULL,NULL),(8,'','Infinix','','2023-12-15 09:12:19','2023-12-15 09:12:19',NULL,NULL),(9,'','Orimo','','2023-12-15 09:16:32','2023-12-15 09:16:32',NULL,NULL),(10,'','Hoco','','2023-12-15 09:18:15','2023-12-15 09:18:15',NULL,NULL),(11,'','poco','','2023-12-15 09:34:09','2023-12-15 09:34:09',NULL,NULL),(12,'','brophone','','2023-12-15 09:45:46','2023-12-15 09:45:46',NULL,NULL),(13,'','Condor','','2023-12-15 10:28:44','2023-12-15 10:28:44',NULL,NULL),(14,'','adata','','2023-12-15 10:32:45','2023-12-15 10:32:45',NULL,NULL),(15,'','Ace','','2023-12-15 11:12:00','2023-12-15 11:12:00',NULL,NULL),(16,'','Wiko','','2023-12-15 11:13:11','2023-12-15 11:13:11',NULL,NULL),(17,'','Realme','','2023-12-15 11:23:23','2023-12-15 11:23:23',NULL,NULL),(18,'','xiaomi','','2023-12-15 11:36:46','2023-12-15 11:36:46',NULL,NULL),(19,'','Lenovo','','2023-12-15 11:45:13','2023-12-15 11:45:13',NULL,NULL),(20,'','HainoTeko','','2023-12-15 11:55:29','2023-12-15 11:55:29',NULL,NULL),(21,'','Haylou','','2023-12-15 11:59:13','2023-12-15 11:59:13',NULL,NULL),(22,'','Itel','','2023-12-15 12:37:55','2023-12-15 12:37:55',NULL,NULL),(23,'','C-idea','','2023-12-15 12:44:21','2023-12-15 12:44:21',NULL,NULL),(24,'','Modio','','2023-12-15 12:45:24','2023-12-15 12:45:24',NULL,NULL),(25,'','D-tech','','2023-12-15 12:52:29','2023-12-15 12:52:29',NULL,NULL),(26,'','Maxfone','','2023-12-15 12:55:50','2023-12-15 12:55:50',NULL,NULL),(27,'','Starlight','','2023-12-15 12:56:00','2023-12-15 12:56:00',NULL,NULL),(28,'','Hatba iphone','','2023-12-15 12:56:29','2023-12-15 12:56:29',NULL,NULL),(29,'','S...mobile','','2023-12-15 12:56:48','2023-12-15 12:56:48',NULL,NULL),(30,'','Nokia','','2023-12-15 12:57:02','2023-12-15 12:57:02',NULL,NULL),(31,'','poco','','2023-12-16 15:41:58','2023-12-16 15:41:58',NULL,NULL);
/*!40000 ALTER TABLE `product_brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_categories`
--

DROP TABLE IF EXISTS `product_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `category_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `store_id` (`store_id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_categories`
--

LOCK TABLES `product_categories` WRITE;
/*!40000 ALTER TABLE `product_categories` DISABLE KEYS */;
INSERT INTO `product_categories` VALUES (1,'','chargeur',NULL,'2023-12-13 16:24:04','2023-12-13 16:24:04',NULL,NULL),(2,'','anti chock',NULL,'2023-12-13 16:24:40','2023-12-13 16:24:40',NULL,NULL),(3,'','telephone',NULL,'2023-12-13 16:24:57','2023-12-13 16:24:57',NULL,NULL),(4,'','kitman',NULL,'2023-12-13 16:25:12','2023-12-13 16:25:12',NULL,NULL),(5,'','glass',NULL,'2023-12-13 16:26:52','2023-12-13 16:26:52',NULL,NULL),(6,'','boite chargeur',NULL,'2023-12-15 08:35:40','2023-12-15 08:35:40',NULL,NULL),(7,'','Cable chargeur',NULL,'2023-12-15 08:35:52','2023-12-15 08:35:52',NULL,NULL),(8,'','smart watch',NULL,'2023-12-15 08:51:34','2023-12-15 08:51:34',NULL,NULL),(9,'','Cable aux',NULL,'2023-12-15 10:08:08','2023-12-15 10:08:08',NULL,NULL),(10,'','modulateur',NULL,'2023-12-15 10:10:37','2023-12-15 10:10:37',NULL,NULL),(11,'','Support',NULL,'2023-12-15 10:16:15','2023-12-15 10:16:15',NULL,NULL),(12,'','flash disc',NULL,'2023-12-15 10:32:58','2023-12-15 10:32:58',NULL,NULL),(13,'','carte memoire',NULL,'2023-12-15 10:35:36','2023-12-15 10:35:36',NULL,NULL),(14,'','Otg',NULL,'2023-12-15 11:14:14','2023-12-15 11:14:14',NULL,NULL),(15,'','bracelet',NULL,'2023-12-15 11:20:52','2023-12-15 11:20:52',NULL,NULL),(16,'','power bank',NULL,'2023-12-15 11:35:19','2023-12-15 11:35:19',NULL,NULL),(17,'','Kitman bluetooth',NULL,'2023-12-15 11:43:33','2023-12-15 11:43:33',NULL,NULL),(18,'','Modem',NULL,'2023-12-15 12:30:42','2023-12-15 12:30:42',NULL,NULL),(19,'','Tablette',NULL,'2023-12-15 12:40:49','2023-12-15 12:40:49',NULL,NULL),(20,'','Ompli',NULL,'2023-12-15 12:58:46','2023-12-15 12:58:46',NULL,NULL),(21,'','Casque',NULL,'2023-12-15 13:03:43','2023-12-15 13:03:43',NULL,NULL),(22,'','Battrie',NULL,'2023-12-15 13:19:48','2023-12-15 13:19:48',NULL,NULL);
/*!40000 ALTER TABLE `product_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_models`
--

DROP TABLE IF EXISTS `product_models`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_models` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `model_name` varchar(150) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `brand_id` int DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_id` (`store_id`)
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_models`
--

LOCK TABLES `product_models` WRITE;
/*!40000 ALTER TABLE `product_models` DISABLE KEYS */;
INSERT INTO `product_models` VALUES (1,'','type c',1,NULL,'2023-12-13 16:28:37','2023-12-13 16:28:37',NULL,NULL),(2,'','type c',2,NULL,'2023-12-13 16:31:47','2023-12-13 16:31:47',NULL,NULL),(3,'','luna',1,NULL,'2023-12-13 16:35:31','2023-12-13 16:35:31',NULL,NULL),(4,'','normal',NULL,5,'2023-12-15 08:28:37','2023-12-15 08:28:37',NULL,NULL),(5,'','hd',NULL,5,'2023-12-15 08:30:10','2023-12-15 08:30:10',NULL,NULL),(6,'','silicone',NULL,2,'2023-12-15 08:31:35','2023-12-15 08:31:35',NULL,NULL),(7,'','motif',NULL,2,'2023-12-15 08:31:50','2023-12-15 08:31:50',NULL,NULL),(8,'','transparent',NULL,2,'2023-12-15 08:32:01','2023-12-15 08:32:01',NULL,NULL),(9,'','channel',NULL,2,'2023-12-15 08:32:10','2023-12-15 08:32:10',NULL,NULL),(10,'','s10 + type c',1,6,'2023-12-15 08:36:13','2023-12-15 08:36:13',NULL,NULL),(11,'','m33 5g type c',1,6,'2023-12-15 08:39:34','2023-12-15 08:39:34',NULL,NULL),(12,'','iphone 14 type c',3,6,'2023-12-15 08:44:14','2023-12-15 08:44:14',NULL,NULL),(13,'','a94',4,6,'2023-12-15 08:45:56','2023-12-15 08:45:56',NULL,NULL),(14,'','m33 5g type c',1,7,'2023-12-15 08:47:10','2023-12-15 08:47:10',NULL,NULL),(15,'','s10 + type c',1,7,'2023-12-15 08:48:08','2023-12-15 08:48:08',NULL,NULL),(16,'','iphone 14 type c',3,7,'2023-12-15 08:49:51','2023-12-15 08:49:51',NULL,NULL),(17,'','2030',NULL,8,'2023-12-15 08:51:52','2023-12-15 08:51:52',NULL,NULL),(18,'','smart 2030',5,7,'2023-12-15 08:52:23','2023-12-15 08:52:23',NULL,NULL),(19,'','ld new',NULL,7,'2023-12-15 08:55:36','2023-12-15 08:55:36',NULL,NULL),(20,'','reno 3',4,1,'2023-12-15 08:57:19','2023-12-15 08:57:19',NULL,NULL),(21,'','super vogue type c',4,1,'2023-12-15 08:58:17','2023-12-15 08:58:17',NULL,NULL),(22,'','super vogue usb',4,1,'2023-12-15 08:59:23','2023-12-15 08:59:23',NULL,NULL),(23,'','note 10 type c',2,1,'2023-12-15 09:00:55','2023-12-15 09:00:55',NULL,NULL),(24,'','redmi 67 wat',2,1,'2023-12-15 09:02:52','2023-12-15 09:02:52',NULL,NULL),(25,'','m 12 type c',1,1,'2023-12-15 09:03:53','2023-12-15 09:03:53',NULL,NULL),(26,'','9 A',2,1,'2023-12-15 09:05:24','2023-12-15 09:05:24',NULL,NULL),(27,'','note 8 pro',2,1,'2023-12-15 09:06:12','2023-12-15 09:06:12',NULL,NULL),(28,'','p30 pro',6,1,'2023-12-15 09:09:25','2023-12-15 09:09:25',NULL,NULL),(29,'','mate 40pro',6,1,'2023-12-15 09:10:29','2023-12-15 09:10:29',NULL,NULL),(30,'','x power 2',7,1,'2023-12-15 09:11:36','2023-12-15 09:11:36',NULL,NULL),(31,'','smart 5',8,1,'2023-12-15 09:12:37','2023-12-15 09:12:37',NULL,NULL),(32,'','a 16',4,1,'2023-12-15 09:13:14','2023-12-15 09:13:14',NULL,NULL),(33,'','s10 + couper',1,1,'2023-12-15 09:13:56','2023-12-15 09:13:56',NULL,NULL),(34,'','9A couper',2,1,'2023-12-15 09:14:46','2023-12-15 09:14:46',NULL,NULL),(35,'','Orimo',9,1,'2023-12-15 09:16:43','2023-12-15 09:16:43',NULL,NULL),(36,'','Hoco',10,1,'2023-12-15 09:18:36','2023-12-15 09:18:36',NULL,NULL),(37,'','hoco iphone',10,1,'2023-12-15 09:20:05','2023-12-15 09:20:05',NULL,NULL),(38,'','hoco type c',10,1,'2023-12-15 09:20:55','2023-12-15 09:20:55',NULL,NULL),(39,'','ldno',NULL,1,'2023-12-15 09:22:14','2023-12-15 09:22:14',NULL,NULL),(40,'','usb original',6,7,'2023-12-15 09:30:25','2023-12-15 09:30:25',NULL,NULL),(41,'','usb original',4,7,'2023-12-15 09:31:31','2023-12-15 09:31:31',NULL,NULL),(42,'','type c original',4,7,'2023-12-15 09:32:58','2023-12-15 09:32:58',NULL,NULL),(43,'','type c original',11,7,'2023-12-15 09:34:30','2023-12-15 09:34:30',NULL,NULL),(44,'','type c original',1,7,'2023-12-15 09:36:24','2023-12-15 09:36:24',NULL,NULL),(45,'','original usb',1,7,'2023-12-15 09:37:15','2023-12-15 09:37:15',NULL,NULL),(46,'','type c original',2,7,'2023-12-15 09:39:34','2023-12-15 09:39:34',NULL,NULL),(47,'','usb original',2,7,'2023-12-15 09:40:18','2023-12-15 09:40:18',NULL,NULL),(48,'','x3 ',11,7,'2023-12-15 09:41:16','2023-12-15 09:41:16',NULL,NULL),(49,'','ldno ls3072',NULL,7,'2023-12-15 09:42:56','2023-12-15 09:42:56',NULL,NULL),(50,'','x26',10,7,'2023-12-15 09:43:59','2023-12-15 09:43:59',NULL,NULL),(51,'','x37',10,7,'2023-12-15 09:44:45','2023-12-15 09:44:45',NULL,NULL),(52,'','bx51',12,7,'2023-12-15 09:46:09','2023-12-15 09:46:09',NULL,NULL),(53,'','x21',10,7,'2023-12-15 09:47:11','2023-12-15 09:47:11',NULL,NULL),(54,'','120c',10,7,'2023-12-15 09:53:50','2023-12-15 09:53:50',NULL,NULL),(55,'','kit chon original',1,4,'2023-12-15 09:59:31','2023-12-15 09:59:31',NULL,NULL),(56,'','reno 5',4,4,'2023-12-15 10:01:07','2023-12-15 10:01:07',NULL,NULL),(57,'','akj',1,4,'2023-12-15 10:02:24','2023-12-15 10:02:24',NULL,NULL),(58,'','hoco original',10,4,'2023-12-15 10:03:22','2023-12-15 10:03:22',NULL,NULL),(59,'','type c original',1,4,'2023-12-15 10:04:27','2023-12-15 10:04:27',NULL,NULL),(60,'','sam chon couper original',1,4,'2023-12-15 10:05:39','2023-12-15 10:05:39',NULL,NULL),(61,'','kit original',9,4,'2023-12-15 10:07:06','2023-12-15 10:07:06',NULL,NULL),(62,'','cable aux',NULL,9,'2023-12-15 10:08:46','2023-12-15 10:08:46',NULL,NULL),(63,'','kitman bluetouth',NULL,2,'2023-12-15 10:09:53','2023-12-15 10:09:53',NULL,NULL),(64,'','m46',NULL,10,'2023-12-15 10:11:02','2023-12-15 10:11:02',NULL,NULL),(65,'','m1',NULL,10,'2023-12-15 10:11:34','2023-12-15 10:11:34',NULL,NULL),(66,'','yl05',NULL,10,'2023-12-15 10:12:11','2023-12-15 10:12:11',NULL,NULL),(67,'','g7',NULL,10,'2023-12-15 10:12:51','2023-12-15 10:12:51',NULL,NULL),(68,'','m2',NULL,10,'2023-12-15 10:13:20','2023-12-15 10:13:20',NULL,NULL),(69,'','g39',NULL,10,'2023-12-15 10:14:04','2023-12-15 10:14:04',NULL,NULL),(70,'','m50',NULL,10,'2023-12-15 10:14:41','2023-12-15 10:14:41',NULL,NULL),(71,'','x10',NULL,10,'2023-12-15 10:15:07','2023-12-15 10:15:07',NULL,NULL),(72,'','q8',NULL,10,'2023-12-15 10:15:33','2023-12-15 10:15:33',NULL,NULL),(73,'','auto',NULL,11,'2023-12-15 10:17:07','2023-12-15 10:17:07',NULL,NULL),(74,'','auto',NULL,1,'2023-12-15 10:21:25','2023-12-15 10:21:25',NULL,NULL),(75,'','p6 pro lte',13,1,'2023-12-15 10:29:14','2023-12-15 10:29:14',NULL,NULL),(76,'','E1200',1,1,'2023-12-15 10:30:09','2023-12-15 10:30:09',NULL,NULL),(77,'','g810',1,1,'2023-12-15 10:30:55','2023-12-15 10:30:55',NULL,NULL),(78,'','sandisk org',NULL,13,'2023-12-15 10:36:39','2023-12-15 10:36:39',NULL,NULL),(79,'','normal',NULL,13,'2023-12-15 11:10:18','2023-12-15 11:10:18',NULL,NULL),(80,'','Otg kitman',NULL,14,'2023-12-15 11:14:30','2023-12-15 11:14:30',NULL,NULL),(81,'','otg flash disc',NULL,14,'2023-12-15 11:16:38','2023-12-15 11:16:38',NULL,NULL),(82,'','4G',NULL,18,'2023-12-15 12:31:01','2023-12-15 12:31:01',NULL,NULL),(83,'','Support Telephone',NULL,11,'2023-12-15 13:18:58','2023-12-15 13:18:58',NULL,NULL);
/*!40000 ALTER TABLE `product_models` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `ean_13` varchar(13) COLLATE utf8mb3_bin DEFAULT NULL,
  `qr_code` varchar(255) COLLATE utf8mb3_bin DEFAULT NULL,
  `picture` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `picture_dir` varchar(255) COLLATE utf8mb3_bin DEFAULT NULL,
  `picture_size` int DEFAULT NULL,
  `picture_type` varchar(255) COLLATE utf8mb3_bin DEFAULT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_bin,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `pmp` double DEFAULT NULL,
  `color` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `last_buy_price` decimal(10,2) DEFAULT NULL,
  `supplier_id` int DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `brand_id` int DEFAULT NULL,
  `model_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `category_id` (`category_id`),
  KEY `brand_id` (`brand_id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `store_id` (`store_id`)
) ENGINE=MyISAM AUTO_INCREMENT=357 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (15,'','33 wat','0000159605750',NULL,'WhatsApp Image 2024-03-11 à 12.14.15_dcc58b83.jpg','img\\products\\',94839,'image/jpeg','',0,2000.00,NULL,NULL,1000.00,NULL,6,4,13,'2023-12-15 08:46:24','2023-12-15 08:46:24',NULL,1),(14,'','25 watt ','0000145750679',NULL,NULL,NULL,NULL,NULL,'',0,1500.00,NULL,NULL,550.00,NULL,6,3,12,'2023-12-15 08:45:09','2023-12-15 08:45:09',NULL,1),(13,'','25 wat','0000134110750',NULL,NULL,NULL,NULL,NULL,'',0,1500.00,NULL,NULL,750.00,NULL,6,1,11,'2023-12-15 08:41:56','2023-12-15 08:41:56',NULL,NULL),(12,'','45 wat','0000129485191',NULL,NULL,NULL,NULL,NULL,'',-4,2500.00,NULL,NULL,1450.00,NULL,6,1,10,'2023-12-15 08:37:50','2023-12-15 08:37:50',NULL,NULL),(5,'','glass','0000053294142',NULL,NULL,NULL,NULL,NULL,'',743,200.00,NULL,NULL,50.00,NULL,5,NULL,4,'2023-12-15 08:29:24','2023-12-15 08:29:24',NULL,NULL),(6,'','glass hd','0000063376609',NULL,NULL,NULL,NULL,NULL,'',1930,350.00,NULL,NULL,90.00,NULL,5,NULL,5,'2023-12-15 08:30:50','2023-12-15 08:30:50',NULL,NULL),(7,'','a-c silicone','0000072145494',NULL,NULL,NULL,NULL,NULL,'',578,500.00,NULL,NULL,180.00,NULL,2,NULL,6,'2023-12-15 08:32:51','2023-12-15 08:32:51',NULL,NULL),(8,'','a-c motif','0000082921224',NULL,NULL,NULL,NULL,NULL,'',186,650.00,NULL,NULL,340.00,NULL,2,NULL,7,'2023-12-15 08:33:37','2023-12-15 08:33:37',NULL,NULL),(9,'','a-c transparent','0000092958067',NULL,NULL,NULL,NULL,NULL,'',22,500.00,NULL,NULL,200.00,NULL,2,NULL,8,'2023-12-15 08:34:31','2023-12-15 08:34:31',NULL,NULL),(10,'','a-c channel','0000109401784',NULL,NULL,NULL,NULL,NULL,'',18,1000.00,NULL,NULL,650.00,NULL,2,NULL,9,'2023-12-15 08:35:01','2023-12-15 08:35:01',NULL,NULL),(16,'','25 wat','0000166452026',NULL,NULL,NULL,NULL,NULL,'',6,1000.00,NULL,NULL,350.00,NULL,7,1,14,'2023-12-15 08:47:45','2023-12-15 08:47:45',NULL,NULL),(17,'','45 wat','0000174025502',NULL,NULL,NULL,NULL,NULL,'',2,1200.00,NULL,NULL,650.00,NULL,7,1,15,'2023-12-15 08:49:32','2023-12-15 08:49:32',NULL,NULL),(18,'','25 wat','0000189943259',NULL,NULL,NULL,NULL,NULL,'',0,1000.00,NULL,NULL,550.00,NULL,7,3,16,'2023-12-15 08:50:14','2023-12-15 08:50:14',NULL,NULL),(19,'','sm 2030','0000198065058',NULL,NULL,NULL,NULL,NULL,'',7,750.00,NULL,NULL,450.00,NULL,7,5,18,'2023-12-15 08:53:14','2023-12-15 08:53:14',NULL,NULL),(20,'','ldno 2.1','0000202052951',NULL,NULL,NULL,NULL,NULL,'',4,500.00,NULL,NULL,200.00,NULL,7,NULL,19,'2023-12-15 08:56:18','2023-12-15 08:56:18',NULL,NULL),(21,'','33 wat','0000213645432',NULL,NULL,NULL,NULL,NULL,'',5,3200.00,NULL,NULL,2200.00,NULL,1,4,20,'2023-12-15 08:57:48','2023-12-15 08:57:48',NULL,NULL),(22,'','67 wat','0000221558496',NULL,NULL,NULL,NULL,NULL,'',4,1700.00,NULL,NULL,850.00,NULL,1,4,21,'2023-12-15 08:58:52','2023-12-15 08:58:52',NULL,NULL),(23,'','67 wat','0000231557137',NULL,NULL,NULL,NULL,NULL,'',3,1500.00,NULL,NULL,650.00,NULL,1,4,22,'2023-12-15 08:59:51','2023-12-15 08:59:51',NULL,NULL),(24,'','33 wat','0000248800608',NULL,NULL,NULL,NULL,NULL,'',4,3000.00,NULL,NULL,1800.00,NULL,1,2,23,'2023-12-15 09:01:25','2023-12-15 09:01:25',NULL,NULL),(25,'','67 wat','0000259696207',NULL,NULL,NULL,NULL,NULL,'',3,4000.00,NULL,NULL,2900.00,NULL,1,2,24,'2023-12-15 09:03:23','2023-12-15 09:03:23',NULL,1),(26,'','18 wat','0000261816723',NULL,NULL,NULL,NULL,NULL,'',3,2200.00,NULL,NULL,1100.00,NULL,1,1,25,'2023-12-15 09:05:03','2023-12-15 09:05:03',NULL,NULL),(27,'','12 wat','0000276436893',NULL,NULL,NULL,NULL,NULL,'',4,1500.00,NULL,NULL,850.00,NULL,1,2,26,'2023-12-15 09:05:45','2023-12-15 09:05:45',NULL,NULL),(28,'','18 wat','0000287390535',NULL,NULL,NULL,NULL,NULL,'',3,2500.00,NULL,NULL,1450.00,NULL,1,2,27,'2023-12-15 09:06:33','2023-12-15 09:06:33',NULL,NULL),(29,'','40 wat','0000299115898',NULL,NULL,NULL,NULL,NULL,'',4,2700.00,NULL,NULL,1700.00,NULL,1,6,28,'2023-12-15 09:10:01','2023-12-15 09:10:01',NULL,NULL),(30,'','30 wat','0000308406146',NULL,NULL,NULL,NULL,NULL,'',2,3500.00,NULL,NULL,2200.00,NULL,1,6,29,'2023-12-15 09:11:00','2023-12-15 09:11:00',NULL,NULL),(31,'','10 wat','0000314419635',NULL,NULL,NULL,NULL,NULL,'',2,1500.00,NULL,NULL,750.00,NULL,1,7,30,'2023-12-15 09:12:05','2023-12-15 09:12:05',NULL,NULL),(32,'','10 wat','0000328646577',NULL,NULL,NULL,NULL,NULL,'',2,1500.00,NULL,NULL,750.00,NULL,1,8,31,'2023-12-15 09:13:00','2023-12-15 09:13:00',NULL,NULL),(33,'','12 wat','0000336340764',NULL,NULL,NULL,NULL,NULL,'',2,1500.00,NULL,NULL,850.00,NULL,1,4,32,'2023-12-15 09:13:35','2023-12-15 09:13:35',NULL,NULL),(34,'','15 wat','0000349641544',NULL,NULL,NULL,NULL,NULL,'',5,1000.00,NULL,NULL,350.00,NULL,1,1,33,'2023-12-15 09:14:28','2023-12-15 09:14:28',NULL,NULL),(35,'','10 wat','0000357192182',NULL,NULL,NULL,NULL,NULL,'',3,1000.00,NULL,NULL,350.00,NULL,1,2,34,'2023-12-15 09:15:50','2023-12-15 09:15:50',NULL,NULL),(36,'','10 wat original','0000368942684',NULL,NULL,NULL,NULL,NULL,'',2,1700.00,NULL,NULL,1000.00,NULL,1,9,35,'2023-12-15 09:17:54','2023-12-15 09:17:54',NULL,NULL),(37,'','18 wat usb','0000373985768',NULL,NULL,NULL,NULL,NULL,'',2,1300.00,NULL,NULL,550.00,NULL,1,10,36,'2023-12-15 09:19:34','2023-12-15 09:19:34',NULL,NULL),(38,'','hoco iphone','0000383298896',NULL,NULL,NULL,NULL,NULL,'',3,1300.00,NULL,NULL,450.00,NULL,1,10,37,'2023-12-15 09:20:35','2023-12-15 09:20:35',NULL,NULL),(39,'','18 wat','0000393005330',NULL,NULL,NULL,NULL,NULL,'',3,1300.00,NULL,NULL,550.00,NULL,1,10,38,'2023-12-15 09:21:35','2023-12-15 09:21:35',NULL,NULL),(40,'','a303 18 wat','0000406710619',NULL,NULL,NULL,NULL,NULL,'',1,1300.00,NULL,NULL,500.00,NULL,1,NULL,39,'2023-12-15 09:28:41','2023-12-15 09:28:41',NULL,NULL),(41,'','usb original','0000419067182',NULL,NULL,NULL,NULL,NULL,'',3,500.00,NULL,NULL,200.00,NULL,7,6,40,'2023-12-15 09:31:01','2023-12-15 09:31:01',NULL,NULL),(42,'','usb original','0000421936759',NULL,NULL,NULL,NULL,NULL,'',9,500.00,NULL,NULL,200.00,NULL,7,4,41,'2023-12-15 09:32:26','2023-12-15 09:32:26',NULL,NULL),(43,'','type c original','0000437635530',NULL,NULL,NULL,NULL,NULL,'',4,650.00,NULL,NULL,270.00,NULL,7,4,42,'2023-12-15 09:33:42','2023-12-15 09:33:42',NULL,NULL),(44,'','type c original 33 wat','0000443781634',NULL,NULL,NULL,NULL,NULL,'',5,1200.00,NULL,NULL,550.00,NULL,7,11,43,'2023-12-15 09:35:53','2023-12-15 09:35:53',NULL,NULL),(45,'','type c original','0000453698588',NULL,NULL,NULL,NULL,NULL,'',4,650.00,NULL,NULL,350.00,NULL,7,1,44,'2023-12-15 09:36:56','2023-12-15 09:36:56',NULL,1),(46,'','usb original','0000466196620',NULL,NULL,NULL,NULL,NULL,'',4,600.00,NULL,NULL,250.00,NULL,7,1,45,'2023-12-15 09:38:55','2023-12-15 09:38:55',NULL,NULL),(47,'','type c original','0000473070715',NULL,NULL,NULL,NULL,NULL,'',2,650.00,NULL,NULL,350.00,NULL,7,2,46,'2023-12-15 09:39:58','2023-12-15 09:39:58',NULL,NULL),(48,'','usb original','0000486477860',NULL,NULL,NULL,NULL,NULL,'',4,650.00,NULL,NULL,250.00,NULL,7,2,47,'2023-12-15 09:40:48','2023-12-15 09:40:48',NULL,NULL),(49,'','33 wat couper','0000491218595',NULL,NULL,NULL,NULL,NULL,'',1,950.00,NULL,NULL,350.00,NULL,7,11,48,'2023-12-15 09:41:43','2023-12-15 09:41:43',NULL,NULL),(50,'','ls 372','0000509001218',NULL,NULL,NULL,NULL,NULL,'',4,550.00,NULL,NULL,230.00,NULL,7,NULL,49,'2023-12-15 09:43:26','2023-12-15 09:43:26',NULL,NULL),(51,'','x26','0000515251249',NULL,NULL,NULL,NULL,NULL,'',9,550.00,NULL,NULL,200.00,NULL,7,10,50,'2023-12-15 09:44:23','2023-12-15 09:44:23',NULL,NULL),(52,'','x37','0000522311066',NULL,NULL,NULL,NULL,NULL,'',6,550.00,NULL,NULL,180.00,NULL,7,10,51,'2023-12-15 09:45:11','2023-12-15 09:45:11',NULL,NULL),(53,'','bx51','0000532972844',NULL,NULL,NULL,NULL,NULL,'',5,550.00,NULL,NULL,250.00,NULL,7,12,52,'2023-12-15 09:46:28','2023-12-15 09:46:28',NULL,NULL),(54,'','x21','0000545054582',NULL,NULL,NULL,NULL,NULL,'',3,550.00,NULL,NULL,200.00,NULL,7,10,53,'2023-12-15 09:47:40','2023-12-15 09:47:40',NULL,NULL),(55,'','120c','0000558360854',NULL,NULL,NULL,NULL,NULL,'',2,550.00,NULL,NULL,200.00,NULL,7,10,54,'2023-12-15 09:55:39','2023-12-15 09:55:39',NULL,NULL),(56,'','sam chon','0000561237778',NULL,NULL,NULL,NULL,NULL,'',8,800.00,NULL,NULL,420.00,NULL,4,1,55,'2023-12-15 10:00:43','2023-12-15 10:00:43',NULL,NULL),(57,'','kit reno 5','0000572670199',NULL,NULL,NULL,NULL,NULL,'',7,1100.00,NULL,NULL,550.00,NULL,4,4,56,'2023-12-15 10:02:03','2023-12-15 10:02:03',NULL,NULL),(58,'','sam akj','0000586662920',NULL,NULL,NULL,NULL,NULL,'',3,1200.00,NULL,NULL,650.00,NULL,4,1,57,'2023-12-15 10:03:00','2023-12-15 10:03:00',NULL,NULL),(59,'','kit hoco original','0000594121372',NULL,NULL,NULL,NULL,NULL,'',3,1000.00,NULL,NULL,350.00,NULL,4,10,58,'2023-12-15 10:04:07','2023-12-15 10:04:07',NULL,NULL),(60,'','kit sam type c original','0000602591852',NULL,NULL,NULL,NULL,NULL,'',4,1300.00,NULL,NULL,850.00,NULL,4,1,59,'2023-12-15 10:05:04','2023-12-15 10:05:04',NULL,NULL),(61,'','sam chon couper original','0000617008741',NULL,NULL,NULL,NULL,NULL,'',5,550.00,NULL,NULL,300.00,NULL,4,1,60,'2023-12-15 10:06:29','2023-12-15 10:06:29',NULL,NULL),(62,'','kit orimo original','0000621664506',NULL,NULL,NULL,NULL,NULL,'',8,750.00,NULL,NULL,350.00,NULL,4,9,61,'2023-12-15 10:07:30','2023-12-15 10:07:30',NULL,NULL),(63,'','cable aux','0000633084415',NULL,NULL,NULL,NULL,NULL,'',9,350.00,NULL,NULL,150.00,NULL,9,NULL,62,'2023-12-15 10:09:17','2023-12-15 10:09:17',NULL,NULL),(64,'','kitman bluetouth','0000646982555',NULL,NULL,NULL,NULL,NULL,'',4,550.00,NULL,NULL,250.00,NULL,2,NULL,63,'2023-12-15 10:10:22','2023-12-15 10:10:22',NULL,NULL),(65,'','m46','0000656697104',NULL,NULL,NULL,NULL,NULL,'',2,1200.00,NULL,NULL,750.00,NULL,10,NULL,64,'2023-12-15 10:11:24','2023-12-15 10:11:24',NULL,NULL),(66,'','m1','0000667341164',NULL,NULL,NULL,NULL,NULL,'',1,900.00,NULL,NULL,500.00,NULL,10,NULL,65,'2023-12-15 10:11:56','2023-12-15 10:11:56',NULL,NULL),(67,'','yl05','0000671881137',NULL,NULL,NULL,NULL,NULL,'',1,950.00,NULL,NULL,550.00,NULL,10,NULL,66,'2023-12-15 10:12:31','2023-12-15 10:12:31',NULL,NULL),(68,'','g7','0000683524350',NULL,NULL,NULL,NULL,NULL,'',2,700.00,NULL,NULL,380.00,NULL,10,NULL,67,'2023-12-15 10:13:09','2023-12-15 10:13:09',NULL,NULL),(69,'','m2','0000692443338',NULL,NULL,NULL,NULL,NULL,'',2,1300.00,NULL,NULL,850.00,NULL,10,NULL,68,'2023-12-15 10:13:41','2023-12-15 10:13:41',NULL,NULL),(70,'','g39','0000702300361',NULL,NULL,NULL,NULL,NULL,'',2,1200.00,NULL,NULL,750.00,NULL,10,NULL,69,'2023-12-15 10:14:32','2023-12-15 10:14:32',NULL,NULL),(71,'','m50','0000711244465',NULL,NULL,NULL,NULL,NULL,'',1,1200.00,NULL,NULL,750.00,NULL,10,NULL,70,'2023-12-15 10:14:56','2023-12-15 10:14:56',NULL,NULL),(72,'','x10','0000726129450',NULL,NULL,NULL,NULL,NULL,'',1,900.00,NULL,NULL,500.00,NULL,10,NULL,71,'2023-12-15 10:15:24','2023-12-15 10:15:24',NULL,NULL),(73,'','Q8','0000739979950',NULL,NULL,NULL,NULL,NULL,'',1,900.00,NULL,NULL,500.00,NULL,10,NULL,72,'2023-12-15 10:15:55','2023-12-15 10:15:55',NULL,NULL),(74,'','hoco ac59','0000743139470',NULL,NULL,NULL,NULL,NULL,'',1,1250.00,NULL,NULL,850.00,NULL,11,NULL,73,'2023-12-15 10:17:34','2023-12-15 10:17:34',NULL,NULL),(75,'','h ct219','0000753328147',NULL,NULL,NULL,NULL,NULL,'',7,650.00,NULL,NULL,400.00,NULL,11,NULL,73,'2023-12-15 10:18:11','2023-12-15 10:18:11',NULL,NULL),(76,'','360','0000766088830',NULL,NULL,NULL,NULL,NULL,'',1,1100.00,NULL,NULL,700.00,NULL,11,NULL,73,'2023-12-15 10:18:55','2023-12-15 10:18:55',NULL,NULL),(77,'','f1908','0000779126321',NULL,NULL,NULL,NULL,NULL,'',1,700.00,NULL,NULL,350.00,NULL,11,NULL,73,'2023-12-15 10:19:24','2023-12-15 10:19:24',NULL,NULL),(78,'','hoco ca24','0000788798847',NULL,NULL,NULL,NULL,NULL,'',2,1550.00,NULL,NULL,1100.00,NULL,11,NULL,73,'2023-12-15 10:19:53','2023-12-15 10:19:53',NULL,NULL),(79,'','holder f019','0000799723920',NULL,NULL,NULL,NULL,NULL,'',2,1250.00,NULL,NULL,850.00,NULL,11,NULL,73,'2023-12-15 10:20:35','2023-12-15 10:20:35',NULL,NULL),(80,'','ldno 36 wat','0000805073254',NULL,NULL,NULL,NULL,NULL,'',1,1600.00,NULL,NULL,1100.00,NULL,1,NULL,74,'2023-12-15 10:22:15','2023-12-15 10:22:15',NULL,NULL),(81,'','ldno 33 wat','0000812479605',NULL,NULL,NULL,NULL,NULL,'',2,900.00,NULL,NULL,550.00,NULL,1,NULL,74,'2023-12-15 10:22:48','2023-12-15 10:22:48',NULL,NULL),(82,'','sam 25 wat','0000824686749',NULL,NULL,NULL,NULL,NULL,'',1,900.00,NULL,NULL,550.00,NULL,1,NULL,74,'2023-12-15 10:23:37','2023-12-15 10:23:37',NULL,NULL),(83,'','hoco z43','0000832613133',NULL,NULL,NULL,NULL,NULL,'',1,1100.00,NULL,NULL,650.00,NULL,1,NULL,74,'2023-12-15 10:24:07','2023-12-15 10:24:07',NULL,NULL),(84,'','s301','0000843921012',NULL,NULL,NULL,NULL,NULL,'',1,700.00,NULL,NULL,380.00,NULL,1,NULL,74,'2023-12-15 10:24:27','2023-12-15 10:24:27',NULL,NULL),(85,'','hoco z39','0000856510210',NULL,NULL,NULL,NULL,NULL,'',1,1050.00,NULL,NULL,650.00,NULL,1,NULL,74,'2023-12-15 10:24:53','2023-12-15 10:24:53',NULL,NULL),(86,'','ldno c17','0000863149557',NULL,NULL,NULL,NULL,NULL,'',4,750.00,NULL,NULL,450.00,NULL,1,NULL,74,'2023-12-15 10:25:17','2023-12-15 10:25:17',NULL,NULL),(87,'','z19','0000872753202',NULL,NULL,NULL,NULL,NULL,'',1,900.00,NULL,NULL,500.00,NULL,1,NULL,74,'2023-12-15 10:26:00','2023-12-15 10:26:00',NULL,NULL),(88,'','hoco z49','0000886030443',NULL,NULL,NULL,NULL,NULL,'',1,950.00,NULL,NULL,550.00,NULL,1,NULL,74,'2023-12-15 10:26:28','2023-12-15 10:26:28',NULL,NULL),(89,'','ldno car','0000891114824',NULL,NULL,NULL,NULL,NULL,'',1,750.00,NULL,NULL,420.00,NULL,1,NULL,74,'2023-12-15 10:26:52','2023-12-15 10:26:52',NULL,NULL),(90,'','honor 66 wat','0000902064216',NULL,NULL,NULL,NULL,NULL,'',1,2700.00,NULL,NULL,2000.00,NULL,1,NULL,74,'2023-12-15 10:27:16','2023-12-15 10:27:16',NULL,NULL),(91,'','sam ','0000913306411',NULL,NULL,NULL,NULL,NULL,'',9,300.00,NULL,NULL,150.00,NULL,1,NULL,74,'2023-12-15 10:27:55','2023-12-15 10:27:55',NULL,NULL),(92,'','char p6 pro lte','0000924585607',NULL,NULL,NULL,NULL,NULL,'',3,600.00,NULL,NULL,250.00,NULL,1,13,75,'2023-12-15 10:29:45','2023-12-15 10:29:45',NULL,NULL),(93,'','E1200','0000936729426',NULL,NULL,NULL,NULL,NULL,'',8,350.00,NULL,NULL,150.00,NULL,1,1,76,'2023-12-15 10:30:44','2023-12-15 10:30:44',NULL,NULL),(94,'','g810','0000945983758',NULL,NULL,NULL,NULL,NULL,'',4,350.00,NULL,NULL,150.00,NULL,1,1,77,'2023-12-15 10:31:42','2023-12-15 10:31:42',NULL,NULL),(95,'','gold usb+iphone','0000959244654',NULL,NULL,NULL,NULL,NULL,'',16,700.00,NULL,NULL,380.00,NULL,1,3,NULL,'2023-12-15 10:32:31','2023-12-15 10:32:31',NULL,NULL),(96,'','4gb','0000962340701',NULL,NULL,NULL,NULL,NULL,'',4,950.00,NULL,NULL,650.00,NULL,12,14,NULL,'2023-12-15 10:33:51','2023-12-15 10:33:51',NULL,NULL),(97,'','8gb','0000978925138',NULL,NULL,NULL,NULL,NULL,'',4,1000.00,NULL,NULL,700.00,NULL,12,14,NULL,'2023-12-15 10:34:24','2023-12-15 10:34:24',NULL,NULL),(98,'','16gb','0000986294394',NULL,NULL,NULL,NULL,NULL,'',2,1350.00,NULL,NULL,950.00,NULL,12,14,NULL,'2023-12-15 10:34:46','2023-12-15 10:34:46',NULL,NULL),(99,'','32gb','0000993080331',NULL,NULL,NULL,NULL,NULL,'',3,1450.00,NULL,NULL,1050.00,NULL,12,14,NULL,'2023-12-15 10:35:06','2023-12-15 10:35:06',NULL,NULL),(100,'','64gb','0001007320054',NULL,NULL,NULL,NULL,NULL,'',2,1900.00,NULL,NULL,1400.00,NULL,13,NULL,78,'2023-12-15 10:37:25','2023-12-15 10:37:25',NULL,NULL),(101,'','128gb','0001015366808',NULL,NULL,NULL,NULL,NULL,'',2,2200.00,NULL,NULL,1600.00,NULL,13,NULL,78,'2023-12-15 11:06:27','2023-12-15 11:06:27',NULL,NULL),(102,'','16gb','0001021288484',NULL,NULL,NULL,NULL,NULL,'',2,1400.00,NULL,NULL,900.00,NULL,13,NULL,78,'2023-12-15 11:08:01','2023-12-15 11:08:01',NULL,NULL),(103,'','Infinix smart 7 4/64','0001036657732',NULL,NULL,NULL,NULL,NULL,'',1,19500.00,NULL,NULL,16200.00,NULL,3,8,NULL,'2023-12-15 11:09:10','2023-12-15 11:09:10',NULL,NULL),(104,'','32gb','0001043467577',NULL,NULL,NULL,NULL,NULL,'',1,1600.00,NULL,NULL,1100.00,NULL,13,NULL,78,'2023-12-15 11:09:55','2023-12-15 11:09:55',NULL,NULL),(105,'','4gb','0001052399739',NULL,NULL,NULL,NULL,NULL,'',4,600.00,NULL,NULL,320.00,NULL,13,NULL,79,'2023-12-15 11:10:53','2023-12-15 11:10:53',NULL,NULL),(106,'','2gb','0001061084565',NULL,NULL,NULL,NULL,NULL,'',3,450.00,NULL,NULL,280.00,NULL,13,NULL,79,'2023-12-15 11:11:17','2023-12-15 11:11:17',NULL,NULL),(107,'','64gb','0001072837228',NULL,NULL,NULL,NULL,NULL,'',2,1200.00,NULL,NULL,750.00,NULL,13,NULL,79,'2023-12-15 11:11:46','2023-12-15 11:11:46',NULL,NULL),(108,'','16gb','0001081216441',NULL,NULL,NULL,NULL,NULL,'',4,1100.00,NULL,NULL,550.00,NULL,13,NULL,79,'2023-12-15 11:12:08','2023-12-15 11:12:08',NULL,NULL),(109,'','32gb','0001095006625',NULL,NULL,NULL,NULL,NULL,'',3,1300.00,NULL,NULL,650.00,NULL,13,NULL,79,'2023-12-15 11:12:45','2023-12-15 11:12:45',NULL,NULL),(110,'','Buzz 4 prime','0001105129122',NULL,NULL,NULL,NULL,NULL,'2Go ram 32Go',2,16500.00,NULL,NULL,14000.00,NULL,3,15,NULL,'2023-12-15 11:12:51','2023-12-15 11:12:51',NULL,NULL),(111,'','8gb','0001111432599',NULL,NULL,NULL,NULL,NULL,'',5,950.00,NULL,NULL,450.00,NULL,13,NULL,79,'2023-12-15 11:13:07','2023-12-15 11:13:07',NULL,NULL),(112,'','Wiko t50 6/128','0001124943822',NULL,NULL,NULL,NULL,NULL,'',1,24300.00,NULL,NULL,19000.00,NULL,NULL,16,NULL,'2023-12-15 11:14:40','2023-12-15 11:14:40',NULL,NULL),(113,'','otg iphone','0001138933796',NULL,NULL,NULL,NULL,NULL,'',8,650.00,NULL,NULL,350.00,NULL,14,NULL,80,'2023-12-15 11:14:58','2023-12-15 11:14:58',NULL,NULL),(114,'','Otg huawei','0001143541542',NULL,NULL,NULL,NULL,NULL,'',11,750.00,NULL,NULL,450.00,NULL,14,NULL,80,'2023-12-15 11:16:07','2023-12-15 11:16:07',NULL,1),(115,'','Ace buzz 3 plus - 3/32','0001159879905',NULL,NULL,NULL,NULL,NULL,'',1,16500.00,NULL,NULL,14000.00,NULL,3,15,NULL,'2023-12-15 11:16:08','2023-12-15 11:16:08',NULL,NULL),(116,'','Infinix hot30i','0001168445030',NULL,NULL,NULL,NULL,NULL,'8/128',1,25300.00,NULL,NULL,22800.00,NULL,3,8,NULL,'2023-12-15 11:16:49','2023-12-15 11:16:49',NULL,NULL),(117,'','gs02','0001178970317',NULL,NULL,NULL,NULL,NULL,'',3,750.00,NULL,NULL,450.00,NULL,14,NULL,81,'2023-12-15 11:17:06','2023-12-15 11:17:06',NULL,NULL),(118,'','gs10','0001189240195',NULL,NULL,NULL,NULL,NULL,'',1,1500.00,NULL,NULL,1050.00,NULL,14,NULL,81,'2023-12-15 11:17:28','2023-12-15 11:17:28',NULL,NULL),(119,'','Redmi 9a','0001192160329',NULL,NULL,NULL,NULL,NULL,'4/64',0,21000.00,NULL,NULL,17000.00,NULL,3,2,NULL,'2023-12-15 11:17:31','2023-12-15 11:17:31',NULL,NULL),(120,'','Oppo a78 8 256','0001203133373',NULL,NULL,NULL,NULL,NULL,'8/256',1,43500.00,NULL,NULL,40500.00,NULL,3,4,NULL,'2023-12-15 11:18:12','2023-12-15 11:18:12',NULL,NULL),(121,'','sam type c ','0001219750540',NULL,NULL,NULL,NULL,NULL,'',4,550.00,NULL,NULL,250.00,NULL,14,NULL,81,'2023-12-15 11:18:36','2023-12-15 11:18:36',NULL,NULL),(122,'','Samsung a14 - 4/64','0001228817814',NULL,NULL,NULL,NULL,NULL,'',-2,28500.00,NULL,NULL,26500.00,NULL,3,1,NULL,'2023-12-15 11:19:41','2023-12-15 11:19:41',NULL,NULL),(123,'','sam usb','0001237274639',NULL,NULL,NULL,NULL,NULL,'',8,450.00,NULL,NULL,150.00,NULL,14,NULL,81,'2023-12-15 11:19:51','2023-12-15 11:19:51',NULL,NULL),(124,'','Samsung a04e-3/32','0001241627964',NULL,NULL,NULL,NULL,NULL,'',1,20500.00,NULL,NULL,18500.00,NULL,3,1,NULL,'2023-12-15 11:20:26','2023-12-15 11:20:26',NULL,NULL),(125,'','best choice type c','0001253619711',NULL,NULL,NULL,NULL,NULL,'',9,450.00,NULL,NULL,150.00,NULL,14,NULL,81,'2023-12-15 11:20:29','2023-12-15 11:20:29',NULL,NULL),(126,'','Redmi 10a','0001264484315',NULL,NULL,NULL,NULL,NULL,'2/32',1,20500.00,NULL,NULL,18800.00,NULL,3,2,NULL,'2023-12-15 11:21:08','2023-12-15 11:21:08',NULL,NULL),(127,'','bracelet watch','0001278323938',NULL,NULL,NULL,NULL,NULL,'',24,750.00,NULL,NULL,450.00,NULL,15,NULL,NULL,'2023-12-15 11:21:33','2023-12-15 11:21:33',NULL,NULL),(128,'','Condor l5 pro','0001288486388',NULL,NULL,NULL,NULL,NULL,'3/32',1,15200.00,NULL,NULL,12500.00,NULL,3,13,NULL,'2023-12-15 11:21:44','2023-12-15 11:21:44',NULL,NULL),(129,'','A914','0001297699120',NULL,NULL,NULL,NULL,NULL,'',11,350.00,NULL,NULL,70.00,NULL,7,NULL,NULL,'2023-12-15 11:23:10','2023-12-15 11:23:10',NULL,NULL),(130,'','master','0001306381879',NULL,NULL,NULL,NULL,NULL,'',7,550.00,NULL,NULL,200.00,NULL,7,NULL,NULL,'2023-12-15 11:23:42','2023-12-15 11:23:42',NULL,NULL),(131,'','tik tok','0001314877821',NULL,NULL,NULL,NULL,NULL,'',16,350.00,NULL,NULL,150.00,NULL,4,NULL,NULL,'2023-12-15 11:24:12','2023-12-15 11:24:12',NULL,NULL),(132,'','Realme c55-6/128','0001329392944',NULL,NULL,NULL,NULL,NULL,'',3,35300.00,NULL,NULL,32800.00,NULL,3,17,NULL,'2023-12-15 11:24:21','2023-12-15 11:24:21',NULL,NULL),(133,'','celebrate g4','0001338893524',NULL,NULL,NULL,NULL,NULL,'',10,700.00,NULL,NULL,380.00,NULL,4,NULL,NULL,'2023-12-15 11:24:49','2023-12-15 11:24:49',NULL,NULL),(134,'','Infinix hot20i-4/128','0001342493635',NULL,NULL,NULL,NULL,NULL,'',1,22800.00,NULL,NULL,18800.00,NULL,3,8,NULL,'2023-12-15 11:25:04','2023-12-15 11:25:04',NULL,NULL),(135,'','hoco n70','0001357455253',NULL,NULL,NULL,NULL,NULL,'',3,650.00,NULL,NULL,320.00,NULL,4,10,NULL,'2023-12-15 11:25:13','2023-12-15 11:25:13',NULL,NULL),(136,'','Oppo a17k','0001364212160',NULL,NULL,NULL,NULL,NULL,'3/64',3,25200.00,NULL,NULL,22800.00,NULL,3,4,NULL,'2023-12-15 11:25:37','2023-12-15 11:25:37',NULL,NULL),(137,'','master 18 wat xnr','0001376679050',NULL,NULL,NULL,NULL,NULL,'',6,1300.00,NULL,NULL,650.00,NULL,1,NULL,NULL,'2023-12-15 11:26:02','2023-12-15 11:26:02',NULL,NULL),(138,'','Samsung f13','0001389676411',NULL,NULL,NULL,NULL,NULL,'4/64',2,28500.00,NULL,NULL,25350.00,NULL,3,1,NULL,'2023-12-15 11:26:24','2023-12-15 11:26:24',NULL,NULL),(139,'','iphone couper','0001393029791',NULL,NULL,NULL,NULL,NULL,'',5,800.00,NULL,NULL,320.00,NULL,1,3,NULL,'2023-12-15 11:26:50','2023-12-15 11:26:50',NULL,NULL),(140,'','messak','0001403437608',NULL,NULL,NULL,NULL,NULL,'',8,350.00,NULL,NULL,200.00,NULL,1,NULL,NULL,'2023-12-15 11:27:18','2023-12-15 11:27:18',NULL,NULL),(141,'','Redmi12c-4/128','0001411674323',NULL,NULL,NULL,NULL,NULL,'',1,25900.00,NULL,NULL,24500.00,NULL,3,2,NULL,'2023-12-15 11:27:28','2023-12-15 11:27:28',NULL,NULL),(142,'','6230','0001429914893',NULL,NULL,NULL,NULL,NULL,'',4,350.00,NULL,NULL,150.00,NULL,1,NULL,NULL,'2023-12-15 11:27:41','2023-12-15 11:27:41',NULL,NULL),(143,'','Ace buzz4 note-3/32','0001436742991',NULL,NULL,NULL,NULL,NULL,'',1,16900.00,NULL,NULL,13500.00,NULL,3,15,NULL,'2023-12-15 11:28:13','2023-12-15 11:28:13',NULL,NULL),(144,'','ta3 b7ar','0001446921515',NULL,NULL,NULL,NULL,NULL,'',3,550.00,NULL,NULL,250.00,NULL,2,NULL,NULL,'2023-12-15 11:28:40','2023-12-15 11:28:40',NULL,NULL),(145,'','Realme c55-8/256','0001458042901',NULL,NULL,NULL,NULL,NULL,'',6,38300.00,NULL,NULL,35400.00,NULL,3,17,NULL,'2023-12-15 11:28:51','2023-12-15 11:28:51',NULL,NULL),(146,'','khatem 360','0001466785890',NULL,NULL,NULL,NULL,NULL,'',3,350.00,NULL,NULL,120.00,NULL,NULL,NULL,NULL,'2023-12-15 11:29:10','2023-12-15 11:29:10',NULL,NULL),(147,'','khatem motif','0001478028831',NULL,NULL,NULL,NULL,NULL,'',67,200.00,NULL,NULL,60.00,NULL,NULL,NULL,NULL,'2023-12-15 11:29:33','2023-12-15 11:29:33',NULL,NULL),(148,'','Redmi note 11e 5G','0001484688821',NULL,NULL,NULL,NULL,NULL,'4/128',1,33500.00,NULL,NULL,31500.00,NULL,3,2,NULL,'2023-12-15 11:29:46','2023-12-15 11:29:46',NULL,NULL),(149,'','boite charge','0001496050739',NULL,NULL,NULL,NULL,NULL,'',36,200.00,NULL,NULL,100.00,NULL,1,1,74,'2023-12-15 11:31:02','2023-12-15 11:31:02',NULL,NULL),(150,'','type c normale','0001507489114',NULL,NULL,NULL,NULL,NULL,'',11,350.00,NULL,NULL,100.00,NULL,7,NULL,NULL,'2023-12-15 11:31:42','2023-12-15 11:31:42',NULL,NULL),(151,'','Ace clever 3 -6/128','0001516860003',NULL,NULL,NULL,NULL,NULL,'',2,21500.00,NULL,NULL,18500.00,NULL,3,15,NULL,'2023-12-15 11:33:49','2023-12-15 11:33:49',NULL,NULL),(152,'','chargeur gold iphone 1.2','0001528168999',NULL,NULL,NULL,NULL,NULL,'',6,600.00,NULL,NULL,150.00,NULL,1,NULL,NULL,'2023-12-15 11:34:00','2023-12-15 11:34:00',NULL,NULL),(153,'','Ace urban 3 - 4/64','0001537652670',NULL,NULL,NULL,NULL,NULL,'',1,18500.00,NULL,NULL,15000.00,NULL,3,15,NULL,'2023-12-15 11:34:30','2023-12-15 11:34:30',NULL,NULL),(154,'','d880','0001548843517',NULL,NULL,NULL,NULL,NULL,'',5,350.00,NULL,NULL,150.00,NULL,1,NULL,NULL,'2023-12-15 11:34:39','2023-12-15 11:34:39',NULL,NULL),(155,'','mesmar','0001553079857',NULL,NULL,NULL,NULL,NULL,'',9,350.00,NULL,NULL,150.00,NULL,1,NULL,NULL,'2023-12-15 11:35:03','2023-12-15 11:35:03',NULL,NULL),(156,'','Samsung a03','0001567814079',NULL,NULL,NULL,NULL,NULL,'3/32',0,20600.00,NULL,NULL,19000.00,NULL,3,1,NULL,'2023-12-15 11:35:21','2023-12-15 11:35:21',NULL,NULL),(157,'','50000 amph','0001578562150',NULL,NULL,NULL,NULL,NULL,'',2,7500.00,NULL,NULL,5000.00,NULL,16,10,NULL,'2023-12-15 11:36:16','2023-12-15 11:36:16',NULL,NULL),(158,'','Redmi a2 plus','0001581045695',NULL,NULL,NULL,NULL,NULL,'2/32',0,18800.00,NULL,NULL,16800.00,NULL,3,2,NULL,'2023-12-15 11:36:19','2023-12-15 11:36:19',NULL,NULL),(159,'','Redmi 9c','0001592067815',NULL,NULL,NULL,NULL,NULL,'3/64',1,24500.00,NULL,NULL,23000.00,NULL,3,2,NULL,'2023-12-15 11:37:36','2023-12-15 11:37:36',NULL,NULL),(160,'','20000 amph 18 wat','0001603310015',NULL,NULL,NULL,NULL,NULL,'',2,4800.00,NULL,NULL,3100.00,NULL,16,18,NULL,'2023-12-15 11:37:49','2023-12-15 11:37:49',NULL,NULL),(161,'','Redmi 9a -2/32','0001612070399',NULL,NULL,NULL,NULL,NULL,'',1,18800.00,NULL,NULL,16500.00,NULL,3,2,NULL,'2023-12-15 11:38:09','2023-12-15 11:38:09',NULL,NULL),(162,'','g110 b 30000 amph 22 wat','0001623326881',NULL,NULL,NULL,NULL,NULL,'',2,5500.00,NULL,NULL,3500.00,NULL,16,10,NULL,'2023-12-15 11:38:39','2023-12-15 11:38:39',NULL,NULL),(163,'','Ace buzz 4 - 3/32','0001639939426',NULL,NULL,NULL,NULL,NULL,'',0,16500.00,NULL,NULL,14000.00,NULL,3,15,NULL,'2023-12-15 11:39:11','2023-12-15 11:39:11',NULL,NULL),(164,'','g110 a 2000 amph 22 wat','0001642618486',NULL,NULL,NULL,NULL,NULL,'',2,5000.00,NULL,NULL,3000.00,NULL,16,10,NULL,'2023-12-15 11:39:24','2023-12-15 11:39:24',NULL,NULL),(165,'','g102 1000 amph  20 watt','0001656903677',NULL,NULL,NULL,NULL,NULL,'',1,3700.00,NULL,NULL,2200.00,NULL,16,10,NULL,'2023-12-15 11:40:10','2023-12-15 11:40:10',NULL,NULL),(166,'','yosondra 30000 amph','0001663404754',NULL,NULL,NULL,NULL,NULL,'',1,6500.00,NULL,NULL,4800.00,NULL,16,NULL,NULL,'2023-12-15 11:40:53','2023-12-15 11:40:53',NULL,NULL),(167,'','Samsung a04','0001672723723',NULL,NULL,NULL,NULL,NULL,'4/64',0,22500.00,NULL,NULL,20000.00,NULL,3,1,NULL,'2023-12-15 11:41:00','2023-12-15 11:41:00',NULL,NULL),(168,'','Samsung m13','0001685238993',NULL,NULL,NULL,NULL,NULL,'4/64',1,28500.00,NULL,NULL,26500.00,NULL,3,1,NULL,'2023-12-15 11:41:42','2023-12-15 11:41:42',NULL,NULL),(169,'','C005 2030','0001692810564',NULL,NULL,NULL,NULL,NULL,'',6,2400.00,NULL,NULL,1800.00,NULL,8,NULL,NULL,'2023-12-15 11:42:31','2023-12-15 11:42:31',NULL,NULL),(170,'','Samsung a04s','0001701683998',NULL,NULL,NULL,NULL,NULL,'4/64',1,26800.00,NULL,NULL,24800.00,NULL,3,1,NULL,'2023-12-15 11:43:00','2023-12-15 11:43:00',NULL,NULL),(171,'','smart 2030','0001711606741',NULL,NULL,NULL,NULL,NULL,'',0,2400.00,NULL,NULL,1750.00,NULL,8,5,NULL,'2023-12-15 11:43:04','2023-12-15 11:43:04',NULL,NULL),(172,'','Airdots couper','0001729772476',NULL,NULL,NULL,NULL,NULL,'',5,1750.00,NULL,NULL,900.00,NULL,17,2,NULL,'2023-12-15 11:44:58','2023-12-15 11:44:58',NULL,NULL),(173,'','Lp 40','0001738223495',NULL,NULL,NULL,NULL,NULL,'',3,2200.00,NULL,NULL,1250.00,NULL,17,19,NULL,'2023-12-15 11:46:33','2023-12-15 11:46:33',NULL,NULL),(174,'','Redmi note 12 - 6/128','0001746233806',NULL,NULL,NULL,NULL,NULL,'',1,36700.00,NULL,NULL,34300.00,NULL,3,2,NULL,'2023-12-15 11:47:10','2023-12-15 11:47:10',NULL,NULL),(175,'','Airpods pro','0001754872493',NULL,NULL,NULL,NULL,NULL,'',14,2200.00,NULL,NULL,1450.00,NULL,17,3,NULL,'2023-12-15 11:47:45','2023-12-15 11:47:45',NULL,NULL),(176,'','Airpods 2 pro','0001767455560',NULL,NULL,NULL,NULL,NULL,'',4,2500.00,NULL,NULL,1400.00,NULL,17,3,NULL,'2023-12-15 11:48:18','2023-12-15 11:48:18',NULL,NULL),(177,'','Ew43','0001772199374',NULL,NULL,NULL,NULL,NULL,'',4,2800.00,NULL,NULL,1800.00,NULL,17,10,NULL,'2023-12-15 11:49:24','2023-12-15 11:49:24',NULL,NULL),(178,'','S01s','0001785549036',NULL,NULL,NULL,NULL,NULL,'',1,2800.00,NULL,NULL,1800.00,NULL,17,10,NULL,'2023-12-15 11:49:47','2023-12-15 11:49:47',NULL,NULL),(179,'','Realme c53','0001791881144',NULL,NULL,NULL,NULL,NULL,'6/128',1,33200.00,NULL,NULL,30500.00,NULL,3,17,NULL,'2023-12-15 11:49:56','2023-12-15 11:49:56',NULL,NULL),(180,'','W05+','0001805791414',NULL,NULL,NULL,NULL,NULL,'',2,2800.00,NULL,NULL,1800.00,NULL,17,10,NULL,'2023-12-15 11:50:22','2023-12-15 11:50:22',NULL,NULL),(181,'','W03+','0001816361026',NULL,NULL,NULL,NULL,NULL,'',4,2950.00,NULL,NULL,1700.00,NULL,17,10,NULL,'2023-12-15 11:50:48','2023-12-15 11:50:48',NULL,NULL),(182,'','Remdi note 10 5G - 6/128','0001823371162',NULL,NULL,NULL,NULL,NULL,'',1,34500.00,NULL,NULL,33500.00,NULL,3,2,NULL,'2023-12-15 11:51:00','2023-12-15 11:51:00',NULL,NULL),(183,'','Sw03s','0001834839835',NULL,NULL,NULL,NULL,NULL,'',1,2950.00,NULL,NULL,1700.00,NULL,17,10,NULL,'2023-12-15 11:51:24','2023-12-15 11:51:24',NULL,NULL),(184,'','Oppo a54s - 4/128','0001847059695',NULL,NULL,NULL,NULL,NULL,'',1,32500.00,NULL,NULL,30500.00,NULL,3,4,NULL,'2023-12-15 11:51:36','2023-12-15 11:51:36',NULL,NULL),(185,'','Airpods 3','0001859853878',NULL,NULL,NULL,NULL,NULL,'',2,2500.00,NULL,NULL,1400.00,NULL,17,3,NULL,'2023-12-15 11:51:50','2023-12-15 11:51:50',NULL,NULL),(186,'','Oppo a17','0001869180605',NULL,NULL,NULL,NULL,NULL,'4/64',1,28500.00,NULL,NULL,23000.00,NULL,3,4,NULL,'2023-12-15 11:52:11','2023-12-15 11:52:11',NULL,NULL),(187,'','Lp6','0001877244030',NULL,NULL,NULL,NULL,NULL,'',1,5600.00,NULL,NULL,4200.00,NULL,17,19,NULL,'2023-12-15 11:52:31','2023-12-15 11:52:31',NULL,NULL),(188,'','Redmi 13c','0001888058848',NULL,NULL,NULL,NULL,NULL,'8/256',1,35200.00,NULL,NULL,29000.00,NULL,3,2,NULL,'2023-12-15 11:52:42','2023-12-15 11:52:42',NULL,NULL),(189,'','X90','0001898050511',NULL,NULL,NULL,NULL,NULL,'',1,2500.00,NULL,NULL,1500.00,NULL,17,19,NULL,'2023-12-15 11:53:11','2023-12-15 11:53:11',NULL,NULL),(190,'','Oppo a78 8 128','0001902512417',NULL,NULL,NULL,NULL,NULL,'8/128',0,40500.00,NULL,NULL,36800.00,NULL,3,4,NULL,'2023-12-15 11:53:20','2023-12-15 11:53:20',NULL,NULL),(191,'','W45','0001919354147',NULL,NULL,NULL,NULL,NULL,'',1,2950.00,NULL,NULL,1700.00,NULL,17,10,NULL,'2023-12-15 11:53:46','2023-12-15 11:53:46',NULL,NULL),(192,'','Realme c51 - 4/64','0001922909549',NULL,NULL,NULL,NULL,NULL,'',1,25900.00,NULL,NULL,23000.00,NULL,3,17,NULL,'2023-12-15 11:54:12','2023-12-15 11:54:12',NULL,NULL),(193,'','W46','0001936651434',NULL,NULL,NULL,NULL,NULL,'',1,2950.00,NULL,NULL,1700.00,NULL,17,10,NULL,'2023-12-15 11:54:56','2023-12-15 11:54:56',NULL,NULL),(194,'','Oppo a16 - 4/64','0001942378141',NULL,NULL,NULL,NULL,NULL,'',1,28200.00,NULL,NULL,25500.00,NULL,3,4,NULL,'2023-12-15 11:55:06','2023-12-15 11:55:06',NULL,NULL),(195,'','Realme 11 8/256','0001955002217',NULL,NULL,NULL,NULL,NULL,'8/265',1,42800.00,NULL,NULL,35500.00,NULL,3,17,NULL,'2023-12-15 11:56:09','2023-12-15 11:56:09',NULL,NULL),(196,'','Bd 1 mini','0001961770704',NULL,NULL,NULL,NULL,NULL,'',1,4200.00,NULL,NULL,2800.00,NULL,17,20,NULL,'2023-12-15 11:56:14','2023-12-15 11:56:14',NULL,NULL),(197,'','Mi bro m1','0001971254997',NULL,NULL,NULL,NULL,NULL,'',1,5500.00,NULL,NULL,3800.00,NULL,17,20,NULL,'2023-12-15 11:57:00','2023-12-15 11:57:00',NULL,NULL),(198,'','Redmi a2 plus','0001989509034',NULL,NULL,NULL,NULL,NULL,'3/64',3,21200.00,NULL,NULL,18000.00,NULL,3,2,NULL,'2023-12-15 11:57:04','2023-12-15 11:57:04',NULL,NULL),(199,'','Atouche WT8.UltraMax','0001999717351',NULL,NULL,NULL,NULL,NULL,'',1,7500.00,NULL,NULL,5500.00,NULL,8,NULL,NULL,'2023-12-15 11:58:05','2023-12-15 11:58:05',NULL,NULL),(200,'','X8 T Ultra','0002001937149',NULL,NULL,NULL,NULL,NULL,'',1,4200.00,NULL,NULL,2800.00,NULL,8,NULL,NULL,'2023-12-15 11:58:58','2023-12-15 11:58:58',NULL,NULL),(201,'','Gst','0002019497291',NULL,NULL,NULL,NULL,NULL,'',1,7500.00,NULL,NULL,5500.00,NULL,8,21,NULL,'2023-12-15 11:59:44','2023-12-15 11:59:44',NULL,NULL),(202,'','Gs','0002021354520',NULL,NULL,NULL,NULL,NULL,'',1,7500.00,NULL,NULL,5500.00,NULL,8,21,NULL,'2023-12-15 12:00:14','2023-12-15 12:00:14',NULL,NULL),(203,'','Celebrate W7','0002033390905',NULL,NULL,NULL,NULL,NULL,'',1,4000.00,NULL,NULL,3000.00,NULL,17,NULL,NULL,'2023-12-15 12:00:57','2023-12-15 12:00:57',NULL,NULL),(204,'','Air-11','0002045105702',NULL,NULL,NULL,NULL,NULL,'',1,4500.00,NULL,NULL,3200.00,NULL,17,20,NULL,'2023-12-15 12:01:34','2023-12-15 12:01:34',NULL,NULL),(205,'','M10','0002056469619',NULL,NULL,NULL,NULL,NULL,'',1,1500.00,NULL,NULL,900.00,NULL,17,NULL,NULL,'2023-12-15 12:02:19','2023-12-15 12:02:19',NULL,NULL),(206,'','Awei','0002062084240',NULL,NULL,NULL,NULL,NULL,'',1,3200.00,NULL,NULL,2200.00,NULL,17,NULL,NULL,'2023-12-15 12:02:57','2023-12-15 12:02:57',NULL,NULL),(207,'','Es 2021','0002071674746',NULL,NULL,NULL,NULL,NULL,'',1,4200.00,NULL,NULL,2800.00,NULL,17,10,NULL,'2023-12-15 12:03:57','2023-12-15 12:03:57',NULL,NULL),(208,'','Oppo a1x 5G','0002088552648',NULL,NULL,NULL,NULL,NULL,'',2,33500.00,NULL,NULL,30500.00,NULL,3,4,NULL,'2023-12-15 12:04:27','2023-12-15 12:04:27',NULL,NULL),(209,'','b  R50i','0002095154910',NULL,NULL,NULL,NULL,NULL,'',2,5500.00,NULL,NULL,3500.00,NULL,17,18,NULL,'2023-12-15 12:04:50','2023-12-15 12:04:50',NULL,NULL),(210,'','Redmi 10','0002105404813',NULL,NULL,NULL,NULL,NULL,'4/128',0,26900.00,NULL,NULL,24500.00,NULL,3,2,NULL,'2023-12-15 12:04:59','2023-12-15 12:04:59',NULL,NULL),(211,'','Realme 8 5G','0002112276892',NULL,NULL,NULL,NULL,NULL,'4/128',0,27000.00,NULL,NULL,24500.00,NULL,3,17,NULL,'2023-12-15 12:05:33','2023-12-15 12:05:33',NULL,NULL),(212,'','AirBuds pro Org','0002128399578',NULL,NULL,NULL,NULL,NULL,'',2,3750.00,NULL,NULL,2500.00,NULL,17,18,NULL,'2023-12-15 12:05:47','2023-12-15 12:05:47',NULL,NULL),(213,'','Realme c25y','0002136984933',NULL,NULL,NULL,NULL,NULL,'4/128',1,27500.00,NULL,NULL,24500.00,NULL,3,17,NULL,'2023-12-15 12:06:10','2023-12-15 12:06:10',NULL,NULL),(214,'','Realme c21y','0002145096160',NULL,NULL,NULL,NULL,NULL,'4/64',1,25200.00,NULL,NULL,23500.00,NULL,3,17,NULL,'2023-12-15 12:06:54','2023-12-15 12:06:54',NULL,NULL),(215,'','Hx 05','0002154005764',NULL,NULL,NULL,NULL,NULL,'',1,3500.00,NULL,NULL,2300.00,NULL,17,NULL,NULL,'2023-12-15 12:29:44','2023-12-15 12:29:44',NULL,NULL),(216,'','Samsung a34 5g','0002165940702',NULL,NULL,NULL,NULL,NULL,'8/128',1,54300.00,NULL,NULL,51500.00,NULL,3,1,NULL,'2023-12-15 12:29:56','2023-12-15 12:29:56',NULL,NULL),(217,'','Realme narzo50','0002177638482',NULL,NULL,NULL,NULL,NULL,'4/128',0,27600.00,NULL,NULL,23800.00,NULL,3,17,NULL,'2023-12-15 12:31:12','2023-12-15 12:31:12',NULL,NULL),(218,'','Mf 680s','0002187091086',NULL,NULL,NULL,NULL,NULL,'',1,5600.00,NULL,NULL,4300.00,NULL,18,NULL,82,'2023-12-15 12:31:23','2023-12-15 12:31:23',NULL,NULL),(219,'','M80','0002197104301',NULL,NULL,NULL,NULL,NULL,'',2,5600.00,NULL,NULL,4300.00,NULL,18,NULL,82,'2023-12-15 12:31:48','2023-12-15 12:31:48',NULL,NULL),(220,'','Realme c33 4/64','0002202923705',NULL,NULL,NULL,NULL,NULL,'4/64',1,25800.00,NULL,NULL,23500.00,NULL,3,17,NULL,'2023-12-15 12:32:16','2023-12-15 12:32:16',NULL,NULL),(221,'','Top link','0002217753359',NULL,NULL,NULL,NULL,NULL,'',1,5600.00,NULL,NULL,4300.00,NULL,18,NULL,82,'2023-12-15 12:32:18','2023-12-15 12:32:18',NULL,NULL),(222,'','T800 ultra','0002225068131',NULL,NULL,NULL,NULL,NULL,'',5,2300.00,NULL,NULL,1500.00,NULL,8,NULL,NULL,'2023-12-15 12:33:12','2023-12-15 12:33:12',NULL,NULL),(223,'','Realme c33 4/128','0002234627916',NULL,NULL,NULL,NULL,NULL,'4/128',2,28500.00,NULL,NULL,24800.00,NULL,3,17,NULL,'2023-12-15 12:33:35','2023-12-15 12:33:35',NULL,NULL),(224,'','X8 ultra','0002244295921',NULL,NULL,NULL,NULL,NULL,'',5,4200.00,NULL,NULL,2800.00,NULL,8,NULL,NULL,'2023-12-15 12:33:43','2023-12-15 12:33:43',NULL,NULL),(225,'','Watch','0002255892164',NULL,NULL,NULL,NULL,NULL,'',1,5500.00,NULL,NULL,4500.00,NULL,8,10,NULL,'2023-12-15 12:34:04','2023-12-15 12:34:04',NULL,NULL),(226,'','Samsung m13','0002264674058',NULL,NULL,NULL,NULL,NULL,'4/128',1,31200.00,NULL,NULL,29500.00,NULL,3,1,NULL,'2023-12-15 12:34:12','2023-12-15 12:34:12',NULL,NULL),(227,'','Gs7','0002273947631',NULL,NULL,NULL,NULL,NULL,'',1,5500.00,NULL,NULL,4500.00,NULL,8,NULL,NULL,'2023-12-15 12:34:28','2023-12-15 12:34:28',NULL,NULL),(228,'','Realme c51','0002288371124',NULL,NULL,NULL,NULL,NULL,'4/128',2,28200.00,NULL,NULL,24600.00,NULL,3,17,NULL,'2023-12-15 12:35:10','2023-12-15 12:35:10',NULL,NULL),(229,'','5v.3.6A 18 wat','0002297924137',NULL,NULL,NULL,NULL,NULL,'',2,750.00,NULL,NULL,450.00,NULL,1,1,74,'2023-12-15 12:35:27','2023-12-15 12:35:27',NULL,NULL),(230,'','Atouche ','0002309091390',NULL,NULL,NULL,NULL,NULL,'',1,2700.00,NULL,NULL,2000.00,NULL,8,NULL,NULL,'2023-12-15 12:35:53','2023-12-15 12:35:53',NULL,NULL),(231,'','Samsung m04','0002311696194',NULL,NULL,NULL,NULL,NULL,'4/64',1,23200.00,NULL,NULL,20000.00,NULL,3,1,NULL,'2023-12-15 12:35:57','2023-12-15 12:35:57',NULL,NULL),(232,'','T90 ultra','0002328167151',NULL,NULL,NULL,NULL,NULL,'',1,3300.00,NULL,NULL,2300.00,NULL,8,NULL,NULL,'2023-12-15 12:36:18','2023-12-15 12:36:18',NULL,NULL),(233,'','Samsung a24','0002339452741',NULL,NULL,NULL,NULL,NULL,'6/128',1,42500.00,NULL,NULL,36200.00,NULL,3,1,NULL,'2023-12-15 12:36:42','2023-12-15 12:36:42',NULL,NULL),(234,'','Gp.5 Ultra','0002342695968',NULL,NULL,NULL,NULL,NULL,'',2,5500.00,NULL,NULL,4500.00,NULL,8,NULL,NULL,'2023-12-15 12:36:45','2023-12-15 12:36:45',NULL,NULL),(235,'','Nabi','0002359660973',NULL,NULL,NULL,NULL,NULL,'',1,3500.00,NULL,NULL,2500.00,NULL,8,NULL,NULL,'2023-12-15 12:37:01','2023-12-15 12:37:01',NULL,NULL),(236,'','S4 Ultra mini','0002366552117',NULL,NULL,NULL,NULL,NULL,'',2,6000.00,NULL,NULL,4500.00,NULL,8,20,NULL,'2023-12-15 12:37:31','2023-12-15 12:37:31',NULL,NULL),(237,'','Gp8','0002375890859',NULL,NULL,NULL,NULL,NULL,'',1,6500.00,NULL,NULL,5500.00,NULL,8,20,NULL,'2023-12-15 12:37:57','2023-12-15 12:37:57',NULL,NULL),(238,'','RW16','0002387238892',NULL,NULL,NULL,NULL,NULL,'',1,6300.00,NULL,NULL,5000.00,NULL,8,20,NULL,'2023-12-15 12:38:20','2023-12-15 12:38:20',NULL,NULL),(239,'','Itel ','0002397092989',NULL,NULL,NULL,NULL,NULL,'2/16',1,16000.00,NULL,NULL,14800.00,NULL,3,22,NULL,'2023-12-15 12:38:28','2023-12-15 12:38:28',NULL,NULL),(240,'','G8 Max','0002405950874',NULL,NULL,NULL,NULL,NULL,'',1,6200.00,NULL,NULL,4800.00,NULL,8,20,NULL,'2023-12-15 12:38:41','2023-12-15 12:38:41',NULL,NULL),(241,'','RW31','0002416254749',NULL,NULL,NULL,NULL,NULL,'',1,6500.00,NULL,NULL,5500.00,NULL,8,20,NULL,'2023-12-15 12:39:12','2023-12-15 12:39:12',NULL,NULL),(242,'','Realme c3','0002428850571',NULL,NULL,NULL,NULL,NULL,'',1,23500.00,NULL,NULL,22000.00,NULL,3,17,NULL,'2023-12-15 12:39:20','2023-12-15 12:39:20',NULL,NULL),(243,'','G9 ultra max','0002432522990',NULL,NULL,NULL,NULL,NULL,'',1,6200.00,NULL,NULL,5000.00,NULL,8,20,NULL,'2023-12-15 12:39:41','2023-12-15 12:39:41',NULL,NULL),(244,'','Samsung j6 plus','0002448902991',NULL,NULL,NULL,NULL,NULL,'3/32',1,22000.00,NULL,NULL,21000.00,NULL,3,1,NULL,'2023-12-15 12:40:03','2023-12-15 12:40:03',NULL,NULL),(245,'','Ace buzz 3','0002453244901',NULL,NULL,NULL,NULL,NULL,'2/32',5,15500.00,12580,NULL,13000.00,NULL,3,15,NULL,'2023-12-15 12:42:01','2023-12-15 12:42:01',NULL,NULL),(246,'','Lcd Panel 12P','0002461628014',NULL,NULL,NULL,NULL,NULL,'',1,1500.00,NULL,NULL,1100.00,NULL,19,NULL,NULL,'2023-12-15 12:42:09','2023-12-15 12:42:09',NULL,NULL),(247,'','N70 mesmar','0002478640061',NULL,NULL,NULL,NULL,NULL,'',12,350.00,NULL,NULL,150.00,NULL,1,NULL,NULL,'2023-12-15 12:43:31','2023-12-15 12:43:31',NULL,NULL),(248,'','Samsung normale','0002484356703',NULL,NULL,NULL,NULL,NULL,'',43,300.00,NULL,NULL,80.00,NULL,7,1,NULL,'2023-12-15 12:43:57','2023-12-15 12:43:57',NULL,NULL),(249,'','Sam g5','0002493146272',NULL,NULL,NULL,NULL,NULL,'',59,300.00,NULL,NULL,80.00,NULL,4,1,NULL,'2023-12-15 12:44:51','2023-12-15 12:44:51',NULL,NULL),(250,'','Cidea tab','0002503508076',NULL,NULL,NULL,NULL,NULL,'',1,14500.00,NULL,NULL,11500.00,NULL,19,23,NULL,'2023-12-15 12:45:05','2023-12-15 12:45:05',NULL,NULL),(251,'','kit redmi','0002518491073',NULL,NULL,NULL,NULL,NULL,'',13,500.00,NULL,NULL,130.00,NULL,4,2,NULL,'2023-12-15 12:45:18','2023-12-15 12:45:18',NULL,NULL),(252,'','Kit Mi','0002525995410',NULL,NULL,NULL,NULL,NULL,'',17,500.00,NULL,NULL,130.00,NULL,4,18,NULL,'2023-12-15 12:45:45','2023-12-15 12:45:45',NULL,NULL),(253,'','Kit Realmi','0002534455110',NULL,NULL,NULL,NULL,NULL,'',13,500.00,NULL,NULL,130.00,NULL,4,17,NULL,'2023-12-15 12:46:17','2023-12-15 12:46:17',NULL,NULL),(254,'','Modio m122','0002548006520',NULL,NULL,NULL,NULL,NULL,'6/128',1,15600.00,NULL,NULL,13600.00,NULL,19,24,NULL,'2023-12-15 12:46:34','2023-12-15 12:46:34',NULL,NULL),(255,'','Kit Oppo','0002551113475',NULL,NULL,NULL,NULL,NULL,'',6,500.00,NULL,NULL,130.00,NULL,4,4,NULL,'2023-12-15 12:46:56','2023-12-15 12:46:56',NULL,NULL),(256,'','Kit Oppo Couper','0002562632613',NULL,NULL,NULL,NULL,NULL,'',3,600.00,NULL,NULL,220.00,NULL,4,4,NULL,'2023-12-15 12:47:35','2023-12-15 12:47:35',NULL,NULL),(257,'','akg couper','0002577963597',NULL,NULL,NULL,NULL,NULL,'',21,450.00,NULL,NULL,120.00,NULL,4,1,NULL,'2023-12-15 12:48:22','2023-12-15 12:48:22',NULL,NULL),(258,'','Modio m120','0002589392668',NULL,NULL,NULL,NULL,NULL,'6/256',2,16500.00,NULL,NULL,14700.00,NULL,19,24,NULL,'2023-12-15 12:48:30','2023-12-15 12:48:30',NULL,NULL),(259,'','kit sony','0002592376839',NULL,NULL,NULL,NULL,NULL,'',12,400.00,NULL,NULL,120.00,NULL,4,NULL,NULL,'2023-12-15 12:48:51','2023-12-15 12:48:51',NULL,NULL),(260,'','Samsung tab A','0002603168439',NULL,NULL,NULL,NULL,NULL,'2/32',1,27500.00,NULL,NULL,25500.00,NULL,19,1,NULL,'2023-12-15 12:49:18','2023-12-15 12:49:18',NULL,NULL),(261,'','Kit Condor','0002618043981',NULL,NULL,NULL,NULL,NULL,'',29,350.00,NULL,NULL,120.00,NULL,4,13,NULL,'2023-12-15 12:49:27','2023-12-15 12:49:27',NULL,NULL),(262,'','Kit chon couper','0002626096467',NULL,NULL,NULL,NULL,NULL,'',28,350.00,NULL,NULL,120.00,NULL,4,1,NULL,'2023-12-15 12:50:06','2023-12-15 12:50:06',NULL,NULL),(263,'','Kit Iphone','0002632579244',NULL,NULL,NULL,NULL,NULL,'',6,400.00,NULL,NULL,100.00,NULL,4,3,NULL,'2023-12-15 12:50:51','2023-12-15 12:50:51',NULL,NULL),(264,'','Modio m12','0002645302211',NULL,NULL,NULL,NULL,NULL,'3/32',1,12500.00,NULL,NULL,10900.00,NULL,19,24,NULL,'2023-12-15 12:50:56','2023-12-15 12:50:56',NULL,NULL),(265,'','Glass Tablette','0002655461175',NULL,NULL,NULL,NULL,NULL,'',28,600.00,NULL,NULL,250.00,NULL,5,NULL,NULL,'2023-12-15 12:51:30','2023-12-15 12:51:30',NULL,NULL),(266,'','Anti chock Tablette','0002662114644',NULL,NULL,NULL,NULL,NULL,'',8,1600.00,NULL,NULL,900.00,NULL,2,NULL,NULL,'2023-12-15 12:51:55','2023-12-15 12:51:55',NULL,NULL),(267,'','Cable led','0002677953115',NULL,NULL,NULL,NULL,NULL,'',6,300.00,NULL,NULL,40.00,NULL,7,NULL,NULL,'2023-12-15 12:52:50','2023-12-15 12:52:50',NULL,NULL),(268,'','Nokia Mesmar Org','0002687062128',NULL,NULL,NULL,NULL,NULL,'',1,650.00,NULL,NULL,250.00,NULL,1,NULL,NULL,'2023-12-15 12:53:30','2023-12-15 12:53:30',NULL,NULL),(269,'','D-tech 8\"','0002698671760',NULL,NULL,NULL,NULL,NULL,'2/16',1,16500.00,NULL,NULL,15000.00,NULL,19,25,NULL,'2023-12-15 12:53:59','2023-12-15 12:53:59',NULL,NULL),(270,'','B310 Org','0002704077890',NULL,NULL,NULL,NULL,NULL,'',5,650.00,NULL,NULL,250.00,NULL,1,1,NULL,'2023-12-15 12:54:04','2023-12-15 12:54:04',NULL,NULL),(271,'','D-tech 10\"','0002716363967',NULL,NULL,NULL,NULL,NULL,'2/32',1,22500.00,NULL,NULL,20000.00,NULL,19,25,NULL,'2023-12-15 12:54:49','2023-12-15 12:54:49',NULL,NULL),(272,'','Cable iphone couper','0002729919939',NULL,NULL,NULL,NULL,NULL,'',43,350.00,NULL,NULL,70.00,NULL,7,3,NULL,'2023-12-15 12:54:56','2023-12-15 12:54:56',NULL,NULL),(273,'','Kit iphone Couper','0002731459959',NULL,NULL,NULL,NULL,NULL,'',3,1000.00,NULL,NULL,350.00,NULL,4,3,NULL,'2023-12-15 12:55:47','2023-12-15 12:55:47',NULL,NULL),(274,'','Master S8000','0002744098251',NULL,NULL,NULL,NULL,NULL,'',1,1000.00,NULL,NULL,350.00,NULL,1,NULL,NULL,'2023-12-15 12:57:09','2023-12-15 12:57:09',NULL,NULL),(275,'','X14 Type c','0002754629919',NULL,NULL,NULL,NULL,NULL,'',0,950.00,NULL,NULL,450.00,NULL,7,3,NULL,'2023-12-15 12:57:55','2023-12-15 12:57:55',NULL,NULL),(276,'','Starlight m09','0002762420096',NULL,NULL,NULL,NULL,NULL,'',3,3600.00,NULL,NULL,2800.00,NULL,3,27,NULL,'2023-12-15 12:58:08','2023-12-15 12:58:08',NULL,NULL),(277,'','Ace zip 3','0002774814142',NULL,NULL,NULL,NULL,NULL,'',4,3500.00,NULL,NULL,2450.00,NULL,3,15,NULL,'2023-12-15 12:59:08','2023-12-15 12:59:08',NULL,NULL),(278,'','Baf BKS','0002781682321',NULL,NULL,NULL,NULL,NULL,'',1,4500.00,NULL,NULL,2800.00,NULL,20,NULL,NULL,'2023-12-15 12:59:29','2023-12-15 12:59:29',NULL,NULL),(279,'','Ace zip 3 mini ','0002792953182',NULL,NULL,NULL,NULL,NULL,'',1,3300.00,NULL,NULL,2250.00,NULL,3,15,NULL,'2023-12-15 12:59:43','2023-12-15 12:59:43',NULL,NULL),(280,'','Baf ZRS6140','0002803323669',NULL,NULL,NULL,NULL,NULL,'',1,5800.00,NULL,NULL,4200.00,NULL,20,NULL,NULL,'2023-12-15 13:00:00','2023-12-15 13:00:00',NULL,NULL),(281,'','Ace zip 3 plus ','0002812266322',NULL,NULL,NULL,NULL,NULL,'',2,4000.00,NULL,NULL,3000.00,NULL,3,15,NULL,'2023-12-15 13:00:20','2023-12-15 13:00:20',NULL,NULL),(282,'','Ring Light 36P','0002828279934',NULL,NULL,NULL,NULL,NULL,'',1,11500.00,NULL,NULL,9500.00,NULL,NULL,NULL,NULL,'2023-12-15 13:00:30','2023-12-15 13:00:30',NULL,NULL),(283,'','Baf DPUS 8.5','0002837038911',NULL,NULL,NULL,NULL,NULL,'',1,6500.00,NULL,NULL,4800.00,NULL,20,NULL,NULL,'2023-12-15 13:01:59','2023-12-15 13:01:59',NULL,NULL),(284,'','Starlight m06','0002846149738',NULL,NULL,NULL,NULL,NULL,'',1,3400.00,NULL,NULL,2400.00,NULL,3,27,NULL,'2023-12-15 13:02:12','2023-12-15 13:02:12',NULL,NULL),(285,'','Maxfone 308','0002855690962',NULL,NULL,NULL,NULL,NULL,'',1,3800.00,NULL,NULL,2600.00,NULL,3,26,NULL,'2023-12-15 13:02:44','2023-12-15 13:02:44',NULL,NULL),(286,'','d-link','0002864503857',NULL,NULL,NULL,NULL,NULL,'',1,5500.00,NULL,NULL,4300.00,NULL,18,NULL,NULL,'2023-12-15 13:02:47','2023-12-15 13:02:47',NULL,NULL),(287,'','Tenda','0002879011132',NULL,NULL,NULL,NULL,NULL,'',1,6500.00,NULL,NULL,5400.00,NULL,18,NULL,NULL,'2023-12-15 13:03:28','2023-12-15 13:03:28',NULL,NULL),(288,'','Itel 5606','0002885303610',NULL,NULL,NULL,NULL,NULL,'',1,3700.00,NULL,NULL,2400.00,NULL,3,22,NULL,'2023-12-15 13:03:31','2023-12-15 13:03:31',NULL,NULL),(289,'','P47','0002893745525',NULL,NULL,NULL,NULL,NULL,'',1,1400.00,NULL,NULL,900.00,NULL,21,NULL,NULL,'2023-12-15 13:04:02','2023-12-15 13:04:02',NULL,NULL),(290,'','Iphone hatba','0002904375673',NULL,NULL,NULL,NULL,NULL,'',2,6000.00,NULL,NULL,4500.00,NULL,3,28,NULL,'2023-12-15 13:04:30','2023-12-15 13:04:30',NULL,NULL),(291,'','Wireless Studio','0002917778294',NULL,NULL,NULL,NULL,NULL,'',1,3300.00,NULL,NULL,2300.00,NULL,21,NULL,NULL,'2023-12-15 13:05:16','2023-12-15 13:05:16',NULL,NULL),(292,'','Max 10','0002927399960',NULL,NULL,NULL,NULL,NULL,'',1,3200.00,NULL,NULL,2200.00,NULL,21,NULL,NULL,'2023-12-15 13:05:35','2023-12-15 13:05:35',NULL,NULL),(293,'','Itel 5081','0002932940942',NULL,NULL,NULL,NULL,NULL,'',1,5500.00,NULL,NULL,4500.00,NULL,3,22,NULL,'2023-12-15 13:05:42','2023-12-15 13:05:42',NULL,NULL),(294,'','E550 BT TBL','0002944758252',NULL,NULL,NULL,NULL,NULL,'',2,2850.00,NULL,NULL,1900.00,NULL,21,NULL,NULL,'2023-12-15 13:06:24','2023-12-15 13:06:24',NULL,NULL),(295,'','Casque Sony','0002952536125',NULL,NULL,NULL,NULL,NULL,'',1,3200.00,NULL,NULL,2000.00,NULL,21,NULL,NULL,'2023-12-15 13:06:43','2023-12-15 13:06:43',NULL,NULL),(296,'','Smobile n6700','0002967983525',NULL,NULL,NULL,NULL,NULL,'',1,3900.00,NULL,NULL,2900.00,NULL,3,29,NULL,'2023-12-15 13:06:48','2023-12-15 13:06:48',NULL,NULL),(297,'','Casque JBL','0002973943308',NULL,NULL,NULL,NULL,NULL,'',3,2850.00,NULL,NULL,2000.00,NULL,21,NULL,NULL,'2023-12-15 13:07:04','2023-12-15 13:07:04',NULL,NULL),(298,'','Smobile 570','0002985778158',NULL,NULL,NULL,NULL,NULL,'',0,6000.00,NULL,NULL,4600.00,NULL,3,29,NULL,'2023-12-15 13:07:27','2023-12-15 13:07:27',NULL,NULL),(299,'','Casque CAT EAR','0002994383244',NULL,NULL,NULL,NULL,NULL,'',1,2850.00,NULL,NULL,2000.00,NULL,21,NULL,NULL,'2023-12-15 13:08:31','2023-12-15 13:08:31',NULL,NULL),(300,'','Casque W40','0003007145194',NULL,NULL,NULL,NULL,NULL,'',1,3200.00,NULL,NULL,2200.00,NULL,21,10,NULL,'2023-12-15 13:08:56','2023-12-15 13:08:56',NULL,NULL),(301,'','Casque P9','0003016996022',NULL,NULL,NULL,NULL,NULL,'',1,3200.00,NULL,NULL,2200.00,NULL,21,NULL,NULL,'2023-12-15 13:09:15','2023-12-15 13:09:15',NULL,NULL),(302,'','Casque W105','0003021447274',NULL,NULL,NULL,NULL,NULL,'',1,3950.00,NULL,NULL,3200.00,NULL,21,10,NULL,'2023-12-15 13:09:54','2023-12-15 13:09:54',NULL,NULL),(303,'','Casque 450Bt wireless','0003035045039',NULL,NULL,NULL,NULL,NULL,'',0,2600.00,NULL,NULL,1600.00,NULL,21,NULL,NULL,'2023-12-15 13:11:24','2023-12-15 13:11:24',NULL,NULL),(304,'','Baf L17B','0003046778674',NULL,NULL,NULL,NULL,NULL,'',1,2700.00,NULL,NULL,1700.00,NULL,20,NULL,NULL,'2023-12-15 13:12:44','2023-12-15 13:12:44',NULL,NULL),(305,'','NB','0003059420720',NULL,NULL,NULL,NULL,NULL,'',4,1950.00,NULL,NULL,1300.00,NULL,20,NULL,NULL,'2023-12-15 13:13:45','2023-12-15 13:13:45',NULL,NULL),(306,'','Baf MF205','0003069096298',NULL,NULL,NULL,NULL,NULL,'',2,2950.00,NULL,NULL,2200.00,NULL,20,NULL,NULL,'2023-12-15 13:14:22','2023-12-15 13:14:22',NULL,NULL),(307,'','Baf HC 21 HDO','0003073912331',NULL,NULL,NULL,NULL,NULL,'',1,3500.00,NULL,NULL,2500.00,NULL,20,NULL,NULL,'2023-12-15 13:14:53','2023-12-15 13:14:53',NULL,NULL),(308,'','Baf HC 16','0003087853071',NULL,NULL,NULL,NULL,NULL,'',1,3200.00,NULL,NULL,2350.00,NULL,20,NULL,NULL,'2023-12-15 13:15:17','2023-12-15 13:15:17',NULL,NULL),(309,'','Baf HC4','0003097206614',NULL,NULL,NULL,NULL,NULL,'',1,3100.00,NULL,NULL,2400.00,NULL,20,NULL,NULL,'2023-12-15 13:15:40','2023-12-15 13:15:40',NULL,NULL),(310,'','Baf F F3','0003103551400',NULL,NULL,NULL,NULL,NULL,'',1,4200.00,NULL,NULL,3200.00,NULL,20,NULL,NULL,'2023-12-15 13:16:18','2023-12-15 13:16:18',NULL,NULL),(311,'','Baf Zra9','0003112782475',NULL,NULL,NULL,NULL,NULL,'',1,2400.00,NULL,NULL,1800.00,NULL,20,NULL,NULL,'2023-12-15 13:16:44','2023-12-15 13:16:44',NULL,NULL),(312,'','Baf G2 017','0003121144752',NULL,NULL,NULL,NULL,NULL,'',1,3200.00,NULL,NULL,2200.00,NULL,20,NULL,NULL,'2023-12-15 13:17:07','2023-12-15 13:17:07',NULL,NULL),(313,'','Baf BS40','0003135658788',NULL,NULL,NULL,NULL,NULL,'',1,4200.00,NULL,NULL,3200.00,NULL,20,10,NULL,'2023-12-15 13:17:35','2023-12-15 13:17:35',NULL,NULL),(314,'','Baf X88','0003141172674',NULL,NULL,NULL,NULL,NULL,'',1,2200.00,NULL,NULL,1200.00,NULL,20,NULL,NULL,'2023-12-15 13:17:58','2023-12-15 13:17:58',NULL,NULL),(315,'','support tel','0003155730839',NULL,NULL,NULL,NULL,NULL,'',3,750.00,NULL,NULL,350.00,NULL,11,NULL,83,'2023-12-15 13:19:34','2023-12-15 13:19:34',NULL,NULL),(316,'','Bat Sam e250 couper','0003166551577',NULL,NULL,NULL,NULL,NULL,'',5,350.00,NULL,NULL,150.00,NULL,22,1,NULL,'2023-12-15 13:21:01','2023-12-15 13:21:01',NULL,NULL),(317,'','Bat E250 Org','0003177357892',NULL,NULL,NULL,NULL,NULL,'',10,650.00,NULL,NULL,350.00,NULL,22,1,NULL,'2023-12-15 13:21:48','2023-12-15 13:21:48',NULL,NULL),(318,'','Oppo a38','0003185495258',NULL,NULL,NULL,NULL,NULL,'4/128',1,32500.00,NULL,NULL,30000.00,NULL,3,4,NULL,'2023-12-15 13:22:12','2023-12-15 13:22:12',NULL,NULL),(319,'','Bat 1110 couper','0003194909708',NULL,NULL,NULL,NULL,NULL,'',10,350.00,NULL,NULL,100.00,NULL,22,30,NULL,'2023-12-15 13:22:24','2023-12-15 13:22:24',NULL,NULL),(320,'','Bat 1110 Org','0003209730334',NULL,NULL,NULL,NULL,NULL,'',9,650.00,NULL,NULL,350.00,NULL,22,30,NULL,'2023-12-15 13:23:03','2023-12-15 13:23:03',NULL,NULL),(321,'','Oppo a57','0003216139908',NULL,NULL,NULL,NULL,NULL,'4/64',0,30500.00,NULL,NULL,29000.00,NULL,3,4,NULL,'2023-12-15 13:23:06','2023-12-15 13:23:06',NULL,NULL),(322,'','Bat G7 Org','0003225310176',NULL,NULL,NULL,NULL,NULL,'',6,1400.00,NULL,NULL,1000.00,NULL,22,1,NULL,'2023-12-15 13:23:35','2023-12-15 13:23:35',NULL,NULL),(323,'','Realme 9i','0003232202730',NULL,NULL,NULL,NULL,NULL,'6/128',1,33600.00,NULL,NULL,31000.00,NULL,3,17,NULL,'2023-12-15 13:23:47','2023-12-15 13:23:47',NULL,NULL),(324,'','Bat G7 Couper','0003249285276',NULL,NULL,NULL,NULL,NULL,'',2,850.00,NULL,NULL,350.00,NULL,22,1,NULL,'2023-12-15 13:24:13','2023-12-15 13:24:13',NULL,NULL),(325,'','Bat G530 couper','0003257143926',NULL,NULL,NULL,NULL,NULL,'',4,900.00,NULL,NULL,300.00,NULL,22,1,NULL,'2023-12-15 13:24:45','2023-12-15 13:24:45',NULL,NULL),(326,'','Oppo a53s','0003267637293',NULL,NULL,NULL,NULL,NULL,'4/128',6,32800.00,31666.666666667,NULL,30000.00,NULL,3,4,NULL,'2023-12-15 13:24:55','2023-12-15 13:24:55',NULL,NULL),(327,'','Bat G530 Org','0003279090888',NULL,NULL,NULL,NULL,NULL,'',3,1400.00,NULL,NULL,850.00,NULL,22,1,NULL,'2023-12-15 13:25:16','2023-12-15 13:25:16',NULL,NULL),(328,'','Bat S3 Mini couper','0003285388238',NULL,NULL,NULL,NULL,NULL,'',2,750.00,NULL,NULL,350.00,NULL,22,1,NULL,'2023-12-15 13:26:03','2023-12-15 13:26:03',NULL,NULL),(329,'','Bat S4 Couper','0003297916634',NULL,NULL,NULL,NULL,NULL,'',4,650.00,NULL,NULL,250.00,NULL,22,1,NULL,'2023-12-15 13:26:46','2023-12-15 13:26:46',NULL,NULL),(330,'','Bat G2 Org','0003308657747',NULL,NULL,NULL,NULL,NULL,'',1,1400.00,NULL,NULL,850.00,NULL,22,1,NULL,'2023-12-15 13:27:13','2023-12-15 13:27:13',NULL,NULL),(331,'','Oppo a77','0003311792916',NULL,NULL,NULL,NULL,NULL,'4/128',2,33500.00,NULL,NULL,30500.00,NULL,3,4,NULL,'2023-12-15 13:28:29','2023-12-15 13:28:29',NULL,NULL),(332,'','Bat Core Prime Org','0003325499634',NULL,NULL,NULL,NULL,NULL,'',1,1400.00,NULL,NULL,850.00,NULL,22,1,NULL,'2023-12-15 13:29:19','2023-12-15 13:29:19',NULL,NULL),(333,'','Bat G7 6 Org','0003337915481',NULL,NULL,NULL,NULL,NULL,'',1,1400.00,NULL,NULL,1000.00,NULL,22,1,NULL,'2023-12-15 13:29:59','2023-12-15 13:29:59',NULL,NULL),(334,'','Bat Con','0003342614928',NULL,NULL,NULL,NULL,NULL,'',33,600.00,NULL,NULL,250.00,NULL,22,13,NULL,'2023-12-15 13:31:08','2023-12-15 13:31:08',NULL,NULL),(335,'','Bat iris i450','0003355966823',NULL,NULL,NULL,NULL,NULL,'',1,550.00,NULL,NULL,300.00,NULL,22,NULL,NULL,'2023-12-15 13:31:47','2023-12-15 13:31:47',NULL,NULL),(336,'','Bat Stream b1','0003364640325',NULL,NULL,NULL,NULL,NULL,'',2,600.00,NULL,NULL,250.00,NULL,22,NULL,NULL,'2023-12-15 13:32:21','2023-12-15 13:32:21',NULL,NULL),(337,'','Bat Wiko leeny2','0003375643445',NULL,NULL,NULL,NULL,NULL,'',2,600.00,NULL,NULL,250.00,NULL,22,16,NULL,'2023-12-15 13:32:45','2023-12-15 13:32:45',NULL,NULL),(338,'','Bat Star++','0003385843484',NULL,NULL,NULL,NULL,NULL,'',2,600.00,NULL,NULL,250.00,NULL,22,27,NULL,'2023-12-15 13:33:14','2023-12-15 13:33:14',NULL,NULL),(339,'','Bat A319','0003396475728',NULL,NULL,NULL,NULL,NULL,'',2,600.00,NULL,NULL,250.00,NULL,22,19,NULL,'2023-12-15 13:33:35','2023-12-15 13:33:35',NULL,NULL),(340,'','Bat Nokia C1','0003407757157',NULL,NULL,NULL,NULL,NULL,'',2,1400.00,NULL,NULL,850.00,NULL,22,30,NULL,'2023-12-15 13:34:03','2023-12-15 13:34:03',NULL,NULL),(341,'','Bat M28','0003418519447',NULL,NULL,NULL,NULL,NULL,'',1,550.00,NULL,NULL,220.00,NULL,22,27,NULL,'2023-12-15 13:34:33','2023-12-15 13:34:33',NULL,NULL),(355,'','li gou poubg','0003552336245',NULL,NULL,NULL,NULL,NULL,'',5,250.00,NULL,NULL,100.00,NULL,NULL,NULL,NULL,'2023-12-23 15:50:26','2023-12-23 15:50:26',NULL,NULL),(343,'','poco c65- 8/256','0003433894901',NULL,NULL,NULL,NULL,NULL,'',0,33800.00,NULL,NULL,29000.00,NULL,3,31,NULL,'2023-12-16 15:44:07','2023-12-16 15:44:07',NULL,NULL),(344,'','sopar voc','0003448592908',NULL,NULL,NULL,NULL,NULL,'',4,1200.00,NULL,NULL,550.00,NULL,7,4,42,'2023-12-16 15:51:47','2023-12-16 15:51:47',NULL,NULL),(345,'','sopar voc','0003453213218',NULL,NULL,NULL,NULL,NULL,'',3,750.00,NULL,NULL,250.00,NULL,1,4,22,'2023-12-16 15:55:13','2023-12-16 15:55:13',NULL,NULL),(346,'','oppo a58 - 8/128','0003469133647',NULL,NULL,NULL,NULL,NULL,'',1,37800.00,NULL,NULL,35500.00,NULL,NULL,4,NULL,'2023-12-17 14:15:02','2023-12-17 14:15:02',NULL,NULL),(347,'','realme 11 pro + 12/512','0003476766661',NULL,NULL,NULL,NULL,NULL,'',1,70000.00,NULL,NULL,62000.00,NULL,NULL,17,NULL,'2023-12-17 14:21:34','2023-12-17 14:21:34',NULL,NULL),(348,'','affichar + C.C +BATRI ','0003484388824',NULL,NULL,NULL,NULL,NULL,'',0,5500.00,NULL,NULL,3500.00,NULL,NULL,NULL,NULL,'2023-12-18 15:51:40','2023-12-18 15:51:40',NULL,NULL),(349,'','lenovo lp40pro','0003499145290',NULL,NULL,NULL,NULL,NULL,'',6,2400.00,NULL,NULL,1450.00,NULL,17,19,NULL,'2023-12-18 15:57:33','2023-12-18 15:57:33',NULL,NULL),(350,'','telephone ocaz','0003501111336',NULL,NULL,NULL,NULL,NULL,'',0,26000.00,NULL,NULL,22000.00,NULL,NULL,4,NULL,'2023-12-19 16:28:11','2023-12-19 16:28:11',NULL,NULL),(351,'','cable chargeur iphone  usb org','0003515219363',NULL,NULL,NULL,NULL,NULL,'',4,650.00,NULL,NULL,250.00,NULL,NULL,3,NULL,'2023-12-20 13:36:38','2023-12-20 13:36:38',NULL,NULL),(352,'','oppo reno 8t 8/256','0003529381179',NULL,NULL,NULL,NULL,NULL,'',1,51500.00,NULL,NULL,47500.00,NULL,NULL,4,NULL,'2023-12-20 14:06:53','2023-12-20 14:06:53',NULL,NULL),(353,'','oppo reno 10 8/256','0003536775114',NULL,NULL,NULL,NULL,NULL,'',2,70000.00,NULL,NULL,63000.00,NULL,NULL,4,NULL,'2023-12-21 14:27:42','2023-12-21 14:27:42',NULL,NULL),(354,'','oppo reno 9 12/256','0003543982383',NULL,NULL,NULL,NULL,NULL,'',0,65000.00,NULL,NULL,59000.00,NULL,3,4,NULL,'2023-12-23 10:13:24','2023-12-23 10:13:24',NULL,NULL),(356,'','test pic',NULL,NULL,'WhatsApp Image 2024-03-11 à 12.14.15_dcc58b83.jpg','webroot\\img\\products\\',94839,'image/jpeg','',-20,1000.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-08 16:46:37','2025-03-08 16:46:37',1,1);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products_orders`
--

DROP TABLE IF EXISTS `products_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products_orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `pmp` int NOT NULL,
  `ht` int NOT NULL,
  `tva` int NOT NULL,
  `ttc` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `store_id` (`store_id`)
) ENGINE=MyISAM AUTO_INCREMENT=240 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products_orders`
--

LOCK TABLES `products_orders` WRITE;
/*!40000 ALTER TABLE `products_orders` DISABLE KEYS */;
INSERT INTO `products_orders` VALUES (191,'',96,9,2,200,1000,0,1000,'2025-01-28 19:20:06','2025-01-28 19:20:06',NULL,NULL),(192,'',96,10,1,650,1000,0,1000,'2025-01-28 19:20:06','2025-01-28 19:20:06',NULL,NULL),(193,'',96,16,2,350,2000,0,2000,'2025-01-28 19:20:06','2025-01-28 19:20:06',NULL,NULL),(194,'',96,17,1,650,1200,0,1200,'2025-01-28 19:20:06','2025-01-28 19:20:06',NULL,NULL),(195,'',96,138,1,25350,28500,0,28500,'2025-01-28 19:20:06','2025-01-28 19:20:06',NULL,NULL),(196,'',96,156,1,19000,20600,0,20600,'2025-01-28 19:20:06','2025-01-28 19:20:06',NULL,NULL),(197,'',96,167,1,20000,22500,0,22500,'2025-02-07 19:20:06','2025-01-28 19:20:06',NULL,NULL),(198,'',97,9,1,200,500,0,500,'2025-03-04 13:28:29','2025-03-04 13:28:29',NULL,NULL),(199,'',97,8,1,340,650,0,650,'2025-03-04 13:28:29','2025-03-04 13:28:29',NULL,NULL),(200,'',97,7,1,180,500,0,500,'2025-03-04 13:28:29','2025-03-04 13:28:29',NULL,NULL),(201,'',98,13,1,750,1500,0,1500,'2025-03-04 15:50:48','2025-03-04 15:50:48',NULL,NULL),(202,'',98,14,1,550,1500,0,1500,'2025-03-04 15:50:49','2025-03-04 15:50:49',NULL,NULL),(203,'',98,5,1,50,200,0,200,'2025-03-04 15:50:49','2025-03-04 15:50:49',NULL,NULL),(204,'',98,6,1,90,350,0,350,'2025-03-04 15:50:49','2025-03-04 15:50:49',NULL,NULL),(205,'',99,119,1,17000,21000,0,21000,'2025-03-05 15:11:30','2025-03-05 15:11:30',NULL,NULL),(206,'',99,120,1,40500,43500,0,43500,'2025-03-05 15:11:30','2025-03-05 15:11:30',NULL,NULL),(207,'',101,15,2,1000,4000,0,4000,'2025-03-05 15:32:03','2025-03-05 15:32:03',NULL,NULL),(208,'',101,14,1,550,1500,0,1500,'2025-03-05 15:32:03','2025-03-05 15:32:03',NULL,NULL),(209,'',102,16,1,350,1000,0,1000,'2025-03-05 15:45:35','2025-03-05 15:45:35',NULL,NULL),(210,'',102,9,1,200,500,0,500,'2025-03-05 15:45:35','2025-03-05 15:45:35',NULL,NULL),(211,'',102,10,1,650,1000,0,1000,'2025-03-05 15:45:35','2025-03-05 15:45:35',NULL,NULL),(212,'',103,14,1,550,1500,0,1500,'2025-03-05 15:45:53','2025-03-05 15:45:53',NULL,NULL),(213,'',103,13,1,750,1500,0,1500,'2025-03-05 15:45:53','2025-03-05 15:45:53',NULL,NULL),(214,'',104,14,2,550,3000,0,3000,'2025-03-06 16:34:14','2025-03-06 16:34:14',NULL,NULL),(215,'',105,5,2,50,400,0,400,'2025-03-06 16:37:27','2025-03-06 16:37:27',NULL,NULL),(216,'',105,6,1,90,350,0,350,'2025-03-06 16:37:27','2025-03-06 16:37:27',NULL,NULL),(217,'',105,7,1,180,500,0,500,'2025-03-06 16:37:27','2025-03-06 16:37:27',NULL,NULL),(218,'',106,14,2,550,3000,0,3000,'2025-03-08 15:23:59','2025-03-08 15:23:59',NULL,NULL),(219,'',106,12,1,1450,2500,0,2500,'2025-03-08 15:23:59','2025-03-08 15:23:59',NULL,NULL),(220,'',107,14,2,550,3000,0,3000,'2025-03-08 15:37:34','2025-03-08 15:37:34',NULL,NULL),(221,'',107,12,1,1450,2500,0,2500,'2025-03-08 15:37:34','2025-03-08 15:37:34',NULL,NULL),(222,'',113,15,3,1000,6000,0,6000,'2025-03-15 13:54:44','2025-03-15 13:54:44',NULL,NULL),(223,'',114,15,3,1000,6000,0,6000,'2025-03-15 13:55:35','2025-03-15 13:55:35',NULL,NULL),(224,'',118,15,3,1000,6000,0,6000,'2025-03-15 17:49:31','2025-03-15 17:49:31',NULL,NULL),(225,'',119,15,1,1000,2000,0,2000,'2025-03-16 15:44:43','2025-03-16 15:44:43',NULL,NULL),(226,'',119,14,1,550,1500,0,1500,'2025-03-16 15:44:43','2025-03-16 15:44:43',NULL,NULL),(227,'',120,25,2,2900,8000,0,8000,'2025-03-18 15:46:01','2025-03-18 15:46:01',NULL,NULL),(228,'',121,45,1,350,650,0,650,'2025-03-18 15:47:17','2025-03-18 15:47:17',NULL,NULL),(229,'',122,45,1,350,650,0,650,'2025-03-18 15:48:01','2025-03-18 15:48:01',NULL,NULL),(230,'',123,114,2,450,1500,0,1500,'2025-03-18 15:48:28','2025-03-18 15:48:28',NULL,NULL),(231,'',124,114,2,450,1500,0,1500,'2025-03-18 15:49:00','2025-03-18 15:49:00',NULL,NULL),(232,'',125,356,30,0,30000,0,30000,'2025-03-18 15:51:54','2025-03-18 15:51:54',NULL,NULL),(233,'',126,15,15,1000,30000,0,30000,'2025-03-18 15:53:54','2025-03-18 15:53:54',NULL,NULL),(234,'',128,15,1,1000,2000,0,2000,'2025-03-19 12:18:32','2025-03-19 12:18:32',NULL,NULL),(235,'',128,14,1,550,1500,0,1500,'2025-03-19 12:18:33','2025-03-19 12:18:33',NULL,NULL),(236,'',129,6,1,90,350,0,350,'2025-03-19 12:20:16','2025-03-19 12:20:16',NULL,NULL),(237,'',129,5,1,50,200,0,200,'2025-03-19 12:20:16','2025-03-19 12:20:16',NULL,NULL),(238,'',130,15,1,1000,2000,0,2000,'2025-03-22 13:31:21','2025-03-22 13:31:21',NULL,NULL),(239,'',130,14,1,550,1500,0,1500,'2025-03-22 13:31:21','2025-03-22 13:31:21',NULL,NULL);
/*!40000 ALTER TABLE `products_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stores`
--

DROP TABLE IF EXISTS `stores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stores` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Owner of the store',
  `name` varchar(150) COLLATE utf8mb3_bin NOT NULL COMMENT 'Store name',
  `slug` varchar(150) COLLATE utf8mb3_bin NOT NULL COMMENT 'Used for subdomain routing or URLs',
  `description` text COLLATE utf8mb3_bin COMMENT 'Optional store bio or description',
  `logo_url` varchar(255) COLLATE utf8mb3_bin DEFAULT NULL COMMENT 'Store logo image path or URL',
  `cover_image_url` varchar(255) COLLATE utf8mb3_bin DEFAULT NULL COMMENT 'Optional header/cover image',
  `primary_color` varchar(20) COLLATE utf8mb3_bin DEFAULT NULL COMMENT 'Used for theming',
  `currency` varchar(10) COLLATE utf8mb3_bin DEFAULT 'USD' COMMENT 'Currency used in this store',
  `custom_domain` varchar(255) COLLATE utf8mb3_bin DEFAULT NULL COMMENT 'Custom domain if connected (e.g. mystore.com)',
  `timezone` varchar(100) COLLATE utf8mb3_bin DEFAULT 'UTC' COMMENT 'Store timezone for invoices, stats, etc.',
  `is_active` tinyint(1) DEFAULT '1' COMMENT 'Store status',
  `created` datetime DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime DEFAULT CURRENT_TIMESTAMP,
  `type` varchar(255) COLLATE utf8mb3_bin NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `custom_domain` (`custom_domain`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stores`
--

LOCK TABLES `stores` WRITE;
/*!40000 ALTER TABLE `stores` DISABLE KEYS */;
/*!40000 ALTER TABLE `stores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `contact_id` int DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_id` (`contact_id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`),
  KEY `store_id` (`store_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'','abdslam',NULL,'01547','','2024-07-22 08:50:17','2024-07-22 08:50:17',NULL,NULL);
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `taxes`
--

DROP TABLE IF EXISTS `taxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `taxes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `store_id` char(36) COLLATE utf8mb3_bin NOT NULL COMMENT 'Foreign key to stores table',
  `name` varchar(255) COLLATE utf8mb3_bin NOT NULL,
  `rate` decimal(5,2) NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `store_id` (`store_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `taxes`
--

LOCK TABLES `taxes` WRITE;
/*!40000 ALTER TABLE `taxes` DISABLE KEYS */;
INSERT INTO `taxes` VALUES (1,'','19%',19.00,'2025-03-15 14:32:37','2025-03-15 14:32:37'),(2,'','10%',10.00,'2025-03-15 16:23:30','2025-03-15 16:23:30'),(3,'','0%',0.00,'2025-03-22 13:30:02','2025-03-22 13:30:02');
/*!40000 ALTER TABLE `taxes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,'test','2025-01-31 10:53:10','2025-01-31 10:53:10',1,1),(2,'Seller','2025-04-15 13:04:20','2025-04-15 13:04:20',1,1);
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `role_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `created_by` (`created_by`),
  KEY `edited_by` (`edited_by`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$72ZgQOGvVKaviSWz8CO/MegeUQaEDZfQwz3uZseKubeK.D18TUpjW',NULL,'2023-12-15 08:25:36','2023-12-15 08:25:36',NULL,NULL),(2,'admin2','$2y$10$78RsMyjzqFq0/.FKT1bXwevyEtjg1nC5sNMI5b6C.OCp6p8aSke0K',1,'2025-02-01 20:17:44','2025-02-01 20:17:44',1,1),(3,'abdsellam','$2y$10$kdWkyX1I396zjLYJU4ihz.74do/9p05eM8k59OBjumaZnXbxACGqG',NULL,'2025-04-15 11:33:38','2025-04-15 11:33:38',NULL,NULL),(4,'test','$2y$10$hpQZ3.25.o2sAFJUMjVpseaKm2ypGQSGJz3lTVw4lYeRQ0440gFUS',1,'2025-04-15 11:37:10','2025-04-15 11:37:10',NULL,NULL),(5,'daka','$2y$10$hCG2qh8phGpM/2WGsPK/oe9bk8UWF0vSx1JVRsF49OFfQ.CnErgi6',2,'2025-04-15 12:26:32','2025-04-15 12:26:32',NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-04-15 15:55:15
