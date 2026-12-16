
<?php

require_once __DIR__ . "/../models/Pengembalian.php";

class PengembalianController {

    private Pengembalian $pengembalian;

    public function __construct(Pengembalian $pengembalian) {
        $this->pengembalian = $pengembalian;
    }

    public function detail(): string {
        return $this->pengembalian->tampilkanInfo();
    }

    public function proses(): string {
        return $this->pengembalian->prosesPengembalian();
    }

    public function cekDenda(): float {
        return $this->pengembalian->getTotalDenda();
    }
}
