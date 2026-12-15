<?php

class Denda {

    protected $idDenda;
    protected $idPengembalian;
    protected $jumlahDenda;
    protected $statusPembayaran;
    protected $tanggalPembayaran;

    public function __construct(
        $idDenda,
        $idPengembalian,
        $jumlahDenda = 0,
        $statusPembayaran = "Belum Dibayar",
        $tanggalPembayaran = null
    ) {
        $this->idDenda = $idDenda;
        $this->idPengembalian = $idPengembalian;
        $this->jumlahDenda = $jumlahDenda;
        $this->statusPembayaran = $statusPembayaran;
        $this->tanggalPembayaran = $tanggalPembayaran;
    }

    public function hitungDenda($hariTerlambat) {
        $tarifPerHari = 2000;

        if ($hariTerlambat < 0) {
            return "Jumlah hari tidak valid.";
        }

        $this->jumlahDenda = $hariTerlambat * $tarifPerHari;

        return $this->jumlahDenda;
    }

    public function bayarDenda($tanggalPembayaran) {
        if ($this->jumlahDenda <= 0) {
            return "Tidak ada denda yang harus dibayar.";
        }

        if ($this->statusPembayaran == "Lunas") {
            return "Denda sudah dibayar.";
        }

        $this->statusPembayaran = "Lunas";
        $this->tanggalPembayaran = $tanggalPembayaran;

        return "Pembayaran denda berhasil.";
    }

    public function tampilkanInfo() {
        return "ID Denda: " . $this->idDenda .
               "<br>ID Pengembalian: " . $this->idPengembalian .
               "<br>Jumlah Denda: Rp" . number_format($this->jumlahDenda, 0, ',', '.') .
               "<br>Status Pembayaran: " . $this->statusPembayaran .
               "<br>Tanggal Pembayaran: " . ($this->tanggalPembayaran ?? "-");
    }

    public function getStatusPembayaran() {
        return $this->statusPembayaran;
    }

}
