<?php

session_start();

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../controllers/AuthController.php";
require_once __DIR__ . "/../../controllers/AuthMiddleware.php";

// Membuat koneksi database
$database = new Database();
$db = $database->getConnection();

// Memeriksa hak akses Anggota
$middleware = new AuthMiddleware($db);
$middleware->cekAnggota();

// Mengambil informasi Anggota yang sedang login
$auth = new AuthController($db);
$user = $auth->getUserLogin();

$idAnggota = $user['id'];
$namaAnggota = $user['nama'];

// Menghitung total peminjaman Anggota
$stmt = $db->prepare(
    "SELECT COUNT(*) FROM peminjaman WHERE user_id = :user_id"
);
$stmt->execute([':user_id' => $idAnggota]);
$totalPeminjaman = $stmt->fetchColumn();

// Menghitung peminjaman yang masih aktif
$stmt = $db->prepare(
    "SELECT COUNT(*) FROM peminjaman
     WHERE user_id = :user_id
     AND status IN ('menunggu', 'disetujui')"
);
$stmt->execute([':user_id' => $idAnggota]);
$peminjamanAktif = $stmt->fetchColumn();

// Menghitung total pengembalian Anggota
$stmt = $db->prepare(
    "SELECT COUNT(*) FROM pengembalian
     INNER JOIN peminjaman
     ON pengembalian.peminjaman_id = peminjaman.id
     WHERE peminjaman.user_id = :user_id"
);
$stmt->execute([':user_id' => $idAnggota]);
$totalPengembalian = $stmt->fetchColumn();

// Menghitung notifikasi yang belum dibaca
$stmt = $db->prepare(
    "SELECT COUNT(*) FROM notifikasi
     WHERE user_id = :user_id AND status_baca = 0"
);
$stmt->execute([':user_id' => $idAnggota]);
$totalNotifikasi = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota - Perpustakaan</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

<div class="admin-container">

    <!-- Sidebar Anggota -->
    <aside class="sidebar">
        <h2>Perpustakaan</h2>
        <p class="sidebar-subtitle">Panel Anggota</p>

        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="katalog.php">Katalog Buku</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="riwayat.php">Riwayat Peminjaman</a>
            <a href="notifikasi.php">Notifikasi</a>
            <a href="profil.php">Profil Saya</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <!-- Konten Utama -->
    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Dashboard Anggota</h1>
                <p>Selamat datang di Sistem Informasi Perpustakaan.</p>
            </div>

            <div class="admin-profile">
                Anggota:
                <strong><?php echo htmlspecialchars($namaAnggota); ?></strong>
            </div>
        </header>

        <!-- Statistik Anggota -->
        <section class="statistics">

            <div class="stat-card">
                <h3>Total Peminjaman</h3>
                <p><?php echo $totalPeminjaman; ?></p>
            </div>

            <div class="stat-card">
                <h3>Peminjaman Aktif</h3>
                <p><?php echo $peminjamanAktif; ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Pengembalian</h3>
                <p><?php echo $totalPengembalian; ?></p>
            </div>

            <div class="stat-card">
                <h3>Notifikasi Belum Dibaca</h3>
                <p><?php echo $totalNotifikasi; ?></p>
            </div>

        </section>

        <!-- Menu Anggota -->
        <section class="dashboard-section">
            <h2>Layanan Perpustakaan</h2>
            <p>Pilih layanan yang ingin Anda gunakan.</p>

            <div class="menu-grid">

                <a href="katalog.php" class="menu-card">
                    <h3>Katalog Buku</h3>
                    <p>Lihat dan cari koleksi buku perpustakaan.</p>
                </a>

                <a href="peminjaman.php" class="menu-card">
                    <h3>Peminjaman Buku</h3>
                    <p>Lihat dan ajukan peminjaman buku.</p>
                </a>

                <a href="riwayat.php" class="menu-card">
                    <h3>Riwayat Peminjaman</h3>
                    <p>Lihat daftar peminjaman sebelumnya.</p>
                </a>

                <a href="notifikasi.php" class="menu-card">
                    <h3>Notifikasi</h3>
                    <p>Lihat informasi dan pemberitahuan perpustakaan.</p>
                </a>

                <a href="profil.php" class="menu-card">
                    <h3>Profil Saya</h3>
                    <p>Lihat dan perbarui informasi akun Anda.</p>
                </a>

            </div>
        </section>

    </main>

</div>
<script src="/public/js/script.js"></script>
</body>
</html>
