
# Lab10Web - Praktikum 10 dan 11: PHP OOP, Framework Modular, serta Autentikasi dan Manajemen Sesi

| | |
|---|---|
| **Nama** | Muhamad Prasetyo Andri Wibowo |
| **NIM** | 312510181 |
| **Kelas** | I251B |
| **Program Studi** | Teknik Informatika, Universitas Pelita Bangsa |
| **Mata Kuliah** | Pemrograman Web |

## 1. Deskripsi Project

Project ini merupakan hasil Praktikum 10 dan Praktikum 11 Pemrograman Web. Praktikum 10 membahas PHP OOP, class Mobil, class Mahasiswa, class library Form dan Database, serta integrasi CRUD data barang ke dalam aplikasi modular.

Praktikum 11 merupakan pengembangan dari project sebelumnya dengan menambahkan fitur autentikasi pengguna, seperti registrasi, login, logout, session, dashboard, profil, dan pembatasan akses berdasarkan role pengguna.

## 2. Kebutuhan Perangkat

- PHP 8.x dan Apache (XAMPP/Laragon).
- MySQL/MariaDB.
- Browser dan Visual Studio Code.
- Git.

## 3. Instalasi

1. Clone repository ini.
2. Salin folder `lab10_php_oop` ke `htdocs` (XAMPP) atau `www` (Laragon).
3. Nyalakan Apache dan MySQL.
4. Buka phpMyAdmin, kemudian impor file `lab10_php_oop/sql/latihan1.sql`.
5. Impor juga file `lab10_php_oop/sql/praktikum11.sql`.
6. Pastikan `AllowOverride All` aktif agar `.htaccess` dapat berjalan.
7. Buka alamat `http://localhost/lab10_php_oop/`.

## 4. Konfigurasi Database

Pengaturan koneksi database terdapat di file `lab10_php_oop/config.php`.

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan1",
    "base_url" => "/lab10_php_oop",
];
```

Jika nama folder project berubah, sesuaikan nilai `base_url` pada `config.php` dan `RewriteBase` pada `.htaccess`.

## 5. Struktur Folder

```text
Lab10Web/
├── README.md
└── lab10_php_oop/
    ├── .htaccess
    ├── config.php
    ├── index.php
    ├── mobil.php
    ├── mahasiswa.php
    ├── form_input.php
    ├── test_koneksi.php
    ├── class/
    │   ├── Form.php
    │   ├── Database.php
    │   └── Auth.php
    ├── module/
    │   ├── barang/
    │   │   ├── index.php
    │   │   ├── tambah.php
    │   │   ├── ubah.php
    │   │   └── hapus.php
    │   ├── auth/
    │   │   ├── register.php
    │   │   ├── login.php
    │   │   └── logout.php
    │   ├── dashboard/
    │   │   └── index.php
    │   ├── profil/
    │   │   └── index.php
    │   └── admin/
    │       └── kelola.php
    ├── template/
    │   ├── header.php
    │   ├── sidebar.php
    │   └── footer.php
    └── sql/
        ├── latihan1.sql
        └── praktikum11.sql
```

## 6. Daftar Route Praktikum 10

| URL | File | Keterangan |
|---|---|---|
| `/lab10_php_oop/` | `module/barang/index.php` | Halaman utama |
| `/barang/index` | `module/barang/index.php` | Daftar barang |
| `/barang/tambah` | `module/barang/tambah.php` | Tambah barang |
| `/barang/ubah?id=1` | `module/barang/ubah.php` | Ubah barang |
| `/barang/hapus` | `module/barang/hapus.php` | Hapus barang |

Route yang tidak terdaftar akan menampilkan halaman 404.

## 7. Langkah Pengujian Praktikum 10

1. Buka `http://localhost/lab10_php_oop/mobil.php`.
2. Buka `http://localhost/lab10_php_oop/mahasiswa.php`.
3. Buka `http://localhost/lab10_php_oop/form_input.php`.
4. Buka `http://localhost/lab10_php_oop/test_koneksi.php`.
5. Buka halaman `/lab10_php_oop/barang/index`.
6. Coba menambah, mengubah, dan menghapus data barang.
7. Uji input dengan tanda kutip.
8. Uji validasi dengan memasukkan data yang tidak sesuai.
9. Pastikan route yang tidak terdaftar menampilkan halaman 404.

