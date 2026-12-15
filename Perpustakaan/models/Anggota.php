<?php

require_once __DIR__ . "/User.php";

class Anggota extends User {

    protected $nim;
    protected $programStudi;

    public function __construct($idUser, $nama, $email, $password, $nim, $programStudi) {
        parent::__construct(
            $idUser,
            $nama,
            $email,
            $password,
            "anggota"
        );

        $this->nim = $nim;
        $this->programStudi = $programStudi;
    }

    public function tampilkanInfoAnggota() {
        return parent::tampilkanInfo() .
               "<br>NIM: " . $this->nim .
               "<br>Program Studi: " . $this->programStudi;
    }

    public function ajukanPeminjaman() {
        return $this->nama . " mengajukan peminjaman buku.";
    }

    public function lihatRiwayatPeminjaman() {
        return $this->nama . " melihat riwayat peminjaman buku.";
    }

}
