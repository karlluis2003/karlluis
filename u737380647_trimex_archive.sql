/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.3-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: u737380647_trimex_archive
-- ------------------------------------------------------
-- Server version	11.8.3-MariaDB-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `approvals`
--

DROP TABLE IF EXISTS `approvals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `approvals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `research_id` int(11) NOT NULL,
  `approver_id` int(11) NOT NULL,
  `status` enum('approved','rejected') NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_approvals_research` (`research_id`),
  CONSTRAINT `fk_approvals_research` FOREIGN KEY (`research_id`) REFERENCES `research` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approvals`
--

/*!40000 ALTER TABLE `approvals` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `approvals` VALUES
(5,2,3,'approved','','2025-10-18 15:27:07');
/*!40000 ALTER TABLE `approvals` ENABLE KEYS */;
commit;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `research_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_comment_research` (`research_id`),
  KEY `fk_comment_user` (`user_id`),
  CONSTRAINT `fk_comment_research` FOREIGN KEY (`research_id`) REFERENCES `research` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_comment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
commit;

--
-- Table structure for table `research`
--

DROP TABLE IF EXISTS `research`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `research` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `abstract` text DEFAULT NULL,
  `authors` varchar(255) DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `program` varchar(120) DEFAULT NULL,
  `keywords` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_research_user` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_program_year` (`program`,`year`),
  CONSTRAINT `fk_research_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `research`
--

/*!40000 ALTER TABLE `research` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `research` VALUES
(2,3,'wannacry ranzomware attack','sadasdasdasdadasdas','asdasda',2017,'','Web','res_68f3b1c664d067.71696840.pdf','approved','2025-10-18 15:27:02'),
(3,23,'Web-Based Management System with SMS and E-mail Notification for Biñan Tricycle Franchising and Regulatory Board','Binan Tricycle Franchising and Regulatory Board (BTFRB) is an agency of the City Government of Binan under the City Community Affairs Office which is responsible for circulating, overseeing, executing and managing compliance of policies, laws, and regulations of tricycle services. The office is situated at POSO office, BC3 Building, Brgy. Zapote, Binan City, Laguna. The management is under the supervision of Mr. Ronaldo Roscain. There are 4,450 registered tricycle franchises which are members of 45 TODA and with an average client of 30 tricycle operators and drivers in a day. The most frequent violation that is being violated for the past five years were Invalid or No Franchise and Illegal Parking at Poblacion and San Antonio respectively.','Alfred J. Paldez, Ryan R. Pintucan , Erica S. Sere, Louie F. Agustin',2018,'BS Information Technology',NULL,'uploads/res_69210bf37f5d19.43335931.pdf','approved','2025-11-22 01:03:47'),
(4,23,'Modified Learning Management System: Making A Difference in E-Learning this New Normal','The Learning Management System (LMS) is a type of web-based software that is hosted on a server and is used to handle students\' information, program enrollment, course content, and evaluation tools. The primary goal of this study was to ascertain the efficacy of learning management systems in affecting change in this new normal school context. The research study engaged 38 students from various courses who were enrolled in the Citi Global College\'s Weekend Education Program. A descriptive research design was adopted in this study. Descriptive research is one in which the range of one or more variables is described without respect for any causal or other assumption. The frequency (f) and percentage (%) relevant factors were used to determine the respondents\' demographic profile in terms of age, sex, course, year level, available internet connection, and gadget use at home; whereas the weighted Mean (WM), t-test, and f-test variables were used to analyze the gathered data regarding the level of effectiveness on the quality characteristics of the learning management system and to determine if there were significant differences in respondents\' assessments. The study\'s findings indicate that respondents were all working students; the majority of them use mobile data as their available internet subscription; and that there was no significant difference in the level of effectiveness of LMS\'s quality characteristics when respondents were grouped according to their demographic profile. The study recommended that instructors allow students sufficient time to process their output at the LMS because they were working students; prepare video tutorials to familiarize students with the LMS platform; use a good or faster internet connection of at least 4 Mbps and at least Android Marshmallow or iOS 8 on their mobile devices; and that the Learning Management System may be proposed for use by other neighboring schools.','Dr. Louie F. Agustin',2022,'BS Education',NULL,'uploads/res_69210cbe456256.82736779.pdf','approved','2025-11-22 01:07:10'),
(5,23,'From NABRC Conference 2020 Proceedings – Sample Paper:  “Work Life Balance of Women School Teachers: A Study with Special Reference to Private Schools in Tirunelveli District”','The Indian Scenario has been altering radically due to globalization, excessive degree of Competitiveness and work culture of organization. The existing research study go down with the Work Life Balance of Women working in several educational organizations in order to find out the intensity of their work life balance which is having great significance on their entire wellbeing and on their efficiency. Organization, which effectively focus on these issues of various work life Balance policies, are showing the way to a healthy working environment for a concern as well as its workers also. Institutions are consider to provide a balanced life for their workforce as they understand that today’s knowledge workers are less anxious about financial security which earlier bound them to their employers. These types of approaches have already come into the several Educational Institutions and the numbers of them are already going ahead to take measures for the effective and efficient balance in the work life with one’s own life. Work life balance has occurs as the one of the most important aspects having the effect on the Organization’s competence. In support of this objective a survey was carried out for the assessment of a Work Life Balance Indicator of professionals and also highlights the issues associated with work life balance of women school teachers in educational institutions and the aspect in order to ascertain work life balance.','Dr. J. Kamala Juliet, Isaac  S. Kavitha',2020,'BS Business Management',NULL,'uploads/res_69210d92aa80a5.16605550.pdf','approved','2025-11-22 01:10:42'),
(6,23,'Online Learning Challenges of ICT Students During Post-Pandemic Transition','This study explores the major challenges experienced by ICT students during the transition from online learning to face-to-face and hybrid modalities after the pandemic. It identifies key factors influencing motivation, technological access, and learning engagement. Findings provide insights that may guide improvements in flexible learning approaches, digital readiness, and institutional support systems.','Santiago, R.L.',2023,'BS Information Technology *Year:* 2023',NULL,'uploads/res_692114694aefd6.20461058.pdf','approved','2025-11-22 01:39:53'),
(7,23,'Digital Marketing Strategies and Customer Engagement of Shopee Users','This study investigates how digital marketing strategies influence customer engagement among Shopee users. It analyzes patterns in consumer behavior, promotional exposure, and buying decisions triggered by vouchers, advertisements, and platform-generated recommendations.','Villanueva, K.F., & Luciano, M.C.',2024,'BSBA – Marketing Management',NULL,'uploads/res_69211496d81f22.41413851.pdf','approved','2025-11-22 01:40:38'),
(8,23,'asddsad','gfhgfhfhg','Dr. Louie F. Agustin',2022,'BS Information Technology',NULL,'uploads/res_69218637a159f6.01763102.pdf','approved','2025-11-22 09:45:27');
/*!40000 ALTER TABLE `research` ENABLE KEYS */;
commit;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','faculty','admin') NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `users` VALUES
(1,'Karl Luis','admin@edu','$2y$10$JBXZufNBZ8nv3LUhHrSrsubm7TaWlC0sVAXbS3WImr1JbZVNryr8C','admin','2025-10-18 13:28:44'),
(3,'Karl Luis','karl@gmail.com','$2y$10$d3pXjHgQPyOegoMCpiwi8e4GPxGy0Oo.5YeNINbcT4d21FdewKbt.','faculty','2025-10-18 13:35:48'),
(4,'Karl Luis','karl0@gmail.com','$2y$10$qtkx.9.as1DPNWqs3uP48ux1hHcdHgwjmW0V3btmcV3WAiJ/xdoPS','student','2025-10-18 14:29:56'),
(19,'Karl Luis','karlluissanggalang0@gmail.com','$2y$10$gMSwb93sBnaUKuAKkForj.peCkzHHl0ubrD/MIwfnkOjnI9CCteja','student','2025-11-21 09:30:56'),
(20,'tintin','karlluissanggalang67@gmail.com','$2y$10$N1iNJ4bt1gexxyaJzqU4QOzt8.R4xa3rbnaXY5f.DXmqB1zPhsOe.','student','2025-11-21 11:57:06'),
(21,'sally','sally@gmail.com','$2y$10$oedti4HDHyCtfrDT/P87Y.5RyDrNSq22x/xxFEo6bGXBk81HRMaCS','student','2025-11-21 12:20:28'),
(22,'kobi','kobi@gmail.com','$2y$10$LBEIN6pRSZoGk38eqYHwHuA8Be/v0NqgLjN9Sa3jZbhLKcMHPb/Ya','student','2025-11-21 12:28:14'),
(23,'Admin','admin@edu.ph','FIREBASE_USER','admin','2025-11-22 01:01:13'),
(24,'Karl Luis','sanggalang0@gmail.com','FIREBASE_USER','student','2025-11-22 04:07:50'),
(25,'karl Luis','asdfghjkl@gmail.com','FIREBASE_USER','faculty','2025-11-22 04:10:20'),
(26,'allen','allen@gmail.com','FIREBASE_USER','student','2025-11-22 04:17:15'),
(27,'Karl','harremcapisanan@gmail.com','FIREBASE_USER','student','2025-11-22 04:22:21'),
(28,'Marky Ganda','markyganda@gmail.com','FIREBASE_USER','student','2025-11-22 05:15:59'),
(29,'Rolly Manabat','rollymanabat@trimexcolleges.edu.ph','FIREBASE_USER','student','2025-11-22 05:44:26'),
(30,'allen','allen09@gmail.com','FIREBASE_USER','student','2025-11-24 09:56:58'),
(31,'Toby','machristinacastillon@gmail.com','FIREBASE_USER','student','2025-11-28 19:16:35'),
(32,'Toby','machristinacastillon11@gmail.com','FIREBASE_USER','student','2025-11-28 19:18:50'),
(33,'jed','jed@gmail.com','FIREBASE_USER','student','2025-11-29 03:36:43'),
(34,'Karl luis','faculty@edu.ph','FIREBASE_USER','faculty','2025-12-14 20:48:36'),
(35,'jedallen','jedmallete@gmail.com','FIREBASE_USER','student','2025-12-15 12:04:51');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
commit;

--
-- Dumping routines for database 'u737380647_trimex_archive'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-01-03 14:56:12
