
<?php

class AdminController {

    private $namaAdmin;

    public function __construct($namaAdmin) {
        $this->namaAdmin = $namaAdmin;
    }

    public function detailAdmin() {
        return "Nama Admin: " . $this->namaAdmin .
               "<br>Role: Admin";
    }

    public function kelolaBuku() {
        return $this->namaAdmin .
               " mengelola data buku.";
    }

    public function kelolaKategori() {
        return $this->namaAdmin .
               " mengelola data kategori.";
    }

    public function kelolaAnggota() {
        return $this->namaAdmin .
               " mengelola data anggota.";
    }

    public function kelolaPeminjaman() {
        return $this->namaAdmin .
               " mengelola transaksi peminjaman.";
    }

    public function kelolaPengembalian() {
        return $this->namaAdmin .
               " mengelola transaksi pengembalian.";
    }

    public function kelolaDenda() {
        return $this->namaAdmin .
               " mengelola data denda.";
    }
}
