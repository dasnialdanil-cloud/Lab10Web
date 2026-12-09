<?php
// Latihan A (Modul Praktikum 10, bagian 11): class Produk.
class Produk {
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru) {
        $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah) {
        $this->stok += $jumlah;
    }

    public function tampilkanInfo() {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br>";
    }
}
