<?php

class Pengembalian {

    protected $idPengembalian;
    protected $idPeminjaman;
    protected $tanggalKembali;
    protected $kondisiBuku;
    protected $keterangan;

    public function __construct(
        $idPengembalian,
        $idPeminjaman,
        $tanggalKembali,
        $kondisiBuku,
        $keterangan
    ) {
        $this->idPengembalian = $idPengembalian;
        $this->idPeminjaman = $idPeminjaman;
        $this->tanggalKembali = $tanggalKembali;
        $this->kondisiBuku = $kondisiBuku;
        $this->keterangan = $keterangan;
    }

    public function prosesPengembalian() {
        return "Pengembalian buku berhasil diproses.";
    }

    public function tampilkanInfo() {
        return "ID Pengembalian: " . $this->idPengembalian .
               "<br>ID Peminjaman: " . $this->idPeminjaman .
               "<br>Tanggal Kembali: " . $this->tanggalKembali .
               "<br>Kondisi Buku: " . $this->kondisiBuku .
               "<br>Keterangan: " . $this->keterangan;
    }

    public function getKondisiBuku() {
        return $this->kondisiBuku;
    }

}
