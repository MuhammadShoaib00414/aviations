/*
SQLyog Community v13.1.7 (64 bit)
MySQL - 8.0.30 : Database - aviation_app
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`aviation_app` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `aviation_app`;

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(53,'2014_10_12_000000_create_users_table',1),
(54,'2014_10_12_100000_create_password_resets_table',1),
(55,'2019_08_19_000000_create_failed_jobs_table',1),
(56,'2019_12_14_000001_create_personal_access_tokens_table',1),
(57,'2023_05_28_090500_add_login_fields_to_users_table',1),
(58,'2023_06_11_075700_create_permission_tables',1),
(59,'2023_06_12_013333_add_profile_photo_path_column_to_users_table',1),
(60,'2023_09_01_111139_create_regions_table',1),
(61,'2023_09_01_111140_create_countries_table',1),
(62,'2023_09_01_111141_create_airport_type_table',1),
(63,'2023_09_01_111142_create_airports_table',1),
(64,'2023_09_01_111608_create_airline_table',1),
(65,'2023_09_01_111657_create_aircraft_types_table',1),
(66,'2023_09_01_111658_create_aircraft_table',1),
(67,'2023_09_01_111800_create_client_table',1),
(68,'2023_09_01_112008_create_client_airport_airline_mapping_table',1),
(69,'2023_09_05_074845_create_flight_numbers_table',1),
(70,'2023_09_05_082638_create_flights_table',1),
(71,'2023_09_05_092727_create_messages_table',1),
(72,'2023_09_05_093748_create_ssr_table',1),
(73,'2023_09_05_100025_create_services_table',1),
(74,'2023_09_05_100913_create_delays_table',1),
(75,'2023_09_05_121153_create_departments_table',1),
(76,'2023_09_06_123401_create_authentication_log_table',1),
(77,'2023_09_07_083257_add_columns_to_users_table',1),
(78,'2023_09_08_095524_create_flight_staff_table',1),
(79,'2023_09_08_100250_create_locations_table',1),
(80,'2023_09_08_105654_create_flight_schedules_table',1),
(81,'2023_09_27_093059_imap_msgs',1),
(82,'2023_10_13_142748_add_column_to_airports_table',2),
(83,'2023_10_19_173930_create_aircraft_registration_prefix_table',2),
(84,'2023_10_23_141001_add_column_to_flights_table',2),
(85,'2023_10_23_150154_add_column_to_aircraft_table',2),
(86,'2023_10_23_172220_add_column_to_airline_table',2),
(87,'2023_11_01_155107_add_column_to_flight_schedules_table',3),
(88,'2023_11_07_054758_alter_airport_id_to_aircraft',4),
(89,'2023_11_10_054729_create_generals_table',4),
(90,'2023_11_11_131433_create_slas_table',4),
(92,'2023_11_14_154324_add_column_to_messages_table',5),
(93,'2024_02_04_224727_create_import_flight_schedules_table',6),
(94,'2024_02_04_224759_create_import_flight_schedule_details_table',7),
(95,'2024_02_10_132018_create_temp_flight_schedules_table',8),
(96,'2024_02_25_102657_add_columnns_for_upload_flights_table',9),
(97,'2024_02_26_205049_add_flight_info_to_flight_numbers_table',10),
(98,'2024_03_02_151651_add_flight_number_id_to_flights_table',11),
(99,'2019_09_28_102009_create_settings_table',12),
(100,'2024_05_06_124510_add_additional_columns_to_users_table',13),
(101,'2024_05_06_142938_add_leave_columns_to_employees_table',14),
(102,'2024_05_08_034745_add_airport_id_to_users_table',15),
(103,'2024_05_08_043030_create_staff_airline_slas_table',16),
(104,'2024_05_15_052725_create_companies_table',17),
(105,'2024_05_13_054603_add_report_id_to_users_table',18),
(106,'2024_05_16_175447_add_time_index_to_hrm_employee_not_availability',19),
(107,'2024_05_27_163230_add_emergency_contact_to_hrm_employee_table',20),
(108,'2024_05_31_093214_add_approvel_columns_to_hrm_designations_table',21),
(109,'2024_06_04_171046_add_leave_attachment_to_hrm_leaves_table',22),
(110,'2024_06_02_171032_create_approvals_table',23),
(111,'2024_10_25_203600_update_roster_service_employee_dates',24),
(112,'2024_10_25_204912_update_rosters_type_column',25),
(113,'2024_10_25_184423_create_airline_cabins_table',26),
(114,'2024_11_08_164826_add_itinerary_flights_table',27),
(115,'2024_10_15_194634_create_user_logs_table',28),
(116,'2024_11_17_095236_add_c_next_week_to_flights_table',29),
(117,'2024_11_18_113609_add_from_to_date_time_columns_to_hrm_employee_not_availability_table',30),
(118,'2024_11_20_201433_add_flight_airport_sla_column_to_roster_service_employee',31),
(119,'2024_11_25_214739_add_is_valid_flight_numbers_table',32),
(120,'2024_11_29_094007_add_document_column_to_library',33),
(121,'2024_12_03_103845_add_signed_at_column_to_library',34),
(122,'2024_12_10_213049_create_sequence_flags_table',35),
(123,'2024_10_15_191638_create_blocked_ips_table',36),
(124,'2024_12_20_131515_create_flight_comm_ckin_table',37),
(125,'2024_12_25_144404_add_staff_names_to_flight_comm_ckin_table',38),
(126,'2024_12_17_135805_create_asset_types_table',39),
(127,'2024_12_17_140309_create_assets_table',40),
(128,'2024_12_19_091200_create_asset_assignments_table',41),
(129,'2024_12_19_092012_create_asset_returns_table',42),
(130,'2024_12_26_085124_create_comments_table',43),
(131,'2025_01_02_122423_create_equipment_assignments_table',44),
(132,'2025_01_02_122356_create_equipment_types_table',45),
(133,'2025_01_02_122337_create_equipments_table',46),
(134,'2025_01_06_220151_create_airline_fhr_fields_table',47),
(135,'2025_01_07_105305_create_fhr_table',48),
(136,'2025_01_07_180026_create_airline_pts_fields_table',49),
(137,'2025_01_08_204350_add_location_columns_to_user_logs_table',50),
(138,'2025_01_10_142346_add_catering_column_to_pts_table',51),
(139,'2025_01_11_112805_add_before_arrival_column_to_t_r_c_s_table',52),
(140,'2025_01_23_091652_add_baggage_at_ckin_column_to_flight_comm_ckin_table',53),
(141,'2025_01_14_123529_add_accountability_column_to_equipment_assignments_table',54),
(142,'2025_02_03_171101_add_columns_to_flights_comm',55),
(143,'2025_02_03_073517_create_airline_contacts_table',56),
(144,'2025_02_03_183251_create_airline_staff_option_table',57),
(145,'2025_02_04_183220_add_owner_operator_id_column_to_aircraft_table',58),
(146,'2025_02_06_054322_add_role_level_to_roles_table',59),
(147,'2025_02_08_093427_add_type_column_to_aircraft_table',60),
(148,'2025_02_07_190829_create_other_operators_table',61),
(149,'2025_02_10_140959_add_gate_spvr_staff_to_flight_comm_ckin_table',62),
(150,'2025_02_12_090821_create_staff_attendance_table',63),
(151,'2025_02_10_173030_create_settings_templates_table',64),
(152,'2023_11_10_054729_create_airline_generals_table',65);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
