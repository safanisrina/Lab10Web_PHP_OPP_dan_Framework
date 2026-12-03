<?php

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
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa("312510001", "Andi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("312510002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510003", "Citra", "Manajemen");

echo "<h2>Data Mahasiswa</h2>";

$mahasiswa1->tampilkanData();
echo "<hr>";

$mahasiswa2->tampilkanData();
echo "<hr>";

$mahasiswa3->tampilkanData();
echo "<hr>";

$mahasiswa1->ubahProgramStudi("Teknik Informatika");

echo "<h2>Data Setelah Diubah</h2>";
$mahasiswa1->tampilkanData();

?>
