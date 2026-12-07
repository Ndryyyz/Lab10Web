<?php
// Latihan 1 - Class dan Object (Mahasiswa)
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$m1 = new Mahasiswa("312510181", "Muhamad Prasetyo Andri Wibowo", "Teknik Informatika");
$m2 = new Mahasiswa("312510182", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("312510183", "Siti Aminah", "Teknik Industri");

echo "<h3>Data awal</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

// Hanya object $m2 yang diubah, $m1 dan $m3 harus tetap sama (independen)
$m2->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah \$m2 diubah program studinya</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
