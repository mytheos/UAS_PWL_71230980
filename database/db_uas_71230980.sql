/*M!999999\- enable the sandbox mode */ 

SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT;
SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS;
SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION;
SET NAMES utf8mb4;
SET @OLD_TIME_ZONE=@@TIME_ZONE;
SET TIME_ZONE='+00:00';
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

CREATE DATABASE IF NOT EXISTS `db_uas_71230980` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `db_uas_71230980`;
DROP TABLE IF EXISTS `migrations`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
ALTER TABLE `migrations` DISABLE KEYS;
INSERT INTO `migrations` VALUES
(1,'2026_12_14_000001_create_users_table',1),
(2,'2026_12_14_000002_create_peralatan_table',1),
(3,'2026_12_14_000003_create_transaksi_peminjaman_table',1);
ALTER TABLE `migrations` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `peralatan`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `peralatan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_alat` varchar(32) NOT NULL,
  `nama_alat` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `stok` int(10) unsigned NOT NULL,
  `kondisi` enum('baik','rusak_ringan') NOT NULL DEFAULT 'baik',
  PRIMARY KEY (`id`),
  UNIQUE KEY `peralatan_kode_alat_unique` (`kode_alat`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `peralatan` WRITE;
ALTER TABLE `peralatan` DISABLE KEYS;
INSERT INTO `peralatan` VALUES
(1,'ALT-001','Proyektor Epson','Presentasi',5,'baik'),
(2,'ALT-002','Kamera DSLR Canon','Fotografi',3,'baik'),
(3,'ALT-003','Mikrofon Wireless','Audio',8,'baik'),
(4,'ALT-004','Multimeter Digital','Elektronika',6,'baik'),
(5,'ALT-005','Solder Listrik','Elektronika',4,'rusak_ringan');
ALTER TABLE `peralatan` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `transaksi_peminjaman`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `transaksi_peminjaman` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `peralatan_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam',
  PRIMARY KEY (`id`),
  KEY `transaksi_peminjaman_user_id_foreign` (`user_id`),
  KEY `transaksi_peminjaman_peralatan_id_foreign` (`peralatan_id`),
  CONSTRAINT `transaksi_peminjaman_peralatan_id_foreign` FOREIGN KEY (`peralatan_id`) REFERENCES `peralatan` (`id`),
  CONSTRAINT `transaksi_peminjaman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `transaksi_peminjaman` WRITE;
ALTER TABLE `transaksi_peminjaman` DISABLE KEYS;
INSERT INTO `transaksi_peminjaman` VALUES
(1,2,2,2,'2026-12-12',NULL,'dipinjam'),
(2,2,4,1,'2026-12-05','2026-12-09','dikembalikan'),
(3,3,1,1,'2026-12-13',NULL,'dipinjam'),
(4,3,3,2,'2026-12-01','2026-12-04','dikembalikan');
ALTER TABLE `transaksi_peminjaman` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `users`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('admin','anggota') NOT NULL DEFAULT 'anggota',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
ALTER TABLE `users` DISABLE KEYS;
INSERT INTO `users` VALUES
(1,'Admin Laboratorium','admin@lab.test','$2y$12$4NJtDR/PLoS8R1DQR2.U8.g0dEKGUgdJzv.qMr1p0TyOAnpIrYp4m','admin'),
(2,'Aurelio Theodhore Riyanto','theo@lab.test','$2y$12$m7F3eGtHWIGXFmKsOV/8/ep.HrsIFHc6KJYzCgHVZlLV2hnBD7Yi.','anggota'),
(3,'Budi Santoso','budi@lab.test','$2y$12$rOAhvmLj2/EbBXDyDhVJl.OImIFlVIHd/GxkVTCRrpFVymOoRh52.','anggota');
ALTER TABLE `users` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
SET TIME_ZONE=@OLD_TIME_ZONE;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT;
SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS;
SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

