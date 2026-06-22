-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: otms
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `locale`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES (1,'System Administrator','admin@otms.test',NULL,'$2y$12$nQbQr7vSyhK8PN.1jaK/DeW6r8wMcv4SRLgVUbdg6.ZgR6i9tDOrq','admin','en',1,NULL,'2026-06-21 10:47:28','2026-06-22 08:56:42'),(2,'Sales Officer','sales@otms.test',NULL,'$2y$12$G.RTY5HMob9vvB/6f/EMf.YWe82tjM4sQc0AsWVWEtg5.kK6/bltq','sales','ps',1,NULL,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(3,'Accountant','accountant@otms.test',NULL,'$2y$12$MMwDlA9XD2pE4jXj0EzBHOsZlN011v1pZgULCb50YcxpvQiAunegm','accountant','ps',1,NULL,'2026-06-21 10:47:28','2026-06-21 10:47:28');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` (`id`, `customer_code`, `name`, `phone`, `address`, `type`, `opening_balance`, `credit_limit`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES (1,'CUS-00001','Ahmad','2423423','kabulk','regular',100.00,10000.00,'kabu',1,'2026-06-22 07:14:40','2026-06-22 07:14:40'),(2,'CUS-00002','karim','242342342','dfdfs','regular',100.00,10000.00,'dfsdfsdfdsf',1,'2026-06-22 08:39:30','2026-06-22 08:39:30');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `expense_categories`
--

LOCK TABLES `expense_categories` WRITE;
/*!40000 ALTER TABLE `expense_categories` DISABLE KEYS */;
INSERT INTO `expense_categories` (`id`, `name_en`, `name_ps`, `name_fa`, `is_active`, `created_at`, `updated_at`) VALUES (1,'Fuel','سون توکي','مواد سوخت',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(2,'Transport','ټرانسپورټ','ترانسپورت',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(3,'Salary','معاش','معاش',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(4,'Office rent','د دفتر کرایه','کرایه دفتر',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(5,'Electricity','برېښنا','برق',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(6,'Internet','انټرنېټ','انترنت',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(7,'Repair and maintenance','ترمیم او ساتنه','ترمیم و نگهداری',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(8,'Driver expense','د موټر چلوونکي لګښت','مصرف راننده',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(9,'Food and refreshment','خواړه او څښاک','غذا و نوشیدنی',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(10,'Tax or government fee','مالیه یا دولتي فیس','مالیات یا فیس دولتی',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(11,'Miscellaneous','متفرقه','متفرقه',1,'2026-06-21 10:47:28','2026-06-21 10:47:28'),(12,'Other','نور','سایر',1,'2026-06-21 10:47:28','2026-06-21 10:47:28');
/*!40000 ALTER TABLE `expense_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
INSERT INTO `invoices` (`id`, `invoice_number`, `invoice_date`, `customer_id`, `oil_type`, `quantity`, `unit_type`, `unit_price`, `subtotal`, `discount`, `total_amount`, `paid_amount`, `remaining_amount`, `payment_method`, `vehicle_number`, `driver_name`, `delivery_location`, `notes`, `status`, `cancellation_reason`, `cancelled_at`, `created_by`, `created_at`, `updated_at`) VALUES (1,'INV-2026-00001','2026-06-22',1,'Petrol',5.000,'liter',10.00,50.00,0.00,50.00,50.00,0.00,'credit',NULL,NULL,NULL,NULL,'paid',NULL,NULL,1,'2026-06-22 07:15:22','2026-06-22 07:16:05'),(2,'INV-2026-00002','2026-06-22',1,'Petrol',5.000,'liter',10.00,50.00,0.00,50.00,50.00,0.00,'credit',NULL,NULL,NULL,NULL,'paid',NULL,NULL,1,'2026-06-22 09:06:32','2026-06-22 09:07:11');
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` (`id`, `payment_number`, `payment_date`, `customer_id`, `invoice_id`, `amount`, `payment_method`, `reference_number`, `notes`, `received_by`, `created_at`, `updated_at`) VALUES (1,'PAY-2026-00001','2026-06-22',1,NULL,30.00,'cash',NULL,'sdf',1,'2026-06-22 07:15:47','2026-06-22 07:15:47'),(2,'PAY-2026-00002','2026-06-22',1,NULL,20.00,'cash',NULL,'dfs',1,'2026-06-22 07:16:05','2026-06-22 07:16:05'),(3,'PAY-2026-00003','2026-06-22',2,NULL,100.00,'cash',NULL,'ds',1,'2026-06-22 09:02:22','2026-06-22 09:02:22'),(4,'PAY-2026-00004','2026-06-22',1,NULL,100.00,'cash',NULL,NULL,1,'2026-06-22 09:04:01','2026-06-22 09:04:01'),(5,'PAY-2026-00005','2026-06-22',1,2,20.00,'cash',NULL,'Initial invoice payment',1,'2026-06-22 09:06:32','2026-06-22 09:06:32'),(6,'PAY-2026-00006','2026-06-22',1,NULL,30.00,'cash',NULL,NULL,1,'2026-06-22 09:07:11','2026-06-22 09:07:11');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `payment_allocations`
--

LOCK TABLES `payment_allocations` WRITE;
/*!40000 ALTER TABLE `payment_allocations` DISABLE KEYS */;
INSERT INTO `payment_allocations` (`id`, `payment_id`, `invoice_id`, `allocation_type`, `amount`, `created_at`, `updated_at`) VALUES (1,1,1,'invoice',30.00,'2026-06-22 07:15:47','2026-06-22 07:15:47'),(2,2,1,'invoice',20.00,'2026-06-22 07:16:05','2026-06-22 07:16:05'),(3,3,NULL,'opening_balance',100.00,'2026-06-22 09:02:22','2026-06-22 09:02:22'),(4,4,NULL,'opening_balance',100.00,'2026-06-22 09:04:01','2026-06-22 09:04:01'),(5,5,2,'invoice',20.00,'2026-06-22 09:06:32','2026-06-22 09:06:32'),(6,6,2,'invoice',30.00,'2026-06-22 09:07:11','2026-06-22 09:07:11');
/*!40000 ALTER TABLE `payment_allocations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
INSERT INTO `expenses` (`id`, `expense_number`, `expense_date`, `expense_category_id`, `amount`, `paid_to`, `payment_method`, `description`, `receipt_number`, `attachment_path`, `recorded_by`, `created_at`, `updated_at`) VALUES (1,'EXP-2026-00001','2026-06-22',3,1000.00,'kabul','cash',NULL,'Gh434',NULL,1,'2026-06-22 09:08:24','2026-06-22 09:08:24');
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`) VALUES ('company_address','Kabul, Afghanistan','2026-06-21 10:47:28','2026-06-21 10:47:28'),('company_email','info@example.com','2026-06-21 10:47:29','2026-06-21 10:47:29'),('company_name','حاجی بابا پطرول پمپ','2026-06-22 04:56:13','2026-06-22 04:56:13'),('company_phone','+93 700 000 000','2026-06-21 10:47:29','2026-06-21 10:47:29'),('currency','AFN','2026-06-21 10:47:29','2026-06-21 10:47:29'),('default_locale','ps','2026-06-22 04:56:13','2026-06-22 04:56:13'),('invoice_footer','Thank you for your business.','2026-06-21 10:47:29','2026-06-21 10:47:29'),('invoice_prefix','INV','2026-06-21 10:47:29','2026-06-21 10:47:29'),('language_en_enabled','1','2026-06-22 04:56:13','2026-06-22 04:59:35'),('language_fa_enabled','0','2026-06-22 04:56:13','2026-06-22 04:56:13'),('language_ps_enabled','1','2026-06-22 04:56:13','2026-06-22 04:56:13');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `subject_type`, `subject_id`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES (1,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 10:48:53','2026-06-21 10:48:53'),(2,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 10:48:57','2026-06-21 10:48:57'),(3,1,'logout','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 10:50:59','2026-06-21 10:50:59'),(4,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 10:59:59','2026-06-21 10:59:59'),(5,1,'created','App\\Models\\Customer',1,'ahmad','127.0.0.1','2026-06-21 11:01:14','2026-06-21 11:01:14'),(6,1,'created','App\\Models\\Invoice',1,'INV-2026-00001','127.0.0.1','2026-06-21 11:02:17','2026-06-21 11:02:17'),(7,1,'created','App\\Models\\Payment',1,'PAY-2026-00001','127.0.0.1','2026-06-21 11:03:48','2026-06-21 11:03:48'),(8,1,'created','App\\Models\\Liability',1,'LIA-2026-00001','127.0.0.1','2026-06-21 11:04:59','2026-06-21 11:04:59'),(9,1,'logout','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 11:09:15','2026-06-21 11:09:15'),(10,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 11:09:27','2026-06-21 11:09:27'),(11,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 11:16:25','2026-06-21 11:16:25'),(12,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 11:23:16','2026-06-21 11:23:16'),(13,1,'logout','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 11:25:22','2026-06-21 11:25:22'),(14,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 11:25:30','2026-06-21 11:25:30'),(15,1,'logout','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 11:28:10','2026-06-21 11:28:10'),(16,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-21 11:28:22','2026-06-21 11:28:22'),(17,1,'backup_created',NULL,NULL,'otms_2026-06-21_15-59-08.sqlite','127.0.0.1','2026-06-21 11:29:08','2026-06-21 11:29:08'),(18,1,'created','App\\Models\\Invoice',2,'INV-2026-00002','127.0.0.1','2026-06-21 11:37:21','2026-06-21 11:37:21'),(19,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-22 04:25:28','2026-06-22 04:25:28'),(20,1,'logout','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-22 04:46:23','2026-06-22 04:46:23'),(21,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-22 04:46:35','2026-06-22 04:46:35'),(22,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-22 04:46:58','2026-06-22 04:46:58'),(23,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-22 04:59:19','2026-06-22 04:59:19'),(24,1,'updated_settings','App\\Models\\Setting',NULL,NULL,'127.0.0.1','2026-06-22 04:59:35','2026-06-22 04:59:35'),(25,1,'created','App\\Models\\Customer',2,'mahmood','127.0.0.1','2026-06-22 05:00:26','2026-06-22 05:00:26'),(26,1,'created','App\\Models\\Invoice',3,'INV-2026-00003','127.0.0.1','2026-06-22 05:02:20','2026-06-22 05:02:20'),(27,1,'created','App\\Models\\Customer',3,'tahir','127.0.0.1','2026-06-22 05:04:08','2026-06-22 05:04:08'),(28,1,'created','App\\Models\\Invoice',4,'INV-2026-00004','127.0.0.1','2026-06-22 05:04:33','2026-06-22 05:04:33'),(29,1,'created','App\\Models\\Invoice',5,'INV-2026-00005','127.0.0.1','2026-06-22 05:14:15','2026-06-22 05:14:15'),(30,1,'login','App\\Models\\User',1,'admin@otms.test','127.0.0.1','2026-06-22 05:36:24','2026-06-22 05:36:24'),(31,1,'received_customer_payment','App\\Models\\Payment',5,'PAY-2026-00005','127.0.0.1','2026-06-22 06:04:30','2026-06-22 06:04:30'),(32,1,'received_customer_payment','App\\Models\\Payment',6,'PAY-2026-00006','127.0.0.1','2026-06-22 06:22:42','2026-06-22 06:22:42'),(33,1,'received_customer_payment','App\\Models\\Payment',7,'PAY-2026-00007','127.0.0.1','2026-06-22 06:22:58','2026-06-22 06:22:58'),(34,1,'received_customer_payment','App\\Models\\Payment',8,'PAY-2026-00008','127.0.0.1','2026-06-22 06:23:07','2026-06-22 06:23:07'),(35,1,'created','App\\Models\\Customer',1,'Ahmad','127.0.0.1','2026-06-22 07:14:40','2026-06-22 07:14:40'),(36,1,'created','App\\Models\\Invoice',1,'INV-2026-00001','127.0.0.1','2026-06-22 07:15:22','2026-06-22 07:15:22'),(37,1,'received_customer_payment','App\\Models\\Payment',1,'PAY-2026-00001','127.0.0.1','2026-06-22 07:15:47','2026-06-22 07:15:47'),(38,1,'received_customer_payment','App\\Models\\Payment',2,'PAY-2026-00002','127.0.0.1','2026-06-22 07:16:05','2026-06-22 07:16:05'),(39,1,'created','App\\Models\\Customer',2,'karim','127.0.0.1','2026-06-22 08:39:30','2026-06-22 08:39:30'),(40,1,'received_customer_payment','App\\Models\\Payment',3,'PAY-2026-00003','127.0.0.1','2026-06-22 09:02:22','2026-06-22 09:02:22'),(41,1,'received_customer_payment','App\\Models\\Payment',4,'PAY-2026-00004','127.0.0.1','2026-06-22 09:04:01','2026-06-22 09:04:01'),(42,1,'created','App\\Models\\Invoice',2,'INV-2026-00002','127.0.0.1','2026-06-22 09:06:32','2026-06-22 09:06:32'),(43,1,'received_customer_payment','App\\Models\\Payment',6,'PAY-2026-00006','127.0.0.1','2026-06-22 09:07:11','2026-06-22 09:07:11'),(44,1,'created','App\\Models\\Expense',1,'EXP-2026-00001','127.0.0.1','2026-06-22 09:08:24','2026-06-22 09:08:24');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-22 14:17:56
