<?php

require_once __DIR__ . "/User.php";

class Admin extends User {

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
            "admin"
        );
    }

    public function kelolaBuku(): string {
        return $this->nama . " sedang mengelola data buku.";
    }

    public function kelolaAnggota(): string {
        return $this->nama . " sedang mengelola data anggota.";
    }
}
