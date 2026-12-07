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

## 10. Jawaban Pertanyaan Pemahaman

**1. Perbedaan class dan object dengan contoh.**
Class itu cetak biru, sedangkan object adalah hasil nyata yang dibuat dari cetak biru itu. `Mobil` adalah class, sementara `$mobilA = new Mobil()` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object yang punya data sendiri-sendiri.

**2. Fungsi constructor dan kapan `__construct()` dijalankan?**
Constructor dipakai untuk mengisi nilai awal property saat object dibuat. `__construct()` otomatis jalan tepat saat operator `new` dipakai, misalnya `new Mobil()` langsung mengisi warna Biru, merk BMW, dan harga 10 juta.

**3. Perbedaan public, private, dan protected.**
`public` bisa diakses dari mana saja. `private` hanya bisa diakses dari dalam class yang mendeklarasikannya. `protected` bisa diakses dari class itu sendiri dan class turunannya, tetapi tidak dari luar.

**4. Fungsi `$this`.**
`$this` menunjuk ke object yang sedang menjalankan method. Contohnya `$this->warna = $warnaBaru` mengubah warna milik object yang memanggil `gantiWarna()`, bukan object lain.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**
File class hanya berisi deklarasi (cetak biru), tidak ada kode yang mencetak output. Halaman baru muncul kalau file class dimuat dengan `require_once`, object dibuat dengan `new`, lalu method seperti `displayForm()` dipanggil. Karena itu satu class bisa dipakai di banyak halaman.

**6. Alur penggunaan class Form dari membuat object hingga menampilkan form.**
Muat `Form.php` dengan `require_once`, buat object `$form = new Form($action, $teksTombol)`, tambahkan field satu per satu dengan `addField()`, lalu panggil `$form->displayForm()` di tempat form akan tampil. Method itu melakukan perulangan atas semua field, mencetak elemen sesuai tipenya, dan menambahkan tombol submit.

**7. Tanggung jawab class Database.**
Class Database mengurus koneksi ke MySQL dan semua operasi data: ambil data (`getAll`, `getById`), tambah (`insert`), ubah (`update`), dan hapus (`delete`). Halaman modul tidak perlu tahu detail SQL dan koneksinya.

**8. Mengapa konfigurasi koneksi dipisahkan dari class Database?**
Supaya class bisa dipakai ulang di komputer atau server lain tanpa diubah, tinggal ganti `config.php`. Kredensial juga lebih mudah dijaga agar tidak ikut terunggah ke repository publik.

**9. Perbedaan module dan template.**
Module adalah halaman atau fitur yang isinya berbeda-beda (misalnya daftar, tambah, ubah barang). Template adalah kerangka tampilan yang dipakai bersama oleh semua halaman (header, sidebar, footer). Module diisi ke dalam template.

**10. Fungsi `index.php` sebagai front controller.**
Semua request masuk lewat `index.php`. File ini memuat class dan konfigurasi, membaca URL, memilih route dari whitelist, memasang template, memuat modul yang sesuai, atau menampilkan 404 kalau route tidak ada. Jadi alur aplikasi diatur di satu tempat.

**11. Bagaimana `.htaccess` meneruskan URL ke `index.php`?**
Dengan `RewriteCond` yang mengecek bahwa URL yang diminta bukan file (`!-f`) dan bukan folder (`!-d`) yang nyata, lalu `RewriteRule ^(.*)$ index.php/$1` meneruskan path-nya ke `index.php` sebagai `PATH_INFO`. Jadi `/barang/tambah` dibaca sebagai `index.php/barang/tambah` tanpa perlu menulis `index.php` di URL.

**12. Mengapa router perlu whitelist route?**
Kalau path file dibentuk langsung dari input URL, pengguna bisa memaksa aplikasi memuat file yang tidak direncanakan (misalnya lewat `../`). Dengan whitelist, hanya route yang terdaftar yang bisa dijalankan dan sisanya otomatis 404.

**13. Risiko SQL injection dan bagaimana prepared statement membantu.**
Kalau input digabung langsung ke string SQL, penyerang bisa menyisipkan perintah SQL (misalnya `' OR 1=1 --`) untuk membaca, mengubah, atau menghapus data. Prepared statement memisahkan struktur query dari nilainya: query dikirim dulu dengan tanda `?`, lalu nilai dikirim lewat `bind_param()` dan selalu diperlakukan sebagai data, bukan bagian perintah SQL.

**14. Alur request browser hingga konten modul ditampilkan.**
Browser meminta `/lab10_php_oop/barang/tambah`. Apache menjalankan aturan `.htaccess` dan meneruskannya ke `index.php/barang/tambah`. `index.php` memuat class library, membaca `PATH_INFO`, mencocokkan `barang/tambah` dengan whitelist, lalu memuat `template/header.php`. Setelah itu `module/barang/tambah.php` dijalankan (memakai `Form` dan `Database`), lalu `template/footer.php` dimuat. Hasil HTML-nya dikirim kembali ke browser.
