<?php

require_once __DIR__ . "/../models/Admin.php";

class AdminController {

    private Admin $admin;

    public function __construct(Admin $admin) {
        $this->admin = $admin;
    }

    public function detailAdmin(): string {
        return "Nama Admin: " . $this->admin->getNama() .
               "<br>Role: Admin";
    }

    public function kelolaBuku(): string {
        return $this->admin->kelolaBuku();
    }

    public function kelolaKategori(): string {
        return "Admin " . $this->admin->getNama() .
               " mengelola data kategori.";
    }

    public function kelolaAnggota(): string {
        return $this->admin->kelolaAnggota();
    }

    public function kelolaPeminjaman(): string {
        return "Admin " . $this->admin->getNama() .
               " mengelola transaksi peminjaman.";
    }

    public function kelolaPengembalian(): string {
        return "Admin " . $this->admin->getNama() .
               " mengelola transaksi pengembalian.";
    }

    public function kelolaDenda(): string {
        return "Admin " . $this->admin->getNama() .
               " mengelola data denda.";
    }
}
