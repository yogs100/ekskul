/*
 Navicat Premium Data Transfer

 Source Server         : Localhost
 Source Server Type    : MySQL
 Source Server Version : 80030
 Source Host           : localhost:3306
 Source Schema         : sie_yoga

 Target Server Type    : MySQL
 Target Server Version : 80030
 File Encoding         : 65001

 Date: 07/02/2024 09:05:52
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for admins
-- ----------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `level_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `admins_email_unique`(`email`) USING BTREE,
  INDEX `admins_level_id_foreign`(`level_id`) USING BTREE,
  CONSTRAINT `admins_level_id_foreign` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of admins
-- ----------------------------
INSERT INTO `admins` VALUES (1, 'Admin', 'admin@gmail.com', '$2y$10$lxHEwSTmzIuUguqAn5JzauQPJVZU3tlFKiTIN5nwjy/FVy4N0jNei', 1, '2024-02-07 00:09:04', '2024-02-07 00:09:04');

-- ----------------------------
-- Table structure for ekstrakurikulers
-- ----------------------------
DROP TABLE IF EXISTS `ekstrakurikulers`;
CREATE TABLE `ekstrakurikulers`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `ekstrakurikuler` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hari` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_mulai` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_selesai` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelatih_id` bigint UNSIGNED NOT NULL,
  `petugas_piket` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `ekstrakurikulers_ekstrakurikuler_unique`(`ekstrakurikuler`) USING BTREE,
  INDEX `ekstrakurikulers_pelatih_id_foreign`(`pelatih_id`) USING BTREE,
  CONSTRAINT `ekstrakurikulers_pelatih_id_foreign` FOREIGN KEY (`pelatih_id`) REFERENCES `pelatihs` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of ekstrakurikulers
-- ----------------------------
INSERT INTO `ekstrakurikulers` VALUES (1, 'Musik Band', 'Senin', '15:45', '17:00', 'Studio Musik', 15, 'Erny Susilowati, S.Pd.', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (2, 'Karya Ilmiah Remaja (KIR)', 'Senin', '15:45', '17:00', 'Kelas X 2', 12, 'Erny Susilowati, S.Pd.', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (3, 'Fotografi', 'Senin', '15:45', '17:00', 'Lab TIK', 3, 'Erny Susilowati, S.Pd.', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (4, 'Renang', 'Senin', '15:45', '17:00', 'Kolam Renang Kuroboyo', 9, 'Erny Susilowati, S.Pd.', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (5, 'Bulutangkis', 'Senin', '15:45', '17:00', 'GOR', 18, 'Erny Susilowati, S.Pd.', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (6, 'Hadroh', 'Senin', '15:45', '17:00', 'Hall', 10, 'Erny Susilowati, S.Pd.', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (7, 'Qiroah', 'Selasa', '15:45', '17:00', 'Masjid', 1, 'Susana Budiarti, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (8, 'Bolavoli Putra', 'Selasa', '15:45', '17:00', 'GOR', 2, 'Susana Budiarti, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (9, 'MC. Basa Jawa', 'Selasa', '15:45', '17:00', 'Kelas X 1', 19, 'Susana Budiarti, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (10, 'Bola Basket', 'Selasa', '15:45', '17:00', 'Lapangan Basket  ', 5, 'Susana Budiarti, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (11, 'Bahasa Inggris', 'Rabu', '15:45', '17:00', 'Kelas X 1', 20, 'Lukman Hamzah, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (12, 'PMR', 'Rabu', '15:45', '17:00', 'Kelas X 3', 11, 'Lukman Hamzah, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (13, 'Paduan Suara', 'Rabu', '15:45', '17:00', 'Kelas X 3', 7, 'Lukman Hamzah, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (14, 'Desain Grafis', 'Rabu', '15:45', '17:00', 'Lab TIK', 8, 'Lukman Hamzah, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (15, 'Seni Tari', 'Rabu', '15:45', '17:00', 'Hall', 4, 'Lukman Hamzah, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (16, 'Tenis Lapangan', 'Rabu', '15:45', '17:00', 'Lapangan Tenis', 17, 'Lukman Hamzah, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (17, 'Bola Voli Putri', 'Rabu', '15:45', '17:00', 'Lapangan Voli (blk)', 13, 'Lukman Hamzah, S.Pd', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (18, 'Karawitan', 'Kamis', '15:45', '17:00', 'Galeri Seni Budaya', 16, 'Sujiyah', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (19, 'Theater', 'Kamis', '15:45', '17:00', 'Kelas X 1  ', 14, 'Sujiyah', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (20, 'Sepakbola', 'Kamis', '15:45', '17:00', 'Lap. Sepakbola Mulyodadi', 9, 'Sujiyah', NULL, NULL);
INSERT INTO `ekstrakurikulers` VALUES (21, 'Pencak Silat', 'Kamis', '15:45', '17:00', 'GOR', 6, 'Sujiyah', NULL, NULL);

-- ----------------------------
-- Table structure for levels
-- ----------------------------
DROP TABLE IF EXISTS `levels`;
CREATE TABLE `levels`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of levels
-- ----------------------------
INSERT INTO `levels` VALUES (1, 'Admin', '2024-02-07 00:09:04', '2024-02-07 00:09:04');
INSERT INTO `levels` VALUES (2, 'Pembina', '2024-02-07 00:09:04', '2024-02-07 00:09:04');
INSERT INTO `levels` VALUES (3, 'Pelatih', '2024-02-07 00:09:04', '2024-02-07 00:09:04');
INSERT INTO `levels` VALUES (4, 'Siswa', '2024-02-07 00:09:04', '2024-02-07 00:09:04');

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of migrations
-- ----------------------------
INSERT INTO `migrations` VALUES (1, '2019_12_14_000001_create_personal_access_tokens_table', 1);
INSERT INTO `migrations` VALUES (2, '2024_01_21_180436_create_levels_table', 1);
INSERT INTO `migrations` VALUES (3, '2024_01_21_180631_create_admins_table', 1);
INSERT INTO `migrations` VALUES (4, '2024_01_21_180738_create_pembinas_table', 1);
INSERT INTO `migrations` VALUES (5, '2024_01_21_180826_create_pelatihs_table', 1);
INSERT INTO `migrations` VALUES (6, '2024_01_21_181016_create_siswas_table', 1);
INSERT INTO `migrations` VALUES (7, '2024_01_21_181116_create_ekstrakurikulers_table', 1);
INSERT INTO `migrations` VALUES (8, '2024_01_21_181206_create_pendaftars_table', 1);
INSERT INTO `migrations` VALUES (9, '2024_01_21_181651_create_penilaians_table', 1);

-- ----------------------------
-- Table structure for pelatihs
-- ----------------------------
DROP TABLE IF EXISTS `pelatihs`;
CREATE TABLE `pelatihs`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-Laki','Perempuan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nohp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `alamat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `level_id` bigint UNSIGNED NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `pelatihs_email_unique`(`email`) USING BTREE,
  INDEX `pelatihs_level_id_foreign`(`level_id`) USING BTREE,
  CONSTRAINT `pelatihs_level_id_foreign` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pelatihs
-- ----------------------------
INSERT INTO `pelatihs` VALUES (1, 'Ari Muslika, S.Pd.', 'Laki-Laki', NULL, NULL, 'pelatih01@gmail.com', '$2y$10$XVNV1gpoDJbh4LQRN1wmIeW/Nv/Xy7TEYVK/hEoiv2ur.XKPl/oXO', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (2, 'Asep Setiawan, S.Pd', 'Laki-Laki', NULL, NULL, 'pelatih02@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (3, 'Brigita Padhangsih Jati, S.Pd', 'Laki-Laki', NULL, NULL, 'pelatih03@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (4, 'Dena Anggraini', 'Perempuan', NULL, NULL, 'pelatih04@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (5, 'Edward Rudianto', 'Laki-Laki', NULL, NULL, 'pelatih05@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (6, 'Endah Iriyanti, S.Pd ', 'Perempuan', NULL, NULL, 'pelatih06@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (7, 'F. Wahyu Susanti, S.Pd', 'Perempuan', NULL, NULL, 'pelatih07@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (8, 'Fuad Hermawan, S.Pd', 'Laki-Laki', NULL, NULL, 'pelatih08@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (9, 'Galih Sidiq Putra S, S.Pd', 'Laki-Laki', NULL, NULL, 'pelatih09@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (10, 'Muhammad Sahlan', 'Laki-Laki', NULL, NULL, 'pelatih10@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (11, 'Nugraha Arini, A.Md.Kep', 'Laki-Laki', NULL, NULL, 'pelatih11@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (12, 'Oktavia Fitriani, S.Pd', 'Perempuan', NULL, NULL, 'pelatih12@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (13, 'Pargiyatno, S.pd., M.Pd.', 'Laki-Laki', NULL, NULL, 'pelatih13@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (14, 'Puti Ilalang Sunyi', 'Perempuan', NULL, NULL, 'pelatih14@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (15, 'Reiga Kurnia Zaelani', 'Laki-Laki', NULL, NULL, 'pelatih15@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (16, 'Sudarman', 'Laki-Laki', NULL, NULL, 'pelatih16@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (17, 'Suparjo, S.Pd.', 'Laki-Laki', NULL, NULL, 'pelatih17@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (18, 'Tofik Triantara, S.Pd', 'Laki-Laki', NULL, NULL, 'pelatih18@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (19, 'Widodo Slamet,S.Pd', 'Laki-Laki', NULL, NULL, 'pelatih19@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);
INSERT INTO `pelatihs` VALUES (20, 'Yustri', 'Perempuan', NULL, NULL, 'pelatih20@gmail.com', '$2y$10$bqbg/oDdLfr3Zi6GMeSNhuAiydp9/4ShFqb4PUiebwDn8IIuYZM4a', 3, NULL, NULL);

-- ----------------------------
-- Table structure for pembinas
-- ----------------------------
DROP TABLE IF EXISTS `pembinas`;
CREATE TABLE `pembinas`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nip` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-Laki','Perempuan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nohp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `alamat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `level_id` bigint UNSIGNED NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `pembinas_email_unique`(`email`) USING BTREE,
  INDEX `pembinas_level_id_foreign`(`level_id`) USING BTREE,
  CONSTRAINT `pembinas_level_id_foreign` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pembinas
-- ----------------------------
INSERT INTO `pembinas` VALUES (1, '123456123456123456', 'Pembina', 'Laki-Laki', '08123456789', 'Indonesia', 'pembina01@gmail.com', '$2y$10$ACGEqNZkGBmhhPN3zEB6NeZTqo/SqXmykjfpZc2ndE53F3dDZVW22', 2, '2024-02-07 00:09:04', '2024-02-07 00:09:04');

-- ----------------------------
-- Table structure for pendaftars
-- ----------------------------
DROP TABLE IF EXISTS `pendaftars`;
CREATE TABLE `pendaftars`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint UNSIGNED NOT NULL,
  `ekstrakurikuler_id` bigint UNSIGNED NOT NULL,
  `pelatih_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `pendaftars_siswa_id_foreign`(`siswa_id`) USING BTREE,
  INDEX `pendaftars_ekstrakurikuler_id_foreign`(`ekstrakurikuler_id`) USING BTREE,
  INDEX `pendaftars_pelatih_id_foreign`(`pelatih_id`) USING BTREE,
  CONSTRAINT `pendaftars_ekstrakurikuler_id_foreign` FOREIGN KEY (`ekstrakurikuler_id`) REFERENCES `ekstrakurikulers` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `pendaftars_pelatih_id_foreign` FOREIGN KEY (`pelatih_id`) REFERENCES `pelatihs` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `pendaftars_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswas` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pendaftars
-- ----------------------------
INSERT INTO `pendaftars` VALUES (1, 2, 13, 7, '2024-02-07 00:24:44', '2024-02-07 00:24:44');
INSERT INTO `pendaftars` VALUES (2, 2, 15, 4, '2024-02-07 00:24:51', '2024-02-07 00:24:51');
INSERT INTO `pendaftars` VALUES (3, 52, 10, 5, '2024-02-07 00:25:13', '2024-02-07 00:25:13');
INSERT INTO `pendaftars` VALUES (4, 52, 21, 6, '2024-02-07 00:25:23', '2024-02-07 00:25:23');
INSERT INTO `pendaftars` VALUES (5, 53, 3, 3, '2024-02-07 00:25:42', '2024-02-07 00:25:42');
INSERT INTO `pendaftars` VALUES (6, 198, 7, 1, '2024-02-07 00:26:43', '2024-02-07 00:26:43');
INSERT INTO `pendaftars` VALUES (7, 199, 1, 15, '2024-02-07 00:27:06', '2024-02-07 00:27:06');
INSERT INTO `pendaftars` VALUES (8, 199, 5, 18, '2024-02-07 00:27:12', '2024-02-07 00:27:12');

-- ----------------------------
-- Table structure for penilaians
-- ----------------------------
DROP TABLE IF EXISTS `penilaians`;
CREATE TABLE `penilaians`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint UNSIGNED NOT NULL,
  `ekstrakurikuler_id` bigint UNSIGNED NOT NULL,
  `nilai` enum('A','B','C','D','E') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelatih_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `penilaians_siswa_id_foreign`(`siswa_id`) USING BTREE,
  INDEX `penilaians_ekstrakurikuler_id_foreign`(`ekstrakurikuler_id`) USING BTREE,
  INDEX `penilaians_pelatih_id_foreign`(`pelatih_id`) USING BTREE,
  CONSTRAINT `penilaians_ekstrakurikuler_id_foreign` FOREIGN KEY (`ekstrakurikuler_id`) REFERENCES `ekstrakurikulers` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `penilaians_pelatih_id_foreign` FOREIGN KEY (`pelatih_id`) REFERENCES `pelatihs` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `penilaians_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswas` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of penilaians
-- ----------------------------
INSERT INTO `penilaians` VALUES (1, 2, 13, 'B', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. At voluptates voluptatem dolorem beatae neque deleniti assumenda amet alias, possimus quas.', 7, '2024-02-07 00:28:28', '2024-02-07 00:28:28');
INSERT INTO `penilaians` VALUES (2, 2, 15, 'B', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. At voluptates voluptatem dolorem beatae neque deleniti assumenda amet alias, possimus quas.', 4, '2024-02-07 00:29:24', '2024-02-07 00:29:24');
INSERT INTO `penilaians` VALUES (3, 52, 10, 'A', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. At voluptates voluptatem dolorem beatae neque deleniti assumenda amet alias, possimus quas.', 5, '2024-02-07 00:30:29', '2024-02-07 00:30:29');
INSERT INTO `penilaians` VALUES (4, 52, 21, 'B', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. At voluptates voluptatem dolorem beatae neque deleniti assumenda amet alias, possimus quas.', 6, '2024-02-07 00:31:42', '2024-02-07 00:31:42');
INSERT INTO `penilaians` VALUES (5, 53, 3, 'A', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. At voluptates voluptatem dolorem beatae neque deleniti assumenda amet alias, possimus quas.', 3, '2024-02-07 00:32:57', '2024-02-07 00:32:57');
INSERT INTO `penilaians` VALUES (6, 198, 7, 'C', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. At voluptates voluptatem dolorem beatae neque deleniti assumenda amet alias, possimus quas.', 1, '2024-02-07 00:33:20', '2024-02-07 00:33:20');
INSERT INTO `penilaians` VALUES (7, 199, 1, 'A', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. At voluptates voluptatem dolorem beatae neque deleniti assumenda amet alias, possimus quas.', 15, '2024-02-07 00:35:58', '2024-02-07 00:35:58');
INSERT INTO `penilaians` VALUES (8, 199, 5, 'B', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. At voluptates voluptatem dolorem beatae neque deleniti assumenda amet alias, possimus quas.', 18, '2024-02-07 00:36:22', '2024-02-07 00:36:22');

-- ----------------------------
-- Table structure for personal_access_tokens
-- ----------------------------
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `personal_access_tokens_token_unique`(`token`) USING BTREE,
  INDEX `personal_access_tokens_tokenable_type_tokenable_id_index`(`tokenable_type`, `tokenable_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of personal_access_tokens
-- ----------------------------

-- ----------------------------
-- Table structure for siswas
-- ----------------------------
DROP TABLE IF EXISTS `siswas`;
CREATE TABLE `siswas`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-Laki','Perempuan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nohp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `alamat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `level_id` bigint UNSIGNED NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `siswas_email_unique`(`email`) USING BTREE,
  INDEX `siswas_level_id_foreign`(`level_id`) USING BTREE,
  CONSTRAINT `siswas_level_id_foreign` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of siswas
-- ----------------------------
INSERT INTO `siswas` VALUES (1, '1000', 'Siswa', 'Laki-Laki', 'X-1', '085156186156', 'Jl. Baturaden, Jember, Jawa Timur, Indonesia', 'siswa@gmail.com', '$2y$10$GXewuWtyCU5I2RLxW5mCoOCBD0nMEg9GU0mUh2e8/e.wvZ6LsqIda', 4, '2024-02-07 00:09:04', '2024-02-07 00:09:04');
INSERT INTO `siswas` VALUES (2, '4720', 'ADENDIA RENATA MAHANANI', 'Perempuan', 'X-1', NULL, NULL, 'siswa01@gmail.com', '$2y$10$GXewuWtyCU5I2RLxW5mCoOCBD0nMEg9GU0mUh2e8/e.wvZ6LsqIda', 4, NULL, NULL);
INSERT INTO `siswas` VALUES (3, '4723', 'AGENG DANENDRA', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (4, '4731', 'ALLENA NATASYA DEVANI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (5, '4732', 'AMALLIA CINTA WATI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (6, '4739', 'ANINDYA BUNGA CALISTA', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (7, '4742', 'ANITA RACHMA MEYRINASDIKA', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (8, '4743', 'ANNA MARIA KRISKA PUTRI KINANTI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (9, '4747', 'ARRAFI AHMAD SYIHAN SAPUTRA', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (10, '4753', 'AZZAHRA LAILATUL RAHMADHANI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (11, '4755', 'BAGUS SEFA RAMADHAN', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (12, '4758', 'BONAR JEJEG SUROLAE', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (13, '4762', 'BRILLYAN FATHAN MUBINA', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (14, '4763', 'CANDRA TRI SAPUTRA', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (15, '4769', 'DEEBA NURHASANAH', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (16, '4770', 'DELLA WAHYU NUR LAILA', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (17, '4774', 'DIANDRA LINTANG MUSALIM', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (18, '4777', 'DINDA LUTHFIA PUTRI NURHARI\'S', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (19, '4793', 'FAIHA LAVENIA', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (20, '4795', 'FARAH SHAUMA WIDYANINGSIH', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (21, '4799', 'FATIH AZALI NUZULUL ARDHI AL BANJARI', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (22, '4807', 'GALUH PERMATA SARI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (23, '4810', 'HAFIZ GHAIZAN FATHONI', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (24, '4818', 'INCE HARES NATA BISMA HARYONO', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (25, '4819', 'INTEN SUNARWIYATI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (26, '4824', 'JOSHUA NATHANAEL SURANA', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (27, '4832', 'KHOIRUNNISA AL FATA', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (28, '4835', 'LARASATI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (29, '4848', 'MIA OCTAVIA RAMADHANI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (30, '4849', 'MIKHAEL DIMAS AGUNG ABIMANYU', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (31, '4857', 'NADA SHIFA ARSITA', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (32, '4874', 'NOOR HAYYU IZZA NABILLA', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (33, '4900', 'RUMAISHA WAFA GHAIDA', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (34, '4901', 'RYAN TRI CAHYONO', 'Laki-Laki', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (35, '4905', 'SANTI NURRARAS', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (36, '4908', 'SHOFIYA NURUL IZZAH', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (37, '4913', 'SYIFA EKA SIWI', 'Perempuan', 'X-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (38, '4716', 'ABDUL RAHMAN AL RASYID', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (39, '4717', 'ADAM HURDUN TAHIYA', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (40, '4737', 'ANGELA MELATI PUTRI NURCAHYANINGRUM', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (41, '4738', 'ANINDHITA KUSUMA PRABOWO', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (42, '4740', 'ANISA EKA AGUSTIN', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (43, '4745', 'ANTONIUS PANDU WICAKSANA', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (44, '4746', 'ARDIYA KURNIAWAN', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (45, '4756', 'BENEDIKTUS AGATO', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (46, '4760', 'BRIGITTA KHRISNA AYUNINGTYAS', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (47, '4767', 'DAFI NUR PRANANDA', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (48, '4771', 'DELLIAMANDA KHOIRULAKBAR RASHA', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (49, '4801', 'FAUZA MADDINO SHEGY IVANOV', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (50, '4802', 'FELISITAS TIARASARI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (51, '4805', 'FLANDI AHMAD MANTOFANI', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (52, '4808', 'GHOZI FALHAN MUHTADI', 'Laki-Laki', 'X-2', NULL, NULL, 'siswa02@gmail.com', '$2y$10$GXewuWtyCU5I2RLxW5mCoOCBD0nMEg9GU0mUh2e8/e.wvZ6LsqIda', 4, NULL, NULL);
INSERT INTO `siswas` VALUES (53, '4829', 'KEISHA NADHIRA', 'Perempuan', 'X-2', NULL, NULL, 'siswa03@gmail.com', '$2y$10$GXewuWtyCU5I2RLxW5mCoOCBD0nMEg9GU0mUh2e8/e.wvZ6LsqIda', 4, NULL, NULL);
INSERT INTO `siswas` VALUES (54, '4833', 'LAILA PUTRI RAMADHANI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (55, '4842', 'MADINA WENING UTAMI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (56, '4855', 'MUTIA RAMADHANTI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (57, '4859', 'NAILA RIFA FENIASARI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (58, '4861', 'NAIRA ABDILA ZARIN', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (59, '4869', 'NILAM WAHYU AMANAH', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (60, '4870', 'NINDITA FRILIA SULISTYOWATI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (61, '4871', 'NINDYA RAHMAWATI PUTRI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (62, '4876', 'NUGROHO APRILIYANTO', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (63, '4880', 'PRASASTI PUTRI AYODYA', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (64, '4886', 'RAISYA AMANDA KURNIASIH', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (65, '4892', 'REYFAND ADYATMA ARYAPUTRA', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (66, '4897', 'RIZKI AMELIA PRISKA DEWI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (67, '4898', 'RIZKITA ALYA RAMADHANI', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (68, '4902', 'SAAD MUBAROK', 'Laki-Laki', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (69, '4906', 'SAYNA PUTRI YULIYANA', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (70, '4915', 'TALITHA SALWA NURISTIA', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (71, '4920', 'TYAS ISA MARIA MARGANINGSIH', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (72, '4921', 'VINA ZULAIKHA', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (73, '4927', 'YULIANA ANDRIANI RALASITA', 'Perempuan', 'X-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (74, '4718', 'ADE YULVEAN NUGROHO', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (75, '4719', 'ADELA NUR KHANIFAH', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (76, '4724', 'AISHA NATANIA ANINDITA MURTI', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (77, '4730', 'ALISSA PRAMUDYANA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (78, '4733', 'AMELIA DWI PUTRIANA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (79, '4744', 'ANNISHA ERINNE DEFI', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (80, '4749', 'AUDIA DWIRAHMA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (81, '4764', 'CARISSA BUNGA ANDIANI', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (82, '4776', 'DIMAS TEGAR PRAKOSA', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (83, '4780', 'DUTA WIRYAWAN', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (84, '4783', 'ELFALIN NELSA OCTAFIAN', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (85, '4787', 'EVAN ALKARIFKI', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (86, '4803', 'FELLI NURMAWATI', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (87, '4809', 'HABIBI GALIH MAHARDIKA', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (88, '4831', 'KHEYLLA ZANTA ADENAGHATA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (89, '4834', 'LALITA MAHARANI', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (90, '4836', 'LEFTA FERNANDA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (91, '4843', 'MAR\'A ZAKIYA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (92, '4845', 'MASYA NAGITA RAHMASARI', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (93, '4851', 'MUHAMAD HABIB NUR ROHMAN', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (94, '4853', 'MUHAMMAD RAFI MAULANA RIZQULLAH', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (95, '4856', 'NABELLA WAHYUNINGSIH', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (96, '4858', 'NADZUA DWI AYU HAVIDIA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (97, '4862', 'NANDA JEFRI SEPTIYAWAN', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (98, '4865', 'NAUFAL WALIYUDIN', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (99, '4867', 'NAZIFA DEWI KINANSIH', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (100, '4873', 'NISYHAFA NADIA ZAHRANI', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (101, '4887', 'RAKRYAN WISNU SATRIA MAHARDIKA', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (102, '4888', 'RANI HELLENA NUR RAHMASUCI', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (103, '4890', 'REFLIN MELLYANA VANANDIA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (104, '4895', 'RISMA CITRA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (105, '4910', 'SYAHRUL KHOIRUDIN', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (106, '4911', 'SYAHRUL MUHAMMAD SYAIFULLAH', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (107, '4914', 'SYIVA RIZAN FEBRILIANA', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (108, '4918', 'TRI ADETYA MA\'RUF', 'Laki-Laki', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (109, '4931', 'ZULQA NUR ROHMAH', 'Perempuan', 'X-3', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (110, '4726', 'AISYAH NUR FAUZIZAH ANNASWA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (111, '4728', 'ALIFATUN NISA AZ ZAHRA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (112, '4729', 'ALIFIA FITRIA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (113, '4751', 'AZIIZ SATRIO', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (114, '4761', 'BRILLIANT SAVIRA QILLA AN NISA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (115, '4772', 'DESTRA DAMAR MUSTAQIM', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (116, '4775', 'DIKA ZAHROTUSSITA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (117, '4779', 'DISTA REFKY AYUPRATIWI', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (118, '4782', 'EKO NUR SETIANTO', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (119, '4784', 'ELFANVIRO BAGJA IRFANTO', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (120, '4786', 'ESTRI UTAMI', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (121, '4790', 'FADILA CHELSI ALIFIA SAPUTRI', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (122, '4794', 'FAIZ ZAKY DARMAWAN', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (123, '4796', 'FARISTA EFIT OKTIVE NANDA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (124, '4798', 'FARREL SEDYATMOKO', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (125, '4800', 'FAUSTA AQILA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (126, '4811', 'HANANDA LUTHFI NUR FATIK', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (127, '4814', 'HENDRA SETIAWAN', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (128, '4816', 'HENDY RAIF HAFUZA', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (129, '4825', 'KALIN SABRINA FRIADI', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (130, '4837', 'LELYANA AGUSTIN', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (131, '4863', 'NASITHA DEWI AULINA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (132, '4864', 'NAUFA HUDA FAWWAZ ALHAFIZH', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (133, '4868', 'NESYA RASNANI SAPUTRI', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (134, '4881', 'QONIGTA SHINDI ARIMBI', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (135, '4883', 'RAFI SYAHRANIE PURNAMA ADJI', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (136, '4884', 'RAFSANJANI RAZZAN', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (137, '4896', 'RISTYANINGSIH', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (138, '4903', 'SALMA PUTRI ADE NUGRAHA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (139, '4904', 'SALSABILA ALYA MUKHBITA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (140, '4909', 'SINTYA NUR FEBRIYANI', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (141, '4916', 'TAUFIK JAYANTO', 'Laki-Laki', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (142, '4919', 'TSANIA KHAIRUNNISA PUTRI RILA', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (143, '4924', 'WIDANINGSIH', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (144, '4929', 'ZAHLYA RAMADHAN', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (145, '4930', 'ZUANITA KARINA PUTRI', 'Perempuan', 'X-4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (146, '4722', 'AFRIZA FACHRY ARDIANSYAH', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (147, '4725', 'AISYAH LARASATI BUDIARTO', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (148, '4734', 'ANANDA NISA ROSA PUTRI', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (149, '4736', 'ANGEL MEGA SAFIRA', 'Perempuan', 'X-5', NULL, NULL, 'siswa04@gmail.com', '$2y$10$GXewuWtyCU5I2RLxW5mCoOCBD0nMEg9GU0mUh2e8/e.wvZ6LsqIda', 4, NULL, NULL);
INSERT INTO `siswas` VALUES (150, '4741', 'ANISA ZAHRA NAZWA KAHARU', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (151, '4748', 'ATAYA RAFFI RIZQULLAH', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (152, '4759', 'BOY PEDRO RAHMATULLAH', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (153, '4766', 'DAFFA RAMADEKA', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (154, '4788', 'EVI PERMATASARI', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (155, '4789', 'FACHREL RADITYA KURNIAWAN', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (156, '4792', 'FAHRUDIN ILHAM NUR RAHMAN', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (157, '4797', 'FARKHAN ALI RIZQI ASSEGAF', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (158, '4804', 'FIRDA JUNIAN SAPUTRI', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (159, '4806', 'GADHISSA PUTRI SUMARNO', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (160, '4812', 'HASNA ALYA NASHITA', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (161, '4815', 'HENDRI SETIAWAN', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (162, '4820', 'ISNAINI AYU APRILYANA', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (163, '4826', 'KARIEN HALIZA ZAHWA', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (164, '4827', 'KARIM HASANUDIN', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (165, '4828', 'KAYLA ZABRINA THALITADEWI', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (166, '4840', 'LUTHFI KHARISMA DEWI', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (167, '4846', 'MEGA AYU CAHYANINGRUM', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (168, '4850', 'MUFLIHAH', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (169, '4852', 'MUHAMMAD GHIYATS AS SAHLAN', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (170, '4854', 'MUHAMMAD RAIHAN RIFA\'I', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (171, '4860', 'NAILAL HUSNA DAVIRA AZ-ZAHRA', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (172, '4866', 'NAYRA EGHA ZULEIKHAH', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (173, '4875', 'NOVITA DWI ANGGRAINI', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (174, '4878', 'NURUL AINI', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (175, '4885', 'RAIHAN SYARIFUDIN ASFA', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (176, '4889', 'RANI SETIANINGRUM', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (177, '4894', 'RINDA LISTI AGISTA', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (178, '4899', 'RIZKY FREBRIYANTO', 'Laki-Laki', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (179, '4917', 'THALITA ELVARETTA ZAHRA', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (180, '4922', 'VINCINTIA ZALFA LAKHEYSHA', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (181, '4925', 'WINDRIA FATMA HARIYANTO', 'Perempuan', 'X-5', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (182, '4721', 'AFIFAH DIAN JAHRA', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (183, '4727', 'AKYAS FAQIH NAMIRULLAH', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (184, '4735', 'ANDRE FEBRIANSYAH', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (185, '4750', 'AVRIN NUR ROHMAN', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (186, '4752', 'AZWA PARAMITA', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (187, '4754', 'BAGUS SATRIO WICAKSONO', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (188, '4757', 'BETARI SURYANING PERTIWI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (189, '4765', 'CHELEN FAUSTA ZILDA', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (190, '4768', 'DEA NUR WAHDANI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (191, '4773', 'DEWI NURAINI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (192, '4778', 'DIO VALEN RAFIANO', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (193, '4781', 'DWI GENDHIS RAMADHANI PRASIWI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (194, '4785', 'ERLINA RIZQI RAMADHANI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (195, '4791', 'FAHRANA AYUNI YALWA', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (196, '4813', 'HEMAS CANDRA TRIHAPSARI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (197, '4817', 'HERIS KRISNA SYAMSU RACHMAN', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (198, '4821', 'JENNY ROESSHEILA GIANTI', 'Perempuan', 'X-6', NULL, NULL, 'siswa05@gmail.com', '$2y$10$GXewuWtyCU5I2RLxW5mCoOCBD0nMEg9GU0mUh2e8/e.wvZ6LsqIda', 4, NULL, NULL);
INSERT INTO `siswas` VALUES (199, '4822', 'JIHAN AZZAHRA', 'Perempuan', 'X-6', NULL, NULL, 'siswa06@gmail.com', '$2y$10$GXewuWtyCU5I2RLxW5mCoOCBD0nMEg9GU0mUh2e8/e.wvZ6LsqIda', 4, NULL, NULL);
INSERT INTO `siswas` VALUES (200, '4823', 'JOHAN ANDRIANTO', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (201, '4830', 'KENIA EKA PUTRI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (202, '4838', 'LINTANG SHIERLEY AULIA', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (203, '4839', 'LUTHFI ENDIN SETIAWAN', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (204, '4841', 'LUTHFIA NAJLA CHALISA', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (205, '4844', 'MARDA ARYA PRASETYA WIRATAMA', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (206, '4847', 'MELSY KHOYRUN NISSA', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (207, '4872', 'NISRINA FATIHATURRIZQY', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (208, '4877', 'NUR SITI ARDANA RESWARI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (209, '4879', 'NURUL KOMARIYAH', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (210, '4882', 'RADITYA IMAM FAHREZY', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (211, '4891', 'REVAN DWI SAPUTRA', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (212, '4893', 'RICKI WAHYU KUNCORO', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (213, '4907', 'SHOFI RASYA AGUSTINA', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (214, '4912', 'SYARIFAH QURROTU AINI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (215, '4923', 'WAFA JINGGA AFIFAH', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (216, '4926', 'YOVA AGASTYA PRATAMA', 'Laki-Laki', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `siswas` VALUES (217, '4928', 'ZABRINA GITA NOVITASARI', 'Perempuan', 'X-6', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

SET FOREIGN_KEY_CHECKS = 1;