## 8. Screenshot Praktikum 10

### Class Mobil

![Kode class Mobil](screenshot/01a-class-mobil-kode.png)

![Hasil mobil.php](screenshot/01b-class-mobil-hasil.png)

### Class Form

![Kode class Form](screenshot/02a-class-form-kode.png)

![Penggunaan Form](screenshot/02b-penggunaan-form.png)

### Koneksi Database

![Kode class Database](screenshot/03b-class-database-kode.png)

![Koneksi berhasil](screenshot/03-koneksi-database.png)

### Struktur Direktori

![Struktur direktori](screenshot/04-struktur-direktori.png)

### Template

![Header](screenshot/05a-template-header.png)

![Sidebar](screenshot/05b-template-sidebar.png)

![Footer](screenshot/05c-template-footer.png)

![Tampilan template](screenshot/05d-template-tampilan-halaman.png)

### Routing

![Routing index](screenshot/06a-routing-index-php.png)

![Htaccess](screenshot/06b-routing-htaccess.png)

![Route barang](screenshot/06c-route-barang-index.png)

![Route tambah](screenshot/06d-route-barang-tambah.png)

![Route 404](screenshot/06e-route-404.png)

### Hasil Pengujian CRUD

![Tambah berhasil](screenshot/07a-crud-tambah-berhasil.png)

![Form ubah](screenshot/07b-crud-form-ubah.png)

![Ubah berhasil](screenshot/07c-crud-ubah-berhasil.png)

![Hapus berhasil](screenshot/07d-crud-hapus-berhasil.png)

## 9. Kendala dan Solusi Praktikum 10

| Kendala | Solusi |
|---|---|
| URL menampilkan 404 | Mengaktifkan `mod_rewrite` dan `AllowOverride All`. |
| Error headers already sent | Menggunakan `ob_start()` dan `ob_end_flush()`. |
| Risiko SQL injection | Menggunakan prepared statement. |
| CSS tidak tampil | Memperbaiki penggunaan `BASE_URL`. |
| Data hilang saat validasi gagal | Mempertahankan nilai input sebelumnya. |

## 10. Jawaban Pertanyaan Pemahaman Praktikum 10

**1. Apa perbedaan class dan object?**

Class merupakan cetak biru untuk membuat object. Object adalah hasil nyata dari class yang memiliki data dan perilaku sendiri.

**2. Apa fungsi constructor?**

Constructor digunakan untuk memberikan nilai awal pada object ketika object dibuat menggunakan `new`.

**3. Apa perbedaan public, private, dan protected?**

Public dapat diakses dari mana saja, private hanya dari dalam class, sedangkan protected dapat diakses dari class itu sendiri dan turunannya.

**4. Apa fungsi `$this`?**

`$this` digunakan untuk mengakses property atau method milik object yang sedang berjalan.

**5. Mengapa class library tidak langsung menampilkan halaman?**

Karena class library hanya berisi deklarasi fungsi dan property. Output baru muncul ketika method dipanggil.

**6. Bagaimana cara menggunakan class Form?**

File Form dimuat menggunakan `require_once`, kemudian object dibuat, field ditambahkan, dan form ditampilkan melalui method `displayForm()`.

**7. Apa tanggung jawab class Database?**

Class Database bertanggung jawab mengatur koneksi database serta operasi tambah, tampil, ubah, dan hapus data.

**8. Mengapa konfigurasi database dipisahkan?**

Agar pengaturan koneksi lebih mudah diubah tanpa harus mengedit class Database.

**9. Apa perbedaan module dan template?**

Module berisi fitur atau halaman aplikasi, sedangkan template berisi kerangka tampilan seperti header, sidebar, dan footer.

**10. Apa fungsi index.php sebagai front controller?**

`index.php` menjadi pintu utama yang mengatur request, routing, dan pemanggilan module.

**11. Bagaimana .htaccess bekerja?**

`.htaccess` mengatur URL agar request diarahkan ke `index.php` melalui URL rewriting.

**12. Mengapa router menggunakan whitelist?**

Agar hanya halaman yang sudah terdaftar yang dapat diakses dan mencegah pemanggilan file sembarangan.

**13. Apa itu SQL injection?**

SQL injection merupakan serangan dengan memasukkan perintah SQL melalui input pengguna. Pencegahannya dapat dilakukan dengan prepared statement.

