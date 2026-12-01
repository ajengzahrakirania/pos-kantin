-- ============================================================
-- database_pos_kantin.sql
-- Sistem POS & Inventaris Toko / Kantin Digital  (7 tabel, InnoDB)
-- Cara pakai: phpMyAdmin > tab SQL > tempel semua isi file ini > Go
-- ============================================================
CREATE DATABASE IF NOT EXISTS db_pos_kantin CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_pos_kantin;

-- 1. users
CREATE TABLE users (
  id_user      INT(11)      NOT NULL AUTO_INCREMENT,
  nama_lengkap VARCHAR(100) NOT NULL,
  username     VARCHAR(50)  NOT NULL,
  password     VARCHAR(255) NOT NULL,
  role         ENUM('admin','kasir') NOT NULL,
  created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_user),
  UNIQUE KEY uq_username (username)
) ENGINE=InnoDB;

-- 2. kategori
CREATE TABLE kategori (
  id_kategori   INT(11)     NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(50) NOT NULL,
  PRIMARY KEY (id_kategori)
) ENGINE=InnoDB;

-- 3. supplier
CREATE TABLE supplier (
  id_supplier   INT(11)      NOT NULL AUTO_INCREMENT,
  nama_supplier VARCHAR(100) NOT NULL,
  no_telp       VARCHAR(15)  DEFAULT NULL,
  alamat        TEXT,
  PRIMARY KEY (id_supplier)
) ENGINE=InnoDB;

-- 4. produk
CREATE TABLE produk (
  id_produk    INT(11)       NOT NULL AUTO_INCREMENT,
  id_kategori  INT(11)       NOT NULL,
  kode_produk  VARCHAR(20)   NOT NULL,
  nama_produk  VARCHAR(100)  NOT NULL,
  harga_beli   DECIMAL(12,2) NOT NULL DEFAULT 0,
  harga_jual   DECIMAL(12,2) NOT NULL DEFAULT 0,
  stok         INT(11)       NOT NULL DEFAULT 0,
  stok_minimum INT(11)       NOT NULL DEFAULT 5,
  satuan       VARCHAR(20)   NOT NULL,
  PRIMARY KEY (id_produk),
  UNIQUE KEY uq_kode_produk (kode_produk),
  CONSTRAINT fk_produk_kategori FOREIGN KEY (id_kategori) REFERENCES kategori (id_kategori)
) ENGINE=InnoDB;

-- 5. barang_masuk
CREATE TABLE barang_masuk (
  id_masuk      INT(11)       NOT NULL AUTO_INCREMENT,
  id_produk     INT(11)       NOT NULL,
  id_supplier   INT(11)       NOT NULL,
  id_user       INT(11)       NOT NULL,
  jumlah        INT(11)       NOT NULL,
  harga_beli    DECIMAL(12,2) NOT NULL,
  tanggal_masuk DATE          NOT NULL,
  PRIMARY KEY (id_masuk),
  CONSTRAINT fk_masuk_produk   FOREIGN KEY (id_produk)   REFERENCES produk (id_produk),
  CONSTRAINT fk_masuk_supplier FOREIGN KEY (id_supplier) REFERENCES supplier (id_supplier),
  CONSTRAINT fk_masuk_user     FOREIGN KEY (id_user)     REFERENCES users (id_user)
) ENGINE=InnoDB;

-- 6. transaksi
CREATE TABLE transaksi (
  id_transaksi INT(11)       NOT NULL AUTO_INCREMENT,
  id_user      INT(11)       NOT NULL,
  no_invoice   VARCHAR(25)   NOT NULL,
  tanggal      DATETIME      NOT NULL,
  total_harga  DECIMAL(12,2) NOT NULL,
  bayar        DECIMAL(12,2) NOT NULL,
  kembalian    DECIMAL(12,2) NOT NULL,
  metode_bayar ENUM('tunai','qris','transfer') NOT NULL DEFAULT 'tunai',
  PRIMARY KEY (id_transaksi),
  UNIQUE KEY uq_no_invoice (no_invoice),
  CONSTRAINT fk_transaksi_user FOREIGN KEY (id_user) REFERENCES users (id_user)
) ENGINE=InnoDB;

-- 7. detail_transaksi
CREATE TABLE detail_transaksi (
  id_detail    INT(11)       NOT NULL AUTO_INCREMENT,
  id_transaksi INT(11)       NOT NULL,
  id_produk    INT(11)       NOT NULL,
  jumlah       INT(11)       NOT NULL,
  harga_satuan DECIMAL(12,2) NOT NULL,
  subtotal     DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id_detail),
  CONSTRAINT fk_detail_transaksi FOREIGN KEY (id_transaksi) REFERENCES transaksi (id_transaksi),
  CONSTRAINT fk_detail_produk    FOREIGN KEY (id_produk)    REFERENCES produk (id_produk)
) ENGINE=InnoDB;

-- Data awal: 4 kategori (akun dibuat lewat setup_akun.php supaya password ter-hash bcrypt)
INSERT INTO kategori (nama_kategori) VALUES ('Makanan'), ('Minuman'), ('Snack'), ('Lainnya');
