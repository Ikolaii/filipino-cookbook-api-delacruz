/*
SQLyog Community v13.3.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - filipino_cookbook_api
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`filipino_cookbook_api` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `filipino_cookbook_api`;

/*Table structure for table `categories` */

DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `category_id` int(10) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `categories` */

insert  into `categories`(`category_id`,`category_name`) values 
(1,'Main Dish'),
(2,'Soup'),
(3,'Dessert');

/*Table structure for table `food_ingredients` */

DROP TABLE IF EXISTS `food_ingredients`;

CREATE TABLE `food_ingredients` (
  `food_id` int(10) DEFAULT NULL,
  `ingredient_id` int(10) DEFAULT NULL,
  KEY `food_id` (`food_id`),
  KEY `ingredient_id` (`ingredient_id`),
  CONSTRAINT `food_id` FOREIGN KEY (`food_id`) REFERENCES `foods` (`food_id`),
  CONSTRAINT `ingredient_id` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`ingredient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `food_ingredients` */

/*Table structure for table `foods` */

DROP TABLE IF EXISTS `foods`;

CREATE TABLE `foods` (
  `food_id` int(10) NOT NULL AUTO_INCREMENT,
  `category_id` int(10) NOT NULL,
  `origin_id` int(10) DEFAULT NULL,
  `food_name` varchar(250) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  PRIMARY KEY (`food_id`),
  KEY `category_id` (`category_id`),
  KEY `origin_id` (`origin_id`),
  CONSTRAINT `category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  CONSTRAINT `origin_id` FOREIGN KEY (`origin_id`) REFERENCES `origins` (`origin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `foods` */

/*Table structure for table `ingredients` */

DROP TABLE IF EXISTS `ingredients`;

CREATE TABLE `ingredients` (
  `ingredient_id` int(10) NOT NULL AUTO_INCREMENT,
  `ingredient_name` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`ingredient_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `ingredients` */

insert  into `ingredients`(`ingredient_id`,`ingredient_name`) values 
(1,'Soy Sauce'),
(2,'Vinegar'),
(3,'Garlic'),
(4,'Bay Leaves'),
(5,'Black Pepper'),
(6,'Soy Sauce'),
(7,'Vinegar'),
(8,'Garlic'),
(9,'Bay Leaves'),
(10,'Black Pepper');

/*Table structure for table `origins` */

DROP TABLE IF EXISTS `origins`;

CREATE TABLE `origins` (
  `origin_id` int(10) NOT NULL AUTO_INCREMENT,
  `origin_name` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`origin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `origins` */

insert  into `origins`(`origin_id`,`origin_name`) values 
(1,'Philippines'),
(2,'Ilocos'),
(3,'Pampanga');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
