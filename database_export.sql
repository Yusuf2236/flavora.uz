-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: flavor
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (3,'Ichimliklar','ichimliklar','2025-09-23 10:11:27','2025-09-23 10:11:27'),(4,'Milliy taomlar','milliy-taomlar','2025-09-23 10:18:00','2025-09-23 10:18:00'),(5,'Fast food','fast-food','2025-09-23 10:18:00','2025-09-23 10:18:00'),(6,'Xitoy taomlari','xitoy-taomlari','2025-09-23 10:18:00','2025-09-23 10:18:00'),(7,'Yevropa taomlari','yevropa-taomlari','2025-09-23 10:18:00','2025-09-23 10:18:00'),(8,'Italyan oshxonasi','italya-oshxonasi','2025-09-23 10:18:00','2025-09-23 10:52:39'),(9,'Dengiz taomlari','dengiz-taomlari','2025-09-23 10:18:00','2025-09-23 10:18:00'),(10,'Shirinliklar','shirinliklar','2025-09-23 10:18:00','2025-09-23 10:18:00');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount_amount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `valid_from` timestamp NULL DEFAULT NULL,
  `valid_until` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_coupons_code` (`code`),
  KEY `idx_coupons_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'WELCOME10','Yangi mijozlar uchun 10% chegirma','percentage',10.00,50000.00,NULL,100,0,NULL,'2025-10-26 08:30:00',1,'2025-09-26 08:30:00','2025-09-26 08:30:00'),(2,'SAVE5000','5000 so\'m chegirma','fixed',5000.00,30000.00,NULL,50,0,NULL,'2025-10-11 08:30:00',1,'2025-09-26 08:30:00','2025-09-26 08:30:00'),(3,'SUMMER20','Yozgi aksiya 20% chegirma','percentage',20.00,100000.00,NULL,200,0,NULL,'2025-11-25 08:30:00',1,'2025-09-26 08:30:00','2025-09-26 08:30:00');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_coupons`
--

DROP TABLE IF EXISTS `order_coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_coupons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `coupon_id` int(10) unsigned NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_order_coupons_order` (`order_id`),
  KEY `fk_order_coupons_coupon` (`coupon_id`),
  CONSTRAINT `fk_order_coupons_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`),
  CONSTRAINT `fk_order_coupons_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_coupons`
--

LOCK TABLES `order_coupons` WRITE;
/*!40000 ALTER TABLE `order_coupons` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_items_order` (`order_id`),
  KEY `fk_items_product` (`product_id`),
  CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,29,1,44400.00),(2,2,48,1,67000.00),(3,2,44,1,67000.00),(4,2,10,1,98000.00),(5,2,97,1,52600.00),(6,3,56,2,69200.00),(7,4,100,3,35000.00),(8,5,66,3,15800.00),(9,6,33,4,52300.00),(10,7,100,13,35000.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','paid','preparing','delivering','completed','cancelled') NOT NULL DEFAULT 'pending',
  `customer_name` varchar(120) DEFAULT NULL,
  `customer_phone` varchar(40) DEFAULT NULL,
  `customer_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `courier_name` varchar(120) DEFAULT NULL,
  `courier_phone` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_orders_user` (`user_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,NULL,44400.00,'pending',NULL,'9549449','dasdadas','2025-09-24 13:41:54','asdasdada','351351651'),(2,NULL,284600.00,'pending',NULL,'916565165','asdasdadas','2025-09-25 08:53:34','dsdfsdfsdfsd','58888888'),(3,NULL,138400.00,'pending',NULL,'+998 99 417 28 78','kjnjknkjn','2025-09-25 13:33:30','hvbjhvjhv','6666666666'),(4,NULL,105000.00,'pending',NULL,'+998 99 417 28 78','Umid 51','2025-09-26 06:17:10',NULL,NULL),(5,NULL,47400.00,'pending',NULL,'+998 90 371 28 78','zxczczxczx','2025-09-26 06:42:28',NULL,NULL),(6,NULL,209200.00,'delivering',NULL,'+998 99 417 28 78','ohubiubihbihb','2025-09-26 06:46:02',NULL,NULL),(7,NULL,455000.00,'completed',NULL,'+998 99 417 28 78','jhvjhvjhvjhv','2025-09-26 09:18:53',NULL,NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) NOT NULL DEFAULT 5,
  PRIMARY KEY (`id`),
  KEY `idx_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,5,'Pitsa Marqarita','Pomidor sousi, mozarella, reyhan',45000.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:11:27','2025-09-24 13:43:17',0,5),(2,5,'Pitsa Pepperoni','Pepperoni, mozarella, sous',59000.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:11:27','2025-09-24 13:43:17',0,5),(3,5,'Cheeseburger','Mol go‘shti, pishloq, bodring, sous',39000.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:11:27','2025-09-24 13:43:17',0,5),(4,3,'Klassik limonad','Sovutilgan limonli ichimlik',12000.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:11:27','2025-09-23 10:11:27',0,5),(5,4,'Kovurma lag‘mon','Qovurilgan lag‘mon, go‘sht va sabzavotlar',42000.00,'https://images.unsplash.com/photo-1604908554040-3f3bdc0e67e8?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:30:21','2025-09-23 10:30:21',0,5),(6,5,'Chicken Nuggets','Qarsildoq tovuq bo‘lakchalari',26000.00,'https://images.unsplash.com/photo-1604908554200-6a1b0a9c3d5a?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:30:21','2025-09-23 10:30:21',0,5),(7,6,'Kung Pao Chicken','Yong‘oq va qalampirli Xitoycha tovuq',54000.00,'https://images.unsplash.com/photo-1604908553380-3a67f0ddc52b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:30:21','2025-09-23 10:30:21',0,5),(8,7,'Pasta Carbonara','Bekon va qaymoqli italyan pasta',58000.00,'https://images.unsplash.com/photo-1526318472351-c75fc1b1438a?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:30:21','2025-09-23 10:30:21',0,5),(9,8,'Pitsa 4 Pishloq','To‘rt xil pishloqli pitsa',67000.00,'https://images.unsplash.com/photo-1542281286-9e0a16bb7366?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:30:21','2025-09-23 10:30:21',0,5),(10,9,'Losos file','Qovurilgan losos, limon va ko‘katlar',98000.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:30:21','2025-09-23 10:30:21',0,5),(11,10,'Cheesecake','Klassik pishloqli tort',32000.00,'https://images.unsplash.com/photo-1542826438-31b8b0d7d1b8?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 10:30:21','2025-09-23 10:30:21',0,5),(12,4,'Milliy taomlar #2','Milliy taomlar taomi',39300.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(13,4,'Milliy taomlar #3','Milliy taomlar taomi',52100.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(14,4,'Milliy taomlar #4','Milliy taomlar taomi',33100.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(15,4,'Milliy taomlar #5','Milliy taomlar taomi',48900.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(16,4,'Milliy taomlar #6','Milliy taomlar taomi',51600.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(17,4,'Milliy taomlar #7','Milliy taomlar taomi',46900.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(18,4,'Milliy taomlar #8','Milliy taomlar taomi',48700.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(19,4,'Milliy taomlar #9','Milliy taomlar taomi',44800.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(20,4,'Milliy taomlar #10','Milliy taomlar taomi',37700.00,'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(21,5,'Donar','Fast food taomi',32000.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:07:12',0,5),(22,5,'Fast food #3','Fast food taomi',26800.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(23,5,'Fast food #4','Fast food taomi',20200.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(24,5,'Fast food #5','Fast food taomi',53700.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(25,5,'Fast food #6','Fast food taomi',47400.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(26,5,'Fast food #7','Fast food taomi',28800.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(27,5,'Fast food #8','Fast food taomi',45100.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(28,5,'Fast food #9','Fast food taomi',24200.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(29,5,'Fast food #10','Fast food taomi',44400.00,'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(30,6,'Xitoy taomlari #2','Xitoy taomlari taomi',72900.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(31,6,'Xitoy taomlari #3','Xitoy taomlari taomi',71600.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(32,6,'Xitoy taomlari #4','Xitoy taomlari taomi',43100.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(33,6,'Xitoy taomlari #5','Xitoy taomlari taomi',52300.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(34,6,'Xitoy taomlari #6','Xitoy taomlari taomi',79600.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(35,6,'Xitoy taomlari #7','Xitoy taomlari taomi',50000.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(36,6,'Xitoy taomlari #8','Xitoy taomlari taomi',54600.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(37,6,'Xitoy taomlari #9','Xitoy taomlari taomi',52100.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(38,6,'Xitoy taomlari #10','Xitoy taomlari taomi',53200.00,'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(39,7,'Yevropa taomlari #2','Yevropa taomlari taomi',60100.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(40,7,'Yevropa taomlari #3','Yevropa taomlari taomi',81700.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(41,7,'Yevropa taomlari #4','Yevropa taomlari taomi',90700.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(42,7,'Yevropa taomlari #5','Yevropa taomlari taomi',108500.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(43,7,'Yevropa taomlari #6','Yevropa taomlari taomi',94200.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(44,7,'Yevropa taomlari #7','Yevropa taomlari taomi',67000.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(45,7,'Yevropa taomlari #8','Yevropa taomlari taomi',67300.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(46,7,'Yevropa taomlari #9','Yevropa taomlari taomi',95500.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(47,7,'Yevropa taomlari #10','Yevropa taomlari taomi',96100.00,'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(48,8,'Italya oshxonasi #2','Italya oshxonasi taomi',67000.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(49,8,'Italya oshxonasi #3','Italya oshxonasi taomi',55100.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(50,8,'Italya oshxonasi #4','Italya oshxonasi taomi',97400.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(51,8,'Italya oshxonasi #5','Italya oshxonasi taomi',81800.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(52,8,'Italya oshxonasi #6','Italya oshxonasi taomi',62400.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(53,8,'Italya oshxonasi #7','Italya oshxonasi taomi',51800.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(54,8,'Italya oshxonasi #8','Italya oshxonasi taomi',90000.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(55,8,'Italya oshxonasi #9','Italya oshxonasi taomi',87200.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(56,8,'Italya oshxonasi #10','Italya oshxonasi taomi',69200.00,'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(57,9,'Dengiz taomlari #2','Dengiz taomlari taomi',134700.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(58,9,'Dengiz taomlari #3','Dengiz taomlari taomi',110400.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(59,9,'Dengiz taomlari #4','Dengiz taomlari taomi',123900.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(60,9,'Dengiz taomlari #5','Dengiz taomlari taomi',85500.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(61,9,'Dengiz taomlari #6','Dengiz taomlari taomi',1399000.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:45:37',0,5),(62,9,'Dengiz taomlari #7','Dengiz taomlari taomi',99100.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(63,9,'Dengiz taomlari #8','Dengiz taomlari taomi',118900.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(64,9,'Dengiz taomlari #9','Dengiz taomlari taomi',73000.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(65,9,'Dengiz taomlari #10','Dengiz taomlari taomi',88800.00,'https://images.unsplash.com/photo-1553621042-f6e147245754?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(66,3,'Ichimliklar #2','Ichimliklar taomi',15800.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(67,3,'Ichimliklar #3','Ichimliklar taomi',13400.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(68,3,'Ichimliklar #4','Ichimliklar taomi',17400.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(69,3,'Ichimliklar #5','Ichimliklar taomi',19900.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(70,3,'Ichimliklar #6','Ichimliklar taomi',11800.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(71,3,'Ichimliklar #7','Ichimliklar taomi',14600.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(72,3,'Ichimliklar #8','Ichimliklar taomi',29100.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(73,3,'Ichimliklar #9','Ichimliklar taomi',23100.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(74,3,'Coca Cola','1 LITR',13000.00,'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:08:39',0,5),(75,10,'Shirinliklar #2','Shirinliklar taomi',43500.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(76,10,'Shirinliklar #3','Shirinliklar taomi',29500.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(77,10,'Shirinliklar #4','Shirinliklar taomi',31300.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(78,10,'Shirinliklar #5','Shirinliklar taomi',16700.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(79,10,'Shirinliklar #6','Shirinliklar taomi',27800.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(80,10,'Shirinliklar #7','Shirinliklar taomi',40000.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(81,10,'Shirinliklar #8','Shirinliklar taomi',41700.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(82,10,'Shirinliklar #9','Shirinliklar taomi',43700.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(83,10,'Shirinliklar #10','Shirinliklar taomi',37800.00,'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-23 11:06:19',0,5),(84,5,'Pitsa #3','Pitsa taomi',62600.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(85,5,'Pitsa #4','Pitsa taomi',52400.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(86,5,'Pitsa #5','Pitsa taomi',58000.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(87,5,'Pitsa #6','Pitsa taomi',73300.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(88,5,'Pitsa #7','Pitsa taomi',59400.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(89,5,'Pitsa #8','Pitsa taomi',66800.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(90,5,'Chizburger','Pitsa taomi',50000.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(91,5,'Pitsa #10','Pitsa taomi',56400.00,'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(92,5,'Burger #2','Burger taomi',50900.00,'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(93,5,'Burger #3','Burger taomi',63500.00,'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(94,5,'Burger #4','Burger taomi',38300.00,'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(95,5,'Burger #5','Burger taomi',69300.00,'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(96,5,'Burger #6','Burger taomi',64300.00,'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(97,5,'Burger #7','Burger taomi',52600.00,'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(99,5,'Burger #9','Burger taomi',40000.00,'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5),(100,5,'Burger #10','Burger taomi',35000.00,'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop',1,'2025-09-23 11:06:19','2025-09-24 13:43:17',0,5);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'yusuf','usmonovyusuf693@gmail.com','$2y$10$PI28Hviox/MMnXD7c.DI1eNLNEmyttOzC3QDKNeRJ2/FffST2Wt7O','customer','2025-09-26 06:41:39');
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

-- Dump completed on 2025-09-26 14:59:07
