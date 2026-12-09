<?php
// Latihan 1 (Modul Praktikum 10): class Mahasiswa dengan tiga object independen.
class Mahasiswa {
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData() {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru) {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("2024001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("2024002", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("2024003", "Citra Lestari", "Teknik Informatika");

echo "<h3>Mahasiswa 1</h3>";
$mhs1->tampilkanData();
echo "<h3>Mahasiswa 2</h3>";
$mhs2->tampilkanData();
echo "<h3>Mahasiswa 3</h3>";
$mhs3->tampilkanData();

// Bukti object independen: ubah prodi mhs1 saja, mhs2 dan mhs3 tidak ikut berubah.
$mhs1->ubahProgramStudi("Ilmu Komputer");
echo "<h3>Mahasiswa 1 setelah pindah program studi</h3>";
$mhs1->tampilkanData();
echo "<h3>Mahasiswa 2 (tidak berubah)</h3>";
$mhs2->tampilkanData();
