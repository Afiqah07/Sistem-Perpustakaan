<?php

class Pengembalian {

    protected ?int $idPengembalian;
    protected int $idPeminjaman;
    protected string $tanggalKembali;
    protected float $totalDenda;
    protected ?string $keterangan;

    public function __construct(
        ?int $idPengembalian,
        int $idPeminjaman,
        string $tanggalKembali,
        float $totalDenda,
        ?string $keterangan
    ) {
        $this->idPengembalian = $idPengembalian;
        $this->idPeminjaman = $idPeminjaman;
        $this->tanggalKembali = $tanggalKembali;
        $this->totalDenda = $totalDenda;
        $this->keterangan = $keterangan;
    }

    public function prosesPengembalian(): string {
        return "Pengembalian buku berhasil diproses.";
    }

    public function tampilkanInfo(): string {
        return "ID Pengembalian: " . $this->idPengembalian .
               "<br>ID Peminjaman: " . $this->idPeminjaman .
               "<br>Tanggal Kembali: " . $this->tanggalKembali .
               "<br>Total Denda: Rp" . number_format($this->totalDenda, 0, ',', '.') .
               "<br>Keterangan: " . ($this->keterangan ?? "-");
    }

    public function getTotalDenda(): float {
        return $this->totalDenda;
    }

}