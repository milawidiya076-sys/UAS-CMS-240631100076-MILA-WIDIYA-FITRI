-- =========================================================
-- Database : db_pengeluaran
-- Aplikasi : Jurnal Saku Widiya — Pencatatan Pengeluaran Mahasiswa
-- Catatan  : Semua data di bawah adalah DATA CONTOH (dummy).
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_pengeluaran
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_pengeluaran;

DROP TABLE IF EXISTS pengeluaran;

CREATE TABLE pengeluaran (
  id_pengeluaran INT UNSIGNED NOT NULL AUTO_INCREMENT,
  tanggal        DATE         NOT NULL,
  kategori       VARCHAR(50)  NOT NULL,
  keterangan     VARCHAR(255) NOT NULL,
  nominal        INT UNSIGNED NOT NULL,
  created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     TIMESTAMP    NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pengeluaran),
  KEY idx_tanggal (tanggal),
  KEY idx_kategori (kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO pengeluaran (tanggal, kategori, keterangan, nominal) VALUES
('2026-11-03', 'Kos & Tagihan',  'Bayar kos bulan November',              650000),
('2026-11-05', 'Makan & Minum',  'Nasi campur kantin kampus',               15000),
('2026-11-08', 'Akademik',       'Fotokopi modul Pemrograman CMS',          22000),
('2026-11-12', 'Transportasi',   'Bensin motor seminggu',                   40000),
('2026-11-18', 'Hiburan',        'Nonton film bareng teman',                45000),
('2026-11-25', 'Makan & Minum',  'Belanja bahan masak mingguan',            85000),
('2026-12-01', 'Kos & Tagihan',  'Bayar kos bulan Desember',               650000),
('2026-12-02', 'Kos & Tagihan',  'Isi pulsa dan paket data',                75000),
('2026-12-03', 'Makan & Minum',  'Sarapan bubur ayam',                      12000),
('2026-12-04', 'Akademik',       'Print laporan praktikum',                 18000),
('2026-12-06', 'Transportasi',   'Bensin motor ke Bangkalan',               35000),
('2026-12-08', 'Makan & Minum',  'Kopi dan camilan saat kerja kelompok',    28000),
('2026-12-09', 'Akademik',       'Beli buku catatan dan pulpen',            32000),
('2026-12-10', 'Hiburan',        'Langganan musik streaming',               55000),
('2026-12-11', 'Lainnya',        'Patungan hadiah ulang tahun teman',       30000);
