-- =====================================================================================
-- Tabel pendukung library syahrulzzadie/satu-sehat
-- Database : MySQL 5.7+ / MariaDB 10.3+ (InnoDB, utf8mb4)
-- Aman dijalankan berulang: semua memakai CREATE TABLE IF NOT EXISTS.
--
-- Catatan privasi: kolom request_body / response_body berisi data klinis pasien.
-- Batasi hak akses tabel ini dan hapus log lama secara berkala (contoh di bagian bawah).
-- =====================================================================================

-- -------------------------------------------------------------------------------------
-- 1. Cache Laravel (WAJIB bila CACHE_DRIVER=database)
--    Dipakai untuk token Satu Sehat dan penjaga kirim ganda (HttpRequest::$jedaDuplikat).
--    Lewati bila tabel ini sudah dibuat oleh migration Laravel (php artisan cache:table).
-- -------------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cache` (
    `key`        VARCHAR(255) NOT NULL,
    `value`      MEDIUMTEXT   NOT NULL,
    `expiration` INT          NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key`        VARCHAR(255) NOT NULL,
    `owner`      VARCHAR(255) NOT NULL,
    `expiration` INT          NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- -------------------------------------------------------------------------------------
-- 2. Log setiap pengiriman POST ke Satu Sehat (diisi dari hook HttpRequest::$setelahPost).
--    Juga bisa dipakai HttpRequest::$sebelumPost sebagai penjaga kirim ganda permanen
--    (lebih lama dari 10 menit cache): cari body_hash yang sudah berhasil.
-- -------------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `satusehat_kirim_log` (
    `id`            BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `method`        VARCHAR(10)      NOT NULL DEFAULT 'POST',
    `url`           VARCHAR(500)     NOT NULL,
    `resource_type` VARCHAR(50)      NULL COMMENT 'Observation, Encounter, Bundle, dst.',
    `body_hash`     CHAR(32)         NOT NULL COMMENT 'md5(body JSON) untuk deteksi kirim ganda',
    `request_body`  LONGTEXT         NULL,
    `http_code`     SMALLINT         NULL,
    `berhasil`      TINYINT(1)       NOT NULL DEFAULT 0 COMMENT '1 = HTTP 2xx',
    `duplikat`      TINYINT(1)       NOT NULL DEFAULT 0 COMMENT 'opsional, diisi SIM sendiri: 1 = ditahan penjaga kirim ganda',
    `ihs_number`    VARCHAR(64)      NULL COMMENT 'ID resource dari Satu Sehat (bila berhasil)',
    `pesan`         TEXT             NULL COMMENT 'pesan error bahasa awam dari library',
    `response_body` LONGTEXT         NULL,
    `no_rawat`      VARCHAR(17)      NULL,
    `petugas`       VARCHAR(100)     NULL,
    `created_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_kirim_hash` (`body_hash`, `berhasil`),
    KEY `idx_kirim_ihs` (`resource_type`, `ihs_number`),
    KEY `idx_kirim_rawat` (`no_rawat`),
    KEY `idx_kirim_waktu` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------------------
-- 3. Peta data SIM -> resource Satu Sehat.
--    Satu baris = satu resource yang sudah tersimpan di Satu Sehat.
--    UNIQUE (sumber_tabel, sumber_id, resource_type) mencegah data SIM yang sama dikirim dua kali.
-- -------------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `satusehat_resource` (
    `id`            BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `resource_type` VARCHAR(50)      NOT NULL,
    `ihs_number`    VARCHAR(64)      NOT NULL COMMENT 'ID resource di Satu Sehat',
    `no_rawat`      VARCHAR(17)      NULL,
    `sumber_tabel`  VARCHAR(64)      NULL COMMENT 'tabel asal di SIM, mis. pemeriksaan_ralan',
    `sumber_id`     VARCHAR(100)     NULL COMMENT 'kunci baris asal di SIM',
    `full_url`      VARCHAR(80)      NULL COMMENT 'urn:uuid saat dikirim lewat Bundle',
    `status`        VARCHAR(30)      NOT NULL DEFAULT 'aktif' COMMENT 'aktif | entered-in-error',
    `kirim_log_id`  BIGINT UNSIGNED  NULL,
    `created_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_resource_ihs` (`resource_type`, `ihs_number`),
    UNIQUE KEY `uq_resource_sumber` (`sumber_tabel`, `sumber_id`, `resource_type`),
    KEY `idx_resource_rawat` (`no_rawat`),
    CONSTRAINT `fk_resource_kirim_log` FOREIGN KEY (`kirim_log_id`)
        REFERENCES `satusehat_kirim_log` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------------------
-- 4. Riwayat pembatalan data salah input (SatuSehatCore::enteredInError).
--    Alasan selalu disimpan di sini, karena sebagian resource (Encounter, Composition,
--    DiagnosticReport, EpisodeOfCare, Klaim) tidak punya kolom catatan di Satu Sehat.
-- -------------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `satusehat_pembatalan` (
    `id`                BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `resource_type`     VARCHAR(50)      NOT NULL,
    `ihs_number`        VARCHAR(64)      NOT NULL,
    `no_rawat`          VARCHAR(17)      NULL,
    `alasan`            TEXT             NOT NULL,
    `alasan_di_satusehat` TINYINT(1)     NOT NULL DEFAULT 0 COMMENT '1 = alasan ikut tersimpan sebagai note',
    `berhasil`          TINYINT(1)       NOT NULL DEFAULT 0,
    `pesan`             TEXT             NULL COMMENT 'message / peringatan dari library',
    `petugas`           VARCHAR(100)     NOT NULL,
    `created_at`        TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_batal_resource` (`resource_type`, `ihs_number`),
    KEY `idx_batal_rawat` (`no_rawat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------------------
-- Pemeliharaan (jalankan berkala, mis. lewat scheduler): hapus log lebih dari 90 hari.
-- DELETE FROM `satusehat_kirim_log` WHERE `created_at` < NOW() - INTERVAL 90 DAY
--   AND `id` NOT IN (SELECT `kirim_log_id` FROM `satusehat_resource` WHERE `kirim_log_id` IS NOT NULL);
-- -------------------------------------------------------------------------------------
