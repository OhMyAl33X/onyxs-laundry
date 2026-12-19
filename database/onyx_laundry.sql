
-- ============================================
-- DATABASE: ONYX'S LAUNDRY
-- Berdasarkan SDD BAB IV bagian 4.3 dan 4.4
-- ============================================

CREATE DATABASE IF NOT EXISTS onyx_laundry
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE onyx_laundry;


-- ============================================
-- 1. TABEL PENGGUNA
-- ============================================

CREATE TABLE pengguna (
    id_pengguna VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    peran VARCHAR(20) NOT NULL
) ENGINE=InnoDB;


-- ============================================
-- 2. TABEL PELANGGAN
-- ============================================

CREATE TABLE pelanggan (
    id_pengguna VARCHAR(20) PRIMARY KEY,
    no_kontak VARCHAR(20) NOT NULL,
    alamat TEXT,

    CONSTRAINT fk_pelanggan_pengguna
        FOREIGN KEY (id_pengguna)
        REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;


-- ============================================
-- 3. TABEL LAYANAN
-- ============================================

CREATE TABLE layanan (
    id_layanan VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(80) NOT NULL,
    harga DECIMAL(12,2) NOT NULL CHECK (harga >= 0),
    durasi_standar INT NOT NULL CHECK (durasi_standar > 0),
    satuan VARCHAR(10) NOT NULL,
    aktif BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;


-- ============================================
-- 4. TABEL PESANAN
-- ============================================

CREATE TABLE pesanan (
    id_pesanan VARCHAR(20) PRIMARY KEY,
    kode_pesanan VARCHAR(30) NOT NULL UNIQUE,
    id_pelanggan VARCHAR(20) NOT NULL,
    tanggal_pesan DATETIME NOT NULL,
    estimasi_selesai DATETIME NULL,
    total_biaya DECIMAL(12,2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
    status_bayar VARCHAR(20) NOT NULL DEFAULT 'Belum Dibayar',

    CONSTRAINT fk_pesanan_pelanggan
        FOREIGN KEY (id_pelanggan)
        REFERENCES pelanggan(id_pengguna)
) ENGINE=InnoDB;


-- ============================================
-- 5. TABEL DETAIL PESANAN
-- ============================================

CREATE TABLE detail_pesanan (
    id_detail VARCHAR(20) PRIMARY KEY,
    id_pesanan VARCHAR(20) NOT NULL,
    id_layanan VARCHAR(20) NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL CHECK (jumlah > 0),
    satuan VARCHAR(10) NOT NULL,
    harga_saat_pesan DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    CONSTRAINT fk_detail_pesanan
        FOREIGN KEY (id_pesanan)
        REFERENCES pesanan(id_pesanan),

    CONSTRAINT fk_detail_layanan
        FOREIGN KEY (id_layanan)
        REFERENCES layanan(id_layanan)
) ENGINE=InnoDB;


-- ============================================
-- 6. TABEL PEMBAYARAN
-- ============================================

CREATE TABLE pembayaran (
    id_pembayaran VARCHAR(20) PRIMARY KEY,
    id_pesanan VARCHAR(20) NOT NULL,
    nominal DECIMAL(12,2) NOT NULL CHECK (nominal > 0),
    waktu_bayar DATETIME NOT NULL,
    status VARCHAR(20) NOT NULL,

    CONSTRAINT fk_pembayaran_pesanan
        FOREIGN KEY (id_pesanan)
        REFERENCES pesanan(id_pesanan)
) ENGINE=InnoDB;


-- ============================================
-- 7. TABEL RIWAYAT STATUS
-- ============================================

CREATE TABLE riwayat_status (
    id_riwayat VARCHAR(20) PRIMARY KEY,
    id_pesanan VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL,
    waktu_ubah DATETIME NOT NULL,
    catatan TEXT,

    CONSTRAINT fk_riwayat_pesanan
        FOREIGN KEY (id_pesanan)
        REFERENCES pesanan(id_pesanan)
) ENGINE=InnoDB;


-- ============================================
-- 8. TABEL NOTIFIKASI
-- ============================================

CREATE TABLE notifikasi (
    id_notifikasi VARCHAR(20) PRIMARY KEY,
    id_pesanan VARCHAR(20) NOT NULL,
    id_pelanggan VARCHAR(20) NOT NULL,
    isi TEXT NOT NULL,
    waktu_kirim DATETIME NULL,
    status_kirim VARCHAR(20) NOT NULL,

    CONSTRAINT fk_notifikasi_pesanan
        FOREIGN KEY (id_pesanan)
        REFERENCES pesanan(id_pesanan),

    CONSTRAINT fk_notifikasi_pelanggan
        FOREIGN KEY (id_pelanggan)
        REFERENCES pelanggan(id_pengguna)
) ENGINE=InnoDB;


-- ============================================
-- 9. TABEL KOMPLAIN
-- ============================================

CREATE TABLE komplain (
    id_komplain VARCHAR(20) PRIMARY KEY,
    id_pelanggan VARCHAR(20) NOT NULL,
    id_pesanan VARCHAR(20) NULL,
    isi TEXT NOT NULL,
    waktu_pengajuan DATETIME NOT NULL,
    status_penanganan VARCHAR(20) NOT NULL DEFAULT 'Diajukan',

    CONSTRAINT fk_komplain_pelanggan
        FOREIGN KEY (id_pelanggan)
        REFERENCES pelanggan(id_pengguna),

    CONSTRAINT fk_komplain_pesanan
        FOREIGN KEY (id_pesanan)
        REFERENCES pesanan(id_pesanan)
) ENGINE=InnoDB;


-- ============================================
-- SELESAI MEMBUAT DATABASE DAN 9 TABEL
-- ============================================
