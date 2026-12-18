-- Praktikum 11: tambah kolom autentikasi pada tabel users (dari Praktikum 10)
-- Jalankan di database latihan1 (pilih database latihan1 dulu di phpMyAdmin).
USE latihan1;

-- Pakai blok ini jika tabel users MASIH KOSONG.
-- Kolom email sudah UNIQUE dari latihan1.sql, jadi tidak perlu indeks baru.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- ---------------------------------------------------------------
-- Jika tabel users SUDAH berisi baris (migrasi bertahap), pakai ini
-- sebagai pengganti blok ALTER di atas:
--
-- ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL;
-- ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- (hapus akun lama yang tidak punya password: DELETE FROM users;
--  lalu daftar ulang lewat form registrasi)
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
-- ---------------------------------------------------------------

-- Pengayaan role: setelah akun admin@example.com didaftarkan lewat form,
-- jadikan admin lewat database (bukan lewat form registrasi).
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
