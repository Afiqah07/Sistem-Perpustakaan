<?php

class Buku {

    protected ?int $idBuku;
    protected ?int $idKategori;
    protected ?string $isbn;
    protected string $judul;
    protected string $penulis;
    protected ?string $penerbit;
    protected ?string $tahunTerbit;
    protected int $stok;
    protected ?string $lokasiRak;
    protected ?string $deskripsi;

    public function __construct(
        ?int $idBuku,
        ?int $idKategori,
        ?string $isbn,
        string $judul,
        string $penulis,
        ?string $penerbit,
        ?string $tahunTerbit,
        int $stok,
        ?string $lokasiRak,
        ?string $deskripsi = null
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
        $this->deskripsi = $deskripsi;
    }

    public function tampilkanInfo(): string {
        return "ID Buku: " . $this->idBuku .
               "<br>Judul: " . $this->judul .
               "<br>Penulis: " . $this->penulis .
               "<br>Penerbit: " . ($this->penerbit ?? "-") .
               "<br>Tahun Terbit: " . ($this->tahunTerbit ?? "-") .
               "<br>Stok: " . $this->stok .
               "<br>Lokasi Rak: " . ($this->lokasiRak ?? "-") .
               "<br>Deskripsi: " . ($this->deskripsi ?? "-");
    }

    public function cekStok(): string {
        if ($this->stok > 0) {
            return "Buku tersedia.";
        }

        return "Stok buku habis.";
    }

    public function kurangiStok(): string {
        if ($this->stok > 0) {
            $this->stok--;
            return "Stok buku berhasil dikurangi.";
        }

        return "Stok buku tidak tersedia.";
    }

    public function tambahStok(): string {
        $this->stok++;
        return "Stok buku berhasil ditambahkan.";
    }

    public function getStok(): int {
        return $this->stok;
    }
}
