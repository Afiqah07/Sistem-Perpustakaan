<?php

require_once __DIR__ . "/../models/Notifikasi.php";

class NotifikasiController {

    private $notifikasi;

    // Constructor
    public function __construct(Notifikasi $notifikasi) {
        $this->notifikasi = $notifikasi;
    }

    public function detail() {
        return $this->notifikasi->tampilkanNotifikasi();
    }

    public function tandaiDibaca() {
        return $this->notifikasi->tandaiDibaca();
    }

    public function cekStatusBaca() {
        return $this->notifikasi->getStatusBaca();
    }
}
