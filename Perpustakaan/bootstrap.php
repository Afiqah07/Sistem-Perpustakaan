
<?php

// Memulai session aplikasi
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memanggil interface
require_once __DIR__ . "/interfaces/PeminjamanInterface.php";
require_once __DIR__ . "/interfaces/NotifikasiInterface.php";

// Memanggil Model
require_once __DIR__ . "/models/User.php";
require_once __DIR__ . "/models/Admin.php";
require_once __DIR__ . "/models/Anggota.php";
require_once __DIR__ . "/models/Buku.php";
require_once __DIR__ . "/models/Kategori.php";
require_once __DIR__ . "/models/Peminjaman.php";
require_once __DIR__ . "/models/Pengembalian.php";
require_once __DIR__ . "/models/Denda.php";
require_once __DIR__ . "/models/Notifikasi.php";

// Memanggil Controller
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/AdminController.php";
require_once __DIR__ . "/controllers/BukuController.php";
require_once __DIR__ . "/controllers/AnggotaController.php";
require_once __DIR__ . "/controllers/PeminjamanController.php";
require_once __DIR__ . "/controllers/PengembalianController.php";
require_once __DIR__ . "/controllers/NotifikasiController.php";

?>
