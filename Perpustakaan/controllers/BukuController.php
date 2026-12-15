<?php

require_once __DIR__ . "/../models/Buku.php";

class BukuController {

    private $buku;

    // Constructor
    public function __construct(Buku $buku) {
        $this->buku = $buku;
    }

    public function detail() {
        return $this->buku->tampilkanInfo();
    }

    public function cekStok() {
        return $this->buku->cekStok();
    }

    public function kurangiStok() {
        return $this->buku->kurangiStok();
    }

    public function tambahStok() {
        return $this->buku->tambahStok();
    }
}
