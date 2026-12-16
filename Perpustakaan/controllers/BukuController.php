
<?php

require_once __DIR__ . "/../models/Buku.php";

class BukuController {

    private Buku $buku;

    public function __construct(Buku $buku) {
        $this->buku = $buku;
    }

    public function detail(): string {
        return $this->buku->tampilkanInfo();
    }

    public function cekStok(): string {
        return $this->buku->cekStok();
    }

    public function kurangiStok(): string {
        return $this->buku->kurangiStok();
    }

    public function tambahStok(): string {
        return $this->buku->tambahStok();
    }
}
