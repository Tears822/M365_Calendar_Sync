/*
SQLyog Ultimate v10.42 
MySQL - 5.6.13-rc61.0-log : Database - bcApplication
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`bcApplication` /*!40100 DEFAULT CHARACTER SET utf8 */;

USE `bcApplication`;

/*Table structure for table `bc_customer_clients_visits` */

DROP TABLE IF EXISTS `bc_customer_clients_visits`;

CREATE TABLE `bc_customer_clients_visits` (
  `visit_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `visit_client_id` bigint(20) unsigned NOT NULL,
  `visit_customer_id` bigint(20) unsigned NOT NULL,
  `visit_agency_id` bigint(20) unsigned DEFAULT NULL,
  `visit_country_id` bigint(20) unsigned DEFAULT NULL,
  `visit_date` int(10) DEFAULT NULL COMMENT 'Zeitpunkt',
  `visit_to` int(10) unsigned DEFAULT NULL COMMENT 'Bis',
  `visit_zip` varchar(50) DEFAULT NULL,
  `visit_city` varchar(255) DEFAULT NULL,
  `visit_local` varchar(255) DEFAULT NULL COMMENT 'Lokal, z.B. Caféteria',
  `visit_max_candidates` int(10) unsigned DEFAULT '0' COMMENT 'Anzahl vermittelter Kandidaten',
  `visit_max_candidates_fix` int(10) unsigned DEFAULT '0' COMMENT 'Anzahl vermittelter Kandidaten',
  `visit_max_candidates_temp` int(10) unsigned DEFAULT '0' COMMENT 'Anzahl vermittelter Kandidaten',
  `visit_max_our_candidates` int(10) unsigned DEFAULT NULL COMMENT 'Unsere vermittelten Kandidaten',
  `visit_max_our_candidates_fix` int(10) unsigned DEFAULT NULL COMMENT 'Unsere vermittelten Kandidaten',
  `visit_max_our_candidates_temp` int(10) unsigned DEFAULT NULL COMMENT 'Unsere vermittelten Kandidaten',
  `visit_our_candidates_remarks` longtext COMMENT 'Anzahl unsere vermittelten Kandidaten',
  `visit_ranking_service` int(10) unsigned DEFAULT '4' COMMENT 'Bewertung Dienstleistung',
  `visit_ranking_reactiontime` int(10) unsigned DEFAULT '4' COMMENT 'Bewertung Reaktionszeit',
  `visit_ranking_supply_demand` int(10) unsigned DEFAULT '4' COMMENT 'Bewertung Deckungsgrad',
  `visit_ranking_competence` int(10) unsigned DEFAULT '4' COMMENT 'Bewertung Deckungsgrad',
  `visit_budget` int(10) unsigned DEFAULT '0' COMMENT 'Kunde Budget',
  `visit_market_share` int(10) unsigned DEFAULT '0' COMMENT 'Marktanteil Kunde',
  `visit_coorporation` text COMMENT 'Zusammenarbeit mit anderen Firmen',
  `visit_is_educated` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung (An)gelernt',
  `visit_is_professional` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Berufsmann',
  `visit_is_helper` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Hilfskraft',
  `visit_is_accurate` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Pünktlich',
  `visit_is_relyable` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Zuverlässig',
  `visit_has_tools` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Mit Werkzeug',
  `visit_protection_equipment` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Schutzanzug',
  `visit_has_driver_licence` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Permis',
  `visit_car_is_needed` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Auto notwendig',
  `visit_big_projects_possible` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Auto notwendig',
  `visit_demissions_forcastable` tinyint(1) unsigned DEFAULT '2' COMMENT 'Anforderung Auto notwendig',
  `visit_expirience_in_years` int(10) unsigned DEFAULT '0' COMMENT 'Erfahrung in Jahren',
  `visit_addition_skills` longtext COMMENT 'Zusätzliche Anforderungen',
  `visit_target` int(10) unsigned DEFAULT '1' COMMENT 'Ziel des Besuchs',
  `visit_target_achieved` int(10) unsigned DEFAULT '2' COMMENT 'Ziel erreicht',
  `visit_target_old` text COMMENT 'Ziel erreicht (Import)',
  `visit_max_personal_demand` int(10) unsigned DEFAULT '0' COMMENT 'Anzahl offene Vakanzen (Personalbedarf)',
  `visit_allowance` int(10) unsigned DEFAULT '0' COMMENT 'Spesen',
  `visit_allowance_food` double(10,2) unsigned DEFAULT '0.00' COMMENT 'Spesen',
  `visit_allowance_total` double(10,2) unsigned DEFAULT '0.00' COMMENT 'Spesen',
  `visit_allowance_others` double(10,2) unsigned DEFAULT '0.00' COMMENT 'Spesen',
  `visit_allowance_travel` double(10,2) unsigned DEFAULT '0.00' COMMENT 'Spesen',
  `visit_vancancies` int(10) unsigned DEFAULT '0' COMMENT 'Spesen',
  `visit_remarks` longtext COMMENT 'Bemerkungen zum Besuch',
  `visit_compentent_partner` tinyint(1) DEFAULT NULL COMMENT 'Bemerkungen zum Besuch',
  `visit_satisfaction_rented_workers` tinyint(1) DEFAULT NULL COMMENT 'Bemerkungen zum Besuch',
  `visit_treatement_reclamations` tinyint(1) DEFAULT NULL COMMENT 'Bemerkungen zum Besuch',
  `visit_compairision_to_other_companies` tinyint(1) DEFAULT NULL COMMENT 'Bemerkungen zum Besuch',
  `visit_output_development` tinyint(1) DEFAULT NULL COMMENT 'Bemerkungen zum Besuch',
  `visit_improvement_suggestions` text COMMENT 'Bemerkungen zum Besuch',
  `visit_dateadded` int(10) unsigned DEFAULT '0',
  `visit_dateupdated` int(10) unsigned DEFAULT '0',
  `visit_taskboard_id` bigint(20) unsigned DEFAULT NULL COMMENT 'Referenz auf gespeicherte Pendenz',
  `visit_notify_by` bigint(20) unsigned DEFAULT '1' COMMENT 'Email / SMS oder keine',
  `visit_is_a_visit` tinyint(1) unsigned DEFAULT '1' COMMENT '1 = is a visit; 2 =is not a visit; 3 = custom report and customer feedback are completed;',
  PRIMARY KEY (`visit_id`),
  KEY `FK_bc_customer_clients_visits_bc_customer` (`visit_customer_id`),
  KEY `FK_bc_customer_clients_visits_bc_customer_clients` (`visit_client_id`),
  KEY `FK_bc_customer_clients_visits_bc_customer_clients_agencies` (`visit_agency_id`),
  KEY `FK_bc_customer_clients_visits_bc_countries` (`visit_country_id`),
  KEY `visit_dateadded` (`visit_dateadded`,`visit_dateupdated`),
  KEY `visit_date` (`visit_date`,`visit_to`),
  CONSTRAINT `FK_bc_customer_clients_visits_bc_countries` FOREIGN KEY (`visit_country_id`) REFERENCES `bc_countries` (`country_id`),
  CONSTRAINT `FK_bc_customer_clients_visits_bc_customer_clients` FOREIGN KEY (`visit_client_id`) REFERENCES `bc_customer_clients` (`client_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_bc_customer_clients_visits_bc_customer_clients_agencies` FOREIGN KEY (`visit_agency_id`) REFERENCES `bc_customer_clients_agencies` (`agency_id`) ON DELETE SET NULL ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
