-- MySQL dump 10.13  Distrib 8.0.18, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: containerlab
-- ------------------------------------------------------
-- Server version	8.4.2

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
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `item_id` bigint unsigned NOT NULL,
  `status` enum('active','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applications_user_id_item_id_unique` (`user_id`,`item_id`),
  KEY `applications_item_id_foreign` (`item_id`),
  CONSTRAINT `applications_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applications`
--

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
INSERT INTO `applications` VALUES (1,2,1,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(2,2,2,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(3,2,5,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(4,2,10,'cancelled','2026-11-29 08:07:17','2026-11-29 08:07:17'),(5,3,1,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(6,3,5,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(7,3,6,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(8,3,14,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(9,4,2,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(10,4,7,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(11,4,11,'cancelled','2026-11-29 08:07:17','2026-11-29 08:07:17'),(12,4,15,'active','2026-11-29 08:07:17','2026-11-29 08:07:17'),(13,5,1,'cancelled','2026-11-30 06:35:24','2026-11-30 06:35:38');
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Docker та контейнеризація','docker','2026-11-29 08:07:17','2026-11-29 08:07:17'),(2,'Kubernetes та оркестрація','kubernetes','2026-11-29 08:07:17','2026-11-29 08:07:17'),(3,'CI/CD та автоматизація','ci-cd','2026-11-29 08:07:17','2026-11-29 08:07:17'),(4,'Безпека та моніторинг','security-monitoring','2026-11-29 08:07:17','2026-11-29 08:07:17');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `speaker_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `speaker_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `capacity` int unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `items_category_id_foreign` (`category_id`),
  KEY `items_created_by_foreign` (`created_by`),
  CONSTRAINT `items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `items_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items`
--

LOCK TABLES `items` WRITE;
/*!40000 ALTER TABLE `items` DISABLE KEYS */;
INSERT INTO `items` VALUES (1,1,1,'Свиталина Фоксанець','foksanets.jpg','Docker з нуля: перші контейнери та Dockerfile','Практичний інтенсив зі створення власних образів, роботи з шарами, томами (volumes) та мережами Docker.','2026-12-02 10:00:00','2026-12-02 13:00:00',20,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(2,1,1,'Дальматовський Дмитро','dalmatovskyi.jpg','Docker Compose для багатосервісних додатків','Налаштування зв’язки PHP + Nginx + MySQL + Redis в одному файлі compose.yaml для локальної розробки.','2026-12-04 18:00:00','2026-12-04 21:00:00',15,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(3,1,1,'Мустенко Алберт','mustenko.jpg','Оптимізація Docker-образів та Multi-stage builds','Як зменшити розмір образів у 10 разів, прискорити збірку за допомогою BuildKit та уникнути зайвих залежностей.','2026-12-07 14:00:00','2026-12-07 17:00:00',12,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(4,1,1,'Тем’яненко Бодя','temianenko.jpg','Мережі в Docker: Bridge, Overlay та безпечна ізоляція','Розбір мережевих драйверів Docker, налаштування внутрішнього DNS та захищеної взаємодії між контейнерами.','2026-12-06 18:00:00','2026-12-06 20:30:00',18,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(5,2,1,'Дальматовський Дмитро','dalmatovskyi.jpg','Основи Kubernetes: Pods, Deployments, Services','Розгортання першого кластера в Minikube, написання YAML-маніфестів та налаштування балансування навантаження.','2026-12-09 10:00:00','2026-12-09 14:00:00',25,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(6,2,1,'Ланерина Оперрей','operrei.jpg','Helm Charts: пакетний менеджер для Kubernetes','Створення власних Helm-чартів, шаблонізація конфігурацій та керування релізами в різних середовищах.','2026-12-11 18:30:00','2026-12-11 21:00:00',18,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(7,2,1,'Мустенко Алберт','mustenko.jpg','Ingress Controller та маршрутизація трафіку в K8s','Налаштування NGINX Ingress, автоматичне отримання TLS-сертифікатів через cert-manager та балансування.','2026-12-14 11:00:00','2026-12-14 14:00:00',16,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(8,2,1,'Свиталина Фоксанець','foksanets.jpg','StatefulSets та збереження даних у Kubernetes','Робота з PersistentVolumes, StorageClasses та розгортання баз даних усередині кластера.','2026-12-17 15:00:00','2026-12-17 18:00:00',10,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(9,2,1,'Едґар Крупітсон','crupitsa.jpg','Автоскейлінг та відмовостійкість у Kubernetes (HPA / VPA)','Налаштування Horizontal Pod Autoscaler, Liveness/Readiness проб та стратегій оновлення без простою.','2026-12-12 17:00:00','2026-12-12 19:30:00',20,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(10,3,1,'Ланерина Оперрей','operrei.jpg','GitHub Actions + Docker: автоматичний деплой','Побудова CI/CD пайплайну: автоматичне тестування, збірка образу, публікація в GHCR та оновлення сервера.','2026-12-05 17:00:00','2026-12-05 20:00:00',20,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(11,3,1,'Свиталина Фоксанець','foksanets.jpg','GitOps на практиці з ArgoCD','Декларативна доставка застосунків у Kubernetes прямо з Git-репозиторію з автоматичною синхронізацією.','2026-12-13 18:00:00','2026-12-13 20:30:00',15,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(12,3,1,'Мустенко Алберт','mustenko.jpg','GitLab CI для контейнерних мікросервісів','Налаштування власних GitLab Runner, кешування шарів Docker та паралельний запуск тестів.','2026-12-19 10:00:00','2026-12-19 13:00:00',14,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(13,3,1,'Валіана Курайд','kuraid.jpg','Infrastructure as Code: Terraform + Docker','Автоматичне розгортання інфраструктури та контейнерних середовищ за допомогою декларативних модулів Terraform.','2026-12-10 18:00:00','2026-12-10 20:30:00',16,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(14,4,1,'Дальматовський Дмитро','dalmatovskyi.jpg','Моніторинг контейнерів: Prometheus та Grafana','Збір метрик через cAdvisor, налаштування дашбордів Grafana та сповіщень Alertmanager у Telegram.','2026-12-08 16:00:00','2026-12-08 19:00:00',20,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(15,4,1,'Ланерина Оперрей','operrei.jpg','Безпека Docker-контейнерів та сканування Trivy','Запуск контейнерів без root-прав, пошук вразливостей в образах та обмеження ресурсів ядра.','2026-12-15 17:00:00','2026-12-15 19:30:00',12,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(16,4,1,'Сорубнєв Алекс','sorubniev.jpg','Захист кластера Kubernetes: RBAC, Network Policies та Falco','Практичний воркшоп із розмежування прав доступу, фільтрації мережевого трафіку та виявлення вторгнень у реальному часі.','2026-12-16 18:00:00','2026-12-16 21:00:00',15,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(17,4,1,'Грачинець Ілан','hrachynets.jpg','OpenTelemetry та розподілений трейсинг мікросервісів','Відстеження запитів між десятками контейнерів за допомогою OpenTelemetry Collector та візуалізація у Jaeger.','2026-12-18 16:30:00','2026-12-18 19:00:00',18,NULL,'published','2026-11-29 08:07:17','2026-11-29 08:07:17'),(18,4,1,'Свиталина Фоксанець','foksanets.jpg','Централізоване логування з Grafana Loki','Збір та аналіз логів із десятків контейнерів за допомогою Promtail та Loki без навантаження на диск.','2026-12-21 14:00:00','2026-12-21 17:00:00',15,NULL,'draft','2026-11-29 08:07:17','2026-11-29 08:07:17'),(19,1,1,'Мустенко Алберт','mustenko.jpg','Podman як альтернатива Docker без демона','Порівняння архітектури Podman і Docker, запуск rootless-контейнерів та сумісність CLI.','2026-12-24 11:00:00','2026-12-24 13:30:00',15,NULL,'draft','2026-11-29 08:07:17','2026-11-29 08:07:17'),(20,2,1,'Дальматовський Дмитро','dalmatovskyi.jpg','Архівний інтенсив: міграція з Docker Swarm на K8s','Розбір реального кейсу перенесення продакшн-кластера без простою сервісів.','2026-11-19 10:00:00','2026-11-19 14:00:00',20,NULL,'archived','2026-11-29 08:07:17','2026-11-29 08:07:17');
/*!40000 ALTER TABLE `items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_28_071718_add_role_to_users_table',1),(5,'2026_11_28_071739_create_categories_table',1),(6,'2026_11_28_071913_create_items_table',1),(7,'2026_11_28_071936_create_applications_table',1),(8,'2026_11_28_075955_add_speaker_to_items_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('NgI8qZhR2ageEzeGZ0CKTm2nxelcASOY5PC8NhB4',5,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJyRmw3WTlMZzU2Q0c5b1RhYXdoME5vcE5RbFhqMlBJQTZzS1VpbEp4IiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2NvbnRhaW5lcmxhYi50ZXN0Iiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjUsInBhc3N3b3JkX2hhc2hfd2ViIjoiMTM4Zjk4YTQ1NjA3N2EwNWI1YjhjMTdmMDgwMGJlMjcxMjdlNGJkMjBmZTcxNTU5ZjQzOTM3YTU1OTQ3Zjg1MCJ9',1796027741);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Адміністратор ContainerLab','admin@containerlab.test',NULL,'$2y$12$qaSwKK0F3Q2MfQ5nXVXFHesJ4YXLuGbV31G7opXJkvIeRq.cPk0Nu','admin',NULL,'2026-11-29 08:07:16','2026-11-29 08:07:16'),(2,'Олександр Коваленко','user1@containerlab.test',NULL,'$2y$12$GS3VGp1RS9RUbro4wcbDSua8kEIiruYBoIcZ7l/Ifra1EAttDM88i','user',NULL,'2026-11-29 08:07:17','2026-11-29 08:07:17'),(3,'Марія Шевченко','user2@containerlab.test',NULL,'$2y$12$0exa51hCv2NjI3dpoPi6V.ZWOnj4HZuM3aYwqXEOtXCdz3J45yOCC','user',NULL,'2026-11-29 08:07:17','2026-11-29 08:07:17'),(4,'Дмитро Бондаренко','user3@containerlab.test',NULL,'$2y$12$iifdAtE2IPyLYtp0vrUKm.LF7Pw4MXdlYo.SN.fRhO/EOmNrIZXz.','user',NULL,'2026-11-29 08:07:17','2026-11-29 08:07:17'),(5,'Альц Пейдор','260308rm@gmail.com',NULL,'$2y$12$nSFRcD.i9mfT4F1hL92ElOA/euFTnAhupw8GNcyxTul9hYVPWxqMi','user',NULL,'2026-11-29 08:22:49','2026-11-29 08:22:49');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'containerlab'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30 10:48:05