**14. Bagaimana alur request browser?**

Browser mengirim request, Apache meneruskannya melalui `.htaccess`, kemudian `index.php` memproses route dan memanggil module yang sesuai.

---

# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Praktikum 11 merupakan pengembangan dari project Praktikum 10. Pada praktikum ini ditambahkan fitur registrasi, login, logout, session, dashboard, profil, serta pembatasan akses berdasarkan role pengguna.

## 11. Perubahan Skema Tabel Users

Jalankan file `lab10_php_oop/sql/praktikum11.sql` melalui phpMyAdmin pada database `latihan1`.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, AUTO_INCREMENT, PK | Primary key |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(120), UNIQUE | Email login |
| `password_hash` | VARCHAR(255) | Password yang sudah di-hash |
| `role` | VARCHAR(20) | Role user atau admin |

Password disimpan menggunakan `password_hash()`, bukan dalam bentuk teks biasa.

## 12. Daftar Route Praktikum 11

| URL | Akses | Keterangan |
|---|---|---|
| `/barang/index` | Publik | Daftar barang |
| `/barang/tambah` | Wajib login | Tambah barang |
| `/barang/ubah` | Wajib login | Ubah barang |
| `/barang/hapus` | Wajib login | Hapus barang |
| `/auth/register` | Publik | Registrasi |
| `/auth/login` | Publik | Login |
| `/auth/logout` | Publik | Logout |
| `/dashboard/index` | Wajib login | Dashboard pengguna |
| `/profil/index` | Wajib login | Profil pengguna |
| `/admin/kelola` | Admin | Halaman pengelolaan admin |

Route yang tidak terdaftar akan menampilkan halaman 404.

## 13. Akun Pengujian

Akun pengguna dibuat melalui halaman registrasi.

| Email | Role | Cara membuat |
|---|---|---|
| `user@example.com` | user | Melalui form registrasi |
| `admin@example.com` | admin | Registrasi kemudian ubah role melalui database |

Untuk memberikan role admin, jalankan query berikut di phpMyAdmin:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'admin@example.com';
```

## 14. Langkah Menjalankan Praktikum 11

1. Pastikan Apache dan MySQL aktif.
2. Pastikan Praktikum 10 sudah berjalan.
3. Impor file `praktikum11.sql` melalui phpMyAdmin.
4. Buka `http://localhost/lab10_php_oop/auth/register`.
5. Buat akun pengguna.
6. Login melalui halaman `/auth/login`.
7. Setelah berhasil login, pengguna akan diarahkan ke dashboard.

## 15. Skenario Pengujian Praktikum 11

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Membuka halaman registrasi | Form registrasi tampil |
| 2 | Registrasi dengan data kosong | Validasi menolak |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak |
| 4 | Menggunakan email yang sudah terdaftar | Muncul pesan email sudah digunakan |
| 5 | Registrasi berhasil | Data tersimpan dalam database |
| 6 | Login dengan password salah | Login ditolak |
| 7 | Login dengan data benar | Dashboard terbuka |
| 8 | Membuka dashboard tanpa login | Dialihkan ke halaman login |
| 9 | Refresh dashboard | Session tetap aktif |
| 10 | Logout | Session berakhir |
| 11 | Membuka route yang tidak tersedia | Halaman 404 |
| 12 | User membuka halaman admin | Akses ditolak dengan status 403 |

Kolom hasil pengujian dapat diisi sesuai hasil percobaan pada komputer masing-masing.

## 16. Fitur Keamanan

- Password disimpan menggunakan `password_hash()`.
- Password diperiksa menggunakan `password_verify()`.
- Query database menggunakan prepared statement.
- Session dimulai menggunakan `session_start()`.
- Session ID diperbarui setelah login menggunakan `session_regenerate_id(true)`.
- Halaman tertentu hanya dapat diakses setelah login.
- Hak akses dibedakan berdasarkan role user dan admin.
- Output pengguna diamankan menggunakan `htmlspecialchars()`.
- Pesan login gagal dibuat secara umum untuk menjaga keamanan informasi.

## 17. Kendala dan Solusi Praktikum 11

