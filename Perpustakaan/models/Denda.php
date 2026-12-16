<?php

class Denda {

    protected float $jumlahDenda;
    protected int $tarifPerHari;

    public function __construct(float $jumlahDenda = 0, int $tarifPerHari = 2000) {
        $this->jumlahDenda = $jumlahDenda;
        $this->tarifPerHari = $tarifPerHari;
    }

    public function hitungDenda(int $hariTerlambat): float|string {
        if ($hariTerlambat < 0) {
            return "Jumlah hari tidak valid.";
        }

        $this->jumlahDenda = $hariTerlambat * $this->tarifPerHari;

        return $this->jumlahDenda;
    }

    public function hitungBerdasarkanTanggal(
        string $tanggalJatuhTempo,
        string $tanggalKembali
    ): float {

        $jatuhTempo = new DateTime($tanggalJatuhTempo);
        $kembali = new DateTime($tanggalKembali);

        $hariTerlambat = 0;

        if ($kembali > $jatuhTempo) {
            $hariTerlambat = (int) $jatuhTempo->diff($kembali)->days;
        }

        $this->hitungDenda($hariTerlambat);

        return $this->jumlahDenda;
    }

    public function tampilkanInfo(): string {
        return "Jumlah Denda: Rp" .
               number_format($this->jumlahDenda, 0, ',', '.') .
               "<br>Tarif Per Hari: Rp" .
               number_format($this->tarifPerHari, 0, ',', '.');
    }

    public function getJumlahDenda(): float {
        return $this->jumlahDenda;
    }
}