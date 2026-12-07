# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

| | |
|---|---|
| **Nama** | Muhamad Prasetyo Andri Wibowo |
| **NIM** | 312510181 |
| **Kelas** | I251B |
| **Program Studi** | Teknik Informatika, Universitas Pelita Bangsa |
| **Mata Kuliah** | Pemrograman Web |

## 1. Deskripsi Project

Project ini adalah hasil Praktikum 10 Pemrograman Web. Isinya latihan PHP OOP (class `Mobil`, class `Mahasiswa`), dua class library (`Form` dan `Database`), dan integrasi CRUD **data barang** dari praktikum sebelumnya ke dalam kerangka aplikasi modular: ada front controller (`index.php`), routing dengan whitelist, template header/sidebar/footer, modul `barang`, dan URL rewrite lewat `.htaccess`.

## 2. Kebutuhan Perangkat

- PHP 8.x dan Apache (XAMPP/Laragon), modul `mod_rewrite` aktif
- MySQL/MariaDB
- Browser dan Visual Studio Code
- Git

## 3. Instalasi

1. Clone repository ini, lalu salin folder `lab10_php_oop` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin, lalu impor file `lab10_php_oop/sql/latihan1.sql` (membuat database `latihan1`, tabel `data_barang` dan `users`, serta data contoh).
4. Pastikan `AllowOverride All` aktif untuk folder htdocs agar `.htaccess` terbaca.
5. Buka `http://localhost/lab10_php_oop/`.

## 4. Konfigurasi Database

Semua pengaturan koneksi ada di `lab10_php_oop/config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan1",
    "base_url" => "/lab10_php_oop",
];
```

Kalau nama folder project berbeda, ubah `base_url` di `config.php` dan `RewriteBase` di `.htaccess`.

## 5. Struktur Folder

```
Lab10Web/
├── README.md
└── lab10_php_oop/
    ├── .htaccess
    ├── config.php
    ├── index.php            (front controller / router)
    ├── mobil.php            (latihan class Mobil)
    ├── mahasiswa.php        (Latihan 1)
    ├── form_input.php       (Latihan 2, semua tipe field)
    ├── test_koneksi.php     (Latihan 3, uji koneksi)
    ├── class/
    │   ├── Form.php
    │   └── Database.php
    ├── module/
    │   └── barang/
    │       ├── index.php
    │       ├── tambah.php
    │       ├── ubah.php
    │       └── hapus.php
    ├── template/
    │   ├── header.php
    │   ├── sidebar.php
    │   └── footer.php
    └── sql/
        └── latihan1.sql
```

## 6. Daftar Route

| URL | File | Keterangan |
|---|---|---|
| `/lab10_php_oop/` | `module/barang/index.php` | Default, daftar barang |
| `/lab10_php_oop/barang/index` | `module/barang/index.php` | Daftar barang |
| `/lab10_php_oop/barang/tambah` | `module/barang/tambah.php` | Form tambah barang |
| `/lab10_php_oop/barang/ubah?id=1` | `module/barang/ubah.php` | Form ubah barang |
| `/lab10_php_oop/barang/hapus` | `module/barang/hapus.php` | Hapus barang (hanya POST dari tombol Hapus) |
| route lain | - | Menampilkan halaman 404 |

## 7. Langkah Pengujian

1. `http://localhost/lab10_php_oop/mobil.php` lalu cek output tiga blok mobil (perubahan warna `$mobilA` tidak mengubah `$mobilB`).
2. `http://localhost/lab10_php_oop/mahasiswa.php` lalu cek tiga object mahasiswa yang independen.
3. `http://localhost/lab10_php_oop/form_input.php` lalu isi semua jenis input (termasuk beberapa checkbox) dan kirim.
4. `http://localhost/lab10_php_oop/test_koneksi.php` dan pastikan muncul "Koneksi database berhasil."
5. Buka `/lab10_php_oop/barang/index` dan pastikan daftar barang tampil.
6. Tambah barang, ubah barang, lalu hapus barang. Setiap operasi harus kembali ke daftar dengan pesan berhasil.
7. Uji input dengan tanda kutip, misalnya nama `Kabel "Premium" O'Neil`. Data harus tersimpan dan tampil apa adanya.
8. Kosongkan nama atau isi harga dengan huruf, lalu pastikan muncul pesan error dan isian tidak hilang.
9. Buka `/lab10_php_oop/admin/rahasia` dan pastikan tampil **404**.

## 8. Screenshot

### Class Mobil
![Kode class Mobil](screenshot/01a-class-mobil-kode.png)
![Hasil mobil.php](screenshot/01b-class-mobil-hasil.png)

### Class Form dan penggunaannya
![Kode class Form](screenshot/02a-class-form-kode.png)
![Penggunaan Form](screenshot/02b-penggunaan-form.png)

### Koneksi Database
![Kode class Database](screenshot/03b-class-database-kode.png)
![Koneksi berhasil](screenshot/03-koneksi-database.png)

### Struktur Direktori
![Struktur direktori](screenshot/04-struktur-direktori.png)

### Template
![header.php](screenshot/05a-template-header.png)
![sidebar.php](screenshot/05b-template-sidebar.png)
![footer.php](screenshot/05c-template-footer.png)
![Tampilan halaman dengan template](screenshot/05d-template-tampilan-halaman.png)

### Routing
![index.php (router)](screenshot/06a-routing-index-php.png)
![.htaccess](screenshot/06b-routing-htaccess.png)
![/barang/index](screenshot/06c-route-barang-index.png)
![/barang/tambah](screenshot/06d-route-barang-tambah.png)
![404](screenshot/06e-route-404.png)

### Hasil Pengujian CRUD
![Tambah berhasil](screenshot/07a-crud-tambah-berhasil.png)
![Form ubah](screenshot/07b-crud-form-ubah.png)
![Ubah berhasil](screenshot/07c-crud-ubah-berhasil.png)
![Hapus berhasil](screenshot/07d-crud-hapus-berhasil.png)

## 9. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| URL `/barang/index` memunculkan 404 bawaan Apache | `mod_rewrite` dan `AllowOverride All` belum aktif, lalu saya aktifkan dan restart Apache. `RewriteBase` juga disamakan dengan nama folder. |
| `header("Location: ...")` error "headers already sent" | Template header sudah mencetak HTML sebelum modul dijalankan. Solusinya `ob_start()` di awal `index.php` dan `ob_end_flush()` di akhir. |
| Risiko SQL injection pada class Database | Semua nilai input memakai prepared statement. Nama tabel dibatasi whitelist dan nama kolom dicek dengan regex karena tidak bisa diparameterkan. |
| Link CSS/aset tidak tampil karena URL berubah jadi `/barang/index` | CSS saya taruh langsung di `template/header.php` dan semua link memakai `BASE_URL` dari `config.php`. |
| Data hilang saat validasi gagal | Class Form saya beri parameter nilai default sehingga input terakhir ditampilkan kembali. |
