<?php

require_once __DIR__ . "/../models/Anggota.php";

class AnggotaController {

    private Anggota $anggota;

    public function __construct(Anggota $anggota) {
        $this->anggota = $anggota;
    }

    public function detail(): string {
        return $this->anggota->tampilkanInfoAnggota();
    }

    public function ajukanPeminjaman(): string {
        return $this->anggota->ajukanPeminjaman();
    }

    public function lihatRiwayat(): string {
        return $this->anggota->lihatRiwayatPeminjaman();
    }
}