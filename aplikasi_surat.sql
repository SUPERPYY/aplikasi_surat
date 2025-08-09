/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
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

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `penduduks`;
CREATE TABLE `penduduks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Pria','Wanita') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `agama` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_perkawinan` enum('Belum Kawin','Kawin','Cerai','Janda/Duda') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_tinggal` enum('Tetap','Sementara','Pindah') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tetap',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `penduduks_user_id_foreign` (`user_id`),
  CONSTRAINT `penduduks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `permintaan_surat`;
CREATE TABLE `permintaan_surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_surat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `status` enum('diajukan','disetujui','ditolak','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `permintaan_surat_user_id_foreign` (`user_id`),
  CONSTRAINT `permintaan_surat_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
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

DROP TABLE IF EXISTS `surat_ahli_waris`;
CREATE TABLE `surat_ahli_waris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_alm` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_alm` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin_alm` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir_alm` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir_alm` date NOT NULL,
  `agama_alm` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_alm` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_ahli_waris_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_ahli_waris_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_beda_nama`;
CREATE TABLE `surat_beda_nama` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `dokumen_1_nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dokumen_1_jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dokumen_2_nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dokumen_2_jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_beda_nama_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_beda_nama_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_belum_bekerja`;
CREATE TABLE `surat_belum_bekerja` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_belum_bekerja_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_belum_bekerja_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_belum_menikah`;
CREATE TABLE `surat_belum_menikah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_perkawinan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Menikah',
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_belum_menikah_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_belum_menikah_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_cerai`;
CREATE TABLE `surat_cerai` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_diceraikan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_cerai_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_cerai_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_domisili`;
CREATE TABLE `surat_domisili` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_perkawinan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_domisili_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_domisili_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_duda`;
CREATE TABLE `surat_duda` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_perkawinan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Duda',
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_duda_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_duda_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_hilang`;
CREATE TABLE `surat_hilang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_hilang` date NOT NULL,
  `jenis_hilang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_hilang_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_hilang_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_ikut_ortu`;
CREATE TABLE `surat_ikut_ortu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `no_kk` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_ortu` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_ortu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin_ortu` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir_ortu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir_ortu` date NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_ikut_ortu_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_ikut_ortu_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_izin_orang_tua`;
CREATE TABLE `surat_izin_orang_tua` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_izin_orang_tua_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_izin_orang_tua_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_izin_suami`;
CREATE TABLE `surat_izin_suami` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Perempuan',
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_izin_suami_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_izin_suami_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_janda`;
CREATE TABLE `surat_janda` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Perempuan',
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_perkawinan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Duda',
  `nama_suami` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_janda_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_janda_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_kelahiran`;
CREATE TABLE `surat_kelahiran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `no_kk` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nik_ayah` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_ayah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir_ayah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir_ayah` date NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_anak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir_anak` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir_anak` date NOT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_kelahiran_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_kelahiran_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_kematian`;
CREATE TABLE `surat_kematian` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_meninggal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_meninggal` date NOT NULL,
  `penyebab_kematian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_dikebumikan` date NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_kematian_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_kematian_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_penghasilan_ortu`;
CREATE TABLE `surat_penghasilan_ortu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nik_ortu` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_ortu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin_ortu` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir_ortu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir_ortu` date NOT NULL,
  `pekerjaan_ortu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penghasilan` decimal(15,2) NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_penghasilan_ortu_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_penghasilan_ortu_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_perwalian`;
CREATE TABLE `surat_perwalian` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_wali` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_wali` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin_wali` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir_wali` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir_wali` date NOT NULL,
  `pekerjaan_wali` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_wali` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_perwalian_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_perwalian_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_pindah`;
