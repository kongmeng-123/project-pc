-- MySQL dump 10.13  Distrib 8.0.19, for Win64 (x86_64)
--
-- Host: localhost    Database: fruit_water
-- ------------------------------------------------------
-- Server version	8.0.44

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
-- Table structure for table `bought_tb`
--

DROP TABLE IF EXISTS `bought_tb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bought_tb` (
  `B_ID` int NOT NULL AUTO_INCREMENT,
  `Product_ID` int NOT NULL,
  PRIMARY KEY (`B_ID`),
  KEY `Product_ID` (`Product_ID`),
  CONSTRAINT `bought_tb_ibfk_1` FOREIGN KEY (`Product_ID`) REFERENCES `product_tb` (`Product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bought_tb`
--

LOCK TABLES `bought_tb` WRITE;
/*!40000 ALTER TABLE `bought_tb` DISABLE KEYS */;
INSERT INTO `bought_tb` VALUES (27,1),(28,1),(30,2),(29,4);
/*!40000 ALTER TABLE `bought_tb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `express_tb`
--

DROP TABLE IF EXISTS `express_tb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `express_tb` (
  `EX_ID` int NOT NULL AUTO_INCREMENT,
  `Product_ID` int DEFAULT NULL,
  `user_order` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`EX_ID`),
  KEY `Product_ID` (`Product_ID`),
  CONSTRAINT `express_tb_ibfk_1` FOREIGN KEY (`Product_ID`) REFERENCES `product_tb` (`Product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `express_tb`
--

LOCK TABLES `express_tb` WRITE;
/*!40000 ALTER TABLE `express_tb` DISABLE KEYS */;
INSERT INTO `express_tb` VALUES (20,85,'kongmeng','2026-01-21 10:01:49');
/*!40000 ALTER TABLE `express_tb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `like_tb`
--

DROP TABLE IF EXISTS `like_tb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `like_tb` (
  `LIKE_ID` int NOT NULL AUTO_INCREMENT,
  `Product_ID` int NOT NULL,
  PRIMARY KEY (`LIKE_ID`),
  KEY `Product_ID` (`Product_ID`),
  CONSTRAINT `like_tb_ibfk_1` FOREIGN KEY (`Product_ID`) REFERENCES `product_tb` (`Product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `like_tb`
--

LOCK TABLES `like_tb` WRITE;
/*!40000 ALTER TABLE `like_tb` DISABLE KEYS */;
INSERT INTO `like_tb` VALUES (10,1),(12,1),(13,1);
/*!40000 ALTER TABLE `like_tb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_tb`
--

DROP TABLE IF EXISTS `order_tb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_tb` (
  `OrderID` int NOT NULL AUTO_INCREMENT,
  `Product_ID` int NOT NULL,
  `user_order` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`OrderID`),
  KEY `Product_ID` (`Product_ID`),
  CONSTRAINT `order_tb_ibfk_1` FOREIGN KEY (`Product_ID`) REFERENCES `product_tb` (`Product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_tb`
--

LOCK TABLES `order_tb` WRITE;
/*!40000 ALTER TABLE `order_tb` DISABLE KEYS */;
INSERT INTO `order_tb` VALUES (30,85,'kongmeng','2026-04-19 07:38:05');
/*!40000 ALTER TABLE `order_tb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_tb`
--

DROP TABLE IF EXISTS `product_tb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_tb` (
  `Product_ID` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`Product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_tb`
--

LOCK TABLES `product_tb` WRITE;
/*!40000 ALTER TABLE `product_tb` DISABLE KEYS */;
INSERT INTO `product_tb` VALUES (1,'ນໍ້າຫມາກສະຕໍເບີຣີ',15000.00,'image/cup1.jpg'),(2,'ນໍ້າຫມາກແອັບເປີ່',10000.00,'image/cup7.jpg'),(4,'ນໍ້ານົມໄຂ່ຫມູກ',50000.00,'image/grape cream2.jpg'),(85,'ນໍ້າຫມາກນາວ11234',18000.00,'image/water cup.jpg');
/*!40000 ALTER TABLE `product_tb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_tb`
--

DROP TABLE IF EXISTS `user_tb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_tb` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_email` (`user_email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_tb`
--

LOCK TABLES `user_tb` WRITE;
/*!40000 ALTER TABLE `user_tb` DISABLE KEYS */;
INSERT INTO `user_tb` VALUES (1,'kongmeng','kongmeng@gmial.com','male','1234'),(2,'kong','kong123@gmail.com','male','12345678'),(3,'meng','meng123@gmai.com','male','meng1234'),(4,'beekeu','beekue@gmail.com','male','bee1234'),(5,'yangtong','yangtong@gmail.com','female','yangtong123'),(6,'cheerher','cheerher826@gmail.com','male','cheer123'),(7,'jear','jearher826@gmail.com','male ','jear123'),(8,'kongmeng','kongmengthor@gmail.com','male','12345678'),(9,'meejvaj','meej@gmail.com','male','67512345');
/*!40000 ALTER TABLE `user_tb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'fruit_water'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-17 11:48:59
