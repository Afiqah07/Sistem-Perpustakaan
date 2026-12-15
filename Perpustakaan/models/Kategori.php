<?php

class Kategori {

    protected $idKategori;
    protected $namaKategori;
    protected $deskripsi;

    public function __construct($idKategori, $namaKategori, $deskripsi) {
        $this->idKategori = $idKategori;
        $this->namaKategori = $namaKategori;
        $this->deskripsi = $deskripsi;
    }

    public function tampilkanInfo() {
        return "ID Kategori: " . $this->idKategori .
               "<br>Nama Kategori: " . $this->namaKategori .
               "<br>Deskripsi: " . $this->deskripsi;
    }

    public function ubahNama($namaBaru) {
        $this->namaKategori = $namaBaru;
        return "Nama kategori berhasil diubah.";
    }

    public function getNamaKategori() {
        return $this->namaKategori;
    }

}
