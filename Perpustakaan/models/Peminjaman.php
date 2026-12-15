<?php

require_once __DIR__ . "/../interfaces/PeminjamanInterface.php";

class Peminjaman implements PeminjamanInterface {

    protected $idPeminjaman;
    protected $idAnggota;
    protected $tanggalPengajuan;
    protected $tanggalPinjam;
    protected $tanggalJatuhTempo;
    protected $status;

    public function __construct(
        $idPeminjaman,
        $idAnggota,
        $tanggalPengajuan,
        $tanggalPinjam,
        $tanggalJatuhTempo,
        $status
    ) {
        $this->idPeminjaman = $idPeminjaman;
        $this->idAnggota = $idAnggota;
        $this->tanggalPengajuan = $tanggalPengajuan;
        $this->tanggalPinjam = $tanggalPinjam;
        $this->tanggalJatuhTempo = $tanggalJatuhTempo;
        $this->status = $status;
    }

    public function ajukanPeminjaman() {
        $this->status = "Menunggu";
        return "Pengajuan peminjaman berhasil dibuat.";
    }

    public function setujuiPeminjaman() {
        if ($this->status == "Menunggu") {
            $this->status = "Disetujui";
            return "Peminjaman berhasil disetujui.";
        }

        return "Pengajuan tidak dapat disetujui.";
    }

    public function tolakPeminjaman() {
        if ($this->status == "Menunggu") {
            $this->status = "Ditolak";
            return "Peminjaman ditolak.";
        }

        return "Pengajuan tidak dapat ditolak.";
    }

    public function tampilkanInfo() {
        return "ID Peminjaman: " . $this->idPeminjaman .
               "<br>ID Anggota: " . $this->idAnggota .
               "<br>Tanggal Pengajuan: " . $this->tanggalPengajuan .
               "<br>Tanggal Pinjam: " . $this->tanggalPinjam .
               "<br>Tanggal Jatuh Tempo: " . $this->tanggalJatuhTempo .
               "<br>Status: " . $this->status;
    }

    public function getStatus() {
        return $this->status;
    }

}
