<?php

class Kategori {

    protected ?int $idKategori;
    protected string $namaKategori;
    protected ?string $deskripsi;

    public function __construct(
        ?int $idKategori,
        string $namaKategori,
        ?string $deskripsi
    ) {
        $this->idKategori = $idKategori;
        $this->namaKategori = $namaKategori;
        $this->deskripsi = $deskripsi;
    }

    public function tampilkanInfo(): string {
        return "ID Kategori: " . $this->idKategori .
               "<br>Nama Kategori: " . $this->namaKategori .
               "<br>Deskripsi: " . ($this->deskripsi ?? "-");
    }

    public function ubahNama(string $namaBaru): string {
        if (trim($namaBaru) === "") {
            return "Nama kategori tidak boleh kosong.";
        }

        $this->namaKategori = $namaBaru;

        return "Nama kategori berhasil diubah.";
    }

    public function getNamaKategori(): string {
        return $this->namaKategori;
    }

}
