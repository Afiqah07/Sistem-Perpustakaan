<?php

require_once __DIR__ . "/User.php";

class Anggota extends User {

    public function __construct(
        ?int $idUser,
        string $nama,
        string $email,
        string $password
    ) {
        parent::__construct(
            $idUser,
            $nama,
            $email,
            $password,
            "anggota"
        );
    }

    public function tampilkanInfoAnggota(): string {
        return parent::tampilkanInfo();
    }

    public function ajukanPeminjaman(): string {
        return $this->nama . " mengajukan peminjaman buku.";
    }

    public function lihatRiwayatPeminjaman(): string {
        return $this->nama . " melihat riwayat peminjaman buku.";
    }
}
