<?php

require_once __DIR__ . "/../interfaces/PeminjamanInterface.php";

class Peminjaman implements PeminjamanInterface {

    protected ?int $idPeminjaman;
    protected int $userId;
    protected ?string $tanggalPengajuan;
    protected ?string $tanggalPinjam;
    protected ?string $tanggalJatuhTempo;
    protected string $status;
    protected ?string $catatan;

    public function __construct(
        ?int $idPeminjaman,
        int $userId,
        ?string $tanggalPengajuan,
        ?string $tanggalPinjam,
        ?string $tanggalJatuhTempo,
        string $status,
        ?string $catatan = null
    ) {
        $this->idPeminjaman = $idPeminjaman;
        $this->userId = $userId;
        $this->tanggalPengajuan = $tanggalPengajuan;
        $this->tanggalPinjam = $tanggalPinjam;
        $this->tanggalJatuhTempo = $tanggalJatuhTempo;
        $this->status = $status;
        $this->catatan = $catatan;
    }

    public function ajukanPeminjaman(): string {
        $this->status = "menunggu";
        return "Pengajuan peminjaman berhasil dibuat.";
    }

    public function setujuiPeminjaman(): string {
        if ($this->status === "menunggu") {
            $this->status = "disetujui";
            return "Peminjaman berhasil disetujui.";
        }

        return "Pengajuan tidak dapat disetujui.";
    }

    public function tolakPeminjaman(): string {
        if ($this->status === "menunggu") {
            $this->status = "ditolak";
            return "Peminjaman ditolak.";
        }

        return "Pengajuan tidak dapat ditolak.";
    }

    public function tampilkanInfo(): string {
        return "ID Peminjaman: " . $this->idPeminjaman .
               "<br>ID User: " . $this->userId .
               "<br>Tanggal Pengajuan: " . ($this->tanggalPengajuan ?? "-") .
               "<br>Tanggal Pinjam: " . ($this->tanggalPinjam ?? "-") .
               "<br>Tanggal Jatuh Tempo: " . ($this->tanggalJatuhTempo ?? "-") .
               "<br>Status: " . $this->status .
               "<br>Catatan: " . ($this->catatan ?? "-");
    }

    public function getStatus(): string {
        return $this->status;
    }
}