CREATE TABLE `surat_pindah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_perkawinan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kewarganegaraan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_asal` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_tujuan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pindah` date NOT NULL,
  `alasan_pindah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_pindah_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_pindah_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_pisah`;
CREATE TABLE `surat_pisah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pasangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pisah` date NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_pisah_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_pisah_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_rekomendasi`;
CREATE TABLE `surat_rekomendasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `bin_binti` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_alm` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_rekomendasi_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_rekomendasi_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_selesai`;
CREATE TABLE `surat_selesai` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_id` bigint unsigned NOT NULL,
  `tanda_tangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_surat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_surat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('diajukan','disetujui','ditolak','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_selesai_permintaan_id_foreign` (`permintaan_id`),
  CONSTRAINT `surat_selesai_permintaan_id_foreign` FOREIGN KEY (`permintaan_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_tanah`;
CREATE TABLE `surat_tanah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `luas_tanah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_tanah` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_penggunaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_tanah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_tanah_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_tanah_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_tidak_mampu`;
CREATE TABLE `surat_tidak_mampu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_tidak_mampu_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_tidak_mampu_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_usaha`;
CREATE TABLE `surat_usaha` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warga_negara` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_usaha_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_usaha_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `surat_yatim`;
CREATE TABLE `surat_yatim` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permintaan_surat_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nama_ayah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_ibu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_kk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pengantar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surat_yatim_permintaan_surat_id_foreign` (`permintaan_surat_id`),
  CONSTRAINT `surat_yatim_permintaan_surat_id_foreign` FOREIGN KEY (`permintaan_surat_id`) REFERENCES `permintaan_surat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('submitted','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `role_id` bigint unsigned NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;






INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(4, '2025_04_14_080238_create_penduduks_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(5, '2025_05_31_122739_add_user_id_column_in_penduduks_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(6, '2025_06_05_074703_create_permintaan_surat_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(7, '2025_06_17_035137_create_surat_domisili_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(8, '2025_06_18_030544_create_surat_selesai_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(9, '2025_06_18_083841_create_surat_tidak_mampu_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(10, '2025_06_20_021927_create_surat_usaha_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(11, '2025_06_20_062949_create_surat_belum_bekerja_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(12, '2025_06_21_143443_create_surat_belum_menikah_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(13, '2025_06_22_062312_create_surat_duda_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(14, '2025_06_22_071225_create_surat_izin_orang_tua_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(15, '2025_06_23_024337_create_surat_izin_suami_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(16, '2025_06_23_033234_create_surat_hilang_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(17, '2025_06_23_060945_create_surat_cerai_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(18, '2025_06_23_071846_create_surat_penghasilan_ortu_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(19, '2025_06_24_074153_create_surat_janda_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(20, '2025_06_24_112734_create_surat_pisah_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(21, '2025_06_26_122857_create_surat_yatim_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(22, '2025_06_28_044037_create_surat_ikut_ortu_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(23, '2025_06_29_025024_create_surat_kelahiran_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(24, '2025_06_29_045219_create_surat_kematian_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(25, '2025_06_29_074936_create_surat_perwalian_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(26, '2025_06_30_071057_create_surat_pindah_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(27, '2025_06_30_135147_create_surat_tanah_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(28, '2025_07_01_025206_create_surat_ahli_waris_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(29, '2025_07_01_054318_create_surat_beda_nama_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(30, '2025_07_02_032322_create_surat_rekomendasi_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(31, '2025_07_08_051940_create_notifications_table', 1);



INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '21212121212121', 'Alfi', 'Surat Keterangan Domisili', '2025-08-08', 'selesai', '2025-08-08 08:21:46', '2025-08-08 08:22:31');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(2, 2, '21212121212121', 'Rahman', 'Surat Keterangan Domisili', '2025-08-08', 'selesai', '2025-08-08 08:21:46', '2025-08-08 08:22:31');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(3, 2, '21212121212121', 'Akbar', 'Surat Keterangan Domisili', '2024-07-07', 'selesai', '2025-08-08 08:21:46', '2025-08-08 08:22:31');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(4, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Domisili', '2024-07-07', 'selesai', '2025-08-08 08:21:46', '2025-08-08 08:22:31');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(5, 2, '21212121212121', 'Miftah', 'Surat Keterangan Domisili', '2023-06-06', 'selesai', '2025-08-08 08:21:46', '2025-08-08 08:22:31');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(6, 2, '21212121212121', 'Jujun', 'Surat Keterangan Domisili', '2023-06-06', 'selesai', '2025-08-08 08:21:46', '2025-08-08 08:22:31');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(7, 2, '21212121212121', 'Alfi', 'Surat Keterangan Tidak Mampu', '2025-08-08', 'selesai', '2025-08-08 08:34:18', '2025-08-08 08:34:42');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(8, 2, '21212121212121', 'Rahman', 'Surat Keterangan Tidak Mampu', '2025-08-08', 'selesai', '2025-08-08 08:34:18', '2025-08-08 08:34:42');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(9, 2, '21212121212121', 'Akbar', 'Surat Keterangan Tidak Mampu', '2024-07-07', 'selesai', '2025-08-08 08:34:18', '2025-08-08 08:34:42');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(10, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Tidak Mampu', '2024-07-07', 'selesai', '2025-08-08 08:34:18', '2025-08-08 08:34:42');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(11, 2, '21212121212121', 'Miftah', 'Surat Keterangan Tidak Mampu', '2023-06-06', 'selesai', '2025-08-08 08:34:18', '2025-08-08 08:34:42');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(12, 2, '21212121212121', 'Jujun', 'Surat Keterangan Tidak Mampu', '2023-06-06', 'selesai', '2025-08-08 08:34:18', '2025-08-08 08:34:42');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(13, 2, '21212121212121', 'Alfi', 'Surat Keterangan Usaha', '2025-08-08', 'selesai', '2025-08-08 08:46:51', '2025-08-08 08:47:16');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(14, 2, '21212121212121', 'Rahman', 'Surat Keterangan Usaha', '2025-08-08', 'selesai', '2025-08-08 08:46:51', '2025-08-08 08:47:16');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(15, 2, '21212121212121', 'Akbar', 'Surat Keterangan Usaha', '2024-07-07', 'selesai', '2025-08-08 08:46:51', '2025-08-08 08:47:16');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(16, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Usaha', '2024-07-07', 'selesai', '2025-08-08 08:46:51', '2025-08-08 08:47:16');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(17, 2, '21212121212121', 'Miftah', 'Surat Keterangan Usaha', '2023-06-06', 'selesai', '2025-08-08 08:46:51', '2025-08-08 08:47:16');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(18, 2, '21212121212121', 'Jujun', 'Surat Keterangan Usaha', '2023-06-06', 'selesai', '2025-08-08 08:46:51', '2025-08-08 08:47:16');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(19, 2, '21212121212121', 'Alfi', 'Surat Keterangan Penghasilan Orang Tua', '2025-08-08', 'selesai', '2025-08-08 08:57:53', '2025-08-08 08:58:39');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(20, 2, '21212121212121', 'Rahman', 'Surat Keterangan Penghasilan Orang Tua', '2025-08-08', 'selesai', '2025-08-08 08:57:53', '2025-08-08 08:58:39');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(21, 2, '21212121212121', 'Akbar', 'Surat Keterangan Penghasilan Orang Tua', '2024-07-07', 'selesai', '2025-08-08 08:57:53', '2025-08-08 08:58:39');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(22, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Penghasilan Orang Tua', '2024-07-07', 'selesai', '2025-08-08 08:57:53', '2025-08-08 08:58:39');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(23, 2, '21212121212121', 'Miftah', 'Surat Keterangan Penghasilan Orang Tua', '2023-06-06', 'selesai', '2025-08-08 08:57:53', '2025-08-08 08:58:39');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(24, 2, '21212121212121', 'Jujun', 'Surat Keterangan Penghasilan Orang Tua', '2023-06-06', 'selesai', '2025-08-08 08:57:53', '2025-08-08 08:58:39');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(25, 2, '21212121212121', 'Alfi', 'Surat Keterangan Belum Bekerja', '2025-08-08', 'selesai', '2025-08-08 09:13:55', '2025-08-08 09:14:43');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(26, 2, '21212121212121', 'Rahman', 'Surat Keterangan Belum Bekerja', '2025-08-08', 'selesai', '2025-08-08 09:13:55', '2025-08-08 09:14:43');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(27, 2, '21212121212121', 'Akbar', 'Surat Keterangan Belum Bekerja', '2024-07-07', 'selesai', '2025-08-08 09:13:55', '2025-08-08 09:14:43');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(28, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Belum Bekerja', '2024-07-07', 'selesai', '2025-08-08 09:13:55', '2025-08-08 09:14:43');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(29, 2, '21212121212121', 'Miftah', 'Surat Keterangan Belum Bekerja', '2023-06-06', 'selesai', '2025-08-08 09:13:55', '2025-08-08 09:14:43');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(30, 2, '21212121212121', 'Jujun', 'Surat Keterangan Belum Bekerja', '2023-06-06', 'selesai', '2025-08-08 09:13:55', '2025-08-08 09:14:43');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(31, 2, '21212121212121', 'Alfi', 'Surat Keterangan Belum Menikah', '2025-08-08', 'selesai', '2025-08-08 09:31:19', '2025-08-08 09:31:40');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(32, 2, '21212121212121', 'Rahman', 'Surat Keterangan Belum Menikah', '2025-08-08', 'selesai', '2025-08-08 09:31:19', '2025-08-08 09:31:40');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(33, 2, '21212121212121', 'Akbar', 'Surat Keterangan Belum Menikah', '2024-07-07', 'selesai', '2025-08-08 09:31:19', '2025-08-08 09:31:40');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(34, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Belum Menikah', '2024-07-07', 'selesai', '2025-08-08 09:31:19', '2025-08-08 09:31:40');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(35, 2, '21212121212121', 'Miftah', 'Surat Keterangan Belum Menikah', '2023-06-06', 'selesai', '2025-08-08 09:31:19', '2025-08-08 09:31:40');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(36, 2, '21212121212121', 'Jujun', 'Surat Keterangan Belum Menikah', '2023-06-06', 'selesai', '2025-08-08 09:31:19', '2025-08-08 09:31:40');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(37, 2, '21212121212121', 'Alfi', 'Surat Keterangan Cerai', '2025-08-08', 'selesai', '2025-08-08 09:40:27', '2025-08-08 09:41:25');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(38, 2, '21212121212121', 'Rahman', 'Surat Keterangan Cerai', '2025-08-08', 'selesai', '2025-08-08 09:40:27', '2025-08-08 09:41:25');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(39, 2, '21212121212121', 'Akbar', 'Surat Keterangan Cerai', '2024-07-07', 'selesai', '2025-08-08 09:40:27', '2025-08-08 09:41:25');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(40, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Cerai', '2024-07-07', 'selesai', '2025-08-08 09:40:27', '2025-08-08 09:41:25');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(41, 2, '21212121212121', 'Miftah', 'Surat Keterangan Cerai', '2023-06-06', 'selesai', '2025-08-08 09:40:27', '2025-08-08 09:41:25');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(42, 2, '21212121212121', 'Jujun', 'Surat Keterangan Cerai', '2023-06-06', 'selesai', '2025-08-08 09:40:27', '2025-08-08 09:41:25');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(43, 2, '21212121212121', 'Siti', 'Surat Keterangan Janda', '2025-08-08', 'selesai', '2025-08-08 09:50:37', '2025-08-08 09:51:04');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(44, 2, '21212121212121', 'Santi', 'Surat Keterangan Janda', '2025-08-08', 'selesai', '2025-08-08 09:50:37', '2025-08-08 09:51:04');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(45, 2, '21212121212121', 'Vina', 'Surat Keterangan Janda', '2024-07-07', 'selesai', '2025-08-08 09:50:37', '2025-08-08 09:51:04');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(46, 2, '21212121212121', 'Vanessa', 'Surat Keterangan Janda', '2024-07-07', 'selesai', '2025-08-08 09:50:37', '2025-08-08 09:51:04');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(47, 2, '21212121212121', 'Angel', 'Surat Keterangan Janda', '2023-06-06', 'selesai', '2025-08-08 09:50:37', '2025-08-08 09:51:04');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(48, 2, '21212121212121', 'Mardha', 'Surat Keterangan Janda', '2023-06-06', 'selesai', '2025-08-08 09:50:37', '2025-08-08 09:51:04');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(49, 2, '21212121212121', 'Alfi', 'Surat Keterangan Duda', '2025-08-08', 'selesai', '2025-08-08 10:00:28', '2025-08-08 10:01:03');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(50, 2, '21212121212121', 'Rahman', 'Surat Keterangan Duda', '2025-08-08', 'selesai', '2025-08-08 10:00:28', '2025-08-08 10:01:03');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(51, 2, '21212121212121', 'Akbar', 'Surat Keterangan Duda', '2024-07-07', 'selesai', '2025-08-08 10:00:28', '2025-08-08 10:01:03');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(52, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Duda', '2024-07-07', 'selesai', '2025-08-08 10:00:28', '2025-08-08 10:01:03');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(53, 2, '21212121212121', 'Miftah', 'Surat Keterangan Duda', '2023-06-06', 'selesai', '2025-08-08 10:00:28', '2025-08-08 10:01:03');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(54, 2, '21212121212121', 'Jujun', 'Surat Keterangan Duda', '2023-06-06', 'selesai', '2025-08-08 10:00:28', '2025-08-08 10:01:03');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(55, 2, '21212121212121', 'Alfi', 'Surat Keterangan Pisah', '2025-08-08', 'selesai', '2025-08-08 10:11:46', '2025-08-08 10:12:19');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(56, 2, '21212121212121', 'Rahman', 'Surat Keterangan Pisah', '2025-08-08', 'selesai', '2025-08-08 10:11:46', '2025-08-08 10:12:19');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(57, 2, '21212121212121', 'Akbar', 'Surat Keterangan Pisah', '2024-07-07', 'selesai', '2025-08-08 10:11:46', '2025-08-08 10:12:19');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(58, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Pisah', '2024-07-07', 'selesai', '2025-08-08 10:11:46', '2025-08-08 10:12:19');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(59, 2, '21212121212121', 'Miftah', 'Surat Keterangan Pisah', '2023-06-06', 'selesai', '2025-08-08 10:11:46', '2025-08-08 10:12:19');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(60, 2, '21212121212121', 'Jujun', 'Surat Keterangan Pisah', '2023-06-06', 'selesai', '2025-08-08 10:11:46', '2025-08-08 10:12:19');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(61, 2, '21212121212121', 'Alfi', 'Surat Keterangan Yatim', '2025-08-08', 'selesai', '2025-08-08 10:39:31', '2025-08-08 10:42:51');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(62, 2, '21212121212121', 'Rahman', 'Surat Keterangan Yatim', '2025-08-08', 'selesai', '2025-08-08 10:39:31', '2025-08-08 10:42:51');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(63, 2, '21212121212121', 'Akbar', 'Surat Keterangan Yatim', '2025-08-08', 'selesai', '2025-08-08 10:39:31', '2025-08-08 10:42:51');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(64, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Yatim', '2025-08-08', 'selesai', '2025-08-08 10:39:31', '2025-08-08 10:42:51');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(65, 2, '21212121212121', 'Miftah', 'Surat Keterangan Yatim', '2025-08-08', 'selesai', '2025-08-08 10:39:31', '2025-08-08 10:42:51');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(66, 2, '21212121212121', 'Jujun', 'Surat Keterangan Yatim', '2025-08-08', 'selesai', '2025-08-08 10:39:31', '2025-08-08 10:42:51');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(67, 2, '21212121212121', 'Alfi', 'Surat Keterangan Ikut Orang Tua', '2025-08-08', 'selesai', '2025-08-08 10:51:36', '2025-08-08 10:52:02');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(68, 2, '21212121212121', 'Rahman', 'Surat Keterangan Ikut Orang Tua', '2025-08-08', 'selesai', '2025-08-08 10:51:36', '2025-08-08 10:52:02');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(69, 2, '21212121212121', 'Akbar', 'Surat Keterangan Ikut Orang Tua', '2024-07-07', 'selesai', '2025-08-08 10:51:36', '2025-08-08 10:52:02');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(70, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Ikut Orang Tua', '2024-07-07', 'selesai', '2025-08-08 10:51:36', '2025-08-08 10:52:02');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(71, 2, '21212121212121', 'Miftah', 'Surat Keterangan Ikut Orang Tua', '2023-06-06', 'selesai', '2025-08-08 10:51:36', '2025-08-08 10:52:02');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(72, 2, '21212121212121', 'Jujun', 'Surat Keterangan Ikut Orang Tua', '2023-06-06', 'selesai', '2025-08-08 10:51:36', '2025-08-08 10:52:02');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(73, 2, '21212121212121', 'Alfi', 'Surat Keterangan Izin Orang Tua', '2025-08-08', 'selesai', '2025-08-08 11:09:35', '2025-08-08 11:10:34');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(74, 2, '21212121212121', 'Rahman', 'Surat Keterangan Izin Orang Tua', '2025-08-08', 'selesai', '2025-08-08 11:09:35', '2025-08-08 11:10:34');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(75, 2, '21212121212121', 'Akbar', 'Surat Keterangan Izin Orang Tua', '2024-07-07', 'selesai', '2025-08-08 11:09:35', '2025-08-08 11:10:34');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(76, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Izin Orang Tua', '2024-07-07', 'selesai', '2025-08-08 11:09:35', '2025-08-08 11:10:34');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(77, 2, '21212121212121', 'Jujun', 'Surat Keterangan Izin Orang Tua', '2023-06-06', 'selesai', '2025-08-08 11:09:35', '2025-08-08 11:10:34');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(78, 2, '21212121212121', 'Miftah', 'Surat Keterangan Izin Orang Tua', '2023-06-06', 'selesai', '2025-08-08 11:09:35', '2025-08-08 11:10:34');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(79, 2, '21212121212121', 'Siti', 'Surat Keterangan Izin Suami', '2025-08-08', 'selesai', '2025-08-08 11:20:07', '2025-08-08 11:20:36');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(80, 2, '21212121212121', 'Mardha', 'Surat Keterangan Izin Suami', '2025-08-08', 'selesai', '2025-08-08 11:20:07', '2025-08-08 11:20:36');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(81, 2, '21212121212121', 'Elma', 'Surat Keterangan Izin Suami', '2024-07-07', 'selesai', '2025-08-08 11:20:07', '2025-08-08 11:20:36');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(82, 2, '21212121212121', 'Mutia', 'Surat Keterangan Izin Suami', '2024-07-07', 'selesai', '2025-08-08 11:20:07', '2025-08-08 11:20:36');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(83, 2, '21212121212121', 'Janah', 'Surat Keterangan Izin Suami', '2023-06-06', 'selesai', '2025-08-08 11:20:07', '2025-08-08 11:20:36');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(84, 2, '21212121212121', 'Zatil', 'Surat Keterangan Izin Suami', '2023-06-06', 'selesai', '2025-08-08 11:20:07', '2025-08-08 11:20:36');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(85, 2, '21212121212121', 'Alfi', 'Surat Keterangan Beda Nama', '2025-08-08', 'selesai', '2025-08-08 11:34:03', '2025-08-08 11:34:29');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(86, 2, '21212121212121', 'Rahman', 'Surat Keterangan Beda Nama', '2025-08-08', 'selesai', '2025-08-08 11:34:03', '2025-08-08 11:34:29');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(87, 2, '21212121212121', 'Ridwan', 'Surat Keterangan Beda Nama', '2024-07-07', 'selesai', '2025-08-08 11:34:03', '2025-08-08 11:34:29');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(88, 2, '21212121212121', 'Akbar', 'Surat Keterangan Beda Nama', '2024-07-07', 'selesai', '2025-08-08 11:34:03', '2025-08-08 11:34:29');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(89, 2, '21212121212121', 'Miftah', 'Surat Keterangan Beda Nama', '2023-06-06', 'selesai', '2025-08-08 11:34:03', '2025-08-08 11:34:29');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(90, 2, '21212121212121', 'Jujun', 'Surat Keterangan Beda Nama', '2023-06-06', 'selesai', '2025-08-08 11:34:03', '2025-08-08 11:34:29');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(91, 2, '21212121212121', 'Jessica', 'Surat Keterangan Kelahiran', '2025-08-08', 'selesai', '2025-08-08 11:48:21', '2025-08-08 12:00:32');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(92, 2, '21212121212121', 'Alex Bhizer', 'Surat Keterangan Pindah', '2025-08-08', 'selesai', '2025-08-08 11:49:48', '2025-08-08 12:00:54');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(93, 2, '21212121212121', 'Alex Bhizer', 'Surat Keterangan Tanah', '2025-08-08', 'selesai', '2025-08-08 11:51:06', '2025-08-08 12:01:33');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(94, 2, '21212121212121', 'Alex Bhizer', 'Surat Keterangan Ahli Waris', '2025-08-08', 'selesai', '2025-08-08 11:58:13', '2025-08-08 12:01:53');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(95, 2, '21212121212121', 'Alex Bhizer', 'Surat Keterangan Hilang', '2025-08-08', 'selesai', '2025-08-08 11:59:18', '2025-08-08 12:02:08');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(96, 2, '21212121212121', 'Alex Bhizer', 'Surat Keterangan Rekomendasi', '2025-08-08', 'selesai', '2025-08-08 12:00:01', '2025-08-08 12:02:26');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(97, 2, '21212121212121', 'Alex Bhizer', 'Surat Keterangan Kematian', '2025-08-08', 'selesai', '2025-08-08 12:05:12', '2025-08-08 12:06:31');
INSERT INTO `permintaan_surat` (`id`, `user_id`, `nik`, `nama`, `jenis_surat`, `tanggal_pengajuan`, `status`, `created_at`, `updated_at`) VALUES
(98, 2, '21212121212121', 'Alex Bhizer', 'Surat Keterangan Perwalian', '2025-08-08', 'selesai', '2025-08-08 12:08:52', '2025-08-08 12:09:11');
INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Perangkat Desa', '2025-08-08 08:20:19', '2025-08-08 08:20:19');
INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(2, 'Warga', '2025-08-08 08:20:19', '2025-08-08 08:20:19');
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0pQr1Ig448SUwi3B6daTNafejOcklppHTvlUgoii', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoid2hVYmRaSU9UaDJhaENob044UWtXZUxmajFlQzBHUmFLb1lFenJCbSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NzI6Imh0dHA6Ly9hcGxpa2FzaV9zdXJhdC50ZXN0L2xhcG9yYW4tc3VyYXQvcmVrb21lbmRhc2kvY2V0YWs/c2VhcmNoPSZ5ZWFyPSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1754655113);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('hlMAFcbbDRMUq3FzzUFScQVeHBO2VflTRAawc7ro', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOG5GVlJlWWU3eElTODZSU2IwTzRnODdONWJ2ZkhlYmFuMjVJZDBjcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NjE6Imh0dHA6Ly9hcGxpa2FzaV9zdXJhdC50ZXN0L3N1cmF0LXNlbGVzYWkvOTYvY2V0YWstcmVrb21lbmRhc2kiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1754657941);
INSERT INTO `surat_ahli_waris` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `nik_alm`, `nama_alm`, `jenis_kelamin_alm`, `tempat_lahir_alm`, `tanggal_lahir_alm`, `agama_alm`, `alamat_alm`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 94, '21212121212121', 'Alex Bhizer', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', '21212121212121', 'Steven Kurniawan', 'Laki-laki', 'Kandangan', '1981-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/xxwlpZrUIYkqf2BmMQhlGPUwmJueWqDjzudz5oKg.png', 'lampiran/kk/lxJMNhImRW4OP5LphxxYhr8Gn8T0nboII4jPbddm.png', 'lampiran/pengantar/3moEm5epu7gXKru9z90rtNhDkdBTNUBHG4ycH3QG.png', '2025-08-08 11:58:13', '2025-08-08 11:58:13');
INSERT INTO `surat_beda_nama` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `dokumen_1_nama`, `dokumen_1_jenis`, `dokumen_2_nama`, `dokumen_2_jenis`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 85, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajay', '1', 'KTP', '2', 'Kartu Keluarga', 'lampiran/ktp/Na0XEJWqzciwiNpJlqizHmASDIOe5qBAoV99UorT.png', 'lampiran/pengantar/r8rbtCdaRuuhwSy8uW0xbAHNFVjgGrF54Fmtsmlc.png', '2025-08-08 11:34:03', '2025-08-08 11:34:03');
INSERT INTO `surat_beda_nama` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `dokumen_1_nama`, `dokumen_1_jenis`, `dokumen_2_nama`, `dokumen_2_jenis`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 86, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajay', '1', 'KTP', '2', 'Kartu Keluarga', 'lampiran/ktp/Na0XEJWqzciwiNpJlqizHmASDIOe5qBAoV99UorT.png', 'lampiran/pengantar/r8rbtCdaRuuhwSy8uW0xbAHNFVjgGrF54Fmtsmlc.png', '2025-08-08 11:34:03', '2025-08-08 11:34:03');
INSERT INTO `surat_beda_nama` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `dokumen_1_nama`, `dokumen_1_jenis`, `dokumen_2_nama`, `dokumen_2_jenis`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 87, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajay', '1', 'KTP', '2', 'Kartu Keluarga', 'lampiran/ktp/Na0XEJWqzciwiNpJlqizHmASDIOe5qBAoV99UorT.png', 'lampiran/pengantar/r8rbtCdaRuuhwSy8uW0xbAHNFVjgGrF54Fmtsmlc.png', '2025-08-08 11:34:03', '2025-08-08 11:34:03');
INSERT INTO `surat_beda_nama` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `dokumen_1_nama`, `dokumen_1_jenis`, `dokumen_2_nama`, `dokumen_2_jenis`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 88, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajay', '1', 'KTP', '2', 'Kartu Keluarga', 'lampiran/ktp/Na0XEJWqzciwiNpJlqizHmASDIOe5qBAoV99UorT.png', 'lampiran/pengantar/r8rbtCdaRuuhwSy8uW0xbAHNFVjgGrF54Fmtsmlc.png', '2025-08-08 11:34:03', '2025-08-08 11:34:03');
INSERT INTO `surat_beda_nama` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `dokumen_1_nama`, `dokumen_1_jenis`, `dokumen_2_nama`, `dokumen_2_jenis`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 89, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajay', '1', 'KTP', '2', 'Kartu Keluarga', 'lampiran/ktp/Na0XEJWqzciwiNpJlqizHmASDIOe5qBAoV99UorT.png', 'lampiran/pengantar/r8rbtCdaRuuhwSy8uW0xbAHNFVjgGrF54Fmtsmlc.png', '2025-08-08 11:34:03', '2025-08-08 11:34:03');
INSERT INTO `surat_beda_nama` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `dokumen_1_nama`, `dokumen_1_jenis`, `dokumen_2_nama`, `dokumen_2_jenis`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 90, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajay', '1', 'KTP', '2', 'Kartu Keluarga', 'lampiran/ktp/Na0XEJWqzciwiNpJlqizHmASDIOe5qBAoV99UorT.png', 'lampiran/pengantar/r8rbtCdaRuuhwSy8uW0xbAHNFVjgGrF54Fmtsmlc.png', '2025-08-08 11:34:03', '2025-08-08 11:34:03');
INSERT INTO `surat_belum_bekerja` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 25, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/2tfRe8VaiXM2BqYt8kmOgNdN5hh66Cfge3uOpXHa.png', 'lampiran/pengantar/K0Sy8ylKkBWbjdMMxE6v2QKbTxWZnuudWHVFVlGz.png', '2025-08-08 09:13:55', '2025-08-08 09:13:55');
INSERT INTO `surat_belum_bekerja` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 26, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/2tfRe8VaiXM2BqYt8kmOgNdN5hh66Cfge3uOpXHa.png', 'lampiran/pengantar/K0Sy8ylKkBWbjdMMxE6v2QKbTxWZnuudWHVFVlGz.png', '2025-08-08 09:13:55', '2025-08-08 09:13:55');
INSERT INTO `surat_belum_bekerja` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 27, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/2tfRe8VaiXM2BqYt8kmOgNdN5hh66Cfge3uOpXHa.png', 'lampiran/pengantar/K0Sy8ylKkBWbjdMMxE6v2QKbTxWZnuudWHVFVlGz.png', '2025-08-08 09:13:55', '2025-08-08 09:13:55');
INSERT INTO `surat_belum_bekerja` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 28, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/2tfRe8VaiXM2BqYt8kmOgNdN5hh66Cfge3uOpXHa.png', 'lampiran/pengantar/K0Sy8ylKkBWbjdMMxE6v2QKbTxWZnuudWHVFVlGz.png', '2025-08-08 09:13:55', '2025-08-08 09:13:55');
INSERT INTO `surat_belum_bekerja` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 29, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/2tfRe8VaiXM2BqYt8kmOgNdN5hh66Cfge3uOpXHa.png', 'lampiran/pengantar/K0Sy8ylKkBWbjdMMxE6v2QKbTxWZnuudWHVFVlGz.png', '2025-08-08 09:13:55', '2025-08-08 09:13:55');
INSERT INTO `surat_belum_bekerja` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 30, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/2tfRe8VaiXM2BqYt8kmOgNdN5hh66Cfge3uOpXHa.png', 'lampiran/pengantar/K0Sy8ylKkBWbjdMMxE6v2QKbTxWZnuudWHVFVlGz.png', '2025-08-08 09:13:55', '2025-08-08 09:13:55');
INSERT INTO `surat_belum_menikah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 31, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Belum Menikah', 'Jl. Singajaya', 'lampiran/ktp/s1sWaDpEgPWEchzKUSh5Yc8J79jRC8W33qUMgyO8.png', 'lampiran/pengantar/ALww3KZS9eP6EDSZzYk0Mn9Twaix4pQw1tPJMv5O.png', '2025-08-08 09:31:19', '2025-08-08 09:31:19');
INSERT INTO `surat_belum_menikah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 32, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Belum Menikah', 'Jl. Singajaya', 'lampiran/ktp/s1sWaDpEgPWEchzKUSh5Yc8J79jRC8W33qUMgyO8.png', 'lampiran/pengantar/ALww3KZS9eP6EDSZzYk0Mn9Twaix4pQw1tPJMv5O.png', '2025-08-08 09:31:19', '2025-08-08 09:31:19');
INSERT INTO `surat_belum_menikah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 33, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Belum Menikah', 'Jl. Singajaya', 'lampiran/ktp/s1sWaDpEgPWEchzKUSh5Yc8J79jRC8W33qUMgyO8.png', 'lampiran/pengantar/ALww3KZS9eP6EDSZzYk0Mn9Twaix4pQw1tPJMv5O.png', '2025-08-08 09:31:19', '2025-08-08 09:31:19');
INSERT INTO `surat_belum_menikah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 34, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Belum Menikah', 'Jl. Singajaya', 'lampiran/ktp/s1sWaDpEgPWEchzKUSh5Yc8J79jRC8W33qUMgyO8.png', 'lampiran/pengantar/ALww3KZS9eP6EDSZzYk0Mn9Twaix4pQw1tPJMv5O.png', '2025-08-08 09:31:19', '2025-08-08 09:31:19');
INSERT INTO `surat_belum_menikah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 35, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Belum Menikah', 'Jl. Singajaya', 'lampiran/ktp/s1sWaDpEgPWEchzKUSh5Yc8J79jRC8W33qUMgyO8.png', 'lampiran/pengantar/ALww3KZS9eP6EDSZzYk0Mn9Twaix4pQw1tPJMv5O.png', '2025-08-08 09:31:19', '2025-08-08 09:31:19');
INSERT INTO `surat_belum_menikah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 36, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Belum Menikah', 'Jl. Singajaya', 'lampiran/ktp/s1sWaDpEgPWEchzKUSh5Yc8J79jRC8W33qUMgyO8.png', 'lampiran/pengantar/ALww3KZS9eP6EDSZzYk0Mn9Twaix4pQw1tPJMv5O.png', '2025-08-08 09:31:19', '2025-08-08 09:31:19');
INSERT INTO `surat_cerai` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `alamat`, `nama_diceraikan`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 37, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jl. Singajaya', 'Jessica', 'lampiran/ktp/bJY2TtZIYxk47yWMlUiotsGS79dghEMT1SKTNw4k.png', 'lampiran/pengantar/LUGVNSo5yjrtnIAwlntpwCLNl7Mt4yFZ6Xt5m0Fp.png', '2025-08-08 09:40:27', '2025-08-08 09:40:27');
INSERT INTO `surat_cerai` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `alamat`, `nama_diceraikan`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 38, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jl. Singajaya', 'Jessica', 'lampiran/ktp/bJY2TtZIYxk47yWMlUiotsGS79dghEMT1SKTNw4k.png', 'lampiran/pengantar/LUGVNSo5yjrtnIAwlntpwCLNl7Mt4yFZ6Xt5m0Fp.png', '2025-08-08 09:40:27', '2025-08-08 09:40:27');
INSERT INTO `surat_cerai` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `alamat`, `nama_diceraikan`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 39, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jl. Singajaya', 'Jessica', 'lampiran/ktp/bJY2TtZIYxk47yWMlUiotsGS79dghEMT1SKTNw4k.png', 'lampiran/pengantar/LUGVNSo5yjrtnIAwlntpwCLNl7Mt4yFZ6Xt5m0Fp.png', '2025-08-08 09:40:27', '2025-08-08 09:40:27');
INSERT INTO `surat_cerai` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `alamat`, `nama_diceraikan`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 40, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jl. Singajaya', 'Jessica', 'lampiran/ktp/bJY2TtZIYxk47yWMlUiotsGS79dghEMT1SKTNw4k.png', 'lampiran/pengantar/LUGVNSo5yjrtnIAwlntpwCLNl7Mt4yFZ6Xt5m0Fp.png', '2025-08-08 09:40:27', '2025-08-08 09:40:27');
INSERT INTO `surat_cerai` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `alamat`, `nama_diceraikan`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 41, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jl. Singajaya', 'Jessica', 'lampiran/ktp/bJY2TtZIYxk47yWMlUiotsGS79dghEMT1SKTNw4k.png', 'lampiran/pengantar/LUGVNSo5yjrtnIAwlntpwCLNl7Mt4yFZ6Xt5m0Fp.png', '2025-08-08 09:40:27', '2025-08-08 09:40:27');
INSERT INTO `surat_cerai` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `alamat`, `nama_diceraikan`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 42, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jl. Singajaya', 'Jessica', 'lampiran/ktp/bJY2TtZIYxk47yWMlUiotsGS79dghEMT1SKTNw4k.png', 'lampiran/pengantar/LUGVNSo5yjrtnIAwlntpwCLNl7Mt4yFZ6Xt5m0Fp.png', '2025-08-08 09:40:27', '2025-08-08 09:40:27');
INSERT INTO `surat_domisili` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 1, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Belum Kawin', 'Jl. Singajaya', 'lampiran/ktp/TqqXbeaLO6cvb9BEldSgd9DUlYLIMepyIT53X2td.png', 'lampiran/kk/3U2MPEKgA9SZsG6pKyZrvgIqFQBWgYAfXPQ0LuOc.png', 'lampiran/pengantar/vwcdR4a6J0ZehvKh0XO884UMBBEXr6rekRvjeKpQ.png', '2025-08-08 08:21:46', '2025-08-08 08:21:46');
INSERT INTO `surat_domisili` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 2, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Belum Kawin', 'Jl. Singajaya', 'lampiran/ktp/TqqXbeaLO6cvb9BEldSgd9DUlYLIMepyIT53X2td.png', 'lampiran/kk/3U2MPEKgA9SZsG6pKyZrvgIqFQBWgYAfXPQ0LuOc.png', 'lampiran/pengantar/vwcdR4a6J0ZehvKh0XO884UMBBEXr6rekRvjeKpQ.png', '2025-08-08 08:21:46', '2025-08-08 08:21:46');
INSERT INTO `surat_domisili` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 3, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Belum Kawin', 'Jl. Singajaya', 'lampiran/ktp/TqqXbeaLO6cvb9BEldSgd9DUlYLIMepyIT53X2td.png', 'lampiran/kk/3U2MPEKgA9SZsG6pKyZrvgIqFQBWgYAfXPQ0LuOc.png', 'lampiran/pengantar/vwcdR4a6J0ZehvKh0XO884UMBBEXr6rekRvjeKpQ.png', '2025-08-08 08:21:46', '2025-08-08 08:21:46');
INSERT INTO `surat_domisili` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 4, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Belum Kawin', 'Jl. Singajaya', 'lampiran/ktp/TqqXbeaLO6cvb9BEldSgd9DUlYLIMepyIT53X2td.png', 'lampiran/kk/3U2MPEKgA9SZsG6pKyZrvgIqFQBWgYAfXPQ0LuOc.png', 'lampiran/pengantar/vwcdR4a6J0ZehvKh0XO884UMBBEXr6rekRvjeKpQ.png', '2025-08-08 08:21:46', '2025-08-08 08:21:46');
INSERT INTO `surat_domisili` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 5, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Belum Kawin', 'Jl. Singajaya', 'lampiran/ktp/TqqXbeaLO6cvb9BEldSgd9DUlYLIMepyIT53X2td.png', 'lampiran/kk/3U2MPEKgA9SZsG6pKyZrvgIqFQBWgYAfXPQ0LuOc.png', 'lampiran/pengantar/vwcdR4a6J0ZehvKh0XO884UMBBEXr6rekRvjeKpQ.png', '2025-08-08 08:21:46', '2025-08-08 08:21:46');
INSERT INTO `surat_domisili` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 6, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Belum Kawin', 'Jl. Singajaya', 'lampiran/ktp/TqqXbeaLO6cvb9BEldSgd9DUlYLIMepyIT53X2td.png', 'lampiran/kk/3U2MPEKgA9SZsG6pKyZrvgIqFQBWgYAfXPQ0LuOc.png', 'lampiran/pengantar/vwcdR4a6J0ZehvKh0XO884UMBBEXr6rekRvjeKpQ.png', '2025-08-08 08:21:46', '2025-08-08 08:21:46');
INSERT INTO `surat_duda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 49, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Duda', 'Jl. Singajaya', 'lampiran/ktp/Gm4kK6KhGNroq2ZrrcHxXYoeJky73Y2J803pbIF8.png', 'lampiran/pengantar/UxkO0a4P3q3HWIXgjg7oUAOSMxsLObfC5JfInlFG.png', '2025-08-08 10:00:28', '2025-08-08 10:00:28');
INSERT INTO `surat_duda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 50, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Duda', 'Jl. Singajaya', 'lampiran/ktp/Gm4kK6KhGNroq2ZrrcHxXYoeJky73Y2J803pbIF8.png', 'lampiran/pengantar/UxkO0a4P3q3HWIXgjg7oUAOSMxsLObfC5JfInlFG.png', '2025-08-08 10:00:28', '2025-08-08 10:00:28');
INSERT INTO `surat_duda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 51, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Duda', 'Jl. Singajaya', 'lampiran/ktp/Gm4kK6KhGNroq2ZrrcHxXYoeJky73Y2J803pbIF8.png', 'lampiran/pengantar/UxkO0a4P3q3HWIXgjg7oUAOSMxsLObfC5JfInlFG.png', '2025-08-08 10:00:28', '2025-08-08 10:00:28');
INSERT INTO `surat_duda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 52, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Duda', 'Jl. Singajaya', 'lampiran/ktp/Gm4kK6KhGNroq2ZrrcHxXYoeJky73Y2J803pbIF8.png', 'lampiran/pengantar/UxkO0a4P3q3HWIXgjg7oUAOSMxsLObfC5JfInlFG.png', '2025-08-08 10:00:28', '2025-08-08 10:00:28');
INSERT INTO `surat_duda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 53, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Duda', 'Jl. Singajaya', 'lampiran/ktp/Gm4kK6KhGNroq2ZrrcHxXYoeJky73Y2J803pbIF8.png', 'lampiran/pengantar/UxkO0a4P3q3HWIXgjg7oUAOSMxsLObfC5JfInlFG.png', '2025-08-08 10:00:28', '2025-08-08 10:00:28');
INSERT INTO `surat_duda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `status_perkawinan`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 54, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Duda', 'Jl. Singajaya', 'lampiran/ktp/Gm4kK6KhGNroq2ZrrcHxXYoeJky73Y2J803pbIF8.png', 'lampiran/pengantar/UxkO0a4P3q3HWIXgjg7oUAOSMxsLObfC5JfInlFG.png', '2025-08-08 10:00:28', '2025-08-08 10:00:28');
INSERT INTO `surat_hilang` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `tanggal_hilang`, `jenis_hilang`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 95, '21212121212121', 'Alex Bhizer', 'Laki-laki', 'Kandangan', '2002-01-01', 'Islam', 'Mahasiswa', '2025-01-01', 'KTP', 'Jl. Singajaya', 'lampiran/ktp/ifvsyOKiFyjN9wZKg3mbF1Z5ijArWQ7DA9eDELcI.png', 'lampiran/pengantar/sIrSQgKZCgHXLnv4eUp3JccUEEDEoJAYUSPioUPB.png', '2025-08-08 11:59:18', '2025-08-08 11:59:18');
INSERT INTO `surat_ikut_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_kk`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 67, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', '23232323232323', '21212121212121', 'Steven', 'Laki-laki', 'Kandangan', '1981-01-01', 'Jl. Singajaya', 'lampiran/kk/tdrbRJxSXrzQ32KlHpn50WSLbB6lDbKRi3BLQpDe.png', 'lampiran/pengantar/iFcjuQV6RCxrxJIYS17vDX2QwumFabYdwFWjNKCq.png', '2025-08-08 10:51:36', '2025-08-08 10:51:36');
INSERT INTO `surat_ikut_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_kk`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 68, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', '23232323232323', '21212121212121', 'Steven', 'Laki-laki', 'Kandangan', '1981-01-01', 'Jl. Singajaya', 'lampiran/kk/tdrbRJxSXrzQ32KlHpn50WSLbB6lDbKRi3BLQpDe.png', 'lampiran/pengantar/iFcjuQV6RCxrxJIYS17vDX2QwumFabYdwFWjNKCq.png', '2025-08-08 10:51:36', '2025-08-08 10:51:36');
INSERT INTO `surat_ikut_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_kk`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 69, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', '23232323232323', '21212121212121', 'Steven', 'Laki-laki', 'Kandangan', '1981-01-01', 'Jl. Singajaya', 'lampiran/kk/tdrbRJxSXrzQ32KlHpn50WSLbB6lDbKRi3BLQpDe.png', 'lampiran/pengantar/iFcjuQV6RCxrxJIYS17vDX2QwumFabYdwFWjNKCq.png', '2025-08-08 10:51:36', '2025-08-08 10:51:36');
INSERT INTO `surat_ikut_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_kk`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 70, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', '23232323232323', '21212121212121', 'Steven', 'Laki-laki', 'Kandangan', '1981-01-01', 'Jl. Singajaya', 'lampiran/kk/tdrbRJxSXrzQ32KlHpn50WSLbB6lDbKRi3BLQpDe.png', 'lampiran/pengantar/iFcjuQV6RCxrxJIYS17vDX2QwumFabYdwFWjNKCq.png', '2025-08-08 10:51:36', '2025-08-08 10:51:36');
INSERT INTO `surat_ikut_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_kk`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 71, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', '23232323232323', '21212121212121', 'Steven', 'Laki-laki', 'Kandangan', '1981-01-01', 'Jl. Singajaya', 'lampiran/kk/tdrbRJxSXrzQ32KlHpn50WSLbB6lDbKRi3BLQpDe.png', 'lampiran/pengantar/iFcjuQV6RCxrxJIYS17vDX2QwumFabYdwFWjNKCq.png', '2025-08-08 10:51:36', '2025-08-08 10:51:36');
INSERT INTO `surat_ikut_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_kk`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 72, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', '23232323232323', '21212121212121', 'Steven', 'Laki-laki', 'Kandangan', '1981-01-01', 'Jl. Singajaya', 'lampiran/kk/tdrbRJxSXrzQ32KlHpn50WSLbB6lDbKRi3BLQpDe.png', 'lampiran/pengantar/iFcjuQV6RCxrxJIYS17vDX2QwumFabYdwFWjNKCq.png', '2025-08-08 10:51:36', '2025-08-08 10:51:36');
INSERT INTO `surat_izin_orang_tua` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 73, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/4i6jc1oOEFm6BEdXhlmPSqj2Y9nkKpnB4zDssCrH.png', 'lampiran/kk/8qEh4Fof6oAG4rxzuvdaZHgpqcjCC1ptx5UJBCQG.png', 'lampiran/pengantar/97aU0jt2KuJu6UOPV0j2eWHx12uQRMlBwWVCF93r.png', '2025-08-08 11:09:35', '2025-08-08 11:09:35');
INSERT INTO `surat_izin_orang_tua` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 74, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/4i6jc1oOEFm6BEdXhlmPSqj2Y9nkKpnB4zDssCrH.png', 'lampiran/kk/8qEh4Fof6oAG4rxzuvdaZHgpqcjCC1ptx5UJBCQG.png', 'lampiran/pengantar/97aU0jt2KuJu6UOPV0j2eWHx12uQRMlBwWVCF93r.png', '2025-08-08 11:09:35', '2025-08-08 11:09:35');
INSERT INTO `surat_izin_orang_tua` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 75, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/4i6jc1oOEFm6BEdXhlmPSqj2Y9nkKpnB4zDssCrH.png', 'lampiran/kk/8qEh4Fof6oAG4rxzuvdaZHgpqcjCC1ptx5UJBCQG.png', 'lampiran/pengantar/97aU0jt2KuJu6UOPV0j2eWHx12uQRMlBwWVCF93r.png', '2025-08-08 11:09:35', '2025-08-08 11:09:35');
INSERT INTO `surat_izin_orang_tua` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 76, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/4i6jc1oOEFm6BEdXhlmPSqj2Y9nkKpnB4zDssCrH.png', 'lampiran/kk/8qEh4Fof6oAG4rxzuvdaZHgpqcjCC1ptx5UJBCQG.png', 'lampiran/pengantar/97aU0jt2KuJu6UOPV0j2eWHx12uQRMlBwWVCF93r.png', '2025-08-08 11:09:35', '2025-08-08 11:09:35');
INSERT INTO `surat_izin_orang_tua` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 77, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/4i6jc1oOEFm6BEdXhlmPSqj2Y9nkKpnB4zDssCrH.png', 'lampiran/kk/8qEh4Fof6oAG4rxzuvdaZHgpqcjCC1ptx5UJBCQG.png', 'lampiran/pengantar/97aU0jt2KuJu6UOPV0j2eWHx12uQRMlBwWVCF93r.png', '2025-08-08 11:09:35', '2025-08-08 11:09:35');
INSERT INTO `surat_izin_orang_tua` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 78, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/4i6jc1oOEFm6BEdXhlmPSqj2Y9nkKpnB4zDssCrH.png', 'lampiran/kk/8qEh4Fof6oAG4rxzuvdaZHgpqcjCC1ptx5UJBCQG.png', 'lampiran/pengantar/97aU0jt2KuJu6UOPV0j2eWHx12uQRMlBwWVCF93r.png', '2025-08-08 11:09:35', '2025-08-08 11:09:35');
INSERT INTO `surat_izin_suami` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 79, '21212121212121', 'Siti', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/dagYO7FwkYJEmkDttZu7C2Qc1uQr3H641L8fuoAo.png', NULL, 'lampiran/pengantar/hk8FvIm2EkgsBdYBn4KaGMtwCTH7acZW49oukQgq.png', '2025-08-08 11:20:07', '2025-08-08 11:20:07');
INSERT INTO `surat_izin_suami` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 80, '21212121212121', 'Mardha', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/dagYO7FwkYJEmkDttZu7C2Qc1uQr3H641L8fuoAo.png', NULL, 'lampiran/pengantar/hk8FvIm2EkgsBdYBn4KaGMtwCTH7acZW49oukQgq.png', '2025-08-08 11:20:07', '2025-08-08 11:20:07');
INSERT INTO `surat_izin_suami` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 81, '21212121212121', 'Elma', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/dagYO7FwkYJEmkDttZu7C2Qc1uQr3H641L8fuoAo.png', NULL, 'lampiran/pengantar/hk8FvIm2EkgsBdYBn4KaGMtwCTH7acZW49oukQgq.png', '2025-08-08 11:20:07', '2025-08-08 11:20:07');
INSERT INTO `surat_izin_suami` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 82, '21212121212121', 'Mutia', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/dagYO7FwkYJEmkDttZu7C2Qc1uQr3H641L8fuoAo.png', NULL, 'lampiran/pengantar/hk8FvIm2EkgsBdYBn4KaGMtwCTH7acZW49oukQgq.png', '2025-08-08 11:20:07', '2025-08-08 11:20:07');
INSERT INTO `surat_izin_suami` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 83, '21212121212121', 'Janah', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/dagYO7FwkYJEmkDttZu7C2Qc1uQr3H641L8fuoAo.png', NULL, 'lampiran/pengantar/hk8FvIm2EkgsBdYBn4KaGMtwCTH7acZW49oukQgq.png', '2025-08-08 11:20:07', '2025-08-08 11:20:07');
INSERT INTO `surat_izin_suami` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 84, '21212121212121', 'Zatil', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'Jl. Singajaya', 'lampiran/ktp/dagYO7FwkYJEmkDttZu7C2Qc1uQr3H641L8fuoAo.png', NULL, 'lampiran/pengantar/hk8FvIm2EkgsBdYBn4KaGMtwCTH7acZW49oukQgq.png', '2025-08-08 11:20:07', '2025-08-08 11:20:07');
INSERT INTO `surat_janda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `status_perkawinan`, `nama_suami`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 43, '21212121212121', 'Siti', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'PNS', 'Janda', 'Abdul', 'Jl. Singajaya', 'lampiran/ktp/pUbmLdrBdL17JcWJIHFZrU54mMj8Zm3fECW9Hbk8.png', 'lampiran/pengantar/SnUilTQ2xQXBqW6rIDITXQLnx29KKr0u23LhqAlc.png', '2025-08-08 09:50:37', '2025-08-08 09:50:37');
INSERT INTO `surat_janda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `status_perkawinan`, `nama_suami`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 44, '21212121212121', 'Santi', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'PNS', 'Janda', 'Abdul', 'Jl. Singajaya', 'lampiran/ktp/pUbmLdrBdL17JcWJIHFZrU54mMj8Zm3fECW9Hbk8.png', 'lampiran/pengantar/SnUilTQ2xQXBqW6rIDITXQLnx29KKr0u23LhqAlc.png', '2025-08-08 09:50:37', '2025-08-08 09:50:37');
INSERT INTO `surat_janda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `status_perkawinan`, `nama_suami`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 45, '21212121212121', 'Vina', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'PNS', 'Janda', 'Abdul', 'Jl. Singajaya', 'lampiran/ktp/pUbmLdrBdL17JcWJIHFZrU54mMj8Zm3fECW9Hbk8.png', 'lampiran/pengantar/SnUilTQ2xQXBqW6rIDITXQLnx29KKr0u23LhqAlc.png', '2025-08-08 09:50:37', '2025-08-08 09:50:37');
INSERT INTO `surat_janda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `status_perkawinan`, `nama_suami`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 46, '21212121212121', 'Vanessa', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'PNS', 'Janda', 'Abdul', 'Jl. Singajaya', 'lampiran/ktp/pUbmLdrBdL17JcWJIHFZrU54mMj8Zm3fECW9Hbk8.png', 'lampiran/pengantar/SnUilTQ2xQXBqW6rIDITXQLnx29KKr0u23LhqAlc.png', '2025-08-08 09:50:37', '2025-08-08 09:50:37');
INSERT INTO `surat_janda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `status_perkawinan`, `nama_suami`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 47, '21212121212121', 'Angel', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'PNS', 'Janda', 'Abdul', 'Jl. Singajaya', 'lampiran/ktp/pUbmLdrBdL17JcWJIHFZrU54mMj8Zm3fECW9Hbk8.png', 'lampiran/pengantar/SnUilTQ2xQXBqW6rIDITXQLnx29KKr0u23LhqAlc.png', '2025-08-08 09:50:37', '2025-08-08 09:50:37');
INSERT INTO `surat_janda` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `status_perkawinan`, `nama_suami`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 48, '21212121212121', 'Mardha', 'Perempuan', 'Kandangan', '2001-01-01', 'Islam', 'PNS', 'Janda', 'Abdul', 'Jl. Singajaya', 'lampiran/ktp/pUbmLdrBdL17JcWJIHFZrU54mMj8Zm3fECW9Hbk8.png', 'lampiran/pengantar/SnUilTQ2xQXBqW6rIDITXQLnx29KKr0u23LhqAlc.png', '2025-08-08 09:50:37', '2025-08-08 09:50:37');
INSERT INTO `surat_kelahiran` (`id`, `permintaan_surat_id`, `no_kk`, `nik`, `nama`, `tempat_lahir`, `tanggal_lahir`, `nik_ayah`, `nama_ayah`, `tempat_lahir_ayah`, `tanggal_lahir_ayah`, `alamat`, `nama_anak`, `jenis_kelamin`, `tempat_lahir_anak`, `tanggal_lahir_anak`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 91, '23232323232323', '21212121212121', 'Jessica', 'Kandangan', '2001-01-01', '21212121212121', 'Steven Kurniawan', 'Kandangan', '2001-01-01', 'Jl. Singajaya', 'Alex Bhizer', 'Laki-laki', 'Kandangan', '2024-01-01', 'lampiran/kk/dBvZudTNoOEfzp5B7CeXHDcbaGN2O8QHa2g2vnjJ.png', 'lampiran/pengantar/PHCCKPADYk8rKhLforXGazR1L6k7hr11ppXs2j0Q.png', '2025-08-08 11:48:22', '2025-08-08 11:48:22');
INSERT INTO `surat_kematian` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `tempat_meninggal`, `tanggal_meninggal`, `penyebab_kematian`, `tanggal_dikebumikan`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 97, '21212121212121', 'Alex Bhizer', 'Laki-laki', 'Kandangan', '2002-01-01', 'Islam', 'Jl. Singajaya', 'Rumah', '2025-01-01', 'Sakit', '2025-01-01', 'lampiran/ktp/DKK2Sse6WRbALNRg4bB0whMxCbHrywlhbn8U6jdy.png', 'lampiran/pengantar/ZL1UDowlMdsjTvIqvHhi9JLtzSCBC2dBIAqBrYsy.png', '2025-08-08 12:05:12', '2025-08-08 12:05:12');
INSERT INTO `surat_penghasilan_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `pekerjaan_ortu`, `penghasilan`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 19, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', '21212121212121', 'Umar', 'Laki-laki', 'Kandangan', '1981-01-01', 'TNI', '35000000.00', 'Jl. Singajaya', 'lampiran/kk/lq6pEcwKdgoXfdmK2Ru0a8XCn8pzJZ0vVrmicE51.png', 'lampiran/pengantar/QyK6Dgfv1jFVH65OX1kfxwRdkHcOsaeyQrlOEOzf.png', '2025-08-08 08:57:54', '2025-08-08 08:57:54');
INSERT INTO `surat_penghasilan_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `pekerjaan_ortu`, `penghasilan`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 20, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', '21212121212121', 'Umar', 'Laki-laki', 'Kandangan', '1981-01-01', 'TNI', '35000000.00', 'Jl. Singajaya', 'lampiran/kk/lq6pEcwKdgoXfdmK2Ru0a8XCn8pzJZ0vVrmicE51.png', 'lampiran/pengantar/QyK6Dgfv1jFVH65OX1kfxwRdkHcOsaeyQrlOEOzf.png', '2025-08-08 08:57:54', '2025-08-08 08:57:54');
INSERT INTO `surat_penghasilan_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `pekerjaan_ortu`, `penghasilan`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 21, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', '21212121212121', 'Umar', 'Laki-laki', 'Kandangan', '1981-01-01', 'TNI', '35000000.00', 'Jl. Singajaya', 'lampiran/kk/lq6pEcwKdgoXfdmK2Ru0a8XCn8pzJZ0vVrmicE51.png', 'lampiran/pengantar/QyK6Dgfv1jFVH65OX1kfxwRdkHcOsaeyQrlOEOzf.png', '2025-08-08 08:57:54', '2025-08-08 08:57:54');
INSERT INTO `surat_penghasilan_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `pekerjaan_ortu`, `penghasilan`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 22, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', '21212121212121', 'Umar', 'Laki-laki', 'Kandangan', '1981-01-01', 'TNI', '35000000.00', 'Jl. Singajaya', 'lampiran/kk/lq6pEcwKdgoXfdmK2Ru0a8XCn8pzJZ0vVrmicE51.png', 'lampiran/pengantar/QyK6Dgfv1jFVH65OX1kfxwRdkHcOsaeyQrlOEOzf.png', '2025-08-08 08:57:54', '2025-08-08 08:57:54');
INSERT INTO `surat_penghasilan_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `pekerjaan_ortu`, `penghasilan`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 23, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', '21212121212121', 'Umar', 'Laki-laki', 'Kandangan', '1981-01-01', 'TNI', '35000000.00', 'Jl. Singajaya', 'lampiran/kk/lq6pEcwKdgoXfdmK2Ru0a8XCn8pzJZ0vVrmicE51.png', 'lampiran/pengantar/QyK6Dgfv1jFVH65OX1kfxwRdkHcOsaeyQrlOEOzf.png', '2025-08-08 08:57:54', '2025-08-08 08:57:54');
INSERT INTO `surat_penghasilan_ortu` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nik_ortu`, `nama_ortu`, `jenis_kelamin_ortu`, `tempat_lahir_ortu`, `tanggal_lahir_ortu`, `pekerjaan_ortu`, `penghasilan`, `alamat`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 24, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', '21212121212121', 'Umar', 'Laki-laki', 'Kandangan', '1981-01-01', 'TNI', '35000000.00', 'Jl. Singajaya', 'lampiran/kk/lq6pEcwKdgoXfdmK2Ru0a8XCn8pzJZ0vVrmicE51.png', 'lampiran/pengantar/QyK6Dgfv1jFVH65OX1kfxwRdkHcOsaeyQrlOEOzf.png', '2025-08-08 08:57:54', '2025-08-08 08:57:54');
INSERT INTO `surat_perwalian` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `nik_wali`, `nama_wali`, `jenis_kelamin_wali`, `tempat_lahir_wali`, `tanggal_lahir_wali`, `pekerjaan_wali`, `alamat_wali`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 98, '21212121212121', 'Alex Bhizer', 'Laki-laki', 'Kandangan', '2001-01-01', 'Jl. Singajaya', '21212121212121', 'Steven Kurniawan', 'Laki-laki', 'Kandangan', '1981-01-01', 'PNS', 'Jl. Singajaya', 'lampiran/ktp/naeVMvQSXHW4jIG6emOJIAt4e29oA2hlqXIkSUDt.png', 'lampiran/kk/vYPFMzzL5p1EdKFNzwcvOrSMXZQ5tKetWYhbloJ7.png', 'lampiran/pengantar/yxo8pDSE2kmh7RkAWxtGBcw5qPhFaMb4g2uQxirT.png', '2025-08-08 12:08:52', '2025-08-08 12:08:52');
INSERT INTO `surat_pindah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `status_perkawinan`, `kewarganegaraan`, `alamat_asal`, `alamat_tujuan`, `tanggal_pindah`, `alasan_pindah`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 92, '21212121212121', 'Alex Bhizer', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'Mahasiswa', 'Belum Kawin', 'Indonesia', 'Jl. Singajaya', 'Jl. Rawati', '2025-01-01', 'Rumah Baru', 'lampiran/ktp/B8QA673htIPJsWSggcQYiJxtb4bKKFDP3EK8HJ0f.png', 'lampiran/kk/GGxuJ11CCvn4vtidy3kfez00tYmPEAXe0i7ebLaZ.png', 'lampiran/pengantar/4fKZZuRfq3fasviG9gomrszDLXIh4a9WS93LpGS5.png', '2025-08-08 11:49:48', '2025-08-08 11:49:48');
INSERT INTO `surat_pisah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `nama_pasangan`, `tanggal_pisah`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 55, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jessica', '2025-08-01', 'Jl. Singajaya', 'lampiran/ktp/WLks2oZpQQsoiX4POldNVEuVYq5FIEWeGEOzQZU4.png', 'lampiran/pengantar/4JOcrFVklqDlrT9eqHtdJJBIDv3BcZtN7uONDg6J.png', '2025-08-08 10:11:46', '2025-08-08 10:11:46');
INSERT INTO `surat_pisah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `nama_pasangan`, `tanggal_pisah`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 56, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jessica', '2025-08-01', 'Jl. Singajaya', 'lampiran/ktp/WLks2oZpQQsoiX4POldNVEuVYq5FIEWeGEOzQZU4.png', 'lampiran/pengantar/4JOcrFVklqDlrT9eqHtdJJBIDv3BcZtN7uONDg6J.png', '2025-08-08 10:11:46', '2025-08-08 10:11:46');
INSERT INTO `surat_pisah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `nama_pasangan`, `tanggal_pisah`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 57, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jessica', '2025-08-01', 'Jl. Singajaya', 'lampiran/ktp/WLks2oZpQQsoiX4POldNVEuVYq5FIEWeGEOzQZU4.png', 'lampiran/pengantar/4JOcrFVklqDlrT9eqHtdJJBIDv3BcZtN7uONDg6J.png', '2025-08-08 10:11:46', '2025-08-08 10:11:46');
INSERT INTO `surat_pisah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `nama_pasangan`, `tanggal_pisah`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 58, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jessica', '2025-08-01', 'Jl. Singajaya', 'lampiran/ktp/WLks2oZpQQsoiX4POldNVEuVYq5FIEWeGEOzQZU4.png', 'lampiran/pengantar/4JOcrFVklqDlrT9eqHtdJJBIDv3BcZtN7uONDg6J.png', '2025-08-08 10:11:46', '2025-08-08 10:11:46');
INSERT INTO `surat_pisah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `nama_pasangan`, `tanggal_pisah`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 59, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jessica', '2025-08-01', 'Jl. Singajaya', 'lampiran/ktp/WLks2oZpQQsoiX4POldNVEuVYq5FIEWeGEOzQZU4.png', 'lampiran/pengantar/4JOcrFVklqDlrT9eqHtdJJBIDv3BcZtN7uONDg6J.png', '2025-08-08 10:11:46', '2025-08-08 10:11:46');
INSERT INTO `surat_pisah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `nama_pasangan`, `tanggal_pisah`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 60, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Islam', 'TNI', 'Jessica', '2025-08-01', 'Jl. Singajaya', 'lampiran/ktp/WLks2oZpQQsoiX4POldNVEuVYq5FIEWeGEOzQZU4.png', 'lampiran/pengantar/4JOcrFVklqDlrT9eqHtdJJBIDv3BcZtN7uONDg6J.png', '2025-08-08 10:11:46', '2025-08-08 10:11:46');
INSERT INTO `surat_rekomendasi` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `bin_binti`, `alamat`, `nama_alm`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 96, '21212121212121', 'Alex Bhizer', 'Laki-laki', 'Kandangan', '2002-01-01', 'Steven William', 'Jl. Singajay', 'Steven Kurniawan Bin William', 'lampiran/ktp/ABqoAMgVi9GnRMZLeoV8HrCO8HVLLPvJhMQZlbPO.png', 'lampiran/pengantar/uJmrzrQw9X0ugPRysUVwULZQ8nxOYgd8DCRQwwV0.png', '2025-08-08 12:00:01', '2025-08-08 12:00:01');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'MUHAMMAD SYA’RAWI', '01/SKD/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Domisili', '2025-08-08', 'selesai', '2025-08-08 08:22:31', '2025-08-08 08:22:31');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(2, 2, 'MUHAMMAD SYA’RAWI', '02/SKD/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Domisili', '2025-08-08', 'selesai', '2025-08-08 08:22:31', '2025-08-08 08:22:31');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(3, 3, 'MUHAMMAD SYA’RAWI', '03/SKD/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Domisili', '2024-07-07', 'selesai', '2025-08-08 08:22:31', '2025-08-08 08:22:31');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(4, 4, 'MUHAMMAD SYA’RAWI', '04/SKD/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Domisili', '2024-07-07', 'selesai', '2025-08-08 08:22:31', '2025-08-08 08:22:31');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(5, 5, 'MUHAMMAD SYA’RAWI', '05/SKD/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Domisili', '2023-06-06', 'selesai', '2025-08-08 08:22:31', '2025-08-08 08:22:31');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(6, 6, 'MUHAMMAD SYA’RAWI', '06/SKD/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Domisili', '2023-06-06', 'selesai', '2025-08-08 08:22:31', '2025-08-08 08:22:31');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(7, 7, 'MUHAMMAD SYA’RAWI', '01/SKTM/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Tidak Mampu', '2025-08-08', 'selesai', '2025-08-08 08:34:41', '2025-08-08 08:34:41');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(8, 8, 'MUHAMMAD SYA’RAWI', '02/SKTM/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Tidak Mampu', '2025-08-08', 'selesai', '2025-08-08 08:34:41', '2025-08-08 08:34:41');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(9, 9, 'MUHAMMAD SYA’RAWI', '03/SKTM/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Tidak Mampu', '2024-07-07', 'selesai', '2025-08-08 08:34:41', '2025-08-08 08:34:41');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(10, 10, 'MUHAMMAD SYA’RAWI', '04/SKTM/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Tidak Mampu', '2024-07-07', 'selesai', '2025-08-08 08:34:41', '2025-08-08 08:34:41');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(11, 11, 'MUHAMMAD SYA’RAWI', '05/SKTM/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Tidak Mampu', '2023-06-06', 'selesai', '2025-08-08 08:34:41', '2025-08-08 08:34:41');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(12, 12, 'MUHAMMAD SYA’RAWI', '06/SKTM/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Tidak Mampu', '2023-06-06', 'selesai', '2025-08-08 08:34:41', '2025-08-08 08:34:41');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(13, 13, 'MUHAMMAD SYA’RAWI', '01/SKU/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Usaha', '2025-08-08', 'selesai', '2025-08-08 08:47:16', '2025-08-08 08:47:16');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(14, 14, 'MUHAMMAD SYA’RAWI', '02/SKU/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Usaha', '2025-08-08', 'selesai', '2025-08-08 08:47:16', '2025-08-08 08:47:16');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(15, 15, 'MUHAMMAD SYA’RAWI', '03/SKU/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Usaha', '2024-07-07', 'selesai', '2025-08-08 08:47:16', '2025-08-08 08:47:16');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(16, 16, 'MUHAMMAD SYA’RAWI', '04/SKU/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Usaha', '2024-07-07', 'selesai', '2025-08-08 08:47:16', '2025-08-08 08:47:16');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(17, 17, 'MUHAMMAD SYA’RAWI', '05/SKU/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Usaha', '2023-06-06', 'selesai', '2025-08-08 08:47:16', '2025-08-08 08:47:16');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(18, 18, 'MUHAMMAD SYA’RAWI', '06/SKU/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Usaha', '2023-06-06', 'selesai', '2025-08-08 08:47:16', '2025-08-08 08:47:16');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(19, 19, 'MUHAMMAD SYA’RAWI', '01/SKPOT/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Penghasilan Orang Tua', '2025-08-08', 'selesai', '2025-08-08 08:58:39', '2025-08-08 08:58:39');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(20, 20, 'MUHAMMAD SYA’RAWI', '02/SKPOT/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Penghasilan Orang Tua', '2025-08-08', 'selesai', '2025-08-08 08:58:39', '2025-08-08 08:58:39');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(21, 21, 'MUHAMMAD SYA’RAWI', '03/SKPOT/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Penghasilan Orang Tua', '2024-07-07', 'selesai', '2025-08-08 08:58:39', '2025-08-08 08:58:39');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(22, 22, 'MUHAMMAD SYA’RAWI', '04/SKPOT/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Penghasilan Orang Tua', '2024-07-07', 'selesai', '2025-08-08 08:58:39', '2025-08-08 08:58:39');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(23, 23, 'MUHAMMAD SYA’RAWI', '05/SKPOT/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Penghasilan Orang Tua', '2023-06-06', 'selesai', '2025-08-08 08:58:39', '2025-08-08 08:58:39');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(24, 24, 'MUHAMMAD SYA’RAWI', '06/SKPOT/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Penghasilan Orang Tua', '2023-06-06', 'selesai', '2025-08-08 08:58:39', '2025-08-08 08:58:39');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(25, 25, 'MUHAMMAD SYA’RAWI', '01/SKBB/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Belum Bekerja', '2025-08-08', 'selesai', '2025-08-08 09:14:43', '2025-08-08 09:14:43');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(26, 26, 'MUHAMMAD SYA’RAWI', '02/SKBB/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Belum Bekerja', '2025-08-08', 'selesai', '2025-08-08 09:14:43', '2025-08-08 09:14:43');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(27, 27, 'MUHAMMAD SYA’RAWI', '03/SKBB/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Belum Bekerja', '2024-07-07', 'selesai', '2025-08-08 09:14:43', '2025-08-08 09:14:43');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(28, 28, 'MUHAMMAD SYA’RAWI', '04/SKBB/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Belum Bekerja', '2024-07-07', 'selesai', '2025-08-08 09:14:43', '2025-08-08 09:14:43');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(29, 29, 'MUHAMMAD SYA’RAWI', '05/SKBB/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Belum Bekerja', '2023-06-06', 'selesai', '2025-08-08 09:14:43', '2025-08-08 09:14:43');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(30, 30, 'MUHAMMAD SYA’RAWI', '06/SKBB/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Belum Bekerja', '2023-06-06', 'selesai', '2025-08-08 09:14:43', '2025-08-08 09:14:43');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(31, 31, 'MUHAMMAD SYA’RAWI', '01/SKBM/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Belum Menikah', '2025-08-08', 'selesai', '2025-08-08 09:31:40', '2025-08-08 09:31:40');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(32, 32, 'MUHAMMAD SYA’RAWI', '02/SKBM/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Belum Menikah', '2025-08-08', 'selesai', '2025-08-08 09:31:40', '2025-08-08 09:31:40');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(33, 33, 'MUHAMMAD SYA’RAWI', '03/SKBM/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Belum Menikah', '2024-07-07', 'selesai', '2025-08-08 09:31:40', '2025-08-08 09:31:40');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(34, 34, 'MUHAMMAD SYA’RAWI', '04/SKBM/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Belum Menikah', '2024-07-07', 'selesai', '2025-08-08 09:31:40', '2025-08-08 09:31:40');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(35, 35, 'MUHAMMAD SYA’RAWI', '05/SKBM/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Belum Menikah', '2023-06-06', 'selesai', '2025-08-08 09:31:40', '2025-08-08 09:31:40');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(36, 36, 'MUHAMMAD SYA’RAWI', '06/SKBM/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Belum Menikah', '2023-06-06', 'selesai', '2025-08-08 09:31:40', '2025-08-08 09:31:40');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(37, 37, 'MUHAMMAD SYA’RAWI', '01/SK/SKC/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Cerai', '2025-08-08', 'selesai', '2025-08-08 09:41:25', '2025-08-08 09:41:25');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(38, 38, 'MUHAMMAD SYA’RAWI', '02/SK/SKC/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Cerai', '2025-08-08', 'selesai', '2025-08-08 09:41:25', '2025-08-08 09:41:25');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(39, 39, 'MUHAMMAD SYA’RAWI', '03/SK/SKC/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Cerai', '2024-07-07', 'selesai', '2025-08-08 09:41:25', '2025-08-08 09:41:25');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(40, 40, 'MUHAMMAD SYA’RAWI', '04/SK/SKC/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Cerai', '2024-07-07', 'selesai', '2025-08-08 09:41:25', '2025-08-08 09:41:25');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(41, 41, 'MUHAMMAD SYA’RAWI', '05/SK/SKC/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Cerai', '2023-06-06', 'selesai', '2025-08-08 09:41:25', '2025-08-08 09:41:25');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(42, 42, 'MUHAMMAD SYA’RAWI', '06/SK/SKC/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Cerai', '2023-06-06', 'selesai', '2025-08-08 09:41:25', '2025-08-08 09:41:25');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(43, 43, 'MUHAMMAD SYA’RAWI', '01/SKJ/KPD/PB/2025', '21212121212121', 'Siti', 'Surat Keterangan Janda', '2025-08-08', 'selesai', '2025-08-08 09:51:04', '2025-08-08 09:51:04');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(44, 44, 'MUHAMMAD SYA’RAWI', '02/SKJ/KPD/PB/2025', '21212121212121', 'Santi', 'Surat Keterangan Janda', '2025-08-08', 'selesai', '2025-08-08 09:51:04', '2025-08-08 09:51:04');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(45, 45, 'MUHAMMAD SYA’RAWI', '03/SKJ/KPD/PB/2025', '21212121212121', 'Vina', 'Surat Keterangan Janda', '2024-07-07', 'selesai', '2025-08-08 09:51:04', '2025-08-08 09:51:04');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(46, 46, 'MUHAMMAD SYA’RAWI', '04/SKJ/KPD/PB/2025', '21212121212121', 'Vanessa', 'Surat Keterangan Janda', '2024-07-07', 'selesai', '2025-08-08 09:51:04', '2025-08-08 09:51:04');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(47, 47, 'MUHAMMAD SYA’RAWI', '05/SKJ/KPD/PB/2025', '21212121212121', 'Angel', 'Surat Keterangan Janda', '2024-06-06', 'selesai', '2025-08-08 09:51:04', '2025-08-08 09:51:04');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(48, 48, 'MUHAMMAD SYA’RAWI', '06/SKJ/KPD/PB/2025', '21212121212121', 'Mardha', 'Surat Keterangan Janda', '2024-06-06', 'selesai', '2025-08-08 09:51:04', '2025-08-08 09:51:04');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(49, 49, 'MUHAMMAD SYA’RAWI', '01/SKD/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Duda', '2025-08-08', 'selesai', '2025-08-08 10:01:03', '2025-08-08 10:01:03');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(50, 50, 'MUHAMMAD SYA’RAWI', '02/SKD/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Duda', '2025-08-08', 'selesai', '2025-08-08 10:01:03', '2025-08-08 10:01:03');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(51, 51, 'MUHAMMAD SYA’RAWI', '03/SKD/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Duda', '2024-07-07', 'selesai', '2025-08-08 10:01:03', '2025-08-08 10:01:03');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(52, 52, 'MUHAMMAD SYA’RAWI', '04/SKD/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Duda', '2024-07-07', 'selesai', '2025-08-08 10:01:03', '2025-08-08 10:01:03');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(53, 53, 'MUHAMMAD SYA’RAWI', '05/SKD/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Duda', '2023-06-06', 'selesai', '2025-08-08 10:01:03', '2025-08-08 10:01:03');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(54, 54, 'MUHAMMAD SYA’RAWI', '06/SKD/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Duda', '2023-06-06', 'selesai', '2025-08-08 10:01:03', '2025-08-08 10:01:03');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(55, 55, 'MUHAMMAD SYA’RAWI', '01/SKP/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Pisah', '2025-08-08', 'selesai', '2025-08-08 10:12:19', '2025-08-08 10:12:19');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(56, 56, 'MUHAMMAD SYA’RAWI', '02/SKP/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Pisah', '2025-08-08', 'selesai', '2025-08-08 10:12:19', '2025-08-08 10:12:19');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(57, 57, 'MUHAMMAD SYA’RAWI', '03/SKP/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Pisah', '2024-07-07', 'selesai', '2025-08-08 10:12:19', '2025-08-08 10:12:19');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(58, 58, 'MUHAMMAD SYA’RAWI', '04/SKP/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Pisah', '2024-07-07', 'selesai', '2025-08-08 10:12:19', '2025-08-08 10:12:19');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(59, 59, 'MUHAMMAD SYA’RAWI', '05/SKP/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Pisah', '2023-06-06', 'selesai', '2025-08-08 10:12:19', '2025-08-08 10:12:19');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(60, 60, 'MUHAMMAD SYA’RAWI', '06/SKP/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Pisah', '2023-06-06', 'selesai', '2025-08-08 10:12:19', '2025-08-08 10:12:19');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(61, 61, 'MUHAMMAD SYA’RAWI', '01/SKY/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Yatim', '2025-08-08', 'selesai', '2025-08-08 10:42:51', '2025-08-08 10:42:51');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(62, 62, 'MUHAMMAD SYA’RAWI', '02/SKY/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Yatim', '2025-08-08', 'selesai', '2025-08-08 10:42:51', '2025-08-08 10:42:51');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(63, 63, 'MUHAMMAD SYA’RAWI', '03/SKY/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Yatim', '2024-07-07', 'selesai', '2025-08-08 10:42:51', '2025-08-08 10:42:51');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(64, 64, 'MUHAMMAD SYA’RAWI', '04/SKY/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Yatim', '2024-07-07', 'selesai', '2025-08-08 10:42:51', '2025-08-08 10:42:51');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(65, 65, 'MUHAMMAD SYA’RAWI', '05/SKY/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Yatim', '2023-06-06', 'selesai', '2025-08-08 10:42:51', '2025-08-08 10:42:51');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(66, 66, 'MUHAMMAD SYA’RAWI', '06/SKY/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Yatim', '2023-06-06', 'selesai', '2025-08-08 10:42:51', '2025-08-08 10:42:51');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(67, 67, 'MUHAMMAD SYA’RAWI', '01/SKTM/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Ikut Orang Tua', '2025-08-08', 'selesai', '2025-08-08 10:52:02', '2025-08-08 10:52:02');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(68, 68, 'MUHAMMAD SYA’RAWI', '02/SKTM/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Ikut Orang Tua', '2025-08-08', 'selesai', '2025-08-08 10:52:02', '2025-08-08 10:52:02');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(69, 69, 'MUHAMMAD SYA’RAWI', '03/SKTM/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Ikut Orang Tua', '2024-07-07', 'selesai', '2025-08-08 10:52:02', '2025-08-08 10:52:02');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(70, 70, 'MUHAMMAD SYA’RAWI', '04/SKTM/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Ikut Orang Tua', '2024-07-07', 'selesai', '2025-08-08 10:52:02', '2025-08-08 10:52:02');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(71, 71, 'MUHAMMAD SYA’RAWI', '05/SKTM/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Ikut Orang Tua', '2023-06-06', 'selesai', '2025-08-08 10:52:02', '2025-08-08 10:52:02');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(72, 72, 'MUHAMMAD SYA’RAWI', '06/SKTM/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Ikut Orang Tua', '2023-06-06', 'selesai', '2025-08-08 10:52:02', '2025-08-08 10:52:02');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(73, 73, 'MUHAMMAD SYA’RAWI', '01/SKIOT/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Izin Orang Tua', '2025-08-08', 'selesai', '2025-08-08 11:10:34', '2025-08-08 11:10:34');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(74, 74, 'MUHAMMAD SYA’RAWI', '02/SKIOT/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Izin Orang Tua', '2025-08-08', 'selesai', '2025-08-08 11:10:34', '2025-08-08 11:10:34');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(75, 75, 'MUHAMMAD SYA’RAWI', '03/SKIOT/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Izin Orang Tua', '2024-07-07', 'selesai', '2025-08-08 11:10:34', '2025-08-08 11:10:34');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(76, 76, 'MUHAMMAD SYA’RAWI', '04/SKIOT/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Izin Orang Tua', '2024-07-07', 'selesai', '2025-08-08 11:10:34', '2025-08-08 11:10:34');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(77, 77, 'MUHAMMAD SYA’RAWI', '05/SKIOT/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Izin Orang Tua', '2023-06-06', 'selesai', '2025-08-08 11:10:34', '2025-08-08 11:10:34');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(78, 78, 'MUHAMMAD SYA’RAWI', '06/SKIOT/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Izin Orang Tua', '2023-06-06', 'selesai', '2025-08-08 11:10:34', '2025-08-08 11:10:34');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(79, 79, 'MUHAMMAD SYA’RAWI', '01/SKIS/KPD/PB/2025', '21212121212121', 'Siti', 'Surat Keterangan Izin Suami', '2025-08-08', 'selesai', '2025-08-08 11:20:36', '2025-08-08 11:20:36');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(80, 80, 'MUHAMMAD SYA’RAWI', '02/SKIS/KPD/PB/2025', '21212121212121', 'Mardha', 'Surat Keterangan Izin Suami', '2025-08-08', 'selesai', '2025-08-08 11:20:36', '2025-08-08 11:20:36');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(81, 81, 'MUHAMMAD SYA’RAWI', '03/SKIS/KPD/PB/2025', '21212121212121', 'Elma', 'Surat Keterangan Izin Suami', '2024-07-07', 'selesai', '2025-08-08 11:20:36', '2025-08-08 11:20:36');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(82, 82, 'MUHAMMAD SYA’RAWI', '04/SKIS/KPD/PB/2025', '21212121212121', 'Mutia', 'Surat Keterangan Izin Suami', '2024-07-07', 'selesai', '2025-08-08 11:20:36', '2025-08-08 11:20:36');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(83, 83, 'MUHAMMAD SYA’RAWI', '05/SKIS/KPD/PB/2025', '21212121212121', 'Janah', 'Surat Keterangan Izin Suami', '2023-06-06', 'selesai', '2025-08-08 11:20:36', '2025-08-08 11:20:36');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(84, 84, 'MUHAMMAD SYA’RAWI', '06/SKIS/KPD/PB/2025', '21212121212121', 'Zatil', 'Surat Keterangan Izin Suami', '2023-06-06', 'selesai', '2025-08-08 11:20:36', '2025-08-08 11:20:36');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(85, 85, 'MUHAMMAD SYA’RAWI', '01/SKBN/KPD/PB/2025', '21212121212121', 'Alfi', 'Surat Keterangan Beda Nama', '2025-08-08', 'selesai', '2025-08-08 11:34:29', '2025-08-08 11:34:29');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(86, 86, 'MUHAMMAD SYA’RAWI', '02/SKBN/KPD/PB/2025', '21212121212121', 'Rahman', 'Surat Keterangan Beda Nama', '2025-08-08', 'selesai', '2025-08-08 11:34:29', '2025-08-08 11:34:29');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(87, 87, 'MUHAMMAD SYA’RAWI', '03/SKBN/KPD/PB/2025', '21212121212121', 'Ridwan', 'Surat Keterangan Beda Nama', '2024-07-07', 'selesai', '2025-08-08 11:34:29', '2025-08-08 11:34:29');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(88, 88, 'MUHAMMAD SYA’RAWI', '04/SKBN/KPD/PB/2025', '21212121212121', 'Akbar', 'Surat Keterangan Beda Nama', '2024-07-07', 'selesai', '2025-08-08 11:34:29', '2025-08-08 11:34:29');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(89, 89, 'MUHAMMAD SYA’RAWI', '05/SKBN/KPD/PB/2025', '21212121212121', 'Miftah', 'Surat Keterangan Beda Nama', '2024-06-06', 'selesai', '2025-08-08 11:34:29', '2025-08-08 11:34:29');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(90, 90, 'MUHAMMAD SYA’RAWI', '06/SKBN/KPD/PB/2025', '21212121212121', 'Jujun', 'Surat Keterangan Beda Nama', '2024-06-06', 'selesai', '2025-08-08 11:34:29', '2025-08-08 11:34:29');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(91, 91, 'MUHAMMAD SYA’RAWI', '01/SKK/KPD/PB/2025', '21212121212121', 'Jessica', 'Surat Keterangan Kelahiran', '2025-08-08', 'selesai', '2025-08-08 12:00:32', '2025-08-08 12:00:32');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(92, 92, 'MUHAMMAD SYA’RAWI', '01/SKP/KPD/PB/2025', '21212121212121', 'Alex Bhizer', 'Surat Keterangan Pindah', '2025-08-08', 'selesai', '2025-08-08 12:00:54', '2025-08-08 12:00:54');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(93, 93, 'MUHAMMAD SYA’RAWI', '01/SKT/KPD/PB/2025', '21212121212121', 'Alex Bhizer', 'Surat Keterangan Tanah', '2025-08-08', 'selesai', '2025-08-08 12:01:33', '2025-08-08 12:01:33');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(94, 94, 'MUHAMMAD SYA’RAWI', '01/SKAW/KPD/PB/2025', '21212121212121', 'Alex Bhizer', 'Surat Keterangan Ahli Waris', '2025-08-08', 'selesai', '2025-08-08 12:01:53', '2025-08-08 12:01:53');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(95, 95, 'MUHAMMAD SYA’RAWI', '01/SK/KPD/PB/2025', '21212121212121', 'Alex Bhizer', 'Surat Keterangan Hilang', '2025-08-08', 'selesai', '2025-08-08 12:02:08', '2025-08-08 12:02:08');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(96, 96, 'MUHAMMAD SYA’RAWI', '01/SKR/KPD/PB/2025', '21212121212121', 'Alex Bhizer', 'Surat Keterangan Rekomendasi', '2025-08-08', 'selesai', '2025-08-08 12:02:26', '2025-08-08 12:02:26');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(97, 97, 'MUHAMMAD SYA’RAWI', '01/SKM/KPD/PB/2025', '21212121212121', 'Alex Bhizer', 'Surat Keterangan Kematian', '2025-08-08', 'selesai', '2025-08-08 12:06:31', '2025-08-08 12:06:31');
INSERT INTO `surat_selesai` (`id`, `permintaan_id`, `tanda_tangan`, `no_surat`, `nik`, `nama`, `jenis_surat`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(98, 98, 'MUHAMMAD SYA’RAWI', '01/SKP/KPD/PB/2025', '21212121212121', 'Alex Bhizer', 'Surat Keterangan Perwalian', '2025-08-08', 'selesai', '2025-08-08 12:09:11', '2025-08-08 12:09:11');
INSERT INTO `surat_tanah` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `alamat`, `luas_tanah`, `alamat_tanah`, `jenis_penggunaan`, `lampiran_ktp`, `lampiran_tanah`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 93, '21212121212121', 'Alex Bhizer', 'Laki-laki', 'Kandangan', '2001-01-01', 'TNI', 'Jl. Singajaya', '2 Hektar', 'Jl. Rawati', 'Perumahan', 'lampiran/ktp/921wf7Nvw1kJ5NqkSsqwxysbT3RMcOd8HurMOjln.png', 'C:\\Users\\ASUS\\AppData\\Local\\Temp\\phpBFC4.tmp', 'lampiran/pengantar/DStyWdjRFLtWpWTyDb2Z2GGekUom2Pl2G9MJTnWc.png', '2025-08-08 11:51:06', '2025-08-08 11:51:06');
INSERT INTO `surat_tidak_mampu` (`id`, `permintaan_surat_id`, `nama`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 7, 'Alfi', '21212121212121', 'Laki-laki', 'Kandangan', '2001-01-01', 'Jl. Singajaya', 'lampiran/ktp/2GMH4DX8yCnwAAsNr8uUdvOY2sz2V9qqqnpLcoHt.png', 'lampiran/kk/sL69ONb6dfuzkpbjutivruMmC1BaJ7GOZvfdo9a6.png', 'lampiran/pengantar/8ojNg8ZoD2Tn3DIuecJJYgkLtSHzjw3nUi7wjI8H.png', '2025-08-08 08:34:18', '2025-08-08 08:34:18');
INSERT INTO `surat_tidak_mampu` (`id`, `permintaan_surat_id`, `nama`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 8, 'Rahman', '21212121212121', 'Laki-laki', 'Kandangan', '2001-01-01', 'Jl. Singajaya', 'lampiran/ktp/2GMH4DX8yCnwAAsNr8uUdvOY2sz2V9qqqnpLcoHt.png', 'lampiran/kk/sL69ONb6dfuzkpbjutivruMmC1BaJ7GOZvfdo9a6.png', 'lampiran/pengantar/8ojNg8ZoD2Tn3DIuecJJYgkLtSHzjw3nUi7wjI8H.png', '2025-08-08 08:34:18', '2025-08-08 08:34:18');
INSERT INTO `surat_tidak_mampu` (`id`, `permintaan_surat_id`, `nama`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 9, 'Akbar', '21212121212121', 'Laki-laki', 'Kandangan', '2001-01-01', 'Jl. Singajaya', 'lampiran/ktp/2GMH4DX8yCnwAAsNr8uUdvOY2sz2V9qqqnpLcoHt.png', 'lampiran/kk/sL69ONb6dfuzkpbjutivruMmC1BaJ7GOZvfdo9a6.png', 'lampiran/pengantar/8ojNg8ZoD2Tn3DIuecJJYgkLtSHzjw3nUi7wjI8H.png', '2025-08-08 08:34:18', '2025-08-08 08:34:18');
INSERT INTO `surat_tidak_mampu` (`id`, `permintaan_surat_id`, `nama`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 10, 'Ridwan', '21212121212121', 'Laki-laki', 'Kandangan', '2001-01-01', 'Jl. Singajaya', 'lampiran/ktp/2GMH4DX8yCnwAAsNr8uUdvOY2sz2V9qqqnpLcoHt.png', 'lampiran/kk/sL69ONb6dfuzkpbjutivruMmC1BaJ7GOZvfdo9a6.png', 'lampiran/pengantar/8ojNg8ZoD2Tn3DIuecJJYgkLtSHzjw3nUi7wjI8H.png', '2025-08-08 08:34:18', '2025-08-08 08:34:18');
INSERT INTO `surat_tidak_mampu` (`id`, `permintaan_surat_id`, `nama`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 11, 'Miftah', '21212121212121', 'Laki-laki', 'Kandangan', '2001-01-01', 'Jl. Singajaya', 'lampiran/ktp/2GMH4DX8yCnwAAsNr8uUdvOY2sz2V9qqqnpLcoHt.png', 'lampiran/kk/sL69ONb6dfuzkpbjutivruMmC1BaJ7GOZvfdo9a6.png', 'lampiran/pengantar/8ojNg8ZoD2Tn3DIuecJJYgkLtSHzjw3nUi7wjI8H.png', '2025-08-08 08:34:18', '2025-08-08 08:34:18');
INSERT INTO `surat_tidak_mampu` (`id`, `permintaan_surat_id`, `nama`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 12, 'Jujun', '21212121212121', 'Laki-laki', 'Kandangan', '2001-01-01', 'Jl. Singajaya', 'lampiran/ktp/2GMH4DX8yCnwAAsNr8uUdvOY2sz2V9qqqnpLcoHt.png', 'lampiran/kk/sL69ONb6dfuzkpbjutivruMmC1BaJ7GOZvfdo9a6.png', 'lampiran/pengantar/8ojNg8ZoD2Tn3DIuecJJYgkLtSHzjw3nUi7wjI8H.png', '2025-08-08 08:34:18', '2025-08-08 08:34:18');
INSERT INTO `surat_usaha` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `agama`, `warga_negara`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 13, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Islam', 'Indonesia', 'Jl. Singajaya', 'lampiran/ktp/Bkk0mEfQ1PyPPAP1I4fcYRitltVLaBJNziOhkpuM.png', 'lampiran/pengantar/GUPHUAtJas6Tjp6RQlA8aPpeoTMhf4zRIaDU5Bic.png', '2025-08-08 08:46:51', '2025-08-08 08:46:51');
INSERT INTO `surat_usaha` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `agama`, `warga_negara`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 14, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Islam', 'Indonesia', 'Jl. Singajaya', 'lampiran/ktp/Bkk0mEfQ1PyPPAP1I4fcYRitltVLaBJNziOhkpuM.png', 'lampiran/pengantar/GUPHUAtJas6Tjp6RQlA8aPpeoTMhf4zRIaDU5Bic.png', '2025-08-08 08:46:51', '2025-08-08 08:46:51');
INSERT INTO `surat_usaha` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `agama`, `warga_negara`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 15, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Islam', 'Indonesia', 'Jl. Singajaya', 'lampiran/ktp/Bkk0mEfQ1PyPPAP1I4fcYRitltVLaBJNziOhkpuM.png', 'lampiran/pengantar/GUPHUAtJas6Tjp6RQlA8aPpeoTMhf4zRIaDU5Bic.png', '2025-08-08 08:46:51', '2025-08-08 08:46:51');
INSERT INTO `surat_usaha` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `agama`, `warga_negara`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 16, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Islam', 'Indonesia', 'Jl. Singajaya', 'lampiran/ktp/Bkk0mEfQ1PyPPAP1I4fcYRitltVLaBJNziOhkpuM.png', 'lampiran/pengantar/GUPHUAtJas6Tjp6RQlA8aPpeoTMhf4zRIaDU5Bic.png', '2025-08-08 08:46:51', '2025-08-08 08:46:51');
INSERT INTO `surat_usaha` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `agama`, `warga_negara`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 17, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Islam', 'Indonesia', 'Jl. Singajaya', 'lampiran/ktp/Bkk0mEfQ1PyPPAP1I4fcYRitltVLaBJNziOhkpuM.png', 'lampiran/pengantar/GUPHUAtJas6Tjp6RQlA8aPpeoTMhf4zRIaDU5Bic.png', '2025-08-08 08:46:51', '2025-08-08 08:46:51');
INSERT INTO `surat_usaha` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `agama`, `warga_negara`, `alamat`, `lampiran_ktp`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 18, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Mahasiswa', 'Islam', 'Indonesia', 'Jl. Singajaya', 'lampiran/ktp/Bkk0mEfQ1PyPPAP1I4fcYRitltVLaBJNziOhkpuM.png', 'lampiran/pengantar/GUPHUAtJas6Tjp6RQlA8aPpeoTMhf4zRIaDU5Bic.png', '2025-08-08 08:46:51', '2025-08-08 08:46:51');
INSERT INTO `surat_yatim` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nama_ayah`, `nama_ibu`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(1, 61, '21212121212121', 'Alfi', 'Laki-laki', 'Kandangan', '2001-01-01', 'Steven', 'Jessica', 'Jl. Singajaya', 'lampiran/ktp/NB815RNZ94MFDXhR4NUQRxdkcYGE5pfNjQmNFU9m.png', 'lampiran/kk/OutOJHxwkPY1DfKcbeUvbUuDzSQQbCoTlnaN6ZU5.png', 'lampiran/pengantar/ASOaKmoQGSrS75x5tBblGfMcu5LG2jYKqLMtTPg6.png', '2025-08-08 10:39:31', '2025-08-08 10:39:31');
INSERT INTO `surat_yatim` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nama_ayah`, `nama_ibu`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(2, 62, '21212121212121', 'Rahman', 'Laki-laki', 'Kandangan', '2001-01-01', 'Steven', 'Jessica', 'Jl. Singajaya', 'lampiran/ktp/NB815RNZ94MFDXhR4NUQRxdkcYGE5pfNjQmNFU9m.png', 'lampiran/kk/OutOJHxwkPY1DfKcbeUvbUuDzSQQbCoTlnaN6ZU5.png', 'lampiran/pengantar/ASOaKmoQGSrS75x5tBblGfMcu5LG2jYKqLMtTPg6.png', '2025-08-08 10:39:31', '2025-08-08 10:39:31');
INSERT INTO `surat_yatim` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nama_ayah`, `nama_ibu`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(3, 63, '21212121212121', 'Akbar', 'Laki-laki', 'Kandangan', '2001-01-01', 'Steven', 'Jessica', 'Jl. Singajaya', 'lampiran/ktp/NB815RNZ94MFDXhR4NUQRxdkcYGE5pfNjQmNFU9m.png', 'lampiran/kk/OutOJHxwkPY1DfKcbeUvbUuDzSQQbCoTlnaN6ZU5.png', 'lampiran/pengantar/ASOaKmoQGSrS75x5tBblGfMcu5LG2jYKqLMtTPg6.png', '2025-08-08 10:39:31', '2025-08-08 10:39:31');
INSERT INTO `surat_yatim` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nama_ayah`, `nama_ibu`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(4, 64, '21212121212121', 'Ridwan', 'Laki-laki', 'Kandangan', '2001-01-01', 'Steven', 'Jessica', 'Jl. Singajaya', 'lampiran/ktp/NB815RNZ94MFDXhR4NUQRxdkcYGE5pfNjQmNFU9m.png', 'lampiran/kk/OutOJHxwkPY1DfKcbeUvbUuDzSQQbCoTlnaN6ZU5.png', 'lampiran/pengantar/ASOaKmoQGSrS75x5tBblGfMcu5LG2jYKqLMtTPg6.png', '2025-08-08 10:39:31', '2025-08-08 10:39:31');
INSERT INTO `surat_yatim` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nama_ayah`, `nama_ibu`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(5, 65, '21212121212121', 'Miftah', 'Laki-laki', 'Kandangan', '2001-01-01', 'Steven', 'Jessica', 'Jl. Singajaya', 'lampiran/ktp/NB815RNZ94MFDXhR4NUQRxdkcYGE5pfNjQmNFU9m.png', 'lampiran/kk/OutOJHxwkPY1DfKcbeUvbUuDzSQQbCoTlnaN6ZU5.png', 'lampiran/pengantar/ASOaKmoQGSrS75x5tBblGfMcu5LG2jYKqLMtTPg6.png', '2025-08-08 10:39:31', '2025-08-08 10:39:31');
INSERT INTO `surat_yatim` (`id`, `permintaan_surat_id`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nama_ayah`, `nama_ibu`, `alamat`, `lampiran_ktp`, `lampiran_kk`, `lampiran_pengantar`, `created_at`, `updated_at`) VALUES
(6, 66, '21212121212121', 'Jujun', 'Laki-laki', 'Kandangan', '2001-01-01', 'Steven', 'Jessica', 'Jl. Singajaya', 'lampiran/ktp/NB815RNZ94MFDXhR4NUQRxdkcYGE5pfNjQmNFU9m.png', 'lampiran/kk/OutOJHxwkPY1DfKcbeUvbUuDzSQQbCoTlnaN6ZU5.png', 'lampiran/pengantar/ASOaKmoQGSrS75x5tBblGfMcu5LG2jYKqLMtTPg6.png', '2025-08-08 10:39:31', '2025-08-08 10:39:31');
INSERT INTO `users` (`id`, `name`, `no_hp`, `email`, `email_verified_at`, `password`, `status`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Perangkat Desa', '081234567890', 'admin@gmail.com', NULL, '$2y$12$AoEWJ1XoJyNEcB543aVFTuXSpfBaUJxU21.rC8LkeyQgPOUwNUAF2', 'approved', 1, NULL, '2025-08-08 08:20:19', '2025-08-08 08:20:19');
INSERT INTO `users` (`id`, `name`, `no_hp`, `email`, `email_verified_at`, `password`, `status`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Muhammad Rezki Alfiannor', '081234567890', 'user01@gmail.com', NULL, '$2y$12$tSsIqVqZ/zn3kueETZEnduwFEY.uVEjGZpXnrL95p5QS0L6d0Ox0m', 'approved', 2, NULL, '2025-08-08 08:20:19', '2025-08-08 08:20:19');


/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;