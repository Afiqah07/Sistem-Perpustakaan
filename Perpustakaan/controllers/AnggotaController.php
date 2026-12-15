<?php

require_once __DIR__ . "/../models/Anggota.php";

class AnggotaController {

    private $anggota;

    public function __construct(Anggota $anggota) {
        $this->anggota = $anggota;
    }

    public function detail() {
        return $this->anggota->tampilkanInfoAnggota();
    }

    public function ajukanPeminjaman() {
        return $this->anggota->ajukanPeminjaman();
    }

    public function lihatRiwayat() {
        return $this->anggota->lihatRiwayatPeminjaman();
    }
}
