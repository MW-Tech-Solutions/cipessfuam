CREATE DATABASE IF NOT EXISTS ipess_jostum_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ipess_jostum_db;

-- IPESS-JOSTUM Institutional Platform SQL Backup
-- Generated via MysqliConnectionService on 2026-12-07 12:42:08
-- Database: ipess_jostum_db
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- Table structure for `academic_tracks`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `academic_tracks`;
CREATE TABLE `academic_tracks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `track_code` varchar(32) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` enum('executive_short','academic_degree') NOT NULL DEFAULT 'executive_short',
  `duration` varchar(100) NOT NULL,
  `delivery_mode` varchar(120) NOT NULL,
  `target_audience` text NOT NULL,
  `entry_requirements` text NOT NULL,
  `fee_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `funding_type` enum('world_bank_sponsored','subsidized','self_sponsored') NOT NULL DEFAULT 'subsidized',
  `admission_status` enum('open','upcoming','closed') NOT NULL DEFAULT 'open',
  `application_deadline` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `academic_tracks_track_code_unique` (`track_code`),
  UNIQUE KEY `academic_tracks_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `academic_tracks` (`id`, `track_code`, `title`, `slug`, `category`, `duration`, `delivery_mode`, `target_audience`, `entry_requirements`, `fee_amount`, `funding_type`, `admission_status`, `application_deadline`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Track A', 'Short Executive Certificate Courses', 'track-a-short-executive-courses', 'executive_short', '2 - 6 Weeks', 'Blended (In-Person Executive Intensive & Virtual)', 'Serving civil servants, procurement directors, environmental officers, social safeguards specialists, and private sector executives.', 'Minimum of OND, HND, or Bachelor\'s Degree with relevant public or private sector work experience.', '75000.00', 'subsidized', 'open', '2026-11-30', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `academic_tracks` (`id`, `track_code`, `title`, `slug`, `category`, `duration`, `delivery_mode`, `target_audience`, `entry_requirements`, `fee_amount`, `funding_type`, `admission_status`, `application_deadline`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Track B', 'Advanced Certificate Courses', 'track-b-advanced-certificate', 'executive_short', '3 - 6 Months', 'Hybrid (Weekend & Modular Intensive)', 'Early-career practitioners, MDA technical officers, NGO field staff, and qualified secondary school leavers.', 'Five (5) O-Level credits including English and Mathematics, or OND/NCE/Degree in any discipline.', '0.00', 'world_bank_sponsored', 'open', '2026-10-31', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `academic_tracks` (`id`, `track_code`, `title`, `slug`, `category`, `duration`, `delivery_mode`, `target_audience`, `entry_requirements`, `fee_amount`, `funding_type`, `admission_status`, `application_deadline`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Track C', 'Post-Graduate Diploma (PGD) in PESS', 'track-c-post-graduate-diploma', 'academic_degree', '12 Months (2 Semesters)', 'Full-Time & Executive Weekend', 'First Degree and HND holders seeking formal postgraduate specialization in Procurement, Environmental, or Social Standards.', 'Bachelor\'s Degree (minimum Third Class) or HND (minimum Lower Credit) from a recognized institution plus NYSC Discharge/Exemption Certificate.', '145000.00', 'subsidized', 'open', '2026-12-15', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `academic_tracks` (`id`, `track_code`, `title`, `slug`, `category`, `duration`, `delivery_mode`, `target_audience`, `entry_requirements`, `fee_amount`, `funding_type`, `admission_status`, `application_deadline`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Track D', 'Master\'s Degree (Professional & Academic MSc) & PhD Programmes', 'track-d-masters-and-phd', 'academic_degree', '18 - 36 Months', 'Full-Time / Modular Research', 'University graduates, researchers, and senior practitioners pursuing Professional MSc, Academic MSc, or PhD qualifications.', 'For MSc: Bachelor\'s Degree (min. Second Class Lower) or IPESS PGD (min. 3.50 CGPA). For PhD: Relevant MSc with min. 3.50/5.00 CGPA.', '220000.00', 'subsidized', 'open', '2026-12-20', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `academic_tracks` (`id`, `track_code`, `title`, `slug`, `category`, `duration`, `delivery_mode`, `target_audience`, `entry_requirements`, `fee_amount`, `funding_type`, `admission_status`, `application_deadline`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Track E', '4-Year Bachelor\'s Degree (BSc) Programme in PESS', 'track-e-bachelors-degree', 'academic_degree', '4 Years (8 Semesters)', 'Full-Time Campus Based (JOSTUM)', 'UTME candidates, Direct Entry applicants, and 200-Level inter-university transfer students (minimum 2.00 CGPA).', 'Five (5) O-Level credits (English, Mathematics, and 3 relevant subjects) + UTME score meeting JOSTUM cutoff, or 200-Level Transfer with min. 2.00 CGPA.', '95000.00', 'self_sponsored', 'upcoming', '2027-03-31', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');

-- --------------------------------------------------------
-- Table structure for `applications`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `applications`;
CREATE TABLE `applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_number` varchar(64) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `academic_track_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned NOT NULL,
  `surname` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `other_names` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `date_of_birth` date NOT NULL,
  `nationality` varchar(100) NOT NULL DEFAULT 'Nigerian',
  `state_of_origin` varchar(100) NOT NULL,
  `lga` varchar(100) NOT NULL,
  `sector_background` enum('Federal Civil Service','State Civil Service','Private Sector','NGO / Civil Society','Academia','Fresh Graduate') NOT NULL,
  `organization_name` varchar(255) DEFAULT NULL,
  `current_rank` varchar(255) DEFAULT NULL,
  `highest_qualification` varchar(255) NOT NULL,
  `institution_attended` varchar(255) NOT NULL,
  `graduation_year` varchar(16) NOT NULL,
  `cgpa_or_grade` varchar(64) NOT NULL,
  `nysc_status` varchar(64) NOT NULL,
  `status` enum('draft','submitted','under_review','queried','recommended','admitted','rejected') NOT NULL DEFAULT 'draft',
  `admin_remark` text DEFAULT NULL,
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applications_application_number_unique` (`application_number`),
  KEY `applications_user_id_foreign` (`user_id`),
  KEY `applications_academic_track_id_foreign` (`academic_track_id`),
  KEY `applications_unit_id_foreign` (`unit_id`),
  KEY `applications_reviewed_by_foreign` (`reviewed_by`),
  CONSTRAINT `applications_academic_track_id_foreign` FOREIGN KEY (`academic_track_id`) REFERENCES `academic_tracks` (`id`),
  CONSTRAINT `applications_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applications_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`),
  CONSTRAINT `applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `applications` (`id`, `application_number`, `user_id`, `academic_track_id`, `unit_id`, `surname`, `first_name`, `other_names`, `gender`, `date_of_birth`, `nationality`, `state_of_origin`, `lga`, `sector_background`, `organization_name`, `current_rank`, `highest_qualification`, `institution_attended`, `graduation_year`, `cgpa_or_grade`, `nysc_status`, `status`, `admin_remark`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES ('1', 'IPESS/2026/TRK-C/0001', '11', '3', '1', 'Orngu', 'Terna', 'David', 'Male', '1993-05-14', 'Nigerian', 'Benue', 'Makurdi', 'State Civil Service', 'Benue State Bureau of Public Procurement', 'Procurement Officer I', 'BSc Economics', 'Benue State University, Makurdi', '2017', '3.72 / 5.00 (Second Class Upper)', 'Completed (2018)', 'admitted', 'All credentials verified. Eligible for Track C PGD in Procurement Management.', '3', '2026-11-27 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');
INSERT INTO `applications` (`id`, `application_number`, `user_id`, `academic_track_id`, `unit_id`, `surname`, `first_name`, `other_names`, `gender`, `date_of_birth`, `nationality`, `state_of_origin`, `lga`, `sector_background`, `organization_name`, `current_rank`, `highest_qualification`, `institution_attended`, `graduation_year`, `cgpa_or_grade`, `nysc_status`, `status`, `admin_remark`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES ('2', 'IPESS/2026/TRK-B/0002', '10', '2', '2', 'Ibrahim', 'Amina', 'Yusuf', 'Female', '1996-09-21', 'Nigerian', 'Nasarawa', 'Lafia', 'Federal Civil Service', 'Federal Ministry of Environment', 'Environmental Scientific Officer II', 'BSc Environmental Science', 'Joseph Sarwuan Tarka University, Makurdi', '2021', '4.12 / 5.00 (Second Class Upper)', 'Completed (2022)', 'submitted', NULL, NULL, NULL, '2026-12-07 12:16:18', '2026-12-07 12:16:18');
INSERT INTO `applications` (`id`, `application_number`, `user_id`, `academic_track_id`, `unit_id`, `surname`, `first_name`, `other_names`, `gender`, `date_of_birth`, `nationality`, `state_of_origin`, `lga`, `sector_background`, `organization_name`, `current_rank`, `highest_qualification`, `institution_attended`, `graduation_year`, `cgpa_or_grade`, `nysc_status`, `status`, `admin_remark`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES ('3', 'IPESS/2026/TRK-A/0003', '10', '1', '3', 'Ibrahim', 'Amina', 'Yusuf', 'Female', '1996-09-21', 'Nigerian', 'Nasarawa', 'Lafia', 'NGO / Civil Society', 'Middle Belt Sustainable Development Network', 'Community Safeguards Analyst', 'BSc Environmental Science', 'Joseph Sarwuan Tarka University, Makurdi', '2021', '4.12 / 5.00', 'Completed (2022)', 'queried', 'Please upload a clearer scanned copy of your Employment Nomination Letter from your organization.', '3', '2026-12-05 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');

-- --------------------------------------------------------
-- Table structure for `application_documents`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `application_documents`;
CREATE TABLE `application_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint(20) unsigned NOT NULL,
  `document_type` enum('Passport Photo','Academic Certificate','Academic Transcript','NYSC Certificate','Employment Letter','ID Card') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `verification_status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_documents_application_id_foreign` (`application_id`),
  CONSTRAINT `application_documents_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `audit_logs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(120) NOT NULL,
  `auditable_type` varchar(160) DEFAULT NULL,
  `auditable_id` bigint(20) unsigned DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('1', '1', 'system.seeded', 'System', NULL, NULL, '{\"message\":\"IPESS-JOSTUM institutional database initialized with SPESSE records.\"}', '127.0.0.1', 'Artisan Seeder', '2026-12-07 12:16:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('2', '7', 'bursary.reconciliation_exported', NULL, NULL, NULL, '{\"count\":3}', '127.0.0.1', 'Symfony', '2026-12-07 12:28:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('3', '1', 'admin.mysqli_sql_backup_downloaded', NULL, NULL, NULL, '{\"filename\":\"ipess_jostum_db_backup_20261207_122813.sql\"}', '127.0.0.1', 'Symfony', '2026-12-07 12:28:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('4', '1', 'admin.mysqli_table_exported', NULL, NULL, NULL, '{\"table\":\"units\"}', '127.0.0.1', 'Symfony', '2026-12-07 12:28:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('5', '7', 'bursary.reconciliation_exported', NULL, NULL, NULL, '{\"count\":3}', '127.0.0.1', 'Symfony', '2026-12-07 12:28:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('6', '1', 'admin.mysqli_sql_backup_downloaded', NULL, NULL, NULL, '{\"filename\":\"ipess_jostum_db_backup_20261207_122843.sql\"}', '127.0.0.1', 'Symfony', '2026-12-07 12:28:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('7', '1', 'admin.mysqli_table_exported', NULL, NULL, NULL, '{\"table\":\"units\"}', '127.0.0.1', 'Symfony', '2026-12-07 12:28:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES ('8', '1', 'auth.login', 'App\\Models\\User', '1', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 12:34:17');

-- --------------------------------------------------------
-- Table structure for `cache`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `cache_locks`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `courses`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unit_id` bigint(20) unsigned NOT NULL,
  `academic_track_id` bigint(20) unsigned NOT NULL,
  `course_code` varchar(32) NOT NULL,
  `course_title` varchar(255) NOT NULL,
  `credit_units` int(10) unsigned NOT NULL DEFAULT 2,
  `semester` enum('First','Second','Module') NOT NULL DEFAULT 'First',
  `facilitator_name` varchar(255) DEFAULT NULL,
  `synopsis` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_course_code_unique` (`course_code`),
  KEY `courses_unit_id_foreign` (`unit_id`),
  KEY `courses_academic_track_id_foreign` (`academic_track_id`),
  CONSTRAINT `courses_academic_track_id_foreign` FOREIGN KEY (`academic_track_id`) REFERENCES `academic_tracks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `courses_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('1', '1', '1', 'PRC-101', 'Public Procurement Act & World Bank Procurement Regulations', '2', 'Module', 'Prof. Simon Tersoo Kpelai', 'Comprehensive executive study of Nigeria\'s Public Procurement Act 2007, Bureau of Public Procurement (BPP) thresholds, and World Bank IPF Procurement Regulations.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('2', '1', '2', 'PRC-202', 'E-Procurement Systems, Bid Evaluation & Contract Administration', '3', 'Module', 'Dr. Terkura Iornumbe', 'Hands-on training in digital tender portals, technical and financial bid evaluation matrices, contract award compliance, and variation order controls.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('3', '1', '3', 'PRC-701', 'Strategic Supply Chain Governance & Sustainable Procurement', '3', 'First', 'Prof. Simon Tersoo Kpelai', 'Integrates lifecycle costing, green procurement criteria, supplier risk auditing, and ethical integrity pacts in public infrastructure delivery.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('4', '1', '3', 'PRC-704', 'Procurement Auditing, Fraud Detection & Dispute Resolution', '3', 'Second', 'Dr. Comfort Ene Agbo', 'Covers forensic procurement auditing, red-flag detection in public tenders, debriefing protocols, and commercial arbitration.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('5', '1', '4', 'PRC-805', 'Public-Private Partnerships (PPP) & Infrastructure Concessioning', '3', 'First', 'Prof. Simon Tersoo Kpelai', 'Advanced postgraduate analysis of ICRC PPP frameworks, project finance structuring, risk allocation, and sovereign guarantee governance.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('6', '2', '1', 'ENV-101', 'Environmental & Social Impact Assessment (ESIA) Fundamentals', '2', 'Module', 'Prof. Rufus Sha\'ato', 'Practical overview of screening, scoping, baseline ecological sampling, impact mitigation hierarchies, and Federal Ministry of Environment EIA approvals.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('7', '2', '2', 'ENV-203', 'Environmental Management Plans (EMP) & Site Compliance Monitoring', '3', 'Module', 'Dr. Christopher Oche Eche', 'Operationalizing ESMP checklists, air/water/soil monitoring instruments, contractor environmental compliance audits, and corrective action tracking.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('8', '2', '3', 'ENV-702', 'Climate Change Adaptation, Carbon Accounting & Green Infrastructure', '3', 'First', 'Prof. Rufus Sha\'ato', 'Examines climate risk screening for capital projects, GHG inventory methods, nature-based solutions, and national climate policy alignment.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('9', '2', '4', 'ENV-804', 'Hazardous Waste Management, Pollution Chemistry & Remediation', '3', 'Second', 'Prof. Lami Angela Nnamonu', 'Advanced scientific and regulatory study of industrial effluent control, hazardous chemical handling, contaminated site remediation, and ESS3 standards.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('10', '2', '5', 'ENV-201', 'Principles of Ecological Safeguards & Biodiversity Conservation', '3', 'First', 'Dr. Grace Dooshima Tyav', 'Undergraduate foundation in habitat assessment, ecosystem services valuation, protected area laws, and sustainable natural resource stewardship.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('11', '3', '1', 'SOC-101', 'Stakeholder Engagement Plans (SEP) & Grievance Redress Mechanisms', '2', 'Module', 'Prof. Adolphus Angol Naswem', 'Designing culturally appropriate stakeholder consultations, multi-tier grievance intake channels, and confidential case resolution workflows.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('12', '3', '2', 'SOC-204', 'Gender Inclusion, Vulnerable Groups & SEAH Prevention', '3', 'Module', 'Dr. Priscilla Mnguember Agber', 'Equips field officers with survivor-centered protocols for preventing Sexual Exploitation, Abuse and Harassment (SEAH) and mainstreaming gender equity.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('13', '3', '3', 'SOC-701', 'Land Acquisition, Resettlement Action Plans (RAP) & Livelihood Restoration', '3', 'First', 'Prof. Adolphus Angol Naswem', 'In-depth training on World Bank ESS5 involuntary resettlement principles, asset valuation, compensation transparency, and post-relocation livelihood monitoring.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('14', '3', '4', 'SOC-803', 'Social Impact Assessment (SIA) & Community Development Agreements', '3', 'Second', 'Dr. Moses Terwase Dzer', 'Advanced methodologies in participatory social baselines, labor and working condition audits (ESS2), and enforceable community benefit agreements.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `courses` (`id`, `unit_id`, `academic_track_id`, `course_code`, `course_title`, `credit_units`, `semester`, `facilitator_name`, `synopsis`, `created_at`, `updated_at`) VALUES ('15', '3', '5', 'SOC-202', 'Introduction to Social Accountability & Participatory Governance', '3', 'Second', 'Dr. Priscilla Mnguember Agber', 'Undergraduate introduction to citizen scorecards, social audits, institutional transparency, and inclusive public service delivery.', '2026-12-07 12:16:17', '2026-12-07 12:16:17');

-- --------------------------------------------------------
-- Table structure for `course_registrations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `course_registrations`;
CREATE TABLE `course_registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `enrollment_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `session` varchar(32) NOT NULL DEFAULT '2026/2027',
  `status` enum('registered','approved','completed') NOT NULL DEFAULT 'registered',
  `score` decimal(5,2) DEFAULT NULL,
  `grade` varchar(8) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_registrations_enrollment_id_course_id_session_unique` (`enrollment_id`,`course_id`,`session`),
  KEY `course_registrations_course_id_foreign` (`course_id`),
  CONSTRAINT `course_registrations_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_registrations_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `course_registrations` (`id`, `enrollment_id`, `course_id`, `session`, `status`, `score`, `grade`, `created_at`, `updated_at`) VALUES ('1', '1', '3', '2026/2027', 'completed', '78.50', 'A', '2026-12-07 12:16:18', '2026-12-07 12:16:18');
INSERT INTO `course_registrations` (`id`, `enrollment_id`, `course_id`, `session`, `status`, `score`, `grade`, `created_at`, `updated_at`) VALUES ('2', '1', '4', '2026/2027', 'approved', NULL, NULL, '2026-12-07 12:16:18', '2026-12-07 12:16:18');

-- --------------------------------------------------------
-- Table structure for `enrollments`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `application_id` bigint(20) unsigned NOT NULL,
  `matric_or_trainee_id` varchar(64) NOT NULL,
  `academic_track_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned NOT NULL,
  `academic_session` varchar(32) NOT NULL DEFAULT '2026/2027',
  `enrollment_status` enum('active','completed','deferred') NOT NULL DEFAULT 'active',
  `admitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `enrollments_matric_or_trainee_id_unique` (`matric_or_trainee_id`),
  KEY `enrollments_user_id_foreign` (`user_id`),
  KEY `enrollments_application_id_foreign` (`application_id`),
  KEY `enrollments_academic_track_id_foreign` (`academic_track_id`),
  KEY `enrollments_unit_id_foreign` (`unit_id`),
  CONSTRAINT `enrollments_academic_track_id_foreign` FOREIGN KEY (`academic_track_id`) REFERENCES `academic_tracks` (`id`),
  CONSTRAINT `enrollments_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`),
  CONSTRAINT `enrollments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `enrollments` (`id`, `user_id`, `application_id`, `matric_or_trainee_id`, `academic_track_id`, `unit_id`, `academic_session`, `enrollment_status`, `admitted_at`, `created_at`, `updated_at`) VALUES ('1', '11', '1', 'IPESS/JOSTUM/2026/PROC/001', '3', '1', '2026/2027', 'active', '2026-11-27 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');

-- --------------------------------------------------------
-- Table structure for `failed_jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `faqs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category` enum('General & SPESSE','Admissions & Tracks','Transfers & Eligibility','Fees & Scholarships') NOT NULL DEFAULT 'General & SPESSE',
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'General & SPESSE', 'What is the aim of the World Bank SPESSE Project at IPESS-JOSTUM?', 'The Sustainable Procurement, Environmental and Social Standards Enhancement (SPESSE) Project is a World Bank-supported initiative coordinated through the National Universities Commission (NUC) to establish Centres of Excellence in Nigerian universities. Its primary aim is to build sustainable institutional and human capacity in Procurement Management, Environmental Sustainability, and Social Development across both public and private sectors.', '1', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'General & SPESSE', 'Who are the target beneficiaries of IPESS-JOSTUM programmes?', 'IPESS programmes serve Federal and State civil servants, staff of Ministries, Departments and Agencies (MDAs), private sector practitioners, NGO and civil society officers, development consultants, university academics, fresh graduates, and qualified secondary school leavers seeking careers in PESS standards.', '2', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Admissions & Tracks', 'What is the difference between Tracks A, B, C, D, and E?', 'Track A covers Short Executive Certificate Courses (2-6 weeks) for working professionals. Track B covers Advanced Certificate Courses (3-6 months) for practitioners and school leavers. Track C is the 12-month Post-Graduate Diploma (PGD). Track D comprises Professional/Academic Master\'s (MSc) and PhD degree programmes (18-36 months). Track E is the 4-year Bachelor\'s Degree (BSc) programme.', '3', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Transfers & Eligibility', 'What is the policy for 200-Level Inter-University Transfer into Track E (BSc)?', 'Candidates seeking 200-level inter-university or intra-university transfer into the Track E Bachelor\'s Degree (BSc) in Procurement, Environmental, or Social Standards must possess a minimum Cumulative Grade Point Average (CGPA) of 2.00 on a 5.00 scale from a recognized university, alongside meeting the five O-Level credit requirements including English Language and Mathematics.', '4', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Fees & Scholarships', 'Are all IPESS programmes free or sponsored by the World Bank?', 'Sponsorship varies transparently by academic track. Track B (Advanced Certificate) cohorts benefit from World Bank SPESSE full sponsorship grants subject to eligibility verification. Tracks A, C, and D operate under heavily subsidized SPESSE tuition or self/organization-sponsored fee schedules, with JOSTUM staff tuition waivers available through the Bursary Desk.', '5', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'General & SPESSE', 'How can students or staff confidentially report a grievance or safeguard concern?', 'IPESS-JOSTUM maintains an independent Safeguards and Grievance Redress Portal accessible directly from the website header. Reporters may submit Grievance Redress cases, Sexual Harassment & Misconduct reports, or Journey Management Advisories either anonymously or with contact details, and immediately receive a unique tracking token (e.g., SGM-2026-XXXXX) to monitor committee resolution.', '6', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');

-- --------------------------------------------------------
-- Table structure for `impact_metrics`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `impact_metrics`;
CREATE TABLE `impact_metrics` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(255) NOT NULL,
  `metric_value` int(10) unsigned NOT NULL DEFAULT 0,
  `suffix` varchar(16) DEFAULT NULL,
  `icon_class` varchar(80) NOT NULL DEFAULT 'bi-bar-chart-fill',
  `display_order` int(10) unsigned NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `impact_metrics` (`id`, `label`, `metric_value`, `suffix`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Trained Participants', '1053', '+', 'bi-mortarboard-fill', '1', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `impact_metrics` (`id`, `label`, `metric_value`, `suffix`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Completed Courses', '798', '+', 'bi-journal-check', '2', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `impact_metrics` (`id`, `label`, `metric_value`, `suffix`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Expert Faculty & Industry Advisors', '35', '+', 'bi-person-workspace', '3', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `impact_metrics` (`id`, `label`, `metric_value`, `suffix`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Partner MDAs & Organizations', '42', '+', 'bi-building-check', '4', '1', '2026-12-07 12:16:17', '2026-12-07 12:16:17');

-- --------------------------------------------------------
-- Table structure for `invoices_payments`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `invoices_payments`;
CREATE TABLE `invoices_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference_code` varchar(64) NOT NULL,
  `application_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `waiver_type` enum('none','world_bank_full_grant','jostum_staff_waiver') NOT NULL DEFAULT 'none',
  `net_payable` decimal(12,2) NOT NULL DEFAULT 0.00,
  `remita_rrr` varchar(64) DEFAULT NULL,
  `payment_proof_path` varchar(255) DEFAULT NULL,
  `status` enum('unpaid','pending_verification','verified','waived') NOT NULL DEFAULT 'unpaid',
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_payments_reference_code_unique` (`reference_code`),
  KEY `invoices_payments_application_id_foreign` (`application_id`),
  KEY `invoices_payments_user_id_foreign` (`user_id`),
  KEY `invoices_payments_verified_by_foreign` (`verified_by`),
  CONSTRAINT `invoices_payments_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoices_payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoices_payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `invoices_payments` (`id`, `reference_code`, `application_id`, `user_id`, `amount`, `waiver_type`, `net_payable`, `remita_rrr`, `payment_proof_path`, `status`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES ('1', 'INV-IPESS-2026-0001', '1', '11', '145000.00', 'none', '145000.00', '3408-9217-6642', NULL, 'verified', '7', '2026-11-28 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');
INSERT INTO `invoices_payments` (`id`, `reference_code`, `application_id`, `user_id`, `amount`, `waiver_type`, `net_payable`, `remita_rrr`, `payment_proof_path`, `status`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES ('2', 'INV-IPESS-2026-0002', '2', '10', '0.00', 'world_bank_full_grant', '0.00', NULL, NULL, 'waived', '7', '2026-12-04 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');
INSERT INTO `invoices_payments` (`id`, `reference_code`, `application_id`, `user_id`, `amount`, `waiver_type`, `net_payable`, `remita_rrr`, `payment_proof_path`, `status`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES ('3', 'INV-IPESS-2026-0003', '3', '10', '75000.00', 'none', '75000.00', NULL, NULL, 'unpaid', NULL, NULL, '2026-12-07 12:16:18', '2026-12-07 12:16:18');

-- --------------------------------------------------------
-- Table structure for `jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `job_batches`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `leadership_profiles`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `leadership_profiles`;
CREATE TABLE `leadership_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `titles_credentials` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `category` enum('principal_officer','centre_leadership','deputy_leader','management_committee') NOT NULL DEFAULT 'management_committee',
  `unit_name` varchar(255) DEFAULT NULL,
  `bio` text NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `leadership_profiles` (`id`, `full_name`, `titles_credentials`, `designation`, `category`, `unit_name`, `bio`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'ENGR. PROFESSOR ISAAC N. ITODO', 'FNSE, FAENG, NPON', 'Vice-Chancellor, JOSTUM', 'principal_officer', 'Office of the Vice-Chancellor', 'Engr. Professor Isaac N. Itodo is the Vice-Chancellor of Joseph Sarwuan Tarka University, Makurdi (JOSTUM) and Principal Sponsor of IPESS. A Fellow of the Nigerian Society of Engineers and the Nigerian Academy of Engineering, he provides strategic university governance and institutional oversight for the World Bank SPESSE Centre of Excellence.', 'leadership/teammember1.jpg', '1', '1', '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `leadership_profiles` (`id`, `full_name`, `titles_credentials`, `designation`, `category`, `unit_name`, `bio`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'PROFESSOR LAMI ANGELA NNAMONU', 'FICCON, FCSN', 'Centre Leader and Director, IPESS', 'centre_leadership', 'IPESS Directorate', 'Professor Lami Angela Nnamonu is the Centre Leader and Director of IPESS at JOSTUM. A distinguished scholar and Fellow of the Chemical Society of Nigeria and the Institute of Chartered Chemists of Nigeria, she leads strategic partnerships with the World Bank, NUC, and partner MDAs to deliver high-impact capacity building across Nigeria.', 'leadership/teammember02.jpg', '2', '1', '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `leadership_profiles` (`id`, `full_name`, `titles_credentials`, `designation`, `category`, `unit_name`, `bio`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'PROFESSOR SIMON TERSOO KPELAI', 'PhD', 'Deputy Centre Leader, Procurement Management', 'deputy_leader', 'Procurement Management', 'Professor Simon Tersoo Kpelai oversees academic quality, executive training curriculum, and industry partnerships for the Procurement Management Unit at IPESS-JOSTUM, advancing transparent public procurement and supply chain standards.', 'leadership/teammember2.jpg', '3', '1', '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `leadership_profiles` (`id`, `full_name`, `titles_credentials`, `designation`, `category`, `unit_name`, `bio`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'PROFESSOR RUFUS SHA\'ATO', 'PhD', 'Deputy Centre Leader, Environmental Sustainability', 'deputy_leader', 'Environmental Sustainability', 'Professor Rufus Sha\'ato leads the Environmental Sustainability Unit at IPESS-JOSTUM. His leadership anchors applied research and professional certification in Environmental Impact Assessment, pollution chemistry, climate resilience, and World Bank environmental safeguard compliance.', 'leadership/teammember3.jpg', '4', '1', '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `leadership_profiles` (`id`, `full_name`, `titles_credentials`, `designation`, `category`, `unit_name`, `bio`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'PROFESSOR ADOLPHUS ANGOL NASWEM', 'PhD', 'Deputy Centre Leader, Sustainable Social Development', 'deputy_leader', 'Sustainable Social Development', 'Professor Adolphus Angol Naswem directs the Sustainable Social Development Unit at IPESS-JOSTUM, championing social safeguards, participatory stakeholder engagement, resettlement planning, and community grievance redress systems.', 'leadership/teammember4.jpg', '5', '1', '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `leadership_profiles` (`id`, `full_name`, `titles_credentials`, `designation`, `category`, `unit_name`, `bio`, `photo_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'DR. CHRISTOPHER OCHE ECHE', 'PhD', 'Deputy Director, IPESS', 'centre_leadership', 'IPESS Directorate', 'Dr. Christopher Oche Eche serves as Deputy Director of IPESS, coordinating operational administration, academic programme delivery, monitoring and evaluation (M&E), and inter-unit academic compliance.', 'leadership/teammember5.jpeg', '6', '1', '2026-12-07 12:16:17', '2026-12-07 12:42:08');

-- --------------------------------------------------------
-- Table structure for `migrations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '0001_01_00_000000_create_units_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2026_01_01_000001_create_leadership_profiles_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2026_01_01_000002_create_academic_tracks_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2026_01_01_000003_create_courses_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('8', '2026_01_01_000004_create_applications_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('9', '2026_01_01_000005_create_application_documents_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('10', '2026_01_01_000006_create_invoices_payments_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('11', '2026_01_01_000007_create_enrollments_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('12', '2026_01_01_000008_create_course_registrations_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('13', '2026_01_01_000009_create_safeguard_tickets_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('14', '2026_01_01_000010_create_posts_bulletins_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('15', '2026_01_01_000011_create_impact_metrics_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('16', '2026_01_01_000012_create_faqs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('17', '2026_01_01_000013_create_site_settings_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('18', '2026_01_01_000014_create_audit_logs_table', '1');

-- --------------------------------------------------------
-- Table structure for `password_reset_tokens`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `posts_bulletins`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `posts_bulletins`;
CREATE TABLE `posts_bulletins` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('news','event','bulletin','announcement') NOT NULL DEFAULT 'news',
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text NOT NULL,
  `body` longtext NOT NULL,
  `cover_image_path` varchar(255) DEFAULT NULL,
  `attachment_pdf_path` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('draft','pending_approval','published','archived') NOT NULL DEFAULT 'draft',
  `author_id` bigint(20) unsigned NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_bulletins_slug_unique` (`slug`),
  KEY `posts_bulletins_author_id_foreign` (`author_id`),
  CONSTRAINT `posts_bulletins_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `posts_bulletins` (`id`, `type`, `title`, `slug`, `summary`, `body`, `cover_image_path`, `attachment_pdf_path`, `event_date`, `expires_at`, `is_featured`, `status`, `author_id`, `published_at`, `created_at`, `updated_at`) VALUES ('1', 'announcement', '2026/2027 Admissions Open for IPESS Tracks A, B, C & D Programmes', '2026-2027-admissions-open-tracks-a-to-d', 'Applications are now invited from suitably qualified candidates across public, private, and civil society sectors for the 2026/2027 academic session at IPESS-JOSTUM.', 'The Institute of Procurement, Environmental and Social Standards (IPESS), Joseph Sarwuan Tarka University, Makurdi (JOSTUM), hereby announces the opening of online applications for the 2026/2027 academic session across Tracks A (Short Executive Courses), B (Advanced Certificate - World Bank Sponsored), C (Post-Graduate Diploma), and D (MSc and PhD).\n\nProspective applicants should register on the IPESS Admissions Portal, complete the five-step digital application form, upload required credentials, and monitor verification status directly from their dashboard.\n\nFor inquiries, contact the Admissions Desk on +234 8066 321 522 or email cipess@cipessfuam.edu.ng.', NULL, NULL, NULL, '2027-01-31', '1', 'published', '9', '2026-11-25 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');
INSERT INTO `posts_bulletins` (`id`, `type`, `title`, `slug`, `summary`, `body`, `cover_image_path`, `attachment_pdf_path`, `event_date`, `expires_at`, `is_featured`, `status`, `author_id`, `published_at`, `created_at`, `updated_at`) VALUES ('2', 'news', 'IPESS-JOSTUM Surpasses 1,050 Trained PESS Professionals Across Nigeria', 'ipess-jostum-surpasses-1050-trained-pess-professionals', 'Centre Leader Prof. Lami Angela Nnamonu highlights milestone M&E impact figures during the 2026 SPESSE Joint Implementation Support Mission.', 'The Institute of Procurement, Environmental and Social Standards (IPESS) at Joseph Sarwuan Tarka University, Makurdi has recorded a major milestone under the World Bank-sponsored SPESSE Project, surpassing 1,053 trained participants and 798 completed specialized courses across Federal and State MDAs, private enterprises, and civil society organizations.\n\nSpeaking during the 2026 quarterly review, the Centre Leader and Director, Professor Lami Angela Nnamonu (FICCON, FCSN), commended the Vice-Chancellor, Engr. Professor Isaac N. Itodo, and the three Deputy Centre Leaders for maintaining rigorous academic quality and strong gender inclusion across all cohorts.', NULL, NULL, NULL, NULL, '1', 'published', '9', '2026-11-29 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');
INSERT INTO `posts_bulletins` (`id`, `type`, `title`, `slug`, `summary`, `body`, `cover_image_path`, `attachment_pdf_path`, `event_date`, `expires_at`, `is_featured`, `status`, `author_id`, `published_at`, `created_at`, `updated_at`) VALUES ('3', 'event', '2026 National Executive Workshop on World Bank ESF & E-Procurement Compliance', '2026-national-executive-workshop-esf-eprocurement', 'A three-day intensive stakeholder workshop hosted at the IPESS Complex, JOSTUM Makurdi for MDA Procurement, Environmental, and Social Safeguards Directors.', 'IPESS-JOSTUM in collaboration with partner Federal and State Ministries, Departments and Agencies will convene the 2026 National Executive Workshop on World Bank Environmental and Social Framework (ESF) Implementation and Digital E-Procurement Governance.\n\nKey sessions will be led by Prof. Simon Tersoo Kpelai (Procurement Management), Prof. Rufus Sha\'ato (Environmental Sustainability), and Prof. Adolphus Angol Naswem (Sustainable Social Development). Participants will receive executive certificates of participation.', NULL, NULL, '2026-12-22', NULL, '0', 'published', '9', '2026-12-02 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');
INSERT INTO `posts_bulletins` (`id`, `type`, `title`, `slug`, `summary`, `body`, `cover_image_path`, `attachment_pdf_path`, `event_date`, `expires_at`, `is_featured`, `status`, `author_id`, `published_at`, `created_at`, `updated_at`) VALUES ('4', 'bulletin', 'IPESS-JOSTUM Quarterly Institutional Bulletin (Q3/Q4 2026 Edition)', 'ipess-jostum-quarterly-bulletin-q3-q4-2026', 'Official quarterly digest detailing SPESSE programme milestones, curriculum accreditation updates, gender parity analytics, and Safeguards Desk compliance reports.', 'The Q3/Q4 2026 edition of the IPESS-JOSTUM Quarterly Bulletin documents our institutional progress in expanding sustainable procurement, environmental impact assessment, and social development capacity in North-Central Nigeria and beyond.\n\nHighlights include the readiness roadmap for Track E (4-Year BSc Programme), upgraded digital admissions and Remita bursary verification workflows, and expanded MDA industry partnerships.', NULL, NULL, NULL, NULL, '0', 'published', '9', '2026-12-05 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');

-- --------------------------------------------------------
-- Table structure for `safeguard_tickets`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `safeguard_tickets`;
CREATE TABLE `safeguard_tickets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tracking_token` varchar(64) NOT NULL,
  `category` enum('Grievance Redress','Sexual Harassment & Misconduct','Journey Management Advisory') NOT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `reporter_name` varchar(255) DEFAULT NULL,
  `reporter_email` varchar(255) DEFAULT NULL,
  `reporter_phone` varchar(32) DEFAULT NULL,
  `incident_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `evidence_path` varchar(255) DEFAULT NULL,
  `priority` enum('standard','high','urgent') NOT NULL DEFAULT 'standard',
  `status` enum('open','investigating','escalated','resolved','closed') NOT NULL DEFAULT 'open',
  `resolution_notes` text DEFAULT NULL,
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `safeguard_tickets_tracking_token_unique` (`tracking_token`),
  KEY `safeguard_tickets_assigned_to_foreign` (`assigned_to`),
  CONSTRAINT `safeguard_tickets_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `safeguard_tickets` (`id`, `tracking_token`, `category`, `is_anonymous`, `reporter_name`, `reporter_email`, `reporter_phone`, `incident_date`, `location`, `subject`, `description`, `evidence_path`, `priority`, `status`, `resolution_notes`, `assigned_to`, `resolved_at`, `created_at`, `updated_at`) VALUES ('1', 'SGM-2026-84920', 'Grievance Redress', '0', 'Chukwuemeka Okafor', 'c.okafor@example.org', '+234 8091 223 411', '2026-11-18', 'IPESS Lecture Hall B, JOSTUM', 'Delay in Issuance of Track A Executive Workshop Certificate', 'I completed the October 2026 Track A Environmental Safeguards short course and submitted all module assessments, but have not yet received notification regarding certificate collection.', NULL, 'standard', 'investigating', 'Admissions and Programme Registry have been contacted to confirm batch printing status. Update expected within 48 hours.', '8', NULL, '2026-12-07 12:16:18', '2026-12-07 12:16:18');
INSERT INTO `safeguard_tickets` (`id`, `tracking_token`, `category`, `is_anonymous`, `reporter_name`, `reporter_email`, `reporter_phone`, `incident_date`, `location`, `subject`, `description`, `evidence_path`, `priority`, `status`, `resolution_notes`, `assigned_to`, `resolved_at`, `created_at`, `updated_at`) VALUES ('2', 'SGM-2026-91405', 'Journey Management Advisory', '1', NULL, NULL, NULL, '2026-11-28', 'Makurdi - North Bank Corridor', 'Request for Evening Fieldwork Shuttle Escort Protocol', 'Track C Environmental Sustainability field sampling group requests confirmation of university shuttle departure schedules and safety focal point contacts for late-afternoon field visits.', NULL, 'high', 'resolved', 'Journey Management Desk issued updated 2026 fieldwork transit guidelines and assigned a dedicated campus safety liaison officer to all off-campus practical sessions.', '8', '2026-12-06 12:42:08', '2026-12-07 12:16:18', '2026-12-07 12:42:08');

-- --------------------------------------------------------
-- Table structure for `sessions`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('QNIu3iwAgj5Fg7WVSP1Krd8HeUnDXo38KfMtvCFn', '1', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQkRsalBQU1psMG5xSlJYNG1tZUdkTzNvTGpDeUxydEZLcHZOYk10RiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcHBsaWNhbnQvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE5OiJhcHBsaWNhbnQuZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMzgxMTY3MWFmMmZjMjlhZjI1ZjM3NDI5ZTE3ZjliZGQ2NmYwNjkwY2YzYjNhZDcwYWEwNTU2MDA5MzBkNTIzNSI7fQ==', '1796643264');

-- --------------------------------------------------------
-- Table structure for `site_settings`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(120) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(64) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('1', 'institution_name', 'Institute of Procurement, Environmental and Social Standards (IPESS)', 'general', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('2', 'institution_short', 'IPESS - JOSTUM', 'general', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('3', 'host_university', 'Joseph Sarwuan Tarka University, Makurdi (JOSTUM)', 'general', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('4', 'official_phone', '+234 8066 321 522', 'contact', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('5', 'official_email', 'cipess@cipessfuam.edu.ng', 'contact', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('6', 'campus_address', 'IPESS Complex, Joseph Sarwuan Tarka University, Makurdi (JOSTUM), Benue State, Nigeria', 'contact', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('7', 'office_hours', 'Mon - Fri: 8:00 AM - 5:00 PM | Sat: 9:00 AM - 3:00 PM', 'contact', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('8', 'academic_session', '2026/2027', 'admissions', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('9', 'admission_banner_status', '2026/2027 Admissions Open for Tracks A - D', 'admissions', '2026-12-07 12:16:17', '2026-12-07 12:16:17');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES ('10', 'centre_leader_welcome', 'On behalf of the Vice-Chancellor of Joseph Sarwuan Tarka University, Makurdi (JOSTUM), Engr. Professor Isaac N. Itodo (FNSE, FAENG, NPON), and the entire Management Committee, it is my distinct privilege to welcome you to the Institute of Procurement, Environmental and Social Standards (IPESS).\n\nEstablished as a World Bank-sponsored Centre of Excellence under the Sustainable Procurement, Environmental and Social Standards Enhancement (SPESSE) Project in partnership with the National Universities Commission (NUC) and the Federal Ministry of Finance, our raison d\'etre is to build sustainable human capacity across Nigeria\'s public and private sectors.\n\nThrough our five structured academic and executive tracks (Tracks A through E) spanning Procurement Management, Environmental Sustainability, and Sustainable Social Development, IPESS equips civil servants, industry practitioners, non-governmental actors, and university scholars with globally benchmarked competencies, ethical leadership, and practical field readiness. We invite prospective applicants, partner MDAs, and institutional stakeholders to explore our programmes and join us in advancing transparent governance and sustainable national development.\n\nProfessor Lami Angela Nnamonu (FICCON, FCSN)\nCentre Leader and Director, IPESS - JOSTUM', 'leadership', '2026-12-07 12:16:17', '2026-12-07 12:16:17');

-- --------------------------------------------------------
-- Table structure for `units`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `units`;
CREATE TABLE `units` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(16) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon_class` varchar(80) NOT NULL DEFAULT 'bi-building',
  `tagline` varchar(255) NOT NULL,
  `overview` text NOT NULL,
  `objectives` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`objectives`)),
  `prospectus_pdf_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `units_code_unique` (`code`),
  UNIQUE KEY `units_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `units` (`id`, `code`, `name`, `slug`, `icon_class`, `tagline`, `overview`, `objectives`, `prospectus_pdf_path`, `created_at`, `updated_at`) VALUES ('1', 'PROC', 'Procurement Management', 'procurement-management', 'bi-briefcase-fill', 'Transparent public and corporate procurement governance, supply chain integrity, and value-for-money contract administration.', 'The Procurement Management Unit trains procurement officers, contract administrators, project managers, and fresh graduates in internationally recognized public procurement law, World Bank Procurement Regulations, e-Procurement workflows, bid evaluation, and ethical supply chain management.', '[\"Develop skilled procurement professionals compliant with the Public Procurement Act and World Bank IPF Procurement Regulations.\",\"Strengthen institutional capacity for transparent tendering, bid evaluation, and contract lifecycle management.\",\"Promote sustainable green procurement and anti-corruption safeguards across Federal and State MDAs.\",\"Equip graduates with digital e-Procurement, logistics analytics, and strategic sourcing skills.\"]', 'prospectuses/procurement-management.pdf', '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `units` (`id`, `code`, `name`, `slug`, `icon_class`, `tagline`, `overview`, `objectives`, `prospectus_pdf_path`, `created_at`, `updated_at`) VALUES ('2', 'ENV', 'Environmental Sustainability', 'environmental-sustainability', 'bi-tree-fill', 'Environmental impact assessment, climate resilience, ecological safeguards, and regulatory compliance for sustainable projects.', 'The Environmental Sustainability Unit builds multidisciplinary expertise in Environmental and Social Impact Assessment (ESIA), Environmental Management Plans (EMP), pollution control, biodiversity conservation, climate change adaptation, and World Bank Environmental and Social Framework (ESF) compliance.', '[\"Train practitioners to conduct rigorous Environmental Impact Assessments (EIA) and Environmental Audits.\",\"Build technical proficiency in World Bank Environmental Standards (ESS1, ESS3, ESS6) and national NESREA regulations.\",\"Foster research and practical solutions for climate resilience, waste management, and ecological restoration.\",\"Prepare environmental safeguard officers for infrastructure, agriculture, energy, and urban development projects.\"]', 'prospectuses/environmental-sustainability.pdf', '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `units` (`id`, `code`, `name`, `slug`, `icon_class`, `tagline`, `overview`, `objectives`, `prospectus_pdf_path`, `created_at`, `updated_at`) VALUES ('3', 'SOC', 'Sustainable Social Development', 'sustainable-social-development', 'bi-people-fill', 'Social safeguards, stakeholder engagement, resettlement planning, gender inclusion, and community grievance redress.', 'The Sustainable Social Development Unit develops capacity in Social Impact Assessment (SIA), Resettlement Action Plans (RAP), Stakeholder Engagement Plans (SEP), gender equity, labor and working conditions, and community-centered Grievance Redress Mechanisms (GRM).', '[\"Equip social development officers to design and implement inclusive Stakeholder Engagement Plans and Grievance Redress Mechanisms.\",\"Build competence in land acquisition, involuntary resettlement planning (ESS5), and vulnerable group protection.\",\"Advance gender equality, prevention of Sexual Exploitation, Abuse and Harassment (SEAH), and occupational safety standards.\",\"Promote participatory community development and social accountability across public investment programmes.\"]', 'prospectuses/sustainable-social-development.pdf', '2026-12-07 12:16:17', '2026-12-07 12:42:08');

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(32) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','management','admissions','unit_coordinator','bursary','safeguards','media_editor','applicant','student','public') NOT NULL DEFAULT 'applicant',
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `staff_or_matric_no` varchar(64) DEFAULT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_staff_or_matric_no_unique` (`staff_or_matric_no`),
  KEY `users_unit_id_foreign` (`unit_id`),
  CONSTRAINT `users_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('1', 'IPESS Super Administrator', 'admin@cipessfuam.edu.ng', '+234 8066 321 522', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'super_admin', NULL, 'JOSTUM/IPESS/ADM/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('2', 'Prof. Lami Angela Nnamonu', 'director@cipessfuam.edu.ng', '+234 8066 321 501', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'management', NULL, 'JOSTUM/IPESS/DIR/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('3', 'Admissions & Registry Officer', 'admissions@cipessfuam.edu.ng', '+234 8066 321 502', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'admissions', NULL, 'JOSTUM/IPESS/REG/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('4', 'Prof. Simon Tersoo Kpelai (Procurement Coord.)', 'procurement.coord@cipessfuam.edu.ng', '+234 8066 321 503', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'unit_coordinator', '1', 'JOSTUM/IPESS/PROC/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('5', 'Prof. Rufus Sha\'ato (Environmental Coord.)', 'environment.coord@cipessfuam.edu.ng', '+234 8066 321 504', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'unit_coordinator', '2', 'JOSTUM/IPESS/ENV/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('6', 'Prof. Adolphus Angol Naswem (Social Dev. Coord.)', 'social.coord@cipessfuam.edu.ng', '+234 8066 321 505', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'unit_coordinator', '3', 'JOSTUM/IPESS/SOC/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('7', 'IPESS Bursary & Finance Officer', 'bursary@cipessfuam.edu.ng', '+234 8066 321 506', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'bursary', NULL, 'JOSTUM/IPESS/BUR/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('8', 'Safeguards & Grievance Desk Officer', 'safeguards@cipessfuam.edu.ng', '+234 8066 321 507', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'safeguards', NULL, 'JOSTUM/IPESS/SGM/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('9', 'Media & Communications Editor', 'media@cipessfuam.edu.ng', '+234 8066 321 508', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'media_editor', NULL, 'JOSTUM/IPESS/MED/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('10', 'Amina Yusuf Ibrahim', 'applicant@cipessfuam.edu.ng', '+234 8034 112 890', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'applicant', NULL, NULL, NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `unit_id`, `staff_or_matric_no`, `avatar_path`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES ('11', 'Terna David Orngu', 'student@cipessfuam.edu.ng', '+234 8055 774 210', '$2y$12$9UHXEzYWkO9XsY9WO1hVZOVhQ/6hCHweeZKDX1Q8.2bU3Z2gdCqiG', 'student', '1', 'IPESS/JOSTUM/2026/PROC/001', NULL, '1', '2026-12-07 12:42:08', NULL, '2026-12-07 12:16:17', '2026-12-07 12:42:08');

SET FOREIGN_KEY_CHECKS = 1;