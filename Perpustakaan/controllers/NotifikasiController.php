<?php

require_once __DIR__ . "/../models/Notifikasi.php";

class NotifikasiController {

    private Notifikasi $notifikasi;

    public function __construct(Notifikasi $notifikasi) {
        $this->notifikasi = $notifikasi;
    }

    public function detail(): string {
        return $this->notifikasi->tampilkanNotifikasi();
    }

    public function tandaiDibaca(): string {
        return $this->notifikasi->tandaiDibaca();
    }

    public function cekStatusBaca(): bool {
        return $this->notifikasi->getStatusBaca();
    }
}
