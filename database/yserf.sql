-- YSERF standalone MySQL/MariaDB installer. Schema and existing application records consolidated from the latest project snapshot and migrations.
CREATE DATABASE IF NOT EXISTS `yserf` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `yserf`;

-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: yserf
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

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admission_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference` varchar(50) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `applicant_name` varchar(150) NOT NULL,
  `guardian_name` varchar(150) DEFAULT NULL,
  `mother_name` varchar(150) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'submitted',
  `consent_verified` tinyint(1) NOT NULL DEFAULT 0,
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `review_notes` varchar(255) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference` (`reference`),
  KEY `fk_admissions_course` (`course_id`),
  CONSTRAINT `fk_admissions_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approvals`
--

LOCK TABLES `approvals` WRITE;
/*!40000 ALTER TABLE `approvals` DISABLE KEYS */;
INSERT INTO `approvals` VALUES (1,'finance','finance_transaction',3,'Approve National FDP Speaker Honorarium Voucher (₹14,500)',8,'founder_trustee',NULL,'pending',NULL,NULL,NULL,'2026-12-12 00:26:06'),(2,'academic','admission',1,'Review Pending Course Admission Applications',7,'admission_coordinator',NULL,'pending',NULL,NULL,NULL,'2026-12-12 00:26:06');
/*!40000 ALTER TABLE `approvals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assessments`
--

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
INSERT INTO `assessments` VALUES (1,1,9,'Term End Examination - Python','final',300.00,'2026-11-20',6,'published','2026-12-12 00:26:06'),(2,2,45,'Research Methodology Evaluation','final',300.00,'2026-11-25',4,'published','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `assessments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_records`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_records`
--

LOCK TABLES `attendance_records` WRITE;
/*!40000 ALTER TABLE `attendance_records` DISABLE KEYS */;
INSERT INTO `attendance_records` VALUES (1,1,1,'2026-12-10','present',6,NULL,'2026-12-12 00:26:06'),(2,1,1,'2026-12-11','present',6,NULL,'2026-12-12 00:26:06'),(3,2,2,'2026-12-11','present',4,NULL,'2026-12-12 00:26:06');
/*!40000 ALTER TABLE `attendance_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,NULL,'admission.submit','admission_application',1,NULL,'{\"reference\":\"YSERF-ADM-2026-0001\"}','Public admission submitted','::1','2026-12-12 00:48:07'),(2,NULL,'admission.submit','admission_application',2,NULL,'{\"reference\":\"YSERF-ADM-2026-0002\"}','Public admission submitted','::1','2026-12-12 00:50:06'),(3,NULL,'admission.submit','admission_application',3,NULL,'{\"reference\":\"YSERF-ADM-2026-0003\"}','Public admission submitted','::1','2026-12-12 00:58:43'),(4,NULL,'admission.submit','admission_application',4,NULL,'{\"reference\":\"YSERF-ADM-2026-0004\"}','Public admission submitted','::1','2026-12-12 01:07:09'),(5,NULL,'admission.submit','admission_application',5,NULL,'{\"reference\":\"YSERF-ADM-2026-0005\"}','Public admission submitted','::1','2026-12-12 01:07:49'),(6,NULL,'admission.submit','admission_application',6,NULL,'{\"reference\":\"YSERF-ADM-2026-0006\"}','Public admission submitted','::1','2026-12-12 01:39:10'),(7,7,'cms.post.create','cms_post',8,NULL,'{\"status\":\"pending_review\"}',NULL,'::1','2026-12-12 01:39:11'),(8,NULL,'admission.submit','admission_application',7,NULL,'{\"reference\":\"YSERF-ADM-2026-0007\"}','Public admission submitted','::1','2026-12-12 01:42:32'),(9,7,'cms.post.create','cms_post',9,NULL,'{\"status\":\"pending_review\"}',NULL,'::1','2026-12-12 01:42:33'),(10,NULL,'admission.submit','admission_application',8,NULL,'{\"reference\":\"YSERF-ADM-2026-0008\"}','Public admission submitted','::1','2026-12-12 02:02:41'),(11,7,'cms.post.create','cms_post',10,NULL,'{\"status\":\"pending_review\"}',NULL,'::1','2026-12-12 02:02:42'),(12,43,'user.register','registration_application',43,NULL,'{\"role\":\"faculty\",\"ref\":\"YSERF-USR-2026-0001\"}','Self-registration created','::1','2026-12-12 02:03:32'),(13,1,'registration.approve','registration_application',1,'{\"status\":\"pending_approval\"}','{\"status\":\"approved\"}','Approved by administrator','::1','2026-12-12 02:03:33'),(14,1,'user.status_change','user',43,NULL,'{\"status\":\"suspended\"}','Automated suspension test','::1','2026-12-12 02:03:33'),(15,1,'user.status_change','user',43,NULL,'{\"status\":\"active\"}','Reactivated for reset test','::1','2026-12-12 02:03:33'),(16,44,'user.register','registration_application',44,NULL,'{\"role\":\"public_user\",\"ref\":\"YSERF-USR-2026-0002\"}','Self-registration created','::1','2026-12-12 02:03:33'),(18,1,'registration.approve','registration_application',3,'{\"status\":\"pending_approval\"}','{\"status\":\"approved\"}','Approved by administrator','::1','2026-12-12 02:16:56'),(19,1,'user.status_change','user',45,NULL,'{\"status\":\"suspended\"}','Automated suspension test','::1','2026-12-12 02:16:57'),(20,1,'user.status_change','user',45,NULL,'{\"status\":\"active\"}','Reactivated for reset test','::1','2026-12-12 02:16:57'),(23,1,'registration.approve','registration_application',5,'{\"status\":\"pending_approval\"}','{\"status\":\"approved\"}','Approved by administrator','::1','2026-12-12 02:18:23'),(24,1,'user.status_change','user',47,NULL,'{\"status\":\"suspended\"}','Automated suspension test','::1','2026-12-12 02:18:23'),(25,1,'user.status_change','user',47,NULL,'{\"status\":\"active\"}','Reactivated for reset test','::1','2026-12-12 02:18:23'),(28,NULL,'admission.submit','admission_application',9,NULL,'{\"reference\":\"YSERF-ADM-2026-0009\"}','Public admission submitted','::1','2026-12-12 02:20:20'),(29,7,'cms.post.create','cms_post',11,NULL,'{\"status\":\"pending_review\"}',NULL,'::1','2026-12-12 02:20:20'),(31,1,'registration.approve','registration_application',7,'{\"status\":\"pending_approval\"}','{\"status\":\"approved\"}','Approved by administrator','::1','2026-12-12 02:20:22'),(32,1,'user.status_change','user',49,NULL,'{\"status\":\"suspended\"}','Automated suspension test','::1','2026-12-12 02:20:23'),(33,1,'user.status_change','user',49,NULL,'{\"status\":\"active\"}','Reactivated for reset test','::1','2026-12-12 02:20:23');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `award_categories`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
-- Table structure for table `award_nominations`
--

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
INSERT INTO `award_nominations` VALUES (1,3,'Dr. Kavita Joshi','hod@yserf.org','Outstanding leadership in teacher training, research mentorship, and community education.',96.50,'awarded','YSERF-AWD-2026-7001','2026-11-25 10:00:00','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `award_nominations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `batches`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `batches`
--

LOCK TABLES `batches` WRITE;
/*!40000 ALTER TABLE `batches` DISABLE KEYS */;
INSERT INTO `batches` VALUES (1,9,13,'BATCH-2026-PY01','Python Programming Batch A (2026-27)',6,'2026-27','2026-08-01',NULL,'Mon–Fri • 10:00 AM – 12:00 PM','active','2026-12-12 00:26:06'),(2,45,2,'BATCH-2026-RM01','Research Methodology Cohort (2026-27)',4,'2026-27','2026-08-10',NULL,'Tue–Sat • 02:00 PM – 04:00 PM','active','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `board_resolutions`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `board_resolutions`
--

LOCK TABLES `board_resolutions` WRITE;
/*!40000 ALTER TABLE `board_resolutions` DISABLE KEYS */;
INSERT INTO `board_resolutions` VALUES (1,'RES-BOD-2026-01','Adoption of Unified ERP, RBAC & Document Verification Standards','2026-11-10','Approved central PostgreSQL/MySQL transactional serial allocation and strict Prohibition on unauthorised degree/diploma issuance until statutory approval.','approved',5,'2026-12-12 00:26:06'),(2,'RES-BOD-2026-02','Launch of Rural Digital Literacy Hubs in 18 Gram Panchayats','2026-12-01','Sanctioned initial community outreach budget and volunteer deployment guidelines.','approved',5,'2026-12-12 00:26:06');
/*!40000 ALTER TABLE `board_resolutions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cms_pages`
--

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
INSERT INTO `cms_pages` VALUES (1,'home','YSERF — Yuva Shakti Education, Research & Social Welfare Foundation','YSERF — युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन','An integrated institutional platform for education, research, vocational skills, and social welfare.','शिक्षा, अनुसंधान और समाज कल्याण का एकीकृत मंच।','YSERF — Yuva Shakti Education, Research & Social Welfare Foundation','Official institutional portal of YSERF covering 13 departments, 73 courses, Chapter 54 research labs, NGO initiatives, and QR credential verification.','YSERF, Yuva Shakti Foundation, Education, Research, Skill Development, NGO, Kanpur Nagar',NULL,NULL,'index,follow','published',NULL,NULL,'2026-12-12 01:29:12',NULL,'2026-12-12 01:29:12',NULL),(2,'about','About YSERF — Institutional Profile','YSERF संस्थान परिचय','Yuva Shakti Education, Research & Social Welfare Foundation (ESTD. 2026) bridges accessible skill education, open research, and community welfare.','युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन (स्थापना 2026) सुलभ शिक्षा, मुक्त शोध और समाज कल्याण के लिए समर्पित है।','About YSERF — Institutional Profile','Learn about YSERF mission, registered office in Kanpur Nagar, departments, and statutory governance.','About YSERF, Foundation Profile, Kanpur Nagar',NULL,NULL,'index,follow','published',NULL,NULL,'2026-12-12 01:29:12',NULL,'2026-12-12 01:29:12',NULL),(3,'vision','Vision, Mission & Objectives','दृष्टि, लक्ष्य एवं उद्देश्य','Empowering Youth, Enriching Society, Building a Sustainable Future through Education, Research, Innovation, Skill Development, and Social Welfare.','शिक्षा, अनुसंधान, नवाचार, कौशल विकास और समाज कल्याण के माध्यम से युवा सशक्तिकरण एवं सतत विकास।','Vision, Mission & Objectives — YSERF','Official motto, vision, mission pillars, and institutional objectives of YSERF.','YSERF Vision, Mission, Motto',NULL,NULL,'index,follow','published',NULL,NULL,'2026-12-12 01:29:12',NULL,'2026-12-12 01:29:12',NULL),(4,'policies','Policies, Privacy & Legal Governance','नीतियाँ, गोपनीयता एवं विधिक सूचना','Statutory Registry Status: TBC. Student, child, donor, and beneficiary records are protected under strict server-side RBAC.','वैधानिक स्थिति: TBC. विद्यार्थी, लाभार्थी एवं दानदाता डेटा पूर्णतः सुरक्षित और भूमिका-नियंत्रित है।','Policies & Legal — YSERF','Statutory disclosures, credential policies, privacy protections, and donation terms of YSERF.','YSERF Policies, Privacy, 80G, Statutory Registry',NULL,NULL,'index,follow','published',NULL,NULL,'2026-12-12 01:29:12',NULL,'2026-12-12 01:29:12',NULL);
/*!40000 ALTER TABLE `cms_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cms_posts`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cms_posts`
--

LOCK TABLES `cms_posts` WRITE;
/*!40000 ALTER TABLE `cms_posts` DISABLE KEYS */;
INSERT INTO `cms_posts` VALUES (1,'news','news-1','Admissions Open for 73 Certificate & Vocational Programs (2026–27)','सत्र 2026–27 के 73 प्रमाणपत्र एवं कौशल पाठ्यक्रमों में प्रवेश प्रारंभ','Applications are now open across Computer & IT, Programming, Teaching, Vocational Trades, and Research Methodology.','कंप्यूटर, प्रोग्रामिंग, शिक्षण, व्यावसायिक कौशल एवं शोध पाठ्यक्रमों में ऑनलाइन आवेदन प्रारंभ।',NULL,NULL,'assets/images/courses/it-classroom.webp','Admissions',NULL,10,'2026-12-05',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 00:26:06','2026-12-12 01:42:29',NULL),(2,'news','news-2','Call for Papers: National FDP & Annual Education Data Symposium','राष्ट्रीय एफडीपी एवं वार्षिक शिक्षा संगोष्ठी हेतु शोध पत्र आमंत्रण','Faculty members, scholars, and practitioners invited to register for Jan–Feb 2027 hybrid academic events.','शिक्षकों और शोधकर्ताओं को जनवरी–फरवरी 2027 की राष्ट्रीय संगोष्ठी में सहभागिता हेतु आमंत्रण।',NULL,NULL,'assets/images/events/conference-fdp.webp','Research & FDP',NULL,10,'2026-12-08',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 00:26:06','2026-12-12 01:42:29',NULL),(3,'news','news-3','640+ Rural Youth Reached Through Digital Bridge Learning Hubs','ग्रामीण डिजिटल शिक्षण केंद्रों से 640+ युवाओं को मिला प्रशिक्षण','Volunteer coordinators completed weekend literacy and youth mentoring camps across 18 Gram Panchayats.','18 ग्राम पंचायतों में स्वयंसेवकों द्वारा साप्ताहिक डिजिटल साक्षरता शिविर संपन्न।',NULL,NULL,'assets/images/ngo/rural-literacy.webp','NGO Impact',NULL,10,'2026-12-10',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 00:26:06','2026-12-12 01:42:29',NULL),(4,'gallery','gallery-4','YSERF Skill Development & Digital Classroom Orientation','वाईएसईआरएफ कौशल विकास एवं डिजिटल कक्षा उन्मुखीकरण','Practical hands-on learning session at YSERF training hub.','प्रशिक्षण केंद्र में व्यावहारिक शिक्षण सत्र।',NULL,NULL,'assets/images/gallery/classroom-session.webp','Campus & Labs',NULL,10,'2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 00:26:06','2026-12-12 01:42:29',NULL),(5,'gallery','gallery-5','Community Welfare & Environmental Stewardship Camp','सामुदायिक कल्याण एवं पर्यावरण संरक्षण शिविर','Volunteers and community leaders collaborating on local welfare initiatives.','स्वयंसेवकों एवं नागरिकों का सामुदायिक सेवा अभियान।',NULL,NULL,'assets/images/gallery/welfare-drive.webp','Social Welfare',NULL,10,'2026-12-04',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 00:26:06','2026-12-12 01:42:29',NULL),(6,'gallery','gallery-6','Annual Academic & Leadership Recognition Ceremony','वार्षिक शैक्षणिक एवं नेतृत्व सम्मान समारोह','Honouring educators, researchers, and social contributors.','शिक्षकों, शोधकर्ताओं और समाजसेवियों का सम्मान।',NULL,NULL,'assets/images/gallery/award-honour.webp','Awards & Events',NULL,10,'2026-11-25',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 00:26:06','2026-12-12 01:42:29',NULL),(7,'announcement','announcement-7','2026–27 Academic Session & QR Certificate Verification Portal Live','शैक्षणिक सत्र 2026–27 एवं क्यूआर प्रमाणपत्र सत्यापन पोर्टल सक्रिय','All newly issued certificates and 80G donation receipts carry server-allocated serial numbers verifiable online.','सभी प्रमाणपत्र एवं 80G दान रसीदें ऑनलाइन सत्यापन योग्य हैं।',NULL,NULL,NULL,'Notice',NULL,10,'2026-12-11',NULL,NULL,NULL,NULL,NULL,NULL,'published',NULL,NULL,'2026-12-12 00:26:06','2026-12-12 01:42:29',NULL);
/*!40000 ALTER TABLE `cms_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_enquiries`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_enquiries`
--

LOCK TABLES `contact_enquiries` WRITE;
/*!40000 ALTER TABLE `contact_enquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_enquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `content_revisions`
--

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
INSERT INTO `content_revisions` VALUES (1,'cms_post',8,1,'{\"module\":\"cms\",\"section\":\"news\",\"csrfToken\":\"3af351bd27adc8829fe4bcde1a9a232774c287e5ebddafc2a8a4434fcd6bb47f\",\"op\":\"save_cms_post\",\"post_type\":\"news\",\"title_en\":\"MakerChecker Smoke News\",\"status\":\"published\"}','pending_review',7,'Created post','2026-12-12 01:39:11'),(2,'cms_post',9,1,'{\"module\":\"cms\",\"section\":\"news\",\"csrfToken\":\"8fe697dfc34d63a49bd3a37484e40f374cd4179dfb2fabad363ded4a716e27c0\",\"op\":\"save_cms_post\",\"post_type\":\"news\",\"title_en\":\"MakerChecker Smoke News\",\"status\":\"published\"}','pending_review',7,'Created post','2026-12-12 01:42:33'),(3,'cms_post',10,1,'{\"module\":\"cms\",\"section\":\"news\",\"csrfToken\":\"e80a333f116bf811cab717ace9fbd394bf5f4cc5b364e3d7879ab3518cab3e57\",\"op\":\"save_cms_post\",\"post_type\":\"news\",\"title_en\":\"MakerChecker Smoke News\",\"status\":\"published\"}','pending_review',7,'Created post','2026-12-12 02:02:42'),(4,'cms_post',11,1,'{\"module\":\"cms\",\"section\":\"news\",\"csrfToken\":\"71b4da5e88b6b9460d27f14f7127c36e53aa7eeff59900195d06400b0864a199\",\"op\":\"save_cms_post\",\"post_type\":\"news\",\"title_en\":\"MakerChecker Smoke News\",\"status\":\"published\"}','pending_review',7,'Created post','2026-12-12 02:20:20');
/*!40000 ALTER TABLE `content_revisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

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
  `mode` varchar(50) DEFAULT NULL,
  `eligibility` text DEFAULT NULL,
  `fees` decimal(12,2) NOT NULL DEFAULT 0.00,
  `certificate_type` varchar(100) DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=220 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-01','Basic Computer Certificate',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','10th / 12th Pass',2200.00,'YSERF QR Certificate','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 00:26:05','2026-12-12 00:26:05'),(2,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-02','Advanced Computer Applications',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','10th / 12th Pass',2200.00,'YSERF QR Certificate','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 00:26:05','2026-12-12 00:26:05'),(3,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-03','CCC Preparation',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','10th / 12th Pass',2200.00,'YSERF QR Certificate','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 00:26:05','2026-12-12 00:26:05'),(4,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-04','MS Office (Word, Excel, PowerPoint)',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','10th / 12th Pass',2200.00,'YSERF QR Certificate','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(5,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-05','Advanced Excel & Data Analytics',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','10th / 12th Pass',2200.00,'YSERF QR Certificate','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(6,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-06','Tally Prime with GST',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','10th / 12th Pass',2200.00,'YSERF QR Certificate','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(7,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-07','Computer Typing (Hindi & English)',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','10th / 12th Pass',2200.00,'YSERF QR Certificate','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(8,13,'Computer & IT Courses','कंप्यूटर एवं आईटी','CRS-1-08','Desktop Publishing (DTP)',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','10th / 12th Pass',2200.00,'YSERF QR Certificate','assets/images/courses/it-classroom.webp','Rahul Kushwaha',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(9,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-01','Python Programming',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(10,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-02','C & C++ Programming',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(11,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-03','Java Programming',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(12,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-04','Web Development (HTML, CSS, JavaScript)',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(13,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-05','Full Stack Development',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(14,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-06','Artificial Intelligence (AI)',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(15,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-07','Machine Learning',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(16,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-08','Data Science',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(17,13,'Programming & Technology','प्रोग्रामिंग एवं तकनीक','CRS-2-09','Cyber Security',NULL,NULL,NULL,'4–6 Months','Hybrid / Classroom','12th / Graduate / Tech Learners',3800.00,'YSERF QR Certificate','assets/images/courses/programming-lab.webp','Er. Prateek Mishra',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(18,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-01','Graphic Designing',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(19,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-02','Adobe Photoshop',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(20,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-03','CorelDRAW',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(21,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-04','Video Editing',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(22,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-05','Digital Marketing',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(23,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-06','Social Media Management',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(24,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-07','Canva Designing',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(25,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-08','AI Tools & Prompt Engineering',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(26,13,'Digital Skills & Graphic Design','डिजिटल स्किल्स व ग्राफिक डिज़ाइन','CRS-3-09','Website Designing',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','10th Pass & Creative Learners',2600.00,'YSERF QR Certificate','assets/images/courses/design-studio.webp','Neha Chaturvedi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(27,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-01','English Speaking Certificate',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(28,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-02','Spoken English',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(29,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-03','Basic Mathematics',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(30,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-04','Primary Education Foundation',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(31,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-05','Child Development & Learning',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(32,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-06','Teaching Skills Development',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(33,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-07','Classroom Management',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(34,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-08','Educational Technology',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(35,1,'Education & Teaching Courses','शिक्षा एवं शिक्षण कौशल','CRS-4-09','Basic Science & General Knowledge',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','12th / Graduate / Aspiring Educators',2500.00,'YSERF QR Certificate','assets/images/departments/education.webp','Dr. Kavita Joshi',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(36,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-01','Tailoring & Fashion Designing',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(37,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-02','Beautician Training',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(38,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-03','Entrepreneurship Development',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(39,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-04','Mobile Repairing',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(40,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-05','Electrical Training',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(41,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-06','Plumbing Skills',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(42,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-07','Food Processing',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(43,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-08','Handicraft Training',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(44,3,'Skill Development & Vocational Courses','कौशल विकास एवं व्यावसायिक','CRS-5-09','Self Employment Training',NULL,NULL,NULL,'3–6 Months','Hybrid / Classroom','8th / 10th / 12th & Youth/Women',1800.00,'YSERF QR Certificate','assets/images/courses/skill-workshop.webp','Sunita Prajapati',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(45,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-01','Research Methodology',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(46,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-02','Academic Writing',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(47,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-03','Research Paper Writing',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(48,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-04','Literature Review',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(49,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-05','Statistical Analysis (SPSS)',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(50,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-06','Python for Research',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(51,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-07','Data Collection & Analysis',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(52,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-08','Reference Management (Mendeley, Zotero)',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(53,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-09','Intellectual Property Rights (IPR)',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(54,2,'Research & Academic Programs','अनुसंधान एवं अकादमिक','CRS-6-10','Research Ethics & Publication Ethics',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','UG / PG / PhD Scholars & Faculty',3200.00,'YSERF QR Certificate','assets/images/research/research-lab.webp','Prof. S. K. Dubey',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(55,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-01','Women Empowerment Training',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(56,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-02','Child Rights Awareness',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(57,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-03','Rural Development Training',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(58,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-04','Health & Hygiene Awareness',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(59,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-05','Environmental Awareness',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(60,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-06','Disaster Management Awareness',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(61,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-07','Financial Literacy',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(62,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-08','Self Help Group (SHG) Training',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(63,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-09','NGO Management & Leadership',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(64,11,'Social Welfare & Community Development','समाज कल्याण एवं सामुदायिक विकास','CRS-7-10','Social Entrepreneurship',NULL,NULL,NULL,'2–3 Months','Hybrid / Classroom','Open to Students, SHGs & Volunteers',1500.00,'YSERF QR Certificate','assets/images/ngo/community-development.webp','Rajeshwar Prasad',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(65,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-01','Office Administration',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(66,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-02','Computerized Accounting',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(67,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-03','HR Management',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(68,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-04','Project Management',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(69,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-05','NGO Management',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(70,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-06','Advanced Excel for Office',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(71,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-07','Data Entry Operator',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(72,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-08','Communication & Personality Development',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(73,10,'Professional & Office Management','ऑफिस एवं प्रोफेशनल मैनेजमेंट','CRS-8-09','Leadership Development',NULL,NULL,NULL,'3 Months','Hybrid / Classroom','12th / Graduate / Job Seekers',2400.00,'YSERF QR Certificate','assets/images/courses/office-management.webp','Priyanka Saxena',NULL,'published','2026-12-12 00:26:06','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,NULL,'DEPT-01','Education','शिक्षा विभाग','Education for All','सभी के लिए शिक्षा','Education & Tech','Accessible academic programs, teacher training, bridge schooling, and QR-verified student credentials.',NULL,'assets/images/departments/education.webp',NULL,1,'published','2026-12-12 00:26:05'),(2,NULL,'DEPT-02','Research','अनुसंधान विभाग','Research & Innovation','अनुसंधान एवं नवाचार','Education & Tech','Open-access academic journal, thesis repository, Chapter 54 Labs, DOI indexing, FDP workshops, and conferences.',NULL,'assets/images/departments/research.webp',NULL,2,'published','2026-12-12 00:26:05'),(3,NULL,'DEPT-03','Skill Development','कौशल विकास विभाग','Skill India','कौशल भारत','Youth & Awards','Job-ready vocational training including Tailoring, Beautician, Mobile Repairing, Electrical, Plumbing & Handicrafts.',NULL,'assets/images/departments/skill.webp',NULL,3,'published','2026-12-12 00:26:05'),(4,NULL,'DEPT-04','Women & Child','महिला एवं बाल विकास','Women & Child Welfare','महिला एवं बाल कल्याण','Social & Health','Women empowerment training, child rights awareness, maternal & child nutrition, and Self Help Group (SHG) support.',NULL,'assets/images/departments/women-child.webp',NULL,4,'published','2026-12-12 00:26:05'),(5,NULL,'DEPT-05','Health','स्वास्थ्य विभाग','Health for All','सभी के लिए स्वास्थ्य','Social & Health','Preventive healthcare camps, Yoga & Meditation wellness, health & hygiene awareness, and healthcare research.',NULL,'assets/images/departments/health.webp',NULL,5,'published','2026-12-12 00:26:05'),(6,NULL,'DEPT-06','Food & Clothing','भोजन एवं वस्त्र सहायता','Hunger & Poverty Relief','भूख एवं गरीबी उन्मूलन','Social & Health','Community food distribution drives, winter clothing & blanket banks, and emergency ration support for vulnerable families.',NULL,'assets/images/departments/welfare.webp',NULL,6,'published','2026-12-12 00:26:05'),(7,NULL,'DEPT-07','Environment','पर्यावरण विभाग','Green India','हरित भारत','Rural & Green','Tree plantation campaigns, water conservation centres, environmental awareness, and climate-resilient practices.',NULL,'assets/images/departments/environment.webp',NULL,7,'published','2026-12-12 00:26:05'),(8,NULL,'DEPT-08','Rural Development','ग्रामीण विकास विभाग','Rural Transformation','ग्रामीण रूपांतरण','Rural & Green','Farmer Training, Organic Farming, Soil Testing Labs, Village Resource Centres, and Smart Village Development.',NULL,'assets/images/departments/rural.webp',NULL,8,'published','2026-12-12 00:26:05'),(9,NULL,'DEPT-09','Tribal Welfare','जनजातीय कल्याण विभाग','Inclusive Development','समावेशी विकास','Rural & Green','Equitable access to education, cultural preservation, healthcare outreach, and livelihood linkages for tribal communities.',NULL,'assets/images/departments/welfare.webp',NULL,9,'published','2026-12-12 00:26:05'),(10,NULL,'DEPT-10','Entrepreneurship','उद्यमिता विकास विभाग','Youth Empowerment','युवा सशक्तिकरण','Youth & Awards','Incubation & Startup Centres, micro-enterprise mentoring, financial literacy, and youth leadership development.',NULL,'assets/images/departments/skill.webp',NULL,10,'published','2026-12-12 00:26:05'),(11,NULL,'DEPT-11','Social Welfare','समाज कल्याण विभाग','Social Impact','सामाजिक प्रभाव','Social & Health','Integrated CSR partnerships, civic awareness, volunteer mobilization, and transparent 80G/12AB impact reporting.',NULL,'assets/images/departments/welfare.webp',NULL,11,'published','2026-12-12 00:26:05'),(12,NULL,'DEPT-12','Awards','पुरस्कार एवं सम्मान विभाग','Yuva Shakti Awards','युवा शक्ति पुरस्कार','Youth & Awards','Conferring National, International, Research, Teacher, Student & Social Service Awards with QR-verified certificates.',NULL,'assets/images/departments/awards.webp',NULL,12,'published','2026-12-12 00:26:05'),(13,NULL,'DEPT-13','Digital Technology','डिजिटल प्रौद्योगिकी विभाग','Digital India','डिजिटल इंडिया','Education & Tech','Computer & IT, Programming (Python, Java, AI, Data Science, Cyber Security), Graphic Design & Digital Portals.',NULL,'assets/images/departments/digital.webp',NULL,13,'published','2026-12-12 00:26:05');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_sequences`
--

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
INSERT INTO `document_sequences` VALUES ('YSERF-ADM',2026,9),('YSERF-AWD',2026,7002),('YSERF-CHR',2026,6202),('YSERF-DON',2026,9002),('YSERF-FDP',2026,8102),('YSERF-FEE',2026,3002),('YSERF-IDC',2026,1002),('YSERF-INT',2026,6102),('YSERF-MKS',2026,2002),('YSERF-PRV',2026,5002),('YSERF-PUB',2026,8303),('YSERF-REG',2026,1002),('YSERF-SEM',2026,8202),('YSERF-USR',2026,8),('YSERF-VOL',2026,8001),('YSERF-WSH',2026,5501);
/*!40000 ALTER TABLE `document_sequences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_templates`
--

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
-- Table structure for table `documents`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
INSERT INTO `documents` VALUES (1,13,NULL,'80G Donation Receipt (दान रसीद)','YSERF-DON-2026-9001','c8eb50726b707d1f00226764924edad02c47b10442d36023edfed5bcdf7c5339','Vikramaditya Rao','gold',NULL,'issued','{\"amount\":\"₹25,000\",\"campaign\":\"Youth Digital & Skill Scholarships\",\"pan\":\"ABCDE1234F\"}',1,NULL,NULL,'2026-10-04 11:30:00',NULL,NULL),(2,4,NULL,'FDP Certificate (फैकल्टी डेवलपमेंट प्रोग्राम)','YSERF-FDP-2026-8101','6999cdaa44af9af5e18d8ffde5ec02e5307c57b901eac159f2ba93fe439e6f19','Dr. Kavita Joshi','emerald',NULL,'issued','{\"program\":\"5-Day National FDP on Outcome-Based Education, AI Tools & Research Methodology\",\"schedule\":\"18–22 Jan 2027 • Hybrid Mode\"}',1,NULL,NULL,'2026-12-11 09:00:00',NULL,NULL),(3,12,2,'Seminar Certificate (सेमिनार प्रमाणपत्र)','YSERF-SEM-2026-8201','749124f4f87675777ab6602c96965d908d84b7d0343f561bd9d2613977c28f08','Meera Nair','navy',NULL,'issued','{\"event\":\"Annual Symposium on Education Data, Scientometrics & Welfare Policy\",\"role\":\"Presenter \\/ Delegate\"}',1,NULL,NULL,'2026-12-11 10:00:00',NULL,NULL),(4,4,NULL,'Publication Certificate (शोध प्रकाशन प्रमाणपत्र)','YSERF-PUB-2026-8301','583c45cd5035d9fb2b0ee3dec44174523791a5f4fa3f41a8b68d3a43f5f6cf7f','Dr. Kavita Joshi, Aarav Srivastava','gold',NULL,'issued','{\"title\":\"Evaluating Attendance Transparency & Learning Continuity in Community Institutes\",\"doi\":\"10.55291\\/yserf.jds.2026.014\"}',1,NULL,NULL,'2026-12-11 11:00:00',NULL,NULL),(5,10,1,'Student Registration Certificate','YSERF-REG-2026-1001','1b1a375ccbd6e6a05e289aa2e10c281e49db3049664a25335c54014b7d2c45ff','Aarav Srivastava','gold',NULL,'issued','{\"reg_no\":\"YSERF\\/2026\\/PRG\\/0101\",\"course\":\"Python Programming\"}',1,NULL,NULL,'2026-08-12 10:00:00',NULL,NULL),(6,10,1,'Student ID Card','YSERF-IDC-2026-1001','68e72104473c6883f874f71a5c16f7b43664a32d03ab733f8e418a0f319578dd','Aarav Srivastava','navy',NULL,'issued','{\"reg_no\":\"YSERF\\/2026\\/PRG\\/0101\",\"course\":\"Python Programming\"}',1,NULL,NULL,'2026-08-12 10:05:00',NULL,NULL),(7,10,1,'Examination Marksheet','YSERF-MKS-2026-2001','ac9a4f4561d9737b14f768b990c484b655b933513d24074b6ddf06db5da4058b','Aarav Srivastava','emerald',NULL,'issued','{\"score\":\"274\\/300 (91.33%)\",\"grade\":\"O\"}',1,NULL,NULL,'2026-11-20 14:00:00',NULL,NULL),(8,11,NULL,'Volunteer ID Card','YSERF-VOL-2026-8001','cbaec86ce57681fc896c4a84a84d644378c74b7461f9a7d8ce3932e07b2b6ac1','Rituja Tiwari','emerald',NULL,'issued','{\"code\":\"VOL-2026-001\",\"district\":\"Lucknow\"}',1,NULL,NULL,'2026-08-01 09:30:00',NULL,NULL),(9,4,NULL,'Excellence Award Certificate','YSERF-AWD-2026-7001','e1624827c5f721680007f8470a6c9fec47244f9478ee616d4c1ea454b437f332','Dr. Kavita Joshi','gold',NULL,'issued','{\"category\":\"Excellence Award\"}',1,NULL,NULL,'2026-11-25 10:00:00',NULL,NULL);
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donation_campaigns`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donation_campaigns`
--

LOCK TABLES `donation_campaigns` WRITE;
/*!40000 ALTER TABLE `donation_campaigns` DISABLE KEYS */;
INSERT INTO `donation_campaigns` VALUES (1,'CMP-SCHOLAR','Youth Digital & Skill Scholarships','युवा डिजिटल एवं कौशल छात्रवृत्ति','Sponsor tuition and digital toolkits for underserved youth enrolling in YSERF vocational and IT courses.',NULL,500000.00,25000.00,'assets/images/courses/it-classroom.webp','active','2026-12-12 00:26:06'),(2,'CMP-LABS','Open Research & Rural Labs','मुक्त अनुसंधान एवं ग्रामीण प्रयोगशाला','Support Chapter 54 rural soil testing, computer literacy, and community innovation labs.',NULL,750000.00,75000.00,'assets/images/research/research-lab.webp','active','2026-12-12 00:26:06'),(3,'CMP-HEALTH','Community Health & Nutrition','सामुदायिक स्वास्थ्य एवं पोषण','Fund preventive medical screening camps, maternal nutrition, and hygiene outreach.',NULL,300000.00,0.00,'assets/images/ngo/community-health.webp','active','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `donation_campaigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donations`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donations`
--

LOCK TABLES `donations` WRITE;
/*!40000 ALTER TABLE `donations` DISABLE KEYS */;
INSERT INTO `donations` VALUES (1,'YSERF-DON-2026-9001',1,13,'Vikramaditya Rao','donor@yserf.org',NULL,'ABCDE1234F',25000.00,'Online',NULL,'धन्यवाद: आपके सहयोग से युवाओं को शिक्षा व कौशल का संबल मिला।','completed','2026-10-04 11:30:00','2026-12-12 00:26:06'),(2,'YSERF-DON-2026-9002',2,NULL,'Narmada Infrastructure CSR','csr@narmada.example',NULL,'AAKCN4410R',75000.00,'NEFT',NULL,'Thank you for advancing open research and rural labs at YSERF.','completed','2026-11-15 15:10:00','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `donations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_verification_tokens`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_verification_tokens`
--

LOCK TABLES `email_verification_tokens` WRITE;
/*!40000 ALTER TABLE `email_verification_tokens` DISABLE KEYS */;
INSERT INTO `email_verification_tokens` VALUES (1,43,'f4658686328a51e69504d1989024ceb479b629afa7226d0b7f5e74776b218483','2026-12-12 21:33:32','2026-12-12 02:03:32','2026-12-12 02:03:32'),(2,44,'ccc2e3853e6b560a5fc74e91bd826e2c605952f682dd9dd17c869f6694b81222','2026-12-12 21:33:33','2026-12-12 02:03:33','2026-12-12 02:03:33');
/*!40000 ALTER TABLE `email_verification_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrolments`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enrolments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `batch_id` bigint(20) unsigned DEFAULT NULL,
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_enrolment` (`student_id`,`course_id`),
  KEY `fk_enrol_course` (`course_id`),
  CONSTRAINT `fk_enrol_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  CONSTRAINT `fk_enrol_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrolments`
--

LOCK TABLES `enrolments` WRITE;
/*!40000 ALTER TABLE `enrolments` DISABLE KEYS */;
INSERT INTO `enrolments` VALUES (1,1,9,1,'2026-12-12 00:26:06','active'),(2,2,45,2,'2026-12-12 00:26:06','active');
/*!40000 ALTER TABLE `enrolments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_registrations`
--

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
-- Table structure for table `events`
--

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
INSERT INTO `events` VALUES (1,'fdp','5-Day National FDP on Outcome-Based Education, AI Tools & Research Methodology','परिणाम-आधारित शिक्षा, एआई टूल्स और शोध पद्धति पर 5-दिवसीय राष्ट्रीय एफडीपी',NULL,NULL,2,'18–22 Jan 2027 • Hybrid Mode','2027-01-18',NULL,'YSERF Central Academic Block & Online',NULL,'Prof. S. K. Dubey',60,24,'assets/images/events/conference-fdp.webp',NULL,NULL,'open','2026-12-12 00:26:06'),(2,'seminar','Annual Symposium on Education Data, Scientometrics & Welfare Policy','शिक्षा डेटा, साइंटोमेट्रिक्स एवं कल्याण नीति पर वार्षिक संगोष्ठी',NULL,NULL,2,'28 Feb 2027 • Call for Papers Open','2027-02-28',NULL,'YSERF Convention Hall & Online',NULL,'Dr. Kavita Joshi',120,65,'assets/images/events/conference-fdp.webp',NULL,NULL,'open','2026-12-12 00:26:06'),(3,'conference','National Seminar on Skill India, Women Entrepreneurship & Rural Livelihoods','कौशल भारत, महिला उद्यमिता एवं ग्रामीण आजीविका पर राष्ट्रीय सम्मेलन',NULL,NULL,3,'15 Mar 2027 • Abstract Submission Open','2027-03-15',NULL,'Regional Research Centre, Kanpur Nagar',NULL,'Rajeshwar Prasad',100,81,'assets/images/ngo/community-development.webp',NULL,NULL,'open','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_payments`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_payments`
--

LOCK TABLES `fee_payments` WRITE;
/*!40000 ALTER TABLE `fee_payments` DISABLE KEYS */;
INSERT INTO `fee_payments` VALUES (1,'YSERF-FEE-2026-3001',1,1,3800.00,0.00,'UPI','UPI-63490122','paid','2026-12-12 00:26:06',8,NULL,'2026-12-12 00:26:06'),(2,'YSERF-FEE-2026-3002',2,2,3200.00,0.00,'NEFT','NEFT-882104','paid','2026-12-12 00:26:06',8,NULL,'2026-12-12 00:26:06');
/*!40000 ALTER TABLE `fee_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_structures`
--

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
INSERT INTO `fee_structures` VALUES (1,9,'Python Programming Tuition Fee',3800.00,2,NULL,'active','2026-12-12 00:26:06'),(2,45,'Research Methodology Program Fee',3200.00,1,NULL,'active','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `fee_structures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `finance_transactions`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finance_transactions`
--

LOCK TABLES `finance_transactions` WRITE;
/*!40000 ALTER TABLE `finance_transactions` DISABLE KEYS */;
INSERT INTO `finance_transactions` VALUES (1,'VCH-2026-001','income','Donations',1,'CSR Grant - Open Research & Rural Labs',75000.00,'2026-11-15','approved',8,2,1,'2026-12-12 00:26:06'),(2,'VCH-2026-002','expense','Project Activity',1,'Rural Digital Literacy Hub Hardware & Printed Manuals',32500.00,'2026-11-28','approved',8,2,1,'2026-12-12 00:26:06'),(3,'VCH-2026-003','expense','Workshop Logistics',NULL,'National FDP Speaker Honorarium & Resource Kit',14500.00,'2026-12-09','pending',8,NULL,0,'2026-12-12 00:26:06');
/*!40000 ALTER TABLE `finance_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `institutions`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institutions`
--

LOCK TABLES `institutions` WRITE;
/*!40000 ALTER TABLE `institutions` DISABLE KEYS */;
INSERT INTO `institutions` VALUES (1,'INST-MEDIA','media','YUVA SHAKTI Media & Digital Knowledge Network','युवा शक्ति मीडिया एवं डिजिटल ज्ञान नेटवर्क','Newspapers (English & Hindi), Web TV, Online Radio, Podcasts, Digital Library & Publishing Division (20 Wings).',NULL,NULL,'Ghatampur / Lucknow & Digital','assets/images/institutions/media-network.webp','active','2026-12-12 00:26:05'),(2,'INST-CH54','chapter54','Chapter 54 — Research & Innovation Establishments','अध्याय 54 — अनुसंधान एवं नवाचार संस्थान','Specialized Research Institutes, AI & Robotics Labs, Data Science, Cyber Security, Patent & Incubation Centres (20 Establishments).',NULL,NULL,'Kanpur Nagar / Research Wing','assets/images/institutions/chapter54-labs.webp','active','2026-12-12 00:26:05'),(3,'INST-AGRI','agriculture','Agriculture & Rural Development Centres','कृषि एवं ग्रामीण विकास केंद्र','Farmer Training, Organic Farming, Soil Testing Labs, Seed Banks, Water Conservation & Smart Village Centres (14 Centres).',NULL,NULL,'18 Gram Panchayats, UP','assets/images/institutions/agriculture-rural.webp','active','2026-12-12 00:26:05'),(4,'INST-HON','honours','Awards, Honours & Certifications Academy','पुरस्कार, सम्मान एवं प्रमाणपत्र अकादमी','National/International Awards, Fellowships, Scholarships & Professional Development Certifications (17 Honours).',NULL,NULL,'National & Online','assets/images/awards/awards-ceremony.webp','active','2026-12-12 00:26:05'),(5,'INST-CUL','culture','Indian Culture & Heritage Preservation Centre','भारतीय संस्कृति एवं विरासत केंद्र','Indian Knowledge Systems, Sanskrit, Moral Education, Yoga, Meditation, Bhajan, Kirtan & Spiritual Discourses (9 Initiatives).',NULL,NULL,'Community & Heritage Wing','assets/images/institutions/heritage-culture.webp','active','2026-12-12 00:26:05');
/*!40000 ALTER TABLE `institutions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_attempts`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_attempts`
--

LOCK TABLES `login_attempts` WRITE;
/*!40000 ALTER TABLE `login_attempts` DISABLE KEYS */;
INSERT INTO `login_attempts` VALUES (1,'admin@yserf.org','::1',1,'2026-12-12 02:02:39'),(2,'aarav.s@yserf-scholar.org','::1',1,'2026-12-12 02:02:39'),(3,'donor@yserf.org','::1',1,'2026-12-12 02:02:39'),(4,'faculty@yserf.org','::1',1,'2026-12-12 02:02:39'),(5,'accounts@yserf.org','::1',1,'2026-12-12 02:02:40'),(6,'hod@yserf.org','::1',1,'2026-12-12 02:02:40'),(7,'founder@yserf.org','::1',1,'2026-12-12 02:02:40'),(8,'trustee@yserf.org','::1',1,'2026-12-12 02:02:40'),(9,'institution@yserf.org','::1',1,'2026-12-12 02:02:40'),(10,'office@yserf.org','::1',1,'2026-12-12 02:02:41'),(11,'admissions@yserf.org','::1',1,'2026-12-12 02:02:41'),(12,'volunteer@yserf.org','::1',1,'2026-12-12 02:02:41'),(13,'meera.nair@yserf-scholar.org','::1',1,'2026-12-12 02:02:41'),(14,'aarav.s@yserf-scholar.org','::1',1,'2026-12-12 02:02:41'),(15,'office@yserf.org','::1',1,'2026-12-12 02:02:42'),(16,'admin@yserf.org','::1',1,'2026-12-12 02:02:42'),(17,'admin@yserf.org','::1',1,'2026-12-12 02:03:32'),(18,'auth_test_fac_1797021212@yserf-test.org','::1',1,'2026-12-12 02:03:33'),(19,'auth_test_fac_1797021212@yserf-test.org','::1',0,'2026-12-12 02:03:33'),(20,'auth_test_fac_1797021212@yserf-test.org','::1',0,'2026-12-12 02:03:33'),(21,'auth_test_pub_1797021212@yserf-test.org','::1',1,'2026-12-12 02:03:33'),(22,'hod@yserf.org','::1',1,'2026-12-12 02:03:34'),(23,'admin@yserf.org','::1',1,'2026-12-12 02:16:56'),(24,'auth_test_fac_1797022015@yserf-test.org','::1',1,'2026-12-12 02:16:57'),(25,'auth_test_fac_1797022015@yserf-test.org','::1',0,'2026-12-12 02:16:57'),(26,'auth_test_fac_1797022015@yserf-test.org','::1',0,'2026-12-12 02:16:57'),(27,'auth_test_pub_1797022015@yserf-test.org','::1',1,'2026-12-12 02:16:58'),(28,'hod@yserf.org','::1',1,'2026-12-12 02:16:58'),(29,'admin@yserf.org','::1',1,'2026-12-12 02:18:22'),(30,'auth_test_fac_1797022101@yserf-test.org','::1',1,'2026-12-12 02:18:23'),(31,'auth_test_fac_1797022101@yserf-test.org','::1',0,'2026-12-12 02:18:23'),(32,'auth_test_fac_1797022101@yserf-test.org','::1',1,'2026-12-12 02:18:24'),(33,'auth_test_pub_1797022101@yserf-test.org','::1',1,'2026-12-12 02:18:24'),(34,'hod@yserf.org','::1',1,'2026-12-12 02:18:25'),(35,'admin@yserf.org','::1',1,'2026-12-12 02:20:14'),(36,'aarav.s@yserf-scholar.org','::1',1,'2026-12-12 02:20:15'),(37,'donor@yserf.org','::1',1,'2026-12-12 02:20:15'),(38,'faculty@yserf.org','::1',1,'2026-12-12 02:20:16'),(39,'accounts@yserf.org','::1',1,'2026-12-12 02:20:16'),(40,'hod@yserf.org','::1',1,'2026-12-12 02:20:17'),(41,'founder@yserf.org','::1',1,'2026-12-12 02:20:17'),(42,'trustee@yserf.org','::1',1,'2026-12-12 02:20:17'),(43,'institution@yserf.org','::1',1,'2026-12-12 02:20:18'),(44,'office@yserf.org','::1',1,'2026-12-12 02:20:18'),(45,'admissions@yserf.org','::1',1,'2026-12-12 02:20:19'),(46,'volunteer@yserf.org','::1',1,'2026-12-12 02:20:19'),(47,'meera.nair@yserf-scholar.org','::1',1,'2026-12-12 02:20:19'),(48,'aarav.s@yserf-scholar.org','::1',1,'2026-12-12 02:20:20'),(49,'office@yserf.org','::1',1,'2026-12-12 02:20:20'),(50,'admin@yserf.org','::1',1,'2026-12-12 02:20:21'),(51,'admin@yserf.org','::1',1,'2026-12-12 02:20:22'),(52,'auth_test_fac_1797022221@yserf-test.org','::1',1,'2026-12-12 02:20:22'),(53,'auth_test_fac_1797022221@yserf-test.org','::1',0,'2026-12-12 02:20:23'),(54,'auth_test_fac_1797022221@yserf-test.org','::1',1,'2026-12-12 02:20:23'),(55,'auth_test_pub_1797022221@yserf-test.org','::1',1,'2026-12-12 02:20:24'),(56,'hod@yserf.org','::1',1,'2026-12-12 02:20:24');
/*!40000 ALTER TABLE `login_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_library`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_library`
--

LOCK TABLES `media_library` WRITE;
/*!40000 ALTER TABLE `media_library` DISABLE KEYS */;
INSERT INTO `media_library` VALUES (16,'YSERF Official Crest','YSERF आधिकारिक प्रतीक चिह्न','YSERF Official Crest','YSERF आधिकारिक प्रतीक चिह्न','branding','assets/images/logo/yserf-crest.webp','image/webp',86514,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(17,'YSERF Campus Hero Banner','YSERF परिसर मुख्य बैनर','YSERF Educational and Research Campus','YSERF शैक्षणिक एवं अनुसंधान परिसर','hero','assets/images/hero/education-banner.webp','image/webp',197426,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(18,'Foundation Library Atrium','फाउंडेशन पुस्तकालय कक्ष','YSERF Foundation Library Atrium','YSERF पुस्तकालय कक्ष','about','assets/images/about/foundation-library.webp','image/webp',138122,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(19,'Education Classroom','शिक्षा कक्ष','Modern Smart Classroom at YSERF','YSERF आधुनिक कक्षा','departments','assets/images/departments/education.webp','image/webp',61232,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(20,'Research Laboratory','अनुसंधान प्रयोगशाला','YSERF Scientific and Data Research Lab','YSERF अनुसंधान प्रयोगशाला','research','assets/images/research/research-lab.webp','image/webp',63880,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(21,'Skill Development Workshop','कौशल विकास कार्यशाला','Vocational and Skill Training Workshop','व्यावसायिक कौशल प्रशिक्षण कार्यशाला','departments','assets/images/departments/skill.webp','image/webp',89256,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(22,'Community Health Station','सामुदायिक स्वास्थ्य केंद्र','Preventive Community Health Screening','सामुदायिक स्वास्थ्य जांच शिविर','ngo','assets/images/ngo/community-health.webp','image/webp',166638,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(23,'Green India Nursery','हरित भारत पौधशाला','Environmental Conservation Sapling Nursery','पर्यावरण संरक्षण पौधशाला','ngo','assets/images/ngo/green-india.webp','image/webp',208862,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(24,'Rural Literacy Hub','ग्रामीण डिजिटल साक्षरता केंद्र','Rural Digital Literacy Learning Hub','ग्रामीण डिजिटल शिक्षण केंद्र','ngo','assets/images/ngo/rural-literacy.webp','image/webp',107236,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(25,'Community Welfare Drive','सामुदायिक कल्याण अभियान','Social Welfare Relief Distribution','सामुदायिक कल्याण सहायता वितरण','ngo','assets/images/ngo/community-development.webp','image/webp',154832,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(26,'Programming & AI Lab','प्रोग्रामिंग एवं एआई लैब','Computer Programming and AI Studio','कंप्यूटर प्रोग्रामिंग एवं एआई प्रयोगशाला','courses','assets/images/courses/programming-lab.webp','image/webp',47962,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(27,'IT Classroom','कंप्यूटर कक्षा','IT and Office Productivity Classroom','आईटी एवं ऑफिस कंप्यूटर कक्ष','courses','assets/images/courses/it-classroom.webp','image/webp',61232,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(28,'FDP & Conference Auditorium','एफडीपी एवं सम्मेलन सभागार','Academic Conference and FDP Hall','शैक्षणिक सम्मेलन एवं एफडीपी सभागार','events','assets/images/events/conference-fdp.webp','image/webp',60592,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(29,'Awards & Recognition Trophy','पुरस्कार एवं सम्मान ट्रॉफी','YSERF Awards Trophy and Medallion','YSERF पुरस्कार एवं सम्मान','awards','assets/images/awards/awards-ceremony.webp','image/webp',59456,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(30,'Indian Culture & Heritage Courtyard','भारतीय संस्कृति एवं विरासत प्रांगण','Heritage, Yoga and Indian Knowledge Systems Courtyard','भारतीय संस्कृति एवं योग प्रांगण','institutions','assets/images/institutions/heritage-culture.webp','image/webp',172060,NULL,1,'2026-12-12 01:29:12','2026-12-12 01:29:12');
/*!40000 ALTER TABLE `media_library` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `navigation_items`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `navigation_items`
--

LOCK TABLES `navigation_items` WRITE;
/*!40000 ALTER TABLE `navigation_items` DISABLE KEYS */;
INSERT INTO `navigation_items` VALUES (22,'public_sidebar',NULL,'grp_foundation','Foundation','फाउंडेशन',NULL,'bi-bank2',NULL,0,1,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(23,'public_sidebar',22,'home','Home','मुख्य पृष्ठ','index.php?page=home','bi-house-door-fill',NULL,0,1,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(24,'public_sidebar',22,'about','About YSERF','YSERF परिचय','index.php?page=about','bi-info-circle-fill',NULL,0,1,2,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(25,'public_sidebar',22,'vision','Vision, Mission & Motto','दृष्टि, लक्ष्य एवं उद्देश्य','index.php?page=vision','bi-bullseye',NULL,0,1,3,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(26,'public_sidebar',22,'leadership','Trustees & Leadership','न्यासी एवं नेतृत्व','index.php?page=leadership','bi-person-badge-fill',NULL,0,1,4,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(27,'public_sidebar',NULL,'grp_academics','Academics & Institutions','शिक्षा एवं संस्थान',NULL,'bi-mortarboard-fill',NULL,0,1,2,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(28,'public_sidebar',27,'departments','Departments (13)','13 विभाग','index.php?page=departments','bi-diagram-3-fill',NULL,0,1,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(29,'public_sidebar',27,'institutions','Institutions & Wings','संस्थान एवं प्रकोष्ठ','index.php?page=institutions','bi-buildings-fill',NULL,0,1,2,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(30,'public_sidebar',27,'courses','Courses & Programs (73)','73 पाठ्यक्रम','index.php?page=courses','bi-book-half',NULL,0,1,3,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(31,'public_sidebar',27,'admissions','Student & Admission','प्रवेश आवेदन','index.php?page=admissions','bi-door-open-fill',NULL,0,1,4,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(32,'public_sidebar',NULL,'grp_research','Research & Recognition','अनुसंधान एवं सम्मान',NULL,'bi-journal-richtext',NULL,0,1,3,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(33,'public_sidebar',32,'research','Research & Publications','अनुसंधान एवं प्रकाशन','index.php?page=research','bi-journals',NULL,0,1,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(34,'public_sidebar',32,'events','FDPs, Events & Conferences','एफडीपी एवं सम्मेलन','index.php?page=events','bi-calendar-event-fill',NULL,0,1,2,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(35,'public_sidebar',32,'awards','Awards & Fellowships','पुरस्कार एवं फ़ेलोशिप','index.php?page=awards','bi-trophy-fill',NULL,0,1,3,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(36,'public_sidebar',NULL,'grp_welfare','Social Impact & Media','समाज कल्याण एवं मीडिया',NULL,'bi-heart-pulse-fill',NULL,0,1,4,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(37,'public_sidebar',36,'ngo','NGO & Social Welfare','एनजीओ एवं समाज कल्याण','index.php?page=ngo','bi-people-fill',NULL,0,1,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(38,'public_sidebar',36,'gallery','News & Gallery','समाचार एवं गैलरी','index.php?page=gallery','bi-images',NULL,0,1,2,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(39,'public_sidebar',NULL,'grp_services','Verification & Governance','सत्यापन एवं नीतियाँ',NULL,'bi-shield-check',NULL,0,1,5,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(40,'public_sidebar',39,'verify','Certificate Verification','प्रमाणपत्र सत्यापन','index.php?page=verify','bi-qr-code-scan',NULL,0,1,1,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(41,'public_sidebar',39,'contact','Contact Us','संपर्क करें','index.php?page=contact','bi-envelope-fill',NULL,0,1,2,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(42,'public_sidebar',39,'policies','Policies & Legal','नीतियाँ एवं विधिक','index.php?page=policies','bi-file-lock2-fill',NULL,0,1,3,'2026-12-12 01:29:12','2026-12-12 01:29:12');
/*!40000 ALTER TABLE `navigation_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ngo_activities`
--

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
INSERT INTO `ngo_activities` VALUES (1,1,'Weekend Digital Skills & Spoken English Camp','2026-11-28','Bawan Gram Panchayat Hub',65,'Conducted hands-on MS Office and internet safety orientation for rural youth.',11,'verified','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `ngo_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ngo_beneficiaries`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ngo_projects`
--

LOCK TABLES `ngo_projects` WRITE;
/*!40000 ALTER TABLE `ngo_projects` DISABLE KEYS */;
INSERT INTO `ngo_projects` VALUES (1,'NGO-PRJ-01','Rural Digital Literacy & Bridge Learning Hubs','ग्रामीण डिजिटल साक्षरता एवं सेतु शिक्षण केंद्र',1,'18 Gram Panchayats, Kanpur Nagar','Equipping rural youth and school students with foundational computing, digital literacy, and academic mentorship.',NULL,450000.00,285000.00,800,640,'assets/images/ngo/rural-literacy.webp','active','2026-07-01','2026-12-12 00:26:06'),(2,'NGO-PRJ-02','Open Community Health & Nutrition Screening','सामुदायिक स्वास्थ्य एवं पोषण जांच शिविर',5,'District Welfare Cluster','Preventive maternal-child health screening, hygiene education, and nutrition awareness across underserved clusters.',NULL,350000.00,210000.00,1500,1150,'assets/images/ngo/community-health.webp','active','2026-08-15','2026-12-12 00:26:06'),(3,'NGO-PRJ-03','Green India Sapling & Water Conservation Drive','हरित भारत वृक्षारोपण एवं जल संरक्षण अभियान',7,'Ghatampur & Koriyan Cluster','Community sapling plantation, rainwater harvesting awareness, and village eco-clubs.',NULL,220000.00,145000.00,1000,720,'assets/images/ngo/green-india.webp','active','2026-09-01','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `ngo_projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `org_settings`
--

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
INSERT INTO `org_settings` VALUES ('academic_session','2026-27','academic','2026-12-12 00:26:06'),('brand_logo_path','assets/images/logo/yserf-crest.webp','branding','2026-12-12 01:29:12'),('brand_short','YSERF','branding','2026-12-12 01:29:12'),('contact_email','info@yserf.org','organisation','2026-12-12 00:26:06'),('contact_phone','+91 98390 00001 (Office Desk)','organisation','2026-12-12 00:26:06'),('copyright_text','Yuva Shakti Education, Research & Social Welfare Foundation (YSERF). All rights reserved.','footer','2026-12-12 01:29:12'),('default_lang','en','localization','2026-12-12 00:26:06'),('estd_year','ESTD. 2026','branding','2026-12-12 01:29:12'),('footer_about_en','Yuva Shakti Education, Research & Social Welfare Foundation — Empowering youth through education, open research, vocational skill development, and transparent community welfare.','footer','2026-12-12 01:29:12'),('footer_about_hi','युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन — शिक्षा, मुक्त शोध, कौशल विकास और पारदर्शी समाज कल्याण के लिए समर्पित।','footer','2026-12-12 01:29:12'),('motto_en','Education • Research • Service • Innovation • Humanity • Nation Building','branding','2026-12-12 01:29:12'),('motto_hi','विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण','branding','2026-12-12 01:29:12'),('org_name_en','Yuva Shakti Education, Research & Social Welfare Foundation','organisation','2026-12-12 00:26:06'),('org_name_hi','युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन','organisation','2026-12-12 00:26:06'),('payment_gateway_mode','TBC / Offline & Receipt Recording Active','payment','2026-12-12 00:26:06'),('reg_office','Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh','organisation','2026-12-12 00:26:06'),('social_linkedin','','social','2026-12-12 01:29:12'),('social_youtube','','social','2026-12-12 01:29:12'),('statutory_status','TBC (Registrations To Be Documented)','organisation','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `org_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `page_section_items`
--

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
INSERT INTO `page_sections` VALUES (1,'home','hero','hero_banner','ESTD. 2026 • Knowledge • Innovation • Compassion • Integrity','स्थापना 2026 • ज्ञान • नवाचार • करुणा • सत्यनिष्ठा','Advancing Education, Research & Grassroots Social Welfare','शिक्षा, अनुसंधान एवं जन-कल्याण का एकीकृत राष्ट्रीय मंच',NULL,NULL,'An integrated institutional ecosystem uniting skill-based learning, open academic research, community welfare initiatives, and transparent governance across India.','कौशल-आधारित शिक्षा, मुक्त अकादमिक शोध, सामुदायिक सेवा और पारदर्शी प्रशासन को जोड़ने वाला एक समर्पित संस्थान।','Explore Programs','पाठ्यक्रम देखें','index.php?page=courses','Apply Now','अभी आवेदन करें','index.php?page=admissions','assets/images/hero/education-banner.webp','assets/images/about/foundation-library.webp',1,1,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(2,'home','about','split_media','About YSERF','संस्थागत परिचय','Yuva Shakti Education, Research & Social Welfare Foundation','युवा शक्ति एजुकेशन, रिसर्च एंड सोशल वेलफेयर फाउंडेशन','Registered Office: Village Bawan, Post Koriyan, Tehsil Ghatampur, Kanpur Nagar, Uttar Pradesh','पंजीकृत कार्यालय: ग्राम बावन, पोस्ट कोरियां, तहसील घाटमपुर, कानपुर नगर, उत्तर प्रदेश','Established in 2026, YSERF unites skill-oriented education, open academic research, rural empowerment, and accountable social welfare under one transparent institutional platform.','YSERF (स्थापना 2026) ज्ञान, नवाचार, करुणा और सत्यनिष्ठा के स्तंभों पर स्थापित एक एकीकृत शैक्षणिक, अनुसंधान और समाज कल्याण संस्थान है।','Read More About YSERF','और पढ़ें','index.php?page=about','Trustees & Leadership','न्यासी एवं नेतृत्व','index.php?page=leadership','assets/images/about/foundation-library.webp',NULL,1,2,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(3,'home','vision_mission','three_cards','YSERF Official Motto • ध्येय वाक्य','YSERF ध्येय वाक्य','विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण','विद्या • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण','Education • Research • Service • Innovation • Humanity • Nation Building','शिक्षा • अनुसंधान • सेवा • नवाचार • मानवता • राष्ट्र निर्माण',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,3,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(4,'home','departments','grid_with_pillars','13 Departments & 5 Institutional Pillars','13 प्रमुख विभाग एवं 5 संस्थान स्तंभ','Departments & Institutional Wings','विभाग एवं संस्थागत प्रकोष्ठ','Explore all 13 foundation departments and 80 Trust Deed institutional initiatives.','सभी 13 विभागों और 80 संस्थागत प्रकोष्ठों का अन्वेषण करें।',NULL,NULL,'All 13 Departments','सभी 13 विभाग','index.php?page=departments','80 Institutional Wings','80 संस्थागत पहल','index.php?page=institutions',NULL,NULL,1,4,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(5,'home','courses','cards_grid','73 Certificate & Skill Programs','73 कौशल एवं प्रमाणपत्र पाठ्यक्रम','Courses & Certificate Programs','प्रमुख पाठ्यक्रम एवं प्रशिक्षण','Industry-aligned vocational, IT, teaching, and research methodology programs across 8 categories.','8 प्रमुख श्रेणियों में रोजगारोन्मुखी, तकनीकी एवं शोध पाठ्यक्रम।',NULL,NULL,'Browse All 73 Courses','सभी 73 पाठ्यक्रम देखें','index.php?page=courses',NULL,NULL,NULL,NULL,NULL,1,5,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(6,'home','research','feature_with_cards','Research & Publications','अध्याय 54 एवं मुक्त शोध भंडार','Open Research Repository & Academic Publications','अनुसंधान, प्रकाशन एवं शोध प्रबंध',NULL,NULL,'Peer-reviewed articles, theses, scientometric research projects, and DOI-indexed publications with QR-verified certificates.','समीक्षित शोध पत्र, शोध प्रबंध एवं क्यूआर-सत्यापित प्रकाशन प्रमाणपत्र।','Explore Repository','शोध संग्रह देखें','index.php?page=research','Researcher Portal','शोधकर्ता पोर्टल','login.php?portal=researcher','assets/images/research/research-lab.webp',NULL,1,6,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(7,'home','events','cards_grid','Events & Academic Training','एफडीपी, कार्यशालाएँ एवं सम्मेलन','FDPs, Workshops & Conferences','आगामी एफडीपी, संगोष्ठी एवं कार्यशालाएँ','Join upcoming faculty development programs, national symposia, and training workshops.','आगामी संकाय विकास कार्यक्रमों एवं राष्ट्रीय संगोष्ठियों में सहभागिता करें।',NULL,NULL,'View & Register','कार्यक्रम पंजीकरण','index.php?page=events',NULL,NULL,NULL,NULL,NULL,1,7,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(8,'home','ngo','cards_progress','NGO & Social Welfare','सामुदायिक सेवा एवं समाज कल्याण','Social Welfare Projects & Volunteer Outreach','सक्रिय जन-कल्याण परियोजनाएँ एवं स्वयंसेवक','Community-first projects across rural literacy, preventive health, women empowerment, and green stewardship.','ग्रामीण साक्षरता, स्वास्थ्य जांच, महिला सशक्तिकरण और पर्यावरण संरक्षण पहल।',NULL,NULL,'Join as Volunteer','स्वयंसेवक बनें','index.php?page=ngo',NULL,NULL,NULL,NULL,NULL,1,8,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(9,'home','awards','split_highlight','Awards & Achievements','17 अधिकृत सम्मान एवं फ़ेलोशिप','Yuva Shakti Awards, Fellowships & Recognitions','पुरस्कार, फ़ेलोशिप एवं सम्मान',NULL,NULL,'Conferring National, International, Excellence, Research, Innovation, Teacher, Student, Youth, Women Leadership, Social Service, and Environmental Awards alongside YSERF Fellowships and Scholarships.','शिक्षा, अनुसंधान, नवाचार एवं समाज सेवा में उत्कृष्ट योगदान के लिए 17 श्रेणियों में सम्मान और फ़ेलोशिप।','Nominate & View 17 Categories','नामांकन व पुरस्कार देखें','index.php?page=awards',NULL,NULL,NULL,'assets/images/awards/awards-ceremony.webp',NULL,1,9,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(10,'home','gallery','gallery_grid','Institutional Gallery','दृश्य झलकियाँ','Campus, Labs & Outreach Gallery','कार्यक्रम एवं परिसर गैलरी','Explore highlights from classrooms, vocational workshops, community camps, and award ceremonies.','कक्षाओं, कार्यशालाओं, सामुदायिक शिविरों और सम्मान समारोहों की झलकियाँ।',NULL,NULL,'Open Full Gallery','संपूर्ण गैलरी','index.php?page=gallery',NULL,NULL,NULL,NULL,NULL,1,10,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(11,'home','donations','navy_cta','Transparent Philanthropy & CSR','पारदर्शी समाज कल्याण एवं सीएसआर','Support Youth Scholarships, Rural Labs & Community Health','शिक्षा, शोध और ग्रामीण उत्थान में सहयोग करें',NULL,NULL,'Every contribution is logged in the YSERF ledger and generates an instant server-serialized receipt verifiable online via QR & Serial Verification.','प्रत्येक दान पर ऑनलाइन क्यूआर-सत्यापित रसीद एवं पारदर्शी उपयोग विवरण उपलब्ध है।','Donate Now','दान करें','index.php?page=donate',NULL,NULL,NULL,NULL,NULL,1,11,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(12,'home','news','cards_grid','Latest News & Updates','ताज़ा समाचार एवं अद्यतन','Foundation News & Announcements','संस्था समाचार एवं सूचनाएँ','Official updates, admissions notices, and recent foundation milestones.','आधिकारिक सूचनाएँ, प्रवेश अद्यतन और प्रमुख उपलब्धियाँ।',NULL,NULL,'All News','सभी समाचार','index.php?page=gallery',NULL,NULL,NULL,NULL,NULL,1,12,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12'),(13,'home','contact','contact_split','Contact YSERF','संपर्क सूत्र','Get in Touch With Us','कार्यालय एवं सहायता केंद्र',NULL,NULL,'Reach out for course admissions, Chapter 54 research collaborations, CSR partnerships, or volunteer onboarding.','पाठ्यक्रम प्रवेश, शोध सहयोग, सीएसआर भागीदारी या स्वयंसेवक पंजीकरण के लिए संपर्क करें।','Verify Certificate','प्रमाणपत्र सत्यापित करें','index.php?page=verify','Policies & Legal','नीतियाँ एवं विधिक','index.php?page=policies',NULL,NULL,1,13,'published',NULL,NULL,'2026-12-12 01:29:12','2026-12-12 01:29:12');
/*!40000 ALTER TABLE `page_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` VALUES (1,43,'17fd0b44b1bf20e5b5ca6e92a7ec5362a9046450051e51622c7cfa71b24232df','::1','2026-12-11 22:03:33',NULL,'2026-12-12 02:03:33');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(150) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=152 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'admission.manage','Review and approve admission applications'),(2,'volunteer.manage','Screen volunteer applications and assign projects'),(3,'document.issue','Generate and revoke official documents'),(4,'document.verify','Verify documents by serial and QR'),(5,'finance.manage','Record income and expenses'),(6,'dashboard.view','View role workspace dashboard'),(7,'org.view','View organisation profile, departments and institutions'),(8,'org.manage','Manage departments and institutions'),(9,'org.staff','View staff directory'),(10,'academic.view','View courses, categories and faculty'),(11,'academic.manage','Create and manage courses and batches'),(12,'academic.batches','View and manage assigned batches'),(13,'admission.view','View admission applications'),(15,'student.view','View student records within scope'),(16,'student.manage','Manage student registrations and enrolments'),(17,'attendance.view','View attendance records'),(18,'attendance.manage','Mark and update attendance'),(19,'assessment.view','View assessments'),(20,'assessment.manage','Create assessments and enter marks'),(21,'results.view','View marksheets and results'),(22,'fees.view','View fee structures, ledgers and receipts'),(23,'fees.manage','Collect fees, apply concessions and reconcile'),(24,'ngo.view','View NGO projects and field activities'),(25,'ngo.manage','Manage NGO projects, budgets and beneficiaries'),(26,'volunteer.view','View volunteer directory, assignments and certificates'),(28,'research.view','View research submissions and repository'),(29,'research.submit','Submit manuscripts and theses'),(30,'research.review','Review research submissions'),(31,'events.view','View FDPs, workshops, seminars and conferences'),(32,'events.manage','Manage events and participant attendance'),(33,'awards.view','View award categories, nominations and awardees'),(34,'awards.manage','Evaluate nominations and confer awards'),(35,'document.view','View issued documents within scope'),(38,'donation.view','View campaigns, donations and 80G receipts'),(39,'donation.manage','Manage campaigns, donors and donation refunds'),(40,'finance.view','View income, project expenses and financial reports'),(42,'finance.approve','Approve financial expenditures'),(43,'cms.manage','Manage website pages, news, gallery and policies'),(44,'reports.academic','View academic and admission reports'),(45,'reports.finance','View fee and financial reports'),(46,'reports.ngo','View NGO and volunteer impact reports'),(47,'reports.research','View research reports'),(48,'reports.export','Export approved datasets'),(49,'approvals.manage','Approve or reject governance requests'),(50,'admin.users','Manage user accounts and role assignments'),(51,'admin.roles','Manage roles and permissions matrix'),(52,'admin.logs','Inspect audit and security logs'),(53,'admin.settings','Manage organisation, language, payment and system config'),(151,'cms.approve','Approve and publish pending CMS content');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registration_applications`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registration_applications`
--

LOCK TABLES `registration_applications` WRITE;
/*!40000 ALTER TABLE `registration_applications` DISABLE KEYS */;
INSERT INTO `registration_applications` VALUES (1,'YSERF-USR-2026-0001',43,'faculty',1,NULL,NULL,NULL,'PhD Applied Computing',NULL,NULL,NULL,NULL,NULL,NULL,1,1,'approved',1,'2026-12-12 02:03:33','Approved by administrator','2026-12-12 02:03:32','2026-12-12 02:03:33'),(2,'YSERF-USR-2026-0002',44,'public_user',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,1,'approved',NULL,'2026-12-12 02:03:33','Auto-activated upon email verification','2026-12-12 02:03:33','2026-12-12 02:03:33');
/*!40000 ALTER TABLE `registration_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `research_submissions`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `research_submissions`
--

LOCK TABLES `research_submissions` WRITE;
/*!40000 ALTER TABLE `research_submissions` DISABLE KEYS */;
INSERT INTO `research_submissions` VALUES (1,4,2,'RES-2026-001','Evaluating Attendance Transparency & Learning Continuity in Community Institutes','Dr. Kavita Joshi, Aarav Srivastava','Journal Article','Empirical assessment of structured attendance tracking and digital credentials across community training centres.','10.55291/yserf.jds.2026.014','YSERF-PUB-2026-8301','published',NULL,'2026-12-12 00:26:06','2026-12-12 00:26:06'),(2,12,2,'RES-2026-002','QR-Verified Academic Credentials for Low-Bandwidth Regions','Meera Nair, Prof. S. K. Dubey','Research Project','Architecture for offline-resilient, server-verified QR academic certificates.','10.55291/yserf.jds.2026.019','YSERF-PUB-2026-8302','published',NULL,'2026-12-12 00:26:06','2026-12-12 00:26:06'),(3,12,2,'RES-2026-003','CSR Fund Utilization & Measurable Social Return Frameworks','Ananya Sen','Thesis / Dissertation','Governance and impact measurement study for 80G/CSR welfare disbursements.','10.55291/yserf.ths.2026.008','YSERF-PUB-2026-8303','published',NULL,'2026-12-12 00:26:06','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `research_submissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `results`
--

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
INSERT INTO `results` VALUES (1,1,1,89.00,94.00,91.00,274.00,91.33,'O','published','2026-12-12 00:26:06','2026-12-12 00:26:06'),(2,2,2,95.00,97.00,93.00,285.00,95.00,'O','published','2026-12-12 00:26:06','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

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
INSERT INTO `role_permissions` VALUES (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11),(1,12),(1,13),(1,15),(1,16),(1,17),(1,18),(1,19),(1,20),(1,21),(1,22),(1,23),(1,24),(1,25),(1,26),(1,28),(1,29),(1,30),(1,31),(1,32),(1,33),(1,34),(1,35),(1,38),(1,39),(1,40),(1,42),(1,43),(1,44),(1,45),(1,46),(1,47),(1,48),(1,49),(1,50),(1,51),(1,52),(1,53),(1,151),(2,4),(2,6),(2,10),(2,13),(2,15),(2,17),(2,21),(2,22),(2,31),(2,35),(3,4),(3,6),(3,7),(3,24),(3,26),(3,31),(3,35),(3,46),(4,4),(4,6),(4,7),(4,10),(4,12),(4,15),(4,17),(4,18),(4,19),(4,20),(4,21),(4,28),(4,29),(4,31),(4,35),(4,44),(5,4),(5,5),(5,6),(5,7),(5,22),(5,23),(5,35),(5,38),(5,39),(5,40),(5,45),(5,48),(7,4),(7,6),(7,7),(7,8),(7,9),(7,10),(7,13),(7,15),(7,21),(7,22),(7,24),(7,25),(7,26),(7,28),(7,31),(7,33),(7,34),(7,35),(7,38),(7,40),(7,42),(7,43),(7,44),(7,45),(7,46),(7,47),(7,48),(7,49),(7,52),(7,151),(8,4),(8,6),(8,7),(8,9),(8,10),(8,24),(8,28),(8,31),(8,33),(8,38),(8,40),(8,42),(8,44),(8,45),(8,46),(8,47),(8,49),(8,151),(9,1),(9,3),(9,4),(9,6),(9,7),(9,9),(9,10),(9,11),(9,12),(9,13),(9,15),(9,17),(9,19),(9,21),(9,24),(9,28),(9,30),(9,31),(9,32),(9,33),(9,35),(9,44),(9,47),(9,49),(9,151),(10,4),(10,6),(10,7),(10,9),(10,10),(10,11),(10,12),(10,13),(10,15),(10,17),(10,19),(10,21),(10,24),(10,31),(10,32),(10,35),(10,44),(10,49),(12,1),(12,3),(12,4),(12,6),(12,7),(12,9),(12,10),(12,13),(12,15),(12,16),(12,17),(12,31),(12,32),(12,35),(12,43),(12,44),(14,1),(14,4),(14,6),(14,7),(14,10),(14,13),(14,15),(14,16),(14,22),(14,35),(14,44),(17,4),(17,6),(17,7),(17,28),(17,29),(17,31),(17,33),(17,35),(18,4),(18,6),(18,24),(18,35),(18,38),(19,4),(19,6),(19,7),(19,10),(19,31);
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','super_admin','Super Admin / IT Administrator','सुपर एडमिन / आईटी प्रशासक','Full platform, RBAC, security and system configuration access','admin','portal.php?module=dashboard',1,1,'2026-12-11 22:43:11'),(2,'student','student','Student','विद्यार्थी','Personal profile, enrolments, attendance, results, fees and documents','student','portal.php?module=dashboard',10,1,'2026-12-11 22:43:11'),(3,'volunteer','volunteer','Volunteer / NGO Coordinator','स्वयंसेवक / एनजीओ समन्वयक','Volunteer applications, project assignments, field activities and reports','volunteer','portal.php?module=dashboard',11,1,'2026-12-11 22:43:11'),(4,'faculty','faculty','Faculty / Trainer','संकाय / प्रशिक्षक','Assigned courses, batches, student attendance, assessments and results','faculty','portal.php?module=dashboard',6,1,'2026-12-11 22:43:11'),(5,'accounts','accounts','Accounts / Finance Team','लेखा एवं वित्त टीम','Fee collection, payments, donations, expenses, refunds and reconciliation','accounts','portal.php?module=dashboard',8,1,'2026-12-11 22:43:11'),(7,'founder_trustee','founder_trustee','Founder / Managing Trustee','संस्थापक / प्रबंध न्यासी','Executive foundation oversight, strategic performance and key approvals','trustee','portal.php?module=dashboard',2,1,'2026-12-12 00:26:05'),(8,'board_trustee','board_trustee','Board of Trustees','न्यासी मंडल','Governance dashboard, resolutions, approved reports and board decisions','trustee','portal.php?module=dashboard',3,1,'2026-12-12 00:26:05'),(9,'department_head','department_head','Department Head','विभागाध्यक्ष','Department courses, faculty, students, activities and departmental approvals','department','portal.php?module=dashboard',4,1,'2026-12-12 00:26:05'),(10,'institution_head','institution_head','Institution Head','संस्थान प्रमुख','Institution wing staff, programmes, students and operational reports','institution','portal.php?module=dashboard',5,1,'2026-12-12 00:26:05'),(12,'office_staff','office_staff','Office / Operations Staff','कार्यालय / संचालन स्टाफ','Admissions processing, student records, documents, enquiries and events','staff','portal.php?module=dashboard',7,1,'2026-12-12 00:26:05'),(14,'admission_coordinator','admission_coordinator','Admission Coordinator','प्रवेश समन्वयक','Admission applications, document verification and student registration','admission','portal.php?module=dashboard',9,1,'2026-12-12 00:26:05'),(17,'researcher','researcher','Researcher / Author','शोधकर्ता / लेखक','Research submissions, peer review status, revisions and event registrations','researcher','portal.php?module=dashboard',12,1,'2026-12-12 00:26:05'),(18,'donor','donor','Donor','दानदाता','Donation history, 80G tax receipts and approved campaign updates','donor','portal.php?module=dashboard',13,1,'2026-12-12 00:26:05'),(19,'public_user','public_user','Public User','सामान्य उपयोगकर्ता','Public catalogue, admissions, donations and QR document verification','public','index.php',14,1,'2026-12-12 00:26:05');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `security_logs`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=235 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_logs`
--

LOCK TABLES `security_logs` WRITE;
/*!40000 ALTER TABLE `security_logs` DISABLE KEYS */;
INSERT INTO `security_logs` VALUES (1,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 00:38:48'),(2,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 00:38:48'),(3,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 00:38:48'),(4,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 00:38:48'),(5,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 00:38:48'),(6,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 00:38:48'),(7,NULL,'login_failed','general','anuragmishra','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','failed','Unknown account','2026-12-12 00:41:22'),(8,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 00:43:10'),(9,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 00:47:11'),(10,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 00:47:11'),(11,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 00:47:12'),(12,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 00:47:12'),(13,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 00:47:12'),(14,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 00:47:12'),(15,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 00:48:04'),(16,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 00:48:04'),(17,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 00:48:04'),(18,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 00:48:05'),(19,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 00:48:05'),(20,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 00:48:05'),(21,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 00:48:06'),(22,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 00:48:06'),(23,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 00:48:06'),(24,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 00:48:06'),(25,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 00:48:07'),(26,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 00:48:07'),(27,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 00:48:07'),(28,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 00:50:02'),(29,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 00:50:03'),(30,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 00:50:03'),(31,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 00:50:03'),(32,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 00:50:03'),(33,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 00:50:04'),(34,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 00:50:04'),(35,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 00:50:04'),(36,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 00:50:05'),(37,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 00:50:05'),(38,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 00:50:05'),(39,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 00:50:05'),(40,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 00:50:06'),(41,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 00:58:40'),(42,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 00:58:40'),(43,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 00:58:40'),(44,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 00:58:41'),(45,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 00:58:41'),(46,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 00:58:41'),(47,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 00:58:41'),(48,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 00:58:42'),(49,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 00:58:42'),(50,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 00:58:42'),(51,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 00:58:42'),(52,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 00:58:43'),(53,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 00:58:43'),(54,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 01:07:02'),(55,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 01:07:03'),(56,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 01:07:03'),(57,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 01:07:03'),(58,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 01:07:04'),(59,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 01:07:04'),(60,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 01:07:04'),(61,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 01:07:05'),(62,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 01:07:05'),(63,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 01:07:05'),(64,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 01:07:05'),(65,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 01:07:07'),(66,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 01:07:07'),(67,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 01:07:46'),(68,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 01:07:46'),(69,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 01:07:46'),(70,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 01:07:46'),(71,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 01:07:47'),(72,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 01:07:47'),(73,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 01:07:47'),(74,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 01:07:47'),(75,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 01:07:48'),(76,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 01:07:48'),(77,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 01:07:48'),(78,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 01:07:48'),(79,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 01:07:49'),(80,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 01:39:08'),(81,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 01:39:09'),(82,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 01:39:09'),(83,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 01:39:09'),(84,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 01:39:09'),(85,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 01:39:09'),(86,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 01:39:09'),(87,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 01:39:09'),(88,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 01:39:10'),(89,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 01:39:10'),(90,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 01:39:10'),(91,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 01:39:10'),(92,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 01:39:10'),(93,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 01:39:10'),(94,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 01:39:10'),(95,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 01:39:11'),(96,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 01:40:25'),(97,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 01:42:30'),(98,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 01:42:31'),(99,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 01:42:31'),(100,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 01:42:31'),(101,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 01:42:31'),(102,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 01:42:31'),(103,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 01:42:31'),(104,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 01:42:31'),(105,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 01:42:32'),(106,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 01:42:32'),(107,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 01:42:32'),(108,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 01:42:32'),(109,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 01:42:32'),(110,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 01:42:32'),(111,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 01:42:33'),(112,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 01:42:33'),(113,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 02:02:39'),(114,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 02:02:39'),(115,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 02:02:39'),(116,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 02:02:39'),(117,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 02:02:40'),(118,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 02:02:40'),(119,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 02:02:40'),(120,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 02:02:40'),(121,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 02:02:40'),(122,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 02:02:41'),(123,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 02:02:41'),(124,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 02:02:41'),(125,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 02:02:41'),(126,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 02:02:42'),(127,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 02:02:42'),(128,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 02:02:42'),(129,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-12 02:03:32'),(130,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-12 02:03:32'),(131,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-12 02:03:32'),(132,43,'registration_submitted','faculty','auth_test_fac_1797021212@yserf-test.org','::1','unknown','info','Application YSERF-USR-2026-0001 awaiting email verification','2026-12-12 02:03:32'),(133,43,'login_blocked','general','auth_test_fac_1797021212@yserf-test.org','::1','unknown','blocked','Status: pending_verification','2026-12-12 02:03:32'),(134,43,'email_verified','faculty','auth_test_fac_1797021212@yserf-test.org','::1','unknown','info','Email verified; awaiting admin approval','2026-12-12 02:03:32'),(135,43,'login_blocked','general','auth_test_fac_1797021212@yserf-test.org','::1','unknown','blocked','Status: pending_approval','2026-12-12 02:03:32'),(136,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 02:03:33'),(137,43,'account_approved','faculty','auth_test_fac_1797021212@yserf-test.org','::1','unknown','success','Approved by admin #1','2026-12-12 02:03:33'),(138,43,'login_success','general','auth_test_fac_1797021212@yserf-test.org','::1','unknown','success','Role: faculty','2026-12-12 02:03:33'),(139,43,'account_status_suspended','admin',NULL,'::1','unknown','blocked','Automated suspension test','2026-12-12 02:03:33'),(140,43,'login_blocked','general','auth_test_fac_1797021212@yserf-test.org','::1','unknown','blocked','Status: suspended','2026-12-12 02:03:33'),(141,43,'login_failed','general','auth_test_fac_1797021212@yserf-test.org','::1','unknown','failed','Invalid credentials','2026-12-12 02:03:33'),(142,43,'account_status_active','admin',NULL,'::1','unknown','success','Reactivated for reset test','2026-12-12 02:03:33'),(143,43,'password_reset_requested','forgot-password','auth_test_fac_1797021212@yserf-test.org','::1','unknown','info','Single-use reset token generated','2026-12-12 02:03:33'),(144,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','::1','unknown','info','Reset requested for non-active/unknown email','2026-12-12 02:03:33'),(145,43,'login_failed','general','auth_test_fac_1797021212@yserf-test.org','::1','unknown','failed','Invalid credentials','2026-12-12 02:03:33'),(146,44,'registration_submitted','public_user','auth_test_pub_1797021212@yserf-test.org','::1','unknown','info','Application YSERF-USR-2026-0002 awaiting email verification','2026-12-12 02:03:33'),(147,44,'email_verified','public_user','auth_test_pub_1797021212@yserf-test.org','::1','unknown','success','Email verified; account activated','2026-12-12 02:03:33'),(148,44,'login_success','general','auth_test_pub_1797021212@yserf-test.org','::1','unknown','success','Role: public_user','2026-12-12 02:03:33'),(149,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 02:03:34'),(150,44,'logout','public','auth_test_pub_1797021212@yserf-test.org','::1','unknown','info','User signed out','2026-12-12 02:03:34'),(151,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-12 02:16:55'),(152,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-12 02:16:55'),(153,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-12 02:16:55'),(158,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 02:16:56'),(166,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','::1','unknown','info','Reset requested for non-active/unknown email','2026-12-12 02:16:57'),(171,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 02:16:58'),(173,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-12 02:18:21'),(174,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-12 02:18:21'),(175,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-12 02:18:21'),(180,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 02:18:22'),(188,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','::1','unknown','info','Reset requested for non-active/unknown email','2026-12-12 02:18:23'),(194,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 02:18:25'),(196,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 02:20:15'),(197,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 02:20:15'),(198,13,'login_success','general','donor@yserf.org','::1','unknown','success','Role: donor','2026-12-12 02:20:15'),(199,6,'login_success','general','faculty@yserf.org','::1','unknown','success','Role: faculty','2026-12-12 02:20:16'),(200,8,'login_success','general','accounts@yserf.org','::1','unknown','success','Role: accounts','2026-12-12 02:20:16'),(201,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 02:20:17'),(202,2,'login_success','general','founder@yserf.org','::1','unknown','success','Role: founder_trustee','2026-12-12 02:20:17'),(203,3,'login_success','general','trustee@yserf.org','::1','unknown','success','Role: board_trustee','2026-12-12 02:20:17'),(204,5,'login_success','general','institution@yserf.org','::1','unknown','success','Role: institution_head','2026-12-12 02:20:18'),(205,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 02:20:18'),(206,9,'login_success','general','admissions@yserf.org','::1','unknown','success','Role: admission_coordinator','2026-12-12 02:20:19'),(207,11,'login_success','general','volunteer@yserf.org','::1','unknown','success','Role: volunteer','2026-12-12 02:20:19'),(208,12,'login_success','general','meera.nair@yserf-scholar.org','::1','unknown','success','Role: researcher','2026-12-12 02:20:19'),(209,10,'login_success','general','aarav.s@yserf-scholar.org','::1','unknown','success','Role: student','2026-12-12 02:20:20'),(210,7,'login_success','general','office@yserf.org','::1','unknown','success','Role: office_staff','2026-12-12 02:20:20'),(211,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 02:20:21'),(212,NULL,'registration_privileged_blocked','register','priv_super_admin@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: super_admin','2026-12-12 02:20:21'),(213,NULL,'registration_privileged_blocked','register','priv_board_trustee@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: board_trustee','2026-12-12 02:20:21'),(214,NULL,'registration_privileged_blocked','register','priv_accounts@yserf-test.org','::1','unknown','blocked','Attempted self-registration for privileged role: accounts','2026-12-12 02:20:21'),(219,1,'login_success','general','admin@yserf.org','::1','unknown','success','Role: super_admin','2026-12-12 02:20:22'),(227,NULL,'password_reset_unknown','forgot-password','does_not_exist@yserf-test.org','::1','unknown','info','Reset requested for non-active/unknown email','2026-12-12 02:20:23'),(233,4,'login_success','general','hod@yserf.org','::1','unknown','success','Role: department_head','2026-12-12 02:20:24');
/*!40000 ALTER TABLE `security_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,10,NULL,'YSERF/2026/PRG/0101','YSF/26/ENR/0101','Aarav Srivastava','Harish Chandra Srivastava','Pratibha Srivastava','2004-03-18','aarav.s@yserf-scholar.org','+91 98391 44510','B-42, Indira Nagar, Sector 12, Lucknow, UP',9,1,13,NULL,'2026-27','YSERF Main Centre, Ghatampur, Kanpur Nagar',NULL,7,'active','2026-12-12 00:26:06'),(2,12,NULL,'YSERF/2026/RES/0102','YSF/26/ENR/0102','Meera Nair','Krishnan Kutty Nair','Geetha Nair','2002-11-04','meera.nair@yserf-scholar.org','+91 94150 77821','18, Civil Lines, Lucknow, UP',45,2,2,NULL,'2026-27','YSERF Research & Skill Hub, Kanpur Nagar',NULL,7,'active','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trustees`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trustees`
--

LOCK TABLES `trustees` WRITE;
/*!40000 ALTER TABLE `trustees` DISABLE KEYS */;
INSERT INTO `trustees` VALUES (1,'Office of the Founder & Managing Trustee','संस्थापक एवं प्रबंध न्यासी कार्यालय','Founder & Managing Trustee','संस्थापक एवं प्रबंध न्यासी','Provides strategic direction, statutory governance oversight, and mission alignment across education, research, and social welfare.','शिक्षा, अनुसंधान और समाज कल्याण में रणनीतिक दिशा और वैधानिक प्रशासन का नेतृत्व।',NULL,1,1),(2,'Board of Trustees — Academic & Research Wing','न्यासी मंडल — शैक्षणिक एवं अनुसंधान प्रकोष्ठ','Trustee — Education & Research','न्यासी — शिक्षा एवं अनुसंधान','Oversees curriculum standards, Chapter 54 research centres, faculty development programs, and publication ethics.','पाठ्यक्रम मानक, अध्याय 54 अनुसंधान केंद्र, एफडीपी और प्रकाशन नीति का मार्गदर्शन।',NULL,2,1),(3,'Board of Trustees — Social Welfare & Finance Wing','न्यासी मंडल — समाज कल्याण एवं वित्त प्रकोष्ठ','Trustee — Social Welfare & Governance','न्यासी — समाज कल्याण एवं प्रशासन','Guides community welfare initiatives, CSR accountability, volunteer networks, and transparent fund stewardship.','सामुदायिक कल्याण कार्यक्रम, सीएसआर पारदर्शिता और स्वयंसेवक नेटवर्क का संचालन।',NULL,3,1);
/*!40000 ALTER TABLE `trustees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,1,1,13,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(2,2,7,NULL,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(3,3,8,NULL,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(4,4,9,1,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(5,5,10,2,3,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(6,6,4,13,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(7,7,12,10,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(8,8,5,NULL,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(9,9,14,1,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(10,10,2,13,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(11,11,3,11,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(12,12,17,2,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(13,13,18,NULL,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(14,14,19,NULL,NULL,1,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(15,4,4,1,NULL,0,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(16,4,17,2,NULL,0,NULL,'2026-12-12 00:26:06',1,'2026-12-12 00:26:06'),(33,43,4,1,NULL,1,1,'2026-12-12 02:03:33',1,'2026-12-12 02:03:32'),(34,44,19,NULL,NULL,1,NULL,'2026-12-12 02:03:33',1,'2026-12-12 02:03:33');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_tasks`
--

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
INSERT INTO `user_tasks` VALUES (1,1,'super_admin','Verify production .env and upload approved trustee photographs','admin','high','2026-12-20','pending','portal.php?module=admin&section=org-settings','2026-12-12 00:26:06'),(2,2,'founder_trustee','Review pending FDP expense voucher (₹14,500)','finance','high','2026-12-15','pending','portal.php?module=finance&section=approvals','2026-12-12 00:26:06'),(3,6,'faculty','Update Batch A attendance register for current week','academic','normal','2026-12-14','pending','portal.php?module=academic&section=attendance','2026-12-12 00:26:06'),(4,8,'accounts','Reconcile December fee receipts and 80G ledger','fees','normal','2026-12-18','pending','portal.php?module=fees&section=reconciliation','2026-12-12 00:26:06');
/*!40000 ALTER TABLE `user_tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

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
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `idx_users_username` (`username`),
  KEY `fk_users_role` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'admin.it','Aakash Pandey','admin@yserf.org','+91 98390 00001',NULL,13,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:22','::1','2026-12-12 00:26:06','2026-12-12 02:20:22'),(2,7,'founder.trustee','Managing Trustee Office','founder@yserf.org','+91 98390 00002',NULL,NULL,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:17','::1','2026-12-12 00:26:06','2026-12-12 02:20:17'),(3,8,'board.trustee','Board Governance Member','trustee@yserf.org','+91 98390 00003',NULL,NULL,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:17','::1','2026-12-12 00:26:06','2026-12-12 02:20:17'),(4,9,'kavita.joshi','Dr. Kavita Joshi','hod@yserf.org','+91 98390 00004',NULL,1,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:24','::1','2026-12-12 00:26:06','2026-12-12 02:20:24'),(5,10,'inst.head','Prof. S. K. Dubey','institution@yserf.org','+91 98390 00005',NULL,2,3,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:18','::1','2026-12-12 00:26:06','2026-12-12 02:20:18'),(6,4,'prateek.mishra','Er. Prateek Mishra','faculty@yserf.org','+91 98390 00006',NULL,13,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:16','::1','2026-12-12 00:26:06','2026-12-12 02:20:16'),(7,12,'office.ops','Priyanka Saxena','office@yserf.org','+91 98390 00007',NULL,10,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:20','::1','2026-12-12 00:26:06','2026-12-12 02:20:20'),(8,5,'accounts.fin','Raghav Gupta','accounts@yserf.org','+91 98390 00008',NULL,NULL,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:16','::1','2026-12-12 00:26:06','2026-12-12 02:20:16'),(9,14,'admissions.coord','Neha Chaturvedi','admissions@yserf.org','+91 98390 00009',NULL,1,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:19','::1','2026-12-12 00:26:06','2026-12-12 02:20:19'),(10,2,'aarav.student','Aarav Srivastava','aarav.s@yserf-scholar.org','+91 98391 44510',NULL,13,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:20','::1','2026-12-12 00:26:06','2026-12-12 02:20:20'),(11,3,'rituja.vol','Rituja Tiwari','volunteer@yserf.org','+91 98390 00011',NULL,11,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:19','::1','2026-12-12 00:26:06','2026-12-12 02:20:19'),(12,17,'meera.research','Meera Nair','meera.nair@yserf-scholar.org','+91 94150 77821',NULL,2,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:19','::1','2026-12-12 00:26:06','2026-12-12 02:20:19'),(13,18,'vikram.donor','Vikramaditya Rao','donor@yserf.org','+91 98390 00013',NULL,NULL,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:20:15','::1','2026-12-12 00:26:06','2026-12-12 02:20:15'),(14,19,'public.member','Citizen Member','member@yserf.org','+91 98390 00014',NULL,NULL,NULL,'$2y$10$YrPRi/HSQs7m6Amx5.BImOFV9qDmO2cQBHRzeCIL79s6D2So8Q/me',1,'2026-12-12 00:26:06','active',NULL,'en',0,NULL,NULL,NULL,NULL,'2026-12-12 00:26:06','2026-12-12 01:49:25'),(43,4,'auth_test_fac_1797021212_561','Dr. Test Faculty','auth_test_fac_1797021212@yserf-test.org','9876543211',NULL,1,NULL,'$2y$10$IEEA6LW6lQHVCdvS55zDcOhRxGWGu7gOR.pyp7Pmw4a7h1BRzPqv.',1,'2026-12-12 02:03:32','active',NULL,'en',1,NULL,NULL,'2026-12-12 02:03:33','::1','2026-12-12 02:03:32','2026-12-12 02:03:33'),(44,19,'auth_test_pub_1797021212_826','Public Test Citizen','auth_test_pub_1797021212@yserf-test.org','9876543299',NULL,NULL,NULL,'$2y$10$Yqq.LvJkWhwB.lswrjvbWOVcazLDXPFnB9UlrDrFIKBXDaHFg8jti',1,'2026-12-12 02:03:33','active',NULL,'en',0,NULL,NULL,'2026-12-12 02:03:33','::1','2026-12-12 02:03:33','2026-12-12 02:03:33');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `volunteer_applications`
--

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
INSERT INTO `volunteer_assignments` VALUES (1,1,1,'Field Literacy Coordinator','2026-08-15',48.0,'active',NULL,'2026-12-12 00:26:06');
/*!40000 ALTER TABLE `volunteer_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `volunteers`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `volunteers`
--

LOCK TABLES `volunteers` WRITE;
/*!40000 ALTER TABLE `volunteers` DISABLE KEYS */;
INSERT INTO `volunteers` VALUES (1,11,NULL,'VOL-2026-001','Rituja Tiwari','volunteer@yserf.org','+91 98390 00011','Lucknow','Digital Literacy, Youth Mentoring & Tailoring Camp','Weekends & Field Camps',NULL,'YSERF-VOL-2026-8001','active','2026-08-01','2026-12-12 00:26:06');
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

-- Dump completed on 2026-12-12  2:21:12

-- Consolidated schema changes from 010_erp_phase3_academics_fees.sql.
-- Migration 010: Phase 3 — Attendance Sessions, Correction Tracking & Fee Accounts
-- Additive only; preserves all existing 53 tables and records.

CREATE TABLE IF NOT EXISTS attendance_sessions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id BIGINT UNSIGNED NOT NULL,
  batch_id BIGINT UNSIGNED NULL,
  session_date DATE NOT NULL,
  topic VARCHAR(255) NULL,
  faculty_user_id BIGINT UNSIGNED NULL,
  status ENUM('open','closed','locked') NOT NULL DEFAULT 'open',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_attsess_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  INDEX idx_attsess_date (session_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_heads (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40) NOT NULL UNIQUE,
  name_en VARCHAR(120) NOT NULL,
  name_hi VARCHAR(120) NULL,
  active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_fee_accounts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id BIGINT UNSIGNED NOT NULL,
  course_id BIGINT UNSIGNED NOT NULL,
  total_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  waiver_reason VARCHAR(255) NULL,
  paid_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  due_date DATE NULL,
  status ENUM('pending','partial','paid','refunded') NOT NULL DEFAULT 'pending',
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_sfa_student_course (student_id, course_id),
  CONSTRAINT fk_sfa_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  CONSTRAINT fk_sfa_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_installments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  fee_account_id BIGINT UNSIGNED NOT NULL,
  installment_no TINYINT UNSIGNED NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  due_date DATE NOT NULL,
  status ENUM('pending','paid','overdue') NOT NULL DEFAULT 'pending',
  paid_at DATETIME NULL,
  CONSTRAINT fk_fi_account FOREIGN KEY (fee_account_id) REFERENCES student_fee_accounts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Consolidated schema changes from 011_erp_phase4_research_events_awards.sql.
-- Migration 011: Phase 4 — Research Peer Review, Events Agenda/Feedback & Awards Jury
-- Additive only; preserves all existing tables and records.

CREATE TABLE IF NOT EXISTS research_reviewers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id BIGINT UNSIGNED NOT NULL,
  reviewer_user_id BIGINT UNSIGNED NOT NULL,
  assigned_by BIGINT UNSIGNED NULL,
  conflict_declared BOOLEAN NOT NULL DEFAULT FALSE,
  status ENUM('assigned','completed','declined') NOT NULL DEFAULT 'assigned',
  assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rr_sub FOREIGN KEY (submission_id) REFERENCES research_submissions(id) ON DELETE CASCADE,
  CONSTRAINT fk_rr_user FOREIGN KEY (reviewer_user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uq_rr_sub_user (submission_id, reviewer_user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS research_reviews (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id BIGINT UNSIGNED NOT NULL,
  reviewer_user_id BIGINT UNSIGNED NOT NULL,
  round_no TINYINT UNSIGNED NOT NULL DEFAULT 1,
  recommendation ENUM('accept','minor_revision','major_revision','reject') NOT NULL,
  comments TEXT NULL,
  reviewed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rrev_sub FOREIGN KEY (submission_id) REFERENCES research_submissions(id) ON DELETE CASCADE,
  CONSTRAINT fk_rrev_user FOREIGN KEY (reviewer_user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS research_versions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id BIGINT UNSIGNED NOT NULL,
  version_no TINYINT UNSIGNED NOT NULL DEFAULT 1,
  file_path VARCHAR(255) NOT NULL,
  notes VARCHAR(255) NULL,
  uploaded_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rver_sub FOREIGN KEY (submission_id) REFERENCES research_submissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS event_sessions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id BIGINT UNSIGNED NOT NULL,
  session_title VARCHAR(200) NOT NULL,
  speaker_name VARCHAR(150) NULL,
  start_time DATETIME NULL,
  end_time DATETIME NULL,
  CONSTRAINT fk_es_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS event_feedback (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id BIGINT UNSIGNED NOT NULL,
  participant_email VARCHAR(190) NOT NULL,
  rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
  comments TEXT NULL,
  submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ef_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS award_jury_assignments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomination_id BIGINT UNSIGNED NOT NULL,
  jury_user_id BIGINT UNSIGNED NOT NULL,
  score TINYINT UNSIGNED NULL,
  remarks TEXT NULL,
  decision ENUM('pending','shortlist','approve','reject') NOT NULL DEFAULT 'pending',
  decided_at DATETIME NULL,
  CONSTRAINT fk_aja_nom FOREIGN KEY (nomination_id) REFERENCES award_nominations(id) ON DELETE CASCADE,
  CONSTRAINT fk_aja_user FOREIGN KEY (jury_user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uq_aja_nom_user (nomination_id, jury_user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Consolidated schema changes from 012_erp_phase5_documents_consent_cms.sql.
-- Migration 012: Phase 5 — Document Verification Logs, Revisions & Consent Tracking
-- Additive only; preserves all existing tables and records.

CREATE TABLE IF NOT EXISTS document_verification_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  serial_number VARCHAR(80) NOT NULL,
  verification_status ENUM('valid','revoked','cancelled','not_found') NOT NULL,
  requester_ip VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  verified_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_dvl_serial (serial_number),
  INDEX idx_dvl_time (verified_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS document_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  document_id BIGINT UNSIGNED NOT NULL,
  action_type ENUM('issued','reissued','revoked','cancelled') NOT NULL,
  reason VARCHAR(255) NULL,
  acted_by BIGINT UNSIGNED NULL,
  acted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_drev_doc FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE documents
  ADD COLUMN IF NOT EXISTS pdf_path VARCHAR(255) NULL AFTER template_theme,
  ADD COLUMN IF NOT EXISTS pdf_sha256 CHAR(64) NULL AFTER pdf_path;

ALTER TABLE admission_applications
  ADD COLUMN IF NOT EXISTS consent_version VARCHAR(30) NOT NULL DEFAULT 'v1.0' AFTER consent_verified,
  ADD COLUMN IF NOT EXISTS consent_recorded_at DATETIME NULL AFTER consent_version;

ALTER TABLE volunteer_applications
  ADD COLUMN IF NOT EXISTS consent_version VARCHAR(30) NOT NULL DEFAULT 'v1.0' AFTER consent_verified,
  ADD COLUMN IF NOT EXISTS consent_recorded_at DATETIME NULL AFTER consent_version;

-- Consolidated schema changes from 013_erp_phase6_razorpay_payments.sql.
-- Migration 013: Phase 6 — Razorpay Payment Orders, Transactions, Webhooks, Refunds & Notification Hooks
-- Additive only; preserves all existing tables and records.

CREATE TABLE IF NOT EXISTS payment_orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  internal_ref VARCHAR(64) NOT NULL UNIQUE,
  razorpay_order_id VARCHAR(80) NULL UNIQUE,
  purpose ENUM('donation','course_fee','event_fee') NOT NULL,
  reference_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  amount_paise BIGINT UNSIGNED NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'INR',
  status ENUM('initiated','pending','authorized','captured','failed','refunded','partially_refunded') NOT NULL DEFAULT 'initiated',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_po_purpose_ref (purpose, reference_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_transactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  razorpay_payment_id VARCHAR(80) NOT NULL UNIQUE,
  razorpay_signature VARCHAR(255) NULL,
  signature_verified BOOLEAN NOT NULL DEFAULT FALSE,
  amount_paise BIGINT UNSIGNED NOT NULL,
  method VARCHAR(40) NULL,
  status ENUM('authorized','captured','failed','refunded') NOT NULL DEFAULT 'captured',
  raw_payload JSON NULL,
  captured_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pt_order FOREIGN KEY (order_id) REFERENCES payment_orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_webhooks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  webhook_event_id VARCHAR(100) NOT NULL UNIQUE,
  event_type VARCHAR(80) NOT NULL,
  signature_valid BOOLEAN NOT NULL DEFAULT FALSE,
  processed BOOLEAN NOT NULL DEFAULT FALSE,
  payload JSON NOT NULL,
  received_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  processed_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_refunds (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  transaction_id BIGINT UNSIGNED NOT NULL,
  razorpay_refund_id VARCHAR(80) NULL UNIQUE,
  amount_paise BIGINT UNSIGNED NOT NULL,
  reason VARCHAR(255) NOT NULL,
  status ENUM('pending','processed','failed') NOT NULL DEFAULT 'pending',
  requested_by BIGINT UNSIGNED NOT NULL,
  approved_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pr_txn FOREIGN KEY (transaction_id) REFERENCES payment_transactions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Future Notification Module Extension Hook (SRS Section 8.14 — inactive until Phase 10)
CREATE TABLE IF NOT EXISTS notification_outbox (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_key VARCHAR(80) NOT NULL,
  channel ENUM('email','sms','whatsapp','in_app') NOT NULL DEFAULT 'in_app',
  recipient_user_id BIGINT UNSIGNED NULL,
  recipient_contact VARCHAR(190) NULL,
  payload JSON NOT NULL,
  status ENUM('queued','deferred','sent','failed') NOT NULL DEFAULT 'deferred',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_no_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Consolidated schema changes from 014_auth_must_change_password.sql.
-- Migration 014: First-Login Mandatory Password Change Enforcement
ALTER TABLE users
  ADD COLUMN IF NOT EXISTS must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER password_changed_at;

-- Keep the dashboard permission for public_user if absent from an older valid snapshot.
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON p.code = 'dashboard.view' WHERE r.slug = 'public_user';
