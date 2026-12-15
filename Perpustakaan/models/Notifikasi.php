<?php

require_once __DIR__ . "/../interfaces/NotifikasiInterface.php";

class Notifikasi implements NotifikasiInterface {

    protected $idNotifikasi;
    protected $idUser;
    protected $judul;
    protected $pesan;
    protected $statusBaca;
    protected $tanggalDibuat;

    public function __construct(
        $idNotifikasi,
        $idUser,
        $judul,
        $pesan,
        $statusBaca = "Belum Dibaca",
        $tanggalDibuat = null
    ) {
        $this->idNotifikasi = $idNotifikasi;
        $this->idUser = $idUser;
        $this->judul = $judul;
        $this->pesan = $pesan;
        $this->statusBaca = $statusBaca;
        $this->tanggalDibuat = $tanggalDibuat ?? date("Y-m-d H:i:s");
    }

    public function tampilkanNotifikasi() {
        return "Judul: " . $this->judul .
               "<br>Pesan: " . $this->pesan .
               "<br>Status: " . $this->statusBaca .
               "<br>Tanggal: " . $this->tanggalDibuat;
    }

    public function tandaiDibaca() {
        $this->statusBaca = "Dibaca";

        return "Notifikasi berhasil ditandai sudah dibaca.";
    }

    public function getStatusBaca() {
        return $this->statusBaca;
    }

}
