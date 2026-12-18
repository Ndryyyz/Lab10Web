CREATE DATABASE IF NOT EXISTS latihan1;
USE latihan1;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang  INT AUTO_INCREMENT PRIMARY KEY,
    kategori   VARCHAR(30)  NOT NULL,
    nama       VARCHAR(100) NOT NULL,
    harga_beli INT NOT NULL DEFAULT 0,
    harga_jual INT NOT NULL DEFAULT 0,
    stok       INT NOT NULL DEFAULT 0
);

-- Tabel untuk latihan class Database (contoh users)
CREATE TABLE IF NOT EXISTS users (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

INSERT INTO data_barang (kategori, nama, harga_beli, harga_jual, stok) VALUES
('Komputer',   'Flash Disk 32GB', 45000,  60000,  25),
('Elektronik', 'Mouse Wireless',  70000,  95000,  15),
('Komputer',   'Keyboard USB',    85000,  120000, 10);
