<?php

require_once __DIR__ . "/../models/Peminjaman.php";

class PeminjamanController {

    private $peminjaman;

    public function __construct(Peminjaman $peminjaman) {
        $this->peminjaman = $peminjaman;
    }

    public function ajukan() {
        return $this->peminjaman->ajukanPeminjaman();
    }

    public function setujui() {
        return $this->peminjaman->setujuiPeminjaman();
    }

    public function tolak() {
        return $this->peminjaman->tolakPeminjaman();
    }

    public function detail() {
        return $this->peminjaman->tampilkanInfo();
    }
}
