<?php

class Buku {

    protected $idBuku;
    protected $idKategori;
    protected $isbn;
    protected $judul;
    protected $penulis;
    protected $penerbit;
    protected $tahunTerbit;
    protected $stok;
    protected $lokasiRak;

    public function __construct(
        $idBuku,
        $idKategori,
        $isbn,
        $judul,
        $penulis,
        $penerbit,
        $tahunTerbit,
        $stok,
        $lokasiRak
    ) {
        $this->idBuku = $idBuku;
        $this->idKategori = $idKategori;
        $this->isbn = $isbn;
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->penerbit = $penerbit;
        $this->tahunTerbit = $tahunTerbit;
        $this->stok = $stok;
        $this->lokasiRak = $lokasiRak;
    }

    public function tampilkanInfo() {
        return "ID Buku: " . $this->idBuku .
               "<br>Judul: " . $this->judul .
               "<br>Penulis: " . $this->penulis .
               "<br>Penerbit: " . $this->penerbit .
               "<br>Tahun Terbit: " . $this->tahunTerbit .
               "<br>Stok: " . $this->stok .
               "<br>Lokasi Rak: " . $this->lokasiRak;
    }

    public function cekStok() {
        if ($this->stok > 0) {
            return "Buku tersedia.";
        } else {
            return "Stok buku habis.";
        }
    }

    public function kurangiStok() {
        if ($this->stok > 0) {
            $this->stok--;
            return "Stok buku berhasil dikurangi.";
        }

        return "Stok buku tidak tersedia.";
    }

    public function tambahStok() {
        $this->stok++;
        return "Stok buku berhasil ditambahkan.";
    }

    public function getStok() {
    return $this->stok;
    }
}
