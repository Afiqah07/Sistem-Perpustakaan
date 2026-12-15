<?php

require_once __DIR__ . "/../models/Pengembalian.php";

class PengembalianController {

    private $pengembalian;

    public function __construct(Pengembalian $pengembalian) {
        $this->pengembalian = $pengembalian;
    }

    public function detail() {
        return $this->pengembalian->tampilkanInfo();
    }

    public function proses() {
        return $this->pengembalian->prosesPengembalian();
    }

    public function cekKondisi() {
        return "Kondisi buku: " .
               $this->pengembalian->getKondisiBuku();
    }
}
