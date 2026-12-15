<?php

require_once __DIR__ . "/User.php";

class Admin extends User {

    public function __construct($idUser, $nama, $email, $password) {
        parent::__construct(
            $idUser,
            $nama,
            $email,
            $password,
            "admin"
        );
    }

    public function kelolaBuku() {
        return $this->nama . " sedang mengelola data buku.";
    }

    public function kelolaAnggota() {
        return $this->nama . " sedang mengelola data anggota.";
    }

}
