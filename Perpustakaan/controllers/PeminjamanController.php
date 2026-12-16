<?php

require_once __DIR__ . "/../models/Peminjaman.php";

class PeminjamanController {

    private Peminjaman $peminjaman;

    public function __construct(Peminjaman $peminjaman) {
        $this->peminjaman = $peminjaman;
    }

    public function ajukan(): string {
        return $this->peminjaman->ajukanPeminjaman();
    }

    public function setujui(): string {
        return $this->peminjaman->setujuiPeminjaman();
    }

    public function tolak(): string {
        return $this->peminjaman->tolakPeminjaman();
    }

    public function detail(): string {
        return $this->peminjaman->tampilkanInfo();
    }
}
