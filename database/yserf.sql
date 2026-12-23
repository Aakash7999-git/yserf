-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: yserf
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
-- Table structure for table `admission_applications`
--

DROP TABLE IF EXISTS `admission_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admission_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference` varchar(50) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `program_id` bigint(20) unsigned DEFAULT NULL,
  `enrollment_option` enum('course_only','course_with_cert','program_bundle') NOT NULL DEFAULT 'course_only',
  `promo_id` bigint(20) unsigned DEFAULT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `course_fee_snapshot` decimal(12,2) NOT NULL DEFAULT 0.00,
  `enrollment_fee_snapshot` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cert_fee_snapshot` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_snapshot` decimal(12,2) NOT NULL DEFAULT 0.00,
  `final_payable_snapshot` decimal(12,2) NOT NULL DEFAULT 0.00,
  `pricing_breakdown_json` longtext DEFAULT NULL,
  `applicant_name` varchar(150) NOT NULL,
  `guardian_name` varchar(150) DEFAULT NULL,
  `mother_name` varchar(150) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'submitted',
  `payment_status` enum('unpaid','pending','paid','free','waived') NOT NULL DEFAULT 'unpaid',
  `payment_order_id` bigint(20) unsigned DEFAULT NULL,
  `consent_verified` tinyint(1) NOT NULL DEFAULT 0,
  `consent_version` varchar(30) NOT NULL DEFAULT 'v1.0',
  `consent_recorded_at` datetime DEFAULT NULL,
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `review_notes` varchar(255) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference` (`reference`),
  KEY `fk_admissions_course` (`course_id`),
  CONSTRAINT `fk_admissions_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admission_applications`
--

LOCK TABLES `admission_applications` WRITE;
/*!40000 ALTER TABLE `admission_applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `admission_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `approvals`
--

DROP TABLE IF EXISTS `approvals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `approvals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module` varchar(60) NOT NULL,
  `entity_type` varchar(80) NOT NULL,
  `entity_id` bigint(20) unsigned NOT NULL,
  `title` varchar(190) NOT NULL,
  `requested_by` bigint(20) unsigned DEFAULT NULL,
  `assigned_role` varchar(60) NOT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `decision_by` bigint(20) unsigned DEFAULT NULL,
  `decision_notes` text DEFAULT NULL,
  `decided_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_approvals_status` (`status`,`assigned_role`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approvals`
--

LOCK TABLES `approvals` WRITE;
/*!40000 ALTER TABLE `approvals` DISABLE KEYS */;
INSERT INTO `approvals` VALUES (1,'finance','finance_transaction',3,'Approve National FDP Speaker Honorarium Voucher (₹14,500)',8,'founder_trustee',NULL,'pending',NULL,NULL,NULL,'2026-12-12 20:04:13'),(2,'academic','admission',1,'Review Pending Course Admission Applications',7,'admission_coordinator',NULL,'pending',NULL,NULL,NULL,'2026-12-12 20:04:13');
/*!40000 ALTER TABLE `approvals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assessments`
--

DROP TABLE IF EXISTS `assessments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` bigint(20) unsigned DEFAULT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `title` varchar(190) NOT NULL,
  `assessment_type` varchar(40) NOT NULL DEFAULT 'final',
  `max_marks` decimal(6,2) NOT NULL DEFAULT 300.00,
  `exam_date` date DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'published',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assessments`
--

LOCK TABLES `assessments` WRITE;
/*!40000 ALTER TABLE `assessments` DISABLE KEYS */;
INSERT INTO `assessments` VALUES (1,1,9,'Term End Examination - Python','final',300.00,'2026-11-20',6,'published','2026-12-12 20:04:12'),(2,2,45,'Research Methodology Evaluation','final',300.00,'2026-11-25',4,'published','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `assessments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_records`
--

DROP TABLE IF EXISTS `attendance_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `batch_id` bigint(20) unsigned DEFAULT NULL,
  `attendance_date` date NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'present',
  `marked_by` bigint(20) unsigned DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_att_student_date` (`student_id`,`attendance_date`),
  CONSTRAINT `fk_att_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_records`
--

LOCK TABLES `attendance_records` WRITE;
/*!40000 ALTER TABLE `attendance_records` DISABLE KEYS */;
INSERT INTO `attendance_records` VALUES (1,1,1,'2026-12-10','present',6,NULL,'2026-12-12 20:04:12'),(2,1,1,'2026-12-11','present',6,NULL,'2026-12-12 20:04:12'),(3,2,2,'2026-12-11','present',4,NULL,'2026-12-12 20:04:12');
/*!40000 ALTER TABLE `attendance_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_sessions`
--

DROP TABLE IF EXISTS `attendance_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `batch_id` bigint(20) unsigned DEFAULT NULL,
  `session_date` date NOT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `faculty_user_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('open','closed','locked') NOT NULL DEFAULT 'open',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_attsess_course` (`course_id`),
  KEY `idx_attsess_date` (`session_date`),
  CONSTRAINT `fk_attsess_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_sessions`
--

LOCK TABLES `attendance_sessions` WRITE;
/*!40000 ALTER TABLE `attendance_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendance_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(100) NOT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `old_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_value`)),
  `new_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_value`)),
  `reason` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_audit_entity` (`entity_type`,`entity_id`),
  KEY `fk_audit_user` (`user_id`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (2,1,'registration.approve','registration_application',1,'{\"status\":\"pending_approval\"}','{\"status\":\"approved\"}','Approved by administrator','127.0.0.1','2026-12-12 21:43:54'),(3,1,'user.status_change','user',15,NULL,'{\"status\":\"suspended\"}','Automated suspension test','127.0.0.1','2026-12-12 21:43:54'),(4,1,'user.status_change','user',15,NULL,'{\"status\":\"active\"}','Reactivated for reset test','127.0.0.1','2026-12-12 21:43:55'),(7,NULL,'admission.submit','admission_application',1,NULL,'{\"reference\":\"YSERF-ADM-2026-0001\"}','Public admission submitted','127.0.0.1','2026-12-12 21:44:00'),(8,7,'cms.post.create','cms_post',8,NULL,'{\"status\":\"pending_review\"}',NULL,'127.0.0.1','2026-12-12 21:44:00'),(10,1,'registration.approve','registration_application',3,'{\"status\":\"pending_approval\"}','{\"status\":\"approved\"}','Approved by administrator','127.0.0.1','2026-12-12 21:44:52'),(11,1,'user.status_change','user',17,NULL,'{\"status\":\"suspended\"}','Automated suspension test','127.0.0.1','2026-12-12 21:44:52'),(12,1,'user.status_change','user',17,NULL,'{\"status\":\"active\"}','Reactivated for reset test','127.0.0.1','2026-12-12 21:44:53'),(15,NULL,'admission.submit','admission_application',2,NULL,'{\"reference\":\"YSERF-ADM-2026-0002\"}','Public admission submitted','127.0.0.1','2026-12-12 21:44:58'),(16,7,'cms.post.create','cms_post',9,NULL,'{\"status\":\"pending_review\"}',NULL,'127.0.0.1','2026-12-12 21:44:58'),(17,1,'document.download','document',1,NULL,'{\"serial\":\"YSERF-DON-2026-9001\"}',NULL,'127.0.0.1','2026-12-12 21:45:00'),(19,1,'registration.approve','registration_application',5,'{\"status\":\"pending_approval\"}','{\"status\":\"approved\"}','Approved by administrator','127.0.0.1','2026-12-12 21:48:50'),(20,1,'user.status_change','user',19,NULL,'{\"status\":\"suspended\"}','Automated suspension test','127.0.0.1','2026-12-12 21:48:50'),(21,1,'user.status_change','user',19,NULL,'{\"status\":\"active\"}','Reactivated for reset test','127.0.0.1','2026-12-12 21:48:50'),(24,NULL,'admission.submit','admission_application',3,NULL,'{\"reference\":\"YSERF-ADM-2026-0003\"}','Public admission submitted','127.0.0.1','2026-12-12 21:48:56'),(25,7,'cms.post.create','cms_post',10,NULL,'{\"status\":\"pending_review\"}',NULL,'127.0.0.1','2026-12-12 21:48:56'),(26,1,'document.download','document',1,NULL,'{\"serial\":\"YSERF-DON-2026-9001\"}',NULL,'127.0.0.1','2026-12-12 21:48:58'),(28,1,'registration.approve','registration_application',7,'{\"status\":\"pending_approval\"}','{\"status\":\"approved\"}','Approved by administrator','127.0.0.1','2026-12-12 22:03:33'),(29,1,'user.status_change','user',21,NULL,'{\"status\":\"suspended\"}','Automated suspension test','127.0.0.1','2026-12-12 22:03:33'),(30,1,'user.status_change','user',21,NULL,'{\"status\":\"active\"}','Reactivated for reset test','127.0.0.1','2026-12-12 22:03:33'),(33,1,'user.password_change','user',1,NULL,NULL,'User updated password','127.0.0.1','2026-12-12 22:12:22'),(34,NULL,'admission.submit','admission_application',4,NULL,'{\"reference\":\"YSERF-ADM-2026-0004\"}','Public admission submitted','::1','2026-12-14 17:36:22'),(35,NULL,'admission.submit','admission_application',5,NULL,'{\"reference\":\"YSERF-ADM-2026-0005\"}','Public admission submitted','::1','2026-12-14 17:39:40'),(43,NULL,'admission.submit','admission_application',6,NULL,'{\"reference\":\"YSERF-ADM-2026-0006\"}','Public admission submitted','::1','2026-12-14 18:01:18'),(47,NULL,'admission.submit','admission_application',7,NULL,'{\"reference\":\"YSERF-ADM-2026-0007\"}','Public admission submitted','::1','2026-12-14 18:17:49'),(48,NULL,'admission.submit','admission_application',8,NULL,'{\"reference\":\"YSERF-ADM-2026-0008\"}','Public admission submitted','::1','2026-12-15 15:06:21'),(49,NULL,'admission.submit','admission_application',9,NULL,'{\"reference\":\"YSERF-ADM-2026-0009\"}','Public admission submitted','::1','2026-12-15 15:30:25'),(50,NULL,'admission.submit','admission_application',10,NULL,'{\"reference\":\"YSERF-ADM-2026-0010\"}','Public admission submitted','::1','2026-12-15 15:31:02'),(51,NULL,'admission.submit','admission_application',11,NULL,'{\"reference\":\"YSERF-ADM-2026-0011\"}','Public admission submitted','::1','2026-12-15 15:42:19'),(52,NULL,'admission.submit','admission_application',12,NULL,'{\"reference\":\"YSERF-ADM-2026-0012\"}','Public admission submitted','::1','2026-12-15 15:51:10'),(53,NULL,'admission.submit','admission_application',13,NULL,'{\"reference\":\"YSERF-ADM-2026-0013\"}','Public admission submitted','::1','2026-12-15 16:02:23'),(54,NULL,'admission.submit','admission_application',14,NULL,'{\"reference\":\"YSERF-ADM-2026-0014\"}','Public admission submitted','::1','2026-12-15 16:09:18'),(55,NULL,'admission.submit','admission_application',15,NULL,'{\"reference\":\"YSERF-ADM-2026-0015\"}','Public admission submitted','::1','2026-12-15 16:20:56'),(56,NULL,'admission.submit','admission_application',16,NULL,'{\"reference\":\"YSERF-ADM-2026-0016\"}','Public admission submitted','::1','2026-12-15 16:26:08'),(57,NULL,'admission.submit','admission_application',17,NULL,'{\"reference\":\"YSERF-ADM-2026-0017\"}','Public admission submitted','::1','2026-12-16 14:03:27'),(58,NULL,'admission.submit','admission_application',18,NULL,'{\"reference\":\"YSERF-ADM-2026-0018\"}','Public admission submitted','::1','2026-12-16 14:06:44'),(59,NULL,'admission.submit','admission_application',19,NULL,'{\"reference\":\"YSERF-ADM-2026-0019\"}','Public admission submitted','::1','2026-12-16 14:19:00'),(60,NULL,'admission.submit','admission_application',20,NULL,'{\"reference\":\"YSERF-ADM-2026-0020\"}','Public admission submitted','::1','2026-12-16 14:19:28'),(61,NULL,'admission.submit','admission_application',21,NULL,'{\"reference\":\"YSERF-ADM-2026-0021\"}','Public admission submitted','::1','2026-12-16 14:27:58'),(62,NULL,'admission.submit','admission_application',22,NULL,'{\"reference\":\"YSERF-ADM-2026-0022\"}','Public admission submitted','::1','2026-12-16 14:33:56'),(63,NULL,'admission.submit','admission_application',23,NULL,'{\"reference\":\"YSERF-ADM-2026-0023\"}','Public admission submitted','::1','2026-12-16 14:39:35'),(64,NULL,'admission.submit','admission_application',24,NULL,'{\"reference\":\"YSERF-ADM-2026-0024\"}','Public admission submitted','::1','2026-12-16 14:43:35'),(65,NULL,'admission.submit','admission_application',25,NULL,'{\"reference\":\"YSERF-ADM-2026-0025\"}','Public admission submitted','::1','2026-12-16 14:44:54'),(66,NULL,'admission.submit','admission_application',26,NULL,'{\"reference\":\"YSERF-ADM-2026-0026\"}','Public admission submitted','::1','2026-12-16 15:58:55'),(67,NULL,'admission.submit','admission_application',27,NULL,'{\"reference\":\"YSERF-ADM-2026-0027\"}','Public admission submitted','::1','2026-12-16 16:00:07'),(68,NULL,'admission.submit','admission_application',28,NULL,'{\"reference\":\"YSERF-ADM-2026-0028\"}','Public admission submitted','::1','2026-12-16 16:05:09'),(69,NULL,'admission.submit','admission_application',29,NULL,'{\"reference\":\"YSERF-ADM-2026-0029\",\"option\":\"course_with_cert\",\"final_payable\":3575}','Public admission submitted with server pricing snapshot','::1','2026-12-17 13:45:26'),(70,NULL,'admission.submit','admission_application',30,NULL,'{\"reference\":\"YSERF-ADM-2026-0030\",\"option\":\"course_with_cert\",\"final_payable\":3575}','Public admission submitted with server pricing snapshot','::1','2026-12-17 13:45:56'),(71,NULL,'admission.submit','admission_application',31,NULL,'{\"reference\":\"YSERF-ADM-2026-0031\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 13:46:14'),(72,NULL,'admission.submit','admission_application',32,NULL,'{\"reference\":\"YSERF-ADM-2026-0032\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 13:54:21'),(73,NULL,'admission.submit','admission_application',33,NULL,'{\"reference\":\"YSERF-ADM-2026-0033\",\"option\":\"course_with_cert\",\"final_payable\":3575}','Public admission submitted with server pricing snapshot','::1','2026-12-17 14:15:47'),(74,NULL,'admission.submit','admission_application',34,NULL,'{\"reference\":\"YSERF-ADM-2026-0034\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 14:38:42'),(75,NULL,'admission.submit','admission_application',35,NULL,'{\"reference\":\"YSERF-ADM-2026-0035\",\"option\":\"course_with_cert\",\"final_payable\":3575}','Public admission submitted with server pricing snapshot','::1','2026-12-17 14:40:12'),(76,NULL,'admission.submit','admission_application',36,NULL,'{\"reference\":\"YSERF-ADM-2026-0036\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 14:47:18'),(77,NULL,'admission.submit','admission_application',37,NULL,'{\"reference\":\"YSERF-ADM-2026-0037\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 14:51:42'),(78,NULL,'admission.submit','admission_application',38,NULL,'{\"reference\":\"YSERF-ADM-2026-0038\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 15:13:07'),(79,NULL,'admission.submit','admission_application',39,NULL,'{\"reference\":\"YSERF-ADM-2026-0039\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 15:14:09'),(80,NULL,'admission.submit','admission_application',40,NULL,'{\"reference\":\"YSERF-ADM-2026-0040\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 15:35:00'),(81,NULL,'admission.submit','admission_application',41,NULL,'{\"reference\":\"YSERF-ADM-2026-0041\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-17 15:43:47'),(82,NULL,'admission.submit','admission_application',42,NULL,'{\"reference\":\"YSERF-ADM-2026-0042\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-18 11:57:12'),(83,NULL,'admission.submit','admission_application',43,NULL,'{\"reference\":\"YSERF-ADM-2026-0043\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-18 12:04:44'),(84,NULL,'admission.submit','admission_application',44,NULL,'{\"reference\":\"YSERF-ADM-2026-0044\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-21 12:20:13'),(85,NULL,'admission.submit','admission_application',45,NULL,'{\"reference\":\"YSERF-ADM-2026-0045\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-23 13:38:10'),(86,NULL,'admission.submit','admission_application',46,NULL,'{\"reference\":\"YSERF-ADM-2026-0046\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-23 13:46:26'),(87,NULL,'admission.submit','admission_application',47,NULL,'{\"reference\":\"YSERF-ADM-2026-0047\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-23 13:47:59'),(88,NULL,'admission.submit','admission_application',48,NULL,'{\"reference\":\"YSERF-ADM-2026-0048\",\"option\":\"course_only\",\"final_payable\":1850}','Public admission submitted with server pricing snapshot','::1','2026-12-23 13:57:24');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `award_categories`
--

DROP TABLE IF EXISTS `award_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `award_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(60) NOT NULL,
  `group_name` varchar(80) NOT NULL,
  `title_en` varchar(150) NOT NULL,
  `title_hi` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `award_categories`
--

LOCK TABLES `award_categories` WRITE;
/*!40000 ALTER TABLE `award_categories` DISABLE KEYS */;
INSERT INTO `award_categories` VALUES (1,'AWD-NAT','Awards & Honours','National Award','राष्ट्रीय पुरस्कार',NULL,1),(2,'AWD-INT','Awards & Honours','International Award','अंतर्राष्ट्रीय पुरस्कार',NULL,1),(3,'AWD-EXC','Awards & Honours','Excellence Award','उत्कृष्टता पुरस्कार',NULL,1),(4,'AWD-RES','Awards & Honours','Research Award','अनुसंधान पुरस्कार',NULL,1),(5,'AWD-INV','Awards & Honours','Innovation Award','नवाचार पुरस्कार',NULL,1),(6,'AWD-TCH','Awards & Honours','Teacher Award','शिक्षक सम्मान',NULL,1),(7,'AWD-STU','Awards & Honours','Student Award','विद्यार्थी पुरस्कार',NULL,1),(8,'AWD-YTH','Awards & Honours','Youth Award','युवा पुरस्कार',NULL,1),(9,'AWD-WOM','Awards & Honours','Women Leadership Award','महिला नेतृत्व पुरस्कार',NULL,1),(10,'AWD-SOC','Awards & Honours','Social Service Award','समाज सेवा पुरस्कार',NULL,1),(11,'AWD-ENV','Awards & Honours','Environmental Award','पर्यावरण पुरस्कार',NULL,1),(12,'FLW-YSF','Fellowships & Scholarships','YSERF Fellowship','वाईएसईआरएफ फ़ेलोशिप',NULL,1),(13,'SCH-YSF','Fellowships & Scholarships','YSERF Scholarship','वाईएसईआरएफ छात्रवृत्ति',NULL,1),(14,'CRT-PAR','Certifications','Certificate of Participation','सहभागिता प्रमाणपत्र',NULL,1),(15,'CRT-MRT','Certifications','Certificate of Merit','योग्यता प्रमाणपत्र',NULL,1),(16,'CRT-APP','Certifications','Certificate of Appreciation','प्रशंसा प्रमाणपत्र',NULL,1),(17,'CRT-PDC','Certifications','Professional Development Certificate','व्यावसायिक विकास प्रमाणपत्र',NULL,1);
/*!40000 ALTER TABLE `award_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `award_jury_assignments`
--

DROP TABLE IF EXISTS `award_jury_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `award_jury_assignments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomination_id` bigint(20) unsigned NOT NULL,
  `jury_user_id` bigint(20) unsigned NOT NULL,
  `score` tinyint(3) unsigned DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `decision` enum('pending','shortlist','approve','reject') NOT NULL DEFAULT 'pending',
  `decided_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_aja_nom_user` (`nomination_id`,`jury_user_id`),
  KEY `fk_aja_user` (`jury_user_id`),
  CONSTRAINT `fk_aja_nom` FOREIGN KEY (`nomination_id`) REFERENCES `award_nominations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_aja_user` FOREIGN KEY (`jury_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `award_jury_assignments`
--

LOCK TABLES `award_jury_assignments` WRITE;
/*!40000 ALTER TABLE `award_jury_assignments` DISABLE KEYS */;
/*!40000 ALTER TABLE `award_jury_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `award_nominations`
--

DROP TABLE IF EXISTS `award_nominations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `award_nominations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `nominee_name` varchar(150) NOT NULL,
  `email` varchar(190) DEFAULT NULL,
  `citation` text NOT NULL,
  `jury_score` decimal(5,2) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'nominated',
  `certificate_serial` varchar(80) DEFAULT NULL,
  `awarded_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_awd_nom_cat` (`category_id`),
  CONSTRAINT `fk_awd_nom_cat` FOREIGN KEY (`category_id`) REFERENCES `award_categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `award_nominations`
--

LOCK TABLES `award_nominations` WRITE;
/*!40000 ALTER TABLE `award_nominations` DISABLE KEYS */;
INSERT INTO `award_nominations` VALUES (1,3,'Dr. Kavita Joshi','hod@yserf.org','Outstanding leadership in teacher training, research mentorship, and community education.',96.50,'awarded','YSERF-AWD-2026-7001','2026-11-25 10:00:00','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `award_nominations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `batches`
--

DROP TABLE IF EXISTS `batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `batches` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `code` varchar(60) NOT NULL,
  `title` varchar(190) NOT NULL,
  `faculty_user_id` bigint(20) unsigned DEFAULT NULL,
  `session_label` varchar(40) NOT NULL DEFAULT '2026-27',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `schedule_text` varchar(150) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `fk_batches_course` (`course_id`),
  CONSTRAINT `fk_batches_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `batches`
--

LOCK TABLES `batches` WRITE;
/*!40000 ALTER TABLE `batches` DISABLE KEYS */;
INSERT INTO `batches` VALUES (1,9,13,'BATCH-2026-PY01','Python Programming Batch A (2026-27)',6,'2026-27','2026-08-01',NULL,'Mon–Fri • 10:00 AM – 12:00 PM','active','2026-12-12 20:04:12'),(2,45,2,'BATCH-2026-RM01','Research Methodology Cohort (2026-27)',4,'2026-27','2026-08-10',NULL,'Tue–Sat • 02:00 PM – 04:00 PM','active','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `board_resolutions`
--

DROP TABLE IF EXISTS `board_resolutions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `board_resolutions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `resolution_no` varchar(60) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meeting_date` date NOT NULL,
  `summary` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'approved',
  `approved_count` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `resolution_no` (`resolution_no`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `board_resolutions`
--

LOCK TABLES `board_resolutions` WRITE;
/*!40000 ALTER TABLE `board_resolutions` DISABLE KEYS */;
INSERT INTO `board_resolutions` VALUES (1,'RES-BOD-2026-01','Adoption of Unified ERP, RBAC & Document Verification Standards','2026-11-10','Approved central PostgreSQL/MySQL transactional serial allocation and strict Prohibition on unauthorised degree/diploma issuance until statutory approval.','approved',5,'2026-12-12 20:04:13'),(2,'RES-BOD-2026-02','Launch of Rural Digital Literacy Hubs in 18 Gram Panchayats','2026-12-01','Sanctioned initial community outreach budget and volunteer deployment guidelines.','approved',5,'2026-12-12 20:04:13');
/*!40000 ALTER TABLE `board_resolutions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cms_pages`
--

DROP TABLE IF EXISTS `cms_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cms_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) NOT NULL,
  `title_en` varchar(190) NOT NULL,
  `title_hi` varchar(190) DEFAULT NULL,
  `body_en` longtext DEFAULT NULL,
  `body_hi` longtext DEFAULT NULL,
  `seo_title` varchar(190) DEFAULT NULL,
  `seo_description` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `robots_index` varchar(40) NOT NULL DEFAULT 'index,follow',
  `status` varchar(20) NOT NULL DEFAULT 'published',
  `submitted_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cms_pages`
--

LOCK TABLES `cms_pages` WRITE;
/*!40000 ALTER TABLE `cms_pages` DISABLE KEYS */;
INSERT INTO `cms_pages` VALUES (1,'home','YSERF — Yuva Shakti Education, Research & Social Welfare Foundation','YSERF — युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन','An integrated institutional platform for education, research, vocational skills, and social welfare.','शिक्षा, अनुसंधान और समाज कल्याण का एकीकृत मंच।','YSERF — Yuva Shakti Education, Research & Social Welfare Foundation','Official institutional portal of YSERF covering 13 departments, 73 courses, Chapter 54 research labs, NGO initiatives, and QR credential verification.','YSERF, Yuva Shakti Foundation, Education, Research, Skill Development, NGO, Kanpur Nagar',NULL,NULL,'index,follow','published',NULL,NULL,'2026-12-12 20:04:13',NULL,'2026-12-12 20:04:13',NULL),(2,'about','About YSERF — Institutional Profile','YSERF संस्थान परिचय','Yuva Shakti Education, Research & Social Welfare Foundation (ESTD. 2026) bridges accessible skill education, open research, and community welfare.','युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन (स्थापना 2026) सुलभ शिक्षा, मुक्त शोध और समाज कल्याण के लिए समर्पित है।','About YSERF — Institutional Profile','Learn about YSERF mission, registered office in Kanpur Nagar, departments, and statutory governance.','About YSERF, Foundation Profile, Kanpur Nagar',NULL,NULL,'index,follow','published',NULL,NULL,'2026-12-12 20:04:13',NULL,'2026-12-12 20:04:13',NULL),(3,'vision','Vision, Mission & Objectives','दृष्टि, लक्ष्य एवं उद्देश्य','Empowering Youth, Enriching Society, Building a Sustainable Future through Education, Research, Innovation, Skill Development, and Social Welfare.','शिक्षा, अनुसंधान, नवाचार, कौशल विकास और समाज कल्याण के माध्यम से युवा सशक्तिकरण एवं सतत विकास।','Vision, Mission & Objectives — YSERF','Official motto, vision, mission pillars, and institutional objectives of YSERF.','YSERF Vision, Mission, Motto',NULL,NULL,'index,follow','published',NULL,NULL,'2026-12-12 20:04:13',NULL,'2026-12-12 20:04:13',NULL),(4,'policies','Policies, Privacy & Legal Governance','नीतियाँ, गोपनीयता एवं विधिक सूचना','Statutory Registry Status: TBC. Student, child, donor, and beneficiary records are protected under strict server-side RBAC.','वैधानिक स्थिति: TBC. विद्यार्थी, लाभार्थी एवं दानदाता डेटा पूर्णतः सुरक्षित और भूमिका-नियंत्रित है।','Policies & Legal — YSERF','Statutory disclosures, credential policies, privacy protections, and donation terms of YSERF.','YSERF Policies, Privacy, 80G, Statutory Registry',NULL,NULL,'index,follow','published',NULL,NULL,'2026-12-12 20:04:13',NULL,'2026-12-12 20:04:13',NULL);
/*!40000 ALTER TABLE `cms_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cms_posts`
--

DROP TABLE IF EXISTS `cms_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cms_posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_type` varchar(30) NOT NULL DEFAULT 'news',
  `slug` varchar(190) DEFAULT NULL,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `summary_en` text DEFAULT NULL,
  `summary_hi` text DEFAULT NULL,
  `content_en` longtext DEFAULT NULL,
  `content_hi` longtext DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `category` varchar(80) DEFAULT NULL,
  `author_name` varchar(150) DEFAULT NULL,
  `priority` smallint(5) unsigned NOT NULL DEFAULT 10,
  `published_at` date DEFAULT NULL,
  `starts_at` date DEFAULT NULL,
  `ends_at` date DEFAULT NULL,
  `seo_title` varchar(190) DEFAULT NULL,
  `seo_description` varchar(255) DEFAULT NULL,
  `seo_keywords` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'published',
  `submitted_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cms_posts_type` (`post_type`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cms_posts`
--

LOCK TABLES `cms_posts` WRITE;
/*!40000 ALTER TABLE `cms_posts` DISABLE KEYS */;
INSERT INTO `cms_posts` VALUES (1,'news','news-1','Admissions Open for 73 Certificate & Vocational Programs (2026–27)','सत्र 2026–27 के 73 प्रमाणपत्र एवं कौशल पाठ्यक्रमों में प्रवेश प्रारंभ','Applications are now open across Computer & IT, Programming, Teaching, Vocational Trades, and Research Methodology.','कंप्यूटर, प्रोग्रामिंग, शिक्षण, व्यावसायिक कौशल एवं शोध पाठ्यक्रमों में ऑनलाइन आवेदन प्रारंभ।',NULL,NULL,'assets/images/courses/it-classroom.webp','Admissions',NULL,10,'2026-12-05',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13',NULL),(2,'news','news-2','Call for Papers: National FDP & Annual Education Data Symposium','राष्ट्रीय एफडीपी एवं वार्षिक शिक्षा संगोष्ठी हेतु शोध पत्र आमंत्रण','Faculty members, scholars, and practitioners invited to register for Jan–Feb 2027 hybrid academic events.','शिक्षकों और शोधकर्ताओं को जनवरी–फरवरी 2027 की राष्ट्रीय संगोष्ठी में सहभागिता हेतु आमंत्रण।',NULL,NULL,'assets/images/gallery/academic-symposium.webp','Research & FDP',NULL,10,'2026-12-08',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-14 18:18:29',NULL),(3,'news','news-3','640+ Rural Youth Reached Through Digital Bridge Learning Hubs','ग्रामीण डिजिटल शिक्षण केंद्रों से 640+ युवाओं को मिला प्रशिक्षण','Volunteer coordinators completed weekend literacy and youth mentoring camps across 18 Gram Panchayats.','18 ग्राम पंचायतों में स्वयंसेवकों द्वारा साप्ताहिक डिजिटल साक्षरता शिविर संपन्न।',NULL,NULL,'assets/images/gallery/classroom-session.webp','NGO Impact',NULL,10,'2026-12-10',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-14 18:18:29',NULL),(4,'gallery','gallery-4','YSERF Skill Development & Digital Classroom Orientation','वाईएसईआरएफ कौशल विकास एवं डिजिटल कक्षा उन्मुखीकरण','Practical hands-on learning session at YSERF training hub.','प्रशिक्षण केंद्र में व्यावहारिक शिक्षण सत्र।',NULL,NULL,'assets/images/gallery/vocational-hub.webp','Campus & Labs',NULL,10,'2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-14 18:18:29',NULL),(5,'gallery','gallery-5','Community Welfare & Environmental Stewardship Camp','सामुदायिक कल्याण एवं पर्यावरण संरक्षण शिविर','Volunteers and community leaders collaborating on local welfare initiatives.','स्वयंसेवकों एवं नागरिकों का सामुदायिक सेवा अभियान।',NULL,NULL,'assets/images/gallery/welfare-drive.webp','Social Welfare',NULL,10,'2026-12-04',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13',NULL),(6,'gallery','gallery-6','Annual Academic & Leadership Recognition Ceremony','वार्षिक शैक्षणिक एवं नेतृत्व सम्मान समारोह','Honouring educators, researchers, and social contributors.','शिक्षकों, शोधकर्ताओं और समाजसेवियों का सम्मान।',NULL,NULL,'assets/images/gallery/award-honour.webp','Awards & Events',NULL,10,'2026-11-25',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13',NULL),(7,'announcement','announcement-7','2026–27 Academic Session & QR Certificate Verification Portal Live','शैक्षणिक सत्र 2026–27 एवं क्यूआर प्रमाणपत्र सत्यापन पोर्टल सक्रिय','All newly issued certificates and 80G donation receipts carry server-allocated serial numbers verifiable online.','सभी प्रमाणपत्र एवं 80G दान रसीदें ऑनलाइन सत्यापन योग्य हैं।',NULL,NULL,NULL,'Notice',NULL,10,'2026-12-11',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13',NULL),(12,'gallery','gallery-classroom-literacy','Foundational Classroom Learning & Literacy','बुनियादी कक्षा शिक्षण एवं साक्षरता सत्र','Guided classroom instruction fostering reading habits, numeracy, and confident student participation.','विद्यार्थियों में पठन, गणितीय समझ और आत्मविश्वास विकसित करने वाला कक्षा शिक्षण सत्र।',NULL,NULL,'assets/images/gallery/classroom-session.webp','Education & Literacy',NULL,11,'2026-12-12',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(13,'gallery','gallery-tribal-rural-education','Rural & Tribal Courtyard Learning Circle','ग्रामीण एवं जनजातीय क्षेत्र खुला शिक्षण केंद्र','Community volunteer mentors guiding first-generation rural learners with slates and primers in village courtyards.','ग्रामीण परिवेश में स्वयंसेवी शिक्षकों द्वारा बच्चों को स्लेट और पुस्तिकाओं के माध्यम से निःशुल्क बुनियादी शिक्षा।',NULL,NULL,'assets/images/gallery/tribal-education-circle.webp','Education & Literacy',NULL,12,'2026-12-13',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(14,'gallery','gallery-children-learning-kits','Student Learning Kits & Guided Study Drive','विद्यार्थी शिक्षण सामग्री वितरण एवं अध्ययन पहल','Supporting young school learners with essential notebooks, study workbooks, and collaborative classroom exercises.','स्कूली बच्चों को अभ्यास पुस्तिकाएँ, लेखन सामग्री और सहभागी शिक्षण सहायता उपलब्ध कराना।',NULL,NULL,'assets/images/gallery/children-learning-kit.webp','Education & Literacy',NULL,13,'2026-12-14',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(15,'gallery','gallery-community-health-camp','Preventive Healthcare & Village Checkup Camp','निवारक स्वास्थ्य जांच एवं ग्रामीण चिकित्सा शिविर','Accessible primary health screening, maternal consultation, and hygiene awareness outreach for underserved families.','वंचित ग्रामीण परिवारों के लिए प्राथमिक स्वास्थ्य परीक्षण, मातृ परामर्श और स्वच्छता जागरूकता शिविर।',NULL,NULL,'assets/images/gallery/health-awareness-camp.webp','Healthcare & Camps',NULL,14,'2026-12-14',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(16,'gallery','gallery-maternal-nutrition-awareness','Maternal & Child Nutrition Awareness Workshop','मातृ एवं शिशु पोषण जागरूकता कार्यशाला','Interactive village counselling promoting balanced local diets, clean drinking water, and preventive family care.','ग्रामीण माताओं को संतुलित स्थानीय आहार, स्वच्छ पेयजल और निवारक स्वास्थ्य देखभाल की व्यावहारिक जानकारी।',NULL,NULL,'assets/images/gallery/maternal-nutrition-camp.webp','Healthcare & Camps',NULL,15,'2026-12-15',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(17,'gallery','gallery-women-tailoring-skills','Women Livelihood & Tailoring Skill Workshop','महिला आजीविका एवं सिलाई कौशल प्रशिक्षण कार्यशाला','Hands-on garment crafting and tailoring training designed to strengthen women self-help groups and economic independence.','महिलाओं को सिलाई और परिधान निर्माण का व्यावहारिक प्रशिक्षण देकर आत्मनिर्भर आजीविका से जोड़ने की पहल।',NULL,NULL,'assets/images/gallery/women-tailoring-empowerment.webp','Skill & Women Empowerment',NULL,16,'2026-12-15',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(18,'gallery','gallery-green-sapling-plantation','Green Corridor Sapling Plantation Initiative','हरित गलियारा वृक्षारोपण एवं पर्यावरण संरक्षण अभियान','Youth volunteers and local residents planting native saplings to strengthen rural shade cover and ecological stewardship.','ग्रामीण विद्यालय परिसरों और सामुदायिक भूमि पर युवाओं व नागरिकों द्वारा देशी पौधों का रोपण एवं संरक्षण।',NULL,NULL,'assets/images/gallery/tree-plantation-drive.webp','Environment & Rural',NULL,17,'2026-12-15',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(19,'gallery','gallery-volunteer-outreach-planning','Volunteer Mobilisation & Village Development Dialogue','स्वयंसेवक सहभागिता एवं ग्राम विकास संवाद','Dedicated youth volunteers coordinating literacy schedules and hygiene outreach alongside village community members.','ग्रामीण नागरिकों के साथ मिलकर साक्षरता, स्वच्छता और सामुदायिक सहायता योजनाओं की रूपरेखा तैयार करते स्वयंसेवक।',NULL,NULL,'assets/images/gallery/volunteer-community-rally.webp','Social Welfare',NULL,18,'2026-12-16',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(20,'gallery','gallery-winter-relief-assistance','Seasonal Care Kits & Community Assistance Drive','शीतकालीन कंबल एवं सामुदायिक सहायता वितरण अभियान','Extending warm seasonal essentials and essential household nutrition support with dignity to elderly villagers and families.','वरिष्ठ नागरिकों और जरूरतमंद ग्रामीण परिवारों तक सम्मानपूर्वक शीतकालीन सहायता और आवश्यक सामग्री पहुँचाना।',NULL,NULL,'assets/images/gallery/winter-relief-distribution.webp','Social Welfare',NULL,19,'2026-12-16',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(21,'gallery','gallery-research-methodology-workshop','Collaborative Academic Research & Library Study','सहयोगी शैक्षणिक अनुसंधान एवं पुस्तकालय अध्ययन सत्र','Faculty mentors and scholars reviewing empirical studies, field data, and policy frameworks together.','प्राध्यापकों और शोधार्थियों द्वारा शैक्षणिक शोध-पत्रों, क्षेत्रीय आंकड़ों और नीतिगत रूपरेखा का संयुक्त अध्ययन।',NULL,NULL,'assets/images/gallery/research-seminar-workshop.webp','Research & Events',NULL,20,'2026-12-16',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(22,'gallery','gallery-academic-symposium-hall','Educational Symposium & Knowledge Exchange','शैक्षणिक संगोष्ठी एवं ज्ञान-विनिमय सत्र','Interactive conference discussions bringing educators, practitioners, and learners together on inclusive pedagogy.','समावेशी शिक्षण विधियों और शैक्षणिक गुणवत्ता पर शिक्षकों व शोधकर्ताओं का संवादात्मक सम्मेलन।',NULL,NULL,'assets/images/gallery/academic-symposium.webp','Research & Events',NULL,21,'2026-12-16',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(23,'gallery','gallery-cultural-heritage-courtyard','Cultural Heritage & Regional Values Gathering','सांस्कृतिक धरोहर एवं क्षेत्रीय मूल्यों का संवाद मंच','Celebrating Indian cultural traditions and community unity across Uttar Pradesh heritage learning spaces.','उत्तर प्रदेश की समृद्ध सांस्कृतिक परंपराओं, लोक मूल्यों और सामुदायिक एकता का उत्सव।',NULL,NULL,'assets/images/gallery/heritage-courtyard.webp','Awards & Events',NULL,22,'2026-12-17',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-17 15:42:04','2026-12-17 15:42:04',NULL),(24,'gallery','arogya-yojana-daily-desi-nuskhe','Yuva Shakti Arogya Yojana — Daily Desi Nuskhe','युवा शक्ति आरोग्य योजना — दैनिक देसी नुस्खे','Preventive health and natural immunity awareness poster under Yuva Shakti Arogya Yojana (Golden Turmeric Milk guide).','युवा शक्ति आरोग्य योजना के अंतर्गत प्राकृतिक स्वास्थ्य एवं रोग प्रतिरोधक क्षमता (हल्दी वाला दूध) जागरूकता सामग्री।',NULL,NULL,'assets/images/gallery/arogya youjna .jpeg','Healthcare & Camps',NULL,1,'2026-12-23',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-23 14:05:23','2026-12-23 14:05:56',NULL),(25,'gallery','yserf-our-key-initiatives','Yuva Shakti Foundation — Our Key Initiatives','युवा शक्ति फाउंडेशन — हमारी प्रमुख पहलें','Comprehensive visual overview of Yuva Shakti Foundation key initiatives spanning education, research, healthcare, environment, and women empowerment.','शिक्षा, अनुसंधान, कौशल विकास, स्वास्थ्य, पर्यावरण संरक्षण और महिला सशक्तिकरण सहित युवा शक्ति की 10 प्रमुख पहलों का विवरण।',NULL,NULL,'assets/images/gallery/key initiative.jpeg','Social Welfare',NULL,1,'2026-12-23',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-23 14:05:23','2026-12-23 14:05:56',NULL);
/*!40000 ALTER TABLE `cms_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_enquiries`
--

DROP TABLE IF EXISTS `contact_enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_enquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'open',
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_enquiries`
--

LOCK TABLES `contact_enquiries` WRITE;
/*!40000 ALTER TABLE `contact_enquiries` DISABLE KEYS */;
INSERT INTO `contact_enquiries` VALUES (17,'Aakash Pandey','akp2756097@gmail.com','+916391929317','adm','testing','open','2026-12-16 13:42:49'),(37,'aakash','akp@12gamil.com','1234567890','research','kjgdw igfw eg vuygv wuyv wv w','open','2026-12-17 15:22:44');
/*!40000 ALTER TABLE `contact_enquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `content_revisions`
--

DROP TABLE IF EXISTS `content_revisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content_revisions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(60) NOT NULL,
  `entity_id` bigint(20) unsigned NOT NULL,
  `version_no` int(10) unsigned NOT NULL DEFAULT 1,
  `snapshot_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`snapshot_json`)),
  `workflow_status` varchar(30) NOT NULL DEFAULT 'draft',
  `changed_by` bigint(20) unsigned DEFAULT NULL,
  `change_note` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_rev_entity` (`entity_type`,`entity_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `content_revisions`
--

LOCK TABLES `content_revisions` WRITE;
/*!40000 ALTER TABLE `content_revisions` DISABLE KEYS */;
INSERT INTO `content_revisions` VALUES (1,'cms_post',8,1,'{\"module\":\"cms\",\"section\":\"news\",\"csrfToken\":\"b657da2c18dd375efef5a2928f60aae9a1f3f5d60fdd5690f51342ae51c9ed29\",\"op\":\"save_cms_post\",\"post_type\":\"news\",\"title_en\":\"MakerChecker Smoke News\",\"status\":\"published\"}','pending_review',7,'Created post','2026-12-12 21:44:00'),(2,'cms_post',9,1,'{\"module\":\"cms\",\"section\":\"news\",\"csrfToken\":\"d19d6b39d15289ef63024934f460eb7df2d4e4587e375073c99bf7f5123e86a5\",\"op\":\"save_cms_post\",\"post_type\":\"news\",\"title_en\":\"MakerChecker Smoke News\",\"status\":\"published\"}','pending_review',7,'Created post','2026-12-12 21:44:58'),(3,'cms_post',10,1,'{\"module\":\"cms\",\"section\":\"news\",\"csrfToken\":\"69a81292649e46729617e94e9996e3545617d8eff17d5a50284a948f61836ae1\",\"op\":\"save_cms_post\",\"post_type\":\"news\",\"title_en\":\"MakerChecker Smoke News\",\"status\":\"published\"}','pending_review',7,'Created post','2026-12-12 21:48:56'),(4,'cms_post',11,1,'{\"module\":\"cms\",\"section\":\"news\",\"csrfToken\":\"3079e01286228415acb242e914aea6c628cc28274ca1aa0726fdb794b585c6f3\",\"op\":\"save_cms_post\",\"post_type\":\"news\",\"title_en\":\"MakerChecker Smoke News\",\"status\":\"published\"}','pending_review',38,'Created post','2026-12-14 17:39:41');
/*!40000 ALTER TABLE `content_revisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `category_en` varchar(150) DEFAULT NULL,
  `category_hi` varchar(150) DEFAULT NULL,
  `code` varchar(50) NOT NULL,
  `title_en` varchar(190) NOT NULL,
  `title_hi` varchar(190) DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `description_hi` text DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `duration_hours` int(10) unsigned NOT NULL DEFAULT 120,
  `mode` varchar(50) DEFAULT NULL,
  `skill_level` enum('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Beginner',
  `eligibility` text DEFAULT NULL,
  `enrollment_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `fees` decimal(12,2) NOT NULL DEFAULT 0.00,
  `base_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `certificate_type` varchar(100) DEFAULT NULL,
  `certification_mode` enum('included','paid_optional','premium_only','not_applicable') NOT NULL DEFAULT 'paid_optional',
  `cert_exam_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cert_issuance_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `practical_assessment_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `package_discount_pct` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_free` tinyint(1) NOT NULL DEFAULT 0,
  `pricing_active` tinyint(1) NOT NULL DEFAULT 1,
  `pricing_notes` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `faculty_name` varchar(150) DEFAULT NULL,
  `syllabus_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`syllabus_json`)),
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `fk_courses_department` (`department_id`),
  CONSTRAINT `fk_courses_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-01','Basic Computer Certificate','बुनियादी कंप्यूटर प्रमाणपत्र पाठ्यक्रम',NULL,'कंप्यूटर संचालन, फ़ाइल प्रबंधन, इंटरनेट सुरक्षा और डिजिटल दस्तावेज़ीकरण का व्यावहारिक प्रशिक्षण।','8 Weeks',80,'Hybrid / Classroom','Beginner','10th / 12th Pass',100.00,1250.00,1250.00,'YSERF QR Certificate','paid_optional',250.00,150.00,0.00,10.00,0,1,'Foundational digital literacy & OS basics','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(2,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-02','Advanced Computer Applications','उन्नत कंप्यूटर अनुप्रयोग (एडीसीए)',NULL,'कार्यालय स्वचालन, डेटाबेस प्रबंधन, इंटरनेट उपकरण और व्यावसायिक अनुप्रयोगों का समग्र अभ्यास।','4 Months',160,'Hybrid / Classroom','Intermediate','10th / 12th Pass',150.00,2850.00,2850.00,'YSERF QR Certificate','paid_optional',350.00,150.00,250.00,10.00,0,1,'Multi-suite application labs & office automation','assets/images/courses/crs-1-02.webp','Rahul Kushwaha',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(3,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-03','CCC Preparation','सी.सी.सी. परीक्षा तैयारी पाठ्यक्रम',NULL,'डिजिटल साक्षरता, ई-गवर्नेंस सेवाओं, लिब्रेऑफ़िस/एमएस ऑफ़िस और डिजिटल वित्तीय उपकरणों की परीक्षा-उन्मुख तैयारी।','3 Months',110,'Hybrid / Classroom','Beginner','10th / 12th Pass',150.00,1650.00,1650.00,'YSERF QR Certificate','paid_optional',300.00,150.00,100.00,8.00,0,1,'CCC mock tests, LibreOffice & e-Governance modules','assets/images/courses/crs-1-03.webp','Rahul Kushwaha',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(4,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-04','MS Office (Word, Excel, PowerPoint)','एमएस ऑफ़िस (वर्ड, एक्सेल, पॉवरपॉइंट)',NULL,'दस्तावेज़ निर्माण, स्प्रेडशीट गणना, चार्टिंग और प्रभावी प्रस्तुति डिज़ाइन का व्यावहारिक प्रशिक्षण।','2 Months',90,'Hybrid / Classroom','Beginner','10th / 12th Pass',100.00,1450.00,1450.00,'YSERF QR Certificate','paid_optional',250.00,150.00,100.00,8.00,0,1,'Word formatting, Excel formulas & presentation decks','assets/images/courses/crs-1-04.webp','Rahul Kushwaha',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(5,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-05','Advanced Excel & Data Analytics','उन्नत एक्सेल एवं डेटा विश्लेषण',NULL,'पिवट टेबल, डैशबोर्ड निर्माण, उन्नत फ़ॉर्मूला और डेटा रिपोर्टिंग तकनीकों का गहन प्रशिक्षण।','4 Months',180,'Hybrid / Classroom','Advanced','10th / 12th Pass',200.00,3650.00,3650.00,'YSERF QR Certificate','paid_optional',400.00,200.00,350.00,12.00,0,1,'Power Query, Pivot dashboards, VBA & statistical functions','assets/images/courses/crs-1-05.webp','Rahul Kushwaha',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(6,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-06','Tally Prime with GST','टैली प्राइम एवं जीएसटी लेखांकन',NULL,'कंप्यूटरीकृत बहीखाता, वाउचर प्रविष्टि, इनवॉइसिंग, इन्वेंट्री और जीएसटी रिटर्न दाखिल करने का प्रशिक्षण।','3 Months',140,'Hybrid / Classroom','Intermediate','10th / 12th Pass',200.00,3150.00,3150.00,'YSERF QR Certificate','paid_optional',350.00,200.00,300.00,10.00,0,1,'Voucher accounting, GST returns & TDS compliance labs','assets/images/courses/crs-1-06.webp','Rahul Kushwaha',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(7,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-07','Computer Typing (Hindi & English)','कंप्यूटर टाइपिंग (हिन्दी एवं अंग्रेज़ी)',NULL,'मंगल/इनस्क्रिप्ट और कृतिदेव हिन्दी तथा अंग्रेज़ी टच टाइपिंग गति व शुद्धता विकास प्रशिक्षण।','6 Weeks',60,'Hybrid / Classroom','Beginner','10th / 12th Pass',100.00,950.00,950.00,'YSERF QR Certificate','paid_optional',200.00,150.00,150.00,10.00,0,1,'Mangal & Kruti Dev Hindi + English speed drill','assets/images/courses/crs-1-07.webp','Rahul Kushwaha',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(8,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-08','Desktop Publishing (DTP)','डेस्कटॉप पब्लिशिंग (डीटीपी)',NULL,'पुस्तक, पत्रिका, ब्रोशर, बहुभाषी टाइपसेटिंग और प्रिंट-रेडी लेआउट तैयार करने का व्यावसायिक कौशल।','3 Months',130,'Hybrid / Classroom','Intermediate','10th / 12th Pass',150.00,2350.00,2350.00,'YSERF QR Certificate','paid_optional',300.00,150.00,250.00,10.00,0,1,'Print layout, PageMaker/InDesign & Corel typesetting','assets/images/courses/crs-1-08.webp','Rahul Kushwaha',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(9,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-01','Python Programming','पायथन प्रोग्रामिंग',NULL,'तर्क निर्माण, डेटा संरचनाएँ, फ़ाइल हैंडलिंग, ऑटोमेशन और प्रोजेक्ट विकास के साथ पायथन प्रशिक्षण।','4 Months',180,'Hybrid / Classroom','Intermediate','12th / Graduate / Tech Learners',200.00,3900.00,3900.00,'YSERF QR Certificate','paid_optional',450.00,200.00,350.00,12.00,0,1,'Core Python, OOP, file handling & capstone scripting','assets/images/courses/crs-2-01.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(10,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-02','C & C++ Programming','सी एवं सी++ प्रोग्रामिंग',NULL,'प्रोग्रामिंग की नींव, पॉइंटर्स, मेमोरी प्रबंधन और ऑब्जेक्ट-ओरिएंटेड सॉफ़्टवेयर डिज़ाइन का अभ्यास।','3 Months',130,'Hybrid / Classroom','Beginner','12th / Graduate / Tech Learners',150.00,2750.00,2750.00,'YSERF QR Certificate','paid_optional',350.00,200.00,250.00,10.00,0,1,'Memory pointers, data structures & OOP fundamentals','assets/images/courses/crs-2-02.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(11,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-03','Java Programming','जावा प्रोग्रामिंग',NULL,'कोर जावा, ऑब्जेक्ट-ओरिएंटेड आर्किटेक्चर, एक्सेप्शन हैंडलिंग और डेटाबेस कनेक्टिविटी आधारित प्रोजेक्ट्स।','5 Months',210,'Hybrid / Classroom','Intermediate','12th / Graduate / Tech Learners',200.00,4500.00,4500.00,'YSERF QR Certificate','paid_optional',450.00,200.00,400.00,12.00,0,1,'Core Java, Collections, JDBC & enterprise patterns','assets/images/courses/crs-2-03.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(12,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-04','Web Development (HTML, CSS, JavaScript)','वेब विकास (HTML, CSS, JavaScript)',NULL,'रिस्पॉन्सिव वेबसाइट निर्माण, आधुनिक लेआउट, इंटरैक्टिव जावास्क्रिप्ट और फ्रंटएंड विकास कौशल।','4 Months',160,'Hybrid / Classroom','Beginner','12th / Graduate / Tech Learners',150.00,3350.00,3350.00,'YSERF QR Certificate','paid_optional',350.00,200.00,300.00,10.00,0,1,'Semantic HTML5, responsive CSS3 & interactive ES6+','assets/images/courses/crs-2-04.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(13,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-05','Full Stack Development','फुल स्टैक वेब डेवलपमेंट',NULL,'फ्रंटएंड यूज़र इंटरफ़ेस से लेकर बैकएंड एपीआई, डेटाबेस और लाइव परिनियोजन तक संपूर्ण प्रशिक्षण।','8 Months',340,'Hybrid / Classroom','Advanced','12th / Graduate / Tech Learners',250.00,7200.00,7200.00,'YSERF QR Certificate','included',0.00,0.00,0.00,0.00,0,1,'End-to-end frontend, PHP/Node APIs, SQL & deployment (Cert Included)','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(14,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-06','Artificial Intelligence (AI)','कृत्रिम बुद्धिमत्ता (AI)',NULL,'एआई सिद्धांतों, समस्या-समाधान मॉडल, बुद्धिमान अनुप्रयोगों और नैतिक डिजिटल प्रणालियों का प्रशिक्षण।','6 Months',280,'Hybrid / Classroom','Advanced','12th / Graduate / Tech Learners',250.00,6600.00,6600.00,'YSERF QR Certificate','paid_optional',600.00,250.00,550.00,15.00,0,1,'Applied AI search, NLP workflows & ethics evaluation','assets/images/courses/crs-2-06.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(15,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-07','Machine Learning','मशीन लर्निंग (ML)',NULL,'सुपरवाइज़्ड व अनसुपरवाइज़्ड एल्गोरिदम, मॉडल मूल्यांकन और वास्तविक डेटासेट पर पूर्वानुमान विश्लेषण।','6 Months',240,'Hybrid / Classroom','Advanced','12th / Graduate / Tech Learners',250.00,5850.00,5850.00,'YSERF QR Certificate','paid_optional',550.00,250.00,500.00,15.00,0,1,'Supervised/unsupervised models, scikit-learn & evaluation','assets/images/courses/crs-2-07.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(16,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-08','Data Science','डेटा साइंस एवं एनालिटिक्स',NULL,'डेटा सफ़ाई, सांख्यिकीय अन्वेषण, विज़ुअलाइज़ेशन और निर्णय-सहायक डेटा मॉडलिंग का प्रशिक्षण।','6 Months',260,'Hybrid / Classroom','Advanced','12th / Graduate / Tech Learners',250.00,6200.00,6200.00,'YSERF QR Certificate','paid_optional',550.00,250.00,500.00,15.00,0,1,'Pandas, visualization, predictive modelling & case studies','assets/images/courses/crs-2-08.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(17,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-09','Cyber Security','साइबर सुरक्षा (Cyber Security)',NULL,'नेटवर्क सुरक्षा, जोखिम आकलन, सुरक्षित प्रमाणीकरण और डिजिटल प्रणाली संरक्षण का व्यावहारिक ज्ञान।','5 Months',220,'Hybrid / Classroom','Advanced','12th / Graduate / Tech Learners',250.00,5400.00,5400.00,'YSERF QR Certificate','paid_optional',500.00,250.00,450.00,12.00,0,1,'Network defense, OWASP auditing & cyber hygiene labs','assets/images/courses/crs-2-09.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(18,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-01','Graphic Designing','ग्राफ़िक डिज़ाइनिंग',NULL,'विज़ुअल पहचान, लोगो, पोस्टर, टाइपोग्राफी और डिजिटल प्रकाशन डिज़ाइन के व्यावहारिक प्रोजेक्ट्स।','4 Months',150,'Hybrid / Classroom','Intermediate','10th Pass & Creative Learners',150.00,3450.00,3450.00,'YSERF QR Certificate','paid_optional',350.00,150.00,300.00,10.00,0,1,'Brand identity, typography, vector & raster portfolio','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(19,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-02','Adobe Photoshop','एडोब फ़ोटोशॉप (Adobe Photoshop)',NULL,'फोटो रीटचिंग, रंग सुधार, लेयर कंपोज़िटिंग और प्रचार ग्राफ़िक्स निर्माण का गहन अभ्यास।','2 Months',95,'Hybrid / Classroom','Beginner','10th Pass & Creative Learners',150.00,2250.00,2250.00,'YSERF QR Certificate','paid_optional',300.00,150.00,200.00,10.00,0,1,'Retouching, masking, compositing & print-ready assets','assets/images/courses/crs-3-02.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(20,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-03','CorelDRAW','कोरलड्रॉ (CorelDRAW)',NULL,'वेक्टर इलस्ट्रेशन, प्रिंट मीडिया लेआउट, साइनेज, ब्रोशर और पैकेजिंग डिज़ाइन प्रशिक्षण।','2 Months',85,'Hybrid / Classroom','Beginner','10th Pass & Creative Learners',100.00,1950.00,1950.00,'YSERF QR Certificate','paid_optional',250.00,150.00,200.00,10.00,0,1,'Vector packaging, bilingual posters & signage design','assets/images/courses/crs-3-03.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(21,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-04','Video Editing','वीडियो संपादन (Video Editing)',NULL,'शैक्षणिक एवं मीडिया वीडियो के लिए टाइमलाइन एडिटिंग, ऑडियो सिंक, मोशन टाइटल और निर्यात कौशल।','3 Months',135,'Hybrid / Classroom','Intermediate','10th Pass & Creative Learners',150.00,3150.00,3150.00,'YSERF QR Certificate','paid_optional',350.00,150.00,300.00,10.00,0,1,'Timeline editing, audio sync, color grading & reels','assets/images/courses/crs-3-04.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(22,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-05','Digital Marketing','डिजिटल मार्केटिंग',NULL,'सर्च इंजन ऑप्टिमाइज़ेशन (SEO), डिजिटल अभियान, सामग्री रणनीति और विश्लेषण उपकरणों का प्रशिक्षण।','4 Months',165,'Hybrid / Classroom','Intermediate','10th Pass & Creative Learners',200.00,3850.00,3850.00,'YSERF QR Certificate','paid_optional',400.00,200.00,300.00,12.00,0,1,'SEO, analytics, content strategy & campaign budgeting','assets/images/courses/crs-3-05.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(23,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-06','Social Media Management','सोशल मीडिया प्रबंधन',NULL,'संस्थागत संचार, सामग्री कैलेंडर, समुदाय जुड़ाव और डिजिटल पहुँच बढ़ाने की रणनीतियाँ।','2 Months',80,'Hybrid / Classroom','Beginner','10th Pass & Creative Learners',100.00,1850.00,1850.00,'YSERF QR Certificate','paid_optional',250.00,150.00,150.00,10.00,0,1,'Community calendars, creator tools & engagement metrics','assets/images/courses/crs-3-06.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(24,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-07','Canva Designing','कैनवा डिज़ाइनिंग',NULL,'तेज़ एवं आकर्षक पोस्टर, प्रस्तुतियाँ, इन्फ़ोग्राफ़िक्स और डिजिटल संचार सामग्री तैयार करने का कौशल।','6 Weeks',55,'Hybrid / Classroom','Beginner','10th Pass & Creative Learners',100.00,1350.00,1350.00,'YSERF QR Certificate','paid_optional',200.00,150.00,100.00,10.00,0,1,'Templates, social graphics, NGO flyers & deck design','assets/images/courses/crs-3-07.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(25,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-08','AI Tools & Prompt Engineering','एआई टूल्स एवं प्रॉम्प्ट इंजीनियरिंग',NULL,'शिक्षा, शोध और कार्यालय उत्पादकता बढ़ाने के लिए प्रभावी एआई प्रॉम्प्टिंग और कार्यप्रवाह स्वचालन।','3 Months',125,'Hybrid / Classroom','Advanced','10th Pass & Creative Learners',200.00,4350.00,4350.00,'YSERF QR Certificate','paid_optional',450.00,200.00,350.00,12.00,0,1,'Structured prompting, workflow automation & AI review','assets/images/courses/crs-3-08.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(26,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-09','Website Designing','वेबसाइट डिज़ाइनिंग',NULL,'यूज़र एक्सपीरियंस (UX), वायरफ़्रेमिंग, आधुनिक वेब इंटरफ़ेस और मोबाइल-अनुकूल पेज डिज़ाइन।','4 Months',170,'Hybrid / Classroom','Advanced','10th Pass & Creative Learners',200.00,4100.00,4100.00,'YSERF QR Certificate','paid_optional',400.00,200.00,350.00,12.00,0,1,'UI wireframing, Bootstrap systems & responsive layouts','assets/images/courses/crs-3-09.webp','Neha Chaturvedi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(27,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-01','English Speaking Certificate','अंग्रेज़ी संभाषण प्रमाणपत्र पाठ्यक्रम',NULL,'दैनिक व शैक्षणिक संवाद, व्याकरण, शब्दावली और आत्मविश्वासपूर्ण उच्चारण विकास कार्यक्रम।','3 Months',110,'Hybrid / Classroom','Beginner','12th / Graduate / Aspiring Educators',100.00,1750.00,1750.00,'YSERF QR Certificate','paid_optional',250.00,150.00,150.00,10.00,0,1,'Grammar fluency, phonetics & public speaking practice','assets/images/courses/crs-4-01.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(28,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-02','Spoken English','स्पोकन इंग्लिश प्रशिक्षण',NULL,'साक्षात्कार, कक्षा शिक्षण और कार्यस्थल संवाद के लिए धाराप्रवाह अंग्रेज़ी बोलने का अभ्यास।','2 Months',80,'Hybrid / Classroom','Beginner','12th / Graduate / Aspiring Educators',100.00,1450.00,1450.00,'YSERF QR Certificate','paid_optional',200.00,150.00,100.00,10.00,0,1,'Everyday spoken conversation & workplace communication','assets/images/courses/crs-4-02.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(29,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-03','Basic Mathematics','बुनियादी गणित (Basic Mathematics)',NULL,'अंकगणित, तार्किक गणना, प्रतिशत, अनुपात और प्रतियोगी तथा शैक्षणिक आधार सुदृढ़ करने वाला पाठ्यक्रम।','3 Months',105,'Hybrid / Classroom','Beginner','12th / Graduate / Aspiring Educators',100.00,1550.00,1550.00,'YSERF QR Certificate','paid_optional',250.00,150.00,0.00,8.00,0,1,'Quantitative aptitude, Vedic/mental calculation & geometry','assets/images/courses/crs-4-03.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(30,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-04','Primary Education Foundation','प्राथमिक शिक्षा आधार पाठ्यक्रम',NULL,'बुनियादी साक्षरता, संख्यात्मक कौशल, बाल-केंद्रित शिक्षण विधियाँ और विद्यालयी शिक्षा सुदृढ़ीकरण।','4 Months',140,'Hybrid / Classroom','Intermediate','12th / Graduate / Aspiring Educators',150.00,2450.00,2450.00,'YSERF QR Certificate','paid_optional',300.00,150.00,200.00,10.00,0,1,'Foundational Literacy & Numeracy (FLN) & NEP alignment','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(31,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-05','Child Development & Learning','बाल विकास एवं शिक्षण अधिगम',NULL,'प्रारंभिक बाल्यावस्था मनोविज्ञान, सीखने के चरण और समावेशी कक्षा वातावरण निर्माण का अध्ययन।','4 Months',150,'Hybrid / Classroom','Intermediate','12th / Graduate / Aspiring Educators',150.00,2650.00,2650.00,'YSERF QR Certificate','paid_optional',350.00,150.00,200.00,10.00,0,1,'Early childhood psychology, pedagogy & inclusive care','assets/images/courses/crs-4-05.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(32,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-06','Teaching Skills Development','शिक्षण कौशल विकास कार्यक्रम',NULL,'पाठ योजना निर्माण, प्रभावी कक्षा प्रस्तुति, मूल्यांकन तकनीक और विद्यार्थी सहभागिता कौशल।','5 Months',175,'Hybrid / Classroom','Advanced','12th / Graduate / Aspiring Educators',150.00,3150.00,3150.00,'YSERF QR Certificate','paid_optional',400.00,200.00,250.00,12.00,0,1,'Micro-teaching, lesson plans & formative evaluation','assets/images/courses/crs-4-06.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(33,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-07','Classroom Management','कक्षा प्रबंधन प्रशिक्षण',NULL,'सकारात्मक अनुशासन, समय प्रबंधन, गतिविधि-आधारित शिक्षण और सहभागी कक्षा संचालन रणनीतियाँ।','3 Months',120,'Hybrid / Classroom','Intermediate','12th / Graduate / Aspiring Educators',150.00,2200.00,2200.00,'YSERF QR Certificate','paid_optional',300.00,150.00,150.00,10.00,0,1,'Student engagement, discipline & multi-grade handling','assets/images/courses/crs-4-07.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(34,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-08','Educational Technology','शैक्षणिक प्रौद्योगिकी (EdTech)',NULL,'स्मार्ट कक्षा उपकरण, डिजिटल सामग्री निर्माण, ऑनलाइन मूल्यांकन और मिश्रित शिक्षण विधियाँ।','4 Months',160,'Hybrid / Classroom','Advanced','12th / Graduate / Aspiring Educators',200.00,3350.00,3350.00,'YSERF QR Certificate','paid_optional',400.00,200.00,300.00,12.00,0,1,'Smart classrooms, LMS management & digital assessments','assets/images/courses/crs-4-08.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(35,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-09','Basic Science & General Knowledge','सामान्य विज्ञान एवं सामान्य ज्ञान',NULL,'दैनिक विज्ञान, भारतीय संविधान, भूगोल, समसामयिकी और तार्किक समझ का आधारभूत पाठ्यक्रम।','2 Months',75,'Hybrid / Classroom','Beginner','12th / Graduate / Aspiring Educators',100.00,1350.00,1350.00,'YSERF QR Certificate','paid_optional',200.00,150.00,0.00,8.00,0,1,'Everyday science concepts & competitive awareness','assets/images/courses/crs-4-09.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(36,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-01','Tailoring & Fashion Designing','सिलाई एवं फ़ैशन डिज़ाइनिंग',NULL,'माप लेना, ड्राफ़्टिंग, कटिंग, आधुनिक परिधान सिलाई और स्वरोज़गार हेतु बुटीक संचालन प्रशिक्षण।','4 Months',160,'Hybrid / Classroom','Beginner','8th / 10th / 12th & Youth/Women',100.00,1650.00,1650.00,'YSERF QR Certificate','paid_optional',250.00,150.00,200.00,10.00,0,1,'Pattern drafting, garment cutting & finishing workshop','assets/images/courses/crs-5-01.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(37,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-02','Beautician Training','ब्यूटीशियन एवं वेलनेस प्रशिक्षण',NULL,'त्वचा एवं केश देखभाल, स्वच्छता मानक, मेकअप तकनीक और स्थानीय उद्यम स्थापना मार्गदर्शन।','3 Months',130,'Hybrid / Classroom','Beginner','8th / 10th / 12th & Youth/Women',100.00,1950.00,1950.00,'YSERF QR Certificate','paid_optional',250.00,150.00,250.00,10.00,0,1,'Skincare hygiene, salon management & kit practicals','assets/images/courses/crs-5-02.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(38,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-03','Entrepreneurship Development','उद्यमिता विकास कार्यक्रम',NULL,'व्यवसाय योजना निर्माण, लागत गणना, बाज़ार पहचान और सूक्ष्म उद्यम प्रबंधन कौशल।','3 Months',115,'Hybrid / Classroom','Intermediate','8th / 10th / 12th & Youth/Women',150.00,2450.00,2450.00,'YSERF QR Certificate','paid_optional',300.00,150.00,200.00,12.00,0,1,'MSME planning, micro-credit & unit economics pitching','assets/images/courses/crs-5-03.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(39,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-04','Mobile Repairing','मोबाइल रिपेयरिंग प्रशिक्षण',NULL,'स्मार्टफ़ोन हार्डवेयर जांच, टूल संचालन, फ़ॉल्ट निवारण और सॉफ़्टवेयर रखरखाव कौशल।','4 Months',175,'Hybrid / Classroom','Intermediate','8th / 10th / 12th & Youth/Women',150.00,2950.00,2950.00,'YSERF QR Certificate','paid_optional',350.00,150.00,350.00,12.00,0,1,'Hardware diagnostics, SMD soldering & firmware flashing','assets/images/courses/crs-5-04.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(40,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-05','Electrical Training','इलेक्ट्रिकल प्रशिक्षण',NULL,'घरेलू वायरिंग, सुरक्षा उपकरण, लोड गणना, मोटर रखरखाव और विद्युत दोष निवारण।','5 Months',200,'Hybrid / Classroom','Intermediate','8th / 10th / 12th & Youth/Women',150.00,3250.00,3250.00,'YSERF QR Certificate','paid_optional',350.00,150.00,350.00,12.00,0,1,'Domestic wiring, safety earthing & motor servicing','assets/images/courses/crs-5-05.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(41,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-06','Plumbing Skills','प्लंबिंग कौशल प्रशिक्षण',NULL,'पाइप फिटिंग, जल आपूर्ति प्रणाली, स्वच्छता फिटिंग और जल संरक्षण आधारित मरम्मत कार्य।','3 Months',125,'Hybrid / Classroom','Beginner','8th / 10th / 12th & Youth/Women',100.00,1750.00,1750.00,'YSERF QR Certificate','paid_optional',250.00,150.00,200.00,10.00,0,1,'Pipe fitting, sanitary installation & water conservation','assets/images/courses/crs-5-06.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(42,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-07','Food Processing','खाद्य प्रसंस्करण प्रशिक्षण',NULL,'सुरक्षित खाद्य संरक्षण, पैकेजिंग मानक, स्वच्छता नियम और ग्रामीण मूल्य संवर्धित उत्पाद निर्माण।','2 Months',95,'Hybrid / Classroom','Beginner','8th / 10th / 12th & Youth/Women',100.00,1450.00,1450.00,'YSERF QR Certificate','paid_optional',200.00,150.00,200.00,10.00,0,1,'Preservation, FSSAI hygiene standards & rural packaging','assets/images/courses/crs-5-07.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(43,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-08','Handicraft Training','हस्तशिल्प एवं पारंपरिक कला प्रशिक्षण',NULL,'स्थानीय शिल्प उत्पादन, उत्पाद परिष्करण, गुणवत्ता मानक और स्व-सहायता समूह विपणन कौशल।','2 Months',90,'Hybrid / Classroom','Beginner','8th / 10th / 12th & Youth/Women',0.00,1150.00,1150.00,'YSERF QR Certificate','paid_optional',150.00,100.00,150.00,10.00,0,1,'Artisan design, natural crafts & cooperative marketing','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(44,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-09','Self Employment Training','स्वरोज़गार एवं आजीविका प्रशिक्षण',NULL,'स्थानीय संसाधनों पर आधारित आजीविका मॉडल, वित्तीय अनुशासन और लघु व्यवसाय संचालन मार्गदर्शन।','6 Weeks',65,'Hybrid / Classroom','Beginner','8th / 10th / 12th & Youth/Women',0.00,850.00,850.00,'YSERF QR Certificate','included',0.00,0.00,0.00,0.00,0,1,'Subsidized youth livelihood orientation (Cert Included)','assets/images/courses/crs-5-09.webp','Sunita Prajapati',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(45,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-01','Research Methodology','अनुसंधान पद्धति (Research Methodology)',NULL,'शोध प्रश्न निर्धारण, परिकल्पना निर्माण, शोध डिज़ाइन और वैज्ञानिक विश्लेषण पद्धतियों का प्रशिक्षण।','4 Months',160,'Hybrid / Classroom','Intermediate','UG / PG / PhD Scholars & Faculty',200.00,3400.00,3400.00,'YSERF QR Certificate','paid_optional',400.00,200.00,250.00,12.00,0,1,'Research design, sampling & hypothesis validation','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(46,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-02','Academic Writing','शैक्षणिक लेखन (Academic Writing)',NULL,'स्पष्ट, तार्किक एवं प्रामाणिक शोध लेख, रिपोर्ट, निबंध और संपादकीय प्रारूपण कौशल।','2 Months',85,'Hybrid / Classroom','Beginner','UG / PG / PhD Scholars & Faculty',150.00,2150.00,2150.00,'YSERF QR Certificate','paid_optional',300.00,150.00,100.00,10.00,0,1,'Academic style, clarity & scholarly argumentation','assets/images/courses/crs-6-02.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(47,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-03','Research Paper Writing','शोध पत्र लेखन एवं प्रकाशन',NULL,'पीयर-रिव्यू जर्नल मानकों के अनुरूप पांडुलिपि तैयारी, सार लेखन और प्रकाशन प्रक्रिया।','3 Months',120,'Hybrid / Classroom','Intermediate','UG / PG / PhD Scholars & Faculty',150.00,2850.00,2850.00,'YSERF QR Certificate','paid_optional',350.00,200.00,200.00,10.00,0,1,'IMRaD drafting, peer review readiness & submission','assets/images/courses/crs-6-03.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(48,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-04','Literature Review','साहित्य समीक्षा (Literature Review)',NULL,'शोध अंतराल की पहचान, शैक्षणिक डेटाबेस खोज और व्यवस्थित साहित्य संश्लेषण तकनीक।','6 Weeks',70,'Hybrid / Classroom','Beginner','UG / PG / PhD Scholars & Faculty',100.00,1850.00,1850.00,'YSERF QR Certificate','paid_optional',250.00,150.00,100.00,10.00,0,1,'Systematic synthesis, PRISMA flow & gap mapping','assets/images/courses/crs-6-04.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(49,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-05','Statistical Analysis (SPSS)','सांख्यिकीय विश्लेषण (SPSS)',NULL,'SPSS के माध्यम से डेटा प्रविष्टि, परिकल्पना परीक्षण, सहसंबंध, प्रतिगमन और परिणाम व्याख्या।','4 Months',175,'Hybrid / Classroom','Advanced','UG / PG / PhD Scholars & Faculty',200.00,4450.00,4450.00,'YSERF QR Certificate','paid_optional',500.00,200.00,400.00,15.00,0,1,'ANOVA, regression, reliability & multivariate SPSS labs','assets/images/courses/crs-6-05.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(50,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-06','Python for Research','अनुसंधान के लिए पायथन',NULL,'वैज्ञानिक डेटा विश्लेषण, विज़ुअलाइज़ेशन, सर्वे डेटा प्रोसेसिंग और शोध स्वचालन के लिए पायथन।','4 Months',190,'Hybrid / Classroom','Advanced','UG / PG / PhD Scholars & Faculty',200.00,4750.00,4750.00,'YSERF QR Certificate','paid_optional',500.00,200.00,450.00,15.00,0,1,'Reproducible notebooks, SciPy, visualization & stats','assets/images/courses/crs-6-06.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(51,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-07','Data Collection & Analysis','डेटा संग्रह एवं क्षेत्र विश्लेषण',NULL,'प्रश्नावली निर्माण, क्षेत्र सर्वेक्षण पद्धति, सैंपलिंग तकनीक और विश्वसनीय डेटा संकलन।','3 Months',130,'Hybrid / Classroom','Intermediate','UG / PG / PhD Scholars & Faculty',150.00,3150.00,3150.00,'YSERF QR Certificate','paid_optional',350.00,200.00,250.00,10.00,0,1,'Survey instruments, field sampling & data cleaning','assets/images/courses/crs-6-07.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(52,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-08','Reference Management (Mendeley, Zotero)','संदर्भ प्रबंधन (Mendeley, Zotero)',NULL,'APA/MLA/IEEE उद्धरण शैलियों, ग्रंथसूची निर्माण और डिजिटल संदर्भ लाइब्रेरी प्रबंधन का अभ्यास।','6 Weeks',55,'Hybrid / Classroom','Beginner','UG / PG / PhD Scholars & Faculty',100.00,1650.00,1650.00,'YSERF QR Certificate','included',0.00,0.00,0.00,0.00,0,1,'APA/IEEE citations with Mendeley & Zotero (Cert Included)','assets/images/courses/crs-6-08.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(53,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-09','Intellectual Property Rights (IPR)','बौद्धिक संपदा अधिकार (IPR)',NULL,'पेटेंट, कॉपीराइट, ट्रेडमार्क, नवाचार संरक्षण और शैक्षणिक तकनीकी हस्तांतरण का ज्ञान।','3 Months',125,'Hybrid / Classroom','Advanced','UG / PG / PhD Scholars & Faculty',200.00,3950.00,3950.00,'YSERF QR Certificate','paid_optional',450.00,200.00,200.00,12.00,0,1,'Patents, copyrights, trademarks & technology transfer','assets/images/courses/crs-6-09.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(54,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-10','Research Ethics & Publication Ethics','अनुसंधान एवं प्रकाशन नैतिकता',NULL,'साहित्यिक चोरी रोकथाम, डेटा अखंडता, सह-लेखन मानदंड और नैतिक समीक्षा दिशानिर्देश।','2 Months',90,'Hybrid / Classroom','Intermediate','UG / PG / PhD Scholars & Faculty',100.00,2450.00,2450.00,'YSERF QR Certificate','paid_optional',300.00,150.00,0.00,10.00,0,1,'Plagiarism governance, COPE guidelines & IRB ethics','assets/images/courses/crs-6-10.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(55,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-01','Women Empowerment Training','महिला सशक्तिकरण प्रशिक्षण',NULL,'नेतृत्व क्षमता, विधिक जागरूकता, आत्मनिर्भर कौशल और सामुदायिक सहभागिता सशक्तिकरण।','2 Months',80,'Hybrid / Classroom','Beginner','Open to Students, SHGs & Volunteers',0.00,950.00,950.00,'YSERF QR Certificate','paid_optional',200.00,100.00,0.00,10.00,0,1,'Gender equity, livelihood collectives & legal awareness','assets/images/courses/crs-7-01.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(56,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-02','Child Rights Awareness','बाल अधिकार एवं संरक्षण जागरूकता',NULL,'बाल शिक्षा अधिकार, पोषण, सुरक्षा कानून और समुदाय-आधारित बाल कल्याण संवेदनशीलता।','6 Weeks',50,'Hybrid / Classroom','Beginner','Open to Students, SHGs & Volunteers',0.00,0.00,0.00,'YSERF QR Certificate','paid_optional',150.00,100.00,0.00,0.00,1,1,'Tuition FREE community access; optional QR certificate assessment','assets/images/courses/crs-7-02.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(57,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-03','Rural Development Training','ग्रामीण विकास प्रशिक्षण',NULL,'ग्रामीण आजीविका योजनाएँ, पंचायत समन्वय, संसाधन मानचित्रण और सतत ग्राम विकास मॉडल।','3 Months',115,'Hybrid / Classroom','Intermediate','Open to Students, SHGs & Volunteers',100.00,1650.00,1650.00,'YSERF QR Certificate','paid_optional',250.00,150.00,150.00,10.00,0,1,'Panchayati Raj planning, participatory rural appraisal','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(58,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-04','Health & Hygiene Awareness','स्वास्थ्य एवं स्वच्छता जागरूकता',NULL,'निवारक स्वास्थ्य देखभाल, मातृ-शिशु स्वच्छता, पोषण और सामुदायिक स्वास्थ्य शिविर समन्वय।','4 Weeks',45,'Hybrid / Classroom','Beginner','Open to Students, SHGs & Volunteers',0.00,0.00,0.00,'YSERF QR Certificate','included',0.00,0.00,0.00,0.00,1,1,'100% Free Public Welfare Course & QR Completion Certificate','assets/images/courses/crs-7-04.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(59,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-05','Environmental Awareness','पर्यावरण संरक्षण एवं जागरूकता',NULL,'वृक्षारोपण, जल संरक्षण, प्लास्टिक-मुक्त पहल और जलवायु-संवेदनशील सामुदायिक आचरण।','6 Weeks',55,'Hybrid / Classroom','Beginner','Open to Students, SHGs & Volunteers',0.00,0.00,0.00,'YSERF QR Certificate','paid_optional',150.00,100.00,0.00,0.00,1,1,'Tuition FREE green citizenship; optional QR credential','assets/images/courses/crs-7-05.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(60,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-06','Disaster Management Awareness','आपदा प्रबंधन एवं सुरक्षा जागरूकता',NULL,'प्राथमिक उपचार, बाढ़/अग्नि सुरक्षा तैयारी, आपातकालीन प्रतिक्रिया और सामुदायिक सहनशीलता।','2 Months',90,'Hybrid / Classroom','Intermediate','Open to Students, SHGs & Volunteers',100.00,1450.00,1450.00,'YSERF QR Certificate','paid_optional',250.00,150.00,150.00,10.00,0,1,'Community first-response & disaster preparedness drills','assets/images/courses/crs-7-06.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(61,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-07','Financial Literacy','वित्तीय साक्षरता प्रशिक्षण',NULL,'बचत, बैंकिंग सेवाएँ, डिजिटल भुगतान सुरक्षा, बजट निर्माण और सरकारी कल्याण योजनाओं का लाभ।','6 Weeks',60,'Hybrid / Classroom','Beginner','Open to Students, SHGs & Volunteers',0.00,750.00,750.00,'YSERF QR Certificate','included',0.00,0.00,0.00,0.00,0,1,'Household budgeting, UPI safety & banking (Cert Included)','assets/images/courses/crs-7-07.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(62,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-08','Self Help Group (SHG) Training','स्व-सहायता समूह (SHG) प्रशिक्षण',NULL,'समूह गठन, बहीखाता लेखन, सूक्ष्म ऋण प्रबंधन और सामूहिक ग्रामीण उद्यम संचालन।','2 Months',85,'Hybrid / Classroom','Intermediate','Open to Students, SHGs & Volunteers',0.00,1150.00,1150.00,'YSERF QR Certificate','paid_optional',200.00,100.00,100.00,10.00,0,1,'SHG bookkeeping, micro-savings & federation linkage','assets/images/courses/crs-7-08.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(63,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-09','NGO Management & Leadership','एनजीओ प्रबंधन एवं नेतृत्व',NULL,'परियोजना प्रस्ताव लेखन, अनुपालन (12AB/80G/CSR), प्रभाव मूल्यांकन और पारदर्शी प्रशासन।','4 Months',150,'Hybrid / Classroom','Advanced','Open to Students, SHGs & Volunteers',150.00,2650.00,2650.00,'YSERF QR Certificate','paid_optional',350.00,150.00,200.00,12.00,0,1,'Trust compliance, grant writing, 12A/80G & CSR reporting','assets/images/courses/crs-7-09.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(64,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-10','Social Entrepreneurship','सामाजिक उद्यमिता प्रशिक्षण',NULL,'सामाजिक समस्याओं के टिकाऊ आर्थिक समाधान, सामुदायिक नवाचार और प्रभाव-आधारित मॉडल निर्माण।','3 Months',130,'Hybrid / Classroom','Advanced','Open to Students, SHGs & Volunteers',150.00,2250.00,2250.00,'YSERF QR Certificate','paid_optional',300.00,150.00,200.00,12.00,0,1,'Social business models, impact metrics & sustainability','assets/images/courses/crs-7-10.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(65,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-01','Office Administration','कार्यालय प्रशासन (Office Administration)',NULL,'दस्तावेज़ प्रबंधन, पत्र व्यवहार, बैठक समन्वय, अभिलेख संरक्षण और पेशेवर कार्यालय संचालन।','3 Months',115,'Hybrid / Classroom','Beginner','12th / Graduate / Job Seekers',100.00,1850.00,1850.00,'YSERF QR Certificate','paid_optional',250.00,150.00,150.00,10.00,0,1,'Record-keeping, scheduling & institutional correspondence','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(66,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-02','Computerized Accounting','कंप्यूटरीकृत लेखांकन',NULL,'डिजिटल बहीखाता, खाता-बही, कर अनुपालन, बैंक समाधान और वित्तीय विवरण तैयारी।','4 Months',165,'Hybrid / Classroom','Intermediate','12th / Graduate / Job Seekers',200.00,3250.00,3250.00,'YSERF QR Certificate','paid_optional',350.00,200.00,300.00,12.00,0,1,'Double-entry ledgers, payroll, GST & reconciliation','assets/images/courses/crs-8-02.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(67,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-03','HR Management','मानव संसाधन (HR) प्रबंधन',NULL,'भर्ती प्रक्रिया, उपस्थिति व वेतन अभिलेख, प्रशिक्षण समन्वय और कार्यस्थल नीतियों का अध्ययन।','4 Months',155,'Hybrid / Classroom','Intermediate','12th / Graduate / Job Seekers',200.00,3100.00,3100.00,'YSERF QR Certificate','paid_optional',350.00,200.00,250.00,12.00,0,1,'Recruitment workflows, onboarding, attendance & statutory HR','assets/images/courses/crs-8-03.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(68,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-04','Project Management','परियोजना प्रबंधन (Project Management)',NULL,'परियोजना योजना, समय-सीमा निर्धारण, संसाधन आवंटन, जोखिम नियंत्रण और प्रगति रिपोर्टिंग।','5 Months',195,'Hybrid / Classroom','Advanced','12th / Graduate / Job Seekers',200.00,3950.00,3950.00,'YSERF QR Certificate','paid_optional',450.00,200.00,350.00,15.00,0,1,'WBS scheduling, Agile sprints, risk logs & stakeholder QA','assets/images/courses/crs-8-04.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(69,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-05','NGO Management','एनजीओ संचालन एवं प्रबंधन',NULL,'गैर-लाभकारी संस्थाओं के कार्यक्रम संचालन, स्वयंसेवक समन्वय और दाता रिपोर्टिंग प्रणाली।','3 Months',130,'Hybrid / Classroom','Intermediate','12th / Graduate / Job Seekers',150.00,2450.00,2450.00,'YSERF QR Certificate','paid_optional',300.00,150.00,200.00,10.00,0,1,'NGO operations, beneficiary MIS & audit documentation','assets/images/courses/crs-8-05.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(70,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-06','Advanced Excel for Office','कार्यालय हेतु उन्नत एक्सेल',NULL,'व्यावसायिक रिपोर्टिंग, स्वचालित शीट्स, डैशबोर्ड और प्रशासनिक डेटा प्रबंधन कौशल।','3 Months',135,'Hybrid / Classroom','Intermediate','12th / Graduate / Job Seekers',150.00,2750.00,2750.00,'YSERF QR Certificate','paid_optional',350.00,150.00,250.00,12.00,0,1,'MIS reporting, dynamic lookups, charts & office automation','assets/images/courses/crs-8-06.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(71,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-07','Data Entry Operator','डेटा एंट्री ऑपरेटर प्रशिक्षण',NULL,'तेज़ एवं सटीक डेटा प्रविष्टि, स्प्रेडशीट सत्यापन, फ़ॉर्म डिजिटलीकरण और ई-ऑफ़िस दक्षता।','2 Months',85,'Hybrid / Classroom','Beginner','12th / Graduate / Job Seekers',100.00,1450.00,1450.00,'YSERF QR Certificate','paid_optional',200.00,150.00,150.00,10.00,0,1,'High-accuracy form digitization, spreadsheets & QA','assets/images/courses/crs-8-07.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(72,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-08','Communication & Personality Development','संचार एवं व्यक्तित्व विकास',NULL,'प्रभावी प्रस्तुति, समूह चर्चा, कार्यस्थल शिष्टाचार, आत्मविश्वास और साक्षात्कार कौशल।','2 Months',90,'Hybrid / Classroom','Beginner','12th / Graduate / Job Seekers',100.00,1650.00,1650.00,'YSERF QR Certificate','paid_optional',250.00,150.00,150.00,10.00,0,1,'Interview readiness, body language & workplace etiquette','assets/images/courses/crs-8-08.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(73,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-09','Leadership Development','नेतृत्व क्षमता विकास कार्यक्रम',NULL,'टीम प्रबंधन, निर्णय क्षमता, नैतिक नेतृत्व और संस्थागत समन्वय कौशल विकास।','4 Months',150,'Hybrid / Classroom','Advanced','12th / Graduate / Job Seekers',200.00,3550.00,3550.00,'YSERF QR Certificate','paid_optional',400.00,200.00,250.00,12.00,0,1,'Team facilitation, conflict resolution & public governance','assets/images/courses/crs-8-09.webp','Priyanka Saxena',NULL,'published','2026-12-12 20:04:12','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `code` varchar(50) NOT NULL,
  `name_en` varchar(190) NOT NULL,
  `name_hi` varchar(190) DEFAULT NULL,
  `website_section_en` varchar(190) DEFAULT NULL,
  `website_section_hi` varchar(190) DEFAULT NULL,
  `cluster_group` varchar(80) DEFAULT NULL,
  `summary_en` text DEFAULT NULL,
  `summary_hi` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `head_user_id` bigint(20) unsigned DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 100,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `fk_departments_parent` (`parent_id`),
  CONSTRAINT `fk_departments_parent` FOREIGN KEY (`parent_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,NULL,'DEPT-01','Education','शिक्षा विभाग','Education for All','सभी के लिए शिक्षा','Education & Tech','Accessible academic programs, teacher training, bridge schooling, and QR-verified student credentials.','सुलभ शैक्षणिक कार्यक्रम, शिक्षक प्रशिक्षण, सेतु विद्यालयी शिक्षा और क्यूआर-सत्यापित विद्यार्थी प्रमाणपत्र।','assets/images/departments/education.webp',NULL,1,'published','2026-12-12 20:04:12'),(2,NULL,'DEPT-02','Research','अनुसंधान विभाग','Research & Innovation','अनुसंधान एवं नवाचार','Education & Tech','Open-access academic journal, thesis repository, Chapter 54 Labs, DOI indexing, FDP workshops, and conferences.','मुक्त-पहुँच अकादमिक जर्नल, शोध प्रबंध संग्रह, अध्याय 54 प्रयोगशालाएँ, डीओआई इंडेक्सिंग, एफडीपी और सम्मेलन।','assets/images/departments/research.webp',NULL,2,'published','2026-12-12 20:04:12'),(3,NULL,'DEPT-03','Skill Development','कौशल विकास विभाग','Skill India','कौशल भारत','Youth & Awards','Job-ready vocational training including Tailoring, Beautician, Mobile Repairing, Electrical, Plumbing & Handicrafts.','रोज़गार-उन्मुख व्यावसायिक प्रशिक्षण — सिलाई, ब्यूटीशियन, मोबाइल रिपेयरिंग, इलेक्ट्रिकल, प्लंबिंग एवं हस्तशिल्प।','assets/images/departments/skill.webp',NULL,3,'published','2026-12-12 20:04:12'),(4,NULL,'DEPT-04','Women & Child','महिला एवं बाल विकास','Women & Child Welfare','महिला एवं बाल कल्याण','Social & Health','Women empowerment training, child rights awareness, maternal & child nutrition, and Self Help Group (SHG) support.','महिला सशक्तिकरण प्रशिक्षण, बाल अधिकार जागरूकता, मातृ एवं शिशु पोषण तथा स्व-सहायता समूह (SHG) सहयोग।','assets/images/departments/women-child.webp',NULL,4,'published','2026-12-12 20:04:12'),(5,NULL,'DEPT-05','Health','स्वास्थ्य विभाग','Health for All','सभी के लिए स्वास्थ्य','Social & Health','Preventive healthcare camps, Yoga & Meditation wellness, health & hygiene awareness, and healthcare research.','निवारक स्वास्थ्य शिविर, योग एवं ध्यान कल्याण, स्वास्थ्य-स्वच्छता जागरूकता और स्वास्थ्य अनुसंधान।','assets/images/departments/health.webp',NULL,5,'published','2026-12-12 20:04:12'),(6,NULL,'DEPT-06','Food & Clothing','भोजन एवं वस्त्र सहायता','Hunger & Poverty Relief','भूख एवं गरीबी उन्मूलन','Social & Health','Community food distribution drives, winter clothing & blanket banks, and emergency ration support for vulnerable families.','सामुदायिक भोजन वितरण अभियान, शीतकालीन वस्त्र एवं कंबल बैंक तथा ज़रूरतमंद परिवारों को राशन सहायता।','assets/images/departments/welfare.webp',NULL,6,'published','2026-12-12 20:04:12'),(7,NULL,'DEPT-07','Environment','पर्यावरण विभाग','Green India','हरित भारत','Rural & Green','Tree plantation campaigns, water conservation centres, environmental awareness, and climate-resilient practices.','वृक्षारोपण अभियान, जल संरक्षण केंद्र, पर्यावरण जागरूकता और जलवायु-अनुकूल सामुदायिक अभ्यास।','assets/images/departments/environment.webp',NULL,7,'published','2026-12-12 20:04:12'),(8,NULL,'DEPT-08','Rural Development','ग्रामीण विकास विभाग','Rural Transformation','ग्रामीण रूपांतरण','Rural & Green','Farmer Training, Organic Farming, Soil Testing Labs, Village Resource Centres, and Smart Village Development.','किसान प्रशिक्षण, जैविक खेती, मृदा परीक्षण प्रयोगशालाएँ, ग्राम संसाधन केंद्र और स्मार्ट ग्राम विकास।','assets/images/departments/rural.webp',NULL,8,'published','2026-12-12 20:04:12'),(9,NULL,'DEPT-09','Tribal Welfare','जनजातीय कल्याण विभाग','Inclusive Development','समावेशी विकास','Rural & Green','Equitable access to education, cultural preservation, healthcare outreach, and livelihood linkages for tribal communities.','जनजातीय समुदायों के लिए शिक्षा तक समान पहुँच, सांस्कृतिक संरक्षण, स्वास्थ्य सेवाएँ और आजीविका जुड़ाव।','assets/images/departments/tribal.webp',NULL,9,'published','2026-12-12 20:04:12'),(10,NULL,'DEPT-10','Entrepreneurship','उद्यमिता विकास विभाग','Youth Empowerment','युवा सशक्तिकरण','Youth & Awards','Incubation & Startup Centres, micro-enterprise mentoring, financial literacy, and youth leadership development.','इन्क्यूबेशन एवं स्टार्टअप केंद्र, सूक्ष्म-उद्यम मार्गदर्शन, वित्तीय साक्षरता और युवा नेतृत्व विकास।','assets/images/departments/entrepreneurship.webp',NULL,10,'published','2026-12-12 20:04:12'),(11,NULL,'DEPT-11','Social Welfare','समाज कल्याण विभाग','Social Impact','सामाजिक प्रभाव','Social & Health','Integrated CSR partnerships, civic awareness, volunteer mobilization, and transparent 80G/12AB impact reporting.','समेकित सीएसआर साझेदारी, नागरिक जागरूकता, स्वयंसेवक समन्वय और पारदर्शी 80G/12AB प्रभाव रिपोर्टिंग।','assets/images/ngo/community-development.webp',NULL,11,'published','2026-12-12 20:04:12'),(12,NULL,'DEPT-12','Awards','पुरस्कार एवं सम्मान विभाग','Yuva Shakti Awards','युवा शक्ति पुरस्कार','Youth & Awards','Conferring National, International, Research, Teacher, Student & Social Service Awards with QR-verified certificates.','क्यूआर-सत्यापित प्रमाणपत्रों के साथ राष्ट्रीय, अंतर्राष्ट्रीय, शोध, शिक्षक, विद्यार्थी एवं समाज सेवा पुरस्कार।','assets/images/departments/awards.webp',NULL,12,'published','2026-12-12 20:04:12'),(13,NULL,'DEPT-13','Digital Technology','डिजिटल प्रौद्योगिकी विभाग','Digital India','डिजिटल इंडिया','Education & Tech','Computer & IT, Programming (Python, Java, AI, Data Science, Cyber Security), Graphic Design & Digital Portals.','कंप्यूटर एवं आईटी, प्रोग्रामिंग (पायथन, जावा, एआई, डेटा साइंस, साइबर सुरक्षा), ग्राफ़िक डिज़ाइन और डिजिटल पोर्टल।','assets/images/departments/digital.webp',NULL,13,'published','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_revisions`
--

DROP TABLE IF EXISTS `document_revisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_revisions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `document_id` bigint(20) unsigned NOT NULL,
  `action_type` enum('issued','reissued','revoked','cancelled') NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `acted_by` bigint(20) unsigned DEFAULT NULL,
  `acted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_drev_doc` (`document_id`),
  CONSTRAINT `fk_drev_doc` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_revisions`
--

LOCK TABLES `document_revisions` WRITE;
/*!40000 ALTER TABLE `document_revisions` DISABLE KEYS */;
/*!40000 ALTER TABLE `document_revisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_sequences`
--

DROP TABLE IF EXISTS `document_sequences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_sequences` (
  `prefix` varchar(30) NOT NULL,
  `seq_year` smallint(5) unsigned NOT NULL,
  `last_seq` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`prefix`,`seq_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_sequences`
--

LOCK TABLES `document_sequences` WRITE;
/*!40000 ALTER TABLE `document_sequences` DISABLE KEYS */;
INSERT INTO `document_sequences` VALUES ('YSERF-ADM',2026,48),('YSERF-AWD',2026,7002),('YSERF-CHR',2026,6202),('YSERF-DON',2026,9002),('YSERF-FDP',2026,8102),('YSERF-FEE',2026,3002),('YSERF-IDC',2026,1002),('YSERF-INT',2026,6102),('YSERF-MKS',2026,2002),('YSERF-ORD',2026,2),('YSERF-PRV',2026,5002),('YSERF-PUB',2026,8303),('YSERF-REG',2026,1002),('YSERF-SEM',2026,8202),('YSERF-USR',2026,12),('YSERF-VOL',2026,8001),('YSERF-WSH',2026,5501);
/*!40000 ALTER TABLE `document_sequences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_templates`
--

DROP TABLE IF EXISTS `document_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_templates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `doc_type` varchar(60) NOT NULL,
  `name` varchar(150) NOT NULL,
  `theme` varchar(40) NOT NULL DEFAULT 'gold',
  `header_en` varchar(190) NOT NULL,
  `header_hi` varchar(190) DEFAULT NULL,
  `disclaimer_en` text DEFAULT NULL,
  `disclaimer_hi` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doc_type` (`doc_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_templates`
--

LOCK TABLES `document_templates` WRITE;
/*!40000 ALTER TABLE `document_templates` DISABLE KEYS */;
/*!40000 ALTER TABLE `document_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_verification_logs`
--

DROP TABLE IF EXISTS `document_verification_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_verification_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `serial_number` varchar(80) NOT NULL,
  `verification_status` enum('valid','revoked','cancelled','not_found') NOT NULL,
  `requester_ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `verified_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_dvl_serial` (`serial_number`),
  KEY `idx_dvl_time` (`verified_at`)
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_verification_logs`
--

LOCK TABLES `document_verification_logs` WRITE;
/*!40000 ALTER TABLE `document_verification_logs` DISABLE KEYS */;
INSERT INTO `document_verification_logs` VALUES (1,'YSERF-DON-2026-9001','valid','127.0.0.1',NULL,'2026-12-12 21:43:57'),(2,'INVALID-SERIAL-999','not_found','127.0.0.1',NULL,'2026-12-12 21:43:57'),(3,'YSERF-DON-2026-9001','valid','127.0.0.1',NULL,'2026-12-12 21:44:55'),(4,'INVALID-SERIAL-999','not_found','127.0.0.1',NULL,'2026-12-12 21:44:55'),(5,'YSERF-DON-2026-9001','valid','127.0.0.1',NULL,'2026-12-12 21:48:52'),(6,'INVALID-SERIAL-999','not_found','127.0.0.1',NULL,'2026-12-12 21:48:52'),(7,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-14 17:36:20'),(8,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-14 17:36:20'),(9,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-14 17:39:36'),(10,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-14 17:39:36'),(11,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-14 18:01:16'),(12,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-14 18:01:16'),(13,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-14 18:17:47'),(14,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-14 18:17:47'),(15,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 15:06:18'),(16,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 15:06:18'),(17,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 15:30:21'),(18,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 15:30:21'),(19,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 15:30:58'),(20,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 15:30:58'),(21,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 15:42:17'),(22,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 15:42:17'),(23,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 15:51:08'),(24,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 15:51:08'),(25,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 16:02:21'),(26,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 16:02:21'),(27,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 16:09:16'),(28,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 16:09:16'),(29,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 16:20:54'),(30,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 16:20:54'),(31,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-15 16:26:06'),(32,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-15 16:26:06'),(33,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:03:25'),(34,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:03:25'),(35,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:06:41'),(36,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:06:42'),(37,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:18:57'),(38,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:18:57'),(39,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:19:27'),(40,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:19:27'),(41,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:27:56'),(42,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:27:56'),(43,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:33:54'),(44,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:33:54'),(45,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:39:34'),(46,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:39:34'),(47,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:43:32'),(48,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:43:32'),(49,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 14:44:53'),(50,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 14:44:53'),(51,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 15:58:51'),(52,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 15:58:51'),(53,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 16:00:02'),(54,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 16:00:02'),(55,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-16 16:05:07'),(56,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-16 16:05:07'),(57,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 13:46:12'),(58,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 13:46:12'),(59,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 13:54:19'),(60,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 13:54:19'),(61,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 14:38:40'),(62,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 14:38:40'),(63,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 14:47:16'),(64,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 14:47:16'),(65,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 14:51:40'),(66,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 14:51:41'),(67,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 15:13:05'),(68,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 15:13:05'),(69,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 15:14:07'),(70,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 15:14:07'),(71,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 15:34:58'),(72,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 15:34:58'),(73,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-17 15:43:45'),(74,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-17 15:43:45'),(75,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-18 11:57:10'),(76,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-18 11:57:10'),(77,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-18 12:04:42'),(78,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-18 12:04:42'),(79,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-21 12:20:11'),(80,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-21 12:20:11'),(81,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-23 13:38:07'),(82,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-23 13:38:07'),(83,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-23 13:46:23'),(84,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-23 13:46:23'),(85,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-23 13:47:57'),(86,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-23 13:47:57'),(87,'YSERF-DON-2026-9001','valid','::1',NULL,'2026-12-23 13:57:22'),(88,'INVALID-SERIAL-999','not_found','::1',NULL,'2026-12-23 13:57:22');
/*!40000 ALTER TABLE `document_verification_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents`
--

DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `student_id` bigint(20) unsigned DEFAULT NULL,
  `document_type` varchar(100) NOT NULL,
  `serial_number` varchar(80) NOT NULL,
  `verification_token` char(64) NOT NULL,
  `holder_name` varchar(150) NOT NULL,
  `template_theme` varchar(40) NOT NULL DEFAULT 'gold',
  `pdf_path` varchar(255) DEFAULT NULL,
  `pdf_sha256` char(64) DEFAULT NULL,
  `qr_payload` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'issued',
  `approved_information` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`approved_information`)),
  `issued_by` bigint(20) unsigned DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `institution_id` bigint(20) unsigned DEFAULT NULL,
  `issued_at` datetime NOT NULL DEFAULT current_timestamp(),
  `revoked_at` datetime DEFAULT NULL,
  `revoked_reason` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial_number` (`serial_number`),
  UNIQUE KEY `verification_token` (`verification_token`),
  KEY `idx_documents_type_status` (`document_type`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
INSERT INTO `documents` VALUES (1,13,NULL,'80G Donation Receipt (दान रसीद)','YSERF-DON-2026-9001','c8eb50726b707d1f00226764924edad02c47b10442d36023edfed5bcdf7c5339','Vikramaditya Rao','gold','storage/documents/YSERF-DON-2026-9001.pdf','34d210c789fec76f9c5fb9584a829adb5ed558b49e796b64f3792c4e8681223e',NULL,'issued','{\"amount\":\"₹25,000\",\"campaign\":\"Youth Digital & Skill Scholarships\",\"pan\":\"ABCDE1234F\"}',1,NULL,NULL,'2026-10-04 11:30:00',NULL,NULL),(2,4,NULL,'FDP Certificate (फैकल्टी डेवलपमेंट प्रोग्राम)','YSERF-FDP-2026-8101','6999cdaa44af9af5e18d8ffde5ec02e5307c57b901eac159f2ba93fe439e6f19','Dr. Kavita Joshi','emerald',NULL,NULL,NULL,'issued','{\"program\":\"5-Day National FDP on Outcome-Based Education, AI Tools & Research Methodology\",\"schedule\":\"18–22 Jan 2027 • Hybrid Mode\"}',1,NULL,NULL,'2026-12-11 09:00:00',NULL,NULL),(3,12,2,'Seminar Certificate (सेमिनार प्रमाणपत्र)','YSERF-SEM-2026-8201','749124f4f87675777ab6602c96965d908d84b7d0343f561bd9d2613977c28f08','Meera Nair','navy',NULL,NULL,NULL,'issued','{\"event\":\"Annual Symposium on Education Data, Scientometrics & Welfare Policy\",\"role\":\"Presenter \\/ Delegate\"}',1,NULL,NULL,'2026-12-11 10:00:00',NULL,NULL),(4,4,NULL,'Publication Certificate (शोध प्रकाशन प्रमाणपत्र)','YSERF-PUB-2026-8301','583c45cd5035d9fb2b0ee3dec44174523791a5f4fa3f41a8b68d3a43f5f6cf7f','Dr. Kavita Joshi, Aarav Srivastava','gold',NULL,NULL,NULL,'issued','{\"title\":\"Evaluating Attendance Transparency & Learning Continuity in Community Institutes\",\"doi\":\"10.55291\\/yserf.jds.2026.014\"}',1,NULL,NULL,'2026-12-11 11:00:00',NULL,NULL),(5,10,1,'Student Registration Certificate','YSERF-REG-2026-1001','1b1a375ccbd6e6a05e289aa2e10c281e49db3049664a25335c54014b7d2c45ff','Aarav Srivastava','gold','storage/documents/YSERF-REG-2026-1001.pdf','e317d0e16636b8cc59c122d5866c8def9c5b4242d22a05f44e3dd958335e9d10',NULL,'issued','{\"reg_no\":\"YSERF\\/2026\\/PRG\\/0101\",\"course\":\"Python Programming\"}',1,NULL,NULL,'2026-08-12 10:00:00',NULL,NULL),(6,10,1,'Student ID Card','YSERF-IDC-2026-1001','68e72104473c6883f874f71a5c16f7b43664a32d03ab733f8e418a0f319578dd','Aarav Srivastava','navy',NULL,NULL,NULL,'issued','{\"reg_no\":\"YSERF\\/2026\\/PRG\\/0101\",\"course\":\"Python Programming\"}',1,NULL,NULL,'2026-08-12 10:05:00',NULL,NULL),(7,10,1,'Examination Marksheet','YSERF-MKS-2026-2001','ac9a4f4561d9737b14f768b990c484b655b933513d24074b6ddf06db5da4058b','Aarav Srivastava','emerald',NULL,NULL,NULL,'issued','{\"score\":\"274\\/300 (91.33%)\",\"grade\":\"O\"}',1,NULL,NULL,'2026-11-20 14:00:00',NULL,NULL),(8,11,NULL,'Volunteer ID Card','YSERF-VOL-2026-8001','cbaec86ce57681fc896c4a84a84d644378c74b7461f9a7d8ce3932e07b2b6ac1','Rituja Tiwari','emerald',NULL,NULL,NULL,'issued','{\"code\":\"VOL-2026-001\",\"district\":\"Lucknow\"}',1,NULL,NULL,'2026-08-01 09:30:00',NULL,NULL),(9,4,NULL,'Excellence Award Certificate','YSERF-AWD-2026-7001','e1624827c5f721680007f8470a6c9fec47244f9478ee616d4c1ea454b437f332','Dr. Kavita Joshi','gold',NULL,NULL,NULL,'issued','{\"category\":\"Excellence Award\"}',1,NULL,NULL,'2026-11-25 10:00:00',NULL,NULL);
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donation_campaigns`
--

DROP TABLE IF EXISTS `donation_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `donation_campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(60) NOT NULL,
  `title_en` varchar(190) NOT NULL,
  `title_hi` varchar(190) DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `description_hi` text DEFAULT NULL,
  `goal_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `raised_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `image_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donation_campaigns`
--

LOCK TABLES `donation_campaigns` WRITE;
/*!40000 ALTER TABLE `donation_campaigns` DISABLE KEYS */;
INSERT INTO `donation_campaigns` VALUES (1,'CMP-SCHOLAR','Youth Digital & Skill Scholarships','युवा डिजिटल एवं कौशल छात्रवृत्ति','Sponsor tuition and digital toolkits for underserved youth enrolling in YSERF vocational and IT courses.','युवा शक्ति के व्यावसायिक एवं आईटी पाठ्यक्रमों में नामांकन लेने वाले वंचित वर्ग के युवाओं के लिए शिक्षण शुल्क व डिजिटल संसाधनों में सहयोग करें।',500000.00,25000.00,'assets/images/departments/digital.webp','active','2026-12-12 20:04:12'),(2,'CMP-LABS','Open Research & Rural Labs','मुक्त अनुसंधान एवं ग्रामीण प्रयोगशाला','Support Chapter 54 rural soil testing, computer literacy, and community innovation labs.','अध्याय 54 के अंतर्गत ग्रामीण मृदा परीक्षण, कंप्यूटर साक्षरता और सामुदायिक नवाचार प्रयोगशालाओं के विकास में योगदान दें।',750000.00,75000.00,'assets/images/departments/research.webp','active','2026-12-12 20:04:12'),(3,'CMP-HEALTH','Community Health & Nutrition','सामुदायिक स्वास्थ्य एवं पोषण','Fund preventive medical screening camps, maternal nutrition, and hygiene outreach.','निवारक स्वास्थ्य जांच शिविरों, मातृ पोषण कार्यक्रमों और जन-स्वच्छता अभियानों के संचालन में सहयोग प्रदान करें।',300000.00,0.00,'assets/images/departments/welfare.webp','active','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `donation_campaigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donations`
--

DROP TABLE IF EXISTS `donations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `donations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `receipt_serial` varchar(80) NOT NULL,
  `campaign_id` bigint(20) unsigned DEFAULT NULL,
  `donor_user_id` bigint(20) unsigned DEFAULT NULL,
  `donor_name` varchar(150) NOT NULL,
  `donor_email` varchar(190) DEFAULT NULL,
  `donor_phone` varchar(25) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_mode` varchar(40) NOT NULL DEFAULT 'Online',
  `payment_ref` varchar(120) DEFAULT NULL,
  `thanks_message` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'completed',
  `donated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_serial` (`receipt_serial`),
  KEY `idx_donations_user` (`donor_user_id`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donations`
--

LOCK TABLES `donations` WRITE;
/*!40000 ALTER TABLE `donations` DISABLE KEYS */;
INSERT INTO `donations` VALUES (1,'YSERF-DON-2026-9001',1,13,'Vikramaditya Rao','donor@yserf.org',NULL,'ABCDE1234F',25000.00,'Online',NULL,'धन्यवाद: आपके सहयोग से युवाओं को शिक्षा व कौशल का संबल मिला।','completed','2026-10-04 11:30:00','2026-12-12 20:04:12'),(2,'YSERF-DON-2026-9002',2,NULL,'Narmada Infrastructure CSR','csr@narmada.example',NULL,'AAKCN4410R',75000.00,'NEFT',NULL,'Thank you for advancing open research and rural labs at YSERF.','completed','2026-11-15 15:10:00','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `donations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_verification_tokens`
--

DROP TABLE IF EXISTS `email_verification_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_verification_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `idx_email_verify_user` (`user_id`),
  CONSTRAINT `fk_email_verify_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_verification_tokens`
--

LOCK TABLES `email_verification_tokens` WRITE;
/*!40000 ALTER TABLE `email_verification_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `email_verification_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrolments`
--

DROP TABLE IF EXISTS `enrolments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enrolments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `program_id` bigint(20) unsigned DEFAULT NULL,
  `enrollment_option` enum('course_only','course_with_cert','program_bundle') NOT NULL DEFAULT 'course_only',
  `agreed_fee` decimal(12,2) DEFAULT NULL,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `pricing_snapshot_json` longtext DEFAULT NULL,
  `batch_id` bigint(20) unsigned DEFAULT NULL,
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_enrolment` (`student_id`,`course_id`),
  KEY `fk_enrol_course` (`course_id`),
  CONSTRAINT `fk_enrol_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  CONSTRAINT `fk_enrol_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrolments`
--

LOCK TABLES `enrolments` WRITE;
/*!40000 ALTER TABLE `enrolments` DISABLE KEYS */;
INSERT INTO `enrolments` VALUES (1,1,9,NULL,'course_only',3800.00,3800.00,NULL,1,'2026-12-12 20:04:12','active'),(2,2,45,NULL,'course_only',3200.00,3200.00,NULL,2,'2026-12-12 20:04:12','active');
/*!40000 ALTER TABLE `enrolments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_feedback`
--

DROP TABLE IF EXISTS `event_feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_feedback` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint(20) unsigned NOT NULL,
  `participant_email` varchar(190) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `comments` text DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_ef_event` (`event_id`),
  CONSTRAINT `fk_ef_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_feedback`
--

LOCK TABLES `event_feedback` WRITE;
/*!40000 ALTER TABLE `event_feedback` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_registrations`
--

DROP TABLE IF EXISTS `event_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `participant_name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `role_type` varchar(60) NOT NULL DEFAULT 'Participant',
  `attendance_status` varchar(20) NOT NULL DEFAULT 'registered',
  `certificate_serial` varchar(80) DEFAULT NULL,
  `registered_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_evt_reg_event` (`event_id`),
  CONSTRAINT `fk_evt_reg_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_registrations`
--

LOCK TABLES `event_registrations` WRITE;
/*!40000 ALTER TABLE `event_registrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_sessions`
--

DROP TABLE IF EXISTS `event_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint(20) unsigned NOT NULL,
  `session_title` varchar(200) NOT NULL,
  `speaker_name` varchar(150) DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_es_event` (`event_id`),
  CONSTRAINT `fk_es_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_sessions`
--

LOCK TABLES `event_sessions` WRITE;
/*!40000 ALTER TABLE `event_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_type` varchar(30) NOT NULL DEFAULT 'fdp',
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `description_hi` text DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `schedule_text` varchar(150) NOT NULL,
  `event_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `venue` varchar(190) NOT NULL,
  `registration_url` varchar(255) DEFAULT NULL,
  `coordinator_name` varchar(150) DEFAULT NULL,
  `seats_total` int(10) unsigned NOT NULL DEFAULT 50,
  `seats_available` int(10) unsigned NOT NULL DEFAULT 50,
  `image_path` varchar(255) DEFAULT NULL,
  `seo_title` varchar(190) DEFAULT NULL,
  `seo_description` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'open',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'fdp','5-Day National FDP on Outcome-Based Education, AI Tools & Research Methodology','परिणाम-आधारित शिक्षा, एआई टूल्स और शोध पद्धति पर 5-दिवसीय राष्ट्रीय एफडीपी',NULL,'परिणाम-आधारित शिक्षा (OBE), आधुनिक एआई शिक्षण उपकरणों और शोध पद्धति पर संकाय सदस्यों एवं शोधकर्ताओं हेतु 5-दिवसीय राष्ट्रीय प्रशिक्षण।',2,'18–22 Jan 2027 • Hybrid Mode','2027-01-18',NULL,'YSERF Central Academic Block & Online',NULL,'Prof. S. K. Dubey',60,24,'assets/images/events/conference-fdp.webp',NULL,NULL,'open','2026-12-12 20:04:12'),(2,'seminar','Annual Symposium on Education Data, Scientometrics & Welfare Policy','शिक्षा डेटा, साइंटोमेट्रिक्स एवं कल्याण नीति पर वार्षिक संगोष्ठी',NULL,'शैक्षणिक डेटा विश्लेषण, साइंटोमेट्रिक्स और जन-कल्याण नीति निर्माण पर केंद्रित वार्षिक राष्ट्रीय संगोष्ठी एवं शोध पत्र प्रस्तुति।',2,'28 Feb 2027 • Call for Papers Open','2027-02-28',NULL,'YSERF Convention Hall & Online',NULL,'Dr. Kavita Joshi',120,65,'assets/images/gallery/academic-symposium.webp',NULL,NULL,'open','2026-12-12 20:04:12'),(3,'conference','National Seminar on Skill India, Women Entrepreneurship & Rural Livelihoods','कौशल भारत, महिला उद्यमिता एवं ग्रामीण आजीविका पर राष्ट्रीय सम्मेलन',NULL,'कौशल भारत, महिला उद्यमिता और ग्रामीण आजीविका सशक्तिकरण पर आधारित राष्ट्रीय सम्मेलन एवं शोध सार आमंत्रण।',3,'15 Mar 2027 • Abstract Submission Open','2027-03-15',NULL,'Regional Research Centre, Kanpur Nagar',NULL,'Rajeshwar Prasad',100,81,'assets/images/ngo/community-development.webp',NULL,NULL,'open','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_heads`
--

DROP TABLE IF EXISTS `fee_heads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_heads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(40) NOT NULL,
  `name_en` varchar(120) NOT NULL,
  `name_hi` varchar(120) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_heads`
--

LOCK TABLES `fee_heads` WRITE;
/*!40000 ALTER TABLE `fee_heads` DISABLE KEYS */;
/*!40000 ALTER TABLE `fee_heads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_installments`
--

DROP TABLE IF EXISTS `fee_installments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_installments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `fee_account_id` bigint(20) unsigned NOT NULL,
  `installment_no` tinyint(3) unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `due_date` date NOT NULL,
  `status` enum('pending','paid','overdue') NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_fi_account` (`fee_account_id`),
  CONSTRAINT `fk_fi_account` FOREIGN KEY (`fee_account_id`) REFERENCES `student_fee_accounts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_installments`
--

LOCK TABLES `fee_installments` WRITE;
/*!40000 ALTER TABLE `fee_installments` DISABLE KEYS */;
/*!40000 ALTER TABLE `fee_installments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_payments`
--

DROP TABLE IF EXISTS `fee_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `receipt_no` varchar(80) NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `fee_structure_id` bigint(20) unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `concession_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_mode` varchar(40) NOT NULL DEFAULT 'UPI',
  `transaction_ref` varchar(120) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'paid',
  `paid_at` datetime NOT NULL DEFAULT current_timestamp(),
  `collected_by` bigint(20) unsigned DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_no` (`receipt_no`),
  KEY `fk_fee_student` (`student_id`),
  CONSTRAINT `fk_fee_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_payments`
--

LOCK TABLES `fee_payments` WRITE;
/*!40000 ALTER TABLE `fee_payments` DISABLE KEYS */;
INSERT INTO `fee_payments` VALUES (1,'YSERF-FEE-2026-3001',1,1,3800.00,0.00,'UPI','UPI-63490122','paid','2026-12-12 20:04:12',8,NULL,'2026-12-12 20:04:12'),(2,'YSERF-FEE-2026-3002',2,2,3200.00,0.00,'NEFT','NEFT-882104','paid','2026-12-12 20:04:12',8,NULL,'2026-12-12 20:04:12');
/*!40000 ALTER TABLE `fee_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_structures`
--

DROP TABLE IF EXISTS `fee_structures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_structures` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(190) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `installments_allowed` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_structures`
--

LOCK TABLES `fee_structures` WRITE;
/*!40000 ALTER TABLE `fee_structures` DISABLE KEYS */;
INSERT INTO `fee_structures` VALUES (1,9,'Python Programming Tuition Fee',3800.00,2,NULL,'active','2026-12-12 20:04:12'),(2,45,'Research Methodology Program Fee',3200.00,1,NULL,'active','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `fee_structures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `finance_transactions`
--

DROP TABLE IF EXISTS `finance_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `finance_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `voucher_no` varchar(60) NOT NULL,
  `txn_type` varchar(20) NOT NULL,
  `category` varchar(80) NOT NULL,
  `project_id` bigint(20) unsigned DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `txn_date` date NOT NULL,
  `approval_status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `reconciled` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `voucher_no` (`voucher_no`),
  KEY `idx_fin_type_status` (`txn_type`,`approval_status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finance_transactions`
--

LOCK TABLES `finance_transactions` WRITE;
/*!40000 ALTER TABLE `finance_transactions` DISABLE KEYS */;
INSERT INTO `finance_transactions` VALUES (1,'VCH-2026-001','income','Donations',1,'CSR Grant - Open Research & Rural Labs',75000.00,'2026-11-15','approved',8,2,1,'2026-12-12 20:04:12'),(2,'VCH-2026-002','expense','Project Activity',1,'Rural Digital Literacy Hub Hardware & Printed Manuals',32500.00,'2026-11-28','approved',8,2,1,'2026-12-12 20:04:12'),(3,'VCH-2026-003','expense','Workshop Logistics',NULL,'National FDP Speaker Honorarium & Resource Kit',14500.00,'2026-12-09','pending',8,NULL,0,'2026-12-12 20:04:12');
/*!40000 ALTER TABLE `finance_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `institutions`
--

DROP TABLE IF EXISTS `institutions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `institutions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(60) NOT NULL,
  `pillar` varchar(60) NOT NULL,
  `name_en` varchar(190) NOT NULL,
  `name_hi` varchar(190) DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `description_hi` text DEFAULT NULL,
  `head_user_id` bigint(20) unsigned DEFAULT NULL,
  `location` varchar(190) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institutions`
--

LOCK TABLES `institutions` WRITE;
/*!40000 ALTER TABLE `institutions` DISABLE KEYS */;
INSERT INTO `institutions` VALUES (1,'INST-MEDIA','media','YUVA SHAKTI Media & Digital Knowledge Network','युवा शक्ति मीडिया एवं डिजिटल ज्ञान नेटवर्क','Newspapers (English & Hindi), Web TV, Online Radio, Podcasts, Digital Library & Publishing Division (20 Wings).','समाचार पत्र (अंग्रेज़ी एवं हिन्दी), वेब टीवी, ऑनलाइन रेडियो, पॉडकास्ट, डिजिटल लाइब्रेरी एवं प्रकाशन प्रभाग (20 इकाइयाँ)।',NULL,'Ghatampur / Lucknow & Digital','assets/images/institutions/media-network.webp','active','2026-12-12 20:04:12'),(2,'INST-CH54','chapter54','Chapter 54 — Research & Innovation Establishments','अध्याय 54 — अनुसंधान एवं नवाचार संस्थान','Specialized Research Institutes, AI & Robotics Labs, Data Science, Cyber Security, Patent & Incubation Centres (20 Establishments).','विशिष्ट शोध संस्थान, एआई एवं रोबोटिक्स प्रयोगशालाएँ, डेटा साइंस, साइबर सुरक्षा, पेटेंट व इन्क्यूबेशन केंद्र (20 इकाइयाँ)।',NULL,'Kanpur Nagar / Research Wing','assets/images/institutions/chapter54-labs.webp','active','2026-12-12 20:04:12'),(3,'INST-AGRI','agriculture','Agriculture & Rural Development Centres','कृषि एवं ग्रामीण विकास केंद्र','Farmer Training, Organic Farming, Soil Testing Labs, Seed Banks, Water Conservation & Smart Village Centres (14 Centres).','किसान प्रशिक्षण, जैविक खेती, मृदा परीक्षण प्रयोगशालाएँ, बीज बैंक, जल संरक्षण एवं स्मार्ट ग्राम विकास केंद्र (14 केंद्र)।',NULL,'18 Gram Panchayats, UP','assets/images/institutions/agriculture-rural.webp','active','2026-12-12 20:04:12'),(4,'INST-HON','honours','Awards, Honours & Certifications Academy','पुरस्कार, सम्मान एवं प्रमाणपत्र अकादमी','National/International Awards, Fellowships, Scholarships & Professional Development Certifications (17 Honours).','राष्ट्रीय व अंतर्राष्ट्रीय पुरस्कार, फ़ेलोशिप, छात्रवृत्ति एवं व्यावसायिक विकास प्रमाणपत्र अकादमी (17 सम्मान)।',NULL,'National & Online','assets/images/awards/awards-ceremony.webp','active','2026-12-12 20:04:12'),(5,'INST-CUL','culture','Indian Culture & Heritage Preservation Centre','भारतीय संस्कृति एवं विरासत केंद्र','Indian Knowledge Systems, Sanskrit, Moral Education, Yoga, Meditation, Bhajan, Kirtan & Spiritual Discourses (9 Initiatives).','भारतीय ज्ञान प्रणाली, संस्कृत, नैतिक शिक्षा, योग, ध्यान, भजन-कीर्तन एवं आध्यात्मिक प्रवचन केंद्र (9 पहलें)।',NULL,'Community & Heritage Wing','assets/images/institutions/heritage-culture.webp','active','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `institutions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_attempts`
--

DROP TABLE IF EXISTS `login_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_attempts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `identifier` varchar(190) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `succeeded` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_attempts_lookup` (`identifier`,`ip_address`,`attempted_at`),
  KEY `idx_login_attempts_ip` (`ip_address`,`attempted_at`)
) ENGINE=InnoDB AUTO_INCREMENT=662 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_attempts`
--

LOCK TABLES `login_attempts` WRITE;
/*!40000 ALTER TABLE `login_attempts` DISABLE KEYS */;
INSERT INTO `login_attempts` VALUES (1,'ho_admin@enterprise.com','127.0.0.1',0,'2026-12-12 20:08:08'),(3,'auth_test_fac_1797092034@yserf-test.org','127.0.0.1',1,'2026-12-12 21:43:54'),(4,'auth_test_fac_1797092034@yserf-test.org','127.0.0.1',0,'2026-12-12 21:43:55'),(5,'auth_test_fac_1797092034@yserf-test.org','127.0.0.1',1,'2026-12-12 21:43:55'),(6,'auth_test_pub_1797092034@yserf-test.org','127.0.0.1',1,'2026-12-12 21:43:55'),(25,'auth_test_fac_1797092092@yserf-test.org','127.0.0.1',1,'2026-12-12 21:44:52'),(26,'auth_test_fac_1797092092@yserf-test.org','127.0.0.1',0,'2026-12-12 21:44:53'),(27,'auth_test_fac_1797092092@yserf-test.org','127.0.0.1',1,'2026-12-12 21:44:53'),(28,'auth_test_pub_1797092092@yserf-test.org','127.0.0.1',1,'2026-12-12 21:44:53'),(50,'auth_test_fac_1797092329@yserf-test.org','127.0.0.1',1,'2026-12-12 21:48:50'),(51,'auth_test_fac_1797092329@yserf-test.org','127.0.0.1',0,'2026-12-12 21:48:50'),(52,'auth_test_fac_1797092329@yserf-test.org','127.0.0.1',1,'2026-12-12 21:48:51'),(53,'auth_test_pub_1797092329@yserf-test.org','127.0.0.1',1,'2026-12-12 21:48:51'),(74,'ho_admin@enterprise.com','127.0.0.1',0,'2026-12-12 21:52:50'),(76,'auth_test_fac_1797093212@yserf-test.org','127.0.0.1',1,'2026-12-12 22:03:33'),(77,'auth_test_fac_1797093212@yserf-test.org','127.0.0.1',0,'2026-12-12 22:03:33'),(78,'auth_test_fac_1797093212@yserf-test.org','127.0.0.1',1,'2026-12-12 22:03:33'),(79,'auth_test_pub_1797093212@yserf-test.org','127.0.0.1',1,'2026-12-12 22:03:34'),(84,'ui_test_admin_1797094137@yserf-test.org','127.0.0.1',1,'2026-12-12 22:18:57'),(104,'smoke_super_admin_6b1fdc800889b@yserf-test.org','::1',1,'2026-12-14 17:39:36'),(105,'smoke_student_6b1fdc8057e85@yserf-test.org','::1',1,'2026-12-14 17:39:36'),(106,'smoke_donor_6b1fdc80a30ee@yserf-test.org','::1',1,'2026-12-14 17:39:36'),(107,'smoke_faculty_6b1fdc80f147d@yserf-test.org','::1',1,'2026-12-14 17:39:37'),(108,'smoke_accounts_6b1fdc8159972@yserf-test.org','::1',1,'2026-12-14 17:39:37'),(109,'smoke_department_head_6b1fdc81aceae@yserf-test.org','::1',1,'2026-12-14 17:39:37'),(110,'smoke_founder_trustee_6b1fdc82069cb@yserf-test.org','::1',1,'2026-12-14 17:39:38'),(111,'smoke_board_trustee_6b1fdc82576c3@yserf-test.org','::1',1,'2026-12-14 17:39:38'),(112,'smoke_institution_head_6b1fdc82b5c52@yserf-test.org','::1',1,'2026-12-14 17:39:38'),(113,'smoke_office_staff_6b1fdc8310da9@yserf-test.org','::1',1,'2026-12-14 17:39:39'),(114,'smoke_admission_coordinator_6b1fdc83674d6@yserf-test.org','::1',1,'2026-12-14 17:39:39'),(115,'smoke_volunteer_6b1fdc83b475d@yserf-test.org','::1',1,'2026-12-14 17:39:39'),(116,'smoke_researcher_6b1fdc840c24c@yserf-test.org','::1',1,'2026-12-14 17:39:40'),(117,'smoke_student_6b1fdc846f92d@yserf-test.org','::1',1,'2026-12-14 17:39:40'),(118,'smoke_office_staff_6b1fdc84b1ff6@yserf-test.org','::1',1,'2026-12-14 17:39:40'),(119,'smoke_super_admin_6b1fdc851471d@yserf-test.org','::1',1,'2026-12-14 17:39:41'),(120,'auth_test_admin_1797250182@yserf-test.org','::1',1,'2026-12-14 17:39:42'),(121,'auth_test_fac_1797250182@yserf-test.org','::1',1,'2026-12-14 17:39:42'),(122,'auth_test_fac_1797250182@yserf-test.org','::1',0,'2026-12-14 17:39:43'),(123,'auth_test_fac_1797250182@yserf-test.org','::1',1,'2026-12-14 17:39:43'),(124,'auth_test_pub_1797250182@yserf-test.org','::1',1,'2026-12-14 17:39:44'),(143,'auth_test_fac_1797251480@yserf-test.org','::1',0,'2026-12-14 18:01:20'),(144,'auth_test_pub_1797251480@yserf-test.org','::1',1,'2026-12-14 18:01:21'),(147,'aarav.s@yserf-scholar.org','::1',0,'2026-12-14 18:17:47'),(148,'donor@yserf.org','::1',0,'2026-12-14 18:17:47'),(149,'faculty@yserf.org','::1',0,'2026-12-14 18:17:47'),(150,'accounts@yserf.org','::1',0,'2026-12-14 18:17:47'),(151,'hod@yserf.org','::1',0,'2026-12-14 18:17:48'),(152,'founder@yserf.org','::1',0,'2026-12-14 18:17:48'),(153,'trustee@yserf.org','::1',0,'2026-12-14 18:17:48'),(154,'institution@yserf.org','::1',0,'2026-12-14 18:17:48'),(155,'office@yserf.org','::1',0,'2026-12-14 18:17:48'),(156,'admissions@yserf.org','::1',0,'2026-12-14 18:17:48'),(157,'volunteer@yserf.org','::1',0,'2026-12-14 18:17:49'),(158,'meera.nair@yserf-scholar.org','::1',0,'2026-12-14 18:17:49'),(159,'aarav.s@yserf-scholar.org','::1',0,'2026-12-14 18:17:49'),(160,'office@yserf.org','::1',0,'2026-12-14 18:17:49'),(162,'admin@yserf.org','::1',1,'2026-12-14 19:02:49'),(163,'admin@yserf.org','::1',0,'2026-12-15 15:06:18'),(164,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:06:19'),(165,'donor@yserf.org','::1',0,'2026-12-15 15:06:19'),(166,'faculty@yserf.org','::1',0,'2026-12-15 15:06:19'),(167,'accounts@yserf.org','::1',0,'2026-12-15 15:06:19'),(168,'hod@yserf.org','::1',0,'2026-12-15 15:06:19'),(169,'founder@yserf.org','::1',0,'2026-12-15 15:06:19'),(170,'trustee@yserf.org','::1',0,'2026-12-15 15:06:20'),(171,'institution@yserf.org','::1',0,'2026-12-15 15:06:20'),(172,'office@yserf.org','::1',0,'2026-12-15 15:06:20'),(173,'admissions@yserf.org','::1',0,'2026-12-15 15:06:20'),(174,'volunteer@yserf.org','::1',0,'2026-12-15 15:06:20'),(175,'meera.nair@yserf-scholar.org','::1',0,'2026-12-15 15:06:20'),(176,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:06:21'),(177,'office@yserf.org','::1',0,'2026-12-15 15:06:21'),(178,'admin@yserf.org','::1',0,'2026-12-15 15:06:21'),(179,'admin@yserf.org','::1',0,'2026-12-15 15:30:21'),(180,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:30:21'),(181,'donor@yserf.org','::1',0,'2026-12-15 15:30:21'),(182,'faculty@yserf.org','::1',0,'2026-12-15 15:30:22'),(183,'accounts@yserf.org','::1',0,'2026-12-15 15:30:22'),(184,'hod@yserf.org','::1',0,'2026-12-15 15:30:23'),(185,'founder@yserf.org','::1',0,'2026-12-15 15:30:23'),(186,'trustee@yserf.org','::1',0,'2026-12-15 15:30:23'),(187,'institution@yserf.org','::1',0,'2026-12-15 15:30:23'),(188,'office@yserf.org','::1',0,'2026-12-15 15:30:24'),(189,'admissions@yserf.org','::1',0,'2026-12-15 15:30:24'),(190,'volunteer@yserf.org','::1',0,'2026-12-15 15:30:24'),(191,'meera.nair@yserf-scholar.org','::1',0,'2026-12-15 15:30:25'),(192,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:30:26'),(193,'office@yserf.org','::1',0,'2026-12-15 15:30:26'),(194,'admin@yserf.org','::1',0,'2026-12-15 15:30:28'),(195,'admin@yserf.org','::1',0,'2026-12-15 15:30:58'),(196,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:30:58'),(197,'donor@yserf.org','::1',0,'2026-12-15 15:30:59'),(198,'faculty@yserf.org','::1',0,'2026-12-15 15:30:59'),(199,'accounts@yserf.org','::1',0,'2026-12-15 15:30:59'),(200,'hod@yserf.org','::1',0,'2026-12-15 15:31:00'),(201,'founder@yserf.org','::1',0,'2026-12-15 15:31:00'),(202,'trustee@yserf.org','::1',0,'2026-12-15 15:31:00'),(203,'institution@yserf.org','::1',0,'2026-12-15 15:31:00'),(204,'office@yserf.org','::1',0,'2026-12-15 15:31:01'),(205,'admissions@yserf.org','::1',0,'2026-12-15 15:31:01'),(206,'volunteer@yserf.org','::1',0,'2026-12-15 15:31:01'),(207,'meera.nair@yserf-scholar.org','::1',0,'2026-12-15 15:31:02'),(208,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:31:02'),(209,'office@yserf.org','::1',0,'2026-12-15 15:31:02'),(210,'admin@yserf.org','::1',0,'2026-12-15 15:31:03'),(211,'admin@yserf.org','::1',0,'2026-12-15 15:42:18'),(212,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:42:18'),(213,'donor@yserf.org','::1',0,'2026-12-15 15:42:18'),(214,'admin@yserf.org','::1',0,'2026-12-15 15:51:08'),(215,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:51:09'),(216,'donor@yserf.org','::1',0,'2026-12-15 15:51:09'),(217,'faculty@yserf.org','::1',0,'2026-12-15 15:51:09'),(218,'accounts@yserf.org','::1',0,'2026-12-15 15:51:09'),(219,'hod@yserf.org','::1',0,'2026-12-15 15:51:09'),(220,'founder@yserf.org','::1',0,'2026-12-15 15:51:09'),(221,'trustee@yserf.org','::1',0,'2026-12-15 15:51:10'),(222,'institution@yserf.org','::1',0,'2026-12-15 15:51:10'),(223,'office@yserf.org','::1',0,'2026-12-15 15:51:10'),(224,'admissions@yserf.org','::1',0,'2026-12-15 15:51:10'),(225,'volunteer@yserf.org','::1',0,'2026-12-15 15:51:10'),(226,'meera.nair@yserf-scholar.org','::1',0,'2026-12-15 15:51:10'),(227,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 15:51:11'),(228,'office@yserf.org','::1',0,'2026-12-15 15:51:11'),(229,'admin@yserf.org','::1',0,'2026-12-15 15:51:11'),(230,'admin@yserf.org','::1',0,'2026-12-15 16:02:21'),(231,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 16:02:21'),(232,'donor@yserf.org','::1',0,'2026-12-15 16:02:21'),(233,'faculty@yserf.org','::1',0,'2026-12-15 16:02:21'),(234,'accounts@yserf.org','::1',0,'2026-12-15 16:02:22'),(235,'hod@yserf.org','::1',0,'2026-12-15 16:02:22'),(236,'founder@yserf.org','::1',0,'2026-12-15 16:02:22'),(237,'trustee@yserf.org','::1',0,'2026-12-15 16:02:22'),(238,'institution@yserf.org','::1',0,'2026-12-15 16:02:22'),(239,'office@yserf.org','::1',0,'2026-12-15 16:02:22'),(240,'admissions@yserf.org','::1',0,'2026-12-15 16:02:22'),(241,'volunteer@yserf.org','::1',0,'2026-12-15 16:02:23'),(242,'meera.nair@yserf-scholar.org','::1',0,'2026-12-15 16:02:23'),(243,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 16:02:23'),(244,'office@yserf.org','::1',0,'2026-12-15 16:02:23'),(245,'admin@yserf.org','::1',0,'2026-12-15 16:02:23'),(246,'admin@yserf.org','::1',0,'2026-12-15 16:09:16'),(247,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 16:09:16'),(248,'donor@yserf.org','::1',0,'2026-12-15 16:09:17'),(249,'faculty@yserf.org','::1',0,'2026-12-15 16:09:17'),(250,'accounts@yserf.org','::1',0,'2026-12-15 16:09:17'),(251,'hod@yserf.org','::1',0,'2026-12-15 16:09:17'),(252,'founder@yserf.org','::1',0,'2026-12-15 16:09:17'),(253,'trustee@yserf.org','::1',0,'2026-12-15 16:09:17'),(254,'institution@yserf.org','::1',0,'2026-12-15 16:09:17'),(255,'office@yserf.org','::1',0,'2026-12-15 16:09:18'),(256,'admissions@yserf.org','::1',0,'2026-12-15 16:09:18'),(257,'volunteer@yserf.org','::1',0,'2026-12-15 16:09:18'),(258,'meera.nair@yserf-scholar.org','::1',0,'2026-12-15 16:09:18'),(259,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 16:09:18'),(260,'office@yserf.org','::1',0,'2026-12-15 16:09:18'),(261,'admin@yserf.org','::1',0,'2026-12-15 16:09:19'),(262,'admin@yserf.org','::1',0,'2026-12-15 16:20:54'),(263,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 16:20:54'),(264,'donor@yserf.org','::1',0,'2026-12-15 16:20:54'),(265,'faculty@yserf.org','::1',0,'2026-12-15 16:20:54'),(266,'accounts@yserf.org','::1',0,'2026-12-15 16:20:54'),(267,'hod@yserf.org','::1',0,'2026-12-15 16:20:54'),(268,'founder@yserf.org','::1',0,'2026-12-15 16:20:55'),(269,'trustee@yserf.org','::1',0,'2026-12-15 16:20:55'),(270,'institution@yserf.org','::1',0,'2026-12-15 16:20:55'),(271,'office@yserf.org','::1',0,'2026-12-15 16:20:55'),(272,'admissions@yserf.org','::1',0,'2026-12-15 16:20:55'),(273,'volunteer@yserf.org','::1',0,'2026-12-15 16:20:55'),(274,'meera.nair@yserf-scholar.org','::1',0,'2026-12-15 16:20:56'),(275,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 16:20:56'),(276,'office@yserf.org','::1',0,'2026-12-15 16:20:56'),(277,'admin@yserf.org','::1',0,'2026-12-15 16:20:56'),(278,'admin@yserf.org','::1',0,'2026-12-15 16:26:06'),(279,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 16:26:06'),(280,'donor@yserf.org','::1',0,'2026-12-15 16:26:06'),(281,'faculty@yserf.org','::1',0,'2026-12-15 16:26:06'),(282,'accounts@yserf.org','::1',0,'2026-12-15 16:26:07'),(283,'hod@yserf.org','::1',0,'2026-12-15 16:26:07'),(284,'founder@yserf.org','::1',0,'2026-12-15 16:26:07'),(285,'trustee@yserf.org','::1',0,'2026-12-15 16:26:07'),(286,'institution@yserf.org','::1',0,'2026-12-15 16:26:07'),(287,'office@yserf.org','::1',0,'2026-12-15 16:26:07'),(288,'admissions@yserf.org','::1',0,'2026-12-15 16:26:08'),(289,'volunteer@yserf.org','::1',0,'2026-12-15 16:26:08'),(290,'meera.nair@yserf-scholar.org','::1',0,'2026-12-15 16:26:08'),(291,'aarav.s@yserf-scholar.org','::1',0,'2026-12-15 16:26:08'),(292,'office@yserf.org','::1',0,'2026-12-15 16:26:08'),(293,'admin@yserf.org','::1',0,'2026-12-15 16:26:09'),(294,'admin@yserf.org','::1',0,'2026-12-16 14:03:25'),(295,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:03:25'),(296,'donor@yserf.org','::1',0,'2026-12-16 14:03:25'),(297,'faculty@yserf.org','::1',0,'2026-12-16 14:03:25'),(298,'accounts@yserf.org','::1',0,'2026-12-16 14:03:25'),(299,'hod@yserf.org','::1',0,'2026-12-16 14:03:25'),(300,'founder@yserf.org','::1',0,'2026-12-16 14:03:26'),(301,'trustee@yserf.org','::1',0,'2026-12-16 14:03:26'),(302,'institution@yserf.org','::1',0,'2026-12-16 14:03:26'),(303,'office@yserf.org','::1',0,'2026-12-16 14:03:26'),(304,'admissions@yserf.org','::1',0,'2026-12-16 14:03:26'),(305,'volunteer@yserf.org','::1',0,'2026-12-16 14:03:26'),(306,'meera.nair@yserf-scholar.org','::1',0,'2026-12-16 14:03:27'),(307,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:03:27'),(308,'office@yserf.org','::1',0,'2026-12-16 14:03:27'),(309,'admin@yserf.org','::1',0,'2026-12-16 14:03:27'),(310,'admin@yserf.org','::1',0,'2026-12-16 14:06:42'),(311,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:06:42'),(312,'donor@yserf.org','::1',0,'2026-12-16 14:06:42'),(313,'faculty@yserf.org','::1',0,'2026-12-16 14:06:42'),(314,'accounts@yserf.org','::1',0,'2026-12-16 14:06:42'),(315,'hod@yserf.org','::1',0,'2026-12-16 14:06:42'),(316,'founder@yserf.org','::1',0,'2026-12-16 14:06:43'),(317,'trustee@yserf.org','::1',0,'2026-12-16 14:06:43'),(318,'institution@yserf.org','::1',0,'2026-12-16 14:06:43'),(319,'office@yserf.org','::1',0,'2026-12-16 14:06:43'),(320,'admissions@yserf.org','::1',0,'2026-12-16 14:06:43'),(321,'volunteer@yserf.org','::1',0,'2026-12-16 14:06:43'),(322,'meera.nair@yserf-scholar.org','::1',0,'2026-12-16 14:06:44'),(323,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:06:44'),(324,'office@yserf.org','::1',0,'2026-12-16 14:06:44'),(325,'admin@yserf.org','::1',0,'2026-12-16 14:06:44'),(326,'admin@yserf.org','::1',0,'2026-12-16 14:18:58'),(327,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:18:58'),(328,'donor@yserf.org','::1',0,'2026-12-16 14:18:58'),(329,'faculty@yserf.org','::1',0,'2026-12-16 14:18:58'),(330,'accounts@yserf.org','::1',0,'2026-12-16 14:18:58'),(331,'hod@yserf.org','::1',0,'2026-12-16 14:18:58'),(332,'founder@yserf.org','::1',0,'2026-12-16 14:18:59'),(333,'trustee@yserf.org','::1',0,'2026-12-16 14:18:59'),(334,'institution@yserf.org','::1',0,'2026-12-16 14:18:59'),(335,'office@yserf.org','::1',0,'2026-12-16 14:18:59'),(336,'admissions@yserf.org','::1',0,'2026-12-16 14:18:59'),(337,'volunteer@yserf.org','::1',0,'2026-12-16 14:18:59'),(338,'meera.nair@yserf-scholar.org','::1',0,'2026-12-16 14:18:59'),(339,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:19:00'),(340,'office@yserf.org','::1',0,'2026-12-16 14:19:00'),(341,'admin@yserf.org','::1',0,'2026-12-16 14:19:00'),(342,'admin@yserf.org','::1',0,'2026-12-16 14:19:27'),(343,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:19:27'),(344,'donor@yserf.org','::1',0,'2026-12-16 14:19:27'),(345,'admin@yserf.org','::1',0,'2026-12-16 14:27:56'),(346,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:27:56'),(347,'donor@yserf.org','::1',0,'2026-12-16 14:27:56'),(348,'faculty@yserf.org','::1',0,'2026-12-16 14:27:57'),(349,'accounts@yserf.org','::1',0,'2026-12-16 14:27:57'),(350,'hod@yserf.org','::1',0,'2026-12-16 14:27:57'),(351,'founder@yserf.org','::1',0,'2026-12-16 14:27:57'),(352,'trustee@yserf.org','::1',0,'2026-12-16 14:27:57'),(353,'institution@yserf.org','::1',0,'2026-12-16 14:27:57'),(354,'office@yserf.org','::1',0,'2026-12-16 14:27:57'),(355,'admissions@yserf.org','::1',0,'2026-12-16 14:27:58'),(356,'volunteer@yserf.org','::1',0,'2026-12-16 14:27:58'),(357,'meera.nair@yserf-scholar.org','::1',0,'2026-12-16 14:27:58'),(358,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:27:58'),(359,'office@yserf.org','::1',0,'2026-12-16 14:27:58'),(360,'admin@yserf.org','::1',0,'2026-12-16 14:27:59'),(361,'admin@yserf.org','::1',0,'2026-12-16 14:39:34'),(362,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:39:34'),(363,'donor@yserf.org','::1',0,'2026-12-16 14:39:34'),(364,'faculty@yserf.org','::1',0,'2026-12-16 14:39:34'),(365,'accounts@yserf.org','::1',0,'2026-12-16 14:39:34'),(366,'hod@yserf.org','::1',0,'2026-12-16 14:39:34'),(367,'founder@yserf.org','::1',0,'2026-12-16 14:39:34'),(368,'trustee@yserf.org','::1',0,'2026-12-16 14:39:35'),(369,'institution@yserf.org','::1',0,'2026-12-16 14:39:35'),(370,'office@yserf.org','::1',0,'2026-12-16 14:39:35'),(371,'admissions@yserf.org','::1',0,'2026-12-16 14:39:35'),(372,'volunteer@yserf.org','::1',0,'2026-12-16 14:39:35'),(373,'meera.nair@yserf-scholar.org','::1',0,'2026-12-16 14:39:35'),(374,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:39:35'),(375,'office@yserf.org','::1',0,'2026-12-16 14:39:36'),(376,'admin@yserf.org','::1',0,'2026-12-16 14:39:36'),(377,'admin@yserf.org','::1',0,'2026-12-16 14:43:33'),(378,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:43:33'),(379,'donor@yserf.org','::1',0,'2026-12-16 14:43:33'),(380,'faculty@yserf.org','::1',0,'2026-12-16 14:43:33'),(381,'accounts@yserf.org','::1',0,'2026-12-16 14:43:33'),(382,'hod@yserf.org','::1',0,'2026-12-16 14:43:33'),(383,'founder@yserf.org','::1',0,'2026-12-16 14:43:34'),(384,'trustee@yserf.org','::1',0,'2026-12-16 14:43:34'),(385,'institution@yserf.org','::1',0,'2026-12-16 14:43:34'),(386,'office@yserf.org','::1',0,'2026-12-16 14:43:34'),(387,'admissions@yserf.org','::1',0,'2026-12-16 14:43:34'),(388,'volunteer@yserf.org','::1',0,'2026-12-16 14:43:34'),(389,'meera.nair@yserf-scholar.org','::1',0,'2026-12-16 14:43:34'),(390,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:43:35'),(391,'office@yserf.org','::1',0,'2026-12-16 14:43:35'),(392,'admin@yserf.org','::1',0,'2026-12-16 14:43:35'),(393,'admin@yserf.org','::1',0,'2026-12-16 14:44:53'),(394,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 14:44:53'),(395,'donor@yserf.org','::1',0,'2026-12-16 14:44:53'),(396,'admin@yserf.org','::1',1,'2026-12-16 15:58:12'),(397,'admin@yserf.org','::1',0,'2026-12-16 15:58:22'),(398,'admin@yserf.org','::1',0,'2026-12-16 15:58:52'),(399,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 15:58:52'),(400,'donor@yserf.org','::1',0,'2026-12-16 15:58:52'),(401,'faculty@yserf.org','::1',0,'2026-12-16 15:58:52'),(402,'accounts@yserf.org','::1',0,'2026-12-16 15:58:53'),(403,'hod@yserf.org','::1',0,'2026-12-16 15:58:53'),(404,'founder@yserf.org','::1',0,'2026-12-16 15:58:53'),(405,'trustee@yserf.org','::1',0,'2026-12-16 15:58:54'),(406,'institution@yserf.org','::1',0,'2026-12-16 15:58:54'),(407,'office@yserf.org','::1',0,'2026-12-16 15:58:54'),(408,'admissions@yserf.org','::1',0,'2026-12-16 15:58:54'),(409,'volunteer@yserf.org','::1',0,'2026-12-16 15:58:55'),(410,'meera.nair@yserf-scholar.org','::1',0,'2026-12-16 15:58:55'),(411,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 15:58:55'),(412,'office@yserf.org','::1',0,'2026-12-16 15:58:56'),(413,'admin@yserf.org','::1',0,'2026-12-16 15:58:56'),(414,'admin@yserf.org','::1',0,'2026-12-16 16:00:03'),(415,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 16:00:03'),(416,'donor@yserf.org','::1',0,'2026-12-16 16:00:03'),(417,'faculty@yserf.org','::1',0,'2026-12-16 16:00:04'),(418,'accounts@yserf.org','::1',0,'2026-12-16 16:00:04'),(419,'hod@yserf.org','::1',0,'2026-12-16 16:00:05'),(420,'founder@yserf.org','::1',0,'2026-12-16 16:00:05'),(421,'trustee@yserf.org','::1',0,'2026-12-16 16:00:05'),(422,'institution@yserf.org','::1',0,'2026-12-16 16:00:05'),(423,'office@yserf.org','::1',0,'2026-12-16 16:00:06'),(424,'admissions@yserf.org','::1',0,'2026-12-16 16:00:06'),(425,'volunteer@yserf.org','::1',0,'2026-12-16 16:00:06'),(426,'meera.nair@yserf-scholar.org','::1',0,'2026-12-16 16:00:06'),(427,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 16:00:07'),(428,'office@yserf.org','::1',0,'2026-12-16 16:00:07'),(429,'admin@yserf.org','::1',0,'2026-12-16 16:00:08'),(430,'admin@yserf.org','::1',0,'2026-12-16 16:05:07'),(431,'aarav.s@yserf-scholar.org','::1',0,'2026-12-16 16:05:08'),(432,'admin@yserf.org','::1',0,'2026-12-17 13:46:12'),(433,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 13:46:12'),(434,'donor@yserf.org','::1',0,'2026-12-17 13:46:12'),(435,'faculty@yserf.org','::1',0,'2026-12-17 13:46:13'),(436,'accounts@yserf.org','::1',0,'2026-12-17 13:46:13'),(437,'hod@yserf.org','::1',0,'2026-12-17 13:46:13'),(438,'founder@yserf.org','::1',0,'2026-12-17 13:46:13'),(439,'trustee@yserf.org','::1',0,'2026-12-17 13:46:13'),(440,'institution@yserf.org','::1',0,'2026-12-17 13:46:13'),(441,'office@yserf.org','::1',0,'2026-12-17 13:46:14'),(442,'admissions@yserf.org','::1',0,'2026-12-17 13:46:14'),(443,'volunteer@yserf.org','::1',0,'2026-12-17 13:46:14'),(444,'meera.nair@yserf-scholar.org','::1',0,'2026-12-17 13:46:14'),(445,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 13:46:14'),(446,'office@yserf.org','::1',0,'2026-12-17 13:46:14'),(447,'admin@yserf.org','::1',0,'2026-12-17 13:46:15'),(448,'admin@yserf.org','::1',0,'2026-12-17 13:54:19'),(449,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 13:54:19'),(450,'donor@yserf.org','::1',0,'2026-12-17 13:54:19'),(451,'faculty@yserf.org','::1',0,'2026-12-17 13:54:19'),(452,'accounts@yserf.org','::1',0,'2026-12-17 13:54:19'),(453,'hod@yserf.org','::1',0,'2026-12-17 13:54:19'),(454,'founder@yserf.org','::1',0,'2026-12-17 13:54:20'),(455,'trustee@yserf.org','::1',0,'2026-12-17 13:54:20'),(456,'institution@yserf.org','::1',0,'2026-12-17 13:54:20'),(457,'office@yserf.org','::1',0,'2026-12-17 13:54:20'),(458,'admissions@yserf.org','::1',0,'2026-12-17 13:54:20'),(459,'volunteer@yserf.org','::1',0,'2026-12-17 13:54:20'),(460,'meera.nair@yserf-scholar.org','::1',0,'2026-12-17 13:54:21'),(461,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 13:54:21'),(462,'office@yserf.org','::1',0,'2026-12-17 13:54:21'),(463,'admin@yserf.org','::1',0,'2026-12-17 13:54:21'),(464,'admin@yserf.org','::1',0,'2026-12-17 14:38:40'),(465,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 14:38:40'),(466,'donor@yserf.org','::1',0,'2026-12-17 14:38:40'),(467,'faculty@yserf.org','::1',0,'2026-12-17 14:38:40'),(468,'accounts@yserf.org','::1',0,'2026-12-17 14:38:40'),(469,'hod@yserf.org','::1',0,'2026-12-17 14:38:40'),(470,'founder@yserf.org','::1',0,'2026-12-17 14:38:41'),(471,'trustee@yserf.org','::1',0,'2026-12-17 14:38:41'),(472,'institution@yserf.org','::1',0,'2026-12-17 14:38:41'),(473,'office@yserf.org','::1',0,'2026-12-17 14:38:41'),(474,'admissions@yserf.org','::1',0,'2026-12-17 14:38:41'),(475,'volunteer@yserf.org','::1',0,'2026-12-17 14:38:41'),(476,'meera.nair@yserf-scholar.org','::1',0,'2026-12-17 14:38:41'),(477,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 14:38:42'),(478,'office@yserf.org','::1',0,'2026-12-17 14:38:42'),(479,'admin@yserf.org','::1',0,'2026-12-17 14:38:42'),(480,'admin@yserf.org','::1',0,'2026-12-17 14:47:16'),(481,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 14:47:16'),(482,'donor@yserf.org','::1',0,'2026-12-17 14:47:16'),(483,'faculty@yserf.org','::1',0,'2026-12-17 14:47:17'),(484,'accounts@yserf.org','::1',0,'2026-12-17 14:47:17'),(485,'hod@yserf.org','::1',0,'2026-12-17 14:47:17'),(486,'founder@yserf.org','::1',0,'2026-12-17 14:47:17'),(487,'trustee@yserf.org','::1',0,'2026-12-17 14:47:17'),(488,'institution@yserf.org','::1',0,'2026-12-17 14:47:17'),(489,'office@yserf.org','::1',0,'2026-12-17 14:47:17'),(490,'admissions@yserf.org','::1',0,'2026-12-17 14:47:18'),(491,'volunteer@yserf.org','::1',0,'2026-12-17 14:47:18'),(492,'meera.nair@yserf-scholar.org','::1',0,'2026-12-17 14:47:18'),(493,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 14:47:18'),(494,'office@yserf.org','::1',0,'2026-12-17 14:47:18'),(495,'admin@yserf.org','::1',0,'2026-12-17 14:47:18'),(496,'admin@yserf.org','::1',0,'2026-12-17 14:51:41'),(497,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 14:51:41'),(498,'donor@yserf.org','::1',0,'2026-12-17 14:51:41'),(499,'admin@yserf.org','::1',0,'2026-12-17 15:13:05'),(500,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 15:13:05'),(501,'donor@yserf.org','::1',0,'2026-12-17 15:13:05'),(502,'faculty@yserf.org','::1',0,'2026-12-17 15:13:05'),(503,'accounts@yserf.org','::1',0,'2026-12-17 15:13:05'),(504,'hod@yserf.org','::1',0,'2026-12-17 15:13:06'),(505,'founder@yserf.org','::1',0,'2026-12-17 15:13:06'),(506,'trustee@yserf.org','::1',0,'2026-12-17 15:13:06'),(507,'institution@yserf.org','::1',0,'2026-12-17 15:13:06'),(508,'office@yserf.org','::1',0,'2026-12-17 15:13:06'),(509,'admissions@yserf.org','::1',0,'2026-12-17 15:13:06'),(510,'volunteer@yserf.org','::1',0,'2026-12-17 15:13:07'),(511,'meera.nair@yserf-scholar.org','::1',0,'2026-12-17 15:13:07'),(512,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 15:13:07'),(513,'office@yserf.org','::1',0,'2026-12-17 15:13:07'),(514,'admin@yserf.org','::1',0,'2026-12-17 15:13:07'),(515,'admin@yserf.org','::1',0,'2026-12-17 15:14:07'),(516,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 15:14:07'),(517,'donor@yserf.org','::1',0,'2026-12-17 15:14:08'),(518,'faculty@yserf.org','::1',0,'2026-12-17 15:14:08'),(519,'accounts@yserf.org','::1',0,'2026-12-17 15:14:08'),(520,'hod@yserf.org','::1',0,'2026-12-17 15:14:08'),(521,'founder@yserf.org','::1',0,'2026-12-17 15:14:08'),(522,'trustee@yserf.org','::1',0,'2026-12-17 15:14:08'),(523,'institution@yserf.org','::1',0,'2026-12-17 15:14:09'),(524,'office@yserf.org','::1',0,'2026-12-17 15:14:09'),(525,'admissions@yserf.org','::1',0,'2026-12-17 15:14:09'),(526,'volunteer@yserf.org','::1',0,'2026-12-17 15:14:09'),(527,'meera.nair@yserf-scholar.org','::1',0,'2026-12-17 15:14:09'),(528,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 15:14:10'),(529,'office@yserf.org','::1',0,'2026-12-17 15:14:10'),(530,'admin@yserf.org','::1',0,'2026-12-17 15:14:10'),(531,'admin@yserf.org','::1',0,'2026-12-17 15:34:58'),(532,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 15:34:58'),(533,'donor@yserf.org','::1',0,'2026-12-17 15:34:58'),(534,'faculty@yserf.org','::1',0,'2026-12-17 15:34:58'),(535,'accounts@yserf.org','::1',0,'2026-12-17 15:34:59'),(536,'hod@yserf.org','::1',0,'2026-12-17 15:34:59'),(537,'founder@yserf.org','::1',0,'2026-12-17 15:34:59'),(538,'trustee@yserf.org','::1',0,'2026-12-17 15:34:59'),(539,'institution@yserf.org','::1',0,'2026-12-17 15:34:59'),(540,'office@yserf.org','::1',0,'2026-12-17 15:34:59'),(541,'admissions@yserf.org','::1',0,'2026-12-17 15:35:00'),(542,'volunteer@yserf.org','::1',0,'2026-12-17 15:35:00'),(543,'meera.nair@yserf-scholar.org','::1',0,'2026-12-17 15:35:00'),(544,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 15:35:00'),(545,'office@yserf.org','::1',0,'2026-12-17 15:35:00'),(546,'admin@yserf.org','::1',0,'2026-12-17 15:35:00'),(547,'admin@yserf.org','::1',0,'2026-12-17 15:43:45'),(548,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 15:43:45'),(549,'donor@yserf.org','::1',0,'2026-12-17 15:43:45'),(550,'faculty@yserf.org','::1',0,'2026-12-17 15:43:45'),(551,'accounts@yserf.org','::1',0,'2026-12-17 15:43:45'),(552,'hod@yserf.org','::1',0,'2026-12-17 15:43:46'),(553,'founder@yserf.org','::1',0,'2026-12-17 15:43:46'),(554,'trustee@yserf.org','::1',0,'2026-12-17 15:43:46'),(555,'institution@yserf.org','::1',0,'2026-12-17 15:43:46'),(556,'office@yserf.org','::1',0,'2026-12-17 15:43:46'),(557,'admissions@yserf.org','::1',0,'2026-12-17 15:43:46'),(558,'volunteer@yserf.org','::1',0,'2026-12-17 15:43:47'),(559,'meera.nair@yserf-scholar.org','::1',0,'2026-12-17 15:43:47'),(560,'aarav.s@yserf-scholar.org','::1',0,'2026-12-17 15:43:47'),(561,'office@yserf.org','::1',0,'2026-12-17 15:43:47'),(562,'admin@yserf.org','::1',0,'2026-12-17 15:43:47'),(563,'admin@yserf.org','::1',0,'2026-12-18 11:57:10'),(564,'aarav.s@yserf-scholar.org','::1',0,'2026-12-18 11:57:10'),(565,'donor@yserf.org','::1',0,'2026-12-18 11:57:10'),(566,'faculty@yserf.org','::1',0,'2026-12-18 11:57:10'),(567,'accounts@yserf.org','::1',0,'2026-12-18 11:57:11'),(568,'hod@yserf.org','::1',0,'2026-12-18 11:57:11'),(569,'founder@yserf.org','::1',0,'2026-12-18 11:57:11'),(570,'trustee@yserf.org','::1',0,'2026-12-18 11:57:11'),(571,'institution@yserf.org','::1',0,'2026-12-18 11:57:11'),(572,'office@yserf.org','::1',0,'2026-12-18 11:57:11'),(573,'admissions@yserf.org','::1',0,'2026-12-18 11:57:12'),(574,'volunteer@yserf.org','::1',0,'2026-12-18 11:57:12'),(575,'meera.nair@yserf-scholar.org','::1',0,'2026-12-18 11:57:12'),(576,'aarav.s@yserf-scholar.org','::1',0,'2026-12-18 11:57:12'),(577,'office@yserf.org','::1',0,'2026-12-18 11:57:12'),(578,'admin@yserf.org','::1',0,'2026-12-18 11:57:13'),(579,'admin@yserf.org','::1',0,'2026-12-18 12:04:42'),(580,'aarav.s@yserf-scholar.org','::1',0,'2026-12-18 12:04:42'),(581,'donor@yserf.org','::1',0,'2026-12-18 12:04:42'),(582,'faculty@yserf.org','::1',0,'2026-12-18 12:04:42'),(583,'accounts@yserf.org','::1',0,'2026-12-18 12:04:42'),(584,'hod@yserf.org','::1',0,'2026-12-18 12:04:43'),(585,'founder@yserf.org','::1',0,'2026-12-18 12:04:43'),(586,'trustee@yserf.org','::1',0,'2026-12-18 12:04:43'),(587,'institution@yserf.org','::1',0,'2026-12-18 12:04:43'),(588,'office@yserf.org','::1',0,'2026-12-18 12:04:43'),(589,'admissions@yserf.org','::1',0,'2026-12-18 12:04:43'),(590,'volunteer@yserf.org','::1',0,'2026-12-18 12:04:43'),(591,'meera.nair@yserf-scholar.org','::1',0,'2026-12-18 12:04:44'),(592,'aarav.s@yserf-scholar.org','::1',0,'2026-12-18 12:04:44'),(593,'office@yserf.org','::1',0,'2026-12-18 12:04:44'),(594,'admin@yserf.org','::1',0,'2026-12-18 12:04:44'),(595,'admin@yserf.org','::1',0,'2026-12-21 12:20:11'),(596,'aarav.s@yserf-scholar.org','::1',0,'2026-12-21 12:20:11'),(597,'donor@yserf.org','::1',0,'2026-12-21 12:20:11'),(598,'faculty@yserf.org','::1',0,'2026-12-21 12:20:11'),(599,'accounts@yserf.org','::1',0,'2026-12-21 12:20:11'),(600,'hod@yserf.org','::1',0,'2026-12-21 12:20:12'),(601,'founder@yserf.org','::1',0,'2026-12-21 12:20:12'),(602,'trustee@yserf.org','::1',0,'2026-12-21 12:20:12'),(603,'institution@yserf.org','::1',0,'2026-12-21 12:20:12'),(604,'office@yserf.org','::1',0,'2026-12-21 12:20:12'),(605,'admissions@yserf.org','::1',0,'2026-12-21 12:20:12'),(606,'volunteer@yserf.org','::1',0,'2026-12-21 12:20:12'),(607,'meera.nair@yserf-scholar.org','::1',0,'2026-12-21 12:20:13'),(608,'aarav.s@yserf-scholar.org','::1',0,'2026-12-21 12:20:13'),(609,'office@yserf.org','::1',0,'2026-12-21 12:20:13'),(610,'admin@yserf.org','::1',0,'2026-12-21 12:20:13'),(611,'admin@yserf.org','::1',0,'2026-12-23 13:38:08'),(612,'aarav.s@yserf-scholar.org','::1',0,'2026-12-23 13:38:08'),(613,'donor@yserf.org','::1',0,'2026-12-23 13:38:08'),(614,'faculty@yserf.org','::1',0,'2026-12-23 13:38:08'),(615,'accounts@yserf.org','::1',0,'2026-12-23 13:38:08'),(616,'hod@yserf.org','::1',0,'2026-12-23 13:38:08'),(617,'founder@yserf.org','::1',0,'2026-12-23 13:38:09'),(618,'trustee@yserf.org','::1',0,'2026-12-23 13:38:09'),(619,'institution@yserf.org','::1',0,'2026-12-23 13:38:09'),(620,'office@yserf.org','::1',0,'2026-12-23 13:38:09'),(621,'admissions@yserf.org','::1',0,'2026-12-23 13:38:09'),(622,'volunteer@yserf.org','::1',0,'2026-12-23 13:38:09'),(623,'meera.nair@yserf-scholar.org','::1',0,'2026-12-23 13:38:09'),(624,'aarav.s@yserf-scholar.org','::1',0,'2026-12-23 13:38:10'),(625,'office@yserf.org','::1',0,'2026-12-23 13:38:10'),(626,'admin@yserf.org','::1',0,'2026-12-23 13:38:10'),(627,'admin@yserf.org','::1',0,'2026-12-23 13:46:23'),(628,'aarav.s@yserf-scholar.org','::1',0,'2026-12-23 13:46:23'),(629,'donor@yserf.org','::1',0,'2026-12-23 13:46:24'),(630,'faculty@yserf.org','::1',0,'2026-12-23 13:46:24'),(631,'accounts@yserf.org','::1',0,'2026-12-23 13:46:24'),(632,'hod@yserf.org','::1',0,'2026-12-23 13:46:24'),(633,'founder@yserf.org','::1',0,'2026-12-23 13:46:24'),(634,'trustee@yserf.org','::1',0,'2026-12-23 13:46:25'),(635,'institution@yserf.org','::1',0,'2026-12-23 13:46:25'),(636,'office@yserf.org','::1',0,'2026-12-23 13:46:25'),(637,'admissions@yserf.org','::1',0,'2026-12-23 13:46:25'),(638,'volunteer@yserf.org','::1',0,'2026-12-23 13:46:25'),(639,'meera.nair@yserf-scholar.org','::1',0,'2026-12-23 13:46:26'),(640,'aarav.s@yserf-scholar.org','::1',0,'2026-12-23 13:46:26'),(641,'office@yserf.org','::1',0,'2026-12-23 13:46:26'),(642,'admin@yserf.org','::1',0,'2026-12-23 13:46:26'),(643,'admin@yserf.org','::1',0,'2026-12-23 13:47:57'),(644,'aarav.s@yserf-scholar.org','::1',0,'2026-12-23 13:47:58'),(645,'donor@yserf.org','::1',0,'2026-12-23 13:47:58'),(646,'admin@yserf.org','::1',0,'2026-12-23 13:57:22'),(647,'aarav.s@yserf-scholar.org','::1',0,'2026-12-23 13:57:22'),(648,'donor@yserf.org','::1',0,'2026-12-23 13:57:22'),(649,'faculty@yserf.org','::1',0,'2026-12-23 13:57:22'),(650,'accounts@yserf.org','::1',0,'2026-12-23 13:57:23'),(651,'hod@yserf.org','::1',0,'2026-12-23 13:57:23'),(652,'founder@yserf.org','::1',0,'2026-12-23 13:57:23'),(653,'trustee@yserf.org','::1',0,'2026-12-23 13:57:23'),(654,'institution@yserf.org','::1',0,'2026-12-23 13:57:23'),(655,'office@yserf.org','::1',0,'2026-12-23 13:57:23'),(656,'admissions@yserf.org','::1',0,'2026-12-23 13:57:23'),(657,'volunteer@yserf.org','::1',0,'2026-12-23 13:57:24'),(658,'meera.nair@yserf-scholar.org','::1',0,'2026-12-23 13:57:24'),(659,'aarav.s@yserf-scholar.org','::1',0,'2026-12-23 13:57:24'),(660,'office@yserf.org','::1',0,'2026-12-23 13:57:24'),(661,'admin@yserf.org','::1',0,'2026-12-23 13:57:24');
/*!40000 ALTER TABLE `login_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_library`
--

DROP TABLE IF EXISTS `media_library`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `media_library` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title_en` varchar(190) NOT NULL,
  `title_hi` varchar(190) DEFAULT NULL,
  `alt_text_en` varchar(255) NOT NULL,
  `alt_text_hi` varchar(255) DEFAULT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'general',
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(80) NOT NULL DEFAULT 'image/webp',
  `file_size` int(10) unsigned NOT NULL DEFAULT 0,
  `uploaded_by` bigint(20) unsigned DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `file_path` (`file_path`),
  KEY `idx_media_cat` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_library`
--

LOCK TABLES `media_library` WRITE;
/*!40000 ALTER TABLE `media_library` DISABLE KEYS */;
INSERT INTO `media_library` VALUES (1,'YSERF Official Crest','YSERF आधिकारिक प्रतीक चिह्न','YSERF Official Crest','YSERF आधिकारिक प्रतीक चिह्न','branding','assets/images/logo/yserf-crest.webp','image/webp',86514,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(2,'YSERF Campus Hero Banner','YSERF परिसर मुख्य बैनर','YSERF Educational and Research Campus','YSERF शैक्षणिक एवं अनुसंधान परिसर','hero','assets/images/hero/education-banner.webp','image/webp',197426,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(3,'Foundation Library Atrium','फाउंडेशन पुस्तकालय कक्ष','YSERF Foundation Library Atrium','YSERF पुस्तकालय कक्ष','about','assets/images/about/foundation-library.webp','image/webp',138122,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(4,'Education Classroom','शिक्षा कक्ष','Modern Smart Classroom at YSERF','YSERF आधुनिक कक्षा','departments','assets/images/departments/education.webp','image/webp',61232,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(5,'Research Laboratory','अनुसंधान प्रयोगशाला','YSERF Scientific and Data Research Lab','YSERF अनुसंधान प्रयोगशाला','research','assets/images/research/research-lab.webp','image/webp',63880,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(6,'Skill Development Workshop','कौशल विकास कार्यशाला','Vocational and Skill Training Workshop','व्यावसायिक कौशल प्रशिक्षण कार्यशाला','departments','assets/images/departments/skill.webp','image/webp',89256,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(7,'Community Health Station','सामुदायिक स्वास्थ्य केंद्र','Preventive Community Health Screening','सामुदायिक स्वास्थ्य जांच शिविर','ngo','assets/images/ngo/community-health.webp','image/webp',166638,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(8,'Green India Nursery','हरित भारत पौधशाला','Environmental Conservation Sapling Nursery','पर्यावरण संरक्षण पौधशाला','ngo','assets/images/ngo/green-india.webp','image/webp',208862,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(9,'Rural Literacy Hub','ग्रामीण डिजिटल साक्षरता केंद्र','Rural Digital Literacy Learning Hub','ग्रामीण डिजिटल शिक्षण केंद्र','ngo','assets/images/ngo/rural-literacy.webp','image/webp',107236,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(10,'Community Welfare Drive','सामुदायिक कल्याण अभियान','Social Welfare Relief Distribution','सामुदायिक कल्याण सहायता वितरण','ngo','assets/images/ngo/community-development.webp','image/webp',154832,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(11,'Programming & AI Lab','प्रोग्रामिंग एवं एआई लैब','Computer Programming and AI Studio','कंप्यूटर प्रोग्रामिंग एवं एआई प्रयोगशाला','courses','assets/images/courses/programming-lab.webp','image/webp',47962,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(12,'IT Classroom','कंप्यूटर कक्षा','IT and Office Productivity Classroom','आईटी एवं ऑफिस कंप्यूटर कक्ष','courses','assets/images/courses/it-classroom.webp','image/webp',61232,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(13,'FDP & Conference Auditorium','एफडीपी एवं सम्मेलन सभागार','Academic Conference and FDP Hall','शैक्षणिक सम्मेलन एवं एफडीपी सभागार','events','assets/images/events/conference-fdp.webp','image/webp',60592,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(14,'Awards & Recognition Trophy','पुरस्कार एवं सम्मान ट्रॉफी','YSERF Awards Trophy and Medallion','YSERF पुरस्कार एवं सम्मान','awards','assets/images/awards/awards-ceremony.webp','image/webp',59456,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(15,'Indian Culture & Heritage Courtyard','भारतीय संस्कृति एवं विरासत प्रांगण','Heritage, Yoga and Indian Knowledge Systems Courtyard','भारतीय संस्कृति एवं योग प्रांगण','institutions','assets/images/institutions/heritage-culture.webp','image/webp',172060,NULL,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(16,'Founder Portrait — Mr. Shubham Sachan','संस्थापक — श्री शुभम सचान','Mr. Shubham Sachan, Founder of YSERF','श्री शुभम सचान, संस्थापक','leadership','assets/images/leadership/shubham-sachan.webp','image/webp',0,NULL,1,'2026-12-14 17:33:31','2026-12-14 17:33:31'),(17,'Head of IT & Media — Aakash Pandey','आईटी एवं मीडिया प्रमुख — आकाश पाण्डेय','Aakash Pandey, Head of IT & Media at YSERF','आकाश पाण्डेय, आईटी एवं मीडिया प्रमुख','leadership','assets/images/leadership/aakash-pandey.webp','image/webp',0,NULL,1,'2026-12-14 17:33:31','2026-12-14 17:33:31'),(18,'Tribal Welfare Village Initiative','जनजातीय एवं ग्रामीण कल्याण','Community outreach in rural village India','ग्रामीण समुदाय पहल','departments','assets/images/departments/tribal.webp','image/webp',0,NULL,1,'2026-12-14 17:33:31','2026-12-14 17:33:31'),(19,'Sustainable Solar Entrepreneurship','उद्यमिता एवं हरित ऊर्जा','Clean solar entrepreneurship infrastructure','स्वच्छ सौर उद्यमिता','departments','assets/images/departments/entrepreneurship.webp','image/webp',0,NULL,1,'2026-12-14 17:33:31','2026-12-14 17:33:31'),(20,'Foundational Classroom Learning & Literacy','बुनियादी कक्षा शिक्षण एवं साक्षरता सत्र','Guided classroom instruction fostering reading habits, numeracy, and confident student participation.','विद्यार्थियों में पठन, गणितीय समझ और आत्मविश्वास विकसित करने वाला कक्षा शिक्षण सत्र।','gallery','assets/images/gallery/classroom-session.webp','image/webp',96962,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(21,'Rural & Tribal Courtyard Learning Circle','ग्रामीण एवं जनजातीय क्षेत्र खुला शिक्षण केंद्र','Community volunteer mentors guiding first-generation rural learners with slates and primers in village courtyards.','ग्रामीण परिवेश में स्वयंसेवी शिक्षकों द्वारा बच्चों को स्लेट और पुस्तिकाओं के माध्यम से निःशुल्क बुनियादी शिक्षा।','gallery','assets/images/gallery/tribal-education-circle.webp','image/webp',261426,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(22,'Student Learning Kits & Guided Study Drive','विद्यार्थी शिक्षण सामग्री वितरण एवं अध्ययन पहल','Supporting young school learners with essential notebooks, study workbooks, and collaborative classroom exercises.','स्कूली बच्चों को अभ्यास पुस्तिकाएँ, लेखन सामग्री और सहभागी शिक्षण सहायता उपलब्ध कराना।','gallery','assets/images/gallery/children-learning-kit.webp','image/webp',140886,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(23,'Preventive Healthcare & Village Checkup Camp','निवारक स्वास्थ्य जांच एवं ग्रामीण चिकित्सा शिविर','Accessible primary health screening, maternal consultation, and hygiene awareness outreach for underserved families.','वंचित ग्रामीण परिवारों के लिए प्राथमिक स्वास्थ्य परीक्षण, मातृ परामर्श और स्वच्छता जागरूकता शिविर।','gallery','assets/images/gallery/health-awareness-camp.webp','image/webp',267160,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(24,'Maternal & Child Nutrition Awareness Workshop','मातृ एवं शिशु पोषण जागरूकता कार्यशाला','Interactive village counselling promoting balanced local diets, clean drinking water, and preventive family care.','ग्रामीण माताओं को संतुलित स्थानीय आहार, स्वच्छ पेयजल और निवारक स्वास्थ्य देखभाल की व्यावहारिक जानकारी।','gallery','assets/images/gallery/maternal-nutrition-camp.webp','image/webp',258172,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(25,'Women Livelihood & Tailoring Skill Workshop','महिला आजीविका एवं सिलाई कौशल प्रशिक्षण कार्यशाला','Hands-on garment crafting and tailoring training designed to strengthen women self-help groups and economic independence.','महिलाओं को सिलाई और परिधान निर्माण का व्यावहारिक प्रशिक्षण देकर आत्मनिर्भर आजीविका से जोड़ने की पहल।','gallery','assets/images/gallery/women-tailoring-empowerment.webp','image/webp',189782,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(26,'Green Corridor Sapling Plantation Initiative','हरित गलियारा वृक्षारोपण एवं पर्यावरण संरक्षण अभियान','Youth volunteers and local residents planting native saplings to strengthen rural shade cover and ecological stewardship.','ग्रामीण विद्यालय परिसरों और सामुदायिक भूमि पर युवाओं व नागरिकों द्वारा देशी पौधों का रोपण एवं संरक्षण।','gallery','assets/images/gallery/tree-plantation-drive.webp','image/webp',295852,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(27,'Volunteer Mobilisation & Village Development Dialogue','स्वयंसेवक सहभागिता एवं ग्राम विकास संवाद','Dedicated youth volunteers coordinating literacy schedules and hygiene outreach alongside village community members.','ग्रामीण नागरिकों के साथ मिलकर साक्षरता, स्वच्छता और सामुदायिक सहायता योजनाओं की रूपरेखा तैयार करते स्वयंसेवक।','gallery','assets/images/gallery/volunteer-community-rally.webp','image/webp',237840,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(28,'Seasonal Care Kits & Community Assistance Drive','शीतकालीन कंबल एवं सामुदायिक सहायता वितरण अभियान','Extending warm seasonal essentials and essential household nutrition support with dignity to elderly villagers and families.','वरिष्ठ नागरिकों और जरूरतमंद ग्रामीण परिवारों तक सम्मानपूर्वक शीतकालीन सहायता और आवश्यक सामग्री पहुँचाना।','gallery','assets/images/gallery/winter-relief-distribution.webp','image/webp',230128,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(29,'Collaborative Academic Research & Library Study','सहयोगी शैक्षणिक अनुसंधान एवं पुस्तकालय अध्ययन सत्र','Faculty mentors and scholars reviewing empirical studies, field data, and policy frameworks together.','प्राध्यापकों और शोधार्थियों द्वारा शैक्षणिक शोध-पत्रों, क्षेत्रीय आंकड़ों और नीतिगत रूपरेखा का संयुक्त अध्ययन।','gallery','assets/images/gallery/research-seminar-workshop.webp','image/webp',154312,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(30,'Educational Symposium & Knowledge Exchange','शैक्षणिक संगोष्ठी एवं ज्ञान-विनिमय सत्र','Interactive conference discussions bringing educators, practitioners, and learners together on inclusive pedagogy.','समावेशी शिक्षण विधियों और शैक्षणिक गुणवत्ता पर शिक्षकों व शोधकर्ताओं का संवादात्मक सम्मेलन।','gallery','assets/images/gallery/academic-symposium.webp','image/webp',54406,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04'),(31,'Cultural Heritage & Regional Values Gathering','सांस्कृतिक धरोहर एवं क्षेत्रीय मूल्यों का संवाद मंच','Celebrating Indian cultural traditions and community unity across Uttar Pradesh heritage learning spaces.','उत्तर प्रदेश की समृद्ध सांस्कृतिक परंपराओं, लोक मूल्यों और सामुदायिक एकता का उत्सव।','gallery','assets/images/gallery/heritage-courtyard.webp','image/webp',118472,NULL,1,'2026-12-17 15:42:04','2026-12-17 15:42:04');
/*!40000 ALTER TABLE `media_library` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `navigation_items`
--

DROP TABLE IF EXISTS `navigation_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `navigation_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `menu_location` varchar(40) NOT NULL DEFAULT 'public_sidebar',
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `item_key` varchar(80) NOT NULL,
  `label_en` varchar(150) NOT NULL,
  `label_hi` varchar(150) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `icon` varchar(80) NOT NULL DEFAULT 'bi-link-45deg',
  `permission_code` varchar(100) DEFAULT NULL,
  `is_external` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 100,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nav_loc_key` (`menu_location`,`item_key`),
  KEY `idx_nav_order` (`menu_location`,`is_active`,`sort_order`),
  KEY `fk_nav_parent` (`parent_id`),
  CONSTRAINT `fk_nav_parent` FOREIGN KEY (`parent_id`) REFERENCES `navigation_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `navigation_items`
--

LOCK TABLES `navigation_items` WRITE;
/*!40000 ALTER TABLE `navigation_items` DISABLE KEYS */;
INSERT INTO `navigation_items` VALUES (1,'public_sidebar',NULL,'grp_foundation','Foundation','फाउंडेशन',NULL,'bi-bank2',NULL,0,1,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(2,'public_sidebar',1,'home','Home','मुख्य पृष्ठ','index.php?page=home','bi-house-door-fill',NULL,0,1,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(3,'public_sidebar',1,'about','About YSERF','YSERF परिचय','index.php?page=about','bi-info-circle-fill',NULL,0,1,2,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(4,'public_sidebar',1,'vision','Vision, Mission & Motto','दृष्टि, लक्ष्य एवं उद्देश्य','index.php?page=vision','bi-bullseye',NULL,0,1,3,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(5,'public_sidebar',1,'leadership','Trustees & Leadership','न्यासी एवं नेतृत्व','index.php?page=leadership','bi-person-badge-fill',NULL,0,1,4,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(6,'public_sidebar',NULL,'grp_academics','Academics & Institutions','शिक्षा एवं संस्थान',NULL,'bi-mortarboard-fill',NULL,0,1,2,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(7,'public_sidebar',6,'departments','Departments (13)','13 विभाग','index.php?page=departments','bi-diagram-3-fill',NULL,0,1,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(8,'public_sidebar',6,'institutions','Institutions & Wings','संस्थान एवं प्रकोष्ठ','index.php?page=institutions','bi-buildings-fill',NULL,0,1,2,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(9,'public_sidebar',6,'courses','Courses & Programs (73)','73 पाठ्यक्रम','index.php?page=courses','bi-book-half',NULL,0,1,3,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(10,'public_sidebar',6,'admissions','Student & Admission','प्रवेश आवेदन','index.php?page=admissions','bi-door-open-fill',NULL,0,1,4,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(11,'public_sidebar',NULL,'grp_research','Research & Recognition','अनुसंधान एवं सम्मान',NULL,'bi-journal-richtext',NULL,0,1,3,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(12,'public_sidebar',11,'research','Research & Publications','अनुसंधान एवं प्रकाशन','index.php?page=research','bi-journals',NULL,0,1,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(13,'public_sidebar',11,'events','FDPs, Events & Conferences','एफडीपी एवं सम्मेलन','index.php?page=events','bi-calendar-event-fill',NULL,0,1,2,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(14,'public_sidebar',11,'awards','Awards & Fellowships','पुरस्कार एवं फ़ेलोशिप','index.php?page=awards','bi-trophy-fill',NULL,0,1,3,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(15,'public_sidebar',NULL,'grp_welfare','Social Impact & Media','समाज कल्याण एवं मीडिया',NULL,'bi-heart-pulse-fill',NULL,0,1,4,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(16,'public_sidebar',15,'ngo','NGO & Social Welfare','एनजीओ एवं समाज कल्याण','index.php?page=ngo','bi-people-fill',NULL,0,1,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(17,'public_sidebar',15,'gallery','News & Gallery','समाचार एवं गैलरी','index.php?page=gallery','bi-images',NULL,0,1,2,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(18,'public_sidebar',NULL,'grp_services','Verification & Governance','सत्यापन एवं नीतियाँ',NULL,'bi-shield-check',NULL,0,1,5,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(19,'public_sidebar',18,'verify','Certificate Verification','प्रमाणपत्र सत्यापन','index.php?page=verify','bi-qr-code-scan',NULL,0,1,1,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(20,'public_sidebar',18,'contact','Contact Us','संपर्क करें','index.php?page=contact','bi-envelope-fill',NULL,0,1,2,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(21,'public_sidebar',18,'policies','Policies & Legal','नीतियाँ एवं विधिक','index.php?page=policies','bi-file-lock2-fill',NULL,0,1,3,'2026-12-12 20:04:13','2026-12-12 20:04:13');
/*!40000 ALTER TABLE `navigation_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ngo_activities`
--

DROP TABLE IF EXISTS `ngo_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ngo_activities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) unsigned NOT NULL,
  `title` varchar(190) NOT NULL,
  `activity_date` date NOT NULL,
  `location` varchar(190) DEFAULT NULL,
  `participants_count` int(10) unsigned NOT NULL DEFAULT 0,
  `summary` text DEFAULT NULL,
  `reported_by` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'verified',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_ngo_act_proj` (`project_id`),
  CONSTRAINT `fk_ngo_act_proj` FOREIGN KEY (`project_id`) REFERENCES `ngo_projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ngo_activities`
--

LOCK TABLES `ngo_activities` WRITE;
/*!40000 ALTER TABLE `ngo_activities` DISABLE KEYS */;
INSERT INTO `ngo_activities` VALUES (1,1,'Weekend Digital Skills & Spoken English Camp','2026-11-28','Bawan Gram Panchayat Hub',65,'Conducted hands-on MS Office and internet safety orientation for rural youth.',11,'verified','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `ngo_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ngo_beneficiaries`
--

DROP TABLE IF EXISTS `ngo_beneficiaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ngo_beneficiaries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) unsigned NOT NULL,
  `beneficiary_code` varchar(60) NOT NULL,
  `name_masked` varchar(120) NOT NULL,
  `district` varchar(120) DEFAULT NULL,
  `category` varchar(80) DEFAULT NULL,
  `support_type` varchar(150) DEFAULT NULL,
  `consent_on_file` tinyint(1) NOT NULL DEFAULT 1,
  `recorded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `beneficiary_code` (`beneficiary_code`),
  KEY `fk_ngo_ben_proj` (`project_id`),
  CONSTRAINT `fk_ngo_ben_proj` FOREIGN KEY (`project_id`) REFERENCES `ngo_projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ngo_beneficiaries`
--

LOCK TABLES `ngo_beneficiaries` WRITE;
/*!40000 ALTER TABLE `ngo_beneficiaries` DISABLE KEYS */;
/*!40000 ALTER TABLE `ngo_beneficiaries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ngo_projects`
--

DROP TABLE IF EXISTS `ngo_projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ngo_projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(60) NOT NULL,
  `title_en` varchar(190) NOT NULL,
  `title_hi` varchar(190) DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `location` varchar(190) NOT NULL,
  `description_en` text DEFAULT NULL,
  `description_hi` text DEFAULT NULL,
  `budget` decimal(14,2) NOT NULL DEFAULT 0.00,
  `spent` decimal(14,2) NOT NULL DEFAULT 0.00,
  `beneficiaries_target` int(10) unsigned NOT NULL DEFAULT 0,
  `beneficiaries_reached` int(10) unsigned NOT NULL DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'active',
  `start_date` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ngo_projects`
--

LOCK TABLES `ngo_projects` WRITE;
/*!40000 ALTER TABLE `ngo_projects` DISABLE KEYS */;
INSERT INTO `ngo_projects` VALUES (1,'NGO-PRJ-01','Rural Digital Literacy & Bridge Learning Hubs','ग्रामीण डिजिटल साक्षरता एवं सेतु शिक्षण केंद्र',1,'18 Gram Panchayats, Kanpur Nagar','Equipping rural youth and school students with foundational computing, digital literacy, and academic mentorship.','ग्रामीण युवाओं और स्कूली विद्यार्थियों को बुनियादी कंप्यूटर ज्ञान, डिजिटल साक्षरता और शैक्षणिक मार्गदर्शन प्रदान कर सशक्त बनाना।',450000.00,285000.00,800,640,'assets/images/ngo/rural-literacy.webp','active','2026-07-01','2026-12-12 20:04:12'),(2,'NGO-PRJ-02','Open Community Health & Nutrition Screening','सामुदायिक स्वास्थ्य एवं पोषण जांच शिविर',5,'District Welfare Cluster','Preventive maternal-child health screening, hygiene education, and nutrition awareness across underserved clusters.','वंचित और ग्रामीण क्षेत्रों में मातृ एवं शिशु स्वास्थ्य जांच, स्वच्छता जागरूकता तथा पोषण संबंधी निवारक स्वास्थ्य सेवाएँ प्रदान करना।',350000.00,210000.00,1500,1150,'assets/images/ngo/community-health.webp','active','2026-08-15','2026-12-12 20:04:12'),(3,'NGO-PRJ-03','Green India Sapling & Water Conservation Drive','हरित भारत वृक्षारोपण एवं जल संरक्षण अभियान',7,'Ghatampur & Koriyan Cluster','Community sapling plantation, rainwater harvesting awareness, and village eco-clubs.','सामुदायिक वृक्षारोपण, वर्षा जल संचयन जागरूकता और ग्राम स्तरीय पर्यावरण क्लबों के माध्यम से हरित संरक्षण को बढ़ावा देना।',220000.00,145000.00,1000,720,'assets/images/ngo/green-india.webp','active','2026-09-01','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `ngo_projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_outbox`
--

DROP TABLE IF EXISTS `notification_outbox`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notification_outbox` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_key` varchar(80) NOT NULL,
  `channel` enum('email','sms','whatsapp','in_app') NOT NULL DEFAULT 'in_app',
  `recipient_user_id` bigint(20) unsigned DEFAULT NULL,
  `recipient_contact` varchar(190) DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `status` enum('queued','deferred','sent','failed') NOT NULL DEFAULT 'deferred',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_no_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_outbox`
--

LOCK TABLES `notification_outbox` WRITE;
/*!40000 ALTER TABLE `notification_outbox` DISABLE KEYS */;
/*!40000 ALTER TABLE `notification_outbox` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `org_settings`
--

DROP TABLE IF EXISTS `org_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `org_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(60) NOT NULL DEFAULT 'general',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `org_settings`
--

LOCK TABLES `org_settings` WRITE;
/*!40000 ALTER TABLE `org_settings` DISABLE KEYS */;
INSERT INTO `org_settings` VALUES ('academic_session','2026-27','academic','2026-12-12 20:04:13'),('brand_logo_path','assets/images/logo/yserf-crest.webp','branding','2026-12-12 20:04:13'),('brand_short','YSERF','branding','2026-12-12 20:04:13'),('contact_email','info@yserf.org','organisation','2026-12-12 20:04:13'),('contact_phone','+91 98390 00001 (Office Desk)','organisation','2026-12-12 20:04:13'),('copyright_text','Yuva Shakti Education, Research & Social Welfare Foundation (YSERF). All rights reserved.','footer','2026-12-12 20:04:13'),('default_lang','en','localization','2026-12-12 20:04:13'),('estd_year','ESTD. 2026','branding','2026-12-12 20:04:13'),('footer_about_en','Yuva Shakti Education, Research & Social Welfare Foundation — Empowering youth through education, open research, vocational skill development, and transparent community welfare.','footer','2026-12-12 20:04:13'),('footer_about_hi','युवा शक्ति — शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन: गुणवत्तापूर्ण शिक्षा, मुक्त शोध, कौशल विकास और पारदर्शी समाज कल्याण के लिए समर्पित।','footer','2026-12-17 15:28:43'),('motto_en','Education • Research • Service • Innovation • Humanity • Nation Building','branding','2026-12-12 20:04:13'),('motto_hi','विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण','branding','2026-12-12 20:04:13'),('org_name_en','Yuva Shakti Education, Research & Social Welfare Foundation','organisation','2026-12-12 20:04:13'),('org_name_hi','युवा शक्ति शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन','organisation','2026-12-17 15:28:43'),('payment_gateway_mode','TBC / Offline & Receipt Recording Active','payment','2026-12-12 20:04:13'),('reg_office','Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh','organisation','2026-12-12 20:04:13'),('social_linkedin','','social','2026-12-12 20:04:13'),('social_youtube','','social','2026-12-12 20:04:13'),('statutory_status','TBC (Registrations To Be Documented)','organisation','2026-12-12 20:04:13');
/*!40000 ALTER TABLE `org_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `page_section_items`
--

DROP TABLE IF EXISTS `page_section_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `page_section_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `section_id` bigint(20) unsigned NOT NULL,
  `title_en` varchar(190) NOT NULL,
  `title_hi` varchar(190) DEFAULT NULL,
  `subtitle_en` varchar(190) DEFAULT NULL,
  `subtitle_hi` varchar(190) DEFAULT NULL,
  `body_en` text DEFAULT NULL,
  `body_hi` text DEFAULT NULL,
  `icon` varchar(80) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `tone` varchar(30) NOT NULL DEFAULT 'navy',
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 10,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `fk_psi_section` (`section_id`),
  CONSTRAINT `fk_psi_section` FOREIGN KEY (`section_id`) REFERENCES `page_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `page_section_items`
--

LOCK TABLES `page_section_items` WRITE;
/*!40000 ALTER TABLE `page_section_items` DISABLE KEYS */;
INSERT INTO `page_section_items` VALUES (1,3,'An Educated, Innovative, Self-Reliant & Inclusive Society','एक शिक्षित, नवाचारी, आत्मनिर्भर एवं समावेशी समाज','Vision','दृष्टि','Empowering Youth • Enriching Society • Building a Sustainable Future.','युवा सशक्तिकरण • समाज कल्याण • सतत भविष्य निर्माण।','bi-eye-fill',NULL,NULL,'navy',1,1),(2,3,'Six Strategic Action Pillars','छह रणनीतिक कार्य स्तंभ','Mission','मिशन','Education, Research, Innovation, Skill Development, Social Welfare, and Sustainable Development working together across urban and rural clusters.','शिक्षा, अनुसंधान, नवाचार, कौशल विकास, समाज कल्याण और सतत विकास।','bi-bullseye',NULL,NULL,'green',2,1),(3,3,'Accessible Knowledge & Accountability','सुलभ ज्ञान एवं पारदर्शी प्रशासन','Key Objectives','मुख्य उद्देश्य','Deliver practical skill certification, open academic journals, grassroots health/rural drives, and QR-verified institutional governance.','व्यावहारिक कौशल प्रमाणन, मुक्त शोध प्रकाशन, स्वास्थ्य/ग्रामीण अभियान एवं क्यूआर-सत्यापित प्रशासन।','bi-check2-circle',NULL,NULL,'gold',3,1);
/*!40000 ALTER TABLE `page_section_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `page_sections`
--

DROP TABLE IF EXISTS `page_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `page_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page_slug` varchar(60) NOT NULL DEFAULT 'home',
  `section_key` varchar(60) NOT NULL,
  `layout_variant` varchar(40) NOT NULL DEFAULT 'standard',
  `badge_en` varchar(190) DEFAULT NULL,
  `badge_hi` varchar(190) DEFAULT NULL,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `subtitle_en` varchar(255) DEFAULT NULL,
  `subtitle_hi` varchar(255) DEFAULT NULL,
  `body_en` text DEFAULT NULL,
  `body_hi` text DEFAULT NULL,
  `cta_primary_text_en` varchar(120) DEFAULT NULL,
  `cta_primary_text_hi` varchar(120) DEFAULT NULL,
  `cta_primary_url` varchar(255) DEFAULT NULL,
  `cta_secondary_text_en` varchar(120) DEFAULT NULL,
  `cta_secondary_text_hi` varchar(120) DEFAULT NULL,
  `cta_secondary_url` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `secondary_image_path` varchar(255) DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 10,
  `status` varchar(30) NOT NULL DEFAULT 'published',
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_page_section` (`page_slug`,`section_key`),
  KEY `idx_ps_page_order` (`page_slug`,`is_visible`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `page_sections`
--

LOCK TABLES `page_sections` WRITE;
/*!40000 ALTER TABLE `page_sections` DISABLE KEYS */;
INSERT INTO `page_sections` VALUES (1,'home','hero','hero_banner','ESTD. 2026 • Knowledge • Innovation • Compassion • Integrity','स्थापना 2026 • ज्ञान • नवाचार • करुणा • सत्यनिष्ठा','Advancing Education, Research & Grassroots Social Welfare','शिक्षा, अनुसंधान एवं जन-कल्याण का एकीकृत राष्ट्रीय मंच',NULL,NULL,'An integrated institutional ecosystem uniting skill-based learning, open academic research, community welfare initiatives, and transparent governance across India.','कौशल-आधारित शिक्षा, मुक्त अकादमिक शोध, सामुदायिक सेवा और पारदर्शी प्रशासन को जोड़ने वाला एक समर्पित संस्थान।','Explore Programs','पाठ्यक्रम देखें','index.php?page=courses','Apply Now','अभी आवेदन करें','index.php?page=admissions','assets/images/hero/education-banner.webp','assets/images/about/foundation-library.webp',1,1,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(2,'home','about','split_media','About YSERF','संस्थागत परिचय','Yuva Shakti Education, Research & Social Welfare Foundation','युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन','Registered Office: Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh','पंजीकृत कार्यालय: ग्राम बावन, पोस्ट कोरियां, तहसील घाटमपुर, कानपुर नगर, उत्तर प्रदेश','Established in 2026, YSERF unites skill-oriented education, open academic research, rural empowerment, and accountable social welfare under one transparent institutional platform.','YSERF (स्थापना 2026) ज्ञान, नवाचार, करुणा और सत्यनिष्ठा के स्तंभों पर स्थापित एक एकीकृत शैक्षणिक, अनुसंधान और समाज कल्याण संस्थान है।','Read More About YSERF','और पढ़ें','index.php?page=about','Trustees & Leadership','न्यासी एवं नेतृत्व','index.php?page=leadership','assets/images/about/foundation-library.webp',NULL,1,2,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(3,'home','vision_mission','three_cards','YSERF Official Motto • ध्येय वाक्य','YSERF ध्येय वाक्य','विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण','विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण','Education • Research • Service • Innovation • Humanity • Nation Building','शिक्षा • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,3,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(4,'home','departments','grid_with_pillars','13 Departments & 5 Institutional Pillars','13 प्रमुख विभाग एवं 5 संस्थान स्तंभ','Departments & Institutional Wings','विभाग एवं संस्थागत प्रकोष्ठ','Explore all 13 foundation departments and 80 Trust Deed institutional initiatives.','सभी 13 विभागों और 80 संस्थागत प्रकोष्ठों का अन्वेषण करें।',NULL,NULL,'All 13 Departments','सभी 13 विभाग','index.php?page=departments','80 Institutional Wings','80 संस्थागत पहल','index.php?page=institutions',NULL,NULL,1,4,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(5,'home','courses','cards_grid','73 Certificate & Skill Programs','73 कौशल एवं प्रमाणपत्र पाठ्यक्रम','Courses & Certificate Programs','प्रमुख पाठ्यक्रम एवं प्रशिक्षण','Industry-aligned vocational, IT, teaching, and research methodology programs across 8 categories.','8 प्रमुख श्रेणियों में रोजगारोन्मुखी, तकनीकी एवं शोध पाठ्यक्रम।',NULL,NULL,'Browse All 73 Courses','सभी 73 पाठ्यक्रम देखें','index.php?page=courses',NULL,NULL,NULL,NULL,NULL,1,5,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(6,'home','research','feature_with_cards','Research & Publications','अध्याय 54 एवं मुक्त शोध भंडार','Open Research Repository & Academic Publications','अनुसंधान, प्रकाशन एवं शोध प्रबंध',NULL,NULL,'Peer-reviewed articles, theses, scientometric research projects, and DOI-indexed publications with QR-verified certificates.','समीक्षित शोध पत्र, शोध प्रबंध एवं क्यूआर-सत्यापित प्रकाशन प्रमाणपत्र।','Explore Repository','शोध संग्रह देखें','index.php?page=research','Researcher Portal','शोधकर्ता पोर्टल','login.php?portal=researcher','assets/images/research/research-lab.webp',NULL,1,6,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(7,'home','events','cards_grid','Events & Academic Training','एफडीपी, कार्यशालाएँ एवं सम्मेलन','FDPs, Workshops & Conferences','आगामी एफडीपी, संगोष्ठी एवं कार्यशालाएँ','Join upcoming faculty development programs, national symposia, and training workshops.','आगामी संकाय विकास कार्यक्रमों एवं राष्ट्रीय संगोष्ठियों में सहभागिता करें।',NULL,NULL,'View & Register','कार्यक्रम पंजीकरण','index.php?page=events',NULL,NULL,NULL,NULL,NULL,1,7,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(8,'home','ngo','cards_progress','NGO & Social Welfare','सामुदायिक सेवा एवं समाज कल्याण','Social Welfare Projects & Volunteer Outreach','सक्रिय जन-कल्याण परियोजनाएँ एवं स्वयंसेवक','Community-first projects across rural literacy, preventive health, women empowerment, and green stewardship.','ग्रामीण साक्षरता, स्वास्थ्य जांच, महिला सशक्तिकरण और पर्यावरण संरक्षण पहल।',NULL,NULL,'Join as Volunteer','स्वयंसेवक बनें','index.php?page=ngo',NULL,NULL,NULL,NULL,NULL,1,8,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(9,'home','awards','split_highlight','Awards & Achievements','17 अधिकृत सम्मान एवं फ़ेलोशिप','Yuva Shakti Awards, Fellowships & Recognitions','पुरस्कार, फ़ेलोशिप एवं सम्मान',NULL,NULL,'Conferring National, International, Excellence, Research, Innovation, Teacher, Student, Youth, Women Leadership, Social Service, and Environmental Awards alongside YSERF Fellowships and Scholarships.','शिक्षा, अनुसंधान, नवाचार एवं समाज सेवा में उत्कृष्ट योगदान के लिए 17 श्रेणियों में सम्मान और फ़ेलोशिप।','Nominate & View 17 Categories','नामांकन व पुरस्कार देखें','index.php?page=awards',NULL,NULL,NULL,'assets/images/awards/awards-ceremony.webp',NULL,1,9,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(10,'home','gallery','gallery_grid','Institutional Gallery','दृश्य झलकियाँ','Campus, Labs & Outreach Gallery','कार्यक्रम एवं परिसर गैलरी','Explore highlights from classrooms, vocational workshops, community camps, and award ceremonies.','कक्षाओं, कार्यशालाओं, सामुदायिक शिविरों और सम्मान समारोहों की झलकियाँ।',NULL,NULL,'Open Full Gallery','संपूर्ण गैलरी','index.php?page=gallery',NULL,NULL,NULL,NULL,NULL,1,10,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(11,'home','donations','navy_cta','Transparent Philanthropy & CSR','पारदर्शी समाज कल्याण एवं सीएसआर','Support Youth Scholarships, Rural Labs & Community Health','शिक्षा, शोध और ग्रामीण उत्थान में सहयोग करें',NULL,NULL,'Every contribution is logged in the YSERF ledger and generates an instant server-serialized receipt verifiable online via QR & Serial Verification.','प्रत्येक दान पर ऑनलाइन क्यूआर-सत्यापित रसीद एवं पारदर्शी उपयोग विवरण उपलब्ध है।','Donate Now','दान करें','index.php?page=donate',NULL,NULL,NULL,NULL,NULL,1,11,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(12,'home','news','cards_grid','Latest News & Updates','ताज़ा समाचार एवं अद्यतन','Foundation News & Announcements','संस्था समाचार एवं सूचनाएँ','Official updates, admissions notices, and recent foundation milestones.','आधिकारिक सूचनाएँ, प्रवेश अद्यतन और प्रमुख उपलब्धियाँ।',NULL,NULL,'All News','सभी समाचार','index.php?page=gallery',NULL,NULL,NULL,NULL,NULL,1,12,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13'),(13,'home','contact','contact_split','Contact YSERF','संपर्क सूत्र','Get in Touch With Us','कार्यालय एवं सहायता केंद्र',NULL,NULL,'Reach out for course admissions, Chapter 54 research collaborations, CSR partnerships, or volunteer onboarding.','पाठ्यक्रम प्रवेश, शोध सहयोग, सीएसआर भागीदारी या स्वयंसेवक पंजीकरण के लिए संपर्क करें।','Verify Certificate','प्रमाणपत्र सत्यापित करें','index.php?page=verify','Policies & Legal','नीतियाँ एवं विधिक','index.php?page=policies',NULL,NULL,1,13,'published',NULL,NULL,'2026-12-12 20:04:13','2026-12-12 20:04:13');
/*!40000 ALTER TABLE `page_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `token_hash` char(64) NOT NULL,
  `requested_ip` varchar(45) DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `idx_pwd_reset_user` (`user_id`),
  CONSTRAINT `fk_pwd_reset_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` VALUES (5,1,'27a7ce6ec9cce5caecc053a9fb14afccbc14ff5f882b929631320b0926c9597a','127.0.0.1','2026-12-12 22:35:40','2026-12-12 22:09:45','2026-12-12 22:05:40');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_orders`
--

DROP TABLE IF EXISTS `payment_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `internal_ref` varchar(64) NOT NULL,
  `razorpay_order_id` varchar(80) DEFAULT NULL,
  `purpose` enum('donation','course_fee','program_fee','event_fee') NOT NULL,
  `reference_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `amount_paise` bigint(20) unsigned NOT NULL,
  `currency` char(3) NOT NULL DEFAULT 'INR',
  `status` enum('initiated','pending','authorized','captured','failed','refunded','partially_refunded') NOT NULL DEFAULT 'initiated',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `internal_ref` (`internal_ref`),
  UNIQUE KEY `razorpay_order_id` (`razorpay_order_id`),
  KEY `idx_po_purpose_ref` (`purpose`,`reference_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_orders`
--

LOCK TABLES `payment_orders` WRITE;
/*!40000 ALTER TABLE `payment_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_refunds`
--

DROP TABLE IF EXISTS `payment_refunds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_refunds` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` bigint(20) unsigned NOT NULL,
  `razorpay_refund_id` varchar(80) DEFAULT NULL,
  `amount_paise` bigint(20) unsigned NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` enum('pending','processed','failed') NOT NULL DEFAULT 'pending',
  `requested_by` bigint(20) unsigned NOT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `razorpay_refund_id` (`razorpay_refund_id`),
  KEY `fk_pr_txn` (`transaction_id`),
  CONSTRAINT `fk_pr_txn` FOREIGN KEY (`transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_refunds`
--

LOCK TABLES `payment_refunds` WRITE;
/*!40000 ALTER TABLE `payment_refunds` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_refunds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_transactions`
--

DROP TABLE IF EXISTS `payment_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `razorpay_payment_id` varchar(80) NOT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `signature_verified` tinyint(1) NOT NULL DEFAULT 0,
  `amount_paise` bigint(20) unsigned NOT NULL,
  `method` varchar(40) DEFAULT NULL,
  `status` enum('authorized','captured','failed','refunded') NOT NULL DEFAULT 'captured',
  `raw_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_payload`)),
  `captured_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `razorpay_payment_id` (`razorpay_payment_id`),
  KEY `fk_pt_order` (`order_id`),
  CONSTRAINT `fk_pt_order` FOREIGN KEY (`order_id`) REFERENCES `payment_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_transactions`
--

LOCK TABLES `payment_transactions` WRITE;
/*!40000 ALTER TABLE `payment_transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_webhooks`
--

DROP TABLE IF EXISTS `payment_webhooks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_webhooks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `webhook_event_id` varchar(100) NOT NULL,
  `event_type` varchar(80) NOT NULL,
  `signature_valid` tinyint(1) NOT NULL DEFAULT 0,
  `processed` tinyint(1) NOT NULL DEFAULT 0,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `received_at` datetime NOT NULL DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `webhook_event_id` (`webhook_event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_webhooks`
--

LOCK TABLES `payment_webhooks` WRITE;
/*!40000 ALTER TABLE `payment_webhooks` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_webhooks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(150) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'admission.manage','Review and approve admission applications'),(2,'volunteer.manage','Screen volunteer applications and assign projects'),(3,'document.issue','Generate and revoke official documents'),(4,'document.verify','Verify documents by serial and QR'),(5,'finance.manage','Record income and expenses'),(6,'dashboard.view','View role workspace dashboard'),(7,'org.view','View organisation profile, departments and institutions'),(8,'org.manage','Manage departments and institutions'),(9,'org.staff','View staff directory'),(10,'academic.view','View courses, categories and faculty'),(11,'academic.manage','Create and manage courses and batches'),(12,'academic.batches','View and manage assigned batches'),(13,'admission.view','View admission applications'),(15,'student.view','View student records within scope'),(16,'student.manage','Manage student registrations and enrolments'),(17,'attendance.view','View attendance records'),(18,'attendance.manage','Mark and update attendance'),(19,'assessment.view','View assessments'),(20,'assessment.manage','Create assessments and enter marks'),(21,'results.view','View marksheets and results'),(22,'fees.view','View fee structures, ledgers and receipts'),(23,'fees.manage','Collect fees, apply concessions and reconcile'),(24,'ngo.view','View NGO projects and field activities'),(25,'ngo.manage','Manage NGO projects, budgets and beneficiaries'),(26,'volunteer.view','View volunteer directory, assignments and certificates'),(28,'research.view','View research submissions and repository'),(29,'research.submit','Submit manuscripts and theses'),(30,'research.review','Review research submissions'),(31,'events.view','View FDPs, workshops, seminars and conferences'),(32,'events.manage','Manage events and participant attendance'),(33,'awards.view','View award categories, nominations and awardees'),(34,'awards.manage','Evaluate nominations and confer awards'),(35,'document.view','View issued documents within scope'),(38,'donation.view','View campaigns, donations and 80G receipts'),(39,'donation.manage','Manage campaigns, donors and donation refunds'),(40,'finance.view','View income, project expenses and financial reports'),(42,'finance.approve','Approve financial expenditures'),(43,'cms.manage','Manage website pages, news, gallery and policies'),(44,'reports.academic','View academic and admission reports'),(45,'reports.finance','View fee and financial reports'),(46,'reports.ngo','View NGO and volunteer impact reports'),(47,'reports.research','View research reports'),(48,'reports.export','Export approved datasets'),(49,'approvals.manage','Approve or reject governance requests'),(50,'admin.users','Manage user accounts and role assignments'),(51,'admin.roles','Manage roles and permissions matrix'),(52,'admin.logs','Inspect audit and security logs'),(53,'admin.settings','Manage organisation, language, payment and system config'),(54,'cms.approve','Approve and publish pending CMS content');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pricing_promotions`
--

DROP TABLE IF EXISTS `pricing_promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pricing_promotions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `title_en` varchar(160) NOT NULL,
  `title_hi` varchar(160) DEFAULT NULL,
  `promo_type` enum('promotional','scholarship','coupon') NOT NULL DEFAULT 'promotional',
  `scope_type` enum('global','category','course','program') NOT NULL DEFAULT 'global',
  `scope_value` varchar(150) DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(12,2) NOT NULL DEFAULT 0.00,
  `applies_to_cert` tinyint(1) NOT NULL DEFAULT 0,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `eligibility_note` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_promo_active` (`active`,`starts_at`,`ends_at`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pricing_promotions`
--

LOCK TABLES `pricing_promotions` WRITE;
/*!40000 ALTER TABLE `pricing_promotions` DISABLE KEYS */;
INSERT INTO `pricing_promotions` VALUES (1,'MERIT20','Merit Academic Scholarship (20% Off)','मेधावी शैक्षणिक छात्रवृत्ति (20% छूट)','scholarship','global',NULL,'percentage',20.00,0,'2026-01-01 00:00:00','2027-12-31 23:59:59',1,'For candidates securing 75%+ marks in qualifying examination.','2026-12-17 13:39:59'),(2,'SHAKTI25','Women Empowerment Concession (25% Off)','महिला सशक्तिकरण रियायत (25% छूट)','scholarship','category','Skill Development & Vocational Courses','percentage',25.00,1,'2026-01-01 00:00:00','2027-12-31 23:59:59',1,'Applicable to female learners enrolling in vocational tracks (tuition & certification).','2026-12-17 13:39:59'),(3,'UPRURAL15','Uttar Pradesh Rural & Tribal Support (15% Off)','उ.प्र. ग्रामीण एवं जनजातीय सहायता (15% छूट)','scholarship','global',NULL,'percentage',15.00,0,'2026-01-01 00:00:00','2027-12-31 23:59:59',1,'For rural and tribal district applicants across Uttar Pradesh.','2026-12-17 13:39:59'),(4,'EARLYTECH10','Session 2026-27 Tech Early-Bird (10% Off)','सत्र 2026-27 टेक अर्ली-बर्ड (10% छूट)','promotional','category','Programming & Technology','percentage',10.00,0,'2026-01-01 00:00:00','2027-06-30 23:59:59',1,'Scheduled early admission offer across Programming & Technology courses.','2026-12-17 13:39:59'),(5,'RESEARCH300','Research Scholar Grant (₹300 Flat Off)','शोधार्थी अनुदान (₹300 की सीधी छूट)','scholarship','category','Research & Academic Programs','fixed',300.00,0,'2026-01-01 00:00:00','2027-12-31 23:59:59',1,'Direct fee waiver for enrolled university students & educators in Research programs.','2026-12-17 13:39:59'),(6,'BUNDLEEXTRA5','Program Bundle Loyalty Waiver (5% Extra Off)','प्रोग्राम बंडल अतिरिक्त छूट (5%)','coupon','program',NULL,'percentage',5.00,0,'2026-01-01 00:00:00','2027-12-31 23:59:59',1,'Additional institutional fee discount on multi-course Program bundles.','2026-12-17 13:39:59');
/*!40000 ALTER TABLE `pricing_promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_courses`
--

DROP TABLE IF EXISTS `program_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `program_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 1,
  `is_mandatory` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_program_course` (`program_id`,`course_id`),
  KEY `idx_pc_course` (`course_id`),
  CONSTRAINT `fk_pc_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pc_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_courses`
--

LOCK TABLES `program_courses` WRITE;
/*!40000 ALTER TABLE `program_courses` DISABLE KEYS */;
INSERT INTO `program_courses` VALUES (1,1,1,1,1),(2,1,4,4,1),(3,1,5,5,1),(4,1,6,6,1),(8,2,9,9,1),(9,2,12,12,1),(10,2,13,13,1),(11,2,14,14,1),(12,2,17,17,1),(15,3,18,18,1),(16,3,19,19,1),(17,3,20,20,1),(18,3,21,21,1),(19,3,22,22,1),(22,4,27,27,1),(23,4,30,30,1),(24,4,31,31,1),(25,4,32,32,1),(26,4,34,34,1),(29,5,45,45,1),(30,5,46,46,1),(31,5,49,49,1),(32,5,50,50,1),(33,5,54,54,1),(36,6,36,36,1),(37,6,38,38,1),(38,6,39,39,1),(39,6,44,44,1),(43,7,56,56,1),(44,7,58,58,1),(45,7,59,59,1),(46,8,65,65,1),(47,8,66,66,1),(48,8,67,67,1),(49,8,68,68,1),(50,8,70,70,1);
/*!40000 ALTER TABLE `program_courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `programs`
--

DROP TABLE IF EXISTS `programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `programs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `title_en` varchar(190) NOT NULL,
  `title_hi` varchar(190) DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `description_hi` text DEFAULT NULL,
  `skill_level` enum('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Intermediate',
  `duration_label` varchar(100) NOT NULL DEFAULT '6 Months',
  `pricing_mode` enum('auto_calculated','fixed_override','free') NOT NULL DEFAULT 'auto_calculated',
  `bundle_discount_pct` decimal(5,2) NOT NULL DEFAULT 12.00,
  `fixed_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cert_included` tinyint(1) NOT NULL DEFAULT 1,
  `cert_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `scholarship_eligible` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 1,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','inactive') NOT NULL DEFAULT 'published',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_programs_status` (`status`),
  KEY `fk_programs_dept` (`department_id`),
  CONSTRAINT `fk_programs_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `programs`
--

LOCK TABLES `programs` WRITE;
/*!40000 ALTER TABLE `programs` DISABLE KEYS */;
INSERT INTO `programs` VALUES (1,'PRG-IT-PRO',1,'Digital Productivity & Office Accounting Program','डिजिटल उत्पादकता एवं कार्यालय लेखा कार्यक्रम','Combines essential computing, MS Office, Advanced Excel analytics, and Tally Prime with GST into one career-ready track.','कंप्यूटर आधारभूत ज्ञान, एमएस ऑफिस, एडवांस एक्सेल और टैली प्राइम जीएसटी का समेकित प्रशिक्षण कार्यक्रम।','Intermediate','6 Months','auto_calculated',15.00,0.00,1,0.00,1,1,'assets/images/courses/it-classroom.webp','published','2026-12-17 13:39:59','2026-12-23 13:36:53'),(2,'PRG-DEV-FS',2,'Full Stack Software, AI & Cyber Security Program','फुल स्टैक सॉफ्टवेयर, एआई एवं साइबर सुरक्षा कार्यक्रम','Deep software engineering pathway pairing Python, Web Development, Full Stack Architecture, Artificial Intelligence, and Cyber Security.','पायथन, वेब डेवलपमेंट, फुल स्टैक, आर्टिफिशियल इंटेलिजेंस और साइबर सुरक्षा का उन्नत प्रोग्राम।','Advanced','10 Months','auto_calculated',18.00,0.00,1,0.00,1,1,'assets/images/courses/programming-lab.webp','published','2026-12-17 13:39:59','2026-12-23 13:36:53'),(3,'PRG-DES-PRO',3,'Creative Design, Multimedia & Digital Growth Program','क्रिएटिव डिज़ाइन, मल्टीमीडिया एवं डिजिटल ग्रोथ कार्यक्रम','Hands-on visual communications track covering Graphic Designing, Photoshop, CorelDRAW, Video Editing, and Digital Marketing.','ग्राफिक डिज़ाइनिंग, फोटोशॉप, कोरलड्रॉ, वीडियो एडिटिंग और डिजिटल मार्केटिंग का व्यावहारिक बंडल।','Intermediate','6 Months','auto_calculated',14.00,0.00,1,0.00,1,1,'assets/images/courses/design-studio.webp','published','2026-12-17 13:39:59','2026-12-23 13:36:53'),(4,'PRG-EDU-PED',4,'Bilingual Teaching & Classroom EdTech Program','द्विभाषी शिक्षण एवं क्लासरूम एडटेक कार्यक्रम','Prepares educators across Spoken English, Primary Education, Child Development, Teaching Skills, and Educational Technology.','अंग्रेजी संवाद, प्राथमिक शिक्षा, बाल विकास और शैक्षिक तकनीक का समग्र शिक्षक प्रशिक्षण।','Intermediate','6 Months','auto_calculated',15.00,0.00,1,0.00,1,1,'assets/images/departments/education.webp','published','2026-12-17 13:39:59','2026-12-23 13:36:53'),(5,'PRG-RES-SCH',5,'Academic Research, Statistical Analysis & IPR Program','शैक्षणिक अनुसंधान, सांख्यिकी एवं आईपीआर कार्यक्रम','End-to-end research fellowship preparation covering Research Methodology, Academic Writing, SPSS, Python for Research, and Research Ethics.','शोध पद्धति, अकादमिक लेखन, एसपीएसएस विश्लेषण, पायथन और शोध नैतिकता का एकीकृत कार्यक्रम।','Advanced','6 Months','auto_calculated',16.00,0.00,1,0.00,1,1,'assets/images/research/research-lab.webp','published','2026-12-17 13:39:59','2026-12-23 13:36:53'),(6,'PRG-VOC-EMP',6,'Self-Reliant Skill & Micro-Enterprise Program','स्वावलंबी कौशल एवं सूक्ष्म उद्यम कार्यक्रम','Livelihood track uniting Tailoring, Entrepreneurship, Mobile Repairing, and Self-Employment Training at a subsidized fixed fee.','सिलाई, उद्यमिता विकास, मोबाइल रिपेयरिंग और स्वरोजगार प्रशिक्षण का रियायती व्यावसायिक कार्यक्रम।','Beginner','5 Months','fixed_override',0.00,5200.00,1,0.00,1,1,'assets/images/courses/skill-workshop.webp','published','2026-12-17 13:39:59','2026-12-23 13:36:53'),(7,'PRG-NGO-COM',7,'Zero-Fee Community Health & Citizen Welfare Program','निःशुल्क सामुदायिक स्वास्थ्य एवं जनकल्याण कार्यक्रम','Public-benefit citizen literacy bundle covering Child Rights Awareness, Health & Hygiene Awareness, and Environmental Awareness at zero tuition cost.','बाल अधिकार, स्वास्थ्य एवं स्वच्छता तथा पर्यावरण जागरूकता का पूर्णतः निःशुल्क सामुदायिक कार्यक्रम।','Beginner','2 Months','free',0.00,0.00,1,0.00,0,1,'assets/images/ngo/community-development.webp','published','2026-12-17 13:39:59','2026-12-23 13:36:53'),(8,'PRG-OFC-MGT',8,'Institutional Operations & Office Leadership Program','संस्थागत संचालन एवं कार्यालय नेतृत्व कार्यक्रम','Trains coordinators in Office Administration, Computerized Accounting, HR Management, Project Management, and Advanced Excel.','कार्यालय प्रशासन, कंप्यूटरीकृत लेखा, एचआर और परियोजना प्रबंधन का व्यावसायिक प्रशिक्षण बंडल।','Intermediate','6 Months','auto_calculated',15.00,0.00,1,0.00,1,1,'assets/images/courses/office-management.webp','published','2026-12-17 13:39:59','2026-12-23 13:36:53');
/*!40000 ALTER TABLE `programs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registration_applications`
--

DROP TABLE IF EXISTS `registration_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `registration_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_ref` varchar(40) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `requested_role_slug` varchar(60) NOT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `institution_id` bigint(20) unsigned DEFAULT NULL,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `admission_reference` varchar(60) DEFAULT NULL,
  `qualification` varchar(190) DEFAULT NULL,
  `affiliation` varchar(190) DEFAULT NULL,
  `research_interests` text DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `availability` varchar(190) DEFAULT NULL,
  `donor_type` varchar(60) DEFAULT NULL,
  `pan_optional` varchar(20) DEFAULT NULL,
  `consent_terms` tinyint(1) NOT NULL DEFAULT 1,
  `consent_privacy` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(30) NOT NULL DEFAULT 'pending_verification',
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `review_notes` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `application_ref` (`application_ref`),
  KEY `idx_reg_app_user` (`user_id`),
  KEY `idx_reg_app_status` (`status`,`requested_role_slug`),
  KEY `fk_reg_app_reviewer` (`reviewed_by`),
  CONSTRAINT `fk_reg_app_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_reg_app_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registration_applications`
--

LOCK TABLES `registration_applications` WRITE;
/*!40000 ALTER TABLE `registration_applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `registration_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `research_reviewers`
--

DROP TABLE IF EXISTS `research_reviewers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `research_reviewers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` bigint(20) unsigned NOT NULL,
  `reviewer_user_id` bigint(20) unsigned NOT NULL,
  `assigned_by` bigint(20) unsigned DEFAULT NULL,
  `conflict_declared` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('assigned','completed','declined') NOT NULL DEFAULT 'assigned',
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rr_sub_user` (`submission_id`,`reviewer_user_id`),
  KEY `fk_rr_user` (`reviewer_user_id`),
  CONSTRAINT `fk_rr_sub` FOREIGN KEY (`submission_id`) REFERENCES `research_submissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rr_user` FOREIGN KEY (`reviewer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `research_reviewers`
--

LOCK TABLES `research_reviewers` WRITE;
/*!40000 ALTER TABLE `research_reviewers` DISABLE KEYS */;
/*!40000 ALTER TABLE `research_reviewers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `research_reviews`
--

DROP TABLE IF EXISTS `research_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `research_reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` bigint(20) unsigned NOT NULL,
  `reviewer_user_id` bigint(20) unsigned NOT NULL,
  `round_no` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `recommendation` enum('accept','minor_revision','major_revision','reject') NOT NULL,
  `comments` text DEFAULT NULL,
  `reviewed_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_rrev_sub` (`submission_id`),
  KEY `fk_rrev_user` (`reviewer_user_id`),
  CONSTRAINT `fk_rrev_sub` FOREIGN KEY (`submission_id`) REFERENCES `research_submissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rrev_user` FOREIGN KEY (`reviewer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `research_reviews`
--

LOCK TABLES `research_reviews` WRITE;
/*!40000 ALTER TABLE `research_reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `research_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `research_submissions`
--

DROP TABLE IF EXISTS `research_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `research_submissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `submission_ref` varchar(60) NOT NULL,
  `title` varchar(255) NOT NULL,
  `authors` varchar(255) NOT NULL,
  `category` varchar(80) NOT NULL DEFAULT 'Journal Article',
  `abstract` text NOT NULL,
  `doi` varchar(120) DEFAULT NULL,
  `publication_serial` varchar(80) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'submitted',
  `reviewer_notes` text DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `published_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `submission_ref` (`submission_ref`),
  KEY `idx_res_status` (`status`,`category`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `research_submissions`
--

LOCK TABLES `research_submissions` WRITE;
/*!40000 ALTER TABLE `research_submissions` DISABLE KEYS */;
INSERT INTO `research_submissions` VALUES (1,4,2,'RES-2026-001','Evaluating Attendance Transparency & Learning Continuity in Community Institutes','Dr. Kavita Joshi, Aarav Srivastava','Journal Article','Empirical assessment of structured attendance tracking and digital credentials across community training centres.','10.55291/yserf.jds.2026.014','YSERF-PUB-2026-8301','published',NULL,'2026-12-12 20:04:12','2026-12-12 20:04:12'),(2,12,2,'RES-2026-002','QR-Verified Academic Credentials for Low-Bandwidth Regions','Meera Nair, Prof. S. K. Dubey','Research Project','Architecture for offline-resilient, server-verified QR academic certificates.','10.55291/yserf.jds.2026.019','YSERF-PUB-2026-8302','published',NULL,'2026-12-12 20:04:12','2026-12-12 20:04:12'),(3,12,2,'RES-2026-003','CSR Fund Utilization & Measurable Social Return Frameworks','Ananya Sen','Thesis / Dissertation','Governance and impact measurement study for 80G/CSR welfare disbursements.','10.55291/yserf.ths.2026.008','YSERF-PUB-2026-8303','published',NULL,'2026-12-12 20:04:12','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `research_submissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `research_versions`
--

DROP TABLE IF EXISTS `research_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `research_versions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` bigint(20) unsigned NOT NULL,
  `version_no` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `file_path` varchar(255) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `uploaded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_rver_sub` (`submission_id`),
  CONSTRAINT `fk_rver_sub` FOREIGN KEY (`submission_id`) REFERENCES `research_submissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `research_versions`
--

LOCK TABLES `research_versions` WRITE;
/*!40000 ALTER TABLE `research_versions` DISABLE KEYS */;
/*!40000 ALTER TABLE `research_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `results`
--

DROP TABLE IF EXISTS `results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `results` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `assessment_id` bigint(20) unsigned DEFAULT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `theory_marks` decimal(5,2) NOT NULL DEFAULT 0.00,
  `lab_marks` decimal(5,2) NOT NULL DEFAULT 0.00,
  `field_marks` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total_marks` decimal(6,2) NOT NULL DEFAULT 0.00,
  `percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `grade` varchar(10) NOT NULL DEFAULT 'A',
  `status` varchar(20) NOT NULL DEFAULT 'published',
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_res_student` (`student_id`),
  CONSTRAINT `fk_res_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `results`
--

LOCK TABLES `results` WRITE;
/*!40000 ALTER TABLE `results` DISABLE KEYS */;
INSERT INTO `results` VALUES (1,1,1,89.00,94.00,91.00,274.00,91.33,'O','published','2026-12-12 20:04:12','2026-12-12 20:04:12'),(2,2,2,95.00,97.00,93.00,285.00,95.00,'O','published','2026-12-12 20:04:12','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_permissions` (
  `role_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `fk_rp_permission` (`permission_id`),
  CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` VALUES (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11),(1,12),(1,13),(1,15),(1,16),(1,17),(1,18),(1,19),(1,20),(1,21),(1,22),(1,23),(1,24),(1,25),(1,26),(1,28),(1,29),(1,30),(1,31),(1,32),(1,33),(1,34),(1,35),(1,38),(1,39),(1,40),(1,42),(1,43),(1,44),(1,45),(1,46),(1,47),(1,48),(1,49),(1,50),(1,51),(1,52),(1,53),(1,54),(2,4),(2,6),(2,10),(2,13),(2,15),(2,17),(2,21),(2,22),(2,31),(2,35),(3,4),(3,6),(3,7),(3,24),(3,26),(3,31),(3,35),(3,46),(4,4),(4,6),(4,7),(4,10),(4,12),(4,15),(4,17),(4,18),(4,19),(4,20),(4,21),(4,28),(4,29),(4,31),(4,35),(4,44),(5,4),(5,5),(5,6),(5,7),(5,22),(5,23),(5,35),(5,38),(5,39),(5,40),(5,45),(5,48),(7,4),(7,6),(7,7),(7,8),(7,9),(7,10),(7,13),(7,15),(7,21),(7,22),(7,24),(7,25),(7,26),(7,28),(7,31),(7,33),(7,34),(7,35),(7,38),(7,40),(7,42),(7,43),(7,44),(7,45),(7,46),(7,47),(7,48),(7,49),(7,52),(7,54),(8,4),(8,6),(8,7),(8,9),(8,10),(8,24),(8,28),(8,31),(8,33),(8,38),(8,40),(8,42),(8,44),(8,45),(8,46),(8,47),(8,49),(8,54),(9,1),(9,3),(9,4),(9,6),(9,7),(9,9),(9,10),(9,11),(9,12),(9,13),(9,15),(9,17),(9,19),(9,21),(9,24),(9,28),(9,30),(9,31),(9,32),(9,33),(9,35),(9,44),(9,47),(9,49),(9,54),(10,4),(10,6),(10,7),(10,9),(10,10),(10,11),(10,12),(10,13),(10,15),(10,17),(10,19),(10,21),(10,24),(10,31),(10,32),(10,35),(10,44),(10,49),(12,1),(12,3),(12,4),(12,6),(12,7),(12,9),(12,10),(12,13),(12,15),(12,16),(12,17),(12,31),(12,32),(12,35),(12,43),(12,44),(14,1),(14,4),(14,6),(14,7),(14,10),(14,13),(14,15),(14,16),(14,22),(14,35),(14,44),(17,4),(17,6),(17,7),(17,28),(17,29),(17,31),(17,33),(17,35),(18,4),(18,6),(18,24),(18,35),(18,38),(19,4),(19,7),(19,10),(19,31);
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(60) NOT NULL,
  `name` varchar(100) NOT NULL,
  `display_name_en` varchar(120) DEFAULT NULL,
  `display_name_hi` varchar(120) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `portal_key` varchar(60) DEFAULT NULL,
  `dashboard_route` varchar(120) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 100,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `idx_roles_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','super_admin','Super Admin / IT Administrator','सुपर एडमिन / आईटी प्रशासक','Full platform, RBAC, security and system configuration access','admin','portal.php?module=dashboard',1,1,'2026-12-12 20:04:08'),(2,'student','student','Student','विद्यार्थी','Personal profile, enrolments, attendance, results, fees and documents','student','portal.php?module=dashboard',10,1,'2026-12-12 20:04:08'),(3,'volunteer','volunteer','Volunteer / NGO Coordinator','स्वयंसेवक / एनजीओ समन्वयक','Volunteer applications, project assignments, field activities and reports','volunteer','portal.php?module=dashboard',11,1,'2026-12-12 20:04:08'),(4,'faculty','faculty','Faculty / Trainer','संकाय / प्रशिक्षक','Assigned courses, batches, student attendance, assessments and results','faculty','portal.php?module=dashboard',6,1,'2026-12-12 20:04:08'),(5,'accounts','accounts','Accounts / Finance Team','लेखा एवं वित्त टीम','Fee collection, payments, donations, expenses, refunds and reconciliation','accounts','portal.php?module=dashboard',8,1,'2026-12-12 20:04:08'),(7,'founder_trustee','founder_trustee','Founder / Managing Trustee','संस्थापक / प्रबंध न्यासी','Executive foundation oversight, strategic performance and key approvals','trustee','portal.php?module=dashboard',2,1,'2026-12-12 20:04:12'),(8,'board_trustee','board_trustee','Board of Trustees','न्यासी मंडल','Governance dashboard, resolutions, approved reports and board decisions','trustee','portal.php?module=dashboard',3,1,'2026-12-12 20:04:12'),(9,'department_head','department_head','Department Head','विभागाध्यक्ष','Department courses, faculty, students, activities and departmental approvals','department','portal.php?module=dashboard',4,1,'2026-12-12 20:04:12'),(10,'institution_head','institution_head','Institution Head','संस्थान प्रमुख','Institution wing staff, programmes, students and operational reports','institution','portal.php?module=dashboard',5,1,'2026-12-12 20:04:12'),(12,'office_staff','office_staff','Office / Operations Staff','कार्यालय / संचालन स्टाफ','Admissions processing, student records, documents, enquiries and events','staff','portal.php?module=dashboard',7,1,'2026-12-12 20:04:12'),(14,'admission_coordinator','admission_coordinator','Admission Coordinator','प्रवेश समन्वयक','Admission applications, document verification and student registration','admission','portal.php?module=dashboard',9,1,'2026-12-12 20:04:12'),(17,'researcher','researcher','Researcher / Author','शोधकर्ता / लेखक','Research submissions, peer review status, revisions and event registrations','researcher','portal.php?module=dashboard',12,1,'2026-12-12 20:04:12'),(18,'donor','donor','Donor','दानदाता','Donation history, 80G tax receipts and approved campaign updates','donor','portal.php?module=dashboard',13,1,'2026-12-12 20:04:12'),(19,'public_user','public_user','Public User','सामान्य उपयोगकर्ता','Public catalogue, admissions, donations and QR document verification','public','index.php',14,1,'2026-12-12 20:04:12');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `security_logs`
--

DROP TABLE IF EXISTS `security_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `security_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `event_type` varchar(60) NOT NULL,
  `portal_key` varchar(60) DEFAULT NULL,
  `email_attempted` varchar(190) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'info',
  `details` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_seclog_event` (`event_type`,`created_at`),
  KEY `idx_seclog_user` (`user_id`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=861 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_logs`
--

LOCK TABLES `security_logs` WRITE;
/*!40000 ALTER TABLE `security_logs` DISABLE KEYS */;
INSERT INTO `security_logs` VALUES (1,NULL,'login_failed','general','ho_admin@enterprise.com','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','failed','Invalid credentials','2026-12-12 20:08:08'),(2,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-12 21:43:54'),(3,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-12 21:43:54'),(4,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-12 21:43:54'),(9,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:43:54'),(17,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','127.0.0.1','unknown','info','Reset requested for non-active/unknown email','2026-12-12 21:43:55'),(23,4,'login_success','general','hod@yserf.org','127.0.0.1','unknown','success','Role: department_head','2026-12-12 21:43:55'),(25,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:43:57'),(26,10,'login_success','general','aarav.s@yserf-scholar.org','127.0.0.1','unknown','success','Role: student','2026-12-12 21:43:57'),(27,13,'login_success','general','donor@yserf.org','127.0.0.1','unknown','success','Role: donor','2026-12-12 21:43:57'),(28,6,'login_success','general','faculty@yserf.org','127.0.0.1','unknown','success','Role: faculty','2026-12-12 21:43:58'),(29,8,'login_success','general','accounts@yserf.org','127.0.0.1','unknown','success','Role: accounts','2026-12-12 21:43:58'),(30,4,'login_success','general','hod@yserf.org','127.0.0.1','unknown','success','Role: department_head','2026-12-12 21:43:58'),(31,2,'login_success','general','founder@yserf.org','127.0.0.1','unknown','success','Role: founder_trustee','2026-12-12 21:43:58'),(32,3,'login_success','general','trustee@yserf.org','127.0.0.1','unknown','success','Role: board_trustee','2026-12-12 21:43:58'),(33,5,'login_success','general','institution@yserf.org','127.0.0.1','unknown','success','Role: institution_head','2026-12-12 21:43:59'),(34,7,'login_success','general','office@yserf.org','127.0.0.1','unknown','success','Role: office_staff','2026-12-12 21:43:59'),(35,9,'login_success','general','admissions@yserf.org','127.0.0.1','unknown','success','Role: admission_coordinator','2026-12-12 21:43:59'),(36,11,'login_success','general','volunteer@yserf.org','127.0.0.1','unknown','success','Role: volunteer','2026-12-12 21:43:59'),(37,12,'login_success','general','meera.nair@yserf-scholar.org','127.0.0.1','unknown','success','Role: researcher','2026-12-12 21:44:00'),(38,10,'login_success','general','aarav.s@yserf-scholar.org','127.0.0.1','unknown','success','Role: student','2026-12-12 21:44:00'),(39,7,'login_success','general','office@yserf.org','127.0.0.1','unknown','success','Role: office_staff','2026-12-12 21:44:00'),(40,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:44:00'),(41,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-12 21:44:52'),(42,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-12 21:44:52'),(43,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-12 21:44:52'),(48,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:44:52'),(56,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','127.0.0.1','unknown','info','Reset requested for non-active/unknown email','2026-12-12 21:44:53'),(62,4,'login_success','general','hod@yserf.org','127.0.0.1','unknown','success','Role: department_head','2026-12-12 21:44:53'),(64,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:44:55'),(65,10,'login_success','general','aarav.s@yserf-scholar.org','127.0.0.1','unknown','success','Role: student','2026-12-12 21:44:55'),(66,13,'login_success','general','donor@yserf.org','127.0.0.1','unknown','success','Role: donor','2026-12-12 21:44:55'),(67,6,'login_success','general','faculty@yserf.org','127.0.0.1','unknown','success','Role: faculty','2026-12-12 21:44:56'),(68,8,'login_success','general','accounts@yserf.org','127.0.0.1','unknown','success','Role: accounts','2026-12-12 21:44:56'),(69,4,'login_success','general','hod@yserf.org','127.0.0.1','unknown','success','Role: department_head','2026-12-12 21:44:56'),(70,2,'login_success','general','founder@yserf.org','127.0.0.1','unknown','success','Role: founder_trustee','2026-12-12 21:44:56'),(71,3,'login_success','general','trustee@yserf.org','127.0.0.1','unknown','success','Role: board_trustee','2026-12-12 21:44:56'),(72,5,'login_success','general','institution@yserf.org','127.0.0.1','unknown','success','Role: institution_head','2026-12-12 21:44:57'),(73,7,'login_success','general','office@yserf.org','127.0.0.1','unknown','success','Role: office_staff','2026-12-12 21:44:57'),(74,9,'login_success','general','admissions@yserf.org','127.0.0.1','unknown','success','Role: admission_coordinator','2026-12-12 21:44:57'),(75,11,'login_success','general','volunteer@yserf.org','127.0.0.1','unknown','success','Role: volunteer','2026-12-12 21:44:57'),(76,12,'login_success','general','meera.nair@yserf-scholar.org','127.0.0.1','unknown','success','Role: researcher','2026-12-12 21:44:57'),(77,10,'login_success','general','aarav.s@yserf-scholar.org','127.0.0.1','unknown','success','Role: student','2026-12-12 21:44:58'),(78,7,'login_success','general','office@yserf.org','127.0.0.1','unknown','success','Role: office_staff','2026-12-12 21:44:58'),(79,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:44:58'),(80,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:44:59'),(81,10,'login_success','general','aarav.s@yserf-scholar.org','127.0.0.1','unknown','success','Role: student','2026-12-12 21:44:59'),(82,13,'login_success','general','donor@yserf.org','127.0.0.1','unknown','success','Role: donor','2026-12-12 21:44:59'),(83,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-12 21:48:49'),(84,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-12 21:48:49'),(85,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-12 21:48:49'),(90,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:48:50'),(98,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','127.0.0.1','unknown','info','Reset requested for non-active/unknown email','2026-12-12 21:48:50'),(104,4,'login_success','general','hod@yserf.org','127.0.0.1','unknown','success','Role: department_head','2026-12-12 21:48:51'),(106,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:48:53'),(107,10,'login_success','general','aarav.s@yserf-scholar.org','127.0.0.1','unknown','success','Role: student','2026-12-12 21:48:53'),(108,13,'login_success','general','donor@yserf.org','127.0.0.1','unknown','success','Role: donor','2026-12-12 21:48:53'),(109,6,'login_success','general','faculty@yserf.org','127.0.0.1','unknown','success','Role: faculty','2026-12-12 21:48:53'),(110,8,'login_success','general','accounts@yserf.org','127.0.0.1','unknown','success','Role: accounts','2026-12-12 21:48:54'),(111,4,'login_success','general','hod@yserf.org','127.0.0.1','unknown','success','Role: department_head','2026-12-12 21:48:54'),(112,2,'login_success','general','founder@yserf.org','127.0.0.1','unknown','success','Role: founder_trustee','2026-12-12 21:48:54'),(113,3,'login_success','general','trustee@yserf.org','127.0.0.1','unknown','success','Role: board_trustee','2026-12-12 21:48:54'),(114,5,'login_success','general','institution@yserf.org','127.0.0.1','unknown','success','Role: institution_head','2026-12-12 21:48:55'),(115,7,'login_success','general','office@yserf.org','127.0.0.1','unknown','success','Role: office_staff','2026-12-12 21:48:55'),(116,9,'login_success','general','admissions@yserf.org','127.0.0.1','unknown','success','Role: admission_coordinator','2026-12-12 21:48:55'),(117,11,'login_success','general','volunteer@yserf.org','127.0.0.1','unknown','success','Role: volunteer','2026-12-12 21:48:55'),(118,12,'login_success','general','meera.nair@yserf-scholar.org','127.0.0.1','unknown','success','Role: researcher','2026-12-12 21:48:56'),(119,10,'login_success','general','aarav.s@yserf-scholar.org','127.0.0.1','unknown','success','Role: student','2026-12-12 21:48:56'),(120,7,'login_success','general','office@yserf.org','127.0.0.1','unknown','success','Role: office_staff','2026-12-12 21:48:56'),(121,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:48:56'),(122,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 21:48:57'),(123,10,'login_success','general','aarav.s@yserf-scholar.org','127.0.0.1','unknown','success','Role: student','2026-12-12 21:48:57'),(124,13,'login_success','general','donor@yserf.org','127.0.0.1','unknown','success','Role: donor','2026-12-12 21:48:57'),(125,NULL,'login_failed','general','ho_admin@enterprise.com','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','failed','Invalid credentials','2026-12-12 21:52:50'),(126,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-12 22:03:32'),(127,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-12 22:03:32'),(128,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','127.0.0.1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-12 22:03:32'),(133,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 22:03:32'),(141,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','127.0.0.1','unknown','info','Reset requested for non-active/unknown email','2026-12-12 22:03:33'),(147,4,'login_success','general','hod@yserf.org','127.0.0.1','unknown','success','Role: department_head','2026-12-12 22:03:34'),(149,1,'password_reset_requested','forgot-password','admin@yserf.org','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','info','Single-use reset token generated','2026-12-12 22:05:40'),(150,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 22:09:57'),(151,1,'login_success','general','admin@yserf.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 22:10:16'),(152,1,'login_success','general','admin@yserf.org','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','success','Role: super_admin','2026-12-12 22:11:47'),(153,1,'password_changed','change-password','admin@yserf.org','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','success','Mandatory password change completed','2026-12-12 22:12:22'),(154,23,'login_success','general','ui_test_admin_1797094137@yserf-test.org','127.0.0.1','unknown','success','Role: super_admin','2026-12-12 22:18:57'),(155,1,'login_success','general','admin@yserf.org','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','success','Role: super_admin','2026-12-14 13:11:01'),(156,1,'logout','admin','admin@yserf.org','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','info','User signed out','2026-12-14 14:10:56'),(157,1,'login_success','general','admin@yserf.org','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','success','Role: super_admin','2026-12-14 14:11:13'),(158,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:20'),(159,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:20'),(160,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:20'),(161,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:21'),(162,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:21'),(163,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:21'),(164,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:21'),(165,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:21'),(166,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:22'),(167,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:22'),(168,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:22'),(169,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:22'),(170,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:22'),(171,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:23'),(172,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:23'),(173,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:36:23'),(174,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 17:38:14'),(191,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-14 17:39:41'),(192,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-14 17:39:42'),(193,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-14 17:39:42'),(206,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','::1','unknown','info','Reset requested for non-active/unknown email','2026-12-14 17:39:43'),(212,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-14 17:39:44'),(214,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:16'),(215,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:16'),(216,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:16'),(217,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:16'),(218,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:17'),(219,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:17'),(220,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:17'),(221,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:17'),(222,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:17'),(223,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:17'),(224,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:18'),(225,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:18'),(226,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:18'),(227,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:18'),(228,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:18'),(229,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:19'),(230,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-14 18:01:19'),(231,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-14 18:01:19'),(232,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-14 18:01:20'),(237,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:20'),(242,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','::1','unknown','info','Reset requested for non-active/unknown email','2026-12-14 18:01:21'),(248,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:01:21'),(250,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:47'),(251,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:47'),(252,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:47'),(253,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:47'),(254,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:47'),(255,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:48'),(256,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:48'),(257,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:48'),(258,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:48'),(259,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:48'),(260,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:48'),(261,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:49'),(262,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:49'),(263,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:49'),(264,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:49'),(265,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-14 18:17:49'),(266,1,'login_success','general','admin@yserf.org','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','success','Role: super_admin','2026-12-14 19:02:49'),(267,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:18'),(268,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:19'),(269,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:19'),(270,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:19'),(271,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:19'),(272,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:19'),(273,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:19'),(274,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:20'),(275,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:20'),(276,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:20'),(277,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:20'),(278,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:20'),(279,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:20'),(280,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:21'),(281,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:21'),(282,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:06:21'),(283,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:21'),(284,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:21'),(285,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:22'),(286,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:22'),(287,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:22'),(288,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:23'),(289,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:23'),(290,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:23'),(291,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:23'),(292,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:24'),(293,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:24'),(294,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:24'),(295,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:25'),(296,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:26'),(297,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:26'),(298,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:28'),(299,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:58'),(300,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:58'),(301,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:59'),(302,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:59'),(303,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:30:59'),(304,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:00'),(305,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:00'),(306,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:00'),(307,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:00'),(308,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:01'),(309,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:01'),(310,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:01'),(311,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:02'),(312,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:02'),(313,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:02'),(314,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:31:03'),(315,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:42:18'),(316,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:42:18'),(317,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:42:18'),(318,NULL,'login_rate_limited','general','faculty@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:18'),(319,NULL,'login_rate_limited','general','accounts@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:18'),(320,NULL,'login_rate_limited','general','hod@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(321,NULL,'login_rate_limited','general','founder@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(322,NULL,'login_rate_limited','general','trustee@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(323,NULL,'login_rate_limited','general','institution@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(324,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(325,NULL,'login_rate_limited','general','admissions@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(326,NULL,'login_rate_limited','general','volunteer@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(327,NULL,'login_rate_limited','general','meera.nair@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(328,NULL,'login_rate_limited','general','aarav.s@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(329,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:19'),(330,NULL,'login_rate_limited','general','admin@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-15 15:42:20'),(331,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:08'),(332,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:09'),(333,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:09'),(334,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:09'),(335,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:09'),(336,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:09'),(337,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:09'),(338,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:10'),(339,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:10'),(340,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:10'),(341,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:10'),(342,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:10'),(343,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:10'),(344,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:11'),(345,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:11'),(346,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 15:51:11'),(347,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:21'),(348,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:21'),(349,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:21'),(350,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:21'),(351,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:22'),(352,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:22'),(353,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:22'),(354,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:22'),(355,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:22'),(356,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:22'),(357,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:22'),(358,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:23'),(359,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:23'),(360,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:23'),(361,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:23'),(362,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:02:23'),(363,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:16'),(364,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:16'),(365,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:17'),(366,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:17'),(367,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:17'),(368,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:17'),(369,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:17'),(370,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:17'),(371,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:17'),(372,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:18'),(373,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:18'),(374,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:18'),(375,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:18'),(376,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:18'),(377,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:19'),(378,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:09:19'),(379,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:54'),(380,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:54'),(381,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:54'),(382,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:54'),(383,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:54'),(384,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:54'),(385,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:55'),(386,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:55'),(387,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:55'),(388,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:55'),(389,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:55'),(390,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:55'),(391,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:56'),(392,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:56'),(393,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:56'),(394,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:20:56'),(395,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:06'),(396,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:06'),(397,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:06'),(398,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:06'),(399,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:07'),(400,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:07'),(401,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:07'),(402,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:07'),(403,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:07'),(404,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:07'),(405,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:08'),(406,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:08'),(407,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:08'),(408,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:08'),(409,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:09'),(410,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-15 16:26:09'),(411,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:25'),(412,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:25'),(413,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:25'),(414,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:25'),(415,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:25'),(416,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:25'),(417,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:26'),(418,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:26'),(419,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:26'),(420,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:26'),(421,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:26'),(422,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:26'),(423,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:27'),(424,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:27'),(425,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:27'),(426,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:03:27'),(427,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:42'),(428,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:42'),(429,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:42'),(430,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:42'),(431,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:42'),(432,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:42'),(433,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:43'),(434,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:43'),(435,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:43'),(436,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:43'),(437,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:43'),(438,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:44'),(439,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:44'),(440,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:44'),(441,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:44'),(442,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:06:44'),(443,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:58'),(444,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:58'),(445,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:58'),(446,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:58'),(447,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:58'),(448,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:58'),(449,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:59'),(450,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:59'),(451,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:59'),(452,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:59'),(453,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:59'),(454,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:59'),(455,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:18:59'),(456,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:19:00'),(457,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:19:00'),(458,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:19:00'),(459,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:19:27'),(460,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:19:27'),(461,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:19:27'),(462,NULL,'login_rate_limited','general','faculty@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:27'),(463,NULL,'login_rate_limited','general','accounts@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:27'),(464,NULL,'login_rate_limited','general','hod@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:27'),(465,NULL,'login_rate_limited','general','founder@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:27'),(466,NULL,'login_rate_limited','general','trustee@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:28'),(467,NULL,'login_rate_limited','general','institution@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:28'),(468,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:28'),(469,NULL,'login_rate_limited','general','admissions@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:28'),(470,NULL,'login_rate_limited','general','volunteer@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:28'),(471,NULL,'login_rate_limited','general','meera.nair@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:28'),(472,NULL,'login_rate_limited','general','aarav.s@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:28'),(473,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:28'),(474,NULL,'login_rate_limited','general','admin@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:19:29'),(475,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:56'),(476,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:56'),(477,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:56'),(478,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:57'),(479,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:57'),(480,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:57'),(481,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:57'),(482,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:57'),(483,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:57'),(484,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:57'),(485,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:58'),(486,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:58'),(487,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:58'),(488,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:58'),(489,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:58'),(490,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:27:59'),(491,NULL,'login_rate_limited','general','admin@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:54'),(492,NULL,'login_rate_limited','general','aarav.s@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:54'),(493,NULL,'login_rate_limited','general','donor@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(494,NULL,'login_rate_limited','general','faculty@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(495,NULL,'login_rate_limited','general','accounts@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(496,NULL,'login_rate_limited','general','hod@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(497,NULL,'login_rate_limited','general','founder@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(498,NULL,'login_rate_limited','general','trustee@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(499,NULL,'login_rate_limited','general','institution@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(500,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(501,NULL,'login_rate_limited','general','admissions@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:55'),(502,NULL,'login_rate_limited','general','volunteer@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:56'),(503,NULL,'login_rate_limited','general','meera.nair@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:56'),(504,NULL,'login_rate_limited','general','aarav.s@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:56'),(505,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:56'),(506,NULL,'login_rate_limited','general','admin@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:33:56'),(507,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:34'),(508,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:34'),(509,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:34'),(510,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:34'),(511,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:34'),(512,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:34'),(513,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:34'),(514,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:35'),(515,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:35'),(516,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:35'),(517,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:35'),(518,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:35'),(519,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:35'),(520,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:35'),(521,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:36'),(522,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:39:36'),(523,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:33'),(524,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:33'),(525,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:33'),(526,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:33'),(527,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:33'),(528,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:33'),(529,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:34'),(530,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:34'),(531,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:34'),(532,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:34'),(533,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:34'),(534,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:34'),(535,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:34'),(536,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:35'),(537,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:35'),(538,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:43:35'),(539,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:44:53'),(540,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:44:53'),(541,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 14:44:53'),(542,NULL,'login_rate_limited','general','faculty@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:53'),(543,NULL,'login_rate_limited','general','accounts@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:53'),(544,NULL,'login_rate_limited','general','hod@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(545,NULL,'login_rate_limited','general','founder@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(546,NULL,'login_rate_limited','general','trustee@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(547,NULL,'login_rate_limited','general','institution@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(548,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(549,NULL,'login_rate_limited','general','admissions@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(550,NULL,'login_rate_limited','general','volunteer@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(551,NULL,'login_rate_limited','general','meera.nair@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(552,NULL,'login_rate_limited','general','aarav.s@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(553,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(554,NULL,'login_rate_limited','general','admin@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 14:44:54'),(555,1,'login_locked','general','admin@yserf.org','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','blocked','Account temporarily locked due to failed attempts','2026-12-16 15:58:12'),(556,1,'login_failed','general','admin@yserf.org','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','failed','Invalid credentials','2026-12-16 15:58:22'),(557,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:52'),(558,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:52'),(559,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:52'),(560,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:52'),(561,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:53'),(562,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:53'),(563,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:53'),(564,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:54'),(565,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:54'),(566,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:54'),(567,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:54'),(568,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:55'),(569,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:55'),(570,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:55'),(571,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:56'),(572,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 15:58:56'),(573,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:03'),(574,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:03'),(575,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:03'),(576,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:04'),(577,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:04'),(578,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:05'),(579,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:05'),(580,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:05'),(581,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:05'),(582,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:06'),(583,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:06'),(584,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:06'),(585,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:06'),(586,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:07'),(587,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:07'),(588,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:00:08'),(589,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:05:07'),(590,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-16 16:05:08'),(591,NULL,'login_rate_limited','general','donor@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:08'),(592,NULL,'login_rate_limited','general','faculty@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:08'),(593,NULL,'login_rate_limited','general','accounts@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:08'),(594,NULL,'login_rate_limited','general','hod@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:08'),(595,NULL,'login_rate_limited','general','founder@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:08'),(596,NULL,'login_rate_limited','general','trustee@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:08'),(597,NULL,'login_rate_limited','general','institution@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:08'),(598,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:08'),(599,NULL,'login_rate_limited','general','admissions@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:09'),(600,NULL,'login_rate_limited','general','volunteer@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:09'),(601,NULL,'login_rate_limited','general','meera.nair@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:09'),(602,NULL,'login_rate_limited','general','aarav.s@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:09'),(603,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:09'),(604,NULL,'login_rate_limited','general','admin@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-16 16:05:09'),(605,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:12'),(606,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:12'),(607,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:12'),(608,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:13'),(609,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:13'),(610,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:13'),(611,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:13'),(612,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:13'),(613,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:13'),(614,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:14'),(615,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:14'),(616,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:14'),(617,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:14'),(618,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:14'),(619,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:14'),(620,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:46:15'),(621,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:19'),(622,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:19'),(623,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:19'),(624,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:19'),(625,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:19'),(626,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:19'),(627,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:20'),(628,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:20'),(629,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:20'),(630,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:20'),(631,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:20'),(632,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:20'),(633,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:21'),(634,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:21'),(635,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:21'),(636,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 13:54:21'),(637,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:40'),(638,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:40'),(639,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:40'),(640,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:40'),(641,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:40'),(642,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:40'),(643,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:41'),(644,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:41'),(645,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:41'),(646,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:41'),(647,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:41'),(648,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:41'),(649,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:41'),(650,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:42'),(651,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:42'),(652,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:38:42'),(653,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:16'),(654,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:16'),(655,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:16'),(656,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:17'),(657,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:17'),(658,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:17'),(659,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:17'),(660,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:17'),(661,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:17'),(662,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:17'),(663,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:18'),(664,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:18'),(665,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:18'),(666,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:18'),(667,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:18'),(668,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:47:18'),(669,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:51:41'),(670,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:51:41'),(671,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 14:51:41'),(672,NULL,'login_rate_limited','general','faculty@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:41'),(673,NULL,'login_rate_limited','general','accounts@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:41'),(674,NULL,'login_rate_limited','general','hod@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:41'),(675,NULL,'login_rate_limited','general','founder@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:41'),(676,NULL,'login_rate_limited','general','trustee@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:41'),(677,NULL,'login_rate_limited','general','institution@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:41'),(678,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:42'),(679,NULL,'login_rate_limited','general','admissions@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:42'),(680,NULL,'login_rate_limited','general','volunteer@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:42'),(681,NULL,'login_rate_limited','general','meera.nair@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:42'),(682,NULL,'login_rate_limited','general','aarav.s@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:42'),(683,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:42'),(684,NULL,'login_rate_limited','general','admin@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-17 14:51:43'),(685,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:05'),(686,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:05'),(687,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:05'),(688,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:05'),(689,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:06'),(690,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:06'),(691,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:06'),(692,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:06'),(693,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:06'),(694,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:06'),(695,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:06'),(696,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:07'),(697,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:07'),(698,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:07'),(699,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:07'),(700,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:13:07'),(701,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:07'),(702,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:07'),(703,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:08'),(704,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:08'),(705,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:08'),(706,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:08'),(707,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:08'),(708,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:08'),(709,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:09'),(710,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:09'),(711,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:09'),(712,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:09'),(713,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:09'),(714,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:10'),(715,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:10'),(716,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:14:10'),(717,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:58'),(718,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:58'),(719,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:58'),(720,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:58'),(721,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:59'),(722,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:59'),(723,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:59'),(724,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:59'),(725,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:59'),(726,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:34:59'),(727,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:35:00'),(728,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:35:00'),(729,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:35:00'),(730,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:35:00'),(731,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:35:00'),(732,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:35:00'),(733,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:45'),(734,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:45'),(735,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:45'),(736,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:45'),(737,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:45'),(738,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:46'),(739,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:46'),(740,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:46'),(741,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:46'),(742,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:46'),(743,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:46'),(744,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:47'),(745,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:47'),(746,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:47'),(747,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:47'),(748,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-17 15:43:47'),(749,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:10'),(750,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:10'),(751,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:10'),(752,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:10'),(753,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:11'),(754,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:11'),(755,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:11'),(756,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:11'),(757,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:11'),(758,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:11'),(759,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:12'),(760,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:12'),(761,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:12'),(762,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:12'),(763,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:12'),(764,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 11:57:13'),(765,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:42'),(766,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:42'),(767,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:42'),(768,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:42'),(769,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:42'),(770,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:43'),(771,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:43'),(772,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:43'),(773,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:43'),(774,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:43'),(775,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:43'),(776,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:43'),(777,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:44'),(778,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:44'),(779,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:44'),(780,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-18 12:04:44'),(781,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:11'),(782,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:11'),(783,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:11'),(784,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:11'),(785,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:11'),(786,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:12'),(787,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:12'),(788,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:12'),(789,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:12'),(790,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:12'),(791,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:12'),(792,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:12'),(793,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:13'),(794,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:13'),(795,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:13'),(796,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-21 12:20:13'),(797,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:08'),(798,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:08'),(799,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:08'),(800,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:08'),(801,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:08'),(802,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:08'),(803,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:09'),(804,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:09'),(805,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:09'),(806,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:09'),(807,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:09'),(808,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:09'),(809,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:09'),(810,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:10'),(811,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:10'),(812,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:38:10'),(813,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:23'),(814,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:23'),(815,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:24'),(816,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:24'),(817,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:24'),(818,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:24'),(819,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:24'),(820,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:25'),(821,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:25'),(822,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:25'),(823,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:25'),(824,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:25'),(825,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:26'),(826,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:26'),(827,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:26'),(828,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:46:26'),(829,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:47:57'),(830,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:47:58'),(831,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:47:58'),(832,NULL,'login_rate_limited','general','faculty@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(833,NULL,'login_rate_limited','general','accounts@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(834,NULL,'login_rate_limited','general','hod@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(835,NULL,'login_rate_limited','general','founder@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(836,NULL,'login_rate_limited','general','trustee@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(837,NULL,'login_rate_limited','general','institution@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(838,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(839,NULL,'login_rate_limited','general','admissions@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(840,NULL,'login_rate_limited','general','volunteer@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:58'),(841,NULL,'login_rate_limited','general','meera.nair@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:59'),(842,NULL,'login_rate_limited','general','aarav.s@yserf-scholar.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:59'),(843,NULL,'login_rate_limited','general','office@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:59'),(844,NULL,'login_rate_limited','general','admin@yserf.org','::1','unknown','blocked','Too many failed attempts in 15 minutes','2026-12-23 13:47:59'),(845,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:22'),(846,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:22'),(847,13,'login_failed','general','donor@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:22'),(848,6,'login_failed','general','faculty@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:22'),(849,8,'login_failed','general','accounts@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:23'),(850,4,'login_failed','general','hod@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:23'),(851,2,'login_failed','general','founder@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:23'),(852,3,'login_failed','general','trustee@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:23'),(853,5,'login_failed','general','institution@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:23'),(854,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:23'),(855,9,'login_failed','general','admissions@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:23'),(856,11,'login_failed','general','volunteer@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:24'),(857,12,'login_failed','general','meera.nair@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:24'),(858,10,'login_failed','general','aarav.s@yserf-scholar.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:24'),(859,7,'login_failed','general','office@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:24'),(860,1,'login_failed','general','admin@yserf.org','::1','unknown','failed','Invalid credentials','2026-12-23 13:57:24');
/*!40000 ALTER TABLE `security_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_fee_accounts`
--

DROP TABLE IF EXISTS `student_fee_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_fee_accounts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `total_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `waiver_reason` varchar(255) DEFAULT NULL,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','partial','paid','refunded') NOT NULL DEFAULT 'pending',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sfa_student_course` (`student_id`,`course_id`),
  KEY `fk_sfa_course` (`course_id`),
  CONSTRAINT `fk_sfa_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sfa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_fee_accounts`
--

LOCK TABLES `student_fee_accounts` WRITE;
/*!40000 ALTER TABLE `student_fee_accounts` DISABLE KEYS */;
/*!40000 ALTER TABLE `student_fee_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `students` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `admission_id` bigint(20) unsigned DEFAULT NULL,
  `registration_no` varchar(80) NOT NULL,
  `enrollment_no` varchar(80) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `father_name` varchar(150) DEFAULT NULL,
  `mother_name` varchar(150) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `batch_id` bigint(20) unsigned DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `institution_id` bigint(20) unsigned DEFAULT NULL,
  `session_label` varchar(40) NOT NULL DEFAULT '2026-27',
  `centre_name` varchar(190) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `workflow_step` tinyint(3) unsigned NOT NULL DEFAULT 3,
  `status` varchar(30) NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `registration_no` (`registration_no`),
  UNIQUE KEY `enrollment_no` (`enrollment_no`),
  KEY `idx_students_dept` (`department_id`,`status`),
  KEY `idx_students_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,10,NULL,'YSERF/2026/PRG/0101','YSF/26/ENR/0101','Aarav Srivastava','Harish Chandra Srivastava','Pratibha Srivastava','2004-03-18','aarav.s@yserf-scholar.org','+91 98391 44510','B-42, Indira Nagar, Sector 12, Lucknow, UP',9,1,13,NULL,'2026-27','YSERF Main Centre, Ghatampur, Kanpur Nagar',NULL,7,'active','2026-12-12 20:04:12'),(2,12,NULL,'YSERF/2026/RES/0102','YSF/26/ENR/0102','Meera Nair','Krishnan Kutty Nair','Geetha Nair','2002-11-04','meera.nair@yserf-scholar.org','+91 94150 77821','18, Civil Lines, Lucknow, UP',45,2,2,NULL,'2026-27','YSERF Research & Skill Hub, Kanpur Nagar',NULL,7,'active','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trustees`
--

DROP TABLE IF EXISTS `trustees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `trustees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name_en` varchar(150) NOT NULL,
  `name_hi` varchar(150) DEFAULT NULL,
  `designation_en` varchar(150) NOT NULL,
  `designation_hi` varchar(150) DEFAULT NULL,
  `bio_en` text DEFAULT NULL,
  `bio_hi` text DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 10,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trustees`
--

LOCK TABLES `trustees` WRITE;
/*!40000 ALTER TABLE `trustees` DISABLE KEYS */;
INSERT INTO `trustees` VALUES (1,'Mr. Shubham Sachan','श्री शुभम सचान','Founder','संस्थापक','Founder of Yuva Shakti Education, Research & Social Welfare Foundation, guiding institutional mission, governance integrity, and social impact.','युवा शक्ति शिक्षा, अनुसंधान एवं समाज कल्याण फाउंडेशन के संस्थापक, जो संस्थागत उद्देश्य, सुशासन और सामाजिक प्रभाव का मार्गदर्शन करते हैं।','assets/images/leadership/shubham-sachan.webp',1,1),(2,'Aakash Pandey','आकाश पाण्डेय','Head of IT & Media','आईटी एवं मीडिया प्रमुख','Leads digital infrastructure, institutional web platforms, ERP governance systems, and official YSERF media communications.','संस्था की डिजिटल संरचना, वेब पोर्टल, ईआरपी प्रणाली और आधिकारिक मीडिया संचार का नेतृत्व करते हैं।','assets/images/leadership/aakash-pandey.webp',2,1),(3,'Mr. Sanjay Sahi','श्री संजय साही','Board of Trustees','न्यासी मंडल','Member of the Board of Trustees supporting foundation oversight, institutional initiatives, and transparent community programmes.','न्यासी मंडल के सदस्य, जो संस्थागत निरीक्षण, पहलों और पारदर्शी सामुदायिक कार्यक्रमों का मार्गदर्शन करते हैं।','assets/images/leadership/sanjay-sahi.webp',3,1),(4,'Mrs. Diviya','श्रीमती दिव्या','Board of Trustees','न्यासी मंडल','Member of the Board of Trustees contributing to educational outreach, women & community welfare, and trust stewardship.','न्यासी मंडल की सदस्य, जो शैक्षणिक विस्तार, महिला एवं सामुदायिक कल्याण तथा न्यास संचालन में योगदान देती हैं।','assets/images/leadership/mrs-diviya.webp',4,1),(5,'Ms. Richa Sachan','सुश्री ऋचा सचान','Board of Trustees','न्यासी मंडल','Member of the Board of Trustees advancing academic engagement, youth development initiatives, and institutional governance.','न्यासी मंडल की सदस्य, जो शैक्षणिक सहभागिता, युवा विकास पहलों और संस्थागत सुशासन को आगे बढ़ाती हैं।','assets/images/leadership/richa-sachan.webp',5,1),(6,'Rishab Sachan','ऋषभ सचान','Board of Trustees','न्यासी मंडल','Member of the Board of Trustees supporting foundation operations, collaborative programmes, and community welfare growth.','न्यासी मंडल के सदस्य, जो संस्थागत संचालन, सहयोगी कार्यक्रमों और समाज कल्याण विस्तार में सहयोग करते हैं।','assets/images/leadership/rishab-sachan.webp',6,1),(7,'Sankalp Sachan','संकल्प सचान','Board of Trustees','न्यासी मंडल','Member of the Board of Trustees guiding strategic outreach, youth empowerment programmes, and accountable mission delivery.','न्यासी मंडल के सदस्य, जो रणनीतिक विस्तार, युवा सशक्तिकरण कार्यक्रमों और उत्तरदायी कार्यप्रणाली का मार्गदर्शन करते हैं।','assets/images/leadership/sankalp-sachan.webp',7,1),(8,'Suyash Sachan','सुयश सचान','Board of Trustees','न्यासी मंडल','Member of the Board of Trustees supporting educational development, organisational planning, and grassroots welfare action.','न्यासी मंडल के सदस्य, जो शैक्षणिक विकास, संगठनात्मक योजना और जमीनी जनकल्याण कार्यों का समर्थन करते हैं।','assets/images/leadership/suyash-sachan.webp',8,1),(9,'Vibhav Kumar Sachan','विभव कुमार सचान','Board of Trustees','न्यासी मंडल','Member of the Board of Trustees overseeing institutional coordination, programme accountability, and public service mission.','न्यासी मंडल के सदस्य, जो संस्थागत समन्वय, कार्यक्रम उत्तरदायित्व और जनसेवा मिशन का मार्गदर्शन करते हैं।','assets/images/leadership/vibhav-kumar-sachan.webp',9,1);
/*!40000 ALTER TABLE `trustees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `institution_id` bigint(20) unsigned DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_role_scope` (`user_id`,`role_id`,`department_id`,`institution_id`),
  KEY `fk_ur_role` (`role_id`),
  KEY `fk_ur_dept` (`department_id`),
  KEY `fk_ur_inst` (`institution_id`),
  CONSTRAINT `fk_ur_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_ur_inst` FOREIGN KEY (`institution_id`) REFERENCES `institutions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_ur_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ur_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,1,1,13,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(2,2,7,NULL,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(3,3,8,NULL,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(4,4,9,1,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(5,5,10,2,3,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(6,6,4,13,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(7,7,12,10,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(8,8,5,NULL,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(9,9,14,1,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(10,10,2,13,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(11,11,3,11,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(12,12,17,2,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(13,13,18,NULL,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(14,14,19,NULL,NULL,1,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(15,4,4,1,NULL,0,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12'),(16,4,17,2,NULL,0,NULL,'2026-12-12 20:04:12',1,'2026-12-12 20:04:12');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_tasks`
--

DROP TABLE IF EXISTS `user_tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_tasks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `role_slug` varchar(60) DEFAULT NULL,
  `title` varchar(190) NOT NULL,
  `module` varchar(60) NOT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `due_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `action_url` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_tasks_user_status` (`user_id`,`status`),
  KEY `idx_tasks_role_status` (`role_slug`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_tasks`
--

LOCK TABLES `user_tasks` WRITE;
/*!40000 ALTER TABLE `user_tasks` DISABLE KEYS */;
INSERT INTO `user_tasks` VALUES (1,1,'super_admin','Verify production .env and upload approved trustee photographs','admin','high','2026-12-20','pending','portal.php?module=admin&section=org-settings','2026-12-12 20:04:13'),(2,2,'founder_trustee','Review pending FDP expense voucher (₹14,500)','finance','high','2026-12-15','pending','portal.php?module=finance&section=approvals','2026-12-12 20:04:13'),(3,6,'faculty','Update Batch A attendance register for current week','academic','normal','2026-12-14','pending','portal.php?module=academic&section=attendance','2026-12-12 20:04:13'),(4,8,'accounts','Reconcile December fee receipts and 80G ledger','fees','normal','2026-12-18','pending','portal.php?module=fees&section=reconciliation','2026-12-12 20:04:13');
/*!40000 ALTER TABLE `user_tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) unsigned NOT NULL,
  `username` varchar(80) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `institution_id` bigint(20) unsigned DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `status_reason` varchar(255) DEFAULT NULL,
  `preferred_lang` varchar(5) NOT NULL DEFAULT 'en',
  `failed_login_attempts` smallint(5) unsigned NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `password_changed_at` datetime DEFAULT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `idx_users_username` (`username`),
  KEY `fk_users_role` (`role_id`),
  KEY `idx_users_email_active` (`email`,`active`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'admin.it','Aakash Pandey','admin@yserf.org','+91 98390 00001',NULL,13,NULL,'$2y$10$B89uULvQFObfn6uvAOntRu80uL5Xbci0568wZ84qr81FWGIJAWUIS',1,NULL,'active',NULL,'en',67,'2026-12-23 14:12:24','2026-12-12 22:12:22',0,'2026-12-14 19:02:49','::1','2026-12-12 20:04:12','2026-12-23 13:57:24'),(2,7,'founder.trustee','Managing Trustee Office','founder@yserf.org','+91 98390 00002',NULL,NULL,NULL,'$2y$10$Op87vv5g3VazI.9Ef2/XD.speck.h2jFWI4W5aRqPKhk2asN.dAmi',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:23',NULL,1,'2026-12-12 21:48:54','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:23'),(3,8,'board.trustee','Board Governance Member','trustee@yserf.org','+91 98390 00003',NULL,NULL,NULL,'$2y$10$MtGr81/s7fwb7k3d7h6F1et52bm2M.AvxL8KJJqUb09jJ2jcVeAI.',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:23',NULL,1,'2026-12-12 21:48:54','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:23'),(4,9,'kavita.joshi','Dr. Kavita Joshi','hod@yserf.org','+91 98390 00004',NULL,1,NULL,'$2y$10$4uOE0M9It.x8QxgyKnz7YeQxIlV7DGEI63Y7d2T/ts/5y/cmkLdwC',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:23',NULL,1,'2026-12-14 17:39:44','::1','2026-12-12 20:04:12','2026-12-23 13:57:23'),(5,10,'inst.head','Prof. S. K. Dubey','institution@yserf.org','+91 98390 00005',NULL,2,3,'$2y$10$DafBO0.9OMQA7NY5WrNIoumF5glvm1F7VjLwzmm6a3ZqW8MY0V5qu',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:23',NULL,1,'2026-12-12 21:48:55','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:23'),(6,4,'prateek.mishra','Er. Prateek Mishra','faculty@yserf.org','+91 98390 00006',NULL,13,NULL,'$2y$10$vOsEfJFKa1L0cqC/6dD77uHMu7mYKc5Zp6eyJhFt4xB3.dOhbj/7m',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:22',NULL,1,'2026-12-12 21:48:53','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:22'),(7,12,'office.ops','Priyanka Saxena','office@yserf.org','+91 98390 00007',NULL,10,NULL,'$2y$10$1KsR7KE97LGfPCaFYeVC0uZYVbFVTVQZjG8GqAhG08LfJJfOWygRe',1,NULL,'active',NULL,'en',66,'2026-12-23 14:12:24',NULL,1,'2026-12-12 21:48:56','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:24'),(8,5,'accounts.fin','Raghav Gupta','accounts@yserf.org','+91 98390 00008',NULL,NULL,NULL,'$2y$10$ySV/zh7pxxHGUxVkFPxuaOeGZNDPJKh9xj.AueKTKtZiPLsCwidO.',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:23',NULL,1,'2026-12-12 21:48:54','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:23'),(9,14,'admissions.coord','Neha Chaturvedi','admissions@yserf.org','+91 98390 00009',NULL,1,NULL,'$2y$10$fRlPyzwWdae2ovdo7ehPI.rxO8O6cRc1dW9qvdirqTNmBzCtmMJZS',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:23',NULL,1,'2026-12-12 21:48:55','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:23'),(10,2,'aarav.student','Aarav Srivastava','aarav.s@yserf-scholar.org','+91 98391 44510',NULL,13,NULL,'$2y$10$bcbkiEpZgDgec0jhzJ7n1u4EhcEmUO.tHdkOBG8VcfSK.Nhcw.vme',1,NULL,'active',NULL,'en',72,'2026-12-23 14:12:24',NULL,1,'2026-12-12 21:48:57','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:24'),(11,3,'rituja.vol','Rituja Tiwari','volunteer@yserf.org','+91 98390 00011',NULL,11,NULL,'$2y$10$l8lGektRTf6JYtwsCRlBI.dgT1FnMX6wlhuEwN25mu7YTQAI1J0lS',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:24',NULL,1,'2026-12-12 21:48:55','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:24'),(12,17,'meera.research','Meera Nair','meera.nair@yserf-scholar.org','+91 94150 77821',NULL,2,NULL,'$2y$10$TwCjCBjyjMGhN6pvoUFZuOzNbNLZdnneyCLMi5k7xbVfLKUEWR.zm',1,NULL,'active',NULL,'en',33,'2026-12-23 14:12:24',NULL,1,'2026-12-12 21:48:56','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:24'),(13,18,'vikram.donor','Vikramaditya Rao','donor@yserf.org','+91 98390 00013',NULL,NULL,NULL,'$2y$10$ZsolvPf08.BVq4fXL4u6vucEgxmU4Ndx9ZM32N67uBCNOrMyvETka',1,NULL,'active',NULL,'en',38,'2026-12-23 14:12:22',NULL,1,'2026-12-12 21:48:57','127.0.0.1','2026-12-12 20:04:12','2026-12-23 13:57:22'),(14,19,'public.member','Citizen Member','member@yserf.org','+91 98390 00014',NULL,NULL,NULL,'$2y$10$xNXi3zoSruoAeSgVnExABenD0OIkL5EZLDlo0SvTccR4Mql3aYNi2',1,NULL,'active',NULL,'en',0,NULL,NULL,1,NULL,NULL,'2026-12-12 20:04:12','2026-12-12 22:09:45');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `volunteer_applications`
--

DROP TABLE IF EXISTS `volunteer_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `volunteer_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_ref` varchar(50) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `skills` text DEFAULT NULL,
  `availability` text DEFAULT NULL,
  `consent_verified` tinyint(1) NOT NULL DEFAULT 0,
  `consent_version` varchar(30) NOT NULL DEFAULT 'v1.0',
  `consent_recorded_at` datetime DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'submitted',
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `application_ref` (`application_ref`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `volunteer_applications`
--

LOCK TABLES `volunteer_applications` WRITE;
/*!40000 ALTER TABLE `volunteer_applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `volunteer_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `volunteer_assignments`
--

DROP TABLE IF EXISTS `volunteer_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `volunteer_assignments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `volunteer_id` bigint(20) unsigned NOT NULL,
  `project_id` bigint(20) unsigned NOT NULL,
  `role_title` varchar(120) NOT NULL,
  `assigned_date` date NOT NULL,
  `hours_logged` decimal(6,1) NOT NULL DEFAULT 0.0,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `certificate_serial` varchar(80) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_vol_assign_vol` (`volunteer_id`),
  KEY `fk_vol_assign_proj` (`project_id`),
  CONSTRAINT `fk_vol_assign_proj` FOREIGN KEY (`project_id`) REFERENCES `ngo_projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vol_assign_vol` FOREIGN KEY (`volunteer_id`) REFERENCES `volunteers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `volunteer_assignments`
--

LOCK TABLES `volunteer_assignments` WRITE;
/*!40000 ALTER TABLE `volunteer_assignments` DISABLE KEYS */;
INSERT INTO `volunteer_assignments` VALUES (1,1,1,'Field Literacy Coordinator','2026-08-15',48.0,'active',NULL,'2026-12-12 20:04:12');
/*!40000 ALTER TABLE `volunteer_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `volunteers`
--

DROP TABLE IF EXISTS `volunteers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `volunteers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `application_id` bigint(20) unsigned DEFAULT NULL,
  `volunteer_code` varchar(60) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `district` varchar(120) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `availability` varchar(150) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `id_card_serial` varchar(80) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `joined_at` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `volunteer_code` (`volunteer_code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `volunteers`
--

LOCK TABLES `volunteers` WRITE;
/*!40000 ALTER TABLE `volunteers` DISABLE KEYS */;
INSERT INTO `volunteers` VALUES (1,11,NULL,'VOL-2026-001','Rituja Tiwari','volunteer@yserf.org','+91 98390 00011','Lucknow','Digital Literacy, Youth Mentoring & Tailoring Camp','Weekends & Field Camps',NULL,'YSERF-VOL-2026-8001','active','2026-08-01','2026-12-12 20:04:12');
/*!40000 ALTER TABLE `volunteers` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-23 14:06:06
