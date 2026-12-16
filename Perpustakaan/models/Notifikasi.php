<?php

require_once __DIR__ . "/../interfaces/NotifikasiInterface.php";

class Notifikasi implements NotifikasiInterface {

    protected ?int $idNotifikasi;
    protected int $idUser;
    protected string $pesan;
    protected bool $statusBaca;
    protected ?string $tanggalDibuat;

    public function __construct(
        ?int $idNotifikasi,
        int $idUser,
        string $pesan,
        bool $statusBaca = false,
        ?string $tanggalDibuat = null
    ) {
        $this->idNotifikasi = $idNotifikasi;
        $this->idUser = $idUser;
        $this->pesan = $pesan;
        $this->statusBaca = $statusBaca;
        $this->tanggalDibuat = $tanggalDibuat;
    }

    public function tampilkanNotifikasi(): string {
        $status = $this->statusBaca ? "Dibaca" : "Belum Dibaca";

        return "Pesan: " . $this->pesan .
               "<br>Status: " . $status .
               "<br>Tanggal: " . $this->tanggalDibuat;
    }

    public function tandaiDibaca(): string {
        $this->statusBaca = true;

        return "Notifikasi berhasil ditandai sudah dibaca.";
    }

    public function getStatusBaca(): bool {
        return $this->statusBaca;
    }
}
