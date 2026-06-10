-- =====================================================================
--  CV. KRAKATAU - Sistem Pemesanan Percetakan Online
--  Database lengkap (schema + data awal)
--  Cara import:
--    1. Buka phpMyAdmin (http://localhost/phpmyadmin)
--    2. Buat / import file ini (database akan dibuat otomatis)
--  Atau via terminal:
--    mysql -u root < cv_krakatau.sql
-- =====================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `cv_krakatau`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `cv_krakatau`;

-- ---------------------------------------------------------------------
-- Tabel: users  (customer & admin)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(150) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `no_hp`      VARCHAR(25)  DEFAULT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `role`       ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun default
--   Admin    : admin@krakatau.com   / admin123
--   Customer : budi@gmail.com       / customer123
-- (hash dihasilkan dengan password_hash(..., PASSWORD_DEFAULT))
INSERT INTO `users` (`nama`, `email`, `no_hp`, `password`, `role`) VALUES
('Administrator', 'admin@krakatau.com', '08151868526',
 '$2y$10$KULkZ0XZLRwsvksIEWSnYOC1KcwrAZX87wFCy8MdVjElM71l8w1Cm', 'admin'),
('Budi Santoso', 'budi@gmail.com', '081234567890',
 '$2y$10$spqu7W7W5aTO0WbP0Kcz..8z1YSEzPN.YzUXP9LzudWhgFWH.a2ta', 'customer');

-- ---------------------------------------------------------------------
-- Tabel: produk
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `nama_produk` VARCHAR(150) NOT NULL,
  `kategori`    VARCHAR(100) NOT NULL,
  `deskripsi`   TEXT         DEFAULT NULL,
  `harga`       DECIMAL(12,2) NOT NULL DEFAULT 0,
  `gambar`      VARCHAR(255) DEFAULT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `produk` (`nama_produk`, `kategori`, `deskripsi`, `harga`, `gambar`) VALUES
('Cetak Brosur',     'Digital Printing', 'Brosur full color art paper 150gsm, cocok untuk promosi usaha.', 2500,   'assets/Images/browser.png'),
('Buku',             'Penjilidan',       'Cetak & jilid buku custom, soft/hard cover berbagai ukuran.',     35000,  'assets/Images/buku.png'),
('Kalender',         'Digital Printing', 'Kalender dinding & meja custom desain, art carton tebal.',        45000,  'assets/Images/kalender.png'),
('Kartu Nama',       'Digital Printing', 'Kartu nama 2 sisi, art carton 260gsm + laminasi doff/glossy.',    35000,  'assets/Images/kartu-nama.png'),
('Katalog',          'Digital Printing', 'Katalog produk full color, jilid lem/staples rapi.',              40000,  'assets/Images/katalog.png'),
('Map',              'Packaging',        'Map folder perusahaan custom logo, art carton 260gsm.',           4000,   'assets/Images/map.png'),
('Nota',             'Cetak Usaha',      'Nota / faktur rangkap 2-3 ply NCR, custom nomor seri.',           18000,  'assets/Images/nota.png'),
('Paper Bag',        'Packaging',        'Tas kertas custom ukuran & logo, tali handle kuat.',              5000,   'assets/Images/paper-bag.png'),
('Spanduk / Banner', 'Outdoor',          'Spanduk flexi Korea 280-340gsm, tahan luar ruangan.',             18000,  'assets/Images/spanduk.png'),
('Stempel Otomatis', 'Stempel',          'Stempel flash / otomatis berbagai ukuran, hasil tajam.',          55000,  'assets/Images/stempel.png'),
('Surat Yasin',      'Penjilidan',       'Cetak Yasin & tahlil hard/soft cover, cetak nama almarhum.',      8500,   'assets/Images/surat-yasin.png'),
('Undangan',         'Event',            'Undangan pernikahan / acara, berbagai model & finishing.',        3500,   'assets/Images/undangan.png');

-- ---------------------------------------------------------------------
-- Tabel: pesanan
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `pesanan`;
CREATE TABLE `pesanan` (
  `id`               INT(11)       NOT NULL AUTO_INCREMENT,
  `kode_pesanan`     VARCHAR(30)   NOT NULL,
  `user_id`          INT(11)       NOT NULL,
  `total_harga`      DECIMAL(12,2) NOT NULL DEFAULT 0,
  `catatan`          TEXT          DEFAULT NULL,
  `status_pesanan`   VARCHAR(40)   NOT NULL DEFAULT 'Pesanan Masuk',
  `status_pembayaran` VARCHAR(40)  NOT NULL DEFAULT 'Menunggu Pembayaran',
  `bukti_pembayaran` VARCHAR(255)  DEFAULT NULL,
  `created_at`       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_pesanan_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: detail_pesanan
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `detail_pesanan`;
CREATE TABLE `detail_pesanan` (
  `id`          INT(11)       NOT NULL AUTO_INCREMENT,
  `pesanan_id`  INT(11)       NOT NULL,
  `produk_id`   INT(11)       DEFAULT NULL,
  `nama_produk` VARCHAR(150)  NOT NULL,
  `qty`         INT(11)       NOT NULL DEFAULT 1,
  `harga`       DECIMAL(12,2) NOT NULL DEFAULT 0,
  `spesifikasi` TEXT          DEFAULT NULL,
  `file_desain` VARCHAR(255)  DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  KEY `produk_id` (`produk_id`),
  CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`)
    REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_produk` FOREIGN KEY (`produk_id`)
    REFERENCES `produk` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: tracking_pesanan
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `tracking_pesanan`;
CREATE TABLE `tracking_pesanan` (
  `id`         INT(11)     NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT(11)     NOT NULL,
  `status`     VARCHAR(40) NOT NULL,
  `keterangan` TEXT        DEFAULT NULL,
  `waktu`      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  CONSTRAINT `fk_tracking_pesanan` FOREIGN KEY (`pesanan_id`)
    REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: pembayaran
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `pembayaran`;
CREATE TABLE `pembayaran` (
  `id`                INT(11)       NOT NULL AUTO_INCREMENT,
  `pesanan_id`        INT(11)       NOT NULL,
  `metode`            VARCHAR(50)   NOT NULL,
  `jumlah`            DECIMAL(12,2) NOT NULL DEFAULT 0,
  `bukti`             VARCHAR(255)  DEFAULT NULL,
  `status_verifikasi` ENUM('Menunggu Verifikasi','Diterima','Ditolak')
                      NOT NULL DEFAULT 'Menunggu Verifikasi',
  `catatan_admin`     VARCHAR(255)  DEFAULT NULL,
  `created_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`)
    REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: rekening  (rekening tujuan transfer, dikelola admin)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `rekening`;
CREATE TABLE `rekening` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `bank`       VARCHAR(50)  NOT NULL,
  `no_rekening` VARCHAR(50) NOT NULL,
  `atas_nama`  VARCHAR(150) NOT NULL,
  `aktif`      TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rekening` (`bank`, `no_rekening`, `atas_nama`, `aktif`) VALUES
('BCA',     '1234567890', 'CV. Krakatau', 1),
('BRI',     '0987654321', 'CV. Krakatau', 1),
('Mandiri', '1122334455', 'CV. Krakatau', 1),
('BNI',     '5566778899', 'CV. Krakatau', 1);

-- ---------------------------------------------------------------------
-- Tabel: testimoni  (sistem lama, ditambah created_at + status)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `testimoni`;
CREATE TABLE `testimoni` (
  `id`         INT(11)     NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(150) NOT NULL,
  `komentar`   TEXT        NOT NULL,
  `rating`     TINYINT(1)  NOT NULL DEFAULT 5,
  `status`     ENUM('tampil','sembunyi') NOT NULL DEFAULT 'tampil',
  `created_at` DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimoni` (`nama`, `komentar`, `rating`, `status`) VALUES
('Andi Wijaya', 'Hasil cetaknya rapi dan warnanya tajam. Pengerjaan cepat, sangat memuaskan!', 5, 'tampil'),
('Siti Rahma',  'Pesan spanduk untuk acara, jadinya bagus banget dan tepat waktu. Recommended!', 5, 'tampil'),
('Rudi Hartono','Pelayanan ramah, harga bersaing. Sudah langganan cetak nota di sini.', 4, 'tampil');