| Kendala | Solusi |
|---|---|
| Perbedaan nama modul dengan contoh praktikum | Menyesuaikan route dengan modul barang yang digunakan. |
| Error headers already sent | Menggunakan output buffering dan mengatur pemeriksaan autentikasi sebelum template ditampilkan. |
| Tabel users sudah memiliki UNIQUE pada email | Tidak menambahkan indeks email yang sama lagi. |
| Pembatasan halaman berdasarkan login | Menggunakan pemeriksaan session pada router. |
| Pembatasan halaman admin | Memeriksa role pengguna sebelum mengakses halaman admin. |

## 18. Jawaban Pertanyaan Pemahaman Praktikum 11

Jawaban lengkap pertanyaan pemahaman Praktikum 11 terdapat pada file laporan `Laporan_Praktikum11_312510181.docx`.

## 19. Screenshot Praktikum 11

Letakkan screenshot hasil pengerjaan di dalam folder `screenshot/`.

Daftar screenshot yang digunakan:

1. `11a-struktur-direktori.png`
2. `11b-registrasi.png`
3. `11c-hash-password-database.png`
4. `11d-login.png`
5. `11e-dashboard.png`
6. `11f-logout.png`
7. `11g-akses-tanpa-login.png`
8. `11h-role-403.png`
9. `11i-role-admin.png`

---

## Kesimpulan

Melalui Praktikum 10, saya mempelajari penerapan konsep PHP OOP, penggunaan class library, pengelolaan database, serta pembuatan aplikasi modular dengan sistem routing.

Pada Praktikum 11, project dikembangkan dengan menambahkan sistem autentikasi dan manajemen session. Dengan adanya fitur tersebut, aplikasi dapat membedakan hak akses pengguna berdasarkan status login dan role masing-masing.

---

## Praktikum 12 - Integrasi API dan Web Dinamis

Pengembangan lanjutan Lab10Web (Praktikum 10 dan 11): REST API data barang + Fetch/AJAX.

### Struktur tambahan
```
lab10_php_oop/
├── api/barang.php               [BARU] endpoint REST (JSON)
├── assets/js/barang-api.js      [BARU] Fetch GET dan POST
└── module/barang/api-demo.php   [BARU] halaman demo (route barang/api-demo)
```

### Endpoint
Base URL: `http://localhost/lab10_php_oop/api/barang.php`

| Method | URL | Auth | Keterangan | Status |
|---|---|---|---|---|
| GET | /api/barang.php | Tidak | Daftar barang | 200 |
| POST | /api/barang.php | Login + CSRF | Tambah barang | 201, 400, 401, 403 |
| PUT/PATCH | /api/barang.php?id=5 | Login + CSRF | Ubah barang | 200, 400, 401, 403, 404 |
| DELETE | /api/barang.php?id=5 | Login + CSRF | Hapus barang | 200, 400, 401, 403, 404 |
| lainnya | - | - | Ditolak | 405 |

### Format request/response
POST/PUT (header `Content-Type: application/json` dan `X-CSRF-Token`):
```json
{"nama": "Mouse", "kategori": "Elektronik", "harga_beli": 70000, "harga_jual": 95000, "stok": 15}
```
Respons GET:
```json
{"success": true, "data": [{"id_barang": 1, "kategori": "Komputer", "nama": "Flash Disk 32GB", "harga_beli": 45000, "harga_jual": 60000, "stok": 25}], "login": false}
```
Respons error: `{"success": false, "message": "Nama wajib diisi dan kategori harus valid"}`

### Autentikasi dan keamanan
- Endpoint tulis memakai session login Praktikum 11; tanpa login dijawab 401 dalam JSON (bukan redirect).
- Token CSRF dikirim oleh GET untuk pengguna yang login dan wajib ada di header `X-CSRF-Token` (salah -> 403).
- Validasi di server, prepared statement lewat class Database, pesan error umum (detail hanya di error_log), dan tampilan frontend memakai `textContent`.
- CRUD, routing, dan autentikasi Praktikum 10-11 tidak diubah (hanya menambah satu route dan satu menu).

### Cara menjalankan
1. Jalankan Apache dan MySQL, import `sql/latihan1.sql` dan `sql/praktikum11.sql`.
2. Buka `http://localhost/lab10_php_oop/`, login, lalu buka menu "Demo API (Fetch)".
3. Uji JSON di `http://localhost/lab10_php_oop/api/barang.php` dan DevTools -> Network.
